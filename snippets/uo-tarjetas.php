/* UO-TARJETAS · Tarjetas digitales animadas en /tarjetas/ (17 dic 2026, Claude)
   - Crear: ocasión, diseño, para quién, de quién, mensaje y música -> enlace corto /tarjetas/<codigo>/ para mandar por WhatsApp.
   - Ver: sobre que se abre, tarjeta animada con partículas y música (MP3 del árbol, opción uoarbol_musica).
   - Al final, sugerencia de regalo (quiz /que-le-regalo/) y «crea tu tarjeta». Sin sugerencias de venta en condolencias.
   - Gratis. Escotilla: opción uotj_off = 1. */
if (!defined('ABSPATH')) { return; }
define('UOTJ_V', '1');
function uotj_t() { global $wpdb; return $wpdb->prefix . 'uotarjeta'; }
function uotj_listo() {
    if (get_option('uotj_db') === UOTJ_V) { return; }
    global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . uotj_t() . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 codigo varchar(8) NOT NULL,
 ocasion varchar(12) NOT NULL,
 diseno tinyint(2) NOT NULL DEFAULT 0,
 para varchar(40) NOT NULL DEFAULT '',
 de varchar(40) NOT NULL DEFAULT '',
 mensaje text NOT NULL,
 musica varchar(12) NOT NULL DEFAULT '',
 vistas int(11) NOT NULL DEFAULT 0,
 creado datetime NOT NULL,
 PRIMARY KEY  (id),
 UNIQUE KEY codigo (codigo)
) " . $wpdb->get_charset_collate() . ';');
    update_option('uotj_db', UOTJ_V, false);
}
function uotj_ocasiones() { return array('cumple' => 'hbd', 'navidad' => 'nochepaz', 'anio' => 'auld', 'amor' => 'canon', 'mama' => 'brahms', 'papa' => 'minueto', 'grad' => 'alegria', 'aniv' => 'canon', 'gracias' => 'elisa', 'animo' => 'alegria', 'bebe' => 'brahms', 'pesame' => 'canon'); }
function uotj_ev($e) { $o = get_option('uotj_ev', array()); if (!is_array($o)) { $o = array(); } $d = current_time('Y-m-d'); $o[$d][$e] = (isset($o[$d][$e]) ? (int) $o[$d][$e] : 0) + 1; if (count($o) > 120) { ksort($o); $o = array_slice($o, -120, null, true); } update_option('uotj_ev', $o, false); }
function uotj_freno($k, $n, $seg) { $ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''); $t = 'uotj_f_' . $k . substr(md5($ip . wp_salt('nonce')), 0, 12); $v = (int) get_transient($t); if ($v >= $n) { return false; } set_transient($t, $v + 1, $seg); return true; }
function uotj_txt($s, $max) { $s = wp_strip_all_tags((string) wp_unslash($s)); $s = preg_replace('~https?://\S+|www\.\S+~i', '', $s); $s = trim(preg_replace('~[ \t]+~', ' ', $s)); return mb_substr($s, 0, $max); }

add_action('wp_ajax_uotj', 'uotj_ajax'); add_action('wp_ajax_nopriv_uotj', 'uotj_ajax');
function uotj_ajax() {
    nocache_headers(); uotj_listo(); global $wpdb;
    $op = isset($_REQUEST['op']) ? sanitize_key($_REQUEST['op']) : '';
    if ($op === 'crear') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || get_option('uotj_off')) { wp_send_json(array('ok' => false), 400); }
        if (!uotj_freno('c', 15, HOUR_IN_SECONDS)) { wp_send_json(array('ok' => false, 'error' => 'Has creado muchas tarjetas seguidas. Intenta en un rato.')); }
        $oc = sanitize_key($_POST['ocasion'] ?? ''); $ocs = uotj_ocasiones(); if (!isset($ocs[$oc])) { wp_send_json(array('ok' => false, 'error' => 'Elige una ocasión.')); }
        $para = uotj_txt($_POST['para'] ?? '', 40); $de = uotj_txt($_POST['de'] ?? '', 40); $msj = uotj_txt($_POST['mensaje'] ?? '', 500);
        if (mb_strlen($para) < 1) { wp_send_json(array('ok' => false, 'error' => 'Escribe para quién es.')); }
        if (mb_strlen($msj) < 2) { wp_send_json(array('ok' => false, 'error' => 'Escribe tu mensaje.')); }
        if (function_exists('uoarbol_limpio') && (!uoarbol_limpio($para, true) || !uoarbol_limpio($de, true) || !uoarbol_limpio($msj, false))) { wp_send_json(array('ok' => false, 'error' => 'Tu tarjeta tiene palabras no permitidas.')); }
        $mus = sanitize_key($_POST['musica'] ?? ''); $todas = array_unique(array_values($ocs)); if ($mus !== 'no' && !in_array($mus, $todas, true)) { $mus = $ocs[$oc]; }
        $abc = 'abcdefghjkmnpqrstuvwxyz23456789'; $cod = '';
        for ($i = 0; $i < 20 && $cod === ''; $i++) { $c = ''; for ($j = 0; $j < 7; $j++) { $c .= $abc[random_int(0, strlen($abc) - 1)]; } if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uotj_t() . ' WHERE codigo=%s', $c))) { $cod = $c; } }
        if ($cod === '') { wp_send_json(array('ok' => false, 'error' => 'Intenta de nuevo.')); }
        $wpdb->insert(uotj_t(), array('codigo' => $cod, 'ocasion' => $oc, 'diseno' => max(0, min(2, (int) ($_POST['diseno'] ?? 0))), 'para' => $para, 'de' => $de, 'mensaje' => $msj, 'musica' => $mus, 'creado' => current_time('mysql')));
        if (!$wpdb->insert_id) { wp_send_json(array('ok' => false, 'error' => 'No se pudo guardar. Intenta de nuevo.')); }
        uotj_ev('tarjeta');
        wp_send_json(array('ok' => true, 'codigo' => $cod, 'url' => home_url('/tarjetas/' . $cod . '/')));
    }
    if ($op === 'ver') {
        $cod = preg_replace('~[^a-z0-9]~', '', strtolower((string) ($_REQUEST['codigo'] ?? '')));
        $t = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uotj_t() . ' WHERE codigo=%s', $cod), ARRAY_A);
        if (!$t) { wp_send_json(array('ok' => false, 'error' => 'Esta tarjeta no existe.')); }
        if (!empty($_REQUEST['v']) && uotj_freno('v' . $t['id'], 1, 30 * MINUTE_IN_SECONDS)) { $wpdb->query($wpdb->prepare('UPDATE ' . uotj_t() . ' SET vistas=vistas+1 WHERE id=%d', $t['id'])); uotj_ev('vista'); }
        wp_send_json(array('ok' => true, 'ocasion' => $t['ocasion'], 'diseno' => (int) $t['diseno'], 'para' => $t['para'], 'de' => $t['de'], 'mensaje' => $t['mensaje'], 'musica' => $t['musica']));
    }
    wp_send_json(array('ok' => false), 400);
}

add_action('template_redirect', function () {
    $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    if (!preg_match('~^/tarjetas(?:/([a-z0-9]{7}))?/?$~', $path, $m) || get_option('uotj_off')) { return; }
    $cod = isset($m[1]) ? $m[1] : '';
    status_header(200); header('Content-Type: text/html; charset=utf-8');
    if ($cod !== '') { header('X-Robots-Tag: noindex, nofollow'); }
    $cfg = array('ajax' => admin_url('admin-ajax.php'), 'base' => home_url('/tarjetas/'), 'codigo' => $cod, 'quiz' => home_url('/que-le-regalo/'),
        'arbol' => function_exists('uoarbol_url') ? uoarbol_url('') : home_url('/arbol/'), 'mus' => (object) array_filter((array) get_option('uoarbol_musica', array())));
    echo uotj_html($cfg, $cod !== ''); exit;
}, 0);

function uotj_html($cfg, $ver) {
    $c = wp_json_encode($cfg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); $home = esc_url(home_url('/'));
    $tit = $ver ? 'Te mandaron una tarjeta 💌 | UltraOfertas' : 'Tarjetas digitales animadas gratis para WhatsApp | UltraOfertas';
    $desc = $ver ? 'Ábrela: alguien te escribió algo bonito.' : 'Crea una tarjeta animada con música para cumpleaños, Navidad, Año Nuevo, Día de las Madres y más, y mándala por WhatsApp. Gratis.';
    return <<<HTML
<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>$tit</title><meta name="description" content="$desc"><meta property="og:title" content="$tit"><meta property="og:description" content="$desc"><meta name="theme-color" content="#3b1f6b">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Nunito:wght@500;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font-family:Nunito,system-ui,sans-serif;background:#f7f3fb;color:#241b2f}
.top{background:#2a1650;color:#fff;display:flex;justify-content:space-between;align-items:center;padding:12px 16px;position:relative;z-index:3}.top a{color:#fff;font-weight:800;text-decoration:none}.top small a{font-weight:600;opacity:.85;text-decoration:underline}
.wrap{max-width:620px;margin:0 auto;padding:0 16px}
.hero{background:radial-gradient(120% 90% at 50% 0%,#6a3fa8,#3b1f6b 60%,#24124a);color:#fff;text-align:center;padding:24px 16px 34px}.hero h1{font-family:Fraunces,serif;font-size:clamp(28px,7vw,42px);margin:6px 0 8px}.hero h1 em{color:#ffd166;font-style:normal}.hero p{margin:0 auto;max-width:520px;opacity:.9}
.caja{background:#fff;border-radius:22px;box-shadow:0 10px 30px rgba(59,31,107,.14);margin:-18px auto 18px;padding:18px}
h2.t{font-size:15px;margin:16px 0 8px;font-weight:800}h2.t:first-child{margin-top:0}
.ocs{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.ocs button,.dis button,.mus button{border:2px solid #ece6f3;background:#fff;border-radius:14px;padding:10px 6px;font:inherit;font-weight:800;font-size:13.5px;cursor:pointer;color:#241b2f}.ocs button span{display:block;font-size:24px}.sel{border-color:#6a3fa8!important;background:#f3edfb!important}
.dis{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.dis button{height:84px;color:#fff;font-size:22px;display:flex;align-items:center;justify-content:center;text-shadow:0 1px 3px rgba(0,0,0,.3)}
.mus{display:flex;flex-wrap:wrap;gap:8px}.mus button{padding:8px 12px}
label.c{display:block;margin:10px 0}label.c span{display:block;font-weight:800;font-size:14px;margin-bottom:4px}label.c input,label.c textarea{width:100%;border:2px solid #ece6f3;border-radius:12px;padding:11px;font:inherit;font-size:16px}label.c textarea{min-height:110px;resize:vertical}
.btn{border:0;border-radius:14px;padding:13px 16px;font:inherit;font-weight:800;cursor:pointer;text-decoration:none;display:inline-block;font-size:16px}.mor{background:#6a3fa8;color:#fff}.oro{background:#ffd166;color:#241b2f}.wa{background:#25d366;color:#fff}.cl{background:#fff;border:2px solid #e6dff0;color:#241b2f}
.acc{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:14px 0}
.err{color:#c62828;font-weight:700;min-height:20px;margin:6px 0}
.pie{color:#7a6f86;font-size:12.5px;text-align:center;padding:10px 16px 30px;max-width:620px;margin:0 auto}
/* tarjeta */
.esc{position:relative;min-height:calc(100vh - 52px);min-height:calc(100dvh - 52px);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px 16px;overflow:hidden}
canvas.fx{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
.sobre{position:relative;width:min(84vw,340px);height:min(56vw,226px);cursor:pointer;filter:drop-shadow(0 18px 30px rgba(0,0,0,.35));animation:flota 2.4s ease-in-out infinite alternate;z-index:2}@keyframes flota{to{transform:translateY(-8px) rotate(-1.5deg)}}
.sobre .cuerpo{position:absolute;inset:0;background:#fff4e6;border-radius:10px}.sobre .solapa{position:absolute;left:0;right:0;top:0;height:60%;background:#ffe2bd;clip-path:polygon(0 0,100% 0,50% 100%);border-radius:10px 10px 0 0;transform-origin:top;transition:transform .7s}
.sobre .sello{position:absolute;left:50%;top:52%;transform:translate(-50%,-50%);width:58px;height:58px;border-radius:50%;background:#c62828;color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;box-shadow:0 3px 10px rgba(0,0,0,.25)}
.sobre.abierto .solapa{transform:rotateX(180deg)}.sobre.abierto{animation:none;transition:transform .8s,opacity .8s;transform:translateY(60px) scale(.9);opacity:0}
.toca{color:#fff;font-weight:800;margin-top:22px;text-shadow:0 1px 4px rgba(0,0,0,.35);z-index:2;animation:late 1.4s infinite}@keyframes late{50%{opacity:.5}}
.tj{position:relative;z-index:2;width:min(92vw,460px);background:rgba(255,255,255,.96);border-radius:24px;padding:28px 22px 22px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,.35);transform:translateY(40px) scale(.92);opacity:0;transition:all .8s cubic-bezier(.2,1.2,.3,1)}
.tj.ve{transform:none;opacity:1}.tj .emo{font-size:54px;line-height:1}.tj h1{font-family:Fraunces,serif;font-size:clamp(26px,7vw,36px);margin:10px 0 12px;line-height:1.12}.tj .m{font-family:'Dancing Script',cursive;font-size:clamp(22px,5.6vw,27px);line-height:1.35;white-space:pre-line;margin:0 0 14px;min-height:40px}.tj .de{font-weight:800;color:#6b5a7a}
.musb{position:absolute;top:12px;right:12px;z-index:3;border:0;border-radius:20px;padding:7px 12px;background:rgba(0,0,0,.35);color:#fff;font:inherit;font-weight:800;cursor:pointer}
.tras{position:relative;z-index:2;width:min(92vw,460px);margin-top:16px;opacity:0;transition:opacity .6s .6s}.tras.ve{opacity:1}.tras .card{background:rgba(255,255,255,.95);border-radius:18px;padding:14px;margin-bottom:10px;text-align:center}.tras h3{margin:0 0 6px;font-family:Fraunces,serif}
</style></head><body>
<div class="top"><a href="$home">UltraOfertas</a><small><a href="{$cfg['base']}">Crea tu tarjeta</a></small></div>
<div id="app"></div>
<script>
(function(){var C=$c,app=document.getElementById('app'),aud=null;
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function \$(s){return document.querySelector(s)}
var OC={
 cumple:{n:'Cumpleaños',e:'🎂',t:'¡Feliz cumpleaños',p:'🎈🎉🎁✨',d:['linear-gradient(160deg,#ff6b8b,#ffb347)','linear-gradient(160deg,#4a1450,#c2416b)','linear-gradient(160deg,#0f3d6b,#5aa0d8)'],m:'Que este nuevo año te traiga salud, alegría y muchos sueños cumplidos. ¡Te quiero mucho!'},
 navidad:{n:'Navidad',e:'🎄',t:'¡Feliz Navidad',p:'❄️⭐🎄✨',d:['linear-gradient(170deg,#0f3b2c,#1f6b4f)','linear-gradient(170deg,#7a0f1c,#c62828)','linear-gradient(170deg,#0b1d3a,#2b4f86)'],m:'Que esta Navidad tu casa se llene de paz, amor y momentos bonitos con los que más quieres.'},
 anio:{n:'Año Nuevo',e:'🎆',t:'¡Feliz Año Nuevo',p:'🎆✨🥂⭐',d:['linear-gradient(170deg,#120c2c,#2b1a5e)','linear-gradient(170deg,#1a0716,#3a1030)','linear-gradient(170deg,#050817,#1b2a5a)'],m:'Que el 2027 venga lleno de salud, trabajo, amor y muchas razones para sonreír. ¡Salud!'},
 amor:{n:'Amor y Amistad',e:'💌',t:'¡Feliz día del Amor y la Amistad',p:'💖💕💗🌹',d:['linear-gradient(170deg,#c2185b,#ff7aa2)','linear-gradient(170deg,#5a1030,#e06a7a)','linear-gradient(170deg,#ffb3c7,#c9356b)'],m:'Gracias por estar en mi vida. Eres de las personas más bonitas que conozco.'},
 mama:{n:'Mamá',e:'💐',t:'¡Feliz día, mamá',p:'🌸🌷💐💖',d:['linear-gradient(170deg,#2f7a6a,#e8a0b8)','linear-gradient(170deg,#8a3a7a,#f0a0c8)','linear-gradient(170deg,#e8906a,#ffd9a8)'],m:'Gracias por tu amor infinito, por cuidarme siempre y por ser mi ejemplo. Te amo.'},
 papa:{n:'Papá',e:'👔',t:'¡Feliz día, papá',p:'⭐🏆💙✨',d:['linear-gradient(170deg,#0f2a4a,#3a7aa8)','linear-gradient(170deg,#3a2410,#8a5a3a)','linear-gradient(170deg,#1a1a3a,#4a4a8a)'],m:'Gracias por todo lo que me has enseñado y por estar siempre. Eres el mejor.'},
 grad:{n:'Graduación',e:'🎓',t:'¡Felicidades',p:'🎓🎉⭐📜',d:['linear-gradient(170deg,#0f2a4a,#3a7aa8)','linear-gradient(170deg,#3b1f6b,#b57ad8)','linear-gradient(170deg,#1a1a3a,#6a4a1a)'],m:'¡Lo lograste! Todo tu esfuerzo valió la pena. Estoy muy orgulloso(a) de ti.'},
 aniv:{n:'Aniversario',e:'💍',t:'¡Feliz aniversario',p:'💖💍✨🌹',d:['linear-gradient(170deg,#5a1030,#9b2b4a)','linear-gradient(170deg,#3a0f2a,#c2416b)','linear-gradient(170deg,#2a1a0e,#a86d00)'],m:'Cada día a tu lado es mi favorito. Gracias por elegirme otra vez.'},
 gracias:{n:'Gracias',e:'🙏',t:'¡Gracias',p:'💛🌼✨🙏',d:['linear-gradient(170deg,#f0a43a,#ffd166)','linear-gradient(170deg,#14897a,#3aa08a)','linear-gradient(170deg,#3b1f6b,#6a3fa8)'],m:'No tengo palabras para agradecerte todo lo que hiciste. ¡Mil gracias!'},
 animo:{n:'Ánimo',e:'💪',t:'¡Ánimo',p:'🌈☀️💪✨',d:['linear-gradient(170deg,#2a6fb0,#5aa0d8)','linear-gradient(170deg,#14897a,#f0a43a)','linear-gradient(170deg,#6a3fa8,#ff7aa2)'],m:'Sé que es un momento difícil, pero eres más fuerte de lo que crees. Aquí estoy para ti.'},
 bebe:{n:'Bebé',e:'👶',t:'¡Bienvenido(a) al mundo',p:'🍼⭐☁️💛',d:['linear-gradient(170deg,#8ec5e8,#c7e3f5)','linear-gradient(170deg,#f0a0c8,#ffd9e8)','linear-gradient(170deg,#ffe28a,#fff3c4)'],m:'¡Felicidades por la llegada de su bebé! Que crezca sano, feliz y rodeado de amor.'},
 pesame:{n:'Condolencias',e:'🕊️',t:'Con cariño',sob:1,p:'🕊️🤍',d:['linear-gradient(170deg,#1f2e2a,#5a6e60)','linear-gradient(170deg,#0a1030,#1c2350)','linear-gradient(170deg,#2a1a10,#5a3a22)'],m:'Lamento mucho tu pérdida. Te acompaño con todo mi cariño en este momento.'}
};
var ORD=['cumple','navidad','anio','amor','mama','papa','grad','aniv','gracias','animo','bebe','pesame'];
var CAN={hbd:'Feliz cumpleaños',nochepaz:'Noche de paz',auld:'Auld Lang Syne',canon:'Canon de Pachelbel',brahms:'Canción de cuna',minueto:'Minueto',alegria:'Himno a la alegría',elisa:'Para Elisa',jingle:'Jingle Bells'};
function musica(k,on){if(aud){aud.pause();aud=null}if(!on||!k||k==='no'||!C.mus[k])return;aud=new Audio(C.mus[k]);aud.loop=true;aud.volume=.8;aud.play().catch(function(){})}
function fx(cv,em,sob){var x=cv.getContext('2d'),W,H,ps=[];function rs(){W=cv.width=cv.offsetWidth*devicePixelRatio;H=cv.height=cv.offsetHeight*devicePixelRatio}rs();addEventListener('resize',rs);var arr=Array.from(em),n=sob?14:34;
 for(var i=0;i<n;i++)ps.push({x:Math.random(),y:Math.random(),v:(sob?.0006:.0012)+Math.random()*.0018,s:(14+Math.random()*16)*devicePixelRatio,e:arr[i%arr.length],r:Math.random()*6,w:Math.random()*.02});
 (function f(){x.clearRect(0,0,W,H);ps.forEach(function(p){p.y+=p.v;p.r+=p.w;if(p.y>1.05){p.y=-.05;p.x=Math.random()}x.save();x.globalAlpha=sob?.5:.9;x.translate(p.x*W+Math.sin(p.r)*20,p.y*H);x.rotate(Math.sin(p.r)*.4);x.font=p.s+'px serif';x.fillText(p.e,0,0);x.restore()});requestAnimationFrame(f)})()}
/* ---------- VER ---------- */
function ver(t,previa){var o=OC[t.ocasion]||OC.cumple,bg=o.d[t.diseno]||o.d[0];document.body.style.background='#000';
 app.innerHTML='<div class="esc" style="background:'+bg+'"><canvas class="fx"></canvas>'+(t.musica&&t.musica!=='no'&&C.mus[t.musica]?'<button class="musb" id="mb">🔇 Música</button>':'')+'<div class="sobre" id="sb"><div class="cuerpo"></div><div class="solapa"></div><div class="sello">'+o.e+'</div></div><div class="toca" id="tc">Toca el sobre para abrirlo 💌</div>'+
 '<div class="tj" id="tj" style="display:none"><div class="emo">'+o.e+'</div><h1>'+esc(o.t)+(t.para?', '+esc(t.para):'')+(o.sob?'':'!')+'</h1><p class="m" id="tm"></p>'+(t.de?'<div class="de">— '+esc(t.de)+'</div>':'')+'</div>'+
 '<div class="tras" id="tr" style="display:none">'+(previa?'':(o.sob?'':'<div class="card"><h3>🎁 ¿Le quieres regalar algo?</h3><p style="margin:0 0 10px">Encuentra el regalo ideal en 1 minuto, con ofertas reales.</p><a class="btn oro" href="'+C.quiz+'">¿Qué le regalo?</a></div>')+'<div class="card"><h3>💌 Manda tú también una tarjeta</h3><p style="margin:0 0 10px">Gratis, animada y con música. Lista en 1 minuto.</p><a class="btn mor" href="'+C.base+'">Crear mi tarjeta</a></div>')+'</div></div>';
 fx(app.querySelector('canvas'),o.p,o.sob);var on=false,mb=\$('#mb');if(mb)mb.onclick=function(e){e.stopPropagation();on=!on;mb.textContent=on?'🔊 Música':'🔇 Música';musica(t.musica,on)};
 \$('#sb').onclick=function(){var s=this;if(s.classList.contains('abierto'))return;s.classList.add('abierto');\$('#tc').style.display='none';if(mb&&!on){on=true;mb.textContent='🔊 Música';musica(t.musica,true)}
  setTimeout(function(){s.style.display='none';var tj=\$('#tj');tj.style.display='block';requestAnimationFrame(function(){tj.classList.add('ve')});var tm=\$('#tm'),txt=t.mensaje,i=0;(function e(){tm.textContent=txt.slice(0,i);if(i++<txt.length)setTimeout(e,txt.length>220?14:26);else{var tr=\$('#tr');tr.style.display='block';requestAnimationFrame(function(){tr.classList.add('ve')})}})()},650)}}
/* ---------- CREAR ---------- */
var S={ocasion:'cumple',diseno:0,musica:''};
function crear(){document.body.style.background='';var o=OC[S.ocasion];if(!S.musica)S.musica=({cumple:'hbd',navidad:'nochepaz',anio:'auld',amor:'canon',mama:'brahms',papa:'minueto',grad:'alegria',aniv:'canon',gracias:'elisa',animo:'alegria',bebe:'brahms',pesame:'canon'})[S.ocasion];
 app.innerHTML='<section class="hero"><div style="font-size:38px">💌</div><h1>Tarjetas <em>animadas</em></h1><p>Elige la ocasión y el diseño, escribe tu mensaje y mándala por WhatsApp. Se abre como un sobre, con animación y música. Gratis.</p></section><div class="wrap"><div class="caja">'+
 '<h2 class="t">1. ¿Qué celebras?</h2><div class="ocs">'+ORD.map(function(k){return '<button data-oc="'+k+'" class="'+(S.ocasion===k?'sel':'')+'"><span>'+OC[k].e+'</span>'+OC[k].n+'</button>'}).join('')+'</div>'+
 '<h2 class="t">2. Diseño</h2><div class="dis">'+o.d.map(function(g,i){return '<button data-di="'+i+'" class="'+(S.diseno===i?'sel':'')+'" style="background:'+g+'">'+o.e+'</button>'}).join('')+'</div>'+
 '<h2 class="t">3. Tu mensaje</h2><label class="c"><span>Para</span><input id="f-para" maxlength="40" placeholder="Ej. Ana" value="'+esc(S.para||'')+'"></label><label class="c"><span>Mensaje</span><textarea id="f-msj" maxlength="500" placeholder="'+esc(o.m)+'">'+esc(S.mensaje||'')+'</textarea></label><label class="c"><span>De parte de</span><input id="f-de" maxlength="40" placeholder="Ej. Luis" value="'+esc(S.de||'')+'"></label>'+
 '<h2 class="t">4. Música</h2><div class="mus">'+[S.musica].concat(['canon','alegria','elisa','brahms','hbd','nochepaz']).filter(function(v,i,a){return a.indexOf(v)===i&&C.mus[v]}).map(function(k){return '<button data-mu="'+k+'" class="'+(S.musica===k?'sel':'')+'">♪ '+(CAN[k]||k)+'</button>'}).join('')+'<button data-mu="no" class="'+(S.musica==='no'?'sel':'')+'">Sin música</button></div>'+
 '<div class="err" id="f-err"></div><div class="acc"><button class="btn cl" id="b-ver">👀 Ver cómo queda</button><button class="btn mor" id="b-ok">Crear y enviar</button></div></div></div>'+
 '<p class="pie">Tu tarjeta solo la ve quien tenga el enlace. No pedimos datos personales.</p>';
 app.onclick=function(e){var b=e.target.closest('[data-oc],[data-di],[data-mu]');if(!b)return;lee();if(b.dataset.oc){S.ocasion=b.dataset.oc;S.diseno=0;S.musica=''}if(b.dataset.di)S.diseno=+b.dataset.di;if(b.dataset.mu){S.musica=b.dataset.mu;musica(S.musica,S.musica!=='no');setTimeout(function(){musica('',false)},8000)}crear()};
 \$('#b-ver').onclick=function(){lee();var m=S.mensaje||OC[S.ocasion].m;musica('',false);app.onclick=null;ver({ocasion:S.ocasion,diseno:S.diseno,para:S.para,de:S.de,mensaje:m,musica:S.musica},true);var b=document.createElement('button');b.className='btn oro';b.textContent='← Volver a editar';b.style.cssText='position:fixed;left:50%;bottom:18px;transform:translateX(-50%);z-index:9';b.onclick=function(){musica('',false);b.remove();crear()};document.body.appendChild(b)};
 \$('#b-ok').onclick=function(){lee();var btn=this;if(!S.para){\$('#f-err').textContent='Escribe para quién es.';return}btn.disabled=true;btn.textContent='Creando…';
  var f=new URLSearchParams({action:'uotj',op:'crear',ocasion:S.ocasion,diseno:S.diseno,para:S.para,de:S.de||'',mensaje:S.mensaje||OC[S.ocasion].m,musica:S.musica});
  fetch(C.ajax,{method:'POST',body:f}).then(function(r){return r.json()}).then(function(r){btn.disabled=false;btn.textContent='Crear y enviar';if(!r.ok){\$('#f-err').textContent=r.error||'No se pudo crear.';return}listo(r.url)}).catch(function(){btn.disabled=false;btn.textContent='Crear y enviar';\$('#f-err').textContent='Sin conexión. Intenta de nuevo.'})}}
function lee(){var p=\$('#f-para');if(!p)return;S.para=p.value.trim();S.mensaje=\$('#f-msj').value.trim();S.de=\$('#f-de').value.trim()}
function listo(u){musica('',false);var tx=OC[S.ocasion].e+' '+(S.para?S.para+', te':'Te')+' mandé una tarjeta. Ábrela aquí 💌 '+u;
 app.innerHTML='<section class="hero"><div style="font-size:40px">🎉</div><h1>¡Tu tarjeta está <em>lista</em>!</h1><p>Mándala por WhatsApp o copia el enlace.</p></section><div class="wrap"><div class="caja" style="text-align:center"><div class="acc"><a class="btn wa" href="https://wa.me/?text='+encodeURIComponent(tx)+'" target="_blank" rel="noopener">Enviar por WhatsApp</a><button class="btn cl" id="b-cp">📋 Copiar enlace</button></div><p style="word-break:break-all;color:#6b5a7a">'+esc(u)+'</p><div class="acc"><a class="btn oro" href="'+esc(u)+'">👀 Verla</a><button class="btn cl" id="b-otra">Crear otra</button></div></div></div>';
 \$('#b-cp').onclick=function(){try{navigator.clipboard.writeText(tx).then(function(){\$('#b-cp').textContent='✅ Copiado'})}catch(e){prompt('Copia:',tx)}};\$('#b-otra').onclick=function(){S={ocasion:'cumple',diseno:0,musica:''};crear()}}
if(C.codigo){fetch(C.ajax+'?action=uotj&op=ver&v=1&codigo='+C.codigo).then(function(r){return r.json()}).then(function(t){if(!t.ok){app.innerHTML='<section class="hero"><h1>Esta tarjeta no existe</h1><p><a href="'+C.base+'" style="color:#ffd166">Crea una tarjeta gratis</a></p></section>';return}ver(t,false)})}else crear();
})();
</script></body></html>
HTML;
}
