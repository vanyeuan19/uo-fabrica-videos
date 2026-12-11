<?php
/**
 * UO-TIENDA · Marketplace 2: envíos, cupones y reportes del vendedor (11 dic 2026, pendiente #30)
 * Código propio sobre Dokan Lite y WooCommerce. No copia nada de Dokan Pro.
 *  1. Panel del vendedor: tres secciones nuevas en el menú (?uo=envios, ?uo=cupones, ?uo=reportes).
 *  2. Envíos por vendedor: cada vendedor fija su tarifa, el monto para envío gratis y los días de entrega.
 *     El método de envío «Envío UltraOfertas» suma la tarifa de cada vendedor del carrito
 *     (los productos del propio sitio usan la tarifa de uomk2_envio_sitio). Hay que agregarlo a una zona de envío.
 *  3. Cupones por vendedor: solo valen para los productos de ese vendedor. Tope: 90 % o el monto fijo que ponga.
 *  4. Reportes del vendedor: pedidos, ventas, su neto y la comisión del sitio en 7, 30 y 90 días, y sus productos más vendidos.
 * Escotilla: uomk_off = 1 (la misma del marketplace).
 */
if (!defined('ABSPATH')) { return; }
function uomk2_on() { return !get_option('uomk_off') && function_exists('dokan_is_user_seller'); }
function uomk2_es_vendedor($uid = 0) { $uid = $uid ?: get_current_user_id(); return $uid && function_exists('dokan_is_user_seller') && dokan_is_user_seller($uid); }
function uomk2_url($sec) { $b = function_exists('dokan_get_navigation_url') ? dokan_get_navigation_url() : home_url('/dashboard/'); return add_query_arg('uo', $sec, $b); }

/* Pedidos de los últimos N días (sirve con y sin HPOS) */
function uomk2_sql_ids_desde($dias) {
    global $wpdb; $dias = (int) $dias;
    $hpos = get_option('woocommerce_custom_orders_table_enabled') === 'yes';
    if ($hpos) { return "SELECT id FROM {$wpdb->prefix}wc_orders WHERE date_created_gmt >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL $dias DAY)"; }
    return "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'shop_order' AND post_date >= DATE_SUB(NOW(), INTERVAL $dias DAY)";
}

/* 1. Menú del panel del vendedor */
add_filter('dokan_get_dashboard_nav', function ($nav) {
    if (!uomk2_on()) { return $nav; }
    $nav['uo-envios']   = array('title' => 'Envíos', 'icon' => '<i class="fas fa-truck"></i>', 'url' => uomk2_url('envios'), 'pos' => 55, 'permission' => 'dokan_view_store_settings_menu');
    $nav['uo-cupones']  = array('title' => 'Cupones', 'icon' => '<i class="fas fa-tags"></i>', 'url' => uomk2_url('cupones'), 'pos' => 56, 'permission' => 'dokan_view_store_settings_menu');
    $nav['uo-reportes'] = array('title' => 'Reportes', 'icon' => '<i class="fas fa-chart-line"></i>', 'url' => uomk2_url('reportes'), 'pos' => 57, 'permission' => 'dokan_view_store_settings_menu');
    return $nav;
}, 20);

/* Guardar lo que manda el vendedor */
add_action('template_redirect', function () {
    if (!uomk2_on() || empty($_POST['uomk2']) || !uomk2_es_vendedor()) { return; }
    if (!wp_verify_nonce($_POST['_uomk2'] ?? '', 'uomk2')) { wp_die('Sesión vencida. Recarga la página.'); }
    $uid = get_current_user_id(); $acc = sanitize_key($_POST['uomk2']); $vuelta = 'envios';
    if ($acc === 'envio') {
        update_user_meta($uid, '_uomk2_envio', array(
            'tarifa' => max(0, round((float) ($_POST['tarifa'] ?? 0), 2)),
            'gratis' => max(0, round((float) ($_POST['gratis'] ?? 0), 2)),
            'dias'   => mb_substr(sanitize_text_field(wp_unslash($_POST['dias'] ?? '')), 0, 30),
        ));
    }
    if ($acc === 'cupon_nuevo') {
        $vuelta = 'cupones';
        $code = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($_POST['codigo'] ?? '')));
        $tipo = ($_POST['tipo'] ?? '') === 'fijo' ? 'fixed_product' : 'percent';
        $monto = max(0, (float) ($_POST['monto'] ?? 0)); if ($tipo === 'percent') { $monto = min($monto, 90); }
        $mis = get_posts(array('post_type' => 'product', 'author' => $uid, 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => 500));
        $err = '';
        if (strlen($code) < 4) { $err = 'El código debe tener al menos 4 letras o números.'; }
        elseif ($monto <= 0) { $err = 'Pon el descuento.'; }
        elseif (!$mis) { $err = 'Primero necesitas productos publicados.'; }
        elseif (function_exists('wc_get_coupon_id_by_code') && wc_get_coupon_id_by_code($code)) { $err = 'Ese código ya existe; elige otro.'; }
        if ($err) { set_transient('uomk2_err_' . $uid, $err, 60); }
        else {
            $c = new WC_Coupon(); $c->set_code($code); $c->set_discount_type($tipo); $c->set_amount($monto);
            $c->set_product_ids($mis); $c->set_individual_use(true);
            $lim = (int) ($_POST['limite'] ?? 0); if ($lim > 0) { $c->set_usage_limit($lim); }
            $vence = sanitize_text_field($_POST['vence'] ?? ''); if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $vence)) { $c->set_date_expires($vence . ' 23:59:59'); }
            $id = $c->save();
            if ($id) { wp_update_post(array('ID' => $id, 'post_author' => $uid)); update_post_meta($id, '_uomk2_vendedor', $uid); }
        }
    }
    if ($acc === 'cupon_borrar') {
        $vuelta = 'cupones'; $id = (int) ($_POST['id'] ?? 0);
        if ($id && (int) get_post_meta($id, '_uomk2_vendedor', true) === $uid) { wp_trash_post($id); }
    }
    wp_safe_redirect(add_query_arg('ok', 1, uomk2_url($vuelta))); exit;
});

/* Los cupones de un vendedor se ajustan cuando publica productos nuevos */
add_action('transition_post_status', function ($nuevo, $viejo, $post) {
    if ($nuevo !== 'publish' || $post->post_type !== 'product' || !uomk2_on() || !uomk2_es_vendedor((int) $post->post_author)) { return; }
    foreach (get_posts(array('post_type' => 'shop_coupon', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => 50, 'meta_key' => '_uomk2_vendedor', 'meta_value' => (int) $post->post_author)) as $cid) {
        $c = new WC_Coupon($cid); $ids = $c->get_product_ids(); if (!in_array($post->ID, $ids, true)) { $ids[] = $post->ID; $c->set_product_ids($ids); $c->save(); }
    }
}, 20, 3);

/* Pantallas del panel del vendedor */
add_action('dokan_dashboard_content_inside_before', function () {
    if (!uomk2_on() || !uomk2_es_vendedor()) { return; }
    $sec = sanitize_key($_GET['uo'] ?? ''); if (!in_array($sec, array('envios', 'cupones', 'reportes'), true)) { return; }
    $uid = get_current_user_id();
    echo '<style>.uomk2 table{width:100%;border-collapse:collapse}.uomk2 td,.uomk2 th{padding:6px 8px;border-bottom:1px solid #eee;text-align:left}.uomk2 input,.uomk2 select{padding:6px;margin:3px 0}</style><div class="uomk2">';
    if (isset($_GET['ok'])) { echo '<div class="dokan-alert dokan-alert-success">Guardado.</div>'; }
    $e = get_transient('uomk2_err_' . $uid); if ($e) { delete_transient('uomk2_err_' . $uid); echo '<div class="dokan-alert dokan-alert-danger">' . esc_html($e) . '</div>'; }
    $f = '<input type="hidden" name="_uomk2" value="' . esc_attr(wp_create_nonce('uomk2')) . '">';
    if ($sec === 'envios') { uomk2_envios($uid, $f); } elseif ($sec === 'cupones') { uomk2_cupones($uid, $f); } else { uomk2_reportes($uid); }
    echo '</div><script>document.addEventListener("DOMContentLoaded",function(){var u=document.querySelector(".uomk2");if(!u)return;var p=u.parentNode;[].forEach.call(p.children,function(c){if(c!==u&&!/^(SCRIPT|STYLE)$/.test(c.tagName))c.style.display="none";});});</script>';
}, 5);

function uomk2_envio_de($uid) { $e = get_user_meta($uid, '_uomk2_envio', true); return wp_parse_args(is_array($e) ? $e : array(), array('tarifa' => 0, 'gratis' => 0, 'dias' => '')); }
function uomk2_envios($uid, $f) {
    $e = uomk2_envio_de($uid);
    echo '<h2>Envíos</h2><p>Lo que cobras de envío por pedido en tu tienda. Si el cliente compra arriba del monto de «envío gratis», no paga envío.</p>'
        . '<form method="post">' . $f . '<input type="hidden" name="uomk2" value="envio">'
        . '<p><label>Costo de envío por pedido (MXN)<br><input type="number" step="0.01" min="0" name="tarifa" value="' . esc_attr($e['tarifa']) . '"></label></p>'
        . '<p><label>Envío gratis a partir de (MXN, 0 = nunca)<br><input type="number" step="0.01" min="0" name="gratis" value="' . esc_attr($e['gratis']) . '"></label></p>'
        . '<p><label>Días de entrega (ej. «2 a 5 días hábiles»)<br><input name="dias" maxlength="30" value="' . esc_attr($e['dias']) . '"></label></p>'
        . '<p><button class="dokan-btn dokan-btn-theme">Guardar</button></p></form>';
}
function uomk2_cupones($uid, $f) {
    echo '<h2>Cupones</h2><p>Tus cupones solo descuentan tus productos. El descuento lo absorbes tú.</p>';
    $cs = get_posts(array('post_type' => 'shop_coupon', 'post_status' => 'publish', 'posts_per_page' => 50, 'meta_key' => '_uomk2_vendedor', 'meta_value' => $uid));
    if ($cs) {
        echo '<table><thead><tr><th>Código</th><th>Descuento</th><th>Usos</th><th>Vence</th><th></th></tr></thead><tbody>';
        foreach ($cs as $p) { $c = new WC_Coupon($p->ID); $v = $c->get_date_expires();
            echo '<tr><td><b>' . esc_html(strtoupper($c->get_code())) . '</b></td><td>' . ($c->get_discount_type() === 'percent' ? esc_html($c->get_amount()) . ' %' : '$' . esc_html($c->get_amount()) . ' por producto') . '</td><td>' . (int) $c->get_usage_count() . ($c->get_usage_limit() ? ' / ' . (int) $c->get_usage_limit() : '') . '</td><td>' . ($v ? esc_html($v->date('Y-m-d')) : '—') . '</td><td><form method="post" onsubmit="return confirm(\'¿Borrar este cupón?\')">' . $f . '<input type="hidden" name="uomk2" value="cupon_borrar"><input type="hidden" name="id" value="' . (int) $p->ID . '"><button class="dokan-btn dokan-btn-sm">Borrar</button></form></td></tr>'; }
        echo '</tbody></table>';
    } else { echo '<p>Todavía no tienes cupones.</p>'; }
    echo '<h3>Nuevo cupón</h3><form method="post">' . $f . '<input type="hidden" name="uomk2" value="cupon_nuevo">'
        . '<p><input name="codigo" placeholder="CÓDIGO (ej. BUENFIN10)" maxlength="30" required> '
        . '<select name="tipo"><option value="pct">% de descuento</option><option value="fijo">$ por producto</option></select> '
        . '<input type="number" step="0.01" min="0" name="monto" placeholder="Descuento" required></p>'
        . '<p><label>Límite de usos (0 = sin límite) <input type="number" min="0" name="limite" value="0" style="width:90px"></label> '
        . '<label>Vence <input type="date" name="vence"></label></p>'
        . '<p><button class="dokan-btn dokan-btn-theme">Crear cupón</button></p></form>';
}
function uomk2_reportes($uid) {
    global $wpdb; $t = $wpdb->prefix . 'dokan_orders';
    echo '<h2>Reportes de tu tienda</h2>';
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) !== $t) { echo '<p>Todavía no hay datos.</p>'; return; }
    echo '<table><thead><tr><th>Periodo</th><th>Pedidos</th><th>Ventas</th><th>Tu neto</th><th>Comisión del sitio</th></tr></thead><tbody>';
    foreach (array(7, 30, 90) as $d) {
        $r = $wpdb->get_row($wpdb->prepare("SELECT COUNT(*) n, COALESCE(SUM(order_total),0) tot, COALESCE(SUM(net_amount),0) net FROM $t WHERE seller_id = %d AND order_status IN ('wc-processing','wc-completed') AND order_id IN (" . uomk2_sql_ids_desde($d) . ')', $uid));
        echo '<tr><td>Últimos ' . $d . ' días</td><td>' . (int) $r->n . '</td><td>$' . number_format((float) $r->tot, 2) . '</td><td>$' . number_format((float) $r->net, 2) . '</td><td>$' . number_format((float) $r->tot - (float) $r->net, 2) . '</td></tr>';
    }
    echo '</tbody></table>';
    $lk = $wpdb->prefix . 'wc_order_product_lookup';
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $lk)) === $lk) {
        $top = $wpdb->get_results($wpdb->prepare("SELECT l.product_id, SUM(l.product_qty) q, SUM(l.product_net_revenue) v FROM $lk l JOIN $t o ON o.order_id = l.order_id WHERE o.seller_id = %d AND o.order_status IN ('wc-processing','wc-completed') AND l.order_id IN (" . uomk2_sql_ids_desde(90) . ') GROUP BY l.product_id ORDER BY q DESC LIMIT 10', $uid));
        echo '<h3>Tus productos más vendidos (90 días)</h3>';
        if (!$top) { echo '<p>Aún sin ventas.</p>'; }
        else { echo '<table><tbody>'; foreach ($top as $x) { echo '<tr><td>' . esc_html(get_the_title((int) $x->product_id)) . '</td><td>' . (int) $x->q . ' vendidos</td><td>$' . number_format((float) $x->v, 2) . '</td></tr>'; } echo '</tbody></table>'; }
    }
}

/* 2. Método de envío «Envío UltraOfertas»: suma la tarifa de cada vendedor del carrito */
function uomk2_def_clase() {
    if (class_exists('UOMK2_Envio') || !class_exists('WC_Shipping_Method')) { return; }
    class UOMK2_Envio extends WC_Shipping_Method {
        public function __construct($instance_id = 0) {
            $this->id = 'uomk2_envio'; $this->instance_id = absint($instance_id);
            $this->method_title = 'Envío UltraOfertas (por vendedor)';
            $this->method_description = 'Suma la tarifa de envío de cada vendedor del carrito. Los productos del propio sitio usan la tarifa de abajo.';
            $this->supports = array('shipping-zones', 'instance-settings');
            $this->instance_form_fields = array(
                'title'  => array('title' => 'Nombre', 'type' => 'text', 'default' => 'Envío'),
                'sitio'  => array('title' => 'Envío de los productos del sitio (MXN)', 'type' => 'price', 'default' => '0'),
                'gratis' => array('title' => 'Envío gratis del sitio a partir de (MXN, 0 = nunca)', 'type' => 'price', 'default' => '0'),
            );
            $this->init_instance_settings();
            $this->title = $this->get_option('title', 'Envío');
            add_action('woocommerce_update_options_shipping_' . $this->id, array($this, 'process_admin_options'));
        }
        public function calculate_shipping($package = array()) {
            $por = array();
            foreach ((array) ($package['contents'] ?? array()) as $it) {
                $pid = (int) ($it['product_id'] ?? 0); $autor = (int) get_post_field('post_author', $pid);
                $k = uomk2_es_vendedor($autor) && !user_can($autor, 'manage_options') ? $autor : 0;
                $por[$k] = ($por[$k] ?? 0) + (float) ($it['line_total'] ?? 0);
            }
            $costo = 0;
            foreach ($por as $v => $sub) {
                if ($v) { $e = uomk2_envio_de($v); $tar = (float) $e['tarifa']; $gr = (float) $e['gratis']; }
                else { $tar = (float) $this->get_option('sitio', 0); $gr = (float) $this->get_option('gratis', 0); }
                if ($gr > 0 && $sub >= $gr) { continue; }
                $costo += $tar;
            }
            $this->add_rate(array('id' => $this->get_rate_id(), 'label' => $this->title, 'cost' => $costo, 'package' => $package));
        }
    }
}
add_action('woocommerce_shipping_init', 'uomk2_def_clase');
add_filter('woocommerce_shipping_methods', function ($m) { uomk2_def_clase(); if (class_exists('UOMK2_Envio')) { $m['uomk2_envio'] = 'UOMK2_Envio'; } return $m; });

/* Días de entrega del vendedor en la ficha */
add_action('woocommerce_single_product_summary', function () {
    if (!uomk2_on()) { return; } global $product; if (!$product) { return; }
    $a = (int) get_post_field('post_author', $product->get_id()); if (!uomk2_es_vendedor($a)) { return; }
    $e = uomk2_envio_de($a); $x = array();
    if ($e['dias'] !== '') { $x[] = '🚚 Entrega: ' . esc_html($e['dias']); }
    if ((float) $e['gratis'] > 0) { $x[] = 'Envío gratis en compras de esta tienda desde $' . number_format((float) $e['gratis'], 0); }
    if ($x) { echo '<p style="font-size:13px;color:#2e7d32">' . implode(' · ', $x) . '</p>'; }
}, 25);
