/**
 * UO-DESEOS v1.0.1 (28 dic 2026) · «Mi lista de deseos» (/wishlist/) con las mismas tarjetas de la portada.
 * Sergio (28 dic, 16:35): «ayúdame a mejorar la página /wishlist, está horrible… haz que tenga el mismo feeling que el sitio».
 * Usa la lista de siempre del tema (meta _wished_posts, o la de visitante) y quita con su propio op rhwishlist. Suma lo guardado con el listón en este aparato (localStorage uomv_g).
 * Compartir: /wishlist/?wishlistids=1,2,3 (solo lectura). admin-ajax action=uodes op=cartas: tarjetas de ofertas publicadas. Apagar: uodes_off=1 (vuelve la tabla del tema).
 */
if (!function_exists('uodes_on')) {
function uodes_on() { return get_option('uodes_off') !== '1' && !is_admin() && is_page('wishlist') && function_exists('uoes_on') && uoes_on(); }
function uodes_num($v) { return (float) preg_replace('/[^\d.]/', '', str_replace(',', '', (string) $v)); }
function uodes_pesos($n) { return '$' . number_format($n, abs($n - round($n)) > .004 && $n < 1000 ? 2 : 0); }
/* La tienda sale del enlace; la etiqueta de la oferta a veces está equivocada. */
function uodes_tienda($id) {
    $h = strtolower(rawurldecode((string) get_post_meta($id, 'rehub_offer_product_url', true)));
    foreach (array('amazon.' => 'Amazon', 'amzn.' => 'Amazon', 'mercadolibre' => 'Mercado Libre', 'shein' => 'SHEIN', 'aliexpress' => 'AliExpress', 'walmart' => 'Walmart', 'temu.' => 'Temu', 'liverpool' => 'Liverpool', 'coppel' => 'Coppel') as $k => $n) { if (strpos($h, $k) !== false) { return $n; } }
    $t = wp_get_post_terms($id, 'dealstore', array('fields' => 'names')); $n = is_array($t) && $t ? html_entity_decode($t[0], ENT_QUOTES, 'UTF-8') : ''; return stripos($n, 'ultraofertas') === 0 ? '' : ($n === 'Aliexpress' ? 'AliExpress' : $n);
}
function uodes_ic($n, $z = 20) { return function_exists('uomv_ic') ? uomv_ic($n, $z) : ''; }
/* Una tarjeta. $modo: 'mia' (se quita de la lista), 'aqui' (guardada en este aparato), 'otra' (lista compartida) */
function uodes_carta($id, $modo) {
    $id = (int) $id; if (get_post_status($id) !== 'publish' || post_password_required($id) || !in_array(get_post_type($id), array('post', 'product'), true)) { return ''; }
    $n = html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8'); $u = get_permalink($id);
    $p = uodes_num(get_post_meta($id, 'rehub_offer_product_price', true) ?: get_post_meta($id, '_price', true)); $a = uodes_num(get_post_meta($id, 'rehub_offer_product_price_old', true) ?: get_post_meta($id, '_regular_price', true));
    $hoy = wp_date('Y-m-d H:i'); $fin = trim((string) get_post_meta($id, 'rehub_offer_coupon_date', true)); $cod = trim((string) get_post_meta($id, 'rehub_offer_product_coupon', true));
    $ya = get_post_meta($id, 're_post_expired', true) === '1' || ($fin !== '' && $fin < $hoy && $cod !== ''); $d = !$ya && $p > 0 && $a > $p ? (int) round((1 - $p / $a) * 100) : 0; $img = (string) get_the_post_thumbnail_url($id, 'medium_large'); $ti = uodes_tienda($id);
    $o = '<li class="dc' . ($ya ? ' ya' : '') . '" data-id="' . $id . '" data-m="' . $modo . '" data-p="' . $p . '" data-d="' . $d . '"><a class="di" href="' . esc_url($u) . '" tabindex="-1" aria-hidden="true">' . ($img ? '<img src="' . esc_url($img) . '" alt="" loading="lazy">' : '') . ($ya ? '<b class="te">Terminó</b>' : ($d >= 5 ? '<b>−' . $d . '%</b>' : '')) . '</a>'
        . '<div class="dt">' . ($ti !== '' ? '<span class="ds">' . esc_html($ti) . '</span>' : '') . '<a class="dn" href="' . esc_url($u) . '">' . esc_html($n) . '</a>' . ($p > 0 ? '<div class="dp"><strong>' . uodes_pesos($p) . '</strong>' . ($a > $p && !$ya ? ' <s>' . uodes_pesos($a) . '</s>' : '') . '</div>' : '');
    if ($cod !== '' && !$ya) { $o .= '<button type="button" class="dk" data-cod="' . esc_attr($cod) . '"><span>Cupón</span><b>' . esc_html($cod) . '</b></button>'; }
    $o .= '</div><div class="da"><a class="db" href="' . esc_url($ya ? home_url('/?s=' . rawurlencode(implode(' ', array_slice(preg_split('/[\s–—:,()"”]+/u', $n, -1, PREG_SPLIT_NO_EMPTY), 0, 3)))) : $u) . '">' . ($ya ? 'Buscar otra' : 'Ver oferta') . '</a>';
    if ($modo !== 'otra') { $o .= '<button type="button" class="dq" aria-label="Quitar ' . esc_attr($n) . '">' . uodes_ic('x', 20) . '</button>'; }
    return $o . '</div></li>';
}
add_filter('pre_do_shortcode_tag', function ($r, $tag, $at) { return $tag === 'rh_get_user_favorites' && ($at['icon'] ?? 'no') !== 'yes' && in_the_loop() && uodes_on() ? uodes_pagina() : $r; }, 10, 3);
function uodes_pagina() {
    $otra = !empty($_GET['wishlistids']); $yo = get_current_user_id();
    if ($otra) { $ids = array_map('intval', explode(',', (string) wp_unslash($_GET['wishlistids']))); }
    else { $ids = $yo ? get_user_meta($yo, '_wished_posts', true) : (function_exists('rehub_get_ip') ? get_transient('re_guest_wishes_' . rehub_get_ip()) : array()); $ids = array_reverse(array_map('intval', array_values(is_array($ids) ? $ids : array()))); }
    $ids = array_slice(array_values(array_unique(array_filter($ids))), 0, $otra ? 60 : 300); if ($ids) { _prime_post_caches($ids); } $c = ''; $z = ''; foreach ($ids as $i) { $x = uodes_carta($i, $otra ? 'otra' : 'mia'); if (strpos($x, '<li class="dc ya"') === 0) { $z .= $x; } else { $c .= $x; } } $c .= $z; /* primero las que siguen vigentes */
    $o = '<div id="uodes" data-otra="' . ($otra ? 1 : 0) . '"' . ($c === '' ? ' class="vacia"' : '') . '><div class="sub">' . ($otra ? 'Alguien te compartió estas ofertas.' : 'Lo que guardas se queda aquí. El precio es el de cuando se publicó la oferta: confírmalo en la tienda.') . '</div>';
    if (!$yo && !$otra) { $o .= '<div class="av"><span>Entra a tu cuenta para no perder tu lista y verla en cualquier aparato.</span><a href="' . esc_url(home_url('/entrar/?ir=/wishlist/')) . '">Entrar</a></div>'; }
    $o .= '<div class="ba"><div class="fi" role="group" aria-label="Qué ofertas ver"><button type="button" data-f="" aria-pressed="true">Todas</button><button type="button" data-f="si" aria-pressed="false">Vigentes</button><button type="button" data-f="ya" aria-pressed="false">Terminadas</button></div><label class="or"><span>Ordenar</span><select><option value="">Más recientes</option><option value="b">Precio más bajo</option><option value="a">Precio más alto</option><option value="d">Mayor descuento</option></select></label>' . ($otra ? '' : '<button type="button" class="co">' . uodes_ic('sube', 19) . 'Compartir lista</button>') . '</div>';
    $o .= '<ul class="dg">' . $c . '</ul><p class="nf" hidden></p><div class="va"><i>' . uodes_ic('liston', 34) . '</i><h2>' . ($otra ? 'Esta lista está vacía' : 'Aún no guardas nada') . '</h2><div class="vp">' . ($otra ? 'Puede que las ofertas ya se hayan quitado.' : 'Toca el listón de una oferta y aquí la encuentras después.') . '</div><a href="' . esc_url(home_url('/#ofertas')) . '">Ver ofertas de hoy</a></div><div class="un" role="status" hidden><span></span><button type="button">Deshacer</button></div></div>';
    return $o . '<script data-no-optimize="1">(function(){var A=' . wp_json_encode(admin_url('admin-ajax.php')) . ',N=' . wp_json_encode(wp_create_nonce('wishnonce')) . ';' . uodes_js() . '})()</script>';
}
function uodes_js() {
    return <<<'JS'
var R=document.getElementById("uodes"),G=R.querySelector(".dg"),F="",un=R.querySelector(".un"),T=0,otra=R.dataset.otra==="1";
function q(s){return[].slice.call(G.querySelectorAll(s))}
function guard(){try{return JSON.parse(localStorage.getItem("uomv_g"))||{}}catch(e){return{}}}
function pon(g){try{localStorage.setItem("uomv_g",JSON.stringify(g))}catch(e){}}
function pinta(){var l=q(".dc"),n={"":0,si:0,ya:0};l.forEach(function(c){var y=c.classList.contains("ya")?"ya":"si";n[""]++;n[y]++;c.hidden=F!==""&&F!==y});R.classList.toggle("vacia",!l.length);
R.querySelectorAll(".fi button").forEach(function(b){var t={"":"Todas",si:"Vigentes",ya:"Terminadas"}[b.dataset.f];b.textContent=t+" ("+n[b.dataset.f]+")";b.setAttribute("aria-pressed",String(b.dataset.f===F))});var z=R.querySelector(".nf");z.hidden=!l.length||n[F]>0;z.textContent=F==="ya"?"Ninguna ha terminado.":"Todas las que guardaste ya terminaron."}
R.querySelectorAll(".fi button").forEach(function(b){b.onclick=function(){F=b.dataset.f;pinta()}});
var k=0;function num(){q(".dc").forEach(function(c){if(!c.dataset.i)c.dataset.i=++k})}
R.querySelector("select").onchange=function(){var v=this.value,l=q(".dc");l.sort(function(a,b){var x=a.dataset,y=b.dataset;return v==="b"?(+x.p||1e9)-(+y.p||1e9):v==="a"?y.p-x.p:v==="d"?y.d-x.d:x.i-y.i});l.forEach(function(c){G.appendChild(c)})};
function lista(id,op){var f=new FormData();f.append("action","rhwishlist");f.append("wishnonce",N);f.append("post_id",id);f.append("wish_count",op);return fetch(A,{method:"POST",body:f,credentials:"same-origin"}).then(function(r){if(!r.ok)throw 0})}
function avisa(t,fn){clearTimeout(T);un.firstElementChild.textContent=t;var b=un.lastElementChild;b.hidden=!fn;b.onclick=function(){un.hidden=true;fn()};un.hidden=false;T=setTimeout(function(){un.hidden=true},7000)}
G.addEventListener("click",function(e){var k=e.target.closest(".dk");if(k){var b=k.querySelector("span");navigator.clipboard.writeText(k.dataset.cod).then(function(){b.textContent="Copiado";setTimeout(function(){b.textContent="Cupón"},2500)},function(){avisa("No se pudo copiar. El código es "+k.dataset.cod)});return}
var x=e.target.closest(".dq");if(!x)return;var c=x.closest(".dc"),id=c.dataset.id,sig=c.nextSibling,g=guard(),v=g[id];
if(c.dataset.m==="aqui"){delete g[id];pon(g);c.remove();pinta();avisa("Se quitó de tu lista",function(){var g=guard();g[id]=v;pon(g);G.insertBefore(c,sig&&sig.parentNode?sig:null);pinta()});return}
x.disabled=true;lista(id,"remove").then(function(){if(v){delete g[id];pon(g)}c.remove();pinta();avisa("Se quitó de tu lista",function(){lista(id,"add").then(function(){if(v){var h=guard();h[id]=v;pon(h)}G.insertBefore(c,sig&&sig.parentNode?sig:null);pinta()}).catch(function(){avisa("No se pudo regresar. Recarga la página.")})})}).catch(function(){avisa("No se quitó. Recarga la página e inténtalo otra vez.")}).then(function(){x.disabled=false})});
var co=R.querySelector(".co");if(co)co.onclick=function(){var i=q(".dc:not(.ya)").concat(q(".dc.ya")).slice(0,60).map(function(c){return c.dataset.id});if(!i.length)return;var u=location.origin+"/wishlist/?wishlistids="+i.join(",");if(navigator.share){navigator.share({title:"Mi lista de deseos en UltraOfertas",url:u}).catch(function(){})}else navigator.clipboard.writeText(u).then(function(){avisa("Enlace copiado. Pégalo donde quieras.")},function(){prompt("Copia el enlace:",u)})};
num();pinta();
if(!otra){var g=guard(),ya=q(".dc").map(function(c){return c.dataset.id}),fa=Object.keys(g).filter(function(i){return/^\d+$/.test(i)&&ya.indexOf(i)<0}).sort(function(a,b){return g[b].t-g[a].t}).slice(0,60);if(fa.length)fetch(A+"?action=uodes&op=cartas&ids="+fa.join(","),{credentials:"same-origin"}).then(function(r){return r.json()}).then(function(j){if(!j.ok||!j.h)return;var t=document.createElement("ul");t.innerHTML=j.h;[].slice.call(t.children).reverse().forEach(function(c){G.insertBefore(c,G.firstChild)});q(".dc").forEach(function(c){delete c.dataset.i});k=0;num();pinta()}).catch(function(){})}
JS;
}
/* Solo ofertas ya públicas; no lee ni cambia listas de nadie. */
function uodes_ajax() {
    if (sanitize_key($_GET['op'] ?? '') !== 'cartas') { wp_send_json(array('ok' => false), 400); }
    $ids = array_slice(array_unique(array_filter(array_map('intval', explode(',', (string) ($_GET['ids'] ?? ''))))), 0, 60); if ($ids) { _prime_post_caches($ids); } $h = ''; foreach ($ids as $i) { $h .= uodes_carta($i, 'aqui'); } wp_send_json(array('ok' => true, 'h' => $h));
}
add_action('wp_ajax_uodes', 'uodes_ajax'); add_action('wp_ajax_nopriv_uodes', 'uodes_ajax');
add_action('template_redirect', function () { if (uodes_on()) { if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); } nocache_headers(); } }, 0); /* la lista es de cada persona */
add_filter('the_title', function ($t, $id = 0) { return !is_admin() && !empty($_GET['wishlistids']) && $id && (int) $id === get_queried_object_id() && in_the_loop() && uodes_on() ? 'Lista de deseos compartida' : $t; }, 21, 2);
add_filter('document_title_parts', function ($t) { if (is_page('wishlist')) { $t['title'] = 'Mi lista de deseos'; } return $t; }, 99);
add_filter('wpseo_title', function ($t) { return is_page('wishlist') ? 'Mi lista de deseos - UltraOfertas México' : $t; }, 99);
add_action('wp_head', function () {
    if (!uodes_on()) { return; }
    echo '<style id="uodes-css">body.ues.page .sidebar,body.ues .post_share,body.ues .social_share,body.ues .rh-post-wrapper>.clearfix+.social_icon,body.ues article .social_icon{display:none!important}body.ues .main-side,body.ues .rh-content-wrap>.main-side{width:100%!important;max-width:none!important;float:none!important}
#uodes{--y:#FFC72E}#uodes *{box-sizing:border-box}#uodes .sub{margin:-6px 0 18px;color:var(--g);font-size:16px;line-height:1.45;max-width:64ch}#uodes button,#uodes select{font:inherit;color:var(--t);border:0;box-shadow:none;letter-spacing:0;text-transform:none;cursor:pointer;margin:0}#uodes a{text-decoration:none}#uodes svg{display:block;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}#uodes [hidden],#uodes.vacia .ba,#uodes.vacia .dg,#uodes:not(.vacia) .va{display:none!important}
#uodes .av{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:0 0 18px;padding:12px 12px 12px 18px;border-radius:20px;background:#FFF3CF;font-size:15px;line-height:1.35}#uodes .av a{flex:none;display:grid;place-items:center;min-height:44px;padding:0 20px;border-radius:22px;background:var(--t);color:#fff;font-weight:600}
#uodes .ba{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:0 0 18px}#uodes .fi{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;margin-right:auto;padding:3px}#uodes .fi button,#uodes .co,#uodes .or{min-height:44px;height:44px;padding:0 17px;border-radius:22px;background:var(--k);box-shadow:var(--s);font-size:15px;font-weight:500;white-space:nowrap}#uodes .fi [aria-pressed=true]{background:var(--t);color:#fff}#uodes .co{display:flex;align-items:center;gap:8px;font-weight:600;background:var(--y)}#uodes .or{display:flex;align-items:center;gap:6px;margin:0;padding-right:8px;color:var(--g)}#uodes .or select{width:auto;height:44px;min-height:0;padding:0 4px!important;border:0!important;background-color:transparent!important;box-shadow:none!important;font-size:15px;font-weight:600}
#uodes .dg{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(204px,1fr));gap:16px}#uodes .dc{list-style:none;margin:0;padding:0;background:var(--k);border-radius:22px;box-shadow:var(--s);overflow:hidden;display:flex;flex-direction:column;min-width:0}#uodes .di{position:relative;display:block;background:#fff}#uodes .di img{display:block;width:100%;height:auto;aspect-ratio:1;object-fit:contain;padding:14px;margin:0}#uodes .di:not(:has(img)){aspect-ratio:1}#uodes .di b{position:absolute;left:12px;top:12px;padding:3px 8px;border-radius:9px;background:var(--r);color:#fff;font-size:13px;line-height:1.4}#uodes .di .te{background:#5C6883}#uodes .ya .di img{filter:grayscale(1);opacity:.55}
#uodes .dt{flex:1;display:flex;flex-direction:column;gap:3px;padding:10px 14px 0}#uodes .ds{font-size:12.5px;color:var(--g)}#uodes .dn{font-size:14.5px;line-height:1.3;color:var(--t);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:38px}#uodes .dp{margin:0;display:flex;align-items:baseline;gap:7px;flex-wrap:wrap}#uodes .dp strong{font-size:20px;letter-spacing:-.015em}#uodes .dp s{font-size:13px;color:var(--g)}#uodes .ya .dp strong{color:var(--g);font-weight:600}
#uodes .dk{display:flex;align-items:center;gap:8px;min-height:44px;margin-top:6px;padding:0 12px;border-radius:12px;background:#FFF3CF;border:1.5px dashed #D9A400;font-size:13px;text-align:left}#uodes .dk span{color:#6B5200}#uodes .dk b{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#uodes .da{display:flex;align-items:center;gap:6px;padding:12px 8px 10px 12px}#uodes .db{flex:1;display:grid;place-items:center;min-height:44px;border-radius:22px;background:var(--y);color:var(--t);font-size:15px;font-weight:600}#uodes .ya .db{background:#E9ECF4}#uodes .dq{width:44px;height:44px;min-height:0;padding:0;display:grid;place-items:center;border-radius:50%;background:none;color:var(--g)}#uodes .dq:hover{background:#E9ECF4;color:var(--r)}#uodes .dq:disabled{opacity:.4}
#uodes .va{text-align:center;padding:54px 24px 60px;border-radius:28px;background:var(--k);box-shadow:var(--s)}#uodes .va i{width:76px;height:76px;margin:0 auto 16px;border-radius:50%;display:grid;place-items:center;background:#FFF3CF;color:var(--t)}#uodes .va h2{font-size:24px;margin:0 0 6px}#uodes .va .vp{margin:0 0 20px;color:var(--g);font-size:16px}#uodes .va a{display:inline-grid;place-items:center;min-height:50px;padding:0 26px;border-radius:25px;background:var(--y);color:var(--t);font-weight:600}#uodes .nf{padding:26px 0;color:var(--g)}
#uodes .un{position:fixed;z-index:9100;left:16px;right:16px;bottom:calc(96px + env(safe-area-inset-bottom));max-width:420px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:54px;padding:5px 5px 5px 18px;border-radius:18px;background:var(--t);color:#fff;font-size:15px}#uodes .un span{color:#fff}#uodes .un button{min-height:44px;padding:0 16px;border-radius:14px;background:#fff;font-weight:600}#uodes :focus-visible{outline:3px solid #3D6BE5!important;outline-offset:2px}
@media(max-width:600px){#uodes .dg{grid-template-columns:1fr 1fr;gap:12px}#uodes .co{order:-1;width:100%;justify-content:center}#uodes .fi{width:100%;margin:0}#uodes .da{padding:10px 4px 8px 10px}#uodes .db{font-size:14px}#uodes .fi button{padding:0 14px}}@media(max-width:340px){#uodes .dg{grid-template-columns:1fr}}</style>';
}, 10000);
}
