<?php
/**
 * UO-TIENDA · Marketplace 3: devoluciones, reseñas de tienda y verificación de vendedores (11 dic 2026, pendiente #30)
 * Código propio sobre Dokan Lite y WooCommerce. No copia nada de Dokan Pro.
 *  1. Devoluciones: el cliente la pide desde «Mi cuenta → pedido» (hasta 30 días). El admin la acepta o rechaza
 *     en Herramientas → Devoluciones; se avisa al cliente y al vendedor por correo. El reembolso del dinero
 *     lo hace el admin a mano en el pedido (esto no mueve dinero).
 *  2. Garantía y política de cada vendedor: se capturan en el panel del vendedor (?uo=politicas) y salen en la ficha.
 *  3. Reseñas de tienda: solo quien compró a ese vendedor (pedido completado) califica de 1 a 5, una vez por pedido.
 *     Promedio en la ficha y en la página de la tienda.
 *  4. Verificación: el vendedor captura razón social, RFC y teléfono; el admin marca «verificado» y sale la insignia.
 *     No se suben identificaciones ni archivos.
 * Escotilla: uomk_off = 1.
 */
if (!defined('ABSPATH')) { return; }
function uomk3_on() { return !get_option('uomk_off') && function_exists('dokan_is_user_seller'); }
function uomk3_vend_de_pedido($o) {
    $v = array(); foreach ($o->get_items() as $it) { $a = (int) get_post_field('post_author', $it->get_product_id()); if ($a && dokan_is_user_seller($a) && !user_can($a, 'manage_options')) { $v[$a] = 1; } }
    return array_keys($v);
}
function uomk3_pol($uid) { $p = get_user_meta($uid, '_uomk3_pol', true); return wp_parse_args(is_array($p) ? $p : array(), array('garantia' => '', 'devol' => '', 'razon' => '', 'rfc' => '', 'tel' => '')); }
function uomk3_resenas($uid) { $r = get_user_meta($uid, '_uomk3_resenas', true); return is_array($r) ? $r : array(); }
function uomk3_prom($uid) { $r = uomk3_resenas($uid); if (!$r) { return array(0, 0); } $s = 0; foreach ($r as $x) { $s += (int) $x['n']; } return array(round($s / count($r), 1), count($r)); }
function uomk3_estrellas($n) { $n = (int) round($n); return str_repeat('★', $n) . str_repeat('☆', 5 - $n); }

/* 1 y 3. En «Mi cuenta → ver pedido»: pedir devolución y calificar la tienda */
add_action('woocommerce_order_details_after_order_table', function ($o) {
    if (!uomk3_on() || !is_user_logged_in() || !function_exists('is_wc_endpoint_url') || !is_wc_endpoint_url('view-order') || (int) $o->get_customer_id() !== get_current_user_id()) { return; }
    $n = wp_create_nonce('uomk3'); $st = $o->get_status();
    echo '<section class="uomk3" style="margin:20px 0;padding:14px;border:1px solid #eee;border-radius:8px">';
    if (isset($_GET['uomk3ok'])) { echo '<p style="color:#2e7d32">Listo, recibimos tu mensaje.</p>'; }
    $dev = $o->get_meta('_uomk3_dev');
    $fecha = $o->get_date_completed() ?: $o->get_date_paid();
    $dentro = $fecha && (time() - $fecha->getTimestamp()) < 30 * DAY_IN_SECONDS;
    if (is_array($dev) && $dev) { echo '<p><b>Devolución:</b> ' . esc_html($dev['estado']) . ($dev['nota'] ? ' — ' . esc_html($dev['nota']) : '') . '</p>'; }
    elseif (in_array($st, array('processing', 'completed'), true) && $dentro) {
        echo '<details><summary style="cursor:pointer"><b>Solicitar devolución o garantía</b></summary><form method="post"><input type="hidden" name="uomk3" value="dev"><input type="hidden" name="_uomk3" value="' . $n . '"><input type="hidden" name="oid" value="' . (int) $o->get_id() . '">'
            . '<p><select name="motivo"><option>Llegó dañado</option><option>No es lo que pedí</option><option>No funciona / garantía</option><option>Ya no lo quiero</option><option>Otro</option></select></p>'
            . '<p><textarea name="detalle" rows="3" style="width:100%" maxlength="1000" placeholder="Cuéntanos qué pasó"></textarea></p><p><button class="button">Enviar solicitud</button></p></form></details>';
    }
    if ($st === 'completed') {
        foreach (uomk3_vend_de_pedido($o) as $v) {
            $ya = false; foreach (uomk3_resenas($v) as $r) { if ((int) $r['o'] === $o->get_id()) { $ya = true; } }
            if ($ya) { continue; }
            $info = get_user_meta($v, 'dokan_profile_settings', true); $nom = is_array($info) && !empty($info['store_name']) ? $info['store_name'] : get_the_author_meta('display_name', $v);
            echo '<form method="post" style="margin-top:10px"><input type="hidden" name="uomk3" value="resena"><input type="hidden" name="_uomk3" value="' . $n . '"><input type="hidden" name="oid" value="' . (int) $o->get_id() . '"><input type="hidden" name="v" value="' . (int) $v . '">'
                . '<b>Califica a la tienda ' . esc_html($nom) . ':</b> <select name="n"><option value="5">★★★★★</option><option value="4">★★★★</option><option value="3">★★★</option><option value="2">★★</option><option value="1">★</option></select> '
                . '<input name="c" maxlength="400" placeholder="Comentario (opcional)" style="width:50%"> <button class="button">Enviar</button></form>';
        }
    }
    echo '</section>';
});
add_action('template_redirect', function () {
    if (!uomk3_on() || empty($_POST['uomk3']) || !is_user_logged_in()) { return; }
    $acc = sanitize_key($_POST['uomk3']);
    if (in_array($acc, array('dev', 'resena'), true)) {
        if (!wp_verify_nonce($_POST['_uomk3'] ?? '', 'uomk3')) { wp_die('Sesión vencida. Recarga la página.'); }
        $o = wc_get_order((int) ($_POST['oid'] ?? 0)); if (!$o || (int) $o->get_customer_id() !== get_current_user_id()) { wp_die('Pedido no válido.'); }
        if ($acc === 'dev' && !$o->get_meta('_uomk3_dev')) {
            $d = array('estado' => 'pendiente', 'motivo' => sanitize_text_field(wp_unslash($_POST['motivo'] ?? '')), 'detalle' => mb_substr(sanitize_textarea_field(wp_unslash($_POST['detalle'] ?? '')), 0, 1000), 'f' => current_time('mysql'), 'nota' => '');
            $o->update_meta_data('_uomk3_dev', $d); $o->add_order_note('Solicitud de devolución: ' . $d['motivo'] . '. ' . $d['detalle']); $o->save();
            $idx = (array) get_option('uomk3_devs', array()); array_unshift($idx, $o->get_id()); update_option('uomk3_devs', array_slice(array_unique($idx), 0, 500), false);
            $txt = 'Pedido #' . $o->get_order_number() . ': ' . $d['motivo'] . "\n" . $d['detalle'];
            wp_mail(get_option('admin_email'), 'Solicitud de devolución en UltraOfertas', $txt . "\n\n" . admin_url('tools.php?page=uo-devoluciones'));
            foreach (uomk3_vend_de_pedido($o) as $v) { $u = get_userdata($v); if ($u) { wp_mail($u->user_email, 'Solicitud de devolución, pedido #' . $o->get_order_number(), $txt); } }
        }
        if ($acc === 'resena' && $o->get_status() === 'completed') {
            $v = (int) ($_POST['v'] ?? 0);
            if (in_array($v, uomk3_vend_de_pedido($o), true)) {
                $r = uomk3_resenas($v); foreach ($r as $x) { if ((int) $x['o'] === $o->get_id()) { $v = 0; } }
                if ($v) { array_unshift($r, array('o' => $o->get_id(), 'n' => max(1, min(5, (int) ($_POST['n'] ?? 5))), 'c' => mb_substr(sanitize_text_field(wp_unslash($_POST['c'] ?? '')), 0, 400), 'q' => $o->get_billing_first_name(), 'f' => current_time('Y-m-d'))); update_user_meta($v, '_uomk3_resenas', array_slice($r, 0, 500)); }
            }
        }
        wp_safe_redirect(add_query_arg('uomk3ok', 1, $o->get_view_order_url())); exit;
    }
    if ($acc === 'pol' && dokan_is_user_seller(get_current_user_id())) {
        if (!wp_verify_nonce($_POST['_uomk3'] ?? '', 'uomk3')) { wp_die('Sesión vencida. Recarga la página.'); }
        $uid = get_current_user_id(); $p = uomk3_pol($uid); $antes = $p['rfc'] . $p['razon'];
        foreach (array('garantia', 'devol') as $k) { $p[$k] = mb_substr(sanitize_textarea_field(wp_unslash($_POST[$k] ?? '')), 0, 600); }
        $p['razon'] = mb_substr(sanitize_text_field(wp_unslash($_POST['razon'] ?? '')), 0, 120);
        $p['rfc'] = strtoupper(preg_replace('/[^A-Za-z0-9&Ññ]/u', '', (string) ($_POST['rfc'] ?? '')));
        $p['tel'] = preg_replace('/[^0-9+ ]/', '', (string) ($_POST['tel'] ?? ''));
        update_user_meta($uid, '_uomk3_pol', $p);
        if ($antes !== $p['rfc'] . $p['razon']) { delete_user_meta($uid, '_uomk3_verif'); if ($p['rfc']) { wp_mail(get_option('admin_email'), 'Vendedor pide verificación', get_userdata($uid)->user_email . ' — ' . $p['razon'] . ' — RFC ' . $p['rfc'] . "\n" . admin_url('tools.php?page=uo-devoluciones')); } }
        wp_safe_redirect(add_query_arg(array('uo' => 'politicas', 'ok' => 1), dokan_get_navigation_url())); exit;
    }
});

/* 2 y 4. Panel del vendedor: «Políticas y verificación» */
add_filter('dokan_get_dashboard_nav', function ($nav) {
    if (!uomk3_on()) { return $nav; }
    $nav['uo-politicas'] = array('title' => 'Garantía y verificación', 'icon' => '<i class="fas fa-shield-alt"></i>', 'url' => add_query_arg('uo', 'politicas', dokan_get_navigation_url()), 'pos' => 58, 'permission' => 'dokan_view_store_settings_menu');
    return $nav;
}, 21);
add_action('dokan_dashboard_content_inside_before', function () {
    if (!uomk3_on() || ($_GET['uo'] ?? '') !== 'politicas' || !dokan_is_user_seller(get_current_user_id())) { return; }
    $uid = get_current_user_id(); $p = uomk3_pol($uid); $ver = get_user_meta($uid, '_uomk3_verif', true); list($pr, $nr) = uomk3_prom($uid);
    echo '<div class="uomk2">' . (isset($_GET['ok']) ? '<div class="dokan-alert dokan-alert-success">Guardado.</div>' : '')
        . '<h2>Garantía y verificación</h2><p>Calificación de tu tienda: ' . ($nr ? uomk3_estrellas($pr) . ' ' . $pr . ' (' . $nr . ' reseñas)' : 'aún sin reseñas') . '</p>'
        . '<form method="post"><input type="hidden" name="uomk3" value="pol"><input type="hidden" name="_uomk3" value="' . wp_create_nonce('uomk3') . '">'
        . '<p><label>Garantía que das (sale en tus productos)<br><textarea name="garantia" rows="2" style="width:100%" maxlength="600">' . esc_textarea($p['garantia']) . '</textarea></label></p>'
        . '<p><label>Política de devoluciones<br><textarea name="devol" rows="2" style="width:100%" maxlength="600">' . esc_textarea($p['devol']) . '</textarea></label></p>'
        . '<h3>Verificación ' . ($ver ? '<span style="color:#2e7d32">✔ Verificado</span>' : '<small>(pendiente)</small>') . '</h3><p>Con estos datos revisamos tu tienda y te ponemos la insignia de verificado. Si los cambias, se vuelve a revisar.</p>'
        . '<p><label>Razón social o nombre<br><input name="razon" maxlength="120" value="' . esc_attr($p['razon']) . '"></label></p>'
        . '<p><label>RFC<br><input name="rfc" maxlength="13" value="' . esc_attr($p['rfc']) . '"></label></p>'
        . '<p><label>Teléfono de contacto para la tienda<br><input name="tel" maxlength="20" value="' . esc_attr($p['tel']) . '"></label></p>'
        . '<p><button class="dokan-btn dokan-btn-theme">Guardar</button></p></form></div>'
        . '<script>document.addEventListener("DOMContentLoaded",function(){var u=document.querySelector(".uomk2");if(!u)return;[].forEach.call(u.parentNode.children,function(c){if(c!==u&&!/^(SCRIPT|STYLE)$/.test(c.tagName))c.style.display="none";});});</script>';
}, 6);

/* Ficha del producto y página de la tienda: insignia, calificación y garantía */
function uomk3_bloque($v) {
    list($pr, $nr) = uomk3_prom($v); $p = uomk3_pol($v); $x = array();
    if (get_user_meta($v, '_uomk3_verif', true)) { $x[] = '<span style="color:#2e7d32">✔ Vendedor verificado</span>'; }
    if ($nr) { $x[] = '<span style="color:#f5a623">' . uomk3_estrellas($pr) . '</span> ' . $pr . ' (' . $nr . ')'; }
    $h = $x ? '<p style="font-size:13px;margin:4px 0">' . implode(' · ', $x) . '</p>' : '';
    if ($p['garantia'] !== '') { $h .= '<p style="font-size:13px;margin:4px 0">🛡️ Garantía: ' . esc_html($p['garantia']) . '</p>'; }
    return $h;
}
add_action('woocommerce_single_product_summary', function () {
    if (!uomk3_on()) { return; } global $product; if (!$product) { return; }
    $v = (int) get_post_field('post_author', $product->get_id()); if (dokan_is_user_seller($v) && !user_can($v, 'manage_options')) { echo uomk3_bloque($v); }
}, 26);
add_action('dokan_store_profile_frame_after', function ($store_user) {
    if (!uomk3_on()) { return; } $v = is_object($store_user) ? (int) $store_user->ID : (int) $store_user; if (!$v) { return; }
    echo '<div style="padding:10px 0">' . uomk3_bloque($v);
    $r = array_slice(uomk3_resenas($v), 0, 5);
    foreach ($r as $x) { echo '<p style="font-size:13px;margin:2px 0"><span style="color:#f5a623">' . uomk3_estrellas($x['n']) . '</span> ' . esc_html($x['c']) . ' <small>— ' . esc_html($x['q']) . ', ' . esc_html($x['f']) . '</small>' . (!empty($x['r']) ? '<br><b>Respuesta de la tienda:</b> ' . esc_html($x['r']) : '') . '</p>'; }
    echo '</div>';
}, 20);

/* Admin: Herramientas → Devoluciones y verificación */
add_action('admin_menu', function () { add_management_page('Devoluciones y verificación', 'Devoluciones', 'manage_options', 'uo-devoluciones', 'uomk3_pantalla'); });
add_action('admin_post_uomk3', function () {
    if (!current_user_can('manage_options') || !check_admin_referer('uomk3a')) { wp_die('Sin permiso'); }
    $acc = sanitize_key($_POST['acc'] ?? '');
    if (in_array($acc, array('aceptar', 'rechazar', 'cerrar'), true)) {
        $o = wc_get_order((int) ($_POST['oid'] ?? 0));
        if ($o && is_array($d = $o->get_meta('_uomk3_dev'))) {
            $d['estado'] = array('aceptar' => 'aceptada', 'rechazar' => 'rechazada', 'cerrar' => 'cerrada')[$acc];
            $d['nota'] = mb_substr(sanitize_text_field(wp_unslash($_POST['nota'] ?? '')), 0, 300);
            $o->update_meta_data('_uomk3_dev', $d); $o->add_order_note('Devolución ' . $d['estado'] . '. ' . $d['nota']); $o->save();
            if ($acc !== 'cerrar') {
                $txt = 'Tu solicitud de devolución del pedido #' . $o->get_order_number() . ' fue ' . $d['estado'] . '. ' . $d['nota'] . "\n" . $o->get_view_order_url();
                wp_mail($o->get_billing_email(), 'Tu devolución en UltraOfertas', $txt);
                foreach (uomk3_vend_de_pedido($o) as $v) { $u = get_userdata($v); if ($u) { wp_mail($u->user_email, 'Devolución ' . $d['estado'] . ', pedido #' . $o->get_order_number(), $d['nota']); } }
            }
        }
    }
    if (in_array($acc, array('verificar', 'quitar'), true)) { $uid = (int) ($_POST['uid'] ?? 0); if ($uid) { if ($acc === 'verificar') { update_user_meta($uid, '_uomk3_verif', current_time('mysql')); } else { delete_user_meta($uid, '_uomk3_verif'); } } }
    wp_safe_redirect(admin_url('tools.php?page=uo-devoluciones&ok=1')); exit;
});
function uomk3_btn($acc, $extra, $txt, $cls = 'secondary') { return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="display:inline">' . wp_nonce_field('uomk3a', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uomk3"><input type="hidden" name="acc" value="' . esc_attr($acc) . '">' . $extra . get_submit_button($txt, $cls . ' small', 'b', false) . '</form> '; }
function uomk3_pantalla() {
    echo '<div class="wrap" style="max-width:1150px"><h1>Devoluciones y verificación</h1>' . (isset($_GET['ok']) ? '<div class="notice notice-success"><p>Hecho.</p></div>' : '');
    echo '<p>El reembolso del dinero se hace a mano desde el pedido (botón «Reembolso» de WooCommerce). Esta pantalla solo registra y avisa.</p><h2>Solicitudes de devolución</h2>';
    $ids = (array) get_option('uomk3_devs', array()); $n = 0;
    echo '<table class="widefat striped"><thead><tr><th>Pedido</th><th>Fecha</th><th>Motivo</th><th>Estado</th><th></th></tr></thead><tbody>';
    foreach ($ids as $id) {
        $o = wc_get_order((int) $id); if (!$o) { continue; } $d = $o->get_meta('_uomk3_dev'); if (!is_array($d)) { continue; } $n++;
        $h = '<input type="hidden" name="oid" value="' . (int) $id . '">'; $nota = '<input name="nota" placeholder="nota para el cliente" style="width:170px">';
        echo '<tr><td><a href="' . esc_url($o->get_edit_order_url()) . '">#' . esc_html($o->get_order_number()) . '</a><br><small>$' . esc_html($o->get_total()) . '</small></td><td>' . esc_html($d['f']) . '</td><td><b>' . esc_html($d['motivo']) . '</b><br><small>' . esc_html($d['detalle']) . '</small></td><td>' . esc_html($d['estado']) . ($d['nota'] ? '<br><small>' . esc_html($d['nota']) . '</small>' : '') . '</td><td>'
            . ($d['estado'] === 'pendiente' ? uomk3_btn('aceptar', $h . $nota, 'Aceptar', 'primary') . uomk3_btn('rechazar', $h . '<input name="nota" placeholder="motivo" style="width:120px">', 'Rechazar') : ($d['estado'] === 'aceptada' ? uomk3_btn('cerrar', $h, 'Cerrar (ya se reembolsó)') : '')) . '</td></tr>';
    }
    if (!$n) { echo '<tr><td colspan="5">Ninguna solicitud.</td></tr>'; }
    echo '</tbody></table><h2>Verificación de vendedores</h2><table class="widefat striped"><thead><tr><th>Vendedor</th><th>Razón social</th><th>RFC</th><th>Teléfono</th><th>Reseñas</th><th></th></tr></thead><tbody>';
    $vs = get_users(array('role__in' => array('seller'), 'number' => 200)); if (!$vs) { echo '<tr><td colspan="6">Todavía no hay vendedores.</td></tr>'; }
    foreach ($vs as $u) { $p = uomk3_pol($u->ID); $ver = get_user_meta($u->ID, '_uomk3_verif', true); list($pr, $nr) = uomk3_prom($u->ID); $h = '<input type="hidden" name="uid" value="' . $u->ID . '">';
        echo '<tr><td>' . esc_html($u->display_name) . '<br><small>' . esc_html($u->user_email) . '</small></td><td>' . esc_html($p['razon']) . '</td><td>' . esc_html($p['rfc']) . '</td><td>' . esc_html($p['tel']) . '</td><td>' . ($nr ? $pr . ' ★ (' . $nr . ')' : '—') . '</td><td>' . ($ver ? '✔ ' . uomk3_btn('quitar', $h, 'Quitar') : ($p['rfc'] ? uomk3_btn('verificar', $h, 'Verificar', 'primary') : '<small>sin datos</small>')) . '</td></tr>'; }
    echo '</tbody></table></div>';
}
