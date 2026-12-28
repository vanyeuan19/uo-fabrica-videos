/*
 * UO-FUENTES · Recolector de tiendas afiliadas (Navegador de casa)
 * 9 dic 2026, sesion claude-9dic-tiendas-b. Sergio (voz 14:15): «consigue ofertas de todas las tiendas con las que tenemos
 * programa de afiliacion, para que lo que se manda al canal y a las redes sea muy variado». Prioridad: Amazon, Mercado
 * Libre y AliExpress (sus motores, que no se tocan) y luego Awin, Admitad, Soicos y las demas. «Mercado Libre y Amazon
 * Mexico no los toques».
 * Redes medidas hoy con uopm_affiliate_link: Awin (adidas, Nike, Samsung, LG), Admitad (Lenovo, Levi's, H&M, Whirlpool,
 * SHEIN, Shopee), Soicos (Walmart, Bodega Aurrera, Sam's, Coppel, Elektra, Home Depot), TradeTracker (Cyberpuerta) y
 * Digidip para el resto (72 de 89 tiendas probadas).
 * Como funciona:
 *   - uofc_listas(): paginas de ofertas de cada tienda (opcion uofc_listas, editable). El Chrome de casa abre UNA por vuelta
 *     (como mucho una cada 10 min, cada pagina cada 8 h), baja la pagina para que carguen los productos y lee las tarjetas
 *     (enlace, titulo, precio y precio anterior). Lo hace la extension 1.3 (snippet 585).
 *   - wp_ajax_uofc_recolecta: guarda en uopm_ext_deals (source 'casa') solo las que en la lista ya muestran precio anterior
 *     con 15 a 75 % de descuento. Despues la cola de siempre las abre una por una y el juez del 585 decide (precio anterior
 *     real en la ficha, la tienda paga comision).
 * Estado: admin-ajax.php?action=uofc_recol. Escotilla: uofc_recol_off.
 */
if (!defined('ABSPATH')) { return; }

function uofc_listas() {
    $l = get_option('uofc_listas');
    if (is_array($l) && $l) { return $l; }
    return array(
        // 14 dic (Sergio): «revisa todo el catalogo y varias categorias». Mercado Libre: pagina de ofertas por categoria (y pagina 2 de las grandes).
        array('https://www.mercadolibre.com.mx/ofertas', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1000', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1648', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1051', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1574', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1276', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1132', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1430', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1246', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM5726', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1747', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1144', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1039', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1071', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1384', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1499', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1500', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1000&page=2', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1648&page=2', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1051&page=2', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM1574&page=2', 'ml'),
        array('https://www.mercadolibre.com.mx/ofertas?category=MLM5726&page=2', 'ml'),
        // Walmart, Bodega Aurrera y Sam's: busqueda por categoria (muestran «Antes»; comprobado 14 dic: pantalla 25 de 36 con descuento real).
        array('https://www.walmart.com.mx/search?q=pantalla', 'soicos'),
        array('https://www.walmart.com.mx/search?q=laptop', 'soicos'),
        array('https://www.walmart.com.mx/search?q=celular', 'soicos'),
        array('https://www.walmart.com.mx/search?q=audifonos', 'soicos'),
        array('https://www.walmart.com.mx/search?q=refrigerador', 'soicos'),
        array('https://www.walmart.com.mx/search?q=lavadora', 'soicos'),
        array('https://www.walmart.com.mx/search?q=microondas', 'soicos'),
        array('https://www.walmart.com.mx/search?q=freidora+de+aire', 'soicos'),
        array('https://www.walmart.com.mx/search?q=cafetera', 'soicos'),
        array('https://www.walmart.com.mx/search?q=aspiradora', 'soicos'),
        array('https://www.walmart.com.mx/search?q=colchon', 'soicos'),
        array('https://www.walmart.com.mx/search?q=juguetes', 'soicos'),
        array('https://www.walmart.com.mx/search?q=lego', 'soicos'),
        array('https://www.walmart.com.mx/search?q=bicicleta', 'soicos'),
        array('https://www.walmart.com.mx/search?q=tenis', 'soicos'),
        array('https://www.walmart.com.mx/search?q=consola', 'soicos'),
        array('https://www.walmart.com.mx/search?q=tablet', 'soicos'),
        array('https://www.walmart.com.mx/search?q=smartwatch', 'soicos'),
        array('https://www.walmart.com.mx/search?q=bocina', 'soicos'),
        array('https://www.walmart.com.mx/search?q=herramientas', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=pantalla', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=celular', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=audifonos', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=freidora+de+aire', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=licuadora', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=juguetes', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=colchon', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=bocina', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=microondas', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=tablet', 'soicos'),
        array('https://www.sams.com.mx/search?q=pantalla', 'soicos'),
        array('https://www.sams.com.mx/search?q=laptop', 'soicos'),
        array('https://www.sams.com.mx/search?q=celular', 'soicos'),
        array('https://www.sams.com.mx/search?q=refrigerador', 'soicos'),
        array('https://www.sams.com.mx/search?q=lavadora', 'soicos'),
        array('https://www.sams.com.mx/search?q=colchon', 'soicos'),
        array('https://www.sams.com.mx/search?q=juguetes', 'soicos'),
        array('https://www.sams.com.mx/search?q=audifonos', 'soicos'),
        array('https://www.sams.com.mx/search?q=cafetera', 'soicos'),
        array('https://www.sams.com.mx/search?q=llantas', 'soicos'),
        array('https://www.nike.com/mx/w/hombre-ofertas-3yaepznik1', 'awin'),
        array('https://www.nike.com/mx/w/mujer-ofertas-3yaepz5e1x6', 'awin'),
        array('https://www.nike.com/mx/w/ninos-ofertas-3yaepzv4dh', 'awin'),
        // Awin
        array('https://www.adidas.mx/outlet', 'awin'),
        array('https://www.nike.com/mx/w/ofertas-3yaep', 'awin'),
        array('https://www.samsung.com/mx/offer/', 'awin'),
        array('https://www.lg.com/mx/promociones', 'awin'),
        // Admitad
        array('https://www.lenovo.com/mx/es/d/deals/', 'admitad'),
        array('https://www.levi.com.mx/sale', 'admitad'),
        array('https://www2.hm.com/es_mx/mujer/oferta/ver-todo.html', 'admitad'),
        array('https://www2.hm.com/es_mx/hombre/oferta/ver-todo.html', 'admitad'),
        array('https://www.whirlpool.mx/ofertas', 'admitad'),
        // Soicos
        array('https://www.walmart.com.mx/browse/especiales/outlet/destacados-outlet/360013_280012_280013', 'soicos'),
        array('https://www.walmart.com.mx/search?q=rebaja', 'soicos'),
        array('https://www.bodegaaurrera.com.mx/search?q=ofertas', 'soicos'),
        array('https://www.sams.com.mx/search?q=ofertas', 'soicos'),
        array('https://www.coppel.com/ofertas', 'soicos'),
        array('https://www.elektra.mx/oferta?_q=oferta&map=ft', 'soicos'),
        array('https://www.homedepot.com.mx/ofertas', 'soicos'),
        // TradeTracker
        array('https://www.cyberpuerta.mx/Promociones/', 'tradetracker'),
        // Digidip (al final)
        array('https://www.liverpool.com.mx/tienda/outlet-tenis-hombre/catst84210793', 'digidip'),
        array('https://www.liverpool.com.mx/tienda/outlet-tenis-mujer/catst84210934', 'digidip'),
        array('https://www.liverpool.com.mx/tienda/outlet-ropa-de-mujer/catst64329666', 'digidip'),
        array('https://www.liverpool.com.mx/tienda/outlet-ropa-de-hombre/catst64329653', 'digidip'),
        array('https://www.steren.com.mx/ofertas', 'digidip'),
        array('https://www.innovasport.com/ofertas', 'digidip'),
        array('https://www.marti.mx/rebajas', 'digidip'),
        // DDTech no tiene pagina de ofertas (404): fuera de la lista (10 dic)
        // 11 dic (Sergio): Puma (2o nivel) y tiendas que llaman la atencion aunque no haya afiliado (4o nivel). URLs por comprobar en el registro.
        array('https://mx.puma.com/mx/es/sale', 'awin'),
        array('https://www.telcel.com/tienda/categoria/telefonos-y-smartphones', 'ninguno'),
        array('https://www.movistar.com.mx/tienda', 'ninguno'),
        array('https://www.att.com.mx/celulares', 'ninguno'),
        array('https://www.macstoreonline.com.mx/paginas/ofertas', 'ninguno'),
        array('https://consumer.huawei.com/mx/offer/', 'ninguno'),
        array('https://www.honor.com/mx/offer/', 'ninguno'),
        array('https://www.maccosmetics.com.mx/ofertas', 'ninguno'),
        array('https://www.sallybeauty.com.mx/ofertas', 'ninguno'),
        // 14 dic (Sergio): perfumes solo de Mercado Libre y Amazon; Arome fuera.
        array('https://www.andrea.com/ofertas', 'ninguno'),
        array('https://pcel.com/ofertas', 'ninguno'),
        array('https://www.radioshack.com.mx/store/radioshack/es/ofertas', 'ninguno'),
    );
}

// Una pagina por vuelta, como mucho cada 10 min; cada pagina cada 8 h. Primero las redes con mas prioridad.
function uofc_lista_toca() {
    if (get_option('uofc_recol_off')) { return null; }
    $ult = (int) get_option('uofc_recol_ult', 0);
    if (time() - $ult < 4 * MINUTE_IN_SECONDS) { return null; } /* 14 dic: antes 10 min; ahora hay ~100 listas */
    $vis = get_option('uofc_recol_vis', array());
    if (!is_array($vis)) { $vis = array(); }
    $orden = array('awin' => 1, 'admitad' => 2, 'soicos' => 3, 'tradetracker' => 4, 'digidip' => 5);
    $mejor = null;
    foreach (uofc_listas() as $l) {
        $u = (string) $l[0]; $k = substr(md5($u), 0, 10);
        if (isset($vis[$k]) && time() - (int) $vis[$k] < 6 * HOUR_IN_SECONDS) { continue; }
        $p = isset($orden[$l[1]]) ? $orden[$l[1]] : 6;
        if (function_exists('uofc_rango')) { $hh = strtolower((string) wp_parse_url($u, PHP_URL_HOST)); $p = uofc_rango(explode('.', preg_replace('~^www\d?\.~', '', $hh))[0], $hh, $l[1] !== 'ninguno')[0]; } /* 14 dic: orden de tiendas de Sergio */
        $p = isset($vis[$k]) ? (int) $vis[$k] - ($l[1] === 'ml' ? 9000 : 0) : 0; /* 28 dic: Mercado Libre recupera su vuelta de cada 6 h (con 101 listas había bajado a 8.4 h); mismas páginas de siempre. */ /* 27 dic: primero la lista que lleva más tiempo sin abrirse; antes las últimas no entraban nunca */
        if ($mejor === null || $p < $mejor[2]) { $mejor = array($u, $k, $p); }
    }
    if (!$mejor) { return null; }
    $vis[$mejor[1]] = time();
    update_option('uofc_recol_vis', $vis, false);
    update_option('uofc_recol_ult', time(), false);
    return array('id' => $mejor[1], 'url' => $mejor[0]);
}

function uofc_recol_anota($t) {
    $l = get_option('uofc_recol_log', array());
    if (!is_array($l)) { $l = array(); }
    array_unshift($l, wp_date('d M H:i') . ' · ' . $t);
    update_option('uofc_recol_log', array_slice($l, 0, 80), false);
}

add_action('wp_ajax_uofc_recolecta', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false)); }
    $in = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($in) || !wp_verify_nonce(isset($in['n']) ? $in['n'] : '', 'uofc')) { wp_send_json(array('ok' => false, 'motivo' => 'nonce')); }
    $lista = '';
    foreach (uofc_listas() as $l) { if (substr(md5($l[0]), 0, 10) === (string) (isset($in['lista']) ? $in['lista'] : '')) { $lista = $l[0]; } }
    if ($lista === '') { wp_send_json(array('ok' => false, 'motivo' => 'lista desconocida')); }
    $base = preg_replace('~^www\d?\.~', '', strtolower((string) wp_parse_url($lista, PHP_URL_HOST)));
    $tienda = explode('.', $base)[0];
    global $wpdb;
    $t = $wpdb->prefix . 'uopm_ext_deals';
    $vistas = 0; $nuevas = 0; $sin = 0;
    foreach (array_slice((array) (isset($in['items']) ? $in['items'] : array()), 0, 80) as $it) {
        $vistas++;
        $u = esc_url_raw((string) (isset($it['u']) ? $it['u'] : ''));
        $h = preg_replace('~^www\d?\.~', '', strtolower((string) wp_parse_url($u, PHP_URL_HOST)));
        if ($u === '' || ($h !== $base && substr($h, -strlen('.' . $base)) !== '.' . $base)) { continue; }
        $p = round((float) (isset($it['p']) ? $it['p'] : 0), 2);
        $a = round((float) (isset($it['a']) ? $it['a'] : 0), 2);
        if ($p <= 0 || $a <= $p) { $sin++; continue; }
        $desc = round(100 * ($a - $p) / $a, 2);
        if ($desc < 15 || $desc > 75) { $sin++; continue; }
        $ext = 'c' . md5($u);
        if ($wpdb->get_var($wpdb->prepare("SELECT id FROM $t WHERE source = 'casa' AND ext_id = %s AND created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)", $ext))) { continue; }
        $wpdb->insert($t, array(
            'source' => 'casa', 'source_ref' => substr($lista, 0, 190), 'ext_id' => substr($ext, 0, 64),
            'title' => mb_substr(sanitize_text_field((string) (isset($it['t']) ? $it['t'] : '')), 0, 250), 'url' => $u, 'final_url' => $u,
            'image' => mb_substr(esc_url_raw((string) (isset($it['img']) ? $it['img'] : '')), 0, 590), 'store' => $tienda,
            'price' => $p, 'orig_price' => $a, 'currency' => 'MXN', 'disc_pct' => $desc, 'status' => 'new',
            'posted_at' => current_time('mysql', true), 'created_at' => current_time('mysql'), 'updated_at' => current_time('mysql'),
        ));
        if ($wpdb->insert_id) { $nuevas++; }
    }
    uofc_recol_anota($tienda . ' · ' . $vistas . ' tarjetas leidas, ' . $nuevas . ' nuevas con descuento' . ($sin ? ', ' . $sin . ' sin precio anterior' : '') . (isset($in['err']) && $in['err'] ? ' · ' . sanitize_text_field((string) $in['err']) : ''));
    wp_send_json(array('ok' => true, 'vistas' => $vistas, 'nuevas' => $nuevas));
});

add_action('wp_ajax_uofc_recol', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false)); }
    if (!empty($_GET['reset'])) { delete_option('uofc_recol_vis'); delete_option('uofc_recol_ult'); } /* 10 dic: vuelve a repartir las listas (p. ej. al estrenar la extension) */
    global $wpdb;
    $f = $wpdb->get_results("SELECT store, status, COUNT(*) n FROM {$wpdb->prefix}uopm_ext_deals WHERE source = 'casa' GROUP BY store, status");
    wp_send_json(array('off' => (bool) get_option('uofc_recol_off'), 'listas' => count(uofc_listas()), 'vis' => get_option('uofc_recol_vis'), 'log' => array_slice((array) get_option('uofc_recol_log', array()), 0, 30), 'filas' => $f));
});
