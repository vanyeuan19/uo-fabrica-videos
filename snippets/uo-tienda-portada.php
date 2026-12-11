/**
 * UO-TIENDA · Portada estilo app de marketplace (11 dic 2026, aprobado por Sergio sobre la maqueta)
 * Reemplaza la portada de la tienda de WooCommerce (/tienda/, sin búsqueda ni filtros) por:
 * buscador + categorías, banner, atajos, «Ofertas del día», tarjetas de categoría, «Más vendidos»
 * (por ventas reales) y «Ofertas en otras tiendas» (las ofertas de afiliado del sitio).
 * También da el estilo de tarjeta y suma a la ficha del producto: envío, devolución, garantía y pago.
 * Reglas: nada de precios tachados inventados (solo el «precio anterior» real de WooCommerce),
 * nada de «vendidos» falsos (solo total_sales real, y solo si es 10 o más).
 * Visible solo para administradores mientras uot_portada_publica != 1. Escotilla: uot_portada_off = 1.
 */
if (!defined('ABSPATH')) { return; }
function uotp_on() { return !get_option('uot_portada_off') && function_exists('wc_get_products') && (get_option('uot_portada_publica') || current_user_can('manage_options')); }

add_action('template_redirect', function () {
    if (!uotp_on() || !function_exists('is_shop') || !is_shop() || is_search() || is_paged() || !empty($_GET['orderby']) || !empty($_GET['filter_cat']) || isset($_GET['clasica'])) { return; }
    add_filter('body_class', function ($c) { $c[] = 'uotp-portada'; return $c; });
    get_header(); uotp_render(); get_footer(); exit;
}, 99);

function uotp_precio($p) {
    $h = '<div class="uotp-pr">' . wc_price((float) $p->get_price(), array('decimals' => 0)) . '</div>';
    if ($p->is_on_sale() && (float) $p->get_regular_price() > (float) $p->get_price()) {
        $pct = round(100 - 100 * (float) $p->get_price() / (float) $p->get_regular_price());
        $h = '<div class="uotp-desc"><span class="uotp-off">' . $pct . '% OFF</span><s>' . wc_price((float) $p->get_regular_price(), array('decimals' => 0)) . '</s></div>' . $h;
    }
    return $h;
}
function uotp_tarjeta($p, $tag = '') {
    $v = (int) $p->get_total_sales(); $dias = trim((string) get_option('uot_dias_envio', ''));
    $img = $p->get_image('woocommerce_thumbnail', array('loading' => 'lazy', 'alt' => esc_attr($p->get_name())));
    $h = '<a class="uotp-card" href="' . esc_url($p->get_permalink()) . '"><div class="uotp-img">' . $img;
    if ($tag) { $h .= '<span class="uotp-tag uotp-tag-' . sanitize_html_class(strtolower($tag)) . '">' . esc_html($tag) . '</span>'; }
    $h .= '</div><div class="uotp-txt"><div class="uotp-n">' . esc_html($p->get_name()) . '</div>' . uotp_precio($p);
    $h .= '<div class="uotp-env">' . ($dias !== '' ? 'Llega en ' . esc_html($dias) : 'Envío desde México') . '</div>';
    if ($v >= 10) { $h .= '<div class="uotp-vend">+' . esc_html($v >= 1000 ? floor($v / 1000) . 'mil' : $v) . ' vendidos</div>'; }
    $h .= '<div class="uotp-por">Vendido por UltraOfertas</div></div></a>';
    return $h;
}

function uotp_render() {
    $shop = get_permalink(wc_get_page_id('shop'));
    $cats = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'number' => 8, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => array((int) get_option('default_product_cat'))));
    $cats = is_wp_error($cats) ? array() : $cats;
    $oferta = wc_get_products(array('status' => 'publish', 'limit' => 6, 'include' => wc_get_product_ids_on_sale() ?: array(0), 'stock_status' => 'instock'));
    if (!$oferta) { $oferta = wc_get_products(array('status' => 'publish', 'limit' => 3, 'orderby' => 'date', 'order' => 'DESC', 'stock_status' => 'instock')); }
    $vendidos = wc_get_products(array('status' => 'publish', 'limit' => 12, 'orderby' => 'meta_value_num', 'meta_key' => 'total_sales', 'order' => 'DESC', 'stock_status' => 'instock'));
    $nuevos = wc_get_products(array('status' => 'publish', 'limit' => 8, 'orderby' => 'date', 'order' => 'DESC', 'stock_status' => 'instock'));
    $afil = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 6, 'meta_key' => 'rehub_offer_product_price', 'date_query' => array(array('after' => '4 days ago')), 'no_found_rows' => true));
    $ok = function ($l) { return array_values(array_filter($l, function ($p) { return $p && (float) $p->get_price() > 0 && $p->get_catalog_visibility() !== 'hidden'; })); };
    $oferta = $ok($oferta); $vendidos = $ok($vendidos); $nuevos = $ok($nuevos);
    $hero = $vendidos ? $vendidos[0] : null;
    ?>
<div class="uotp">
  <div class="uotp-top">
    <form class="uotp-buscar" role="search" action="<?php echo esc_url($shop); ?>">
      <label for="uotp-q" class="screen-reader-text">Buscar en la tienda</label>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8A8E" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
      <input id="uotp-q" name="s" placeholder="Buscar en la tienda UltraOfertas"><input type="hidden" name="post_type" value="product">
    </form>
    <nav class="uotp-tabs" aria-label="Categorías">
      <a class="on" href="<?php echo esc_url($shop); ?>">Todo</a>
      <?php foreach ($cats as $c) { echo '<a href="' . esc_url(get_term_link($c)) . '">' . esc_html($c->name) . '</a>'; } ?>
    </nav>
  </div>
  <div class="uotp-hero-wrap">
    <div class="uotp-hero">
      <div class="uotp-hero-t">
        <div class="uotp-k">TIENDA ULTRAOFERTAS</div>
        <div class="uotp-h">Lo más vendido, con envío desde México</div>
        <div class="uotp-s">Paga seguro con Mercado Pago</div>
      </div>
      <?php if ($hero) { echo '<a class="uotp-hero-img" href="' . esc_url($hero->get_permalink()) . '">' . $hero->get_image('woocommerce_thumbnail') . '</a>'; } ?>
    </div>
  </div>
  <nav class="uotp-atajos" aria-label="Atajos">
    <a href="#uotp-dia"><span style="color:#FF5A1F">%</span>Ofertas del día</a>
    <a href="#uotp-vendidos"><span style="color:#F59E0B">★</span>Más vendidos</a>
    <a href="#uotp-cats"><span style="color:#2D6BE4">▦</span>Categorías</a>
    <a href="<?php echo esc_url(home_url('/ofertas/')); ?>"><span style="color:#00A650">$</span>Ofertas de otras tiendas</a>
    <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><span style="color:#7C3AED">+</span>Vende aquí</a>
  </nav>
  <?php if ($oferta) { ?>
  <section class="uotp-box" id="uotp-dia">
    <div class="uotp-box-h"><span>OFERTAS DEL DÍA</span></div>
    <div class="uotp-mini"><?php foreach (array_slice($oferta, 0, 6) as $p) { echo '<a href="' . esc_url($p->get_permalink()) . '"><div class="uotp-img">' . $p->get_image('woocommerce_thumbnail', array('loading' => 'lazy')) . '</div><div class="uotp-mn">' . esc_html($p->get_name()) . '</div>' . uotp_precio($p) . '</a>'; } ?></div>
  </section>
  <?php } ?>
  <?php if ($cats) { ?>
  <section class="uotp-cats" id="uotp-cats"><?php foreach (array_slice($cats, 0, 6) as $c) { $tid = (int) get_term_meta($c->term_id, 'thumbnail_id', true); echo '<a href="' . esc_url(get_term_link($c)) . '"><div><b>' . esc_html($c->name) . '</b><small>' . (int) $c->count . ' productos</small></div>' . ($tid ? wp_get_attachment_image($tid, 'thumbnail') : '<i></i>') . '</a>'; } ?></section>
  <?php } ?>
  <h2 class="uotp-t" id="uotp-vendidos"><?php echo ($vendidos && $vendidos[0]->get_total_sales() > 0) ? 'Más vendidos en la tienda' : 'Lo nuevo en la tienda'; ?></h2>
  <?php if ($vendidos) { echo '<section class="uotp-grid">'; foreach ($vendidos as $i => $p) { echo uotp_tarjeta($p, $p->get_total_sales() >= 10 ? 'MÁS VENDIDO' : ($p->is_on_sale() ? 'OFERTA' : '')); } echo '</section>'; } else { echo '<p class="uotp-vacio">Muy pronto: estamos cargando los primeros productos.</p>'; } ?>
  <?php if ($afil) { ?>
  <div class="uotp-t2"><h2 class="uotp-t">Ofertas en otras tiendas</h2><a href="<?php echo esc_url(home_url('/ofertas/')); ?>">Ver todas</a></div>
  <section class="uotp-grid"><?php foreach ($afil as $po) {
      $pr = (float) get_post_meta($po->ID, 'rehub_offer_product_price', true); $an = (float) get_post_meta($po->ID, 'rehub_offer_product_price_old', true);
      $st = get_the_terms($po->ID, 'dealstore'); $tienda = ($st && !is_wp_error($st)) ? $st[0]->name : '';
      echo '<a class="uotp-card" href="' . esc_url(get_permalink($po)) . '"><div class="uotp-img">' . get_the_post_thumbnail($po, 'medium', array('loading' => 'lazy')) . '</div><div class="uotp-txt"><div class="uotp-n">' . esc_html(get_the_title($po)) . '</div>';
      if ($an > $pr && $pr > 0) { echo '<div class="uotp-desc"><span class="uotp-off">' . round(100 - 100 * $pr / $an) . '% OFF</span><s>$' . number_format($an, 0) . '</s></div>'; }
      if ($pr > 0) { echo '<div class="uotp-pr">$' . number_format($pr, 0) . '</div>'; }
      echo '<div class="uotp-ver">Ver ' . ($tienda ? 'en ' . esc_html($tienda) : 'oferta') . '</div></div></a>';
  } ?></section>
  <?php } ?>
  <?php if (count($nuevos) > 4 && $vendidos && $vendidos[0]->get_total_sales() > 0) { echo '<h2 class="uotp-t">Lo nuevo</h2><section class="uotp-grid">'; foreach ($nuevos as $p) { echo uotp_tarjeta($p, 'NUEVO'); } echo '</section>'; } ?>
</div>
    <?php
}

/* Ficha del producto: envío, devolución, garantía, pago (sin promesas que no podamos cumplir) */
add_action('woocommerce_single_product_summary', function () {
    if (!uotp_on()) { return; } global $product; if (!$product) { return; }
    $dias = trim((string) get_option('uot_dias_envio', ''));
    echo '<div class="uotp-ficha"><div class="uotp-env">' . ($dias !== '' ? 'Llega en ' . esc_html($dias) : 'Envío desde México por paquetería') . '</div>'
        . '<ul><li><b>Devolución:</b> 30 días para pedirla desde Mi cuenta</li><li><b>Pago seguro</b> con Mercado Pago</li></ul></div>';
}, 31);

add_action('wp_head', function () {
    if (!uotp_on() || !function_exists('is_woocommerce') || !(is_woocommerce() || is_cart() || is_checkout())) { return; }
    ?>
<style id="uotp-css">
.uotp{max-width:1200px;margin:0 auto;background:#EDEDED;font-family:Inter,system-ui,-apple-system,sans-serif;color:#1B1B1F;padding-bottom:24px}
.uotp a{text-decoration:none;color:inherit}
.uotp-top{background:#FF5A1F;padding:14px 14px 0}
.uotp-buscar{display:flex;align-items:center;gap:8px;background:#fff;border-radius:22px;height:42px;padding:0 14px;max-width:720px}
.uotp-buscar input{flex:1;min-width:0;border:0!important;box-shadow:none!important;background:transparent!important;font-size:15px;height:40px;padding:0!important;outline:none}
.uotp-tabs{display:flex;gap:22px;overflow-x:auto;white-space:nowrap;padding:12px 2px 0;scrollbar-width:none}
.uotp-tabs a{color:#FFE3D6!important;font-weight:600;font-size:15px;padding-bottom:9px}
.uotp-tabs a.on{color:#fff!important;border-bottom:3px solid #fff}
.uotp-hero-wrap{background:linear-gradient(#FF5A1F 0 60px,#EDEDED 60px);padding:12px}
.uotp-hero{border-radius:14px;background:#1A1F3A;color:#fff;padding:20px;min-height:150px;display:flex;align-items:center;justify-content:space-between;gap:12px}
.uotp-k{font-size:12px;font-weight:800;color:#FFB37A;letter-spacing:.5px}
.uotp-h{font-size:clamp(22px,4vw,34px);font-weight:900;line-height:1.05;margin:6px 0}
.uotp-s{font-size:13px;color:#C8CCE0}
.uotp-hero-img img{width:130px;height:130px;object-fit:contain;background:#fff;border-radius:10px}
.uotp-atajos{display:flex;gap:12px;overflow-x:auto;padding:6px 12px 14px;scrollbar-width:none}
.uotp-atajos a{flex:0 0 78px;display:flex;flex-direction:column;align-items:center;gap:6px;font-size:11px;line-height:1.2;text-align:center}
.uotp-atajos span{width:62px;height:62px;border-radius:14px;background:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:22px}
.uotp-box{background:#fff;border-radius:14px;margin:0 12px 12px;overflow:hidden}
.uotp-box-h{background:#FFE7D9;padding:12px 14px;font-weight:900;font-size:17px;color:#C2410C}
.uotp-mini{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;padding:10px}
@media(min-width:768px){.uotp-mini{grid-template-columns:repeat(6,minmax(0,1fr))}}
.uotp-mn{font-size:11px;color:#6B6B70;line-height:1.25;height:28px;overflow:hidden;margin-top:4px}
.uotp-img{aspect-ratio:1/1;background:#F3F3F5;border-radius:8px;overflow:hidden;position:relative;display:flex;align-items:center;justify-content:center}
.uotp-img img{width:100%!important;height:100%!important;object-fit:contain;margin:0!important}
.uotp-cats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:0 12px 12px}
@media(min-width:768px){.uotp-cats{grid-template-columns:repeat(3,minmax(0,1fr))}}
.uotp-cats a{background:#fff;border-radius:12px;padding:12px;min-height:96px;display:flex;justify-content:space-between;gap:8px}
.uotp-cats b{display:block;font-size:15px}.uotp-cats small{color:#6B6B70;font-size:12px}
.uotp-cats img,.uotp-cats i{width:60px;height:60px;border-radius:10px;object-fit:cover;background:#F3F3F5;align-self:flex-end;display:block}
.uotp-t{font-size:18px;font-weight:800;margin:6px 16px 10px}
.uotp-t2{display:flex;justify-content:space-between;align-items:baseline;padding-right:16px}.uotp-t2>a{color:#2D6BE4!important;font-size:13px}
.uotp-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:0 8px 14px}
@media(min-width:768px){.uotp-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}@media(min-width:1100px){.uotp-grid{grid-template-columns:repeat(5,minmax(0,1fr))}}
.uotp-card{background:#fff;border-radius:12px;overflow:hidden;display:flex;flex-direction:column}
.uotp-card .uotp-img{border-radius:0}
.uotp-tag{position:absolute;left:8px;bottom:8px;color:#fff;font-size:11px;font-weight:800;padding:3px 7px;border-radius:4px;background:#2D6BE4}
.uotp-tag-más-vendido{background:#F2711C}.uotp-tag-nuevo{background:#7C3AED}.uotp-tag-oferta{background:#00A650}
.uotp-txt{padding:10px;display:flex;flex-direction:column;gap:4px}
.uotp-n{font-size:14px;line-height:1.25;height:36px;overflow:hidden}
.uotp-pr{font-size:22px;font-weight:500}.uotp-pr .woocommerce-Price-amount{font-weight:500}
.uotp-desc{display:flex;gap:6px;align-items:center;font-size:12px}.uotp-desc s{color:#8A8A8E}
.uotp-off{background:#00A650;color:#fff;font-weight:700;padding:2px 5px;border-radius:3px}
.uotp-env{font-size:12px;color:#00A650;font-weight:600}.uotp-vend,.uotp-por{font-size:11px;color:#6B6B70}
.uotp-ver{margin-top:4px;background:#FFF1E8;color:#B93C0B;font-weight:700;font-size:13px;text-align:center;padding:9px;border-radius:8px}
.uotp-vacio{margin:0 16px;padding:24px;background:#fff;border-radius:12px;text-align:center;color:#6B6B70}
.single-product .single_add_to_cart_button{background:#2D6BE4!important;border-radius:8px!important;font-weight:700!important;min-height:48px}
.uotp-ficha{margin:12px 0;font-size:14px}.uotp-ficha .uotp-env{font-size:15px;margin-bottom:6px}.uotp-ficha ul{margin:0;padding-left:18px;color:#3A3A40}
</style>
    <?php
});
