<?php
/**
 * UO Tienda · Catálogo: categorías, búsqueda, ofertas del día, más vendidos, lo nuevo y ficha (28 dic 2026).
 * Escotilla: uot_mod_off_catalogo.
 */
if (!defined('ABSPATH')) { return; }

function uotc_vistas() {
    return array(
        'catalogo' => array('Todo el catálogo', 'Explora por categoría o ajusta el precio.'),
        'ofertas-del-dia' => array('Ofertas del día', 'Lo que hoy cuesta menos que antes en esta tienda, y lo mejor que encontramos en otras.'),
        'mas-vendidos' => array('Más vendidos', 'Ordenados por unidades vendidas en esta tienda.'),
        'lo-nuevo' => array('Lo nuevo', 'Lo último que entró al catálogo.'),
    );
}
add_action('template_redirect', function () {
    if (!function_exists('WC') || isset($_GET['clasica']) || is_feed()) { return; }
    $v = ''; $cat = null; $q = '';
    if (is_page(array_keys(uotc_vistas()))) { $v = get_post_field('post_name', get_queried_object_id()); }
    elseif (is_product_category()) { $v = 'cat'; $cat = get_queried_object(); }
    elseif (is_search()) { $v = 'buscar'; $q = get_search_query(false); }
    /* /mismo-envio/?con=ID: todo lo que viaja en el mismo paquete que ese producto */
    if ($v === '' && trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') === 'mismo-envio') { $c = (int) ($_GET['con'] ?? 0); if (!$c || get_post_type($c) !== 'product' || get_post_status($c) !== 'publish' || !function_exists('uop_jun_ids') || !uop_jun_ids($c)) { wp_safe_redirect(uot_url('catalogo')); exit; } $v = 'junto'; add_filter('pre_get_document_title', function () { return 'Todo lo que cabe en un solo envío'; }, 99); add_filter('wp_robots', 'wp_robots_no_robots'); global $wp_query; $wp_query->is_404 = false; }
    if ($v === '') { return; }
    status_header(200); get_header(); uotc_render($v, $cat, $q); get_footer(); exit;
}, 8);

function uotc_render($v, $cat, $q) {
    $vis = uotc_vistas(); $con = $v === 'junto' ? (int) $_GET['con'] : 0; if ($con) { $vis['junto'] = array('Todo esto cabe en un solo envío', 'Sale de la misma bodega que «' . get_the_title($con) . '». Agrega varios y pagas ' . uop_pesos(uop_cfg('env_tarifa')) . ' de envío una sola vez.'); } $pag = max(1, (int) ($_GET['pag'] ?? 1)); $or = sanitize_key($_GET['orden'] ?? ''); $min = max(0, (int) ($_GET['min'] ?? 0)); $max = max(0, (int) ($_GET['max'] ?? 0)); $en = sanitize_title(wp_unslash($_GET['en'] ?? ''));
    $a = array('status' => 'publish', 'limit' => 24, 'page' => $pag, 'paginate' => true, 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog');
    if ($or === 'menor' || $or === 'mayor') { $a['orderby'] = 'meta_value_num'; $a['meta_key'] = '_price'; $a['order'] = $or === 'menor' ? 'ASC' : 'DESC'; }
    if ($cat) { $a['category'] = array($cat->slug); } elseif ($en) { $a['category'] = array($en); }
    if ($q !== '') { $a['s'] = $q; }
    $vacio = false; if ($con) { $a['include'] = array_merge(array($con), uop_jun_ids($con)); if (!$or) { $a['orderby'] = 'include'; } }
    if ($v === 'ofertas-del-dia') { $s = wc_get_product_ids_on_sale(); if ($s) { $a['include'] = $s; } else { $vacio = true; } }
    if ($v === 'mas-vendidos' && !$or) { $a['orderby'] = 'meta_value_num'; $a['meta_key'] = 'total_sales'; $a['order'] = 'DESC'; if (!uot_vendidos(1)) { $vacio = true; } }
    if ($min || $max) { $a['uot_rango'] = array($min, $max ?: 9999999); }
    $r = $vacio ? null : wc_get_products($a); $ps = $r ? uot_ok($r->products) : array(); $tot = $r ? (int) $r->total : 0; $pags = $r ? (int) $r->max_num_pages : 0;
    $tit = $cat ? $cat->name : ($v === 'buscar' ? 'Resultados de «' . $q . '»' : $vis[$v][0]); $sub = $cat ? wp_strip_all_tags($cat->description) : ($v === 'buscar' ? '' : $vis[$v][1]);
    $img = $cat && is_file(dirname(__DIR__) . '/assets/cat-' . $cat->slug . '.webp') ? uot_art('cat-' . $cat->slug . '.webp') : ($v !== 'buscar' && !$cat && !$con ? uot_art('ancho.webp') : '');
    $base = strtok(esc_url_raw(home_url(add_query_arg(array()))), '?'); $keep = $v === 'buscar' ? array('s' => $q, 'post_type' => 'product') : ($con ? array('con' => $con) : array());
    ?>
<div class="ut ut-cat">
  <nav class="ut-miga" aria-label="Ruta"><a href="<?php echo esc_url(home_url('/')); ?>">Tienda</a> <span>/</span> <?php echo esc_html($tit); ?></nav>
  <div class="ut-cab<?php echo $img ? ' con' : ''; ?>"<?php $col = array('tecnologia' => '#1D4FD7', 'audio' => '#4A22C9', 'hogar-y-cocina' => '#0B6E72', 'herramientas-y-auto' => '#FFB81F', 'belleza' => '#E23D77', 'deportes' => '#137A4C', 'mascotas' => '#F2550F', 'juguetes' => '#7A2FD0', 'navidad' => '#B3202E'); if ($cat && $img && isset($col[$cat->slug])) { echo ' style="--cab:' . $col[$cat->slug] . '"'; } ?>><?php if ($img) { echo '<img src="' . esc_url($img) . '" alt="" width="1600" height="520">'; } ?><div><h1><?php echo esc_html($tit); ?></h1><?php if ($sub) { echo '<p>' . esc_html($sub) . '</p>'; } ?></div></div>
  <div class="ut-cols">
    <aside class="ut-lado">
      <details <?php echo wp_is_mobile() ? '' : 'open'; ?>><summary>Filtrar y ordenar</summary>
      <h2>Categorías</h2><ul><?php echo '<li><a ' . ($v === 'catalogo' && !$en ? 'aria-current="page" ' : '') . 'href="' . esc_url(uot_url('catalogo')) . '">Todo</a></li>'; foreach (uot_cats_menu() as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); if (!$t || !$t->count) { continue; } echo '<li><a ' . ($cat && $cat->term_id === $t->term_id ? 'aria-current="page" ' : '') . 'href="' . esc_url(get_term_link($t)) . '">' . esc_html($c[1]) . ' <small>' . (int) $t->count . '</small></a></li>'; } ?></ul>
      <form action="<?php echo esc_url($base); ?>"><?php foreach ($keep as $k => $x) { echo '<input type="hidden" name="' . esc_attr($k) . '" value="' . esc_attr($x) . '">'; } ?>
        <h2>Precio</h2><div class="ut-rango"><label>Desde<input type="number" name="min" min="0" inputmode="numeric" value="<?php echo $min ?: ''; ?>"></label><label>Hasta<input type="number" name="max" min="0" inputmode="numeric" value="<?php echo $max ?: ''; ?>"></label></div>
        <h2><label for="ut-orden">Ordenar</label></h2><select name="orden" id="ut-orden"><?php foreach (array('' => 'Más recientes', 'menor' => 'Precio: menor primero', 'mayor' => 'Precio: mayor primero') as $k => $x) { echo '<option value="' . $k . '"' . selected($or, $k, false) . '>' . $x . '</option>'; } ?></select>
        <button class="ut-bot">Aplicar</button></form></details>
    </aside>
    <div class="ut-res">
      <?php if ($ps) { echo '<p class="ut-cuenta">' . $tot . ($tot === 1 ? ' producto' : ' productos') . '</p><div class="ut-malla">'; foreach ($ps as $i => $p) { echo uot_card($p, $i > 5); } echo '</div>';
          if ($pags > 1) { echo '<nav class="ut-pag" aria-label="Páginas">'; for ($i = 1; $i <= $pags; $i++) { echo '<a ' . ($i === $pag ? 'aria-current="page" ' : '') . 'href="' . esc_url(add_query_arg(array_filter($keep + array('orden' => $or, 'min' => $min, 'max' => $max, 'pag' => $i > 1 ? $i : 0)), $base)) . '">' . $i . '</a>'; } echo '</nav>'; }
      } else {
          $m = array('ofertas-del-dia' => 'Hoy ningún producto de esta tienda bajó de precio. Cuando uno baje de verdad, aparecerá aquí con su precio anterior.', 'mas-vendidos' => 'Apenas vamos empezando y todavía no hay ventas para armar esta lista. Mientras, estos son los que elegimos para abrir la tienda.', 'buscar' => 'No encontramos «' . $q . '» en la tienda. Prueba con una palabra más corta, como «bocina» u «organizador».');
          echo '<p class="ut-aviso">' . esc_html($m[$v] ?? 'Aquí todavía no hay productos con esos filtros.') . '</p>';
          $alt = uot_destacados(16) ?: uot_prods(array('limit' => 16)); if ($v !== 'ofertas-del-dia' && $alt) { echo '<div class="ut-malla">'; foreach ($alt as $p) { echo uot_card($p); } echo '</div>'; }
      }
      if ($v === 'ofertas-del-dia' && ($uo = uot_ofertas_uo(24))) { echo '<h2 class="ut-h">Ofertas de hoy en otras tiendas</h2><p class="ut-cuenta">La compra se hace en la otra tienda y podemos recibir una comisión.</p><div class="ut-malla">'; foreach ($uo as $o) { echo uot_oferta_card($o); } echo '</div>'; } ?>
    </div>
  </div>
</div>
    <?php
}
add_filter('woocommerce_product_data_store_cpt_get_products_query', function ($q, $v) { if (!empty($v['uot_rango'])) { $q['meta_query'][] = array('key' => '_price', 'value' => array_map('floatval', $v['uot_rango']), 'compare' => 'BETWEEN', 'type' => 'NUMERIC'); } return $q; }, 10, 2);

/* ---------- Ficha del producto ---------- */
add_action('wp', function () {
    if (!function_exists('is_product') || !is_product()) { return; }
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15); remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
    remove_action('woocommerce_after_single_product_summary', 'storefront_upsell_display', 15); remove_action('storefront_after_footer', 'storefront_sticky_single_add_to_cart', 999); remove_action('woocommerce_after_single_product_summary', 'storefront_single_product_pagination', 30);
});
add_action('woocommerce_single_product_summary', function () {
    global $product; if (!$product) { return; } $dias = trim((string) get_option('uot_dias_envio', ''));
    echo '<ul class="ut-dat"><li>' . uot_icon('M3 7h11v9H3zM14 10h4l3 3v3h-7M7 18h.01M17 18h.01', '#0B7A4B', 24) . '<span><b>Sale de una bodega en México</b>' . ($dias !== '' ? 'Llega en ' . esc_html($dias) . '. ' : '') . (function_exists('uop_env_txt') && ($et = uop_env_txt($product->get_id())) !== '' ? esc_html($et) : (get_post_meta($product->get_id(), '_uop_flete', true) !== '' ? 'El envío ya va incluido en el precio.' : 'El costo de envío se calcula en el carrito.')) . '</span></li>';
    echo '<li>' . uot_icon('M4 9h11a5 5 0 0 1 0 10H8M4 9l4-4M4 9l4 4', '#0B7A4B', 24) . '<span><b>30 días para pedir tu devolución</b><a href="' . esc_url(uot_url('envios-y-devoluciones')) . '">Cómo funciona</a></span></li>';
    echo '<li>' . uot_icon('M3 6h18v12H3zM3 10h18M7 15h4', '#0B7A4B', 24) . '<span><b>' . (uot_cobro_listo() ? 'Pago con Mercado Pago' : 'Los pagos están por abrir') . '</b><a href="' . esc_url(uot_url('medios-de-pago')) . '">Ver medios de pago</a></span></li></ul>';
}, 32);
add_filter('woocommerce_product_tabs', function ($t) { unset($t['additional_information'], $t['more_seller_product']); if (isset($t['description'])) { $t['description']['title'] = 'Descripción'; } return $t; }, 98);
add_filter('woocommerce_product_description_heading', '__return_false');
add_action('woocommerce_after_single_product', function () {
    global $product; if (!$product) { return; } $t = wc_get_product_term_ids($product->get_id(), 'product_cat'); $s = array(); foreach ($t as $i) { $x = get_term($i); if ($x) { $s[] = $x->slug; } }
    echo '<div class="ut">' . uot_fila('De la misma categoría', uot_prods(array('category' => $s, 'exclude' => array($product->get_id()), 'limit' => 12))) . '</div>';
}, 20);

/* ---------- Carrito y pago: decir la verdad mientras no haya cobro ---------- */
function uotc_aviso_pago() { return uot_cobro_listo() ? '' : '<div class="ut-aviso ut-pagoaviso"><b>Todavía no recibimos pagos.</b> Estamos terminando de conectar Mercado Pago. Puedes armar tu carrito: se queda guardado en este navegador. El costo de envío lo ves antes de pagar.</div>'; }
add_filter('the_content', function ($c) { return (function_exists('is_cart') && (is_cart() || is_checkout()) && in_the_loop() && is_main_query()) ? uotc_aviso_pago() . $c : $c; }, 5);

/* El dueño de la tienda ve y usa la ficha igual que un cliente (Dokan le quitaba el botón por ser «su» producto). */
add_filter('dokan_vendor_own_product_purchase_restriction', function ($si, $p) { return $si || (current_user_can('manage_options') && $p && $p->exists() && $p->get_status() === 'publish' && $p->get_price() !== ''); }, 20, 2);
add_action('woocommerce_before_single_product', function () {
    if (!current_user_can('manage_options')) { return; } global $wp_filter;
    foreach ((array) ($wp_filter['woocommerce_before_single_product']->callbacks ?? array()) as $pr => $l) { foreach ($l as $c) { if (is_array($c['function']) && $c['function'][1] === 'own_product_not_purchasable_notice') { remove_action('woocommerce_before_single_product', $c['function'], $pr); } } }
}, 1);
add_filter('body_class', function ($c) { if (!uot_cobro_listo()) { $c[] = 'ut-sincobro'; } return $c; });
/* Las existencias son las del proveedor: decimos cuántas quedan solo cuando son pocas. */
add_filter('pre_option_woocommerce_stock_format', function () { return 'low_amount'; });
add_filter('render_block_woocommerce/empty-cart-block', function ($h) { return str_replace(array('Your cart is currently empty!', 'Your cart is empty'), 'Tu carrito está vacío', $h); });
