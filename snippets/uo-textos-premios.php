/**
 * UO-TEXTOS-PREMIOS v1.1 (27 dic 2026) · /cashback/ ya no promete Amazon ni Mercado Libre; /comunidad/ ya no promete un punto por página
 * No edita el plugin uo-recompensas: cambia el texto al mostrarlo. Apagar: uotp_off=1
 */
if (!function_exists('uotp_cambia')) {
function uotp_cambia($h, $q) { foreach ($q as $a => $b) { $h = $a[0] === '~' ? preg_replace($a, $b, $h) : str_replace($a, $b, $h); } return (string) $h; }
/* estado real de las tarjetas (snippet 23): si hay una circulando y cuántas se han entregado, sin nombres */
function uotp_estado() {
    global $wpdb; $r = get_transient('uotp_est'); if (!is_array($r)) { $t = $wpdb->prefix . 'uo_giftcards'; $er = $wpdb->suppress_errors(true);
        $r = array('v' => array_map('floatval', (array) $wpdb->get_col("SELECT amount FROM $t WHERE status='pending' AND test_mode=0")), 'n' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $t WHERE status='claimed' AND test_mode=0"), 's' => (float) $wpdb->get_var("SELECT SUM(amount) FROM $t WHERE status='claimed' AND test_mode=0"), 'u' => (string) $wpdb->get_var("SELECT MAX(claimed_at) FROM $t WHERE status='claimed' AND test_mode=0"));
        $wpdb->suppress_errors($er); set_transient('uotp_est', $r, 5 * MINUTE_IN_SECONDS); }
    $n = count($r['v']); $x = $n ? '<strong>' . ($n === 1 ? 'Hay una tarjeta de $' . number_format($r['v'][0]) . ' circulando ahora.' : 'Hay ' . $n . ' tarjetas circulando ahora.') . '</strong> Entra con tu cuenta y navega con normalidad.' : '<strong>Ahora no hay tarjetas circulando.</strong> Vuelve pronto: aquí verás cuando salga la próxima.';
    if ($r['n']) { $x .= '<br><small>Entregadas hasta hoy: ' . $r['n'] . ', por $' . number_format($r['s']) . ' en total. La última, el ' . esc_html(wp_date('j \\d\\e F', strtotime($r['u'] . ' UTC'))) . '.</small>'; }
    return '<div style="max-width:760px;margin:26px auto;padding:18px 22px;border-radius:20px;background:' . ($n ? '#E6F6EC' : '#F1F4FA') . ';color:#12234A;font-size:17px;line-height:1.45;text-align:center">' . $x . '</div>';
}
add_filter('do_shortcode_tag', function ($h, $tag) {
    if (get_option('uotp_off') || !is_string($h)) { return $h; }
    if ($tag === 'uorec_landing_cashback') { return uotp_cambia($h, array(
        'por tus compras en Amazon, Shein, AliExpress, Coppel, Walmart y decenas de tiendas más. Gratis, fácil y sin cupones raros.' => 'por tus compras en Shein, AliExpress, Coppel, Walmart y decenas de tiendas más. No incluye Amazon ni Mercado Libre.',
        '<div><b>Hasta 5.4%</b><small>de tu compra de regreso</small></div>' => '<div><b>Por tienda</b><small>cada una muestra su porcentaje</small></div>',
        'Y mientras compras también ganas <strong>puntos de participación</strong>: sube en el ranking de la comunidad' => 'Aparte, por participar en la comunidad ganas <strong>puntos de nivel</strong>, que no dependen de comprar: sube de nivel',
        '~<br>\s*<strong>Recuerda que también hay[^<]*</strong>~u' => '', 'y la mayor parte te la regresamos a ti' => 'y una parte te la regresamos a ti')); }
    /* 27 dic 16:45, Sergio: sorteos y tarjetas son su sistema, no se cambian. Aquí solo se quita el punto por página, que no existe. */
    if ($tag === 'uorec_landing_comunidad') { return uotp_cambia($h, array('~<div class="uo-paso"><div class="uo-num">🔎</div>.*?</p></div>~su' => '', 'explora ofertas (+1 por página), ' => '')); }
    if ($tag === 'uorec_landing_tarjetas') { return preg_replace('~(<section class="uo-full uo-stats">)~', str_replace('$', '\\$', uotp_estado()) . '$1', $h, 1); }
    return $h;
}, 30, 2);
}
