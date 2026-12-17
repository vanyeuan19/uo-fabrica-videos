/* UO-LISTA · Lista de compras compartida en /lista/ (17 dic 2026, Claude)
   - Crear una lista (con o sin plantilla) -> enlace /lista/<codigo>/ que se comparte por WhatsApp; todos los que tienen el enlace agregan y tachan.
   - Se actualiza sola cada pocos segundos. Junto a cada producto, «💲 Precios»: mejores precios del catálogo y de Amazon con enlace de afiliado.
   - Sin cuentas. Escotilla: opción uolista_off = 1. */
if (!defined('ABSPATH')) { return; }
define('UOLISTA_V', '1');
function uolista_t($x = '') { global $wpdb; return $wpdb->prefix . ($x === 'i' ? 'uolista_item' : 'uolista'); }
function uolista_listo() {
    if (get_option('uolista_db') === UOLISTA_V) { return; }
    global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php'; $c = $wpdb->get_charset_collate();
    dbDelta('CREATE TABLE ' . uolista_t() . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 codigo varchar(8) NOT NULL,
 nombre varchar(60) NOT NULL,
 rev int(11) NOT NULL DEFAULT 0,
 creado datetime NOT NULL,
 actualizado datetime NOT NULL,
 PRIMARY KEY  (id),
 UNIQUE KEY codigo (codigo)
) $c;");
    dbDelta('CREATE TABLE ' . uolista_t('i') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 lista_id bigint(20) unsigned NOT NULL,
 texto varchar(80) NOT NULL,
 cant varchar(20) NOT NULL DEFAULT '',
 hecho tinyint(1) NOT NULL DEFAULT 0,
 quien varchar(30) NOT NULL DEFAULT '',
 creado datetime NOT NULL,
 PRIMARY KEY  (id),
 KEY lista_id (lista_id)
) $c;");
    update_option('uolista_db', UOLISTA_V, false);
}
function uolista_ev($e) { $o = get_option('uolista_ev', array()); if (!is_array($o)) { $o = array(); } $d = current_time('Y-m-d'); $o[$d][$e] = (isset($o[$d][$e]) ? (int) $o[$d][$e] : 0) + 1; if (count($o) > 120) { ksort($o); $o = array_slice($o, -120, null, true); } update_option('uolista_ev', $o, false); }
function uolista_freno($k, $n, $seg) { $ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''); $t = 'uolista_f_' . $k . substr(md5($ip . wp_salt('nonce')), 0, 12); $v = (int) get_transient($t); if ($v >= $n) { return false; } set_transient($t, $v + 1, $seg); return true; }
function uolista_txt($s, $max) { $s = wp_strip_all_tags((string) wp_unslash($s)); $s = preg_replace('~https?://\S+|www\.\S+~i', '', $s); $s = trim(preg_replace('~\s+~', ' ', $s)); return mb_substr($s, 0, $max); }
function uolista_plantillas() {
    return array(
        'super'   => array('Súper de la semana', array('Leche', 'Huevo', 'Tortillas', 'Pan', 'Frijol', 'Arroz', 'Jitomate', 'Cebolla', 'Aguacate', 'Pollo', 'Papel de baño', 'Jabón para trastes')),
        'utiles'  => array('Útiles escolares', array('Cuadernos', 'Lápices', 'Plumas', 'Colores', 'Goma y sacapuntas', 'Tijeras', 'Pegamento', 'Regla', 'Mochila', 'Lonchera')),
        'cena'    => array('Cena de Navidad', array('Pavo o pierna', 'Bacalao', 'Romeritos', 'Ensalada de manzana', 'Ponche', 'Sidra', 'Uvas para Año Nuevo', 'Desechables', 'Hielo')),
        'bebe'    => array('Lo del bebé', array('Pañales', 'Toallitas húmedas', 'Fórmula', 'Crema para rozaduras', 'Biberones', 'Pijamas', 'Shampoo de bebé')),
        'mudanza' => array('Mudanza', array('Cajas', 'Cinta canela', 'Plástico de burbujas', 'Marcadores', 'Bolsas de basura', 'Productos de limpieza')),
    );
}
function uolista_get($cod) { global $wpdb; if (!preg_match('~^[a-z0-9]{7}$~', (string) $cod)) { return null; } return $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uolista_t() . ' WHERE codigo=%s', $cod), ARRAY_A); }
function uolista_toca($l) { global $wpdb; $wpdb->query($wpdb->prepare('UPDATE ' . uolista_t() . ' SET rev=rev+1, actualizado=%s WHERE id=%d', current_time('mysql'), $l['id'])); }

add_action('wp_ajax_uolista', 'uolista_ajax'); add_action('wp_ajax_nopriv_uolista', 'uolista_ajax');
function uolista_ajax() {
    nocache_headers(); uolista_listo(); global $wpdb;
    $op = isset($_REQUEST['op']) ? sanitize_key($_REQUEST['op']) : ''; $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    $R = function ($k, $d = '') { return isset($_REQUEST[$k]) ? wp_unslash($_REQUEST[$k]) : $d; };
    if (get_option('uolista_off')) { wp_send_json(array('ok' => false, 'error' => 'Vuelve en un rato.')); }
    $limpio = function ($s) { return !function_exists('uoarbol_limpio') || uoarbol_limpio($s, true); };
    if ($op === 'crear') {
        if (!$post || !uolista_freno('c', 10, HOUR_IN_SECONDS)) { wp_send_json(array('ok' => false, 'error' => 'Has creado varias listas seguidas. Intenta en un rato.')); }
        $pl = uolista_plantillas(); $p = sanitize_key($R('plantilla'));
        $nom = uolista_txt($R('nombre'), 60); if ($nom === '' && isset($pl[$p])) { $nom = $pl[$p][0]; } if ($nom === '') { $nom = 'Mi lista'; }
        if (!$limpio($nom)) { wp_send_json(array('ok' => false, 'error' => 'El nombre tiene palabras no permitidas.')); }
        $abc = 'abcdefghjkmnpqrstuvwxyz23456789'; $cod = '';
        for ($i = 0; $i < 20 && $cod === ''; $i++) { $c = ''; for ($j = 0; $j < 7; $j++) { $c .= $abc[random_int(0, strlen($abc) - 1)]; } if (!uolista_get($c)) { $cod = $c; } }
        $ahora = current_time('mysql');
        $wpdb->insert(uolista_t(), array('codigo' => $cod, 'nombre' => $nom, 'creado' => $ahora, 'actualizado' => $ahora)); $lid = $wpdb->insert_id;
        if (!$lid) { wp_send_json(array('ok' => false, 'error' => 'No se pudo crear. Intenta de nuevo.')); }
        if (isset($pl[$p])) { foreach ($pl[$p][1] as $t) { $wpdb->insert(uolista_t('i'), array('lista_id' => $lid, 'texto' => $t, 'creado' => $ahora)); } }
        uolista_ev('lista');
        wp_send_json(array('ok' => true, 'codigo' => $cod, 'url' => home_url('/lista/' . $cod . '/')));
    }
    if ($op === 'precio') {
        $q = uolista_txt($R('q'), 60);
        if (mb_strlen($q) < 2 || !function_exists('uoarbol_buscar')) { wp_send_json(array('ok' => false, 'error' => 'Sin precios para esto.')); }
        if (!uolista_freno('p', 40, 10 * MINUTE_IN_SECONDS)) { wp_send_json(array('ok' => false, 'error' => 'Espera un momento.')); }
        $r = uoarbol_buscar($q); $out = array();
        foreach (array_merge($r['ofertas'], $r['amazon']) as $it) { if ($it['precio'] <= 0) { continue; } $it['ir'] = home_url('/lista/ir/' . $it['ref']); $out[] = $it; }
        usort($out, function ($a, $b) { return $a['precio'] <=> $b['precio']; });
        uolista_ev('precio');
        wp_send_json(array('ok' => true, 'items' => array_slice($out, 0, 4)));
    }
    $l = uolista_get(strtolower((string) $R('codigo')));
    if (!$l) { wp_send_json(array('ok' => false, 'error' => 'Esta lista no existe.')); }
    if ($op === 'ver') {
        if ((int) $R('rev', -1) === (int) $l['rev']) { wp_send_json(array('ok' => true, 'igual' => true)); }
        $it = $wpdb->get_results($wpdb->prepare('SELECT id, texto, cant, hecho, quien FROM ' . uolista_t('i') . ' WHERE lista_id=%d ORDER BY hecho ASC, id ASC', $l['id']), ARRAY_A);
        foreach ($it as &$x) { $x['id'] = (int) $x['id']; $x['hecho'] = (int) $x['hecho']; } unset($x);
        wp_send_json(array('ok' => true, 'nombre' => $l['nombre'], 'rev' => (int) $l['rev'], 'items' => $it));
    }
    if (!$post) { wp_send_json(array('ok' => false), 405); }
    if (!uolista_freno('e' . $l['id'], 240, HOUR_IN_SECONDS)) { wp_send_json(array('ok' => false, 'error' => 'Demasiados cambios seguidos. Espera un momento.')); }
    if ($op === 'agregar') {
        $t = uolista_txt($R('texto'), 80); if ($t === '') { wp_send_json(array('ok' => false, 'error' => 'Escribe qué falta.')); }
        if (function_exists('uoarbol_limpio') && !uoarbol_limpio($t, false)) { wp_send_json(array('ok' => false, 'error' => 'Eso tiene palabras no permitidas.')); }
        if ((int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uolista_t('i') . ' WHERE lista_id=%d', $l['id'])) >= 150) { wp_send_json(array('ok' => false, 'error' => 'La lista ya tiene 150 cosas. Borra las tachadas.')); }
        $wpdb->insert(uolista_t('i'), array('lista_id' => $l['id'], 'texto' => $t, 'cant' => uolista_txt($R('cant'), 20), 'quien' => uolista_txt($R('quien'), 30), 'creado' => current_time('mysql')));
        uolista_toca($l); wp_send_json(array('ok' => true));
    }
    $iid = (int) $R('id');
    if ($op === 'tachar') { $wpdb->query($wpdb->prepare('UPDATE ' . uolista_t('i') . ' SET hecho=1-hecho WHERE id=%d AND lista_id=%d', $iid, $l['id'])); uolista_toca($l); wp_send_json(array('ok' => true)); }
    if ($op === 'quitar') { $wpdb->delete(uolista_t('i'), array('id' => $iid, 'lista_id' => $l['id'])); uolista_toca($l); wp_send_json(array('ok' => true)); }
    if ($op === 'limpiar') { $wpdb->delete(uolista_t('i'), array('lista_id' => $l['id'], 'hecho' => 1)); uolista_toca($l); wp_send_json(array('ok' => true)); }
    wp_send_json(array('ok' => false), 400);
}

add_action('template_redirect', function () {
    $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    if (!preg_match('~^/lista(?:/([a-z0-9]{7})|/ir/([pa][A-Za-z0-9]{1,20}))?/?$~', $path, $m) || get_option('uolista_off')) { return; }
    if (!empty($m[2])) {
        $x = get_transient('uoarbol_ref_' . md5($m[2])); nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        if (!is_array($x) || empty($x['url_af'])) { wp_redirect(home_url('/lista/'), 302); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { uolista_ev('clic'); }
        wp_redirect($x['url_af'], 302); exit;
    }
    $cod = isset($m[1]) ? $m[1] : '';
    status_header(200); header('Content-Type: text/html; charset=utf-8'); if ($cod !== '') { header('X-Robots-Tag: noindex, nofollow'); }
    $pl = array(); foreach (uolista_plantillas() as $k => $v) { $pl[$k] = $v[0]; }
    $cfg = array('ajax' => admin_url('admin-ajax.php'), 'base' => home_url('/lista/'), 'codigo' => $cod, 'pl' => $pl, 'quiz' => home_url('/que-le-regalo/'));
    echo uolista_html($cfg); exit;
}, 0);

function uolista_html($cfg) {
    $c = wp_json_encode($cfg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); $home = esc_url(home_url('/'));
    return <<<HTML
<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Lista de compras compartida gratis | UltraOfertas</title><meta name="description" content="Haz tu lista del súper, útiles o lo del bebé y compártela por WhatsApp: todos agregan y tachan al momento, y ves los mejores precios de cada cosa.">
<meta property="og:title" content="🛒 Lista de compras compartida"><meta property="og:description" content="Agrega lo que falte y tacha lo que ya compraste. Se actualiza para todos."><meta name="theme-color" content="#0d4f6b">
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Nunito:wght@500;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font-family:Nunito,system-ui,sans-serif;background:#f2f7f9;color:#1b2a30}
.top{background:#0d4f6b;color:#fff;display:flex;justify-content:space-between;align-items:center;padding:12px 16px}.top a{color:#fff;font-weight:800;text-decoration:none}.top small a{font-weight:600;opacity:.85;text-decoration:underline}
.hero{background:radial-gradient(120% 90% at 50% 0%,#1a7fa0,#0d4f6b 60%,#083346);color:#fff;text-align:center;padding:22px 16px 32px}.hero h1{font-family:Fraunces,serif;font-size:clamp(26px,7vw,40px);margin:4px 0 8px;line-height:1.1}.hero h1 em{color:#ffd166;font-style:normal}.hero p{margin:0 auto;max-width:520px;opacity:.9}
.wrap{max-width:620px;margin:0 auto;padding:0 14px}.caja{background:#fff;border-radius:20px;box-shadow:0 10px 30px rgba(13,79,107,.12);margin:-18px auto 16px;padding:16px}
.btn{border:0;border-radius:14px;padding:12px 16px;font:inherit;font-weight:800;cursor:pointer;text-decoration:none;display:inline-block;font-size:15.5px}.az{background:#0d4f6b;color:#fff}.oro{background:#ffd166;color:#1b2a30}.wa{background:#25d366;color:#fff}.cl{background:#fff;border:2px solid #dde8ec;color:#1b2a30}
.pls{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:10px 0}.pls button{border:2px solid #e2ecef;background:#fff;border-radius:14px;padding:12px 8px;font:inherit;font-weight:800;cursor:pointer}.pls button span{display:block;font-size:24px}
input.c{width:100%;border:2px solid #dde8ec;border-radius:12px;padding:12px;font:inherit;font-size:16px}
.add{display:flex;gap:8px;position:sticky;top:0;background:#fff;padding:4px 0 10px;z-index:2}.add input{flex:1;border:2px solid #dde8ec;border-radius:12px;padding:12px;font:inherit;font-size:16px;min-width:0}.add .q{flex:0 0 74px}
ul{list-style:none;margin:0;padding:0}li{border-top:1px solid #edf2f4;padding:10px 0}li .f{display:flex;align-items:center;gap:10px}
li .ck{width:28px;height:28px;border-radius:9px;border:2px solid #9fbfca;flex:0 0 28px;display:flex;align-items:center;justify-content:center;cursor:pointer;background:#fff;font-size:16px}
li.h .ck{background:#2e9e6b;border-color:#2e9e6b;color:#fff}li .tx{flex:1;font-weight:700;font-size:16px;cursor:pointer}li.h .tx{text-decoration:line-through;color:#8aa0a8}li .tx small{display:block;color:#8aa0a8;font-weight:600;font-size:12px}
li .pr,li .x{border:0;background:#eef6f9;border-radius:10px;padding:6px 8px;font:inherit;font-weight:800;font-size:13px;cursor:pointer;color:#0d4f6b}li .x{background:none;color:#a0aeb3;font-size:18px}
.precios{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin:10px 0 2px 38px}.precios a{display:flex;gap:8px;align-items:center;border:1px solid #e6eef1;border-radius:12px;padding:6px;text-decoration:none;color:inherit;font-size:12.5px;line-height:1.25}.precios img{width:44px;height:44px;object-fit:contain;flex:0 0 44px}.precios b{display:block;font-size:14px}
.pie2{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:14px}.vacio{text-align:center;color:#8aa0a8;padding:16px 0}.err{color:#c62828;font-weight:700;min-height:18px}
.est{font-size:12px;color:#8aa0a8;text-align:right;margin-top:-6px}
.pie{color:#7d9198;font-size:12.5px;text-align:center;padding:10px 16px 30px;max-width:620px;margin:0 auto}
</style></head><body>
<div class="top"><a href="$home">UltraOfertas</a><small><a href="{$cfg['base']}">Nueva lista</a></small></div>
<div id="app"></div>
<p class="pie">#Publicidad: los precios llevan a tiendas con enlaces de afiliado; si compras, UltraOfertas puede ganar una comisión sin costo extra para ti. Como afiliado de Amazon, gano por compras que cumplan los requisitos. Los precios cambian: confírmalos en la tienda.</p>
<script>
(function(){var C=$c,app=document.getElementById('app'),L=null,rev=-1,quien='';try{quien=localStorage.getItem('uolista_quien')||''}catch(e){}
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function \$(s){return document.querySelector(s)}function din(n){return '$'+Math.round(n).toLocaleString('es-MX')}
function api(op,d,post){var p=new URLSearchParams({action:'uolista',op:op});for(var k in d)p.set(k,d[k]);return (post?fetch(C.ajax,{method:'POST',body:p}):fetch(C.ajax+'?'+p.toString())).then(function(r){return r.json()})}
var EMO={super:'🛒',utiles:'✏️',cena:'🍗',bebe:'🍼',mudanza:'📦'};
function mias(){try{return JSON.parse(localStorage.getItem('uolista_mias')||'[]')}catch(e){return []}}
function guardaMia(c,n){try{var m=mias().filter(function(x){return x.c!==c});m.unshift({c:c,n:n});localStorage.setItem('uolista_mias',JSON.stringify(m.slice(0,10)))}catch(e){}}
function inicio(){var m=mias();app.innerHTML='<section class="hero"><div style="font-size:38px">🛒</div><h1>Lista de compras <em>compartida</em></h1><p>Haz tu lista y compártela por WhatsApp. Todos agregan y tachan al momento, y ves los mejores precios de cada cosa.</p></section><div class="wrap"><div class="caja">'+
 '<input class="c" id="n" maxlength="60" placeholder="Nombre de la lista (ej. Súper de la semana)"><p style="margin:12px 0 4px;font-weight:800">O empieza con una plantilla:</p><div class="pls">'+Object.keys(C.pl).map(function(k){return '<button data-pl="'+k+'"><span>'+(EMO[k]||'📝')+'</span>'+esc(C.pl[k])+'</button>'}).join('')+'</div><div class="err" id="e"></div><button class="btn az" id="b" style="width:100%">Crear lista vacía</button>'+
 (m.length?'<p style="margin:16px 0 6px;font-weight:800">Tus listas</p>'+m.map(function(x){return '<a class="btn cl" style="display:block;margin-bottom:6px" href="'+C.base+x.c+'/">'+esc(x.n)+'</a>'}).join(''):'')+'</div></div>';
 function crea(pl){var b=\$('#b');b.disabled=true;api('crear',{nombre:\$('#n').value,plantilla:pl||''},true).then(function(r){b.disabled=false;if(!r.ok){\$('#e').textContent=r.error||'No se pudo.';return}location.href=r.url})}
 \$('#b').onclick=function(){crea('')};app.querySelector('.pls').onclick=function(e){var b=e.target.closest('[data-pl]');if(b)crea(b.dataset.pl)}}
function pinta(){var I=L.items,pend=I.filter(function(x){return !x.hecho}).length,ab=window._ab||{};
 var h='<section class="hero" style="padding-bottom:30px"><div style="font-size:32px">🛒</div><h1>'+esc(L.nombre)+'</h1><p>'+pend+' por comprar · '+(I.length-pend)+' ya comprado'+(I.length-pend===1?'':'s')+'</p></section><div class="wrap"><div class="caja">'+
 '<div class="add"><input id="t" maxlength="80" placeholder="¿Qué falta?" enterkeyhint="done"><input id="q" class="q" maxlength="20" placeholder="Cant."><button class="btn az" id="ag">+</button></div><div class="err" id="e"></div>';
 h+=I.length?'<ul>'+I.map(function(x){return '<li class="'+(x.hecho?'h':'')+'"><div class="f"><div class="ck" data-ck="'+x.id+'">'+(x.hecho?'✓':'')+'</div><div class="tx" data-ck="'+x.id+'">'+esc(x.texto)+(x.cant?' · '+esc(x.cant):'')+(x.quien?'<small>'+esc(x.quien)+'</small>':'')+'</div>'+(x.hecho?'':'<button class="pr" data-pr="'+x.id+'">💲 Precios</button>')+'<button class="x" data-x="'+x.id+'" aria-label="Quitar">✕</button></div>'+(ab[x.id]?'<div class="precios" id="p'+x.id+'">'+ab[x.id]+'</div>':'')+'</li>'}).join('')+'</ul>':'<div class="vacio">La lista está vacía. Agrega lo primero arriba.</div>';
 h+='<div class="est">Se actualiza sola para todos</div><div class="pie2"><a class="btn wa" id="wa" target="_blank" rel="noopener">Compartir por WhatsApp</a>'+(I.length-pend?'<button class="btn cl" id="lim">Borrar tachados</button>':'')+'</div></div>'+
 '<div class="caja" style="margin-top:0;text-align:center"><b>🎁 ¿Buscas un regalo?</b><p style="margin:6px 0 10px">Te decimos qué regalar en 1 minuto, con ofertas reales.</p><a class="btn oro" href="'+C.quiz+'">¿Qué le regalo?</a></div></div>';
 var foco=document.activeElement&&document.activeElement.id,tv=\$('#t')?\$('#t').value:'',qv=\$('#q')?\$('#q').value:'';app.innerHTML=h;\$('#t').value=tv;\$('#q').value=qv;if(foco==='t'||foco==='q')\$('#'+foco).focus();
 \$('#wa').href='https://wa.me/?text='+encodeURIComponent('🛒 Te comparto la lista «'+L.nombre+'». Agrega lo que falte y tacha lo que compres: '+C.base+C.codigo+'/');
 var ag=function(){var t=\$('#t').value.trim();if(!t)return;if(!quien){quien=(prompt('¿Cómo te llamas? (para que sepan quién lo agregó)')||'').trim().slice(0,30);try{localStorage.setItem('uolista_quien',quien)}catch(e){}}
  \$('#t').value='';var q=\$('#q').value.trim();\$('#q').value='';L.items.push({id:0,texto:t,cant:q,hecho:0,quien:quien});pinta();\$('#t').focus();api('agregar',{codigo:C.codigo,texto:t,cant:q,quien:quien},true).then(function(r){if(!r.ok){\$('#e').textContent=r.error||'No se pudo agregar.'}carga(true)})};
 \$('#ag').onclick=ag;\$('#t').onkeydown=function(e){if(e.key==='Enter')ag()};var lim=\$('#lim');if(lim)lim.onclick=function(){api('limpiar',{codigo:C.codigo},true).then(function(){carga(true)})}}
app.addEventListener('click',function(e){if(!L)return;var b=e.target.closest('[data-ck],[data-x],[data-pr]');if(!b)return;
 if(b.dataset.ck){var id=+b.dataset.ck;L.items.forEach(function(x){if(x.id===id)x.hecho=1-x.hecho});pinta();api('tachar',{codigo:C.codigo,id:id},true).then(function(){carga(true)});return}
 if(b.dataset.x){var id2=+b.dataset.x;L.items=L.items.filter(function(x){return x.id!==id2});pinta();api('quitar',{codigo:C.codigo,id:id2},true).then(function(){carga(true)});return}
 if(b.dataset.pr){var id3=+b.dataset.pr,it=L.items.filter(function(x){return x.id===id3})[0];window._ab=window._ab||{};if(window._ab[id3]){delete window._ab[id3];pinta();return}
  window._ab[id3]='<span style="color:#8aa0a8">Buscando precios…</span>';pinta();api('precio',{q:it.texto}).then(function(r){window._ab[id3]=r.ok&&r.items.length?r.items.map(function(p){return '<a href="'+esc(p.ir)+'" target="_blank" rel="nofollow sponsored noopener"><img src="'+esc(p.img)+'" alt="" loading="lazy"><span><b>'+din(p.precio)+'</b>'+esc(p.tienda||'')+' · '+esc((p.titulo||'').slice(0,40))+'</span></a>'}).join(''):'<span style="color:#8aa0a8">No encontramos precios para esto.</span>';pinta()})}});
function carga(forzar){return api('ver',{codigo:C.codigo,rev:forzar?-1:rev}).then(function(r){if(!r.ok){app.innerHTML='<section class="hero"><h1>Esta lista no existe</h1><p><a href="'+C.base+'" style="color:#ffd166">Crea una lista gratis</a></p></section>';return}if(r.igual)return;L=r;rev=r.rev;guardaMia(C.codigo,r.nombre);pinta()})}
if(C.codigo){carga(true);setInterval(function(){if(!document.hidden)carga(false)},6000);document.addEventListener('visibilitychange',function(){if(!document.hidden)carga(false)})}else inicio();
})();
</script></body></html>
HTML;
}
