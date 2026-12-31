<?php
/* Envío aparte (Sergio, 28 dic): un solo cobro por bodega, aunque sean productos distintos; mínimo de compra; y «Llévalo en el mismo envío».
   Comprobado cotizando en Dropi: 1, 3 y 5 productos distintos de la misma bodega cuestan lo mismo. Solo productos de Dropi; apagar: «Cobrar el envío aparte» en Precios. */
if (!defined('ABSPATH')) { return; }
function uop_env_on() { return uop_on() && (int) uop_cfg('env_aparte') === 1 && (float) uop_cfg('env_tarifa') > 0; }
function uop_env_de($pid) { return uop_env_on() && get_post_meta($pid, '_uot_prov', true) === 'dropi'; }
/* De qué bodega sale. Si todavía no se sabe, cuenta como paquete propio: nunca promete un envío compartido que no existe. */
function uop_env_bod($pid) { return (string) get_post_meta($pid, '_uop_bod', true) ?: 'p' . (int) $pid; }
function uop_env_guarda($pid) { $k = explode(':', (string) get_post_meta($pid, '_uot_clave', true)); if ($k[0] !== 'dropi' || empty($k[1])) { return ''; } $b = uop_dropi_bodega($k[1]); if (is_wp_error($b)) { return ''; } $v = $b['w']['id'] . '-' . $b['p']['user_id']; update_post_meta($pid, '_uop_bod', $v); return $v; }
/* Renglones [producto, importe] → paquetes que se cobran y total de esos productos. */
function uop_env_cuenta($items) { $b = array(); $s = 0; foreach ($items as $i) { if (uop_env_de($i[0])) { $b[uop_env_bod($i[0])] = 1; $s += $i[1]; } } return array(count($b), $s, array_keys($b)); }
function uop_env_carrito() { $l = array(); if (function_exists('WC') && WC()->cart) { foreach (WC()->cart->get_cart() as $i) { $l[] = array((int) $i['product_id'], (float) ($i['line_total'] ?? 0) + (float) ($i['line_tax'] ?? 0)); } } return uop_env_cuenta($l); }
/* Lo que cobrará Dropi por los paquetes de un pedido, para la cuenta de lo que queda antes de comprarlo. */
function uop_env_costo($o) { $m = array(); foreach ($o->get_items() as $i) { $p = $i->get_product_id(); if (uop_env_de($p)) { $k = uop_env_bod($p); $m[$k] = max($m[$k] ?? 0, (float) get_post_meta($p, '_uop_flete', true)); } } return array_sum($m); }
add_filter('woocommerce_package_rates', function ($r, $pk) {
    if (!uop_env_on()) { return $r; } $l = array(); foreach ((array) ($pk['contents'] ?? array()) as $i) { $l[] = array((int) ($i['product_id'] ?? 0), 0); } $n = uop_env_cuenta($l)[0]; if (!$n) { return $r; }
    foreach ($r as $x) { if ($x->get_method_id() === 'uomk2_envio') { $x->set_cost((float) $x->get_cost() + $n * (float) uop_cfg('env_tarifa')); $x->set_label($n > 1 ? 'Envío en ' . $n . ' paquetes' : 'Envío'); } } return $r;
}, 20, 2);
/* WooCommerce guarda la tarifa del carrito: al cambiar la configuración o la bodega se vuelve a calcular. */
add_filter('woocommerce_cart_shipping_packages', function ($p) { if (uop_env_on()) { foreach ($p as $k => $x) { $b = array(); foreach ((array) ($x['contents'] ?? array()) as $i) { $b[] = uop_env_bod((int) $i['product_id']); } $p[$k]['uop_env'] = uop_cfg('env_tarifa') . '|' . implode(',', $b); } } return $p; }, 99);
/* Mínimo de compra en productos, sin contar el envío. */
/* Cuántos productos más, a la venta y con existencia, salen de la misma bodega. Cero = va solo (Sergio, 31 dic: ese muestra su envío individual y no necesita el mínimo). */
function uop_env_juntos($pid) { static $n = null; $b = uop_env_bod($pid); if ($b[0] === 'p') { return 0; } if ($n === null) { global $wpdb; $n = array(); foreach ((array) $wpdb->get_results("SELECT b.meta_value b, COUNT(DISTINCT p.ID) n FROM $wpdb->posts p JOIN $wpdb->postmeta b ON b.post_id = p.ID AND b.meta_key = '_uop_bod' JOIN $wpdb->postmeta s ON s.post_id = p.ID AND s.meta_key = '_stock_status' AND s.meta_value = 'instock' WHERE p.post_type = 'product' AND p.post_status = 'publish' GROUP BY b.meta_value") as $x) { $n[$x->b] = (int) $x->n; } } $yo = get_post_meta($pid, '_stock_status', true) === 'instock' && get_post_status($pid) === 'publish' ? 1 : 0; return max(0, ($n[$b] ?? 0) - $yo); }
function uop_env_solos() { if (!function_exists('WC') || !WC()->cart) { return false; } foreach (WC()->cart->get_cart() as $i) { if (uop_env_de((int) $i['product_id']) && uop_env_juntos((int) $i['product_id'])) { return false; } } return true; }
function uop_env_falta() { if (!uop_env_on() || uop_env_solos()) { return 0; } $c = uop_env_carrito(); $m = (float) uop_cfg('env_min'); return $c[0] && $m > 0 && $c[1] + .005 < $m ? $m - $c[1] : 0; }
function uop_env_msj($f) { return 'Junta ' . uop_pesos($f) . ' más en productos para completar el mínimo de ' . uop_pesos(uop_cfg('env_min')) . '. Si salen de la misma bodega, pagas un solo envío.'; }
add_action('woocommerce_store_api_cart_errors', function ($e) { $f = uop_env_falta(); if ($f > 0) { $e->add('uop_minimo', uop_env_msj($f)); } }, 10, 1);
add_action('woocommerce_check_cart_items', function () { $f = uop_env_falta(); if ($f > 0 && !(defined('REST_REQUEST') && REST_REQUEST) && function_exists('wc_add_notice')) { $t = uop_env_msj($f); if (!wc_has_notice($t, 'error')) { wc_add_notice($t, 'error'); } } });
/* Textos y filas */
function uop_env_txt($pid) { if (!uop_env_de($pid)) { return ''; } $m = (float) uop_cfg('env_min'); if (!uop_env_juntos($pid)) { return 'Envío individual de ' . uop_pesos(uop_cfg('env_tarifa')) . ' a todo México. Sale de otra bodega y viaja solo.'; } return 'Envío de ' . uop_pesos(uop_cfg('env_tarifa')) . ' a todo México. Junta varios productos de esta bodega y pagas un solo envío.' . ($m > 0 ? ' Mínimo ' . uop_pesos($m) . ' entre todos.' : ''); }
function uop_env_vecinos($bod, $sin = array(), $n = 12) {
    $bod = array_filter($bod, function ($b) { return $b !== '' && $b[0] !== 'p'; }); if (!$bod || !function_exists('uot_prods')) { return array(); }
    $ids = get_posts(array('post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 200, 'fields' => 'ids', 'no_found_rows' => true, 'exclude' => array_map('intval', $sin), 'meta_query' => array(array('key' => '_uop_bod', 'value' => array_values($bod), 'compare' => 'IN'))));
    if (!$ids) { return array(); } if ($n > 1) { mt_srand((int) wp_date('Ymd') + (int) ($sin[0] ?? 0)); shuffle($ids); mt_srand(); } return uot_prods(array('include' => $ids, 'limit' => $n, 'orderby' => 'include'));
}
add_action('woocommerce_after_single_product', function () { global $product; if (!$product || !uop_env_de($product->get_id()) || !function_exists('uot_fila')) { return; } $i = $product->get_id(); $f = uot_fila('Llévalo en el mismo envío', uop_env_vecinos(array(uop_env_bod($i)), array($i)), '', 'Salen de la misma bodega: agrégalos y pagas un solo envío.'); if ($f) { echo '<div class="ut">' . $f . '</div>'; } }, 15);
add_filter('the_content', function ($c) {
    if (!function_exists('is_cart') || !is_cart() || !in_the_loop() || !is_main_query() || !uop_env_on() || !function_exists('uot_fila') || !WC()->cart || WC()->cart->is_empty()) { return $c; }
    $x = uop_env_carrito(); $sin = array(); foreach (WC()->cart->get_cart() as $i) { $sin[] = (int) $i['product_id']; } $f = uot_fila('Llévalo en el mismo envío', uop_env_vecinos($x[2], $sin), '', $x[0] > 1 ? 'Tu carrito sale de ' . $x[0] . ' bodegas. Estos productos salen de las mismas: no pagas otro envío.' : 'Salen de la misma bodega que tu carrito: no pagas otro envío.'); return $f ? $c . '<div class="ut uop-junto">' . $f . '</div>' : $c;
}, 30);
/* Al agregar desde esa fila, el carrito en bloques no se entera solo: se recarga. */
add_action('wp_footer', function () { if (function_exists('is_cart') && is_cart() && uop_env_on()) { echo '<script>if(window.jQuery)jQuery(document.body).on("added_to_cart",function(){location.reload()})</script>'; } }, 99);
/* Pone el precio de todos otra vez (al encender, apagar o cambiar la regla). */
function uop_env_reprecia() { $n = 0; foreach (uop_mis(array('publish', 'draft'), 'dropi') as $id) { if (get_post_meta($id, '_uop_bod', true) === '') { uop_env_guarda($id); } if (uop_reprecia($id)) { $n++; } } return $n; }
/* Un producto sin dueño (creado desde el servidor) no se puede comprar: Dokan lo frena. Se le pone el del resto del catálogo. */
function uop_dueno() { global $wpdb; $a = (int) $wpdb->get_var("SELECT p.post_author FROM $wpdb->posts p JOIN $wpdb->postmeta m ON m.post_id = p.ID AND m.meta_key = '_uot_prov' WHERE p.post_type = 'product' AND p.post_author > 0 GROUP BY p.post_author ORDER BY COUNT(*) DESC LIMIT 1"); if (!$a) { return 0; } $l = $wpdb->get_col("SELECT p.ID FROM $wpdb->posts p JOIN $wpdb->postmeta m ON m.post_id = p.ID AND m.meta_key = '_uot_prov' WHERE p.post_type = 'product' AND p.post_author = 0"); foreach ($l as $i) { $wpdb->update($wpdb->posts, array('post_author' => $a), array('ID' => (int) $i)); clean_post_cache((int) $i); } return count($l); }
add_action('uop_hora', 'uop_dueno', 5);
