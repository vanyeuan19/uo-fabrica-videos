/* UO-ANUNCIANTES · Vista de administrador y modo prueba en /anunciantes (24 dic 2026, pedido de Sergio)
   - Administradores y aprobadores ven en /anunciantes un resumen de TODOS los anunciantes: paquetes activos, saldo libre,
     ofertas por aprobar y última actividad, con accesos a la cola y a los ajustes.
   - «Ver como este anunciante» (modo prueba): el panel se muestra exactamente como lo ve ese cliente. Es de SOLO LECTURA:
     enviar ofertas, cancelar, comprar o elegir destacados queda bloqueado mientras dure el modo prueba. Una barra arriba
     dice a quién estás viendo y permite salir. El modo se guarda en tu usuario (meta uoan_ver_como) 12 horas.
   - En /anunciantes no se muestran los cuadros de publicidad del sitio.
   No cambia el núcleo (418) ni el panel (419): envuelve su shortcode. Apagar: desactivar este snippet. */
if (!defined('ABSPATH')) { return; }
function uoanx_es_admin($uid = 0) { $uid = $uid ? $uid : get_current_user_id(); return $uid && (user_can($uid, 'manage_options') || (function_exists('uoan_puede_aprobar') && uoan_puede_aprobar($uid))); }
function uoanx_ver_como() {
    static $v = null; if ($v !== null) { return $v; }
    $uid = get_current_user_id(); if (!$uid || !uoanx_es_admin($uid)) { return $v = 0; }
    remove_filter('get_user_metadata', 'uoanx_meta_filtro', 10);
    $d = get_user_meta($uid, 'uoan_ver_como', true);
    add_filter('get_user_metadata', 'uoanx_meta_filtro', 10, 4);
    if (!is_array($d) || empty($d['c']) || time() - (int) $d['t'] > 12 * HOUR_IN_SECONDS) { return $v = 0; }
    return $v = (int) $d['c'];
}
/* En modo prueba, el panel lee el cliente del administrador como si fuera el elegido. */
function uoanx_meta_filtro($val, $oid, $key, $single) {
    if ($key !== 'uopp_cliente_id' || (int) $oid !== get_current_user_id()) { return $val; }
    $c = uoanx_ver_como(); return $c ? ($single ? $c : array($c)) : $val;
}
add_filter('get_user_metadata', 'uoanx_meta_filtro', 10, 4);
/* Solo lectura: en modo prueba se bloquean las acciones que cambian algo. */
add_filter('rest_pre_dispatch', function ($res, $srv, $req) {
    $r = $req->get_route();
    if (uoanx_ver_como() && (strpos($r, '/uoan/v1/') === 0 || strpos($r, '/uopp/v1/') === 0) && $req->get_method() !== 'GET') {
        return new WP_Error('uoanx_prueba', 'Modo prueba: solo puedes ver el panel como el anunciante; enviar, cancelar o pagar está desactivado. · Test mode: read only.', array('status' => 403));
    }
    return $res;
}, 5, 3);
add_action('template_redirect', function () {
    if (!isset($_GET['uoan_ver']) || !is_user_logged_in() || !uoanx_es_admin()) { return; }
    if (!wp_verify_nonce(isset($_GET['_uoanx']) ? (string) $_GET['_uoanx'] : '', 'uoanx')) { return; }
    $c = (int) $_GET['uoan_ver']; $uid = get_current_user_id();
    if ($c > 0) { update_user_meta($uid, 'uoan_ver_como', array('c' => $c, 't' => time())); } else { delete_user_meta($uid, 'uoan_ver_como'); }
    wp_safe_redirect(remove_query_arg(array('uoan_ver', '_uoanx'))); exit;
}, 2);
function uoanx_url($c) { return wp_nonce_url(add_query_arg('uoan_ver', (int) $c, function_exists('uoan_panel_url') ? uoan_panel_url() : home_url('/anunciantes/')), 'uoanx', '_uoanx'); }
function uoanx_resumen() {
    global $wpdb;
    $h = '<div class="uoanx"><h2>Anunciantes · vista de administrador</h2><p class="uoanx-sub">Solo tú y los aprobadores ven esta página así. Los anunciantes ven su propio panel.</p>';
    $pend = (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uoan_tb() . " WHERE estado IN ('revision','pendiente')");
    $h .= '<div class="uoanx-acc"><a class="uoanx-b p" href="' . esc_url(admin_url('admin.php?page=uoan-cola')) . '">Cola de aprobación' . ($pend ? ' (' . $pend . ' por aprobar)' : '') . '</a><a class="uoanx-b" href="' . esc_url(admin_url('admin.php?page=uoan-ajustes')) . '">Ajustes e invitar clientes</a><a class="uoanx-b" href="' . esc_url(home_url('/collab/')) . '">Ver /collab</a></div>';
    $clis = class_exists('UOG_DB') ? (array) UOG_DB::get_clientes() : array();
    $filas = array();
    foreach ($clis as $cl) {
        $cid = (int) $cl->id; $paqs = uoan_paquetes($cid, false); if (!$paqs) { continue; }
        $act = 0; $libres = 0; $total = 0; $usadas = 0;
        foreach ($paqs as $pq) { $s = uoan_saldo_paquete($pq); $total += $s['total']; $usadas += $s['usadas']; if ($pq->estatus === 'activo') { $act++; $libres += $s['libres']; } }
        $pe = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . uoan_tb() . " WHERE cliente_id = %d AND estado IN ('revision','pendiente')", $cid));
        $ult = (string) $wpdb->get_var($wpdb->prepare('SELECT MAX(creado) FROM ' . uoan_tb() . ' WHERE cliente_id = %d', $cid));
        $cuenta = (int) $wpdb->get_var($wpdb->prepare("SELECT user_id FROM {$wpdb->usermeta} WHERE meta_key = 'uopp_cliente_id' AND meta_value = %d LIMIT 1", $cid));
        $filas[] = array($cl, $act, $libres, $usadas, $total, $pe, $ult, $cuenta);
    }
    usort($filas, function ($a, $b) { return ($b[5] <=> $a[5]) ?: ($b[1] <=> $a[1]); });
    if (!$filas) { $h .= '<p>Todavía no hay anunciantes con paquetes. Cuando alguien pague un paquete en /collab aparecerá aquí.</p>'; }
    else {
        $h .= '<div class="uoanx-tw"><table class="uoanx-t"><thead><tr><th>Anunciante</th><th>Paquetes activos</th><th>Publicaciones libres</th><th>Usadas / total</th><th>Por aprobar</th><th>Último envío</th><th>Cuenta en el panel</th><th></th></tr></thead><tbody>';
        foreach ($filas as $f) {
            list($cl, $act, $lib, $us, $tot, $pe, $ult, $cu) = $f;
            $h .= '<tr><td><b>' . esc_html($cl->nombre_fb) . '</b></td><td>' . $act . '</td><td>' . $lib . '</td><td>' . $us . ' / ' . $tot . '</td><td>' . ($pe ? '<span class="uoanx-pe">' . $pe . '</span>' : '0') . '</td><td>' . ($ult ? esc_html(mysql2date('d M Y', $ult)) : '—') . '</td><td>' . ($cu ? 'Sí' : 'Sin invitar') . '</td><td><a class="uoanx-b s" href="' . esc_url(uoanx_url($cl->id)) . '">Ver como este anunciante</a></td></tr>';
        }
        $h .= '</tbody></table></div>';
    }
    return $h . '<p class="uoanx-sub">«Ver como este anunciante» abre su panel en modo prueba: ves lo mismo que él, pero no puedes enviar, cancelar ni pagar nada en su nombre.</p></div>';
}
function uoanx_css() {
    return '<style>.uo-ad-wrap,ins.adsbygoogle,.uo-pub-label,.uo-publicidad{display:none!important}'
        . '.uoanx h2{margin:0 0 4px}.uoanx-sub{color:#5a6577;font-size:14px}.uoanx-acc{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0 18px}'
        . '.uoanx-b{display:inline-block;padding:9px 14px;border-radius:10px;border:1px solid #d9dee6;background:#fff;color:#13233b!important;text-decoration:none!important;font-weight:600;font-size:14px}.uoanx-b.p{background:#0f5132;border-color:#0f5132;color:#fff!important}.uoanx-b.s{padding:6px 10px;font-size:13px;white-space:nowrap}'
        . '.uoanx-tw{overflow-x:auto}.uoanx-t{width:100%;border-collapse:collapse;font-size:14px}.uoanx-t th,.uoanx-t td{padding:9px 8px;border-bottom:1px solid #eceff3;text-align:left;vertical-align:middle}.uoanx-t th{font-size:12px;color:#5a6577;font-weight:600}'
        . '.uoanx-pe{background:#ffe7a3;color:#6b4b00;border-radius:999px;padding:2px 9px;font-weight:700}'
        . '.uoanx-barra{background:#13233b;color:#fff;padding:11px 14px;border-radius:12px;margin:0 0 14px;display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;font-size:14px}.uoanx-barra b{color:#ffd23f}.uoanx-barra a{color:#13233b!important;background:#ffd23f;padding:6px 12px;border-radius:8px;text-decoration:none!important;font-weight:700}</style>';
}
add_action('init', function () {
    if (!shortcode_exists('uo_anunciante') || !function_exists('uoanp_shortcode')) { return; }
    remove_shortcode('uo_anunciante');
    add_shortcode('uo_anunciante', function () {
        if (!function_exists('uoan_cliente_de')) { return uoanp_shortcode(); }
        if (!is_user_logged_in() || !uoanx_es_admin()) { return uoanx_css() . uoanp_shortcode(); }
        $c = uoanx_ver_como();
        if ($c) {
            $nom = '#' . $c; if (class_exists('UOG_DB')) { $cl = UOG_DB::get_cliente($c); if ($cl) { $nom = $cl->nombre_fb; } }
            return uoanx_css() . '<div class="uoanx-barra"><span>Modo prueba: estás viendo el panel como <b>' . esc_html($nom) . '</b>. Solo lectura.</span><a href="' . esc_url(uoanx_url(0)) . '">Salir del modo prueba</a></div>' . uoanp_shortcode();
        }
        return uoanx_css() . '<div class="uoan-caja">' . uoanx_resumen() . '</div>';
    });
}, 20);
