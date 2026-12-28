<?php
/**
 * UO Tienda · Datos compartidos por la portada, el catálogo y las páginas (28 dic 2026).
 * Regla: todo lo que se enseña sale de WooCommerce o de ultraofertas.mx. Nada de precios tachados,
 * ventas, fechas ni existencias inventadas.
 */
if (!defined('ABSPATH')) { return; }

function uot_url($slug) { return home_url('/' . trim($slug, '/') . '/'); }
function uot_art($n) { return plugins_url('assets/' . $n, dirname(__DIR__) . '/uo-tienda.php') . '?v=' . UOT_V; }

/** ¿Ya se puede pagar? Solo si hay una pasarela encendida de verdad. */
function uot_cobro_listo() {
    static $r = null; if ($r !== null) { return $r; }
    if (function_exists('uog_cobro_listo')) { return $r = (bool) uog_cobro_listo(); }
    $r = false;
    if (function_exists('WC') && WC()->payment_gateways()) { foreach (WC()->payment_gateways()->payment_gateways() as $g) { if ($g->enabled === 'yes') { $r = true; break; } } }
    return $r;
}
function uot_ok($l) { return array_values(array_filter((array) $l, function ($p) { return $p && (float) $p->get_price() > 0 && $p->get_catalog_visibility() !== 'hidden' && strpos($p->get_name(), 'Reverse Withdrawal') === false; })); }
function uot_prods($a = array()) { return uot_ok(wc_get_products($a + array('status' => 'publish', 'limit' => 12, 'stock_status' => 'instock', 'orderby' => 'date', 'order' => 'DESC'))); }
function uot_rebajados($n = 24) { $s = wc_get_product_ids_on_sale(); return $s ? uot_prods(array('include' => $s, 'limit' => $n)) : array(); }
function uot_vendidos($n = 12) { return array_values(array_filter(uot_prods(array('limit' => $n, 'orderby' => 'meta_value_num', 'meta_key' => 'total_sales')), function ($p) { return $p->get_total_sales() > 0; })); }
function uot_destacados($n = 12) { return uot_prods(array('featured' => true, 'limit' => $n)); }
function uot_foto($p, $t = 'woocommerce_thumbnail', $lazy = true) { return $p->get_image($t, array('loading' => $lazy ? 'lazy' : 'eager', 'alt' => $p->get_name())); }
function uot_pesos($n) { return '$' . number_format((float) $n, floor($n) == $n ? 0 : 2); }

function uot_precio_html($p) {
    $a = (float) $p->get_regular_price(); $b = (float) $p->get_price();
    if ($p->is_on_sale() && $a > $b) { return '<span class="ut-p"><b>' . uot_pesos($b) . '</b><s>' . uot_pesos($a) . '</s><i>Bajó ' . round(100 - 100 * $b / $a) . ' %</i></span>'; }
    return '<span class="ut-p"><b>' . uot_pesos($b) . '</b></span>';
}
function uot_card($p, $lazy = true) {
    $c = get_the_terms($p->get_id(), 'product_cat'); $v = (int) $p->get_total_sales(); $e = $p->get_stock_quantity();
    $h = '<article class="ut-card"><a href="' . esc_url($p->get_permalink()) . '"><span class="ut-foto">' . uot_foto($p, 'woocommerce_thumbnail', $lazy) . '</span>';
    $h .= '<span class="ut-tx">' . ($c && !is_wp_error($c) ? '<small>' . esc_html($c[0]->name) . '</small>' : '') . '<strong>' . esc_html($p->get_name()) . '</strong>' . uot_precio_html($p) . (function_exists('uop_env_de') && uop_env_de($p->get_id()) ? '<small>Más envío</small>' : '');
    if ($v >= 10) { $h .= '<em>+' . (int) $v . ' vendidos</em>'; } elseif ($e !== null && $e > 0 && $e <= 5) { $h .= '<em>Quedan ' . (int) $e . '</em>'; }
    $h .= '</span></a>';
    if ($p->is_type('simple') && $p->is_purchasable() && $p->is_in_stock()) { $h .= '<a class="ut-mas add_to_cart_button ajax_add_to_cart" href="' . esc_url($p->add_to_cart_url()) . '" data-product_id="' . $p->get_id() . '" data-quantity="1" rel="nofollow" aria-label="' . esc_attr('Agregar ' . $p->get_name() . ' al carrito') . '">Agregar</a>'; }
    return $h . '</article>';
}
function uot_fila($tit, $ps, $ver = '', $sub = '', $id = '') {
    if (!$ps) { return ''; }
    $h = '<section class="ut-sec"' . ($id ? ' id="' . esc_attr($id) . '"' : '') . '><header><div><h2>' . esc_html($tit) . '</h2>' . ($sub ? '<p>' . esc_html($sub) . '</p>' : '') . '</div>' . ($ver ? '<a href="' . esc_url($ver) . '">Ver todo</a>' : '') . '</header><div class="ut-fila">';
    foreach ($ps as $p) { $h .= uot_card($p); }
    return $h . '</div></section>';
}

/* Ofertas publicadas en ultraofertas.mx. Se guardan y se refrescan en segundo plano: la portada nunca espera a otro sitio. */
function uot_ofertas_uo($n = 12) { $c = get_option('uot_ofertas_uo'); return is_array($c) && !empty($c['l']) && ($c['t'] ?? 0) > time() - 2 * DAY_IN_SECONDS ? array_slice($c['l'], 0, $n) : array(); }
function uot_ofertas_refresca() {
    $r = wp_remote_get('https://ultraofertas.mx/wp-json/wp/v2/posts?per_page=24&_embed=wp:featuredmedia&_fields=link,title,_links,_embedded', array('timeout' => 25, 'sslverify' => false)); // mismo servidor, certificado de origen
    if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) { return 0; }
    $o = array();
    foreach ((array) json_decode(wp_remote_retrieve_body($r), true) as $q) {
        $m = $q['_embedded']['wp:featuredmedia'][0] ?? array(); $z = $m['media_details']['sizes'] ?? array();
        $i = $z['medium_large']['source_url'] ?? ($z['woocommerce_thumbnail']['source_url'] ?? ($z['medium']['source_url'] ?? ($m['source_url'] ?? '')));
        if ($i && !empty($q['link'])) { $o[] = array('t' => wp_strip_all_tags(html_entity_decode($q['title']['rendered'] ?? '', ENT_QUOTES, 'UTF-8')), 'u' => esc_url_raw($q['link']), 'i' => esc_url_raw($i)); }
    }
    if ($o) { update_option('uot_ofertas_uo', array('t' => time(), 'l' => $o), false); }
    return count($o);
}
add_action('uot_ofertas_cron', 'uot_ofertas_refresca');
add_action('init', function () { if (!wp_next_scheduled('uot_ofertas_cron')) { wp_schedule_event(time() + 60, 'hourly', 'uot_ofertas_cron'); } });
function uot_oferta_card($o) { return '<article class="ut-card ut-ext"><a href="' . esc_url($o['u']) . '"><span class="ut-foto"><img src="' . esc_url($o['i']) . '" alt="" loading="lazy"></span><span class="ut-tx"><small>En otra tienda</small><strong>' . esc_html($o['t']) . '</strong><em>Ver en UltraOfertas</em></span></a></article>'; }

/* Las direcciones con nombre necesitan el .htaccess. Si alguien lo borra, se vuelve a escribir solo. */
add_action('uot_ofertas_cron', function () {
    $f = ABSPATH . '.htaccess'; $t = is_file($f) ? (string) file_get_contents($f) : '';
    if (strpos($t, 'RewriteRule . /index.php [L]') !== false) { return; }
    $r = "# BEGIN WordPress\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]\nRewriteBase /\nRewriteRule ^index\\.php$ - [L]\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule . /index.php [L]\n</IfModule>\n# END WordPress\n";
    file_put_contents($f, $r . $t); update_option('uot_htaccess_repuesto', current_time('mysql'), false);
});
add_filter('got_rewrite', '__return_true');
