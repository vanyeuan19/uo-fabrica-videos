/**
 * UO-YOUTUBE v1.0 (30 dic 2026) · Los videos animados, de historias y de campañas salen PÚBLICOS en YouTube (@UltraOfertasMX) directo, sin Buffer.
 * Sergio (30 dic): «ya hay que publicar más videos de los que ya teníamos. Y también las campañas»; «no los de productos, los de otros que animamos».
 * - Toma los videos de uocamp_plan (ahí solo hay cosas aprobadas y ya programadas en las demás redes). Los clips de productos (504) y las reseñas (524) NO pasan por aquí, y con uoyt_off=1 dejaron de subir.
 * - Un video por turno (uoytd_turnos, seis al día). Orden: 1) campañas y felicitaciones de hoy, 2) en los turnos de serie, el capítulo que sigue, 3) lo más nuevo que falte.
 * - Conexión y permiso: los del 504 (uoyt_token). No cambia videos que ya estaban en el canal.
 * - Antes de subir revisa el archivo y compara el título con lo que hay en el canal. Después comprueba que quedó público; si no, se detiene sola y avisa.
 * Apagar: uoytd_off=1. Sacar un video: agregar su id a uoytd_no. Estado: uoytd_est. Registro: Herramientas > YouTube (videos). Doc: areas/videos/youtube-directo.md
 */
if (!function_exists('uoytd_plan')) {
function uoytd_tz() { return new DateTimeZone('America/Cancun'); }
function uoytd_turnos() { $t = get_option('uoytd_turnos'); return is_array($t) && $t ? $t : array('10:00', '12:30', '14:30', '16:30', '18:30', '20:30'); }
function uoytd_serie() { return array('16:30', '20:30'); }
function uoytd_est() { $e = get_option('uoytd_est', array()); return is_array($e) ? $e : array(); }
function uoytd_pon($id, $x) { $e = uoytd_est(); $e[$id] = $x; update_option('uoytd_est', $e, false); }
function uoytd_log($t) { $l = (array) get_option('uoytd_log', array()); array_unshift($l, wp_date('d M H:i', null, uoytd_tz()) . ' · ' . $t); update_option('uoytd_log', array_slice($l, 0, 80), false); }
/* fuera: 506 ya está en el otro canal; 503 cuenta lo mismo que el 801; 802 y 803 son el 801 en partes; 604 y 605, el cuento 601; 811 a 813 ya salieron juntos en el 821; 822 y 823 repiten los sueltos; 893 no está aprobado */
function uoytd_no() { return array_merge(array(503, 506, 604, 605, 802, 803, 811, 812, 813, 822, 823, 893), array_map('intval', (array) get_option('uoytd_no', array()))); }
/* de fecha: solo sirven el día que tocan */
function uoytd_defecha($id) { return $id >= 7901 || in_array($id, array(300, 401, 402), true); }
function uoytd_ruta($p) { $up = wp_upload_dir(); $u = uocamp_media($p['media']); $r = str_replace($up['baseurl'], $up['basedir'], $u); return $u !== '' && $r !== $u && is_readable($r) ? $r : ''; }
function uoytd_buffer($id) { foreach ((array) (function_exists('uobuf_est') ? (uobuf_est()[$id] ?? array()) : array()) as $ch => $x) { if (((uobuf_cfg()['canales'][$ch]['s'] ?? '') === 'youtube') && !empty($x['ok']) && ($x['st'] ?? '') !== 'error') { return true; } } return false; }
function uoytd_plan() {
    $o = array(); if (!function_exists('uocamp_plan') || !function_exists('uobuf_titulo')) { return $o; } $no = uoytd_no();
    foreach (uocamp_plan() as $id => $p) { $id = (int) $id; $va = ($id >= 501 && $id <= 899 && $id !== 601) || in_array($id, array(300, 401, 402), true) || ($id >= 7901 && $id <= 9999);
        if ($va && !in_array($id, $no, true) && uocamp_esvideo($p['media']) && empty($p['sinyt'])) { $o[$id] = $p; } }
    return $o;
}
function uoytd_norma($t) { return trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower(remove_accents(html_entity_decode(str_ireplace('#shorts', '', (string) $t), ENT_QUOTES, 'UTF-8'))))); }
function uoytd_titulo($p) { return uobuf_titulo($p); }
function uoytd_texto($id, $p) {
    $t = uobuf_texto($id, $p, 'youtube'); $t = str_replace(array('utm_source=facebook', 'utm_medium=pagina'), array('utm_source=youtube', 'utm_medium=video'), $t);
    if ($id >= 881 && $id <= 892) { $t = preg_replace('/^.*\b(hoy mismo|mañana|a las \d|esta noche|esta tarde)\b.*$/imu', $id === 892 ? '' : 'Muy pronto sale el siguiente capítulo.', $t); $t = preg_replace('/\n{3,}/', "\n\n", $t); }
    return mb_substr(str_replace(array('<', '>'), '', $t), 0, 4800);
}
/* el que toca ahora: array(id, motivo) */
function uoytd_toca($turno, $a = 0) {
    $a = $a ?: time(); $E = uoytd_est(); $ya = array(); $P = uoytd_plan(); $todo = uocamp_plan(); foreach ($E as $i => $x) { if (!empty($x['id']) || !empty($x['duda'])) { $ya[$todo[$i]['media'] ?? ('x' . $i)] = 1; } }
    $c = array(); foreach ($P as $id => $p) { $t = uocamp_ts($p['t']); if ($t > $a || $t < $a - 45 * DAY_IN_SECONDS || !empty($E[$id]) && (!empty($E[$id]['id']) || !empty($E[$id]['duda']) || ($E[$id]['n'] ?? 0) >= 2) || isset($ya[$p['media']]) || uoytd_buffer($id)) { continue; } $c[$id] = $t; }
    $f = array_filter($c, function ($t, $id) use ($a) { return uoytd_defecha($id) && $t > $a - 10 * HOUR_IN_SECONDS; }, ARRAY_FILTER_USE_BOTH); if ($f) { asort($f); return array((int) array_key_first($f), 'de hoy'); }
    $s = array_filter(array_keys($c), function ($id) { return $id >= 881 && $id <= 892; }); if ($s && in_array($turno, uoytd_serie(), true)) { return array(min($s), 'serie'); }
    $r = array_filter($c, function ($id) { return !uoytd_defecha($id) && !($id >= 881 && $id <= 892); }, ARRAY_FILTER_USE_KEY); if ($r) { arsort($r); return array((int) array_key_first($r), 'historia'); }
    return $s ? array(min($s), 'serie') : array(0, '');
}
/* '' si el archivo sirve */
function uoytd_revisa($f) {
    if ($f === '' || filesize($f) < 200000) { return 'no está el archivo o está vacío'; } if (filesize($f) > 90e6) { return 'pesa demasiado'; } require_once ABSPATH . 'wp-admin/includes/media.php'; $m = wp_read_video_metadata($f); if (!$m) { return 'no se puede leer el video'; }
    $s = (float) ($m['length'] ?? 0); $w = (int) ($m['width'] ?? 0); $h = (int) ($m['height'] ?? 0); if ($s < 5 || $s > 180) { return 'dura ' . round($s) . ' segundos'; } if ($w < 700 || $h <= $w) { return 'no es vertical (' . $w . 'x' . $h . ')'; } return empty($m['audio']) ? 'no tiene sonido' : '';
}
function uoytd_get($u) { $at = uoyt_token(0); if (!$at) { return null; } $r = wp_remote_get('https://www.googleapis.com/youtube/v3/' . $u, array('timeout' => 25, 'headers' => array('Authorization' => 'Bearer ' . $at))); return is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200 ? null : json_decode(wp_remote_retrieve_body($r), true); }
/* títulos de lo último del canal: título => id. null si no se pudo leer (y entonces no se sube) */
function uoytd_canal() {
    $ch = uoyt_canales()[0] ?? null; if (!$ch || strpos($ch['id'], 'UC') !== 0) { return null; } $o = array(); $tk = '';
    for ($k = 0; $k < 3; $k++) { $j = uoytd_get('playlistItems?part=snippet&maxResults=50&playlistId=UU' . substr($ch['id'], 2) . ($tk ? '&pageToken=' . $tk : '')); if ($j === null) { return null; } foreach ((array) ($j['items'] ?? array()) as $x) { $o[uoytd_norma($x['snippet']['title'])] = $x['snippet']['resourceId']['videoId']; } $tk = $j['nextPageToken'] ?? ''; if (!$tk) { break; } } return $o;
}
function uoytd_avisa($a, $b) { if (get_transient('uoytd_av')) { return; } set_transient('uoytd_av', 1, 12 * HOUR_IN_SECONDS); if (function_exists('uopp_avisa')) { uopp_avisa($a, $b, true); } }
/* sube uno, público. Devuelve true si quedó arriba */
function uoytd_sube($id, $m = '') {
    $p = uoytd_plan()[$id] ?? null; if (!$p || !function_exists('uoyt_token')) { return false; } $x = uoytd_est()[$id] ?? array(); if (!empty($x['id']) || !empty($x['duda'])) { return false; } $f = uoytd_ruta($p); $ti = uoytd_titulo($p);
    $mal = uoytd_revisa($f); if ($mal !== '') { uoytd_pon($id, array('n' => 9, 'err' => $mal, 't' => time())); uoytd_log('#' . $id . ' no se subió: ' . $mal); return false; }
    $c = uoytd_canal(); if ($c === null) { uoytd_log('#' . $id . ' espera: no pude leer el canal'); return false; } if (isset($c[uoytd_norma($ti)])) { uoytd_pon($id, array('id' => $c[uoytd_norma($ti)], 'antes' => 1, 'st' => 'ya estaba', 't' => time())); uoytd_log('#' . $id . ' ya estaba en el canal'); return false; }
    $at = uoyt_token(0); if (!$at) { uoytd_avisa('YouTube necesita que lo conectes otra vez', 'Entra a Herramientas, YouTube (Shorts), y toca «Conectar un canal».'); uoytd_log('sin permiso de YouTube'); return false; }
    $meta = array('snippet' => array('title' => $ti, 'description' => uoytd_texto($id, $p), 'categoryId' => '27', 'defaultLanguage' => 'es-419', 'defaultAudioLanguage' => 'es-419'), 'status' => array('privacyStatus' => 'public', 'selfDeclaredMadeForKids' => false, 'containsSyntheticMedia' => true));
    $r = wp_remote_post('https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status', array('timeout' => 30, 'headers' => array('Authorization' => 'Bearer ' . $at, 'Content-Type' => 'application/json; charset=UTF-8', 'X-Upload-Content-Length' => (string) filesize($f), 'X-Upload-Content-Type' => 'video/mp4'), 'body' => wp_json_encode($meta)));
    $loc = is_wp_error($r) ? '' : wp_remote_retrieve_header($r, 'location'); if (!$loc) { $er = is_wp_error($r) ? $r->get_error_message() : wp_remote_retrieve_response_code($r) . ' ' . mb_substr(wp_strip_all_tags(wp_remote_retrieve_body($r)), 0, 200); uoytd_pon($id, array('n' => (int) ($x['n'] ?? 0) + 1, 'err' => $er, 't' => time())); uoytd_log('#' . $id . ' YouTube no lo aceptó: ' . $er); return false; }
    /* desde aquí, si se corta no se repite solo: podría estar arriba */
    uoytd_pon($id, array('duda' => 1, 't' => time())); $r = wp_remote_request($loc, array('method' => 'PUT', 'timeout' => 180, 'headers' => array('Authorization' => 'Bearer ' . $at, 'Content-Type' => 'video/mp4'), 'body' => file_get_contents($f)));
    $j = is_wp_error($r) ? array() : json_decode(wp_remote_retrieve_body($r), true); if (empty($j['id'])) { $er = is_wp_error($r) ? $r->get_error_message() : wp_remote_retrieve_response_code($r) . ' ' . mb_substr(wp_strip_all_tags(wp_remote_retrieve_body($r)), 0, 200); uoytd_pon($id, array('duda' => 1, 'err' => $er, 't' => time())); uoytd_log('#' . $id . ' se cortó la subida: ' . $er); return false; }
    uoytd_pon($id, array('id' => $j['id'], 'st' => $j['status']['privacyStatus'] ?? '', 't' => time())); uoytd_log('#' . $id . ($m ? ' (' . $m . ')' : '') . ' subido: https://youtu.be/' . $j['id']); return true;
}
/* ¿quedó público de verdad? y vistas de los últimos 15 días */
function uoytd_comprueba() {
    $E = uoytd_est(); $q = array(); $a = time(); foreach ($E as $i => $x) { if (empty($x['id']) || !empty($x['antes'])) { continue; } $ed = $a - $x['t']; $c = empty($x['bien']) ? 240 : ($ed < DAY_IN_SECONDS ? 4 * HOUR_IN_SECONDS : 20 * HOUR_IN_SECONDS); if ($ed > 240 && $ed < 15 * DAY_IN_SECONDS && $a - (int) ($x['rev'] ?? 0) > $c) { $q[$x['id']] = $i; } if (count($q) >= 50) { break; } }
    if (!$q) { return; } $j = uoytd_get('videos?part=status,statistics,contentDetails&id=' . implode(',', array_keys($q))); if ($j === null) { return; } $v = array(); foreach ((array) ($j['items'] ?? array()) as $y) { $v[$y['id']] = $y; }
    foreach ($q as $yt => $i) { $x = $E[$i]; $x['rev'] = $a; $y = $v[$yt] ?? null; if (!$y) { if (empty($x['falta'])) { $x['falta'] = 1; uoytd_log('#' . $i . ' ya no aparece en el canal'); } uoytd_pon($i, $x); continue; }
        $x['st'] = $y['status']['privacyStatus']; $x['v'] = (int) ($y['statistics']['viewCount'] ?? 0); $x['i'] = (int) ($y['statistics']['likeCount'] ?? 0) + (int) ($y['statistics']['commentCount'] ?? 0); $s = $y['status']['uploadStatus'] ?? '';
        if (empty($x['bien'])) { if ($s === 'processed' && $x['st'] === 'public') { $x['bien'] = 1; uoytd_log('#' . $i . ' público y procesado'); } elseif (in_array($s, array('rejected', 'failed'), true) || ($s === 'processed' && $x['st'] !== 'public')) { $x['bien'] = 2; update_option('uoytd_off', 1, false); uoytd_log('#' . $i . ' quedó ' . $x['st'] . ' (' . $s . ' ' . ($y['status']['rejectionReason'] ?? $y['status']['failureReason'] ?? '') . '). Me detuve.'); uoytd_avisa('YouTube frenó un video', 'Detuve las subidas para no insistir. Dile a Claude que lo revise.'); } }
        uoytd_pon($i, $x); }
}
function uoytd_turno() { $h = new DateTime('now', uoytd_tz()); foreach (uoytd_turnos() as $t) { $d = $h->getTimestamp() - (new DateTime($h->format('Y-m-d ') . $t, uoytd_tz()))->getTimestamp(); if ($d >= 0 && $d < 85 * MINUTE_IN_SECONDS) { return array($h->format('Y-m-d ') . $t, $t); } } return null; }
function uoytd_paso() {
    if (!function_exists('uoyt_token') || !uoyt_canales() || get_option('uo_pausa_trabajos') || get_transient('uoytd_lk')) { return; } set_transient('uoytd_lk', 1, 10 * MINUTE_IN_SECONDS);
    try { uoytd_comprueba(); $t = uoytd_turno(); if (get_option('uoytd_off') || !$t || get_option('uoytd_ult') === $t[0]) { return; } list($id, $m) = uoytd_toca($t[1]); if (!$id) { update_option('uoytd_ult', $t[0], false); return; } if (uoytd_sube($id, $m)) { update_option('uoytd_ult', $t[0], false); } } finally { delete_transient('uoytd_lk'); }
}
add_action('uoytd_paso', 'uoytd_paso');
add_filter('cron_schedules', function ($s) { $s['uoytd10'] = array('interval' => 600, 'display' => 'Cada 10 min (YouTube, videos)'); return $s; });
add_action('init', function () { if (!wp_next_scheduled('uoytd_paso')) { wp_schedule_event(time() + 200, 'uoytd10', 'uoytd_paso'); } $p = get_option('uocronguard_pesados'); if (is_array($p) && $p && !in_array('uoytd_paso', $p, true)) { $p[] = 'uoytd_paso'; update_option('uocronguard_pesados', $p, false); } });
/* lo que saldría en los próximos turnos, sin publicar nada */
function uoytd_previa($n = 18) {
    $E0 = uoytd_est(); $o = array(); $h = new DateTime('now', uoytd_tz()); $f = $E0; $fn = function () use (&$f) { return $f; }; add_filter('pre_option_uoytd_est', $fn); $u = (string) get_option('uoytd_ult');
    for ($d = 0; $d < 12 && count($o) < $n; $d++) { foreach (uoytd_turnos() as $t) { $k = (clone $h)->modify('+' . $d . ' days')->format('Y-m-d ') . $t; $ts = (new DateTime($k, uoytd_tz()))->getTimestamp(); if ($ts < time() || $k <= $u || count($o) >= $n) { continue; } list($id, $m) = uoytd_toca($t, $ts + 300); if ($id) { $f[$id] = array('id' => 'x'); $o[$k] = array($id, $m, uoytd_titulo(uoytd_plan()[$id])); } } }
    remove_filter('pre_option_uoytd_est', $fn); return $o;
}
/* para el Estudio de campañas */
function uoytd_ok($id) { $x = uoytd_est()[$id] ?? array(); return !empty($x['id']) ? (string) $x['id'] : ''; }
function uoytd_mira($id) { $x = uoytd_est()[$id] ?? array(); return isset($x['v']) ? array('v' => (int) $x['v'], 'i' => (int) $x['i']) : null; }
add_action('admin_menu', function () { add_management_page('YouTube (videos)', 'YouTube (videos)', 'manage_options', 'uo-youtube-videos', 'uoytd_pantalla'); });
function uoytd_pantalla() {
    if (!current_user_can('manage_options')) { return; } if (!empty($_POST['uoytd']) && check_admin_referer('uoytd')) { if ($_POST['uoytd'] === 'alto') { update_option('uoytd_off', 1, false); } else { delete_option('uoytd_off'); } } $off = (bool) get_option('uoytd_off');
    echo '<div class="wrap"><h1>YouTube: videos animados y campañas</h1><p style="font-size:16px">' . ($off ? '<b>Detenido.</b> No sube nada.' : '<b>Encendido.</b> Sube uno en cada turno: ' . esc_html(implode(', ', uoytd_turnos())) . '. Los de productos no salen aquí.') . '</p><form method="post">' . wp_nonce_field('uoytd', '_wpnonce', true, false) . '<button class="button" name="uoytd" value="' . ($off ? 'sigue' : 'alto') . '">' . ($off ? 'Encender' : 'Detener') . '</button></form><h2>Lo que sigue</h2><table class="widefat striped" style="max-width:820px"><tbody>';
    foreach (uoytd_previa() as $k => $x) { echo '<tr><td>' . esc_html($k) . '</td><td>' . esc_html($x[2]) . '</td><td>' . esc_html($x[1]) . '</td></tr>'; } echo '</tbody></table><h2>Ya salieron</h2><table class="widefat striped" style="max-width:820px"><tbody>'; $P = uocamp_plan();
    foreach (array_slice(array_reverse(uoytd_est(), true), 0, 40, true) as $i => $x) { echo '<tr><td>' . esc_html(wp_date('d M H:i', $x['t'], uoytd_tz())) . '</td><td>' . (!empty($x['id']) ? '<a href="https://youtu.be/' . esc_attr($x['id']) . '" target="_blank" rel="noopener">' . esc_html(isset($P[$i]) ? uoytd_titulo($P[$i]) : '#' . $i) . '</a>' : esc_html('#' . $i . ' ' . ($x['err'] ?? 'por revisar'))) . '</td><td>' . (isset($x['v']) ? (int) $x['v'] . ' vistas' : '') . '</td></tr>'; }
    echo '</tbody></table><h2>Registro</h2><ul>'; foreach (array_slice((array) get_option('uoytd_log', array()), 0, 25) as $l) { echo '<li>' . esc_html($l) . '</li>'; } echo '</ul></div>';
}
}
