/**
 * UO-TEXTOS-PREMIOS v1.0 (27 dic 2026) · Corrige lo que prometían /cashback/, /comunidad/ y /tarjetas-de-regalo-ultraofertas/ sin ser cierto o contra las reglas de Amazon y Mercado Libre
 * No edita el plugin uo-recompensas: cambia el texto al mostrarlo. Los clics dejan de contar para las tarjetas (snippet 23). Apagar: uotp_off=1
 */
if (!function_exists('uotp_cambia')) {
function uotp_cambia($h, $q) { foreach ($q as $a => $b) { $h = $a[0] === '~' ? preg_replace($a, $b, $h) : str_replace($a, $b, $h); } return (string) $h; }
add_filter('do_shortcode_tag', function ($h, $tag) {
    if (get_option('uotp_off') || !is_string($h)) { return $h; }
    if ($tag === 'uorec_landing_cashback') { return uotp_cambia($h, array(
        'por tus compras en Amazon, Shein, AliExpress, Coppel, Walmart y decenas de tiendas más. Gratis, fácil y sin cupones raros.' => 'por tus compras en Shein, AliExpress, Coppel, Walmart y decenas de tiendas más. No incluye Amazon ni Mercado Libre.',
        '<div><b>Hasta 5.4%</b><small>de tu compra de regreso</small></div>' => '<div><b>Por tienda</b><small>cada una muestra su porcentaje</small></div>',
        'Y mientras compras también ganas <strong>puntos de participación</strong>: sube en el ranking de la comunidad' => 'Aparte, por participar en la comunidad ganas <strong>puntos de nivel</strong>, que no dependen de comprar: sube de nivel',
        '~<br>\s*<strong>Recuerda que también hay[^<]*</strong>~u' => '', 'y la mayor parte te la regresamos a ti' => 'y una parte te la regresamos a ti')); }
    if ($tag === 'uorec_landing_comunidad') { return uotp_cambia($h, array(
        '~<section class="uo-full uo-vipsec">.*?</section>~su' => '', '~<span class="uo-vip">.*?</span>~su' => '',
        '~<section class="uo-full uo-secc uo-crema">\s*<div class="uo-wrap">\s*<h2>Y hay tarjetas de regalo circulando.*?</section>~su' => '',
        '~<div class="uo-paso"><div class="uo-num">🔎</div>.*?</p></div>~su' => '', '~<div class="uo-paso"><div class="uo-num">💸</div>.*?</p></div>~su' => '',
        '~<details><summary>¿Cuándo son los sorteos VIP\?.*?</details>~su' => '', '~<details><summary>¿Qué son las tarjetas que circulan.*?</details>~su' => '',
        'Participa. Sube de nivel.<br>Gana premios reales.' => 'Participa. Sube de nivel.<br>Ayuda a otros a ahorrar.', 'Puntos, niveles, insignias mayas, sorteos VIP y tarjetas de regalo circulando por el sitio.' => 'Puntos, niveles e insignias mayas, gratis y sin comprar nada.',
        '<span>✔ Sorteos para los niveles altos</span>' => '<span>✔ Gratis, sin comprar</span>', '<div><b>Sorteos VIP</b><small>para los 3 niveles más altos</small></div>' => '<div><b>+5 pts</b><small>por tu visita de cada día</small></div>', '<div><b>$100–$500</b><small>en tarjetas circulando al azar</small></div>' => '<div><b>+50 pts</b><small>por cada oferta tuya aprobada</small></div>',
        'definen tu nivel, insignias y acceso a sorteos.' => 'definen tu nivel y tus insignias.', ' y los niveles altos entran a sorteos con premios físicos' => '', 'explora ofertas (+1 por página), ' => '', '<a class="uo-btn uo-btn-ghost" href="#uo-niveles">Ver los niveles</a>' => '<a class="uo-btn uo-btn-ghost" href="' . esc_url(home_url(get_option('uopt_publico') === '1' ? '/gana-puntos/' : '/comunidad/#uo-niveles')) . '">Cómo ganar puntos</a>')); }
    if ($tag === 'uorec_landing_tarjetas') { return uotp_cambia($h, array(
        'Hay tarjetas de regalo<br>escondidas en el sitio.' => 'Tarjetas de regalo<br>para la comunidad.',
        '~<p class="uo-sub">Sorteamos tarjetas de.*?</p>~su' => '<p class="uo-sub"><strong>Por ahora no hay tarjetas activas.</strong> Cuando haya una, lo anunciaremos aquí con sus reglas.</p>',
        '~<div class="uo-chip"><span class="uo-ico">🖱️</span>.*?</div>\s*<div class="uo-flecha">→</div>~su' => '', 'Regístrate, navega, haz clic y comenta' => 'Regístrate, visita el sitio y comenta', 'más interactúes y más comentes' => 'más comentes', '~ con niveles, insignias mayas y sorteos VIP[^<]*~u' => ' con niveles e insignias mayas.')); }
    return $h;
}, 30, 2);
/* ningún premio por clics: el contador de clics vale 0 para el cálculo */
add_filter('get_user_metadata', function ($v, $id, $k) { return $k === 'uo_gc_clicks' && !get_option('uotp_off') && (!is_admin() || wp_doing_ajax()) ? array(0) : $v; }, 20, 3);
add_filter('update_user_metadata', function ($v, $id, $k) { return $k === 'uo_gc_clicks' && !get_option('uotp_off') ? true : $v; }, 20, 3); /* se conserva lo guardado */
}
