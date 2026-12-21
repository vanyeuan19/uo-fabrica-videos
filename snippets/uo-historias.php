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
