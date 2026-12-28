<?php
/* Pedidos de punta a punta: etapa, guía, entrega, avisos, proveedor y rastreo público. */
if (!defined('ABSPATH')) { return; }
function uog_paqs() { return array('dhl' => array('DHL', 'https://www.dhl.com/mx-es/home/rastreo.html?tracking-id=%s'), 'fedex' => array('FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s'), 'ups' => array('UPS', 'https://www.ups.com/track?tracknum=%s'), 'estafeta' => array('Estafeta', 'https://www.estafeta.com/'), 'jt' => array('J&T Express', 'https://www.jtexpress.mx/'), '99min' => array('99 Minutos', 'https://www.99minutos.com/'), 'redpack' => array('Redpack', 'https://www.redpack.com.mx/'), 'paquetexpress' => array('Paquetexpress', 'https://www.paquetexpress.com.mx/'), 'correos' => array('Correos de México', 'https://www.correosdemexico.gob.mx/'), 'otra' => array('Otra', '')); }
function uog_vend_de($o) { $v = uomk3_vend_de_pedido($o); return (int) ($v[0] ?? 0); }
function uog_etapas() { return array('por_pagar' => 'Por pagar', 'por_pedir' => 'Pedir al proveedor', 'por_enviar' => 'Por enviar', 'en_camino' => 'En camino', 'entregado' => 'Entregado', 'cancelado' => 'Cancelado', 'reembolsado' => 'Reembolsado'); }
function uog_etapa($o) {
    $s = $o->get_status(); if ($s === 'processing') { $e = $o->get_meta('_uog_envio'); if (is_array($e) && !empty($e['guia'])) { return 'en_camino'; } if (!uog_vend_de($o)) { $c = $o->get_meta('_uog_compra'); if (!is_array($c) || ($c['estado'] ?? '') !== 'pedido') { return 'por_pedir'; } } return 'por_enviar'; }
    return array('completed' => 'entregado', 'refunded' => 'reembolsado', 'cancelled' => 'cancelado', 'failed' => 'cancelado', 'trash' => 'cancelado')[$s] ?? 'por_pagar';
}
function uog_atraso($o) { $e = uog_etapa($o); $p = $o->get_date_paid(); if (!$p) { return 0; } $h = (time() - $p->getTimestamp()) / HOUR_IN_SECONDS; if (in_array($e, array('por_pedir', 'por_enviar'), true)) { $q = $h - uog_cfg('h_envio'); return $q > 0 ? (int) ceil($q) : 0; } return 0; }
/* Solo pedidos que se surten: si uno se partió por vendedor, cuentan las partes y no el total. */
function uog_pedidos($a = array()) { return array_values(array_filter(wc_get_orders($a + array('limit' => 200, 'type' => 'shop_order', 'orderby' => 'date', 'order' => 'DESC')), function ($o) { return $o->get_meta('has_sub_order') != 1 && $o->get_status() !== 'checkout-draft'; })); }

function uog_enviar($o, $paq, $guia, $quien) {
    $q = uog_paqs(); $guia = preg_replace('/[^A-Za-z0-9-]/', '', $guia); if (!isset($q[$paq]) || strlen($guia) < 6) { return 'Revisa la paquetería y el número de guía.'; } if ($o->get_status() !== 'processing') { return 'Ese pedido no está pagado o ya se entregó.'; }
    $rep = wc_get_orders(array('limit' => 1, 'exclude' => array($o->get_id()), 'meta_key' => '_uog_guia', 'meta_value' => $guia)); $ya = is_array($o->get_meta('_uog_envio'));
    $o->update_meta_data('_uog_envio', array('paq' => $paq, 'guia' => $guia, 'f' => $ya ? ($o->get_meta('_uog_envio')['f'] ?? time()) : time(), 'quien' => $quien)); $o->update_meta_data('_uog_guia', $guia); $o->add_order_note('Guía ' . $q[$paq][0] . ' ' . $guia . ' (' . $quien . ')'); $o->save(); uog_bit('ped', $o->get_id(), 'Guía ' . $q[$paq][0] . ' ' . $guia, $quien);
    if ($rep) { uog_bit('ped', $o->get_id(), 'Señal: esa guía ya se usó en el pedido ' . $rep[0]->get_id(), 'sistema'); $o->update_meta_data('_uog_guia_rep', $rep[0]->get_id()); $o->save(); uog_mail(uog_admin(), 'Guía repetida en el pedido ' . $o->get_order_number(), 'Revisa esta guía', '<p>La guía ' . esc_html($guia) . ' ya estaba en el pedido ' . (int) $rep[0]->get_id() . '. Puede ser un error o un vendedor que no envió.</p>' . uog_boton(home_url('/panel-tienda/?v=pedidos&ped=' . $o->get_id()), 'Ver el pedido')); }
    uog_mail($o->get_billing_email(), 'Tu pedido ' . $o->get_order_number() . ' va en camino', 'Tu pedido ya salió', '<p>Hola, ' . esc_html($o->get_shipping_first_name() ?: $o->get_billing_first_name()) . '. Tu paquete va con <b>' . esc_html($q[$paq][0]) . '</b>, guía <b>' . esc_html($guia) . '</b>.</p>' . uog_boton(uog_ras_url($o), 'Ver dónde va') . '<p>Cuando llegue, avísanos desde esa página. Así protegemos tu compra.</p>'); return '';
}
function uog_entregar($o, $como) { if ($o->get_status() !== 'processing') { return; } $o->update_meta_data('_uog_entregado', time()); $o->update_meta_data('_uog_entrega_como', $como); $o->save(); $o->update_status('completed', 'Entregado: ' . $como . '.'); uog_bit('ped', $o->get_id(), 'Entregado: ' . $como); $v = uog_vend_de($o); if ($v) { delete_transient('uog_met_' . $v); } uog_padre($o); }
/* Si todas las partes se entregaron, el pedido completo también. */
function uog_padre($o) { $p = $o->get_parent_id() ? wc_get_order($o->get_parent_id()) : null; if (!$p || $p->get_status() !== 'processing') { return; } foreach (wc_get_orders(array('parent' => $p->get_id(), 'limit' => -1)) as $h) { if ($h->get_status() === 'processing') { return; } } $p->update_status('completed', 'Todas las partes entregadas.'); }

/* ---------- Rastreo público ---------- */
function uog_ras_url($o) { return add_query_arg(array('ped' => $o->get_id(), 'k' => $o->get_order_key()), home_url('/rastrear-pedido/')); }
add_action('wp_head', function () { if (is_page('rastrear-pedido')) { echo '<meta name="robots" content="noindex"><meta name="referrer" content="no-referrer">'; } });
add_shortcode('uog_rastrear', function () {
    if (!uog_on()) { return ''; } ob_start(); uog_css_publico(); $o = null; $er = '';
    if (!empty($_GET['ped']) && !empty($_GET['k'])) { $o = wc_get_order((int) $_GET['ped']); if (!$o || !hash_equals((string) $o->get_order_key(), (string) $_GET['k'])) { $o = null; $er = 'Ese enlace no es válido. Busca tu pedido aquí abajo.'; } }
    elseif (!empty($_POST['uog_ras'])) { if (!uog_freno('ras', 15, HOUR_IN_SECONDS)) { $er = 'Hiciste muchos intentos. Prueba en una hora.'; } else { $x = wc_get_order((int) preg_replace('/\D/', '', (string) $_POST['num'])); if ($x && strtolower($x->get_billing_email()) === strtolower(uog_p('correo', 120))) { $o = $x; } else { $er = 'No encontramos ese pedido con ese correo. Revisa el número: viene en el correo de tu compra.'; } } }
    echo '<div class="uog">'; if (isset($_GET['ok'])) { echo '<div class="uog-caja"><b>Listo, gracias por avisarnos.</b></div>'; }
    if ($o) { $hs = $o->get_meta('has_sub_order') == 1 ? wc_get_orders(array('parent' => $o->get_id(), 'limit' => -1)) : array($o); if (count($hs) > 1) { echo '<p>Tu compra viene de ' . count($hs) . ' tiendas y llega en paquetes separados.</p>'; } foreach ($hs as $h) { uog_ras_vista($h); } }
    else { if ($er) { echo '<div class="uog-er">' . esc_html($er) . '</div>'; } echo '<div class="uog-caja"><form method="post" action="' . esc_url(home_url('/rastrear-pedido/')) . '"><input type="hidden" name="uog_ras" value="1"><label>Número de pedido<input name="num" inputmode="numeric" required></label><label>Correo con el que compraste<input type="email" name="correo" required></label><button class="uog-b">Buscar mi pedido</button></form></div>'; }
    echo '</div>'; return ob_get_clean();
});
function uog_ras_vista($o) {
    $e = uog_etapa($o); $env = $o->get_meta('_uog_envio'); $q = uog_paqs(); $n = array('por_pagar' => 0, 'por_pedir' => 1, 'por_enviar' => 1, 'en_camino' => 2, 'entregado' => 3)[$e] ?? -1; $v = uog_vend_de($o);
    echo '<div class="uog-caja"><h2>Pedido ' . esc_html($o->get_order_number()) . '</h2><p class="sua">' . esc_html(uog_fecha($o->get_date_created()->getTimestamp(), false)) . ($v ? ', lo envía ' . esc_html(uog_tienda_nombre($v)) : '') . '</p>';
    if ($n < 0) { echo '<p><b>' . esc_html(uog_etapas()[$e]) . '.</b></p>'; } else { echo '<ol class="uog-av">'; foreach (array($n ? 'Pago recibido' : 'Esperando tu pago', 'Preparando tu paquete', 'En camino', 'Entregado') as $i => $t) { echo '<li class="' . ($i < $n || $n === 3 ? 'ya' : ($i === $n ? 'es' : '')) . '">' . $t . '</li>'; } echo '</ol>'; }
    if (is_array($env)) { $p = $q[$env['paq']] ?? array('', ''); $u = $p[1] ? sprintf($p[1], rawurlencode($env['guia'])) : ''; echo '<p>' . esc_html($p[0]) . ', guía <b class="uog-cod">' . esc_html($env['guia']) . '</b></p>' . ($u ? '<p><a href="' . esc_url($u) . '" target="_blank" rel="noopener noreferrer">Abrir ' . esc_html($p[0]) . '</a></p>' : ''); }
    echo '<ul class="uog-l">'; foreach ($o->get_items() as $i) { echo '<li>' . esc_html($i->get_name()) . ' × ' . (int) $i->get_quantity() . '</li>'; } echo '</ul>';
    if ($e === 'en_camino') { $h = '<input type="hidden" name="p" value="' . (int) $o->get_id() . '"><input type="hidden" name="k" value="' . esc_attr($o->get_order_key()) . '">'; $pr = uog_problema($o); echo '<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px"><form method="post"><input type="hidden" name="uog_ent" value="si">' . $h . '<button class="uog-b">Ya lo recibí</button></form></div>'; if ($pr) { echo '<p style="margin-top:14px">Ya estamos revisando el problema que nos contaste.</p>'; } else { echo '<details style="margin-top:16px"><summary style="cursor:pointer;font-weight:600">Tengo un problema</summary><form method="post" style="margin-top:12px"><input type="hidden" name="uog_ent" value="no">' . $h . '<label>¿Qué pasó?<textarea name="txt" rows="3" maxlength="800" required></textarea></label><button class="uog-b2">Enviar</button></form></details>'; } }
    echo '</div>';
}
add_action('template_redirect', function () {
    if (!uog_on() || empty($_POST['uog_ent'])) { return; } $o = wc_get_order((int) ($_POST['p'] ?? 0)); if (!$o || !hash_equals((string) $o->get_order_key(), (string) ($_POST['k'] ?? '')) || uog_etapa($o) !== 'en_camino') { wp_safe_redirect(home_url('/rastrear-pedido/')); exit; }
    if ($_POST['uog_ent'] === 'si') { if (uog_problema($o) === 'problema') { $p = $o->get_meta('_uog_problema'); $p['ok'] = time(); $o->update_meta_data('_uog_problema', $p); $o->save(); } uog_entregar($o, 'lo confirmó el cliente'); }
    elseif (!uog_problema($o)) { $t = uog_p('txt', 800, true); $o->update_meta_data('_uog_problema', array('f' => time(), 't' => $t)); $o->add_order_note('El cliente reporta un problema: ' . $t); $o->save(); uog_bit('ped', $o->get_id(), 'Problema: ' . $t, 'cliente'); $v = uog_vend_de($o); uog_mail(uog_admin(), 'Problema con el pedido ' . $o->get_order_number(), 'Un cliente necesita ayuda', '<p>' . esc_html($t) . '</p>' . uog_boton(home_url('/panel-tienda/?v=pedidos&ped=' . $o->get_id()), 'Ver el pedido')); if ($v) { uog_mail(get_userdata($v)->user_email, 'Problema con el pedido ' . $o->get_order_number(), 'El cliente reportó un problema', '<p>' . esc_html(uog_limpia($t)) . '</p><p>El dinero de este pedido queda retenido hasta resolverlo.</p>'); } }
    wp_safe_redirect(add_query_arg('ok', 1, uog_ras_url($o))); exit;
});

/* ---------- Proveedor ---------- */
function uog_costo($o) { $c = $o->get_meta('_uog_compra'); if (is_array($c) && isset($c['costo']) && $c['costo'] !== '') { return array((float) $c['costo'], true, true); } $t = 0; $ok = true; foreach ($o->get_items() as $i) { $x = (float) get_post_meta($i->get_product_id(), '_uot_costo', true); if ($x <= 0) { $ok = false; } $t += $x * $i->get_quantity() + uog_flete($i->get_product_id()); } if (function_exists('uop_env_costo')) { $t += uop_env_costo($o); } return array($t, false, $ok); }
/* Lo que de verdad te queda de un pedido. De un vendedor, tu comisión; de los tuyos, venta menos costo y menos Mercado Pago. */
function uog_ganancia($o) {
    global $wpdb; $tot = (float) $o->get_total() - (float) $o->get_total_refunded(); $mp = uog_mp($tot);
    if (uog_vend_de($o)) { return array(round(uog_desglose($o)['com'] - $mp / 1.16, 2), true); } // la comisión sin IVA, menos Mercado Pago
    list($c, , $ok) = uog_costo($o); return array($tot - $c - $mp, $ok);
}
function uog_prov_txt($o) { $l = array('PEDIDO ' . $o->get_order_number()); foreach ($o->get_items() as $i) { $id = $i->get_product_id(); $l[] = $i->get_quantity() . ' × ' . $i->get_name() . ' | clave ' . (get_post_meta($id, '_uot_clave', true) ?: '—'); } $l[] = 'Entregar a: ' . (trim($o->get_shipping_first_name() . ' ' . $o->get_shipping_last_name()) ?: $o->get_formatted_billing_full_name()); $l[] = trim($o->get_shipping_address_1() . ' ' . $o->get_shipping_address_2()); $l[] = $o->get_shipping_postcode() . ' ' . $o->get_shipping_city() . ', ' . $o->get_shipping_state(); $l[] = 'Tel. ' . ($o->get_shipping_phone() ?: $o->get_billing_phone()); if ($o->get_customer_note()) { $l[] = 'Nota: ' . $o->get_customer_note(); } return implode("\n", array_filter($l)); }
function uog_comprado($o, $ref, $costo, $quien) { $o->update_meta_data('_uog_compra', array('estado' => 'pedido', 'ref' => $ref, 'costo' => $costo, 'f' => time(), 'quien' => $quien)); $o->add_order_note('Pedido al proveedor (' . $quien . '): ' . $ref . ', costo ' . uog_pesos($costo)); $o->save(); uog_bit('compra', $o->get_id(), 'Pedido al proveedor ' . $ref . ', costo ' . uog_pesos($costo), $quien); }
function uog_gasto_hoy() { $s = 0; foreach (wc_get_orders(array('limit' => 200, 'meta_key' => '_uog_compra', 'meta_compare' => 'EXISTS', 'date_modified' => '>' . (time() - 2 * DAY_IN_SECONDS))) as $o) { $c = $o->get_meta('_uog_compra'); if (is_array($c) && ($c['quien'] ?? '') === 'automático' && wp_date('Y-m-d', $c['f']) === wp_date('Y-m-d')) { $s += (float) $c['costo']; } } return $s; }
/* COMPRA AUTOMÁTICA: apagada. Solo corre si Sergio la enciende en Ajustes Y pone un tope diario mayor que cero. */
function uog_compra_activa() { return (int) uog_cfg('compra_auto') === 1 && (float) uog_cfg('tope_dia') > 0; }
function uog_compra_auto($o) {
    if (!uog_compra_activa() || uog_etapa($o) !== 'por_pedir' || $o->get_meta('_uog_compra_falla')) { return 'apagada'; }
    if (!$o->get_transaction_id() && !$o->get_meta('_Mercado_Pago_Payment_IDs')) { return 'sin comprobante de pago'; }
    list($c, , $ok) = uog_costo($o); if (!$ok || $c <= 0) { return 'falta el costo'; } if ($c >= (float) $o->get_total()) { return 'saldría en pérdida'; } if (uog_gasto_hoy() + $c > (float) uog_cfg('tope_dia')) { return 'pasa del tope diario'; }
    foreach ($o->get_items() as $i) { if (get_post_meta($i->get_product_id(), '_uot_prov', true) !== 'dropi' || !get_post_meta($i->get_product_id(), '_dropi_product', true)) { return 'producto sin conexión con el proveedor'; } }
    if (!class_exists('JPIODFW_OrdersModel') || !add_option('uog_candado_' . $o->get_id(), time(), '', false)) { return 'sin conexión u ocupado'; } // un pedido nunca se compra dos veces
    ob_start(); $r = JPIODFW_OrdersModel::GetInstance()->save($o); ob_end_clean(); $o = wc_get_order($o->get_id());
    if ($r === true) { uog_comprado($o, 'Dropi ' . $o->get_meta('_dropi_order_id'), $c, 'automático'); return ''; }
    $o->update_meta_data('_uog_compra_falla', mb_substr((string) $r, 0, 200)); $o->save(); uog_mail(uog_admin(), 'No se pudo pedir al proveedor: ' . $o->get_order_number(), 'Falta un paso tuyo', '<p>El proveedor no aceptó el pedido: ' . esc_html((string) $r) . '</p>' . uog_boton(home_url('/panel-tienda/?v=pedidos&ped=' . $o->get_id()), 'Pedirlo a mano')); return (string) $r;
}
/* Dropify guarda la guía en el pedido cuando el proveedor la manda: se pasa sola al cliente. */
function uog_guia_prov($o) { if (is_array($o->get_meta('_uog_envio'))) { return; } $g = (string) ($o->get_meta('shipping_guide') ?: get_post_meta($o->get_id(), 'shipping_guide', true)); if (strlen(preg_replace('/[^A-Za-z0-9-]/', '', $g)) >= 6) { uog_enviar($o, 'otra', $g, 'proveedor'); } }

/* ---------- Avisos ---------- */
add_action('woocommerce_order_status_processing', function ($id, $o = null) {
    if (!uog_on()) { return; } $o = $o ?: wc_get_order($id); if (!$o || $o->get_meta('has_sub_order') == 1 || $o->get_meta('_uog_avisado')) { return; } $o->update_meta_data('_uog_avisado', time()); $o->save(); $v = uog_vend_de($o);
    if ($v) { uog_mail(get_userdata($v)->user_email, 'Vendiste: pedido ' . $o->get_order_number(), 'Tienes un pedido por enviar', '<p>Ya está pagado. Envíalo en las próximas ' . (int) uog_cfg('h_envio') . ' horas y sube tu guía.</p>' . uog_boton(add_query_arg('uo', 'enviar', dokan_get_navigation_url()), 'Ver el pedido')); }
}, 60, 2);
add_action('uog_hora', function () {
    if (!uog_on()) { return; } $h = (int) wp_date('G');
    foreach (uog_pedidos(array('status' => array('processing'), 'limit' => 300)) as $o) {
        $v = uog_vend_de($o); if (!$v) { uog_guia_prov($o); $o = wc_get_order($o->get_id()); if (uog_compra_activa()) { uog_compra_auto($o); $o = wc_get_order($o->get_id()); } } $e = uog_etapa($o); $env = $o->get_meta('_uog_envio');
        if (in_array($e, array('por_enviar', 'por_pedir'), true) && $v && $h >= 9 && $h < 20) { $p = $o->get_date_paid(); $hs = $p ? (time() - $p->getTimestamp()) / HOUR_IN_SECONDS : 0; $a = (int) $o->get_meta('_uog_rec'); if ($hs > uog_cfg('h_envio') * .6 && $a < 1) { $o->update_meta_data('_uog_rec', 1); $o->save(); uog_mail(get_userdata($v)->user_email, 'Recuerda enviar el pedido ' . $o->get_order_number(), 'Falta tu guía', '<p>El plazo para enviarlo está por terminar.</p>' . uog_boton(add_query_arg('uo', 'enviar', dokan_get_navigation_url()), 'Subir la guía')); } elseif (uog_atraso($o) && $a < 2) { $o->update_meta_data('_uog_rec', 2); $o->save(); uog_bit('ped', $o->get_id(), 'Atrasado: el vendedor no envió a tiempo'); uog_mail(get_userdata($v)->user_email, 'Pedido atrasado: ' . $o->get_order_number(), 'Este pedido va tarde', '<p>Ya pasó el plazo de envío. Los atrasos cuentan en tu reputación y podemos cancelar el pedido.</p>' . uog_boton(add_query_arg('uo', 'enviar', dokan_get_navigation_url()), 'Enviarlo ahora')); uog_mail(uog_admin(), 'Pedido atrasado: ' . $o->get_order_number(), 'Un vendedor va tarde', '<p>' . esc_html(uog_tienda_nombre($v)) . ' no ha enviado el pedido.</p>' . uog_boton(home_url('/panel-tienda/?v=pedidos&ped=' . $o->get_id()), 'Ver el pedido')); } }
        if ($e === 'en_camino' && is_array($env) && !uog_problema($o)) { $d = (time() - (int) $env['f']) / DAY_IN_SECONDS; if ($d >= uog_cfg('d_pregunta') && !$o->get_meta('_uog_preg') && $h >= 9 && $h < 20) { $o->update_meta_data('_uog_preg', time()); $o->save(); uog_mail($o->get_billing_email(), '¿Ya te llegó tu pedido ' . $o->get_order_number() . '?', '¿Ya llegó tu paquete?', '<p>Cuéntanos si ya lo recibiste o si hubo algún problema.</p>' . uog_boton(uog_ras_url($o), 'Responder') . '<p>Si no nos dices nada, lo damos por entregado ' . (int) uog_cfg('d_auto') . ' días después de enviado. Aun así puedes pedir una devolución.</p>'); } if ($d >= uog_cfg('d_auto') && $o->get_meta('_uog_preg') && time() - (int) $o->get_meta('_uog_preg') > 5 * DAY_IN_SECONDS && !$o->get_meta('_uog_guia_rep')) { uog_entregar($o, 'pasó el plazo sin problemas'); } }
    }
    global $wpdb; $wpdb->query($wpdb->prepare('UPDATE ' . uog_t('solic') . " SET estado = 'vencida' WHERE estado = 'sin_confirmar' AND f < %s", wp_date('Y-m-d H:i:s', time() - 3 * DAY_IN_SECONDS)));
    if (uog_cfg('digesto') && $h >= 8 && get_option('uog_dig') !== wp_date('Y-m-d')) { update_option('uog_dig', wp_date('Y-m-d'), false); $t = uog_tareas(); if ($t) { $x = ''; foreach ($t as $q) { $x .= '<li>' . esc_html($q[1]) . '</li>'; } uog_mail(uog_admin(), 'Tu tienda hoy: ' . count($t) . (count($t) === 1 ? ' cosa por hacer' : ' cosas por hacer'), 'Lo que hay que hacer hoy', '<ul>' . $x . '</ul>' . uog_boton(home_url('/panel-tienda/'), 'Abrir mi panel')); } }
});
/* Lo que hay que hacer hoy: [urgente, texto, enlace] */
function uog_tareas() {
    global $wpdb; $u = home_url('/panel-tienda/'); $o = array(); $c = array(); $at = 0;
    foreach (uog_pedidos(array('status' => array('processing', 'completed'), 'limit' => 400)) as $p) { $e = uog_etapa($p); $c[$e] = ($c[$e] ?? 0) + 1; if (uog_atraso($p)) { $at++; } if (uog_problema($p)) { $c['prob'] = ($c['prob'] ?? 0) + 1; } }
    $s = function ($n, $a, $b) { return $n . ' ' . ($n === 1 ? $a : $b); };
    if (!uog_cobro_listo()) { $o[] = array(1, 'Vincula tu cuenta de Mercado Pago: hoy la tienda no puede cobrar', $u . '?v=ajustes#mp'); }
    if ($at) { $o[] = array(1, $s($at, 'pedido atrasado', 'pedidos atrasados'), $u . '?v=pedidos&e=atrasado'); } if (!empty($c['prob'])) { $o[] = array(1, $s($c['prob'], 'problema o devolución por resolver', 'problemas o devoluciones por resolver'), $u . '?v=devoluciones'); }
    if (!empty($c['por_pedir'])) { $o[] = array(1, $s($c['por_pedir'], 'pedido por hacerle al proveedor', 'pedidos por hacerle al proveedor'), $u . '?v=pedidos&e=por_pedir'); }
    $n = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} c ON c.post_id = p.ID AND c.meta_key = '_uot_costo' LEFT JOIN {$wpdb->postmeta} e ON e.post_id = p.ID AND e.meta_key = '_uotx_envio' AND e.meta_value + 0 > 0 WHERE p.post_type = 'product' AND p.post_status = 'publish' AND e.meta_id IS NULL"); if ($n && (!function_exists('uotx_cfg') || !uotx_cfg()['envio'])) { $o[] = array(1, $s($n, 'producto a la venta sin el costo del envío: podrías perder dinero', 'productos a la venta sin el costo del envío: podrías perder dinero'), $u . '?v=ajustes#flete'); }
    $n = (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uog_t('solic') . " WHERE estado = 'por_revisar'"); if ($n) { $o[] = array(0, $s($n, 'vendedor por aprobar', 'vendedores por aprobar'), $u . '?v=vendedores'); }
    $n = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'pending'"); if ($n) { $o[] = array(0, $s($n, 'producto por revisar', 'productos por revisar'), $u . '?v=productos'); }
    $n = (int) $wpdb->get_var('SELECT COUNT(DISTINCT vend) FROM ' . uog_t('rep') . " WHERE estado = 'abierto'"); if ($n) { $o[] = array(1, $s($n, 'vendedor reportado', 'vendedores reportados'), $u . '?v=vendedores#rep'); }
    $n = (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uog_t('msj') . " WHERE leido = 0 AND vend = 0 AND de = 'cli' AND resp IS NULL"); if ($n) { $o[] = array(0, $s($n, 'mensaje por contestar', 'mensajes por contestar'), $u . '?v=mensajes'); }
    $n = (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uog_t('pago') . " WHERE estado = 'por_pagar'"); if ($n) { $o[] = array(1, $s($n, 'vendedor por pagar', 'vendedores por pagar'), $u . '?v=pagos'); }
    $n = (int) $wpdb->get_var('SELECT COUNT(DISTINCT vend) FROM ' . uog_t('msj') . " WHERE tipo = 'sop' AND de = 'ven' AND leido = 0"); if ($n) { $o[] = array(0, $s($n, 'vendedor espera tu respuesta', 'vendedores esperan tu respuesta'), $u . '?v=mensajes'); }
    $n = 0; foreach (get_users(array('role' => 'seller', 'number' => 1000, 'fields' => 'ID')) as $v) { $q = implode(' ', uog_falta_pago((int) $v)); if (strpos($q, 'revises') !== false) { $n++; } } if ($n) { $o[] = array(0, $s($n, 'vendedor con datos de pago por revisar', 'vendedores con datos de pago por revisar'), $u . '?v=pagos#falta'); }
    foreach (get_users(array('role' => 'seller', 'number' => 200, 'fields' => 'ID')) as $v) { if (uog_listo_para_subir((int) $v)) { $o[] = array(0, uog_tienda_nombre($v) . ' ya cumplió su periodo de prueba', $u . '?v=vendedores'); } }
    usort($o, function ($a, $b) { return $b[0] - $a[0]; }); return $o;
}

/* Un correo por cosa: Dokan manda otro igual de «pedido nuevo» y de «completado». Y al entregar, WooCommerce decía «está en camino». */
foreach (array('dokan_vendor_new_order', 'dokan_vendor_completed_order') as $e) { add_filter('woocommerce_email_enabled_' . $e, function ($x) { return uog_on() ? false : $x; }); }
add_filter('woocommerce_email_subject_customer_completed_order', function ($s, $o) { return uog_on() && $o ? 'Tu pedido ' . $o->get_order_number() . ' fue entregado' : $s; }, 20, 2);
add_filter('woocommerce_email_heading_customer_completed_order', function ($s) { return uog_on() ? 'Tu pedido fue entregado' : $s; }, 20);
add_filter('woocommerce_email_additional_content_customer_completed_order', function ($s) { return uog_on() ? 'Si algo no salió bien, entra a tu cuenta y pide la devolución desde el pedido. También puedes calificar a la tienda.' : $s; }, 20);

/* Comisión de Mercado Pago estimada: usa el porcentaje y el cargo fijo de la calculadora de precios, más su IVA. */
function uog_mp($t) { if ($t <= 0) { return 0; } $x = function_exists('uotx_cfg') ? uotx_cfg() : array('mp_pct' => 0, 'mp_fijo' => 0, 'iva' => 16); return round(($t * (float) $x['mp_pct'] / 100 + (float) $x['mp_fijo']) * (1 + (float) $x['iva'] / 100), 2); }
/* El vendedor no puede darse por entregado solo: si cambia el estado desde Dokan, se regresa. Solo cuentan el cliente, el plazo o el administrador. */
add_action('woocommerce_order_status_changed', function ($id, $de, $a, $o) {
    static $ya = false; if (!uog_on() || $ya || !$o || $o->get_meta('has_sub_order') == 1) { return; } $yo = get_current_user_id(); $v = uog_vend_de($o); if (!$v) { return; }
    if ($yo === $v) { $c = $o->get_meta('_uog_entregado') || $a === $de; if (!$c) { $ya = true; $o->update_status($de, 'El vendedor intentó cambiar el estado a «' . $a . '». Se regresó.'); $ya = false; uog_bit('ped', $id, 'Señal: el vendedor intentó cambiar el pedido a ' . $a); } return; }
    if ($a === 'completed' && !$o->get_meta('_uog_entregado') && $yo && user_can($yo, 'manage_woocommerce')) { $o->update_meta_data('_uog_entregado', time()); $o->update_meta_data('_uog_entrega_como', 'lo marcó el administrador'); $o->save(); }
}, 5, 4);

/* Envío del proveedor: el del producto o el general. Sin ese dato, un producto del proveedor no se vende (se vendería perdiendo). */
function uog_flete($pid) { $e = get_post_meta($pid, '_uotx_envio', true); return $e !== '' ? (float) $e : (function_exists('uotx_cfg') ? (float) uotx_cfg()['envio'] : 0.0); }
function uog_recalcula() { $n = 0; foreach (get_posts(array('post_type' => 'product', 'post_status' => array('publish', 'draft', 'pending', 'private'), 'posts_per_page' => 500, 'fields' => 'ids', 'meta_key' => '_uot_costo')) as $id) { if (get_post_meta($id, '_uotx_envio', true) !== '' || (string) get_post_meta($id, '_uotx_auto', true) === '0') { continue; } $d = uotx_desglose_producto($id); $p = $d ? wc_get_product($id) : null; if (!$p || $p->is_type('variable')) { continue; } update_post_meta($id, '_uotx_desglose', $d); if ((float) $p->get_regular_price() !== (float) $d['precio_publico']) { $p->set_regular_price((string) $d['precio_publico']); $p->save(); $n++; } } return $n; }
add_filter('woocommerce_is_purchasable', function ($si, $p) { static $on = null; if (!$si || !$p->get_meta('_uot_prov')) { return $si; } if ($on === null) { $on = uog_cobro_listo(); } return !($on && uog_flete($p->get_id()) <= 0); }, 20, 2);
