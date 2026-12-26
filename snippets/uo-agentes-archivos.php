/*
 UO-AGENTES · Archivos v1.0 (26 dic 2026, Sergio: «que Muse lo guarde en la biblioteca y tu puedas descargarlo»)
 Entregas de las IAs que no son texto: imagenes, videos, audio y PDF.
 Operaciones (misma puerta, llave y sesion que la biblioteca): subir_archivo, archivos, bajar_archivo.
 Se guardan FUERA de la web, en /home/<cuenta>/uo-entregas/<ia>/<AAAA-MM>/. No hay direccion publica.
 Subir: multipart con el campo «archivo», o por partes en base64 (parte, partes, datos_b64). Siempre con sha256 del archivo entero.
 Pantalla para Sergio: Herramientas > Archivos de IAs. Escotilla: opcion uoagf_off = 1.
*/
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoagf_dir')) {
define('UOAGF_MAX', 60 * 1048576);
define('UOAGF_PARTE', 3 * 1048576);
define('UOAGF_DIA', 600 * 1048576);

function uoagf_dir() { return dirname(untrailingslashit(ABSPATH)) . '/uo-entregas'; }

function uoagf_tipos() {
    return array('png' => array('image/png'), 'jpg' => array('image/jpeg'), 'jpeg' => array('image/jpeg'), 'webp' => array('image/webp'), 'gif' => array('image/gif'),
        'mp4' => array('video/mp4', 'video/x-m4v'), 'webm' => array('video/webm', 'video/x-matroska'), 'mov' => array('video/quicktime'),
        'mp3' => array('audio/mpeg'), 'wav' => array('audio/x-wav', 'audio/wav', 'audio/vnd.wave'), 'm4a' => array('audio/mp4', 'audio/x-m4a', 'video/mp4'), 'pdf' => array('application/pdf'));
}

function uoagf_nombre($n) {
    $n = strtolower(remove_accents(basename(str_replace('\\', '/', (string) $n))));
    $n = trim(preg_replace('~[^a-z0-9._-]+~', '-', $n), '.-');
    $n = preg_replace('~\.(?=.*\.)~', '-', $n);
    if (!preg_match('~^[a-z0-9][a-z0-9_-]{0,90}\.([a-z0-9]{2,4})$~', $n, $m)) { return ''; }
    return isset(uoagf_tipos()[$m[1]]) ? $n : '';
}

/* Ruta relativa ia/AAAA-MM/archivo: solo ese dibujo, sin subir de carpeta. */
function uoagf_real($r) {
    if (!is_string($r) || !preg_match('~^[a-z0-9]{1,20}/\d{4}-\d{2}/[a-z0-9][a-z0-9_-]{0,110}\.[a-z0-9]{2,4}$~', $r)) { return ''; }
    $f = uoagf_dir() . '/' . $r;
    return is_file($f) && !is_link($f) ? $f : '';
}

function uoagf_mime($f) { $i = finfo_open(FILEINFO_MIME_TYPE); $m = (string) finfo_file($i, $f); return $m; }

function uoagf_lista($ia = '', $tarea = 0) {
    $o = array();
    foreach ((array) glob(uoagf_dir() . '/' . ($ia !== '' ? $ia : '*') . '/????-??/*.*') as $f) {
        $b = basename($f); $t = preg_match('~^t(\d+)-~', $b, $m) ? (int) $m[1] : 0;
        if (strpos($f, '/_partes/') !== false || ($tarea && $t !== $tarea)) { continue; }
        $o[] = array('archivo' => substr($f, strlen(uoagf_dir()) + 1), 'tarea' => $t, 'bytes' => (int) filesize($f), 'cuando' => wp_date('Y-m-d H:i:s', filemtime($f)), 'mt' => filemtime($f));
    }
    usort($o, function ($a, $b) { return $b['mt'] - $a['mt']; });
    return array_map(function ($x) { unset($x['mt']); return $x; }, array_slice($o, 0, 200));
}

function uoagf_borra_dir($d) { foreach ((array) glob($d . '/*') as $f) { @unlink($f); } @rmdir($d); }

function uoagf_sube($q, $p, $ses, $pro) {
    $mal = function ($m, $st = 400) { return array('ok' => false, 'st' => $st, 'motivo' => $m); };
    if (!function_exists('uoagt_sesion')) { return $mal('falta el sistema de tareas', 503); }
    $e = uoagt_sesion($q, $ses); if ($e) { return $e; }
    $ia = uoag_slug($q['agente']);
    $nom = uoagf_nombre(uoag_p($p, 'nombre', 160));
    if ($nom === '') { return $mal('nombre no valido. Terminaciones que se aceptan: ' . implode(', ', array_keys(uoagf_tipos()))); }
    $sha = strtolower(uoag_p($p, 'sha256', 64));
    if (!preg_match('~^[a-f0-9]{64}$~', $sha)) { return $mal('falta sha256 del archivo entero (64 caracteres)'); }
    $tar = (int) uoag_p($p, 'tarea', 10);
    if ($tar > 0) {
        $x = uoagt_fila($tar);
        if (!$x) { return $mal('no existe la tarea #' . $tar, 404); }
        if ((int) $q['nivel'] < 3 && $x['tomada_por'] !== $q['agente'] && $x['para'] !== $q['agente']) { return $mal('esa tarea no es tuya', 403); }
        $nom = 't' . $tar . '-' . $nom;
    }
    $base = uoagf_dir();
    if (!is_dir($base) && !@mkdir($base, 0700, true)) { return $mal('no se pudo crear la carpeta de entregas', 500); }
    $rel = $ia . '/' . current_time('Y-m') . '/' . $nom; $fin = $base . '/' . $rel;
    if (is_file($fin) && hash_file('sha256', $fin) === $sha) { return array('ok' => true, 'completo' => 1, 'ya_estaba' => 1, 'archivo' => $rel, 'bytes' => (int) filesize($fin)); }
    $kd = 'uoagf_' . $ia . '_' . current_time('Ymd'); $hoy = (int) get_transient($kd);
    if ($hoy > UOAGF_DIA) { return $mal('tope de hoy alcanzado (600 MB)', 429); }
    if (@disk_free_space($base) < 5 * 1073741824) { return $mal('queda poco disco en el servidor: avisa a Sergio', 507); }
    /* limpieza de subidas a medias de hace mas de un dia */
    foreach ((array) glob($base . '/_partes/*', GLOB_ONLYDIR) as $v) { if (filemtime($v) < time() - DAY_IN_SECONDS) { uoagf_borra_dir($v); } }
    $tmpd = $base . '/_partes/' . $ia . '-' . substr(hash('sha256', $rel . '|' . $sha), 0, 24);
    if (!is_dir($tmpd) && !@mkdir($tmpd, 0700, true)) { return $mal('no se pudo preparar la subida', 500); }
    $junto = $tmpd . '/junto.bin';
    if (!empty($_FILES['archivo']) && is_array($_FILES['archivo'])) {
        $u = $_FILES['archivo'];
        if (is_array($u['error']) || (int) $u['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($u['tmp_name'])) { return $mal('el archivo no llego bien (codigo ' . (is_array($u['error']) ? 'varios' : (int) $u['error']) . '): mandalo por partes', 413); }
        if (!move_uploaded_file($u['tmp_name'], $junto)) { return $mal('no se pudo guardar', 500); }
    } else {
        $n = max(1, (int) uoag_p($p, 'partes', 4)); $i = max(1, (int) uoag_p($p, 'parte', 4));
        if ($n > 100 || $i > $n) { return $mal('parte va de 1 a partes, y partes es 100 como mucho'); }
        $b = isset($p['datos_b64']) && is_string($p['datos_b64']) ? base64_decode($p['datos_b64'], true) : false;
        if ($b === false || $b === '') { return $mal('falta el campo multipart «archivo» o datos_b64 (base64 valido)'); }
        if (strlen($b) > UOAGF_PARTE) { return $mal('cada parte puede llevar hasta 3 MB antes de base64', 413); }
        if (file_put_contents(sprintf('%s/%s-%03d.parte', $tmpd, $n, $i), $b, LOCK_EX) !== strlen($b)) { return $mal('no se pudo guardar la parte', 500); }
        $hay = glob($tmpd . '/' . $n . '-*.parte');
        if (count($hay) < $n) { return array('ok' => true, 'completo' => 0, 'recibidas' => count($hay), 'partes' => $n, 'recuerda' => 'manda las que faltan con el mismo nombre, tarea y sha256'); }
        sort($hay); $s = fopen($junto, 'wb'); if (!$s) { return $mal('no se pudo juntar', 500); }
        foreach ($hay as $h) { $r = fopen($h, 'rb'); stream_copy_to_stream($r, $s); fclose($r); }
        fclose($s);
    }
    clearstatcache(); $tam = (int) filesize($junto); $falla = '';
    if ($tam > UOAGF_MAX) { $falla = 'pesa mas de 60 MB'; }
    elseif (hash_file('sha256', $junto) !== $sha) { $falla = 'el sha256 no coincide: llego incompleto o cambiado, vuelve a subirlo'; }
    else { $m = uoagf_mime($junto); $x = pathinfo($nom, PATHINFO_EXTENSION); if (!in_array($m, uoagf_tipos()[$x], true)) { $falla = 'el contenido (' . $m . ') no corresponde a .' . $x; } }
    if ($falla !== '') { uoagf_borra_dir($tmpd); return $mal($falla, 422); }
    if (!is_dir(dirname($fin))) { @mkdir(dirname($fin), 0700, true); }
    /* nunca se pisa una entrega anterior */
    $c = 2; $b0 = preg_replace('~\.[a-z0-9]+$~', '', $rel); $x = pathinfo($nom, PATHINFO_EXTENSION);
    while (is_file($base . '/' . $rel)) { $rel = $b0 . '-v' . $c++ . '.' . $x; }
    if (!@rename($junto, $base . '/' . $rel)) { return $mal('no se pudo guardar el archivo', 500); }
    @chmod($base . '/' . $rel, 0600); uoagf_borra_dir($tmpd);
    set_transient($kd, $hoy + $tam, 2 * DAY_IN_SECONDS);
    uoag_bitacora_pon($pro, $ses, $q['agente'], 'subio el archivo ' . $rel . ' (' . size_format($tam, 1) . ')');
    return array('ok' => true, 'completo' => 1, 'archivo' => $rel, 'bytes' => $tam, 'recuerda' => 'pon esta ruta en tu entrega; Claude lo baja solo');
}

add_filter('uoag_op_extra', function ($r, $q, $op, $p, $ses, $pro) {
    if ($r !== null || !in_array($op, array('subir_archivo', 'archivos', 'bajar_archivo'), true)) { return $r; }
    if (get_option('uoagf_off') == '1') { return array('ok' => false, 'st' => 503, 'motivo' => 'los archivos estan apagados'); }
    if ($op === 'subir_archivo') { return uoagf_sube($q, $p, $ses, $pro); }
    $jefe = (int) $q['nivel'] >= 3; $yo = uoag_slug($q['agente']);
    if ($op === 'archivos') { return array('ok' => true, 'archivos' => uoagf_lista($jefe ? uoag_slug(uoag_p($p, 'ia', 20)) : $yo, (int) uoag_p($p, 'tarea', 10))); }
    $rel = uoag_p($p, 'archivo', 180); $f = uoagf_real($rel);
    if ($f === '' || (!$jefe && strpos($rel, $yo . '/') !== 0)) { return array('ok' => false, 'st' => 404, 'motivo' => 'no existe ese archivo'); }
    $tam = (int) filesize($f); $n = max(1, (int) ceil($tam / 1048576)); $i = min($n, max(1, (int) uoag_p($p, 'parte', 4)));
    return array('ok' => true, 'archivo' => $rel, 'bytes' => $tam, 'sha256' => hash_file('sha256', $f), 'parte' => $i, 'partes' => $n, 'datos_b64' => base64_encode((string) file_get_contents($f, false, null, ($i - 1) * 1048576, 1048576)));
}, 10, 6);

add_filter('uoagm_herramientas', function ($l, $o, $txt, $int, $ses, $lee, $esc) {
    $l[] = array('name' => 'subir_archivo', 'description' => 'Sube una imagen, video, audio o PDF de tu entrega a la biblioteca (privado, hasta 60 MB). Por partes de hasta 3 MB en base64, siempre con el sha256 del archivo entero. Devuelve la ruta que pones en tu entrega.', 'inputSchema' => $o(array('sesion' => $ses, 'nombre' => $txt('Nombre con terminacion, ej. luz-frente.png'), 'sha256' => $txt('SHA-256 del archivo entero.'), 'tarea' => $int('Opcional: numero de la tarea.'), 'parte' => $int('Desde 1.'), 'partes' => $int('Cuantas son.'), 'datos_b64' => $txt('Esta parte en base64.')), array('sesion', 'nombre', 'sha256', 'datos_b64')), 'annotations' => $esc);
    $l[] = array('name' => 'listar_archivos', 'description' => 'Archivos entregados por las IAs (imagenes, videos, audio, PDF), del mas nuevo al mas viejo.', 'inputSchema' => $o(array('ia' => $txt('Opcional (nivel 3).'), 'tarea' => $int('Opcional.'))), 'annotations' => $lee);
    $l[] = array('name' => 'bajar_archivo', 'description' => 'Baja un archivo entregado, por partes de 1 MB en base64.', 'inputSchema' => $o(array('archivo' => $txt('Ruta que da listar_archivos.'), 'parte' => $int('Desde 1.')), array('archivo')), 'annotations' => $lee);
    return $l;
}, 20, 7);
add_filter('uoagm_mapa', function ($m) { return array_merge($m, array('subir_archivo' => 'subir_archivo', 'listar_archivos' => 'archivos', 'bajar_archivo' => 'bajar_archivo')); }, 20);

/* ---------- pantalla para Sergio ---------- */
add_action('admin_menu', function () { add_management_page('Archivos de IAs', 'Archivos de IAs', 'manage_options', 'uo-agentes-archivos', 'uoagf_pantalla'); });
function uoagf_url($r) { return add_query_arg(array('action' => 'uoagf_ver', 'r' => rawurlencode($r), '_n' => wp_create_nonce('uoagf')), admin_url('admin-ajax.php')); }
function uoagf_pantalla() {
    if (!current_user_can('manage_options')) { return; }
    $l = uoagf_lista(); $ia = uoag_agentes();
    echo '<div class="wrap"><h1>Archivos de IAs</h1><p>Imágenes y videos que entregan Muse y las demás. Son privados: solo se ven aquí.</p>';
    if (!$l) { echo '<p>Todavía no hay ninguno.</p>'; }
    echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:16px">';
    foreach ($l as $x) {
        $u = esc_url(uoagf_url($x['archivo'])); $e = pathinfo($x['archivo'], PATHINFO_EXTENSION); $s = strtok($x['archivo'], '/');
        echo '<div style="background:#fff;border:1px solid #dcdcde;border-radius:6px;padding:10px">';
        if (in_array($e, array('png', 'jpg', 'jpeg', 'webp', 'gif'), true)) { echo '<a href="' . $u . '" target="_blank" rel="noopener"><img loading="lazy" alt="' . esc_attr(basename($x['archivo'])) . '" src="' . $u . '" style="width:100%;height:240px;object-fit:contain;background:#f0f0f1"></a>'; }
        elseif (in_array($e, array('mp4', 'webm', 'mov'), true)) { echo '<video controls preload="metadata" src="' . $u . '" style="width:100%;height:240px;background:#1d2327"></video>'; }
        elseif (in_array($e, array('mp3', 'wav', 'm4a'), true)) { echo '<audio controls preload="none" src="' . $u . '" style="width:100%"></audio>'; }
        echo '<p style="margin:8px 0 2px;word-break:break-all"><a href="' . $u . '&amp;d=1">' . esc_html(basename($x['archivo'])) . '</a></p><p style="margin:0;color:#50575e">' . esc_html((isset($ia[$s]) ? $ia[$s]['nombre'] : $s) . ($x['tarea'] ? ', tarea ' . $x['tarea'] : '') . ', ' . size_format($x['bytes'], 1) . ', ' . $x['cuando']) . '</p></div>';
    }
    echo '</div></div>';
}
add_action('wp_ajax_uoagf_ver', function () {
    if (!current_user_can('manage_options') || !wp_verify_nonce(isset($_GET['_n']) ? (string) $_GET['_n'] : '', 'uoagf')) { wp_die('no autorizado', '', 403); }
    $r = isset($_GET['r']) ? rawurldecode((string) wp_unslash($_GET['r'])) : ''; $f = uoagf_real($r);
    if ($f === '') { wp_die('no existe', '', 404); }
    while (ob_get_level()) { ob_end_clean(); }
    $tam = (int) filesize($f); $a = 0; $b = $tam - 1;
    nocache_headers(); header('X-Content-Type-Options: nosniff'); header('Content-Type: ' . uoagf_mime($f)); header('Accept-Ranges: bytes');
    header('Content-Disposition: ' . (isset($_GET['d']) ? 'attachment' : 'inline') . '; filename="' . basename($f) . '"');
    if (isset($_SERVER['HTTP_RANGE']) && preg_match('~^bytes=(\d+)-(\d*)$~', (string) $_SERVER['HTTP_RANGE'], $m) && (int) $m[1] < $tam) {
        $a = (int) $m[1]; if ($m[2] !== '') { $b = min($b, max($a, (int) $m[2])); }
        status_header(206); header('Content-Range: bytes ' . $a . '-' . $b . '/' . $tam);
    }
    header('Content-Length: ' . ($b - $a + 1));
    $h = fopen($f, 'rb'); fseek($h, $a); $q = $b - $a + 1;
    while ($q > 0 && !feof($h) && !connection_aborted()) { $t = fread($h, min(262144, $q)); echo $t; $q -= strlen($t); flush(); }
    fclose($h); exit;
});
}
