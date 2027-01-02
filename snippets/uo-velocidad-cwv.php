/* UO-VELOCIDAD · Celular: LCP y CLS v1 (24 dic 2026, pedido de Sergio: «la velocidad en celular también arréglalo»).
   Search Console: 213 URL con LCP > 2.5 s y 131 con CLS > 0.1. Medido en vivo: la foto de la ficha cambia de alto tres
   veces (0.27 de CLS) y la ficha carga React completo sólo por el Turnstile de la tienda.
   v2 (28 dic): la letra Poppins se pedía con @import dentro de los estilos y frenaba el primer pintado; ahora llega aparte, sin frenar.
   Los estilos escritos dentro de la página salen sin comentarios ni espacios de sobra. Sólo eso: uovel_min_off = 1.
   v3 (2 ene 2027, SEO diario): Search Console ya sólo marca LCP en celular (220 URL entre 2.5 y 4 s). La foto principal se encontraba hasta
   la mitad del código (250 KB después del inicio): ahora se anuncia en la cabecera, y las dos primeras fotos de las categorías dejan de
   esperar. De paso, la foto principal de cada ficha lleva el nombre del producto como texto alternativo (salía vacío en todas).
   Sólo eso: uovel_lcp_off = 1.
   Apagar: update_option('uovel_off', 1) o desactivar. */
function uovel_lcp($h, $ti) {
    $z = $h;
    if ($ti !== '') { $h = preg_replace_callback('~<img\b[^>]*\slazydisable="1"[^>]*>~', function ($m) use ($ti) { return preg_replace_callback('~\salt=(?:""|\'\')~', function () use ($ti) { return ' alt="' . $ti . '"'; }, $m[0], 1); }, $h) ?? $z; }
    else { $p = strpos($h, '<div class="up">'); if ($p !== false) { $i = 0; $x = preg_replace_callback('~<img loading="lazy"(?=[^>]*\swidth="120")~', function ($m) use (&$i) { $i++; return $i === 1 ? '<img loading="eager" fetchpriority="high"' : '<img loading="eager"'; }, substr($h, $p), 2); if ($x !== null) { $h = substr($h, 0, $p) . $x; } } }
    if (strpos($h, 'id="uovel-pre"') !== false || !preg_match('~(?:<picture[^>]*>\s*(<source\b[^>]*>)\s*)?(<img\b[^>]*\sfetchpriority="high"[^>]*>)~', $h, $m, PREG_OFFSET_CAPTURE)) { return $h; }
    $a = function ($t, $k) { return preg_match('~\s' . $k . '="([^"]*)"~', $t, $y) ? $y[1] : ''; };
    $g = $m[2][0]; $so = (string) ($m[1][0] ?? ''); $l = '<link id="uovel-pre" rel="preload" as="image" fetchpriority="high"'; $sz = $a($g, 'sizes');
    if ($so !== '') { $ss = $a($so, 'srcset'); if (strpos($so, 'type="image/webp"') === false || $ss === '') { return $h; } $sz = $a($so, 'sizes') ?: $sz; $l .= ' type="image/webp" imagesrcset="' . $ss . '"' . ($sz !== '' ? ' imagesizes="' . $sz . '"' : ''); }
    else { $u = $a($g, 'src'); if (strpos($u, 'https://ultraofertas.mx/') !== 0) { return $h; } $ss = $a($g, 'srcset'); $l .= ' href="' . $u . '"' . ($ss !== '' ? ' imagesrcset="' . $ss . '"' . ($sz !== '' ? ' imagesizes="' . $sz . '"' : '') : ''); }
    $r = preg_replace_callback('~<meta name="viewport"[^>]*>~', function ($y) use ($l) { return $y[0] . $l . '>'; }, substr($h, 0, 20000), 1);
    return $r === null ? $h : $r . substr($h, 20000);
}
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
    $ti = is_singular('post') ? esc_attr(trim(html_entity_decode(wp_strip_all_tags(get_the_title(get_queried_object_id())), ENT_QUOTES, 'UTF-8'))) : ''; $lc = !get_option('uovel_lcp_off');
    ob_start(function ($h) use ($ti, $lc) { $h = uovel_min($h); return $lc && strlen($h) > 5000 && stripos($h, '</head>') !== false ? uovel_lcp($h, $ti) : $h; });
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
