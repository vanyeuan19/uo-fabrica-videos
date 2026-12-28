<?php
/* Control de vendedores: niveles, límites, revisión de productos, dinero retenido, reportes, preguntas y mensajes. */
if (!defined('ABSPATH')) { return; }
function uog_nivel($v) { return get_user_meta($v, '_uog_nivel', true) === 'pleno' ? 'pleno' : 'prueba'; }
function uog_cond($v) { return dokan_is_seller_enabled($v) ? 'activo' : (get_user_meta($v, '_uomk_estado', true) ?: 'pendiente'); }

/* ---------- Productos ---------- */
function uog_prod_senales($pid) {
    $p = wc_get_product($pid); if (!$p) { return array(); } $t = mb_strtolower($p->get_name() . ' ' . wp_strip_all_tags($p->get_description() . ' ' . $p->get_short_description())); $o = array(); $v = (int) get_post_field('post_author', $pid);
    if (preg_match('/\b(r[eé]plica|clon|triple a|aaa|1:1|tipo original|calidad espejo|gen[eé]rico de)\b/u', $t, $m)) { $o[] = array(60, 'Dice «' . $m[1] . '»'); }
    $x = false; uog_limpia($t, $x); if ($x) { $o[] = array(30, 'Trae teléfono, correo o enlace para vender por fuera'); }
    if (preg_match('/\b(vape|vapeador|cigarro electr[oó]nico|medicamento|receta m[eé]dica|esteroide|cbd|arma de fuego|municiones|adelgaza|cura el|milagros[oa])\b/u', $t, $m)) { $o[] = array(50, 'Producto que no aceptamos o promesa de salud: ' . $m[1]); }
    if (!$p->get_image_id()) { $o[] = array(15, 'No tiene foto'); } if ((float) $p->get_price() <= 0) { $o[] = array(30, 'No tiene precio'); } if (mb_strlen(wp_strip_all_tags($p->get_description() . $p->get_short_description())) < 40) { $o[] = array(10, 'Casi no tiene descripción'); }
    if ($p->is_on_sale() && (float) $p->get_regular_price() > 0) { $o[] = array(20, 'Pone precio tachado de ' . uog_pesos($p->get_regular_price()) . ': pídele comprobar que antes lo vendía así'); }
    if (function_exists('uot_precio_mercado') && (float) $p->get_price() > 0) { $m = @uot_precio_mercado($p->get_name()); if (!empty($m['min']) && (float) $p->get_price() < $m['min'] * .5) { $o[] = array(40, 'Cuesta menos de la mitad que en otras tiendas (' . uog_pesos($m['min']) . ')'); } }
    if (uog_nivel($v) === 'prueba' && (float) $p->get_price() > uog_cfg('p_precio')) { $o[] = array(40, 'Pasa del precio permitido a prueba'); } if ((float) $p->get_price() > 0 && (float) $p->get_price() < uog_cfg('p_min')) { $o[] = array(25, 'Cuesta menos de ' . uog_pesos(uog_cfg('p_min')) . ': la comisión casi no cubre a Mercado Pago'); }
    return $o;
}
/* Límites del periodo de prueba. El producto se guarda como borrador y se le dice por qué. */
add_filter('wp_insert_post_data', function ($d, $a) {
    if (!uog_on() || $d['post_type'] !== 'product' || current_user_can('manage_options') || !in_array($d['post_status'], array('publish', 'pending'), true)) { return $d; }
    $v = (int) $d['post_author']; if (!uog_es_vend($v)) { return $d; }
    if (!dokan_is_seller_enabled($v)) { $d['post_status'] = 'draft'; return $d; }
    if (uog_nivel($v) === 'prueba') { global $wpdb; $n = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'product' AND post_author = %d AND post_status IN ('publish','pending') AND ID <> %d", $v, (int) ($a['ID'] ?? 0))); if ($n >= uog_cfg('p_prod')) { $d['post_status'] = 'draft'; set_transient('uog_av_' . $v, 'Llegaste al límite de ' . (int) uog_cfg('p_prod') . ' productos del periodo de prueba. Lo guardamos como borrador.', DAY_IN_SECONDS); } }
    return $d;
}, 30, 2);
/* Cambiar precio, nombre o fotos de un producto ya aprobado lo regresa a revisión. */
add_action('woocommerce_before_product_object_save', function ($p) {
    if (!uog_on() || !$p->get_id() || current_user_can('manage_options') || !is_user_logged_in() || $p->get_status() !== 'publish') { return; }
    $id = $p->is_type('variation') ? $p->get_parent_id() : $p->get_id(); $v = (int) get_post_field('post_author', $id); if ($v !== get_current_user_id() || !uog_es_vend($v)) { return; }
    $c = $p->get_changes(); if (!array_intersect(array_keys($c), array('regular_price', 'sale_price', 'price', 'name', 'description', 'image_id', 'gallery_image_ids'))) { return; }
    if ($p->is_type('variation')) { wp_update_post(array('ID' => $id, 'post_status' => 'pending')); } else { $p->set_status('pending'); }
});
function uog_abiertos($v) { static $c = array(); if (!isset($c[$v])) { global $wpdb; $c[$v] = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}dokan_orders WHERE seller_id = %d AND order_status = 'wc-processing'", $v)); } return $c[$v]; }
function uog_vacaciones($v) { $x = get_user_meta($v, '_uog_vac', true); if (!is_array($x) || empty($x['a']) || empty($x['b'])) { return null; } $h = current_time('Y-m-d'); return $h >= $x['a'] && $h <= $x['b'] ? $x : null; }
function uog_pausa_venta($v) { if (!uog_es_vend($v)) { return ''; } if (!dokan_is_seller_enabled($v)) { return 'Esta tienda está en pausa.'; } $x = uog_vacaciones($v); if ($x) { return 'La tienda está de vacaciones hasta el ' . uog_fecha($x['b'], false) . '.' . ($x['m'] ? ' ' . $x['m'] : ''); } if (uog_nivel($v) === 'prueba' && uog_abiertos($v) >= uog_cfg('p_ped')) { return 'Esta tienda está preparando sus pedidos. Vuelve pronto.'; } return ''; }
add_filter('woocommerce_is_purchasable', function ($si, $p) { if (!$si || !uog_on()) { return $si; } $id = $p->is_type('variation') ? $p->get_parent_id() : $p->get_id(); return uog_pausa_venta((int) get_post_field('post_author', $id)) === ''; }, 20, 2);
add_filter('woocommerce_variation_is_purchasable', function ($si, $p) { return $si && (!uog_on() || uog_pausa_venta((int) get_post_field('post_author', $p->get_parent_id())) === ''); }, 20, 2);
add_action('woocommerce_single_product_summary', function () { global $product; if (!uog_on() || !$product) { return; } $x = uog_pausa_venta((int) get_post_field('post_author', $product->get_id())); if ($x) { echo '<p style="background:#fff3d1;padding:12px 14px;border-radius:10px">' . esc_html($x) . '</p>'; } }, 29);

/* ---------- Suspender y volver ---------- */
function uog_suspender($v, $motivo) {
    if (!uog_es_vend($v)) { return; } update_user_meta($v, 'dokan_enable_selling', 'no'); update_user_meta($v, '_uomk_estado', 'suspendido'); update_user_meta($v, '_uog_motivo', $motivo);
    foreach (get_posts(array('post_type' => 'product', 'author' => $v, 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => -1)) as $id) { update_post_meta($id, '_uog_susp', 1); wp_update_post(array('ID' => $id, 'post_status' => 'draft')); }
    $s = (int) get_user_meta($v, '_uog_solic', true); if ($s) { uog_solic_pon($s, array('estado' => 'suspendida', 'nota' => $motivo)); } uog_bit('vend', $v, 'Suspendido: ' . $motivo);
    uog_mail(get_userdata($v)->user_email, 'Tu tienda en UltraOfertas está en pausa', 'Pausamos tu tienda', '<p>Motivo: ' . esc_html($motivo) . '</p><p>Tus productos no están a la venta y tu saldo queda retenido mientras lo aclaramos. Los pedidos que ya tienes sí hay que entregarlos. Responde a este correo si crees que es un error.</p>');
}
function uog_reactivar($v) {
    update_user_meta($v, 'dokan_enable_selling', 'yes'); update_user_meta($v, '_uomk_estado', 'aprobado'); delete_user_meta($v, '_uog_motivo');
    foreach (get_posts(array('post_type' => 'product', 'author' => $v, 'post_status' => 'draft', 'meta_key' => '_uog_susp', 'fields' => 'ids', 'posts_per_page' => -1)) as $id) { delete_post_meta($id, '_uog_susp'); wp_update_post(array('ID' => $id, 'post_status' => 'publish')); }
    $s = (int) get_user_meta($v, '_uog_solic', true); if ($s) { uog_solic_pon($s, array('estado' => 'aprobada', 'nota' => '')); } uog_bit('vend', $v, 'Reactivado'); uog_mail(get_userdata($v)->user_email, 'Tu tienda en UltraOfertas volvió', 'Tu tienda está abierta otra vez', '<p>Ya puedes seguir vendiendo.</p>' . uog_boton(dokan_get_navigation_url(), 'Entrar a mi panel'));
}

/* ---------- Dinero: se libera días después de la entrega ---------- */
function uog_cuentas($v) {
    global $wpdb; $r = array('camino' => 0, 'retenido' => 0, 'liberado' => 0, 'en_pago' => 0, 'pagado' => 0, 'ajuste' => 0, 'filas' => array(), 'lib' => array(), 'aj' => array()); $dias = uog_cfg(uog_nivel($v) === 'pleno' ? 'ret_pleno' : 'ret_prueba'); $sus = uog_es_vend($v) && !dokan_is_seller_enabled($v); $pg = array(); foreach ($wpdb->get_results($wpdb->prepare('SELECT id, estado FROM ' . uog_t('pago') . ' WHERE vend = %d', $v)) as $x) { $pg[(int) $x->id] = $x->estado; }
    foreach ($wpdb->get_col($wpdb->prepare("SELECT order_id FROM {$wpdb->prefix}dokan_orders WHERE seller_id = %d AND order_status IN ('wc-processing','wc-completed','wc-refunded') ORDER BY order_id DESC LIMIT 2000", $v)) as $id) {
        $o = wc_get_order($id); if (!$o) { continue; } $st = $o->get_status(); $p = (int) $o->get_meta('_uog_pago'); if ($st === 'refunded' && !isset($pg[$p])) { continue; } $d = uog_desglose($o); $n = $d['neto'];
        if (isset($pg[$p])) { $ya = (float) $o->get_meta('_uog_pago_neto'); $e = $pg[$p] === 'pagado' ? 'pagado' : 'en_pago'; $c = $e === 'pagado' ? 'Pagado en el corte ' . $p : 'En el pago de esta semana'; if (abs($n - $ya) >= .01) { $r['aj'][(int) $id] = round($n - $ya, 2); $r['ajuste'] += $n - $ya; $c .= '. Hubo un reembolso de ' . uog_pesos($ya - $n); $n = $ya; } }
        elseif ($st === 'processing') { $e = 'camino'; $c = 'Se libera después de entregar'; }
        elseif (!$o->get_meta('_uog_entregado')) { $e = 'retenido'; $c = 'Falta confirmar la entrega'; }
        else { $lib = (int) $o->get_meta('_uog_entregado') + $dias * DAY_IN_SECONDS;
            if (uog_problema($o)) { $e = 'retenido'; $c = 'Hay un problema o devolución abierta'; } elseif ($sus) { $e = 'retenido'; $c = 'Tienda en pausa'; } elseif ($lib > time()) { $e = 'retenido'; $c = 'Se libera el ' . uog_fecha($lib, false); } else { $e = 'liberado'; $c = 'Entra en el próximo pago'; $r['lib'][(int) $id] = $d; } }
        $r[$e] += $n; if (count($r['filas']) < 60) { $r['filas'][] = array((int) $id, $d['total'], $n, $e, $c); }
    }
    $r['ajuste'] = round($r['ajuste'], 2); return $r;
}
function uog_problema($o) { $d = $o->get_meta('_uomk3_dev'); if (is_array($d) && in_array($d['estado'] ?? '', array('pendiente', 'aceptada'), true)) { return 'devolucion'; } $p = $o->get_meta('_uog_problema'); return is_array($p) && empty($p['ok']) ? 'problema' : ''; }
add_filter('dokan_get_seller_balance', function ($b, $v) { if (!uog_on() || !uog_es_vend($v)) { return $b; } static $c = array(); if (!isset($c[$v])) { $k = uog_cuentas($v); $c[$v] = $k['liberado'] + $k['ajuste']; } return max(0, round($c[$v], 2)); }, 20, 2);
add_filter('dokan_get_formatted_seller_balance', function ($h, $v) { return uog_on() && uog_es_vend($v) ? wc_price(dokan_get_seller_balance($v, false)) : $h; }, 20, 2);

/* ---------- Reputación: solo con pedidos reales ---------- */
function uog_metricas($v) {
    $k = 'uog_met_' . $v; $m = get_transient($k); if (is_array($m)) { return $m; } global $wpdb; $m = array('ent' => 0, 'env' => 0, 'tiempo' => 0, 'prob' => 0, 'ped' => 0);
    foreach ($wpdb->get_col($wpdb->prepare("SELECT order_id FROM {$wpdb->prefix}dokan_orders WHERE seller_id = %d AND order_status IN ('wc-processing','wc-completed','wc-refunded') ORDER BY order_id DESC LIMIT 500", $v)) as $id) { $o = wc_get_order($id); if (!$o) { continue; } $m['ped']++; if ($o->get_status() === 'completed') { $m['ent']++; } $e = $o->get_meta('_uog_envio'); $pg = $o->get_date_paid(); if (is_array($e) && !empty($e['f']) && $pg) { $m['env']++; if ($e['f'] - $pg->getTimestamp() <= uog_cfg('h_envio') * HOUR_IN_SECONDS) { $m['tiempo']++; } } if ($o->get_meta('_uog_problema') || $o->get_meta('_uomk3_dev')) { $m['prob']++; } }
    set_transient($k, $m, HOUR_IN_SECONDS); return $m;
}
add_action('dokan_store_profile_frame_after', function ($u) { if (!uog_on()) { return; } $v = is_object($u) ? (int) ($u->ID ?? 0) : (int) $u; if (!uog_es_vend($v)) { return; } $m = uog_metricas($v); $x = uog_pausa_venta($v);
    if ($x) { echo '<p style="background:#fff3d1;padding:12px 14px;border-radius:10px">' . esc_html($x) . '</p>'; } if ($m['ent'] >= 5) { echo '<p>' . (int) $m['ent'] . ' pedidos entregados' . ($m['env'] ? ', ' . (int) round($m['tiempo'] * 100 / $m['env']) . ' % enviados a tiempo' : '') . '</p>'; } elseif (uog_nivel($v) === 'prueba') { echo '<p>Tienda nueva en UltraOfertas. Tu pago queda protegido hasta que recibas.</p>'; } uog_reporta_form($v); }, 25);
function uog_listo_para_subir($v) { if (uog_nivel($v) === 'pleno' || !dokan_is_seller_enabled($v)) { return false; } $m = uog_metricas($v); $d = (int) get_user_meta($v, '_uog_desde', true); return $m['ent'] >= uog_cfg('sube_ped') && $d && time() - $d >= uog_cfg('sube_dias') * DAY_IN_SECONDS && $m['prob'] * 10 <= $m['ped'] && !uog_reportes_abiertos($v); }

/* ---------- Reportar vendedor ---------- */
function uog_reportes_abiertos($v) { global $wpdb; return (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(DISTINCT uid) FROM ' . uog_t('rep') . " WHERE vend = %d AND estado = 'abierto'", $v)); }
function uog_reporta_form($v) { echo '<details style="margin:10px 0;font-size:14px"><summary style="cursor:pointer">Reportar esta tienda</summary>'; if (!is_user_logged_in()) { echo '<p><a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">Entra con tu cuenta</a> para mandar un reporte.</p>'; } else { echo '<form method="post"><input type="hidden" name="uog_rep" value="' . (int) $v . '"><input type="hidden" name="_uog" value="' . wp_create_nonce('uog_rep') . '"><p><select name="motivo"><option>No mandó mi pedido</option><option>Vende productos falsos</option><option>Me pidió pagar por fuera</option><option>Me trató mal</option><option>Otro</option></select></p><p><textarea name="txt" rows="3" maxlength="800" required placeholder="Cuéntanos qué pasó" style="width:100%"></textarea></p><button class="button">Enviar reporte</button></form>'; } echo '</details>'; }
add_action('template_redirect', function () {
    if (!uog_on() || empty($_POST['uog_rep']) || !is_user_logged_in()) { return; } if (!wp_verify_nonce($_POST['_uog'] ?? '', 'uog_rep')) { wp_die('La página caducó. Recárgala.'); }
    $v = (int) $_POST['uog_rep']; $yo = get_current_user_id(); if (!uog_es_vend($v) || $v === $yo || !uog_freno('rep', 5, DAY_IN_SECONDS)) { wp_safe_redirect(wp_get_referer() ?: home_url()); exit; }
    global $wpdb; $ped = 0; foreach (wc_get_orders(array('customer_id' => $yo, 'limit' => 50)) as $o) { if (in_array($v, uomk3_vend_de_pedido($o), true)) { $ped = $o->get_id(); break; } }
    $m = uog_p('motivo', 60); $wpdb->insert(uog_t('rep'), array('f' => current_time('mysql'), 'vend' => $v, 'uid' => $yo, 'pedido' => $ped, 'motivo' => $m, 'txt' => uog_p('txt', 800, true))); $n = uog_reportes_abiertos($v);
    uog_bit('vend', $v, 'Reporte: ' . $m . ($ped ? ' (compró, pedido ' . $ped . ')' : ' (sin compra)')); uog_mail(uog_admin(), 'Reportaron a ' . uog_tienda_nombre($v) . ($n >= 3 ? ' · van ' . $n : ''), 'Un cliente reportó a un vendedor', '<p>' . esc_html(uog_tienda_nombre($v)) . ': ' . esc_html($m) . '. ' . ($ped ? 'Quien reporta sí le compró.' : 'Quien reporta no le ha comprado.') . '</p>' . uog_boton(home_url('/panel-tienda/?v=vendedores'), 'Revisar'));
    wc_add_notice('Gracias. Lo revisamos y, si hace falta, te escribimos.'); wp_safe_redirect(wp_get_referer() ?: home_url()); exit;
});

/* ---------- Preguntas en el producto y mensajes del pedido ---------- */
add_filter('woocommerce_product_tabs', function ($t) { if (uog_on()) { $t['uog_preg'] = array('title' => 'Preguntas', 'priority' => 28, 'callback' => 'uog_preguntas'); } return $t; });
function uog_preguntas() {
    global $product, $wpdb; $pid = $product->get_id(); $r = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . uog_t('msj') . " WHERE tipo = 'preg' AND ref = %d AND resp IS NOT NULL ORDER BY id DESC LIMIT 20", $pid)); echo '<h2>Preguntas</h2>';
    if (is_user_logged_in()) { echo '<form method="post"><input type="hidden" name="uog_msj" value="preg"><input type="hidden" name="ref" value="' . (int) $pid . '"><input type="hidden" name="_uog" value="' . wp_create_nonce('uog_msj') . '"><p><textarea name="txt" rows="2" maxlength="400" required placeholder="Pregunta sobre el producto, el envío o la garantía" style="width:100%"></textarea></p><button class="button">Preguntar</button></form>'; } else { echo '<p><a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">Entra con tu cuenta</a> para preguntar.</p>'; }
    if (!$r) { echo '<p>Todavía no hay preguntas respondidas.</p>'; } foreach ($r as $x) { echo '<div style="border-top:1px solid #e3e6ec;padding:12px 0"><b>' . esc_html($x->txt) . '</b><br>' . esc_html($x->resp) . ' <small>' . esc_html(uog_fecha($x->f_resp, false)) . '</small></div>'; }
}
add_action('template_redirect', function () {
    if (!uog_on() || empty($_POST['uog_msj']) || !is_user_logged_in()) { return; } if (!wp_verify_nonce($_POST['_uog'] ?? '', 'uog_msj')) { wp_die('La página caducó. Recárgala.'); }
    global $wpdb; $acc = sanitize_key($_POST['uog_msj']); $ref = (int) ($_POST['ref'] ?? 0); $yo = get_current_user_id(); $x = false; $txt = uog_limpia(uog_p('txt', 800, true), $x); $vuelta = wp_get_referer() ?: home_url(); if ($txt === '' || !uog_freno('msj', 20, HOUR_IN_SECONDS)) { wp_safe_redirect($vuelta); exit; }
    $adm = current_user_can('manage_options'); $b = array('f' => current_time('mysql'), 'ref' => $ref, 'txt' => $txt);
    if ($acc === 'preg' && get_post_type($ref) === 'product') { $v = (int) get_post_field('post_author', $ref); $es = uog_es_vend($v); $wpdb->insert(uog_t('msj'), $b + array('tipo' => 'preg', 'vend' => $es ? $v : 0, 'cli' => $yo, 'de' => 'cli')); uog_mail($es ? get_userdata($v)->user_email : uog_admin(), 'Te preguntaron por ' . get_the_title($ref), 'Tienes una pregunta', '<p>' . esc_html($txt) . '</p>' . uog_boton($es ? add_query_arg('uo', 'mensajes', dokan_get_navigation_url()) : home_url('/panel-tienda/?v=mensajes'), 'Responder')); wc_add_notice('Enviamos tu pregunta. Te avisamos por correo cuando la respondan.'); }
    if ($acc === 'resp') { $m = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uog_t('msj') . " WHERE id = %d AND tipo = 'preg'", $ref)); if ($m && $m->resp === null && ($adm || (int) $m->vend === $yo)) { $wpdb->update(uog_t('msj'), array('resp' => $txt, 'f_resp' => current_time('mysql'), 'leido' => 1), array('id' => $m->id)); $u = get_userdata($m->cli); if ($u) { uog_mail($u->user_email, 'Respondieron tu pregunta', 'Ya te respondieron', '<p><b>' . esc_html($m->txt) . '</b></p><p>' . esc_html($txt) . '</p>' . uog_boton(get_permalink($m->ref), 'Ver el producto')); } } }
    if ($acc === 'ped') { $o = wc_get_order($ref); if ($o) { $vs = uomk3_vend_de_pedido($o); $v = (int) ($vs[0] ?? 0); $de = $adm ? 'adm' : ($v === $yo ? 'ven' : ((int) $o->get_customer_id() === $yo ? 'cli' : '')); if ($de) { $wpdb->insert(uog_t('msj'), $b + array('tipo' => 'ped', 'vend' => $v, 'cli' => (int) $o->get_customer_id(), 'de' => $de)); if ($de === 'cli') { uog_mail($v ? get_userdata($v)->user_email : uog_admin(), 'Mensaje del pedido ' . $o->get_order_number(), 'Te escribió el cliente', '<p>' . esc_html($txt) . '</p>' . uog_boton($v ? add_query_arg('uo', 'mensajes', dokan_get_navigation_url()) : home_url('/panel-tienda/?v=mensajes'), 'Responder')); } else { uog_mail($o->get_billing_email(), 'Mensaje sobre tu pedido ' . $o->get_order_number(), 'Tienes un mensaje de la tienda', '<p>' . esc_html($txt) . '</p>' . uog_boton(uog_ras_url($o), 'Ver mi pedido')); $wpdb->query($wpdb->prepare('UPDATE ' . uog_t('msj') . " SET leido = 1 WHERE tipo = 'ped' AND ref = %d AND de = 'cli'", $ref)); } } } }
    if ($x && function_exists('wc_add_notice')) { wc_add_notice('Ocultamos los datos de contacto: por tu seguridad, todo se arregla dentro de la tienda.', 'notice'); }
    wp_safe_redirect($vuelta); exit;
});
function uog_hilo($o, $form = true) { global $wpdb; $r = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . uog_t('msj') . " WHERE tipo = 'ped' AND ref = %d ORDER BY id", $o->get_id())); $q = array('cli' => 'Cliente', 'ven' => 'Vendedor', 'adm' => 'UltraOfertas'); foreach ($r as $x) { echo '<p style="margin:0 0 10px"><b>' . $q[$x->de] . '</b> <small>' . esc_html(uog_fecha($x->f)) . '</small><br>' . nl2br(esc_html($x->txt)) . '</p>'; } if ($form) { echo '<form method="post" action="' . esc_url(home_url('/')) . '"><input type="hidden" name="uog_msj" value="ped"><input type="hidden" name="ref" value="' . (int) $o->get_id() . '"><input type="hidden" name="_uog" value="' . wp_create_nonce('uog_msj') . '"><p><textarea name="txt" rows="2" maxlength="800" required placeholder="Escribe un mensaje" style="width:100%"></textarea></p><button class="button uog-b2">Enviar mensaje</button></form>'; } }
add_action('woocommerce_order_details_after_order_table', function ($o) { if (!uog_on() || !is_user_logged_in() || !function_exists('is_wc_endpoint_url') || !is_wc_endpoint_url('view-order') || (int) $o->get_customer_id() !== get_current_user_id()) { return; } echo '<section style="margin:20px 0"><p><a class="button" href="' . esc_url(uog_ras_url($o)) . '">Rastrear este pedido</a></p><h3>Mensajes con la tienda</h3>'; uog_hilo($o); echo '</section>'; }, 5);
