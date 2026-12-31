<?php
/**
 * Plugin Name: UO Tienda
 * Description: Tienda UltraOfertas (tienda.ultraofertas.mx): proveedores y comparador de precios, marketplace a la medida sobre Dokan Lite, guardia de importación y portada estilo app. Código propio (repo vanyeuan19/uo-fabrica-videos, carpeta snippets/uo-tienda-*).
 * Version: 2.0.0
 * Author: UltraOfertas
 */
if (!defined('ABSPATH')) { exit; }
define('UOT_V', '2.0.12310400');
foreach (array('nucleo', 'marketplace', 'marketplace2', 'marketplace3', 'marketplace4', 'guardia', 'tema', 'datos', 'catalogo', 'paginas', 'portada') as $f) {
    if (!get_option('uot_mod_off_' . $f)) { require_once __DIR__ . '/inc/' . $f . '.php'; }
}
