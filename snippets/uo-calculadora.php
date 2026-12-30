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
 * Interruptor: Herramientas > Calculadora bancaria (opción uopc_boton: auto | siempre | nunca). Ver otro día (solo administradores): ?calc_dia=2027-11-26 */
function uopc_grandes() { return (array) apply_filters('uopc_grandes', array('hot-sale', 'el-buen-fin', 'black-friday', 'cyber-monday', 'amazon-prime-day', 'hot-fashion')); }
function uopc_modo() { $m = (string) get_option('uopc_boton', 'auto'); return get_option('uopb_boton_off') || $m === 'nunca' ? 'nunca' : ($m === 'siempre' ? 'siempre' : 'auto'); }
function uopc_sim() { $q = isset($_GET['calc_dia']) ? (string) wp_unslash($_GET['calc_dia']) : ''; return $q !== '' && preg_match('~^\d{4}-\d\d-\d\d$~', $q) && did_action('init') && current_user_can('manage_options') ? $q : ''; }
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
if (!defined('UOPC_VER')) { define('UOPC_VER', 'a35ecccadf'); }
function uopc_css() { return <<<'UOPCFIN'
:host{all:initial;display:block}.c,.c *{box-sizing:border-box}.c{--t:#12234A;--g:#5C6883;--l:#E6E9F1;--f:#F4F5F9;--y:#FFC72E;--r:#CF3A12;--a:#2A56C6;--v:#0B7A5B;font:16px/1.4 -apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",Roboto,sans-serif;color:var(--t);-webkit-font-smoothing:antialiased;text-align:left}.c [hidden]{display:none!important}:where(.c) :where(button,input,select){font:inherit;color:inherit;margin:0}:where(.c) :where(button){border:0;background:none;padding:0;cursor:pointer;text-align:left}.c :is(a,button,input,select,summary):focus-visible{outline:3px solid var(--a);outline-offset:2px}.c svg{display:block;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;width:22px;height:22px}:where(.c) :where(h2,h3,p){margin:0}dialog{border:0;padding:0;margin:auto;background:var(--f);color:inherit;width:min(1000px,calc(100vw - 48px));max-width:none;height:min(780px,calc(100dvh - 48px));max-height:none;border-radius:30px;overflow:hidden;box-shadow:0 24px 64px rgba(24,40,84,.3)}dialog[open]{display:flex;flex-direction:column;animation:s .24s ease-out}dialog::backdrop{background:rgba(18,35,74,.5)}@keyframes s{from{opacity:0;transform:translateY(24px)}}.h{position:relative;flex:none;padding:18px 150px 32px 24px;color:#fff;background:radial-gradient(120% 170% at 80% 110%,#3C74D8 0,#1D3C80 42%,#12234A 78%)}.h:after{content:"";position:absolute;inset:auto 0 -1px;height:18px;background:var(--f);border-radius:18px 18px 0 0}.h h2{outline:0;font-size:24px;line-height:1.15;font-weight:700;letter-spacing:-.02em}.h p{margin-top:4px;font-size:14px;color:#D7E3FF}.h img{position:absolute;right:62px;bottom:4px;height:88px;width:auto}.x{position:absolute!important;z-index:2;top:12px;right:12px;width:44px;height:44px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.16)!important;color:#fff!important}.m{flex:1;min-height:0;display:grid;grid-template-columns:minmax(0,1fr) 400px;overflow:hidden}.m,.i,.o{scrollbar-width:thin;scrollbar-color:#C3CCDF transparent}.i,.o{overflow-y:auto;overscroll-behavior:contain;padding:2px 24px 28px}.o{padding-left:4px}.en .m{overflow:visible}.en .i,.en .o{overflow:visible;min-width:0}.en{background:var(--f);border-radius:28px;overflow:hidden;box-shadow:0 1px 2px rgba(24,40,84,.05),0 8px 24px rgba(24,40,84,.07);container-type:inline-size}.tb{display:flex;padding:3px;border-radius:16px;background:var(--l);margin-bottom:18px}.tb button{flex:1;min-height:44px;border-radius:13px;text-align:center;font-size:15px;font-weight:600;color:var(--g)}.tb button[aria-pressed=true]{background:#fff;color:var(--t);box-shadow:0 1px 3px rgba(24,40,84,.16)}.b{margin-bottom:20px}.b>h3,.lb{display:block;margin:0 0 8px;font-size:15px;font-weight:700}.lb{font-size:14px;font-weight:600}.su{font-size:13px;color:var(--g);font-weight:400;line-height:1.4}.en1{display:flex;align-items:center;gap:10px;min-height:50px;padding:0 14px;border-radius:16px;background:#fff;box-shadow:inset 0 0 0 1px var(--l);color:var(--g)}.en1:focus-within,.pr:focus-within{box-shadow:inset 0 0 0 2px var(--a)}.en1 input{flex:1;min-width:0;height:48px;border:0;background:none;outline:0;color:var(--t);font-size:16px}.pr{display:flex;align-items:center;gap:4px;padding:6px 18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--l);margin-top:10px}.pr span{font-size:26px;font-weight:700;color:var(--g)}.pr input{flex:1;min-width:0;width:100%;height:56px;border:0;background:none;outline:0;font-size:36px;font-weight:700;letter-spacing:-.03em}.pr input::placeholder{color:#B9C4DD}input[type=range]{-webkit-appearance:none;appearance:none;display:block;width:100%;height:36px;margin:4px 0 0;background:none;cursor:pointer}input[type=range]::-webkit-slider-runnable-track{height:6px;border-radius:3px;background:linear-gradient(90deg,var(--t) var(--p,0%),#D5DBE8 var(--p,0%))}input[type=range]::-moz-range-track{height:6px;border-radius:3px;background:linear-gradient(90deg,var(--t) var(--p,0%),#D5DBE8 var(--p,0%))}input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:26px;height:26px;margin-top:-10px;border-radius:50%;background:var(--y);border:3px solid #fff;box-shadow:0 2px 8px rgba(24,40,84,.3)}input[type=range]::-moz-range-thumb{width:21px;height:21px;border-radius:50%;background:var(--y);border:3px solid #fff;box-shadow:0 2px 8px rgba(24,40,84,.3)}.pd{display:flex;gap:12px;align-items:center;margin-top:10px;padding:10px;border-radius:16px;background:#fff}.pd img{width:60px;height:60px;object-fit:contain;border-radius:10px}.pd b{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:14px;font-weight:600;line-height:1.3}.ch{display:flex;flex-wrap:wrap;gap:8px}.ch button,.ch label{position:relative;display:inline-flex;align-items:center;gap:7px;min-height:44px;padding:0 15px;border-radius:22px;background:#fff;box-shadow:inset 0 0 0 1px var(--l);font-size:14.5px;font-weight:600}.ch button[aria-pressed=true]{background:var(--t);color:#fff;box-shadow:none}.ch em{font-style:normal;font-size:12px;font-weight:700;padding:2px 7px;border-radius:10px;background:#FFF1C7;color:#6B4E00}.ch .no{color:var(--g);font-weight:500}.ch select{border:0;background:none;height:44px;max-width:170px;font-weight:600;outline-offset:6px;cursor:pointer}details{border-radius:16px;background:#fff;padding:0 16px;margin-bottom:12px}summary{display:flex;align-items:center;justify-content:space-between;min-height:50px;font-size:15px;font-weight:600;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary svg{width:18px;transition:transform .2s;color:var(--g)}details[open] summary svg{transform:rotate(180deg)}.gr{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding-bottom:16px}.gr label{font-size:13px;font-weight:600;min-width:0}.gr :is(input,select){display:block;width:100%;height:48px;margin-top:5px;padding:0 12px;border:1px solid #CBD3E4;border-radius:14px;background:#fff;font-size:16px;font-weight:500}.gl{margin:0;padding:0 0 14px;font-size:14px}.gl dt{font-weight:700;margin-top:10px}.gl dd{margin:2px 0 0;color:var(--g)}.R{border-radius:24px;padding:20px;color:#fff;background:radial-gradient(130% 130% at 90% 0,#2B4C93,#12234A 70%)}.R .k{font-size:14px;color:#C9D6F3;font-weight:500}.R .n{font-size:46px;line-height:1.05;font-weight:700;letter-spacing:-.035em;font-variant-numeric:tabular-nums;margin:2px 0 4px;color:var(--y)}.R .n.w{color:#fff}.br{display:flex;gap:3px;height:12px;margin:14px 0 12px;border-radius:6px;overflow:hidden}.br i{display:block;min-width:0;transition:flex-grow .35s}.br .p1{background:#fff}.br .p2{background:var(--y)}.br .p3{background:#5FD3AE}.ln{display:flex;justify-content:space-between;align-items:baseline;gap:12px;padding:9px 0;border-top:1px solid rgba(255,255,255,.14);font-size:14.5px;color:#D7E3FF}.ln b{flex:none;font-size:18px;color:#fff;font-variant-numeric:tabular-nums}.ln i{display:inline-block;width:10px;height:10px;border-radius:50%;margin-right:8px}.ln small{display:block;font-size:12.5px;color:#AFC0E8}.ln.f b{font-size:22px}.cta{display:flex!important;align-items:center;justify-content:center;gap:8px;width:100%;min-height:52px;margin-top:14px;padding:8px 16px!important;border-radius:16px;background:var(--y)!important;color:var(--t)!important;font-size:16.5px;font-weight:700;text-align:center!important;text-decoration:none}.sec{display:flex!important;align-items:center;justify-content:center;gap:8px;width:100%;min-height:46px;margin-top:8px;border-radius:15px;font-size:15px;font-weight:600;color:var(--t)!important;background:#E9ECF4!important}.R .sec{background:rgba(255,255,255,.13)!important;color:#fff!important}.k2{background:#fff;border-radius:20px;padding:16px;margin-top:12px}.k2 h3{font-size:16px;font-weight:700;margin-bottom:8px}.ps{margin:0;padding:0;list-style:none;counter-reset:p}.ps li{position:relative;counter-increment:p;padding:0 0 12px 36px;font-size:14.5px;line-height:1.45}.ps li:last-child{padding-bottom:0}.ps li:before{content:counter(p);position:absolute;left:0;top:-1px;width:25px;height:25px;border-radius:50%;background:#FFF1C7;color:#6B4E00;font-size:13px;font-weight:700;display:grid;place-items:center}.cd{display:inline-flex!important;align-items:center;gap:7px;min-height:40px;padding:0 12px!important;margin:5px 0 0;border:1.5px dashed #9FB0D3!important;border-radius:12px;background:var(--f)!important;font-size:15px;font-weight:700;letter-spacing:.02em}.cd svg{width:17px}.cd.ok{border-style:solid!important;border-color:var(--v)!important;color:var(--v)!important}.av{display:flex;gap:10px;margin-top:10px;padding:11px 13px;border-radius:14px;font-size:13.5px;line-height:1.42;background:#FFF6DC;color:#5A4300}.av svg{width:19px;margin-top:1px}.av.b2{background:#EAF0FD;color:#1F3F91}.l1{display:flex!important;width:100%;align-items:center;gap:12px;padding:11px 0!important;border-top:1px solid var(--l)!important}.l1:first-of-type{border-top:0!important}.l1 span{flex:1;min-width:0;font-size:13px;color:var(--g);line-height:1.35}.l1 span b{display:block;font-size:15px;color:var(--t)}.l1>b{flex:none;font-size:16px;color:var(--v);font-variant-numeric:tabular-nums}.l1[aria-pressed=true]>span b:after{content:" · la ves arriba";font-size:12.5px;font-weight:500;color:var(--a)}.ns{font-size:13px;color:var(--g);line-height:1.45}.ns a,.k2 a:not(.cta):not(.sec){color:var(--a);font-weight:600}.pie{margin-top:14px;font-size:12.5px;color:var(--g);line-height:1.45}.va{padding:26px 18px;text-align:center;background:#fff;border-radius:24px}.va img{height:92px}.va b{display:block;font-size:18px;margin:8px 0 4px}.va p{font-size:14.5px;color:var(--g)}.q{display:none}.op{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}.sg{display:flex;padding:3px;border-radius:15px;background:var(--l);margin:5px 0 12px}.sg button{flex:1;min-height:42px;padding:3px 6px;border-radius:12px;text-align:center;font-size:14px;font-weight:600;color:var(--g)}.sg button[aria-pressed=true]{background:#fff;color:var(--t);box-shadow:0 1px 3px rgba(24,40,84,.16)}.T{margin:0 0 18px;background:#fff;border-radius:22px;padding:16px 18px;box-shadow:0 1px 2px rgba(24,40,84,.05),0 8px 24px rgba(24,40,84,.07)}.T h3{font-size:18px;font-weight:700;letter-spacing:-.015em}.T .l1 em{font-style:normal;font-weight:700;color:var(--t)}.T .l1>b{text-align:right}.T .l1>b small{display:block;font-size:12px;font-weight:500;color:var(--g)}@media(max-width:860px){dialog{width:100%;max-width:640px;height:min(94dvh,900px);margin:auto auto 0;border-radius:28px 28px 0 0}.h{padding:14px 128px 28px 18px}.h h2{font-size:20px}.h p{font-size:13px}.h img{height:72px;right:56px}.x{top:8px;right:8px}.m{display:block;overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;padding-bottom:calc(84px + env(safe-area-inset-bottom))}.i,.o{overflow:visible;padding:2px 16px 0}.fl{flex-wrap:nowrap!important;overflow-x:auto;margin:0 -16px;padding:2px 16px;scrollbar-width:none}.fl::-webkit-scrollbar{display:none}.fl>*{flex:none}.q{display:flex!important;position:absolute;left:12px;right:12px;bottom:calc(12px + env(safe-area-inset-bottom));align-items:center;gap:10px;min-height:60px;padding:8px 8px 8px 18px!important;border-radius:20px;background:var(--t)!important;color:#fff!important;box-shadow:0 10px 30px rgba(18,35,74,.35);transition:transform .2s,opacity .2s}.q.v{transform:translateY(120px);opacity:0;pointer-events:none;visibility:hidden}.q span{flex:1;font-size:13px;color:#C9D6F3;line-height:1.25}.q b{display:block;font-size:20px;color:var(--y);letter-spacing:-.02em}.q em{font-style:normal;min-height:44px;display:grid;place-items:center;padding:0 16px;border-radius:14px;background:var(--y);color:var(--t);font-size:15px;font-weight:700}.en .m{padding-bottom:24px;overflow:visible}}.en .q{display:none!important}@container (max-width:760px){.en .m{display:block}.i,.o{padding:2px 16px 12px}}@media(prefers-reduced-motion:reduce){dialog[open]{animation:none}.br i,.q,summary svg{transition:none}}
UOPCFIN;
}
function uopc_js() { return <<<'UOPCFIN'
/* Motor de cálculo de la calculadora de promos bancarias. Sin pantalla: se prueba con pruebas.js */
function UOPC_motor(){
 var r2=function(n){return Math.round((n+1e-9)*100)/100;};
 function norm(p){
  if(p._n){return p;}
  var n=String(p.n||'');p._n=1;p.bs=typeof p.b==='string'?[p.b]:(p.b||[]);
  p.ts=(p.t||[]).map(function(x){return x===''?'*':x;});p.gen=p.ts.indexOf('*')>=0?1:0;
  p.acc=p.acc||/(m[ií]nimo|\$[\d,.]+)[^.]{0,30}\bacumulad/i.test(n)?1:0;
  p.noac=/no (es )?acumulable con otr|ni con otras promoc|no se combina|no acumulable con otr/i.test(n)?1:0;
  p.nuevo=/(clientes?|usuarios?) nuev|primera compra/i.test(n)?1:0;
  p.reg=p.reg||/registro (obligatorio|previo)|reg[ií]strate|act[ií]vala|requiere registro/i.test(n)?1:0;
  var m=n.match(/compras? de \$([\d,]+(?:\.\d+)?) a \$([\d,]+(?:\.\d+)?)/i);p.max=p.max||(m?parseFloat(m[2].replace(/,/g,'')):0);
  return p;}
 function plazoOk(p,m){return p.msi==='*'||p.msi.indexOf(m)>=0;}
 function comunes(a,b){if(a==='*'){return b;}if(b==='*'){return a;}return a.filter(function(x){return b.indexOf(x)>=0;});}
 function pct(p,base,o){var x=p.p||0,nv=o.niveles&&o.niveles[p.id];if(p.niv&&nv!=null&&nv!==''){x=parseFloat(nv);}(p.esc||[]).forEach(function(e){if(base>=e[0]){x=e[1];}});if(p.extra&&p.extra[o.tienda]){x+=p.extra[o.tienda];}return x;}
 /* una promo sobre una base (lo que de verdad se cobra) */
 function evalua(p,o,base){
  norm(p);if(base==null){base=Math.max(0,o.precio-(o.extra||0));}
  var r={p:p,est:'ok',ah:0,falta:0,porc:0,base:base,topado:0,conf:0};
  if(o.dia<p.d[0]||o.dia>p.d[1]){r.est=o.dia<p.d[0]?'pronto':'vencida';}
  else if(o.msi!=null&&!plazoOk(p,o.msi)){r.est='plazo';}
  if(p.k==='info'){if(r.est==='ok'){r.est='info';}return r;}
  if(p.min&&base<p.min){r.falta=r2(p.min-base);if(r.est==='ok'){r.est=p.acc?'acum':'min';}}
  if(p.max&&base>p.max&&r.est==='ok'){r.est='max';} /* sus bases ponen un máximo de compra: arriba de eso no vale */
  if(p.k==='fijo'){r.ah=Math.min(p.f||0,base);}
  else{r.porc=pct(p,base,o);r.ah=base*r.porc/100;if(p.tope&&r.ah>=p.tope){r.topado=r.ah>p.tope?1:0;r.ah=p.tope;}}
  r.ah=r2(r.ah);
  if((p.k!=='fijo'&&!p.tope)||p.gen){r.conf=1;}
  return r;}
 /* todas las formas de pagar con un banco: una promo sola, o cupón + bonificación si las bases lo dejan */
 function combos(promos,banco,o){
  var L=[],cup=[],bon=[];
  promos.forEach(function(p){norm(p);if(p.bs.indexOf(banco)<0||!(p.gen||p.ts.indexOf(o.tienda)>=0)){return;}var r=evalua(p,o);if(r.est!=='ok'||r.ah<=0){return;}(p.k==='cupon'?cup:bon).push(r);});
  function mete(c,b){var t=r2((c?c.ah:0)+(b?b.ah:0)),x=Math.max(0,o.precio-(o.extra||0));L.push({banco:banco,cup:c,bon:b,tot:t,hoy:r2(x-(c?c.ah:0)),final:r2(x-t),msi:comunes(c?c.p.msi:'*',b?b.p.msi:'*'),conf:(c&&c.conf)||(b&&b.conf)?1:0});}
  cup.forEach(function(c){mete(c,null);});bon.forEach(function(b){mete(null,b);});
  cup.forEach(function(c){bon.forEach(function(b){if(c.p.noac||b.p.noac){return;}var pz=comunes(c.p.msi,b.p.msi);if(pz!=='*'&&!pz.length){return;}var b2=evalua(b.p,o,c.base-c.ah);if(b2.est==='ok'&&b2.ah>0){mete(c,b2);}});});
  return L;}
 function orden(a,b){return b.tot-a.tot||a.conf-b.conf||(b.cup?b.cup.ah:0)-(a.cup?a.cup.ah:0);}
 function mejores(promos,bancos,o){return bancos.map(function(b){return combos(promos,b,o).sort(orden)[0];}).filter(Boolean).sort(orden);}
 function mensual(hoy,m){return m>0?r2(hoy/m):hoy;}
 /* compra ideal: hasta dónde sigue creciendo el ahorro */
 function ideal(r){return r.p.tope&&r.porc?r2(r.p.tope*100/r.porc):0;}
 /* promo escrita a mano: {tipo:'ya'|'luego',modo:'p'|'f',val,tope,min,msi} */
 function manual(x,o){
  var base=Math.max(0,o.precio-(o.extra||0)),falta=x.min&&base<x.min?r2(x.min-base):0,b=x.modo==='f'?Math.min(x.val||0,base):base*Math.min(100,x.val||0)/100,ah=x.tope&&b>x.tope?x.tope:b;
  if(falta){ah=0;}ah=r2(ah);var hoy=x.tipo==='ya'?r2(base-ah):r2(base);
  return{ah:ah,falta:falta,topado:!falta&&x.tope&&b>x.tope?1:0,hoy:hoy,luego:x.tipo==='ya'?0:ah,final:r2(base-ah),mes:mensual(hoy,x.msi||0),ideal:x.tope&&x.val&&x.modo!=='f'?r2(x.tope*100/x.val):0};}
 return{norm:norm,evalua:evalua,combos:combos,mejores:mejores,mensual:mensual,ideal:ideal,manual:manual,plazoOk:plazoOk,r2:r2};
}
(function(){
'use strict';
if(window.UOPC_listo){return;}window.UOPC_listo=1;
var C=window.UOPC,M=UOPC_motor(),K='uopc_mias',MX='America/Mexico_City';C.promos.forEach(M.norm);
var IC={x:'<path d="M6 6l12 12M18 6L6 18"/>',link:'<path d="M10 14a4 4 0 0 0 6 .4l3-3a4 4 0 0 0-5.7-5.7l-1.2 1.2M14 10a4 4 0 0 0-6-.4l-3 3a4 4 0 0 0 5.7 5.7l1.2-1.2"/>',copia:'<rect x="9" y="9" width="11" height="11" rx="2.5"/><path d="M5 15V6.5A2.5 2.5 0 0 1 7.500 4H15"/>',ok:'<path d="M5 12.5l4.500 4.500L19 7.500"/>',ab:'<path d="M6 9l6 6 6-6"/>',av:'<path d="M12 8v5M12 16.500v.01"/><circle cx="12" cy="12" r="9"/>',foco:'<path d="M9 18h6M10 21h4M8.500 14.500a6 6 0 1 1 7 0c-.6.500-1 1.200-1 2h-5c0-.8-.4-1.500-1-2z"/>',comp:'<path d="M12 15V4M8 7.500L12 3.500l4 4M5 12v6.500A1.500 1.500 0 0 0 6.500 20h11a1.500 1.500 0 0 0 1.500-1.500V12"/>'};
function ic(k){return '<svg viewBox="0 0 24 24" aria-hidden="true">'+IC[k]+'</svg>';}
function e(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
function $m(n){n=Math.round(n*100)/100;return '$'+n.toLocaleString('es-MX',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2});}
function num(s){return Math.min(9999999,parseFloat(String(s||'').replace(/[^\d.]/g,''))||0);}
function miles(s){s=String(s||'').replace(/[^\d.]/g,'');var p=s.split('.'),a=p[0].replace(/^0+(?=\d)/,'').slice(0,7).replace(/\B(?=(\d{3})+$)/g,',');return p.length>1?(a||'0')+'.'+p[1].slice(0,2):a;}
function hoy(){try{return new Intl.DateTimeFormat('en-CA',{timeZone:MX,year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date()).slice(0,10);}catch(x){return new Date().toISOString().slice(0,10);}}
function mas(d,n){var x=new Date(d+'T12:00:00Z');x.setUTCDate(x.getUTCDate()+n);return x.toISOString().slice(0,10);}
function fecha(d){return new Date(d+'T12:00:00Z').toLocaleDateString('es-MX',{day:'numeric',month:'long',timeZone:'UTC'});}
function vence(d){var h=hoy();return d===h?'termina hoy':d===mas(h,1)?'termina mañana':'hasta el '+fecha(d);}
function host(u){try{return new URL(u).hostname.toLowerCase().replace(/^www\./,'');}catch(x){return '';}}
function tde(h){if(!h){return '';}for(var i in C.tiendas){if(C.tiendas[i].d.some(function(d){return h===d||h.slice(-(d.length+1))==='.'+d;})){return i;}}return '';}
function des(u,n){n=n||0;var h=host(u);if(n>3||!h||tde(h)){return u;}try{var q=new URL(u).searchParams,k=['dl','url','ued','murl','u','p','destination','r','redirect','to','link'];for(var i=0;i<k.length;i++){var v=q.get(k[i]);if(v&&/^https?:/i.test(v)){return des(v,n+1);}}}catch(x){}return u;}
function b64(s){return btoa(unescape(encodeURIComponent(s))).replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'');}
/* Amazon va directo y a la vista con nuestra etiqueta; las demás pasan por el redirector del sitio */
function sale(u){try{var U=new URL(u),t=/(^|\.)amazon\.com\.mx$/.test(U.hostname)?C.amx:/(^|\.)amazon\.com$/.test(U.hostname)?C.aus:'';if(t){['ascsubtag','linkCode','linkId','ref_','fbclid'].forEach(function(k){U.searchParams.delete(k);});U.searchParams.set('tag',t);return U.href;}}catch(x){}return C.ir+b64(u);}
function tn(t){return C.tiendas[t]&&t!=='otra'?C.tiendas[t].n:'la tienda';}
function pz(m){if(m==='*'){return 'cualquier forma de pago';}var a=m.slice().sort(function(x,y){return x-y;}),z=a.filter(Boolean),t=z.length?(z.length>1?z.slice(0,-1).join(', ')+' o '+z[z.length-1]:z[0])+' meses':'';return a[0]===0?(t?'contado o '+t:'una sola exhibición'):t;}
function que(r){var p=r.p,s=p.k==='fijo'?$m(p.f):r.porc+'%';return s+(p.k==='cupon'?' de descuento':' de bonificación')+(p.tope&&p.k!=='fijo'?', hasta '+$m(p.tope):'');}
function lee(){try{var v=JSON.parse(localStorage.getItem(K)||'[]');return Array.isArray(v)?v.filter(function(b){return C.bancos[b];}):[];}catch(x){return [];}}
function guarda(v){try{localStorage.setItem(K,JSON.stringify(v));}catch(x){}}
function vig(d,t){return C.promos.filter(function(p){return p.k!=='info'&&p.d[0]<=d&&p.d[1]>=d&&(!t||p.gen||p.ts.indexOf(t)>=0);});}
function cuenta(L){var v={};L.forEach(function(p){v[p.g||p.id]=1;});return Object.keys(v).length;}
function raiz(h){var s=h.shadowRoot||h.attachShadow({mode:'open'});s.innerHTML='<style>'+C.css+'</style><div class="c"></div>';return s.querySelector('.c');}

function calc(R,pre,en){
 var S={tab:'hoy',t:'',b:lee(),m:null,dia:hoy(),extra:0,precio:0,sel:null,niv:{},url:'',uf:'',op:[{tipo:'ya',modo:'p',val:0,tope:0,min:0,msi:0}],oi:0},pedido='',auto=0;
 var g=function(s){return R.querySelector(s);},nv=cuenta(vig(S.dia));
 var cab='<div class="h"><h2 id="uopc-h" tabindex="-1">¿Cuánto ahorras con tu tarjeta?</h2><p>'+(nv?nv+(nv===1?' promo vigente':' promos vigentes')+' hoy'+(C.rev?' · revisadas el '+fecha(C.rev):''):'Pon los datos de tu promo y haz la cuenta')+'</p><img src="'+e(C.img)+'" alt="" width="88" height="88">'+(en?'':'<button type="button" class="x" aria-label="Cerrar">'+ic('x')+'</button>')+'</div>';
 var cuerpo='<div class="m"><div class="i">'
 +'<div class="tb"><button type="button" data-tab="hoy">Promos de hoy</button><button type="button" data-tab="mia">Tengo otra promo</button></div>'
 +'<div class="b"><label class="lb" for="uopc-p">Tu compra</label><div class="en1 hy">'+ic('link')+'<input type="url" inputmode="url" class="url" autocomplete="off" aria-label="Enlace del producto" placeholder="Pega el enlace del producto"></div><div class="pdw" aria-live="polite"></div>'
 +'<div class="pr"><span aria-hidden="true">$</span><input id="uopc-p" class="p" inputmode="decimal" autocomplete="off" placeholder="0" aria-label="Precio en pesos"></div><input type="range" class="rg" min="0" max="1000" step="1" aria-label="Mueve el precio para ver cómo cambia tu ahorro"></div>'
 +'<div class="hy"><div class="b"><h3>Tienda</h3><div class="ch fl ti"></div></div><div class="b"><h3>Tus tarjetas <span class="su">elige las que tengas; se guardan solo en este aparato</span></h3><div class="ch ba"></div></div><div class="b"><h3>¿Cómo quieres pagar?</h3><div class="ch fl ms"></div></div>'
 +'<details class="mo"><summary>Más opciones'+ic('ab')+'</summary><div class="gr"><label>Cupón o descuento extra de la tienda ($)<input class="ex" inputmode="decimal" placeholder="0"></label><label>Día de compra<select class="di"></select></label></div></details></div>'
 +'<div class="mi" hidden></div>'
 +'<details><summary>¿Qué significa cada cosa?'+ic('ab')+'</summary><dl class="gl"><dt>Descuento con cupón</dt><dd>Se resta en el momento: pagas menos hoy.</dd><dt>Bonificación</dt><dd>Hoy pagas completo y el banco te regresa el dinero después, en tu estado de cuenta.</dd><dt>Tope</dt><dd>Lo más que te pueden dar, aunque gastes más.</dd><dt>Compra mínima</dt><dd>Lo que tienes que gastar para que la promo cuente.</dd><dt>Meses sin intereses</dt><dd>El total se divide en pagos iguales. Si te atrasas, el banco sí puede cobrarte.</dd><dt>Registro</dt><dd>Hay que activar la promo en la app o página del banco. Si no, no te regresan nada.</dd></dl></details>'
 +'</div><div class="o"></div></div><button type="button" class="q"></button><div class="sr" aria-live="polite" style="position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)"></div>';
 var W=en?document.createElement('div'):document.createElement('dialog');W.className=en?'en':'';if(!en){W.setAttribute('aria-labelledby','uopc-h');}else{W.setAttribute('role','group');W.setAttribute('aria-label','Calculadora de promociones bancarias');}
 W.innerHTML=cab+cuerpo;R.appendChild(W);
 var P=g('.p'),U=g('.url'),G=g('.rg'),O=g('.o'),Q=g('.q'),mx=20000;

 function o(b){return{tienda:S.t,precio:S.precio,extra:S.extra,dia:S.dia,msi:S.m,niveles:S.niv};}
 function chip(d,v,on,t,x){return '<button type="button" data-'+d+'="'+e(v)+'" aria-pressed="'+(on?'true':'false')+'"'+(x||'')+'>'+t+'</button>';}
 function pinta(){
  g('[data-tab=hoy]').setAttribute('aria-pressed',S.tab==='hoy');g('[data-tab=mia]').setAttribute('aria-pressed',S.tab==='mia');
  R.querySelectorAll('.hy').forEach(function(x){x.hidden=S.tab!=='hoy';});g('.mi').hidden=S.tab!=='mia';if(S.tab==='mia'){mia();return res();}
  var T={},V=vig(S.dia);V.forEach(function(p){p.ts.forEach(function(t){if(t!=='*'&&C.tiendas[t]&&!T[t]){T[t]=cuenta(V.filter(function(x){return x.ts.indexOf(t)>=0;}));}});});
  var ks=Object.keys(T).sort(function(a,b){return T[b]-T[a];});if(S.t&&ks.indexOf(S.t)<0){ks.unshift(S.t);}
  var otras=Object.keys(C.tiendas).filter(function(t){return ks.indexOf(t)<0;});
  g('.ti').innerHTML=ks.map(function(t){return chip('t',t,S.t===t,e(t==='otra'?'Otra tienda':C.tiendas[t].n)+(T[t]?'<em>'+T[t]+'</em>':''));}).join('')+'<label><select class="ot" aria-label="Otra tienda"><option value="">Otra tienda…</option>'+otras.map(function(t){return '<option value="'+t+'">'+e(C.tiendas[t].n)+'</option>';}).join('')+'</select></label>';
  var B={};vig(S.dia,S.t||null).forEach(function(p){p.bs.forEach(function(b){B[b]=(B[b]||0)+1;});});
  var bs=Object.keys(C.bancos).filter(function(b){return B[b]||S.b.indexOf(b)>=0;}),bo=Object.keys(C.bancos).filter(function(b){return bs.indexOf(b)<0;});
  g('.ba').innerHTML=chip('b','',!S.b.length,'Comparar todas')+bs.map(function(b){return chip('b',b,S.b.indexOf(b)>=0,'<span'+(B[b]?'':' class="no"')+'>'+e(C.bancos[b])+'</span>');}).join('')+(bo.length?'<label><select class="ob" aria-label="Otra tarjeta"><option value="">Otra tarjeta…</option>'+bo.map(function(b){return '<option value="'+b+'">'+e(C.bancos[b])+'</option>';}).join('')+'</select></label>':'');
  g('.ms').innerHTML=chip('m','',S.m===null,'Lo que más convenga')+[0,3,6,9,12,13,15,18,24].map(function(m){return chip('m',m,S.m===m,m?m+' meses':'De contado');}).join('');
  var ds={};ds[hoy()]='Hoy, '+fecha(hoy());for(var i=1;i<21;i++){var d=mas(hoy(),i);if(vig(d,S.t||null).length&&Object.keys(ds).length<9){ds[d]=(i===1?'Mañana, ':'')+fecha(d);}}if(!ds[S.dia]){S.dia=hoy();}
  g('.di').innerHTML=Object.keys(ds).map(function(d){return '<option value="'+d+'"'+(d===S.dia?' selected':'')+'>'+ds[d]+'</option>';}).join('');
  res();}
 function mia(){var x=S.op[S.oi],L=g('.mi'),f=function(k,t,ph){return '<label>'+t+'<input data-f="'+k+'" inputmode="decimal" autocomplete="off" placeholder="'+(ph||'0')+'" value="'+(x[k]?miles(x[k]):'')+'"></label>';};
  L.innerHTML='<div class="op ch">'+S.op.map(function(_,i){return chip('oi',i,i===S.oi,'Opción '+(i+1));}).join('')+(S.op.length<3?'<button type="button" data-mas>+ Comparar otra</button>':'')+(S.op.length>1?'<button type="button" class="no" data-qui>Quitar</button>':'')+'</div>'
  +'<span class="lb">¿Cuándo te hacen el descuento?</span><div class="sg">'+chip('tipo','ya',x.tipo==='ya','Al pagar')+chip('tipo','luego',x.tipo==='luego','Me lo regresan después')+'</div>'
  +'<span class="lb">¿De cuánto es?</span><div class="sg">'+chip('modo','p',x.modo==='p','Porcentaje %')+chip('modo','f',x.modo==='f','Cantidad en $')+'</div>'
  +'<div class="gr">'+f('val',x.modo==='p'?'Porcentaje (%)':'Cantidad ($)',x.modo==='p'?'10':'500')+f('tope','Tope ($), si tiene')+f('min','Compra mínima ($)')+'<label>Meses sin intereses<select data-f="msi">'+[0,3,6,9,12,13,15,18,20,24].map(function(m){return '<option value="'+m+'"'+(x.msi===m?' selected':'')+'>'+(m?m+' meses':'De contado')+'</option>';}).join('')+'</select></label></div><p class="ns" style="margin-bottom:18px">Estos datos vienen en los términos de tu banco o de la tienda. Nunca te pedimos el número de tu tarjeta.</p>';}

 function heroe(q){ /* q: ah, hoy, luego, final, meses, cup */
  var t=Math.max(1,S.precio),bar='<div class="br" aria-hidden="true"><i class="p1" style="flex-grow:'+(q.final/t)+'"></i>'+(q.ya?'<i class="p2" style="flex-grow:'+(q.ya/t)+'"></i>':'')+(q.luego?'<i class="p3" style="flex-grow:'+(q.luego/t)+'"></i>':'')+'</div>';
  return '<div class="k">'+q.k+'</div><div class="n">'+$m(q.ah)+'</div><div class="k">'+q.s+'</div>'+bar
  +'<div class="ln"><span>'+(q.meses?'Total en la tienda':'Pagas hoy')+(q.ya?'<small><i style="background:var(--y)"></i>Ya con '+$m(q.ya)+' de descuento</small>':'')+'</span><b>'+$m(q.hoy)+'</b></div>'
  +(q.meses?'<div class="ln"><span>'+q.meses+' pagos sin intereses de</span><b>'+$m(M.mensual(q.hoy,q.meses))+'</b></div>':'')
  +(q.luego?'<div class="ln"><span>Te regresan después<small><i style="background:#5FD3AE"></i>En tu estado de cuenta</small></span><b>'+$m(q.luego)+'</b></div>':'')
  +'<div class="ln f"><span>Al final te cuesta</span><b>'+$m(q.final)+'</b></div>';}
 function aviso(t,k,a){return '<div class="av'+(a?' b2':'')+'">'+ic(k)+'<div>'+t+'</div></div>';}
 function barra(a,b,c){Q.innerHTML='<span>'+a+'<b>'+b+'</b></span><em>'+c+'</em>';}
 function lig(){var u=(U.value||'').trim(),d=u?des(u):'',t=tde(host(d));return t?(S.uf&&tde(host(S.uf))===t?S.uf:d):'';}
 function comprar(l){return l?'<a class="cta" href="'+e(sale(l))+'" target="_blank" rel="nofollow sponsored noopener">Comprar en '+e(tn(tde(host(l))))+'</a>':'';}
 function vacio(b,p,x){return '<div class="va"><img src="'+e(C.img)+'" alt="" width="92" height="92"><b>'+b+'</b><p>'+p+'</p>'+(x||'')+'</div>';}
 var PIE='<p class="pie">Es un cálculo para orientarte, no una oferta del banco ni asesoría financiera. Revisa los términos en tu banco o tienda y confirma el descuento en tu carrito antes de pagar. Publicidad: si compras desde nuestros enlaces podemos ganar una comisión, sin costo para ti.</p>';

 function res(){
  clearTimeout(res.t);if(S.tab==='mia'){resMia();}else{resHoy();}
  res.t=setTimeout(function(){g('.sr').textContent=Q.textContent;},900);}
 function resMia(){
  if(!S.precio){O.innerHTML=vacio('Escribe el precio','Y los datos de tu promo. Aquí verás cuánto pagas y cuánto te regresan.');barra('Escribe el precio','$0','Ver');return;}
  var L=S.op.map(function(x,i){return{i:i,x:x,r:M.manual(x,o())};}),mj=L.slice().sort(function(a,b){return b.r.ah-a.r.ah;})[0],a=L[S.oi],r=a.r,x=a.x,h='';
  h='<div class="R">'+heroe({k:(S.op.length>1?'Opción '+(S.oi+1)+': ahorras':'Ahorras'),ah:r.ah,s:r.ah?Math.round(r.ah/S.precio*100)+'% de tu compra':'Todavía no hay descuento',ya:x.tipo==='ya'?r.ah:0,luego:r.luego,hoy:r.hoy,final:r.final,meses:x.msi})+'<button type="button" class="sec" data-com>'+ic('comp')+'Compartir</button></div>';
  if(r.falta){h+=aviso('Te faltan <b>'+$m(r.falta)+'</b> para llegar a la compra mínima. Hasta ahí no hay descuento.','av');}
  else if(r.topado){h+=aviso('Ya llegaste al tope. '+(r.ideal?'Con '+$m(r.ideal)+' de compra ya te dan lo máximo; lo demás va a precio normal.':''),'av');}
  else if(r.ideal){h+=aviso('El ahorro sigue subiendo hasta una compra de <b>'+$m(r.ideal)+'</b>. Después de eso ya no crece.','foco',1);}
  if(S.op.length>1){h+='<div class="k2"><h3>'+(mj.r.ah>0?'Conviene más la opción '+(mj.i+1):'Compara tus opciones')+'</h3>'+L.map(function(y){return '<button type="button" class="l1" data-oi="'+y.i+'" aria-pressed="'+(y.i===S.oi)+'"><span><b>Opción '+(y.i+1)+'</b>Pagas hoy '+$m(y.r.hoy)+(y.r.luego?', te regresan '+$m(y.r.luego):'')+'</span><b>'+$m(y.r.ah)+'</b></button>';}).join('')+'</div>';}
  O.innerHTML=h+PIE;S.txt='Con mi promo ahorro '+$m(r.ah)+': pago hoy '+$m(r.hoy)+(r.luego?', me regresan '+$m(r.luego):'')+' y al final me cuesta '+$m(r.final)+'.';barra('Ahorras',$m(r.ah),'Ver detalle');}
 function resHoy(){
  var u=(U.value||'').trim(),h='',l=lig();
  if(u&&!host(des(u))){O.innerHTML=vacio('Ese enlace no se ve completo','Cópialo otra vez desde la tienda o la app.');barra('Revisa el enlace','—','Ver');return;}
  if(!S.t){O.innerHTML=vacio('¿Dónde vas a comprar?','Pega el enlace del producto o elige la tienda y escribe el precio.');barra('Elige la tienda','y el precio','Ver');return;}
  if(!S.precio){O.innerHTML=vacio('¿Cuánto cuesta?','Escribe el precio que ves en '+e(tn(S.t))+'.')+comprar(l);barra('Escribe el precio','$0','Ver');return;}
  var bs=S.b.length?S.b:Object.keys(C.bancos),F=M.mejores(C.promos,bs,o());
  if(!F.length){var F2=S.b.length?M.mejores(C.promos,Object.keys(C.bancos),o()):[];
   O.innerHTML=vacio('No hay promo para esta compra','No encontramos una vigente'+(S.b.length?' con tus tarjetas':'')+' para '+$m(S.precio)+' en '+e(tn(S.t))+(S.m!==null?(S.m?' a '+S.m+' meses':' de contado'):'')+'.','<button type="button" class="sec" data-tab="mia">Tengo otra promo, hacer la cuenta</button>'+comprar(l))+(F2.length?aviso('Con <b>'+e(C.bancos[F2[0].banco])+'</b> sí hay: '+$m(F2[0].tot)+' de ahorro.','foco',1):'')+pistas(bs,null)+PIE;barra('Sin promo para esta compra',$m(S.precio),'Ver');S.txt='';return;}
  var a=F.filter(function(f){return f.banco===S.sel;})[0]||F[0],bn=C.bancos[a.banco],ps=[a.cup,a.bon].filter(Boolean),p1=ps[0].p,meses=S.m||(a.msi!=='*'&&a.msi.indexOf(0)<0?Math.max.apply(null,a.msi):0);
  h='<div class="R">'+heroe({k:'Con '+e(bn)+' ahorras'+(a.conf?' hasta':''),ah:a.tot,s:Math.round(a.tot/S.precio*100)+'% de tu compra · '+ps.map(function(r){return vence(r.p.d[1]);}).filter(function(x,i,z){return z.indexOf(x)===i;}).join(' y '),ya:M.r2(S.precio-a.hoy),luego:a.bon?a.bon.ah:0,hoy:a.hoy,final:a.final,meses:meses})+comprar(l)+'<button type="button" class="sec" data-com>'+ic('comp')+'Compartir</button></div>';
  ps.forEach(function(r){var p=r.p,id=M.ideal(r);
   var gp=p.g?C.promos.filter(function(x){return x.g===p.g&&x.k===p.k;}).map(function(x){return x.p;}):[],mn=Math.min.apply(null,gp.concat(p.p));if(mn<p.p){h+=aviso('Depende del tipo de tarjeta o del plazo: puede ser '+mn+'% en lugar de '+p.p+'%. Míralo en la letra chica.','av');}
   if(p.nuevo){h+=aviso('Solo para <b>clientes nuevos</b> de '+e(bn)+'.','av');}
   if(p.max&&r.base>p.max){h+=aviso('Las bases hablan de compras de hasta <b>'+$m(p.max)+'</b>. Con este precio, confirma en el carrito que sí entre.','av');}
   if(!p.tope&&p.k!=='fijo'){h+=aviso('Esta promo no publica tope. Confirma el descuento final en tu carrito.','av');}
   if(p.gen){h+=aviso('Es una promo del banco para varias tiendas. Cuenta solo si '+e(tn(S.t))+' participa y te da el plazo directamente.','av');}
   if(r.topado&&!(p.max&&r.base>p.max)){h+=aviso('Ya llegaste al tope de '+$m(p.tope)+'. Con una compra de '+$m(id)+' te dan lo mismo.','av');}
   else if(id&&r.base<id&&!(p.max&&id>p.max+5)){h+=aviso('Puedes ahorrar más: el descuento crece hasta una compra de <b>'+$m(id)+'</b> ('+$m(p.tope)+' de ahorro).','foco',1);}});
  h+='<div class="k2"><h3>Cómo usarla</h3><ol class="ps">'+ps.filter(function(r){return r.p.reg;}).map(function(){return '<li>Actívala antes en la app o página de '+e(bn)+'. Sin eso no cuenta.</li>';}).join('')
   +(a.msi!=='*'?'<li>Paga con tu tarjeta '+e(bn)+': <b>'+e(pz(a.msi))+'</b>.</li>':'<li>Paga con '+e(bn)+'.</li>')
   +ps.filter(function(r){return r.p.cod;}).map(function(r){return '<li>Escribe este cupón antes de pagar:<br><button type="button" class="cd" data-cod="'+e(r.p.cod)+'">'+ic('copia')+'<span>'+e(r.p.cod)+'</span></button></li>';}).join('')
   +'<li>Revisa que el total sea de unos <b>'+$m(a.hoy)+'</b>'+(a.bon?'. La bonificación no se ve ahí: llega después a tu estado de cuenta.':'.')+'</li></ol></div>';
  if(a.msi==='*'||a.msi.filter(Boolean).length>1){var pl=(a.msi==='*'?[3,6,12]:a.msi.filter(Boolean)).slice(0,8);if(a.msi!=='*'){h+='<div class="k2"><h3>Así quedarían tus pagos</h3>'+pl.map(function(m){return '<button type="button" class="l1" data-m="'+m+'"><span><b>'+m+' meses</b></span><b style="color:var(--t)">'+$m(M.mensual(a.hoy,m))+'</b></button>';}).join('')+'</div>';}}
  if(F.length>1){h+='<div class="k2"><h3>Compara con otras tarjetas</h3>'+F.slice(0,8).map(function(f){return '<button type="button" class="l1" data-sel="'+f.banco+'" aria-pressed="'+(f===a)+'"><span><b>'+e(C.bancos[f.banco])+'</b>'+([f.cup,f.bon].some(function(r){return r&&r.p.nuevo;})?'Clientes nuevos · ':'')+e([f.cup,f.bon].filter(Boolean).map(que).join(' + '))+' · '+e(pz(f.msi))+'</span><b>'+$m(f.tot)+'</b></button>';}).join('')+'</div>';}
  h+=pistas(bs,a);
  h+='<div class="k2"><h3>Letra chica</h3>'+ps.map(function(r){return '<p class="ns">'+e(r.p.n)+(r.p.fuente?' <a href="'+e(r.p.fuente)+'" target="_blank" rel="nofollow noopener" data-uo-directo>Ver bases oficiales</a>':'')+'</p>';}).join('')+'</div>'+PIE;
  O.innerHTML=h;S.txt='Con '+bn+' ahorro'+(a.conf?' hasta ':' ')+$m(a.tot)+' en '+tn(S.t)+': pago hoy '+$m(a.hoy)+(a.bon?', me regresan '+$m(a.bon.ah):'')+' y al final me cuesta '+$m(a.final)+(a.cup&&a.cup.p.cod?'. Cupón: '+a.cup.p.cod:'')+'. Promo '+vence(p1.d[1])+'.';
  barra('Con '+e(bn)+' ahorras',$m(a.tot),'Ver cómo');}
 function pistas(bs,a){var L=[],v={};C.promos.forEach(function(p){if(!(p.gen||p.ts.indexOf(S.t)>=0)){return;}p.bs.forEach(function(b){if(bs.indexOf(b)<0||L.length>4){return;}var r=M.evalua(p,o()),B='<b>'+e(C.bancos[b])+':</b> ',t='';
   if(r.est==='plazo'){var x=o();x.msi=null;var r2=M.evalua(p,x);if(r2.est==='ok'&&r2.ah>(a?a.tot:0)){t='si pagas a '+e(pz(p.msi))+' ahorras '+$m(r2.ah)+'.';}}
   else if((r.est==='min'||r.est==='acum')&&M.plazoOk(p,S.m===null?(p.msi==='*'?0:p.msi[0]):S.m)){t='te faltan '+$m(r.falta)+(r.est==='acum'?' en compras acumuladas':'')+' para '+e(que(r))+'.';}
   else if(r.est==='max'){t=(p.nuevo?'clientes nuevos, ':'')+e(que(r))+', pero solo en compras de hasta '+$m(p.max)+'.';}
   else if(r.est==='pronto'){t='desde el '+fecha(p.d[0])+', '+e(que(r))+'.';}
   else if(r.est==='info'&&S.b.length){t=e(p.n);}
   if(t&&!v[b+t]){v[b+t]=1;L.push('<li>'+B+t+'</li>');}});});
  return L.length?'<div class="k2"><h3>También te puede servir</h3><ul style="margin:0;padding-left:18px;font-size:14px;line-height:1.5">'+L.join('')+'</ul></div>':'';}

 function ponP(n){S.precio=n;if(n>mx||n<mx/8&&mx>20000){mx=Math.max(20000,Math.ceil(n*2/1000)*1000);}G.value=Math.round(Math.sqrt(Math.min(1,n/mx))*1000);G.style.setProperty('--p',(G.value/10)+'%');}
 function traer(){
  var u=(U.value||'').trim(),d=u?des(u):'',w=g('.pdw');if(!d||!tde(host(d))){w.innerHTML=u&&host(d)?'<p class="su" style="margin-top:8px">No reconocemos esa tienda. Elígela en la lista y escribe el precio.</p>':'';pedido='';return;}
  if(d===pedido){return;}pedido=d;S.uf='';w.innerHTML='<p class="su" style="margin-top:8px">Buscando el precio…</p>';
  fetch(C.ajax+'?action=uopb_precio&b='+b64(d),{credentials:'same-origin'}).then(function(r){return r.json();}).then(function(x){if(pedido!==d){return;}
   if(!x||!x.ok){w.innerHTML='<p class="su" style="margin-top:8px">No pudimos leer el precio. Escríbelo aquí abajo.</p>';if(P.value===''){P.focus();}return;}
   S.uf=x.url||'';var t=tde(host(S.uf));if(t){S.t=t;}if(!S.precio||S.precio===auto){auto=+x.precio;P.value=miles(auto);ponP(auto);}
   w.innerHTML='<div class="pd">'+(x.imagen?'<img src="'+e(x.imagen)+'" alt="">':'')+'<div><b>'+e(x.titulo||'Producto')+'</b><span class="su">'+$m(x.precio)+' en '+e(tn(S.t))+' hace un momento'+(x.agotado?'. Aparece agotado':'')+'. Si ves otro precio, cámbialo.</span></div></div>';pinta();
  }).catch(function(){if(pedido===d){w.innerHTML='';}});}
 function cierra(){if(!en&&W.open){W.close();}}
 function sube(){O.scrollIntoView({block:'start',behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'auto':'smooth'});}
 function foco(s){var x=g(s);if(x){x.focus({preventScroll:true});}}

 var tm;W.addEventListener('input',function(v){var t=v.target;
  if(t===P){var c=P.value.length-P.selectionStart;P.value=miles(P.value);try{var i=Math.max(0,P.value.length-c);P.setSelectionRange(i,i);}catch(x){}ponP(num(P.value));res();}
  else if(t===G){var n=Math.pow(G.value/1000,2)*mx;n=n<1000?Math.round(n/10)*10:Math.round(n/50)*50;S.precio=n;P.value=n?miles(n):'';G.style.setProperty('--p',(G.value/10)+'%');res();}
  else if(t===U){clearTimeout(tm);var x=tde(host(des(U.value.trim())));if(x&&x!==S.t){S.t=x;pinta();}else{res();}tm=setTimeout(traer,450);}
  else if(t.classList.contains('ex')){t.value=miles(t.value);S.extra=num(t.value);res();}
  else if(t.dataset.f&&t.tagName==='INPUT'){t.value=miles(t.value);var y=S.op[S.oi];y[t.dataset.f]=num(t.value);res();}});
 W.addEventListener('change',function(v){var t=v.target;
  if(t.classList.contains('ot')&&t.value){S.t=t.value;pinta();foco('[data-t="'+S.t+'"]');}
  else if(t.classList.contains('ob')&&t.value){var b=t.value;S.b=S.b.concat(b);guarda(S.b);pinta();foco('[data-b="'+b+'"]');}
  else if(t.classList.contains('di')){S.dia=t.value;pinta();}
  else if(t.dataset.f==='msi'){S.op[S.oi].msi=+t.value;res();}});
 W.addEventListener('click',function(v){if(v.target===W){return cierra();}var t=v.target.closest('button');if(!t){return;}var d=t.dataset;
  if(t.classList.contains('x')){cierra();}
  else if(t===Q){sube();}
  else if(d.tab){S.tab=d.tab;pinta();foco('.tb [data-tab='+d.tab+']');}
  else if(d.t!=null){S.t=S.t===d.t?'':d.t;S.sel=null;pinta();foco('[data-t="'+d.t+'"]');}
  else if(d.b!=null){if(!d.b){S.b=[];}else{var i=S.b.indexOf(d.b);if(i>=0){S.b.splice(i,1);}else{S.b.push(d.b);}}S.sel=null;guarda(S.b);pinta();foco('[data-b="'+d.b+'"]');}
  else if(d.m!=null){S.m=d.m===''?null:+d.m;pinta();foco('.ms [data-m="'+d.m+'"]');}
  else if(d.sel){S.sel=d.sel;res();if(en||innerWidth<=860){sube();}else{O.scrollTop=0;}foco('[data-sel="'+d.sel+'"]');}
  else if(d.oi!=null){S.oi=+d.oi;pinta();foco('.op [data-oi="'+d.oi+'"]');}
  else if('mas' in d){S.op.push({tipo:'luego',modo:'p',val:0,tope:0,min:0,msi:0});S.oi=S.op.length-1;pinta();foco('.op [data-oi="'+S.oi+'"]');}
  else if('qui' in d){S.op.splice(S.oi,1);S.oi=0;pinta();foco('.op [data-oi="0"]');}
  else if(d.tipo||d.modo){var k=d.tipo?'tipo':'modo';S.op[S.oi][k]=d[k];pinta();foco('[data-'+k+'="'+d[k]+'"]');}
  else if(d.cod){copia(d.cod,function(){t.classList.add('ok');t.innerHTML=ic('ok')+'<span>Copiado: '+e(d.cod)+'</span>';});}
  else if('com' in d){var tx=(S.txt||'')+' Haz tu cuenta: '+C.comp;if(navigator.share){navigator.share({text:tx}).catch(function(){});}else{copia(tx,function(){t.innerHTML=ic('ok')+'Copiado, pégalo donde quieras';});}}});
 function copia(x,f){var h=function(){var a=document.createElement('textarea');a.value=x;W.appendChild(a);a.select();try{document.execCommand('copy');f();}catch(y){}a.remove();};if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(x).then(f,h);}else{h();}}

 if(pre){if(pre.url){U.value=pre.url;}if(pre.tienda&&C.tiendas[pre.tienda]){S.t=pre.tienda;}else if(pre.url){S.t=tde(host(des(pre.url)));}if(+pre.precio){auto=+pre.precio;P.value=miles(auto);}}
 ponP(num(P.value));if(!nv){S.tab='mia';}pinta();if(pre&&pre.url&&!pre.quieto){traer();}
 if(!en){if('IntersectionObserver' in window){new IntersectionObserver(function(x){Q.classList.toggle('v',x[0].isIntersecting);},{root:null,rootMargin:'0px 0px -140px 0px'}).observe(O);}
  var ov=document.documentElement.style.overflow;W.addEventListener('close',function(){document.documentElement.style.overflow=ov;var h=R.getRootNode().host;h.remove();if(UOPC_api.f&&UOPC_api.f.focus){UOPC_api.f.focus();}});
  document.documentElement.style.overflow='hidden';W.showModal();foco('#uopc-h');}
}
/* cuadro en la oferta: las mejores tarjetas para ese precio */
function tabla(el){
 var pr=+el.dataset.precio,t=el.dataset.tienda,F=M.mejores(C.promos,Object.keys(C.bancos),{tienda:t,precio:pr,dia:hoy(),msi:null}).filter(function(f){return [f.cup,f.bon].some(function(r){return r&&!r.p.gen;})&&![f.cup,f.bon].some(function(r){return r&&r.p.max&&pr>r.p.max;});});
 if(!F.length){el.remove();return;}var R=raiz(el);
 R.innerHTML='<div class="T"><h3>Con tu tarjeta puede salir en menos</h3><p class="su">Promos bancarias vigentes hoy en '+e(tn(t))+', sobre '+$m(pr)+'</p><div style="margin-top:6px">'+F.slice(0,3).map(function(f){var p=[f.cup,f.bon].filter(Boolean),n=p.some(function(r){return r.p.nuevo;});return '<button type="button" class="l1" data-ab="'+f.banco+'"><span><b>'+e(C.bancos[f.banco])+'</b>'+e(p.map(que).join(' + '))+' · '+e(pz(f.msi))+(n?' · clientes nuevos':'')+' · '+vence(p[0].p.d[1])+'</span><b>'+(f.conf?'<small>hasta</small>':'')+'−'+$m(f.tot)+'<small>queda en '+$m(f.final)+'</small></b></button>';}).join('')+'</div><button type="button" class="cta" data-ab="">Calcular con mi tarjeta</button><p class="pie">Cálculo para orientarte. Revisa los términos en tu banco o tienda.</p></div>';
 R.addEventListener('click',function(v){var b=v.target.closest('[data-ab]');if(b){UOPC_api.f=b;abrir({url:el.dataset.url,precio:pr,tienda:t});}});}
var UOPC_api={f:null};
function abrir(pre){if(document.getElementById('uopc-v')){return;}var h=document.createElement('div');h.id='uopc-v';document.body.appendChild(h);calc(raiz(h),pre||null);}
window.UOPC_abrir=abrir;window.UOPB_modal=abrir;
function ini(){document.querySelectorAll('.uopc-t').forEach(function(x){try{tabla(x);}catch(y){x.remove();}});document.querySelectorAll('.uopc-aqui').forEach(function(x){calc(raiz(x),{tienda:x.dataset.tienda},1);});}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',ini);}else{ini();}
})();
UOPCFIN;
}
function uopc_fab_css() { return <<<'UOPCFIN'
html body .uopb-fab.uopc-f{all:unset;box-sizing:border-box;position:fixed!important;z-index:8980;left:18px;bottom:22px;transform:none!important;display:flex;align-items:center;height:62px;padding:0;border-radius:31px;background:#fff;color:#12234A;box-shadow:0 1px 2px rgba(24,40,84,.08),0 8px 24px rgba(24,40,84,.2);cursor:pointer;font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",Roboto,sans-serif}html body .uopb-fab.uopc-f.dr{left:auto;right:18px;flex-direction:row-reverse}.uopc-f:focus-visible{outline:3px solid #2A56C6!important;outline-offset:3px!important}.uopc-f i{position:relative;flex:none;width:62px;height:62px;border-radius:50%;display:grid;place-items:center;background:radial-gradient(circle at 50% 30%,#2B4C93,#12234A 72%);box-shadow:inset 0 0 0 3px #fff}.uopc-f svg{width:30px;height:30px;display:block;fill:none;stroke:#fff;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}.uopc-f em{position:absolute;top:-3px;right:-3px;min-width:22px;height:22px;padding:0 5px;box-sizing:border-box;border-radius:11px;background:#FFC72E;color:#12234A;font:700 12.5px/22px -apple-system,"Segoe UI",Roboto,sans-serif;text-align:center;box-shadow:0 0 0 2px #fff}.uopc-f span{overflow:hidden;white-space:nowrap;max-width:0;opacity:0;font-size:15px;font-weight:700;line-height:1.2;letter-spacing:-.01em;transition:max-width .3s ease,opacity .2s,padding .3s}.uopc-f span small{display:block;font-size:12.5px;font-weight:500;color:#5C6883}.uopc-f.a span,.uopc-f:focus-visible span{max-width:200px;opacity:1;padding:0 22px 0 12px}@media(hover:hover){.uopc-f:hover span{max-width:200px;opacity:1;padding:0 22px 0 12px}}@media(max-width:1023px){html body .uopb-fab.uopc-f{left:12px;height:52px;bottom:calc(98px + env(safe-area-inset-bottom))}html body .uopb-fab.uopc-f.dr{left:auto;right:12px}.uopc-f i{width:52px;height:52px}.uopc-f svg{width:26px;height:26px}}@media(prefers-reduced-motion:reduce){.uopc-f span{transition:none}}
UOPCFIN;
}
function uopc_fab_js() { return <<<'UOPCFIN'
(function(){var F=__F__,S=__S__,B=__B__,E=__E__,Z=__Z__,d;try{d=new Intl.DateTimeFormat('en-CA',{timeZone:'America/Mexico_City',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date()).slice(0,10);}catch(e){d=new Date().toISOString().slice(0,10);}
if(Z){d=Z;}var ev=E.filter(function(x){return x[0]<=d&&x[1]>=d;})[0],ver=B==='siempre'||(B==='auto'&&!!ev);
var v0={},n=(F.forEach(function(x){if(x[0]<=d&&x[1]>=d){v0[x[2]]=1;}}),Object.keys(v0).length),c=0;
function abre(pre){if(window.UOPC_abrir){return window.UOPC_abrir(pre);}if(c){return;}c=1;var s=document.createElement('script');s.src=S;s.onload=function(){c=0;window.UOPC_abrir&&window.UOPC_abrir(pre);};s.onerror=function(){c=0;};document.head.appendChild(s);}
window.UOPB_abrir=abre;
addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href$="#promos-bancarias"]');if(!a||e.ctrlKey||e.metaKey||e.shiftKey){return;}e.preventDefault();abre(a.dataset.precio?{url:a.dataset.url,precio:a.dataset.precio,tienda:a.dataset.tienda}:datos());},true);
function datos(){var t=document.querySelector('.uopc-t');return t?{url:t.dataset.url,precio:t.dataset.precio,tienda:t.dataset.tienda}:null;}
function pon(){if(/^#promos-bancarias/.test(location.hash)){abre(datos());}
if(!ver||document.querySelector('.uopb-fab,.uopc-aqui')){return;}var b=document.createElement('button');b.type='button';b.className='uopb-fab uopc-f';b.setAttribute('aria-label','Calcula cuánto ahorras con tu tarjeta.'+(n?' '+n+(n===1?' promo':' promos')+' hoy':''));b.setAttribute('aria-haspopup','dialog');
b.innerHTML='<i aria-hidden="true"><svg viewBox="0 0 30 30" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3.500" y="7" width="23" height="16.500" rx="3.500"/><path d="M3.500 12.200h23" stroke="#FFC72E" stroke-width="3"/><path d="M12 19.700l5.500-4M12.600 16.300v.01M17 19.300v.01" stroke="#FFC72E"/></svg>'+(n?'<em>'+n+'</em>':'')+'</i><span aria-hidden="true">Calcula tu ahorro<small>'+(ev?ev[2]+(n?': '+n+(n===1?' promo':' promos'):''):n?n+(n===1?' promo':' promos')+' de bancos hoy':'Promos bancarias')+'</small></span>';
b.addEventListener('click',function(){b.classList.remove('a');abre(datos());});document.body.appendChild(b);
/* siempre del lado contrario a Balam */
var l=function(){var w=document.getElementById('balam-widget'),r=w&&w.getBoundingClientRect();b.classList.toggle('dr',!!(r&&r.width&&r.left+r.width/2<innerWidth/2));};l();setTimeout(l,1500);
var v;try{v=sessionStorage.getItem('uopc_v');sessionStorage.setItem('uopc_v','1');}catch(e){v=1;}
if(!v){setTimeout(function(){b.classList.add('a');var q=function(){b.classList.remove('a');removeEventListener('scroll',q);};setTimeout(q,6000);addEventListener('scroll',q,{passive:true});},900);}}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',pon);}else{pon();}})();
UOPCFIN;
}
}
