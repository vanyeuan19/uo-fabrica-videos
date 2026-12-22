/* UO-APPS-PANEL · Centro de mando de las apps + paneles de Tarjetas, Lista y ¿Qué le regalo? (21 dic 2026, Claude)
   Sergio (voz, 21 dic): un panel por app (estadísticas, bloquear, borrar, configurar) y un panel general con las cifras
   de todas las apps, SOLO para él, con su cuenta y un segundo paso de seguridad.
   - Acceso: administrador + usuario dueño (opción uoapps_dueno, por omisión 1 = Sergio) + código de un solo uso que le
     llega por sus avisos privados (uopp_aviso: Telegram/WhatsApp). Vale 12 h y solo en esa sesión del navegador.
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

/* ---------- Acceso exclusivo con segundo paso ---------- */
function uoapps_dueno() { return current_user_can('manage_options') && get_current_user_id() === (int) get_option('uoapps_dueno', 1); }
function uoapps_sesion() { return substr(hash('sha256', (string) wp_get_session_token()), 0, 24); }
function uoapps_verificado() { $v = get_user_meta(get_current_user_id(), 'uoapps_2fa', true); return is_array($v) && ($v['s'] ?? '') === uoapps_sesion() && (int) ($v['h'] ?? 0) > time(); }
add_action('admin_post_uoapps_2fa', function () {
    if (!uoapps_dueno() || !check_admin_referer('uoapps_2fa')) { wp_die('Sin permiso', 403); }
    $u = get_current_user_id(); $paso = sanitize_key($_POST['paso'] ?? '');
    if ($paso === 'enviar') {
        $k = 'uoapps_2fa_n_' . $u; if ((int) get_transient($k) >= 5) { wp_die('Demasiados códigos. Espera 15 minutos.'); } set_transient($k, (int) get_transient($k) + 1, 15 * MINUTE_IN_SECONDS);
        $c = (string) wp_rand(100000, 999999); update_user_meta($u, 'uoapps_2fa_c', array('h' => wp_hash_password($c), 'x' => time() + 600, 'i' => 0));
        $msg = 'Tu código para entrar al Centro de mando es ' . $c . '. Vence en 10 minutos. Si no fuiste tú, cambia tu contraseña.';
        $chat = (string) get_user_meta($u, 'uoan_tg_chat', true); /* solo a su Telegram privado: no a los avisos del navegador */
        if ($chat !== '' && function_exists('uoan_tg_enviar')) { uoan_tg_enviar($chat, '🔐 ' . esc_html($msg)); }
        elseif (function_exists('uoavw_wa_enviar')) { uoavw_wa_enviar('🔐 UltraOfertas: ' . $msg, 0); } /* su WhatsApp privado (455), sin pasar por los avisos del navegador */
        else { $yo = wp_get_current_user(); wp_mail($yo->user_email, 'Código del Centro de mando · UltraOfertas', $msg); } /* a su correo: quien robe la sesión del navegador no lo ve */
    }
    if ($paso === 'validar') {
        $d = get_user_meta($u, 'uoapps_2fa_c', true); $c = preg_replace('~\D~', '', (string) ($_POST['c'] ?? ''));
        if (is_array($d) && (int) $d['x'] > time() && (int) $d['i'] < 5 && wp_check_password($c, $d['h'])) { update_user_meta($u, 'uoapps_2fa', array('s' => uoapps_sesion(), 'h' => time() + 12 * HOUR_IN_SECONDS)); delete_user_meta($u, 'uoapps_2fa_c'); uoapps_bit('entrada', 'Entrada al Centro de mando'); }
        elseif (is_array($d)) { $d['i'] = (int) $d['i'] + 1; update_user_meta($u, 'uoapps_2fa_c', $d); wp_safe_redirect(admin_url('admin.php?page=uo-mando&e=1')); exit; }
    }
    wp_safe_redirect(admin_url('admin.php?page=uo-mando' . ($paso === 'enviar' ? '&enviado=1' : ''))); exit;
});
function uoapps_bit($tipo, $d) { $l = get_option('uoapps_bit', array()); if (!is_array($l)) { $l = array(); } $l[] = array('t' => time(), 'u' => get_current_user_id(), 'tipo' => $tipo, 'd' => mb_substr($d, 0, 200)); update_option('uoapps_bit', array_slice($l, -300), false); }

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

/* ---------- Pantallas ---------- */
add_action('admin_menu', function () { if (uoapps_dueno()) { add_menu_page('Centro de mando', 'Centro de mando', 'manage_options', 'uo-mando', 'uoapps_pagina', 'dashicons-chart-area', 2); } });
add_action('admin_post_uoapps_acc', function () {
    if (!uoapps_dueno() || !uoapps_verificado() || !check_admin_referer('uoapps_acc')) { wp_die('Sin permiso', 403); }
    global $wpdb; $a = sanitize_key($_POST['a'] ?? ''); $cod = preg_replace('~[^a-z0-9]~', '', strtolower((string) ($_POST['cod'] ?? ''))); $id = (int) ($_POST['id'] ?? 0); $app = sanitize_key($_POST['app'] ?? '');
    if ($a === 'tj_ocultar') { $o = uoapps_ocultas(); if (!in_array($cod, $o, true)) { $o[] = $cod; } update_option('uotj_ocultas', $o, false); uoapps_bit($a, $cod); }
    if ($a === 'tj_mostrar') { update_option('uotj_ocultas', array_values(array_diff(uoapps_ocultas(), array($cod))), false); $r = get_option('uoapps_rep', array()); unset($r['tarjeta'][$cod]); update_option('uoapps_rep', $r, false); uoapps_bit($a, $cod); }
    if ($a === 'tj_borrar' && ($_POST['confirma'] ?? '') === 'BORRAR') { $wpdb->delete($wpdb->prefix . 'uotarjeta', array('codigo' => $cod)); uoapps_bit($a, $cod); }
    if ($a === 'lista_borrar' && ($_POST['confirma'] ?? '') === 'BORRAR') { $wpdb->delete($wpdb->prefix . 'uolista_item', array('lista_id' => $id)); $wpdb->delete($wpdb->prefix . 'uolista', array('id' => $id)); uoapps_bit($a, 'lista ' . $id); }
    if ($a === 'interruptor') { $op = array('regalo' => 'uoqr_off', 'tarjetas' => 'uotj_off', 'lista' => 'uolista_off')[$app] ?? ''; if ($op !== '') { update_option($op, get_option($op) ? 0 : 1, false); uoapps_bit($a, $op . '=' . (int) get_option($op)); } }
    wp_safe_redirect(admin_url('admin.php?page=uo-mando&app=' . $app . '&ok=1')); exit;
});
function uoapps_f($a, $txt, $app, $extra = '', $cls = 'button') {
    return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="display:inline">' . wp_nonce_field('uoapps_acc', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uoapps_acc"><input type="hidden" name="a" value="' . esc_attr($a) . '"><input type="hidden" name="app" value="' . esc_attr($app) . '">' . $extra . '<button class="' . esc_attr($cls) . '">' . esc_html($txt) . '</button></form> ';
}
function uoapps_pagina() {
    if (!uoapps_dueno()) { wp_die('Este panel es solo para el dueño.', 403); }
    echo '<div class="wrap"><style>.uoa{color:#1d2327}.uoa-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:14px;margin-top:14px}.uoa-c{background:#fff;color:#1d2327;border:1px solid #e2e4e7;border-radius:14px;padding:16px}.uoa-c h2{margin:0 0 8px;font-size:18px;color:#1d2327}.uoa-k{display:flex;flex-wrap:wrap;gap:12px;margin:8px 0}.uoa-k div{min-width:90px}.uoa-k b{display:block;font-size:22px;color:#1d2327}.uoa-k span{font-size:12px;color:#50575e}.uoa-s{font-size:12px;color:#50575e}.uoa table td,.uoa table th{color:#1d2327}</style><div class="uoa">';
    if (!uoapps_verificado()) {
        echo '<h1>🔒 Centro de mando</h1><div class="uoa-c" style="max-width:460px"><p>Para entrar, te mando un código de un solo uso a tu Telegram privado o, si no está conectado, al correo de tu cuenta.</p>';
        if (!empty($_GET['e'])) { echo '<p style="color:#b91c1c"><b>Código incorrecto o vencido.</b></p>'; }
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' . wp_nonce_field('uoapps_2fa', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uoapps_2fa"><input type="hidden" name="paso" value="enviar"><button class="button button-primary">Enviarme el código</button></form>';
        if (!empty($_GET['enviado']) || !empty($_GET['e'])) { echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin-top:12px">' . wp_nonce_field('uoapps_2fa', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uoapps_2fa"><input type="hidden" name="paso" value="validar"><input name="c" inputmode="numeric" autocomplete="one-time-code" placeholder="Código de 6 números" style="width:180px"> <button class="button button-primary">Entrar</button></form>'; }
        echo '</div></div></div>'; return;
    }
    global $wpdb; $p = $wpdb->prefix; $app = sanitize_key($_GET['app'] ?? '');
    $A = uoapps_apps();
    echo '<h1>🧭 Centro de mando <span class="uoa-s">· todas tus apps de un vistazo</span></h1>';
    if (!empty($_GET['ok'])) { echo '<div class="notice notice-success"><p>Listo.</p></div>'; }
    echo '<p>' . ($app ? '<a href="' . esc_url(admin_url('admin.php?page=uo-mando')) . '">← Volver al resumen</a>' : '') . '</p>';
    if ($app === '') {
        $tot = 0; foreach ($A as $x) { $tot += array_sum($x[6]); }
        echo '<div class="uoa-g">';
        foreach ($A as $k => $x) {
            list($a7, $b7) = uoapps_semana($x[6]); $var = $b7 ? round(($a7 - $b7) * 100 / $b7) : ($a7 ? 100 : 0);
            echo '<div class="uoa-c"><h2>' . $x[1] . ' ' . esc_html($x[0]) . '</h2><div class="uoa-k">';
            foreach ($x[5] as $n => $v) { echo '<div><b>' . number_format((int) $v) . '</b><span>' . esc_html($n) . '</span></div>'; }
            echo '</div>' . uoapps_barras($x[6], $x[2]) . '<p class="uoa-s">30 días de ' . esc_html($x[7]) . ' · últimos 7 días: <b>' . $a7 . '</b> (' . ($var >= 0 ? '+' : '') . $var . ' % vs. semana anterior)</p><p><a class="button" href="' . esc_url($x[4]) . '">Abrir panel</a> <a class="button" target="_blank" href="' . esc_url($x[3]) . '">Ver app</a></p></div>';
        }
        echo '<div class="uoa-c"><h2>👶 Pasitos</h2><p class="uoa-s">Vive en su propio sistema (Django). Sus cifras se suman aquí más adelante.</p><p><a class="button" target="_blank" href="https://pasitos.ultraofertas.mx/">Ver app</a></p></div></div>';
        echo '<h2 style="margin-top:24px">Bitácora del centro de mando</h2><table class="widefat striped"><tr><th>Fecha</th><th>Qué</th><th>Detalle</th></tr>';
        foreach (array_slice(array_reverse((array) get_option('uoapps_bit', array())), 0, 20) as $b) { echo '<tr><td>' . esc_html(wp_date('d M H:i', (int) $b['t'])) . '</td><td>' . esc_html($b['tipo']) . '</td><td>' . esc_html($b['d']) . '</td></tr>'; }
        echo '</table>';
    }
    if ($app === 'regalo') {
        echo '<div class="uoa-c"><h2>🎁 ¿Qué le regalo?</h2><p>Búsquedas por día</p>' . uoapps_barras(uoapps_serie_ev('uoqr_ev', array('quiz')), '#dc2626') . '<p>Clics a tiendas por día</p>' . uoapps_barras(uoapps_serie_ev('uoqr_ev', array('clic')), '#f59e0b');
        echo '<p>Estado: <b>' . (get_option('uoqr_off') ? 'APAGADA' : 'encendida') . '</b> ' . uoapps_f('interruptor', get_option('uoqr_off') ? 'Encender' : 'Apagar', 'regalo') . '</p><p class="uoa-s">No guarda datos personales: solo cuenta búsquedas y clics.</p></div>';
    }
    if ($app === 'tarjetas') {
        $rep = get_option('uoapps_rep', array()); $rep = $rep['tarjeta'] ?? array(); $oc = uoapps_ocultas();
        echo '<div class="uoa-c"><h2>💌 Tarjetas digitales</h2>' . uoapps_barras(uoapps_serie_sql($p . 'uotarjeta'), '#db2777') . '<p>Estado: <b>' . (get_option('uotj_off') ? 'APAGADA' : 'encendida') . '</b> ' . uoapps_f('interruptor', get_option('uotj_off') ? 'Encender' : 'Apagar', 'tarjetas') . '</p>';
        echo '<p class="uoa-s">Por privacidad no se muestra el mensaje. Si una tarjeta está reportada, ábrela con «Ver» para revisarla.</p><table class="widefat striped"><tr><th>Fecha</th><th>Ocasión</th><th>Vistas</th><th>Reportes</th><th>Estado</th><th>Acciones</th></tr>';
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $p . 'uotarjeta'))) {
            foreach ($wpdb->get_results("SELECT codigo, ocasion, vistas, creado FROM {$p}uotarjeta ORDER BY id DESC LIMIT 200", ARRAY_A) as $t) {
                $c = $t['codigo']; $nr = isset($rep[$c]) ? count($rep[$c]) : 0; $o = in_array($c, $oc, true); $h = '<input type="hidden" name="cod" value="' . esc_attr($c) . '">';
                echo '<tr><td>' . esc_html($t['creado']) . '</td><td>' . esc_html($t['ocasion']) . '</td><td>' . (int) $t['vistas'] . '</td><td>' . $nr . '</td><td>' . ($o ? 'Oculta' : 'Visible') . '</td><td><a class="button" target="_blank" href="' . esc_url(home_url('/tarjetas/' . $c . '/')) . '">Ver</a> ' . uoapps_f($o ? 'tj_mostrar' : 'tj_ocultar', $o ? 'Mostrar' : 'Ocultar', 'tarjetas', $h) . uoapps_f('tj_borrar', 'Borrar', 'tarjetas', $h . '<input name="confirma" placeholder="BORRAR" style="width:80px">', 'button button-link-delete') . '</td></tr>';
            }
        }
        echo '</table></div>';
    }
    if ($app === 'lista') {
        echo '<div class="uoa-c"><h2>🛒 Lista de compras</h2>' . uoapps_barras(uoapps_serie_sql($p . 'uolista'), '#0891b2') . '<p>Estado: <b>' . (get_option('uolista_off') ? 'APAGADA' : 'encendida') . '</b> ' . uoapps_f('interruptor', get_option('uolista_off') ? 'Encender' : 'Apagar', 'lista') . '</p><table class="widefat striped"><tr><th>Creada</th><th>Nombre</th><th>Cosas</th><th>Última actividad</th><th>Acciones</th></tr>';
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $p . 'uolista'))) {
            foreach ($wpdb->get_results("SELECT l.id, l.nombre, l.creado, l.actualizado, (SELECT COUNT(*) FROM {$p}uolista_item i WHERE i.lista_id=l.id) n FROM {$p}uolista l ORDER BY l.id DESC LIMIT 200", ARRAY_A) as $l) {
                echo '<tr><td>' . esc_html($l['creado']) . '</td><td>' . esc_html($l['nombre']) . '</td><td>' . (int) $l['n'] . '</td><td>' . esc_html($l['actualizado']) . '</td><td>' . uoapps_f('lista_borrar', 'Borrar', 'lista', '<input type="hidden" name="id" value="' . (int) $l['id'] . '"><input name="confirma" placeholder="BORRAR" style="width:80px">', 'button button-link-delete') . '</td></tr>';
            }
        }
        echo '</table></div>';
    }
    echo '</div></div>';
}
