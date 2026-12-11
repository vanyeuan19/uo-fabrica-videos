<?php
/**
 * UO-TIENDA · Marketplace 4: variantes del vendedor y corte semanal de saldos (11 dic 2026, pendiente #30)
 * Código propio sobre Dokan Lite y WooCommerce. No copia nada de Dokan Pro.
 *  1. Variantes: en el panel del vendedor (?uo=variantes) el vendedor convierte un producto suyo en variable con
 *     una característica (talla, color, capacidad…) y, por opción, precio y existencias. Al guardar, el producto
 *     vuelve a revisión (lo hace la moderación del snippet de Marketplace).
 *  2. Corte semanal: cada lunes llega al admin un correo con el saldo de cada vendedor y las solicitudes de retiro
 *     pendientes de Dokan. NO paga nada: los retiros se aprueban y pagan a mano.
 * Escotilla: uomk_off = 1.
 */
if (!defined('ABSPATH')) { return; }
function uomk4_on() { return !get_option('uomk_off') && function_exists('dokan_is_user_seller'); }

add_filter('dokan_get_dashboard_nav', function ($nav) {
    if (!uomk4_on()) { return $nav; }
    $nav['uo-variantes'] = array('title' => 'Variantes', 'icon' => '<i class="fas fa-layer-group"></i>', 'url' => add_query_arg('uo', 'variantes', dokan_get_navigation_url()), 'pos' => 54, 'permission' => 'dokan_view_product_menu');
    return $nav;
}, 22);

function uomk4_mio($pid) { $u = get_current_user_id(); return $u && (int) get_post_field('post_author', $pid) === $u && get_post_type($pid) === 'product'; }

add_action('template_redirect', function () {
    if (!uomk4_on() || ($_POST['uomk4'] ?? '') !== 'var' || !dokan_is_user_seller(get_current_user_id())) { return; }
    if (!wp_verify_nonce($_POST['_uomk4'] ?? '', 'uomk4')) { wp_die('Sesión vencida. Recarga la página.'); }
    $pid = (int) ($_POST['pid'] ?? 0); if (!uomk4_mio($pid)) { wp_die('Ese producto no es tuyo.'); }
    $nombre = mb_substr(sanitize_text_field(wp_unslash($_POST['attr'] ?? '')), 0, 40);
    $filas = array();
    foreach ((array) ($_POST['op'] ?? array()) as $i => $op) {
        $op = mb_substr(sanitize_text_field(wp_unslash($op)), 0, 40); if ($op === '') { continue; }
        $filas[$op] = array('precio' => max(0, round((float) ($_POST['pr'][$i] ?? 0), 2)), 'stock' => max(0, (int) ($_POST['st'][$i] ?? 0)));
        if (count($filas) >= 20) { break; }
    }
    $url = add_query_arg(array('uo' => 'variantes', 'p' => $pid), dokan_get_navigation_url());
    if ($nombre === '' || count($filas) < 2) { set_transient('uomk4_err_' . get_current_user_id(), 'Pon el nombre de la característica y al menos dos opciones.', 60); wp_safe_redirect($url); exit; }
    foreach ($filas as $f) { if ($f['precio'] <= 0) { set_transient('uomk4_err_' . get_current_user_id(), 'Cada opción necesita su precio.', 60); wp_safe_redirect($url); exit; } }
    wp_set_object_terms($pid, 'variable', 'product_type');
    $p = new WC_Product_Variable($pid);
    $a = new WC_Product_Attribute(); $a->set_name($nombre); $a->set_options(array_keys($filas)); $a->set_visible(true); $a->set_variation(true);
    $p->set_attributes(array($a)); $p->save();
    $clave = sanitize_title($nombre); $hay = array();
    foreach ($p->get_children() as $vid) {
        $v = wc_get_product($vid); if (!$v) { continue; } $val = (string) $v->get_attribute($clave);
        if ($val === '' || !isset($filas[$val]) || isset($hay[$val])) { $v->delete(true); continue; }
        $hay[$val] = $v;
    }
    foreach ($filas as $op => $f) {
        $v = $hay[$op] ?? new WC_Product_Variation();
        $v->set_parent_id($pid); $v->set_attributes(array($clave => $op));
        $v->set_regular_price((string) $f['precio']); $v->set_manage_stock(true); $v->set_stock_quantity($f['stock']); $v->set_status('publish');
        $v->save();
    }
    WC_Product_Variable::sync($pid); wc_delete_product_transients($pid);
    wp_update_post(array('ID' => $pid)); // pasa por la moderación del marketplace
    wp_safe_redirect(add_query_arg('ok', 1, $url)); exit;
});

add_action('dokan_dashboard_content_inside_before', function () {
    if (!uomk4_on() || ($_GET['uo'] ?? '') !== 'variantes' || !dokan_is_user_seller(get_current_user_id())) { return; }
    $uid = get_current_user_id(); $pid = (int) ($_GET['p'] ?? 0);
    echo '<div class="uomk2"><h2>Variantes (talla, color, capacidad…)</h2>';
    if (isset($_GET['ok'])) { echo '<div class="dokan-alert dokan-alert-success">Guardado. El producto quedó en revisión.</div>'; }
    $e = get_transient('uomk4_err_' . $uid); if ($e) { delete_transient('uomk4_err_' . $uid); echo '<div class="dokan-alert dokan-alert-danger">' . esc_html($e) . '</div>'; }
    if (!$pid || !uomk4_mio($pid)) {
        $ps = get_posts(array('post_type' => 'product', 'author' => $uid, 'post_status' => array('publish', 'pending', 'draft'), 'posts_per_page' => 100));
        echo '<p>Elige el producto al que quieres ponerle opciones:</p>';
        if (!$ps) { echo '<p>Primero crea un producto.</p>'; }
        else { echo '<ul>'; foreach ($ps as $x) { echo '<li><a href="' . esc_url(add_query_arg(array('uo' => 'variantes', 'p' => $x->ID), dokan_get_navigation_url())) . '">' . esc_html($x->post_title) . '</a></li>'; } echo '</ul>'; }
    } else {
        $p = wc_get_product($pid); $nombre = ''; $filas = array();
        if ($p && $p->is_type('variable')) {
            $at = $p->get_attributes(); $a = $at ? reset($at) : null; $nombre = $a ? $a->get_name() : ''; $clave = sanitize_title($nombre);
            foreach ($p->get_children() as $vid) { $v = wc_get_product($vid); if ($v) { $filas[] = array($v->get_attribute($clave), $v->get_regular_price(), (int) $v->get_stock_quantity()); } }
        }
        while (count($filas) < 4) { $filas[] = array('', '', ''); }
        echo '<p><b>' . esc_html(get_the_title($pid)) . '</b></p><form method="post"><input type="hidden" name="uomk4" value="var"><input type="hidden" name="_uomk4" value="' . wp_create_nonce('uomk4') . '"><input type="hidden" name="pid" value="' . $pid . '">'
            . '<p><label>Característica (ej. Talla, Color, Capacidad)<br><input name="attr" maxlength="40" value="' . esc_attr($nombre) . '" required></label></p>'
            . '<table id="uomk4t"><thead><tr><th>Opción</th><th>Precio (MXN)</th><th>Existencias</th></tr></thead><tbody>';
        foreach ($filas as $f) { echo '<tr><td><input name="op[]" maxlength="40" value="' . esc_attr($f[0]) . '"></td><td><input type="number" step="0.01" min="0" name="pr[]" value="' . esc_attr($f[1]) . '"></td><td><input type="number" min="0" name="st[]" value="' . esc_attr($f[2]) . '"></td></tr>'; }
        echo '</tbody></table><p><a href="#" onclick="var t=document.querySelector(\'#uomk4t tbody\');if(t.rows.length<20)t.appendChild(t.rows[0].cloneNode(true)).querySelectorAll(\'input\').forEach(function(i){i.value=\'\'});return false">+ otra opción</a></p>'
            . '<p><small>Las opciones que borres se eliminan. Deja vacía una fila para ignorarla. Máximo 20.</small></p><p><button class="dokan-btn dokan-btn-theme">Guardar variantes</button></p></form>';
    }
    echo '</div><script>document.addEventListener("DOMContentLoaded",function(){var u=document.querySelector(".uomk2");if(!u)return;[].forEach.call(u.parentNode.children,function(c){if(c!==u&&!/^(SCRIPT|STYLE)$/.test(c.tagName))c.style.display="none";});});</script>';
}, 4);

/* 2. Corte semanal de saldos (no paga nada) */
add_action('init', function () {
    if (!uomk4_on()) { return; }
    if (!wp_next_scheduled('uomk4_corte')) { wp_schedule_event(strtotime('next monday 15:00 UTC'), 'weekly', 'uomk4_corte'); }
});
add_action('uomk4_corte', function () {
    if (!uomk4_on()) { return; }
    global $wpdb; $vs = get_users(array('role__in' => array('seller'), 'number' => 500)); if (!$vs) { return; }
    $l = array();
    foreach ($vs as $u) { $s = function_exists('dokan_get_seller_balance') ? (float) dokan_get_seller_balance($u->ID, false) : 0; if ($s > 0) { $l[] = $u->display_name . ' <' . $u->user_email . '>: $' . number_format($s, 2); } }
    $tw = $wpdb->prefix . 'dokan_withdraw'; $pend = 0;
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $tw)) === $tw) { $pend = (int) $wpdb->get_var("SELECT COUNT(*) FROM $tw WHERE status = 0"); }
    if (!$l && !$pend) { return; }
    wp_mail(get_option('admin_email'), 'Corte semanal de vendedores — UltraOfertas', "Saldo por pagar a cada vendedor:\n" . ($l ? implode("\n", $l) : '(nadie)') . "\n\nSolicitudes de retiro pendientes: $pend\nRevísalas en " . admin_url('admin.php?page=dokan#/withdraw') . "\n\nEste correo no paga nada: los retiros se aprueban y se pagan a mano.");
});
