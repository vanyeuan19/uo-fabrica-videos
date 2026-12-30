/**
 * UO-CALCULADORA v2.0 (30 dic 2026) · Calculadora de promos bancarias, rediseñada por completo.
 * Sergio, 01:53: «que me la rediseñes por completo y que la hagas más dinámica, más bonita… que la mejores en todos los aspectos… Tanto desde el botón flotante hasta la ventana».
 * - Usa los datos y funciones del 424 (uopb_promos, uopb_bancos, uopb_tiendas, uopb_precio, uopb_ir). Las promos las verifica la tarea de los lunes y jueves (areas/eventos/promos-bancarias.json).
 * - El 424 cede el botón, la ventana, el cuadro de las ofertas y el código corto cuando uopc_on() es verdadero.
 * - Todo el código viaja en un archivo de uploads/uo-calculadora/ que solo se descarga al abrirla. Se rehace solo si cambian las promos o el código.
 * - No guarda ni manda nada de la persona: sus tarjetas (solo el nombre del banco) quedan en su aparato.
 * Volver a la anterior: uopc_off=1. Doc: areas/monitor/calculadora-promos-bancarias.md
 * NO EDITAR A MANO: se arma con snippets/uo-calculadora/armar.py
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uopc_on')) {
function uopc_on() { return !get_option('uopc_off') && !get_option('uopb_off') && function_exists('uopb_promos'); }
/* las notas llegan sin acentos: se ponen solo en palabras seguras */
function uopc_acentos($t) {
    static $a = null; if ($a === null) { $a = array(); foreach (array('linea' => 'línea', 'cupon' => 'cupón', 'maximo' => 'máximo', 'minimo' => 'mínimo', 'credito' => 'crédito', 'debito' => 'débito', 'bonificacion' => 'bonificación', 'devolucion' => 'devolución', 'promocion' => 'promoción', 'aprobacion' => 'aprobación', 'recoleccion' => 'recolección', 'exhibicion' => 'exhibición', 'terminos' => 'términos', 'fisica' => 'física', 'basica' => 'básica', 'codigo' => 'código', 'codigos' => 'códigos', 'articulo' => 'artículo', 'dias' => 'días', 'tambien' => 'también', 'envio' => 'envío', 'numero' => 'número', 'unica' => 'única', 'activala' => 'actívala') as $k => $v) { $a['~(?<![\p{L}/.])' . $k . '(?![\p{L}/])~u'] = $v; $a['~(?<![\p{L}/.])' . ucfirst($k) . '(?![\p{L}/])~u'] = mb_strtoupper(mb_substr($v, 0, 1)) . mb_substr($v, 1); } $a['~\ba mas tardar\b~u'] = 'a más tardar'; $a['~\bo mas (MSI|meses)~u'] = 'o más $1'; }
    $r = preg_replace(array_keys($a), array_values($a), (string) $t); return is_string($r) ? $r : (string) $t;
}
/* solo lo que no ha vencido y tiene fuente */
function uopc_promos() {
    static $r = null; if ($r !== null) { return $r; } $r = array(); $h = current_time('Y-m-d');
    foreach ((array) uopb_promos() as $p) { if (empty($p['fuente']) || empty($p['d'][1]) || $p['d'][1] < $h) { continue; } $p['n'] = uopc_acentos($p['n'] ?? ''); $r[] = $p; }
    return $r;
}
function uopc_config() {
    $t = array(); foreach (uopb_tiendas() as $id => $v) { $t[$id] = array('n' => $v[0], 'd' => $v[1]); }
    $rev = ''; if (function_exists('uoag_doc')) { try { $d = uoag_doc('areas/eventos/promos-bancarias.json'); $rev = substr((string) ($d['actualizado'] ?? ''), 0, 10); } catch (Throwable $e) { $rev = ''; } }
    return array('promos' => uopc_promos(), 'bancos' => uopb_bancos(), 'tiendas' => $t, 'ir' => home_url('/?uopb_ir='), 'ajax' => admin_url('admin-ajax.php'), 'amx' => UOPB_TAG_MX, 'aus' => UOPB_TAG_US,
        'img' => content_url('/uploads/balam/b-cara.webp'), 'comp' => home_url('/ofertas/#promos-bancarias'), 'rev' => preg_match('~^\d{4}-\d\d-\d\d$~', $rev) ? $rev : '', 'css' => uopc_css());
}
/* dirección del archivo; lo escribe si algo cambió */
function uopc_archivo() {
    static $u = null; if ($u !== null) { return $u; }
    $h = substr(md5(wp_json_encode(array(uopc_promos(), uopb_bancos(), uopb_tiendas())) . UOPC_VER), 0, 12); $up = wp_get_upload_dir(); $d = $up['basedir'] . '/uo-calculadora'; $f = $d . '/c-' . $h . '.js';
    if (!is_file($f)) {
        wp_mkdir_p($d); $c = 'window.UOPC=' . wp_json_encode(uopc_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n" . uopc_js(); $x = $f . '.' . wp_rand() . '.tmp';
        if (file_put_contents($x, $c) !== strlen($c) || !rename($x, $f)) { @unlink($x); return $u = add_query_arg(array('action' => 'uopb_js', 'v' => $h), admin_url('admin-ajax.php')); }
        foreach ((array) glob($d . '/c-*.js') as $o) { if ($o !== $f && filemtime($o) < time() - 20 * DAY_IN_SECONDS) { @unlink($o); } } /* solo versiones viejas de este mismo archivo */
    }
    return $u = set_url_scheme($up['baseurl'], 'https') . '/uo-calculadora/c-' . $h . '.js';
}
/* cuadro en la oferta: solo si hay una promo propia de esa tienda que alcance con ese precio */
function uopc_cuadro($d) {
    $h = current_time('Y-m-d'); $ok = false; foreach (uopc_promos() as $p) { if ($p['k'] !== 'info' && in_array($d['tienda'], (array) $p['t'], true) && $p['d'][0] <= $h && $d['precio'] >= (float) ($p['min'] ?? 0)) { $ok = true; break; } }
    if (!$ok) { return ''; } $GLOBALS['uopc_pinta'] = true;
    return '<div class="uopc-t" data-precio="' . esc_attr($d['precio']) . '" data-tienda="' . esc_attr($d['tienda']) . '" data-url="' . esc_attr($d['url']) . '"></div>';
}
function uopc_corto($tienda) { $GLOBALS['uopc_pinta'] = true; return '<div id="calculadora" class="uopc-aqui" data-tienda="' . esc_attr($tienda) . '" style="margin:18px 0"></div><noscript>Activa JavaScript para usar la calculadora.</noscript>'; }
/* ---------- botón flotante: solo en eventos grandes ----------
 * Sergio, 30 dic 02:29: «esto del botón flotante solo lo pondría en eventos grandes, como Hot Sale… pero sin que tape a Balam».
 * Fechas del calendario del 513 (uoev_catalogo y las confirmadas por la tarea). Una fecha estimada NO lo enciende: espera a que se confirme.
 * Interruptor: Herramientas > Calculadora bancaria (opción uopc_boton: auto | siempre | nunca). Ver otro día (solo administradores): ?uopc_dia=2027-11-26 */
function uopc_grandes() { return (array) apply_filters('uopc_grandes', array('hot-sale', 'el-buen-fin', 'black-friday', 'cyber-monday', 'amazon-prime-day', 'hot-fashion')); }
function uopc_modo() { $m = (string) get_option('uopc_boton', 'auto'); return get_option('uopb_boton_off') || $m === 'nunca' ? 'nunca' : ($m === 'siempre' ? 'siempre' : 'auto'); }
function uopc_sim() { $q = isset($_GET['uopc_dia']) ? (string) wp_unslash($_GET['uopc_dia']) : ''; return $q !== '' && preg_match('~^\d{4}-\d\d-\d\d$~', $q) && did_action('init') && current_user_can('manage_options') ? $q : ''; }
function uopc_eventos($hoy) {
    $o = array(); if (!function_exists('uoev_proxima') || !function_exists('uoev_catalogo') || (function_exists('uoev_off') && uoev_off())) { return $o; } $cat = uoev_catalogo();
    foreach (uopc_grandes() as $s) { if (empty($cat[$s])) { continue; } $f = uoev_proxima($s, $hoy, $cat); if ($f) { $o[$s] = array($f[0], $f[1], (string) ($cat[$s]['c'] ?? $cat[$s]['n']), (string) $f[2]); } }
    /* Black Friday y Cyber Monday van seguidos: el fin de semana de en medio también cuenta */
    $bf = $o['black-friday'] ?? null; $cm = $o['cyber-monday'] ?? null; if ($bf && $cm && $cm[0] > $bf[1] && uoev_dif($bf[1], $cm[0]) <= 3) { $o['black-friday'][1] = uoev_mas($cm[0], -1); }
    elseif ($cm && $hoy < $cm[0] && uoev_dif($hoy, $cm[0]) <= 2) { $o['cyber-monday'][0] = $hoy; }
    uasort($o, function ($a, $b) { return strcmp($a[0], $b[0]); }); return $o;
}
function uopc_script($promos) {
    $z = uopc_sim(); $h = $z ?: current_time('Y-m-d'); $m = uopc_modo(); $E = array(); foreach (uopc_eventos($h) as $x) { if ($x[3] !== 'estimada') { $E[] = array($x[0], $x[1], $x[2]); } }
    $ya = $m === 'siempre'; if ($m === 'auto') { foreach ($E as $x) { if (uoev_mas($h, 1) >= $x[0] && $h <= $x[1]) { $ya = true; } } }
    return ($ya ? '<style id="uopb-fab-css">' . uopc_fab_css() . '</style>' : '') . '<script id="uopb-fab">' . str_replace(array('__F__', '__S__', '__B__', '__E__', '__Z__'), array(wp_json_encode($promos), wp_json_encode(uopc_archivo()), wp_json_encode($ya ? $m : 'nunca'), wp_json_encode($ya ? $E : array()), wp_json_encode($z)), uopc_fab_js()) . '</script>';
}
function uopc_lista() { $f = array(); foreach (uopc_promos() as $p) { if ($p['k'] !== 'info') { $f[] = array($p['d'][0], $p['d'][1], $p['g'] ?? $p['id']); } } return $f; }
/* la portada tiene plantilla propia. Sergio, 30 dic 02:26: «quiero que desde la portada puedan calcular» */
function uopc_abridor() { return uopc_on() ? uopc_script(uopc_lista()) : ''; }
/* «Calcula tu ahorro» junto al precio de cada oferta */
function uopc_liga($id) {
    if (!uopc_on() || get_option('uopc_liga_off')) { return ''; } $d = uopb_datos_post($id); if ($d['precio'] < 100) { return ''; }
    return '<style>body.dtn .uo-offer a.uopc-l{order:4;align-self:flex-start;display:inline-flex;align-items:center;gap:8px;min-height:44px;margin:8px 0 2px!important;padding:0 16px 0 13px!important;border-radius:22px;background:#E9EEFB!important;font-size:14.5px;line-height:1.2;font-weight:600;color:#1F3F91!important;text-decoration:none!important}body.dtn .uo-offer a.uopc-l:hover{background:#DDE6FA!important}.uopc-l:focus-visible{outline:3px solid #2A56C6!important;outline-offset:2px}.uopc-l svg{width:21px;height:21px;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}@media(max-width:940px){body.dtn .uo-offer a.uopc-l{align-self:center}}</style><a class="uopc-l" href="' . esc_url(home_url('/ofertas/#promos-bancarias')) . '" data-precio="' . esc_attr($d['precio']) . '" data-tienda="' . esc_attr($d['tienda']) . '" data-url="' . esc_attr($d['url']) . '" aria-label="Calcula tu ahorro con tu tarjeta"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5.500" width="18" height="13" rx="3"/><path d="M3 9.700h18M9.700 15.700l4-3M10 13v.01M13.500 15.500v.01"/></svg>Calcula tu ahorro</a>';
}
add_action('admin_menu', function () { add_management_page('Calculadora bancaria', 'Calculadora bancaria', 'manage_options', 'uopc', 'uopc_pantalla'); });
function uopc_pantalla() {
    if (!current_user_can('manage_options')) { return; } $L = array('auto' => 'Automático: solo en eventos grandes', 'siempre' => 'Siempre', 'nunca' => 'Nunca');
    if (isset($_POST['uopc_boton'], $L[$_POST['uopc_boton']]) && check_admin_referer('uopc')) { update_option('uopc_boton', sanitize_key($_POST['uopc_boton'])); echo '<div class="notice notice-success"><p>Guardado. Los visitantes lo ven en un rato, cuando se renuevan las páginas guardadas.</p></div>'; }
    $m = uopc_modo(); echo '<div class="wrap"><h1>Calculadora de promos bancarias</h1><h2>Botón flotante</h2><form method="post">'; wp_nonce_field('uopc'); foreach ($L as $k => $t) { echo '<p><label><input type="radio" name="uopc_boton" value="' . $k . '"' . checked($m, $k, false) . '> ' . esc_html($t) . '</label></p>'; } submit_button('Guardar'); echo '</form><h2>Próximos eventos grandes</h2><table class="widefat striped" style="max-width:720px"><tr><th>Evento</th><th>Del</th><th>Al</th><th>Botón</th></tr>';
    foreach (uopc_eventos(current_time('Y-m-d')) as $x) { echo '<tr><td>' . esc_html($x[2]) . '</td><td>' . esc_html($x[0]) . '</td><td>' . esc_html($x[1]) . '</td><td>' . ($x[3] === 'estimada' ? 'Fecha aproximada: se enciende cuando se confirme' : 'Se enciende solo') . '</td></tr>'; }
    echo '</table><p>En la portada, en cada oferta y en la guía de promos la calculadora está siempre, aunque el botón flotante esté apagado.</p></div>';
}
function uopc_pie() {
    echo uopc_script(uopc_lista()); $s = uopc_archivo();
    if (!empty($GLOBALS['uopc_pinta'])) { echo '<script defer id="uopc-js" src="' . esc_url($s) . '"></script>'; }
}
