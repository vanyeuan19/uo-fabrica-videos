/**
 * UO-CANALES · Landing de /canales/ solo con Telegram y WhatsApp (uocan) — 16 dic 2026, sesion Claude uo-16dic-canales
 *
 * Shortcode [uo_landing_canales] (pagina 2571, plantilla full-width). Explica que es UltraOfertas, todo lo que hay
 * en el sitio y por que unirse; solo dos salidas: Telegram (primero) y WhatsApp, con los enlaces medidos del 702
 * (/unete/tg/canales-<lugar> y /unete/wa/canales-<lugar>), asi se ve en Herramientas -> Dinamicas que boton convierte.
 * Datos vivos (cache): miembros del canal de Telegram (getChatMemberCount, 6 h), ofertas publicadas y las 3 ultimas
 * ofertas con descuento real >= 15 % para el telefono de ejemplo (30 min). Sin precios ni cifras inventadas.
 * Escotilla: opcion uocan_off = 1 -> el shortcode no pinta nada (la pagina queda vacia; restaurar la revision previa).
 */
if (!defined('ABSPATH')) { return; }

if (!function_exists('uocan_link')) {

function uocan_link($canal, $lugar) {
    if (function_exists('uoinv_link')) { return uoinv_link($canal, 'canales-' . $lugar); }
    return $canal === 'wa' ? 'https://whatsapp.com/channel/0029VbCc8bgG8l5Go9Di5l1Y' : 'https://t.me/UltraOfertasMXCanal';
}

function uocan_miembros_tg() {
    $n = get_transient('uocan_tg_n');
    if ($n !== false) { return (int) $n; }
    $n = 0;
    if (function_exists('uocod_tg')) {
        list($c, $j) = uocod_tg('getChatMemberCount', array('chat_id' => '@UltraOfertasMXCanal'));
        if ($c === 200 && !empty($j['ok'])) { $n = (int) $j['result']; }
    }
    set_transient('uocan_tg_n', $n, $n > 0 ? 6 * HOUR_IN_SECONDS : 20 * MINUTE_IN_SECONDS);
    return $n;
}

function uocan_num($s) { $s = preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) $s)); return (float) $s; }

function uocan_ultimas() {
    $c = get_transient('uocan_ultimas');
    if (is_array($c)) { return $c; }
    $out = array();
    $q = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 40, 'no_found_rows' => true,
        'date_query' => array(array('after' => '3 days ago')), 'meta_key' => 'rehub_offer_product_price_old'));
    foreach ($q as $p) {
        $pr = uocan_num(get_post_meta($p->ID, 'rehub_offer_product_price', true));
        $old = uocan_num(get_post_meta($p->ID, 'rehub_offer_product_price_old', true));
        if ($pr <= 0 || $old <= $pr) { continue; }
        $d = (int) round(100 - $pr * 100 / $old);
        if ($d < 15 || $d > 90) { continue; }
        $img = get_the_post_thumbnail_url($p->ID, 'thumbnail');
        if (!$img) { continue; }
        $out[] = array('t' => wp_trim_words(get_the_title($p), 9, '…'), 'p' => $pr, 'd' => $d, 'img' => $img,
            'u' => get_permalink($p), 'h' => get_post_time('U', true, $p),
            'cod' => function_exists('uocod_de') ? uocod_de($p->ID) : '');
        if (count($out) >= 3) { break; }
    }
    set_transient('uocan_ultimas', $out, 30 * MINUTE_IN_SECONDS);
    return $out;
}

function uocan_total_ofertas() {
    $c = wp_count_posts('post');
    return isset($c->publish) ? (int) $c->publish : 0;
}

add_shortcode('uo_landing_canales', function () {
    if (get_option('uocan_off')) { return ''; }
    $tg_n = uocan_miembros_tg();
    $tot = uocan_total_ofertas();
    $ult = uocan_ultimas();
    $bot = function_exists('uocod_bot') ? uocod_bot() : '';
    if ($bot === '') { $bot = 'UltraOfertasMXBot'; }
    $tg = function ($l) { return esc_url(uocan_link('tg', $l)); };
    $wa = function ($l) { return esc_url(uocan_link('wa', $l)); };
    $ico_tg = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M9.8 15.6 9.6 19c.4 0 .6-.2.8-.4l1.9-1.8 4 2.9c.7.4 1.3.2 1.5-.7l2.7-12.6c.3-1.1-.4-1.6-1.1-1.3L3.6 10.9c-1.1.4-1 1-.2 1.3l4.1 1.3 9.4-5.9c.4-.3.9-.1.5.2z"/></svg>';
    $ico_wa = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.9 2.3 1 2.5c.1.2 1.7 2.6 4.2 3.6 1.6.7 2.2.7 3 .6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.5-.2z"/></svg>';
    ob_start();
    ?>
<div class="uocan">
<style>
.uocan{--tg:#229ED9;--tg2:#1b7fb0;--wa:#25D366;--wa2:#128C7E;--noche:#0b1220;--noche2:#111a2e;--tinta:#1b2232;--gris:#5d6678;--crema:#f5f7fb;--oro:#ffd166;overflow-x:clip;color:var(--tinta);font-size:17px;line-height:1.6}
.uocan *{box-sizing:border-box}
.uocan .full{width:100vw;position:relative;left:50%;margin-left:-50vw}
.uocan .wrap{max-width:1120px;margin:0 auto;padding:0 20px}
.uocan h1,.uocan h2,.uocan h3{line-height:1.15;margin:0 0 12px;color:inherit}
.uocan a{text-decoration:none}
.uocan svg{width:22px;height:22px;flex:none}
/* botones */
.uocan .btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;border-radius:16px;font-weight:800;padding:16px 26px;font-size:17px;transition:transform .15s,box-shadow .15s;line-height:1.2;text-align:left}
.uocan .btn:hover{transform:translateY(-2px)}
.uocan .btn small{display:block;font-weight:600;font-size:12.5px;opacity:.85}
.uocan .btn-tg{background:linear-gradient(135deg,#2AABEE,var(--tg2));color:#fff!important;box-shadow:0 12px 28px rgba(34,158,217,.4)}
.uocan .btn-wa{background:linear-gradient(135deg,var(--wa),var(--wa2));color:#fff!important;box-shadow:0 12px 28px rgba(37,211,102,.35)}
.uocan .btns{display:flex;gap:14px;flex-wrap:wrap}
/* hero */
.uocan .hero{background:radial-gradient(circle at 15% 10%,rgba(42,171,238,.28),transparent 45%),radial-gradient(circle at 90% 90%,rgba(37,211,102,.22),transparent 45%),linear-gradient(160deg,var(--noche),var(--noche2));color:#fff;padding:64px 0 72px}
.uocan .hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:44px;align-items:center}
.uocan .pill{display:inline-flex;gap:8px;align-items:center;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);border-radius:999px;padding:6px 14px;font-size:13px;font-weight:700;letter-spacing:.04em;margin-bottom:18px}
.uocan .pill i{width:8px;height:8px;border-radius:50%;background:#3ee07a;box-shadow:0 0 0 0 rgba(62,224,122,.7);animation:uocanP 1.8s infinite;font-style:normal}
@keyframes uocanP{0%{box-shadow:0 0 0 0 rgba(62,224,122,.7)}70%{box-shadow:0 0 0 9px rgba(62,224,122,0)}100%{box-shadow:0 0 0 0 rgba(62,224,122,0)}}
.uocan .hero h1{font-size:clamp(31px,5.2vw,54px);font-weight:900;color:#fff}
.uocan .hero h1 em{font-style:normal;background:linear-gradient(90deg,#5cc8ff,#7cf0a8);-webkit-background-clip:text;background-clip:text;color:transparent}
.uocan .lead{font-size:clamp(16.5px,2vw,19px);opacity:.88;margin:0 0 26px;max-width:600px}
.uocan .checks{display:flex;flex-wrap:wrap;gap:8px 18px;margin-top:22px;font-size:14.5px;opacity:.85;padding:0;list-style:none}
.uocan .checks li:before{content:"✓ ";color:#7cf0a8;font-weight:900}
.uocan .social{margin-top:18px;font-size:14.5px;opacity:.9}
.uocan .social b{color:var(--oro)}
/* telefono */
.uocan .phone{max-width:330px;margin:0 auto;background:#0e1621;border-radius:34px;padding:12px;border:2px solid rgba(255,255,255,.12);box-shadow:0 30px 60px rgba(0,0,0,.45);transform:rotate(2deg)}
.uocan .phone-top{display:flex;align-items:center;gap:10px;padding:10px 12px 12px;border-bottom:1px solid rgba(255,255,255,.08);color:#fff}
.uocan .phone-top .av{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#2AABEE,#25D366);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:14px}
.uocan .phone-top b{display:block;font-size:14px;line-height:1.2}
.uocan .phone-top small{font-size:11.5px;opacity:.6}
.uocan .chat{padding:12px 6px 4px;display:flex;flex-direction:column;gap:10px;background:#17212b;border-radius:0 0 22px 22px;min-height:300px}
.uocan .msg{display:flex;gap:10px;background:#182533;border:1px solid rgba(255,255,255,.06);border-radius:14px;padding:9px;color:#e8edf3!important;font-size:13px;line-height:1.35;animation:uocanIn .6s both}
.uocan .msg:nth-child(2){animation-delay:.25s}.uocan .msg:nth-child(3){animation-delay:.5s}
@keyframes uocanIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
.uocan .msg img{width:54px;height:54px;border-radius:10px;object-fit:cover;background:#fff;flex:none}
.uocan .msg .pc{display:block;margin-top:4px;font-weight:800;color:#7cf0a8}
.uocan .msg .pc s{display:none}
.uocan .msg .dd{background:#e53935;color:#fff;border-radius:6px;padding:1px 6px;font-size:11px;margin-left:6px}
.uocan .msg code{display:block;margin-top:3px;font-size:11px;color:#8fb8d8;background:none;padding:0}
.uocan .nota{font-size:11.5px;opacity:.55;text-align:center;margin:8px 0 0;color:#fff}
/* secciones */
.uocan .secc{padding:64px 0}
.uocan .crema{background:var(--crema)}
.uocan .secc h2{font-size:clamp(26px,3.6vw,38px);font-weight:900;text-align:center}
.uocan .intro{text-align:center;max-width:700px;margin:0 auto 38px;color:var(--gris)}
.uocan .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;max-width:960px;margin:0 auto}
.uocan .stat{background:#fff;border-radius:18px;padding:20px 14px;text-align:center;box-shadow:0 8px 22px rgba(20,30,60,.07)}
.uocan .stat b{display:block;font-size:clamp(24px,3.4vw,34px);font-weight:900;background:linear-gradient(90deg,var(--tg),var(--wa2));-webkit-background-clip:text;background-clip:text;color:transparent;line-height:1.1}
.uocan .stat span{font-size:14px;color:var(--gris)}
.uocan .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.uocan .card{background:#fff;border-radius:20px;padding:24px 22px;box-shadow:0 10px 26px rgba(20,30,60,.08);transition:transform .18s,box-shadow .18s;display:flex;flex-direction:column;color:var(--tinta)!important}
.uocan a.card:hover{transform:translateY(-5px);box-shadow:0 16px 34px rgba(20,30,60,.14)}
.uocan .card .ic{width:50px;height:50px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:25px;margin-bottom:12px;background:linear-gradient(135deg,#e6f5fd,#e7fbef)}
.uocan .card h3{font-size:18px;font-weight:800;margin-bottom:6px}
.uocan .card p{color:var(--gris);font-size:15px;margin:0 0 10px;flex:1}
.uocan .card .ir{font-weight:800;font-size:14.5px;color:var(--tg2)}
/* comparativa canales */
.uocan .duo{display:grid;grid-template-columns:1fr 1fr;gap:22px;max-width:1000px;margin:0 auto}
.uocan .canal{border-radius:24px;padding:30px 26px;color:#fff;position:relative;overflow:hidden;display:flex;flex-direction:column}
.uocan .canal:before{content:"";position:absolute;width:260px;height:260px;border-radius:50%;right:-90px;top:-90px;background:rgba(255,255,255,.12)}
.uocan .canal-tg{background:linear-gradient(150deg,#2AABEE,#16679a)}
.uocan .canal-wa{background:linear-gradient(150deg,#25D366,#0d6b5f)}
.uocan .canal .tag{display:inline-block;background:rgba(255,255,255,.2);border-radius:999px;padding:4px 12px;font-size:12.5px;font-weight:800;letter-spacing:.05em;margin-bottom:12px;align-self:flex-start}
.uocan .canal h3{font-size:26px;font-weight:900;display:flex;align-items:center;gap:10px}
.uocan .canal h3 svg{width:30px;height:30px}
.uocan .canal ul{list-style:none;padding:0;margin:8px 0 22px;flex:1}
.uocan .canal li{padding:7px 0 7px 30px;position:relative;font-size:15.5px;border-bottom:1px solid rgba(255,255,255,.14)}
.uocan .canal li:before{content:"✓";position:absolute;left:4px;font-weight:900}
.uocan .canal .btn{background:#fff;align-self:stretch;font-size:17px}
.uocan .canal-tg .btn{color:var(--tg2)!important}
.uocan .canal-wa .btn{color:var(--wa2)!important}
.uocan .ambos{text-align:center;margin:24px auto 0;max-width:640px;color:var(--gris);font-size:15.5px}
/* beneficios */
.uocan .benef{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;max-width:980px;margin:0 auto}
.uocan .bf{display:flex;gap:16px;background:#fff;border-radius:18px;padding:20px;box-shadow:0 8px 22px rgba(20,30,60,.07)}
.uocan .bf .n{font-size:28px;flex:none}
.uocan .bf h3{font-size:17px;font-weight:800;margin-bottom:4px}
.uocan .bf p{margin:0;color:var(--gris);font-size:15px}
/* pasos */
.uocan .pasos{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;max-width:980px;margin:0 auto;counter-reset:p}
.uocan .paso{text-align:center;padding:10px}
.uocan .paso .num{width:54px;height:54px;border-radius:50%;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:22px;color:#fff;background:linear-gradient(135deg,var(--tg),var(--wa))}
.uocan .paso h3{font-size:18px;font-weight:800}
.uocan .paso p{color:var(--gris);font-size:15px;margin:0}
/* faq */
.uocan .faq{max-width:820px;margin:0 auto}
.uocan details{background:#fff;border-radius:16px;margin-bottom:12px;box-shadow:0 6px 18px rgba(20,30,60,.06);overflow:hidden}
.uocan summary{cursor:pointer;padding:18px 52px 18px 20px;font-weight:800;font-size:16.5px;list-style:none;position:relative}
.uocan summary::-webkit-details-marker{display:none}
.uocan summary:after{content:"+";position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:24px;color:var(--tg)}
.uocan details[open] summary:after{content:"–"}
.uocan details p{margin:0;padding:0 20px 18px;color:var(--gris);font-size:15.5px}
/* final */
.uocan .final{background:linear-gradient(140deg,var(--noche),#0f2a3a 55%,#0d3b2e);color:#fff;text-align:center;padding:70px 0 80px}
.uocan .final h2{color:#fff;font-size:clamp(28px,4.4vw,44px);font-weight:900}
.uocan .final p{opacity:.85;max-width:620px;margin:0 auto 28px}
.uocan .final .btns{justify-content:center}
/* barra fija en el celular */
.uocan .barra{display:none}
@media (max-width:900px){
 .uocan .hero-grid{grid-template-columns:1fr;gap:34px}
 .uocan .hero{padding:44px 0 56px;text-align:center}
 .uocan .lead{margin-left:auto;margin-right:auto}
 .uocan .btns{justify-content:center}
 .uocan .checks{justify-content:center}
 .uocan .phone{transform:none;max-width:310px}
 .uocan .grid{grid-template-columns:repeat(2,1fr)}
 .uocan .stats{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:680px){
 .uocan{font-size:16px}
 .uocan .secc{padding:46px 0}
 .uocan .grid,.uocan .duo,.uocan .benef,.uocan .pasos{grid-template-columns:1fr}
 .uocan .btns .btn{width:100%}
 .uocan .canal{padding:26px 20px}
 .uocan .barra{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:9990;gap:8px;padding:10px 12px calc(10px + env(safe-area-inset-bottom));background:rgba(11,18,32,.94);backdrop-filter:blur(6px);transform:translateY(110%);transition:transform .25s}
 .uocan .barra.ver{transform:none}
 .uocan .barra .btn{flex:1;padding:12px 10px;font-size:15px;border-radius:12px;box-shadow:none}
 .uocan .final{padding-bottom:110px}
}
@media (prefers-reduced-motion:reduce){.uocan *{animation:none!important;transition:none!important}}
</style>

<section class="full hero">
 <div class="wrap hero-grid">
  <div>
   <span class="pill"><i></i> OFERTAS EN VIVO TODOS LOS DÍAS</span>
   <h1>Las mejores ofertas duran minutos. <em>Entérate primero.</em></h1>
   <p class="lead">En UltraOfertas revisamos a diario Amazon, Mercado Libre, Walmart, AliExpress, Coppel y muchas tiendas más de México. Lo que de verdad vale la pena te llega directo al celular por nuestros canales de <b>Telegram</b> y <b>WhatsApp</b>. Gratis.</p>
   <div class="btns">
    <a class="btn btn-tg" href="<?php echo $tg('hero'); ?>" rel="nofollow"><?php echo $ico_tg; ?><span>Unirme en Telegram<small>Canal principal · llega primero</small></span></a>
    <a class="btn btn-wa" href="<?php echo $wa('hero'); ?>" rel="nofollow"><?php echo $ico_wa; ?><span>Unirme en WhatsApp<small>En la app que ya usas</small></span></a>
   </div>
   <?php if ($tg_n >= 100) : ?><div class="social">👥 Ya somos <b><?php echo esc_html(number_format_i18n($tg_n)); ?></b> en Telegram, y creciendo cada día.</div><?php endif; ?>
   <ul class="checks"><li>100% gratis</li><li>Sin registrarte</li><li>Te sales cuando quieras</li><li>Nadie ve tu número</li></ul>
  </div>
  <div>
   <div class="phone" aria-label="Así se ven los avisos del canal">
    <div class="phone-top"><div class="av">UO</div><div><b>UltraOfertas MX</b><small>canal · ofertas verificadas</small></div></div>
    <div class="chat">
    <?php if ($ult) : foreach ($ult as $o) : ?>
     <a class="msg" href="<?php echo esc_url($o['u']); ?>"><img src="<?php echo esc_url($o['img']); ?>" alt="" loading="lazy" width="54" height="54"><span><?php echo esc_html($o['t']); ?><span class="pc">$<?php echo esc_html(number_format_i18n($o['p'], $o['p'] == floor($o['p']) ? 0 : 2)); ?><span class="dd">-<?php echo (int) $o['d']; ?>%</span></span><?php if ($o['cod']) : ?><code>🔎 <?php echo esc_html($o['cod']); ?></code><?php endif; ?></span></a>
    <?php endforeach; else : ?>
     <div class="msg"><span>🔥 Oferta verificada con su precio, el descuento real y el enlace directo a la tienda.</span></div>
     <div class="msg"><span>⚡ Errores de precio: salen aquí antes que en ningún otro lado.</span></div>
     <div class="msg"><span>🎁 Ideas de regalo, cupones y temporadas (Buen Fin, Hot Sale, Navidad…).</span></div>
    <?php endif; ?>
    </div>
   </div>
   <?php if ($ult) : ?><p class="nota">Últimas ofertas publicadas · precios del momento en que salieron</p><?php endif; ?>
  </div>
 </div>
</section>

<section class="full secc crema">
 <div class="wrap">
  <h2>¿Qué es UltraOfertas?</h2>
  <p class="intro">Somos un sitio mexicano de cazadores de ofertas. Todos los días buscamos descuentos reales, comparamos contra el historial de precios y descartamos los «descuentos» inflados. Tú solo eliges y compras directo en la tienda, al mismo precio de siempre.</p>
  <div class="stats">
   <div class="stat"><b><?php echo $tot > 0 ? esc_html(number_format_i18n($tot)) : '+10,000'; ?></b><span>ofertas publicadas</span></div>
   <div class="stat"><b>+20</b><span>tiendas que revisamos</span></div>
   <div class="stat"><b>24/7</b><span>monitor de precios</span></div>
   <div class="stat"><b>$0</b><span>cuesta unirte</span></div>
  </div>
 </div>
</section>

<section class="full secc">
 <div class="wrap">
  <h2>Todo lo que tienes en UltraOfertas</h2>
  <p class="intro">Los canales son la forma más rápida de enterarte, pero el sitio tiene mucho más para ayudarte a ahorrar.</p>
  <div class="grid">
   <a class="card" href="/"><div class="ic">🔥</div><h3>Ofertas verificadas</h3><p>Cada día publicamos descuentos revisados a mano y por nuestro sistema, con precio, porcentaje real y enlace directo.</p><span class="ir">Ver ofertas de hoy →</span></a>
   <a class="card" href="/ofertas/"><div class="ic">📉</div><h3>Monitor de errores de precio</h3><p>Vigilamos miles de productos y detectamos cuando un precio cae muy por debajo de su promedio o toca su mínimo histórico.</p><span class="ir">Abrir el monitor →</span></a>
   <a class="card" href="/cupones/"><div class="ic">🏷️</div><h3>Cupones de descuento</h3><p>Cupones y códigos vigentes de las tiendas, para sumar un ahorro extra a tu compra.</p><span class="ir">Ver cupones →</span></a>
   <a class="card" href="/cashback/"><div class="ic">💰</div><h3>Cashback</h3><p>Recupera una parte de lo que gastas en tus compras en línea con nuestro programa de cashback.</p><span class="ir">Conocer el cashback →</span></a>
   <a class="card" href="/tarjetas-de-regalo-ultraofertas/"><div class="ic">🎁</div><h3>Tarjetas de regalo</h3><p>Tarjetas de regalo para tiendas y plataformas: el regalo perfecto cuando no sabes qué dar, incluso de último minuto.</p><span class="ir">Ver tarjetas →</span></a>
   <a class="card" href="/comunidad/"><div class="ic">🏆</div><h3>Comunidad</h3><p>Comparte las ofertas que encuentres, vota las mejores y gana reconocimiento como cazador de ofertas.</p><span class="ir">Entrar a la comunidad →</span></a>
   <a class="card" href="/navidad/"><div class="ic">🎄</div><h3>Temporadas especiales</h3><p>Guías y ofertas para Navidad, Buen Fin, Hot Sale, Black Friday, Cyber Monday y regreso a clases.</p><span class="ir">Ver la temporada →</span></a>
   <a class="card" href="/blog/"><div class="ic">📚</div><h3>Blog y guías de compra</h3><p>Consejos para comprar mejor, comparativas y cómo detectar un descuento falso antes de pagar.</p><span class="ir">Leer el blog →</span></a>
   <a class="card" href="https://t.me/<?php echo esc_attr($bot); ?>" rel="nofollow"><div class="ic">🤖</div><h3>Bot de Telegram</h3><p>Escríbele el código <b>ULTRA-</b> de cualquier oferta y te la manda al instante. También te avisa cuando un producto de Amazon baja de precio.</p><span class="ir">Hablar con el bot →</span></a>
  </div>
 </div>
</section>

<section class="full secc crema" id="canales">
 <div class="wrap">
  <h2>Elige tu canal (o únete a los dos)</h2>
  <p class="intro">Las mismas ofertas verificadas, en la app que prefieras. Unirte toma 5 segundos.</p>
  <div class="duo">
   <div class="canal canal-tg">
    <span class="tag">⭐ CANAL PRINCIPAL</span>
    <h3><?php echo $ico_tg; ?> Telegram</h3>
    <ul>
     <li>Aquí salen <b>primero</b> los errores de precio</li>
     <li>Todas las ofertas del día, en tiempo real</li>
     <li>Busca en el historial cualquier oferta pasada</li>
     <li>Código ULTRA- y bot para abrir ofertas y crear alertas de precio</li>
     <li>Encuestas y dinámicas con la comunidad</li>
    </ul>
    <a class="btn" href="<?php echo $tg('canal'); ?>" rel="nofollow"><?php echo $ico_tg; ?> Unirme al canal de Telegram</a>
   </div>
   <div class="canal canal-wa">
    <span class="tag">📲 EN TU WHATSAPP</span>
    <h3><?php echo $ico_wa; ?> WhatsApp</h3>
    <ul>
     <li>Sin instalar nada: lo ves en la pestaña «Novedades»</li>
     <li>Las mejores ofertas y cupones del día</li>
     <li>Ideas de regalo y ofertas de temporada</li>
     <li>Encuestas con reacciones para decidir qué buscamos</li>
     <li>Es un canal: nadie ve tu número ni te agregan a grupos</li>
    </ul>
    <a class="btn" href="<?php echo $wa('canal'); ?>" rel="nofollow"><?php echo $ico_wa; ?> Unirme al canal de WhatsApp</a>
   </div>
  </div>
  <p class="ambos">💡 <b>Tip:</b> si quieres enterarte antes que nadie de los errores de precio, únete a Telegram. Si prefieres no instalar otra app, WhatsApp es perfecto.</p>
 </div>
</section>

<section class="full secc">
 <div class="wrap">
  <h2>¿Por qué unirte a nuestros canales?</h2>
  <p class="intro">Porque las ofertas buenas se agotan rápido y nosotros ya hicimos la búsqueda por ti.</p>
  <div class="benef">
   <div class="bf"><div class="n">⚡</div><div><h3>Llegas antes que los demás</h3><p>Un error de precio puede durar minutos. Con el aviso en tu celular, compras antes de que se agote o lo corrijan.</p></div></div>
   <div class="bf"><div class="n">✅</div><div><h3>Solo descuentos reales</h3><p>Filtramos por descuento mínimo y comparamos con el historial de precios. Nada de precios inflados para aparentar rebaja.</p></div></div>
   <div class="bf"><div class="n">⏱️</div><div><h3>Te ahorras horas buscando</h3><p>No tienes que revisar diez tiendas: te mandamos lo mejor ya ordenado, con el enlace directo para comprar.</p></div></div>
   <div class="bf"><div class="n">🎁</div><div><h3>Ideas de regalo y temporadas</h3><p>En Navidad, Buen Fin, Hot Sale y Black Friday te avisamos de lo que sí conviene y de lo que llega a tiempo.</p></div></div>
   <div class="bf"><div class="n">🔕</div><div><h3>Tú tienes el control</h3><p>Puedes silenciar el canal y revisarlo cuando quieras, o salirte con un toque. Sin compromisos.</p></div></div>
   <div class="bf"><div class="n">🙌</div><div><h3>Una comunidad que ahorra</h3><p>Participa en encuestas, dinos qué producto buscas y ayúdanos a decidir qué ofertas cazar.</p></div></div>
  </div>
 </div>
</section>

<section class="full secc crema">
 <div class="wrap">
  <h2>Únete en 3 pasos</h2>
  <p class="intro">Así de fácil.</p>
  <div class="pasos">
   <div class="paso"><div class="num">1</div><h3>Toca el botón</h3><p>Elige Telegram o WhatsApp en esta página.</p></div>
   <div class="paso"><div class="num">2</div><h3>Pulsa «Unirse» o «Seguir»</h3><p>Se abre la app y solo confirmas. No te pedimos datos.</p></div>
   <div class="paso"><div class="num">3</div><h3>Activa las notificaciones</h3><p>Así te enteras al momento de los errores de precio y las ofertas relámpago.</p></div>
  </div>
 </div>
</section>

<section class="full secc">
 <div class="wrap">
  <h2>Preguntas frecuentes</h2>
  <div class="faq">
   <details><summary>¿Cuánto cuesta unirme?</summary><p>Nada. Los canales y el sitio son 100% gratis. Compras directo en la tienda al mismo precio; cuando compras desde nuestros enlaces, algunas tiendas nos pagan una pequeña comisión y así mantenemos el proyecto.</p></details>
   <details><summary>¿Van a ver mi número de teléfono?</summary><p>No. En un canal de WhatsApp los administradores y los demás seguidores no ven tu número. En el canal de Telegram tampoco se muestra tu teléfono a nadie.</p></details>
   <details><summary>¿Cuál es la diferencia entre Telegram y WhatsApp?</summary><p>Telegram es nuestro canal principal: ahí salen primero los errores de precio, todas las ofertas del día y tienes el bot con códigos y alertas. En WhatsApp compartimos las mejores ofertas y cupones dentro de la app que ya usas. Puedes estar en los dos.</p></details>
   <details><summary>¿Las ofertas son reales?</summary><p>Sí. Revisamos el precio contra su historial y descartamos descuentos pequeños o inflados. Aun así, los precios cambian rápido: confirma siempre el precio final en la tienda antes de pagar.</p></details>
   <details><summary>¿Qué es el código ULTRA- que viene en las ofertas?</summary><p>Cada oferta tiene un código corto, por ejemplo ULTRA-XXXX. Búscalo en ultraofertas.mx o escríbeselo a nuestro bot @<?php echo esc_html($bot); ?> en Telegram y te lleva directo a esa oferta.</p></details>
   <details><summary>¿Me van a llenar de mensajes?</summary><p>Publicamos varias ofertas al día. Si prefieres revisarlas a tu ritmo, silencia el canal y entra cuando quieras: todo queda guardado.</p></details>
   <details><summary>¿Cómo me salgo?</summary><p>En Telegram, entra al canal y elige «Abandonar canal». En WhatsApp, abre el canal y toca «Dejar de seguir». Listo.</p></details>
  </div>
 </div>
</section>

<section class="full final">
 <div class="wrap">
  <h2>Tu próxima gran oferta ya está en camino</h2>
  <p>Únete hoy y que la próxima oferta relámpago o error de precio te llegue a ti primero.</p>
  <div class="btns">
   <a class="btn btn-tg" href="<?php echo $tg('final'); ?>" rel="nofollow"><?php echo $ico_tg; ?><span>Unirme en Telegram<small>Canal principal</small></span></a>
   <a class="btn btn-wa" href="<?php echo $wa('final'); ?>" rel="nofollow"><?php echo $ico_wa; ?><span>Unirme en WhatsApp<small>Canal oficial</small></span></a>
  </div>
 </div>
</section>

<div class="barra" id="uocan-barra">
 <a class="btn btn-tg" href="<?php echo $tg('barra'); ?>" rel="nofollow"><?php echo $ico_tg; ?> Telegram</a>
 <a class="btn btn-wa" href="<?php echo $wa('barra'); ?>" rel="nofollow"><?php echo $ico_wa; ?> WhatsApp</a>
</div>
<script>
(function(){try{var b=document.getElementById('uocan-barra');if(!b)return;function f(){if(window.scrollY>520){b.classList.add('ver')}else{b.classList.remove('ver')}}window.addEventListener('scroll',f,{passive:true});f();}catch(e){}})();
</script>
<script type="application/ld+json"><?php echo wp_json_encode(array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array(
    array('@type' => 'Question', 'name' => '¿Cuánto cuesta unirme a los canales de UltraOfertas?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'Nada. Los canales de Telegram y WhatsApp y el sitio son 100% gratis.')),
    array('@type' => 'Question', 'name' => '¿Van a ver mi número de teléfono?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'No. En un canal de WhatsApp ni los administradores ni los demás seguidores ven tu número, y en el canal de Telegram tampoco se muestra tu teléfono.')),
    array('@type' => 'Question', 'name' => '¿Cuál es la diferencia entre el canal de Telegram y el de WhatsApp?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'Telegram es el canal principal: ahí salen primero los errores de precio y está el bot con códigos y alertas. En WhatsApp se comparten las mejores ofertas y cupones del día.')),
), ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
</div>
    <?php
    return ob_get_clean();
});

}
