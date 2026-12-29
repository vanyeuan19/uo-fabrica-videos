/**
 * UO-CASHBACK-AWIN v1.0 (29 dic 2026) · Tiendas de cashback que solo están en Awin.
 * Sergio, 29 dic 14:17: «Hawkers, Pandora, Xcaret y iHerb, sí, agrégalas de una vez».
 * La ficha lleva la meta _uoaw_mid (número del programa) y _uoaw_url (portada). Con sesión, la salida va a Awin con el comprador en clickref (cbtrkr-ID), que es lo que lee el 847.
 * _uocx_no=1: la tienda no permite extensiones de navegador; no se manda a la extensión. Apagar: uocaw_off=1
 */
if (!function_exists('uocaw_enlace')) {
function uocaw_enlace($id, $u, $dl = '') {
    $mid = (int) get_post_meta($id, '_uoaw_mid', true); $base = (string) get_post_meta($id, '_uoaw_url', true); $aff = function_exists('uoaw_cfg') ? (string) (uoaw_cfg()['pid'] ?? '') : ''; if (!$mid || $base === '' || $aff === '' || $u <= 0) { return ''; }
    $d = $dl !== '' && class_exists('UORec_Soicos') && UORec_Soicos::destino_valido($id, $dl) ? $dl : $base;
    return 'https://www.awin1.com/cread.php?awinmid=' . $mid . '&awinaffid=' . rawurlencode($aff) . '&clickref=cbtrkr-' . (int) $u . '&clickref2=ultraofertasmx&ued=' . rawurlencode($d);
}
add_action('template_redirect', function () {
    $id = (int) ($_GET['uorec_ir'] ?? 0); if (!$id || get_option('uocaw_off') || !is_user_logged_in() || get_post_type($id) !== 'cbtrkr_shop' || get_post_status($id) !== 'publish' || !get_post_meta($id, '_uoaw_mid', true)) { return; }
    $e = uocaw_enlace($id, get_current_user_id(), isset($_GET['dl']) ? esc_url_raw(wp_unslash($_GET['dl'])) : ''); if ($e === '') { return; } nocache_headers(); wp_redirect($e, 302); exit;
}, 6);
}
