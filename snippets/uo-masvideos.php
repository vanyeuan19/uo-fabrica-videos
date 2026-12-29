/**
 * UO-MASVIDEOS v1.4 (29 dic 2026; v1.3 del 26 dic, tarde: TikTok llega al tope del día dejando lugar a las historias) · Más videos al día: ofertas en TikTok, Mercado Libre con botón en Facebook y SHEIN.
 * Sergio (25 dic, 17:50 a 18:05): «hay que subir más videos en todas las redes», «lo de SHEIN prográmalo para que sea constante y diario», «junto con ML directo en fb».
 * 1) TikTok: cada video de ofertas que ya salió en Instagram (444 y 476) sale también en TikTok por Buffer. Uno cada 30 min, 7:00 a 23:59, tope 8 al día.
 * 2) Mercado Libre: cada madrugada pide a la fábrica (444) hasta 3 clips de ofertas con enlace meli.la. A su hora los sube la PC (827, Repartidor 1.9) con el producto puesto;
 *    si la PC no lo hace en 50 min, sale por la conexión normal sin botón. Si quedó en duda, NO se repite en Facebook. Después sale en Instagram.
 * 3) SHEIN: hasta 4 clips al día de ofertas de la tienda SHEIN, por la conexión normal.
 * v1.2 (26 dic): los clips escogidos se RESERVAN (el 474 se los llevaba antes de su hora y salían sin botón), se aprovechan clips de Mercado Libre ya hechos y sin publicar,
 *    TikTok baja a 8 ofertas al día para dejar lugar a las historias (TikTok corta en 15 al día sumando todo), SHEIN sube a 4 clips al día y su enlace se deja directo antes de publicar.
 * Nada sale sin pasar el control de calidad (533), con la oferta publicada y con el mismo precio que dice el clip.
 * v1.4 (29 dic): SHEIN sale con el enlace directo de Sergio (fragmento 882, uoep_shein), sin digidip.
 * Apagar todo: opción uomas_off=1. Solo una parte: uomas_tt_off, uomas_ml_off, uomas_sh_off. Estado: admin-ajax.php?action=uomas
 */
if (!function_exists('uomas_paso')) {
function uomas_est() { wp_cache_delete('uomas_est', 'options'); $e = get_option('uomas_est', array()); return is_array($e) ? $e + array('tt' => array(), 'clips' => array(), 'hoy' => array()) : array('tt' => array(), 'clips' => array(), 'hoy' => array()); }
function uomas_guarda($e) { foreach (array('tt', 'clips') as $k) { if (count($e[$k]) > 150) { $e[$k] = array_slice($e[$k], -150, null, true); } } update_option('uomas_est', $e, false); }
function uomas_log($t) { $l = get_option('uomas_log', array()); $l = is_array($l) ? $l : array(); array_unshift($l, wp_date('d M H:i') . ' · ' . $t); update_option('uomas_log', array_slice($l, 0, 60), false); }
function uomas_horas() { return array('ml' => array('09:15', '13:20', '16:40'), 'sh' => array('11:05', '14:35', '19:05', '21:05')); }
/* La oferta sigue publicada, vigente y con el precio que dice el clip */
function uomas_vigente($id) {
    if (get_post_status($id) !== 'publish' || get_post_meta($id, 're_post_expired', true) === '1') { return false; }
    $d = uofab_datos($id); $pr = uofab_num(get_post_meta($id, 'rehub_offer_product_price', true));
    return $pr > 0 && (empty($d['precio']) || abs($pr - (float) $d['precio']) / $pr <= 0.02);
}
/* Reserva: con facebook.pend el 474 lo da por tomado. Se quita justo antes de publicarlo. */
function uomas_reserva($id) { $p = uofab_pub_lista(); if (empty($p[$id]['res'])) { $p[$id] = array('t' => time(), 'res' => array('facebook' => array('pend' => 'reserva'))); uofab_pub_guarda($p); } }
function uomas_suelta($id) { $p = uofab_pub_lista(); if (($p[$id]['res']['facebook']['pend'] ?? '') === 'reserva') { unset($p[$id]); uofab_pub_guarda($p); } }
/* Enlace de SHEIN: desde el 29 dic 2026 el directo de Sergio (uoep_shein); si está apagado, digidip al producto. Y con su tienda puesta */
function uomas_shein_enlace($id) {
    global $wpdb; $d = (int) get_post_meta($id, '_uopm_ext_deal_id', true); if (!$d) { return false; }
    $u = (string) $wpdb->get_var($wpdb->prepare("SELECT url FROM {$wpdb->prefix}uopm_ext_deals WHERE id = %d", $d));
    if (!preg_match('~^https://([a-z]+\.)?shein\.com(\.mx)?/~i', $u) || !preg_match('~-p-(\d{5,})~', $u, $m)) { return false; }
    $dg = 'https://ultraofertas-mx.digidip.net/visit?url=' . rawurlencode('https://www.shein.com.mx/x-p-' . $m[1] . '.html');
    $af = function_exists('uoep_shein') ? uoep_shein($u) : ''; if ($af === '') { $af = $dg; }
    foreach (array('rehub_offer_product_url', '_uopm_product_url_orig', '_uopm_product_url_aff') as $k) { if (get_post_meta($id, $k, true) !== $af) { update_post_meta($id, $k, $af); } }
    if ($af !== $dg) { $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE post_id = %d AND meta_key IN ('rehub_offer_product_url', '_uopm_product_url_orig', '_uopm_product_url_aff')", $af, $id)); wp_cache_delete($id, 'post_meta'); } /* al guardar, el sitio lo volvía a envolver con digidip */
    $co = (string) get_post_field('post_content', $id, 'raw'); $cn = (string) preg_replace('~https?://[^\s"\'<>]*(?:digidip|uorec_ir)[^\s"\'<>]*shein[^\s"\'<>]*~i', esc_url($af), $co);
    if ($cn !== '' && $cn !== $co) { $wpdb->update($wpdb->posts, array('post_content' => $cn), array('ID' => $id)); clean_post_cache($id); }
    if (!has_term('shein', 'dealstore', $id) && ($t = get_term_by('slug', 'shein', 'dealstore'))) { wp_set_object_terms($id, (int) $t->term_id, 'dealstore'); }
    return true;
}
add_action('transition_post_status', function ($n, $o, $p) { if ($n === 'publish' && $o !== 'publish' && $p->post_type === 'post') { uomas_shein_enlace($p->ID); } }, 1, 3);
/* 1) TikTok */
function uomas_tiktok() {
    if (get_option('uomas_tt_off') || !function_exists('uobuf_enviar') || !function_exists('uobuf_subir')) { return; }
    $e = uomas_est(); $h = (int) wp_date('G'); $ini = (int) get_option('uomas_ini', 0);
    if ($h < 7 || time() < (int) get_option('uomas_tt_pausa', 0)) { return; }
    $hoy = 0; $ult = 0; foreach ($e['tt'] as $x) { if (wp_date('Ymd', $x['t']) === wp_date('Ymd') && !empty($x['ok'])) { $hoy++; } $ult = max($ult, (int) $x['t']); }
    foreach (uobuf_est() as $c) { foreach ($c as $x) { if (!empty($x['ok'])) { $ult = max($ult, (int) $x['t']); } } } /* no encimarse con los videos con historia */
    if ($hoy >= (int) get_option('uomas_tt_tope', 13) || time() - $ult < 30 * MINUTE_IN_SECONDS) { return; }
    $cand = array(); $up = wp_upload_dir();
    foreach (uofab_pub_lista() as $id => $p) { if (!empty($p['res']['instagram']['id']) && (int) $p['t'] >= $ini && time() - (int) $p['t'] < 20 * HOUR_IN_SECONDS) { $cand['o' . $id] = array('t' => (int) $p['t'], 'id' => (int) $id, 'f' => 'uo-fab/' . (int) $id . '.mp4'); } }
    foreach ((array) get_option('uoed_trab', array()) as $k => $x) { if (!empty($x['pub']['instagram']['id']) && (int) ($x['pub_t'] ?? 0) >= $ini && time() - (int) $x['pub_t'] < 20 * HOUR_IN_SECONDS) { $cand['e' . $k] = array('t' => (int) $x['pub_t'], 'ed' => $x, 'f' => 'uo-fab/ed/' . $k . '.mp4'); } }
    uasort($cand, function ($a, $b) { return $a['t'] <=> $b['t']; });
    foreach ($cand as $k => $c) {
        if (isset($e['tt'][$k]) || !is_readable($up['basedir'] . '/' . $c['f'])) { continue; }
        if (isset($c['id'])) { $d = uosoc_datos($c['id']); if (!uomas_vigente($c['id']) || !is_array($d)) { $e['tt'][$k] = array('t' => $ult, 'err' => 'la oferta cambió o caducó'); uomas_guarda($e); continue; } $txt = uosoc_texto($d, 'instagram'); }
        else { if (uoed_vigente($c['ed']) !== true) { $e['tt'][$k] = array('t' => $ult, 'err' => 'caducó'); uomas_guarda($e); continue; } $txt = uoed_texto($c['ed']); }
        $ch = ''; $can = null; foreach ((uobuf_cfg()['canales'] ?? array()) as $i => $x) { if ($x['s'] === 'tiktok' && !empty($x['on'])) { $ch = $i; $can = $x; break; } }
        if ($ch === '') { return; }
        if (function_exists('uobuf_cabe') && !uobuf_cabe($ch, 'tiktok', function_exists('uobuf_reserva') ? uobuf_reserva($ch) : 0)) { return; } /* tope de 24 h de Buffer: espera sin gastar la oferta */
        $e['tt'][$k] = array('t' => time(), 'err' => 'enviando'); uomas_guarda($e); /* se apunta antes: si algo se corta, no se duplica */
        list($as, $er) = uobuf_subir($up['baseurl'] . '/' . $c['f'], $can['o']);
        $r = $er !== '' ? array('err' => $er) : uobuf_enviar(999999, array('tt' => mb_substr($txt, 0, 2000)), $ch, $can, $as);
        $e = uomas_est(); $e['tt'][$k] = array('t' => time()) + (!empty($r['ok']) ? array('ok' => $r['ok']) : array('err' => mb_substr((string) $r['err'], 0, 160))); uomas_guarda($e);
        if (!empty($r['err']) && preg_match('/maximum|limit/i', $r['err'])) { unset($e['tt'][$k]); uomas_guarda($e); /* no fue culpa del video: se intenta después */ update_option('uomas_tt_pausa', time() + 6 * HOUR_IN_SECONDS, false); }
        uomas_log('TikTok ' . $k . ': ' . (!empty($r['ok']) ? 'entregado a Buffer' : 'ERROR ' . $r['err'])); return;
    }
}
/* 2 y 3) Elegir ofertas y pedir los clips */
function uomas_elegir() {
    $e = uomas_est(); $f = wp_date('Y-m-d'); if (($e['hoy']['f'] ?? '') === $f || (int) wp_date('G') < 5) { return; }
    $q = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 400, 'fields' => 'ids', 'no_found_rows' => true, 'date_query' => array(array('after' => '5 days ago')),
        'meta_query' => array(array('key' => '_uofab_hecho', 'compare' => 'NOT EXISTS'))));
    $c = array('ml' => array(), 'sh' => array());
    foreach ($q as $id) {
        if (!has_post_thumbnail($id) || get_post_meta($id, 're_post_expired', true) === '1') { continue; }
        $pr = uofab_num(get_post_meta($id, 'rehub_offer_product_price', true)); $an = uofab_num(get_post_meta($id, 'rehub_offer_product_price_old', true)); if ($pr < 60) { continue; }
        $t = !get_option('uomas_ml_off') && uorfb_enlace($id) !== '' ? 'ml' : (!get_option('uomas_sh_off') && has_term('shein', 'dealstore', $id) ? 'sh' : ''); if ($t === '') { continue; }
        $c[$t][$id] = uofab_puntos(array('titulo' => get_the_title($id), 'precio' => $pr, 'antes' => $an));
    }
    /* clips de Mercado Libre o SHEIN ya hechos y que nadie ha publicado: se usan primero, sin gastar otra producción */
    $listos = array('ml' => array(), 'sh' => array());
    foreach (glob(uofab_dir() . '/*.mp4') ?: array() as $f1) {
        $id = (int) basename($f1, '.mp4'); if ($id <= 0 || time() - filemtime($f1) > 4 * DAY_IN_SECONDS || filesize($f1) < 500000 || isset($e['clips'][$id]) || uoreel_publicado_ok($id) || !uomas_vigente($id) || !uofv_aprobado('clip', $id)) { continue; }
        if (!get_option('uomas_ml_off') && uorfb_enlace($id) !== '') { $listos['ml'][] = $id; } elseif (!get_option('uomas_sh_off') && has_term('shein', 'dealstore', $id)) { $listos['sh'][] = $id; }
    }
    $cola = get_option('uofab_cola', array()); $cola = is_array($cola) ? $cola : array(); $el = array();
    foreach (array('ml' => 3, 'sh' => 4) as $t => $n) {
        foreach ($e['clips'] as $id => $x) { if ($x['tipo'] === $t && $x['st'] === 'haciendo' && time() - (int) $x['t'] < 4 * DAY_IN_SECONDS && uomas_vigente($id) && ($n > 0)) { uomas_reserva($id); $n--; } }
        foreach (array_slice($listos[$t], 0, $n) as $id) { $e['clips'][$id] = array('tipo' => $t, 't' => time(), 'st' => 'haciendo'); uomas_reserva($id); $el[] = $t . ' ' . $id . ' (ya hecho)'; $n--; }
        arsort($c[$t]); foreach (array_slice(array_keys($c[$t]), 0, $n) as $id) {
        $cola[] = array('id' => (int) $id, 'fase' => 'hacer', 't' => time()); update_post_meta($id, '_uofab_hecho', time()); $e['clips'][$id] = array('tipo' => $t, 't' => time(), 'st' => 'haciendo'); uomas_reserva($id); $el[] = $t . ' ' . $id;
    } }
    update_option('uofab_cola', $cola, false); $e['hoy'] = array('f' => $f, 'h' => array()); uomas_guarda($e); uomas_log('escogidas: ' . ($el ? implode(', ', $el) : 'ninguna'));
}
/* Publicar a su hora */
function uomas_salir() {
    $e = uomas_est(); $ahora = (int) wp_date('G') * 60 + (int) wp_date('i');
    /* a) los que tiene la PC */
    foreach ($e['clips'] as $id => $x) {
        if ($x['st'] !== 'pc') { continue; }
        $q = uorfb_cola(); $r = $q['m' . $id] ?? null; $s = $r['estado'] ?? 'fallo';
        if ($s === 'espera' && time() - (int) $x['tp'] > 50 * MINUTE_IN_SECONDS) { $s = 'fallo'; $q['m' . $id]['estado'] = 'fallo'; uorfb_guarda($q); }
        if ($s === 'enviado' && time() - (int) ($r['te'] ?? 0) > 25 * MINUTE_IN_SECONDS) { $s = 'dudoso'; $q['m' . $id]['estado'] = 'dudoso'; uorfb_guarda($q); }
        if (in_array($s, array('espera', 'enviado'), true)) { continue; }
        $p = uofab_pub_lista(); $fb = $s === 'fallo' ? array() : array('facebook' => array('id' => $s === 'publicado' ? 'pc-boton' : 'pc-dudoso'));
        $p[$id] = array('t' => time(), 'res' => $fb); if ($fb) { $p[$id]['t_fb'] = time(); } uofab_pub_guarda($p);
        $e['clips'][$id]['st'] = 'hecho'; $e['clips'][$id]['fb'] = $s; uomas_guarda($e);
        $res = uofab_publicar($id); uomas_log('#' . $id . ' Mercado Libre: Facebook ' . ($s === 'publicado' ? 'con botón' : ($s === 'dudoso' ? 'EN DUDA, revisar' : 'sin botón (' . ($r['det'] ?? '') . ')')) . ' · ' . mb_substr(wp_json_encode($res['res'] ?? $res), 0, 140)); return;
    }
    /* b) los que tocan ahora */
    foreach (uomas_horas() as $t => $hs) { foreach ($hs as $h) {
        list($a, $b) = array_map('intval', explode(':', $h)); $m = $a * 60 + $b; if ($ahora < $m || $ahora > $m + 100 || !empty($e['hoy']['h'][$h])) { continue; }
        foreach ($e['clips'] as $id => $x) {
            if ($x['tipo'] !== $t || $x['st'] !== 'haciendo') { continue; }
            $res = ($pl = uofab_pub_lista()) && ($pl[$id]['res']['facebook']['pend'] ?? '') === 'reserva';
            if (time() - (int) $x['t'] > 4 * DAY_IN_SECONDS || !uomas_vigente($id) || (!$res && uoreel_publicado_ok($id))) { uomas_suelta($id); $e['clips'][$id]['st'] = 'descartado'; uomas_guarda($e); continue; }
            $f = uofab_dir() . '/' . $id . '.mp4'; if (!file_exists($f) || filesize($f) < 500000 || !uofv_aprobado('clip', $id)) { continue; }
            $e['hoy']['h'][$h] = $id; uomas_suelta($id);
            if ($t === 'ml' && uorfb_pc_viva()) {
                $q = uorfb_cola(); $q['m' . $id] = array('t' => time(), 'video' => uofab_url($id . '.mp4'), 'texto' => mb_substr(uosoc_texto(uosoc_datos($id), 'facebook'), 0, 2000), 'enlace' => uorfb_enlace($id), 'oferta' => (int) $id, 'modo' => 'activo', 'estado' => 'espera', 'n' => 0); uorfb_guarda($q);
                $e['clips'][$id]['st'] = 'pc'; $e['clips'][$id]['tp'] = time(); uomas_guarda($e);
                $p = uofab_pub_lista(); $p[$id] = array('t' => time(), 'res' => array('facebook' => array('pend' => 'pc'))); uofab_pub_guarda($p); /* para que el 474 no lo tome */
                uomas_log('#' . $id . ' en la PC para salir con botón'); return;
            }
            $e['clips'][$id]['st'] = 'hecho'; uomas_guarda($e); $res = uofab_publicar($id); uomas_log('#' . $id . ' ' . $t . ' publicado: ' . mb_substr(wp_json_encode($res['res'] ?? $res), 0, 180)); return;
        }
    } }
}
function uomas_paso() {
    if (get_option('uomas_off') || get_option('uo_pausa_trabajos') || get_transient('uomas_lock')) { return; }
    foreach (array('uofab_publicar', 'uofab_datos', 'uorfb_cola', 'uofv_aprobado', 'uoreel_publicado_ok', 'uosoc_datos', 'uoed_vigente') as $f) { if (!function_exists($f)) { uomas_log('falta ' . $f); return; } }
    set_transient('uomas_lock', 1, 900); uomas_elegir(); uomas_salir(); uomas_tiktok(); delete_transient('uomas_lock');
}
/* v1.1: el servidor no puede leer sus propias fotos por https (certificado interno, error 60), y los clips que no son de Amazon se quedaban sin foto.
   Las fotos de nuestra carpeta uploads se leen del disco. Solo GET, solo imágenes, solo dentro de uploads. */
add_filter('pre_http_request', function ($pre, $a, $u) {
    if ($pre !== false || strtoupper($a['method'] ?? 'GET') !== 'GET') { return $pre; }
    $up = wp_upload_dir(); $u = strtok($u, '?'); if (strpos($u, $up['baseurl'] . '/') !== 0 || !preg_match('/\.(jpe?g|png|webp)$/i', $u, $m)) { return $pre; }
    $f = realpath($up['basedir'] . rawurldecode(substr($u, strlen($up['baseurl'])))); $b = realpath($up['basedir']); if (!$f || strpos($f, $b . '/') !== 0 || !is_readable($f)) { return $pre; }
    $d = file_get_contents($f); if (!empty($a['stream']) && !empty($a['filename'])) { file_put_contents($a['filename'], $d); $d = ''; }
    return array('headers' => array('content-type' => strtolower($m[1]) === 'png' ? 'image/png' : (strtolower($m[1]) === 'webp' ? 'image/webp' : 'image/jpeg')), 'body' => $d, 'response' => array('code' => 200, 'message' => 'OK'), 'cookies' => array(), 'filename' => $a['filename'] ?? null);
}, 5, 3);
add_action('uomas_ev', 'uomas_paso');
add_filter('cron_schedules', function ($s) { $s['uomas10'] = array('interval' => 600, 'display' => 'Cada 10 min (más videos)'); return $s; });
add_action('init', function () { if (!get_option('uomas_ini')) { update_option('uomas_ini', time() - 8 * HOUR_IN_SECONDS, false); } if (!wp_next_scheduled('uomas_ev')) { wp_schedule_event(time() + 120, 'uomas10', 'uomas_ev'); } });
add_action('wp_ajax_uomas', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } wp_send_json(array('ok' => true, 'est' => uomas_est(), 'log' => array_slice((array) get_option('uomas_log', array()), 0, 25), 'sig' => wp_next_scheduled('uomas_ev'))); });
}
