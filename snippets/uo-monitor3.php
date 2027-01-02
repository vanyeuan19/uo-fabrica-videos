/**
 * UO-MONITOR3 v1.0 (27 dic 2026, pedido de Sergio: «que se llene con las tiendas más populares de México, todas con nuestros enlaces de afiliación»)
 * Alimenta /ofertas/ (652) con las rebajas de tiendas populares que ya lee la PC de casa (617/706), Elektra (catálogo público de la tienda) y el historial propio.
 * - Solo tiendas populares con programa que paga. Si el enlace sale por Digidip sin red detrás, la tarjeta no se muestra.
 * - Rebaja: contra nuestro historial si hay 4 lecturas o más; si no, contra el precio anterior que muestra la tienda. Si en 14 días nunca costó más, se descarta.
 * - Todo se calcula en cron (uomon3_ev, cada 30 min) y la página solo lee la opción uomon3_reb.
 * Apagar: uomon3_off=1 (el 652 vuelve a lo de antes). Ops: admin-ajax.php?action=uomon3&op=estado|correr|elektra|listas
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uomon3_tiendas')) {
/* clave => nombre, texto que la reconoce, turnos por vuelta, dominio del logo */
function uomon3_tiendas() { return array(
    'amazon' => array('Amazon', 'amazon', 2, 'amazon.com.mx'), 'mercado-libre' => array('Mercado Libre', 'mercado ?libre', 2, 'mercadolibre.com.mx'), 'walmart' => array('Walmart', 'walmart', 2, 'walmart.com.mx'),
    'aliexpress' => array('AliExpress', 'aliexpress', 1, 'aliexpress.com'), 'sams-club' => array("Sam's Club", 'sam.?s', 1, 'sams.com.mx'), 'bodega-aurrera' => array('Bodega Aurrera', 'bodega', 1, 'bodegaaurrera.com.mx'),
    'elektra' => array('Elektra', 'elektra', 1, 'elektra.mx'), 'coppel' => array('Coppel', 'coppel', 1, 'coppel.com'), 'home-depot' => array('Home Depot', 'home ?depot', 1, 'homedepot.com.mx'), 'shein' => array('SHEIN', 'shein', 1, 'shein.com'),
    'nike' => array('Nike', 'nike', 1, 'nike.com'), 'adidas' => array('adidas', 'adidas', 1, 'adidas.mx'), 'samsung' => array('Samsung', 'samsung', 1, 'samsung.com'), 'puma' => array('Puma', 'puma', 1, 'puma.com'), 'lenovo' => array('Lenovo', 'lenovo', 1, 'lenovo.com'), 'levis' => array("Levi's", 'levi', 1, 'levi.com.mx'),
); }
function uomon3_clave($n) { $n = html_entity_decode((string) $n, ENT_QUOTES, 'UTF-8'); foreach (uomon3_tiendas() as $k => $t) { if (preg_match('/^' . $t[1] . '/iu', trim($n))) { return $k; } } return ''; }
/* enlace con nuestra marca, o '' si no hay programa que pague */
function uomon3_enlace($u) {
    $u = (string) $u; $h = strtolower((string) wp_parse_url($u, PHP_URL_HOST)); if ($h === '') { return ''; }
    if (strpos($h, 'mercadolibre.') !== false) { return preg_match('~/p/MLM(\d+)~i', $u, $m) || preg_match('~MLM-?(\d{6,})~i', $u, $m) ? (function_exists('uoml_enlace_bueno') ? (string) uoml_enlace_bueno($m[1]) : '') : ''; }
    $l = function_exists('uopm_affiliate_link') ? (string) uopm_affiliate_link($u) : ''; $x = strtolower((string) wp_parse_url($l, PHP_URL_HOST)); return $l === '' || ($x === $h && strpos($h, 'amazon.') === false) || strpos($x, 'digidip') !== false ? '' : $l;
}
function uomon3_calcula() {
    global $wpdb; $p = $wpdb->prefix; $t0 = microtime(true); $out = array();
    $no = '/er[oó]tic|sexual|vibrador|cond[oó]n|cuchillo|navaja|pistola|rifle|munici[oó]n|vape|cigarr|tequila|whisky|vodka|cerveza|\bvino\b|mezcal|adelgaz|quema ?grasa|medicament|\d+ ?tabletas|reacondicionad|usado|refacci|repuesto|pantalla (soft|incell|oled) |touch para iphone|display .{0,20}iphone/iu';
    $rows = (array) $wpdb->get_results("SELECT asin,title,marketplace m,store,last_price pr,api_list_price li,thumbnail_url i,source_url u,post_id,last_checked_at c FROM {$p}uopm_tracked_asins
        WHERE active=1 AND last_in_stock=1 AND last_price>=90 AND thumbnail_url<>'' AND title<>'' AND (last_currency='MXN' OR last_currency='' OR last_currency IS NULL) AND last_checked_at>=DATE_SUB('" . current_time('mysql') . "', INTERVAL 48 HOUR)", ARRAY_A);
    $h = array(); foreach ((array) $wpdb->get_results("SELECT asin,AVG(price) a,MAX(price) x,COUNT(*) n,DATEDIFF(MAX(checked_at),MIN(checked_at)) d FROM {$p}uopm_price_log WHERE price>0 AND checked_at>=DATE_SUB(NOW(), INTERVAL 60 DAY) AND checked_at<DATE_SUB('" . current_time('mysql') . "', INTERVAL 20 HOUR) GROUP BY asin HAVING COUNT(*)>=4", ARRAY_A) as $x) { $h[$x['asin']] = $x; }
    foreach ($rows as $r) {
        $casa = $r['m'] === 'casa'; $k = uomon3_clave($casa ? $r['store'] : (strpos($r['asin'], 'ali_') === 0 ? 'AliExpress' : 'Amazon')); if ($k === '') { continue; }
        $t = trim($r['title']); if (mb_strlen($t) < 14 || preg_match($no, $t)) { continue; } $pr = (float) $r['pr']; $li = $casa || $k === 'amazon' ? (float) $r['li'] : 0; $x = $k === 'amazon' ? null : ($h[$r['asin']] ?? null); /* Amazon: su precio de lista oficial (API), no nuestro historial */ $a = 0; $hi = 0;
        if ($x && $x['n'] >= 4 && (float) $x['a'] >= 1.1 * $pr && (float) $x['a'] <= 1.8 * $pr) { $a = (float) $x['a']; $hi = 1; }
        elseif ($li >= 1.12 * $pr && $li <= ($k === 'mercado-libre' ? 2 : 2.4) * $pr && !($x && $x['n'] >= 5 && $x['d'] >= 14 && (float) $x['x'] <= 1.05 * $pr)) { $a = $li; }
        if (!$a) { continue; } $d = (int) round(100 - $pr * 100 / $a); if ($d < 10) { continue; }
        $out[$k][] = array('t' => $t, 'p' => $pr, 'a' => round($a), 'd' => $d, 'h' => $hi, 'n' => $x ? (int) $x['n'] : 0, 'i' => $r['i'], 'u' => $r['u'], 'k' => $r['asin'], 'o' => (int) $r['post_id'], 'c' => strtotime($r['c']), 'ck' => $casa ? $r['asin'] : '', 'z' => min($d, 45) + 7 * log10($pr) + 12 * $hi);
    }
    $fin = array(); $n = array();
    foreach (uomon3_tiendas() as $k => $T) { $l = $out[$k] ?? array(); usort($l, function ($x, $y) { return $y['z'] <=> $x['z']; }); $ya = array(); $pal = array(); $s = array();
        foreach ($l as $x) { $q = mb_strtolower(mb_substr($x['t'], 0, 26)); $w = mb_strtolower(strtok($x['t'], ' ')); if (isset($ya[$q]) || ($pal[$w] ?? 0) >= 14) { continue; } $ya[$q] = 1; $pal[$w] = ($pal[$w] ?? 0) + 1;
            $pub = $x['o'] && get_post_status($x['o']) === 'publish'; if ($pub) { $x['l'] = get_permalink($x['o']); $x['e'] = 0; } elseif ($k === 'amazon' || $k === 'aliexpress') { $x['l'] = home_url('/ofertas/?producto=' . rawurlencode($x['k'])); $x['e'] = 0; } else { $x['l'] = uomon3_enlace($x['u']); $x['e'] = 1; if ($x['l'] === '') { continue; } }
            unset($x['u'], $x['z'], $x['k'], $x['o']); $s[] = $x; if (count($s) >= 120) { break; } }
        if ($s) { $fin[$k] = $s; $n[$k] = count($l); } }
    update_option('uomon3_reb', array('t' => time(), 'l' => $fin), false); $e = array('hora' => current_time('mysql'), 'candidatas' => $n, 'mostrables' => array_map('count', $fin), 's' => round(microtime(true) - $t0, 1), 'mb' => round(memory_get_peak_usage() / 1e6)); update_option('uomon3_est', $e, false);
    foreach (array_merge(array(''), array_keys(uomon3_tiendas())) as $k) { foreach (array('desc', 'nuevas', 'populares') as $o) { delete_transient('uomon3_c_' . $k . $o); } } return $e;
}
/* tarjeta para el 652 */
function uomon3_tarjeta($k, $x) { $n = uomon3_tiendas()[$k][0]; return array('t' => wp_trim_words($x['t'], 18, '…'), 'u' => $x['l'], 'i' => $x['i'], 'p' => $x['p'], 'a' => $x['a'], 'd' => $x['d'], 's' => $n, 'l' => '', 'x' => '', 'v' => 0, 'f' => $x['c'],
    'n' => $x['h'] ? 'Bajó: suele costar ' . uomon2_money($x['a']) : 'Antes, según la tienda', 'ext' => $x['e'], 'ck' => (string) ($x['ck'] ?? ''), 'b' => $x['e'] ? 'Ver en ' . $n : 'Ver oferta', 'sk' => $k); }
function uomon3_lista($tienda = '', $orden = 'desc') {
    $orden = in_array($orden, array('nuevas', 'populares'), true) ? $orden : 'desc'; $ck = 'uomon3_c_' . $tienda . $orden; $c = get_transient($ck); if (is_array($c)) { return $c; }
    $R = (array) (get_option('uomon3_reb')['l'] ?? array()); $g = array(); $T = uomon3_tiendas();
    $q = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $tienda ? 60 : 150, 'fields' => 'ids', 'no_found_rows' => true, 'date_query' => array(array('after' => $tienda ? '10 days ago' : '4 days ago')), 'meta_query' => array(array('key' => 'rehub_offer_product_price', 'compare' => 'EXISTS')));
    if ($tienda !== '') { $s = array(); foreach ((array) get_terms(array('taxonomy' => 'dealstore', 'hide_empty' => true)) as $z) { if (is_object($z) && uomon3_clave($z->name) === $tienda) { $s[] = $z->term_id; } } $q['tax_query'] = array(array('taxonomy' => 'dealstore', 'field' => 'term_id', 'terms' => $s ?: array(0))); }
    foreach (get_posts($q) as $id) { if (get_post_meta($id, 're_post_expired', true) == 1) { continue; } $x = uomon2_post_card($id); if (!$x || $x['d'] < 12 || $x['d'] > 75) { continue; } $k = $tienda ?: uomon3_clave($x['s']); if ($k === '') { continue; } $x['sk'] = $k; $x['s'] = $T[$k][0]; $g[$k][] = $x; }
    foreach ($R as $k => $l) { if ($tienda !== '' && $k !== $tienda) { continue; } foreach ($l as $x) { if ($k === 'mercado-libre' && !empty($x['e']) && function_exists('uoep_ml')) { $of = uoep_ml($x['l']); if ($of !== '') { $x['l'] = $of; } elseif (uoep_solo()) { continue; } } /* 29 dic: enlace oficial meli.la */ $g[$k][] = uomon3_tarjeta($k, $x); } }
    foreach ($g as $k => $l) { $ya = array(); $l = array_values(array_filter($l, function ($x) use (&$ya) { if (isset($ya[$x['u']])) { return false; } return $ya[$x['u']] = true; }));
        usort($l, function ($x, $y) use ($orden) { if ($orden === 'nuevas') { return $y['f'] <=> $x['f']; } if ($orden === 'populares') { return $y['v'] <=> $x['v'] ?: $y['d'] <=> $x['d']; } return min(45, $y['d']) + 7 * log10(max(10, $y['p'])) + min(6, $y['v'] / 20) <=> min(45, $x['d']) + 7 * log10(max(10, $x['p'])) + min(6, $x['v'] / 20); }); $g[$k] = $l; }
    $o = array(); if ($tienda !== '') { $o = array_slice($g[$tienda] ?? array(), 0, 160); } else { while (count($o) < 240) { $m = 0; foreach ($T as $k => $t) { for ($i = 0; $i < $t[2]; $i++) { if (!empty($g[$k])) { $o[] = array_shift($g[$k]); $m = 1; } } } if (!$m) { break; } } }
    set_transient($ck, $o, 45 * MINUTE_IN_SECONDS); return $o;
}
function uomon3_menu() { $c = get_transient('uomon3_menu'); if (is_array($c)) { return $c; } $o = array();
    foreach (uomon3_tiendas() as $k => $t) { $n = count(uomon3_lista($k)); if ($n) { $o[] = array('slug' => $k, 'n' => $t[0], 'c' => $n, 'i' => 'https://www.google.com/s2/favicons?domain=' . $t[3] . '&sz=64'); } } set_transient('uomon3_menu', $o, 50 * MINUTE_IN_SECONDS); return $o; }
/* 28 dic: el buscador también encuentra lo que vigila el monitor (Mercado Libre y las demás tiendas), no solo lo publicado. */
function uomon3_busca($pal, $max = 48) {
    global $wpdb; $w = array(); foreach ($pal as $x) { $w[] = is_array($x) ? (string) $x['sql'] : $wpdb->prepare('title LIKE %s', '%' . $wpdb->esc_like($x) . '%'); } /* array('sql'): condición ya preparada por UO-BUSCA-LISTO */ if (!$w) { return array(); } $o = array(); $ya = array(); $ah = strtotime(current_time('mysql'));
    foreach ((array) $wpdb->get_results("SELECT asin,title,store,last_price p,api_list_price li,thumbnail_url i,source_url u,last_checked_at c FROM {$wpdb->prefix}uopm_tracked_asins WHERE marketplace='casa' AND active=1 AND last_in_stock=1 AND last_price>=50 AND thumbnail_url<>'' AND last_checked_at>=DATE_SUB('" . current_time('mysql') . "', INTERVAL 72 HOUR) AND " . implode(' AND ', $w) . " ORDER BY last_checked_at DESC LIMIT 600") as $r) {
        $k = uomon3_clave($r->store); $q = $k . mb_strtolower(mb_substr($r->title, 0, 30)); if ($k === '' || isset($ya[$q]) || count($o[$k] ?? array()) >= 16 || preg_match('/er[oó]tic|sexual|vibrador|cond[oó]n|cuchillo|navaja|pistola|rifle|munici[oó]n|vape|cigarr|tequila|whisky|vodka|cerveza|mezcal|adelgaz|medicament/iu', $r->title)) { continue; }
        $l = uomon3_enlace($r->u); if ($l === '') { continue; } $ya[$q] = 1; $p = (float) $r->p; $a = (float) $r->li; $a = $a >= 1.1 * $p && $a <= 2 * $p ? $a : 0; $hh = max(1, (int) round(($ah - strtotime($r->c)) / 3600)); $n = uomon3_tiendas()[$k][0];
        $o[$k][] = array('t' => wp_trim_words($r->title, 18, '…'), 'u' => $l, 'i' => $r->i, 'p' => $p, 'a' => $a, 'd' => $a ? (int) round(100 - $p * 100 / $a) : 0, 's' => $n, 'l' => '', 'x' => '', 'v' => 0, 'f' => 0, 'n' => 'Precio revisado hace ' . ($hh < 24 ? $hh . ' h' : (int) round($hh / 24) . ' d'), 'ext' => 1, 'ck' => $r->asin, 'b' => 'Ver en ' . $n); }
    $f = array(); while ($o && count($f) < $max) { foreach (array_keys(uomon3_tiendas()) as $k) { if (!empty($o[$k])) { $f[] = array_shift($o[$k]); } else { unset($o[$k]); } } } return array_slice($f, 0, $max); } /* por turnos: ninguna tienda tapa a las demás */
function uomon3_on() { return !get_option('uomon3_off') && !empty(get_option('uomon3_reb')['l']); }

/* ---------- precio anterior que muestra la tienda ---------- */
function uomon3_antes($u, $p, $a) { if (!function_exists('uohist_clave')) { return; } list($k) = uohist_clave($u); if ($k === '') { return; } $p = (float) $p; $a = (float) $a; global $wpdb;
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}uopm_tracked_asins SET api_list_price=%f WHERE asin=%s AND marketplace='casa' AND ABS(last_price-%f)<=0.03*%f", $p > 0 && $a >= 1.05 * $p && $a <= 3 * $p ? $a : 0, $k, $p, $p)); }
add_action('wp_ajax_uofc_recolecta', function () { /* después del 706 (1) y antes del 617 (10) */
    if (get_option('uomon3_off') || !current_user_can('manage_options')) { return; } $in = json_decode((string) file_get_contents('php://input'), true); if (!is_array($in) || !wp_verify_nonce($in['n'] ?? '', 'uofc') || empty($in['items'])) { return; }
    foreach (array_slice((array) $in['items'], 0, 80) as $x) { if (is_array($x) && !empty($x['u'])) { uomon3_antes($x['u'], $x['p'] ?? 0, $x['a'] ?? 0); } }
}, 2);
function uomon3_relleno($n = 1500) { global $wpdb; $d = (int) get_option('uomon3_rell', 0); if (!$d) { $d = (int) $wpdb->get_var("SELECT MIN(id) FROM {$wpdb->prefix}uopm_ext_deals WHERE source='casa' AND created_at>DATE_SUB(NOW(), INTERVAL 4 DAY)") - 1; }
    $r = (array) $wpdb->get_results($wpdb->prepare("SELECT id,url,price,orig_price FROM {$wpdb->prefix}uopm_ext_deals WHERE id>%d AND source='casa' AND orig_price>price ORDER BY id LIMIT %d", $d, $n)); foreach ($r as $x) { uomon3_antes($x->url, $x->price, $x->orig_price); $d = (int) $x->id; } update_option('uomon3_rell', $d, false); return count($r); }

/* ---------- Elektra: catálogo público de su tienda ---------- */
function uomon3_elektra($n = 3) {
    if (get_option('uomon3_elektra_off') || !function_exists('uohist_guarda')) { return 0; }
    $b = array('pantalla', 'celular', 'laptop', 'refrigerador', 'lavadora', 'estufa', 'microondas', 'freidora de aire', 'motocicleta', 'bicicleta', 'colchon', 'sala', 'comedor', 'bocina', 'audifonos', 'consola', 'tablet', 'aspiradora', 'licuadora', 'cafetera', 'ventilador', 'minisplit', 'smartwatch', 'herramientas', 'juguetes', 'impresora'); $i = (int) get_option('uomon3_el_i', 0); $g = 0;
    for ($k = 0; $k < $n; $k++) { $q = $b[$i % count($b)]; $i++; $r = wp_remote_get('https://www.elektra.mx/api/catalog_system/pub/products/search/' . rawurlencode($q) . '?_from=0&_to=39&O=OrderByTopSaleDESC', array('timeout' => 20, 'user-agent' => 'Mozilla/5.0 (compatible; UltraOfertas/1.0; +https://ultraofertas.mx)')); $c = wp_remote_retrieve_response_code($r); $d = json_decode((string) wp_remote_retrieve_body($r), true);
        if (!in_array($c, array(200, 206), true) || !is_array($d)) { update_option('uomon3_el_err', current_time('mysql') . ' ' . $c . ' ' . $q, false); break; }
        foreach ($d as $x) { $it = $x['items'][0] ?? array(); $o = null; foreach ((array) ($it['sellers'] ?? array()) as $s) { if (($s['commertialOffer']['AvailableQuantity'] ?? 0) > 0) { $o = $s['commertialOffer']; break; } } if (!$o || empty($x['link'])) { continue; }
            $p = (float) $o['Price']; if ($p < 90) { continue; } if (uohist_guarda($x['link'], $p, $x['productName'] ?? '', $it['images'][0]['imageUrl'] ?? '') !== false) { uomon3_antes($x['link'], $p, (float) ($o['ListPrice'] ?? 0)); $g++; } }
        if ($k + 1 < $n) { sleep(2); } }
    update_option('uomon3_el_i', $i % count($b), false); return $g;
}
/* ---------- listas que abre la PC de casa: populares y con programa. Mercado Libre: las mismas que ya había, ninguna nueva. ---------- */
function uomon3_listas() {
    $l = array(); foreach (array('', '?category=MLM1000', '?category=MLM1648', '?category=MLM1051', '?category=MLM1574', '?category=MLM1276', '?category=MLM1132', '?category=MLM1430', '?category=MLM1246', '?category=MLM5726', '?category=MLM1747', '?category=MLM1144', '?category=MLM1039', '?category=MLM1071', '?category=MLM1384', '?category=MLM1499', '?category=MLM1500', '?category=MLM1000&page=2', '?category=MLM1648&page=2', '?category=MLM1051&page=2', '?category=MLM1574&page=2', '?category=MLM5726&page=2') as $c) { $l[] = array('https://www.mercadolibre.com.mx/ofertas' . $c, 'ml'); }
    foreach (array('pantalla', 'laptop', 'celular', 'audifonos', 'refrigerador', 'lavadora', 'microondas', 'freidora+de+aire', 'cafetera', 'aspiradora', 'colchon', 'juguetes', 'lego', 'bicicleta', 'tenis', 'consola', 'tablet', 'smartwatch', 'bocina', 'herramientas') as $x) { $l[] = array('https://www.walmart.com.mx/search?q=' . $x, 'soicos'); }
    $l[] = array('https://www.walmart.com.mx/browse/especiales/outlet/destacados-outlet/360013_280012_280013', 'soicos');
    foreach (array('pantalla', 'celular', 'audifonos', 'freidora+de+aire', 'licuadora', 'juguetes', 'colchon', 'bocina', 'microondas', 'tablet', 'ofertas') as $x) { $l[] = array('https://www.bodegaaurrera.com.mx/search?q=' . $x, 'soicos'); }
    foreach (array('pantalla', 'laptop', 'celular', 'refrigerador', 'lavadora', 'colchon', 'juguetes', 'audifonos', 'cafetera', 'llantas') as $x) { $l[] = array('https://www.sams.com.mx/search?q=' . $x, 'soicos'); }
    foreach (array('pantallas', 'celulares', 'laptops', 'refrigeradores', 'lavadoras', 'estufas', 'colchones', 'bicicletas', 'motocicletas', 'tenis', 'audifonos', 'salas', 'juguetes', 'perfumes') as $x) { $l[] = array('https://www.coppel.com/sd/' . $x . '?searchTerm=' . $x, 'soicos'); }
    foreach (array('taladro', 'herramienta', 'minisplit', 'ventilador', 'refrigerador', 'lavadora', 'estufa', 'calentador', 'hidrolavadora', 'escalera', 'lampara', 'silla', 'asador', 'pintura') as $x) { $l[] = array('https://www.homedepot.com.mx/s/' . $x, 'soicos'); }
    foreach (array('https://www.nike.com/mx/w/hombre-ofertas-3yaepznik1', 'https://www.nike.com/mx/w/mujer-ofertas-3yaepz5e1x6', 'https://www.nike.com/mx/w/ninos-ofertas-3yaepzv4dh', 'https://www.adidas.mx/outlet', 'https://www.samsung.com/mx/offer/', 'https://mx.puma.com/mx/es/sale') as $x) { $l[] = array($x, 'awin'); }
    foreach (array('https://www.lenovo.com/mx/es/d/deals/', 'https://www.levi.com.mx/sale') as $x) { $l[] = array($x, 'admitad'); }
    $l[] = array('https://www.telcel.com/tienda/categoria/telefonos-y-smartphones', 'ninguno'); return $l; /* Telcel: pedido de Sergio del 11 dic para publicaciones; no sale en el monitor */
}
add_filter('cron_schedules', function ($s) { $s['uomon3_30'] = array('interval' => 1800, 'display' => 'Cada 30 minutos (monitor)'); return $s; });
add_action('init', function () { if (!wp_next_scheduled('uomon3_ev')) { wp_schedule_event(time() + 420, 'uomon3_30', 'uomon3_ev'); } }, 20);
add_action('uomon3_ev', function () { if (get_option('uomon3_off') || get_option('uo_pausa_trabajos')) { return; } if (get_transient('uomon3_lock')) { return; } set_transient('uomon3_lock', 1, 600); uomon3_relleno(800); if ((int) gmdate('i') < 30 || get_option('uomon3_el_i') === false) { uomon3_elektra(3); } uomon3_calcula(); delete_transient('uomon3_menu'); uomon3_menu(); uomon3_lista(); delete_transient('uomon3_lock'); });
add_action('wp_ajax_uomon3', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $op = sanitize_key($_GET['op'] ?? 'estado');
    if ($op === 'correr') { delete_transient('uomon3_menu'); wp_send_json(uomon3_calcula()); } if ($op === 'elektra') { wp_send_json(array('guardados' => uomon3_elektra(2))); } if ($op === 'listas') { update_option('uofc_listas', uomon3_listas(), false); wp_send_json(array('listas' => count(uomon3_listas()))); }
    wp_send_json(array('ok' => true, 'est' => get_option('uomon3_est'), 'elektra_err' => get_option('uomon3_el_err'), 'prox' => wp_date('H:i', (int) wp_next_scheduled('uomon3_ev')), 'listas' => is_array(get_option('uofc_listas')) ? count(get_option('uofc_listas')) : 0)); });
}
