/**
 * UO-SALA-VOCES v1.0.1 (28 dic 2026) · Banco de voces: catálogo para oír las voces propias. La voz de cada video la elige Claude; Sergio solo marca «No» si una no le gusta.
 * Sergio (28 dic, 13:48, voz): «quiero que me llenes el repositorio de muchísimas voces para no siempre estar usando las de luz… que tengamos una variedad de voces para cualquier tipo de video».
 * Página: /sala-voces/ (solo administradores). Las voces se crean solas en el repo uo-fabrica-videos, carpeta historias3d/banco (LEEME.md); aquí se traen indice.json y las muestras oir/<id>.mp3 cada hora.
 * Respuestas: opción uosalav_dec y copia en la biblioteca, areas/videos/voces-aprobadas.json. Aquí nada se publica.
 * admin-ajax action=uosalav: op=estado, op=traer, op=decidir. Solo administradores y con la cabecera X-UO-Sala. Apagar: uosalav_off=1.
 */
if (!function_exists('uosalav_traer')) {
define('UOSALAV_RAIZ', 'https://raw.githubusercontent.com/vanyeuan19/uo-fabrica-videos/main/historias3d/banco/');
function uosalav_datos() { $d = get_option('uosalav_voces'); return is_array($d) ? $d : array(); }
function uosalav_dec() { $d = get_option('uosalav_dec'); return is_array($d) ? $d : array(); }
/* Trae el índice y las muestras nuevas (como mucho 45 por vuelta). Solo mp3 de verdad. */
function uosalav_traer() {
    $r = wp_safe_remote_get(UOSALAV_RAIZ . 'indice.json?t=' . time(), array('timeout' => 20)); $j = is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200 ? null : json_decode(wp_remote_retrieve_body($r), true);
    if (!is_array($j) || !$j) { return array('ok' => false, 'error' => 'todavía no hay índice'); }
    $up = wp_upload_dir(); $dir = $up['basedir'] . '/uo-sala/voces'; wp_mkdir_p($dir); $o = array(); $n = 0; $fal = array();
    foreach ($j as $v) {
        $id = (string) ($v['id'] ?? ''); if (!preg_match('/^[a-z0-9]{2,30}$/', $id)) { continue; }
        $a = $id . '-' . substr(md5($id . '|' . ($v['toma'] ?? 0) . '|' . ($v['hz'] ?? 0) . '|' . ($v['dur'] ?? 0)), 0, 8) . '.mp3'; $f = "$dir/$a";
        if (!is_file($f)) {
            if ($n >= 45) { $fal[] = $id; continue; } $n++;
            $x = wp_safe_remote_get(UOSALAV_RAIZ . "oir/$id.mp3", array('timeout' => 20)); $b = is_wp_error($x) || wp_remote_retrieve_response_code($x) !== 200 ? '' : wp_remote_retrieve_body($x);
            if (strlen($b) < 4000 || strlen($b) > 900000 || !(strncmp($b, 'ID3', 3) === 0 || (ord($b[0]) === 0xFF && (ord($b[1]) & 0xE0) === 0xE0)) || !file_put_contents($f, $b)) { $fal[] = $id; continue; }
            usleep(150000);
        }
        $o[$id] = array('n' => sanitize_text_field($v['nombre'] ?? $id), 'g' => sanitize_text_field($v['grupo'] ?? 'Otras'), 'e' => sanitize_text_field($v['es'] ?? ''), 'm' => sanitize_text_field($v['muestra'] ?? ''), 's' => (int) round((float) ($v['dur'] ?? 0)), 'a' => $a);
    }
    if ($o) { update_option('uosalav_voces', $o, false); uosalav_copia(); } if ($fal && !wp_next_scheduled('uosalav_mas')) { wp_schedule_single_event(time() + 120, 'uosalav_mas'); }
    set_transient('uosalav_hecho', 1, 10 * MINUTE_IN_SECONDS); return array('ok' => true, 'voces' => count($o), 'faltan' => $fal);
}
function uosalav_copia() {
    if (!function_exists('uoag_escribir') || !function_exists('uoag_doc')) { return false; }
    $q = uosalav_dec(); $s = array('me_gusta' => array(), 'no' => array(), 'sin_oir' => array());
    foreach (uosalav_datos() as $id => $v) { $r = $q[$id] ?? array('d' => '', 'n' => ''); $s[$r['d'] === 'si' ? 'me_gusta' : ($r['d'] === 'no' ? 'no' : 'sin_oir')][$id] = $v['n'] . ' (' . $v['g'] . '): ' . $v['e'] . ($r['n'] !== '' ? ' | Nota: ' . $r['n'] : ''); }
    $ru = 'areas/videos/voces-aprobadas.json'; $t = wp_json_encode(array('nota' => 'Lo escribe el sitio con las respuestas de Sergio en /sala-voces/. Para un video, primero las que le gustan; las del «no» no se usan. Uso: "banco":"<id>" en el reparto.', 'voces' => $s), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $d = uoag_doc($ru); if ($d && (string) $d['contenido'] === $t) { return true; }
    $r = uoag_escribir(array('nivel' => 3, 'agente' => 'sitio'), 'sitio-sala', $ru, $t, $d ? (int) $d['version'] : 0, 'respuestas de Sergio en el banco de voces (lo escribe el sitio)', 'Voces que le gustan a Sergio', true); return is_array($r) && !empty($r['ok']);
}
add_action('init', function () { if (get_option('uosalav_off') !== '1' && !wp_next_scheduled('uosalav_hora')) { wp_schedule_event(time() + 600, 'hourly', 'uosalav_hora'); } });
foreach (array('uosalav_hora', 'uosalav_mas') as $uosalav_h) { add_action($uosalav_h, function () { if (get_option('uosalav_off') !== '1') { uosalav_traer(); } }); }
add_action('wp_ajax_uosalav', function () {
    nocache_headers();
    if (!current_user_can('manage_options') || ($_SERVER['HTTP_X_UO_SALA'] ?? '') !== '1' || get_option('uosalav_off') === '1') { wp_send_json(array('ok' => false, 'error' => 'sin permiso'), 403); }
    $op = sanitize_key($_REQUEST['op'] ?? 'estado'); if ($op === 'traer') { wp_send_json(uosalav_traer()); }
    if ($op === 'decidir') {
        if (!wp_verify_nonce((string) ($_POST['n'] ?? ''), 'uosalav')) { wp_send_json(array('ok' => false, 'error' => 'recarga la página'), 403); }
        $id = sanitize_key($_POST['id'] ?? ''); $d = sanitize_key($_POST['d'] ?? ''); if (!isset(uosalav_datos()[$id]) || !in_array($d, array('si', 'no', ''), true)) { wp_send_json(array('ok' => false, 'error' => 'dato no válido'), 400); }
        $q = uosalav_dec(); if ($d === '') { unset($q[$id]); } else { $q[$id] = array('d' => $d, 'n' => '', 't' => wp_date('Y-m-d H:i')); }
        update_option('uosalav_dec', $q, false); if (!wp_next_scheduled('uosalav_mas')) { wp_schedule_single_event(time() + 60, 'uosalav_mas'); } wp_send_json(array('ok' => true));
    }
    wp_send_json(array('ok' => true, 'voces' => count(uosalav_datos()), 'respuestas' => uosalav_dec()));
});
add_action('template_redirect', function () {
    if (trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') !== 'sala-voces' || get_option('uosalav_off') === '1') { return; }
    nocache_headers(); header('X-Robots-Tag: noindex, nofollow'); if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
    if (!is_user_logged_in()) { wp_safe_redirect(home_url('/entrar/?ir=/sala-voces/')); exit; }
    if (!current_user_can('manage_options')) { return; }
    if (!get_transient('uosalav_hecho')) { set_transient('uosalav_hecho', 1, 10 * MINUTE_IN_SECONDS); wp_schedule_single_event(time(), 'uosalav_hora'); }
    global $wp_query; if ($wp_query) { $wp_query->is_404 = false; } status_header(200); header('Content-Type: text/html; charset=utf-8');
    $q = uosalav_dec(); $up = wp_upload_dir(); $g = array(); foreach (uosalav_datos() as $id => $v) { $g[$v['g']][$id] = $v; }
    ?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Banco de voces</title><style>
*{box-sizing:border-box}body{margin:0;background:#f5f5f7;color:#1d1d1f;font:17px/1.45 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;-webkit-text-size-adjust:100%}button,select{font:inherit;color:inherit}[hidden]{display:none!important}
header{position:sticky;top:0;z-index:5;background:#fff;border-bottom:1px solid #dcdce0;padding:12px 18px}.h{max-width:900px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:12px}h1{font-size:20px;margin:0}#cuenta{color:#5b5b61;font-size:16px}
main{max-width:900px;margin:0 auto;padding:18px 18px 80px}.int{margin:0 0 10px;max-width:62ch}.tab{display:flex;gap:8px;overflow-x:auto;padding:6px 0;scrollbar-width:none}.tab button{min-height:44px;padding:0 16px;border:0;border-radius:22px;background:#e3e3e8;white-space:nowrap;font-weight:600}.tab button[aria-pressed=true]{background:#1d1d1f;color:#fff}.gr button{background:#fff;font-weight:400}.gr button[aria-pressed=true]{background:#ffe3d3;color:#7a2c00;font-weight:600}
h2{font-size:21px;margin:26px 0 10px}ul{list-style:none;margin:0;padding:0;background:#fff;border-radius:18px;overflow:hidden}.v{display:grid;grid-template-columns:56px 1fr;gap:4px 14px;padding:14px 16px;border-top:1px solid #ececf0;align-items:center}.v:first-child{border-top:0}.v.on{background:#fff6f0}
.p{width:56px;height:56px;border:0;border-radius:50%;background:#1d1d1f;padding:0;display:grid;place-items:center}.p svg{width:24px;height:24px;fill:#fff}.p .d{display:none}.on .p{background:#d9480f}.on .p .d{display:block}.on .p .t{display:none}
h3{font-size:18px;line-height:1.25;margin:0}.x{margin:2px 0 0;color:#5b5b61;font-size:15px}.b{grid-column:1/-1;display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px}.b button{min-height:48px;border:0;border-radius:14px;background:#ececf0;font-weight:600}.b [data-d=si][aria-pressed=true]{background:#137a40;color:#fff}.b [data-d=no][aria-pressed=true]{background:#c0271a;color:#fff}.q{grid-column:1/-1;margin:8px 0 0;font-size:15px;color:#3a3a3e}.g{grid-column:1/-1;margin:6px 0 0;color:#c0271a;font-size:15px}
@media(min-width:720px){.v{grid-template-columns:56px 1fr 260px}.b{grid-column:3;grid-row:1;margin:0}}.vac{padding:30px 0}:focus-visible{outline:3px solid #2b6cff;outline-offset:2px}
</style></head><body><header><div class="h"><h1>Banco de voces</h1><span id="cuenta"></span></div></header><main><p class="int">No tienes que elegir nada: para cada video escojo la voz que mejor le queda. Aquí puedes oírlas si quieres, y si una no te gusta, toca «No» y no se usa más.</p>
<div class="tab" id="ve" role="group" aria-label="Qué voces ver"><button type="button" data-k="">Todas</button><button type="button" data-k="si">Me gustan</button><button type="button" data-k="no">No</button></div><div class="tab gr" id="gr" role="group" aria-label="Tipo de voz"><button type="button" data-k="">De todo tipo</button><?php foreach (array_keys($g) as $k) { echo '<button type="button" data-k="' . esc_attr($k) . '">' . esc_html($k) . '</button>'; } ?></div><p class="vac" id="nada" hidden></p><?php
    foreach ($g as $k => $vs) {
        echo '<section data-g="' . esc_attr($k) . '"><h2>' . esc_html($k) . '</h2><ul>';
        foreach ($vs as $id => $v) {
            $r = $q[$id]['d'] ?? '';
            echo '<li class="v" data-id="' . esc_attr($id) . '" data-d="' . esc_attr($r) . '" data-a="' . esc_url($up['baseurl'] . '/uo-sala/voces/' . $v['a']) . '"><button type="button" class="p" aria-label="Oír a ' . esc_attr($v['n']) . '"><svg class="t" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l13-7.500z"/></svg><svg class="d" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h4v14H6zM14 5h4v14h-4z"/></svg></button><div><h3>' . esc_html($v['n']) . '</h3><p class="x">' . esc_html(mb_strtoupper(mb_substr($v['e'], 0, 1)) . mb_substr($v['e'], 1)) . '</p></div><div class="b"><button type="button" data-d="si" aria-pressed="' . ($r === 'si' ? 'true' : 'false') . '">Me gusta</button><button type="button" data-d="no" aria-pressed="' . ($r === 'no' ? 'true' : 'false') . '">No</button></div><p class="g" role="status" hidden></p></li>';
        }
        echo '</ul></section>';
    }
    ?></main><script>
(function(){var N=<?php echo wp_json_encode(wp_create_nonce('uosalav')); ?>,A=<?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,V='',G='',au=new Audio(),on=null,T={'':'Todas',si:'Me gustan',no:'No'},vs=[].slice.call(document.querySelectorAll('.v'));
function pinta(){var n={'':0,si:0,no:0},m=0;vs.forEach(function(x){n[x.dataset.d]++;var g=x.closest('section').dataset.g;x.hidden=x!==on&&x.dataset.d!==V||(G!==''&&g!==G);if(!x.hidden)m++});document.querySelectorAll('section').forEach(function(s){s.hidden=!s.querySelector('.v:not([hidden])')});document.querySelectorAll('#ve button').forEach(function(b){b.textContent=T[b.dataset.k]+' ('+n[b.dataset.k]+')';b.setAttribute('aria-pressed',String(b.dataset.k===V))});document.querySelectorAll('#gr button').forEach(function(b){b.setAttribute('aria-pressed',String(b.dataset.k===G))});var z=document.getElementById('nada');z.hidden=m>0;z.textContent=vs.length?'No hay voces aquí.':'Las voces se están creando. Vuelve en un rato.';document.getElementById('cuenta').textContent=vs.length+' voces'}
function para(){if(on)on.classList.remove('on');on=null;au.pause()}
document.querySelectorAll('#ve button').forEach(function(b){b.onclick=function(){para();V=b.dataset.k;pinta();scrollTo(0,0)}});document.querySelectorAll('#gr button').forEach(function(b){b.onclick=function(){para();G=b.dataset.k;pinta();scrollTo(0,0)}});
au.onended=function(){para();pinta()};
function dice(v,t){var g=v.querySelector('.g');g.textContent=t;g.hidden=!t}
vs.forEach(function(v){v.querySelector('.p').onclick=function(){if(on===v){para();pinta();return}para();on=v;v.classList.add('on');dice(v,'');au.src=v.dataset.a;au.play().catch(function(){if(on===v){para();dice(v,'No se pudo oír. Inténtalo otra vez.')}})};
v.querySelectorAll('.b button').forEach(function(b){b.onclick=function(){var d=v.dataset.d===b.dataset.d?'':b.dataset.d,f=new FormData();f.append('n',N);f.append('id',v.dataset.id);f.append('d',d);b.textContent='Guardando…';fetch(A+'?action=uosalav&op=decidir',{method:'POST',body:f,credentials:'same-origin',headers:{'X-UO-Sala':'1'}}).then(function(r){return r.json()}).then(function(j){if(!j.ok)throw 0;v.dataset.d=d;dice(v,'');v.querySelectorAll('.b button').forEach(function(z){z.setAttribute('aria-pressed',String(z.dataset.d===d))});if(on===v)para();pinta()}).catch(function(){dice(v,'No se guardó. Recarga la página e inténtalo otra vez.')}).then(function(){b.textContent=b.dataset.d==='si'?'Me gusta':'No'})}})});pinta()})();</script></body></html><?php
    exit;
}, 1);
}
