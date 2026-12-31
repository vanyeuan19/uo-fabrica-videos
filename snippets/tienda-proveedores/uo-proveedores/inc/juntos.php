<?php
/* «Se suma a tu envío» (Sergio, 31 dic 2026, 03:26 y 03:34): en cualquier tarjeta de producto, la etiqueta dice si se puede juntar, si va solo o si ya se suma al envío del carrito.
   En la ficha, abajo: 6 parecidos de la misma bodega y el botón para ver todos (/mismo-envio/?con=ID).
   - La bodega nunca se muestra: se usa un código que no dice cuál es.
   - La cookie uo_junta (solo esos códigos, 2 días, para todo ultraofertas.mx) deja que el feed del sitio de ofertas también lo sepa.
   Apagar: opción uop_juntos_off = 1. */
if (!defined('ABSPATH')) { return; }
function uop_jun_on() { return uop_env_on() && !get_option('uop_juntos_off'); }
function uop_jun_cod($pid) { return uop_env_de($pid) && uop_env_juntos($pid) ? substr(hash_hmac('sha256', uop_env_bod($pid), wp_salt('nonce')), 0, 8) : ''; }
function uop_jun_url($pid) { return add_query_arg('con', (int) $pid, home_url('/mismo-envio/')); }
function uop_jun_eti($pid) {
    if (!uop_env_de($pid)) { return ''; } $t = uop_pesos(uop_cfg('env_tarifa')); if (!uop_jun_on()) { return '<small>Más envío</small>'; }
    $c = uop_jun_cod($pid); return $c === '' ? '<small class="uj">Envío individual ' . $t . '</small>' : '<small class="uj" data-uj="' . $c . '">Envío ' . $t . '. Junta varios y pagas uno</small>';
}
/* Los demás de la misma bodega: primero los de su categoría y de precio parecido. */
function uop_jun_ids($pid) {
    $b = uop_env_bod($pid); if ($b[0] === 'p') { return array(); } $l = array_map('intval', get_posts(array('post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 500, 'fields' => 'ids', 'no_found_rows' => true, 'exclude' => array((int) $pid), 'meta_query' => array(array('key' => '_uop_bod', 'value' => $b), array('key' => '_stock_status', 'value' => 'instock')))));
    $c = wc_get_product_term_ids($pid, 'product_cat'); $p = max(1, (float) get_post_meta($pid, '_price', true)); $n = array(); foreach ($l as $i) { $n[$i] = (array_intersect($c, wc_get_product_term_ids($i, 'product_cat')) ? 0 : 10) + min(9, abs(log(max(1, (float) get_post_meta($i, '_price', true)) / $p))); } asort($n); return array_keys($n);
}
function uop_jun_fila($pid, $n = 6) {
    if (!uop_jun_on() || !function_exists('uot_fila')) { return ''; } $l = uop_jun_ids($pid); if (!$l) { return ''; } $f = uot_fila('Se suman al mismo envío', uot_prods(array('include' => array_slice($l, 0, $n), 'limit' => $n, 'orderby' => 'include')), '', 'Parecidos a este y salen de la misma bodega: agrégalos y pagas un solo envío.'); if ($f === '') { return ''; }
    return $f . (count($l) > $n ? '<p class="uj-t"><a class="ut-bot" href="' . esc_url(uop_jun_url($pid)) . '">Ver los ' . (count($l) + 1) . ' productos de este envío</a></p>' : '');
}
/* La cookie: qué envíos ya paga el carrito. */
function uop_jun_cookie() {
    if (!uop_jun_on() || headers_sent() || !function_exists('WC') || !WC()->cart) { return; } $c = array(); foreach (WC()->cart->get_cart() as $i) { $x = uop_jun_cod((int) $i['product_id']); if ($x !== '') { $c[$x] = 1; } } $v = implode('.', array_keys($c)); $h = (string) ($_COOKIE['uo_junta'] ?? ''); if ($v === $h) { return; }
    setcookie('uo_junta', $v, array('expires' => $v === '' ? time() - DAY_IN_SECONDS : time() + 2 * DAY_IN_SECONDS, 'path' => '/', 'domain' => 'ultraofertas.mx', 'secure' => true, 'httponly' => false, 'samesite' => 'Lax')); $_COOKIE['uo_junta'] = $v;
}
foreach (array('woocommerce_cart_loaded_from_session', 'woocommerce_add_to_cart', 'woocommerce_cart_item_removed', 'woocommerce_cart_item_restored', 'woocommerce_after_cart_item_quantity_update', 'woocommerce_cart_emptied') as $h) { add_action($h, 'uop_jun_cookie', 99); }
add_action('wp_footer', function () {
    if (!uop_jun_on() || is_admin()) { return; }
    echo '<style>.uj.ya{color:#0B7A4B!important;font-weight:700}.uj-t{margin:14px 0 0;display:flex;justify-content:center}</style><script>(function(){function c(){var m=/(?:^|; )uo_junta=([^;]*)/.exec(document.cookie);return m?decodeURIComponent(m[1]).split("."):[]}function p(){var l=c();document.querySelectorAll("[data-uj]").forEach(function(e){if(!e.dataset.t)e.dataset.t=e.textContent;var y=l.indexOf(e.dataset.uj)>-1;e.textContent=y?"Se suma a tu envío":e.dataset.t;e.classList.toggle("ya",y)})}p();addEventListener("pageshow",p);if(window.jQuery)jQuery(document.body).on("added_to_cart removed_from_cart wc_fragments_refreshed",function(){setTimeout(p,60)})})()</script>';
}, 98);
