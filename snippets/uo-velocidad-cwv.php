/* UO-VELOCIDAD · Celular: LCP y CLS v1 (24 dic 2026, pedido de Sergio: «la velocidad en celular también arréglalo»).
   Search Console: 213 URL con LCP > 2.5 s y 131 con CLS > 0.1. Medido en vivo: la foto de la ficha cambia de alto tres
   veces (0.27 de CLS) y la ficha carga React completo sólo por el Turnstile de la tienda.
   Apagar: update_option('uovel_off', 1) o desactivar. */
add_action('wp_head', function () {
    if (!is_singular('post') || get_option('uovel_off')) { return; }
    echo '<style id="uovel-foto">.uo-offer .uo-deal-img figure,.uo-offer .uo-car-track{height:288px}'
       . '.uo-offer .uo-deal-img figure a{height:100%}'
       . '.uo-offer .uo-deal-img figure img{max-height:100%!important;max-width:100%;height:auto}.uo-offer .uo-car-slide{height:100%;box-sizing:border-box}.uo-offer .uo-car-slide a{height:100%}.uo-offer .uo-car-slide img{max-height:100%}'
       . '.uo-offer .uo-deal-img:not(.uo-has-carousel) .compare-full-images:has(img){height:8px;margin-top:10px;overflow:hidden;visibility:hidden}'
       . '@media(max-width:600px){.uo-offer .uo-deal-img figure,.uo-offer .uo-car-track{height:250px}}</style>';
}, 99);
add_action('wp_enqueue_scripts', 'uovel_quita', 9999);
add_action('wp_print_footer_scripts', 'uovel_quita', 1);
function uovel_quita() {
    if (get_option('uovel_off') || is_admin()) { return; }
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) { return; }
    wp_dequeue_script('cfturnstile-woo-js');
}
