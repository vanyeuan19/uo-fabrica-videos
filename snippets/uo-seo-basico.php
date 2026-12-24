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
function uoseo_desc_segura($id) {
    $d = uoseo_desc_auto($id); if ($d !== '' || !in_array(get_post_type($id), array('post', 'blog'), true)) { return $d; }
    $t = trim(html_entity_decode(wp_strip_all_tags(get_the_title($id)), ENT_QUOTES, 'UTF-8')); if ($t === '') { return ''; }
    if (mb_strlen($t) > 85) { $t = rtrim(mb_substr($t, 0, 84)) . '…'; }
    return $t . (get_post_type($id) === 'post' ? ': precio, descuento y en qué tienda comprarlo. Revísalo en UltraOfertas México.' : '. Léelo completo en el blog de UltraOfertas México.');
}
add_filter('wpseo_title', function ($t) {
    if (get_option('uoseo_basico_off') || !is_singular(array('post', 'blog')) || mb_strlen(html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8')) <= 62) { return $t; }
    $c = preg_replace('~\s*(?:-|–|\||&#8211;|&#45;)\s*UltraOfertas México\s*$~u', '', (string) $t); return $c ? $c : $t;
}, 20);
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
    if (trim((string) $d) !== '' || get_option('uoseo_basico_off') || !is_singular(array('post', 'blog', 'page', 'cbtrkr_shop')) || is_front_page()) { return $d; }
    static $m = array(); $id = get_queried_object_id(); if (!isset($m[$id])) { $m[$id] = uoseo_desc_segura($id); }
    return $m[$id] !== '' ? $m[$id] : $d;
}, 20);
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
