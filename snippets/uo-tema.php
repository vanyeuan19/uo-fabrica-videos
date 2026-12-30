/**
 * UO-TEMA v1.0.0 (30 dic 2026) · Tema claro, oscuro o como el teléfono, en todo ultraofertas.mx.
 * Sergio (30 dic, 11:11): «que el usuario pueda configurar su propio tema, ya sea blanco, oscuro o que quede con la configuración que su teléfono trae».
 * - Quien no elige nada ve el claro de siempre. Se guarda en el navegador (localStorage «uo_tema»); no viaja al servidor.
 * - Se elige en Más > Apariencia, en el menú de la cuenta, en Ajustes y en el pie. Cualquier enlace a #tema abre la ventanita.
 * - El oscuro sale de los mismos colores del sitio: uploads/uo-tema/t.js (fuente: snippets/uo-tema.js) convierte las hojas de estilo en el navegador. Lo nuevo que se diseñe en claro también sale en oscuro.
 *   Solo lo descarga quien usa el oscuro o abre la ventanita: los demás cargan menos de 1 KB.
 * - No entra en: administración, pagar, el sitio clásico, Mi Árbol, Mis Links ni las aplicaciones con página propia.
 * Apagar: uotz_off=1. Doc: areas/diseno/portada-pestanas.md
 */
if (!function_exists('uotz_on')) {
function uotz_on() { static $r = null; if ($r !== null) { return $r; } $v = get_option('uotz_off'); if ($v && !($v === 'a' && isset($_GET['probart'])) || is_admin() || isset($_GET['clasico']) || isset($_GET['elementor-preview']) || !in_array(strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')), array('ultraofertas.mx', 'www.ultraofertas.mx'), true)) { return $r = false; } $u = wp_upload_dir(null, false); return $r = is_file($u['basedir'] . '/uo-tema/t.js'); }
function uotz_cabeza() {
    static $y = 0; if ($y++ || !uotz_on() || (function_exists('is_checkout') && did_action('wp') && is_checkout())) { return ''; } $u = wp_upload_dir(null, false); $f = $u['basedir'] . '/uo-tema/t.js'; $s = set_url_scheme($u['baseurl'], 'https') . '/uo-tema/t.js?v=' . filemtime($f);
    return '<script data-no-optimize="1" data-cfasync="false">(function(){var D=document,R=D.documentElement,v,S=' . wp_json_encode($s, JSON_UNESCAPED_SLASHES) . ';try{v=localStorage.getItem("uo_tema")}catch(e){}var U=window.UOT={v:/^(oscuro|telefono)$/.test(v)?v:"claro",m:matchMedia("(prefers-color-scheme:dark)"),es:function(){return U.v==="oscuro"||U.v==="telefono"&&U.m.matches}};if(U.es()){R.className+=" oscw";R.style.background="#0E1423";D.write("<style id=uotz-w>html.oscw body{visibility:hidden}</style><scr"+"ipt src=\""+S+"\"></scr"+"ipt>");setTimeout(function(){R.classList.remove("oscw")},2500)}else if(U.v==="telefono")try{U.m.addEventListener("change",function f(){U.m.removeEventListener("change",f);car()})}catch(e){}
function car(a){if(U.abre)return a&&U.abre();var s=D.createElement("script");s.src=S;s.onload=function(){a&&U.abre()};D.head.appendChild(s)}D.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[href$=\"#tema\"]");if(a){e.preventDefault();e.stopPropagation();car(1)}},true);if(location.hash==="#tema")addEventListener("load",function(){car(1)})})()</script>';
}
add_action('wp_head', function () { echo uotz_cabeza(); }, -99999);
add_action('wp_footer', function () { if (uotz_on() && function_exists('uoes_on') && uoes_on()) { echo '<script data-no-optimize="1">(function(){var f=document.getElementById("uesf");if(!f)return;var a=document.createElement("a");a.href="#tema";a.textContent="Tema claro u oscuro";f.appendChild(a)})()</script>'; } }, 2);
}
