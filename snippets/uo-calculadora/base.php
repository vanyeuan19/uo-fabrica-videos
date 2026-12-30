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
function uopc_pie() {
    $f = array(); $h = current_time('Y-m-d'); foreach (uopc_promos() as $p) { if ($p['k'] !== 'info') { $f[] = array($p['d'][0], $p['d'][1], $p['g'] ?? $p['id']); } }
    $s = uopc_archivo(); if ($f && !get_option('uopb_boton_off')) { echo '<style id="uopb-fab-css">' . uopc_fab_css() . '</style><script id="uopb-fab">' . str_replace(array('__F__', '__S__'), array(wp_json_encode($f), wp_json_encode($s)), uopc_fab_js()) . '</script>'; }
    if (!empty($GLOBALS['uopc_pinta'])) { echo '<script defer id="uopc-js" src="' . esc_url($s) . '"></script>'; }
}
