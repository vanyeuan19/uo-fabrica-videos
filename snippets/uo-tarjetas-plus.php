/**
 * UO-TARJETAS-PLUS v1.0 (27 dic 2026) · mejora las Tarjetas de Regalo (snippet 23) sin cambiar su sorteo
 * Puntaje de los últimos 30 días, avisos a Sergio, «tu participación» en la página, historial y aviso a quien lo pida.
 * Necesita los dos ganchos del 23: uogc_puntaje y uogc_ganada. Apagar: uogcp_off=1 (vuelve el cálculo de siempre).
 */
if (!function_exists('uogcp_on')) {
function uogcp_on() { return !get_option('uogcp_off'); }
function uogcp_t() { global $wpdb; return $wpdb->prefix . 'uo_giftcards'; }
function uogcp_lib($u) { $l = get_user_meta((int) $u, 'uogcp_dias', true); return is_array($l) ? $l : array(); }

/* ── libreta de 30 días: páginas por día. El 23 ya frena recargas; aquí solo se escucha su contador ── */
function uogcp_apunta($mid, $uid, $key, $val) {
    if ($key !== 'uo_gc_pageviews' || !uogcp_on()) { return; }
    $l = uogcp_lib($uid); $h = current_time('Y-m-d'); $n = array(); $lim = wp_date('Y-m-d', time() - 30 * DAY_IN_SECONDS);
    foreach ($l as $d => $c) { if (is_string($d) && $d > $lim) { $n[$d] = (int) $c; } }
    if (($n[$h] ?? 0) >= 10) { return; }
    $n[$h] = ($n[$h] ?? 0) + 1; update_user_meta($uid, 'uogcp_dias', $n);
}
add_action('updated_user_meta', 'uogcp_apunta', 10, 4);
add_action('added_user_meta', 'uogcp_apunta', 10, 4);

/* ── puntaje: solo participación en el sitio. No suma comprar ni abrir enlaces de tiendas ── */
function uogcp_partes($u) {
    global $wpdb; $u = (int) $u; $d0 = time() - 30 * DAY_IN_SECONDS; $lim = wp_date('Y-m-d', $d0); $dias = array(); $pag = 0;
    foreach (uogcp_lib($u) as $d => $c) { if (is_string($d) && $d > $lim) { $dias[$d] = 1; $pag += min(10, (int) $c); } }
    $lg = $wpdb->prefix . 'myCRED_log'; $er = $wpdb->suppress_errors(true);
    foreach ((array) $wpdb->get_col($wpdb->prepare("SELECT time FROM $lg WHERE user_id=%d AND ref='site_visit' AND time>=%d", $u, $d0)) as $t) { $dias[wp_date('Y-m-d', (int) $t)] = 1; }
    $com = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->comments} WHERE user_id=%d AND comment_approved='1' AND comment_date_gmt>=%s", $u, gmdate('Y-m-d H:i:s', $d0)));
    $of = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_author=%d AND post_type='post' AND post_status='publish' AND post_date_gmt>=%s", $u, gmdate('Y-m-d H:i:s', $d0)));
    $wpdb->suppress_errors($er);
    return array('dias' => count($dias), 'pag' => $pag, 'com' => min(10, $com), 'of' => min(5, $of));
}
function uogcp_suma($p) { return $p['dias'] * 3 + (int) floor($p['pag'] / 5) + $p['com'] * 4 + $p['of'] * 8; }
add_filter('uogc_puntaje', function ($v, $u) { return uogcp_on() ? uogcp_suma(uogcp_partes($u)) : $v; }, 10, 2);

/* ── avisos ── */
function uogcp_avisa($a, $b) { if (function_exists('uopp_avisa')) { uopp_avisa($a, $b, true); } }
function uogcp_limpia() { delete_transient('uotp_est'); delete_transient('uogcp_hist'); $p = (int) get_option('uo_gc_landing_page_id'); if ($p) { clean_post_cache($p); if (function_exists('wpsc_delete_post_cache')) { wpsc_delete_post_cache($p); } } }
add_action('uogc_ganada', function ($c, $u) {
    if (!uogcp_on() || !$c) { return; } uogcp_limpia(); if ((int) $c->test_mode) { return; }
    $w = get_userdata($u); if (!$w) { return; } $m = '$' . number_format((float) $c->amount);
    uogcp_avisa('Se entregó una tarjeta de ' . $m, 'La ganó ' . $w->user_login . ' el ' . wp_date('j/m H:i') . '. Quedó guardada en su página de tarjetas.');
    /* nunca el código por correo: solo el enlace, que pide entrar con su cuenta */
    wp_mail($w->user_email, 'Ganaste una tarjeta de regalo de ' . $m . ' en UltraOfertas', "Hola, " . $w->display_name . ":\n\nTe tocó una tarjeta de regalo de " . $m . " MXN. Si cerraste la ventana, no la perdiste: entra con tu cuenta y ahí está tu código.\n\n" . home_url('/tarjetas-de-regalo-ultraofertas/#uogcp') . "\n\nNo te pedimos datos bancarios, contraseñas ni pagos para entregarla.\n\nUltraOfertas México");
}, 10, 2);
/* cada 5 min, con el mismo reloj del 23: limpia la página si algo cambió, avisa si una lleva mucho sin dueño y a quien pidió enterarse */
add_action('uo_gc_cron_activate', function () {
    if (!uogcp_on()) { return; } global $wpdb; $t = uogcp_t();
    $f = md5((string) $wpdb->get_var("SELECT GROUP_CONCAT(CONCAT(id,status) ORDER BY id) FROM $t")); if ($f !== get_option('uogcp_firma')) { update_option('uogcp_firma', $f, false); uogcp_limpia(); }
    $av = array_filter((array) get_option('uogcp_avisadas', array()));
    foreach ((array) $wpdb->get_results("SELECT id,amount,activated_at,reveal_at FROM $t WHERE status='pending' AND test_mode=0") as $c) {
        if ($c->reveal_at && time() - strtotime($c->reveal_at . ' UTC') > DAY_IN_SECONDS && empty($av['v' . $c->id])) { $av['v' . $c->id] = 1; uogcp_avisa('Una tarjeta lleva más de un día sin ganador', 'La de $' . number_format((float) $c->amount) . ' ya puede salir, pero nadie con cuenta y requisitos ha navegado. Puedes recordarla en tus canales.'); }
        if (empty($av['s' . $c->id])) {
            $n = 0;
            $us = array_filter(get_users(array('meta_key' => 'uogcp_quiere', 'meta_value' => '1', 'fields' => array('ID', 'user_email', 'display_name'))), function ($u) use ($c) { return (int) get_user_meta($u->ID, 'uogcp_ult', true) < (int) $c->id; });
            foreach ($us as $u) { if (++$n > 40) { break; } update_user_meta($u->ID, 'uogcp_ult', (int) $c->id);
                wp_mail($u->user_email, 'Hay una tarjeta de regalo circulando en UltraOfertas', "Hola, " . $u->display_name . ":\n\nPediste que te avisáramos: ya hay una tarjeta de regalo circulando. Entra con tu cuenta y navega con normalidad. No hay que comprar nada.\n\n" . home_url('/tarjetas-de-regalo-ultraofertas/') . "\n\nPara dejar de recibir este aviso, entra a esa misma página y quita la marca de «Avísame»."); }
            if ($n <= 40) { $av['s' . $c->id] = 1; }
        }
    }
    update_option('uogcp_avisadas', array_slice($av, -60, null, true), false);
}, 20);

/* ── «tu participación»: se pide aparte para que la página pueda guardarse en caché ── */
add_action('wp_ajax_uogcp_yo', function () {
    nocache_headers(); check_ajax_referer('uogcp'); global $wpdb; $u = get_current_user_id();
    if (isset($_POST['avisa'])) { update_user_meta($u, 'uogcp_quiere', $_POST['avisa'] === '1' ? '1' : '0'); $m = (int) $wpdb->get_var('SELECT MAX(id) FROM ' . uogcp_t() . " WHERE status<>'scheduled'"); update_user_meta($u, 'uogcp_ult', $m); wp_send_json_success(); }
    $p = uogcp_partes($u); $s = uogcp_suma($p); $n = $s >= 45 ? 3 : ($s >= 18 ? 2 : 1); $a = array(1 => 'Empezando', 2 => 'Buena', 3 => 'Muy alta'); $av = array();
    if ($p['dias'] < 15) { $av[] = 'Entra más días: es lo que más pesa.'; } if (!$p['com']) { $av[] = 'Deja un comentario útil en una oferta.'; } if (!$p['of']) { $av[] = 'Publica una oferta que hayas encontrado.'; }
    $no = ''; $ed = get_userdata($u); $dm = class_exists('UO_GiftCards') ? UO_GiftCards::get_min_account_age_days() : 1;
    $ug = $wpdb->get_var($wpdb->prepare('SELECT MAX(claimed_at) FROM ' . uogcp_t() . " WHERE claimed_by=%d AND test_mode=0", $u));
    if (current_user_can('manage_options')) { $no = 'Eres del equipo: no participas en tarjetas reales.'; }
    elseif ($ug && time() - strtotime($ug . ' UTC') < 30 * DAY_IN_SECONDS) { $no = 'Ya ganaste una. Puedes volver a ganar desde el ' . wp_date('j \d\e F', strtotime($ug . ' UTC') + 30 * DAY_IN_SECONDS) . '.'; }
    elseif (time() - strtotime($ed->user_registered . ' UTC') < $dm * DAY_IN_SECONDS) { $no = 'Tu cuenta es nueva: podrás ganar cuando cumpla ' . $dm . ($dm === 1 ? ' día.' : ' días.'); }
    $mias = array(); foreach ((array) $wpdb->get_results($wpdb->prepare('SELECT id,post_id,amount,claimed_at FROM ' . uogcp_t() . " WHERE claimed_by=%d AND status='claimed' ORDER BY claimed_at DESC LIMIT 10", $u)) as $c) { $mias[] = array('t' => 'Tarjeta de $' . number_format((float) $c->amount) . ', ' . wp_date('j \d\e F \d\e Y', strtotime($c->claimed_at . ' UTC')), 'u' => function_exists('uotrg_on') && uotrg_on() ? '#premio-' . (int) $c->id : home_url('/?codeid=' . (int) $c->post_id)); }
    wp_send_json_success(array('n' => $n, 'nivel' => $a[$n], 'pct' => max(6, min(100, (int) round($s / 60 * 100))), 'p' => $p, 'tips' => $av, 'no' => $no, 'mias' => $mias, 'avisa' => get_user_meta($u, 'uogcp_quiere', true) === '1'));
});
function uogcp_rango() { global $wpdb; $er = $wpdb->suppress_errors(true); $r = $wpdb->get_row('SELECT MIN(amount) a, MAX(amount) b FROM ' . uogcp_t() . " WHERE test_mode=0 AND status IN ('claimed','pending')"); $wpdb->suppress_errors($er);
    $a = $r ? (float) $r->a : 0; $b = $r ? (float) $r->b : 0; return !$b ? 'regalo' : ($a === $b ? '$' . number_format($a) : '$' . number_format($a) . ' a $' . number_format($b)); }
function uogcp_caja() {
    if (!is_user_logged_in()) { return ''; }
    return '<div id="uogcp" class="uogcp" aria-live="polite"><p>Cargando tu participación…</p></div><script>(function(){var c=document.getElementById("uogcp"),N="' . wp_create_nonce('uogcp') . '",U="' . esc_url_raw(admin_url('admin-ajax.php')) . '";function pide(x){var f=new URLSearchParams(Object.assign({action:"uogcp_yo",_ajax_nonce:N},x||{}));return fetch(U,{method:"POST",credentials:"same-origin",body:f}).then(function(r){return r.json()})}'
        . 'function e(t,x,k){var n=document.createElement(t);if(x!=null)n.textContent=x;if(k)n.className=k;return n}'
        . 'pide().then(function(r){var d=r.data,p=d.p;c.textContent="";c.append(e("h2","Tu participación"),e("p","Últimos 30 días: "+d.nivel,"gn"));var b=e("div",null,"gb"),i=e("i");i.style.width=d.pct+"%";b.append(i);c.append(b);'
        . 'var g=e("div",null,"gd");[[p.dias,p.dias==1?"día activo":"días activos"],[p.pag,p.pag==1?"página vista":"páginas vistas"],[p.com,p.com==1?"comentario":"comentarios"],[p.of,p.of==1?"oferta publicada":"ofertas publicadas"]].forEach(function(v){var x=e("div");x.append(e("b",v[0]),e("span",v[1]));g.append(x)});c.append(g);'
        . 'if(d.no)c.append(e("p",d.no,"gx"));else if(d.tips.length){c.append(e("p","Para subir:","gt"));var l=e("ul");d.tips.forEach(function(t){l.append(e("li",t))});c.append(l)}'
        . 'if(d.mias.length){c.append(e("p","Tus tarjetas ganadas:","gt"));var m=e("ul");d.mias.forEach(function(t){var li=e("li"),a=e("a",t.t+": ver código");a.href=t.u;li.append(a);m.append(li)});c.append(m)}'
        . 'var q=e("label",null,"gq"),k=e("input");k.type="checkbox";k.checked=d.avisa;k.onchange=function(){pide({avisa:k.checked?"1":"0"}).then(function(){s.textContent=k.checked?"Listo, te avisamos por correo cuando salga una tarjeta":"Listo, ya no te avisamos"})};var s=e("span","Avísame por correo cuando salga una tarjeta");q.append(k,s);c.append(q)}).catch(function(){c.textContent="No se pudo cargar tu participación. Vuelve a abrir la página."})})();</script>';
}
function uogcp_historial() {
    global $wpdb; $r = get_transient('uogcp_hist'); if (!is_array($r)) { $r = (array) $wpdb->get_results('SELECT amount,claimed_at FROM ' . uogcp_t() . " WHERE status='claimed' AND test_mode=0 ORDER BY claimed_at DESC LIMIT 12", ARRAY_A); set_transient('uogcp_hist', $r, HOUR_IN_SECONDS); }
    if (!$r) { return ''; } $o = '<div class="uogcp"><h2>Tarjetas entregadas</h2><ul class="gh">';
    foreach ($r as $x) { $o .= '<li><span>' . esc_html(wp_date('j \d\e F \d\e Y', strtotime($x['claimed_at'] . ' UTC'))) . '</span><b>$' . number_format((float) $x['amount']) . '</b></li>'; }
    return $o . '</ul><p class="gp">No publicamos el nombre de quien ganó.</p></div>';
}
add_filter('do_shortcode_tag', function ($h, $tag) {
    if ($tag !== 'uorec_landing_tarjetas' || !is_string($h) || !uogcp_on()) { return $h; }
    global $wpdb; $v = uogcp_rango(); $hay = (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uogcp_t() . " WHERE status='pending' AND test_mode=0"); $vm = $v === 'regalo' ? 'de regalo' : 'de <strong>' . $v . ' MXN</strong>';
    $q = array('Sorteamos tarjetas de <strong>$100 a $500 MXN</strong> entre nuestros lectores registrados. No es cuestión de suerte pura: entre más activo seas, más probabilidades tienes de ganar.' => 'Soltamos tarjetas ' . $vm . ' entre quienes tienen cuenta. Es al azar, y participar más en los últimos 30 días te da más oportunidad.',
        '✔ $100 a $500 MXN' => '✔ Solo cuentan los últimos 30 días', '<b>$100–$500</b><small>MXN por tarjeta</small>' => $v === 'regalo' ? '<b>Digital</b><small>tarjeta de regalo</small>' : '<b>' . $v . '</b><small>MXN por tarjeta</small>',
        'Entre los lectores activos — y tu fidelidad pesa en la balanza.' => 'Al azar entre quienes navegan con su cuenta. Lo que participaste en los últimos 30 días pesa más.',
        '⚖️ <strong>No es cuestión de suerte. Es cuestión de ser parte activa de la comunidad.</strong> Entre más nos visites, más interactúes y más comentes, mayores son tus probabilidades de ganar.' => 'Solo cuentan los <strong>últimos 30 días</strong>. Así, quien acaba de llegar tiene la misma oportunidad que quien lleva años.',
        'Cada una de estas acciones suma a tu <strong>historial de fidelidad</strong> y te acerca más al premio.' => 'Esto es lo único que suma. Comprar o abrir enlaces de tiendas no te da ventaja.',
        '<span class="uo-ico">🖱️</span><strong>Haz clic en las ofertas</strong>' => '<span class="uo-ico">💬</span><strong>Comenta con algo útil</strong>', 'Cada clic en un enlace, cupón u oferta cuenta bastante más que una visita.' => 'Cuentan los comentarios aprobados, hasta 10 al mes.',
        '<span class="uo-ico">💬</span><strong>Comenta en las publicaciones</strong>' => '<span class="uo-ico">🏷️</span><strong>Publica una oferta</strong>', 'Tus comentarios son la señal de fidelidad más valiosa. ¡Participa!' => 'Cada oferta tuya que aprobemos es lo que más vale, hasta 5 al mes.',
        'Cada visita cuenta. Entre más regreses, mejor tu posición.' => 'Cuentan los días que entras, no cuántas veces recargas.',
        'Después de ganar hay un <strong>periodo de espera</strong> antes de poder ganar de nuevo — para darle oportunidad a más lectores.' => 'Después de ganar esperas <strong>30 días</strong> para poder ganar otra vez. La espera también aplica a las cuentas de la misma conexión a internet.',
        'Nada de esperar correos ni reclamar premios escondidos.' => 'También te mandamos un correo y tu código queda guardado en esta página. Nunca te pediremos pagos ni datos bancarios para entregarla.',
        'Regístrate, navega, haz clic y comenta — entre más fiel seas a UltraOfertas México, más cerca estás de tu próxima tarjeta de regalo.' => 'Entra con tu cuenta, comenta y comparte las ofertas que encuentres.');
    if (!$hay) { $q['Hay tarjetas de regalo<br>escondidas en el sitio.'] = 'Gana tarjetas de regalo<br>por participar.'; $q['🎁 TARJETAS CIRCULANTES · GRATIS PARA LA COMUNIDAD'] = '🎁 Gratis para la comunidad'; }
    /* de una sola pasada, para que un cambio no caiga sobre otro */
    $h = strtr($h, $q);
    $css = '<style>.uogcp{max-width:760px;margin:26px auto;padding:22px;border-radius:22px;background:#fff;color:#12234A;font-size:17px;line-height:1.45}.uogcp h2{font-size:24px!important;margin:0 0 8px!important;color:#12234A!important;text-align:left}.uogcp p{margin:8px 0;color:#12234A}.uogcp .gn{font-weight:700}.uogcp .gb{height:12px;border-radius:9px;background:#E4E9F3;overflow:hidden}.uogcp .gb i{display:block;height:100%;background:#FFC52E;border-radius:9px}.uogcp .gd{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:16px 0}.uogcp .gd b{display:block;font-size:26px}.uogcp .gd span{font-size:15px}.uogcp ul{margin:6px 0 12px;padding-left:22px}.uogcp .gt{font-weight:700}.uogcp .gx{background:#F1F4FA;border-radius:14px;padding:12px 14px}.uogcp .gq{display:flex;gap:10px;align-items:center;min-height:44px;cursor:pointer}.uogcp .gq input{width:22px;height:22px;flex:none}.uogcp .gh{list-style:none;padding:0}.uogcp .gh li{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #E4E9F3}.uogcp .gp{font-size:15px}@media(max-width:600px){.uogcp{margin:18px 14px}.uogcp .gd{grid-template-columns:1fr 1fr}}</style>';
    $h = preg_replace_callback('~<section class="uo-full uo-stats">~', function ($m) { return uogcp_caja() . $m[0]; }, $h, 1);
    $h = preg_replace_callback('~<section class="uo-full uo-secc uo-crema">(?=(?:(?!<section).)*Preguntas rápidas)~su', function ($m) { return uogcp_historial() . $m[0]; }, $h, 1);
    return $css . $h;
}, 40, 2);
}
