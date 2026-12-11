<?php
/**
 * UO Tienda · Portada estilo marketplace (Mercado Libre / Amazon) para tienda.ultraofertas.mx.
 * Banners en carrusel, tarjetas de accesos, categorías con íconos, carruseles de productos por categoría,
 * ofertas reales de ultraofertas.mx (vía su API pública, con caché) y lo nuevo.
 * Reglas: nada de precios tachados inventados ni «vendidos» falsos. Escotilla: uot_mod_off_portada.
 */
if (!defined('ABSPATH')) { return; }

add_action('template_redirect', function () {
    if (!function_exists('is_shop') || !is_shop() || is_search() || is_paged() || !empty($_GET['orderby']) || isset($_GET['clasica'])) { return; }
    get_header(); uotp_render(); get_footer(); exit;
}, 99);

function uotp_ok($l) { return array_values(array_filter((array) $l, function ($p) { return $p && (float) $p->get_price() > 0 && $p->get_catalog_visibility() !== 'hidden'; })); }
function uotp_precio($p) {
    $h = '';
    if ($p->is_on_sale() && (float) $p->get_regular_price() > (float) $p->get_price()) {
        $h .= '<s class="uotp-antes">' . wc_price((float) $p->get_regular_price(), array('decimals' => 0)) . '</s>';
        $pct = round(100 - 100 * (float) $p->get_price() / (float) $p->get_regular_price());
        return $h . '<div class="uotp-pr">' . wc_price((float) $p->get_price(), array('decimals' => 0)) . ' <span class="uotp-off">' . $pct . '% OFF</span></div>';
    }
    return '<div class="uotp-pr">' . wc_price((float) $p->get_price(), array('decimals' => 0)) . '</div>';
}
function uotp_tarjeta($p, $tag = '') {
    $v = (int) $p->get_total_sales(); $dias = trim((string) get_option('uot_dias_envio', ''));
    $h = '<a class="uotp-card" href="' . esc_url($p->get_permalink()) . '"><div class="uotp-img">' . $p->get_image('woocommerce_thumbnail', array('loading' => 'lazy', 'alt' => esc_attr($p->get_name())));
    if ($tag) { $h .= '<span class="uotp-tag">' . esc_html($tag) . '</span>'; }
    $h .= '</div><div class="uotp-txt"><div class="uotp-n">' . esc_html($p->get_name()) . '</div>' . uotp_precio($p);
    $h .= '<div class="uotp-env">' . ($dias !== '' ? 'Llega en ' . esc_html($dias) : 'Envío a todo México') . '</div>';
    if ($v >= 10) { $h .= '<div class="uotp-vend">+' . esc_html($v >= 1000 ? floor($v / 1000) . ' mil' : $v) . ' vendidos</div>'; }
    return $h . '</div></a>';
}
function uotp_fila($titulo, $prods, $ver = '', $id = '') {
    if (!$prods) { return ''; }
    $h = '<section class="uotp-box"' . ($id ? ' id="' . esc_attr($id) . '"' : '') . '><div class="uotp-box-h"><h2>' . esc_html($titulo) . '</h2>' . ($ver ? '<a href="' . esc_url($ver) . '">Ver todo</a>' : '') . '</div><div class="uotp-row">';
    foreach ($prods as $p) { $h .= uotp_tarjeta($p, $p->get_total_sales() >= 10 ? 'MÁS VENDIDO' : ($p->is_on_sale() ? 'OFERTA' : '')); }
    return $h . '</div></section>';
}
/* Ofertas reales publicadas hoy en ultraofertas.mx (su API pública), con caché de 30 min */
function uotp_ofertas_uo() {
    $c = get_transient('uotp_uo_ofertas'); if (is_array($c)) { return $c; }
    $r = wp_remote_get('https://ultraofertas.mx/wp-json/wp/v2/posts?per_page=12&_embed=wp:featuredmedia&_fields=link,title,_links,_embedded', array('timeout' => 8, 'sslverify' => false)); // mismo servidor: ultraofertas.mx se resuelve local con certificado de origen
    $out = array();
    if (!is_wp_error($r) && wp_remote_retrieve_response_code($r) === 200) {
        foreach ((array) json_decode(wp_remote_retrieve_body($r), true) as $po) {
            $img = $po['_embedded']['wp:featuredmedia'][0]['media_details']['sizes']['medium']['source_url'] ?? ($po['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '');
            if (!$img || empty($po['link'])) { continue; }
            $out[] = array('t' => wp_strip_all_tags(html_entity_decode($po['title']['rendered'] ?? '')), 'u' => esc_url_raw($po['link']), 'i' => esc_url_raw($img));
        }
    }
    set_transient('uotp_uo_ofertas', $out, $out ? 30 * MINUTE_IN_SECONDS : 5 * MINUTE_IN_SECONDS);
    return $out;
}

function uotp_render() {
    $shop = wc_get_page_permalink('shop');
    $sale = wc_get_product_ids_on_sale();
    $oferta = uotp_ok($sale ? wc_get_products(array('status' => 'publish', 'limit' => 12, 'include' => $sale, 'stock_status' => 'instock')) : array());
    $vendidos = uotp_ok(wc_get_products(array('status' => 'publish', 'limit' => 12, 'orderby' => 'meta_value_num', 'meta_key' => 'total_sales', 'order' => 'DESC', 'stock_status' => 'instock')));
    $nuevos = uotp_ok(wc_get_products(array('status' => 'publish', 'limit' => 12, 'orderby' => 'date', 'order' => 'DESC', 'stock_status' => 'instock')));
    $hay_ventas = $vendidos && $vendidos[0]->get_total_sales() > 0;
    $foto = function ($p) { return $p ? $p->get_image('woocommerce_thumbnail', array('loading' => 'lazy')) : ''; };
    $uo = uotp_ofertas_uo();
    $cats = function_exists('uot_cats_menu') ? uot_cats_menu() : array();
    $art = plugins_url('assets/', dirname(__DIR__) . '/uo-tienda.php');
    ?>
<div class="uotp">
  <section class="uotp-hero" aria-label="Promociones">
    <div class="uotp-slides" id="uotp-slides">
      <div class="uotp-slide" style="background:linear-gradient(110deg,#0E5A2B 0%,#1E8C45 55%,#9BD36A 100%)"><div class="uotp-st"><span>TEMPORADA NAVIDEÑA</span><b>Regalos para todos</b><em>con envío a todo México</em><a href="<?php echo esc_url($shop); ?>#uotp-cats">Ver categorías</a></div><div class="uotp-art"><img src="<?php echo esc_url($art); ?>navidad.svg" alt=""></div></div>
      <div class="uotp-slide" style="background:linear-gradient(110deg,#0B2A6F 0%,#2D6BE4 60%,#7FB0FF 100%)"><div class="uotp-st"><span>PAGO SEGURO</span><b>Paga con Mercado Pago</b><em>tarjeta, OXXO o transferencia</em><a href="<?php echo esc_url(home_url('/ayuda/')); ?>">Cómo comprar</a></div><div class="uotp-art"><img src="<?php echo esc_url($art); ?>pago.svg" alt=""></div></div>
      <div class="uotp-slide" style="background:linear-gradient(110deg,#1A1F3A 0%,#3B2A6F 55%,#FF5A1F 100%)"><div class="uotp-st"><span>TIENDA ULTRAOFERTAS</span><b>Lo más vendido</b><em>a precio comparado con otras tiendas</em><a href="<?php echo esc_url($shop); ?>#uotp-vendidos">Ver lo más vendido</a></div><div class="uotp-art"><img src="<?php echo esc_url($art); ?>vendidos.svg" alt=""></div></div>
      <div class="uotp-slide" style="background:linear-gradient(110deg,#7A2E00 0%,#FF5A1F 60%,#FFB37A 100%)"><div class="uotp-st"><span>VENDE CON NOSOTROS</span><b>Abre tu tienda</b><em>sin mensualidad, pagas solo al vender</em><a href="<?php echo esc_url(home_url('/registro-de-vendedores/')); ?>">Quiero vender</a></div><div class="uotp-art"><img src="<?php echo esc_url($art); ?>vender.svg" alt=""></div></div>
    </div>
    <div class="uotp-dots"><button aria-label="Banner 1"></button><button aria-label="Banner 2"></button><button aria-label="Banner 3"></button><button aria-label="Banner 4"></button></div>
  </section>

  <section class="uotp-tiles">
    <a href="#uotp-dia"><h3>Ofertas del día</h3><div class="uotp-tile-img"><?php echo $foto($oferta[0] ?? ($nuevos[0] ?? null)) ?: uot_icon('M20 12l-8 8-9-9V3h8zM7.5 7.5h.01', '#FF5A1F', 72); ?></div><span>Ver ofertas</span></a>
    <a href="#uotp-vendidos"><h3>Más vendidos</h3><div class="uotp-tile-img"><?php echo $foto($vendidos[0] ?? null) ?: uot_icon('M12 3l2.7 5.5 6 .9-4.4 4.2 1 6L12 16.8 6.7 19.6l1-6L3.3 9.4l6-.9z', '#F59E0B', 72); ?></div><span>Ver productos</span></a>
    <a href="<?php echo esc_url(home_url('/envios-y-devoluciones/')); ?>"><h3>Envío a todo México</h3><div class="uotp-tile-img"><?php echo uot_icon('M3 7h11v9H3zM14 10h4l3 3v3h-7M7 18h.01M17 18h.01', '#00A650', 72); ?></div><span>Cómo enviamos</span></a>
    <a href="<?php echo esc_url(home_url('/ayuda/')); ?>"><h3>Paga como quieras</h3><div class="uotp-tile-img"><?php echo uot_icon('M3 6h18v12H3zM3 10h18M7 15h4', '#2D6BE4', 72); ?></div><span>Medios de pago</span></a>
    <a href="https://ultraofertas.mx/"><h3>Ofertas de otras tiendas</h3><div class="uotp-tile-img"><?php echo !empty($uo[0]) ? '<img src="' . esc_url($uo[0]['i']) . '" alt="" loading="lazy">' : uot_icon('M4 7h16M4 12h16M4 17h10', '#7C3AED', 72); ?></div><span>Amazon, Mercado Libre y más</span></a>
    <a href="<?php echo esc_url(home_url('/registro-de-vendedores/')); ?>"><h3>Vende en UltraOfertas</h3><div class="uotp-tile-img"><?php echo uot_icon('M3 9l1-5h16l1 5M4 9v11h16V9M9 20v-6h6v6', '#FF5A1F', 72); ?></div><span>Abre tu tienda</span></a>
  </section>

  <section class="uotp-box" id="uotp-cats"><div class="uotp-box-h"><h2>Categorías</h2></div><div class="uotp-cats">
    <?php foreach ($cats as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); echo '<a href="' . esc_url($t ? get_term_link($t) : $shop) . '"><span>' . uot_icon($c[2], '#FF5A1F', 34) . '</span>' . esc_html($c[1]) . '</a>'; } ?>
  </div></section>

  <?php echo uotp_fila('Ofertas del día', $oferta, '', 'uotp-dia'); ?>
  <?php echo uotp_fila($hay_ventas ? 'Más vendidos' : 'Lo nuevo en la tienda', $hay_ventas ? $vendidos : $nuevos, $shop . '?orderby=popularity', 'uotp-vendidos'); ?>
  <?php if (!$nuevos) { echo '<section class="uotp-box"><p class="uotp-vacio">Estamos cargando los primeros productos de la tienda. Mientras, mira las ofertas de hoy en otras tiendas.</p></section>'; } ?>

  <section class="uotp-duo">
    <a href="<?php echo esc_url(home_url('/registro-de-vendedores/')); ?>" style="background:#1A1F3A"><span>VENDE SIN MENSUALIDAD</span><b>Lleva tu negocio a miles de compradores</b><em>Pagas solo una comisión cuando vendes</em></a>
    <a href="https://t.me/UltraOfertasMXCanal" style="background:#2D6BE4"><span>NO TE PIERDAS NADA</span><b>Las mejores ofertas, al momento</b><em>Únete al canal de Telegram de UltraOfertas</em></a>
  </section>

  <?php foreach ($cats as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); if (!$t || !$t->count) { continue; } $ps = uotp_ok(wc_get_products(array('status' => 'publish', 'limit' => 12, 'category' => array($c[0]), 'stock_status' => 'instock'))); echo uotp_fila($c[1], $ps, get_term_link($t)); } ?>

  <?php if ($uo) { ?>
  <section class="uotp-box"><div class="uotp-box-h"><h2>Ofertas de hoy en otras tiendas</h2><a href="https://ultraofertas.mx/ofertas/">Ver todas</a></div><div class="uotp-row">
    <?php foreach ($uo as $o) { echo '<a class="uotp-card" href="' . esc_url($o['u']) . '"><div class="uotp-img"><img src="' . esc_url($o['i']) . '" alt="" loading="lazy"></div><div class="uotp-txt"><div class="uotp-n">' . esc_html($o['t']) . '</div><div class="uotp-ver">Ver oferta</div></div></a>'; } ?>
  </div></section>
  <?php } ?>
</div>
<script>(function(){var s=document.getElementById('uotp-slides');if(!s)return;var d=document.querySelectorAll('.uotp-dots button'),i=0,n=s.children.length;function go(k){i=(k+n)%n;s.style.transform='translateX(-'+(i*100)+'%)';d.forEach(function(b,j){b.className=j===i?'on':'';});}d.forEach(function(b,j){b.onclick=function(){go(j);};});go(0);setInterval(function(){go(i+1);},6000);})();</script>
    <?php
}

add_action('woocommerce_single_product_summary', function () {
    global $product; if (!$product) { return; }
    $dias = trim((string) get_option('uot_dias_envio', ''));
    echo '<div class="uotp-ficha"><div class="uotp-env">' . ($dias !== '' ? 'Llega en ' . esc_html($dias) : 'Envío a todo México por paquetería') . '</div><ul><li><b>Devolución:</b> 30 días para pedirla desde Mi cuenta</li><li><b>Pago seguro</b> con Mercado Pago</li></ul></div>';
}, 31);

add_action('wp_head', function () {
    if (get_option('uot_mod_off_portada')) { return; }
    ?>
<style id="uotp-css">
.uotp{margin:0 -1em 24px;color:#1B1B1F}
.uotp a{text-decoration:none;color:inherit}
.uotp-hero{position:relative;overflow:hidden;height:320px;margin:0 calc(50% - 50vw);width:100vw}
.uotp-slides{display:flex;height:100%;transition:transform .6s ease}
.uotp-slide{flex:0 0 100%;height:100%;display:flex;align-items:center;justify-content:center;gap:40px;color:#fff;padding:0 6vw 60px;box-sizing:border-box}
.uotp-st{display:flex;flex-direction:column;gap:6px;max-width:520px}
.uotp-st span{font-size:13px;font-weight:800;letter-spacing:1px;opacity:.9}
.uotp-st b{font-size:clamp(30px,5vw,56px);font-weight:900;line-height:1;letter-spacing:-1px}
.uotp-st em{font-style:normal;font-size:18px;opacity:.95}
.uotp-st a{margin-top:10px;align-self:flex-start;background:#fff;color:#1B1B1F!important;font-weight:700;padding:10px 20px;border-radius:6px}
.uotp-art{width:46%;max-width:520px;height:100%;display:flex;align-items:flex-end}.uotp-art img{width:100%!important;height:auto;max-height:100%;margin:0!important}
.uotp-sp{width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0}
.uotp-sp img{width:80%!important;height:80%!important;object-fit:contain;margin:0!important}
.uotp-dots{position:absolute;bottom:70px;left:0;right:0;display:flex;justify-content:center;gap:6px}
.uotp-dots button{width:8px;height:8px;border-radius:50%;border:0;background:rgba(255,255,255,.5);padding:0;cursor:pointer}.uotp-dots button.on{background:#fff;width:20px;border-radius:4px}
.uotp-tiles{position:relative;margin:-60px 0 20px;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
.uotp-tiles a{background:#fff;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,.12);padding:16px;display:flex;flex-direction:column;gap:10px;min-height:250px}
.uotp-tiles h3{font-size:16px;font-weight:600;margin:0}
.uotp-tile-img{flex:1;display:flex;align-items:center;justify-content:center;overflow:hidden}
.uotp-tile-img img{max-height:130px;width:auto!important;object-fit:contain;margin:0!important}
.uotp-tiles span{font-size:13px;color:#2D6BE4;font-weight:600}
.uotp-box{background:#fff;border-radius:8px;box-shadow:0 1px 2px rgba(0,0,0,.1);padding:18px;margin-bottom:20px}
.uotp-box-h{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:12px}
.uotp-box-h h2{font-size:22px;font-weight:600;margin:0}.uotp-box-h a{color:#2D6BE4!important;font-size:14px}
.uotp-row{display:grid;grid-auto-flow:column;grid-auto-columns:200px;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}
.uotp-card{scroll-snap-align:start;border:1px solid #EEE;border-radius:8px;overflow:hidden;display:flex;flex-direction:column;background:#fff;transition:box-shadow .15s}
.uotp-card:hover{box-shadow:0 6px 18px rgba(0,0,0,.12)}
.uotp-img{aspect-ratio:1/1;background:#fff;position:relative;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #F2F2F2}
.uotp-img img{width:100%!important;height:100%!important;object-fit:contain;margin:0!important}
.uotp-tag{position:absolute;left:8px;top:8px;background:#F2711C;color:#fff;font-size:11px;font-weight:800;padding:3px 7px;border-radius:4px}
.uotp-txt{padding:12px;display:flex;flex-direction:column;gap:4px}
.uotp-n{font-size:14px;line-height:1.3;height:36px;overflow:hidden;color:#3A3A40}
.uotp-antes{font-size:12px;color:#8A8A8E}
.uotp-pr{font-size:24px;font-weight:400}.uotp-off{font-size:14px;color:#00A650;font-weight:500}
.uotp-env{font-size:13px;color:#00A650;font-weight:600}.uotp-vend{font-size:12px;color:#6B6B70}
.uotp-ver{margin-top:6px;color:#2D6BE4;font-weight:600;font-size:14px}
.uotp-cats{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:12px}
.uotp-cats a{display:flex;flex-direction:column;align-items:center;gap:10px;text-align:center;font-size:14px;padding:14px 6px;border-radius:8px}
.uotp-cats a:hover{background:#FFF6F0}.uotp-cats span{width:76px;height:76px;border-radius:50%;background:#FFF1E8;display:flex;align-items:center;justify-content:center}
.uotp-duo{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-bottom:20px}
.uotp-duo a{border-radius:8px;color:#fff!important;padding:28px;display:flex;flex-direction:column;gap:6px;min-height:150px;justify-content:center}
.uotp-duo span{font-size:12px;font-weight:800;letter-spacing:1px;opacity:.85}.uotp-duo b{font-size:24px;line-height:1.15}.uotp-duo em{font-style:normal;opacity:.9}
.uotp-vacio{text-align:center;color:#6B6B70;margin:8px 0}
.uotp-ficha{margin:12px 0;font-size:14px}.uotp-ficha .uotp-env{font-size:15px;margin-bottom:6px}.uotp-ficha ul{margin:0;padding-left:18px}
@media(max-width:900px){.uotp-art{width:42%}.uotp-hero{height:260px}.uotp-sp{width:120px;height:120px}.uotp-slide{gap:12px;padding:0 20px 60px}.uotp-tiles{grid-template-columns:repeat(2,minmax(0,1fr));margin-top:-50px}.uotp-tiles a{min-height:190px}.uotp-row{grid-auto-columns:160px}.uotp-duo{grid-template-columns:1fr}.uotp-st em{font-size:15px}}
</style>
    <?php
}, 21);
