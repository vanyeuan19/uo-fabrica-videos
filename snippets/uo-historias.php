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
    imagejpeg($im, $dir . $n, 88); imagedestroy($im); imagedestroy($src);
    return trailingslashit($up['baseurl']) . 'uo-historia/' . $n;
}

/* Publica la historia en Instagram (contenedor; se termina en la vuelta siguiente) y en la página de Facebook. */
function uohis_publica($id, $motivo) {
    $m = function_exists('uoed_meta') ? uoed_meta() : null;
    if (!$m) { uohis_log('sin token de Meta'); return false; }
    $img = uohis_img($id); if ($img === '') { uohis_log('#' . $id . ' sin imagen'); return false; }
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
    update_post_meta($id, '_uohis', time());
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
    $hh = (int) current_time('G');
    if (!get_option('uohis_wah_activo') && $hh >= 9 && $hh < 22 && $ahora - (int) ($w['prueba_t'] ?? 0) > 30 * MINUTE_IN_SECONDS) {
        $w['prueba_t'] = $ahora; /* prueba (sin enviar) en cuanto la extensión 1.7 se conecta; se repite cada 30 min hasta que salga bien */
    } else {
        $toca = -1;
        foreach ($mom as $i => $t) { if (empty($w['hechos'][$i]) && $ahora >= $t) { $toca = $i; break; } }
        if ($toca < 0) { update_option('uohis_wah', $w, false); return; }
        $w['hechos'][$toca] = 1;
        if ($ahora - $mom[$toca] > 90 * MINUTE_IN_SECONDS || !get_option('uohis_wah_activo')) { update_option('uohis_wah', $w, false); return; } /* PC apagada, o aún sin prueba buena: se salta */
    }
    $id = uohis_wah_elige(); $img = $id ? uohis_img($id) : '';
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
        'id' => $id, 'titulo' => $dat['tit'], 'texto' => uohis_wah_texto($id), 'img' => $img)));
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
