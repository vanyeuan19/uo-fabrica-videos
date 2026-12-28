/**
 * UO-CRON-FIEL v1.0 (27 dic 2026, Claude) · La agenda de tareas se lee siempre de la base de datos.
 * Problema: la agenda (opción «cron») viaja dentro del paquete de opciones que se guarda en Redis. Un proceso largo que guarda cualquier otra
 * opción devolvía a Redis su copia vieja, y la hora de las tareas «no avanzaba»: uopm_watch_ev se repetía en cada vuelta y ocupaba el único
 * lugar de trabajo pesado del turnero (502), así que la revisión de precios llevaba una hora esperando.
 * Arreglo: al pedir la agenda se lee la fila de la base (una consulta por clave única, con copia de 1 s en web y 0,2 s en consola).
 * Escotilla: uocf_off=1.
 */
if (!function_exists('uocf_lee')) {
function uocf_lee($pre) {
    static $c = null, $t = 0; global $wpdb;
    if ($pre === '__olvida') { $c = null; $t = 0; return null; }
    if ($pre !== false || !empty($GLOBALS['uocf_no'])) { return $pre; }
    $ah = microtime(true); $vida = (PHP_SAPI === 'cli' || wp_doing_cron()) ? 0.2 : 1;
    if ($c !== null && $ah - $t < $vida) { return $c; }
    $v = $wpdb->get_var("SELECT option_value FROM {$wpdb->options} WHERE option_name='cron' LIMIT 1");
    $v = is_string($v) && $v !== '' ? maybe_unserialize($v) : null; if (!is_array($v) || !$v) { return $pre; }
    $c = $v; $t = $ah; return $v;
}
if (!get_option('uocf_off')) {
    add_filter('pre_option_cron', 'uocf_lee', 5);
    foreach (array('update_option_cron', 'add_option_cron', 'delete_option_cron') as $h) { add_action($h, function () { uocf_lee('__olvida'); }, 0); }
}
}
