/**
 * UO-SALA v1.3.0 (31 dic 2026) · Sala de videos: Sergio ve los estilos y dice «Aprobado» o «No aprobado».
 * Sergio (28 dic, 00:37, voz): «crear una sección donde subas todos los que ya me tienes listos y yo te voy dando ahí si aprobado o no aprobado para que tú sepas si armamos ese tipo de videos».
 * Página: /sala-videos/ (solo administradores). Aprobar es el visto bueno al ESTILO.
 * v1.2.0 (Sergio, 31 dic, 11:37: «estaba esperando que llegaran más a la sala… para aprobar o algo y para verlos antes»): todo video animado que se programa entra solo a la Sala, con su fecha y arriba; «No aprobado» lo detiene en todas las redes (lo lee uocamp_plan_serie en 731). Los cupones del día (7xxx) no entran: salen a los 25 minutos.
 * Videos: se agregan en el repo uo-fabrica-videos, archivo sala/cola.json (cada hora, al abrir la página o con op=traer). El sitio no acepta archivos de nadie más.
 * Obra completa, una sola calificación (Sergio, 29 dic, 16:08: «para qué los quiero volver a ver si ya vi todo el video completo… yo pueda calificar solo una vez»): un capítulo o clip lleva "de":"<id de la obra>" en la cola y no se enseña mientras la obra esté; la respuesta de la obra vale para todos.
 * Respuestas: opción uosala_dec y copia en la biblioteca, areas/videos/estilos-aprobados.json, para que las tareas la lean.
 * admin-ajax action=uosala: op=estado (lectura), op=traer, op=decidir. Solo administradores y con la cabecera X-UO-Sala. Apagar: uosala_off=1.
 */
if (!function_exists('uosala_traer')) {
define('UOSALA_RAIZ', 'https://raw.githubusercontent.com/vanyeuan19/uo-fabrica-videos/main/');
function uosala_dir() { $u = wp_upload_dir(); return array($u['basedir'] . '/uo-sala', $u['baseurl'] . '/uo-sala', $u['basedir'], $u['baseurl']); }
function uosala_datos() { $d = get_option('uosala_cola'); return is_array($d) ? $d + array('estilos' => array(), 'videos' => array()) : array('estilos' => array(), 'videos' => array()); }
function uosala_dec() { $d = get_option('uosala_dec'); return is_array($d) ? $d : array(); }
/* Un archivo del repo a uploads/uo-sala. Solo mp4 y jpg de verdad. */
function uosala_baja($ruta, $dest, $firma) {
    if (is_file($dest)) { return true; }
    $t = $dest . '.' . wp_rand() . '.tmp'; $r = wp_safe_remote_get(UOSALA_RAIZ . $ruta, array('timeout' => 120, 'stream' => true, 'filename' => $t));
    $ok = !is_wp_error($r) && wp_remote_retrieve_response_code($r) === 200 && is_file($t) && strpos((string) file_get_contents($t, false, null, 0, 16), $firma) !== false;
    if ($ok) { return rename($t, $dest); }
    if (is_file($t)) { unlink($t); }
    return false;
}
/* v1.3.0 (Sergio, 31 dic, 11:44: «si no se autoriza… entonces no debe salir»): lo animado que salga desde aquí necesita su «Aprobado». Volver a lo anterior: uosala_libre=1 */
define('UOSALA_DESDE', '2026-12-31 12:00');
function uosala_si() { $o = array(); $v = uosala_datos()['videos']; foreach (uosala_dec() as $id => $x) { if (($x['d'] ?? '') !== 'si') { continue; } foreach (array_merge(array($id), (array) ($v[$id]['par'] ?? array())) as $i) { if (ctype_digit((string) $i)) { $i = (int) $i; $o[$i >= 2001 && $i <= 2012 ? $i - 1120 : $i] = 1; } } } return $o; }
/* ¿puede salir este video animado? */
function uosala_puede($id, $t) { static $s = null; if ($id < 501 || $id > 899 || (string) $t < UOSALA_DESDE || get_option('uosala_libre') || get_option('uosala_off') === '1') { return true; } if ($s === null) { $s = uosala_si(); } return isset($s[$id]); }
/* ids que Sergio marcó «No aprobado» (la serie La llave azul está en la Sala como 2001-2012 y sale como 881-892) */
function uosala_no() { $o = array(); if (get_option('uosala_off') === '1') { return $o; } $v = uosala_datos()['videos']; foreach (uosala_dec() as $id => $x) { if (($x['d'] ?? '') !== 'no') { continue; } foreach (array_merge(array($id), (array) ($v[$id]['par'] ?? array())) as $i) { if (ctype_digit((string) $i)) { $i = (int) $i; $o[$i >= 2001 && $i <= 2012 ? $i - 1120 : $i] = 1; } } } return $o; }
/* cuándo sale, medido en el programa real */
function uosala_sale($t) { $k = strtotime($t . ' America/Cancun'); $h = wp_date('H:i', $k); return array($k, wp_date('Y-m-d', $k) === wp_date('Y-m-d') ? 'hoy a las ' . $h : (wp_date('Y-m-d', $k) === wp_date('Y-m-d', time() + DAY_IN_SECONDS) ? 'mañana a las ' . $h : 'el ' . wp_date('j \\d\\e F', $k) . ' a las ' . $h)); }
/* lo programado que nadie puso en cola.json entra solo; a lo que ya está se le pone su fecha real */
function uosala_programados($vs, $cola) {
    $s = get_option('uocamp_serie', array()); if (!is_array($s) || !function_exists('uocamp_media')) { return $vs; } $q = uosala_dec();
    foreach ($s as $id => $p) { $id = (int) $id; if ($id < 501 || $id > 899 || empty($p['t']) || !empty($p['off'])) { continue; } $k = $id >= 881 && $id <= 892 ? $id + 1120 : $id; list($t, $x) = uosala_sale($p['t']); $f = $t > time();
        if (isset($vs[$k])) { if ($t > time() - 60 * DAY_IN_SECONDS) { $vs[$k]['x'] = ($f ? (($q[$k]['d'] ?? '') === 'si' || uosala_puede($id, $p['t']) ? 'Sale ' : 'Si lo apruebas, sale ') : 'Salió ') . $x; if ($f) { $vs[$k]['f'] = $t; } } continue; }
        if (!$f || in_array((string) $k, array_map('strval', $cola), true) || !($u = uocamp_media('s' . $id))) { continue; }
        $vs[$k] = array('t' => sanitize_text_field($p['yt_titulo'] ?? 'Video ' . $id), 'e' => 'programado', 'x' => 'Si lo apruebas, sale ' . $x, 's' => 0, 'a' => 0, 'v' => $u, 'p' => (string) uocamp_media('s' . $id . 'h'), 'f' => $t); }
    return $vs;
}
function uosala_traer() {
    $r = wp_safe_remote_get(UOSALA_RAIZ . 'sala/cola.json?t=' . time(), array('timeout' => 20)); $j = is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200 ? null : json_decode(wp_remote_retrieve_body($r), true);
    if (!is_array($j) || empty($j['videos']) || !is_array($j['videos'])) { return array('ok' => false, 'error' => 'no se pudo leer sala/cola.json'); }
    list($dir, $url, $ub, $uu) = uosala_dir(); wp_mkdir_p($dir); $es = array(); $vs = array(); $falta = array();
    foreach ((array) ($j['estilos'] ?? array()) as $k => $e) { $k = sanitize_key($k); if ($k !== '') { $es[$k] = array('n' => sanitize_text_field($e['n'] ?? $k), 'd' => sanitize_text_field($e['d'] ?? '')); } }
    $ids = array_map(function ($v) { return sanitize_key($v['id'] ?? ''); }, $j['videos']); $par = array();
    foreach ($j['videos'] as $v) {
        $id = sanitize_key($v['id'] ?? ''); $de = sanitize_key($v['de'] ?? ''); if ($de !== '' && $de !== $id && in_array($de, $ids, true)) { $par[$de][] = $id; continue; } $ar = (string) ($v['mp4'] ?? ''); if ($id === '' || !preg_match('#^(sitio:|repo:)([A-Za-z0-9_\-/]+(?:\.[A-Za-z0-9_\-]+)*\.mp4)$#', $ar, $m) || strpos($ar, '..') !== false) { $falta[] = $id ?: '?'; continue; }
        if ($m[1] === 'sitio:') { $f = $ub . '/' . $m[2]; $u = $uu . '/' . $m[2]; if (!is_file($f)) { $falta[] = $id; continue; } }
        else { $h = substr(md5($m[2] . '|' . (string) ($v['v'] ?? 1)), 0, 6); $f = "$dir/$id-$h.mp4"; $u = "$url/$id-$h.mp4"; if (!uosala_baja($m[2], $f, 'ftyp')) { $falta[] = $id; continue; } }
        $p = ''; $im = (string) ($v['img'] ?? ''); if ($im !== '' && preg_match('#^[A-Za-z0-9_\-/]+\.jpg$#', $im)) { $h = substr(md5($im . '|' . (string) ($v['v'] ?? 1)), 0, 6); if (uosala_baja($im, "$dir/$id-$h.jpg", "\xFF\xD8")) { $p = "$url/$id-$h.jpg"; } }
        $vs[$id] = array('t' => sanitize_text_field($v['titulo'] ?? $id), 'e' => sanitize_key($v['estilo'] ?? 'otros'), 'x' => sanitize_text_field($v['estado'] ?? ''), 's' => (int) ($v['seg'] ?? 0), 'a' => !empty($v['ancho']) ? 1 : 0, 'v' => $u, 'p' => $p);
    }
    foreach ($par as $k => $l) { if (isset($vs[$k])) { $vs[$k]['par'] = $l; } }
    if ($vs) { $vs = uosala_programados($vs, $ids); $es += array('programado' => array('n' => 'Nuevos, ya con fecha', 'd' => 'Solo salen los que marques «Aprobado».')); }
    if ($vs) { update_option('uosala_cola', array('estilos' => $es, 'videos' => $vs, 'cuando' => wp_date('Y-m-d H:i')), false); uosala_copia(); }
    set_transient('uosala_hecho', 1, 10 * MINUTE_IN_SECONDS);
    return array('ok' => true, 'videos' => count($vs), 'faltan' => $falta);
}
/* Un estilo queda aprobado si tiene algún sí y ningún no; con sí y no a la vez es «mixto» y hay que leer las notas. */
function uosala_resumen() {
    $d = uosala_datos(); $q = uosala_dec(); $o = array();
    foreach ($d['videos'] as $id => $v) {
        $k = $v['e']; if (!isset($o[$k])) { $o[$k] = array('estilo' => $d['estilos'][$k]['n'] ?? $k, 'estado' => 'sin ver', 'videos' => array()); }
        $o[$k]['videos'][] = array('id' => (string) $id, 'titulo' => $v['t'], 'respuesta' => $q[$id]['d'] ?? '', 'nota' => $q[$id]['n'] ?? '', 'cuando' => $q[$id]['t'] ?? '') + (empty($v['par']) ? array() : array('vale_para' => $v['par']));
    }
    foreach ($o as $k => $x) { $r = array_column($x['videos'], 'respuesta'); $s = in_array('si', $r, true); $n = in_array('no', $r, true); $o[$k]['estado'] = $s && $n ? 'mixto' : ($s ? 'aprobado' : ($n ? 'no aprobado' : 'sin ver')); }
    return $o;
}
function uosala_copia() {
    if (!function_exists('uoag_escribir') || !function_exists('uoag_doc')) { return false; }
    $ru = 'areas/videos/estilos-aprobados.json'; $t = wp_json_encode(array('nota' => 'Lo escribe el sitio con las respuestas de Sergio en /sala-videos/. Aprobado = se pueden armar videos de ese estilo. No autoriza publicar un video concreto.', 'estilos' => uosala_resumen()), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $d = uoag_doc($ru); if ($d && (string) $d['contenido'] === $t) { return true; }
    $r = uoag_escribir(array('nivel' => 3, 'agente' => 'sitio'), 'sitio-sala', $ru, $t, $d ? (int) $d['version'] : 0, 'respuestas de Sergio en la sala de videos (lo escribe el sitio)', 'Estilos de video aprobados por Sergio', true);
    return is_array($r) && !empty($r['ok']);
}
add_action('init', function () { if (get_option('uosala_off') !== '1' && !wp_next_scheduled('uosala_hora')) { wp_schedule_event(time() + 900, 'hourly', 'uosala_hora'); } });
add_action('uosala_hora', function () { if (get_option('uosala_off') !== '1') { uosala_traer(); } });
add_action('wp_ajax_uosala', function () {
    nocache_headers();
    if (!current_user_can('manage_options') || ($_SERVER['HTTP_X_UO_SALA'] ?? '') !== '1' || get_option('uosala_off') === '1') { wp_send_json(array('ok' => false, 'error' => 'sin permiso'), 403); }
    $op = sanitize_key($_REQUEST['op'] ?? 'estado');
    if ($op === 'traer') { wp_send_json(uosala_traer()); }
    if ($op === 'decidir') {
        if (!wp_verify_nonce((string) ($_POST['n'] ?? ''), 'uosala')) { wp_send_json(array('ok' => false, 'error' => 'recarga la página'), 403); }
        $id = sanitize_key($_POST['id'] ?? ''); $d = sanitize_key($_POST['d'] ?? ''); $v = uosala_datos()['videos']; if (!isset($v[$id]) || !in_array($d, array('si', 'no', ''), true)) { wp_send_json(array('ok' => false, 'error' => 'dato no válido'), 400); }
        $q = uosala_dec(); $nota = mb_substr(sanitize_textarea_field(wp_unslash($_POST['nota'] ?? '')), 0, 600);
        if ($d === '' && $nota === '') { unset($q[$id]); } else { $q[$id] = array('d' => $d, 'n' => $nota, 'e' => $v[$id]['e'], 't' => wp_date('Y-m-d H:i')); }
        update_option('uosala_dec', $q, false); wp_send_json(array('ok' => true, 'copia' => uosala_copia(), 'estilo' => uosala_resumen()[$v[$id]['e']]['estado']));
    }
    wp_send_json(array('ok' => true, 'estilos' => uosala_resumen(), 'traido' => uosala_datos()['cuando'] ?? ''));
});
add_action('template_redirect', function () {
    if (trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') !== 'sala-videos' || get_option('uosala_off') === '1') { return; }
    nocache_headers(); header('X-Robots-Tag: noindex, nofollow'); if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
    if (!is_user_logged_in()) { wp_safe_redirect(home_url('/entrar/?ir=/sala-videos/')); exit; /* nunca wp_login_url: enseñaría la entrada de administrador */ }
    if (!current_user_can('manage_options')) { return; }
    if (!get_transient('uosala_hecho')) { set_transient('uosala_hecho', 1, 10 * MINUTE_IN_SECONDS); wp_schedule_single_event(time(), 'uosala_hora'); }
    global $wp_query; if ($wp_query) { $wp_query->is_404 = false; } status_header(200); header('Content-Type: text/html; charset=utf-8');
    $d = uosala_datos(); $q = uosala_dec(); $g = array(); foreach ($d['videos'] as $id => $v) { $g[$v['e']][$id] = $v; }
    $rs = uosala_resumen(); $tot = count($d['videos']); $resp = count(array_filter($d['videos'], function ($k) use ($q) { return !empty($q[$k]['d']); }, ARRAY_FILTER_USE_KEY));
    ?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Sala de videos</title><style>
*{box-sizing:border-box}body{margin:0;background:#f5f5f7;color:#1d1d1f;font:17px/1.45 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;-webkit-text-size-adjust:100%}button,textarea{font:inherit;color:inherit}
header{position:sticky;top:0;z-index:5;background:#fff;border-bottom:1px solid #dcdce0;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px}h1{font-size:20px;margin:0}#cuenta{color:#5b5b61;font-size:16px;white-space:nowrap}
main{max-width:1080px;margin:0 auto;padding:18px 18px 70px}.int{margin:0 0 6px;max-width:62ch}section{margin:34px 0 0}h2{font-size:23px;line-height:1.2;margin:0}.sub{margin:4px 0 14px;color:#5b5b61;max-width:62ch}.est{display:inline-block;margin:6px 0 0;font-size:15px;font-weight:600}.est[data-e=aprobado]{color:#0a7a3d}.est[data-e="no aprobado"]{color:#c0271a}.est[data-e=mixto]{color:#8a5a00}.est[data-e="sin ver"]{color:#5b5b61;font-weight:400}
.r{display:grid;grid-template-columns:1fr;gap:18px}@media(min-width:720px){.r{grid-template-columns:repeat(auto-fill,minmax(320px,1fr))}}.v{background:#fff;border-radius:18px;overflow:hidden;border:2px solid #fff}.v[data-d=si]{border-color:#1a9c55}.v[data-d=no]{border-color:#d5392b}
.m{background:#111;position:relative}.m video{display:block;width:100%;aspect-ratio:9/16;max-height:72vh;object-fit:contain;background:#111}.v.a .m video{aspect-ratio:16/9}
.c{padding:14px 16px 16px}h3{font-size:18px;line-height:1.3;margin:0}.x{margin:4px 0 14px;color:#5b5b61;font-size:15px}.b{display:grid;grid-template-columns:1fr 1fr;gap:10px}.b button{min-height:54px;border-radius:14px;border:0;font-weight:600;background:#ececf0}.b button:active{transform:scale(.98)}.b [data-d=si][aria-pressed=true]{background:#137a40;color:#fff}.b [data-d=no][aria-pressed=true]{background:#c0271a;color:#fff}
textarea{width:100%;margin-top:10px;min-height:52px;border:1px solid #cfcfd6;border-radius:12px;padding:12px;font-size:16px;background:#fff;resize:vertical}.g{min-height:22px;font-size:15px;color:#5b5b61;margin:6px 0 0}.g.mal{color:#c0271a}:focus-visible{outline:3px solid #2b6cff;outline-offset:2px}.vac{padding:40px 0}[hidden]{display:none!important}.tab{display:flex;gap:8px;overflow-x:auto;padding:10px 0 4px;scrollbar-width:none}.tab button{min-height:44px;padding:0 16px;border:0;border-radius:22px;background:#e3e3e8;white-space:nowrap;font-weight:600}.tab button[aria-pressed=true]{background:#1d1d1f;color:#fff}#av{position:fixed;left:16px;right:16px;bottom:calc(18px + env(safe-area-inset-bottom));max-width:440px;margin:0 auto;background:#1d1d1f;color:#fff;border-radius:16px;padding:8px 8px 8px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;z-index:9}#av button{min-height:44px;border:0;border-radius:12px;padding:0 16px;background:#fff;color:#1d1d1f;font-weight:600}
</style></head><body><header><h1>Sala de videos</h1><span id="cuenta"></span></header><main><p class="int">Mira cada video antes de que salga. Solo se publica si marcas «Aprobado», y también quiere decir que puedo armar más así. Sin respuesta o con «No aprobado» no sale en ninguna red. Las series y películas se ven completas y se califican una sola vez. También puedes oír el <a href="/sala-voces/">banco de voces</a>.</p><div class="tab" role="group" aria-label="Qué videos ver"><button type="button" data-ver="" aria-pressed="true">Por ver</button><button type="button" data-ver="si" aria-pressed="false">Aprobados</button><button type="button" data-ver="no" aria-pressed="false">No aprobados</button></div><p class="vac" id="nada" hidden></p><div id="av" role="status" hidden><span></span><button type="button">Deshacer</button></div><?php
    if (!$g) { echo '<p class="vac">Todavía no hay videos cargados. Vuelve a abrir la página en unos minutos.</p>'; }
    foreach (array_unique(array_merge(array('programado'), array_keys($d['estilos']), array_keys($g))) as $k) {
        if (empty($g[$k])) { continue; } $e = $d['estilos'][$k] ?? array('n' => $k, 'd' => ''); $st = $rs[$k]['estado'];
        echo '<section data-k="' . esc_attr($k) . '"><h2>' . esc_html($e['n']) . '</h2><p class="sub">' . esc_html($e['d']) . '<br><span class="est" data-e="' . esc_attr($st) . '"></span></p><div class="r">';
        foreach ($g[$k] as $id => $v) {
            $r = $q[$id] ?? array('d' => '', 'n' => ''); $du = $v['s'] ? ($v['s'] < 60 ? $v['s'] . ' s' : intdiv($v['s'], 60) . ' min' . ($v['s'] % 60 ? ' ' . $v['s'] % 60 . ' s' : '')) : '';
            echo '<article class="v' . ($v['a'] ? ' a' : '') . '" data-id="' . esc_attr($id) . '" data-d="' . esc_attr($r['d']) . '"><div class="m"><video controls playsinline preload="none" src="' . esc_url($v['v']) . '"' . ($v['p'] ? ' poster="' . esc_url($v['p']) . '"' : '') . '></video></div><div class="c"><h3>' . esc_html($v['t']) . '</h3><p class="x">' . esc_html(implode('. ', array_filter(array($du, $v['x'])))) . '</p><div class="b"><button type="button" data-d="si" aria-pressed="' . ($r['d'] === 'si' ? 'true' : 'false') . '">Aprobado</button><button type="button" data-d="no" aria-pressed="' . ($r['d'] === 'no' ? 'true' : 'false') . '">No aprobado</button></div><textarea rows="1" placeholder="Nota, si quieres: qué cambiarías" aria-label="Nota para ' . esc_attr($v['t']) . '">' . esc_textarea($r['n']) . '</textarea><p class="g" role="status"></p></div></article>';
        }
        echo '</div></section>';
    }
    ?></main><script>
(function(){var N=<?php echo wp_json_encode(wp_create_nonce('uosala')); ?>,A=<?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,T={aprobado:'Estilo aprobado','no aprobado':'Estilo no aprobado',mixto:'Unos sí y otros no: leeré tus notas','sin ver':'Sin respuesta todavía'};
var VE='',av=document.getElementById('av'),ta=0,TV={'':'Por ver',si:'Aprobados',no:'No aprobados'};
function cuenta(){var v=document.querySelectorAll('.v'),n={'':0,si:0,no:0};v.forEach(function(x){n[x.dataset.d]++;x.hidden=x.dataset.d!==VE;if(x.hidden)x.querySelector('video').pause()});document.querySelectorAll('section').forEach(function(s){s.hidden=!s.querySelector('.v:not([hidden])')});document.querySelectorAll('[data-ver]').forEach(function(b){b.textContent=TV[b.dataset.ver]+' ('+n[b.dataset.ver]+')';b.setAttribute('aria-pressed',String(b.dataset.ver===VE))});var na=document.getElementById('nada');na.hidden=n[VE]>0||!v.length;na.textContent=VE===''?'Ya respondiste todos. Aquí aparecerán los videos nuevos.':'No hay videos aquí.';document.getElementById('cuenta').textContent=(n.si+n.no)+' de '+v.length+' respondidos';document.querySelectorAll('.est').forEach(function(e){e.textContent=T[e.dataset.e]||''})}
document.querySelectorAll('[data-ver]').forEach(function(b){b.onclick=function(){VE=b.dataset.ver;cuenta();scrollTo(0,0)}});
function aviso(v,a,d){clearTimeout(ta);av.firstElementChild.textContent=d==='si'?'Aprobado':d==='no'?'No aprobado':'Volvió a «Por ver»';av.lastElementChild.onclick=function(){av.hidden=true;manda(v,a,1)};av.hidden=false;ta=setTimeout(function(){av.hidden=true},7000)}
cuenta();
function manda(v,d,q){var an=v.dataset.d;var g=v.querySelector('.g'),f=new FormData();f.append('n',N);f.append('id',v.dataset.id);f.append('d',d);f.append('nota',v.querySelector('textarea').value);g.className='g';g.textContent='Guardando…';
return fetch(A+'?action=uosala&op=decidir',{method:'POST',body:f,credentials:'same-origin',headers:{'X-UO-Sala':'1'}}).then(function(r){return r.json()}).then(function(j){if(!j.ok)throw new Error(j.error||'');v.dataset.d=d;v.querySelectorAll('.b button').forEach(function(b){b.setAttribute('aria-pressed',String(b.dataset.d===d))});v.closest('section').querySelector('.est').dataset.e=j.estilo;cuenta();g.textContent='Guardado';if(an!==d&&!q)aviso(v,an,d)}).catch(function(){g.className='g mal';g.textContent='No se guardó. Recarga la página e inténtalo otra vez.'})}
document.querySelectorAll('.v').forEach(function(v){v.querySelectorAll('.b button').forEach(function(b){b.onclick=function(){manda(v,v.dataset.d===b.dataset.d?'':b.dataset.d)}});v.querySelector('textarea').onchange=function(){manda(v,v.dataset.d)};v.querySelector('video').onplay=function(){var a=this;document.querySelectorAll('video').forEach(function(o){if(o!==a)o.pause()})}});
})();</script></body></html><?php
    exit;
}, 1);
add_action('admin_menu', function () { add_management_page('Sala de videos', 'Sala de videos', 'manage_options', 'uo-sala', function () { echo '<div class="wrap"><h1>Sala de videos</h1><p>Donde Sergio aprueba los estilos de video.</p><p><a class="button button-primary" href="' . esc_url(home_url('/sala-videos/')) . '">Abrir la sala</a></p></div>'; }); });
}
