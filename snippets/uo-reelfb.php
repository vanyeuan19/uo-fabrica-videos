/**
 * UO-REELFB v1.0 (24 dic 2026) · Reels en la página de Facebook con el banner de producto de afiliado, desde la PC de casa.
 * Sergio (24 dic, 21:10): «Sí, claro, automatízalo armándolo desde mi PC». La conexión oficial de Meta no pone el banner; la web de Facebook sí.
 * Cómo va: cuando UO-CAMPAÑA (731) va a publicar en Facebook un video cuya oferta tiene enlace de afiliado de Mercado Libre, lo deja en la cola
 * uorfb_cola; la extensión Repartidor 1.9 lo sube con el producto puesto.
 * - Si la PC no lo toma en 45 min, o falla antes de publicar dos veces, el 731 lo publica como siempre, sin banner.
 * - Si la PC pulsó Publicar y no se sabe qué pasó, NO se repite (evita duplicados): queda apuntado para revisarlo.
 * Apagar: opción uorfb_off=1. Estado: admin-ajax.php?action=uorfb. Prueba sin publicar: &op=prueba&oferta=ID&video=NOMBRE.mp4
 */
if (!function_exists('uorfb_cola')) {
function uorfb_cola() { $q = get_option('uorfb_cola', array()); return is_array($q) ? $q : array(); }
function uorfb_guarda($q) { if (count($q) > 40) { $q = array_slice($q, -40, null, true); } update_option('uorfb_cola', $q, false); }
/* Enlace de afiliado que Facebook reconoce: solo Mercado Libre, y solo si ya es de Sergio (meli.la o /sec/) */
function uorfb_enlace($oferta) {
    $u = (string) get_post_meta((int) $oferta, 'rehub_offer_product_url', true);
    if (preg_match('~[?&]url=([^&]+)~', $u, $m)) { $u = rawurldecode($m[1]); }
    return preg_match('~^https://(meli\.la/[A-Za-z0-9]+|(www\.)?mercadolibre\.com(\.mx)?/sec/[A-Za-z0-9]+)/?$~', $u) ? $u : '';
}
function uorfb_pc_viva() {
    if (!function_exists('uorep_est')) { return false; }
    $e = uorep_est(); return time() - (int) ($e['latido'] ?? 0) < 10 * MINUTE_IN_SECONDS && version_compare((string) ($e['ext_v'] ?? '0'), '1.9', '>=') && time() >= (int) ($e['pausa']['fb']['hasta'] ?? 0);
}
/* La llama el 731 antes de publicar un video en Facebook. null = publícalo tú como siempre. */
function uorfb_campana($id, $p, $url, $txt) {
    if (get_option('uorfb_off') || empty($p['oferta'])) { return null; }
    $k = 'c' . (int) $id; $q = uorfb_cola();
    if (isset($q[$k])) { return null; }
    $en = uorfb_enlace($p['oferta']);
    if ($en === '' || !uorfb_pc_viva()) { return null; }
    $q[$k] = array('t' => time(), 'video' => $url, 'texto' => mb_substr($txt, 0, 2000), 'enlace' => $en, 'oferta' => (int) $p['oferta'], 'modo' => 'activo', 'estado' => 'espera', 'n' => 0);
    uorfb_guarda($q);
    return array('pend' => 'pc', 'pt' => time());
}
/* La llama el 731 mientras espera. Devuelve el estado final, el mismo $x (sigue esperando) o null (publícalo tú). */
function uorfb_fin($id, $x) {
    $k = 'c' . (int) $id; $q = uorfb_cola(); $r = $q[$k] ?? null;
    if (!$r) { return null; }
    if ($r['estado'] === 'publicado') { return array('ok' => 'reel con banner (PC) ' . $r['det']); }
    if ($r['estado'] === 'dudoso') { return array('err' => 'la PC pulsó Publicar sin confirmación: revisar en Facebook. ' . $r['det']); }
    if ($r['estado'] === 'fallo') { return null; }
    if ($r['estado'] === 'enviado') {
        if (time() - (int) $r['te'] < 25 * MINUTE_IN_SECONDS) { return $x; }
        $q[$k]['estado'] = 'dudoso'; $q[$k]['det'] = 'la extensión no contó cómo le fue'; uorfb_guarda($q);
        return array('err' => 'la PC no contó cómo le fue: revisar en Facebook');
    }
    if (time() - (int) $r['t'] > 45 * MINUTE_IN_SECONDS) { $q[$k]['estado'] = 'fallo'; $q[$k]['det'] = 'la PC no lo tomó en 45 min' . (empty($r['det']) ? '' : ' · ' . $r['det']); uorfb_guarda($q); return null; }
    return $x;
}
add_action('wp_ajax_uorep_trabajo', function () {
    if (!current_user_can('manage_options') || !function_exists('uorep_est') || !function_exists('uorep_guarda') || get_option('uorfb_off') || get_option('uorep_off') || get_option('uo_pausa_trabajos')) { return; }
    if (version_compare(isset($_GET['v']) ? (string) $_GET['v'] : '0', '1.9', '<') || uorep_cfg()['modo'] === 'apagado') { return; }
    $er = uorep_est(); $ahora = time();
    if (!empty($er['res']) || $ahora < (int) ($er['pausa']['fb']['hasta'] ?? 0)) { return; }
    $q = uorfb_cola();
    foreach ($q as $k => $r) {
        if ($r['estado'] !== 'espera' || $ahora < (int) ($r['no_antes'] ?? 0) || $ahora - (int) $r['t'] > 45 * MINUTE_IN_SECONDS) { continue; }
        $job = wp_generate_password(12, false);
        $q[$k]['estado'] = 'enviado'; $q[$k]['te'] = $ahora; $q[$k]['n'] = (int) $r['n'] + 1; uorfb_guarda($q);
        $er['res'] = array('job' => $job, 'dst' => 'reelfb', 'id' => (int) $r['oferta'], 'ts' => $ahora, 'rfb' => (string) $k);
        $er['latido'] = $ahora; $er['ext_v'] = substr(sanitize_text_field(wp_unslash($_GET['v'])), 0, 10); $er['ult_motivo'] = 'reel de Facebook con banner'; uorep_guarda($er);
        wp_send_json(array('ok' => true, 'n' => wp_create_nonce('uorep'), 'job' => array('job' => $job, 'dst' => 'reelfb', 'tipo' => 'fbreel', 'nombre' => 'UltraOfertas.mx', 'pagina' => 'UltraOfertas.mx',
            'url' => 'https://www.facebook.com/reels/create/?surface=ADDL_PROFILE_PLUS', 'modo' => $r['modo'], 'id' => (int) $r['oferta'], 'titulo' => (string) strtok($r['texto'], "\n"), 'texto' => $r['texto'], 'enlace' => $r['enlace'], 'img' => $r['video'])));
    }
}, 2);
add_action('wp_ajax_uorep_resultado', function () {
    if (!current_user_can('manage_options') || !function_exists('uorep_est')) { return; }
    $er = uorep_est(); $r = $er['res'] ?? null; if (!$r || empty($r['rfb'])) { return; }
    $in = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($in) || !wp_verify_nonce($in['n'] ?? '', 'uorep') || (string) $r['job'] !== (string) ($in['job'] ?? '')) { return; }
    $q = uorfb_cola(); $k = (string) $r['rfb']; $es = sanitize_key($in['estado'] ?? ''); $det = mb_substr(sanitize_text_field((string) ($in['detalle'] ?? '')), 0, 300); $er['res'] = null;
    if (isset($q[$k])) {
        $q[$k]['det'] = $det; $q[$k]['tr'] = time();
        if (in_array($es, array('publicado', 'dudoso'), true)) { $q[$k]['estado'] = $es; }
        elseif ($es === 'listo_prueba') { $q[$k]['estado'] = 'prueba_ok'; }
        elseif ($es === 'error' && (int) $q[$k]['n'] < 2 && strpos($det, 'fallo de la extensión') === false && strpos($det, 'no respondió') === false) { $q[$k]['estado'] = 'espera'; $q[$k]['no_antes'] = time() + 4 * MINUTE_IN_SECONDS; }
        elseif ($es === 'error' && (strpos($det, 'fallo de la extensión') !== false || strpos($det, 'no respondió') !== false)) { $q[$k]['estado'] = 'dudoso'; }
        else { $q[$k]['estado'] = 'fallo'; }
        uorfb_guarda($q);
    }
    if ($es === 'bloqueo') { $er['pausa']['fb'] = array('hasta' => time() + 48 * HOUR_IN_SECONDS, 'motivo' => $det); uorep_avisa('Facebook en pausa 48 h', 'Al publicar un reel apareció un aviso: «' . $det . '». Detuve Facebook en la PC 48 horas.'); }
    if ($es === 'sin_sesion') { $er['pausa']['fb'] = array('hasta' => time() + 6 * HOUR_IN_SECONDS, 'motivo' => $det); }
    uorep_anota($er, 'REEL FACEBOOK CON BANNER · ' . $k . ' · ' . $es . ' · ' . $det); uorep_guarda($er);
    wp_send_json(array('ok' => true));
}, 2);
add_action('wp_ajax_uorfb', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    if (sanitize_key($_GET['op'] ?? '') === 'prueba') { /* sube, escribe y pone el banner, pero NO publica */
        $o = (int) ($_GET['oferta'] ?? 0); $v = basename(sanitize_file_name((string) ($_GET['video'] ?? ''))); $up = wp_upload_dir(); $en = uorfb_enlace($o);
        if ($en === '' || !is_file($up['basedir'] . '/uo-campana/' . $v)) { wp_send_json(array('ok' => false, 'motivo' => 'oferta sin enlace de Mercado Libre o video que no existe')); }
        $q = uorfb_cola(); $q['p' . time()] = array('t' => time(), 'video' => $up['baseurl'] . '/uo-campana/' . $v, 'texto' => 'Prueba del banner. No se publica.', 'enlace' => $en, 'oferta' => $o, 'modo' => 'prueba', 'estado' => 'espera', 'n' => 0); uorfb_guarda($q);
    }
    $s = array(); foreach (array_slice(uorfb_cola(), -12, null, true) as $k => $r) { $s[$k] = array('hora' => wp_date('d M H:i', $r['t']), 'estado' => $r['estado'], 'detalle' => $r['det'] ?? '', 'modo' => $r['modo'], 'oferta' => $r['oferta'], 'intentos' => $r['n']); }
    wp_send_json(array('ok' => true, 'apagado' => (int) get_option('uorfb_off'), 'pc_lista' => uorfb_pc_viva(), 'version' => uorep_est()['ext_v'] ?? '', 'cola' => $s));
});
}
