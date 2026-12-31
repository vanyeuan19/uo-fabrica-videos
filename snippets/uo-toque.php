/**
 * UO-TOQUE v1.0.0 (31 dic 2026) · Al tocar un enlace del sitio, la página responde en ese instante con una barra amarilla arriba.
 * Sergio (31 dic, 06:13): «Está lento todo el sitio. Le hago clic a inicio, no funciona. Le hago clic a cashback, no funciona».
 * Las páginas con sesión iniciada tardan alrededor de 2 s en llegar y no se veía ninguna señal del toque.
 * No cambia a dónde va el enlace ni lo detiene. Se quita sola al volver atrás o a los 20 s. Apagar: uotoq_off=1. Doc: areas/salud/respuesta-al-toque.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uotoq_js')) {
function uotoq_js() {
    static $y = 0; if ($y++ || is_admin() || get_option('uotoq_off')) { return; } ?>
<style id="uotoq-css">#uotoq{position:fixed;z-index:2147483000;left:0;right:0;top:env(safe-area-inset-top,0);height:4px;background:#FFC72E;box-shadow:0 0 0 1px rgba(18,35,74,.12);transform:scaleX(0);transform-origin:0 50%;opacity:0;pointer-events:none}#uotoq.v{opacity:1;transform:scaleX(.88);transition:transform 6s cubic-bezier(.08,.75,.2,1)}@media(prefers-reduced-motion:reduce){#uotoq.v{transition:none}}</style>
<div id="uotoq" aria-hidden="true"></div>
<script data-no-optimize="1">(function(){var b=document.getElementById("uotoq"),t;function fin(){clearTimeout(t);b.classList.remove("v")}
addEventListener("click",function(e){if(e.defaultPrevented||e.button||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;var a=e.target.closest&&e.target.closest("a[href]");if(!a||a.hasAttribute("download")||(a.target&&a.target!=="_self")||a.origin!==location.origin)return;if(a.pathname===location.pathname&&a.search===location.search&&a.hash)return;
setTimeout(function(){if(e.defaultPrevented)return;fin();void b.offsetWidth;b.classList.add("v");t=setTimeout(fin,20000)},0)});addEventListener("pageshow",fin);addEventListener("popstate",fin)})()</script>
<?php }
add_action('wp_footer', 'uotoq_js', 99);
/* la portada arma su propia página, sin wp_footer */
add_action('template_redirect', function () {
    $r = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !in_array($r, array('', 'm', 'inicio-movil'), true) || isset($_GET['uocu_ir']) || isset($_GET['uotpag_ir'])) { return; } ob_start(); uotoq_js(); $w = (string) ob_get_clean(); if ($w === '') { return; }
    ob_start(function ($h) use ($w) { $i = strripos($h, '</body>'); return $i === false || strpos($h, 'id="uotoq"') !== false ? $h : substr($h, 0, $i) . $w . substr($h, $i); });
}, -7);
}
