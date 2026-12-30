/**
 * UO-BUFFER v1.4 (26 dic 2026, 15:20: los videos que Buffer tiene apartados para otro día ya no gastan lugar hoy; ocupan lugar cuando de verdad salen)
 * v1.3 (26 dic 2026, tarde: Sergio pidió publicar hasta el tope todos los días. Cada video va a UN canal de YouTube (id par o non) para que salgan dos distintos al día; si un canal queda libre se llena con un video anterior que nunca salió ahí; y se guarda lugar en TikTok para las historias del día)
 * v1.2 (26 dic 2026: pregunta menos a Buffer, que deja 600 consultas cada 24 h; si no cabe por el tope diario, espera y se reintenta solo hasta 3 días) · Los videos con historia salen también en TikTok y YouTube Shorts por medio de Buffer.
 * Pantalla: Herramientas -> TikTok y YouTube (Buffer) (tools.php?page=uo-buffer). Sergio pega ahí su clave; nadie más la ve y no se vuelve a mostrar.
 * Toma los videos del plan de campañas (uocamp_plan): 8001-9999 = campaña diaria por función (solo TikTok), ids 501-899 y las felicitaciones en video. Cuando llega su hora sube el archivo a Buffer
 * y lo publica en cada canal encendido. Un envío por canal y video: si la respuesta es dudosa NO repite (para no duplicar), solo avisa.
 * Apagar: opción uobuf_off=1 o desactivar este snippet. Estado: uobuf_est. Registro: uobuf_log. No toca las demás redes.
 */
if (!function_exists('uobuf_cfg')) {
function uobuf_cfg() { $c = get_option('uobuf_cfg', array()); return is_array($c) ? $c : array(); }
function uobuf_log($t) { $l = get_option('uobuf_log', array()); if (!is_array($l)) { $l = array(); } array_unshift($l, wp_date('d M H:i', null, new DateTimeZone('America/Cancun')) . ' · ' . $t); update_option('uobuf_log', array_slice($l, 0, 60), false); }
/* Devuelve array(codigo_http, datos, mensaje_de_error) */
function uobuf_api($q, $vars = array()) {
    $k = uobuf_cfg()['clave'] ?? ''; if ($k === '') { return array(0, null, 'falta la clave'); }
    $b = array('query' => $q); if ($vars) { $b['variables'] = $vars; }
    $r = wp_remote_post('https://api.buffer.com', array('timeout' => 60, 'headers' => array('Authorization' => 'Bearer ' . $k, 'Content-Type' => 'application/json'), 'body' => wp_json_encode($b)));
    if (is_wp_error($r)) { return array(0, null, $r->get_error_message()); }
    $c = (int) wp_remote_retrieve_response_code($r); $j = json_decode(wp_remote_retrieve_body($r), true);
    $e = isset($j['errors'][0]['message']) ? $j['errors'][0]['message'] : ($c === 200 ? '' : 'HTTP ' . $c);
    return array($c, $j['data'] ?? null, mb_substr((string) $e, 0, 220));
}
/* Lee la organización y los canales de Buffer y los guarda. Los de TikTok y YouTube quedan encendidos la primera vez. */
function uobuf_canales_leer() {
    list(, $d, $e) = uobuf_api('query { account { organizations { id name } } }');
    if ($e !== '' || empty($d['account']['organizations'])) { return $e !== '' ? $e : 'Buffer no devolvió ninguna organización'; }
    $c = uobuf_cfg(); $antes = $c['canales'] ?? array(); $c['canales'] = array();
    foreach ($d['account']['organizations'] as $o) {
        list(, $x, $e) = uobuf_api('query($o: OrganizationId!) { channels(input: {organizationId: $o}) { id name service } }', array('o' => $o['id']));
        if ($e !== '') { return $e; }
        foreach ((array) ($x['channels'] ?? array()) as $h) {
            $s = strtolower((string) $h['service']);
            if (!in_array($s, array('tiktok', 'youtube'), true)) { continue; } /* las demás redes ya las publica el sitio */
            $c['canales'][$h['id']] = array('n' => $h['name'], 's' => $s, 'o' => $o['id'], 'on' => $antes[$h['id']]['on'] ?? 1);
        }
    }
    $c['leido'] = time(); update_option('uobuf_cfg', $c, false); return '';
}
function uobuf_plan() {
    $o = array(); if (!function_exists('uocamp_plan')) { return $o; }
    foreach (uocamp_plan() as $id => $p) { if ((($id >= 501 && $id <= 899) || ($id >= 7001 && $id <= 9999) || in_array($id, array(300, 401, 402), true)) && uocamp_esvideo($p['media']) && empty($p['sintt'])) { $o[$id] = $p; } }
    return $o;
}
function uobuf_est() { $e = get_option('uobuf_est', array()); return is_array($e) ? $e : array(); }
function uobuf_guarda($id, $ch, $x) { $e = uobuf_est(); $e[$id][$ch] = $x; update_option('uobuf_est', $e, false); }
/* Topes de Buffer medidos: cuentan las últimas 24 horas, no el día. YouTube 1 por canal; TikTok 15 (se deja uno libre). */
function uobuf_cabe($ch, $s, $aparta = 0) {
    $de = time() - DAY_IN_SECONDS - 600; $n = 0; $l = array();
    foreach (uobuf_est() as $c) { if (!empty($c[$ch])) { $l[] = $c[$ch]; } }
    if ($s === 'tiktok') { $m = get_option('uomas_est', array()); foreach ((array) ($m['tt'] ?? array()) as $x) { $l[] = $x; } }
    foreach ($l as $x) { if (!empty($x['ok']) && $x['ok'] !== 'no-aplica' && ($x['st'] ?? '') !== 'error' && !(($x['st'] ?? '') === 'scheduled' && (int) ($x['due'] ?? 0) > time() + 1800) && max((int) $x['t'], (int) ($x['salio'] ?? 0)) > $de) { $n++; } }
    return $n < ($s === 'youtube' ? 1 : 14 - $aparta);
}
/* A qué canal de YouTube le toca cada video: se reparten por número par o non */
function uobuf_toca($id, $ch, $canales) {
    $y = array(); foreach ($canales as $i => $h) { if ($h['s'] === 'youtube' && !empty($h['on'])) { $y[] = (string) $i; } } sort($y);
    if ($id >= 7001) { return !in_array((string) $ch, $y, true); } /* cupones del día: a YouTube no (1 al día por canal, es de las historias) */
    if (!in_array((string) $ch, $y, true) || count($y) < 2) { return true; }
    return $y[$id % count($y)] === (string) $ch;
}
/* Cuántas historias faltan por salir en TikTok (las de las últimas 10 h y las próximas 14): el 832 les deja ese lugar */
function uobuf_reserva($ch) {
    $n = 0; $a = time(); $e = uobuf_est();
    foreach (uobuf_plan() as $id => $p) { $t = uocamp_ts($p['t']); if ($t > $a - 10 * HOUR_IN_SECONDS && $t < $a + 14 * HOUR_IN_SECONDS && empty($e[$id][$ch]['ok']) && empty($e[$id][$ch]['duda'])) { $n++; } }
    return min(5, $n);
}
/* Canal de YouTube con lugar y sin nada esperando: sube el video anterior más nuevo que nunca salió ahí. Uno por vuelta, de 9:00 a 21:59. */
function uobuf_relleno($c) {
    $h0 = (int) wp_date('G', null, new DateTimeZone('America/Cancun')); $a = time(); if ($h0 < 9 || $h0 > 21 || get_option('uobuf_sin_relleno')) { return; }
    $e = uobuf_est(); $plan = uobuf_plan();
    foreach ($c['canales'] as $ch => $h) {
        if ($h['s'] !== 'youtube' || empty($h['on']) || !uobuf_cabe($ch, 'youtube')) { continue; }
        $cand = array(); $viene = false;
        foreach ($plan as $id => $p) {
            $t = uocamp_ts($p['t']); $x = $e[$id][$ch] ?? array(); if (!empty($x['ok']) || !empty($x['duda']) || (int) ($x['n'] ?? 0) >= 2) { continue; }
            if (uobuf_toca($id, $ch, $c['canales']) && $t > $a - 10 * HOUR_IN_SECONDS && $t < $a + 8 * HOUR_IN_SECONDS) { $viene = true; break; } /* hay uno nuevo en camino: el lugar es suyo */
            if ($t > $a - 10 * HOUR_IN_SECONDS || $t < $a - 45 * DAY_IN_SECONDS || $id < 501 || $id >= 7001 || ($id >= 600 && $id < 811)) { continue; }
            if (preg_match('/navid|nochebuena|posada|santa|pi[ñn]ata|a[ñn]o nuevo|reyes|buen fin|regalo/iu', $p['tg'] . ' ' . uobuf_titulo($p))) { continue; } /* de temporada no */
            $cand[$id] = $t;
        }
        if ($viene || !$cand) { continue; } arsort($cand); $id = (int) array_key_first($cand); $p = $plan[$id];
        list($as, $er) = uobuf_subir(uocamp_media($p['media']), $h['o']); $r = $er !== '' ? array('err' => $er, 't' => $a) : uobuf_enviar($id, $p, $ch, $h, $as);
        if (!empty($r['err'])) { $r['n'] = uobuf_es_tope($r['err']) ? 0 : (int) ($e[$id][$ch]['n'] ?? 0) + 1; }
        uobuf_guarda($id, $ch, $r); uobuf_log('#' . $id . ' youtube ' . $h['n'] . ' (video anterior): ' . (!empty($r['ok']) ? 'entregado a Buffer' : 'ERROR ' . $r['err'])); return;
    }
}
function uobuf_es_tope($t) { return (bool) preg_match('/daily posting limit|maximum number|too many requests/i', (string) $t); }
/* Sube el mp4 local a Buffer. Devuelve array(id_del_archivo, error) */
function uobuf_subir($url, $org) {
    $up = wp_upload_dir(); $ruta = str_replace($up['baseurl'], $up['basedir'], $url);
    if ($ruta === $url || !is_readable($ruta)) { return array('', 'no encuentro el archivo en el servidor'); }
    $b = file_get_contents($ruta); if (strlen($b) > 95e6) { return array('', 'el video pesa más de 95 MB'); }
    $r = wp_remote_post('https://uploads.buffer.com/uploads', array('timeout' => 180, 'headers' => array('Authorization' => 'Bearer ' . (uobuf_cfg()['clave'] ?? ''), 'Tus-Resumable' => '1.0.0', 'Content-Type' => 'application/offset+octet-stream',
        'Upload-Length' => (string) strlen($b), 'Upload-Metadata' => 'filename ' . base64_encode(basename($ruta)) . ',organizationId ' . base64_encode($org)), 'body' => $b));
    if (is_wp_error($r)) { return array('', 'subida: ' . $r->get_error_message()); }
    $c = (int) wp_remote_retrieve_response_code($r); $j = json_decode(wp_remote_retrieve_body($r), true); $id = $j['id'] ?? ($j['asset']['id'] ?? '');
    return ($c >= 200 && $c < 300 && $id !== '') ? array($id, '') : array('', 'subida HTTP ' . $c . ' ' . mb_substr(wp_strip_all_tags(wp_remote_retrieve_body($r)), 0, 160));
}
function uobuf_texto($id, $p, $s) {
    if (!empty($p[$s === 'tiktok' ? 'tt' : 'yt'])) { return $p[$s === 'tiktok' ? 'tt' : 'yt']; }
    if ($s === 'tiktok') { return mb_substr(uocamp_texto($p, 'ig'), 0, 2100); }
    return mb_substr(uocamp_texto($p, 'fb'), 0, 4500) . "\n#Shorts";
}
function uobuf_titulo($p) {
    $t = !empty($p['yt_titulo']) ? $p['yt_titulo'] : trim(preg_replace('/[^\p{L}\p{N}\p{P}\p{Z}]/u', '', strtok((string) $p['tg'], "\n")));
    $t = str_replace(array('<', '>'), '', $t); return mb_strlen($t) > 98 ? rtrim(mb_substr($t, 0, 95)) . '…' : $t;
}
function uobuf_enviar($id, $p, $ch, $h, $asset) {
    $yt = $h['s'] === 'youtube';
    $in = array('channelId' => $ch, 'text' => uobuf_texto($id, $p, $h['s']), 'schedulingType' => 'automatic', 'mode' => 'shareNow', 'needsApproval' => false,
        'assets' => array(array('video' => $yt ? array('id' => $asset) : array('id' => $asset, 'metadata' => array('thumbnailOffset' => 5000)))),
        'metadata' => $yt ? array('youtube' => array('title' => uobuf_titulo($p), 'categoryId' => '27', 'privacy' => 'public', 'madeForKids' => false, 'type' => 'short'))
                          : array('tiktok' => array('isBrandedContent' => $id >= 501, 'isBrandOrganic' => $id < 501, 'isAiGenerated' => true)));
    list($c, $d, $e) = uobuf_api('mutation($i: CreatePostInput!) { createPost(input: $i) { __typename ... on PostActionSuccess { post { id status } } ... on MutationError { message } } }', array('i' => $in));
    $x = $d['createPost'] ?? array();
    if (!empty($x['post']['id'])) { return array('ok' => $x['post']['id'], 'st' => $x['post']['status'] ?? '', 't' => time()); }
    return array('err' => $e !== '' ? $e : ($x['message'] ?? 'respuesta sin publicación'), 't' => time(), 'duda' => $c === 0 ? 1 : 0);
}
function uobuf_paso() {
    $c = uobuf_cfg(); if (empty($c['clave']) || empty($c['canales']) || get_option('uobuf_off') === '1' || get_transient('uobuf_lock')) { return; }
    set_transient('uobuf_lock', 1, 600); $ahora = time(); $e = uobuf_est(); $hecho = 0;
    foreach (uobuf_plan() as $id => $p) {
        $t = uocamp_ts($p['t']); if ($t > $ahora || $ahora - $t > 72 * HOUR_IN_SECONDS || $hecho) { continue; } $vieja = $ahora - $t > 10 * HOUR_IN_SECONDS;
        $sub = array();
        foreach ($c['canales'] as $ch => $h) {
            $x = $e[$id][$ch] ?? null; if (empty($h['on']) || !uobuf_toca($id, $ch, $c['canales']) || !empty($x['ok']) || !empty($x['duda']) || (int) ($x['n'] ?? 0) >= 2) { continue; }
            if (($vieja && empty($x['espera'])) || (int) ($x['sig'] ?? 0) > $ahora) { continue; } /* después de 10 h solo sigue lo que quedó esperando turno */
            if (!uobuf_cabe($ch, $h['s'])) { if (empty($x['espera'])) { uobuf_guarda($id, $ch, array('espera' => 1, 't' => $ahora)); uobuf_log('#' . $id . ' ' . $h['s'] . ' ' . $h['n'] . ': espera turno (tope de 24 h)'); } continue; }
            if (!isset($sub[$h['o']])) { $sub[$h['o']] = uobuf_subir(uocamp_media($p['media']), $h['o']); }
            list($as, $er) = $sub[$h['o']];
            $r = $er !== '' ? array('err' => $er, 't' => $ahora) : uobuf_enviar($id, $p, $ch, $h, $as);
            if (!empty($r['err']) && empty($r['duda']) && uobuf_es_tope($r['err'])) { uobuf_guarda($id, $ch, array('espera' => 1, 't' => $ahora, 'sig' => $ahora + (stripos($r['err'], 'too many') !== false ? 20 * MINUTE_IN_SECONDS : 2 * HOUR_IN_SECONDS), 'det' => $r['err'])); $hecho = 1; uobuf_log('#' . $id . ' ' . $h['s'] . ' ' . $h['n'] . ': no cupo hoy, se reintenta solo'); continue; }
            if (!empty($r['err'])) { $r['n'] = (int) ($x['n'] ?? 0) + 1; }
            uobuf_guarda($id, $ch, $r); $hecho = 1;
            uobuf_log('#' . $id . ' ' . $h['s'] . ' ' . $h['n'] . ': ' . (!empty($r['ok']) ? 'entregado a Buffer' : 'ERROR ' . $r['err']));
        }
    }
    if (!$hecho && $ahora >= (int) get_option('uobuf_rel_sig', 0)) { update_option('uobuf_rel_sig', $ahora + 3000, false); uobuf_relleno($c); }
    /* ¿De verdad salió? Buffer puede aceptar y fallar después. */
    $sinc = 0; /* 1 = Buffer ya no acepta consultas por ahora */
    foreach (uobuf_est() as $id => $chs) { foreach ($chs as $ch => $x) {
        if (empty($x['ok']) || $x['ok'] === 'no-aplica' || ($x['st'] ?? '') === 'sent' || (($x['st'] ?? '') === 'error' && !empty($x['det'])) || $ahora - (int) $x['t'] < 240 || $ahora - max((int) $x['t'], (int) ($x['due'] ?? 0)) > DAY_IN_SECONDS) { continue; }
        if ((int) ($x['due'] ?? 0) > $ahora) { continue; } /* apartado para más tarde: no hace falta preguntar */
        if ($sinc || $ahora - (int) ($x['rev'] ?? 0) < ($ahora - (int) $x['t'] < 1800 ? 540 : HOUR_IN_SECONDS)) { continue; } $x['rev'] = $ahora; uobuf_guarda($id, $ch, $x);
        list($co, $d, $er) = uobuf_api('query($i: PostId!) { post(input: {id: $i}) { status dueAt sentAt externalLink error { message } } }', array('i' => $x['ok'])); if ($co === 429) { $sinc = 1; continue; }
        if ($er !== '' || empty($d['post'])) { if (empty($x['aviso'])) { $x['aviso'] = 1; uobuf_guarda($id, $ch, $x); uobuf_log('#' . $id . ' no pude leer el estado: ' . $er); } continue; }
        $x['st'] = strtolower((string) $d['post']['status']); $x['due'] = (int) strtotime((string) ($d['post']['dueAt'] ?? '')); $x['salio'] = (int) strtotime((string) ($d['post']['sentAt'] ?? '')); $x['url'] = $d['post']['externalLink'] ?? ''; $x['det'] = $d['post']['error']['message'] ?? ''; if ($x['st'] === 'error' && $x['det'] === '') { $x['det'] = 'sin detalle'; }
        if ($x['st'] === 'error' && uobuf_es_tope($x['det'])) { uobuf_guarda($id, $ch, array('espera' => 1, 't' => $ahora, 'sig' => $ahora + 2 * HOUR_IN_SECONDS, 'det' => $x['det'])); uobuf_log('#' . $id . ' ' . ($c['canales'][$ch]['s'] ?? '') . ': no cupo hoy, se reintenta solo'); continue; }
        uobuf_guarda($id, $ch, $x);
        if ($x['st'] === 'sent' || $x['st'] === 'error') { uobuf_log('#' . $id . ' ' . ($c['canales'][$ch]['s'] ?? '') . ': ' . ($x['st'] === 'sent' ? 'publicado ' . $x['url'] : 'FALLÓ ' . $x['det'])); }
    } }
    /* Las ofertas que manda el 832 a TikTok: comprobar también si de verdad salieron. Las que no cupieron se sueltan para que el 832 las repita. */
    $k = 0; $m = get_option('uomas_est', array());
    foreach ((array) ($m['tt'] ?? array()) as $i => $x) {
        if ($sinc || $k >= 3 || $ahora - (int) ($x['rev'] ?? 0) < HOUR_IN_SECONDS || empty($x['ok']) || !empty($x['st']) || $ahora - (int) $x['t'] < 240 || $ahora - (int) $x['t'] > DAY_IN_SECONDS) { continue; }
        $k++; $m['tt'][$i]['rev'] = $ahora; update_option('uomas_est', $m, false); list(, $d, $er) = uobuf_api('query($i: PostId!) { post(input: {id: $i}) { status externalLink error { message } } }', array('i' => $x['ok']));
        if ($er !== '' || empty($d['post'])) { break; }
        $st = strtolower((string) $d['post']['status']); if ($st !== 'sent' && $st !== 'error') { continue; }
        $det = (string) ($d['post']['error']['message'] ?? ''); $m = get_option('uomas_est', array()); if (empty($m['tt'][$i])) { continue; }
        if ($st === 'error' && uobuf_es_tope($det)) { unset($m['tt'][$i]); } else { $m['tt'][$i]['st'] = $st; $m['tt'][$i]['url'] = $d['post']['externalLink'] ?? ''; if ($det !== '') { $m['tt'][$i]['err'] = mb_substr($det, 0, 160); } }
        update_option('uomas_est', $m, false); uobuf_log('oferta ' . $i . ' tiktok: ' . ($st === 'sent' ? 'publicado ' . ($d['post']['externalLink'] ?? '') : (uobuf_es_tope($det) ? 'no cupo, se reintenta solo' : 'FALLÓ ' . $det)));
    }
    delete_transient('uobuf_lock');
}
add_action('uobuf_paso', 'uobuf_paso');
add_filter('cron_schedules', function ($s) { $s['uobuf10'] = array('interval' => 600, 'display' => 'Cada 10 min (Buffer)'); return $s; });
add_action('init', function () { if (!wp_next_scheduled('uobuf_paso')) { wp_schedule_event(time() + 120, 'uobuf10', 'uobuf_paso'); } });
add_action('admin_menu', function () { add_management_page('TikTok y YouTube (Buffer)', 'TikTok y YouTube (Buffer)', 'manage_options', 'uo-buffer', 'uobuf_pantalla'); });
function uobuf_pantalla() {
    if (!current_user_can('manage_options')) { return; }
    $msg = ''; $c = uobuf_cfg();
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('uobuf')) {
        $a = sanitize_key($_POST['a'] ?? '');
        if ($a === 'clave') { $k = trim((string) wp_unslash($_POST['k'] ?? '')); if ($k !== '' && preg_match('/^[\x21-\x7e]{16,600}$/', $k)) { $c['clave'] = $k; update_option('uobuf_cfg', $c, false); $e = uobuf_canales_leer(); $msg = $e === '' ? '✅ Clave guardada y conectada.' : '⚠️ La clave se guardó, pero Buffer respondió: ' . $e; } else { $msg = '⚠️ Eso no parece una clave. Cópiala completa, sin espacios.'; } }
        elseif ($a === 'leer') { $e = uobuf_canales_leer(); $msg = $e === '' ? '✅ Canales actualizados.' : '⚠️ ' . $e; }
        elseif ($a === 'canales') { $on = array_map('strval', (array) ($_POST['on'] ?? array())); foreach ((array) ($c['canales'] ?? array()) as $i => $h) { $c['canales'][$i]['on'] = in_array((string) $i, $on, true) ? 1 : 0; } update_option('uobuf_cfg', $c, false); $msg = '✅ Guardado.'; }
        elseif ($a === 'borrar') { delete_option('uobuf_cfg'); $msg = 'Clave borrada. Ya no se publica nada por Buffer.'; }
        $c = uobuf_cfg();
    }
    $n = wp_nonce_field('uobuf', '_wpnonce', true, false); $ok = !empty($c['clave']); $ch = (array) ($c['canales'] ?? array());
    echo '<div class="wrap"><style>.uob{max-width:640px;background:#fff;border:1px solid #dcdcde;border-radius:12px;padding:18px;margin:14px 0}.uob h2{margin-top:0}.uob input[type=password]{width:100%;font-size:16px;padding:8px}.uob label.c{display:block;padding:10px 0;border-bottom:1px solid #eee;font-size:15px}.uob .button{min-height:42px;padding:4px 18px}</style><h1>TikTok y YouTube (Buffer)</h1>';
    if ($msg !== '') { echo '<div class="notice notice-info"><p>' . esc_html($msg) . '</p></div>'; }
    echo '<div class="uob"><h2>1. Tu clave de Buffer</h2><p>' . ($ok ? '✅ Ya hay una clave guardada. Pega otra solo si quieres cambiarla.' : 'En Buffer: Settings → API → New Key. Cópiala y pégala aquí.') . '</p><form method="post">' . $n . '<input type="hidden" name="a" value="clave"><input type="password" name="k" autocomplete="off" placeholder="Pega aquí la clave"><p><button class="button button-primary">Guardar y conectar</button></p></form></div>';
    if ($ok) {
        echo '<div class="uob"><h2>2. Dónde se publica</h2>';
        if (!$ch) { echo '<p>Buffer no tiene conectado TikTok ni YouTube todavía. Conéctalos allá y luego toca «Volver a leer».</p>'; }
        else { echo '<form method="post">' . $n . '<input type="hidden" name="a" value="canales">'; foreach ($ch as $i => $h) { echo '<label class="c"><input type="checkbox" name="on[]" value="' . esc_attr($i) . '"' . checked(!empty($h['on']), true, false) . '> <strong>' . ($h['s'] === 'tiktok' ? 'TikTok' : 'YouTube') . '</strong> · ' . esc_html($h['n']) . '</label>'; } echo '<p><button class="button button-primary">Guardar</button></p></form>'; }
        echo '<form method="post">' . $n . '<input type="hidden" name="a" value="leer"><button class="button">Volver a leer los canales</button></form></div>';
        echo '<div class="uob"><h2>3. Lo que viene</h2><ul>'; $k = 0; foreach (uobuf_plan() as $id => $p) { if (uocamp_ts($p['t']) > time() - DAY_IN_SECONDS && $k++ < 12) { $es = array(); foreach ((uobuf_est()[$id] ?? array()) as $i => $x) { $es[] = ($ch[$i]['s'] ?? '?') . ': ' . (!empty($x['espera']) ? 'espera turno' : (!empty($x['ok']) ? (($x['st'] ?? '') === 'sent' ? 'publicado' : (($x['st'] ?? '') === 'error' ? 'falló' : 'en camino')) : 'error')); } echo '<li>' . esc_html($p['t'] . ' · ' . uobuf_titulo($p) . ($es ? ' — ' . implode(', ', $es) : '')) . '</li>'; } } if (!$k) { echo '<li>No hay videos programados.</li>'; } echo '</ul></div>';
        echo '<div class="uob"><h2>Registro</h2><ul>'; foreach (array_slice((array) get_option('uobuf_log', array()), 0, 15) as $l) { echo '<li>' . esc_html($l) . '</li>'; } echo '</ul><form method="post" onsubmit="return confirm(\'¿Borrar la clave?\')">' . $n . '<input type="hidden" name="a" value="borrar"><button class="button">Borrar la clave</button></form></div>';
    }
    echo '</div>';
}
/* Estado sin secretos */
add_action('wp_ajax_uobuf', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $c = uobuf_cfg(); wp_send_json(array('ok' => true, 'clave' => !empty($c['clave']), 'canales' => $c['canales'] ?? array(), 'plan' => array_map(function ($p) { return $p['t'] . ' · ' . uobuf_titulo($p); }, uobuf_plan()), 'est' => uobuf_est(), 'log' => array_slice((array) get_option('uobuf_log', array()), 0, 20), 'cron' => wp_next_scheduled('uobuf_paso'))); });
}
