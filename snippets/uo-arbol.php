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

define('UOARBOL_V', '22');
define('UOARBOL_MAX_DESEOS', 15);

/* Enlaces: con el subdominio activo (opción uoarbol_sub = 1) quedan como miarbol.ultraofertas.mx/<codigo> */
function uoarbol_sub_host() { return 'miarbol.' . preg_replace('~^www\.~', '', (string) parse_url(home_url(), PHP_URL_HOST)); }
function uoarbol_url($p = '') { return get_option('uoarbol_sub') ? 'https://' . uoarbol_sub_host() . '/' . ltrim($p, '/') : home_url('/arbol/' . ltrim($p, '/')); }
function uoarbol_off() { return (bool) get_option('uoarbol_off'); }
function uoarbol_tz() { return wp_timezone(); }
function uoarbol_t($a) { global $wpdb; $m = array('i' => 'uoarbol_item', 'g' => 'uoarbol_grupo', 'p' => 'uoarbol_part', 'm' => 'uoarbol_media', 'pg' => 'uoarbol_pago', 'inv' => 'uoarbol_inv'); return $wpdb->prefix . (isset($m[$a]) ? $m[$a] : 'uoarbol'); }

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
 tema varchar(12) NOT NULL DEFAULT '',
 musica varchar(12) NOT NULL DEFAULT '',
 bienvenida varchar(200) NOT NULL DEFAULT '',
 bien_rep tinyint(1) NOT NULL DEFAULT 0,
 estilo varchar(700) NOT NULL DEFAULT '',
 boda varchar(1500) NOT NULL DEFAULT '',
 privado tinyint(1) NOT NULL DEFAULT 0,
 tipo varchar(8) NOT NULL DEFAULT 'yo',
 codue varchar(1500) NOT NULL DEFAULT '',
 premium tinyint(1) NOT NULL DEFAULT 0,
 nivel tinyint(1) NOT NULL DEFAULT 0,
 pclave char(64) NOT NULL DEFAULT '',
 pentradas int(11) NOT NULL DEFAULT 0,
 visitas int(11) NOT NULL DEFAULT 0,
 creado datetime NOT NULL,
 ip char(16) NOT NULL DEFAULT '',
 usuario bigint(20) unsigned NOT NULL DEFAULT 0,
 ucla varchar(255) NOT NULL DEFAULT '',
 PRIMARY KEY  (id),
 UNIQUE KEY codigo (codigo),
 KEY usuario (usuario)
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
 caja varchar(16) NOT NULL DEFAULT '',
 emoji varchar(16) NOT NULL DEFAULT '',
 reto tinyint(3) unsigned NOT NULL DEFAULT 0,
 vivo tinyint(1) NOT NULL DEFAULT 0,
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
    dbDelta("CREATE TABLE " . uoarbol_t('inv') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 arbol_id bigint(20) unsigned NOT NULL,
 tk char(12) NOT NULL,
 nombre varchar(60) NOT NULL,
 tipo varchar(8) NOT NULL DEFAULT 'persona',
 cupo tinyint(3) unsigned NOT NULL DEFAULT 1,
 estado varchar(4) NOT NULL DEFAULT 'pend',
 van tinyint(3) unsigned NOT NULL DEFAULT 0,
 nota varchar(200) NOT NULL DEFAULT '',
 visto datetime NULL,
 resp datetime NULL,
 creado datetime NOT NULL,
 PRIMARY KEY  (id),
 UNIQUE KEY tk (tk),
 KEY arbol_id (arbol_id)
) $c;");
    dbDelta("CREATE TABLE " . uoarbol_t('pg') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 orden_id varchar(40) NOT NULL,
 arbol_id bigint(20) unsigned NOT NULL,
 monto decimal(8,2) NOT NULL DEFAULT 0,
 nivel tinyint(1) NOT NULL DEFAULT 0,
 estado varchar(16) NOT NULL DEFAULT 'creada',
 correo varchar(190) NOT NULL DEFAULT '',
 nota varchar(255) NOT NULL DEFAULT '',
 creado datetime NOT NULL,
 actualizado datetime NOT NULL,
 PRIMARY KEY  (id),
 UNIQUE KEY orden_id (orden_id),
 KEY arbol_id (arbol_id)
) $c;");
    dbDelta("CREATE TABLE " . uoarbol_t('m') . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 arbol_id bigint(20) unsigned NOT NULL,
 item_id bigint(20) unsigned NOT NULL DEFAULT 0,
 uso varchar(8) NOT NULL,
 mime varchar(40) NOT NULL,
 tam int(11) NOT NULL DEFAULT 0,
 tk char(16) NOT NULL,
 datos mediumblob NOT NULL,
 orden int(11) NOT NULL DEFAULT 0,
 nota varchar(90) NOT NULL DEFAULT '',
 enc varchar(20) NOT NULL DEFAULT '',
 ruta varchar(120) NOT NULL DEFAULT '',
 creado datetime NOT NULL,
 reportado tinyint(1) NOT NULL DEFAULT 0,
 revisado tinyint(1) NOT NULL DEFAULT 0,
 PRIMARY KEY  (id),
 KEY arbol_id (arbol_id),
 KEY reportado (reportado)
) $c;");
    if (!wp_next_scheduled('uoarbol_limpia')) { wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'uoarbol_limpia'); }
    update_option('uoarbol_db', UOARBOL_V, false);
}
function uoarbol_listo() { if (get_option('uoarbol_db') !== UOARBOL_V) { uoarbol_instalar(); } }

/* v32: la cabecera CF-Connecting-IP solo vale si quien conecta es Cloudflare; si no, cualquiera la inventa y se salta los topes de intentos */
function uoarbol_de_cf($ip) {
    $r = array('173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22', '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32');
    $b = @inet_pton($ip); if ($b === false) { return false; }
    foreach ($r as $c) { list($red, $n) = explode('/', $c); $rb = @inet_pton($red); if ($rb === false || strlen($rb) !== strlen($b)) { continue; } $n = (int) $n; $by = intdiv($n, 8); $bi = $n % 8;
        if (strncmp($b, $rb, $by) !== 0) { continue; } if ($bi === 0) { return true; } $m = chr((0xff << (8 - $bi)) & 0xff); if ((($b[$by] ^ $rb[$by]) & $m) === chr(0)) { return true; } }
    return false;
}
function uoarbol_ip() { $ra = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''; $ip = (!empty($_SERVER['HTTP_CF_CONNECTING_IP']) && uoarbol_de_cf($ra)) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : $ra; return substr(hash('sha256', $ip . wp_salt('nonce')), 0, 16); }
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
/* Árbol privado: solo entra quien sabe la contraseña. La contraseña se guarda como hash; el permiso de entrada (acc) cambia solo si cambia la contraseña. */
function uoarbol_pw($codigo, $pw) { return hash('sha256', 'pw|' . $codigo . '|' . mb_strtolower(trim((string) $pw)) . wp_salt('auth')); }
function uoarbol_acc($a) { return substr(hash_hmac('sha256', 'acc|' . $a['id'] . '|' . $a['pclave'], wp_salt('auth')), 0, 32); }
/* ---- v11: premium opcional y libro de recuerdos. Cobro con la misma app de PayPal del snippet 415 (uopp_*), en MXN, verificado en el servidor ---- */
/* v26: paquetes de recuerdo de boda (1 basico, 2 medio, 3 premium); subir de paquete paga la diferencia */
function uoarbol_boda_precios() { return array(1 => max(1, (int) get_option('uoarbol_boda_p1', 99)), 2 => max(1, (int) get_option('uoarbol_boda_p2', 149)), 3 => max(1, (int) get_option('uoarbol_boda_p3', 199))); }
function uoarbol_boda_n($n) { $x = array(1 => 'Básico', 2 => 'Medio', 3 => 'Premium'); return isset($x[$n]) ? $x[$n] : ''; }
function uoarbol_precio() { return max(1, (int) get_option('uoarbol_precio', 49)); }
function uoarbol_pp_ok() { return function_exists('uopp_listo') && function_exists('uopp_api') && uopp_listo() && !get_option('uoarbol_pp_off'); }
function uoarbol_pp_cliente() { if (function_exists('uocaja_paypal')) { $x = (string) uocaja_paypal(); if ($x !== '') { return $x; } } return function_exists('uopp_conf') ? (string) uopp_conf()['id'] : ''; }
function uoarbol_pp_procesa($oid, $orden, $via) {
    global $wpdb; $t = uoarbol_t('pg'); $ahora = current_time('mysql');
    $fila = $wpdb->get_row($wpdb->prepare("SELECT p.*, a.codigo, a.nombre, a.tipo FROM $t p JOIN " . uoarbol_t('a') . " a ON a.id=p.arbol_id WHERE p.orden_id=%s", $oid), ARRAY_A);
    if (!$fila) { return array('ok' => 0, 'msg' => 'desconocida'); }
    if ($fila['estado'] === 'procesada') { return array('ok' => 1, 'msg' => 'ya'); }
    $lock = 'uoar_lock_' . $oid; if (get_transient($lock)) { return array('ok' => 1, 'msg' => 'en_curso'); } set_transient($lock, 1, 60);
    $pu = isset($orden['purchase_units'][0]) ? $orden['purchase_units'][0] : array(); $cap = isset($pu['payments']['captures'][0]) ? $pu['payments']['captures'][0] : array();
    $st = isset($orden['status']) ? $orden['status'] : ''; $cst = isset($cap['status']) ? $cap['status'] : '';
    $val = isset($cap['amount']['value']) ? (float) $cap['amount']['value'] : 0; $cur = isset($cap['amount']['currency_code']) ? $cap['amount']['currency_code'] : '';
    $cid = isset($pu['custom_id']) ? $pu['custom_id'] : ''; $pye = isset($pu['payee']['email_address']) ? strtolower($pu['payee']['email_address']) : '';
    $cor = isset($orden['payer']['email_address']) ? sanitize_email($orden['payer']['email_address']) : '';
    $upd = array('actualizado' => $ahora, 'correo' => $cor);
    if ($st !== 'COMPLETED' || $cst !== 'COMPLETED') {
        $upd['estado'] = $cst === 'PENDING' ? 'pendiente' : 'no_pagada'; $upd['nota'] = substr('PayPal ' . $st . '/' . $cst . ' via ' . $via, 0, 250);
        $wpdb->update($t, $upd, array('id' => $fila['id'])); delete_transient($lock);
        if ($cst === 'PENDING' && function_exists('uopp_avisa')) { uopp_avisa('Pago de árbol retenido en PayPal', "La orden $oid del árbol {$fila['codigo']} quedó PENDIENTE en PayPal (por ejemplo, por aceptar pagos en pesos). No se activó nada todavía.", true); }
        return array('ok' => 0, 'msg' => 'no_completada');
    }
    $cuadra = abs($val - (float) $fila['monto']) < 0.01 && $cur === 'MXN' && $cid === 'ar|' . $fila['codigo'] && ($pye === '' || !function_exists('uopp_payee') || $pye === uopp_payee());
    if (!$cuadra) {
        $upd['estado'] = 'revisar'; $upd['nota'] = substr("No cuadra: $val $cur, ref $cid, payee $pye", 0, 250);
        $wpdb->update($t, $upd, array('id' => $fila['id'])); delete_transient($lock);
        if (function_exists('uopp_avisa')) { uopp_avisa('Pago de árbol que NO cuadra', "Orden $oid
" . $upd['nota'] . "
Árbol: {$fila['codigo']}
No se activó nada. Decide tú.", true); }
        return array('ok' => 0, 'msg' => 'revisar');
    }
    if (!empty($fila['nivel'])) { /* v26: paquete de boda */
        $nv = max((int) $wpdb->get_var($wpdb->prepare('SELECT nivel FROM ' . uoarbol_t('a') . ' WHERE id=%d', $fila['arbol_id'])), (int) $fila['nivel']);
        $wpdb->update(uoarbol_t('a'), $nv >= 3 ? array('nivel' => $nv, 'premium' => 1) : array('nivel' => $nv), array('id' => $fila['arbol_id']));
    } else { $wpdb->update(uoarbol_t('a'), array('premium' => 1), array('id' => $fila['arbol_id'])); }
    $ar = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('a') . ' WHERE id=%d', $fila['arbol_id']), ARRAY_A); if ($ar) { uoarbol_correo_compra($ar, $cor); }
    $upd['estado'] = 'procesada'; $upd['nota'] = 'Captura ' . (isset($cap['id']) ? $cap['id'] : '') . ' via ' . $via;
    $wpdb->update($t, $upd, array('id' => $fila['id'])); delete_transient($lock);
    uoarbol_ev('premium');
    if (function_exists('uopp_avisa')) { uopp_avisa('Venta: árbol ' . (!empty($fila['nivel']) ? 'boda ' . uoarbol_boda_n((int) $fila['nivel']) : ($fila['tipo'] === 'recuerdo' ? 'libro de recuerdos' : 'premium')) . ' por $' . $fila['monto'] . ' MXN', "Árbol: {$fila['nombre']} ({$fila['codigo']}) · tipo {$fila['tipo']}
Pagó: $cor
Orden PayPal: $oid
Ya quedó activado." ); }
    return array('ok' => 1, 'msg' => 'listo');
}
/* El aviso de PayPal (webhook del 415) entrega aquí las órdenes del árbol */
add_filter('uopp_orden_externa', function ($r, $oid, $orden, $via) {
    if ($r !== null) { return $r; }
    global $wpdb; uoarbol_listo();
    if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uoarbol_t('pg') . ' WHERE orden_id=%s', $oid))) { return null; }
    if (isset($orden['status']) && $orden['status'] === 'APPROVED' && function_exists('uopp_api')) { $c = uopp_api('POST', '/v2/checkout/orders/' . $oid . '/capture', new stdClass(), 'uoar-k-' . $oid); $orden = $c['ok'] ? $c['json'] : uopp_lee_orden($oid); }
    return uoarbol_pp_procesa($oid, $orden, $via);
}, 10, 4);
function uoarbol_lb_tk($a) { return substr(hash_hmac('sha256', 'libro|' . $a['id'] . '|' . $a['clave'], wp_salt('auth')), 0, 24); }
function uoarbol_correo_compra($a, $correo) {
    if (!$correo || !is_email($correo)) { return; }
    $rec = isset($a['tipo']) && $a['tipo'] === 'recuerdo'; $lk = uoarbol_url($a['codigo'] . '/') . '#lb=' . uoarbol_lb_tk($a);
    $abre = new DateTime($a['abre'], uoarbol_tz()); $abierto = $abre <= new DateTime('now', uoarbol_tz());
    $asunto = $rec ? '📖 Tu libro de recuerdos de ' . $a['nombre'] . ' está listo' : '⭐ Tu árbol «' . $a['nombre'] . '» ya es Premium';
    if (!empty($a['nivel'])) { $asunto = '💍 Su paquete ' . uoarbol_boda_n((int) $a['nivel']) . ' de «' . $a['nombre'] . '» está listo'; }
    $cuerpo = "Hola:\n\nGracias por tu pago. " . (!empty($a['nivel']) ? "Su paquete de recuerdo de boda (" . uoarbol_boda_n((int) $a['nivel']) . ") ya está activo." : '') . ($rec ? "Tu libro de recuerdos en memoria de {$a['nombre']} ya está listo." : "Tu árbol «{$a['nombre']}» ya es Premium: se guarda para siempre con sus fotos y voces y no muestra publicidad.") . "\n\n"
        . ($rec || $abierto ? "Descárgalo aquí (PDF y también la imagen del árbol), las veces que quieras:\n$lk\n\nSi llegan más mensajes, vuelve a entrar al mismo enlace y se descarga actualizado.\n" : "Tu libro de recuerdos se podrá descargar cuando se abra tu árbol, el " . wp_date('j \\d\\e F', $abre->getTimestamp()) . ". Guarda este enlace para descargarlo ese día:\n$lk\n")
        . "\nEste enlace es solo para ti: muestra los mensajes de tu árbol. No lo compartas.\n\nCon cariño,\nUltraOfertas.mx · miarbol.ultraofertas.mx\n";
    wp_mail($correo, $asunto, $cuerpo, array('Reply-To: UltraOfertas <info@ultraofertas.mx>'));
}
function uoarbol_get($codigo) {
    global $wpdb;
    if (!preg_match('~^[a-z0-9]{6}$~', (string) $codigo)) { return null; }
    $a = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('a') . ' WHERE codigo=%s', $codigo), ARRAY_A);
    if ($a && uoarbol_es_creador($a)) { $a['premium'] = 1; $a['nivel'] = max(3, (int) ($a['nivel'] ?? 0)); } /* v51: árboles del administrador (Sergio) = premium completo sin pagar */
    return $a;
}
function uoarbol_es_creador($a) {
    static $m = array(); $u = (int) ($a['usuario'] ?? 0); if ($u <= 0) { return false; }
    if (!isset($m[$u])) { $m[$u] = user_can($u, 'manage_options') || get_user_meta($u, 'uoarbol_gratis', true) === '1'; }
    return $m[$u];
}
function uoarbol_es_principal($a, $clave) { return $a && is_string($clave) && $clave !== '' && hash_equals($a['clave'], hash('sha256', $clave . wp_salt('auth'))); }
function uoarbol_codue($a) { $l = !empty($a['codue']) ? json_decode((string) $a['codue'], true) : array(); return is_array($l) ? array_values(array_filter($l, 'is_array')) : array(); }
function uoarbol_es_dueno($a, $clave) {
    if (uoarbol_es_principal($a, $clave)) { return true; }
    if (!$a || !is_string($clave) || $clave === '') { return false; }
    $h = hash('sha256', $clave . wp_salt('auth'));
    foreach (uoarbol_codue($a) as $c) { if (isset($c['h']) && hash_equals((string) $c['h'], $h)) { return true; } } /* co-dueño: mismo poder que el dueño salvo invitar/quitar co-dueños */
    return false;
}
function uoarbol_abierto($a) {
    $abre = new DateTime($a['abre'], uoarbol_tz());
    return (new DateTime('now', uoarbol_tz())) >= $abre;
}
/* v5: eventos, diseños (máx. 12 letras) y músicas permitidas */
function uoarbol_cat() {
    return array(
        'navidad' => array('d' => array('clasico', 'nv-chimenea', 'nv-casita', 'nv-trineo'), 'm' => array('nochepaz', 'jingle', 'wewish', 'deck'), 'e' => '🎄'),
        'anionuevo' => array('d' => array('an-globos', 'an-bola', 'an-brindis', 'an-uvas'), 'm' => array('auld', 'alegria', 'turca', 'canon'), 'e' => '🎆'),
        'reyes' => array('d' => array('re-rosca', 're-camellos', 're-zapatos', 'reyes'), 'm' => array('adeste', 'hark', 'joy', 'tannen'), 'e' => '👑'),
        'cumple' => array('d' => array('cu-pastel', 'cu-globos', 'cu-pinata', 'cu-cupcakes'), 'm' => array('hbd', 'cucaracha', 'minueto', 'turca'), 'e' => '🎂'),
        'boda' => array('d' => array('bo-pastel', 'bo-arco', 'bo-anillos', 'bo-palomas'), 'm' => array('nupcial', 'canon', 'elisa', 'minueto'), 'e' => '💍'),
        'xv' => array('d' => array('xv-corona', 'xv-vestido', 'xv-pastel', 'xv-mariposas'), 'm' => array('danubio', 'mananitas', 'canon', 'elisa'), 'e' => '👑'), /* v40 */
        'bshower' => array('d' => array('bs-nubes', 'bs-osita', 'bs-biberon', 'bs-ropita'), 'm' => array('brahms', 'estrellita', 'minueto', 'canon'), 'e' => '🍼'), /* v52: baby shower */
        'bautizo' => array('d' => array('ba-palomas', 'ba-concha', 'ba-vela', 'ba-angel'), 'm' => array('canon', 'brahms', 'elisa', 'minueto'), 'e' => '🕊️'), /* v53 */
        'comunion' => array('d' => array('co-caliz', 'co-espigas', 'co-paloma', 'co-rosas'), 'm' => array('canon', 'elisa', 'minueto', 'brahms'), 'e' => '⛪'), /* v53 */
        'revela' => array('d' => array('rg-globo', 'rg-votos', 'rg-confeti', 'rg-huellas'), 'm' => array('estrellita', 'alegria', 'turca', 'brahms'), 'e' => '🎈'), /* v53 */
        'aniversario' => array('d' => array('av-corazones', 'av-copas', 'av-fotos', 'av-arbol'), 'm' => array('nupcial', 'canon', 'elisa', 'minueto'), 'e' => '💞'), /* v53 */
        'amor' => array('d' => array('am-frasco', 'am-cartas', 'am-globo', 'am-arbol'), 'm' => array('alegria', 'canon', 'elisa', 'minueto'), 'e' => '💌'),
        'mama' => array('d' => array('ma-ramo', 'ma-jardin', 'ma-corazon', 'ma-mariposas'), 'm' => array('brahms', 'elisa', 'minueto', 'canon'), 'e' => '💐'),
        'nino' => array('d' => array('cu-pinata', 'cu-globos', 'fe-caja', 'fe-estrellas'), 'm' => array('estrellita', 'cucaracha', 'turca', 'alegria'), 'e' => '🧒'), /* v55 */
        'papa' => array('d' => array('gr-trofeo', 'fe-estrellas', 'fe-caja', 'cu-globos'), 'm' => array('cucaracha', 'canon', 'elisa', 'turca'), 'e' => '👔'), /* v55 */
        'grad' => array('d' => array('gr-birretes', 'gr-pizarron', 'gr-cohete', 'gr-trofeo'), 'm' => array('alegria', 'turca', 'joy', 'minueto'), 'e' => '🎓'),
        'fecha' => array('d' => array('fe-estrellas', 'fe-caja', 'cu-globos', 'cu-pastel'), 'm' => array('hbd', 'alegria', 'canon', 'cucaracha'), 'e' => '🎁'),
        'memoria' => array('d' => array('me-velas', 'me-cielo', 'me-flores', 'me-arbol'), 'm' => array('canon', 'elisa', 'brahms', 'minueto'), 'e' => '🕯️'),
    );
}
/* ---- v6: filtros de texto (público: también groserías; mensajes secretos: solo lo explícito) ---- */
function uoarbol_norm($s) { $s = mb_strtolower((string) $s, 'UTF-8'); $s = strtr($s, array('á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', '0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '@' => 'a', '$' => 's')); return preg_replace('~[^a-z ]+~', ' ', $s); }
function uoarbol_limpio($s, $publico) {
    $t = ' ' . preg_replace('~\s+~', ' ', uoarbol_norm($s)) . ' ';
    $fuerte = 'porno|porn|xxx|pornografia|sexo|sexual|cogida|cogiendo|cogerte|coger|mamada|mamando|chupamela|chupala|verga|vergota|pene|vagina|panocha|pucha|culiar|culear|nalgas|tetas|tetona|chichis|desnuda|desnudo|encuerada|onlyfans|nudes|violar|violacion|pedofilo|pedofilia|zoofilia|nazi|kkk|negro de mierda|matate|suicidate';
    $groserias = 'puta|puto|putos|putas|pendejo|pendeja|pendejos|cabron|cabrona|chinga|chingada|chingar|chingate|chingatumadre|hijo de puta|hdp|mierda|culero|culera|ojete|joto|jotos|maricon|marica|zorra|naco|mamon|mamona|imbecil|idiota|estupido|estupida|baboso|pinche|verguero|malparido|gonorrea|mmg|ptm|alv|vrg|nmms|kbron';
    $lista = $publico ? $fuerte . '|' . $groserias : $fuerte;
    return !preg_match('~ (' . $lista . ') ~', $t);
}
/* ---- v6: fotos y notas de voz guardadas en la base (las de los mensajes solo las ve el dueño) ---- */
function uoarbol_guarda_media($arbol_id, $item_id, $uso, $f) {
    global $wpdb;
    if (empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name'])) { return 'Archivo no recibido.'; }
    $tam = (int) $f['size']; $bin = file_get_contents($f['tmp_name']);
    if ($bin === false || $tam <= 0) { return 'Archivo vacío.'; }
    if ($uso === 'foto' || $uso === 'mfoto' || $uso === 'album') {
        if ($tam > 6 * 1024 * 1024) { return 'La foto es muy pesada.'; }
        $im = @imagecreatefromstring($bin); if (!$im) { return 'No se pudo leer la foto.'; }
        $w = imagesx($im); $h = imagesy($im); $max = 1080; $r = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $r)); $nh = max(1, (int) round($h * $r)); $o = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($o, $im, 0, 0, 0, 0, $nw, $nh, $w, $h); imagedestroy($im);
        ob_start(); imagejpeg($o, null, 82); $bin = ob_get_clean(); imagedestroy($o); $mime = 'image/jpeg'; /* re-codificada: sin datos GPS ni EXIF */
    } else {
        if ($tam > 3 * 1024 * 1024) { return 'La nota de voz es muy larga.'; }
        $fi = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : null; $mime = $fi ? (string) finfo_buffer($fi, $bin) : (string) $f['type'];
        if (!preg_match('~^(audio/(webm|ogg|mp4|mpeg|aac|x-m4a|wav|x-wav)|video/(webm|mp4))$~', $mime)) { return 'Formato de audio no válido.'; }
        if (strpos($mime, 'video/') === 0) { $mime = 'audio/' . substr($mime, 6); }
    }
    if ($uso === 'foto' || $uso === 'voz') { $wpdb->query($wpdb->prepare('DELETE FROM ' . uoarbol_t('m') . ' WHERE arbol_id=%d AND item_id=0 AND uso=%s', $arbol_id, $uso)); }
    $wpdb->insert(uoarbol_t('m'), array('arbol_id' => $arbol_id, 'item_id' => $item_id, 'uso' => $uso, 'mime' => $mime, 'tam' => strlen($bin), 'tk' => wp_generate_password(16, false, false), 'datos' => $bin, 'creado' => current_time('mysql')));
    return $wpdb->insert_id ? '' : 'No se pudo guardar.';
}
/* v35: mensajes en video (bodas). Se guardan como archivo fuera de la web, no en la base. Topes: 20 gratis, 50 Medio, 100 Premium */
function uoarbol_vivo_tk($a) { return substr(hash_hmac('sha256', 'vivo|' . $a['id'] . '|' . $a['clave'], wp_salt('auth')), 0, 20); }
function uoarbol_vid_dir() {
    $d = dirname(rtrim(ABSPATH, '/')) . '/uoarbol-videos';
    if (!is_dir($d)) { @wp_mkdir_p($d); }
    if (!is_dir($d) || !is_writable($d)) { $u = wp_upload_dir(); $d = $u['basedir'] . '/uoarbol-v-' . substr(hash('sha256', wp_salt('auth')), 0, 12); if (!is_dir($d)) { wp_mkdir_p($d); }
        if (!file_exists($d . '/.htaccess')) { @file_put_contents($d . '/.htaccess', "Require all denied\nDeny from all\n"); @file_put_contents($d . '/index.php', ''); } }
    return $d;
}
/* v40: eventos «de fiesta» con invitaciones, videos, retos, pantalla en vivo, datos y paquetes: boda y XV años */
function uoarbol_fiesta($oc) { return in_array((string) $oc, array('boda', 'xv', 'bshower', 'bautizo', 'comunion', 'revela', 'aniversario'), true); }
function uoarbol_vid_tope($a) { if (!uoarbol_fiesta($a['ocasion'] ?? '')) { return 0; } $nv = (int) ($a['nivel'] ?? 0); return (!empty($a['premium']) || $nv >= 3) ? 100 : ($nv >= 2 ? 50 : 20); }
function uoarbol_vid_seg($a) { return (!empty($a['premium']) || (int) ($a['nivel'] ?? 0) >= 3) ? 30 : 15; }
function uoarbol_vid_usados($aid) { global $wpdb; return (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('m') . " WHERE arbol_id=%d AND uso='mvid'", $aid)); }
function uoarbol_guarda_video($a, $item_id, $f) {
    global $wpdb;
    if (empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name'])) { return 'El video no llegó.'; }
    $tope = uoarbol_vid_tope($a); if ($tope < 1) { return 'Este árbol no recibe videos.'; }
    if (uoarbol_vid_usados($a['id']) >= $tope) { return 'Este árbol ya llegó a su tope de mensajes en video; tu mensaje sí quedó.'; }
    $tam = (int) $f['size']; if ($tam <= 0 || $tam > 60 * 1024 * 1024) { return 'El video es muy pesado.'; }
    $fi = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : null; $mime = $fi ? (string) finfo_file($fi, $f['tmp_name']) : '';
    $ext = array('video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov', 'audio/webm' => 'webm', 'application/octet-stream' => '');
    if (!isset($ext[$mime]) || $ext[$mime] === '') { return 'Formato de video no válido.'; }
    if ($mime === 'audio/webm') { $mime = 'video/webm'; }
    $nom = (int) $a['id'] . '-' . wp_generate_password(32, false, false) . '.' . $ext[$mime];
    if (!@move_uploaded_file($f['tmp_name'], uoarbol_vid_dir() . '/' . $nom)) { return 'No se pudo guardar el video.'; }
    $wpdb->insert(uoarbol_t('m'), array('arbol_id' => $a['id'], 'item_id' => $item_id, 'uso' => 'mvid', 'mime' => $mime, 'tam' => $tam, 'tk' => wp_generate_password(16, false, false), 'datos' => '', 'ruta' => $nom, 'creado' => current_time('mysql')));
    if (!$wpdb->insert_id) { @unlink(uoarbol_vid_dir() . '/' . $nom); return 'No se pudo guardar el video.'; }
    return '';
}
function uoarbol_vid_borra($rows) { $d = uoarbol_vid_dir(); foreach ((array) $rows as $r) { $n = basename((string) $r); if ($n !== '' && preg_match('~^\d+-[A-Za-z0-9]{32}\.(mp4|webm|mov)$~', $n)) { @unlink($d . '/' . $n); } } }
/* v21: llave del album completo (la recibe quien deja su mensaje, y el dueno) */
function uoarbol_albg($a) { return substr(hash_hmac('sha256', 'alb' . (int) $a['id'], wp_salt('auth')), 0, 16); }
function uoarbol_mini($m) { /* miniatura cuadrada 240 px */
    $im = @imagecreatefromstring($m['datos']); if (!$im) { return $m; }
    $w = imagesx($im); $h = imagesy($im); $l = min($w, $h); $o = imagecreatetruecolor(240, 240);
    imagecopyresampled($o, $im, 0, 0, (int) (($w - $l) / 2), (int) (($h - $l) / 2), 240, 240, $l, $l); imagedestroy($im);
    ob_start(); imagejpeg($o, null, 78); $m['datos'] = ob_get_clean(); imagedestroy($o); $m['mime'] = 'image/jpeg'; return $m;
}
/* v25: datos de la boda (opcionales): quienes se casan, ceremonia, recepcion, ciudad, padrinos */
function uoarbol_boda_lee($R) {
    $o = array(); foreach (array('n1' => 40, 'n2' => 40, 'cer' => 90, 'rec' => 90, 'ciu' => 60, 'pad' => 140, 'hor' => 30, 'ves' => 40, 'msj' => 200) as $k => $max) { $v = uoarbol_txt($R('b_' . $k), $max); if ($v !== '') { $o[$k] = $v; } }
    $mp = esc_url_raw(trim((string) $R('b_map'))); if ($mp !== '' && preg_match('~^https://(www\.)?(google\.[a-z.]+/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl|goo\.gl/maps)~i', $mp)) { $o['map'] = substr($mp, 0, 300); } /* v28: solo enlaces de Google Maps */
    $fe = (string) $R('b_fec'); if (preg_match('~^20\d\d-\d\d-\d\d$~', $fe) && strtotime($fe)) { $o['fec'] = $fe; } /* v56: día de la fiesta, si no es el mismo en que se abre el árbol */
    if ($o && !uoarbol_limpio(implode(' ', $o), true)) { return false; }
    return $o;
}
/* v56: invitaciones en todos los eventos, con diseño a elegir */
function uoarbol_inv_disenos() { return array('clasica', 'jardin', 'noche', 'papel', 'moderna', 'acuarela', 'globos', 'invierno'); }
function uoarbol_inv_dia($a) { $b = uoarbol_boda_de($a); $d = new DateTime(!empty($b['fec']) ? $b['fec'] : $a['abre'], uoarbol_tz()); if (empty($b['fec']) && in_array($a['ocasion'], array('navidad', 'anionuevo'), true) && $d->format('H') === '00') { $d->modify('-1 day'); } $d->setTime(0, 0); return $d; } /* la cena es la víspera */
function uoarbol_boda_de($a) { if (empty($a['boda'])) { return null; } $b = json_decode((string) $a['boda'], true); return is_array($b) && $b ? $b : null; }
/* v31: protección de fotos. Quien no ha pagado su paquete ve una versión de 900 px con marca de agua; la limpia solo con premium, paquete de boda Medio+ o al armar el libro ya pagado */
function uoarbol_foto_libre($a, $lib) { return !empty($a['premium']) || (int) (isset($a['nivel']) ? $a['nivel'] : 0) >= 2 || ($lib && (int) (isset($a['nivel']) ? $a['nivel'] : 0) >= 1); }
function uoarbol_marca_agua($m, $vn = '') {
    $im = @imagecreatefromstring($m['datos']); if (!$im) { return $m; }
    $w = imagesx($im); $h = imagesy($im); $r = min(1, 900 / max($w, $h)); $nw = max(1, (int) round($w * $r)); $nh = max(1, (int) round($h * $r));
    $o = imagecreatetruecolor($nw, $nh); imagecopyresampled($o, $im, 0, 0, 0, 0, $nw, $nh, $w, $h); imagedestroy($im);
    $txt = 'miarbol.ultraofertas.mx'; $tw = strlen($txt) * 9 + 8; $t = imagecreatetruecolor($tw, 22); imagesavealpha($t, true); imagealphablending($t, false);
    imagefill($t, 0, 0, imagecolorallocatealpha($t, 0, 0, 0, 127));
    imagestring($t, 5, 5, 4, $txt, imagecolorallocatealpha($t, 0, 0, 0, 95)); imagestring($t, 5, 4, 3, $txt, imagecolorallocatealpha($t, 255, 255, 255, 70));
    /* v39: marca solo en las esquinas (Sergio: que no tape la foto) */
    $esc = max(1.0, $nw / 900); $sw = (int) ($tw * $esc); $sh = (int) (22 * $esc); $mg = (int) (14 * $esc); imagealphablending($o, true);
    imagecopyresampled($o, $t, $nw - $sw - $mg, $nh - $sh - $mg, 0, 0, $sw, $sh, $tw, 22); imagecopyresampled($o, $t, $mg, $mg, 0, 0, $sw, $sh, $tw, 22);
    imagedestroy($t);
    $vn = trim(preg_replace('~[^A-Za-z0-9 .\-]+~', '', remove_accents((string) $vn))); $vn = substr($vn, 0, 30);
    if ($vn !== '') { $lin = 'Vista por ' . $vn . ' - ' . wp_date('d/m/Y'); $lw = strlen($lin) * 9 + 12; $b = imagecreatetruecolor($lw, 24); imagesavealpha($b, true); imagealphablending($b, false);
        imagefill($b, 0, 0, imagecolorallocatealpha($b, 0, 0, 0, 90)); imagestring($b, 5, 6, 4, $lin, imagecolorallocatealpha($b, 255, 255, 255, 35));
        $bw = (int) ($lw * $esc); $bh = (int) (24 * $esc); imagecopyresampled($o, $b, $mg, $nh - $bh - $mg, 0, 0, $bw, $bh, $lw, 24); imagedestroy($b); }
    ob_start(); imagejpeg($o, null, 80); $m['datos'] = ob_get_clean(); imagedestroy($o); $m['mime'] = 'image/jpeg'; return $m;
}
function uoarbol_sirve_media($m) {
    while (ob_get_level() > 0) { ob_end_clean(); }
    header('Content-Type: ' . $m['mime']); header('Content-Length: ' . strlen($m['datos'])); header('X-Robots-Tag: noindex'); header('X-Content-Type-Options: nosniff');
    echo $m['datos']; exit;
}
add_action('uoarbol_limpia', function () {
    global $wpdb; uoarbol_listo();
    /* v36: correo de aniversario de boda (cada año, el día de la boda, si dejaron correo) */
    $hoy = new DateTime('now', uoarbol_tz()); $ya = (array) get_option('uoarbol_aniv', array()); $ano = $hoy->format('Y');
    foreach ((array) $wpdb->get_results($wpdb->prepare('SELECT id, codigo, nombre, abre, correo FROM ' . uoarbol_t('a') . " WHERE ocasion='boda' AND correo<>'' AND MONTH(abre)=%d AND DAY(abre)=%d AND YEAR(abre)<%d LIMIT 200", (int) $hoy->format('n'), (int) $hoy->format('j'), (int) $ano), ARRAY_A) as $an) {
        $k = $an['id'] . '-' . $ano; if (isset($ya[$k]) || !is_email($an['correo'])) { continue; }
        $n = (int) $ano - (int) substr($an['abre'], 0, 4);
        $cuerpo = "Hola:\n\n¡Feliz aniversario! Hoy cumplen " . $n . ($n === 1 ? ' año' : ' años') . " de casados 💍\n\nLos mensajes que les dejaron sus invitados ese día siguen en su árbol «" . $an['nombre'] . "». Es un buen día para volver a leerlos juntos:\n" . uoarbol_url($an['codigo'] . '/') . "\n\nÁbranlo desde el mismo teléfono con el que lo crearon (o con su enlace de dueños).\n\nCon cariño,\nUltraOfertas.mx · miarbol.ultraofertas.mx\n";
        wp_mail($an['correo'], '💍 ¡Feliz aniversario! Hoy hace ' . $n . ($n === 1 ? ' año' : ' años') . ' de su boda', $cuerpo, array('Reply-To: UltraOfertas <info@ultraofertas.mx>'));
        $ya[$k] = 1;
    }
    if ($ya) { if (count($ya) > 2000) { $ya = array_slice($ya, -1500, null, true); } update_option('uoarbol_aniv', $ya, false); }
    $lim = (new DateTime('now', uoarbol_tz()))->modify('-90 days')->format('Y-m-d H:i:s');
    $wpdb->query($wpdb->prepare('DELETE m FROM ' . uoarbol_t('m') . ' m JOIN ' . uoarbol_t('a') . " a ON a.id=m.arbol_id WHERE m.uso IN ('mfoto','mvoz') AND a.abre < %s AND a.premium=0 AND a.tipo<>'recuerdo'", $lim)); /* premium y recuerdo: se guardan para siempre */
    $wpdb->query('DELETE m FROM ' . uoarbol_t('m') . ' m LEFT JOIN ' . uoarbol_t('a') . ' a ON a.id=m.arbol_id WHERE a.id IS NULL AND m.uso<>\'mvid\'');
    /* v35: videos: igual que fotos y voces (90 días después de abrir, salvo Premium) y los que quedaron sin árbol o sin mensaje */
    $vv = $wpdb->get_col($wpdb->prepare('SELECT m.ruta FROM ' . uoarbol_t('m') . ' m JOIN ' . uoarbol_t('a') . " a ON a.id=m.arbol_id WHERE m.uso='mvid' AND a.abre < %s AND a.premium=0 AND a.nivel<3", $lim));
    $vv = array_merge($vv, $wpdb->get_col('SELECT m.ruta FROM ' . uoarbol_t('m') . ' m LEFT JOIN ' . uoarbol_t('i') . " i ON i.id=m.item_id WHERE m.uso='mvid' AND i.id IS NULL"));
    $vv = array_merge($vv, $wpdb->get_col('SELECT m.ruta FROM ' . uoarbol_t('m') . ' m LEFT JOIN ' . uoarbol_t('a') . " a ON a.id=m.arbol_id WHERE m.uso='mvid' AND a.id IS NULL")); $vv = array_values(array_unique($vv));
    if ($vv) { uoarbol_vid_borra($vv); $wpdb->query('DELETE FROM ' . uoarbol_t('m') . " WHERE uso='mvid' AND ruta IN ('" . implode("','", array_map('esc_sql', $vv)) . "')"); }
});
function uoarbol_fijo($mes, $dia, $tz, $hoy) { $y = (int) $hoy->format('Y'); $d = new DateTime(sprintf('%04d-%02d-%02d 00:00:00', $y, $mes, $dia), $tz); if ($d <= $hoy) { $d->modify('+1 year'); } return $d; }
function uoarbol_fecha_ocasion($oc, $fecha) {
    $tz = uoarbol_tz(); $hoy = new DateTime('now', $tz); $y = (int) $hoy->format('Y');
    if ($oc === 'memoria') { return (new DateTime('now', $tz))->modify('-1 minute'); } /* árbol de recuerdo: abierto desde el primer momento */
    if ($oc === 'navidad') { $d = new DateTime($y . '-12-25 00:00:00', $tz); if ($d < $hoy) { $d->modify('+1 year'); } return $d; }
    if ($oc === 'reyes') { $d = new DateTime(($y + ((int) $hoy->format('n') >= 2 ? 1 : 0)) . '-01-06 00:00:00', $tz); if ($d < $hoy) { $d->modify('+1 year'); } return $d; }
    if ($oc === 'anionuevo') { return uoarbol_fijo(1, 1, $tz, $hoy); }
    if ($oc === 'amor') { return uoarbol_fijo(2, 14, $tz, $hoy); }
    if ($oc === 'mama') { return uoarbol_fijo(5, 10, $tz, $hoy); }
    if ($oc === 'nino') { return uoarbol_fijo(4, 30, $tz, $hoy); }
    if ($oc === 'papa') { $d = new DateTime('third sunday of june ' . $y . ' 00:00:00', $tz); return $d > $hoy ? $d : new DateTime('third sunday of june ' . ($y + 1) . ' 00:00:00', $tz); }
    if (preg_match('~^\d{4}-\d{2}-\d{2}$~', (string) $fecha)) {
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $fecha . ' 00:00:00', $tz);
        if ($d && $d > $hoy && $d < (clone $hoy)->modify('+400 days')) { return $d; }
    }
    return null;
}

function uoarbol_emojis() { return array('🎁', '❤️', '⭐', '🎄', '⛄', '🦌', '🎅', '👑', '✨', '🦄', '🌸', '🐶', '🐱', '⚽', '🎮', '🍫', '🕯️', '🤍', '🌹', '🕊️', '🙏', '🌼', '💐', '🌙', '🌈', '🦋'); }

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
    if (function_exists('uoaf_href') && uoaf_on()) { return uoaf_href($url); }
    $af = '';
    if (function_exists('uopm_affiliate_link')) { try { $af = (string) uopm_affiliate_link($url); } catch (\Throwable $e) { $af = ''; } }
    return $af !== '' ? $af : $url;
}
/* v42: titulo corto del producto para la lista de deseos e ideas. Usa ru_amazon_shorten_title (el del sitio);
   si eso deja solo la marca (titulos tipo "Marca, Producto..."), toma el producto que sigue. El titulo completo se guarda igual. */
function uoarbol_corto($t, $max = 10) {
    $t = trim(preg_replace('~\s+~u', ' ', html_entity_decode(wp_strip_all_tags((string) $t), ENT_QUOTES, 'UTF-8')));
    if ($t === '' || mb_strlen($t) <= 42) { return $t; }
    $corta = function ($x) { $x = trim((string) $x); $c = function_exists('ru_amazon_shorten_title') ? trim((string) ru_amazon_shorten_title($x)) : ''; if ($c === '') { $c = $x; } $c = preg_split('~\s*(?:,|;| - | – | — | \| |\(|\[)\s*~u', $c)[0]; return trim($c, " ,;-–—|"); };
    $c = $corta($t);
    if (count(preg_split('~\s+~u', $c)) <= 2 && preg_match('~^[^,]{1,30},\s*(.+)$~u', $t, $m)) { $c2 = $corta($m[1]); if ($c2 !== '') { $c = $c2; } }
    $w = preg_split('~\s+~u', $c);
    if (count($w) > 6) { $c = preg_replace('~\s+(con|hasta|de alta|que|ideal para|compatible con|incluye)\s.*$~iu', '', $c, 1); if (count(preg_split('~\s+~u', $c)) < 3) { $c = implode(' ', $w); } $w = preg_split('~\s+~u', $c); }
    if (count($w) > $max) { $c = implode(' ', array_slice($w, 0, $max)) . '…'; }
    return $c !== '' ? $c : wp_trim_words($t, $max, '…');
}

/* v43: lista de deseos de Amazon del dueño (envío a su domicilio sin mostrar la dirección). Solo enlaces de lista de Amazon. */
function uoarbol_lista_ok($u) {
    $u = trim((string) $u); if ($u === '') { return ''; }
    if (preg_match('~https?://[^\s<>"\']+~i', $u, $um)) { $u = $um[0]; } /* v44.2: Amazon a veces copia texto junto con el enlace */
    if (!preg_match('~^https?://~i', $u)) { $u = 'https://' . $u; }
    $p = wp_parse_url($u); if (!$p || empty($p['host'])) { return false; }
    $h = strtolower($p['host']); $lab = explode('.', $h); $path = isset($p['path']) ? (string) $p['path'] : '';
    if ($h === 'a.co' || $h === 'amzn.to') { return preg_match('~^/[A-Za-z0-9/_-]{3,40}$~', $path) ? 'https://' . $h . $path : false; }
    if (!preg_match('~^(www\.)?amazon\.(com\.mx|com)$~', $h)) { return false; }
    if (!preg_match('~^/((?:gp/)?(?:hz/)?wishlist/[A-Za-z0-9/._-]{4,90}|registries/[A-Za-z0-9/._-]{4,90}|baby-reg/[A-Za-z0-9/._-]{4,90}|registry/[A-Za-z0-9/._-]{4,90}|gp/registry/[A-Za-z0-9/._-]{4,90})~', $path, $mm)) { return false; }
    $q = array(); if (!empty($p['query'])) { parse_str($p['query'], $qq); foreach (array('type', 'lid', 'listId', 'id') as $kq) { if (isset($qq[$kq]) && preg_match('~^[A-Za-z0-9_-]{1,40}$~', (string) $qq[$kq])) { $q[$kq] = $qq[$kq]; } } }
    return 'https://' . $h . '/' . rtrim($mm[1], '/') . ($q ? '?' . http_build_query($q) : '');
}

/* v50: cuentas. La clave del dueño se guarda cifrada (solo el servidor la puede leer) para abrir el árbol desde «Mis árboles» */
function uoarbol_ck() { return hash('sha256', wp_salt('secure_auth') . '|uoarbol-cuenta', true); }
function uoarbol_cifra($t) { $iv = random_bytes(12); $tag = ''; $c = openssl_encrypt((string) $t, 'aes-256-gcm', uoarbol_ck(), OPENSSL_RAW_DATA, $iv, $tag); return $c === false ? '' : base64_encode($iv . $tag . $c); }
function uoarbol_descifra($s) { $b = base64_decode((string) $s, true); if ($b === false || strlen($b) < 29) { return ''; } $p = openssl_decrypt(substr($b, 28), 'aes-256-gcm', uoarbol_ck(), OPENSSL_RAW_DATA, substr($b, 0, 12), substr($b, 12, 16)); return $p === false ? '' : $p; }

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
        $ofertas[] = array('ref' => $ref, 'titulo' => uoarbol_corto($x['titulo']), 'precio' => $x['precio'], 'dsc' => $x['antes'] > 0 ? (int) round(100 - $x['precio'] * 100 / $x['antes']) : 0, 'img' => $x['img'], 'tienda' => uoarbol_tienda_nombre($x['tienda']));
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
                $amz[] = array('ref' => $ref, 'titulo' => uoarbol_corto($x['titulo']), 'precio' => $pr, 'dsc' => 0, 'img' => $x['img'], 'tienda' => 'Amazon');
            }
        }
    }
    $out = array('ofertas' => $ofertas, 'amazon' => $amz);
    set_transient($k, $out, HOUR_IN_SECONDS);
    return $out;
}

/* Ofertas reales del sitio hasta un tope (>=15 % de descuento), para «¿no sabes qué regalar?» */
/* v38: ideas de regalo según el evento del árbol (bebé, boda, graduación...) */
function uoarbol_ideas_re($tema) {
    $re = array(
        'bebe' => 'beb[eé]|pa[ñn]al|toallitas|carriola|cuna|bibe?r[oó]n|mamila|chup[oó]n|portabeb|baby|reci[eé]n nacid|huggies|pampers|kleenbeb|absorsec|monitor de beb|silla (de|para) (auto|coche)|andadera|babero|ba[ñn]era|cambiador|corral|mordedera|sonaja|gimnasio para beb|meses|lactancia|extractor de leche|chicco|graco|evenflo|fisher[- ]price',
        'boda' => 'vajilla|cubiertos|s[aá]banas|edred[oó]n|cobertor|toallas|almohada|colch[oó]n|olla|sart[eé]n|bater[ií]a de cocina|licuadora|cafetera|freidora|horno|microondas|tostador|batidora|aspiradora|copas|vasos|cuchillos|robot|refrigerador|lavadora|maleta|vino|smart tv|pantalla|cama|recamara|electrodom',
        'xv' => 'perfume|fragancia|maquillaje|joyer|aretes|collar|pulsera|reloj|bolsa|cartera|aud[ií]fonos|celular|smartwatch|secadora|plancha para (el )?cabello|rizador|bocina|tablet|ipad|kindle|c[aá]mara instant|instax|tenis|vestido|skin ?care|crema',
        'grad' => 'laptop|port[aá]til|aud[ií]fonos|mochila|reloj|smartwatch|tablet|ipad|bocina|teclado|mouse|monitor|celular|kindle|perfume|cartera|maleta',
        'mama' => 'perfume|fragancia|bolsa|cartera|reloj|joyer|aretes|collar|crema|maquillaje|secadora|plancha para (el )?cabello|cafetera|freidora|licuadora|pijama|bata|flores',
        'cumple' => 'juguete|lego|mu[ñn]eca|barbie|hot wheels|consola|nintendo|playstation|xbox|bicicleta|patines|aud[ií]fonos|bocina|reloj|perfume|tenis',
    );
    $al = array('bshower' => 'bebe', 'bautizo' => 'bebe', 'revela' => 'bebe', 'comunion' => 'cumple', 'aniversario' => 'boda', 'pareja' => 'boda', 'amor' => 'boda', 'nino' => 'cumple', 'papa' => 'grad');
    if (isset($al[$tema])) { $tema = $al[$tema]; }
    return isset($re[$tema]) ? $re[$tema] : '';
}
function uoarbol_ideas($tope, $tema = '') {
    $tope = max(0, (int) $tope); $tema = sanitize_key($tema); $rx = uoarbol_ideas_re($tema);
    $k = 'uoarbol_ideas_' . $tope . '_' . ($rx !== '' ? $tema . substr(md5($rx), 0, 6) : 'g');
    $c = get_transient($k);
    if (is_array($c)) { return $c; }
    $q = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $rx !== '' ? 600 : 120, 'no_found_rows' => true,
        'date_query' => array(array('after' => $rx !== '' ? '21 days ago' : '5 days ago')), 'meta_key' => 'rehub_offer_product_price_old'));
    $out = array();
    if ($rx !== '') { $q = array_values(array_filter($q, function ($p) use ($rx) { return (bool) preg_match('~' . $rx . '~iu', html_entity_decode(get_the_title($p), ENT_QUOTES, 'UTF-8')); })); }
    foreach ($q as $p) {
        $pr = (float) preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) get_post_meta($p->ID, 'rehub_offer_product_price', true)));
        $old = (float) preg_replace('~[^0-9.]~', '', str_replace(',', '', (string) get_post_meta($p->ID, 'rehub_offer_product_price_old', true)));
        if ($pr <= 0 || $old <= $pr) { continue; }
        if ($tope > 0 && $pr > $tope) { continue; }
        $dsc = (int) round(100 - $pr * 100 / $old);
        if ($dsc < 15 || $dsc > 90) { continue; }
        $img = get_the_post_thumbnail_url($p->ID, 'medium');
        if (!$img) { continue; }
        $out[] = array('t' => uoarbol_corto(get_the_title($p)), 'p' => $pr, 'd' => $dsc, 'img' => $img, 'u' => add_query_arg('utm_source', 'arbol', get_permalink($p)));
        if (count($out) >= 8) { break; }
    }
    if ($rx !== '' && count($out) < 4) { $gen = uoarbol_ideas($tope, ''); foreach ($gen as $g) { if (count($out) >= 8) { break; } $out[] = $g; } } /* si no hay suficientes del tema, se completa con ofertas generales */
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

    if ($op === 'borrar_prueba') {
        /* borra solo los datos de prueba de Claude: árboles «Prueba Claude…» e intercambios «Prueba intercambio Claude» (con sus participantes y sus listas) */
        if (!current_user_can('manage_options')) { uoarbol_json(array('ok' => false), 403); }
        $ta = uoarbol_t('a'); $ti = uoarbol_t('i'); $tg = uoarbol_t('g'); $tp = uoarbol_t('p'); $n = array('arboles' => 0, 'grupos' => 0);
        foreach ($wpdb->get_results("SELECT id FROM $tg WHERE nombre='Prueba intercambio Claude'", ARRAY_A) as $gr) {
            foreach ($wpdb->get_col($wpdb->prepare("SELECT arbol FROM $tp WHERE grupo_id=%d AND arbol<>''", $gr['id'])) as $cod) { $x = uoarbol_get($cod); if ($x) { $wpdb->delete($ti, array('arbol_id' => $x['id'])); $wpdb->delete($ta, array('id' => $x['id'])); $n['arboles']++; } }
            $wpdb->delete($tp, array('grupo_id' => $gr['id'])); $wpdb->delete($tg, array('id' => $gr['id'])); $n['grupos']++;
        }
        foreach ($wpdb->get_results("SELECT id FROM $ta WHERE nombre LIKE 'Prueba Claude%'", ARRAY_A) as $x) { $wpdb->delete($ti, array('arbol_id' => $x['id'])); $wpdb->delete($ta, array('id' => $x['id'])); $n['arboles']++; }
        $wpdb->query('DELETE m FROM ' . uoarbol_t('m') . ' m LEFT JOIN ' . uoarbol_t('a') . ' a ON a.id=m.arbol_id WHERE a.id IS NULL');
        delete_transient('uoarbol_act');
        uoarbol_json(array('ok' => true) + $n);
    }
    if ($op === 'estado' || $op === 'instalar') {
        if (!current_user_can('manage_options')) { uoarbol_json(array('ok' => false), 403); }
        if ($op === 'instalar') { uoarbol_instalar(); }
        if (isset($_REQUEST['sub'])) { update_option('uoarbol_sub', $_REQUEST['sub'] ? 1 : 0, false); }
        if (isset($_REQUEST['musica'])) { $mm = json_decode(wp_unslash((string) $_REQUEST['musica']), true); $ok = array(); if (is_array($mm)) { foreach ($mm as $k => $u) { $k = sanitize_key($k); $u = esc_url_raw($u); if ($k !== '' && $u !== '') { $ok[$k] = $u; } } } update_option('uoarbol_musica', $ok, false); }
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
        if (!uoarbol_limpio($nombre, true)) { uoarbol_json(array('ok' => false, 'error' => 'El nombre tiene palabras no permitidas.')); }
        $cat = uoarbol_cat(); $oc = sanitize_key($R('ocasion', 'navidad')); if (!isset($cat[$oc])) { $oc = 'navidad'; }
        $tema = sanitize_key($R('tema')); if (!in_array($tema, $cat[$oc]['d'], true)) { $tema = $cat[$oc]['d'][0]; }
        $musica = sanitize_key($R('musica')); if ($musica !== 'no' && !in_array($musica, $cat[$oc]['m'], true)) { $musica = $cat[$oc]['m'][0]; }
        $abre = trim((string) $R('fecha')) !== '' ? uoarbol_fecha_ocasion('fecha', $R('fecha')) : uoarbol_fecha_ocasion($oc, '');
        if ($abre && preg_match('~^(\d{1,2}):(\d{2})$~', (string) $R('hora'), $hm) && (int) $hm[1] < 24 && (int) $hm[2] < 60) { $abre->setTime((int) $hm[1], (int) $hm[2]); if ($abre <= new DateTime('now', uoarbol_tz())) { $abre = null; } }
        if (!$abre) { uoarbol_json(array('ok' => false, 'error' => 'Elige una fecha y hora futuras (máximo en un año).')); }
        $tope = max(0, min(100000, (int) $R('tope', 0)));
        $correo = sanitize_email((string) $R('correo'));
        if ($correo !== '' && (!is_email($correo) || !$R('acepto'))) { uoarbol_json(array('ok' => false, 'error' => is_email($correo) ? 'Marca la casilla para aceptar que tus invitados vean tu correo al regalarte una tarjeta.' : 'Revisa tu correo.')); }
        $tipo = sanitize_key($R('tipo', 'yo')); if (!in_array($tipo, array('yo', 'familia', 'pareja', 'bebe', 'recuerdo'), true)) { $tipo = 'yo'; }
        if ($tipo === 'recuerdo' || $oc === 'memoria') { $tipo = 'recuerdo'; $oc = 'memoria'; if (!in_array($tema, $cat['memoria']['d'], true)) { $tema = $cat['memoria']['d'][0]; } if ($musica !== 'no' && !in_array($musica, $cat['memoria']['m'], true)) { $musica = $cat['memoria']['m'][0]; } $abre = uoarbol_fecha_ocasion('memoria', ''); }
        $priv = $R('privado') === '1' || $tipo === 'bebe'; $pw = trim((string) wp_unslash($R('pw')));
        if ($priv && (mb_strlen($pw) < 6 || mb_strlen($pw) > 40)) { uoarbol_json(array('ok' => false, 'error' => $tipo === 'bebe' ? 'El árbol de tu bebé es privado: elige una contraseña de 6 a 40 letras o números.' : 'La contraseña debe tener de 6 a 40 letras o números.')); }
        $codigo = uoarbol_codigo_nuevo(); if ($codigo === '') { uoarbol_json(array('ok' => false, 'error' => 'Intenta de nuevo.')); }
        $clave = wp_generate_password(20, false, false);
        $es0 = array(); foreach (array('pu' => array('es', 'ro', 'co', 'lu', 'fl', 'cp', 'mo', 'cr'), 'pc' => array('or', 'pl', 'cb', 'ro', 'bl'), 'lu' => array('co', 'ca', 'bl', 'az', 'ro', 'no'), 'bo' => array('cr', 'an', 'ce', 'do', 'pl', 'no')) as $ak => $av) { $vv = sanitize_key($R($ak)); if (in_array($vv, $av, true)) { $es0[$ak] = $vv; } } /* v16 */
        $ac = sanitize_key($R('ac')); $estilo0 = in_array($ac, array('pino', 'salvia', 'marino', 'vino', 'lino', 'ciruela', 'rosa', 'petroleo', 'lavanda', 'bosque', 'nieve', 'arena', 'cielo', 'carbon', 'nevado', 'dorado', 'rojo', 'morado', 'azul', 'turquesa', 'plata', 'negro', 'champana'), true) ? array('ac' => $ac) : array(); $rol0 = sanitize_key($R('rol')); if ($tipo === 'bebe' && in_array($rol0, array('papa', 'mama', 'abuela', 'abuelo', 'tia', 'tio', 'madrina', 'padrino', 'otro'), true)) { $es0['rol'] = $rol0; } /* v33: quién creó el árbol del bebé */
        $estilo0 = ($estilo0 + $es0) ? wp_json_encode($estilo0 + $es0) : ''; /* v15: color del árbol */
        $bd0 = ''; if (uoarbol_fiesta($oc)) { $bd = uoarbol_boda_lee($R); if ($bd === false) { uoarbol_json(array('ok' => false, 'error' => 'Los datos de la boda tienen palabras no permitidas.')); } $bd0 = $bd ? wp_json_encode($bd) : ''; } /* v25 */
        $wpdb->insert(uoarbol_t('a'), array('codigo' => $codigo, 'clave' => hash('sha256', $clave . wp_salt('auth')), 'nombre' => $nombre, 'ocasion' => $oc, 'tema' => $tema, 'musica' => $musica, 'boda' => $bd0,
            'abre' => $abre->format('Y-m-d H:i:s'), 'tope' => $tope, 'correo' => $correo, 'creado' => $ahora, 'ip' => uoarbol_ip(), 'privado' => $priv ? 1 : 0, 'pclave' => $priv ? uoarbol_pw($codigo, $pw) : '', 'tipo' => $tipo, 'estilo' => $estilo0));
        if (!$wpdb->insert_id) { uoarbol_json(array('ok' => false, 'error' => 'No se pudo crear. Intenta de nuevo.')); }
        uoarbol_ev('arbol');
        uoarbol_json(array('ok' => true, 'codigo' => $codigo, 'clave' => $clave, 'url' => uoarbol_url($codigo . '/')));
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
            uoarbol_json(array('ok' => true, 'codigo' => $codigo, 'clave' => $clave, 'url' => uoarbol_url('i/' . $codigo . '/')));
        }
        $g = preg_match('~^[a-z0-9]{6}$~', (string) $R('codigo')) ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $tg WHERE codigo=%s", $R('codigo')), ARRAY_A) : null;
        if (!$g) { uoarbol_json(array('ok' => false, 'error' => 'Este intercambio no existe.')); }
        $org = uoarbol_es_dueno($g, (string) $R('clave'));
        $fecha_txt = wp_date('l j \d\e F', (new DateTime($g['fecha'], uoarbol_tz()))->getTimestamp());
        $base = array('ok' => true, 'nombre' => $g['nombre'], 'fecha_txt' => $fecha_txt, 'tope' => (int) $g['tope'], 'url' => uoarbol_url('i/' . $g['codigo'] . '/'));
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

    if ($op === 'actividad') {
        $c = get_transient('uoarbol_act');
        if (!is_array($c)) {
            $hoy = current_time('Y-m-d') . ' 00:00:00';
            $c = array('ok' => true, 'arboles_hoy' => (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('a') . ' WHERE creado>=%s', $hoy)),
                'regalos_hoy' => (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE tipo='regalo' AND creado>=%s", $hoy)));
            set_transient('uoarbol_act', $c, 10 * MINUTE_IN_SECONDS);
        }
        uoarbol_json($c);
    }
    if ($op === 'media') {
        $m = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('m') . ' WHERE id=%d', (int) $R('m')), ARRAY_A);
        $adm = current_user_can('manage_options');
        if (!$m || !hash_equals($m['tk'], (string) $R('t')) || !in_array($m['uso'], array('foto', 'voz', 'album'), true) || ($m['reportado'] && !$adm)) { status_header(404); exit; }
        $ma = $wpdb->get_row($wpdb->prepare('SELECT id, privado, pclave, premium, nivel, usuario FROM ' . uoarbol_t('a') . ' WHERE id=%d', (int) $m['arbol_id']), ARRAY_A);
        if ($ma && uoarbol_es_creador($ma)) { $ma['premium'] = 1; } /* v54: sin marca de agua también en los árboles del administrador */
        $mini = $m['uso'] === 'album' && $R('s');
        if ($m['uso'] === 'album' && !$mini && !$adm && (!$ma || !hash_equals(uoarbol_albg($ma), (string) $R('g')))) { status_header(404); exit; }
        if ($mini) { $m = uoarbol_mini($m); }
        elseif ($m['uso'] === 'album' && !$adm && !($ma && uoarbol_foto_libre($ma, (bool) $R('lib')))) { $m = uoarbol_marca_agua($m, (string) $R('vn')); } /* v31 */
        $priv = $ma && !empty($ma['privado']);
        if ($priv && !$adm && !hash_equals(uoarbol_acc($ma), (string) $R('a'))) { status_header(404); exit; }
        header('Cache-Control: ' . ($m['reportado'] || ($m['uso'] === 'album' && !$mini) ? 'private, no-store' : ($priv ? 'private, max-age=86400' : 'public, max-age=86400'))); /* v39.1: la foto grande no se guarda en caché (la marca cambia) */ uoarbol_sirve_media($m);
    }
    if ($op === 'patro') {
        if (!current_user_can('manage_options') || !$post || !wp_verify_nonce((string) $R('n'), 'uoarbol_rev')) { uoarbol_json(array('ok' => false), 403); }
        $url = esc_url_raw(trim((string) $R('url'))); $logo = esc_url_raw(trim((string) $R('logo')));
        $fe = function ($x) { $x = trim((string) $x); return preg_match('~^\d{4}-\d{2}-\d{2}$~', $x) ? $x : ''; };
        $p = array('on' => $R('on') === '1' ? 1 : 0, 'marca' => mb_substr(sanitize_text_field((string) $R('marca')), 0, 60), 'url' => preg_match('~^https?://~', $url) ? $url : '', 'logo' => preg_match('~^https://~', $logo) ? $logo : '',
            'texto' => mb_substr(sanitize_text_field((string) $R('texto')), 0, 40), 'desde' => $fe($R('desde')), 'hasta' => $fe($R('hasta')));
        if ($p['on'] && ($p['marca'] === '' || $p['url'] === '')) { uoarbol_json(array('ok' => false, 'error' => 'Para encenderlo hacen falta la marca y su enlace.')); }
        update_option('uoarbol_patro', $p, false);
        uoarbol_json(array('ok' => true, 'activo' => (bool) uoarbol_patro()));
    }
    if ($op === 'rev') {
        if (!current_user_can('manage_options') || !$post || !wp_verify_nonce((string) $R('n'), 'uoarbol_rev')) { uoarbol_json(array('ok' => false), 403); }
        $que = sanitize_key($R('que')); $id = (int) $R('id'); $acc = sanitize_key($R('acc'));
        if ($que === 'media') { if ($acc === 'borrar') { $wpdb->delete(uoarbol_t('m'), array('id' => $id)); } else { $wpdb->update(uoarbol_t('m'), array('reportado' => 0, 'revisado' => 1), array('id' => $id)); } }
        if ($que === 'texto') { if ($acc === 'borrar') { $wpdb->update(uoarbol_t('a'), array('bienvenida' => '', 'bien_rep' => 0), array('id' => $id)); } else { $wpdb->update(uoarbol_t('a'), array('bien_rep' => 2), array('id' => $id)); } }
        uoarbol_json(array('ok' => true));
    }
    if ($op === 'evento') {
        $e = sanitize_key($R('e'));
        if (in_array($e, array('imagen', 'copiar', 'red'), true) && uoarbol_freno('ev' . $e, 20, HOUR_IN_SECONDS)) { uoarbol_ev($e); }
        uoarbol_json(array('ok' => true));
    }
    if ($op === 'ideas') {
        uoarbol_json(array('ok' => true, 'ideas' => uoarbol_ideas((int) $R('tope', 0), (string) $R('tema'))));
    }

    $a = uoarbol_get(sanitize_key($R('codigo')));
    if (!$a) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol no existe.')); }
    $dueno = uoarbol_es_dueno($a, (string) $R('clave'));
    $lbok = (!empty($a['premium']) || !empty($a['nivel'])) && (string) $R('lb') !== '' && hash_equals(uoarbol_lb_tk($a), (string) $R('lb')); /* enlace de descarga del correo */
    $abierto = uoarbol_abierto($a);
    /* v50: guardar los árboles de este celular en la cuenta de ultraofertas.mx. Se verifica cada clave y se deja un pase de 30 min (nunca viajan claves en la URL) */
    if ($op === 'cuenta_prep') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede guardarlo en su cuenta.')); }
        if (!uoarbol_freno('cta', 20, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Espera un rato y vuelve a intentar.')); }
        $lista = array($a['codigo'] => (string) $R('clave')); $ex = json_decode(wp_unslash((string) $R('otros')), true);
        if (is_array($ex)) { foreach (array_slice($ex, 0, 30) as $p) { if (!is_array($p) || count($p) !== 2) { continue; } $cx = sanitize_key($p[0]); $kx = (string) $p[1]; if (isset($lista[$cx])) { continue; } $ax = uoarbol_get($cx); if ($ax && uoarbol_es_principal($ax, $kx)) { $lista[$cx] = $kx; } } }
        $tk = wp_generate_password(24, false, false); set_transient('uoarbol_lig_' . $tk, $lista, 30 * MINUTE_IN_SECONDS);
        uoarbol_json(array('ok' => true, 'url' => home_url('/mis-arboles/?t=' . $tk), 'n' => count($lista)));
    }
    /* v37: pantalla en vivo para la fiesta (bodas). Solo muestra lo que los novios aprueban; botón de pánico y modo seguro (solo texto) */
    if (in_array($op, array('vivo_ver', 'vivo_cola', 'vivo_mod', 'vivo_cfg'), true)) {
        if (!$post || !uoarbol_fiesta($a['ocasion'])) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        $ev = !empty($a['estilo']) ? json_decode((string) $a['estilo'], true) : array(); if (!is_array($ev)) { $ev = array(); }
        $vOff = !empty($ev['vo']); $vSeg = !empty($ev['vs']);
        if ($op === 'vivo_ver') {
            if (!hash_equals(uoarbol_vivo_tk($a), (string) $R('vt'))) { uoarbol_json(array('ok' => false, 'error' => 'Enlace de pantalla no válido.')); }
            $its = array();
            if (!$vOff) {
                $fo = array(); foreach ($wpdb->get_results($wpdb->prepare('SELECT id, item_id FROM ' . uoarbol_t('m') . " WHERE arbol_id=%d AND uso='mfoto'", $a['id']), ARRAY_A) as $md) { $fo[(int) $md['item_id']] = (int) $md['id']; }
                foreach ($wpdb->get_results($wpdb->prepare('SELECT id, de, mensaje FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo' AND oculto=0 AND vivo=1 ORDER BY id DESC LIMIT 60", $a['id']), ARRAY_A) as $it) {
                    $its[] = array('id' => (int) $it['id'], 'de' => $it['de'], 'mensaje' => $it['mensaje'], 'mf' => (!$vSeg && isset($fo[(int) $it['id']])) ? $fo[(int) $it['id']] : 0);
                }
            }
            $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo' AND oculto=0", $a['id']));
            uoarbol_json(array('ok' => true, 'nombre' => $a['nombre'], 'boda' => uoarbol_boda_de($a), 'url' => uoarbol_url($a['codigo'] . '/'), 'off' => $vOff, 'seguro' => $vSeg, 'total' => $n, 'items' => $its));
        }
        if (!$dueno) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        if ($op === 'vivo_mod') { $v = (int) $R('v'); if (!in_array($v, array(0, 1, 2), true)) { $v = 0; }
            $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('i') . " SET vivo=%d WHERE id=%d AND arbol_id=%d AND tipo='regalo'", $v, (int) $R('id'), $a['id'])); }
        if ($op === 'vivo_cfg') { foreach (array('vo', 'vs') as $kk) { if (isset($_REQUEST[$kk])) { if ($R($kk) === '1') { $ev[$kk] = '1'; } else { unset($ev[$kk]); } } }
            $wpdb->update(uoarbol_t('a'), array('estilo' => wp_json_encode($ev)), array('id' => $a['id'])); $vOff = !empty($ev['vo']); $vSeg = !empty($ev['vs']); }
        $fo = array(); foreach ($wpdb->get_results($wpdb->prepare('SELECT id, item_id FROM ' . uoarbol_t('m') . " WHERE arbol_id=%d AND uso='mfoto'", $a['id']), ARRAY_A) as $md) { $fo[(int) $md['item_id']] = (int) $md['id']; }
        $cola = array(); $cnt = array(0, 0, 0);
        foreach ($wpdb->get_results($wpdb->prepare('SELECT id, de, mensaje, vivo FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo' AND oculto=0 ORDER BY id DESC LIMIT 300", $a['id']), ARRAY_A) as $it) {
            $cnt[(int) $it['vivo']]++; if ((int) $it['vivo'] === 0 && count($cola) < 40) { $cola[] = array('id' => (int) $it['id'], 'de' => $it['de'], 'mensaje' => $it['mensaje'], 'mf' => isset($fo[(int) $it['id']]) ? $fo[(int) $it['id']] : 0); }
        }
        uoarbol_json(array('ok' => true, 'link' => uoarbol_url($a['codigo'] . '/') . '#vivo=' . uoarbol_vivo_tk($a), 'off' => $vOff, 'seguro' => $vSeg, 'pend' => $cnt[0], 'ok_n' => $cnt[1], 'no_n' => $cnt[2], 'cola' => $cola));
    }
    /* v28: invitaciones digitales */
    if (in_array($op, array('inv_ver', 'inv_resp'), true)) {
        if (!$post) { uoarbol_json(array('ok' => false), 405); }
        if (!uoarbol_freno('inv', 60, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Intenta en un rato.')); }
        $iv = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('inv') . ' WHERE tk=%s AND arbol_id=%d', preg_replace('~[^a-z0-9]~', '', (string) $R('inv')), $a['id']), ARRAY_A);
        if (!$iv) { uoarbol_json(array('ok' => false)); }
        $ini = uoarbol_inv_dia($a); $pasado = (new DateTime('now', uoarbol_tz())) > (clone $ini)->modify('+1 day');
        if ($op === 'inv_resp') {
            if ($pasado) { uoarbol_json(array('ok' => false, 'error' => 'La fiesta ya fue.')); }
            $si = $R('resp') === 'si'; $van = $si ? max(1, min((int) $iv['cupo'], (int) $R('van'))) : 0; $nota = uoarbol_txt($R('nota'), 200);
            if ($nota !== '' && !uoarbol_limpio($nota, true)) { uoarbol_json(array('ok' => false, 'error' => 'Tu mensaje tiene palabras no permitidas.')); }
            $wpdb->update(uoarbol_t('inv'), array('estado' => $si ? 'si' : 'no', 'van' => $van, 'nota' => $nota, 'resp' => $ahora), array('id' => $iv['id']));
            $iv = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('inv') . ' WHERE id=%d', $iv['id']), ARRAY_A); uoarbol_ev('rsvp');
        } elseif (empty($iv['visto'])) { $wpdb->update(uoarbol_t('inv'), array('visto' => $ahora), array('id' => $iv['id'])); }
        $nd = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='deseo' AND oculto=0", $a['id']));
        uoarbol_json(array('ok' => true, 'nombre' => $a['nombre'], 'ocasion' => $a['ocasion'], 'boda' => uoarbol_boda_de($a), 'url' => uoarbol_url($a['codigo'] . '/'), 'fecha_larga' => wp_date('l j \\d\\e F \\d\\e Y', $ini->getTimestamp()), 'inicio' => $ini->format('c'), 'pasado' => $pasado, 'deseos' => $nd > 0,
            'inv' => array('nombre' => $iv['nombre'], 'tipo' => $iv['tipo'], 'cupo' => (int) $iv['cupo'], 'estado' => $iv['estado'], 'van' => (int) $iv['van'], 'nota' => $iv['nota'])));
    }
    if (in_array($op, array('inv_lista', 'inv_crear', 'inv_quitar', 'inv_varias', 'inv_diseno'), true)) {
        if (!$post || !$dueno || $a['ocasion'] === 'memoria') { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        if ($op === 'inv_diseno') {
            $di = sanitize_key($R('dis')); if (!in_array($di, uoarbol_inv_disenos(), true)) { uoarbol_json(array('ok' => false, 'error' => 'Ese diseño no existe.')); }
            $bi = uoarbol_boda_de($a) ?: array(); $bi['dis'] = $di; $wpdb->update(uoarbol_t('a'), array('boda' => wp_json_encode($bi)), array('id' => $a['id'])); uoarbol_json(array('ok' => true, 'dis' => $di));
        }
        if ($op === 'inv_varias') { /* una por renglón: «Familia Pérez, 4» */
            $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('inv') . ' WHERE arbol_id=%d', $a['id'])); $hechas = 0; $malas = 0;
            foreach (array_slice(preg_split('/\R/u', (string) wp_unslash($_POST['lista'] ?? '')), 0, 200) as $ren) {
                if (trim($ren) === '') { continue; } $cu = 1; if (preg_match('/^(.*?)[\s,;:\t]+(\d{1,2})\s*$/u', $ren, $mr)) { $ren = $mr[1]; $cu = max(1, min(20, (int) $mr[2])); }
                $nom = uoarbol_txt($ren, 60); if (mb_strlen($nom) < 2 || !uoarbol_limpio($nom, true) || $n >= 500) { $malas++; continue; }
                $tp = preg_match('/^(familia|fam\.?)\s/iu', $nom) ? 'familia' : ($cu === 2 ? 'pareja' : ($cu > 2 ? 'familia' : 'persona')); if ($tp === 'familia' && $cu === 1 && empty($mr)) { $cu = 4; } $mr = null;
                if ($wpdb->insert(uoarbol_t('inv'), array('arbol_id' => $a['id'], 'tk' => strtolower(wp_generate_password(12, false, false)), 'nombre' => $nom, 'tipo' => $tp, 'cupo' => $cu, 'creado' => $ahora))) { $hechas++; $n++; }
            }
            if (!$hechas) { uoarbol_json(array('ok' => false, 'error' => 'Escribe un invitado por renglón.')); } uoarbol_json(array('ok' => true, 'hechas' => $hechas, 'malas' => $malas));
        }
        if ($op === 'inv_crear') {
            $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('inv') . ' WHERE arbol_id=%d', $a['id']));
            if ($n >= 500) { uoarbol_json(array('ok' => false, 'error' => 'Llegaste al máximo de 500 invitaciones.')); }
            $nom = uoarbol_txt($R('nombre'), 60); if (mb_strlen($nom) < 2) { uoarbol_json(array('ok' => false, 'error' => 'Escribe para quién es.')); }
            if (!uoarbol_limpio($nom, true)) { uoarbol_json(array('ok' => false, 'error' => 'El nombre tiene palabras no permitidas.')); }
            $tp = sanitize_key($R('tipo')); if (!in_array($tp, array('persona', 'pareja', 'familia'), true)) { $tp = 'persona'; }
            $cu = max(1, min(20, (int) $R('cupo')));
            $wpdb->insert(uoarbol_t('inv'), array('arbol_id' => $a['id'], 'tk' => strtolower(wp_generate_password(12, false, false)), 'nombre' => $nom, 'tipo' => $tp, 'cupo' => $cu, 'creado' => $ahora));
        }
        if ($op === 'inv_quitar') { $wpdb->delete(uoarbol_t('inv'), array('id' => (int) $R('id'), 'arbol_id' => $a['id'])); }
        $l = $wpdb->get_results($wpdb->prepare('SELECT id, tk, nombre, tipo, cupo, estado, van, nota, visto FROM ' . uoarbol_t('inv') . ' WHERE arbol_id=%d ORDER BY id DESC', $a['id']), ARRAY_A);
        foreach ($l as &$x) { $x['visto'] = !empty($x['visto']); } unset($x);
        uoarbol_json(array('ok' => true, 'lista' => $l));
    }
    if ($op === 'pedir_acceso') { /* v46: alguien sin contraseña pide acceso; se avisa por correo al dueño (nunca se manda la contraseña) */
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (empty($a['privado']) || empty($a['correo']) || !is_email($a['correo'])) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol no recibe solicitudes.')); }
        $pn = uoarbol_txt($R('nombre'), 60); $pc = uoarbol_txt($R('contacto'), 100); $pm = uoarbol_txt($R('msj'), 300);
        if ($pn === '' || $pc === '') { uoarbol_json(array('ok' => false, 'error' => 'Escribe tu nombre y cómo te pueden contactar.')); }
        if (!uoarbol_limpio($pn . ' ' . $pc . ' ' . $pm, true)) { uoarbol_json(array('ok' => false, 'error' => 'Tu mensaje tiene palabras no permitidas.')); }
        if (!uoarbol_freno('pacc', 3, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Ya enviaste solicitudes. Espera un rato.')); }
        $kd = 'uoarbol_pacc_' . $a['id'] . '_' . current_time('Ymd'); $nd = (int) get_transient($kd); if ($nd >= 10) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol ya recibió muchas solicitudes hoy. Intenta mañana.')); } set_transient($kd, $nd + 1, DAY_IN_SECONDS);
        $cuerpo = "Hola,\n\nAlguien abrió el enlace de tu árbol privado «" . $a['nombre'] . "» y te pide la contraseña para entrar:\n\nNombre: " . $pn . "\nCómo contactarle: " . $pc . ($pm !== '' ? "\nMensaje: " . $pm : '') . "\n\nSi lo conoces y quieres darle acceso, contáctale y pásale la contraseña tú mismo. Si no lo conoces, ignora este correo: nadie entra sin la contraseña.\n\nTu árbol: " . uoarbol_url($a['codigo'] . '/') . "\n\nMi Árbol · UltraOfertas.mx";
        wp_mail($a['correo'], '🔒 Alguien pide acceso al árbol de ' . $a['nombre'], $cuerpo, array('Reply-To: UltraOfertas <info@ultraofertas.mx>'));
        uoarbol_ev('pacc');
        uoarbol_json(array('ok' => true));
    }
    if ($op === 'entrar') {
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (empty($a['privado'])) { uoarbol_json(array('ok' => true, 'acc' => '')); }
        if (!uoarbol_freno('entrar' . $a['id'], 12, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Demasiados intentos. Espera un rato y vuelve a intentar.')); }
        $kf = 'uoarbol_pwfal_' . $a['id']; $fal = (int) get_transient($kf);
        if ($fal >= 40) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol recibió muchos intentos con contraseña equivocada y quedó protegido un rato. Intenta en una hora.')); } /* v32: tope para todas las IP juntas */
        if (!hash_equals($a['pclave'], uoarbol_pw($a['codigo'], wp_unslash((string) $R('pw'))))) { set_transient($kf, $fal + 1, HOUR_IN_SECONDS); usleep(400000); uoarbol_json(array('ok' => false, 'error' => 'Contraseña incorrecta. Pídesela a quien te compartió el árbol.')); }
        $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('a') . ' SET pentradas=pentradas+1 WHERE id=%d', $a['id']));
        uoarbol_json(array('ok' => true, 'acc' => uoarbol_acc($a)));
    }
    if (!empty($a['privado']) && !$dueno && !($lbok && in_array($op, array('libro', 'mediam'), true)) && !($op === 'mediam' && (string) $R('vt') !== '') && !hash_equals(uoarbol_acc($a), (string) $R('acc'))) { uoarbol_json(array('ok' => false, 'privado' => true, 'nombre' => (string) $a['nombre'], 'tipo' => (string) $a['tipo'], 'ocasion' => (string) $a['ocasion'], 'pedir' => !empty($a['correo']) && is_email($a['correo']) ? 1 : 0, 'error' => 'Este árbol es privado.')); }
    if ($op === 'pp_orden') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false), 403); }
        $bn = uoarbol_fiesta($a['ocasion']) ? max(0, min(3, (int) $R('nivel'))) : 0; $bya = (int) (isset($a['nivel']) ? $a['nivel'] : 0);
        if ($bn) { if ($bn <= $bya) { uoarbol_json(array('ok' => false, 'ya' => true)); } }
        elseif (!empty($a['premium'])) { uoarbol_json(array('ok' => false, 'ya' => true)); }
        if (!uoarbol_pp_ok()) { uoarbol_json(array('ok' => false, 'error' => 'El pago no está disponible en este momento. Intenta más tarde.')); }
        if (!uoarbol_freno('pp' . $a['id'], 12, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Demasiados intentos. Espera un rato.')); }
        $monto = number_format(uoarbol_precio(), 2, '.', '');
        if ($bn) { $bp = uoarbol_boda_precios(); $monto = number_format($bp[$bn] - ($bya ? $bp[$bya] : 0), 2, '.', ''); } /* v26: solo la diferencia */
        $r = uopp_api('POST', '/v2/checkout/orders', array('intent' => 'CAPTURE', 'purchase_units' => array(array('custom_id' => 'ar|' . $a['codigo'], 'description' => ($bn ? 'Recuerdo de boda ' . uoarbol_boda_n($bn) : ($a['tipo'] === 'recuerdo' ? 'Libro de recuerdos' : 'Árbol premium')) . ' · miarbol ' . $a['codigo'], 'amount' => array('currency_code' => 'MXN', 'value' => $monto))),
            'application_context' => array('brand_name' => 'UltraOfertas', 'shipping_preference' => 'NO_SHIPPING', 'user_action' => 'PAY_NOW')), 'uoar-c-' . wp_generate_uuid4());
        if (!$r['ok'] || empty($r['json']['id'])) { uoarbol_json(array('ok' => false, 'error' => 'PayPal no respondió. Intenta de nuevo.')); }
        $wpdb->insert(uoarbol_t('pg'), array('orden_id' => $r['json']['id'], 'arbol_id' => $a['id'], 'monto' => $monto, 'nivel' => $bn, 'estado' => 'creada', 'creado' => $ahora, 'actualizado' => $ahora));
        uoarbol_json(array('ok' => true, 'id' => $r['json']['id']));
    }
    if ($op === 'pp_capturar') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false), 403); }
        $oid = preg_replace('/[^A-Z0-9]/', '', strtoupper((string) $R('orden')));
        if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uoarbol_t('pg') . ' WHERE orden_id=%s AND arbol_id=%d', $oid, $a['id']))) { uoarbol_json(array('ok' => false, 'error' => 'Orden desconocida.')); }
        $c = uopp_api('POST', '/v2/checkout/orders/' . $oid . '/capture', new stdClass(), 'uoar-k-' . $oid);
        $res = uoarbol_pp_procesa($oid, ($c['ok'] && !empty($c['json'])) ? $c['json'] : uopp_lee_orden($oid), 'navegador');
        uoarbol_json(array('ok' => (bool) $res['ok'], 'error' => $res['ok'] ? '' : ($res['msg'] === 'no_completada' ? 'PayPal aún no confirma el pago. Si se cobró, se activará solo en unos minutos.' : 'No pudimos confirmar el pago. Si se cobró, escríbenos a info@ultraofertas.mx y lo activamos.')));
    }
    if ($op === 'libro') {
        if (!$post || !($dueno || $lbok)) { uoarbol_json(array('ok' => false, 'error' => 'Este enlace no es válido.')); }
        if (empty($a['premium']) && empty($a['nivel'])) { uoarbol_json(array('ok' => false, 'error' => 'El libro de recuerdos es parte del premium.')); }
        $rec = $a['tipo'] === 'recuerdo';
        $info = array('nombre' => $a['nombre'], 'ocasion' => $a['ocasion'], 'boda' => uoarbol_boda_de($a), 'nivel' => (int) (isset($a['nivel']) ? $a['nivel'] : 0), 'musica' => isset($a['musica']) ? $a['musica'] : '', 'tema' => $a['tema'] !== '' ? $a['tema'] : 'clasico', 'tipo' => $a['tipo'], 'abre' => (new DateTime($a['abre'], uoarbol_tz()))->format('c'), 'abre_txt' => wp_date('j \d\e F', (new DateTime($a['abre'], uoarbol_tz()))->getTimestamp()));
        if (!$rec && !$abierto) { uoarbol_json(array('ok' => false, 'info' => $info, 'error' => 'Tu libro estará listo cuando se abra el árbol, el ' . $info['abre_txt'] . '. Vuelve a entrar a este enlace ese día.')); }
        $med = array(); foreach ($wpdb->get_results($wpdb->prepare('SELECT id, item_id, uso FROM ' . uoarbol_t('m') . " WHERE arbol_id=%d AND uso IN ('mfoto','mvoz')", $a['id']), ARRAY_A) as $md) { $med[(int) $md['item_id']][$md['uso'] === 'mfoto' ? 'mf' : 'mv'] = (int) $md['id']; }
        $out = array();
        foreach ($wpdb->get_results($wpdb->prepare('SELECT id, de, mensaje, emoji, icono, creado FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo' AND oculto=0 ORDER BY id ASC", $a['id']), ARRAY_A) as $it) {
            $out[] = array('de' => $it['de'], 'mensaje' => $it['mensaje'], 'emoji' => $it['emoji'] !== '' ? $it['emoji'] : '💌', 'icono' => $it['icono'], 'cuando' => wp_date('j \d\e F \d\e Y', strtotime($it['creado'])), 'mf' => isset($med[(int) $it['id']]['mf']) ? $med[(int) $it['id']]['mf'] : 0, 'mv' => isset($med[(int) $it['id']]['mv']) ? $med[(int) $it['id']]['mv'] : 0);
        }
        $albq = array(); $albi = array(); $em = json_decode((string) $a['estilo'], true); $info['mf'] = is_array($em) ? (int) ($em['mf'] ?? 0) : 0; foreach ($wpdb->get_results($wpdb->prepare('SELECT id, tk, nota, enc FROM ' . uoarbol_t('m') . " WHERE arbol_id=%d AND item_id=0 AND uso='album' AND reportado=0 ORDER BY orden ASC, id ASC", $a['id']), ARRAY_A) as $md) { $albq[] = 'm=' . (int) $md['id'] . '&t=' . $md['tk'] . '&g=' . uoarbol_albg($a) . (!empty($a['privado']) ? '&a=' . uoarbol_acc($a) : ''); $albi[] = array('nota' => (string) $md['nota'], 'enc' => (string) $md['enc']); } /* v24, v54 */
        uoarbol_json(array('ok' => true, 'info' => $info, 'album' => $albq, 'albinfo' => $albi, 'regalos' => $out, 'fecha' => $rec ? '' : wp_date('j \d\e F \d\e Y', (new DateTime($a['abre'], uoarbol_tz()))->getTimestamp())));
    }
    if ($op === 'rol') { /* v33: quien creó el árbol dice quién es (papá, mamá, abuela...) */
        if (!$post || !uoarbol_es_principal($a, (string) $R('clave'))) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        $rl = sanitize_key($R('rol')); if (!in_array($rl, array('papa', 'mama', 'abuela', 'abuelo', 'tia', 'tio', 'madrina', 'padrino', 'otro'), true)) { uoarbol_json(array('ok' => false, 'error' => 'Elige quién eres.')); }
        $ea = !empty($a['estilo']) ? json_decode((string) $a['estilo'], true) : array(); if (!is_array($ea)) { $ea = array(); } $ea['rol'] = $rl;
        $wpdb->update(uoarbol_t('a'), array('estilo' => wp_json_encode($ea)), array('id' => $a['id'])); uoarbol_json(array('ok' => true));
    }
    if ($op === 'codueno') {
        if (!$post || !uoarbol_es_principal($a, (string) $R('clave'))) { uoarbol_json(array('ok' => false, 'error' => 'Solo quien creó el árbol puede invitar o quitar co-dueños.')); }
        $lista = uoarbol_codue($a);
        if ($R('acc') === 'quitar') {
            $id = (int) $R('id'); $lista = array_values(array_filter($lista, function ($c) use ($id) { return (int) $c['id'] !== $id; }));
            $wpdb->update(uoarbol_t('a'), array('codue' => $lista ? wp_json_encode($lista, JSON_UNESCAPED_UNICODE) : ''), array('id' => $a['id']));
            uoarbol_json(array('ok' => true));
        }
        if (count($lista) >= 5) { uoarbol_json(array('ok' => false, 'error' => 'Máximo 5 co-dueños. Quita a alguien para invitar a otra persona.')); }
        $n = uoarbol_txt($R('nombre'), 30);
        if (mb_strlen($n) < 1) { uoarbol_json(array('ok' => false, 'error' => 'Escribe el nombre de la persona.')); }
        if (!uoarbol_limpio($n, true)) { uoarbol_json(array('ok' => false, 'error' => 'El nombre tiene palabras no permitidas.')); }
        $k = wp_generate_password(20, false, false); $id = 1; foreach ($lista as $c) { $id = max($id, (int) $c['id'] + 1); }
        $lista[] = array('id' => $id, 'n' => $n, 'h' => hash('sha256', $k . wp_salt('auth')), 'c' => current_time('Y-m-d'));
        $wpdb->update(uoarbol_t('a'), array('codue' => wp_json_encode($lista, JSON_UNESCAPED_UNICODE)), array('id' => $a['id']));
        uoarbol_json(array('ok' => true, 'clave' => $k, 'id' => $id));
    }
    if ($op === 'privado') {
        if (!$dueno || !$post) { uoarbol_json(array('ok' => false), 403); }
        $on = $R('privado') === '1'; $pw = trim((string) wp_unslash($R('pw')));
        if ($pw !== '' && (mb_strlen($pw) < 6 || mb_strlen($pw) > 40)) { uoarbol_json(array('ok' => false, 'error' => 'La contraseña debe tener de 6 a 40 letras o números.')); }
        if ($on && $pw === '' && empty($a['pclave'])) { uoarbol_json(array('ok' => false, 'error' => 'Elige una contraseña.')); }
        $upd = array('privado' => $on ? 1 : 0); if ($on && $pw !== '') { $upd['pclave'] = uoarbol_pw($a['codigo'], $pw); }
        $wpdb->update(uoarbol_t('a'), $upd, array('id' => $a['id']));
        uoarbol_json(array('ok' => true, 'privado' => $on));
    }

    if ($op === 'ver') {
        if (!$dueno && uoarbol_freno('v' . $a['id'], 1, 30 * MINUTE_IN_SECONDS)) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('a') . ' SET visitas=visitas+1 WHERE id=%d', $a['id'])); }
        $items = $wpdb->get_results($wpdb->prepare('SELECT * FROM ' . uoarbol_t('i') . ' WHERE arbol_id=%d AND oculto=0 ORDER BY id ASC', $a['id']), ARRAY_A);
        $medm = array(); $alb = array(); $pub = array('foto' => '', 'voz' => '', 'foto_rep' => 0, 'voz_rep' => 0);
        foreach ($wpdb->get_results($wpdb->prepare('SELECT id, item_id, uso, tk, reportado, orden, nota, enc FROM ' . uoarbol_t('m') . ' WHERE arbol_id=%d ORDER BY orden ASC, id ASC', $a['id']), ARRAY_A) as $md) {
            if ((int) $md['item_id'] === 0 && $md['uso'] === 'album') { if (!$md['reportado'] || $dueno) { $alb[] = array('id' => (int) $md['id'], 'nota' => (string) $md['nota'], 'enc' => (string) $md['enc'], 'th' => '/wp-admin/admin-ajax.php?action=uoarbol&op=media&m=' . (int) $md['id'] . '&t=' . $md['tk'] . (!empty($a['privado']) ? '&a=' . uoarbol_acc($a) : '') . '&s=1'); } continue; }
            if ((int) $md['item_id'] === 0) { if (!$md['reportado'] || $dueno) { $pub[$md['uso']] = admin_url('admin-ajax.php') . '?action=uoarbol&op=media&m=' . (int) $md['id'] . '&t=' . $md['tk'] . (!empty($a['privado']) ? '&a=' . uoarbol_acc($a) : ''); } $pub[$md['uso'] . '_rep'] = (int) $md['reportado']; }
            else { $medm[(int) $md['item_id']][$md['uso'] === 'mfoto' ? 'mf' : ($md['uso'] === 'mvid' ? 'md' : 'mv')] = (int) $md['id']; }
        }
        if (!$dueno) { unset($pub['foto_rep'], $pub['voz_rep']); }
        $deseos = array(); $regalos = array();
        foreach ($items as $it) {
            if ($it['tipo'] === 'deseo') {
                $deseos[] = array('id' => (int) $it['id'], 'titulo' => uoarbol_corto($it['titulo']), 'tc' => $it['titulo'], 'img' => $it['img'], 'precio' => (float) $it['precio'],
                    'tienda' => uoarbol_tienda_nombre($it['tienda']), 'ir' => uoarbol_url('ir/' . (int) $it['id']),
                    'apartado' => $dueno ? false : (bool) $it['apartado']); /* el dueño no ve lo apartado: es sorpresa */
            } else {
                $g = array('id' => (int) $it['id'], 'icono' => $it['icono'], 'caja' => isset($it['caja']) ? (string) $it['caja'] : '', 'emoji' => $it['emoji'] !== '' ? $it['emoji'] : '🎁');
                $lee = $dueno || (isset($a['tipo']) && in_array($a['tipo'], array('familia', 'recuerdo'), true)); /* árbol familiar: al abrirse, todos los que entran leen los mensajes */
                if ($abierto && $lee && isset($medm[(int) $it['id']])) { $g += $medm[(int) $it['id']]; }
                if ($abierto && $lee) { $g['de'] = $it['de']; $g['mensaje'] = $it['mensaje']; if (!empty($it['reto'])) { $g['rt'] = (int) $it['reto']; } } /* los mensajes solo los lee el dueño */
                $regalos[] = $g;
            }
        }
        $abre = new DateTime($a['abre'], uoarbol_tz());
        uoarbol_json(array('ok' => true, 'nombre' => $a['nombre'], 'ocasion' => $a['ocasion'], 'abre' => $abre->format('c'), 'abre_txt' => wp_date('j \d\e F', $abre->getTimestamp()),
            'abierto' => $abierto, 'cuenta' => ($dueno && !empty($a['usuario'])) ? 1 : 0, 'alista' => (($alx = json_decode((string) $a['estilo'], true)) && !empty($alx['al'])) ? ($dueno ? $alx['al'] : uoarbol_url('ir/l/' . $a['codigo'])) : '', 'vtope' => uoarbol_vid_tope($a), 'vseg' => uoarbol_vid_seg($a), 'vusados' => uoarbol_vid_tope($a) ? uoarbol_vid_usados($a['id']) : 0, 'tope' => (int) $a['tope'], 'max' => UOARBOL_MAX_DESEOS, 'dueno' => $dueno, 'tarjeta' => $a['correo'] !== '', 'tema' => $a['tema'] !== '' ? $a['tema'] : 'clasico', 'musica' => isset($a['musica']) && $a['musica'] !== '' ? $a['musica'] : '', 'bienvenida' => (!empty($a['bienvenida']) && ((int) $a['bien_rep'] !== 1 || $dueno)) ? $a['bienvenida'] : '', 'bien_rep' => $dueno ? (int) $a['bien_rep'] : 0, 'estilo' => !empty($a['estilo']) ? (json_decode($a['estilo'], true) ?: new stdClass()) : new stdClass(), 'medios' => $pub, 'boda' => uoarbol_boda_de($a), 'abre_largo' => wp_date('j \\d\\e F \\d\\e Y', (new DateTime($a['abre'], uoarbol_tz()))->getTimestamp()), 'album' => $alb, 'albg' => $dueno ? uoarbol_albg($a) : '', 'correo' => $dueno ? $a['correo'] : '', 'deseos' => $deseos, 'regalos' => $regalos, 'url' => uoarbol_url($a['codigo'] . '/'), 'premium' => (int) $a['premium'], 'nivel' => (int) (isset($a['nivel']) ? $a['nivel'] : 0), 'bprecios' => uoarbol_fiesta($a['ocasion']) ? array_values(uoarbol_boda_precios()) : null, 'borra' => wp_date('j \\d\\e F \\d\\e Y', (new DateTime($a['abre'], uoarbol_tz()))->modify('+90 days')->getTimestamp()), 'precio' => uoarbol_precio(), 'patro' => (empty($a['privado']) && empty($a['premium']) && $a['tipo'] !== 'recuerdo') ? uoarbol_patro_pub($R('pv') === '1' && !$dueno, $R('pp') === '1') : null, 'privado' => (int) $a['privado'], 'tipo' => isset($a['tipo']) && $a['tipo'] !== '' ? $a['tipo'] : 'yo', 'principal' => $dueno && uoarbol_es_principal($a, (string) $R('clave')), 'codue' => ($dueno && uoarbol_es_principal($a, (string) $R('clave'))) ? array_map(function ($c) { return array('id' => (int) $c['id'], 'n' => (string) $c['n'], 'c' => (string) $c['c']); }, uoarbol_codue($a)) : array(), 'entradas' => $dueno ? (int) $a['pentradas'] : 0));
    }

    if ($op === 'perfil') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        $cambio = array(); $err = '';
        if ($R('b_mar') !== '' && $R('b_mar') !== null && uoarbol_fiesta($a['ocasion'])) { $bm = uoarbol_boda_de($a) ?: array(); $bm['mar'] = (string) max(1, min(5, (int) $R('b_mar'))); $cambio['boda'] = wp_json_encode($bm); } /* v26 */
        if ($R('b_set')) { $bd = uoarbol_boda_lee($R); if ($bd === false) { uoarbol_json(array('ok' => false, 'error' => 'Los datos de la boda tienen palabras no permitidas.')); } $bo = uoarbol_boda_de($a); foreach (array('mar', 'dis') as $q) { if ($bo && isset($bo[$q])) { $bd[$q] = $bo[$q]; } } $cambio['boda'] = $bd ? wp_json_encode($bd) : ''; } /* v25 */
        if (isset($_REQUEST['bienvenida'])) { $b = uoarbol_txt($R('bienvenida'), 200); if ($b !== '' && !uoarbol_limpio($b, true)) { uoarbol_json(array('ok' => false, 'error' => 'Tu bienvenida tiene palabras no permitidas.')); } $cambio['bienvenida'] = $b; $cambio['bien_rep'] = 0; }
        if (isset($_REQUEST['amz_lista'])) { $lu = uoarbol_lista_ok(wp_unslash((string) $_REQUEST['amz_lista'])); if ($lu === false) { $lg = get_option('uoarbol_lista_rech', array()); if (!is_array($lg)) { $lg = array(); } $lg[] = current_time('mysql') . ' ' . mb_substr(wp_unslash((string) $_REQUEST['amz_lista']), 0, 300); update_option('uoarbol_lista_rech', array_slice($lg, -15), false); uoarbol_json(array('ok' => false, 'error' => 'Ese enlace no es de una lista de deseos de Amazon. En Amazon abre tu lista, toca Compartir y copia el enlace.')); }
            $ea = !empty($a['estilo']) ? json_decode((string) $a['estilo'], true) : array(); if (!is_array($ea)) { $ea = array(); } if ($lu === '') { unset($ea['al']); } else { $ea['al'] = $lu; }
            $okg = $wpdb->update(uoarbol_t('a'), array('estilo' => wp_json_encode($ea)), array('id' => $a['id'])); $chk = json_decode((string) $wpdb->get_var($wpdb->prepare('SELECT estilo FROM ' . uoarbol_t('a') . ' WHERE id=%d', $a['id'])), true);
            if ($okg === false || (string) (is_array($chk) && isset($chk['al']) ? $chk['al'] : '') !== (string) $lu) { uoarbol_json(array('ok' => false, 'error' => 'No se pudo guardar tu lista. Inténtalo otra vez en un momento.')); }
            uoarbol_json(array('ok' => true, 'alista' => $lu)); } /* v43, v45: se comprueba que quedó guardada */
        if (isset($_REQUEST['estilo'])) { $es = json_decode(wp_unslash((string) $R('estilo')), true); $ok = array();
            if (is_array($es)) { if (isset($es['f']) && in_array($es['f'], array('', 'noche', 'bosque', 'vino', 'oceano', 'atardecer', 'rosa', 'dorado', 'cielo'), true)) { $ok['f'] = $es['f']; } if (isset($es['p']) && in_array($es['p'], array('', 'nieve', 'chispas', 'confeti', 'corazones', 'petalos', 'estrellas', 'fuegos', 'nada'), true)) { $ok['p'] = $es['p']; } foreach (array('pu' => array('es', 'ro', 'co', 'lu', 'fl', 'cp', 'mo', 'cr'), 'pc' => array('or', 'pl', 'cb', 'ro', 'bl'), 'lu' => array('co', 'ca', 'bl', 'az', 'ro', 'no'), 'bo' => array('cr', 'an', 'ce', 'do', 'pl', 'no'), 'mf' => array('1', '2', '3', '4', '5', '6', '7'), 'rt' => array('0', '1')) as $ak => $av) { if (isset($es[$ak]) && in_array($es[$ak], $av, true)) { $ok[$ak] = $es[$ak]; } } if (isset($es['ac']) && in_array($es['ac'], array('pino', 'salvia', 'marino', 'vino', 'lino', 'ciruela', 'rosa', 'petroleo', 'lavanda', 'bosque', 'nieve', 'arena', 'cielo', 'carbon', 'nevado', 'dorado', 'rojo', 'morado', 'azul', 'turquesa', 'plata', 'negro', 'champana'), true)) { $ok['ac'] = $es['ac']; } }
            $ea = !empty($a['estilo']) ? json_decode((string) $a['estilo'], true) : array(); if (is_array($ea) && isset($ea['rol'])) { $ok['rol'] = $ea['rol']; } /* v33 */ if (is_array($ea) && !empty($ea['al'])) { $ok['al'] = $ea['al']; } /* v43 */
            $cambio['estilo'] = wp_json_encode(array_filter($ok)); }
        if (trim((string) $R('fecha')) !== '' && !$abierto) { $d = uoarbol_fecha_ocasion('fecha', $R('fecha'));
            if ($d && preg_match('~^(\d{1,2}):(\d{2})$~', (string) $R('hora'), $hm)) { $d->setTime(min(23, (int) $hm[1]), min(59, (int) $hm[2])); }
            if (!$d || $d <= new DateTime('now', uoarbol_tz())) { uoarbol_json(array('ok' => false, 'error' => 'Elige una fecha y hora futuras (máximo en un año).')); }
            $cambio['abre'] = $d->format('Y-m-d H:i:s'); }
        if ($cambio) { $wpdb->update(uoarbol_t('a'), $cambio, array('id' => $a['id'])); }
        if ((string) $R('alb_orden') !== '') { foreach (array_slice(array_map('intval', explode(',', (string) $R('alb_orden'))), 0, 20) as $pos => $mid) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('m') . " SET orden=%d WHERE id=%d AND arbol_id=%d AND uso='album'", $pos + 1, $mid, $a['id'])); } } /* v30 */
        if ((int) $R('alb_eid')) { $en = (string) $R('alb_enc'); if (!preg_match('~^(\d{1,3}),(\d{1,3}),(\d{3})$~', $en, $em) || (int) $em[1] > 100 || (int) $em[2] > 100 || (int) $em[3] < 100 || (int) $em[3] > 300) { $en = ''; } /* v41: encuadre de la foto dentro del marco (x,y,zoom) */
            $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('m') . " SET enc=%s WHERE id=%d AND arbol_id=%d AND uso='album'", $en, (int) $R('alb_eid'), $a['id'])); }
        if ((int) $R('alb_nid')) { $nt = uoarbol_txt($R('alb_nota'), 90); if ($nt !== '' && !uoarbol_limpio($nt, true)) { uoarbol_json(array('ok' => false, 'error' => 'La nota tiene palabras no permitidas.')); } $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('m') . " SET nota=%s WHERE id=%d AND arbol_id=%d AND uso='album'", $nt, (int) $R('alb_nid'), $a['id'])); }
        if ((int) $R('quitar_album')) { $wpdb->query($wpdb->prepare('DELETE FROM ' . uoarbol_t('m') . " WHERE id=%d AND arbol_id=%d AND uso='album'", (int) $R('quitar_album'), $a['id'])); }
        if (!empty($_FILES['album']['tmp_name'])) {
            $na = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('m') . " WHERE arbol_id=%d AND uso='album'", $a['id']));
            if ($na >= 10) { $err = 'El álbum ya tiene 10 fotos. Quita una para subir otra.'; }
            elseif (!uoarbol_freno('alb' . $a['id'], 40, HOUR_IN_SECONDS)) { $err = 'Espera un rato para volver a subir.'; }
            else { $e = uoarbol_guarda_media($a['id'], 0, 'album', $_FILES['album']); if ($e !== '') { $err = $e; } elseif ($wpdb->insert_id) { $wpdb->update(uoarbol_t('m'), array('orden' => 100 + $na), array('id' => $wpdb->insert_id)); } }
        }
        foreach (array('foto', 'voz') as $uso) {
            if ($R('quitar_' . $uso)) { $wpdb->query($wpdb->prepare('DELETE FROM ' . uoarbol_t('m') . ' WHERE arbol_id=%d AND item_id=0 AND uso=%s', $a['id'], $uso)); }
            if (!empty($_FILES[$uso]['tmp_name'])) { if (!uoarbol_freno('med' . $a['id'], 20, HOUR_IN_SECONDS)) { $err = 'Espera un rato para volver a subir.'; break; } $e = uoarbol_guarda_media($a['id'], 0, $uso, $_FILES[$uso]); if ($e !== '') { $err = $e; } }
        }
        uoarbol_json(array('ok' => $err === '', 'error' => $err));
    }
    if ($op === 'mediam') {
        $vivoF = 0; /* v37: foto para la pantalla en vivo (aprobada) o para la cola de aprobación del dueño */
        if (uoarbol_fiesta($a['ocasion']) && $R('vt') !== null && $R('vt') !== '' && hash_equals(uoarbol_vivo_tk($a), (string) $R('vt'))) { $vivoF = 1; }
        if (uoarbol_fiesta($a['ocasion']) && $dueno && $R('cola')) { $vivoF = 2; }
        if ($vivoF) { $mi = (int) $wpdb->get_var($wpdb->prepare('SELECT i.vivo FROM ' . uoarbol_t('m') . ' m JOIN ' . uoarbol_t('i') . " i ON i.id=m.item_id WHERE m.id=%d AND m.arbol_id=%d AND m.uso='mfoto'", (int) $R('m'), $a['id']));
            if ($vivoF === 1 && $mi !== 1) { status_header(403); exit; } }
        if (!$post || (!$vivoF && (!($dueno || $lbok || (isset($a['tipo']) && in_array($a['tipo'], array('familia', 'recuerdo'), true))) || !$abierto))) { status_header(403); exit; }
        $m = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoarbol_t('m') . " WHERE id=%d AND arbol_id=%d AND uso IN ('mfoto','mvoz','mvid')", (int) $R('m'), $a['id']), ARRAY_A);
        if (!$m) { status_header(404); exit; }
        if ($m['uso'] === 'mvid') { /* v35 */ $fp = uoarbol_vid_dir() . '/' . basename($m['ruta']); if ($m['ruta'] === '' || !is_file($fp)) { status_header(404); exit; }
            while (ob_get_level() > 0) { ob_end_clean(); } header('Content-Type: ' . $m['mime']); header('Content-Length: ' . filesize($fp)); header('Cache-Control: private, no-store'); header('X-Content-Type-Options: nosniff'); header('X-Robots-Tag: noindex'); readfile($fp); exit; }
        if ($vivoF && $m['uso'] !== 'mfoto') { status_header(403); exit; }
        if ($m['uso'] === 'mfoto' && !uoarbol_foto_libre($a, (bool) $R('lib'))) { $m = uoarbol_marca_agua($m); } /* v31 */
        header('Cache-Control: private, no-store'); uoarbol_sirve_media($m);
    }
    if ($op === 'reportar') {
        if (!$post) { uoarbol_json(array('ok' => false), 405); }
        if (!uoarbol_freno('rep', 6, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => true)); }
        $que = sanitize_key($R('que'));
        if ($que === 'texto') { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('a') . ' SET bien_rep=1 WHERE id=%d AND bien_rep=0', $a['id'])); }
        if ($que === 'album') { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('m') . " SET reportado=1 WHERE arbol_id=%d AND item_id=0 AND uso='album' AND revisado=0", $a['id'])); }
        if (in_array($que, array('foto', 'voz'), true)) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('m') . ' SET reportado=1 WHERE arbol_id=%d AND item_id=0 AND uso=%s AND revisado=0', $a['id'], $que)); }
        uoarbol_ev('reporte');
        uoarbol_json(array('ok' => true));
    }
    if ($op === 'regalo') {
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (!uoarbol_freno('regalo', 15, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Has dejado muchos regalos seguidos. Intenta en un rato.')); }
        $n = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo'", $a['id']));
        if ($n >= 300) { uoarbol_json(array('ok' => false, 'error' => 'Este árbol ya está lleno de regalos.')); }
        $de = uoarbol_txt($R('de'), 40); $msg = uoarbol_txt($R('mensaje'), 600);
        if (mb_strlen($msg) < 2) { uoarbol_json(array('ok' => false, 'error' => 'Escribe tu mensaje.')); }
        if (!uoarbol_limpio($msg . ' ' . $de, uoarbol_fiesta($a['ocasion']) || $a['ocasion'] === 'xv')) { uoarbol_json(array('ok' => false, 'error' => 'Tu mensaje tiene palabras no permitidas.')); }
        $ic = sanitize_key($R('icono', 'rojo')); if (!in_array($ic, array('rojo', 'verde', 'azul', 'dorado', 'morado', 'rosa'), true)) { $ic = 'rojo'; }
        $em = (string) $R('emoji'); if (!in_array($em, uoarbol_emojis(), true)) { $em = '🎁'; }
        $cj = (string) $R('caja'); if (!preg_match('~^(cu|al|pl|so)\.(ma|br|me|ho|lu|ra|es|co)\.(0[0-9]|1[0-5])\.[0-6]$~', $cj)) { $cj = ''; } /* v13: forma.papel.color.lazo */
        $rt = (int) $R('reto'); if (!uoarbol_fiesta($a['ocasion']) || $rt < 1 || $rt > 12) { $rt = 0; } /* v36: reto de la boda que le tocó al invitado */
        $wpdb->insert(uoarbol_t('i'), array('arbol_id' => $a['id'], 'tipo' => 'regalo', 'url' => '', 'url_af' => '', 'img' => '', 'de' => $de !== '' ? $de : 'Alguien especial', 'mensaje' => $msg, 'icono' => $ic, 'caja' => $cj, 'emoji' => $em, 'reto' => $rt, 'creado' => $ahora, 'ip' => uoarbol_ip()));
        $iid = (int) $wpdb->insert_id; $aviso = '';
        if ($iid) { uoarbol_ev('mensaje'); foreach (array('foto' => 'mfoto', 'voz' => 'mvoz') as $fk => $uso) { if (!empty($_FILES[$fk]['tmp_name'])) { $e = uoarbol_guarda_media($a['id'], $iid, $uso, $_FILES[$fk]); if ($e !== '') { $aviso = $e; } } }
            if (!empty($_FILES['video']['tmp_name'])) { $e = uoarbol_guarda_video($a, $iid, $_FILES['video']); if ($e !== '') { $aviso = $e; } } } /* v35 */
        uoarbol_json(array('ok' => (bool) $iid, 'aviso' => $aviso, 'albg' => $iid ? uoarbol_albg($a) : ''));
    }

    if ($op === 'apartar') {
        if (!$post) { uoarbol_json(array('ok' => false, 'error' => 'metodo'), 405); }
        if (!uoarbol_freno('apartar', 20, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Intenta en un rato.')); }
        $id = (int) $R('id'); $v = $R('quitar') ? 0 : 1;
        $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('i') . " SET apartado=%d WHERE id=%d AND arbol_id=%d AND tipo='deseo'", $v, $id, $a['id']));
        uoarbol_json(array('ok' => true));
    }

    if ($op === 'tema') {
        if (!$post || !$dueno) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        $cat = uoarbol_cat(); $ev = isset($cat[$a['ocasion']]) ? $cat[$a['ocasion']] : $cat['navidad']; $cambio = array();
        $t = sanitize_key($R('tema')); if ($t !== '' && in_array($t, $ev['d'], true)) { $cambio['tema'] = $t; }
        $mu = sanitize_key($R('musica')); if ($mu !== '' && ($mu === 'no' || in_array($mu, $ev['m'], true))) { $cambio['musica'] = $mu; }
        if (!$cambio) { uoarbol_json(array('ok' => false, 'error' => 'Opción no válida.')); }
        $wpdb->update(uoarbol_t('a'), $cambio, array('id' => $a['id']));
        uoarbol_json(array('ok' => true));
    }
    if ($op === 'pista') {
        /* una pista al día para el dueño, sin revelar ningún mensaje ni quién lo escribió */
        if (!$dueno) { uoarbol_json(array('ok' => false, 'error' => 'No permitido.')); }
        if ($abierto) { uoarbol_json(array('ok' => true, 'pista' => '¡Tu árbol ya se abrió! Lee tus mensajes.')); }
        uoarbol_ev('pista');
        $rs = $wpdb->get_results($wpdb->prepare('SELECT de, mensaje, icono, emoji, creado FROM ' . uoarbol_t('i') . " WHERE arbol_id=%d AND tipo='regalo' AND oculto=0 ORDER BY id", $a['id']), ARRAY_A);
        $n = count($rs);
        if (!$n) { uoarbol_json(array('ok' => true, 'pista' => 'Todavía no hay regalos bajo tu árbol. ¡Compártelo para que te escriban!')); }
        $hoy = current_time('Y-m-d'); $nh = 0; $largo = 0; $cols = array(); $ems = array(); $ini = array();
        foreach ($rs as $x) { if (strpos($x['creado'], $hoy) === 0) { $nh++; } $largo = max($largo, mb_strlen($x['mensaje'])); $cols[$x['icono']] = 1; $ems[$x['emoji']] = (isset($ems[$x['emoji']]) ? $ems[$x['emoji']] : 0) + 1; if ($x['de'] !== 'Alguien especial') { $ini[] = mb_strtoupper(mb_substr($x['de'], 0, 1)); } }
        arsort($ems); $top = key($ems);
        $p = array();
        if ($nh) { $p[] = 'Hoy te dejaron ' . $nh . ($nh === 1 ? ' regalo nuevo 🎁' : ' regalos nuevos 🎁'); }
        $p[] = 'El mensaje más largo de tu árbol tiene ' . $largo . ' letras ✍️';
        $p[] = 'La etiqueta que más eligieron para ti es ' . $top;
        $p[] = 'Tus regalos vienen envueltos en ' . count($cols) . (count($cols) === 1 ? ' color' : ' colores distintos') . ' 🎀';
        if ($ini) { $p[] = 'Alguien cuyo nombre empieza con «' . $ini[array_rand($ini)] . '» te dejó un mensaje 👀'; }
        $p[] = 'El primer regalo llegó el ' . wp_date('j \d\e F', strtotime($rs[0]['creado'])) . ' 🎄';
        $i = (int) floor(time() / DAY_IN_SECONDS) % count($p);
        uoarbol_json(array('ok' => true, 'pista' => $p[$i]));
    }

    if ($op === 'tarjeta') {
        /* el correo del dueño solo se entrega al pedirlo (no va en la página), con freno por IP */
        if ($a['correo'] === '') { uoarbol_json(array('ok' => false, 'error' => 'Este árbol no recibe tarjetas de regalo.')); }
        if (!uoarbol_freno('tarjeta', 20, HOUR_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Intenta en un rato.')); }
        uoarbol_json(array('ok' => true, 'correo' => $a['correo'], 'ir' => uoarbol_url('ir/tarjeta')));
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
        uoarbol_json(array('ok' => true, 'titulo' => uoarbol_corto($p['titulo']), 'precio' => $p['precio'], 'img' => $p['img'], 'tienda' => uoarbol_tienda_nombre($p['tienda'])));
    }

    if ($op === 'buscar') {
        if (!$dueno) { uoarbol_json(array('ok' => false, 'error' => 'Solo el dueño del árbol puede buscar deseos.')); }
        $q = uoarbol_txt($R('q'), 60);
        if (mb_strlen($q) < 2) { uoarbol_json(array('ok' => false, 'error' => 'Escribe qué buscas, por ejemplo: bocina, audífonos, lego.')); }
        if (!uoarbol_freno('buscar', 30, 10 * MINUTE_IN_SECONDS)) { uoarbol_json(array('ok' => false, 'error' => 'Espera un momento antes de buscar otra vez.')); }
        uoarbol_ev('buscar');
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
add_action('template_redirect', function () { /* v50: «Mis árboles» en el dominio principal (ahí vive el inicio de sesión) */
    $path = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
    if (!preg_match('~^/mis-arboles/?$~', $path)) { return; }
    $host = strtolower((string) (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '')); if ($host === uoarbol_sub_host()) { wp_redirect(home_url('/mis-arboles/'), 302); exit; }
    uoarbol_listo(); global $wp_query; if ($wp_query) { $wp_query->is_404 = false; } status_header(200); nocache_headers(); header('X-Robots-Tag: noindex, nofollow'); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN');
    echo uoarbol_mis_arboles(); exit;
}, 1);
function uoarbol_mis_arboles() {
    global $wpdb; $t = sanitize_text_field(isset($_GET['t']) ? wp_unslash($_GET['t']) : ''); $yo = home_url('/mis-arboles/') . ($t !== '' ? '?t=' . rawurlencode($t) : '');
    $css = 'body{margin:0;font-family:Nunito,system-ui,sans-serif;background:#f7f2e8;color:#1d2b24}.w{max-width:720px;margin:0 auto;padding:28px 18px 60px}h1{font-family:Fraunces,Georgia,serif;font-size:32px;margin:6px 0 4px}.sub{color:#5b6a62;margin:0 0 20px}.c{background:#fffdf8;border:1.5px solid #eadfcd;border-radius:18px;padding:18px;margin:0 0 14px}.b{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;box-sizing:border-box;padding:13px 16px;border-radius:999px;font-weight:800;font-size:16px;text-decoration:none;margin:8px 0;border:1.5px solid #e0d3bb;background:#fff;color:#1d2b24}.b.f{background:#1877f2;color:#fff;border-color:#1877f2}.b.o{background:linear-gradient(135deg,#f1c35b,#f7dd8f);border-color:#e9c46a}.b.p{background:#1f4d3a;color:#fff;border-color:#1f4d3a}.ar{display:flex;gap:14px;align-items:center}.ar .e{font-size:34px}.ar b{font-size:17px}.ar small{display:block;color:#6b7a72}.ar .x{flex:1}.top{display:flex;justify-content:space-between;align-items:center}.top a{color:#1f4d3a;font-weight:800;text-decoration:none}.ok{background:#eef7f0;border:1px solid #bfe0c9;border-radius:12px;padding:10px 12px;margin:0 0 14px}.n{font-size:13px;color:#6b7a72}';
    $h = '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Mis árboles · Mi Árbol de UltraOfertas</title><link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Nunito:wght@600;800&display=swap" rel="stylesheet"><style>' . $css . '</style></head><body><div class="w"><div class="top"><a href="https://' . esc_attr(uoarbol_sub_host()) . '/">🎄 Mi Árbol</a>';
    if (!is_user_logged_in()) {
        $lg = wp_login_url($yo);
        $h .= '</div><h1>Guarda tus árboles</h1><p class="sub">Crea tu cuenta gratis o entra para tener todos tus árboles juntos, con sus mensajes, fotos y recuerdos, desde cualquier celular. Así también puedes crear más árboles para tus otros eventos.</p><div class="c">'
            . '<a class="b" href="' . esc_url(add_query_arg(array('loginSocial' => 'google', 'redirect' => rawurlencode($yo)), $lg)) . '">🟢 Continuar con Google</a>'
            . '<a class="b f" href="' . esc_url(add_query_arg(array('loginSocial' => 'facebook', 'redirect' => rawurlencode($yo)), $lg)) . '">Continuar con Facebook</a>'
            . '<a class="b" href="' . esc_url($lg) . '">✉️ Entrar con mi correo y contraseña</a>'
            . '<a class="b o" href="' . esc_url(add_query_arg('redirect_to', rawurlencode($yo), wp_registration_url())) . '">✨ Crear cuenta con mi correo</a>'
            . '<p class="n">Es gratis. Usamos tu cuenta solo para guardar tus árboles y nunca publicamos nada en tus redes. <a href="' . esc_url(home_url('/privacidad/')) . '">Aviso de privacidad</a>.</p></div>'
            . ($t !== '' ? '<p class="n">💾 Al entrar, guardaremos en tu cuenta los árboles de tu celular.</p>' : '') . '</div></body></html>';
        return $h;
    }
    $uid = get_current_user_id(); $u = wp_get_current_user(); $nuevos = 0; $topados = 0;
    /* Cuenta personal: hasta 3 árboles creados por mes. Plan profesional (organizadores de eventos): sin tope. Se activa a mano con la meta uoarbol_pro=1; los administradores no tienen tope. */
    $pro = current_user_can('manage_options') || get_user_meta($uid, 'uoarbol_pro', true); $tope_mes = (int) get_option('uoarbol_tope_mes', 3);
    $ini = (new DateTime('first day of this month 00:00:00', uoarbol_tz()))->format('Y-m-d H:i:s');
    $ya_mes = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoarbol_t('a') . ' WHERE usuario=%d AND creado>=%s', $uid, $ini));
    if ($t !== '') { $lista = get_transient('uoarbol_lig_' . $t); delete_transient('uoarbol_lig_' . $t);
        if (is_array($lista)) { foreach ($lista as $cx => $kx) { $ax = uoarbol_get($cx); if (!$ax || !uoarbol_es_principal($ax, $kx)) { continue; } if (!empty($ax['usuario'])) { continue; }
            if (!$pro && $ax['creado'] >= $ini && $ya_mes >= $tope_mes) { $topados++; continue; }
            $wpdb->update(uoarbol_t('a'), array('usuario' => $uid, 'ucla' => uoarbol_cifra($kx)), array('id' => $ax['id'])); $nuevos++; if ($ax['creado'] >= $ini) { $ya_mes++; } } } }
    $rows = $wpdb->get_results($wpdb->prepare('SELECT a.id, a.codigo, a.nombre, a.ocasion, a.abre, a.tipo, a.ucla, (SELECT COUNT(*) FROM ' . uoarbol_t('i') . " i WHERE i.arbol_id=a.id AND i.tipo='regalo') AS n FROM " . uoarbol_t('a') . ' a WHERE a.usuario=%d ORDER BY a.creado DESC LIMIT 100', $uid), ARRAY_A);
    $cat = uoarbol_cat();
    $h .= '<a href="' . esc_url(wp_logout_url(home_url('/mis-arboles/'))) . '">Cerrar sesión</a></div><h1>Mis árboles</h1><p class="sub">Hola, ' . esc_html($u->display_name ? $u->display_name : $u->user_login) . '. Aquí están todos tus árboles.</p>';
    if ($nuevos) { $h .= '<div class="ok">✔ Guardamos ' . $nuevos . ($nuevos === 1 ? ' árbol' : ' árboles') . ' en tu cuenta.</div>'; }
    if ($topados || (!$pro && $ya_mes >= $tope_mes)) { $h .= '<div class="c" style="border-color:#e9c46a;background:#fff7e0"><b>🌟 ¿Organizas eventos?</b><p style="margin:6px 0 10px">Tu cuenta personal guarda hasta ' . $tope_mes . ' árboles nuevos por mes' . ($topados ? ' y ya llegaste a ese límite: ' . $topados . ($topados === 1 ? ' árbol no se guardó' : ' árboles no se guardaron') . ' en tu cuenta (siguen funcionando con su enlace de dueño)' : '') . '. Si eres wedding planner u organizas bodas, XV años, cumpleaños o cualquier fiesta, el <b>Plan Profesional</b> te deja crear todos los árboles que necesites.</p><a class="b p" href="' . esc_url((string) get_option('uoarbol_pro_contacto', home_url('/contacto/'))) . '">Quiero el Plan Profesional</a></div>'; }
    elseif (!$pro) { $h .= '<p class="n">Tu cuenta personal: ' . $ya_mes . ' de ' . $tope_mes . ' árboles nuevos este mes.</p>'; }
    else { $h .= '<p class="n">⭐ Plan Profesional: árboles sin límite.</p>'; }
    $h .= '<a class="b o" href="https://' . esc_attr(uoarbol_sub_host()) . '/">➕ Crear un árbol nuevo</a><p class="n" style="text-align:center;margin:0 0 16px">Después de crearlo, toca «Guardar en mi cuenta» para que aparezca aquí.</p>';
    if (!$rows) { $h .= '<div class="c">Todavía no tienes árboles guardados. Abre tu árbol con tu enlace de dueño y toca «Guardar en mi cuenta».</div>'; }
    foreach ($rows as $r) { $k = uoarbol_descifra($r['ucla']); $e = isset($cat[$r['ocasion']]['e']) ? $cat[$r['ocasion']]['e'] : '🎁'; $ab = new DateTime($r['abre'], uoarbol_tz());
        $h .= '<div class="c"><div class="ar"><span class="e">' . $e . '</span><div class="x"><b>' . esc_html($r['nombre']) . '</b><small>' . (int) $r['n'] . ' ' . ((int) $r['n'] === 1 ? 'mensaje' : 'mensajes') . ' · se abre el ' . esc_html(wp_date('j \d\e F \d\e Y', $ab->getTimestamp())) . '</small></div></div>'
            . ($k !== '' ? '<a class="b p" href="' . esc_url(uoarbol_url($r['codigo'] . '/')) . '#k=' . rawurlencode($k) . '">Abrir mi árbol</a>' : '<a class="b" href="' . esc_url(uoarbol_url($r['codigo'] . '/')) . '">Ver árbol</a>') . '</div>'; }
    return $h . '</div></body></html>';
}
add_action('template_redirect', function () {
    if (uoarbol_off()) { return; }
    $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    $host = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
    if ($host === uoarbol_sub_host()) {
        if (strpos($path, '/wp-') === 0) { return; }
        if (!preg_match('~^/(ir/\d+|ir/tarjeta|ir/patro|ir/l/[a-z0-9]{6}|[a-zA-Z0-9]{6}|intercambio|bodas|xv|baby-shower|bautizo|primera-comunion|revelacion|aniversario|i/[a-z0-9]{6})?/?$~', $path)) { wp_redirect('https://' . uoarbol_sub_host() . '/', 302); exit; }
        $path = '/arbol' . ($path === '/' ? '/' : $path);
    }
    if (!preg_match('~^/arbol(?:/(ir/(\d+)|ir/tarjeta|ir/patro|ir/l/[a-z0-9]{6}|[a-zA-Z0-9]{6}|intercambio|bodas|xv|baby-shower|bautizo|primera-comunion|revelacion|aniversario|i/([a-z0-9]{6})))?/?$~', $path, $m)) { return; }
    global $wpdb;
    $uoev = array('bautizo' => 'bautizo', 'primera-comunion' => 'comunion', 'revelacion' => 'revela', 'aniversario' => 'aniversario'); if (isset($m[1]) && isset($uoev[$m[1]])) { /* v53: landings de bautizo, primera comunión, revelación y aniversario */ $evk = $uoev[$m[1]];
        status_header(200); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin');
        $og = (string) get_option('uoarbol_og_' . $evk, get_option('uoarbol_og', ''));
        echo strtr(uoarbol_landing_ev($evk), array('%%URL%%' => esc_url('https://' . uoarbol_sub_host() . '/' . $m[1] . '/'), '%%CREAR%%' => esc_url('https://' . uoarbol_sub_host() . '/#ev=' . $evk), '%%INICIO%%' => esc_url('https://' . uoarbol_sub_host() . '/'), '%%HOME%%' => esc_url(home_url('/')), '%%OG%%' => $og !== '' ? '<meta property="og:image" content="' . esc_url($og) . '">' : ''));
        exit;
    }
    if (isset($m[1]) && $m[1] === 'baby-shower') { /* v52: landing de baby shower */
        status_header(200); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin');
        $og = (string) get_option('uoarbol_og_bs', get_option('uoarbol_og', ''));
        echo strtr(uoarbol_landing_bs(), array('%%URL%%' => esc_url('https://' . uoarbol_sub_host() . '/baby-shower/'), '%%CREAR%%' => esc_url('https://' . uoarbol_sub_host() . '/#ev=bshower'), '%%INICIO%%' => esc_url('https://' . uoarbol_sub_host() . '/'), '%%HOME%%' => esc_url(home_url('/')), '%%OG%%' => $og !== '' ? '<meta property="og:image" content="' . esc_url($og) . '">' : ''));
        exit;
    }
    if (isset($m[1]) && $m[1] === 'xv') { /* v40: landing de XV años */
        status_header(200); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin');
        $og = (string) get_option('uoarbol_og_xv', get_option('uoarbol_og', ''));
        echo strtr(uoarbol_landing_xv(), array('%%URL%%' => esc_url('https://' . uoarbol_sub_host() . '/xv/'), '%%CREAR%%' => esc_url('https://' . uoarbol_sub_host() . '/#ev=xv'), '%%INICIO%%' => esc_url('https://' . uoarbol_sub_host() . '/'), '%%HOME%%' => esc_url(home_url('/')), '%%OG%%' => $og !== '' ? '<meta property="og:image" content="' . esc_url($og) . '">' : ''));
        exit;
    }
    if (isset($m[1]) && $m[1] === 'bodas') { /* v35: landing de bodas para la campaña */
        status_header(200); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin');
        $og = (string) get_option('uoarbol_og_bodas', get_option('uoarbol_og', ''));
        echo strtr(uoarbol_landing_bodas(), array('%%URL%%' => esc_url('https://' . uoarbol_sub_host() . '/bodas/'), '%%CREAR%%' => esc_url('https://' . uoarbol_sub_host() . '/#ev=boda'), '%%INICIO%%' => esc_url('https://' . uoarbol_sub_host() . '/'), '%%HOME%%' => esc_url(home_url('/')), '%%OG%%' => $og !== '' ? '<meta property="og:image" content="' . esc_url($og) . '">' : ''));
        exit;
    }
    if (isset($m[1]) && strpos($m[1], 'ir/l/') === 0) { /* v43: lista de Amazon del dueño, con nuestro enlace de afiliado */
        uoarbol_listo(); $al = uoarbol_get(substr($m[1], 5)); $ex = $al ? json_decode((string) $al['estilo'], true) : null; nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        if (!is_array($ex) || empty($ex['al']) || uoarbol_lista_ok($ex['al']) === false) { wp_safe_redirect(uoarbol_url('')); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { uoarbol_ev('lista_c'); }
        wp_redirect(uoarbol_afiliado($ex['al']), 302); exit;
    }
    if (isset($m[1]) && $m[1] === 'ir/patro') {
        $pp = uoarbol_patro(); nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        if (!$pp) { wp_safe_redirect(uoarbol_url('')); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { uoarbol_ev('patro_c'); }
        wp_redirect($pp['url'], 302); exit;
    }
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
        if (!$it || !$it['url_af']) { wp_safe_redirect(uoarbol_url('')); exit; }
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram~i', $ua)) { $wpdb->query($wpdb->prepare('UPDATE ' . uoarbol_t('i') . ' SET clics=clics+1 WHERE id=%d', $it['id'])); uoarbol_ev('clic'); }
        nocache_headers(); header('X-Robots-Tag: noindex, nofollow');
        wp_redirect($it['url_af'], 302); exit;
    }
    $modo = 'arbol'; $grupo = '';
    if (isset($m[1]) && $m[1] === 'intercambio') { $modo = 'intercambio'; $m[1] = ''; }
    if (!empty($m[3])) { $modo = 'grupo'; $grupo = $m[3]; $m[1] = ''; }
    $codigo = (isset($m[1]) && $m[1] !== '') ? $m[1] : '';
    if ($codigo !== '' && $codigo !== strtolower($codigo)) { wp_redirect(uoarbol_url(strtolower($codigo) . '/'), 301); exit; }
    $titulo = 'Crea tu árbol de regalos y deseos | UltraOfertas';
    $desc = 'Crea gratis tu árbol, pon tu lista de deseos y compártelo: tus amigos te dejan mensajes secretos que se abren en tu cumpleaños, tu boda, Reyes, Navidad o la fecha que elijas.';
    if ($codigo !== '') {
        uoarbol_listo();
        $a = uoarbol_get($codigo);
        if ($a && !empty($a['privado'])) { $titulo = 'Árbol privado 🔒 | UltraOfertas'; $desc = 'Este árbol es privado: solo entra quien tiene la contraseña.'; }
        elseif ($a && isset($a['tipo']) && $a['tipo'] === 'recuerdo') { $titulo = 'En memoria de ' . $a['nombre'] . ' 🕯️'; $desc = 'Deja un mensaje de cariño en memoria de ' . $a['nombre'] . '.'; }
        elseif ($a) { $cat = uoarbol_cat(); $titulo = ($a['ocasion'] === 'navidad' && !preg_match('~^nv-~', (string) $a['tema']) ? 'El árbol de ' . $a['nombre'] : 'Mensajes secretos para ' . $a['nombre']) . ' ' . (isset($cat[$a['ocasion']]) ? $cat[$a['ocasion']]['e'] : '🎁'); $desc = 'Déjale un regalo con mensaje a ' . $a['nombre'] . ' o regálale algo de su lista de deseos. Se abre el ' . wp_date('j \d\e F', (new DateTime($a['abre'], uoarbol_tz()))->getTimestamp()) . '.'; }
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
    header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin'); header("Content-Security-Policy: frame-ancestors 'self'; object-src 'none'; base-uri 'self'"); header('Permissions-Policy: geolocation=(), camera=(self), microphone=(self)'); /* v32 */
    if ($codigo !== '' || $modo === 'grupo') { header('X-Robots-Tag: noindex, nofollow'); }
    echo uoarbol_pagina($codigo, $titulo, $desc, $modo, $grupo);
    exit;
}, 0);

function uoarbol_pagina($codigo, $titulo, $desc, $modo = 'arbol', $grupo = '') {
    $cfg = array('ajax' => '/wp-admin/admin-ajax.php', 'codigo' => $codigo, 'modo' => $modo, 'grupo' => $grupo, 'home' => home_url('/'), 'base' => uoarbol_url(''), 'pp' => uoarbol_pp_ok() ? uoarbol_pp_cliente() : '', 'mus' => (object) array_filter((array) get_option('uoarbol_musica', array())),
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
        '%%HOME%%' => esc_url(home_url('/')), '%%BASE%%' => esc_url(uoarbol_url('')),
    ));
}

function uoarbol_landing_bodas() {
    return <<<'HTML'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para tu boda: el libro de firmas que sí van a leer · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado les deja un mensaje con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum. Gratis, sin descargar nada.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para tu boda · el libro de firmas que sí van a leer">
<meta property="og:description" content="Un QR en las mesas y cada invitado les deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#2b1d14">
<style>
:root{--marfil:#fbf6ee;--papel:#fffdf8;--oro:#c9a14a;--oro2:#a9822f;--tinta:#2b1d14;--gris:#6f6257;--rosa:#e9c9c1;--verde:#2f5d4e}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(43,29,20,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e2c06c,#c9a14a);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f4ddd5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe4cf 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#2b1d14,#3d2a1d);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e2c06c}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· Bodas</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">💍 Gratis para su boda</span>
  <h1>El libro de firmas que <em>sí van a leer</em></h1>
  <p class="lead">Pongan un QR en las mesas y cada invitado les deja un mensaje de cariño con una foto de la fiesta, su voz o un video corto. Todo queda guardado en el árbol de su boda, listo para leerlo juntos.</p>
  <a class="btn btn-oro" href="%%CREAR%%">💍 Crear el árbol de nuestra boda</a>
  <span class="gratis">Gratis · En 1 minuto · Sus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">EL ÁRBOL DE</div><div class="t2">Mariana</div><div class="t3">&amp; Sergio</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>Qué bonita ceremonia, les deseo toda la felicidad del mundo…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Les dejé un video bailando, ¡no lo borren! 😂</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Ustedes lo crean, sus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Creen su árbol</h3><p>Pongan sus nombres, la fecha y, si quieren, la iglesia, el salón y los padrinos. Elijan diseño y música.</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Impriman su QR</h3><p>Les damos una tarjeta con QR de diseño elegante para las mesas, y su enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Sus invitados escriben</h3><p>Escanean con la cámara del celular y les dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Ustedes lo abren</h3><p>Los mensajes son secretos hasta el día que ustedes elijan. Ese día los leen, los ven y los escuchan juntos.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después de la boda.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto de la fiesta junto a su mensaje: la boda vista por todos.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de sus invitados: brindis, bailes y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para la abuela que prefiere hablar que escribir: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manden invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Su lista de deseos, para que sus invitados sepan qué regalarles y nadie lo repita.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Su álbum</h3><p>Suban hasta 10 fotos suyas para que sus invitados las vean en un carrusel con marco de boda.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de la boda</h3><p>Hora, código de vestimenta, ubicación en Google Maps y un mensaje para sus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Para los dos</h3><p>Inviten a su pareja (o a quien ustedes quieran) como co-dueño para ver y administrar todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Pastel, arco de flores, anillos o palomas, con marcha nupcial u otra melodía.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día de la boda</h2>
  <ul class="lista">
   <li><i>🪑</i>Pongan la tarjeta con el QR en cada mesa o junto al pastel.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo envuelto bajo el árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ustedes.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>NUESTRA BODA</small><p>Mariana &amp; Sergio</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjanos un recuerdo</p><small>Escanea con tu cámara y escríbenos un mensaje</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Sus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de su familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Pónganle contraseña y solo entra quien ustedes elijan.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo ustedes los leen, y hasta el día que eligieron.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para bodas</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>👑 XV años</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear su árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que ustedes les manden.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo ustedes y quien ustedes inviten como co-dueño. Los mensajes quedan envueltos hasta el día que eligieron.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si mi boda ya pasó?</summary><p>Sí. Pueden crearlo para su aniversario o para juntar los mensajes y fotos de quienes estuvieron ese día.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de su árbol encuentran el botón «Descargar nuestro recuerdo» con las opciones para llevárselo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado les deje un recuerdo</h2>
 <p>Créenlo hoy en 1 minuto y tengan listo su QR para el gran día.</p>
 <a class="btn btn-oro" href="%%CREAR%%">💍 Crear el árbol de nuestra boda gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTML;
}

function uoarbol_landing_xv() {
    return <<<'HTML'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para tus XV años: el recuerdo de tu fiesta · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum para tus XV. Gratis.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para tus XV años · el recuerdo de tu fiesta">
<meta property="og:description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#2b1d14">
<style>
:root{--marfil:#fbf6ee;--papel:#fffdf8;--oro:#b07cc6;--oro2:#8e4fa8;--tinta:#2b1d14;--gris:#6f6257;--rosa:#e9c9c1;--verde:#5b2b6e}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(43,29,20,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e3b5ef,#b07cc6);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f1d9f5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe1f7 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#3b1f4f,#5b2b6e);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e3b5ef}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· XV años</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">👑 Gratis para tus XV años</span>
  <h1>Tus XV años, <em>en un recuerdo para siempre</em></h1>
  <p class="lead">Pon un QR en las mesas y cada invitado te deja un mensaje de cariño con una foto de la fiesta, su voz o un video corto. Todo queda guardado en el árbol de tus XV, listo para leerlo cuando termine la noche.</p>
  <a class="btn btn-oro" href="%%CREAR%%">👑 Crear el árbol de mis XV</a>
  <span class="gratis">Gratis · En 1 minuto · Tus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">LOS XV AÑOS DE</div><div class="t2">Valeria</div><div class="t3">👑</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>¡Qué bonito vals! Te quiero muchísimo, princesa…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Te dejé un video de la sorpresa, ¡no lo borres! 😂</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Tú lo creas, tus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Crea tu árbol</h3><p>Pon tu nombre, la fecha y, si quieres, la misa, el salón, los padrinos y tu chambelán. Elige diseño y música (¡hay vals!).</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Imprime tu QR</h3><p>Te damos una tarjeta con QR de diseño elegante para las mesas, y tu enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Tus invitados escriben</h3><p>Escanean con la cámara del celular y te dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Tú lo abres</h3><p>Los mensajes son secretos hasta que termine tu fiesta. Ese día los lees, los ves y los escuchas con tu familia.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después de tu fiesta.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto de la fiesta junto a su mensaje: tu fiesta vista por todos.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de tus invitados: el vals, la sorpresa y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para la abuela que prefiere hablar que escribir: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manda invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Tu lista de deseos, para que tus invitados sepan qué regalarte y nadie lo repita.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Tu álbum</h3><p>Sube hasta 10 fotos tuyas para que tus invitados las vean en un carrusel con marco de XV años.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de tu fiesta</h3><p>Misa, salón, hora, código de vestimenta, ubicación en Google Maps y un mensaje para tus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Con tu familia</h3><p>Invita a tu mamá o a tu papá como co-dueños para ayudarte a ver y administrar todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Tiara, vestido de gala, pastel o mariposas, con El Danubio azul, Las mañanitas u otra melodía.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día de tu fiesta</h2>
  <ul class="lista">
   <li><i>🪑</i>Pon la tarjeta con el QR en cada mesa o junto al pastel.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo bajo tu árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ti.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>MIS XV AÑOS</small><p>Valeria</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjame un recuerdo</p><small>Escanea con tu cámara y escríbeme un mensaje</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Tus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de tu familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Ponle contraseña y solo entra quien tú elijas.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo tú los lees, y hasta el día que elijas.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para XV años</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>💍 Bodas</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear tu árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que tú les mandes.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo tú y quien invites como co-dueño (por ejemplo tu mamá). Los mensajes quedan envueltos hasta el día que elijas.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si mi fiesta ya pasó?</summary><p>Sí. Puedes crearlo para juntar los mensajes y fotos de quienes estuvieron esa noche.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de tu árbol encuentras el botón «Descargar mi recuerdo» con las opciones para llevártelo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado te deje un recuerdo</h2>
 <p>Créalo hoy en 1 minuto y ten listo tu QR para tu gran noche.</p>
 <a class="btn btn-oro" href="%%CREAR%%">👑 Crear el árbol de mis XV gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTML;
}

function uoarbol_landing_bs() {
    return <<<'HTML'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para tu baby shower: mensajes para tu bebé · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado le deja a tu bebé un mensaje con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum. Gratis.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para tu baby shower · mensajes para tu bebé">
<meta property="og:description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#24435c">
<style>
:root{--marfil:#f3f8fc;--papel:#fffdf8;--oro:#f0a7c1;--oro2:#3f7fae;--tinta:#24435c;--gris:#5f6f7c;--rosa:#ffe3ec;--verde:#2f8f6b}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(36,67,92,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e3b5ef,#b07cc6);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f1d9f5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe1f7 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#3b1f4f,#5b2b6e);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e3b5ef}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· Baby shower</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">🍼 Gratis para tu baby shower</span>
  <h1>Tu baby shower, <em>en mensajes para tu bebé</em></h1>
  <p class="lead">Pon un QR en las mesas y cada invitado le deja a tu bebé un mensaje de cariño con una foto del baby shower, su voz o un video corto. Todo queda guardado en su árbol, para leerlo juntos ahora y cuando crezca.</p>
  <a class="btn btn-oro" href="%%CREAR%%">🍼 Crear el árbol de mi baby shower</a>
  <span class="gratis">Gratis · En 1 minuto · Tus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">EL BABY SHOWER DE</div><div class="t2">Mari y Sergio</div><div class="t3">🍼</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>Bebé, te estamos esperando con muchísimo amor…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Te dejé un video del juego de los pañales 😂</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Tú lo creas, tus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Crea tu árbol</h3><p>Pon sus nombres, la fecha y, si quieres, el lugar, la hora y si es niño, niña o sorpresa. Elige diseño y canción de cuna.</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Imprime tu QR</h3><p>Te damos una tarjeta con QR de diseño elegante para las mesas, y tu enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Tus invitados escriben</h3><p>Escanean con la cámara del celular y te dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Tú lo abres</h3><p>Los mensajes son secretos hasta el día que elijas. Los lees con tu pareja y los guardas para tu bebé.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después de tu baby shower.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto del baby shower junto a su mensaje.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de tus invitados: los juegos, la revelación y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para la abuela que prefiere hablarle al bebé: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manda invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Tu lista de lo que necesita el bebé, para que nadie repita los regalos. Con ideas de pañales, carriolas y más.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Tu álbum</h3><p>Sube hasta 10 fotos del embarazo o del ultrasonido para verlas en un carrusel con marcos de bebé.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de tu fiesta</h3><p>Lugar, hora, si es niño, niña o sorpresa, ubicación en Google Maps y un mensaje para tus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Con tu familia</h3><p>Invita a tu pareja, tu mamá o quien organiza como co-dueños para ayudarte con todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Móvil de nubes, osita con globos, biberón o tendedero de ropita, con canciones de cuna.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día del baby shower</h2>
  <ul class="lista">
   <li><i>🪑</i>Pon la tarjeta con el QR en cada mesa o junto a la mesa de regalos.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo bajo tu árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ustedes.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>NUESTRO BABY SHOWER</small><p>Mari y Sergio</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjale un mensaje al bebé</p><small>Escanea con tu cámara y escríbele</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Tus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de tu familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Ponle contraseña y solo entra quien tú elijas.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo tú los lees, y hasta el día que elijas.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para baby shower</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>💍 Bodas</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear tu árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que tú les mandes.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo tú y quien invites como co-dueño (por ejemplo tu pareja). Los mensajes quedan envueltos hasta el día que elijas.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si el baby shower ya pasó?</summary><p>Sí. Puedes crearlo para juntar los mensajes y fotos de quienes estuvieron.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de tu árbol encuentras el botón «Descargar mi recuerdo» con las opciones para llevártelo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado te deje un recuerdo</h2>
 <p>Créalo hoy en 1 minuto y ten listo tu QR para el baby shower.</p>
 <a class="btn btn-oro" href="%%CREAR%%">🍼 Crear el árbol de mi baby shower gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTML;
}

/* v53: landings de bautizo, primera comunión, revelación de género y aniversario */
function uoarbol_landing_ev($k) {
    if ($k === 'bautizo') {
        return <<<'HTMLBAUTIZO'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para el bautizo: bendiciones para tu bebé · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado le deja a tu bebé una bendición con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum. Gratis.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para el bautizo · bendiciones para tu bebé">
<meta property="og:description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#2c3e63">
<style>
:root{--marfil:#f3f8fc;--papel:#fffdf8;--oro:#e8c86a;--oro2:#4d77a8;--tinta:#2c3e63;--gris:#5f6f7c;--rosa:#ffe3ec;--verde:#2f8f6b}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(36,67,92,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e3b5ef,#b07cc6);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f1d9f5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe1f7 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#3b1f4f,#5b2b6e);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e3b5ef}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· Bautizo</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">🕊️ Gratis para el bautizo</span>
  <h1>Su bautizo, <em>en bendiciones para siempre</em></h1>
  <p class="lead">Pon un QR en las mesas y cada invitado le deja a tu bebé una bendición con una foto de la fiesta, su voz o un video corto. Todo queda guardado en su árbol, para leerlo juntos ahora y cuando crezca.</p>
  <a class="btn btn-oro" href="%%CREAR%%">🕊️ Crear el árbol del bautizo</a>
  <span class="gratis">Gratis · En 1 minuto · Tus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">EL BAUTIZO DE</div><div class="t2">Mateo</div><div class="t3">🕊️</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>Que Dios te bendiga siempre, mi niño…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Te dejé un video de la fiesta, ¡qué bonito todo! 💙</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Tú lo creas, tus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Crea tu árbol</h3><p>Pon el nombre del bebé, la fecha y, si quieres, la iglesia, la fiesta y los padrinos. Elige diseño y música.</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Imprime tu QR</h3><p>Te damos una tarjeta con QR de diseño elegante para las mesas, y tu enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Tus invitados escriben</h3><p>Escanean con la cámara del celular y te dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Tú lo abres</h3><p>Los mensajes son secretos hasta el día que elijas. Los lees con tu pareja y los guardas para tu bebé.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después del bautizo.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto de la fiesta junto a su mensaje.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de tus invitados: la ceremonia, los padrinos y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para la abuela que prefiere hablarle al bebé: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manda invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Tu lista de lo que necesita el bebé, para que nadie repita los regalos. Con ideas de pañales, carriolas y más.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Tu álbum</h3><p>Sube hasta 10 fotos del bebé para verlas en un carrusel con marcos de bebé.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de tu fiesta</h3><p>Iglesia, fiesta, hora, padrinos, ubicación en Google Maps y un mensaje para tus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Con tu familia</h3><p>Invita a tu pareja o a los padrinos como co-dueños para ayudarte con todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Palomas, concha bautismal, vela o angelito, con música tranquila.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día del bautizo</h2>
  <ul class="lista">
   <li><i>🪑</i>Pon la tarjeta con el QR en cada mesa o junto a la mesa de regalos.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo bajo tu árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ustedes.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>MI BAUTIZO</small><p>Mateo</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjale una bendición</p><small>Escanea con tu cámara y escríbele</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Tus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de tu familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Ponle contraseña y solo entra quien tú elijas.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo tú los lees, y hasta el día que elijas.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para bautizos</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>💍 Bodas</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear tu árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que tú les mandes.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo tú y quien invites como co-dueño (por ejemplo tu pareja). Los mensajes quedan envueltos hasta el día que elijas.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si el bautizo ya pasó?</summary><p>Sí. Puedes crearlo para juntar los mensajes y fotos de quienes estuvieron.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de tu árbol encuentras el botón «Descargar mi recuerdo» con las opciones para llevártelo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado te deje un recuerdo</h2>
 <p>Créalo hoy en 1 minuto y ten listo tu QR para el bautizo.</p>
 <a class="btn btn-oro" href="%%CREAR%%">🕊️ Crear el árbol del bautizo gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTMLBAUTIZO;
    }
    if ($k === 'comunion') {
        return <<<'HTMLCOMUNION'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para la primera comunión: un recuerdo para siempre · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado le deja un mensaje con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum. Gratis.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para la primera comunión · un recuerdo para siempre">
<meta property="og:description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#3a2e1a">
<style>
:root{--marfil:#f3f8fc;--papel:#fffdf8;--oro:#e8c86a;--oro2:#a8812a;--tinta:#3a2e1a;--gris:#5f6f7c;--rosa:#ffe3ec;--verde:#2f8f6b}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(36,67,92,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e3b5ef,#b07cc6);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f1d9f5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe1f7 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#3b1f4f,#5b2b6e);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e3b5ef}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· Primera comunión</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">⛪ Gratis para la primera comunión</span>
  <h1>Su primera comunión, <em>en un recuerdo para siempre</em></h1>
  <p class="lead">Pon un QR en las mesas y cada invitado le deja un mensaje de cariño con una foto de la fiesta, su voz o un video corto. Todo queda guardado en su árbol, para leerlo juntos ahora y cuando crezca.</p>
  <a class="btn btn-oro" href="%%CREAR%%">⛪ Crear el árbol de la primera comunión</a>
  <span class="gratis">Gratis · En 1 minuto · Tus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">LA PRIMERA COMUNIÓN DE</div><div class="t2">Sofía</div><div class="t3">⛪</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>Qué orgullo verte hoy, mi niña. Te quiero mucho…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Te dejé un video de la fiesta 🎉</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Tú lo creas, tus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Crea tu árbol</h3><p>Pon su nombre, la fecha y, si quieres, la iglesia, la fiesta y los padrinos. Elige diseño y música.</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Imprime tu QR</h3><p>Te damos una tarjeta con QR de diseño elegante para las mesas, y tu enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Tus invitados escriben</h3><p>Escanean con la cámara del celular y te dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Tú lo abres</h3><p>Los mensajes son secretos hasta el día que elijas. Los lees con tu pareja y los guardas para tu bebé.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después de la primera comunión.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto de la fiesta junto a su mensaje.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de tus invitados: la misa, la fiesta y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para la abuela que prefiere hablarle al bebé: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manda invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Tu lista de lo que necesita el bebé, para que nadie repita los regalos. Con ideas de pañales, carriolas y más.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Tu álbum</h3><p>Sube hasta 10 fotos para verlas en un carrusel con marcos de bebé.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de tu fiesta</h3><p>Iglesia, fiesta, hora, padrinos, ubicación en Google Maps y un mensaje para tus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Con tu familia</h3><p>Invita a tu pareja o a los padrinos como co-dueños para ayudarte con todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Cáliz, espigas, paloma o rosas blancas, con música tranquila.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día de la primera comunión</h2>
  <ul class="lista">
   <li><i>🪑</i>Pon la tarjeta con el QR en cada mesa o junto a la mesa de regalos.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo bajo tu árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ustedes.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>MI PRIMERA COMUNIÓN</small><p>Sofía</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjale un mensaje</p><small>Escanea con tu cámara y escríbele</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Tus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de tu familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Ponle contraseña y solo entra quien tú elijas.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo tú los lees, y hasta el día que elijas.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para primeras comuniones</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>💍 Bodas</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear tu árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que tú les mandes.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo tú y quien invites como co-dueño (por ejemplo tu pareja). Los mensajes quedan envueltos hasta el día que elijas.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si la primera comunión ya pasó?</summary><p>Sí. Puedes crearlo para juntar los mensajes y fotos de quienes estuvieron.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de tu árbol encuentras el botón «Descargar mi recuerdo» con las opciones para llevártelo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado te deje un recuerdo</h2>
 <p>Créalo hoy en 1 minuto y ten listo tu QR para la primera comunión.</p>
 <a class="btn btn-oro" href="%%CREAR%%">⛪ Crear el árbol de la primera comunión gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTMLCOMUNION;
    }
    if ($k === 'revela') {
        return <<<'HTMLREVELA'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para tu revelación de género: ¿niño o niña? · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado le deja a tu bebé un mensaje con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum. Gratis.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para tu revelación de género · ¿niño o niña?">
<meta property="og:description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#24435c">
<style>
:root{--marfil:#f3f8fc;--papel:#fffdf8;--oro:#f0a7c1;--oro2:#3f7fae;--tinta:#24435c;--gris:#5f6f7c;--rosa:#ffe3ec;--verde:#2f8f6b}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(36,67,92,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e3b5ef,#b07cc6);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f1d9f5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe1f7 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#3b1f4f,#5b2b6e);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e3b5ef}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· Revelación</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">🎈 Gratis para tu revelación de género</span>
  <h1>¿Niño o niña? <em>Que todos dejen su apuesta</em></h1>
  <p class="lead">Pon un QR en las mesas: cada invitado dice si cree que es niño o niña y le deja al bebé un mensaje con foto, voz o un video del gran momento. Todo queda guardado en su árbol, para leerlo juntos ahora y cuando crezca.</p>
  <a class="btn btn-oro" href="%%CREAR%%">🎈 Crear el árbol de mi revelación</a>
  <span class="gratis">Gratis · En 1 minuto · Tus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">¿NIÑO O NIÑA? DE</div><div class="t2">Mari y Sergio</div><div class="t3">🎈</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>¡Yo digo que es niña! 💗 Te esperamos con mucho amor…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Te dejé el video del globo, ¡qué emoción! 💙</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Tú lo creas, tus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Crea tu árbol</h3><p>Pon sus nombres, la fecha y, si quieres, el lugar, la hora y quién organiza. Elige diseño y canción de cuna.</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Imprime tu QR</h3><p>Te damos una tarjeta con QR de diseño elegante para las mesas, y tu enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Tus invitados escriben</h3><p>Escanean con la cámara del celular y te dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Tú lo abres</h3><p>Los mensajes son secretos hasta el día que elijas. Los lees con tu pareja y los guardas para tu bebé.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después de la revelación.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto de la fiesta junto a su mensaje.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de tus invitados: el momento de la sorpresa y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para la abuela que prefiere hablarle al bebé: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manda invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Tu lista de lo que necesita el bebé, para que nadie repita los regalos. Con ideas de pañales, carriolas y más.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Tu álbum</h3><p>Sube hasta 10 fotos del embarazo o del ultrasonido para verlas en un carrusel con marcos de bebé.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de tu fiesta</h3><p>Lugar, hora, ubicación en Google Maps y un mensaje para tus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Con tu familia</h3><p>Invita a tu pareja, tu mamá o quien organiza como co-dueños para ayudarte con todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Globo sorpresa, pizarrón de votos, confeti o huellitas, con música alegre.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día de la revelación</h2>
  <ul class="lista">
   <li><i>🪑</i>Pon la tarjeta con el QR en cada mesa o junto a la mesa de regalos.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo bajo tu árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ustedes.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>¿NIÑO O NIÑA?</small><p>Mari y Sergio</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjale un mensaje al bebé</p><small>Escanea con tu cámara y escríbele</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Tus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de tu familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Ponle contraseña y solo entra quien tú elijas.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo tú los lees, y hasta el día que elijas.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para revelaciones</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>💍 Bodas</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear tu árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que tú les mandes.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo tú y quien invites como co-dueño (por ejemplo tu pareja). Los mensajes quedan envueltos hasta el día que elijas.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si la revelación ya pasó?</summary><p>Sí. Puedes crearlo para juntar los mensajes y fotos de quienes estuvieron.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de tu árbol encuentras el botón «Descargar mi recuerdo» con las opciones para llevártelo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado te deje un recuerdo</h2>
 <p>Créalo hoy en 1 minuto y ten listo tu QR para la revelación.</p>
 <a class="btn btn-oro" href="%%CREAR%%">🎈 Crear el árbol de mi revelación gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTMLREVELA;
    }
    if ($k === 'aniversario') {
        return <<<'HTMLANIVERSARIO'
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Mi Árbol para su aniversario: mensajes de quienes los quieren · Gratis</title>
<meta name="description" content="Un QR en las mesas y cada invitado les deja un mensaje con foto, voz o video. Invitaciones con confirmación, mesa de regalos y álbum. Gratis.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="%%URL%%">
<meta property="og:type" content="website">
<meta property="og:title" content="Mi Árbol para su aniversario · mensajes para la pareja">
<meta property="og:description" content="Un QR en las mesas y cada invitado te deja un mensaje con foto, voz o video. Gratis.">
<meta property="og:url" content="%%URL%%">
%%OG%%
<meta name="theme-color" content="#4a1426">
<style>
:root{--marfil:#f3f8fc;--papel:#fffdf8;--oro:#f3c2cf;--oro2:#b0405f;--tinta:#4a1426;--gris:#5f6f7c;--rosa:#ffe3ec;--verde:#2f8f6b}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--tinta);background:var(--marfil);line-height:1.55;font-size:17px}
h1,h2,h3{font-family:Georgia,"Times New Roman",serif;font-weight:700;line-height:1.15;margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1040px;margin:0 auto;padding:0 20px}
.top{position:sticky;top:0;z-index:5;background:rgba(36,67,92,.96);color:#fff}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:56px}
.top b{font-size:17px;letter-spacing:.2px}.top b span{color:var(--oro)}
.btn{display:inline-block;text-decoration:none;font-weight:800;border-radius:999px;padding:14px 24px;font-size:17px;border:0;cursor:pointer;text-align:center}
.btn-oro{background:linear-gradient(180deg,#e3b5ef,#b07cc6);color:#2b1d14;box-shadow:0 8px 22px rgba(169,130,47,.35)}
.btn-mini{padding:8px 16px;font-size:14px}
.btn-claro{background:#fff;color:var(--tinta);border:2px solid #e6dccd}
.hero{background:radial-gradient(1200px 500px at 80% -10%,#f1d9f5 0,transparent 60%),radial-gradient(900px 500px at -10% 110%,#efe1f7 0,transparent 60%),var(--marfil);padding:46px 0 40px}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
.kicker{display:inline-block;background:#fff;border:1px solid #ecdcc0;color:var(--oro2);font-weight:800;font-size:13.5px;letter-spacing:.6px;text-transform:uppercase;border-radius:999px;padding:6px 14px;margin-bottom:14px}
.hero h1{font-size:46px}.hero h1 em{color:var(--oro2);font-style:italic}
.hero p.lead{font-size:19px;color:#4b3d33;margin:0 0 22px}
.gratis{display:block;margin-top:12px;color:var(--gris);font-size:14.5px}
.tel{justify-self:center;width:290px;background:#1d140e;border-radius:38px;padding:12px;box-shadow:0 30px 60px rgba(43,29,20,.28)}
.tel-in{background:linear-gradient(180deg,#fff9f0,#f6ebdb);border-radius:28px;padding:22px 16px;text-align:center;min-height:520px}
.tel-in .t1{font-size:12px;letter-spacing:2px;color:var(--oro2);font-weight:800}
.tel-in .t2{font-family:Georgia,serif;font-size:24px;margin:6px 0 2px}.tel-in .t3{font-family:Georgia,serif;font-style:italic;color:var(--oro2);font-size:22px}
.arbolito{font-size:88px;line-height:1;margin:14px 0 6px}
.cajitas{font-size:28px;letter-spacing:4px}
.msj{background:#fff;border:1px solid #eadfcd;border-radius:16px;padding:10px 12px;text-align:left;font-size:13.5px;margin-top:12px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
.msj b{display:block;font-size:12.5px;color:var(--oro2)}
.secc{padding:56px 0}.secc.blanca{background:var(--papel)}
.secc h2{font-size:34px;text-align:center}.sub{text-align:center;color:var(--gris);max-width:640px;margin:0 auto 30px}
.pasos{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:p}
.paso{background:#fff;border:1px solid #ecdfcc;border-radius:20px;padding:22px 18px;position:relative}
.paso .n{position:absolute;top:-14px;left:18px;background:var(--tinta);color:#fff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
.paso .ic{font-size:36px;margin:6px 0 8px}.paso h3{font-size:19px}.paso p{margin:0;color:#4b3d33;font-size:15.5px}
.inc{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.it{background:#fff;border-radius:18px;padding:18px;border:1px solid #efe5d6}
.it .ic{font-size:28px}.it h3{font-size:18px;margin:6px 0 4px}.it p{margin:0;font-size:15px;color:#4b3d33}
.dia{display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center}
.lista{list-style:none;padding:0;margin:0}.lista li{padding:10px 0 10px 34px;position:relative;border-bottom:1px dashed #e7dccb}
.lista li i{position:absolute;left:0;top:9px;font-style:normal}
.qr{background:#fffdf8;border:6px double var(--oro);border-radius:18px;padding:26px;text-align:center;max-width:340px;margin:0 auto;box-shadow:0 18px 40px rgba(0,0,0,.08)}
.qr .cuad{width:160px;height:160px;margin:14px auto;position:relative}.qr .cuad img{width:100%;height:100%;image-rendering:pixelated}
.qr .cuad b{position:absolute;inset:58px;box-shadow:0 0 0 4px #fff;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px}
.qr p{margin:0;font-family:Georgia,serif;font-size:18px}.qr small{color:var(--gris)}
.seg{background:var(--verde);color:#fff}.seg h2{color:#fff}.seg .sub{color:#d9e7e1}
.seg .inc .it{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16)}.seg .it p{color:#e3eee9}
.otros{text-align:center}
.chips{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:18px 0 26px}
.chips span{background:#fff;border:1px solid #ecdfcc;border-radius:999px;padding:9px 16px;font-weight:700;font-size:15.5px}
.faq details{background:#fff;border:1px solid #ecdfcc;border-radius:16px;padding:16px 18px;margin-bottom:10px}
.faq summary{font-weight:800;cursor:pointer}.faq p{margin:10px 0 0;color:#4b3d33}
.final{background:linear-gradient(180deg,#3b1f4f,#5b2b6e);color:#fff;text-align:center;padding:56px 0}
.final h2{color:#fff;font-size:34px}.final p{color:#e8dccd}
.pie{background:#1d140e;color:#bfae9c;font-size:13.5px;text-align:center;padding:22px 0}
.pie a{color:#e3b5ef}
@media (max-width:860px){.hero .wrap,.dia{grid-template-columns:1fr}.hero h1{font-size:36px}.pasos{grid-template-columns:1fr 1fr}.inc{grid-template-columns:1fr 1fr}.tel{width:260px}.tel-in{min-height:460px}}
@media (max-width:520px){.pasos,.inc{grid-template-columns:1fr}.secc h2,.final h2{font-size:28px}.hero{padding-top:30px}.btn{width:100%}}
</style>
</head>
<body>
<header class="top"><div class="wrap"><b>Mi Árbol <span>· Aniversario</span></b><a class="btn btn-oro btn-mini" href="%%CREAR%%">Crear gratis</a></div></header>

<section class="hero"><div class="wrap">
 <div>
  <span class="kicker">💞 Gratis para su aniversario</span>
  <h1>Sus años juntos, <em>en mensajes de quienes los quieren</em></h1>
  <p class="lead">Bodas de plata, de oro o cualquier aniversario: hijos, nietos y amigos les dejan un mensaje con foto, voz o video. Todo queda guardado en su árbol.</p>
  <a class="btn btn-oro" href="%%CREAR%%">💞 Crear el árbol del aniversario</a>
  <span class="gratis">Gratis · En 1 minuto · Tus invitados no tienen que descargar nada</span>
 </div>
 <div class="tel" aria-hidden="true"><div class="tel-in">
  <div class="t1">EL ANIVERSARIO DE</div><div class="t2">Rosa y Luis</div><div class="t3">💞</div>
  <div class="arbolito">🌳</div><div class="cajitas">🎁💝🎁</div>
  <div class="msj"><b>Tía Lupe 📷</b>¡Felices 25 años, papás! Gracias por enseñarnos a amar…</div>
  <div class="msj"><b>Primo Beto 🎬</b>Les dejé un video con todos los nietos 🎉</div>
 </div></div>
</div></section>

<section class="secc" id="como"><div class="wrap">
 <h2>Así funciona</h2>
 <p class="sub">Sin apps, sin registros complicados. Tú lo creas, tus invitados escanean y listo.</p>
 <div class="pasos">
  <div class="paso"><span class="n">1</span><div class="ic">🌳</div><h3>Crea tu árbol</h3><p>Pon sus nombres, la fecha y, si quieres, cuántos años cumplen, el lugar y la hora. Elige diseño y música.</p></div>
  <div class="paso"><span class="n">2</span><div class="ic">🖨️</div><h3>Imprime tu QR</h3><p>Te damos una tarjeta con QR de diseño elegante para las mesas, y tu enlace para mandarlo por WhatsApp.</p></div>
  <div class="paso"><span class="n">3</span><div class="ic">💌</div><h3>Tus invitados escriben</h3><p>Escanean con la cámara del celular y te dejan su mensaje con foto, nota de voz o un video corto.</p></div>
  <div class="paso"><span class="n">4</span><div class="ic">🎉</div><h3>Tú lo abres</h3><p>Los mensajes son secretos hasta el día que elijas. Los leen juntos el día que elijan.</p></div>
 </div>
</div></section>

<section class="secc blanca" id="incluye"><div class="wrap">
 <h2>Todo lo que incluye, gratis</h2>
 <p class="sub">Pensado para antes, durante y después de la celebración.</p>
 <div class="inc">
  <div class="it"><div class="ic">📸</div><h3>Mensajes con foto</h3><p>Cada invitado sube una foto de la fiesta junto a su mensaje.</p></div>
  <div class="it"><div class="ic">🎬</div><h3>Mensajes en video</h3><p>Videos cortos de tus invitados: el brindis, el baile y buenos deseos. Hasta 20 videos gratis.</p></div>
  <div class="it"><div class="ic">🎙️</div><h3>Notas de voz</h3><p>Para los nietos que prefieren hablar: hasta 30 segundos de cariño.</p></div>
  <div class="it"><div class="ic">💌</div><h3>Invitaciones digitales</h3><p>Manda invitaciones por persona, pareja o familia, con lugares contados y confirmación de asistencia.</p></div>
  <div class="it"><div class="ic">🎁</div><h3>Mesa de regalos</h3><p>Una lista de deseos para que nadie repita los regalos.</p></div>
  <div class="it"><div class="ic">📖</div><h3>Tu álbum</h3><p>Sube hasta 10 fotos de su historia para verlas en un carrusel con marco.</p></div>
  <div class="it"><div class="ic">📍</div><h3>Datos de tu fiesta</h3><p>Años que cumplen, lugar, hora, ubicación en Google Maps y un mensaje para tus invitados.</p></div>
  <div class="it"><div class="ic">👥</div><h3>Con tu familia</h3><p>Invita a tus hijos o a quien organiza como co-dueños para ayudarte con todo.</p></div>
  <div class="it"><div class="ic">🎵</div><h3>Diseño y música</h3><p>Corazones, brindis, fotos de su historia o árbol de corazones, con música romántica.</p></div>
 </div>
</div></section>

<section class="secc" id="dia"><div class="wrap dia">
 <div>
  <h2 style="text-align:left">El día de la celebración</h2>
  <ul class="lista">
   <li><i>🪑</i>Pon la tarjeta con el QR en cada mesa o junto a la mesa de regalos.</li>
   <li><i>📱</i>Sus invitados lo escanean con la cámara, sin descargar nada.</li>
   <li><i>✍️</i>Escriben su nombre y su mensaje, y si quieren agregan foto, voz o video.</li>
   <li><i>🎁</i>Su mensaje aparece como un regalo bajo tu árbol.</li>
   <li><i>🔒</i>Nadie más lo puede leer: es solo para ustedes.</li>
  </ul>
 </div>
 <div class="qr" aria-hidden="true"><small>NUESTRO ANIVERSARIO</small><p>Rosa y Luis</p><div class="cuad" id="qrl"><b>❤️</b></div><p>Déjanos un mensaje</p><small>Escanea con tu cámara y escríbele</small></div>
</div></section>

<section class="secc seg" id="privacidad"><div class="wrap">
 <h2>Tus recuerdos, protegidos</h2>
 <p class="sub">Fotos, voces y mensajes de tu familia merecen cuidado.</p>
 <div class="inc">
  <div class="it"><div class="ic">🔐</div><h3>Árbol privado</h3><p>Ponle contraseña y solo entra quien tú elijas.</p></div>
  <div class="it"><div class="ic">🤫</div><h3>Mensajes secretos</h3><p>Solo tú los lees, y hasta el día que elijas.</p></div>
  <div class="it"><div class="ic">🛡️</div><h3>Fotos cuidadas</h3><p>Filtro automático de contenido inapropiado y fotos protegidas contra descargas.</p></div>
 </div>
</div></section>

<section class="secc blanca otros" id="otros"><div class="wrap">
 <h2>No solo para aniversarios</h2>
 <p class="sub">Mi Árbol sirve para cualquier momento que valga la pena recordar. Los mismos mensajes secretos, con su propio diseño y música.</p>
 <div class="chips"><span>🎂 Cumpleaños</span><span>💍 Bodas</span><span>👶 Bebés y baby shower</span><span>🎓 Graduaciones</span><span>💞 Aniversarios</span><span>🎄 Navidad</span><span>🎆 Año Nuevo</span><span>💐 Día de las Madres</span><span>💌 Amor y Amistad</span><span>🕯️ En memoria de alguien</span><span>📅 La fecha que tú elijas</span></div>
 <a class="btn btn-claro" href="%%INICIO%%">🌳 Ver todos los eventos</a>
</div></section>

<section class="secc faq" id="preguntas"><div class="wrap" style="max-width:760px">
 <h2>Preguntas frecuentes</h2>
 <details><summary>¿Cuánto cuesta?</summary><p>Crear tu árbol y usarlo es gratis: invitaciones, QR, mensajes con foto, voz y video, mesa de regalos y álbum.</p></details>
 <details><summary>¿Mis invitados tienen que descargar una app?</summary><p>No. Solo escanean el QR con la cámara del celular o abren el enlace que tú les mandes.</p></details>
 <details><summary>¿Quién puede leer los mensajes?</summary><p>Solo tú y quien invites como co-dueño (por ejemplo tu pareja). Los mensajes quedan envueltos hasta el día que elijas.</p></details>
 <details><summary>¿Cuánto dura un video?</summary><p>Hasta 15 segundos por invitado. El celular lo prepara antes de subirlo, así que no gasta muchos datos.</p></details>
 <details><summary>¿Puedo usarlo si la celebración ya pasó?</summary><p>Sí. Puedes crearlo para juntar los mensajes y fotos de quienes estuvieron.</p></details>
 <details><summary>¿Puedo guardar todo de recuerdo?</summary><p>Sí. Dentro de tu árbol encuentras el botón «Descargar mi recuerdo» con las opciones para llevártelo.</p></details>
</div></section>

<section class="final"><div class="wrap">
 <h2>Que cada invitado te deje un recuerdo</h2>
 <p>Créalo hoy en 1 minuto y ten listo tu QR para la celebración.</p>
 <a class="btn btn-oro" href="%%CREAR%%">💞 Crear el árbol del aniversario gratis</a>
</div></section>

<footer class="pie"><div class="wrap">Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · <a href="%%INICIO%%">Mi Árbol</a></div></footer>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>try{var q=qrcode(0,"H");q.addData("%%URL%%");q.make();var d=document.getElementById("qrl");d.insertAdjacentHTML("afterbegin",q.createImgTag(6,0))}catch(e){}</script>
</body>
</html>
HTMLANIVERSARIO;
    }
    return '';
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
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,900;1,9..144,500;1,9..144,700&family=Nunito:wght@400;600;800&family=Great+Vibes&display=swap" rel="stylesheet">
<style>
:root{--noche:#0d2a22;--noche2:#123a2f;--pino:#1f6b4f;--pino2:#2f8f68;--oro:#f2c14e;--oro2:#ffe08a;--rojo:#d64545;--crema:#fbf6ec;--papel:#fffdf8;--tinta:#22302b;--gris:#64706b;--borde:#e8e0cf}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{font-family:Nunito,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:var(--tinta);background:var(--crema);font-size:16.5px;line-height:1.55;overflow-x:hidden}
a{color:inherit}
button,input,select,textarea{font:inherit}
.top{background:var(--noche);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:10px 16px;gap:10px}
.top a{text-decoration:none;color:#fff;display:flex;align-items:center}
.top .mini{font-size:13.5px;font-weight:800;text-decoration:none;background:linear-gradient(135deg,var(--oro),var(--oro2));color:#3a2a00;padding:8px 14px;border-radius:999px;box-shadow:0 4px 14px rgba(242,193,78,.35)}
.cta-crear{display:flex;width:min(100%,340px);margin:8px auto 6px;padding:17px 24px;font-size:18.5px;border-radius:999px;animation:latido 2.6s ease-in-out infinite}
@keyframes latido{0%,100%{transform:scale(1);box-shadow:0 10px 24px rgba(242,193,78,.35)}50%{transform:scale(1.035);box-shadow:0 12px 34px rgba(242,193,78,.65)}}
@media (prefers-reduced-motion:reduce){.cta-crear{animation:none}}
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
.deseo h3{font-family:Nunito,sans-serif;font-size:15px;font-weight:800;line-height:1.3;margin:0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.pasos-s{padding-bottom:10px}.pasos .paso{background:#fffdf8;border:1.5px solid #eadfcd;border-radius:18px;margin:0 0 12px;box-shadow:0 2px 10px rgba(40,30,10,.05);overflow:hidden}.pasos .paso[open]{border-color:#d9c39a}.pasos summary{list-style:none;display:flex;align-items:center;gap:12px;padding:14px 16px;cursor:pointer;color:#1d2b24}.pasos summary::-webkit-details-marker{display:none}.pasos .pn{flex:0 0 32px;height:32px;border-radius:50%;background:#1f4d3a;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900}.pasos .pt{flex:1;display:flex;flex-direction:column;gap:2px}.pasos .pt b{font-size:16.5px}.pasos .pt small{color:#6b7a72;font-size:13.5px;line-height:1.35}.pasos .pf{font-size:26px;color:#9a8a6a;transition:transform .2s}.pasos .paso[open] .pf{transform:rotate(90deg)}.pasos .paso-c{padding:0 4px 10px;border-top:1px dashed #eadfcd}.pasos .paso-c .secc{padding:14px 0 4px}.pasos .paso-c .wrap{padding:0 4px;max-width:none}.pasos .paso-c .panel{padding:14px 12px;max-width:100%;box-sizing:border-box}.pasos .paso-c *{min-width:0}.pasos .paso-c .herr{grid-template-columns:minmax(0,1fr)}.pasos .paso-c img,.pasos .paso-c canvas,.pasos .paso-c svg{max-width:100%}.pasos .paso-c h2{font-size:22px}.pasos-bar{height:10px;border-radius:9px;background:#eee3cf;overflow:hidden;margin:6px 0 4px}.pasos-bar div{height:100%;background:linear-gradient(90deg,#2f7d55,#e9c46a);border-radius:9px;transition:width .4s}.pasos-cta{margin:0 0 14px;font-size:14px;color:#5b6a62}.pasos .paso.hecho .pn{background:#2f7d55}.pasos .opc{font-style:normal;font-size:11.5px;font-weight:800;color:#8a7a5a;background:#f3ead8;border-radius:8px;padding:2px 7px;margin-left:4px;vertical-align:2px}.paso-sig{display:flex;justify-content:flex-end;padding:10px 10px 4px}.wz-cab{margin:0 0 10px}.wz-bar{height:8px;border-radius:8px;background:#eee3cf;overflow:hidden}.wz-bar div{height:100%;background:linear-gradient(90deg,#2f7d55,#e9c46a);transition:width .35s}.wz-n{margin:8px 0 0;font-size:13px;font-weight:800;color:#8a7a5a;letter-spacing:.03em;text-transform:uppercase}.wz-t{margin:2px 0 4px;font-size:21px}.wz-s{margin:0 0 12px;font-size:14.5px;color:#5b6a62}.wz-nav{display:flex;justify-content:space-between;gap:10px;margin-top:14px}.wz-nav .btn{flex:0 0 auto}.wz-paso .wz-err{margin-top:8px}.pocos .acol .ac:nth-child(n+7){display:none}.vm-col{margin:2px 0 10px}.wz-mas{margin:6px 0 4px;border:1.5px dashed #e3d3b3;border-radius:14px;padding:8px 12px}.wz-mas summary{cursor:pointer;font-weight:800;font-size:14.5px}.wz-mas summary small{font-weight:600;color:#8a7a5a}.wz-bor{margin:0 0 10px;font-size:13.5px;background:#eef7f0;border-radius:10px;padding:6px 10px}.pasos-pend p{margin:0 0 12px;font-size:14px;background:#fff7e0;border:1px dashed #e9c46a;border-radius:12px;padding:8px 12px}.pasos-pend a{font-weight:800;color:#1f4d3a}.paso-sig{gap:8px;flex-wrap:wrap}.pz-h{display:flex;gap:10px;align-items:flex-start;margin:4px 0 8px}.pz-k{flex:0 0 26px;height:26px;border-radius:50%;background:#e9c46a;color:#3d2f2a;font-weight:900;display:flex;align-items:center;justify-content:center;font-size:14px}.pz-h b{font-size:15.5px}.pz-h .pz-n{margin:2px 0 0}.pz.pz-1col{grid-template-columns:minmax(0,1fr)}.pz.pz-1col>div{border-top:1px dashed #eadfcd;padding-top:12px}.pz.pz-1col>div:first-child{border-top:0;padding-top:0}.pasos .bm-g{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.pasos .bm-b canvas{width:100%;height:auto}.btn-2l{flex-direction:column;line-height:1.2}.btn-2l small{display:block;font-weight:600;font-size:12px;opacity:.85;margin-top:2px}.comp-t{margin:6px 0 2px;font-weight:800;font-size:14px;color:#5b6a62}.pista-p{margin-top:0}.cta-p{background:linear-gradient(135deg,#fff7e0,#fdecc8);border-color:#e9c46a}.cta-ok{background:#eef7f0;border-color:#bfe0c9;font-weight:700}.cta-ok a{color:#1f4d3a}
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
.prem{background:#fffaf0;border-color:#f0dfb4}.pp-ov{position:fixed;inset:0;background:rgba(10,20,15,.6);z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px}.pp-caja{background:#fff;color:#1d2b24;border-radius:20px;max-width:420px;width:100%;padding:22px 20px 18px;position:relative;max-height:92vh;overflow:auto}.pp-caja h3{margin:0 0 8px;font-family:Fraunces,serif}.pp-caja ul{margin:0 0 10px;padding-left:20px}.pp-precio{font-weight:800;font-size:20px;margin:6px 0 12px}.pp-x{position:absolute;right:10px;top:8px;border:0;background:none;font-size:26px;cursor:pointer;color:#666}
.rc-ancha{max-width:760px}.rc-t{margin:0 0 10px;font-size:15px;line-height:1.45}.rc-b{height:8px;border-radius:8px;background:#ece6d8;overflow:hidden;margin:0 0 14px}.rc-b i{display:block;height:100%;width:0;background:#c9a35a;transition:width .3s}.rc-fin{display:flex;flex-direction:column;gap:10px}.rc-fin .btn{justify-content:center;text-align:center}.rc-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:14px}.rc-f{min-width:0;display:flex;flex-direction:column;gap:8px}.rc-f .btn{justify-content:center;width:100%;min-height:44px}.rc-f.grande{grid-column:1/-1}.rc-im{flex:1;min-height:150px;border-radius:12px;background:#f3eee2;display:flex;align-items:center;justify-content:center;color:#a89a80;font-weight:800;font-size:22px}.rc-im img{display:block;width:100%;height:auto;border-radius:12px;box-shadow:0 4px 14px rgba(0,0,0,.15);-webkit-touch-callout:default}.rc-nv{border-top:1px solid #ece6d8;padding:12px 0}.rc-nv audio{width:100%;margin:8px 0}
.lb{font-family:Nunito,sans-serif;color:#2b2620}.lb-pg{width:794px;height:1123px;box-sizing:border-box;position:relative;overflow:hidden}.lb-cov,.lb-fin{color:#fff;text-align:center;padding:70px 60px}.lb-cov .lb-k{letter-spacing:.2em;text-transform:uppercase;font-size:15px;opacity:.85}.lb-cov h1{font-family:Fraunces,serif;font-size:46px;line-height:1.1;margin:14px 0 18px}.lb-cov img{width:560px;border-radius:24px;box-shadow:0 20px 60px rgba(0,0,0,.35)}.lb-sub{font-size:20px;margin:22px 0 0;opacity:.95}.lb-marca{position:absolute;left:0;right:0;bottom:36px;font-size:14px;opacity:.8}
.lb-int{background:#fbf7ef;padding:60px 64px 70px}.lb-msj{display:flex;gap:16px;background:#fff;border-left:8px solid #c9a46a;border-radius:16px;padding:20px 22px;margin:0 0 22px;box-shadow:0 2px 10px rgba(0,0,0,.06)}.lb-emo{font-size:36px;line-height:1}.lb-tx{flex:1}.lb-tx p{margin:0 0 10px;font-size:19px;line-height:1.5}.lb-tx img{max-width:100%;max-height:300px;border-radius:12px;display:block;margin:6px 0 10px}.lb-de{font-weight:800;color:#6b5a44;font-size:16px}.lb-voz{font-size:14px;color:#8a7a64;margin:0 0 8px}.lb-pie{position:absolute;left:0;right:0;bottom:26px;text-align:center;font-size:13px;color:#9a8c78}
/* v37: pantalla en vivo */
.vivo-b header,.vivo-b footer,.vivo-b .pie,.vivo-b .toast{display:none}
.vivo-b{background:#140d09}
.vv{min-height:100vh;display:grid;grid-template-columns:1.6fr 1fr;gap:3vw;align-items:center;padding:4vh 4vw;background:radial-gradient(1200px 700px at 20% 10%,#3a2719,#140d09);color:#fff}
.vv-card{background:#fffaf2;color:#2b1d14;border-radius:28px;padding:3.2vh 3vw;box-shadow:0 30px 80px rgba(0,0,0,.45);min-height:50vh;display:flex;flex-direction:column;justify-content:center;opacity:0;transform:translateY(16px);transition:opacity .8s,transform .8s}
.vv-card.in{opacity:1;transform:none}
.vv-card img{max-height:46vh;max-width:100%;object-fit:contain;border-radius:18px;margin:0 auto 2.4vh;display:block}
.vv-card blockquote{margin:0;font-family:Georgia,serif;font-size:clamp(22px,3.2vw,52px);line-height:1.25;text-align:center}
.vv-card cite{display:block;text-align:center;margin-top:2vh;font-style:normal;font-weight:800;color:#a9822f;font-size:clamp(16px,1.8vw,30px)}
.vv-esp{text-align:center;font-size:clamp(18px,2.2vw,34px);color:#6f6257}
.vv-der{text-align:center}.vv-t{letter-spacing:.4em;color:#e2c06c;font-weight:800;font-size:clamp(12px,1.1vw,18px)}
.vv-der h1{font-family:Georgia,serif;font-size:clamp(28px,3.6vw,64px);margin:1vh 0 2vh;color:#fff}
.vv-qr{background:#fff;border-radius:22px;padding:2vh;display:inline-block}.vv-qr img{width:min(26vw,40vh);height:auto;display:block;image-rendering:pixelated}
.vv-inv{font-size:clamp(16px,1.6vw,28px);margin:2vh 0 1vh}.vv-n{color:#e2c06c;font-weight:800;font-size:clamp(14px,1.3vw,22px)}
.vv-fs{margin-top:2vh;background:transparent;border:1px solid rgba(255,255,255,.3);color:#fff;border-radius:999px;padding:8px 16px;cursor:pointer}
@media (max-width:800px){.vv{grid-template-columns:1fr}.vv-qr img{width:60vw}}
.vv-acc,.vv-tg{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0}.vv-aviso{background:#fff3e0;border-radius:12px;padding:8px 12px;margin:6px 0;font-weight:700}
.vv-it{display:flex;gap:10px;justify-content:space-between;align-items:center;border-top:1px solid #eee;padding:10px 0}.vv-it p{margin:0}.vv-it small{color:var(--gris)}.vv-b{display:flex;flex-direction:column;gap:6px}.vv-ft img{max-width:120px;max-height:120px;border-radius:10px;display:block;margin-bottom:6px}
/* v41: ajustar foto */
.pz-aj{position:absolute;left:4px;bottom:4px;border:0;border-radius:999px;background:rgba(255,255,255,.92);font-size:11.5px;font-weight:800;padding:3px 8px;cursor:pointer}
.aj-caja{max-width:440px}.aj-w{position:relative;margin:8px auto;width:min(100%,340px)}.aj-w canvas{width:100%;height:auto;display:block;border-radius:14px;touch-action:none;cursor:grab;box-shadow:0 6px 20px rgba(0,0,0,.15)}
.aj-sp{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--gris)}.aj-z{display:flex;align-items:center;gap:8px;font-weight:700;margin:6px 0 10px}.aj-z input{flex:1}
/* v36: retos */
.reto-c{background:linear-gradient(135deg,#fff6e0,#ffeef2);border:1px dashed #e3b65b;border-radius:16px;padding:12px 14px;margin:4px 0 14px;display:flex;flex-direction:column;gap:4px}
.reto-c span{font-weight:800;font-size:13px;color:#a9822f;text-transform:uppercase;letter-spacing:.4px}.reto-c b{font-size:17px}.reto-c small{color:var(--gris)}.reto-c .rep{align-self:flex-start}
.reto-m{display:inline-block;background:#fff6e0;border-radius:999px;padding:4px 10px;font-size:13px;font-weight:700;margin-top:6px}
/* v34: aviso del álbum, espera al guardar, nota bajo la foto */
.modal.modal-centro{align-items:center;padding:16px}.modal.modal-centro .caja-m{border-radius:22px;max-width:420px}
.r-espera{position:fixed;inset:0;z-index:400;background:rgba(7,20,16,.93);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;text-align:center;color:#fff;padding:24px}.r-espera.ver{display:flex}
.r-espera p{font-size:17px;line-height:1.45;margin:14px 0 0}.r-esp-caja{font-size:64px;animation:rEsp 1s ease-in-out infinite}
@keyframes rEsp{0%,100%{transform:translateY(0) rotate(-6deg)}50%{transform:translateY(-14px) rotate(6deg)}}
.alb-nt{color:#fff;text-align:center;font-size:16px;margin:10px auto 0;max-width:90vw}
/* v31: protección de fotos */
img,video,canvas{-webkit-touch-callout:none;-webkit-user-drag:none}.alb-car,.alb-b,[data-mm],.av-esc,.lbb,.pz-im{-webkit-user-select:none;user-select:none;-webkit-touch-callout:none}
.alb-car{position:relative}.alb-car::after{content:"";position:absolute;inset:0}
/* v30: álbum ordenable y carrusel */
.pz-alb2{display:grid;grid-template-columns:repeat(auto-fill,minmax(104px,1fr));gap:10px;margin:8px 0}
.pz-ab2{display:flex;flex-direction:column;gap:4px}.pz-im{position:relative;aspect-ratio:1;border-radius:12px;overflow:hidden;background:#eee}.pz-im img{width:100%;height:100%;object-fit:cover}
.pz-num{position:absolute;left:4px;top:4px;background:rgba(0,0,0,.6);color:#fff;font-weight:900;font-size:12px;border-radius:999px;min-width:22px;height:22px;display:flex;align-items:center;justify-content:center}
.pz-x{position:absolute;top:4px;right:4px;width:24px;height:24px;border-radius:50%;border:0;background:rgba(0,0,0,.6);color:#fff;font-size:15px;line-height:24px;padding:0;cursor:pointer}
.pz-fl{display:flex;justify-content:space-between}.pz-fl button{border:1px solid #e3d6bf;background:#fff;border-radius:8px;padding:2px 10px;cursor:pointer;font-size:13px}
.pz-nota{font-size:12.5px;padding:6px 8px;border:1px solid #e3d6bf;border-radius:8px;width:100%;box-sizing:border-box}
.pz-mas2{aspect-ratio:1;border:2px dashed #b9b1a0;border-radius:12px;align-items:center;justify-content:center;font-size:28px;color:#8a7f6a;cursor:pointer}.pz-mas2 small{font-size:11.5px;font-weight:800}
.alb-ver{margin-top:8px}.alb-car{display:flex;align-items:center;justify-content:center;max-width:94vw;max-height:80vh}.alb-car img{max-width:94vw;max-height:78vh;border-radius:10px;box-shadow:0 10px 40px rgba(0,0,0,.5)}
.alb-sp{color:#fff;opacity:.8}.alb-pt{position:absolute;bottom:42px;left:0;right:0;display:flex;justify-content:center;gap:6px}.alb-pt i{width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,.35)}.alb-pt i.on{background:#fff}
.alb-h{position:absolute;bottom:12px;left:0;right:0;text-align:center;color:#fff;opacity:.7;font-size:12.5px;margin:0}
/* v29: compartir */
.pw-c{background:#fff7f0;border:1px solid #f1d6c4;border-radius:12px;padding:10px 12px;margin:0 0 10px;font-size:13.5px}.pw-c label{display:flex;gap:8px;align-items:flex-start;margin-bottom:6px}.pw-c input[type=text],.pw-c #pw-txt{width:100%}
.tx-prev{background:#fff;border:1px dashed #d9c9a8;border-radius:12px;padding:10px 12px;font-size:13.5px;line-height:1.45;margin:0 0 10px;color:#3d2f2a;word-break:break-word}
/* v28: invitaciones */
.inv-f{display:grid;grid-template-columns:2fr 1fr .7fr auto;gap:8px;align-items:end}@media (max-width:640px){.inv-f{grid-template-columns:1fr 1fr}.inv-f .campo:first-child{grid-column:1/-1}}
.inv-res{margin:10px 0;font-size:14.5px}.inv-r{display:flex;gap:10px;align-items:center;border-top:1px solid #ecdcc0;padding:10px 0;flex-wrap:wrap}.inv-q{flex:1;min-width:150px}.inv-q small{display:block;color:var(--gris);font-size:12.5px}
.inv-e{font-weight:800;font-size:13.5px;padding:4px 10px;border-radius:999px;background:#f3eee4}.inv-e.si{background:#e3f4e6;color:#1f6b3a}.inv-e.no{background:#f9e3e3;color:#9b2c2c}.inv-a{display:flex;gap:6px}
.ocs label{transition:border-color .3s,background .3s,box-shadow .3s}.ocs label.viendo{border-color:#e0b13f;background:#fff8e2;box-shadow:0 0 0 3px rgba(224,177,63,.22)}#esc{transition:opacity .26s}#esc.sale{opacity:0}.rot-s{margin:0 0 6px;font-size:14.5px;line-height:1.35;opacity:.88;min-height:2.7em;text-wrap:balance}@media (max-width:760px){.rot-s{text-align:center;font-size:13.5px}}
.inv-av{margin:0 0 12px;padding:10px 12px;border-radius:12px;background:#f7f1e6;font-size:14px}.inv-dt{margin-bottom:8px}.ivms{display:flex;gap:12px;overflow-x:auto;padding:6px 4px 12px;margin:0 -4px 8px;scroll-snap-type:x proximity}.ivm{flex:0 0 132px;scroll-snap-align:start;padding:0;border:0;background:none;font:inherit;cursor:pointer;text-align:center;color:inherit}.ivm b{display:block;margin-top:7px;font-size:13px;line-height:1.2}.ivm-m{display:block;position:relative;width:132px;height:176px;border-radius:14px;overflow:hidden;box-shadow:0 0 0 1.5px var(--borde)}.ivm-m>span{display:block;position:absolute;left:0;top:0;width:440px;transform:scale(.3);transform-origin:0 0;pointer-events:none}.ivm.activo .ivm-m{box-shadow:0 0 0 3px var(--pino2),0 6px 18px rgba(20,70,50,.22)}.ivm.activo b:after{content:' ✔';color:var(--pino2)}.ivm:focus-visible .ivm-m{outline:3px solid #3D6BE5;outline-offset:3px}
.inv-v{margin:10px 0}.inv-v summary{cursor:pointer;font-weight:800;min-height:44px;display:flex;align-items:center}.inv-v p{margin:0 0 8px;font-size:14px}.inv-v textarea{width:100%;font:inherit;padding:10px 12px;border:1.5px solid var(--borde);border-radius:12px;margin-bottom:8px;box-sizing:border-box}.inv-nu{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.inv-nu span{background:#f7f1e6;border-radius:14px;padding:10px 8px;text-align:center;font-size:12.5px;line-height:1.25}.inv-nu b{display:block;font-size:26px;line-height:1.1}.inv-fi{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin:10px 0}.inv-fi[hidden]{display:none}.inv-fi button{min-height:40px;padding:0 13px;border-radius:20px;border:1.5px solid var(--borde);background:#fff;font:inherit;font-size:13.5px;font-weight:700;cursor:pointer;color:inherit}.inv-fi [aria-pressed=true]{background:var(--pino);border-color:var(--pino);color:#fff}.inv-fi a{margin-left:auto;font-size:14px;font-weight:700}
.iv-ov{position:fixed;inset:0;z-index:300;overflow:auto;background:rgba(10,20,18,.72)}.iv-x{position:fixed;right:14px;top:14px;z-index:2;width:48px;height:48px;border:0;border-radius:50%;background:#fff;color:#222;font-size:28px;line-height:1;cursor:pointer}.iv-ov .ic-pg{background:none;min-height:0}
.ic-pg{min-height:100vh;padding:24px 14px 44px;display:flex;justify-content:center;align-items:flex-start;background:#efe4d6;box-sizing:border-box}.ic-pg-jardin{background:#dfe8d8}.ic-pg-noche{background:#070b22}.ic-pg-papel{background:#f6d9a8}.ic-pg-moderna{background:#dcdfe6}.ic-pg-acuarela{background:#eadff2}.ic-pg-globos{background:#d8ecf7}.ic-pg-invierno{background:#08231a}
.ic{--ink:#3d2f2a;--ac:#a5772a;--ln:#ecdcc0;--cj:#fff;position:relative;width:100%;max-width:520px;min-height:586px;box-sizing:border-box;overflow:hidden;border-radius:26px;background:linear-gradient(160deg,#fffaf2,#f6ebdc);color:var(--ink);text-align:center;box-shadow:0 20px 60px rgba(40,30,20,.22)}.ic *{box-sizing:border-box}.ic-c{position:relative;padding:56px 34px 38px}.ic-ad{position:absolute;left:0;top:0;width:100%;height:auto;pointer-events:none}
.ic-k{font-weight:800;color:var(--ac);font-size:17px;margin-bottom:8px}.ic-s{font-size:50px;line-height:1.1;color:var(--ac)}.ic-s svg{display:block;margin:0 auto}.ic h1{font-family:Fraunces,serif;font-style:italic;font-weight:900;font-size:44px;line-height:1.06;margin:10px 0 12px;color:inherit;overflow-wrap:anywhere;text-wrap:balance}.ic-t{font-family:Fraunces,serif;font-size:18.5px;line-height:1.45;margin:0 auto 18px;max-width:390px;text-wrap:pretty}
.ic-p{background:var(--cj);border:1px solid var(--ln);border-radius:14px;padding:12px;margin:0 auto 18px;max-width:330px;font-size:15px}.ic-p b{font-size:20px}.ic-p small{display:block;opacity:.75;margin-top:2px;font-size:13.5px}.ic-d{display:grid;gap:6px;font-size:16px;margin:0 0 16px}.ic-cd{display:flex;justify-content:center;gap:10px;margin:18px 0}.ic-cd span{background:var(--cj);border:1px solid var(--ln);border-radius:12px;padding:8px 12px;font-size:12.5px;min-width:64px}.ic-cd b{display:block;font-family:Fraunces,serif;font-size:26px}
.ic-r{background:#fff;color:#2c2a28;border:1px solid var(--ln);border-radius:18px;padding:16px;margin:18px 0 10px;text-align:left}.ic-r h3{text-align:center;margin:0 0 8px;font-family:Fraunces,serif;color:inherit}.ic-r .acciones{justify-content:center}.ic-f{display:grid;gap:4px;margin-top:14px;font-size:15px}.ic-f a{display:grid;place-items:center;min-height:44px;color:var(--ac);font-weight:800}
.ic-m1,.ic-m2{position:absolute;pointer-events:none}.ic-m1{inset:14px;border:3px solid #c9a35a;border-radius:18px}.ic-m2{inset:23px;border:1px solid #e3c991;border-radius:12px}
.ic.ic-clasica .ic-c{padding-left:38px!important;padding-right:38px!important}@media(max-width:599px){.ivms{display:grid;grid-template-columns:repeat(3,84px);align-items:start;justify-content:space-between;gap:14px 6px;overflow:visible;margin:0 0 8px;padding:6px 3px 12px}.ivm{width:84px}.ivm b{font-size:12px}.ivm .ivm-m{width:84px;height:112px;border-radius:11px}.ivm .ivm-m>span{transform:scale(.191)}}
.ic-jardin{--ink:#2c4133;--ac:#4f7350;--ln:#d5e2cd;background:#fbfdf7}.ic-jardin .ic-c{padding-top:92px;padding-bottom:84px}.ic-e1,.ic-e2{position:absolute;width:210px;pointer-events:none}.ic-e1{left:-6px;top:-4px}.ic-e2{right:-6px;bottom:-4px;transform:rotate(180deg)}
.ic-noche{--ink:#f8f0da;--ac:#f3d58a;--ln:rgba(243,213,138,.4);--cj:rgba(255,255,255,.08);background:linear-gradient(170deg,#0e1540,#243070 70%,#3a3f86)}.ic-noche .ic-c{padding-top:78px}
.ic-papel{--ink:#43203a;--ac:#b8235e;--ln:#f0cf9a;background:#fff6e6}.ic-papel .ic-c{padding-top:122px}.ic-papel h1{font-style:normal}
.ic-moderna{--ink:#15171c;--ac:#1c45c9;--ln:#dfe3ea;--cj:#f3f5f9;background:#fff;text-align:left}.ic-moderna:before{content:'';position:absolute;left:0;right:0;top:0;height:200px;background:#1c45c9}.ic-moderna .ic-c{padding-top:40px}.ic-moderna .ic-k{color:#fff;font-size:30px;line-height:1.1;max-width:9em;min-height:72px}.ic-moderna .ic-s{position:absolute;right:28px;top:34px;color:#fff;font-size:64px}.ic-moderna h1{font-family:Nunito,sans-serif;font-style:normal;letter-spacing:-.02em;margin-top:108px}.ic-moderna .ic-t{font-family:Nunito,sans-serif;margin-left:0}.ic-moderna .ic-p{margin-left:0}.ic-moderna .ic-cd{justify-content:flex-start}.ic-moderna .ic-f a{place-items:center start}
.ic-acuarela{--ink:#43345c;--ac:#8a4b9c;--ln:#e6d8ee;--cj:rgba(255,255,255,.75);background:radial-gradient(circle at 8% 4%,#f9cfdc 0,transparent 34%),radial-gradient(circle at 96% 10%,#cfe0fb 0,transparent 36%),radial-gradient(circle at 88% 92%,#f7d6e6 0,transparent 38%),radial-gradient(circle at 4% 88%,#dcd2f7 0,transparent 36%),#fffdfd}
.ic-globos{--ink:#22305c;--ac:#c93f2c;--ln:#f1e2bf;background:#fffdf4}.ic-globos .ic-c{padding-top:112px}.ic-globos h1{font-style:normal}
.ic-invierno{--ink:#fff6e2;--ac:#f0c765;--ln:rgba(240,199,101,.4);--cj:rgba(255,255,255,.08);background:linear-gradient(175deg,#0f3d2c,#0a2a20)}.ic-invierno .ic-c{padding-top:104px}
@media (max-width:440px){.ic-pg .ic-c{padding-left:20px;padding-right:20px}.ic-pg .ic h1{font-size:38px}.ic-pg .ic-moderna h1{font-size:36px}}
.inv-pg{min-height:100vh;background:linear-gradient(160deg,#fdf6ee,#efdccd);padding:26px 14px 40px;display:flex;justify-content:center}
.inv-card{position:relative;max-width:520px;width:100%;background:linear-gradient(160deg,#fffaf2,#f6ebdc);border-radius:26px;padding:56px 34px 40px;text-align:center;color:#3d2f2a;box-shadow:0 20px 60px rgba(90,60,30,.18)}
.inv-m1,.inv-m2{position:absolute;pointer-events:none}.inv-m1{inset:14px;border:3px solid #c9a35a;border-radius:18px}.inv-m2{inset:24px;border:1px solid #e3c991;border-radius:12px}
.inv-k{letter-spacing:.3em;text-transform:uppercase;font-weight:800;color:#b8893a;font-size:14px;margin-bottom:8px}
.inv-card h1{font-family:Fraunces,serif;font-style:italic;font-weight:900;font-size:46px;line-height:1.05;margin:10px 0 12px}
.inv-txt{font-family:Fraunces,serif;font-style:italic;font-size:19px;line-height:1.5;margin:0 auto 18px;max-width:400px}
.inv-para{background:#fff;border:1px solid #ecdcc0;border-radius:14px;padding:12px;margin:0 auto 18px;max-width:330px;font-size:15px}.inv-para b{font-size:20px}.inv-para small{display:block;color:#8a7560;margin-top:2px}
.inv-dat{display:grid;gap:6px;font-size:16px;margin:0 0 14px}
.inv-cd{display:flex;justify-content:center;gap:10px;margin:18px 0}.inv-cd span{background:#fff;border:1px solid #ecdcc0;border-radius:12px;padding:8px 12px;font-size:12px;color:#8a7560;min-width:62px}.inv-cd b{display:block;font-family:Fraunces,serif;font-size:26px;color:#3d2f2a}
.inv-rsvp{background:#fff;border:1px solid #ecdcc0;border-radius:18px;padding:16px;margin:18px 0 10px;text-align:left}.inv-rsvp h3{text-align:center;margin:0 0 6px;font-family:Fraunces,serif}.inv-rsvp .acciones{justify-content:center}.inv-ya{font-size:14px;background:#f7f1e6;border-radius:10px;padding:8px 10px}
.inv-gr{font-weight:800}.inv-pie{margin-top:16px;font-size:14px}.inv-pie a{color:#9a5a6a;font-weight:800}
/* v26: paquetes de boda */
.bp-caja{max-width:860px;width:100%;max-height:92vh;overflow:auto}
.bp-g{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.bp-g:has(> :nth-child(2):last-child){grid-template-columns:repeat(2,1fr)}@media (max-width:640px){.bp-g,.bp-g:has(> :nth-child(2):last-child){grid-template-columns:1fr}}
.bp-t{background:#fff;border:1px solid #ecdcc0;border-radius:16px;padding:14px 14px 12px;display:flex;flex-direction:column}.bp-t.dest{border:2px solid #d9b36a;box-shadow:0 6px 18px rgba(185,140,60,.18)}
.bp-n{font-weight:900;font-size:17px}.bp-p{font-family:Fraunces,serif;font-weight:900;font-size:28px;margin:4px 0 6px;color:#3d2f2a}.bp-p small{font-family:Nunito,sans-serif;font-size:12px;font-weight:700;color:var(--gris)}
.bp-t ul{margin:0 0 12px;padding-left:18px;font-size:13.5px;line-height:1.45;flex:1}.bp-t .btn{align-self:flex-start}
.bm-g{display:flex;gap:10px;flex-wrap:wrap}.bm-b{background:#fff;border:2px solid #ecdcc0;border-radius:12px;padding:6px;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px;font-weight:800;font-size:12.5px;color:#3d2f2a}.bm-b.activo{border-color:#c9a35a;box-shadow:0 0 0 3px rgba(201,163,90,.25)}.bm-c{width:96px;height:109px}
.lbb-pol.fr{padding:0;background:none;box-shadow:0 8px 22px rgba(90,60,30,.18);border-radius:2px}.lbb-pol.fr img{height:auto;max-height:310px;object-fit:contain}.lbb-pol.chica.fr img{max-height:250px}
/* v25: datos de boda */
.bd-g{display:grid;grid-template-columns:1fr 1fr;gap:0 12px}@media (max-width:520px){.bd-g{grid-template-columns:1fr}}
.c-boda{background:#fff7f4;border:1px solid #f1d6cf;border-radius:14px;padding:4px 14px 8px;margin-top:10px}
.bd-linea{margin:4px 0 0;font-weight:800;opacity:.9}
.lbb-lug{font-size:17px;line-height:1.6;color:#6b5a48;margin:-10px 0 10px}.lbb-pad{font-size:15px;color:#8a7560;margin:0 0 18px;font-style:italic}
/* v24: libro de boda */
.lbb .lbb-pg{background:linear-gradient(160deg,#fffaf2,#f5eadb);color:#3d2f2a;text-align:center;padding:84px 78px 70px}
.lbb-m1,.lbb-m2{position:absolute;pointer-events:none}.lbb-m1{inset:26px;border:3px solid #c9a35a;border-radius:22px}.lbb-m2{inset:38px;border:1px solid #e3c991;border-radius:16px}
.lbb-k{letter-spacing:.28em;text-transform:uppercase;font-weight:800;color:#b8893a;font-size:15px;margin:10px 0 14px}
.lbb-cov h1{font-family:Fraunces,serif;font-style:italic;font-weight:900;font-size:62px;line-height:1.05;margin:14px 0 6px;color:#3d2f2a}
.lbb-f{color:#b8893a;font-weight:800;font-size:18px;margin-bottom:22px}
.lbb-esc{width:470px;border-radius:20px;border:6px solid #fff;box-shadow:0 14px 40px rgba(90,60,30,.22)}
.lbb-sub{font-family:Fraunces,serif;font-style:italic;font-size:26px;margin:26px 0 0}.lbb-sub span{font-family:Nunito,sans-serif;font-style:normal;font-size:16px;color:#8a7560}
.lbb h2{font-family:Fraunces,serif;font-style:italic;font-weight:900;font-size:40px;margin:6px 0 4px;color:#3d2f2a}
.lbb-in{margin:0 0 26px;color:#b8893a;font-weight:800;font-size:15px;letter-spacing:.08em;text-transform:uppercase}
.lbb-alb{display:grid;grid-template-columns:1fr 1fr;gap:26px 30px;padding:0 20px}.lbb-alb.sin{margin-top:40px}
.lbb-pol{background:#fff;padding:12px 12px 30px;box-shadow:0 8px 22px rgba(90,60,30,.18);border-radius:4px}
.lbb-pol img{display:block;width:100%;height:240px;object-fit:cover}
.lbb-pol.chica{flex:0 0 220px;transform:rotate(-2deg)}.lbb-pol.chica img{height:200px}
.lbb-msj{display:flex;gap:26px;align-items:center;text-align:left;background:rgba(255,255,255,.75);border:1px solid #ecdcc0;border-radius:16px;padding:22px 26px;margin:0 0 20px}
.lbb-tx{flex:1}.lbb-q{font-family:Fraunces,serif;font-size:54px;line-height:.6;color:#d9b36a;height:22px}
.lbb-tx p{font-family:Fraunces,serif;font-style:italic;font-size:20px;line-height:1.5;margin:0 0 10px}
.lbb-de{font-weight:800;color:#a0705a;font-size:16px}
.lbb-pie{position:absolute;left:0;right:0;bottom:50px;font-size:13px;color:#a8977f}
.lbb-fin{padding-top:200px}.lbb-fin h2{font-size:44px;line-height:1.15;margin:20px 0 30px}
.lbb-nom{font-size:20px;line-height:1.8;max-width:600px;margin:0 auto;color:#5a4a3e}
.lbb-firma{font-family:Fraunces,serif;font-style:italic;font-size:26px;margin-top:50px;color:#3d2f2a}.lbb-firma b{font-size:40px}
.lbb-marca{position:absolute;left:0;right:0;bottom:56px;font-size:13px;color:#a8977f}
.lb-fin h2{font-family:Fraunces,serif;font-size:38px;margin:280px 0 24px}.lb-nom{font-size:21px;line-height:1.7;max-width:620px;margin:0 auto}
.co-it{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:8px 0;border-top:1px solid #f3dbe1}.co-ok{background:#fff;border:1px solid #f3c9d3;border-radius:12px;padding:12px;margin-top:10px}.dueno-co{background:#eef6ff;border:1px solid #cfe0f5;border-radius:14px;padding:12px 14px;font-weight:700}
.c-priv-l{display:flex;gap:10px;align-items:flex-start;margin:14px 0 4px;font-size:14.5px;cursor:pointer}.c-priv-l input{margin-top:4px;width:18px;height:18px}.c-priv-l small{color:var(--gris)}
.patro{display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:wrap;padding:9px 16px;font-size:12.5px;color:#6b7a74;background:#f6f8f7;border-bottom:1px solid #e6ece9}
.patro a{color:#6b7a74;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
.patro a b{color:#3d4a45;font-weight:700}
.patro img{height:16px;width:auto;max-width:80px;object-fit:contain;opacity:.9}
.patro-pub{font-size:10.5px;letter-spacing:.04em;text-transform:uppercase;color:#8a968f;border:1px solid #d5ddd9;border-radius:999px;padding:1px 7px}
.pie{background:var(--noche);color:#cfe0d8;padding:26px 0 40px;font-size:13.5px;text-align:center}
.pie a{color:#fff}
/* modal */
.modal{position:fixed;inset:0;background:rgba(7,20,16,.6);display:none;align-items:flex-end;justify-content:center;z-index:50;padding:0}
.modal.ver{display:flex}
.modal .caja-m{background:var(--papel);width:100%;max-width:520px;border-radius:22px 22px 0 0;padding:20px 18px calc(20px + env(safe-area-inset-bottom));max-height:92vh;overflow:auto;animation:sube .25s both}
.modal h3{font-size:22px}
.cj{margin:4px 0 14px}.cj-top{display:flex;gap:12px;align-items:center;margin-bottom:8px}.cj-prev{flex:0 0 130px;height:106px;border-radius:16px;background:radial-gradient(circle at 50% 30%,#fff,#eef3ef);display:flex;align-items:flex-end;justify-content:center;overflow:hidden}.cj-prev svg{width:130px;height:106px}
.cj-formas{flex:1;display:grid;grid-template-columns:repeat(2,1fr);gap:6px}.cj-b{display:flex;align-items:center;gap:6px;border:1.5px solid var(--borde);background:#fff;border-radius:12px;padding:7px 8px;font:800 12.5px Nunito,sans-serif;color:var(--tinta);cursor:pointer}.cj-b.on{background:var(--tinta);color:#fff;border-color:var(--tinta)}
.cj-t{display:block;font-weight:800;font-size:13.5px;margin:10px 0 6px}.cj-t em{font-style:normal;font-weight:700;color:var(--gris);margin-left:4px}
.cj-mats{display:grid;grid-template-columns:repeat(4,1fr);gap:6px}.cj-m{display:flex;flex-direction:column;align-items:center;gap:2px;border:1.5px solid var(--borde);background:#fff;border-radius:12px;padding:7px 2px 6px;cursor:pointer;color:var(--tinta)}.cj-m b{font:800 11.5px Nunito,sans-serif}.cj-m i{font:italic 10.5px Georgia,serif;color:var(--gris)}.cj-m.on{border-color:var(--tinta);box-shadow:0 0 0 2px var(--tinta)}
.cj-sw{display:flex;flex-wrap:wrap;gap:7px}.cj-sw button{width:30px;height:30px;border-radius:50%;border:2px solid rgba(0,0,0,.12);cursor:pointer;padding:0}.cj-sw button.on{box-shadow:0 0 0 2px var(--papel),0 0 0 4px var(--tinta)}
.escena canvas.a3{position:absolute;left:0;top:0;display:none;touch-action:none;z-index:2;cursor:grab}.escena.con3d canvas.a3{display:block}.escena.con3d>svg.escena-svg{visibility:hidden}
/* v20: mientras se ve en 3D, los regalos del plano no animan; al pasar a plano entran de nuevo (Safari no los pintaba) */
.escena.con3d>svg.escena-svg .regalo-in,.escena.con3d>svg.escena-svg .tapa{animation:none}
.a3-bt{position:absolute;right:6px;bottom:6px;z-index:3;border:0;border-radius:999px;background:rgba(0,0,0,.42);color:#fff;font:800 12px Nunito,sans-serif;padding:6px 11px;cursor:pointer}
.a3-pista{position:absolute;left:50%;top:12px;transform:translateX(-50%);z-index:3;background:rgba(0,0,0,.5);color:#fff;font:800 13px Nunito,sans-serif;padding:7px 13px;border-radius:999px;transition:opacity .6s;pointer-events:none;white-space:nowrap}.a3-pista.fuera{opacity:0}.escena:not(.con3d) .a3-pista{display:none}
@media (max-width:380px){.cj-mats{grid-template-columns:repeat(2,1fr)}}
.esc-dock{position:fixed;left:0;right:0;top:0;height:var(--dh,300px);z-index:45;display:none;justify-content:center;background:#0d2a22;box-shadow:0 10px 24px rgba(0,0,0,.35);border-radius:0 0 22px 22px;overflow:hidden}.esc-dock.ver{display:flex;animation:baja .25s ease-out}@keyframes baja{from{transform:translateY(-30%);opacity:0}to{transform:none;opacity:1}}.esc-dock .escena{width:calc(var(--dh,300px)*.909);max-width:100%;margin:0 auto;flex:0 0 auto}.esc-dock .a3-pista{display:none}.esc-dock .av-esc{display:none}
.ad{margin:4px 0 10px}.ad-row{display:flex;flex-wrap:wrap;gap:6px}.ad-b{display:flex;flex-direction:column;align-items:center;gap:2px;min-width:64px;flex:1 0 64px;max-width:92px;border:1.5px solid var(--borde);background:#fff;border-radius:12px;padding:7px 4px 6px;cursor:pointer;color:var(--tinta);font:800 11px Nunito,sans-serif}.ad-b.on{background:var(--tinta);color:#fff;border-color:var(--tinta)}.ad .cj-sw button{width:28px;height:28px}
.acol{display:grid;grid-template-columns:repeat(7,1fr);gap:6px;margin-bottom:12px}.acol .ac{display:flex;flex-direction:column;align-items:center;gap:3px;border:0;background:none;cursor:pointer;padding:2px;font:800 10.5px Nunito,sans-serif;color:var(--tinta)}.acol .ac i{width:34px;height:34px;border-radius:50%;border:2px solid rgba(0,0,0,.12);display:block}.acol .ac.on i{box-shadow:0 0 0 2px var(--papel),0 0 0 4px var(--tinta)}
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
.adorno{transform-box:fill-box;transform-origin:50% 0;animation:balancea 3.8s ease-in-out infinite;cursor:pointer}
.adorno.sacude{animation:sacude .6s both}
.destello{transform-box:fill-box;transform-origin:center;animation:destello 2.2s ease-in-out infinite}
@keyframes destello{0%,100%{transform:scale(.3);opacity:0}50%{transform:scale(1.2);opacity:1}}
.estrella.grande{transform-box:fill-box;transform-origin:center;transform:scale(1.15)}
.chip{display:inline-flex;align-items:center;gap:6px;border:1.5px solid var(--borde);background:#fff;color:var(--tinta);border-radius:999px;padding:7px 12px;font-weight:800;font-size:13.5px;cursor:pointer}
.chip i{width:14px;height:14px;border-radius:50%;display:inline-block}
.chip.activo{border-color:var(--pino2);background:#eaf6f0;box-shadow:0 0 0 3px rgba(47,143,104,.15)}
.temas{display:flex;flex-wrap:wrap;gap:8px}
.herr{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.nivel b{display:block;font-size:15px}.nivel small{color:var(--gris);font-size:13px}
.barra-n{height:10px;background:#efe6cf;border-radius:99px;overflow:hidden;margin:6px 0 4px}.barra-n i{display:block;height:100%;background:linear-gradient(90deg,var(--pino2),var(--oro));border-radius:99px;transition:width 1s}
.hero .nivel-chip{display:inline-flex;gap:6px;align-items:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);border-radius:999px;padding:5px 12px;font-weight:800;font-size:13px;margin-top:10px}
.ocs.ev8{grid-template-columns:repeat(4,1fr)}
.ocs.ev9{grid-template-columns:repeat(3,1fr)}
.disenos{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin:6px 0 12px}
.diseno{border:2px solid var(--borde);border-radius:14px;padding:0;overflow:hidden;cursor:pointer;background:#123a2f;color:#fff;font:800 11.5px Nunito,sans-serif;text-align:center}
.diseno .mini{display:block;aspect-ratio:400/440;width:100%}.diseno .mini svg{width:100%;height:100%;display:block}
.diseno span{display:block;padding:4px 3px 6px;background:rgba(0,0,0,.35);line-height:1.15}
.diseno.activo{border-color:var(--oro);box-shadow:0 0 0 3px rgba(242,193,78,.45)}
.musicas{display:flex;flex-wrap:wrap;gap:6px;margin:6px 0 12px}
.chip.mus{font-size:13px;padding:5px 6px 5px 12px}.chip.mus b{font-weight:800}.chip.mus .oir{border:0;background:var(--pino);color:#fff;border-radius:999px;padding:6px 10px;cursor:pointer;font:800 12px Nunito,sans-serif;margin-left:4px;white-space:nowrap}
.chip.mus .oir.sonando{background:var(--oro);color:#1a1200;animation:parpa 1.2s ease-in-out infinite}
.hero.claro{color:#2a2140}.hero.claro h1 em{color:#c2185b}.hero.claro:before,.hero[data-fx]:not([data-fx="nieve"]):after{display:none}
.hero.claro .cuenta div{background:rgba(255,255,255,.55);border-color:rgba(0,0,0,.08)}.hero.claro .cuenta b{color:#c2185b}
.hero.claro .nivel-chip{background:rgba(255,255,255,.5);border-color:rgba(0,0,0,.1)}
.hero.claro .acciones .btn-claro{color:#2a2140!important;border-color:rgba(0,0,0,.25)!important}.hero.claro .nota-op{color:#2a2140;background:rgba(255,255,255,.5)}
.esc2 .adorno{transform-origin:50% 50%}
.esc2 .adorno.fl{animation:flotaE 4.2s ease-in-out infinite}
.esc2 .adorno.pop{animation:popE .7s cubic-bezier(.2,1.5,.4,1) both, latido 3.2s 1s ease-in-out infinite}
.esc2 .adorno.luz{animation:parpa 1.6s ease-in-out infinite}
.esc2 .adorno.vela{animation:none}
.esc2 .adorno.sacude{animation:sacude .6s both}
@keyframes flotaE{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
@keyframes popE{from{transform:scale(0);opacity:0}}
@keyframes latido{0%,100%{transform:scale(1)}50%{transform:scale(1.06)}}
@keyframes parpa{0%,100%{opacity:1}50%{opacity:.35}}
.esc2 .tit,.esc2 .ven{animation:parpa 3s ease-in-out infinite}
.esc2 .llama{transform-box:fill-box;transform-origin:50% 100%;animation:llama .5s ease-in-out infinite alternate}.esc2 .llama.l2{animation-duration:.37s}
@keyframes llama{from{transform:scaleY(1) skewX(0)}to{transform:scaleY(1.12) skewX(3deg)}}
.esc2 .brilla{animation:parpa 4s ease-in-out infinite}
.esc2 .neon{animation:neon 5s infinite}@keyframes neon{0%,18%,22%,100%{opacity:1}20%{opacity:.4}}
.esc2 .camina{animation:camina 14s ease-in-out infinite alternate}@keyframes camina{from{transform:translateX(0)}to{transform:translateX(40px)}}
.esc2 .vuela{animation:vuela 9s ease-in-out infinite}@keyframes vuela{0%{transform:translate(-60px,20px)}50%{transform:translate(60px,-10px)}100%{transform:translate(-60px,20px)}}
.esc2 .pinata{transform-origin:200px 20px;animation:mece 3s ease-in-out infinite}@keyframes mece{0%,100%{transform:rotate(-6deg)}50%{transform:rotate(6deg)}}
.esc2 .alas{transform-box:fill-box;transform-origin:50% 50%;animation:alas .35s ease-in-out infinite alternate}@keyframes alas{to{transform:scaleX(.55)}}
.esc2 .nube{animation:nube 12s ease-in-out infinite alternate}@keyframes nube{to{transform:translateX(24px)}}
.esc2 .banderin{transform-box:fill-box;transform-origin:50% 0;animation:mece 3s ease-in-out infinite}
.esc2 .halo12{animation:parpa 1.4s ease-in-out infinite}
.esc2 .aguja{transform-origin:0 0;animation:gira 8s linear infinite}@keyframes gira{to{transform:rotate(360deg)}}
.esc2 .ventana{animation:parpa 6s ease-in-out infinite}
.esc2 .copa{transition:transform .4s}
.escena.abierto .esc2 .tapa-c{transform:translate(-30px,-40px) rotate(-30deg);transition:transform .8s}
@media (max-width:520px){.ocs.ev8{grid-template-columns:repeat(2,1fr)}.disenos{grid-template-columns:repeat(2,1fr)}}
.hero .grid2{align-items:start}
.hero .h-crear{white-space:nowrap;font-size:clamp(16px,2.9vw,38px);margin:0 0 6px}
@media (max-width:760px){.hero .h-crear{font-size:min(6.1vw,30px);margin:10px 0 4px;text-align:center}.hero:after{top:5px!important;right:8px!important;width:24px!important;height:24px!important}.hero .escena{max-width:min(100%,calc((100svh - 175px)*.909))}.hero .actividad{text-align:center}}
/* v21: titulo en dos renglones y album */
.h-arbol .h-nom{display:inline-block;white-space:nowrap;max-width:100%}
.alb{margin:14px auto 4px;max-width:520px}
.alb-t{margin:0 0 8px;font-weight:800;letter-spacing:.02em}
.alb-f{display:flex;flex-wrap:wrap;justify-content:center;gap:10px}
.alb-b{width:58px;height:58px;border-radius:50%;padding:0;border:3px solid var(--oro);overflow:hidden;background:#0003;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,.3);animation:albE .5s cubic-bezier(.3,1.5,.5,1) both}
.alb-b img{width:100%;height:100%;object-fit:cover;display:block}
.alb-b.cerrado img{filter:saturate(.85)}
@keyframes albE{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}
.alb-n{margin:8px 0 0;font-size:14px;opacity:.9}
.alb-lb{position:fixed;inset:0;z-index:300;background:rgba(6,14,11,.94);display:none;align-items:center;justify-content:center}
.alb-lb.ver{display:flex}
.alb-lb img{max-width:94vw;max-height:84vh;border-radius:14px;box-shadow:0 10px 40px rgba(0,0,0,.5)}
.alb-x,.alb-p,.alb-s{position:absolute;background:rgba(255,255,255,.14);color:#fff;border:0;border-radius:50%;width:46px;height:46px;font-size:28px;line-height:46px;cursor:pointer}
.alb-x{top:14px;right:14px}.alb-p{left:10px;top:50%;margin-top:-23px}.alb-s{right:10px;top:50%;margin-top:-23px}
.alb-c{position:absolute;top:24px;left:0;right:0;text-align:center;color:#fff;font-weight:800;opacity:.85;pointer-events:none}
.qr-c{display:flex;flex-direction:column;align-items:center;gap:12px;padding:16px;max-height:100vh;overflow:auto}.qr-c img{max-width:min(86vw,420px);max-height:70vh}.qr-c p{color:#fff;opacity:.8;font-size:13.5px;margin:0;text-align:center}
.pz-alb{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0}
.pz-ab{position:relative;width:62px;height:62px;border-radius:12px;overflow:hidden;background:#eee;display:flex;align-items:center;justify-content:center}
.pz-ab img{width:100%;height:100%;object-fit:cover}
.pz-ab button{position:absolute;top:2px;right:2px;width:22px;height:22px;border-radius:50%;border:0;background:rgba(0,0,0,.6);color:#fff;font-size:15px;line-height:22px;padding:0;cursor:pointer}
.pz-mas{border:2px dashed #b9b1a0;font-size:26px;color:#8a7f6a;cursor:pointer}
.av-esc{position:absolute;left:6px;top:6px;width:68px;height:68px;border-radius:50%;object-fit:cover;border:3px solid var(--oro);box-shadow:0 4px 14px rgba(0,0,0,.35);z-index:2;animation:flotaE 4s ease-in-out infinite}
.bienv{max-width:460px;margin:12px auto 0;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);border-radius:16px;padding:10px 14px}.bienv p{margin:0 0 6px;font-weight:700;font-size:15.5px}
.hero.claro .bienv{background:rgba(255,255,255,.55);border-color:rgba(0,0,0,.08)}
.bv-acc{display:flex;gap:8px;justify-content:center;align-items:center;flex-wrap:wrap}.bv-acc small{opacity:.85}
.rep{border:0;background:none;color:inherit;opacity:.65;font-size:12.5px;cursor:pointer;text-decoration:underline}
.pz{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px}.pz-n{margin:2px 0 8px;color:var(--gris);font-size:13.5px}
.pz textarea{width:100%;border:1.5px solid var(--borde);border-radius:12px;padding:10px;font:600 15px Nunito,sans-serif;margin-bottom:8px}
.pz-foto{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.av-p{width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--oro)}.av-v{display:inline-flex;width:64px;height:64px;border-radius:50%;background:#efe6cf;align-items:center;justify-content:center;font-size:28px}
.pz-voz{margin-bottom:8px;display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.adjuntos{border:1.5px dashed var(--borde);border-radius:14px;padding:10px 12px;margin:-4px 0 12px}
.musica{position:absolute;left:12px;top:12px;z-index:3;border:1px solid rgba(255,255,255,.3);background:rgba(0,0,0,.25);color:#fff;border-radius:999px;padding:7px 12px;font-weight:800;font-size:13px;cursor:pointer}
.pista{background:linear-gradient(135deg,#fff7e0,#ffeec2);border:1.5px dashed #e0b84a;border-radius:16px;padding:14px 16px;margin-top:10px;font-weight:800;animation:sube .4s both}
.emojis{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px}
.emojis label{cursor:pointer}.emojis input{position:absolute;opacity:0}
.emojis span{display:flex;width:40px;height:40px;align-items:center;justify-content:center;font-size:21px;border-radius:12px;border:1.5px solid var(--borde);background:#fff}
.emojis input:checked+span{border-color:var(--tinta);box-shadow:0 0 0 3px rgba(0,0,0,.08);transform:scale(1.08)}
.panel-comp{background:linear-gradient(135deg,#fffaf0,#fff3dc)}
.comp-grid{display:grid;grid-template-columns:200px 1fr;gap:16px;align-items:start}
.comp-prev img{width:100%;aspect-ratio:9/16;object-fit:cover;border-radius:14px;background:#123a2f;box-shadow:0 10px 24px rgba(0,0,0,.2);display:block}
.fondos{display:flex;gap:6px;justify-content:center;margin-top:8px}
.comp-acc{display:grid;gap:8px}
.redes{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-top:4px}
.red{display:flex;align-items:center;justify-content:center;border-radius:10px;padding:9px 4px;font-weight:800;font-size:12.5px;color:#fff;text-decoration:none}
.red.wa{background:#25D366}.red.fb{background:#1877F2}.red.x{background:#111}.red.tg{background:#229ED9}.red.th{background:#000}.red.ms{background:#a033ff}.red.sms{background:#34c759}.red.mail{background:#64706b}
.tips{font-size:13.5px;color:var(--gris);margin-top:12px;background:#fff;border-radius:12px;padding:10px 12px}
.desenvuelve{text-align:center;cursor:pointer;padding:10px 0}
.caja-g{width:150px;height:130px;margin:18px auto 0;position:relative;background:var(--c);border-radius:10px;box-shadow:0 14px 30px rgba(0,0,0,.25);animation:flota 2.6s ease-in-out infinite}
.caja-g:before{content:"";position:absolute;left:50%;top:0;bottom:0;width:20px;margin-left:-10px;background:#ffd166}
.tapa-g{position:absolute;left:-8px;right:-8px;top:-22px;height:30px;background:var(--c);border-radius:8px;filter:brightness(1.08);transition:transform .6s cubic-bezier(.3,1.4,.5,1)}
.tapa-g:after{content:"";position:absolute;left:50%;top:0;bottom:0;width:20px;margin-left:-10px;background:#ffd166}
.caja-g .emo{position:absolute;left:0;right:0;top:40px;font-size:44px;opacity:0;transition:all .5s}
.desenvuelve.abierto .tapa-g{transform:translateY(-30px) translateX(40px) rotate(18deg)}
.desenvuelve.abierto .caja-g{animation:none}
.desenvuelve.abierto .emo{opacity:1;top:20px}
.desenvuelve .toca{color:var(--gris);font-weight:800;margin-top:14px}
.desenvuelve.abierto .toca{display:none}
.msj-g{background:#fff;border-radius:16px;padding:16px;margin-top:12px;border-top:5px solid var(--rojo);animation:sube .4s both}
.msj-g p{white-space:pre-wrap;font-size:17px;margin:0 0 8px}
.actividad{font-weight:800;font-size:14px;opacity:.9;margin:10px 0 0;min-height:1em}
.buscar-cod{display:flex;gap:8px;max-width:420px;margin:12px auto 0}
.buscar-cod input{flex:1;min-width:0;border:1.5px solid var(--borde);border-radius:12px;padding:11px 12px;font-size:16px;text-transform:uppercase;letter-spacing:.1em}
@media (max-width:640px){.herr{grid-template-columns:1fr}.comp-grid{grid-template-columns:1fr}.comp-prev{max-width:200px;margin:0 auto}.redes{grid-template-columns:repeat(4,1fr)}}
.toast{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);background:var(--tinta);color:#fff;border-radius:12px;padding:12px 18px;font-weight:700;z-index:60;display:none;max-width:90vw;text-align:center}
.oculto{display:none!important}
.dueno-bar{background:var(--oro2);color:#3a2a00;padding:10px 16px;font-weight:800;font-size:14.5px;text-align:center}
@media (min-width:700px){.modal{align-items:center}.modal .caja-m{border-radius:22px}}
@media (max-width:760px){.hero:after{width:34px;height:34px;top:12px;right:12px}.grid2,.pasos{grid-template-columns:1fr}.hero{padding:26px 0 32px}.cuenta div{min-width:56px}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>
<header class="top"><a href="%%HOME%%" aria-label="UltraOfertas">%%LOGO%%</a><a class="mini" href="%%BASE%%">Crear mi árbol</a></header>
<div id="app"></div>
<div class="modal" id="m-regalo" role="dialog" aria-modal="true" aria-labelledby="m-regalo-t">
 <div class="caja-m">
  <h3 id="m-regalo-t">🎁 Deja un regalo con mensaje</h3>
  <p style="color:var(--gris);margin:0 0 14px">Tu mensaje queda envuelto bajo el árbol y se abre el <b class="j-abre"></b>. <span class="j-quien">Es secreto: solo el dueño del árbol lo podrá leer, y nadie antes de esa fecha.</span></p>
  <label class="campo"><span>1. Tu nombre</span><input id="r-de" maxlength="40" placeholder="Ej. Tu tía Lupe" autocomplete="name"></label>
  <label class="campo"><span>2. Tu mensaje</span><textarea id="r-msg" rows="5" maxlength="600" placeholder="Escribe algo bonito…"></textarea><small><span id="r-cont">0</span>/600 · Sin enlaces</small></label>
  <span style="font-weight:800;font-size:14.5px;display:block;margin-top:6px">3. Elige la etiqueta de tu regalo <small style="font-weight:600;color:var(--gris)">(opcional)</small></span>
  <div class="emojis" id="emojis"></div>
  <span style="font-weight:800;font-size:14.5px">4. Arma tu caja <small style="font-weight:600;color:var(--gris)">(opcional)</small></span>
  <div class="cj" id="cj"></div>
  <div id="r-reto"></div><div class="adjuntos"><span style="font-weight:800;font-size:14.5px;display:block;margin-bottom:6px">Agrega una foto, un video o tu voz (opcional)</span><label class="btn btn-claro btn-sm">📷 Foto<input type="file" accept="image/*" id="r-foto" hidden></label> <span id="r-foto-prev"></span> <label class="btn btn-claro btn-sm oculto" id="r-vid-b">🎬 Video<input type="file" accept="video/*" id="r-vid" hidden></label><div id="r-vid-prev" style="margin-top:6px"></div><div id="r-voz" style="margin-top:8px"></div><small style="display:block;color:var(--gris);margin-top:6px">Hasta 30 segundos de voz. También son secretas: solo se ven cuando se abre.</small></div>
  <div class="err" id="r-err"></div>
  <div class="acciones"><button class="btn btn-claro" data-cerrar>Cancelar</button><button class="btn btn-rojo" id="r-enviar">Envolver y dejar regalo</button></div>
 </div>
</div>
<div class="modal" id="m-tarjeta" role="dialog" aria-modal="true"><div class="caja-m"></div></div>
<div class="modal" id="m-abrir" role="dialog" aria-modal="true"><div class="caja-m"></div></div>
<div class="toast" id="toast"></div>
<footer class="pie"><div class="wrap">
 <p>Hecho con cariño por <a href="%%HOME%%">UltraOfertas.mx</a> · ofertas reales, revisadas todos los días.</p>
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
function api(op,datos,post){if(op==='crear'&&datos&&(typeof FIES!=='undefined'&&FIES[datos.ocasion])&&typeof datosBodaC==='function')Object.assign(datos,datosBodaC());
  var p=new URLSearchParams();p.set('action','uoarbol');p.set('op',op);
  for(var k in (datos||{})){p.set(k,datos[k])}
  if(C.codigo&&!p.has('acc')){var ta=accDe();if(ta)p.set('acc',ta)}
  if(p.get('clave')||p.get('pw')||p.get('acc'))post=true; /* v32: llaves y contraseñas nunca en la dirección (quedarían en registros) */
  var o=post?{method:'POST',body:p,headers:{'Content-Type':'application/x-www-form-urlencoded'}}:{};
  var u=C.ajax+(post?'':'?'+p.toString());
  return fetch(u,o).then(function(r){return r.json()}).catch(function(){return {ok:false,error:'Sin conexión. Intenta de nuevo.'}});
}
function guardaClave(cod,k){try{localStorage.setItem('uoarbol_'+cod,k)}catch(e){}}
function leeClave(cod){try{return localStorage.getItem('uoarbol_'+cod)||''}catch(e){return ''}}
/* ---------- Escena animada: árbol con estilos y niveles, esferas de los invitados, regalos 3D, nieve ---------- */
var COLS={rojo:['#e2483f','#a92a24','#ffd166'],verde:['#2fa36f','#1c6b48','#ffe08a'],azul:['#3f78e0','#2449a3','#ffd166'],dorado:['#f0b630','#b57f10','#e2483f'],morado:['#9156db','#5f2ea3','#ffe08a'],rosa:['#ec6fa6','#b23b72','#ffffff']};
var TEMAS={
  clasico:{n:'Clásico',a:['#4cc08a','#1d7a53'],b:['#43b47f','#18694a'],tronco:'#6b3f22',guir:'#f2c14e',sombra:'#0d3b28',nieve:0},
  nevado:{n:'Nevado',a:['#d9f0ec','#7fb8ad'],b:['#c8e6e0','#6aa79b'],tronco:'#6b4a33',guir:'#ffffff',sombra:'#2c5a52',nieve:1},
  dorado:{n:'Dorado',a:['#f6d77c','#c08d1f'],b:['#efcb62','#a97812'],tronco:'#5c3a1c',guir:'#fff3c4',sombra:'#5a3d05',nieve:0},
  rosa:{n:'Rosa',a:['#f7a8c9','#d0548c'],b:['#f294bb','#b9427a'],tronco:'#6b3f3a',guir:'#fff1f6',sombra:'#6d1f45',nieve:0},
  reyes:{n:'Reyes',a:['#9a6be0','#5b2ea6'],b:['#8b5bd6','#4a2391'],tronco:'#5a3a22',guir:'#f2c14e',sombra:'#2b1259',nieve:0,corona:1}
};
/* v15 (17 dic): un solo árbol con paleta de colores (antes: clásico, nevado, dorado y rosa como diseños aparte) */
var ACOL={pino:{n:'Pino',a:['#55655d','#25392f'],b:['#44554c','#213229'],guir:'#e9c46a',sombra:'#0f1713',nieve:0},
 salvia:{n:'Salvia',a:['#859688','#637967'],b:['#798c7c','#576a5b'],guir:'#e9c46a',sombra:'#283029',nieve:0},
 marino:{n:'Marino',a:['#555e70','#253048'],b:['#444d62','#212a3f'],guir:'#e9c46a',sombra:'#0f131d',nieve:0},
 vino:{n:'Vino',a:['#875a53','#652b23'],b:['#7b4942','#59261f'],guir:'#e9c46a',sombra:'#28110e',nieve:0},
 lino:{n:'Lino',a:['#e0dbce','#d7d1c0'],b:['#ddd7c9','#bdb8a9'],guir:'#c9a45a',sombra:'#56544d',nieve:0},
 ciruela:{n:'Ciruela',a:['#6f5e75','#46314e'],b:['#604e67','#3e2b45'],guir:'#e9c46a',sombra:'#1c141f',nieve:0},
 rosa:{n:'Rosa',a:['#c8a5a8','#b88c8f'],b:['#c29c9f','#a27b7e'],guir:'#ffffff',sombra:'#4a3839',nieve:0},
 petroleo:{n:'Petróleo',a:['#73969b','#4c787f'],b:['#658b91','#436a70'],guir:'#e9c46a',sombra:'#1e3033',nieve:0},
 lavanda:{n:'Lavanda',a:['#ada8c5','#9690b5'],b:['#a5a0bf','#847f9f'],guir:'#ffffff',sombra:'#3c3a48',nieve:0},
 bosque:{n:'Bosque',a:['#628673','#36644c'],b:['#527a65','#305843'],guir:'#e9c46a',sombra:'#16281e',nieve:0},
 nieve:{n:'Nieve',a:['#eaecec','#e4e7e6'],b:['#e8eaea','#c9cbca'],guir:'#c9a45a',sombra:'#5b5c5c',nieve:1},
 arena:{n:'Arena',a:['#c1b18e','#af9b6e'],b:['#baa982','#9a8861'],guir:'#ffffff',sombra:'#463e2c',nieve:0},
 cielo:{n:'Cielo',a:['#b6c8d3','#a1b9c7'],b:['#aec3cf','#8ea3af'],guir:'#ffffff',sombra:'#404a50',nieve:0},
 carbon:{n:'Carbón',a:['#565552','#262521'],b:['#444440','#21211d'],guir:'#e9c46a',sombra:'#0f0f0d',nieve:0}};
/* v18: colores de antes que ya estan guardados en arboles -> su tono nuevo */
var ACOL_ANT={nevado:'nieve',dorado:'arena',rojo:'vino',morado:'ciruela',azul:'marino',turquesa:'petroleo',plata:'nieve',negro:'carbon',champana:'lino'};
function acN(k){return ACOL_ANT[k]||k}
function temaDe(tema,ac){var T=TEMAS[tema]||TEMAS.clasico;ac=acN(ac);if(ac&&ACOL[ac]){var o={};for(var k in T)o[k]=T[k];var c=ACOL[ac];['a','b','guir','sombra','nieve'].forEach(function(k){o[k]=c[k]});return o}return T}
function acDe(tema){try{return (typeof estado!=='undefined'&&estado&&estado.tema===tema)?(estiloDe(estado).ac||''):''}catch(_){return ''}}
function acolHTML(sel,attr){sel=acN(sel);return '<div class="acol">'+Object.keys(ACOL).map(function(k){var c=ACOL[k];return '<button type="button" class="ac'+(sel===k?' on':'')+'" '+attr+'="'+k+'" aria-label="'+c.n+'"><i style="background:linear-gradient(135deg,'+c.a[0]+','+c.a[1]+')"></i><span>'+c.n+'</span></button>'}).join('')+'</div>'}
var EMOJIS=['🎁','❤️','⭐','🎄','⛄','🦌','🎅','👑','✨','🦄','🌸','🐶','🐱','⚽','🎮','🍫'];
function nivelDe(n){return n>=20?4:n>=10?3:n>=5?2:1}
function rnd(i){var x=Math.sin(i*9301+49297)*233280;return x-Math.floor(x)}
function slotsRegalos(n){
  var filas=[{y:404,s:1,xs:[200,150,250,104,296,62,338]},{y:388,s:.86,xs:[176,226,128,272,86,314]},{y:374,s:.74,xs:[200,154,246,112,288]},{y:362,s:.64,xs:[178,222,136,264]}];
  var out=[];filas.forEach(function(f,fi){f.xs.forEach(function(x){out.push({x:x,y:f.y,s:f.s,f:fi})})});
  return out.slice(0,Math.max(0,n));
}
/* lugares para las esferas de los invitados, sobre las capas del árbol */
var HUECOS=[[200,92],[182,128],[222,140],[160,176],[204,186],[246,172],[140,224],[184,232],[230,226],[268,236],[124,276],[166,290],[208,282],[252,290],[288,282],[104,330],[146,342],[190,336],[234,344],[276,334],[312,346],[128,362],[262,364],[200,362]];
function regaloSVG(g,i,sl,extra){
  var k=cajaDe(g);if(k)return '<g class="regalo'+(extra||'')+'" data-i="'+i+'" tabindex="0" role="button" aria-label="Un regalo" style="--d:'+(i*70)+'ms"><g class="regalo-in">'+cajaSVG(k,sl.x,sl.y,sl.s,i)+'</g></g>';
  var c=COLS[g.icono]||COLS.rojo,w=(38+rnd(i)*16)*sl.s,h=(30+rnd(i+7)*18)*sl.s,x=sl.x-w/2,y=sl.y-h,t=Math.max(5,h*.22);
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
var SVGN=0;
function escenaSVG(regalos,opt){opt=opt||{};regalos=regalos||[];if(ESC[opt.tema])return escenaNueva(regalos,opt);var k=++SVGN;return escenaArbol(regalos,opt).replace(/(id="|url\(#)(t1|t2|halo|suelo|brillo)(?=["\)])/g,'$1$2_'+k)}
function escenaArbol(regalos,opt){
  opt=opt||{};regalos=regalos||[];
  var T=temaDe(opt.tema,opt.ac!=null?opt.ac:acDe(opt.tema)),AD=opt.ad||adAct(opt.tema),n=regalos.length,nv=nivelDe(n),max=22,vis=regalos.slice(0,max);
  var guir=[[[150,138],[250,150]],[[128,196],[272,210]],[[104,256],[296,272]],[[84,318],[316,332]]],luces='',k=0,lc=LUCES[AD.lu].c;
  if(lc.length)guir.forEach(function(gr,gi){var m=6+gi*2+(nv>=3?4:0);for(var j=0;j<=m;j++){var t=j/m,x=gr[0][0]+(gr[1][0]-gr[0][0])*t,y=gr[0][1]+(gr[1][1]-gr[0][1])*t+Math.sin(t*Math.PI)*14;
    luces+='<circle class="bombilla" cx="'+x.toFixed(1)+'" cy="'+y.toFixed(1)+'" r="'+(nv>=3?3.6:4.2)+'" fill="'+lc[k%lc.length]+'" style="animation-delay:'+((k*137)%1600)+'ms"/>';k++}});
  var bolas='',bp=[[176,178,'#e2483f'],[230,236,'#f0b630'],[150,290,'#3f78e0'],[262,300,'#e2483f'],[196,330,'#9156db'],[214,120,'#3f78e0'],[124,244,'#f0b630'],[284,250,'#ec6fa6'],[110,352,'#2fa36f'],[296,360,'#f0b630']];
  var BC=BOLAS[AD.bo].c;if(!opt.sinBolas&&BC.length){bp.forEach(function(b,i){var bc=BC[i%BC.length];bolas+='<g class="bola" style="animation-delay:'+(i*300)+'ms"><line x1="'+b[0]+'" y1="'+(b[1]-14)+'" x2="'+b[0]+'" y2="'+(b[1]-8)+'" stroke="#d8c48a" stroke-width="1.4"/>'+(AD.bo==='an'?'<path d="M'+b[0]+' '+(b[1]-9)+' c8 5 9 12 0 19 c-9 -7 -8 -14 0 -19z" fill="'+bc+'"/><path d="M'+b[0]+' '+(b[1]-9)+' v19" stroke="#fff" stroke-opacity=".45"/>':'<circle cx="'+b[0]+'" cy="'+b[1]+'" r="8.5" fill="'+bc+'"/>'+(AD.bo==='ce'?'':'<circle cx="'+(b[0]-2.8)+'" cy="'+(b[1]-3)+'" r="2.6" fill="#fff" opacity=".7"/>'))+'</g>'})}
  /* una esfera con emoji por cada regalo (la etiqueta que eligió el invitado) */
  var adornos='';vis.slice(0,HUECOS.length).forEach(function(g,i){var p=HUECOS[i],c=colDe(g);
    adornos+='<g class="adorno" data-i="'+i+'" style="animation-delay:'+((i*411)%2400)+'ms"><line x1="'+p[0]+'" y1="'+(p[1]-17)+'" x2="'+p[0]+'" y2="'+(p[1]-10)+'" stroke="#e8d9a8" stroke-width="1.3"/><circle cx="'+p[0]+'" cy="'+p[1]+'" r="10.5" fill="'+c+'" stroke="#fff" stroke-opacity=".55" stroke-width="1.2"/><text x="'+p[0]+'" y="'+(p[1]+4.6)+'" text-anchor="middle" font-size="12">'+esc(g.emoji||'🎁')+'</text></g>'});
  var todos=slotsRegalos(max),reg='';
  var porY=vis.map(function(g,i){return {g:g,i:i,s:todos[i]}}).sort(function(a,b){return b.s.f-a.s.f});
  porY.forEach(function(o){reg+=regaloSVG(o.g,o.i,o.s,(opt.nuevos&&o.i>=vis.length-opt.nuevos)?' nuevo':'')});
  var mas=n>max?'<g><rect x="318" y="392" width="64" height="26" rx="13" fill="rgba(0,0,0,.45)"/><text x="350" y="410" text-anchor="middle" fill="#fff" font-size="14" font-weight="800" font-family="Nunito,sans-serif">+'+(n-max)+'</text></g>':'';
  function capa(yTop,yBot,w,cl,cd){var l=200-w,r=200+w,ond='';var m=7;for(var j=0;j<m;j++){var x1=r-(2*w)*(j/m),x2=r-(2*w)*((j+1)/m),xm=(x1+x2)/2;ond+=' Q '+xm.toFixed(1)+' '+(yBot+12)+' '+x2.toFixed(1)+' '+yBot}
    return '<path d="M 200 '+yTop+' C '+(200+w*.35)+' '+(yTop+(yBot-yTop)*.45)+' '+(r-6)+' '+(yBot-14)+' '+r+' '+yBot+ond+' C '+(l+6)+' '+(yBot-14)+' '+(200-w*.35)+' '+(yTop+(yBot-yTop)*.45)+' 200 '+yTop+' Z" fill="url(#'+cl+')"/>'+
      '<path d="M 200 '+yTop+' C '+(200-w*.35)+' '+(yTop+(yBot-yTop)*.45)+' '+(l+6)+' '+(yBot-14)+' '+l+' '+yBot+' L 200 '+(yBot+6)+' Z" fill="'+cd+'" opacity=".22"/>'}
  var nieveR=(T.nieve||nv>=2)?'<g class="nieve-ramas" fill="#fff" opacity=".9"><path d="M60 370 q20 -6 40 0 q-20 4 -40 0z"/><path d="M300 372 q22 -6 40 0 q-22 4 -40 0z"/><path d="M90 310 q18 -5 36 0 q-18 4 -36 0z"/><path d="M276 312 q18 -5 36 0 q-18 4 -36 0z"/><path d="M118 250 q15 -4 30 0 q-15 3 -30 0z"/><path d="M254 252 q15 -4 30 0 q-15 3 -30 0z"/><path d="M150 190 q12 -4 24 0 q-12 3 -24 0z"/><path d="M228 192 q12 -4 24 0 q-12 3 -24 0z"/></g>':'';
  var brillos='';if(nv>=3){[[70,200],[330,180],[60,300],[342,280],[110,120],[292,110],[40,380],[360,370]].forEach(function(p,i){brillos+='<path class="destello" style="animation-delay:'+(i*350)+'ms" d="M'+p[0]+' '+(p[1]-7)+' L'+(p[0]+2)+' '+(p[1]-2)+' L'+(p[0]+7)+' '+p[1]+' L'+(p[0]+2)+' '+(p[1]+2)+' L'+p[0]+' '+(p[1]+7)+' L'+(p[0]-2)+' '+(p[1]+2)+' L'+(p[0]-7)+' '+p[1]+' L'+(p[0]-2)+' '+(p[1]-2)+'Z" fill="#fff6c8"/>'})}
  var punta=puntaSVG(AD);
    '<path d="M200 8 l6.6 14.4 15.8 1.8 -11.8 10.6 3.4 15.6 -14 -8.2 -14 8.2 3.4 -15.6 -11.8 -10.6 15.8 -1.8z" fill="#ffd36b" stroke="#fff3c4" stroke-width="1.2"/>';
  return '<svg xmlns="http://www.w3.org/2000/svg" class="escena-svg nivel-'+nv+'" viewBox="0 0 400 440" width="400" height="440" role="img" aria-label="Árbol con '+n+' regalos">'+
  '<defs><linearGradient id="t1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'+T.a[0]+'"/><stop offset="1" stop-color="'+T.a[1]+'"/></linearGradient>'+
  '<linearGradient id="t2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'+T.b[0]+'"/><stop offset="1" stop-color="'+T.b[1]+'"/></linearGradient>'+
  '<radialGradient id="halo" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#fff6c8" stop-opacity=".95"/><stop offset=".35" stop-color="#ffd36b" stop-opacity=".45"/><stop offset="1" stop-color="#ffd36b" stop-opacity="0"/></radialGradient>'+
  '<radialGradient id="suelo" cx="50%" cy="0%" r="70%"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#cfe3ea"/></radialGradient>'+
  '<filter id="brillo" x="-80%" y="-80%" width="260%" height="260%"><feGaussianBlur stdDeviation="2.6" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter></defs>'+
  brillos+'<ellipse cx="200" cy="410" rx="190" ry="26" fill="url(#suelo)" opacity=".9"/>'+
  '<g class="arbol-mece">'+
   '<rect x="186" y="352" width="28" height="44" rx="5" fill="'+T.tronco+'"/><rect x="186" y="352" width="10" height="44" fill="#000" opacity=".15"/>'+
   capa(196,372,150,'t2',T.sombra)+capa(150,312,124,'t1',T.sombra)+capa(104,252,98,'t2',T.sombra)+capa(62,192,72,'t1',T.sombra)+capa(34,134,46,'t2',T.sombra)+nieveR+
   guir.map(function(gr){return '<path d="M '+gr[0][0]+' '+gr[0][1]+' Q 200 '+((gr[0][1]+gr[1][1])/2+28)+' '+gr[1][0]+' '+gr[1][1]+'" stroke="'+T.guir+'" stroke-width="2.4" fill="none" stroke-dasharray="1 5" stroke-linecap="round" opacity=".9"/>'}).join('')+
   bolas+adornos+'<g filter="url(#brillo)">'+luces+'</g>'+
   '<g class="estrella'+(nv>=4?' grande':'')+'"><circle cx="200" cy="30" r="'+(nv>=4?54:40)+'" fill="url(#halo)" class="halo"/><g class="rayos" stroke="#fff1b8" stroke-width="1.6" stroke-linecap="round" opacity=".8"><line x1="200" y1="-8" x2="200" y2="2"/><line x1="200" y1="58" x2="200" y2="68"/><line x1="162" y1="30" x2="172" y2="30"/><line x1="228" y1="30" x2="238" y2="30"/><line x1="174" y1="4" x2="180" y2="10"/><line x1="220" y1="50" x2="226" y2="56"/><line x1="226" y1="4" x2="220" y2="10"/><line x1="174" y1="56" x2="180" y2="50"/></g>'+punta+'</g>'+
  '</g>'+reg+mas+'</svg>';
}
function escenaJS(contenedor,opt){
  opt=opt||{};if(!contenedor)return;contenedor._opt=opt;
  var svg=contenedor.querySelector('svg');
  contenedor.addEventListener('click',function(e){var g=e.target.closest('.regalo,.adorno');if(!g)return;
    var reg=g.classList.contains('adorno')?contenedor.querySelector('.regalo[data-i="'+g.getAttribute('data-i')+'"]'):g;
    [g,reg].forEach(function(x){if(!x)return;x.classList.remove('sacude');void x.getBBox();x.classList.add('sacude')});
    SON.cascabel();if(opt.alTocar)opt.alTocar(g,+g.getAttribute('data-i'),e)});
  contenedor.addEventListener('keydown',function(e){if((e.key==='Enter'||e.key===' ')&&e.target.closest('.regalo')){e.preventDefault();e.target.dispatchEvent(new MouseEvent('click',{bubbles:true}))}});
  var hero=contenedor.closest('.hero')||contenedor;
  function mueve(x){if(!svg)return;var r=hero.getBoundingClientRect(),dx=((x-r.left)/r.width-.5);svg.style.transform='perspective(800px) rotateY('+(dx*8).toFixed(2)+'deg)';NIEVE.viento=dx*1.6}
  hero.addEventListener('pointermove',function(e){mueve(e.clientX)});
  hero.addEventListener('pointerleave',function(){if(svg)svg.style.transform='';NIEVE.viento=0});
}
var NIEVE={viento:0,fx:'nieve',fuego:null};
function nieveCanvas(el,fx){
  if(!el)return;NIEVE.fx=fx||'nieve';var cv=document.createElement('canvas');cv.className='nieve-cv';el.appendChild(cv);var cx=cv.getContext('2d'),W,H,dpr=Math.min(2,window.devicePixelRatio||1),ps=[],fu=[],tipo='';
  var CS=['#ffd166','#ff6b9a','#7ae1ff','#b18cff','#9dffb0','#ffffff'];
  function tam(){W=el.clientWidth;H=el.clientHeight;cv.width=W*dpr;cv.height=H*dpr;cx.setTransform(dpr,0,0,dpr,0,0)}
  tam();window.addEventListener('resize',tam);
  function arma(){tipo=NIEVE.fx;ps=[];if(tipo==='nada')return;var n=Math.round(Math.min(tipo==='nieve'?140:70,W*H/(tipo==='nieve'?6500:11000)));
    for(var i=0;i<n;i++){var z=Math.random();ps.push({x:Math.random()*W,y:Math.random()*H,z:z,r:.8+z*2.6,v:.25+z*1.1,f:Math.random()*6.28,c:CS[i%6],a:Math.random()*6.28})}}
  arma();
  NIEVE.fuego=function(x,y,n){var c1=CS[Math.floor(Math.random()*6)],c2=CS[Math.floor(Math.random()*6)];for(var i=0;i<(n||60);i++){var a=Math.random()*6.283,v=1+Math.random()*3.4;fu.push({x:x,y:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v,l:60+Math.random()*25,L:85,c:i%2?c1:c2})}};
  var hero=el.closest('.hero');if(hero)hero.addEventListener('click',function(e){if(NIEVE.fx!=='fuegos'||e.target.closest('button,a,input,.adorno,.regalo,select,label'))return;var r=el.getBoundingClientRect();NIEVE.fuego(e.clientX-r.left,e.clientY-r.top);if(SON.permitido()){SON.nota(660,0,.2,.04);SON.nota(1320,.08,.3,.03)}});
  if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches){ps.forEach(function(p){cx.beginPath();cx.fillStyle='rgba(255,255,255,'+(.35+p.z*.5)+')';cx.arc(p.x,p.y,p.r,0,6.28);cx.fill()});return}
  var vis=true;if('IntersectionObserver' in window){new IntersectionObserver(function(en){vis=en[0].isIntersecting}).observe(el)}
  function corazon(x,y,s){cx.beginPath();cx.moveTo(x,y+s*.9);cx.bezierCurveTo(x-s*1.3,y+s*.1,x-s*.9,y-s*.9,x,y-s*.35);cx.bezierCurveTo(x+s*.9,y-s*.9,x+s*1.3,y+s*.1,x,y+s*.9);cx.fill()}
  (function paso(){requestAnimationFrame(paso);if(!vis||document.hidden)return;if(tipo!==NIEVE.fx)arma();cx.clearRect(0,0,W,H);
    for(var i=0;i<ps.length;i++){var p=ps[i];p.f+=.012;
      if(tipo==='nieve'){p.y+=p.v;p.x+=Math.sin(p.f)*.35*p.z+NIEVE.viento*p.z;if(p.y>H+5){p.y=-5;p.x=Math.random()*W}cx.beginPath();cx.fillStyle='rgba(255,255,255,'+(.3+p.z*.6)+')';cx.arc(p.x,p.y,p.r,0,6.28);cx.fill()}
      else if(tipo==='chispas'||tipo==='corazones'){p.y-=p.v*.6;p.x+=Math.sin(p.f)*.4;if(p.y<-8){p.y=H+8;p.x=Math.random()*W}cx.globalAlpha=.25+p.z*.55;
        if(tipo==='corazones'){cx.fillStyle=i%3?'#ffb3cf':'#ffffff';corazon(p.x,p.y,2+p.z*4)}else{cx.fillStyle=i%2?'#ffd166':'#fff3c4';cx.beginPath();cx.arc(p.x,p.y,p.r*.7,0,6.28);cx.fill()}cx.globalAlpha=1}
      else if(tipo==='confeti'||tipo==='petalos'){p.y+=p.v*.7;p.x+=Math.sin(p.f*2)*.6;p.a+=.03;if(p.y>H+8){p.y=-8;p.x=Math.random()*W}cx.save();cx.translate(p.x,p.y);cx.rotate(p.a);cx.globalAlpha=.55+p.z*.4;
        if(tipo==='petalos'){cx.fillStyle=['#ffb3cf','#ffd6e5','#fff0f5','#f8a5c2'][i%4];cx.beginPath();cx.ellipse(0,0,p.r*1.6,p.r*.8,0,0,6.28);cx.fill()}else{cx.fillStyle=p.c;cx.fillRect(-p.r,-p.r*.5,p.r*2.2,p.r)}cx.restore();cx.globalAlpha=1}
      else{var al=.25+.6*Math.abs(Math.sin(p.f*2+p.a));cx.fillStyle='rgba(255,255,240,'+al+')';cx.beginPath();cx.arc(p.x,p.y,p.r*.55,0,6.28);cx.fill()}}
    if(tipo==='fuegos'&&Math.random()<.008)NIEVE.fuego(W*(.15+Math.random()*.7),H*(.08+Math.random()*.3),40);
    for(var j=fu.length-1;j>=0;j--){var q=fu[j];q.vy+=.045;q.vx*=.985;q.vy*=.985;q.x+=q.vx;q.y+=q.vy;q.l--;if(q.l<=0){fu.splice(j,1);continue}cx.globalAlpha=Math.min(1,q.l/(q.L*.5));cx.fillStyle=q.c;cx.beginPath();cx.arc(q.x,q.y,1.8,0,6.28);cx.fill()}cx.globalAlpha=1})();
}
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
  setTimeout(function(){b.classList.add('fuera');setTimeout(function(){b.remove()},400)},2400);
}
/* ---------- Sonidos: cascabel al tocar y villancico opcional (Noche de paz, 1818, dominio público) ---------- */
var SON={ctx:null,on:false,tm:null,
  ac:function(){if(!this.ctx){var A=window.AudioContext||window.webkitAudioContext;if(!A)return null;this.ctx=new A()}if(this.ctx.state==='suspended')this.ctx.resume();return this.ctx},
  nota:function(f,t,d,v){var c=this.ac();if(!c)return;var o=c.createOscillator(),g=c.createGain(),o2=c.createOscillator(),g2=c.createGain();o.type='sine';o2.type='sine';o.frequency.value=f;o2.frequency.value=f*2.01;
    g.gain.setValueAtTime(0,c.currentTime+t);g.gain.linearRampToValueAtTime(v,c.currentTime+t+.02);g.gain.exponentialRampToValueAtTime(.0008,c.currentTime+t+d);
    g2.gain.setValueAtTime(0,c.currentTime+t);g2.gain.linearRampToValueAtTime(v*.25,c.currentTime+t+.02);g2.gain.exponentialRampToValueAtTime(.0008,c.currentTime+t+d*.6);
    o.connect(g).connect(c.destination);o2.connect(g2).connect(c.destination);o.start(c.currentTime+t);o2.start(c.currentTime+t);o.stop(c.currentTime+t+d+.05);o2.stop(c.currentTime+t+d+.05)},
  cascabel:function(){if(!this.permitido())return;var s=this;[1568,2093,1760,2349].forEach(function(f,i){s.nota(f,i*.05,.35,.05)})},
  permitido:function(){try{return localStorage.getItem('uoarbol_mudo')!=='1'}catch(e){return true}},
  musica:function(){var s=this;if(s.on){s.on=false;clearTimeout(s.tm);return false}s.on=true;
    /* Noche de paz (Franz Gruber, 1818) */
    var m=[[392,1.5],[440,.5],[392,1],[330,3],[392,1.5],[440,.5],[392,1],[330,3],[587,2],[587,1],[494,3],[523,2],[523,1],[392,3],[440,2],[440,1],[523,1.5],[494,.5],[440,1],[392,1.5],[440,.5],[392,1],[330,3],[440,2],[440,1],[523,1.5],[494,.5],[440,1],[392,1.5],[440,.5],[392,1],[330,3],[587,2],[587,1],[698,1.5],[587,.5],[494,1],[523,3],[659,3],[523,1],[392,1],[330,1],[392,1.5],[349,.5],[294,1],[262,4]];
    var b=.42;function vuelta(){if(!s.on)return;var t=0;m.forEach(function(x){s.nota(x[0],t,x[1]*b*1.6,.06);t+=x[1]*b});s.tm=setTimeout(vuelta,(t+1.5)*1000)}vuelta();return true}
};

/* ---------- Eventos, diseños y música (v5) ---------- */
var EVENTOS={
  navidad:{n:'Navidad',e:'🎄',f:'25 de diciembre',d:['clasico','nv-chimenea','nv-casita','nv-trineo'],m:['nochepaz','jingle','wewish','deck']},
  anionuevo:{n:'Año Nuevo',e:'🎆',f:'31 dic → 1 de enero',d:['an-globos','an-bola','an-brindis','an-uvas'],m:['auld','alegria','turca','canon']},
  reyes:{n:'Día de Reyes',e:'👑',f:'6 de enero',d:['re-rosca','re-camellos','re-zapatos','reyes'],m:['adeste','hark','joy','tannen']},
  cumple:{n:'Cumpleaños',e:'🎂',f:'tú eliges el día',fecha:1,d:['cu-pastel','cu-globos','cu-pinata','cu-cupcakes'],m:['hbd','cucaracha','minueto','turca']},
  boda:{n:'Boda',e:'💍',f:'tú eliges el día',fecha:1,d:['bo-pastel','bo-arco','bo-anillos','bo-palomas'],m:['nupcial','canon','elisa','minueto']},
  xv:{n:'XV años',e:'👑',f:'tú eliges el día',fecha:1,d:['xv-corona','xv-vestido','xv-pastel','xv-mariposas'],m:['danubio','mananitas','canon','elisa']},
  bshower:{n:'Baby shower',e:'🍼',f:'tú eliges el día',fecha:1,d:['bs-nubes','bs-osita','bs-biberon','bs-ropita'],m:['brahms','estrellita','minueto','canon']},
  bautizo:{n:'Bautizo',e:'🕊️',f:'tú eliges el día',fecha:1,d:['ba-palomas','ba-concha','ba-vela','ba-angel'],m:['canon','brahms','elisa','minueto']},
  comunion:{n:'Primera comunión',e:'⛪',f:'tú eliges el día',fecha:1,d:['co-caliz','co-espigas','co-paloma','co-rosas'],m:['canon','elisa','minueto','brahms']},
  revela:{n:'Revelación de género',e:'🎈',f:'tú eliges el día',fecha:1,d:['rg-globo','rg-votos','rg-confeti','rg-huellas'],m:['estrellita','alegria','turca','brahms']},
  aniversario:{n:'Aniversario',e:'💞',f:'tú eliges el día',fecha:1,d:['av-corazones','av-copas','av-fotos','av-arbol'],m:['nupcial','canon','elisa','minueto']},
  amor:{n:'Amor y Amistad',e:'💌',f:'14 de febrero',d:['am-frasco','am-cartas','am-globo','am-arbol'],m:['alegria','canon','elisa','minueto']},
  mama:{n:'Día de las Madres',e:'💐',f:'10 de mayo',d:['ma-ramo','ma-jardin','ma-corazon','ma-mariposas'],m:['brahms','elisa','minueto','canon']},
  nino:{n:'Día del Niño',e:'🧒',f:'30 de abril',d:['cu-pinata','cu-globos','fe-caja','fe-estrellas'],m:['estrellita','cucaracha','turca','alegria']},
  papa:{n:'Día del Padre',e:'👔',f:'tercer domingo de junio',d:['gr-trofeo','fe-estrellas','fe-caja','cu-globos'],m:['cucaracha','canon','elisa','turca']},
  grad:{n:'Graduación',e:'🎓',f:'tú eliges el día',fecha:1,d:['gr-birretes','gr-pizarron','gr-cohete','gr-trofeo'],m:['alegria','turca','joy','minueto']},
  fecha:{n:'Otra fecha',e:'🎁',f:'aniversario, despedida…',fecha:1,d:['fe-estrellas','fe-caja','cu-globos','cu-pastel'],m:['hbd','alegria','canon','cucaracha']},
  memoria:{n:'En memoria',e:'🕯️',f:'siempre abierto',d:['me-velas','me-cielo','me-flores','me-arbol'],m:['canon','elisa','brahms','minueto']}
};
/* v55 (28 dic 2026): lo que sigue va primero y ya elegido; cuando llega su día, pasa solo al siguiente. Si faltan más de 60 días, primero los eventos de todo el año. */
var EV_DIA={navidad:[12,25],anionuevo:[1,1],reyes:[1,6],amor:[2,14],nino:[4,30],mama:[5,10],papa:0};
function evFalta(k){if(!(k in EV_DIA))return 999;var h=new Date(),y=h.getFullYear(),f=function(a){if(EV_DIA[k])return new Date(a,EV_DIA[k][0]-1,EV_DIA[k][1]);var d=new Date(a,5,1);return new Date(a,5,1+(7-d.getDay())%7+14)},d=f(y);if(d<=h)d=f(y+1);return Math.ceil((d-h)/864e5)}
var EV_FIJOS=Object.keys(EV_DIA).sort(function(a,b){return evFalta(a)-evFalta(b)}),EV_CERCA=EV_FIJOS.filter(function(k){return evFalta(k)<=60});
var EV_ORDEN=EV_CERCA.concat(['cumple','boda','xv','bshower','revela','bautizo','comunion','aniversario'],EV_FIJOS.filter(function(k){return EV_CERCA.indexOf(k)<0}),['grad','fecha']);
function evCuando(k,i){var n=evFalta(k);return i===0&&n<=60?(n===1?'¡es mañana!':'faltan '+n+' días'):EVENTOS[k].f}
var EV_PARA={navidad:'Navidad',anionuevo:'Año Nuevo',reyes:'el Día de Reyes',amor:'San Valentín',nino:'el Día del Niño',mama:'mamá',papa:'papá',cumple:'tu cumpleaños',boda:'tu boda',xv:'tus XV años',bshower:'tu baby shower',revela:'¿niño o niña?',bautizo:'su bautizo',comunion:'su comunión',aniversario:'su aniversario',grad:'tu graduación',fecha:'lo que quieras'};
function evOfrece(k){return FIES_[k]?'Invitaciones con confirmación, QR para las mesas, fotos, videos y mesa de regalos':'Mensajes secretos, invitaciones con confirmación y tu lista de deseos'}
var FIES_={boda:1,xv:1,bshower:1,bautizo:1,comunion:1,revela:1,aniversario:1};
/* v56: la portada enseña un evento tras otro (primero lo que sigue en el calendario) hasta que la persona elige */
function evRonda(){var a=EV_CERCA.slice(),b=['boda','cumple','bshower','xv','grad','bautizo','aniversario','revela','comunion'].concat(EV_FIJOS.filter(function(k){return EV_CERCA.indexOf(k)<0})),o=[];while(a.length||b.length){if(a.length)o.push(a.shift());o=o.concat(b.splice(0,2))}return o}
function evLista(){var N={navidad:'Navidad',anionuevo:'Año Nuevo',reyes:'Reyes',amor:'el Día del Amor y la Amistad',nino:'el Día del Niño',mama:'el Día de las Madres',papa:'el Día del Padre'};return EV_FIJOS.slice(0,3).map(function(k){return N[k]}).join(', ')}
function evDe(r){return EVENTOS[r&&r.ocasion]||EVENTOS.navidad}
function esArbol(t){return !!TEMAS[t]}
/* ---- canciones: melodías de dominio público, tocadas por el propio navegador ---- */
var CANCIONES={
  danubio:{n:'El Danubio azul (vals)',b:.34,m:'D4 D4 F#4 A4:2 A5:.5 A5:1.5 F#5:.5 F#5:1.5 D4 D4 F#4 A4:2 A5:.5 A5:1.5 G5:.5 G5:1.5 C#4 C#4 E4 B4:2 B5:.5 B5:1.5 G5:.5 G5:1.5 C#4 C#4 E4 B4:2 B5:.5 B5:1.5 F#5:.5 F#5:1.5 D4 D4 F#4 A4 D5:2 D6:.5 D6:1.5 A5:.5 A5:1.5 D4 D4 F#4 A4 D5:2 D6:.5 D6:1.5 B5:.5 B5:1.5 E4 E4 G4 B4:2 G5 F#5 E5:2 B4 A4 D5:3'},
  mananitas:{n:'Las mañanitas',b:.36,m:'G4:.5 G4:.5 C5 C5 C5:.5 E5:.5 D5 C5 B4 C5:.5 D5:1.5 G4:.5 G4:.5 B4 B4 B4:.5 D5:.5 C5 B4 A4 B4:.5 C5:1.5 E5:.5 E5:.5 G5 G5 F5:.5 E5:.5 D5 E5 F5 E5:.5 D5:1.5 C5:.5 C5:.5 E5 D5 C5:.5 B4:.5 A4 B4 C5:3'},
  nochepaz:{n:'Noche de paz',b:.42,m:'G4:1.5 A4:.5 G4 E4:3 G4:1.5 A4:.5 G4 E4:3 D5:2 D5 B4:3 C5:2 C5 G4:3 A4:2 A4 C5:1.5 B4:.5 A4 G4:1.5 A4:.5 G4 E4:3 A4:2 A4 C5:1.5 B4:.5 A4 G4:1.5 A4:.5 G4 E4:3 D5:2 D5 F5:1.5 D5:.5 B4 C5:3 E5:3 C5 G4 E4 G4:1.5 F4:.5 D4 C4:4'},
  jingle:{n:'Jingle Bells',b:.3,m:'E5 E5 E5:2 E5 E5 E5:2 E5 G5 C5:1.5 D5:.5 E5:4 F5 F5 F5:1.5 F5:.5 F5 E5 E5 E5:.5 E5:.5 E5 D5 D5 E5 D5:2 G5:2 E5 E5 E5:2 E5 E5 E5:2 E5 G5 C5:1.5 D5:.5 E5:4 F5 F5 F5:1.5 F5:.5 F5 E5 E5 E5:.5 E5:.5 G5 G5 F5 D5 C5:4'},
  wewish:{n:'Les deseamos feliz Navidad',b:.36,m:'D4 G4 G4:.5 A4:.5 G4:.5 F#4:.5 E4 E4 E4 A4 A4:.5 B4:.5 A4:.5 G4:.5 F#4 D4 D4 B4 B4:.5 C5:.5 B4:.5 A4:.5 G4 E4 D4:.5 D4:.5 E4 A4 F#4 G4:2 D4 G4 G4 G4 F#4:2 F#4 G4 F#4 E4 D4:2 A4 B4 A4:.5 A4:.5 G4:.5 G4:.5 D5 D4 D4:.5 D4:.5 E4 A4 F#4 G4:3'},
  deck:{n:'Deck the Halls',b:.3,m:'G4:1.5 F4:.5 E4 D4 C4 D4 E4 C4 D4:.5 E4:.5 F4:.5 D4:.5 E4:1.5 D4:.5 C4 B3 C4:2 R:2 G4:1.5 F4:.5 E4 D4 C4 D4 E4 C4 D4:.5 E4:.5 F4:.5 D4:.5 E4:1.5 D4:.5 C4 B3 C4:2 R:2 D4:1.5 E4:.5 F4 D4 E4:1.5 F4:.5 G4 D4 E4:.5 F4:.5 G4 A4:.5 B4:.5 C5 B4 A4 G4:2 R:2 G4:1.5 F4:.5 E4 D4 C4 D4 E4 C4 A4:.5 A4:.5 A4:.5 A4:.5 G4:1.5 F4:.5 E4 D4 C4:3'},
  auld:{n:'Auld Lang Syne',b:.42,m:'C4 F4:1.5 F4:.5 F4 A4 G4:1.5 F4:.5 G4 A4:.5 G4:.5 F4:1.5 F4:.5 A4 C5 D5:3 D5 C5:1.5 A4:.5 A4 F4 G4:1.5 F4:.5 G4 A4:.5 G4:.5 F4:1.5 D4:.5 D4 C4 F4:3 D5 C5:1.5 A4:.5 A4 F4 G4:1.5 F4:.5 G4 D5 C5:1.5 A4:.5 A4 C5 D5:3 F5 C5:1.5 A4:.5 A4 F4 G4:1.5 F4:.5 G4 A4:.5 G4:.5 F4:1.5 D4:.5 D4 C4 F4:4'},
  alegria:{n:'Himno a la alegría',b:.36,m:'E4 E4 F4 G4 G4 F4 E4 D4 C4 C4 D4 E4 E4:1.5 D4:.5 D4:2 E4 E4 F4 G4 G4 F4 E4 D4 C4 C4 D4 E4 D4:1.5 C4:.5 C4:2 D4 D4 E4 C4 D4 E4:.5 F4:.5 E4 C4 D4 E4:.5 F4:.5 E4 D4 C4 D4 G3:2 E4 E4 F4 G4 G4 F4 E4 D4 C4 C4 D4 E4 D4:1.5 C4:.5 C4:3'},
  turca:{n:'Marcha turca',b:.36,m:'B4:.25 A4:.25 G#4:.25 A4:.25 C5:1 D5:.25 C5:.25 B4:.25 C5:.25 E5:1 F5:.25 E5:.25 D#5:.25 E5:.25 B5:.25 A5:.25 G#5:.25 A5:.25 B5:.25 A5:.25 G#5:.25 A5:.25 C6:1 A5:.5 C6:.5 B5:.5 A5:.5 G5:.5 A5:.5 B5:.5 A5:.5 G5:.5 A5:.5 B5:.5 A5:.5 G5:.5 F#5:.5 E5:1.5 R:1'},
  canon:{n:'Canon de Pachelbel',b:.4,m:'F#5:2 E5:2 D5:2 C#5:2 B4:2 A4:2 B4:2 C#5:2 D5:2 C#5:2 B4:2 A4:2 G4:2 F#4:2 G4:2 E4:2 D4:.5 F#4:.5 A4:.5 G4:.5 F#4:.5 D4:.5 F#4:.5 E4:.5 D4:.5 B3:.5 D4:.5 A4:.5 G4:.5 B4:.5 A4:.5 G4:.5 F#4:.5 D4:.5 E4:.5 C#5:.5 D5:.5 F#5:.5 A5:.5 A4:.5 B4:.5 G4:.5 A4:.5 F#4:.5 D4:.5 D5:1.5 C#5:2'},
  adeste:{n:'Adeste fideles',b:.4,m:'G4 G4:2 D4 G4 A4:2 D4:2 B4 A4 B4 C5 B4:2 A4 G4 G4:2 F#4 E4 F#4 G4 A4 B4 F#4:1.5 E4:.5 D4:3 R D5:2 C5 B4 C5:2 B4:2 A4 B4 G4 A4 F#4:1.5 E4:.5 D4 G4 G4 F#4 G4 A4 G4:2 D4 B4 B4 A4 B4 C5 B4:2 A4 B4 C5 B4 A4 G4 F#4:2 G4 C5 B4:2 A4:1.5 G4:.5 G4:3'},
  hark:{n:'Hark! The Herald',b:.36,m:'D4 G4 G4:1.5 F#4:.5 G4 B4 B4 A4 D5 D5 D5:1.5 C5:.5 B4 A4 B4:2 D4 G4 G4:1.5 F#4:.5 G4 B4 B4 A4 D5 A4 A4:1.5 F#4:.5 F#4 E4 D4:2 D5 D5 D5 G4 C5 B4 B4 A4 D5 D5 D5 G4 C5 B4 B4 A4 E5:1.5 E5:.5 E5 D5 C5 B4 C5:2 A4 B4:.5 C5:.5 D5:1.5 G4:.5 G4 A4 B4:2'},
  joy:{n:'Joy to the World',b:.4,m:'C5:2 B4:1.5 A4:.5 G4:3 F4 E4:2 D4:2 C4:3 G4 A4:3 A4 B4:3 B4 C5:3 C5 C5 B4 A4 G4 G4:1.5 F4:.5 E4 C5 C5 B4 A4 G4 G4:1.5 F4:.5 E4 E4 E4 E4 E4 E4:.5 F4:.5 G4:3 F4:.5 E4:.5 D4 D4 D4 D4:.5 E4:.5 F4:3 E4:.5 D4:.5 C4 C5:2 A4 G4:1.5 F4:.5 E4 F4 E4:2 D4:2 C4:4'},
  tannen:{n:'Oh, árbol de Navidad',b:.4,m:'D4 G4:.75 G4:.25 G4:1.5 A4:.5 B4:.75 B4:.25 B4:1.5 B4:.5 A4 B4 C5 F#4 A4 G4 R D4 G4:.75 G4:.25 G4:1.5 A4:.5 B4:.75 B4:.25 B4:1.5 B4:.5 A4 B4 C5 F#4 A4 G4 R D5 D5 B4 E5:1.5 D5:.5 D5 C5 C5:1.5 C5:.5 C5 A4 D5:1.5 C5:.5 C5 B4 B4:2 R D4 G4:.75 G4:.25 G4:1.5 A4:.5 B4:.75 B4:.25 B4:1.5 B4:.5 A4 B4 C5 F#4 A4 G4:3'},
  hbd:{n:'Feliz cumpleaños',b:.42,m:'G4:.75 G4:.25 A4 G4 C5 B4:2 G4:.75 G4:.25 A4 G4 D5 C5:2 G4:.75 G4:.25 G5 E5 C5 B4 A4:2 F5:.75 F5:.25 E5 C5 D5 C5:3'},
  cucaracha:{n:'La cucaracha',b:.3,m:'C4:.5 C4:.5 C4:.5 F4:1.5 A4 C4:.5 C4:.5 C4:.5 F4:1.5 A4:2 F4 F4 E4 E4 D4 D4 C4:3 C4:.5 C4:.5 C4:.5 E4:1.5 G4 C4:.5 C4:.5 C4:.5 E4:1.5 G4:2 C5 D5 C5 Bb4 A4 G4 F4:3'},
  nupcial:{n:'Marcha nupcial',b:.42,m:'C4 F4:.75 F4:.25 F4:2 C4 G4:.75 E4:.25 F4:2 C4 F4:.75 A#4:.25 A#4:1.5 A4:.5 G4:.75 F4:.25 E4:.75 F4:.25 G4:2 C4 F4:.75 F4:.25 F4:2 C4 G4:.75 E4:.25 F4:2 C4 F4:.75 A#4:.25 A#4:1 A4:.5 G4:.5 F4:1.5 E4:.5 F4:3'},
  minueto:{n:'Minueto en sol',b:.4,m:'D5 G4:.5 A4:.5 B4:.5 C5:.5 D5 G4 G4 E5 C5:.5 D5:.5 E5:.5 F#5:.5 G5 G4 G4 C5 D5:.5 C5:.5 B4:.5 A4:.5 B4 C5:.5 B4:.5 A4:.5 G4:.5 F#4 G4:.5 A4:.5 B4:.5 G4:.5 A4:3 D5 G4:.5 A4:.5 B4:.5 C5:.5 D5 G4 G4 E5 C5:.5 D5:.5 E5:.5 F#5:.5 G5 G4 G4 C5 D5:.5 C5:.5 B4:.5 A4:.5 B4 C5:.5 B4:.5 A4:.5 G4:.5 A4 B4:.5 A4:.5 G4:.5 F#4:.5 G4:3'},
  elisa:{n:'Para Elisa',b:.36,m:'E5:.5 D#5:.5 E5:.5 D#5:.5 E5:.5 B4:.5 D5:.5 C5:.5 A4:1.5 C4:.5 E4:.5 A4:.5 B4:1.5 E4:.5 G#4:.5 B4:.5 C5:1.5 E4:.5 E5:.5 D#5:.5 E5:.5 D#5:.5 E5:.5 B4:.5 D5:.5 C5:.5 A4:1.5 C4:.5 E4:.5 A4:.5 B4:1.5 E4:.5 C5:.5 B4:.5 A4:3'},
  nupcial:{n:'Marcha nupcial',b:.45,m:'G4 C5:.75 C5:.25 C5:2 G4 D5:.75 B4:.25 C5:2 G4 C5:.75 F5:.25 F5:1.5 E5:.5 D5:.75 C5:.25 B4:.75 C5:.25 D5:2 G4 C5:.75 C5:.25 C5:2 G4 D5:.75 B4:.25 C5:2 G4 C5:.75 F5:.25 E5:.75 D5:.25 C5:.75 B4:.25 A4:.75 B4:.25 C5:3'},
  estrellita:{n:'Estrellita, ¿dónde estás?',b:.42,m:'C4 C4 G4 G4 A4 A4 G4:2 F4 F4 E4 E4 D4 D4 C4:2 G4 G4 F4 F4 E4 E4 D4:2 G4 G4 F4 F4 E4 E4 D4:2 C4 C4 G4 G4 A4 A4 G4:2 F4 F4 E4 E4 D4 D4 C4:3'},
  brahms:{n:'Canción de cuna',b:.45,m:'E4:.5 E4:.5 G4:2 E4:.5 E4:.5 G4:2 E4:.5 G4:.5 C5 B4:1.5 A4:.5 A4 G4 D4:.5 E4:.5 F4 D4 D4:.5 E4:.5 F4:2 D4:.5 F4:.5 B4:.5 A4:.5 G4 B4 C5:3 C4:.5 C4:.5 C5:2 A4:.5 F4:.5 G4:2 E4:.5 C4:.5 F4 G4 A4 G4:2 C4:.5 C4:.5 C5:2 A4:.5 F4:.5 G4:2 E4:.5 C4:.5 F4 E4 D4 C4:3'}
};
var NOTAS={C:0,'C#':1,Db:1,D:2,'D#':3,Eb:3,E:4,F:5,'F#':6,Gb:6,G:7,'G#':8,Ab:8,A:9,'A#':10,Bb:10,B:11};
function frec(n){var m=n.match(/^([A-G][#b]?)(\d)$/);if(!m)return 0;return 440*Math.pow(2,(NOTAS[m[1]]+12*(+m[2]+1)-69)/12)}
function melodia(s){return s.split(/\s+/).filter(Boolean).map(function(t){var p=t.split(':');return [p[0]==='R'?0:frec(p[0]),p[1]?parseFloat(p[1]):1]})}
/* La música se genera como audio WAV (sonido de cajita musical) y se toca con un reproductor normal:
   así suena fuerte, se oye aunque el iPhone esté en silencio y tiene botón de reproducir y pausar. */
SON.cual='';SON.wav={};SON.el=null;
SON.genera=function(key){if(this.wav[key])return this.wav[key];var c=CANCIONES[key]||CANCIONES.nochepaz,m=melodia(c.m),b=c.b,SR=22050,tot=0;
  m.forEach(function(x){tot+=x[1]*b});var N=Math.ceil((tot+1.2)*SR),buf=new Float32Array(N),t=0;
  m.forEach(function(x){var f=x[0],d=x[1]*b;if(f){var len=Math.min(N-Math.floor(t*SR),Math.floor((d*1.6+.25)*SR)),i0=Math.floor(t*SR),dec=Math.max(.35,d*1.1);
    for(var i=0;i<len;i++){var tt=i/SR,env=Math.min(1,tt/.008)*Math.exp(-tt/dec),w=2*Math.PI*f*tt;
      buf[i0+i]+=env*(Math.sin(w)+.45*Math.sin(2*w)+.18*Math.sin(3*w)+.08*Math.sin(4.2*w)*Math.exp(-tt*6))}
    var fb=f/2;for(var j=0;j<len;j++){var t2=j/SR;buf[i0+j]+=.25*Math.min(1,t2/.01)*Math.exp(-t2/(dec*1.4))*Math.sin(2*Math.PI*fb*t2)}}t+=d});
  var pk=0;for(var k=0;k<N;k++){var a=Math.abs(buf[k]);if(a>pk)pk=a}var g=pk?.85/pk:1;
  var dv=new DataView(new ArrayBuffer(44+N*2));function st(o,x){for(var q=0;q<x.length;q++)dv.setUint8(o+q,x.charCodeAt(q))}
  st(0,'RIFF');dv.setUint32(4,36+N*2,true);st(8,'WAVE');st(12,'fmt ');dv.setUint32(16,16,true);dv.setUint16(20,1,true);dv.setUint16(22,1,true);dv.setUint32(24,SR,true);dv.setUint32(28,SR*2,true);dv.setUint16(32,2,true);dv.setUint16(34,16,true);st(36,'data');dv.setUint32(40,N*2,true);
  for(var z=0;z<N;z++){var v=Math.max(-1,Math.min(1,buf[z]*g));dv.setInt16(44+z*2,v*32767,true)}
  return this.wav[key]=URL.createObjectURL(new Blob([dv],{type:'audio/wav'}))};
SON.toca=function(key){var s=this;key=CANCIONES[key]?key:'nochepaz';if(!s.el){s.el=new Audio();s.el.loop=true;s.el.preload='auto';s.el.addEventListener('pause',function(){s.on=false;s.marca()});s.el.addEventListener('play',function(){s.on=true;s.marca()})}
  clearTimeout(s.tp);if(s.cual!==key){s.el.src=(C.mus&&C.mus[key])?C.mus[key]:s.genera(key);s.cual=key}s.on=true;var p=s.el.play();if(p&&p.catch)p.catch(function(){s.on=false;s.marca();toast('Toca otra vez ▶ para escuchar')});s.marca()};
SON.para=function(){this.on=false;clearTimeout(this.tp);if(this.el)this.el.pause();this.marca()};
SON.musica=function(key){if(this.on){this.para();return false}this.toca(key||(estado&&estado.musica)||'nochepaz');return true};
SON.prueba=function(key){var s=this;if(s.on&&s.cual===key){s.para();return false}s.toca(key);clearTimeout(s.tp);s.tp=setTimeout(function(){if(s.cual===key&&!s.fija)s.para()},20000);return true};
/* v14 (17 dic): la música empieza sola al entrar al árbol. Si el navegador no deja sonar sin tocar, empieza con el primer toque en cualquier parte. Si la persona la pausa, se respeta en sus siguientes visitas. */
SON.auto=function(r){var s=this;if(s.autoHecho||!r||r.musica==='no')return;s.autoHecho=1;try{if(localStorage.getItem('uoarbol_mus_off')==='1')return}catch(_){}
  var key=r.musica||(evDe(r).m||[])[0]||'nochepaz';key=CANCIONES[key]?key:'nochepaz';
  if(!s.el){s.el=new Audio();s.el.loop=true;s.el.preload='auto';s.el.addEventListener('pause',function(){s.on=false;s.marca()});s.el.addEventListener('play',function(){s.on=true;s.marca()})}
  if(s.cual!==key){s.el.src=(C.mus&&C.mus[key])?C.mus[key]:s.genera(key);s.cual=key}s.fija=1;
  var evs=['pointerdown','touchend','keydown','click'];function quita(){evs.forEach(function(t){document.removeEventListener(t,alToque,true)})}
  function alToque(e){quita();if(e&&e.target&&e.target.closest&&e.target.closest('[data-musica],[data-oir]'))return;if(s.on)return;var p=s.el.play();if(p&&p.catch)p.catch(function(){})}
  var p=s.el.play();if(p&&p.then)p.then(function(){s.on=true;s.marca()}).catch(function(){s.on=false;s.marca();evs.forEach(function(t){document.addEventListener(t,alToque,true)})})};
SON.marca=function(){var s=this;Array.prototype.forEach.call(document.querySelectorAll('[data-oir]'),function(x){var on=s.on&&x.getAttribute('data-oir')===s.cual;x.classList.toggle('sonando',on);x.textContent=on?'⏸ Pausar':'▶ Escuchar'});
  var mb=document.querySelector('[data-musica]');if(mb)mb.textContent=s.on?'⏸ Música':'▶ Música'};

/* ---------- v13 (17 dic): cajas personalizables (forma, diseño, color y lazo) ---------- */
var CJ={
 formas:[['cu','Cubo'],['al','Alta'],['pl','Plana'],['so','Sombrerera']],
 mats:[['ma','Mate','terso'],['br','Brillante','satinado'],['me','Metalizado','espejo'],['ho','Holográfico','tornasol'],['lu','Lunares','clásico'],['ra','Rayas','de bastón'],['es','Escocés','cuadros'],['co','Copos','de nieve']],
 cols:[['#c8323a','Rojo Navidad'],['#93321f','Ladrillo'],['#c46a3a','Canela'],['#e59aab','Rosa'],['#e0a92e','Miel'],['#9fb59a','Salvia'],['#2f8f62','Pino'],['#1f5640','Bosque'],['#2f8a96','Turquesa'],['#8cc3e6','Cielo'],['#24345f','Noche'],['#a99be0','Lavanda'],['#6a3fa0','Uva'],['#6e2238','Vino'],['#f3ead9','Crema'],['#2a2a2e','Grafito']],
 lazos:[['#e5b64a','Oro'],['#cfd3d8','Plata'],['#ffffff','Blanco'],['#f3a6bd','Rosa'],['#d0342c','Rojo'],['#2f7a52','Verde'],['#1e1e22','Negro']],
 leg:['rojo','rojo','rojo','rosa','dorado','verde','verde','verde','azul','azul','azul','morado','morado','rojo','dorado','azul'],
 n:0
};
function cajaDe(g){var s=g&&g.caja?String(g.caja).split('.'):null;if(!s||s.length!==4)return null;var f=s[0],m=s[1],c=+s[2],l=+s[3];
 if(!CJ.formas.some(function(x){return x[0]===f})||!CJ.mats.some(function(x){return x[0]===m})||!(c>=0&&c<16)||!(l>=0&&l<7))return null;return {f:f,m:m,c:CJ.cols[c][0],l:CJ.lazos[l][0],ci:c,li:l}}
function cjMezcla(h,k){var n=parseInt(h.slice(1),16),r=n>>16,g=(n>>8)&255,b=n&255,t=k<0?0:255,a=Math.abs(k);r=Math.round(r+(t-r)*a);g=Math.round(g+(t-g)*a);b=Math.round(b+(t-b)*a);return '#'+((1<<24)+(r<<16)+(g<<8)+b).toString(16).slice(1)}
function cjClaro(h){var n=parseInt(h.slice(1),16);return ((n>>16)*299+((n>>8)&255)*587+(n&255)*114)/1000>170}
/* relleno SVG del papel: devuelve {defs, fill, lado} */
function cjPapel(k,s){
 var id='cjp'+(++CJ.n),c=k.c,o=cjClaro(c)?'rgba(120,90,60,.28)':'rgba(255,255,255,.55)',sz=Math.max(5,9*s),d='',fill='url(#'+id+')';
 if(k.m==='ma'){return {defs:'',fill:c,lado:cjMezcla(c,-.22)}}
 if(k.m==='br')d='<linearGradient id="'+id+'" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'+cjMezcla(c,.28)+'"/><stop offset=".45" stop-color="'+c+'"/><stop offset=".55" stop-color="'+cjMezcla(c,.38)+'"/><stop offset=".62" stop-color="'+c+'"/><stop offset="1" stop-color="'+cjMezcla(c,-.15)+'"/></linearGradient>';
 else if(k.m==='me')d='<linearGradient id="'+id+'" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="'+cjMezcla(c,-.3)+'"/><stop offset=".25" stop-color="'+cjMezcla(c,.55)+'"/><stop offset=".45" stop-color="'+c+'"/><stop offset=".7" stop-color="'+cjMezcla(c,.7)+'"/><stop offset="1" stop-color="'+cjMezcla(c,-.25)+'"/></linearGradient>';
 else if(k.m==='ho')d='<linearGradient id="'+id+'" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'+cjMezcla(c,.45)+'"/><stop offset=".3" stop-color="#ffd6f2"/><stop offset=".5" stop-color="#c9f4ff"/><stop offset=".7" stop-color="#fff3b8"/><stop offset="1" stop-color="'+cjMezcla(c,.25)+'"/></linearGradient>';
 else if(k.m==='lu')d='<pattern id="'+id+'" width="'+sz+'" height="'+sz+'" patternUnits="userSpaceOnUse"><rect width="'+sz+'" height="'+sz+'" fill="'+c+'"/><circle cx="'+sz/4+'" cy="'+sz/4+'" r="'+sz*.14+'" fill="'+o+'"/><circle cx="'+sz*.75+'" cy="'+sz*.75+'" r="'+sz*.14+'" fill="'+o+'"/></pattern>';
 else if(k.m==='ra')d='<pattern id="'+id+'" width="'+sz+'" height="'+sz+'" patternUnits="userSpaceOnUse" patternTransform="rotate(35)"><rect width="'+sz+'" height="'+sz+'" fill="'+c+'"/><rect width="'+sz*.4+'" height="'+sz+'" fill="'+o+'"/></pattern>';
 else if(k.m==='es'){var q=sz*1.6,dk=cjMezcla(c,-.35);d='<pattern id="'+id+'" width="'+q+'" height="'+q+'" patternUnits="userSpaceOnUse"><rect width="'+q+'" height="'+q+'" fill="'+c+'"/><rect y="'+q*.3+'" width="'+q+'" height="'+q*.28+'" fill="'+dk+'" opacity=".55"/><rect x="'+q*.3+'" width="'+q*.28+'" height="'+q+'" fill="'+dk+'" opacity=".45"/><rect y="'+q*.78+'" width="'+q+'" height="'+q*.06+'" fill="'+o+'"/><rect x="'+q*.78+'" width="'+q*.06+'" height="'+q+'" fill="'+o+'"/></pattern>'}
 else if(k.m==='co'){var q=sz*1.7,m=q/2,r=q*.22,w=Math.max(.6,q*.05),ln='';for(var a=0;a<3;a++){var an=a*Math.PI/3,dx=Math.cos(an)*r,dy=Math.sin(an)*r;ln+='<line x1="'+(m-dx).toFixed(2)+'" y1="'+(m-dy).toFixed(2)+'" x2="'+(m+dx).toFixed(2)+'" y2="'+(m+dy).toFixed(2)+'"/>'}
  d='<pattern id="'+id+'" width="'+q+'" height="'+q+'" patternUnits="userSpaceOnUse"><rect width="'+q+'" height="'+q+'" fill="'+c+'"/><g stroke="'+(cjClaro(c)?'#9fb9d6':'#ffffff')+'" stroke-opacity=".8" stroke-width="'+w+'" stroke-linecap="round">'+ln+'</g><circle cx="0" cy="0" r="'+w*1.1+'" fill="'+o+'"/><circle cx="'+q+'" cy="'+q+'" r="'+w*1.1+'" fill="'+o+'"/></pattern>'}
 return {defs:d,fill:fill,lado:cjMezcla(c,-.25)};
}
/* dibuja una caja personalizada con la base en (cx, base); s = escala */
function cajaSVG(k,cx,base,s,semilla){
 var w,h,f=k.f,r=semilla||0;
 if(f==='al'){w=30*s;h=48*s}else if(f==='pl'){w=52*s;h=20*s}else if(f==='so'){w=42*s;h=32*s}else{w=40*s;h=36*s}
 w*=1+((r*7)%5-2)*.03;h*=1+((r*3)%5-2)*.04;
 var P=cjPapel(k,s),x=cx-w/2,y=base-h,t=Math.max(5*s,h*.2),L=k.l,cin=Math.max(3,6*s),out='<defs>'+P.defs+'</defs>';
 out+='<ellipse cx="'+cx+'" cy="'+(base+2)+'" rx="'+(w*.62)+'" ry="'+(4*s)+'" fill="rgba(0,0,0,.28)"/>';
 if(f==='so'){var ry=w*.17;
  out+='<path d="M'+x+' '+y+' L'+x+' '+base+' A'+(w/2)+' '+ry+' 0 0 0 '+(x+w)+' '+base+' L'+(x+w)+' '+y+' Z" fill="'+P.fill+'"/>'+
   '<path d="M'+(cx+w*.18)+' '+y+' L'+(cx+w*.18)+' '+(base+ry*.95)+' A'+(w/2)+' '+ry+' 0 0 0 '+(x+w)+' '+base+' L'+(x+w)+' '+y+' Z" fill="#000" opacity=".16"/>'+
   '<rect x="'+(cx-cin/2)+'" y="'+y+'" width="'+cin+'" height="'+(h+ry)+'" fill="'+L+'"/>'+
   '<g class="tapa"><path d="M'+(x-2*s)+' '+(y-t)+' L'+(x-2*s)+' '+y+' A'+(w/2+2*s)+' '+(ry+1.5*s)+' 0 0 0 '+(x+w+2*s)+' '+y+' L'+(x+w+2*s)+' '+(y-t)+' Z" fill="'+P.fill+'"/>'+
   '<ellipse cx="'+cx+'" cy="'+(y-t)+'" rx="'+(w/2+2*s)+'" ry="'+(ry+1.5*s)+'" fill="'+P.fill+'"/><ellipse cx="'+cx+'" cy="'+(y-t)+'" rx="'+(w/2+2*s)+'" ry="'+(ry+1.5*s)+'" fill="#fff" opacity=".18"/>'+
   '<rect x="'+(cx-cin/2)+'" y="'+(y-t-ry)+'" width="'+cin+'" height="'+(t+ry*1.9)+'" fill="'+L+'"/>';
  y=y-t-ry*.6;
 }else{
  out+='<rect x="'+x+'" y="'+y+'" width="'+w+'" height="'+h+'" rx="'+(2.5*s)+'" fill="'+P.fill+'"/>'+
   '<rect x="'+(x+w*.64)+'" y="'+y+'" width="'+(w*.36)+'" height="'+h+'" rx="'+(2.5*s)+'" fill="#000" opacity=".16"/>'+
   '<rect x="'+(cx-cin/2)+'" y="'+y+'" width="'+cin+'" height="'+h+'" fill="'+L+'"/>'+(f==='pl'?'':'<rect x="'+x+'" y="'+(y+h*.48)+'" width="'+w+'" height="'+cin*.8+'" fill="'+L+'" opacity=".92"/>')+
   '<g class="tapa"><rect x="'+(x-3*s)+'" y="'+(y-t)+'" width="'+(w+6*s)+'" height="'+t+'" rx="'+(2*s)+'" fill="'+P.fill+'"/><rect x="'+(x-3*s)+'" y="'+(y-t)+'" width="'+(w+6*s)+'" height="'+(t*.4)+'" rx="'+(2*s)+'" fill="#fff" opacity=".22"/>'+
   '<rect x="'+(cx-cin/2)+'" y="'+(y-t)+'" width="'+cin+'" height="'+t+'" fill="'+L+'"/>';
  y=y-t;
 }
 var bl=Math.max(1.4,3*s),lc=cjClaro(L)?'rgba(0,0,0,.18)':'rgba(255,255,255,.3)';
 out+='<ellipse cx="'+(cx-7*s)+'" cy="'+(y-3*s)+'" rx="'+(8*s)+'" ry="'+(5*s)+'" fill="none" stroke="'+L+'" stroke-width="'+bl+'" transform="rotate(-20 '+(cx-7*s)+' '+(y-3*s)+')"/>'+
  '<ellipse cx="'+(cx+7*s)+'" cy="'+(y-3*s)+'" rx="'+(8*s)+'" ry="'+(5*s)+'" fill="none" stroke="'+L+'" stroke-width="'+bl+'" transform="rotate(20 '+(cx+7*s)+' '+(y-3*s)+')"/>'+
  '<path d="M'+(cx-1*s)+' '+(y-1*s)+' l-'+(5*s)+' '+(10*s)+' M'+(cx+1*s)+' '+(y-1*s)+' l'+(5*s)+' '+(10*s)+'" stroke="'+L+'" stroke-width="'+bl+'" stroke-linecap="round"/>'+
  '<circle cx="'+cx+'" cy="'+(y-1*s)+'" r="'+(3.4*s)+'" fill="'+L+'" stroke="'+lc+'" stroke-width=".8"/></g>';
 if(k.m==='me'||k.m==='br'||k.m==='ho')out+='<path d="M'+(x+w*.14)+' '+(base-h*.18)+' l'+(w*.12)+' -'+(h*.55)+'" stroke="#fff" stroke-opacity=".55" stroke-width="'+(2*s)+'" stroke-linecap="round"/>';
 return out;
}
/* constructor en el modal del regalo */
var CJS={f:'cu',m:'br',c:0,l:0};
function cajaCodigo(){return CJS.f+'.'+CJS.m+'.'+(CJS.c<10?'0':'')+CJS.c+'.'+CJS.l}
function cajaPrevia(){var el=$('#cj-prev');if(!el)return;var k=cajaDe({caja:cajaCodigo()});
 el.innerHTML='<svg viewBox="0 0 160 130" width="160" height="130" aria-hidden="true">'+cajaSVG(k,80,116,{al:1.32,so:1.55,pl:1.75,cu:1.6}[k.f],0)+'</svg>';
 var nm=$('#cj-col-n');if(nm)nm.textContent=CJ.cols[CJS.c][1];var nl=$('#cj-laz-n');if(nl)nl.textContent=CJ.lazos[CJS.l][1];
 document.querySelectorAll('#cj [data-cj]').forEach(function(b){var p=b.getAttribute('data-cj').split(':'),v=CJS[p[0]];b.classList.toggle('on',String(v)===p[1])})}
function cajaUI(){
 var ic={cu:'<path d="M5 9l9-5 9 5v10l-9 5-9-5z M5 9l9 5 9-5 M14 14v10"/>',al:'<path d="M9 5l5-2 5 2v18l-5 2-5-2z M9 5l5 2 5-2 M14 7v18"/>',pl:'<path d="M3 13l11-5 11 5-11 5z M3 13v3l11 5 11-5v-3"/>',so:'<ellipse cx="14" cy="8" rx="9" ry="3.5"/><path d="M5 8v12c0 2 4 3.5 9 3.5s9-1.5 9-3.5V8"/>'};
 var h='<div class="cj-top"><div id="cj-prev" class="cj-prev"></div><div class="cj-formas">'+CJ.formas.map(function(f){return '<button type="button" class="cj-b" data-cj="f:'+f[0]+'"><svg viewBox="0 0 28 28" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">'+ic[f[0]]+'</svg><span>'+f[1]+'</span></button>'}).join('')+'</div></div>';
 h+='<span class="cj-t">Papel</span><div class="cj-mats">'+CJ.mats.map(function(m){var k=cajaDe({caja:'cu.'+m[0]+'.'+(CJS.c<10?'0':'')+CJS.c+'.0'}),P=cjPapel(k,1);return '<button type="button" class="cj-m" data-cj="m:'+m[0]+'"><svg viewBox="0 0 30 30" width="30" height="30"><defs>'+P.defs+'</defs><rect width="30" height="30" rx="7" fill="'+P.fill+'"/></svg><b>'+m[1]+'</b><i>'+m[2]+'</i></button>'}).join('')+'</div>';
 h+='<span class="cj-t">Color <em id="cj-col-n"></em></span><div class="cj-sw">'+CJ.cols.map(function(c,i){return '<button type="button" aria-label="'+c[1]+'" data-cj="c:'+i+'" style="background:'+c[0]+'"></button>'}).join('')+'</div>';
 h+='<span class="cj-t">Lazo <em id="cj-laz-n"></em></span><div class="cj-sw">'+CJ.lazos.map(function(c,i){return '<button type="button" aria-label="'+c[1]+'" data-cj="l:'+i+'" style="background:'+c[0]+'"></button>'}).join('')+'</div>';
 var el=$('#cj');el.innerHTML=h;
 el.onclick=function(e){var b=e.target.closest('[data-cj]');if(!b)return;var p=b.getAttribute('data-cj').split(':');CJS[p[0]]=(p[0]==='c'||p[0]==='l')?+p[1]:p[1];
  if(p[0]==='c'){/* repinta las muestras de papel con el color nuevo */el.querySelectorAll('.cj-m').forEach(function(mb){var mm=mb.getAttribute('data-cj').slice(2),k=cajaDe({caja:'cu.'+mm+'.'+(CJS.c<10?'0':'')+CJS.c+'.0'}),P=cjPapel(k,1);mb.querySelector('svg').innerHTML='<defs>'+P.defs+'</defs><rect width="30" height="30" rx="7" fill="'+P.fill+'"/>'})}
  cajaPrevia()};
 cajaPrevia();
}

/* ---------- v13 (17 dic): árbol en 3D que se gira con el dedo (three.js). Si el celular no puede, queda el árbol plano ---------- */
var A3={T:null,carga:null,vivos:[]};
function a3Puede(){try{var c=document.createElement('canvas');return !!(window.WebGLRenderingContext&&(c.getContext('webgl2')||c.getContext('webgl')))}catch(_){return false}}
function a3Three(){if(!A3.carga)A3.carga=import('https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.min.js').then(function(m){A3.T=m;return m});return A3.carga}
function a3Caja(g,i){var k=cajaDe(g);if(k)return k;var c=COLS[g.icono]||COLS.rojo;return {f:['cu','al','pl','so'][Math.floor(rnd(i+3)*4)],m:'br',c:c[0],l:c[2]}}
/* textura del papel en un canvas */
function a3Tex(T,k){var key=k.m+k.c;A3.tx=A3.tx||{};if(A3.tx[key])return A3.tx[key];
 var cv=document.createElement('canvas');cv.width=cv.height=256;var x=cv.getContext('2d'),c=k.c,o=cjClaro(c)?'rgba(120,90,60,.3)':'rgba(255,255,255,.6)';x.fillStyle=c;x.fillRect(0,0,256,256);
 if(k.m==='lu'){x.fillStyle=o;for(var a=0;a<8;a++)for(var b=0;b<8;b++){x.beginPath();x.arc(a*32+(b%2?16:0)+8,b*32+16,6,0,7);x.fill()}}
 else if(k.m==='ra'){x.fillStyle=o;x.save();x.translate(128,128);x.rotate(-.6);for(var s=-400;s<400;s+=40)x.fillRect(s,-400,16,800);x.restore()}
 else if(k.m==='es'){var dk=cjMezcla(c,-.35);x.globalAlpha=.5;x.fillStyle=dk;for(var s=0;s<256;s+=64){x.fillRect(0,s+18,256,20);x.fillRect(s+18,0,20,256)}x.globalAlpha=1;x.fillStyle=o;for(var s=0;s<256;s+=64){x.fillRect(0,s+50,256,4);x.fillRect(s+50,0,4,256)}}
 else if(k.m==='co'){x.strokeStyle=cjClaro(c)?'#9fb9d6':'#fff';x.lineWidth=3;x.lineCap='round';for(var a=0;a<4;a++)for(var b=0;b<4;b++){var cx=a*64+(b%2?32:0)+16,cy=b*64+32;for(var r=0;r<3;r++){var an=r*Math.PI/3;x.beginPath();x.moveTo(cx-Math.cos(an)*12,cy-Math.sin(an)*12);x.lineTo(cx+Math.cos(an)*12,cy+Math.sin(an)*12);x.stroke()}}}
 else if(k.m==='ho'){var gr=x.createLinearGradient(0,0,256,256);gr.addColorStop(0,cjMezcla(c,.5));gr.addColorStop(.35,'#ffd6f2');gr.addColorStop(.55,'#c9f4ff');gr.addColorStop(.8,'#fff3b8');gr.addColorStop(1,cjMezcla(c,.3));x.fillStyle=gr;x.fillRect(0,0,256,256)}
 var t=new T.CanvasTexture(cv);t.colorSpace=T.SRGBColorSpace;t.wrapS=t.wrapT=T.RepeatWrapping;t.anisotropy=4;A3.tx[key]=t;return t}
function a3Mat(T,k){
 var p={map:a3Tex(T,k),roughness:.75,metalness:0};
 if(k.m==='br'){p.roughness=.22;p.clearcoat=1;p.clearcoatRoughness=.15}
 else if(k.m==='me'){p.metalness=.9;p.roughness=.22}
 else if(k.m==='ho'){p.metalness=.55;p.roughness=.18;p.iridescence=1;p.iridescenceIOR=1.35;p.clearcoat=1}
 else if(k.m==='ma'){p.roughness=.95}
 return new T.MeshPhysicalMaterial(p)}
function a3Regalo(T,k,i){
 var g=new T.Group(),f=k.f,w,h,d,M=a3Mat(T,k),L=new T.MeshStandardMaterial({color:k.l,roughness:.35,metalness:/e5b64a|cfd3d8/.test(k.l)?.6:.1}),cuerpo,tapa,s=1+((i*7)%5-2)*.04;
 if(f==='al'){w=.5;h=.82;d=.5}else if(f==='pl'){w=.82;h=.3;d=.62}else if(f==='so'){w=.66;h=.48;d=.66}else{w=.62;h=.54;d=.62}
 w*=s;h*=s;d*=s;var th=Math.max(.07,h*.18);
 if(f==='so'){cuerpo=new T.Mesh(new T.CylinderGeometry(w/2,w/2,h-th,36),M);tapa=new T.Mesh(new T.CylinderGeometry(w/2+.025,w/2+.025,th,36),M)}
 else{cuerpo=new T.Mesh(new T.BoxGeometry(w,h-th,d),M);tapa=new T.Mesh(new T.BoxGeometry(w+.05,th,d+.05),M)}
 cuerpo.position.y=(h-th)/2;g.add(cuerpo);
 var tg=new T.Group();tg.position.y=h-th;tapa.position.y=th/2;tg.add(tapa);
 var cw=.07;[[cw,h+.004,(f==='so'?w:d)+.012],[(f==='so'?w:w)+.012,h+.004,cw]].forEach(function(a,ix){var m=new T.Mesh(new T.BoxGeometry(a[0],a[1],a[2]),L);m.position.y=h/2;if(f==='pl'&&ix===1)return;g.add(m)});
 var tor=new T.TorusGeometry(.1,.03,10,24);[[-1,.5],[1,-.5]].forEach(function(a){var m=new T.Mesh(tor,L);m.scale.set(1,.7,1);m.rotation.set(0,a[1]+Math.PI/4,a[0]*.5);m.position.set(a[0]*.08,th+.07,0);tg.add(m)});
 var nudo=new T.Mesh(new T.SphereGeometry(.05,12,10),L);nudo.position.y=th+.02;tg.add(nudo);
 g.add(tg);g.userData.tapa=tg;g.userData.h=h;return g}
function a3Emoji(T,e){var cv=document.createElement('canvas');cv.width=cv.height=96;var x=cv.getContext('2d');x.font='64px "Apple Color Emoji","Segoe UI Emoji","Noto Color Emoji",sans-serif';x.textAlign='center';x.textBaseline='middle';x.fillText(e||'🎁',48,54);var t=new T.CanvasTexture(cv);t.colorSpace=T.SRGBColorSpace;return new T.Sprite(new T.SpriteMaterial({map:t,depthWrite:false}))}
function a3Monta(cont,r,opt){
 if(cont)cont.classList.remove('con3d');if(!cont||!a3Puede()||ESC[r.tema])return;opt=opt||{};
 a3Three().then(function(T){if(!document.body.contains(cont))return;
  var svg=cont.querySelector('svg.escena-svg');if(!svg)return;
  var TM=temaDe(r.tema,estiloDe(r).ac),cv=document.createElement('canvas'),pref='1';try{pref=localStorage.getItem('uoarbol3d')||'1'}catch(_){}cv.className='a3';if(pref!=='0')cont.classList.add('con3d');cont.insertBefore(cv,cont.firstChild);
  var rd;try{rd=new T.WebGLRenderer({canvas:cv,antialias:true,alpha:true,powerPreference:'low-power'})}catch(_){cv.remove();cont.classList.remove('con3d');return}
  rd.setPixelRatio(Math.min(window.devicePixelRatio||1,2));rd.outputColorSpace=T.SRGBColorSpace;rd.toneMapping=T.NoToneMapping;
  var sc=new T.Scene(),cam=new T.PerspectiveCamera(32,400/440,.1,100);cam.position.set(0,3.3,12.4);cam.lookAt(0,2.0,0);
  /* luz ambiental hecha a mano (sin cargar más archivos) para que el metal y el brillo se vean */
  var es=new T.Scene(),cg=new T.SphereGeometry(10,24,16),cm=new T.MeshBasicMaterial({side:T.BackSide,vertexColors:true}),pos=cg.attributes.position,col=[];for(var v=0;v<pos.count;v++){var yy=pos.getY(v)/10;var cc=new T.Color().setRGB(.55+.35*yy,.55+.3*yy,.6+.3*yy);col.push(cc.r,cc.g,cc.b)}cg.setAttribute('color',new T.Float32BufferAttribute(col,3));es.add(new T.Mesh(cg,cm));
  [[4,6,3,'#fff6e0',3],[-5,3,-2,'#cfe8ff',2],[0,-4,5,'#ffe2c4',1]].forEach(function(a){var m=new T.Mesh(new T.BoxGeometry(3,3,3),new T.MeshBasicMaterial({color:new T.Color(a[3]).multiplyScalar(a[4])}));m.position.set(a[0],a[1],a[2]);es.add(m)});
  var pm=new T.PMREMGenerator(rd);sc.environment=pm.fromScene(es,.04).texture;
  sc.add(new T.HemisphereLight(0xfff4e0,0x2a3b34,.9));var dl=new T.DirectionalLight(0xffffff,1.6);dl.position.set(4,8,6);sc.add(dl);
  var mundo=new T.Group();sc.add(mundo);
  /* base nevada */
  var base=new T.Mesh(new T.CylinderGeometry(2.85,2.95,.2,64),new T.MeshStandardMaterial({color:0xf4f7f6,roughness:.9}));base.position.y=-.11;mundo.add(base);
  /* árbol: capas de conos con el color del tema */
  var capas=[[1.0,2.0,1.5],[1.62,1.78,1.35],[2.2,1.52,1.2],[2.75,1.24,1.08],[3.25,.96,.95],[3.7,.68,.82],[4.08,.42,.66]],arbol=new T.Group();mundo.add(arbol);
  var tronco=new T.Mesh(new T.CylinderGeometry(.22,.28,1.1,16),new T.MeshStandardMaterial({color:TM.tronco,roughness:.9}));tronco.position.y=.5;arbol.add(tronco);
  capas.forEach(function(c,i){var m=new T.Mesh(new T.ConeGeometry(c[1],c[2],28,1),new T.MeshStandardMaterial({color:cjMezcla(i%2?TM.a[1]:TM.b[1],i%2?.12:.02),roughness:.75}));m.position.y=c[0];m.rotation.y=i*.4;arbol.add(m);
   var bd=new T.Mesh(new T.TorusGeometry(c[1]*.95,.06,8,40),new T.MeshStandardMaterial({color:TM.nieve?0xffffff:cjMezcla(TM.a[0],.05),roughness:.8}));bd.rotation.x=Math.PI/2;bd.position.y=c[0]-c[2]/2+.04;arbol.add(bd)});
  /* remate (v16: estrella, rombo, corazón, luna, flor, copo, moño o corona, con su color) */
  var AD=adDe(r),est=a3Punta(T,AD);est.position.set(0,4.62,0);arbol.add(est);a3Bolas(T,AD,arbol);
  /* luces en espiral */
  var luces=[],lc=LUCES[AD.lu].c,ls=new T.SphereGeometry(.06,8,6);
  for(var q=0;q<(lc.length?84:0);q++){var t=q/84,yy=.62+t*3.75,ra=1.9*(1-t)+.16,a=t*Math.PI*2*5.2;var m=new T.Mesh(ls,new T.MeshBasicMaterial({color:lc[q%lc.length]}));m.position.set(Math.cos(a)*ra,yy,Math.sin(a)*ra);m.userData.f=q*.7;m.userData.c=new T.Color(lc[q%lc.length]);arbol.add(m);luces.push(m)}
  /* una esfera con el emoji de cada regalo */
  var toc=[],R=r.regalos||[],nE=Math.min(R.length,26);
  for(var e=0;e<nE;e++){var g=R[e],t=.06+(e/26)*.8,yy=.75+t*3.4,ra=1.86*(1-t)+.2,a=e*2.4+.3,cc=colDe(g);
   var bo=new T.Mesh(new T.SphereGeometry(.13,18,14),new T.MeshPhysicalMaterial({color:cc,metalness:.5,roughness:.2,clearcoat:1}));bo.position.set(Math.cos(a)*ra,yy,Math.sin(a)*ra);bo.userData.i=e;arbol.add(bo);toc.push(bo);
   var sp=a3Emoji(T,g.emoji);sp.scale.set(.2,.2,.2);sp.position.copy(bo.position).multiplyScalar(1.08);sp.position.y=yy;sp.userData.i=e;arbol.add(sp)}
  /* regalos alrededor del árbol, con su caja */
  var reg=[],nR=Math.min(R.length,48),anillos=[[1.95,10],[2.5,15],[1.5,8],[2.72,13]],ix=0;
  anillos.forEach(function(an,ai){for(var z=0;z<an[1]&&ix<nR;z++,ix++){var k=a3Caja(R[ix],ix),o=a3Regalo(T,k,ix),a=(z/an[1])*Math.PI*2+ai*.37+rnd(ix)*.2,rr=an[0]+(rnd(ix+5)-.5)*.18;
   o.position.set(Math.cos(a)*rr,0,Math.sin(a)*rr);o.rotation.y=-a+rnd(ix+9)*.8;o.userData.i=ix;o.traverse(function(x){x.userData.i=ix});
   if(r.abierto){o.userData.tapa.position.y+=.18;o.userData.tapa.rotation.z=.5}
   mundo.add(o);reg.push(o)}});
  /* regalo nuevo: cae desde arriba */
  var cae=(opt.nuevos&&reg.length)?{o:reg[Math.min(R.length,nR)-1],t0:performance.now()}:null;if(cae){cae.y=cae.o.position.y;cae.o.position.y=6}
  /* tamaño */
  function tam(){var w=cont.clientWidth||400,h=Math.round(w*440/400);rd.setSize(w,h,false);cv.style.width=w+'px';cv.style.height=h+'px';cam.aspect=w/h;cam.updateProjectionMatrix()}tam();
  var ro=window.ResizeObserver?new ResizeObserver(tam):null;if(ro)ro.observe(cont);
  /* girar con el dedo */
  var rot=-.25,vel=0,inc=0,arr=null,quieto=performance.now(),pista=document.createElement('div');pista.className='a3-pista';pista.textContent='👆 Desliza para girar e inclinar el árbol';cont.appendChild(pista);if(pref==='0')pista.classList.add('fuera');setTimeout(function(){pista.classList.add('fuera')},3800);
  cv.addEventListener('pointerdown',function(e){arr={x:e.clientX,y:e.clientY,t:performance.now(),lx:e.clientX,ly:e.clientY,mov:0};vel=0;try{cv.setPointerCapture(e.pointerId)}catch(_){}});
  cv.addEventListener('pointermove',function(e){if(!arr)return;var dx=e.clientX-arr.lx,dy=e.clientY-arr.ly;arr.lx=e.clientX;arr.ly=e.clientY;arr.mov+=Math.abs(dx)+Math.abs(dy);var nt=inc+dy*.005,cl=Math.max(-.12,Math.min(.5,nt));inc=cl;var resto=(nt-cl)/.005;if(Math.abs(resto)>.5&&Math.abs(dy)>Math.abs(dx))window.scrollBy(0,-resto);rot+=dx*.011;vel=dx*.011;quieto=performance.now();if(arr.mov>4)pista.classList.add('fuera')});
  function suelta(e){if(!arr)return;var a=arr;arr=null;quieto=performance.now();if(a.mov<6&&performance.now()-a.t<450)toca(e)}
  cv.addEventListener('pointerup',suelta);cv.addEventListener('pointercancel',function(){arr=null});
  var ray=new T.Raycaster(),pt=new T.Vector2();
  function toca(e){var b=cv.getBoundingClientRect();pt.set((e.clientX-b.left)/b.width*2-1,-((e.clientY-b.top)/b.height*2-1));ray.setFromCamera(pt,cam);
   var hit=ray.intersectObjects(reg.concat(toc),true)[0];if(!hit)return;var o=hit.object,i=o.userData.i;if(i==null)return;
   var grp=reg[i];if(grp){grp.userData.salto=performance.now()}
   try{SON.cascabel()}catch(_){}var o2=cont._opt||{};if(o2.alTocar){var fx={getBoundingClientRect:function(){return {left:e.clientX-10,top:e.clientY-10,width:20,height:20}}};o2.alTocar(fx,i,e)}}
  /* animación */
  var vivo=true,visible=true,io=window.IntersectionObserver?new IntersectionObserver(function(x){visible=x[0].isIntersecting}):null;if(io)io.observe(cont);
  var t0=performance.now();
  function cuadro(now){if(!vivo)return;requestAnimationFrame(cuadro);if(!visible||document.hidden||!cont.classList.contains('con3d'))return;var dt=Math.min(.05,(now-(cuadro.u||now))/1000);cuadro.u=now;
   if(!arr){rot+=vel;vel*=.93;if(now-quieto>2500)rot+=dt*.22}
   mundo.rotation.y=rot;mundo.rotation.x=inc;est.rotation.y=-rot+Math.sin(now/1500)*.45;
   for(var q=0;q<luces.length;q++){var L=luces[q],s=.55+.45*Math.sin(now/380+L.userData.f);L.material.color.copy(L.userData.c).multiplyScalar(.45+s*.75)}
   for(var q=0;q<reg.length;q++){var o=reg[q];if(o.userData.salto){var k=(now-o.userData.salto)/600;if(k>1){o.userData.salto=0;o.position.y=0;o.userData.tapa.rotation.x=0}else{o.position.y=Math.sin(k*Math.PI)*.35;o.userData.tapa.rotation.x=Math.sin(k*Math.PI)*.4}}}
   if(cae){var k=(now-cae.t0)/1100;if(k>=1){cae.o.position.y=0;cae=null}else{var b=1-Math.pow(1-k,3);cae.o.position.y=6*(1-b)+Math.abs(Math.sin(k*Math.PI*3))*(1-k)*.4}}
   rd.render(sc,cam)}
  requestAnimationFrame(cuadro);
  /* botón para cambiar a plano y volver */
  var bt=document.createElement('button');bt.type='button';bt.className='a3-bt';bt.textContent=pref==='0'?'🔄 Ver en 3D':'Ver plano';cont.appendChild(bt);
  bt.onclick=function(){var on=cont.classList.toggle('con3d');if(!on){var sv=cont.querySelector('svg.escena-svg');if(sv){sv.style.display='none';void sv.getBoundingClientRect();sv.style.display=''}}bt.textContent=on?'Ver plano':'🔄 Ver en 3D';try{localStorage.setItem('uoarbol3d',on?'1':'0')}catch(_){}};
  A3.vivos.push(function(){vivo=false;if(ro)ro.disconnect();if(io)io.disconnect();rd.dispose()});
 }).catch(function(){/* sin 3D: se queda el árbol plano */});
}
function a3Limpia(){A3.vivos.forEach(function(f){try{f()}catch(_){}});A3.vivos=[]}

/* ---------- v16 (17 dic): remate (punta), su color, luces y bolas personalizables ---------- */
var PUNTAS={es:'Estrella',ro:'Rombo',co:'Corazón',lu:'Luna',fl:'Flor',cp:'Copo',mo:'Moño',cr:'Corona'};
var PCOL={or:['Oro','#e9b949','#fff1b8'],pl:['Plata','#d5dbe2','#ffffff'],cb:['Cobre','#d08a5c','#ffd9bf'],ro:['Rojo','#d0342c','#ffb3ab'],bl:['Blanco','#f6f3ec','#ffffff']};
var LUCES={co:{n:'De colores',c:['#ffd36b','#ff7a6b','#7fd4ff','#fff3c4','#9dffb8']},ca:{n:'Cálidas',c:['#ffd36b','#ffc24a','#ffe9a8']},bl:{n:'Blancas',c:['#ffffff','#eaf6ff']},az:{n:'Azules',c:['#7fd4ff','#4fa3ff','#cfefff']},ro:{n:'Rosas',c:['#ff9ac1','#ff6fa5','#ffd1e3']},no:{n:'Sin luces',c:[]}};
var BOLAS={cr:{n:'Cristal',c:['#d0342c','#2a4aa0','#e9b949','#f6f3ec']},an:{n:'Antiguas',c:['#c9a24e','#b8613a','#7f9a7a','#e9dcc0']},ce:{n:'Cerámica',c:['#f3ead9','#e59aab','#9fb59a','#a6c4d8']},do:{n:'Doradas',c:['#e9b949','#f3d27a','#c9a24e']},pl:{n:'Plateadas',c:['#d5dbe2','#ffffff','#aeb7c2']},no:{n:'Sin bolas',c:[]}};
function adDe(r,tema){var e=(r&&r.estilo&&typeof r.estilo==='object')?r.estilo:{},T=TEMAS[tema||(r&&r.tema)]||{};return {pu:PUNTAS[e.pu]?e.pu:(T.corona?'cr':'es'),pc:PCOL[e.pc]?e.pc:'or',lu:LUCES[e.lu]?e.lu:'co',bo:BOLAS[e.bo]?e.bo:'cr'}}
function adAct(tema){try{return (typeof estado!=='undefined'&&estado&&estado.tema===tema)?adDe(estado,tema):adDe(null,tema)}catch(_){return adDe(null,tema)}}
/* remate en 2D, centrado en (200, 28) */
function puntaSVG(ad){var c=PCOL[ad.pc],f=c[1],s=c[2],k=ad.pu,x=200,y=28;
 if(k==='cr')return '<path d="M178 40 L184 14 L193 30 L200 8 L207 30 L216 14 L222 40 Z" fill="'+f+'" stroke="'+s+'" stroke-width="1.2"/><circle cx="184" cy="14" r="3" fill="#e2483f"/><circle cx="200" cy="8" r="3.4" fill="#3f78e0"/><circle cx="216" cy="14" r="3" fill="#2fa36f"/>';
 if(k==='ro')return '<path d="M200 4 L213 28 L200 50 L187 28 Z" fill="'+f+'" stroke="'+s+'" stroke-width="1.2"/><path d="M200 4 L200 50 M187 28 L213 28" stroke="'+s+'" stroke-width="1" opacity=".7"/>';
 if(k==='co')return '<path d="M200 46 C178 32 180 10 192 10 C197 10 200 14 200 18 C200 14 203 10 208 10 C220 10 222 32 200 46 Z" fill="'+f+'" stroke="'+s+'" stroke-width="1.2"/>';
 if(k==='lu')return '<g transform="translate(172.4 1.6) scale(2.3)"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="'+f+'" stroke="'+s+'" stroke-width=".5" stroke-linejoin="round"/><path d="M18 4.2l.55 1.45 1.45.55-1.45.55L18 8.2l-.55-1.45-1.45-.55 1.45-.55z" fill="'+f+'"/></g>';
 if(k==='fl'){var p='';for(var i=0;i<5;i++){var a=i*72*Math.PI/180;p+='<ellipse cx="'+(x+Math.sin(a)*10).toFixed(1)+'" cy="'+(y-Math.cos(a)*10).toFixed(1)+'" rx="7" ry="9" transform="rotate('+(i*72)+' '+(x+Math.sin(a)*10).toFixed(1)+' '+(y-Math.cos(a)*10).toFixed(1)+')" fill="'+f+'" stroke="'+s+'" stroke-width="1"/>'}return p+'<circle cx="'+x+'" cy="'+y+'" r="5.5" fill="'+s+'"/>'}
 if(k==='cp'){var l='';for(var i=0;i<3;i++){l+='<line x1="'+(x-Math.cos(i*Math.PI/3)*20).toFixed(1)+'" y1="'+(y-Math.sin(i*Math.PI/3)*20).toFixed(1)+'" x2="'+(x+Math.cos(i*Math.PI/3)*20).toFixed(1)+'" y2="'+(y+Math.sin(i*Math.PI/3)*20).toFixed(1)+'"/>'}return '<g stroke="'+f+'" stroke-width="4" stroke-linecap="round">'+l+'</g><circle cx="'+x+'" cy="'+y+'" r="5" fill="'+s+'"/>'}
 if(k==='mo')return '<g fill="'+f+'" stroke="'+s+'" stroke-width="1.2"><path d="M200 30 C186 14 172 20 178 32 C182 40 194 34 200 30 Z"/><path d="M200 30 C214 14 228 20 222 32 C218 40 206 34 200 30 Z"/><path d="M198 32 L190 52 L196 50 L200 34 Z M202 32 L210 52 L204 50 L200 34 Z"/></g><circle cx="200" cy="30" r="5" fill="'+s+'"/>';
 return '<path d="M200 8 l6.6 14.4 15.8 1.8 -11.8 10.6 3.4 15.6 -14 -8.2 -14 8.2 3.4 -15.6 -11.8 -10.6 15.8 -1.8z" fill="'+f+'" stroke="'+s+'" stroke-width="1.2"/>';
}
/* botones del panel de adornos (crear y dueño) */
function adornosHTML(ad,pre){
 var ic={es:'<path d="M12 3l2.6 5.6 6 .7-4.5 4 1.3 6L12 16.3 6.6 19.3l1.3-6-4.5-4 6-.7z"/>',ro:'<path d="M12 2l6 10-6 10-6-10z"/>',co:'<path d="M12 20C5 15 4 7 8.5 6.5c1.8-.2 3 1 3.5 2.2.5-1.2 1.7-2.4 3.5-2.2C20 7 19 15 12 20z"/>',lu:'<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',fl:'<circle cx="12" cy="6.5" r="3.2"/><circle cx="17.2" cy="10.3" r="3.2"/><circle cx="15.2" cy="16.5" r="3.2"/><circle cx="8.8" cy="16.5" r="3.2"/><circle cx="6.8" cy="10.3" r="3.2"/><circle cx="12" cy="12" r="2"/>',cp:'<path d="M12 2v20M3.3 7l17.4 10M3.3 17L20.7 7"/>',mo:'<path d="M12 11C8 5 3 7 5 11s7 0 7 0zm0 0c4-6 9-4 7 0s-7 0-7 0zm-1 1l-3 8m5-8l3 8"/>',cr:'<path d="M4 18l1-10 4 4 3-7 3 7 4-4 1 10z"/>'};
 var h='<span class="cj-t">✨ Remate <em>'+PUNTAS[ad.pu]+'</em></span><div class="ad-row">'+Object.keys(PUNTAS).map(function(k){return '<button type="button" class="ad-b'+(ad.pu===k?' on':'')+'" data-'+pre+'pu="'+k+'"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">'+ic[k]+'</svg><span>'+PUNTAS[k]+'</span></button>'}).join('')+'</div>';
 h+='<span class="cj-t">Color del remate <em>'+PCOL[ad.pc][0]+'</em></span><div class="cj-sw">'+Object.keys(PCOL).map(function(k){return '<button type="button" class="'+(ad.pc===k?'on':'')+'" aria-label="'+PCOL[k][0]+'" data-'+pre+'pc="'+k+'" style="background:linear-gradient(135deg,'+PCOL[k][2]+','+PCOL[k][1]+')"></button>'}).join('')+'</div>';
 h+='<span class="cj-t">💡 Luces <em>'+LUCES[ad.lu].n+'</em></span><div class="ad-row">'+Object.keys(LUCES).map(function(k){var c=LUCES[k].c,d='';for(var i=0;i<3;i++)d+='<circle cx="'+(6+i*6)+'" cy="'+(i===1?13:11)+'" r="2.6" fill="'+(c.length?c[i%c.length]:'none')+'" stroke="currentColor" stroke-width="'+(c.length?0:1.2)+'"/>';return '<button type="button" class="ad-b'+(ad.lu===k?' on':'')+'" data-'+pre+'lu="'+k+'"><svg viewBox="0 0 24 24" width="24" height="22"><path d="M2 8q10 8 20 0" fill="none" stroke="currentColor" stroke-width="1.3"/>'+d+'</svg><span>'+LUCES[k].n+'</span></button>'}).join('')+'</div>';
 h+='<span class="cj-t">🔴 Bolas <em>'+BOLAS[ad.bo].n+'</em></span><div class="ad-row">'+Object.keys(BOLAS).map(function(k){var c=BOLAS[k].c;return '<button type="button" class="ad-b'+(ad.bo===k?' on':'')+'" data-'+pre+'bo="'+k+'"><svg viewBox="0 0 24 24" width="22" height="22"><path d="M12 2v4" stroke="currentColor" stroke-width="1.4"/>'+(c.length?(k==='an'?'<path d="M12 7c5 3 6 8 0 14C6 15 7 10 12 7z" fill="'+c[0]+'"/><path d="M12 7v14" stroke="#fff" stroke-opacity=".5"/>':'<circle cx="12" cy="14" r="7" fill="'+c[0]+'"/>'+(k==='ce'?'':'<circle cx="9.5" cy="11.5" r="1.8" fill="#fff" opacity=".7"/>')):'<circle cx="12" cy="14" r="7" fill="none" stroke="currentColor" stroke-width="1.4"/>')+'</svg><span>'+BOLAS[k].n+'</span></button>'}).join('')+'</div>';
 return '<div class="ad">'+h+'</div>';
}
/* remate y bolas en 3D */
function a3Punta(T,ad){var c=PCOL[ad.pc],M=new T.MeshStandardMaterial({color:c[1],emissive:c[1],emissiveIntensity:.25,metalness:.55,roughness:.28}),g=new T.Group(),k=ad.pu,ex={depth:.08,bevelEnabled:true,bevelSize:.02,bevelThickness:.02,bevelSegments:2};
 function plano(sh){var m=new T.Mesh(new T.ExtrudeGeometry(sh,ex),M);m.position.z=-.05;g.add(m)}
 if(k==='ro'){var m=new T.Mesh(new T.OctahedronGeometry(.26,0),M);m.scale.set(1,1.55,1);m.position.y=.08;g.add(m)}
 else if(k==='co'){var sh=new T.Shape();sh.moveTo(0,-.3);sh.bezierCurveTo(-.42,-.02,-.3,.3,-.13,.3);sh.bezierCurveTo(-.05,.3,0,.22,0,.16);sh.bezierCurveTo(0,.22,.05,.3,.13,.3);sh.bezierCurveTo(.3,.3,.42,-.02,0,-.3);plano(sh)}
 else if(k==='lu'){var R=.3,d=.15,r=.25,xi=(d*d+R*R-r*r)/(2*d),yi=Math.sqrt(R*R-xi*xi),t1=Math.atan2(yi,xi),sh=new T.Shape();sh.absarc(0,0,R,t1,Math.PI*2-t1,false);sh.absarc(d,0,r,Math.atan2(-yi,xi-d),Math.atan2(yi,xi-d),true);var lm=new T.Mesh(new T.ExtrudeGeometry(sh,{depth:.08,bevelEnabled:true,bevelSize:.025,bevelThickness:.03,bevelSegments:4,curveSegments:40}),M);lm.position.z=-.05;var lg=new T.Group();lg.add(lm);var es=new T.Shape();for(var j=0;j<8;j++){var an=j/8*Math.PI*2+Math.PI/2,rr=j%2?.025:.075;j?es.lineTo(Math.cos(an)*rr,Math.sin(an)*rr):es.moveTo(Math.cos(an)*rr,Math.sin(an)*rr)}var em=new T.Mesh(new T.ExtrudeGeometry(es,{depth:.03,bevelEnabled:false}),M);em.position.set(.2,.05,-.015);lg.add(em);lg.rotation.z=.55;g.add(lg)}
 else if(k==='fl'){for(var i=0;i<5;i++){var a=i/5*Math.PI*2,p=new T.Mesh(new T.SphereGeometry(.13,16,12),M);p.scale.set(1,1.3,.45);p.position.set(Math.sin(a)*.15,Math.cos(a)*.15,0);p.rotation.z=-a;g.add(p)}var ce=new T.Mesh(new T.SphereGeometry(.08,14,10),new T.MeshStandardMaterial({color:c[2],roughness:.4}));ce.position.z=.04;g.add(ce)}
 else if(k==='cp'){for(var i=0;i<3;i++){var b=new T.Mesh(new T.BoxGeometry(.06,.62,.05),M);b.rotation.z=i*Math.PI/3;g.add(b);for(var s=-1;s<=1;s+=2){var d=new T.Mesh(new T.SphereGeometry(.045,10,8),M);d.position.set(-Math.sin(i*Math.PI/3)*.31*s,Math.cos(i*Math.PI/3)*.31*s,0);g.add(d)}}}
 else if(k==='mo'){var tor=new T.TorusGeometry(.13,.045,10,24);[-1,1].forEach(function(s){var m=new T.Mesh(tor,M);m.scale.set(1.2,.75,1);m.position.set(s*.14,.04,0);m.rotation.z=s*.35;g.add(m);var t=new T.Mesh(new T.BoxGeometry(.07,.3,.03),M);t.position.set(s*.08,-.17,0);t.rotation.z=s*.35;g.add(t)});g.add(new T.Mesh(new T.SphereGeometry(.07,12,10),M))}
 else if(k==='cr'){var ri=new T.Mesh(new T.CylinderGeometry(.24,.21,.16,24,1,true),M);M.side=T.DoubleSide;g.add(ri);for(var i=0;i<6;i++){var a=i/6*Math.PI*2,p=new T.Mesh(new T.ConeGeometry(.055,.16,8),M);p.position.set(Math.cos(a)*.22,.15,Math.sin(a)*.22);g.add(p);var gm=new T.Mesh(new T.SphereGeometry(.035,8,6),new T.MeshStandardMaterial({color:[0xe2483f,0x3f78e0,0x2fa36f][i%3],roughness:.2}));gm.position.set(Math.cos(a)*.235,.02,Math.sin(a)*.235);g.add(gm)}g.position.y=-.08}
 else{var sh=new T.Shape();for(var j=0;j<10;j++){var an=j/10*Math.PI*2+Math.PI/2,rr=j%2?.14:.34;j?sh.lineTo(Math.cos(an)*rr,Math.sin(an)*rr):sh.moveTo(Math.cos(an)*rr,Math.sin(an)*rr)}plano(sh)}
 return g}
function a3Bolas(T,ad,arbol){var B=BOLAS[ad.bo];if(!B||!B.c.length)return;var k=ad.bo,geo;
 if(k==='an'){var pts=[];for(var i=0;i<=12;i++){var t=i/12,y=-.16+t*.32,r=Math.sin(Math.PI*Math.pow(t,.85))*.12*(1-.25*t);pts.push(new T.Vector2(Math.max(.001,r),y))}geo=new T.LatheGeometry(pts,10)}else geo=new T.SphereGeometry(.105,18,14);
 var cap=new T.CylinderGeometry(.025,.025,.04,8),capM=new T.MeshStandardMaterial({color:0xc9a24e,metalness:.8,roughness:.3});
 for(var q=0;q<28;q++){var t=.04+q/28*.82,yy=.6+t*3.45,ra=1.9*(1-t)+.18,a=q*2.4+1.5,col=B.c[q%B.c.length],p={color:col,roughness:.35,metalness:.2};
  if(k==='cr'){p.roughness=.08;p.clearcoat=1;p.metalness=.25}else if(k==='ce'){p.roughness=.9;p.metalness=0}else if(k==='do'||k==='pl'){p.metalness=1;p.roughness=.2}else if(k==='an'){p.metalness=.55;p.roughness=.35;p.flatShading=true}
  var m=new T.Mesh(geo,new T.MeshPhysicalMaterial(p));m.position.set(Math.cos(a)*ra,yy-.12,Math.sin(a)*ra);arbol.add(m);var c=new T.Mesh(cap,capM);c.position.set(m.position.x,m.position.y+(k==='an'?.17:.12),m.position.z);arbol.add(c)}}


/* ---------- v17 (17 dic): mientras eliges colores, remate, luces o bolas, el árbol baja contigo (queda fijo arriba) ---------- */
var DOCK={on:false,esc:null,ph:null,el:null,sec:null,f:null};
function dockQuita(){if(DOCK.on)dockSuelta();if(DOCK.f){removeEventListener('scroll',DOCK.f);removeEventListener('resize',DOCK.f)}if(DOCK.el)DOCK.el.remove();DOCK={on:false,esc:null,ph:null,el:null,sec:null,f:null}}
function dockSuelta(){var d=DOCK;if(!d.on)return;d.on=false;if(d.ph&&d.ph.parentNode){d.ph.parentNode.insertBefore(d.esc,d.ph);d.ph.remove()}d.ph=null;d.el.classList.remove('ver')}
function dockEscena(esc,secs){dockQuita();if(!esc)return;var hero=esc.closest('.hero'),el=document.createElement('div');el.className='esc-dock';document.body.appendChild(el);
 DOCK.esc=esc;DOCK.el=el;DOCK.sec=secs;var pend=0;
 function rango(){var t=1e9,b=-1e9;secs().forEach(function(x){if(!x||!x.offsetParent||x.closest('details:not([open])'))return;var r=x.getBoundingClientRect();t=Math.min(t,r.top);b=Math.max(b,r.bottom)});return {t:t,b:b}}
 function mira(){pend=0;if(!document.body.contains(esc)){dockQuita();return}var dh=Math.min(innerHeight*.4,340),ref=DOCK.on?DOCK.ph:esc,rr=ref.getBoundingClientRect(),g=rango();
  var quiere=rr.bottom<dh*.55&&g.t<innerHeight*.85&&g.b>dh+60;
  if(quiere&&!DOCK.on){var bg=hero?getComputedStyle(hero).backgroundImage:'';el.style.setProperty('--dh',dh+'px');el.style.backgroundImage=bg&&bg!=='none'?bg:'';if(hero)el.style.backgroundColor=getComputedStyle(hero).backgroundColor;
   var ph=document.createElement('div');ph.className='esc-ph';ph.style.height=esc.offsetHeight+'px';esc.parentNode.insertBefore(ph,esc);DOCK.ph=ph;el.appendChild(esc);DOCK.on=true;el.classList.add('ver')}
  else if(!quiere&&DOCK.on)dockSuelta()}
 DOCK.f=function(){if(!pend){pend=1;requestAnimationFrame(mira)}};addEventListener('scroll',DOCK.f,{passive:true});addEventListener('resize',DOCK.f);mira()}

/* ---- escenas nuevas: cada mensaje es un adorno tocable (clase .adorno, data-i) ---- */
function colDe(g){var k=cajaDe(g);return k?k.c:(COLS[g.icono]||COLS.rojo)[0]}
function emoT(x,y,s,e){return '<text x="'+x.toFixed(1)+'" y="'+(y+s*.36).toFixed(1)+'" text-anchor="middle" font-size="'+s+'">'+esc(e||'🎁')+'</text>'}
function adG(i,inner,cls){return '<g class="adorno '+(cls||'fl')+'" data-i="'+i+'" style="animation-delay:'+((i*397)%2600)+'ms">'+inner+'</g>'}
function estrellaP(x,y,r,r2){var p='';for(var k=0;k<10;k++){var a=-Math.PI/2+k*Math.PI/5,rr=k%2?(r2||r*.45):r;p+=(k?'L':'M')+(x+Math.cos(a)*rr).toFixed(1)+' '+(y+Math.sin(a)*rr).toFixed(1)}return p+'Z'}
function corazonP(x,y,s){return 'M'+x+' '+(y+s*.9)+' C'+(x-s*1.3)+' '+(y+s*.1)+' '+(x-s*.9)+' '+(y-s*.9)+' '+x+' '+(y-s*.35)+' C'+(x+s*.9)+' '+(y-s*.9)+' '+(x+s*1.3)+' '+(y+s*.1)+' '+x+' '+(y+s*.9)+'Z'}
function cielo(n,y2,seed){var s='';for(var i=0;i<n;i++){s+='<circle class="tit" cx="'+(rnd(i+seed)*400).toFixed(0)+'" cy="'+(rnd(i+seed+90)*y2).toFixed(0)+'" r="'+(.6+rnd(i+seed+40)*1.3).toFixed(1)+'" fill="#fff" style="animation-delay:'+((i*331)%3000)+'ms"/>'}return s}
function mas(n,max,x,y){return n>max?'<g><rect x="'+(x-30)+'" y="'+(y-16)+'" width="60" height="24" rx="12" fill="rgba(0,0,0,.45)"/><text x="'+x+'" y="'+(y+1)+'" text-anchor="middle" fill="#fff" font-size="13" font-weight="800" font-family="Nunito,sans-serif">+'+(n-max)+'</text></g>':''}
function anioDe(o){var d=o&&o.abre?new Date(o.abre):new Date();var y=d.getFullYear();if(d.getMonth()===11)y++;return y}
function ciudad(y,col,seed){var s='',x=0,k=0;while(x<400){var w=18+rnd(k+seed)*24,h=40+rnd(k+seed+7)*80;s+='<rect x="'+x.toFixed(0)+'" y="'+(y-h).toFixed(0)+'" width="'+w.toFixed(0)+'" height="'+(h+60).toFixed(0)+'" fill="'+col+'"/>';
  for(var yy=y-h+8;yy<y+40;yy+=11)for(var xx=x+4;xx<x+w-5;xx+=7){if(rnd(xx*3+yy)<.32)s+='<rect class="ven" x="'+xx.toFixed(0)+'" y="'+yy.toFixed(0)+'" width="3" height="4" fill="#ffd98a" style="animation-delay:'+((xx*yy)%5000)+'ms"/>'}x+=w;k++}return s}
var AMIS='<text x="200" y="34" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="21" fill="#fff">¡Feliz día del Amor y la Amistad!</text>';
/* v22: boda */
var XVT='<text x="200" y="34" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="21" fill="#fff">¡Felices XV! 👑</text>';
function TTL(t,c){return '<text x="200" y="34" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="21" fill="'+c+'">'+t+'</text>'}
var BST='<text x="200" y="34" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="21" fill="#fff">¡Bienvenido, bebé! 🍼</text>';
var BODAT='<text x="200" y="34" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="21" fill="#fff">¡Vivan los novios! 💍</text>';
function rosaB(x,y,r,c){var p='<circle cx="'+x.toFixed(1)+'" cy="'+y.toFixed(1)+'" r="'+r+'" fill="'+c+'"/>';for(var k=0;k<3;k++){var rr=r*(.78-k*.22);p+='<path d="M'+(x-rr).toFixed(1)+' '+y.toFixed(1)+' a'+rr.toFixed(1)+' '+rr.toFixed(1)+' 0 1 1 '+(rr*2).toFixed(1)+' 0" fill="none" stroke="#fff" stroke-opacity=".45" stroke-width="1.3" transform="rotate('+(k*70)+' '+x.toFixed(1)+' '+y.toFixed(1)+')"/>'}return p}
var ESC={
/* ===== NAVIDAD ===== */
'nv-chimenea':{n:'Chimenea con botas',t:'La chimenea de',bg:'linear-gradient(170deg,#3a1d14,#5a2a1a 55%,#2a120c)',img:['#3a1d14','#2a120c'],fx:'chispas',
 svg:function(R){var s='<rect x="0" y="380" width="400" height="60" fill="#6b3a22"/><rect x="0" y="380" width="400" height="6" fill="#8a5232"/>';
  s+='<rect x="70" y="150" width="260" height="232" rx="6" fill="#9c4a33"/>';for(var r=0;r<11;r++)for(var c=0;c<8;c++){var x=72+c*33+(r%2?16:0);if(x>300)continue;s+='<rect x="'+x+'" y="'+(152+r*21)+'" width="31" height="19" rx="2" fill="'+(rnd(r*9+c)<.5?'#a9553c':'#8f4230')+'"/>'}
  s+='<rect x="120" y="250" width="160" height="132" rx="70" fill="#1a0c08"/><rect x="120" y="320" width="160" height="62" fill="#1a0c08"/>';
  s+='<g class="llamas"><path class="llama" d="M150 380 q10 -60 30 -80 q-4 40 20 50 q6 -40 24 -60 q4 50 26 90z" fill="#ff8a2a"/><path class="llama l2" d="M170 380 q8 -40 22 -52 q0 30 16 36 q6 -26 16 -38 q4 34 12 54z" fill="#ffd166"/></g><rect x="140" y="372" width="120" height="10" rx="5" fill="#5a2e17"/>';
  s+='<rect x="50" y="136" width="300" height="20" rx="4" fill="#5a2e17"/><rect x="50" y="136" width="300" height="5" fill="#7a4526"/>';
  s+='<path d="M70 136 Q200 100 330 136" stroke="#2f8f68" stroke-width="7" fill="none"/>';for(var j=0;j<9;j++){var t=j/8,gx=70+260*t,gy=136-Math.sin(t*Math.PI)*25;s+='<circle class="bombilla" cx="'+gx.toFixed(0)+'" cy="'+gy.toFixed(0)+'" r="3.6" fill="'+['#ffd36b','#ff7a6b','#7fd4ff'][j%3]+'" style="animation-delay:'+(j*200)+'ms"/>'}
  s+='<rect x="168" y="96" width="64" height="40" rx="4" fill="#f6ecc4"/><circle cx="200" cy="116" r="15" fill="#fff" stroke="#5a2e17" stroke-width="2"/><path d="M200 116 V106 M200 116 h8" stroke="#5a2e17" stroke-width="2"/>';
  var n=R.length,max=12,pos=[];for(var k=0;k<Math.min(n,max);k++){var fila=k<7?0:1,idx=fila?k-7:k,cnt=fila?5:7;pos.push([fila?95+idx*52:72+idx*42.5,fila?40:156])}
  pos.forEach(function(p,i){var g=R[i],c=colDe(g),x=p[0],y=p[1];s+=adG(i,'<line x1="'+x+'" y1="'+(y-6)+'" x2="'+x+'" y2="'+(y+4)+'" stroke="#e8d9a8" stroke-width="1.4"/><path d="M'+(x-10)+' '+(y+4)+' h20 v34 q0 8 8 10 l10 3 q6 2 4 9 q-2 6 -12 4 l-26 -6 q-6 -2 -6 -9z" fill="'+c+'"/><rect x="'+(x-12)+'" y="'+(y+2)+'" width="24" height="10" rx="3" fill="#fff"/>'+emoT(x,y+26,12,g.emoji),'')});
  return s+mas(n,max,360,60)}},
'nv-casita':{n:'Casita de jengibre',t:'La casita de',bg:'linear-gradient(170deg,#14244a,#1f3b6d 60%,#2b4f86)',img:['#14244a','#2b4f86'],fx:'nieve',
 svg:function(R){var s=cielo(30,150,5)+'<ellipse cx="200" cy="412" rx="200" ry="34" fill="#eef6ff"/>';
  s+='<path d="M90 230 L200 120 L310 230 Z" fill="#7a3e1d"/><rect x="100" y="222" width="200" height="170" fill="#b3672f"/>';
  s+='<path d="M80 236 L200 110 L320 236" stroke="#fff" stroke-width="14" fill="none" stroke-linejoin="round"/>';for(var j=0;j<9;j++){var t=j/8;s+='<circle cx="'+(84+232*t).toFixed(0)+'" cy="'+(236+(t<.5?-252*t:-252*(1-t))).toFixed(0)+'" r="7" fill="#fff"/>'}
  s+='<path d="M100 236 q12 14 24 0 q12 14 24 0 q12 14 24 0 q12 14 24 0 q12 14 24 0 q12 14 24 0 q12 14 24 0 q12 14 24 0" stroke="#fff" stroke-width="6" fill="none"/>';
  s+='<rect x="175" y="300" width="50" height="92" rx="25" fill="#5a2a12"/><circle cx="214" cy="348" r="3" fill="#ffd166"/><path d="M175 300 q25 -30 50 0" stroke="#fff" stroke-width="5" fill="none"/>';
  [[130,262],[270,262]].forEach(function(w){s+='<rect class="ventana" x="'+(w[0]-22)+'" y="'+w[1]+'" width="44" height="40" rx="6" fill="#ffd98a" stroke="#fff" stroke-width="5"/><path d="M'+w[0]+' '+w[1]+' v40 M'+(w[0]-22)+' '+(w[1]+20)+' h44" stroke="#fff" stroke-width="3"/>'});
  s+='<rect x="250" y="130" width="26" height="50" fill="#8f4230"/><rect x="246" y="124" width="34" height="10" rx="3" fill="#fff"/>';
  for(var c=0;c<10;c++){s+='<rect x="'+(104+c*20)+'" y="384" width="8" height="8" rx="2" fill="'+['#e2483f','#2fa36f','#f0b630'][c%3]+'"/>'}
  var n=R.length,max=16,P=[[135,200],[165,170],[200,140],[235,170],[265,200],[118,330],[150,350],[250,350],[282,330],[118,370],[282,370],[200,250],[150,226],[250,226],[200,196],[200,280]];
  P.slice(0,Math.min(n,max)).forEach(function(p,i){var g=R[i];s+=adG(i,'<circle cx="'+p[0]+'" cy="'+p[1]+'" r="11" fill="'+colDe(g)+'" stroke="#fff" stroke-width="2"/><circle cx="'+(p[0]-3)+'" cy="'+(p[1]-4)+'" r="3" fill="#fff" opacity=".6"/>'+emoT(p[0],p[1],11,g.emoji),'pop')});
  return s+mas(n,max,350,410)}},
'nv-trineo':{n:'Trineo de Santa',t:'El trineo de',bg:'linear-gradient(175deg,#060b24,#10204d 60%,#1c3570)',img:['#060b24','#1c3570'],fx:'nieve',
 svg:function(R){var s=cielo(70,300,11)+'<circle cx="300" cy="90" r="46" fill="#f6ecc4"/><circle cx="318" cy="78" r="44" fill="#10204d" opacity=".25"/>';
  s+='<path d="M0 380 Q100 340 200 372 T400 360 V440 H0Z" fill="#e9f2ff"/><path d="M0 400 Q120 372 240 398 T400 392 V440 H0Z" fill="#fff"/>';
  for(var h=0;h<5;h++){var x=30+h*78,y=372+rnd(h+3)*12;s+='<rect x="'+x+'" y="'+(y-24)+'" width="34" height="26" fill="#3a2a55"/><path d="M'+(x-4)+' '+(y-22)+' L'+(x+17)+' '+(y-40)+' L'+(x+38)+' '+(y-22)+'Z" fill="#fff"/><rect class="ventana" x="'+(x+12)+'" y="'+(y-16)+'" width="10" height="10" fill="#ffd98a"/>'}
  s+='<g class="vuela"><g transform="translate(70,150)"><path d="M0 30 q20 10 60 0 l10 -20 h-70z" fill="#c62828"/><path d="M-6 34 q40 14 84 0" stroke="#f0b630" stroke-width="3" fill="none"/><circle cx="40" cy="6" r="12" fill="#2f8f68"/><circle cx="20" cy="0" r="9" fill="#f0b630"/>'+
   '<g fill="#7a4a2a"><path d="M90 20 q16 -12 30 -4 l8 -10 4 4 -6 10 q4 8 -6 12 z"/><path d="M130 14 q16 -12 30 -4 l8 -10 4 4 -6 10 q4 8 -6 12 z"/></g><circle cx="167" cy="6" r="2.6" fill="#ff3b30"/><path d="M70 20 h100" stroke="#d8c48a" stroke-width="1"/></g></g>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+21)*340,y=40+rnd(i+33)*210;s+=adG(i,'<path d="'+estrellaP(x,y,13)+'" fill="#ffe08a" stroke="'+colDe(g)+'" stroke-width="1.5"/>'+emoT(x,y+1,9,g.emoji),'pop')}
  return s+mas(n,max,350,420)}},
/* ===== AÑO NUEVO ===== */
'an-globos':{n:'Letras de globo',t:'El Año Nuevo de',bg:'radial-gradient(120% 80% at 50% 0%,#2b1a5e,#120c2c 55%,#07060f)',img:['#2b1a5e','#07060f'],fx:'fuegos',
 svg:function(R,o){var a=anioDe(o),s='<defs><linearGradient id="oroL" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff7d1"/><stop offset=".35" stop-color="#ffd166"/><stop offset=".7" stop-color="#c98a12"/><stop offset="1" stop-color="#ffe9a0"/></linearGradient><linearGradient id="arcoL" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#ff6b9a"/><stop offset=".33" stop-color="#ffd166"/><stop offset=".66" stop-color="#7ae1ff"/><stop offset="1" stop-color="#b18cff"/></linearGradient></defs>'+cielo(50,440,3);
  s+='<g class="letras" font-family="Fraunces,Georgia,serif" font-weight="900" text-anchor="middle" fill="url(#oroL)" stroke="#6b4300" stroke-width="1.2"><text x="200" y="74" font-size="46">¡FELIZ</text><text x="200" y="128" font-size="46">AÑO NUEVO!</text></g>';
  s+='<text x="200" y="210" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="84" fill="url(#arcoL)" class="brilla">'+a+'</text>';
  [[60,300,'#ff6b9a'],[340,290,'#7ae1ff'],[30,380,'#ffd166'],[370,372,'#b18cff']].forEach(function(b,i){s+='<g class="fl" style="animation-delay:'+(i*500)+'ms"><path d="M'+b[0]+' '+(b[1]+28)+' q-6 30 4 70" stroke="#bbb" fill="none" stroke-width=".8"/><ellipse cx="'+b[0]+'" cy="'+b[1]+'" rx="20" ry="25" fill="'+b[2]+'"/><ellipse cx="'+(b[0]-7)+'" cy="'+(b[1]-8)+'" rx="5" ry="8" fill="#fff" opacity=".45"/></g>'});
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=80+rnd(i+5)*240,y=240+rnd(i+15)*170;s+=adG(i,'<circle cx="'+x+'" cy="'+y+'" r="15" fill="#ffd166" opacity=".18"/><path d="'+estrellaP(x,y,13)+'" fill="#ffe9a0"/>'+emoT(x,y+1,9,g.emoji),'pop')}
  return s+mas(n,max,350,425)}},
'an-bola':{n:'La bola de medianoche',t:'El Año Nuevo de',bg:'linear-gradient(#050817,#0d1838 45%,#1b2a5a)',img:['#050817','#1b2a5a'],fx:'fuegos',
 svg:function(R,o){var a=anioDe(o),s='<defs><radialGradient id="bolaG" cx="35%" cy="30%" r="75%"><stop offset="0" stop-color="#fff"/><stop offset=".25" stop-color="#cfe6ff"/><stop offset=".6" stop-color="#5f86c9"/><stop offset="1" stop-color="#1b2a5a"/></radialGradient><filter id="neon" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="3" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter></defs>'+cielo(60,260,7);
  s+='<text x="200" y="58" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="40" fill="#fff" stroke="#ff4fd8" stroke-width="1" filter="url(#neon)" class="neon">¡Feliz Año Nuevo!</text><text x="200" y="96" text-anchor="middle" font-family="Nunito,sans-serif" font-weight="800" font-size="26" letter-spacing="6" fill="#fff" stroke="#46d9ff" stroke-width=".8" filter="url(#neon)">'+a+'</text>';
  s+=ciudad(390,'#0a1028',13)+'<rect x="196" y="140" width="8" height="250" fill="#3a4a78"/><rect x="170" y="380" width="60" height="12" rx="3" fill="#3a4a78"/>';
  var f=0;if(o&&o.abre){var ms=new Date(o.abre).getTime()-Date.now();f=Math.max(0,Math.min(1,1-ms/864e5))}var by=165+f*190;
  s+='<g transform="translate(200,'+by.toFixed(0)+')"><circle r="44" fill="#9cc3ff" opacity=".2"/><circle r="32" fill="url(#bolaG)" stroke="#9cc3ff"/>';for(var k=-24;k<=24;k+=12)s+='<ellipse rx="'+Math.sqrt(1024-k*k).toFixed(1)+'" ry="3" cy="'+k+'" fill="none" stroke="rgba(255,255,255,.25)"/>';
  var n=R.length,max=30;for(var i=0;i<Math.min(n,max);i++){var g=R[i],an=i*2.4,rr=6+(i*7)%22;s+=adG(i,'<circle cx="'+(Math.cos(an)*rr).toFixed(1)+'" cy="'+(Math.sin(an)*rr*.9).toFixed(1)+'" r="4.2" fill="'+colDe(g)+'" stroke="#fff" stroke-width=".8"/>','luz')}
  return s+'</g>'+mas(n,max,350,430)}},
'an-brindis':{n:'Brindis',t:'El brindis de',bg:'radial-gradient(90% 70% at 50% 30%,#3a1030,#1a0716 60%,#0b0410)',img:['#3a1030','#0b0410'],fx:'chispas',
 svg:function(R,o){var a=anioDe(o),s='<defs><linearGradient id="vinoB" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff2b0"/><stop offset="1" stop-color="#e0a526"/></linearGradient><linearGradient id="oroB" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff5d6"/><stop offset=".55" stop-color="#f6c445"/><stop offset="1" stop-color="#b8800f"/></linearGradient></defs>';
  for(var b=0;b<18;b++)s+='<circle cx="'+(rnd(b+70)*400).toFixed(0)+'" cy="'+(rnd(b+80)*440).toFixed(0)+'" r="'+(6+rnd(b+90)*18).toFixed(0)+'" fill="#f6c445" opacity=".06"/>';
  s+='<text x="200" y="66" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="44" fill="url(#oroB)" stroke="#5a3a00" stroke-width=".6">Feliz Año Nuevo</text><text x="200" y="96" text-anchor="middle" font-family="Nunito,sans-serif" font-weight="900" font-size="13" letter-spacing="5" fill="#f6c445">BRINDEMOS POR '+a+'</text>';
  [[-1,150],[1,250]].forEach(function(k){s+='<g class="copa" transform="translate('+k[1]+',290) rotate('+(k[0]*-8)+')"><path d="M-26 -70 L26 -70 L16 6 Q0 18 -16 6z" fill="rgba(255,255,255,.12)" stroke="rgba(255,255,255,.85)" stroke-width="2"/><path d="M-22 -46 L22 -46 L15 4 Q0 14 -15 4z" fill="url(#vinoB)" opacity=".92"/><rect x="-2" y="12" width="4" height="64" fill="rgba(255,255,255,.85)"/><ellipse cx="0" cy="78" rx="24" ry="5" fill="rgba(255,255,255,.85)"/><path d="M-20 -64 L-13 0" stroke="#fff" stroke-width="3" opacity=".45" stroke-linecap="round"/></g>'});
  s+='<path d="M186 210 l6 -10 l6 10 l6 -10 l6 10" stroke="#ffe7a3" stroke-width="2" fill="none" class="tit"/>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=40+rnd(i+41)*320,y=120+rnd(i+51)*110;s+=adG(i,'<circle cx="'+x+'" cy="'+y+'" r="13" fill="rgba(255,231,163,.85)" stroke="#fff" stroke-width=".8"/><circle cx="'+(x-4)+'" cy="'+(y-5)+'" r="3" fill="#fff" opacity=".7"/>'+emoT(x,y+1,10,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'an-uvas':{n:'Las 12 uvas',t:'Las uvas de',bg:'linear-gradient(#0b0a2a,#2a1650 60%,#4a1f5c)',img:['#0b0a2a','#4a1f5c'],fx:'fuegos',
 svg:function(R,o){var a=anioDe(o),s='<defs><radialGradient id="uvaG" cx="40%" cy="35%" r="65%"><stop offset="0" stop-color="#c99bff"/><stop offset=".6" stop-color="#7a3fd0"/><stop offset="1" stop-color="#3d1a7a"/></radialGradient><linearGradient id="oroU" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff2b8"/><stop offset="1" stop-color="#e0a526"/></linearGradient></defs>'+cielo(60,260,17);
  s+='<text x="200" y="46" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="30" fill="url(#oroU)">¡Feliz '+a+'!</text>';
  s+='<g transform="translate(200,140)"><circle r="56" fill="#1d1440" stroke="url(#oroU)" stroke-width="6"/>';for(var h=0;h<12;h++){var an=h*Math.PI/6;s+='<circle cx="'+(Math.sin(an)*45).toFixed(1)+'" cy="'+(-Math.cos(an)*45).toFixed(1)+'" r="'+(h%3?2:3.6)+'" fill="#ffe9a8"/>'}
  s+='<line x1="0" y1="4" x2="0" y2="-30" stroke="#fff" stroke-width="5" stroke-linecap="round" transform="rotate(-6)"/><line class="aguja" x1="0" y1="6" x2="0" y2="-44" stroke="#ffd166" stroke-width="3" stroke-linecap="round"/><circle r="5" fill="#ffd166"/></g>';
  var n=R.length;if(n>=12)s+='<circle class="halo12" cx="200" cy="140" r="64" fill="none" stroke="#ffd166" stroke-width="3"/>';
  s+=ciudad(430,'#140d2e',23);
  s+='<g transform="translate(200,262)"><path d="M0 -24 C4 -36 12 -40 22 -38" stroke="#6b8f3a" stroke-width="3.5" fill="none"/><path d="M6 -30 q16 -12 26 2 q-14 5 -26 -2z" fill="#7cbf4a"/>';
  var P=[],fil=[5,4,3,2,1],yy=-8;fil.forEach(function(c,f){for(var k=0;k<c;k++)P.push([(k-(c-1)/2)*26,yy+f*22])});[[-64,0],[64,0],[-52,22],[52,22]].forEach(function(p){P.push(p)});
  var max=P.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=P[i];s+=adG(i,'<circle cx="'+p[0]+'" cy="'+p[1]+'" r="13" fill="url(#uvaG)"/><circle cx="'+(p[0]-4)+'" cy="'+(p[1]-5)+'" r="3.4" fill="#fff" opacity=".55"/>'+emoT(p[0],p[1]+1,11,g.emoji),'pop')}
  return s+'</g>'+mas(n,max,350,425)}},
/* ===== REYES ===== */
're-rosca':{n:'Rosca de Reyes',t:'La rosca de',bg:'linear-gradient(#1c1240,#3b1d6b 55%,#6a2f7a)',img:['#1c1240','#6a2f7a'],fx:'estrellas',
 svg:function(R){var s='<defs><radialGradient id="panR"><stop offset="0" stop-color="#f3c27a"/><stop offset=".7" stop-color="#c97a2c"/><stop offset="1" stop-color="#8a4a17"/></radialGradient></defs>'+cielo(60,220,31);
  s+='<g transform="translate(320,70)"><circle r="24" fill="#ffd166" opacity=".25" class="tit"/><path d="M0 -16 L3.5 -3.5 L16 0 L3.5 3.5 L0 16 L-3.5 3.5 L-16 0 L-3.5 -3.5Z" fill="#fff6c0"/></g>';
  s+='<path d="M0 250 Q100 228 200 246 T400 238 V440 H0Z" fill="#2a1650"/>';
  s+='<g class="camina">';['#ffd166','#ff8a3d','#7be07b'].forEach(function(c,i){var x=40+i*24;s+='<path d="M'+(x-7)+' 248 q2 -14 7 -14 q5 0 7 14z" fill="#140a2a"/><circle cx="'+x+'" cy="230" r="4" fill="#140a2a"/><path d="M'+(x-4)+' 226 l2 -5 l2 4 l2 -4 l2 5z" fill="'+c+'"/>'});s+='</g>';
  s+='<g transform="translate(200,330)"><ellipse rx="150" ry="74" fill="url(#panR)"/><ellipse rx="78" ry="30" fill="#2a1650"/>';for(var k=0;k<30;k++){var an=k/30*6.283;s+='<ellipse cx="'+(Math.cos(an)*114).toFixed(1)+'" cy="'+(Math.sin(an)*52).toFixed(1)+'" rx="'+(5+rnd(k)*5).toFixed(1)+'" ry="2.6" fill="#fff6e0" opacity=".85" transform="rotate('+((rnd(k+3)-.5)*60).toFixed(0)+' '+(Math.cos(an)*114).toFixed(1)+' '+(Math.sin(an)*52).toFixed(1)+')"/>'}
  var n=R.length,max=16;for(var i=0;i<Math.min(n,max);i++){var g=R[i],an2=i/max*6.283+.2,x=Math.cos(an2)*116,y=Math.sin(an2)*53;s+=adG(i,'<rect x="'+(x-14).toFixed(1)+'" y="'+(y-6).toFixed(1)+'" width="28" height="12" rx="6" fill="'+['#ffd166','#ff8a3d','#7be07b','#ff4f6d'][i%4]+'" transform="rotate('+(i*23)+' '+x.toFixed(1)+' '+y.toFixed(1)+')"/>'+emoT(x,y,10,g.emoji),'pop')}
  return s+'</g>'+mas(n,max,350,425)}},
're-camellos':{n:'Reyes en camello',t:'Los Reyes para',bg:'linear-gradient(#0c0a2a,#2a1a5c 55%,#a55a3a)',img:['#0c0a2a','#a55a3a'],fx:'estrellas',
 svg:function(R){var s=cielo(80,260,41)+'<g transform="translate(300,64)"><circle r="34" fill="#fff6c0" opacity=".18" class="tit"/><path d="M0 -26 L5 -5 L26 0 L5 5 L0 26 L-5 5 L-26 0 L-5 -5Z" fill="#fffbe0"/><path d="M0 26 L-140 260" stroke="#fff6c0" stroke-width="10" opacity=".08"/></g>';
  s+='<path d="M0 320 Q90 270 190 310 T400 290 V440 H0Z" fill="#c9824a"/><path d="M0 360 Q120 320 250 356 T400 346 V440 H0Z" fill="#e0a060"/>';
  function camello(x,y,c){return '<g transform="translate('+x+','+y+')"><path d="M0 0 q10 -26 28 -20 q8 -16 20 -2 q14 -4 18 -20 l6 -2 q2 12 -6 20 q-2 18 -18 22 l2 26 h-5 l-3 -22 h-24 l-2 22 h-5 l1 -24 q-12 -2 -12 0z" fill="#3a2414"/><path d="M26 -24 q-2 -14 8 -16 q6 4 2 14z" fill="'+c+'"/><path d="M28 -40 l3 -8 l3 6 l3 -6 l3 8z" fill="'+c+'"/></g>'}
  s+='<g class="camina">'+camello(30,300,'#ffd166')+camello(100,292,'#ff8a3d')+camello(170,300,'#7be07b')+'</g>';
  var n=R.length,max=16;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+(i%8)*46+(rnd(i)*10),y=i<8?392:420,c=colDe(g);s+=adG(i,'<rect x="'+(x-13)+'" y="'+(y-12)+'" width="26" height="20" rx="3" fill="'+c+'"/><rect x="'+(x-15)+'" y="'+(y-16)+'" width="30" height="7" rx="2" fill="'+c+'"/><rect x="'+(x-2)+'" y="'+(y-16)+'" width="4" height="24" fill="#ffd166"/>'+emoT(x,y-26,10,g.emoji),'pop')}
  return s+mas(n,max,360,40)}},
're-zapatos':{n:'Zapatitos en la ventana',t:'Los zapatitos de',bg:'linear-gradient(#24124a,#3b2275 60%,#4d2a6a)',img:['#24124a','#4d2a6a'],fx:'estrellas',
 svg:function(R){var s='<rect x="90" y="40" width="220" height="210" rx="10" fill="#0e0a2a" stroke="#c9a46a" stroke-width="10"/>'+'<g>'+cielo(30,200,51).replace(/cx="(\d+)"/g,function(m,x){return 'cx="'+(100+(+x)*0.5)+'"'}).replace(/cy="(\d+)"/g,function(m,y){return 'cy="'+(50+(+y)*0.9)+'"'})+'</g>';
  s+='<path d="M200 40 V250 M90 145 H310" stroke="#c9a46a" stroke-width="7"/><g transform="translate(260,86)"><path d="M0 -14 L3 -3 L14 0 L3 3 L0 14 L-3 3 L-14 0 L-3 -3Z" fill="#fff6c0"/><circle r="18" fill="#ffd166" opacity=".2" class="tit"/></g>';
  s+='<rect x="70" y="248" width="260" height="14" rx="4" fill="#c9a46a"/><rect x="0" y="330" width="400" height="110" fill="#6a3f2a"/><rect x="0" y="330" width="400" height="6" fill="#8a5a3a"/>';
  function zap(x,c){return '<path d="M'+x+' 330 q0 -22 14 -22 q10 0 12 10 q14 4 18 12z" fill="'+c+'"/>'}s+=zap(120,'#d64545')+zap(150,'#d64545')+zap(220,'#3f78e0')+zap(250,'#3f78e0')+zap(300,'#2fa36f')+zap(330,'#2fa36f');
  var n=R.length,max=18;for(var i=0;i<Math.min(n,max);i++){var g=R[i],fila=Math.floor(i/6),x=40+(i%6)*62+(fila%2?28:0),y=372+fila*26,c=colDe(g);s+=adG(i,'<rect x="'+(x-14)+'" y="'+(y-12)+'" width="28" height="22" rx="3" fill="'+c+'"/><rect x="'+(x-16)+'" y="'+(y-17)+'" width="32" height="7" rx="2" fill="'+c+'"/><rect x="'+(x-2)+'" y="'+(y-17)+'" width="4" height="27" fill="#ffd166"/><circle cx="'+x+'" cy="'+(y-19)+'" r="3.4" fill="#ffd166"/>'+emoT(x+16,y-22,10,g.emoji),'pop')}
  return s+mas(n,max,360,300)}},
/* ===== CUMPLEAÑOS ===== */
'cu-pastel':{n:'Pastel con velitas',t:'El pastel de',bg:'linear-gradient(170deg,#4a1450,#8e2463 60%,#c2416b)',img:['#4a1450','#c2416b'],fx:'confeti',
 svg:function(R){var n=R.length,pisos=n>=10?3:(n>=5?2:1),s='<defs><linearGradient id="pB1" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffe3ee"/><stop offset="1" stop-color="#ff9dbd"/></linearGradient><linearGradient id="pB2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#ffd1e0"/></linearGradient><linearGradient id="pB3" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff6d8"/><stop offset="1" stop-color="#ffd27a"/></linearGradient></defs>';
  s+='<path d="M0 60 Q200 110 400 60" stroke="#fff" stroke-opacity=".5" fill="none"/>';for(var b=0;b<13;b++){var bx=10+b*31,by=60+Math.sin(b/12*Math.PI)*24;s+='<path class="banderin" style="animation-delay:'+(b*150)+'ms" d="M'+(bx-11)+' '+by+' L'+(bx+11)+' '+by+' L'+bx+' '+(by+22)+'Z" fill="'+['#ff6b9a','#ffd166','#7ae1ff','#9dffb0','#b18cff'][b%5]+'"/>'}
  if(pisos>=3)[[40,210,'#ff6b9a'],[360,196,'#7ae1ff'],[26,270,'#ffd166'],[374,262,'#b18cff']].forEach(function(g,i){s+='<g class="fl" style="animation-delay:'+(i*400)+'ms"><path d="M'+g[0]+' '+(g[1]+24)+' q-6 30 4 80" stroke="#eee" fill="none" stroke-width=".8"/><ellipse cx="'+g[0]+'" cy="'+g[1]+'" rx="18" ry="22" fill="'+g[2]+'"/><ellipse cx="'+(g[0]-6)+'" cy="'+(g[1]-7)+'" rx="4" ry="7" fill="#fff" opacity=".5"/></g>'});
  s+='<rect x="0" y="392" width="400" height="48" fill="#5a1a3a" opacity=".6"/><ellipse cx="200" cy="392" rx="150" ry="14" fill="#fff" opacity=".9"/>';
  var P=[[200,330,240,58,'url(#pB1)'],[200,276,180,54,'url(#pB2)'],[200,230,124,46,'url(#pB3)']],top=P[pisos-1];
  for(var k=0;k<pisos;k++){var p=P[k],x0=p[0]-p[2]/2;s+='<rect x="'+x0+'" y="'+p[1]+'" width="'+p[2]+'" height="'+(p[3]+(k?6:0))+'" rx="10" fill="'+p[4]+'"/>';var d='M'+x0+' '+(p[1]+8);for(var x=x0;x<x0+p[2]-1;x+=16)d+=' q8 '+(8+rnd(x)*8).toFixed(0)+' 16 0';s+='<path d="'+d+' V'+p[1]+' H'+x0+'z" fill="#fff"/>';for(var c=0;c<7;c++)s+='<circle cx="'+(x0+14+c*(p[2]-28)/6).toFixed(0)+'" cy="'+(p[1]+p[3]-12)+'" r="3.4" fill="'+['#ff6b9a','#7ae1ff','#ffd166'][c%3]+'"/>'}
  var max=pisos===1?10:(pisos===2?14:18);for(var i=0;i<Math.min(n,max);i++){var g=R[i],xx=top[0]-top[2]/2+14+((i*37)%(top[2]-28)),y=top[1],cc=['#7ae1ff','#ff6b9a','#ffd166','#9dffb0','#b18cff'][i%5];
   s+=adG(i,'<rect x="'+(xx-3)+'" y="'+(y-26)+'" width="6" height="26" rx="2" fill="'+cc+'"/><path d="M'+(xx-3)+' '+(y-18)+' l6 -3 M'+(xx-3)+' '+(y-10)+' l6 -3" stroke="#fff" stroke-width="1.3"/><circle cx="'+xx+'" cy="'+(y-34)+'" r="10" fill="#ffd166" opacity=".25"/><path class="llama" d="M'+xx+' '+(y-42)+' q6 8 0 13 q-6 -5 0 -13z" fill="#ffb020"/>','vela')}
  return s+mas(n,max,350,420)}},
'cu-globos':{n:'Ramo de globos',t:'Los globos de',bg:'linear-gradient(170deg,#0f3d6b,#2a6fb0 60%,#5aa0d8)',img:['#0f3d6b','#5aa0d8'],fx:'confeti',
 svg:function(R){var s='';for(var c=0;c<5;c++){var cx=rnd(c+61)*400,cy=60+rnd(c+62)*160;s+='<g class="nube" style="animation-delay:'+(c*900)+'ms" fill="#fff" opacity=".35"><ellipse cx="'+cx+'" cy="'+cy+'" rx="34" ry="14"/><ellipse cx="'+(cx+20)+'" cy="'+(cy-8)+'" rx="22" ry="14"/></g>'}
  s+='<g transform="translate(200,372)"><rect x="-34" y="0" width="68" height="52" rx="4" fill="#e2483f"/><rect x="-38" y="-10" width="76" height="14" rx="3" fill="#ff6b6b"/><rect x="-5" y="-10" width="10" height="62" fill="#ffd166"/><path d="M0 -10 q-20 -20 -24 -4 q4 8 24 4 q20 -20 24 -4 q-4 8 -24 4" fill="#ffd166"/></g>';
  var n=R.length,max=20;for(var i=0;i<Math.min(n,max);i++){var g=R[i],an=-Math.PI/2+(rnd(i+71)-.5)*2.2,rr=120+rnd(i+72)*130,x=200+Math.cos(an)*rr*.75,y=362+Math.sin(an)*rr,c=colDe(g);
   s+='<path d="M200 362 Q'+((200+x)/2+(rnd(i)*20-10)).toFixed(0)+' '+((362+y)/2).toFixed(0)+' '+x.toFixed(0)+' '+(y+26).toFixed(0)+'" stroke="rgba(255,255,255,.7)" stroke-width="1" fill="none"/>';
   s+=adG(i,'<ellipse cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" rx="20" ry="25" fill="'+c+'"/><path d="M'+(x-4).toFixed(0)+' '+(y+25).toFixed(0)+' l4 5 l4 -5z" fill="'+c+'"/><ellipse cx="'+(x-7).toFixed(0)+'" cy="'+(y-9).toFixed(0)+'" rx="5" ry="8" fill="#fff" opacity=".45"/>'+emoT(x,y,13,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'cu-pinata':{n:'Piñata de estrella',t:'La piñata de',bg:'linear-gradient(170deg,#0a5a5a,#14897a 55%,#f0a43a)',img:['#0a5a5a','#f0a43a'],fx:'confeti',
 svg:function(R){var s='<path d="M0 20 H400" stroke="#6b3f22" stroke-width="6"/><line x1="200" y1="20" x2="200" y2="80" stroke="#d8c48a" stroke-width="2"/>';
  s+='<g class="pinata"><circle cx="200" cy="150" r="56" fill="#ffd166"/>';var cs=['#e2483f','#2fa36f','#3f78e0','#ec6fa6','#9156db','#f0b630','#ff8a3d'];for(var k=0;k<7;k++){var an=k/7*6.283-Math.PI/2,x=200+Math.cos(an)*54,y=150+Math.sin(an)*54,x2=200+Math.cos(an)*118,y2=150+Math.sin(an)*118,pa=Math.cos(an+Math.PI/2)*16,pb=Math.sin(an+Math.PI/2)*16;
   s+='<path d="M'+(x+pa).toFixed(0)+' '+(y+pb).toFixed(0)+' L'+x2.toFixed(0)+' '+y2.toFixed(0)+' L'+(x-pa).toFixed(0)+' '+(y-pb).toFixed(0)+'Z" fill="'+cs[k]+'"/><path d="M'+x2.toFixed(0)+' '+y2.toFixed(0)+' q8 12 -2 24 M'+x2.toFixed(0)+' '+y2.toFixed(0)+' q-8 12 2 26" stroke="'+cs[(k+2)%7]+'" stroke-width="3" fill="none"/>'}
  s+='<circle cx="200" cy="150" r="50" fill="#ffe08a"/>';for(var r=0;r<5;r++)s+='<path d="M'+(156+r*4)+' '+(122+r*14)+' q44 -8 '+(88-r*8)+' 0" stroke="'+cs[r]+'" stroke-width="6" fill="none"/>';s+='</g>';
  s+='<ellipse cx="200" cy="414" rx="200" ry="30" fill="#3d8a4a"/>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+81)*340,y=300+rnd(i+82)*110,c=colDe(g);s+=adG(i,'<path d="M'+(x-22)+' '+(y-6)+' l8 6 l-8 6z M'+(x+22)+' '+(y-6)+' l-8 6 l8 6z" fill="'+c+'"/><rect x="'+(x-14)+'" y="'+(y-10)+'" width="28" height="20" rx="10" fill="'+c+'"/><rect x="'+(x-14)+'" y="'+(y-10)+'" width="28" height="7" rx="3" fill="#fff" opacity=".3"/>'+emoT(x,y,11,g.emoji),'pop')}
  return s+mas(n,max,350,40)}},
'cu-cupcakes':{n:'Mesa de cupcakes',t:'La fiesta de',bg:'linear-gradient(170deg,#3b1f6b,#6a3fa8 60%,#b57ad8)',img:['#3b1f6b','#b57ad8'],fx:'confeti',
 svg:function(R){var s='<text x="200" y="70" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="38" fill="#fff" class="brilla">¡Felicidades!</text>';
  for(var l=0;l<16;l++){s+='<circle class="tit" cx="'+(rnd(l+91)*400).toFixed(0)+'" cy="'+(90+rnd(l+92)*120).toFixed(0)+'" r="3" fill="'+['#ffd166','#7ae1ff','#ff6b9a'][l%3]+'" style="animation-delay:'+(l*230)+'ms"/>'}
  s+='<rect x="20" y="330" width="360" height="16" rx="6" fill="#fff"/><rect x="40" y="346" width="10" height="90" fill="#e8dff5"/><rect x="350" y="346" width="10" height="90" fill="#e8dff5"/><path d="M20 346 q30 26 60 0 q30 26 60 0 q30 26 60 0 q30 26 60 0 q30 26 60 0 q30 26 60 0" fill="#ffb3cf"/>';
  var n=R.length,max=18;for(var i=0;i<Math.min(n,max);i++){var g=R[i],fila=i<9?0:1,x=40+(i%9)*40+(fila?20:0),y=fila?262:322,c=colDe(g);
   s+=adG(i,'<path d="M'+(x-13)+' '+y+' l4 -22 h18 l4 22z" fill="#f6d4a8" stroke="#d9a76a"/><path d="M'+(x-16)+' '+(y-22)+' q0 -18 16 -20 q16 2 16 20z" fill="'+c+'"/><circle cx="'+x+'" cy="'+(y-44)+'" r="4" fill="#e2483f"/>'+emoT(x,y-28,11,g.emoji),'pop')}
  return s+mas(n,max,350,240)}},
/* ===== SAN VALENTÍN ===== */
'am-frasco':{n:'Frasco de cariño',t:'El frasco de cariño de',bg:'linear-gradient(170deg,#8e0e3c,#c2185b 60%,#ff7aa2)',img:['#8e0e3c','#ff7aa2'],fx:'corazones',
 svg:function(R){var s='<g transform="translate(200,250)"><path d="M-90 -110 Q-102 -80 -100 -40 L-94 120 Q-92 140 -72 140 L72 140 Q92 140 94 120 L100 -40 Q102 -80 90 -110z" fill="rgba(255,255,255,.18)" stroke="rgba(255,255,255,.9)" stroke-width="3"/>';
  var n=R.length,max=28;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=-68+((i*37)%136),y=118-Math.floor(i/5)*24,c=colDe(g);s+=adG(i,'<path d="'+corazonP(x,y,14)+'" fill="'+(g.icono==='rojo'||!g.icono?'#ff2d6b':c)+'" stroke="#fff" stroke-width="1"/>'+emoT(x,y-1,10,g.emoji),'pop')}
  s+='<rect x="-74" y="-136" width="148" height="28" rx="8" fill="#c9356b" stroke="#fff" stroke-width="2"/><path d="M-80 -70 Q-86 20 -78 110" stroke="#fff" stroke-width="5" opacity=".45" fill="none" stroke-linecap="round"/>';
  s+='<g transform="translate(0,-40)"><rect x="-58" y="-18" width="116" height="36" rx="8" fill="#fff6f9"/><text y="7" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="15" fill="#c9356b">Con cariño</text></g></g>';s=AMIS+s;
  return s+mas(n,max,350,425)}},
'am-cartas':{n:'Tendedero de cartas',t:'Las cartas para',bg:'linear-gradient(170deg,#5a1030,#9b2b4a 60%,#e06a7a)',img:['#5a1030','#e06a7a'],fx:'corazones',
 svg:function(R){var s='<text x="200" y="60" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="34" fill="#fff">Amor y Amistad</text>';
  var L=[[20,120,380,104],[20,250,380,240],[20,370,380,362]];L.forEach(function(l){s+='<path d="M'+l[0]+' '+l[1]+' Q200 '+(l[1]+30)+' '+l[2]+' '+l[3]+'" stroke="#f6d4a8" stroke-width="2" fill="none"/>'});
  var n=R.length,max=21;for(var i=0;i<Math.min(n,max);i++){var g=R[i],f=Math.floor(i/7),k=i%7,l=L[f],t=(k+.5)/7,x=l[0]+(l[2]-l[0])*t,y=(1-t)*(1-t)*l[1]+2*(1-t)*t*(l[1]+30)+t*t*l[3],c=colDe(g);
   s+=adG(i,'<rect x="'+(x-2)+'" y="'+(y-6)+'" width="4" height="12" fill="#c9a46a"/><rect x="'+(x-20)+'" y="'+(y+4)+'" width="40" height="28" rx="2" fill="#fff6f0"/><path d="M'+(x-20)+' '+(y+4)+' l20 16 l20 -16" stroke="#e0b8b0" fill="none"/><path d="'+corazonP(x,y+19,6)+'" fill="'+c+'"/>'+emoT(x+14,y+28,8,g.emoji),'')}
  return s+mas(n,max,350,425)}},
'am-globo':{n:'Globo de corazón',claro:1,t:'El globo de',bg:'linear-gradient(175deg,#ffb3c7,#ff7aa2 55%,#c9356b)',img:['#ff7aa2','#c9356b'],fx:'corazones',
 svg:function(R){var s='';for(var c=0;c<5;c++){var cx=rnd(c+101)*400,cy=60+rnd(c+102)*300;s+='<g fill="#fff" opacity=".35"><ellipse cx="'+cx+'" cy="'+cy+'" rx="34" ry="13"/><ellipse cx="'+(cx+18)+'" cy="'+(cy-8)+'" rx="20" ry="12"/></g>'}
  s+='<g class="fl"><path d="'+corazonP(200,150,92)+'" fill="#e2185b"/><path d="'+corazonP(200,150,92)+'" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="3"/><path d="M150 100 q-20 30 -10 60" stroke="#fff" stroke-width="8" opacity=".35" fill="none" stroke-linecap="round"/><path d="M170 236 L182 292 M230 236 L218 292" stroke="#7a4a2a" stroke-width="2"/><rect x="178" y="290" width="44" height="34" rx="5" fill="#a0632e"/><rect x="178" y="290" width="44" height="8" fill="#7a4a2a"/></g>';
  s+=AMIS.replace('fill="#fff"','fill="#c2185b"');var n=R.length,max=20;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+111)*340,y=40+rnd(i+112)*370;if(Math.abs(x-200)<100&&y<330)x=x<200?x-100:x+100;x=Math.max(24,Math.min(376,x));var c=colDe(g);s+=adG(i,'<path d="M'+x.toFixed(0)+' '+(y+12).toFixed(0)+' q-4 14 2 24" stroke="#fff" fill="none" stroke-width=".8"/><path d="'+corazonP(x,y,14)+'" fill="'+c+'"/>'+emoT(x,y-1,10,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'am-arbol':{n:'Árbol de la amistad',t:'El árbol de la amistad de',bg:'linear-gradient(170deg,#3a0f2a,#7a1f4a 60%,#c2416b)',img:['#3a0f2a','#c2416b'],fx:'corazones',
 svg:function(R){var s='<ellipse cx="200" cy="420" rx="200" ry="26" fill="#2a0a1e"/><path d="M190 420 C190 360 182 320 160 280 M190 400 C200 340 220 300 250 266 M186 340 C160 320 130 300 110 300 M200 330 C230 316 270 300 300 304 M175 300 C170 250 150 210 140 180 M215 290 C225 240 250 200 270 176" stroke="#5a2e1a" stroke-width="10" fill="none" stroke-linecap="round"/><path d="M180 440 L186 380 L204 380 L210 440Z" fill="#5a2e1a"/>';
  s=AMIS+s;var H=[[140,170],[160,140],[200,126],[240,140],[268,170],[120,210],[160,200],[200,180],[240,196],[282,214],[100,256],[140,250],[180,236],[220,232],[260,244],[300,262],[110,296],[150,284],[250,282],[296,300],[200,270],[130,140],[270,130],[200,94]];
  var n=R.length,max=H.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=H[i],c=colDe(g);s+=adG(i,'<path d="'+corazonP(p[0],p[1],16)+'" fill="'+(g.icono==='verde'?'#ff6b9a':c)+'" stroke="#fff" stroke-opacity=".6"/>'+emoT(p[0],p[1]-1,10,g.emoji),'')}
  for(var j=n;j<Math.min(max,n+6);j++){var q=H[j];s+='<path d="'+corazonP(q[0],q[1],8)+'" fill="#ff9dbd" opacity=".35"/>'}
  return s+mas(n,max,350,40)}},
/* ===== DÍA DE LAS MADRES ===== */
'ma-ramo':{n:'Ramo de flores',t:'El ramo para',bg:'linear-gradient(170deg,#1f4a5a,#2f7a6a 55%,#e8a0b8)',img:['#1f4a5a','#e8a0b8'],fx:'petalos',
 svg:function(R){var s='<circle cx="320" cy="76" r="30" fill="#ffe49a"/><circle cx="320" cy="76" r="44" fill="#ffe49a" opacity=".2" class="tit"/>';var n=R.length,max=20,fl='';
  for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=-1.15+((i*.41)%2.3),len=95+((i*23)%70),x=200+Math.sin(a)*len,y=300-Math.cos(a)*len*.95,c=colDe(g);
   s+='<path d="M200 330 Q'+((200+x)/2).toFixed(0)+' '+((330+y)/2+10).toFixed(0)+' '+x.toFixed(0)+' '+y.toFixed(0)+'" stroke="#4f9a4a" stroke-width="2.6" fill="none"/>'+(i%2?'<path d="M'+((200+x)/2).toFixed(0)+' '+((330+y)/2).toFixed(0)+' q12 -8 18 2 q-10 6 -18 -2z" fill="#6fbf5f"/>':'');
   var pe='';for(var k=0;k<6;k++)pe+='<ellipse cx="0" cy="-9" rx="6" ry="10" fill="'+c+'" transform="rotate('+(k*60)+')"/>';fl+=adG(i,'<g transform="translate('+x.toFixed(0)+','+y.toFixed(0)+')">'+pe+'<circle r="6" fill="#ffd166"/>'+emoT(0,0,8,g.emoji)+'</g>','')}
  s+=fl+'<path d="M150 320 L200 250 L250 320 L234 400 L166 400z" fill="#f7e3c7" stroke="#e8c99b" stroke-width="2"/><path d="M168 336 Q200 352 232 336 L228 354 Q200 366 172 354z" fill="#ff7aa2"/><path d="M200 346 l-18 -12 M200 346 l18 -12" stroke="#ff7aa2" stroke-width="5" stroke-linecap="round"/><text x="200" y="388" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="15" fill="#c9356b">Mamá</text>';
  return s+mas(n,max,350,425)}},
'ma-jardin':{n:'Jardín',claro:1,t:'El jardín de',bg:'linear-gradient(#7ec8e8,#b8e4f0 55%,#e8f6e0)',img:['#3a8ab8','#7ec870'],fx:'petalos',
 svg:function(R){var s='<circle cx="70" cy="70" r="34" fill="#ffd166"/><circle cx="70" cy="70" r="50" fill="#ffd166" opacity=".25" class="tit"/>';for(var c=0;c<3;c++)s+='<g class="nube" fill="#fff" opacity=".8" style="animation-delay:'+(c*1500)+'ms"><ellipse cx="'+(160+c*90)+'" cy="'+(60+c*14)+'" rx="34" ry="13"/><ellipse cx="'+(180+c*90)+'" cy="'+(50+c*14)+'" rx="20" ry="12"/></g>';
  s+='<path d="M0 260 Q200 220 400 260 V440 H0Z" fill="#7ec870"/><path d="M0 300 Q200 270 400 300 V440 H0Z" fill="#5fb24f"/>';for(var p=0;p<14;p++){var px=p*30;s+='<rect x="'+px+'" y="250" width="10" height="60" fill="#fff" rx="3"/><path d="M'+px+' 250 l5 -8 l5 8z" fill="#fff"/>'}s+='<rect x="0" y="266" width="400" height="6" fill="#fff"/><rect x="0" y="290" width="400" height="6" fill="#fff"/>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],fila=Math.floor(i/8),x=26+(i%8)*50+(fila%2?24:0),base=360+fila*30,h=40+rnd(i+121)*30,y=base-h,c=colDe(g),pe='';for(var k=0;k<5;k++)pe+='<ellipse cx="0" cy="-8" rx="6" ry="9" fill="'+c+'" transform="rotate('+(k*72)+')"/>';
   s+='<path d="M'+x+' '+base+' V'+y+'" stroke="#3f8a3a" stroke-width="3"/><path d="M'+x+' '+(base-14)+' q10 -10 16 0 q-8 6 -16 0z" fill="#4fa04a"/>'+adG(i,'<g transform="translate('+x+','+y.toFixed(0)+')">'+pe+'<circle r="5.5" fill="#ffd166"/>'+emoT(0,0,8,g.emoji)+'</g>','')}
  return s+mas(n,max,350,40)}},
'ma-corazon':{n:'Corazón de flores',t:'El corazón de flores para',bg:'linear-gradient(170deg,#4a1f4a,#8a3a7a 60%,#f0a0c8)',img:['#4a1f4a','#f0a0c8'],fx:'petalos',
 svg:function(R){var s='<path d="'+corazonP(200,220,150)+'" fill="#fff" opacity=".06"/><text x="200" y="232" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="30" fill="#fff">Te quiero, mamá</text>';
  var N=26,P=[];for(var k=0;k<N;k++){var t=k/N*6.283,x=16*Math.pow(Math.sin(t),3),y=-(13*Math.cos(t)-5*Math.cos(2*t)-2*Math.cos(3*t)-Math.cos(4*t));P.push([200+x*9.4,214+y*9.4])}
  P.forEach(function(p,k){s+='<circle cx="'+p[0].toFixed(0)+'" cy="'+p[1].toFixed(0)+'" r="3" fill="#6fbf5f" opacity=".6"/>'});
  var n=R.length,max=N;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=P[(i*7)%N],c=colDe(g),pe='';for(var j=0;j<6;j++)pe+='<ellipse cx="0" cy="-8" rx="5.5" ry="9" fill="'+c+'" transform="rotate('+(j*60)+')"/>';s+=adG(i,'<g transform="translate('+p[0].toFixed(0)+','+p[1].toFixed(0)+')">'+pe+'<circle r="5.5" fill="#ffd166"/>'+emoT(0,0,8,g.emoji)+'</g>','')}
  return s+mas(n,max,350,425)}},
'ma-mariposas':{n:'Mariposas',claro:1,t:'Las mariposas de',bg:'linear-gradient(#ffd9a8,#ffb8c8 50%,#c8e8b0)',img:['#e8906a','#7ab860'],fx:'petalos',
 svg:function(R){var s='<circle cx="200" cy="300" r="120" fill="#fff6c0" opacity=".5"/><path d="M0 330 Q200 300 400 330 V440 H0Z" fill="#8ac870"/><path d="M0 370 Q200 345 400 370 V440 H0Z" fill="#6ab050"/>';
  for(var f=0;f<26;f++){var fx=rnd(f+131)*400,fy=340+rnd(f+132)*90;s+='<circle cx="'+fx.toFixed(0)+'" cy="'+fy.toFixed(0)+'" r="3.4" fill="'+['#fff','#ffd166','#ff9dbd','#c9a0ff'][f%4]+'"/>'}
  var n=R.length,max=20;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=40+rnd(i+141)*320,y=50+rnd(i+142)*250,c=colDe(g);s+=adG(i,'<g transform="translate('+x.toFixed(0)+','+y.toFixed(0)+')"><g class="alas"><path d="M0 0 C-22 -26 -34 -4 -18 6 C-30 14 -16 30 0 8z" fill="'+c+'" stroke="#fff" stroke-width="1"/><path d="M0 0 C22 -26 34 -4 18 6 C30 14 16 30 0 8z" fill="'+c+'" stroke="#fff" stroke-width="1"/></g><rect x="-2" y="-10" width="4" height="22" rx="2" fill="#3a2a2a"/>'+emoT(0,-18,9,g.emoji)+'</g>','fl')}
  return s+mas(n,max,350,425)}},
/* ===== GRADUACIÓN ===== */
'gr-birretes':{n:'Birretes al aire',t:'La graduación de',bg:'linear-gradient(#0f2a4a,#1f4f7a 55%,#3a7aa8)',img:['#0f2a4a','#3a7aa8'],fx:'confeti',
 svg:function(R){var s=cielo(40,200,151)+'<text x="200" y="58" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="34" fill="#ffd166">¡Felicidades!</text>';
  s+='<rect x="0" y="380" width="400" height="60" fill="#0b1e36"/><g transform="translate(200,384)"><rect x="-110" y="-70" width="220" height="70" fill="#d7e3f0"/><path d="M-124 -70 L0 -116 L124 -70z" fill="#eef4fa"/>';for(var c=0;c<7;c++)s+='<rect x="'+(-96+c*30)+'" y="-64" width="10" height="64" fill="#b8c9db"/>';s+='</g>';
  s+='<g class="fl"><rect x="170" y="258" width="60" height="16" rx="8" fill="#fff6e0"/><rect x="196" y="256" width="8" height="20" fill="#c9356b"/></g>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=40+rnd(i+161)*320,y=90+rnd(i+162)*150,c=colDe(g);s+=adG(i,'<g transform="translate('+x.toFixed(0)+','+y.toFixed(0)+') rotate('+((rnd(i)-.5)*30).toFixed(0)+')"><path d="M-20 0 L0 -9 L20 0 L0 9z" fill="#10213a" stroke="#2d4a70"/><rect x="-10" y="3" width="20" height="9" rx="2" fill="#10213a"/><path d="M0 0 Q12 2 13 12" stroke="'+c+'" stroke-width="2" fill="none"/><circle cx="13" cy="14" r="2.6" fill="'+c+'"/></g>'+emoT(x,y-16,10,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'gr-pizarron':{n:'Pizarrón de felicitaciones',t:'El pizarrón de',bg:'linear-gradient(170deg,#5a3a22,#8a5a3a 60%,#b88a5a)',img:['#5a3a22','#b88a5a'],fx:'confeti',
 svg:function(R){var s='<rect x="20" y="30" width="360" height="380" rx="10" fill="#7a4a2a"/><rect x="32" y="42" width="336" height="356" rx="4" fill="#24453a"/><text x="200" y="92" text-anchor="middle" font-family="Georgia,serif" font-style="italic" font-weight="700" font-size="36" fill="#f2f2e8" opacity=".92">¡Lo lograste!</text><path d="M120 106 q80 10 160 0" stroke="#f2f2e8" stroke-width="2" fill="none" opacity=".6"/>';
  s+='<rect x="60" y="392" width="40" height="8" rx="3" fill="#fff"/><rect x="110" y="393" width="24" height="7" rx="3" fill="#ffd166"/>';
  var n=R.length,max=16,cs=['#fff59d','#ffccbc','#c5e1a5','#b3e5fc','#f8bbd0'];for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=80+(i%4)*80,y=150+Math.floor(i/4)*62,c=cs[i%5];s+=adG(i,'<g transform="translate('+x+','+y+') rotate('+((rnd(i+171)-.5)*12).toFixed(0)+')"><rect x="-28" y="-24" width="56" height="48" fill="'+c+'"/><rect x="-28" y="-24" width="56" height="8" fill="#000" opacity=".06"/><circle cx="0" cy="-20" r="3.4" fill="#e2483f"/>'+emoT(0,4,18,g.emoji)+'</g>','')}
  return s+mas(n,max,350,425)}},
'gr-cohete':{n:'Cohete al éxito',t:'El despegue de',bg:'linear-gradient(#050820,#141a4a 55%,#3a2a7a)',img:['#050820','#3a2a7a'],fx:'estrellas',
 svg:function(R){var s=cielo(90,440,181)+'<circle cx="80" cy="90" r="26" fill="#ff9a5a"/><ellipse cx="80" cy="90" rx="44" ry="8" fill="none" stroke="#ffd166" stroke-width="3" transform="rotate(-20 80 90)"/><path d="M-10 440 Q200 330 410 440Z" fill="#3f78e0"/><path d="M-10 440 Q200 350 410 440Z" fill="#2fa36f" opacity=".5"/>';
  s+='<g class="fl"><g transform="translate(250,250) rotate(25)"><path d="M0 -70 C20 -50 22 10 16 40 H-16 C-22 10 -20 -50 0 -70Z" fill="#eef2f8"/><circle cy="-18" r="10" fill="#7ae1ff" stroke="#3a4a78" stroke-width="3"/><path d="M-16 20 L-32 46 L-16 40Z M16 20 L32 46 L16 40Z" fill="#e2483f"/><path class="llama" d="M-12 42 Q0 90 12 42Z" fill="#ffb020"/><path class="llama l2" d="M-6 42 Q0 70 6 42Z" fill="#fff3c4"/></g></g>';
  var n=R.length,max=20;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+191)*340,y=40+rnd(i+192)*300,c=colDe(g);s+=adG(i,'<circle cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" r="14" fill="'+c+'"/><ellipse cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" rx="22" ry="5" fill="none" stroke="#fff" stroke-opacity=".6"/>'+emoT(x,y,10,g.emoji),'fl')}
  return s+mas(n,max,350,40)}},
'gr-trofeo':{n:'Trofeo y medallas',t:'El trofeo de',bg:'linear-gradient(170deg,#1a1a3a,#2a2a5a 60%,#6a4a1a)',img:['#1a1a3a','#6a4a1a'],fx:'chispas',
 svg:function(R){var s='<defs><linearGradient id="oroT" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff2b0"/><stop offset=".5" stop-color="#f0b630"/><stop offset="1" stop-color="#a86d00"/></linearGradient></defs>';
  s+='<g transform="translate(200,200)"><path d="M-60 -90 H60 Q60 -10 0 20 Q-60 -10 -60 -90Z" fill="url(#oroT)"/><path d="M-60 -76 Q-100 -76 -94 -40 Q-88 -10 -50 -14" stroke="url(#oroT)" stroke-width="10" fill="none"/><path d="M60 -76 Q100 -76 94 -40 Q88 -10 50 -14" stroke="url(#oroT)" stroke-width="10" fill="none"/><rect x="-10" y="18" width="20" height="40" fill="url(#oroT)"/><rect x="-46" y="56" width="92" height="22" rx="4" fill="#5a3a12"/><rect x="-56" y="78" width="112" height="16" rx="4" fill="#3a2410"/><path d="M-30 -74 Q-36 -30 -14 -6" stroke="#fff" stroke-width="6" opacity=".45" fill="none" stroke-linecap="round"/><path d="'+estrellaP(0,-50,18)+'" fill="#fff6c0"/></g>';
  s+='<path d="M20 330 Q200 370 380 330" stroke="#c9a46a" stroke-width="2" fill="none"/>';
  var n=R.length,max=12;for(var i=0;i<Math.min(n,max);i++){var g=R[i],t=(i+.5)/12,x=20+360*t,y=(1-t)*(1-t)*330+2*(1-t)*t*370+t*t*330,c=colDe(g);s+=adG(i,'<path d="M'+(x-6)+' '+(y-2)+' L'+x+' '+(y+18)+' L'+(x+6)+' '+(y-2)+'" fill="'+c+'"/><circle cx="'+x.toFixed(0)+'" cy="'+(y+30).toFixed(0)+'" r="13" fill="url(#oroT)" stroke="#a86d00"/>'+emoT(x,y+30,10,g.emoji),'')}
  return s+mas(n,max,350,40)}},
/* ===== OTRA FECHA ===== */
'fe-estrellas':{n:'Cielo de estrellas',t:'El cielo de',bg:'linear-gradient(#040616,#0c1640 55%,#26306a)',img:['#040616','#26306a'],fx:'estrellas',
 svg:function(R){var s=cielo(120,440,201)+'<circle cx="320" cy="80" r="40" fill="#f6ecc4"/><circle cx="336" cy="70" r="38" fill="#0c1640"/>';
  var n=R.length,max=26,pts=[];for(var i=0;i<Math.min(n,max);i++){pts.push([40+rnd(i+211)*320,60+rnd(i+212)*320])}
  for(var j=1;j<pts.length;j++)s+='<line x1="'+pts[j-1][0].toFixed(0)+'" y1="'+pts[j-1][1].toFixed(0)+'" x2="'+pts[j][0].toFixed(0)+'" y2="'+pts[j][1].toFixed(0)+'" stroke="#9cc3ff" stroke-opacity=".35" stroke-dasharray="3 4"/>';
  pts.forEach(function(p,i){var g=R[i];s+=adG(i,'<circle cx="'+p[0].toFixed(0)+'" cy="'+p[1].toFixed(0)+'" r="16" fill="#fff6c0" opacity=".14"/><path d="'+estrellaP(p[0],p[1],12)+'" fill="#fffbe0"/>'+emoT(p[0],p[1]+1,8,g.emoji),'pop')});
  return s+mas(n,max,350,425)}},
'fe-caja':{n:'Caja sorpresa',t:'La sorpresa de',bg:'linear-gradient(170deg,#0d3b5a,#1a6b7a 55%,#3aa08a)',img:['#0d3b5a','#3aa08a'],fx:'confeti',
 svg:function(R){var s='<g transform="translate(200,340)"><rect x="-90" y="-40" width="180" height="110" rx="6" fill="#e2483f"/><rect x="-90" y="-40" width="60" height="110" fill="#000" opacity=".08"/><rect x="-12" y="-40" width="24" height="110" fill="#ffd166"/><g class="tapa-c"><rect x="-100" y="-66" width="200" height="30" rx="5" fill="#ff6b6b" transform="rotate(-14 -100 -36)"/></g></g>';
  s+='<path d="M150 300 L120 120 M250 300 L280 120 M200 300 L200 100" stroke="#ffd166" stroke-width="1.5" stroke-dasharray="4 6" opacity=".6"/>';
  var n=R.length,max=20;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=50+rnd(i+221)*300,y=40+rnd(i+222)*230,c=colDe(g);s+=adG(i,'<rect x="'+(x-14).toFixed(0)+'" y="'+(y-11).toFixed(0)+'" width="28" height="22" rx="3" fill="'+c+'"/><rect x="'+(x-2).toFixed(0)+'" y="'+(y-11).toFixed(0)+'" width="4" height="22" fill="#fff" opacity=".8"/>'+emoT(x,y-20,10,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
/* ===== EN MEMORIA (sobrios: sin confeti, sin regalos) ===== */
'me-velas':{n:'Velas encendidas',t:'En memoria de',bg:'radial-gradient(110% 80% at 50% 85%,#4a2c14,#1e130c 55%,#0b0806)',img:['#2a1a0e','#0b0806'],fx:'nada',
 svg:function(R){var s='<defs><radialGradient id="mvH" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffd98a" stop-opacity=".55"/><stop offset="1" stop-color="#ffd98a" stop-opacity="0"/></radialGradient><linearGradient id="mvC" x1="0" x2="1"><stop offset="0" stop-color="#f3e9d6"/><stop offset=".6" stop-color="#fffaf0"/><stop offset="1" stop-color="#d9cbb0"/></linearGradient></defs>';
  s+='<rect x="0" y="372" width="400" height="68" fill="#2a1a10"/><rect x="0" y="372" width="400" height="5" fill="#5a3a22"/>';
  s+='<g transform="translate(200,300)"><circle cx="0" cy="-92" r="70" fill="url(#mvH)"/><rect x="-22" y="-70" width="44" height="142" rx="6" fill="url(#mvC)"/><path d="M-22 -66 Q0 -58 22 -66" stroke="#e6dac0" stroke-width="3" fill="none"/><line x1="0" y1="-70" x2="0" y2="-80" stroke="#3a2a1a" stroke-width="2"/><path class="llama" d="M0 -112 Q14 -88 0 -79 Q-14 -88 0 -112Z" fill="#ffb84a"/><path class="llama l2" d="M0 -100 Q7 -88 0 -82 Q-7 -88 0 -100Z" fill="#fff3c4"/></g>';
  var n=R.length,max=18;for(var i=0;i<Math.min(n,max);i++){var g=R[i],fila=i<9?0:1,k=fila?i-9:i,lado=k%2?1:-1,paso=Math.floor(k/2)+1,x=200+lado*paso*40+(fila?20*lado:0),y=fila?412:372,h=fila?26+rnd(i+301)*14:34+rnd(i+301)*26;
   s+=adG(i,'<circle cx="'+x.toFixed(0)+'" cy="'+(y-h-14).toFixed(0)+'" r="22" fill="url(#mvH)"/><rect x="'+(x-8).toFixed(0)+'" y="'+(y-h).toFixed(0)+'" width="16" height="'+h.toFixed(0)+'" rx="3" fill="url(#mvC)"/><path class="llama" d="M'+x.toFixed(0)+' '+(y-h-22).toFixed(0)+' Q'+(x+6).toFixed(0)+' '+(y-h-10).toFixed(0)+' '+x.toFixed(0)+' '+(y-h-4).toFixed(0)+' Q'+(x-6).toFixed(0)+' '+(y-h-10).toFixed(0)+' '+x.toFixed(0)+' '+(y-h-22).toFixed(0)+'Z" fill="#ffc15a"/>'+emoT(x,y-h/2,9,g.emoji),'')}
  return s+mas(n,max,350,40)}},
'me-cielo':{n:'Una estrella en el cielo',t:'En memoria de',bg:'linear-gradient(#03040e,#0a1030 55%,#1c2350)',img:['#03040e','#1c2350'],fx:'estrellas',
 svg:function(R){var s=cielo(140,440,331)+'<circle cx="300" cy="86" r="34" fill="#efe6c8" opacity=".9"/><circle cx="314" cy="78" r="32" fill="#0a1030"/>';
  s+='<path d="M-10 440 Q120 380 220 405 Q320 430 410 395 V440Z" fill="#070a1c"/>';
  s+='<g transform="translate(200,150)"><circle r="34" fill="#fff6d0" opacity=".12"/><path d="'+estrellaP(0,0,22,9)+'" fill="#fffbe6"/></g>';
  var n=R.length,max=30;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=i*2.399,rad=70+Math.sqrt(i)*42,x=200+Math.cos(a)*rad*1.15,y=150+Math.sin(a)*rad*.62;if(y>360)y=360-rnd(i+341)*40;x=Math.max(22,Math.min(378,x));
   s+=adG(i,'<circle cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" r="13" fill="#fff6d0" opacity=".1"/><path d="'+estrellaP(x,y,9,3.6)+'" fill="#fff8dc"/>'+emoT(x,y+20,8,g.emoji),'pop')}
  return s+mas(n,max,350,425)}},
'me-flores':{n:'Flores blancas',t:'En memoria de',bg:'linear-gradient(170deg,#1f2e2a,#33483f 60%,#5a6e60)',img:['#1f2e2a','#5a6e60'],fx:'petalos',
 svg:function(R){var s='<g transform="translate(200,330)"><path d="M-46 -40 L-34 70 H34 L46 -40Z" fill="#c9d6d0" opacity=".9"/><path d="M-46 -40 L-34 70 H-14 L-24 -40Z" fill="#fff" opacity=".25"/><ellipse cx="0" cy="-40" rx="46" ry="8" fill="#e6eeea"/></g>';
  s+='<path d="M200 292 Q190 220 150 160 M200 292 Q205 210 210 130 M200 292 Q215 220 255 165 M200 292 Q170 240 110 215 M200 292 Q235 240 295 220" stroke="#5f8a6e" stroke-width="3" fill="none"/>';
  function flor(x,y,r,c){var p='';for(var k=0;k<6;k++){var a=k*Math.PI/3;p+='<ellipse cx="'+(x+Math.cos(a)*r*.8).toFixed(1)+'" cy="'+(y+Math.sin(a)*r*.8).toFixed(1)+'" rx="'+(r*.62).toFixed(1)+'" ry="'+(r*.42).toFixed(1)+'" transform="rotate('+(k*60)+' '+(x+Math.cos(a)*r*.8).toFixed(1)+' '+(y+Math.sin(a)*r*.8).toFixed(1)+')" fill="'+c+'"/>'}return p+'<circle cx="'+x.toFixed(1)+'" cy="'+y.toFixed(1)+'" r="'+(r*.32).toFixed(1)+'" fill="#f3d27a"/>'}
  s+=flor(150,160,16,'#fbfbf6')+flor(210,130,18,'#ffffff')+flor(255,165,16,'#f7f4ea')+flor(110,215,14,'#fbfbf6')+flor(295,220,14,'#ffffff');
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=-Math.PI+(i+.5)*Math.PI/Math.min(Math.max(n,6),max),rad=135+(i%2)*38,x=200+Math.cos(a)*rad,y=250+Math.sin(a)*rad*.95;
   s+=adG(i,flor(x,y,11,i%3?'#ffffff':'#f6efe2')+emoT(x,y+21,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'me-arbol':{n:'Árbol de la vida',t:'En memoria de',bg:'linear-gradient(#e9e4d6,#d6dccb 55%,#b9c7ad)',claro:1,img:['#cfd6c2','#9fb28f'],fx:'petalos',
 svg:function(R){var s='<path d="M-10 440 Q200 392 410 440Z" fill="#8fa77e"/><path d="M190 410 Q194 330 186 280 Q176 240 150 214 M200 410 Q204 320 214 270 Q226 232 262 206 M196 300 Q170 290 128 268 M206 290 Q240 282 286 262 M200 410 Q198 340 200 240" stroke="#6d5a46" stroke-width="13" fill="none" stroke-linecap="round"/>';
  s+='<g fill="#7f9c6c" opacity=".55"><circle cx="200" cy="170" r="92"/><circle cx="120" cy="215" r="62"/><circle cx="282" cy="210" r="64"/><circle cx="160" cy="120" r="58"/><circle cx="246" cy="122" r="58"/></g>';
  s+='<path d="M66 92 q10 -10 20 0 q-4 -12 10 -14 q-8 10 -2 18 q-14 4 -28 -4Z" fill="#fff" opacity=".9"/><path d="M318 70 q10 -10 20 0 q-4 -12 10 -14 q-8 10 -2 18 q-14 4 -28 -4Z" fill="#fff" opacity=".9"/>';
  var n=R.length,max=28;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=rnd(i+361)*Math.PI*2,rad=Math.sqrt(rnd(i+362))*108,x=200+Math.cos(a)*rad*1.25,y=172+Math.sin(a)*rad*.72;
   s+=adG(i,'<ellipse cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" rx="13" ry="9" fill="#f6f1df" transform="rotate('+((rnd(i+363)-.5)*60).toFixed(0)+' '+x.toFixed(0)+' '+y.toFixed(0)+')"/>'+emoT(x,y,10,g.emoji),'fl')}
  return s+mas(n,max,350,40)}},
/* v22: boda */
'bo-pastel':{n:'Pastel de bodas',t:'La boda de',bg:'linear-gradient(170deg,#3a2b3c,#7b5a6c 55%,#d9b3a3)',img:['#3a2b3c','#d9b3a3'],fx:'petalos',
 svg:function(R){var s='<defs><linearGradient id="bpT" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#e9e0d3"/><stop offset=".35" stop-color="#fffdf8"/><stop offset="1" stop-color="#e2d6c6"/></linearGradient><linearGradient id="bpO" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f7e3a1"/><stop offset="1" stop-color="#b8893a"/></linearGradient></defs>';
  s+=BODAT;for(var b=0;b<15;b++){var bx=8+b*27.4,by=58+Math.sin(b/14*Math.PI)*26;s+='<circle class="bombilla" cx="'+bx.toFixed(1)+'" cy="'+by.toFixed(1)+'" r="3.4" fill="#ffe6a8" style="animation-delay:'+(b*130)+'ms"/>'}
  s+='<path d="M0 58 Q200 112 400 58" stroke="#fff" stroke-opacity=".35" fill="none"/>';
  s+='<rect x="0" y="396" width="400" height="44" fill="#4a3040" opacity=".55"/><ellipse cx="200" cy="396" rx="160" ry="14" fill="#fff" opacity=".85"/><rect x="104" y="384" width="192" height="12" rx="4" fill="url(#bpO)"/>';
  var P=[[200,316,232,68],[200,256,172,60],[200,206,116,50]];
  P.forEach(function(p){var x0=p[0]-p[2]/2;s+='<rect x="'+x0+'" y="'+p[1]+'" width="'+p[2]+'" height="'+p[3]+'" rx="8" fill="url(#bpT)"/><rect x="'+x0+'" y="'+(p[1]+p[3]-12)+'" width="'+p[2]+'" height="7" fill="#d9b36a"/>';
    for(var c=0;c<=Math.round(p[2]/12);c++)s+='<circle cx="'+(x0+6+c*12).toFixed(0)+'" cy="'+(p[1]+5)+'" r="2.6" fill="#fff" stroke="#e6dccb" stroke-width=".6"/>';
    var d='M'+(x0+4)+' '+(p[1]+20);for(var x=x0+4;x<x0+p[2]-12;x+=18)d+=' q9 10 18 0';s+='<path d="'+d+'" stroke="#e8dcc8" stroke-width="1.6" fill="none"/>'});
  s+='<g class="fl"><circle cx="191" cy="186" r="12" fill="none" stroke="url(#bpO)" stroke-width="4"/><circle cx="209" cy="186" r="12" fill="none" stroke="url(#bpO)" stroke-width="4"/><circle cx="200" cy="168" r="4" fill="#fff"/><path d="'+corazonP(200,156,7)+'" fill="#e8a0b4"/></g>';
  var H=[[148,214],[160,236],[176,250],[196,262],[214,272],[230,284],[244,300],[256,316],[264,332],[272,348],[282,366],
         [252,206],[134,268],[118,300],[100,330],[300,330],[124,374],[152,378],[248,378],[276,378],[60,372],[340,372],[36,330],[364,330],[70,300],[330,300]];
  var n=R.length,max=H.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=H[i];s+=adG(i,rosaB(p[0],p[1],i<11?10:12,colDe(g))+emoT(p[0],p[1]+(i<11?17:20),8,g.emoji),'fl')}
  for(var j=n;j<Math.min(max,n+5);j++){var q=H[j];s+=rosaB(q[0],q[1],7,'#fff').replace(/<path/g,'<path opacity=".3"')}
  return s+mas(n,max,350,425)}},
'bo-arco':{n:'Arco de flores',t:'La boda de',claro:1,bg:'linear-gradient(175deg,#fbf3ea,#f3dfd6 55%,#e2bfb6)',img:['#f3dfd6','#c99a90'],fx:'petalos',
 svg:function(R){var s=BODAT.replace('fill="#fff"','fill="#8a5a5a"');
  s+='<path d="M-10 440 Q200 400 410 440Z" fill="#d7b9a8"/><path d="M178 440 L192 360 L208 360 L222 440Z" fill="#f8f1e8"/><path d="M184 440 L195 368 M216 440 L205 368" stroke="#e7c7c0" stroke-width="2"/>';
  s+='<path d="M80 420 L80 190 A120 120 0 0 1 320 190 L320 420" fill="none" stroke="#f9f3ea" stroke-width="16"/><path d="M80 420 L80 190 A120 120 0 0 1 320 190 L320 420" fill="none" stroke="#e6d3bf" stroke-width="2"/>';
  for(var v=0;v<26;v++){var t=v/25,a=Math.PI+t*Math.PI,x=200+Math.cos(a)*120,y=190+Math.sin(a)*120;if(t<.5&&y>190)y=190;s+='<ellipse cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" rx="9" ry="5" fill="#8fae8a" transform="rotate('+(v*37%180)+' '+x.toFixed(0)+' '+y.toFixed(0)+')"/>'}
  [[80,230],[80,280],[80,330],[320,230],[320,280],[320,330]].forEach(function(q,i){s+='<ellipse cx="'+(q[0]+(i<3?8:-8))+'" cy="'+q[1]+'" rx="9" ry="5" fill="#9cb898" transform="rotate('+(i*50)+' '+q[0]+' '+q[1]+')"/>'});
  s+='<g class="fl"><path d="'+corazonP(200,250,26)+'" fill="#e8a0b4" opacity=".9"/><circle cx="192" cy="252" r="8" fill="none" stroke="#c99a3e" stroke-width="3"/><circle cx="208" cy="252" r="8" fill="none" stroke="#c99a3e" stroke-width="3"/></g>';
  var H=[];for(var k=0;k<15;k++){var a2=Math.PI+(k+.5)/15*Math.PI;H.push([200+Math.cos(a2)*120,190+Math.sin(a2)*120])}
  [[80,212],[80,250],[80,290],[80,330],[80,370],[320,212],[320,250],[320,290],[320,330],[320,370],[140,410],[260,410]].forEach(function(q){H.push(q)});
  var n=R.length,max=H.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=H[i];s+=adG(i,rosaB(p[0],p[1],12,colDe(g))+emoT(p[0],p[1]+21,8,g.emoji),'fl')}
  for(var j=n;j<Math.min(max,n+6);j++){var q=H[j];s+=rosaB(q[0],q[1],8,'#fff')}
  return s+mas(n,max,350,425)}},
'bo-anillos':{n:'Anillos de oro',t:'La boda de',bg:'linear-gradient(170deg,#141a33,#2b3460 60%,#6b5a8a)',img:['#141a33','#6b5a8a'],fx:'chispas',
 svg:function(R){var s='<defs><linearGradient id="baO" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff2c4"/><stop offset=".45" stop-color="#e0b45a"/><stop offset="1" stop-color="#9c6d22"/></linearGradient><radialGradient id="baH"><stop offset="0" stop-color="#ffe8a8" stop-opacity=".45"/><stop offset="1" stop-color="#ffe8a8" stop-opacity="0"/></radialGradient></defs>'+BODAT;
  for(var e=0;e<26;e++){s+='<circle cx="'+(rnd(e+501)*400).toFixed(0)+'" cy="'+(50+rnd(e+502)*360).toFixed(0)+'" r="'+(.8+rnd(e+503)*1.6).toFixed(1)+'" fill="#fff" opacity="'+(.3+rnd(e+504)*.5).toFixed(2)+'"/>'}
  s+='<circle cx="200" cy="220" r="150" fill="url(#baH)"/><g class="fl"><circle cx="168" cy="228" r="62" fill="none" stroke="url(#baO)" stroke-width="15"/><circle cx="232" cy="228" r="62" fill="none" stroke="url(#baO)" stroke-width="15"/><path d="M232 166 A62 62 0 0 0 194 285" fill="none" stroke="url(#baO)" stroke-width="15"/>';
  s+='<path d="M232 156 l14 -18 h20 l14 18 l-24 22z" fill="#eaf6ff" stroke="#bcd6ee"/><path d="M246 138 l10 18 l10 -18 M232 156 h48" stroke="#bcd6ee" fill="none"/><path d="M150 186 q-14 6 -18 20" stroke="#fff" stroke-width="4" opacity=".5" fill="none" stroke-linecap="round"/></g>';
  s+='<rect x="0" y="396" width="400" height="44" fill="#0d1124" opacity=".55"/><ellipse cx="200" cy="396" rx="130" ry="10" fill="#e0b45a" opacity=".25"/>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=i*2.399,rad=118+Math.sqrt(i)*14,x=200+Math.cos(a)*rad*1.2,y=226+Math.sin(a)*rad*.95;x=Math.max(22,Math.min(378,x));y=Math.max(70,Math.min(384,y));
   s+=adG(i,'<path d="'+corazonP(x,y,13)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-opacity=".6"/>'+emoT(x,y-1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'bo-palomas':{n:'Palomas y listón',t:'La boda de',claro:1,bg:'linear-gradient(175deg,#dff0ff,#bfdcf5 55%,#f6d6e0)',img:['#bfdcf5','#e7a9be'],fx:'petalos',
 svg:function(R){var s=BODAT.replace('fill="#fff"','fill="#4a5a7a"');
  for(var c=0;c<5;c++){var cx=rnd(c+601)*400,cy=70+rnd(c+602)*300;s+='<g fill="#fff" opacity=".6"><ellipse cx="'+cx.toFixed(0)+'" cy="'+cy.toFixed(0)+'" rx="34" ry="12"/><ellipse cx="'+(cx+18).toFixed(0)+'" cy="'+(cy-8).toFixed(0)+'" rx="20" ry="11"/></g>'}
  function paloma(x,y,f){return '<g transform="translate('+x+' '+y+') scale('+f+' 1)"><path d="M0 0 C-18 -4 -34 4 -46 16 C-30 12 -18 14 -8 18 C-14 26 -12 34 -4 38 C6 30 12 22 14 12 C22 10 28 6 30 0 C22 -2 16 0 12 2 C8 -12 -4 -26 -22 -34 C-12 -20 -6 -10 0 0Z" fill="#fff" stroke="#c9d6e6" stroke-width="1.2"/><circle cx="20" cy="2" r="1.6" fill="#4a5a7a"/><path d="M29 0 l6 2 l-6 2z" fill="#f2b25c"/></g>'}
  s+='<g class="fl">'+paloma(150,150,-1)+paloma(250,150,1)+'<path d="M180 168 Q200 200 220 168" stroke="#e7a9be" stroke-width="3" fill="none"/><path d="'+corazonP(200,206,22)+'" fill="#e7a9be"/><path d="M200 228 q-30 30 -60 24 M200 228 q30 30 60 24" stroke="#e7a9be" stroke-width="4" fill="none" stroke-linecap="round"/></g>';
  s+='<path d="M-10 440 Q200 404 410 440Z" fill="#fff" opacity=".7"/>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+611)*340,y=80+rnd(i+612)*320;if(Math.abs(x-200)<95&&y<270)x=x<200?x-95:x+95;x=Math.max(26,Math.min(374,x));var c=colDe(g);
   s+=adG(i,'<g transform="rotate('+((rnd(i+613)-.5)*24).toFixed(0)+' '+x.toFixed(0)+' '+y.toFixed(0)+')"><rect x="'+(x-15).toFixed(0)+'" y="'+(y-10).toFixed(0)+'" width="30" height="20" rx="2" fill="#fffaf3" stroke="'+c+'" stroke-width="1.5"/><path d="M'+(x-15).toFixed(0)+' '+(y-10).toFixed(0)+' L'+x.toFixed(0)+' '+(y+2).toFixed(0)+' L'+(x+15).toFixed(0)+' '+(y-10).toFixed(0)+'" fill="none" stroke="'+c+'" stroke-width="1.5"/><path d="'+corazonP(x,y+3,4)+'" fill="'+c+'"/></g>','fl')}
  return s+mas(n,max,350,425)}},
'xv-corona':{n:'Tiara de princesa',t:'Los XV años de',bg:'linear-gradient(170deg,#3b1f4f,#7a3f8c 55%,#e9a6c9)',img:['#3b1f4f','#e9a6c9'],fx:'chispas',
 svg:function(R){var s='<defs><linearGradient id="xvO" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff2c4"/><stop offset=".45" stop-color="#e0b45a"/><stop offset="1" stop-color="#9c6d22"/></linearGradient><radialGradient id="xvH"><stop offset="0" stop-color="#ffd6f0" stop-opacity=".55"/><stop offset="1" stop-color="#ffd6f0" stop-opacity="0"/></radialGradient></defs>'+XVT;
  for(var e=0;e<30;e++){s+='<circle cx="'+(rnd(e+701)*400).toFixed(0)+'" cy="'+(50+rnd(e+702)*360).toFixed(0)+'" r="'+(.8+rnd(e+703)*1.8).toFixed(1)+'" fill="#fff" opacity="'+(.3+rnd(e+704)*.6).toFixed(2)+'"/>'}
  s+='<circle cx="200" cy="200" r="150" fill="url(#xvH)"/><g class="fl"><path d="M80 230 Q200 262 320 230 L310 214 L276 170 L258 206 L232 128 L212 192 L200 96 L188 192 L168 128 L142 206 L124 170 L90 214Z" fill="url(#xvO)" stroke="#9c6d22" stroke-width="2"/>';
  [[200,128,10,'#f38fc4'],[168,150,7,'#fff'],[232,150,7,'#fff'],[124,192,6,'#f38fc4'],[276,192,6,'#f38fc4'],[200,236,9,'#bfe3ff'],[150,226,5,'#fff'],[250,226,5,'#fff']].forEach(function(q){s+='<circle cx="'+q[0]+'" cy="'+q[1]+'" r="'+q[2]+'" fill="'+q[3]+'" stroke="#fff" stroke-width="1.5"/>'});
  s+='<text x="200" y="300" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="54" fill="url(#xvO)">XV</text></g>';
  s+='<rect x="0" y="396" width="400" height="44" fill="#2a1338" opacity=".55"/>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=Math.PI*(.05+.9*((i%12)/11)),rad=i<12?172:128,x=200-Math.cos(a)*rad,y=260+Math.sin(a)*rad*.55+(i<12?0:-10);x=Math.max(22,Math.min(378,x));y=Math.max(80,Math.min(390,y));
   s+=adG(i,'<path d="'+estrellaP(x,y,14)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-opacity=".7"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'xv-vestido':{n:'Vestido de gala',t:'Los XV años de',claro:1,bg:'linear-gradient(175deg,#fff0f7,#f7d6e8 55%,#e7b8d4)',img:['#f7d6e8','#c56a9c'],fx:'petalos',
 svg:function(R){var s=XVT.replace('fill="#fff"','fill="#9a3d72"');
  s+='<path d="M-10 440 Q200 410 410 440Z" fill="#e9c3d8"/><g class="fl"><path d="M184 110 Q200 100 216 110 L222 170 Q200 180 178 170Z" fill="#f2a7cb" stroke="#c56a9c" stroke-width="2"/><path d="M178 170 Q200 182 222 170 Q330 330 300 400 Q200 430 100 400 Q70 330 178 170Z" fill="#f7b8d6" stroke="#c56a9c" stroke-width="2"/>';
  for(var f=0;f<5;f++){s+='<path d="M'+(120+f*40)+' 400 Q'+(150+f*25)+' 300 200 180" stroke="#e48fb9" stroke-width="1.6" fill="none" opacity=".7"/>'}
  s+='<path d="M188 104 q12 -18 24 0" stroke="#e0b45a" stroke-width="4" fill="none"/><circle cx="200" cy="92" r="6" fill="#e0b45a"/></g>';
  var H=[];for(var r2=0;r2<4;r2++){var cnt=4+r2*2,yy=232+r2*44,half=40+r2*42;for(var c=0;c<cnt;c++)H.push([200-half+(cnt>1?c*(2*half)/(cnt-1):0),yy])}
  var n=R.length,max=H.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=H[i];s+=adG(i,rosaB(p[0],p[1],11,colDe(g))+emoT(p[0],p[1]+19,8,g.emoji),'fl')}
  for(var j=n;j<Math.min(max,n+5);j++){var q=H[j];s+=rosaB(q[0],q[1],7,'#fff')}
  return s+mas(n,max,350,425)}},
'xv-pastel':{n:'Pastel de XV',t:'Los XV años de',bg:'linear-gradient(170deg,#2b1f45,#6b4a8a 55%,#f2b8cf)',img:['#2b1f45','#f2b8cf'],fx:'chispas',
 svg:function(R){var s='<defs><linearGradient id="xpT" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#f3d3e3"/><stop offset=".35" stop-color="#fff5fa"/><stop offset="1" stop-color="#eac3d7"/></linearGradient></defs>'+XVT;
  for(var b=0;b<15;b++){var bx=8+b*27.4,by=58+Math.sin(b/14*Math.PI)*26;s+='<circle class="bombilla" cx="'+bx.toFixed(1)+'" cy="'+by.toFixed(1)+'" r="3.4" fill="#ffd6f0" style="animation-delay:'+(b*130)+'ms"/>'}
  s+='<rect x="0" y="396" width="400" height="44" fill="#2b1f45" opacity=".55"/><ellipse cx="200" cy="396" rx="160" ry="14" fill="#fff" opacity=".85"/>';
  [[200,316,232,68],[200,256,172,60],[200,206,116,50]].forEach(function(p){var x0=p[0]-p[2]/2;s+='<rect x="'+x0+'" y="'+p[1]+'" width="'+p[2]+'" height="'+p[3]+'" rx="8" fill="url(#xpT)"/><rect x="'+x0+'" y="'+(p[1]+p[3]-12)+'" width="'+p[2]+'" height="7" fill="#c98ab8"/>';
    var d='M'+(x0+4)+' '+(p[1]+20);for(var x=x0+4;x<x0+p[2]-12;x+=18)d+=' q9 10 18 0';s+='<path d="'+d+'" stroke="#e4b2cf" stroke-width="1.6" fill="none"/>'});
  s+='<g class="fl"><text x="200" y="196" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="38" fill="#e0b45a">XV</text><path d="M178 160 Q200 150 222 160 L218 150 L208 156 L200 140 L192 156 L182 150Z" fill="#e0b45a"/></g>';
  var H=[[148,214],[160,236],[176,250],[196,262],[214,272],[230,284],[244,300],[256,316],[264,332],[272,348],[282,366],[252,206],[134,268],[118,300],[100,330],[300,330],[124,374],[152,378],[248,378],[276,378],[60,372],[340,372],[36,330],[364,330],[70,300],[330,300]];
  var n=R.length,max=H.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=H[i];s+=adG(i,rosaB(p[0],p[1],i<11?10:12,colDe(g))+emoT(p[0],p[1]+(i<11?17:20),8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'xv-mariposas':{n:'Mariposas',t:'Los XV años de',claro:1,bg:'linear-gradient(175deg,#f6f0ff,#e3d6fb 55%,#f8d3e6)',img:['#e3d6fb','#9a6fd0'],fx:'petalos',
 svg:function(R){var s=XVT.replace('fill="#fff"','fill="#6b4a9a"');
  function mar(x,y,sc,c1,c2,rot){return '<g transform="translate('+x.toFixed(0)+' '+y.toFixed(0)+') rotate('+rot+') scale('+sc+')"><path d="M0 0 C-10 -26 -36 -26 -30 -4 C-26 6 -10 4 0 0Z" fill="'+c1+'"/><path d="M0 0 C10 -26 36 -26 30 -4 C26 6 10 4 0 0Z" fill="'+c1+'"/><path d="M0 2 C-20 6 -24 24 -10 24 C-4 22 -1 12 0 2Z" fill="'+c2+'"/><path d="M0 2 C20 6 24 24 10 24 C4 22 1 12 0 2Z" fill="'+c2+'"/><ellipse cx="0" cy="6" rx="2" ry="11" fill="#4a3550"/></g>'}
  s+='<g class="fl">'+mar(200,190,3.2,'#c79bf0','#f4b6d8',0)+'</g><text x="200" y="300" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="46" fill="#8a5bb8">XV</text>';
  s+='<path d="M-10 440 Q200 404 410 440Z" fill="#fff" opacity=".6"/>';
  var n=R.length,max=26;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=26+rnd(i+811)*348,y=80+rnd(i+812)*320;if(Math.abs(x-200)<100&&y>110&&y<310)x=x<200?x-100:x+100;x=Math.max(24,Math.min(376,x));var c=colDe(g);
   s+=adG(i,mar(x,y,.9,c,'#fff',((rnd(i+813)-.5)*40).toFixed(0))+emoT(x,y+26,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'bs-nubes':{n:'Móvil de nubes',t:'El baby shower de',claro:1,bg:'linear-gradient(175deg,#e3f3ff,#bfdff7 55%,#f3e8ff)',img:['#bfdff7','#5b8db8'],fx:'chispas',
 svg:function(R){var s=BST.replace('fill="#fff"','fill="#2f5d86"');
  function nube(x,y,k,o){return '<g opacity="'+(o||1)+'" fill="#fff"><ellipse cx="'+x+'" cy="'+y+'" rx="'+(34*k)+'" ry="'+(16*k)+'"/><circle cx="'+(x-14*k)+'" cy="'+(y-8*k)+'" r="'+(15*k)+'"/><circle cx="'+(x+10*k)+'" cy="'+(y-13*k)+'" r="'+(19*k)+'"/></g>'}
  s+=nube(60,110,1,.7)+nube(340,150,.8,.7)+nube(320,380,1.3,.9)+nube(80,400,1.5,.95)+nube(200,428,2.2,1);
  s+='<circle cx="330" cy="70" r="20" fill="#fff3c2"/><circle cx="339" cy="63" r="17" fill="#cde6fa"/>';
  s+='<g class="fl"><path d="M200 44 L200 66" stroke="#c9a46a" stroke-width="3"/><path d="M40 84 Q200 52 360 84" stroke="#c9a46a" stroke-width="5" fill="none" stroke-linecap="round"/><circle cx="200" cy="66" r="6" fill="#e9c98a"/></g>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],c=i%8,f=Math.floor(i/8),x=52+c*42.3+(f%2?18:0),top=84-Math.sin(Math.PI*(x-40)/320)*30,y=136+f*78+(c%2?18:0);x=Math.min(372,x);
   s+='<path d="M'+x.toFixed(0)+' '+top.toFixed(0)+' L'+x.toFixed(0)+' '+(y-14).toFixed(0)+'" stroke="#9fb9d1" stroke-width="1.2" stroke-dasharray="'+(f?'3 3':'0')+'"/>';
   s+=adG(i,'<path d="'+estrellaP(x,y,15)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-width="2"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'bs-osita':{n:'Osita con globos',t:'El baby shower de',claro:1,bg:'linear-gradient(175deg,#fff0f5,#fbd5e3 55%,#ffe9d6)',img:['#fbd5e3','#c55a86'],fx:'petalos',
 svg:function(R){var s=BST.replace('fill="#fff"','fill="#a3416d"');
  for(var k=0;k<18;k++){s+='<circle cx="'+(rnd(k+931)*400).toFixed(0)+'" cy="'+(60+rnd(k+932)*330).toFixed(0)+'" r="'+(1.5+rnd(k+933)*2.5).toFixed(1)+'" fill="#fff" opacity=".8"/>'}
  s+='<path d="M-10 440 Q200 392 410 440Z" fill="#f6c2d6"/>';
  var H=[];for(var f=0;f<4;f++){var cnt=4+f*2,yy=86+f*52,half=50+f*36;for(var c=0;c<cnt;c++)H.push([200-half+(cnt>1?c*(2*half)/(cnt-1):0)+(f%2?0:6),yy])}
  var n=R.length,max=H.length;
  for(var i=0;i<Math.min(n,max);i++){var p=H[i];s+='<path d="M'+p[0].toFixed(0)+' '+(p[1]+20)+' Q'+((p[0]+222)/2).toFixed(0)+' '+(p[1]+90)+' 224 336" stroke="#d99ab5" stroke-width="1" fill="none"/>'}
  s+='<g class="fl"><circle cx="160" cy="318" r="14" fill="#c99067"/><circle cx="240" cy="318" r="14" fill="#c99067"/><circle cx="160" cy="318" r="7" fill="#f2c9a8"/><circle cx="240" cy="318" r="7" fill="#f2c9a8"/>';
  s+='<ellipse cx="200" cy="392" rx="52" ry="44" fill="#c99067"/><ellipse cx="200" cy="398" rx="30" ry="26" fill="#f2c9a8"/><circle cx="200" cy="340" r="40" fill="#c99067"/><ellipse cx="200" cy="352" rx="18" ry="13" fill="#f2c9a8"/>';
  s+='<circle cx="186" cy="334" r="4.5" fill="#3a2418"/><circle cx="214" cy="334" r="4.5" fill="#3a2418"/><ellipse cx="200" cy="347" rx="5" ry="3.5" fill="#3a2418"/><path d="M193 356 Q200 362 207 356" stroke="#3a2418" stroke-width="2" fill="none"/>';
  s+='<circle cx="178" cy="348" r="5" fill="#f59ab8" opacity=".6"/><circle cx="222" cy="348" r="5" fill="#f59ab8" opacity=".6"/><path d="M186 306 l14 8 l14 -8 l-4 14 l-20 0z" fill="#f47aa8"/><circle cx="200" cy="312" r="4" fill="#ffd1e2"/>';
  s+='<ellipse cx="234" cy="362" rx="12" ry="10" fill="#c99067"/></g>';
  for(var j=0;j<Math.min(n,max);j++){var g=R[j],q=H[j];s+=adG(j,'<ellipse cx="'+q[0].toFixed(0)+'" cy="'+q[1]+'" rx="15" ry="18" fill="'+colDe(g)+'"/><path d="M'+(q[0]-3).toFixed(0)+' '+(q[1]+19)+' l3 -3 l3 3z" fill="'+colDe(g)+'"/><ellipse cx="'+(q[0]-5).toFixed(0)+'" cy="'+(q[1]-7)+'" rx="4" ry="6" fill="#fff" opacity=".45"/>'+emoT(q[0],q[1]+1,9,g.emoji),'fl')}
  for(var e=n;e<Math.min(max,n+5);e++){var r2=H[e];s+='<ellipse cx="'+r2[0].toFixed(0)+'" cy="'+r2[1]+'" rx="11" ry="13" fill="#fff" opacity=".7"/>'}
  return s+mas(n,max,350,425)}},
'bs-biberon':{n:'Biberón y burbujas',t:'El baby shower de',claro:1,bg:'linear-gradient(175deg,#e8fbf3,#c3eedc 55%,#fff6d8)',img:['#c3eedc','#2f8f6b'],fx:'chispas',
 svg:function(R){var s=BST.replace('fill="#fff"','fill="#22715a"');
  s+='<path d="M-10 440 Q200 400 410 440Z" fill="#a9e3cb"/>';
  s+='<g class="fl"><path d="M186 74 Q200 54 214 74 L218 98 L182 98Z" fill="#f7c873"/><rect x="170" y="96" width="60" height="22" rx="8" fill="#66c7a2"/>';
  s+='<path d="M160 118 L240 118 Q252 124 252 140 L252 360 Q252 392 220 392 L180 392 Q148 392 148 360 L148 140 Q148 124 160 118Z" fill="#fff" fill-opacity=".85" stroke="#66c7a2" stroke-width="4"/>';
  s+='<path d="M151 250 L249 250 L249 360 Q249 389 220 389 L180 389 Q151 389 151 360Z" fill="#fff5dc"/>';
  for(var m=0;m<5;m++){s+='<path d="M232 '+(160+m*42)+' L248 '+(160+m*42)+'" stroke="#66c7a2" stroke-width="3"/>'}
  s+='<path d="M170 140 Q166 220 172 300" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".9"/><path d="M188 300 l12 -10 l12 10 l-12 12z" fill="#f59ab8"/></g>';
  var n=R.length,max=26,k=0;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x,y,t=0;do{x=26+rnd(i*7+k+951)*348;y=70+rnd(i*7+k+952)*330;k++;t++}while(t<20&&x>132&&x<268&&y>50&&y<408);
   var r=13+rnd(i+953)*6;s+=adG(i,'<circle cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" r="'+r.toFixed(0)+'" fill="'+colDe(g)+'" fill-opacity=".85" stroke="#fff" stroke-width="2"/><circle cx="'+(x-r*.35).toFixed(0)+'" cy="'+(y-r*.4).toFixed(0)+'" r="'+(r*.22).toFixed(1)+'" fill="#fff" opacity=".8"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'bs-ropita':{n:'Tendedero de ropita',t:'El baby shower de',claro:1,bg:'linear-gradient(175deg,#fffbe6,#ffefb3 55%,#e3f3ff)',img:['#ffefb3','#b0841c'],fx:'petalos',
 svg:function(R){var s=BST.replace('fill="#fff"','fill="#8a6514"');
  s+='<circle cx="60" cy="80" r="26" fill="#ffd95a"/><path d="M-10 440 Q200 404 410 440Z" fill="#cfe9b8"/>';
  s+='<rect x="18" y="96" width="8" height="330" rx="3" fill="#b98a4a"/><rect x="374" y="96" width="8" height="330" rx="3" fill="#b98a4a"/>';
  function body(x,y,c){return '<path d="M'+(x-13)+' '+(y-14)+' L'+(x-5)+' '+(y-16)+' Q'+x+' '+(y-10)+' '+(x+5)+' '+(y-16)+' L'+(x+13)+' '+(y-14)+' L'+(x+19)+' '+(y-4)+' L'+(x+12)+' '+(y)+' L'+(x+12)+' '+(y+16)+' Q'+(x+6)+' '+(y+24)+' '+(x+3)+' '+(y+22)+' L'+(x-3)+' '+(y+22)+' Q'+(x-6)+' '+(y+24)+' '+(x-12)+' '+(y+16)+' L'+(x-12)+' '+(y)+' L'+(x-19)+' '+(y-4)+'Z" fill="'+c+'" stroke="#fff" stroke-width="1.6"/><rect x="'+(x-2)+'" y="'+(y-21)+'" width="4" height="9" rx="1" fill="#d9a25a"/>'}
  var n=R.length,max=24;for(var f=0;f<3;f++){var y0=118+f*100;s+='<path d="M22 '+y0+' Q200 '+(y0+26)+' 378 '+y0+'" stroke="#8a7a62" stroke-width="2" fill="none"/>'}
  for(var i=0;i<Math.min(n,max);i++){var g=R[i],f2=Math.floor(i/8),c=i%8,x=48+c*43.4,y0=118+f2*100,y=y0+26*(1-Math.pow((x-200)/178,2))+20;
   s+=adG(i,body(x,y,colDe(g))+emoT(x,y+5,9,g.emoji),'fl')}
  for(var j=n;j<Math.min(max,n+4);j++){var c2=j%8,f3=Math.floor(j/8),xx=48+c2*43.4,yy=118+f3*100+26*(1-Math.pow((xx-200)/178,2))+20;s+=body(xx,yy,'#fff')}
  return s+mas(n,max,350,425)}},
'ba-palomas':{n:'Palomas y nubes',t:'El bautizo de',claro:1,bg:'linear-gradient(175deg,#f4f9ff,#dcebfa 55%,#fdf6e9)',img:['#dcebfa','#4d77a8'],fx:'petalos',
 svg:function(R){var s=TTL('¡Bendiciones! 🕊️','#4d77a8');
  s+='<circle cx="200" cy="190" r="120" fill="#fff8df" opacity=".8"/>';for(var k=0;k<16;k++){var a=k*Math.PI/8;s+='<path d="M'+(200+Math.cos(a)*126).toFixed(0)+' '+(190+Math.sin(a)*126).toFixed(0)+' L'+(200+Math.cos(a)*160).toFixed(0)+' '+(190+Math.sin(a)*160).toFixed(0)+'" stroke="#f3d88a" stroke-width="3" opacity=".6"/>'}
  s+='<g class="fl"><path d="M200 150 C170 120 120 130 110 150 C140 150 160 165 175 180 C160 190 150 205 150 220 C175 205 200 200 215 196 C240 210 262 214 280 210 C262 200 248 188 240 175 C262 160 280 140 286 118 C258 130 232 138 214 150 C212 138 206 128 196 122 C192 132 194 142 200 150Z" fill="#fff" stroke="#9db8d6" stroke-width="2"/><circle cx="203" cy="138" r="2.6" fill="#4d77a8"/><path d="M196 128 l-10 -3 l9 7z" fill="#f2c46b"/></g>';
  s+='<g fill="#fff"><ellipse cx="70" cy="400" rx="90" ry="30"/><ellipse cx="330" cy="404" rx="100" ry="32"/><ellipse cx="200" cy="424" rx="150" ry="30"/></g>';
  var P=[];for(var r=0;r<3;r++)for(var c=0;c<8;c++)P.push([40+c*46+(r%2?23:0),300+r*38]);
  var n=R.length,max=P.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=P[i];s+=adG(i,'<path d="M'+p[0]+' '+(p[1]-16)+' Q'+(p[0]+13)+' '+(p[1]+2)+' '+p[0]+' '+(p[1]+12)+' Q'+(p[0]-13)+' '+(p[1]+2)+' '+p[0]+' '+(p[1]-16)+'Z" fill="'+colDe(g)+'" stroke="#fff" stroke-width="2"/>'+emoT(p[0],p[1]+1,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'ba-concha':{n:'Concha y agua',t:'El bautizo de',claro:1,bg:'linear-gradient(175deg,#eefaff,#c9ecf5 55%,#fdf3f6)',img:['#c9ecf5','#2e86a0'],fx:'chispas',
 svg:function(R){var s=TTL('Mi bautizo 💧','#2e86a0');
  s+='<g class="fl" transform="translate(200 250)"><path d="M-110 30 Q-120 -90 0 -110 Q120 -90 110 30 Q0 60 -110 30Z" fill="#fde9ef" stroke="#e7a9be" stroke-width="3"/>';
  for(var k=-4;k<=4;k++){s+='<path d="M0 40 L'+(k*26)+' -100" stroke="#e7a9be" stroke-width="2.4" opacity=".8"/>'}
  s+='<rect x="-26" y="30" width="52" height="34" rx="8" fill="#f3c9d6"/></g>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=Math.PI*(1.05+.9*((i%12)/11)),rad=i<12?175:140,x=200+Math.cos(a)*rad,y=250+Math.sin(a)*rad*.9+(i<12?0:12);
   s+=adG(i,'<path d="M'+x.toFixed(0)+' '+(y-17).toFixed(0)+' Q'+(x+13).toFixed(0)+' '+(y+1).toFixed(0)+' '+x.toFixed(0)+' '+(y+12).toFixed(0)+' Q'+(x-13).toFixed(0)+' '+(y+1).toFixed(0)+' '+x.toFixed(0)+' '+(y-17).toFixed(0)+'Z" fill="'+colDe(g)+'" stroke="#fff" stroke-width="2"/>'+emoT(x,y+1,8,g.emoji),'fl')}
  s+='<path d="M-10 440 Q200 400 410 440Z" fill="#a9dbe9"/>';
  return s+mas(n,max,350,425)}},
'ba-vela':{n:'Vela bautismal',t:'El bautizo de',bg:'linear-gradient(170deg,#283a5a,#4a6a94 55%,#e9d9b6)',img:['#283a5a','#e9d9b6'],fx:'chispas',
 svg:function(R){var s=TTL('Luz para tu camino ✨','#fff');
  for(var e=0;e<26;e++){s+='<circle cx="'+(rnd(e+1101)*400).toFixed(0)+'" cy="'+(50+rnd(e+1102)*300).toFixed(0)+'" r="'+(.8+rnd(e+1103)*1.6).toFixed(1)+'" fill="#fff" opacity="'+(.3+rnd(e+1104)*.6).toFixed(2)+'"/>'}
  s+='<circle cx="200" cy="150" r="70" fill="#ffe39a" opacity=".25"/><g class="fl"><path d="M200 108 Q214 132 200 150 Q186 132 200 108Z" fill="#ffd25a"/><path d="M200 122 Q206 136 200 146 Q194 136 200 122Z" fill="#fff6d0"/>';
  s+='<rect x="184" y="152" width="32" height="230" rx="6" fill="#fffaf0" stroke="#e5d3a8" stroke-width="2"/><path d="M184 220 Q200 236 216 220 L216 246 Q200 262 184 246Z" fill="#c9a24a"/><path d="M200 240 l-26 50 l14 -4 l6 14z M200 240 l26 50 l-14 -4 l-6 14z" fill="#e8c86a"/></g>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],sd=i%2?1:-1,k=Math.floor(i/2),x=200+sd*(62+(k%3)*44+rnd(i+1105)*14),y=120+Math.floor(k/3)*56+(k%3)*10;
   s+=adG(i,'<path d="'+estrellaP(x,y,14)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-opacity=".7"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'ba-angel':{n:'Angelito en las nubes',t:'El bautizo de',claro:1,bg:'linear-gradient(175deg,#fff6fb,#f2def0 55%,#e3efff)',img:['#f2def0','#9a5f9a'],fx:'petalos',
 svg:function(R){var s=TTL('Bendiciones 👼','#9a5f9a');
  s+='<g class="fl"><ellipse cx="200" cy="118" rx="30" ry="8" fill="none" stroke="#e8c86a" stroke-width="5"/><path d="M168 200 Q100 150 120 230 Q150 230 172 214Z" fill="#fff" stroke="#d9c2e2" stroke-width="2"/><path d="M232 200 Q300 150 280 230 Q250 230 228 214Z" fill="#fff" stroke="#d9c2e2" stroke-width="2"/>';
  s+='<circle cx="200" cy="160" r="30" fill="#f6d5bd"/><path d="M174 150 Q200 120 226 150 Q214 138 200 140 Q186 138 174 150Z" fill="#e8b25a"/><circle cx="190" cy="162" r="3" fill="#5a3a2a"/><circle cx="210" cy="162" r="3" fill="#5a3a2a"/><path d="M193 172 Q200 178 207 172" stroke="#c96a6a" stroke-width="2" fill="none"/>';
  s+='<path d="M176 188 Q200 182 224 188 L236 262 Q200 274 164 262Z" fill="#fff" stroke="#d9c2e2" stroke-width="2"/></g>';
  s+='<g fill="#fff"><ellipse cx="200" cy="282" rx="120" ry="22"/><circle cx="130" cy="272" r="24"/><circle cx="270" cy="272" r="26"/><circle cx="200" cy="262" r="28"/></g>';
  var P=[];for(var r=0;r<2;r++)for(var c=0;c<10;c++)P.push([30+c*38+(r?19:0),330+r*46]);for(var c2=0;c2<4;c2++)P.push([46+c2*22,90+c2*30]);
  var n=R.length,max=P.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=P[i];s+=adG(i,'<path d="'+corazonP(p[0],p[1],11)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-width="1.5"/>'+emoT(p[0],p[1]+1,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'co-caliz':{n:'Cáliz y luz',t:'La primera comunión de',bg:'linear-gradient(170deg,#3a2a12,#7a5a24 55%,#f3e2b5)',img:['#3a2a12','#f3e2b5'],fx:'chispas',
 svg:function(R){var s=TTL('Mi primera comunión ✨','#fff');
  for(var k=0;k<24;k++){var a=k*Math.PI/12;s+='<path d="M200 140 L'+(200+Math.cos(a)*190).toFixed(0)+' '+(140+Math.sin(a)*190).toFixed(0)+'" stroke="#ffe7a6" stroke-width="'+(k%2?1.5:3)+'" opacity=".35"/>'}
  s+='<g class="fl"><circle cx="200" cy="140" r="38" fill="#fffaf0" stroke="#e8c86a" stroke-width="4"/><path d="M200 120 L200 160 M184 134 L216 134" stroke="#e8c86a" stroke-width="4"/>';
  s+='<path d="M150 190 L250 190 Q246 250 206 262 L206 330 Q230 336 236 350 L164 350 Q170 336 194 330 L194 262 Q154 250 150 190Z" fill="#e8c86a" stroke="#a8812a" stroke-width="3"/><path d="M160 200 L240 200" stroke="#fff3c8" stroke-width="3"/></g>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],sd=i%2?1:-1,k=Math.floor(i/2),x=200+sd*(80+(k%3)*40),y=110+Math.floor(k/3)*62+(k%3)*12;
   s+=adG(i,'<circle cx="'+x+'" cy="'+y+'" r="14" fill="'+colDe(g)+'" stroke="#fff" stroke-width="2"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  s+='<rect x="0" y="396" width="400" height="44" fill="#2a1d0c" opacity=".55"/>';
  return s+mas(n,max,350,425)}},
'co-espigas':{n:'Espigas y uvas',t:'La primera comunión de',claro:1,bg:'linear-gradient(175deg,#fffbef,#f5e8c4 55%,#eaf3e0)',img:['#f5e8c4','#8a6a1c'],fx:'petalos',
 svg:function(R){var s=TTL('Mi primera comunión 🌾','#8a6a1c');
  function espiga(x,y,rot){var p='<g transform="translate('+x+' '+y+') rotate('+rot+')"><path d="M0 0 L0 -150" stroke="#c9a24a" stroke-width="3"/>';for(var k=0;k<7;k++){p+='<ellipse cx="-7" cy="'+(-60-k*13)+'" rx="5" ry="10" transform="rotate(-25 -7 '+(-60-k*13)+')" fill="#e8c86a"/><ellipse cx="7" cy="'+(-60-k*13)+'" rx="5" ry="10" transform="rotate(25 7 '+(-60-k*13)+')" fill="#e8c86a"/>'}return p+'</g>'}
  s+='<g class="fl">'+espiga(170,380,-14)+espiga(200,385,0)+espiga(230,380,14)+'<path d="M160 330 Q200 350 240 330 L236 344 Q200 362 164 344Z" fill="#fff" stroke="#c9a24a" stroke-width="2"/></g>';
  var P=[];[[80,110],[110,150],[60,170],[95,200],[130,190],[70,235],[110,245],[85,280],[320,110],[290,150],[340,170],[305,200],[270,190],[330,235],[290,245],[315,280],[140,100],[260,100],[200,80],[50,300],[350,300],[200,180]].forEach(function(p){P.push(p)});
  var n=R.length,max=P.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=P[i];s+=adG(i,'<circle cx="'+p[0]+'" cy="'+p[1]+'" r="14" fill="'+colDe(g)+'" stroke="#fff" stroke-width="2"/><circle cx="'+(p[0]-4)+'" cy="'+(p[1]-5)+'" r="3.5" fill="#fff" opacity=".6"/>'+emoT(p[0],p[1]+1,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'co-paloma':{n:'Paloma y vitral',t:'La primera comunión de',claro:1,bg:'linear-gradient(175deg,#f2f6ff,#dfe6fb 55%,#fbefe2)',img:['#dfe6fb','#4a5aa0'],fx:'chispas',
 svg:function(R){var s=TTL('Mi primera comunión 🕊️','#4a5aa0');
  s+='<path d="M90 400 L90 170 Q90 70 200 60 Q310 70 310 170 L310 400Z" fill="#fff" opacity=".7" stroke="#b7c2e6" stroke-width="4"/>';
  var P=[];for(var r=0;r<6;r++){var cnt=r===0?3:5;for(var c=0;c<cnt;c++)P.push([cnt===3?160+c*40:116+c*42,136+r*46])}
  var n=R.length,max=P.length;for(var j=0;j<max;j++){var q=P[j],gg=R[j];s+=(j<n?adG(j,'<rect x="'+(q[0]-17)+'" y="'+(q[1]-20)+'" width="34" height="40" rx="6" fill="'+colDe(gg)+'" opacity=".9" stroke="#fff" stroke-width="2"/>'+emoT(q[0],q[1]+1,9,gg.emoji),'fl'):'<rect x="'+(q[0]-17)+'" y="'+(q[1]-20)+'" width="34" height="40" rx="6" fill="#e9eefc" stroke="#fff" stroke-width="2"/>')}
  s+='<g class="fl" transform="translate(200 92) scale(.42) translate(-200 -165)"><path d="M200 150 C170 120 120 130 110 150 C140 150 160 165 175 180 C160 190 150 205 150 220 C175 205 200 200 215 196 C240 210 262 214 280 210 C262 200 248 188 240 175 C262 160 280 140 286 118 C258 130 232 138 214 150 C212 138 206 128 196 122 C192 132 194 142 200 150Z" fill="#fff" stroke="#9db8d6" stroke-width="3"/></g>';
  return s+mas(n,max,350,425)}},
'co-rosas':{n:'Rosas blancas',t:'La primera comunión de',claro:1,bg:'linear-gradient(175deg,#fff,#f6eef2 55%,#eef6ee)',img:['#f6eef2','#8a4a6a'],fx:'petalos',
 svg:function(R){var s=TTL('Mi primera comunión 🤍','#8a4a6a');
  s+='<g class="fl"><path d="M200 300 L200 120 M170 160 L230 160" stroke="#d8b66a" stroke-width="10" stroke-linecap="round"/></g>';
  var H=[];for(var r2=0;r2<4;r2++){var cnt=5+r2,yy=220+r2*44,half=70+r2*40;for(var c=0;c<cnt;c++)H.push([200-half+c*(2*half)/(cnt-1),yy])}
  var n=R.length,max=H.length;for(var i=0;i<Math.min(n,max);i++){var g=R[i],p=H[i];s+=adG(i,rosaB(p[0],p[1],13,colDe(g))+emoT(p[0],p[1]+21,8,g.emoji),'fl')}
  for(var j=n;j<Math.min(max,n+6);j++){var q=H[j];s+=rosaB(q[0],q[1],10,'#fff')}
  return s+mas(n,max,350,425)}},
'rg-globo':{n:'Globo sorpresa',t:'¿Niño o niña? de',claro:1,bg:'linear-gradient(90deg,#dff0ff,#fff 50%,#ffe3ee)',img:['#dff0ff','#ffe3ee'],fx:'chispas',
 svg:function(R){var s=TTL('¿Niño o niña? 🎈','#5a5a7a');
  s+='<g class="fl"><ellipse cx="200" cy="190" rx="90" ry="104" fill="#2b2b3a"/><ellipse cx="170" cy="150" rx="18" ry="30" fill="#fff" opacity=".18"/><text x="200" y="218" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="96" fill="#fff">?</text><path d="M194 292 l6 -6 l6 6z" fill="#2b2b3a"/><path d="M200 294 Q190 340 204 400" stroke="#888" stroke-width="2" fill="none"/></g>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],sd=i%2?1:-1,k=Math.floor(i/2),x=200+sd*(128+(k%2)*42),y=80+Math.floor(k/2)*58+(k%2)*22,col=sd<0?'#7fb3e8':'#f29ac0';
   s+=adG(i,'<ellipse cx="'+x+'" cy="'+y+'" rx="15" ry="18" fill="'+col+'"/><ellipse cx="'+(x-5)+'" cy="'+(y-7)+'" rx="4" ry="6" fill="#fff" opacity=".5"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'rg-votos':{n:'Pizarrón de votos',t:'¿Niño o niña? de',bg:'linear-gradient(170deg,#2e3b36,#3e5048 60%,#c9b18a)',img:['#2e3b36','#c9b18a'],fx:'chispas',
 svg:function(R){var s=TTL('¿Niño o niña? 🍼','#fff');
  s+='<rect x="30" y="60" width="340" height="330" rx="12" fill="#2a3530" stroke="#b08a5a" stroke-width="10"/><path d="M200 80 L200 370" stroke="#fff" stroke-width="2" stroke-dasharray="6 6" opacity=".5"/>';
  s+='<text x="115" y="108" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="30" fill="#9cc8f2">Niño</text><text x="285" y="108" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="30" fill="#f6a8c8">Niña</text>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],sd=i%2,k=Math.floor(i/2),x=(sd?230:60)+(k%3)*55,y=150+Math.floor(k/3)*52;
   s+=adG(i,'<circle cx="'+x+'" cy="'+y+'" r="17" fill="'+(sd?'#f6a8c8':'#9cc8f2')+'" stroke="#fff" stroke-width="2"/>'+emoT(x,y+1,10,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'rg-confeti':{n:'Lluvia de confeti',t:'¿Niño o niña? de',claro:1,bg:'linear-gradient(175deg,#fdf7ff,#efe6fb 55%,#fff3e6)',img:['#efe6fb','#7a5aa8'],fx:'chispas',
 svg:function(R){var s=TTL('¡Ya casi lo sabemos! 🎉','#7a5aa8');
  for(var k=0;k<60;k++){var x=rnd(k+1201)*400,y=50+rnd(k+1202)*360,c=k%2?'#9cc8f2':'#f6a8c8';s+='<rect x="'+x.toFixed(0)+'" y="'+y.toFixed(0)+'" width="6" height="11" rx="1.5" fill="'+c+'" transform="rotate('+(rnd(k+1203)*180).toFixed(0)+' '+x.toFixed(0)+' '+y.toFixed(0)+')" opacity=".8"/>'}
  s+='<g class="fl"><rect x="130" y="250" width="140" height="120" rx="10" fill="#fff" stroke="#c9b6e6" stroke-width="3"/><rect x="120" y="226" width="160" height="32" rx="8" fill="#b79be0"/><path d="M200 226 L200 370" stroke="#f6a8c8" stroke-width="12"/><path d="M200 226 Q170 190 150 214 Q170 230 200 226 Q230 190 250 214 Q230 230 200 226Z" fill="#9cc8f2"/></g>';
  var n=R.length,max=22;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+1210)*340,y=70+rnd(i+1211)*150;
   s+=adG(i,'<path d="'+estrellaP(x,y,14)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-width="1.5"/>'+emoT(x,y+1,9,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'rg-huellas':{n:'Huellitas',t:'¿Niño o niña? de',claro:1,bg:'linear-gradient(175deg,#f4fbff,#e5f1fb 50%,#fdeaf2)',img:['#e5f1fb','#5a7a9a'],fx:'petalos',
 svg:function(R){var s=TTL('¿Niño o niña? 👣','#5a7a9a');
  function pie(x,y,c,r){var p='<g transform="translate('+x+' '+y+') rotate('+r+')"><ellipse cx="0" cy="0" rx="11" ry="16" fill="'+c+'"/>';[[-8,-20,4],[-2,-24,4.2],[4,-23,3.8],[9,-19,3.4],[12,-13,3]].forEach(function(t){p+='<circle cx="'+t[0]+'" cy="'+t[1]+'" r="'+t[2]+'" fill="'+c+'"/>'});return p+'</g>'}
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],k=i,x=60+(k%6)*56+(Math.floor(k/6)%2?28:0),y=100+Math.floor(k/6)*78+(k%2?14:0);
   s+=adG(i,pie(x,y,colDe(g),(k%2?12:-12))+emoT(x,y+6,8,g.emoji),'fl')}
  for(var j=n;j<Math.min(max,n+4);j++){var x2=60+(j%6)*56+(Math.floor(j/6)%2?28:0),y2=100+Math.floor(j/6)*78;s+=pie(x2,y2,'#fff',0)}
  return s+mas(n,max,350,425)}},
'av-corazones':{n:'Lluvia de corazones',t:'El aniversario de',bg:'linear-gradient(170deg,#4a1426,#8a2a48 55%,#f3c2cf)',img:['#4a1426','#f3c2cf'],fx:'petalos',
 svg:function(R){var s=TTL('¡Feliz aniversario! 💞','#fff');
  s+='<g class="fl"><path d="'+corazonP(200,230,95)+'" fill="#f0627f" stroke="#fff" stroke-width="4"/><text x="200" y="245" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-weight="900" font-size="40" fill="#fff">Juntos</text></g>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=Math.PI*2*(i/Math.min(max,Math.max(n,12))),rad=150+(i%2)*22,x=200+Math.cos(a)*rad,y=225+Math.sin(a)*rad*.95;x=Math.max(22,Math.min(378,x));y=Math.max(62,Math.min(408,y));
   s+=adG(i,'<path d="'+corazonP(x,y,13)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-width="1.5"/>'+emoT(x,y+1,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'av-copas':{n:'Brindis',t:'El aniversario de',bg:'linear-gradient(170deg,#1f2240,#3a3f72 55%,#d9c08a)',img:['#1f2240','#d9c08a'],fx:'chispas',
 svg:function(R){var s=TTL('¡Salud por el amor! 🥂','#fff');
  s+='<g class="fl"><g transform="rotate(-14 170 260)"><path d="M140 140 L200 140 Q200 220 170 228 Q140 220 140 140Z" fill="#f3d98a" opacity=".85" stroke="#fff" stroke-width="3"/><path d="M170 228 L170 330 M146 334 L194 334" stroke="#fff" stroke-width="4"/></g>';
  s+='<g transform="rotate(14 230 260)"><path d="M200 140 L260 140 Q260 220 230 228 Q200 220 200 140Z" fill="#f3d98a" opacity=".85" stroke="#fff" stroke-width="3"/><path d="M230 228 L230 330 M206 334 L254 334" stroke="#fff" stroke-width="4"/></g></g>';
  var n=R.length,max=24;for(var i=0;i<Math.min(n,max);i++){var g=R[i],x=30+rnd(i+1301)*340,y=60+rnd(i+1302)*340;if(x>110&&x<290&&y>110&&y<350){x=x<200?x-90:x+90}
   s+=adG(i,'<circle cx="'+x.toFixed(0)+'" cy="'+y.toFixed(0)+'" r="13" fill="'+colDe(g)+'" stroke="#fff" stroke-width="1.5" opacity=".95"/>'+emoT(x,y+1,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'av-fotos':{n:'Fotos de su historia',t:'El aniversario de',claro:1,bg:'linear-gradient(175deg,#fff8f0,#f6e6d6 55%,#f3dfe6)',img:['#f6e6d6','#8a5a3a'],fx:'petalos',
 svg:function(R){var s=TTL('Nuestra historia 📸','#8a5a3a');
  var n=R.length,max=21;for(var f=0;f<3;f++){var y0=96+f*108;s+='<path d="M10 '+y0+' Q200 '+(y0+24)+' 390 '+y0+'" stroke="#b08a6a" stroke-width="2" fill="none"/>'}
  for(var i=0;i<Math.min(n,max);i++){var g=R[i],f2=Math.floor(i/7),c=i%7,x=40+c*53,y0=96+f2*108,y=y0+24*(1-Math.pow((x-200)/190,2))+8,rot=((rnd(i+1401)-.5)*14).toFixed(0);
   s+=adG(i,'<g transform="rotate('+rot+' '+x+' '+y+')"><rect x="'+(x-20)+'" y="'+(y)+'" width="40" height="48" fill="#fff" stroke="#e5d6c6"/><rect x="'+(x-16)+'" y="'+(y+4)+'" width="32" height="32" fill="'+colDe(g)+'"/></g><rect x="'+(x-3)+'" y="'+(y-6)+'" width="6" height="12" rx="1" fill="#c98a4a"/>'+emoT(x,y+21,10,g.emoji),'fl')}
  return s+mas(n,max,350,425)}},
'av-arbol':{n:'Árbol de corazones',t:'El aniversario de',claro:1,bg:'linear-gradient(175deg,#fff5f6,#fbe0e5 55%,#f0f6e8)',img:['#fbe0e5','#8a3a4a'],fx:'petalos',
 svg:function(R){var s=TTL('Años de amor 🌳','#8a3a4a');
  s+='<g class="fl"><path d="M192 410 L196 300 Q170 270 140 260 M196 300 Q230 266 262 258 M196 330 Q160 320 128 316 M198 330 Q240 326 272 318" stroke="#8a5a3a" stroke-width="10" fill="none" stroke-linecap="round"/><path d="M190 410 L210 410 L204 290 L196 290Z" fill="#8a5a3a"/></g>';
  s+='<path d="M-10 440 Q200 410 410 440Z" fill="#cfe3b8"/><g fill="#f7c6d2" opacity=".55"><ellipse cx="200" cy="190" rx="160" ry="112"/><circle cx="110" cy="160" r="60"/><circle cx="290" cy="160" r="60"/><circle cx="200" cy="110" r="70"/></g>';
  var n=R.length,max=26;for(var i=0;i<Math.min(n,max);i++){var g=R[i],a=rnd(i+1501)*Math.PI*2,r=rnd(i+1502),x=200+Math.cos(a)*r*150,y=190+Math.sin(a)*r*110;
   s+=adG(i,'<path d="'+corazonP(x,y,13)+'" fill="'+colDe(g)+'" stroke="#fff" stroke-width="1.5"/>'+emoT(x,y+1,8,g.emoji),'fl')}
  return s+mas(n,max,350,425)}}
};
function escenaNueva(regalos,opt){
  var d=ESC[opt.tema],n=regalos.length,nv=nivelDe(n);
  return '<svg xmlns="http://www.w3.org/2000/svg" class="escena-svg esc2 nivel-'+nv+'" viewBox="0 0 400 440" width="400" height="440" role="img" aria-label="'+esc(d.n)+' con '+n+' mensajes">'+d.svg(regalos,opt)+'</svg>';
}
function disenoDe(t){return ESC[t]||(TEMAS[t]?{n:TEMAS[t].n==='Reyes'?'Árbol de Reyes':(t==='clasico'?'Árbol de Navidad':'Árbol '+TEMAS[t].n.toLowerCase()),t:'El árbol de',bg:'',img:null,fx:'nieve'}:null)}
function tituloDe(r){var d=disenoDe(r.tema)||disenoDe('clasico');return d.t}
function muestra(n){var cj=['cu.br.00.0','so.lu.03.2','al.me.04.4','pl.es.07.0','cu.co.10.1','so.ho.11.2','al.ra.00.2','cu.ma.06.0','pl.lu.13.0','cu.me.09.1','so.es.01.0','al.co.12.2','cu.ho.14.3','pl.br.02.5'];return ['rojo','dorado','azul','verde','rosa','morado','rojo','dorado','azul','verde','rosa','morado','rojo','dorado'].slice(0,n||12).map(function(c,i){return {icono:c,caja:cj[i],emoji:EMOJIS[i%EMOJIS.length]}})}
function fondoHero(el,tema){if(!el)return;var d=ESC[tema];el.style.background=d?d.bg:'';el.setAttribute('data-fx',d?d.fx:'nieve')}

/* ---------- v6: personalización, fotos y voz, filtros y reportes ---------- */
var FONDOS={noche:'linear-gradient(170deg,#0b1030,#1c2760 60%,#2c3a7a)',bosque:'linear-gradient(170deg,#0d2a22,#1f5a42 60%,#2f7a58)',vino:'linear-gradient(170deg,#3a0a1e,#6e1634 60%,#9b2b4a)',oceano:'linear-gradient(170deg,#06283d,#0f5a7a 60%,#1b8aa8)',atardecer:'linear-gradient(170deg,#3a1450,#a33a5a 55%,#f08a4a)',rosa:'linear-gradient(170deg,#6a1450,#c2416b 60%,#ff8fb0)',dorado:'linear-gradient(170deg,#2a1a05,#6a4a12 55%,#b8860b)',cielo:'linear-gradient(175deg,#9fd3f5,#cfeaff 55%,#fff6e0)'};
var FONDO_N={'':'Del diseño',noche:'Noche',bosque:'Bosque',vino:'Vino',oceano:'Océano',atardecer:'Atardecer',rosa:'Rosa',dorado:'Dorado',cielo:'Cielo claro'};
var PARTS={'':'Del diseño',nieve:'❄️ Nieve',chispas:'✨ Chispas',confeti:'🎊 Confeti',corazones:'💕 Corazones',petalos:'🌸 Pétalos',estrellas:'⭐ Estrellas',fuegos:'🎆 Fuegos',nada:'Sin efecto'};
function estiloDe(r){return (r&&r.estilo&&typeof r.estilo==='object')?r.estilo:{}}
function fondoDe(r){var e=estiloDe(r),d=ESC[r.tema];return e.f&&FONDOS[e.f]?FONDOS[e.f]:(d?d.bg:'')}
function fxDe(r){var e=estiloDe(r),d=ESC[r.tema];return e.p?e.p:(d?d.fx:'nieve')}
function claroDe(r){var e=estiloDe(r),d=ESC[r.tema];return e.f?e.f==='cielo':!!(d&&d.claro)}
/* envía con archivos (FormData) */
function apiArch(op,datos,arch){var f=new FormData();f.append('action','uoarbol');f.append('op',op);for(var k in (datos||{}))f.append(k,datos[k]);if(C.codigo&&accDe())f.append('acc',accDe());
  for(var a in (arch||{})){if(arch[a])f.append(a,arch[a],a+(a==='video'?(arch[a].type.indexOf('webm')>=0?'.webm':(arch[a].type.indexOf('quicktime')>=0?'.mov':'.mp4')):(arch[a].type.indexOf('image')===0?'.jpg':(arch[a].type.indexOf('mp4')>=0?'.m4a':'.webm'))))}
  return fetch(C.ajax,{method:'POST',body:f}).then(function(r){return r.json()}).catch(function(){return {ok:false,error:'Sin conexión. Intenta de nuevo.'}})}
/* foto: se achica en el celular antes de subir */
function comprime(file){return new Promise(function(ok,mal){var u=URL.createObjectURL(file),im=new Image();im.onload=function(){var mx=1280,r=Math.min(1,mx/Math.max(im.naturalWidth,im.naturalHeight)),cv=document.createElement('canvas');cv.width=Math.round(im.naturalWidth*r);cv.height=Math.round(im.naturalHeight*r);cv.getContext('2d').drawImage(im,0,0,cv.width,cv.height);URL.revokeObjectURL(u);cv.toBlob(function(b){b?ok({blob:b,canvas:cv}):mal()},'image/jpeg',.85)};im.onerror=function(){URL.revokeObjectURL(u);mal()};im.src=u})}
/* filtro automático de desnudos y contenido sexual (corre en el navegador, la foto no sale del celular para revisarse) */
var NSFW={m:null,p:null};
function cargaScript(src){return new Promise(function(ok,mal){var s=document.createElement('script');s.src=src;s.onload=ok;s.onerror=mal;document.head.appendChild(s)})}
function modeloNSFW(){if(NSFW.p)return NSFW.p;var J='https://cdn.jsdelivr.net/npm/';
  NSFW.p=cargaScript(J+'@tensorflow/tfjs@4.22.0/dist/tf.min.js').then(function(){return cargaScript(J+'nsfwjs@4.4.0/dist/browser/nsfwjs.min.js')}).then(function(){return cargaScript(J+'nsfwjs@4.4.0/dist/models/mobilenet_v2/model.min.js')}).then(function(){return cargaScript(J+'nsfwjs@4.4.0/dist/models/mobilenet_v2/group1-shard1of1.min.js')}).then(function(){return nsfwjs.load()}).then(function(m){NSFW.m=m;return m});
  NSFW.p.catch(function(){NSFW.p=null});return NSFW.p}
function revisaFoto(canvas,suave){return modeloNSFW().then(function(m){return m.classify(canvas)}).then(function(ps){var v={};ps.forEach(function(x){v[x.className]=x.probability});
  return {ok:suave?!((v.Porn||0)>.8||(v.Hentai||0)>.85):!((v.Porn||0)>.45||(v.Hentai||0)>.55||(v.Sexy||0)>.75)}}).catch(function(){return {ok:true,sinFiltro:true}})}
function eligeFoto(input,cb){var f=input.files&&input.files[0];input.value='';if(!f)return;if(!/^image\//.test(f.type)){toast('Elige una imagen');return}
  toast('🔍 Revisando la foto…');comprime(f).then(function(x){return revisaFoto(x.canvas).then(function(rv){if(!rv.ok){toast('🚫 Esa foto no está permitida');cb(null);return}cb(x.blob)})}).catch(function(){toast('No se pudo leer la foto')})}
/* grabadora de notas de voz (máx. 30 s) */
function grabadora(el,max,alCambiar){max=max||30;var rec=null,trozos=[],blob=null,t0=0,tm=null,url='';
  function pinta(){if(rec&&rec.state==='recording'){el.innerHTML='<button type="button" class="btn btn-rojo btn-sm" data-g="parar">⏹ Detener <span class="g-t">0</span>s</button>';return}
    if(blob){el.innerHTML='<audio controls src="'+url+'" style="height:36px;max-width:220px;vertical-align:middle"></audio> <button type="button" class="btn btn-claro btn-sm" data-g="quitar">Quitar</button>';return}
    el.innerHTML='<button type="button" class="btn btn-claro btn-sm" data-g="grabar">🎙️ Grabar nota de voz</button>'}
  el.addEventListener('click',function(e){var b=e.target.closest('[data-g]');if(!b)return;var a=b.getAttribute('data-g');
    if(a==='grabar'){if(!navigator.mediaDevices||!window.MediaRecorder){toast('Tu navegador no permite grabar audio');return}
      navigator.mediaDevices.getUserMedia({audio:true}).then(function(st){var tipos=['audio/mp4','audio/webm;codecs=opus','audio/webm','audio/ogg'],mt='';for(var i=0;i<tipos.length;i++){if(MediaRecorder.isTypeSupported&&MediaRecorder.isTypeSupported(tipos[i])){mt=tipos[i];break}}
        rec=new MediaRecorder(st,mt?{mimeType:mt,audioBitsPerSecond:48000}:undefined);trozos=[];rec.ondataavailable=function(ev){if(ev.data&&ev.data.size)trozos.push(ev.data)};
        rec.onstop=function(){st.getTracks().forEach(function(x){x.stop()});clearInterval(tm);blob=new Blob(trozos,{type:(rec.mimeType||'audio/webm').split(';')[0]});if(url)URL.revokeObjectURL(url);url=URL.createObjectURL(blob);rec=null;pinta();alCambiar&&alCambiar(blob)};
        rec.start();t0=Date.now();pinta();tm=setInterval(function(){var s=Math.floor((Date.now()-t0)/1000),x=el.querySelector('.g-t');if(x)x.textContent=s;if(s>=max&&rec)rec.stop()},250)}).catch(function(){toast('Permite el micrófono para grabar')})}
    else if(a==='parar'){if(rec)rec.stop()}
    else if(a==='quitar'){blob=null;if(url)URL.revokeObjectURL(url);url='';pinta();alCambiar&&alCambiar(null)}});
  pinta();return {limpia:function(){blob=null;pinta()}}}
/* adjuntos del mensaje (foto y voz del invitado) */
var ADJ={foto:null,voz:null};
function adjuntosRegalo(){ADJ={foto:null,voz:null,video:null};RETO=0;retoPinta();var p=$('#r-foto-prev');if(p)p.innerHTML='';var vb=$('#r-vid-b'),vp=$('#r-vid-prev');if(vp)vp.innerHTML='';if(vb){var okv=!!(estado&&estado.vtope&&estado.vusados<estado.vtope);vb.classList.toggle('oculto',!okv);vb.firstChild.textContent='🎬 Video ('+((estado&&estado.vseg)||15)+' s) ';var iv=$('#r-vid');if(iv)iv.value=''}var v=$('#r-voz');if(v){var n=v.cloneNode(false);v.parentNode.replaceChild(n,v);grabadora(n,30,function(b){ADJ.voz=b})}}
/* v37: pantalla en vivo para la fiesta (bodas): proyector o TV con el QR y los mensajes que los novios aprueban */
function pantallaVivo(){var vt=(location.hash.match(/vivo=([a-f0-9]{20})/)||[])[1]||'',its=[],k=0,ult='',fot={};document.body.classList.add('vivo-b');document.title='Pantalla en vivo';
  app.innerHTML='<div class="vv"><div class="vv-izq"><div class="vv-card" id="vv-card"><p class="vv-esp">💌 Los mensajes que aprueben los novios aparecerán aquí</p></div></div><div class="vv-der"><div class="vv-t">NUESTRA BODA</div><h1 id="vv-nom"></h1><div class="vv-qr" id="vv-qr"></div><p class="vv-inv">Escanea con tu cámara y déjanos un mensaje 💌</p><div class="vv-n" id="vv-n"></div><button class="vv-fs" id="vv-fs">⛶ Pantalla completa</button></div></div>';
  $('#vv-fs').onclick=function(){var d=document.documentElement;(d.requestFullscreen||d.webkitRequestFullscreen||function(){}).call(d)};
  function foto(id){if(fot[id])return Promise.resolve(fot[id]);var f=new URLSearchParams({action:'uoarbol',op:'mediam',codigo:C.codigo,m:id,vt:vt});return fetch(C.ajax,{method:'POST',body:f}).then(function(r){if(!r.ok)throw 0;return r.blob()}).then(function(b){fot[id]=URL.createObjectURL(b);return fot[id]}).catch(function(){return ''})}
  function muestra(){var c=$('#vv-card');if(!its.length){c.innerHTML='<p class="vv-esp">💌 Los mensajes que aprueben los novios aparecerán aquí</p>';return}k=k%its.length;var g=its[k];
    (g.mf?foto(g.mf):Promise.resolve('')).then(function(src){c.classList.remove('in');void c.offsetWidth;c.innerHTML=(src?'<img src="'+src+'" alt="">':'')+'<blockquote>«'+esc(g.mensaje)+'»</blockquote><cite>— '+esc(g.de)+'</cite>';c.classList.add('in')});k++}
  function trae(){api('vivo_ver',{codigo:C.codigo,vt:vt},true).then(function(r){if(!r.ok){app.innerHTML='<section class="secc"><div class="wrap centro"><h2>Esta pantalla no está disponible</h2><p>'+esc(r.error||'')+'</p></div></div></section>';clearInterval(t1);clearInterval(t2);return}
    $('#vv-nom').textContent=(r.boda&&r.boda.n1&&r.boda.n2)?r.boda.n1+' & '+r.boda.n2:r.nombre;$('#vv-n').textContent=r.total+(r.total===1?' mensaje':' mensajes')+' bajo el árbol 🎁';
    if(!$('#vv-qr').firstChild)qrLib().then(function(q){var o=q(0,'H');o.addData(r.url);o.make();$('#vv-qr').innerHTML=o.createImgTag(8,0)}).catch(function(){});
    var nu=r.off?[]:(r.items||[]),firma=nu.map(function(x){return x.id+':'+x.mf}).join(',');if(firma!==ult){var nuevo=nu.length&&its.length&&nu[0].id!==its[0].id;its=nu;ult=firma;if(nuevo)k=0;if(!its.length||r.off)muestra()}})}
  trae();var t1=setInterval(trae,12000),t2=setInterval(muestra,9000);setTimeout(muestra,1500)}
var VIVO={};
function vivoPanelHTML(r){if(!r.dueno||!fiesDe(r))return '';return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel" id="p-vivo"><h3>📺 Pantalla en vivo para la fiesta</h3><p style="margin:0 0 8px">Abran este enlace en una laptop conectada al proyector o a una pantalla: se ve su QR en grande y los mensajes y fotos de sus invitados. <b>Solo aparece lo que ustedes aprueben aquí.</b> Al usarla, ustedes leen los mensajes al aprobarlos (antes de abrir el árbol).</p><div id="vv-p"><button class="btn btn-pino btn-sm" data-vivo-cargar>Usar la pantalla en vivo</button></div></div></div></section>'}
function vivoPinta(x){var w=$('#vv-p');if(!w)return;if(!x.ok){w.innerHTML='<p class="err">'+esc(x.error||'No se pudo')+'</p>';return}VIVO=x;
  w.innerHTML='<div class="vv-acc"><a class="btn btn-oro btn-sm" href="'+esc(x.link)+'" target="_blank" rel="noopener">📺 Abrir la pantalla</a> <button class="btn btn-claro btn-sm" data-vivo-copiar>Copiar enlace</button></div>'+
  '<div class="vv-tg"><button class="btn btn-sm '+(x.off?'btn-pino':'btn-rojo')+'" data-vivo-cfg="vo" data-v="'+(x.off?'0':'1')+'">'+(x.off?'✅ Volver a mostrar mensajes':'🚨 Pánico: quitar todo de la pantalla')+'</button> <button class="btn btn-claro btn-sm" data-vivo-cfg="vs" data-v="'+(x.seguro?'0':'1')+'">'+(x.seguro?'📷 Mostrar fotos otra vez':'🛡️ Modo seguro: solo texto, sin fotos')+'</button></div>'+
  (x.off?'<p class="vv-aviso">🚨 La pantalla solo muestra su nombre y el QR. Nada de mensajes.</p>':'')+(x.seguro?'<p class="vv-aviso">🛡️ Modo seguro: la pantalla no muestra fotos.</p>':'')+
  '<p style="margin:10px 0 6px"><b>'+x.pend+'</b> por aprobar · <b>'+x.ok_n+'</b> en pantalla · '+x.no_n+' no mostrados <button class="rep" data-vivo-cargar>🔄 Revisar nuevos</button></p>'+
  (x.cola.length?x.cola.map(function(g){return '<div class="vv-it"><div>'+(g.mf?'<div class="vv-ft" data-vf="'+g.mf+'"></div>':'')+'<p>«'+esc(g.mensaje)+'»</p><small>— '+esc(g.de)+'</small></div><div class="vv-b"><button class="btn btn-pino btn-sm" data-vivo-mod="'+g.id+'" data-v="1">✅ Mostrar</button><button class="btn btn-claro btn-sm" data-vivo-mod="'+g.id+'" data-v="2">No mostrar</button></div></div>'}).join(''):'<p style="color:var(--gris)">No hay mensajes nuevos por aprobar.</p>');
  Array.prototype.forEach.call(w.querySelectorAll('[data-vf]'),function(el){var f=new URLSearchParams({action:'uoarbol',op:'mediam',codigo:C.codigo,clave:clave,m:el.getAttribute('data-vf'),cola:1});if(accDe())f.set('acc',accDe());fetch(C.ajax,{method:'POST',body:f}).then(function(r){if(!r.ok)throw 0;return r.blob()}).then(function(b){el.innerHTML='<img src="'+URL.createObjectURL(b)+'" alt="">'}).catch(function(){el.innerHTML=''})})}
document.addEventListener('click',function(e){var t=e.target;
  if(t.closest('[data-vivo-cargar]')){api('vivo_cola',{codigo:C.codigo,clave:clave},true).then(vivoPinta);clearInterval(VIVO.t);VIVO.t=setInterval(function(){if($('#vv-p')&&!document.hidden)api('vivo_cola',{codigo:C.codigo,clave:clave},true).then(vivoPinta)},20000);return}
  var md=t.closest('[data-vivo-mod]');if(md){md.disabled=true;api('vivo_mod',{codigo:C.codigo,clave:clave,id:md.getAttribute('data-vivo-mod'),v:md.getAttribute('data-v')},true).then(vivoPinta);return}
  var cf=t.closest('[data-vivo-cfg]');if(cf){var d={codigo:C.codigo,clave:clave};d[cf.getAttribute('data-vivo-cfg')]=cf.getAttribute('data-v');api('vivo_cfg',d,true).then(function(x){vivoPinta(x);if(x.ok)toast(cf.getAttribute('data-vivo-cfg')==='vo'?(x.off?'🚨 Pantalla vaciada':'✅ Mensajes de vuelta en la pantalla'):(x.seguro?'🛡️ Modo seguro prendido':'📷 Fotos de vuelta'))});return}
  if(t.closest('[data-vivo-copiar]')&&VIVO.link){try{navigator.clipboard.writeText(VIVO.link);toast('Enlace copiado. No lo publiques: es para su pantalla.')}catch(_){}}});
/* v38: roundRect para navegadores viejos */
(function(){function rr(x,y,w,h,r){r=Math.min(+r||0,w/2,h/2);this.moveTo(x+r,y);this.arcTo(x+w,y,x+w,y+h,r);this.arcTo(x+w,y+h,x,y+h,r);this.arcTo(x,y+h,x,y,r);this.arcTo(x,y,x+w,y,r);this.closePath()}
  if(window.Path2D&&!Path2D.prototype.roundRect)Path2D.prototype.roundRect=rr;if(window.CanvasRenderingContext2D&&!CanvasRenderingContext2D.prototype.roundRect)CanvasRenderingContext2D.prototype.roundRect=rr})();
/* Marcos ilustrados (v38). Todo se dibuja en canvas: sin imágenes externas. */
var MP=(function(){
var W=1080,H=1350;
function rn(s){var x=Math.sin(s*9301+49297)*233280;return x-Math.floor(x)}
function C(x){return x}
/* ---- primitivas ---- */
function acuarela(x,cx,cy,r,col,al){var g=x.createRadialGradient(cx,cy,r*.1,cx,cy,r);g.addColorStop(0,col.replace('A',al));g.addColorStop(.7,col.replace('A',al*.55));g.addColorStop(1,col.replace('A',0));x.fillStyle=g;x.beginPath();x.arc(cx,cy,r,0,7);x.fill()}
function papel(x,c1,c2,sem){var g=x.createLinearGradient(0,0,W,H);g.addColorStop(0,c1);g.addColorStop(1,c2);x.fillStyle=g;x.fillRect(0,0,W,H);
  for(var i=0;i<900;i++){x.fillStyle='rgba(120,100,80,'+(rn(i+sem)*.035)+')';x.fillRect(rn(i*3+sem)*W,rn(i*7+sem)*H,1+rn(i)*2,1+rn(i+1)*2)}}
function nube(x,cx,cy,s,col,cara,borde){x.save();x.translate(cx,cy);x.scale(s,s);
  var p=new Path2D();p.arc(-62,8,34,Math.PI*.5,Math.PI*1.5);p.arc(-28,-22,40,Math.PI*1.05,Math.PI*1.75);p.arc(18,-30,46,Math.PI*1.15,Math.PI*1.95);p.arc(60,0,34,Math.PI*1.5,Math.PI*.5);p.closePath();
  x.shadowColor='rgba(80,110,150,.18)';x.shadowBlur=18;x.shadowOffsetY=6;x.fillStyle=col;x.fill(p);x.shadowColor='transparent';
  var g=x.createLinearGradient(0,-70,0,40);g.addColorStop(0,'rgba(255,255,255,.75)');g.addColorStop(1,'rgba(255,255,255,0)');x.fillStyle=g;x.fill(p);
  if(borde){x.strokeStyle=borde;x.lineWidth=2.2;x.stroke(p)}
  if(cara){caraDormida(x,0,-4,1)}x.restore()}
function caraDormida(x,cx,cy,s){x.save();x.translate(cx,cy);x.scale(s,s);x.strokeStyle='#5a4636';x.lineWidth=3;x.lineCap='round';
  x.beginPath();x.arc(-14,-2,6,.15*Math.PI,.85*Math.PI);x.stroke();x.beginPath();x.arc(14,-2,6,.15*Math.PI,.85*Math.PI);x.stroke();
  x.beginPath();x.arc(0,8,5,.1*Math.PI,.9*Math.PI);x.stroke();x.fillStyle='rgba(244,150,160,.55)';x.beginPath();x.ellipse(-24,8,7,4.5,0,0,7);x.ellipse(24,8,7,4.5,0,0,7);x.fill();x.restore()}
function estrella(x,cx,cy,r,col,cara,rot){x.save();x.translate(cx,cy);x.rotate(rot||0);var p=new Path2D();for(var i=0;i<10;i++){var a=i*Math.PI/5-Math.PI/2,rr=i%2?r*.5:r;var X=Math.cos(a)*rr,Y=Math.sin(a)*rr;i?p.lineTo(X,Y):p.moveTo(X,Y)}p.closePath();
  x.lineJoin='round';x.lineWidth=r*.22;x.strokeStyle=col;x.stroke(p);x.fillStyle=col;x.fill(p);var g=x.createRadialGradient(-r*.2,-r*.3,0,0,0,r);g.addColorStop(0,'rgba(255,255,255,.45)');g.addColorStop(1,'rgba(255,255,255,0)');x.fillStyle=g;x.fill(p);
  if(cara)caraDormida(x,0,r*.05,r/40);x.restore()}
function luna(x,cx,cy,r,col){x.save();x.translate(cx,cy);x.rotate(-.35);var p=new Path2D();p.arc(0,0,r,Math.PI*.38,Math.PI*1.62);p.arc(r*.42,0,r*.78,Math.PI*1.52,Math.PI*.48,true);p.closePath();
  x.shadowColor='rgba(150,120,60,.25)';x.shadowBlur=14;x.fillStyle=col;x.fill(p);x.shadowColor='transparent';var g=x.createLinearGradient(-r,-r,r,r);g.addColorStop(0,'rgba(255,255,255,.4)');g.addColorStop(1,'rgba(0,0,0,.05)');x.fillStyle=g;x.fill(p);
  x.strokeStyle='#6b5338';x.lineWidth=r*.05;x.lineCap='round';x.beginPath();x.arc(-r*.5,-r*.05,r*.13,.15*Math.PI,.85*Math.PI);x.stroke();x.fillStyle='rgba(244,150,160,.55)';x.beginPath();x.ellipse(-r*.42,r*.22,r*.12,r*.07,0,0,7);x.fill();x.restore()}
function globo(x,cx,cy,r,col,hilo){x.save();x.strokeStyle='rgba(120,100,90,.55)';x.lineWidth=2;x.beginPath();x.moveTo(cx,cy+r*1.18);x.bezierCurveTo(cx-r*.3,cy+r*1.8,cx+r*.35,cy+r*2.3,cx+(hilo||0),cy+r*3);x.stroke();
  var g=x.createRadialGradient(cx-r*.35,cy-r*.4,r*.1,cx,cy,r*1.2);g.addColorStop(0,'#fff');g.addColorStop(.25,col);g.addColorStop(1,sombra(col));x.fillStyle=g;x.beginPath();x.ellipse(cx,cy,r,r*1.15,0,0,7);x.fill();
  x.fillStyle=sombra(col);x.beginPath();x.moveTo(cx-r*.13,cy+r*1.22);x.lineTo(cx+r*.13,cy+r*1.22);x.lineTo(cx,cy+r*1.1);x.fill();x.fillStyle='rgba(255,255,255,.7)';x.beginPath();x.ellipse(cx-r*.38,cy-r*.45,r*.14,r*.24,-.5,0,7);x.fill();x.restore()}
function sombra(c){var m=c.match(/#(..)(..)(..)/);if(!m)return c;return 'rgb('+[1,2,3].map(function(i){return Math.round(parseInt(m[i],16)*.78)}).join(',')+')'}
function aerostato(x,cx,cy,s,c1,c2){x.save();x.translate(cx,cy);x.scale(s,s);
  x.strokeStyle='#8a6a4a';x.lineWidth=2;[[-34,52,-16,96],[34,52,16,96],[-12,60,-6,96],[12,60,6,96]].forEach(function(l){x.beginPath();x.moveTo(l[0],l[1]);x.lineTo(l[2],l[3]);x.stroke()});
  x.fillStyle='#b98a5c';x.beginPath();x.roundRect?x.roundRect(-20,94,40,30,5):x.rect(-20,94,40,30);x.fill();x.strokeStyle='#8a6a4a';x.lineWidth=1.5;for(var i=-14;i<20;i+=8){x.beginPath();x.moveTo(i,96);x.lineTo(i,122);x.stroke()}
  var p=new Path2D();p.moveTo(0,-70);p.bezierCurveTo(70,-70,78,10,34,52);p.lineTo(-34,52);p.bezierCurveTo(-78,10,-70,-70,0,-70);
  x.save();x.clip(p);for(var k=-4;k<5;k++){x.fillStyle=k%2?c1:c2;x.beginPath();x.moveTo(0,-80);x.bezierCurveTo(k*22,-60,k*24,20,k*9,60);x.lineTo((k+1)*9,60);x.bezierCurveTo((k+1)*24,20,(k+1)*22,-60,0,-80);x.fill()}
  var g=x.createRadialGradient(-25,-40,5,0,-10,90);g.addColorStop(0,'rgba(255,255,255,.5)');g.addColorStop(1,'rgba(0,0,0,.12)');x.fillStyle=g;x.fillRect(-90,-90,180,160);x.restore();x.restore()}
function rama(x,cx,cy,s,rot,col){x.save();x.translate(cx,cy);x.rotate(rot);x.scale(s,s);x.strokeStyle=col;x.lineWidth=2.5;x.lineCap='round';x.beginPath();x.moveTo(0,0);x.quadraticCurveTo(6,-70,0,-140);x.stroke();
  for(var i=0;i<7;i++){var y=-18-i*18,d=i%2?1:-1;x.save();x.translate(d*2,y);x.rotate(d*(.9-i*.05));x.fillStyle=col;x.globalAlpha=.85;x.beginPath();x.ellipse(0,-14,7,16,0,0,7);x.fill();x.restore()}x.restore()}
function corazon(x,cx,cy,s,col){x.save();x.translate(cx,cy);x.scale(s,s);x.fillStyle=col;x.beginPath();x.moveTo(0,8);x.bezierCurveTo(-14,-2,-12,-14,-5,-14);x.bezierCurveTo(-1,-14,0,-10,0,-9);x.bezierCurveTo(0,-10,1,-14,5,-14);x.bezierCurveTo(12,-14,14,-2,0,8);x.fill();x.restore()}
function mono(x,cx,cy,s,col){x.save();x.translate(cx,cy);x.scale(s,s);x.fillStyle=col;x.strokeStyle=sombra(col);x.lineWidth=2;
  [-1,1].forEach(function(d){x.beginPath();x.moveTo(0,0);x.bezierCurveTo(d*30,-34,d*70,-22,d*62,4);x.bezierCurveTo(d*58,22,d*28,14,0,0);x.fill();x.stroke();
    x.beginPath();x.moveTo(0,4);x.bezierCurveTo(d*14,22,d*20,46,d*30,58);x.lineTo(d*18,62);x.bezierCurveTo(d*12,44,d*6,24,0,4);x.fill()});
  x.beginPath();x.ellipse(0,2,10,11,0,0,7);x.fill();x.stroke();x.restore()}
function oso(x,cx,cy,s,lazo){x.save();x.translate(cx,cy);x.scale(s,s);var cf='#d9b38c',cd='#b98e66',cc='#f3dcc0';
  function cir(X,Y,r,c){x.fillStyle=c;x.beginPath();x.arc(X,Y,r,0,7);x.fill()}
  x.shadowColor='rgba(110,80,50,.25)';x.shadowBlur=14;x.shadowOffsetY=5;
  x.fillStyle=cf;x.beginPath();x.ellipse(0,70,60,58,0,0,7);x.fill();x.shadowColor='transparent';
  cir(-44,110,22,cf);cir(44,110,22,cf);cir(-44,112,12,cc);cir(44,112,12,cc);
  cir(-58,62,18,cf);cir(58,62,18,cf);
  x.fillStyle=cc;x.beginPath();x.ellipse(0,78,34,32,0,0,7);x.fill();
  cir(-38,-36,18,cf);cir(38,-36,18,cf);cir(-38,-36,10,cc);cir(38,-36,10,cc);
  x.fillStyle=cf;x.beginPath();x.ellipse(0,0,52,46,0,0,7);x.fill();
  var g=x.createRadialGradient(-15,-20,5,0,0,60);g.addColorStop(0,'rgba(255,255,255,.25)');g.addColorStop(1,'rgba(0,0,0,.08)');x.fillStyle=g;x.beginPath();x.ellipse(0,0,52,46,0,0,7);x.fill();
  x.fillStyle=cc;x.beginPath();x.ellipse(0,14,20,15,0,0,7);x.fill();
  x.fillStyle='#3e2c20';x.beginPath();x.ellipse(0,7,7,5,0,0,7);x.fill();cir(-17,-6,4.5,'#3e2c20');cir(17,-6,4.5,'#3e2c20');cir(-15.5,-7.5,1.4,'#fff');cir(18.5,-7.5,1.4,'#fff');
  x.strokeStyle='#3e2c20';x.lineWidth=2.2;x.lineCap='round';x.beginPath();x.arc(-5,16,5,.1*Math.PI,.9*Math.PI);x.arc(5,16,5,.1*Math.PI,.9*Math.PI);x.stroke();
  x.fillStyle='rgba(240,140,150,.45)';x.beginPath();x.ellipse(-30,10,8,5,0,0,7);x.ellipse(30,10,8,5,0,0,7);x.fill();
  if(lazo)mono(x,0,40,.55,lazo);x.restore()}
function elefante(x,cx,cy,s,oreja,lazo){x.save();x.translate(cx,cy);x.scale(s,s);var c='#b9bec7',cd='#9aa0aa';
  x.shadowColor='rgba(80,80,100,.22)';x.shadowBlur=14;x.shadowOffsetY=5;x.fillStyle=c;x.beginPath();x.ellipse(0,70,56,50,0,0,7);x.fill();x.shadowColor='transparent';
  x.beginPath();x.ellipse(-36,112,18,14,0,0,7);x.ellipse(36,112,18,14,0,0,7);x.fill();x.fillStyle='#dfe2e7';x.beginPath();x.ellipse(-36,118,12,7,0,0,7);x.ellipse(36,118,12,7,0,0,7);x.fill();
  [-1,1].forEach(function(d){x.fillStyle=c;x.beginPath();x.ellipse(d*52,-2,36,42,d*.2,0,7);x.fill();x.fillStyle=oreja;x.beginPath();x.ellipse(d*54,0,24,30,d*.2,0,7);x.fill()});
  x.fillStyle=c;x.beginPath();x.ellipse(0,0,46,44,0,0,7);x.fill();
  x.strokeStyle=c;x.lineWidth=20;x.lineCap='round';x.beginPath();x.moveTo(0,18);x.quadraticCurveTo(4,62,30,52);x.stroke();
  x.fillStyle='#2f2f38';x.beginPath();x.arc(-17,-4,4.5,0,7);x.arc(17,-4,4.5,0,7);x.fill();x.fillStyle='#fff';x.beginPath();x.arc(-15.5,-5.5,1.4,0,7);x.arc(18.5,-5.5,1.4,0,7);x.fill();
  x.fillStyle='rgba(240,140,150,.5)';x.beginPath();x.ellipse(-28,12,7,4.5,0,0,7);x.ellipse(28,12,7,4.5,0,0,7);x.fill();
  if(lazo)mono(x,-28,-40,.42,lazo);x.restore()}
function jirafa(x,cx,cy,s){x.save();x.translate(cx,cy);x.scale(s,s);var c='#f2c96a',m='#d9964a';
  function el(X,Y,a,b,col){x.fillStyle=col;x.beginPath();x.ellipse(X,Y,a,b,0,0,7);x.fill()}
  x.shadowColor='rgba(150,100,40,.25)';x.shadowBlur=14;x.shadowOffsetY=5;el(0,110,52,46,c);x.shadowColor='transparent';
  el(-32,150,16,12,c);el(32,150,16,12,c);el(-32,156,13,7,'#8b5a33');el(32,156,13,7,'#8b5a33');
  x.fillStyle=c;x.fillRect(-16,10,32,90);
  [[-28,100,9],[22,118,10],[0,78,7],[-8,40,6],[8,60,6],[30,92,7],[-18,128,7]].forEach(function(t){el(t[0],t[1],t[2],t[2]*.8,m)});
  el(0,-10,44,38,c);el(0,8,26,16,'#f8e2b0');
  x.strokeStyle='#8b5a33';x.lineWidth=5;x.lineCap='round';x.beginPath();x.moveTo(-14,-42);x.lineTo(-18,-66);x.moveTo(14,-42);x.lineTo(18,-66);x.stroke();el(-18,-68,8,8,'#8b5a33');el(18,-68,8,8,'#8b5a33');
  el(-44,-22,14,8,c);el(44,-22,14,8,c);el(-46,-22,8,4,'#f5b0a0');el(46,-22,8,4,'#f5b0a0');
  el(-14,-14,4.5,4.5,'#3e2c20');el(14,-14,4.5,4.5,'#3e2c20');el(-12.8,-15.5,1.4,1.4,'#fff');el(15.2,-15.5,1.4,1.4,'#fff');
  el(-6,6,2.4,2.4,'#8b5a33');el(6,6,2.4,2.4,'#8b5a33');x.fillStyle='rgba(240,130,130,.5)';x.beginPath();x.ellipse(-28,0,7,4.5,0,0,7);x.ellipse(28,0,7,4.5,0,0,7);x.fill();
  x.strokeStyle='#8b5a33';x.lineWidth=2.4;x.beginPath();x.arc(0,10,8,.2*Math.PI,.8*Math.PI);x.stroke();x.restore()}
function sol(x,cx,cy,r){x.save();x.translate(cx,cy);x.fillStyle='#f7cf5a';for(var i=0;i<12;i++){x.save();x.rotate(i*Math.PI/6);x.beginPath();x.roundRect?x.roundRect(-r*.12,-r*1.75,r*.24,r*.6,r*.12):x.rect(-r*.12,-r*1.75,r*.24,r*.6);x.fill();x.restore()}
  x.beginPath();x.arc(0,0,r,0,7);x.fill();var g=x.createRadialGradient(-r*.3,-r*.3,0,0,0,r);g.addColorStop(0,'rgba(255,255,255,.4)');g.addColorStop(1,'rgba(255,200,80,0)');x.fillStyle=g;x.fill();caraDormida(x,0,0,r/34);x.restore()}
function arcoiris(x,cx,cy,r){x.save();x.translate(cx,cy);x.lineCap='round';['#f29bb0','#f7cf5a','#9fd3c7','#7fa7d9'].forEach(function(c,i){x.strokeStyle=c;x.lineWidth=r*.16;x.beginPath();x.arc(0,0,r-i*r*.16,Math.PI,0);x.stroke()});
  nube(x,-r*.95,r*.05,r/150,'#fff');nube(x,r*.95,r*.05,r/150,'#fff');x.restore()}
function confeti(x,sem,n,cols,zona){for(var i=0;i<n;i++){var X=rn(sem+i)*W,Y=rn(sem+i*2+.5)*H;if(zona&&zona(X,Y))continue;x.fillStyle=cols[i%cols.length];x.globalAlpha=.55+rn(i+sem*3)*.4;x.beginPath();x.arc(X,Y,2+rn(i*5+sem)*5,0,7);x.fill()}x.globalAlpha=1}
function bordeOndas(x,X,Y,w,h,r,col,lw,punteado){x.save();x.strokeStyle=col;x.lineWidth=lw;if(punteado)x.setLineDash(punteado);var p=new Path2D();
  var n=Math.round(w/ (r*2)),m=Math.round(h/(r*2)),dx=w/n,dy=h/m;p.moveTo(X,Y);
  for(var i=0;i<n;i++)p.arc(X+dx*(i+.5),Y,dx/2,Math.PI,0);for(var j=0;j<m;j++)p.arc(X+w,Y+dy*(j+.5),dy/2,-Math.PI/2,Math.PI/2);
  for(var i2=n-1;i2>=0;i2--)p.arc(X+dx*(i2+.5),Y+h,dx/2,0,Math.PI);for(var j2=m-1;j2>=0;j2--)p.arc(X,Y+dy*(j2+.5),dy/2,Math.PI/2,-Math.PI/2);
  x.stroke(p);x.restore();return p}
function marcoOrnamental(X,Y,w,h,c){var p=new Path2D(),k=c;p.moveTo(X+k,Y);p.lineTo(X+w*.38,Y);p.quadraticCurveTo(X+w*.5,Y-k*.9,X+w*.62,Y);p.lineTo(X+w-k,Y);p.quadraticCurveTo(X+w-k*.2,Y+k*.2,X+w,Y+k);
  p.lineTo(X+w,Y+h*.45);p.quadraticCurveTo(X+w+k*.5,Y+h*.5,X+w,Y+h*.55);p.lineTo(X+w,Y+h-k);p.quadraticCurveTo(X+w-k*.2,Y+h-k*.2,X+w-k,Y+h);
  p.lineTo(X+w*.62,Y+h);p.quadraticCurveTo(X+w*.5,Y+h+k*.6,X+w*.38,Y+h);p.lineTo(X+k,Y+h);p.quadraticCurveTo(X+k*.2,Y+h-k*.2,X,Y+h-k);
  p.lineTo(X,Y+h*.55);p.quadraticCurveTo(X-k*.5,Y+h*.5,X,Y+h*.45);p.lineTo(X,Y+k);p.quadraticCurveTo(X+k*.2,Y+k*.2,X+k,Y);p.closePath();return p}
/* foto que llena una forma (cover) */
var ENC=null;function foto(x,img,clip,bx){x.save();x.clip(clip);var iw=img.naturalWidth||img.width,ih=img.naturalHeight||img.height,e=ENC||[50,42,100],s=Math.max(bx[2]/iw,bx[3]/ih)*e[2]/100,dw=iw*s,dh=ih*s;
  var dx=bx[0]+bx[2]/2-dw*e[0]/100,dy=bx[1]+bx[3]/2-dh*e[1]/100;dx=Math.min(bx[0],Math.max(bx[0]+bx[2]-dw,dx));dy=Math.min(bx[1],Math.max(bx[1]+bx[3]-dh,dy));x.drawImage(img,dx,dy,dw,dh);x.restore()}
function textos(x,nom,nota,y,col,col2,fuente,placa){x.textAlign='center';if(placa!==false){x.save();x.shadowColor='rgba(0,0,0,.08)';x.shadowBlur=16;x.fillStyle=placa||'rgba(255,255,255,.82)';var pp=new Path2D();pp.roundRect(W*.24,y-68,W*.52,nota?146:100,46);x.fill(pp);x.restore()}var gv=fuente&&fuente.indexOf('Great')>=0,st=gv?'400 ':'italic 700 ',fs=gv?84:64,ff=fuente||'Fraunces,Georgia,serif';x.font=st+fs+'px '+ff;while(x.measureText(nom).width>W*(placa===false?.7:.47)&&fs>24){fs-=2;x.font=st+fs+'px '+ff}
  x.fillStyle=col;x.fillText(nom,W/2,y);if(nota){var nf=36;x.font='600 '+nf+'px Nunito,system-ui,sans-serif';while(x.measureText(nota).width>W*.48&&nf>14){nf--;x.font='600 '+nf+'px Nunito,system-ui,sans-serif'}x.fillStyle=col2;x.fillText(nota,W/2,y+nf+18)}}
/* ---------- diseños de bebé ---------- */
var D={};
D['bb-luna']={n:'Luna y nubes',g:'u',f:function(x,img,nom,nota,v){papel(x,'#fbf7ee','#f4ecdc',11);
  acuarela(x,140,140,260,'rgba(190,220,235,A)',.55);acuarela(x,W-120,H-120,300,'rgba(190,220,235,A)',.55);acuarela(x,W-80,120,200,'rgba(250,215,200,A)',.35);
  var X=200,Y=300,w=680,h=760,pc=new Path2D();pc.roundRect(X,Y,w,h,18);x.save();x.shadowColor='rgba(90,110,140,.25)';x.shadowBlur=24;x.fillStyle='#fff';x.fill(pc);x.restore();
  foto(x,img,pc,[X,Y,w,h]);x.strokeStyle='#a9cbe0';x.lineWidth=8;x.stroke(pc);x.save();x.setLineDash([14,10]);x.strokeStyle='#e9b8b0';x.lineWidth=3;var pi=new Path2D();pi.roundRect(X+18,Y+18,w-36,h-36,10);x.stroke(pi);x.restore();
  luna(x,170,170,135,'#f2cf7a');nube(x,420,150,1.6,'#fff',1);nube(x,900,150,1.4,'#fff',1);estrella(x,660,140,70,'#f5c95c',1,.1);
  [[70,420,16,'#a9cbe0'],[1010,380,18,'#f3b3bf'],[60,900,15,'#f5c95c'],[1020,800,14,'#a9cbe0'],[300,1110,12,'#f3b3bf'],[780,1120,16,'#f5c95c'],[1040,1000,12,'#f3b3bf'],[480,1135,10,'#a9cbe0']].forEach(function(e,i){estrella(x,e[0],e[1],e[2],e[3],0,i*.4)});
  rama(x,105,560,1.7,-.05,'#9cbf8e');rama(x,110,900,1.5,.05,'#9cbf8e');rama(x,975,620,1.7,.08,'#9cbf8e');rama(x,970,960,1.5,-.06,'#9cbf8e');aerostato(x,140,1130,1.5,'#f3c1c8','#bfdcef');
  nube(x,960,1220,2.0,'#d7e9f4',0);nube(x,540,1300,1.7,'#e5f0f7',0);estrella(x,870,1080,40,'#f3b3bf',1,-.2);textos(x,nom,nota,1185,'#6a8fb0','#7a6a5a')}};
D['bb-osita']={n:'Osita y globos (niña)',g:'a',f:function(x,img,nom,nota){osos(x,img,nom,nota,'#f7b8c8','#fde9ef','#e98aa6','#ffd6e2')}};
D['bb-osito']={n:'Osito y globos (niño)',g:'o',f:function(x,img,nom,nota){osos(x,img,nom,nota,'#a9cbe9','#e8f2fb','#6f9fcf','#d6e8f8')}};
function osos(x,img,nom,nota,c,fondo,fuerte,suave){papel(x,'#fffaf6',fondo,23);confeti(x,77,140,[c,fuerte,'#f5c95c'],function(X,Y){return X>130&&X<950&&Y>170&&Y<1110});
  var X=200,Y=270,w=680,h=780,pc=marcoOrnamental(X,Y,w,h,70);x.save();x.shadowColor='rgba(150,90,110,.2)';x.shadowBlur=26;x.fillStyle='#fff';x.fill(pc);x.restore();
  foto(x,img,pc,[X-30,Y-30,w+60,h+60]);x.strokeStyle=fuerte;x.lineWidth=9;x.stroke(pc);x.save();x.translate(W/2,(Y+h/2));x.scale(.95,.955);x.translate(-W/2,-(Y+h/2));x.setLineDash([12,9]);x.strokeStyle=c;x.lineWidth=3.5;x.stroke(pc);x.restore();
  mono(x,W/2,Y-6,1.9,c);oso(x,215,250,1.55,fuerte);globo(x,880,190,82,c,-30);globo(x,1000,300,70,suave==='#ffd6e2'?'#bfdcef':'#f7c2cf',-10);globo(x,775,120,62,'#f5d27a',10);
  elefante(x,150,1040,1.5,suave,fuerte);
  for(var i=0;i<9;i++)corazon(x,rn(i+5)*W,1250+rn(i+9)*80,1.6+rn(i)*.8,i%2?c:fuerte);carriola(x,945,1060,1.35,c,fuerte);textos(x,nom,nota,1200,fuerte,'#8a6f6a')}
function carriola(x,cx,cy,s,c,f){x.save();x.translate(cx,cy);x.scale(s,s);x.fillStyle=c;x.beginPath();x.moveTo(-70,0);x.arc(0,0,70,Math.PI,0);x.lineTo(-70,0);x.fill();
  x.fillStyle=f;x.beginPath();x.moveTo(0,0);x.arc(0,0,70,Math.PI*1.08,Math.PI*1.62);x.closePath();x.fill();
  x.fillStyle=c;x.beginPath();x.roundRect?x.roundRect(-76,0,152,36,18):x.rect(-76,0,152,36);x.fill();x.fillStyle='#fff';for(var i=-60;i<70;i+=16){x.beginPath();x.arc(i,36,7,0,Math.PI);x.fill()}
  x.strokeStyle='#8a6a4a';x.lineWidth=5;x.beginPath();x.moveTo(72,6);x.lineTo(96,-30);x.stroke();
  [-46,46].forEach(function(X){x.lineWidth=5;x.beginPath();x.arc(X,70,22,0,7);x.stroke();x.lineWidth=2;for(var a=0;a<6;a++){x.beginPath();x.moveTo(X,70);x.lineTo(X+Math.cos(a)*22,70+Math.sin(a)*22);x.stroke()}});corazon(x,0,18,1.2,'#fff');x.restore()}
D['bb-arcoiris']={n:'Arcoíris y solecitos',g:'u',f:function(x,img,nom,nota){papel(x,'#fffdf8','#fdf6ec',31);
  var X=190,Y=300,w=700,h=740;x.save();x.translate(W/2,Y+h/2);x.rotate(-.018);var pc=new Path2D();pc.rect(-w/2,-h/2,w,h);x.shadowColor='rgba(120,90,60,.22)';x.shadowBlur=22;x.fillStyle='#f3e6e6';x.fillRect(-w/2-22,-h/2-22,w+44,h+44);x.shadowColor='transparent';foto(x,img,pc,[-w/2,-h/2,w,h]);x.restore();
  x.fillStyle='rgba(247,207,90,.75)';x.save();x.translate(880,320);x.rotate(.6);x.fillRect(-70,-20,140,40);x.restore();x.save();x.translate(200,1020);x.rotate(.6);x.fillRect(-70,-20,140,40);x.restore();
  sol(x,190,300,62);sol(x,930,1110,58);arcoiris(x,270,200,170);arcoiris(x,820,180,120);arcoiris(x,170,1290,110);
  [[560,150,'#7fa7d9'],[960,1270,'#7fa7d9'],[1010,560,'#f29bb0'],[80,700,'#f29bb0'],[1000,820,'#7fa7d9']].forEach(function(h){corazon(x,h[0],h[1],3,h[2])});
  [[960,90,'#f29bb0'],[60,1000,'#f7cf5a'],[1010,800,'#9fd3c7'],[120,1280,'#9fd3c7'],[700,90,'#f7cf5a']].forEach(function(e,i){estrella(x,e[0],e[1],18,e[2],0,i)});textos(x,nom,nota,1195,'#e07a8f','#7a6a5a')}};
D['bb-jirafa']={n:'Jirafita en las nubes',g:'u',f:function(x,img,nom,nota){papel(x,'#ffffff','#f3f8fc',41);confeti(x,51,220,['#e9b36a','#8fb8d8','#d6c3a0'],function(X,Y){return X>150&&X<930&&Y>170&&Y<1100});
  var X=190,Y=230,w=700,h=800,pc=new Path2D();pc.rect(X,Y,w,h);x.fillStyle='#fff';x.fill(pc);foto(x,img,pc,[X,Y,w,h]);x.strokeStyle='#e2b266';x.lineWidth=5;x.strokeRect(X-14,Y-14,w+28,h+28);x.lineWidth=2;x.strokeRect(X-24,Y-24,w+48,h+48);
  nube(x,210,200,2.1,'#bcd9ee',0,'#9cc3df');nube(x,880,180,2.0,'#bcd9ee',0,'#9cc3df');nube(x,120,1120,2.2,'#cfe5f3',0);nube(x,880,1230,2.3,'#e3eff8',0);jirafa(x,905,960,1.95);nube(x,960,1300,1.8,'#fff',0);textos(x,nom,nota,1200,'#c98a3a','#6a7a8a')}};
D['bb-estrellas']={n:'Estrellas de acuarela',g:'u',f:function(x,img,nom,nota,v){var az=v==='a'?'rgba(244,170,190,A)':'rgba(110,160,215,A)';papel(x,'#f7fbff','#eef5fc',61);
  for(var i=0;i<26;i++){acuarela(x,rn(i+3)*W,rn(i+7)<.5?rn(i+2)*260:H-rn(i+4)*300,90+rn(i)*120,az,.28)}
  var X=210,Y=250,w=660,h=800,pc=new Path2D();pc.ellipse(W/2,Y+h/2,w/2,h/2,0,0,7);x.save();x.shadowColor='rgba(70,100,150,.25)';x.shadowBlur=26;x.fillStyle='#fff';x.fill(pc);x.restore();foto(x,img,pc,[X,Y,w,h]);x.strokeStyle='#fff';x.lineWidth=14;x.stroke(pc);
  var big=v==='a'?'#f2a9bd':'#7fb0e0';[[140,170,150,-.2],[950,190,160,.25],[90,760,110,.15],[1000,880,130,-.1],[200,1230,120,.3],[930,1260,110,-.3]].forEach(function(e){x.globalAlpha=.85;estrella(x,e[0],e[1],e[2],big,0,e[3]);x.globalAlpha=1});
  for(var j=0;j<22;j++){var sx=rn(j+40)*W,sy=rn(j+41)*H;if(sx>200&&sx<880&&sy>240&&sy<1060)continue;estrella(x,sx,sy,12+rn(j)*14,j%3?'#f2c65a':'#f4a8bb',0,j)}textos(x,nom,nota,1170,v==='a'?'#d0708e':'#4f86c0','#6a7a8a')}};

/* ---------- bodas ---------- */
function oro(x,x0,y0,x1,y1){var g=x.createLinearGradient(x0,y0,x1,y1);g.addColorStop(0,'#b8862e');g.addColorStop(.25,'#f6e08f');g.addColorStop(.5,'#c9973a');g.addColorStop(.75,'#f3d77e');g.addColorStop(1,'#a8762a');return g}
function hoja(x,cx,cy,l,rot,c1,c2){x.save();x.translate(cx,cy);x.rotate(rot);var g=x.createLinearGradient(0,0,l,0);g.addColorStop(0,c1);g.addColorStop(1,c2);x.fillStyle=g;x.beginPath();x.moveTo(0,0);x.bezierCurveTo(l*.3,-l*.28,l*.75,-l*.22,l,0);x.bezierCurveTo(l*.75,l*.22,l*.3,l*.28,0,0);x.fill();
  x.strokeStyle='rgba(255,255,255,.35)';x.lineWidth=l*.018;x.beginPath();x.moveTo(l*.05,0);x.lineTo(l*.92,0);x.stroke();for(var i=1;i<6;i++){var px=l*i/6.5;x.beginPath();x.moveTo(px,0);x.lineTo(px+l*.1,-l*.1);x.moveTo(px,0);x.lineTo(px+l*.1,l*.1);x.stroke()}x.restore()}
function helecho(x,cx,cy,l,rot,col){x.save();x.translate(cx,cy);x.rotate(rot);x.strokeStyle=col;x.lineWidth=l*.025;x.lineCap='round';x.beginPath();x.moveTo(0,0);x.quadraticCurveTo(l*.5,-l*.05,l,0);x.stroke();
  for(var i=1;i<12;i++){var t=i/12,px=l*t,py=-l*.05*4*t*(1-t),ll=l*.22*(1-t*.7);x.beginPath();x.moveTo(px,py);x.quadraticCurveTo(px+ll*.3,py-ll*.6,px+ll*.6,py-ll);x.moveTo(px,py);x.quadraticCurveTo(px+ll*.3,py+ll*.6,px+ll*.6,py+ll);x.stroke()}x.restore()}
function flor5(x,cx,cy,r,c1,c2,centro,rot){x.save();x.translate(cx,cy);x.rotate(rot||0);for(var i=0;i<5;i++){x.save();x.rotate(i*Math.PI*2/5);var g=x.createRadialGradient(0,-r*.2,r*.1,0,-r*.55,r*.7);g.addColorStop(0,c2);g.addColorStop(1,c1);x.fillStyle=g;x.beginPath();x.moveTo(0,0);x.bezierCurveTo(-r*.55,-r*.25,-r*.55,-r*.95,0,-r);x.bezierCurveTo(r*.55,-r*.95,r*.55,-r*.25,0,0);x.fill();
  x.strokeStyle='rgba(180,100,120,.25)';x.lineWidth=r*.02;x.beginPath();x.moveTo(0,-r*.15);x.lineTo(0,-r*.75);x.stroke();x.restore()}
  x.fillStyle=centro||'#7a3b3b';x.beginPath();x.arc(0,0,r*.17,0,7);x.fill();x.fillStyle='#f3c9a0';for(var k=0;k<9;k++){var a=k*.7;x.beginPath();x.arc(Math.cos(a)*r*.12,Math.sin(a)*r*.12,r*.03,0,7);x.fill()}x.restore()}
function rosa(x,cx,cy,r,c1,c2){x.save();x.translate(cx,cy);var g=x.createRadialGradient(0,0,r*.1,0,0,r);g.addColorStop(0,c2);g.addColorStop(1,c1);
  for(var cap=0;cap<4;cap++){var n=5+cap,rr=r*(1-cap*.2);for(var i=0;i<n;i++){x.save();x.rotate(i*Math.PI*2/n+cap*.5);x.fillStyle=g;x.globalAlpha=.92;x.beginPath();x.ellipse(0,-rr*.45,rr*.42,rr*.55,0,0,7);x.fill();x.strokeStyle='rgba(160,80,80,.18)';x.lineWidth=r*.02;x.stroke();x.restore()}}
  x.globalAlpha=1;x.strokeStyle='rgba(150,70,70,.35)';x.lineWidth=r*.035;x.beginPath();for(var t=0;t<14;t+=.2){var rr2=r*.03*t;x.lineTo(Math.cos(t)*rr2,Math.sin(t)*rr2)}x.stroke();x.restore()}
function ramito(x,cx,cy,s,rot,pal){x.save();x.translate(cx,cy);x.rotate(rot);x.scale(s,s);
  helecho(x,-10,0,230,-2.5,'#d6b673');helecho(x,10,0,210,-.55,'#d6b673');hoja(x,0,0,210,-1.95,'#3f5d3a','#6f8a55');hoja(x,0,0,200,-1.2,'#4a6a40','#7d9a5f');hoja(x,0,0,170,-2.9,'#5c7a4b','#8aa56a');hoja(x,0,0,150,-.2,'#5c7a4b','#8aa56a');
  for(var i=0;i<10;i++){var a=-2.9+i*.27;x.fillStyle='#8aa56a';x.beginPath();x.ellipse(Math.cos(a)*(150+i*6),Math.sin(a)*(150+i*6),7,12,a,0,7);x.fill()}
  flor5(x,-70,-90,74,pal[0],pal[1],null,.3);flor5(x,60,-60,92,pal[0],pal[1],null,-.2);flor5(x,-150,10,58,pal[0],pal[1],null,.8);
  for(var j=0;j<7;j++){x.fillStyle='#f19a4a';var px=-180+j*50,py=-150+((j*37)%60);estrellita(x,px,py,8)}x.restore()}
function estrellita(x,cx,cy,r){x.beginPath();for(var i=0;i<10;i++){var a=i*Math.PI/5-Math.PI/2,rr=i%2?r*.45:r;x.lineTo(cx+Math.cos(a)*rr,cy+Math.sin(a)*rr)}x.closePath();x.fill()}
function ramoRosas(x,cx,cy,s,rot){x.save();x.translate(cx,cy);x.rotate(rot);x.scale(s,s);
  [[-2.6,260],[-1.9,230],[-.9,250],[-.2,240],[.5,180],[-3.0,200]].forEach(function(h,i){hoja(x,0,0,h[1],h[0],i%2?'#8fa59a':'#b9c8c2','#dfe7e3')});
  hoja(x,20,10,180,-1.5,'#4f6f5a','#7d9784');rosa(x,-30,-20,110,'#f4b9a8','#fde3d8');rosa(x,90,40,80,'#ffffff','#f1ece8');flor5(x,-150,-60,60,'#f5a3b5','#fcd3dd','#e07a2a',.4);flor5(x,140,-110,46,'#f7b59a','#fde0cf','#e07a2a',-.3);x.restore()}
function floritura(x,cx,cy,s,fx,fy,col){x.save();x.translate(cx,cy);x.scale(s*fx,s*fy);x.strokeStyle=col;x.lineCap='round';
  function curl(p,w){x.lineWidth=w;x.beginPath();x.moveTo(p[0],p[1]);x.bezierCurveTo(p[2],p[3],p[4],p[5],p[6],p[7]);x.stroke()}
  curl([0,0,60,-10,160,-10,240,8],6);curl([240,8,270,14,280,-6,262,-14],5);curl([0,0,-10,60,-10,160,8,240],6);curl([8,240,14,270,-6,280,-14,262],5);
  curl([20,20,80,0,110,40,80,60],4);curl([80,60,60,74,46,56,58,46],3);curl([20,20,0,80,40,110,60,80],4);curl([60,80,74,60,56,46,46,58],3);
  curl([30,6,70,-30,130,-30,170,-12],3);curl([6,30,-30,70,-30,130,-12,170],3);x.lineWidth=3;x.beginPath();x.arc(0,0,10,0,7);x.stroke();x.fillStyle=col;x.beginPath();x.arc(130,24,5,0,7);x.arc(24,130,5,0,7);x.fill();x.restore()}
function eucal(x,cx,cy,s,rot){x.save();x.translate(cx,cy);x.rotate(rot);x.scale(s,s);x.strokeStyle='#7d8f7f';x.lineWidth=3;x.beginPath();x.moveTo(0,0);x.bezierCurveTo(80,-20,160,10,260,-10);x.stroke();
  for(var i=0;i<11;i++){var t=i/11,px=t*250,py=-6*Math.sin(t*3),rr=22-t*10;[-1,1].forEach(function(d){x.fillStyle=(i+(d>0))%2?'#9fb5a5':'#b8c9bc';x.beginPath();x.ellipse(px+6,py+d*(rr+4),rr,rr*.85,0,0,7);x.fill();x.strokeStyle='rgba(90,110,95,.35)';x.lineWidth=1.2;x.stroke()})}x.restore()}
function nombresBoda(x,nom,nota,y,col,col2,placa){textos(x,nom,nota,y,col,col2,'"Great Vibes","Fraunces",Georgia,serif',placa)}
D['bd-flores']={n:'Dorado con flores',b:1,f:function(x,img,nom,nota){papel(x,'#fffdfa','#fbf6ef',5);
  var X=200,Y=230,w=680,h=780,pc=new Path2D();pc.rect(X,Y,w,h);foto(x,img,pc,[X,Y,w,h]);
  x.strokeStyle=oro(x,0,0,W,H);x.lineWidth=12;x.strokeRect(X-40,Y-40,w+80,h+80);x.lineWidth=6;x.strokeRect(X-12,Y-12,w+24,h+24);
  ramito(x,900,250,1.75,0,['#f6c3c8','#fff1f1']);ramito(x,180,1010,1.75,Math.PI,['#f6c3c8','#fff1f1']);nombresBoda(x,nom,nota,1185,'#8a5a1f','#8a7a6a',false)}};
D['bd-acuarela']={n:'Rosas de acuarela',b:1,f:function(x,img,nom,nota){papel(x,'#ffffff','#fff6f4',7);for(var i=0;i<14;i++)acuarela(x,600+rn(i)*500,200+rn(i+3)*1000,160+rn(i+5)*160,'rgba(246,200,200,A)',.25);
  var X=210,Y=250,w=660,h=760,pc=new Path2D();pc.rect(X,Y,w,h);x.save();x.shadowColor='rgba(150,100,90,.2)';x.shadowBlur=20;x.fillStyle='#fff';x.fill(pc);x.restore();foto(x,img,pc,[X,Y,w,h]);
  x.strokeStyle=oro(x,0,0,W,H);x.lineWidth=4;x.strokeRect(X-34,Y-34,w+68,h+68);x.lineWidth=2;x.save();x.translate(W/2,Y+h/2);x.rotate(.06);x.strokeRect(-w/2-60,-h/2-50,w+120,h+100);x.restore();
  ramoRosas(x,200,250,1.55,0);ramoRosas(x,890,1010,1.55,Math.PI);nombresBoda(x,nom,nota,1185,'#a8763a','#8a7a6a',false)}};
D['bd-filigrana']={n:'Filigrana dorada',b:1,f:function(x,img,nom,nota){papel(x,'#ffffff','#fbf8f2',9);var col=oro(x,0,0,W,H);
  floritura(x,70,70,1.35,1,1,col);floritura(x,W-70,70,1.35,-1,1,col);floritura(x,70,H-70,1.35,1,-1,col);floritura(x,W-70,H-70,1.35,-1,-1,col);
  var X=230,Y=220,w=620,h=760,pc=new Path2D();pc.roundRect(X,Y,w,h,26);foto(x,img,pc,[X,Y,w,h]);x.strokeStyle=col;x.lineWidth=14;x.stroke(pc);
  x.fillStyle=col;x.font='italic 600 34px Fraunces,Georgia,serif';x.textAlign='center';x.fillText('— Nuestra boda —',W/2,1060);nombresBoda(x,nom,nota,1160,'#5a5a5a','#a8762a',false)}};
D['bd-eucalipto']={n:'Eucalipto',b:1,f:function(x,img,nom,nota){papel(x,'#f8f7f2','#eef1ea',13);
  var X=220,Y=260,w=640,h=760,pc=new Path2D();pc.moveTo(X,Y+h);pc.lineTo(X,Y+w/2);pc.arc(X+w/2,Y+w/2,w/2,Math.PI,0);pc.lineTo(X+w,Y+h);pc.closePath();x.save();x.shadowColor='rgba(60,80,60,.2)';x.shadowBlur=22;x.fillStyle='#fff';x.fill(pc);x.restore();foto(x,img,pc,[X,Y,w,h]);
  x.strokeStyle='#b89a5e';x.lineWidth=5;x.stroke(pc);
  eucal(x,X+w/2-10,Y-30,1.25,-2.6);eucal(x,X+w/2+10,Y-30,1.25,-.55);eucal(x,X-10,Y+h*.55,1.1,-1.75);eucal(x,X+w+10,Y+h*.55,1.1,-1.4);eucal(x,X+20,Y+h+10,1.0,-.3);eucal(x,X+w-20,Y+h+10,1.0,-2.85);
  rosa(x,X+w/2,Y-20,70,'#ffffff','#efe7df');rosa(x,X+w/2-95,Y+5,52,'#f3e1d6','#fff');rosa(x,X+w/2+95,Y+5,52,'#f3e1d6','#fff');flor5(x,X+30,Y+h+5,44,'#fff','#f6efe9','#c9a24a',.2);flor5(x,X+w-30,Y+h+5,44,'#fff','#f6efe9','#c9a24a',-.2);
  nombresBoda(x,nom,nota,1170,'#5d7461','#8a8a7a',false)}};
D['bd-noche']={n:'Noche dorada',b:1,f:function(x,img,nom,nota){var g=x.createLinearGradient(0,0,0,H);g.addColorStop(0,'#14203d');g.addColorStop(1,'#26365e');x.fillStyle=g;x.fillRect(0,0,W,H);
  for(var i=0;i<160;i++){x.fillStyle='rgba(255,236,180,'+(.25+rn(i)*.6)+')';x.beginPath();x.arc(rn(i+1)*W,rn(i+2)*H,rn(i+3)*2.4,0,7);x.fill()}
  var col=oro(x,0,0,W,H),X=220,Y=230,w=640,h=780,pc=new Path2D();pc.rect(X,Y,w,h);foto(x,img,pc,[X,Y,w,h]);x.strokeStyle=col;x.lineWidth=6;x.strokeRect(X-20,Y-20,w+40,h+40);
  [[X-20,Y-20],[X+w+20,Y-20],[X-20,Y+h+20],[X+w+20,Y+h+20]].forEach(function(p){x.save();x.translate(p[0],p[1]);x.rotate(Math.PI/4);x.fillStyle=col;x.fillRect(-14,-14,28,28);x.restore()});
  x.save();x.translate(W/2,130);x.strokeStyle=col;x.lineWidth=7;x.beginPath();x.arc(-30,0,40,0,7);x.stroke();x.beginPath();x.arc(30,0,40,0,7);x.stroke();x.fillStyle=col;x.beginPath();x.moveTo(30,-40);x.lineTo(42,-58);x.lineTo(30,-70);x.lineTo(18,-58);x.closePath();x.fill();x.restore();
  [[110,140,30],[970,180,24],[90,1000,22],[990,940,28],[160,1240,18],[930,1250,20],[520,1300,14]].forEach(function(e){x.fillStyle=col;estrellita(x,e[0],e[1],e[2])});
  x.strokeStyle=col;x.lineWidth=2;[[60,60],[W-60,60],[60,H-60],[W-60,H-60]].forEach(function(p,i){var fx=i%2?-1:1,fy=i>1?-1:1;x.beginPath();x.moveTo(p[0],p[1]+fy*160);x.lineTo(p[0],p[1]);x.lineTo(p[0]+fx*160,p[1]);x.stroke();x.beginPath();x.moveTo(p[0]+fx*14,p[1]+fy*110);x.lineTo(p[0]+fx*14,p[1]+fy*14);x.lineTo(p[0]+fx*110,p[1]+fy*14);x.stroke()});
  nombresBoda(x,nom,nota,1170,'#f3d98b','rgba(255,255,255,.8)',false)}};

/* ---------- XV años ---------- */
function tiara(x,cx,cy,s,col){x.save();x.translate(cx,cy);x.scale(s,s);var g=x.createLinearGradient(-120,-80,120,20);g.addColorStop(0,'#b8862e');g.addColorStop(.3,'#fbe7a1');g.addColorStop(.6,'#c9973a');g.addColorStop(1,'#f6dd8a');
  var p=new Path2D();p.moveTo(-120,10);p.quadraticCurveTo(0,40,120,10);p.lineTo(110,-6);p.lineTo(78,-40);p.lineTo(60,-12);p.lineTo(32,-62);p.lineTo(14,-20);p.lineTo(0,-86);p.lineTo(-14,-20);p.lineTo(-32,-62);p.lineTo(-60,-12);p.lineTo(-78,-40);p.lineTo(-110,-6);p.closePath();
  x.shadowColor='rgba(120,80,20,.35)';x.shadowBlur=12;x.fillStyle=g;x.fill(p);x.shadowColor='transparent';x.strokeStyle='#9a6a20';x.lineWidth=2;x.stroke(p);
  [[0,-58,12,col],[-32,-38,8,'#fff'],[32,-38,8,'#fff'],[-78,-22,6,col],[78,-22,6,col],[-55,4,7,'#bfe3ff'],[55,4,7,'#bfe3ff'],[0,10,9,col]].forEach(function(q){var gg=x.createRadialGradient(q[0]-q[2]*.3,q[1]-q[2]*.3,1,q[0],q[1],q[2]);gg.addColorStop(0,'#fff');gg.addColorStop(1,q[3]);x.fillStyle=gg;x.beginPath();x.arc(q[0],q[1],q[2],0,7);x.fill()});
  for(var i=-100;i<=100;i+=20){x.fillStyle='#fff';x.beginPath();x.arc(i,18-Math.abs(i)*.08,3.2,0,7);x.fill()}x.restore()}
function destello(x,cx,cy,r,col){x.save();x.translate(cx,cy);x.fillStyle=col;x.beginPath();x.moveTo(0,-r);x.quadraticCurveTo(r*.15,-r*.15,r,0);x.quadraticCurveTo(r*.15,r*.15,0,r);x.quadraticCurveTo(-r*.15,r*.15,-r,0);x.quadraticCurveTo(-r*.15,-r*.15,0,-r);x.fill();x.restore()}
function mariposa(x,cx,cy,s,rot,c1,c2){x.save();x.translate(cx,cy);x.rotate(rot);x.scale(s,s);[-1,1].forEach(function(d){var g=x.createLinearGradient(0,-40,d*60,30);g.addColorStop(0,c2);g.addColorStop(1,c1);x.fillStyle=g;x.globalAlpha=.92;
  x.beginPath();x.moveTo(0,0);x.bezierCurveTo(d*20,-50,d*70,-52,d*56,-10);x.bezierCurveTo(d*48,6,d*20,6,0,0);x.fill();x.beginPath();x.moveTo(0,2);x.bezierCurveTo(d*40,10,d*48,44,d*20,44);x.bezierCurveTo(d*8,40,d*2,20,0,2);x.fill();
  x.globalAlpha=1;x.fillStyle='rgba(255,255,255,.6)';x.beginPath();x.arc(d*36,-22,5,0,7);x.arc(d*24,26,3.5,0,7);x.fill()});
  x.fillStyle='#4a3550';x.beginPath();x.ellipse(0,6,3.5,20,0,0,7);x.fill();x.strokeStyle='#4a3550';x.lineWidth=1.6;x.beginPath();x.moveTo(0,-12);x.quadraticCurveTo(-6,-26,-12,-30);x.moveTo(0,-12);x.quadraticCurveTo(6,-26,12,-30);x.stroke();x.restore()}
function xvNombre(x,nom,nota,y,col,col2){textos(x,nom,nota,y,col,col2,'"Great Vibes","Fraunces",Georgia,serif',false)}
D['xv-princesa']={n:'Princesa',x:1,f:function(x,img,nom,nota){papel(x,'#fbf2fb','#f3e3f6',71);for(var i=0;i<10;i++)acuarela(x,rn(i+1)*W,rn(i+2)<.5?rn(i)*250:H-rn(i+3)*300,150+rn(i+4)*120,'rgba(214,170,230,A)',.3);
  var X=200,Y=290,w=680,h=760,pc=marcoOrnamental(X,Y,w,h,64);x.save();x.shadowColor='rgba(120,60,140,.25)';x.shadowBlur=26;x.fillStyle='#fff';x.fill(pc);x.restore();foto(x,img,pc,[X-30,Y-30,w+60,h+60]);
  x.strokeStyle=oro(x,0,0,W,H);x.lineWidth=12;x.stroke(pc);x.save();x.translate(W/2,Y+h/2);x.scale(.955,.96);x.translate(-W/2,-(Y+h/2));x.strokeStyle='#e7c4ef';x.lineWidth=3;x.setLineDash([12,8]);x.stroke(pc);x.restore();
  tiara(x,W/2,Y-20,1.5,'#e58fc0');rosa(x,X+10,Y+h-10,70,'#f3a7c6','#fde3ef');rosa(x,X+80,Y+h+25,46,'#d7a7e8','#f6e6fb');rosa(x,X+w-10,Y+h-10,70,'#f3a7c6','#fde3ef');rosa(x,X+w-80,Y+h+25,46,'#d7a7e8','#f6e6fb');
  for(var j=0;j<18;j++){var sx=rn(j+80)*W,sy=rn(j+81)*H;if(sx>170&&sx<910&&sy>220&&sy<1080)continue;destello(x,sx,sy,10+rn(j)*16,j%2?'#e9c46a':'#fff')}
  xvNombre(x,nom,nota,1200,'#9a4f9e','#8a6f8e')}};
D['xv-mariposas']={n:'Mariposas',x:1,f:function(x,img,nom,nota){papel(x,'#fdfbff','#f1ecfb',73);for(var i=0;i<14;i++)acuarela(x,rn(i+11)*W,rn(i+12)*H,120+rn(i+13)*140,i%2?'rgba(200,180,240,A)':'rgba(250,200,225,A)',.25);
  var X=210,Y=240,w=660,h=800,pc=new Path2D();pc.roundRect(X,Y,w,h,330);x.save();x.shadowColor='rgba(110,80,160,.22)';x.shadowBlur=24;x.fillStyle='#fff';x.fill(pc);x.restore();foto(x,img,pc,[X,Y,w,h]);x.strokeStyle='#fff';x.lineWidth=14;x.stroke(pc);x.strokeStyle='#c9a7e6';x.lineWidth=3;var p2=new Path2D();p2.roundRect(X-22,Y-22,w+44,h+44,350);x.stroke(p2);
  [[150,230,1.5,-.4,'#b48ce0','#f3c3e3'],[930,210,1.3,.5,'#f08fbf','#ffd8ec'],[90,620,1.1,.2,'#f2b4d3','#fff'],[995,700,1.2,-.3,'#9fb8f0','#e3ebff'],[170,1080,1.4,.3,'#c79bf0','#f7e6ff'],[920,1060,1.6,-.5,'#f08fbf','#ffe0ef'],[540,150,.9,.1,'#e9c46a','#fff3cc']].forEach(function(m){mariposa(x,m[0],m[1],m[2],m[3],m[4],m[5])});
  rama(x,70,980,1.4,.2,'#b9a3d8');rama(x,1010,950,1.4,-.2,'#b9a3d8');xvNombre(x,nom,nota,1200,'#8a5bb8','#8a7a9a')}};
D['xv-dorado']={n:'Glamour dorado',x:1,f:function(x,img,nom,nota){var g=x.createLinearGradient(0,0,W,H);g.addColorStop(0,'#3a0f2b');g.addColorStop(1,'#6b1d4a');x.fillStyle=g;x.fillRect(0,0,W,H);
  for(var i=0;i<120;i++){x.fillStyle='rgba(255,220,150,'+(.15+rn(i+90)*.5)+')';x.beginPath();x.arc(rn(i+91)*W,rn(i+92)*H,rn(i+93)*2.6,0,7);x.fill()}
  var col=oro(x,0,0,W,H),X=220,Y=300,w=640,h=740,pc=new Path2D();pc.rect(X,Y,w,h);foto(x,img,pc,[X,Y,w,h]);x.strokeStyle=col;x.lineWidth=10;x.strokeRect(X-18,Y-18,w+36,h+36);x.lineWidth=3;x.strokeRect(X-34,Y-34,w+68,h+68);
  x.save();x.fillStyle=col;x.font='700 150px Fraunces,Georgia,serif';x.textAlign='center';x.fillText('XV',W/2,220);x.restore();tiara(x,W/2,90,.75,'#f08fbf');
  [[110,170,26],[970,170,26],[90,1120,20],[990,1120,20],[150,640,14],[930,640,14]].forEach(function(e){destello(x,e[0],e[1],e[2],'#f6dd8a')});
  floritura(x,60,60,.8,1,1,col);floritura(x,W-60,60,.8,-1,1,col);floritura(x,60,H-60,.8,1,-1,col);floritura(x,W-60,H-60,.8,-1,-1,col);xvNombre(x,nom,nota,1190,'#f6dd8a','rgba(255,255,255,.85)')}};
D['xv-rosas']={n:'Rosas y tiara',x:1,f:function(x,img,nom,nota){papel(x,'#fff9fb','#fdeef3',79);for(var i=0;i<12;i++)acuarela(x,500+rn(i+30)*600,150+rn(i+31)*1000,150+rn(i+32)*150,'rgba(245,190,210,A)',.25);
  var X=210,Y=260,w=660,h=780,pc=new Path2D();pc.rect(X,Y,w,h);x.save();x.shadowColor='rgba(150,90,110,.2)';x.shadowBlur=20;x.fillStyle='#fff';x.fill(pc);x.restore();foto(x,img,pc,[X,Y,w,h]);
  x.strokeStyle=oro(x,0,0,W,H);x.lineWidth=5;x.strokeRect(X-30,Y-30,w+60,h+60);ramoRosas(x,210,260,1.5,0);ramoRosas(x,880,1040,1.5,Math.PI);tiara(x,W/2,Y-45,1.0,'#e58fc0');
  for(var j=0;j<12;j++){var sx=rn(j+50)*W,sy=rn(j+51)*H;if(sx>180&&sx<900&&sy>230&&sy<1070)continue;destello(x,sx,sy,10+rn(j)*12,'#e9c46a')}xvNombre(x,nom,nota,1195,'#b0527a','#8a6f7a')}};

function dibuja(k,img,nom,nota,v,enc){var kk=String(k).split(':');k=kk[0];v=v||kk[1];ENC=null;if(enc){var ep=String(enc).split(',').map(Number);if(ep.length===3&&ep.every(function(n){return n>=0}))ENC=ep}var c=document.createElement('canvas');c.width=W;c.height=H;var x=c.getContext('2d');(D[k]||D['bb-luna']).f(x,img,nom||'',nota||'',v||'o');return c}
return {D:D,dibuja:dibuja}})();
/* v41: ajustar la foto dentro del marco (mover con el dedo y acercar) */
function albAjusta(i){var r=estado,f=(r.album||[])[i];if(!f)return;var g=albG();var src=f.th.replace('&s=1','')+(g?'&g='+encodeURIComponent(g):'')+'&wv=2';
  var e=(f.enc?String(f.enc).split(',').map(Number):[50,42,100]);if(e.length!==3)e=[50,42,100];
  var o=document.createElement('div');o.className='pp-ov aj-ov';o.innerHTML='<div class="pp-caja aj-caja" role="dialog" aria-modal="true"><button class="pp-x" aria-label="Cerrar">×</button><h3>✂️ Ajusta la foto en el marco</h3><p class="pz-n">Arrastra la foto con el dedo para acomodarla y usa la barra para acercar. Así se verá en el álbum.</p><div class="aj-w"><canvas id="aj-c" width="432" height="540"></canvas><div class="aj-sp">Cargando…</div></div><label class="aj-z">🔍 Acercar <input type="range" id="aj-z" min="100" max="300" value="'+e[2]+'"></label><div class="acciones"><button class="btn btn-claro btn-sm" data-aj-cen>Centrar</button><button class="btn btn-pino" data-aj-ok>Guardar</button></div></div>';
  document.body.appendChild(o);var cv=o.querySelector('#aj-c'),cx=cv.getContext('2d'),im=null,pend=0;
  function pinta(){pend=0;if(!im)return;var m=marcoAlbum(im,mfDe(r),r,f.nota||'',e.join(','));cx.clearRect(0,0,cv.width,cv.height);cx.drawImage(m,0,0,cv.width,cv.height)}
  function pide(){if(!pend){pend=1;requestAnimationFrame(pinta)}}
  cargaImg(src).then(function(x){im=x;var sp=o.querySelector('.aj-sp');if(sp)sp.remove();bodaFuentes().then(pide)}).catch(function(){var sp=o.querySelector('.aj-sp');if(sp)sp.textContent='No se pudo cargar la foto.'});
  var ar=null;cv.addEventListener('pointerdown',function(ev){ar={x:ev.clientX,y:ev.clientY,e0:e.slice()};cv.setPointerCapture(ev.pointerId)});
  cv.addEventListener('pointermove',function(ev){if(!ar||!im)return;var k=100/(e[2]/100)/ (cv.getBoundingClientRect().width*.65);e[0]=Math.max(0,Math.min(100,Math.round(ar.e0[0]-(ev.clientX-ar.x)*k)));e[1]=Math.max(0,Math.min(100,Math.round(ar.e0[1]-(ev.clientY-ar.y)*k)));pide()});
  cv.addEventListener('pointerup',function(){ar=null});cv.addEventListener('pointercancel',function(){ar=null});
  o.querySelector('#aj-z').addEventListener('input',function(ev){e[2]=+ev.target.value;pide()});
  o.addEventListener('click',function(ev){if(ev.target===o||ev.target.closest('.pp-x')){o.remove();return}
    if(ev.target.closest('[data-aj-cen]')){e=[50,42,100];o.querySelector('#aj-z').value=100;pide();return}
    var b=ev.target.closest('[data-aj-ok]');if(b){b.disabled=true;var val=e.map(function(n){return String(Math.round(n))});val[2]=('00'+val[2]).slice(-3);api('perfil',{codigo:C.codigo,clave:clave,alb_eid:f.id,alb_enc:val.join(',')},true).then(function(x){if(x.ok){f.enc=val.join(',');toast('✂️ Foto ajustada');o.remove()}else{b.disabled=false;toast(x.error||'No se pudo')}})}})}
document.addEventListener('click',function(ev){var b=ev.target.closest('[data-alb-aj]');if(b&&estado){ev.preventDefault();albAjusta(+b.getAttribute('data-alb-aj'))}});
/* v36: retos para los invitados de la boda */
var RETOS=['','Tómate una selfie con los novios 📸','Brinda con alguien que no conocías 🥂','Baila una canción completa 💃','Foto con la persona más elegante de tu mesa 👔','Pídele a un abuelito su mejor consejo de matrimonio 👴','Foto del detalle más bonito de la decoración 🌸','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Cuéntales cómo conociste a los novios 💌','Foto de tus zapatos en la pista 👠','Haz reír a alguien de la familia de los novios 😂','Foto del primer baile de los novios 💞'];
var RETO=0;function retoOn(r){return r&&!!fiesDe(r)&&(estiloDe(r)||{}).rt!=='0'}function retosDe(r){var f=fiesDe(r);return f?f.retos:RETOS}
function retoPinta(){var w=$('#r-reto');if(!w)return;if(!retoOn(estado)){w.innerHTML='';RETO=0;return}if(!RETO)RETO=1+Math.floor(Math.random()*12);
  w.innerHTML='<div class="reto-c"><span>🎯 '+esc((fiesDe(estado)||FIES.boda).reto)+'</span><b>'+esc(retosDe(estado)[RETO])+'</b><small>Cúmplelo y deja la foto o el video aquí abajo. Es opcional 😉</small><button type="button" class="rep" data-reto-otro>🔄 Otro reto</button></div>'}
document.addEventListener('click',function(e){if(e.target.closest('[data-reto-otro]')){var v=RETO;while(v===RETO)v=1+Math.floor(Math.random()*12);RETO=v;retoPinta()}
  var rt=e.target.closest('[data-reto-tg]');if(rt){guardaEstilo({rt:(estiloDe(estado)||{}).rt==='0'?'1':'0'})}});
function retoPanelHTML(r){if(!r.dueno||!fiesDe(r))return '';var on=(estiloDe(r)||{}).rt!=='0';
  return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel"><h3>🎯 Retos para sus invitados</h3><p style="margin:0 0 8px">Al dejar su mensaje, a cada invitado le toca un reto divertido (selfie con los novios, brindar con alguien nuevo, bailar una canción…) para que les dejen más fotos y videos de la fiesta. En cada mensaje verán qué reto le tocó.</p><button class="btn '+(on?'btn-claro':'btn-pino')+' btn-sm" data-reto-tg>'+(on?'Apagar los retos':'Prender los retos')+'</button> <small style="color:var(--gris)">'+(on?'✅ Prendidos':'Apagados')+'</small></div></div></section>'}
/* v35: mensajes en video. Se achica en el celular (720p, ~1.5 Mbps) antes de subir; tope de segundos según paquete */
function comprimeVideo(file,maxS,prog){return new Promise(function(ok,mal){var v=document.createElement('video'),u=URL.createObjectURL(file),dur0=0,hecho=false;v.playsInline=true;v.setAttribute('playsinline','');v.preload='auto';v.src=u;
  function orig(){if(hecho)return;hecho=true;try{URL.revokeObjectURL(u)}catch(_){}if(dur0&&dur0>maxS+1)return mal('Tu video dura '+Math.round(dur0)+' s y el máximo es '+maxS+' s. Recórtalo en tu galería y vuelve a elegirlo.');if(file.size>60e6)return mal('Tu video es muy pesado. Graba uno más corto (máximo '+maxS+' s).');ok({blob:file,seg:Math.round(dur0||0)})}
  v.onerror=function(){if(!hecho){hecho=true;mal('No pudimos leer ese video. Prueba con otro.')}};
  v.onloadedmetadata=function(){dur0=isFinite(v.duration)?v.duration:0;var dur=Math.min(dur0||maxS,maxS),W=v.videoWidth||640,H=v.videoHeight||360;
    if(!window.MediaRecorder||!HTMLCanvasElement.prototype.captureStream)return orig();
    var r=Math.min(1,720/Math.max(W,H)),cv=document.createElement('canvas');cv.width=Math.max(2,Math.round(W*r/2)*2);cv.height=Math.max(2,Math.round(H*r/2)*2);var cx=cv.getContext('2d'),st=cv.captureStream(30),ac=null;
    try{var AC=window.AudioContext||window.webkitAudioContext;ac=new AC();var so=ac.createMediaElementSource(v),de=ac.createMediaStreamDestination();so.connect(de);de.stream.getAudioTracks().forEach(function(t){st.addTrack(t)})}catch(_){}
    var tipos=['video/mp4;codecs=avc1.42E01E,mp4a.40.2','video/mp4','video/webm;codecs=vp9,opus','video/webm;codecs=vp8,opus','video/webm'],mt='';for(var i=0;i<tipos.length;i++){try{if(MediaRecorder.isTypeSupported(tipos[i])){mt=tipos[i];break}}catch(_){}}
    var rec;try{rec=new MediaRecorder(st,mt?{mimeType:mt,videoBitsPerSecond:1500000,audioBitsPerSecond:96000}:{videoBitsPerSecond:1500000})}catch(_){return orig()}
    var ch=[],fin=false;rec.ondataavailable=function(e){if(e.data&&e.data.size)ch.push(e.data)};
    rec.onstop=function(){try{ac&&ac.close()}catch(_){}var b=new Blob(ch,{type:((mt||rec.mimeType||'video/webm').split(';')[0])});if(b.size<2000)return orig();hecho=true;try{URL.revokeObjectURL(u)}catch(_){}ok({blob:b,cortado:dur0>maxS+.5,seg:Math.round(dur)})};
    function dib(){if(fin)return;try{cx.drawImage(v,0,0,cv.width,cv.height)}catch(_){}if(prog)prog(Math.min(dur,v.currentTime),dur);if(v.currentTime>=dur-.05||v.ended){fin=true;try{v.pause()}catch(_){}setTimeout(function(){try{rec.stop()}catch(_){orig()}},120);return}requestAnimationFrame(dib)}
    v.onended=function(){if(!fin){fin=true;try{rec.stop()}catch(_){}}};
    var pl=v.play();(pl&&pl.then?pl:Promise.resolve()).then(function(){try{if(ac&&ac.state==='suspended')ac.resume()}catch(_){}rec.start(500);dib()}).catch(function(){orig()})}})}
document.addEventListener('change',function(e){if(!e.target||e.target.id!=='r-vid')return;var f=e.target.files&&e.target.files[0],p=$('#r-vid-prev'),bt=$('#r-enviar'),mx=(estado&&estado.vseg)||15;ADJ.video=null;if(!f)return;
  if(bt)bt.disabled=true;p.innerHTML='<small>🎬 Preparando tu video…</small>';
  comprimeVideo(f,mx,function(a,b){p.innerHTML='<small>🎬 Preparando tu video… '+Math.round(a)+' de '+Math.round(b)+' s</small>'}).then(function(x){ADJ.video=x.blob;var uu=URL.createObjectURL(x.blob);p.innerHTML='<video src="'+uu+'" controls playsinline controlsList="nodownload" disablePictureInPicture style="width:100%;max-height:240px;border-radius:12px;background:#000"></video><small style="display:block;color:var(--gris)">✅ Listo'+(x.cortado?': lo dejamos en los primeros '+mx+' segundos':'')+'. <button type="button" class="rep" data-vid-quitar>Quitar video</button></small>'}).catch(function(m){p.innerHTML='<small style="color:#b3261e">'+esc(typeof m==='string'?m:'No pudimos preparar ese video.')+'</small>';e.target.value=''}).then(function(){if(bt)bt.disabled=false})});
document.addEventListener('click',function(e){if(e.target.closest('[data-vid-quitar]')){ADJ.video=null;var p=$('#r-vid-prev');if(p)p.innerHTML='';var iv=$('#r-vid');if(iv)iv.value=''}});
function vidPanelHTML(r){if(!r.dueno||!r.vtope)return '';var n=r.vusados||0;return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel"><h3>🎬 Mensajes en video</h3><p style="margin:0 0 6px">Sus invitados pueden dejarles un video de hasta <b>'+r.vseg+' segundos</b> junto con su mensaje. Se ven cuando se abra el árbol.</p><p style="margin:0"><b>'+n+'</b> de <b>'+r.vtope+'</b> videos usados.</p><div style="height:8px;background:#eee;border-radius:6px;margin:8px 0;overflow:hidden"><i style="display:block;height:100%;width:'+Math.min(100,Math.round(n*100/r.vtope))+'%;background:var(--oro,#d4a017)"></i></div><small style="color:var(--gris)">'+(r.vtope<100?'Con el paquete '+(r.vtope<50?'Medio suben a 50 y con Premium a 100 videos de 30 s.':'Premium suben a 100 videos de 30 s.')+' ':'')+'¿Necesitan más? <a href="https://ultraofertas.mx/contacto/" target="_blank" rel="noopener">Contáctanos</a> para un paquete personalizado.</small></div></div></section>'}
/* medios secretos de los mensajes: solo el dueño, ya abierto */
function cargaMedios(root){Array.prototype.forEach.call((root||document).querySelectorAll('[data-mm]'),function(el){if(el.getAttribute('data-ok'))return;el.setAttribute('data-ok','1');var id=el.getAttribute('data-mm'),tipo=el.getAttribute('data-tipo');
  var f=new URLSearchParams({action:'uoarbol',op:'mediam',codigo:C.codigo,clave:clave,m:id});if(accDe())f.set('acc',accDe());fetch(C.ajax,{method:'POST',body:f}).then(function(r){if(!r.ok)throw 0;return r.blob()}).then(function(b){var u=URL.createObjectURL(b);el.innerHTML=tipo==='d'?'<video src="'+u+'" controls playsinline controlsList="nodownload noplaybackrate" disablePictureInPicture oncontextmenu="return false" style="width:100%;max-height:420px;border-radius:12px;margin-top:8px;background:#000"></video>':tipo==='f'?'<img src="'+u+'" alt="Foto del mensaje" style="max-width:100%;border-radius:12px;margin-top:8px">':'<audio controls controlsList="nodownload noplaybackrate" oncontextmenu="return false" src="'+u+'" style="width:100%;margin-top:8px"></audio>'}).catch(function(){el.innerHTML=''})})}
function mediosMsjHTML(g){return (g.rt&&retosDe(estado)[g.rt]?'<div class="reto-m">🎯 Su reto: '+esc(retosDe(estado)[g.rt])+'</div>':'')+(g.md?'<div data-mm="'+g.md+'" data-tipo="d"><small>🎬 Cargando video…</small></div>':'')+(g.mf?'<div data-mm="'+g.mf+'" data-tipo="f"></div>':'')+(g.mv?'<div data-mm="'+g.mv+'" data-tipo="v"></div>':'')}
/* bienvenida pública con foto y voz del dueño */
function bienvenidaHTML(r){var m=r.medios||{},t=r.bienvenida||'';if(!t&&!m.voz)return '';
  return '<div class="bienv">'+(t?'<p>💬 «'+esc(t)+'»</p>':'')+'<div class="bv-acc">'+(m.voz?'<button class="btn btn-claro btn-sm" data-voz-dueno>▶ Escuchar su voz</button>':'')+(r.dueno?((r.bien_rep===1||m.foto_rep||m.voz_rep)?'<small>🚩 Alguien lo reportó: está oculto mientras lo revisamos.</small>':''):'<button class="rep" data-reportar>⚑ Reportar</button>')+'</div></div>'}
var VOZD=null;
function pzT(n,t,d){return '<div class="pz-h"><span class="pz-k">'+n+'</span><div><b>'+t+'</b>'+(d?'<p class="pz-n">'+d+'</p>':'')+'</div></div>'}
function personalizaHTML(r){var e=estiloDe(r),m=r.medios||{},ab=String(r.abre||''),fe=ab.slice(0,10),ho=ab.slice(11,16),fz=fiesDe(r),n=0;
  return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel"><h3>✨ Personaliza tu árbol</h3><p class="pz-n" style="margin-top:-4px">Todo es opcional. Ve en orden y guarda cada parte.</p>'+
  '<div class="pz pz-1col">'+
  '<div>'+pzT(++n,'💬 Mensaje de bienvenida','Lo ven todos los que entran a tu árbol. También puedes grabarlo con tu voz.')+'<textarea id="p-bien" maxlength="200" rows="2" placeholder="Ej. ¡Gracias por pasar! Déjame un mensajito bonito 💛">'+esc(r.bienvenida||'')+'</textarea><div class="pz-voz">'+(m.voz?'<audio controls src="'+esc(m.voz)+'" style="height:36px;max-width:200px"></audio><button class="btn btn-claro btn-sm" data-pz="quitar_voz">Quitar voz</button>':'<span id="p-voz"></span>')+'</div><button class="btn btn-pino btn-sm" data-pz="bien">Guardar bienvenida</button></div>'+
  '<div>'+pzT(++n,'📷 Tu foto principal','Aparece en tu árbol. La revisamos automáticamente.')+'<div class="pz-foto">'+(m.foto?'<img src="'+esc(m.foto)+'" class="av-p">':'<span class="av-v">👤</span>')+'<label class="btn btn-claro btn-sm">📷 '+(m.foto?'Cambiar':'Subir foto')+'<input type="file" accept="image/*" id="p-foto" hidden></label>'+(m.foto?'<button class="btn btn-claro btn-sm" data-pz="quitar_foto">Quitar</button>':'')+'</div></div>'+
  albEditorHTML(r,n)+
  '<div>'+pzT((n+=2)+1,'🌄 Fondo y efecto','El fondo de tu página y el efecto que cae (nieve, confeti, pétalos…).')+'<div class="temas">'+Object.keys(FONDO_N).map(function(k){return '<button class="chip'+((e.f||'')===k?' activo':'')+'" data-fondo-a="'+k+'"><i style="background:'+(FONDOS[k]||'linear-gradient(135deg,#ccc,#888)')+'"></i>'+FONDO_N[k]+'</button>'}).join('')+'</div>'+
  '<b style="display:block;margin-top:10px">Efecto</b><div class="temas">'+Object.keys(PARTS).map(function(k){return '<button class="chip'+((e.p||'')===k?' activo':'')+'" data-efecto="'+k+'">'+PARTS[k]+'</button>'}).join('')+'</div></div>'+
  (r.abierto?'':'<div>'+pzT((++n)+1,'📅 Fecha y hora de apertura','Cuándo se podrán leer los mensajes. Cámbiala cuando quieras antes de que se abra.')+'<div class="fila"><input type="date" id="p-fecha" value="'+esc(fe)+'"><input type="time" id="p-hora" value="'+esc(ho||'00:00')+'"><button class="btn btn-pino btn-sm" data-pz="fecha">Guardar</button></div></div>')+
  (fz?'<div>'+pzT((++n)+1,fz.datos,'Opcionales. Salen en tu árbol, en la tarjeta con el QR y en la portada del libro de recuerdos.')+'<div class="bd-g">'+camposDe(r.ocasion).map(function(k){return '<label class="campo"><span>'+k[1]+'</span><input id="pb-'+k[0]+'" maxlength="'+k[3]+'" placeholder="'+k[2]+'" value="'+esc((r.boda||{})[k[0]]||'')+'"></label>'}).join('')+'</div><button class="btn btn-pino btn-sm" data-pz="boda">Guardar datos</button></div>':'')+
  '</div></div></div></section>'}
/* ---- v28: invitaciones digitales con confirmación de asistencia (bodas) ---- */
var INV=(location.hash.match(/inv=([a-z0-9]{12})/)||[])[1]||'';
var INV_T={persona:'Persona',pareja:'Pareja',familia:'Familia'};
/* v56: qué dice la invitación de cada evento */
var INVX={
  boda:{k:'Nos casamos',s:'anillos',m:'Con mucha alegría queremos que seas parte del día más especial de nuestras vidas.'},
  xv:{k:'Mis XV años',s:'👑',m:'Quiero que seas parte de esta noche tan especial para mí.'},
  bshower:{k:'Baby shower',s:'🍼',m:'Acompáñanos a celebrar la llegada de nuestro bebé.'},
  bautizo:{k:'Mi bautizo',s:'🕊️',m:'Queremos compartir contigo este día tan importante para nuestra familia.'},
  comunion:{k:'Mi primera comunión',s:'⛪',m:'Me dará mucha alegría que me acompañes en este día.'},
  revela:{k:'¿Niño o niña?',s:'🎈',m:'¡Ven a descubrirlo con nosotros! ¿Tú qué crees que será?'},
  aniversario:{k:'Nuestro aniversario',s:'anillos',m:'Celebra con nosotros todos estos años juntos.'},
  cumple:{k:'¡Es mi cumpleaños!',s:'🎂',m:'Va a haber pastel, risas y buena compañía. ¡Solo faltas tú!',q:'a su cumpleaños',de:'al cumpleaños de '},
  grad:{k:'¡Me gradúo!',s:'🎓',m:'Lo logré, y quiero celebrarlo contigo.',q:'a su graduación',de:'a la graduación de '},
  navidad:{k:'Cena de Navidad',s:'🎄',m:'Ven a cenar, a brindar y a pasar la Nochebuena con nosotros.',q:'a cenar en Navidad',de:'a la cena de Navidad con '},
  anionuevo:{k:'Fiesta de Año Nuevo',s:'🎆',m:'Despidamos el año juntos y recibamos el que viene con las doce uvas.',q:'a recibir el Año Nuevo',de:'a la fiesta de Año Nuevo con '},
  reyes:{k:'Rosca de Reyes',s:'👑',m:'Ven a partir la rosca. A ver a quién le toca el muñequito.',q:'a partir la rosca de Reyes',de:'a partir la rosca con '},
  amor:{k:'Amor y Amistad',s:'💌',m:'Un rato bonito con la gente que queremos. No puedes faltar.',q:'a celebrar el Amor y la Amistad',de:'a celebrar el Amor y la Amistad con '},
  nino:{k:'Día del Niño',s:'🪁',m:'Juegos, dulces y muchas risas. ¡Te esperamos!',q:'a celebrar el Día del Niño',de:'al Día del Niño con '},
  mama:{k:'Para mamá',s:'💐',m:'Vamos a consentir a mamá como se merece. ¡Acompáñanos!',q:'a festejar a mamá',de:'al festejo de mamá con '},
  papa:{k:'Para papá',s:'👔',m:'Vamos a festejar a papá como se merece. ¡Acompáñanos!',q:'a festejar a papá',de:'al festejo de papá con '},
  fecha:{k:'Estás invitado',s:'🎉',m:'Queremos pasar este día contigo. ¡No faltes!',q:'a su celebración',de:'a la celebración de '}};
function invX(oc){var v=INVX[oc]||INVX.fecha,f=FIES[oc];return {k:v.k,s:v.s,m:v.m,inv:f?f.inv:function(n){return n+' te invita '+v.q},tit:f?f.tit:function(n){return 'Invitación '+v.de+n},ya:f?f.ya:'La fiesta ya fue. ¡Gracias por acompañarnos!',quien:f?f.quien:''}}
function invNom(oc,nombre,b){b=b||{};if(FIES[oc]&&!SOLO[oc])return b.n1&&b.n2?b.n1+' & '+b.n2:(b.n1||String(nombre||'').replace(/\s+y\s+/i,' & '));return b.n1||nombre||''}
var INV_D={clasica:'Clásica dorada',jardin:'Jardín',noche:'Noche estrellada',papel:'Papel picado',moderna:'Moderna',acuarela:'Acuarela',globos:'Globos',invierno:'Invierno'};
var INV_R={boda:'clasica jardin acuarela noche moderna',xv:'acuarela noche clasica jardin',bshower:'acuarela globos jardin papel',revela:'globos acuarela papel',bautizo:'jardin clasica acuarela',comunion:'clasica jardin acuarela',aniversario:'clasica noche jardin moderna',cumple:'globos papel moderna noche',nino:'globos papel acuarela',grad:'moderna noche papel clasica',navidad:'invierno clasica noche papel',anionuevo:'noche invierno moderna globos',reyes:'noche papel invierno',amor:'acuarela jardin papel',mama:'jardin acuarela papel clasica',papa:'moderna clasica noche',fecha:'papel globos moderna'};
function invDis(oc){var a=(INV_R[oc]||INV_R.fecha).split(' ');return a.concat(Object.keys(INV_D).filter(function(k){return a.indexOf(k)<0}))}
var GEN_F=[['rec','¿Dónde es?','Ej. Casa de la abuela Rosa',90],['ciu','Ciudad','Ej. Cozumel, Quintana Roo',60],['hor','Hora','Ej. 8:00 pm',30],['ves','Vestimenta o qué llevar (opcional)','Ej. Algo dorado, y un postre',40],['map','Enlace de Google Maps (opcional)','https://maps.app.goo.gl/…',300],['msj','Tu mensaje (opcional)','Ej. ¡No faltes, va a estar buenísimo!',200]];
function invCampos(oc){return (oc==='cumple'?[['n1','¿Quién cumple años?','Ej. Mateo',40],['cer','¿Cuántos cumple? (opcional)','Ej. 5 años',90]]:oc==='grad'?[['n1','¿Quién se gradúa?','Ej. Valeria',40],['cer','Escuela o carrera (opcional)','Ej. Enfermería, UADY',90]]:[['n1','¿Quién invita?','Ej. Familia Pérez',40]]).concat(GEN_F)}
/* adornos propios, dibujados aquí */
function invAdorno(d){var g='',i,x,y;function S(v,c){return '<svg class="ic-ad" viewBox="'+v+'" preserveAspectRatio="xMidYMin meet" aria-hidden="true">'+c+'</svg>'}
  if(d==='clasica')return '<i class="ic-m1"></i><i class="ic-m2"></i>';
  if(d==='jardin'){function rama(){var o='<path d="M8 6C40 34 78 44 128 40" fill="none" stroke="#7c9a72" stroke-width="2.500"/>';[[26,20,40],[44,31,75],[64,38,20],[84,42,70],[104,42,25],[120,41,60]].forEach(function(p,n){o+='<ellipse cx="'+p[0]+'" cy="'+p[1]+'" rx="13" ry="5.500" fill="'+(n%2?'#9db78f':'#6f9067')+'" transform="rotate('+p[2]+' '+p[0]+' '+p[1]+') translate(12 0)"/>'});[[18,18,9,'#e9a6a0'],[52,24,7,'#f3cfa2'],[92,52,8,'#e9a6a0']].forEach(function(p){for(var a=0;a<5;a++)o+='<circle cx="'+(p[0]+Math.cos(a*1.257)*p[2]*.75)+'" cy="'+(p[1]+Math.sin(a*1.257)*p[2]*.75)+'" r="'+p[2]*.62+'" fill="'+p[3]+'"/>';o+='<circle cx="'+p[0]+'" cy="'+p[1]+'" r="'+p[2]*.42+'" fill="#c98b3c"/>'});return o}
    return '<svg class="ic-e1" viewBox="0 0 150 90" aria-hidden="true">'+rama()+'</svg><svg class="ic-e2" viewBox="0 0 150 90" aria-hidden="true">'+rama()+'</svg>'}
  if(d==='noche'){for(i=0;i<46;i++){x=(i*83.7)%440;y=(i*47.3)%250;g+='<circle cx="'+x+'" cy="'+y+'" r="'+(.7+i%4*.5)+'" fill="#ffe9b0" opacity="'+(.35+i%5*.13)+'"/>'}g+='<path d="M384 34a30 30 0 1 0 18 52 24 24 0 1 1-18-52z" fill="#f3d58a"/>';[[60,50],[110,96],[330,120]].forEach(function(p){g+='<path d="M'+p[0]+' '+(p[1]-9)+'l2 7 7 2-7 2-2 7-2-7-7-2 7-2z" fill="#fff3cf"/>'});return S('0 0 440 250',g)}
  if(d==='papel'){var c=['#e0457b','#f2a71b','#12908e','#7a4bb5','#e8622c'];g='<path d="M0 8q220 20 440 0" fill="none" stroke="#7a5a48" stroke-width="2"/>';for(i=0;i<7;i++){x=8+i*61;y=10+Math.sin((i+.5)/7*Math.PI)*8;g+='<path d="M'+x+' '+y+'h56v44l-7 9-7-9-7 9-7-9-7 9-7-9-7 9-7-9z" fill="'+c[i%5]+'"/><g fill="#fff6e6"><circle cx="'+(x+28)+'" cy="'+(y+22)+'" r="7"/><circle cx="'+(x+11)+'" cy="'+(y+13)+'" r="3"/><circle cx="'+(x+45)+'" cy="'+(y+13)+'" r="3"/><circle cx="'+(x+11)+'" cy="'+(y+32)+'" r="3"/><circle cx="'+(x+45)+'" cy="'+(y+32)+'" r="3"/></g><circle cx="'+(x+28)+'" cy="'+(y+22)+'" r="3" fill="'+c[i%5]+'"/>'}return S('0 0 440 90',g)}
  if(d==='globos'){[[46,58,26,'#ff6b57'],[92,36,22,'#ffc53d'],[20,112,20,'#3dbdb0'],[394,54,26,'#5b7cfa'],[348,34,21,'#ff8fb1'],[420,112,20,'#ffc53d']].forEach(function(p){g+='<path d="M'+p[0]+' '+(p[1]+p[2]*1.18)+'q-8 40 2 84" fill="none" stroke="#b9a98f" stroke-width="1.500"/><ellipse cx="'+p[0]+'" cy="'+p[1]+'" rx="'+p[2]+'" ry="'+p[2]*1.18+'" fill="'+p[3]+'"/><ellipse cx="'+(p[0]-p[2]*.35)+'" cy="'+(p[1]-p[2]*.45)+'" rx="'+p[2]*.2+'" ry="'+p[2]*.32+'" fill="#fff" opacity=".55"/><path d="M'+(p[0]-5)+' '+(p[1]+p[2]*1.18+6)+'h10l-5-8z" fill="'+p[3]+'"/>'});for(i=0;i<30;i++)g+='<rect x="'+(130+(i*57)%180)+'" y="'+((i*31)%110)+'" width="7" height="4" rx="1" fill="'+['#ff6b57','#ffc53d','#3dbdb0','#5b7cfa','#ff8fb1'][i%5]+'" transform="rotate('+i*37+' '+(133+(i*57)%180)+' '+((i*31)%110+2)+')"/>';return S('0 0 440 220',g)}
  if(d==='invierno'){for(i=0;i<40;i++)g+='<circle cx="'+(i*71)%440+'" cy="'+(60+(i*53)%190)+'" r="'+(1+i%3)+'" fill="#fff" opacity="'+(.3+i%4*.14)+'"/>';for(i=0;i<23;i++){x=i*20;y=14+Math.sin(i*.9)*6;for(var a=-3;a<4;a++)g+='<path d="M'+x+' '+(y-14)+'l'+a*7+' '+(34-Math.abs(a)*3)+'" stroke="'+(i%2?'#2f8a5b':'#1f6b45')+'" stroke-width="3" stroke-linecap="round"/>'}[[40,48,'#d8433c'],[118,56,'#e8b64c'],[210,50,'#d8433c'],[300,58,'#f3ead9'],[392,50,'#e8b64c']].forEach(function(p){g+='<path d="M'+p[0]+' 20V'+(p[1]-10)+'" stroke="#e8b64c"/><circle cx="'+p[0]+'" cy="'+p[1]+'" r="12" fill="'+p[2]+'"/><circle cx="'+(p[0]-4)+'" cy="'+(p[1]-4)+'" r="3" fill="#fff" opacity=".6"/>'});return S('0 0 440 250',g)}
  return ''}
/* la tarjeta: igual para el invitado, la vista previa y las miniaturas */
function invCarta(x,extra){var b=x.boda||{},oc=x.ocasion,V=invX(oc),nom=invNom(oc,x.nombre,b),v=x.inv||{nombre:'Familia Pérez',cupo:4},d=INV_D[b.dis]?b.dis:invDis(oc)[0],cuando=x.fecha_larga;
  var ce={bshower:'👶',revela:'👶',aniversario:'💞',cumple:'🎂',grad:'🎓'}[oc]||'⛪',ve=oc==='bshower'?'🍼 ':oc==='revela'?'👕 ':FIES[oc]||oc==='cumple'||oc==='grad'?'👗 Vestimenta: ':'✨ ';
  return '<div class="ic ic-'+d+'">'+invAdorno(d)+'<div class="ic-c"><div class="ic-k">'+esc(V.k)+'</div><div class="ic-s">'+(V.s==='anillos'?'<svg width="86" height="52" viewBox="0 0 86 52" aria-hidden="true"><circle cx="30" cy="26" r="20" fill="none" stroke="currentColor" stroke-width="4"/><circle cx="56" cy="26" r="20" fill="none" stroke="currentColor" stroke-width="4"/></svg>':V.s)+'</div>'+
    '<h1>'+esc(nom)+'</h1><p class="ic-t">'+esc(b.msj||V.m)+'</p><div class="ic-p">Esta invitación es para<br><b>'+esc(v.nombre)+'</b><small>'+v.cupo+(v.cupo==1?' lugar reservado':' lugares reservados')+'</small></div>'+
    '<div class="ic-d"><div>📅 <b>'+esc(cuando)+'</b></div>'+(b.hor?'<div>🕗 <b>'+esc(b.hor)+'</b></div>':'')+(b.cer?'<div>'+ce+' '+esc(b.cer)+'</div>':'')+(b.rec?'<div>📌 '+esc(b.rec)+'</div>':'')+(b.ciu?'<div>📍 '+esc(b.ciu)+'</div>':'')+(b.ves?'<div>'+ve+esc(b.ves)+'</div>':'')+(b.pad&&!SOLO[oc]?'':b.pad?'<div>🤍 Padrinos: '+esc(b.pad)+'</div>':'')+'</div>'+(extra||'')+'</div></div>'}
function invFecha(r){var b=r.boda||{},d;if(b.fec){var p=b.fec.split('-');d=new Date(+p[0],p[1]-1,+p[2])}else{d=new Date(r.abre);if((r.ocasion==='navidad'||r.ocasion==='anionuevo')&&d.getHours()===0)d.setDate(d.getDate()-1)}return d}
function invX0(r){var d=invFecha(r);return {nombre:r.nombre,ocasion:r.ocasion,boda:r.boda||{},fecha_larga:d.toLocaleDateString('es-MX',{weekday:'long',day:'numeric',month:'long',year:'numeric'}).replace(/,/g,'')}}
function invMinis(r){var x=invX0(r),act=INV_D[x.boda.dis]?x.boda.dis:invDis(r.ocasion)[0];return invDis(r.ocasion).map(function(k){var b={};for(var q in x.boda)b[q]=x.boda[q];b.dis=k;return '<button type="button" class="ivm'+(k===act?' activo':'')+'" data-inv-dis="'+k+'" aria-pressed="'+(k===act)+'"><span class="ivm-m"><span>'+invCarta({nombre:x.nombre,ocasion:x.ocasion,boda:b,fecha_larga:x.fecha_larga})+'</span></span><b>'+INV_D[k]+'</b></button>'}).join('')}
function invPanelHTML(r){if(!r.dueno||r.ocasion==='memoria'||r.tipo==='recuerdo')return '';var fz=fiesDe(r),b=r.boda||{},f=invFecha(r),fi=f.getFullYear()+'-'+('0'+(f.getMonth()+1)).slice(-2)+'-'+('0'+f.getDate()).slice(-2),n=0;
  return secW('<div class="panel inv-p" id="p-inv"><h3>💌 Invitaciones digitales</h3><p style="margin:0 0 14px">Elige el diseño, crea una invitación para cada persona, pareja o familia y mándala por WhatsApp. Aquí mismo ves quién la abrió y quién confirma.</p>'+
  (fz?'<p class="inv-av">La fecha, la hora, el lugar y el mapa salen de los datos que pusiste en «Personaliza tu árbol».</p>':
   pzT(++n,'Datos de la reunión','Es lo que verán tus invitados.')+'<div class="bd-g inv-dt"><label class="campo"><span>¿Qué día es?</span><input type="date" id="iv-d-fec" value="'+fi+'"></label>'+invCampos(r.ocasion).map(function(k){return '<label class="campo"><span>'+k[1]+'</span><input id="iv-d-'+k[0]+'" maxlength="'+k[3]+'" placeholder="'+k[2]+'" value="'+esc(b[k[0]]||'')+'"></label>'}).join('')+'</div><button class="btn btn-pino btn-sm" data-inv-datos>Guardar datos</button>')+
  '<div style="height:16px"></div>'+pzT(++n,'Elige el diseño','Toca uno para usarlo. Puedes cambiarlo cuando quieras: las invitaciones que ya mandaste también cambian.')+'<div class="ivms" id="inv-dis">'+invMinis(r)+'</div><button class="btn btn-claro btn-sm" data-inv-vista>👀 Ver como la ven tus invitados</button>'+
  '<div style="height:16px"></div>'+pzT(++n,'Tus invitados','Cada quien recibe su propio enlace, con sus lugares contados.')+
  '<div class="inv-f"><label class="campo"><span>¿Para quién es?</span><input id="inv-n" maxlength="60" placeholder="Ej. Familia Pérez"></label><label class="campo"><span>Tipo</span><select id="inv-t"><option value="persona">Persona</option><option value="pareja">Pareja</option><option value="familia">Familia</option></select></label><label class="campo"><span>Lugares</span><input id="inv-c" type="number" min="1" max="20" value="1"></label><button class="btn btn-pino btn-sm" data-inv-crear>➕ Crear</button></div>'+
  '<details class="inv-v"><summary>Agregar varios de una vez</summary><p>Escribe uno por renglón, con sus lugares al final. Puedes pegar tu lista.</p><textarea id="inv-var" rows="5" placeholder="Familia Pérez, 4&#10;Ana y Luis, 2&#10;Tía Lupe"></textarea><button class="btn btn-pino btn-sm" data-inv-varias>Crear todas</button></details>'+
  '<div id="inv-res" class="inv-res">Cargando…</div><div id="inv-fi" class="inv-fi" hidden></div><div id="inv-l"></div></div>')}
var INV_FI='';
function invVista(){var m=document.createElement('div');m.className='iv-ov';m.setAttribute('role','dialog');m.setAttribute('aria-label','Vista previa de la invitación');m.innerHTML='<button type="button" class="iv-x" aria-label="Cerrar">×</button><div class="ic-pg">'+invCarta(invX0(estado),'<div class="ic-r"><h3>¿Nos acompañas?</h3><div class="acciones"><span class="btn btn-oro">✅ Sí asistiré</span><span class="btn btn-claro">No podré asistir</span></div></div>')+'</div>';document.body.appendChild(m);document.body.style.overflow='hidden';function c(){m.remove();document.body.style.overflow='';document.removeEventListener('keydown',k)}function k(e){if(e.key==='Escape')c()}document.addEventListener('keydown',k);m.addEventListener('click',function(e){if(e.target===m||e.target.closest('.iv-x')||e.target.classList.contains('ic-pg'))c()});m.querySelector('.iv-x').focus()}
document.addEventListener('click',function(e){var t=e.target;if(!estado||!t.closest)return;
  var d=t.closest('[data-inv-dis]');if(d){e.preventDefault();var k=d.getAttribute('data-inv-dis');api('inv_diseno',{codigo:C.codigo,clave:clave,dis:k},true).then(function(x){if(!x.ok){toast(x.error||'No se pudo guardar');return}estado.boda=estado.boda||{};estado.boda.dis=k;[].forEach.call(document.querySelectorAll('.ivm'),function(q){var a=q.getAttribute('data-inv-dis')===k;q.classList.toggle('activo',a);q.setAttribute('aria-pressed',a)});toast('💌 Diseño «'+INV_D[k]+'» guardado')});return}
  if(t.closest('[data-inv-vista]')){e.preventDefault();invVista();return}
  var g=t.closest('[data-inv-datos]');if(g){e.preventDefault();var o={codigo:C.codigo,clave:clave,b_set:1,b_fec:$('#iv-d-fec').value};invCampos(estado.ocasion).forEach(function(k){o['b_'+k[0]]=$('#iv-d-'+k[0]).value.trim()});g.disabled=true;api('perfil',o,true).then(function(x){g.disabled=false;if(!x.ok){toast(x.error||'No se pudo guardar');return}var ds=(estado.boda||{}).dis;estado.boda={fec:o.b_fec};if(ds)estado.boda.dis=ds;invCampos(estado.ocasion).forEach(function(k){if(o['b_'+k[0]])estado.boda[k[0]]=o['b_'+k[0]]});$('#inv-dis').innerHTML=invMinis(estado);invCarga();toast('✅ Datos guardados')});return}
  var va=t.closest('[data-inv-varias]');if(va){e.preventDefault();va.disabled=true;api('inv_varias',{codigo:C.codigo,clave:clave,lista:$('#inv-var').value},true).then(function(x){va.disabled=false;if(!x.ok){toast(x.error||'No se pudo');return}$('#inv-var').value='';toast('💌 '+x.hechas+(x.hechas===1?' invitación creada':' invitaciones creadas')+(x.malas?'. '+x.malas+' no se pudieron':''));invCarga()});return}
  var fi=t.closest('[data-inv-fi]');if(fi){e.preventDefault();INV_FI=fi.getAttribute('data-inv-fi');invPintaL()}});
function invUrl(tk){return (estado&&estado.url||location.href.split('#')[0])+'#inv='+tk}
function invCarga(){var l=$('#inv-l');if(!l)return;api('inv_lista',{codigo:C.codigo,clave:clave},true).then(function(x){if(!x.ok){l.innerHTML='';$('#inv-res').textContent=x.error||'';return}window._INVL=x.lista||[];invPintaL()})}
function invPintaL(){var l=$('#inv-l');if(!l)return;var L=window._INVL||[],t={lug:0,si:0,no:0,pend:0,van:0},oc=estado.ocasion,nom=invNom(oc,estado.nombre,estado.boda);
  L.forEach(function(v){t.lug+=+v.cupo;if(v.estado==='si'){t.si++;t.van+=+v.van}else if(v.estado==='no')t.no++;else t.pend++});
  $('#inv-res').innerHTML=L.length?'<div class="inv-nu"><span><b>'+t.van+'</b>personas confirmadas</span><span><b>'+t.lug+'</b>lugares repartidos</span><span><b>'+t.pend+'</b>sin responder</span></div>':'Todavía no hay invitaciones. Crea la primera arriba.';
  var F=$('#inv-fi');F.hidden=!L.length;F.innerHTML=[['','Todas',L.length],['si','Van',t.si],['pend','Sin responder',t.pend],['no','No van',t.no]].map(function(q){return '<button type="button" data-inv-fi="'+q[0]+'" aria-pressed="'+(INV_FI===q[0])+'">'+q[1]+' ('+q[2]+')</button>'}).join('')+'<a href="#" data-inv-csv>Descargar lista</a>';
  var M=L.filter(function(v){return !INV_FI||(v.estado==='si'||v.estado==='no'?v.estado:'pend')===INV_FI});
  l.innerHTML=M.map(function(v){var pe=v.estado!=='si'&&v.estado!=='no',rec=pe&&v.visto,tx=encodeURIComponent(rec?'💌 '+v.nombre+', ¿nos acompañas? Confirma tu asistencia aquí: '+invUrl(v.tk):'💌 '+v.nombre+', '+invX(oc).inv(nom)+'. Aquí está tu invitación: '+invUrl(v.tk));
    return '<div class="inv-r"><div class="inv-q"><b>'+esc(v.nombre)+'</b><small>'+INV_T[v.tipo]+' · '+v.cupo+' '+(v.cupo==1?'lugar':'lugares')+(v.visto?' · 👀 la abrió':'')+'</small>'+(v.nota?'<small>💬 '+esc(v.nota)+'</small>':'')+'</div><div class="inv-e '+esc(v.estado)+'">'+(v.estado==='si'?'✅ Van '+v.van:v.estado==='no'?'❌ No van':'⏳ Sin responder')+'</div><div class="inv-a"><a class="btn btn-claro btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text='+tx+'">'+(rec?'Recordarle':'WhatsApp')+'</a><button class="btn btn-claro btn-sm" data-inv-copia="'+v.tk+'">Copiar</button><button class="btn btn-claro btn-sm" data-inv-quita="'+v.id+'" aria-label="Quitar a '+esc(v.nombre)+'">×</button></div></div>'}).join('')||(L.length?'<p class="inv-av">Nadie en esta lista.</p>':'')}
document.addEventListener('click',function(e){var t=e.target;if(!estado)return;
  if(t.closest('[data-inv-crear]')){e.preventDefault();var n=$('#inv-n').value.trim();if(n.length<2){toast('Escribe para quién es');return}api('inv_crear',{codigo:C.codigo,clave:clave,nombre:n,tipo:$('#inv-t').value,cupo:$('#inv-c').value},true).then(function(x){if(!x.ok){toast(x.error||'No se pudo');return}$('#inv-n').value='';$('#inv-c').value=$('#inv-t').value==='pareja'?2:1;toast('💌 Invitación creada');invCarga()});return}
  var c=t.closest('[data-inv-copia]');if(c){e.preventDefault();var u=invUrl(c.getAttribute('data-inv-copia'));try{navigator.clipboard.writeText(u);toast('🔗 Enlace copiado')}catch(_){prompt('Copia el enlace',u)}return}
  var q=t.closest('[data-inv-quita]');if(q){e.preventDefault();if(!confirm('¿Quitar esta invitación? Su enlace dejará de funcionar.'))return;api('inv_quitar',{codigo:C.codigo,clave:clave,id:q.getAttribute('data-inv-quita')},true).then(function(){invCarga()});return}
  if(t.closest('[data-inv-csv]')){e.preventDefault();var L=window._INVL||[],csv='\ufeffInvitación,Tipo,Lugares,Respuesta,Van,Nota,Enlace\n'+L.map(function(v){return [v.nombre,INV_T[v.tipo],v.cupo,v.estado==='si'?'Sí':v.estado==='no'?'No':'Pendiente',v.estado==='si'?v.van:'',v.nota||'',invUrl(v.tk)].map(function(z){return '"'+String(z).replace(/"/g,'""')+'"'}).join(',')}).join('\n');baja(URL.createObjectURL(new Blob([csv],{type:'text/csv'})),'invitados-'+bodaSlug(bodaNombres(estado))+'.csv');return}});
document.addEventListener('change',function(e){if(e.target&&e.target.id==='inv-t'){var c=$('#inv-c');if(c)c.value=e.target.value==='pareja'?2:(e.target.value==='familia'?4:1)}});
/* página de la invitación que recibe el invitado */
function invPagina(){app.innerHTML='<section class="secc"><div class="wrap centro"><p class="lead">Abriendo tu invitación…</p></div></section>';
  return api('inv_ver',{codigo:C.codigo,inv:INV},true).then(function(x){if(!x.ok){app.innerHTML='<section class="secc"><div class="wrap centro"><h2>Esta invitación ya no está disponible</h2><p class="intro">Pide un enlace nuevo a quien te invitó.</p></div></section>';return}invPinta(x)})}
function invPinta(x){var v=x.inv,b=x.boda||{},V=invX(x.ocasion),nom=invNom(x.ocasion,x.nombre,b);document.title=V.tit(nom);
  var ops='';for(var i=v.cupo;i>=1;i--)ops+='<option value="'+i+'"'+((v.estado==='si'?+v.van:v.cupo)===i?' selected':'')+'>'+i+' '+(i===1?'persona':'personas')+'</option>';
  var rsvp=x.pasado?'<p class="inv-gr">'+V.ya+'</p>':
    '<div class="ic-r"><h3>¿Nos acompañas?</h3>'+(v.estado==='si'||v.estado==='no'?'<p class="inv-ya">'+(v.estado==='si'?'✅ Confirmaste que van '+v.van+'. ¡Te esperamos!':'❌ Nos dijiste que no podrás ir. Te vamos a extrañar.')+' Puedes cambiar tu respuesta.</p>':'')+
    '<label class="campo"><span>¿Cuántos van?</span><select id="iv-van">'+ops+'</select></label><label class="campo"><span>Mensaje para '+esc(V.quien||nom)+' (opcional)</span><input id="iv-nota" maxlength="200" value="'+esc(v.nota||'')+'" placeholder="Ej. ¡Ahí estaremos!"></label>'+
    '<div class="acciones"><button class="btn btn-oro" data-iv="si">✅ Sí asistiré</button><button class="btn btn-claro" data-iv="no">No podré asistir</button></div></div>';
  app.innerHTML='<section class="ic-pg ic-pg-'+(INV_D[b.dis]?b.dis:invDis(x.ocasion)[0])+'">'+invCarta(x,(b.map?'<a class="btn btn-claro btn-sm" target="_blank" rel="noopener" href="'+esc(b.map)+'">🗺️ Cómo llegar</a>':'')+(x.pasado?'':'<div class="ic-cd" id="iv-cd"></div>')+rsvp+
    '<div class="ic-f">'+(x.deseos?'<a href="'+esc(x.url)+'#deseos">🎁 '+(FIES[x.ocasion]?'Ver la mesa de regalos':'Ver su lista de deseos')+'</a>':'')+'<a href="'+esc(x.url)+'">💌 Dejar un mensaje en su árbol</a></div>')+'</section>';
  var cd=$('#iv-cd');if(cd){var fin=new Date(x.inicio).getTime();(function tic(){var d=Math.max(0,fin-Date.now()),dd=Math.floor(d/864e5),hh=Math.floor(d%864e5/36e5),mm=Math.floor(d%36e5/6e4);cd.innerHTML='<span><b>'+dd+'</b>días</span><span><b>'+hh+'</b>horas</span><span><b>'+mm+'</b>min</span>';if(d>0)setTimeout(tic,30000)})()}
  app.onclick=function(e){var bt=e.target.closest('[data-iv]');if(!bt)return;var si=bt.getAttribute('data-iv')==='si';bt.disabled=true;api('inv_resp',{codigo:C.codigo,inv:INV,resp:si?'si':'no',van:si?$('#iv-van').value:0,nota:$('#iv-nota').value},true).then(function(y){bt.disabled=false;if(!y.ok){toast(y.error||'No se pudo');return}toast(si?'🥂 ¡Gracias! Confirmaste tu asistencia':'Gracias por avisar 💛');x.inv=y.inv;invPinta(x)})}}
/* ---- v25: datos de la boda (opcionales) ---- */
var BODA_K=[['n1','Nombre de uno de los novios','Ej. Mari',40],['n2','Nombre del otro','Ej. Sergio',40],['cer','Iglesia o lugar de la ceremonia','Ej. Parroquia de San Miguel',90],['rec','Lugar de la recepción','Ej. Hacienda Los Laureles',90],['ciu','Ciudad','Ej. Cozumel, Quintana Roo',60],['pad','Padrinos','Ej. Ana y Luis Pérez',140],['hor','Hora de la ceremonia','Ej. 5:00 pm',30],['ves','Código de vestimenta','Ej. Formal',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. Queremos que seas parte de nuestro gran día',200]];
/* ---- v40: eventos de fiesta (boda, XV años): textos, datos, retos y marcos de cada uno ---- */
var XV_K=[['n1','Nombre de la quinceañera','Ej. Valeria',40],['n2','Chambelán de honor (opcional)','Ej. Diego',40],['cer','Iglesia de la misa','Ej. Parroquia de Guadalupe',90],['rec','Salón de la fiesta','Ej. Salón Los Arcos',90],['ciu','Ciudad','Ej. Mérida, Yucatán',60],['pad','Padrinos','Ej. Rosa y Luis Pérez',140],['hor','Hora','Ej. 7:00 pm',30],['ves','Código de vestimenta','Ej. Formal, colores pastel',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. Quiero que seas parte de esta noche tan especial',200]];
var BS_K=[['n1','Nombre de la mamá','Ej. Mari',40],['n2','Nombre del papá (opcional)','Ej. Sergio',40],['cer','Nombre del bebé (si ya lo tienen)','Ej. Zazil',90],['rec','Lugar del baby shower','Ej. Casa de la abuela Rosa',90],['ciu','Ciudad','Ej. Cozumel, Quintana Roo',60],['pad','Quién lo organiza (opcional)','Ej. Tía Lupe',140],['hor','Hora','Ej. 5:00 pm',30],['ves','¿Niño, niña o sorpresa?','Ej. Niña',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. Acompáñanos a celebrar la llegada de nuestro bebé',200]];
var BAUTIZO_K=[['n1','Nombre del bebé','Ej. Mateo',40],['n2','Nombre de los papás (opcional)','Ej. Mari y Sergio',40],['cer','Iglesia','Ej. Parroquia de San Miguel',90],['rec','Lugar de la fiesta','Ej. Salón Los Arcos',90],['ciu','Ciudad','Ej. Cozumel, Quintana Roo',60],['pad','Padrinos','Ej. Ana y Luis Pérez',140],['hor','Hora de la misa','Ej. 12:00 pm',30],['ves','Código de vestimenta','Ej. Blanco',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. Acompáñanos a celebrar el bautizo de nuestro bebé',200]];
var COMUNION_K=[['n1','Nombre de quien hace su primera comunión','Ej. Sofía',40],['n2','Nombre de los papás (opcional)','Ej. Mari y Sergio',40],['cer','Iglesia','Ej. Parroquia de Guadalupe',90],['rec','Lugar de la fiesta','Ej. Jardín Las Flores',90],['ciu','Ciudad','Ej. Mérida, Yucatán',60],['pad','Padrinos','Ej. Rosa y Luis Pérez',140],['hor','Hora de la misa','Ej. 11:00 am',30],['ves','Código de vestimenta','Ej. Blanco',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. Acompáñanos en este día tan especial',200]];
var REVELA_K=[['n1','Nombre de la mamá','Ej. Mari',40],['n2','Nombre del papá (opcional)','Ej. Sergio',40],['cer','Apodo del bebé (opcional)','Ej. Frijolito',90],['rec','Lugar de la revelación','Ej. Casa de la abuela',90],['ciu','Ciudad','Ej. Cozumel, Quintana Roo',60],['pad','Quién organiza (opcional)','Ej. Tía Lupe',140],['hor','Hora','Ej. 5:00 pm',30],['ves','Ven de rosa o de azul según tu apuesta','Ej. Rosa si crees que es niña',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. ¡Ven a descubrir con nosotros si es niño o niña!',200]];
var ANIVERSARIO_K=[['n1','Nombre de uno','Ej. Rosa',40],['n2','Nombre del otro','Ej. Luis',40],['cer','Años que cumplen','Ej. 25 años (bodas de plata)',90],['rec','Lugar de la celebración','Ej. Restaurante El Faro',90],['ciu','Ciudad','Ej. Cozumel, Quintana Roo',60],['pad','Quién organiza (opcional)','Ej. Sus hijos',140],['hor','Hora','Ej. 7:00 pm',30],['ves','Código de vestimenta','Ej. Casual elegante',40],['map','Enlace de Google Maps del lugar','https://maps.app.goo.gl/…',300],['msj','Mensaje para la invitación','Ej. Celebra con nosotros años de amor',200]];
var FIES={boda:{e:'💍',et:'NUESTRA BODA',ev:'la boda',evC:'boda',quien:'los novios',dia:'¿Qué día es la boda?',datos:'💍 Datos de su boda',ya:'La boda ya fue. ¡Gracias por acompañarlos!',cab:'¡Vivan los novios! 💍',reto:'Tu reto de la boda',pl:1,
    inv:function(n){return n+' te invitan a su boda'},tit:function(n){return 'Invitación a la boda de '+n},
    retos:['','Tómate una selfie con los novios 📸','Brinda con alguien que no conocías 🥂','Baila una canción completa 💃','Foto con la persona más elegante de tu mesa 👔','Pídele a un abuelito su mejor consejo de matrimonio 👴','Foto del detalle más bonito de la decoración 🌸','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Cuéntales cómo conociste a los novios 💌','Foto de tus zapatos en la pista 👠','Haz reír a alguien de la familia de los novios 😂','Foto del primer baile de los novios 💞'],
    qr:['Gracias por acompañarnos en este día tan especial.','Escanea el código y déjanos un mensaje bonito','y una foto de la fiesta. Los leeremos con mucho','cariño cuando termine la celebración. 💛']},
  xv:{e:'👑',et:'MIS XV AÑOS',ev:'los XV años',evC:'XV años',quien:'la quinceañera',dia:'¿Qué día son los XV años?',datos:'👑 Datos de los XV años',ya:'La fiesta ya fue. ¡Gracias por acompañarla!',cab:'¡Felices XV! 👑',reto:'Tu reto de la fiesta',pl:0,
    inv:function(n){return n+' te invita a sus XV años'},tit:function(n){return 'Invitación a los XV años de '+n},
    retos:['','Tómate una selfie con la quinceañera 📸','Baila el vals o la sorpresa con alguien 💃','Foto con la corte de chambelanes 🕺','Pídele a un abuelito un consejo para la quinceañera 👴','Foto del pastel antes de que lo partan 🎂','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Cuéntale tu recuerdo favorito con ella 💌','Foto de tus zapatos en la pista 👠','Haz reír a alguien de su familia 😂','Video cantándole las mañanitas 🎶','Foto del momento de la última muñeca 🪆'],
    qr:['Gracias por acompañarme en esta noche tan especial.','Escanea el código y déjame un mensaje bonito','y una foto de la fiesta. Los voy a leer con mucho','cariño cuando termine la celebración. 💜']},
  bshower:{e:'🍼',et:'NUESTRO BABY SHOWER',ev:'el baby shower',evC:'baby shower',quien:'los papás',dia:'¿Qué día es el baby shower?',datos:'🍼 Datos del baby shower',ya:'El baby shower ya fue. ¡Gracias por acompañarlos!',cab:'¡Bienvenido, bebé! 🍼',reto:'Tu reto del baby shower',pl:1,
    inv:function(n){return n+(/ & /.test(n)?' te invitan':' te invita')+' a su baby shower'},tit:function(n){return 'Invitación al baby shower de '+n},
    retos:['','Tómate una selfie con la futura mamá 📸','Adivina cuánto mide la pancita 📏','Escríbele al bebé tu mejor consejo 💌','Foto con el regalo más chiquito 🧦','Cántale una canción de cuna al bebé 🎶','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Apuesta: ¿a quién se va a parecer? 👶','Foto de la mesa de postres 🧁','Haz reír a la futura mamá 😂','Video con tu deseo para el bebé 🎬','Foto con los futuros abuelos 👵'],
    qr:['Gracias por acompañarnos a esperar a nuestro bebé.','Escanea el código y déjale un mensaje bonito','y una foto del baby shower. Los leeremos','con mucho cariño y se los guardaremos. 💙']}};
FIES.bautizo={e:'🕊️',et:'MI BAUTIZO',ev:'el bautizo',evC:'bautizo',quien:'los papás',dia:'¿Qué día es el bautizo?',datos:'🕊️ Datos del bautizo',ya:'El bautizo ya fue. ¡Gracias por acompañarnos!',cab:'¡Bendiciones! 🕊️',reto:'Tu reto del bautizo',pl:0,inv:function(n){return 'Te invitamos al bautizo de '+n},tit:function(n){return 'Invitación al bautizo de '+n},retos:['','Tómate una foto con el bebé y sus papás 📸','Foto con los padrinos 🤍','Escríbele al bebé tu mejor deseo 💌','Foto del pastel 🎂','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Cuéntale al bebé cómo es su familia 👪','Foto de la vela o el ropón 🕯️','Video con una bendición para el bebé 🎬','Foto con los abuelitos 👵','Haz reír a los papás 😂','Foto del recuerdo de la fiesta 🎁'],qr:['Gracias por acompañarnos en este día tan especial.','Escanea el código y déjale al bebé una bendición','y una foto de la fiesta. Se la guardaremos','con mucho cariño para cuando crezca. 🤍']};
FIES.comunion={e:'⛪',et:'MI PRIMERA COMUNIÓN',ev:'la primera comunión',evC:'primera comunión',quien:'quien hizo su primera comunión',dia:'¿Qué día es la primera comunión?',datos:'⛪ Datos de la primera comunión',ya:'La primera comunión ya fue. ¡Gracias por acompañarnos!',cab:'¡Felicidades en tu primera comunión! ⛪',reto:'Tu reto de la fiesta',pl:0,inv:function(n){return n+' te invita a su primera comunión'},tit:function(n){return 'Invitación a la primera comunión de '+n},retos:['','Tómate una selfie con el festejado 📸','Foto con los padrinos 🤍','Escríbele tu mejor consejo 💌','Foto del pastel 🎂','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Video con un deseo bonito 🎬','Foto con los abuelitos 👵','Haz reír a alguien de la familia 😂','Foto de los recuerditos 🎁','Foto con todos los primos 👧👦','Cuéntale tu recuerdo favorito con él o ella 🌟'],qr:['Gracias por acompañarme en este día tan especial.','Escanea el código y déjame un mensaje bonito','y una foto de la fiesta. Los voy a leer','con mucho cariño. 🤍']};
FIES.revela={e:'🎈',et:'¿NIÑO O NIÑA?',ev:'la revelación',evC:'revelación de género',quien:'los papás',dia:'¿Qué día es la revelación?',datos:'🎈 Datos de la revelación',ya:'¡Ya lo descubrimos! Gracias por acompañarnos.',cab:'¿Niño o niña? 🎈',reto:'Tu reto de la revelación',pl:1,inv:function(n){return n+(/ & /.test(n)?' te invitan':' te invita')+' a descubrir si es niño o niña'},tit:function(n){return 'Invitación a la revelación de género de '+n},retos:['','Dinos tu apuesta: ¿niño o niña? 💙💗','Foto con tu color de apuesta 👕','Selfie con los futuros papás 📸','Video del momento de la sorpresa 🎬','Escríbele al bebé tu deseo 💌','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Adivina el nombre del bebé 📝','Foto con los futuros abuelos 👵','Foto del pastel o los globos 🎈','Haz reír a la futura mamá 😂','Foto de tu cara al saber la respuesta 😮'],qr:['¡Gracias por venir a descubrirlo con nosotros!','Escanea el código, dinos tu apuesta','y déjale al bebé un mensaje con foto.','Lo guardaremos con mucho cariño. 💙💗']};
FIES.aniversario={e:'💞',et:'NUESTRO ANIVERSARIO',ev:'el aniversario',evC:'aniversario',quien:'la pareja',dia:'¿Qué día es la celebración?',datos:'💞 Datos del aniversario',ya:'La celebración ya fue. ¡Gracias por acompañarnos!',cab:'¡Feliz aniversario! 💞',reto:'Tu reto de la fiesta',pl:1,inv:function(n){return n+' te invitan a celebrar su aniversario'},tit:function(n){return 'Invitación al aniversario de '+n},retos:['','Tómate una selfie con la pareja 📸','Pídeles el secreto de su amor 💌','Brinda por ellos 🥂','Baila una canción completa 💃','Foto con toda la familia 👪','Cuéntales cómo los conociste 🌟','Que toda tu mesa salude a la cámara 👋','Foto con quien vino de más lejos ✈️','Video con un deseo para muchos años más 🎬','Foto de la decoración 🌸','Haz reír a los festejados 😂','Foto de su primer baile de la noche 💞'],qr:['Gracias por celebrar con nosotros tantos años juntos.','Escanea el código y déjanos un mensaje bonito','y una foto de la fiesta. Los leeremos','con mucho cariño. 💞']};
function fiesDe(r){return r&&FIES[r.ocasion]||null}
var SOLO={xv:1,bautizo:1,comunion:1};
function camposDe(oc){return {xv:XV_K,bshower:BS_K,bautizo:BAUTIZO_K,comunion:COMUNION_K,revela:REVELA_K,aniversario:ANIVERSARIO_K}[oc]||BODA_K}
function bodaCamposHTML(){return '<div id="c-boda-w" class="oculto c-boda"><span style="font-weight:800;font-size:14.5px;display:block;margin:12px 0 2px">💍 Datos de su boda <small style="font-weight:600;color:var(--gris)">(opcionales)</small></span><p class="pz-n" style="margin:0 0 8px">Con estos datos su árbol, la tarjeta con el QR y el libro de recuerdos dirán quién se casa, cuándo y dónde. Pueden dejarlos en blanco o completarlos después.</p><div class="bd-g">'+BODA_K.map(function(k){return '<label class="campo"><span>'+k[1]+'</span><input id="c-b'+k[0]+'" maxlength="'+k[3]+'" placeholder="'+k[2]+'"></label>'}).join('')+'</div></div>'}
function datosBodaC(){var o={};BODA_K.forEach(function(k){var x=document.getElementById('c-b'+k[0]);o['b_'+k[0]]=x?x.value.trim():''});return o}
document.addEventListener('input',function(e){var id=e.target&&e.target.id;if(id!=='c-bn1'&&id!=='c-bn2')return;var n=$('#c-nombre'),a=$('#c-bn1').value.trim(),b=$('#c-bn2').value.trim();if(!n)return;if(n.value.trim()===''||n.getAttribute('data-auto')==='1'){n.value=(a&&b)?a+' y '+b:(a||b);n.setAttribute('data-auto','1')}});
document.addEventListener('input',function(e){if(e.target&&e.target.id==='c-nombre')e.target.removeAttribute('data-auto')},true);
function bodaNombres(r){var b=r&&r.boda||{};if(r&&SOLO[r.ocasion])return b.n1||String(r.nombre||'');return b.n1&&b.n2?b.n1+' & '+b.n2:String(r&&r.nombre||'').replace(/\s+y\s+/i,' & ')}
function bodaLineaHTML(r){if(!fiesDe(r))return '';var b=r.boda||{},p=[];if(r.abre_largo)p.push('📅 '+esc(r.abre_largo));if(b.ciu)p.push('📍 '+esc(b.ciu));return p.length?'<p class="bd-linea">'+p.join(' · ')+'</p>':''}
/* v31: no guardar fotos con el dedo ni con clic derecho (las descargas son solo con los botones) */
document.addEventListener('contextmenu',function(e){if(e.target.closest('img,video,audio,canvas,.alb-car,.escena')&&!e.target.closest('.rc-ov'))e.preventDefault()});
document.addEventListener('dragstart',function(e){if(e.target.tagName==='IMG')e.preventDefault()});
/* ---- v30: álbum: ordenar, notas por foto, marco por tipo de evento y carrusel ---- */
var MARCOS={xv:['Princesa','Mariposas','Glamour dorado','Rosas y tiara'],bebe:['Luna y nubes','Osita y globos (niña)','Osito y globos (niño)','Arcoíris y solecitos','Jirafita en las nubes','Estrellas (niño)','Estrellas (niña)'],boda:['Dorado con flores','Rosas de acuarela','Filigrana dorada','Eucalipto','Noche dorada'],gen:['Dorado clásico','Flores','Polaroid','Noche elegante']};
function famDe(r){return (r.tipo==='bebe'||r.ocasion==='bshower'||r.ocasion==='bautizo'||r.ocasion==='revela')?'bebe':((r.ocasion==='boda'||r.ocasion==='aniversario')?'boda':(r.ocasion==='xv'?'xv':'gen'))}
function mfDe(r){var e=estiloDe(r)||{};return +(e.mf||((r.boda||{}).mar)||1)}
function albEditorHTML(r,n0){var A=r.album||[],fam=famDe(r),mk=mfDe(r),na=(n0==null?2:n0)+1;
  return '<div class="pz-albw" data-na="'+na+'">'+pzT(na,'📸 Tu álbum de fotos','Hasta 10 fotos. Los invitados las ven en chiquito y, cuando dejan su regalo, abren el álbum completo con su marco y tus notas.')+
  (A.length>1?'<p class="pz-n">↔️ <b>Orden:</b> la foto 1 es la primera que verán. Muévelas con las flechas ◀ ▶.</p>':'')+
  '<div class="pz-alb2">'+A.map(function(f,i){return '<div class="pz-ab2"><div class="pz-im"><img src="'+esc(f.th)+'" alt=""><span class="pz-num">'+(i+1)+'</span><button class="pz-x" data-alb-q="'+f.id+'" aria-label="Quitar foto">×</button><button class="pz-aj" data-alb-aj="'+i+'">✂️ Ajustar</button></div><div class="pz-fl">'+(i?'<button data-alb-mv="'+i+'" data-d="-1" aria-label="Mover antes">◀</button>':'<span></span>')+(i<A.length-1?'<button data-alb-mv="'+i+'" data-d="1" aria-label="Mover después">▶</button>':'<span></span>')+'</div><input class="pz-nota" data-alb-n="'+f.id+'" maxlength="90" placeholder="Nota corta (ej. Mi primer día 💛)" value="'+esc(f.nota||'')+'"></div>'}).join('')+
  (A.length<10?'<label class="pz-ab2 pz-mas2">＋<small>Agregar fotos</small><input type="file" accept="image/*" multiple id="p-alb" hidden></label>':'')+'</div><p class="pz-n">'+A.length+' de 10 · Las notas se guardan solas al terminar de escribir.</p>'+
  (A.length?pzT(na+1,'🖼️ Elige el marco de tus fotos','Así se verán tus fotos en el álbum y en tus descargas.')+'<div class="bm-g">'+MARCOS[fam].map(function(n,i){return '<button class="bm-b'+(mk===i+1?' activo':'')+'" data-mf="'+(i+1)+'"><canvas class="mf-c" data-k="'+(i+1)+'" width="150" height="170"></canvas><span>'+n+'</span></button>'}).join('')+'</div>':pzT(na+1,'🖼️ Elige el marco de tus fotos','Sube al menos una foto a tu álbum para elegir su marco.'))+'</div>'}
/* v44: dos marcas de agua dentro del marco, a media altura en los bordes laterales (donde no hay adornos), en todas las fotos del álbum */
function marcaMarco(c){try{var x=c.getContext('2d'),W=c.width,H=c.height,t='miarbol.ultraofertas.mx',fs=Math.round(W*.03);x.save();x.font='800 '+fs+'px Nunito,Arial,sans-serif';x.textAlign='center';x.textBaseline='middle';
 [[W*.032,H*.5,-Math.PI/2],[W*.968,H*.5,Math.PI/2]].forEach(function(p){x.save();x.translate(p[0],p[1]);x.rotate(p[2]);x.globalAlpha=.6;x.lineWidth=fs*.24;x.strokeStyle='rgba(0,0,0,.6)';x.strokeText(t,0,0);x.globalAlpha=.85;x.fillStyle='#fff';x.fillText(t,0,0);x.restore()});x.restore()}catch(e){}return c}
function marcoAlbum(img,k,r,nota,enc){return marcaMarco(marcoAlbum0(img,k,r,nota,enc))}
function marcoAlbum0(img,k,r,nota,enc){var fam=famDe(r),nom=fam==='boda'?bodaNombres(r):r.nombre;if(fam==='boda')return marcoFoto(img,k,nom,nota||'',enc);if(fam==='bebe')return MP.dibuja(MPB.bebe[(k||1)-1]||MPB.bebe[0],img,nom,nota||'',0,enc);if(fam==='xv')return MP.dibuja(MPB.xv[(k||1)-1]||MPB.xv[0],img,bodaNombres(r),nota||'',0,enc);if(fam!=='bebe')return marcoFotoV1(img,k,nom,nota||'');
  var w=img.naturalWidth||img.width,h=img.naturalHeight||img.height,u=w/1000,m=Math.round(w*.08),band=Math.round(w*.22),W=w+2*m,H=h+m+band,c=document.createElement('canvas');c.width=W;c.height=H;var x=c.getContext('2d');x.textAlign='center';
  var P={1:['#eaf5fd','#cfe6f7','#5b8db8'],2:['#fff0f4','#fbd9e3','#c2557a'],3:['#fffaf0','#f5ead6','#9a7350'],4:['#1f2a4d','#2d3a66','#f3d98b']}[k],g=x.createLinearGradient(0,0,0,H);g.addColorStop(0,P[0]);g.addColorStop(1,P[1]);x.fillStyle=g;x.fillRect(0,0,W,H);
  function nube(X,Y,s){x.fillStyle='#fff';x.beginPath();x.arc(X,Y,22*s,0,7);x.arc(X+26*s,Y-10*s,28*s,0,7);x.arc(X+56*s,Y,22*s,0,7);x.rect(X,Y,56*s,22*s);x.fill()}
  function estrella(X,Y,r,col){x.fillStyle=col;x.beginPath();for(var q=0;q<10;q++){var a=q*Math.PI/5-Math.PI/2,rr=q%2?r*.45:r;x[q?'lineTo':'moveTo'](X+Math.cos(a)*rr,Y+Math.sin(a)*rr)}x.closePath();x.fill()}
  function pie(X,Y,s,rot){x.save();x.translate(X,Y);x.rotate(rot);x.fillStyle='rgba(154,115,80,.35)';x.beginPath();x.ellipse(0,0,10*s,16*s,0,0,7);x.fill();[[-9,-20,3.5],[-3,-24,3.8],[3,-24,3.6],[8,-21,3.2],[12,-16,2.8]].forEach(function(t){x.beginPath();x.arc(t[0]*s,t[1]*s,t[2]*s,0,7);x.fill()});x.restore()}
  if(k===1){nube(m*.2,m*.7,u*1.1);nube(W-m*2.4,H-band*.25,u*1.2);nube(W-m*2.2,m*.55,u*.7)}
  if(k===2){for(var q=0;q<14;q++)estrella(rnd(q+701)*W,(q%2?rnd(q+702)*m*.9:H-rnd(q+703)*band*.3),(6+rnd(q+704)*8)*u,q%3?'#f4b6c8':'#e88fab')}
  if(k===3){for(var q2=0;q2<6;q2++){pie(m*.5+q2*W/6,q2%2?m*.45:H-band*.15,u*1.1,q2%2?.3:-.3)}}
  if(k===4){x.fillStyle='#f3d98b';x.beginPath();x.arc(W-m*1.2,m*1.1,30*u,0,7);x.fill();x.fillStyle=P[0];x.beginPath();x.arc(W-m*1.2+13*u,m*1.1-8*u,27*u,0,7);x.fill();for(var q3=0;q3<16;q3++)estrella(rnd(q3+801)*W,(q3%2?rnd(q3+802)*m:H-rnd(q3+803)*band*.25),(3+rnd(q3+804)*5)*u,'#fff4cc')}
  x.save();x.shadowColor='rgba(0,0,0,.18)';x.shadowBlur=18*u;x.fillStyle='#fff';x.fillRect(m-6*u,m-6*u,w+12*u,h+12*u);x.restore();x.drawImage(img,m,m,w,h);
  var fs=Math.round(band*(nota?.26:.32));x.font='italic 900 '+fs+'px Fraunces,Georgia,serif';while(x.measureText(nom).width>W*.88&&fs>10){fs-=2;x.font='italic 900 '+fs+'px Fraunces,Georgia,serif'}x.fillStyle=P[2];x.fillText(nom,W/2,m+h+band*(nota?.38:.55));
  if(nota){var nf=Math.round(band*.15);x.font='600 '+nf+'px Nunito,sans-serif';while(x.measureText(nota).width>W*.9&&nf>9){nf--;x.font='600 '+nf+'px Nunito,sans-serif'}x.fillStyle=k===4?'rgba(255,255,255,.85)':'#5a4a3e';x.fillText(nota,W/2,m+h+band*.68)}
  return c}
function albMarcosPinta(){var r=estado;if(!r)return;var mu=bodaMuestra();[].slice.call(document.querySelectorAll('canvas.mf-c')).forEach(function(cv){var m=marcoAlbum(mu,+cv.getAttribute('data-k'),r,'Mi primer día 💛'),x=cv.getContext('2d'),s=Math.min(cv.width/m.width,cv.height/m.height);x.clearRect(0,0,cv.width,cv.height);x.drawImage(m,(cv.width-m.width*s)/2,(cv.height-m.height*s)/2,m.width*s,m.height*s)})}
document.addEventListener('click',function(e){var t=e.target;if(!estado)return;
  var mv=t.closest('[data-alb-mv]');if(mv){e.preventDefault();var A=estado.album.slice(),i=+mv.getAttribute('data-alb-mv'),j=i+(+mv.getAttribute('data-d'));var tmp=A[i];A[i]=A[j];A[j]=tmp;estado.album=A;var w=document.querySelector('.pz-albw');if(w){w.outerHTML=albEditorHTML(estado);setTimeout(albMarcosPinta,20)}api('perfil',{codigo:C.codigo,clave:clave,alb_orden:A.map(function(f){return f.id}).join(',')},true).then(function(x){if(!x.ok)toast(x.error||'No se pudo guardar el orden')});return}
  var mf=t.closest('[data-mf]');if(mf){e.preventDefault();guardaEstilo({mf:mf.getAttribute('data-mf')});return}});
document.addEventListener('change',function(e){var n=e.target&&e.target.getAttribute&&e.target.getAttribute('data-alb-n');if(!n||!estado)return;var v=e.target.value.trim();api('perfil',{codigo:C.codigo,clave:clave,alb_nid:n,alb_nota:v},true).then(function(x){if(x.ok){(estado.album||[]).forEach(function(f){if(String(f.id)===n)f.nota=v});toast('📝 Nota guardada')}else toast(x.error||'No se pudo guardar la nota')})});
/* ---- v21: album de fotos (miniaturas a todos; en grande despues de dejar mensaje) ---- */
function albK(){return 'uoarbol_alb_'+C.codigo}
function albG(){if(estado&&estado.albg)return estado.albg;try{return localStorage.getItem(albK())||''}catch(e){return ''}}
function albGuarda(g){try{localStorage.setItem(albK(),g)}catch(e){}}
function albumHTML(r){var a=r.album||[];if(!a.length)return '';var g=albG();
  return '<div class="alb"><p class="alb-t">📸 El álbum de '+esc(r.nombre)+'</p><div class="alb-f">'+a.map(function(f,i){return '<button class="alb-b'+(g?'':' cerrado')+'" data-alb="'+i+'" style="animation-delay:'+(i*70)+'ms" aria-label="Foto '+(i+1)+'"><img src="'+esc(f.th)+'" alt="" loading="lazy"></button>'}).join('')+'</div>'+
  (g?'<button class="btn btn-oro btn-sm alb-ver" data-alb="0">📖 Ver el álbum de '+esc(r.nombre)+'</button>':'<p class="alb-n">💌 <b>Deja tu regalo para ver el álbum completo de '+esc(r.nombre)+'.</b><br>Dejar un regalo es gratis: es un mensaje con tus buenos deseos. Si además quieres regalarle algo, es totalmente opcional.</p><button class="btn btn-oro btn-sm alb-ver" data-regalar>🎁 Dejar mi regalo y ver el álbum</button>')+'</div>'}
/* v34: aviso fijo (no se quita solo) antes de ver el álbum */
function albAviso(){var nm=famDe(estado)==='boda'?bodaNombres(estado):estado.nombre,m=$('#m-albav');if(!m){m=document.createElement('div');m.id='m-albav';m.className='modal modal-centro';document.body.appendChild(m)}
  m.innerHTML='<div class="caja-m" style="text-align:center"><div style="font-size:46px;line-height:1">📖🎁</div><h3 style="margin:8px 0 6px">Para ver el álbum de '+esc(nm)+'</h3><p style="margin:0 0 6px">Primero déjale tu <b>regalo</b>: un mensaje o dedicatoria con tus buenos deseos.</p><p style="margin:0 0 16px;color:var(--gris);font-size:14px">Es <b>gratis</b>. En cuanto lo dejes, se abre el álbum completo con sus fotos en grande.</p><div class="acciones" style="justify-content:center"><button class="btn btn-claro" data-albav-no>Ahora no</button><button class="btn btn-rojo" data-albav-si>🎁 Dejar mi regalo</button></div></div>';m.classList.add('ver')}
document.addEventListener('click',function(e){var m=$('#m-albav');if(!m||!m.classList.contains('ver'))return;if(e.target.closest('[data-albav-no]')||e.target.closest('[data-alb]')){m.classList.remove('ver');return}if(e.target.closest('[data-albav-si]')){m.classList.remove('ver');modalRegalo()}});
/* v34: pantalla de espera mientras se guarda el regalo */
function esperaRegalo(on){var w=$('#r-espera');if(!w){w=document.createElement('div');w.id='r-espera';w.className='r-espera';w.innerHTML='<div><div class="r-esp-caja">🎁</div><p><b>Estamos guardando tu mensaje…</b><br>y envolviendo tu regalo. No cierres esta pantalla.</p></div>';document.body.appendChild(w)}w.classList.toggle('ver',!!on)}
function albAbre(i){var a=(estado&&estado.album)||[],g=albG();if(!a.length)return;
  if(!g){albAviso();return}
  var lb=$('#alb-lb');if(!lb){lb=document.createElement('div');lb.id='alb-lb';lb.className='alb-lb';document.body.appendChild(lb)}
  var k=i,mk=mfDe(estado),hechas={};function url(f){var vn='';try{vn=localStorage.getItem('uoarbol_vn_'+C.codigo)||''}catch(e){}return f.th.replace('&s=1','')+'&g='+encodeURIComponent(g)+'&wv=2'+(vn?'&vn='+encodeURIComponent(vn):'')}
  function enm(j){if(hechas[j])return Promise.resolve(hechas[j]);return cargaImg(url(a[j])).then(function(im){if(!im)return url(a[j]);try{hechas[j]=marcoAlbum(im,mk,estado,a[j].nota||'',a[j].enc||'').toDataURL('image/jpeg',.9)}catch(e){hechas[j]=url(a[j]);hechas['n'+j]=1}return hechas[j]})}
  function pon(){var j=k;lb.innerHTML='<button class="alb-x" data-albx aria-label="Cerrar">×</button><div class="alb-c">'+(k+1)+' / '+a.length+'</div>'+(a.length>1?'<button class="alb-p" data-albm="-1" aria-label="Anterior">‹</button><button class="alb-s" data-albm="1" aria-label="Siguiente">›</button>':'')+'<div class="alb-car"><div class="alb-sp">Cargando…</div></div>'+(a.length>1?'<div class="alb-pt">'+a.map(function(_,q){return '<i'+(q===k?' class="on"':'')+'></i>'}).join('')+'</div>':'')+'<p class="alb-h">Desliza para ver la siguiente ↔️</p>';
    bodaFuentes().then(function(){return enm(j)}).then(function(src){if(j!==k)return;var c=lb.querySelector('.alb-car');if(c)c.innerHTML='<img src="'+src+'" alt="Foto '+(j+1)+'">'+((hechas['n'+j]||src.indexOf('data:')!==0)&&a[j].nota?'<p class="alb-nt">'+esc(a[j].nota)+'</p>':'')});if(a[k+1])setTimeout(function(){enm(k+1)},300)}
  lb._mv=function(d){k=(k+d+a.length)%a.length;pon()};pon();lb.classList.add('ver');document.body.style.overflow='hidden'}
function albCierra(){var lb=$('#alb-lb');if(lb){lb.classList.remove('ver');lb.innerHTML=''}document.body.style.overflow=''}
document.addEventListener('click',function(e){var t=e.target;
  var b=t.closest('[data-alb]');if(b){e.preventDefault();albAbre(+b.getAttribute('data-alb'));return}
  if(t.closest('[data-albx]')||t.id==='alb-lb'){albCierra();return}
  var m=t.closest('[data-albm]');if(m){$('#alb-lb')._mv(+m.getAttribute('data-albm'));return}
  var q=t.closest('[data-alb-q]');if(q){q.disabled=true;api('perfil',{codigo:C.codigo,clave:clave,quitar_album:q.getAttribute('data-alb-q')},true).then(function(x){toast(x.ok?'Foto quitada':(x.error||'No se pudo'));cargar()});return}});
document.addEventListener('keydown',function(e){var lb=$('#alb-lb');if(!lb||!lb.classList.contains('ver'))return;if(e.key==='Escape')albCierra();if(e.key==='ArrowRight')lb._mv(1);if(e.key==='ArrowLeft')lb._mv(-1)});
(function(){var x0=null;document.addEventListener('touchstart',function(e){if(e.target.closest('#alb-lb'))x0=e.touches[0].clientX},{passive:true});
  document.addEventListener('touchend',function(e){if(x0===null)return;var d=e.changedTouches[0].clientX-x0;x0=null;var lb=$('#alb-lb');if(lb&&Math.abs(d)>45)lb._mv(d<0?1:-1)},{passive:true})})();
document.addEventListener('change',function(e){if(e.target.id!=='p-alb')return;var fs=[].slice.call(e.target.files||[]);e.target.value='';var hay=((estado&&estado.album)||[]).length,lib=10-hay;
  if(fs.length>lib){toast('Solo caben '+lib+' fotos más');fs=fs.slice(0,lib)}if(!fs.length)return;var ok=0,i=0,mal=[];
  (function sig(){if(i>=fs.length){var t=ok?'📸 '+ok+' de '+fs.length+' foto'+(fs.length>1?'s':'')+' en tu álbum':'No se subió ninguna foto';if(mal.length)t+='. No se subieron: '+mal.join(', ');toast(t);if(mal.length)alert(t);cargar();return}var f=fs[i++],nm=String(i);
    if(f.type&&!/^image\//.test(f.type)){mal.push('la '+nm+' (no es imagen)');sig();return}toast('Subiendo foto '+i+' de '+fs.length+'…');
    comprime(f).then(function(x){return revisaFoto(x.canvas,true).then(function(rv){if(!rv.ok){mal.push('la '+nm+' (la revisión automática la marcó como no permitida)');return}
      return apiArch('perfil',{codigo:C.codigo,clave:clave},{album:x.blob}).then(function(y){if(y.ok)ok++;else mal.push('la '+nm+' ('+(y.error||'falló la subida')+')')})})},function(){mal.push('la '+nm+' (no se pudo leer el archivo)')}).catch(function(){mal.push('la '+nm+' (falló la subida)')}).then(sig)})()});
/* v21: el nombre va en una sola linea, debajo de "El árbol de" */
function ajustaNom(){var e=$('.h-nom');if(!e)return;e.style.fontSize='';var w=e.parentNode.clientWidth,s=e.scrollWidth;if(s>w&&w>0)e.style.fontSize=Math.max(.5,w/s*.97).toFixed(3)+'em'}
window.addEventListener('resize',function(){ajustaNom()});try{document.fonts.ready.then(function(){ajustaNom()})}catch(e){}
/* ---- v22: codigo QR para imprimir (bodas, fiestas: los invitados escanean y dejan su mensaje) ---- */
function qrLib(){if(window.qrcode)return Promise.resolve(window.qrcode);return new Promise(function(ok,mal){var sc=document.createElement('script');sc.src='https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js';sc.onload=function(){window.qrcode?ok(window.qrcode):mal()};sc.onerror=mal;document.head.appendChild(sc)})}
function qrTarjeta(r){return qrLib().then(function(qrcode){
  /* v23: tarjeta tipo invitacion: papel marfil, marco dorado, ramitas y un mensaje que invita a dejar mensaje y foto */
  var q=qrcode(0,'H');q.addData(r.url);q.make();var n=q.getModuleCount();
  var QOFF=0,W=1200,H=1700,cv=document.createElement('canvas');cv.width=W;cv.height=H;var x=cv.getContext('2d');
  var FQ=fiesDe(r),boda=!!FQ,nos=(boda&&FQ.pl)||r.tipo==='pareja'||r.tipo==='familia',d=ESC[r.tema],ORO='#b8893a',ORO2='#d9b36a',TINTA='#3d2f2a',AC=boda?'#c98a9a':((d&&d.img&&d.img[1])||'#c98a9a');
  function rr(X,Y,w,h,ra){x.beginPath();x.moveTo(X+ra,Y);x.arcTo(X+w,Y,X+w,Y+h,ra);x.arcTo(X+w,Y+h,X,Y+h,ra);x.arcTo(X,Y+h,X,Y,ra);x.arcTo(X,Y,X+w,Y,ra);x.closePath()}
  function hoja(X,Y,l,a,c){x.save();x.translate(X,Y);x.rotate(a);x.beginPath();x.moveTo(0,0);x.quadraticCurveTo(l*.5,-l*.32,l,0);x.quadraticCurveTo(l*.5,l*.32,0,0);x.fillStyle=c;x.fill();x.restore()}
  function rosa(X,Y,ra,c){x.save();x.fillStyle=c;x.beginPath();x.arc(X,Y,ra,0,7);x.fill();x.strokeStyle='rgba(255,255,255,.55)';x.lineWidth=ra*.12;for(var k=0;k<3;k++){x.beginPath();x.arc(X,Y,ra*(.75-k*.22),k*1.2,k*1.2+4.2);x.stroke()}x.restore()}
  function ramita(X,Y,dir,esc){x.save();x.translate(X,Y);x.scale(dir*esc,esc);x.strokeStyle='#8fa585';x.lineWidth=3;x.beginPath();x.moveTo(0,0);x.bezierCurveTo(60,10,120,40,170,95);x.stroke();
    [[30,6,-.9],[58,12,.5],[84,22,-.7],[108,38,.6],[130,55,-.5],[150,72,.8]].forEach(function(h,k){hoja(h[0],h[1],34-k*2,h[2],k%2?'#9cb898':'#7f9c78')});
    rosa(12,4,26,AC);rosa(52,-18,18,'#f3d9d3');rosa(-16,30,16,'#f6efe2');x.restore()}
  /* papel */
  var g=x.createLinearGradient(0,0,W,H);g.addColorStop(0,'#fffaf2');g.addColorStop(1,'#f6ebdc');x.fillStyle=g;x.fillRect(0,0,W,H);
  for(var p=0;p<900;p++){x.fillStyle='rgba(140,110,80,'+(rnd(p+901)*.05).toFixed(3)+')';x.fillRect(rnd(p+902)*W,rnd(p+903)*H,2,2)}
  /* marco doble dorado */
  x.strokeStyle=ORO;x.lineWidth=5;rr(44,44,W-88,H-88,28);x.stroke();x.strokeStyle=ORO2;x.lineWidth=2;rr(64,64,W-128,H-128,20);x.stroke();
  [[64,64],[W-64,64],[64,H-64],[W-64,H-64]].forEach(function(c){x.fillStyle=ORO;x.beginPath();x.arc(c[0],c[1],7,0,7);x.fill()});
  ramita(78,96,1,1.1);ramita(W-78,96,-1,1.1);ramita(78,H-96,1,-1.1);ramita(W-78,H-96,-1,-1.1);
  x.textAlign='center';
  /* encabezado */
  if(boda&&r.ocasion==='boda'){x.save();x.strokeStyle=ORO;x.lineWidth=6;x.beginPath();x.arc(W/2-20,190,30,0,7);x.stroke();x.beginPath();x.arc(W/2+20,190,30,0,7);x.stroke();x.restore()}if(boda&&r.ocasion==='xv'){try{x.save();x.globalAlpha=.95;x.font='80px serif';x.fillText('👑',W/2,225);x.restore()}catch(_){}}if(boda&&r.ocasion!=='boda'&&r.ocasion!=='xv'&&FIES[r.ocasion]){try{x.save();x.globalAlpha=.95;x.font='80px serif';x.fillText(FIES[r.ocasion].e,W/2,225);x.restore()}catch(_){}}
  else{x.font='72px serif';x.fillText(evDe(r).e,W/2,215)}
  x.fillStyle=ORO;x.font='800 34px Nunito,sans-serif';var et=(boda?FQ.et:evDe(r).n.toUpperCase());x.fillText(et.split('').join(String.fromCharCode(8202)),W/2,280);
  var nom=boda?bodaNombres(r):r.nombre,fs=118;x.font='italic 900 '+fs+'px Fraunces,Georgia,serif';while(x.measureText(nom).width>W-260&&fs>50){fs-=4;x.font='italic 900 '+fs+'px Fraunces,Georgia,serif'}
  x.fillStyle=TINTA;x.fillText(nom,W/2,405);
  if(boda){x.fillStyle=ORO;x.font='700 34px Nunito,sans-serif';x.fillText('— '+(r.abre_largo||r.abre_txt||'')+' —',W/2,462);var bb=r.boda||{},lu=[bb.cer,bb.ciu].filter(Boolean).join(' · ');if(lu){x.fillStyle='#8a7560';x.font='600 28px Nunito,sans-serif';x.fillText(lu.length>60?lu.slice(0,58)+'…':lu,W/2,510);QOFF=44}}
  /* mensaje */
  var msj=boda?FQ.qr
    :(nos?['Escanea el código y déjanos un mensaje bonito.','Si quieres, agrega una foto. 💌']:['Escanea el código y déjame un mensaje secreto.','Si quieres, agrega una foto. 💌']);
  x.fillStyle=TINTA;x.font='italic 500 38px Fraunces,Georgia,serif';msj.forEach(function(l,k){x.fillText(l,W/2,QOFF+540+k*52)});
  /* QR con marco y corazon al centro */
  var Q=600,qx=(W-Q)/2,qy=QOFF+540+msj.length*52+40,pad=34;x.save();x.shadowColor='rgba(120,90,50,.18)';x.shadowBlur=30;x.fillStyle='#fff';rr(qx-pad,qy-pad,Q+pad*2,Q+pad*2,34);x.fill();x.restore();
  x.strokeStyle=ORO2;x.lineWidth=3;rr(qx-pad,qy-pad,Q+pad*2,Q+pad*2,34);x.stroke();
  var c=Q/n;x.fillStyle=TINTA;for(var i=0;i<n;i++)for(var j=0;j<n;j++)if(q.isDark(i,j))x.fillRect(Math.floor(qx+j*c),Math.floor(qy+i*c),Math.ceil(c),Math.ceil(c));
  var cx0=W/2,cy0=qy+Q/2;x.fillStyle='#fff';x.beginPath();x.arc(cx0,cy0,62,0,7);x.fill();x.strokeStyle=ORO2;x.lineWidth=3;x.stroke();
  x.fillStyle=AC;x.beginPath();var hs=30;x.moveTo(cx0,cy0+hs*.9);x.bezierCurveTo(cx0-hs*1.3,cy0+hs*.1,cx0-hs*.9,cy0-hs*.9,cx0,cy0-hs*.35);x.bezierCurveTo(cx0+hs*.9,cy0-hs*.9,cx0+hs*1.3,cy0+hs*.1,cx0,cy0+hs*.9);x.fill();
  /* pie */
  var py=qy+Q+pad+80;x.fillStyle=TINTA;x.font='800 38px Nunito,sans-serif';x.fillText('📷 Abre la cámara de tu celular y escanea',W/2,py);
  x.fillStyle=ORO;x.font='700 30px Nunito,sans-serif';x.fillText(String(r.url).replace(/^https?:\/\//,'').replace(/\/$/,''),W/2,py+52);
  return new Promise(function(ok){cv.toBlob(function(b){ok(b)},'image/png')})})}
function qrMuestra(r){toast('🔳 Preparando tu código QR…');(document.fonts&&document.fonts.ready?document.fonts.ready:Promise.resolve()).then(function(){return qrTarjeta(r)}).then(function(b){var u=URL.createObjectURL(b),lb=$('#alb-lb');
  if(!lb){lb=document.createElement('div');lb.id='alb-lb';lb.className='alb-lb';document.body.appendChild(lb)}
  lb.innerHTML='<button class="alb-x" data-albx aria-label="Cerrar">×</button><div class="qr-c"><img src="'+u+'" alt="Código QR de tu árbol"><a class="btn btn-oro" href="'+u+'" download="codigo-qr-'+esc(C.codigo||'arbol')+'.png">⬇️ Descargar para imprimir</a><p>En iPhone: deja el dedo sobre la imagen y elige «Guardar en Fotos».</p></div>';lb._mv=function(){};lb.classList.add('ver');document.body.style.overflow='hidden'}).catch(function(){toast('No se pudo crear el QR. Intenta de nuevo.')})}
document.addEventListener('click',function(e){if(e.target.closest('[data-qr]')&&estado){e.preventDefault();qrMuestra(estado)}});
var PZ={voz:null};
function initPersonaliza(r){var v=$('#p-voz');if(v){grabadora(v,30,function(b){PZ.voz=b})}
  var pf=$('#p-foto');if(pf)pf.addEventListener('change',function(){eligeFoto(pf,function(b){if(!b)return;toast('Subiendo…');apiArch('perfil',{codigo:C.codigo,clave:clave},{foto:b}).then(function(x){toast(x.ok?'📷 ¡Listo, ya está tu foto!':(x.error||'No se pudo'));cargar()})})})}
function guardaEstilo(cambio){var e=Object.assign({},estiloDe(estado),cambio);Object.keys(e).forEach(function(k){if(!e[k])delete e[k]});api('perfil',{codigo:C.codigo,clave:clave,estilo:JSON.stringify(e)},true).then(function(x){if(x.ok){toast('✨ Guardado');cargar()}else{toast(x.error||'No se pudo')}})}
function accionesPZ(t){
  if(t.hasAttribute('data-ac-a')){guardaEstilo({ac:t.getAttribute('data-ac-a')});return true}
  var adk=['pu','pc','lu','bo'].filter(function(k){return t.hasAttribute('data-a-'+k)})[0];if(adk){var cm={};cm[adk]=t.getAttribute('data-a-'+adk);guardaEstilo(cm);return true}
  if(t.hasAttribute('data-fondo-a')){guardaEstilo({f:t.getAttribute('data-fondo-a')});return true}
  if(t.hasAttribute('data-efecto')){guardaEstilo({p:t.getAttribute('data-efecto')});return true}
  if(t.hasAttribute('data-pz')){var a=t.getAttribute('data-pz');t.disabled=true;
    var d={codigo:C.codigo,clave:clave},ar={};
    if(a==='quitar_foto'||a==='quitar_voz'){d[a]=1}
    if(a==='bien'){d.bienvenida=$('#p-bien').value;if(PZ.voz)ar.voz=PZ.voz}
    if(a==='fecha'){d.fecha=$('#p-fecha').value;d.hora=$('#p-hora').value}
    if(a==='boda'){d.b_set=1;BODA_K.forEach(function(k){var x=$('#pb-'+k[0]);d['b_'+k[0]]=x?x.value:''})}
    apiArch('perfil',d,ar).then(function(x){t.disabled=false;if(!x.ok){toast(x.error||'No se pudo');return}PZ.voz=null;toast(a==='fecha'?'📅 Fecha guardada':'✨ Guardado');cargar()});return true}
  if(t.hasAttribute('data-voz-dueno')){var u=(estado.medios||{}).voz;if(!u)return true;if(!VOZD){VOZD=new Audio()}if(!VOZD.paused&&VOZD.src===u){VOZD.pause();t.textContent='▶ Escuchar su voz';return true}SON.para&&SON.para();VOZD.src=u;VOZD.play();t.textContent='⏸ Pausar';VOZD.onended=function(){t.textContent='▶ Escuchar su voz'};return true}
  if(t.hasAttribute('data-reportar')){if(!confirm('¿Reportar la foto, la voz o el mensaje de bienvenida de este árbol por contenido indebido? Se ocultará mientras lo revisamos.'))return true;
    ['texto','foto','voz','album'].forEach(function(q){api('reportar',{codigo:C.codigo,que:q},true)});toast('🚩 Gracias, lo revisaremos');var b=t.closest('.bienv');if(b)b.remove();var av=$('.av-esc');if(av)av.remove();return true}
  return false}
/* aviso para presumir el árbol en redes al llegar a 5, 10 y 20 mensajes (una vez por meta) */
function presume(r){if(!r.dueno||r.abierto)return;var n=r.regalos.length,meta=n>=20?20:n>=10?10:n>=5?5:0;if(!meta)return;var k='uoarbol_presume_'+C.codigo,ya=0;try{ya=parseInt(localStorage.getItem(k)||'0',10)}catch(e){}if(ya>=meta)return;
  try{localStorage.setItem(k,String(meta))}catch(e){}
  var d=document.createElement('div');d.className='modal ver';d.setAttribute('role','dialog');
  d.innerHTML='<div class="caja-m centro"><div style="font-size:60px">'+(meta>=20?'🌟':meta>=10?'💡':'🎉')+'</div><h3>¡Tu árbol ya tiene '+n+' mensajes!</h3><p style="color:var(--gris);margin:0 0 14px">'+(meta>=20?'Está espectacular. ':meta>=10?'Ya brilla un montón. ':'Va quedando precioso. ')+'Presúmelo en tus historias y estados: mientras más lo compartas, más mensajes te llegan.</p><div class="acciones"><button class="btn btn-oro" data-img="historia">📲 Imagen para historias</button><button class="btn btn-claro" data-compartir>📤 Compartir enlace</button><button class="btn btn-claro" data-cerrar>Ahora no</button></div></div>';
  document.body.appendChild(d);setTimeout(confeti,300);d.addEventListener('click',function(e){if(e.target===d||e.target.closest('[data-img],[data-compartir],[data-cerrar]'))setTimeout(function(){d.remove()},50)})}

/* ---------- Imagen para historias (1080x1920) y publicaciones (1080x1080) ---------- */
function cargaImg(src){return new Promise(function(ok,mal){var i=new Image();i.onload=function(){ok(i)};i.onerror=mal;i.src=src})}
function envuelve(cx,texto,max){var ps=String(texto).split(' '),l=[],a='';ps.forEach(function(p){var t=a?a+' '+p:p;if(cx.measureText(t).width>max&&a){l.push(a);a=p}else{a=t}});if(a)l.push(a);return l}
function diasFaltan(iso){var d=Math.ceil((new Date(iso).getTime()-Date.now())/864e5);return d}
function imagenArbol(r,tipo,fondo){
  var W=1080,H=tipo==='post'?1080:1920,cv=document.createElement('canvas');cv.width=W;cv.height=H;var cx=cv.getContext('2d');
  var claro=fondo==='claro',tinta=claro?'#1d2420':'#ffffff',suave=claro?'#5d6760':'rgba(255,255,255,.78)';
  var fuentes=(document.fonts&&document.fonts.load)?Promise.all([document.fonts.load('italic 900 80px Fraunces'),document.fonts.load('900 80px Fraunces'),document.fonts.load('800 40px Nunito')]).catch(function(){}):Promise.resolve();
  var svg=escenaSVG(r.regalos,{tema:r.tema}),url=URL.createObjectURL(new Blob([svg],{type:'image/svg+xml'}));
  return fuentes.then(function(){return cargaImg(url)}).then(function(img){
    URL.revokeObjectURL(url);
    /* fondo */
    var g=cx.createLinearGradient(0,0,0,H);
    var dd=ESC[r.tema];if(claro){g.addColorStop(0,'#efefe9');g.addColorStop(1,'#d9dbd3')}else if(dd&&dd.img){g.addColorStop(0,dd.img[0]);g.addColorStop(1,dd.img[1])}else{g.addColorStop(0,'#0d2a22');g.addColorStop(.65,'#123a2f');g.addColorStop(1,'#0f3340')}
    cx.fillStyle=g;cx.fillRect(0,0,W,H);
    if(!claro){for(var i=0;i<140;i++){var z=rnd(i+3);cx.fillStyle='rgba(255,255,255,'+(.2+z*.6)+')';cx.beginPath();cx.arc(rnd(i)*W,rnd(i+50)*H,1+z*3.2,0,6.28);cx.fill()}
      var lg=cx.createRadialGradient(W-150,150,10,W-150,150,140);lg.addColorStop(0,'rgba(255,246,200,.35)');lg.addColorStop(1,'rgba(255,246,200,0)');cx.fillStyle=lg;cx.fillRect(W-300,0,300,300);
      cx.fillStyle='#f6ecc4';cx.beginPath();cx.arc(W-150,150,46,0,6.28);cx.fill()}
    var M=90,y=tipo==='post'?110:200;
    /* marca y días */
    cx.fillStyle=tinta;cx.font='italic 700 46px Fraunces, Georgia, serif';cx.textBaseline='alphabetic';cx.fillText('UltraOfertas',M,y);
    var d=diasFaltan(r.abre),dt=r.abierto?'¡Ya se abrió!':(d<=1?'¡Se abre mañana!':'Faltan '+d+' días');
    cx.font='800 34px Nunito, sans-serif';cx.textAlign='right';cx.fillStyle=suave;cx.fillText(dt,W-M-(claro?0:150),y);cx.textAlign='left';
    /* título */
    var tam=tipo==='post'?80:128;cx.fillStyle=tinta;cx.font='italic 900 '+tam+'px Fraunces, Georgia, serif';
    var lin=[tituloDe(r)].concat(envuelve(cx,r.nombre,W-2*M));y+=tipo==='post'?100:190;lin.slice(0,3).forEach(function(t,i){cx.fillText(t,M,y+i*tam*1.02)});y+=(Math.min(3,lin.length)-1)*tam*1.02;
    /* árbol */
    var ah=tipo==='post'?360:900,aw=ah*400/440;cx.drawImage(img,(W-aw)/2,y+(tipo==='post'?10:40),aw,ah);y+=ah+(tipo==='post'?20:70);
    /* regalos y fecha */
    var n=r.regalos.length,t1=n===0?'Todavía no hay mensajes.':(n===1?'Ya tiene 1 mensaje.':'Ya tiene '+n+' mensajes.');
    var ft=tipo==='post'?54:70;cx.fillStyle=tinta;cx.font='700 '+ft+'px Fraunces, Georgia, serif';cx.fillText(t1,M,y);
    cx.font='italic 700 '+ft+'px Fraunces, Georgia, serif';cx.fillText(r.abierto?'¡Ya se abrieron!':'Se abren el '+r.abre_txt+'.',M,y+ft*1.1);y+=ft*1.1+(tipo==='post'?60:90);
    /* enlace y código */
    cx.font='800 '+(tipo==='post'?32:38)+'px Nunito, sans-serif';cx.fillStyle=suave;cx.fillText('Déjame un mensaje secreto aquí:',M,y);y+=tipo==='post'?28:36;
    var link=String(r.url||'').replace(/^https?:\/\//,'').replace(/\/$/,''),fz=tipo==='post'?40:48;cx.font='900 '+fz+'px Nunito, sans-serif';
    var pw=cx.measureText(link).width+70,ph=fz+44;cx.save();cx.setLineDash([12,9]);cx.lineWidth=4;cx.strokeStyle=claro?'#7d857e':'rgba(255,255,255,.75)';cx.fillStyle=claro?'rgba(255,255,255,.55)':'rgba(255,255,255,.08)';
    cx.beginPath();if(cx.roundRect){cx.roundRect(M,y,pw,ph,ph/2)}else{cx.rect(M,y,pw,ph)}cx.fill();cx.stroke();cx.restore();
    cx.fillStyle=tinta;cx.fillText(link,M+35,y+ph/2+fz*.36);y+=ph+(tipo==='post'?34:46);
    cx.font='700 '+(tipo==='post'?28:34)+'px Nunito, sans-serif';cx.fillStyle=suave;cx.fillText('o entra a '+String(C.base||'').replace(/^https?:\/\//,'').replace(/\/$/,'')+' y escribe el código '+String(C.codigo||'').toUpperCase(),M,y);
    return new Promise(function(ok){cv.toBlob(function(b){ok(b)},'image/png')});
  });
}
/* v29: textos para compartir personalizados por tipo y evento; en árboles privados, la contraseña (solo en mensajes privados, nunca en redes públicas) */
function pwK(){return 'uoarbol_pw_'+C.codigo}
/* v32: la contraseña vive solo en esta pestaña (sessionStorage) y se borra de lo que guardaron versiones anteriores */
try{Object.keys(localStorage).forEach(function(k){if(/^uoarbol_pw_[a-z0-9]{6}$/.test(k))localStorage.removeItem(k)})}catch(e){}
function pwLee(){try{return sessionStorage.getItem(pwK())||''}catch(e){return ''}}
function pwGuarda(p){try{if(p)sessionStorage.setItem(pwK(),p)}catch(e){}}
function pwIncluye(){try{return localStorage.getItem(pwK()+'_inc')!=='0'}catch(e){return true}}
function textoBase(r){var n=r.nombre,ab=r.abierto,f=r.abre_txt,cuando=function(pre){return ab?'':(pre||'; lo abro el ')+f},oc=r.ocasion;
  if(r.tipo==='recuerdo')return '🕯️ Hicimos un árbol en memoria de '+n+' para recordarle con todo nuestro cariño. Si quieres, déjale un mensaje, un recuerdo o una foto. Gracias por acompañarnos 🤍';
  if(r.tipo==='bebe')return '👶💛 ¡Hola! Te invitamos al árbol de '+n+', la nueva alegría de nuestra familia. Es un rinconcito donde la familia y los amigos más cercanos le dejan mensajes, buenos deseos y recuerdos para que los lea cuando crezca. Nos encantaría que le dejaras unas palabras'+cuando('; los abrimos el ')+'. ¡Con mucho cariño te lo agradecemos! 🤍';
  if(oc==='bautizo'){var bz=r.boda||{};return '🕊️ ¡El bautizo de '+(bz.n1||n)+'! Déjale una bendición y, si quieres, una foto o un video de la fiesta: se la guardaremos con mucho cariño para cuando crezca. 🤍'}
  if(oc==='comunion'){var bz=r.boda||{};return '⛪ ¡Mi primera comunión! Este es el árbol de mi fiesta, '+(bz.n1||n)+'. Déjame un mensaje bonito y, si quieres, una foto o un video: los voy a leer con muchísimo cariño. 🤍'}
  if(oc==='revela'){var bz=r.boda||{};return '🎈 ¿Niño o niña? Este es el árbol de nuestro bebé, de '+(bz.n1&&bz.n2?bz.n1+' y '+bz.n2:(bz.n1||n))+'. Déjanos tu apuesta y un mensaje para el bebé, con foto o video si quieres. 💙💗'}
  if(oc==='aniversario'){var bz=r.boda||{};return '💞 ¡Nuestro aniversario! Este es el árbol de '+(bz.n1&&bz.n2?bz.n1+' y '+bz.n2:n)+'. Déjanos un mensaje bonito y, si quieres, una foto o un video de la fiesta. 💞'}
  if(oc==='bshower'){var bb=r.boda||{},nb=bb.n1&&bb.n2?bb.n1+' y '+bb.n2:(bb.n1||n);return '🍼 ¡Nuestro baby shower! Este es el árbol de nuestro bebé, de '+nb+'. Déjale un mensaje bonito y, si quieres, una foto o un video del baby shower: lo vamos a guardar con muchísimo cariño. 💙'}
  if(oc==='xv'){var bx=r.boda||{},nx=bx.n1||n;return '👑 ¡Mis XV años! Este es el árbol de mi fiesta, '+nx+'. Déjame un mensaje bonito y, si quieres, una foto o un video de la fiesta: los voy a leer con muchísimo cariño'+(ab?'':' al terminar la celebración')+'. 💜'}
  if(oc==='boda'){var b=r.boda||{},ns=b.n1&&b.n2?b.n1+' y '+b.n2:n;return '💍 ¡Nos casamos! Este es el árbol de nuestra boda, '+ns+'. Déjanos un mensaje bonito y, si quieres, una foto de la fiesta: los vamos a leer con muchísimo cariño'+(ab?'':' al terminar la celebración')+'. ¡Gracias por ser parte de nuestro día! 💛'}
  if(r.tipo==='familia')return '👨‍👩‍👧 Este es el árbol de '+(/^familia\b/i.test(n)?'la ':'')+n+'. Si eres de la familia o nos conoces, déjanos un mensaje o tus buenos deseos para toda la familia'+cuando('; lo abrimos todos juntos el ')+'. ¡Gracias! 💛';
  if(r.tipo==='pareja')return '💑 Este es el árbol de '+n+'. Déjanos un mensaje bonito'+cuando('; lo abrimos juntos el ')+'. ¡Gracias por querernos! 💌';
  var T={navidad:'🎄 ¡Feliz Navidad! Déjame un mensaje secreto en mi árbol'+cuando()+' 🎁',anionuevo:'🎆 Quiero empezar el año con tus buenos deseos. Déjame un mensaje secreto'+cuando()+' ✨',reyes:'👑 ¡Ya vienen los Reyes! Déjame un mensaje secreto'+cuando()+' 🎁',cumple:'🎂 ¡Se acerca mi cumpleaños! Déjame un mensaje secreto'+cuando(' para que lo lea el ')+' 🎈',amor:'💌 Por el Día del Amor y la Amistad, déjame un mensaje secreto'+cuando()+' 💕',mama:'💐 Déjame un mensaje bonito por el Día de las Madres'+cuando()+' 🌷',nino:'🧒 ¡Ya viene el Día del Niño! Déjame un mensaje secreto'+cuando()+' 🎈',papa:'👔 Déjame un mensaje bonito por el Día del Padre'+cuando()+' 💙',grad:'🎓 ¡Me gradúo! Déjame un mensaje secreto'+cuando()+' 🎉',fecha:'🎁 Déjame un mensaje secreto en mi árbol'+cuando()+'.'};
  return (T[oc]||T.fecha)+' — '+n}
function textoCompartir(r,priv){var t=textoBase(r)+'\n👉 '+r.url;
  if(r.privado){var pw=pwLee();if(priv!==false&&pw&&pwIncluye())t+='\n\n🔒 Es un árbol privado. Tu contraseña de acceso es: *'+pw+'*\nEs solo para familia y amigos cercanos: por favor no la compartas con nadie más.';else t+='\n🔒 Es privado: '+(r.tipo==='yo'?'pídeme':'pídenos')+' la contraseña.'}
  return t}
function textoCompartir0(r){var d=diasFaltan(r.abre);return evDe(r).e+' Déjame un mensaje secreto'+(esArbol(r.tema)?' en mi árbol':'')+(r.abierto?'':', lo abro el '+r.abre_txt)+'. '+r.url+' 🎁'}
function panelCompartir(r){
  var u=encodeURIComponent(r.url),t=encodeURIComponent(textoCompartir(r,false)),tw=encodeURIComponent(textoCompartir(r));
  return '<section class="secc" id="compartir" style="padding-bottom:0"><div class="wrap"><div class="panel panel-comp"><h3>📣 Compártelo en todas tus redes</h3>'+
  '<p style="margin:0 0 12px">Mientras más lo compartas, más regalos recibes. Descarga tu imagen para historias o publicaciones: lleva tu nombre, tu enlace y tu código.</p>'+
  '<div class="comp-grid"><div class="comp-prev"><img id="img-prev" alt="Vista previa de tu imagen para historias"><div class="fondos"><button class="chip activo" data-fondo="noche">🌙 Noche</button><button class="chip" data-fondo="claro">☁️ Claro</button></div></div>'+
  '<div class="comp-acc"><p class="comp-t">Descarga y compártelas:</p><button class="btn btn-oro btn-2l" data-img="historia">📲 Descargar imagen para historias<small>Vertical, para Instagram, Facebook y WhatsApp</small></button><button class="btn btn-oro btn-2l" data-img="post">🖼️ Descargar imagen para publicación<small>Cuadrada, para tu muro o feed</small></button>'+
  '<button class="btn btn-oro btn-2l" data-qr>🔳 Descargar código QR para imprimir<small>Para mesas, invitaciones o pegarlo en la entrada</small></button><p class="comp-t">O manda tu enlace:</p><button class="btn btn-claro" data-copiar-texto>📋 Copiar texto con enlace</button><button class="btn btn-claro" data-copiar="#lk-pub2">🔗 Copiar solo el enlace</button><input readonly id="lk-pub2" class="oculto" value="'+esc(r.url)+'">'+
  (r.privado?'<div class="pw-c"><label><input type="checkbox" id="pw-inc"'+(pwIncluye()?' checked':'')+'> Incluir la contraseña en el mensaje (solo WhatsApp, Telegram y «Copiar texto»; nunca en redes públicas)</label><input id="pw-txt" maxlength="40" autocomplete="off" placeholder="Escribe la contraseña de tu árbol" value="'+esc(pwLee())+'"></div>':'')+'<div class="tx-prev" id="tx-prev">'+esc(textoCompartir(r)).replace(/\n/g,'<br>')+'</div>'+'<div class="redes"><a class="red wa" target="_blank" rel="noopener" href="https://wa.me/?text='+tw+'">WhatsApp</a><a class="red fb" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u='+u+'">Facebook</a><a class="red x" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text='+t+'">X</a><a class="red tg" target="_blank" rel="noopener" href="https://t.me/share/url?url='+u+'&text='+encodeURIComponent(textoCompartir(r).replace('\n👉 '+r.url,''))+'">Telegram</a><a class="red th" target="_blank" rel="noopener" href="https://www.threads.net/intent/post?text='+t+'">Threads</a><a class="red ms" href="fb-messenger://share/?link='+u+'">Messenger</a><a class="red sms" href="sms:?&body='+t+'">SMS</a><a class="red mail" href="mailto:?subject='+encodeURIComponent('Déjame un mensaje secreto '+evDe(r).e)+'&body='+t+'">Correo</a></div></div></div>'+
  '<div class="tips"><b>Tips:</b> en historias de Instagram y Facebook pon el <b>sticker de «Enlace»</b> y pega tu link. En WhatsApp, pega el texto con enlace al subir la imagen. En TikTok o publicaciones, pon el link en tu perfil o di tu código: <b>'+esc(String(C.codigo).toUpperCase())+'</b>.</div></div></div></section>';
}
function compartirRefresca(){var r=estado;if(!r)return;var p=$('#tx-prev');if(p)p.innerHTML=esc(textoCompartir(r)).replace(/\n/g,'<br>');var w=document.querySelector('.redes .wa');if(w)w.href='https://wa.me/?text='+encodeURIComponent(textoCompartir(r));var tg=document.querySelector('.redes .tg');if(tg)tg.href='https://t.me/share/url?url='+encodeURIComponent(r.url)+'&text='+encodeURIComponent(textoCompartir(r).replace('\n👉 '+r.url,''))}
document.addEventListener('input',function(e){if(e.target&&e.target.id==='pw-txt'){try{var v=e.target.value.trim();if(v)sessionStorage.setItem(pwK(),v);else sessionStorage.removeItem(pwK())}catch(_){}compartirRefresca()}});
document.addEventListener('change',function(e){if(e.target&&e.target.id==='pw-inc'){try{localStorage.setItem(pwK()+'_inc',e.target.checked?'1':'0')}catch(_){}compartirRefresca()}});
function compartirImagen(tipo,fondo){
  var r=estado;toast('Preparando tu imagen…');
  return imagenArbol(r,tipo,fondo).then(function(b){
    var nom='arbol-'+C.codigo+'-'+tipo+'.png',f=null;try{f=new File([b],nom,{type:'image/png'})}catch(e){}
    if(f&&navigator.canShare&&navigator.canShare({files:[f]})){
      try{navigator.clipboard&&navigator.clipboard.writeText(textoCompartir(r,false))}catch(e){}
      return navigator.share({files:[f],text:textoCompartir(r,false)}).then(function(){toast('¡Listo! El texto con tu enlace quedó copiado para pegarlo')}).catch(function(){})}
    var a=document.createElement('a');a.href=URL.createObjectURL(b);a.download=nom;document.body.appendChild(a);a.click();setTimeout(function(){URL.revokeObjectURL(a.href);a.remove()},2000);toast('📥 Imagen descargada');
  }).catch(function(){toast('No se pudo crear la imagen en este navegador')});
}
function previewCompartir(fondo){var im=$('#img-prev');if(!im||!estado)return;imagenArbol(estado,'historia',fondo).then(function(b){var u=URL.createObjectURL(b);im.onload=function(){setTimeout(function(){URL.revokeObjectURL(u)},1000)};im.src=u}).catch(function(){})}

/* ---------- Dueño: estilos, pista diaria, avisos, abrir uno por uno ---------- */
function temasHTML(r){var ev=evDe(r),d=ev.d.slice();if(d.indexOf(r.tema)<0&&TEMAS[r.tema])d.unshift(r.tema);return '<div class="disenos">'+d.map(function(k){return disenoBtn(k,(r.tema||ev.d[0])===k,'data-tema')}).join('')+'</div>'+(TEMAS[r.tema]?'<p style="margin:10px 0 6px;font-weight:800;font-size:14.5px">🎨 Color del árbol</p>'+acolHTML(estiloDe(r).ac||'','data-ac-a')+adornosHTML(adDe(r),'a-'):'')}
function disenoBtn(k,on,attr){var d=disenoDe(k),bg=ESC[k]?ESC[k].bg:'linear-gradient(170deg,#0d2a22,#123a2f)';return '<button type="button" class="diseno'+(on?' activo':'')+'" '+attr+'="'+k+'" style="background:'+bg+'"><i class="mini">'+escenaSVG(muestra(8),{tema:k,sinBolas:0})+'</i><span>'+esc(d.n)+'</span></button>'}
function musicasHTML(ev,sel,attr){return ev.m.map(function(k){return '<span class="chip mus'+(sel===k?' activo':'')+'"><b '+attr+'="'+k+'" style="cursor:pointer">🎵 '+esc(CANCIONES[k].n)+'</b><button type="button" class="oir" data-oir="'+k+'">▶ Escuchar</button></span>'}).join('')+'<span class="chip mus'+(sel==='no'?' activo':'')+'"><b '+attr+'="no" style="cursor:pointer">🔇 Sin música</b></span>'}
function nivelHTML(r){var n=r.regalos.length,nv=nivelDe(n),sig=nv===1?5:nv===2?10:nv===3?20:0,nom=(esArbol(r.tema)?['','🌱 Arbolito','✨ Árbol nevado','💡 Árbol brillante','🌟 Árbol de estrella']:['','🌱 Comenzando','✨ Bonito','💡 Brillante','🌟 Espectacular'])[nv];
  return '<div class="nivel"><b>Nivel '+nv+' · '+nom+'</b>'+(sig?'<div class="barra-n"><i style="width:'+Math.round(n*100/sig)+'%"></i></div><small>'+(sig-n)+' '+(sig-n===1?'mensaje más':'mensajes más')+' para el nivel '+(nv+1)+'</small>':'<small>¡Nivel máximo! Brilla con todo.</small>')+'</div>'}
function revisaNuevos(r){
  if(!r.dueno)return 0;var k='uoarbol_vistos_'+C.codigo,antes=-1;try{antes=parseInt(localStorage.getItem(k),10)}catch(e){}
  try{localStorage.setItem(k,String(r.regalos.length))}catch(e){}
  if(isNaN(antes)||antes<0)return 0;return Math.max(0,r.regalos.length-antes);
}
function pistaHoy(){
  var k='uoarbol_pista_'+C.codigo,hoy=new Date().toISOString().slice(0,10),ya='';try{ya=localStorage.getItem(k)||''}catch(e){}
  if(ya.indexOf(hoy+'|')===0){return Promise.resolve({ok:true,pista:ya.slice(11),repetida:true})}
  return api('pista',{codigo:C.codigo,clave:clave}).then(function(x){if(x.ok){try{localStorage.setItem(k,hoy+'|'+x.pista)}catch(e){}}return x});
}
function abrirUnoPorUno(){
  var r=estado,lista=r.regalos.slice(),i=0,m=$('#m-abrir'),k='uoarbol_abiertos_'+C.codigo;
  function paso(){
    var c=m.querySelector('.caja-m');
    if(i>=lista.length){c.innerHTML='<div class="centro"><div style="font-size:64px">🎉</div><h3>¡Abriste tus '+lista.length+' regalos!</h3><p style="color:var(--gris)">Gracias a todos los que te dejaron un mensaje. Comparte tu árbol para que más gente cree el suyo.</p><div class="acciones"><button class="btn btn-claro" data-cerrar>Ver todos los mensajes</button><button class="btn btn-oro" data-img="historia">📲 Imagen para historias</button></div></div>';try{localStorage.setItem(k,'1')}catch(e){}confeti();return}
    var g=lista[i],col=colDe(g);
    c.innerHTML='<p class="centro" style="margin:0 0 6px;color:var(--gris);font-weight:800">Regalo '+(i+1)+' de '+lista.length+'</p><div class="desenvuelve" id="dsv" role="button" tabindex="0"><div class="caja-g" style="--c:'+col+'"><span class="tapa-g"></span><span class="emo">'+esc(g.emoji||'🎁')+'</span></div><p class="toca">Toca para abrirlo</p></div><div class="msj-g oculto"><p>'+esc(g.mensaje||'')+'</p><div class="de">— '+esc(g.de||'')+'</div>'+mediosMsjHTML(g)+'</div><div class="acciones"><button class="btn btn-claro" data-cerrar>Después</button><button class="btn btn-oro oculto" id="sig">'+(i+1<lista.length?'Siguiente regalo →':'Terminar 🎉')+'</button></div>';
    var d=$('#dsv');cargaMedios(c);function abre(){if(d.classList.contains('abierto'))return;d.classList.add('abierto');SON.cascabel();setTimeout(function(){c.querySelector('.msj-g').classList.remove('oculto');$('#sig').classList.remove('oculto')},650)}
    d.addEventListener('click',abre);d.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();abre()}});
    $('#sig').addEventListener('click',function(){i++;paso()});
  }
  m.classList.add('ver');paso();
}
function actividadHTML(){return '<p class="actividad" id="actividad"></p>'}
function cargaActividad(){api('actividad',{}).then(function(x){var el=$('#actividad');if(!el||!x.ok)return;var t=[];if(x.arboles_hoy>0)t.push('🎄 '+x.arboles_hoy.toLocaleString('es-MX')+' '+(x.arboles_hoy===1?'árbol creado':'árboles creados')+' hoy');if(x.regalos_hoy>0)t.push('🎁 '+x.regalos_hoy.toLocaleString('es-MX')+' '+(x.regalos_hoy===1?'mensaje dejado':'mensajes dejados')+' hoy');if(t.length)el.textContent=t.join(' · ')})}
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
    api('ideas',{tope:r.tope,tema:r.tipo==='bebe'?'bebe':(r.tipo==='pareja'&&r.ocasion!=='boda'?'pareja':r.ocasion)}).then(function(x){var el=$('#ideas');if(el&&x.ok)el.innerHTML=x.ideas.map(function(i){return '<a class="idea" href="'+esc(i.u)+'"><img loading="lazy" src="'+esc(i.img)+'" alt=""><div>'+esc(i.t)+'<b>'+dinero(i.p)+'<i>-'+i.d+'%</i></b></div></a>'}).join('')});
    if(r.amigo_arbol){api('ver',{codigo:r.amigo_arbol}).then(function(v){var el=$('#lista-amigo');if(!el||!v.ok)return;if(!v.deseos.length){el.innerHTML='<div class="vacio">'+esc(r.amigo)+' todavía no agrega deseos a su lista.</div>';return}
      el.innerHTML='<div class="deseos">'+v.deseos.map(function(d){return '<div class="deseo"><div class="im">'+(d.img?'<img loading="lazy" src="'+esc(d.img)+'" alt="">':'<span>🎁</span>')+'</div><div class="cu"><h3 title="'+esc(d.tc||d.titulo)+'">'+esc(d.titulo)+'</h3>'+(d.precio>0?'<div class="pr">'+dinero(d.precio)+'</div>':'')+'<div class="ti">en '+esc(d.tienda)+'</div><div class="bt"><a class="btn btn-oro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Regalar esto</a></div></div></div>'}).join('')+'</div>'})}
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
function patroHTML(r){var p=r.patro;if(!p||!p.m)return '';return '<div class="patro"><a href="'+esc(p.u)+'" target="_blank" rel="sponsored nofollow noopener">'+esc(p.t)+' '+(p.l?'<img src="'+esc(p.l)+'" alt="" loading="lazy">':'')+'<b>'+esc(p.m)+'</b></a><span class="patro-pub">Publicidad</span></div>'}
var TIPOS=[['yo','🙋 Para mí','solo tú lees los mensajes'],['familia','👨‍👩‍👧 Para mi familia','todos leen los mensajes'],['pareja','💑 Para una pareja','boda, aniversario…'],['bebe','👶 Para mi bebé','privado con contraseña'],['recuerdo','🕯️ En memoria','para recordar a alguien']];
function quienLee(r){return r.tipo==='recuerdo'?'lo podrán leer su familia y quienes entren a este árbol':r.tipo==='familia'?'lo leerán todos los que entren a este árbol familiar':(r.tipo==='pareja'?'solo '+esc(r.nombre)+' lo podrán leer':'solo '+esc(r.nombre)+' lo podrá leer')}
document.addEventListener('change',function(e){if(!e.target||e.target.name!=='tipo')return;var v=e.target.value,l=$('#c-nombre-l'),n=$('#c-nombre'),p=$('#c-priv'),w=$('#c-pw-w');
  var T={yo:['¿De quién es el árbol?','Ej. Ana'],familia:['Nombre de la familia','Ej. Familia Pérez'],pareja:['Nombres de la pareja','Ej. Ana y Luis'],bebe:['Nombre del bebé','Ej. Mateo'],recuerdo:['Nombre de la persona','Ej. Abuelita Rosa']}[v];
  var rec=v==='recuerdo',ew=$('#c-ev-w');if(ew)ew.classList.toggle('oculto',rec);['#c-tope','#c-correo'].forEach(function(s){var x=$(s);if(x&&x.closest('.campo'))x.closest('.campo').classList.toggle('oculto',rec)});var aw=$('#c-acepto-w');if(aw&&rec)aw.classList.add('oculto');
  var om=$('#oc-memoria');if(om){if(rec&&!om.checked){om.checked=true;om.dispatchEvent(new Event('change',{bubbles:true}))}else if(!rec&&om.checked){var f=$('#oc-navidad');f.checked=true;f.dispatchEvent(new Event('change',{bubbles:true}))}}if(l){l.textContent=T[0];n.placeholder=T[1]}
  if(p){if(v==='bebe'){p.checked=true;p.disabled=true;if(w)w.classList.remove('oculto')}else if(p.disabled){p.disabled=false;p.checked=false;if(w)w.classList.add('oculto')}}});
function rolesL(){return [['papa','Papá'],['mama','Mamá'],['abuela','Abuela'],['abuelo','Abuelo'],['tia','Tía'],['tio','Tío'],['madrina','Madrina'],['padrino','Padrino'],['otro','Otro familiar']]}function rolTxt(k){var ROLES=rolesL();for(var i=0;i<ROLES.length;i++)if(ROLES[i][0]===k)return ROLES[i][1];return ''}
function rolSel(id,v){return '<select id="'+id+'"><option value="">Elige…</option>'+rolesL().map(function(x){return '<option value="'+x[0]+'"'+(x[0]===v?' selected':'')+'>'+x[1]+'</option>'}).join('')+'</select>'}
function coDuenoHTML(r){if(r.tipo!=='pareja'&&r.tipo!=='familia'&&r.tipo!=='recuerdo'&&r.tipo!=='bebe')return '';var rol=(r.estilo&&r.estilo.rol)||'',beb=r.tipo==='bebe';
  if(!r.principal)return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="dueno-co">👥 Eres co-dueño(a) de este árbol: puedes leer los mensajes cuando se abra, personalizarlo y compartirlo.'+(rol?' Lo creó: <b>'+esc(rolTxt(rol))+'</b>.':'')+'</div></div></section>';
  var par=r.tipo==='pareja',L=r.codue||[];
  if(beb){var hb='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel" id="p-co" style="background:#fff8ec;border-color:#f1dcb0"><h3>👶 Comparte el control con mamá, papá o la familia</h3><div class="fila" style="align-items:center;gap:8px;margin:0 0 10px"><span style="font-weight:700">Tú eres:</span>'+rolSel('rol-sel',rol)+'</div><p style="margin:0 0 10px">Crea una invitación con el nombre de la persona (por ejemplo, Mamá). Con su propio enlace entra sin contraseña, lee todos los mensajes, ve el álbum completo y puede subir fotos.</p>';
    if(L.length)hb+='<div class="co-lista">'+L.map(function(c){return '<div class="co-it"><span>👤 <b>'+esc(c.n)+'</b> <small style="color:var(--gris)">desde '+esc(c.c)+'</small></span><button class="btn btn-claro btn-sm" data-co-quitar="'+c.id+'">Quitar acceso</button></div>'}).join('')+'</div>';
    if(L.length<5)hb+='<div class="fila" style="margin-top:8px"><input id="co-n" maxlength="30" placeholder="Nombre (ej. Mamá)"><button class="btn btn-pino btn-sm" data-co-crear>Crear invitación</button></div>';
    return hb+'<div id="co-inv"></div><div class="err" id="co-err"></div><p style="margin:10px 0 0;font-size:13.5px;color:var(--gris)">El enlace es personal: no lo publiques. Si le quitas el acceso, su enlace deja de servir y el tuyo sigue igual.</p></div></div></section>'}
  var h='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel" id="p-co" style="background:#fff4f6;border-color:#f3c9d3"><h3>'+(par?'💑 Invita a tu pareja como dueña(o)':'👥 Co-dueños (opcional)')+'</h3><p style="margin:0 0 10px">'+(par?'Crea una invitación para tu pareja: con su propio enlace podrá leer los mensajes cuando se abra, personalizar el árbol y compartirlo en sus redes.':'Si quieres que alguien más lo administre contigo (cambiar diseño, fecha o contraseña), crea su invitación. Para que la familia y sus conocidos dejen y lean mensajes no hace falta: usa «Compartir».')+'</p>';
  if(L.length)h+='<div class="co-lista">'+L.map(function(c){return '<div class="co-it"><span>👤 <b>'+esc(c.n)+'</b> <small style="color:var(--gris)">desde '+esc(c.c)+'</small></span><button class="btn btn-claro btn-sm" data-co-quitar="'+c.id+'">Quitar acceso</button></div>'}).join('')+'</div>';
  if(L.length<5)h+='<div class="fila" style="margin-top:8px"><input id="co-n" maxlength="30" placeholder="'+(par?'Nombre de tu pareja':'Nombre (ej. Mamá)')+'"><button class="btn btn-pino btn-sm" data-co-crear>Crear invitación</button></div>';
  return h+'<div id="co-inv"></div><div class="err" id="co-err"></div><p style="margin:10px 0 0;font-size:13.5px;color:var(--gris)">Cada persona tiene su propio enlace. Si le quitas el acceso, su enlace deja de servir y el tuyo sigue igual.</p></div></div></section>'}
document.addEventListener('change',function(e){if(e.target&&e.target.id==='rol-sel'&&e.target.value&&estado){api('rol',{codigo:C.codigo,clave:clave,rol:e.target.value},true).then(function(x){if(x.ok){estado.estilo=estado.estilo||{};estado.estilo.rol=e.target.value;toast('Listo: '+rolTxt(e.target.value))}else toast(x.error||'No se pudo')})}
  if(e.target&&e.target.name==='tipo'){var w=$('#c-rol-w');if(w)w.classList.toggle('oculto',e.target.value!=='bebe')}});
document.addEventListener('click',function(e){var b=e.target.closest('[data-co-crear],[data-co-quitar]');if(!b||!estado)return;e.preventDefault();var r=estado;
  if(b.hasAttribute('data-co-quitar')){b.disabled=true;api('codueno',{codigo:C.codigo,clave:clave,acc:'quitar',id:b.getAttribute('data-co-quitar')},true).then(function(x){if(x.ok){toast('Acceso quitado');cargar()}else{b.disabled=false;$('#co-err').textContent=x.error||'No se pudo.'}});return}
  var n=($('#co-n')||{}).value||'';n=n.trim();if(!n){$('#co-err').textContent='Escribe el nombre de la persona.';return}b.disabled=true;$('#co-err').textContent='';
  api('codueno',{codigo:C.codigo,clave:clave,acc:'agregar',nombre:n},true).then(function(x){b.disabled=false;if(!x.ok){$('#co-err').textContent=x.error||'No se pudo.';return}
    var lk=r.url+'#k='+x.clave,t=(r.tipo==='pareja'?'💑 Creé nuestro árbol de mensajes «'+r.nombre+'». Con este enlace también eres dueño(a): podrás leer los mensajes cuando se abra, personalizarlo y compartirlo en tus redes.':'👥 Te hice co-dueño(a) del árbol «'+r.nombre+'»: con este enlace puedes administrarlo conmigo.')+' Es solo para ti, no lo reenvíes: '+lk;
    $('#co-n').value='';$('#co-inv').innerHTML='<div class="co-ok"><p style="margin:0 0 8px">✅ Invitación para <b>'+esc(n)+'</b> lista. Mándasela ahora: por seguridad este enlace solo se muestra esta vez (si se pierde, quita el acceso y crea otra).</p><div class="acciones" style="justify-content:flex-start;margin:0"><a class="btn btn-wa btn-sm" href="https://wa.me/?text='+encodeURIComponent(t)+'" target="_blank" rel="noopener">Mandar por WhatsApp</a><button class="btn btn-claro btn-sm" data-copiar-inv="'+esc(t)+'">Copiar invitación</button></div></div>'})});
function coDuenoHTMLviejo(r){if(r.tipo!=='pareja'&&r.tipo!=='familia')return '';var lk=r.url+'#k='+clave,par=r.tipo==='pareja';
  var t=(par?'💑 Creé nuestro árbol de mensajes «'+r.nombre+'». Con este enlace también eres dueño(a): puedes leer los mensajes cuando se abra, personalizarlo y compartirlo en tus redes. ':'👨‍👩‍👧 Creé el árbol de la familia «'+r.nombre+'». Con este enlace también lo administras: puedes personalizarlo, ocultar mensajes y compartirlo. ')+'Es solo para ti, no lo reenvíes: '+lk;
  return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel" style="background:#fff4f6;border-color:#f3c9d3"><h3>'+(par?'💑 Invita a tu pareja como dueña(o)':'👨‍👩‍👧 Invita a quien quieras que lo administre contigo')+'</h3><p style="margin:0 0 10px">'+(par?'Mándale este enlace de dueño a tu pareja: así los dos leen los mensajes cuando se abra, lo personalizan y lo comparten en sus redes.':'Mándale este enlace de dueño a otro adulto de la familia (por ejemplo, tu pareja o tus papás) para que lo administre contigo. Para que la familia y sus conocidos dejen mensajes, usa el enlace normal de «Compartir»: '+(r.privado?'con la contraseña, ':'')+'todos los que entren leerán los mensajes cuando se abra.')+'</p>'+
  '<div class="acciones" style="justify-content:flex-start"><a class="btn btn-wa btn-sm" href="https://wa.me/?text='+encodeURIComponent(t)+'" target="_blank" rel="noopener">Mandar por WhatsApp</a><button class="btn btn-claro btn-sm" data-copiar-inv="'+esc(t)+'">Copiar invitación</button></div><p style="margin:10px 0 0;font-size:13.5px;color:var(--gris)">Ojo: es el mismo enlace de dueño que el tuyo; dáselo solo a quien confíes.</p></div></div></section>'}
document.addEventListener('click',function(e){var b=e.target.closest('[data-copiar-inv]');if(!b)return;var tx=b.getAttribute('data-copiar-inv');try{navigator.clipboard.writeText(tx).then(function(){toast('📋 Invitación copiada')},function(){prompt('Copia la invitación:',tx)})}catch(x){prompt('Copia la invitación:',tx)}});
function accDe(){if(window.UOACC)return window.UOACC;try{return localStorage.getItem('uoarbol_acc_'+C.codigo)||''}catch(e){return ''}}
function candado(info){info=info||{};window.UOACC='';try{localStorage.removeItem('uoarbol_acc_'+C.codigo)}catch(e){}
  var nom=String(info.nombre||'').trim(),bebe=info.tipo==='bebe',qn=nom?'<b>'+esc(nom)+'</b>':'esta persona';
  app.innerHTML='<section class="hero"><div class="wrap centro" style="padding-top:30px;padding-bottom:40px"><div style="font-size:56px;line-height:1">🔒</div><h1>'+(nom?(bebe?'El árbol de <em>'+esc(nom)+'</em>':'El árbol de <em>'+esc(nom)+'</em>'):'Árbol <em>privado</em>')+'</h1>'+
  '<p class="lead" style="margin:0 auto 10px;max-width:560px">'+(bebe?'Aquí la familia de '+qn+' guarda su álbum de fotos, los mensajes de cariño que le dejan y su lista de regalos.':'Aquí '+qn+' guarda los mensajes, fotos y regalos que le dejan sus seres queridos.')+' Es un árbol <b>privado</b>: solo pueden entrar las personas que tienen la contraseña.</p>'+
  '<p style="margin:0 auto 20px;max-width:560px;opacity:.9">🔑 Si ya tienes tu contraseña de acceso, escríbela abajo y toca <b>Entrar</b>.</p>'+
  '<div class="panel" style="max-width:380px;margin:0 auto;text-align:left;color:#1d2b24"><label class="campo"><span>Contraseña de acceso</span><span style="display:flex;gap:6px;align-items:stretch"><input id="pv-pw" type="password" autocomplete="current-password" maxlength="40" style="flex:1"><button type="button" class="btn btn-claro btn-sm" id="pv-ver" aria-label="Mostrar contraseña" style="white-space:nowrap">👁️ Ver</button></span></label><div class="err" id="pv-err"></div><button class="btn btn-rojo" id="pv-ok" style="width:100%">Entrar</button></div>'+
  '<div class="panel" style="max-width:380px;margin:16px auto 0;text-align:left;color:#1d2b24"><h3 style="margin:0 0 6px;font-size:17px">¿No tienes la contraseña?</h3><p style="margin:0 0 10px;font-size:14.5px">Si conoces a '+(bebe?'la familia de '+qn:qn)+', pídesela directamente a quien te compartió el enlace.'+(info.pedir?' También puedes dejarle tus datos aquí y le avisamos por correo para que te contacte. <b>Nunca enviamos la contraseña</b>: la decide la familia.':'')+'</p>'+
  (info.pedir?'<div id="pa-f"><label class="campo"><span>Tu nombre</span><input id="pa-n" maxlength="60" placeholder="Ej. Juan Pérez"></label><label class="campo"><span>¿Cómo te contactan? (WhatsApp o correo)</span><input id="pa-c" maxlength="100" placeholder="Ej. 998 123 4567"></label><label class="campo"><span>Mensaje (opcional)</span><input id="pa-m" maxlength="300" placeholder="Ej. Soy amigo de la familia de la escuela"></label><div class="err" id="pa-err"></div><button class="btn btn-pino btn-sm" id="pa-ok" style="width:100%">Pedir acceso</button></div>':'')+'</div>'+
  '<p style="margin:22px 0 0;font-size:14px;opacity:.85"><a href="'+C.base+'" style="color:#fff">Crea tu propio árbol gratis</a></p></div></section>';
  var ver=$('#pv-ver');if(ver)ver.onclick=function(){var i=$('#pv-pw');var m=i.type==='password';i.type=m?'text':'password';ver.textContent=m?'🙈 Ocultar':'👁️ Ver';ver.setAttribute('aria-label',m?'Ocultar contraseña':'Mostrar contraseña');i.focus()};
  var pa=$('#pa-ok');if(pa)pa.onclick=function(){var n=$('#pa-n').value.trim(),c=$('#pa-c').value.trim(),m=$('#pa-m').value.trim();if(!n||!c){$('#pa-err').textContent='Escribe tu nombre y cómo te pueden contactar.';return}pa.disabled=true;pa.textContent='Enviando…';
    api('pedir_acceso',{codigo:C.codigo,nombre:n,contacto:c,msj:m},true).then(function(r){if(r.ok){$('#pa-f').innerHTML='<p style="margin:0;color:var(--verde,#2f7d55);font-weight:700">✔ Listo. Le avisamos a la familia; si te conocen, te contactarán para darte la contraseña.</p>'}else{pa.disabled=false;pa.textContent='Pedir acceso';$('#pa-err').textContent=r.error||'No se pudo enviar.'}})['catch'](function(){pa.disabled=false;pa.textContent='Pedir acceso';$('#pa-err').textContent='No se pudo enviar. Revisa tu conexión.'})};
  var go=function(){var b=$('#pv-ok'),pw=$('#pv-pw').value;if(!pw){$('#pv-err').textContent='Escribe la contraseña.';return}b.disabled=true;b.textContent='Entrando…';
    api('entrar',{codigo:C.codigo,pw:pw},true).then(function(r){b.disabled=false;b.textContent='Entrar';if(r.ok&&r.acc){window.UOACC=r.acc;try{localStorage.setItem('uoarbol_acc_'+C.codigo,r.acc)}catch(e){}try{document.activeElement&&document.activeElement.blur()}catch(_){}scrollTo(0,0);var cg=cargar();if(cg&&cg.then)cg.then(function(){scrollTo(0,0);setTimeout(function(){scrollTo(0,0)},250)})}else{$('#pv-err').textContent=r.error||'Contraseña incorrecta.'}})};
  $('#pv-ok').addEventListener('click',go);$('#pv-pw').addEventListener('keydown',function(e){if(e.key==='Enter')go()});setTimeout(function(){try{$('#pv-pw').focus()}catch(e){}},300)}
function privHTML(r){var on=!!r.privado,n=r.entradas||0;
  return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel" id="p-priv"><h3>'+(on?'🔒 Tu árbol es privado':'🌐 Tu árbol es público')+'</h3><p style="margin:0 0 10px">'+(on?'Solo entra quien tenga la contraseña. Han entrado <b>'+n+'</b> '+(n===1?'vez':'veces')+' con contraseña. Al compartir por WhatsApp puedes incluir la contraseña en el mensaje, con el aviso de que es solo para familia y amigos cercanos.':'Cualquiera con el enlace puede verlo. Si lo haces privado, solo entra quien tenga la contraseña que tú elijas: ideal para compartir solo con familia y amigos cercanos.')+'</p>'+
  '<div class="fila"><input id="pv-nueva" maxlength="40" autocomplete="off" placeholder="'+(on?'Nueva contraseña':'Elige una contraseña')+'"><button class="btn btn-pino btn-sm" data-priv="1">'+(on?'Cambiar':'🔒 Hacer privado')+'</button></div>'+
  (on?'<p style="margin:10px 0 0;font-size:14px;color:var(--gris)">Si cambias la contraseña, todos tendrán que escribir la nueva. <a href="#" data-priv="0" style="font-weight:800;color:var(--pino)">Hacerlo público</a></p>':'')+'<div class="err" id="pv-err2"></div></div></div></section>'}
document.addEventListener('click',function(e){var b=e.target.closest('[data-priv]');if(!b||!estado)return;e.preventDefault();var on=b.getAttribute('data-priv'),pw=($('#pv-nueva')||{}).value||'';pw=pw.trim();
  if(on==='1'&&pw.length&&pw.length<6){$('#pv-err2').textContent='La contraseña debe tener al menos 6 letras o números.';return}
  b.disabled=true;api('privado',{codigo:C.codigo,clave:clave,privado:on,pw:on==='1'?pw:''},true).then(function(r){b.disabled=false;if(!r.ok){$('#pv-err2').textContent=r.error||'No se pudo guardar.';return}if(on==='1')pwGuarda(pw);cargar()})});
document.addEventListener('change',function(e){if(e.target&&e.target.id==='c-priv'){var w=$('#c-pw-w');if(w)w.classList.toggle('oculto',!e.target.checked)}});
/* ---- v11: árbol de recuerdo, premium opcional (PayPal) y libro de recuerdos ---- */
var EMOJIS_MEM=['🕯️','🤍','🌹','🕊️','🙏','⭐','🌼','💐','🌙','🌈','🦋','✨'];
function secW(x){return '<section class="secc" style="padding-bottom:0"><div class="wrap">'+x+'</div></section>'}
/* ---- v26: paquetes de recuerdo de boda: Básico (PDF), Medio (+fotos con marco), Premium (+video, voces, para siempre) ---- */
var BPAQ=[{n:'Básico',e:'📖',it:['Libro de recuerdos en PDF con diseño de boda','Cada mensaje junto a la foto del invitado','Portada con sus nombres, la fecha y el lugar']},
  {n:'Medio',e:'🖼️',it:['Todo lo del Básico','Todas las fotos de sus invitados y de su álbum para descargar','Cada foto con un marco de boda con sus nombres (4 diseños a elegir)','El libro en PDF también con su marco','Hasta 50 mensajes en video de sus invitados']},
  {n:'Premium',e:'🎬',it:['Todo lo del Medio','Video recuerdo con las fotos, los mensajes y música','Las notas de voz de sus invitados para descargar','Hasta 100 mensajes en video de 30 s','Su árbol guardado para siempre (no se borra nada)']}];
var BMAR=['Dorado con flores','Rosas de acuarela','Filigrana dorada','Eucalipto','Noche dorada'];
function bodaSlug(t){return String(t||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'').slice(0,40)||'boda'}
/* v40: textos de boda adaptados a XV años */
var TXR={bautizo:[[/Llévense su boda de recuerdo/g,'Llévense el bautizo de recuerdo'],[/Nuestra boda/g,'El bautizo'],[/NUESTRA BODA/g,'MI BAUTIZO'],[/nuestra boda/g,'el bautizo'],[/de boda/g,'de bautizo'],[/su boda/g,'el bautizo'],[/la boda/g,'el bautizo'],[/💍/g,'🕊️'],[/los novios/g,'los papás'],[/Vivan los novios/g,'Bendiciones']],comunion:[[/Llévense su boda de recuerdo/g,'Llévate tu primera comunión de recuerdo'],[/Nuestra boda/g,'Mi primera comunión'],[/NUESTRA BODA/g,'MI PRIMERA COMUNIÓN'],[/nuestra boda/g,'mi primera comunión'],[/de boda/g,'de primera comunión'],[/su boda/g,'su primera comunión'],[/la boda/g,'la fiesta'],[/💍/g,'⛪'],[/los novios/g,'el festejado'],[/Vivan los novios/g,'Felicidades']],revela:[[/Llévense su boda de recuerdo/g,'Llévense su revelación de recuerdo'],[/Nuestra boda/g,'Nuestra revelación'],[/NUESTRA BODA/g,'¿NIÑO O NIÑA?'],[/nuestra boda/g,'nuestra revelación'],[/de boda/g,'de revelación'],[/su boda/g,'su revelación'],[/la boda/g,'la revelación'],[/💍/g,'🎈'],[/los novios/g,'los papás'],[/Vivan los novios/g,'¿Niño o niña?']],aniversario:[[/Llévense su boda de recuerdo/g,'Llévense su aniversario de recuerdo'],[/Nuestra boda/g,'Nuestro aniversario'],[/NUESTRA BODA/g,'NUESTRO ANIVERSARIO'],[/nuestra boda/g,'nuestro aniversario'],[/de boda/g,'de aniversario'],[/su boda/g,'su aniversario'],[/la boda/g,'la celebración'],[/💍/g,'💞'],[/los novios/g,'la pareja'],[/Vivan los novios/g,'Feliz aniversario']]};
function txv(h,r){r=r||estado;if(r&&TXR[r.ocasion]&&typeof h==='string'){TXR[r.ocasion].forEach(function(p){h=h.replace(p[0],p[1])});return h}if(r&&r.ocasion==='bshower'&&typeof h==='string'){[[/Llévense su boda de recuerdo/g,'Llévense su baby shower de recuerdo'],[/Nuestra boda/g,'Nuestro baby shower'],[/NUESTRA BODA/g,'NUESTRO BABY SHOWER'],[/nuestra boda/g,'nuestro baby shower'],[/de boda/g,'de baby shower'],[/su boda/g,'su baby shower'],[/la boda/g,'el baby shower'],[/💍/g,'🍼'],[/los novios/g,'los papás'],[/Vivan los novios/g,'Bienvenido, bebé']].forEach(function(p){h=h.replace(p[0],p[1])});return h}if(!r||r.ocasion!=='xv'||typeof h!=='string')return h;var R=[[/Llévense su boda de recuerdo/g,'Llévate tus XV años de recuerdo'],[/Nuestra boda/g,'Mis XV años'],[/NUESTRA BODA/g,'MIS XV AÑOS'],[/nuestra boda/g,'mis XV años'],[/de boda/g,'de XV años'],[/su boda/g,'sus XV años'],[/la boda/g,'la fiesta'],[/Gracias por ser parte de nuestro día/g,'Gracias por ser parte de mi noche'],[/Lo que nos dejaron/g,'Lo que me dejaron'],[/Nuestra historia/g,'Mi historia'],[/sus invitados/g,'tus invitados'],[/Sus invitados/g,'Tus invitados'],[/Tienen /g,'Tienes '],[/guarden/g,'guarda'],[/quieran/g,'quieras'],[/Elijan/g,'Elige'],[/ustedes/g,'tú'],[/Ya tienen/g,'Ya tienes'],[/pagan/g,'pagas'],[/prefieren/g,'prefieres'],[/sus mensajes/g,'tus mensajes'],[/su libro, sus fotos/g,'tu libro, tus fotos'],[/💍/g,'👑'],[/los novios/g,'la quinceañera']];R.forEach(function(p){h=h.replace(p[0],p[1])});return h}
function bodaPremHTML(r){return txv(bodaPremHTML0(r),r)}
function bodaPremHTML0(r){var P=r.bprecios||[99,149,199],nv=r.nivel||0,listo=r.regalos.length>0&&r.abierto,h='';
  function tarjeta(k,dif){var p=BPAQ[k-1];return '<div class="bp-t'+(k===2?' dest':'')+'"><div class="bp-n">'+p.e+' '+p.n+'</div><div class="bp-p">$'+dif+' <small>MXN'+(nv?' · solo la diferencia':'')+'</small></div><ul>'+p.it.map(function(x){return '<li>'+x+'</li>'}).join('')+'</ul>'+(C.pp?'<button class="btn '+(k===2?'btn-oro':'btn-pino')+' btn-sm" data-bpaq="'+k+'">'+(nv?'Subir a '+p.n:'Quiero el '+p.n)+'</button>':'')+'</div>'}
  if(!nv){h='<h3>💍 Llévense su boda de recuerdo</h3><p style="margin:0 0 12px">'+(r.regalos.length?'Tienen '+r.regalos.length+' '+(r.regalos.length===1?'mensaje':'mensajes')+' de sus invitados.':'Aquí van a llegar los mensajes y fotos de sus invitados.')+' Cuando quieran, guarden todo en un recuerdo para siempre: su libro, sus fotos y más.</p><button class="btn btn-oro" data-brec>🎁 Descargar nuestro recuerdo</button>'}
  else{var p=BPAQ[nv-1];h='<h3>💍 Su paquete: '+p.e+' '+p.n+'</h3>'+(listo?'<div class="acciones" style="justify-content:flex-start;margin:0 0 10px"><button class="btn btn-oro btn-sm" data-libro>📖 Descargar libro (PDF)</button>'+(nv>=2?'<button class="btn btn-oro btn-sm" data-bfotos>🖼️ Ver y descargar las fotos con marco</button>':'')+(nv>=3?'<button class="btn btn-oro btn-sm" data-bvideo>🎬 Crear video recuerdo</button><button class="btn btn-claro btn-sm" data-bvoces>🎙️ Descargar notas de voz</button>':'')+'</div>':'<p style="color:var(--gris);font-size:14px;margin:0 0 10px">Sus recuerdos se podrán descargar cuando se abra el árbol, el '+esc(r.abre_txt||'')+'.</p>');
    if(nv>=2){var mk=+((r.boda||{}).mar||1);h+='<b style="display:block;margin:6px 0 6px">Elijan el marco de sus fotos</b><div class="bm-g">'+BMAR.map(function(n,i){return '<button class="bm-b'+(mk===i+1?' activo':'')+'" data-bmar="'+(i+1)+'"><canvas class="bm-c" data-k="'+(i+1)+'" width="150" height="170"></canvas><span>'+n+'</span></button>'}).join('')+'</div>';setTimeout(bodaMarcosPinta,30)}
    if(nv<3)h+='<p style="font-size:13.5px;color:var(--gris);margin:12px 0 8px">Las fotos y voces se guardan 90 días después de la boda (hasta el '+esc(r.borra||'')+'). Descárguenlas antes o suban a Premium para guardarlas para siempre.</p><button class="btn btn-claro btn-sm" data-brec>✨ Ver más para su recuerdo</button>'}
  return secW('<div class="panel prem">'+h+'</div>')}
function bodaRecuerdo(){var r=estado,P=r.bprecios||[99,149,199],nv=r.nivel||0,o=document.createElement('div');o.className='pp-ov';
  var ks=[1,2,3].filter(function(k){return k>nv});
  o.innerHTML='<div class="pp-caja bp-caja" role="dialog" aria-modal="true"><button class="pp-x" aria-label="Cerrar">×</button><h3>🎁 Llévense su boda de recuerdo</h3><p style="margin:0 0 12px">'+(nv?'Ya tienen el paquete '+BPAQ[nv-1].n+'. Si quieren más, solo pagan la diferencia.':'Elijan cómo quieren guardar sus recuerdos. Pago único; si después quieren más, solo pagan la diferencia. Si prefieren no descargar nada, sus mensajes siguen aquí; las fotos y notas de voz se guardan 90 días después de la boda.')+'</p><div class="bp-g">'+ks.map(function(k){var p=BPAQ[k-1],dif=P[k-1]-(nv?P[nv-1]:0);return '<div class="bp-t'+(k===2?' dest':'')+'"><div class="bp-n">'+p.e+' '+p.n+'</div><div class="bp-p">$'+dif+' <small>MXN'+(nv?' · la diferencia':'')+'</small></div><ul>'+p.it.map(function(x){return '<li>'+x+'</li>'}).join('')+'</ul>'+(C.pp?'<button class="btn '+(k===2?'btn-oro':'btn-pino')+' btn-sm" data-bpaq="'+k+'">'+(nv?'Subir a '+p.n:'Quiero el '+p.n)+'</button>':'<small style="color:var(--gris)">El pago no está disponible en este momento.</small>')+'</div>'}).join('')+'</div></div>';
  o.innerHTML=txv(o.innerHTML);document.body.appendChild(o);o.addEventListener('click',function(e){if(e.target===o||e.target.closest('.pp-x'))o.remove();else if(e.target.closest('[data-bpaq]'))o.remove()})}
function bodaFecha(r,L){return (L&&L.fecha)||(r&&r.abre_largo)||''}
function bodaMuestra(){var c=document.createElement('canvas');c.width=600;c.height=450;var x=c.getContext('2d'),g=x.createLinearGradient(0,0,0,450);g.addColorStop(0,'#f3c9c0');g.addColorStop(1,'#9c7aa0');x.fillStyle=g;x.fillRect(0,0,600,450);x.fillStyle='#fff3ea';x.beginPath();x.arc(250,170,48,0,7);x.arc(350,160,46,0,7);x.fill();x.fillStyle='#fff';x.fillRect(195,225,110,225);x.fillStyle='#2c2c44';x.fillRect(305,210,100,240);return c}
function bodaMarcosPinta(){var r=estado;if(!r)return;var mu=bodaMuestra(),nom=bodaNombres(r),fe=bodaFecha(r);[].slice.call(document.querySelectorAll('canvas.bm-c')).forEach(function(cv){var m=marcoFoto(mu,+cv.getAttribute('data-k'),nom,fe),x=cv.getContext('2d'),s=Math.min(cv.width/m.width,cv.height/m.height);x.clearRect(0,0,cv.width,cv.height);x.drawImage(m,(cv.width-m.width*s)/2,(cv.height-m.height*s)/2,m.width*s,m.height*s)})}
var MPB={xv:['xv-princesa','xv-mariposas','xv-dorado','xv-rosas'],bebe:['bb-luna','bb-osita','bb-osito','bb-arcoiris','bb-jirafa','bb-estrellas','bb-estrellas:a'],boda:['bd-flores','bd-acuarela','bd-filigrana','bd-eucalipto','bd-noche']};
function marcoFoto(img,k,nom,fecha,enc){return MP.dibuja(MPB.boda[(k||1)-1]||MPB.boda[0],img,nom,fecha,0,enc)} /* v38: marcos ilustrados de boda */
function marcoFotoV1(img,k,nom,fecha){var w=img.naturalWidth||img.width,h=img.naturalHeight||img.height,u=w/1000,m=Math.round(w*(k===3?.045:.07)),band=Math.round(w*(k===3?.26:.2)),W=w+2*m,H=h+m+band,c=document.createElement('canvas');c.width=W;c.height=H;var x=c.getContext('2d');x.textAlign='center';
  function rr(X,Y,ww,hh,ra){x.beginPath();x.moveTo(X+ra,Y);x.arcTo(X+ww,Y,X+ww,Y+hh,ra);x.arcTo(X+ww,Y+hh,X,Y+hh,ra);x.arcTo(X,Y+hh,X,Y,ra);x.arcTo(X,Y,X+ww,Y,ra);x.closePath()}
  function rosa(X,Y,ra,col){x.fillStyle=col;x.beginPath();x.arc(X,Y,ra,0,7);x.fill();x.strokeStyle='rgba(255,255,255,.55)';x.lineWidth=ra*.12;for(var q=0;q<3;q++){x.beginPath();x.arc(X,Y,ra*(.75-q*.22),q*1.2,q*1.2+4.2);x.stroke()}}
  function hoja(X,Y,l,a,col){x.save();x.translate(X,Y);x.rotate(a);x.beginPath();x.moveTo(0,0);x.quadraticCurveTo(l*.5,-l*.32,l,0);x.quadraticCurveTo(l*.5,l*.32,0,0);x.fillStyle=col;x.fill();x.restore()}
  function ramo(X,Y,sx,sy){x.save();x.translate(X,Y);x.scale(sx*u,sy*u);[[40,8,-.5],[70,16,.4],[95,30,-.6],[118,48,.5]].forEach(function(q,i){hoja(q[0],q[1],46-i*4,q[2],i%2?'#9cb898':'#7f9c78')});rosa(20,6,34,'#d79aa6');rosa(64,-22,24,'#f3d9d3');rosa(-18,40,22,'#f6efe2');x.restore()}
  var cols={1:['#fffaf2','#f3e6d4'],2:['#ffffff','#fdf4f2'],3:['#fffdf8','#f8f3ea'],4:['#232b4a','#151a30']}[k],g=x.createLinearGradient(0,0,0,H);g.addColorStop(0,cols[0]);g.addColorStop(1,cols[1]);x.fillStyle=g;x.fillRect(0,0,W,H);
  x.drawImage(img,m,m,w,h);
  if(k===1){x.strokeStyle='#c9a35a';x.lineWidth=Math.max(3,8*u);x.strokeRect(m*.35,m*.35,W-m*.7,H-m*.7);x.lineWidth=Math.max(1,3*u);x.strokeStyle='#e0c48a';x.strokeRect(m*.6,m*.6,W-m*1.2,H-m*1.2);x.strokeStyle='#c9a35a';x.lineWidth=Math.max(1,3*u);x.strokeRect(m-1,m-1,w+2,h+2)}
  if(k===2){ramo(m*.3,m*.4,1,1);ramo(W-m*.3,H-band*.2,-1,-1)}
  if(k===4){x.strokeStyle='#d9b36a';x.lineWidth=Math.max(1,3*u);x.strokeRect(m-8*u,m-8*u,w+16*u,h+16*u)}
  var ty=m+h+band*(k===3?.5:.5),col={1:'#3d2f2a',2:'#b5677a',3:'#3d2f2a',4:'#e9c77a'}[k];
  if(k===4){x.fillStyle=col;x.font='800 '+Math.round(band*.2)+'px Nunito,sans-serif';var t=String(nom).toUpperCase().split('').join(String.fromCharCode(8202));x.fillText(t,W/2,ty)}
  else{var fs=Math.round(band*(k===3?.3:.34));x.font='italic 900 '+fs+'px Fraunces,Georgia,serif';while(x.measureText(nom).width>W*.88&&fs>10){fs-=2;x.font='italic 900 '+fs+'px Fraunces,Georgia,serif'}x.fillStyle=col;x.fillText(nom,W/2,ty)}
  if(fecha){x.fillStyle=k===4?'rgba(255,255,255,.75)':(k===1?'#b8893a':'#8a7560');x.font='700 '+Math.round(band*.15)+'px Nunito,sans-serif';x.fillText(fecha,W/2,ty+band*.27)}
  if(k===3){x.fillStyle='#d79aa6';x.beginPath();var hx=W-m*1.6,hy=m+h+band*.7,hs=band*.08;x.moveTo(hx,hy+hs*.9);x.bezierCurveTo(hx-hs*1.3,hy+hs*.1,hx-hs*.9,hy-hs*.9,hx,hy-hs*.35);x.bezierCurveTo(hx+hs*.9,hy-hs*.9,hx+hs*1.3,hy+hs*.1,hx,hy+hs*.9);x.fill()}
  return c}
function cargaImg(src){return new Promise(function(ok){if(!src){ok(null);return}var i=new Image();i.onload=function(){ok(i)};i.onerror=function(){ok(null)};i.src=src})}
function bodaFuentes(){try{return Promise.all([document.fonts.load('40px "Great Vibes"'),document.fonts.load('italic 900 40px Fraunces'),document.fonts.load('800 40px Nunito'),document.fonts.load('italic 500 40px Fraunces')]).catch(function(){})}catch(e){return Promise.resolve()}}
function bodaDatos(){return api('libro',{codigo:C.codigo,clave:clave,lb:LB},true).then(function(L){if(!L.ok)throw new Error(L.error||'Todavía no disponible');return L})}
/* video recuerdo: se graba en el navegador con el lienzo y la música del árbol */
function bodaVideo(){var r=estado,nom=bodaNombres(r),k=+((r.boda||{}).mar||1);
  if(!window.MediaRecorder||!HTMLCanvasElement.prototype.captureStream){toast('Tu navegador no puede crear el video. Prueba en Chrome o en un iPhone actualizado.');return}
  var ov=document.createElement('div');ov.className='pp-ov';ov.innerHTML='<div class="pp-caja" style="text-align:center"><h3>🎬 Creando su video recuerdo</h3><canvas id="bv-c" width="360" height="640" style="width:180px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.25)"></canvas><p id="bv-t" style="margin:10px 0 4px;font-weight:800">Preparando…</p><p style="font-size:13px;color:var(--gris);margin:0">Deja esta pantalla abierta hasta que termine. Se descarga solo.</p><button class="btn btn-claro btn-sm" id="bv-x" style="margin-top:10px">Cancelar</button></div>';document.body.appendChild(ov);
  var cancel=false;$('#bv-x').onclick=function(){cancel=true;ov.remove()};
  Promise.all([bodaDatos(),bodaFuentes()]).then(function(xx){var L=xx[0],fe=bodaFecha(r,L);$('#bv-t').textContent='Cargando fotos…';
    return Promise.all([Promise.all((L.album||[]).map(function(q){return albData(q).then(cargaImg)})),Promise.all(L.regalos.map(function(g){return g.mf?fotoData(g.mf).then(cargaImg):Promise.resolve(null)}))]).then(function(ff){
      var S=[{t:'por',d:5}];ff[0].forEach(function(im){if(im)S.push({t:'foto',im:im,d:3.5})});L.regalos.forEach(function(g,i){S.push({t:'msj',g:g,im:ff[1][i],d:ff[1][i]?5:4})});S.push({t:'fin',d:5});
      var tot=S.reduce(function(a,b){return a+b.d},0),esc_=tot>180?Math.max(2.5/4,180/tot):1;S.forEach(function(s){s.d=Math.max(2.5,s.d*esc_)});tot=S.reduce(function(a,b){return a+b.d},0);
      return grabaVideo(S,tot,nom,fe,L)})}).catch(function(e){if(!cancel){ov.remove();toast(e&&e.message?e.message:'No se pudo crear el video')}});
  function grabaVideo(S,tot,nom,fe,L){return new Promise(function(fin){var W=720,H=1280,cv=document.createElement('canvas');cv.width=W;cv.height=H;var x=cv.getContext('2d'),pv=$('#bv-c'),px=pv?pv.getContext('2d'):null;
    var A=window.AudioContext||window.webkitAudioContext,ac=new A(),dst=ac.createMediaStreamDestination(),mel=melodia((CANCIONES[(L.info&&L.info.musica)||r.musica]||CANCIONES.nupcial).m),bt=((CANCIONES[(L.info&&L.info.musica)||r.musica]||CANCIONES.nupcial).b)||.42,t0=ac.currentTime+.3,tt=0;
    while(tt<tot){mel.forEach(function(n){if(n[0]&&tt<tot){var o=ac.createOscillator(),gg=ac.createGain(),o2=ac.createOscillator(),g2=ac.createGain(),st=t0+tt,du=n[1]*bt*1.6;o.frequency.value=n[0];o2.frequency.value=n[0]*2.01;gg.gain.setValueAtTime(0,st);gg.gain.linearRampToValueAtTime(.16,st+.02);gg.gain.exponentialRampToValueAtTime(.001,st+du);g2.gain.setValueAtTime(0,st);g2.gain.linearRampToValueAtTime(.04,st+.02);g2.gain.exponentialRampToValueAtTime(.001,st+du*.6);o.connect(gg).connect(dst);o2.connect(g2).connect(dst);o.start(st);o2.start(st);o.stop(st+du+.05);o2.stop(st+du+.05)}tt+=n[1]*bt});tt+=1.5}
    var mt=['video/mp4;codecs=avc1.42E01E,mp4a.40.2','video/mp4','video/webm;codecs=vp9,opus','video/webm;codecs=vp8,opus','video/webm'].filter(function(m){return MediaRecorder.isTypeSupported(m)})[0]||'';
    var st=new MediaStream(cv.captureStream(30).getVideoTracks().concat(dst.stream.getAudioTracks())),rec=new MediaRecorder(st,mt?{mimeType:mt,videoBitsPerSecond:3500000}:{}),tr=[];rec.ondataavailable=function(e){if(e.data&&e.data.size)tr.push(e.data)};
    rec.onstop=function(){try{ac.close()}catch(e){}if(cancel){fin();return}var ty=rec.mimeType||mt||'video/webm',b=new Blob(tr,{type:ty});ov.remove();rcListo(rcVentana('🎬 Su video recuerdo'),'🎬 Su video está listo',b,'video-'+bodaSlug(nom)+(/mp4/.test(ty)?'.mp4':'.webm'),'⬇️ Guardar el video');fin()};
    function fondo(){var g=x.createLinearGradient(0,0,0,H);g.addColorStop(0,'#fffaf2');g.addColorStop(1,'#f3e3d3');x.fillStyle=g;x.fillRect(0,0,W,H);x.strokeStyle='#c9a35a';x.lineWidth=5;x.strokeRect(24,24,W-48,H-48);x.lineWidth=1.5;x.strokeStyle='#e0c48a';x.strokeRect(38,38,W-76,H-76)}
    function anillos(cx,cy,ra){x.strokeStyle='#c9a35a';x.lineWidth=5;x.beginPath();x.arc(cx-ra*.55,cy,ra,0,7);x.stroke();x.beginPath();x.arc(cx+ra*.55,cy,ra,0,7);x.stroke()}
    function lineas(txt,maxw,font){x.font=font;var ps=String(txt).split(/\s+/),l=[],a='';ps.forEach(function(p){var t=a?a+' '+p:p;if(x.measureText(t).width>maxw&&a){l.push(a);a=p}else a=t});if(a)l.push(a);return l}
    function cubre(im,X,Y,ww,hh,z){var s=Math.max(ww/im.width,hh/im.height)*z,iw=im.width*s,ih=im.height*s;x.save();x.beginPath();x.rect(X,Y,ww,hh);x.clip();x.drawImage(im,X+(ww-iw)/2,Y+(hh-ih)/2,iw,ih);x.restore()}
    function cabe(im,X,Y,ww,hh,z){var s=Math.min(ww/im.width,hh/im.height)*z,iw=im.width*s,ih=im.height*s;x.drawImage(im,X+(ww-iw)/2,Y+(hh-ih)/2,iw,ih)}
    var marcadas=new Map();function enm(im){if(!marcadas.has(im))marcadas.set(im,marcoFoto(im,k,nom,fe));return marcadas.get(im)}
    function dibuja(s,p){fondo();x.textAlign='center';var al=Math.min(1,p*4,(1-p)*4);x.globalAlpha=Math.max(0,al);
      if(s.t==='por'){anillos(W/2,360,46);x.fillStyle='#b8893a';x.font='800 30px Nunito,sans-serif';x.fillText('NUESTRA BODA',W/2,470);var fs=84;x.font='italic 900 '+fs+'px Fraunces,Georgia,serif';while(x.measureText(nom).width>W-120&&fs>40){fs-=4;x.font='italic 900 '+fs+'px Fraunces,Georgia,serif'}x.fillStyle='#3d2f2a';x.fillText(nom,W/2,590);if(fe){x.fillStyle='#b8893a';x.font='700 32px Nunito,sans-serif';x.fillText(fe,W/2,660)}var bd=r.boda||{};if(bd.cer||bd.ciu){x.fillStyle='#8a7560';x.font='600 26px Nunito,sans-serif';var lt=[bd.cer,bd.ciu].filter(Boolean).join(' · '),lf=26;while(x.measureText(lt).width>W-110&&lf>15){lf--;x.font='600 '+lf+'px Nunito,sans-serif'}x.fillText(lt,W/2,710)}x.font='italic 500 34px Fraunces,Georgia,serif';x.fillStyle='#3d2f2a';x.fillText('Nuestro libro de recuerdos',W/2,860)}
      else if(s.t==='foto'){x.fillStyle='#b8893a';x.font='800 26px Nunito,sans-serif';x.fillText('NUESTRA HISTORIA',W/2,120);cabe(enm(s.im),70,170,W-140,H-300,1+p*.04)}
      else if(s.t==='msj'){var y=150;if(s.im){cabe(enm(s.im),80,110,W-160,620,1+p*.03);y=790}else{y=500;x.fillStyle='#d9b36a';x.font='900 120px Fraunces,Georgia,serif';x.fillText('“',W/2,y);y+=40}
        var ls=lineas(s.g.mensaje,W-160,'italic 500 '+(s.im?34:40)+'px Fraunces,Georgia,serif');ls=ls.slice(0,s.im?6:10);x.fillStyle='#3d2f2a';ls.forEach(function(l,i){x.fillText(l,W/2,y+i*(s.im?46:54))});y+=ls.length*(s.im?46:54)+30;x.fillStyle='#a0705a';x.font='800 30px Nunito,sans-serif';x.fillText('— '+(s.g.de||'Alguien que los quiere')+' '+(s.g.emoji||''),W/2,y)}
      else{anillos(W/2,380,40);x.fillStyle='#3d2f2a';x.font='italic 900 54px Fraunces,Georgia,serif';x.fillText('Gracias por ser parte',W/2,520);x.fillText('de nuestro día',W/2,590);x.font='italic 500 34px Fraunces,Georgia,serif';x.fillText('Con amor,',W/2,720);x.font='italic 900 58px Fraunces,Georgia,serif';x.fillText(nom,W/2,800);x.fillStyle='#a8977f';x.font='600 22px Nunito,sans-serif';x.fillText('miarbol.ultraofertas.mx',W/2,H-80)}
      x.globalAlpha=1}
    var ini=0;rec.start(1000);var t00=performance.now();ac.resume();
    (function cuadro(){if(cancel){try{rec.stop()}catch(e){}return}var t=(performance.now()-t00)/1000;if(t>=tot){rec.stop();return}var a=0,i=0;while(i<S.length&&a+S[i].d<=t){a+=S[i].d;i++}var s=S[Math.min(i,S.length-1)];dibuja(s,(t-a)/s.d);if(px)px.drawImage(cv,0,0,360,640);var et=$('#bv-t');if(et)et.textContent='Grabando… '+Math.round(t*100/tot)+'%';requestAnimationFrame(cuadro)})()})}}
document.addEventListener('click',function(e){var t=e.target;if(!estado)return;
  if(t.closest('[data-brec]')){e.preventDefault();bodaRecuerdo();return}
  var b=t.closest('[data-bpaq]');if(b){e.preventDefault();modalBoda(+b.getAttribute('data-bpaq'));return}
  var m=t.closest('[data-bmar]');if(m){e.preventDefault();api('perfil',{codigo:C.codigo,clave:clave,b_mar:m.getAttribute('data-bmar')},true).then(function(x){toast(x.ok?'🖼️ Marco guardado: '+BMAR[+m.getAttribute('data-bmar')-1]:(x.error||'No se pudo'));cargar()});return}
  if(t.closest('[data-bfotos]')){e.preventDefault();rcFotos();return}
  if(t.closest('[data-fotos-marco]')){e.preventDefault();rcFotos();return}
  if(t.closest('[data-bvideo]')){e.preventDefault();bodaVideo();return}
  if(t.closest('[data-bvoces]')){e.preventDefault();rcVoces();return}});
function modalBoda(nv){var r=estado,P=r.bprecios||[99,149,199],ya=r.nivel||0,p=BPAQ[nv-1],monto=P[nv-1]-(ya?P[ya-1]:0),o=document.createElement('div');o.className='pp-ov';
  o.innerHTML='<div class="pp-caja" role="dialog" aria-modal="true"><button class="pp-x" aria-label="Cerrar">×</button><h3>'+p.e+' Recuerdo de boda · '+p.n+'</h3><ul>'+p.it.map(function(x){return '<li>'+x+'</li>'}).join('')+'</ul><p class="pp-precio">$'+monto+' MXN · pago único'+(ya?' (la diferencia)':'')+'</p><div id="pp-btns"><p style="color:var(--gris)">Cargando PayPal…</p></div><div class="err" id="pp-err"></div><p style="font-size:12.5px;color:var(--gris);margin:10px 0 0">Pago seguro con PayPal (cuenta o tarjeta). Lo cobra UltraOfertas.mx.</p></div>';
  o.innerHTML=txv(o.innerHTML);document.body.appendChild(o);o.addEventListener('click',function(e){if(e.target===o||e.target.closest('.pp-x'))o.remove()});
  cargaSDK().then(function(){var b=$('#pp-btns');b.innerHTML='';return paypal.Buttons({style:{layout:'vertical',shape:'pill',label:'pay'},
    createOrder:function(){return api('pp_orden',{codigo:C.codigo,clave:clave,nivel:nv},true).then(function(x){if(x.ya){o.remove();cargar();throw new Error('ya')}if(!x.ok){$('#pp-err').textContent=x.error||'No se pudo iniciar el pago.';throw new Error('orden')}return x.id})},
    onApprove:function(d){b.innerHTML='<p>Confirmando su pago…</p>';return api('pp_capturar',{codigo:C.codigo,clave:clave,orden:d.orderID},true).then(function(x){if(x.ok){o.remove();toast('💍 ¡Listo! Ya tienen el paquete '+p.n+'. También les mandamos un correo con su enlace.');cargar()}else{$('#pp-err').textContent=x.error||'No pudimos confirmar el pago. Si se cobró, escríbenos a info@ultraofertas.mx y lo activamos.'}})},
    onError:function(){if(!$('#pp-err').textContent)$('#pp-err').textContent='PayPal no pudo completar el pago. Intenta de nuevo.'}}).render('#pp-btns')}).catch(function(e){if(e&&e.message==='ya')return;$('#pp-btns').innerHTML='';if(!$('#pp-err').textContent)$('#pp-err').textContent='No se pudo cargar PayPal. Revisa tu conexión e intenta de nuevo.'})}
function premHTML(r){if(!r.dueno)return '';if(fiesDe(r)&&r.bprecios)return bodaPremHTML(r);var rec=r.tipo==='recuerdo',hay=r.regalos.length>0,listo=hay&&(r.abierto||rec);
  if(r.premium)return secW('<div class="panel prem"><h3>'+(rec?'📖 Tu libro de recuerdos':'⭐ Tu árbol es Premium')+'</h3><p style="margin:0 0 10px">'+(rec?'Gracias. El árbol sigue abierto para siempre y puedes descargar el libro cuando quieras, también cuando lleguen más mensajes.':'Se guarda para siempre con sus fotos y voces, sin publicidad.')+'</p>'+
    (listo?'<div class="acciones" style="justify-content:flex-start;margin:0"><button class="btn btn-oro btn-sm" data-libro>📖 Descargar libro (PDF)</button>'+((r.album&&r.album.length)?'<button class="btn btn-oro btn-sm" data-fotos-marco>📸 Ver y descargar mis fotos con su marco</button>':'')+'<button class="btn btn-claro btn-sm" data-libro-img>🖼️ Imagen del árbol</button></div>':'<p style="color:var(--gris);font-size:14px;margin:0">'+(rec?'Cuando haya mensajes podrás descargar tu libro.':'Tu libro de recuerdos se podrá descargar cuando se abra el árbol.')+'</p>')+'</div>');
  if(!C.pp)return '';
  if(rec)return hay?secW('<div class="panel prem"><h3>📖 Libro de recuerdos</h3><p style="margin:0 0 10px">Un recuerdo diseñado con el árbol y cada mensaje que le dejaron, con su nombre y sus fotos, para descargar y guardar. Pago único de $'+r.precio+'. El árbol sigue abierto y gratis para siempre.</p><button class="btn btn-pino btn-sm" data-premium>Quiero el libro</button></div>'):'';
  return secW('<div class="panel prem"><h3>⭐ Premium <small style="font-weight:600;color:var(--gris)">(opcional)</small></h3><p style="margin:0 0 10px">Todo lo que ves es gratis. Si quieres, por $'+r.precio+' (pago único): tu árbol se guarda para siempre con fotos y voces (normalmente se borran 90 días después de abrirse), te llevas el libro de recuerdos en PDF con todos tus mensajes, descargas las fotos de tu álbum con el marco que elegiste y sin marca de agua, y no muestra publicidad.</p><button class="btn btn-claro btn-sm" data-premium>Ver premium</button></div>')}
function cargaJS(src){return new Promise(function(ok,no){var s=document.createElement('script');s.src=src;s.onload=ok;s.onerror=no;document.head.appendChild(s)})}
function cargaSDK(){if(window.paypal&&window.paypal.Buttons)return Promise.resolve();if(cargaSDK.p)return cargaSDK.p;
  return cargaSDK.p=cargaJS('https://www.paypal.com/sdk/js?client-id='+encodeURIComponent(C.pp)+'&currency=MXN&intent=capture&components=buttons&locale=es_MX').catch(function(e){cargaSDK.p=null;throw e})}
function modalPremium(){var r=estado,rec=r.tipo==='recuerdo',o=document.createElement('div');o.className='pp-ov';
  o.innerHTML='<div class="pp-caja" role="dialog" aria-modal="true"><button class="pp-x" aria-label="Cerrar">×</button><h3>'+(rec?'📖 Libro de recuerdos':'⭐ Árbol Premium')+'</h3><ul>'+(rec?'<li>Portada con el árbol y su nombre</li><li>Cada mensaje con quién lo escribió y su foto</li><li>Descarga en PDF y como imagen, las veces que quieras</li>':'<li>Se guarda para siempre con fotos y voces</li><li>Libro de recuerdos en PDF con todos tus mensajes</li><li>Las fotos de tu álbum con el marco que elegiste, sin marca de agua</li><li>Sin publicidad</li>')+'</ul><p class="pp-precio">$'+r.precio+' MXN · pago único</p><div id="pp-btns"><p style="color:var(--gris)">Cargando PayPal…</p></div><div class="err" id="pp-err"></div><p style="font-size:12.5px;color:var(--gris);margin:10px 0 0">Pago seguro con PayPal (cuenta o tarjeta). Lo cobra UltraOfertas.mx.</p></div>';
  document.body.appendChild(o);o.addEventListener('click',function(e){if(e.target===o||e.target.closest('.pp-x'))o.remove()});
  cargaSDK().then(function(){var b=$('#pp-btns');b.innerHTML='';return paypal.Buttons({style:{layout:'vertical',shape:'pill',label:'pay'},
    createOrder:function(){return api('pp_orden',{codigo:C.codigo,clave:clave},true).then(function(x){if(x.ya){o.remove();cargar();throw new Error('ya')}if(!x.ok){$('#pp-err').textContent=x.error||'No se pudo iniciar el pago.';throw new Error('orden')}return x.id})},
    onApprove:function(d){b.innerHTML='<p>Confirmando tu pago…</p>';return api('pp_capturar',{codigo:C.codigo,clave:clave,orden:d.orderID},true).then(function(x){if(x.ok){o.remove();toast((rec?'📖 ¡Listo! Ya puedes descargar tu libro':'⭐ ¡Listo! Tu árbol es Premium')+'. Te mandamos también un correo con tu enlace de descarga.');cargar()}else{$('#pp-err').textContent=x.error||'No pudimos confirmar el pago. Si se cobró, escríbenos a info@ultraofertas.mx y lo activamos.'}})},
    onError:function(){if(!$('#pp-err').textContent)$('#pp-err').textContent='PayPal no pudo completar el pago. Intenta de nuevo.'}}).render('#pp-btns')}).catch(function(e){if(e&&e.message==='ya')return;$('#pp-btns').innerHTML='';if(!$('#pp-err').textContent)$('#pp-err').textContent='No se pudo cargar PayPal. Revisa tu conexión e intenta de nuevo.'})}
function fotoData(id){var f=new URLSearchParams({action:'uoarbol',op:'mediam',codigo:C.codigo,clave:clave,m:id,lb:LB,lib:1});if(accDe())f.set('acc',accDe());
  return fetch(C.ajax,{method:'POST',body:f}).then(function(r){if(!r.ok)throw 0;return r.blob()}).then(function(b){return new Promise(function(ok){var fr=new FileReader();fr.onload=function(){ok(fr.result)};fr.onerror=function(){ok('')};fr.readAsDataURL(b)})}).catch(function(){return ''})}
function portadaPNG(svg,cols){return new Promise(function(ok){var W=1200,H=1320,img=new Image();img.onload=function(){var c=document.createElement('canvas');c.width=W;c.height=H;var x=c.getContext('2d'),g=x.createLinearGradient(0,0,0,H);g.addColorStop(0,cols[0]);g.addColorStop(1,cols[1]);x.fillStyle=g;x.fillRect(0,0,W,H);x.drawImage(img,0,0,W,H);var u='';try{u=c.toDataURL('image/png')}catch(e){}c.width=1;c.height=1;ok(u.length>3000?u:'')};img.onerror=function(){ok('')};
  img.src='data:image/svg+xml;charset=utf-8,'+encodeURIComponent(svg.replace(/class="adorno[^"]*"/g,'').replace(/ style="animation-delay:[^"]*"/g,''))})}
function baja(url,nom){var a=document.createElement('a');a.href=url;a.download=nom;document.body.appendChild(a);a.click();setTimeout(function(){a.remove()},500)}
function albData(q){return fetch(C.ajax+'?action=uoarbol&op=media&lib=1&'+q).then(function(r){if(!r.ok)throw 0;return r.blob()}).then(function(b){return new Promise(function(ok){var fr=new FileReader();fr.onload=function(){ok(fr.result)};fr.onerror=function(){ok('')};fr.readAsDataURL(b)})}).catch(function(){return ''})}
/* ---- v54: recuerdos para descargar. Sin zip: ventana con cada foto y su botón. El libro se dibuja página por página (antes se copiaba toda la pantalla y en iPhone se quedaba sin memoria y sin avisar). ---- */
var RCIOS=/iPhone|iPad|iPod/.test(navigator.userAgent)||(/Macintosh/.test(navigator.userAgent)&&navigator.maxTouchPoints>1);
function rcTope(p,ms){return new Promise(function(ok,no){var t=setTimeout(function(){no(new Error('Tardó demasiado. Revisa tu conexión e intenta de nuevo.'))},ms);Promise.resolve(p).then(function(v){clearTimeout(t);ok(v)},function(e){clearTimeout(t);no(e)})})}
function rcSuelta(c){try{if(c&&c.getContext){c.width=1;c.height=1}else if(c&&c.tagName==='IMG'){c.onload=c.onerror=null;c.src='data:,'}}catch(e){}}
function rcBlob(c,q){return new Promise(function(ok){try{c.toBlob(function(b){rcSuelta(c);ok(b&&b.size>800?b:null)},'image/jpeg',q||.92)}catch(e){rcSuelta(c);ok(null)}})}
function rcGuarda(b,nom){var f=null;try{f=new File([b],nom,{type:b.type})}catch(e){}
  if(RCIOS&&f&&navigator.canShare&&navigator.canShare({files:[f]}))return navigator.share({files:[f]}).catch(function(e){if(!e||e.name!=='AbortError')baja(URL.createObjectURL(b),nom)});
  var u=URL.createObjectURL(b);baja(u,nom);setTimeout(function(){URL.revokeObjectURL(u)},60000);return Promise.resolve()}
function rcVentana(tit,ancha){var o=document.createElement('div');o.className='pp-ov rc-ov';o.innerHTML='<div class="pp-caja'+(ancha?' rc-ancha':'')+'" role="dialog" aria-modal="true"><button class="pp-x" aria-label="Cerrar">×</button><h3 class="rc-h"></h3><p class="rc-t" aria-live="polite"></p><div class="rc-b"><i></i></div><div class="rc-c"></div></div>';document.body.appendChild(o);
  var q=function(s){return o.querySelector(s)},v={o:o,viva:true,c:q('.rc-c'),urls:[],tit:function(t){q('.rc-h').textContent=t},paso:function(t,p){q('.rc-t').textContent=t;q('.rc-b').style.display=p==null?'none':'';if(p!=null)q('.rc-b i').style.width=Math.round(p*100)+'%'},
    cierra:function(){v.viva=false;v.urls.forEach(function(u){URL.revokeObjectURL(u)});o.remove()},
    error:function(e,otra){v.tit('No se pudo terminar');v.paso(e&&e.message&&!/undefined|null|not a|is not|Load failed|Failed to/i.test(e.message)?e.message:'Algo falló al prepararlo. Intenta de nuevo.',null);v.c.innerHTML='<button class="btn btn-oro btn-sm">Intentar de nuevo</button>';v.c.firstChild.onclick=function(){v.cierra();otra()}}};
  q('.pp-x').onclick=v.cierra;v.tit(tit);v.paso('Preparando…',0);return v}
function rcListo(v,tit,b,nom,boton){if(!v.viva)return;var u=URL.createObjectURL(b);v.urls.push(u);v.tit(tit);v.paso(RCIOS?'Toca el botón y elige dónde guardarlo: «Guardar en Archivos» o compartirlo por WhatsApp.':'Si no se descargó solo, toca el botón.',null);
  v.c.innerHTML='<div class="rc-fin"><button class="btn btn-oro">'+boton+'</button><a class="btn btn-claro" target="_blank" rel="noopener">👀 Abrir</a></div>';v.c.querySelector('a').href=u;v.c.querySelector('button').onclick=function(){rcGuarda(b,nom)};if(!RCIOS)rcGuarda(b,nom)}
/* v54.1: las fotos se piden de 3 en 3 y se guardan mientras la página esté abierta (cada una tarda 2 a 5 s en el servidor); si una falla se pide otra vez */
var RCM={},RCC=[],RCN=0;
function rcSig(){while(RCN<3&&RCC.length){RCN++;RCC.shift()()}}
function rcCola(k,f){if(RCM[k])return RCM[k];return RCM[k]=new Promise(function(ok){RCC.push(function(){rcTope(f(),40000).catch(function(){return ''}).then(function(v){return v||rcTope(f(),40000).catch(function(){return ''})}).then(function(v){if(!v)delete RCM[k];RCN--;rcSig();ok(v||'')})});rcSig()})}
function rcAlb(q){return rcCola('a'+q,function(){return albData(q)})}
function rcMsj(id){return rcCola('m'+id,function(){return fotoData(id)})}
function rcPide(L,msj){(L.album||[]).forEach(rcAlb);if(msj)L.regalos.forEach(function(g){if(g.mf)rcMsj(g.mf)})}
/* lista: [{nom, f: function(){ promesa con un canvas }}] */
function rcGaleria(tit,lista){var v=rcVentana(tit,1),n=0,mal=0;v.c.className='rc-c rc-g';
  lista.forEach(function(it,i){var d=document.createElement('div');d.className='rc-f';d.innerHTML='<div class="rc-im"><span>'+(i+1)+'</span></div><button class="btn btn-oro btn-sm" disabled>Preparando…</button>';v.c.appendChild(d);it.d=d;it.b=d.querySelector('button');it.b.onclick=function(){if(it.blob)rcGuarda(it.blob,it.nom);else if(it.mal){it.mal=0;mal--;it.b.disabled=true;it.b.textContent='Preparando…';una(it).then(cuenta)}}});
  function cuenta(){if(!v.viva)return;if(n+mal<lista.length){v.paso('Preparando foto '+(n+mal+1)+' de '+lista.length+'…',(n+mal)/lista.length);return}v.paso((n===1?'Tu foto está lista. ':'Tus '+n+' fotos están listas. ')+(RCIOS?'Toca «Guardar» en la que quieras y luego «Guardar imagen»: queda en tus fotos.':'Toca «Guardar» en la que quieras.')+(mal?' '+(mal===1?'Una no se pudo preparar':mal+' no se pudieron preparar')+': toca «Reintentar».':''),null)}
  function una(it){return rcTope(Promise.resolve().then(it.f),100000).then(function(c){return c?rcBlob(c):null}).catch(function(){return null}).then(function(b){if(!v.viva)return;if(!b){mal++;it.mal=1;it.b.disabled=false;it.b.textContent='Reintentar';return}
    n++;it.blob=b;var u=URL.createObjectURL(b);v.urls.push(u);var im=new Image();im.decoding='async';im.alt='Foto '+it.nom;im.src=u;var q=it.d.querySelector('.rc-im');q.innerHTML='';q.appendChild(im);im.onclick=function(){it.d.classList.toggle('grande')};it.b.disabled=false;it.b.textContent='⬇️ Guardar'})}
  cuenta();return lista.reduce(function(p,it){return p.then(function(){if(v.viva)return una(it).then(cuenta)})},Promise.resolve())}
function rcAlbum(r,L,i){var q=L.album[i],m=(L.albinfo||[])[i]||(r.album||[])[i]||{};return rcAlb(q).then(function(d){return rcTope(cargaImg(d),15000)}).then(function(im){if(!im)return null;var f=fiesDe(r)||(L.info&&FIES[L.info.ocasion]),c=marcoAlbum0(im,mfDe(r),r,m.nota||(f?bodaFecha(r,L):''),m.enc||'');rcSuelta(im);return c})}
function rcFotos(){var r=estado,v=rcVentana('📸 Tus fotos con su marco');
  return Promise.all([rcTope(bodaDatos(),30000),rcTope(bodaFuentes(),12000).catch(function(){})]).then(function(x){if(!v.viva)return;var L=x[0],fe=bodaFecha(r,L),l=(L.album||[]).map(function(q,i){return {nom:'foto-'+String(i+1).padStart(2,'0')+'-'+bodaSlug(r.nombre)+'.jpg',f:function(){return rcAlbum(r,L,i)}}});
    if(fiesDe(r))L.regalos.forEach(function(g,i){if(g.mf)l.push({nom:'invitado-'+String(i+1).padStart(2,'0')+'-'+bodaSlug(g.de)+'.jpg',f:function(){return rcMsj(g.mf).then(function(d){return rcTope(cargaImg(d),15000)}).then(function(im){if(!im)return null;var c=marcoAlbum0(im,mfDe(r),r,fe,'');rcSuelta(im);return c})}})});
    rcPide(L,!!fiesDe(r));if(!l.length){v.tit('Todavía no hay fotos');v.paso('Cuando el álbum tenga fotos, aquí podrás guardarlas con su marco.',null);return}
    v.cierra();return rcGaleria('📸 Tus fotos con su marco',l)}).catch(function(e){if(v.viva)v.error(e,rcFotos)})}
function rcVoces(){var r=estado,v=rcVentana('🎙️ Notas de voz');
  return rcTope(bodaDatos(),30000).then(function(L){if(!v.viva)return;var l=L.regalos.map(function(g,i){return {g:g,i:i}}).filter(function(o){return o.g.mv});if(!l.length){v.paso('No hay notas de voz.',null);return}
    v.c.className='rc-c rc-v';var n=0;return l.reduce(function(p,o){return p.then(function(){if(!v.viva)return;v.paso('Preparando nota '+(++n)+' de '+l.length+'…',(n-1)/l.length);var f=new URLSearchParams({action:'uoarbol',op:'mediam',codigo:C.codigo,clave:clave,m:o.g.mv,lb:LB});if(accDe())f.set('acc',accDe());
      return rcTope(fetch(C.ajax,{method:'POST',body:f}).then(function(x){if(!x.ok)throw 0;return x.blob()}),45000).then(function(b){if(!v.viva)return;var ty=b.type||'',ext=/mp4|m4a|aac/.test(ty)?'m4a':/ogg/.test(ty)?'ogg':/mpeg/.test(ty)?'mp3':/wav/.test(ty)?'wav':'webm',u=URL.createObjectURL(b),d=document.createElement('div');v.urls.push(u);d.className='rc-nv';d.innerHTML='<b></b><audio controls preload="metadata"></audio><button class="btn btn-oro btn-sm">⬇️ Guardar</button>';d.firstChild.textContent=o.g.de||'Alguien que te quiere';d.querySelector('audio').src=u;d.querySelector('button').onclick=function(){rcGuarda(b,'voz-'+String(o.i+1).padStart(2,'0')+'-'+bodaSlug(o.g.de)+'.'+ext)};v.c.appendChild(d)}).catch(function(){})})},Promise.resolve()).then(function(){if(v.viva)v.paso('Toca «Guardar» en la que quieras.',null)})}).catch(function(e){if(v.viva)v.error(e,rcVoces)})}
/* ---- libro en PDF ---- */
function rcLineas(x,t,max){var out=[];String(t==null?'':t).split('\n').forEach(function(p){var a='';p.split(/\s+/).forEach(function(w){if(!w)return;var j=a?a+' '+w:w;if(x.measureText(j).width<=max){a=j;return}if(a)out.push(a);a='';Array.from(w).forEach(function(ch){if(x.measureText(a+ch).width>max&&a){out.push(a);a=''}a+=ch})});out.push(a)});while(out.length>1&&!out[out.length-1])out.pop();return out}
function rcCaja(x,X,Y,w,h,ra){x.beginPath();x.moveTo(X+ra,Y);x.arcTo(X+w,Y,X+w,Y+h,ra);x.arcTo(X+w,Y+h,X,Y+h,ra);x.arcTo(X,Y+h,X,Y,ra);x.arcTo(X,Y,X+w,Y,ra);x.closePath()}
function rcSombra(x,b,y,a){x.shadowColor='rgba(60,40,20,'+a+')';x.shadowBlur=b;x.shadowOffsetY=y}
function rcLibro(){var r=estado,v=rcVentana('📖 Preparando tu libro');v.paso('Reuniendo los mensajes…',.02);
  return rcHazLibro(r,v).then(function(x){if(x)rcListo(v,'📖 Tu libro está listo',x.b,'libro-de-recuerdos-'+bodaSlug(r.nombre)+'.pdf',RCIOS?'⬇️ Guardar mi libro':'⬇️ Descargar mi libro (PDF)')}).catch(function(e){if(v.viva)v.error(e,rcLibro)})}
async function rcHazLibro(r,v){
  var L=await rcTope(bodaDatos(),30000);if(!v.viva)return;L.regalos.forEach(function(g){if(g.mf)rcMsj(g.mf)});rcPide(L);
  var W=794,H=1123,I=L.info||{},oc=I.ocasion||r.ocasion,bd=!!(fiesDe(r)||FIES[oc]),rec=(I.tipo||r.tipo)==='recuerdo',T=function(t){return bd?txv(t,{ocasion:oc}):t},d=ESC[r.tema]||{},cols=d.img||['#173d2f','#0b2219'];
  var BD=I.boda||r.boda||{},nom=bd?(SOLO[oc]?(BD.n1||r.nombre):(BD.n1&&BD.n2?BD.n1+' & '+BD.n2:String(r.nombre||'').replace(/\s+y\s+/i,' & '))):(tituloDe(r)+' '+r.nombre).trim(),fecha=L.fecha||r.abre_txt||'',marco=bd&&(I.nivel||r.nivel||0)>=2;
  await rcTope(window.jspdf?1:cargaJS('https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js'),30000);
  await rcTope(Promise.all([bodaFuentes(),document.fonts.load('900 40px Fraunces'),document.fonts.load('600 20px Nunito')]),12000).catch(function(){});
  var png=await rcTope(portadaPNG(escenaSVG(L.regalos,{tema:r.tema,abre:r.abre}),cols),15000).catch(function(){return ''});
  var M=document.createElement('canvas').getContext('2d'),FT='600 19px Nunito,sans-serif',LH=28,AN=666,TX=536,X0=64;if(bd){FT='italic 500 20px Fraunces,Georgia,serif';LH=30;AN=638;X0=78}
  var Y0=bd?84:60,Y1=H-(bd?90:70),pags=[{t:'cov'}],A=L.album||[],i,k;
  for(k=0;k<A.length;k+=4)pags.push({t:'alb',a:A.slice(k,k+4).map(function(_,j){return k+j}),tit:!k});
  /* mensajes: se miden y se reparten; uno muy largo sigue en la página siguiente */
  var act=null,y=0,prim=true;function nueva(){act={t:'msj',m:[],tit:prim};pags.push(act);y=Y0+(prim?(bd?96:84):0);prim=false}
  for(i=0;i<L.regalos.length;i++){var g=L.regalos[i],f='',fw=0,fh=0;if(!v.viva)return;if(i%3===0)v.paso('Leyendo mensaje '+(i+1)+' de '+L.regalos.length+'…',.05+.2*i/L.regalos.length);
    if(g.mf){f=await rcMsj(g.mf);var im=f?await rcTope(cargaImg(f),15000).catch(function(){return null}):null;if(im){fw=im.naturalWidth;fh=im.naturalHeight;rcSuelta(im)}else f=''}
    if(f){if(marco){fw=1080;fh=1350}if(bd){var s0=Math.min(220/fw,290/fh);fw*=s0;fh*=s0}else{var s1=Math.min(TX/fw,300/fh);fw*=s1;fh*=s1}}
    M.font=FT;var tw=bd?AN-52-(f?fw+26:0):TX,ls=rcLineas(M,g.mensaje,tw),pie=(bd?0:(g.mv?24:0))+26,ini=0,seg=0;
    do{if(!act)nueva();var fin=ini,otros=bd?66:40,lib=Y1-y-otros,todo=ls.length-ini,need=bd?Math.max(todo*LH+pie+8,f?fh:0):todo*LH+(f?fh+16:0)+pie+8;
      if(need<=lib){fin=ls.length;var h=need+otros;act.m.push({g:g,i:i,l:ls.slice(ini),y:y,h:h,f:f,fw:fw,fh:fh,ult:1});y+=h+20;ini=fin;break}
      if(act.m.length||act.tit&&need<=Y1-Y0-otros){nueva();continue}
      var cab=Math.max(1,Math.min(todo-1||1,Math.floor((lib-8)/LH)));if(todo<=1){/* solo falta la foto o la firma */act.m.push({g:g,i:i,l:ls.slice(ini),y:y,h:Math.min(need+otros,Y1-y),f:f,fw:fw,fh:fh,ult:1});y=Y1;break}
      act.m.push({g:g,i:i,l:ls.slice(ini,ini+cab),y:y,h:cab*LH+otros,f:'',ult:0});ini+=cab;nueva()}while(++seg<60)}
  var ns=[];L.regalos.forEach(function(g){var n=(g.de||'').trim();if(n&&ns.indexOf(n)<0)ns.push(n)});pags.push({t:'fin'});
  function grad(x,a,b){var q=x.createLinearGradient(0,0,0,H);q.addColorStop(0,a);q.addColorStop(1,b);x.fillStyle=q;x.fillRect(0,0,W,H)}
  function papel(x){if(!bd){x.fillStyle='#fbf7ef';x.fillRect(0,0,W,H);return}grad(x,'#fffaf2','#f5eadb');x.strokeStyle='#c9a35a';x.lineWidth=3;rcCaja(x,27,27,W-54,H-54,22);x.stroke();x.strokeStyle='#e3c991';x.lineWidth=1;rcCaja(x,38,38,W-76,H-76,16);x.stroke()}
  function cen(x,t,y,font,col,lh,max,alfa){x.textAlign='center';x.font=font;x.fillStyle=col;x.globalAlpha=alfa||1;rcLineas(x,t,max||620).forEach(function(l){x.fillText(l,W/2,y);y+=lh});x.globalAlpha=1;return y}
  function anillos(x,y){if(oc!=='boda'&&oc!=='aniversario'){x.textAlign='center';x.fillStyle='#000';x.font='40px sans-serif';x.fillText(txv('💍',{ocasion:oc}),W/2,y+14);return}x.strokeStyle='#c9a35a';x.lineWidth=4;[-13,13].forEach(function(q){x.beginPath();x.arc(W/2+q,y,20,0,7);x.stroke()})}
  async function pinta(x,p,num){var im,q,yy;x.textBaseline='alphabetic';
    if(p.t==='cov'){if(bd){papel(x);x.fillStyle='#b8893a';cen(x,T('Nuestra boda').toUpperCase(),110,'800 15px Nunito,sans-serif','#b8893a',20);anillos(x,152);yy=cen(x,nom,238,'italic 900 '+(nom.length>24?46:60)+'px Fraunces,Georgia,serif','#3d2f2a',62,640);yy-=18;
        if(fecha)yy=cen(x,T(oc==='boda'?'Unieron sus vidas el ':'')+fecha,yy,'800 18px Nunito,sans-serif','#b8893a',28);if(BD.cer)yy=cen(x,'⛪ '+BD.cer,yy,'600 17px Nunito,sans-serif','#6b5a48',26);if(BD.rec||BD.ciu)yy=cen(x,(BD.rec?'🥂 '+BD.rec:'')+(BD.rec&&BD.ciu?' · ':'')+(BD.ciu||''),yy,'600 17px Nunito,sans-serif','#6b5a48',26);if(BD.pad)yy=cen(x,T('Padrinos: ')+BD.pad,yy,'italic 600 15px Nunito,sans-serif','#8a7560',24)}
      else{grad(x,cols[0],cols[1]);cen(x,rec?'LIBRO DE RECUERDOS':'LIBRO DE MENSAJES',92,'700 15px Nunito,sans-serif','#fff',20,620,.85);yy=cen(x,nom,150,'900 46px Fraunces,Georgia,serif','#fff',52,660)-20}
      if(png){im=await rcTope(cargaImg(png),15000).catch(function(){return null});if(im){var ih=Math.min(bd?540:660,H-yy-170),iw=ih*im.width/im.height,ix=(W-iw)/2;x.save();rcSombra(x,40,16,.35);x.fillStyle=bd?'#fff':cols[1];rcCaja(x,ix,yy,iw,ih,24);x.fill();x.restore();x.save();rcCaja(x,ix,yy,iw,ih,24);x.clip();x.drawImage(im,ix,yy,iw,ih);x.restore();if(bd){x.strokeStyle='#fff';x.lineWidth=6;rcCaja(x,ix,yy,iw,ih,24);x.stroke()}yy+=ih;rcSuelta(im)}}
      var nm=L.regalos.length+' '+(L.regalos.length===1?'mensaje':'mensajes');if(bd){yy=cen(x,'Libro de recuerdos',yy+48,'italic 500 26px Fraunces,Georgia,serif','#3d2f2a',28);cen(x,nm+T(' de quienes nos acompañaron'),yy,'600 16px Nunito,sans-serif','#8a7560',22)}else{cen(x,nm+(L.fecha?' · '+L.fecha:''),yy+46,'600 20px Nunito,sans-serif','#fff',26,640,.95);cen(x,'miarbol.ultraofertas.mx',H-38,'600 14px Nunito,sans-serif','#fff',20,640,.8)}return}
    if(p.t==='fin'){if(bd){papel(x);anillos(x,230);yy=cen(x,T('Gracias por ser parte de nuestro día'),310,'italic 900 42px Fraunces,Georgia,serif','#3d2f2a',50,560)+20}else{grad(x,cols[0],cols[1]);yy=cen(x,rec?'Con amor, de quienes te recuerdan':'Con cariño, de',Math.max(150,330-ns.length*4),'900 38px Fraunces,Georgia,serif','#fff',46,620)+24}
      var fs=21,ln;do{x.font='600 '+fs+'px Nunito,sans-serif';ln=rcLineas(x,ns.join(' · '),600);fs--}while(ln.length*fs*1.7>H-yy-(bd?230:110)&&fs>9);yy=cen(x,ns.join(' · '),yy,'600 '+(fs+1)+'px Nunito,sans-serif',bd?'#5a4a3e':'#fff',(fs+1)*1.7,600);
      if(bd){cen(x,'Con amor,',yy+40,'italic 500 26px Fraunces,Georgia,serif','#3d2f2a',30);cen(x,nom,yy+84,'italic 900 36px Fraunces,Georgia,serif','#3d2f2a',40,600)}cen(x,'Hecho con cariño en miarbol.ultraofertas.mx',H-(bd?60:38),'600 14px Nunito,sans-serif',bd?'#a8977f':'#fff',20,640,.85);return}
    papel(x);cen(x,nom+' · '+num,H-(bd?54:30),'600 13px Nunito,sans-serif',bd?'#a8977f':'#9a8c78',16,600);var FH=(bd?'italic ':'')+'900 38px Fraunces,Georgia,serif';
    if(p.t==='alb'){yy=Y0;if(p.tit){cen(x,bd?T('Nuestra historia'):'Las fotos de '+r.nombre,yy+36,FH,'#3d2f2a',42,640);yy+=70}else yy+=20;
      var n=p.a.length,cw=n===1?520:300,fil=Math.ceil(n/2),mh=n===1?700:Math.min(410,(Y1-yy-(fil-1)*24)/fil);if(n===2){cw=310;mh=430}
      for(q=0;q<n;q++){if(!v.viva)return;var c=await rcTope(rcAlbum(r,L,p.a[q]),100000).catch(function(){return null});if(!c)continue;var s=Math.min(cw/c.width,mh/c.height),w=c.width*s,h=c.height*s,col=(n===3&&q===2)||n===1?W/2:(q%2?W/2+167:W/2-167),fy=yy+Math.floor(q/2)*(mh+24)+(mh-h)/2;x.save();rcSombra(x,22,8,.22);x.fillStyle='#fff';x.fillRect(col-w/2,fy,w,h);x.restore();x.drawImage(c,col-w/2,fy,w,h);rcSuelta(c)}return}
    if(p.tit)cen(x,bd?T('Lo que nos dejaron'):(rec?'Mensajes de cariño':'Los mensajes para '+r.nombre),Y0+36,FH,'#3d2f2a',42,650);
    for(q=0;q<p.m.length;q++){var m=p.m[q],g=m.g;x.save();rcSombra(x,10,2,.1);x.fillStyle='#fff';rcCaja(x,X0,m.y,AN,m.h,16);x.fill();x.restore();im=null;if(m.f){im=await rcTope(cargaImg(m.f),15000).catch(function(){return null});if(im&&marco){var mc=marcoAlbum0(im,mfDe(r),r,L.fecha||'','');rcSuelta(im);im=mc}}
      var tx,ty;if(bd){x.strokeStyle='#ecdcc0';x.lineWidth=1;rcCaja(x,X0,m.y,AN,m.h,16);x.stroke();tx=X0+26+(m.f?m.fw+26:0);if(im)x.drawImage(im,X0+26,m.y+(m.h-m.fh)/2,m.fw,m.fh);x.textAlign='left';x.fillStyle='#d9b36a';x.font='900 54px Fraunces,Georgia,serif';x.fillText('“',tx-4,m.y+52);ty=m.y+66}
      else{x.save();rcCaja(x,X0,m.y,AN,m.h,16);x.clip();x.fillStyle=colDe(g)||'#c9a46a';x.fillRect(X0,m.y,8,m.h);x.restore();x.textAlign='left';x.fillStyle='#000';x.font='36px sans-serif';x.fillText(g.emoji||'💌',X0+30,m.y+50);tx=X0+92;ty=m.y+40}
      x.font=FT;x.fillStyle=bd?'#3d2f2a':'#2b2620';m.l.forEach(function(l){x.fillText(l,tx,ty);ty+=LH});
      if(m.ult){if(!bd&&im){x.save();rcCaja(x,tx,ty-12,m.fw,m.fh,12);x.clip();x.drawImage(im,tx,ty-12,m.fw,m.fh);x.restore();ty+=m.fh+16}if(!bd&&g.mv){x.font='600 14px Nunito,sans-serif';x.fillStyle='#8a7a64';x.fillText('🎙️ Incluía una nota de voz',tx,ty);ty+=24}
        var fi='— '+(g.de||(bd?'Alguien que los quiere':'Alguien que te quiere'))+(bd?' '+(g.emoji||''):(g.cuando?' · '+g.cuando:'')),fz=16;do{x.font='800 '+fz+'px Nunito,sans-serif'}while(x.measureText(fi).width>(bd?AN-52-(m.f?m.fw+26:0):TX)&&--fz>9);x.fillStyle=bd?'#a0705a':'#6b5a44';x.fillText(fi,tx,ty+4)}rcSuelta(im)}}
  var pdf=new window.jspdf.jsPDF({unit:'px',format:[W,H],hotfixes:['px_scaling'],compress:false});
  for(i=0;i<pags.length;i++){if(!v.viva)return;v.paso('Armando página '+(i+1)+' de '+pags.length+'…',.25+.72*i/pags.length);var ok=false;
    for(var esc2 of [1.75,1.25]){var cv=document.createElement('canvas');cv.width=Math.round(W*esc2);cv.height=Math.round(H*esc2);var x=cv.getContext('2d');if(!x)continue;x.scale(esc2,esc2);await pinta(x,pags[i],i+1);if(!v.viva){rcSuelta(cv);return}var u=cv.toDataURL('image/jpeg',.88);rcSuelta(cv);if(u.length>3000){if(i)pdf.addPage([W,H]);pdf.addImage(u,'JPEG',0,0,W,H);ok=true;break}}
    if(!ok)throw new Error('A tu teléfono le falta memoria para armar el libro. Cierra otras pestañas e intenta de nuevo.');await new Promise(function(s){setTimeout(s,15)})}
  return {b:pdf.output('blob'),n:pags.length}}
function libro(soloImg){if(!soloImg)return rcLibro();var r=estado,v=rcVentana('🖼️ Imagen del árbol');
  return rcTope(bodaDatos(),30000).then(function(L){var d=ESC[r.tema]||{};return rcTope(portadaPNG(escenaSVG(L.regalos,{tema:r.tema,abre:r.abre}),d.img||['#173d2f','#0b2219']),20000)}).then(function(p){if(!p)throw new Error('No se pudo crear la imagen.');return rcTope(cargaImg(p),15000)}).then(function(im){if(!v.viva)return;v.cierra();return rcGaleria('🖼️ Imagen del árbol',[{nom:'arbol-'+bodaSlug(r.nombre)+'.jpg',f:function(){var c=document.createElement('canvas');c.width=im.naturalWidth;c.height=im.naturalHeight;c.getContext('2d').drawImage(im,0,0);return c}}])}).catch(function(e){if(v.viva)v.error(e,function(){libro(1)})})}
/* Árbol de recuerdo: quita lo que no va con el duelo (ventas, regalos, cuenta regresiva) */
function ajustaRecuerdo(r){if(r.tipo!=='recuerdo')return;
  ['#deseos','#ideas','#tarjetas','#compartir-tips'].forEach(function(s){var e=$(s);if(e){var sc=e.closest('section');(sc||e).style.display='none'}});
  Array.prototype.forEach.call(document.querySelectorAll('.canales,.nivel-chip,[data-abrir],.p-intercambio'),function(e){var sc=e.classList.contains('canales')?e.closest('section'):null;(sc||e).style.display='none'});
  Array.prototype.forEach.call(document.querySelectorAll('[data-regalar]'),function(b){b.textContent='🕯️ Dejar un mensaje'});
  Array.prototype.forEach.call(document.querySelectorAll('a[href="#deseos"]'),function(b){b.style.display='none'});
  Array.prototype.forEach.call(document.querySelectorAll('a[href="#tarjetas"]'),function(b){b.style.display='none'});
  Array.prototype.forEach.call(document.querySelectorAll('.hero p'),function(p){if(/bajo el árbol|secreto|se abren|se abrieron/.test(p.textContent))p.innerHTML='<b>'+r.regalos.length+'</b> '+(r.regalos.length===1?'mensaje de cariño':'mensajes de cariño')})}
document.addEventListener('click',function(e){var b=e.target.closest('[data-premium],[data-libro],[data-libro-img]');if(!b||!estado)return;e.preventDefault();
  if(b.hasAttribute('data-premium'))modalPremium();else libro(b.hasAttribute('data-libro-img'))});
function canalesHTML(){return '<div class="canales"><h3 style="font-family:Fraunces,serif">¿Buscas ideas de regalo con descuento real?</h3><p>Todos los días publicamos ofertas verificadas. Recíbelas gratis en tu celular.</p><div class="acciones"><a class="btn tg" href="'+esc(C.tg)+'" rel="nofollow">Telegram</a><a class="btn btn-wa" href="'+esc(C.wa)+'" rel="nofollow">WhatsApp</a></div></div>'}

/* ---------- Crear ---------- */
/* v19: boton grande de crear arriba; lleva al formulario */
document.addEventListener('click',function(e){var b=e.target.closest('[data-ir-crear],.top .mini');var f=document.getElementById('crear');if(!b||!f)return;e.preventDefault();f.scrollIntoView({behavior:'smooth',block:'start'});setTimeout(function(){var n=document.getElementById('c-nombre');if(n)try{n.focus({preventScroll:true})}catch(_){}},650)});
/* v47: crear el árbol como asistente, una pregunta a la vez */
function crearWizard(){var cd=$('#crear');if(!cd||cd.getAttribute('data-wzon'))return;cd.setAttribute('data-wzon','1');
 function lb(id){var x=$(id);return x?x.closest('label')||x:null}function prev(id){var x=$(id);return x?x.previousElementSibling:null}
 var tipos=cd.querySelector('.tipos'),ST=[
  {t:'¿Qué celebras?',s:'Toca tu evento y te guiamos paso a paso: el diseño, la música, los textos y las invitaciones se adaptan a él.',e:[$('#c-ev-w')],ocul:[$('#c-ev-w')&&$('#c-ev-w').firstElementChild],val:function(){if(!$('input[name=oc]:checked'))return 'Toca lo que vas a celebrar.'}},
  {t:'¿Para quién es el árbol?',s:'Elige para quién es y escribe su nombre. Así lo verán tus invitados.',e:[tipos&&tipos.previousElementSibling,tipos,lb('#c-nombre'),$('#c-boda-w')],ocul:[tipos&&tipos.previousElementSibling],val:function(){if(!$('#c-nombre').value.trim())return 'Escribe de quién es el árbol.'}},
  {t:'¿Cuándo se abren los mensajes?',s:'Ese día se podrán leer todos los mensajes secretos. Puedes cambiar la fecha o la hora si quieres.',e:[$('#c-fecha-w'),$('#c-hora-w'),$('#c-otra')]},
  {t:'Elige el diseño',s:'Toca un diseño y mira cómo queda. Puedes cambiarlo después cuando quieras.',e:[prev('#c-dis'),$('#c-dis'),$('#c-ac-w')],ocul:[prev('#c-dis')],fn:function(d){var aw=$('#c-ac-w'),ad=$('#c-ad');if(!aw||aw.getAttribute('data-vm'))return;aw.setAttribute('data-vm','1');aw.classList.add('pocos');var bm=document.createElement('button');bm.type='button';bm.className='btn btn-claro btn-sm vm-col';bm.textContent='Ver más colores';bm.onclick=function(){aw.classList.toggle('pocos');bm.textContent=aw.classList.contains('pocos')?'Ver más colores':'Ver menos colores'};ad.parentNode.insertBefore(bm,ad);var dt=document.createElement('details');dt.className='wz-mas';dt.innerHTML='<summary>✨ Más detalles del árbol <small>(opcional: remate, luces y esferas)</small></summary>';ad.parentNode.insertBefore(dt,ad);dt.appendChild(ad)}},
  {t:'Elige la música',s:'Suena de fondo cuando alguien abre tu árbol. Tócala para escucharla.',e:[prev('#c-mus'),$('#c-mus')],ocul:[prev('#c-mus')]},
  {t:'¿Público o privado?',s:'Si es privado, solo entra quien tenga la contraseña que tú elijas. Ideal para un bebé o la familia.',e:[cd.querySelector('.c-priv-l'),$('#c-pw-w'),$('#c-rol-w')],val:function(){var p=$('#c-priv');if(p&&p.checked&&$('#c-pw').value.trim().length<6)return 'La contraseña debe tener mínimo 6 letras o números.'}},
  {t:'Últimos detalles',s:'Son opcionales: ayudan a tus invitados a elegir un regalo. Luego toca «Crear mi árbol gratis».',e:[lb('#c-tope'),lb('#c-correo'),$('#c-acepto-w'),$('#c-err'),$('#c-btn'),$('#c-btn')&&$('#c-btn').nextElementSibling]}];
 var cab=document.createElement('div');cab.className='wz-cab';cd.insertBefore(cab,cd.children[1]||null);
 ST.forEach(function(p,i){if(p.fn)try{p.fn()}catch(_){}var d=document.createElement('div');d.className='wz-paso';d.setAttribute('data-wz',i);d.innerHTML='<div class="wz-err err"></div>';
  p.e.forEach(function(el){if(el)d.insertBefore(el,d.lastChild)});(p.ocul||[]).forEach(function(el){if(el)el.style.display='none'});
  var nav=document.createElement('div');nav.className='wz-nav';nav.innerHTML=(i?'<button type="button" class="btn btn-claro" data-wz-ir="'+(i-1)+'">← Atrás</button>':'<span></span>')+(i<ST.length-1?'<button type="button" class="btn btn-pino" data-wz-ir="'+(i+1)+'">Siguiente →</button>':'');d.appendChild(nav);cd.appendChild(d);p.d=d});
 var cur=0;function ir(n,scroll){cur=n;ST.forEach(function(p,i){p.d.style.display=i===n?'':'none'});
  cab.innerHTML='<div class="wz-bar"><div style="width:'+Math.round((n+1)*100/ST.length)+'%"></div></div><p class="wz-n">Paso '+(n+1)+' de '+ST.length+'</p><h3 class="wz-t">'+ST[n].t+'</h3><p class="wz-s">'+ST[n].s+'</p>';
  if(scroll){var y=cd.getBoundingClientRect().top+scrollY-70;if(Math.abs(scrollY-y)>40)scrollTo({top:y,behavior:'smooth'})}}
 cd.addEventListener('click',function(e){var b=e.target.closest('[data-wz-ir]');if(!b)return;e.preventDefault();var n=+b.getAttribute('data-wz-ir');if(n>cur&&ST[cur].val){var m=ST[cur].val();if(m){ST[cur].d.querySelector('.wz-err').textContent=m;return}}ST[cur].d.querySelector('.wz-err').textContent='';ir(n,1)});
 var t=cd.querySelector('h2');if(t)t.textContent='Crea tu árbol';
 var KB='uoarbol_borrador',F=['c-nombre','c-fecha','c-hora','c-tope','c-correo'];
 function guarda(){try{var o={p:cur,oc:($('input[name=oc]:checked')||{}).value,tp:($('input[name=tipo]:checked')||{}).value,pv:($('#c-priv')||{}).checked?1:0,t:(cd.querySelector('[data-sel-tema].activo')||{getAttribute:function(){return ''}}).getAttribute('data-sel-tema'),f:{}};F.forEach(function(id){var x=document.getElementById(id);if(x)o.f[id]=x.value});
  (typeof BODA_K!=='undefined'?BODA_K:[]).forEach(function(k){var x=document.getElementById('c-b'+k[0]);if(x&&x.value)o.f['c-b'+k[0]]=x.value});localStorage.setItem(KB,JSON.stringify(o))}catch(_){}}
 var b0=null;try{b0=JSON.parse(localStorage.getItem(KB)||'null')}catch(_){}if(b0&&(!b0.oc||b0.oc in EV_DIA&&evFalta(b0.oc)>60))b0=null; /* v55: un borrador de una fiesta que ya pasó no regresa */var evh=/ev=/.test(location.hash);
 if(b0&&!evh){try{if(b0.oc){var ro=document.getElementById('oc-'+b0.oc);if(ro&&!ro.checked)ro.click()}if(b0.tp){var rt=document.getElementById('tp-'+b0.tp);if(rt&&!rt.checked)rt.click()}for(var id in b0.f){var x=document.getElementById(id);if(x){x.value=b0.f[id];x.dispatchEvent(new Event('input',{bubbles:true}))}}
   if(b0.pv){var pv=$('#c-priv');if(pv&&!pv.checked)pv.click()}if(b0.t){var bt=cd.querySelector('[data-sel-tema="'+b0.t+'"]');if(bt)bt.click()}}catch(_){}
  var av=document.createElement('p');av.className='wz-bor';av.innerHTML='💾 Recuperamos lo que llevabas. <a href="#" data-wz-borra>Empezar de nuevo</a>';cab.parentNode.insertBefore(av,cab.nextSibling)}
 cd.addEventListener('input',guarda);cd.addEventListener('change',guarda);cd.addEventListener('click',function(e){if(e.target.closest('[data-wz-borra]')){e.preventDefault();try{localStorage.removeItem(KB)}catch(_){}location.reload();return}setTimeout(guarda,50)});
 ir(b0&&!evh&&b0.oc&&b0.p>0&&b0.p<ST.length?b0.p:0,0);
 [].forEach.call(cd.querySelectorAll('input[name=oc]'),function(x){x.addEventListener('change',function(){setTimeout(function(){if(cur===0)ir(1,1)},420)});var l=x.nextElementSibling;if(l)l.addEventListener('click',function(){if(x.checked&&cur===0)setTimeout(function(){if(cur===0)ir(1,1)},420)})})}
function pantallaCrear(){
  document.title='Crea tu árbol de regalos y deseos | UltraOfertas';
  app.innerHTML='<section class="hero"><div class="nieve" id="nv"></div><div class="wrap grid2">'+
  '<div><h1 class="h-crear" aria-label="Tu árbol de regalos y deseos para cualquier celebración"><span class="rot-a">Un árbol para</span> <em id="rot-t">'+EV_PARA[EV_ORDEN[0]]+'</em></h1><p class="rot-s" id="rot-s">'+evOfrece(EV_ORDEN[0])+'</p>'+'<div class="escena" id="esc">'+escenaSVG(muestra(12))+'</div>'+'<a class="btn btn-oro cta-crear" href="#crear" data-ir-crear id="rot-b">'+EVENTOS[EV_ORDEN[0]].e+' Crear uno así, gratis</a>'+actividadHTML()+'<p class="lead">Crea tu árbol gratis y compártelo: tus amigos y familia te dejan mensajes secretos que solo tú lees cuando se abre en '+evLista()+', tu cumpleaños o la fecha que elijas. Elige entre más de 25 diseños con música. Y si alguien quiere regalarte algo, verá tu lista de deseos.</p></div>'+
  '<div class="tarjeta" id="crear"><h2 style="font-size:26px">Crea tu árbol</h2>'+
  '<span style="font-weight:800;font-size:14.5px;display:block;margin-bottom:6px">¿Para quién es?</span>'+
  '<div class="ocs ev8 tipos">'+TIPOS.map(function(t,i){return '<input type="radio" name="tipo" id="tp-'+t[0]+'" value="'+t[0]+'"'+(i===0?' checked':'')+'><label for="tp-'+t[0]+'">'+t[1]+'<small>'+t[2]+'</small></label>'}).join('')+'</div>'+
  '<label class="campo" style="margin-top:12px"><span id="c-nombre-l">¿De quién es el árbol?</span><input id="c-nombre" maxlength="40" placeholder="Ej. Ana"></label>'+
  '<div id="c-ev-w"><span style="font-weight:800;font-size:14.5px;display:block;margin-bottom:6px">1. ¿Qué celebras?</span>'+
  '<div class="ocs ev8 ev9">'+EV_ORDEN.map(function(k,i){var e=EVENTOS[k];return '<input type="radio" name="oc" id="oc-'+k+'" value="'+k+'"><label for="oc-'+k+'">'+e.e+' '+e.n+'<small>'+evCuando(k,i)+'</small></label>'}).join('')+'</div><input type="radio" name="oc" id="oc-memoria" value="memoria" hidden></div>'+
  bodaCamposHTML()+'<label class="campo oculto" id="c-fecha-w" style="margin-top:12px"><span id="c-fecha-l">¿Qué día se abre?</span><input type="date" id="c-fecha"></label>'+
  '<label class="campo oculto" id="c-hora-w"><span>¿A qué hora se abre?</span><input type="time" id="c-hora" value="00:00"></label><a href="#" id="c-otra" style="display:inline-block;margin:10px 0 2px;font-weight:800;font-size:14px;color:var(--pino)">⏰ Elegir otra fecha u hora</a>'+
  '<label class="c-priv-l"><input type="checkbox" id="c-priv"> <span><b>🔒 Hacerlo privado</b><br><small>Solo entra quien tenga la contraseña que tú elijas. Ideal para tu bebé, tu familia y amigos cercanos.</small></span></label><label class="campo oculto" id="c-pw-w"><span>Contraseña para entrar</span><input id="c-pw" maxlength="40" autocomplete="off" placeholder="Mínimo 6 letras o números"></label><label class="campo oculto" id="c-rol-w"><span>¿Quién eres?</span>'+rolSel('c-rol','')+'</label>'+
  '<span style="font-weight:800;font-size:14.5px;display:block;margin:14px 0 2px">2. Elige el diseño</span><div class="disenos" id="c-dis"></div><div id="c-ac-w"><span style="font-weight:800;font-size:14.5px;display:block;margin:4px 0 6px">🎨 Color del árbol</span><div id="c-ac"></div><div id="c-ad"></div></div>'+
  '<span style="font-weight:800;font-size:14.5px;display:block;margin:4px 0 2px">3. Música de fondo</span><div class="musicas" id="c-mus"></div>'+
  '<label class="campo" style="margin-top:12px"><span>Presupuesto sugerido para regalarte (opcional)</span><select id="c-tope"><option value="0">Sin tope</option><option value="200">Hasta $200</option><option value="300">Hasta $300</option><option value="500">Hasta $500</option><option value="800">Hasta $800</option><option value="1000">Hasta $1,000</option><option value="2000">Hasta $2,000</option></select><small>Sirve para sugerir ideas de regalo con descuento a tus invitados.</small></label>'+
  '<label class="campo"><span>Tu correo para recibir tarjetas de regalo (opcional)</span><input id="c-correo" type="email" inputmode="email" maxlength="120" placeholder="tu@correo.com" autocomplete="email"><small>Si lo pones, tus invitados podrán regalarte una tarjeta digital de Amazon: les diremos que la manden a este correo. No lo usamos para nada más.</small></label>'+
  '<label id="c-acepto-w" class="oculto" style="display:flex;gap:8px;align-items:flex-start;margin:-4px 0 12px;font-size:14px"><input type="checkbox" id="c-acepto" style="margin-top:3px"> Acepto que quien abra mi árbol y elija regalarme una tarjeta vea este correo para mandármela.</label>'+
  '<div class="err" id="c-err"></div><button class="btn btn-oro" id="c-btn" style="width:100%;margin-top:6px">Crear mi árbol gratis</button>'+
  '<p style="font-size:13px;color:var(--gris);margin:10px 0 0;text-align:center">Sin registro. Solo un nombre.</p><p style="font-size:14px;margin:8px 0 0;text-align:center"><a href="'+C.home+'mis-arboles/" style="color:var(--pino);font-weight:800">🌳 ¿Ya tienes cuenta? Ver mis árboles</a></p></div></div></section>'+
  '<section class="secc" style="padding-bottom:0"><div class="wrap centro"><h2>¿Te pasaron un código?</h2><p class="intro" style="margin-bottom:0">Escribe el código del árbol para dejarle un mensaje secreto.</p><form class="buscar-cod" id="f-cod"><input id="i-cod" maxlength="6" placeholder="ABC234" autocomplete="off" aria-label="Código del árbol"><button class="btn btn-pino">Ir al árbol</button></form><div class="err" id="cod-err" style="margin-top:6px"></div></div></section>'+
  '<section class="secc"><div class="wrap"><h2>Así funciona</h2><p class="intro">Tres pasos y listo. Funciona en cualquier celular, sin instalar nada.</p><div class="pasos">'+
  '<div class="paso"><b class="n">1</b><h3>Crea tu árbol</h3><p>Ponle tu nombre, elige qué celebras, el diseño y la música. Se abre en la fecha del evento o el día que tú elijas.</p></div>'+
  '<div class="paso"><b class="n">2</b><h3>Arma tu lista de deseos</h3><p>Pega el enlace de lo que te gustaría de Amazon, Mercado Libre u otra tienda. Nosotros sacamos la foto y el precio.</p></div>'+
  '<div class="paso"><b class="n">3</b><h3>Compártelo</h3><p>Mándalo por WhatsApp o redes. Te dejan mensajes secretos que solo tú lees cuando se abre el árbol. Si además quieren regalarte algo (siempre opcional), ven tu lista o te mandan una tarjeta.</p></div>'+
  '</div></div></section><section class="secc" style="padding-top:0"><div class="wrap"><div class="panel centro" style="background:#eef6ff;border-color:#cfe0f5"><h3>👥 ¿Organizas un intercambio o amigo secreto?</h3><p style="margin:0 0 12px">Escribe los nombres y nosotros sorteamos. Cada quien recibe su enlace por WhatsApp con su amigo secreto y su lista de deseos.</p><a class="btn btn-pino" href="'+C.base+'intercambio/">Organizar intercambio gratis</a></div></div></section><section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+'</div></section>';
  var selT='clasico',selM='nochepaz',selAC='pino',selAD={pu:'',pc:'',lu:'',bo:''},heroC=document.querySelector('.hero'),OTRA=false;
  function ocSel(){var x=$('input[name=oc]:checked');return x?x.value:''}
  function opciones(){var oc=ocSel()||EV_ORDEN[0],ev=EVENTOS[oc];if(ocSel()){giraPara();rotTxt(oc)}var bw=$('#c-boda-w');if(bw){bw.classList.toggle('oculto',!FIES[oc]);if(FIES[oc]){var tt=bw.querySelector('span');if(tt)tt.firstChild.textContent=FIES[oc].datos+' ';camposDe(oc).forEach(function(k){var inp=document.getElementById('c-b'+k[0]);if(inp){inp.placeholder=k[2];var lb=inp.previousElementSibling;if(lb)lb.textContent=k[1]}})}}var fl=$('#c-fecha-l');if(fl)fl.textContent=FIES[oc]?FIES[oc].dia:'¿Qué día se abre?';if(oc==='boda'){var tp=$('#tp-pareja');if(tp&&!tp.checked){tp.checked=true;tp.dispatchEvent(new Event('change',{bubbles:true}))}}if(FIES[oc]){var ch=$('#c-hora');if(ch&&ch.value==='00:00')ch.value='23:59'}if(ev.d.indexOf(selT)<0)selT=ev.d[0];if(ev.m.indexOf(selM)<0&&selM!=='no')selM=ev.m[0];
    $('#c-fecha-w').classList.toggle('oculto',!ev.fecha&&!OTRA);$('#c-hora-w').classList.toggle('oculto',!ev.fecha&&!OTRA);$('#c-otra').classList.toggle('oculto',!!ev.fecha||OTRA||oc==='memoria');
    $('#c-dis').innerHTML=ev.d.map(function(k){return disenoBtn(k,k===selT,'data-sel-tema')}).join('');
    $('#c-mus').innerHTML=musicasHTML(ev,selM,'data-sel-mus');verPrevia()}
  function verPrevia(){var ac=TEMAS[selT]?selAC:'';$('#c-ac-w').classList.toggle('oculto',!TEMAS[selT]);$('#c-ac').innerHTML=acolHTML(selAC,'data-sel-ac');var est0={ac:ac,pu:selAD.pu,pc:selAD.pc,lu:selAD.lu,bo:selAD.bo},AD0=adDe({estilo:est0,tema:selT});$('#c-ad').innerHTML=TEMAS[selT]?adornosHTML(AD0,'sel-'):'';$('#esc').innerHTML=escenaSVG(muestra(12),{tema:selT,ac:ac,ad:AD0});a3Limpia();a3Monta($('#esc'),{tema:selT,regalos:muestra(14),estilo:est0},{});if(!DOCK.esc||!document.body.contains(DOCK.esc))dockEscena($('#esc'),function(){return [$('#c-dis'),$('#c-ac-w'),$('#c-mus')]});fondoHero(heroC,selT);heroC.classList.toggle('claro',!!(ESC[selT]&&ESC[selT].claro));NIEVE.fx=ESC[selT]?ESC[selT].fx:'nieve'}
  var GIRA=0,giraN=0,giraL=evRonda();
  function rotTxt(k){var t=$('#rot-t'),s_=$('#rot-s'),b=$('#rot-b');if(!t)return;t.textContent=EV_PARA[k]||'lo que quieras';s_.textContent=evOfrece(k);b.textContent=EVENTOS[k].e+(ocSel()?' Seguir con mi árbol':' Crear uno así, gratis');b.setAttribute('data-ev',k);ajustaTit();[].forEach.call(document.querySelectorAll('.ocs label.viendo'),function(x){x.classList.remove('viendo')});var l=document.querySelector('label[for="oc-'+k+'"]');if(l&&!ocSel())l.classList.add('viendo')}
  function giraPara(){clearInterval(GIRA);GIRA=0;var E=$('#esc');if(E)E.classList.remove('sale');[].forEach.call(document.querySelectorAll('.ocs label.viendo'),function(x){x.classList.remove('viendo')})}
  function giraUno(){if(!document.getElementById('crear')||ocSel()){giraPara();return}if(document.hidden||heroC.matches(':hover')&&$('#esc').matches(':hover'))return;var r_=heroC.getBoundingClientRect();if(r_.bottom<120)return;
    giraN++;var k=giraL[giraN%giraL.length],ev=EVENTOS[k],t=ev.d[Math.floor(giraN/giraL.length)%ev.d.length],E=$('#esc');E.classList.add('sale');
    setTimeout(function(){if(ocSel())return;var AD0=adDe({estilo:{},tema:t});E.innerHTML=escenaSVG(muestra(12),{tema:t,ac:TEMAS[t]?'pino':'',ad:AD0});a3Limpia();if(TEMAS[t])a3Monta(E,{tema:t,regalos:muestra(14),estilo:{ac:'pino'}},{});fondoHero(heroC,t);heroC.classList.toggle('claro',!!(ESC[t]&&ESC[t].claro));NIEVE.fx=ESC[t]?ESC[t].fx:'nieve';rotTxt(k);E.classList.remove('sale')},280)}
  function gira(){if(ocSel()||matchMedia('(prefers-reduced-motion: reduce)').matches)return;clearInterval(GIRA);GIRA=setInterval(giraUno,3800)}
  function ajustaTit(){var h=document.querySelector('.h-crear');if(!h)return;h.style.fontSize='';var f=parseFloat(getComputedStyle(h).fontSize);while(h.scrollWidth>h.clientWidth+1&&f>14){f-=.5;h.style.fontSize=f+'px'}}
  ajustaTit();addEventListener('resize',ajustaTit);if(document.fonts&&document.fonts.ready)document.fonts.ready.then(ajustaTit);
  nieveCanvas($('#nv'));escenaJS($('#esc'),{alTocar:function(g){burbuja(g,'🎁 ¡Crea el tuyo y que te llenen de mensajes!')}});cargaActividad();opciones();crearWizard();rotTxt(ocSel()||EV_ORDEN[0]);if(!/ev=/.test(location.hash))gira();
  $('#rot-b').addEventListener('click',function(){var k=this.getAttribute('data-ev'),o=k&&document.getElementById('oc-'+k);if(o&&!ocSel())o.click()});
  $('#crear').addEventListener('click',function(e){if(e.target.id==='c-otra'){e.preventDefault();OTRA=true;opciones();return}var ac=e.target.closest('[data-sel-ac]');if(ac){selAC=ac.getAttribute('data-sel-ac');verPrevia();return}var adb=e.target.closest('[data-sel-pu],[data-sel-pc],[data-sel-lu],[data-sel-bo]');if(adb){['pu','pc','lu','bo'].forEach(function(k){if(adb.hasAttribute('data-sel-'+k))selAD[k]=adb.getAttribute('data-sel-'+k)});verPrevia();return}var b=e.target.closest('[data-sel-tema]');if(b){selT=b.getAttribute('data-sel-tema');Array.prototype.forEach.call(document.querySelectorAll('[data-sel-tema]'),function(x){x.classList.toggle('activo',x===b)});verPrevia();return}
    var m=e.target.closest('[data-sel-mus]');if(m){selM=m.getAttribute('data-sel-mus');Array.prototype.forEach.call(document.querySelectorAll('#c-mus .chip'),function(x){x.classList.toggle('activo',x.contains(m))});if(selM!=='no'){SON.fija=0;SON.prueba(selM)}else{SON.para()}}});
  $('#f-cod').addEventListener('submit',function(ev){ev.preventDefault();var c=$('#i-cod').value.trim().toLowerCase().replace(/[^a-z0-9]/g,'');if(c.length!==6){$('#cod-err').textContent='El código tiene 6 letras y números.';return}location.href=C.base+c+'/'});
  $('#c-correo').addEventListener('input',function(){$('#c-acepto-w').classList.toggle('oculto',!this.value.trim())});
  Array.prototype.forEach.call(document.querySelectorAll('input[name=oc]'),function(r){r.addEventListener('change',opciones)});
  $('#c-btn').addEventListener('click',function(){
    var b=this,oc=ocSel()||EV_ORDEN[0];$('#c-err').textContent='';b.disabled=true;b.textContent='Creando…';
    try{var pw0=$('#c-pw')?$('#c-pw').value.trim():'';if(pw0)sessionStorage.setItem('uoarbol_pw_nuevo',pw0)}catch(_){}SON.para();api('crear',{rol:($('#c-rol')||{}).value||'',nombre:$('#c-nombre').value,ocasion:oc,tema:selT,ac:TEMAS[selT]?selAC:'',pu:selAD.pu,pc:selAD.pc,lu:selAD.lu,bo:selAD.bo,musica:selM,fecha:$('#c-fecha-w').classList.contains('oculto')?'':$('#c-fecha').value,hora:$('#c-hora-w').classList.contains('oculto')?'':$('#c-hora').value,tope:$('#c-tope').value,correo:$('#c-correo').value.trim(),acepto:$('#c-acepto').checked?1:'',tipo:(document.querySelector('input[name=tipo]:checked')||{}).value||'yo',privado:$('#c-priv')&&$('#c-priv').checked?1:'',pw:$('#c-pw')?$('#c-pw').value:''},true).then(function(r){
      b.disabled=false;b.textContent='Crear mi árbol gratis';
      if(!r.ok){$('#c-err').textContent=r.error||'No se pudo crear.';return}
      guardaClave(r.codigo,r.clave);try{localStorage.removeItem('uoarbol_borrador')}catch(_){}location.href=C.base+r.codigo+'/#k='+r.clave+'&nuevo=1';
    });
  });
}

/* ---------- Árbol ---------- */
var LB=(location.hash.match(/lb=([a-f0-9]{24})/)||[])[1]||'';
function libroPagina(){app.innerHTML='<section class="hero"><div class="wrap centro" style="padding:40px 0"><p class="lead">Cargando tu libro…</p></div></section>';
  return api('libro',{codigo:C.codigo,lb:LB},true).then(function(L){var i=L.info||{};if(i.nombre){estado={nombre:i.nombre,ocasion:i.ocasion,boda:i.boda,nivel:i.nivel,musica:i.musica,abre_largo:L.fecha,tema:i.tema,tipo:i.tipo,abre:i.abre,abre_txt:i.abre_txt,estilo:{mf:i.mf||0},regalos:L.regalos||[],premium:1}}
    var r=estado||{tema:'clasico',nombre:'',regalos:[]},esc_=ESC[r.tema],t=r.nombre?(tituloDe(r)+' '+r.nombre):'Libro de recuerdos';
    app.innerHTML='<section class="hero'+(esc_&&esc_.claro?' claro':'')+'"'+(esc_?' style="background:'+esc_.bg+'"':'')+'><div class="nieve" id="nv"></div><div class="wrap centro"><p style="margin:0 0 6px;font-weight:800;letter-spacing:.05em;opacity:.85">📖 '+(r.tipo==='recuerdo'?'LIBRO DE RECUERDOS':'TU LIBRO DE MENSAJES')+'</p><h1>'+esc(t)+'</h1>'+(r.nombre?'<div class="escena abierto" id="esc">'+escenaSVG(r.regalos,{tema:r.tema,abre:r.abre})+'</div>':'')+
      (L.ok?'<p style="margin:12px 0 0;font-size:17px"><b>'+L.regalos.length+'</b> '+(L.regalos.length===1?'mensaje':'mensajes')+'</p><div class="acciones"><button class="btn btn-oro" data-libro>📖 Descargar libro (PDF)</button><button class="btn btn-claro" data-libro-img style="background:transparent;color:inherit;border-color:rgba(255,255,255,.45)">🖼️ Imagen del árbol</button>'+(((i.nivel||0)>=2||!FIES[i.ocasion])&&(L.album||[]).length?'<button class="btn btn-oro" data-bfotos>📸 Fotos con su marco</button>':'')+((i.nivel||0)>=3?'<button class="btn btn-oro" data-bvideo>🎬 Video recuerdo</button><button class="btn btn-claro" data-bvoces style="background:transparent;color:inherit;border-color:rgba(255,255,255,.45)">🎙️ Notas de voz</button>':'')+'</div><p style="font-size:13.5px;opacity:.8;margin:14px 0 0">Este enlace es solo para ti. Si llegan más mensajes, vuelve a entrar y se descarga actualizado.</p>':'<p class="lead" style="margin:16px auto 0">'+esc(L.error||'Este enlace no es válido.')+'</p>')+
      '<p style="margin:22px 0 0;font-size:14px"><a href="'+C.base+(r.nombre?C.codigo+'/':'')+'" style="color:inherit">Ver el árbol</a></p></div></section>';
    try{nieveCanvas($('#nv'),'estrellas')}catch(e){}})}
/* v43: lista de deseos de Amazon del dueño, para envío a domicilio */
function listaAmzHTML(r){var u=r.alista||'';return '<div class="panel" id="p-alista"><h3>📦 1 · Tu lista de Amazon <small style="font-weight:600;color:var(--gris)">envío a tu casa · opcional</small></h3>'+
 '<p style="margin:0 0 8px">Para la familia que vive en otra ciudad: crea tu lista de deseos en Amazon con tu dirección de envío, pon ahí los mismos productos y pega aquí su enlace. Al tocar «Regalar» en un producto de Amazon, tus invitados irán a tu lista, comprarán ahí y Amazon lo mandará a tu casa.</p>'+
 '<details style="margin:0 0 10px"><summary style="cursor:pointer;font-weight:700">¿Cómo creo mi lista en Amazon?</summary><ol style="margin:8px 0 0 18px;padding:0;line-height:1.5"><li>En Amazon entra a <b>Cuenta y listas → Crear una lista</b>.</li><li>Abre tu lista, toca <b>Más</b> (los tres puntitos) y luego <b>Administrar lista</b>.</li><li>En <b>Privacidad</b> elige <b>Compartida</b> (solo la ve quien tenga el enlace). ⚠️ Si la dejas en <b>Privada</b>, tus invitados no podrán abrirla.</li><li>Más abajo, en <b>Dirección de envío</b>, elige tu domicilio. Tus invitados no ven tu dirección completa.</li><li>En las casillas de abajo: <b>desmarca</b> «Mantener los artículos comprados en esta lista» (así lo ya comprado desaparece y nadie lo repite), <b>marca</b> «No estropear la sorpresa» y <b>desmarca</b> «Lista predeterminada». Guarda los cambios.</li><li>Agrega a tu lista los mismos productos que tienes aquí.</li><li>Para sacar el enlace: en tu lista toca el botón <b>Invitar</b>. En la parte de arriba, donde dice <b>«Invitar a alguien a solo lectura»</b>, toca <b>Copiar enlace</b>. ⚠️ No uses la opción de abajo, «Ver y editar»: esa deja que otros agreguen o quiten productos.</li><li>Regresa aquí, pega el enlace en el cuadro de abajo y toca <b>Guardar</b>.</li></ol></details>'+
 '<div class="fila"><input id="al-u" type="url" placeholder="https://www.amazon.com.mx/hz/wishlist/ls/…" value="'+esc(u)+'"><button class="btn btn-pino btn-sm" data-al-g>Guardar</button>'+(u?'<button class="btn btn-claro btn-sm" data-al-q>Quitar</button>':'')+'</div>'+
 (u?'<small style="display:block;color:var(--verde,#2f7d55);margin-top:6px">✔ Conectada. Tus invitados verán el botón «Regalar desde su lista» en tus productos de Amazon.</small><p style="margin:12px 0 6px;font-weight:800">👀 Así lo verán tus invitados:</p>'+listaAmzGuest(r,u):'')+'<div class="err" id="al-err"></div></div>'}
function listaAmzGuest(r,u){return '<div class="panel" style="border:2px dashed #e9c46a"><h3 style="margin:0 0 6px">📦 ¿Vives lejos?</h3><p style="margin:0 0 10px">'+(r.tipo==='bebe'?'La familia de '+esc(r.nombre)+' tiene una':esc(r.nombre)+' tiene su')+' lista en Amazon. Si compras desde ahí, Amazon lo manda directo a su casa y no te muestra su dirección completa. Busca en su lista el mismo producto que elegiste aquí.</p><a class="btn btn-oro btn-sm" href="'+esc(u||r.alista)+'" target="_blank" rel="nofollow sponsored noopener">Abrir su lista en Amazon</a></div>'}
document.addEventListener('click',function(e){var t=e.target;if(!t||!t.closest||!estado)return;var g=t.closest('[data-al-g]'),q=t.closest('[data-al-q]');if(!g&&!q)return;e.preventDefault();var v=q?'':(($('#al-u')||{}).value||'').trim();if(g&&!v){$('#al-err').textContent='Pega el enlace de tu lista de Amazon.';return}(g||q).disabled=true;
 api('perfil',{codigo:C.codigo,clave:clave,amz_lista:v},true).then(function(x){(g||q).disabled=false;if(!x.ok){$('#al-err').textContent=x.error||'No se pudo guardar.';return}estado.alista=x.alista||'';toast(x.alista?'📦 Lista de Amazon conectada':'Lista quitada');var p=$('#p-alista');if(p)p.outerHTML=listaAmzHTML(estado)})['catch'](function(){(g||q).disabled=false;var er=$('#al-err');if(er)er.textContent='No se pudo guardar. Revisa tu conexión e inténtalo otra vez.'})});
function cargar(){if(LB&&!clave&&!estado)return libroPagina();if(INV&&!estado)return invPagina();var pv=window.UOPV?0:1;window.UOPV=1;return api('ver',{codigo:C.codigo,clave:clave,pv:pv,pp:/[?&]patro_prev=1/.test(location.search)?1:0}).then(function(r){if(!r.ok&&r.privado){candado(r);return}if(!r.ok){app.innerHTML='<section class="secc"><div class="wrap centro"><h2>Este árbol no existe</h2><p class="intro">Revisa el enlace o crea el tuyo.</p><a class="btn btn-oro" href="'+C.base+'">Crear mi árbol</a></div></section>';return}estado=r;pinta()})}
/* v47: la vista del dueño en pasos que se abren y se cierran; recuerda cuáles dejó abiertos */
function pasosAbiertos(){var o=null;try{o=JSON.parse(localStorage.getItem('uoarbol_pasos_'+C.codigo)||'null')}catch(e){}return o}
function pasosOk(){var o=null;try{o=JSON.parse(localStorage.getItem('uoarbol_pasosok_'+C.codigo)||'null')}catch(e){}return o||{}}
function pasosHTML(r,L){var ab=pasosAbiertos(),ok=pasosOk(),V=L.filter(function(p){return p.h}),hechos=0;V.forEach(function(p){p.hecho=!!(ok[p.k]||p.ok);if(p.hecho)hechos++});
 if(!ab){ab={};var sig=V.filter(function(p){return !p.hecho})[0]||V[0];if(sig)ab[sig.k]=1}
 var h='<section class="secc pasos-s"><div class="wrap pasos"><h2 style="margin-bottom:4px">⚙️ Configura tu árbol paso a paso</h2><p class="intro" style="margin-bottom:10px">Te guiamos de principio a fin para que aproveches todo lo que tiene. Abre cada paso, revisa las opciones y toca <b>«Listo, siguiente paso»</b>. Puedes volver a cualquier paso cuando quieras.</p>'+
  '<div class="pasos-bar"><div></div></div><p class="pasos-cta"></p><div class="pasos-pend"></div>';
 V.forEach(function(p,n){var ult=n===V.length-1;h+='<details class="paso'+(p.hecho?' hecho':'')+'" data-paso="'+p.k+'"'+(p.req?' data-req="1"':'')+(ab[p.k]?' open':'')+'><summary><span class="pn">'+(p.hecho?'✔':n+1)+'</span><span class="pt"><b>'+p.t+(p.req?'':' <em class="opc">opcional</em>')+'</b><small>'+esc(p.d)+'</small></span><span class="pf">›</span></summary><div class="paso-c">'+p.h+
  '<div class="paso-sig">'+(p.req?'':'<button type="button" class="btn btn-claro" data-paso-luego="'+p.k+'"'+(ult?'':' data-sig="'+V[n+1].k+'"')+'>Lo hago después</button>')+'<button type="button" class="btn btn-pino" data-paso-ok="'+p.k+'"'+(ult?'':' data-sig="'+V[n+1].k+'"')+'>'+(ult?'✔ Listo, ¡mi árbol está configurado!':'✔ Listo, siguiente paso →')+'</button></div></div></details>'});
 setTimeout(pasosProgreso,0);return h+'</div></section>'}
/* la barra se llena con lo mínimo para que el árbol se vea bien (crearlo, revisar el diseño y compartirlo); lo demás es opcional */
document.addEventListener('click',function(e){var t=e.target.closest&&e.target.closest('[data-compartir],[data-copiar],[data-img],a[href*="wa.me"]');if(!t)return;var d=t.closest('details.paso[data-paso=comp]');if(!d||d.classList.contains('hecho'))return;var o=pasosOk();o.comp=1;try{localStorage.setItem('uoarbol_pasosok_'+C.codigo,JSON.stringify(o))}catch(_){}d.classList.add('hecho');var pn=d.querySelector('.pn');if(pn)pn.textContent='✔';pasosProgreso()},true);
function pasosLuego(){var o=null;try{o=JSON.parse(localStorage.getItem('uoarbol_pasosluego_'+C.codigo)||'null')}catch(e){}return o||{}}
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('[data-paso-luego],[data-abre-paso]');if(!b)return;e.preventDefault();
 if(b.hasAttribute('data-abre-paso')){var d0=document.querySelector('details.paso[data-paso="'+b.getAttribute('data-abre-paso')+'"]');if(d0){d0.open=true;setTimeout(function(){d0.scrollIntoView({behavior:'smooth',block:'start'})},40)}return}
 var k=b.getAttribute('data-paso-luego'),sg=b.getAttribute('data-sig'),o=pasosLuego();o[k]=1;try{localStorage.setItem('uoarbol_pasosluego_'+C.codigo,JSON.stringify(o))}catch(_){}var d=b.closest('details.paso');if(d)d.open=false;pasosProgreso();
 var nx=sg&&document.querySelector('details.paso[data-paso="'+sg+'"]');if(nx){nx.open=true;setTimeout(function(){nx.scrollIntoView({behavior:'smooth',block:'start'})},60)}});
function pasosProgreso(){var LG=pasosLuego(),pp=[].slice.call(document.querySelectorAll('details.paso:not(.hecho)')).filter(function(d){return LG[d.getAttribute('data-paso')]}),pe=document.querySelector('.pasos-pend');if(pe)pe.innerHTML=pp.length?'<p>📝 <b>Te quedó pendiente</b> (opcional): '+pp.map(function(d){return '<a href="#" data-abre-paso="'+d.getAttribute('data-paso')+'">'+esc(d.querySelector('.pt b').firstChild.textContent.trim())+'</a>'}).join(' · ')+'</p>':'';var R=[].slice.call(document.querySelectorAll('details.paso[data-req]')),hc=R.filter(function(x){return x.classList.contains('hecho')}).length,pct=Math.round((1+hc)*100/(1+R.length)),bar=document.querySelector('.pasos-bar div'),ct=document.querySelector('.pasos-cta');if(bar)bar.style.width=pct+'%';if(ct)ct.innerHTML=pct>=100?'🎉 <b>¡Tu árbol está listo!</b> Lo demás es opcional: úsalo cuando quieras.':'Tu árbol está listo al <b>'+pct+'%</b>. Los pasos que dicen «opcional» no son obligatorios.'}
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('[data-paso-ok]');if(!b)return;var k=b.getAttribute('data-paso-ok'),sg=b.getAttribute('data-sig'),o=pasosOk();o[k]=1;var lg=pasosLuego();if(lg[k]){delete lg[k];try{localStorage.setItem('uoarbol_pasosluego_'+C.codigo,JSON.stringify(lg))}catch(_){}}try{localStorage.setItem('uoarbol_pasosok_'+C.codigo,JSON.stringify(o))}catch(_){}
 var d=b.closest('details.paso');if(d){d.open=false;d.classList.add('hecho');var pn=d.querySelector('.pn');if(pn)pn.textContent='✔'}
 pasosProgreso();
 if(sg){var nx=document.querySelector('details.paso[data-paso="'+sg+'"]');if(nx){nx.open=true;setTimeout(function(){nx.scrollIntoView({behavior:'smooth',block:'start'})},60)}}else{toast('🎉 ¡Listo! Ahora compártelo con quien quieras');try{confeti()}catch(_){}var cp=document.querySelector('details.paso[data-paso=comp]:not(.hecho)');if(cp){cp.open=true;setTimeout(function(){cp.scrollIntoView({behavior:'smooth',block:'start'})},500)}}});

document.addEventListener('toggle',function(e){var d=e.target;if(!d||!d.classList||!d.classList.contains('paso'))return;if(d.open&&d.getAttribute('data-paso')==='comp'){var fa=document.querySelector('[data-fondo].activo');try{previewCompartir(fa?fa.getAttribute('data-fondo'):'noche')}catch(_){}}try{if(DOCK&&DOCK.f)DOCK.f()}catch(_){}var o=pasosAbiertos()||{};if(d.open)o[d.getAttribute('data-paso')]=1;else delete o[d.getAttribute('data-paso')];try{localStorage.setItem('uoarbol_pasos_'+C.codigo,JSON.stringify(o))}catch(_){}},true);
function abrePasoDe(el){for(var p=el;p;p=p.parentElement){if(p.tagName==='DETAILS'&&!p.open)p.open=true}}
(function(){var si=Element.prototype.scrollIntoView;Element.prototype.scrollIntoView=function(){try{abrePasoDe(this)}catch(e){}return si.apply(this,arguments)}})();
document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href^="#"]');if(!a)return;var id=a.getAttribute('href').slice(1);if(!id||id.indexOf('=')>=0)return;var t=document.getElementById(id);if(t&&t.closest('details.paso')){abrePasoDe(t);setTimeout(function(){t.scrollIntoView({behavior:'smooth',block:'start'})},30)}},true);
/* v50: cuenta — guardar los árboles de este celular en «Mis árboles» de ultraofertas.mx */
function cuentaHTML(r){if(!r.dueno)return '';if(r.cuenta)return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel cta-ok">✔ Este árbol está guardado en tu cuenta. <a href="'+C.home+'mis-arboles/">Ver todos mis árboles →</a></div></div></section>';
 return '<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel cta-p"><h3>💾 ¿Quieres guardar tus recuerdos y crear más árboles?</h3><p style="margin:0 0 10px">Crea tu cuenta gratis con Google, Facebook o tu correo. Tendrás todos tus árboles juntos, con sus mensajes y fotos, y los podrás abrir desde cualquier celular sin perder tu enlace de dueño.</p><button class="btn btn-oro" data-cuenta>💾 Guardar en mi cuenta</button></div></div></section>'}
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('[data-cuenta]');if(!b||!estado)return;e.preventDefault();var otros=[];try{for(var i=0;i<localStorage.length;i++){var k=localStorage.key(i),m=k&&k.match(/^uoarbol_([a-z0-9]{6})$/);if(m&&m[1]!==C.codigo){var v=localStorage.getItem(k);if(v)otros.push([m[1],v])}}}catch(_){}
 b.disabled=true;b.textContent='Un momento…';api('cuenta_prep',{codigo:C.codigo,clave:clave,otros:JSON.stringify(otros.slice(0,30))},true).then(function(x){if(x.ok&&x.url){location.href=x.url}else{b.disabled=false;b.textContent='💾 Guardar en mi cuenta';toast(x.error||'No se pudo, intenta otra vez')}})['catch'](function(){b.disabled=false;b.textContent='💾 Guardar en mi cuenta';toast('Revisa tu conexión')})});
function pinta(){
  var r=estado,link=r.url,nuevo=/nuevo=1/.test(location.hash),nuevos=revisaNuevos(r);
  var EV=evDe(r),DIS=ESC[r.tema];document.title=tituloDe(r)+' '+r.nombre+' '+EV.e;
  var oc=EV.e+' '+(r.ocasion==='fecha'?'Su día':EV.n);
  var h='';
  if(r.dueno){h+='<div class="dueno-bar">👑 Estás viendo tu árbol como dueño. Guarda tu enlace secreto para poder editarlo desde otro celular.</div>'}
  h+='<section class="hero'+(claroDe(r)?' claro':'')+'"'+(fondoDe(r)?' style="background:'+fondoDe(r)+'"':'')+' data-fx="'+fxDe(r)+'"><div class="nieve" id="nv"></div><button class="musica" data-musica>'+(SON.on?'⏸ Música':'▶ Música')+'</button><div class="wrap centro"><p style="margin:0 0 6px;font-weight:800;letter-spacing:.05em;opacity:.85">'+oc.toUpperCase()+'</p><h1 class="h-arbol">'+esc(tituloDe(r))+'<br><em class="h-nom">'+esc((r.tipo==='familia'&&/^familia\b/i.test(r.nombre)&&/ (de|para)$/.test(tituloDe(r))?'la ':'')+r.nombre)+'</em></h1>'+
  '<div class="escena'+(r.abierto?' abierto':'')+'" id="esc">'+escenaSVG(r.regalos,{tema:r.tema,abre:r.abre,nuevos:window.UOARBOL_NUEVO?1:nuevos})+(r.medios&&r.medios.foto?'<img class="av-esc" src="'+esc(r.medios.foto)+'" alt="Foto de '+esc(r.nombre)+'">':'')+'</div>'+
  '<div class="nivel-chip">'+['','🌱','✨','💡','🌟'][nivelDe(r.regalos.length)]+' Nivel '+nivelDe(r.regalos.length)+'</div>'+bienvenidaHTML(r)+
  '<p style="margin:12px 0 0;font-size:17px"><b>'+r.regalos.length+'</b> '+(esArbol(r.tema)?(r.regalos.length===1?'regalo':'regalos')+' bajo el árbol':(r.regalos.length===1?'mensaje secreto':'mensajes secretos'))+' · '+(r.abierto?'¡ya se abrieron!':'se abren el <b>'+esc(r.abre_txt)+'</b>')+'</p>'+
  (r.abierto?'':'<div class="cuenta" id="cuenta"></div>')+
  bodaLineaHTML(r)+albumHTML(r)+'<div class="acciones">'+(r.dueno?(r.abierto&&r.regalos.length?'<button class="btn btn-rojo" data-abrir>🎁 Abrir mis regalos uno por uno</button>':'')+'<a class="btn btn-oro" href="#compartir">📤 Compartir mi árbol</a><a class="btn btn-claro" href="#deseos" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.4)">✨ Mi lista de deseos</a>':((r.album&&r.album.length&&!albG())?'':'<button class="btn btn-rojo" data-regalar>🎁 Dejar mi regalo</button>')+(r.deseos.length?'<a class="btn btn-oro" href="#deseos">✨ Ver su lista de deseos</a>':'')+(r.tarjeta?'<a class="btn btn-claro" href="#tarjetas">🎟️ Regalar tarjeta</a>':''))+'</div>'+(r.dueno?'<p class="nota-op">💌 Lo más bonito de tu árbol son los mensajes secretos: solo tú los lees cuando se abra. Que te regalen algo de tu lista o una tarjeta siempre es opcional.</p>':'<p class="nota-op">💌 '+(r.tipo==='recuerdo'?'Deja unas palabras de cariño: ':r.tipo==='familia'?'Seas de la familia o un conocido, deja tus buenos deseos para toda la familia: ':'Lo principal es tu mensaje: ')+quienLee(r)+(r.tipo==='recuerdo'?'.':' cuando se abra. Regalar algo de su lista o una tarjeta es totalmente opcional.')+'</p>')+'</div></section>';
  h+=patroHTML(r);
  if(r.dueno){
    h+='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel'+(nuevo?'':' oculto')+'" id="p-nuevo"><h3>🎉 ¡Tu árbol está listo!</h3><p style="margin:0 0 10px">Este es tu <b>enlace secreto de dueño</b>: con él puedes editar tu lista desde cualquier celular. Guárdalo y no lo compartas.</p><div class="fila"><input readonly id="lk-dueno" value="'+esc(link+'#k='+clave)+'"><button class="btn btn-pino btn-sm" data-copiar="#lk-dueno">Copiar</button></div><p style="margin:12px 0 6px">Y este es el enlace para <b>compartir</b> con tu familia y amigos:</p><div class="fila"><input readonly id="lk-pub" value="'+esc(link)+'"><button class="btn btn-pino btn-sm" data-copiar="#lk-pub">Copiar</button></div><div class="acciones" style="justify-content:flex-start"><a class="btn btn-wa btn-sm" target="_blank" rel="noopener" href="https://wa.me/?text='+encodeURIComponent('🎄 Déjame un regalo en mi árbol y mira mi lista de deseos: '+link)+'">Compartir por WhatsApp</a></div></div></div></section>';
  }
  if(r.dueno){
    var P1=panelCompartir(r);
    var P2='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="herr"><div class="panel" id="p-dis"><h3>🎨 Diseña tu arbolito</h3>'+nivelHTML(r)+'<p style="margin:12px 0 6px;font-weight:800;font-size:14.5px">Cambia el diseño cuando quieras</p>'+temasHTML(r)+'<p style="margin:4px 0 6px;font-weight:800;font-size:14.5px">Música de fondo</p><div class="musicas">'+musicasHTML(EV,r.musica||EV.m[0],'data-musica-sel')+'</div></div></div></section>';
    var PISTA='<section class="secc" style="padding-bottom:0"><div class="wrap"><div class="panel pista-p"><h3>🔍 La pista del día</h3><p style="margin:0">'+(r.abierto?'¡Ya puedes leer todos tus mensajes!':'Cada día puedes espiar una pista de tus regalos, sin arruinar la sorpresa.')+'</p>'+(r.abierto?'':'<button class="btn btn-pino btn-sm" data-pista style="margin-top:10px">Ver la pista de hoy</button><div id="pista"></div>')+'</div></div></section>';
  }
  if(r.dueno){var P2b=personalizaHTML(r),P3=privHTML(r)+coDuenoHTML(r),P4=invPanelHTML(r)+vidPanelHTML(r)+retoPanelHTML(r)+vivoPanelHTML(r),P5=premHTML(r)}
  var hs=h;h='';
  h+='<section class="secc" id="deseos"><div class="wrap"><h2>'+(fiesDe(r)?'🎁 '+(r.dueno?'Su mesa de regalos':'Mesa de regalos de '+esc(r.nombre)):'✨ '+(r.dueno?'Tu lista de deseos':'La lista de deseos de '+esc(r.nombre)))+'</h2><p class="intro">'+(r.dueno?'Busca o pega lo que te gustaría recibir. Tus invitados lo ven con foto y precio, y si quieren regalarte algo pueden apartarlo para no repetirse (tú no ves qué apartaron). Es opcional para ellos: lo principal son sus mensajes.':'Opcional: si quieres además darle algo, aquí está lo que de verdad quiere. Si lo vas a comprar, apártalo para que nadie más lo repita: '+esc(r.nombre)+' no se entera.')+'</p>';
  if(r.dueno){var lleno=r.deseos.length>=r.max;h+=listaAmzHTML(r)+'<div class="panel" id="p-deseo"><h3>🛍️ 2 · Agrega productos aquí <small class="cont-d">'+r.deseos.length+' de '+r.max+'</small></h3>'+(lleno?'<p style="margin:0">Tu lista está completa. Quita un deseo para agregar otro.</p>':'<form class="fila" id="d-form" autocomplete="off"><input id="d-url" type="search" enterkeyhint="search" placeholder="¿Qué te gustaría? Ej. bocina, audífonos, lego"><button class="btn btn-pino btn-sm" id="d-buscar" type="submit">Buscar</button></form><small style="display:block;color:var(--gris);font-size:13px;margin-top:6px">Busca por palabra en nuestras ofertas y en Amazon, o pega el enlace de cualquier tienda.</small><div id="d-res"></div><div id="d-prev"></div>')+'<div class="err" id="d-err"></div></div>'}
  if(!r.dueno&&r.alista){h+=listaAmzGuest(r)}
  if(r.deseos.length){h+='<div class="deseos">';r.deseos.forEach(function(d){
    h+='<div class="deseo'+(d.apartado?' apartado':'')+'"><div class="im">'+(d.img?'<img loading="lazy" src="'+esc(d.img)+'" alt="">':'<span>🎁</span>')+'</div><div class="cu"><h3 title="'+esc(d.tc||d.titulo)+'">'+esc(d.titulo)+'</h3>'+(d.precio>0?'<div class="pr">'+dinero(d.precio)+'</div>':'')+'<div class="ti">en '+esc(d.tienda)+'</div>'+
    (d.apartado?'<span class="sello">✔ Alguien ya lo apartó</span>':'')+'<div class="bt">'+
    (r.dueno?'<a class="btn btn-claro btn-sm" href="'+esc(d.ir)+'" target="_blank" rel="nofollow sponsored noopener">Ver</a><button class="btn btn-claro btn-sm" data-quitar="'+d.id+'">Quitar</button>':
      '<a class="btn btn-oro btn-sm" href="'+esc(r.alista&&/amazon/i.test(d.tienda)?r.alista:d.ir)+'" target="_blank" rel="nofollow sponsored noopener">'+(r.alista&&/amazon/i.test(d.tienda)?'Regalar desde su lista':'Regalar esto')+'</a>'+(d.apartado?'<button class="btn btn-claro btn-sm" data-desapartar="'+d.id+'">Fui yo, liberar</button>':'<button class="btn btn-claro btn-sm" data-apartar="'+d.id+'">Apartar</button>'))+
    '</div></div></div>'});h+='</div>'}
  else{h+='<div class="vacio">'+(r.dueno?'Tu lista está vacía. Agrega lo que te gustaría recibir 👆':(r.alista?'Su lista de regalos está en Amazon: ábrela con el botón de arriba 👆':esc(r.nombre)+' todavía no ha puesto deseos. ¡Déjale un regalo con mensaje o mira estas ideas!'))+'</div>'}
  if(r.dueno){h+=tarjetaHTML(r)}
  h+='</div></section>';
  var DS=h;h=hs;
  if(r.dueno){var fz=fiesDe(r),nd=r.deseos.length;h+=cuentaHTML(r)+PISTA+pasosHTML(r,[
    {k:'dis',req:1,t:'🎨 Diseña tu arbolito',d:'Elige el diseño, el color, el remate, las luces, las esferas y la música de fondo',h:P2},
    {k:'pers',t:'✨ Personaliza tu árbol',d:'Tu mensaje de bienvenida, tu foto, tu álbum de fotos con su marco, el fondo y el día en que se abre',h:P2b,ok:!!(r.bienvenida||(r.medios&&r.medios.foto)||(r.album&&r.album.length))},
    {k:'regalos',t:fz?'🎁 Mesa de regalos':'🎁 Tu lista de deseos',d:(nd?nd+(nd===1?' deseo':' deseos')+' · ':'')+'Liga tu lista de Amazon para que te lo envíen a casa, agrega productos aquí y recibe tarjetas de regalo'+(r.alista?' · Amazon conectada ✔':''),h:DS,ok:nd>0||!!r.alista},
    {k:'priv',t:'🔒 Privacidad y familia',d:'Ponle contraseña si quieres que sea privado e invita a tu pareja o familia a administrarlo contigo',h:P3,ok:!!r.privado},
    {k:'fiesta',t:fz?'🎉 Invitaciones y herramientas para tu fiesta':'💌 Invitaciones',d:fz?'Invitaciones con el diseño que elijas, control de invitados, videos, retos y pantalla en vivo':'¿Vas a hacer una reunión? Elige un diseño, manda tus invitaciones y ve quién confirma',h:r.tipo==='recuerdo'?'':P4},
    {k:'comp',req:1,t:'📤 Compártelo',d:'Mándalo por WhatsApp y redes, descarga tus imágenes para historias y publicaciones, y tu código QR para imprimir',h:P1},
    {k:'prem',t:'⭐ Recuerdos para descargar',d:'Tu libro de recuerdos en PDF con todos tus mensajes y tus fotos con el marco que elegiste',h:P5}])}
  else{h+=DS}
  if(!r.dueno){h+=tarjetaHTML(r)}
  if(r.abierto&&(r.dueno||r.tipo==='familia'||r.tipo==='recuerdo')&&r.regalos.length){h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>'+(r.tipo==='recuerdo'?'🕯️ Mensajes de cariño':'💌 '+(r.dueno?'Los mensajes de tu árbol':'Los mensajes de la familia'))+'</h2><div class="mensajes">';r.regalos.forEach(function(g,i){h+='<div class="msj" style="border-top-color:var(--'+(g.icono==='verde'?'pino2':(g.icono==='dorado'?'oro':'rojo'))+');animation-delay:'+(i*90)+'ms">'+(r.dueno?'<button class="x" data-quitar="'+g.id+'">ocultar</button>':'')+'<p>'+esc(g.mensaje)+'</p><div class="de">— '+esc(g.de)+'</div>'+mediosMsjHTML(g)+'</div>'});h+='</div></div></section>'}
  h+='<section class="secc" style="padding-top:0"><div class="wrap"><h2>🎁 ¿No sabes qué regalar?</h2><p class="intro">Ofertas reales con descuento, revisadas por UltraOfertas'+(r.tope?' — hasta '+dinero(r.tope):'')+'.</p><div class="ideas" id="ideas"><div class="vacio" style="grid-column:1/-1">Cargando ideas…</div></div>'+
  '<div class="acciones"><a class="btn btn-claro" href="'+C.home+'tarjetas-de-regalo-ultraofertas/">🎟️ Tarjetas de regalo</a><a class="btn btn-claro" href="'+C.home+'navidad/">🎄 Más regalos con descuento</a></div></div></section>';
  h+='<section class="secc" style="padding-top:0"><div class="wrap">'+canalesHTML()+(r.dueno?'':'<div class="centro" style="margin-top:18px"><a class="btn btn-oro" href="'+C.base+'">🎄 Crear mi propio árbol</a></div>')+'</div></section>';
  app.innerHTML=h;nieveCanvas($('#nv'),fxDe(r));if(r.dueno){initPersonaliza(r);if(r.tipo!=='recuerdo')setTimeout(function(){presume(r)},1800)}cargaMedios(app);if(!r.abierto){cuenta($('#cuenta'),r.abre)}ajustaRecuerdo(r);
  if(window.UOARBOL_Q&&$('#d-url')){$('#d-url').value=window.UOARBOL_Q;buscarDeseos(window.UOARBOL_Q,$('#d-buscar'))}window.UOARBOL_Q='';
  escenaJS($('#esc'),{alTocar:function(g,i){var x=r.regalos[i]||{};burbuja(g,r.abierto?(r.dueno?'💌 Ábrelos uno por uno con el botón rojo':'🎉 ¡Estos regalos ya se abrieron!'):(x.emoji||'🎁')+' Un regalo de alguien que te quiere. 🔒 Envuelto hasta el '+r.abre_txt+'.')}});a3Limpia();a3Monta($('#esc'),r,{nuevos:window.UOARBOL_NUEVO?1:0});ajustaNom();invCarga();setTimeout(albMarcosPinta,40);try{var pwn=sessionStorage.getItem('uoarbol_pw_nuevo');if(pwn&&r.dueno&&r.privado&&!pwLee()){pwGuarda(pwn);sessionStorage.removeItem('uoarbol_pw_nuevo');compartirRefresca()}}catch(_){}SON.auto(r);if($('#p-dis'))dockEscena($('#esc'),function(){return [$('#p-dis')]});else dockQuita();
  if(r.dueno){previewCompartir('noche');if(nuevos>0&&!window.UOARBOL_NUEVO){setTimeout(function(){toast('🎁 ¡Te llegaron '+nuevos+(nuevos===1?' regalo nuevo':' regalos nuevos')+' desde tu última visita!');confeti()},700)}}
  if(window.UOARBOL_NUEVO){window.UOARBOL_NUEVO=0;setTimeout(confeti,500);var e0=$('#esc');if(e0)e0.scrollIntoView({behavior:'smooth',block:'center'})}
  Array.prototype.forEach.call(document.querySelectorAll('.j-abre'),function(e){e.textContent=r.abre_txt});
  if(r.tipo==='recuerdo')Array.prototype.forEach.call(document.querySelectorAll('.j-abre'),function(e){var p=e.parentNode;if(p)p.innerHTML='Tu mensaje quedará en este árbol de recuerdo. Lo podrán leer su familia y quienes entren a él.'});
  Array.prototype.forEach.call(document.querySelectorAll('.j-quien'),function(e){e.textContent=r.tipo==='recuerdo'?'Lo podrán leer su familia y quienes entren a este árbol.':r.tipo==='familia'?'Lo leerán todos los que entren a este árbol familiar, y nadie antes de esa fecha.':(r.tipo==='pareja'?'Es secreto: solo la pareja lo podrá leer, y nadie antes de esa fecha.':'Es secreto: solo el dueño del árbol lo podrá leer, y nadie antes de esa fecha.')});
  api('ideas',{tope:r.tope,tema:r.tipo==='bebe'?'bebe':(r.tipo==='pareja'&&r.ocasion!=='boda'?'pareja':r.ocasion)}).then(function(x){var el=$('#ideas');if(!el)return;if(!x.ok||!x.ideas.length){el.innerHTML='<div class="vacio" style="grid-column:1/-1">Mira las <a href="'+C.home+'">ofertas de hoy</a> en UltraOfertas.</div>';return}
    el.innerHTML=x.ideas.map(function(i){return '<a class="idea" href="'+esc(i.u)+'"><img loading="lazy" src="'+esc(i.img)+'" alt=""><div>'+esc(i.t)+'<b>'+dinero(i.p)+'<i>-'+i.d+'%</i></b></div></a>'}).join('')});
}
function compartir(){var r=estado,t=evDe(r).e+' Déjame un mensaje secreto y mira mi lista de deseos: ';if(navigator.share){navigator.share({title:'El árbol de '+r.nombre,text:t,url:r.url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(t+r.url),'_blank')}}
function copiar(sel){var i=$(sel);i.select();try{navigator.clipboard.writeText(i.value).then(function(){toast('¡Copiado!')},function(){document.execCommand('copy');toast('¡Copiado!')})}catch(e){document.execCommand('copy');toast('¡Copiado!')}}
function modalRegalo(){var m=$('#m-regalo');$('#emojis').innerHTML=((estado&&estado.tipo==='recuerdo')?EMOJIS_MEM:EMOJIS).map(function(e,i){return '<label><input type="radio" name="emo" value="'+e+'"'+(i===0?' checked':'')+'><span>'+e+'</span></label>'}).join('');cajaUI();$('#r-err').textContent='';adjuntosRegalo();m.classList.add('ver');var cm=m.querySelector('.caja-m');if(cm)cm.scrollTop=0;setTimeout(function(){try{$('#r-de').focus({preventScroll:true})}catch(_){$('#r-de').focus()}if(cm)cm.scrollTop=0},60)}
document.addEventListener('click',function(e){
  var t=e.target.closest('[data-regalar],[data-compartir],[data-copiar],[data-cerrar],[data-apartar],[data-desapartar],[data-quitar],[data-monto],[data-correo-quitar],[data-ref],[data-musica],[data-abrir],[data-img],[data-fondo],[data-copiar-texto],[data-tema],[data-pista],[data-oir],[data-musica-sel],.red,#o-correo-g,#r-enviar,#d-buscar,#d-agregar,[data-fondo-a],[data-ac-a],[data-a-pu],[data-a-pc],[data-a-lu],[data-a-bo],[data-efecto],[data-pz],[data-voz-dueno],[data-reportar]');if(!t)return;if(accionesPZ(t))return;
  if(t.hasAttribute('data-ref')){t.disabled=true;t.textContent='Agregando…';api('deseo',{codigo:C.codigo,clave:clave,ref:t.getAttribute('data-ref')},true).then(function(x){if(!x.ok){t.disabled=false;t.textContent='➕ Agregar';$('#d-err').textContent=x.error||'No se pudo';return}toast('✨ Agregado a tu lista');window.UOARBOL_Q=$('#d-url')?$('#d-url').value:'';cargar().then(function(){var d=$('#p-deseo');if(d)d.scrollIntoView({block:'start'})})});return}
  if(t.hasAttribute('data-monto')){modalTarjeta(+t.getAttribute('data-monto'));return}
  if(t.hasAttribute('data-musica')){var mk=estado&&estado.musica;if(mk==='no')mk='';SON.fija=1;var sonando=SON.musica(mk||(estado?evDe(estado).m[0]:'nochepaz'));try{localStorage.setItem('uoarbol_mus_off',sonando?'0':'1')}catch(_){}return}
  if(t.hasAttribute('data-oir')){SON.fija=0;SON.prueba(t.getAttribute('data-oir'));return}
  if(t.hasAttribute('data-musica-sel')){var mu=t.getAttribute('data-musica-sel');api('tema',{codigo:C.codigo,clave:clave,musica:mu},true).then(function(x){if(x.ok){estado.musica=mu;toast(mu==='no'?'🔇 Sin música':'🎵 '+CANCIONES[mu].n);if(mu!=='no')SON.toca(mu);else SON.para();cargar()}});return}
  if(t.hasAttribute('data-abrir')){abrirUnoPorUno();return}
  if(t.hasAttribute('data-img')){var fo=document.querySelector('[data-fondo].activo');compartirImagen(t.getAttribute('data-img'),fo?fo.getAttribute('data-fondo'):'noche');api('evento',{e:'imagen'});return}
  if(t.hasAttribute('data-fondo')){Array.prototype.forEach.call(document.querySelectorAll('[data-fondo]'),function(x){x.classList.toggle('activo',x===t)});previewCompartir(t.getAttribute('data-fondo'));return}
  if(t.hasAttribute('data-copiar-texto')){var tx=textoCompartir(estado);try{navigator.clipboard.writeText(tx).then(function(){toast('📋 Texto con enlace copiado')},function(){prompt('Copia este texto:',tx)})}catch(x){prompt('Copia este texto:',tx)}api('evento',{e:'copiar'});return}
  if(t.hasAttribute('data-tema')){var tm=t.getAttribute('data-tema');api('tema',{codigo:C.codigo,clave:clave,tema:tm},true).then(function(x){if(x.ok){estado.tema=tm;toast('🎨 '+disenoDe(tm).n);cargar()}});return}
  if(t.hasAttribute('data-pista')){t.disabled=true;pistaHoy().then(function(x){t.disabled=false;$('#pista').innerHTML='<div class="pista">'+esc(x.pista||x.error||'')+(x.repetida?'<br><small style="font-weight:600;color:var(--gris)">Mañana hay otra pista.</small>':'')+'</div>';SON.cascabel()});return}
  if(t.classList&&t.classList.contains('red')){api('evento',{e:'red'})}
  if(t.hasAttribute('data-correo-quitar')){if(!confirm('¿Ya no quieres recibir tarjetas? Quitamos tu correo del árbol.'))return;api('correo',{codigo:C.codigo,clave:clave,correo:''},true).then(function(){toast('Listo, quitamos tu correo');cargar()});return}
  if(t.id==='o-correo-g'){$('#o-err').textContent='';api('correo',{codigo:C.codigo,clave:clave,correo:$('#o-correo').value.trim(),acepto:$('#o-acepto').checked?1:''},true).then(function(x){if(!x.ok){$('#o-err').textContent=x.error||'No se pudo';return}toast('🎟️ Listo, ya pueden regalarte tarjetas');cargar()});return}
  if(t.hasAttribute('data-regalar')){modalRegalo()}
  else if(t.hasAttribute('data-compartir')){compartir()}
  else if(t.hasAttribute('data-copiar')){copiar(t.getAttribute('data-copiar'))}
  else if(t.hasAttribute('data-cerrar')){t.closest('.modal').classList.remove('ver')}
  else if(t.hasAttribute('data-apartar')||t.hasAttribute('data-desapartar')){var q=t.hasAttribute('data-desapartar');if(!q&&!confirm('¿Lo vas a regalar tú? Lo apartamos para que nadie más lo compre. '+estado.nombre+' no se entera.'))return;
    api('apartar',{codigo:C.codigo,id:t.getAttribute(q?'data-desapartar':'data-apartar'),quitar:q?1:''},true).then(function(r){if(r.ok){toast(q?'Listo, quedó libre otra vez':'¡Apartado! Nadie más lo va a repetir');cargar()}else{toast(r.error||'No se pudo')}})}
  else if(t.hasAttribute('data-quitar')){if(!confirm('¿Quitarlo de tu árbol?'))return;api('quitar',{codigo:C.codigo,clave:clave,id:t.getAttribute('data-quitar')},true).then(function(){cargar()})}
  else if(t.id==='r-enviar'){t.disabled=true;esperaRegalo(1);var emo=$('input[name=emo]:checked');apiArch('regalo',{codigo:C.codigo,reto:retoOn(estado)?RETO:0,de:$('#r-de').value,mensaje:$('#r-msg').value,icono:CJ.leg[CJS.c]||'rojo',caja:cajaCodigo(),emoji:emo?emo.value:'🎁'},ADJ).then(function(r){t.disabled=false;esperaRegalo(0);if(!r.ok){$('#r-err').textContent=r.error||'No se pudo';return}if(r.aviso)setTimeout(function(){toast('Tu mensaje quedó, pero: '+r.aviso)},1800);$('#m-regalo').classList.remove('ver');$('#r-msg').value='';if(r.albg)albGuarda(r.albg);try{var vn0=$('#r-de').value.trim();if(vn0)localStorage.setItem('uoarbol_vn_'+C.codigo,vn0)}catch(_){}var hayAlb=!!(r.albg&&estado&&estado.album&&estado.album.length),nmA=estado?(famDe(estado)==='boda'?bodaNombres(estado):estado.nombre):'';toast('🎁 ¡Tu regalo quedó bajo el árbol!');window.UOARBOL_NUEVO=1;cargar().then(function(){if(!hayAlb)return;setTimeout(function(){var m=$('#m-albav');if(!m){m=document.createElement('div');m.id='m-albav';m.className='modal modal-centro';document.body.appendChild(m)}m.innerHTML='<div class="caja-m" style="text-align:center"><div style="font-size:46px;line-height:1">🎉</div><h3 style="margin:8px 0 6px">¡Tu regalo ya está bajo el árbol!</h3><p style="margin:0 0 16px">Gracias por tu cariño. Ya puedes ver el álbum de <b>'+esc(nmA)+'</b>.</p><div class="acciones" style="justify-content:center"><button class="btn btn-claro" data-albav-no>Después</button><button class="btn btn-oro" data-alb="0">📖 Ver el álbum</button></div></div>';m.classList.add('ver')},3200)})})}
  else if(t.id==='d-buscar'){e.preventDefault();var u=$('#d-url').value.trim();$('#d-err').textContent='';$('#d-prev').innerHTML='';
    if(!/^https?:\/\//i.test(u)){if(u.length<2){$('#d-err').textContent='Escribe qué buscas, por ejemplo: bocina, audífonos, lego.';return}buscarDeseos(u,t);return}
    t.disabled=true;t.textContent='Buscando…';$('#d-res').innerHTML='';
    api('producto',{codigo:C.codigo,clave:clave,url:u}).then(function(r){t.disabled=false;t.textContent='Buscar';if(!r.ok){$('#d-err').textContent=r.error||'No se pudo';return}
      $('#d-prev').innerHTML='<div class="prev">'+(r.img?'<img src="'+esc(r.img)+'" alt="">':'<span style="font-size:40px">🎁</span>')+'<div style="flex:1"><label class="campo" style="margin:0 0 6px"><span>Nombre</span><input id="d-tit" maxlength="200" value="'+esc(r.titulo)+'" placeholder="¿Qué es?"></label><div style="font-size:14px;color:var(--gris)">'+(r.precio>0?dinero(r.precio)+' · ':'')+esc(r.tienda)+'</div></div></div><div class="acciones" style="justify-content:flex-start"><button class="btn btn-oro btn-sm" id="d-agregar">Agregar a mi lista</button></div>'})}
  else if(t.id==='d-agregar'){t.disabled=true;api('deseo',{codigo:C.codigo,clave:clave,url:$('#d-url').value.trim(),titulo:$('#d-tit')?$('#d-tit').value:''},true).then(function(r){t.disabled=false;if(!r.ok){$('#d-err').textContent=r.error||'No se pudo';return}toast('✨ Agregado a tu lista');$('#d-url').value='';$('#d-prev').innerHTML='';cargar().then(function(){var d=$('#deseos');if(d)d.scrollIntoView()})})}
});
document.addEventListener('input',function(e){if(e.target.id==='r-msg'){$('#r-cont').textContent=e.target.value.length}});
document.addEventListener('change',function(e){if(e.target.id==='r-foto'){eligeFoto(e.target,function(b){ADJ.foto=b;var p=$('#r-foto-prev');if(p)p.innerHTML=b?'<img src="'+URL.createObjectURL(b)+'" style="height:56px;border-radius:8px;vertical-align:middle"> <button type="button" class="btn btn-claro btn-sm" id="r-foto-q">Quitar</button>':''})}});
document.addEventListener('click',function(e){if(e.target.id==='r-foto-q'){ADJ.foto=null;$('#r-foto-prev').innerHTML=''}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){var m=$('.modal.ver');if(m)m.classList.remove('ver')}});

if(C.modo==='intercambio'){pantallaIntercambio();return}
if(C.modo==='grupo'){pantallaGrupo();return}
if(!C.codigo){pantallaCrear();var mev=location.hash.match(/ev=([a-z]+)/);if(mev){setTimeout(function(){var o=document.getElementById('oc-'+mev[1]);if(o&&!o.checked){o.click()}if(mev[1]==='boda'){var tp=document.getElementById('tp-pareja');if(tp&&!tp.checked)tp.click()}var cz=document.getElementById('crear');if(cz)cz.scrollIntoView({behavior:'smooth',block:'start'})},300)}return}
if(/vivo=[a-f0-9]{20}/.test(location.hash)){pantallaVivo();return}
var mk=location.hash.match(/k=([A-Za-z0-9]+)/);
if(mk){clave=mk[1];guardaClave(C.codigo,clave)}else{clave=leeClave(C.codigo)}
cargar().then(function(){if(/nuevo=1/.test(location.hash)&&history.replaceState){history.replaceState(null,'',location.pathname+'#k='+clave)}});
})();
</script>
</body>
</html>
HTML;
}

/* ---------- Panel de administración: Herramientas → Árbol de regalos ---------- */
/* Patrocinio: una línea discreta «Con el apoyo de <marca> · Publicidad» bajo el árbol. Apagado hasta que Sergio tenga la primera marca. */
function uoarbol_patro() {
    $p = get_option('uoarbol_patro', array());
    if (!is_array($p) || empty($p['on']) || empty($p['marca']) || empty($p['url'])) { return null; }
    $hoy = current_time('Y-m-d');
    if ((!empty($p['desde']) && $hoy < $p['desde']) || (!empty($p['hasta']) && $hoy > $p['hasta'])) { return null; }
    return $p;
}
function uoarbol_patro_pub($cuenta = false, $vista_previa = false) {
    $p = uoarbol_patro();
    if (!$p && $vista_previa && current_user_can('manage_options')) { $p = get_option('uoarbol_patro', array()); if (!is_array($p) || empty($p['marca'])) { $p = array('marca' => 'Tu marca aquí', 'logo' => '', 'texto' => ''); } }
    if (!$p) { return null; }
    if ($cuenta && uoarbol_patro()) { uoarbol_ev('patro_v'); }
    return array('m' => $p['marca'], 'l' => isset($p['logo']) ? $p['logo'] : '', 't' => !empty($p['texto']) ? $p['texto'] : 'Con el apoyo de', 'u' => uoarbol_url('ir/patro'));
}
function uoarbol_ev($e, $n = 1) {
    $o = get_option('uoarbol_ev', array()); if (!is_array($o)) { $o = array(); }
    $d = current_time('Y-m-d'); if (!isset($o[$d])) { $o[$d] = array(); }
    $o[$d][$e] = (isset($o[$d][$e]) ? (int) $o[$d][$e] : 0) + $n;
    if (count($o) > 120) { ksort($o); $o = array_slice($o, -120, null, true); }
    update_option('uoarbol_ev', $o, false);
}
function uoarbol_stats() {
    global $wpdb; $ta = uoarbol_t('a'); $ti = uoarbol_t('i'); $tg = uoarbol_t('g'); $tp = uoarbol_t('p');
    $dias = array(); $tz = uoarbol_tz();
    for ($i = 29; $i >= 0; $i--) { $dias[] = (new DateTime('now', $tz))->modify("-$i days")->format('Y-m-d'); }
    $serie = function ($sql) use ($wpdb, $dias) { $r = array(); foreach ($wpdb->get_results($sql, ARRAY_A) as $x) { $r[$x['d']] = (int) $x['n']; } return array_map(function ($d) use ($r) { return isset($r[$d]) ? $r[$d] : 0; }, $dias); };
    $desde = $dias[0] . ' 00:00:00';
    $ev = get_option('uoarbol_ev', array()); if (!is_array($ev)) { $ev = array(); }
    $evs = function ($k) use ($ev, $dias) { return array_map(function ($d) use ($ev, $k) { return isset($ev[$d][$k]) ? (int) $ev[$d][$k] : 0; }, $dias); };
    $tot_ev = function ($k) use ($ev) { $s = 0; foreach ($ev as $d) { $s += isset($d[$k]) ? (int) $d[$k] : 0; } return $s; };
    $ct = get_option('uoarbol_clics_tarjeta', array()); if (!is_array($ct)) { $ct = array(); }
    $hoy = current_time('Y-m-d');
    return array(
        'kpi' => array(
            'arboles' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ta"),
            'arboles_hoy' => (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $ta WHERE creado>=%s", $hoy . ' 00:00:00')),
            'mensajes' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='regalo'"),
            'mensajes_hoy' => (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $ti WHERE tipo='regalo' AND creado>=%s", $hoy . ' 00:00:00')),
            'deseos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='deseo'"),
            'apartados' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ti WHERE tipo='deseo' AND apartado=1"),
            'clics' => (int) $wpdb->get_var("SELECT COALESCE(SUM(clics),0) FROM $ti"),
            'clics_tarjeta' => array_sum(array_map('intval', $ct)),
            'visitas' => (int) $wpdb->get_var("SELECT COALESCE(SUM(visitas),0) FROM $ta"),
            'con_correo' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $ta WHERE correo<>''"),
            'con_mensajes' => (int) $wpdb->get_var("SELECT COUNT(DISTINCT arbol_id) FROM $ti WHERE tipo='regalo'"),
            'con_deseos' => (int) $wpdb->get_var("SELECT COUNT(DISTINCT arbol_id) FROM $ti WHERE tipo='deseo'"),
            'intercambios' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $tg"),
            'participantes' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $tp"),
            'vistos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $tp WHERE visto=1"),
            'busquedas' => $tot_ev('buscar'), 'imagenes' => $tot_ev('imagen'), 'pistas' => $tot_ev('pista'), 'copias' => $tot_ev('copiar'), 'redes' => $tot_ev('red'),
        ),
        'dias' => array_map(function ($d) { return substr($d, 8, 2) . '/' . substr($d, 5, 2); }, $dias),
        'serie' => array(
            'arboles' => $serie($wpdb->prepare("SELECT DATE(creado) d, COUNT(*) n FROM $ta WHERE creado>=%s GROUP BY d", $desde)),
            'mensajes' => $serie($wpdb->prepare("SELECT DATE(creado) d, COUNT(*) n FROM $ti WHERE tipo='regalo' AND creado>=%s GROUP BY d", $desde)),
            'deseos' => $serie($wpdb->prepare("SELECT DATE(creado) d, COUNT(*) n FROM $ti WHERE tipo='deseo' AND creado>=%s GROUP BY d", $desde)),
            'intercambios' => $serie($wpdb->prepare("SELECT DATE(creado) d, COUNT(*) n FROM $tg WHERE creado>=%s GROUP BY d", $desde)),
            'clics_tienda' => $evs('clic'), 'clics_tarjeta' => array_map(function ($d) use ($ct) { return isset($ct[$d]) ? (int) $ct[$d] : 0; }, $dias),
            'busquedas' => $evs('buscar'), 'imagenes' => $evs('imagen'),
        ),
        'ocasion' => $wpdb->get_results("SELECT ocasion k, COUNT(*) n FROM $ta GROUP BY ocasion ORDER BY n DESC", ARRAY_A),
        'tema' => $wpdb->get_results("SELECT IF(tema='','clasico',tema) k, COUNT(*) n FROM $ta GROUP BY k ORDER BY n DESC", ARRAY_A),
        'tiendas' => $wpdb->get_results("SELECT tienda k, COUNT(*) n, SUM(clics) c FROM $ti WHERE tipo='deseo' GROUP BY tienda ORDER BY n DESC LIMIT 8", ARRAY_A),
        'top_deseos' => $wpdb->get_results("SELECT titulo, tienda, precio, COUNT(*) n, SUM(clics) c FROM $ti WHERE tipo='deseo' GROUP BY titulo, tienda, precio ORDER BY n DESC, c DESC LIMIT 10", ARRAY_A),
        'top_arboles' => $wpdb->get_results("SELECT a.codigo, a.nombre, a.ocasion, a.visitas, a.creado, (SELECT COUNT(*) FROM $ti i WHERE i.arbol_id=a.id AND i.tipo='regalo') mensajes, (SELECT COUNT(*) FROM $ti i WHERE i.arbol_id=a.id AND i.tipo='deseo') deseos FROM $ta a ORDER BY mensajes DESC, a.visitas DESC LIMIT 15", ARRAY_A),
        'ultimos' => $wpdb->get_results("SELECT a.codigo, a.nombre, a.ocasion, a.creado, (SELECT COUNT(*) FROM $ti i WHERE i.arbol_id=a.id AND i.tipo='regalo') mensajes FROM $ta a ORDER BY a.id DESC LIMIT 12", ARRAY_A),
        'emojis' => $wpdb->get_results("SELECT IF(emoji='','🎁',emoji) k, COUNT(*) n FROM $ti WHERE tipo='regalo' GROUP BY k ORDER BY n DESC LIMIT 10", ARRAY_A),
        'hora' => $wpdb->get_results("SELECT HOUR(creado) h, COUNT(*) n FROM $ti WHERE tipo='regalo' GROUP BY h ORDER BY h", ARRAY_A),
    );
}
add_action('admin_menu', function () {
    add_management_page('Árbol de regalos', 'Árbol de regalos', 'manage_options', 'uo-arbol', 'uoarbol_admin');
});
function uoarbol_admin() {
    if (!current_user_can('manage_options')) { return; }
    uoarbol_listo();
    $s = uoarbol_stats(); $k = $s['kpi'];
    $pct = function ($a, $b) { return $b > 0 ? round($a * 100 / $b) . ' %' : '—'; };
    $card = function ($t, $v, $sub = '') { return '<div class="uoa-k"><span>' . esc_html($t) . '</span><b>' . esc_html(is_numeric($v) ? number_format((float) $v) : $v) . '</b>' . ($sub !== '' ? '<small>' . esc_html($sub) . '</small>' : '') . '</div>'; };
    echo '<div class="wrap uoa"><h1>🎄 Árbol de regalos · estadísticas</h1><p class="uoa-sub">ultraofertas.mx/arbol · los mensajes son secretos de cada dueño: aquí solo se cuentan, nunca se muestran. <a href="' . esc_url(uoarbol_url('')) . '" target="_blank">Abrir el árbol</a> · <a href="' . esc_url(uoarbol_url('intercambio/')) . '" target="_blank">Intercambio</a></p>';
    echo '<style>.uoa-sub{color:#646970;margin-top:-4px}.uoa-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px;margin:16px 0}.uoa-k{background:#fff;border:1px solid #dcdcde;border-radius:12px;padding:14px 16px;box-shadow:0 1px 2px rgba(0,0,0,.04)}.uoa-k span{display:block;color:#646970;font-size:12px;text-transform:uppercase;letter-spacing:.04em;font-weight:600}.uoa-k b{display:block;font-size:28px;line-height:1.2;margin-top:4px;color:#0d2a22}.uoa-k small{color:#2f8f68;font-weight:600}.uoa-c{display:grid;grid-template-columns:2fr 1fr;gap:14px;margin-bottom:14px}.uoa-p{background:#fff;border:1px solid #dcdcde;border-radius:12px;padding:16px}.uoa-p h2{margin:0 0 10px;font-size:15px}.uoa-p canvas{max-height:300px}.uoa-t{width:100%;border-collapse:collapse}.uoa-t th,.uoa-t td{text-align:left;padding:7px 8px;border-bottom:1px solid #f0f0f1;font-size:13px}.uoa-t th{color:#646970;font-weight:600}.uoa-h{font-size:13px;color:#646970;margin:-4px 0 10px}@media(max-width:960px){.uoa-c{grid-template-columns:1fr}}</style>';
    global $wpdb;
    $repm = $wpdb->get_results('SELECT m.id, m.uso, m.tk, a.codigo, a.nombre FROM ' . uoarbol_t('m') . ' m JOIN ' . uoarbol_t('a') . " a ON a.id=m.arbol_id WHERE m.reportado=1 AND m.uso IN ('foto','voz','album') ORDER BY m.id DESC LIMIT 50", ARRAY_A);
    $rept = $wpdb->get_results('SELECT id, codigo, nombre, bienvenida FROM ' . uoarbol_t('a') . ' WHERE bien_rep=1 ORDER BY id DESC LIMIT 50', ARRAY_A);
    $nrep = count($repm) + count($rept); $nonce = wp_create_nonce('uoarbol_rev'); $aj = admin_url('admin-ajax.php');
    echo '<div class="uoa-p" style="margin:12px 0;border-color:' . ($nrep ? '#d63638' : '#dcdcde') . '"><h2>🚩 Reportes por revisar (' . $nrep . ')</h2>' . ($nrep ? '<p style="margin-top:0;color:#646970">Lo reportado está oculto al público hasta que lo apruebes. «Aprobar» lo vuelve a mostrar y ya no se puede volver a reportar; «Borrar» lo elimina.</p>' : '<p style="margin:0;color:#646970">Nada reportado. Solo aparecen aquí la foto, la nota de voz y la bienvenida públicas de cada árbol (nunca los mensajes secretos).</p>');
    foreach ($repm as $r) { $u = esc_url($aj . '?action=uoarbol&op=media&m=' . (int) $r['id'] . '&t=' . $r['tk']);
        echo '<div class="uoa-rep">' . ($r['uso'] !== 'voz' ? '<img src="' . $u . '" style="max-width:160px;max-height:160px;border-radius:8px">' : '<audio controls preload="none" src="' . $u . '"></audio>') . '<div><b>' . esc_html($r['nombre']) . '</b> · ' . esc_html($r['codigo']) . ' · ' . ($r['uso'] === 'foto' ? 'foto' : ($r['uso'] === 'album' ? 'foto del álbum' : 'nota de voz')) . '<br><button class="button button-primary" data-rev="media" data-id="' . (int) $r['id'] . '" data-acc="aprobar">Aprobar</button> <button class="button" data-rev="media" data-id="' . (int) $r['id'] . '" data-acc="borrar">Borrar</button></div></div>'; }
    foreach ($rept as $r) { echo '<div class="uoa-rep"><div style="max-width:420px">«' . esc_html($r['bienvenida']) . '»</div><div><b>' . esc_html($r['nombre']) . '</b> · ' . esc_html($r['codigo']) . ' · bienvenida<br><button class="button button-primary" data-rev="texto" data-id="' . (int) $r['id'] . '" data-acc="aprobar">Aprobar</button> <button class="button" data-rev="texto" data-id="' . (int) $r['id'] . '" data-acc="borrar">Borrar</button></div></div>'; }
    echo '</div><style>.uoa-rep{display:flex;gap:14px;align-items:center;padding:10px 0;border-top:1px solid #f0f0f1}</style><script>document.addEventListener("click",function(e){var b=e.target.closest("[data-rev]");if(!b)return;b.disabled=true;var p=new URLSearchParams({action:"uoarbol",op:"rev",n:' . wp_json_encode($nonce) . ',que:b.dataset.rev,id:b.dataset.id,acc:b.dataset.acc});fetch(' . wp_json_encode($aj) . ',{method:"POST",body:p}).then(function(r){return r.json()}).then(function(x){if(x.ok){b.closest(".uoa-rep").remove()}else{b.disabled=false;alert("No se pudo")}})})</script>';
    $pa = get_option('uoarbol_patro', array()); if (!is_array($pa)) { $pa = array(); } $pa += array('on' => 0, 'marca' => '', 'url' => '', 'logo' => '', 'texto' => '', 'desde' => '', 'hasta' => '');
    $ev = get_option('uoarbol_ev', array()); $pv = 0; $pc = 0; if (is_array($ev)) { foreach ($ev as $d => $x) { if ($d >= (new DateTime('now', uoarbol_tz()))->modify('-30 days')->format('Y-m-d')) { $pv += isset($x['patro_v']) ? (int) $x['patro_v'] : 0; $pc += isset($x['patro_c']) ? (int) $x['patro_c'] : 0; } } }
    $act = (bool) uoarbol_patro(); $ej = uoarbol_url(''); $ej2 = $wpdb->get_var('SELECT codigo FROM ' . uoarbol_t('a') . ' ORDER BY id DESC LIMIT 1');
    echo '<div class="uoa-p" style="margin:12px 0"><h2>🤝 Patrocinio «Con el apoyo de…» — ' . ($act ? '<span style="color:#008a20">ENCENDIDO</span>' : '<span style="color:#646970">apagado</span>') . '</h2><p style="margin-top:0;color:#646970">Una línea pequeña bajo el árbol de todos los árboles, con la etiqueta «Publicidad». Déjalo apagado hasta tener la primera marca. Últimos 30 días: <b>' . number_format($pv) . '</b> vistas · <b>' . number_format($pc) . '</b> clics' . ($pv ? ' (' . round($pc * 100 / $pv, 1) . ' %)' : '') . '.' . ($ej2 ? ' <a href="' . esc_url(uoarbol_url($ej2 . '/') . '?patro_prev=1') . '" target="_blank">Ver cómo se ve</a> (solo tú, aunque esté apagado).' : '') . '</p>';
    echo '<form id="uoa-patro" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px;align-items:end">'
        . '<label>Marca<br><input name="marca" maxlength="60" value="' . esc_attr($pa['marca']) . '" style="width:100%"></label>'
        . '<label>Enlace de la marca<br><input name="url" type="url" value="' . esc_attr($pa['url']) . '" placeholder="https://" style="width:100%"></label>'
        . '<label>Logo (URL https, opcional)<br><input name="logo" type="url" value="' . esc_attr($pa['logo']) . '" placeholder="https://…/logo.png" style="width:100%"></label>'
        . '<label>Texto<br><input name="texto" maxlength="40" value="' . esc_attr($pa['texto']) . '" placeholder="Con el apoyo de" style="width:100%"></label>'
        . '<label>Desde (opcional)<br><input name="desde" type="date" value="' . esc_attr($pa['desde']) . '"></label>'
        . '<label>Hasta (opcional)<br><input name="hasta" type="date" value="' . esc_attr($pa['hasta']) . '"></label>'
        . '<label><input type="checkbox" name="on" value="1"' . checked((int) $pa['on'], 1, false) . '> Encendido</label>'
        . '<div><button class="button button-primary" type="submit">Guardar patrocinio</button> <span id="uoa-patro-r" style="margin-left:8px"></span></div></form></div>';
    echo '<script>document.getElementById("uoa-patro").addEventListener("submit",function(e){e.preventDefault();var f=new FormData(e.target);f.append("action","uoarbol");f.append("op","patro");f.append("n",' . wp_json_encode($nonce) . ');if(!e.target.on.checked)f.set("on","0");var r=document.getElementById("uoa-patro-r");r.textContent="Guardando…";fetch(' . wp_json_encode($aj) . ',{method:"POST",body:f,credentials:"same-origin"}).then(function(x){return x.json()}).then(function(j){r.textContent=j.ok?(j.activo?"Guardado: ya se muestra en los árboles.":"Guardado (no se muestra: apagado o fuera de fechas)."):(j.error||"No se pudo guardar.");if(j.ok)setTimeout(function(){location.reload()},900)})});</script>';
    echo '<div class="uoa-g">' . $card('Árboles', $k['arboles'], '+' . $k['arboles_hoy'] . ' hoy') . $card('Mensajes secretos', $k['mensajes'], '+' . $k['mensajes_hoy'] . ' hoy') . $card('Visitas a árboles', $k['visitas']) .
        $card('Árboles con mensajes', $k['con_mensajes'], $pct($k['con_mensajes'], $k['arboles']) . ' del total') . $card('Deseos en listas', $k['deseos'], $k['con_deseos'] . ' árboles con lista') . $card('Clics a tiendas', $k['clics'], $pct($k['clics'], $k['deseos']) . ' por deseo') .
        $card('Deseos apartados', $k['apartados']) . $card('Clics a tarjetas Amazon', $k['clics_tarjeta'], $k['con_correo'] . ' árboles aceptan tarjeta') . $card('Búsquedas de deseos', $k['busquedas']) .
        $card('Imágenes para redes', $k['imagenes'], $k['copias'] . ' textos copiados') . $card('Intercambios', $k['intercambios'], $k['participantes'] . ' participantes') . $card('Amigos secretos vistos', $k['vistos'], $pct($k['vistos'], $k['participantes'])) . '</div>';
    echo '<div class="uoa-c"><div class="uoa-p"><h2>Actividad de los últimos 30 días</h2><canvas id="uoa1"></canvas></div><div class="uoa-p"><h2>Embudo</h2><p class="uoa-h">De visitas a dinero</p><canvas id="uoa2"></canvas></div></div>';
    echo '<div class="uoa-c"><div class="uoa-p"><h2>Clics que dejan dinero (30 días)</h2><canvas id="uoa3"></canvas></div><div class="uoa-p"><h2>Ocasión</h2><canvas id="uoa4"></canvas></div></div>';
    echo '<div class="uoa-c"><div class="uoa-p"><h2>¿A qué hora dejan mensajes?</h2><canvas id="uoa5"></canvas></div><div class="uoa-p"><h2>Estilo de árbol</h2><canvas id="uoa6"></canvas></div></div>';
    $tabla = function ($cols, $rows) { $h = '<table class="uoa-t"><thead><tr>'; foreach ($cols as $c) { $h .= '<th>' . esc_html($c[0]) . '</th>'; } $h .= '</tr></thead><tbody>'; if (!$rows) { $h .= '<tr><td colspan="' . count($cols) . '">Sin datos todavía.</td></tr>'; } foreach ($rows as $r) { $h .= '<tr>'; foreach ($cols as $c) { $h .= '<td>' . $c[1]($r) . '</td>'; } $h .= '</tr>'; } return $h . '</tbody></table>'; };
    echo '<div class="uoa-c"><div class="uoa-p"><h2>Árboles con más mensajes</h2>' . $tabla(array(
        array('Árbol', function ($r) { return '<a href="' . esc_url(uoarbol_url($r['codigo'] . '/')) . '" target="_blank">' . esc_html($r['nombre']) . '</a> <code>' . esc_html(strtoupper($r['codigo'])) . '</code>'; }),
        array('Ocasión', function ($r) { return esc_html($r['ocasion']); }), array('Mensajes', function ($r) { return (int) $r['mensajes']; }), array('Deseos', function ($r) { return (int) $r['deseos']; }), array('Visitas', function ($r) { return (int) $r['visitas']; }),
        array('Creado', function ($r) { return esc_html(substr($r['creado'], 0, 16)); })), $s['top_arboles']) . '</div>';
    echo '<div class="uoa-p"><h2>Tiendas en las listas</h2>' . $tabla(array(array('Tienda', function ($r) { return esc_html(uoarbol_tienda_nombre($r['k'])); }), array('Deseos', function ($r) { return (int) $r['n']; }), array('Clics', function ($r) { return (int) $r['c']; })), $s['tiendas']) .
        '<h2 style="margin-top:16px">Etiquetas favoritas</h2>' . $tabla(array(array('Emoji', function ($r) { return esc_html($r['k']); }), array('Regalos', function ($r) { return (int) $r['n']; })), $s['emojis']) . '</div></div>';
    echo '<div class="uoa-c"><div class="uoa-p"><h2>Lo más deseado</h2>' . $tabla(array(array('Producto', function ($r) { return esc_html(mb_substr($r['titulo'], 0, 70)); }), array('Tienda', function ($r) { return esc_html(uoarbol_tienda_nombre($r['tienda'])); }),
        array('Precio', function ($r) { return $r['precio'] > 0 ? '$' . number_format((float) $r['precio']) : '—'; }), array('En listas', function ($r) { return (int) $r['n']; }), array('Clics', function ($r) { return (int) $r['c']; })), $s['top_deseos']) . '</div>';
    echo '<div class="uoa-p"><h2>Últimos árboles</h2>' . $tabla(array(array('Árbol', function ($r) { return '<a href="' . esc_url(uoarbol_url($r['codigo'] . '/')) . '" target="_blank">' . esc_html($r['nombre']) . '</a>'; }), array('Mensajes', function ($r) { return (int) $r['mensajes']; }), array('Creado', function ($r) { return esc_html(substr($r['creado'], 5, 11)); })), $s['ultimos']) . '</div></div>';
    $j = wp_json_encode($s, JSON_UNESCAPED_UNICODE);
    echo '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script><script>(function(){var S=' . $j . ';if(!window.Chart)return;Chart.defaults.font.family="-apple-system,Segoe UI,Roboto,sans-serif";Chart.defaults.color="#646970";
var c1="#2f8f68",c2="#e2483f",c3="#f0b630",c4="#3f78e0",c5="#9156db",c6="#ec6fa6";
new Chart(document.getElementById("uoa1"),{type:"line",data:{labels:S.dias,datasets:[{label:"Árboles",data:S.serie.arboles,borderColor:c1,backgroundColor:c1+"33",fill:true,tension:.35},{label:"Mensajes",data:S.serie.mensajes,borderColor:c2,tension:.35},{label:"Deseos",data:S.serie.deseos,borderColor:c3,tension:.35},{label:"Intercambios",data:S.serie.intercambios,borderColor:c5,tension:.35}]},options:{responsive:true,interaction:{mode:"index",intersect:false},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
var k=S.kpi;new Chart(document.getElementById("uoa2"),{type:"bar",data:{labels:["Visitas","Mensajes","Deseos","Clics tienda","Clics tarjeta"],datasets:[{data:[k.visitas,k.mensajes,k.deseos,k.clics,k.clics_tarjeta],backgroundColor:[c4,c2,c3,c1,c5],borderRadius:6}]},options:{indexAxis:"y",plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{precision:0}}}}});
new Chart(document.getElementById("uoa3"),{type:"bar",data:{labels:S.dias,datasets:[{label:"Clics a tiendas",data:S.serie.clics_tienda,backgroundColor:c1,borderRadius:4},{label:"Clics a tarjetas",data:S.serie.clics_tarjeta,backgroundColor:c5,borderRadius:4},{label:"Búsquedas",data:S.serie.busquedas,type:"line",borderColor:c3,tension:.35}]},options:{scales:{x:{stacked:true},y:{stacked:true,beginAtZero:true,ticks:{precision:0}}}}});
var oc={navidad:"Navidad",anionuevo:"Año Nuevo",reyes:"Reyes",cumple:"Cumpleaños",amor:"Amor y Amistad",mama:"Día de las Madres",nino:"Día del Niño",papa:"Día del Padre",grad:"Graduación",fecha:"Otra fecha"};new Chart(document.getElementById("uoa4"),{type:"doughnut",data:{labels:S.ocasion.map(function(x){return oc[x.k]||x.k}),datasets:[{data:S.ocasion.map(function(x){return +x.n}),backgroundColor:[c1,c5,c3,c4]}]},options:{plugins:{legend:{position:"bottom"}}}});
var hs=[];for(var i=0;i<24;i++){hs.push(0)}S.hora.forEach(function(x){hs[+x.h]=+x.n});new Chart(document.getElementById("uoa5"),{type:"bar",data:{labels:hs.map(function(_,i){return i+"h"}),datasets:[{label:"Mensajes",data:hs,backgroundColor:c2,borderRadius:4}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
var tn={clasico:"Clásico",nevado:"Nevado",dorado:"Dorado",rosa:"Rosa",reyes:"Reyes"};new Chart(document.getElementById("uoa6"),{type:"doughnut",data:{labels:S.tema.map(function(x){return tn[x.k]||x.k}),datasets:[{data:S.tema.map(function(x){return +x.n}),backgroundColor:[c1,"#9fd3c7",c3,c6,c5]}]},options:{plugins:{legend:{position:"bottom"}}}});
})();</script></div>';
}

}
