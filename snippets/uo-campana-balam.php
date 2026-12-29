/**
 * UO-CAMPANA-BALAM v1.0 (29 dic 2026) · Campaña de Balam y los rugidos. Sergio (29 dic, 10:07): «Armas la campaña de Balam… para que la gente se motive a usarlo».
 * Nace APAGADA. Publicaciones en redes: opción uocb_ok=1 (y uocb_ini = primer día, AAAA-MM-DD). Banner de la portada: opción uocb_banner=1.
 * Vista previa del banner, solo administradores: /?verbalam=1. Las publica el 731 (ids 9701 a 9707, una al día). Textos: opción uocb_txt (repo assets/campana/balam/balam.json).
 */
if (!function_exists('uocb_plan')) {
function uocb_dir() { $u = wp_upload_dir(); return set_url_scheme($u['baseurl'], 'https') . '/uo-campana/balam/'; }
function uocb_plan($ver = false) {
    if (!$ver && get_option('uocb_ok') !== '1') { return array(); }
    $c = get_option('uocb_txt', array()); $i = (string) get_option('uocb_ini', ''); $o = array(); if (!is_array($c) || empty($c['dias']) || !preg_match('/^\d{4}-\d\d-\d\d$/', $i)) { return $o; }
    foreach ($c['dias'] as $n => $p) { $p['t'] = (new DateTime($i, new DateTimeZone('America/Cancun')))->modify('+' . (int) $n . ' days')->format('Y-m-d') . ' ' . $c['hora']; $p['historia'] = 1; $o[9701 + (int) $n] = $p; }
    return $o;
}
/* las imágenes y videos de la campaña, sin tocar la opción guardada */
add_filter('option_uocamp_media', function ($m) {
    if (!is_array($m) || get_option('uocb_ok') !== '1') { return $m; } $d = uocb_dir();
    for ($i = 1; $i <= 5; $i++) { $m['balam' . $i] = $d . 'balam' . $i . '.jpg'; $m['balam' . $i . 'h'] = $d . 'balam' . $i . 'h.jpg'; }
    foreach (array('a', 'b') as $v) { $m['f_balam_' . $v] = $d . 'f_balam_' . $v . '.mp4'; $m['f_balam_' . $v . 'h'] = $d . 'f_balam_' . $v . '-historia.jpg'; }
    return $m;
});
function uocb_banner($n) {
    $d = uocb_dir(); $b = $n ? array('/ofertas/', '¿Ruge o no?<br>Tú votas', 'Dinos qué ofertas te gustan y cuáles no.', 'Votar ofertas', 'front.webp', 205, -14, 4) : array('/?balam=', '¿Buscas algo? Pregúntale a Balam', 'Escríbele como hablas. Es gratis.', 'Preguntar', 'guino.webp', 172, 8, -14);
    return '<a class="bcb" style="color:#fff;background:radial-gradient(circle at 88% 60%,#2B6BFF 0,#1B3F9E 34%,#12234A 66%)" href="' . esc_url(home_url($b[0])) . '"><strong>' . $b[1] . '</strong><p>' . $b[2] . '</p><em style="background:#FFC72E;color:#12234A">' . $b[3] . '</em><img src="' . esc_url($d . $b[4]) . '" alt="" width="' . $b[5] . '" style="position:absolute;z-index:-1;height:auto;width:min(' . $b[5] . 'px,' . ($n ? 48 : 42) . 'cqw);right:' . $b[6] . 'px;bottom:' . $b[7] . 'px"></a>';
}
add_action('template_redirect', function () {
    $v = isset($_GET['verbalam']) && current_user_can('manage_options'); if (!$v && get_option('uocb_banner') !== '1') { return; }
    if (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) !== '/' || strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) !== 'ultraofertas.mx') { return; }
    if ($v) { nocache_headers(); }
    ob_start(function ($h) use ($v) { $m = 'aria-label="Lo más destacado">'; $i = strpos($h, $m); if ($i === false || strpos($h, 'class="bcb"') !== false) { return $h; } $i += strlen($m); $n = (int) wp_date('z') % 2; return substr($h, 0, $i) . uocb_banner($n) . ($v ? uocb_banner(1 - $n) : '') . substr($h, $i); });
}, -9997); /* antes que la portada (837), que termina en su propio gancho */
}
