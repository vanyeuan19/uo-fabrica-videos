/*
 * UO-VIGIA · Revisiones y resumen del lunes en el servidor (v1.0)
 * 28 dic 2026, sesion claude-28dic-tareas. Sergio: pasar al servidor las tareas programadas de Claude que se puedan, sin
 * depender de su computadora ni de la app. Sustituye a: vigia diario por conector, sonda de lentitud, recordatorio de
 * Soicos de los lunes y revision semanal del canal de Telegram. Solo lee, avisa y escribe en la biblioteca: no cambia nada.
 * - Cada hora, dentro del vigilante (407, filtro uovigilante_alarmas): paginas clave, correos de clientes sin atender,
 *   administradores, intentos de entrada, lentitud, atraso de tareas y reels que dejaron de salir. El 407 manda el correo.
 * - Cada dia, desde las 13:41: una linea con los numeros en areas/vigia/AAAA-MM.md.
 * - Lunes, desde las 9:00: un correo con la semana (canal, clics, reels, servidor, Soicos) y su entrada en
 *   areas/crecimiento/plan-campanas.md.
 * No crea tareas nuevas: cuelga de uovigilante_ev. Escotilla: uovm_off = 1.
 * Ver sin mandar: admin-ajax.php?action=uovm&op=semana   Estado: op=estado
 */
if (!defined('ABSPATH')) { return; }

function uovm_est($k = null, $v = null) {
    $e = get_option('uovm_estado'); $e = is_array($e) ? $e : array();
    if ($k === null) { return $e; }
    if (func_num_args() === 1) { return isset($e[$k]) ? $e[$k] : null; }
    $e[$k] = $v; update_option('uovm_estado', $e, false); return $v;
}
function uovm_mediana($a) { $a = array_values(array_map('floatval', (array) $a)); sort($a); $n = count($a); return $n ? ($n % 2 ? $a[($n - 1) / 2] : ($a[$n / 2 - 1] + $a[$n / 2]) / 2) : 0; }

/* Correos de personas o marcas que siguen sin respuesta. Solo recuento: el contenido viene de terceros. */
function uovm_correos() {
    global $wpdb; $t = $wpdb->prefix . 'uo_correos';
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) !== $t) { return 0; }
    $ahora = current_time('timestamp');
    return (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE estado = 'listo' AND cat IN ('cliente_paquete','marca_publicidad','afiliado') AND fecha < %s AND fecha > %s",
        date('Y-m-d H:i:s', $ahora - DAY_IN_SECONDS), date('Y-m-d H:i:s', $ahora - 14 * DAY_IN_SECONDS)));
}
function uovm_lentas() {
    $d = get_option('uosalud_dias'); $d = is_array($d) ? $d : array(); ksort($d);
    $hoy = current_time('Y-m-d'); unset($d[$hoy]);
    $ayer = date('Y-m-d', current_time('timestamp') - DAY_IN_SECONDS);
    $prev = $d; unset($prev[$ayer]); $prev = array_slice($prev, -14, null, true);
    $v = get_option('uosalud_cron'); $s = array();
    foreach ((array) $v as $x) { if (is_array($x) && isset($x['s'])) { $s[] = (float) $x['s']; } }
    return array('ayer' => isset($d[$ayer]) ? (int) $d[$ayer] : 0, 'normal' => (int) uovm_mediana($prev), 'semana' => (int) round(array_sum(array_slice($d, -7)) / 7), 'antes' => (int) round(array_sum(array_slice($d, -14, 7)) / 7), 'vuelta_max' => $s ? max($s) : 0, 'vuelta_media' => $s ? round(array_sum($s) / count($s), 1) : 0);
}
function uovm_atraso() {
    $peor = 0; $cual = '';
    foreach ((array) _get_cron_array() as $ts => $g) { $a = time() - (int) $ts; if ($a > $peor) { $peor = $a; $cual = (string) key((array) $g); } }
    return array((int) round($peor / 60), $cual);
}
function uovm_reels_ultimo() {
    global $wpdb; $t = $wpdb->prefix . 'uofv_met'; $o = array();
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) !== $t) { return $o; }
    foreach ((array) $wpdb->get_results("SELECT red, MAX(creado) u FROM $t GROUP BY red", ARRAY_A) as $x) { $o[$x['red']] = (int) $x['u']; }
    return $o;
}
/* Paginas clave: se piden cada 3 horas y solo alarman si fallan dos veces seguidas. */
function uovm_paginas($forzar = false) {
    $p = uovm_est('paginas'); $p = is_array($p) ? $p : array('t' => 0, 'mal' => array());
    if ((!$forzar && time() - (int) $p['t'] < 3 * HOUR_IN_SECONDS) || !function_exists('uomcp_ejecutar')) { return $p; }
    try { $r = uomcp_ejecutar('paginas_clave', array()); } catch (Throwable $e) { return $p; }
    $mal = array();
    foreach ((array) (isset($r['paginas']) ? $r['paginas'] : array()) as $x) {
        if (!isset($x['st']) || (int) $x['st'] === 200) { continue; }
        $mal[$x['ruta']] = array('st' => (int) $x['st'], 'n' => isset($p['mal'][$x['ruta']]) ? (int) $p['mal'][$x['ruta']]['n'] + 1 : 1);
    }
    return uovm_est('paginas', array('t' => time(), 'mal' => $mal));
}

add_filter('uovigilante_alarmas', function ($al, $d = array()) {
    if (get_option('uovm_off') || !is_array($al)) { return $al; }
    global $wpdb;
    try {
        $p = uovm_paginas();
        foreach ((array) $p['mal'] as $ruta => $x) { if ($x['n'] >= 2) { $al['pag_' . sanitize_key($ruta)] = 'La página ' . $ruta . ' no responde bien (código ' . $x['st'] . ') en dos revisiones seguidas.'; } }
        $n = uovm_correos();
        if ($n) { $al['correo'] = 'Hay ' . $n . ' correo(s) de marcas, clientes o afiliados con más de 24 h sin atender.'; }
        $u = count_users(); $adm = isset($u['avail_roles']['administrator']) ? (int) $u['avail_roles']['administrator'] : 0; $antes = uovm_est('admins');
        if ($antes === null) { uovm_est('admins', $adm); } elseif ($adm > (int) $antes) { $al['admins'] = 'Hay ' . $adm . ' administradores y antes había ' . (int) $antes . '. Si no agregaste a nadie, revísalo ya.'; } elseif ($adm < (int) $antes) { uovm_est('admins', $adm); }
        $t = $wpdb->prefix . 'wflogins';
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $t)) === $t) {
            $f = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE ctime > %d AND fail = 1", time() - DAY_IN_SECONDS));
            if ($f > 500) { $al['ataque'] = 'Hubo ' . $f . ' intentos fallidos de entrar al panel en 24 h.'; }
        }
        $l = uovm_lentas();
        if ($l['ayer'] > 1500 && $l['normal'] > 0 && $l['ayer'] > 2 * $l['normal']) { $al['lentitud'] = 'Ayer hubo ' . $l['ayer'] . ' peticiones de más de 8 segundos; lo normal son unas ' . $l['normal'] . '.'; }
        if ($l['vuelta_media'] > 200) { $al['vueltas'] = 'Las tareas del servidor tardan ' . $l['vuelta_media'] . ' s por vuelta de media.'; }
        list($min, $cual) = uovm_atraso();
        if ($min > 90) { $al['atraso'] = 'Hay tareas del servidor con ' . $min . ' minutos de atraso (la peor: ' . $cual . ').'; }
        foreach (uovm_reels_ultimo() as $red => $ts) { if ($ts && time() - $ts > 30 * HOUR_IN_SECONDS) { $al['reels_' . $red] = 'No sale ningún reel en ' . ($red === 'ig' ? 'Instagram' : 'Facebook') . ' desde hace ' . round((time() - $ts) / HOUR_IN_SECONDS) . ' horas.'; } }
    } catch (Throwable $e) { uovm_est('error', current_time('mysql') . ' ' . mb_substr($e->getMessage(), 0, 160)); }
    return $al;
}, 10, 2);

/* ---------- La semana ---------- */
function uovm_clics($ini, $fin) {
    global $wpdb; $t = $wpdb->prefix . 'uo_clics'; $o = array();
    foreach ((array) $wpdb->get_results($wpdb->prepare("SELECT red, COUNT(*) n FROM $t WHERE dia >= %s AND dia <= %s GROUP BY red ORDER BY n DESC", $ini, $fin), ARRAY_A) as $x) { $o[$x['red'] !== '' ? $x['red'] : 'otra'] = (int) $x['n']; }
    return $o;
}
function uovm_cambio($a, $b) { return $b > 0 ? sprintf('%+d %%', round(100 * ($a - $b) / $b)) : 'sin dato anterior'; }
function uovm_canal() {
    $h = get_option('uocre_hist'); $h = is_array($h) ? $h : array(); ksort($h);
    $ts = current_time('timestamp');
    $en = function ($dias) use ($h, $ts) { $f = date('Y-m-d', $ts - $dias * DAY_IN_SECONDS); $v = null; foreach ($h as $d => $n) { if ($d <= $f) { $v = (int) $n; } } return $v; };
    $a = $en(0); $b = $en(7); $c = $en(14);
    $ca = array();
    foreach ((array) get_option('uocre_clics') as $k => $dd) { $s = 0; foreach ((array) $dd as $d => $n) { if ($d > date('Y-m-d', $ts - 7 * DAY_IN_SECONDS)) { $s += (int) $n; } } if ($s) { $ca[$k] = $s; } }
    arsort($ca);
    $pc = $a && $b ? round(100 * ($a - $b) / $b, 2) : null; $pc2 = $b && $c ? round(100 * ($b - $c) / $c, 2) : null;
    return array('ahora' => $a, 'antes' => $b, 'pct' => $pc, 'pct_prev' => $pc2, 'clics' => $ca, 'dos_mal' => $pc !== null && $pc2 !== null && $pc < 3 && $pc2 < 3);
}
function uovm_semana() {
    global $wpdb; $ts = current_time('timestamp'); $f = function ($d) use ($ts) { return date('Y-m-d', $ts - $d * DAY_IN_SECONDS); };
    $a = uovm_clics($f(7), $f(1)); $b = uovm_clics($f(14), $f(8));
    $top = (array) $wpdb->get_results($wpdb->prepare("SELECT post_id, COUNT(*) n FROM {$wpdb->prefix}uo_clics WHERE dia >= %s AND dia <= %s AND post_id > 0 GROUP BY post_id ORDER BY n DESC LIMIT 25", $f(7), $f(1)), ARRAY_A);
    $of = array(); foreach ($top as $x) { if (count($of) < 5 && get_post_type((int) $x['post_id']) === 'post') { $of[] = array(html_entity_decode(get_the_title((int) $x['post_id']), ENT_QUOTES), (int) $x['n']); } }
    $re = array();
    if (function_exists('uofvm_grupos')) { foreach (uofvm_grupos(14) as $x) { if ((int) $x['n'] >= 5 && in_array($x['dim'], array('formato', 'franja'), true) && $x['val'] !== 'sin dato') { $re[$x['red']][$x['dim']][] = array($x['val'], (int) $x['n'], (float) $x['vistas_media'], (float) $x['seg_medio']); } } }
    $pub = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND post_date >= %s AND post_date < %s", $f(7), $f(0)));
    $inf = array(); if (function_exists('uomcp_ejecutar')) { try { $inf = uomcp_ejecutar('infraestructura', array()); } catch (Throwable $e) { $inf = array(); } }
    $e = get_option('uovigilante_estado');
    return array('ini' => $f(7), 'fin' => $f(1), 'clics' => $a, 'clics_antes' => $b, 'ofertas' => $of, 'canal' => uovm_canal(), 'reels' => $re, 'publicadas' => $pub, 'lentas' => uovm_lentas(), 'correos' => uovm_correos(),
        'plugins' => count((array) (isset($inf['actualizaciones']['plugins']) ? $inf['actualizaciones']['plugins'] : array())), 'bd_mb' => isset($inf['bd_mb']) ? (int) $inf['bd_mb'] : 0, 'alarmas' => array_values(array_map(function ($x) { return $x['txt']; }, (array) (isset($e['alarmas']) ? $e['alarmas'] : array()))));
}
function uovm_html($s) {
    $h = function ($t) { return '<h2 style="font-size:17px;margin:26px 0 6px;color:#0f172a">' . $t . '</h2>'; };
    $fila = function ($c) { $o = '<tr>'; foreach ($c as $i => $x) { $o .= '<td style="padding:7px 0;border-bottom:1px solid #e5e7eb;' . ($i ? 'text-align:right;padding-left:12px;white-space:nowrap' : '') . '">' . esc_html($x) . '</td>'; } return $o . '</tr>'; };
    $tab = function ($f) { return '<table style="width:100%;border-collapse:collapse;font-size:15px">' . implode('', $f) . '</table>'; };
    $ta = array_sum($s['clics']); $tb = array_sum($s['clics_antes']); $c = $s['canal'];
    $o = '<div style="font:16px/1.5 -apple-system,Segoe UI,Roboto,Arial,sans-serif;color:#1f2937;max-width:600px;margin:0 auto;padding:20px"><h1 style="font-size:22px;margin:0">Tu semana en UltraOfertas</h1><p style="margin:4px 0 0;color:#64748b">Del ' . esc_html(date_i18n('j \d\e F', strtotime($s['ini']))) . ' al ' . esc_html(date_i18n('j \d\e F', strtotime($s['fin']))) . '</p>';
    $o .= $h('Clics a tiendas: ' . number_format($ta) . ' (' . uovm_cambio($ta, $tb) . ')');
    $f = array($fila(array('Red', 'Esta semana', 'La anterior'))); foreach (array_slice($s['clics'], 0, 6, true) as $k => $n) { $f[] = $fila(array(ucfirst($k), $n, isset($s['clics_antes'][$k]) ? $s['clics_antes'][$k] : 0)); } $o .= $tab($f);
    if ($s['ofertas']) { $f = array(); foreach ($s['ofertas'] as $x) { $f[] = $fila(array(mb_strimwidth($x[0], 0, 62, '…'), $x[1])); } $o .= $h('Las ofertas con más clics') . $tab($f); }
    $o .= $h('Canal de Telegram: ' . number_format((int) $c['ahora']) . ' suscriptores');
    $o .= '<p style="margin:0">Cambio en la semana: ' . sprintf('%+d', (int) $c['ahora'] - (int) $c['antes']) . '. La meta es crecer 3 % por semana.' . ($c['clics'] ? ' Clics hacia el canal: ' . esc_html(implode(', ', array_map(function ($k, $n) { return $k . ' ' . $n; }, array_keys($c['clics']), $c['clics']))) . '.' : ' Nadie llegó al canal desde nuestros enlaces.') . ($c['dos_mal'] ? ' <b>Van dos semanas o más sin llegar a la meta: toca cambiar de estrategia.</b>' : '') . '</p>';
    foreach (array('ig' => 'Instagram', 'fb' => 'Facebook') as $r => $nom) {
        if (empty($s['reels'][$r]['formato'])) { continue; }
        $nf = array('oferta' => 'Una oferta', 'top4' => 'Top 4', 'duelo' => 'Duelo', 'largo' => 'Video largo', 'calc' => 'Calculadora'); $f = array($fila(array('Tipo de reel', 'Videos', 'Vistas de media')));
        foreach ($s['reels'][$r]['formato'] as $x) { $f[] = $fila(array(isset($nf[$x[0]]) ? $nf[$x[0]] : ucfirst($x[0]), $x[1], round($x[2]))); }
        $fr = isset($s['reels'][$r]['franja'][0]) ? $s['reels'][$r]['franja'][0] : null;
        $o .= $h('Reels en ' . $nom . ', últimos 14 días') . $tab($f) . ($fr ? '<p style="margin:6px 0 0;color:#64748b">Mejor horario: ' . esc_html(str_replace('manana', 'mañana', $fr[0])) . ', con ' . round($fr[2]) . ' vistas de media.</p>' : '');
    }
    $l = $s['lentas'];
    $o .= $h('El sitio') . $tab(array($fila(array('Ofertas publicadas', $s['publicadas'])), $fila(array('Peticiones lentas al día (antes)', $l['semana'] . ' (' . $l['antes'] . ')')), $fila(array('Plugins por actualizar', $s['plugins'])), $fila(array('Correos de marcas sin atender', $s['correos']))));
    if ($s['alarmas']) { $o .= '<p style="margin:10px 0 0"><b>Avisos abiertos:</b></p><ul style="margin:4px 0;padding-left:20px">'; foreach ($s['alarmas'] as $x) { $o .= '<li>' . esc_html($x) . '</li>'; } $o .= '</ul>'; }
    $o .= $h('Te toca a ti: Soicos (1 minuto)') . '<ol style="margin:0;padding-left:20px"><li>Entra a <a href="https://www.soicos.com">soicos.com</a>, Reportes, Conversiones. Pon los últimos 90 días y toca «Filtrar».</li><li>Toca «Descargar» y elige CSV.</li><li>En el panel del sitio abre UO Recompensas, «Conciliar Soicos», pega el contenido y toca «Conciliar ahora».</li><li>Lee el resumen. Pegar el mismo archivo dos veces no causa problema.</li></ol>';
    return $o . '<p style="margin:26px 0 0;color:#64748b;font-size:14px">Lo manda tu servidor cada lunes. <a href="' . esc_url(admin_url('tools.php?page=uo-vigia')) . '">Ver el vigía</a></p></div>';
}
function uovm_md($s) {
    $c = $s['canal'];
    return '## Bitácora · Revisión semanal ' . current_time('Y-m-d') . " (la escribe el servidor, snippet UO-VIGIA · Revisiones)\n- **Suscriptores:** " . (int) $c['antes'] . ' → **' . (int) $c['ahora'] . '** (' . ($c['pct'] === null ? 'sin dato' : $c['pct'] . ' %') . '; la semana anterior ' . ($c['pct_prev'] === null ? 'sin dato' : $c['pct_prev'] . ' %') . '). Meta +3 %: ' . ($c['pct'] !== null && $c['pct'] >= 3 ? 'se cumple.' : '**no se cumple.**') . "\n- **Clics al canal por campaña (7 días):** " . ($c['clics'] ? wp_json_encode($c['clics']) : 'ninguno') . ".\n" . ($c['dos_mal'] ? "- **Dos semanas seguidas sin meta:** la siguiente sesión de Claude con Sergio en el área crecimiento elige y aplica la siguiente estrategia de la lista de «Revisión semanal».\n" : '');
}
function uovm_mandar_semana($correo = true, $biblio = true) {
    $s = uovm_semana(); $o = array();
    if ($correo) { $o['correo'] = wp_mail(uovigilante_correo_a(), 'Tu semana en UltraOfertas: ' . number_format(array_sum($s['clics'])) . ' clics a tiendas', uovm_html($s), array('Content-Type: text/html; charset=UTF-8')) ? 1 : 0; }
    if ($biblio && function_exists('uobr_anexa')) { $o['biblio'] = uobr_anexa('areas/crecimiento/plan-campanas.md', uovm_md($s), 'Revision semanal del canal (servidor)') ? 1 : 0; }
    return $o;
}
/* Una linea al dia con los numeros, para que cualquier sesion vea la historia sin tener que medir. */
function uovm_diario() {
    if (!function_exists('uovigia_datos') || !function_exists('uobr_anexa')) { return false; }
    $d = uovigia_datos(); $l = uovm_lentas(); list($min, $cual) = uovm_atraso(); $r = array();
    foreach ((array) $d['clics_red'] as $x) { if ((float) $x['media7'] >= 1 || (int) $x['ayer']) { $r[] = $x['red'] . ' ' . (int) $x['ayer'] . '/' . $x['media7']; } }
    $e = get_option('uovigilante_estado'); $al = array_keys((array) (isset($e['alarmas']) ? $e['alarmas'] : array())); $pg = uovm_est('paginas');
    $t = '- **' . current_time('Y-m-d H:i') . '** · clics ayer/media 7 d: ' . implode(', ', $r) . ' · tag: ' . count((array) $d['tags24']['problemas']) . ' problemas en ' . (int) $d['tags24']['enlaces_amazon'] . ' enlaces · publicador ' . (int) $d['autopub']['hechos_hoy'] . ' hoy · páginas clave: ' . (empty($pg['mal']) ? 'bien' : implode(' ', array_keys($pg['mal']))) . ' · lentas ayer ' . $l['ayer'] . ' (normal ' . $l['normal'] . ') · vueltas: media ' . $l['vuelta_media'] . ' s, máx. ' . $l['vuelta_max'] . ' s · atraso ' . $min . ' min (' . $cual . ') · correos sin atender ' . uovm_correos() . ' · alarmas: ' . ($al ? implode(', ', $al) : 'ninguna');
    $ruta = 'areas/vigia/' . current_time('Y-m') . '.md'; $doc = uobr_doc($ruta);
    return $doc ? uobr_escribe($ruta, rtrim((string) $doc['contenido']) . "\n" . $t . "\n", 'Numeros del dia (servidor)') : uobr_escribe($ruta, '# Vigía del servidor, ' . current_time('Y-m') . "\n\nUna línea al día. La escribe el sitio (UO-VIGIA · Revisiones). Sustituye a la tarea diaria de Claude desde el 28 dic 2026.\n\n" . $t . "\n", 'Numeros del dia (servidor)');
}
add_action('uovigilante_ev', function () {
    if (get_option('uovm_off')) { return; }
    try {
        $hoy = current_time('Y-m-d');
        if (current_time('Hi') >= '1341' && uovm_est('diario') !== $hoy) { uovm_est('diario', $hoy); uovm_est('diario_ok', uovm_diario() ? 1 : 0); }
        if (current_time('N') === '1' && (int) current_time('G') >= 9 && uovm_est('semana') !== $hoy) { uovm_est('semana', $hoy); uovm_est('semana_ok', uovm_mandar_semana()); }
    } catch (Throwable $e) { uovm_est('error', current_time('mysql') . ' ' . mb_substr($e->getMessage(), 0, 160)); }
}, 30);

add_action('wp_ajax_uovm', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => 0), 403); }
    if (isset($_GET['op']) && $_GET['op'] === 'semana') { header('Content-Type: text/html; charset=utf-8'); echo uovm_html(uovm_semana()); exit; }
    wp_send_json(array('ok' => 1, 'estado' => uovm_est(), 'lentas' => uovm_lentas(), 'atraso' => uovm_atraso()));
});
