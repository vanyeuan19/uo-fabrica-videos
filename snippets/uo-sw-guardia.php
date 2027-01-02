/**
 * UO-SW-GUARDIA v1.0.0 (29 dic 2026) · Si el plugin UO PWA Manager reescribe /uorec-sw.js, vuelve a poner el bloque de avisos del iPhone.
 * Sergio (29 dic, 11:50): «¿cómo podemos hacer para que no se borre ese cambio?»
 * - Revisa justo después de guardar los ajustes del plugin (admin_init 99) y una vez al día.
 * - Solo agrega al final nuestro bloque marcado UO-AVISOS-IPHONE si falta. No cambia nada de lo que escribió el plugin. Copia previa: uorec-sw.js.antes-guardia
 * - Si el archivo falta, no se puede escribir o no parece el esperado, no toca nada y lo anota (opción uosw_reg).
 * Apagar: uosw_off=1 · Doc: areas/avisos/foto-en-iphone.md · El bloque es una copia de snippets/uo-sw-avisos-iphone.js: si cambia uno, cambiar el otro.
 */
if (!function_exists('uosw_revisa')) {
function uosw_bloque() { return trim(<<<'UOSWJS'
/* UO-AVISOS-IPHONE (29 dic 2026, areas/avisos/foto-en-iphone.md). iOS no pinta la imagen ni el icono del aviso
   y corta el titulo a unas 25 letras: aqui, SOLO en iPhone y iPad, el precio va de titulo y el producto completo
   en el texto. En Windows, Android y lo demas no cambia nada. Si algo falla, sale el aviso original. */
function uoAvisoIos(t, n) {
  t = String(t || ''); var b = String((n && n.body) || ''), m = t.match(/^(\$[\d.,]+(?: \(-\d+%\))?) \u00b7 (.+)$/);
  if (m) {
    b = b.split('\n').filter(function (l) { return l && !/^Toca para ver/.test(l); });
    var i = b.findIndex(function (l) { return /^(Antes|Cup\u00f3n)/.test(l); }), pre = i < 0 ? b.splice(0) : b.splice(0, i);
    return [m[1], pre.concat([m[2]], b).join('\n')];
  }
  if (/^Tu publicaci\u00f3n ha sido aprobada y publicada\.?$/.test(t)) { return ['Publicaci\u00f3n aprobada', b]; }
  return [t, b];
}
if (/iPhone|iPad|iPod/.test(self.navigator.userAgent)) {
  try {
    var uoMuestra = ServiceWorkerRegistration.prototype.showNotification;
    ServiceWorkerRegistration.prototype.showNotification = function (t, n) {
      var x = [t, n];
      try { var y = uoAvisoIos(t, n); x = [y[0], Object.assign({}, n, { body: y[1] })]; } catch (err) { x = [t, n]; }
      return uoMuestra.call(this, x[0], x[1]);
    };
  } catch (err) {}
}
UOSWJS
); }
function uosw_revisa($f) {
    clearstatcache(true, $f); $h = is_file($f) ? @file_get_contents($f) : false; if ($h === false) { return 'no se pudo leer'; }
    $a = strpos($h, 'UO-AVISOS-IPHONE') !== false; $b = strpos($h, 'function uoAvisoIos(') !== false; if ($a && $b) { return 'bien'; } if ($a || $b) { return 'bloque incompleto: no se tocó'; }
    $n = strlen($h); if ($n < 300 || $n > 300000 || strpos($h, 'self.addEventListener(') === false || preg_match('/^\s*<(?:\?php|!doctype|html)/i', $h)) { return 'el archivo no es el esperado: no se tocó'; }
    if (!is_writable($f) || !@copy($f, $f . '.antes-guardia')) { return 'no se puede escribir'; }
    $t = $f . '.tmp-guardia'; $x = rtrim($h) . "\n\n" . uosw_bloque() . "\n"; if (@file_put_contents($t, $x) !== strlen($x)) { @unlink($t); return 'no se puede escribir'; } @chmod($t, 0644);
    if (@file_get_contents($f) !== $h) { @unlink($t); return 'cambió mientras se revisaba: no se tocó'; } return @rename($t, $f) ? 'repuesto' : 'no se puede escribir';
}
/* 2 ene 2027: el botón de la notificación no abría nada: el complemento hace eval() de un enlace suelto. Aquí se cambia por abrir la página, en su plantilla y en el archivo que ya sirve */
function uosw_boton() {
    $v = 'eval(event.notification.data.actions[event.action]);'; $n = 'if (/^https:\\/\\//.test(event.notification.data.actions[event.action])) { event.waitUntil(clients.openWindow(event.notification.data.actions[event.action])); }'; $o = array();
    foreach (array(ABSPATH . 'smart_firebase_sw.js', WP_PLUGIN_DIR . '/smio-push-notification/js/sw.js', WP_PLUGIN_DIR . '/smio-push-notification/js/firebase_sw.js') as $f) {
        $h = is_file($f) ? (string) @file_get_contents($f) : ''; if (substr_count($h, $v) !== 1) { $o[] = basename($f) . ': ' . (strpos($h, $n) !== false ? 'bien' : 'no es el esperado'); continue; }
        $t = $f . '.tmp-guardia'; $x = str_replace($v, $n, $h); if (!is_writable($f) || @file_put_contents($t, $x) !== strlen($x)) { @unlink($t); $o[] = basename($f) . ': no se puede escribir'; continue; } @chmod($t, 0644); $o[] = basename($f) . ': ' . (@rename($t, $f) ? 'arreglado' : 'no se pudo'); }
    return $o;
}
/* uorec-sw.js importa smart_firebase_sw.js, que viaja con caché de años: sin número de versión, quien entra a diario se quedaba con el viejo. Subir el número si cambia ese archivo */
function uosw_version() {
    $f = ABSPATH . 'uorec-sw.js'; $h = is_file($f) ? (string) @file_get_contents($f) : ''; $n = "importScripts('/smart_firebase_sw.js?v=2');"; if (strpos($h, $n) !== false) { return 'uorec-sw.js: bien'; } if (strlen($h) < 300 || preg_match_all('~importScripts\(\'/smart_firebase_sw\.js(?:\?v=\d+)?\'\);~', $h) !== 1) { return 'uorec-sw.js: no es el esperado'; }
    $t = $f . '.tmp-guardia'; $x = preg_replace('~importScripts\(\'/smart_firebase_sw\.js(?:\?v=\d+)?\'\);~', $n, $h); if (!is_writable($f) || !@copy($f, $f . '.antes-version') || @file_put_contents($t, $x) !== strlen($x)) { @unlink($t); return 'uorec-sw.js: no se puede escribir'; } @chmod($t, 0644); return 'uorec-sw.js: ' . (@rename($t, $f) ? 'versión puesta' : 'no se pudo');
}
function uosw_pasa($por) { if (get_option('uosw_off')) { return; } $q = array_filter(array_merge(uosw_boton(), array(uosw_version())), function ($l) { return substr($l, -4) !== 'bien'; }); $r = uosw_revisa(ABSPATH . 'uorec-sw.js'); if ($r === 'bien' && !$q) { return; } if ($q) { $r .= ' · ' . implode(', ', $q); } $g = (array) get_option('uosw_reg', array()); $g[] = current_time('mysql') . ' · ' . $por . ' · ' . $r; update_option('uosw_reg', array_slice(array_values(array_filter($g)), -10), false); }
/* el plugin guarda y escribe el archivo en admin_init, prioridad 10 */
add_action('admin_init', function () { if (isset($_POST['uo_pwa_nonce']) && current_user_can('manage_options')) { uosw_pasa('al guardar el plugin'); } }, 99);
add_action('uosw_dia', function () { uosw_pasa('revisión diaria'); });
add_action('init', function () { if (!wp_next_scheduled('uosw_dia')) { wp_schedule_event(time() + 3600, 'daily', 'uosw_dia'); } });
}
