/**
 * UO-TEMPORADAS v1.0.0 (30 dic 2026) · Una página por evento con el estilo de la de Reyes, y su panel.
 * Sergio (30 dic, 02:34): «si pudieras hacerlo para todos los eventos que se vienen a futuro… cosas como el estilo como ese, me encanta».
 * - El motor visual (tarjetas, filtros, reloj, CSS y JS) es el de UO-TEMPORADA (924, uotr_*). Aquí van los eventos, sus reglas de productos, sus textos y sus dibujos.
 * - Las fechas salen del calendario (uoev_proxima, 513). «Estimada» se enseña como «Fecha por confirmar» y SIN cuenta regresiva; al poner la fecha oficial en el calendario, el reloj sale solo.
 * - Vida de cada página: «lista» (en borrador, esperando), «encendida» (se publica sola N semanas antes), «pasada» (se queda en la misma dirección, sin productos, con consejos y «nos vemos en…») y al año siguiente vuelve sola.
 * - Productos: monitor (854), con existencia, precio de menos de 30 h (Amazon 23 h) y enlace con nuestra marca. Sin precio anterior ni descuento. «Buen precio» solo con 10 días de lecturas y nunca en Amazon.
 * - Panel, solo Sergio: Herramientas > Páginas de temporada (tools.php?page=uo-temporadas). Vista previa con fecha simulada: ?uotev_dia=AAAA-MM-DD (solo administradores).
 * Apagar: uotev_off=1 (vuelven las páginas viejas) · que no se publiquen solas: uotev_auto_off=1 · una sola: uotev_modo[evento]='off'. La vieja: ?clasico. Doc: areas/diseno/temporadas.md
 */
if (!function_exists('uotev_on')) {
function uotev_on() { return !get_option('uotev_off') && function_exists('uotr_regalos') && function_exists('uoev_proxima') && function_exists('uodi_css') && function_exists('uofp_enlace') && function_exists('uomon4_nota'); }
/* sem = semanas antes en que se enciende · g = grupos del filtro · busca = palabra para las guías del blog · venta = evento de ofertas */
function uotev_eventos() { static $e = null; if ($e !== null) { return $e; } return $e = array(
