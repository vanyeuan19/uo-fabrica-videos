/**
 * UO-INVITA-RUGIR v1.0.0 (31 dic 2026) · Aviso flotante en cada oferta que invita a votar Grrr o Miau.
 * Sergio (31 dic, 08:38): «Eso del aviso flotante… de las estrellas que es dinámico y con movimiento… me gustó mucho. Podemos hacer algo parecido con todas las ofertas. Para invitarlos a que le piquen al grr o al miau».
 * No tiene voto propio: toca los botones reales del rugido (889, #rugd), con sus mismas reglas.
 * Sale al pasar de largo los botones (desde 6 s) o a los 14 s si no se ven; nunca si ya votó, si hay otro aviso, una ventana abierta o alguien escribe. Se va solo a los 20 s.
 * Tope: una vez por oferta cada 30 días, una de cada 4 ofertas y 3 al día; si lo cierran, descansa 3 días. En la vista previa de Sergio solo cuenta lo de una vez por oferta y no dura entre visitas.
 * Opción uoinr: 1 = todos, 0 = nadie, sin opción = solo la cuenta 1. Doc: areas/comunidad/invita-a-rugir.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoinr_on')) {
function uoinr_on() { $o = (string) get_option('uoinr', ''); return $o === '1' || ($o !== '0' && get_current_user_id() === 1); }
add_action('wp_footer', function () {
    if (!is_singular('post') || !uoinr_on() || !function_exists('uorug_on') || !uorug_on() || (string) get_post_meta(get_queried_object_id(), 're_post_expired', true) === '1') { return; }
    $c = array('b' => content_url('/uploads/balam/'), 'id' => (int) get_queried_object_id(), 'p' => (string) get_option('uoinr', '') !== '1' ? 1 : 0); ?>
<style id="uoinr-css">
#uoinr{position:fixed;z-index:9500;left:24px;bottom:var(--b,24px);width:332px;box-sizing:border-box;padding:16px 14px 14px;border-radius:24px;background:#12234A;color:#fff;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;text-align:left;box-shadow:0 12px 36px rgba(10,20,50,.38);transition:bottom .25s,opacity .22s,transform .22s;animation:uoinr-e .5s cubic-bezier(.2,1.3,.4,1)}#uoinr.va{opacity:0;transform:translateY(16px)}#uoinr *{box-sizing:border-box}
#uoinr .ba{position:absolute;right:46px;bottom:calc(100% - 10px);width:auto!important;height:78px!important;max-width:none!important;margin:0!important;z-index:-1;transform-origin:50% 100%;animation:uoinr-b .55s .3s cubic-bezier(.2,1.4,.4,1) backwards,uoinr-m 2.6s 1.2s ease-in-out 3}
#uoinr b{display:block;padding:0 34px 0 2px;font-size:18px;line-height:1.25;font-weight:700;color:#fff}#uoinr p{margin:3px 0 12px;padding:0 34px 0 2px;font-size:14.5px;line-height:1.35;color:#DCE4F6}
#uoinr .bs{display:grid;grid-template-columns:1fr 1fr;gap:8px}#uoinr button{margin:0;border:0;box-shadow:none;font-family:inherit;letter-spacing:0;text-transform:none;cursor:pointer;-webkit-tap-highlight-color:transparent}#uoinr .bs button{display:flex;align-items:center;justify-content:center;gap:5px;min-width:0;height:50px;padding:0 8px 0 4px;border-radius:25px;background:#fff;color:#12234A;font-size:14.5px;line-height:1.1;font-weight:700;white-space:nowrap;transition:transform .15s}#uoinr .bs .r{background:#FFC72E;animation:uoinr-g .5s 1.5s 3}#uoinr .bs button:hover{transform:scale(1.04)}#uoinr .bs button:active{transform:scale(.95)}#uoinr .bs img{flex:none;width:32px!important;height:32px!important;margin:0!important;border-radius:50%;object-fit:cover}
#uoinr .bs .to img{animation:uoinr-t .42s ease-out}#uoinr .x{position:absolute;right:2px;top:2px;display:grid;place-items:center;width:44px;height:44px;padding:0;border-radius:50%;background:none;color:#fff}#uoinr .x svg{fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}#uoinr button:focus-visible{outline:3px solid #8FB0FF;outline-offset:2px}
@keyframes uoinr-e{from{opacity:0;transform:translateY(40px) scale(.94)}}@keyframes uoinr-b{from{transform:translateY(70px)}}@keyframes uoinr-m{25%{transform:rotate(-5deg)}75%{transform:rotate(5deg)}}@keyframes uoinr-g{20%{transform:translateX(-3px) rotate(-1.5deg)}45%{transform:translateX(3px) rotate(1.5deg)}70%{transform:translateX(-2px)}}@keyframes uoinr-t{45%{transform:scale(1.5) rotate(-12deg)}}
@media(max-width:899px){#uoinr{left:14px;right:88px;bottom:var(--b,92px);width:auto;max-width:340px}#uoinr .bs{grid-template-columns:1fr 1.16fr}#uoinr .bs button{gap:4px;padding:0 7px 0 3px;font-size:14px}#uoinr .bs img{width:28px!important;height:28px!important}}@media(max-width:374px){#uoinr .bs button{padding:0 6px}#uoinr .bs img{display:none!important}}
@media(prefers-reduced-motion:reduce){#uoinr,#uoinr *{animation:none!important;transition:none!important}}
</style>
<script data-no-optimize="1">(function(){var C=<?php echo wp_json_encode($c, JSON_UNESCAPED_SLASHES); ?>,D=document,K="uoinr",S={},t0=Date.now(),e=null,iv=0,hi=0;
try{S=JSON.parse((C.p?sessionStorage:localStorage).getItem(K)||"{}")||{}}catch(z){}S.o=S.o||{};
function pon(){try{(C.p?sessionStorage:localStorage).setItem(K,JSON.stringify(S))}catch(z){}}
var hoy=new Date().toDateString(),ah=Date.now();Object.keys(S.o).forEach(function(k){if(ah-S.o[k]>2592e6)delete S.o[k]});if(S.d!==hoy){S.d=hoy;S.n=0}
if(!C.p){S.v=(S.v==null?3:S.v)+1;pon();if(S.v<4||S.n>=3||ah<(S.x||0))return}if(S.o[C.id])return;
function ve(q){return[].some.call(D.querySelectorAll(q),function(n){var r=n.getBoundingClientRect(),c=getComputedStyle(n);return r.height>8&&r.width>8&&r.bottom>0&&r.top<innerHeight&&c.visibility!=="hidden"&&+c.opacity>.05})}
function votado(R){return!!R.querySelector('.bs [aria-pressed="true"]')}
/* encima de la barra que haya abajo en ese momento */
function sitio(){if(!e)return;var a=innerWidth<900,m=innerHeight;D.querySelectorAll("#uesn,#float-panel-woo-area").forEach(function(n){var r=n.getBoundingClientRect(),c=getComputedStyle(n);if(r.height>8&&c.visibility!=="hidden"&&c.opacity!=="0"&&r.top>innerHeight*.6&&r.left<360)m=Math.min(m,r.top)});e.style.setProperty("--b",(m<innerHeight?innerHeight-m+12:a?92:24)+"px")}
function quita(f){if(!e)return;var x=e;e=null;clearTimeout(hi);removeEventListener("scroll",mira);x.classList.add("va");setTimeout(function(){x.remove();if(f)f()},230)}
function mira(){var R=D.getElementById("rugd");if(!e||!R)return;sitio();var r=R.getBoundingClientRect();if(votado(R)||r.top>=60&&r.bottom<=innerHeight-40)quita()}
function sale(R){S.o[C.id]=Date.now();S.n=(S.n||0)+1;S.v=0;pon();e=D.createElement("aside");e.id="uoinr";e.setAttribute("aria-label","Vota esta oferta");
e.innerHTML='<img class="ba" src="'+C.b+'b-front.webp" alt=""><b>¿Esta oferta ruge o no?</b><p>Vota y ayuda a que las buenas suban.</p><div class="bs"><button type="button" data-n="0"><img src="'+C.b+'c-miau.webp" alt="">Miau, floja</button><button type="button" class="r" data-n="1"><img src="'+C.b+'c-grrr.webp" alt="">¡Grrr, buena!</button></div><button type="button" class="x" aria-label="Cerrar"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button>';
var ba=e.firstChild;function cara(b){ba.src=C.b+(b?(b.dataset.n==="1"?"b-guino":"b-triste"):"b-front")+".webp"}
e.querySelector(".x").onclick=function(){S.x=Date.now()+2592e5;pon();quita()};
e.querySelectorAll(".bs button").forEach(function(b){b.onpointerenter=function(){cara(b)};b.onpointerleave=function(v){if(v.pointerType==="mouse")cara()};b.onclick=function(){cara(b);b.classList.add("to");e.querySelectorAll("button").forEach(function(q){q.disabled=true});var z=R.querySelectorAll(".bs button")[+b.dataset.n];setTimeout(function(){quita(function(){if(z&&z.getAttribute("aria-pressed")!=="true")z.click()})},480)}});
D.body.appendChild(e);sitio();addEventListener("scroll",mira,{passive:true});hi=setTimeout(function(){quita()},20000)}
iv=setInterval(function(){var R=D.getElementById("rugd"),s=Date.now()-t0;if(s>18e4)return clearInterval(iv);if(!R||s<6000||D.hidden)return;if(votado(R))return clearInterval(iv);var r=R.getBoundingClientRect();if(r.bottom>0&&r.top<innerHeight||!(r.bottom<=0||s>14000))return;var a=D.activeElement;
if(a&&/^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName)||D.querySelector("dialog[open]")||ve("#rugg,#rugt,#uoavm,.iv,#cookies-floating-banner")||ve('#balam-widget [role="dialog"]'))return;clearInterval(iv);sale(R)},700)})()</script>
<?php }, 40);
}
