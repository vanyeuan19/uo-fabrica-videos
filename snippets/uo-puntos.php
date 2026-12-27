/**
 * UO-PUNTOS v1.0 (27 dic 2026, pedido de Sergio) · Puntos por participar: rachas, avisos de oferta terminada, invitaciones y página /gana-puntos/
 * Los puntos de comunidad (mycred_default) NO valen dinero y no se canjean: suben de nivel. Los de cashback van aparte y aquí no se tocan.
 * Regla fija: NUNCA dar puntos, premios ni boletos por comprar o por dar clic en enlaces de Amazon, Mercado Libre u otra tienda.
 * Nada da puntos hasta poner uopt_on=1; la página solo la ve un administrador hasta uopt_publico=1. Apagar todo: uopt_off=1. Estado: admin-ajax.php?action=uopt
 */
if (!function_exists('uopt_on')) {
function uopt_on() { return get_option('uopt_on') === '1' && !get_option('uopt_off') && function_exists('mycred_add'); }
function uopt_v() { return array('racha7' => 20, 'racha30' => 100, 'aviso' => 10, 'aviso_dia' => 5, 'invita' => 50, 'invita_mes' => 10); }
function uopt_admin($u) { return user_can($u, 'edit_others_posts'); } /* el equipo no gana ni sale en la tabla */
function uopt_hoy() { return (string) apply_filters('uopt_hoy', current_time('Y-m-d')); }
function uopt_da($ref, $u, $n, $txt, $rid) {
    if (!uopt_on() || uopt_admin($u) || !($m = mycred()) || $m->exclude_user($u) || $m->has_entry($ref, $rid, $u)) { return false; }
    return mycred_add($ref, $u, $n, $txt, $rid);
}
function uopt_cuenta($ref, $u, $desde) { global $wpdb; return (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . $wpdb->prefix . 'myCRED_log WHERE ref=%s AND user_id=%d AND time>=%d', $ref, $u, $desde)); }
function uopt_dia0() { return (new DateTime('today', wp_timezone()))->getTimestamp(); }
function uopt_red() { return substr(hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), wp_salt()), 0, 16); }
/* ofertas publicadas: la publicación automática y el equipo no suman; los demás, hasta 5 al día */
add_filter('mycred_add', function ($ok, $q) {
    if (!$ok || !uopt_on() || ($q['ref'] ?? '') !== 'publishing_content' || (float) ($q['amount'] ?? 0) <= 0) { return $ok; } $u = (int) ($q['user_id'] ?? 0); return !$u || uopt_admin($u) || uopt_cuenta('publishing_content', $u, uopt_dia0()) >= 5 ? false : $ok;
}, 20, 2);
add_filter('mycred_all_references', function ($r) { $r['uopt_racha'] = 'Racha de visitas'; $r['uopt_aviso'] = 'Aviso de oferta terminada'; $r['uopt_invita'] = 'Invitación'; return $r; });

/* ---------- 1. racha ---------- */
function uopt_racha($u) {
    $h = uopt_hoy(); $r = (array) get_user_meta($u, '_uopt_racha', true) + array('d' => '', 'n' => 0, 't' => 0); if ($r['d'] === $h) { return $r; }
    $r['n'] = $r['d'] === gmdate('Y-m-d', strtotime($h . ' 12:00 UTC') - DAY_IN_SECONDS) ? (int) $r['n'] + 1 : 1; $r['t'] = (int) $r['t'] + 1; $r['d'] = $h; update_user_meta($u, '_uopt_racha', $r); update_user_meta($u, '_uopt_red', uopt_red());
    $v = uopt_v(); $id = (int) str_replace('-', '', $h); if ($r['n'] % 30 === 0) { uopt_da('uopt_racha', $u, $v['racha30'], '%plural% por 30 días seguidos de visita', $id); } elseif ($r['n'] % 30 % 7 === 0) { uopt_da('uopt_racha', $u, $v['racha7'], '%plural% por una semana seguida de visitas', $id); }
    if ($r['t'] >= 3) { uopt_invita_paga($u); } return $r;
}
add_action('template_redirect', function () { if (uopt_on() && is_user_logged_in() && !wp_doing_ajax() && !uopt_admin(get_current_user_id())) { uopt_racha(get_current_user_id()); } }, 20);

/* ---------- 2. avisar que una oferta terminó (puntos solo si se confirma) ---------- */
add_filter('the_content', function ($c) {
    if (!uopt_on() || !is_user_logged_in() || !is_singular('post') || !in_the_loop() || !is_main_query() || get_post_meta(get_the_ID(), 're_post_expired', true) === '1') { return $c; }
    return $c . '<p class="uopt-av"><button type="button" data-p="' . (int) get_the_ID() . '" data-n="' . esc_attr(wp_create_nonce('uopt')) . '" onclick="var b=this;b.disabled=true;fetch(\'' . esc_url(admin_url('admin-ajax.php')) . '\',{method:\'POST\',credentials:\'same-origin\',body:new URLSearchParams({action:\'uopt_aviso\',p:b.dataset.p,n:b.dataset.n})}).then(function(r){return r.json()}).then(function(d){b.textContent=d.t}).catch(function(){b.disabled=false})">¿Ya no está disponible? Avísanos</button></p>';
}, 90);
add_action('wp_ajax_uopt_aviso', function () {
    $u = get_current_user_id(); $p = (int) ($_POST['p'] ?? 0); if (!uopt_on() || !check_ajax_referer('uopt', 'n', false) || get_post_type($p) !== 'post' || get_post_status($p) !== 'publish') { wp_send_json(array('ok' => false, 't' => 'No se pudo enviar. Recarga la página.')); }
    $k = 'uopt_av_' . $u . '_' . uopt_hoy(); $n = (int) get_transient($k); if ($n >= 20) { wp_send_json(array('ok' => false, 't' => 'Llegaste al límite de avisos de hoy. Gracias.')); } set_transient($k, $n + 1, DAY_IN_SECONDS);
    $a = array_filter((array) get_post_meta($p, '_uopt_av', true)); if (count($a) < 10 && !isset($a[$u])) { $a[$u] = time(); update_post_meta($p, '_uopt_av', $a); } wp_send_json(array('ok' => true, 't' => 'Gracias. Si lo confirmamos, ganas ' . uopt_v()['aviso'] . ' puntos.'));
});
function uopt_confirma($mid, $p, $k, $val) {
    if ($k !== 're_post_expired' || (string) $val !== '1' || !uopt_on()) { return; } $a = array_filter((array) get_post_meta($p, '_uopt_av', true)); if (!$a) { return; } asort($a); $v = uopt_v(); $n = 0;
    foreach ($a as $u => $t) { if ($n >= 3) { break; } if ($t < time() - 14 * DAY_IN_SECONDS || uopt_cuenta('uopt_aviso', $u, uopt_dia0()) >= $v['aviso_dia']) { continue; } if (uopt_da('uopt_aviso', (int) $u, $v['aviso'], '%plural% por avisar que una oferta terminó', (int) $p)) { $n++; } } delete_post_meta($p, '_uopt_av');
}
add_action('added_post_meta', 'uopt_confirma', 30, 4); add_action('updated_post_meta', 'uopt_confirma', 30, 4);

/* ---------- 3. invitar (cuenta cuando el invitado vuelve 3 días distintos) ---------- */
function uopt_cod($u) { return $u . '-' . substr(hash_hmac('sha256', 'inv' . $u, wp_salt()), 0, 6); }
function uopt_de($c) { return preg_match('/^(\d+)-[a-f0-9]{6}$/', (string) $c, $m) && hash_equals(uopt_cod((int) $m[1]), (string) $c) && get_userdata((int) $m[1]) ? (int) $m[1] : 0; }
add_action('init', function () { if (uopt_on() && !empty($_GET['inv']) && !is_user_logged_in() && uopt_de(sanitize_text_field(wp_unslash($_GET['inv']))) && !headers_sent()) { setcookie('uopt_inv', sanitize_text_field(wp_unslash($_GET['inv'])), array('expires' => time() + 30 * DAY_IN_SECONDS, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax')); } });
add_action('user_register', function ($id) { if (!uopt_on() || empty($_COOKIE['uopt_inv'])) { return; } $q = uopt_de(sanitize_text_field(wp_unslash($_COOKIE['uopt_inv']))); if ($q && $q !== (int) $id && (string) get_user_meta($q, '_uopt_red', true) !== uopt_red()) { update_user_meta($id, '_uopt_inv', $q); } });
function uopt_invita_paga($u) {
    $q = (int) get_user_meta($u, '_uopt_inv', true); if (!$q || !uopt_on()) { return; } $v = uopt_v(); if (get_user_meta($q, '_uopt_red', true) === get_user_meta($u, '_uopt_red', true)) { delete_user_meta($u, '_uopt_inv'); return; }
    if (uopt_cuenta('uopt_invita', $q, strtotime('first day of this month 00:00', uopt_dia0())) < $v['invita_mes']) { uopt_da('uopt_invita', $q, $v['invita'], '%plural% porque alguien que invitaste ya participa', $u); uopt_da('uopt_invita', $u, $v['invita'], '%plural% de bienvenida por tu invitación', $q); } delete_user_meta($u, '_uopt_inv');
}

/* ---------- 4. tabla del mes (sin el equipo) y página ---------- */
function uopt_mes($n = 10) {
    global $wpdb; $k = 'uopt_mes'; $r = get_transient($k); if (is_array($r)) { return array_slice($r, 0, $n); } $r = array();
    foreach ((array) $wpdb->get_results($wpdb->prepare("SELECT user_id u,SUM(creds) s FROM {$wpdb->prefix}myCRED_log WHERE ctype='mycred_default' AND ref<>'registration' AND time>=%d GROUP BY user_id HAVING s>0 ORDER BY s DESC LIMIT 60", strtotime('first day of this month 00:00', uopt_dia0()))) as $x) { $d = get_userdata($x->u); if (!$d || uopt_admin($x->u)) { continue; } $p = preg_split('/\s+/', trim(preg_replace('/@.*/', '', $d->display_name))); $r[] = array('u' => (int) $x->u, 'n' => mb_substr($p[0], 0, 14) . (isset($p[1]) ? ' ' . mb_substr($p[1], 0, 1) . '.' : ''), 's' => (int) $x->s); }
    set_transient($k, $r, HOUR_IN_SECONDS); return array_slice($r, 0, $n);
}
function uopt_niveles() { return array('Novato' => 0, 'Cazaofertas' => 500, 'Experto' => 2000, 'Maestro de las Ofertas' => 10000, 'Leyenda' => 50000); }
function uopt_pagina() {
    $e = 'esc_html'; $v = uopt_v(); $u = get_current_user_id(); $N = uopt_niveles(); $s = $u && function_exists('mycred_get_users_balance') ? (int) mycred_get_users_balance($u) : 0; $niv = 'Novato'; $sig = ''; foreach ($N as $a => $m) { if ($s >= $m) { $niv = $a; } elseif ($sig === '') { $sig = $a; } }
    $o = '<div class="uopt"><h1>Gana puntos por participar</h1><p class="in">Sube de nivel ayudando a otros a ahorrar. Es gratis y no tienes que comprar nada.</p>';
    if ($u) { $r = (array) get_user_meta($u, '_uopt_racha', true) + array('n' => 0); $pc = $sig === '' ? 100 : round(100 * ($s - $N[$niv]) / ($N[$sig] - $N[$niv])); $o .= '<section class="yo"><div><small>Tu nivel</small><b>' . $e($niv) . '</b></div><div><small>Tus puntos</small><b>' . number_format($s) . '</b></div><div><small>Días seguidos</small><b>' . (int) $r['n'] . '</b></div><div class="ba" role="img" aria-label="Avance al siguiente nivel: ' . (int) $pc . ' por ciento"><i style="width:' . (int) $pc . '%"></i></div><p>' . ($sig !== '' ? 'Te faltan ' . number_format($N[$sig] - $s) . ' puntos para ser ' . $e($sig) . '.' : 'Llegaste al nivel más alto.') . '</p></section>'; }
    else { $o .= '<p><a class="bt" href="' . esc_url(wp_login_url(home_url('/gana-puntos/'))) . '">Entrar o crear mi cuenta</a></p>'; }
    $o .= '<h2>Cómo se ganan</h2><ul class="ac">'; foreach (array(array(100, 'Crear tu cuenta', 'Una sola vez.'), array(50, 'Publicar una oferta', 'Cuando el equipo la aprueba. Hasta 5 al día.'), array(10, 'Comentar algo útil', 'Hasta 5 comentarios al día, ya aprobados.'), array($v['aviso'], 'Avisar que una oferta terminó', 'Si lo confirmamos. Hasta ' . $v['aviso_dia'] . ' al día.'), array(5, 'Entrar cada día', 'Una vez al día.'), array($v['racha7'], 'Entrar 7 días seguidos', 'Extra por tu racha.'), array($v['racha30'], 'Entrar 30 días seguidos', 'Extra por tu racha.'), array($v['invita'], 'Invitar a alguien', 'Ganan los dos cuando esa persona entra 3 días distintos. Hasta ' . $v['invita_mes'] . ' al mes.')) as $x) { $o .= '<li><b>+' . (int) $x[0] . '</b><span>' . $e($x[1]) . '<small>' . $e($x[2]) . '</small></span></li>'; } $o .= '</ul>';
    if ($u) { $l = home_url('/?inv=' . uopt_cod($u)); $o .= '<h2>Tu enlace para invitar</h2><div class="li"><input readonly aria-label="Tu enlace para invitar" value="' . esc_attr($l) . '" onclick="this.select()"><button type="button" onclick="var b=this;navigator.clipboard.writeText(b.previousElementSibling.value).then(function(){b.textContent=\'Copiado\'})">Copiar</button></div>'; }
    $o .= '<h2>Niveles</h2><ol class="ni">'; foreach ($N as $a => $m) { $o .= '<li' . ($u && $a === $niv ? ' class="on"' : '') . '><b>' . $e($a) . '</b><small>desde ' . number_format($m) . ' puntos</small></li>'; } $o .= '</ol>';
    if ($M = uopt_mes()) { $o .= '<h2>Los más activos del mes</h2><ol class="to">'; foreach ($M as $x) { $o .= '<li' . ($x['u'] === $u ? ' class="on"' : '') . '><span>' . $e($x['n']) . '</span><b>' . number_format($x['s']) . '</b></li>'; } $o .= '</ol>'; }
    return $o . '<h2>Reglas claras</h2><ul class="re"><li>Estos puntos marcan tu nivel. No son dinero y no se cambian por dinero.</li><li>No damos puntos por comprar ni por dar clic en enlaces de tiendas.</li><li>El <a href="' . esc_url(home_url('/tiendas-con-cashback/')) . '">cashback</a> es otro programa, con sus propios puntos. No incluye Amazon ni Mercado Libre.</li><li>Una cuenta por persona. Quitamos puntos de cuentas repetidas, comentarios de relleno y robots.</li></ul></div>'
        . '<style>.uopt{max-width:860px;margin:0 auto;padding:26px 20px 60px;color:#12234A;font-size:16px;line-height:1.45}.uopt h1{font-size:32px!important;line-height:1.15!important;margin:0 0 8px!important;letter-spacing:-.02em}.uopt h2{font-size:22px!important;margin:34px 0 12px!important}.uopt .in{font-size:18px;margin:0 0 20px}.uopt small{display:block;font-size:13.500px;color:#5C6883;font-weight:400}.uopt ul,.uopt ol{list-style:none!important;margin:0!important;padding:0!important}.uopt .yo{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;background:#16305F;color:#fff;border-radius:24px;padding:22px}.uopt .yo small{color:#CFDaf5}.uopt .yo b{font-size:21px;line-height:1.2}.uopt .yo p{grid-column:1/-1;margin:0}.uopt .ba{grid-column:1/-1;height:10px;border-radius:9px;background:rgba(255,255,255,.2);overflow:hidden}.uopt .ba i{display:block;height:100%;background:#FFC72E;border-radius:9px}.uopt .ac{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:10px}.uopt .ac li{display:flex;gap:14px;align-items:center;background:#fff;border-radius:18px;padding:14px 16px;margin:0!important}.uopt .ac b{min-width:62px;font-size:21px;color:#1B7A4E}.uopt .li{display:flex;gap:8px}.uopt .li input{flex:1;min-width:0;height:48px;border:1px solid #D5DBE8;border-radius:14px;padding:0 14px;background:#fff}.uopt .li button,.uopt .bt{min-height:48px;padding:0 22px;border:0;border-radius:14px;background:#FFC72E;color:#12234A!important;font-weight:600;display:inline-grid;place-items:center;text-decoration:none!important;cursor:pointer}.uopt .ni li,.uopt .to li{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid #DDE2EE;margin:0!important}.uopt .on{background:#FFF3CF;border-radius:12px}.uopt .re li{padding:0 0 8px 18px;position:relative;margin:0!important}.uopt .re li:before{content:"";position:absolute;left:2px;top:9px;width:6px;height:6px;border-radius:50%;background:#12234A}@media(max-width:520px){.uopt h1{font-size:27px!important}.uopt .yo b{font-size:17px}}</style>';
}
add_action('template_redirect', function () {
    if (get_option('uopt_off') || trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') !== 'gana-puntos' || (get_option('uopt_publico') !== '1' && !current_user_can('manage_options'))) { return; }
    global $wp_query; $wp_query->is_404 = false; status_header(200); nocache_headers(); add_filter('pre_get_document_title', function () { return 'Gana puntos por participar | UltraOfertas'; }, 99); if (get_option('uopt_publico') !== '1') { header('X-Robots-Tag: noindex'); }
    get_header(); echo uopt_pagina(); get_footer(); exit;
}, 4);
add_action('wp_ajax_uopt', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } global $wpdb; wp_send_json(array('ok' => true, 'on' => uopt_on(), 'publico' => get_option('uopt_publico'), 'valores' => uopt_v(), 'dados' => $wpdb->get_results("SELECT ref,COUNT(*) n,SUM(creds) s FROM {$wpdb->prefix}myCRED_log WHERE ref LIKE 'uopt\\_%' GROUP BY ref"), 'mes' => uopt_mes(20))); });
}
