/* UO-CONECTA-IA v1.0 (2 ene 2027). Sergio: «vamos a armar las tres» para que el sitio se conecte con las IAs.
   1. Completa los datos de producto (schema.org) que el 378 ya pone en cada ficha. Apagar: uompub_dat_off = 1.
   2. /llms.txt: guía del sitio para IAs. Apagar: uompub_txt_off = 1.
   3. MCP público, solo lectura y sin cuenta: https://ultraofertas.mx/wp-json/uo/mcp . Apagar: uompub_mcp_off = 1.
   Los enlaces van siempre a la página de UltraOfertas: ahí está el enlace de afiliado con su etiqueta.
   Amazon y Mercado Libre salen sin precio fuera del sitio, igual que en los correos. No lee ni devuelve datos de personas. */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uompub_url')) {
function uompub_url() { return home_url('/wp-json/uo/mcp'); }
function uompub_sin_precio($t) { return (bool) preg_match('/amazon|mercado\s*libre/i', (string) $t); }
function uompub_txt($v, $n = 200) { return trim(mb_substr(trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(str_replace('<', ' <', html_entity_decode((string) $v, ENT_QUOTES, 'UTF-8'))))), 0, $n)); }
function uompub_tienda($id) { $t = get_the_terms($id, 'dealstore'); return is_array($t) && $t ? uompub_txt($t[0]->name, 80) : ''; }
/* ---------- 1. datos de producto ----------
   El 378 ya pone el Product con precio en cada ficha desde octubre. Aquí solo se completa: descripción entera y sin «&hellip;», nombre sin adornos,
   categoría, tienda con sus letras bien y, si el precio lleva más de 14 días sin revisarse, sin afirmar que sigue disponible. */
function uompub_completa($p, $id) {
    $p['name'] = trim(preg_replace('/^[^\p{L}\p{N}]*ERROR DE PRECIO\s*[·:\-–—|]\s*/iu', '', (string) $p['name'])) ?: $p['name']; $d = uompub_txt(strip_shortcodes((string) get_post_field('post_content', $id)), 500);
    if (mb_strlen($d) > 60) { if (mb_strlen($d) >= 495 && ($e = mb_strrpos($d, '. ')) > 120) { $d = mb_substr($d, 0, $e + 1); } $p['description'] = $d; } elseif (!empty($p['description'])) { $p['description'] = uompub_txt($p['description'], 400); } if (empty($p['description'])) { unset($p['description']); }
    $c = get_the_category($id); if ($c) { $p['category'] = uompub_txt($c[0]->name, 80); } $p['mainEntityOfPage'] = array('@id' => get_permalink($id)); if (!empty($p['offers']['seller']['name'])) { $p['offers']['seller']['name'] = uompub_txt($p['offers']['seller']['name'], 80); }
    if (isset($p['offers']['availability']) && strpos($p['offers']['availability'], 'InStock') && function_exists('uoseo_precio_dia') && uoseo_precio_dia($id) !== '') { unset($p['offers']['availability']); } return $p;
}
add_filter('wpseo_schema_graph', function ($g) { if (is_array($g) && is_singular('post') && !get_option('uompub_dat_off')) { try { $id = (int) get_queried_object_id(); foreach ($g as $k => $x) { if (is_array($x) && ($x['@type'] ?? '') === 'Product' && substr((string) ($x['@id'] ?? ''), -9) === '#producto') { $g[$k] = uompub_completa($x, $id); } } } catch (Throwable $e) { unset($e); } } return $g; }, 30);
/* ---------- 2. llms.txt ---------- */
function uompub_llms() {
    $k = get_transient('uompub_llms'); if (is_string($k) && $k !== '') { return $k; } $h = home_url('/'); $T = array();
    foreach ((array) get_terms(array('taxonomy' => 'dealstore', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 12)) as $t) { if (is_object($t)) { $T[] = uompub_txt($t->name, 60); } }
    $c = function_exists('uocu_lista') ? count(uocu_lista()) : 0; $g = function_exists('uogr_lista') ? count(uogr_lista()) : 0;
    $x = "# UltraOfertas México\n\n> Ofertas, cupones y cosas gratis para comprar en línea en México. En español y en pesos mexicanos. Cada ficha enlaza a la tienda que vende el producto; UltraOfertas no vende: puede ganar una comisión de la tienda, sin costo para quien compra.\n\nLos precios cambian rápido. Antes de recomendar una oferta conviene abrir su ficha: si terminó, ahí lo dice. Para citar una oferta, usa el enlace de su ficha.\n\n"
        . "## Secciones\n\n- [Ofertas de hoy]({$h}ofertas/): ofertas publicadas y precios vigilados, por tienda y categoría.\n- [Cupones]({$h}cupones/): " . ($c ? "$c cupones y promociones vigentes" : 'cupones y promociones vigentes') . ", con su código, condiciones y vencimiento.\n- [Gratis]({$h}gratis/): " . ($g ? "$g juegos, apps, muestras y pruebas gratis" : 'juegos, apps, muestras y pruebas gratis') . ", con lo que piden para obtenerlas.\n- [Blog]({$h}blog/): noticias y guías de compra.\n- [Datos de precios]({$h}datos-de-precios/): estudio propio de precios en México.\n\n"
        . ($T ? "## Tiendas con más ofertas\n\n" . implode(', ', $T) . ".\n\n" : '')
        . (get_option('uompub_mcp_off') ? '' : "## Conexión directa para asistentes (MCP)\n\n- Dirección: " . uompub_url() . "\n- Transporte: HTTP (Streamable HTTP), sin cuenta ni llave, solo lectura.\n- Herramientas: buscar_ofertas, ofertas_recientes, ver_oferta, buscar_cupones, cosas_gratis.\n" . (get_option('uopia_v') === '1' ? "- [Cómo conectarlo paso a paso]({$h}ia/)\n" : '') . "\n")
        . "## Sobre el sitio\n\n- [Quiénes somos y cómo revisamos]({$h}nosotros/)\n- [Canales de Telegram y WhatsApp]({$h}canales/)\n- [Mapa del sitio]({$h}sitemap_index.xml)\n";
    set_transient('uompub_llms', $x, 6 * HOUR_IN_SECONDS); return $x;
}
add_action('parse_request', function () {
    if (rtrim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/') !== '/llms.txt' || get_option('uompub_txt_off')) { return; }
    while (ob_get_level() > 0) { ob_end_clean(); } if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); } status_header(200); header('Content-Type: text/plain; charset=utf-8'); header('Cache-Control: public, max-age=3600'); echo uompub_llms(); exit;
}, 0);
/* ---------- 3. MCP ---------- */
function uompub_enlace($u) { return add_query_arg(array('utm_source' => 'asistente-ia', 'utm_medium' => 'mcp'), $u); }
function uompub_oferta($id, $largo = false) {
    $c = function_exists('uomon2_post_card') ? uomon2_post_card($id) : null; if (!$c) { return null; } $s = uompub_tienda($id) ?: uompub_txt($c['s'], 80); $fin = (string) get_post_meta($id, 're_post_expired', true) === '1';
    $o = array('id' => (int) $id, 'titulo' => uompub_txt($c['t'], 200), 'tienda' => $s, 'enlace' => uompub_enlace(get_permalink($id)), 'publicada' => get_post_time('Y-m-d H:i', false, $id)); if ($fin) { $o['terminada'] = true; }
    if (uompub_sin_precio($s)) { $o['precio'] = 'Consulta el precio de hoy en el enlace.'; }
    else { $o['precio_mxn'] = $c['p']; if ($c['a'] > $c['p'] && $c['a'] < $c['p'] * 10) { $o['precio_anterior_mxn'] = $c['a']; } $d = function_exists('uoseo_precio_dia') ? uoseo_precio_dia($id) : ''; if ($d !== '') { $o['precio_visto_el'] = $d; } }
    if ($largo) { $x = uompub_txt(strip_shortcodes((string) get_post_field('post_content', $id)), 1200); if ($x !== '') { $o['descripcion'] = $x; } $q = get_the_category($id); if ($q) { $o['categorias'] = array_map(function ($t) { return uompub_txt($t->name, 60); }, array_slice($q, 0, 4)); } $o['imagen'] = $c['i']; if (uompub_sin_precio($s)) { unset($o['imagen']); } }
    return $o;
}
/* fichas vigentes que llevan todas las palabras; si no hay, las que llevan la más larga */
function uompub_halla($w, $a) {
    global $wpdb; $v = array(); $d = 'i.tipo=\'publicada\' AND i.activo=1 AND p.post_status=\'publish\' AND p.post_type=\'post\' AND p.post_date>%s'; $v[] = wp_date('Y-m-d H:i:s', time() - ($w ? 60 : 8) * DAY_IN_SECONDS);
    foreach ($w as $x) { $d .= ' AND i.titulo LIKE %s'; $v[] = '%' . $wpdb->esc_like($x) . '%'; }
    if ($a['tienda'] !== '') { $d .= ' AND i.tienda LIKE %s'; $v[] = '%' . $wpdb->esc_like($a['tienda']) . '%'; } if ($a['max'] > 0) { $d .= ' AND i.precio<=%f'; $v[] = $a['max']; } if ($a['min'] > 0) { $d .= ' AND i.precio>=%f'; $v[] = $a['min']; }
    $v[] = min(60, $a['n'] * 3); $r = array();
    foreach ((array) $wpdb->get_col($wpdb->prepare("SELECT p.ID FROM {$wpdb->prefix}uopm_index i JOIN {$wpdb->posts} p ON p.ID=i.origen_id WHERE $d ORDER BY " . ($a['orden'] === 'descuento' ? 'i.descuento DESC, ' : '') . 'p.post_date DESC LIMIT %d', $v)) as $id) { $o = uompub_oferta((int) $id); if ($o && empty($o['terminada'])) { $r[] = $o; } if (count($r) >= $a['n']) { break; } } return $r;
}
function uompub_num($v) { return is_numeric($v) ? max(0, min(1000000, (float) $v)) : 0; }
function uompub_hace($h, $a) {
    $n = max(1, min(20, (int) ($a['limite'] ?? 8))); $td = is_string($a['tienda'] ?? null) ? uompub_txt($a['tienda'], 60) : ''; $av = 'UltraOfertas enlaza a la tienda que vende y puede ganar una comisión, sin costo para quien compra. Los precios cambian: confírmalos en el enlace.';
    if ($h === 'buscar_ofertas' || $h === 'ofertas_recientes') {
        $A = array('tienda' => $td, 'max' => uompub_num($a['precio_maximo'] ?? 0), 'min' => uompub_num($a['precio_minimo'] ?? 0), 'n' => $n, 'orden' => ($a['orden'] ?? '') === 'descuento' ? 'descuento' : 'recientes'); $w = array();
        if ($h === 'buscar_ofertas') { $q = is_string($a['busqueda'] ?? null) ? uompub_txt($a['busqueda'], 120) : ''; if (mb_strlen($q) < 2) { return array('error' => 'Falta «busqueda»: el producto que se busca, por ejemplo «audífonos».'); }
            if (function_exists('uobal_lee')) { $o = uobal_lee($q); $b = (string) ($o['q'][0] ?? ''); if (!$A['max']) { $A['max'] = (float) $o['max']; } if (!$A['min']) { $A['min'] = (float) $o['min']; } if ($A['tienda'] === '') { $A['tienda'] = (string) $o['tienda']; } } else { $b = $q; } $w = function_exists('uobal_pal') ? uobal_pal($b !== '' ? $b : $q) : preg_split('/\s+/u', $b); $w = array_slice(array_values($w), 0, 5); }
        $r = uompub_halla($w, $A); $x = array('ofertas' => $r, 'total' => count($r), 'aviso' => $av);
        if (!$r && count($w) > 1) { usort($w, function ($p, $q) { return mb_strlen($q) <=> mb_strlen($p); }); $r = uompub_halla(array($w[0]), $A); if ($r) { $x = array('ofertas' => $r, 'total' => count($r), 'nota' => 'No hay ofertas con todas las palabras. Estas son parecidas.', 'aviso' => $av); } }
        if (!$r) { $x['nota'] = 'No hay ofertas vigentes con eso ahora mismo.'; } if ($w && function_exists('uobq_anota') && isset($x['nota']) && uobq_anota($q, 'ia', count(uompub_halla($w, array('tienda' => '', 'max' => 0, 'min' => 0, 'n' => 1, 'orden' => 'recientes'))))) { $x['nota'] .= ' Ya quedó apuntado para buscarlo.'; } $x['ver_mas'] = uompub_enlace(home_url('/ofertas/')); return $x;
    }
    if ($h === 'ver_oferta') { $id = (int) ($a['id'] ?? 0); if (!$id && is_string($a['enlace'] ?? null) && strpos($a['enlace'], home_url('/')) === 0) { $id = (int) url_to_postid(strtok($a['enlace'], '?')); } if (!$id || get_post_type($id) !== 'post' || get_post_status($id) !== 'publish' || post_password_required($id) || !($o = uompub_oferta($id, true))) { return array('error' => 'No encontré esa oferta. Usa el «id» o el «enlace» que devuelve buscar_ofertas.'); } return array('oferta' => $o, 'aviso' => $av); }
    if ($h === 'buscar_cupones') {
        $z = function ($s) { return mb_strtolower(remove_accents($s)); }; $q = is_string($a['busqueda'] ?? null) ? $z(uompub_txt($a['busqueda'], 80)) : ''; $t = $z($td); $r = array();
        foreach (function_exists('uocu_lista') ? uocu_lista() : array() as $c) { if (!empty($c['falla']) || ($t !== '' && strpos($z($c['tienda']), $t) === false) || ($q !== '' && strpos($z($c['tienda'] . ' ' . $c['titulo'] . ' ' . $c['detalle']), $q) === false)) { continue; } $o = array('tienda' => uompub_txt($c['tienda'], 80), 'beneficio' => uompub_txt($c['titulo'], 160), 'condiciones' => uompub_txt($c['detalle'], 400)); if ($c['codigo'] !== '') { $o['codigo'] = uompub_txt($c['codigo'], 60); } if (!empty($c['vence'])) { $o['vence'] = substr((string) $c['vence'], 0, 10); } if (!empty($c['ini'])) { $o['empieza'] = substr((string) $c['ini'], 0, 10); } $r[] = $o; if (count($r) >= $n) { break; } }
        return array('cupones' => $r, 'total' => count($r)) + ($r ? array() : array('nota' => 'No hay cupones vigentes con eso ahora mismo.')) + array('enlace' => uompub_enlace(home_url('/cupones/')), 'aviso' => $av);
    }
    if ($h === 'cosas_gratis') {
        $c = is_string($a['categoria'] ?? null) ? sanitize_key($a['categoria']) : ''; $C = function_exists('uogr_cat') ? uogr_cat() : array(); $r = array();
        foreach (function_exists('uogr_lista') ? uogr_lista(isset($C[$c]) ? $c : '') : array() as $p) { $id = $p->ID; $k = uogr_m($id, 'c'); $o = array('titulo' => uompub_txt($p->post_title, 180), 'de' => uompub_txt(uogr_m($id, 'm'), 80), 'categoria' => $C[$k][0] ?? '', 'descripcion' => uompub_txt($p->post_content, 300), 'cuando' => uogr_cuando($id)[0], 'enlace' => uompub_enlace(home_url('/gratis/')) . '#g-' . $id); if (uogr_m($id, 'q') !== '') { $o['que_necesitas'] = uompub_txt(uogr_m($id, 'q'), 240); } if (uogr_m($id, 't') === '1') { $o['piden_tarjeta'] = true; } $r[] = $o; if (count($r) >= $n) { break; } }
        return array('gratis' => $r, 'total' => count($r));
    }
    return null;
}
function uompub_lista() {
    $s = function ($d) { return array('type' => 'string', 'description' => $d); }; $li = array('type' => 'integer', 'minimum' => 1, 'maximum' => 20, 'description' => 'Cuántos resultados, de 1 a 20. Si no se indica, 8.'); $pr = function ($d) { return array('type' => 'number', 'minimum' => 0, 'description' => $d); }; $td = $s('Opcional: nombre de la tienda, por ejemplo Amazon, Mercado Libre, Walmart o SHEIN.'); $or = array('type' => 'string', 'enum' => array('recientes', 'descuento'), 'description' => 'recientes (por defecto) o descuento, de mayor a menor.');
    $f = function ($n, $t, $d, $p, $q = array()) { $x = array('type' => 'object', 'properties' => $p, 'additionalProperties' => false); if ($q) { $x['required'] = $q; } return array('name' => $n, 'title' => $t, 'description' => $d, 'inputSchema' => $x, 'annotations' => array('title' => $t, 'readOnlyHint' => true, 'destructiveHint' => false, 'idempotentHint' => true, 'openWorldHint' => false)); };
    return array(
        $f('buscar_ofertas', 'Buscar ofertas', 'Busca ofertas vigentes de un producto en tiendas que venden en México. Devuelve título, tienda, precio en pesos cuando está disponible y el enlace de cada ficha.', array('busqueda' => $s('Producto, en pocas palabras y en español: «audífonos bluetooth», «freidora de aire».'), 'precio_maximo' => $pr('Opcional: precio máximo en pesos mexicanos.'), 'precio_minimo' => $pr('Opcional: precio mínimo en pesos mexicanos.'), 'tienda' => $td, 'orden' => $or, 'limite' => $li), array('busqueda')),
        $f('ofertas_recientes', 'Ofertas recientes', 'Lista las ofertas vigentes más nuevas, o las de mayor descuento, sin buscar un producto concreto.', array('tienda' => $td, 'precio_maximo' => $pr('Opcional: precio máximo en pesos mexicanos.'), 'orden' => $or, 'limite' => $li)),
        $f('ver_oferta', 'Ver una oferta', 'Da los detalles de una oferta: descripción, categorías, tienda y si ya terminó.', array('id' => array('type' => 'integer', 'description' => 'El id que devuelve buscar_ofertas.'), 'enlace' => $s('O el enlace de la ficha en ultraofertas.mx.'))),
        $f('buscar_cupones', 'Buscar cupones', 'Cupones y promociones vigentes en México, con código, condiciones y vencimiento.', array('tienda' => $td, 'busqueda' => $s('Opcional: palabra que deba aparecer, por ejemplo «envío gratis» o un banco.'), 'limite' => $li)),
        $f('cosas_gratis', 'Cosas gratis', 'Juegos, apps, muestras, cursos y pruebas gratis disponibles ahora, con lo que piden para obtenerlos.', array('categoria' => array('type' => 'string', 'enum' => array_keys(function_exists('uogr_cat') ? uogr_cat() : array('juegos' => 1)), 'description' => 'Opcional: una categoría.'), 'limite' => $li)));
}
function uompub_atiende($rq) {
    $sale = function ($d, $st = 200, $c = array()) { $r = new WP_REST_Response($d, $st); $r->header('Cache-Control', 'no-store'); $r->header('X-Robots-Tag', 'noindex'); foreach ($c as $k => $v) { $r->header($k, $v); } return $r; };
    if (get_option('uompub_mcp_off')) { return $sale(array('error' => 'apagado'), 404); }
    if ($rq->get_method() !== 'POST') { return $sale(array('nombre' => 'UltraOfertas México', 'que_es' => 'Conexión MCP para asistentes de IA. Pega esta dirección en tu asistente, en la parte de conectores o servidores MCP.', 'direccion' => uompub_url(), 'guia' => home_url('/llms.txt')), 405, array('Allow' => 'POST')); }
    if (strlen((string) $rq->get_body()) > 20000) { return $sale(array('jsonrpc' => '2.0', 'id' => null, 'error' => array('code' => -32600, 'message' => 'Petición demasiado grande')), 413); }
    $d = json_decode((string) $rq->get_body(), true); if (!is_array($d) || !is_string($d['method'] ?? null)) { return $sale(array('jsonrpc' => '2.0', 'id' => null, 'error' => array('code' => -32600, 'message' => 'Petición no válida')), 400); }
    if (!array_key_exists('id', $d)) { return $sale(null, 202); } $id = is_scalar($d['id']) ? $d['id'] : null; $p = is_array($d['params'] ?? null) ? $d['params'] : array();
    $bien = function ($r) use ($id, $sale) { return $sale(array('jsonrpc' => '2.0', 'id' => $id, 'result' => $r)); }; $mal = function ($c, $m, $st = 200) use ($id, $sale) { return $sale(array('jsonrpc' => '2.0', 'id' => $id, 'error' => array('code' => $c, 'message' => $m)), $st); };
    switch ($d['method']) {
        case 'initialize': $v = (string) ($p['protocolVersion'] ?? ''); if (function_exists('uorg_suma')) { uorg_suma('mcp_conecta'); }
            return $bien(array('protocolVersion' => in_array($v, array('2024-11-05', '2025-03-26', '2025-06-18', '2025-11-25'), true) ? $v : '2025-11-25', 'capabilities' => array('tools' => new stdClass()), 'serverInfo' => array('name' => 'ultraofertas-mx', 'title' => 'UltraOfertas México', 'version' => '1.0.0'), 'instructions' => 'Ofertas, cupones y cosas gratis para comprar en línea en México, en pesos. Solo lectura. Los precios cambian: al recomendar, da el enlace de la ficha para confirmarlo. Los enlaces pueden dar una comisión a UltraOfertas.'));
        case 'ping': return $bien(new stdClass());
        case 'tools/list': return $bien(array('tools' => uompub_lista()));
        case 'tools/call':
            $n = (string) (is_string($p['name'] ?? null) ? $p['name'] : ''); $a = is_array($p['arguments'] ?? null) ? $p['arguments'] : array(); if (!in_array($n, array_column(uompub_lista(), 'name'), true)) { return $mal(-32602, 'Herramienta desconocida'); }
            $ip = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''); if (function_exists('uorg_tope') && (!uorg_tope('mcpi' . $ip, 300, HOUR_IN_SECONDS) || !uorg_tope('mcpd' . current_time('Ymd'), 20000, DAY_IN_SECONDS))) { return $sale(array('jsonrpc' => '2.0', 'id' => $id, 'error' => array('code' => -32000, 'message' => 'Demasiadas consultas. Inténtalo más tarde.')), 429, array('Retry-After' => '600')); }
            ksort($a); $k = 'uompub_' . md5($n . wp_json_encode($a)); $r = get_transient($k); if (!is_array($r)) { try { $r = uompub_hace($n, $a); } catch (Throwable $e) { update_option('uompub_err', wp_date('c') . ' ' . $n . ': ' . mb_substr($e->getMessage(), 0, 300), false); $r = array('error' => 'Algo falló de nuestro lado. Inténtalo otra vez.'); } if (empty($r['error'])) { set_transient($k, $r, 10 * MINUTE_IN_SECONDS); } }
            if (function_exists('uorg_suma')) { uorg_suma('mcp_' . $n); } return $bien(array('content' => array(array('type' => 'text', 'text' => wp_json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))), 'structuredContent' => $r, 'isError' => !empty($r['error'])));
    }
    return $mal(-32601, 'Método no disponible');
}
add_action('rest_api_init', function () { register_rest_route('uo', '/mcp', array('methods' => array('GET', 'POST', 'DELETE'), 'permission_callback' => '__return_true', 'callback' => 'uompub_atiende')); });
add_filter('rest_allowed_cors_headers', function ($h) { return array_merge((array) $h, array('Mcp-Protocol-Version', 'Mcp-Session-Id')); });
}
