/**
 * UO-MI-ACTIVIDAD v1.0.1 (29 dic 2026) · Avisos de lo que pasa con lo que cada quien publica, y sugerencia para activarlos.
 * Sergio (29 dic, 10:38): «las notificaciones push para los usuarios que vayan teniendo actividad… siempre se les debe hacer la sugerencia de activarlas… que ellos sepan todo lo que pasa con lo que publican».
 * - Eventos: tu comentario o tema se publicó, alguien te respondió, a alguien le sirvió, comentaron tu oferta, tu oferta enviada se publicó o no.
 * - Campana (BuddyPress, componente «uoma») siempre. Push solo a sus dispositivos con avisos, si no apagó «Mi actividad» en /avisos/ (dato «act» del 884, encendido por defecto).
 * - De noche (si pidió silencio) o pasado el tope (4 por hora, 12 al día) se junta y sale después en un solo aviso. Nunca de lo que uno mismo hace. Sin correos.
 * - Nada viejo: solo comentarios, temas y ofertas creados después de uoma_desde. Las ofertas del equipo (quien puede editar las de otros) no generan avisos.
 * - Sugerencia: tarjeta después de comentar, abrir un tema, guardar o publicar. Si la cierran, no vuelve en 30 días.
 * Apagar: uoma_off=1. Solo la tarjeta: uoma_tarjeta_off=1. Probar sin mandar push: uoma_simula=1 (queda en uoma_reg). Doc: areas/avisos/actividad.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoma_on')) {
function uoma_on() { return !get_option('uoma_off'); }
function uoma_desde() { $d = (int) get_option('uoma_desde'); if (!$d) { $d = time(); update_option('uoma_desde', $d, true); } return $d; }
add_action('init', 'uoma_desde', 1);
function uoma_equipo($u) { return $u && (user_can((int) $u, 'manage_options') || user_can((int) $u, 'edit_others_posts')); }
function uoma_corta($t, $n = 70) { return mb_strimwidth(trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags((string) $t), ENT_QUOTES, 'UTF-8'))), 0, $n, '…', 'UTF-8'); }
function uoma_quien($c) { if (get_comment_meta($c->comment_ID, 'uodu_b', true)) { return 'Balam'; } if ($c->user_id && user_can((int) $c->user_id, 'manage_options')) { return 'Equipo UltraOfertas'; } $n = uoma_corta($c->comment_author, 30); return $n === '' || strpos($n, '@') !== false ? 'Alguien' : $n; }
function uoma_donde($c) { $k = (string) get_comment_meta($c->comment_ID, 'uodu_k', true); if ($k !== '' && function_exists('uomon4_fila') && ($r = uomon4_fila($k))) { return uoma_corta($r->title, 60); } return uoma_corta(get_the_title($c->comment_post_ID), 60); }
function uoma_liga($c) { return get_post_type($c->comment_post_ID) === 'uodi' && function_exists('uodi_url') ? uodi_url($c->comment_post_ID) . '#r-' . (int) $c->comment_ID : get_comment_link($c); }

/* texto y destino de cada aviso, siempre a partir de lo que hay hoy; null si ya no existe */
function uoma_texto($tipo, $id) {
    $id = (int) $id; $x = apply_filters('uoma_texto', null, $tipo, $id); if (is_array($x)) { return $x; } /* 29 dic: remates (906) y folletos (905) */
    if (in_array($tipo, array('pub', 'resp', 'util', 'ofcom'), true)) { $c = get_comment($id); if (!$c || $c->comment_approved !== '1') { return null; } $d = uoma_donde($c); $x = uoma_corta((function_exists('uoaf_resumen') ? 'uoaf_resumen' : 'strval')($c->comment_content), 90);
        if ($tipo === 'pub') { $b = get_comments(array('parent' => $id, 'status' => 'approve', 'count' => true, 'meta_key' => 'uodu_b', 'meta_value' => '1')); return array('Tu comentario ya está publicado', ($b ? 'Balam te contestó. ' : '') . 'En: ' . $d, uoma_liga($c)); }
        if ($tipo === 'resp') { $p = $c->comment_parent ? 1 : 0; return array(uoma_quien($c) . ($p ? ' te respondió' : ' respondió en tu discusión'), $x, uoma_liga($c)); }
        if ($tipo === 'ofcom') { return array(uoma_quien($c) . ' comentó tu oferta', $x . "\nEn: " . $d, uoma_liga($c)); }
        $n = (int) get_comment_meta($id, 'uodu_u', true); return $n < 1 ? null : array($n === 1 ? 'A una persona le sirvió tu comentario' : 'A ' . $n . ' personas les sirvió tu comentario', $x, uoma_liga($c)); }
    $p = get_post($id); if (!$p) { return null; } $t = uoma_corta($p->post_title, 90);
    if ($tipo === 'tema') { return $p->post_status === 'publish' && function_exists('uodi_url') ? array('Tu discusión ya está publicada', $t, uodi_url($p)) : null; }
    if ($tipo === 'ofsi') { return $p->post_status === 'publish' ? array('Tu oferta ya está publicada', $t, get_permalink($p)) : null; }
    if ($tipo === 'ofno') { return $p->post_status === 'publish' ? null : array('Tu oferta no se publicó', $t . "\nSi quieres saber por qué, escríbenos.", home_url('/contacto/')); }
    return null;
}
function uoma_ir($tipo, $id) { return admin_url('admin-ajax.php?action=uoma_ir&a=' . $tipo . '_' . (int) $id); }

/* ---------- campana ---------- */
add_filter('bp_notifications_get_registered_components', function ($c) { $c = (array) $c; if (!in_array('uoma', $c, true)) { $c[] = 'uoma'; } return $c; });
add_filter('bp_notifications_get_notifications_for_user', function ($x, $item = 0, $sec = 0, $n = 1, $f = 'string', $a = '', $comp = '') {
    if ($comp !== 'uoma') { return $x; } $a = $a !== '' ? $a : (string) $x; $p = explode('_', (string) $a); $t = uoma_texto($p[0], (int) ($p[1] ?? 0)); $s = $t ? $t[0] . ': ' . str_replace("\n", ' ', $t[1]) : 'Este aviso ya no está disponible'; $u = $t ? uoma_ir($p[0], (int) $p[1]) : home_url('/avisos/');
    return $f === 'string' ? '<a href="' . esc_url($u) . '">' . esc_html($s) . '</a>' : array('text' => $s, 'link' => $u);
}, 9999, 7); /* al final: otro filtro (tema) devuelve vacío para lo que no es suyo */
function uoma_abrir() {
    nocache_headers(); $p = explode('_', sanitize_key((string) ($_GET['a'] ?? ''))); $t = uoma_texto($p[0], (int) ($p[1] ?? 0)); $u = get_current_user_id();
    if ($u && function_exists('bp_notifications_mark_notifications_by_type') && isset($p[1])) { bp_notifications_mark_notifications_by_type($u, 'uoma', $p[0] . '_' . (int) $p[1], false); }
    wp_safe_redirect($t ? $t[2] : home_url('/avisos/')); exit;
}
add_action('wp_ajax_uoma_ir', 'uoma_abrir'); add_action('wp_ajax_nopriv_uoma_ir', 'uoma_abrir');

/* ---------- juntar y mandar ---------- */
function uoma_avisa($u, $tipo, $id, $otra = false) { /* se manda al final de la petición, ya con todo aprobado; $otra: puede repetirse (me sirvió) */
    $u = (int) $u; $id = (int) $id; if (!uoma_on() || !$u || !$id || $u === (int) get_current_user_id() || !get_userdata($u)) { return; }
    if (!isset($GLOBALS['uoma_q'])) { $GLOBALS['uoma_q'] = array(); add_action('shutdown', 'uoma_reparte', 5); } $GLOBALS['uoma_q'][$u][$tipo . '_' . $id] = $otra ? 1 : 0;
}
function uoma_campana($u, $a, $id) { /* sin el envío propio del complemento de push (class.events.php, buddy_notifications): se cae con componentes nuevos y duplicaría el nuestro */
    global $wp_filter; $g = null; $h = 'bp_notification_after_save'; if (isset($wp_filter[$h])) { $g = clone $wp_filter[$h]; foreach ($wp_filter[$h]->callbacks as $pr => $L) { foreach ($L as $x) { $f = $x['function']; if (is_array($f) && (is_object($f[0]) ? get_class($f[0]) : $f[0]) === 'smpush_events' || is_string($f) && strpos($f, 'smpush_events') === 0) { remove_action($h, $f, $pr); } } } }
    try { bp_notifications_add_notification(array('user_id' => $u, 'item_id' => $id, 'secondary_item_id' => 0, 'component_name' => 'uoma', 'component_action' => $a, 'date_notified' => bp_core_current_time(), 'is_new' => 1)); } catch (Throwable $e) { update_option('uoma_error', wp_date('c') . ' ' . $e->getMessage(), false); } if ($g) { $wp_filter[$h] = $g; }
}
function uoma_reparte() {
    $Q = $GLOBALS['uoma_q'] ?? array(); $GLOBALS['uoma_q'] = array();
    foreach ($Q as $u => $L) { $m = array();
        foreach ($L as $a => $otra) { list($t, $id) = explode('_', $a); if ($t === 'ofcom' && isset($L['resp_' . $id])) { continue; } if (!uoma_texto($t, (int) $id)) { continue; }
            if (function_exists('bp_notifications_add_notification')) { $ya = BP_Notifications_Notification::get(array('user_id' => $u, 'component_name' => 'uoma', 'component_action' => $a, 'is_new' => $otra ? 1 : 'both')); if ($ya) { if (!$otra) { continue; } } else { uoma_campana($u, $a, (int) $id); } }
            $m[] = $a; }
        if ($m) { uoma_push($u, $m); } }
}
function uoma_quiere($u) { /* array(push sí, silencio de noche) */
    if (!function_exists('uoav_fila') || !uoav_on()) { return array(false, false); } $f = uoav_fila('u' . $u); $d = uoav_de($f); return array(!empty($d['p']) && (!isset($d['act']) || $d['act']), $f && !empty($d['noche']));
}
function uoma_push($u, $m) {
    list($si, $calla) = uoma_quiere($u); if (!$si) { return 0; } $ids = uoav_fichas('u' . $u); if (!$ids) { return 0; }
    $h = get_user_meta($u, 'uoma_h', true); $h = array_values(array_filter(is_array($h) ? $h : array(), function ($x) { return $x > time() - DAY_IN_SECONDS; })); $hora = count(array_filter($h, function ($x) { return $x > time() - HOUR_IN_SECONDS; }));
    if (($calla && uoav_de_noche()) || $hora >= 4 || count($h) >= 12) { $p = get_user_meta($u, 'uoma_pend', true); $p = array_slice(array_values(array_unique(array_merge(is_array($p) ? $p : array(), $m))), -40); update_user_meta($u, 'uoma_pend', $p); return 0; }
    $T = array(); foreach ($m as $a) { list($t, $id) = explode('_', $a); $x = uoma_texto($t, (int) $id); if ($x) { $T[] = array($x[0], $x[1], uoma_ir($t, (int) $id)); } } if (!$T) { return 0; }
    $x = count($T) === 1 ? $T[0] : array('Tienes ' . count($T) . ' novedades', $T[0][0] . ' y más', home_url('/avisos/#actividad')); $h[] = time(); update_user_meta($u, 'uoma_h', $h);
    $r = (array) get_option('uoma_reg', array()); $r[] = array(time(), $u, $m, count($ids), get_option('uoma_simula') ? 'simulado' : 'push'); update_option('uoma_reg', array_slice($r, -60), false);
    return get_option('uoma_simula') ? -1 : uoav_push($ids, $x[0], $x[1], $x[2]);
}
add_action('uoav_hora', function () { /* lo que se guardó de noche o por el tope */
    if (!uoma_on() || !function_exists('uoav_fila')) { return; } global $wpdb;
    foreach ($wpdb->get_col("SELECT user_id FROM {$wpdb->usermeta} WHERE meta_key='uoma_pend' LIMIT 200") as $u) { $u = (int) $u; list($si, $calla) = uoma_quiere($u); if ($si && $calla && uoav_de_noche()) { continue; } $m = get_user_meta($u, 'uoma_pend', true); delete_user_meta($u, 'uoma_pend');
        $m = array_filter((array) $m, function ($a) use ($u) { return !function_exists('bp_notifications_add_notification') || BP_Notifications_Notification::get(array('user_id' => $u, 'component_name' => 'uoma', 'component_action' => $a, 'is_new' => 1)); }); if ($m) { uoma_push($u, array_values($m)); } }
}, 30);

/* ---------- qué pasó ---------- */
function uoma_comentario($c) {
    $c = get_comment($c); if (!$c || $c->comment_approved !== '1' || !in_array($c->comment_type, array('', 'comment', 'review'), true) || strtotime($c->comment_date_gmt . ' UTC') < uoma_desde()) { return; }
    $p = get_post($c->comment_post_ID); if (!$p || $p->post_status !== 'publish' || get_comment_meta($c->comment_ID, 'uoma_ya', true)) { return; } add_comment_meta($c->comment_ID, 'uoma_ya', time(), true);
    $u = (int) $c->user_id; $b = (bool) get_comment_meta($c->comment_ID, 'uodu_b', true); if ($u && !$b) { uoma_avisa($u, 'pub', $c->comment_ID); }
    if ($b && $p->post_type !== 'uodi') { return; } /* la persona ya vio la respuesta de Balam; se menciona en «ya está publicado» */
    $de = 0; if ($c->comment_parent && ($q = get_comment($c->comment_parent))) { $de = (int) $q->user_id; if ($de && $de !== $u) { uoma_avisa($de, 'resp', $c->comment_ID); } }
    $a = (int) $p->post_author; if (!$a || $a === $u || $a === $de) { return; }
    if ($p->post_type === 'uodi') { if (!$c->comment_parent) { uoma_avisa($a, 'resp', $c->comment_ID); } } elseif ($p->post_type === 'post' && !uoma_equipo($a)) { uoma_avisa($a, 'ofcom', $c->comment_ID); }
}
/* al final de la petición: ya se guardaron sus metas y la respuesta de Balam */
function uoma_luego($id) { if (!uoma_on()) { return; } if (!isset($GLOBALS['uoma_c'])) { $GLOBALS['uoma_c'] = array(); add_action('shutdown', function () { foreach (array_keys($GLOBALS['uoma_c']) as $i) { uoma_comentario($i); } }, 3); } $GLOBALS['uoma_c'][(int) $id] = 1; }
add_action('transition_comment_status', function ($n, $v, $c) { if ($n === 'approved' && $v !== 'approved') { uoma_luego($c->comment_ID); } }, 50, 3);
add_action('wp_insert_comment', function ($id, $c) { if ((string) $c->comment_approved === '1') { uoma_luego($id); } }, 50, 2);
/* me sirvió: en la campana uno por comentario; push a los 3, 10, 25, 50 y 100 */
function uoma_util($mid, $id, $k, $v) { if ($k !== 'uodu_u' || !uoma_on()) { return; } $n = (int) $v; $c = get_comment($id); if (!$c || !$c->user_id || $c->comment_approved !== '1' || get_comment_meta($id, 'uodu_b', true)) { return; } $m = (int) get_comment_meta($id, 'uoma_um', true); foreach (array(100, 50, 25, 10, 3) as $q) { if ($n >= $q && $m < $q) { update_comment_meta($id, 'uoma_um', $q); uoma_avisa($c->user_id, 'util', $id, true); return; } } }
add_action('updated_comment_meta', 'uoma_util', 20, 4); add_action('added_comment_meta', 'uoma_util', 20, 4);
/* temas: el 893 cambia el estado sin pasar por wp_update_post; deja uodi_pub la primera vez */
add_action('added_post_meta', function ($mid, $id, $k) { if ($k !== 'uodi_pub' || !uoma_on()) { return; } $p = get_post($id); if ($p && $p->post_type === 'uodi' && strtotime($p->post_date) >= uoma_desde() + (int) (get_option('gmt_offset') * HOUR_IN_SECONDS)) { uoma_avisa($p->post_author, 'tema', $id); } }, 20, 3);
/* ofertas enviadas por usuarios */
add_action('transition_post_status', function ($n, $v, $p) {
    if ($n === $v || $p->post_type !== 'post' || !uoma_on() || !in_array($v, array('pending', 'draft'), true) || !in_array($n, array('publish', 'trash'), true) || uoma_equipo($p->post_author) || ($v === 'draft' && $n === 'trash')) { return; }
    $f = $p->post_modified && strpos($p->post_date, '0000') === 0 ? $p->post_modified : $p->post_date; if (strtotime($f) < uoma_desde() + (int) (get_option('gmt_offset') * HOUR_IN_SECONDS)) { return; } uoma_avisa($p->post_author, $n === 'publish' ? 'ofsi' : 'ofno', $p->ID);
}, 60, 3);

/* ---------- /avisos/ (la llama el 884) ---------- */
function uoma_seccion($sw) {
    if (!uoma_on()) { return ''; } $u = get_current_user_id(); $o = '<section id="actividad"><h2>Mi actividad</h2>'; if (!$u) { return $o . '<p style="margin:0 0 14px!important;color:#4A5674">Entra a tu cuenta para saber cuándo te contestan o se publica lo que envías.</p><a class="b1" style="text-decoration:none!important" href="' . esc_url(home_url('/entrar/?ir=/avisos/')) . '">Entrar</a></section>'; }
    $o .= $sw; $l = ''; if (class_exists('BP_Notifications_Notification')) { foreach ((array) BP_Notifications_Notification::get(array('user_id' => $u, 'component_name' => 'uoma', 'is_new' => 'both', 'order_by' => 'date_notified', 'sort_order' => 'DESC', 'page' => 1, 'per_page' => 8)) as $q) { $p = explode('_', $q->component_action); $t = uoma_texto($p[0], (int) ($p[1] ?? 0)); if ($t) { $l .= '<li' . ($q->is_new ? ' class="nv"' : '') . '><a href="' . esc_url(uoma_ir($p[0], (int) $p[1])) . '"><b>' . esc_html($t[0]) . '</b><span>' . esc_html(str_replace("\n", ' ', $t[1])) . '</span></a></li>'; } } }
    return $o . ($l !== '' ? '<ul class="uoma-l">' . $l . '</ul>' : '<p style="margin:10px 0 0!important;color:#4A5674;font-size:15px">Aquí verás quién te contesta y qué pasa con lo que publicas.</p>') . '<style>.uoma-l{list-style:none!important;margin:8px 0 0!important;padding:0!important}.uoma-l li{margin:0!important;padding:0!important;list-style:none!important;border-top:1px solid #E9EDF5}.uoma-l a{position:relative;display:block;padding:13px 0;color:#12234A!important;text-decoration:none!important;line-height:1.35}.uoma-l b{display:block;font-weight:600!important;font-size:16px}.uoma-l span{display:block;color:#4A5674;font-size:14.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.uoma-l .nv a{padding-left:18px}.uoma-l .nv a::before{content:"";position:absolute;left:0;top:20px;width:9px;height:9px;border-radius:50%;background:#1F4FD8}</style></section>';
}

/* ---------- sugerencia de activar ---------- */
function uoma_tarjeta() {
    if (!uoma_on() || get_option('uoma_tarjeta_off') || is_admin()) { return; } static $y = 0; if ($y++) { return; } $im = content_url('/uploads/balam/b-guino.webp');
    echo '<style id="uoma-css">#uoma{position:fixed;z-index:2147483000;left:12px;right:12px;bottom:calc(98px + env(safe-area-inset-bottom));max-width:440px;margin:0 auto;padding:16px;border-radius:24px;background:#12234A;color:#fff;box-shadow:0 12px 40px rgba(18,35,74,.35);font:400 15.5px/1.4 -apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",Roboto,sans-serif;text-align:left}#uoma *{box-sizing:border-box}#uoma [hidden]{display:none!important}#uoma .f{display:flex;gap:12px;align-items:flex-start;padding-right:34px}#uoma img{flex:none;width:54px!important;height:54px!important;object-fit:contain;margin:0!important}#uoma b{display:block;font-size:17px;line-height:1.25;font-weight:700;color:#fff}#uoma p{margin:3px 0 0!important;padding:0;color:#D5DCEC;font-size:14.5px;line-height:1.4}#uoma .x{position:absolute;top:6px;right:6px;width:44px;height:44px;padding:0!important;border:0!important;background:none!important;box-shadow:none!important;color:#D5DCEC!important;cursor:pointer}#uoma .a{display:flex;align-items:center;justify-content:center;width:100%;min-height:48px;margin:14px 0 0!important;padding:0 16px!important;border:0!important;border-radius:16px!important;background:#FFC72E!important;color:#12234A!important;font-family:inherit!important;font-size:16px!important;font-weight:600!important;letter-spacing:0!important;text-transform:none!important;text-decoration:none!important;box-shadow:none!important;cursor:pointer}#uoma .a[disabled]{opacity:.6}#uoma .r{display:flex;flex-wrap:wrap;gap:4px 8px;margin-top:12px}#uoma .r .a{flex:1 1 150px;width:auto;min-height:44px;margin:0!important}#uoma .r ol{flex:1 0 100%;margin:0 0 4px!important;order:-1}#uoma .n{flex:0 0 auto;min-height:44px;margin:0!important;padding:0 14px!important;border:0!important;background:none!important;box-shadow:none!important;color:#fff!important;font-family:inherit!important;font-size:16px!important;font-weight:500!important;letter-spacing:0!important;text-transform:none!important;cursor:pointer}#uoma .l{margin-top:8px!important;font-size:13px}#uoma .l a{color:#fff!important;text-decoration:underline!important}#smart_push_smio_window,#smart_push_smio_overlay,#smpushIconRequest{display:none!important}#uoma ol{margin:10px 0 0!important;padding:0 0 0 20px!important;color:#fff;font-size:15px}#uoma li{margin:4px 0!important;padding:0!important;list-style:decimal!important}#uoma :is(button,a):focus-visible{outline:3px solid #FFC72E!important;outline-offset:2px}@media(min-width:900px){#uoma{left:24px;right:auto;bottom:24px;margin:0;width:400px}}</style>'
    . '<script data-no-optimize="1" data-cfasync="false">(function(){if(window.UOMA)return;var W=window,D=document,N=navigator,K="uoma_no",ip=/iPhone|iPad|iPod/.test(N.userAgent)||(N.platform==="MacIntel"&&N.maxTouchPoints>1),puede=function(){return"Notification"in W&&"PushManager"in W&&"serviceWorker"in N},yo=function(){return/(^|; )uo_yo=1/.test(D.cookie)};
function ss(k,v){try{if(v===undefined)return sessionStorage.getItem(k);v===null?sessionStorage.removeItem(k):sessionStorage.setItem(k,v)}catch(e){}return null}
function cierra(){var c=D.getElementById("uoma");if(c)c.remove()}function nunca(){try{localStorage.setItem(K,Date.now())}catch(e){}cierra()}
function sus(){return N.serviceWorker.getRegistrations().then(function(l){return Promise.all(l.map(function(r){return r.pushManager?r.pushManager.getSubscription():null}))}).then(function(l){return l.filter(Boolean)}).catch(function(){return[]})}
function el(t,k,x){var e=D.createElement(t);if(k)e.className=k;if(x)e.textContent=x;return e}
function pinta(q,modo){cierra();var c=el("div");c.id="uoma";c.setAttribute("role","region");c.setAttribute("aria-label","Activar avisos");var f=el("div","f"),i=el("img"),t=el("div"),x=el("button","x");i.src="' . esc_js($im) . '";i.alt="";i.width=i.height=54;i.onerror=function(){i.remove()};var h=el("b","",q[0]),p=el("p","",q[1]);p.setAttribute("role","status");t.append(h,p);f.append(i,t);x.type="button";x.setAttribute("aria-label","Cerrar");x.innerHTML=\'<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>\';x.onclick=nunca;c.append(f,x);
if(modo==="entra"){var a=el("a","a","Entrar a mi cuenta");a.href="/entrar/?ir="+encodeURIComponent(location.pathname+location.search);c.append(a)}
else if(modo==="ip"){var b=el("button","a","Ver cómo se activan");b.type="button";b.onclick=function(){if(W.UOIC){cierra();W.UOIC.abre();return}var o=el("ol");["Toca Compartir en tu navegador.","Elige «Agregar a inicio».","Abre UltraOfertas desde ahí y activa los avisos."].forEach(function(s){o.append(el("li","",s))});b.replaceWith(o)};c.append(b)}
else{var g=el("button","a","Activar avisos");g.type="button";g.onclick=function(){activa(g,p)};c.append(g)}if(q[2]){var u=el("button","n","Ahora no"),z=el("p","l","Los apagas cuando quieras. "),w=el("a","","Privacidad");u.type="button";u.onclick=nunca;w.href="/privacidad/";z.append(w);var rr=el("div","r"),aa=c.querySelector(".a");c.append(rr,z);rr.append(u,aa);var tt=setTimeout(function(){if(!c.contains(D.activeElement))c.remove()},40000);c.addEventListener("pointerdown",function(){clearTimeout(tt)})}D.body.append(c)}
function activa(g,p){if(typeof W.smpush_subscribe!=="function"){location.href="/avisos/";return}g.disabled=true;p.textContent="Toca «Permitir».";var r;try{r=Notification.requestPermission()}catch(e){}Promise.resolve(r).then(function(v){if((v||Notification.permission)!=="granted"){nunca();return}p.textContent="Un momento…";try{W.smpush_setCookie("smpush_desktop_blocked","false",-1);W.smpush_setCookie("smpush_desktop_welcmsg_seen","true",365);W.smpush_subscribe()}catch(e){}var k=0,t=setInterval(function(){if(++k>25){clearInterval(t);location.href="/avisos/";return}if(!/(^|; )smpush_device_token=./.test(D.cookie))return;sus().then(function(l){if(l.length&&t){clearInterval(t);t=0;p.textContent="Listo. Te avisamos en este dispositivo.";g.remove();setTimeout(cierra,3500)}})},1500)})}
var Q={com:["¿Te avisamos cuando te contesten?","Te llega al celular, aunque cierres la página."],tema:["¿Te avisamos cuando respondan?","Te llega al celular, aunque cierres la página."],pub:["¿Te avisamos cuando se publique?","También si alguien comenta tu oferta."],ale:["¿Activamos los avisos en tu celular?","Ofertas a tu gusto y respuestas a lo que publicas."],gua:["¿Te avisamos de las ofertas nuevas?","Te llegan al celular y tú eliges cuáles."],ini:["¿Te avisamos de los descuentos?","Te llegan cupones y ofertas nuevas, y tú eliges cuáles.",1]};
W.UOMA=function(k){try{if(D.getElementById("uoma")||location.pathname.indexOf("/avisos")===0||Date.now()-(+localStorage.getItem(K)||0)<2592e6||ss("uoma_v"))return}catch(e){return}var q=Q[k];if(!q)return;if(k!=="gua"&&k!=="ale"&&k!=="ini"&&!yo()){ss("uoma_v","1");pinta(["¿Quieres saber cuándo te contesten?","Comenta con tu cuenta y te avisamos."],"entra");return}
if(!puede()){if(ip&&!N.standalone){ss("uoma_v","1");pinta(k==="ini"?[q[0],"En iPhone funcionan si pones UltraOfertas en tu pantalla de inicio.",1]:q,"ip")}return}if(Notification.permission==="denied")return;sus().then(function(l){if(l.length&&Notification.permission==="granted"&&/(^|; )smpush_device_token=./.test(D.cookie))return;ss("uoma_v","1");pinta(q,"")})};
/* invitación chiquita (Sergio, 30 dic): en lugar de la ventana del plugin de push, en las mismas páginas y al mismo tiempo. Si nadie la toca se va sola y vuelve en 3 días; «Ahora no», en 30 */
var ini=0;function inv(){if(typeof W.smpush_subscribe!=="function"||/^\/(avisos|entrar|mensajes|publicar|enviar|moderar|reportar|panel|studio|pagar|registro)/.test(location.pathname)||/(^|; )smpush_desktop_blocked=true/.test(D.cookie))return;try{if(Date.now()-(+localStorage.getItem("uoma_i")||0)<2592e5)return}catch(e){return}var o=D.hidden||/^(INPUT|TEXTAREA|SELECT)$/.test((D.activeElement||{}).tagName||"")||[].some.call(D.querySelectorAll("dialog[open],.uoblc,.uorgb,.ugt,#uoic,.pgwModal,.cookies-banner-active,#cookies-floating-banner,#balam-widget .bp"),function(x){return x.offsetHeight>0&&getComputedStyle(x).visibility!=="hidden"});if(o){if(ini++<30)setTimeout(inv,4000);return}W.UOMA("ini");setTimeout(function(){if(D.getElementById("uoma"))try{localStorage.setItem("uoma_i",Date.now())}catch(e){}},1500)}
W.addEventListener("load",function(){if(typeof W.smpushDrawReqWindow==="function")W.smpushDrawReqWindow=function(){};setTimeout(inv,20000)});
/* cuándo: después de que la acción salió bien */
var F=W.fetch;if(F)W.fetch=function(u,o){var r=F.apply(this,arguments);try{var b=o&&o.body;if(b&&typeof b.get==="function"){var a=b.get("action"),op=b.get("op"),k=a==="uodu"&&op==="envia"||a==="uodi"&&op==="resp"?"com":a==="uodi"&&op==="tema"?"tema":a==="uomon4_web"?"ale":"";if(k)r.then(function(x){return x.clone().json()}).then(function(j){if(!j||!j.ok)return;if(k==="tema")ss("uoma_l","tema");else setTimeout(function(){UOMA(k)},1800)}).catch(function(){})}}catch(e){}return r};
D.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-a=g]");if(b)setTimeout(function(){var i=b.closest("[data-id],[data-g]");i=i&&(i.dataset.id||i.dataset.g);try{if((JSON.parse(localStorage.getItem("uomv_g"))||{})[i])UOMA("gua")}catch(x){}},900)});
D.addEventListener("submit",function(e){if(/^\/(publicar|enviar)/.test(location.pathname)&&yo()&&!e.target.matches("[role=search],[data-uf],[data-o]")){ss("uoma_l","pub");setTimeout(function(){if(ss("uoma_l")==="pub"){ss("uoma_l",null);UOMA("pub")}},6000)}},true);
var l=ss("uoma_l");if(l){ss("uoma_l",null);setTimeout(function(){UOMA(l)},1500)}})();</script>';
}
add_action('wp_footer', 'uoma_tarjeta', 29);
/* la portada nueva no usa el pie del tema */
add_action('template_redirect', function () { if (!uoma_on() || get_option('uoma_tarjeta_off') || is_admin()) { return; } $p = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); if (!in_array($p, array('', 'm', 'inicio-movil'), true)) { return; } ob_start(); uoma_tarjeta(); $w = (string) ob_get_clean(); if ($w === '') { return; }
    ob_start(function ($h) use ($w) { if (strpos($h, 'id="uoma-css"') !== false) { return $h; } $i = strripos($h, '</body>'); return $i === false ? $h : substr($h, 0, $i) . $w . substr($h, $i); }); }, -7);
add_action('wp_ajax_uoma_estado', function () { if (!current_user_can('manage_options')) { wp_die('', '', 403); } nocache_headers(); wp_send_json(array('on' => uoma_on(), 'desde' => wp_date('c', uoma_desde()), 'ultimos' => array_reverse((array) get_option('uoma_reg', array())))); });
}
