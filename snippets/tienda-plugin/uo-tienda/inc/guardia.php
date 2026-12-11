<?php
/**
 * UO-TIENDA · Guardia de importación (11 dic 2026, pendiente #31)
 * Todo producto que llegue de fuera (Dropi/Dropify, la API REST de WooCommerce, un cron o ajax de un plugin)
 * entra como BORRADOR y marcado para revisión, para que el comparador de precios lo vea antes de publicar
 * (regla de Sergio: margen del 15 % y no publicar lo que salga exageradamente más caro que el mercado).
 * No toca: productos de uot_importar (ya traen _uot_clave), productos de vendedores de Dokan
 * (los modera el snippet de Marketplace) ni productos creados a mano por el admin en wp-admin.
 * Escotilla: uot_guardia_off = 1.
 */
if (!defined('ABSPATH')) { return; }
add_action('woocommerce_new_product', function ($id) {
    if (get_option('uot_guardia_off') || get_option('uot_off')) { return; }
    $fuera = (defined('REST_REQUEST') && REST_REQUEST) || wp_doing_cron() || wp_doing_ajax() || (defined('WP_CLI') && WP_CLI) || !is_admin();
    if (!$fuera) { return; }
    if (current_user_can('manage_options') && !empty($_SERVER['HTTP_X_WP_NONCE'])) { return; } // el admin desde su navegador
    if (get_post_meta($id, '_uot_clave', true)) { return; }
    $autor = (int) get_post_field('post_author', $id);
    if ($autor && function_exists('dokan_is_user_seller') && dokan_is_user_seller($autor) && !user_can($autor, 'manage_options')) { return; }
    $ua = strtolower((string) ($_SERVER['HTTP_USER_AGENT'] ?? '')); $ruta = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $prov = (strpos($ua, 'dropi') !== false || stripos($ruta, 'dropi') !== false) ? 'dropi' : 'externo';
    update_post_meta($id, '_uot_clave', $prov . ':wc' . $id);
    update_post_meta($id, '_uot_prov', $prov);
    update_post_meta($id, '_uot_veredicto', 'Importado de fuera: falta costo del proveedor y comparar con el mercado antes de publicar');
    update_post_meta($id, '_uot_actualizado', current_time('mysql'));
    if (get_post_status($id) !== 'draft') { wp_update_post(array('ID' => $id, 'post_status' => 'draft')); }
}, 99);
