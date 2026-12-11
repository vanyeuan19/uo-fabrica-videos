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
