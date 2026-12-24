/**
 * UO-ARBOL-PRO v1 (24 dic 2026) · Plan Profesional de Mi Árbol con cobro y activación automáticos (pedido de Sergio: «que yo no tenga que intervenir»).
 * Página: ultraofertas.mx/plan-profesional/ (con la cuenta del sitio). Panel: Herramientas -> Plan Profesional (precio, días, encender, pagos).
 * Cobro con la misma app de PayPal del 415 (uopp_*), en MXN: la orden y el precio salen del servidor; se comprueban monto, moneda, referencia y quién cobra.
 * Al confirmarse el pago (navegador o aviso de PayPal con firma) da la meta uoarbol_pro=1 que ya usa el 713 y la fecha uoarbol_pro_hasta.
 * Es pago único por N días: NO se renueva solo. Avisa por correo 5 días antes y al vencer. Si PayPal devuelve o revierte el pago, quita esos días.
 * Apagado hasta que haya precio y uoapro_on=1: mientras, solo el administrador ve la página y el botón del 713 sigue como estaba. Escotilla: uoapro_on=0.
 */
if (!function_exists('uoapro_on')) {
function uoapro_precio() { return round((float) get_option('uoapro_precio', 0), 2); }
function uoapro_dias() { return max(1, min(400, (int) get_option('uoapro_dias', 30))); }
function uoapro_on() { return get_option('uoapro_on') === '1' && uoapro_precio() >= 10 && function_exists('uoarbol_pp_ok') && uoarbol_pp_ok(); }
function uoapro_url() { return home_url('/plan-profesional/'); }
function uoapro_t() { global $wpdb; return $wpdb->prefix . 'uoarbol_plan'; }
function uoapro_tabla() {
    if (get_option('uoapro_db') === '1') { return; }
    global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . uoapro_t() . " (
 id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 orden_id varchar(40) NOT NULL,
 usuario bigint(20) unsigned NOT NULL,
 monto decimal(8,2) NOT NULL DEFAULT 0,
 dias int(11) NOT NULL DEFAULT 30,
 estado varchar(16) NOT NULL DEFAULT 'creada',
 correo varchar(190) NOT NULL DEFAULT '',
 nota varchar(255) NOT NULL DEFAULT '',
 creado datetime NOT NULL,
 actualizado datetime NOT NULL,
 PRIMARY KEY  (id),
 UNIQUE KEY orden_id (orden_id),
 KEY usuario (usuario)
) " . $wpdb->get_charset_collate() . ';');
    update_option('uoapro_db', '1', false);
}
function uoapro_hasta($uid) { return (int) get_user_meta($uid, 'uoarbol_pro_hasta', true); }
function uoapro_fecha($ts) { return wp_date('j \d\e F \d\e Y', $ts); }
/* Suma (o quita) días al plan. Los que Sergio da a mano sin fecha (uoarbol_pro=1 sin uoarbol_pro_hasta) no vencen. */
function uoapro_mueve($uid, $dias) {
    $h = uoapro_hasta($uid); $h = ($dias > 0 ? max(time(), $h) : $h) + $dias * DAY_IN_SECONDS;
    if ($h > time()) { update_user_meta($uid, 'uoarbol_pro_hasta', $h); update_user_meta($uid, 'uoarbol_pro', '1'); delete_user_meta($uid, 'uoarbol_pro_av'); return $h; }
    delete_user_meta($uid, 'uoarbol_pro'); delete_user_meta($uid, 'uoarbol_pro_hasta'); return 0;
}
function uoapro_correo($uid, $asunto, $cuerpo, $otro = '') {
    $u = get_userdata($uid); $a = $u ? $u->user_email : ''; $para = array_unique(array_filter(array($a, $otro), 'is_email')); if (!$para) { return; }
    foreach ($para as $x) { wp_mail($x, $asunto, $cuerpo . "\n\nCualquier duda, responde este correo.\nUltraOfertas.mx · Mi Árbol\n", array('Reply-To: UltraOfertas <info@ultraofertas.mx>')); }
}
function uoapro_avisa($a, $b, $imp = false) { if (function_exists('uopp_avisa')) { uopp_avisa($a, $b, $imp); } }
function uoapro_procesa($oid, $o, $via) {
    global $wpdb; $t = uoapro_t(); $lk = 'uoapro_' . $oid;
    if ((int) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 12)', $lk)) !== 1) { return array('ok' => 0, 'msg' => 'en_curso'); }
    try {
        $f = $wpdb->get_row($wpdb->prepare("SELECT * FROM $t WHERE orden_id=%s", $oid), ARRAY_A); if (!$f) { return array('ok' => 0, 'msg' => 'desconocida'); }
        if ($f['estado'] === 'procesada') { return array('ok' => 1, 'msg' => 'ya'); }
        if (in_array($f['estado'], array('devuelta', 'revisar'), true)) { return array('ok' => 0, 'msg' => $f['estado']); }
        $pu = $o['purchase_units'][0] ?? array(); $cap = $pu['payments']['captures'][0] ?? array(); $cst = (string) ($cap['status'] ?? '');
        $cor = sanitize_email($o['payer']['email_address'] ?? ''); $upd = array('actualizado' => current_time('mysql'), 'correo' => $cor);
        if (($o['status'] ?? '') !== 'COMPLETED' || $cst !== 'COMPLETED') {
            $upd['estado'] = $cst === 'PENDING' ? 'pendiente' : 'no_pagada'; $upd['nota'] = substr('PayPal ' . ($o['status'] ?? '?') . '/' . $cst . ' via ' . $via, 0, 250); $wpdb->update($t, $upd, array('id' => $f['id']));
            if ($cst === 'PENDING' && $f['estado'] !== 'pendiente') { uoapro_avisa('Plan Profesional: pago retenido en PayPal', "La orden $oid quedó PENDIENTE en PayPal. El plan se activa solo cuando PayPal la libere.", true); }
            return array('ok' => 0, 'msg' => $cst === 'PENDING' ? 'pendiente' : 'no_completada');
        }
        $val = (float) ($cap['amount']['value'] ?? 0); $cur = (string) ($cap['amount']['currency_code'] ?? ''); $cid = (string) ($pu['custom_id'] ?? ''); $pye = strtolower((string) ($pu['payee']['email_address'] ?? ''));
        if (abs($val - (float) $f['monto']) >= 0.01 || $cur !== 'MXN' || $cid !== 'pl|' . $f['usuario'] || ($pye !== '' && function_exists('uopp_payee') && $pye !== uopp_payee())) {
            $upd['estado'] = 'revisar'; $upd['nota'] = substr("No cuadra: $val $cur, ref $cid, cobra $pye", 0, 250); $wpdb->update($t, $upd, array('id' => $f['id']));
            uoapro_avisa('Plan Profesional: pago que NO cuadra', "Orden $oid\n{$upd['nota']}\nNo se activó nada.", true); return array('ok' => 0, 'msg' => 'revisar');
        }
        $upd['estado'] = 'procesada'; $upd['nota'] = substr('Captura ' . ($cap['id'] ?? '') . ' via ' . $via, 0, 250);
        if ($wpdb->update($t, $upd, array('id' => $f['id'])) === false) { return array('ok' => 0, 'msg' => 'bd'); }
        $h = uoapro_mueve((int) $f['usuario'], (int) $f['dias']);
    } finally { $wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lk)); }
    uoapro_correo((int) $f['usuario'], '🌟 Tu Plan Profesional de Mi Árbol ya está activo', "Hola:\n\nRecibimos tu pago de $" . number_format((float) $f['monto'], 2) . " MXN y tu Plan Profesional ya está activo hasta el " . uoapro_fecha($h) . ".\n\nYa puedes guardar en tu cuenta todos los árboles que necesites:\n" . home_url('/mis-arboles/') . "\n\nSi un árbol no se había guardado por el límite, ábrelo y toca «Guardar en mi cuenta».\n\nEs un pago único: no se renueva ni se cobra solo. Te avisamos 5 días antes de que termine.\nReferencia de PayPal: $oid", $cor);
    uoapro_avisa('Venta: Plan Profesional de Mi Árbol por $' . $f['monto'] . ' MXN', "Usuario #{$f['usuario']} · pagó: $cor\nOrden PayPal: $oid\nYa quedó activado hasta el " . uoapro_fecha($h) . '. No tienes que hacer nada.');
    return array('ok' => 1, 'msg' => 'listo');
}
/* Avisos de PayPal (el 415 ya comprobó la firma y volvió a leer la orden) */
add_filter('uopp_orden_externa', function ($r, $oid, $orden, $via) {
    if ($r !== null) { return $r; } global $wpdb; uoapro_tabla();
    if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uoapro_t() . ' WHERE orden_id=%s', $oid))) { return null; }
    if (($orden['status'] ?? '') === 'APPROVED') { $c = uopp_api('POST', '/v2/checkout/orders/' . $oid . '/capture', new stdClass(), 'uoapro-k-' . $oid); $orden = $c['ok'] ? $c['json'] : uopp_lee_orden($oid); }
    return uoapro_procesa($oid, $orden, $via);
}, 9, 4);
/* Devoluciones: tras un aviso con firma válida se vuelven a leer en PayPal las órdenes de planes vigentes; también una vez al día */
add_filter('rest_request_after_callbacks', function ($resp, $h, $req) {
    if ($req->get_route() === '/uopp/v1/webhook' && $resp instanceof WP_REST_Response && $resp->get_status() === 200) { $e = json_decode($req->get_body(), true); if (in_array($e['event_type'] ?? '', array('PAYMENT.CAPTURE.REFUNDED', 'PAYMENT.CAPTURE.REVERSED'), true) && !wp_next_scheduled('uoapro_dev')) { wp_schedule_single_event(time() + 30, 'uoapro_dev'); } }
    return $resp;
}, 10, 3);
function uoapro_devuelve($f, $cst) {
    global $wpdb; if (!$wpdb->query($wpdb->prepare('UPDATE ' . uoapro_t() . " SET estado='devuelta', nota=%s, actualizado=%s WHERE id=%d AND estado='procesada'", 'PayPal: ' . $cst, current_time('mysql'), $f['id']))) { return; }
    $h = uoapro_mueve((int) $f['usuario'], -(int) $f['dias']);
    uoapro_correo((int) $f['usuario'], 'Tu pago del Plan Profesional fue devuelto', "Hola:\n\nPayPal nos confirmó la devolución de tu pago de $" . number_format((float) $f['monto'], 2) . ' MXN. ' . ($h ? 'Tu plan sigue activo hasta el ' . uoapro_fecha($h) . ' por tus otros pagos.' : 'Tu cuenta volvió a ser personal.') . "\n\nTus árboles siguen guardados y funcionando.", $f['correo']);
    uoapro_avisa('Plan Profesional devuelto', "Orden {$f['orden_id']} · usuario #{$f['usuario']}\nSe le quitaron {$f['dias']} días. Sus árboles siguen guardados.");
}
add_action('uoapro_dev', function () {
    if (!function_exists('uopp_lee_orden') || !function_exists('uopp_listo') || !uopp_listo()) { return; } global $wpdb; uoapro_tabla();
    foreach ($wpdb->get_results('SELECT * FROM ' . uoapro_t() . " WHERE estado='procesada' AND creado > NOW() - INTERVAL 200 DAY ORDER BY id DESC LIMIT 200", ARRAY_A) as $f) { $o = uopp_lee_orden($f['orden_id']); $s = (string) ($o['purchase_units'][0]['payments']['captures'][0]['status'] ?? ''); if (in_array($s, array('REFUNDED', 'REVERSED'), true)) { uoapro_devuelve($f, $s); } }
});
/* Diario: órdenes que quedaron a medias, avisos y vencimientos */
add_action('uoapro_diario', function () {
    global $wpdb; uoapro_tabla(); do_action('uoapro_dev');
    if (function_exists('uopp_listo') && uopp_listo()) { foreach ($wpdb->get_results('SELECT orden_id FROM ' . uoapro_t() . " WHERE estado IN ('creada','pendiente','no_pagada') AND creado > NOW() - INTERVAL 15 DAY LIMIT 100") as $f) { $o = uopp_lee_orden($f->orden_id); if (($o['status'] ?? '') === 'COMPLETED') { uoapro_procesa($f->orden_id, $o, 'revisión diaria'); } } }
    foreach ($wpdb->get_results("SELECT user_id, meta_value FROM {$wpdb->usermeta} WHERE meta_key='uoarbol_pro_hasta' LIMIT 5000") as $m) {
        $uid = (int) $m->user_id; $h = (int) $m->meta_value;
        if ($h <= time()) { uoapro_mueve($uid, 0); uoapro_correo($uid, 'Tu Plan Profesional de Mi Árbol terminó', "Hola:\n\nTu Plan Profesional terminó el " . uoapro_fecha($h) . ". Tus árboles siguen guardados y funcionando; solo vuelve el límite de árboles nuevos por mes.\n\nPara activarlo otra vez:\n" . uoapro_url()); }
        elseif ($h - time() < 5 * DAY_IN_SECONDS && !get_user_meta($uid, 'uoarbol_pro_av', true)) { update_user_meta($uid, 'uoarbol_pro_av', '1'); uoapro_correo($uid, 'Tu Plan Profesional termina el ' . uoapro_fecha($h), "Hola:\n\nTu Plan Profesional termina el " . uoapro_fecha($h) . ". No se cobra solo; si quieres seguir, actívalo otra vez aquí y los días se suman a los que te quedan:\n" . uoapro_url()); }
    }
});
add_action('init', function () { if (!wp_next_scheduled('uoapro_diario')) { wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'uoapro_diario'); } });
/* El plan vencido no espera al aviso diario; y el botón del 713 lleva a la página solo cuando está encendido */
add_action('template_redirect', function () { if (is_user_logged_in() && ($h = uoapro_hasta(get_current_user_id())) && $h <= time()) { delete_user_meta(get_current_user_id(), 'uoarbol_pro'); } }, 1);
add_filter('pre_option_uoarbol_pro_contacto', function ($v) { return uoapro_on() ? uoapro_url() : $v; });

add_action('wp_ajax_uoapro', function () {
    nocache_headers(); $no = function ($m, $c = 200) { wp_send_json(array('ok' => false, 'error' => $m), $c); };
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !check_ajax_referer('uoapro', 'n', false)) { $no('Recarga la página e intenta de nuevo.', 403); }
    if (!uoapro_on()) { $no('El plan todavía no está disponible.'); }
    global $wpdb; uoapro_tabla(); $uid = get_current_user_id(); $op = sanitize_key($_POST['op'] ?? ''); $a = current_time('mysql');
    if ($op === 'orden') {
        $k = 'uoapro_f_' . $uid; $n = (int) get_transient($k); if ($n >= 12) { $no('Demasiados intentos. Espera un rato.'); } set_transient($k, $n + 1, HOUR_IN_SECONDS);
        $m = number_format(uoapro_precio(), 2, '.', ''); $d = uoapro_dias();
        $r = uopp_api('POST', '/v2/checkout/orders', array('intent' => 'CAPTURE', 'purchase_units' => array(array('custom_id' => 'pl|' . $uid, 'description' => 'Mi Árbol · Plan Profesional · ' . $d . ' días', 'amount' => array('currency_code' => 'MXN', 'value' => $m))),
            'application_context' => array('brand_name' => 'UltraOfertas', 'shipping_preference' => 'NO_SHIPPING', 'user_action' => 'PAY_NOW')), 'uoapro-c-' . wp_generate_uuid4());
        if (empty($r['ok']) || empty($r['json']['id'])) { $no('PayPal no respondió. Intenta de nuevo.'); }
        if (!$wpdb->insert(uoapro_t(), array('orden_id' => $r['json']['id'], 'usuario' => $uid, 'monto' => $m, 'dias' => $d, 'creado' => $a, 'actualizado' => $a))) { $no('No se pudo iniciar el pago. Intenta de nuevo.'); }
        wp_send_json(array('ok' => true, 'id' => $r['json']['id']));
    }
    if ($op === 'capturar') {
        $oid = preg_replace('/[^A-Z0-9]/', '', strtoupper((string) ($_POST['orden'] ?? '')));
        if (!$wpdb->get_var($wpdb->prepare('SELECT id FROM ' . uoapro_t() . ' WHERE orden_id=%s AND usuario=%d', $oid, $uid))) { $no('Orden desconocida.'); }
        $c = uopp_api('POST', '/v2/checkout/orders/' . $oid . '/capture', new stdClass(), 'uoapro-k-' . $oid);
        $x = uoapro_procesa($oid, (!empty($c['ok']) && !empty($c['json'])) ? $c['json'] : uopp_lee_orden($oid), 'navegador');
        if ($x['ok']) { wp_send_json(array('ok' => true)); }
        $no(in_array($x['msg'], array('pendiente', 'no_completada', 'en_curso'), true) ? 'PayPal aún no confirma el pago. En cuanto lo haga, tu plan se activa solo y te llega un correo.' : 'No pudimos confirmar el pago. Escríbenos a info@ultraofertas.mx con tu comprobante.');
    }
    $no('op', 400);
});

add_action('template_redirect', function () {
    if (!preg_match('~^/plan-profesional/?$~', (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH))) { return; }
    $adm = current_user_can('manage_options'); if (!uoapro_on() && !$adm) { return; }
    global $wp_query; if ($wp_query) { $wp_query->is_404 = false; } status_header(200); nocache_headers(); header('X-Robots-Tag: noindex, nofollow'); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN');
    $p = uoapro_precio(); $d = uoapro_dias(); $on = uoapro_on(); $yo = uoapro_url(); $uid = get_current_user_id(); $h = $uid ? uoapro_hasta($uid) : 0; $tope = (int) get_option('uoarbol_tope_mes', 3); $f = 'esc_html';
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Plan Profesional · Mi Árbol de UltraOfertas</title><link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Nunito:wght@600;800&display=swap" rel="stylesheet"><style>body{margin:0;font-family:Nunito,system-ui,sans-serif;background:#f7f2e8;color:#1d2b24;font-size:17px;line-height:1.5}.w{max-width:560px;margin:0 auto;padding:24px 18px 60px}.top{display:flex;justify-content:space-between}.top a{color:#1f4d3a;font-weight:800;text-decoration:none}h1{font-family:Fraunces,Georgia,serif;font-size:34px;line-height:1.12;margin:22px 0 8px}.sub{color:#5b6a62;margin:0 0 20px}.c{background:#fffdf8;border:1.5px solid #eadfcd;border-radius:18px;padding:20px;margin:0 0 14px}.pr{font-family:Fraunces,Georgia,serif;font-size:44px;font-weight:900;line-height:1}.pr small{font:600 16px Nunito,sans-serif;color:#5b6a62}ul{margin:14px 0 18px;padding-left:22px}li{margin:6px 0}.b{display:block;text-align:center;padding:13px 16px;border-radius:999px;font-weight:800;text-decoration:none;margin:8px 0;border:1.5px solid #e0d3bb;background:#fff;color:#1d2b24}.b.f{background:#1877f2;color:#fff;border-color:#1877f2}.b.p{background:#1f4d3a;color:#fff;border-color:#1f4d3a}.n{font-size:14px;color:#5b6a62}.ok{background:#eef7f0;border:1px solid #bfe0c9;border-radius:12px;padding:12px 14px;margin:0 0 14px}.av{background:#fff3cd;border:1px solid #e9c46a;border-radius:12px;padding:12px 14px;margin:0 0 14px}#err{color:#b3261e;font-weight:800}</style></head><body><div class="w"><div class="top"><a href="' . esc_url(home_url('/mis-arboles/')) . '">← Mis árboles</a><a href="https://' . esc_attr(uoarbol_sub_host()) . '/">🎄 Mi Árbol</a></div>';
    if (!$on) { echo '<div class="av"><b>Vista previa.</b> Solo tú la ves. ' . ($p < 10 ? 'Falta el precio.' : 'Falta encenderlo.') . ' <a href="' . esc_url(admin_url('tools.php?page=uo-arbol-pro')) . '">Abrir ajustes</a></div>'; }
    if ($h > time()) { echo '<div class="ok" id="act">✔ Tu Plan Profesional está activo hasta el <b>' . $f(uoapro_fecha($h)) . '</b>. Si pagas otra vez, los días se suman.</div>'; }
    echo '<h1>Todos los árboles que necesiten tus eventos</h1><p class="sub">Para wedding planners y quienes organizan bodas, XV años, bautizos, cumpleaños y fiestas.</p><div class="c"><div class="pr">' . ($p >= 10 ? '$' . $f(number_format($p, floor($p) == $p ? 0 : 2)) : '$—') . ' <small>MXN por ' . $d . ' días</small></div><ul><li>Guarda en tu cuenta árboles nuevos <b>sin límite</b> (la cuenta personal guarda ' . $tope . ' por mes).</li><li>Todos tus eventos juntos en «Mis árboles».</li><li>Se activa al momento de pagar.</li><li>Pago único: <b>no se renueva ni se cobra solo</b>.</li></ul>';
    if (!$uid) { $lg = wp_login_url($yo);
        echo '<p><b>Entra a tu cuenta para activarlo</b></p><a class="b" href="' . esc_url(add_query_arg(array('loginSocial' => 'google', 'redirect' => rawurlencode($yo)), $lg)) . '">Continuar con Google</a><a class="b f" href="' . esc_url(add_query_arg(array('loginSocial' => 'facebook', 'redirect' => rawurlencode($yo)), $lg)) . '">Continuar con Facebook</a><a class="b" href="' . esc_url($lg) . '">Entrar con mi correo</a><a class="b" href="' . esc_url(add_query_arg('redirect_to', rawurlencode($yo), wp_registration_url())) . '">Crear mi cuenta</a>';
    } elseif ($on) { echo '<div id="pp"><p class="n">Cargando PayPal…</p></div><p id="err" role="alert"></p>'; }
    else { echo '<p class="n">Aquí aparecerán los botones de PayPal y tarjeta.</p>'; }
    echo '<p class="n">Pago seguro con PayPal o tarjeta. Lo cobra UltraOfertas.mx. Al pagar aceptas los <a href="' . esc_url(home_url('/terminos/')) . '">términos</a> y el <a href="' . esc_url(home_url('/privacidad/')) . '">aviso de privacidad</a>.</p></div><p class="n">Los recuerdos descargables de cada evento (libro, fotos con marco) se pagan aparte, dentro de cada árbol, solo si los quieres. Cuando el plan termina, tus árboles siguen guardados y funcionando.</p></div>';
    if ($uid && $on) { $j = wp_json_encode(array('a' => admin_url('admin-ajax.php'), 'n' => wp_create_nonce('uoapro'), 'c' => uoarbol_pp_cliente(), 'm' => home_url('/mis-arboles/')), JSON_HEX_TAG | JSON_HEX_AMP);
        echo '<script>(function(){var C=' . $j . ',E=document.getElementById("err"),P=document.getElementById("pp");function api(o,x){var f=new URLSearchParams(x||{});f.set("action","uoapro");f.set("op",o);f.set("n",C.n);return fetch(C.a,{method:"POST",body:f,credentials:"same-origin"}).then(function(r){return r.json()})}'
            . 'var s=document.createElement("script");s.src="https://www.paypal.com/sdk/js?client-id="+encodeURIComponent(C.c)+"&currency=MXN&intent=capture&components=buttons&locale=es_MX";s.onerror=function(){P.innerHTML="";E.textContent="No se pudo cargar PayPal. Revisa tu conexión y recarga la página."};s.onload=function(){P.innerHTML="";paypal.Buttons({style:{layout:"vertical",shape:"pill",label:"pay"},createOrder:function(){E.textContent="";return api("orden").then(function(x){if(!x.ok){E.textContent=x.error;throw new Error("orden")}return x.id})},onApprove:function(d){P.innerHTML="<p>Confirmando tu pago…</p>";return api("capturar",{orden:d.orderID}).then(function(x){if(x.ok){P.innerHTML=\'<div class="ok"><b>¡Listo! Tu Plan Profesional ya está activo.</b> Te mandamos un correo.</div><a class="b p" href="\'+C.m+\'">Ir a mis árboles</a>\'}else{P.innerHTML="";E.textContent=x.error}})},onError:function(){if(!E.textContent)E.textContent="PayPal no pudo completar el pago. Intenta de nuevo."}}).render("#pp")};document.head.appendChild(s)})()</script>'; }
    echo '</body></html>'; exit;
}, 5);

add_action('admin_menu', function () { add_management_page('Plan Profesional', 'Plan Profesional (Mi Árbol)', 'manage_options', 'uo-arbol-pro', 'uoapro_pantalla'); });
function uoapro_pantalla() {
    if (!current_user_can('manage_options')) { return; } global $wpdb; uoapro_tabla(); $msg = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('uoapro_adm')) {
        $p = round((float) str_replace(',', '', (string) ($_POST['p'] ?? '0')), 2); $on = !empty($_POST['on']);
        if ($p >= 10 && $p <= 20000) { update_option('uoapro_precio', $p, false); update_option('uoapro_dias', max(1, min(400, (int) ($_POST['d'] ?? 30))), false); update_option('uoapro_on', $on ? '1' : '0', false); $msg = $on ? 'Guardado y encendido: ya se puede pagar.' : 'Guardado. Está apagado.'; }
        else { $msg = 'Escribe un precio entre 10 y 20,000 pesos.'; }
    }
    $act = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE meta_key='uoarbol_pro' AND meta_value='1'"); $mes = (float) $wpdb->get_var('SELECT SUM(monto) FROM ' . uoapro_t() . " WHERE estado='procesada' AND creado > NOW() - INTERVAL 30 DAY");
    echo '<div class="wrap" style="max-width:760px"><h1>Plan Profesional de Mi Árbol</h1>' . ($msg ? '<div class="notice notice-info"><p>' . esc_html($msg) . '</p></div>' : '') . '<p>' . (uoapro_on() ? '✅ Encendido: se cobra y se activa solo.' : '⏸️ Apagado: nadie puede pagarlo todavía.') . ' Cuentas profesionales: <b>' . $act . '</b>. Cobrado en 30 días: <b>$' . number_format($mes, 2) . ' MXN</b>.</p><form method="post">' . wp_nonce_field('uoapro_adm', '_wpnonce', true, false)
        . '<p><label>Precio en pesos<br><input name="p" type="number" min="10" step="0.01" style="font-size:18px" value="' . (uoapro_precio() ? esc_attr(uoapro_precio()) : '') . '"></label></p><p><label>Días que dura<br><input name="d" type="number" min="1" max="400" style="font-size:18px" value="' . uoapro_dias() . '"></label></p><p><label><input type="checkbox" name="on" value="1"' . checked(get_option('uoapro_on'), '1', false) . '> Encendido</label></p><p><button class="button button-primary button-hero">Guardar</button> <a class="button button-hero" href="' . esc_url(uoapro_url()) . '" target="_blank">Ver la página</a></p></form><h2>Últimos pagos</h2><table class="widefat"><tr><th>Fecha</th><th>Usuario</th><th>Monto</th><th>Estado</th></tr>';
    foreach ($wpdb->get_results('SELECT * FROM ' . uoapro_t() . ' ORDER BY id DESC LIMIT 40') as $r) { $u = get_userdata($r->usuario); echo '<tr><td>' . esc_html($r->creado) . '</td><td>' . esc_html($u ? $u->display_name : '#' . $r->usuario) . '</td><td>$' . esc_html($r->monto) . '</td><td>' . esc_html($r->estado) . '</td></tr>'; }
    echo '</table></div>';
}
}
