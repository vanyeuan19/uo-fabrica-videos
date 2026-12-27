/* UO-DISCO · Vigilante del espacio de la cuenta (19 dic 2026, Claude, pedido de Sergio)
   El 19 dic la cuota de la cuenta (20 GB) llegó al 100 %: no se podía guardar ninguna foto y las ofertas se quedaban
   «sin foto» en borrador. Sergio: «¿cómo podemos hacer para evitar que vuelva a pasar… que me detenga mis ofertas?»
   y «si me pausa la fábrica de videos, también me debe avisar».
   - Cada día (04:40): borra los clips de la fábrica (uploads/uo-fab/<id>.mp4 y su carpeta <id>/) de publicaciones con
     _uofab_pub de hace más de 7 días. Ya están en las redes.
   - Cada hora: prueba de escritura de 5 MB en uploads. Si falla: limpieza de urgencia (clips publicados de más de 2 días)
     y vuelve a probar. Si sigue sin espacio, pausa la fábrica (uofab_auto_cfg activo = 0) para que las ofertas sigan.
   - Avisa a Sergio por uopp_aviso (Telegram privado, WhatsApp y aviso del navegador): limpieza de urgencia, fábrica
     pausada, y cuando vuelve a haber espacio y la reanuda.
   - No borra nada que no sea un clip ya publicado. Escotilla: opción uodisco_off = 1. Estado: admin-ajax.php?action=uodisco. */
if (!defined('ABSPATH')) { return; }

function uodisco_log($t) { $l = get_option('uodisco_log', array()); if (!is_array($l)) { $l = array(); } array_unshift($l, wp_date('d M H:i') . ' · ' . $t); update_option('uodisco_log', array_slice($l, 0, 60), false); }
function uodisco_avisa($asunto, $cuerpo, $imp) {
    uodisco_log('AVISO ' . $asunto);
    if (has_action('uopp_aviso')) { do_action('uopp_aviso', 'Espacio del servidor: ' . $asunto, $cuerpo, $imp); }
    else { wp_mail(get_option('admin_email'), 'UltraOfertas · Espacio del servidor: ' . $asunto, $cuerpo); }
}
function uodisco_prueba() {
    $up = wp_upload_dir(); $f = trailingslashit($up['basedir']) . 'uo-disco-prueba.tmp';
    $ok = @file_put_contents($f, str_repeat('0', 5 * 1048576)) === 5 * 1048576;
    @unlink($f);
    return $ok;
}
function uodisco_tam($p) {
    if (is_file($p)) { return (int) @filesize($p); }
    $s = 0; try { foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($p, FilesystemIterator::SKIP_DOTS)) as $f) { $s += $f->getSize(); } } catch (Exception $e) {}
    return $s;
}
function uodisco_borra($p) {
    if (is_file($p)) { return @unlink($p); }
    try { foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($p, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); } } catch (Exception $e) {}
    return @rmdir($p);
}
/* Borra clips de publicaciones con _uofab_pub de hace más de $dias días. Devuelve MB liberados. */
function uodisco_limpia_clips($dias) {
    $up = wp_upload_dir(); $d = trailingslashit($up['basedir']) . 'uo-fab';
    if (!is_dir($d)) { return 0; }
    $lim = time() - (int) $dias * DAY_IN_SECONDS; $tot = 0; $n = 0;
    foreach ((array) scandir($d) as $e) {
        if (!preg_match('~^(\d+)(\.mp4)?$~', $e, $m)) { continue; }
        $id = (int) $m[1];
        if (!get_post_meta($id, '_uofab_pub', true)) { continue; }
        $po = get_post($id); if (!$po || strtotime($po->post_date_gmt . ' UTC') > $lim) { continue; }
        $p = $d . '/' . $e; $s = uodisco_tam($p);
        if (uodisco_borra($p)) { $tot += $s; $n++; }
    }
    $mb = (int) round($tot / 1048576);
    if ($n) { uodisco_log("Clips publicados de más de $dias días: $n borrados, $mb MB"); }
    return $mb;
}
function uodisco_fab_activa($v) {
    $c = get_option('uofab_auto_cfg', array()); if (!is_array($c)) { $c = array(); }
    $c['activo'] = $v ? 1 : 0; update_option('uofab_auto_cfg', $c, false);
}
/* 27 dic: la cuota se llenó entre dos revisiones y quedaron imágenes vacías. Ahora se mide cada hora y se avisa al 85 %, antes de llenarse */
function uodisco_uso() { $f = dirname(rtrim(ABSPATH, '/')) . '/.uo-cuota'; /* lo escribe root cada hora: PHP no puede preguntar la cuota */ if (!is_readable($f) || time() - (int) filemtime($f) > 4 * HOUR_IN_SECONDS) { return null; } $q = (string) file_get_contents($f); if (!preg_match('~^\s*/dev/\S+\s+(\d+)\*?\s+(\d+)\s+(\d+)~m', $q, $m) || (int) $m[3] < 1) { return null; } return array('usado_gb' => round($m[1] / 1048576, 1), 'tope_gb' => round($m[3] / 1048576, 1), 'pct' => (int) round($m[1] * 100 / $m[3])); }
function uodisco_cuota() {
    $u = uodisco_uso(); if (!$u) { return; } update_option('uodisco_uso', $u + array('t' => time()), false); if ($u['pct'] < 85) { return; }
    if (time() - (int) get_option('uodisco_av85') > 3 * DAY_IN_SECONDS) { update_option('uodisco_av85', time(), false); uodisco_avisa('va al ' . $u['pct'] . ' %', 'Tu sitio usa ' . $u['usado_gb'] . ' de ' . $u['tope_gb'] . " GB. Todavía se puede guardar todo, pero conviene ampliar el espacio o borrar videos viejos.\n" . admin_url('admin-ajax.php?action=uodisco'), true); }
}
function uodisco_hora() {
    if (get_option('uodisco_off')) { return; }
    $hoy = wp_date('Y-m-d');
    if ((int) wp_date('G') >= 4 && get_option('uodisco_dia') !== $hoy) { update_option('uodisco_dia', $hoy, false); uodisco_limpia_clips(7); }
    uodisco_cuota();
    if (uodisco_prueba()) {
        if (get_option('uodisco_pause')) {
            delete_option('uodisco_pause'); uodisco_fab_activa(1);
            uodisco_avisa('ya hay espacio, reanudé la fábrica de videos', "Volvió a haber espacio para guardar archivos. La fábrica de videos sigue trabajando normal.\n" . admin_url('admin-ajax.php?action=uodisco'), false);
        }
        update_option('uodisco_ok', time(), false);
        return;
    }
    $mb = uodisco_limpia_clips(2);
    if (uodisco_prueba()) {
        uodisco_avisa('casi lleno: liberé ' . $mb . ' MB', "El espacio de la cuenta se llenó. Borré $mb MB de clips de la fábrica que ya se habían publicado hace más de 2 días y ya se puede guardar otra vez. Conviene revisar qué más ocupa espacio.\n" . admin_url('admin-ajax.php?action=uodisco'), true);
        return;
    }
    if (!get_option('uodisco_pause')) {
        update_option('uodisco_pause', time(), false); uodisco_fab_activa(0);
        uodisco_avisa('LLENO: pausé la fábrica de videos', "El espacio de la cuenta está lleno y no se puede guardar nada (fotos de las ofertas incluidas). Ya borré los clips publicados ($mb MB) y no alcanzó.\nPausé la fábrica de videos para que las ofertas sigan saliendo. Se reanuda sola cuando vuelva a haber espacio.\nHay que liberar espacio o subir la cuota en el panel.\n" . admin_url('admin-ajax.php?action=uodisco'), true);
    }
}
add_action('uodisco_ev', 'uodisco_hora');
add_action('init', function () { if (!wp_next_scheduled('uodisco_ev')) { wp_schedule_event(time() + 300, 'hourly', 'uodisco_ev'); } });
add_action('wp_ajax_uodisco', function () {
    if (!current_user_can('manage_options')) { wp_die('', 403); }
    wp_send_json(array('ok' => true, 'uso' => uodisco_uso(), 'escritura' => uodisco_prueba(), 'fabrica_pausada_por_espacio' => (int) get_option('uodisco_pause'), 'ultima_ok' => (int) get_option('uodisco_ok'), 'log' => get_option('uodisco_log', array())));
});
