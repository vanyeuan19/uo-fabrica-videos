/**
 * UO-ENLACES-PROPIOS v1.1 (29 dic 2026) · Enlaces de afiliado de Sergio sin intermediarios.
 * Sergio, 29 dic 02:47 y 02:49: SHEIN con su enlace directo (programa de afiliados de SHEIN por Facebook), ya no por Digidip;
 * y que los productos de Mercado Libre del monitor de ofertas lleven el enlace oficial meli.la, que es el que trae su etiqueta.
 * 1) SHEIN: uoep_shein($url) arma el enlace directo con el número del producto. Lo usa el 832 al publicar.
 * 2) Mercado Libre: solo Mercado Libre puede generar un meli.la, con la sesión de Sergio. El «Navegador de casa» (585) abre los productos del monitor
 *    que aún no lo tienen, 4 por vuelta, y aquí se guarda. El 852 lo pone en la tarjeta. Cada enlace se pide una sola vez.
 * 3) 02:58: «cualquier cosa que se publique de Mercado Libre siempre tiene que sacar el enlace desde meli.la con mi tag». Al armar cada página, todo enlace a un producto de
 *    Mercado Libre con nuestra cuenta se cambia por su meli.la (y sin pasar por Digidip). Si aún no existe, se pide y entra en la siguiente vuelta. También las ofertas ya publicadas.
 * Opciones: uoep_ml (id => [enlace, hora, fallos]). Apagar: uoep_off=1 (todo lo de Mercado Libre), uoep_shein_off=1 (SHEIN vuelve a Digidip).
 */
if (!function_exists('uoep_shein')) {
function uoep_shein($u) {
    if (get_option('uoep_shein_off')) { return ''; }
    $u = rawurldecode((string) $u); if (!preg_match('~shein\.com~i', $u) || !preg_match('~-p-(\d{5,})|[?&]goods_id=(\d{5,})~', $u, $m)) { return ''; }
    return 'https://onelink.shein.com.mx/0/goods-p-mx?goods_id=' . ($m[1] !== '' ? $m[1] : $m[2]) . '&utm_source=meta_affiliate&support_launch=1&url_from=' . rawurlencode((string) get_option('uoep_shein_id', 'affiliate_koc_4530040755'));
}
function uoep_mapa($nuevo = null) { static $m = null; if ($nuevo !== null) { $m = $nuevo; if (count($m) > 6000) { $m = array_slice($m, -6000, null, true); } update_option('uoep_ml', $m, false); } if ($m === null) { $m = get_option('uoep_ml', array()); $m = is_array($m) ? $m : array(); } return $m; }
function uoep_idml($u) { return preg_match('~/(?:p|up)/(MLMU?\d{6,})~i', (string) $u, $m) ? strtoupper($m[1]) : (preg_match('~MLM-?(\d{6,})~i', (string) $u, $m) ? 'MLM' . $m[1] : ''); }
function uoep_corto($l) { return preg_match('~^https://meli\.la/[A-Za-z0-9]{4,20}$~', (string) $l) === 1; }
/* enlace oficial de un producto de Mercado Libre, o '' si aún no lo tenemos */
function uoep_ml($u) { if (get_option('uoep_off')) { return ''; } $k = uoep_idml($u); $m = uoep_mapa(); return $k !== '' && !empty($m[$k][0]) ? $m[$k][0] : ''; }
/* productos de Mercado Libre que hoy enseña el monitor y salen directo a la tienda */
function uoep_monitor() { $o = array(); foreach ((array) (get_option('uomon3_reb')['l']['mercado-libre'] ?? array()) as $x) { if (!empty($x['e']) && ($k = uoep_idml($x['l'])) !== '') { $o[$k] = strtok($x['l'], '?'); } } return $o; }
/* lo que alguna página pidió y aún no tiene enlace oficial */
function uoep_pide($k, $u) { static $n = 0; if ($n++ > 25) { return; } $p = get_option('uoep_pide', array()); $p = is_array($p) ? $p : array(); if (isset($p[$k]) || count($p) > 600) { return; } $p[$k] = strtok(strtok($u, '?'), '#'); update_option('uoep_pide', $p, false); }
function uoep_faltan() { $m = uoep_mapa(); $o = array(); $pd = get_option('uoep_pide', array()); foreach ((is_array($pd) ? $pd : array()) + uoep_monitor() as $k => $u) { if (empty($m[$k][0]) && (int) ($m[$k][2] ?? 0) < 3) { $o[$k] = $u; } } return $o; }
/* con 40 o más ya listos, el monitor enseña solo los que llevan enlace oficial */
function uoep_solo() { static $s = null; if ($s === null) { $m = uoep_mapa(); $n = 0; foreach (uoep_monitor() as $k => $u) { if (!empty($m[$k][0])) { $n++; } } $s = !get_option('uoep_off') && $n >= 40; } return $s; }
function uoep_limpia() { foreach (array('', 'mercado-libre') as $k) { foreach (array('desc', 'nuevas', 'populares') as $o) { delete_transient('uomon3_c_' . $k . $o); } } }
function uoep_pon($k, $l) { $m = uoep_mapa(); if ($l !== '') { $m[$k] = array($l, time(), 0); } else { $m[$k] = array('', time(), (int) ($m[$k][2] ?? 0) + 1); } uoep_mapa($m); }
/* ¿es un producto de Mercado Libre con nuestra cuenta, envuelto o no? Devuelve la dirección limpia */
function uoep_abre($u) { $u = html_entity_decode((string) $u, ENT_QUOTES); for ($i = 0; $i < 4 && preg_match('~(?:digidip\.net/visit\?(?:.*&)?url=|[?&]dl=)(.+)$~i', $u, $m); $i++) { $u = $m[1]; if (preg_match('~^https?%3A~i', $u)) { $u = rawurldecode(strtok($u, '&')); } } return $u; }
/* ofertas publicadas: guarda el enlace oficial en la oferta; si falta, lo pide */
function uoep_ofertas($solo = 0) {
    global $wpdb; if (get_option('uoep_off')) { return 0; } $n = 0; $w = $solo ? ' AND p.ID=' . (int) $solo : '';
    foreach ((array) $wpdb->get_results("SELECT m.post_id i, m.meta_value v FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id WHERE m.meta_key='rehub_offer_product_url' AND p.post_status='publish' AND m.meta_value LIKE '%mercadolibre.com.mx%'" . $w) as $r) {
        $u = uoep_abre($r->v); $k = uoep_idml($u); if ($k === '' || strpos($u, 'mercadolibre.com.mx') === false) { continue; } $l = uoep_ml($u); if ($l === '') { uoep_pide($k, $u); continue; }
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=%s WHERE post_id=%d AND meta_key IN ('rehub_offer_product_url','_uopm_product_url_orig','_uopm_product_url_aff')", $l, $r->i)); wp_cache_delete($r->i, 'post_meta'); clean_post_cache($r->i);
        if (function_exists('wpsc_delete_post_cache')) { wpsc_delete_post_cache($r->i); } $n++;
    } return $n;
}
add_action('transition_post_status', function ($n, $o, $p) { if ($n === 'publish' && $o !== 'publish' && $p->post_type === 'post') { add_action('shutdown', function () use ($p) { uoep_ofertas($p->ID); }); } }, 99, 3);
/* al armar la página: todo producto de Mercado Libre con nuestra cuenta sale con su meli.la */
function uoep_pagina($h) {
    if (strpos($h, 'mercadolibre') === false && strpos($h, 'meli.la') === false) { return $h; }
    $r = preg_replace_callback('~(href=")([^"]*(?:mercadolibre\.com|meli\.la)[^"]*)(")~i', function ($m) {
        if (strpos($m[2], 'http') !== 0 || preg_match('~facebook|twitter|pinterest|whatsapp|t\.me|wa\.me~i', substr($m[2], 0, 40))) { return $m[0]; } $u = uoep_abre($m[2]);
        if (uoep_corto($u)) { return $m[1] . esc_url($u) . $m[3]; }
        if (!preg_match('~^https://(?:www|articulo)\.mercadolibre\.com\.mx/~i', $u) || strpos($u, 'matt_tool=') === false || ($k = uoep_idml($u)) === '') { return $m[0]; }
        $l = uoep_ml($u); if ($l === '') { uoep_pide($k, $u); return $m[0]; } return $m[1] . esc_url($l) . $m[3];
    }, $h);
    return is_string($r) ? $r : $h;
}
add_action('template_redirect', function () { if (!get_option('uoep_off') && !is_feed() && !is_robots() && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') { ob_start('uoep_pagina'); } }, -9999);
/* trabajo para el Navegador de casa: cuando la cola normal está en pausa, o una de cada dos vueltas */
add_action('wp_ajax_uofc_cola', function () {
    if (!current_user_can('manage_options') || get_option('uoep_off') || get_option('uofc_off') || get_option('uo_pausa_trabajos') || !function_exists('uofc_cfg')) { return; }
    $c = uofc_cfg(); $e = uofc_est(); if ($c['modo'] === 'apagado') { return; }
    $libre = $c['modo'] === 'activo' && ((int) $e['hechos'] >= (int) $c['tope'] || (!empty($e['ult_pub']) && time() - (int) $e['ult_pub'] < 60 * (int) $c['espacio']));
    if (!$libre && time() - (int) get_option('uoep_vuelta', 0) < 9 * MINUTE_IN_SECONDS) { return; }
    $f = array_slice(uoep_faltan(), 0, 4, true); if (!$f) { return; }
    update_option('uoep_vuelta', time(), false); update_option('uofc_latido', time(), false); $it = array();
    $en = array(); foreach ($f as $k => $u) { $nu = -(int) (strpos($k, 'MLMU') === 0 ? '9' . str_pad(substr($k, 4), 13, '0', STR_PAD_LEFT) : substr($k, 3)); $en[$nu] = $k; $it[] = array('id' => $nu, 'url' => $u, 'p' => 0, 'tienda' => 'mercadolibre'); }
    update_option('uoep_env', $en, false);
    $r = array('ok' => true, 'items' => $it, 'n' => wp_create_nonce('uofc'), 'modo' => $c['modo']); if (function_exists('uofc_lista_toca')) { $r['lista'] = uofc_lista_toca(); }
    wp_send_json($r);
}, 1);
add_action('wp_ajax_uofc_resultado', function () {
    $in = json_decode((string) file_get_contents('php://input'), true); if (!is_array($in) || (int) ($in['id'] ?? 0) >= 0) { return; }
    if (!current_user_can('manage_options') || !wp_verify_nonce((string) ($in['n'] ?? ''), 'uofc')) { wp_send_json(array('ok' => false, 'motivo' => 'permiso')); }
    $l = (string) ($in['d']['aff'] ?? ''); $l = uoep_corto($l) ? $l : ''; $k = (string) (((array) get_option('uoep_env', array()))[(int) $in['id']] ?? ''); if ($k === '') { wp_send_json(array('ok' => false, 'motivo' => 'no pedido')); }
    uoep_pon($k, $l); if ($l !== '') { uoep_limpia(); uoep_ofertas(); }
    wp_send_json(array('ok' => true, 'enlace' => $l !== ''));
}, 1);
add_action('wp_ajax_uoep', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $m = uoep_mapa(); $t = uoep_monitor(); $n = 0; foreach ($t as $k => $u) { if (!empty($m[$k][0])) { $n++; } }
    wp_send_json(array('ok' => true, 'en_monitor' => count($t), 'con_oficial' => $n, 'faltan' => count(uoep_faltan()), 'guardados' => count(array_filter($m, function ($x) { return !empty($x[0]); })), 'fallidos' => array_keys(array_filter($m, function ($x) { return empty($x[0]); })), 'solo_oficial' => uoep_solo(), 'ultima_vuelta' => (int) get_option('uoep_vuelta', 0) ? wp_date('d M H:i', (int) get_option('uoep_vuelta')) : '')); });
}
