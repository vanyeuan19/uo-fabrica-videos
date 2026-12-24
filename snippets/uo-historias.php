/* UO-HISTORIAS · Las mejores ofertas en historias de Instagram y de la página de Facebook (21 dic 2026, Claude)
   Sergio (voz): «arranca con las historias y déjalo programado… de diario, como las publicaciones… en todas mis redes… con
   los horarios ya establecidos… tratemos de evitar los baneos: no publicar siempre a la misma hora y al mismo minuto».
   - Redes: historias de Instagram (Graph API, media_type STORIES) y de la página de Facebook (photo_stories).
     WhatsApp (canal) no tiene historias y el bot de Telegram no puede publicar historias en un canal: no se tocan.
   - Ritmo: 6 al día, una por ventana (9-11, 11-13, 13-15, 15-18, 18-20, 20-22:30), en un minuto al azar que se elige
     cada día. En los eventos grandes (uorap_evento_fuerte del 786) se suman ventanas, también de madrugada.
   - Qué sale: la mejor oferta disponible (las de Publicar ya primero; luego las candidatas del repartidor, 666) que no
     haya salido en historia en 7 días. Imagen vertical 1080x1920 armada aquí con la tarjeta del 481 (sin logos de marcas).
   - Publicar ya (786): salen en historia al momento (uohis_ya).
   - Escotilla: opción uohis_off = 1. Estado: admin-ajax.php?action=uohis (solo admin). */
if (!defined('ABSPATH')) { return; }

function uohis_log($t) { $l = get_option('uohis_log', array()); if (!is_array($l)) { $l = array(); } array_unshift($l, wp_date('d M H:i') . ' · ' . $t); update_option('uohis_log', array_slice($l, 0, 120), false); }
function uohis_est() { $e = get_option('uohis_est', array()); return is_array($e) ? $e : array(); }
function uohis_guarda($e) { update_option('uohis_est', $e, false); }
function uohis_ventanas() {
    $v = array(array(9, 0, 11, 0), array(11, 0, 13, 0), array(13, 0, 15, 0), array(15, 0, 18, 0), array(18, 0, 20, 0), array(20, 0, 22, 30));
    if (function_exists('uorap_evento_fuerte') && uorap_evento_fuerte()) {
        $v = array_merge($v, array(array(0, 10, 2, 0), array(6, 30, 8, 30), array(10, 0, 12, 0), array(14, 0, 16, 0), array(17, 0, 19, 0), array(22, 30, 23, 50)));
    }
    return $v;
}
/* Momentos del día, al azar dentro de cada ventana, separados al menos 40 min. Se eligen una vez por día. */
function uohis_momentos(&$e) {
    $hoy = wp_date('Y-m-d');
    if (($e['dia'] ?? '') === $hoy && !empty($e['mom'])) { return $e['mom']; }
    $tz = wp_timezone(); $m = array();
    foreach (uohis_ventanas() as $w) {
        $a = (new DateTime($hoy . sprintf(' %02d:%02d:00', $w[0], $w[1]), $tz))->getTimestamp();
        $b = (new DateTime($hoy . sprintf(' %02d:%02d:00', $w[2], $w[3]), $tz))->getTimestamp();
        $m[] = wp_rand($a, max($a, $b - 60));
    }
    sort($m);
    for ($i = 1; $i < count($m); $i++) { if ($m[$i] - $m[$i - 1] < 40 * MINUTE_IN_SECONDS) { $m[$i] = $m[$i - 1] + 40 * MINUTE_IN_SECONDS + wp_rand(0, 600); } }
    $e['dia'] = $hoy; $e['mom'] = $m; $e['hechos'] = array();
    return $m;
}

/* Imagen vertical: fondo del tema de la tarjeta, la tarjeta (1080x1350) en medio y dos franjas de texto. */
function uohis_img($id) {
    if (!function_exists('uotarj_url') || !function_exists('imagecreatetruecolor')) { return ''; }
    $card = uotarj_url($id); if ($card === '') { return ''; }
    $up = wp_upload_dir(null, false); $ruta = str_replace(trailingslashit($up['baseurl']), trailingslashit($up['basedir']), $card);
    if (!is_readable($ruta)) { return ''; }
    $dir = trailingslashit($up['basedir']) . 'uo-historia/'; if (!is_dir($dir)) { wp_mkdir_p($dir); }
    $n = (int) $id . '-' . substr(md5($card . 'v2'), 0, 8) . '.jpg';
    if (file_exists($dir . $n)) { return trailingslashit($up['baseurl']) . 'uo-historia/' . $n; }
    foreach ((array) glob($dir . (int) $id . '-*.jpg') as $v) { @unlink($v); }
    $src = @imagecreatefromjpeg($ruta); if (!$src) { return ''; }
    $W = 1080; $H = 1920; $im = imagecreatetruecolor($W, $H);
    $d = function_exists('uotarj_datos') ? uotarj_datos($id) : null;
    $tm = function_exists('uotarj_temas') ? uotarj_temas() : array(); $t = ($d && isset($tm[$d['tema']])) ? $tm[$d['tema']] : array('bg' => '1239D9', 'ink' => 'FFFFFF', 'chipbg' => 'FFE600', 'chiptx' => '0E1A4F');
    $hex = function ($h) use ($im) { return imagecolorallocate($im, hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))); };
    imagefilledrectangle($im, 0, 0, $W, $H, $hex($t['bg']));
    $sw = imagesx($src); $sh = imagesy($src); $dh = (int) round($W * $sh / max(1, $sw));
    imagecopyresampled($im, $src, 0, (int) (($H - $dh) / 2), 0, 0, $W, $dh, $sw, $sh);
    $f = function_exists('uotarj_fuentes') ? uotarj_fuentes() : array('titulo' => '', 'negrita' => '');
    $ink = $hex($t['ink']); $chip = $hex($t['chipbg']); $chiptx = $hex($t['chiptx']);
    $arriba = (function_exists('uorap_dif') && isset(uorap_dif()[$id]) && get_post_meta($id, '_uorap_error', true)) ? '¡ERROR DE PRECIO!' : 'OFERTA DEL DÍA';
    $abajo = 'Búscala en ultraofertas.mx';
    $cod = $d && !empty($d['cod']) ? 'Código ' . $d['cod'] : '';
    $tt = function ($txt, $size, $y, $col, $font) use ($im, $W) {
        if (!$font || !function_exists('imagettfbbox')) { return; }
        $txt = function_exists('uotarj_ent') ? uotarj_ent($txt) : $txt; /* acentos: GD necesita entidades numéricas */
        $bb = imagettfbbox($size, 0, $font, $txt); $w = $bb[2] - $bb[0];
        imagettftext($im, $size, 0, (int) (($W - $w) / 2), $y, $col, $font, $txt);
    };
    $top = (int) (($H - $dh) / 2);
    imagefilledrectangle($im, 140, max(40, $top - 230), $W - 140, max(40, $top - 230) + 130, $chip);
    $tt($arriba, 62, max(40, $top - 230) + 98, $chiptx, $f['titulo']);
    $yb = $top + $dh + 120;
    $tt($abajo, 46, min($H - 120, $yb), $ink, $f['negrita']);
    $tt('o en el link de nuestro perfil', 34, min($H - 50, $yb + 75), $ink, $f['negrita']);
    if ($cod !== '' && $yb + 150 < $H - 20) { $tt($cod . ' · escríbelo en el buscador del sitio', 30, $yb + 140, $ink, $f['negrita']); }
    imagejpeg($im, $dir . $n, 88); imagedestroy($im); imagedestroy($src);
    return trailingslashit($up['baseurl']) . 'uo-historia/' . $n;
}

/* Publica la historia en Instagram (contenedor; se termina en la vuelta siguiente) y en la página de Facebook. */
function uohis_publica($id, $motivo, $img = '', $ids = array()) {
    $m = function_exists('uoed_meta') ? uoed_meta() : null;
    if (!$m) { uohis_log('sin token de Meta'); return false; }
    if ($img === '') { $img = uohis_img($id); } if ($img === '') { uohis_log('#' . $id . ' sin imagen'); return false; }
    $gv = 'https://graph.facebook.com/' . $m['gv'] . '/';
    $e = uohis_est(); $r = array('t' => time(), 'id' => (int) $id, 'motivo' => $motivo);
    $x = wp_remote_post($gv . $m['ig'] . '/media', array('timeout' => 40, 'body' => array('media_type' => 'STORIES', 'image_url' => $img, 'access_token' => $m['tok'])));
    $j = is_wp_error($x) ? null : json_decode(wp_remote_retrieve_body($x), true);
    if (!empty($j['id'])) { $r['ig_pend'] = $j['id']; } else { $r['ig'] = 'error ' . mb_substr(is_wp_error($x) ? $x->get_error_message() : wp_remote_retrieve_body($x), 0, 140); }
    $x = wp_remote_post($gv . $m['page'] . '/photos', array('timeout' => 40, 'body' => array('url' => $img, 'published' => 'false', 'access_token' => $m['tok'])));
    $j = is_wp_error($x) ? null : json_decode(wp_remote_retrieve_body($x), true);
    if (!empty($j['id'])) {
        $x = wp_remote_post($gv . $m['page'] . '/photo_stories', array('timeout' => 40, 'body' => array('photo_id' => $j['id'], 'access_token' => $m['tok'])));
        $k = is_wp_error($x) ? null : json_decode(wp_remote_retrieve_body($x), true);
        $r['fb'] = !empty($k['success']) || !empty($k['post_id']) ? 'ok ' . ($k['post_id'] ?? '') : 'error ' . mb_substr(is_wp_error($x) ? $x->get_error_message() : wp_remote_retrieve_body($x), 0, 140);
    } else { $r['fb'] = 'error foto ' . mb_substr(is_wp_error($x) ? $x->get_error_message() : wp_remote_retrieve_body($x), 0, 140); }
    foreach ($ids ? $ids : array($id) as $x) { update_post_meta((int) $x, '_uohis', time()); }
    $e['pend'][] = $r; $e['pend'] = array_slice($e['pend'], -20);
    uohis_guarda($e);
    uohis_log('#' . $id . ' (' . $motivo . ') fb: ' . $r['fb'] . ' · ig: ' . (isset($r['ig_pend']) ? 'preparando' : $r['ig']));
    return true;
}
function uohis_termina() {
    $m = function_exists('uoed_meta') ? uoed_meta() : null; if (!$m) { return; }
    $e = uohis_est(); $cambio = false;
    foreach ((array) ($e['pend'] ?? array()) as $i => $r) {
        if (empty($r['ig_pend'])) { continue; }
        if (time() - (int) $r['t'] < 30) { continue; }
        $x = wp_remote_post('https://graph.facebook.com/' . $m['gv'] . '/' . $m['ig'] . '/media_publish', array('timeout' => 40, 'body' => array('creation_id' => $r['ig_pend'], 'access_token' => $m['tok'])));
        $j = is_wp_error($x) ? null : json_decode(wp_remote_retrieve_body($x), true);
        if (!empty($j['id'])) { $e['pend'][$i]['ig'] = 'ok ' . $j['id']; unset($e['pend'][$i]['ig_pend']); uohis_log('#' . $r['id'] . ' ig: publicada'); $cambio = true; }
        elseif (time() - (int) $r['t'] > HOUR_IN_SECONDS) { $e['pend'][$i]['ig'] = 'error ' . mb_substr(wp_remote_retrieve_body($x), 0, 140); unset($e['pend'][$i]['ig_pend']); uohis_log('#' . $r['id'] . ' ig: no se pudo'); $cambio = true; }
    }
    if ($cambio) { uohis_guarda($e); }
}
/* La mejor que no haya salido en historia en 7 días: primero Publicar ya (no publicadas aún en historia), luego el 666. */
function uohis_elige() {
    $ok = function ($id) { return get_post_status($id) === 'publish' && has_post_thumbnail($id) && time() - (int) get_post_meta($id, '_uohis', true) > 7 * DAY_IN_SECONDS && get_post_meta($id, 're_post_expired', true) !== '1'; };
    if (function_exists('uorap_dif')) { foreach (array_reverse(array_keys(uorap_dif()), true) as $id) { if (time() - (int) get_post_time('U', true, $id) < DAY_IN_SECONDS && $ok($id)) { return (int) $id; } } }
    if (function_exists('uorep_candidatas')) { foreach ((array) uorep_candidatas(20) as $c) { $id = (int) (is_array($c) ? ($c['id'] ?? 0) : $c); if ($id && $ok($id)) { return $id; } } }
    return 0;
}
function uohis_paso() {
    if (get_option('uohis_off') || get_option('uo_pausa_trabajos')) { return; }
    uohis_termina();
    $e = uohis_est(); $mom = uohis_momentos($e); $ahora = time();
    foreach ($mom as $i => $t) {
        if (!empty($e['hechos'][$i]) || $ahora < $t) { continue; }
        $e['hechos'][$i] = 1; uohis_guarda($e);
        if ($ahora - $t > 50 * MINUTE_IN_SECONDS) { uohis_log('momento ' . wp_date('H:i', $t) . ' pasado, se salta'); continue; }
        if ($i % 2 === 1 && !get_option('uohis_col_off')) { /* 23 dic 2026 (Sergio): alternadas, una sola oferta / collage de 6 */
            $c = uohis_collage('_uohis', $t);
            if ($c) { uohis_publica($c['ids'][0], 'collage ' . wp_date('H:i', $t) . ' (' . implode(',', $c['ids']) . ')', $c['img'], $c['ids']); return; }
        }
        $id = uohis_elige();
        if ($id) { uohis_publica($id, 'programada ' . wp_date('H:i', $t)); } else { uohis_log('sin oferta para la historia de las ' . wp_date('H:i', $t)); }
        return;
    }
    uohis_guarda($e);
}
/* Publicar ya (786): a la historia en ese momento. */
function uohis_ya($id) { $id = is_object($id) ? (int) $id->ID : (int) $id; if (!$id) { return; } if (get_option('uohis_off')) { return; } if (time() - (int) get_post_meta($id, '_uohis', true) > DAY_IN_SECONDS) { uohis_publica($id, 'Publicar ya'); } }

add_filter('cron_schedules', function ($s) { if (!isset($s['uohis_10'])) { $s['uohis_10'] = array('interval' => 600, 'display' => 'Cada 10 min (historias)'); } return $s; });
add_action('uohis_ev', 'uohis_paso');
add_action('init', function () { if (!wp_next_scheduled('uohis_ev')) { wp_schedule_event(time() + 120, 'uohis_10', 'uohis_ev'); } });
add_action('wp_ajax_uohis', function () {
    if (!current_user_can('manage_options')) { wp_die('', 403); }
    $e = uohis_est(); uohis_momentos($e); uohis_guarda($e);
    wp_send_json(array('ok' => true, 'hoy' => array_map(function ($t) { return wp_date('H:i', $t); }, $e['mom']), 'hechos' => $e['hechos'] ?? array(), 'log' => array_slice((array) get_option('uohis_log', array()), 0, 30)));
});

/* ---------- Estado del canal de WhatsApp (21 dic 2026) ----------
   Sergio: «ármalo así, pero en lugar de 2 a 3, de 3 a 5». Lo publica el repartidor (666, extensión 1.7 en la PC de casa)
   con el botón «Añadir al estado» del canal. 3 a 5 al día, a horas al azar entre 10:00 y 21:00, al menos 100 min entre
   uno y otro. Solo las mejores (errores de precio de Publicar ya primero). En prueba (no se envía) hasta uohis_wah_activo=1;
   la primera prueba buena lo activa sola y avisa. Escotilla: uohis_wah_off=1. */
function uohis_wah_est() { $e = get_option('uohis_wah', array()); return is_array($e) ? $e : array(); }
function uohis_wah_momentos(&$w) {
    $hoy = wp_date('Y-m-d');
    if (($w['dia'] ?? '') === $hoy && isset($w['mom'])) { return $w['mom']; }
    $tz = wp_timezone(); $a = (new DateTime($hoy . ' 10:00:00', $tz))->getTimestamp(); $b = (new DateTime($hoy . ' 21:00:00', $tz))->getTimestamp();
    $n = wp_rand(3, 5); $m = array();
    for ($i = 0; $i < 200 && count($m) < $n; $i++) {
        $t = wp_rand($a, $b); $ok = true;
        foreach ($m as $x) { if (abs($x - $t) < 100 * MINUTE_IN_SECONDS) { $ok = false; break; } }
        if ($ok) { $m[] = $t; }
    }
    sort($m);
    $w['dia'] = $hoy; $w['mom'] = $m; $w['hechos'] = array();
    return $m;
}
function uohis_wah_elige() {
    $ok = function ($id) { return get_post_status($id) === 'publish' && has_post_thumbnail($id) && time() - (int) get_post_meta($id, '_uohis_wa', true) > 7 * DAY_IN_SECONDS && get_post_meta($id, 're_post_expired', true) !== '1'; };
    if (function_exists('uorap_dif')) { foreach (array_reverse(array_keys(uorap_dif()), true) as $id) { if (time() - (int) get_post_time('U', true, $id) < DAY_IN_SECONDS && $ok($id)) { return (int) $id; } } }
    if (function_exists('uorep_candidatas')) { foreach ((array) uorep_candidatas(25) as $c) { $id = (int) (is_array($c) ? ($c['id'] ?? 0) : $c); if ($id && $ok($id)) { return $id; } } }
    return 0;
}
function uohis_wah_texto($id) {
    $d = function_exists('uocola_datos') ? uocola_datos($id) : array('tit' => get_the_title($id), 'pr' => 0);
    $t = '';
    if (get_post_meta($id, '_uorap_error', true) && function_exists('uorap_frase')) { $t .= uorap_frase($id) . "\n"; }
    $t .= '🔥 ' . $d['tit'] . "\n";
    if (!empty($d['pr'])) { $t .= '💲 Ahora $' . number_format((float) $d['pr'], floor((float) $d['pr']) == (float) $d['pr'] ? 0 : 2) . "\n"; }
    $t .= '👉 ' . get_permalink($id);
    return $t;
}
add_action('wp_ajax_uorep_trabajo', function () {
    if (!current_user_can('manage_options') || get_option('uohis_wah_off') || get_option('uo_pausa_trabajos')) { return; }
    if (version_compare(isset($_GET['v']) ? (string) $_GET['v'] : '0', '1.7', '<')) { return; } /* extensiones viejas no saben hacer estados */
    if (!function_exists('uorep_cfg') || !function_exists('uorep_est')) { return; }
    $c = uorep_cfg(); if ($c['modo'] === 'apagado' || get_option('uorep_off') || empty($c['dest']['wa']['nombre'])) { return; }
    $e = uorep_est(); $ahora = time();
    if (!empty($e['res'])) { return; }
    if (!empty($e['pausa']['wa']['hasta']) && $ahora < (int) $e['pausa']['wa']['hasta']) { return; }
    $ucan = !empty($e['hist']['wa']) ? max($e['hist']['wa']) : 0; if ($ahora - (int) $ucan < 180) { return; }
    $w = uohis_wah_est(); $mom = uohis_wah_momentos($w);
    $hh = (int) current_time('G'); $toca = -1;
    if (!get_option('uohis_wah_activo') && $hh >= 9 && $hh < 22 && $ahora - (int) ($w['prueba_t'] ?? 0) > 30 * MINUTE_IN_SECONDS) {
        $w['prueba_t'] = $ahora; /* prueba (sin enviar) en cuanto la extensión 1.7 se conecta; se repite cada 30 min hasta que salga bien */
    } else {
        $toca = -1;
        foreach ($mom as $i => $t) { if (empty($w['hechos'][$i]) && $ahora >= $t) { $toca = $i; break; } }
        if ($toca < 0) { update_option('uohis_wah', $w, false); return; }
        $w['hechos'][$toca] = 1;
        if ($ahora - $mom[$toca] > 90 * MINUTE_IN_SECONDS || !get_option('uohis_wah_activo')) { update_option('uohis_wah', $w, false); return; } /* PC apagada, o aún sin prueba buena: se salta */
    }
    $col = (isset($toca) && $toca % 2 === 1 && !get_option('uohis_col_off')) ? uohis_collage('_uohis_wa', $ahora) : null;
    if ($col) { $id = $col['ids'][0]; $img = $col['img']; foreach ($col['ids'] as $x) { update_post_meta((int) $x, '_uohis_wa', $ahora); } }
    else { $id = uohis_wah_elige(); $img = $id ? uohis_img($id) : ''; }
    if (!$id || $img === '') { update_option('uohis_wah', $w, false); uohis_log('estado WA: sin oferta o sin imagen'); return; }
    $job = wp_generate_password(12, false);
    $w['ult'] = array('job' => $job, 'id' => $id, 't' => $ahora);
    update_option('uohis_wah', $w, false);
    $e['res'] = array('job' => $job, 'dst' => 'wah', 'id' => $id, 'ts' => $ahora);
    $e['latido'] = $ahora; $e['ult_motivo'] = 'Estado del canal #' . $id;
    uorep_guarda($e);
    $dat = function_exists('uocola_datos') ? uocola_datos($id) : array('tit' => get_the_title($id));
    wp_send_json(array('ok' => true, 'n' => wp_create_nonce('uorep'), 'job' => array(
        'job' => $job, 'dst' => 'wah', 'tipo' => 'wah', 'nombre' => $c['dest']['wa']['nombre'], 'url' => '', 'modo' => get_option('uohis_wah_activo') ? 'activo' : 'prueba',
        'id' => $id, 'titulo' => $col ? '6 ofertas de hoy' : $dat['tit'], 'texto' => $col ? ("🛍️ 6 ofertas de hoy (" . $col['etq'] . ")\n👉 Míralas todas aquí: " . home_url('/hoy/')) : uohis_wah_texto($id), 'img' => $img)));
}, 3);
/* El resultado de un estado no cuenta como publicación del canal: se registra aquí y no llega al 666. */
add_action('wp_ajax_uorep_resultado', function () {
    if (!current_user_can('manage_options') || !function_exists('uorep_est')) { return; }
    $in = json_decode((string) file_get_contents('php://input'), true);
    $e = uorep_est(); $r = $e['res'] ?? null;
    if (!is_array($in) || !$r || ($r['dst'] ?? '') !== 'wah' || (string) $r['job'] !== (string) ($in['job'] ?? '')) { return; }
    if (!wp_verify_nonce($in['n'] ?? '', 'uorep')) { return; }
    $e['res'] = null; $ahora = time(); $id = (int) $r['id'];
    $est = sanitize_key($in['estado'] ?? ''); $det = substr(sanitize_text_field((string) ($in['detalle'] ?? '')), 0, 300);
    $tit = wp_trim_words(get_the_title($id), 9);
    if ($est === 'publicado') { update_post_meta($id, '_uohis_wa', $ahora); uorep_anota($e, 'ESTADO DEL CANAL · ' . $tit . ' (#' . $id . ') · ' . $det); }
    elseif ($est === 'listo_prueba') {
        uorep_anota($e, 'ESTADO PRUEBA OK · ' . $tit . ' · ' . $det);
        if (!get_option('uohis_wah_activo')) { update_option('uohis_wah_activo', 1, false); do_action('uopp_aviso', 'Estados del canal de WhatsApp listos', 'La prueba salió bien (imagen y texto puestos, sin enviar). Desde ahora se publican de 3 a 5 estados del canal al día. Para pararlo: opción uohis_wah_off.', false); }
    } elseif ($est === 'bloqueo') {
        $e['pausa']['wa'] = array('hasta' => $ahora + 48 * HOUR_IN_SECONDS, 'motivo' => $det);
        uorep_anota($e, 'FRENO 48 h · WhatsApp (estado del canal) · ' . $det);
        if (function_exists('uorep_avisa')) { uorep_avisa('WhatsApp en pausa 48 h', 'Al publicar un estado del canal apareció: «' . $det . '». Detuve WhatsApp 48 horas.'); }
    } else {
        $w = uohis_wah_est(); $w['err'] = (int) ($w['err'] ?? 0) + 1;
        if ($w['err'] >= 3) { update_option('uohis_wah_off', 1, false); do_action('uopp_aviso', 'Estados del canal de WhatsApp en pausa', 'Fallaron 3 veces seguidas: ' . $det . '. Los apagué; el resto del repartidor sigue normal.', false); }
        update_option('uohis_wah', $w, false);
        uorep_anota($e, 'ESTADO ERROR · ' . $tit . ' · ' . $det);
    }
    if ($est === 'publicado' || $est === 'listo_prueba') { $w = uohis_wah_est(); $w['err'] = 0; update_option('uohis_wah', $w, false); }
    uorep_guarda($e);
    wp_send_json(array('ok' => true));
}, 1);


/* ===================== 23 dic 2026 (Sergio): historias con collage de 6 ofertas + página /hoy/ =====================
   - Las historias se alternan: una sola oferta / collage de 6 (IG, página de FB y estado del canal de WhatsApp).
   - Cada collage lleva su etiqueta («Historia de las 3:10 pm») y se guarda en la opción uohis_col (26 h).
   - ultraofertas.mx/hoy/ muestra todas las historias vivas (más nueva arriba) con las mismas ofertas y números.
   - La página es un cascarón; los datos van por admin-ajax (action=uohoy) sin caché, porque Cloudflare cachea el HTML.
   Escotilla del collage: opción uohis_col_off = 1 (vuelven a ser todas de una oferta). */
function uohis_elige6($meta) {
    $ok = function ($id) use ($meta) { return get_post_status($id) === 'publish' && has_post_thumbnail($id) && time() - (int) get_post_meta($id, $meta, true) > 7 * DAY_IN_SECONDS && get_post_meta($id, 're_post_expired', true) !== '1' && (function_exists('uocola_datos') ? (float) uocola_datos($id)['pr'] > 0 : true); };
    $r = array();
    if (function_exists('uorap_dif')) { foreach (array_reverse(array_keys(uorap_dif()), true) as $id) { if (count($r) < 6 && time() - (int) get_post_time('U', true, $id) < DAY_IN_SECONDS && $ok($id) && !in_array((int) $id, $r, true)) { $r[] = (int) $id; } } }
    if (function_exists('uorep_candidatas')) { foreach ((array) uorep_candidatas(40) as $c) { $id = (int) (is_array($c) ? ($c['id'] ?? 0) : $c); if (count($r) < 6 && $id && $ok($id) && !in_array($id, $r, true)) { $r[] = $id; } } }
    if (count($r) < 6) { /* respaldo: ofertas publicadas en los últimos 3 días, las de mayor descuento primero */
        $q = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 80, 'fields' => 'ids', 'date_query' => array(array('after' => '3 days ago')), 'meta_query' => array(array('key' => '_thumbnail_id', 'compare' => 'EXISTS'))));
        $pc = array(); foreach ($q as $id) { $d = function_exists('uocola_datos') ? uocola_datos($id) : array('pct' => 0); $pc[$id] = (int) $d['pct']; }
        arsort($pc); foreach (array_keys($pc) as $id) { if (count($r) < 6 && $ok($id) && !in_array((int) $id, $r, true)) { $r[] = (int) $id; } }
    }
    return count($r) === 6 ? $r : array();
}
function uohis_etq($t) { $h = (int) wp_date('G', $t); $m = wp_date('i', $t); $ap = $h < 12 ? 'am' : 'pm'; $h12 = $h % 12 ?: 12; return 'Historia de las ' . $h12 . ':' . $m . ' ' . $ap; }
function uohis_cols() { $c = get_option('uohis_col', array()); if (!is_array($c)) { $c = array(); } return array_values(array_filter($c, function ($x) { return time() - (int) $x['t'] < 26 * HOUR_IN_SECONDS; })); }
function uohis_collage($meta, $t) {
    $ids = uohis_elige6($meta); if (!$ids) { uohis_log('collage: no hay 6 ofertas'); return null; }
    $etq = uohis_etq($t); $img = uohis_img6($ids, $etq); if ($img === '') { uohis_log('collage: sin imagen'); return null; }
    $c = uohis_cols(); $k = 'h' . $t; $c[] = array('k' => $k, 't' => $t, 'etq' => $etq, 'ids' => $ids, 'img' => $img);
    update_option('uohis_col', array_slice($c, -20), false);
    return array('ids' => $ids, 'img' => $img, 'etq' => $etq, 'k' => $k);
}
/* ===== 23 dic 2026 (v2): tarjeta estilo anuncio de tienda, con marca UltraOfertas =====
   Franja turquesa arriba con el logo, foto grande, sello amarillo con el % real, precio y tienda a la izquierda
   y pestaña azul con el código ULTRA-. Solo datos reales (sin «envío gratis» ni precios inventados). */
function uoad_col($im, $h) { return imagecolorallocate($im, hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))); }
function uoad_ent($t) { return function_exists('uotarj_ent') ? uotarj_ent($t) : $t; }
function uoad_ancho($t, $size, $font) { $bb = imagettfbbox($size, 0, $font, uoad_ent($t)); return $bb[2] - $bb[0]; }
function uoad_tx($im, $t, $size, $x, $y, $col, $font, $al = 'l', $ancho = 0) {
    $t = uoad_ent($t); $w = uoad_ancho($t, $size, $font);
    if ($al === 'c') { $x = $x + ($ancho - $w) / 2; } elseif ($al === 'r') { $x = $x - $w; }
    imagettftext($im, $size, 0, (int) $x, (int) $y, $col, $font, $t);
}
function uoad_rr($im, $x1, $y1, $x2, $y2, $r, $col) {
    $x1 = (int) $x1; $y1 = (int) $y1; $x2 = (int) $x2; $y2 = (int) $y2; $r = (int) $r;
    imagefilledrectangle($im, $x1 + $r, $y1, $x2 - $r, $y2, $col); imagefilledrectangle($im, $x1, $y1 + $r, $x2, $y2 - $r, $col);
    foreach (array(array($x1 + $r, $y1 + $r), array($x2 - $r, $y1 + $r), array($x1 + $r, $y2 - $r), array($x2 - $r, $y2 - $r)) as $p) { imagefilledellipse($im, $p[0], $p[1], 2 * $r, 2 * $r, $col); }
}
function uoad_logo() {
    static $l = null; if ($l !== null) { return $l; }
    $up = wp_upload_dir(null, false); $r = trailingslashit($up['basedir']) . '2026/06/UltraOfertas-logo-horizontal-black-text.png';
    $l = is_readable($r) ? @imagecreatefrompng($r) : false; return $l;
}
function uoad_pon_logo($im, $x, $y, $alto) {
    $l = uoad_logo(); if (!$l) { return 0; } $sw = imagesx($l); $sh = imagesy($l); $w = (int) ($sw * $alto / $sh);
    imagealphablending($im, true); imagecopyresampled($im, $l, (int) $x, (int) $y, 0, 0, $w, (int) $alto, $sw, $sh); return $w;
}
function uoad_foto($id, $grande = false) {
    $up = wp_upload_dir(null, false); $tid = get_post_thumbnail_id($id); $ruta = $tid ? get_attached_file($tid) : '';
    if (!$grande) { $med = $tid ? image_get_intermediate_size($tid, 'medium_large') : false; if ($med && !empty($med['path'])) { $p2 = trailingslashit($up['basedir']) . $med['path']; if (is_readable($p2)) { $ruta = $p2; } } }
    return ($ruta && is_readable($ruta)) ? @imagecreatefromstring((string) file_get_contents($ruta)) : false;
}
function uoad_tile($im, $x, $y, $w, $h, $id, $etiqueta, $f) {
    $s = $w / 500; $blanco = uoad_col($im, 'FFFFFF'); $teal = uoad_col($im, '19C3C3'); $navy = uoad_col($im, '10324A'); $amar = uoad_col($im, 'FFD23F'); $amar2 = uoad_col($im, 'F2B705'); $claro = uoad_col($im, 'DDF7F7');
    $r = 26 * $s; $bh = 58 * $s;
    uoad_rr($im, $x, $y, $x + $w, $y + $h, $r, $blanco);
    uoad_rr($im, $x, $y, $x + $w, $y + $bh, $r, $teal); imagefilledrectangle($im, (int) $x, (int) ($y + $r), (int) ($x + $w), (int) ($y + $bh), $teal);
    uoad_pon_logo($im, $x + 14 * $s, $y + 9 * $s, 40 * $s);
    if ($etiqueta !== '') { uoad_tx($im, $etiqueta, 15 * $s, $x + $w - 18 * $s, $y + 37 * $s, $navy, $f['titulo'], 'r'); }
    $src = uoad_foto($id, $s > 1.4);
    if ($src) { $sw = imagesx($src); $sh = imagesy($src); $bw = $w - 28 * $s; $bhh = $h - $bh - 20 * $s; $esc = min($bw / max(1, $sw), $bhh / max(1, $sh)); $dw = (int) ($sw * $esc); $dh = (int) ($sh * $esc); imagecopyresampled($im, $src, (int) ($x + 14 * $s + ($bw - $dw) / 2), (int) ($y + $bh + 10 * $s + ($bhh - $dh) / 2), 0, 0, $dw, $dh, $sw, $sh); imagedestroy($src); }
    $d = function_exists('uocola_datos') ? uocola_datos($id) : array('pr' => 0, 'pct' => 0, 'tienda' => '');
    if (!empty($d['pct']) && $d['pct'] >= 5) {
        $cx = $x + $w - 74 * $s; $cy = $y + $h - 76 * $s;
        foreach (array(array(68, 60, $amar2), array(64, 56, $amar)) as $k) { $pts = array(); for ($i = 0; $i < 36; $i++) { $a = $i * M_PI / 18; $rr = ($i % 2 ? $k[1] : $k[0]) * $s; $pts[] = (int) ($cx + cos($a) * $rr); $pts[] = (int) ($cy + sin($a) * $rr); } imagefilledpolygon($im, $pts, $k[2]); }
        uoad_tx($im, 'AHORRA', 11 * $s, $cx - 60 * $s, $cy - 22 * $s, $navy, $f['negrita'], 'c', 120 * $s);
        uoad_tx($im, (int) $d['pct'] . '%', 30 * $s, $cx - 60 * $s, $cy + 16 * $s, $navy, $f['titulo'], 'c', 120 * $s);
        uoad_tx($im, 'MENOS', 11 * $s, $cx - 60 * $s, $cy + 36 * $s, $navy, $f['negrita'], 'c', 120 * $s);
    }
    $pr = (float) ($d['pr'] ?? 0);
    if ($pr > 0) {
        $ptxt = '$' . number_format($pr, floor($pr) == $pr ? 0 : 2); $tie = trim((string) ($d['tienda'] ?? '')); $tie = $tie !== '' ? 'en ' . mb_strtoupper($tie) : '';
        $pw = max(uoad_ancho($ptxt, 21 * $s, $f['titulo']), $tie !== '' ? uoad_ancho($tie, 10 * $s, $f['negrita']) : 0) + 30 * $s;
        $y1 = $y + $h - 136 * $s; uoad_rr($im, $x - 2, $y1, $x + $pw, $y1 + 54 * $s, 14 * $s, $claro); imagefilledrectangle($im, (int) $x, (int) $y1, (int) ($x + 14 * $s), (int) ($y1 + 54 * $s), $claro);
        uoad_tx($im, $ptxt, 21 * $s, $x + 14 * $s, $y1 + ($tie !== '' ? 28 : 37) * $s, $navy, $f['titulo']);
        if ($tie !== '') { uoad_tx($im, $tie, 10 * $s, $x + 14 * $s, $y1 + 46 * $s, $navy, $f['negrita']); }
    }
    $cod = function_exists('uocod_de') ? uocod_de($id) : '';
    if ($cod !== '') {
        $cw = max(uoad_ancho($cod, 17 * $s, $f['titulo']), uoad_ancho('BÚSCALO EN ULTRAOFERTAS.MX', 8 * $s, $f['negrita'])) + 30 * $s;
        $y1 = $y + $h - 74 * $s; $y2 = $y1 + 50 * $s;
        imagefilledpolygon($im, array((int) $x, (int) $y1, (int) ($x + $cw), (int) $y1, (int) ($x + $cw + 18 * $s), (int) (($y1 + $y2) / 2), (int) ($x + $cw), (int) $y2, (int) $x, (int) $y2), $navy);
        uoad_tx($im, $cod, 17 * $s, $x + 14 * $s, $y1 + 25 * $s, $amar, $f['titulo']);
        uoad_tx($im, 'BÚSCALO EN ULTRAOFERTAS.MX', 8 * $s, $x + 14 * $s, $y1 + 41 * $s, $blanco, $f['negrita']);
    }
}
function uoad_fondo($im, $W, $H) { for ($y = 0; $y < $H; $y += 4) { $k = $y / $H; imagefilledrectangle($im, 0, $y, $W, $y + 4, imagecolorallocate($im, (int) (16 + 6 * $k), (int) (36 + 14 * $k), (int) (78 + 20 * $k))); } }
function uohis_img6($ids, $etq) {
    if (!function_exists('imagecreatetruecolor') || !function_exists('imagettftext')) { return ''; }
    $f = function_exists('uotarj_fuentes') ? uotarj_fuentes() : array('titulo' => '', 'negrita' => '');
    if (empty($f['titulo']) || empty($f['negrita'])) { return ''; }
    $up = wp_upload_dir(null, false); $dir = trailingslashit($up['basedir']) . 'uo-historia/'; if (!is_dir($dir)) { wp_mkdir_p($dir); }
    foreach ((array) glob($dir . 'col-*.jpg') as $v) { if (time() - (int) @filemtime($v) > 3 * DAY_IN_SECONDS) { @unlink($v); } }
    $W = 1080; $H = 1920; $im = imagecreatetruecolor($W, $H); imagealphablending($im, true); uoad_fondo($im, $W, $H);
    $blanco = uoad_col($im, 'FFFFFF'); $amar = uoad_col($im, 'FFD23F'); $teal = uoad_col($im, '19C3C3');
    uoad_rr($im, 300, 44, 780, 136, 46, $blanco); uoad_pon_logo($im, 340, 56, 68);
    uoad_tx($im, '6 OFERTAS DE HOY  ·  ' . str_replace('Historia de las ', '', $etq), 32, 0, 196, $amar, $f['titulo'], 'c', $W);
    $mx = 30; $gap = 20; $tw = 500; $th = 460; $y0 = 225;
    foreach ($ids as $i => $id) { $x = $mx + ($i % 2) * ($tw + $gap); $y = $y0 + (int) floor($i / 2) * ($th + $gap); uoad_tile($im, $x, $y, $tw, $th, $id, 'OFERTA ' . ($i + 1), $f); }
    $yb = $y0 + 3 * ($th + $gap) + 30; /* la franja de abajo queda libre: la tapa la barra de respuesta */
    uoad_tx($im, '¿Te gustó una? Busca su código ULTRA- en ultraofertas.mx', 22, 0, $yb + 10, $blanco, $f['negrita'], 'c', $W);
    uoad_tx($im, 'Todas en el enlace del perfil: ultraofertas.mx/hoy', 26, 0, $yb + 56, $teal, $f['titulo'], 'c', $W);
    $n = 'col-' . time() . '-' . substr(md5(implode(',', $ids)), 0, 6) . '.jpg';
    imagejpeg($im, $dir . $n, 88); imagedestroy($im);
    return trailingslashit($up['baseurl']) . 'uo-historia/' . $n;
}
function uohoy_datos() {
    $out = array();
    foreach (array_reverse(uohis_cols()) as $c) {
        if (time() - (int) $c['t'] > 24 * HOUR_IN_SECONDS) { continue; }
        $it = array();
        foreach ($c['ids'] as $n => $id) {
            if (get_post_status($id) !== 'publish') { continue; }
            $d = function_exists('uocola_datos') ? uocola_datos($id) : array('tit' => get_the_title($id), 'pr' => 0, 'old' => 0, 'pct' => 0, 'tienda' => '');
            $aff = (string) get_post_meta($id, 'rehub_offer_product_url', true);
            $it[] = array('n' => $n + 1, 'tit' => $d['tit'], 'pr' => (float) $d['pr'], 'old' => (float) $d['old'], 'pct' => (int) $d['pct'], 'tienda' => $d['tienda'], 'cod' => function_exists('uocod_de') ? uocod_de($id) : '',
                'img' => (string) get_the_post_thumbnail_url($id, 'medium_large'), 'url' => $aff !== '' ? $aff : get_permalink($id),
                'ficha' => add_query_arg(array('utm_source' => 'historia', 'utm_medium' => 'hoy'), get_permalink($id)), 'agotada' => get_post_meta($id, 're_post_expired', true) === '1');
        }
        if ($it) { $out[] = array('etq' => $c['etq'], 't' => (int) $c['t'], 'items' => $it); }
    }
    return $out;
}
add_action('wp_ajax_uohoy', 'uohoy_ajax'); add_action('wp_ajax_nopriv_uohoy', 'uohoy_ajax');
function uohoy_ajax() { nocache_headers(); wp_send_json(array('ok' => true, 'bloques' => uohoy_datos())); }
add_action('template_redirect', function () {
    $p = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($p !== 'hoy' || is_admin()) { return; }
    if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
    status_header(200); header('Content-Type: text/html; charset=utf-8'); header('X-Robots-Tag: noindex, follow');
    $aj = esc_url(admin_url('admin-ajax.php?action=uohoy')); $can = esc_url(home_url('/canales/?r=hoy'));
    echo <<<HTML
<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,follow">
<title>Ofertas de nuestras historias de hoy · UltraOfertas</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font-family:Poppins,system-ui,sans-serif;background:#f3f6f9;color:#14202e;text-align:center}
.top{background:linear-gradient(160deg,#0b1a2e,#10324a);color:#fff;padding:26px 16px 30px}.top a.logo{color:#fff;text-decoration:none;font-weight:800;font-size:20px}.top a.logo b{color:#ffd23f}
.top h1{margin:12px 0 6px;font-size:clamp(24px,5vw,34px);font-weight:800}.top p{margin:0;opacity:.85}
.w{max-width:1000px;margin:0 auto;padding:16px}
.bl{margin:18px 0 30px}.bl h2{display:inline-block;background:#10324a;color:#fff;border-radius:999px;padding:6px 18px;font-size:16px;margin:0 0 14px}
.g{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}@media(max-width:700px){.g{grid-template-columns:repeat(2,1fr)}}
.it{background:#fff;border-radius:18px;padding:12px;position:relative;display:flex;flex-direction:column;box-shadow:0 6px 18px rgba(16,50,74,.07)}
.it .n{position:absolute;left:10px;top:10px;width:34px;height:34px;border-radius:50%;background:#ff7a1a;color:#fff;font-weight:800;display:grid;place-items:center}
.it img{width:100%;height:150px;object-fit:contain;margin-bottom:8px}.it h3{font-size:14px;font-weight:600;margin:0 0 6px;line-height:1.3;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.pr{font-weight:800;color:#0e8a4a;font-size:20px}.pr s{color:#6b7785;font-weight:500;font-size:13px;margin-left:4px}.pr em{font-style:normal;background:#ffe0e0;color:#d12f2f;border-radius:6px;padding:1px 7px;font-size:12px;margin-left:4px}
.ti{font-size:12px;color:#6b7785;margin:2px 0 8px}.bt{margin-top:auto;display:block;background:#ff7a1a;color:#fff;text-decoration:none;font-weight:700;border-radius:12px;padding:10px}.fi{font-size:12px;color:#0e9aa7;margin-top:6px;text-decoration:none}
.ag{opacity:.55}.ag .bt{background:#9aa5b1}
.vacio{background:#fff;border-radius:18px;padding:26px;color:#5c6b7a}
.can{background:linear-gradient(160deg,#0b1a2e,#10324a);color:#fff;border-radius:22px;padding:24px;margin:20px 0}.can a{display:inline-block;margin-top:12px;background:#19c3c3;color:#05222e;font-weight:800;text-decoration:none;border-radius:12px;padding:12px 18px}
.av{font-size:12px;color:#6b7785;margin:20px 0}
</style></head><body>
<div class="top"><a class="logo" href="/">Ultra<b>Ofertas</b></a><h1>Las ofertas de nuestras historias</h1><p>Busca el número que viste en la historia. Precios del momento en que se publicaron.</p><p style="margin-top:10px;font-size:14px;opacity:.9">Cada oferta trae su código <b>ULTRA-</b>: escríbelo en el buscador de ultraofertas.mx o mándalo a nuestro bot de Telegram y te lleva directo a ella.</p></div>
<div class="w"><div id="lista"><div class="vacio">Cargando ofertas…</div></div>
<div class="can"><h2 style="margin:0">¿Quieres recibirlas al momento?</h2><p style="margin:6px 0 0;opacity:.85">Únete gratis a nuestros canales de Telegram y WhatsApp.</p><a href="{$can}">Unirme gratis</a></div>
<p class="av">#Publicidad · Como afiliados de Amazon y otras tiendas, ganamos una comisión por compras que cumplen los requisitos. Los precios pueden cambiar.</p></div>
<script>
(function(){var L=document.getElementById('lista');function e(s){return String(s).replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function p(n){n=+n;return '$'+n.toLocaleString('es-MX',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2})}
fetch('{$aj}',{credentials:'omit',cache:'no-store'}).then(function(r){return r.json()}).then(function(j){var b=(j&&j.bloques)||[];if(!b.length){L.innerHTML='<div class="vacio">Por ahora no hay historias con ofertas. Mira <a href="/">las ofertas de hoy</a>.</div>';return}
L.innerHTML=b.map(function(x){return '<section class="bl"><h2>'+e(x.etq)+'</h2><div class="g">'+x.items.map(function(i){return '<div class="it'+(i.agotada?' ag':'')+'"><span class="n">'+i.n+'</span>'+(i.img?'<img loading="lazy" src="'+e(i.img)+'" alt="">':'')+'<h3>'+e(i.tit)+'</h3><div class="pr">'+p(i.pr)+(i.old?'<s>'+p(i.old)+'</s>':'')+(i.pct?'<em>-'+i.pct+'%</em>':'')+'</div><div class="ti">'+e(i.tienda||'')+(i.cod?' · <b style="color:#0e9aa7">'+e(i.cod)+'</b>':'')+'</div><a class="bt" rel="nofollow sponsored noopener" target="_blank" href="'+e(i.url)+'">'+(i.agotada?'Ya terminó':'Ver oferta')+'</a><a class="fi" href="'+e(i.ficha)+'">Ver detalles</a></div>'}).join('')+'</div></section>'}).join('')}).catch(function(){L.innerHTML='<div class="vacio">No se pudieron cargar las ofertas. Intenta de nuevo.</div>'})})();
</script></body></html>
HTML;
    exit;
}, 0);
/* Prueba (admin): admin-ajax.php?action=uohis_col_prueba  → arma un collage SIN publicarlo y devuelve la imagen. */
add_action('wp_ajax_uohis_col_prueba', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $ids = uohis_elige6('_uohis'); if (!$ids) { wp_send_json(array('ok' => false, 'error' => 'no hay 6 ofertas')); }
    wp_send_json(array('ok' => true, 'ids' => $ids, 'img' => uohis_img6($ids, uohis_etq(time()))));
});

/* ===================== 23 dic 2026: carrusel del feed (ejemplos; aún no publica nada) =====================
   Una oferta por imagen (1080x1350), estilo anuncio de tienda pero con diseño propio de UltraOfertas:
   franja de marca, foto grande, datos clave en etiquetas, sello amarillo de descuento, precio y código ULTRA- explicado.
   La última imagen manda a ultraofertas.mx/hoy y explica los códigos. Prueba: admin-ajax.php?action=uocar_prueba */
function uocar_slide($id, $n, $tot) {
    if (!function_exists('imagecreatetruecolor') || !function_exists('imagettftext')) { return ''; }
    $f = function_exists('uotarj_fuentes') ? uotarj_fuentes() : array('titulo' => '', 'negrita' => ''); if (empty($f['titulo'])) { return ''; }
    $up = wp_upload_dir(null, false); $dir = trailingslashit($up['basedir']) . 'uo-carrusel/'; if (!is_dir($dir)) { wp_mkdir_p($dir); }
    $W = 1080; $H = 1350; $im = imagecreatetruecolor($W, $H); imagealphablending($im, true); uoad_fondo($im, $W, $H);
    $blanco = uoad_col($im, 'FFFFFF'); $amar = uoad_col($im, 'FFD23F');
    uoad_tile($im, 50, 50, 980, 980, $id, $n . ' / ' . $tot, $f);
    $d = function_exists('uocola_datos') ? uocola_datos($id) : array('tit' => get_the_title($id));
    $tit = function_exists('uoarbol_corto') ? uoarbol_corto($d['tit'], 10) : wp_trim_words($d['tit'], 10, '');
    $lin = array_slice(explode("\n", wordwrap($tit, 34, "\n", true)), 0, 2);
    foreach ($lin as $k => $l) { uoad_tx($im, $l, 36, 0, 1100 + $k * 52, $blanco, $f['titulo'], 'c', $W); }
    $cod = function_exists('uocod_de') ? uocod_de($id) : '';
    $y = 1100 + count($lin) * 52 + 40;
    if ($cod !== '') { uoad_tx($im, 'Busca ' . $cod . ' en ultraofertas.mx', 30, 0, $y, $amar, $f['titulo'], 'c', $W); uoad_tx($im, 'o mándalo a nuestro bot de Telegram y te lleva directo', 22, 0, $y + 42, $blanco, $f['negrita'], 'c', $W); }
    $nombre = 'car-' . (int) $id . '-' . substr(md5($cod . time()), 0, 6) . '.jpg'; imagejpeg($im, $dir . $nombre, 90); imagedestroy($im);
    return trailingslashit($up['baseurl']) . 'uo-carrusel/' . $nombre;
}
function uocar_final($ids) {
    if (!function_exists('imagecreatetruecolor')) { return ''; }
    $f = function_exists('uotarj_fuentes') ? uotarj_fuentes() : array('titulo' => '', 'negrita' => ''); if (empty($f['titulo'])) { return ''; }
    $up = wp_upload_dir(null, false); $dir = trailingslashit($up['basedir']) . 'uo-carrusel/';
    $W = 1080; $H = 1350; $im = imagecreatetruecolor($W, $H);
    $c = function ($h) use ($im) { return imagecolorallocate($im, hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))); };
    $ent = function ($t) { return function_exists('uotarj_ent') ? uotarj_ent($t) : $t; };
    $tx = function ($t, $size, $y, $col, $font) use ($im, $ent, $W) { $t = $ent($t); $bb = imagettfbbox($size, 0, $font, $t); imagettftext($im, $size, 0, (int) (($W - ($bb[2] - $bb[0])) / 2), (int) $y, $col, $font, $t); };
    imagealphablending($im, true); uoad_fondo($im, $W, $H); uoad_rr($im, 300, 50, 780, 142, 46, imagecolorallocate($im, 255, 255, 255)); uoad_pon_logo($im, 340, 62, 68);
    $amar = $c('FFD23F'); $blanco = $c('FFFFFF'); $teal = $c('19C3C3'); $nar = $c('FF7A1A');
    $tx('¿Te gustó alguna?', 64, 230, $blanco, $f['titulo']);
    $tx('Cada oferta trae su código ULTRA-', 34, 330, $amar, $f['negrita']);
    $y = 430; foreach ($ids as $i => $id) { $cod = function_exists('uocod_de') ? uocod_de($id) : ''; if ($cod === '') { continue; } $tx(($i + 1) . '.  ' . $cod, 40, $y, $teal, $f['titulo']); $y += 64; }
    $tx('Escríbelo en el buscador de ultraofertas.mx', 30, $y + 50, $blanco, $f['negrita']);
    $tx('o mándalo a nuestro bot de Telegram', 30, $y + 95, $blanco, $f['negrita']);
    $tx('y te lleva directo a la oferta', 30, $y + 140, $blanco, $f['negrita']);
    imagefilledellipse($im, 540, $y + 250, 10, 10, $nar);
    $tx('Todas juntas en ultraofertas.mx/hoy', 36, $y + 320, $amar, $f['titulo']);
    $n = 'car-final-' . substr(md5(implode(',', $ids)), 0, 8) . '.jpg'; imagejpeg($im, $dir . $n, 90); imagedestroy($im);
    return trailingslashit($up['baseurl']) . 'uo-carrusel/' . $n;
}
add_action('wp_ajax_uocar_prueba', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $ids = uohis_elige6('_uocar'); if (!$ids) { wp_send_json(array('ok' => false, 'error' => 'no hay 6 ofertas')); }
    $out = array(); foreach ($ids as $i => $id) { $out[] = uocar_slide($id, $i + 1, count($ids) + 1); } $out[] = uocar_final($ids);
    wp_send_json(array('ok' => true, 'ids' => $ids, 'img' => $out));
});

/* ===================== 23 dic 2026 (Sergio: «enciéndelos ya»): carrusel automático en el feed =====================
   2 al día, a hora al azar (13:00-15:00 y 19:30-21:30). 6 ofertas (una por imagen) + imagen final con los códigos.
   Instagram (carrusel), Facebook (publicación con varias fotos) y Telegram (álbum). Apagar: opción uocar_off=1.
   Cada carrusel se agrega también a /hoy. Estado y bitácora en uocar_est / uohis_log. */
function uocar_est() { $e = get_option('uocar_est', array()); return is_array($e) ? $e : array(); }
function uocar_momentos(&$e) {
    $hoy = wp_date('Y-m-d'); if (($e['dia'] ?? '') === $hoy && !empty($e['mom'])) { return $e['mom']; }
    $tz = wp_timezone(); $m = array();
    foreach (array(array('13:00', '15:00'), array('19:30', '21:30')) as $w) { $a = (new DateTime($hoy . ' ' . $w[0], $tz))->getTimestamp(); $b = (new DateTime($hoy . ' ' . $w[1], $tz))->getTimestamp(); $m[] = wp_rand($a, $b); }
    $e = array('dia' => $hoy, 'mom' => $m, 'hechos' => array(), 'pend' => $e['pend'] ?? null); return $m;
}
function uocar_texto($ids, $red) {
    $t = "🛍️ 6 ofertas de hoy, una en cada imagen 👉 desliza\n\n";
    foreach ($ids as $i => $id) {
        $d = function_exists('uocola_datos') ? uocola_datos($id) : array('tit' => get_the_title($id), 'pr' => 0, 'pct' => 0);
        $tit = function_exists('uoarbol_corto') ? uoarbol_corto($d['tit'], 7) : wp_trim_words($d['tit'], 7, ''); $pr = (float) $d['pr'];
        $cod = function_exists('uocod_de') ? uocod_de($id) : '';
        $t .= ($i + 1) . '. ' . $tit . ' — $' . number_format($pr, floor($pr) == $pr ? 0 : 2) . (!empty($d['pct']) && $d['pct'] >= 5 ? ' (-' . (int) $d['pct'] . '%)' : '') . ($cod !== '' ? ' · ' . $cod : '') . "\n";
    }
    $t .= "\n🔎 Escribe el código ULTRA- en el buscador de ultraofertas.mx o mándalo a nuestro bot de Telegram y te lleva directo a la oferta.\n";
    $t .= $red === 'ig' ? "👉 Todas en el enlace de nuestro perfil: ultraofertas.mx/hoy\n" : "👉 Todas aquí: https://ultraofertas.mx/hoy/?r=carrusel-" . $red . "\n";
    $t .= "\nPrecios del momento en que se publicaron; pueden cambiar. #Publicidad #ofertas #descuentos #UltraOfertas";
    return $t;
}
function uocar_post($url, $body) {
    $r = wp_remote_post($url, array('timeout' => 60, 'body' => $body));
    if (is_wp_error($r)) { return array(0, array('error' => array('message' => $r->get_error_message()))); }
    return array((int) wp_remote_retrieve_response_code($r), json_decode(wp_remote_retrieve_body($r), true));
}
function uocar_err($c, $j) { return 'HTTP ' . $c . ' ' . mb_substr(is_array($j) ? (string) ($j['error']['message'] ?? ($j['description'] ?? wp_json_encode($j))) : '', 0, 160); }
function uocar_publica($ids, $imgs) {
    $res = array(); $m = function_exists('uoed_meta') ? uoed_meta() : null;
    /* Telegram: álbum */
    if (function_exists('uocod_tg')) {
        $chat = '@' . (function_exists('uocre_canal') ? uocre_canal() : 'UltraOfertasMXCanal'); $med = array();
        foreach ($imgs as $i => $u) { $x = array('type' => 'photo', 'media' => $u); if ($i === 0) { $x['caption'] = mb_substr(uocar_texto($ids, 'tg'), 0, 1000); } $med[] = $x; }
        $r = uocod_tg('sendMediaGroup', array('chat_id' => $chat, 'media' => wp_json_encode($med))); $j = is_array($r) && isset($r[1]) ? $r[1] : $r;
        $res['tg'] = (is_array($j) && !empty($j['ok'])) ? 'ok' : 'error ' . mb_substr(wp_json_encode($j), 0, 160);
    }
    if (!$m) { $res['meta'] = 'sin token de Meta'; return array('res' => $res, 'pend' => null); }
    $gv = 'https://graph.facebook.com/' . $m['gv'] . '/';
    /* Facebook: fotos sin publicar + una publicación que las junta */
    $fb = array(); $err = '';
    foreach ($imgs as $u) { list($c, $j) = uocar_post($gv . $m['page'] . '/photos', array('url' => $u, 'published' => 'false', 'access_token' => $m['tok'])); if ($c === 200 && !empty($j['id'])) { $fb[] = $j['id']; } else { $err = uocar_err($c, $j); break; } }
    if ($err === '' && $fb) {
        $b = array('message' => uocar_texto($ids, 'fb'), 'access_token' => $m['tok']); foreach ($fb as $k => $fid) { $b['attached_media[' . $k . ']'] = wp_json_encode(array('media_fbid' => $fid)); }
        list($c, $j) = uocar_post($gv . $m['page'] . '/feed', $b); $res['fb'] = ($c === 200 && !empty($j['id'])) ? 'ok ' . $j['id'] : 'error ' . uocar_err($c, $j);
    } else { $res['fb'] = 'error foto ' . $err; }
    /* Instagram: hijos + contenedor de carrusel; se publica en el siguiente paso cuando esté listo */
    $hijos = array(); $err = '';
    foreach ($imgs as $u) { list($c, $j) = uocar_post($gv . $m['ig'] . '/media', array('image_url' => $u, 'is_carousel_item' => 'true', 'access_token' => $m['tok'])); if ($c === 200 && !empty($j['id'])) { $hijos[] = $j['id']; } else { $err = uocar_err($c, $j); break; } }
    $pend = null;
    if ($err === '' && count($hijos) >= 2) {
        list($c, $j) = uocar_post($gv . $m['ig'] . '/media', array('media_type' => 'CAROUSEL', 'children' => implode(',', $hijos), 'caption' => mb_substr(uocar_texto($ids, 'ig'), 0, 2200), 'access_token' => $m['tok']));
        if ($c === 200 && !empty($j['id'])) { $pend = array('id' => $j['id'], 't' => time()); $res['ig'] = 'contenedor ' . $j['id']; } else { $res['ig'] = 'error carrusel ' . uocar_err($c, $j); }
    } else { $res['ig'] = 'error hijo ' . $err; }
    return array('res' => $res, 'pend' => $pend);
}
function uocar_fin_ig(&$e) {
    $p = $e['pend'] ?? null; if (!$p || !function_exists('uoed_meta') || !($m = uoed_meta())) { return; }
    $gv = 'https://graph.facebook.com/' . $m['gv'] . '/';
    $r = wp_remote_get(add_query_arg(array('fields' => 'status_code', 'access_token' => $m['tok']), $gv . $p['id']), array('timeout' => 30));
    $st = is_wp_error($r) ? '' : (string) (json_decode(wp_remote_retrieve_body($r), true)['status_code'] ?? '');
    if ($st === 'FINISHED') { list($c, $j) = uocar_post($gv . $m['ig'] . '/media_publish', array('creation_id' => $p['id'], 'access_token' => $m['tok'])); uohis_log('carrusel ig: ' . (($c === 200 && !empty($j['id'])) ? 'publicado ' . $j['id'] : 'ERROR ' . uocar_err($c, $j))); $e['pend'] = null; }
    elseif ($st === 'ERROR' || $st === 'EXPIRED' || time() - (int) $p['t'] > 2 * HOUR_IN_SECONDS) { uohis_log('carrusel ig: ERROR contenedor ' . ($st ?: 'sin respuesta')); $e['pend'] = null; }
}
function uocar_paso($forzar = false) {
    if ((get_option('uocar_off') || get_option('uo_pausa_trabajos')) && !$forzar) { return; }
    if (get_transient('uocar_lock')) { return; } set_transient('uocar_lock', 1, 600);
    $e = uocar_est(); $mom = uocar_momentos($e); uocar_fin_ig($e); $ahora = time();
    foreach ($mom as $i => $t) {
        if (!$forzar && (!empty($e['hechos'][$i]) || $ahora < $t)) { continue; }
        $e['hechos'][$i] = 1; update_option('uocar_est', $e, false);
        if (!$forzar && $ahora - $t > HOUR_IN_SECONDS) { uohis_log('carrusel ' . wp_date('H:i', $t) . ' pasado, se salta'); continue; }
        $ids = uohis_elige6('_uocar'); if (!$ids) { uohis_log('carrusel: no hay 6 ofertas'); break; }
        $imgs = array(); foreach ($ids as $k => $id) { $u = uocar_slide($id, $k + 1, 7); if ($u === '') { $imgs = array(); break; } $imgs[] = $u; }
        $fin = $imgs ? uocar_final($ids) : ''; if ($fin === '') { uohis_log('carrusel: sin imágenes'); break; } $imgs[] = $fin;
        foreach ($ids as $id) { update_post_meta($id, '_uocar', time()); }
        $c = uohis_cols(); $etq = str_replace('Historia', 'Carrusel', uohis_etq($ahora)); $c[] = array('k' => 'c' . $ahora, 't' => $ahora, 'etq' => $etq, 'ids' => $ids, 'img' => $imgs[0]); update_option('uohis_col', array_slice($c, -20), false);
        $r = uocar_publica($ids, $imgs); $e['pend'] = $r['pend'];
        uohis_log('carrusel ' . wp_date('H:i', $ahora) . ' (' . implode(',', $ids) . '): ' . wp_json_encode($r['res'], JSON_UNESCAPED_UNICODE));
        break;
    }
    update_option('uocar_est', $e, false); delete_transient('uocar_lock');
}
add_action('uohis_ev', 'uocar_paso', 20);
add_action('wp_ajax_uocar', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $e = uocar_est(); wp_send_json(array('ok' => true, 'off' => (int) get_option('uocar_off'), 'momentos' => array_map(function ($t) { return wp_date('d M H:i', $t); }, $e['mom'] ?? array()), 'hechos' => $e['hechos'] ?? array(), 'pend' => $e['pend'] ?? null));
});
