/**
 * UO-TIENDA-FEED v1.2.0 (31 dic 2026) · Los productos de la tienda propia dentro del mismo feed que las ofertas de afiliado.
 * Sergio (31 dic, 03:01 y 03:11): «que todo salga en el mismo feed»; «visible solo para mí hasta que yo decida aprobar», y eso hasta que la tienda pueda vender de principio a fin.
 * - Lee tienda-privado/feed.json, que escribe la tienda (uo-gestion/inc/listo.php). Ese archivo no es público.
 * - Solo lo ve la cuenta 1 mientras «abierta» no sea 1. Se abre en /panel-tienda/?v=listo, con todos los pasos listos y su confirmación.
 * - La portada (941) recibe window.UOTF: el primero después de 3 ofertas y luego máximo 1 por cada 8. Entra en Nuevas, Para ti y los filtros (tienda, precio, categoría). No en Mejores: ahí se entra por votos.
 * - Envío (Sergio, 31 dic, 03:26): si su bodega tiene más productos, invita a juntarlos en un solo envío; si va solo, muestra su envío individual, sin mínimo; si el carrito ya paga ese envío (cookie uo_junta), dice «Se suma a tu envío».
 * - No sale a reels, redes, canales, buscador, cupones ni al archivo público de ofertas.
 * Apagar: uotf_off=1. Doc: areas/tienda/feed-mezclado.md
 */
if (!function_exists('uotf_datos')) {
function uotf_datos() { static $d = null; if ($d === null) { $f = dirname(untrailingslashit(ABSPATH)) . '/tienda-privado/feed.json'; $j = is_readable($f) ? json_decode((string) file_get_contents($f), true) : null; $d = is_array($j) && !empty($j['o']) && ($j['ts'] ?? 0) > time() - 2 * DAY_IN_SECONDS ? $j : array(); } return $d; }
function uotf_solo() { return get_current_user_id() === 1 && current_user_can('manage_options'); }
function uotf_ve() { if (get_option('uotf_off')) { return false; } $pub = false; if (!uotf_solo()) { $d = uotf_datos(); $pub = !empty($d['abierta']); return $pub; } return (bool) uotf_datos(); }
function uotf_cat($s) { return array('audio' => 'pantallas-tv-audio', 'belleza' => 'belleza-y-cuidado-personal', 'deportes' => 'deportes-y-aire-libre', 'herramientas-y-auto' => 'herramientas-y-mejoras-el-hogar', 'juguetes' => 'juguetes-y-ninos', 'navidad' => 'festividades', 'tecnologia' => 'electronica-y-tecnologia')[$s] ?? $s; }
/* por turnos entre categorías y en otro orden cada día, para que no salgan siempre los mismos */
function uotf_filas() {
    $g = array(); $h = wp_date('Ymd'); foreach (uotf_datos()['o'] as $x) { if (strpos((string) $x['u'], 'https://tienda.ultraofertas.mx/') !== 0) { continue; } $x['k'] = crc32($h . $x['i']); $g[$x['c']][] = $x; }
    foreach ($g as &$l) { usort($l, function ($a, $b) { return $a['k'] <=> $b['k']; }); } unset($l); $o = array();
    while ($g) { foreach ($g as $c => $l) { $x = array_shift($g[$c]); $n = $x['n']; $o[] = array('t' . $x['i'], (int) $x['f'], mb_strlen($n) > 110 ? mb_substr($n, 0, 108) . '…' : $n, $x['u'], $x['im'], uotf_cat($c), (float) $x['p'], (float) $x['a'], $x['v'] !== '' ? $x['v'] : 'UltraOfertas', $x['e'], (float) $x['m'], (int) ($x['j'] ?? 0), (string) ($x['b'] ?? ''), (int) $x['i']); if (!$g[$c]) { unset($g[$c]); } } }
    return $o;
}
/* lo llama el bloque de ofertas (941) antes de su script */
function uotf_js() {
    if (!uotf_ve()) { return ''; } $d = uotf_datos(); $pre = empty($d['abierta']);
    return '<style>.tf .ti{color:#8A3A00;font-weight:600}.tf .tfe{display:block;margin-top:4px;font-size:14px;line-height:1.35;color:var(--g)}.tf .tfp{align-self:flex-start;margin:1px 0;padding:3px 8px;border-radius:9px;background:#E3E9F8;color:#1E3A8A;font-size:12px;font-weight:600;line-height:1.3}html.osc .tf .ti{color:#FFC72E}.tf .tfe a{color:#2A56C6;font-weight:600;text-decoration:underline}.tf .tfs{color:#0B7A4B}html.osc .tf .tfe a{color:#A9C0FF}html.osc .tf .tfs{color:#7FE0AE}.tf .vo{background:var(--y);color:#12234A;font-weight:700}</style><script data-no-optimize="1" data-cfasync="false">window.UOTF=(function(){var W=' . wp_json_encode(uotf_filas(), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ',PRE=' . ($pre ? 1 : 0) . ';' . <<<'JS'
var E=function(t){return String(t).replace(/[&<>"]/g,function(c){return{"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]})},$=function(n){return"$"+Math.round(n).toLocaleString("en-US")},R=[],PR=3,CADA=8,CK=/(?:^|; )uo_junta=([^;]*)/.exec(document.cookie),YA=CK?decodeURIComponent(CK[1]).split("."):[],ya=function(b){return b&&YA.indexOf(b)>-1};
function carta(w){var g={},t=E(w[2]),u=E(w[3]),p=w[6],a=w[7],r=a>p?Math.floor((1-p/a)*100):0;try{g=JSON.parse(localStorage.getItem("uomv_g"))||{}}catch(e){}
return'<article class="o tf" data-id="'+w[0]+'"><a class="im" href="'+u+'" tabindex="-1" aria-hidden="true"><img loading="lazy" width="300" height="300" src="'+E(w[4])+'" alt="'+t+'">'+(r>=5?"<b>−"+r+"%</b>":"")+'</a><div class="tx"><span class="ti">Vendido por '+E(w[8])+'</span><a class="no" href="'+u+'">'+t+"</a>"+(PRE?'<span class="tfp">Solo tú lo ves</span>':"")+(a?'<span class="av">Antes, en esta tienda</span>':"")+'<span class="pr"><strong>'+$(p)+"</strong>"+(a?"<s>"+$(a)+"</s>":"")+"</span>"+(w[9]!=null?'<span class="tfe">'+(w[9]>0?w[11]?ya(w[12])?'<b class="tfs">Se suma a tu envío</b>, no pagas otro':"Envío "+$(w[9])+'. <a href="https://tienda.ultraofertas.mx/mismo-envio/?con='+w[13]+'">Junta varios</a> y pagas uno solo'+(w[10]>p?". Mínimo "+$(w[10])+" entre todos":""):"Envío individual "+$(w[9]):"Envío incluido")+"</span>":"")+'</div><a class="vo" href="'+u+'">Comprar aquí</a><div class="ac"><button type="button" data-a="g" aria-label="Guardar producto" aria-pressed="'+!!g[w[0]]+'"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path d="M6 3.500h12V21l-6-4.500L6 21z"/></svg><span>Guardar</span></button><button type="button" data-a="c" aria-label="Compartir producto"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path d="M12 15V3M7.500 7L12 3l4.500 4M5 12v8h14v-8"/></svg><span>Compartir</span></button></div></article>'}
return{
/* mete la tienda y sus categorías en las listas de los filtros, y arma filas iguales a las de las ofertas */
une:function(J){if(R.length)return;var t={},c={},nt=J.ti.length;W.forEach(function(w){if(!(w[8] in t)){t[w[8]]=nt++;J.ti.push([w[8]==="UltraOfertas"?"ultraofertas":"v-"+w[8].toLowerCase().replace(/[^a-z0-9]+/g,"-"),w[8],0])}J.ti[t[w[8]]][2]++;var i=-1;J.ca.some(function(x,n){if(x[0]===w[5]){i=n;return 1}});if(i>-1)J.ca[i][2]++;R.push([w[0],w[1],w[2],"",w[4],t[w[8]],i>-1?[i]:[],w[6],w[7],"","",0,w])})},
carta:function(o){return carta(o[12])},
/* con orden pedido (precio, rebaja) van en su lugar; sin orden, repartidos */
mezcla:function(l,f,pasa,ordena){var m=R.filter(function(o){return pasa(o,f)});if(!m.length)return l;if(!l.length)return ordena(m,f);if(f.o&&f.o!=="n")return ordena(l.concat(m),f);var s=[],n=CADA-PR;l.forEach(function(o){s.push(o);if(++n>=CADA&&m.length){s.push(m.shift());n=0}});return s},
/* cuadrículas que ya traen tarjetas pintadas (Nuevas y Para ti) */
reparte:function(z,cs){if(!z)return;var ya={},n=CADA-PR,q;[].forEach.call(z.querySelectorAll(".tf"),function(x){ya[x.dataset.id]=1});q=W.filter(function(w){return!ya[w[0]]&&(!cs||cs.indexOf(w[5])>-1)});[].slice.call(z.children).forEach(function(x){if(!x.classList.contains("o"))return;if(x.classList.contains("tf")){n=0;return}n++;var s=x.nextElementSibling;if(n>=CADA&&q.length&&!(s&&s.classList.contains("tf"))){x.insertAdjacentHTML("afterend",carta(q.shift()));n=0}})}
}})()
JS
    . ';</script>';
}
}
