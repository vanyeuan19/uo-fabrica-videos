/**
 * UO-PUBLI v1.0.2 (29 dic 2026) · Publicidad a los lados y abajo, con anuncio propio cuando Google no manda nada.
 * Sergio, 29 dic 14:12-14:15: «a nosotros en los lados nos falta la publicidad… ni en la parte de abajo», «corrígelo todo».
 * - Portada: pone los dos laterales (computadora, desde 1630 px) y el de abajo. Resto del sitio: usa los espacios del plugin UltraOfertas Ad Manager.
 * - Si AdSense responde «unfilled» o no contesta, sale un anuncio propio (Anúnciate, canales, cashback). Nunca queda un hueco vacío.
 * - Los administradores no cargan anuncios de Google en la portada (evita clics propios); ven el anuncio propio.
 * Apagar todo: uopu_off=1. Doc: areas/publicidad/laterales-y-propios.md
 */
if (!function_exists('uopu_on')) {
function uopu_on() { return !get_option('uopu_off') && !is_admin() && !is_feed() && !is_embed() && !isset($_GET['clasico']) && !isset($_GET['elementor-preview']) && preg_match('/^(www\.)?ultraofertas\.mx$/', (string) ($_SERVER['HTTP_HOST'] ?? '')); }
/* anuncios propios: [clase, título, texto, botón, enlace] */
function uopu_casa($l) {
    $a = array(
        'izq' => array('az', 'Anuncia tu marca aquí', 'Llega a gente que ya está buscando qué comprar.', 'Ver planes', '/collab/'),
        'der' => array('am', 'Las ofertas te llegan solas', 'Únete gratis a nuestros canales de WhatsApp y Telegram.', 'Unirme gratis', '/canales/'),
        'pie' => array('az', 'Anuncia tu marca en UltraOfertas', 'Paquetes para marcas y tiendas, desde una publicación.', 'Ver planes', '/collab/'),
    );
    $x = $a[$l]; return '<a class="uopu-c ' . $x[0] . '" href="' . esc_url(home_url($x[4])) . '"><b>' . $x[1] . '</b><span>' . $x[2] . '</span><em>' . $x[3] . '</em></a>';
}
function uopu_css() {
    return '<style id="uopu-css">.uopu-c{box-sizing:border-box;display:flex;flex-direction:column;width:100%;height:100%;padding:24px 18px;border-radius:22px;text-decoration:none!important;font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",Roboto,sans-serif;text-align:left;overflow:hidden}.uopu-c b{font-size:23px;line-height:1.15;letter-spacing:-.02em;font-weight:700}.uopu-c span{margin-top:12px;font-size:15px;line-height:1.4}.uopu-c em{margin-top:auto;font-style:normal;font-weight:600;font-size:15px;min-height:46px;padding:0 12px;border-radius:23px;display:grid;place-items:center;text-align:center}'
    . '.uopu-c.az{background:radial-gradient(circle at 100% 78%,#24418C 0 38%,transparent 38.4%),#12234A;color:#fff!important}.uopu-c.az *{color:#fff}.uopu-c.az em{background:#FFC72E;color:#12234A}.uopu-c.am{background:radial-gradient(circle at 0 74%,#FFDF80 0 40%,transparent 40.4%),#FFC72E;color:#12234A!important}.uopu-c.am *{color:#12234A}.uopu-c.am em{background:#12234A;color:#fff}'
    . '.uopu-p{height:auto;min-height:104px;flex-direction:row;align-items:center;gap:6px 22px;flex-wrap:wrap;padding:20px 24px}.uopu-p.az{background:radial-gradient(circle at 88% 120%,#24418C 0 150px,transparent 151px),#12234A}.uopu-p b{font-size:21px;flex:1 1 230px}.uopu-p span{margin:0;flex:2 1 260px}.uopu-p em{margin:0 0 0 auto;padding:0 22px}'
    . '.uopu-l{display:none}@media(min-width:1630px){.uopu-l{display:block;position:absolute;top:var(--uopu,0);bottom:0;width:160px}.uopu-l.i{left:-164px}.uopu-l.d{right:-164px}.uopu-l>div{text-align:center;position:sticky;top:96px;height:622px}.uopu-l small{display:block;height:18px;font-size:11.5px;line-height:14px;color:#5C6883;text-align:center}.uopu-l .uopu-c{height:600px}}@media(min-width:1910px){.uopu-l{width:300px}.uopu-l.i{left:-304px}.uopu-l.d{right:-304px}.uopu-l .uopu-c{padding:30px 26px}.uopu-l .uopu-c b{font-size:32px}.uopu-l .uopu-c span{font-size:18px}}'
    . '.uopu-l .uopu-c,.uopu-pie .uopu-p{display:none}.uopu-v .uopu-c{display:flex!important}.uopu-v ins{display:none!important}.uopu-pie{margin:26px 20px 0}.uopu-pie small{display:block;text-align:center;font-size:12px;color:#5C6883;margin-bottom:6px}'
    /* espacios del plugin en el resto del sitio */
    . 'html body .uo-ad-wrap.uopu-v.uopu-v.uopu-v.uopu-v{display:block!important}html body .uo-ad-wrap.uopu-v.uopu-v.uopu-v.uopu-v :is(.uo-rep-link,.uo-pub-label){display:none!important}html body .uo-ad-wrap.uopu-v.uopu-v.uopu-v.uopu-v:is(.uo-sky-left,.uo-sky-right){background:none!important;box-shadow:none!important;height:600px!important;max-height:none!important}@media(max-width:1559px){html body .uo-ad-wrap.uopu-v.uopu-v.uopu-v.uopu-v:is(.uo-sky-left,.uo-sky-right){display:none!important}}@media(max-width:1023px){html body .uo-ad-wrap.uopu-v.uopu-v.uopu-v.uopu-v:is(.uo-sky-left,.uo-sky-right){display:none!important}}</style>';
}
/* portada: laterales y pie. El pie sustituye al bloque .ad de siempre */
function uopu_ins($s, $f = '') { return current_user_can('manage_options') ? '' : '<ins class="adsbygoogle" style="display:' . ($f !== '' ? 'inline-block;' . $f : 'block') . '" data-ad-client="ca-pub-5638837424556063" data-ad-slot="' . $s . '"' . ($f === '' ? ' data-ad-format="auto" data-full-width-responsive="true"' : '') . '></ins>'; }
add_action('uomv_inicio_fin', function () {
    if (!uopu_on() || !function_exists('uomv_pub') || !uomv_pub()) { return; }
    echo uopu_css();
    foreach (array('i' => array('izq', '5485581760'), 'd' => array('der', '8666847092')) as $k => $x) { echo '<aside class="uopu-l ' . $k . '" aria-label="Publicidad"><div><small>Publicidad</small>' . uopu_ins($x[1], 'width:160px;height:600px') . uopu_casa($x[0]) . '</div></aside>'; }
    echo '<div class="uopu-pie"><small>Publicidad</small>' . uopu_ins('9229385654') . str_replace('class="uopu-c', 'class="uopu-c uopu-p', uopu_casa('pie')) . '</div>';
    echo <<<'J'
<script id="uopu-j">(function(){var D=document,W=window,L=[].slice.call(D.querySelectorAll(".uopu-l>div")),P=D.querySelector(".uopu-pie"),V=P.parentElement,c=V.querySelector(".ac0"),y=0,A=[];
if(getComputedStyle(V).position==="static")V.style.position="relative";
function mide(){if(!V.offsetHeight){D.documentElement.style.setProperty("--uoblanco","0px");return}var t=c&&c.offsetHeight?c.offsetTop+c.offsetHeight+14:0;V.style.setProperty("--uopu",t+"px");D.documentElement.style.setProperty("--uoblanco",Math.round(V.getBoundingClientRect().top+scrollY+t-14)+"px")}
mide();addEventListener("resize",mide);addEventListener("load",mide);addEventListener("hashchange",function(){setTimeout(mide,60)});if(W.ResizeObserver&&c){var o=new ResizeObserver(mide);o.observe(V)}
function propio(b){b.classList.add("uopu-v")}
function vigila(b){var i=b.querySelector("ins");if(!i)return propio(b);var f=0,m=new MutationObserver(ve);function ve(){var s=i.getAttribute("data-ad-status");if(s==="unfilled"||s==="unfill-optimized")propio(b);else if(s==="filled"){b.classList.remove("uopu-v");m.disconnect()}}m.observe(i,{attributes:true,attributeFilter:["data-ad-status"]});setTimeout(function(){if(!i.getAttribute("data-ad-status"))propio(b)},6000);A.push(b)}
function lib(){if(y)return;y=1;var j=D.createElement("script");j.async=true;j.crossOrigin="anonymous";j.src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5638837424556063";j.onerror=function(){A.forEach(propio)};D.head.appendChild(j)}
function pide(b){vigila(b);var i=b.querySelector("ins");if(!i)return;if(b!==P&&b.offsetWidth>=300)i.style.width="300px";lib();try{(W.adsbygoogle=W.adsbygoogle||[]).push({})}catch(e){}}
/* un hueco se pide solo si se ve: los laterales no existen en pantallas chicas. En orden, porque push() llena el primer ins libre */
var Q=L.filter(function(b){return b.offsetWidth>0});L.forEach(function(b){if(Q.indexOf(b)<0){var i=b.querySelector("ins");if(i)i.remove();propio(b)}});
function ya(b){if(!("IntersectionObserver"in W))return pide(b);new IntersectionObserver(function(x,o){if(!x[0].isIntersecting)return;o.disconnect();var k=Q.concat(P),n=k.indexOf(b);if(b===P){k.forEach(function(z){if(!z._p){z._p=1;pide(z)}})}else if(!b._p){Q.forEach(function(z){if(!z._p){z._p=1;pide(z)}})}},{rootMargin:"500px"}).observe(b)}
Q.concat(P).forEach(function(b){b.querySelector("ins")?ya(b):(b._p=1,propio(b))})})()</script>
J;
}, 5);
/* resto del sitio: los espacios del plugin */
add_action('wp_footer', function () {
    if (!uopu_on()) { return; }
    if (function_exists('uoes_on') && !uoes_on()) { return; }
    $c = array('izq' => uopu_casa('izq'), 'der' => uopu_casa('der'), 'pie' => str_replace('class="uopu-c', 'class="uopu-c uopu-p', uopu_casa('pie')));
    echo uopu_css() . '<script id="uopu-s">(function(C){var D=document;function pon(w,k){if(w.classList.contains("uopu-v"))return;var i=w.querySelector("ins");if(i&&i.getAttribute("data-ad-status")==="filled")return;w.insertAdjacentHTML("beforeend",C[k]);w.classList.add("uopu-v")}function va(s,k){var w=D.querySelector(s);if(!w)return;var i=w.querySelector("ins"),t=0;if(!i)return pon(w,k);new MutationObserver(function(x,o){var a=i.getAttribute("data-ad-status");if(a==="unfilled"||a==="unfill-optimized"){o.disconnect();pon(w,k)}}).observe(i,{attributes:true,attributeFilter:["data-ad-status"]});function espera(){if(t)return;t=setTimeout(function(){if(!i.getAttribute("data-ad-status"))pon(w,k)},7000)}["scroll","click","touchstart","mouseover"].forEach(function(e){D.addEventListener(e,espera,{once:true,passive:true})})}va(".uo-sky-left","izq");va(".uo-sky-right","der");va(".uo-footer-banner","pie")})(' . wp_json_encode($c) . ')</script>';
}, 999);
}
