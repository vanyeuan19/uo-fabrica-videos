/* UO-VELOCIDAD · Celular: LCP y CLS v1 (24 dic 2026, pedido de Sergio: «la velocidad en celular también arréglalo»).
   Search Console: 213 URL con LCP > 2.5 s y 131 con CLS > 0.1. Medido en vivo: la foto de la ficha cambia de alto tres
   veces (0.27 de CLS) y la ficha carga React completo sólo por el Turnstile de la tienda.
   v2 (28 dic): la letra Poppins se pedía con @import dentro de los estilos y frenaba el primer pintado; ahora llega aparte, sin frenar.
   Los estilos escritos dentro de la página salen sin comentarios ni espacios de sobra. Sólo eso: uovel_min_off = 1.
   Apagar: update_option('uovel_off', 1) o desactivar. */
function uovel_min($h) {
    if (strlen($h) < 5000 || stripos($h, '</head>') === false) { return $h; }
    $f = array();
    $r = preg_replace_callback('~<script\b.*?</script>|(<style\b[^>]*>)(.*?)(</style>)~is', function ($m) use (&$f) {
        if (empty($m[1])) { return $m[0]; } /* lo que va dentro de un script no se toca */
        $c = preg_replace_callback('~@import\s+url\(\s*[\'"]?(https://fonts\.googleapis\.com/[^\'")]+)[\'"]?\s*\)\s*;~i', function ($x) use (&$f) { $f[$x[1]] = 1; return ''; }, $m[2]);
        if ($c === null) { return $m[0]; }
        if (strlen($c) > 600) { $d = preg_replace('~/\*(?!!).*?\*/~s', '', $c); $d = $d === null ? null : preg_replace('~\s+~', ' ', $d); if ($d !== null) { $c = trim($d); } }
        return $m[1] . $c . $m[3];
    }, $h);
    if ($r === null) { return $h; }
    if ($f) { $l = ''; foreach (array_keys($f) as $u) { $u = esc_url($u); $l .= '<link rel="stylesheet" href="' . $u . '" media="print" onload="this.media=\'all\'"><noscript><link rel="stylesheet" href="' . $u . '"></noscript>'; } $p = stripos($r, '</head>'); $r = substr($r, 0, $p) . $l . substr($r, $p); }
    return $r;
}
add_action('template_redirect', function () {
    if (get_option('uovel_off') || get_option('uovel_min_off') || is_admin() || is_feed() || is_robots() || is_user_logged_in() || !(is_singular() || is_archive())) { return; }
    ob_start('uovel_min');
}, 3);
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
