<?php
/**
 * UO Tienda · Tema estilo marketplace (encabezado, menú de categorías, pie) sobre Storefront.
 * Escotilla: uot_mod_off_tema.
 */
if (!defined('ABSPATH')) { return; }

function uot_cats_menu() {
    return array(
        array('tecnologia', 'Tecnología', 'M4 5h16v10H4zM2 19h20'),
        array('audio', 'Audio y bocinas', 'M6 9v6h4l5 4V5L10 9H6zM18 9a4 4 0 0 1 0 6'),
        array('hogar-y-cocina', 'Hogar y cocina', 'M3 11l9-7 9 7v9H3zM9 20v-6h6v6'),
        array('herramientas-y-auto', 'Herramientas y auto', 'M14 6a4 4 0 0 0-5 5L3 17l4 4 6-6a4 4 0 0 0 5-5l-3 3-3-3z'),
        array('belleza', 'Belleza y cuidado', 'M12 3c3 4 5 6 5 10a5 5 0 0 1-10 0c0-4 2-6 5-10z'),
        array('mascotas', 'Mascotas', 'M8 13c-2 0-4 2-4 4s2 3 4 3 3-1 4-1 2 1 4 1 4-1 4-3-2-4-4-4-3 1-4 1-2-1-4-1zM7 9a2 2 0 1 0 0-.1M17 9a2 2 0 1 0 0-.1M10 6a2 2 0 1 0 0-.1M14 6a2 2 0 1 0 0-.1'),
        array('juguetes', 'Juguetes', 'M6 12h12M12 6v12M5 5h14v14H5z'),
        array('deportes', 'Deportes', 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18'),
        array('navidad', 'Navidad', 'M12 3l5 8h-3l4 6H6l4-6H7zM12 17v4'),
    );
}
function uot_icon($d, $c = 'currentColor', $s = 26) { return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr($d) . '"/></svg>'; }

add_action('wp_body_open', function () {
    if (get_option('uot_mod_off_tema') || !function_exists('wc_get_page_permalink')) { return; }
    $cart = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    $acc = wc_get_page_permalink('myaccount'); $shop = wc_get_page_permalink('shop');
    $u = wp_get_current_user();
    ?>
<header class="uoh">
  <div class="uoh-in">
    <a class="uoh-logo" href="<?php echo esc_url(home_url('/')); ?>"><span class="uoh-mark">%</span><span><b>Ultra</b>Ofertas<small>Tienda</small></span></a>
    <form class="uoh-q" role="search" action="<?php echo esc_url($shop); ?>"><label for="uoh-s" class="screen-reader-text">Buscar</label><input id="uoh-s" name="s" placeholder="Buscar productos, marcas y más…" value="<?php echo esc_attr(get_search_query()); ?>"><input type="hidden" name="post_type" value="product"><button aria-label="Buscar"><?php echo uot_icon('M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4', '#fff', 20); ?></button></form>
    <a class="uoh-promo" href="https://ultraofertas.mx/ofertas/">Ofertas de hoy en otras tiendas →</a>
  </div>
  <div class="uoh-in uoh-2">
    <span class="uoh-cp"><?php echo uot_icon('M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12zM12 7a2 2 0 1 0 0 4 2 2 0 0 0 0-4z', '#1b1b1f', 18); ?><span>Enviamos a<br><b>todo México</b></span></span>
    <nav class="uoh-nav" aria-label="Menú">
      <details class="uoh-cats"><summary>Categorías ▾</summary><div><?php foreach (uot_cats_menu() as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); $l = $t ? get_term_link($t) : $shop; echo '<a href="' . esc_url($l) . '">' . uot_icon($c[2], '#FF5A1F', 18) . esc_html($c[1]) . '</a>'; } ?></div></details>
      <a href="<?php echo esc_url($shop); ?>#uotp-dia">Ofertas del día</a>
      <a href="<?php echo esc_url($shop); ?>#uotp-vendidos">Más vendidos</a>
      <a href="<?php echo esc_url(add_query_arg('orderby', 'date', $shop)); ?>">Lo nuevo</a>
      <a href="https://ultraofertas.mx/">Ofertas y cupones</a>
      <a href="<?php echo esc_url(home_url('/registro-de-vendedores/')); ?>">Vender</a>
      <a href="<?php echo esc_url(home_url('/ayuda/')); ?>">Ayuda</a>
    </nav>
    <div class="uoh-user">
      <a href="<?php echo esc_url($acc); ?>"><?php echo $u->exists() ? 'Hola, ' . esc_html($u->first_name ?: $u->display_name) : 'Crea tu cuenta · Ingresa'; ?></a>
      <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">Mis compras</a>
      <a class="uoh-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Carrito"><?php echo uot_icon('M3 4h2l2.4 11h11l2-8H6.2M9 20h.01M18 20h.01', '#1b1b1f', 24); ?><?php if ($cart) { echo '<i>' . (int) $cart . '</i>'; } ?></a>
    </div>
  </div>
</header>
    <?php
}, 5);

add_action('storefront_before_footer', function () {
    if (get_option('uot_mod_off_tema')) { return; }
    ?>
<section class="uof-ben">
  <div><?php echo uot_icon('M3 7h11v9H3zM14 10h4l3 3v3h-7M7 18h.01M17 18h.01', '#2D6BE4', 36); ?><b>Envíos a todo México</b><span>Paqueterías nacionales con número de guía para rastrear tu pedido.</span></div>
  <div><?php echo uot_icon('M3 6h18v12H3zM3 10h18', '#2D6BE4', 36); ?><b>Paga como quieras</b><span>Tarjeta, OXXO o transferencia con Mercado Pago.</span></div>
  <div><?php echo uot_icon('M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM8.5 12l2.5 2.5 4.5-5', '#2D6BE4', 36); ?><b>Compra protegida</b><span>30 días para pedir tu devolución desde Mi cuenta.</span></div>
</section>
<footer class="uof">
  <div class="uof-in">
    <div><b>Tienda UltraOfertas</b><a href="<?php echo esc_url(home_url('/acerca/')); ?>">Acerca de</a><a href="https://ultraofertas.mx/">Ofertas y cupones</a><a href="https://t.me/UltraOfertasMXCanal">Canal de Telegram</a></div>
    <div><b>Ayuda</b><a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">Seguimiento de pedido</a><a href="<?php echo esc_url(home_url('/envios-y-devoluciones/')); ?>">Envíos y devoluciones</a><a href="<?php echo esc_url(home_url('/ayuda/')); ?>">Preguntas frecuentes</a></div>
    <div><b>Legal</b><a href="<?php echo esc_url(home_url('/terminos-y-condiciones/')); ?>">Términos y condiciones</a><a href="<?php echo esc_url(home_url('/aviso-de-privacidad/')); ?>">Aviso de privacidad</a></div>
    <div><b>Vende con nosotros</b><a href="<?php echo esc_url(home_url('/registro-de-vendedores/')); ?>">Abre tu tienda sin mensualidad</a></div>
  </div>
  <div class="uof-copy">© <?php echo esc_html(date('Y')); ?> UltraOfertas México · Pagos procesados por Mercado Pago</div>
</footer>
    <?php
}, 5);

add_filter('storefront_credit_link', '__return_false');
add_action('wp_head', function () {
    if (get_option('uot_mod_off_tema')) { return; }
    ?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style id="uot-tema">
body{overflow-x:hidden;background:#EDEDED!important;font-family:Inter,system-ui,-apple-system,sans-serif!important;color:#1B1B1F}
.site-header,.storefront-handheld-footer-bar,.site-footer .site-info{display:none!important}
.site-footer{padding:0!important;background:transparent!important}
.site-content{background:transparent}
.home .site-content .col-full,.post-type-archive-product .site-content .col-full,.tax-product_cat .site-content .col-full{max-width:1240px}
.storefront-breadcrumb{margin-bottom:12px!important;background:transparent}
.uoh{background:#FF5A1F;position:sticky;top:0;z-index:999;box-shadow:0 1px 0 rgba(0,0,0,.08)}
.uoh a{text-decoration:none}
.uoh-in{max-width:1240px;margin:0 auto;padding:10px 16px;display:flex;align-items:center;gap:18px}
.uoh-logo{display:flex;align-items:center;gap:8px;color:#fff!important;font-size:22px;letter-spacing:-.5px;white-space:nowrap}
.uoh-logo small{display:block;font-size:11px;font-weight:600;color:#FFE3D6;letter-spacing:.5px;margin-top:-4px}
.uoh-mark{width:38px;height:38px;border-radius:50%;background:#fff;color:#FF5A1F;font-weight:900;display:flex;align-items:center;justify-content:center;font-size:20px}
.uoh-q{flex:1;display:flex;max-width:640px;background:#fff;border-radius:6px;box-shadow:0 1px 2px rgba(0,0,0,.15);overflow:hidden}
.uoh-q input{flex:1;min-width:0;border:0!important;box-shadow:none!important;background:#fff!important;padding:0 14px!important;height:42px;font-size:15px}
.uoh-q button{width:48px;border:0;background:#1A1F3A;display:flex;align-items:center;justify-content:center;cursor:pointer;padding:0}
.uoh-promo{color:#fff!important;font-size:13px;font-weight:600;white-space:nowrap}
.uoh-2{padding-top:0;font-size:14px;gap:22px}
.uoh-cp{display:flex;align-items:center;gap:6px;color:#1B1B1F;font-size:12px;line-height:1.15;min-width:150px}
.uoh-nav{display:flex;gap:18px;flex:1;align-items:center;flex-wrap:wrap}
.uoh-nav>a,.uoh-cats summary{color:#1B1B1F!important;cursor:pointer;list-style:none}
.uoh-cats{position:relative}.uoh-cats summary::-webkit-details-marker{display:none}
.uoh-cats>div{position:absolute;top:28px;left:0;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.18);padding:8px;min-width:250px;z-index:1000}
.uoh-cats>div a{display:flex;gap:10px;align-items:center;padding:9px 10px;border-radius:6px;color:#1B1B1F!important}.uoh-cats>div a:hover{background:#FFF1E8}
.uoh-user{display:flex;gap:16px;align-items:center;white-space:nowrap}.uoh-user a{color:#1B1B1F!important}
.uoh-cart{position:relative;display:flex}.uoh-cart i{position:absolute;top:-6px;right:-8px;background:#fff;color:#FF5A1F;font-style:normal;font-weight:800;font-size:11px;border-radius:9px;padding:0 5px}
@media(max-width:900px){.uoh-promo,.uoh-cp,.uoh-nav>a:nth-child(n+4){display:none}.uoh-in{gap:10px;flex-wrap:wrap}.uoh-q{order:3;flex-basis:100%;max-width:none}.uoh-logo{font-size:18px}.uoh-user{margin-left:auto;gap:10px;font-size:13px}.uoh-user a:nth-child(2){display:none}}
.uof-ben{max-width:1240px;margin:24px auto 0;padding:24px 16px;background:#fff;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;text-align:center;border-radius:6px}
.uof-ben div{display:flex;flex-direction:column;align-items:center;gap:6px}.uof-ben b{font-size:16px}.uof-ben span{font-size:13px;color:#6B6B70;max-width:280px}
.uof{background:#fff;margin-top:24px;border-top:1px solid #e3e3e3}
.uof-in{max-width:1240px;margin:0 auto;padding:28px 16px;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;font-size:14px}
.uof-in div{display:flex;flex-direction:column;gap:8px}.uof-in a{color:#6B6B70!important;text-decoration:none}.uof-in b{color:#1B1B1F}
.uof-copy{text-align:center;font-size:12px;color:#8A8A8E;padding:14px;border-top:1px solid #eee}
ul.products li.product{background:#fff;border-radius:8px;padding:0 0 12px!important;box-shadow:0 1px 2px rgba(0,0,0,.1);overflow:hidden}
ul.products li.product img{border-radius:0!important;margin-bottom:8px!important;aspect-ratio:1/1;object-fit:contain;background:#fff}
ul.products li.product .woocommerce-loop-product__title{font-size:14px!important;font-weight:400!important;padding:0 12px;text-align:left}
ul.products li.product .price{font-size:22px!important;font-weight:400!important;color:#1B1B1F!important;padding:0 12px;text-align:left;display:block}
ul.products li.product .button{margin:8px 12px 0!important;background:#2D6BE4!important;color:#fff!important;border-radius:6px}
.single-product div.product .price{font-size:34px!important;color:#1B1B1F!important;font-weight:400}
.single-product div.product{background:#fff;padding:24px;border-radius:8px}
.button,button.button,.single_add_to_cart_button,.checkout-button{background:#2D6BE4!important;color:#fff!important;border-radius:6px!important}
</style>
    <?php
}, 20);
