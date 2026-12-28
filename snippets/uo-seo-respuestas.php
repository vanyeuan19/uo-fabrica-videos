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
 * Escotilla: opcion uoryd_off = 1.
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
    if (is_singular('post') && strpos($h, 'uoryd-mas') === false) { return $h . uoryd_corta($id) . uoryd_enlaces($id); }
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
