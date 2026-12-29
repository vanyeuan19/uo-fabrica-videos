/**
 * UO-INVITA v1.0 (29 dic 2026) · Bono de cashback por invitar amigos, con candados contra cuentas repetidas.
 * Sergio, 29 dic 14:17: «como en puntos para canjear con su cashback, pero no mucho»; luego «la mitad» de 20 = 10 pesos, y «haz toda esa parte de seguridad para evitar que ellos mismos se autoinviten».
 * - Gana $10 quien invita, cuando la persona invitada junta $10 de cashback YA APROBADO en tiendas participantes. Así la comisión cobrada (unos $25) siempre cubre el cashback y el bono.
 * - NUNCA se abona solo: todo pasa por Herramientas > Invitaciones, con las señales de fraude a la vista. Las que chocan con un candado quedan bloqueadas y no se avisan.
 * - No cuentan Amazon ni Mercado Libre (sus reglas lo prohíben y además no dan cashback).
 * - Señales: solo huellas irreversibles de conexión y aparato. Apagar: uoin_off=1. Doc: areas/cashback/bono-por-invitar.md
 */
if (!function_exists('uoin_on')) {
function uoin_on() { return !get_option('uoin_off') && function_exists('mycred_add') && function_exists('uopt_de') && function_exists('uorec_get_option'); }
function uoin_cfg() { return array_merge(array('bono' => 10, 'minimo' => 10, 'mes' => 10, 'dias' => 365), (array) get_option('uoin_cfg', array())); }
function uoin_ppp() { return max(.01, (float) uorec_get_option('puntos_por_peso')); }
function uoin_h($v) { return substr(hash_hmac('sha256', (string) $v, wp_salt('auth')), 0, 20); }
function uoin_correo($c) { $c = strtolower(trim((string) $c)); list($a, $d) = array_pad(explode('@', $c, 2), 2, ''); $a = preg_replace('/\+.*$/', '', $a); if (in_array($d, array('gmail.com', 'googlemail.com'), true)) { $a = str_replace('.', '', $a); $d = 'gmail.com'; } return $a . '@' . $d; }
function uoin_desechable($c) { return (bool) preg_match('/@(.*\.)?(mailinator|guerrillamail|sharklasers|10minutemail|tempmail|temp-mail|yopmail|trashmail|getnada|maildrop|dispostable|throwawaymail|fakeinbox|moakt|emailondeck|mohmal|tempr|mailnesia|mintemail|spamgourmet|discard|burnermail|inboxkitten|1secmail|dropmail|minuteinbox|tmpmail)\.[a-z.]+$/i', (string) $c); }
function uoin_lista($u, $k) { $l = get_user_meta($u, $k, true); return is_array($l) ? $l : array(); }
function uoin_mete($u, $k, $v, $n = 12) { if ($v === '') { return; } $l = uoin_lista($u, $k); if (isset($l[$v]) && $l[$v] > time() - DAY_IN_SECONDS) { return; } $l[$v] = time(); arsort($l); update_user_meta($u, $k, array_slice($l, 0, $n, true)); }
/* aparato: un número al azar en una cookie propia; en la cuenta solo queda su huella */
function uoin_aparato() {
    $c = isset($_COOKIE['uoin_d']) ? (string) wp_unslash($_COOKIE['uoin_d']) : ''; if (preg_match('/^[a-f0-9]{32}$/', $c)) { return $c; } if (headers_sent()) { return ''; }
    $c = bin2hex(random_bytes(16)); setcookie('uoin_d', $c, array('expires' => time() + YEAR_IN_SECONDS, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax')); $_COOKIE['uoin_d'] = $c; return $c;
}
function uoin_red() { $i = (string) ($_SERVER['REMOTE_ADDR'] ?? ''); if (strpos($i, ':') !== false && function_exists('inet_pton') && ($b = @inet_pton($i))) { $i = bin2hex(substr($b, 0, 8)); } return $i === '' ? '' : uoin_h('r' . $i); }
function uoin_marca($u) { if (!$u || uopt_admin($u)) { return; } $d = uoin_aparato(); if ($d !== '') { uoin_mete($u, '_uoin_dev', uoin_h('d' . $d)); } uoin_mete($u, '_uoin_red', uoin_red()); }
add_action('init', function () { if (uoin_on() && !empty($_GET['inv']) && !is_user_logged_in() && !wp_doing_ajax()) { uoin_aparato(); } }, 11);
add_action('template_redirect', function () { if (uoin_on() && is_user_logged_in() && !wp_doing_ajax()) { uoin_marca(get_current_user_id()); } }, 19);
/* quién invitó: se anota una sola vez, al crear la cuenta, y ya no se puede cambiar */
add_action('user_register', function ($id) {
    if (!uoin_on()) { return; } if (!empty($_COOKIE['uopt_inv']) && ($q = uopt_de(sanitize_text_field(wp_unslash($_COOKIE['uopt_inv'])))) && $q !== (int) $id && !uopt_admin($q)) { add_user_meta($id, '_uoin_por', $q, true); } uoin_marca((int) $id);
}, 5);

/* ── candados: devuelve los motivos; vacío = limpia ── */
function uoin_motivos($q, $i) {
    global $wpdb; $m = array(); $a = get_userdata($q); $b = get_userdata($i); if (!$a || !$b) { return array('una de las cuentas ya no existe'); }
    if (uopt_admin($q) || uopt_admin($i)) { $m[] = 'es una cuenta del equipo'; }
    if (uoin_correo($a->user_email) === uoin_correo($b->user_email)) { $m[] = 'es el mismo correo con otra forma de escribirlo'; }
    if (uoin_desechable($b->user_email) || uoin_desechable($a->user_email)) { $m[] = 'usa un correo desechable'; }
    if (strtotime($a->user_registered) > strtotime($b->user_registered)) { $m[] = 'quien invita se registró después'; }
    if (array_intersect_key(uoin_lista($q, '_uoin_dev'), uoin_lista($i, '_uoin_dev'))) { $m[] = 'las dos cuentas se usaron en el mismo aparato'; }
    if (array_intersect_key(uoin_lista($q, '_uoin_red'), uoin_lista($i, '_uoin_red'))) { $m[] = 'las dos cuentas se usaron en la misma conexión a internet'; }
    foreach (array('uorg_tg' => 'el mismo Telegram', 'uorg_tel' => 'el mismo celular') as $k => $t) { $x = get_user_meta($q, $k, true); if ($x !== '' && $x !== array() && $x === get_user_meta($i, $k, true)) { $m[] = 'las dos cuentas tienen ligado ' . $t; } }
    if ((int) get_user_meta($q, '_uoin_por', true) === (int) $i) { $m[] = 'se invitaron entre sí'; }
    /* otra persona invitada por la misma cuenta desde el mismo aparato o conexión */
    $dv = uoin_lista($i, '_uoin_dev'); $rd = uoin_lista($i, '_uoin_red'); $co = uoin_correo($b->user_email);
    foreach ($wpdb->get_col($wpdb->prepare("SELECT user_id FROM {$wpdb->usermeta} WHERE meta_key='_uoin_por' AND meta_value=%s AND user_id<>%d LIMIT 300", (string) $q, $i)) as $o) { $w = get_userdata((int) $o); if (array_intersect_key($dv, uoin_lista((int) $o, '_uoin_dev'))) { $m[] = 'comparte aparato con otra cuenta invitada (' . (int) $o . ')'; break; } if (array_intersect_key($rd, uoin_lista((int) $o, '_uoin_red'))) { $m[] = 'comparte conexión con otra cuenta invitada (' . (int) $o . ')'; break; } if ($w && uoin_correo($w->user_email) === $co) { $m[] = 'repite correo con otra cuenta invitada (' . (int) $o . ')'; break; } }
    if (!get_user_meta($i, 'uorg_v', true) && !$wpdb->get_var($wpdb->prepare("SELECT ID FROM {$wpdb->prefix}social_users WHERE ID=%d LIMIT 1", $i))) { $m[] = 'la cuenta invitada no tiene correo confirmado'; }
    /* el mismo número de pedido en dos cuentas */
    $pe = array_filter(array_map(function ($c) { return (string) get_post_meta($c, '_uorec_pedido', true); }, uoin_compras($i))); foreach ($pe as $p) { if ((int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT post_id) FROM {$wpdb->postmeta} WHERE meta_key='_uorec_pedido' AND meta_value=%s", $p)) > 1) { $m[] = 'su número de pedido aparece en más de una compra'; break; } }
    return $m;
}
/* compras aprobadas que cuentan: hechas después de crear la cuenta, con cashback abonado, y nunca de Amazon o Mercado Libre */
function uoin_compras($i) {
    $u = get_userdata($i); if (!$u) { return array(); } $d = strtotime($u->user_registered . ' UTC'); $c = uoin_cfg(); $r = array();
    foreach (get_posts(array('post_type' => 'uorec_conv', 'post_status' => 'any', 'numberposts' => 200, 'fields' => 'ids', 'meta_query' => array(array('key' => '_uorec_user_id', 'value' => (string) $i), array('key' => '_uorec_acreditado', 'value' => '1'), array('key' => '_uorec_estado', 'value' => 'aprobada')))) as $p) { $t = (int) get_post_time('U', true, $p); if ($t < $d || $t > $d + $c['dias'] * DAY_IN_SECONDS || preg_match('/amazon|mercado\s*libre/i', (string) get_post_meta($p, '_uorec_tienda', true))) { continue; } $r[] = (int) $p; }
    return $r;
}
function uoin_junta($i) { $s = 0; foreach (uoin_compras($i) as $p) { $s += (float) get_post_meta($p, '_uorec_puntos', true); } return $s / uoin_ppp(); }
/* estado en la cuenta invitada: _uoin_e = revisar | bloqueada | pagada | rechazada | revertida */
function uoin_mira($i) {
    if (!uoin_on()) { return ''; } $q = (int) get_user_meta($i, '_uoin_por', true); $e = (string) get_user_meta($i, '_uoin_e', true); if (!$q || $e !== '') { return $e; } $c = uoin_cfg(); if (uoin_junta($i) + 1e-6 < $c['minimo']) { return ''; }
    $m = uoin_motivos($q, $i); $e = $m ? 'bloqueada' : 'revisar'; update_user_meta($i, '_uoin_e', $e); update_user_meta($i, '_uoin_ms', $m); update_user_meta($i, '_uoin_et', time());
    if ($e === 'revisar' && !get_transient('uoin_aviso')) { set_transient('uoin_aviso', 1, DAY_IN_SECONDS); wp_mail(uorec_get_option('email_admin') ?: get_option('admin_email'), 'Hay un bono de invitación por revisar', "Una persona invitada ya juntó su cashback y pasó los candados.\n\nRevísalo aquí: " . admin_url('tools.php?page=uo-invita')); }
    return $e;
}
function uoin_mes($q) { return function_exists('mycred') ? (int) $GLOBALS['wpdb']->get_var($GLOBALS['wpdb']->prepare('SELECT COUNT(*) FROM ' . $GLOBALS['wpdb']->prefix . "myCRED_log WHERE ref='invita_bono' AND user_id=%d AND time>=%d", $q, strtotime(wp_date('Y-m-01 00:00:00') . ' ' . wp_timezone_string()))) : 0; }
function uoin_paga($i) {
    if (!uoin_on() || !current_user_can('manage_options')) { return 'sin permiso'; } $q = (int) get_user_meta($i, '_uoin_por', true); $c = uoin_cfg(); $e = (string) get_user_meta($i, '_uoin_e', true); if (!$q || !in_array($e, array('revisar', 'bloqueada'), true)) { return 'no toca'; }
    if (uoin_junta($i) + 1e-6 < $c['minimo']) { return 'ya no junta el mínimo'; } if (uoin_mes($q) >= $c['mes']) { return 'esa cuenta llegó al tope del mes'; } $t = uorec_get_option('punto_type'); $m = mycred($t); if (!$m || $m->exclude_user($q) || $m->has_entry('invita_bono', $i, $q, '', $t)) { return 'ya estaba abonado o la cuenta está excluida'; }
    if (!add_user_meta($i, '_uoin_ok', time(), true)) { return 'ya abonado'; } $p = $c['bono'] * uoin_ppp(); $x = class_exists('UORec_Eventos') ? (float) UORec_Eventos::multiplicador_vigente('invita_bono', $t) : 1;
    if (!mycred_add('invita_bono', $q, $x > 0 ? round($p / $x, 2) : $p, 'Bono por invitar: tu invitación ya juntó cashback', $i, '', $t)) { delete_user_meta($i, '_uoin_ok'); return 'no se pudo abonar'; }
    update_user_meta($i, '_uoin_e', 'pagada'); update_user_meta($i, '_uoin_p', $p); return 'abonado';
}
/* si la compra se cae después, se revisa de nuevo y se resta */
add_action('updated_post_meta', function ($mid, $id, $k, $v) {
    if ($k !== '_uorec_estado' || get_post_type($id) !== 'uorec_conv' || !uoin_on()) { return; } $i = (int) get_post_meta($id, '_uorec_user_id', true); if (!$i || !get_user_meta($i, '_uoin_por', true)) { return; }
    if ($v === 'aprobada') { uoin_mira($i); return; } if ($v !== 'rechazada') { return; } $e = get_user_meta($i, '_uoin_e', true); $c = uoin_cfg(); if (uoin_junta($i) + 1e-6 >= $c['minimo']) { return; }
    if ($e === 'pagada') { $q = (int) get_user_meta($i, '_uoin_por', true); if (mycred_subtract('invita_bono_reverso', $q, (float) get_user_meta($i, '_uoin_p', true), 'Reverso del bono por invitar: la compra se canceló o se devolvió', $i, '', uorec_get_option('punto_type'))) { update_user_meta($i, '_uoin_e', 'revertida'); } } elseif (in_array($e, array('revisar', 'bloqueada'), true)) { delete_user_meta($i, '_uoin_e'); }
}, 30, 4);
add_filter('mycred_all_references', function ($r) { $r['invita_bono'] = 'Bono por invitar'; $r['invita_bono_reverso'] = 'Reverso del bono por invitar'; return $r; });

/* ── lo que ve la gente ── */
function uoin_texto() { $c = uoin_cfg(); return 'Gana $' . $c['bono'] . ' de cashback por cada persona que invites. Te lo damos cuando esa persona junte $' . $c['minimo'] . ' de cashback ya confirmado por las tiendas.'; }
function uoin_bloque($u) {
    global $wpdb; $c = uoin_cfg(); $n = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE meta_key='_uoin_por' AND meta_value=%s", (string) $u)); $g = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->usermeta} a JOIN {$wpdb->usermeta} b ON b.user_id=a.user_id AND b.meta_key='_uoin_e' AND b.meta_value='pagada' WHERE a.meta_key='_uoin_por' AND a.meta_value=%s", (string) $u));
    return '<div class="uoin"><p>' . esc_html(uoin_texto()) . '</p>' . ($n ? '<p><b>' . $n . '</b> ' . ($n === 1 ? 'persona se registró' : 'personas se registraron') . ' con tu enlace. Bonos recibidos: <b>' . $g . '</b>.</p>' : '') . '<details><summary>Reglas del bono</summary><ul><li>La persona invitada tiene que ser nueva y registrarse con tu enlace.</li><li>Cuenta el cashback de tiendas participantes. Amazon y Mercado Libre no participan.</li><li>Máximo ' . (int) $c['mes'] . ' bonos al mes.</li><li>Una cuenta por persona. No vale invitarte a ti, ni cuentas que comparten aparato, conexión, correo o celular.</li><li>Revisamos cada bono antes de darlo. Si la compra se cancela o se devuelve, el bono se resta.</li></ul></details></div>';
}

/* ── panel ── */
add_action('admin_menu', function () { add_management_page('Invitaciones', 'Invitaciones', 'manage_options', 'uo-invita', 'uoin_panel'); });
function uoin_panel() {
    global $wpdb; if (!current_user_can('manage_options')) { return; } $c = uoin_cfg(); echo '<div class="wrap" style="font-size:16px"><h1>Bono por invitar</h1>';
    if (!empty($_POST['uoin_i']) && check_admin_referer('uoin')) { $i = (int) $_POST['uoin_i']; $r = 'rechazada'; if (($_POST['uoin_a'] ?? '') === 'paga') { $r = uoin_paga($i); } elseif (in_array(get_user_meta($i, '_uoin_e', true), array('revisar', 'bloqueada'), true)) { update_user_meta($i, '_uoin_e', 'rechazada'); } echo '<div class="notice notice-info"><p>Resultado: ' . esc_html($r) . '.</p></div>'; }
    echo '<p>' . esc_html(uoin_texto()) . ' Máximo ' . (int) $c['mes'] . ' al mes por cuenta. Nada se abona sin tu visto bueno.</p>'; $L = $wpdb->get_results("SELECT a.user_id i, a.meta_value q, b.meta_value e FROM {$wpdb->usermeta} a LEFT JOIN {$wpdb->usermeta} b ON b.user_id=a.user_id AND b.meta_key='_uoin_e' WHERE a.meta_key='_uoin_por' ORDER BY FIELD(COALESCE(b.meta_value,''),'revisar','bloqueada','','pagada','revertida','rechazada'), a.user_id DESC LIMIT 200");
    if (!$L) { echo '<p>Todavía nadie se ha registrado con un enlace de invitación.</p></div>'; return; } $N = array('' => 'Aún no junta el mínimo', 'revisar' => 'Lista para revisar', 'bloqueada' => 'Bloqueada por los candados', 'pagada' => 'Bono abonado', 'rechazada' => 'Rechazada', 'revertida' => 'Bono restado');
    echo '<table class="widefat striped"><thead><tr><th>Invitó</th><th>Persona invitada</th><th>Cashback confirmado</th><th>Estado</th><th>Señales</th><th></th></tr></thead><tbody>';
    foreach ($L as $x) { $a = get_userdata((int) $x->q); $b = get_userdata((int) $x->i); if (!$a || !$b) { continue; } $e = (string) $x->e; $m = uoin_motivos((int) $x->q, (int) $x->i); echo '<tr><td>' . esc_html($a->display_name) . '</td><td>' . esc_html($b->display_name) . '<br><small>' . esc_html(mysql2date('j M Y', $b->user_registered)) . '</small></td><td>$' . esc_html(number_format(uoin_junta((int) $x->i), 2)) . '</td><td>' . esc_html($N[$e] ?? $e) . '</td><td>' . ($m ? esc_html(implode('; ', $m)) : 'Ninguna') . '</td><td>'; if (in_array($e, array('revisar', 'bloqueada'), true)) { echo '<form method="post">' . wp_nonce_field('uoin', '_wpnonce', true, false) . '<input type="hidden" name="uoin_i" value="' . (int) $x->i . '"><button class="button button-primary" name="uoin_a" value="paga">Dar $' . (int) $c['bono'] . '</button> <button class="button" name="uoin_a" value="no">Rechazar</button></form>'; } echo '</td></tr>'; } echo '</tbody></table></div>';
}
}
