/**
 * UO-SEO · Respuestas, datos propios y enlaces internos (prefijo uoryd_)
 * 24 dic 2026, Sergio por voz: «súmalo al plan del SEO y ármalo de una vez» (rueda SEO / AEO / GEO).
 *  1. Landings de Black Friday, Buen Fin, Cyber Monday y Hot Sale: al pasar el evento, fechas, titulo y cuenta atras se
 *     cambian solos a la siguiente edicion (regla o confirmacion del calendario 513) y arriba va la respuesta corta.
 *  2. Guia de error de precio: respuesta al inicio, subtitulos sin «[+]», enlaces internos y textos fieles a lo que hacemos.
 *  3. Nosotros: quien escribe y como se revisan las ofertas (solo hechos).
 *  4. [uoryd_datos]: pagina de datos propios. El estudio es una medicion fija del 24 dic 2026; la tabla por tienda se
 *     recalcula cada madrugada. Nunca se escriben cifras a mano fuera de lo medido.
 *  5. Regla automatica: cada ficha enlaza a su tienda, su categoria y las guias; cada articulo del blog sin «En resumen»
 *     lo recibe de su extracto. Vigia diario: op=estado.
 *  6. (29 dic) Categorias: lo que hay hoy en cada una (cuantas ofertas, tiendas, precio de la mitad) y fechas pasadas en pasado.
 *     Cupones terminados: arriba, los vigentes de la misma tienda. Apagar solo esto: uoryd_cat_off = 1 / uoryd_cup_off = 1.
 *  7. (30 dic) Articulos de promociones con fecha: al vencer, arriba dicen que termino y cuando, que sigue y donde ver lo de hoy.
 *     Apagar solo esto: uoryd_prom_off = 1.
 *  8. (31 dic) Paginas que ya no existen: la 404 en español enseña ofertas parecidas a lo que se buscaba; las direcciones viejas que
 *     tienen una igual hoy (tiendas, secciones, direcciones cortadas o con -2) llevan a ella. Nunca toca /shops/ ni una pagina que abre.
 *     Apagar: uoryd_404_off = 1.
 *  9. (31 dic) Secciones armadas por codigo (/gratis/, /folletos/, /buen-precio/, /calendario/...) dentro del sitemap de paginas.
 *     Apagar: uoryd_mapa_off = 1.
 * Escotilla: opcion uoryd_off = 1.
 * 11. (2 ene 2027) Fichas: «Más de <marca> en <categoria>», con precio, tienda y dia. Apagar solo esto: uoryd_marca_off = 1.
 * 10. (1 ene 2027) Remates de almacen de Amazon: titulo y descripcion con lo que hay hoy. Titulos de las secciones por codigo: si no caben en 65
 *     letras, sin el nombre del sitio. Apagar solo esto: uoryd_sec_off = 1.
 */
if (!defined('ABSPATH')) { return; }

function uoryd_off() { return (bool) get_option('uoryd_off'); }
function uoryd_url_datos() { return home_url('/datos-de-precios/'); }

/* ---------- 1. Eventos ---------- */
function uoryd_eventos() {
    return array(
        'uopm_landing_blackfriday' => array('k' => 'black-friday', 'n' => 'Black Friday', 'art' => 'el Black Friday', 'pre' => 'uobfr'),
        'uopm_landing_buenfin' => array('k' => 'el-buen-fin', 'n' => 'El Buen Fin', 'art' => 'El Buen Fin', 'pre' => 'uobf'),
        'uopm_landing_cybermonday' => array('k' => 'cyber-monday', 'n' => 'Cyber Monday', 'art' => 'el Cyber Monday', 'pre' => 'uocm'),
        'uopm_landing_hotsale' => array('k' => 'hot-sale', 'n' => 'Hot Sale', 'art' => 'el Hot Sale', 'pre' => 'uohs'),
    );
}

/* Siguiente edicion: confirmada si el calendario la tiene; si no, por su regla (exacta o estimada). */
function uoryd_fecha($k) {
    if (!function_exists('uoev_catalogo')) { return null; }
    $cat = uoev_catalogo();
    if (empty($cat[$k]) || empty($cat[$k]['r'])) { return null; }
    $conf = get_option('uoev_confirmadas', array());
    $hoy = current_time('Y-m-d'); $a = (int) current_time('Y');
    for ($y = $a; $y <= $a + 1; $y++) {
        if (!empty($conf[$k][$y]['ini'])) { $f = array($conf[$k][$y]['ini'], $conf[$k][$y]['fin'], 'exacta'); }
        else { $f = call_user_func($cat[$k]['r'], $y); }
        if (is_array($f) && $f[1] >= $hoy) { return array('ini' => $f[0], 'fin' => $f[1], 'est' => $f[2] !== 'exacta', 'anio' => $y, 'ya' => $f[0] <= $hoy); }
    }
    return null;
}

function uoryd_txt($ini, $fin, $dia = false) {
    $m = array('', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre');
    $s = array('domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado');
    $a = strtotime($ini . ' 12:00:00 UTC'); $b = strtotime($fin . ' 12:00:00 UTC');
    $f = function ($t) use ($m) { return gmdate('j', $t) . ' de ' . $m[(int) gmdate('n', $t)]; };
    if ($ini === $fin) { return ($dia ? $s[(int) gmdate('w', $a)] . ' ' : '') . $f($a) . ' de ' . gmdate('Y', $a); }
    return 'del ' . (gmdate('n', $a) === gmdate('n', $b) ? gmdate('j', $a) : $f($a)) . ' al ' . $f($b) . ' de ' . gmdate('Y', $b);
}

function uoryd_cuando($e, $f) {
    $n = $e['n'] . ' ' . $f['anio'];
    if ($e['k'] === 'hot-sale' && $f['est']) { return 'Todavía no hay fecha oficial para el ' . $n . '. Lo organiza la AMVO y suele ser a finales de mayo.' . ($f['anio'] === 2027 ? ' La edición de 2026 fue del 25 de mayo al 2 de junio.' : ''); }
    $t = uoryd_txt($f['ini'], $f['fin'], true);
    if ($f['est']) { return $n . ' todavía no tiene fecha oficial. Si se repite el patrón de los últimos años, sería ' . $t . '. Es una estimación nuestra: la cambiamos en cuanto se confirme.'; }
    return $n . ($f['ini'] === $f['fin'] ? ' es el ' : ' es ') . $t . '.';
}

add_filter('do_shortcode_tag', function ($h, $tag) {
    $ev = uoryd_eventos();
    if (!isset($ev[$tag]) || uoryd_off()) { return $h; }
    $e = $ev[$tag]; $f = uoryd_fecha($e['k']);
    if (!$f) { return $h; }
    $u = function ($re, $por) use (&$h) { $r = preg_replace_callback($re, function ($m) use ($por) { return is_callable($por) ? $por($m) : $por; }, $h, 1); if (is_string($r)) { $h = $r; } };
    $cu = uoryd_cuando($e, $f); $t = uoryd_txt($f['ini'], $f['fin'], true);
    if ($f['anio'] > 2026 && $e['k'] !== 'hot-sale') {
        $corta = $f['est'] ? 'Fecha por confirmar' : ucfirst($t);
        $u('~<h1>.*?</h1>~s', '<h1>' . esc_html($e['n']) . ' <em>' . $f['anio'] . '</em>' . ($f['ya'] ? ' ya empezó' : '') . '</h1>');
        $u('~<p class="uo-lead">.*?</p>~s', '<p class="uo-lead">' . esc_html($cu) . ' Mientras llega, aquí tienes las ofertas de hoy y lo que medimos en 2026.</p>');
        $u('~(<div class="uo-countdown-label"[^>]*>).*?</div>~s', function ($m) use ($f) { return $m[1] . ($f['ya'] ? 'Faltan para que termine' : 'Faltan para que empiece') . '</div>'; });
        $u("~new Date\\('2026-[^']+'\\)~", "new Date('" . ($f['ya'] ? $f['fin'] . 'T23:59:59' : $f['ini'] . 'T00:00:00') . "-06:00')");
        if ($f['est']) { $u('~<div class="uo-countdown">~', '<div class="uo-countdown" style="display:none">'); }
        $u('~(<div class="uo-fecha-grande"[^>]*>).*?</div>~s', function ($m) use ($corta) { return $m[1] . esc_html($corta) . '</div>'; });
        $u('~<li><strong>Cuándo:</strong>.*?</li>~su', '<li><strong>Cuándo:</strong> ' . esc_html($f['est'] ? 'por confirmar (estimado: ' . $t . ')' : $t) . '</li>');
        $u('~<section class="uo-full uo-secc">\s*<div class="uo-wrap">\s*<div class="uo-fiesta">.*?</section>~s', '');
        $u('~(<section class="uo-full uo-final">\s*<div class="uo-wrap">\s*)<h2>.*?</h2>\s*<p>.*?</p>~s', function ($m) use ($e, $f) { return $m[1] . '<h2>Prepárate para ' . esc_html($e['art'] . ' ' . $f['anio']) . '</h2><p>Anota desde hoy el precio de lo que quieres comprar. Es la única forma de saber si el descuento es real.</p>'; });
        $h = str_replace(array('llega después, el <strong>27 de noviembre de 2026</strong>', 'del 13 al 17 de noviembre)', '—del <strong>13 al 17 de noviembre de 2026</strong>—', 'llega el <strong>lunes 30 de noviembre de 2026</strong> y es'),
            array('llega después (en 2026 fue el 27 de noviembre)', 'a mediados de noviembre)', '—en 2026 fue del 13 al 17 de noviembre—', 'en 2026 fue el lunes 30 de noviembre y es'), $h);
    }
    $d = uoryd_estudio();
    if ($e['k'] === 'el-buen-fin') { $x = 'En 2026, ' . $d['bf']['baja'] . ' % de los productos de Amazon México que seguimos bajó al menos 5 % en algún momento del Buen Fin. Un ' . $d['bf']['igual'] . ' % casi no cambió de precio.'; }
    elseif ($e['k'] === 'black-friday' || $e['k'] === 'cyber-monday') { $x = 'En 2026, ' . $d['bk']['baja'] . ' % de los productos de Amazon México que seguimos bajó al menos 5 % en algún momento entre el Black Friday y el Cyber Monday. Un ' . $d['bk']['sube'] . ' % estaba más caro que antes.'; }
    else { $x = 'No tenemos medición propia del Hot Sale todavía. Sí medimos el Buen Fin y el Black Friday de 2026: cerca de 4 de cada 10 productos casi no cambiaron de precio.'; }
    $caja = '<section class="uo-full uo-secc uoryd-ev"><div class="uo-wrap"><h2>¿Cuándo es ' . esc_html($e['art'] . ' ' . $f['anio']) . '?</h2><p>' . esc_html($cu) . '</p>'
        . '<h2>¿De verdad bajan los precios?</h2><p>' . esc_html($x) . ' <a href="' . esc_url(uoryd_url_datos()) . '">Ver los datos y cómo los medimos</a>.</p></div></section>';
    $u('~<section class="uo-full uo-secc~', function ($m) use ($caja) { return $caja . $m[0]; });
    return $h;
}, 20, 2);

function uoryd_meta_evento() {
    if (uoryd_off() || !is_page()) { return null; }
    if (is_page(2184)) { return array('t' => 'Qué es un error de precio y cómo aprovecharlo', 'd' => 'Un error de precio es un producto que una tienda publica por equivocación mucho más barato. Cómo reconocerlo, si puedes comprarlo y qué hacer al verlo.'); }
    if (is_page(2153)) { return array('t' => 'Quiénes somos y cómo revisamos las ofertas', 'd' => 'Quién escribe en UltraOfertas México, cómo revisamos ofertas, cupones y errores de precio, y cómo se mantiene el sitio.'); }
    $s = get_post_field('post_name', get_queried_object_id());
    foreach (uoryd_eventos() as $e) {
        if ($e['k'] !== $s) { continue; }
        $f = uoryd_fecha($e['k']);
        if (!$f) { return null; }
        return array('t' => $e['n'] . ' ' . $f['anio'] . ' en México: cuándo es y si bajan los precios', 'd' => $f['est'] ? preg_replace('~ Es una estimación nuestra.*$~u', '', uoryd_cuando($e, $f)) : uoryd_cuando($e, $f) . ' Mira qué tanto bajaron de verdad los precios en 2026, según nuestras mediciones.');
    }
    return null;
}
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($v) { $m = uoryd_meta_evento(); return $m ? $m['t'] : $v; }, 99); }
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($v) { $m = uoryd_meta_evento(); return $m ? $m['d'] : $v; }, 99); }

/* ---------- 2, 3 y 5. Contenido ---------- */
add_filter('the_content', function ($h) {
    if (uoryd_off() || is_admin() || is_feed() || doing_action('wp_head')) { return $h; }
    $id = get_queried_object_id();
    if (!$id || (int) get_the_ID() !== (int) $id) { return $h; }
    if (is_page(2184)) { return uoryd_faq($h); }
    if (is_page(2153)) { return uoryd_nosotros($h); }
    if (is_singular('post') && strpos($h, 'uoryd-mas') === false) { $cu = uoryd_cupon($id); return $cu . $h . ($cu === '' ? uoryd_corta($id) : '') . uoryd_marca($id) . uoryd_enlaces($id); }
    if (is_singular('blog')) { $h = uoryd_prom_html($id) . $h; }
    if (is_singular('blog') && stripos($h, 'En resumen') === false && stripos($h, 'En corto') === false && has_excerpt($id)) {
        $x = trim(wp_strip_all_tags(get_post_field('post_excerpt', $id)));
        if (mb_strlen($x) >= 60) { return '<div class="uob-resumen"><strong>En resumen</strong><p>' . esc_html($x) . '</p></div>' . $h; }
    }
    return $h;
}, 40);

/* 28 dic 2026: unos 600 productos de Amazon se publicaron más de una vez. Cada ficha enlaza a la más reciente del mismo producto
   (o, si ella es la más reciente, a la anterior), para que nadie se quede en un precio viejo. */
function uoryd_mismo($id) {
    global $wpdb; $a = (string) get_post_meta($id, '_uo_asin', true);
    if (!preg_match('~^B0[A-Z0-9]{8}$~', $a)) { return array(); }
    $q = $wpdb->get_results($wpdb->prepare("SELECT p.ID, p.post_date FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_uo_asin' AND m.meta_value = %s AND p.post_status = 'publish' AND p.post_type = 'post' ORDER BY p.post_date DESC, p.ID DESC LIMIT 6", $a));
    if (count((array) $q) < 2) { return array(); }
    $n = (int) $q[0]->ID !== (int) $id; $x = $n ? $q[0] : $q[1]; $f = uoryd_txt(substr($x->post_date, 0, 10), substr($x->post_date, 0, 10));
    return array(array(get_permalink((int) $x->ID), $n ? 'Publicación más reciente de este producto (' . $f . ')' : 'Publicación anterior de este producto (' . $f . ')'));
}

/* 28 dic 2026: las fichas con menos de 100 palabras llevan un resumen con sus propios datos (precio, tienda, fecha) y ofertas parecidas
   de hoy. No describe el producto: eso no se inventa. Apagar sólo esto: uoryd_corta_off = 1. */
function uoryd_corta($id) {
    if (get_option('uoryd_corta_off')) { return ''; }
    $t = preg_replace(array('~<!--.*?-->~s', '~\[/?[a-zA-Z_][^\]]*\]~'), ' ', (string) get_post_field('post_content', $id));
    $t = trim((string) preg_replace('~\s+~u', ' ', html_entity_decode(wp_strip_all_tags(str_replace('<', ' <', (string) $t)), ENT_QUOTES, 'UTF-8')));
    if ($t !== '' && count(explode(' ', $t)) >= 100) { return ''; }
    $n = html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8'); if (preg_match('~prueba~iu', $n)) { return ''; }
    $num = function ($k) use ($id) { $v = trim(html_entity_decode((string) get_post_meta($id, $k, true), ENT_QUOTES, 'UTF-8')); return preg_match('~^\$?\s?(\d{1,3}(?:,\d{3})+|\d+)(\.\d{1,2})?(?:\s?MXN)?$~i', $v, $m) ? (float) str_replace(',', '', $m[1] . ($m[2] ?? '')) : 0; };
    $f = function ($v) { return '$' . number_format($v, floor($v) == $v ? 0 : 2); };
    $p = $num('rehub_offer_product_price'); $a = $num('rehub_offer_product_price_old'); $d = get_post_time('Y-m-d', false, $id); $dias = (int) ((time() - get_post_time('U', true, $id)) / DAY_IN_SECONDS); $fin = get_post_meta($id, 're_post_expired', true) === '1';
    $s = get_the_terms($id, 'dealstore'); $s = $s && !is_wp_error($s) ? html_entity_decode($s[0]->name, ENT_QUOTES, 'UTF-8') : '';
    $fe = uoryd_txt($d, $d); $o = '';
    if (preg_match('~cup[oó]n|c[oó]digo|\d\s?%|bonifica|descuento~iu', $n)) {
        $o = '<h2>¿Sigue vigente esta promoción?</h2><p>La publicamos el ' . esc_html($fe) . ($s ? ' para ' . esc_html($s) : '') . '. ' . ($fin ? 'Ya terminó.' : ($dias > 20 ? 'No tenemos confirmado que siga activa: compruébalo en la tienda antes de comprar.' : 'La tienda puede cerrarla antes: confirma el descuento en el carrito.')) . ' Los que sí tenemos vigentes hoy están en <a href="' . esc_url(home_url('/cupones/')) . '">la lista de cupones</a>.</p>';
    } elseif ($p >= 20) {
        $o = '<h2>¿Cuánto cuesta?</h2><p>La publicamos el ' . esc_html($fe) . ' a ' . $f($p) . ($s ? ' en ' . esc_html($s) : '') . '.' . ($a > $p * 1.02 && $a < $p * 10 ? ' El precio anterior que marcaba la tienda era de ' . $f($a) . ': ' . $f(round($a - $p, 2)) . ' menos, un ' . round(100 * (1 - $p / $a)) . ' %.' : '')
            . ($fin ? ' Esta oferta ya terminó.' : ($dias > 30 ? ' Ya pasó tiempo desde entonces y el precio pudo cambiar: revísalo en la tienda.' : ' El precio puede cambiar en cualquier momento: confírmalo en la tienda.')) . '</p>';
    } else { return ''; }
    $c = get_the_category($id); $l = '';
    if ($c && function_exists('uocx_posts')) { $k = 'uoryd_par_' . $c[0]->term_id; $q = get_transient($k); if (!is_array($q)) { $q = uocx_posts(array('cat' => $c[0]->term_id, 'date_query' => array(array('after' => '21 days ago'))), 6); set_transient($k, $q, HOUR_IN_SECONDS); }
        $u = get_permalink($id); $i = 0; foreach ($q as $x) { if ($x['u'] === $u || $i >= 4) { continue; } $i++; $l .= '<li><a href="' . esc_url($x['u']) . '">' . esc_html($x['n']) . '</a>, ' . $f((float) $x['p']) . ($x['t'] ? ' en ' . esc_html($x['t']) : '') . '</li>'; } }
    return '<section class="uoryd-corta">' . $o . ($l ? '<h2>Ofertas recientes de ' . esc_html($c[0]->name) . '</h2><ul>' . $l . '</ul>' : '') . '</section>';
}

/* ---------- 7. Promociones con fecha en el blog (30 dic 2026) ---------- */
/* Cada fecha es la que publica el propio articulo con su fuente. Para una promocion nueva: agregarla aqui, o escribir dentro del articulo
   el comentario <!-- uoryd-vence: 2027-02-01 | La Gran Barata de Liverpool --> (uno por promocion). */
function uoryd_prom_lista($id) {
    $p = array('bb' => array('El código BB15MX de Bodega Aurrerá', '2026-12-08'), 'mif' => array('La bonificación de Mac Store con Mifel', '2026-12-11'), 'noc' => array('La Nocturna de Liverpool con Banamex', '2026-12-13'), 'hd' => array('El 10% de The Home Depot con Banamex', '2026-12-13'),
        'a16' => array('El cupón BNMXOD26 de Amazon con Banamex', '2026-12-16'), '120' => array('Las 120 Horas Banamex', '2026-12-21'), 'a22' => array('Los cupones de Amazon con BBVA, Santander y Kueski Pay', '2026-12-22'), 'nu' => array('El cupón NUOD26 de Amazon con Nu', '2026-12-22'),
        'kso' => array('El cupón de Kueski Pay en Soriana', '2026-12-30'), 'kch' => array('El cupón de Kueski Pay en Chedraui', '2026-12-31'), 'kma' => array('El cupón de Kueski Pay en Mac Store', '2026-12-31'), 'wm' => array('Los cupones de Walmart con Santander, Nu y BBVA', '2027-01-01'),
        'hs' => array('Happy Holidays de HSBC', '2027-01-06'), 'gb' => array('La Gran Barata de Liverpool', '2027-02-01'));
    $a = array(22687 => 'bb', 22910 => 'bb noc', 23292 => 'bb noc', 23578 => 'noc', 23898 => 'bb noc', 24238 => 'noc', 24821 => 'mif kma', 25317 => 'mif noc kma', 25934 => 'noc kma', 26312 => 'noc 120 kma', 26642 => 'noc hd 120 kma', 27174 => '120 kma hs', 27672 => '120 kma hs',
        28081 => 'a16 a22', 28547 => '120 nu', 30942 => 'kso kch kma hs', 31717 => 'kso kch kma hs gb', 32039 => 'kso kch kma hs', 32340 => 'wm hs', 32722 => 'kso kch kma wm hs gb');
    $l = array(); foreach (isset($a[$id]) ? explode(' ', $a[$id]) : array() as $k) { $l[] = $p[$k]; }
    if (preg_match_all('~<!--\s*uoryd-vence:\s*(\d{4}-\d\d-\d\d)\s*\|\s*([^<>]{4,90}?)\s*-->~u', (string) get_post_field('post_content', $id), $m, PREG_SET_ORDER)) { foreach ($m as $x) { if (strtotime($x[1])) { $l[] = array($x[2], $x[1]); } } }
    return $l;
}
function uoryd_prom($id) {
    if (uoryd_off() || get_option('uoryd_prom_off') || get_post_type($id) !== 'blog') { return null; }
    $h = wp_date('Y-m-d', time(), new DateTimeZone('America/Mexico_City')); $r = array('fin' => array(), 'sig' => array());
    foreach (uoryd_prom_lista($id) as $x) { $r[$x[1] < $h ? 'fin' : 'sig'][] = $x; } return $r['fin'] ? $r : null;
}
function uoryd_prom_html($id) {
    $r = uoryd_prom($id); if (!$r) { return ''; } $n = count($r['fin']); $li = function ($l) { $o = '<ul style="margin:4px 0 10px;padding-left:20px">'; foreach ($l as $x) { $o .= '<li>' . esc_html($x[0]) . ': ' . esc_html(uoryd_txt($x[1], $x[1])) . '</li>'; } return $o . '</ul>'; };
    return '<section class="uoryd-prom" style="margin:0 0 20px;padding:16px 18px;border:1px solid #e3b341;border-radius:12px;background:#fffaf0;color:#2b2b2b"><p style="margin:0 0 6px"><strong>' . ($r['sig'] ? 'Una parte de este artículo ya terminó.' : ($n === 1 ? 'Esta promoción ya terminó.' : 'Estas promociones ya terminaron.')) . '</strong> Fecha en que acabó:</p>' . $li($r['fin'])
        . ($r['sig'] ? '<p style="margin:0 0 6px"><strong>Lo que sigue</strong>, y hasta cuándo:</p>' . $li($r['sig']) : '')
        . '<p style="margin:0">Para comprar hoy, mira <a href="' . esc_url(home_url('/cupones/')) . '">los cupones vigentes</a> y <a href="' . esc_url(home_url('/ofertas/')) . '">las ofertas de hoy</a>.</p></section>';
}
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($d) {
    if (!is_singular('blog')) { return $d; } $r = uoryd_prom((int) get_queried_object_id()); if (!$r || $r['sig']) { return $d; }
    $f = max(array_column($r['fin'], 1)); $p = 'Ya terminó, el ' . uoryd_txt($f, $f) . '. '; $d = trim(html_entity_decode((string) $d, ENT_QUOTES, 'UTF-8')); $q = 155 - mb_strlen($p);
    if (mb_strlen($d) > $q) { $c = mb_substr($d, 0, $q - 1); $e = mb_strrpos($c, ' '); $d = rtrim(mb_substr($c, 0, $e ?: $q - 1), ' ,;:.') . '…'; } return $p . $d;
}, 34); }

/* 30 dic: no se verifica cada oferta a mano (lo dice /nosotros/), asi que tampoco se le promete eso a Google */
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($d) {
    return uoryd_off() || !is_page() ? $d : strtr((string) $d, array(', verificadas todos los días' => '', ', verificados todos los días' => ', nuevos cada día', ' verificados todos los días' => ' nuevos cada día', 'Ofertas verificadas,' => 'Ofertas,'));
}, 35); }
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($t) { return uoryd_off() ? $t : preg_replace('~\s*[|–-]\s*UltraOfertas México(\s*[|–-]\s*UltraOfertas México)\s*$~u', '$1', (string) $t) ?? $t; }, 35); }

/* ---------- 6. Cupones terminados y categorias (29 dic 2026) ---------- */
/* Fichas que son un cupon y ya terminaron (o tienen mas de 20 dias sin confirmar): la gente llega de Google buscando uno que sirva. */
function uoryd_cupon_info($id) {
    if (uoryd_off() || get_option('uoryd_cup_off') || get_post_type($id) !== 'post') { return null; }
    $n = html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8');
    if (!preg_match('~^[^\p{L}\d]*(?:mercado libre[^:]*:|[\p{L} ]{3,25}:)?\s*(?:cup[oó]n)~iu', $n)) { return null; }
    $fin = get_post_meta($id, 're_post_expired', true) === '1'; $dias = (int) ((time() - get_post_time('U', true, $id)) / DAY_IN_SECONDS);
    if (!$fin && $dias <= 20) { return null; }
    $t = get_the_terms($id, 'dealstore'); $t = $t && !is_wp_error($t) ? $t[0] : null; $d = get_post_time('Y-m-d', false, $id); $l = array();
    if ($t && function_exists('uocu_lista')) { $z = array($t->slug, sanitize_title(html_entity_decode($t->name, ENT_QUOTES, 'UTF-8')));
        foreach (uocu_lista() as $x) { if (in_array(sanitize_title($x['tienda']), $z, true) && stripos((string) $x['codigo'], 'bancari') === false) { $l[] = $x; } }
        usort($l, function ($a, $b) { return ($b['codigo'] !== '') - ($a['codigo'] !== ''); }); }
    return array('fin' => $fin, 'f' => uoryd_txt($d, $d), 's' => $t ? str_replace('Aliexpress', 'AliExpress', html_entity_decode($t->name, ENT_QUOTES, 'UTF-8')) : '', 'u' => $t ? get_term_link($t) : '', 'l' => $l);
}
function uoryd_cupon($id) {
    $i = uoryd_cupon_info($id); if (!$i) { return ''; } $n = count($i['l']); $s = esc_html($i['s']);
    $o = '<section class="uoryd-cupon" style="margin:0 0 20px;padding:16px 18px;border:1px solid #e3e8e3;border-radius:12px"><h2 style="margin-top:0">¿Sigue vigente este cupón?</h2><p>' . ($i['fin'] ? 'No, ya terminó. Lo publicamos el ' . esc_html($i['f']) . '.' : 'No lo tenemos confirmado: lo publicamos el ' . esc_html($i['f']) . '. Compruébalo en la tienda antes de comprar.');
    if ($n) { $o .= ' Hoy tenemos ' . ($n === 1 ? '1 cupón o promoción vigente' : $n . ' cupones y promociones vigentes') . ' de ' . $s . ($n > 6 ? '; estos son algunos' : '') . ':</p><ul>';
        foreach (array_slice($i['l'], 0, 6) as $x) { $v = substr((string) ($x['vence'] ?? ''), 0, 10); $o .= '<li>' . esc_html($x['titulo']) . ($x['codigo'] !== '' ? ': <strong>' . esc_html($x['codigo']) . '</strong>' : '') . (preg_match('~^\d{4}-\d\d-\d\d$~', $v) ? ', vence el ' . esc_html(uoryd_txt($v, $v)) : '') . '</li>'; }
        $o .= '</ul><p><a href="' . esc_url(home_url('/cupones/')) . '">Ver condiciones y todos los cupones</a>' . ($i['u'] && !is_wp_error($i['u']) ? ' · <a href="' . esc_url($i['u']) . '">Ofertas de ' . $s . '</a>' : '') . '</p>'; }
    else { $o .= ' Los que sí tenemos vigentes hoy están en <a href="' . esc_url(home_url('/cupones/')) . '">la lista de cupones</a>.</p>'; }
    return $o . '</section>';
}
/* Lo publicado en la categoria (y sus subcategorias) en 30 dias, o en 90 si hay menos de 5. Se guarda 3 horas. */
function uoryd_cat($t) {
    static $m = array(); $k = 'uoryd_cat3_' . (int) $t->term_id; if (isset($m[$k])) { return $m[$k]; } $r = get_transient($k); if (is_array($r)) { return $m[$k] = $r; }
    global $wpdb; $r = array('n' => 0, 'd' => 30, 'u' => '', 'med' => 0, 's' => array());
    $ids = array_map('intval', array_merge(array($t->term_id), (array) get_term_children($t->term_id, 'category')));
    $de = "FROM {$wpdb->posts} p JOIN {$wpdb->term_relationships} r ON r.object_id = p.ID JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id = r.term_taxonomy_id AND x.taxonomy = 'category' AND x.term_id IN (" . implode(',', $ids) . ") WHERE p.post_type = 'post' AND p.post_status = 'publish' AND p.post_password = ''";
    $r['u'] = substr((string) $wpdb->get_var("SELECT MAX(p.post_date) $de"), 0, 10);
    $rep = function_exists('uoseo_repetidas') ? uoseo_repetidas() : array();
    foreach (array(30, 90) as $dd) {
    $r['d'] = $dd; $q = (array) $wpdb->get_results($wpdb->prepare("SELECT DISTINCT p.ID i, (SELECT v.meta_value FROM {$wpdb->postmeta} v WHERE v.post_id = p.ID AND v.meta_key = 'rehub_offer_product_price' LIMIT 1) p, (SELECT e.meta_value FROM {$wpdb->postmeta} e WHERE e.post_id = p.ID AND e.meta_key = 're_post_expired' LIMIT 1) x $de AND p.post_date > %s", wp_date('Y-m-d H:i:s', time() - $dd * DAY_IN_SECONDS)));
    $v = array(); $si = array();
    foreach ($q as $z) { if ((string) $z->x === '1' || isset($rep[(int) $z->i])) { continue; } $si[] = (int) $z->i; if (preg_match('~^\$?\s?(\d{1,3}(?:,\d{3})+|\d+)(\.\d{1,2})?$~', trim((string) $z->p), $y)) { $f = (float) str_replace(',', '', $y[1] . ($y[2] ?? '')); if ($f >= 10) { $v[] = $f; } } }
    if (count($si) >= 5) { break; }
    }
    $r['n'] = count($si); if (count($v) >= 8) { sort($v); $r['med'] = (int) ceil($v[(int) floor(count($v) / 2)]); }
    if ($si) { foreach ((array) $wpdb->get_results("SELECT x.term_id i, COUNT(*) c FROM {$wpdb->term_relationships} r JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id = r.term_taxonomy_id AND x.taxonomy = 'dealstore' WHERE r.object_id IN (" . implode(',', $si) . ") GROUP BY 1 ORDER BY 2 DESC LIMIT 4") as $z) { $s = get_term((int) $z->i, 'dealstore'); if ($s && !is_wp_error($s)) { $r['s'][] = array(str_replace('Aliexpress', 'AliExpress', html_entity_decode($s->name, ENT_QUOTES, 'UTF-8')), get_term_link($s), (int) $z->c); } } }
    set_transient($k, $r, 3 * HOUR_IN_SECONDS); return $m[$k] = $r;
}
function uoryd_cat_term() { if (uoryd_off() || get_option('uoryd_cat_off') || is_admin() || !is_category()) { return null; } $q = get_queried_object(); return $q instanceof WP_Term ? $q : null; }
function uoryd_lista($l) { $u = array_pop($l); return $l ? implode(', ', $l) . (preg_match('~^(?:<a[^>]*>)?h?i(?!e)~i', $u) ? ' e ' : ' y ') . $u : (string) $u; }
function uoryd_cat_txt($t, $r, $link) {
    $n = html_entity_decode($t->name, ENT_QUOTES, 'UTF-8'); $e = function ($x) use ($link) { return $link ? esc_html($x) : $x; };
    if (!$r['n']) { return $r['u'] ? 'Hoy no tenemos ofertas recientes de ' . $e($n) . '. La más reciente es del ' . $e(uoryd_txt($r['u'], $r['u'])) . ': confirma el precio en la tienda.' : ''; }
    $s = array(); foreach ($r['s'] as $x) { $s[] = $link ? (is_wp_error($x[1]) ? $e($x[0]) : '<a href="' . esc_url($x[1]) . '">' . $e($x[0]) . '</a>') . ($r['n'] > 2 ? ' (' . number_format($x[2]) . ')' : '') : $x[0]; }
    return 'Tenemos ' . ($r['n'] === 1 ? '1 oferta' : number_format($r['n']) . ' ofertas') . ' de ' . $e($n) . ($r['n'] === 1 ? ' publicada' : ' publicadas') . ' en los últimos ' . $r['d'] . ' días' . ($s ? ($link && array_sum(array_column($r['s'], 2)) < $r['n'] ? ', sobre todo de ' : ', de ') . uoryd_lista($s) : '') . '.' . ($r['med'] ? ' La mitad cuesta $' . number_format($r['med']) . ' o menos.' : '') . ($link && $r['u'] ? ' La más reciente es del ' . $e(uoryd_txt($r['u'], $r['u'])) . '.' : '');
}
/* Textos guardados con fechas de 2026 que ya pasaron. No cambia lo guardado, solo lo que se muestra. */
function uoryd_pasado($h) {
    return strtr((string) $h, array('Del 13 al 16 de noviembre de 2026' => 'En 2026 fue del 13 al 17 de noviembre', 'Del 25 de mayo al 2 de junio de 2026' => 'En 2026 fue del 25 de mayo al 2 de junio', 'A mediados de junio de 2026' => 'En 2026 fue a mediados de junio',
        'El Buen Fin 2026' => 'El Buen Fin', 'Hot Sale México 2026' => 'Hot Sale México', 'Amazon Prime Day 2026' => 'Amazon Prime Day', 'Cupones verificados' => 'Cupones vigentes'));
}
add_filter('term_description', function ($h, $id = 0, $tax = '') {
    if (uoryd_off() || get_option('uoryd_cat_off') || is_admin() || !did_action('wp_body_open')) { return $h; }
    if (is_tax('dealstore')) { return uoryd_pasado($h); }
    if (!is_category()) { return $h; }
    return preg_replace('~(Fechas clave de ofertas [^<]{3,80}?) 2026~u', '$1', uoryd_pasado($h)) ?? $h;
}, 101, 3);
/* El resumen va bajo el titular (el h1 lo pone el 808 en ese mismo sitio): el texto largo de la categoria se ve despues de las ofertas */
add_filter('single_cat_title', function ($h) {
    if (strpos((string) $h, '<h1') !== 0 || is_paged() || !($t = uoryd_cat_term())) { return $h; }
    $x = uoryd_cat_txt($t, uoryd_cat($t), true); if ($x === '') { return $h; }
    if (($t->slug === 'juguetes-y-ninos' || ($t->parent && ($q = get_category($t->parent)) && !is_wp_error($q) && $q->slug === 'juguetes-y-ninos')) && ($u = uoryd_reyes()) !== '') { $x .= ' Para el 6 de enero, mira <a href="' . esc_url($u) . '">los regalos de Reyes por edad y precio</a>.'; }
    return $h . '<p class="uoryd-cat" style="font-size:15px;font-weight:400;line-height:1.55;margin:8px 0 0;text-transform:none;letter-spacing:0">' . str_replace('<a ', '<a style="color:#1d4ed8;text-decoration:underline" ', $x) . '</p>';
}, 100);
/* Descripcion para Google de cada categoria con sus datos de hoy (antes la misma frase en todas) y el año al dia en los titulos */
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($d) {
    if (is_singular('post')) { $i = uoryd_cupon_info(get_queried_object_id()); if (!$i || !$i['fin']) { return $d; } $n = count($i['l']); return 'Este cupón' . ($i['s'] ? ' de ' . $i['s'] : '') . ' es del ' . $i['f'] . ' y ya terminó. ' . ($n > 1 ? 'Mira los ' . $n . ' cupones y promociones vigentes hoy, con sus condiciones.' : 'Mira los cupones que sí están vigentes hoy.'); }
    $t = uoryd_cat_term(); if (!$t) { return is_tax('dealstore') && !uoryd_off() ? str_replace('2026', current_time('Y'), (string) $d) : $d; }
    $r = uoryd_cat($t); if ($r['n'] < 3) { return 'Ofertas de ' . html_entity_decode($t->name, ENT_QUOTES, 'UTF-8') . ' en México: precios, cupones y tiendas donde las encontramos.' . ($r['u'] ? ' La más reciente es del ' . uoryd_txt($r['u'], $r['u']) . '.' : ''); }
    while (mb_strlen($c = uoryd_cat_txt($t, $r, false)) > 158 && $r['s']) { array_pop($r['s']); } return $c . (mb_strlen($c) < 105 ? ' Compara precios y cupones antes de comprar.' : '');
}, 32); }
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($t) { return !uoryd_off() && !get_option('uoryd_cat_off') && (is_front_page() || is_category() || is_tax('dealstore') || is_page(array('tiendas-afiliadas', 'categorias', 'cupones-amazon', 'ofertas', 'cupones', 'canales', 'cashback', 'viajes'))) ? preg_replace('~\b2026\b~', current_time('Y'), (string) $t) : $t; }, 28); }
/* /cupones/: titulo y descripcion con lo que hay hoy en la lista */
function uoryd_cupones_meta() {
    if (uoryd_off() || get_option('uoryd_cup_off') || !is_page('cupones') || !function_exists('uocu_lista')) { return null; }
    $l = uocu_lista(); $n = count($l); if ($n < 20) { return null; } $c = array(); foreach ($l as $x) { $c[$x['tienda']] = ($c[$x['tienda']] ?? 0) + 1; }
    $t = array_values(array_filter(array('Mercado Libre', 'Walmart', 'Amazon', 'SHEIN'), function ($x) use ($c) { return !empty($c[$x]); }));
    return array('t' => 'Cupones de descuento vigentes hoy en México, ' . wp_date('F Y', time(), new DateTimeZone('America/Mexico_City')), 'd' => $n . ' cupones y promociones vigentes hoy' . ($t ? ' de ' . uoryd_lista(array_merge($t, array('más tiendas'))) : '') . '. Busca tu tienda, copia el código y revisa sus condiciones.');
}
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($v) { $m = uoryd_cupones_meta(); return $m ? $m['t'] : $v; }, 33); }
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($v) { $m = uoryd_cupones_meta(); return $m ? $m['d'] : $v; }, 33); }
/* Paginas armadas por codigo que salian sin descripcion ni canonica. /gana-puntos/ y /mis-puntos/ son la misma */
add_action('wp_head', function () {
    if (uoryd_off() || is_singular() || is_front_page()) { return; }
    $p = trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/');
    $l = array('avisos' => array('avisos', 'Elige qué ofertas quieres que te avisemos: por palabra, categoría, tienda o descuento. Te llegan al celular, por Telegram o por correo, gratis.'),
        'mis-puntos' => array('mis-puntos', 'Sube de nivel en UltraOfertas México: puntos por publicar ofertas, comentar, entrar cada día e invitar amigos. Es gratis y sin comprar nada.'),
        'entrar' => array('entrar', 'Entra o crea tu cuenta gratis en UltraOfertas México para guardar ofertas, recibir avisos y participar en la comunidad.'));
    $l['gana-puntos'] = $l['mis-puntos']; if (!isset($l[$p])) { return; }
    echo '<link rel="canonical" href="' . esc_url(home_url('/' . $l[$p][0] . '/')) . '"><meta name="description" content="' . esc_attr($l[$p][1]) . '">' . "\n";
}, 3);
/* Texto guardado de algunas fichas viejas: fotos sin texto alternativo y un segundo titular principal */
add_filter('the_content', function ($h) {
    if (uoryd_off() || is_admin() || !is_singular('post')) { return $h; } $id = (int) get_queried_object_id(); if ((int) get_the_ID() !== $id) { return $h; }
    if (stripos($h, '<h1') !== false) { $h = preg_replace('~<(/?)h1\b~i', '<$1h2', $h) ?? $h; }
    if (stripos($h, '<img') === false) { return $h; } $a = esc_attr(html_entity_decode(wp_strip_all_tags(get_the_title($id)), ENT_QUOTES, 'UTF-8'));
    return preg_replace_callback('~<img\b[^>]*>~i', function ($m) use ($a) { if (preg_match('~\balt=(["\'])\s*\S.*?\1~s', $m[0])) { return $m[0]; } $x = preg_replace('~\salt=(["\'])\s*\1~', '', $m[0]); return '<img alt="' . $a . '"' . substr($x, 4); }, $h) ?? $h;
}, 5);

/* 2 ene 2027: otras ofertas de la misma marca en la misma categoria. Muchas fichas que Google enseña son viejas («refrigerador hisense» cae en un
   frigobar de agosto) y no llevaban a las de hoy. Cada lista se guarda 6 horas. Apagar solo esto: uoryd_marca_off = 1. */
function uoryd_marca_de($t) {
    $b = explode('|', 'Hisense|Samsung|Sony|LG|TCL|Toshiba|JBL|Bose|Soundcore|Anker|Logitech|Razer|HyperX|Corsair|ASUS|Acer|Dell|HP|Lenovo|Apple|Xiaomi|Motorola|Huawei|Honor|Oscal|Google|Garmin|Amazfit|Fitbit|Casio|Invicta|Fossil|Citizen|Seiko|Timex|DJI|GoPro|Insta360|Canon|Epson|Brother|Seagate|Kingston|Crucial|SanDisk|UGREEN|Baseus|TP-Link|Sonoff|PlayStation|Xbox|Nintendo|LEGO|Playmobil|Barbie|Hot Wheels|Funko|Hasbro|Mattel|Fisher-Price|Pokémon|Ninja|Shark|Oster|Chefman|Cuisinart|KitchenAid|Nespresso|Philips|T-fal|Hamilton Beach|Black+Decker|Midea|Whirlpool|Mabe|Bissell|iRobot|Dyson|Conair|Revlon|Remington|Braun|Stanley|Klein Tools|Bosch|Makita|DeWalt|Truper|Armaf|Carolina Herrera|Calvin Klein|Dolce & Gabbana|Giorgio Armani|Hugo Boss|Nautica|Lacoste|Guess|Steve Madden|Tommy Hilfiger|Michael Kors|Levi\'s|Adidas|Nike|Puma|Reebok|Skechers|Under Armour|New Balance|Huggies|Pampers|CeraVe|Eucerin|Nivea|L\'Oréal|RadioShack|Steren|Avera|Bluelander');
    $t = html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8'); $m = ''; $q = 999;
    foreach ($b as $x) { if (preg_match('~(?<![\p{L}\d])' . preg_quote($x, '~') . '(?![\p{L}\d])~iu', $t, $y, PREG_OFFSET_CAPTURE) && $y[0][1] < $q) { $q = $y[0][1]; $m = $x; } }
    return $m === '' || $q > 60 || preg_match('~\b(?:para|compatibles?|tipo|estilo|funda|case|mica|correa)\b~iu', substr($t, 0, $q)) ? '' : $m;
}
function uoryd_marca($id) {
    if (get_option('uoryd_marca_off')) { return ''; }
    $b = uoryd_marca_de(get_the_title($id)); $c = get_the_category($id); if ($b === '' || !$c) { return ''; } $c = $c[0];
    $k = 'uoryd_mk_' . md5($b . '|' . $c->term_id); $l = get_transient($k);
    if (!is_array($l)) {
        global $wpdb; $l = array(); $ya = array(); $no = function_exists('uoseo_repetidas') ? uoseo_repetidas() : array();
        $ids = array_map('intval', array_merge(array($c->term_id), (array) get_term_children($c->term_id, 'category')));
        $q = $wpdb->get_results($wpdb->prepare("SELECT DISTINCT p.ID, p.post_title, p.post_date FROM {$wpdb->posts} p JOIN {$wpdb->term_relationships} r ON r.object_id = p.ID JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id = r.term_taxonomy_id AND x.taxonomy = 'category' AND x.term_id IN (" . implode(',', $ids) . ") WHERE p.post_type = 'post' AND p.post_status = 'publish' AND p.post_password = '' AND p.post_date > %s AND p.post_title LIKE %s ORDER BY p.post_date DESC LIMIT 40", wp_date('Y-m-d', time() - 120 * DAY_IN_SECONDS), '%' . $wpdb->esc_like($b) . '%'));
        foreach ((array) $q as $p) {
            if (count($l) >= 7) { break; } $i = (int) $p->ID; $t = trim(html_entity_decode($p->post_title, ENT_QUOTES, 'UTF-8'));
            if (isset($no[$i]) || isset($ya[mb_strtolower($t)]) || uoryd_marca_de($t) !== $b || get_post_meta($i, 're_post_expired', true) === '1' || preg_match('~cup[oó]n|c[oó]digo~iu', $t)) { continue; }
            $v = trim(html_entity_decode((string) get_post_meta($i, 'rehub_offer_product_price', true), ENT_QUOTES, 'UTF-8')); if (!preg_match('~^\$?\s?(\d{1,3}(?:,\d{3})+|\d+)(\.\d{1,2})?(?:\s?MXN)?$~i', $v, $m)) { continue; } $v = (float) str_replace(',', '', $m[1] . ($m[2] ?? '')); if ($v < 20) { continue; }
            $s = get_the_terms($i, 'dealstore'); $ya[mb_strtolower($t)] = 1; $l[] = array($i, $t, $v, $s && !is_wp_error($s) ? html_entity_decode($s[0]->name, ENT_QUOTES, 'UTF-8') : '', substr($p->post_date, 0, 10));
        }
        set_transient($k, $l, 6 * HOUR_IN_SECONDS);
    }
    $a = (string) get_post_meta($id, '_uo_asin', true); $o = ''; $n = 0;
    foreach ($l as $x) { if ($x[0] === (int) $id || $n >= 5 || (strlen($a) === 10 && $a === (string) get_post_meta($x[0], '_uo_asin', true))) { continue; } $n++; $o .= '<li><a href="' . esc_url(get_permalink($x[0])) . '">' . esc_html($x[1]) . '</a>, $' . number_format($x[2], floor($x[2]) == $x[2] ? 0 : 2) . ($x[3] !== '' ? ' en ' . esc_html($x[3]) : '') . ' (' . esc_html(mb_strtolower(wp_date('j M', strtotime($x[4] . ' 12:00 UTC'), new DateTimeZone('UTC')))) . ')</li>'; }
    return $n < 2 ? '' : '<section class="uoryd-corta uoryd-marca"><h2>Más de ' . esc_html($b) . ' en ' . esc_html(html_entity_decode($c->name, ENT_QUOTES, 'UTF-8')) . '</h2><p>La fecha es del día en que se publicó cada oferta. El precio puede cambiar: confírmalo en la tienda.</p><ul>' . $o . '</ul></section>';
}
/* 2 ene 2027: titulo para Google de dos fichas que salen entre el lugar 9 y 11 con 0 clics, con las palabras que escribe la gente
   («controlador de ps5 para pc», 102 impresiones; «teclado musical radioshack», 75). El de la pagina no cambia. */
add_filter('wpseo_title', function ($t) { if (uoryd_off() || !is_singular('post')) { return $t; } $m = array(9378 => 'Control de PS5 para PC y Mac: controlador DualSense negro', 12187 => 'Teclado musical RadioShack: piano electrónico de 61 teclas'); return $m[(int) get_queried_object_id()] ?? $t; }, 31);

function uoryd_enlaces($id) {
    $l = array();
    $t = get_the_terms($id, 'dealstore');
    if ($t && !is_wp_error($t)) { $u = get_term_link($t[0]); if (!is_wp_error($u)) { $l[] = array($u, 'Ofertas y cupones de ' . $t[0]->name); } }
    $c = get_the_category($id);
    if ($c) { $u = get_category_link($c[0]); if ($u) { $l[] = array($u, 'Más ofertas de ' . $c[0]->name); } }
    $l[] = array(home_url('/faq-error-de-precio/'), '¿Qué es un error de precio?');
    $l[] = array(uoryd_url_datos(), '¿De verdad bajan los precios? Lo que medimos');
    foreach (array_reverse(uoryd_mismo($id)) as $x) { array_unshift($l, $x); }
    $o = '<nav class="uoryd-mas" aria-label="También te puede servir" style="margin:22px 0 8px;padding:14px 16px;border:1px solid #e3e8e3;border-radius:12px"><strong style="display:block;margin-bottom:6px">También te puede servir</strong><ul style="margin:0;padding-left:18px">';
    foreach ($l as $x) { $o .= '<li style="margin:4px 0"><a href="' . esc_url($x[0]) . '">' . esc_html($x[1]) . '</a></li>'; }
    return $o . '</ul></nav>';
}

function uoryd_faq($h) {
    $r = array(
        '[+] Errores de Precio' => '¿Cómo aprovechar un error de precio?',
        '[+] ' => '',
        'lo marcamos como posible error de precio y lo verificamos manualmente antes de publicarlo.' => 'lo marcamos como posible error de precio. No todos pasan por una revisión a mano, así que confirma el precio en la tienda antes de pagar.',
        'En UltraOfertas México verificamos cada error de precio antes de publicarlo, para que compres con confianza y evites sorpresas al recibir tu pedido.' => 'Dura poco: minutos u horas. La tienda puede corregirlo o cancelar el pedido, así que confirma el precio en la página de la tienda antes de pagar.',
        'Cuando detectamos un error de precio, lo publicamos de inmediato en UltraOfertas México junto con la evidencia del precio original.' => 'Cuando detectamos uno, lo publicamos en UltraOfertas México.',
    );
    $h = str_replace(array_keys($r), array_values($r), $h);
    $caja = '<div class="faq-intro"><h2 style="font-size:22px;margin:0 0 10px;color:#1a1c1e">¿Qué es un error de precio?</h2><p><strong>Un error de precio es un producto que una tienda publica por equivocación mucho más barato de lo que cuesta.</strong> Pasa por un descuento mal aplicado, una conversión de moneda o un número mal escrito.</p>';
    $h = preg_replace('~<div class="faq-intro">~', $caja, $h, 1);
    $links = '<p>Sigue por aquí: <a href="' . esc_url(home_url('/ofertas/')) . '">ofertas de hoy</a> · <a href="' . esc_url(home_url('/cupones/')) . '">cupones por tienda</a> · <a href="' . esc_url(uoryd_url_datos()) . '">qué tanto bajan los precios de verdad</a> · <a href="' . esc_url(home_url('/nosotros/')) . '">cómo revisamos las ofertas</a>.</p>';
    return preg_replace('~(</div>\s*<!-- Categoría destacada)~u', $links . '$1', $h, 1);
}

function uoryd_nosotros($h) {
    $r = array(
        'No publicamos una oferta sin antes verificar que el descuento sea real y que el historial de precio respalde el ahorro que anunciamos.' => 'Cuando tenemos historial de precio del producto, lo usamos para comparar. Cuando no lo tenemos, el descuento que ves es el que marca la tienda.',
        'en UltraOfertas México verificamos manualmente cada error de precio y cada cupón de descuento antes de publicarlo.' => 'en UltraOfertas México explicamos de dónde sale cada oferta y qué revisamos. Lo tienes más abajo, sin letra chica.',
        'errores de precio verificados.' => 'errores de precio.',
        'cupones verificados y descuentos' => 'cupones y descuentos',
    );
    $h = str_replace(array_keys($r), array_values($r), $h);
    $p = 'margin:0 0 14px;color:#4a5a63;font-size:15.5px'; $t = 'font-size:26px;margin:26px 0 12px;color:#1a1c1e';
    $s = '<section id="como-revisamos" style="padding:10px 0 40px;background:#fff"><div class="about-container">'
        . '<h2 style="' . $t . '">¿Quién escribe en UltraOfertas?</h2><p style="' . $p . '">Publican el equipo de UltraOfertas México y los miembros registrados de la comunidad. Cada oferta muestra quién la publicó.</p>'
        . '<p style="' . $p . '">Parte del trabajo es automático. Hay programas que leen precios de las tiendas y crean ofertas. Los artículos del blog se preparan con ayuda de inteligencia artificial, y otro control automático revisa precios, fechas y fuentes antes de publicarlos.</p>'
        . '<h2 style="' . $t . '">¿Cómo revisamos las ofertas?</h2><ul style="' . $p . ';padding-left:20px"><li>Guardamos el precio de miles de productos varias veces por semana. Con ese historial vemos si una rebaja es real.</li><li>Si no tenemos historial, el precio «antes» es el que publica la tienda.</li><li>La comunidad vota y comenta. Así se nota rápido una oferta mala o vencida.</li><li>No revisamos cada oferta a mano y los precios cambian. Confirma siempre el precio en la tienda antes de pagar.</li></ul>'
        . '<h2 style="' . $t . '">¿Y si encuentras un error?</h2><p style="' . $p . '">Escríbenos desde <a href="' . esc_url(home_url('/contacto/')) . '">contacto</a> y lo corregimos. También puedes ver <a href="' . esc_url(uoryd_url_datos()) . '">nuestros datos de precios y cómo los medimos</a>.</p></div></section>';
    $n = 0; $q = preg_replace('~<(section|div) class="about-philosophy~', $s . '$0', $h, 1, $n);
    return $n ? $q : $h . $s;
}

/* ---------- 8. Paginas que ya no existen (31 dic 2026) ---------- */
/* Medido en el registro del servidor: unas 9,000 visitas al dia (casi todas de robots) caen en ofertas borradas, y la pagina decia
   «Page not found» en ingles y no ofrecia nada parecido. Sigue respondiendo 404: aqui no se adivina a donde mandar. */
function uoryd_404_on() { return !uoryd_off() && !get_option('uoryd_404_off'); }
/* Direccion de hoy para una vieja, sólo si es la misma cosa; vacio si no */
function uoryd_404_destino($p) {
    $m = array('ofertasrapidas' => 'ofertas', 'linktree' => 'canales'); if (isset($m[$p])) { return home_url('/' . $m[$p] . '/'); }
    if (strpos($p, 'secciones/') === 0) {
        foreach (array('laptops' => 'laptops', 'computo' => 'computadoras-y-computo', 'juegos-e-infantil' => 'juguetes-y-ninos', 'celulares' => 'celulares-telefonia', 'deportes' => 'deportes-y-aire-libre', 'herramientas' => 'herramientas-y-mejoras-el-hogar', 'ropa-de-hombre' => 'ropa-de-hombre') as $k => $c) {
            if (strpos($p, $k) !== false && ($t = get_term_by('slug', $c, 'category'))) { $u = get_term_link($t); return is_wp_error($u) ? '' : $u; } }
        return '';
    }
    if (preg_match('~^tiendasafiliadas/([a-z0-9-]+)$~', $p, $x)) {
        $a = array('amazon' => 'amazon_', 'mercado-libre' => 'mercadolibre', 'sephora' => 'sephora-mexico', 'xiaomi' => 'xiaomi-mexico', 'apple' => 'apple-mexico', 'ultraofertasmx' => 'ultraofertas-mx');
        if (isset($a[$x[1]]) && ($t = get_term_by('slug', $a[$x[1]], 'dealstore'))) { $u = get_term_link($t); return is_wp_error($u) ? '' : $u; }
        $b = array('claroshop' => 'claro-shop', 'gaia' => 'gaia-design', 'gandhi' => 'librerias-gandhi', 'high-street' => 'highstreet'); $q = get_page_by_path($b[$x[1]] ?? $x[1], OBJECT, 'cbtrkr_shop');
        return $q && $q->post_status === 'publish' ? (string) get_permalink($q) : '';
    }
    if (strpos($p, '/') !== false || strlen($p) < 16 || substr_count($p, '-') < 2 || !preg_match('~^[a-z0-9-]+$~', $p)) { return ''; }
    global $wpdb;
    /* direccion cortada donde empieza un simbolo raro (², ，, emoji): la completa sigue publicada */
    $l = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND post_name LIKE %s LIMIT 2", $wpdb->esc_like($p) . '\\%%'));
    if (count($l) === 1) { return (string) get_permalink((int) $l[0]); }
    /* la misma oferta publicada varias veces: queda la direccion sin el -2 */
    if (preg_match('~^(.{12,})-\d{1,2}$~', $p, $x) && ($q = get_page_by_path($x[1], OBJECT, 'post')) && $q->post_status === 'publish') { return (string) get_permalink($q); }
    return '';
}
/* Prioridad 20: despues de las secciones armadas por codigo, que hasta que pintan tambien cuentan como 404 */
add_action('template_redirect', function () {
    if (!is_404() || !uoryd_404_on() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') { return; }
    $p = strtolower(trim(rawurldecode((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH)), "/ ?\t"));
    $u = $p === '' ? '' : uoryd_404_destino($p); if ($u !== '') { wp_safe_redirect($u, 301, 'UltraOfertas'); exit; }
}, 20);
/* Palabras de la direccion contra los titulos de las 3,000 ofertas mas nuevas; las primeras palabras pesan el doble */
function uoryd_404_parecidas($p) {
    $s = basename(strtolower(remove_accents($p))); $no = explode(' ', 'para con sin por del los las una uno the and mas color negro blanco azul rojo gris rosa verde piezas pzas pieza pza pulgadas amazon walmart mercado libre mercadolibre coppel elektra sams club bodega aurrera soriana chedraui liverpool sears aliexpress temu shein oferta ofertas promocion cupon descuento compra gratis html php index page tag etiquetas original nuevo nueva');
    $w = array_slice(array_values(array_unique(array_filter(preg_split('~[^a-z0-9]+~', $s), function ($x) use ($no) { return strlen($x) > 2 && !ctype_digit($x) && !in_array($x, $no, true); }))), 0, 8); if (!$w) { return array(); }
    $i = get_transient('uoryd_404i');
    if (!is_array($i)) { global $wpdb; $i = array(); foreach ((array) $wpdb->get_results("SELECT p.ID, p.post_title FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 're_post_expired' AND m.meta_value = '1' WHERE p.post_type = 'post' AND p.post_status = 'publish' AND m.post_id IS NULL ORDER BY p.post_date DESC LIMIT 3000") as $r) { $i[(int) $r->ID] = ' ' . trim(preg_replace('~[^a-z0-9]+~', ' ', strtolower(remove_accents(html_entity_decode($r->post_title, ENT_QUOTES, 'UTF-8'))))) . ' '; } set_transient('uoryd_404i', $i, HOUR_IN_SECONDS); }
    $z = array(); foreach ($i as $id => $t) { $n = 0; foreach ($w as $k => $x) { if (($y = strpos($t, ' ' . $x)) !== false) { $n += ($k < 3 ? 2 : 1) + ($k < 2 && substr_count($t, ' ', 0, $y + 1) <= 3 ? 1 : 0); } } if ($n >= (count($w) === 1 ? 2 : 3)) { $z[$id] = $n; } }
    if ($z) { $x = max($z) - 1; $z = array_filter($z, function ($n) use ($x) { return $n >= $x; }); }
    $o = array_keys($z); usort($o, function ($a, $b) use ($z) { return $z[$b] <=> $z[$a] ?: $b <=> $a; }); return array_slice($o, 0, 6);
}
function uoryd_404_html() {
    $p = trim(rawurldecode((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH)), '/'); $l = strlen($p) > 300 || preg_match('~\.\w{2,5}$~', $p) ? array() : uoryd_404_parecidas($p); $e = 'esc_html'; $o = '';
    if ($l) { _prime_post_caches($l, true, true); $o .= '<h2>Ofertas parecidas publicadas hace poco</h2><ul class="uoryd-4l">'; foreach ($l as $id) { $v = trim((string) get_post_meta($id, 'rehub_offer_product_price', true)); $s = get_the_terms($id, 'dealstore'); $s = $s && !is_wp_error($s) ? html_entity_decode($s[0]->name, ENT_QUOTES, 'UTF-8') : ''; $d = get_post_time('Y-m-d', false, $id);
        $o .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . $e(html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8')) . '</a><span>' . $e(implode(' · ', array_filter(array(preg_match('~^\$?\d[\d,]*(\.\d+)?$~', $v) ? '$' . number_format($q = (float) str_replace(array('$', ','), '', $v), floor($q) == $q ? 0 : 2) : '', $s, uoryd_txt($d, $d))))) . '</span></li>'; } $o .= '</ul><p class="uoryd-4n">El precio es del día en que se publicó: confírmalo en la tienda.</p>'; }
    $cu = preg_match('~cup[oó]n|c[oó]digo|promoci~iu', $p); $k = array($cu ? array('/cupones/', 'Cupones vigentes hoy') : array('/ofertas/', 'Ofertas de hoy'), $cu ? array('/ofertas/', 'Ofertas de hoy') : array('/cupones/', 'Cupones vigentes'), array('/categorias/', 'Categorías'), array('/tiendas-con-cashback/', 'Tiendas con cashback'));
    $o .= '<nav class="uoryd-4k" aria-label="Sigue por aquí">'; foreach ($k as $x) { $o .= '<a href="' . esc_url(home_url($x[0])) . '">' . $x[1] . '</a>'; } $o .= '</nav>';
    return '<style>.errorpage{text-align:left!important}.errorpage>h2{display:none!important}.errorpage>.error-text{display:none!important}.uoryd-4t{font-size:28px;line-height:1.2;margin:0 0 8px}.uoryd-4p{font-size:16px;line-height:1.5;color:#444;margin:0 0 16px}.errorpage .uoryd-4 h2{font-size:20px!important;line-height:1.3!important;margin:24px 0 8px!important;padding:0!important;text-align:left!important}.errorpage .search-form{margin:0!important}.uoryd-4l{list-style:none!important;margin:0!important;padding:0!important}.uoryd-4l li{display:grid;gap:3px;padding:12px 0!important;margin:0!important;border-bottom:1px solid #e3e6ef;list-style:none!important}.uoryd-4l li:before{display:none!important}.uoryd-4l a{font-size:16px;font-weight:600;color:#12234A;line-height:1.35}.uoryd-4l span,.uoryd-4n{font-size:14px;color:#555}.uoryd-4n{margin:10px 0 0}.uoryd-4k{display:flex;flex-wrap:wrap;gap:10px;margin:22px 0}.uoryd-4k a{display:inline-flex;align-items:center;min-height:44px;padding:0 16px;border-radius:14px;background:#FFC928;color:#12234A;font-weight:600;font-size:15px}</style>'
        . '<div class="uoryd-4">' . $o . '</div>';
}
/* la plantilla 404 del tema pide el buscador justo despues de su mensaje: ahi va lo nuestro (el de la cabecera se deja igual). No se toca el tema */
add_filter('get_search_form', function ($h) { static $ya = 0; if ($ya || empty($GLOBALS['uoryd_4']) || !is_404() || !uoryd_404_on() || !did_action('wp_body_open')) { return $h; } $ya = 1;
    return '<h1 class="uoryd-4t">Esta página ya no está publicada</h1><p class="uoryd-4p">Las ofertas se acaban y las quitamos. Busca otra vez o mira lo que hay hoy.</p>' . $h . uoryd_404_html(); }, 50);
add_filter('gettext_rehub-theme', function ($t, $x) { if ($x === 'Houston, we have a problem.') { return is_404() && uoryd_404_on() ? '' : $t; } if ($x === 'The page you are looking for has not been found.' && is_404() && uoryd_404_on()) { $GLOBALS['uoryd_4'] = 1; return ''; } return $t; }, 20, 2);
foreach (array('wpseo_title', 'wpseo_opengraph_title') as $x) { add_filter($x, function ($t) { return is_404() && uoryd_404_on() ? 'Esta página ya no está publicada | UltraOfertas México' : $t; }, 99); }

/* ---------- 9. Secciones armadas por codigo: en el sitemap y con canonica (31 dic 2026) ---------- */
/* No son entradas de WordPress, asi que Yoast no las conoce. Entran sólo las que hoy abren y ellas mismas dejan indexar */
function uoryd_mapa() {
    $l = array(); $f = 'function_exists'; $si = function ($g) { return function_exists($g) && $g(); };
    if ($si('uogr_on') && $f('uogr_lista') && $f('uodi_css')) { $l[] = 'gratis'; foreach (array_keys(uogr_cat()) as $c) { if (count(uogr_lista($c)) >= 3) { $l[] = 'gratis/' . $c; } } }
    if ($si('uofl_on') && $f('uofl_tiendas') && $f('uodi_css')) { $l[] = 'folletos'; foreach (array_keys(uofl_tiendas()) as $c) { $l[] = 'folletos/' . $c; } }
    foreach (array('uobp_on' => 'buen-precio', 'uoca_on' => 'calendario', 'uocz_on' => 'cazadores', 'uobh_on' => 'balam', 'uorp_on' => 'reportar', 'uoso_on' => 'afiliados') as $g => $c) { if ($si($g)) { $l[] = $c; } }
    if ($si('uorm_on') && $f('uorm_lista') && uorm_lista()) { $l[] = 'remates'; }
    if ($si('uoeu_pub') && get_option('uoeu_sub') !== '1') { $l[] = 'usa'; }
    if ($f('uolista_html') && !get_option('uolista_off')) { $l[] = 'lista'; } if ($f('uotj_html') && !get_option('uotj_off')) { $l[] = 'tarjetas'; } if ($f('uoqr_html') && !get_option('uoqr_off')) { $l[] = 'que-le-regalo'; }
    if ($si('uodi_on') && $f('uodi_url')) { $l[] = 'discusiones'; foreach (get_posts(array('post_type' => 'uodi', 'post_status' => 'publish', 'numberposts' => 300, 'meta_key' => 'uodi_g', 'meta_value' => 1, 'meta_compare' => '>=', 'meta_type' => 'NUMERIC')) as $p) { $l[] = trim((string) wp_parse_url(uodi_url($p), PHP_URL_PATH), '/'); } }
    return $l;
}
add_filter('wpseo_sitemap_page_content', function ($x) {
    if (uoryd_off() || get_option('uoryd_mapa_off')) { return $x; }
    foreach (uoryd_mapa() as $p) { $x .= '<url><loc>' . esc_url(home_url('/' . $p . '/')) . '</loc></url>'; } return $x;
});
/* Remates de almacen: la pagina salia sin descripcion. Cuenta y mayor descuento, de la misma lista que se ve */
function uoryd_remates() {
    static $m = 0; if ($m !== 0) { return $m; } $m = null; if (uoryd_off() || get_option('uoryd_sec_off') || !is_page('remates-de-almacen') || !function_exists('uoua_lista')) { return $m; }
    $l = uoua_lista(); $n = count($l); $x = 0; foreach ($l as $q) { $x = max($x, (int) uoua_pct($q)); }
    return $m = array('t' => 'Remates de almacén de Amazon México: segunda mano y caja abierta', 'd' => $n >= 5 ? ($n >= 240 ? 'Más de ' . ($n - 1) : $n) . ' productos de segunda mano o con la caja abierta que vende Amazon México' . ($x >= 15 ? ', hasta ' . $x . ' % más baratos que nuevos' : ', más baratos que nuevos') . '. Cada uno dice su estado y su precio.' : 'Productos de segunda mano o con la caja abierta que vende Amazon México, más baratos que nuevos. Cada uno dice su estado y su precio.');
}
foreach (array('wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $x) { add_filter($x, function ($v) { $m = uoryd_remates(); return $m ? $m['t'] : $v; }, 36); }
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $x) { add_filter($x, function ($v) { $m = uoryd_remates(); return $m ? $m['d'] : $v; }, 36); }
/* Secciones por codigo (gratis, folletos, discusiones, remates, cerca...): ponen « | UltraOfertas» a mano aunque no quepa */
add_filter('pre_get_document_title', function ($t) {
    if (uoryd_off() || get_option('uoryd_sec_off') || mb_strlen(html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8')) <= 65) { return $t; } return preg_replace('~\s*\|\s*UltraOfertas$~u', '', (string) $t) ?? $t;
}, 120);
/* /lista/ y /tarjetas/ pintan su propia cabecera: la canonica va en la respuesta. Las listas y tarjetas de cada persona llevan noindex */
add_action('template_redirect', function () {
    if (uoryd_off() || headers_sent()) { return; } $p = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    if ($p === '/lista/' || $p === '/tarjetas/') { header('Link: <' . esc_url_raw(home_url($p)) . '>; rel="canonical"', false); }
}, -5);

/* Del 15 de diciembre al 6 de enero, los articulos de juguetes y Reyes y las categorias de juguetes enlazan a la pagina de Reyes, si esta publicada */
function uoryd_reyes() {
    static $u = null; if ($u !== null) { return $u; } $u = ''; $d = current_time('m-d'); if ($d > '01-06' && $d < '12-15') { return $u; }
    $p = get_page_by_path('reyes-magos'); return $u = $p && $p->post_status === 'publish' ? (string) get_permalink($p) : '';
}
add_filter('the_content', function ($h) {
    if (uoryd_off() || is_admin() || is_feed() || !is_singular('blog') || doing_action('wp_head')) { return $h; } $id = (int) get_queried_object_id(); if ((int) get_the_ID() !== $id || strpos((string) $h, 'uoryd-reyes') !== false) { return $h; }
    if (!preg_match('~\breyes\b|juguet|peques|niñ~iu', get_the_title($id)) || ($u = uoryd_reyes()) === '') { return $h; }
    return $h . '<p class="uoryd-reyes">¿Buscas el regalo de Reyes? Aquí están <a href="' . esc_url($u) . '">los regalos por edad y presupuesto</a>, con el último precio que vimos.</p>';
}, 45);

/* ---------- 4. Datos propios ---------- */
/* Medido el 24 dic 2026 sobre uopm_price_log (Amazon Mexico): 1,082 productos con 10+ dias de lectura antes del Buen Fin y 3+ dias
   en cada evento. Base = mediana del precio medio diario del 14 oct al 12 nov; evento = precio mas bajo leido en sus fechas. */
function uoryd_estudio() {
    return array('n' => 1082,
        'bf' => array('baja' => 58, 'baja10' => 44, 'baja20' => 23, 'igual' => 39, 'sube' => 3, 'tip' => 49),
        'bk' => array('baja' => 52, 'baja10' => 38, 'baja20' => 19, 'igual' => 39, 'sube' => 10, 'tip' => 46),
        'cmp' => array('bf' => 37, 'bk' => 21, 'eq' => 42), 'infl' => 92, 'dic' => array(573, 1052, 54));
}

function uoryd_calcula() {
    global $wpdb; $p = $wpdb->prefix;
    $f = $wpdb->get_results("SELECT s, COUNT(*) n, SUM(mx > mn * 1.01) c, SUM(mx > mn * 1.10) c10 FROM (SELECT t.store s, MIN(l.price) mn, MAX(l.price) mx, COUNT(DISTINCT DATE(l.checked_at)) dd, MAX(l.checked_at) ult
        FROM {$p}uopm_price_log l JOIN {$p}uopm_tracked_asins t ON t.asin = l.asin WHERE l.checked_at >= NOW() - INTERVAL 30 DAY AND l.price > 0 GROUP BY l.asin, t.store HAVING dd >= 5) x
        GROUP BY s HAVING n >= 100 AND SUM(ult >= NOW() - INTERVAL 5 DAY) >= n / 2 ORDER BY n DESC", ARRAY_A);
    if (!$f) { return false; }
    $tot = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$p}uopm_tracked_asins WHERE last_price > 0");
    update_option('uoryd_datos', array('f' => $f, 'tot' => $tot, 't' => current_time('Y-m-d')), false);
    return true;
}

add_shortcode('uoryd_datos', function () {
    $d = uoryd_estudio(); $v = get_option('uoryd_datos', array());
    $td = 'padding:10px 8px;border-bottom:1px solid #e3e8e3;text-align:left';
    $fila = function ($c, $th = 'td') use ($td) { $o = '<tr>'; foreach ($c as $x) { $o .= "<$th style=\"$td\">" . esc_html($x) . "</$th>"; } return $o . '</tr>'; };
    $tab = function ($cab, $fs) use ($fila) { return '<div style="overflow-x:auto;margin:14px 0"><table style="width:100%;border-collapse:collapse;font-size:15px"><thead>' . $fila($cab, 'th') . '</thead><tbody>' . implode('', array_map($fila, $fs)) . '</tbody></table></div>'; };
    $tienda = array('aliexpress' => 'AliExpress', 'amazon' => 'Amazon México');
    $o = '<div class="uoryd-datos" style="max-width:820px;margin:0 auto;padding:10px 16px 40px;line-height:1.65">'
        . '<p style="font-size:18px"><strong>Sí bajaron, pero no todos.</strong> En el Buen Fin 2026, ' . $d['bf']['baja'] . ' % de los productos que seguimos en Amazon México bajó al menos 5 %. En Black Friday fue ' . $d['bk']['baja'] . ' %. En los dos, ' . $d['bf']['igual'] . ' % casi no cambió.</p>'
        . '<p style="color:#667">Medido por UltraOfertas México con su propio historial de precios. Medición del 24 de diciembre de 2026 sobre ' . number_format($d['n']) . ' productos.</p>'
        . '<h2>¿En cuál bajaron más, Buen Fin o Black Friday?</h2><p>En el Buen Fin. ' . $d['cmp']['bf'] . ' % de los productos estuvo más barato en el Buen Fin, ' . $d['cmp']['bk'] . ' % en Black Friday y ' . $d['cmp']['eq'] . ' % llegó al mismo precio en ambos.</p>'
        . $tab(array('Comparado con su precio normal', 'Buen Fin (13–17 nov)', 'Black Friday a Cyber Monday (27–30 nov)'), array(
            array('Bajó 5 % o más', $d['bf']['baja'] . ' %', $d['bk']['baja'] . ' %'), array('Bajó 10 % o más', $d['bf']['baja10'] . ' %', $d['bk']['baja10'] . ' %'), array('Bajó 20 % o más', $d['bf']['baja20'] . ' %', $d['bk']['baja20'] . ' %'),
            array('Casi igual (menos de 5 % de cambio)', $d['bf']['igual'] . ' %', $d['bk']['igual'] . ' %'), array('Subió 5 % o más', $d['bf']['sube'] . ' %', $d['bk']['sube'] . ' %')))
        . '<h2>¿Suben los precios antes para fingir el descuento?</h2><p>En pocos casos. ' . $d['infl'] . ' de los ' . number_format($d['n']) . ' productos (8.5 %) subieron 5 % o más en la semana previa al Buen Fin. No sabemos el motivo de cada subida.</p>'
        . '<h2>¿Conviene esperar a diciembre?</h2><p>A veces. Del 1 al 15 de diciembre, ' . $d['dic'][2] . ' % de los productos volvió a estar al precio de Buen Fin o Black Friday, o más barato. Si se te pasó la oferta, vale la pena vigilar el precio.</p>';
    if (!empty($v['f'])) {
        $fs = array();
        foreach ($v['f'] as $x) { $s = isset($tienda[$x['s']]) ? $tienda[$x['s']] : $x['s']; $fs[] = array($s, number_format((int) $x['n']), round(100 * $x['c'] / $x['n']) . ' %', round(100 * $x['c10'] / $x['n']) . ' %'); }
        $o .= '<h2>¿Cuánto se mueven los precios en cada tienda?</h2><p>Productos con al menos 5 días de lectura en los últimos 30 días. Actualizado el ' . esc_html(uoryd_txt($v['t'], $v['t'])) . '.</p>'
            . $tab(array('Tienda', 'Productos', 'Cambiaron de precio', 'Se movieron más de 10 %'), $fs) . '<p style="color:#667">Hoy guardamos el precio de ' . number_format((int) $v['tot']) . ' productos en total. En AliExpress, parte del movimiento puede venir del tipo de cambio.</p>';
    }
    $o .= '<h2>¿Cómo lo medimos?</h2><ul><li><strong>Precio normal:</strong> la mediana del precio diario entre el 14 de octubre y el 12 de noviembre de 2026. La mayoría de esas lecturas empieza el 27 de octubre.</li><li><strong>Precio del evento:</strong> el más bajo que leímos en esas fechas.</li><li><strong>Productos:</strong> los que tenían 10 días o más de lectura antes del Buen Fin y 3 o más en cada evento.</li></ul>'
        . '<h2>¿Qué no dicen estos datos?</h2><ul><li>El estudio es solo de Amazon México y de los productos que seguimos. No representa a toda la tienda ni a otras tiendas.</li><li>Usar el precio más bajo del evento favorece a las rebajas. Con el precio típico de esos días, bajó 5 % o más el ' . $d['bf']['tip'] . ' % en el Buen Fin y el ' . $d['bk']['tip'] . ' % en Black Friday.</li><li>No incluye cupones, promociones bancarias ni costo de envío.</li><li>En las otras tiendas empezamos a guardar precios en diciembre de 2026, sobre todo de productos que aparecen en sus páginas de ofertas.</li></ul>'
        . '<p>Puedes citar estos datos mencionando a UltraOfertas México y enlazando esta página.</p>'
        . '<p>Sigue por aquí: <a href="' . esc_url(home_url('/ofertas/')) . '">ofertas de hoy</a> · <a href="' . esc_url(home_url('/el-buen-fin/')) . '">El Buen Fin</a> · <a href="' . esc_url(home_url('/black-friday/')) . '">Black Friday</a> · <a href="' . esc_url(home_url('/faq-error-de-precio/')) . '">qué es un error de precio</a> · <a href="' . esc_url(home_url('/nosotros/')) . '">cómo revisamos las ofertas</a>.</p></div>';
    return $o;
});

/* ---------- Vigia diario ---------- */
add_action('init', function () {
    if (!wp_next_scheduled('uoryd_dia')) { wp_schedule_event(strtotime('tomorrow 09:25 UTC'), 'daily', 'uoryd_dia'); } /* 04:25 de Cancun */
});
add_action('uoryd_dia', function () { if (!uoryd_off()) { uoryd_calcula(); uoryd_vigia(); } });

function uoryd_vigia() {
    $q = get_posts(array('post_type' => 'blog', 'post_status' => 'publish', 'numberposts' => 40, 'date_query' => array(array('after' => '2 days ago'))));
    $m = array();
    foreach ($q as $p) {
        $f = array(); $h = $p->post_content;
        if (stripos($h, 'En resumen') === false && mb_strlen($p->post_excerpt) < 60) { $f[] = 'sin respuesta al inicio'; }
        if (!preg_match('~<h[23][^>]*>[^<]*¿~u', $h)) { $f[] = 'sin subtítulo en forma de pregunta'; }
        if (!preg_match('~href="(https://ultraofertas\.mx)?/~', $h)) { $f[] = 'sin enlace interno'; }
        if ($f) { $m[$p->ID] = implode(', ', $f); }
    }
    $r = array('t' => current_time('mysql'), 'revisados' => count($q), 'fallan' => $m);
    update_option('uoryd_vigia', $r, false);
    return $r;
}

add_action('wp_ajax_uoryd', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    wp_send_json(array('ok' => true, 'off' => uoryd_off(), 'vigia' => get_option('uoryd_vigia'), 'datos' => get_option('uoryd_datos'), 'prox' => wp_next_scheduled('uoryd_dia')));
});
