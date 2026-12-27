/**
 * UO-HISTORIAS3D v1.1 (24 dic 2026) · El sitio atiende la cola de los videos con historia sin depender de la PC de Sergio.
 * Lee historias3d/cola.json del repositorio (cada 5 min) y hace dos cosas:
 *   voces:    {"505":{"voz":"Fenrir","texto":"..."}}  -> genera la voz y la deja en historias3d/voces/505.wav
 *   publicar: {"505":{"mp4":"<sha1>","img":"<sha1>","txt":"<sha1>"}} -> baja video, imagen y textos (assets/campana/s505.json), comprueba las huellas
 *             y los programa en uocamp_serie. No toca un episodio que ya salió. No publica nada por su cuenta: publica UO-CAMPAÑA a su hora.
 * Antes de cada salida revisa que la oferta del video siga viva ("oferta": id); si caducó, lo detiene y lo apunta.
 * Cada 6 h deja historias3d/ofertas.json con las ofertas vivas (id, título, código ULTRA, enlace) para elegir el producto del siguiente video.
 * Deja el resultado en historias3d/estado.json. Apagar: opción uoh3_off=1.
 */
if (!function_exists('uoh3_paso')) {
function uoh3_log($t) { $l = get_option('uoh3_log', array()); if (!is_array($l)) { $l = array(); } array_unshift($l, wp_date('Y-m-d H:i', null, new DateTimeZone('America/Cancun')) . ' · ' . $t); update_option('uoh3_log', array_slice($l, 0, 60), false); }
function uoh3_bajar($ruta) { $r = uofab_gh('GET', '/repos/' . UOFAB_REPO . '/contents/' . $ruta . '?ref=main', null, true); return (int) $r[0] === 200 ? $r[2] : ''; }
function uoh3_instalar($id, $q) {
    $est = function_exists('uocamp_est') ? uocamp_est() : array(); if (!empty($est[$id])) { return 'ya salió, no se toca'; }
    $b = array('mp4' => uoh3_bajar('salida-3d/' . $id . '.mp4'), 'img' => uoh3_bajar('salida-3d/' . $id . '-historia.jpg'), 'txt' => uoh3_bajar('assets/campana/s' . $id . '.json'));
    foreach ($b as $k => $x) { if ($x === '' || !hash_equals(sha1($x), strtolower((string) ($q[$k] ?? '')))) { return 'la huella de ' . $k . ' no coincide'; } }
    if (substr($b['mp4'], 4, 4) !== 'ftyp' || strlen($b['mp4']) > 19.8e6 || substr($b['img'], 0, 2) !== "\xFF\xD8") { return 'archivo no válido'; }
    $t = json_decode($b['txt'], true); if (!is_array($t) || empty($t['tg']) || !preg_match('/^20\d\d-\d\d-\d\d \d\d:\d\d$/', (string) ($t['t'] ?? ''))) { return 'textos no válidos'; }
    if (uocamp_ts($t['t']) < time()) { return 'la hora ya pasó'; }
    $p = array('t' => $t['t'], 'oferta' => (int) ($t['oferta'] ?? 0));
    foreach (array('tg', 'wa', 'fb', 'ig', 'th', 'tt', 'yt', 'yt_titulo') as $k) { if (!empty($t[$k])) { $p[$k] = sanitize_textarea_field($t[$k]); } }
    $up = wp_upload_dir(); $d = $up['basedir'] . '/uo-campana'; wp_mkdir_p($d); $v = substr($q['mp4'], 0, 6);
    if (!file_put_contents("$d/s$id-$v.mp4", $b['mp4']) || !file_put_contents("$d/s$id-$v.jpg", $b['img'])) { return 'no pude guardar en el servidor'; }
    $m = get_option('uocamp_media', array()); $m = is_array($m) ? $m : array(); $m['s' . $id] = $up['baseurl'] . "/uo-campana/s$id-$v.mp4"; $m['s' . $id . 'h'] = $up['baseurl'] . "/uo-campana/s$id-$v.jpg"; update_option('uocamp_media', $m, false);
    $s = get_option('uocamp_serie', array()); $s = is_array($s) ? $s : array(); $s[$id] = $p; update_option('uocamp_serie', $s, false);
    $l = uoh3_bajar('salida-3d/' . $id . '-wa.mp4'); if (substr($l, 4, 4) === 'ftyp' && strlen($l) < 9.5e6) { file_put_contents("$d/s$id-$v-wa.mp4", $l); } /* copia ligera para WhatsApp (límite 10 MB) */
    return '';
}
function uoh3_paso() {
    if (get_option('uoh3_off') === '1' || !function_exists('uofab_gh') || !function_exists('uocamp_ts') || get_transient('uoh3_lock')) { return; }
    set_transient('uoh3_lock', 1, 420); $e = get_option('uoh3_est', array()); $e = is_array($e) ? $e : array(); $antes = wp_json_encode($e);
    /* ofertas vivas */
    $s = get_option('uocamp_serie', array()); $cam = 0;
    foreach ((is_array($s) ? $s : array()) as $id => $p) {
        $x = empty($p['oferta']) || !empty($p['off']) ? null : uocamp_ts($p['t']) - time(); if ($x === null || $x < 0 || $x > 1800) { continue; }
        if (get_post_status($p['oferta']) !== 'publish' || get_post_meta($p['oferta'], 're_post_expired', true) === '1') { $s[$id]['off'] = 1; $cam = 1; $e['pub'][$id] = array('err' => 'la oferta caducó: detenido antes de salir'); uoh3_log("#$id detenido: la oferta caducó"); }
    }
    if ($cam) { update_option('uocamp_serie', $s, false); }
    if (time() - (int) get_option('uoh3_of', 0) > 6 * HOUR_IN_SECONDS && function_exists('uocod_de')) {
        update_option('uoh3_of', time(), false); $o = array();
        foreach (get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 350, 'fields' => 'ids', 'date_query' => array(array('after' => '14 days ago')), 'no_found_rows' => true,
            'meta_query' => array('relation' => 'OR', array('key' => 're_post_expired', 'value' => '1', 'compare' => '!='), array('key' => 're_post_expired', 'compare' => 'NOT EXISTS')))) as $i) {
            $o[] = array('id' => $i, 'titulo' => html_entity_decode(get_the_title($i), ENT_QUOTES), 'codigo' => uocod_de($i), 'enlace' => get_permalink($i), 'tienda' => implode(', ', (array) wp_get_post_terms($i, 'dealstore', array('fields' => 'names'))), 'fecha' => get_the_date('Y-m-d', $i)); }
        if ($o) { uofab_commit(array('historias3d/ofertas.json' => "[\n" . implode(",\n", array_map(function ($x) { return wp_json_encode($x, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }, $o)) . "\n]"), 'Ofertas vivas para las historias'); }
    }
    $c = json_decode(uoh3_bajar('historias3d/cola.json'), true);
    foreach ((array) ($c['voces'] ?? array()) as $id => $q) {
        $id = (int) $id; $k = md5(wp_json_encode($q)); $y = $e['voz'][$id] ?? array();
        if ($id < 501 || $id > 899 || empty($q['texto']) || mb_strlen($q['texto']) > 1500 || (($y['k'] ?? '') === $k && (!empty($y['ok']) || ($y['n'] ?? 0) >= 4))) { continue; }
        $r = uofab_tts($q['texto'], ($q['voz'] ?? '') === 'Kore' ? 'Kore' : 'Fenrir', true); $n = ($y['k'] ?? '') === $k ? (int) ($y['n'] ?? 0) + 1 : 1;
        $g = !empty($r['wav']) ? uofab_commit(array("historias3d/voces/$id.wav" => $r['wav']), "Voz de la historia $id") : ($r['error'] ?? 'sin voz');
        $e['voz'][$id] = array('k' => $k, 'n' => $n) + ($g === true ? array('ok' => 1) : array('err' => mb_substr((string) $g, 0, 160))); uoh3_log("#$id voz: " . ($g === true ? 'lista' : 'ERROR ' . $g)); break;
    }
    foreach ((array) ($c['publicar'] ?? array()) as $id => $q) {
        $id = (int) $id; $k = md5(wp_json_encode($q)); $y = $e['pub'][$id] ?? array(); if ($id < 501 || ($id > 899 && ($id < 7001 || $id > 7999)) || (($y['k'] ?? '') === $k && (!empty($y['ok']) || ($y['n'] ?? 0) >= 3))) { continue; }
        $n = ($y['k'] ?? '') === $k ? (int) ($y['n'] ?? 0) + 1 : 1; $g = uoh3_instalar($id, $q); $e['pub'][$id] = array('k' => $k, 'n' => $n) + ($g === '' ? array('ok' => 1, 't' => get_option('uocamp_serie')[$id]['t']) : array('err' => $g)); uoh3_log("#$id " . ($g === '' ? 'programado' : 'ERROR ' . $g)); break;
    }
    /* resultado de cada red, sin secretos */
    $red = array(); foreach (uocamp_est() as $id => $x) { if (($id >= 501 && $id <= 899) || ($id >= 7001 && $id <= 7999)) { foreach ((array) $x as $k => $v) { if (is_array($v)) { $red[$id][$k] = !empty($v['ok']) ? 'ok' : (!empty($v['err']) ? 'ERROR ' . mb_substr((string) $v['err'], 0, 120) : 'en proceso'); } } } }
    if (function_exists('uobuf_est')) { $cn = uobuf_cfg()['canales'] ?? array(); foreach (uobuf_est() as $id => $x) { foreach ($x as $h => $v) { $red[$id][($cn[$h]['s'] ?? '?') . ' ' . ($cn[$h]['n'] ?? '')] = !empty($v['ok']) ? ($v['st'] ?? '') . ' ' . ($v['url'] ?? '') : 'ERROR ' . mb_substr((string) ($v['err'] ?? ''), 0, 120); } } }
    $e['redes'] = $red; update_option('uoh3_est', $e, false);
    if (wp_json_encode($e) !== $antes) { uofab_commit(array('historias3d/estado.json' => wp_json_encode($e + array('registro' => array_slice((array) get_option('uoh3_log', array()), 0, 25)), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), 'Estado de las historias'); }
    delete_transient('uoh3_lock');
}
add_action('uoh3_paso', 'uoh3_paso');
add_filter('cron_schedules', function ($s) { $s['uoh35'] = array('interval' => 300, 'display' => 'Cada 5 min (historias 3D)'); return $s; });
add_action('init', function () { if (!wp_next_scheduled('uoh3_paso')) { wp_schedule_event(time() + 90, 'uoh35', 'uoh3_paso'); } });
}
