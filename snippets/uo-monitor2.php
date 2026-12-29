/**
 * UO-MONITOR2 · Nueva interfaz de /ofertas/ (11 dic 2026, sesion claude-11dic-monitor, pendiente #15)
 * Fase 0: solo diagnostico de esquema (admin). La interfaz se activa con la opcion uomon2_on = 1.
 */
if (!defined('ABSPATH')) { return; }
add_action('wp_ajax_uomon2', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    global $wpdb; $p = $wpdb->prefix;
    $op = isset($_GET['op']) ? sanitize_key($_GET['op']) : 'esquema';
    if ($op === 'esquema') {
        $o = array();
        foreach (array('uopm_tracked_asins', 'uopm_price_log', 'uopm_awin_products', 'uopm_price_watch', 'uopm_ext_deals', 'uopm_tracked') as $t) {
            $o[$t] = $wpdb->get_col("SHOW COLUMNS FROM {$p}{$t}");
        }
        $o['fn'] = array();
        foreach (array('uopm_affiliate_link', 'uoamz_normaliza', 'uocod_por_titulo', 'uocod_decodifica', 'uocod_id_de_codigo', 'uocod_codigo', 'uopm_short_url') as $f) { $o['fn'][$f] = function_exists($f); }
        $o['clases'] = array_values(array_filter(get_declared_classes(), function ($c) { return stripos($c, 'UOPM') === 0; }));
        $o['awin_merch'] = $wpdb->get_results("SELECT merchant_name m, COUNT(*) n FROM {$p}uopm_awin_products GROUP BY merchant_name ORDER BY n DESC LIMIT 20", ARRAY_A);
        wp_send_json($o);
    }
    if ($op === 'on' || $op === 'off') { update_option('uomon2_on', $op === 'on' ? 1 : 0, true); wp_send_json(array('ok' => true, 'on' => (int) get_option('uomon2_on'))); }
    if ($op === 'limpiar') { foreach (array('uomon2_errores', 'uomon2_minimos', 'uomon2_viajes', 'uomon2_tiendas', 'uomon2_vig') as $k) { delete_transient($k); } global $wpdb; $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_uomon2\\_dest\\_%' OR option_name LIKE '\\_transient\\_timeout\\_uomon2\\_dest\\_%'"); wp_send_json(array('ok' => true)); }
    if ($op === 'datos') { $t0 = microtime(true); $e = uomon2_historial('errores'); $t1 = microtime(true); $m = uomon2_historial('minimos'); $t2 = microtime(true); $d = uomon2_destacadas(); $t3 = microtime(true); $v = uomon2_viajes();
        wp_send_json(array('sqlerr' => get_option('uomon2_sql_err'), 'errores' => count($e), 'minimos' => count($m), 'destacadas' => count($d), 'viajes' => count($v), 's' => array(round($t1 - $t0, 2), round($t2 - $t1, 2), round($t3 - $t2, 2)), 'ej_err' => array_slice($e, 0, 3), 'ej_min' => array_slice($m, 0, 3))); }
    if ($op === 'hooks') {
        global $wp_filter; $o = array();
        foreach (array('template_redirect', 'wp', 'parse_request', 'init') as $h) {
            if (empty($wp_filter[$h])) { continue; }
            foreach ($wp_filter[$h]->callbacks as $pri => $cbs) { foreach ($cbs as $cb) { $f = $cb['function']; if (is_array($f)) { $n = (is_object($f[0]) ? get_class($f[0]) : $f[0]) . '::' . $f[1]; if (stripos($n, 'UOPM') !== false) { $o[] = $h . ' ' . $pri . ' ' . $n; } } } }
        }
        wp_send_json($o);
    }
    if ($op === 'muestra') {
        $t = sanitize_key($_GET['t'] ?? 'uopm_tracked_asins');
        wp_send_json($wpdb->get_results("SELECT * FROM {$p}{$t} ORDER BY 1 DESC LIMIT 2", ARRAY_A));
    }
    if ($op === 'fn') {
        $f = sanitize_key($_GET['f'] ?? '');
        if (!function_exists($f)) { wp_send_json(array('no' => $f)); }
        $r = new ReflectionFunction($f);
        wp_send_json(array('archivo' => basename((string) $r->getFileName()), 'linea' => $r->getStartLine(), 'params' => array_map(function ($x) { return $x->getName(); }, $r->getParameters())));
    }
    if ($op === 'metodos') {
        $c = sanitize_text_field($_GET['c'] ?? '');
        if (!class_exists($c)) { wp_send_json(array('no' => $c)); }
        $r = new ReflectionClass($c);
        wp_send_json(array('archivo' => basename((string) $r->getFileName()), 'metodos' => array_map(function ($m) { return $m->getName(); }, $r->getMethods())));
    }
    if ($op === 'leer') {
        /* lee un trozo de un metodo del plugin del monitor (solo lectura) */
        $c = sanitize_text_field($_GET['c'] ?? ''); $m = sanitize_text_field($_GET['m'] ?? '');
        if (!method_exists($c, $m)) { wp_send_json(array('no' => 1)); }
        $r = new ReflectionMethod($c, $m);
        $l = file((string) $r->getFileName());
        $ini = $r->getStartLine() - 1; $fin = $r->getEndLine();
        $desde = max($ini, $ini + (int) ($_GET['desde'] ?? 0)); $n = min(200, (int) ($_GET['n'] ?? 120));
        wp_send_json(array('ini' => $ini + 1, 'fin' => $fin, 'b64' => base64_encode(implode('', array_slice($l, $desde, min($n, $fin - $desde))))));
    }
    wp_send_json(array('ok' => false));
});

/* =====================================================================================
 * Fase 1: interfaz nueva de /ofertas/ (solo el listado; ?producto= y ?asin= siguen en el plugin)
 * Escotillas: opcion uomon2_on (1 = nueva interfaz), ?clasico=1 en la URL para ver la vieja.
 * ===================================================================================== */

function uomon2_es_ofertas() {
    $p = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
    return rtrim($p, '/') === '/ofertas';
}
function uomon2_num($v) { return (float) preg_replace('/[^0-9.]/', '', str_replace(',', '', (string) $v)); }
function uomon2_money($v) { $v = (float) $v; return '$' . number_format($v, $v >= 1000 || floor($v) == $v ? 0 : 2); }

/* Tarjeta normalizada: t titulo, u enlace, i imagen, p precio, a antes, d %, s tienda, l logo, x etiqueta, n nota */
function uomon2_post_card($pid) {
    $img = get_the_post_thumbnail_url($pid, 'medium');
    if (!$img) { return null; }
    $p = uomon2_num(get_post_meta($pid, 'rehub_offer_product_price', true));
    $a = uomon2_num(get_post_meta($pid, 'rehub_offer_product_price_old', true));
    if ($p <= 0) { return null; }
    $d = ($a > $p) ? (int) round(100 - $p * 100 / $a) : 0;
    $lg = function_exists('uofi_logo_de') ? uofi_logo_de($pid) : null;
    return array('pid' => (int) $pid, 't' => get_the_title($pid), 'u' => get_permalink($pid), 'i' => $img, 'p' => $p, 'a' => $a > $p ? $a : 0, 'd' => $d,
        's' => $lg ? $lg['n'] : '', 'l' => $lg ? $lg['i'] : '', 'x' => '', 'v' => (int) get_post_meta($pid, 'rehub_views', true),
        'f' => get_post_time('U', true, $pid), 'n' => trim((string) get_post_meta($pid, '_notice_custom', true)));
}

function uomon2_destacadas($tienda = '', $orden = 'desc') {
    if (function_exists('uomon3_on') && uomon3_on() && ($tienda === '' || isset(uomon3_tiendas()[$tienda]))) { return uomon3_lista($tienda, $orden); } /* 27 dic: tiendas populares (uomon3) */
    $ck = 'uomon2_dest_' . md5($tienda . '|' . $orden);
    $c = get_transient($ck);
    if (is_array($c)) { return $c; }
    $q = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 160, 'fields' => 'ids', 'no_found_rows' => true,
        'date_query' => array(array('after' => $tienda ? '30 days ago' : '5 days ago')),
        'meta_query' => array(array('key' => 'rehub_offer_product_price', 'compare' => 'EXISTS')));
    if ($tienda !== '') { $q['tax_query'] = array(array('taxonomy' => 'dealstore', 'field' => 'slug', 'terms' => $tienda)); }
    $out = array();
    foreach (get_posts($q) as $pid) { $k = uomon2_post_card($pid); if ($k && (!$tienda ? $k['d'] >= 15 : true)) { $out[] = $k; } }
    usort($out, function ($x, $y) use ($orden) {
        if ($orden === 'nuevas') { return $y['f'] - $x['f']; }
        if ($orden === 'populares') { return $y['v'] - $x['v']; }
        return $y['d'] - $x['d'];
    });
    $out = array_slice($out, 0, 60);
    set_transient($ck, $out, 10 * MINUTE_IN_SECONDS);
    return $out;
}

/* Errores y minimos: contra el historial propio (uopm_price_log), nunca contra el descuento que declara la tienda. */
function uomon2_historial($tipo) {
    $ck = 'uomon2_' . $tipo;
    $c = get_transient($ck);
    if (is_array($c)) { return $c; }
    global $wpdb; $p = $wpdb->prefix;
    $cond = $tipo === 'errores' ? 't.last_price <= 0.6 * s.avgp' : 't.last_price < s.minp AND t.last_price <= 0.92 * s.avgp';
    $rows = $wpdb->get_results("SELECT t.asin, t.title, t.thumbnail_url, t.last_price, t.store, t.source_url, t.post_id, s.avgp, s.minp, s.n, s.d0
        FROM {$p}uopm_tracked_asins t
        JOIN (SELECT asin, AVG(price) avgp, MIN(price) minp, COUNT(*) n, MIN(checked_at) d0 FROM {$p}uopm_price_log
              WHERE price > 0 AND checked_at >= DATE_SUB(NOW(), INTERVAL 90 DAY) AND checked_at < DATE_SUB(NOW(), INTERVAL 1 DAY)
              GROUP BY asin HAVING COUNT(*) >= 5) s ON s.asin = t.asin
        WHERE t.active = 1 AND t.last_in_stock = 1 AND t.last_price > 0 AND t.last_checked_at >= DATE_SUB(NOW(), INTERVAL 2 DAY) AND $cond
        ORDER BY t.last_price / s.avgp ASC LIMIT 300", ARRAY_A);
    if ($wpdb->last_error) { update_option('uomon2_sql_err', $wpdb->last_error, false); }
    $out = array();
    foreach ((array) $rows as $r) {
        $img = (string) $r['thumbnail_url'];
        if ($img === '' || $r['title'] === '' || count($out) >= 120) { continue; }
        if (function_exists('uomon3_clave') && strpos($r['asin'], 'ali_') !== 0 && !preg_match('~^[A-Z0-9]{10}$~', (string) $r['asin']) && uomon3_clave($r['store']) === '') { continue; }
        $ali = strpos($r['asin'], 'ali_') === 0;
        $u = !empty($r['post_id']) && get_post_status((int) $r['post_id']) === 'publish' ? get_permalink((int) $r['post_id']) : home_url('/ofertas/?producto=' . rawurlencode($r['asin']));
        if (!$ali && empty($r['post_id']) && !preg_match('~^[A-Z0-9]{10}$~', (string) $r['asin']) && !empty($r['source_url'])) { $su = (string) $r['source_url']; $af = function_exists('uomon3_enlace') ? uomon3_enlace($su) : (function_exists('uopm_affiliate_link') ? (string) uopm_affiliate_link($su) : $su); if ($af === '') { continue; } $u = $af; } /* 15 dic: ML y demas tiendas van a su ficha con el enlace de afiliado */
        $avg = (float) $r['avgp'];
        $out[] = array('t' => wp_trim_words($r['title'], 18, '…'), 'u' => $u, 'i' => $img, 'p' => (float) $r['last_price'], 'a' => round($avg, 2),
            'd' => (int) round(100 - (float) $r['last_price'] * 100 / max(1, $avg)), 's' => $ali ? 'AliExpress' : ((string) $r['store'] !== '' && stripos((string) $r['store'], 'amazon') === false ? (string) $r['store'] : 'Amazon'), 'l' => '', /* 15 dic: tiendas de la PC de casa (uohist, 706) */
            'x' => $tipo === 'errores' ? 'Error de precio' : (strtotime((string) $r['d0']) < time() - 85 * DAY_IN_SECONDS ? 'Mínimo 90 d' : 'Más bajo'), 'ck' => !$ali && !preg_match('~^[A-Z0-9]{10}$~', (string) $r['asin']) ? $r['asin'] : '', 'n' => 'Habitual ' . uomon2_money($avg) . ' desde ' . strtolower(date_i18n('j M', strtotime((string) $r['d0']))), 'v' => 0, 'f' => 0);
    }
    set_transient($ck, $out, 20 * MINUTE_IN_SECONDS);
    return $out;
}

function uomon2_viajes() {
    $c = get_transient('uomon2_viajes');
    if (is_array($c)) { return $c; }
    global $wpdb;
    $rows = $wpdb->get_results("SELECT titulo, imagen, enlace, precio, precio_ref, moneda FROM {$wpdb->prefix}uopm_awin_products
        WHERE tienda LIKE 'Viator%' AND imagen <> '' AND precio > 0
          AND titulo REGEXP 'Canc[uú]n|CDMX|Ciudad de M[eé]xico|Tulum|Playa del Carmen|Cozumel|Oaxaca|Guadalajara|Los Cabos|Vallarta|Chich[eé]n|M[eé]rida|Bacalar|Holbox|Isla Mujeres|Teotihuac[aá]n|Monterrey|Puebla|San Miguel|Xcaret|Xel|Riviera Maya|Guanajuato|Chiapas|Mazatl[aá]n|Acapulco|Huatulco|Quer[eé]taro|Tequila|Cenote'
        ORDER BY (precio_ref > precio) DESC, visto_en DESC LIMIT 48", ARRAY_A);
    $out = array();
    foreach ((array) $rows as $r) {
        $p = (float) $r['precio']; $a = (float) $r['precio_ref'];
        $mx = strtoupper((string) $r['moneda']) === 'MXN' || $r['moneda'] === '';
        $out[] = array('t' => wp_trim_words($r['titulo'], 16, '…'), 'u' => $r['enlace'], 'i' => $r['imagen'], 'p' => $mx ? $p : 0, 'a' => $mx && $a > $p ? $a : 0,
            'd' => $mx && $a > $p ? (int) round(100 - $p * 100 / $a) : 0, 's' => 'Viator', 'l' => '', 'x' => 'Tour', 'n' => '', 'v' => 0, 'f' => 0, 'ext' => 1);
    }
    set_transient('uomon2_viajes', $out, HOUR_IN_SECONDS);
    return $out;
}

function uomon2_tiendas() {
    if (function_exists('uomon3_on') && uomon3_on()) { return uomon3_menu(); }
    $c = get_transient('uomon2_tiendas');
    if (is_array($c)) { return $c; }
    global $wpdb; $p = $wpdb->prefix;
    $rows = $wpdb->get_results("SELECT t.slug, t.name, COUNT(DISTINCT po.ID) n, tt.term_id FROM {$p}posts po
        JOIN {$p}term_relationships r ON r.object_id = po.ID JOIN {$p}term_taxonomy tt ON tt.term_taxonomy_id = r.term_taxonomy_id AND tt.taxonomy = 'dealstore'
        JOIN {$p}terms t ON t.term_id = tt.term_id
        WHERE po.post_type = 'post' AND po.post_status = 'publish' AND po.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY t.term_id ORDER BY n DESC LIMIT 24", ARRAY_A);
    $out = array();
    foreach ((array) $rows as $r) {
        $img = get_term_meta((int) $r['term_id'], 'brandimage', true);
        $out[] = array('slug' => $r['slug'], 'n' => $r['name'], 'c' => (int) $r['n'], 'i' => is_numeric($img) ? (string) wp_get_attachment_image_url((int) $img, 'medium') : (string) $img);
    }
    set_transient('uomon2_tiendas', $out, HOUR_IN_SECONDS);
    return $out;
}

/* Buscador unico: codigo ULTRA-, enlace de nuestro sitio, enlace de tienda o ASIN, o texto libre (como el bot de Telegram). */
function uomon2_buscar($q) {
    $q = trim($q);
    if (preg_match('/\bULTRA-?([0-9A-Za-z]{4,6})\b/i', $q, $m)) { wp_safe_redirect(home_url('/ULTRA-' . strtoupper($m[1]))); exit; }
    if (preg_match('~^https?://~i', $q)) {
        $h = strtolower((string) parse_url($q, PHP_URL_HOST));
        if (strpos($h, 'ultraofertas.mx') !== false) { wp_safe_redirect(esc_url_raw($q)); exit; }
        if (function_exists('uomon4_clave') && uomon4_on()) { $c4 = uomon4_clave($q); if (is_array($c4) && (uomon4_fila($c4[0]) || !in_array($c4[2], array('Amazon', 'Mercado Libre'), true))) { wp_safe_redirect(home_url('/ofertas/?ver=alertas&pr=' . rawurlencode(uomon4_fila($c4[0]) ? $c4[0] : preg_replace('~^https?://~i', '', $c4[1])))); exit; } } /* 27 dic: ficha con alerta */
        wp_safe_redirect(home_url('/ofertas/?asin=' . rawurlencode($q))); exit;
    }
    if (preg_match('/^B0[A-Z0-9]{8}$/i', $q)) { wp_safe_redirect(home_url('/ofertas/?asin=' . rawurlencode(strtoupper($q)))); exit; }
    $pal = array_filter(preg_split('/\s+/', mb_strtolower(remove_accents($q))), function ($w) { return mb_strlen($w) >= 3; });
    if (!$pal) { return array(); }
    $mon = function_exists('uomon3_busca') && !get_option('uomon3_off') ? uomon3_busca($pal) : array(); /* 28 dic: también lo que vigila el monitor */
    global $wpdb;
    $w = array(); foreach ($pal as $x) { $w[] = $wpdb->prepare('post_title LIKE %s', '%' . $wpdb->esc_like($x) . '%'); }
    $ids = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND post_date >= DATE_SUB(NOW(), INTERVAL 120 DAY) AND (" . implode(' AND ', $w) . ") ORDER BY post_date DESC LIMIT 80");
    if (!$ids && !$mon) { $ids = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND post_date >= DATE_SUB(NOW(), INTERVAL 60 DAY) AND (" . implode(' OR ', $w) . ") ORDER BY post_date DESC LIMIT 40"); }
    $out = array();
    foreach ($ids as $pid) { $k = uomon2_post_card((int) $pid); if ($k) { $out[] = $k; } }
    usort($out, function ($x, $y) { return ($y['d'] * 2 + min(50, $y['v'])) - ($x['d'] * 2 + min(50, $x['v'])); });
    /* una publicada y una del monitor, para que ninguna tienda tape a las demás */
    $out = array_slice($out, 0, 48); $r = array(); $n = max(count($out), count($mon)); for ($i = 0; $i < $n; $i++) { if (isset($out[$i])) { $r[] = $out[$i]; } if (isset($mon[$i])) { $r[] = $mon[$i]; } }
    return $r;
}

/* 29 dic (Sergio, 10:02): misma tarjeta en portada y monitor; abajo guardar, avísame y compartir, y «Copiar cupón» solo si la oferta trae cupón */
function uomon2_llaves($items) {
    global $wpdb; $sl = array(); foreach ($items as $i => $k) { $items[$i] += array('pid' => 0, 'kv' => '', 'kg' => '', 'cu' => ''); if (empty($k['pid']) && empty($k['ext']) && preg_match('~^https://ultraofertas\.mx/([a-z0-9\-]{8,200})/$~', (string) $k['u'], $m)) { $sl[$m[1]] = $i; $items[$i]['sl'] = $m[1]; } }
    if ($sl) { $in = implode(',', array_map(function ($x) { return "'" . esc_sql($x) . "'"; }, array_keys($sl))); $ids = array(); foreach ((array) $wpdb->get_results("SELECT ID, post_name FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_name IN ($in)") as $f) { $ids[$f->post_name] = (int) $f->ID; } foreach ($items as $i => $k) { if (isset($k['sl'], $ids[$k['sl']])) { $items[$i]['pid'] = $ids[$k['sl']]; } } }
    $p = array_filter(array_column($items, 'pid')); if ($p) { update_meta_cache('post', array_values(array_unique($p))); }
    foreach ($items as $i => $k) { $c = (string) ($k['ck'] ?? ''); if ($c === '' && preg_match('/[?&]producto=([A-Za-z0-9_\-]{6,40})/', (string) $k['u'], $m)) { $c = $m[1]; }
        if ($k['pid']) { if ($c === '') { $c = (string) get_post_meta($k['pid'], '_uom5_k', true); $c = $c === 'no' ? '' : $c; } $items[$i]['cu'] = function_exists('uodt_cupon') ? uodt_cupon(get_post_meta($k['pid'], 'rehub_offer_product_coupon', true)) : ''; }
        $items[$i]['kv'] = $c; $items[$i]['kg'] = $k['pid'] ? (string) $k['pid'] : $c; }
    return $items;
}
function uomon2_fila_botones($k) {
    static $js = false; $i = function ($d) { return '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24">' . $d . '</svg>'; }; $al = $k['kv'] !== '' && function_exists('uomon4_pantalla') && uomon4_on() ? home_url('/ofertas/?ver=alertas&pr=' . rawurlencode($k['kv'])) : '';
    $h = ($k['cu'] !== '' ? '<button type="button" class="uom2-cu" data-cu="' . esc_attr($k['cu']) . '">Copiar cupón e ir</button>' : '') . '<div class="uom2-ac">' . ($k['kg'] !== '' ? '<button type="button" data-a="g" aria-label="Guardar oferta" aria-pressed="false">' . $i('<path d="M6 3.500h12V21l-6-4.500L6 21z"/>') . '<span>Guardar</span></button>' : '') . ($al !== '' ? '<a rel="nofollow" href="' . esc_url($al) . '" aria-label="Historial de precio y aviso si baja">' . $i('<path d="M6.500 16.500V11a5.500 5.500 0 0 1 11 0v5.500l1.500 1.500H5zM10 20.500h4"/>') . '<span>Avísame</span></a>' : '') . '<button type="button" data-a="c" aria-label="Compartir oferta">' . $i('<path d="M12 15V3M7.500 7L12 3l4.500 4M5 12v8h14v-8"/>') . '<span>Compartir</span></button></div>';
    if (!$js) { $js = true; add_action('wp_footer', 'uomon2_botones_js', 20); } return $h;
}
function uomon2_botones_js() { ?>
<style>.uom2-ac{display:flex;padding:0 6px 6px;margin-top:-4px}.uom2-ac :is(a,button){flex:1;min-width:0;height:48px;margin:0;padding:0;border:0!important;background:none!important;box-shadow:none!important;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;color:#5C6883!important;font:400 11px/1 inherit;font-family:inherit;font-size:11px!important;letter-spacing:0;text-transform:none;text-decoration:none!important;cursor:pointer}@media(max-width:380px){.uom2-ac{padding:0 2px 6px}.uom2-ac :is(a,button){font-size:10.5px!important}}.uom2-ac svg{fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.uom2-ac [aria-pressed=true]{color:#12234A!important}.uom2-ac [aria-pressed=true] svg{fill:#FFC72E}.uom2-ac :focus-visible,.uom2-cu:focus-visible{outline:3px solid #2A56C6;outline-offset:-2px;border-radius:12px}.uom2-cu{display:block;width:calc(100% - 24px);min-height:38px;margin:-4px 12px 8px;padding:0 8px;border:1.5px dashed #B9C4DD!important;border-radius:14px;background:#F4F5F9!important;color:#12234A!important;font-family:inherit;font-size:13.5px;font-weight:600;letter-spacing:0;text-transform:none;box-shadow:none;cursor:pointer}</style>
<script data-no-optimize="1">(function(){var D=document;function L(){try{return JSON.parse(localStorage.getItem("uomv_g"))||{}}catch(e){return{}}}function pinta(){var g=L();D.querySelectorAll(".uom2-card[data-g] [data-a=g]").forEach(function(b){b.setAttribute("aria-pressed",!!g[b.closest(".uom2-card").dataset.g])})}
function carta(c){var N=function(t,k,x){var e=D.createElement(t);if(k)e.className=k;if(x!=null)e.textContent=x;return e},q=function(s){return c.querySelector(s)},al=q(".uom2-ac a"),u=/^\d+$/.test(c.dataset.g)?q(".uom2-in").href:al?al.href:q(".uom2-in").href,o=N("article","o"),a=N("a","im"),i=N("img"),t=N("div","tx"),n=N("a","no",q(".uom2-t").textContent),p=N("span","pr"),v=N("a","vo","Ver oferta"),of=q(".uom2-off"),s=q(".uom2-pr s"),w=q(".uom2-ac").cloneNode(true),l=q(".uom2-store img"),z=q(".uom2-cu");o.dataset.id=c.dataset.g;a.href=n.href=v.href=u;a.tabIndex=-1;a.setAttribute("aria-hidden","true");i.src=q(".uom2-img img").src;i.width=i.height=300;i.loading="lazy";i.alt=n.textContent;a.append(i);if(of)a.append(N("b","",of.textContent.replace("-","−")));p.append(N("strong","",q(".uom2-pr b").textContent));if(s)p.append(N("s","",s.textContent));t.append(N("span","ti",l?l.alt:q(".uom2-store").textContent),n,p);w.className="ac";o.append(a,t,v);if(z){z=z.cloneNode(true);z.className="cu";o.append(z)}o.append(w);return o.outerHTML}
D.addEventListener("click",function(e){var z=e.target.closest(".uom2-cu");if(z){var v=z.dataset.cu,k=function(){z.textContent="Copiado: "+v;setTimeout(function(){z.textContent="Copiar cupón e ir";location.href=z.closest(".uom2-card").querySelector(".uom2-in").href},700)};navigator.clipboard?navigator.clipboard.writeText(v).then(k,function(){prompt("Copia el cupón:",v)}):prompt("Copia el cupón:",v);return}var b=e.target.closest(".uom2-ac button");if(!b)return;var c=b.closest(".uom2-card"),i=c.dataset.g;if(b.dataset.a==="g"){var g=L();if(g[i])delete g[i];else g[i]={t:Date.now(),h:carta(c)};try{localStorage.setItem("uomv_g",JSON.stringify(g))}catch(x){}pinta()}else{var al=c.querySelector(".uom2-ac a"),u=/^\d+$/.test(i)?c.querySelector(".uom2-in").href:al?al.href:location.href,t=c.querySelector(".uom2-t").textContent+" a "+c.querySelector(".uom2-pr b").textContent;navigator.share?navigator.share({title:t,url:u}).catch(function(){}):open("https://wa.me/?text="+encodeURIComponent(t+" "+u))}});pinta()})();</script>
<?php }

function uomon2_cards($items, $vacio) {
    if (!$items) { return '<div class="uom2-vacio">' . $vacio . '</div>'; }
    $h = '<div class="uom2-grid">'; $num = 0; $items = uomon2_llaves($items); $tot = count($items);
    foreach ($items as $k) {
        $ext = !empty($k['ext']);
        $his = !empty($k['ck']) && function_exists('uomon4_pantalla') && uomon4_on(); /* 28 dic: gráfica del precio y alerta desde la tarjeta */
        $h .= '<div class="uom2-card" data-k="' . esc_attr($k['kv']) . '" data-g="' . esc_attr($k['kg']) . '"' . ($num++ >= 48 ? ' hidden' : '') . '><a class="uom2-in"' . ' href="' . esc_url($k['u']) . '"' . ($ext ? ' target="_blank" rel="nofollow sponsored noopener"' : '') . '>';
        $h .= '<div class="uom2-img"><img loading="lazy" src="' . esc_url($k['i']) . '" alt="' . esc_attr($k['t']) . '">';
        if ($k['d'] >= 5) { $h .= '<span class="uom2-off">-' . (int) $k['d'] . '%</span>'; }
        if ($k['x'] !== '') { $h .= '<span class="uom2-tag">' . esc_html($k['x']) . '</span>'; }
        $h .= '</div><div class="uom2-body">';
        $h .= '<div class="uom2-store">' . ($k['l'] ? '<img src="' . esc_url($k['l']) . '" alt="' . esc_attr($k['s']) . '">' : '<span>' . esc_html($k['s']) . '</span>') . '</div>';
        $h .= '<div class="uom2-t">' . esc_html($k['t']) . '</div>';
        if ($k['n'] !== '') { $h .= '<div class="uom2-n">' . esc_html($k['n']) . '</div>'; }
        $h .= '<div class="uom2-pr">' . ($k['p'] > 0 ? '<b>' . uomon2_money($k['p']) . '</b>' : '<b class="uom2-cons">Ver precio</b>') . ($k['a'] > 0 ? '<s>' . uomon2_money($k['a']) . '</s>' : '') . '</div>';
        $h .= '<span class="uom2-btn">' . esc_html($k['b'] ?? ($ext ? 'Ver tour' : 'Ver oferta')) . '</span></div></a>' . uomon2_fila_botones($k) . '</div>';
    }
    return $h . '</div>' . ($tot > 48 ? '<button type="button" class="uom2-mas" onclick="var c=this.previousElementSibling.querySelectorAll(\'.uom2-card[hidden]\');for(var i=0;i<48&&i<c.length;i++)c[i].hidden=false;if(c.length<=48)this.remove()">Ver más ofertas</button>' : '');
}

function uomon2_render() {
    $ver = isset($_GET['ver']) ? sanitize_key($_GET['ver']) : 'destacadas';
    $tienda = isset($_GET['tienda']) ? sanitize_title(wp_unslash($_GET['tienda'])) : '';
    $orden = isset($_GET['orden']) ? sanitize_key($_GET['orden']) : 'desc';
    $buscar = isset($_GET['buscar']) ? sanitize_text_field(wp_unslash($_GET['buscar'])) : '';
    $q4 = isset($_GET['pr']) ? sanitize_text_field(wp_unslash($_GET['pr'])) : '';
    $res = $buscar !== '' ? uomon2_buscar($buscar) : null;
    if ($tienda !== '') { $ver = 'tiendas'; }

    /* SEO (el plugin lo pone en su render_page, que aqui no se usa) */
    $tit = 'Monitor de Precios: Ofertas y Errores de Precio en Vivo';
    $des = 'Ofertas verificadas, errores de precio y mínimos históricos de Amazon, Mercado Libre, Walmart, Coppel, Elektra y más tiendas de México.';
    $url = home_url('/ofertas/');
    foreach (array('pre_get_document_title', 'wpseo_title', 'wpseo_opengraph_title') as $f) { add_filter($f, function () use ($tit) { return $tit; }, 99); }
    foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc') as $f) { add_filter($f, function () use ($des) { return $des; }, 99); }
    foreach (array('wpseo_canonical', 'wpseo_opengraph_url') as $f) { add_filter($f, function () use ($url) { return $url; }, 99); }
    if ($buscar !== '' || $tienda !== '' || $ver !== 'destacadas') { add_filter('wpseo_robots', function () { return 'noindex, follow'; }, 99); }

    $err = uomon2_historial('errores'); $min = uomon2_historial('minimos');
    global $wpdb; $vig = (int) get_transient('uomon2_vig');
    if (!$vig) { $vig = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}uopm_tracked_asins WHERE active = 1 AND last_checked_at > DATE_SUB(NOW(), INTERVAL 7 DAY)"); set_transient('uomon2_vig', $vig, HOUR_IN_SECONDS); }

    status_header(200); nocache_headers();
    get_header();
    $base = home_url('/ofertas/');
    if ($ver === 'alertas' && $q4 !== '' && $res === null && function_exists('uofp_on') && uofp_on()) { echo '<div class="uom2 uofp-p" style="max-width:1152px;margin:0 auto;padding:0 16px">' . uofp_pinta($q4) . '</div>'; get_footer(); exit; } /* 29 dic: página propia del producto (UO-FICHA-PRECIO) */
    $tabs = array('destacadas' => array('🔥', 'Destacadas'), 'errores' => array('🚨', 'Errores de precio'), 'minimos' => array('📉', 'Mínimos históricos'), 'alertas' => array('🔔', 'Alertas'), 'tiendas' => array('🏬', 'Por tienda'), 'viajes' => array('✈️', 'Viajes'));
    ?>
<style>
.uom2{--m:#140a2e;--y:#ffc000;--g:#43a047;--p:#7c4dff;--bg:#edeff4;max-width:1200px;margin:0 auto;padding:0 12px 40px;font-family:Poppins,system-ui,sans-serif}
.uom2-hero{background:linear-gradient(135deg,#140a2e 0%,#3b1d7a 60%,#7c4dff 100%);border-radius:18px;padding:26px 22px;color:#fff;margin:14px 0 16px;position:relative;overflow:hidden}
.uom2-hero h1{color:#fff;font-size:26px;line-height:1.2;margin:0 0 6px;font-weight:800}.uom2-hero p{margin:0 0 14px;opacity:.9;font-size:14px}
.uom2-stats{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}.uom2-stat{background:rgba(255,255,255,.12);border-radius:12px;padding:8px 12px;font-size:12px}.uom2-stat b{display:block;font-size:18px;color:var(--y)}
.uom2-search{display:flex;background:#fff;border-radius:14px;padding:5px;gap:6px;box-shadow:0 8px 24px rgba(0,0,0,.25)}
.uom2-search input{flex:1;border:0!important;outline:0;font-size:15px;padding:10px 12px!important;min-width:0;background:transparent!important;color:#222!important;box-shadow:none!important}
.uom2-search button{background:var(--y);color:#111;border:0;border-radius:10px;font-weight:700;padding:0 18px;cursor:pointer;font-size:14px;white-space:nowrap}
.uom2-ayuda{font-size:12px;opacity:.85;margin-top:8px}
.uom2-tabs{display:flex;gap:8px;overflow-x:auto;padding:4px 2px 10px;scrollbar-width:none;position:sticky;top:0;z-index:5;background:var(--bg)}.uom2-tabs::-webkit-scrollbar{display:none}
.uom2-tabs a{flex:0 0 auto;background:#fff;color:#222;border-radius:999px;padding:9px 16px;font-size:14px;font-weight:600;text-decoration:none;box-shadow:0 1px 3px rgba(0,0,0,.08);white-space:nowrap}
.uom2-tabs a.on{background:var(--m);color:#fff}.uom2-tabs a .c{background:var(--y);color:#111;border-radius:999px;padding:1px 7px;font-size:11px;margin-left:6px}
.uom2-sub{display:flex;gap:6px;flex-wrap:wrap;margin:0 0 12px}.uom2-sub a{font-size:13px;padding:6px 12px;border-radius:999px;background:#fff;color:#444;text-decoration:none}.uom2-sub a.on{background:var(--p);color:#fff}
.uom2-h2{font-size:18px;font-weight:700;margin:6px 0 4px;color:#111}.uom2-desc{font-size:13px;color:#666;margin:0 0 12px}
.uom2-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
@media(min-width:700px){.uom2-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(min-width:1000px){.uom2-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.uom2-card{background:#fff;border-radius:14px;overflow:hidden;text-decoration:none!important;color:#111;display:flex;flex-direction:column;box-shadow:0 1px 4px rgba(0,0,0,.07);transition:transform .15s,box-shadow .15s}
.uom2-card:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(0,0,0,.12)}
.uom4p svg{max-width:640px}.uom2-in{display:flex;flex-direction:column;flex:1;color:#111;text-decoration:none!important}.uom2-his{display:flex;align-items:center;justify-content:center;min-height:44px;margin:-6px 12px 6px;font-size:13px;font-weight:600;color:#5b32c9!important;text-decoration:none!important}.uom2-his:hover{text-decoration:underline!important}
.uom2-img{position:relative;aspect-ratio:1/1;background:#fff;display:flex;align-items:center;justify-content:center;padding:10px}.uom2-img img{max-width:100%;max-height:100%;object-fit:contain}
.uom2-off{position:absolute;top:8px;left:8px;background:var(--g);color:#fff;font-weight:800;font-size:13px;border-radius:999px;padding:4px 9px}
.uom2-tag{position:absolute;top:8px;right:8px;background:#e53935;color:#fff;font-size:10px;font-weight:700;border-radius:6px;padding:3px 6px}
.uom2-body{padding:10px 12px 12px;display:flex;flex-direction:column;gap:5px;flex:1}
.uom2-store{height:18px}.uom2-store img{max-height:18px;max-width:80px;object-fit:contain}.uom2-store span{font-size:11px;color:#777;font-weight:600}
.uom2-t{font-size:13px;line-height:1.35;font-weight:600;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:35px}
.uom2-n{font-size:11px;color:var(--g);font-weight:600;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}
.uom2-pr{display:flex;align-items:baseline;gap:6px;flex-wrap:wrap;margin-top:auto}.uom2-pr b{color:var(--g);font-size:18px;font-weight:800}.uom2-pr s{color:#999;font-size:12px}.uom2-pr .uom2-cons{color:#555;font-size:14px}
.uom2-btn{background:var(--y);color:#111;text-align:center;font-weight:700;font-size:13px;border-radius:10px;padding:8px}
.uom2-vacio{background:#fff;border-radius:14px;padding:26px;text-align:center;color:#555;font-size:14px;line-height:1.6}
.uom2-tiendas{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}@media(min-width:700px){.uom2-tiendas{grid-template-columns:repeat(6,minmax(0,1fr))}}
.uom2-tienda{background:#fff;border-radius:12px;padding:12px 8px;text-align:center;text-decoration:none!important;color:#333;font-size:11px;box-shadow:0 1px 3px rgba(0,0,0,.07)}.uom2-tienda img{height:30px;max-width:100%;object-fit:contain;display:block;margin:0 auto 6px}.uom2-tienda.on{outline:2px solid var(--p)}
.uom2-card[hidden]{display:none!important}.uom2-mas{display:block;margin:18px auto 0;min-height:48px;padding:0 28px;border:0;border-radius:24px;background:#140a2e;color:#fff;font-weight:600;font-size:15px;cursor:pointer}.uom2-chips{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 12px;scrollbar-width:none}.uom2-chips::-webkit-scrollbar{display:none}.uom2-chips a{flex:none;display:flex;align-items:center;gap:7px;min-height:42px;padding:0 14px;border-radius:21px;background:#fff;color:#222;text-decoration:none!important;font-size:14px;font-weight:600;box-shadow:0 1px 3px rgba(0,0,0,.08)}.uom2-chips a.on{background:#140a2e;color:#fff}.uom2-chips img{width:20px;height:20px;border-radius:5px}.uom2-pub{font-size:12px;color:#666;margin:0 0 12px}.uom2-clasico{text-align:center;font-size:12px;margin-top:22px}.uom2-clasico a{color:#777}
@media(max-width:480px){.uom2-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:6px}.uom2-stat{padding:6px 8px;font-size:10px}.uom2-stat b{font-size:15px}.uom2-ayuda{display:none}.uom2-hero{padding:18px 14px;border-radius:14px}.uom2-hero h1{font-size:22px}.uom2-search button{padding:0 12px}.uom2-pr b{font-size:16px}}
</style>
<div class="uom2">
  <div class="uom2-hero">
    <h1>Ofertas monitoreadas</h1>
    <p>Vigilamos los precios todos los días y te mostramos las rebajas de las tiendas más conocidas.</p>
    <?php if (function_exists('uomon4_pend') && uomon4_pend(get_current_user_id())) { echo '<p><a style="display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border-radius:22px;background:#ffc000;color:#111;font-weight:700;text-decoration:none" href="' . esc_url(add_query_arg('ver', 'alertas', $base)) . '">Una de tus alertas se cumplió</a></p>'; } ?>
    <div class="uom2-stats">
      <div class="uom2-stat"><b><?php echo esc_html(number_format($vig)); ?></b>productos vigilados</div>
      <div class="uom2-stat"><b><?php echo count($err); ?></b>errores de precio</div>
      <div class="uom2-stat"><b><?php echo count($min); ?></b>mínimos históricos</div>
    </div>
    <form class="uom2-search" method="get" action="<?php echo esc_url($base); ?>">
      <input type="search" name="buscar" value="<?php echo esc_attr($buscar); ?>" placeholder="Busca «audífonos» o pega un enlace" aria-label="Buscar ofertas">
      <button type="submit">Buscar</button>
    </form>
    <script>(function(f){f.addEventListener('submit',function(e){var v=f.buscar.value.trim();if(!/^https?:\/\//i.test(v)||/ultraofertas\.mx/i.test(v))return;e.preventDefault();var b=f.querySelector('button'),d=new FormData();b.disabled=true;d.append('action','uomon4_web');d.append('op','ficha');d.append('q',v);fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>',{method:'POST',credentials:'same-origin',body:d}).then(function(r){return r.json()}).then(function(j){if(j.ok){location.href=j.ir;return}b.disabled=false;var m=document.querySelector('.uom2-ayuda');m.style.display='block';m.textContent=j.m}).catch(function(){b.disabled=false})})})(document.currentScript.previousElementSibling)</script>
    <div class="uom2-ayuda">Pega el enlace de un producto para ver su precio y crear una alerta.</div>
  </div>
<?php
    if ($res !== null) {
        echo '<div class="uom2-h2">Resultados para «' . esc_html($buscar) . '»</div><p class="uom2-desc">Ofertas publicadas y productos que vigila el monitor en las tiendas.</p>';
        echo uomon2_cards($res, 'Ahora no tenemos ofertas de «' . esc_html($buscar) . '». Prueba con otra palabra o pega el enlace del producto para ver su precio.');
        echo '<p class="uom2-clasico"><a href="' . esc_url($base) . '">← Volver a las ofertas</a></p>';
    } else {
        echo '<nav class="uom2-tabs">';
        foreach ($tabs as $k => $t) {
            $c = $k === 'errores' ? count($err) : ($k === 'minimos' ? count($min) : 0);
            echo '<a class="' . ($k === $ver ? 'on' : '') . '" href="' . esc_url(add_query_arg('ver', $k, $base)) . '">' . $t[0] . ' ' . esc_html($t[1]) . ($c ? '<span class="c">' . $c . '</span>' : '') . '</a>';
        }
        echo '</nav>';
        if (function_exists('uomon3_on') && uomon3_on() && in_array($ver, array('destacadas', 'tiendas'), true)) {
            echo '<nav class="uom2-chips" aria-label="Tiendas"><a' . ($tienda === '' ? ' class="on"' : '') . ' href="' . esc_url($base) . '">Todas</a>';
            foreach (uomon3_menu() as $t) { echo '<a' . ($tienda === $t['slug'] ? ' class="on"' : '') . ' href="' . esc_url(add_query_arg('tienda', $t['slug'], $base)) . '"><img loading="lazy" src="' . esc_url($t['i']) . '" alt="" width="20" height="20">' . esc_html($t['n']) . '</a>'; }
            echo '</nav><p class="uom2-pub">Publicidad: ganamos una comisión si compras desde estos enlaces. Los precios cambian; confírmalo en la tienda.</p>';
        }
        if ($ver === 'alertas' && function_exists('uomon4_pantalla') && uomon4_on()) {
            echo uomon4_pantalla($q4);
        } elseif ($ver === 'errores') {
            echo '<div class="uom2-h2">Errores de precio</div><p class="uom2-desc">Productos que hoy cuestan al menos 40 % menos que su precio habitual, comparado con nuestro propio historial de precios. Pueden durar minutos.</p>';
            echo uomon2_cards($err, '🔎 Ahora mismo no hay ningún error de precio confirmado.<br>Revisamos los precios todo el día; cuando aparezca uno, sale aquí y en nuestro <a href="https://t.me/UltraOfertasMXCanal">canal de Telegram</a>.');
        } elseif ($ver === 'minimos') {
            echo '<div class="uom2-h2">Mínimos históricos</div><p class="uom2-desc">Hoy están en el precio más bajo que hemos registrado. Si llevamos menos de 90 días siguiendo un producto, la tarjeta dice desde cuándo.</p>';
            echo uomon2_cards($min, 'Hoy ningún producto está en su mínimo histórico. Vuelve más tarde.');
        } elseif ($ver === 'tiendas') {
            if ($tienda === '') { echo '<div class="uom2-h2">Ofertas por tienda</div><p class="uom2-desc">Elige una tienda.</p>'; }
            echo '<div class="uom2-tiendas">';
            foreach ($tienda === '' ? uomon2_tiendas() : array() as $t) {
                echo '<a class="uom2-tienda' . ($tienda === $t['slug'] ? ' on' : '') . '" href="' . esc_url(add_query_arg('tienda', $t['slug'], $base)) . '">' . ($t['i'] ? '<img src="' . esc_url($t['i']) . '" alt="' . esc_attr($t['n']) . '">' : '<b>' . esc_html($t['n']) . '</b><br>') . (int) $t['c'] . ' ofertas</a>';
            }
            echo '</div>';
            if ($tienda !== '') { echo '<div style="height:14px"></div>' . uomon2_cards(uomon2_destacadas($tienda, $orden), 'Esta tienda no tiene ofertas en los últimos 30 días.'); }
        } elseif ($ver === 'viajes') {
            echo '<div class="uom2-h2">Viajes y experiencias en México</div><p class="uom2-desc">Tours y actividades con reserva en línea.</p>';
            echo uomon2_cards(uomon2_viajes(), 'Pronto tendremos ofertas de viajes.');
        } else {
            echo '<div class="uom2-sub">';
            foreach (array('desc' => 'Mayor descuento', 'nuevas' => 'Más nuevas', 'populares' => 'Más vistas') as $k => $l) { echo '<a class="' . ($orden === $k ? 'on' : '') . '" href="' . esc_url(add_query_arg('orden', $k, $base)) . '">' . $l . '</a>'; }
            echo '</div>';
            echo uomon2_cards(uomon2_destacadas('', $orden), 'Estamos cargando ofertas; vuelve en unos minutos.');
        }
    }
    echo '<p class="uom2-clasico"><a href="' . esc_url(add_query_arg('clasico', 1, $base)) . '" rel="nofollow">Ver el monitor clásico con filtros</a></p>';
    echo '</div>';
    get_footer();
    exit;
}

add_action('template_redirect', function () {
    if (!get_option('uomon2_on') && !(current_user_can('manage_options') && isset($_GET['nuevo']))) { return; }
    if (!uomon2_es_ofertas() || isset($_GET['clasico']) || isset($_GET['producto']) || isset($_GET['asin'])) { return; }
    /* enlaces viejos: ?vista=errores|minimos y ?q= siguen funcionando en la interfaz nueva */
    if (isset($_GET['vista']) && !isset($_GET['ver'])) { $v = sanitize_key($_GET['vista']); $_GET['ver'] = in_array($v, array('errores', 'minimos'), true) ? $v : 'destacadas'; }
    if (isset($_GET['q']) && !isset($_GET['buscar']) && trim((string) $_GET['q']) !== '') { $_GET['buscar'] = $_GET['q']; }
    uomon2_render();
}, 0); /* el plugin pinta en template_redirect 1 (UOPM_Frontend) y 2 (UOPM_Public) */
