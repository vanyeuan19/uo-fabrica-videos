/**
 * UO-CAMPANA-BALAM v1.2 (29 dic 2026) · Campañas de las funciones nuevas: balam (con los rugidos), botones, comentarios, discusiones, opiniones e icono (iPhone, 29 dic 11:08).
 * Sergio (29 dic, 10:07 y 10:14): «Armas la campaña de Balam…» y «cada cosa que estamos armando, quiero que se le haga una campaña».
 * TODO NACE APAGADO. Publicaciones en redes: opción uocb_on = lista de claves aprobadas, p. ej. array('balam'). Banner de la portada: opción uocb_ban = lista de claves (sale uno al día).
 * Vista previa de los banners, solo administradores: /?verbalam=1. Las publica el 731, una al día, ids 9701 a 9799. Textos y fechas: opción uocb_txt (repo assets/campana/balam/campanas.json).
 */
if (!function_exists('uocb_plan')) {
function uocb_dir() { $u = wp_upload_dir(); return set_url_scheme($u['baseurl'], 'https') . '/uo-campana/balam/'; }
function uocb_ya($op) { return array_values(array_filter((array) get_option($op, array()), 'is_string')); }
function uocb_plan() {
    $on = uocb_ya('uocb_on'); $o = array(); if (!$on) { return $o; }
    foreach ((array) get_option('uocb_txt', array()) as $k => $c) { if (!in_array($k, $on, true) || empty($c['dias']) || !preg_match('/^\d{4}-\d\d-\d\d$/', (string) $c['ini'])) { continue; }
        foreach ($c['dias'] as $n => $p) { $p['t'] = (new DateTime($c['ini'], new DateTimeZone('America/Cancun')))->modify('+' . (int) $n . ' days')->format('Y-m-d') . ' ' . $c['hora']; $p['historia'] = 1; $o[(int) $c['id'] + (int) $n] = $p; } }
    return $o;
}
/* las imágenes y videos de las campañas, sin tocar la opción guardada */
add_filter('option_uocamp_media', function ($m) {
    if (!is_array($m) || !uocb_ya('uocb_on')) { return $m; } $d = uocb_dir();
    foreach ((array) get_option('uocb_txt', array()) as $c) { foreach ((array) ($c['dias'] ?? array()) as $p) { $x = (string) $p['media']; if (preg_match('/^s\d+$/', $x) && !empty($m[$x])) { $y = preg_replace('/h$/', '', (string) ($p['story'] ?? '')); if ($y !== '' && $y !== $x) { $m[$y . 'h'] = $d . $y . 'h.jpg'; } } elseif (strpos($x, 'f_') === 0) { $m[$x] = $d . $x . '.mp4'; $m[$x . 'h'] = $d . $x . '-historia.jpg'; } else { $m[$x] = $d . $x . '.jpg'; $m[$x . 'h'] = $d . $x . 'h.jpg'; } } }
    return $m;
});
function uocb_banners($ks) {
    $g = array('guino.webp', 172, 42, 8, -14); $f = array('front.webp', 205, 48, -14, 4); $az = '#2B6BFF 0,#1B3F9E 34%,#12234A 66%'; $o = array(); $t = (array) get_option('uocb_txt', array());
    $co = array('botones' => array('#FF7A4D 0,#C4320B 40%,#8F1F04 72%', $g), 'comentarios' => array('#8E6BFF 0,#4A2AA8 38%,#2A1568 70%', $g), 'discusiones' => array('#2BB3C0 0,#0B6E7A 40%,#06434B 72%', $f), 'opiniones' => array('#5B7BD8 0,#24428F 38%,#12234A 70%', $g), 'icono' => array('#F0569B 0,#B4185F 40%,#7A0C3D 72%', $g), 'gratis' => array('#2FC08B 0,#0B6B4F 40%,#063F2F 72%', $f));
    foreach ($ks as $k) { if ($k === 'balam') { $o[] = array('/?balam=', '¿Buscas algo? Pregúntale a Balam', 'Escríbele como hablas. Es gratis.', 'Preguntar', $az, $g); $o[] = array('/ofertas/', '¿Ruge o no?<br>Tú votas', 'Dinos qué ofertas te gustan y cuáles no.', 'Votar ofertas', $az, $f); }
        elseif (!empty($t[$k]['ban']) && isset($co[$k])) { $b = $t[$k]['ban']; $o[] = array($b[0], esc_html($b[1]), esc_html($b[2]), esc_html($b[3]), $co[$k][0], $co[$k][1]); } }
    return array_map(function ($b) { $i = $b[5]; return '<a class="bcb" style="color:#fff;background:radial-gradient(circle at 88% 60%,' . $b[4] . ')" href="' . esc_url(home_url($b[0])) . '"><strong>' . $b[1] . '</strong><p>' . $b[2] . '</p><em style="background:#FFC72E;color:#12234A">' . $b[3] . '</em><img src="' . esc_url(uocb_dir() . $i[0]) . '" alt="" width="' . $i[1] . '" style="position:absolute;z-index:-1;height:auto;width:min(' . $i[1] . 'px,' . $i[2] . 'cqw);right:' . $i[3] . 'px;bottom:' . $i[4] . 'px"></a>'; }, $o);
}
add_action('template_redirect', function () {
    $v = isset($_GET['verbalam']) && current_user_can('manage_options'); $ks = $v ? array('balam', 'botones', 'comentarios', 'discusiones', 'opiniones', 'icono', 'gratis') : array_values(array_filter(uocb_ya('uocb_ban'), function ($k) { $c = get_option('uocb_txt', array())[$k] ?? null; if (!$c) { return false; } $h = wp_date('Y-m-d', null, new DateTimeZone('America/Cancun')); return $h >= $c['ini'] && $h <= date('Y-m-d', strtotime($c['ini']) + ((int) max(array_keys($c['dias'])) + 3) * 86400); })); /* el banner sale solo en las fechas de su campaña */ if (!$ks) { return; }
    if (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) !== '/' || strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) !== 'ultraofertas.mx') { return; }
    if ($v) { nocache_headers(); }
    ob_start(function ($h) use ($v, $ks) { $m = 'aria-label="Lo más destacado">'; $i = strpos($h, $m); $ic = in_array('icono', $ks, true); $b = uocb_banners(array_values(array_diff($ks, array('icono')))); $x = $ic ? str_replace('class="bcb"', 'class="bcb" id="bcb-ic"', implode('', uocb_banners(array('icono')))) : ''; /* el de iPhone va aparte: solo se queda en iPhone o iPad que todavía no la abrió desde el icono */
        if ($x !== '' && !$v) { $x .= '<script data-no-optimize="1" data-cfasync="false">(function(){var e=document.getElementById("bcb-ic"),n=navigator,i=/iPhone|iPad|iPod/.test(n.userAgent)||(n.platform==="MacIntel"&&n.maxTouchPoints>1),y=n.standalone===true;try{y=y||localStorage.getItem("uoic_ok")}catch(z){}if(e&&(!i||y))e.remove();document.currentScript.remove()})()</script>'; }
        if ($i === false || (!$b && $x === '') || strpos($h, 'class="bcb"') !== false) { return $h; } $i += strlen($m); return substr($h, 0, $i) . ($v ? implode('', $b) . $x : ($b ? $b[(int) wp_date('z') % count($b)] : '') . $x) . substr($h, $i); });
}, -9997); /* antes que la portada (837), que termina en su propio gancho */
}
