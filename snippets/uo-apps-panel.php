/* UO-APPS-PANEL · Centro de mando de las apps + paneles de Tarjetas, Lista y ¿Qué le regalo? (21 dic 2026, Claude)
   Sergio (voz, 21 dic): un panel por app (estadísticas, bloquear, borrar, configurar) y un panel general con las cifras
   de todas las apps, SOLO para él, con su cuenta y un segundo paso de seguridad.
   - 22 dic (Sergio): NO dentro del WP admin. Vive aparte en https://admin.ultraofertas.mx/ y se entra con el mismo
     usuario y contraseña de ultraofertas.mx + el código de Google Authenticator (el 2FA de Wordfence que ya usa).
     Solo el usuario dueño (opción uoapps_dueno, por omisión 1). Sesión propia de 12 h (galleta solo de ese subdominio).
   - 29 dic (Sergio): si ya tiene abierta su sesión de administrador en ultraofertas.mx, entra directo, sin contraseña ni código.
     Pase de un solo uso (60 s, atado al navegador). El acceso se cae al cerrar esa sesión. Sin sesión: contraseña + código, y solo el dueño.
     Escotilla del pase: uoadm_pase_off = 1.
   - Tarjetas: botón «Reportar esta tarjeta»; con 3 reportes de personas distintas se oculta sola (opción uotj_ocultas).
   - No muestra mensajes privados: de las tarjetas solo ocasión, fecha y vistas; de las listas, nombre y cantidad.
   Escotilla: uoapps_off = 1. */
if (!defined('ABSPATH')) { return; }

/* ---------- Reportes de tarjetas ---------- */
function uoapps_ocultas() { $o = get_option('uotj_ocultas', array()); return is_array($o) ? $o : array(); }
function uoapps_rep() {
    $app = sanitize_key($_POST['app'] ?? ''); $cod = preg_replace('~[^a-z0-9]~', '', strtolower((string) ($_POST['codigo'] ?? '')));
    if ($app !== 'tarjeta' || $cod === '') { wp_send_json(array('ok' => true)); }
    $ip = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''); $q = substr(hash('sha256', $ip . wp_salt('nonce')), 0, 20);
    $k = 'uoapps_rp_' . $q; $n = (int) get_transient($k); if ($n >= 10) { wp_send_json(array('ok' => true)); } set_transient($k, $n + 1, HOUR_IN_SECONDS);
    $r = get_option('uoapps_rep', array()); if (!is_array($r)) { $r = array(); }
    $r['tarjeta'][$cod][$q] = array('t' => time(), 'm' => sanitize_key(mb_substr(remove_accents((string) wp_unslash($_POST['motivo'] ?? 'otro')), 0, 20)));
    update_option('uoapps_rep', $r, false);
    if (count($r['tarjeta'][$cod]) >= 3) { $o = uoapps_ocultas(); if (!in_array($cod, $o, true)) { $o[] = $cod; update_option('uotj_ocultas', $o, false); do_action('uopp_aviso', 'Tarjeta oculta por reportes', 'Una tarjeta digital recibió 3 reportes y se ocultó sola. Revísala en el Centro de mando → Tarjetas.', false); } }
    wp_send_json(array('ok' => true));
}
add_action('wp_ajax_uoapps_rep', 'uoapps_rep'); add_action('wp_ajax_nopriv_uoapps_rep', 'uoapps_rep');
/* Una tarjeta oculta deja de verse (antes de que la atienda el 729). */
function uoapps_tj_bloquea() { if (($_REQUEST['op'] ?? '') === 'ver') { $cod = preg_replace('~[^a-z0-9]~', '', strtolower((string) ($_REQUEST['codigo'] ?? ''))); if ($cod !== '' && in_array($cod, uoapps_ocultas(), true)) { wp_send_json(array('ok' => false, 'error' => 'Esta tarjeta no está disponible.')); } } }
add_action('wp_ajax_uotj', 'uoapps_tj_bloquea', 1); add_action('wp_ajax_nopriv_uotj', 'uoapps_tj_bloquea', 1);
add_action('wp_footer', function () {
    $p = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    if (!preg_match('~^/tarjetas/([a-z0-9]+)/?$~', $p, $m)) { return; }
    echo '<div style="text-align:center;margin:18px 0 30px;font:13px system-ui,sans-serif"><a href="#" style="color:#9aa0a6" onclick="var m=prompt(\'¿Qué tiene de malo esta tarjeta? (insultos, adultos, estafa u otro)\');if(!m)return false;var f=new FormData();f.append(\'action\',\'uoapps_rep\');f.append(\'app\',\'tarjeta\');f.append(\'codigo\',' . esc_attr(wp_json_encode($m[1])) . ');f.append(\'motivo\',m);fetch(' . esc_attr(wp_json_encode(admin_url('admin-ajax.php'))) . ',{method:\'POST\',body:f}).then(function(){alert(\'Gracias, la vamos a revisar.\')});return false;">Reportar esta tarjeta</a></div>';
}, 50);

/* ---------- Datos ---------- */
function uoapps_serie_ev($op, $claves, $dias = 30) {
    $ev = get_option($op, array()); $s = array();
    for ($i = $dias - 1; $i >= 0; $i--) { $d = wp_date('Y-m-d', time() - $i * DAY_IN_SECONDS); $n = 0; foreach ((array) $claves as $k) { $n += (int) ($ev[$d][$k] ?? 0); } $s[$d] = $n; }
    return $s;
}
function uoapps_serie_sql($tabla, $col = 'creado', $dias = 30) {
    global $wpdb; $s = array(); for ($i = $dias - 1; $i >= 0; $i--) { $s[wp_date('Y-m-d', time() - $i * DAY_IN_SECONDS)] = 0; }
    if (!$wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $tabla))) { return $s; }
    foreach ($wpdb->get_results($wpdb->prepare("SELECT DATE($col) d, COUNT(*) n FROM $tabla WHERE $col >= %s GROUP BY d", array_key_first($s)), ARRAY_A) as $r) { if (isset($s[$r['d']])) { $s[$r['d']] = (int) $r['n']; } }
    return $s;
}
function uoapps_n($tabla, $where = '') { global $wpdb; return $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $tabla)) ? (int) $wpdb->get_var("SELECT COUNT(*) FROM $tabla $where") : 0; }
function uoapps_barras($serie, $col) {
    $max = max(1, max($serie ?: array(1))); $w = 10; $h = 46; $svg = '<svg viewBox="0 0 ' . (count($serie) * $w) . ' ' . $h . '" preserveAspectRatio="none" style="width:100%;height:50px;display:block">';
    $i = 0; foreach ($serie as $d => $v) { $bh = $v ? max(2, (int) round($v / $max * $h)) : 1; $svg .= '<rect x="' . ($i * $w + 1) . '" y="' . ($h - $bh) . '" width="' . ($w - 2) . '" height="' . $bh . '" rx="1.5" fill="' . $col . '"' . ($v ? '' : ' opacity=".25"') . '><title>' . esc_html($d . ': ' . $v) . '</title></rect>'; $i++; }
    return $svg . '</svg>';
}
function uoapps_semana($serie) { $v = array_values($serie); $a = array_sum(array_slice($v, -7)); $b = array_sum(array_slice($v, -14, 7)); return array($a, $b); }
function uoapps_apps() {
    global $wpdb; $p = $wpdb->prefix; $a = array();
    $a['arbol'] = array('Mi Árbol', '🎄', '#16a34a', 'https://miarbol.ultraofertas.mx/', admin_url('tools.php?page=uo-arbol'),
        array('Árboles' => uoapps_n($p . 'uoarbol'), 'Mensajes y regalos' => uoapps_n($p . 'uoarbol_item'), 'Fotos y notas' => uoapps_n($p . 'uoarbol_media'), 'Pagos' => uoapps_n($p . 'uoarbol_pago', "WHERE estado IN ('pagado','approved','aprobado')")),
        uoapps_serie_ev('uoarbol_ev', array('arbol', 'mensaje', 'clic', 'imagen', 'copiar', 'red', 'lista_c', 'pista')), 'actividad');
    $a['mislinks'] = array('Mis Links', '🔗', '#7c3aed', 'https://mislinks.ultraofertas.mx/', admin_url('tools.php?page=uo-mislinks'),
        array('Páginas' => uoapps_n($p . 'uoml_pag'), 'Códigos' => uoapps_n($p . 'uoml_link', 'WHERE activo=1'), 'Pro' => uoapps_n($p . 'uoml_pag', 'WHERE pro=1'), 'Reportes nuevos' => uoapps_n($p . 'uoml_rep', "WHERE estado='nuevo'")),
        uoapps_serie_sql($p . 'uoml_pag'), 'páginas nuevas');
    $a['regalo'] = array('¿Qué le regalo?', '🎁', '#dc2626', home_url('/que-le-regalo/'), admin_url('admin.php?page=uo-mando&app=regalo'),
        array('Búsquedas (30 d)' => array_sum(uoapps_serie_ev('uoqr_ev', array('quiz'))), 'Clics a tiendas (30 d)' => array_sum(uoapps_serie_ev('uoqr_ev', array('clic')))),
        uoapps_serie_ev('uoqr_ev', array('quiz')), 'búsquedas');
    $a['tarjetas'] = array('Tarjetas digitales', '💌', '#db2777', home_url('/tarjetas/'), admin_url('admin.php?page=uo-mando&app=tarjetas'),
        array('Tarjetas' => uoapps_n($p . 'uotarjeta'), 'Vistas (30 d)' => array_sum(uoapps_serie_ev('uotj_ev', array('vista'))), 'Ocultas' => count(uoapps_ocultas())),
        uoapps_serie_sql($p . 'uotarjeta'), 'tarjetas nuevas');
    $a['lista'] = array('Lista de compras', '🛒', '#0891b2', home_url('/lista/'), admin_url('admin.php?page=uo-mando&app=lista'),
        array('Listas' => uoapps_n($p . 'uolista'), 'Cosas en listas' => uoapps_n($p . 'uolista_item'), 'Consultas de precio (30 d)' => array_sum(uoapps_serie_ev('uolista_ev', array('precio')))),
        uoapps_serie_sql($p . 'uolista'), 'listas nuevas');
    return $a;
}

/* ---------- admin.ultraofertas.mx: acceso propio con usuario, contraseña y Google Authenticator ---------- */
define('UOADM_HOST', 'admin.ultraofertas.mx');
function uoadm_ip() { return (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''); }
function uoadm_ua() { return substr(hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? '')), 0, 16); }
function uoadm_sesion() {
    $tk = (string) ($_COOKIE['uoadm'] ?? ''); if (strlen($tk) !== 48 || !ctype_alnum($tk)) { return null; }
    $s = get_transient('uoadm_s_' . substr(hash('sha256', $tk), 0, 40));
    if (!is_array($s) || ($s['ua'] ?? '') !== uoadm_ua() || (int) ($s['x'] ?? 0) < time()) { return null; }
    $u = get_userdata((int) $s['u']); if (!$u || !user_can($u, 'manage_options') || (int) $u->ID !== (int) get_option('uoapps_dueno', 1)) { return null; }
    if (!empty($s['ws'])) { $W = get_user_meta((int) $u->ID, 'session_tokens', true); if (!is_array($W) || empty($W[$s['ws']]) || (int) ($W[$s['ws']]['expiration'] ?? 0) < time()) { return null; } }
    $s['tk'] = $tk; return $s;
}
function uoadm_abre($uid, $ws = '') {
    $tk = wp_generate_password(48, false); $exp = time() + 12 * HOUR_IN_SECONDS;
    set_transient('uoadm_s_' . substr(hash('sha256', $tk), 0, 40), array('u' => (int) $uid, 'ua' => uoadm_ua(), 'x' => $exp, 'csrf' => wp_generate_password(32, false), 'ip' => uoadm_ip(), 'ws' => $ws), 12 * HOUR_IN_SECONDS);
    uoadm_galleta($tk, $exp);
}
/* Pase desde ultraofertas.mx: solo el dueño con su sesión abierta; los demás van al formulario. */
function uoadm_pase() {
    nocache_headers(); header('Referrer-Policy: no-referrer'); $b = 'https://' . UOADM_HOST; $e = (string) ($_GET['e'] ?? ''); $uid = get_current_user_id();
    if (get_option('uoadm_pase_off') || !preg_match('~^[A-Za-z0-9]{32}$~', $e) || !$uid || $uid !== (int) get_option('uoapps_dueno', 1) || !current_user_can('manage_options') || wp_get_session_token() === '') { wp_redirect($b . '/?sin=1', 303); exit; }
    $k = wp_generate_password(48, false);
    set_transient('uoadm_k_' . substr(hash('sha256', $k), 0, 40), array('u' => $uid, 'e' => hash('sha256', $e), 'ua' => uoadm_ua(), 'ws' => hash('sha256', wp_get_session_token()), 'x' => time() + 60), 60);
    wp_redirect($b . '/pase?k=' . $k, 303); exit;
}
add_action('wp_ajax_uoadm_pase', 'uoadm_pase'); add_action('wp_ajax_nopriv_uoadm_pase', 'uoadm_pase');
function uoadm_canje() {
    $k = (string) ($_GET['k'] ?? ''); $e = (string) ($_COOKIE['uoadm_st'] ?? ''); $t = 'uoadm_k_' . substr(hash('sha256', $k), 0, 40);
    $d = strlen($k) === 48 && ctype_alnum($k) ? get_transient($t) : false; delete_transient($t);
    setcookie('uoadm_st', '', array('expires' => 1, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax'));
    $ok = is_array($d) && (int) $d['x'] >= time() && $e !== '' && hash_equals($d['e'], hash('sha256', $e)) && $d['ua'] === uoadm_ua() && (int) $d['u'] === (int) get_option('uoapps_dueno', 1);
    if ($ok) { uoadm_abre($d['u'], $d['ws']); uoapps_bit('entrada', 'Entrada con su sesión del sitio desde ' . uoadm_ip()); }
    /* página intermedia, no redirección: así la galleta Strict viaja aunque se llegue desde un enlace de fuera */
    uoadm_html('Centro de mando', '<div class="w"><div class="c">Abriendo… <a href="' . ($ok ? '/' : '/?sin=1') . '">Continuar</a></div></div><script>location.replace(' . ($ok ? '"/"' : '"/?sin=1"') . ')</script>');
}
function uoadm_galleta($tk, $exp) { setcookie('uoadm', $tk, array('expires' => $exp, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Strict')); }
function uoadm_headers() {
    nocache_headers(); header('Cache-Control: no-store, no-cache, must-revalidate, private'); header('X-Frame-Options: DENY'); header('X-Robots-Tag: noindex, nofollow');
    header('Referrer-Policy: no-referrer'); header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; form-action 'self'");
}
function uoadm_html($titulo, $cuerpo) {
    echo '<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>' . esc_html($titulo) . '</title><style>'
        . '*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;background:#0f1222;color:#e8e9f3}a{color:#a5b4fc}'
        . '.top{display:flex;justify-content:space-between;align-items:center;padding:14px 20px;background:#151a33;border-bottom:1px solid #262c4d}.top b{font-size:17px}'
        . '.w{max-width:1180px;margin:0 auto;padding:18px}.g{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:14px}'
        . '.c{background:#171c36;border:1px solid #262c4d;border-radius:16px;padding:16px}.c h2{margin:0 0 8px;font-size:18px}.k{display:flex;flex-wrap:wrap;gap:14px;margin:8px 0}.k b{display:block;font-size:24px}.k span,.s{font-size:12px;color:#9aa0c3}'
        . '.bt{display:inline-block;border:0;border-radius:10px;padding:9px 13px;background:#4f46e5;color:#fff;font-weight:700;cursor:pointer;text-decoration:none;font-size:14px}.bt.o{background:#262c4d}.bt.r{background:#7f1d1d}'
        . 'input{width:100%;padding:11px 12px;border-radius:10px;border:1px solid #333a66;background:#0f1222;color:#fff;font-size:16px;margin:4px 0 12px}label{font-weight:700;font-size:13px}'
        . 'table{width:100%;border-collapse:collapse;font-size:14px}td,th{padding:8px;border-bottom:1px solid #262c4d;text-align:left;vertical-align:top}form.in{display:inline}form.in input{width:auto;padding:6px 8px;margin:0;font-size:13px}'
        . '.err{background:#3b1220;border:1px solid #7f1d1d;padding:10px;border-radius:10px;margin-bottom:12px}.ok{background:#0f2e22;border:1px solid #14532d;padding:10px;border-radius:10px;margin-bottom:12px}'
        . '</style></head><body>' . $cuerpo . '</body></html>';
    exit;
}
function uoadm_login($err = '') {
    $f = wp_generate_password(24, false); set_transient('uoadm_lf_' . $f, 1, 15 * MINUTE_IN_SECONDS);
    uoadm_html('Centro de mando · UltraOfertas', '<div class="w" style="max-width:420px;margin-top:8vh"><div class="c"><h2>🧭 Centro de mando</h2><p class="s">No tienes abierta tu sesión de administrador en ultraofertas.mx. Ábrela allá y <a href="/">vuelve a entrar</a>, o entra aquí con tu usuario, contraseña y el código de Google Authenticator.</p>'
        . ($err !== '' ? '<div class="err">' . esc_html($err) . '</div>' : '')
        . '<form method="post" action="/entrar" autocomplete="on"><input type="hidden" name="f" value="' . esc_attr($f) . '"><label>Usuario o correo</label><input name="u" autocomplete="username" required><label>Contraseña</label><input name="p" type="password" autocomplete="current-password" required><label>Código de Google Authenticator</label><input name="c" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9a-fA-F ]{6,19}" required><button class="bt" style="width:100%">Entrar</button></form></div></div>');
}
function uoadm_entrar() {
    $ip = uoadm_ip(); $ki = 'uoadm_fi_' . substr(md5($ip . wp_salt('nonce')), 0, 16); $ni = (int) get_transient($ki); $ng = (int) get_transient('uoadm_fg');
    if ($ni >= 5 || $ng >= 20) { uoadm_login('Demasiados intentos. Espera 15 minutos.'); }
    $f = preg_replace('~[^A-Za-z0-9]~', '', (string) ($_POST['f'] ?? '')); if ($f === '' || !get_transient('uoadm_lf_' . $f)) { uoadm_login('La página caducó. Intenta de nuevo.'); } delete_transient('uoadm_lf_' . $f);
    $falla = function ($msg) use ($ki, $ni, $ng, $ip) {
        set_transient($ki, $ni + 1, 15 * MINUTE_IN_SECONDS); set_transient('uoadm_fg', $ng + 1, HOUR_IN_SECONDS); uoapps_bit('falla', 'Intento fallido desde ' . $ip);
        if ($ni + 1 === 3) { do_action('uopp_aviso', 'Intentos fallidos en el Centro de mando', '3 intentos fallidos de entrar a admin.ultraofertas.mx desde ' . $ip . '. Si no fuiste tú, revisa tu contraseña.', true); }
        sleep(1); uoadm_login($msg);
    };
    $login = sanitize_user(wp_unslash((string) ($_POST['u'] ?? '')), true); $pass = (string) wp_unslash($_POST['p'] ?? ''); $code = preg_replace('~[^0-9a-fA-F ]~', '', (string) ($_POST['c'] ?? ''));
    $u = is_email($login) ? get_user_by('email', $login) : get_user_by('login', $login);
    if (!$u || !wp_check_password($pass, $u->user_pass, $u->ID)) { $falla('Usuario, contraseña o código incorrectos.'); }
    if ((int) $u->ID !== (int) get_option('uoapps_dueno', 1) || !user_can($u, 'manage_options')) { $falla('Usuario, contraseña o código incorrectos.'); }
    if (!class_exists('\WordfenceLS\Controller_TOTP')) { $falla('No está disponible la verificación en dos pasos. Avísale a Claude.'); }
    $ok = \WordfenceLS\Controller_TOTP::shared()->validate_2fa($u, $code);
    if ($ok !== true) { $falla($ok === null ? 'Tu cuenta no tiene activado Google Authenticator.' : 'Usuario, contraseña o código incorrectos.'); }
    uoadm_abre($u->ID); delete_transient($ki); uoapps_bit('entrada', 'Entrada desde ' . $ip);
    wp_redirect('/', 303); exit;
}
add_action('template_redirect', function () {
    if (strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) !== UOADM_HOST) { return; }
    if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); } /* WP Super Cache: nunca guardar estas páginas */
    uoadm_headers(); status_header(200);
    if (get_option('uoapps_off')) { uoadm_html('Centro de mando', '<div class="w"><div class="c">Apagado.</div></div>'); }
    $path = trim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/');
    if ($path === 'entrar' && $_SERVER['REQUEST_METHOD'] === 'POST') { uoadm_entrar(); }
    $s = uoadm_sesion();
    if ($path === 'salir') { if ($s) { delete_transient('uoadm_s_' . substr(hash('sha256', $s['tk']), 0, 40)); } uoadm_galleta('', time() - 3600); wp_redirect('/?sin=1', 303); exit; }
    if (!$s && $path === 'pase') { uoadm_canje(); }
    if (!$s && $_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['sin']) && !get_option('uoadm_pase_off')) {
        $e = wp_generate_password(32, false); setcookie('uoadm_st', $e, array('expires' => time() + 300, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax'));
        wp_redirect('https://ultraofertas.mx/wp-admin/admin-ajax.php?action=uoadm_pase&e=' . $e, 303); exit;
    }
    if (!$s) { uoadm_login(); }
    wp_set_current_user((int) $s['u']);
    if ($path === 'accion' && $_SERVER['REQUEST_METHOD'] === 'POST') { uoadm_accion($s); }
    $app = preg_match('~^app/([a-z]+)$~', $path, $m) ? $m[1] : '';
    uoadm_html('Centro de mando · UltraOfertas', '<div class="top"><b>🧭 Centro de mando</b><span><a href="/">Resumen</a> · <a href="/salir">Salir</a></span></div><div class="w">' . uoapps_contenido($app, $s['csrf']) . '</div>');
}, 0);
function uoadm_accion($s) {
    if (!hash_equals((string) $s['csrf'], (string) ($_POST['t'] ?? ''))) { wp_die('Sesión no válida', 403); }
    global $wpdb; $a = sanitize_key($_POST['a'] ?? ''); $cod = preg_replace('~[^a-z0-9]~', '', strtolower((string) ($_POST['cod'] ?? ''))); $id = (int) ($_POST['id'] ?? 0); $app = sanitize_key($_POST['app'] ?? '');
    if ($a === 'tj_ocultar') { $o = uoapps_ocultas(); if (!in_array($cod, $o, true)) { $o[] = $cod; } update_option('uotj_ocultas', $o, false); uoapps_bit($a, $cod); }
    if ($a === 'tj_mostrar') { update_option('uotj_ocultas', array_values(array_diff(uoapps_ocultas(), array($cod))), false); $r = get_option('uoapps_rep', array()); unset($r['tarjeta'][$cod]); update_option('uoapps_rep', $r, false); uoapps_bit($a, $cod); }
    if ($a === 'tj_borrar' && ($_POST['confirma'] ?? '') === 'BORRAR') { $wpdb->delete($wpdb->prefix . 'uotarjeta', array('codigo' => $cod)); uoapps_bit($a, $cod); }
    if ($a === 'lista_borrar' && ($_POST['confirma'] ?? '') === 'BORRAR') { $wpdb->delete($wpdb->prefix . 'uolista_item', array('lista_id' => $id)); $wpdb->delete($wpdb->prefix . 'uolista', array('id' => $id)); uoapps_bit($a, 'lista ' . $id); }
    if ($a === 'interruptor') { $op = array('regalo' => 'uoqr_off', 'tarjetas' => 'uotj_off', 'lista' => 'uolista_off')[$app] ?? ''; if ($op !== '') { update_option($op, get_option($op) ? 0 : 1, false); uoapps_bit($a, $op . '=' . (int) get_option($op)); } }
    wp_redirect('/app/' . $app . '?ok=1', 303); exit;
}
function uoapps_f($a, $txt, $app, $extra = '', $cls = 'bt o') {
    global $uoapps_csrf;
    return '<form class="in" method="post" action="/accion"><input type="hidden" name="t" value="' . esc_attr($uoapps_csrf) . '"><input type="hidden" name="a" value="' . esc_attr($a) . '"><input type="hidden" name="app" value="' . esc_attr($app) . '">' . $extra . '<button class="' . esc_attr($cls) . '">' . esc_html($txt) . '</button></form> ';
}
function uoapps_contenido($app, $csrf) {
    global $wpdb, $uoapps_csrf; $uoapps_csrf = $csrf; $p = $wpdb->prefix; $A = uoapps_apps(); ob_start();
    if (!empty($_GET['ok'])) { echo '<div class="ok">Listo.</div>'; }
    if ($app === '') {
        echo '<div class="g">';
        foreach ($A as $k => $x) {
            list($a7, $b7) = uoapps_semana($x[6]); $var = $b7 ? round(($a7 - $b7) * 100 / $b7) : ($a7 ? 100 : 0);
            $panel = in_array($k, array('regalo', 'tarjetas', 'lista'), true) ? '/app/' . $k : $x[4];
            echo '<div class="c"><h2>' . $x[1] . ' ' . esc_html($x[0]) . '</h2><div class="k">';
            foreach ($x[5] as $n => $v) { echo '<div><b>' . number_format((int) $v) . '</b><span>' . esc_html($n) . '</span></div>'; }
            echo '</div>' . uoapps_barras($x[6], $x[2]) . '<p class="s">30 días de ' . esc_html($x[7]) . ' · últimos 7 días: <b>' . $a7 . '</b> (' . ($var >= 0 ? '+' : '') . $var . ' % vs. semana anterior)</p><p><a class="bt" href="' . esc_url($panel) . '">Panel</a> <a class="bt o" target="_blank" rel="noopener" href="' . esc_url($x[3]) . '">Ver app</a></p></div>';
        }
        echo '<div class="c"><h2>🛒 Tienda</h2><p class="s">Pedidos, envíos, vendedores, dinero y devoluciones. Se entra con tu usuario de la tienda.</p><p><a class="bt" target="_blank" rel="noopener" href="https://tienda.ultraofertas.mx/panel-tienda/">Panel</a> <a class="bt o" target="_blank" rel="noopener" href="https://tienda.ultraofertas.mx/">Ver tienda</a></p></div>';
        echo '<div class="c"><h2>👶 Pasitos</h2><p class="s">Vive en su propio sistema; sus cifras se suman aquí más adelante.</p><p><a class="bt o" target="_blank" rel="noopener" href="https://pasitos.ultraofertas.mx/">Ver app</a></p></div></div>';
        echo '<div class="c" style="margin-top:14px"><h2>Bitácora</h2><table><tr><th>Fecha</th><th>Qué</th><th>Detalle</th></tr>';
        foreach (array_slice(array_reverse((array) get_option('uoapps_bit', array())), 0, 25) as $b) { echo '<tr><td>' . esc_html(wp_date('d M H:i', (int) $b['t'])) . '</td><td>' . esc_html($b['tipo']) . '</td><td>' . esc_html($b['d']) . '</td></tr>'; }
        echo '</table></div>';
    }
    if ($app === 'regalo') {
        echo '<div class="c"><h2>🎁 ¿Qué le regalo?</h2><p>Búsquedas por día</p>' . uoapps_barras(uoapps_serie_ev('uoqr_ev', array('quiz')), '#dc2626') . '<p>Clics a tiendas por día</p>' . uoapps_barras(uoapps_serie_ev('uoqr_ev', array('clic')), '#f59e0b');
        echo '<p>Estado: <b>' . (get_option('uoqr_off') ? 'APAGADA' : 'encendida') . '</b> ' . uoapps_f('interruptor', get_option('uoqr_off') ? 'Encender' : 'Apagar', 'regalo') . '</p><p class="s">No guarda datos personales: solo cuenta búsquedas y clics.</p></div>';
    }
    if ($app === 'tarjetas') {
        $rep = get_option('uoapps_rep', array()); $rep = $rep['tarjeta'] ?? array(); $oc = uoapps_ocultas();
        echo '<div class="c"><h2>💌 Tarjetas digitales</h2>' . uoapps_barras(uoapps_serie_sql($p . 'uotarjeta'), '#db2777') . '<p>Estado: <b>' . (get_option('uotj_off') ? 'APAGADA' : 'encendida') . '</b> ' . uoapps_f('interruptor', get_option('uotj_off') ? 'Encender' : 'Apagar', 'tarjetas') . '</p>';
        echo '<p class="s">Por privacidad no se muestra el mensaje. Si una tarjeta está reportada, ábrela con «Ver».</p><table><tr><th>Fecha</th><th>Ocasión</th><th>Vistas</th><th>Reportes</th><th>Estado</th><th>Acciones</th></tr>';
        foreach ((array) $wpdb->get_results("SELECT codigo, ocasion, vistas, creado FROM {$p}uotarjeta ORDER BY id DESC LIMIT 200", ARRAY_A) as $t) {
            $c = $t['codigo']; $nr = isset($rep[$c]) ? count($rep[$c]) : 0; $o = in_array($c, $oc, true); $h = '<input type="hidden" name="cod" value="' . esc_attr($c) . '">';
            echo '<tr><td>' . esc_html($t['creado']) . '</td><td>' . esc_html($t['ocasion']) . '</td><td>' . (int) $t['vistas'] . '</td><td>' . $nr . '</td><td>' . ($o ? 'Oculta' : 'Visible') . '</td><td><a class="bt o" target="_blank" rel="noopener" href="' . esc_url(home_url('/tarjetas/' . $c . '/')) . '">Ver</a> ' . uoapps_f($o ? 'tj_mostrar' : 'tj_ocultar', $o ? 'Mostrar' : 'Ocultar', 'tarjetas', $h) . uoapps_f('tj_borrar', 'Borrar', 'tarjetas', $h . '<input name="confirma" placeholder="BORRAR" style="width:90px">', 'bt r') . '</td></tr>';
        }
        echo '</table></div>';
    }
    if ($app === 'lista') {
        echo '<div class="c"><h2>🛒 Lista de compras</h2>' . uoapps_barras(uoapps_serie_sql($p . 'uolista'), '#0891b2') . '<p>Estado: <b>' . (get_option('uolista_off') ? 'APAGADA' : 'encendida') . '</b> ' . uoapps_f('interruptor', get_option('uolista_off') ? 'Encender' : 'Apagar', 'lista') . '</p><table><tr><th>Creada</th><th>Nombre</th><th>Cosas</th><th>Última actividad</th><th>Acciones</th></tr>';
        foreach ((array) $wpdb->get_results("SELECT l.id, l.nombre, l.creado, l.actualizado, (SELECT COUNT(*) FROM {$p}uolista_item i WHERE i.lista_id=l.id) n FROM {$p}uolista l ORDER BY l.id DESC LIMIT 200", ARRAY_A) as $l) {
            echo '<tr><td>' . esc_html($l['creado']) . '</td><td>' . esc_html($l['nombre']) . '</td><td>' . (int) $l['n'] . '</td><td>' . esc_html($l['actualizado']) . '</td><td>' . uoapps_f('lista_borrar', 'Borrar', 'lista', '<input type="hidden" name="id" value="' . (int) $l['id'] . '"><input name="confirma" placeholder="BORRAR" style="width:90px">', 'bt r') . '</td></tr>';
        }
        echo '</table></div>';
    }
    return ob_get_clean();
}
function uoapps_bit($tipo, $d) { $l = get_option('uoapps_bit', array()); if (!is_array($l)) { $l = array(); } $l[] = array('t' => time(), 'u' => get_current_user_id(), 'tipo' => $tipo, 'd' => mb_substr($d, 0, 200)); update_option('uoapps_bit', array_slice($l, -300), false); }
/* Limpieza: el código por correo/Telegram de la versión anterior ya no se usa. */
add_action('init', function () { if (get_option('uoapps_v') !== '2') { delete_metadata('user', 0, 'uoapps_2fa_c', '', true); delete_metadata('user', 0, 'uoapps_2fa', '', true); update_option('uoapps_v', '2', false); } });
