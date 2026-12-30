/**
 * UO-MONITOR5 v1.3 (28 dic 2026) · Toda oferta publicada entra al monitor y su precio se mantiene al día
 * Sergio: «que las ofertas que publicamos automáticamente y las del formulario se añadan al monitor, que se siga el historial
 * de todo lo que publicamos y que los precios se actualicen si cambian».
 * - Alta: cada entrada publicada recibe su clave de producto (_uom5_k) y queda en uopm_tracked_asins (discovered_via 'oferta'). 'no' = no se puede seguir.
 * - Sin cron nuevo: trabaja detrás del revisor de precios de siempre (uopm_check_prices_event, cada 15 min).
 * - Precio: si la lectura de hoy difiere de la ficha, se cambia. Los saltos grandes y las ofertas de menos de un día piden dos lecturas iguales.
 *   Con cupón: el precio publicado se respeta 30 días. El valor original queda en _uom5_orig (op=revierte&p=ID lo devuelve).
 * - Precio tachado: solo el de lista que da la tienda, o el publicado si la oferta tiene menos de 30 días; si no, se quita.
 * - Lo no disponible se marca (_uom5_ag) y se dice en la ficha; no se borra ni se vence.
 * - Estos productos no mandan avisos al canal; las alertas personales sí.
 * Apagar: uom5_off=1 (todo), uom5_precio_off=1 (no cambiar fichas), uom5_nota_off=1 (sin la línea de fecha).
 * Ops: admin-ajax.php?action=uom5&op=estado|altas|precios|revierte
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uom5_on')) {
function uom5_on() { return !get_option('uom5_off') && class_exists('UOPM_DB') && function_exists('uohist_clave') && function_exists('uoprecio_num'); }
function uom5_t() { return $GLOBALS['wpdb']->prefix . 'uopm_tracked_asins'; }

/* quita las envolturas de afiliado (digidip, soicos, awin, nuestro redirector) hasta llegar a la tienda */
function uom5_pela($u) {
    $u = html_entity_decode((string) $u, ENT_QUOTES, 'UTF-8');
    for ($i = 0; $i < 4; $i++) { $h = strtolower((string) wp_parse_url($u, PHP_URL_HOST)); if (!preg_match('~digidip|soicos|awin1|ultraofertas\.mx$|admitad|alitems|sjv\.io|pxf\.io|5nfc|f9tmep~', $h)) { break; }
        parse_str((string) wp_parse_url($u, PHP_URL_QUERY), $q); $x = ''; foreach (array('url', 'dl', 'ued', 'p', 'ulp', 'u', 'murl') as $k) { if (!empty($q[$k]) && is_string($q[$k]) && preg_match('~^https?://~i', $q[$k])) { $x = $q[$k]; break; } }
        if ($x === '') { break; } $u = $x; }
    return $u;
}
/* array(clave, url de la tienda) o array('', motivo) */
function uom5_clave($id) {
    global $wpdb; $us = array(); foreach (array('_uopm_product_url_orig', 'rehub_offer_product_url') as $k) { $v = (string) get_post_meta($id, $k, true); if ($v !== '') { $us[] = $v; } }
    $de = (int) get_post_meta($id, '_uopm_ext_deal_id', true); if ($de) { $d = $wpdb->get_row($wpdb->prepare("SELECT url, final_url FROM {$wpdb->prefix}uopm_ext_deals WHERE id=%d", $de)); if ($d) { $us[] = $d->final_url; $us[] = $d->url; } }
    $mot = 'sin enlace de producto';
    foreach ($us as $u) { $u = uom5_pela($u); $h = strtolower((string) wp_parse_url($u, PHP_URL_HOST)); if ($h === '' || strpos($h, 'ultraofertas.mx') !== false) { continue; }
        if (preg_match('~(^|\.)amazon\.com\.mx$~', $h)) { if (preg_match('~/(?:dp|gp/product|gp/aw/d)/([A-Z0-9]{10})~i', urldecode($u), $m)) { return array(strtoupper($m[1]), 'https://www.amazon.com.mx/dp/' . strtoupper($m[1])); } continue; }
        if (preg_match('~(^|\.)amazon\.~', $h)) { $mot = 'Amazon de otro país'; continue; }
        if (preg_match('~(^|\.)aliexpress\.~', $h)) { if (preg_match('~/item/(?:[^/]*/)?(\d{8,})~', $u, $m)) { return array('ali_' . $m[1], 'https://es.aliexpress.com/item/' . $m[1] . '.html'); } $mot = 'enlace corto de AliExpress'; continue; }
        if (preg_match('~(^|\.)(meli\.la|temu\.to|amzn\.to|a\.co|tidd\.ly|starlink\.com|ebay\.com|telcel\.com)$~', $h)) { $mot = 'enlace corto o servicio: ' . $h; continue; }
        list($k) = uohist_clave($u); if ($k !== '') { return array($k, preg_replace('~[?#].*$~', '', $u)); } }
    if (strpos($mot, 'meli.la') !== false && ($k = uom5_foto_ml($id)) !== '') { return array($k, 'https://www.mercadolibre.com.mx/p/' . substr($k, 3)); }
    return array('', $mot);
}
/* publicación con enlace corto de Mercado Libre: si su foto es la misma de un producto que ya seguimos, es ese */
function uom5_foto_ml($id) {
    global $wpdb; foreach (array_merge(array(get_post_thumbnail_id($id)), explode(',', (string) get_post_meta($id, 'rh_post_image_gallery', true))) as $a) {
        if ((int) $a && preg_match('~(\d{5,7}-ML[A-Z]\d{8,})~', (string) get_post_meta((int) $a, '_wp_attached_file', true), $m)) { $k = $wpdb->get_col($wpdb->prepare("SELECT asin FROM " . uom5_t() . " WHERE asin LIKE 'ml\\_%%' AND thumbnail_url LIKE %s LIMIT 2", '%' . $wpdb->esc_like($m[1]) . '%')); if (count($k) === 1) { return $k[0]; } } }
    return '';
}
function uom5_alta($id) {
    global $wpdb; $t = uom5_t(); list($k, $u) = uom5_clave($id); if ($k === '') { update_post_meta($id, '_uom5_k', 'no'); update_post_meta($id, '_uom5_no', $u); return 'no'; }
    $r = $wpdb->get_row($wpdb->prepare("SELECT id, post_id, active FROM $t WHERE asin=%s LIMIT 1", $k)); $res = 'ya';
    if ($r) { $c = array(); if ((int) $r->post_id < $id || get_post_status((int) $r->post_id) !== 'publish') { $c['post_id'] = $id; } if (!(int) $r->active) { $c['active'] = 1; } if ($c) { $wpdb->update($t, $c, array('id' => $r->id)); } }
    else { $po = get_post($id); $ah = current_time('mysql'); $ama = (bool) preg_match('/^[A-Z0-9]{10}$/', $k); $ali = strpos($k, 'ali_') === 0; $p = uoprecio_num(get_post_meta($id, 'rehub_offer_product_price', true)); $cup = trim((string) get_post_meta($id, 'rehub_offer_product_coupon', true)) !== ''; $img = (string) get_the_post_thumbnail_url($id, 'medium'); $ti = mb_substr(html_entity_decode(wp_strip_all_tags($po->post_title), ENT_QUOTES, 'UTF-8'), 0, 250);
        $f = array('asin' => $k, 'post_id' => $id, 'title' => $ti, 'active' => 1, 'created_at' => $ah, 'thumbnail_url' => mb_substr($img, 0, 500), 'source_url' => mb_substr($u, 0, 590), 'discovered_via' => 'oferta', 'last_currency' => 'MXN');
        /* las más nuevas se leen primero: la fecha ficticia baja con el número de entrada; sin precio hasta que la tienda lo dé */
        if ($ama || $ali) { $f += array('marketplace' => $ama ? 'com.mx' : 'AliExpress', 'store' => $ama ? 'amazon' : 'aliexpress', 'store_product_id' => $ama ? $k : substr($k, 4), 'last_checked_at' => gmdate('Y-m-d H:i:s', 1609459200 - $id * 60)); }
        else { list(, $n, $pid) = uohist_clave($u); $f += array('marketplace' => 'casa', 'store' => mb_substr($n, 0, 20), 'store_product_id' => mb_substr((string) $pid, 0, 60), 'last_checked_at' => $po->post_date, 'last_in_stock' => 1); if ($p > 0 && !$cup) { $f += array('last_price' => $p, 'first_price' => $p, 'first_price_at' => $po->post_date); } }
        if (!$wpdb->insert($t, $f)) { update_option('uom5_err', $wpdb->last_error . ' ' . $k, false); return 'error'; }
        if (isset($f['last_price'])) { $wpdb->insert($wpdb->prefix . 'uopm_price_log', array('asin' => $k, 'store' => $f['store'], 'price' => $p, 'currency' => 'MXN', 'in_stock' => 1, 'checked_at' => $po->post_date)); }
        $res = 'nueva'; }
    update_post_meta($id, '_uom5_k', $k); delete_post_meta($id, '_uom5_no'); return $res;
}
function uom5_altas($n = 60, $seg = 12) {
    global $wpdb; $t0 = microtime(true); $o = array('nueva' => 0, 'ya' => 0, 'no' => 0, 'error' => 0);
    foreach ((array) $wpdb->get_col($wpdb->prepare("SELECT p.ID FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} m ON m.post_id=p.ID AND m.meta_key='_uom5_k' LEFT JOIN {$wpdb->postmeta} e ON e.post_id=p.ID AND e.meta_key='re_post_expired' AND e.meta_value='1' WHERE p.post_type='post' AND p.post_status='publish' AND p.post_date<DATE_SUB(%s, INTERVAL 3 MINUTE) AND m.meta_id IS NULL AND e.meta_id IS NULL ORDER BY p.ID DESC LIMIT %d", current_time('mysql'), $n)) as $id) { if (microtime(true) - $t0 > $seg) { break; } $o[uom5_alta((int) $id)]++; }
    return $o;
}
/* si cambian el enlace de la oferta, se vuelve a buscar su producto */
add_action('updated_post_meta', function ($m, $id, $k) { if ($k === 'rehub_offer_product_url' && get_post_type($id) === 'post' && uom5_on()) { delete_post_meta($id, '_uom5_k'); } }, 50, 3);

/* ---------- precios ---------- */
function uom5_peso($v) { $v = round((float) $v, 2); return '$' . rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.'); }
function uom5_confirma($r) { global $wpdb; /* otra lectura parecida, al menos 50 minutos antes de la última */
    $x = $wpdb->get_var($wpdb->prepare("SELECT price FROM {$wpdb->prefix}uopm_price_log WHERE asin=%s AND checked_at<=DATE_SUB(%s, INTERVAL 50 MINUTE) AND checked_at>DATE_SUB(%s, INTERVAL 4 DAY) ORDER BY checked_at DESC LIMIT 1", $r->k, $r->c, $r->c)); return $x !== null && abs((float) $x - $r->p) <= 0.03 * $r->p; }
function uom5_pon($id, $p, $old) {
    $a = (string) get_post_meta($id, 'rehub_offer_product_price', true); $b = (string) get_post_meta($id, 'rehub_offer_product_price_old', true);
    if (get_post_meta($id, '_uom5_orig', true) === '') { update_post_meta($id, '_uom5_orig', wp_json_encode(array('p' => $a, 'o' => $b, 't' => current_time('mysql')))); }
    update_post_meta($id, 'rehub_offer_product_price', uom5_peso($p)); update_post_meta($id, 'rehub_main_product_price', number_format($p, 2, '.', '')); update_post_meta($id, 'rehub_offer_product_price_old', $old > 0 ? uom5_peso($old) : '');
    update_post_meta($id, '_uom5_t', current_time('mysql')); clean_post_cache($id); if (function_exists('wpsc_delete_post_cache')) { @wpsc_delete_post_cache($id); }
}
function uom5_precios($n = 250, $seg = 20) {
    global $wpdb; $t0 = microtime(true); $ah = current_time('mysql'); $o = array('miradas' => 0, 'cambios' => 0, 'suben' => 0, 'bajan' => 0, 'por_confirmar' => 0, 'cupon' => 0, 'raras' => 0, 'agotadas' => 0);
    $pm = $wpdb->postmeta; $fa = function_exists('uo_amz_fallos') ? uo_amz_fallos() : array();
    $rs = (array) $wpdb->get_results("SELECT p.ID, p.post_date d, k.meta_value k, t.last_price p, t.last_checked_at c, t.last_in_stock st, t.api_list_price li, t.active act, s.meta_value s, o.meta_value o, u.meta_value cu, g.meta_value ag FROM {$wpdb->posts} p JOIN $pm k ON k.post_id=p.ID AND k.meta_key='_uom5_k' AND k.meta_value<>'no' JOIN " . uom5_t() . " t ON t.asin=k.meta_value LEFT JOIN $pm s ON s.post_id=p.ID AND s.meta_key='rehub_offer_product_price' LEFT JOIN $pm o ON o.post_id=p.ID AND o.meta_key='rehub_offer_product_price_old' LEFT JOIN $pm u ON u.post_id=p.ID AND u.meta_key='rehub_offer_product_coupon' LEFT JOIN $pm g ON g.post_id=p.ID AND g.meta_key='_uom5_ag' WHERE p.post_type='post' AND p.post_status='publish' ORDER BY p.ID DESC");
    $ya = array(); $hoy = strtotime($ah); $sl = uom5_sinleer();
    foreach ($rs as $r) { if (isset($ya[$r->ID])) { continue; } $ya[$r->ID] = 1; if ($o['cambios'] >= $n || microtime(true) - $t0 > $seg) { $o['corte'] = 1; break; } $o['miradas']++; $r->p = (float) $r->p; $fres = $hoy - strtotime((string) $r->c) < 30 * HOUR_IN_SECONDS;
        /* disponible o no: sin existencias, Amazon no la devolvió 3 veces, o se dio de baja. Que la PC no sepa leer una página no quiere decir que esté agotada (uom5_sin) */
        $no = ($fres && (int) $r->st === 0 && $r->p > 0) || (!$fres && isset($fa[$r->k]) && $fa[$r->k][0] >= 3) || (!(int) $r->act && !isset($sl[$r->k])); if ($no) { $o['agotadas']++; }
        if ($no !== ((string) $r->ag === '1')) { $no ? update_post_meta($r->ID, '_uom5_ag', '1') : delete_post_meta($r->ID, '_uom5_ag'); if (function_exists('wpsc_delete_post_cache')) { @wpsc_delete_post_cache($r->ID); } }
        if ($no || !$fres || $r->p <= 0 || get_option('uom5_precio_off')) { continue; }
        if (strpos((string) $r->k, 'ml_') === 0 && function_exists('uohist_cupon') && uohist_cupon('https://www.mercadolibre.com.mx/', $r->p)) { $o['raras']++; continue; } /* 30 dic: importe de un cupón leído como precio (706) */
        $s = uoprecio_num($r->s); if ($s <= 0 || abs($r->p - $s) < max(1, 0.005 * $s)) { continue; } $edad = $hoy - strtotime($r->d);
        if (trim((string) $r->cu) !== '' && $edad < 30 * DAY_IN_SECONDS) { $o['cupon']++; continue; }
        $x = $r->p / $s; if ($x > 6 || $x < 0.12) { $o['raras']++; continue; }
        if (($x < 0.6 || $x > 1.7 || $edad < DAY_IN_SECONDS) && !uom5_confirma($r)) { $o['por_confirmar']++; continue; }
        $li = (float) $r->li; $ov = uoprecio_num($r->o); $old = $li > 1.03 * $r->p && $li < 5 * $r->p ? $li : ($edad < 30 * DAY_IN_SECONDS && $ov > 1.03 * $r->p ? $ov : 0);
        uom5_pon((int) $r->ID, $r->p, $old); $o['cambios']++; $x > 1 ? $o['suben']++ : $o['bajan']++; }
    $o['ms'] = (int) round(1000 * (microtime(true) - $t0)); return $o;
}
function uom5_vuelta() {
    if (!uom5_on() || get_option('uo_pausa_trabajos') || get_transient('uom5_lock')) { return; } if (function_exists('sys_getloadavg') && sys_getloadavg()[0] > (float) get_option('uo_carga_max', 8)) { return; } set_transient('uom5_lock', 1, 300);
    try { if (function_exists('uomon4_elektra')) { global $wpdb; $u = (string) $wpdb->get_var("SELECT source_url FROM " . uom5_t() . " WHERE discovered_via='oferta' AND active=1 AND store='Elektra' AND last_checked_at<DATE_SUB('" . current_time('mysql') . "', INTERVAL 12 HOUR) ORDER BY RAND() LIMIT 1"); if ($u !== '') { uomon4_elektra($u); } } /* catálogo público de Elektra: una por vuelta */
        $r = array('altas' => uom5_altas(), 'precios' => uom5_precios(), 'cuando' => current_time('mysql')); update_option('uom5_ult', $r, false); $d = current_time('Y-m-d'); $s = get_option('uom5_dias', array()); $s = is_array($s) ? $s : array(); foreach (array('cambios', 'suben', 'bajan') as $k) { $s[$d][$k] = ($s[$d][$k] ?? 0) + $r['precios'][$k]; } update_option('uom5_dias', array_slice($s, -60, null, true), false); }
    catch (Throwable $e) { update_option('uom5_err', $e->getMessage(), false); } delete_transient('uom5_lock');
}
add_action('uopm_check_prices_event', 'uom5_vuelta', 10050);

/* el portero de alertas (223) deja fuera del canal a lo que entró por aquí; los avisos personales siguen */
add_action('uopm_price_drop_detected', function ($d) { global $wpdb; $d = (array) $d; $GLOBALS['uom5_calla'] = uom5_on() && !empty($d['asin']) && $wpdb->get_var($wpdb->prepare("SELECT discovered_via FROM " . uom5_t() . " WHERE asin=%s LIMIT 1", $d['asin'])) === 'oferta'; }, 0);
add_action('uopm_price_drop_detected', function () { $GLOBALS['uom5_calla'] = false; }, 1000);
add_filter('option_uopm_alertas', function ($v) { if (!empty($GLOBALS['uom5_calla']) && is_array($v)) { $v['umbral'] = 101; $v['activo'] = 1; } return $v; });

/* ---------- PC de casa: una ficha publicada por vuelta (lo usa el 854) ---------- */
function uom5_pc() { global $wpdb; if (!uom5_on() || get_option('uom5_pc_off')) { return array(); } return (array) $wpdb->get_results("SELECT t.asin k, t.source_url u FROM " . uom5_t() . " t WHERE t.marketplace='casa' AND t.discovered_via='oferta' AND t.active=1 AND t.post_id>0 AND t.asin NOT LIKE 'ml\\_%' AND t.source_url NOT REGEXP 'shein|temu|elektra|mercadolibre' AND t.last_checked_at<DATE_SUB('" . current_time('mysql') . "', INTERVAL 20 HOUR) ORDER BY t.post_id DESC LIMIT 60"); }
/* páginas que la PC no pudo leer 3 veces: se dejan en paz 7 días y luego se reintentan */
function uom5_sinleer() { global $wpdb; $l = get_option('uom5_sin', array()); $l = is_array($l) ? $l : array(); $c = 0; foreach ($l as $k => $t) { if (time() - (int) $t > 7 * DAY_IN_SECONDS) { $wpdb->update(uom5_t(), array('active' => 1), array('asin' => $k, 'discovered_via' => 'oferta')); unset($l[$k]); $c = 1; } } if ($c) { update_option('uom5_sin', $l, false); } return $l; }
function uom5_pc_falla($k) { global $wpdb; $r = $wpdb->get_row($wpdb->prepare("SELECT id FROM " . uom5_t() . " WHERE asin=%s AND discovered_via='oferta' AND marketplace='casa' LIMIT 1", $k)); if (!$r) { return false; } $f = get_option('uom5_pcf', array()); $f = is_array($f) ? $f : array(); $f[$k] = ($f[$k] ?? 0) + 1; if ($f[$k] >= 3) { $wpdb->update(uom5_t(), array('active' => 0), array('id' => $r->id)); unset($f[$k]); $l = uom5_sinleer(); $l[$k] = time(); update_option('uom5_sin', $l, false); } update_option('uom5_pcf', $f, false); return true; }

/* ---------- ficha: cuándo se vio el precio ---------- */
function uom5_nota($id) {
    global $wpdb; $po = get_post($id); if (!$po || get_post_meta($id, 're_post_expired', true) === '1') { return array('', false); } $k = (string) get_post_meta($id, '_uom5_k', true); $s = uoprecio_num(get_post_meta($id, 'rehub_offer_product_price', true)); if ($s <= 0) { return array('', false); }
    $ag = get_post_meta($id, '_uom5_ag', true) === '1'; $r = $k !== '' && $k !== 'no' ? $wpdb->get_row($wpdb->prepare("SELECT last_price p, last_checked_at c, marketplace m FROM " . uom5_t() . " WHERE asin=%s LIMIT 1", $k)) : null; $f = function ($d) { return date_i18n('j \d\e F', strtotime($d)); }; $cup = trim((string) get_post_meta($id, 'rehub_offer_product_coupon', true)) !== '';
    if ($ag) { $t = 'La tienda no la muestra disponible por ahora. El precio es el último que vimos.'; }
    elseif ($r && $r->p > 0 && abs($r->p - $s) < max(1, 0.005 * $s) && strtotime($r->c) > strtotime('2023-01-01')) { $t = 'Precio visto el ' . $f($r->c) . ' a las ' . date_i18n('G:i', strtotime($r->c)) . '. Puede cambiar.'; }
    elseif ($cup) { $t = 'Precio con el cupón o la promoción, visto el ' . $f($po->post_date) . '.' . ($r && $r->p > $s && time() + 3600 * (float) get_option('gmt_offset') - strtotime($r->c . ' UTC') < 30 * HOUR_IN_SECONDS ? ' Sin él, hoy está en ' . '$' . number_format((float) $r->p, fmod((float) $r->p, 1) ? 2 : 0) . '.' : ''); }
    else { $t = 'Precio visto al publicar, el ' . $f($po->post_date) . '. Puede haber cambiado.'; }
    $l = $k !== '' && $k !== 'no' ? home_url('/ofertas/?ver=alertas&pr=' . rawurlencode($k)) : ''; $ama = (bool) preg_match('/^[A-Z0-9]{10}$/', $k);
    return array('<div class="uom5n" style="font-size:14px;line-height:1.45;color:#55586a;margin:4px 0 10px">' . esc_html($t) . ($l && !$ag ? ' <a rel="nofollow" href="' . esc_url($l) . '" style="color:#1f4fd8;text-decoration:underline">' . ($ama ? 'Avísame si baja' : 'Ver historial o crear una alerta') . '</a>' : '') . '</div>', $ag);
}
add_action('template_redirect', function () {
    if (!is_singular('post') || !uom5_on() || get_option('uom5_nota_off')) { return; } try { list($n, $ag) = uom5_nota((int) get_queried_object_id()); } catch (Throwable $e) { return; } if ($n === '') { return; }
    ob_start(function ($b) use ($n, $ag) { if ( ($i = strpos($b, '<div class="uo-avail">')) !== false) { $b = substr_replace($b, $n, $i, 0); if ($ag) { $b = preg_replace('~("price":"[\d.]+","priceCurrency":"MXN","availability":"https:\\\\?/\\\\?/schema\.org\\\\?/)InStock~', '$1OutOfStock', $b) ?: $b; } } return $b; });
}, 2);

add_action('wp_ajax_uom5', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $op = sanitize_key($_GET['op'] ?? 'estado'); global $wpdb;
    if ($op === 'altas') { wp_send_json(uom5_altas(200, 20)); } if ($op === 'precios') { wp_send_json(uom5_precios()); }
    if ($op === 'revierte') { $id = (int) ($_GET['p'] ?? 0); $j = json_decode((string) get_post_meta($id, '_uom5_orig', true), true); if (!$j) { wp_send_json(array('ok' => false)); } update_post_meta($id, 'rehub_offer_product_price', $j['p']); update_post_meta($id, 'rehub_main_product_price', number_format(uoprecio_num($j['p']), 2, '.', '')); update_post_meta($id, 'rehub_offer_product_price_old', $j['o']); delete_post_meta($id, '_uom5_orig'); clean_post_cache($id); wp_send_json(array('ok' => true)); }
    wp_send_json(array('ok' => true, 'on' => uom5_on(), 'ult' => get_option('uom5_ult'), 'dias' => get_option('uom5_dias'), 'err' => get_option('uom5_err'), 'pc_fallos' => get_option('uom5_pcf'), 'sin_leer' => count(uom5_sinleer()), 'seguidas' => $wpdb->get_results("SELECT IF(m.meta_value='no','no',IF(t.marketplace='casa',t.store,t.marketplace)) t, COUNT(*) ofertas, COUNT(DISTINCT m.meta_value) productos, SUM(t.last_checked_at>DATE_SUB('" . current_time('mysql') . "', INTERVAL 24 HOUR)) leidas24 FROM {$wpdb->postmeta} m LEFT JOIN " . uom5_t() . " t ON t.asin=m.meta_value WHERE m.meta_key='_uom5_k' GROUP BY 1 ORDER BY 2 DESC"), 'motivos' => $wpdb->get_results("SELECT meta_value m, COUNT(*) n FROM {$wpdb->postmeta} WHERE meta_key='_uom5_no' GROUP BY 1 ORDER BY 2 DESC LIMIT 20")));
});
}
