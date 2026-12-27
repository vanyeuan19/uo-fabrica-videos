/**
 * UO-CASHBACK · Acreditar todas las redes v1.1 (27 dic 2026)
 *
 * 1) Al salir por ?uorec_ir= con sesion iniciada, el identificador del comprador (cbtrkr-ID) viaja en
 *    Awin (clickref), Impact (subId1) y AliExpress (dp). El del publicador se queda en clickref2 / subId2.
 *    Sin sesion no cambia nada. Admitad (subid/subid1) y Soicos (trackerID) ya lo llevan.
 * 2) Lee las ventas de Admitad, Awin, Impact y AliExpress y las guarda donde ya se guardan las de Soicos
 *    (CPT uorec_conv), con la misma regla: comision en pesos x soicos_share % x puntos_por_peso.
 * 3) Desengancha el puente de Cashback Tracker con myCRED: abona en monederos aparte (cbtrkr_approved_usd...)
 *    al 40 % y en la moneda de la red, que no son los puntos que se canjean (cashback_mxn).
 *
 * Opciones: uoacred_off=1 apaga todo · uoacred_auto=1 abona solo cuando la red aprueba (por defecto NO: avisa y espera)
 *           uoacred_tc = array('USD'=>18.5,'EUR'=>..) cambio a pesos; sin cambio conocido se guarda en 0 puntos «por revisar»
 */
if (!defined('ABSPATH')) { exit; }

function uoacred_off() { return (int) get_option('uoacred_off', 0) === 1; }

/* ---------- 1. identificador del comprador ---------- */
function uoacred_marca($location, $uid) {
    if ($uid <= 0 || !is_string($location) || $location === '') { return $location; }
    $h = strtolower((string) parse_url($location, PHP_URL_HOST)); $q = array();
    parse_str((string) parse_url($location, PHP_URL_QUERY), $q); $yo = 'cbtrkr-' . $uid;
    if (preg_match('/(^|\.)(awin1|zenaps)\.com$/', $h)) { $p = 'clickref'; $s = 'clickref2'; }
    elseif (preg_match('/(^|\.)(sjv\.io|pxf\.io|5nfc\.net|f9tmep\.net)$/', $h) || (preg_match('#^/c/\d+/\d+/\d+#', (string) parse_url($location, PHP_URL_PATH)))) { $p = 'subId1'; $s = 'subId2'; }
    elseif ($h === 's.click.aliexpress.com') { $p = 'dp'; $s = ''; }
    else { return $location; }
    if ($s !== '' && empty($q[$s]) && !empty($q[$p]) && strpos((string) $q[$p], 'cbtrkr-') !== 0) { $location = add_query_arg($s, rawurlencode($q[$p]), $location); }
    return add_query_arg($p, $yo, $location);
}
/* 27-dic-2026: Shein y Vevor salen por Admitad (ahi el cashback esta permitido; en Soicos no aparece). El conector solo
 * reconoce mx.shein.com y vevor.com, asi que aqui se arma la salida y se conserva el producto. */
add_action('template_redirect', function () {
    $r = array(4296 => array('shein.com.mx', 'https://mx.shein.com/'), 4887 => array('vevor.mx', 'https://www.vevor.com/'));
    $sid = (int) ($_GET['uorec_ir'] ?? 0); if (uoacred_off() || !isset($r[$sid]) || !is_user_logged_in() || get_post_meta($sid, '_uorec_admitad', true) !== '1' || !class_exists('UORec_Soicos')) { return; }
    list($dm, $base) = $r[$sid]; $dl = isset($_GET['dl']) ? esc_url_raw(wp_unslash($_GET['dl'])) : ''; $h = strtolower((string) wp_parse_url($dl, PHP_URL_HOST)); $q = (string) wp_parse_url($dl, PHP_URL_QUERY);
    $bh = preg_replace('/^(www|mx)\./', '', (string) wp_parse_url($base, PHP_URL_HOST)); $es = function ($d) use ($h) { return $h === $d || substr($h, -strlen('.' . $d)) === '.' . $d; };
    $cam = $es($dm) || $es($bh) ? ltrim((string) wp_parse_url($dl, PHP_URL_PATH), '/') . ($q !== '' ? '?' . $q : '') : '';
    $fin = $sid === 4887 ? ($es($bh) ? 'https://www.vevor.com/' : 'https://www.vevor.mx/') . $cam : $base . $cam;
    $e = (string) UORec_Soicos::construir_enlace($sid, $base, get_current_user_id()); if (strpos($e, 'ulp=') === false) { return; }
    wp_redirect(preg_replace_callback('/ulp=[^&]*/', function () use ($fin) { return 'ulp=' . rawurlencode($fin); }, $e, 1), 302); exit;
}, 5);
/* Impact: hoy el redirector no lo usa (el 327 solo actua al publicar), por eso Palace Resorts sale pelado. */
add_filter('wp_redirect', function ($l) {
    if (uoacred_off() || empty($_GET['uorec_ir']) || !function_exists('uoim_deeplink') || !function_exists('uoim_programa')) { return $l; }
    if (function_exists('uoaw_ya_afiliado') && uoaw_ya_afiliado($l)) { return $l; }
    /* con sesion y sin enlace de Soicos ni Admitad, el plugin regresa a la ficha: se usa la portada de la tienda */
    $sid = (int) $_GET['uorec_ir']; if (is_user_logged_in() && get_post_type($sid) === 'cbtrkr_shop' && untrailingslashit((string) strtok($l, '?')) === untrailingslashit((string) get_permalink($sid))) { $dm = preg_replace('/[^a-z0-9.\-]/i', '', (string) get_post_meta($sid, '_cbtrkr_shop_domain', true)); if ($dm !== '') { $w = 'https://www.' . preg_replace('/^www\./i', '', $dm) . '/'; if (uoim_programa($w)) { $l = $w; } } }
    if (!uoim_programa($l)) { return $l; }
    $d = (string) uoim_deeplink($l, ''); return $d !== '' ? $d : $l;
}, 6);
/* 7: detras de Awin (2), subID (3) y AliExpress (4 y 5); delante del contador de clics (9). */
add_filter('wp_redirect', function ($l) {
    if (uoacred_off() || empty($_GET['uorec_ir'])) { return $l; }
    return uoacred_marca($l, (int) get_current_user_id());
}, 7);

/* ---------- 2. ventas ---------- */
function uoacred_usuario($sub) { return preg_match('/^cbtrkr-(\d+)$/', trim((string) $sub), $m) && get_userdata((int) $m[1]) ? (int) $m[1] : 0; }
function uoacred_tc($mon) {
    $mon = strtoupper((string) $mon); if ($mon === 'MXN') { return 1.0; }
    $t = (array) get_option('uoacred_tc', array()); if (!empty($t[$mon])) { return (float) $t[$mon]; }
    return $mon === 'USD' ? (float) UORec_Soicos::opt('soicos_tc') : 0.0;
}
/** $v: red,id,tienda,sub,comision,monto,moneda,estado(pendiente|aprobada|rechazada),pedido */
function uoacred_guarda($v, $simula = false) {
    $uid = uoacred_usuario($v['sub']); if (!$uid) { return 'sin comprador'; }
    $tid = strtolower($v['red']) . '-' . $v['id']; $tc = uoacred_tc($v['moneda']);
    $pts = round((float) $v['comision'] * $tc * ((float) UORec_Soicos::opt('soicos_share') / 100) * (float) uorec_get_option('puntos_por_peso'), 2);
    if ($simula) { return "simulada $tid $pts puntos {$v['estado']}"; }
    $x = get_posts(array('post_type' => UORec_Soicos::CPT, 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_uorec_tid', 'meta_value' => $tid));
    if ($x) { $id = (int) $x[0]; }
    else {
        $u = get_userdata($uid);
        $id = wp_insert_post(array('post_type' => UORec_Soicos::CPT, 'post_status' => 'publish', 'post_title' => $v['tienda'] . ' — ' . $u->user_login . ' — ' . $v['red'] . ' ' . $v['comision'] . ' ' . $v['moneda']));
        if (!$id || is_wp_error($id)) { return 'error'; }
        foreach (array('_uorec_tid' => $tid, '_uorec_user_id' => $uid, '_uorec_tienda' => $v['tienda'], '_uorec_pedido' => $v['pedido'], '_uorec_estado' => 'pendiente', '_uorec_red' => $v['red']) as $k => $q) { update_post_meta($id, $k, $q); }
    }
    if (get_post_meta($id, '_uorec_acreditado', true)) {
        if ($v['estado'] === 'rechazada') { UORec_Soicos::revertir_conversion($id); return 'revertida'; }
        return 'ya abonada';
    }
    update_post_meta($id, '_uorec_puntos', $pts); update_post_meta($id, '_uorec_comision', $v['comision'] . ' ' . $v['moneda']);
    /* pantallas del plugin leen estos dos en USD */
    $usd = (float) UORec_Soicos::opt('soicos_tc'); if ($tc > 0 && $usd > 0) { update_post_meta($id, '_uorec_comision_usd', round($v['comision'] * $tc / $usd, 2)); update_post_meta($id, '_uorec_monto_usd', round($v['monto'] * $tc / $usd, 2)); }
    if ($pts <= 0) { update_post_meta($id, '_uorec_red_estado', 'por revisar: sin cambio o sin comision'); return 'por revisar'; }
    update_post_meta($id, '_uorec_red_estado', $v['estado']);
    if ($v['estado'] === 'rechazada') { update_post_meta($id, '_uorec_estado', 'rechazada'); return 'rechazada'; }
    if ($v['estado'] === 'aprobada' && (int) get_option('uoacred_auto', 0) === 1) { return UORec_Soicos::aprobar_conversion($id) ? 'abonada' : 'no se pudo abonar'; }
    return $x ? 'al dia' : 'nueva';
}
function uoacred_pide($url, $cab) {
    $r = wp_remote_get($url, array('timeout' => 30, 'headers' => $cab + array('Accept' => 'application/json')));
    if (is_wp_error($r)) { return array(0, null, $r->get_error_message()); }
    return array((int) wp_remote_retrieve_response_code($r), json_decode((string) wp_remote_retrieve_body($r), true), '');
}
function uoacred_lee_admitad() {
    $a = (array) get_option('uopm_affiliate'); $t = function_exists('uopm_admitad_token') ? uopm_admitad_token('statistics') : ''; if (!$t) { return array(0, array()); }
    $o = 0; $v = array(); do {
        list($c, $j) = uoacred_pide('https://api.admitad.com/statistics/actions/?limit=500&offset=' . $o . '&date_start=' . wp_date('d.m.Y', time() - 120 * DAY_IN_SECONDS) . '&website=' . rawurlencode($a['admitad_website'] ?? ''), array('Authorization' => 'Bearer ' . $t));
        if ($c !== 200) { return array($c, $v); }
        foreach ((array) ($j['results'] ?? array()) as $x) { $s = (string) ($x['status'] ?? ''); $v[] = array('red' => 'Admitad', 'id' => $x['id'] ?? $x['action_id'] ?? '', 'tienda' => trim(preg_replace('/ (WW|MX|Many GEOs?)$/i', '', (string) ($x['advcampaign_name'] ?? 'Admitad'))), 'sub' => $x['subid1'] ?? ($x['subid'] ?? ''), 'comision' => (float) ($x['payment'] ?? 0), 'monto' => (float) ($x['cart'] ?? 0), 'moneda' => $x['currency'] ?? 'USD', 'pedido' => (string) ($x['order_id'] ?? ''), 'estado' => $s === 'approved' ? 'aprobada' : ($s === 'declined' ? 'rechazada' : 'pendiente')); }
        $o += 500; } while ($o < (int) ($j['_meta']['count'] ?? 0) && $o < 5000);
    return array(200, $v);
}
function uoacred_lee_awin() {
    $k = function_exists('uoaw_cfg') ? uoaw_cfg() : array('pid' => '', 'tok' => ''); if ($k['tok'] === '') { return array(0, array()); } $v = array();
    $nom = array(); foreach ((array) get_option('uo_awin_mapa', array()) as $f) { $nom[(int) $f['mid']] = trim(preg_replace('/ MXN?$/', '', $f['nom'])); }
    for ($i = 0; $i < 4; $i++) { /* maximo 31 dias por consulta */
        $b = time() - $i * 30 * DAY_IN_SECONDS;
        list($c, $j) = uoacred_pide('https://api.awin.com/publishers/' . rawurlencode($k['pid']) . '/transactions/?timezone=UTC&startDate=' . rawurlencode(gmdate('Y-m-d\TH:i:s', $b - 30 * DAY_IN_SECONDS)) . '&endDate=' . rawurlencode(gmdate('Y-m-d\TH:i:s', $b)), array('Authorization' => 'Bearer ' . $k['tok']));
        if ($c !== 200 || !is_array($j)) { return array($c, $v); }
        foreach ($j as $x) { $s = (string) ($x['commissionStatus'] ?? ''); $v[] = array('red' => 'Awin', 'id' => $x['id'] ?? '', 'tienda' => $nom[(int) ($x['advertiserId'] ?? 0)] ?? 'Awin', 'sub' => $x['clickRefs']['clickRef'] ?? '', 'comision' => (float) ($x['commissionAmount']['amount'] ?? 0), 'monto' => (float) ($x['saleAmount']['amount'] ?? 0), 'moneda' => $x['commissionAmount']['currency'] ?? 'USD', 'pedido' => (string) ($x['orderRef'] ?? ''), 'estado' => $s === 'approved' ? 'aprobada' : (in_array($s, array('declined', 'deleted'), true) ? 'rechazada' : 'pendiente')); }
    }
    return array(200, $v);
}
function uoacred_lee_impact() {
    $k = function_exists('uoim_cfg') ? uoim_cfg() : array('sid' => '', 'tok' => ''); if ($k['tok'] === '') { return array(0, array()); } $v = array();
    for ($i = 0; $i < 3; $i++) { /* maximo 45 dias por consulta: con mas da 400 */
        $b = time() - $i * 43 * DAY_IN_SECONDS;
        list($c, $j) = uoacred_pide('https://api.impact.com/Mediapartners/' . rawurlencode($k['sid']) . '/Actions?PageSize=1000&ActionDateStart=' . gmdate('Y-m-d\TH:i:s\Z', $b - 43 * DAY_IN_SECONDS) . '&ActionDateEnd=' . gmdate('Y-m-d\TH:i:s\Z', $b), array('Authorization' => 'Basic ' . base64_encode($k['sid'] . ':' . $k['tok'])));
        if ($c !== 200) { return array($c, $v); }
        foreach ((array) ($j['Actions'] ?? array()) as $x) { $s = strtoupper((string) ($x['State'] ?? '')); $v[] = array('red' => 'Impact', 'id' => str_replace('.', '-', (string) ($x['Id'] ?? '')), 'tienda' => (string) ($x['CampaignName'] ?? 'Impact'), 'sub' => $x['SubId1'] ?? '', 'comision' => (float) ($x['Payout'] ?? 0), 'monto' => (float) ($x['Amount'] ?? 0), 'moneda' => $x['Currency'] ?? 'USD', 'pedido' => (string) ($x['Oid'] ?? ''), 'estado' => $s === 'APPROVED' ? 'aprobada' : ($s === 'REVERSED' ? 'rechazada' : 'pendiente')); }
    }
    return array(200, $v);
}
/* AliExpress: la API contesta y hoy devuelve lista vacia. Nombres de campos y centavos SIN comprobar con una venta real:
   por eso entra con comision 0 («por revisar») hasta poner uoacred_ali_ok=1. */
function uoacred_lee_ali() {
    if (!class_exists('UOPM_Affiliate')) { return array(0, array()); } $k = UOPM_Affiliate::instance(); $v = array(); $ok = (int) get_option('uoacred_ali_ok', 0) === 1;
    try { $m = new ReflectionMethod($k, 'ali_call'); $m->setAccessible(true); } catch (Throwable $e) { return array(0, array()); }
    $z = 8 * HOUR_IN_SECONDS;
    foreach (array('Payment Completed', 'Buyer Confirmed Receipt') as $st) { for ($i = 0; $i < 3; $i++) {
        $b = time() - $i * 29 * DAY_IN_SECONDS;
        $d = $m->invoke($k, 'aliexpress.affiliate.order.list', array('start_time' => gmdate('Y-m-d H:i:s', $b - 29 * DAY_IN_SECONDS + $z), 'end_time' => gmdate('Y-m-d H:i:s', $b + $z), 'status' => $st, 'page_no' => '1', 'page_size' => '50'));
        $l = array(); if (is_array($d)) { array_walk_recursive($d, function () {}); $busca = function ($n) use (&$busca, &$l) { if (!is_array($n)) { return; } if (isset($n['custom_parameters']) || isset($n['sub_order_id'])) { $l[] = $n; return; } foreach ($n as $q) { $busca($q); } }; $busca($d); }
        foreach ($l as $x) { $cp = $x['custom_parameters'] ?? ''; $cp = is_array($cp) ? $cp : (array) json_decode((string) $cp, true); $com = (float) ($x['estimated_finished_commission'] ?? ($x['estimated_paid_commission'] ?? 0)) / 100;
            $v[] = array('red' => 'AliExpress', 'id' => $x['sub_order_id'] ?? ($x['order_id'] ?? ''), 'tienda' => 'AliExpress', 'sub' => $cp['dp'] ?? '', 'comision' => $ok ? $com : 0, 'monto' => $ok ? (float) ($x['paid_amount'] ?? 0) / 100 : 0, 'moneda' => $x['settled_currency'] ?? 'USD', 'pedido' => (string) ($x['order_id'] ?? ''), 'estado' => 'pendiente'); }
    } }
    return array(200, $v);
}
function uoacred_vuelta($simula = false) {
    if (uoacred_off()) { return array('apagado' => 1); } $o = array('t' => time());
    foreach (array('admitad', 'awin', 'impact', 'ali') as $r) {
        try { list($c, $v) = call_user_func('uoacred_lee_' . $r); } catch (Throwable $e) { $c = -1; $v = array(); }
        $n = array(); foreach ($v as $x) { $q = $x['id'] === '' ? 'sin id' : uoacred_guarda($x, $simula); $n[$q] = ($n[$q] ?? 0) + 1; }
        $o[$r] = array('http' => $c, 'ventas' => count($v), 'que' => $n);
    }
    if (!$simula) { update_option('uoacred_ultima', $o, false); }
    return $o;
}
add_action('init', function () { if (!wp_next_scheduled('uoacred_ev')) { wp_schedule_event(time() + 900, 'twicedaily', 'uoacred_ev'); } });
add_action('uoacred_ev', 'uoacred_vuelta');
add_action('wp_ajax_uoacred_estado', function () { if (!current_user_can('manage_options')) { wp_send_json_error('no', 403); } wp_send_json(array('ultima' => get_option('uoacred_ultima'), 'auto' => (int) get_option('uoacred_auto', 0), 'off' => uoacred_off())); });

/* ---------- 3. que Cashback Tracker no abone por su lado ---------- */
add_action('wp_loaded', function () {
    if (uoacred_off()) { return; } global $wp_filter;
    foreach (array('cbtrkr_order_create', 'cbtrkr_order_approve', 'cbtrkr_order_decline') as $h) {
        if (empty($wp_filter[$h])) { continue; }
        foreach ($wp_filter[$h]->callbacks as $p => $cs) { foreach ($cs as $c) { $f = $c['function']; if (is_array($f) && is_object($f[0]) && substr(get_class($f[0]), -12) === 'MycredBridge') { remove_action($h, $f, $p); } } }
    }
}, 99);

/* ---------- 4. no anunciar cashback donde hoy no hay camino (vuelve solo cuando la red reactiva) ---------- */
function uoacred_sin_camino($id) {
    static $c = array(); if (isset($c[$id])) { return $c[$id]; }
    if (in_array((int) $id, (array) get_option('uoacred_sin', array(4907, 4917, 4897, 4896, 4908, 4912)), true)) { return $c[$id] = true; }
    $pid = (string) get_post_meta($id, '_uorec_soicos_pid', true); if ($pid === '' || get_post_meta($id, '_uorec_admitad', true) === '1') { return $c[$id] = false; }
    $s = (array) get_option('uo_soicos_cashback', array()); if (($s[$pid]['e'] ?? '') !== 'pausa') { return $c[$id] = false; }
    /* en pausa en Soicos pero viva en Awin: solo si la clave de Awin funciona (ultima lectura con 200) */
    $u = (array) get_option('uoacred_ultima', array()); $d = 'https://' . get_post_meta($id, '_cbtrkr_shop_domain', true) . '/';
    if (function_exists('uoaw_programa') && uoaw_programa($d) && (int) ($u['awin']['http'] ?? 0) === 200) { return $c[$id] = false; }
    return $c[$id] = true;
}
add_filter('get_post_metadata', function ($v, $id, $k, $uno) {
    if ($k !== '_cbtrkr_shop_cashback' || uoacred_off() || (is_admin() && !wp_doing_ajax())) { return $v; }
    return uoacred_sin_camino((int) $id) ? ($uno ? 'Sin cashback por ahora' : array('Sin cashback por ahora')) : $v;
}, 10, 4);
