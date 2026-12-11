<?php
/**
 * UO-TIENDA · Marketplace: lo que Dokan Lite no trae, hecho a la medida (11 dic 2026, pendiente #30)
 * Código propio enganchado a Dokan Lite y WooCommerce. No copia nada de Dokan Pro.
 *  1. Aprobación de vendedores: los nuevos entran sin poder vender hasta que el admin los aprueba.
 *  2. Moderación de productos: lo que sube un vendedor queda «pendiente» hasta que el admin lo aprueba.
 *  3. Pantalla de vendedores (Herramientas → Vendedores de la tienda): aprobar/pausar, productos, ventas,
 *     comisión y neto de cada vendedor (tabla dokan_orders), y avisos a todos los vendedores.
 *  4. Avisos a vendedores: el admin escribe un aviso; sale arriba en el panel del vendedor y le llega por correo.
 *  5. «Reportar este producto» en la ficha: los reportes caen en la pantalla de vendedores.
 *  6. Privacidad: en el panel del vendedor se ocultan correo y teléfono del cliente (solo nombre y dirección de envío).
 * Escotilla: uomk_off = 1.
 */
if (!defined('ABSPATH')) { return; }
function uomk_on() { return !get_option('uomk_off') && function_exists('dokan_is_user_seller'); }

/* 1. Vendedores nuevos: sin vender hasta aprobación */
add_action('dokan_new_seller_created', function ($uid) {
    if (!uomk_on()) { return; }
    update_user_meta($uid, 'dokan_enable_selling', 'no');
    update_user_meta($uid, '_uomk_estado', 'pendiente');
    wp_mail(get_option('admin_email'), 'Nuevo vendedor por aprobar en UltraOfertas', 'Revisa en ' . admin_url('tools.php?page=uo-vendedores'));
}, 20);

/* 2. Productos de vendedores: pendientes de revisión */
add_filter('wp_insert_post_data', function ($data, $arr) {
    if (!uomk_on() || $data['post_type'] !== 'product' || current_user_can('manage_options')) { return $data; }
    if (!dokan_is_user_seller((int) $data['post_author'])) { return $data; }
    if ($data['post_status'] === 'publish') { $data['post_status'] = 'pending'; }
    return $data;
}, 20, 2);

/* 3 y 4. Pantalla de vendedores */
add_action('admin_menu', function () { add_management_page('Vendedores de la tienda', 'Vendedores de la tienda', 'manage_options', 'uo-vendedores', 'uomk_pantalla'); });
add_action('admin_post_uomk', function () {
    if (!current_user_can('manage_options') || !check_admin_referer('uomk')) { wp_die('Sin permiso'); }
    $acc = sanitize_key($_POST['acc'] ?? ''); $uid = (int) ($_POST['uid'] ?? 0); $pid = (int) ($_POST['pid'] ?? 0);
    if ($acc === 'aprobar' && $uid) { update_user_meta($uid, 'dokan_enable_selling', 'yes'); update_user_meta($uid, '_uomk_estado', 'aprobado'); $u = get_userdata($uid); if ($u) { wp_mail($u->user_email, 'Tu tienda en UltraOfertas fue aprobada', 'Ya puedes publicar tus productos: ' . home_url('/dashboard/')); } }
    if ($acc === 'pausar' && $uid) { update_user_meta($uid, 'dokan_enable_selling', 'no'); update_user_meta($uid, '_uomk_estado', 'pausado'); }
    if ($acc === 'prod_ok' && $pid) { wp_update_post(array('ID' => $pid, 'post_status' => 'publish')); }
    if ($acc === 'prod_no' && $pid) { wp_update_post(array('ID' => $pid, 'post_status' => 'draft')); update_post_meta($pid, '_uomk_rechazo', sanitize_text_field(wp_unslash($_POST['motivo'] ?? ''))); }
    if ($acc === 'aviso') {
        $t = sanitize_text_field(wp_unslash($_POST['titulo'] ?? '')); $x = sanitize_textarea_field(wp_unslash($_POST['texto'] ?? ''));
        if ($t !== '') {
            $av = (array) get_option('uomk_avisos', array()); array_unshift($av, array('t' => $t, 'x' => $x, 'f' => current_time('mysql'))); update_option('uomk_avisos', array_slice($av, 0, 20), false);
            foreach (get_users(array('role__in' => array('seller', 'vendor'), 'fields' => array('user_email'))) as $u) { wp_mail($u->user_email, 'Aviso de UltraOfertas: ' . $t, $x); }
        }
    }
    if ($acc === 'reporte_ok') { $r = (array) get_option('uomk_reportes', array()); $i = (int) ($_POST['i'] ?? -1); if (isset($r[$i])) { $r[$i]['hecho'] = 1; update_option('uomk_reportes', $r, false); } }
    wp_safe_redirect(admin_url('tools.php?page=uo-vendedores&ok=1')); exit;
});
function uomk_btn($acc, $extra = '', $txt = '', $cls = 'secondary') {
    return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="display:inline">' . wp_nonce_field('uomk', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uomk"><input type="hidden" name="acc" value="' . esc_attr($acc) . '">' . $extra . get_submit_button($txt, $cls . ' small', 'b', false) . '</form> ';
}
function uomk_pantalla() {
    global $wpdb;
    echo '<div class="wrap" style="max-width:1150px"><h1>Vendedores de la tienda</h1>';
    if (!function_exists('dokan_is_user_seller')) { echo '<p>Dokan Lite no está activo.</p></div>'; return; }
    if (isset($_GET['ok'])) { echo '<div class="notice notice-success"><p>Hecho.</p></div>'; }
    $tabla = $wpdb->prefix . 'dokan_orders';
    $hay = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $tabla)) === $tabla;
    $vend = get_users(array('role__in' => array('seller'), 'number' => 200));
    echo '<h2>Vendedores (' . count($vend) . ')</h2><table class="widefat striped"><thead><tr><th>Tienda</th><th>Estado</th><th>Productos</th><th>Pedidos 30 d</th><th>Ventas 30 d</th><th>Neto vendedor</th><th>Comisión sitio</th><th></th></tr></thead><tbody>';
    if (!$vend) { echo '<tr><td colspan="8">Todavía no hay vendedores.</td></tr>'; }
    foreach ($vend as $u) {
        $info = get_user_meta($u->ID, 'dokan_profile_settings', true); $nom = is_array($info) && !empty($info['store_name']) ? $info['store_name'] : $u->display_name;
        $st = get_user_meta($u->ID, 'dokan_enable_selling', true) === 'yes' ? 'aprobado' : (get_user_meta($u->ID, '_uomk_estado', true) ?: 'pendiente');
        $np = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'product' AND post_author = %d AND post_status IN ('publish','pending')", $u->ID));
        $v = $hay ? $wpdb->get_row($wpdb->prepare("SELECT COUNT(*) n, SUM(order_total) t, SUM(net_amount) net FROM $tabla WHERE seller_id = %d AND order_status IN ('wc-processing','wc-completed') AND order_id IN (" . (get_option('woocommerce_custom_orders_table_enabled') === 'yes' ? "SELECT id FROM {$wpdb->prefix}wc_orders WHERE date_created_gmt >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 30 DAY)" : "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'shop_order' AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)") . ")", $u->ID)) : null;
        $t = $v ? (float) $v->t : 0; $net = $v ? (float) $v->net : 0;
        echo '<tr><td><b>' . esc_html($nom) . '</b><br><small>' . esc_html($u->user_email) . '</small></td><td>' . esc_html($st) . '</td><td>' . $np . '</td><td>' . (int) ($v ? $v->n : 0) . '</td><td>$' . number_format($t, 2) . '</td><td>$' . number_format($net, 2) . '</td><td>$' . number_format($t - $net, 2) . '</td><td>'
            . ($st !== 'aprobado' ? uomk_btn('aprobar', '<input type="hidden" name="uid" value="' . $u->ID . '">', 'Aprobar', 'primary') : uomk_btn('pausar', '<input type="hidden" name="uid" value="' . $u->ID . '">', 'Pausar')) . '</td></tr>';
    }
    echo '</tbody></table>';
    $pend = get_posts(array('post_type' => 'product', 'post_status' => 'pending', 'posts_per_page' => 50));
    echo '<h2>Productos por aprobar (' . count($pend) . ')</h2>';
    if (!$pend) { echo '<p>Nada pendiente.</p>'; }
    else { echo '<table class="widefat striped"><tbody>'; foreach ($pend as $p) { $pr = function_exists('wc_get_product') ? wc_get_product($p->ID) : null; echo '<tr><td>' . get_the_post_thumbnail($p->ID, array(50, 50)) . '</td><td><a href="' . esc_url(get_edit_post_link($p->ID)) . '">' . esc_html($p->post_title) . '</a><br><small>' . esc_html(get_the_author_meta('display_name', $p->post_author)) . '</small></td><td>$' . esc_html($pr ? $pr->get_price() : '') . '</td><td>' . uomk_btn('prod_ok', '<input type="hidden" name="pid" value="' . $p->ID . '">', 'Aprobar', 'primary') . uomk_btn('prod_no', '<input type="hidden" name="pid" value="' . $p->ID . '"><input name="motivo" placeholder="motivo" style="width:140px">', 'Rechazar') . '</td></tr>'; } echo '</tbody></table>'; }
    $rep = (array) get_option('uomk_reportes', array());
    echo '<h2>Reportes de productos</h2>';
    $abiertos = array_filter($rep, function ($r) { return empty($r['hecho']); });
    if (!$abiertos) { echo '<p>Sin reportes abiertos.</p>'; }
    else { echo '<table class="widefat striped"><tbody>'; foreach ($rep as $i => $r) { if (!empty($r['hecho'])) { continue; } echo '<tr><td>' . esc_html($r['f']) . '</td><td><a href="' . esc_url(get_permalink((int) $r['pid'])) . '" target="_blank">' . esc_html(get_the_title((int) $r['pid'])) . '</a></td><td>' . esc_html($r['m']) . '</td><td>' . uomk_btn('reporte_ok', '<input type="hidden" name="i" value="' . (int) $i . '">', 'Atendido') . '</td></tr>'; } echo '</tbody></table>'; }
    echo '<h2>Aviso a todos los vendedores</h2><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' . wp_nonce_field('uomk', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uomk"><input type="hidden" name="acc" value="aviso"><p><input name="titulo" placeholder="Título" class="regular-text"></p><p><textarea name="texto" rows="3" class="large-text" placeholder="Mensaje"></textarea></p>' . get_submit_button('Enviar aviso', 'secondary', 'b', false) . '</form>';
    echo '</div>';
}

/* 4. El aviso más reciente, arriba del panel del vendedor */
add_action('dokan_dashboard_content_inside_before', function () {
    if (!uomk_on()) { return; }
    $av = (array) get_option('uomk_avisos', array());
    if ($av) { echo '<div style="background:#fff8e1;border-left:4px solid #ffc000;padding:10px 14px;margin-bottom:14px;border-radius:6px"><b>📢 ' . esc_html($av[0]['t']) . '</b><br>' . nl2br(esc_html($av[0]['x'])) . '</div>'; }
    $uid = get_current_user_id();
    if (get_user_meta($uid, 'dokan_enable_selling', true) !== 'yes') { echo '<div style="background:#e3f2fd;padding:10px 14px;margin-bottom:14px;border-radius:6px">Tu tienda está en revisión. Te avisamos por correo cuando la aprobemos.</div>'; }
});

/* 5. Reportar producto */
add_action('woocommerce_product_meta_end', function () {
    if (!uomk_on()) { return; }
    global $product; if (!$product) { return; }
    $aj = esc_url(admin_url('admin-ajax.php')); $n = wp_create_nonce('uomk_rep');
    echo '<p style="font-size:12px;margin-top:8px"><a href="#" id="uomk-rep">⚑ Reportar este producto</a></p><script>(function(){var a=document.getElementById("uomk-rep");if(!a)return;a.onclick=function(e){e.preventDefault();var m=prompt("¿Qué problema tiene este producto? (falso, engañoso, prohibido, otro)");if(!m)return;var f=new FormData();f.append("action","uomk_rep");f.append("n","' . $n . '");f.append("pid","' . (int) $product->get_id() . '");f.append("m",m);fetch("' . $aj . '",{method:"POST",body:f}).then(function(){a.textContent="Gracias, lo revisaremos.";});};})();</script>';
});
function uomk_rep() {
    if (!uomk_on() || !wp_verify_nonce($_POST['n'] ?? '', 'uomk_rep')) { wp_send_json(array('ok' => false)); }
    $ip = md5((string) ($_SERVER['REMOTE_ADDR'] ?? '')); $k = 'uomk_rep_' . $ip;
    if (get_transient($k)) { wp_send_json(array('ok' => false, 'm' => 'espera')); }
    set_transient($k, 1, 10 * MINUTE_IN_SECONDS);
    $r = (array) get_option('uomk_reportes', array());
    array_unshift($r, array('pid' => (int) ($_POST['pid'] ?? 0), 'm' => mb_substr(sanitize_text_field(wp_unslash($_POST['m'] ?? '')), 0, 300), 'f' => current_time('mysql')));
    update_option('uomk_reportes', array_slice($r, 0, 200), false);
    wp_send_json(array('ok' => true));
}
add_action('wp_ajax_uomk_rep', 'uomk_rep'); add_action('wp_ajax_nopriv_uomk_rep', 'uomk_rep');

/* 6. Privacidad del cliente en el panel del vendedor */
add_filter('woocommerce_order_get_billing_email', function ($v, $o) { return (uomk_on() && !is_admin() && function_exists('dokan_is_seller_dashboard') && dokan_is_seller_dashboard()) ? '(oculto)' : $v; }, 20, 2);
add_filter('woocommerce_order_get_billing_phone', function ($v, $o) { return (uomk_on() && !is_admin() && function_exists('dokan_is_seller_dashboard') && dokan_is_seller_dashboard()) ? '(oculto)' : $v; }, 20, 2);
