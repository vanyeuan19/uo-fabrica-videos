<?php
/**
 * UO-TIENDA · Núcleo de la tienda propia (11 dic 2026, sesión claude-11dic-tienda, pendientes #16/#31)
 * - Conectores de proveedores (CT, Syscom, Ingram, Dropi, Printful, CJ): se registran aquí y se encienden cuando
 *   Sergio da de alta la cuenta y pega sus llaves. Sin llaves, no hacen nada.
 * - Reglas de precio: precio = costo + margen (objetivo 15 %, mínimo 8 %), redondeado a pesos.
 *   Antes de publicar se compara con el precio de mercado que ya conoce el sitio (ofertas de afiliado y productos
 *   vigilados). Si quedamos más de X % por encima (tolerancia, 10 % por defecto), el producto se queda en borrador.
 * - Compra automática al proveedor: APAGADA (uot_compra_auto). Sergio no la ha autorizado.
 * - Panel: Herramientas → Tienda UltraOfertas (conectores, reglas, productos en revisión y ventas).
 * Escotilla: uot_off = 1.
 */
if (!defined('ABSPATH')) { return; }

function uot_cfg() {
    $c = get_option('uot_cfg');
    return wp_parse_args(is_array($c) ? $c : array(), array('margen' => 15, 'margen_min' => 8, 'tolerancia' => 10, 'compra_auto' => 0, 'tope_dia' => 0));
}

/* Proveedores conocidos. 'campos' = llaves que pega Sergio (se guardan en uot_llaves, nunca se muestran). */
function uot_conectores() {
    return apply_filters('uot_conectores', array(
        'ct'       => array('n' => 'CT Internacional (CT Connect)', 'tipo' => 'tecnologia', 'mx' => 1, 'campos' => array('cliente', 'usuario', 'token'), 'nota' => 'API oficial: catálogo, existencias, pedidos con envío directo al cliente. Requiere alta de distribuidor e IP fija.'),
        'syscom'   => array('n' => 'Syscom', 'tipo' => 'tecnologia', 'mx' => 1, 'campos' => array('client_id', 'client_secret'), 'nota' => 'Distribuye DJI (línea profesional). Alta de distribuidor.'),
        'ingram'   => array('n' => 'Ingram Micro México', 'tipo' => 'tecnologia', 'mx' => 1, 'campos' => array('client_id', 'client_secret', 'customer_number'), 'nota' => 'API de revendedor gratis (developer.ingrammicro.com); ofrece dropshipping en México. Falta confirmar la API para México.'),
        'dropi'    => array('n' => 'Dropi México', 'tipo' => 'general', 'mx' => 1, 'campos' => array('token'), 'nota' => 'Catálogo general, contra entrega. Sin API pública: se conecta con el token de su integración.'),
        'printful' => array('n' => 'Printful', 'tipo' => 'marca_propia', 'mx' => 1, 'campos' => array('token'), 'nota' => 'Marca propia (playeras, tazas). API oficial.'),
        'cj'       => array('n' => 'CJdropshipping', 'tipo' => 'huecos', 'mx' => 0, 'campos' => array('email', 'api_key'), 'nota' => 'Solo huecos: China, 33.5 % de tasa. No activar el plan Prime.'),
    ));
}
function uot_llaves($id) { $k = get_option('uot_llaves'); return is_array($k) && !empty($k[$id]) && is_array($k[$id]) ? $k[$id] : array(); }
function uot_conectado($id) { $c = uot_conectores(); if (empty($c[$id])) { return false; } $k = uot_llaves($id); foreach ($c[$id]['campos'] as $f) { if (empty($k[$f])) { return false; } } return true; }

/* ---------- Precio de mercado con lo que ya sabe el sitio ---------- */
function uot_norm($t) { return trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9 ]/', ' ', remove_accents(mb_strtolower((string) $t))))); }
/* Modelo: la "palabra" con letras y números más larga (p. ej. 55A6N, SM-A556E, SRSXB100). */
function uot_modelo($titulo) {
    preg_match_all('/\b(?=[A-Za-z0-9-]*\d)(?=[A-Za-z0-9-]*[A-Za-z])[A-Za-z0-9-]{4,}\b/', (string) $titulo, $m);
    $c = array_filter($m[0], function ($x) { return !preg_match('/^(\d+(gb|tb|mah|w|hz|mp|pulgadas|in))$/i', $x); });
    usort($c, function ($a, $b) { return strlen($b) - strlen($a); });
    return $c ? strtoupper($c[0]) : '';
}
function uot_precio_mercado($titulo, $marca = '') {
    $mod = uot_modelo($titulo);
    $res = array('modelo' => $mod, 'min' => 0, 'fuente' => '', 'n' => 0);
    if ($mod === '') { return $res; }
    global $wpdb;
    $like = '%' . $wpdb->esc_like($mod) . '%';
    /* 1) productos vigilados (Amazon/AliExpress) revisados en 7 días */
    $r = $wpdb->get_row($wpdb->prepare("SELECT MIN(last_price) p, COUNT(*) n FROM {$wpdb->prefix}uopm_tracked_asins WHERE title LIKE %s AND last_price > 0 AND last_in_stock = 1 AND last_checked_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)", $like));
    if ($r && (float) $r->p > 0) { $res['min'] = (float) $r->p; $res['fuente'] = 'vigilados'; $res['n'] += (int) $r->n; }
    /* 2) ofertas publicadas en 30 días (Amazon, Mercado Libre, Liverpool, Walmart...) */
    $ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) AND post_title LIKE %s LIMIT 20", $like));
    foreach ($ids as $pid) {
        $p = (float) preg_replace('/[^0-9.]/', '', str_replace(',', '', (string) get_post_meta((int) $pid, 'rehub_offer_product_price', true)));
        if ($p > 0 && ($res['min'] == 0 || $p < $res['min'])) { $res['min'] = $p; $res['fuente'] = 'oferta #' . (int) $pid; }
        $res['n']++;
    }
    return $res;
}

/* Precio de venta y veredicto. */
function uot_precio($costo, $titulo, $marca = '') {
    $c = uot_cfg();
    $costo = (float) $costo;
    $p = ceil($costo * (1 + $c['margen'] / 100));
    $m = uot_precio_mercado($titulo, $marca);
    /* Sin precio de mercado no se publica solo: queda en borrador para revisarlo (regla de Sergio: comparar antes de publicar). */
    $v = array('costo' => $costo, 'precio' => $p, 'mercado' => $m, 'publicar' => false, 'motivo' => 'sin precio de mercado para comparar: revisar a mano');
    if ($m['min'] > 0) {
        $tope = $m['min'] * (1 + $c['tolerancia'] / 100);
        if ($p > $tope) {
            $pmin = ceil($costo * (1 + $c['margen_min'] / 100));
            if ($pmin <= $tope) { $v['precio'] = (int) floor($tope); $v['motivo'] = 'ajustado al mercado (' . $m['fuente'] . ' $' . $m['min'] . ')'; }
            else { $v['publicar'] = false; $v['precio'] = $pmin; $v['motivo'] = 'caro: con margen mínimo queda en $' . $pmin . ', el mercado está en $' . $m['min'] . ' (' . $m['fuente'] . ')'; }
        } else { $v['motivo'] = 'dentro del mercado (' . $m['fuente'] . ' $' . $m['min'] . ')'; }
    }
    return $v;
}

/* Alta o actualización de un producto del proveedor en WooCommerce. $it: prov, sku, titulo, marca, costo, stock, imagenes[], desc, categoria */
function uot_importar($it) {
    if (get_option('uot_off') || !class_exists('WC_Product_Simple')) { return array('ok' => false, 'motivo' => 'tienda apagada o sin WooCommerce'); }
    $clave = sanitize_key($it['prov']) . ':' . sanitize_text_field($it['sku']);
    $ex = wc_get_products(array('limit' => 1, 'meta_key' => '_uot_clave', 'meta_value' => $clave, 'status' => array('draft', 'publish', 'pending', 'private'), 'return' => 'ids'));
    $v = uot_precio($it['costo'], $it['titulo'], isset($it['marca']) ? $it['marca'] : '');
    $p = $ex ? wc_get_product($ex[0]) : new WC_Product_Simple();
    $p->set_name($it['titulo']);
    $p->set_regular_price((string) $v['precio']);
    $p->set_manage_stock(true); $p->set_stock_quantity(max(0, (int) $it['stock']));
    if (!empty($it['desc'])) { $p->set_description(wp_kses_post($it['desc'])); }
    $p->set_status($v['publicar'] && (int) $it['stock'] > 0 ? 'publish' : 'draft');
    $p->update_meta_data('_uot_clave', $clave);
    $p->update_meta_data('_uot_prov', sanitize_key($it['prov']));
    $p->update_meta_data('_uot_costo', (float) $it['costo']);
    $p->update_meta_data('_uot_veredicto', $v['motivo']);
    $p->update_meta_data('_uot_actualizado', current_time('mysql'));
    $id = $p->save();
    return array('ok' => true, 'id' => $id, 'estado' => $p->get_status(), 'precio' => $v['precio'], 'motivo' => $v['motivo']);
}

/* ---------- Panel ---------- */
add_action('admin_menu', function () { add_management_page('Tienda UltraOfertas', 'Tienda UltraOfertas', 'manage_options', 'uo-tienda', 'uot_pantalla'); });
add_action('admin_post_uot_guardar', function () {
    if (!current_user_can('manage_options') || !check_admin_referer('uot_g')) { wp_die('Sin permiso'); }
    $c = uot_cfg();
    foreach (array('margen', 'margen_min', 'tolerancia') as $k) { if (isset($_POST[$k])) { $c[$k] = max(0, min(100, (float) $_POST[$k])); } }
    update_option('uot_cfg', $c, false);
    $id = sanitize_key($_POST['prov'] ?? '');
    $cs = uot_conectores();
    if ($id && isset($cs[$id])) {
        $k = get_option('uot_llaves'); $k = is_array($k) ? $k : array();
        foreach ($cs[$id]['campos'] as $f) { $v = trim((string) wp_unslash($_POST['k_' . $f] ?? '')); if ($v !== '') { $k[$id][$f] = $v; } }
        update_option('uot_llaves', $k, false);
    }
    wp_safe_redirect(admin_url('tools.php?page=uo-tienda&ok=1')); exit;
});
function uot_ventas($dias) {
    if (!function_exists('wc_get_orders')) { return array(); }
    $o = wc_get_orders(array('limit' => -1, 'date_created' => '>' . (time() - $dias * DAY_IN_SECONDS), 'return' => 'objects'));
    $r = array('pedidos' => 0, 'ventas' => 0, 'margen' => 0, 'por_estado' => array());
    foreach ($o as $x) {
        $st = $x->get_status(); $r['por_estado'][$st] = ($r['por_estado'][$st] ?? 0) + 1;
        if (!in_array($st, array('processing', 'completed', 'on-hold'), true)) { continue; }
        $r['pedidos']++; $r['ventas'] += (float) $x->get_total();
        foreach ($x->get_items() as $li) { $pid = $li->get_product_id(); $co = (float) get_post_meta($pid, '_uot_costo', true); $r['margen'] += (float) $li->get_total() - $co * $li->get_quantity(); }
    }
    return $r;
}
function uot_pantalla() {
    $c = uot_cfg(); $cs = uot_conectores();
    echo '<div class="wrap" style="max-width:1100px"><h1>Tienda UltraOfertas</h1>';
    if (isset($_GET['ok'])) { echo '<div class="notice notice-success"><p>Guardado.</p></div>'; }
    $v30 = uot_ventas(30); $v1 = uot_ventas(1);
    echo '<h2>Ventas</h2><table class="widefat" style="max-width:700px"><thead><tr><th></th><th>Pedidos</th><th>Ventas</th><th>Margen estimado</th></tr></thead><tbody>';
    foreach (array('Hoy' => $v1, '30 días' => $v30) as $l => $v) { echo '<tr><td>' . $l . '</td><td>' . (int) ($v['pedidos'] ?? 0) . '</td><td>$' . number_format((float) ($v['ventas'] ?? 0), 2) . '</td><td>$' . number_format((float) ($v['margen'] ?? 0), 2) . '</td></tr>'; }
    echo '</tbody></table>';
    echo '<p><b>Compra automática al proveedor:</b> ' . ($c['compra_auto'] ? 'encendida' : 'APAGADA (Sergio no la ha autorizado)') . '</p>';
    echo '<h2>Reglas de precio</h2><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' . wp_nonce_field('uot_g', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uot_guardar">';
    echo '<p>Margen objetivo <input type="number" step="0.5" name="margen" value="' . esc_attr($c['margen']) . '" style="width:70px">% · margen mínimo <input type="number" step="0.5" name="margen_min" value="' . esc_attr($c['margen_min']) . '" style="width:70px">% · máximo por encima del mercado <input type="number" step="0.5" name="tolerancia" value="' . esc_attr($c['tolerancia']) . '" style="width:70px">% ' . get_submit_button('Guardar reglas', 'secondary', 'b', false) . '</p></form>';
    echo '<h2>Proveedores</h2><table class="widefat striped"><thead><tr><th>Proveedor</th><th>Tipo</th><th>Estado</th><th>Nota</th><th>Llaves</th></tr></thead><tbody>';
    foreach ($cs as $id => $p) {
        echo '<tr><td><b>' . esc_html($p['n']) . '</b></td><td>' . esc_html($p['tipo']) . ($p['mx'] ? ' · México' : ' · extranjero') . '</td><td>' . (uot_conectado($id) ? '✅ llaves guardadas' : '⏳ esperando alta') . '</td><td style="font-size:12px">' . esc_html($p['nota']) . '</td><td><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' . wp_nonce_field('uot_g', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uot_guardar"><input type="hidden" name="prov" value="' . esc_attr($id) . '">';
        foreach ($p['campos'] as $f) { echo '<input type="password" autocomplete="new-password" name="k_' . esc_attr($f) . '" placeholder="' . esc_attr($f) . (uot_llaves($id) ? ' (guardado)' : '') . '" style="width:140px;margin:2px"> '; }
        echo get_submit_button('Guardar', 'secondary small', 'b', false) . '</form></td></tr>';
    }
    echo '</tbody></table>';
    $rev = function_exists('wc_get_products') ? wc_get_products(array('limit' => 50, 'status' => 'draft', 'meta_key' => '_uot_clave', 'meta_compare' => 'EXISTS')) : array();
    echo '<h2>Productos en revisión (borrador)</h2>';
    if (!$rev) { echo '<p>Ninguno todavía.</p>'; }
    else { echo '<table class="widefat striped"><tbody>'; foreach ($rev as $p) { echo '<tr><td><a href="' . esc_url(get_edit_post_link($p->get_id())) . '">' . esc_html($p->get_name()) . '</a></td><td>$' . esc_html($p->get_regular_price()) . '</td><td style="font-size:12px">' . esc_html((string) $p->get_meta('_uot_veredicto')) . '</td></tr>'; } echo '</tbody></table>'; }
    echo '</div>';
}

/* Prueba del comparador sin tocar nada: admin-ajax.php?action=uot&op=mercado&t=<titulo>&costo=<n> */
add_action('wp_ajax_uot', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $op = sanitize_key($_GET['op'] ?? '');
    if ($op === 'mercado') { $t = sanitize_text_field(wp_unslash($_GET['t'] ?? '')); wp_send_json(uot_precio((float) ($_GET['costo'] ?? 0), $t)); }
    if ($op === 'estado') { $o = array(); foreach (uot_conectores() as $id => $p) { $o[$id] = uot_conectado($id); } wp_send_json(array('cfg' => uot_cfg(), 'conectores' => $o, 'ventas30' => uot_ventas(30))); }
    wp_send_json(array('ok' => false));
});
