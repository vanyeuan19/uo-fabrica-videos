<?php
/* Solicitud para vender: 5 pasos, correo confirmado, evidencia y revisión de una persona. Nadie vende sin aprobación. */
if (!defined('ABSPATH')) { return; }
function uog_listas() { return array(
    'tipo' => array('empresa' => 'Empresa', 'pfae' => 'Persona con actividad empresarial', 'emprende' => 'Emprendedor, apenas empiezo', 'artesano' => 'Artesano o productor'),
    'origen' => array('fabrico' => 'Yo lo fabrico', 'distribuidor' => 'Lo compro a la marca o a un distribuidor', 'mayoreo' => 'Lo compro por mayoreo en México', 'importo' => 'Lo importo', 'segunda' => 'Es de segunda mano o reacondicionado'),
    'cuantos' => array('1-10' => 'De 1 a 10', '11-50' => 'De 11 a 50', '51-200' => 'De 51 a 200', '200+' => 'Más de 200'),
    'factura' => array('si' => 'Sí', 'no' => 'No', 'pronto' => 'Todavía no, estoy en trámite'),
    'dias' => array('1' => 'El mismo día o al siguiente', '2' => 'En 2 días', '3' => 'En 3 días'),
); }
function uog_estados_mx() { return array('Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas', 'Chihuahua', 'Ciudad de México', 'Coahuila', 'Colima', 'Durango', 'Estado de México', 'Guanajuato', 'Guerrero', 'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León', 'Oaxaca', 'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora', 'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz', 'Yucatán', 'Zacatecas'); }
function uog_solic($id) { global $wpdb; $r = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uog_t('solic') . ' WHERE id = %d', $id)); if ($r) { $r->d = json_decode($r->datos, true) ?: array(); } return $r; }
function uog_solic_pon($id, $c) { global $wpdb; if (isset($c['d'])) { $c['datos'] = wp_json_encode($c['d'], JSON_UNESCAPED_UNICODE); unset($c['d']); } return $wpdb->update(uog_t('solic'), $c, array('id' => $id)); }
function uog_solic_url($s) { return add_query_arg(array('sol' => $s->id, 'k' => $s->clave), home_url('/vende/')); }
function uog_codigo($s) { return 'UO-' . strtoupper(substr(md5($s->clave . 'cod'), 0, 6)); }

/* Fotos: solo imágenes, se vuelven a dibujar (así no entra nada escondido) y se guardan fuera del sitio público. */
function uog_fotos($campo, $max) {
    $o = array(); if (empty($_FILES[$campo]['tmp_name'])) { return $o; }
    if (!is_dir(UOG_PRIV)) { wp_mkdir_p(UOG_PRIV); @chmod(UOG_PRIV, 0700); }
    foreach ((array) $_FILES[$campo]['tmp_name'] as $i => $t) {
        if (count($o) >= $max) { break; }
        if (!$t || !is_uploaded_file($t) || filesize($t) > 8 * MB_IN_BYTES) { continue; }
        $z = @getimagesize($t); if (!$z || !in_array($z[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), true) || $z[0] * $z[1] > 40000000) { continue; }
        $im = @imagecreatefromstring(file_get_contents($t)); if (!$im) { continue; }
        $k = min(1, 1600 / max($z[0], $z[1])); $w = max(1, (int) ($z[0] * $k)); $h = max(1, (int) ($z[1] * $k)); $n = imagecreatetruecolor($w, $h); imagefill($n, 0, 0, imagecolorallocate($n, 255, 255, 255)); imagecopyresampled($n, $im, 0, 0, 0, 0, $w, $h, $z[0], $z[1]);
        $f = wp_generate_password(24, false) . '.jpg'; if (imagejpeg($n, UOG_PRIV . '/' . $f, 82)) { $o[] = array('f' => $f, 'h' => md5_file(UOG_PRIV . '/' . $f)); }
    }
    return $o;
}
add_action('admin_post_uog_foto', function () {
    if (!current_user_can('manage_options')) { wp_die('Sin permiso', '', 403); }
    $f = preg_replace('/[^A-Za-z0-9]/', '', (string) ($_GET['f'] ?? '')); $r = UOG_PRIV . '/' . $f . '.jpg'; if (!$f || !is_file($r)) { wp_die('No existe', '', 404); }
    header('Content-Type: image/jpeg'); header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, max-age=600'); readfile($r); exit;
});

/* Señales de riesgo. Solo avisan: la decisión siempre es de una persona. */
function uog_senales($s) {
    global $wpdb; $d = $s->d; $o = array(); $t = uog_t('solic'); $dom = strtolower(substr(strrchr($s->correo, '@'), 1));
    if (preg_match('/(mailinator|guerrillamail|10minutemail|tempmail|temp-mail|yopmail|trashmail|sharklasers|getnada|dispostable|maildrop|moakt|fakeinbox|throwaway)/', $dom)) { $o[] = array(40, 'Correo desechable (' . $dom . ')'); }
    if (function_exists('checkdnsrr') && $dom && !@checkdnsrr($dom, 'MX')) { $o[] = array(30, 'El dominio del correo no recibe correos'); }
    $mal = "estado IN ('rechazada','suspendida')";
    if ($s->tel && $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE tel = %s AND id <> %d AND $mal", $s->tel, $s->id))) { $o[] = array(50, 'El mismo teléfono ya fue rechazado o suspendido'); }
    if ($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE ip_h = %s AND id <> %d AND $mal", $s->ip_h, $s->id))) { $o[] = array(35, 'Misma conexión que un vendedor rechazado o suspendido'); }
    elseif ($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE ip_h = %s AND id <> %d AND correo <> %s", $s->ip_h, $s->id, $s->correo))) { $o[] = array(15, 'Otra solicitud con otro correo desde la misma conexión'); }
    foreach ((array) ($d['fotos'] ?? array()) as $f) { if ($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE id <> %d AND datos LIKE %s", $s->id, '%' . $wpdb->esc_like($f['h']) . '%'))) { $o[] = array(40, 'Una foto ya se usó en otra solicitud'); break; } }
    foreach ((array) ($d['enlaces'] ?? array()) as $e) { $h = wp_parse_url($e, PHP_URL_HOST); $ruta = trim((string) wp_parse_url($e, PHP_URL_PATH), '/'); if ($h && $ruta !== '' && $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE id <> %d AND correo <> %s AND datos LIKE %s", $s->id, $s->correo, '%' . $wpdb->esc_like(trim(wp_json_encode($h . '/' . $ruta), '"')) . '%'))) { $o[] = array(35, 'Usa el mismo enlace que otra solicitud'); break; } }
    if (empty($d['enlaces'])) { $o[] = array(15, 'No dio tienda ni redes para revisar'); }
    if (empty($d['fotos'])) { $o[] = array(15, 'No mandó fotos de su mercancía'); }
    $txt = mb_strtolower(($d['marcas'] ?? '') . ' ' . ($d['que'] ?? '') . ' ' . $s->tienda);
    if (preg_match('/\b(r[eé]plica|clon|triple a|aaa|1:1|tipo original|calidad espejo|pirata)\b/u', $txt)) { $o[] = array(60, 'Habla de réplicas o clones'); }
    if (preg_match('/\b(apple|iphone|airpods|samsung|nike|jordan|adidas|gucci|louis vuitton|rolex|casio|ray.?ban|carolina herrera|dior|chanel|playstation|xbox|nintendo|dyson|stanley|lego)\b/u', $txt, $m) && !in_array($d['origen'] ?? '', array('distribuidor'), true)) { $o[] = array(20, 'Vende «' . $m[1] . '», marca que se falsifica mucho, sin decir que la compra a la marca o a un distribuidor'); }
    if (preg_match('/\b(arma|municiones|vapeador|vape|cigarro|receta m[eé]dica|medicamento|esteroide|cbd|marihuana|r[eé]plica de arma|loter[ií]a)\b/u', $txt, $m)) { $o[] = array(50, 'Producto que no aceptamos: ' . $m[1]); }
    if (preg_match('/\b(ultraofertas|mercado ?libre|amazon|walmart|liverpool|soporte|oficial)\b/u', mb_strtolower($s->tienda), $m)) { $o[] = array(25, 'El nombre de la tienda parece hacerse pasar por «' . $m[1] . '»'); }
    if ($s->tel && preg_match('/^(\d)\1{6,}/', $s->tel)) { $o[] = array(25, 'El teléfono parece inventado'); }
    return $o;
}
function uog_riesgo($o) { $p = 0; foreach ($o as $x) { $p += $x[0]; } return array(min(100, $p), $p >= 60 ? 'alto' : ($p >= 30 ? 'medio' : 'bajo')); }

/* Recibir la solicitud */
add_action('template_redirect', function () {
    if (!uog_on() || ($_POST['uog_vende'] ?? '') === '') { return; }
    $acc = sanitize_key($_POST['uog_vende']); $url = home_url('/vende/');
    if (!wp_verify_nonce($_POST['_uog'] ?? '', 'uog_vende')) { wp_die('La página caducó. Vuelve atrás, recarga e inténtalo otra vez.'); }
    if ($acc === 'mas') { $s = uog_solic((int) ($_POST['s'] ?? 0)); if (!$s || !hash_equals($s->clave, (string) ($_POST['k'] ?? '')) || $s->estado !== 'mas_info') { wp_die('Enlace no válido.'); }
        $d = $s->d; $d['respuestas'][] = array('f' => current_time('mysql'), 't' => uog_p('txt', 1500, true)); $d['fotos'] = array_slice(array_merge((array) ($d['fotos'] ?? array()), uog_fotos('fotos', 4)), 0, 12);
        uog_solic_pon($s->id, array('d' => $d, 'estado' => 'por_revisar')); uog_bit('solic', $s->id, 'El solicitante mandó más información', $s->correo); uog_mail(uog_admin(), 'Ya respondió: ' . $s->tienda, 'Mandó lo que le pediste', '<p>' . esc_html($s->tienda) . ' respondió. Ya puedes decidir.</p>' . uog_boton(home_url('/panel-tienda/?v=vendedores'), 'Revisar')); wp_safe_redirect(uog_solic_url($s)); exit; }
    if ($acc !== 'nueva') { return; }
    if (uog_p('web2') !== '' || time() - (int) ($_POST['t0'] ?? 0) < 8) { wp_safe_redirect(add_query_arg('e', 'x', $url)); exit; } // robots
    $l = uog_listas(); $correo = sanitize_email(uog_p('correo', 120)); $tel = preg_replace('/\D/', '', uog_p('tel', 20)); if (strlen($tel) === 12 && strpos($tel, '52') === 0) { $tel = substr($tel, 2); }
    $e = array(); $d = array();
    if (!is_email($correo)) { $e[] = 'Escribe un correo válido.'; } if (strlen($tel) !== 10) { $e[] = 'El teléfono debe tener 10 dígitos.'; }
    foreach (array('tipo', 'origen', 'cuantos', 'factura', 'dias') as $k) { $v = uog_p($k, 20); if (!isset($l[$k][$v])) { $e[] = 'Falta elegir una opción.'; } $d[$k] = $v; }
    $nombre = uog_p('nombre', 120); $tienda = uog_p('tienda', 60); $d['estado_mx'] = uog_p('estado_mx', 40); $d['ciudad'] = uog_p('ciudad', 60); $d['que'] = uog_p('que', 800, true); $d['marcas'] = uog_p('marcas', 300); $d['precio'] = uog_p('precio', 60); $d['paq'] = uog_p('paq', 80);
    $d['cats'] = array_slice(array_map('sanitize_text_field', (array) wp_unslash($_POST['cats'] ?? array())), 0, 6);
    foreach (array($nombre, $tienda, $d['que'], $d['ciudad']) as $v) { if (mb_strlen($v) < 3) { $e[] = 'Hay datos sin llenar.'; break; } }
    $d['enlaces'] = array(); foreach (array('e1', 'e2', 'e3') as $k) { $v = uog_p($k, 200); if ($v !== '') { if (!preg_match('~^https?://~i', $v)) { $v = 'https://' . $v; } $v = esc_url_raw($v); if ($v) { $d['enlaces'][] = $v; } } }
    if (empty($_POST['r1']) || empty($_POST['r2']) || empty($_POST['r3']) || empty($_POST['r4'])) { $e[] = 'Tienes que aceptar las 4 reglas para vender.'; }
    global $wpdb; $u = get_user_by('email', $correo); if ($u && dokan_is_user_seller($u->ID)) { $e[] = 'Ese correo ya tiene una tienda. Entra con tu cuenta.'; }
    if (!$e && $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uog_t('solic') . " WHERE correo = %s AND estado IN ('sin_confirmar','por_revisar','mas_info')", $correo))) { $e[] = 'Ya tenemos una solicitud con ese correo. Revisa tu bandeja: ahí está el enlace para ver cómo va.'; }
    if (!$e && !uog_freno('solic', 3, DAY_IN_SECONDS)) { $e[] = 'Recibimos varias solicitudes desde tu conexión. Inténtalo mañana.'; }
    if ($e) { set_transient('uog_e_' . uog_ip(), array_unique($e), 300); wp_safe_redirect(add_query_arg('e', 1, $url) . '#solicitud'); exit; }
    $d['fotos'] = uog_fotos('fotos', 4);
    $wpdb->insert(uog_t('solic'), array('f' => current_time('mysql'), 'estado' => 'sin_confirmar', 'correo' => $correo, 'nombre' => $nombre, 'tienda' => $tienda, 'datos' => wp_json_encode($d, JSON_UNESCAPED_UNICODE), 'clave' => wp_generate_password(32, false), 'ip_h' => uog_ip(), 'tel' => $tel));
    $s = uog_solic($wpdb->insert_id); uog_bit('solic', $s->id, 'Solicitud recibida', $correo);
    uog_mail($correo, 'Confirma tu correo para vender en UltraOfertas', 'Un paso más, ' . $nombre, '<p>Recibimos la solicitud de <b>' . esc_html($tienda) . '</b>. Confirma que este correo es tuyo y la revisamos.</p>' . uog_boton(add_query_arg('ok', 1, uog_solic_url($s)), 'Confirmar mi correo') . '<p>El enlace vale 3 días. Si tú no la mandaste, ignora este correo.</p>');
    wp_safe_redirect(add_query_arg('listo', 1, $url)); exit;
});

/* Confirmar correo (con botón, para que no lo haga solo el revisor de enlaces del correo) */
function uog_confirma($s) {
    if ($s->estado !== 'sin_confirmar' || strtotime($s->f) < strtotime(current_time('mysql')) - 3 * DAY_IN_SECONDS) { return; }
    uog_solic_pon($s->id, array('estado' => 'por_revisar')); $se = uog_senales($s); list($p, $n) = uog_riesgo($se); uog_bit('solic', $s->id, 'Correo confirmado. Riesgo ' . $n, $s->correo);
    $x = ''; foreach ($se as $q) { $x .= '<li>' . esc_html($q[1]) . '</li>'; }
    uog_mail(uog_admin(), 'Vendedor por aprobar: ' . $s->tienda . ' (riesgo ' . $n . ')', 'Quiere vender en tu tienda', '<p><b>' . esc_html($s->tienda) . '</b>, de ' . esc_html($s->nombre) . '. Vende: ' . esc_html($s->d['que']) . '</p>' . ($x ? '<p>Señales a revisar:</p><ul>' . $x . '</ul>' : '<p>Sin señales de riesgo.</p>') . uog_boton(home_url('/panel-tienda/?v=vendedores'), 'Revisar la solicitud'));
}

add_shortcode('uog_vende', function () {
    if (!uog_on()) { return '<p>Por ahora no recibimos solicitudes.</p>'; }
    ob_start(); uog_css_publico();
    $s = !empty($_GET['sol']) ? uog_solic((int) $_GET['sol']) : null; if ($s && !hash_equals($s->clave, (string) ($_GET['k'] ?? ''))) { $s = null; }
    if ($s) { if (($_POST['conf'] ?? '') === '1') { uog_confirma($s); $s = uog_solic($s->id); } uog_solic_vista($s); return ob_get_clean(); }
    if (isset($_GET['listo'])) { echo '<div class="uog"><div class="uog-caja centro"><h2>Revisa tu correo</h2><p>Te mandamos un enlace para confirmar que es tuyo. Tu solicitud entra a revisión cuando lo confirmes.</p><p class="sua">Si no lo ves en unos minutos, busca en correo no deseado.</p></div></div>'; return ob_get_clean(); }
    uog_vende_landing(); return ob_get_clean();
});
function uog_solic_vista($s) {
    $f = '<input type="hidden" name="_uog" value="' . wp_create_nonce('uog_vende') . '">';
    echo '<div class="uog"><div class="uog-caja"><h2>Solicitud de ' . esc_html($s->tienda) . '</h2>';
    if ($s->estado === 'sin_confirmar') { if (strtotime($s->f) < strtotime(current_time('mysql')) - 3 * DAY_IN_SECONDS) { echo '<p>Este enlace ya venció. Manda la solicitud otra vez.</p>'; } else { echo '<p>Confirma que este correo es tuyo para que la revisemos.</p><form method="post"><input type="hidden" name="conf" value="1"><button class="uog-b">Confirmar mi correo</button></form>'; } }
    $pas = array('por_revisar' => 1, 'mas_info' => 1, 'aprobada' => 3, 'rechazada' => 2, 'suspendida' => 3); $n = $pas[$s->estado] ?? 0;
    echo '<ol class="uog-av">'; foreach (array('Solicitud recibida', 'La estamos revisando', 'Decisión', 'Tu tienda abierta') as $i => $t) { if ($i === 3 && $s->estado === 'rechazada') { continue; } echo '<li class="' . ($i < $n || $s->estado === 'aprobada' ? 'ya' : ($i === $n && $s->estado !== 'sin_confirmar' ? 'es' : '')) . '">' . $t . '</li>'; } echo '</ol>';
    if ($s->estado === 'por_revisar') { echo '<p>Ya la tenemos. La revisa una persona, no una máquina, y te escribimos a ' . esc_html($s->correo) . '.</p>'; if (!empty($s->d['enlaces'])) { echo '<p>Para avanzar más rápido: pon este código en la descripción de tu página o red social mientras la revisamos: <b class="uog-cod">' . esc_html(uog_codigo($s)) . '</b></p>'; } }
    if ($s->estado === 'mas_info') { echo '<p><b>Necesitamos algo más:</b> ' . nl2br(esc_html((string) $s->nota)) . '</p><form method="post" enctype="multipart/form-data">' . $f . '<input type="hidden" name="uog_vende" value="mas"><input type="hidden" name="s" value="' . (int) $s->id . '"><input type="hidden" name="k" value="' . esc_attr($s->clave) . '"><label>Tu respuesta<textarea name="txt" rows="4" maxlength="1500" required></textarea></label><label>Fotos (opcional)<input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple></label><button class="uog-b">Enviar</button></form>'; }
    if ($s->estado === 'rechazada') { echo '<p>Esta vez no pudimos aprobarla.' . ($s->nota ? ' Motivo: ' . esc_html($s->nota) : '') . '</p>'; }
    if ($s->estado === 'suspendida') { echo '<p>Tu tienda está en pausa.' . ($s->nota ? ' Motivo: ' . esc_html($s->nota) : '') . '</p>'; }
    if ($s->estado === 'aprobada') { echo '<p>Tu tienda ya está abierta.</p><p><a class="uog-b" href="' . esc_url(dokan_get_navigation_url()) . '">Entrar a mi panel</a></p>'; }
    echo '</div></div>';
}
function uog_sel($n, $o, $ph = 'Elige una opción') { $h = '<select name="' . $n . '" required><option value="">' . $ph . '</option>'; foreach ($o as $k => $v) { $h .= '<option value="' . esc_attr(is_int($k) ? $v : $k) . '">' . esc_html($v) . '</option>'; } return $h . '</select>'; }
function uog_vende_landing() {
    $l = uog_listas(); $er = isset($_GET['e']) ? get_transient('uog_e_' . uog_ip()) : null; $c = uog_cfg(); $u = wp_get_current_user();
    echo '<div class="uog"><section class="uog-hero"><div><h2>Abre tu tienda junto a la comunidad de ofertas de México</h2><p>Sin mensualidad. Tú vendes y envías; nosotros cobramos por ti y te pagamos cuando el cliente recibe.</p><a class="uog-b cl" href="#solicitud">Empezar mi solicitud</a></div><svg viewBox="0 0 320 240" aria-hidden="true"><path d="M40 96h240v120a10 10 0 0 1-10 10H50a10 10 0 0 1-10-10z" fill="#fff"/><path d="M28 60 52 22h216l24 38v22a22 22 0 0 1-44 0 22 22 0 0 1-44 0 22 22 0 0 1-44 0 22 22 0 0 1-44 0 22 22 0 0 1-44 0 22 22 0 0 1-44 0z" fill="#FFC93C"/><path d="M72 60v22a22 22 0 0 0 44 0V60zm88 0v22a22 22 0 0 0 44 0V60zm88 0v22a22 22 0 0 0 44 0V60z" fill="#FF8A3D"/><rect x="64" y="124" width="104" height="74" rx="6" fill="#FFE3D3"/><rect x="194" y="124" width="62" height="102" rx="6" fill="#16213A"/><circle cx="246" cy="178" r="4" fill="#FFC93C"/><path d="M84 176l22-24 18 18 14-14 18 20v10H84z" fill="#E84A0C"/></svg></section>';
    echo '<section class="uog-3"><div><b>1. Cuéntanos qué vendes</b><p>La solicitud toma unos 5 minutos. No pedimos identificaciones ni datos del banco aquí.</p></div><div><b>2. La revisamos</b><p>Una persona revisa tu tienda, tus enlaces y las fotos de tu mercancía.</p></div><div><b>3. Empiezas a prueba</b><p>Hasta ' . (int) $c['p_prod'] . ' productos de hasta ' . uog_pesos($c['p_precio']) . '. Cuando entregas bien, quitamos los límites.</p></div></section>';
    echo '<section class="uog-caja"><h3>Así cuidamos a quien compra y a quien vende</h3><ul class="uog-l"><li>Todas las tiendas pasan por revisión, y cada producto también.</li><li>El dinero de cada venta se te libera ' . (int) $c['ret_prueba'] . ' días después de la entrega mientras estás a prueba, y ' . (int) $c['ret_pleno'] . ' días después cuando terminas la prueba.</li><li>Solo califica quien de verdad compró y recibió.</li><li>Tienes ' . (int) $c['h_envio'] . ' horas para enviar y subir tu guía.</li><li>Réplicas, clones y productos «tipo original» no entran.</li></ul></section>';
    echo '<section class="uog-caja" id="solicitud"><h2>Tu solicitud</h2>'; if ($er) { echo '<div class="uog-er">' . implode('<br>', array_map('esc_html', (array) $er)) . '</div>'; }
    echo '<div class="uog-pg" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div><form method="post" enctype="multipart/form-data" id="uog-f"><input type="hidden" name="uog_vende" value="nueva"><input type="hidden" name="_uog" value="' . wp_create_nonce('uog_vende') . '"><input type="hidden" name="t0" value="' . time() . '"><div style="position:absolute;left:-9999px" aria-hidden="true"><input name="web2" tabindex="-1" autocomplete="off"></div>';
    echo '<fieldset><legend>¿Quién eres?</legend><label>Tu nombre completo<input name="nombre" maxlength="120" required autocomplete="name" value="' . esc_attr($u->ID ? $u->display_name : '') . '"></label><label>Correo<input type="email" name="correo" required maxlength="120" autocomplete="email" value="' . esc_attr($u->ID ? $u->user_email : '') . '"><small>Aquí te avisamos todo. Te pediremos confirmarlo.</small></label><label>Teléfono (10 dígitos)<input type="tel" name="tel" required maxlength="16" pattern="[0-9 +()-]{10,16}" autocomplete="tel-national"></label><div class="dos"><label>Estado' . uog_sel('estado_mx', uog_estados_mx()) . '</label><label>Ciudad o municipio<input name="ciudad" required maxlength="60"></label></div></fieldset>';
    echo '<fieldset><legend>¿Cómo vendes?</legend><label>Nombre de tu tienda<input name="tienda" required maxlength="60"></label><label>¿Qué te describe mejor?' . uog_sel('tipo', $l['tipo']) . '</label><label>¿Puedes facturar?' . uog_sel('factura', $l['factura']) . '</label></fieldset>';
    echo '<fieldset><legend>¿Qué vas a vender?</legend><div class="uog-ch">'; foreach (get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => 0)) as $t) { if (is_object($t) && !in_array($t->slug, array('sin-categorizar', 'uncategorized'), true)) { echo '<label><input type="checkbox" name="cats[]" value="' . esc_attr($t->name) . '"><span>' . esc_html($t->name) . '</span></label>'; } }
    echo '</div><label>Cuéntanos tus productos<textarea name="que" rows="3" required maxlength="800" placeholder="Por ejemplo: lámparas de mesa hechas en Tonalá, de cerámica y madera"></textarea></label><label>Marcas que manejas<input name="marcas" maxlength="300" placeholder="Si son tuyos, escribe «marca propia»"></label><label>¿De dónde sale tu mercancía?' . uog_sel('origen', $l['origen']) . '</label><div class="dos"><label>¿Cuántos productos?' . uog_sel('cuantos', $l['cuantos']) . '</label><label>Precio más bajo y más alto<input name="precio" maxlength="60" placeholder="$150 a $900"></label></div><div class="dos"><label>¿En cuánto envías?' . uog_sel('dias', $l['dias']) . '</label><label>Paquetería que usas<input name="paq" maxlength="80"></label></div></fieldset>';
    echo '<fieldset><legend>Ayúdanos a comprobar que eres tú</legend><p class="sua">No pedimos INE ni datos del banco. Con esto podemos revisar que la tienda existe.</p><label>Tu tienda, página o red social<input name="e1" inputmode="url" maxlength="200" placeholder="facebook.com/mitienda"></label><label>Otro enlace (opcional)<input name="e2" inputmode="url" maxlength="200"></label><label>Otro más (opcional)<input name="e3" inputmode="url" maxlength="200"></label><label>Fotos de tu mercancía (hasta 4)<input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple><small>En una de ellas pon un papel con el nombre de tu tienda y la fecha de hoy. Solo las ve quien revisa.</small></label></fieldset>';
    echo '<fieldset><legend>Las 4 reglas</legend><label class="ck"><input type="checkbox" name="r1" value="1" required> Mis productos son originales y son míos para vender.</label><label class="ck"><input type="checkbox" name="r2" value="1" required> Envío a tiempo y subo la guía de cada pedido.</label><label class="ck"><input type="checkbox" name="r3" value="1" required> Entiendo que mi dinero se libera después de la entrega.</label><label class="ck"><input type="checkbox" name="r4" value="1" required> Respondo por devoluciones y garantías, y no saco la venta fuera de la tienda.</label></fieldset>';
    echo '<div class="uog-nav"><button type="button" class="uog-b2" data-a>Atrás</button><button type="button" class="uog-b" data-s>Seguir</button><button class="uog-b" data-e>Enviar solicitud</button></div></form></section></div>';
    ?><script>(function(){var f=document.getElementById('uog-f');if(!f)return;var p=[].slice.call(f.querySelectorAll('fieldset')),g=document.querySelectorAll('.uog-pg i'),n=0,a=f.querySelector('[data-a]'),s=f.querySelector('[data-s]'),e=f.querySelector('[data-e]');function v(m){p.forEach(function(x,i){x.hidden=i!==n});g.forEach(function(x,i){x.className=i<=n?'on':''});a.style.visibility=n?'visible':'hidden';s.hidden=n===p.length-1;e.hidden=!s.hidden;if(m){document.getElementById('solicitud').scrollIntoView({behavior:'smooth',block:'start'})}}function ok(){var c=p[n].querySelectorAll('input,select,textarea');for(var i=0;i<c.length;i++){if(!c[i].checkValidity()){c[i].reportValidity();return false}}return true}
    a.onclick=function(){if(n){n--;v(1)}};s.onclick=function(){if(ok()){n++;v(1)}};f.addEventListener('keydown',function(k){if(k.key==='Enter'&&k.target.tagName==='INPUT'&&n<p.length-1){k.preventDefault();s.click()}});f.addEventListener('submit',function(k){if(!ok()){k.preventDefault();return}e.disabled=true;e.textContent='Enviando…'});try{var g0=JSON.parse(sessionStorage.getItem('uog')||'{}');[].forEach.call(f.elements,function(x){if(x.name&&!/hidden|file|checkbox/.test(x.type)&&g0[x.name]&&!x.value)x.value=g0[x.name]});f.addEventListener('input',function(){var o={};[].forEach.call(f.elements,function(x){if(x.name&&!/hidden|file|checkbox/.test(x.type))o[x.name]=x.value});sessionStorage.setItem('uog',JSON.stringify(o))})}catch(z){}v()})();</script><?php
}
function uog_css_publico() { static $y; if ($y) { return; } $y = 1; ?><style>.uog{max-width:980px;margin:0 auto;color:#1d2433;font-size:17px;line-height:1.5}.uog *{box-sizing:border-box}.uog h2{font-size:clamp(25px,4vw,34px);line-height:1.15;margin:0 0 12px;font-weight:800;letter-spacing:-.02em;color:inherit}.uog h3{font-size:22px;margin:0 0 10px;font-weight:700;color:inherit}.uog p{margin:0 0 14px}.uog .sua,.uog small{color:#5b6475}.uog small{display:block;font-size:14px;margin-top:5px;font-weight:400}.uog-hero{display:grid;grid-template-columns:1.25fr 1fr;gap:26px;align-items:center;background:#E84A0C;color:#fff;border-radius:22px;padding:38px}.uog-hero p{font-size:19px}.uog-hero svg{width:100%;height:auto}.uog-b,.uog a.uog-b,.uog button.uog-b{display:inline-block;background:#E84A0C;color:#fff;border:0;border-radius:12px;padding:14px 24px;font-size:17px;font-weight:700;text-decoration:none;cursor:pointer;min-height:50px}.uog a.uog-b.cl{background:#fff;color:#B83200}.uog button.uog-b2{background:#eef0f4;color:#1d2433;border:0;border-radius:12px;padding:14px 22px;font-size:17px;font-weight:600;min-height:50px}.uog-3{display:grid;grid-template-columns:repeat(3,1fr);gap:26px;margin:30px 4px}.uog-3 b{font-size:19px}.uog-3 p{margin:6px 0 0;color:#404a5c}.uog-caja{background:#fff;border:1px solid #e3e6ec;border-radius:20px;padding:30px;margin:22px 0;scroll-margin-top:130px}.uog-caja.centro{text-align:center}.uog-l{margin:0;padding-left:22px}.uog-l li{margin:0 0 8px}.uog label{display:block;font-weight:600;margin:0 0 16px}.uog input:not([type=checkbox]):not([type=radio]),.uog select,.uog textarea{display:block;width:100%;margin-top:6px;padding:12px 14px;border:1.5px solid #c8cdd8;border-radius:11px;font:inherit;font-weight:400;background:#fff;color:inherit;min-height:50px;box-shadow:none}.uog input:focus,.uog select:focus,.uog textarea:focus{outline:3px solid #ffc7ae;border-color:#E84A0C}.uog fieldset{background:none;border:0;padding:0;margin:0;min-width:0}.uog fieldset[hidden],.uog button[hidden]{display:none!important}.uog legend{font-size:22px;font-weight:700;margin:0 0 16px;padding:0;background:none}.uog .dos{display:grid;grid-template-columns:1fr 1fr;gap:16px}.uog label.ck{display:flex;gap:12px;font-weight:500;align-items:flex-start}.uog .ck input{width:22px;height:22px;flex:none;margin:2px 0 0}.uog-ch{display:flex;flex-wrap:wrap;gap:9px;margin:0 0 18px}.uog-ch label{margin:0;font-weight:500}.uog-ch input{position:absolute;opacity:0}.uog-ch span{display:block;padding:10px 16px;border:1.5px solid #c8cdd8;border-radius:22px;cursor:pointer}.uog-ch input:checked+span{background:#1d2433;color:#fff;border-color:#1d2433}.uog-ch input:focus-visible+span{outline:3px solid #ffc7ae}.uog-nav{display:flex;justify-content:space-between;gap:12px;margin-top:8px}.uog-pg{display:flex;gap:7px;margin:0 0 24px}.uog-pg i{flex:1;height:6px;border-radius:3px;background:#e3e6ec}.uog-pg i.on{background:#E84A0C}.uog-er{background:#fde8e6;color:#8c1d13;border-radius:12px;padding:14px 16px;margin:0 0 18px;font-weight:600}.uog-av{list-style:none;margin:18px 0;padding:0}.uog-av li{position:relative;padding:0 0 18px 34px;color:#7a8394}.uog-av li:before{content:"";position:absolute;left:4px;top:5px;width:14px;height:14px;border-radius:50%;background:#d5dae3}.uog-av li:not(:last-child):after{content:"";position:absolute;left:10px;top:21px;bottom:-3px;width:2px;background:#d5dae3}.uog-av .ya,.uog-av .es{color:#1d2433;font-weight:600}.uog-av .ya:before{background:#1f8a4c}.uog-av .es:before{background:#E84A0C;box-shadow:0 0 0 4px #ffd9c7}.uog-cod{background:#fff3d1;padding:4px 10px;border-radius:7px;letter-spacing:.04em}@media(max-width:700px){.uog-hero{grid-template-columns:1fr;padding:26px 22px}.uog-hero svg{max-width:220px;margin:0 auto}.uog-3{grid-template-columns:1fr;gap:18px}.uog-caja{padding:22px 18px;border-radius:16px}.uog .dos{grid-template-columns:1fr;gap:0}}</style><?php }

/* Una sola puerta: se cierran las altas directas de vendedor que trae Dokan. */
add_action('init', function () { if (uog_on()) { remove_action('woocommerce_register_form', 'dokan_seller_reg_form_fields'); } }, 20);
add_filter('dokan_register_user_role', function ($r) { return uog_on() ? array('customer') : $r; });
add_action('template_redirect', function () {
    if (!uog_on()) { return; } $pg = (array) get_option('dokan_pages'); global $wp;
    if ((!empty($pg['vendor_onboarding']) && is_page((int) $pg['vendor_onboarding'])) || strpos((string) $wp->request, 'account-migration') !== false) { wp_safe_redirect(home_url('/vende/')); exit; }
}, 5);
/* Si alguien queda como vendedor por otra vía, entra apagado y se avisa. */
add_action('dokan_new_seller_created', function ($uid) { if (uog_on()) { update_user_meta($uid, 'dokan_enable_selling', 'no'); uog_bit('vend', $uid, 'Alta por otra vía: queda sin vender hasta aprobarlo'); } }, 30);

/* Aprobar: crea la cuenta de vendedor, a prueba. */
function uog_aprobar($s) {
    if ($s->uid || !in_array($s->estado, array('por_revisar', 'mas_info'), true)) { return 'Esa solicitud ya se atendió.'; }
    $u = get_user_by('email', $s->correo); $nuevo = !$u; $slug = sanitize_title($s->tienda) ?: 'tienda-' . $s->id;
    if ($nuevo) { $log = substr($slug, 0, 40); $i = 1; while (username_exists($log)) { $log = substr($slug, 0, 40) . '-' . (++$i); } $id = wp_insert_user(array('user_login' => $log, 'user_pass' => wp_generate_password(28), 'user_email' => $s->correo, 'display_name' => $s->tienda, 'first_name' => $s->nombre, 'user_nicename' => $log, 'role' => 'seller')); if (is_wp_error($id)) { return $id->get_error_message(); } }
    else { $id = $u->ID; if (user_can($id, 'manage_options')) { return 'Ese correo es de un administrador.'; } $u->add_role('seller'); }
    update_user_meta($id, 'dokan_profile_settings', array('store_name' => $s->tienda, 'phone' => '', 'show_email' => 'no', 'address' => array('city' => $s->d['ciudad'], 'state' => $s->d['estado_mx'], 'country' => 'MX', 'street_1' => '', 'street_2' => '', 'zip' => ''), 'location' => '', 'banner' => 0, 'icon' => '', 'gravatar' => 0)); update_user_meta($id, 'dokan_store_name', $s->tienda);
    update_user_meta($id, 'dokan_enable_selling', 'yes'); update_user_meta($id, 'dokan_publishing', 'no'); update_user_meta($id, '_uomk_estado', 'aprobado'); update_user_meta($id, '_uog_nivel', 'prueba'); update_user_meta($id, '_uog_desde', time()); update_user_meta($id, '_uog_solic', $s->id);
    uog_solic_pon($s->id, array('estado' => 'aprobada', 'uid' => $id)); uog_bit('vend', $id, 'Aprobado a prueba: ' . $s->tienda);
    $url = dokan_get_navigation_url(); if ($nuevo) { $us = get_userdata($id); $url = network_site_url('wp-login.php?action=rp&key=' . get_password_reset_key($us) . '&login=' . rawurlencode($us->user_login), 'login'); } $c = uog_cfg();
    uog_mail($s->correo, 'Tu tienda en UltraOfertas fue aprobada', 'Bienvenido, ' . $s->nombre, '<p><b>' . esc_html($s->tienda) . '</b> ya puede vender. ' . ($nuevo ? 'Crea tu contraseña y entra a tu panel.' : 'Entra con la cuenta que ya tenías.') . '</p>' . uog_boton($url, $nuevo ? 'Crear mi contraseña' : 'Entrar a mi panel') . '<p>Empiezas a prueba: hasta ' . (int) $c['p_prod'] . ' productos, de hasta ' . uog_pesos($c['p_precio']) . ' cada uno. Revisamos cada producto antes de publicarlo.</p><p>Tu panel: ' . esc_html(dokan_get_navigation_url()) . '</p>');
    return '';
}
