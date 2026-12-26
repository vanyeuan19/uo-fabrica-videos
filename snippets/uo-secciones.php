/**
 * UO-SECCIONES v1.0 (26 dic 2026) · Cada nota del blog va firmada por su sección, como equipo UltraOfertas (Sergio, 26 dic: «todas van a ir firmadas con equipo UltraOfertas y se les asigna el nombre de las áreas»).
 * No son autores inventados: son áreas del equipo. La sección sale sola de la categoría de la nota; se puede fijar a mano con el campo _uobs_sec. La usa el 545 en la cabecera del artículo. Apagar: opción uobs_off=1 (vuelve a decir «Equipo UltraOfertas»).
 */
if (!function_exists('uobs_sec')) {
function uobs_lista() { return array('cazador' => 'Cazador de Ofertas', 'viajes' => 'Viajes UltraOfertas', 'radar' => 'Radar de Precios', 'laboratorio' => 'Laboratorio UltraOfertas', 'cuponera' => 'Cuponera UltraOfertas', 'regalos' => 'Ideas de Regalo', 'ahorro' => 'Ahorro en Casa'); }
function uobs_clave($id) {
    $l = uobs_lista(); $m = (string) get_post_meta($id, '_uobs_sec', true); if (isset($l[$m])) { return $m; }
    $t = mb_strtolower(get_the_title($id)); if (preg_match('/m[ií]nimo hist[oó]rico|error de precio|baj[oó] de precio|historial de precio/u', $t)) { return 'radar'; }
    $c = wp_get_post_terms($id, 'blog_category', array('fields' => 'names')); $c = is_array($c) ? $c : array();
    foreach (array('Viajes' => 'viajes', 'Promos bancarias' => 'cuponera', 'Regalos' => 'regalos', 'Reseñas' => 'laboratorio', 'Guías de compra' => 'laboratorio', 'Por menos de…' => 'cazador', 'Eventos' => 'cazador', 'Gaming' => 'cazador', 'Tecnología' => 'cazador', 'Súper y despensa' => 'ahorro', 'Hogar y cocina' => 'ahorro', 'Noticias de ahorro' => 'ahorro') as $n => $k) { if (in_array($n, $c, true)) { return $k; } }
    return 'cazador';
}
function uobs_sec($id) { return get_option('uobs_off') === '1' ? 'Equipo UltraOfertas' : uobs_lista()[uobs_clave($id)] . ', equipo UltraOfertas'; }
}
