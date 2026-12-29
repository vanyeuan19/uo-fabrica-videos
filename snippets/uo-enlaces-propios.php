/**
 * UO-ENLACES-PROPIOS v1.0 (29 dic 2026) · Enlaces de afiliado de Sergio sin intermediarios.
 * Sergio, 29 dic 02:47 y 02:49: SHEIN con su enlace directo (programa de afiliados de SHEIN por Facebook), ya no por Digidip;
 * y que los productos de Mercado Libre del monitor de ofertas lleven el enlace oficial meli.la, que es el que trae su etiqueta.
 * 1) SHEIN: uoep_shein($url) arma el enlace directo con el número del producto. Lo usa el 832 al publicar.
 * 2) Mercado Libre: solo Mercado Libre puede generar un meli.la, con la sesión de Sergio. El «Navegador de casa» (585) abre los productos del monitor
 *    que aún no lo tienen, 4 por vuelta, y aquí se guarda. El 852 lo pone en la tarjeta. Cada enlace se pide una sola vez.
 * Opciones: uoep_ml (id => [enlace, hora, fallos]). Apagar: uoep_off=1 (todo lo de Mercado Libre), uoep_shein_off=1 (SHEIN vuelve a Digidip).
 */
if (!function_exists('uoep_shein')) {
function uoep_shein($u) {
    if (get_option('uoep_shein_off')) { return ''; }
    $u = rawurldecode((string) $u); if (!preg_match('~shein\.com~i', $u) || !preg_match('~-p-(\d{5,})|[?&]goods_id=(\d{5,})~', $u, $m)) { return ''; }
    return 'https://onelink.shein.com.mx/0/goods-p-mx?goods_id=' . ($m[1] !== '' ? $m[1] : $m[2]) . '&utm_source=meta_affiliate&support_launch=1&url_from=' . rawurlencode((string) get_option('uoep_shein_id', 'affiliate_koc_4530040755'));
}
function uoep_mapa($nuevo = null) { static $m = null; if ($nuevo !== null) { $m = $nuevo; if (count($m) > 6000) { $m = array_slice($m, -6000, null, true); } update_option('uoep_ml', $m, false); } if ($m === null) { $m = get_option('uoep_ml', array()); $m = is_array($m) ? $m : array(); } return $m; }
function uoep_idml($u) { return preg_match('~MLM-?(\d{6,})~i', (string) $u, $m) ? 'MLM' . $m[1] : ''; }
function uoep_corto($l) { return preg_match('~^https://meli\.la/[A-Za-z0-9]{4,20}$~', (string) $l) === 1; }
/* enlace oficial de un producto de Mercado Libre, o '' si aún no lo tenemos */
function uoep_ml($u) { if (get_option('uoep_off')) { return ''; } $k = uoep_idml($u); $m = uoep_mapa(); return $k !== '' && !empty($m[$k][0]) ? $m[$k][0] : ''; }
/* productos de Mercado Libre que hoy enseña el monitor y salen directo a la tienda */
function uoep_monitor() { $o = array(); foreach ((array) (get_option('uomon3_reb')['l']['mercado-libre'] ?? array()) as $x) { if (!empty($x['e']) && ($k = uoep_idml($x['l'])) !== '') { $o[$k] = strtok($x['l'], '?'); } } return $o; }
function uoep_faltan() { $m = uoep_mapa(); $o = array(); foreach (uoep_monitor() as $k => $u) { if (empty($m[$k][0]) && (int) ($m[$k][2] ?? 0) < 3) { $o[$k] = $u; } } return $o; }
/* con 40 o más ya listos, el monitor enseña solo los que llevan enlace oficial */
function uoep_solo() { static $s = null; if ($s === null) { $m = uoep_mapa(); $n = 0; foreach (uoep_monitor() as $k => $u) { if (!empty($m[$k][0])) { $n++; } } $s = !get_option('uoep_off') && $n >= 40; } return $s; }
function uoep_limpia() { foreach (array('', 'mercado-libre') as $k) { foreach (array('desc', 'nuevas', 'populares') as $o) { delete_transient('uomon3_c_' . $k . $o); } } }
function uoep_pon($k, $l) { $m = uoep_mapa(); if ($l !== '') { $m[$k] = array($l, time(), 0); } else { $m[$k] = array('', time(), (int) ($m[$k][2] ?? 0) + 1); } uoep_mapa($m); }
/* trabajo para el Navegador de casa: cuando la cola normal está en pausa, o una de cada dos vueltas */
add_action('wp_ajax_uofc_cola', function () {
    if (!current_user_can('manage_options') || get_option('uoep_off') || get_option('uofc_off') || get_option('uo_pausa_trabajos') || !function_exists('uofc_cfg')) { return; }
    $c = uofc_cfg(); $e = uofc_est(); if ($c['modo'] === 'apagado') { return; }
    $libre = $c['modo'] === 'activo' && ((int) $e['hechos'] >= (int) $c['tope'] || (!empty($e['ult_pub']) && time() - (int) $e['ult_pub'] < 60 * (int) $c['espacio']));
    if (!$libre && time() - (int) get_option('uoep_vuelta', 0) < 9 * MINUTE_IN_SECONDS) { return; }
    $f = array_slice(uoep_faltan(), 0, 4, true); if (!$f) { return; }
    update_option('uoep_vuelta', time(), false); update_option('uofc_latido', time(), false); $it = array();
    foreach ($f as $k => $u) { $it[] = array('id' => -(int) substr($k, 3), 'url' => $u, 'p' => 0, 'tienda' => 'mercadolibre'); }
    $r = array('ok' => true, 'items' => $it, 'n' => wp_create_nonce('uofc'), 'modo' => $c['modo']); if (function_exists('uofc_lista_toca')) { $r['lista'] = uofc_lista_toca(); }
    wp_send_json($r);
}, 1);
add_action('wp_ajax_uofc_resultado', function () {
    $in = json_decode((string) file_get_contents('php://input'), true); if (!is_array($in) || (int) ($in['id'] ?? 0) >= 0) { return; }
    if (!current_user_can('manage_options') || !wp_verify_nonce((string) ($in['n'] ?? ''), 'uofc')) { wp_send_json(array('ok' => false, 'motivo' => 'permiso')); }
    $l = (string) ($in['d']['aff'] ?? ''); $l = uoep_corto($l) ? $l : ''; uoep_pon('MLM' . abs((int) $in['id']), $l); if ($l !== '') { uoep_limpia(); }
    wp_send_json(array('ok' => true, 'enlace' => $l !== ''));
}, 1);
add_action('wp_ajax_uoep', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $m = uoep_mapa(); $t = uoep_monitor(); $n = 0; foreach ($t as $k => $u) { if (!empty($m[$k][0])) { $n++; } }
    wp_send_json(array('ok' => true, 'en_monitor' => count($t), 'con_oficial' => $n, 'faltan' => count(uoep_faltan()), 'guardados' => count($m), 'solo_oficial' => uoep_solo(), 'ultima_vuelta' => (int) get_option('uoep_vuelta', 0) ? wp_date('d M H:i', (int) get_option('uoep_vuelta')) : '')); });
}
