/* v7 (1 ene 2027, SEO diario): si el precio de una ficha ya tiene más de 14 días sin comprobarse, la descripción dice qué día se vio (como ya lo
   dice la ficha); y las páginas de cashback de marcas de varios países dicen «México». Apagar sólo esto: uoseo_v7_off = 1. */
/* v6 (28 dic, sí de Sergio: «hazlo»): cuando un producto de Amazon está publicado varias veces, Google cuenta sólo la ficha más reciente
   (canónica) y las anteriores salen del sitemap. No se borra ni se redirige nada. Apagar sólo esto: uoseo_rep_off = 1. */
/* v5 (28 dic, SEO diario): el título para Google se recorta a 65 letras (sólo en Google; el de la página no cambia) y la descripción
   automática de las fichas empieza con el precio y la tienda, que es lo que la gente busca. Apagar sólo esto: uoseo_v5_off = 1. */
/* v3 (27 dic, Sergio: «corrige todo»): la descripción de menos de 70 letras se cambia por la del texto de la ficha; descripción propia
   en páginas armadas con bloques; un titular principal en cupones, categorías, tiendas y /shops/; vendedores fuera del sitemap. */
/* v2 (24 dic, Sergio: «que ninguna a partir de ahora salga sin SEO»): cubre también tiendas de cashback y páginas, si el texto
   no alcanza arma la descripción con el título, quita el nombre del sitio cuando el título no cabe, y cada mañana revisa lo
   publicado en 24 h (opción uoseo_vigia; correo al administrador sólo si algo falla). */
/* UO-SEO básico v1 (24 dic 2026): lo que faltaba y no cambia nada a la vista.
   1) Descripción para Google cuando Yoast la tiene vacía: sale del propio texto de la ficha.
   2) El nombre de la categoría y el titular de la portada pasan a ser <h1> con el mismo aspecto.
   Para apagarlo: update_option('uoseo_basico_off', 1) o desactivar el fragmento. */
if (!function_exists('uoseo_desc_auto')) {
function uoseo_desc_auto($id) {
    $p = get_post($id); if (!$p || $p->post_password !== '') { return ''; }
    $t = trim((string) $p->post_excerpt); if ($t === '') { $t = (string) $p->post_content; }
    $t = preg_replace('~<(script|style|h[1-6])\b[^>]*>.*?</\1>~is', ' ', $t);
    $t = preg_replace('~<!--.*?-->~s', ' ', (string) $t);
    $t = preg_replace('~\[/?[a-zA-Z_][^\]]*\]~', ' ', (string) $t);
    $t = html_entity_decode(wp_strip_all_tags(str_replace('<', ' <', (string) $t)), ENT_QUOTES, 'UTF-8');
    $t = trim((string) preg_replace('~\s+~u', ' ', $t));
    $t = (string) preg_replace('~^[^.?!]{5,140}\?\s+~u', '', $t);
    if (mb_strlen($t) < 70) { return ''; }
    if (mb_strlen($t) <= 155) { return $t; }
    $c = mb_substr($t, 0, 152); $s = mb_strrpos($c, '. ');
    if ($s !== false && $s >= 90) { return mb_substr($c, 0, $s + 1); }
    $e = mb_strrpos($c, ' '); return rtrim(mb_substr($c, 0, $e ?: 152), " ,;:.-–") . '…';
}
/* Recorta en un separador natural; si no hay, en palabra completa y sin dejar un «con» o «de» colgando */
function uoseo_titulo_corto($t, $max = 65) {
    $o = trim(html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8')); if (mb_strlen($o) <= $max) { return (string) $t; }
    $x = preg_replace('~[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{FE0F}\x{200D}®™©]~u', '', $o);
    $x = preg_replace('~^\s*mercado\s*libre\s*:\s*|\s*[(|,-]?\s*(?:último modelo|modelo más reciente)\s*\)?~iu', '', (string) $x);
    $x = trim((string) preg_replace('~\s+~u', ' ', (string) $x), " ,;:|-–—"); if ($x === '') { return $o; }
    if (mb_strlen($x) <= $max) { return $x; }
    $c = mb_substr($x, 0, $max + 1); $m = 0;
    foreach (array(' | ', ' - ', ' – ', ' — ', ', ', '; ', ': ', ' (', ' • ', '. ') as $s) { $p = mb_strrpos($c, $s); if ($p !== false && $p > $m) { $m = $p; } }
    if ($m >= 38) { $c = mb_substr($c, 0, $m); } else { $e = mb_strrpos($c, ' '); $c = mb_substr($c, 0, $e ?: $max); }
    if (mb_substr_count($c, '(') > mb_substr_count($c, ')')) { $p = mb_strrpos($c, '('); if ($p >= 25) { $c = mb_substr($c, 0, $p); } }
    do { $a = $c; $c = rtrim($c, " ,;:|-–—+&/("); $c = (string) preg_replace('~\s(?:de|del|con|para|por|y|e|o|u|a|al|en|el|la|los|las|un|una|sin|su|tu|más|que|hasta|desde|the|of|and|for|with|to|in|solo|sólo|incluye)$~iu', '', $c); } while ($a !== $c);
    return mb_strlen($c) >= 20 ? $c : $o;
}
/* «Precio en la ficha: $729 en Amazon México (antes $1,139).» Sale de los mismos datos que se ven en la ficha; vacío si algo no cuadra */
/* Día en que se vio el precio, si ya pasaron más de 14; vacío si es reciente */
function uoseo_precio_dia($id) {
    if (get_option('uoseo_v7_off')) { return ''; } $d = (string) get_post_field('post_date', $id); $k = (string) get_post_meta($id, '_uom5_k', true);
    if ($k !== '' && $k !== 'no' && function_exists('uom5_t') && function_exists('uoprecio_num')) { global $wpdb; $r = $wpdb->get_row($wpdb->prepare('SELECT last_price p, last_checked_at c FROM ' . uom5_t() . ' WHERE asin = %s LIMIT 1', $k)); $v = (float) uoprecio_num(get_post_meta($id, 'rehub_offer_product_price', true)); if ($r && $r->p > 0 && $v > 0 && abs($r->p - $v) < max(1, 0.005 * $v) && (string) $r->c > $d) { $d = (string) $r->c; } }
    $t = strtotime($d); if (!$t || strtotime(current_time('mysql')) - $t < 14 * DAY_IN_SECONDS) { return ''; }
    return mb_strtolower(wp_date('j M Y', $t, new DateTimeZone('UTC')));
}
function uoseo_precio_txt($id) {
    if (get_post_type($id) !== 'post' || get_post_meta($id, 're_post_expired', true) === '1' || preg_match('~cup[oó]n|c[oó]digo|gift ?card|tarjeta de regalo|\d\s?%|bonifica~iu', get_the_title($id))) { return ''; }
    $n = function ($k) use ($id) { $v = trim(html_entity_decode((string) get_post_meta($id, $k, true), ENT_QUOTES, 'UTF-8')); return preg_match('~^\$?\s?(\d{1,3}(?:,\d{3})+|\d+)(\.\d{1,2})?(?:\s?MXN)?$~i', $v, $m) ? (float) str_replace(',', '', $m[1] . ($m[2] ?? '')) : 0; };
    $p = $n('rehub_offer_product_price'); $a = $n('rehub_offer_product_price_old'); if ($p < 20) { return ''; }
    $t = get_the_terms($id, 'dealstore'); if (!$t || is_wp_error($t) || count($t) !== 1) { return ''; }
    $f = function ($v) { return '$' . number_format($v, floor($v) == $v ? 0 : 2); };
    $dia = uoseo_precio_dia($id); return ($dia !== '' ? 'Precio: ' : 'Precio en la ficha: ') . $f($p) . ' en ' . html_entity_decode($t[0]->name, ENT_QUOTES, 'UTF-8') . ($dia !== '' ? ', visto el ' . $dia : '') . ($a > $p * 1.02 && $a < $p * 10 ? ' (antes ' . $f($a) . ')' : '') . '. ';
}
function uoseo_desc_precio($id) {
    $d = uoseo_desc_segura($id); if ($d === '' || get_option('uoseo_v5_off')) { return $d; }
    $p = uoseo_precio_txt($id); if ($p === '' || strpos($d, ': precio, descuento') !== false) { return $d; }
    $q = 155 - mb_strlen($p); if (mb_strlen($d) <= $q) { return $p . $d; }
    $c = mb_substr($d, 0, $q - 1); $s = mb_strrpos($c, '. '); if ($s !== false && $s >= 45) { return $p . mb_substr($c, 0, $s + 1); }
    $e = mb_strrpos($c, ' '); return $p . rtrim(mb_substr($c, 0, $e ?: $q - 1), " ,;:.-–…") . '…';
}
function uoseo_desc_segura($id) {
    $d = uoseo_desc_auto($id); if ($d !== '' || !in_array(get_post_type($id), array('post', 'blog'), true)) { return $d; }
    $t = trim(html_entity_decode(wp_strip_all_tags(get_the_title($id)), ENT_QUOTES, 'UTF-8')); if ($t === '') { return ''; }
    if (mb_strlen($t) > 85) { $t = rtrim(mb_substr($t, 0, 84)) . '…'; }
    return $t . (get_post_type($id) === 'post' ? ': precio, descuento y en qué tienda comprarlo. Revísalo en UltraOfertas México.' : '. Léelo completo en el blog de UltraOfertas México.');
}
add_filter('wpseo_title', function ($t) {
    if (get_option('uoseo_basico_off') || !(is_singular(array('post', 'blog')) || is_category()) || mb_strlen(html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8')) <= 62) { return $t; }
    $c = preg_replace('~\s*(?:-|–|\||&#8211;|&#45;)\s*UltraOfertas México\s*$~u', '', (string) $t); $c = $c ? $c : $t;
    return get_option('uoseo_v5_off') || is_category() ? $c : uoseo_titulo_corto($c, is_singular('blog') ? 70 : 65);
}, 20);
/* Al compartir una tienda salía «Elektra Archives»: el texto de fábrica del complemento, en inglés */
foreach (array('wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($t) { return !get_option('uoseo_basico_off') && is_tax('dealstore') && preg_match('~^(.+?) Archives\b~u', (string) $t, $m) ? 'Ofertas y cupones de ' . $m[1] : $t; }, 20); }
add_action('init', function () { if (!wp_next_scheduled('uoseo_vigia_ev')) { wp_schedule_event(strtotime('tomorrow 13:20 UTC'), 'daily', 'uoseo_vigia_ev'); } });
add_action('uoseo_vigia_ev', 'uoseo_vigia');
function uoseo_vigia() {
    $ids = get_posts(array('post_type' => array('post', 'blog'), 'post_status' => 'publish', 'numberposts' => 600, 'fields' => 'ids', 'date_query' => array(array('after' => '26 hours ago'))));
    $mal = array();
    foreach ($ids as $id) {
        $f = array(); $y = trim((string) get_post_meta($id, '_yoast_wpseo_metadesc', true));
        if ($y === '' && uoseo_desc_segura($id) === '') { $f[] = 'descripción'; }
        if (trim(get_the_title($id)) === '') { $f[] = 'título'; }
        if (!has_post_thumbnail($id) && !get_post_meta($id, 'rehub_offer_product_thumb', true)) { $f[] = 'imagen'; }
        if ((string) get_post_meta($id, '_yoast_wpseo_meta-robots-noindex', true) === '1') { $f[] = 'marcada para no salir en Google'; }
        if ($f) { $mal[$id] = implode(', ', $f); }
    }
    update_option('uoseo_vigia', array('t' => time(), 'revisadas' => count($ids), 'mal' => $mal), false);
    if ($mal) { $m = "Revisadas: " . count($ids) . "\n\n"; foreach (array_slice($mal, 0, 40, true) as $id => $f) { $m .= get_the_title($id) . "\n  Falta: $f\n  " . get_permalink($id) . "\n"; } wp_mail(get_option('admin_email'), 'SEO: ' . count($mal) . ' publicaciones por arreglar', $m); }
    return count($ids) . ' revisadas, ' . count($mal) . ' con fallas';
}
add_filter('wpseo_metadesc', function ($d) {
    if (get_option('uoseo_basico_off') || is_front_page()) { return $d; }
    $v = trim(html_entity_decode((string) $d, ENT_QUOTES, 'UTF-8')); $n = mb_strlen($v);
    if (is_post_type_archive('cbtrkr_shop')) { return $n ? $d : 'Tiendas donde puedes ganar cashback en puntos al comprar desde UltraOfertas México. Elige la tuya y revisa sus condiciones.'; }
    if (!is_singular(array('post', 'blog', 'page', 'cbtrkr_shop')) || $n >= 70 || ($n && !is_singular(array('post', 'blog')))) { return $d; }
    $id = get_queried_object_id(); if (is_page()) { $q = uoseo_desc_paginas(); $s = get_post_field('post_name', $id); if (isset($q[$s])) { return $q[$s]; } }
    static $m = array(); if (!isset($m[$id])) { $m[$id] = uoseo_desc_precio($id); }
    return mb_strlen($m[$id]) > $n ? $m[$id] : $d;
}, 20);
/* Tiendas de cashback: título y descripción con lo que la ficha dice hoy. Antes todas prometían cashback, también las que no dan. */
function uoseo_shop_meta() {
    if (get_option('uoseo_basico_off') || get_option('uoseo_v5_off') || !is_singular('cbtrkr_shop')) { return null; }
    $id = get_queried_object_id(); $n = trim(html_entity_decode(get_post_field('post_title', $id), ENT_QUOTES, 'UTF-8')); $m = trim((string) get_post_meta($id, '_cbtrkr_shop_cashback', true));
    if ($n === '') { return null; }
    if (!get_option('uoseo_v7_off') && in_array(get_post_field('post_name', $id), array('aliexpress', 'temu', 'shein', 'alibaba', 'banggood', 'dhgate', 'shopee', 'nike', 'adidas', 'samsung', 'lenovo', 'huawei', 'motorola', 'hm', 'levis', 'lego', 'disney', 'miniso', 'philips', 'whirlpool'), true) && stripos($n, 'méxico') === false && stripos($n, 'mexico') === false) { $n .= ' México'; }
    if (preg_match('~^(hasta\s+)?(\$\s?[\d.,]+|[\d.]+\s?%)~iu', $m, $x)) {
        $c = ($x[1] !== '' ? 'hasta ' : '') . $x[2]; $nu = stripos($m, 'clientes nuevos') !== false;
        return array('t' => 'Cashback en ' . $n . ': ' . $c . ($nu ? ' para clientes nuevos' : ' y cómo activarlo'), 'd' => 'Compra en ' . $n . ' desde UltraOfertas' . (strpos($n, 'México') !== false ? '' : ' México') . ' y recibe ' . $c . ' de cashback en puntos' . ($nu ? ', solo clientes nuevos' : '') . '. Cómo se activa, cuánto tarda en confirmarse y cuándo no se abona.');
    }
    if (stripos($m, 'sin cashback') === false) { return null; }
    return array('t' => $n . ': hoy sin cashback en UltraOfertas' . (strpos($n, 'México') !== false ? '' : ' México'), 'd' => $n . ' no da cashback por ahora en UltraOfertas. Si vuelve a participar, aquí verás el porcentaje. Mira también las tiendas que sí dan cashback.');
}
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($v) { $m = uoseo_shop_meta(); return $m ? $m['t'] : $v; }, 25); }
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($v) { $m = uoseo_shop_meta(); return $m ? $m['d'] : $v; }, 25); }
/* ficha repetida => ficha que cuenta: la más reciente que no esté caducada (si todas lo están, la más reciente). Se rehace cada hora */
function uoseo_repetidas() {
    if (get_option('uoseo_basico_off') || get_option('uoseo_rep_off')) { return array(); }
    static $m = null; if ($m !== null) { return $m; } $m = get_transient('uoseo_rep'); if (is_array($m)) { return $m; }
    global $wpdb; $g = array(); $m = array(); $no = array_flip(uoseo_ocultas()['fichas']);
    $q = $wpdb->get_results("SELECT p.ID i, m.meta_value a, IFNULL((SELECT e.meta_value FROM {$wpdb->postmeta} e WHERE e.post_id = p.ID AND e.meta_key = 're_post_expired' LIMIT 1), '') x FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_uo_asin' AND m.meta_value LIKE 'B0%' AND p.post_status = 'publish' AND p.post_type = 'post' AND p.post_password = '' ORDER BY p.post_date DESC, p.ID DESC");
    foreach ((array) $q as $r) { if (preg_match('~^B0[A-Z0-9]{8}$~', $r->a) && !isset($no[(int) $r->i])) { $g[$r->a][(int) $r->i] = $r->x === '1'; } }
    foreach ($g as $l) { if (count($l) < 2) { continue; } $v = array_search(false, $l, true); $v = $v === false ? array_key_first($l) : $v; foreach ($l as $i => $x) { if ($i !== $v) { $m[$i] = $v; } } }
    set_transient('uoseo_rep', $m, HOUR_IN_SECONDS); return $m;
}
add_filter('wpseo_canonical', function ($c) {
    if (!is_singular('post')) { return $c; } $m = uoseo_repetidas(); $i = (int) get_queried_object_id(); if (!isset($m[$i]) || get_post_status($m[$i]) !== 'publish') { return $c; }
    $u = get_permalink($m[$i]); return $u ? $u : $c;
}, 25);
add_filter('wpseo_exclude_from_sitemap_by_post_ids', function ($x) { return array_merge((array) $x, array_keys(uoseo_repetidas())); }, 25);
/* El índice /shops/ manda a /tiendas-con-cashback/: no se ofrece a Google como página propia */
add_filter('wpseo_sitemap_post_type_archive_link', function ($l, $t) { return $t === 'cbtrkr_shop' && !get_option('uoseo_basico_off') ? false : $l; }, 10, 2);
function uoseo_desc_paginas() {
    return array(
        'navidad' => 'Compras de Navidad y fin de año: regalos para la familia, rebajas de temporada y ofertas nuevas cada día en UltraOfertas México.',
        'anunciantes' => 'Entrada al panel de anunciantes de UltraOfertas México: sube tus ofertas, revisa tu saldo y consulta tus resultados.',
        'comunidad' => 'Participa en la comunidad de UltraOfertas México: comparte ofertas, comenta, suma puntos y sube de nivel.',
        'collab' => 'Publicidad en UltraOfertas México: paquetes y precios para mostrar tu producto o cupón a personas que buscan ofertas.',
        'colaboracion' => 'Media kit de UltraOfertas México: audiencia, formatos de patrocinio y cómo anunciar tu marca en el sitio y sus canales.',
        'reglas' => 'Reglas de la comunidad de UltraOfertas México: qué se puede publicar y cómo mantenemos el sitio libre de spam.',
        'trabaja-con-nosotros' => 'Trabaja con UltraOfertas México: conoce al equipo, los perfiles que buscamos y cómo postularte.',
        'retroalimentacion' => '¿Tienes una idea o encontraste una falla en UltraOfertas México? Cuéntanos qué mejorar y ayúdanos a corregirlo.',
        'tarjetas-de-regalo-ultraofertas' => 'Tarjetas de regalo de $100 a $500 MXN escondidas en UltraOfertas México. Regístrate gratis y conoce cómo participar.',
        'privacidad' => 'Política de privacidad de UltraOfertas México: qué datos usamos, para qué y cómo ejercer tus derechos.',
        'terminos' => 'Términos y condiciones de uso de UltraOfertas México, incluidas las reglas del cashback.',
        'cookies' => 'Política de cookies de UltraOfertas México: cuáles usamos, para qué sirven y cómo administrarlas.',
        'eliminar-datos' => 'Cómo pedir que se eliminen tu cuenta y tus datos de UltraOfertas México.',
    );
}
/* Un titular principal por página, a partir del que ya existe */
add_filter('render_block', function ($h, $b) {
    if (is_admin() || get_option('uoseo_basico_off') || strpos((string) $h, '<h2') === false) { return $h; }
    $n = $b['blockName'] ?? '';
    if (!is_page(array('cupones', 'categorias', 'tiendas-afiliadas')) || $n !== 'core/heading' || !preg_match('~^\s*(Cupones de Descuento:|Categorías de Ofertas|Tiendas Afiliadas:)~u', wp_strip_all_tags($h))) { return $h; }
    $r = preg_replace('~<h2(\b[^>]*)>(.*?)</h2>~s', '<h1$1>$2</h1>', $h, 1, $c); if ($r === null || !$c) { return $h; }
    return preg_replace('~\s?wp-block-hidden-(?:desktop|tablet|mobile)~', '', $r);
}, 20, 2);
add_filter('the_content', function ($h) { return is_page('nosotros') && !get_option('uoseo_basico_off') ? preg_replace('~<(/?)h1\b~i', '<$1h2', (string) $h) : $h; }, 99);
add_action('template_redirect', function () {
    if (!is_post_type_archive('cbtrkr_shop') || get_option('uoseo_basico_off')) { return; }
    ob_start(function ($h) { if (stripos($h, '<h1') !== false) { return $h; } $r = preg_replace('~<div class="main-side[^"]*">~', '$0<h1 style="font-size:28px;line-height:1.2;margin:0 0 8px">Tiendas con cashback</h1><p style="margin:0 0 20px">Elige una tienda para ver cuánto cashback da y qué condiciones tiene.</p>', $h, 1); return $r === null ? $h : $r; });
}, 4);
/* v4 (27 dic, con el sí de Sergio): páginas de uso interno y contenido de ejemplo fuera de Google. Siguen abriendo igual; sólo cambia la
   etiqueta robots y el sitemap. Para que una vuelva a salir, quitarla de la lista. No están: collab, comunidad, anunciantes, legales. */
function uoseo_ocultas() {
    return array(
        'paginas' => array('wishlist', 'comparison', 'agregar-cupon', 'editar', 'editar-cupones', 'editar-ofertas', 'editar-blog-posts', 'donacion-exitosa', 'donacion-fallida', 'finanzas-afiliados', 'canjear-puntos', 'mi-cashback'),
        'solo_sitemap' => array('finalizar-compra', 'carrito', 'mi-cuenta'), /* ya llevaban noindex */
        'fichas' => array(139, 144, 151, 156, 159, 169, 176, 236, 3508, 3510, 3511), /* ejemplo del tema (2016) y tarjetas de prueba */
    );
}
add_filter('wpseo_robots_array', function ($r) {
    if (get_option('uoseo_basico_off') || !is_singular(array('page', 'post')) || is_front_page()) { return $r; }
    $o = uoseo_ocultas(); $id = (int) get_queried_object_id();
    $si = is_page() ? in_array(get_post_field('post_name', $id), $o['paginas'], true) : in_array($id, $o['fichas'], true);
    if ($si) { $r = array('index' => 'noindex', 'follow' => is_array($r) && !empty($r['follow']) ? $r['follow'] : 'follow'); }
    return $r;
}, 99);
add_filter('wpseo_exclude_from_sitemap_by_post_ids', function ($x) {
    if (get_option('uoseo_basico_off')) { return $x; }
    $o = uoseo_ocultas(); $x = array_merge((array) $x, $o['fichas']);
    foreach (array_merge($o['paginas'], $o['solo_sitemap']) as $s) { $p = get_page_by_path($s); if ($p) { $x[] = (int) $p->ID; } }
    return $x;
}, 20);
/* Las páginas de vendedor llevan noindex: no se mandan a Google en el sitemap */
add_filter('wpseo_sitemap_exclude_taxonomy', function ($x, $t) { return $t === 'uo_vendedor' && !get_option('uoseo_basico_off') ? true : $x; }, 10, 2);
add_filter('single_cat_title', function ($t) {
    if (is_admin() || !is_category() || get_option('uoseo_basico_off')) { return $t; }
    foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 9) as $f) {
        if (($f['function'] ?? '') === 'single_cat_title') {
            if (basename((string) ($f['file'] ?? '')) !== 'category.php') { return $t; }
            return '<h1 style="font:inherit;color:inherit;margin:0;padding:0;line-height:inherit;letter-spacing:inherit">' . $t . '</h1>';
        }
    }
    return $t;
}, 99);
add_filter('render_block', function ($h) {
    if (strpos((string) $h, 'gsbp-42dec864-f726') === false || !is_front_page() || get_option('uoseo_basico_off')) { return $h; }
    return preg_replace('~<h2(\b[^>]*gspb_heading-id-gsbp-42dec864-f726[^>]*)>(.*?)</h2>~s', '<h1$1>$2</h1>', $h, 1) ?? $h;
}, 20);
}