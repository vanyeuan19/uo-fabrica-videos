<?php
/**
 * UO-ARBOL · Árbol de regalos y deseos en ultraofertas.mx/arbol/ (uoarbol) — 16 dic 2026, Claude (pedido de Sergio)
 *
 * Como abeto.app pero con lista de deseos afiliada: cada quien crea su árbol (Navidad 25 dic, Reyes 6 ene u otra fecha),
 * pone lo que quiere recibir (enlace de Amazon, Mercado Libre u otra tienda -> nuestro enlace de afiliado) y lo comparte.
 * Los amigos: (1) regalan algo de la lista desde nuestro enlace (comisión), pueden «apartarlo» para no repetir
 * (el dueño no ve qué se apartó: es sorpresa); (2) dejan un regalo-mensaje que se abre en la fecha.
 * Ideas: ofertas reales del sitio (>=15 %) hasta el tope del árbol. Sin cuentas ni datos personales: nombre + clave secreta.
 *
 * Rutas: /arbol/ (crear), /arbol/<codigo>/ (árbol, noindex), /arbol/ir/<id> (salida medida al enlace de afiliado).
 * Datos por admin-ajax.php?action=uoarbol (las páginas son cascarones iguales para todos: Cloudflare puede cachearlas).
 * Tablas: {prefix}uoarbol, {prefix}uoarbol_item. Admin: op=estado | op=instalar.
 * Escotilla: opción uoarbol_off = 1 (las rutas dejan de responder y caen al 404 normal).
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoarbol_tz')) {

define('UOARBOL_V', '1');

function uoarbol_off() { return (bool) get_option('uoarbol_off'); }
function uoarbol_tz() { return wp_timezone(); }
function uoarbol_t($a) { global $wpdb; return $wpdb->prefix . ($a === 'i' ? 'uoarbol_item' : 'uoarbol'); }

function uoarbol_instalar() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $c = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE " . uoarbol_t('a') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 codigo varchar(8) NOT NULL,
 clave char(64) NOT NULL,
 nombre varchar(60) NOT NULL,
 ocasion varchar(12) NOT NULL,
 abre datetime NOT NULL,
 tope int(11) NOT NULL DEFAULT 0,
 visitas int(11) NOT NULL DEFAULT 0,
 creado datetime NOT NULL,
 ip char(16) NOT NULL DEFAULT '',
 PRIMARY KEY  (id),
 UNIQUE KEY codigo (codigo)
) $c;");
    dbDelta("CREATE TABLE " . uoarbol_t('i') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 arbol_id bigint(20) unsigned NOT NULL,
 tipo varchar(8) NOT NULL,
 titulo varchar(200) NOT NULL DEFAULT '',
 url text NOT NULL,
 url_af text NOT NULL,
 img text NOT NULL,
 precio decimal(12,2) NOT NULL DEFAULT 0,
 tienda varchar(40) NOT NULL DEFAULT '',
 apartado tinyint(1) NOT NULL DEFAULT 0,
 clics int(11) NOT NULL DEFAULT 0,
 de varchar(40) NOT NULL DEFAULT '',
 mensaje text NOT NULL,
 icono varchar(12) NOT NULL DEFAULT '',
 oculto tinyint(1) NOT NULL DEFAULT 0,
 creado datetime NOT NULL,
 ip char(16) NOT NULL DEFAULT '',
 PRIMARY KEY  (id),
 KEY arbol_id (arbol_id)
) $c;");
    update_option('uoarbol_db', UOARBOL_V, false);
}
function uoarbol_listo() { if (get_option('uoarbol_db') !== UOARBOL_V) { uoarbol_instalar(); } }

function uoarbol_ip() { $ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''); return substr(hash('sha256', $ip . wp_salt('nonce')), 0, 16); }
/* Tope de peticiones por IP: $n en $seg segundos para la accion $k */
function uoarbol_freno($k, $n, $seg) {
    $t = 'uoarbol_f_' . $k . '_' . uoarbol_ip();
    $v = (int) get_transient($t);
    if ($v >= $n) { return false; }
    set_transient($t, $v + 1, $seg);
    return true;
}
function uoarbol_txt($s, $max) {
    $s = wp_strip_all_tags((string) wp_unslash($s));
    $s = preg_replace('~https?://\S+|www\.\S+~i', '', $s); /* sin enlaces en nombres ni mensajes */
    $s = trim(preg_replace('~[ \t]+~', ' ', $s));
    return mb_substr($s, 0, $max);
}
function uoarbol_codigo_nuevo() {
    global $wpdb;
    $abc = 'abcdefghjkmnpqrstuvwxyz23456789';
    for ($i = 0; $i < 20; $i++) {
        $c = ''; for ($j = 0; $j < 6; $j++) { $c .= $abc[random_int(0, strlen($abc) - 1)]; }
        if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uoarbol_t('a') . ' WHERE codigo=%s', $c))) { return $c; }
    }
    return '';
}
function uoarbol_get($codigo) {
    global $wpdb;
    if (!preg_match('~^[a-z0-9]{6}$~', (string) $codigo)) { return null; }
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('a') . ' WHERE codigo=%s', $codigo), ARRAY_A);
}
function uoarbol_es_dueno($a, $clave) { return $a && is_string($clave) && $clave !== '' && hash_equals($a['clave'], hash('sha256', $clave . wp_salt('auth'))); }
function uoarbol_abierto($a) {
    $abre = new DateTime($a['abre'], uoarbol_tz());
    return (new DateTime('now', uoarbol_tz())) >= $abre;
}
function uoarbol_fecha_ocasion($oc, $fecha) {
    $tz = uoarbol_tz(); $hoy = new DateTime('now', $tz); $y = (int) $hoy->format('Y');
    if ($oc === 'navidad') { $d = new DateTime($y . '-12-25 00:00:00', $tz); if ($d < $hoy) { $d->modify('+1 year'); } return $d; }
    if ($oc === 'reyes') { $d = new DateTime(($y + ((int) $hoy->format('n') >= 2 ? 1 : 0)) . '-01-06 00:00:00', $tz); if ($d < $hoy) { $d->modify('+1 year'); } return $d; }
    if (preg_match('~^\d{4}-\d{2}-\d{2}$~', (string) $fecha)) {
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $fecha . ' 00:00:00', $tz);
        if ($d && $d > $hoy && $d < (clone $hoy)->modify('+400 days')) { return $d; }
    }
    return null;
}

/* Datos del producto a partir del enlace (Amazon / Mercado Libre / otras), con caché */
function uoarbol_producto($url) {
    $url = esc_url_raw(trim((string) $url));
    if (!preg_match('~^https?://~i', $url)) { return null; }
    $k = 'uoarbol_p_' . md5($url);
    $c = get_transient($k);
    if (is_array($c)) { return $c; }
    $d = array('url' => $url, 'titulo' => '', 'precio' => 0, 'img' => '', 'tienda' => '', 'url_final' => $url);
    if (function_exists('uoan_datos_tienda')) {
        try {
            $x = uoan_datos_tienda($url);
            $d['titulo'] = mb_substr((string) $x['titulo'], 0, 200);
            $d['precio'] = (float) $x['precio'];
            $d['img'] = esc_url_raw((string) $x['imagen']);
            $d['tienda'] = (string) $x['tienda'];
            if (!empty($x['url_final'])) { $d['url_final'] = esc_url_raw($x['url_final']); }
        } catch (\Throwable $e) { /* sin datos */ }
    }
    if ($d['tienda'] === '') { $h = preg_replace('~^www\.~', '', strtolower((string) parse_url($d['url_final'], PHP_URL_HOST))); $p = explode('.', $h); $d['tienda'] = count($p) >= 2 ? $p[count($p) - 2] : $h; }
    set_transient($k, $d, $d['titulo'] !== '' ? 6 * HOUR_IN_SECONDS : 20 * MINUTE_IN_SECONDS);
    return $d;
}
function uoarbol_afiliado($url) {
    $af = '';
    if (function_exists('uopm_affiliate_link')) { try { $af = (string) uopm_affiliate_link($url); } catch (\Throwable $e) { $af = ''; } }
    return $af !== '' ? $af : $url;
}
function uoarbol_tienda_nombre($t) {
    $m = array('amazon' => 'Amazon', 'mercadolibre' => 'Mercado Libre', 'walmart' => 'Walmart', 'liverpool' => 'Liverpool', 'coppel' => 'Coppel', 'aliexpress' => 'AliExpress', 'sams' => "Sam's Club", 'bodegaaurrera' => 'Bodega Aurrera', 'sanborns' => 'Sanborns', 'elpalaciodehierro' => 'El Palacio de Hierro', 'sears' => 'Sears', 'costco' => 'Costco', 'shein' => 'Shein', 'nike' => 'Nike', 'adidas' => 'adidas');
    $t = strtolower((string) $t);
    return isset($m[$t]) ? $m[$t] : ucfirst($t);
}

/* Ofertas reales del sitio hasta un tope (>=15 % de descuento), para «¿no sabes qué regalar?» */
function uoarbol_ideas($tope) {
    $tope = max(0, (int) $tope);
    $k = 'uoarbol_ideas_' . $tope;
    $c = get_transient($k);
    if (is_array($c)) { return $c; }
    $q = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 120, 'no_found_rows' => true,
        'date_query' => array(array('after' => '5 days ago')), 'meta_key' => 'rehub_offer_product_price_old'));
    $out = array();
    foreach ($q as $p) {
        $pr = (float) preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) get_post_meta($p->ID, 'rehub_offer_product_price', true)));
        $old = (float) preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) get_post_meta($p->ID, 'rehub_offer_product_price_old', true)));
        if ($pr <= 0 || $old <= $pr) { continue; }
        if ($tope > 0 && $pr > $tope) { continue; }
        $dsc = (int) round(100 - $pr * 100 / $old);
        if ($dsc < 15 || $dsc > 90) { continue; }
        $img = get_the_post_thumbnail_url($p->ID, 'medium');
        if (!$img) { continue; }
        $out[] = array('t' => wp_trim_words(html_entity_decode(get_the_title($p), ENT_QUOTES, 'UTF-8'), 10, '…'), 'p' => $pr, 'd' => $dsc, 'img' => $img, 'u' => add_query_arg('utm_source', 'arbol', get_permalink($p)));
        if (count($out) >= 8) { break; }
    }
    set_transient($k, $out, 30 * MINUTE_IN_SECONDS);
    return $out;
}

/* ---------- AJAX ---------- */
function uoarbol_json($a, $code = 200) { nocache_headers(); header('X-Robots-Tag: noindex'); wp_send_json($a, $code); }
function uoarbol_ajax() {
    if (uoarbol_off()) { uoarbol_json(array('ok' => false, 'error' => 'apagado'), 503); }
    uoarbol_listo();
    global $wpdb;
    $op = isset($_REQUEST['op']) ? sanitize_key($_REQUEST['op']) : '';
    $R = function ($k, $def = '') { return isset($_REQUEST[$k]) ? wp_unslash($_REQUEST[$k]) : $def; };
    $post = isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
    $ahora = current_time('mysql');

    if ($op === 'estado' || $op === 'instalar') {
        if (!current_user_can('manage_options')) { uoarbol_json(array('ok' => false), 403); }
        if ($op === 'instalar') { uoarbol_instalar(); }
        $ta = uoarbol_t('a'); $ti = uoarbol_t('i');
        uoarbol_json(array('ok' => true, 'off' => uoarbol_off(), 'arboles' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ta"),
            'deseos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='deseo'"), 'regalos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='regalo'"),
            'clics' => (int) $wpdb->get_var("SELECT COALESCE(SUM(clics),0) FROM $ti"), 'apartados' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE apartado=1"),
            'visitas' => (int) $wpdb->get_var("SELECT COALESCE(SUM(visitas),0) FROM $ta"),
            'por_ocasion' => $wpdb->get_results("SELECT ocasion, COUNT(*) n FROM $ta GROUP BY ocasion", ARRAY_A),
            'ultimos' => $wpdb->get_results("SELECT codigo, nombre, ocasion, creado FROM $ta ORDER BY id DESC LIMIT 10", ARRAY_A)));
    }

    if ($op === 'crear') {
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (!uoarbol_freno('crear', 6, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Has creado varios árboles seguidos. Intenta en un rato.')); }
        $nombre = uoarbol_txt($R('nombre'), 40);
        if (mb_strlen($nombre) < 2) { uoarbol_json(array('ok' => false, 'error' => 'Escribe un nombre para tu árbol.')); }
        $oc = sanitize_key($R('ocasion', 'navidad')); if (!in_array($oc, array('navidad', 'reyes', 'fecha'), true)) { $oc = 'navidad'; }
        $abre = uoarbol_fecha_ocasion($oc, $R('fecha'));
        if (!$abre) { uoarbol_json(array('ok' => false, 'error' => 'Elige una fecha futura (máximo en un año).')); }
        $tope = max(0, min(100000, (int) $R('tope', 0)));
        $codigo = uoarbol_codigo_nuevo(); if ($codigo === '') { uoarbol_json(array('ok' => false, 'error' => 'Intenta de nuevo.')); }
        $clave = wp_generate_password(20, false, false);
        $wpdb->insert(uoarbol_t('a'), array('codigo' => $codigo, 'clave' => hash('sha256', $clave . wp_salt('auth')), 'nombre' => $nombre, 'ocasion' => $oc,
            'abre' => $abre->format('Y-m-d H:i:s'), 'tope' => $tope, 'creado' => $ahora, 'ip' => uoarbol_ip()));
        if (!$wpdb->insert_id) { uoarbol_json(array('ok' => false, 'error' => 'No se pudo crear. Intenta de nuevo.')); }
        uoarbol_json(array('ok' => true, 'codigo' => $codigo, 'clave' => $clave, 'url' => home_url('/arbol/' . $codigo . '/')));
    }

    if ($op === 'ideas') {
        uoarbol_json(array('ok' => true, 'ideas' => uoarbol_ideas((int) $R('tope', 0))));
    }

    $a = uoarbol_get(sanitize_key($R('codigo')));
    if (!$a) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol no existe.')); }
    $dueno = uoarbol_es_dueno($a, (string) $R('clave'));
    $abierto = uoarbol_abierto($a);

    if ($op === 'ver') {
        if (!$dueno && uoarbol_freno('v' . $a['id'], 1, 30 * MINUTE_IN_SECONDS)) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('a') . ' SET visitas=visitas+1 WHERE id=%d', $a['id'])); }
        $items = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . uoarbol_t('i') . ' WHERE arbol_id=%d AND oculto=0 ORDER BY id ASC', $a['id']), ARRAY_A);
        $deseos = array(); $regalos = array();
        foreach ($items as $it) {
            if ($it['tipo'] === 'deseo') {
                $deseos[] = array('id' => (int) $it['id'], 'titulo' => $it['titulo'], 'img' => $it['img'], 'precio' => (float) $it['precio'],
                    'tienda' => uoarbol_tienda_nombre($it['tienda']), 'ir' => home_url('/arbol/ir/' . (int) $it['id']),
                    'apartado' => $dueno ? false : (bool) $it['apartado']); /* el dueño no ve lo apartado: es sorpresa */
            } else {
                $g = array('id' => (int) $it['id'], 'icono' => $it['icono']);
                if ($abierto && $dueno) { $g['de'] = $it['de']; $g['mensaje'] = $it['mensaje']; } /* los mensajes solo los lee el dueño */
                $regalos[] = $g;
            }
        }
        $abre = new DateTime($a['abre'], uoarbol_tz());
        uoarbol_json(array('ok' => true, 'nombre' => $a['nombre'], 'ocasion' => $a['ocasion'], 'abre' => $abre->format('c'), 'abre_txt' => wp_date('j \d\e F', $abre->getTimestamp()),
            'abierto' => $abierto, 'tope' => (int) $a['tope'], 'dueno' => $dueno, 'deseos' => $deseos, 'regalos' => $regalos, 'url' => home_url('/arbol/' . $a['codigo'] . '/')));
    }

    if ($op === 'regalo') {
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (!uoarbol_freno('regalo', 15, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Has dejado muchos regalos seguidos. Intenta en un rato.')); }
        $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo'", $a['id']));
        if ($n >= 300) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol ya está lleno de regalos.')); }
        $de = uoarbol_txt($R('de'), 40); $msg = uoarbol_txt($R('mensaje'), 600);
        if (mb_strlen($msg) < 2) { uoarbol_json(array('ok' => false, 'error' => 'Escribe tu mensaje.')); }
        $ic = sanitize_key($R('icono', 'rojo')); if (!in_array($ic, array('rojo', 'verde', 'azul', 'dorado', 'morado', 'rosa'), true)) { $ic = 'rojo'; }
        $wpdb->insert(uoarbol_t('i'), array('arbol_id' => $a['id'], 'tipo' => 'regalo', 'url' => '', 'url_af' => '', 'img' => '', 'de' => $de !== '' ? $de : 'Alguien especial', 'mensaje' => $msg, 'icono' => $ic, 'creado' => $ahora, 'ip' => uoarbol_ip()));
        uoarbol_json(array('ok' => (bool) $wpdb->insert_id));
    }

    if ($op === 'apartar') {
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (!uoarbol_freno('apartar', 20, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Intenta en un rato.')); }
        $id = (int) $R('id'); $v = $R('quitar') ? 0 : 1;
        $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('i') . " SET apartado=%d WHERE id=%d AND arbol_id=%d AND tipo='deseo'", $v, $id, $a['id']));
        uoarbol_json(array('ok' => true));
    }

    if ($op === 'producto') {
        if (!$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede agregar deseos.')); }
        if (!uoarbol_freno('prod', 30, 10 * MINUTE_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Espera un momento antes de buscar otro producto.')); }
        $p = uoarbol_producto($R('url'));
        if (!$p) { uoarbol_json(array('ok' => false, 'error' => 'Pega un enlace que empiece con https://')); }
        uoarbol_json(array('ok' => true, 'titulo' => $p['titulo'], 'precio' => $p['precio'], 'img' => $p['img'], 'tienda' => uoarbol_tienda_nombre($p['tienda'])));
    }

    if ($op === 'deseo') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede agregar deseos.')); }
        $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='deseo'", $a['id']));
        if ($n >= 40) { uoarbol_json(array('ok' => false, 'error' => 'Tu lista ya tiene 40 deseos.')); }
        $p = uoarbol_producto($R('url'));
        if (!$p) { uoarbol_json(array('ok' => false, 'error' => 'Pega un enlace que empiece con https://')); }
        $tit = uoarbol_txt($R('titulo'), 200); if ($tit === '') { $tit = $p['titulo']; }
        if ($tit === '') { uoarbol_json(array('ok' => false, 'error' => 'Escribe qué es (no pudimos leer el nombre del producto).')); }
        $wpdb->insert(uoarbol_t('i'), array('arbol_id' => $a['id'], 'tipo' => 'deseo', 'titulo' => $tit, 'url' => $p['url'], 'url_af' => uoarbol_afiliado($p['url_final']),
            'img' => $p['img'], 'precio' => (float) $p['precio'], 'tienda' => $p['tienda'], 'mensaje' => '', 'creado' => $ahora, 'ip' => uoarbol_ip()));
        uoarbol_json(array('ok' => (bool) $wpdb->insert_id));
    }

    if ($op === 'quitar') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        $id = (int) $R('id');
        $tipo = $wpdb->get_var($wpdb->prepare('SELECT tipo FROM ' . uoarbol_t('i') . ' WHERE id=%d AND arbol_id=%d', $id, $a['id']));
        if ($tipo === 'deseo') { $wpdb->delete(uoarbol_t('i'), array('id' => $id)); }
        elseif ($tipo === 'regalo' && $abierto) { $wpdb->update(uoarbol_t('i'), array('oculto' => 1), array('id' => $id)); } /* el dueño solo oculta mensajes ya abiertos */
        uoarbol_json(array('ok' => true));
    }

    uoarbol_json(array('ok' => false, 'error' => 'op'), 400);
}
add_action('wp_ajax_uoarbol', 'uoarbol_ajax');
add_action('wp_ajax_nopriv_uoarbol', 'uoarbol_ajax');

/* ---------- Rutas ---------- */
add_action('template_redirect', function () {
    if (uoarbol_off()) { return; }
    $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    if (!preg_match('~^/arbol(?:/(ir/(\d+)|[a-z0-9]{6}))?/?$~', $path, $m)) { return; }
    global $wpdb;
    if (!empty($m[2])) {
        uoarbol_listo();
        $it = $wpdb->get_row($wpdb->prepare('SELECT id, url_af FROM ' . uoarbol_t('i') . " WHERE id=%d AND tipo='deseo'", (int) $m[2]), ARRAY_A);
        if (!$it || !$it['url_af']) { wp_safe_redirect(home_url('/arbol/')); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('i') . ' SET clics=clics+1 WHERE id=%d', $it['id'])); }
        nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        wp_redirect($it['url_af'], 302); exit;
    }
    $codigo = (isset($m[1]) && $m[1] !== '') ? $m[1] : '';
    $titulo = 'Crea tu árbol de regalos y deseos | UltraOfertas';
    $desc = 'Crea gratis tu árbol, pon tu lista de deseos y compártelo: tus amigos te dejan regalos con mensaje que se abren en Navidad, Reyes o la fecha que elijas.';
    if ($codigo !== '') {
        uoarbol_listo();
        $a = uoarbol_get($codigo);
        if ($a) { $titulo = 'El árbol de ' . $a['nombre'] . ' 🎄'; $desc = 'Déjale un regalo con mensaje a ' . $a['nombre'] . ' o regálale algo de su lista de deseos. Se abre el ' . wp_date('j \d\e F', (new DateTime($a['abre'], uoarbol_tz()))->getTimestamp()) . '.'; }
        else { $titulo = 'Árbol no encontrado | UltraOfertas'; }
    }
    status_header(200);
    header('Content-Type: text/html; charset=utf-8');
    if ($codigo !== '') { header('X-Robots-Tag: noindex, nofollow'); }
    echo uoarbol_pagina($codigo, $titulo, $desc);
    exit;
}, 0);

function uoarbol_pagina($codigo, $titulo, $desc) {
    $cfg = array('ajax' => admin_url('admin-ajax.php'), 'codigo' => $codigo, 'home' => home_url('/'), 'base' => home_url('/arbol/'),
        'tg' => function_exists('uoinv_link') ? uoinv_link('tg', 'arbol') : 'https://t.me/UltraOfertasMXCanal',
        'wa' => function_exists('uoinv_link') ? uoinv_link('wa', 'arbol') : 'https://whatsapp.com/channel/0029VbCc8bgG8l5Go9Di5l1Y');
    $logo = '';
    $lid = (int) get_theme_mod('custom_logo');
    if ($lid) { $logo = (string) wp_get_attachment_image_url($lid, 'medium'); }
    $og = (string) get_option('uoarbol_og', '');
    $html = uoarbol_html();
    return strtr($html, array(
        '%%TITULO%%' => esc_html($titulo), '%%DESC%%' => esc_attr($desc), '%%CANON%%' => esc_url(home_url($codigo !== '' ? '/arbol/' . $codigo . '/' : '/arbol/')),
        '%%ROBOTS%%' => $codigo !== '' ? 'noindex, nofollow' : 'index, follow', '%%OG%%' => $og !== '' ? '<meta property="og:image" content="' . esc_url($og) . '">' : '',
        '%%LOGO%%' => $logo !== '' ? '<img src="' . esc_url($logo) . '" alt="UltraOfertas" height="34">' : '<b>UltraOfertas</b>',
        '%%CFG%%' => wp_json_encode($cfg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
    ));
}

function uoarbol_html() {
    return <<<'HTML'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>%%TITULO%%</title>
<meta name="description" content="%%DESC%%">
<meta name="robots" content="%%ROBOTS%%">
<link rel="canonical" href="%%CANON%%">
<meta property="og:type" content="website">
<meta property="og:title" content="%%TITULO%%">
<meta property="og:description" content="%%DESC%%">
<meta property="og:url" content="%%CANON%%">
%%OG%%
<meta name="theme-color" content="#0d2a22">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--noche:#0d2a22;--noche2:#123a2f;--pino:#1f6b4f;--pino2:#2f8f68;--oro:#f2c14e;--oro2:#ffe08a;--rojo:#d64545;--crema:#fbf6ec;--papel:#fffdf8;--tinta:#22302b;--gris:#64706b;--borde:#e8e0cf}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{font-family:Nunito,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:var(--tinta);background:var(--crema);font-size:16.5px;line-height:1.55;overflow-x:hidden}
a{color:inherit}
button,input,select,textarea{font:inherit}
.top{background:var(--noche);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:10px 16px;gap:10px}
.top a{text-decoration:none;color:#fff;display:flex;align-items:center}
.top .mini{font-size:13.5px;opacity:.85;text-decoration:underline}
.wrap{max-width:980px;margin:0 auto;padding:0 16px}
h1,h2,h3{font-family:Fraunces,Georgia,serif;line-height:1.12;margin:0 0 10px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:14px;padding:14px 22px;font-weight:800;font-size:16.5px;cursor:pointer;text-decoration:none;transition:transform .12s,box-shadow .12s;line-height:1.2}
.btn:active{transform:scale(.98)}
.btn-oro{background:linear-gradient(135deg,var(--oro),var(--oro2));color:#3a2a00;box-shadow:0 10px 24px rgba(242,193,78,.35)}
.btn-rojo{background:linear-gradient(135deg,#e05a4f,var(--rojo));color:#fff;box-shadow:0 10px 24px rgba(214,69,69,.3)}
.btn-pino{background:var(--pino);color:#fff}
.btn-claro{background:#fff;color:var(--tinta);border:1.5px solid var(--borde)}
.btn-wa{background:#25D366;color:#fff}
.btn-sm{padding:9px 14px;font-size:14.5px;border-radius:11px}
.hero{background:radial-gradient(circle at 20% 0%,rgba(242,193,78,.18),transparent 45%),linear-gradient(170deg,var(--noche),var(--noche2));color:#fff;padding:34px 0 40px;position:relative;overflow:hidden}
.nieve{position:absolute;inset:0;pointer-events:none;overflow:hidden}
.nieve i{position:absolute;top:-10px;width:5px;height:5px;border-radius:50%;background:#fff;opacity:.7;animation:cae linear infinite}
@keyframes cae{to{transform:translateY(110vh) translateX(20px)}}
.hero h1{font-size:clamp(30px,6vw,50px);font-weight:900}
.hero h1 em{font-style:normal;color:var(--oro)}
.hero p.lead{font-size:clamp(16px,2.2vw,19px);opacity:.9;max-width:620px}
.grid2{display:grid;grid-template-columns:1.1fr .9fr;gap:30px;align-items:center}
.tarjeta{background:var(--papel);color:var(--tinta);border-radius:22px;padding:22px;box-shadow:0 18px 40px rgba(0,0,0,.18)}
.campo{display:block;margin-bottom:14px}
.campo span{display:block;font-weight:800;font-size:14.5px;margin-bottom:6px}
.campo input,.campo select,.campo textarea{width:100%;border:1.5px solid var(--borde);border-radius:12px;padding:12px 13px;background:#fff;color:var(--tinta);font-size:16px}
.campo input:focus,.campo select:focus,.campo textarea:focus{outline:none;border-color:var(--pino2);box-shadow:0 0 0 3px rgba(47,143,104,.15)}
.campo small{display:block;color:var(--gris);font-size:13px;margin-top:4px}
.campo small span{display:inline;font-weight:400;font-size:inherit;margin:0}
.ocs{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.ocs label{border:1.5px solid var(--borde);border-radius:12px;padding:10px 6px;text-align:center;cursor:pointer;font-weight:800;font-size:14px;background:#fff}
.ocs label small{display:block;font-weight:600;color:var(--gris);font-size:12px}
.ocs input{position:absolute;opacity:0;pointer-events:none}
.ocs input:checked+label{border-color:var(--pino2);background:#eaf6f0;box-shadow:0 0 0 3px rgba(47,143,104,.15)}
.err{color:#b3261e;font-weight:700;font-size:14.5px;min-height:1px}
.secc{padding:40px 0}
.secc h2{font-size:clamp(25px,4vw,34px);text-align:center}
.intro{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 26px}
.pasos{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.paso{background:var(--papel);border:1px solid var(--borde);border-radius:18px;padding:20px}
.paso b.n{display:inline-flex;width:38px;height:38px;border-radius:50%;background:var(--pino);color:#fff;align-items:center;justify-content:center;font-weight:900;margin-bottom:8px}
.paso h3{font-size:19px}
.paso p{margin:0;color:var(--gris);font-size:15px}
/* árbol */
.escena{position:relative;max-width:360px;margin:0 auto}
.escena svg{display:block;width:100%;height:auto}
.luz{animation:brilla 1.6s ease-in-out infinite}
.luz:nth-child(2n){animation-delay:.5s}.luz:nth-child(3n){animation-delay:1s}
@keyframes brilla{0%,100%{opacity:1}50%{opacity:.35}}
.cajas{display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-top:-6px;min-height:20px;padding:0 10px}
.caja{width:34px;height:30px;border-radius:5px;position:relative;box-shadow:0 4px 8px rgba(0,0,0,.25);animation:sube .5s both}
.caja:before{content:"";position:absolute;left:50%;top:0;bottom:0;width:6px;margin-left:-3px;background:rgba(255,255,255,.75)}
.caja:after{content:"";position:absolute;left:0;right:0;top:9px;height:6px;background:rgba(255,255,255,.75)}
@keyframes sube{from{opacity:0;transform:translateY(8px) scale(.8)}to{opacity:1;transform:none}}
.c-rojo{background:#d64545}.c-verde{background:#2f8f68}.c-azul{background:#3b6fd8}.c-dorado{background:#e0a92c}.c-morado{background:#8a4fd1}.c-rosa{background:#e2649a}
.cuenta{display:flex;justify-content:center;gap:8px;margin:14px 0 4px}
.cuenta div{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:12px;padding:8px 10px;min-width:62px;text-align:center}
.cuenta b{display:block;font-size:24px;font-weight:900;color:var(--oro2);font-variant-numeric:tabular-nums}
.cuenta small{font-size:11px;letter-spacing:.06em;opacity:.8}
.centro{text-align:center}
.acciones{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:16px}
/* lista de deseos */
.deseos{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px}
@media (max-width:520px){.deseos{grid-template-columns:1fr 1fr;gap:10px}.deseo .bt{flex-direction:column}.deseo h3{font-size:14px}}
.deseo{background:var(--papel);border:1px solid var(--borde);border-radius:18px;overflow:hidden;display:flex;flex-direction:column}
.deseo .im{aspect-ratio:1/1;background:#fff;display:flex;align-items:center;justify-content:center;border-bottom:1px solid var(--borde)}
.deseo .im img{max-width:88%;max-height:88%;object-fit:contain}
.deseo .im span{font-size:54px}
.deseo .cu{padding:12px 13px 14px;display:flex;flex-direction:column;gap:6px;flex:1}
.deseo h3{font-family:Nunito,sans-serif;font-size:15px;font-weight:800;line-height:1.3;margin:0}
.deseo .pr{font-weight:900;color:var(--pino);font-size:18px}
.deseo .ti{font-size:12.5px;color:var(--gris)}
.deseo .bt{display:flex;gap:6px;flex-wrap:wrap;margin-top:auto}
.deseo .bt .btn{flex:1}
.deseo.apartado{opacity:.62}
.sello{display:inline-block;background:#eaf6f0;color:var(--pino);font-weight:800;font-size:12.5px;border-radius:999px;padding:3px 10px}
.vacio{text-align:center;color:var(--gris);background:var(--papel);border:1.5px dashed var(--borde);border-radius:18px;padding:22px}
.ideas{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px}
.idea{background:#fff;border:1px solid var(--borde);border-radius:16px;overflow:hidden;text-decoration:none;display:flex;flex-direction:column}
.idea img{width:100%;aspect-ratio:1/1;object-fit:contain;background:#fff}
.idea div{padding:9px 10px 11px;font-size:13.5px;line-height:1.3}
.idea b{display:block;color:var(--pino);font-size:16px;margin-top:4px}
.idea i{font-style:normal;background:var(--rojo);color:#fff;border-radius:6px;padding:0 5px;font-size:12px;margin-left:4px}
.mensajes{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px}
.msj{background:var(--papel);border-radius:18px;padding:18px;border-top:6px solid var(--rojo);box-shadow:0 8px 20px rgba(0,0,0,.06);animation:sube .6s both;position:relative}
.msj p{margin:0 0 10px;white-space:pre-wrap;font-size:16px}
.msj .de{font-weight:800;color:var(--gris);font-size:14px}
.msj .x{position:absolute;right:10px;top:8px;background:none;border:0;color:var(--gris);cursor:pointer;font-size:13px;text-decoration:underline}
.panel{background:#fff7e0;border:1.5px solid #f0dca0;border-radius:18px;padding:18px;margin:18px 0}
.panel h3{font-size:20px}
.fila{display:flex;gap:8px;flex-wrap:wrap}
.fila input{flex:1;min-width:200px;border:1.5px solid var(--borde);border-radius:12px;padding:12px 13px;font-size:16px}
.prev{display:flex;gap:12px;align-items:center;background:#fff;border:1px solid var(--borde);border-radius:14px;padding:10px;margin-top:10px}
.prev img{width:64px;height:64px;object-fit:contain;flex:none}
.aviso{font-size:13px;color:var(--gris);text-align:center;margin:18px auto 0;max-width:720px}
.canales{background:linear-gradient(135deg,#0f3b2e,#123a52);color:#fff;border-radius:22px;padding:22px;text-align:center;margin:10px 0}
.canales p{opacity:.9;margin:0 0 14px}
.canales .acciones a{min-width:150px}
.tg{background:linear-gradient(135deg,#2AABEE,#1b7fb0);color:#fff}
.pie{background:var(--noche);color:#cfe0d8;padding:26px 0 40px;font-size:13.5px;text-align:center}
.pie a{color:#fff}
/* modal */
.modal{position:fixed;inset:0;background:rgba(7,20,16,.6);display:none;align-items:flex-end;justify-content:center;z-index:50;padding:0}
.modal.ver{display:flex}
.modal .caja-m{background:var(--papel);width:100%;max-width:520px;border-radius:22px 22px 0 0;padding:20px 18px calc(20px + env(safe-area-inset-bottom));max-height:92vh;overflow:auto;animation:sube .25s both}
.modal h3{font-size:22px}
.colores{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:8px}
.colores label{cursor:pointer}
.colores input{position:absolute;opacity:0}
.colores .caja{width:40px;height:36px;display:block;opacity:.55}
.colores input:checked+.caja{opacity:1;outline:3px solid var(--tinta);outline-offset:2px}
.toast{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);background:var(--tinta);color:#fff;border-radius:12px;padding:12px 18px;font-weight:700;z-index:60;display:none;max-width:90vw;text-align:center}
.oculto{display:none!important}
.dueno-bar{background:var(--oro2);color:#3a2a00;padding:10px 16px;font-weight:800;font-size:14.5px;text-align:center}
@media (min-width:700px){.modal{align-items:center}.modal .caja-m{border-radius:22px}}
@media (max-width:760px){.grid2,.pasos{grid-template-columns:1fr}.hero{padding:26px 0 32px}.cuenta div{min-width:56px}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>
<header class="top"><a href="/" aria-label="UltraOfertas">%%LOGO%%</a><a class="mini" href="/arbol/">Crear mi árbol</a></header>
<div id="app"></div>
<div class="modal" id="m-regalo" role="dialog" aria-modal="true" aria-labelledby="m-regalo-t">
 <div class="caja-m">
  <h3 id="m-regalo-t">🎁 Deja un regalo con mensaje</h3>
  <p style="color:var(--gris);margin:0 0 14px">Tu mensaje queda envuelto bajo el árbol y se abre el <b class="j-abre"></b>. Nadie lo puede leer antes.</p>
  <span style="font-weight:800;font-size:14.5px">Elige el color de tu regalo</span>
  <div class="colores" id="colores"></div>
  <label class="campo"><span>Tu nombre</span><input id="r-de" maxlength="40" placeholder="Ej. Tu tía Lupe" autocomplete="name"></label>
  <label class="campo"><span>Tu mensaje</span><textarea id="r-msg" rows="5" maxlength="600" placeholder="Escribe algo bonito…"></textarea><small><span id="r-cont">0</span>/600 · Sin enlaces</small></label>
  <div class="err" id="r-err"></div>
  <div class="acciones"><button class="btn btn-claro" data-cerrar>Cancelar</button><button class="btn btn-rojo" id="r-enviar">Envolver y dejar regalo</button></div>
 </div>
</div>
<div class="toast" id="toast"></div>
<footer class="pie"><div class="wrap">
 <p>Hecho con cariño por <a href="/">UltraOfertas.mx</a> · ofertas reales, revisadas todos los días.</p>
 <p>#Publicidad: los enlaces a tiendas de las listas de deseos son enlaces de afiliado; si alguien compra, UltraOfertas puede ganar una comisión sin costo extra para quien compra. Como afiliado de Amazon, gano por compras que cumplan los requisitos. Los precios son los del momento en que se agregó el deseo y pueden cambiar: confírmalos en la tienda.</p>
</div></footer>
<script>window.UOARBOL=%%CFG%%;</script>
<script>
(function(){
var C=window.UOARBOL, app=document.getElementById('app'), estado=null, clave='';
function $(s,r){return (r||document).querySelector(s)}
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function dinero(n){n=Number(n)||0;return '$'+n.toLocaleString('es-MX',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2})}
function toast(t){var x=$('#toast');x.textContent=t;x.style.display='block';clearTimeout(toast.t);toast.t=setTimeout(function(){x.style.display='none'},2800)}
function api(op,datos,post){
  var p=new URLSearchParams();p.set('action','uoarbol');p.set('op',op);
  for(var k in (datos||{})){p.set(k,datos[k])}
  var o=post?{method:'POST',body:p,headers:{'Content-Type':'application/x-www-form-urlencoded'}}:{};
  var u=C.ajax+(post?'':'?'+p.toString());
  return fetch(u,o).then(function(r){return r.json()}).catch(function(){return {ok:false,error:'Sin conexión. Intenta de nuevo.'}});
}
function guardaClave(cod,k){try{localStorage.setItem('uoarbol_'+cod,k)}catch(e){}}
function leeClave(cod){try{return localStorage.getItem('uoarbol_'+cod)||''}catch(e){return ''}}
function nieve(el){var n=window.innerWidth<600?18:34;for(var i=0;i<n;i++){var s=document.createElement('i');s.style.left=(Math.random()*100)+'%';s.style.animationDuration=(6+Math.random()*7)+'s';s.style.animationDelay=(-Math.random()*10)+'s';var z=(2+Math.random()*4);s.style.width=z+'px';s.style.height=z+'px';el.appendChild(s)}}
function arbolSVG(){
  var luces='',cols=['#ffe08a','#ff8a80','#8ad1ff','#ffffff','#ffd166'];
  var pts=[[150,80],[128,118],[172,112],[110,160],[150,150],[192,158],[96,206],[134,196],[170,200],[206,208],[86,250],[122,244],[160,248],[200,246],[226,252]];
  pts.forEach(function(p,i){luces+='<circle class="luz" cx="'+p[0]+'" cy="'+p[1]+'" r="5.5" fill="'+cols[i%cols.length]+'"/>'});
  return '<svg viewBox="0 0 300 300" role="img" aria-label="Árbol de Navidad"><defs><linearGradient id="gp" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3aa57a"/><stop offset="1" stop-color="#1f6b4f"/></linearGradient></defs>'+
  '<rect x="136" y="262" width="28" height="30" rx="4" fill="#7a4a2a"/>'+
  '<path d="M150 40 L215 130 L188 130 L240 200 L206 200 L262 272 L38 272 L94 200 L60 200 L112 130 L85 130 Z" fill="url(#gp)"/>'+
  '<path d="M96 196 Q150 222 206 198" stroke="#f2c14e" stroke-width="3" fill="none" opacity=".8"/><path d="M84 252 Q150 280 220 254" stroke="#f2c14e" stroke-width="3" fill="none" opacity=".8"/><path d="M112 128 Q150 146 188 130" stroke="#f2c14e" stroke-width="3" fill="none" opacity=".8"/>'+
  luces+'<path d="M150 14 l8 18 20 2 -15 13 5 20 -18 -10 -18 10 5 -20 -15 -13 20 -2z" fill="#f2c14e"/></svg>';
}
function cuenta(el,iso){
  var t=new Date(iso).getTime();
  function f(){var d=t-Date.now();if(d<=0){el.innerHTML='<div><b>🎉</b><small>¡YA!</small></div>';return}
    var D=Math.floor(d/864e5),H=Math.floor(d%864e5/36e5),M=Math.floor(d%36e5/6e4),S=Math.floor(d%6e4/1e3);
    el.innerHTML='<div><b>'+D+'</b><small>DÍAS</small></div><div><b>'+H+'</b><small>HRS</small></div><div><b>'+M+'</b><small>MIN</small></div><div><b>'+S+'</b><small>SEG</small></div>'}
  f();setInterval(f,1000);
}
function canalesHTML(){return '<div class="canales"><h3 style="font-family:Fraunces,serif">¿Buscas ideas de regalo con descuento real?</h3><p>Todos los días publicamos ofertas verificadas. Recíbelas gratis en tu celular.</p><div class="acciones"><a class="btn tg" href="'+esc(C.tg)+'" rel="nofollow">Telegram</a><a class="btn btn-wa" href="'+esc(C.wa)+'" rel="nofollow">WhatsApp</a></div></div>'}

/* ---------- Crear ---------- */
function pantallaCrear(){
  document.title='Crea tu árbol de regalos y deseos | UltraOfertas';
  app.innerHTML='<section class="hero"><div class="nieve" id="nv"></div><div class="wrap grid2">'+
  '<div><h1>Tu árbol de regalos <em>y deseos</em></h1><p class="lead">Crea tu árbol gratis, pon lo que te gustaría recibir y compártelo. Tus amigos te dejan regalos con mensaje que se abren en Navidad, en Día de Reyes o en la fecha que tú elijas… y saben exactamente qué regalarte.</p>'+
  '<div class="escena" style="max-width:260px">'+arbolSVG()+'<div class="cajas"><span class="caja c-rojo"></span><span class="caja c-dorado"></span><span class="caja c-azul"></span><span class="caja c-verde"></span><span class="caja c-rosa"></span></div></div></div>'+
  '<div class="tarjeta" id="crear"><h2 style="font-size:26px">Crea tu árbol</h2>'+
  '<label class="campo"><span>¿De quién es el árbol?</span><input id="c-nombre" maxlength="40" placeholder="Ej. Ana, La familia Pérez, Mateo"></label>'+
  '<span style="font-weight:800;font-size:14.5px;display:block;margin-bottom:6px">¿Cuándo se abren los regalos?</span>'+
  '<div class="ocs"><input type="radio" name="oc" id="oc1" value="navidad" checked><label for="oc1">🎄 Navidad<small>25 de diciembre</small></label><input type="radio" name="oc" id="oc2" value="reyes"><label for="oc2">👑 Reyes<small>6 de enero</small></label><input type="radio" name="oc" id="oc3" value="fecha"><label for="oc3">🎂 Otra fecha<small>cumple, aniversario…</small></label></div>'+
  '<label class="campo oculto" id="c-fecha-w" style="margin-top:12px"><span>Fecha</span><input type="date" id="c-fecha"></label>'+
  '<label class="campo" style="margin-top:12px"><span>Presupuesto sugerido para regalarte (opcional)</span><select id="c-tope"><option value="0">Sin tope</option><option value="200">Hasta $200</option><option value="300">Hasta $300</option><option value="500">Hasta $500</option><option value="800">Hasta $800</option><option value="1000">Hasta $1,000</option><option value="2000">Hasta $2,000</option></select><small>Sirve para sugerir ideas de regalo con descuento a tus invitados.</small></label>'+
  '<div class="err" id="c-err"></div><button class="btn btn-oro" id="c-btn" style="width:100%;margin-top:6px">Crear mi árbol gratis</button>'+
  '<p style="font-size:13px;color:var(--gris);margin:10px 0 0;text-align:center">Sin registro. Solo un nombre.</p></div></div></section>'+
  '<section class="secc"><div class="wrap"><h2>Así funciona</h2><p class="intro">Tres pasos y listo. Funciona en cualquier celular, sin instalar nada.</p><div class="pasos">'+
  '<div class="paso"><b class="n">1</b><h3>Crea tu árbol</h3><p>Ponle tu nombre y elige cuándo se abren los regalos: Navidad, Reyes o la fecha que quieras.</p></div>'+
  '<div class="paso"><b class="n">2</b><h3>Arma tu lista de deseos</h3><p>Pega el enlace de lo que te gustaría de Amazon, Mercado Libre u otra tienda. Nosotros sacamos la foto y el precio.</p></div>'+
  '<div class="paso"><b class="n">3</b><h3>Compártelo</h3><p>Mándalo por WhatsApp o redes. Te dejan mensajes que se abren en la fecha, o te regalan algo de tu lista. Pueden apartarlo para que no te repitan regalos, y tú no ves qué apartaron: sigue siendo sorpresa.</p></div>'+
  '</div></div></section><section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+'</div></section>';
  nieve($('#nv'));
  Array.prototype.forEach.call(document.querySelectorAll('input[name=oc]'),function(r){r.addEventListener('change',function(){$('#c-fecha-w').classList.toggle('oculto',r.value!=='fecha'||!r.checked)})});
  $('#c-btn').addEventListener('click',function(){
    var b=this,oc=$('input[name=oc]:checked').value;$('#c-err').textContent='';b.disabled=true;b.textContent='Creando…';
    api('crear',{nombre:$('#c-nombre').value,ocasion:oc,fecha:$('#c-fecha').value,tope:$('#c-tope').value},true).then(function(r){
      b.disabled=false;b.textContent='Crear mi árbol gratis';
      if(!r.ok){$('#c-err').textContent=r.error||'No se pudo crear.';return}
      guardaClave(r.codigo,r.clave);location.href=C.base+r.codigo+'/#k='+r.clave+'&nuevo=1';
    });
  });
}

/* ---------- Árbol ---------- */
function cargar(){return api('ver',{codigo:C.codigo,clave:clave}).then(function(r){if(!r.ok){app.innerHTML='<section class="secc"><div class="wrap centro"><h2>Este árbol no existe</h2><p class="intro">Revisa el enlace o crea el tuyo.</p><a class="btn btn-oro" href="'+C.base+'">Crear mi árbol</a></div></section>';return}estado=r;pinta()})}
function pinta(){
  var r=estado,link=r.url,nuevo=/nuevo=1/.test(location.hash);
  document.title='El árbol de '+r.nombre+' 🎄';
  var cajas='';r.regalos.forEach(function(g,i){cajas+='<span class="caja c-'+esc(g.icono||'rojo')+'" style="animation-delay:'+Math.min(i*40,1200)+'ms" title="Un regalo"></span>'});
  var oc=r.ocasion==='reyes'?'👑 Día de Reyes':(r.ocasion==='navidad'?'🎄 Navidad':'🎁 Su día');
  var h='';
  if(r.dueno){h+='<div class="dueno-bar">👑 Estás viendo tu árbol como dueño. Guarda tu enlace secreto para poder editarlo desde otro celular.</div>'}
  h+='<section class="hero"><div class="nieve" id="nv"></div><div class="wrap centro"><p style="margin:0 0 6px;font-weight:800;letter-spacing:.05em;opacity:.85">'+oc.toUpperCase()+'</p><h1>El árbol de <em>'+esc(r.nombre)+'</em></h1>'+
  '<div class="escena">'+arbolSVG()+'<div class="cajas" id="cajas">'+cajas+'</div></div>'+
  '<p style="margin:12px 0 0;font-size:17px"><b>'+r.regalos.length+'</b> '+(r.regalos.length===1?'regalo':'regalos')+' bajo el árbol · '+(r.abierto?'¡ya se abrieron!':'se abren el <b>'+esc(r.abre_txt)+'</b>')+'</p>'+
  (r.abierto?'':'<div class="cuenta" id="cuenta"></div>')+
  '<div class="acciones">'+(r.dueno?'<button class="btn btn-oro" data-compartir>📤 Compartir mi árbol</button><a class="btn btn-claro" href="#deseos" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">✨ Mi lista de deseos</a>':'<button class="btn btn-rojo" data-regalar>🎁 Dejar un regalo con mensaje</button>'+(r.deseos.length?'<a class="btn btn-oro" href="#deseos">✨ Ver su lista de deseos</a>':''))+'</div></div></section>';
  if(r.dueno){
    h+='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel'+(nuevo?'':' oculto')+'" id="p-nuevo"><h3>🎉 ¡Tu árbol está listo!</h3><p style="margin:0 0 10px">Este es tu <b>enlace secreto de dueño</b>: con él puedes editar tu lista desde cualquier celular. Guárdalo y no lo compartas.</p><div class="fila"><input readonly id="lk-dueno" value="'+esc(link+'#k='+clave)+'"><button class="btn btn-pino btn-sm" data-copiar="#lk-dueno">Copiar</button></div><p style="margin:12px 0 6px">Y este es el enlace para <b>compartir</b> con tu familia y amigos:</p><div class="fila"><input readonly id="lk-pub" value="'+esc(link)+'"><button class="btn btn-pino btn-sm" data-copiar="#lk-pub">Copiar</button></div><div class="acciones" style="justify-content:flex-start"><a class="btn btn-wa btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text='+encodeURIComponent('🎄 Déjame un regalo en mi árbol y mira mi lista de deseos: '+link)+'">Compartir por WhatsApp</a></div></div></div></section>';
  }
  h+='<section class="secc" id="deseos"><div class="wrap"><h2>✨ '+(r.dueno?'Tu lista de deseos':'La lista de deseos de '+esc(r.nombre))+'</h2><p class="intro">'+(r.dueno?'Pega el enlace de lo que te gustaría recibir. Tus invitados lo ven con foto y precio, y pueden apartarlo para no repetirse (tú no ves qué apartaron).':'Regálale algo que de verdad quiere. Si lo vas a comprar, apártalo para que nadie más lo repita: '+esc(r.nombre)+' no se entera.')+'</p>';
  if(r.dueno){h+='<div class="panel"><h3>Agregar un deseo</h3><div class="fila"><input id="d-url" type="url" inputmode="url" placeholder="Pega el enlace del producto (Amazon, Mercado Libre…)"><button class="btn btn-pino btn-sm" id="d-buscar">Buscar</button></div><div id="d-prev"></div><div class="err" id="d-err"></div></div>'}
  if(r.deseos.length){h+='<div class="deseos">';r.deseos.forEach(function(d){
    h+='<div class="deseo'+(d.apartado?' apartado':'')+'"><div class="im">'+(d.img?'<img loading="lazy" src="'+esc(d.img)+'" alt="">':'<span>🎁</span>')+'</div><div class="cu"><h3>'+esc(d.titulo)+'</h3>'+(d.precio>0?'<div class="pr">'+dinero(d.precio)+'</div>':'')+'<div class="ti">en '+esc(d.tienda)+'</div>'+
    (d.apartado?'<span class="sello">✔ Alguien ya lo apartó</span>':'')+'<div class="bt">'+
    (r.dueno?'<a class="btn btn-claro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Ver</a><button class="btn btn-claro btn-sm" data-quitar="'+d.id+'">Quitar</button>':
      '<a class="btn btn-oro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Regalar esto</a>'+(d.apartado?'<button class="btn btn-claro btn-sm" data-desapartar="'+d.id+'">Fui yo, liberar</button>':'<button class="btn btn-claro btn-sm" data-apartar="'+d.id+'">Apartar</button>'))+
    '</div></div></div>'});h+='</div>'}
  else{h+='<div class="vacio">'+(r.dueno?'Tu lista está vacía. Agrega lo que te gustaría recibir 👆':esc(r.nombre)+' todavía no ha puesto deseos. ¡Déjale un regalo con mensaje o mira estas ideas!')+'</div>'}
  h+='</div></section>';
  if(r.abierto&&r.dueno&&r.regalos.length){h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>💌 Los mensajes de tu árbol</h2><div class="mensajes">';r.regalos.forEach(function(g,i){h+='<div class="msj" style="border-top-color:var(--'+(g.icono==='verde'?'pino2':(g.icono==='dorado'?'oro':'rojo'))+');animation-delay:'+(i*90)+'ms">'+(r.dueno?'<button class="x" data-quitar="'+g.id+'">ocultar</button>':'')+'<p>'+esc(g.mensaje)+'</p><div class="de">— '+esc(g.de)+'</div></div>'});h+='</div></div></section>'}
  h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>🎁 ¿No sabes qué regalar?</h2><p class="intro">Ofertas reales con descuento, revisadas por UltraOfertas'+(r.tope?' — hasta '+dinero(r.tope):'')+'.</p><div class="ideas" id="ideas"><div class="vacio" style="grid-column:1/-1">Cargando ideas…</div></div>'+
  '<div class="acciones"><a class="btn btn-claro" href="/tarjetas-de-regalo-ultraofertas/">🎟️ Tarjetas de regalo</a><a class="btn btn-claro" href="/navidad/">🎄 Más regalos con descuento</a></div></div></section>';
  h+='<section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+(r.dueno?'':'<div class="centro" style="margin-top:18px"><a class="btn btn-oro" href="'+C.base+'">🎄 Crear mi propio árbol</a></div>')+'</div></section>';
  app.innerHTML=h;nieve($('#nv'));if(!r.abierto){cuenta($('#cuenta'),r.abre)}
  Array.prototype.forEach.call(document.querySelectorAll('.j-abre'),function(e){e.textContent=r.abre_txt});
  api('ideas',{tope:r.tope}).then(function(x){var el=$('#ideas');if(!el)return;if(!x.ok||!x.ideas.length){el.innerHTML='<div class="vacio" style="grid-column:1/-1">Mira las <a href="/">ofertas de hoy</a> en UltraOfertas.</div>';return}
    el.innerHTML=x.ideas.map(function(i){return '<a class="idea" href="'+esc(i.u)+'"><img loading="lazy" src="'+esc(i.img)+'" alt=""><div>'+esc(i.t)+'<b>'+dinero(i.p)+'<i>-'+i.d+'%</i></b></div></a>'}).join('')});
}
function compartir(){var r=estado,t='🎄 Déjame un regalo en mi árbol y mira mi lista de deseos: ';if(navigator.share){navigator.share({title:'El árbol de '+r.nombre,text:t,url:r.url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(t+r.url),'_blank')}}
function copiar(sel){var i=$(sel);i.select();try{navigator.clipboard.writeText(i.value).then(function(){toast('¡Copiado!')},function(){document.execCommand('copy');toast('¡Copiado!')})}catch(e){document.execCommand('copy');toast('¡Copiado!')}}
function modalRegalo(){var m=$('#m-regalo');var cs=['rojo','verde','azul','dorado','morado','rosa'];$('#colores').innerHTML=cs.map(function(c,i){return '<label><input type="radio" name="col" value="'+c+'"'+(i===0?' checked':'')+'><span class="caja c-'+c+'"></span></label>'}).join('');$('#r-err').textContent='';m.classList.add('ver');setTimeout(function(){$('#r-de').focus()},50)}
document.addEventListener('click',function(e){
  var t=e.target.closest('[data-regalar],[data-compartir],[data-copiar],[data-cerrar],[data-apartar],[data-desapartar],[data-quitar],#r-enviar,#d-buscar,#d-agregar');if(!t)return;
  if(t.hasAttribute('data-regalar')){modalRegalo()}
  else if(t.hasAttribute('data-compartir')){compartir()}
  else if(t.hasAttribute('data-copiar')){copiar(t.getAttribute('data-copiar'))}
  else if(t.hasAttribute('data-cerrar')){t.closest('.modal').classList.remove('ver')}
  else if(t.hasAttribute('data-apartar')||t.hasAttribute('data-desapartar')){var q=t.hasAttribute('data-desapartar');if(!q&&!confirm('¿Lo vas a regalar tú? Lo apartamos para que nadie más lo compre. '+estado.nombre+' no se entera.'))return;
    api('apartar',{codigo:C.codigo,id:t.getAttribute(q?'data-desapartar':'data-apartar'),quitar:q?1:''},true).then(function(r){if(r.ok){toast(q?'Listo, quedó libre otra vez':'¡Apartado! Nadie más lo va a repetir');cargar()}else{toast(r.error||'No se pudo')}})}
  else if(t.hasAttribute('data-quitar')){if(!confirm('¿Quitarlo de tu árbol?'))return;api('quitar',{codigo:C.codigo,clave:clave,id:t.getAttribute('data-quitar')},true).then(function(){cargar()})}
  else if(t.id==='r-enviar'){t.disabled=true;var col=$('input[name=col]:checked');api('regalo',{codigo:C.codigo,de:$('#r-de').value,mensaje:$('#r-msg').value,icono:col?col.value:'rojo'},true).then(function(r){t.disabled=false;if(!r.ok){$('#r-err').textContent=r.error||'No se pudo';return}$('#m-regalo').classList.remove('ver');$('#r-msg').value='';toast('🎁 ¡Tu regalo quedó bajo el árbol!');cargar()})}
  else if(t.id==='d-buscar'){var u=$('#d-url').value.trim();$('#d-err').textContent='';if(!/^https?:\/\//i.test(u)){$('#d-err').textContent='Pega un enlace que empiece con https://';return}t.disabled=true;t.textContent='Buscando…';
    api('producto',{codigo:C.codigo,clave:clave,url:u}).then(function(r){t.disabled=false;t.textContent='Buscar';if(!r.ok){$('#d-err').textContent=r.error||'No se pudo';return}
      $('#d-prev').innerHTML='<div class="prev">'+(r.img?'<img src="'+esc(r.img)+'" alt="">':'<span style="font-size:40px">🎁</span>')+'<div style="flex:1"><label class="campo" style="margin:0 0 6px"><span>Nombre</span><input id="d-tit" maxlength="200" value="'+esc(r.titulo)+'" placeholder="¿Qué es?"></label><div style="font-size:14px;color:var(--gris)">'+(r.precio>0?dinero(r.precio)+' · ':'')+esc(r.tienda)+'</div></div></div><div class="acciones" style="justify-content:flex-start"><button class="btn btn-oro btn-sm" id="d-agregar">Agregar a mi lista</button></div>'})}
  else if(t.id==='d-agregar'){t.disabled=true;api('deseo',{codigo:C.codigo,clave:clave,url:$('#d-url').value.trim(),titulo:$('#d-tit')?$('#d-tit').value:''},true).then(function(r){t.disabled=false;if(!r.ok){$('#d-err').textContent=r.error||'No se pudo';return}toast('✨ Agregado a tu lista');$('#d-url').value='';$('#d-prev').innerHTML='';cargar().then(function(){var d=$('#deseos');if(d)d.scrollIntoView()})})}
});
document.addEventListener('input',function(e){if(e.target.id==='r-msg'){$('#r-cont').textContent=e.target.value.length}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){var m=$('.modal.ver');if(m)m.classList.remove('ver')}});

if(!C.codigo){pantallaCrear();return}
var mk=location.hash.match(/k=([A-Za-z0-9]+)/);
if(mk){clave=mk[1];guardaClave(C.codigo,clave)}else{clave=leeClave(C.codigo)}
cargar().then(function(){if(/nuevo=1/.test(location.hash)&&history.replaceState){history.replaceState(null,'',location.pathname+'#k='+clave)}});
})();
</script>
</body>
</html>
HTML;
}

}
