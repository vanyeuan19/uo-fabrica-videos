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

define('UOARBOL_V', '3');
define('UOARBOL_MAX_DESEOS', 15);

function uoarbol_off() { return (bool) get_option('uoarbol_off'); }
function uoarbol_tz() { return wp_timezone(); }
function uoarbol_t($a) { global $wpdb; $m = array('i' => 'uoarbol_item', 'g' => 'uoarbol_grupo', 'p' => 'uoarbol_part'); return $wpdb->prefix . (isset($m[$a]) ? $m[$a] : 'uoarbol'); }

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
 correo varchar(120) NOT NULL DEFAULT '',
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
    dbDelta("CREATE TABLE " . uoarbol_t('g') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 codigo varchar(8) NOT NULL,
 clave char(64) NOT NULL,
 nombre varchar(60) NOT NULL,
 fecha datetime NOT NULL,
 tope int(11) NOT NULL DEFAULT 0,
 creado datetime NOT NULL,
 ip char(16) NOT NULL DEFAULT '',
 PRIMARY KEY  (id),
 UNIQUE KEY codigo (codigo)
) $c;");
    dbDelta("CREATE TABLE " . uoarbol_t('p') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 grupo_id bigint(20) unsigned NOT NULL,
 nombre varchar(40) NOT NULL,
 token varchar(16) NOT NULL,
 asignado bigint(20) unsigned NOT NULL DEFAULT 0,
 visto tinyint(1) NOT NULL DEFAULT 0,
 arbol varchar(8) NOT NULL DEFAULT '',
 creado datetime NOT NULL,
 PRIMARY KEY  (id),
 KEY grupo_id (grupo_id),
 UNIQUE KEY token (token)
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
function uoarbol_codigo_nuevo($t = 'a') {
    global $wpdb;
    $abc = 'abcdefghjkmnpqrstuvwxyz23456789';
    for ($i = 0; $i < 20; $i++) {
        $c = ''; for ($j = 0; $j < 6; $j++) { $c .= $abc[random_int(0, strlen($abc) - 1)]; }
        if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uoarbol_t($t) . ' WHERE codigo=%s', $c))) { return $c; }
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

/* Sorteo sin que nadie se toque a sí mismo (permutación sin puntos fijos) */
function uoarbol_sortear($gid) {
    global $wpdb; $tp = uoarbol_t('p');
    $ids = array_map('intval', $wpdb->get_col($wpdb->prepare("SELECT id FROM $tp WHERE grupo_id=%d ORDER BY id", $gid)));
    $n = count($ids); if ($n < 2) { return; }
    /* un ciclo único al azar: cada quien le regala al siguiente de una lista barajada (nunca a sí mismo, y no hay parejas cerradas si n>2) */
    $b = $ids; for ($i = $n - 1; $i > 0; $i--) { $j = random_int(0, $i); $t = $b[$i]; $b[$i] = $b[$j]; $b[$j] = $t; }
    for ($i = 0; $i < $n; $i++) { $wpdb->update($tp, array('asignado' => $b[($i + 1) % $n]), array('id' => $b[$i])); }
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

/* Buscar por palabras: ofertas del catálogo (últimos 90 días) y productos de Amazon (Creators API) */
function uoarbol_ref_post($id) {
    $p = get_post($id);
    if (!$p || $p->post_type !== 'post' || $p->post_status !== 'publish') { return null; }
    $num = function ($v) { return (float) preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) $v)); };
    $pr = $num(get_post_meta($id, 'rehub_offer_product_price', true)); $old = $num(get_post_meta($id, 'rehub_offer_product_price_old', true));
    $img = get_the_post_thumbnail_url($id, 'medium'); if (!$img) { return null; }
    $orig = (string) get_post_meta($id, '_uopm_product_url_orig', true);
    $dest = $orig !== '' ? $orig : (string) get_post_meta($id, 'rehub_offer_product_url', true);
    $h = preg_replace('~^www\.~', '', strtolower((string) parse_url($dest, PHP_URL_HOST))); $pt = explode('.', $h);
    $tienda = $h === '' ? '' : (strpos($h, 'amazon') !== false || $h === 'amzn.to' ? 'amazon' : (strpos($h, 'mercadoli') !== false || $h === 'meli.la' ? 'mercadolibre' : (count($pt) >= 2 ? $pt[count($pt) - 2] : $h)));
    return array('titulo' => html_entity_decode(get_the_title($p), ENT_QUOTES, 'UTF-8'), 'precio' => $pr, 'antes' => $old > $pr ? $old : 0, 'img' => $img, 'tienda' => $tienda,
        'url' => get_permalink($p), 'url_af' => $orig !== '' ? uoarbol_afiliado($orig) : add_query_arg('utm_source', 'arbol', get_permalink($p)));
}
function uoarbol_buscar($q) {
    $k = 'uoarbol_bq_' . md5(mb_strtolower($q));
    $c = get_transient($k);
    if (is_array($c)) { return $c; }
    $ofertas = array(); $amz = array();
    $wq = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 's' => $q, 'posts_per_page' => 20, 'no_found_rows' => true, 'orderby' => 'date', 'order' => 'DESC',
        'date_query' => array(array('after' => '90 days ago')), 'fields' => 'ids'));
    foreach ($wq->posts as $id) {
        $x = uoarbol_ref_post((int) $id);
        if (!$x || $x['precio'] <= 0) { continue; }
        $ref = 'p' . (int) $id; set_transient('uoarbol_ref_' . md5($ref), $x, 3 * HOUR_IN_SECONDS);
        $ofertas[] = array('ref' => $ref, 'titulo' => wp_trim_words($x['titulo'], 12, '…'), 'precio' => $x['precio'], 'dsc' => $x['antes'] > 0 ? (int) round(100 - $x['precio'] * 100 / $x['antes']) : 0, 'img' => $x['img'], 'tienda' => uoarbol_tienda_nombre($x['tienda']));
        if (count($ofertas) >= 6) { break; }
    }
    if (function_exists('ru_amazon_search_items')) {
        try { $r = ru_amazon_search_items($q, 10); } catch (\Throwable $e) { $r = false; }
        if (is_array($r)) {
            foreach ($r as $it) {
                if (!preg_match('~/(?:dp|gp/product)/([A-Z0-9]{10})~', (string) $it['url'], $mm)) { continue; }
                $pr = function_exists('uoan_num') ? uoan_num($it['price']) : (float) preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) $it['price']));
                $url = 'https://www.amazon.com.mx/dp/' . $mm[1];
                $x = array('titulo' => wp_strip_all_tags((string) $it['title']), 'precio' => $pr, 'img' => esc_url_raw($it['image']), 'tienda' => 'amazon', 'url' => $url, 'url_af' => uoarbol_afiliado($url));
                $ref = 'a' . $mm[1]; set_transient('uoarbol_ref_' . md5($ref), $x, 3 * HOUR_IN_SECONDS);
                $amz[] = array('ref' => $ref, 'titulo' => wp_trim_words($x['titulo'], 12, '…'), 'precio' => $pr, 'dsc' => 0, 'img' => $x['img'], 'tienda' => 'Amazon');
            }
        }
    }
    $out = array('ofertas' => $ofertas, 'amazon' => $amz);
    set_transient($k, $out, HOUR_IN_SECONDS);
    return $out;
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
        if (isset($_REQUEST['og'])) { update_option('uoarbol_og', esc_url_raw(wp_unslash($_REQUEST['og'])), false); }
        $ta = uoarbol_t('a'); $ti = uoarbol_t('i');
        uoarbol_json(array('ok' => true, 'off' => uoarbol_off(), 'arboles' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ta"),
            'intercambios' => (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uoarbol_t('g')), 'participantes' => (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uoarbol_t('p')),
            'deseos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='deseo'"), 'regalos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='regalo'"),
            'clics' => (int) $wpdb->get_var("SELECT COALESCE(SUM(clics),0) FROM $ti"), 'clics_tarjeta' => get_option('uoarbol_clics_tarjeta', array()), 'con_correo' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ta WHERE correo<>''"), 'tarjeta_url' => uoarbol_afiliado((string) get_option('uoarbol_tarjeta_url', 'https://www.amazon.com.mx/s?k=tarjeta+de+regalo+digital+amazon')), 'apartados' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE apartado=1"),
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
        $correo = sanitize_email((string) $R('correo'));
        if ($correo !== '' && (!is_email($correo) || !$R('acepto'))) { uoarbol_json(array('ok' => false, 'error' => is_email($correo) ? 'Marca la casilla para aceptar que tus invitados vean tu correo al regalarte una tarjeta.' : 'Revisa tu correo.')); }
        $codigo = uoarbol_codigo_nuevo(); if ($codigo === '') { uoarbol_json(array('ok' => false, 'error' => 'Intenta de nuevo.')); }
        $clave = wp_generate_password(20, false, false);
        $wpdb->insert(uoarbol_t('a'), array('codigo' => $codigo, 'clave' => hash('sha256', $clave . wp_salt('auth')), 'nombre' => $nombre, 'ocasion' => $oc,
            'abre' => $abre->format('Y-m-d H:i:s'), 'tope' => $tope, 'correo' => $correo, 'creado' => $ahora, 'ip' => uoarbol_ip()));
        if (!$wpdb->insert_id) { uoarbol_json(array('ok' => false, 'error' => 'No se pudo crear. Intenta de nuevo.')); }
        uoarbol_json(array('ok' => true, 'codigo' => $codigo, 'clave' => $clave, 'url' => home_url('/arbol/' . $codigo . '/')));
    }

    /* ---------- Intercambio / amigo secreto ---------- */
    if (strpos($op, 'i_') === 0) {
        $tg = uoarbol_t('g'); $tp = uoarbol_t('p');
        if ($op === 'i_crear') {
            if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
            if (!uoarbol_freno('icrear', 5, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Has creado varios intercambios seguidos. Intenta en un rato.')); }
            $nombre = uoarbol_txt($R('nombre'), 60); if (mb_strlen($nombre) < 2) { $nombre = 'Intercambio de regalos'; }
            $fecha = uoarbol_fecha_ocasion('fecha', $R('fecha'));
            if (!$fecha) { uoarbol_json(array('ok' => false, 'error' => 'Elige la fecha del intercambio (futura, máximo en un año).')); }
            $tope = max(0, min(100000, (int) $R('tope', 0)));
            $nom = array();
            foreach (preg_split('~[\r\n,;]+~', (string) $R('participantes')) as $x) { $x = uoarbol_txt($x, 40); if ($x !== '' && !in_array(mb_strtolower($x), array_map('mb_strtolower', $nom), true)) { $nom[] = $x; } }
            if (count($nom) < 3) { uoarbol_json(array('ok' => false, 'error' => 'Escribe al menos 3 participantes, uno por renglón, con nombres distintos.')); }
            if (count($nom) > 60) { uoarbol_json(array('ok' => false, 'error' => 'Máximo 60 participantes.')); }
            $codigo = uoarbol_codigo_nuevo('g'); if ($codigo === '') { uoarbol_json(array('ok' => false, 'error' => 'Intenta de nuevo.')); }
            $clave = wp_generate_password(20, false, false);
            $wpdb->insert($tg, array('codigo' => $codigo, 'clave' => hash('sha256', $clave . wp_salt('auth')), 'nombre' => $nombre, 'fecha' => $fecha->format('Y-m-d H:i:s'), 'tope' => $tope, 'creado' => $ahora, 'ip' => uoarbol_ip()));
            $gid = (int) $wpdb->insert_id; if (!$gid) { uoarbol_json(array('ok' => false, 'error' => 'No se pudo crear.')); }
            foreach ($nom as $n) { $wpdb->insert($tp, array('grupo_id' => $gid, 'nombre' => $n, 'token' => wp_generate_password(14, false, false), 'creado' => $ahora)); }
            uoarbol_sortear($gid);
            uoarbol_json(array('ok' => true, 'codigo' => $codigo, 'clave' => $clave, 'url' => home_url('/arbol/i/' . $codigo . '/')));
        }
        $g = preg_match('~^[a-z0-9]{6}$~', (string) $R('codigo')) ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $tg WHERE codigo=%s", $R('codigo')), ARRAY_A) : null;
        if (!$g) { uoarbol_json(array('ok' => false, 'error' => 'Este intercambio no existe.')); }
        $org = uoarbol_es_dueno($g, (string) $R('clave'));
        $fecha_txt = wp_date('l j \d\e F', (new DateTime($g['fecha'], uoarbol_tz()))->getTimestamp());
        $base = array('ok' => true, 'nombre' => $g['nombre'], 'fecha_txt' => $fecha_txt, 'tope' => (int) $g['tope'], 'url' => home_url('/arbol/i/' . $g['codigo'] . '/'));
        if ($op === 'i_org' || $op === 'i_resortear') {
            if (!$org) { uoarbol_json(array('ok' => false, 'error' => 'Este enlace no es el del organizador.')); }
            if ($op === 'i_resortear') {
                if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
                if ((int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $tp WHERE grupo_id=%d AND visto=1", $g['id']))) { uoarbol_json(array('ok' => false, 'error' => 'Ya alguien vio a su amigo secreto: no se puede volver a sortear.')); }
                uoarbol_sortear((int) $g['id']);
            }
            $ps = $wpdb->get_results($wpdb->prepare("SELECT nombre, token, visto, arbol FROM $tp WHERE grupo_id=%d ORDER BY id", $g['id']), ARRAY_A);
            $base['org'] = true;
            $base['participantes'] = array_map(function ($p) { return array('nombre' => $p['nombre'], 'token' => $p['token'], 'visto' => (bool) $p['visto'], 'lista' => $p['arbol'] !== ''); }, $ps);
            uoarbol_json($base);
        }
        $tok = (string) $R('token');
        $yo = preg_match('~^[A-Za-z0-9]{14}$~', $tok) ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $tp WHERE grupo_id=%d AND token=%s", $g['id'], $tok), ARRAY_A) : null;
        if (!$yo) { uoarbol_json(array('ok' => false, 'error' => 'Este enlace personal no es válido. Pídele el tuyo a quien organiza.')); }
        if ($op === 'i_yo') {
            if (!$yo['visto']) { $wpdb->update($tp, array('visto' => 1), array('id' => $yo['id'])); }
            $am = $wpdb->get_row($wpdb->prepare("SELECT nombre, arbol FROM $tp WHERE id=%d", $yo['asignado']), ARRAY_A);
            $base['yo'] = $yo['nombre']; $base['amigo'] = $am ? $am['nombre'] : '';
            $base['amigo_arbol'] = $am ? $am['arbol'] : ''; $base['mi_arbol'] = $yo['arbol'];
            uoarbol_json($base);
        }
        if ($op === 'i_milista') {
            if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
            if ($yo['arbol'] !== '') { uoarbol_json(array('ok' => true, 'codigo' => $yo['arbol'], 'existe' => true)); }
            $codigo = uoarbol_codigo_nuevo(); $clave = wp_generate_password(20, false, false);
            $wpdb->insert(uoarbol_t('a'), array('codigo' => $codigo, 'clave' => hash('sha256', $clave . wp_salt('auth')), 'nombre' => $yo['nombre'], 'ocasion' => 'fecha',
                'abre' => $g['fecha'], 'tope' => (int) $g['tope'], 'creado' => $ahora, 'ip' => uoarbol_ip()));
            if (!$wpdb->insert_id) { uoarbol_json(array('ok' => false, 'error' => 'No se pudo crear tu lista.')); }
            $wpdb->update($tp, array('arbol' => $codigo), array('id' => $yo['id']));
            uoarbol_json(array('ok' => true, 'codigo' => $codigo, 'clave' => $clave));
        }
        uoarbol_json(array('ok' => false, 'error' => 'op'), 400);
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
            'abierto' => $abierto, 'tope' => (int) $a['tope'], 'max' => UOARBOL_MAX_DESEOS, 'dueno' => $dueno, 'tarjeta' => $a['correo'] !== '', 'correo' => $dueno ? $a['correo'] : '', 'deseos' => $deseos, 'regalos' => $regalos, 'url' => home_url('/arbol/' . $a['codigo'] . '/')));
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

    if ($op === 'tarjeta') {
        /* el correo del dueño solo se entrega al pedirlo (no va en la página), con freno por IP */
        if ($a['correo'] === '') { uoarbol_json(array('ok' => false, 'error' => 'Este árbol no recibe tarjetas de regalo.')); }
        if (!uoarbol_freno('tarjeta', 20, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Intenta en un rato.')); }
        uoarbol_json(array('ok' => true, 'correo' => $a['correo'], 'ir' => home_url('/arbol/ir/tarjeta')));
    }
    if ($op === 'correo') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        $correo = sanitize_email((string) $R('correo'));
        if ($correo !== '' && (!is_email($correo) || !$R('acepto'))) { uoarbol_json(array('ok' => false, 'error' => is_email($correo) ? 'Marca la casilla para aceptar.' : 'Revisa tu correo.')); }
        $wpdb->update(uoarbol_t('a'), array('correo' => $correo), array('id' => $a['id']));
        uoarbol_json(array('ok' => true));
    }

    if ($op === 'producto') {
        if (!$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede agregar deseos.')); }
        if (!uoarbol_freno('prod', 30, 10 * MINUTE_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Espera un momento antes de buscar otro producto.')); }
        $p = uoarbol_producto($R('url'));
        if (!$p) { uoarbol_json(array('ok' => false, 'error' => 'Pega un enlace que empiece con https://')); }
        uoarbol_json(array('ok' => true, 'titulo' => $p['titulo'], 'precio' => $p['precio'], 'img' => $p['img'], 'tienda' => uoarbol_tienda_nombre($p['tienda'])));
    }

    if ($op === 'buscar') {
        if (!$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede buscar deseos.')); }
        $q = uoarbol_txt($R('q'), 60);
        if (mb_strlen($q) < 2) { uoarbol_json(array('ok' => false, 'error' => 'Escribe qué buscas, por ejemplo: bocina, audífonos, lego.')); }
        if (!uoarbol_freno('buscar', 30, 10 * MINUTE_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Espera un momento antes de buscar otra vez.')); }
        uoarbol_json(array('ok' => true) + uoarbol_buscar($q));
    }

    if ($op === 'deseo') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede agregar deseos.')); }
        $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='deseo'", $a['id']));
        if ($n >= UOARBOL_MAX_DESEOS) { uoarbol_json(array('ok' => false, 'error' => 'Tu lista ya tiene ' . UOARBOL_MAX_DESEOS . ' deseos, el máximo. Quita uno para agregar otro.')); }
        $ref = (string) $R('ref');
        if ($ref !== '') {
            $x = get_transient('uoarbol_ref_' . md5($ref));
            if (!is_array($x) && preg_match('~^p(\d+)$~', $ref, $mm)) { $x = uoarbol_ref_post((int) $mm[1]); }
            if (!is_array($x) && preg_match('~^a([A-Z0-9]{10})$~', $ref, $mm)) { $pp = uoarbol_producto('https://www.amazon.com.mx/dp/' . $mm[1]); if ($pp && $pp['titulo'] !== '') { $x = array('titulo' => $pp['titulo'], 'precio' => $pp['precio'], 'img' => $pp['img'], 'tienda' => 'amazon', 'url' => $pp['url_final'], 'url_af' => uoarbol_afiliado($pp['url_final'])); } }
            if (!is_array($x)) { uoarbol_json(array('ok' => false, 'error' => 'Ese producto ya no está disponible. Búscalo otra vez.')); }
            $wpdb->insert(uoarbol_t('i'), array('arbol_id' => $a['id'], 'tipo' => 'deseo', 'titulo' => mb_substr($x['titulo'], 0, 200), 'url' => $x['url'], 'url_af' => $x['url_af'],
                'img' => $x['img'], 'precio' => (float) $x['precio'], 'tienda' => $x['tienda'], 'mensaje' => '', 'creado' => $ahora, 'ip' => uoarbol_ip()));
            uoarbol_json(array('ok' => (bool) $wpdb->insert_id));
        }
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
    if (!preg_match('~^/arbol(?:/(ir/(\d+)|ir/tarjeta|[a-z0-9]{6}|intercambio|i/([a-z0-9]{6})))?/?$~', $path, $m)) { return; }
    global $wpdb;
    if (isset($m[1]) && $m[1] === 'ir/tarjeta') {
        $c = get_option('uoarbol_clics_tarjeta', array()); if (!is_array($c)) { $c = array(); } $d = current_time('Y-m-d');
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { $c[$d] = (isset($c[$d]) ? (int) $c[$d] : 0) + 1; if (count($c) > 60) { ksort($c); $c = array_slice($c, -60, null, true); } update_option('uoarbol_clics_tarjeta', $c, false); }
        nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        wp_redirect(uoarbol_afiliado((string) get_option('uoarbol_tarjeta_url', 'https://www.amazon.com.mx/s?k=tarjeta+de+regalo+digital+amazon')), 302); exit;
    }
    if (!empty($m[2])) {
        uoarbol_listo();
        $it = $wpdb->get_row($wpdb->prepare('SELECT id, url_af FROM ' . uoarbol_t('i') . " WHERE id=%d AND tipo='deseo'", (int) $m[2]), ARRAY_A);
        if (!$it || !$it['url_af']) { wp_safe_redirect(home_url('/arbol/')); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('i') . ' SET clics=clics+1 WHERE id=%d', $it['id'])); }
        nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        wp_redirect($it['url_af'], 302); exit;
    }
    $modo = 'arbol'; $grupo = '';
    if (isset($m[1]) && $m[1] === 'intercambio') { $modo = 'intercambio'; $m[1] = ''; }
    if (!empty($m[3])) { $modo = 'grupo'; $grupo = $m[3]; $m[1] = ''; }
    $codigo = (isset($m[1]) && $m[1] !== '') ? $m[1] : '';
    $titulo = 'Crea tu árbol de regalos y deseos | UltraOfertas';
    $desc = 'Crea gratis tu árbol, pon tu lista de deseos y compártelo: tus amigos te dejan regalos con mensaje que se abren en Navidad, Reyes o la fecha que elijas.';
    if ($codigo !== '') {
        uoarbol_listo();
        $a = uoarbol_get($codigo);
        if ($a) { $titulo = 'El árbol de ' . $a['nombre'] . ' 🎄'; $desc = 'Déjale un regalo con mensaje a ' . $a['nombre'] . ' o regálale algo de su lista de deseos. Se abre el ' . wp_date('j \d\e F', (new DateTime($a['abre'], uoarbol_tz()))->getTimestamp()) . '.'; }
        else { $titulo = 'Árbol no encontrado | UltraOfertas'; }
    }
    if ($modo === 'intercambio') { $titulo = 'Intercambio de regalos y amigo secreto gratis | UltraOfertas'; $desc = 'Organiza tu intercambio en 1 minuto: sorteo automático del amigo secreto, cada quien recibe su enlace por WhatsApp y ve la lista de deseos de quien le tocó.'; }
    if ($modo === 'grupo') {
        uoarbol_listo();
        $gg = $wpdb->get_row($wpdb->prepare('SELECT nombre FROM ' . uoarbol_t('g') . ' WHERE codigo=%s', $grupo), ARRAY_A);
        $titulo = $gg ? $gg['nombre'] . ' · Amigo secreto 🎁' : 'Intercambio no encontrado | UltraOfertas';
        $desc = 'Abre tu enlace personal para ver a quién le regalas y su lista de deseos.';
    }
    status_header(200);
    header('Content-Type: text/html; charset=utf-8');
    if ($codigo !== '' || $modo === 'grupo') { header('X-Robots-Tag: noindex, nofollow'); }
    echo uoarbol_pagina($codigo, $titulo, $desc, $modo, $grupo);
    exit;
}, 0);

function uoarbol_pagina($codigo, $titulo, $desc, $modo = 'arbol', $grupo = '') {
    $cfg = array('ajax' => admin_url('admin-ajax.php'), 'codigo' => $codigo, 'modo' => $modo, 'grupo' => $grupo, 'home' => home_url('/'), 'base' => home_url('/arbol/'),
        'tg' => function_exists('uoinv_link') ? uoinv_link('tg', 'arbol') : 'https://t.me/UltraOfertasMXCanal',
        'wa' => function_exists('uoinv_link') ? uoinv_link('wa', 'arbol') : 'https://whatsapp.com/channel/0029VbCc8bgG8l5Go9Di5l1Y');
    $logo = '';
    $lid = (int) get_theme_mod('custom_logo');
    if ($lid) { $logo = (string) wp_get_attachment_image_url($lid, 'medium'); }
    $og = (string) get_option('uoarbol_og', '');
    $html = uoarbol_html();
    return strtr($html, array(
        '%%TITULO%%' => esc_html($titulo), '%%DESC%%' => esc_attr($desc), '%%CANON%%' => esc_url(home_url($codigo !== '' ? '/arbol/' . $codigo . '/' : ($modo === 'intercambio' ? '/arbol/intercambio/' : ($modo === 'grupo' ? '/arbol/i/' . $grupo . '/' : '/arbol/')))),
        '%%ROBOTS%%' => ($codigo !== '' || $modo === 'grupo') ? 'noindex, nofollow' : 'index, follow', '%%OG%%' => $og !== '' ? '<meta property="og:image" content="' . esc_url($og) . '">' : '',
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
.nieve{position:absolute;inset:0;pointer-events:none;overflow:hidden;z-index:2}
.nieve-cv{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
.hero:before{content:"";position:absolute;inset:0;pointer-events:none;opacity:.8;background-image:radial-gradient(1.2px 1.2px at 12% 18%,#fff,transparent),radial-gradient(1px 1px at 28% 8%,#fff,transparent),radial-gradient(1.4px 1.4px at 44% 22%,#fff,transparent),radial-gradient(1px 1px at 63% 12%,#fff,transparent),radial-gradient(1.3px 1.3px at 78% 26%,#fff,transparent),radial-gradient(1px 1px at 90% 9%,#fff,transparent),radial-gradient(1.1px 1.1px at 6% 40%,#fff,transparent),radial-gradient(1px 1px at 95% 44%,#fff,transparent);animation:titila 4s ease-in-out infinite alternate}
.hero:after{content:"";position:absolute;right:7%;top:26px;width:54px;height:54px;border-radius:50%;background:radial-gradient(circle at 38% 38%,#fffbe8,#f3e3a8 60%,#e8d18a);box-shadow:0 0 40px 14px rgba(255,240,190,.18);pointer-events:none}
@keyframes titila{to{opacity:.35}}
.hero .wrap{position:relative;z-index:1}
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
.escena{position:relative;max-width:430px;margin:0 auto}
.escena svg{display:block;width:100%;height:auto;overflow:visible;transition:transform .35s ease-out;will-change:transform}
.arbol-mece{transform-origin:200px 396px;animation:mece 7s ease-in-out infinite}
@keyframes mece{0%,100%{transform:rotate(-1.1deg)}50%{transform:rotate(1.1deg)}}
.bombilla{animation:parpadea 1.6s ease-in-out infinite}
@keyframes parpadea{0%,100%{opacity:1}50%{opacity:.22}}
.bola{transform-box:fill-box;transform-origin:50% 0;animation:balancea 3.4s ease-in-out infinite}
@keyframes balancea{0%,100%{transform:rotate(-7deg)}50%{transform:rotate(7deg)}}
.estrella .halo{transform-box:fill-box;transform-origin:center;animation:late 2.4s ease-in-out infinite}
@keyframes late{0%,100%{transform:scale(.8);opacity:.75}50%{transform:scale(1.2);opacity:1}}
.rayos{transform-box:fill-box;transform-origin:center;animation:gira 14s linear infinite}
@keyframes gira{to{transform:rotate(360deg)}}
.regalo{cursor:pointer;outline:none}
.regalo .regalo-in{transform-box:fill-box;transform-origin:50% 100%;animation:aparece .55s cubic-bezier(.3,1.6,.5,1) both;animation-delay:var(--d)}
@keyframes aparece{from{transform:scale(.15);opacity:0}to{transform:none;opacity:1}}
.regalo .tapa{transition:transform .2s;transform-box:fill-box;transform-origin:30% 100%}
.regalo:hover .tapa,.regalo:focus-visible .tapa{transform:translateY(-4px)}
.regalo:focus-visible .regalo-in{filter:drop-shadow(0 0 4px #fff)}
.regalo.nuevo .regalo-in{animation:caeRegalo 1.1s cubic-bezier(.3,1.25,.5,1) both}
@keyframes caeRegalo{0%{transform:translateY(-340px) rotate(-14deg);opacity:0}55%{transform:translateY(0) rotate(5deg);opacity:1}75%{transform:translateY(-14px) rotate(-2deg)}100%{transform:none}}
.regalo.sacude .regalo-in{animation:sacude .6s both}
@keyframes sacude{0%,100%{transform:none}20%{transform:rotate(-9deg)}40%{transform:rotate(8deg)}60%{transform:rotate(-5deg)}80%{transform:rotate(3deg)}}
.abierto .regalo .tapa{animation:destapa .9s cubic-bezier(.3,1.4,.5,1) both;animation-delay:calc(var(--d) + .6s)}
@keyframes destapa{to{transform:translateY(-16px) rotate(-16deg)}}
.confeti{position:fixed;inset:0;pointer-events:none;z-index:70}
.burbuja{position:absolute;z-index:65;background:#fff;color:var(--tinta);font-weight:800;font-size:14.5px;padding:9px 13px;border-radius:12px;box-shadow:0 10px 24px rgba(0,0,0,.28);max-width:250px;text-align:center;animation:sube .2s both;transition:opacity .3s}
.burbuja.fuera{opacity:0}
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
.montos{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:12px;max-width:760px;margin:0 auto}
.monto{border:0;cursor:pointer;border-radius:16px;padding:18px 10px;color:#fff;background:linear-gradient(135deg,#232f3e,#37475a);box-shadow:0 10px 22px rgba(0,0,0,.18);text-align:center;transition:transform .12s;position:relative;overflow:hidden}
.monto:before{content:"";position:absolute;right:-18px;top:-18px;width:60px;height:60px;border-radius:50%;background:rgba(255,153,0,.35)}
.monto:hover{transform:translateY(-3px)}
.monto small{display:block;font-size:12px;opacity:.8;font-weight:700}
.monto b{display:block;font-size:26px;font-weight:900;color:#ff9900}
.res{margin-top:10px;grid-template-columns:repeat(auto-fill,minmax(138px,1fr));gap:10px}.res .idea div{font-size:13px}.res .idea{background:#fff}.res .idea .ti{display:block;font-size:12px;color:var(--gris);margin:2px 0 8px}.res .idea .btn{width:100%}
.res-t{font-family:Nunito,sans-serif;font-size:15px;margin:16px 0 0}
.cont-d{font-family:Nunito,sans-serif;font-size:13px;font-weight:800;color:var(--gris);margin-left:6px}
.pasos-t{margin:0 0 12px;padding-left:20px}.pasos-t li{margin-bottom:12px}
.lista-p{display:grid;gap:10px;max-width:760px;margin:0 auto}
.part{background:var(--papel);border:1px solid var(--borde);border-radius:16px;padding:12px 14px;display:grid;gap:8px;grid-template-columns:minmax(0,1fr)}
.part .fila input{flex:1 1 auto;width:0}
.part b{font-size:17px}.part small{display:block;color:var(--gris);font-size:13px}
.part .fila input{font-size:13px;padding:9px 10px}
.sobre{width:min(320px,86vw);height:190px;margin:10px auto 0;border-radius:18px;background:linear-gradient(135deg,#e2483f,#a92a24);box-shadow:0 18px 40px rgba(0,0,0,.35);cursor:pointer;position:relative;display:flex;align-items:center;justify-content:center;perspective:800px;animation:flota 3s ease-in-out infinite}
.sobre:before{content:"";position:absolute;left:0;right:0;top:0;height:50%;background:linear-gradient(160deg,#f06459,#c73a33);clip-path:polygon(0 0,100% 0,50% 100%);border-radius:18px 18px 0 0;transform-origin:top;transition:transform .6s}
.sobre:after{content:"🎁";position:absolute;font-size:44px;top:58px;transition:opacity .3s}
.sobre-in{position:relative;z-index:2;text-align:center;color:#fff}
.sobre-tap{display:block;font-weight:800;margin-top:96px;font-size:15px}
.sobre-nombre{display:none;font-family:Fraunces,Georgia,serif;font-size:clamp(30px,8vw,44px);font-weight:900;color:#fff}
.sobre.abierto{animation:none;background:linear-gradient(135deg,#f2c14e,#e09b16)}
.sobre.abierto:before{transform:rotateX(180deg);opacity:0}.sobre.abierto:after{opacity:0}
.sobre.abierto .sobre-tap{display:none}.sobre.abierto .sobre-nombre{display:block;animation:sube .5s both}
@keyframes flota{0%,100%{transform:translateY(0) rotate(-1deg)}50%{transform:translateY(-6px) rotate(1deg)}}
.nota-op{max-width:560px;margin:16px auto 0;font-size:14.5px;opacity:.9;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);border-radius:14px;padding:10px 14px}
.toast{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);background:var(--tinta);color:#fff;border-radius:12px;padding:12px 18px;font-weight:700;z-index:60;display:none;max-width:90vw;text-align:center}
.oculto{display:none!important}
.dueno-bar{background:var(--oro2);color:#3a2a00;padding:10px 16px;font-weight:800;font-size:14.5px;text-align:center}
@media (min-width:700px){.modal{align-items:center}.modal .caja-m{border-radius:22px}}
@media (max-width:760px){.hero:after{width:34px;height:34px;top:12px;right:12px}.grid2,.pasos{grid-template-columns:1fr}.hero{padding:26px 0 32px}.cuenta div{min-width:56px}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>
<header class="top"><a href="/" aria-label="UltraOfertas">%%LOGO%%</a><a class="mini" href="/arbol/">Crear mi árbol</a></header>
<div id="app"></div>
<div class="modal" id="m-regalo" role="dialog" aria-modal="true" aria-labelledby="m-regalo-t">
 <div class="caja-m">
  <h3 id="m-regalo-t">🎁 Deja un regalo con mensaje</h3>
  <p style="color:var(--gris);margin:0 0 14px">Tu mensaje queda envuelto bajo el árbol y se abre el <b class="j-abre"></b>. Es secreto: solo el dueño del árbol lo podrá leer, y nadie antes de esa fecha.</p>
  <span style="font-weight:800;font-size:14.5px">Elige el color de tu regalo</span>
  <div class="colores" id="colores"></div>
  <label class="campo"><span>Tu nombre</span><input id="r-de" maxlength="40" placeholder="Ej. Tu tía Lupe" autocomplete="name"></label>
  <label class="campo"><span>Tu mensaje</span><textarea id="r-msg" rows="5" maxlength="600" placeholder="Escribe algo bonito…"></textarea><small><span id="r-cont">0</span>/600 · Sin enlaces</small></label>
  <div class="err" id="r-err"></div>
  <div class="acciones"><button class="btn btn-claro" data-cerrar>Cancelar</button><button class="btn btn-rojo" id="r-enviar">Envolver y dejar regalo</button></div>
 </div>
</div>
<div class="modal" id="m-tarjeta" role="dialog" aria-modal="true"><div class="caja-m"></div></div>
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
/* ---------- Escena animada: árbol, luces, estrella, regalos 3D, nieve con profundidad ---------- */
var COLS={rojo:['#e2483f','#a92a24','#ffd166'],verde:['#2fa36f','#1c6b48','#ffe08a'],azul:['#3f78e0','#2449a3','#ffd166'],dorado:['#f0b630','#b57f10','#e2483f'],morado:['#9156db','#5f2ea3','#ffe08a'],rosa:['#ec6fa6','#b23b72','#ffffff']};
function rnd(i){var x=Math.sin(i*9301+49297)*233280;return x-Math.floor(x)}
function slotsRegalos(n){
  /* montón alrededor del tronco: filas de adelante hacia atrás, del centro a los lados */
  var filas=[{y:404,s:1,xs:[200,150,250,104,296,62,338]},{y:388,s:.86,xs:[176,226,128,272,86,314]},{y:374,s:.74,xs:[200,154,246,112,288]},{y:362,s:.64,xs:[178,222,136,264]}];
  var out=[];filas.forEach(function(f,fi){f.xs.forEach(function(x){out.push({x:x,y:f.y,s:f.s,f:fi})})});
  return out.slice(0,Math.max(0,n)); /* orden de llenado: adelante y al centro primero */
}
function regaloSVG(g,i,sl,extra){
  var c=COLS[g.icono]||COLS.rojo,w=(38+rnd(i)*16)*sl.s,h=(30+rnd(i+7)*18)*sl.s,x=sl.x-w/2,y=sl.y-h,t=Math.max(5,h*.22),cid='g'+i;
  return '<g class="regalo'+(extra||'')+'" data-i="'+i+'" tabindex="0" role="button" aria-label="Un regalo" style="--d:'+(i*70)+'ms">'+
   '<g class="regalo-in">'+
   '<ellipse cx="'+sl.x+'" cy="'+(sl.y+2)+'" rx="'+(w*.62)+'" ry="'+(4*sl.s)+'" fill="rgba(0,0,0,.28)"/>'+
   '<rect x="'+x+'" y="'+y+'" width="'+w+'" height="'+h+'" rx="3" fill="'+c[0]+'"/>'+
   '<rect x="'+(x+w*.62)+'" y="'+y+'" width="'+(w*.38)+'" height="'+h+'" rx="3" fill="'+c[1]+'" opacity=".55"/>'+
   '<rect x="'+(sl.x-3*sl.s)+'" y="'+y+'" width="'+(6*sl.s)+'" height="'+h+'" fill="'+c[2]+'"/>'+
   '<g class="tapa"><rect x="'+(x-3*sl.s)+'" y="'+(y-t)+'" width="'+(w+6*sl.s)+'" height="'+t+'" rx="2.5" fill="'+c[0]+'"/><rect x="'+(x-3*sl.s)+'" y="'+(y-t)+'" width="'+(w+6*sl.s)+'" height="'+(t*.4)+'" rx="2" fill="#fff" opacity=".22"/>'+
   '<rect x="'+(sl.x-3*sl.s)+'" y="'+(y-t)+'" width="'+(6*sl.s)+'" height="'+t+'" fill="'+c[2]+'"/>'+
   '<ellipse cx="'+(sl.x-7*sl.s)+'" cy="'+(y-t-3*sl.s)+'" rx="'+(8*sl.s)+'" ry="'+(5*sl.s)+'" fill="none" stroke="'+c[2]+'" stroke-width="'+(3*sl.s)+'" transform="rotate(-20 '+(sl.x-7*sl.s)+' '+(y-t-3*sl.s)+')"/>'+
   '<ellipse cx="'+(sl.x+7*sl.s)+'" cy="'+(y-t-3*sl.s)+'" rx="'+(8*sl.s)+'" ry="'+(5*sl.s)+'" fill="none" stroke="'+c[2]+'" stroke-width="'+(3*sl.s)+'" transform="rotate(20 '+(sl.x+7*sl.s)+' '+(y-t-3*sl.s)+')"/>'+
   '<circle cx="'+sl.x+'" cy="'+(y-t-1*sl.s)+'" r="'+(3.4*sl.s)+'" fill="'+c[2]+'"/></g></g></g>';
}
function escenaSVG(regalos,opt){
  opt=opt||{};regalos=regalos||[];
  var max=22,vis=regalos.slice(0,max);
  /* luces sobre las guirnaldas */
  var guir=[[[150,138],[250,150]],[[128,196],[272,210]],[[104,256],[296,272]],[[84,318],[316,332]]],luces='',k=0,lc=['#ffd36b','#ff7a6b','#7fd4ff','#fff3c4','#9dffb8'];
  guir.forEach(function(gr,gi){var n=6+gi*2;for(var j=0;j<=n;j++){var t=j/n,x=gr[0][0]+(gr[1][0]-gr[0][0])*t,y=gr[0][1]+(gr[1][1]-gr[0][1])*t+Math.sin(t*Math.PI)*14;
    luces+='<circle class="bombilla" cx="'+x.toFixed(1)+'" cy="'+y.toFixed(1)+'" r="4.2" fill="'+lc[k%5]+'" style="animation-delay:'+((k*137)%1600)+'ms"/>';k++}});
  var bolas='',bp=[[176,178,'#e2483f'],[230,236,'#f0b630'],[150,290,'#3f78e0'],[262,300,'#e2483f'],[196,330,'#9156db'],[214,120,'#3f78e0'],[124,244,'#f0b630'],[284,250,'#ec6fa6'],[110,352,'#2fa36f'],[296,360,'#f0b630']];
  bp.forEach(function(b,i){bolas+='<g class="bola" style="animation-delay:'+(i*300)+'ms"><line x1="'+b[0]+'" y1="'+(b[1]-14)+'" x2="'+b[0]+'" y2="'+(b[1]-8)+'" stroke="#d8c48a" stroke-width="1.4"/><circle cx="'+b[0]+'" cy="'+b[1]+'" r="8.5" fill="'+b[2]+'"/><circle cx="'+(b[0]-2.8)+'" cy="'+(b[1]-3)+'" r="2.6" fill="#fff" opacity=".7"/></g>'});
  /* el índice del regalo es su orden de llegada; se dibuja de atrás hacia adelante */
  var reg='',todos=slotsRegalos(max);
  vis.forEach(function(g,i){var s=todos[i];g._s=s});
  var porY=vis.map(function(g,i){return {g:g,i:i}}).sort(function(a,b){return a.g._s.f!==b.g._s.f?b.g._s.f-a.g._s.f:0});
  porY.forEach(function(o){reg+=regaloSVG(o.g,o.i,o.g._s,(opt.nuevo&&o.i===vis.length-1)?' nuevo':'')});
  var mas=regalos.length>max?'<g><rect x="318" y="392" width="64" height="26" rx="13" fill="rgba(0,0,0,.45)"/><text x="350" y="410" text-anchor="middle" fill="#fff" font-size="14" font-weight="800" font-family="Nunito,sans-serif">+'+(regalos.length-max)+'</text></g>':'';
  function capa(yTop,yBot,w,cl,cd){var l=200-w,r=200+w,ond='';var n=7;for(var j=0;j<n;j++){var x1=r-(2*w)*(j/n),x2=r-(2*w)*((j+1)/n),xm=(x1+x2)/2;ond+=' Q '+xm.toFixed(1)+' '+(yBot+12)+' '+x2.toFixed(1)+' '+yBot}
    return '<path d="M 200 '+yTop+' C '+(200+w*.35)+' '+(yTop+(yBot-yTop)*.45)+' '+(r-6)+' '+(yBot-14)+' '+r+' '+yBot+ond+' C '+(l+6)+' '+(yBot-14)+' '+(200-w*.35)+' '+(yTop+(yBot-yTop)*.45)+' 200 '+yTop+' Z" fill="url(#'+cl+')"/>'+
      '<path d="M 200 '+yTop+' C '+(200-w*.35)+' '+(yTop+(yBot-yTop)*.45)+' '+(l+6)+' '+(yBot-14)+' '+l+' '+yBot+' L 200 '+(yBot+6)+' Z" fill="'+cd+'" opacity=".22"/>'}
  return '<svg class="escena-svg" viewBox="0 0 400 440" role="img" aria-label="Árbol con '+regalos.length+' regalos">'+
  '<defs><linearGradient id="t1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4cc08a"/><stop offset="1" stop-color="#1d7a53"/></linearGradient>'+
  '<linearGradient id="t2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#43b47f"/><stop offset="1" stop-color="#18694a"/></linearGradient>'+
  '<radialGradient id="halo" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#fff6c8" stop-opacity=".95"/><stop offset=".35" stop-color="#ffd36b" stop-opacity=".45"/><stop offset="1" stop-color="#ffd36b" stop-opacity="0"/></radialGradient>'+
  '<radialGradient id="suelo" cx="50%" cy="0%" r="70%"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#cfe3ea"/></radialGradient>'+
  '<filter id="brillo" x="-80%" y="-80%" width="260%" height="260%"><feGaussianBlur stdDeviation="2.6" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter></defs>'+
  '<ellipse cx="200" cy="410" rx="190" ry="26" fill="url(#suelo)" opacity=".9"/>'+
  '<g class="arbol-mece">'+
   '<rect x="186" y="352" width="28" height="44" rx="5" fill="#6b3f22"/><rect x="186" y="352" width="10" height="44" fill="#000" opacity=".15"/>'+
   capa(196,372,150,'t2','#0d3b28')+capa(150,312,124,'t1','#0d3b28')+capa(104,252,98,'t2','#0d3b28')+capa(62,192,72,'t1','#0d3b28')+capa(34,134,46,'t2','#0d3b28')+
   '<g class="nieve-ramas" fill="#fff" opacity=".85"><path d="M60 370 q20 -6 40 0 q-20 4 -40 0z"/><path d="M300 372 q22 -6 40 0 q-22 4 -40 0z"/><path d="M90 310 q18 -5 36 0 q-18 4 -36 0z"/><path d="M276 312 q18 -5 36 0 q-18 4 -36 0z"/><path d="M118 250 q15 -4 30 0 q-15 3 -30 0z"/><path d="M254 252 q15 -4 30 0 q-15 3 -30 0z"/></g>'+
   guir.map(function(gr){return '<path d="M '+gr[0][0]+' '+gr[0][1]+' Q 200 '+((gr[0][1]+gr[1][1])/2+28)+' '+gr[1][0]+' '+gr[1][1]+'" stroke="#f2c14e" stroke-width="2.4" fill="none" stroke-dasharray="1 5" stroke-linecap="round" opacity=".9"/>'}).join('')+
   bolas+'<g filter="url(#brillo)">'+luces+'</g>'+
   '<g class="estrella"><circle cx="200" cy="30" r="40" fill="url(#halo)" class="halo"/><g class="rayos" stroke="#fff1b8" stroke-width="1.6" stroke-linecap="round" opacity=".8"><line x1="200" y1="-8" x2="200" y2="2"/><line x1="200" y1="58" x2="200" y2="68"/><line x1="162" y1="30" x2="172" y2="30"/><line x1="228" y1="30" x2="238" y2="30"/><line x1="174" y1="4" x2="180" y2="10"/><line x1="220" y1="50" x2="226" y2="56"/><line x1="226" y1="4" x2="220" y2="10"/><line x1="174" y1="56" x2="180" y2="50"/></g>'+
   '<path d="M200 8 l6.6 14.4 15.8 1.8 -11.8 10.6 3.4 15.6 -14 -8.2 -14 8.2 3.4 -15.6 -11.8 -10.6 15.8 -1.8z" fill="#ffd36b" stroke="#fff3c4" stroke-width="1.2"/></g>'+
  '</g>'+reg+mas+'</svg>';
}
function escenaJS(contenedor,opt){
  opt=opt||{};
  var svg=contenedor.querySelector('svg');
  /* tocar un regalo: se sacude y dice cuándo se abre */
  contenedor.addEventListener('click',function(e){var g=e.target.closest('.regalo');if(!g)return;
    g.classList.remove('sacude');void g.getBBox();g.classList.add('sacude');
    if(opt.alTocar)opt.alTocar(g,e)});
  contenedor.addEventListener('keydown',function(e){if((e.key==='Enter'||e.key===' ')&&e.target.closest('.regalo')){e.preventDefault();e.target.dispatchEvent(new MouseEvent('click',{bubbles:true}))}});
  /* inclinación suave con el dedo o el ratón */
  var hero=contenedor.closest('.hero')||contenedor;
  function mueve(x){if(!svg)return;var r=hero.getBoundingClientRect(),dx=((x-r.left)/r.width-.5);svg.style.transform='perspective(800px) rotateY('+(dx*8).toFixed(2)+'deg)';NIEVE.viento=dx*1.6}
  hero.addEventListener('pointermove',function(e){mueve(e.clientX)});
  hero.addEventListener('pointerleave',function(){if(svg)svg.style.transform='';NIEVE.viento=0});
}
/* nieve en canvas con 3 profundidades y viento */
var NIEVE={viento:0,on:false};
function nieveCanvas(el){
  if(!el)return;var cv=document.createElement('canvas');cv.className='nieve-cv';el.appendChild(cv);var cx=cv.getContext('2d'),W,H,dpr=Math.min(2,window.devicePixelRatio||1),ps=[];
  function tam(){W=el.clientWidth;H=el.clientHeight;cv.width=W*dpr;cv.height=H*dpr;cx.setTransform(dpr,0,0,dpr,0,0)}
  tam();window.addEventListener('resize',tam);
  var n=Math.round(Math.min(140,W*H/6500));
  for(var i=0;i<n;i++){var z=Math.random();ps.push({x:Math.random()*W,y:Math.random()*H,z:z,r:.8+z*2.6,v:.25+z*1.1,f:Math.random()*6.28})}
  if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches){ps.forEach(function(p){cx.beginPath();cx.fillStyle='rgba(255,255,255,'+(.35+p.z*.5)+')';cx.arc(p.x,p.y,p.r,0,6.28);cx.fill()});return}
  var vis=true;if('IntersectionObserver' in window){new IntersectionObserver(function(en){vis=en[0].isIntersecting}).observe(el)}
  (function paso(){requestAnimationFrame(paso);if(!vis||document.hidden)return;cx.clearRect(0,0,W,H);
    for(var i=0;i<ps.length;i++){var p=ps[i];p.f+=.012;p.y+=p.v;p.x+=Math.sin(p.f)*.35*p.z+NIEVE.viento*p.z;if(p.y>H+5){p.y=-5;p.x=Math.random()*W}if(p.x>W+5)p.x=-5;if(p.x<-5)p.x=W+5;
      cx.beginPath();cx.fillStyle='rgba(255,255,255,'+(.3+p.z*.6)+')';cx.arc(p.x,p.y,p.r,0,6.28);cx.fill()}})();
}
/* confeti al dejar un regalo */
function confeti(){
  if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  var cv=document.createElement('canvas');cv.className='confeti';document.body.appendChild(cv);var cx=cv.getContext('2d'),W=cv.width=innerWidth,H=cv.height=innerHeight,ps=[],cs=['#e2483f','#f0b630','#2fa36f','#3f78e0','#ec6fa6','#ffffff'];
  for(var i=0;i<130;i++){ps.push({x:W/2+(Math.random()-.5)*80,y:H*.45,vx:(Math.random()-.5)*12,vy:-Math.random()*13-4,a:Math.random()*6,va:(Math.random()-.5)*.4,c:cs[i%6],w:5+Math.random()*6,h:3+Math.random()*4})}
  var t0=Date.now();(function paso(){var t=Date.now()-t0;cx.clearRect(0,0,W,H);ps.forEach(function(p){p.vy+=.38;p.vx*=.99;p.x+=p.vx;p.y+=p.vy;p.a+=p.va;cx.save();cx.translate(p.x,p.y);cx.rotate(p.a);cx.fillStyle=p.c;cx.fillRect(-p.w/2,-p.h/2,p.w,p.h);cx.restore()});
    if(t<2600){requestAnimationFrame(paso)}else{cv.remove()}})();
}
function burbuja(g,texto){
  var old=document.querySelector('.burbuja');if(old)old.remove();
  var r=g.getBoundingClientRect(),b=document.createElement('div');b.className='burbuja';b.textContent=texto;document.body.appendChild(b);
  var x=Math.max(10,Math.min(innerWidth-b.offsetWidth-10,r.left+r.width/2-b.offsetWidth/2));b.style.left=x+'px';b.style.top=(r.top+scrollY-b.offsetHeight-10)+'px';
  setTimeout(function(){b.classList.add('fuera');setTimeout(function(){b.remove()},400)},2200);
}
/* ---------- Tarjetas de regalo de Amazon ---------- */
function montosTarjeta(tope){var m=[100,200,300,500,1000];if(tope>0){var f=m.filter(function(x){return x<=tope});if(!f.length)f=[100];return f}return m}
function tarjetaHTML(r){
  if(r.dueno){
    return '<div class="panel" id="p-correo"><h3>🎟️ Tarjetas de regalo de Amazon</h3>'+(r.correo?'<p style="margin:0 0 10px">Tus invitados pueden regalarte una tarjeta digital de Amazon. Les diremos que la manden a <b>'+esc(r.correo)+'</b>.</p><div class="acciones" style="justify-content:flex-start"><button class="btn btn-claro btn-sm" data-correo-quitar>Ya no quiero recibir tarjetas</button></div>':
      '<p style="margin:0 0 10px">¿Quieres que también puedan regalarte una tarjeta digital de Amazon? Pon el correo donde te gustaría recibirla.</p><div class="fila"><input id="o-correo" type="email" inputmode="email" placeholder="tu@correo.com" autocomplete="email"><button class="btn btn-pino btn-sm" id="o-correo-g">Guardar</button></div><label style="display:flex;gap:8px;align-items:flex-start;margin-top:8px;font-size:14px"><input type="checkbox" id="o-acepto" style="margin-top:3px"> Acepto que quien abra mi árbol y elija regalarme una tarjeta vea este correo para mandármela.</label>')+'<div class="err" id="o-err"></div></div>';
  }
  if(!r.tarjeta)return '';
  return '<section class="secc" style="padding-top:0" id="tarjetas"><div class="wrap"><h2>🎟️ Regálale una tarjeta de regalo</h2><p class="intro">Opcional. Si quieres darle algo y no sabes qué, una tarjeta digital de Amazon le llega a '+esc(r.nombre)+' a su correo y la usa en lo que quiera.</p>'+
   '<div class="montos">'+montosTarjeta(r.tope).map(function(m){return '<button class="monto" data-monto="'+m+'"><small>Tarjeta Amazon</small><b>'+dinero(m)+'</b></button>'}).join('')+'</div></div></section>';
}
function modalTarjeta(monto){
  var r=estado,m=$('#m-tarjeta');
  m.querySelector('.caja-m').innerHTML='<h3>🎟️ Tarjeta de regalo de '+dinero(monto)+'</h3><p style="color:var(--gris);margin:0 0 14px">Se compra en Amazon y le llega a '+esc(r.nombre)+' a su correo. Así de fácil:</p>'+
   '<ol class="pasos-t"><li><b>Copia su correo</b><div class="fila" style="margin-top:6px"><input readonly id="t-correo" value="Cargando…"><button class="btn btn-pino btn-sm" data-copiar="#t-correo">Copiar</button></div></li>'+
   '<li><b>En Amazon</b> elige la <b>tarjeta de regalo digital</b> (por correo electrónico), pon el monto de <b>'+dinero(monto)+'</b> y pega el correo en <b>«Para»</b>. Puedes escribir tu mensaje ahí mismo.</li>'+
   '<li><b>Paga</b> y listo: Amazon se la manda a su correo en la fecha que elijas.</li></ol>'+
   '<p style="font-size:13px;color:var(--gris);margin:0 0 12px">Amazon no permite que otro sitio llene ese formulario, por eso hay que pegar el correo. Tip: déjale también un regalo con mensaje en su árbol diciéndole que le mandaste una tarjeta 😉</p>'+
   '<div class="err" id="t-err"></div><div class="acciones"><button class="btn btn-claro" data-cerrar>Cerrar</button><a class="btn btn-oro" id="t-ir" href="'+C.base+'ir/tarjeta" target="_blank" rel="nofollow sponsored noopener">Ir a Amazon</a></div>';
  m.classList.add('ver');
  api('tarjeta',{codigo:C.codigo}).then(function(x){var i=$('#t-correo');if(!i)return;if(!x.ok){i.value='';$('#t-err').textContent=x.error||'No se pudo';return}i.value=x.correo});
}

/* ---------- Intercambio / amigo secreto ---------- */
function pantallaIntercambio(){
  document.title='Intercambio de regalos y amigo secreto gratis | UltraOfertas';
  var hoy=new Date(),f=new Date(hoy.getTime()+7*864e5),fs=f.toISOString().slice(0,10);
  app.innerHTML='<section class="hero"><div class="nieve" id="nv"></div><div class="wrap grid2"><div><h1>Intercambio de regalos <em>y amigo secreto</em></h1><p class="lead">Organiza tu intercambio en un minuto: escribe los nombres, nosotros sorteamos y cada quien recibe su enlace personal por WhatsApp. Ahí ve a quién le regala y su lista de deseos. Nadie se toca a sí mismo y nadie más se entera.</p>'+
  '<div class="escena" id="esc">'+escenaSVG([{icono:'azul'},{icono:'rojo'},{icono:'dorado'},{icono:'verde'},{icono:'morado'},{icono:'rosa'}])+'</div></div>'+
  '<div class="tarjeta"><h2 style="font-size:26px">Organiza tu intercambio</h2>'+
  '<label class="campo"><span>Nombre del intercambio</span><input id="i-nombre" maxlength="60" placeholder="Ej. Intercambio de la oficina, Navidad familia López"></label>'+
  '<label class="campo"><span>¿Cuándo es el intercambio?</span><input type="date" id="i-fecha" value="'+fs+'"></label>'+
  '<label class="campo"><span>Presupuesto por regalo</span><select id="i-tope"><option value="0">Sin tope</option><option value="200">Hasta $200</option><option value="300">Hasta $300</option><option value="500" selected>Hasta $500</option><option value="800">Hasta $800</option><option value="1000">Hasta $1,000</option><option value="1500">Hasta $1,500</option></select></label>'+
  '<label class="campo"><span>Participantes (uno por renglón)</span><textarea id="i-part" rows="7" placeholder="Ana\nBeto\nCarla\nDaniel"></textarea><small>Mínimo 3, máximo 60. Inclúyete si tú también participas.</small></label>'+
  '<div class="err" id="i-err"></div><button class="btn btn-oro" id="i-btn" style="width:100%">Sortear y crear enlaces</button></div></div></section>'+
  '<section class="secc"><div class="wrap"><h2>Así funciona</h2><div class="pasos"><div class="paso"><b class="n">1</b><h3>Escribe los nombres</h3><p>Pon el nombre del intercambio, la fecha, el presupuesto y quiénes participan.</p></div><div class="paso"><b class="n">2</b><h3>Manda los enlaces</h3><p>Cada participante tiene su enlace personal. Lo mandas por WhatsApp con un toque.</p></div><div class="paso"><b class="n">3</b><h3>Cada quien descubre a su amigo</h3><p>Ve a quién le regala, su lista de deseos e ideas con descuento dentro del presupuesto.</p></div></div></div></section>'+
  '<section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+'</div></section>';
  nieveCanvas($('#nv'));escenaJS($('#esc'),{});
  $('#i-btn').addEventListener('click',function(){var b=this;$('#i-err').textContent='';b.disabled=true;b.textContent='Sorteando…';
    api('i_crear',{nombre:$('#i-nombre').value,fecha:$('#i-fecha').value,tope:$('#i-tope').value,participantes:$('#i-part').value},true).then(function(r){b.disabled=false;b.textContent='Sortear y crear enlaces';
      if(!r.ok){$('#i-err').textContent=r.error||'No se pudo';return}guardaClave('g'+r.codigo,r.clave);location.href=C.base+'i/'+r.codigo+'/#k='+r.clave})});
}
function pantallaGrupo(){
  var mk=location.hash.match(/k=([A-Za-z0-9]+)/),mp=location.hash.match(/p=([A-Za-z0-9]+)/);
  var k=mk?mk[1]:'',p=mp?mp[1]:'';
  if(k)guardaClave('g'+C.grupo,k);
  if(!p){try{p=localStorage.getItem('uoarbol_p'+C.grupo)||''}catch(e){}}else{try{localStorage.setItem('uoarbol_p'+C.grupo,p)}catch(e){}}
  if(k||(!p&&leeClave('g'+C.grupo))){return grupoOrg(k||leeClave('g'+C.grupo))}
  if(p){return grupoYo(p)}
  app.innerHTML='<section class="secc"><div class="wrap centro"><h2>Abre tu enlace personal</h2><p class="intro">Este intercambio usa enlaces personales. Pídele el tuyo a quien lo organiza.</p><a class="btn btn-oro" href="'+C.base+'intercambio/">Organizar mi propio intercambio</a></div></section>';
}
function grupoOrg(k){
  api('i_org',{codigo:C.grupo,clave:k}).then(function(r){
    if(!r.ok){app.innerHTML='<section class="secc"><div class="wrap centro"><h2>'+esc(r.error||'No encontrado')+'</h2></div></section>';return}
    var vistos=r.participantes.filter(function(x){return x.visto}).length;
    var h='<div class="dueno-bar">👑 Vista del organizador. Guarda este enlace: solo tú ves la lista de enlaces personales.</div><section class="hero"><div class="nieve" id="nv"></div><div class="wrap centro"><h1>'+esc(r.nombre)+'</h1><p class="lead" style="margin:0 auto">📅 '+esc(r.fecha_txt)+(r.tope?' · 💸 hasta '+dinero(r.tope):'')+' · 👥 '+r.participantes.length+' participantes</p><p style="margin:14px 0 0"><b>'+vistos+'</b> de '+r.participantes.length+' ya vieron a su amigo secreto</p></div></section>';
    h+='<section class="secc"><div class="wrap"><h2>Manda a cada quien su enlace</h2><p class="intro">Cada enlace es personal y muestra solo a quién le regala esa persona. Aquí no se ve quién le toca a quién: no abras los enlaces de los demás para no arruinar la sorpresa.</p><div class="lista-p">';
    r.participantes.forEach(function(x,i){var u=r.url+'#p='+x.token;var t='🎁 '+x.nombre+', ya se hizo el sorteo de «'+r.nombre+'». Entra aquí para ver a quién le regalas (es solo para ti): '+u;
      h+='<div class="part"><div><b>'+esc(x.nombre)+'</b><small>'+(x.visto?'✅ Ya lo vio':'⏳ Aún no lo abre')+(x.lista?' · ✨ tiene lista':'')+'</small></div><div class="fila" style="flex-wrap:nowrap"><input readonly id="pl'+i+'" value="'+esc(u)+'" style="min-width:0"><button class="btn btn-claro btn-sm" data-copiar="#pl'+i+'">Copiar</button><a class="btn btn-wa btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text='+encodeURIComponent(t)+'">WhatsApp</a></div></div>'});
    h+='</div><div class="acciones">'+(vistos?'':'<button class="btn btn-claro" data-resortear>🔀 Volver a sortear</button>')+'</div></div></section><section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+'</div></section>';
    app.innerHTML=h;nieveCanvas($('#nv'));
    var b=$('[data-resortear]');if(b)b.addEventListener('click',function(){if(!confirm('¿Volver a sortear? Los enlaces siguen siendo los mismos.'))return;api('i_resortear',{codigo:C.grupo,clave:k},true).then(function(x){toast(x.ok?'🔀 Sorteo nuevo listo':(x.error||'No se pudo'));if(x.ok)grupoOrg(k)})});
  });
}
function grupoYo(p){
  api('i_yo',{codigo:C.grupo,token:p}).then(function(r){
    if(!r.ok){app.innerHTML='<section class="secc"><div class="wrap centro"><h2>'+esc(r.error||'No encontrado')+'</h2></div></section>';return}
    var h='<section class="hero"><div class="nieve" id="nv"></div><div class="wrap centro"><p style="margin:0 0 6px;font-weight:800;letter-spacing:.05em;opacity:.85">🎁 '+esc(r.nombre).toUpperCase()+'</p><h1>¡Hola, <em>'+esc(r.yo)+'</em>!</h1><p class="lead" style="margin:0 auto 18px">📅 '+esc(r.fecha_txt)+(r.tope?' · 💸 hasta '+dinero(r.tope):'')+'</p>'+
     '<div class="sobre" id="sobre" role="button" tabindex="0"><div class="sobre-in"><span class="sobre-tap">Toca para descubrir<br>a tu amigo secreto</span><span class="sobre-nombre">'+esc(r.amigo)+'</span></div></div><p style="opacity:.75;font-size:14px;margin-top:12px">🤫 Es secreto: no se lo digas a nadie.</p></div></section>';
    h+='<section class="secc"><div class="wrap"><h2>✨ Lo que quiere '+esc(r.amigo)+'</h2><div id="lista-amigo"><div class="vacio">'+(r.amigo_arbol?'Cargando su lista…':esc(r.amigo)+' todavía no ha hecho su lista de deseos. Mientras, mira estas ideas con descuento.')+'</div></div></div></section>';
    h+='<section class="secc" style="padding-top:0"><div class="wrap"><div class="panel centro"><h3>¿Y tú qué quieres recibir?</h3><p style="margin:0 0 12px">Arma tu lista de deseos para que a quien le tocaste sepa qué regalarte.</p><button class="btn btn-oro" id="mi-lista">'+(r.mi_arbol?'✨ Ver mi lista de deseos':'✨ Hacer mi lista de deseos')+'</button></div></div></section>';
    h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>🎁 Ideas'+(r.tope?' hasta '+dinero(r.tope):'')+'</h2><p class="intro">Ofertas reales con descuento, revisadas por UltraOfertas.</p><div class="ideas" id="ideas"></div></div></section><section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+'</div></section>';
    app.innerHTML=h;nieveCanvas($('#nv'));
    var s=$('#sobre');function abre(){if(s.classList.contains('abierto'))return;s.classList.add('abierto');setTimeout(confeti,350)}s.addEventListener('click',abre);s.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();abre()}});
    api('ideas',{tope:r.tope}).then(function(x){var el=$('#ideas');if(el&&x.ok)el.innerHTML=x.ideas.map(function(i){return '<a class="idea" href="'+esc(i.u)+'"><img loading="lazy" src="'+esc(i.img)+'" alt=""><div>'+esc(i.t)+'<b>'+dinero(i.p)+'<i>-'+i.d+'%</i></b></div></a>'}).join('')});
    if(r.amigo_arbol){api('ver',{codigo:r.amigo_arbol}).then(function(v){var el=$('#lista-amigo');if(!el||!v.ok)return;if(!v.deseos.length){el.innerHTML='<div class="vacio">'+esc(r.amigo)+' todavía no agrega deseos a su lista.</div>';return}
      el.innerHTML='<div class="deseos">'+v.deseos.map(function(d){return '<div class="deseo"><div class="im">'+(d.img?'<img loading="lazy" src="'+esc(d.img)+'" alt="">':'<span>🎁</span>')+'</div><div class="cu"><h3>'+esc(d.titulo)+'</h3>'+(d.precio>0?'<div class="pr">'+dinero(d.precio)+'</div>':'')+'<div class="ti">en '+esc(d.tienda)+'</div><div class="bt"><a class="btn btn-oro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Regalar esto</a></div></div></div>'}).join('')+'</div>'})}
    $('#mi-lista').addEventListener('click',function(){var b=this;if(r.mi_arbol){var k2=leeClave(r.mi_arbol);location.href=C.base+r.mi_arbol+'/'+(k2?'#k='+k2:'');return}
      b.disabled=true;api('i_milista',{codigo:C.grupo,token:p},true).then(function(x){b.disabled=false;if(!x.ok){toast(x.error||'No se pudo');return}if(x.clave){guardaClave(x.codigo,x.clave);location.href=C.base+x.codigo+'/#k='+x.clave+'&nuevo=1'}else{location.href=C.base+x.codigo+'/'}})});
  });
}
function buscarDeseos(q,b){
  b.disabled=true;b.textContent='Buscando…';$('#d-res').innerHTML='<div class="vacio" style="margin-top:10px">Buscando «'+esc(q)+'» en nuestras ofertas y en Amazon…</div>';
  api('buscar',{codigo:C.codigo,clave:clave,q:q}).then(function(r){b.disabled=false;b.textContent='Buscar';var el=$('#d-res');if(!el)return;
    if(!r.ok){el.innerHTML='';$('#d-err').textContent=r.error||'No se pudo';return}
    function cards(arr){return '<div class="ideas res">'+arr.map(function(i){return '<div class="idea"><img loading="lazy" src="'+esc(i.img)+'" alt=""><div>'+esc(i.titulo)+'<b>'+(i.precio>0?dinero(i.precio):'')+(i.dsc>0?'<i>-'+i.dsc+'%</i>':'')+'</b><span class="ti">'+esc(i.tienda)+'</span><button class="btn btn-oro btn-sm" data-ref="'+esc(i.ref)+'">➕ Agregar</button></div></div>'}).join('')+'</div>'}
    var h='';if(r.ofertas.length){h+='<h4 class="res-t">🔥 En nuestras ofertas (con descuento)</h4>'+cards(r.ofertas)}
    if(r.amazon.length){h+='<h4 class="res-t">📦 En Amazon</h4>'+cards(r.amazon)}
    if(!h){h='<div class="vacio" style="margin-top:10px">No encontramos «'+esc(q)+'». Prueba con otra palabra o pega el enlace del producto.</div>'}
    el.innerHTML=h});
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
  '<div><h1>Tu árbol de regalos <em>y deseos</em></h1><p class="lead">Crea tu árbol gratis y compártelo: tus amigos y familia te dejan mensajes secretos envueltos como regalo, que solo tú lees cuando se abre en Navidad, en Día de Reyes o en la fecha que elijas. Y si alguien quiere regalarte algo, verá tu lista de deseos.</p>'+
  '<div class="escena" id="esc">'+escenaSVG([{icono:'rojo'},{icono:'dorado'},{icono:'azul'},{icono:'verde'},{icono:'rosa'},{icono:'morado'},{icono:'rojo'},{icono:'dorado'}])+'</div></div>'+
  '<div class="tarjeta" id="crear"><h2 style="font-size:26px">Crea tu árbol</h2>'+
  '<label class="campo"><span>¿De quién es el árbol?</span><input id="c-nombre" maxlength="40" placeholder="Ej. Ana, La familia Pérez, Mateo"></label>'+
  '<span style="font-weight:800;font-size:14.5px;display:block;margin-bottom:6px">¿Cuándo se abren los regalos?</span>'+
  '<div class="ocs"><input type="radio" name="oc" id="oc1" value="navidad" checked><label for="oc1">🎄 Navidad<small>25 de diciembre</small></label><input type="radio" name="oc" id="oc2" value="reyes"><label for="oc2">👑 Reyes<small>6 de enero</small></label><input type="radio" name="oc" id="oc3" value="fecha"><label for="oc3">🎂 Otra fecha<small>cumple, aniversario…</small></label></div>'+
  '<label class="campo oculto" id="c-fecha-w" style="margin-top:12px"><span>Fecha</span><input type="date" id="c-fecha"></label>'+
  '<label class="campo" style="margin-top:12px"><span>Presupuesto sugerido para regalarte (opcional)</span><select id="c-tope"><option value="0">Sin tope</option><option value="200">Hasta $200</option><option value="300">Hasta $300</option><option value="500">Hasta $500</option><option value="800">Hasta $800</option><option value="1000">Hasta $1,000</option><option value="2000">Hasta $2,000</option></select><small>Sirve para sugerir ideas de regalo con descuento a tus invitados.</small></label>'+
  '<label class="campo"><span>Tu correo para recibir tarjetas de regalo (opcional)</span><input id="c-correo" type="email" inputmode="email" maxlength="120" placeholder="tu@correo.com" autocomplete="email"><small>Si lo pones, tus invitados podrán regalarte una tarjeta digital de Amazon: les diremos que la manden a este correo. No lo usamos para nada más.</small></label>'+
  '<label id="c-acepto-w" class="oculto" style="display:flex;gap:8px;align-items:flex-start;margin:-4px 0 12px;font-size:14px"><input type="checkbox" id="c-acepto" style="margin-top:3px"> Acepto que quien abra mi árbol y elija regalarme una tarjeta vea este correo para mandármela.</label>'+
  '<div class="err" id="c-err"></div><button class="btn btn-oro" id="c-btn" style="width:100%;margin-top:6px">Crear mi árbol gratis</button>'+
  '<p style="font-size:13px;color:var(--gris);margin:10px 0 0;text-align:center">Sin registro. Solo un nombre.</p></div></div></section>'+
  '<section class="secc"><div class="wrap"><h2>Así funciona</h2><p class="intro">Tres pasos y listo. Funciona en cualquier celular, sin instalar nada.</p><div class="pasos">'+
  '<div class="paso"><b class="n">1</b><h3>Crea tu árbol</h3><p>Ponle tu nombre y elige cuándo se abren los regalos: Navidad, Reyes o la fecha que quieras.</p></div>'+
  '<div class="paso"><b class="n">2</b><h3>Arma tu lista de deseos</h3><p>Pega el enlace de lo que te gustaría de Amazon, Mercado Libre u otra tienda. Nosotros sacamos la foto y el precio.</p></div>'+
  '<div class="paso"><b class="n">3</b><h3>Compártelo</h3><p>Mándalo por WhatsApp o redes. Te dejan mensajes secretos que solo tú lees cuando se abre el árbol. Si además quieren regalarte algo (siempre opcional), ven tu lista o te mandan una tarjeta.</p></div>'+
  '</div></div></section><section class="secc" style="padding-top:0"><div class="wrap"><div class="panel centro" style="background:#eef6ff;border-color:#cfe0f5"><h3>👥 ¿Organizas un intercambio o amigo secreto?</h3><p style="margin:0 0 12px">Escribe los nombres y nosotros sorteamos. Cada quien recibe su enlace por WhatsApp con su amigo secreto y su lista de deseos.</p><a class="btn btn-pino" href="'+C.base+'intercambio/">Organizar intercambio gratis</a></div></div></section><section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+'</div></section>';
  nieveCanvas($('#nv'));escenaJS($('#esc'),{alTocar:function(g){burbuja(g,'🎁 ¡Crea tu árbol y que te llenen de regalos!')}});
  $('#c-correo').addEventListener('input',function(){$('#c-acepto-w').classList.toggle('oculto',!this.value.trim())});
  Array.prototype.forEach.call(document.querySelectorAll('input[name=oc]'),function(r){r.addEventListener('change',function(){$('#c-fecha-w').classList.toggle('oculto',r.value!=='fecha'||!r.checked)})});
  $('#c-btn').addEventListener('click',function(){
    var b=this,oc=$('input[name=oc]:checked').value;$('#c-err').textContent='';b.disabled=true;b.textContent='Creando…';
    api('crear',{nombre:$('#c-nombre').value,ocasion:oc,fecha:$('#c-fecha').value,tope:$('#c-tope').value,correo:$('#c-correo').value.trim(),acepto:$('#c-acepto').checked?1:''},true).then(function(r){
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
  var oc=r.ocasion==='reyes'?'👑 Día de Reyes':(r.ocasion==='navidad'?'🎄 Navidad':'🎁 Su día');
  var h='';
  if(r.dueno){h+='<div class="dueno-bar">👑 Estás viendo tu árbol como dueño. Guarda tu enlace secreto para poder editarlo desde otro celular.</div>'}
  h+='<section class="hero"><div class="nieve" id="nv"></div><div class="wrap centro"><p style="margin:0 0 6px;font-weight:800;letter-spacing:.05em;opacity:.85">'+oc.toUpperCase()+'</p><h1>El árbol de <em>'+esc(r.nombre)+'</em></h1>'+
  '<div class="escena'+(r.abierto?' abierto':'')+'" id="esc">'+escenaSVG(r.regalos,{nuevo:window.UOARBOL_NUEVO})+'</div>'+
  '<p style="margin:12px 0 0;font-size:17px"><b>'+r.regalos.length+'</b> '+(r.regalos.length===1?'regalo':'regalos')+' bajo el árbol · '+(r.abierto?'¡ya se abrieron!':'se abren el <b>'+esc(r.abre_txt)+'</b>')+'</p>'+
  (r.abierto?'':'<div class="cuenta" id="cuenta"></div>')+
  '<div class="acciones">'+(r.dueno?'<button class="btn btn-oro" data-compartir>📤 Compartir mi árbol</button><a class="btn btn-claro" href="#deseos" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">✨ Mi lista de deseos</a>':'<button class="btn btn-rojo" data-regalar>🎁 Dejar un regalo con mensaje</button>'+(r.deseos.length?'<a class="btn btn-oro" href="#deseos">✨ Ver su lista de deseos</a>':'')+(r.tarjeta?'<a class="btn btn-claro" href="#tarjetas">🎟️ Regalar tarjeta</a>':''))+'</div>'+(r.dueno?'<p class="nota-op">💌 Lo más bonito de tu árbol son los mensajes secretos: solo tú los lees cuando se abra. Que te regalen algo de tu lista o una tarjeta siempre es opcional.</p>':'<p class="nota-op">💌 Lo principal es tu mensaje secreto: solo '+esc(r.nombre)+' lo podrá leer cuando se abra. Regalar algo de su lista o una tarjeta es totalmente opcional.</p>')+'</div></section>';
  if(r.dueno){
    h+='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel'+(nuevo?'':' oculto')+'" id="p-nuevo"><h3>🎉 ¡Tu árbol está listo!</h3><p style="margin:0 0 10px">Este es tu <b>enlace secreto de dueño</b>: con él puedes editar tu lista desde cualquier celular. Guárdalo y no lo compartas.</p><div class="fila"><input readonly id="lk-dueno" value="'+esc(link+'#k='+clave)+'"><button class="btn btn-pino btn-sm" data-copiar="#lk-dueno">Copiar</button></div><p style="margin:12px 0 6px">Y este es el enlace para <b>compartir</b> con tu familia y amigos:</p><div class="fila"><input readonly id="lk-pub" value="'+esc(link)+'"><button class="btn btn-pino btn-sm" data-copiar="#lk-pub">Copiar</button></div><div class="acciones" style="justify-content:flex-start"><a class="btn btn-wa btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text='+encodeURIComponent('🎄 Déjame un regalo en mi árbol y mira mi lista de deseos: '+link)+'">Compartir por WhatsApp</a></div></div></div></section>';
  }
  h+='<section class="secc" id="deseos"><div class="wrap"><h2>✨ '+(r.dueno?'Tu lista de deseos':'La lista de deseos de '+esc(r.nombre))+'</h2><p class="intro">'+(r.dueno?'Busca o pega lo que te gustaría recibir. Tus invitados lo ven con foto y precio, y si quieren regalarte algo pueden apartarlo para no repetirse (tú no ves qué apartaron). Es opcional para ellos: lo principal son sus mensajes.':'Opcional: si quieres además darle algo, aquí está lo que de verdad quiere. Si lo vas a comprar, apártalo para que nadie más lo repita: '+esc(r.nombre)+' no se entera.')+'</p>';
  if(r.dueno){var lleno=r.deseos.length>=r.max;h+='<div class="panel" id="p-deseo"><h3>Agregar un deseo <small class="cont-d">'+r.deseos.length+' de '+r.max+'</small></h3>'+(lleno?'<p style="margin:0">Tu lista está completa. Quita un deseo para agregar otro.</p>':'<form class="fila" id="d-form" autocomplete="off"><input id="d-url" type="search" enterkeyhint="search" placeholder="¿Qué te gustaría? Ej. bocina, audífonos, lego"><button class="btn btn-pino btn-sm" id="d-buscar" type="submit">Buscar</button></form><small style="display:block;color:var(--gris);font-size:13px;margin-top:6px">Busca por palabra en nuestras ofertas y en Amazon, o pega el enlace de cualquier tienda.</small><div id="d-res"></div><div id="d-prev"></div>')+'<div class="err" id="d-err"></div></div>'}
  if(r.dueno){h+=tarjetaHTML(r)}
  if(r.deseos.length){h+='<div class="deseos">';r.deseos.forEach(function(d){
    h+='<div class="deseo'+(d.apartado?' apartado':'')+'"><div class="im">'+(d.img?'<img loading="lazy" src="'+esc(d.img)+'" alt="">':'<span>🎁</span>')+'</div><div class="cu"><h3>'+esc(d.titulo)+'</h3>'+(d.precio>0?'<div class="pr">'+dinero(d.precio)+'</div>':'')+'<div class="ti">en '+esc(d.tienda)+'</div>'+
    (d.apartado?'<span class="sello">✔ Alguien ya lo apartó</span>':'')+'<div class="bt">'+
    (r.dueno?'<a class="btn btn-claro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Ver</a><button class="btn btn-claro btn-sm" data-quitar="'+d.id+'">Quitar</button>':
      '<a class="btn btn-oro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Regalar esto</a>'+(d.apartado?'<button class="btn btn-claro btn-sm" data-desapartar="'+d.id+'">Fui yo, liberar</button>':'<button class="btn btn-claro btn-sm" data-apartar="'+d.id+'">Apartar</button>'))+
    '</div></div></div>'});h+='</div>'}
  else{h+='<div class="vacio">'+(r.dueno?'Tu lista está vacía. Agrega lo que te gustaría recibir 👆':esc(r.nombre)+' todavía no ha puesto deseos. ¡Déjale un regalo con mensaje o mira estas ideas!')+'</div>'}
  h+='</div></section>';
  if(!r.dueno){h+=tarjetaHTML(r)}
  if(r.abierto&&r.dueno&&r.regalos.length){h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>💌 Los mensajes de tu árbol</h2><div class="mensajes">';r.regalos.forEach(function(g,i){h+='<div class="msj" style="border-top-color:var(--'+(g.icono==='verde'?'pino2':(g.icono==='dorado'?'oro':'rojo'))+');animation-delay:'+(i*90)+'ms">'+(r.dueno?'<button class="x" data-quitar="'+g.id+'">ocultar</button>':'')+'<p>'+esc(g.mensaje)+'</p><div class="de">— '+esc(g.de)+'</div></div>'});h+='</div></div></section>'}
  h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>🎁 ¿No sabes qué regalar?</h2><p class="intro">Ofertas reales con descuento, revisadas por UltraOfertas'+(r.tope?' — hasta '+dinero(r.tope):'')+'.</p><div class="ideas" id="ideas"><div class="vacio" style="grid-column:1/-1">Cargando ideas…</div></div>'+
  '<div class="acciones"><a class="btn btn-claro" href="/tarjetas-de-regalo-ultraofertas/">🎟️ Tarjetas de regalo</a><a class="btn btn-claro" href="/navidad/">🎄 Más regalos con descuento</a></div></div></section>';
  h+='<section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+(r.dueno?'':'<div class="centro" style="margin-top:18px"><a class="btn btn-oro" href="'+C.base+'">🎄 Crear mi propio árbol</a></div>')+'</div></section>';
  app.innerHTML=h;nieveCanvas($('#nv'));if(!r.abierto){cuenta($('#cuenta'),r.abre)}
  if(window.UOARBOL_Q&&$('#d-url')){$('#d-url').value=window.UOARBOL_Q;buscarDeseos(window.UOARBOL_Q,$('#d-buscar'))}window.UOARBOL_Q='';
  escenaJS($('#esc'),{alTocar:function(g){burbuja(g,r.abierto?(r.dueno?'💌 Tus mensajes están aquí abajo':'🎉 ¡Estos regalos ya se abrieron!'):'🔒 Envuelto hasta el '+r.abre_txt+'. Nadie lo puede abrir antes.')}});
  if(window.UOARBOL_NUEVO){window.UOARBOL_NUEVO=0;setTimeout(confeti,500);var e0=$('#esc');if(e0)e0.scrollIntoView({behavior:'smooth',block:'center'})}
  Array.prototype.forEach.call(document.querySelectorAll('.j-abre'),function(e){e.textContent=r.abre_txt});
  api('ideas',{tope:r.tope}).then(function(x){var el=$('#ideas');if(!el)return;if(!x.ok||!x.ideas.length){el.innerHTML='<div class="vacio" style="grid-column:1/-1">Mira las <a href="/">ofertas de hoy</a> en UltraOfertas.</div>';return}
    el.innerHTML=x.ideas.map(function(i){return '<a class="idea" href="'+esc(i.u)+'"><img loading="lazy" src="'+esc(i.img)+'" alt=""><div>'+esc(i.t)+'<b>'+dinero(i.p)+'<i>-'+i.d+'%</i></b></div></a>'}).join('')});
}
function compartir(){var r=estado,t='🎄 Déjame un regalo en mi árbol y mira mi lista de deseos: ';if(navigator.share){navigator.share({title:'El árbol de '+r.nombre,text:t,url:r.url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(t+r.url),'_blank')}}
function copiar(sel){var i=$(sel);i.select();try{navigator.clipboard.writeText(i.value).then(function(){toast('¡Copiado!')},function(){document.execCommand('copy');toast('¡Copiado!')})}catch(e){document.execCommand('copy');toast('¡Copiado!')}}
function modalRegalo(){var m=$('#m-regalo');var cs=['rojo','verde','azul','dorado','morado','rosa'];$('#colores').innerHTML=cs.map(function(c,i){return '<label><input type="radio" name="col" value="'+c+'"'+(i===0?' checked':'')+'><span class="caja c-'+c+'"></span></label>'}).join('');$('#r-err').textContent='';m.classList.add('ver');setTimeout(function(){$('#r-de').focus()},50)}
document.addEventListener('click',function(e){
  var t=e.target.closest('[data-regalar],[data-compartir],[data-copiar],[data-cerrar],[data-apartar],[data-desapartar],[data-quitar],[data-monto],[data-correo-quitar],[data-ref],#o-correo-g,#r-enviar,#d-buscar,#d-agregar');if(!t)return;
  if(t.hasAttribute('data-ref')){t.disabled=true;t.textContent='Agregando…';api('deseo',{codigo:C.codigo,clave:clave,ref:t.getAttribute('data-ref')},true).then(function(x){if(!x.ok){t.disabled=false;t.textContent='➕ Agregar';$('#d-err').textContent=x.error||'No se pudo';return}toast('✨ Agregado a tu lista');window.UOARBOL_Q=$('#d-url')?$('#d-url').value:'';cargar().then(function(){var d=$('#p-deseo');if(d)d.scrollIntoView({block:'start'})})});return}
  if(t.hasAttribute('data-monto')){modalTarjeta(+t.getAttribute('data-monto'));return}
  if(t.hasAttribute('data-correo-quitar')){if(!confirm('¿Ya no quieres recibir tarjetas? Quitamos tu correo del árbol.'))return;api('correo',{codigo:C.codigo,clave:clave,correo:''},true).then(function(){toast('Listo, quitamos tu correo');cargar()});return}
  if(t.id==='o-correo-g'){$('#o-err').textContent='';api('correo',{codigo:C.codigo,clave:clave,correo:$('#o-correo').value.trim(),acepto:$('#o-acepto').checked?1:''},true).then(function(x){if(!x.ok){$('#o-err').textContent=x.error||'No se pudo';return}toast('🎟️ Listo, ya pueden regalarte tarjetas');cargar()});return}
  if(t.hasAttribute('data-regalar')){modalRegalo()}
  else if(t.hasAttribute('data-compartir')){compartir()}
  else if(t.hasAttribute('data-copiar')){copiar(t.getAttribute('data-copiar'))}
  else if(t.hasAttribute('data-cerrar')){t.closest('.modal').classList.remove('ver')}
  else if(t.hasAttribute('data-apartar')||t.hasAttribute('data-desapartar')){var q=t.hasAttribute('data-desapartar');if(!q&&!confirm('¿Lo vas a regalar tú? Lo apartamos para que nadie más lo compre. '+estado.nombre+' no se entera.'))return;
    api('apartar',{codigo:C.codigo,id:t.getAttribute(q?'data-desapartar':'data-apartar'),quitar:q?1:''},true).then(function(r){if(r.ok){toast(q?'Listo, quedó libre otra vez':'¡Apartado! Nadie más lo va a repetir');cargar()}else{toast(r.error||'No se pudo')}})}
  else if(t.hasAttribute('data-quitar')){if(!confirm('¿Quitarlo de tu árbol?'))return;api('quitar',{codigo:C.codigo,clave:clave,id:t.getAttribute('data-quitar')},true).then(function(){cargar()})}
  else if(t.id==='r-enviar'){t.disabled=true;var col=$('input[name=col]:checked');api('regalo',{codigo:C.codigo,de:$('#r-de').value,mensaje:$('#r-msg').value,icono:col?col.value:'rojo'},true).then(function(r){t.disabled=false;if(!r.ok){$('#r-err').textContent=r.error||'No se pudo';return}$('#m-regalo').classList.remove('ver');$('#r-msg').value='';toast('🎁 ¡Tu regalo quedó bajo el árbol!');window.UOARBOL_NUEVO=1;cargar()})}
  else if(t.id==='d-buscar'){e.preventDefault();var u=$('#d-url').value.trim();$('#d-err').textContent='';$('#d-prev').innerHTML='';
    if(!/^https?:\/\//i.test(u)){if(u.length<2){$('#d-err').textContent='Escribe qué buscas, por ejemplo: bocina, audífonos, lego.';return}buscarDeseos(u,t);return}
    t.disabled=true;t.textContent='Buscando…';$('#d-res').innerHTML='';
    api('producto',{codigo:C.codigo,clave:clave,url:u}).then(function(r){t.disabled=false;t.textContent='Buscar';if(!r.ok){$('#d-err').textContent=r.error||'No se pudo';return}
      $('#d-prev').innerHTML='<div class="prev">'+(r.img?'<img src="'+esc(r.img)+'" alt="">':'<span style="font-size:40px">🎁</span>')+'<div style="flex:1"><label class="campo" style="margin:0 0 6px"><span>Nombre</span><input id="d-tit" maxlength="200" value="'+esc(r.titulo)+'" placeholder="¿Qué es?"></label><div style="font-size:14px;color:var(--gris)">'+(r.precio>0?dinero(r.precio)+' · ':'')+esc(r.tienda)+'</div></div></div><div class="acciones" style="justify-content:flex-start"><button class="btn btn-oro btn-sm" id="d-agregar">Agregar a mi lista</button></div>'})}
  else if(t.id==='d-agregar'){t.disabled=true;api('deseo',{codigo:C.codigo,clave:clave,url:$('#d-url').value.trim(),titulo:$('#d-tit')?$('#d-tit').value:''},true).then(function(r){t.disabled=false;if(!r.ok){$('#d-err').textContent=r.error||'No se pudo';return}toast('✨ Agregado a tu lista');$('#d-url').value='';$('#d-prev').innerHTML='';cargar().then(function(){var d=$('#deseos');if(d)d.scrollIntoView()})})}
});
document.addEventListener('input',function(e){if(e.target.id==='r-msg'){$('#r-cont').textContent=e.target.value.length}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){var m=$('.modal.ver');if(m)m.classList.remove('ver')}});

if(C.modo==='intercambio'){pantallaIntercambio();return}
if(C.modo==='grupo'){pantallaGrupo();return}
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
