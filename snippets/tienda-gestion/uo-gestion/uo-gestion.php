<?php
/**
 * Plugin Name: UO Gestión de la tienda
 * Description: Vendedores (solicitud, verificación, prueba, límites, señales de fraude), pedidos, envíos, proveedor, dinero y panel único de Sergio (/panel-tienda/). Código propio sobre WooCommerce y Dokan Lite; no copia nada de Dokan Pro. Repo vanyeuan19/uo-fabrica-videos, snippets/tienda-gestion.
 * Version: 2.1.0
 * Author: UltraOfertas
 * Escotilla: opción uog_off = 1.
 */
if (!defined('ABSPATH')) { exit; }
define('UOG_V', '2.1.0');
define('UOG_PRIV', dirname(untrailingslashit(ABSPATH)) . '/tienda-privado'); // fuera del sitio público

function uog_on() { return !get_option('uog_off') && function_exists('WC') && function_exists('dokan_is_user_seller'); }
function uog_cfg($k = null) {
    $d = array('p_prod' => 10, 'p_precio' => 3000, 'p_ped' => 10, 'ret_prueba' => 7, 'ret_pleno' => 7, 'h_envio' => 48, 'd_auto' => 15, 'd_pregunta' => 5, 'sube_ped' => 10, 'sube_dias' => 30, 'compra_auto' => 0, 'tope_dia' => 0, 'digesto' => 1, 'com' => 12, 'com_iva' => 1, 'p_min' => 100, 'clabe_dias' => 3, 'ret_on' => 0, 'ret_isr' => 2.5, 'ret_iva' => 8, 'ret_isr_sin' => 20, 'ret_iva_sin' => 16);
    $c = wp_parse_args((array) get_option('uog_cfg', array()), $d);
    return $k === null ? $c : ($c[$k] ?? null);
}
function uog_t($n) { global $wpdb; return $wpdb->prefix . 'uog_' . $n; }
add_action('plugins_loaded', function () {
    if (get_option('uog_bd') !== '1') {
        global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php'; $c = $wpdb->get_charset_collate();
        dbDelta('CREATE TABLE ' . uog_t('solic') . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n f datetime NOT NULL,\n estado varchar(20) NOT NULL,\n correo varchar(120) NOT NULL,\n nombre varchar(120) NOT NULL,\n tienda varchar(80) NOT NULL,\n datos longtext NOT NULL,\n clave varchar(40) NOT NULL,\n ip_h varchar(40) NOT NULL,\n tel varchar(15) NOT NULL,\n uid bigint unsigned NOT NULL DEFAULT 0,\n nota text NULL,\n PRIMARY KEY  (id),\n KEY estado (estado),\n KEY correo (correo)\n) $c;");
        dbDelta('CREATE TABLE ' . uog_t('msj') . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n f datetime NOT NULL,\n tipo varchar(6) NOT NULL,\n ref bigint unsigned NOT NULL,\n vend bigint unsigned NOT NULL,\n cli bigint unsigned NOT NULL,\n de varchar(3) NOT NULL,\n txt text NOT NULL,\n resp text NULL,\n f_resp datetime NULL,\n leido tinyint NOT NULL DEFAULT 0,\n PRIMARY KEY  (id),\n KEY hilo (tipo,ref),\n KEY vend (vend,leido)\n) $c;");
        dbDelta('CREATE TABLE ' . uog_t('rep') . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n f datetime NOT NULL,\n vend bigint unsigned NOT NULL,\n uid bigint unsigned NOT NULL,\n pedido bigint unsigned NOT NULL DEFAULT 0,\n motivo varchar(60) NOT NULL,\n txt text NOT NULL,\n estado varchar(12) NOT NULL DEFAULT 'abierto',\n nota text NULL,\n PRIMARY KEY  (id),\n KEY vend (vend,estado)\n) $c;");
        dbDelta('CREATE TABLE ' . uog_t('bit') . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n f datetime NOT NULL,\n quien varchar(60) NOT NULL,\n tipo varchar(20) NOT NULL,\n ref bigint unsigned NOT NULL DEFAULT 0,\n txt text NOT NULL,\n PRIMARY KEY  (id),\n KEY ref (tipo,ref)\n) $c;");
        update_option('uog_bd', '1');
    }
});
/* Bitácora: todo lo que decide una persona o el sistema queda escrito. */
function uog_bit($tipo, $ref, $txt, $quien = '') {
    global $wpdb; if ($quien === '') { $u = wp_get_current_user(); $quien = $u && $u->ID ? $u->user_login : 'sistema'; }
    $wpdb->insert(uog_t('bit'), array('f' => current_time('mysql'), 'quien' => $quien, 'tipo' => $tipo, 'ref' => (int) $ref, 'txt' => mb_substr($txt, 0, 1000)));
}
function uog_admin() { return get_option('admin_email'); }
function uog_mail($para, $asunto, $titulo, $html) {
    if (!is_email($para)) { return false; }
    $m = WC()->mailer(); return $m->send($para, $asunto, $m->wrap_message($titulo, $html));
}
function uog_boton($url, $txt) { return '<p style="margin:22px 0"><a href="' . esc_url($url) . '" style="background:#FFC72E;color:#12234A;padding:14px 24px;border-radius:14px;text-decoration:none;font-weight:700;display:inline-block">' . esc_html($txt) . '</a></p>'; }
function uog_ip() { return substr(hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), wp_salt('nonce')), 0, 32); }
function uog_freno($q, $max, $seg) { $k = 'uog_f_' . md5($q . uog_ip()); $n = (int) get_transient($k); if ($n >= $max) { return false; } set_transient($k, $n + 1, $seg); return true; }
function uog_p($k, $max = 200, $area = false) { $v = wp_unslash($_POST[$k] ?? ''); if (is_array($v)) { return ''; } return mb_substr(trim($area ? sanitize_textarea_field($v) : sanitize_text_field($v)), 0, $max); }
function uog_fecha($f, $h = true) { $t = is_numeric($f) ? (int) $f : strtotime((string) $f); if (!$t) { return '—'; } $m = array('', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'); return (is_numeric($f) ? wp_date('j', $t) . ' ' . $m[(int) wp_date('n', $t)] . ($h ? ', ' . wp_date('H:i', $t) : '') : date('j', $t) . ' ' . $m[(int) date('n', $t)] . ($h ? ', ' . date('H:i', $t) : '')); }
function uog_pesos($n) { return ($n < 0 ? '-' : '') . '$' . number_format(abs((float) $n), abs((float) $n) == floor(abs((float) $n)) ? 0 : 2); }
function uog_tienda_nombre($v) { $i = get_user_meta($v, 'dokan_profile_settings', true); return is_array($i) && !empty($i['store_name']) ? $i['store_name'] : (get_the_author_meta('display_name', $v) ?: 'Tienda'); }
function uog_es_vend($v) { return $v && dokan_is_user_seller($v) && !user_can($v, 'manage_options'); }
/* Quita teléfonos, correos y enlaces de los mensajes: así nadie saca la venta (ni el cobro) fuera de la tienda. */
function uog_limpia($t, &$tocado = false) {
    $n = preg_replace(array('/[\w.+-]+\s?@\s?[\w-]+\s?\.\s?\w{2,}/u', '~(https?://|www\.)\S+~iu', '/(?<![\d#])(?:\+?\d[\s().-]?){10,13}(?!\d)/u', '/\b(whats?app|wsp|telegram|fuera de la (página|tienda))\b/iu'), '[dato oculto]', $t);
    $tocado = $n !== $t; return $n;
}
foreach (array('estilo', 'solicitud', 'control', 'pedidos', 'pagos', 'vendedor', 'panel', 'app', 'listo') as $f) { require_once __DIR__ . '/inc/' . $f . '.php'; }

/* Página real para cada parte pública (una sola vez). */
add_action('init', function () {
    if (get_option('uog_pag') === '1' || !uog_on()) { return; }
    foreach (array('vende' => array('Vende en UltraOfertas', '[uog_vende]'), 'rastrear-pedido' => array('Rastrea tu pedido', '[uog_rastrear]')) as $s => $p) { if (!get_page_by_path($s)) { wp_insert_post(array('post_type' => 'page', 'post_status' => 'publish', 'post_name' => $s, 'post_title' => $p[0], 'post_content' => $p[1], 'comment_status' => 'closed')); } }
    update_option('uog_pag', '1');
}, 99);
/* La tarea de cada hora */
add_action('init', function () { if (uog_on() && !wp_next_scheduled('uog_hora')) { wp_schedule_event(time() + 300, 'hourly', 'uog_hora'); } });

/* El complemento de Dropi deja dos entradas para visitantes sin sesión que no hacen falta: fuera. */
add_action('init', function () { remove_all_actions('wp_ajax_nopriv_import'); remove_all_actions('wp_ajax_nopriv_get-woo-products'); }, 999);
/* ¿Se puede cobrar? Para que las demás páginas lo pregunten. */
function uog_cobro_listo() { if (!function_exists('WC')) { return false; } foreach (WC()->payment_gateways()->payment_gateways() as $g) { if ($g->enabled === 'yes' && (strpos($g->id, 'woo-mercado-pago') !== 0 || get_option('_mp_access_token_prod'))) { return true; } } return false; }
