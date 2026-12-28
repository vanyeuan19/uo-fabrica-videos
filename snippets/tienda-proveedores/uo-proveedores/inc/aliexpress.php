<?php
/* AliExpress por su API oficial (Open Platform, app de tipo Drop Shipping). Sergio crea la app y pega sus llaves en Conexiones. */
if (!defined('ABSPATH')) { return; }
function uop_ae_ll() { return wp_parse_args((array) get_option('uop_ae', array()), array('key' => '', 'secret' => '', 'token' => '', 'refresh' => '', 'vence' => 0, 'vence_r' => 0, 'cuenta' => '')); }
function uop_ae_listo() { $l = uop_ae_ll(); return $l['key'] !== '' && $l['secret'] !== '' && $l['token'] !== '' && $l['vence'] > time(); }
function uop_ae_firma($p, $secreto, $ruta = '') { ksort($p, SORT_STRING); $b = $ruta; foreach ($p as $k => $v) { if ($v !== null && $v !== '') { $b .= $k . $v; } } return strtoupper(hash_hmac('sha256', $b, $secreto)); }
/* $m: nombre del método, o ruta que empieza con / para las de sesión. */
function uop_ae($m, $p = array()) {
    $l = uop_ae_ll(); if ($l['key'] === '' || $l['secret'] === '') { return new WP_Error('sin', 'Falta conectar AliExpress.'); } $ruta = $m[0] === '/' ? $m : '';
    foreach ($p as $k => $v) { if (is_array($v)) { $p[$k] = wp_json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); } elseif (is_bool($v)) { $p[$k] = $v ? 'true' : 'false'; } }
    $p += array('app_key' => $l['key'], 'timestamp' => (string) round(microtime(true) * 1000), 'sign_method' => 'sha256'); if (!$ruta) { $p += array('method' => $m, 'session' => $l['token'], 'simplify' => 'true', 'format' => 'json', 'v' => '2.0'); }
    $p = array_filter($p, function ($v) { return $v !== null && $v !== ''; }); $p['sign'] = uop_ae_firma($p, $l['secret'], $ruta);
    for ($i = 0; $i < 3; $i++) {
        $r = wp_remote_post($ruta ? 'https://api-sg.aliexpress.com/rest' . $ruta : 'https://api-sg.aliexpress.com/sync', array('timeout' => 30, 'body' => $p)); if (is_wp_error($r)) { return $r; }
        $j = json_decode(wp_remote_retrieve_body($r), true); if (!is_array($j)) { return new WP_Error('resp', 'AliExpress no contestó bien.'); } $e = $j['error_response'] ?? null; $cod = (string) ($e['code'] ?? ($j['code'] ?? '0'));
        if (stripos($cod, 'limit') !== false) { sleep(2 + $i * 3); continue; } if ($e || ($cod !== '0' && $cod !== '')) { return new WP_Error('ae', (string) ($e['msg'] ?? $j['message'] ?? $cod)); }
        if (count($j) === 1 && is_array(reset($j))) { $j = reset($j); } return $j;
    }
    return new WP_Error('lim', 'AliExpress pidió esperar un momento.');
}
/* ---------- Conectar ---------- */
function uop_ae_vuelta() { return home_url('/panel-proveedores/?ae=ok'); }
function uop_ae_entrar() { $l = uop_ae_ll(); $s = wp_generate_password(20, false); set_transient('uop_ae_est_' . get_current_user_id(), $s, 900); return 'https://api-sg.aliexpress.com/oauth/authorize?response_type=code&force_auth=true&redirect_uri=' . rawurlencode(uop_ae_vuelta()) . '&client_id=' . rawurlencode($l['key']) . '&state=' . $s; }
function uop_ae_guarda($j) { if (is_wp_error($j)) { return $j->get_error_message(); } if (empty($j['access_token'])) { return 'AliExpress no dio el acceso. Inténtalo otra vez.'; } $l = uop_ae_ll(); $l['token'] = $j['access_token']; $l['refresh'] = $j['refresh_token'] ?? $l['refresh']; $l['vence'] = time() + (int) ($j['expires_in'] ?? 86400); $l['vence_r'] = time() + (int) ($j['refresh_expires_in'] ?? 172800); $l['cuenta'] = $j['account'] ?? ($j['user_nick'] ?? ''); update_option('uop_ae', $l, false); return ''; }
function uop_ae_renueva() { $l = uop_ae_ll(); if ($l['refresh'] === '' || $l['vence'] - time() > 6 * HOUR_IN_SECONDS && $l['vence_r'] - time() > DAY_IN_SECONDS) { return; } $e = uop_ae_guarda(uop_ae('/auth/token/refresh', array('refresh_token' => $l['refresh']))); if ($e) { uop_reg('conexion', 0, 'AliExpress no renovó el acceso: ' . $e, 2); if ($l['vence'] < time()) { uop_avisa('Vuelve a conectar AliExpress', '<p>El permiso de AliExpress venció. Entra a Conexiones y toca «Conectar».</p>', 'ae_vence'); } } }
/* ---------- Leer ---------- */
/* La API envuelve algunas listas en un objeto con un solo campo: esto siempre devuelve la lista. */
function uop_lista($x) { if (!is_array($x) || !$x) { return array(); } if (isset($x[0])) { return $x; } $p = reset($x); return is_array($p) && (isset($p[0]) || $p === array()) ? $p : array($x); }
function uop_ae_id($t) { $t = trim((string) $t); if (preg_match('~(?:item|i|p)/(?:[^/?#]*?/)?(\d{8,20})(?:\.html)?~', $t, $m) || preg_match('~[?&](?:productId|product_id|objectId)=(\d{8,20})~i', $t, $m) || preg_match('~^(\d{8,20})$~', $t, $m)) { return $m[1]; } return ''; }
/* Enlaces cortos (a.aliexpress.com, s.click): se sigue solo la redirección, sin leer la página. */
function uop_ae_enlace($u) { $id = uop_ae_id($u); if ($id || !preg_match('~^https://(a|s|es|m|www)\.(click\.)?aliexpress\.(com|us)/~i', $u)) { return $id; } for ($i = 0; $i < 4 && !$id; $i++) { $r = wp_safe_remote_head($u, array('redirection' => 0, 'timeout' => 10)); $n = is_wp_error($r) ? '' : (string) wp_remote_retrieve_header($r, 'location'); if ($n === '' || !preg_match('~^https://[a-z0-9.-]*aliexpress\.(com|us)/~i', $n)) { break; } $u = $n; $id = uop_ae_id($u); } return $id; }
function uop_es_origen($n) { return (bool) preg_match('/ship(s|ped|ping)?\s*from|env[ií]a(do)?\s*(desde|por)|env[ií]o\s*desde|origen/iu', (string) $n); }
function uop_ae_producto($id) {
    $j = uop_ae('aliexpress.ds.product.get', array('product_id' => $id, 'ship_to_country' => 'MX', 'target_currency' => 'MXN', 'target_language' => 'ES')); if (is_wp_error($j)) { return $j; } $r = $j['result'] ?? $j; $b = $r['ae_item_base_info_dto'] ?? null; if (!$b) { return new WP_Error('no', (string) ($j['rsp_msg'] ?? 'AliExpress no tiene ese producto para México.')); }
    $mm = $r['ae_multimedia_info_dto'] ?? array(); $t = $r['ae_store_info'] ?? array();
    $o = array('prov' => 'ae', 'id' => (string) ($b['product_id'] ?? $id), 'titulo' => $b['subject'] ?? '', 'desc' => uop_limpia_desc($b['detail'] ?? ''), 'fotos' => array_values(array_filter(array_map('trim', explode(';', (string) ($mm['image_urls'] ?? ''))))), 'url' => 'https://www.aliexpress.com/item/' . $id . '.html', 'tienda' => $t['store_name'] ?? '', 'calif' => (float) ($b['avg_evaluation_rating'] ?? 0), 'opin' => (int) ($b['evaluation_count'] ?? 0), 'activo' => stripos((string) ($b['product_status_type'] ?? 'onSelling'), 'onselling') !== false, 'dias' => (int) ($r['logistics_info_dto']['delivery_time'] ?? 0), 'datos' => array(), 'vars' => array());
    foreach (uop_lista($r['ae_item_properties'] ?? array()) as $x) { if (!empty($x['attr_name']) && !empty($x['attr_value']) && !preg_match('/choice|brand|marca|origin|certifica|hign/i', $x['attr_name'])) { $o['datos'][] = array($x['attr_name'], $x['attr_value']); } }
    foreach (uop_lista($r['ae_item_sku_info_dtos'] ?? array()) as $s) {
        $pr = array(); $or = ''; $fo = ''; foreach (uop_lista($s['ae_sku_property_dtos'] ?? ($s['aeop_s_k_u_propertys'] ?? array())) as $q) { $v = $q['property_value_definition_name'] ?? '' ?: ($q['sku_property_value'] ?? ''); if (uop_es_origen($q['sku_property_name'] ?? '')) { $or = preg_match('/m[eé]xico|\bMX\b/iu', ($q['sku_property_value'] ?? '') . ' ' . $v) ? 'MX' : ($q['sku_property_value'] ?? $v); continue; } $pr[] = array($q['sku_property_name'] ?? 'Opción', $v); if (!empty($q['sku_image'])) { $fo = $q['sku_image']; } }
        $o['vars'][] = array('id' => (string) ($s['sku_id'] ?? $s['id'] ?? ''), 'attr' => (string) ($s['sku_attr'] ?? $s['id'] ?? ''), 'props' => $pr, 'origen' => $or, 'costo' => uop_mxn($s['offer_sale_price'] ?? ($s['sku_price'] ?? 0), $s['currency_code'] ?? 'MXN'), 'stock' => (int) ($s['sku_available_stock'] ?? $s['s_k_u_available_stock'] ?? $s['ipm_sku_stock'] ?? 0), 'foto' => $fo);
    }
    return $o;
}
/* Opciones de envío a México de una variante, con el país de donde sale. */
function uop_ae_envios($id, $sku, $n = 1) {
    $j = uop_ae('aliexpress.ds.freight.query', array('queryDeliveryReq' => array('quantity' => (string) $n, 'shipToCountry' => 'MX', 'productId' => (string) $id, 'selectedSkuId' => (string) $sku, 'language' => 'es_MX', 'currency' => 'MXN', 'locale' => 'es_MX'))); if (is_wp_error($j)) { return $j; } $r = $j['result'] ?? $j; $o = array();
    foreach (uop_lista($r['delivery_options'] ?? array()) as $x) { $gr = in_array($x['free_shipping'] ?? false, array(true, 'true'), true); $o[] = array('cod' => $x['code'] ?? '', 'nom' => $x['company'] ?? ($x['code'] ?? ''), 'costo' => $gr ? 0.0 : uop_mxn(isset($x['shipping_fee_cent']) ? (float) $x['shipping_fee_cent'] : 0, $x['shipping_fee_currency'] ?? 'MXN'), 'de' => strtoupper((string) ($x['ship_from_country'] ?? '')), 'min' => (int) ($x['min_delivery_days'] ?? 0), 'max' => (int) ($x['max_delivery_days'] ?? 0), 'rastreo' => !in_array($x['tracking'] ?? true, array(false, 'false'), true)); }
    usort($o, function ($a, $b) { return array($a['de'] === 'MX' ? 0 : 1, $a['rastreo'] ? 0 : 1, $a['costo']) <=> array($b['de'] === 'MX' ? 0 : 1, $b['rastreo'] ? 0 : 1, $b['costo']); }); return $o;
}
function uop_ae_busca($q, $pag = 1, $orden = '') {
    $j = uop_ae('aliexpress.ds.text.search', array('keyWord' => $q, 'local' => 'es_MX', 'countryCode' => 'MX', 'currency' => 'MXN', 'pageSize' => 20, 'pageIndex' => $pag, 'sortBy' => $orden)); if (is_wp_error($j)) { return $j; } $o = array(); $d = $j['data'] ?? ($j['result']['data'] ?? $j);
    foreach (uop_lista($d['products'] ?? array()) as $x) { $id = $x['itemId'] ?? ($x['item_id'] ?? ''); if (!$id) { continue; } $f = $x['itemMainPic'] ?? ($x['item_main_pic'] ?? ''); $o[] = array('prov' => 'ae', 'id' => (string) $id, 'titulo' => $x['title'] ?? '', 'foto' => strpos($f, '//') === 0 ? 'https:' . $f : $f, 'costo' => uop_mxn($x['targetSalePrice'] ?? ($x['target_sale_price'] ?? 0), $x['targetOriginalPriceCurrency'] ?? 'MXN'), 'calif' => (string) ($x['evaluateRate'] ?? ''), 'ventas' => (string) ($x['orders'] ?? '')); } return $o;
}
