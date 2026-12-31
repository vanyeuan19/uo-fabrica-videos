<?php
/**
 * Plugin Name: UO Proveedores
 * Description: Importar, poner precio, vigilar y pedir productos de AliExpress y Dropi para la tienda UltraOfertas. Código propio, sin límite de productos. Panel: /panel-proveedores/. Repo vanyeuan19/uo-fabrica-videos, snippets/tienda-proveedores.
 * Version: 1.3.0
 * Author: UltraOfertas
 * Escotilla: opción uop_off = 1.
 */
if (!defined('ABSPATH')) { exit; }
define('UOP_V', '1.3.0');
function uop_on() { return !get_option('uop_off') && function_exists('WC'); }
function uop_cfg($k = null) {
    $d = array(
        'modo' => 'impuestos', 'rangos' => array(array(60, 120, 0), array(200, 100, 0), array(600, 80, 0), array(0, 60, 0)), 'usd' => 20.5, 'colchon' => 3, 'imp_fuera' => 33.5, 'termina9' => 1,
        'solo_mx' => 1, 'dias_max' => 12, 'estado' => 'draft',
        'sin_stock' => 'agotar', 'sube' => 'ajustar', 'salto' => 25, 'desaparece' => 'borrador', 'stock_min' => 2,
        'dropi_pct' => 5, 'costo_tol' => 8, 'env_aparte' => 1, 'env_tarifa' => 229, 'env_min' => 300, 'ae_auto' => 0, 'aviso' => 1,
    );
    $c = array_merge($d, array_intersect_key((array) get_option('uop_cfg', array()), $d)); return $k === null ? $c : ($c[$k] ?? null);
}
function uop_t($n) { global $wpdb; return $wpdb->prefix . 'uop_' . $n; }
add_action('plugins_loaded', function () {
    if (get_option('uop_bd') === '1') { return; } global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php'; $c = $wpdb->get_charset_collate();
    dbDelta('CREATE TABLE ' . uop_t('bandeja') . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n f datetime NOT NULL,\n clave varchar(60) NOT NULL,\n datos longtext NOT NULL,\n PRIMARY KEY  (id),\n UNIQUE KEY clave (clave)\n) $c;");
    dbDelta('CREATE TABLE ' . uop_t('reg') . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n f datetime NOT NULL,\n tipo varchar(12) NOT NULL,\n nivel tinyint NOT NULL DEFAULT 0,\n ref bigint unsigned NOT NULL DEFAULT 0,\n txt varchar(600) NOT NULL,\n PRIMARY KEY  (id),\n KEY tipo (tipo,id)\n) $c;");
    update_option('uop_bd', '1');
}, 5);
/* Registro: nivel 0 normal, 1 aviso, 2 falla. */
function uop_reg($tipo, $ref, $txt, $nivel = 0) { global $wpdb; $wpdb->insert(uop_t('reg'), array('f' => current_time('mysql'), 'tipo' => $tipo, 'nivel' => $nivel, 'ref' => (int) $ref, 'txt' => mb_substr(wp_strip_all_tags($txt), 0, 600))); if (wp_rand(1, 200) === 1) { $wpdb->query('DELETE FROM ' . uop_t('reg') . ' WHERE f < DATE_SUB(NOW(), INTERVAL 120 DAY)'); } }
function uop_pesos($n) { return '$' . number_format((float) $n, abs($n - round($n)) < .005 ? 0 : 2); }
function uop_norm($t) { return trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower(remove_accents((string) $t)))); }
/* Un correo por asunto cada 12 horas como mucho: avisa sin llenar la bandeja. */
function uop_avisa($asunto, $html, $clave = '') { if (!uop_cfg('aviso')) { return; } $k = 'uop_av_' . md5($clave ?: $asunto); if (get_transient($k)) { return; } set_transient($k, 1, 12 * HOUR_IN_SECONDS); $b = '<p><a href="' . esc_url(home_url('/panel-proveedores/')) . '">Abrir proveedores</a></p>'; if (function_exists('uog_mail')) { uog_mail(get_option('admin_email'), $asunto, $asunto, $html . $b); } else { wp_mail(get_option('admin_email'), $asunto, wp_strip_all_tags($html)); } }
foreach (array('reglas', 'aliexpress', 'dropi', 'importa', 'sincroniza', 'envio', 'juntos', 'compra', 'pantalla') as $f) { require_once __DIR__ . '/inc/' . $f . '.php'; }
