/**
 * UO-VIVO v1.0.0 (30 dic 2026) · Ofertas nuevas en vivo en la portada.
 * Sergio (30 dic, 00:47 y 00:48): «ya teníamos algo parecido… haz una mezcla de los dos y que quede muy bien».
 * - Del aviso anterior (92, que solo salía en la portada clásica): revisar cada 60 s, partir de lo más nuevo que trae la página (sirve con la caché) y poder cerrarlo.
 * - Nuevo: dice cuántas son, no recarga ni mueve la lista; al tocarlo suben a «Recién encontradas» con la misma tarjeta. Con la pestaña de fondo, el número sale en el título.
 * - Si al abrir la página ya había más nuevas y la lista todavía no se ve, entran solas, sin aviso.
 * - Carga: el teléfono lee uploads/uo-vivo/n.json (menos de 1 KB, sin PHP). Se escribe al publicar y con el revisor de precios de cada 15 min. Las tarjetas (c.json) solo se piden al usarlas.
 * - El 92 sigue igual en /?clasico=1; nunca salen los dos.
 * Apagar: uovi_off=1
 */
if (!function_exists('uovi_on')) {
function uovi_on() { return !get_option('uovi_off') && function_exists('uomv_ofertas') && function_exists('uomv_carta'); }
function uovi_dir() { $u = wp_upload_dir(null, false); return array($u['basedir'] . '/uo-vivo', set_url_scheme($u['baseurl'], 'https') . '/uo-vivo'); }
function uovi_escribe() {
    if (!uovi_on()) { return 0; } $L = uomv_ofertas('', array(), 24); if (!$L) { return 0; } usort($L, function ($a, $b) { return $b['h'] <=> $a['h']; });
    $d = uovi_dir()[0]; if (!is_dir($d) && !wp_mkdir_p($d)) { return 0; } $c = array(); foreach ($L as $o) { $c[$o['id']] = uomv_carta($o); }
    foreach (array('c' => $c, 'n' => array('t' => time(), 'l' => array_map(function ($o) { return array($o['id'], $o['h']); }, $L))) as $k => $v) { $t = $d . '/' . $k . '.tmp' . getmypid(); if (file_put_contents($t, wp_json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false || !@rename($t, $d . '/' . $k . '.json')) { @unlink($t); return 0; } }
    return count($L);
}
/* al publicar, vencer o borrar: una vez por petición, al final, cuando ya están precio y foto */
function uovi_luego() { static $y = 0; if ($y++) { return; } add_action('shutdown', function () { if (function_exists('fastcgi_finish_request')) { @fastcgi_finish_request(); } try { uovi_escribe(); } catch (Throwable $e) { update_option('uovi_err', $e->getMessage(), false); } }, 9999); }
add_action('transition_post_status', function ($n, $v, $p) { if ($p->post_type === 'post' && ($n === 'publish' || $v === 'publish') && $n !== $v) { uovi_luego(); } }, 99, 3);
add_action('uopm_check_prices_event', 'uovi_luego', 10060);
add_action('uomv_inicio_fin', function () {
    if (!uovi_on()) { return; } $d = get_transient('uomv_d3'); $m = 0; foreach ((array) ($d['f'] ?? array()) as $l) { foreach ((array) $l as $o) { $m = max($m, (int) ($o['h'] ?? 0)); } } if (!$m) { return; }
    echo '<style>#uovi{position:fixed;z-index:4;left:0;right:0;top:0;display:flex;justify-content:center;pointer-events:none;transform:translateY(-14px);opacity:0;transition:transform .28s cubic-bezier(.2,.8,.2,1),opacity .2s}#uovi.si{transform:none;opacity:1}#uovi div{display:flex;align-items:center;height:46px;border-radius:23px;background:var(--t);color:#fff;box-shadow:0 2px 4px rgba(24,40,84,.14),0 10px 28px rgba(24,40,84,.28);pointer-events:auto}#uovi button{height:46px;display:flex;align-items:center;gap:8px;font-size:15px;font-weight:600;color:#fff}#uovi button:first-child{padding:0 6px 0 16px;border-radius:23px 0 0 23px}#uovi button:last-child{width:44px;justify-content:center;border-radius:0 23px 23px 0;color:#B9C4DE}#uovi svg{color:var(--y);stroke-width:2.3}#uovi button:last-child svg{color:inherit;stroke-width:2}.o.uovn{box-shadow:0 0 0 2.5px var(--y),var(--s)}@media(prefers-reduced-motion:reduce){#uovi{transition:none}}</style>'
        . '<div id="uovi" role="status" hidden><div><button type="button">' . uomv_ic('sube', 18) . '<span></span></button><button type="button" aria-label="Cerrar aviso">' . uomv_ic('x', 17) . '</button></div></div>';
    echo '<script data-no-optimize="1">(function(){var D=document,U=' . wp_json_encode(uovi_dir()[1] . '/') . ',B=' . $m . ',P=D.getElementById("uovi"),b=P.querySelectorAll("button"),s=b[0].querySelector("span"),T=D.title,no={},N=[],ini=1,uf=0,q=function(x){return D.querySelector(x)},lis=function(){return q("[data-l=Todas]")};D.body.appendChild(P);
function alto(){var h=q("header");P.style.top=Math.max(0,h?h.getBoundingClientRect().bottom:0)+10+"px"}
function hay(i){return !!lis().querySelector(".o[data-id=\""+i+"\"]")}
function ve(){var n=N.length,k=n&&!D.body.classList.contains("nb");D.title=n&&D.hidden?"("+n+") "+T:T;if(k){s.textContent=n===1?"1 oferta nueva":n+" ofertas nuevas";alto();if(P.hidden){P.hidden=false;P.offsetWidth}P.classList.add("si")}else{P.classList.remove("si");P.hidden=true}}
function pide(f){return fetch(U+f,{credentials:"omit",cache:"no-cache"}).then(function(r){if(!r.ok)throw 0;return r.json()})}
function mira(){uf=Date.now();return pide("n.json").then(function(j){N=(j.l||[]).filter(function(x){return x[1]>B&&!no[x[0]]&&!hay(x[0])}).map(function(x){return x[0]});if(ini){ini=0;var o=q("#ofertas");if(N.length&&o&&scrollY<80&&!D.body.classList.contains("nb")&&o.getBoundingClientRect().top>innerHeight)return mete(N.slice(0,20),false).then(ve,ve)}ve()}).catch(function(){ini=0})}
function mete(l,marca){return pide("c.json").then(function(c){var z=lis(),g={},t=z.children.length;try{g=JSON.parse(localStorage.getItem("uomv_g"))||{}}catch(e){}[].forEach.call(z.querySelectorAll(".uovn"),function(o){o.classList.remove("uovn")});l.slice().reverse().forEach(function(i){if(!c[i]||hay(i))return;var x=D.createElement("div");x.innerHTML=c[i];var o=x.firstElementChild;if(!o)return;var k=o.querySelector("[data-a=g]");if(k)k.setAttribute("aria-pressed",!!g[i]);if(marca)o.classList.add("uovn");z.insertBefore(o,z.firstChild)});if(!marca)while(z.children.length>Math.max(t,1))z.removeChild(z.lastChild);l.forEach(function(i){no[i]=1});N=N.filter(function(i){return !no[i]})})}
b[0].onclick=function(){var l=N.slice();b[0].disabled=true;mete(l,true).then(function(){var f=q("[data-f=Todas]");if(f)f.click();var o=q("#ofertas");scrollTo({top:o.getBoundingClientRect().top+scrollY-((q("header")||{}).offsetHeight||110)-6,behavior:matchMedia("(prefers-reduced-motion: reduce)").matches?"auto":"smooth"});var a=lis().querySelector(".uovn .no");if(a)a.focus({preventScroll:true})}).catch(function(){location.reload()}).then(function(){b[0].disabled=false;ve()})};
b[1].onclick=function(){N.forEach(function(i){no[i]=1});N=[];ve()};
addEventListener("resize",function(){if(!P.hidden)alto()});addEventListener("hashchange",function(){setTimeout(ve,0)});D.addEventListener("visibilitychange",function(){if(!D.hidden&&Date.now()-uf>55000)mira();else ve()});
/* a la vista, cada minuto; de fondo, cada 5 y solo durante una hora */
var fo=0;setInterval(function(){if(!D.hidden){fo=0;mira()}else if(++fo<=60&&fo%5===0)mira()},60000);if("requestIdleCallback"in window)requestIdleCallback(mira,{timeout:4000});else setTimeout(mira,1500)})()</script>';
}, 40);
add_action('wp_ajax_uovi', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } wp_send_json(array('ok' => true, 'on' => uovi_on(), 'escritas' => ($_GET['op'] ?? '') === 'escribe' ? uovi_escribe() : null, 'err' => get_option('uovi_err'))); });
}
