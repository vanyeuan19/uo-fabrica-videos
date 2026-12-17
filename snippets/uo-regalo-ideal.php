/* UO-REGALO · Quiz «¿Qué le regalo?» en /que-le-regalo/ (17 dic 2026, Claude)
   - 5 preguntas (para quién, edad, qué le gusta, presupuesto, ocasión) -> 6 a 9 regalos reales del catálogo y de Amazon.
   - Reutiliza la búsqueda del árbol (uoarbol_buscar / uoarbol_ref_post, snippet 713). Salida medida: /que-le-regalo/ir/<ref>.
   - Página propia, sin tema. Escotilla: opción uoqr_off = 1. */
if (!defined('ABSPATH')) { return; }

function uoqr_ev($e) { $o = get_option('uoqr_ev', array()); if (!is_array($o)) { $o = array(); } $d = current_time('Y-m-d'); $o[$d][$e] = (isset($o[$d][$e]) ? (int) $o[$d][$e] : 0) + 1; if (count($o) > 120) { ksort($o); $o = array_slice($o, -120, null, true); } update_option('uoqr_ev', $o, false); }
function uoqr_freno($n, $seg) { $ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''); $t = 'uoqr_f_' . substr(md5($ip . wp_salt('nonce')), 0, 12); $v = (int) get_transient($t); if ($v >= $n) { return false; } set_transient($t, $v + 1, $seg); return true; }

/* Palabras de búsqueda por gusto y edad (niño / joven / adulto) */
function uoqr_palabras($gusto, $edad, $quien) {
    $nino = $edad === 'nino';
    $M = array(
        'tecno'   => $nino ? array('tablet para niños', 'audífonos infantiles', 'robot juguete') : array('audífonos bluetooth', 'smartwatch', 'bocina bluetooth', 'power bank'),
        'cocina'  => $nino ? array('set de cocina juguete', 'kit de repostería niños') : array('freidora de aire', 'cafetera', 'batidora', 'set de cuchillos'),
        'deporte' => $nino ? array('balón de futbol', 'patineta', 'bicicleta infantil') : array('tenis deportivos', 'termo', 'mancuernas', 'banda de ejercicio'),
        'belleza' => $nino ? array('set de maquillaje infantil', 'kit de pulseras') : array('perfume', 'set de maquillaje', 'plancha de cabello', 'secadora de cabello'),
        'hogar'   => $nino ? array('lámpara de noche infantil', 'peluche') : array('cobija', 'lámpara led', 'aspiradora', 'difusor de aromas'),
        'juegos'  => $nino ? array('lego', 'juego de mesa niños', 'carro control remoto') : array('control inalámbrico', 'juego de mesa', 'audífonos gamer', 'nintendo switch'),
        'lectura' => $nino ? array('libros infantiles', 'kit de arte niños') : array('kindle', 'libro', 'lámpara de lectura', 'agenda 2027'),
        'moda'    => $nino ? array('mochila infantil', 'reloj infantil') : array('reloj', 'mochila', 'cartera', 'lentes de sol'),
        'mascotas'=> array('cama para perro', 'juguete para gato', 'comedero automático'),
        'viajes'  => $nino ? array('maleta infantil', 'almohada de viaje') : array('maleta de viaje', 'almohada de viaje', 'organizador de viaje', 'cámara instantánea'),
    );
    $w = isset($M[$gusto]) ? $M[$gusto] : $M['tecno'];
    if ($quien === 'bebe') { $w = array('juguete para bebé', 'peluche', 'gimnasio para bebé'); }
    return $w;
}

add_action('wp_ajax_uoqr', 'uoqr_ajax'); add_action('wp_ajax_nopriv_uoqr', 'uoqr_ajax');
function uoqr_ajax() {
    nocache_headers();
    $R = function ($k, $d = '') { return isset($_REQUEST[$k]) ? sanitize_key(wp_unslash($_REQUEST[$k])) : $d; };
    if ($R('op') !== 'ideas') { wp_send_json(array('ok' => false), 400); }
    if (get_option('uoqr_off')) { wp_send_json(array('ok' => false, 'error' => 'Vuelve en un rato.')); }
    if (!function_exists('uoarbol_buscar')) { wp_send_json(array('ok' => false, 'error' => 'No disponible por ahora.')); }
    if (!uoqr_freno(25, 10 * MINUTE_IN_SECONDS)) { wp_send_json(array('ok' => false, 'error' => 'Espera un momento antes de volver a buscar.')); }
    $quien = $R('quien'); $edad = $R('edad'); $gusto = $R('gusto'); $tope = max(0, min(100000, (int) $R('tope'))); $oca = $R('ocasion');
    $ck = 'uoqr_r_' . md5($quien . '|' . $edad . '|' . $gusto . '|' . $tope);
    $out = get_transient($ck);
    if (!is_array($out)) {
        $out = array(); $vistos = array(); $extra = array();
        foreach (uoqr_palabras($gusto, $edad, $quien) as $i => $q) {
            if ($i >= 3 && count($out) >= 9) { break; }
            $r = uoarbol_buscar($q);
            foreach (array_merge($r['ofertas'], $r['amazon']) as $it) {
                if (isset($vistos[$it['ref']]) || $it['precio'] <= 0 || !$it['img']) { continue; }
                $vistos[$it['ref']] = 1;
                $it['ir'] = home_url('/que-le-regalo/ir/' . $it['ref']);
                if ($tope > 0 && $it['precio'] > $tope) { if ($it['precio'] <= $tope * 1.25) { $extra[] = $it; } continue; }
                $out[] = $it; if (count($out) >= 12) { break 2; }
            }
        }
        usort($out, function ($a, $b) { return ($b['dsc'] <=> $a['dsc']) ?: ($a['precio'] <=> $b['precio']); });
        $out = array_slice($out, 0, 9);
        if (count($out) < 6) { $out = array_merge($out, array_slice($extra, 0, 6 - count($out))); }
        set_transient($ck, $out, HOUR_IN_SECONDS);
    }
    uoqr_ev('quiz');
    wp_send_json(array('ok' => true, 'ideas' => $out));
}

add_action('template_redirect', function () {
    $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    if (!preg_match('~^/que-le-regalo(?:/ir/([pa][A-Za-z0-9]{1,20}))?/?$~', $path, $m)) { return; }
    if (!empty($m[1])) {
        $x = get_transient('uoarbol_ref_' . md5($m[1]));
        nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        if (!is_array($x) || empty($x['url_af'])) { if ($m[1][0] === 'p') { $p = get_permalink((int) substr($m[1], 1)); if ($p) { wp_redirect($p, 302); exit; } } wp_redirect(home_url('/que-le-regalo/'), 302); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { uoqr_ev('clic'); }
        wp_redirect($x['url_af'], 302); exit;
    }
    if (get_option('uoqr_off')) { return; }
    status_header(200); header('Content-Type: text/html; charset=utf-8');
    $cfg = array('ajax' => admin_url('admin-ajax.php'), 'url' => home_url('/que-le-regalo/'), 'arbol' => function_exists('uoarbol_url') ? uoarbol_url('') : home_url('/arbol/'),
        'tg' => function_exists('uoinv_link') ? uoinv_link('tg', 'regalo') : 'https://t.me/UltraOfertasMXCanal');
    echo uoqr_html($cfg); exit;
}, 0);

function uoqr_html($cfg) {
    $c = wp_json_encode($cfg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $home = esc_url(home_url('/'));
    return <<<HTML
<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>¿Qué le regalo? Encuentra el regalo ideal en 1 minuto | UltraOfertas</title>
<meta name="description" content="Responde 5 preguntas y te sugerimos regalos reales con descuento para tu mamá, tu pareja, tus amigos o tus hijos, según lo que le gusta y tu presupuesto.">
<link rel="canonical" href="{$cfg['url']}"><meta property="og:title" content="¿Qué le regalo? 🎁 Encuentra el regalo ideal en 1 minuto"><meta property="og:description" content="5 preguntas y te decimos qué regalar, con ofertas reales."><meta property="og:url" content="{$cfg['url']}"><meta name="theme-color" content="#0f3b2c">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Nunito:wght@500;700;800&display=swap" rel="stylesheet">
<style>
:root{--noche:#0f3b2c;--pino:#1f6b4f;--oro:#f4c15d;--rojo:#e2483f;--crema:#fbf7ef;--gris:#6b7a74}
*{box-sizing:border-box}body{margin:0;font-family:Nunito,system-ui,sans-serif;background:var(--crema);color:#1d2b24}
.top{background:var(--noche);color:#fff;display:flex;justify-content:space-between;align-items:center;padding:12px 16px}.top a{color:#fff;font-weight:800;text-decoration:none}.top small a{font-weight:600;opacity:.85;text-decoration:underline}
.hero{background:radial-gradient(120% 90% at 50% 0%,#1f6b4f,#0f3b2c 60%,#0a271d);color:#fff;padding:26px 16px 30px;text-align:center}
.hero h1{font-family:Fraunces,serif;font-size:clamp(28px,7vw,44px);margin:6px 0 8px;line-height:1.08}.hero h1 em{color:var(--oro);font-style:normal}.hero p{margin:0 auto;max-width:520px;opacity:.9}
.wrap{max-width:640px;margin:0 auto;padding:0 16px}
.caja{background:#fff;border-radius:22px;box-shadow:0 10px 30px rgba(15,59,44,.12);margin:-18px auto 18px;padding:20px 18px;position:relative}
.barra{height:8px;background:#eef2ef;border-radius:9px;overflow:hidden;margin-bottom:16px}.barra i{display:block;height:100%;background:linear-gradient(90deg,var(--oro),#f09a3e);transition:width .35s}
.paso h2{font-family:Fraunces,serif;font-size:24px;margin:0 0 14px}
.ops{display:grid;grid-template-columns:1fr 1fr;gap:10px}.op{border:2px solid #e6ece8;background:#fff;border-radius:16px;padding:14px 10px;font:inherit;font-weight:800;font-size:15.5px;cursor:pointer;text-align:center;color:#1d2b24;transition:transform .1s,border-color .2s}
.op span{display:block;font-size:28px;margin-bottom:4px}.op:active{transform:scale(.97)}.op.sel{border-color:var(--pino);background:#eef8f2}
.atras{background:none;border:0;color:var(--gris);font:inherit;font-weight:700;margin-top:14px;cursor:pointer}
.cargando{text-align:center;padding:30px 0}.cargando .r{font-size:46px;display:inline-block;animation:brinca .7s ease-in-out infinite alternate}@keyframes brinca{to{transform:translateY(-14px) rotate(8deg)}}
.res h2{font-family:Fraunces,serif;font-size:24px;margin:0 0 4px}.res .sub{color:var(--gris);margin:0 0 14px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.it{background:#fff;border:1px solid #edf0ee;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;text-decoration:none;color:inherit}
.it img{width:100%;aspect-ratio:1;object-fit:contain;background:#fff;padding:8px}.it .t{padding:0 10px;font-size:13.5px;font-weight:700;line-height:1.3;flex:1}.it .p{padding:6px 10px 2px;font-weight:800;font-size:17px}.it .p s{color:var(--gris);font-weight:600;font-size:12px;margin-left:4px}
.it .d{display:inline-block;background:var(--rojo);color:#fff;border-radius:8px;font-size:11.5px;padding:1px 6px;margin-left:6px;vertical-align:middle}.it .b{margin:8px 10px 10px;background:var(--oro);border-radius:12px;text-align:center;font-weight:800;padding:8px;font-size:14px}.it .ti{padding:0 10px 2px;color:var(--gris);font-size:12px}
.acc{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 4px}.btn{border:0;border-radius:14px;padding:12px 16px;font:inherit;font-weight:800;cursor:pointer;text-decoration:none;display:inline-block}.verde{background:#25d366;color:#fff}.claro{background:#fff;border:2px solid #e3e8e5;color:#1d2b24}.rojo{background:var(--rojo);color:#fff}
.extra{background:#fff;border-radius:18px;padding:16px;margin:0 0 14px;text-align:center}.extra h3{margin:0 0 6px;font-family:Fraunces,serif}
.pie{color:var(--gris);font-size:12.5px;text-align:center;padding:10px 16px 30px;max-width:640px;margin:0 auto}
.vacio{text-align:center;color:var(--gris);padding:20px 0}
</style></head><body>
<div class="top"><a href="$home">UltraOfertas</a><small><a href="{$cfg['arbol']}">Crea tu árbol de deseos</a></small></div>
<section class="hero"><div style="font-size:40px">🎁</div><h1>¿Qué le <em>regalo</em>?</h1><p>Responde 5 preguntas y te sugerimos regalos reales con descuento, según lo que le gusta y tu presupuesto.</p></section>
<div class="wrap"><div class="caja" id="app"></div><div id="mas"></div></div>
<p class="pie">#Publicidad: los botones llevan a tiendas con enlaces de afiliado; si compras, UltraOfertas puede ganar una comisión sin costo extra para ti. Como afiliado de Amazon, gano por compras que cumplan los requisitos. Los precios cambian: confírmalos en la tienda.</p>
<script>
(function(){var C=$c,app=document.getElementById('app'),mas=document.getElementById('mas'),R={},paso=0;
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function din(n){return '$'+Math.round(n).toLocaleString('es-MX')}
var P=[
 {k:'quien',t:'¿Para quién es el regalo?',o:[['mama','👩','Mi mamá'],['papa','👨','Mi papá'],['pareja','💑','Mi pareja'],['amigo','🧑‍🤝‍🧑','Un amigo(a)'],['hijo','🧒','Mi hijo(a)'],['trabajo','💼','Del trabajo'],['abuelo','👵','Abuelito(a)'],['bebe','👶','Un bebé']]},
 {k:'edad',t:'¿Qué edad tiene?',o:[['nino','🧸','Niño(a)'],['joven','🎧','Adolescente o joven'],['adulto','🙂','Adulto'],['mayor','👓','Adulto mayor']]},
 {k:'gusto',t:'¿Qué le gusta más?',o:[['tecno','📱','Tecnología'],['cocina','🍳','Cocinar'],['deporte','⚽','Deporte'],['belleza','💄','Belleza'],['hogar','🏠','Su casa'],['juegos','🎮','Juegos'],['lectura','📚','Leer y aprender'],['moda','👜','Moda'],['mascotas','🐶','Sus mascotas'],['viajes','✈️','Viajar']]},
 {k:'tope',t:'¿Cuánto quieres gastar?',o:[['300','💵','Hasta $300'],['500','💵','Hasta $500'],['1000','💰','Hasta $1,000'],['2000','💰','Hasta $2,000'],['5000','💎','Hasta $5,000'],['0','✨','Sin límite']]},
 {k:'ocasion',t:'¿Para qué ocasión?',o:[['navidad','🎄','Navidad'],['reyes','👑','Reyes'],['cumple','🎂','Cumpleaños'],['amor','💌','Amor y Amistad'],['intercambio','🎁','Intercambio'],['otro','🎉','Otra']]}
];
function pinta(){if(paso>=P.length)return busca();var p=P[paso];if(p.k==='edad'&&R.quien==='bebe'){R.edad='nino';paso++;return pinta()}
 app.innerHTML='<div class="barra"><i style="width:'+Math.round(paso*100/P.length)+'%"></i></div><div class="paso"><h2>'+p.t+'</h2><div class="ops">'+p.o.map(function(o){return '<button class="op'+(R[p.k]===o[0]?' sel':'')+'" data-v="'+o[0]+'"><span>'+o[1]+'</span>'+o[2]+'</button>'}).join('')+'</div>'+(paso?'<button class="atras" data-atras>← Atrás</button>':'')+'</div>'}
app.addEventListener('click',function(e){var b=e.target.closest('[data-v]');if(b){R[P[paso].k]=b.getAttribute('data-v');b.classList.add('sel');setTimeout(function(){paso++;pinta()},160);return}
 if(e.target.closest('[data-atras]')){paso--;if(P[paso]&&P[paso].k==='edad'&&R.quien==='bebe')paso--;pinta();return}
 if(e.target.closest('[data-otra]')){R={};paso=0;pinta();window.scrollTo(0,0)}});
function nom(){var q=P[0].o.filter(function(o){return o[0]===R.quien})[0];return q?q[2].toLowerCase().replace(/^mi /,'tu ').replace(/^un /,'un '):'esa persona'}
function busca(){app.innerHTML='<div class="cargando"><div class="r">🎁</div><p><b>Buscando los mejores regalos…</b><br><span style="color:#6b7a74">Revisamos ofertas reales para '+esc(nom())+'</span></p></div>';
 var u=new URLSearchParams({action:'uoqr',op:'ideas'});for(var k in R)u.set(k,R[k]);
 fetch(C.ajax+'?'+u.toString()).then(function(r){return r.json()}).then(res).catch(function(){res({ok:false,error:'No pudimos buscar ahora. Intenta de nuevo.'})})}
function res(r){var L=(r&&r.ideas)||[],t=R.tope>0?' hasta '+din(+R.tope):'';
 var h='<div class="res"><h2>🎁 Regalos para '+esc(nom())+'</h2><p class="sub">'+(L.length?L.length+' ideas'+t+', con ofertas reales de hoy.':'')+'</p>';
 if(!r||!r.ok){h+='<div class="vacio">'+esc((r&&r.error)||'Algo falló.')+'</div>'}else if(!L.length){h+='<div class="vacio">No encontramos ofertas con esos filtros hoy. Prueba con otro gusto o presupuesto.</div>'}
 else{h+='<div class="grid">'+L.map(function(x){return '<a class="it" href="'+esc(x.ir)+'" target="_blank" rel="nofollow sponsored noopener"><img src="'+esc(x.img)+'" alt="" loading="lazy"><div class="ti">'+esc(x.tienda||'')+'</div><div class="t">'+esc(x.titulo)+'</div><div class="p">'+din(x.precio)+(x.dsc>0?'<span class="d">-'+x.dsc+'%</span>':'')+'</div><div class="b">Ver regalo</div></a>'}).join('')+'</div>'}
 var tx='🎁 Encontré ideas de regalo para '+nom()+' en 1 minuto. Haz el quiz «¿Qué le regalo?»: '+C.url;
 h+='<div class="acc"><a class="btn verde" href="https://wa.me/?text='+encodeURIComponent(tx)+'" target="_blank" rel="noopener">Compartir por WhatsApp</a><button class="btn claro" data-otra>🔁 Buscar para alguien más</button></div></div>';
 app.innerHTML=h;window.scrollTo({top:app.offsetTop-10,behavior:'smooth'});
 mas.innerHTML='<div class="extra"><h3>🎄 ¿Y tú qué quieres?</h3><p style="margin:0 0 10px">Crea tu árbol de deseos gratis y comparte tu lista para que te regalen justo lo que quieres.</p><a class="btn rojo" href="'+esc(C.arbol)+'">Crear mi árbol</a></div><div class="extra"><h3>📲 Ofertas reales todos los días</h3><p style="margin:0 0 10px">Recibe gratis en tu celular las mejores ofertas, revisadas por nosotros.</p><a class="btn claro" href="'+esc(C.tg)+'" rel="nofollow">Unirme a Telegram</a></div>'}
pinta();
})();
</script></body></html>
HTML;
}
