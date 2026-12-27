/**
 * UO-TEXTOS-PREMIOS v1.1 (27 dic 2026) · /cashback/ ya no promete Amazon ni Mercado Libre; /comunidad/ ya no promete un punto por página
 * No edita el plugin uo-recompensas: cambia el texto al mostrarlo. Apagar: uotp_off=1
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
    /* 27 dic 16:45, Sergio: sorteos y tarjetas son su sistema, no se cambian. Aquí solo se quita el punto por página, que no existe. */
    if ($tag === 'uorec_landing_comunidad') { return uotp_cambia($h, array('~<div class="uo-paso"><div class="uo-num">🔎</div>.*?</p></div>~su' => '', 'explora ofertas (+1 por página), ' => '')); }
    return $h;
}, 30, 2);
}
