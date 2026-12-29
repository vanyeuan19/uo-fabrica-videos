/**
 * UO-OPINIONES v1.0 (29 dic 2026) · «¿Te funcionó?» Sí / No en las tiendas de cashback (/shops/x/) y en los cupones.
 * Sergio (29 dic, 10:08 a 10:11): opiniones de usuarios. Hoy solo Sí / No. El comentario se ofrece nada más a quien ya tiene cashback confirmado en esa tienda, y sale hasta que Sergio lo aprueba en Herramientas > Opiniones.
 * Tiendas: responde quien tiene una compra registrada, o quien fue a la tienda con su cuenta hace unos días (se dice aparte). Una respuesta por cuenta y tienda.
 * Cupones: un voto por persona o aparato y cupón, sin robots, se puede cambiar. Los que fallan bajan en la lista (846); nunca se borran solos.
 * Los resúmenes salen desde 5 respuestas reales. Sin opiniones sembradas, sin puntos por opinar, sin estrellas para Google.
 * Apagar: uoop_off=1 (todo) o uoop_cu_off=1 (cupones). Opciones: uoop_minimo (5), uoop_dias (3).
 */
if (!function_exists('uoop_on')) {
function uoop_on() { return !get_option('uoop_off') && function_exists('uocc_on') && uocc_on(); }
function uoop_cu_on() { return !get_option('uoop_off') && !get_option('uoop_cu_off') && function_exists('uocu_lista') && function_exists('uocu_clave'); }
function uoop_t() { return $GLOBALS['wpdb']->prefix . 'uo_opiniones'; }
function uoop_tc() { return $GLOBALS['wpdb']->prefix . 'uo_cupon_votos'; }
function uoop_min() { return max(3, (int) get_option('uoop_minimo', 5)); }
function uoop_monta() {
    if (get_option('uoop_v') === '1') { return; } global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php'; $c = $wpdb->get_charset_collate();
    dbDelta('CREATE TABLE ' . uoop_t() . " (\nid bigint(20) unsigned NOT NULL AUTO_INCREMENT,\ntienda bigint(20) unsigned NOT NULL,\nusuario bigint(20) unsigned NOT NULL,\nvoto tinyint(1) NOT NULL DEFAULT 0,\ncompra tinyint(1) NOT NULL DEFAULT 0,\ntexto varchar(400) NOT NULL DEFAULT '',\nestado varchar(10) NOT NULL DEFAULT '',\nmotivo varchar(160) NOT NULL DEFAULT '',\nreportes text NULL,\ncreada datetime NOT NULL,\ncambiada datetime NOT NULL,\nPRIMARY KEY  (id),\nUNIQUE KEY una (tienda,usuario),\nKEY estado (estado)\n) $c;");
    dbDelta('CREATE TABLE ' . uoop_tc() . " (\nid bigint(20) unsigned NOT NULL AUTO_INCREMENT,\nclave char(32) NOT NULL,\nquien varchar(40) NOT NULL,\nusuario bigint(20) unsigned NOT NULL DEFAULT 0,\nv tinyint(1) NOT NULL DEFAULT 0,\nred char(16) NOT NULL DEFAULT '',\nact int(10) unsigned NOT NULL,\nPRIMARY KEY  (id),\nUNIQUE KEY una (clave,quien),\nKEY red (red,act)\n) $c;"); update_option('uoop_v', '1');
}
add_action('admin_init', 'uoop_monta');
add_action('delete_user', function ($u) { global $wpdb; if (get_option('uoop_v')) { $wpdb->delete(uoop_t(), array('usuario' => (int) $u)); $wpdb->delete(uoop_tc(), array('usuario' => (int) $u)); } });

/* ── tiendas ── */
function uoop_da($id) { $x = uoti_todas()['cb'][get_post_field('post_name', $id)] ?? null; return $x && !$x['s'] ? $x : null; }
/* pagado: cashback ya confirmado ahí. compra: registrada, sin confirmar. visita: fue a la tienda con su cuenta hace unos días. pronto: fue, pero es muy reciente. */
function uoop_puede($u, $id) {
    $x = uoop_da($id); if (!$u || !$x) { return ''; } $n = mb_strtolower($x['n']); $o = array();
    foreach (uocc_compras($u) as $c) { if (mb_strtolower($c['n']) === $n) { $o[$c['e'] === 'aprobada' ? 'pagado' : ($c['e'] === 'rechazada' ? 'visita' : 'compra')] = 1; } }
    foreach (array('pagado', 'compra', 'visita') as $k) { if (isset($o[$k])) { return $k; } } $l = 0; $d = max(0, (int) get_option('uoop_dias', 3)) * DAY_IN_SECONDS;
    foreach (uocb_mias($u) as $a) { if ((int) $a['s'] === (int) $id) { if ($a['t'] <= time() - $d) { return 'visita'; } $l = 1; } } return $l ? 'pronto' : '';
}
function uoop_nombre($u) { $w = get_userdata($u); $n = $w ? trim((string) preg_replace('/@.*/', '', $w->display_name)) : ''; return $n === '' ? 'Miembro' : implode(' ', array_slice(preg_split('/\s+/u', $n), 0, 2)); }
function uoop_mia($u, $id) { global $wpdb; return $u ? $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uoop_t() . ' WHERE usuario=%d AND tienda=%d', $u, $id)) : null; }
/* devuelve el texto limpio, o un aviso para la persona */
function uoop_revisa($t) {
    $t = trim((string) preg_replace('/\s+/u', ' ', wp_strip_all_tags($t))); if ($t === '') { return array('', ''); }
    if (mb_strlen($t) < 8) { return array('', 'Cuéntanos un poco más, con una frase basta.'); } if (mb_strlen($t) > 280) { return array('', 'Es muy largo. Usa hasta 280 letras.'); }
    if (preg_match('~https?:|www\.|\b[a-z0-9\-]{2,}\.(com|mx|net|org|info|io|ly|me|gg|shop|store|link|app|xyz|online|site)\b~iu', $t)) { return array('', 'Quita el enlace: aquí no se pueden poner páginas.'); }
    if (preg_match('/@/u', $t) || preg_match('/(?:\d[\s.\-()]*){7,}/u', $t)) { return array('', 'Quita correos, usuarios, teléfonos y números de pedido. Son datos tuyos.'); }
    $s = strtolower(remove_accents($t)); if (preg_match('/\b(put[oa]s?|puter\w*|pendej\w*|ching\w*|cabron\w*|culer\w*|culos?|verga\w*|mam(on|ones|ada|adas)|pinches?|mierd\w*|joto|jotos|maricon\w*|zorras?|perras?|idiotas?|imbecil\w*|estupid\w*|fuck\w*|shit|bitch)\b/', $s)) { return array('', 'Cambia las groserías y vuelve a enviarlo.'); }
    return array($t, '');
}
function uoop_sal($d) { nocache_headers(); wp_send_json($d); }
function uoop_ajax() {
    if (!uoop_on()) { uoop_sal(array('ok' => 0, 'x' => 'Las opiniones están apagadas por ahora.')); } $u = get_current_user_id(); if (!$u) { uoop_sal(array('ok' => 0, 'x' => 'Entra a tu cuenta para responder.')); }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !wp_verify_nonce((string) ($_POST['n'] ?? ''), 'uoop')) { uoop_sal(array('ok' => 0, 'x' => 'La página lleva mucho abierta. Recárgala e inténtalo otra vez.')); }
    uoop_monta(); global $wpdb; $T = uoop_t(); $id = absint($_POST['s'] ?? 0); $op = sanitize_key($_POST['op'] ?? ''); $ya = current_time('mysql');
    $k = 'uoop_l_' . $u . '_' . wp_date('Ymd'); $q = (int) get_transient($k); if ($q >= 25) { uoop_sal(array('ok' => 0, 'x' => 'Ya hiciste muchos cambios hoy. Sigue mañana.')); } set_transient($k, $q + 1, DAY_IN_SECONDS);
    if ($op === 'reporta') {
        $r = $wpdb->get_row($wpdb->prepare("SELECT * FROM $T WHERE id=%d AND estado='si'", absint($_POST['o'] ?? 0))); if (!$r || (int) $r->usuario === $u) { uoop_sal(array('ok' => 0, 'x' => 'No se pudo reportar.')); }
        $l = array_filter(explode(',', (string) $r->reportes)); if (!in_array((string) $u, $l, true)) { $l[] = (string) $u; $wpdb->update($T, array('reportes' => implode(',', $l)) + (count($l) >= 3 ? array('estado' => 'pend') : array()), array('id' => $r->id)); } uoop_sal(array('ok' => 1));
    }
    if (get_post_type($id) !== 'cbtrkr_shop' || !uoop_da($id)) { uoop_sal(array('ok' => 0, 'x' => 'Esta tienda no recibe opiniones.')); }
    $m = uoop_mia($u, $id);
    if ($op === 'borra') { if ($m) { $wpdb->delete($T, array('id' => $m->id)); } uoop_sal(array('ok' => 1, 'h' => uoop_mio($id))); }
    $p = uoop_puede($u, $id); if (!$m && ($p === '' || $p === 'pronto')) { uoop_sal(array('ok' => 0, 'x' => 'Podrás responder unos días después de ir a la tienda desde tu cuenta.')); }
    if ($op === 'voto') {
        $v = ($_POST['v'] ?? '') === '1' ? 1 : 0; $c = $p === 'compra' || $p === 'pagado' ? 1 : 0;
        $wpdb->query($wpdb->prepare("INSERT INTO $T (tienda,usuario,voto,compra,creada,cambiada) VALUES (%d,%d,%d,%d,%s,%s) ON DUPLICATE KEY UPDATE estado=IF(voto<>VALUES(voto) AND texto<>'','pend',estado),voto=VALUES(voto),compra=VALUES(compra),cambiada=VALUES(cambiada)", $id, $u, $v, $c, $ya, $ya)); uoop_sal(array('ok' => 1, 'h' => uoop_mio($id)));
    }
    if ($op === 'texto' && $m && ($p === 'pagado' || $m->texto !== '')) {
        list($t, $x) = uoop_revisa((string) wp_unslash($_POST['t'] ?? '')); if ($x !== '') { uoop_sal(array('ok' => 0, 'x' => $x)); }
        if ($t !== $m->texto || $m->estado === 'no') { $wpdb->update($T, array('texto' => $t, 'estado' => $t === '' ? '' : 'pend', 'motivo' => '', 'reportes' => '', 'cambiada' => $ya), array('id' => $m->id)); if ($t !== '') { do_action('uomr_nuevo', 'o', (int) $m->id); } } uoop_sal(array('ok' => 1, 'h' => uoop_mio($id)));
    }
    uoop_sal(array('ok' => 0, 'x' => 'No se guardó. Inténtalo otra vez.'));
}
add_action('wp_ajax_uoop', 'uoop_ajax'); add_action('wp_ajax_nopriv_uoop', 'uoop_ajax');

function uoop_cara($si) { return '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">' . ($si ? '<path d="M5 12.500l4.500 4.500L19 7.500"/>' : '<path d="M7 7l10 10M17 7L7 17"/>') . '</svg>'; }
/* la parte de la persona: respuesta y, si ya cobró ahí, comentario */
function uoop_mio($id) {
    $u = get_current_user_id(); $e = 'esc_html'; $n = $e(uoop_da($id)['n']);
    if (!$u) { return '<p>Responde quien ya compró o fue a ' . $n . ' desde su cuenta.</p><a class="bt s" rel="nofollow" href="' . esc_url(uocc_entrar(get_permalink($id))) . '">Entrar a mi cuenta</a>'; }
    $m = uoop_mia($u, $id); $p = uoop_puede($u, $id);
    if (!$m && $p === 'pronto') { return '<p class="na">Hace poco fuiste a ' . $n . '. En unos días podrás contar aquí si te funcionó.</p>'; }
    if (!$m && $p === '') { return '<p class="na">Unos días después de ir a ' . $n . ' desde tu cuenta podrás responder aquí.</p>'; }
    $o = '<div class="vt" role="group" aria-label="¿Te funcionó el cashback de ' . esc_attr($n) . '?">'; foreach (array(1 => 'Sí', 0 => 'No') as $v => $t) { $o .= '<button type="button" data-v="' . $v . '" aria-pressed="' . ($m && (int) $m->voto === $v ? 'true' : 'false') . '">' . uoop_cara($v) . $t . '</button>'; } $o .= '</div>';
    if (!$m) { return $o; } $qt = '<button type="button" class="qt">Borrar mi respuesta</button>';
    if ($p === 'pagado' || $m->texto !== '') {
        $es = array('pend' => 'Tu comentario está en revisión. Mientras tanto solo lo ves tú.', 'si' => 'Tu comentario está publicado.', 'no' => 'Tu comentario no se publicó' . ($m->motivo !== '' ? ': ' . $e($m->motivo) : '') . '. Puedes cambiarlo y enviarlo otra vez.');
        $o .= '<form><label for="uoop-t">' . ($m->texto === '' ? '¿Quieres contar cómo te fue? <span>Es opcional</span>' : 'Tu comentario') . '</label><textarea id="uoop-t" name="t" rows="3" maxlength="280" placeholder="Por ejemplo, cuánto tardó en confirmarse">' . esc_textarea($m->texto) . '</textarea>' . (isset($es[$m->estado]) ? '<p class="st">' . $es[$m->estado] . '</p>' : '') . '<p class="pq">Saldrá con el nombre ' . $e(uoop_nombre($u)) . '. No pongas teléfonos, correos ni números de pedido.</p><div class="ac"><button class="bt s">' . ($m->texto === '' ? 'Enviar comentario' : 'Guardar cambios') . '</button>' . $qt . '</div></form>';
    } else { $o .= '<div class="ac"><span class="gr">Gracias, ya contamos tu respuesta.</span>' . $qt . '</div>'; }
    return $o . (!$m->voto ? '<p class="pq">¿Compraste y no aparece tu cashback? <a href="' . uocc_url('mi-cashback') . '#reclamos">Pide que revisemos tu compra</a>.</p>' : '');
}
function uoop_css() { return '<style>.uoop .re{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap;margin:0 0 6px}.uoop .re b{font-size:32px;line-height:1.1;font-weight:800;letter-spacing:-.02em}.uoop .ba{height:10px;border-radius:5px;background:#F3C9BE;overflow:hidden;margin:0 0 8px}.uoop .ba i{display:block;height:100%;background:#1E7A44}.uoop .mi{background:#F4F6FB;border-radius:20px;padding:18px 16px;margin:16px 0 0}.uoop .mi h3{margin:0 0 12px!important}.uoop .mi>div>:last-child{margin-bottom:0}.uoop .na{margin:0}'
    . '.uoop .vt{display:grid;grid-template-columns:1fr 1fr;gap:10px}.uoop .vt button{display:flex;align-items:center;justify-content:center;gap:8px;min-height:54px;margin:0;padding:8px 10px;border:2px solid #CBD5E8!important;border-radius:18px!important;background:#fff!important;color:var(--t)!important;font:inherit;font-size:17px;font-weight:600;line-height:1.2;letter-spacing:0;text-transform:none;box-shadow:none;cursor:pointer}.uoop .vt svg{flex:none}.uoop .vt [data-v="1"] svg{color:#1E7A44}.uoop .vt [data-v="0"] svg{color:#B5371B}.uoop .vt [aria-pressed=true]{border-color:var(--t)!important;background:var(--t)!important;color:#fff!important}.uoop .vt [aria-pressed=true] svg{color:#FFC72E!important}'
    . '.uoop form{margin:18px 0 0}.uoop form label{margin:0 0 8px}.uoop form label span{font-weight:400;color:var(--s)}.uoop textarea{display:block;width:100%!important;min-height:92px;margin:0!important;padding:12px 14px!important;border:1px solid #9FACC6!important;border-radius:14px!important;background:#fff!important;color:var(--t)!important;font:inherit!important;font-size:16px!important;resize:vertical}.uoop .st{margin:10px 0 0;font-weight:600}.uoop .ac{display:flex;flex-wrap:wrap;align-items:center;gap:2px 14px;margin:12px 0 0}.uoop .gr{font-weight:600}.uoop form .bt.s{background:var(--am)}.uoop .qt,.uoop .rp{min-height:44px;margin:0;padding:0;border:0!important;background:none!important;box-shadow:none!important;color:var(--s)!important;font:inherit;font-size:15px;font-weight:400;letter-spacing:0;text-transform:none;text-decoration:underline;text-underline-offset:4px;cursor:pointer}.uoop .er{margin:10px 0 0;font-weight:600;color:#8A220A}.uoop .er.g{color:var(--s)}.uoop .er:empty{display:none}'
    . '.uoop-l{list-style:none!important;margin:18px 0 0!important;padding:0!important}.uoop-l li{margin:0!important;padding:16px 0 6px!important;border-top:1px solid #E4E9F3;list-style:none!important}.uoop-l li:before{content:none!important}.uoop-l .n{display:flex;flex-wrap:wrap;align-items:center;gap:4px 10px}.uoop-l .n b{font-weight:700!important}.uoop-l p{margin:6px 0 0;overflow-wrap:anywhere}.uoop-l .f{display:flex;align-items:center;justify-content:space-between;gap:10px;min-height:44px;color:var(--s);font-size:14px}@media(min-width:900px){.uoop .vt{max-width:460px}}</style>'; }
function uoop_seccion($id) {
    global $wpdb; $x = uoop_da($id); if (!$x) { return ''; } uoop_monta(); $T = uoop_t(); $e = 'esc_html'; $u = get_current_user_id();
    $r = $wpdb->get_row($wpdb->prepare("SELECT COUNT(*) n,COALESCE(SUM(voto),0) s,COALESCE(SUM(compra),0) c FROM $T WHERE tienda=%d", $id)); $n = (int) $r->n; $c = (int) $r->c;
    $o = uoop_css() . '<section class="uocc-k uoop" id="opiniones" data-s="' . (int) $id . '"' . ($u ? ' data-n="' . wp_create_nonce('uoop') . '"' : '') . '><h2>Cómo les fue con ' . $e($x['n']) . '</h2>';
    if ($n >= uoop_min()) { $o .= '<div class="re"><b>A ' . (int) $r->s . ' de ' . $n . '</b><span>les funcionó el cashback</span></div><div class="ba" aria-hidden="true"><i style="width:' . round($r->s * 100 / $n) . '%"></i></div><p class="pq" style="margin:0">' . ($c === $n ? 'Todas las respuestas son de personas con una compra registrada.' : ($c ? $c . ' con una compra registrada aquí; las demás fueron a la tienda desde su cuenta.' : 'Respuestas de personas que fueron a la tienda desde su cuenta.')) . '</p>'; }
    else { $o .= '<p style="margin:0">' . ($n ? 'Todavía son pocas respuestas para darte un resumen. La tuya ayuda.' : 'Sé el primero en contar cómo te fue.') . '</p>'; }
    $o .= '<div class="mi"><h3>¿Te funcionó?</h3><div>' . uoop_mio($id) . '</div><p class="er" role="status"></p></div>';
    $l = $wpdb->get_results($wpdb->prepare("SELECT * FROM $T WHERE tienda=%d AND estado='si' AND texto<>'' ORDER BY cambiada DESC LIMIT 40", $id));
    if ($l) { $li = function ($q) use ($e, $u) { return '<li><div class="n"><b>' . $e(uoop_nombre($q->usuario)) . '</b><span class="es' . ($q->voto ? ' a' : ' r') . '">' . ($q->voto ? 'Le funcionó' : 'No le funcionó') . '</span></div><p>' . $e($q->texto) . '</p><div class="f"><span>' . ($q->compra ? 'Compró con cashback' : 'Fue a la tienda desde su cuenta') . ', ' . $e(uocc_fecha((int) get_gmt_from_date($q->cambiada, 'U'), true)) . '</span>' . ($u && $u !== (int) $q->usuario ? '<button type="button" class="rp" data-o="' . (int) $q->id . '">Reportar</button>' : '') . '</div></li>'; };
        $o .= '<ul class="uoop-l">' . implode('', array_map($li, array_slice($l, 0, 5))) . '</ul>' . (count($l) > 5 ? '<details><summary>Ver más comentarios</summary><ul class="uoop-l" style="margin:0!important">' . implode('', array_map($li, array_slice($l, 5))) . '</ul></details>' : ''); }
    if ($u) { $o .= '<script data-no-optimize="1">(function(){var S=document.getElementById("opiniones"),M=S.querySelector(".mi>div"),E=S.querySelector(".er"),b=0;function va(d,f){if(b)return;b=1;E.textContent="Guardando…";E.classList.add("g");d.action="uoop";d.n=S.dataset.n;d.s=S.dataset.s;fetch("/wp-admin/admin-ajax.php",{method:"POST",credentials:"same-origin",body:new URLSearchParams(d)}).then(function(r){return r.json()}).then(function(j){b=0;E.textContent="";E.classList.remove("g");if(!j.ok){E.textContent=j.x;return}f(j)}).catch(function(){b=0;E.classList.remove("g");E.textContent="No se guardó. Revisa tu conexión e inténtalo otra vez."})}function pon(j){M.innerHTML=j.h}S.addEventListener("click",function(e){var v=e.target.closest("[data-v]"),r=e.target.closest(".rp"),q=e.target.closest(".qt");if(v)va({op:"voto",v:v.dataset.v},pon);else if(r)va({op:"reporta",o:r.dataset.o},function(){r.textContent="Reportado";r.disabled=true});else if(q){if(q.dataset.y)va({op:"borra"},pon);else{q.dataset.y=1;q.textContent="Toca otra vez para borrar"}}});S.addEventListener("submit",function(e){e.preventDefault();va({op:"texto",t:e.target.t.value},pon)})})()</script>'; }
    return $o . '</section>';
}
add_filter('the_content', function ($c) {
    if (!uoop_on() || !is_singular('cbtrkr_shop') || get_the_ID() !== get_queried_object_id() || !in_the_loop()) { return $c; }
    $m = '<section class="uocc-k"><h2>Más tiendas con cashback</h2>'; $i = strpos($c, $m); if ($i !== false) { $c = substr($c, 0, $i) . uoop_seccion(get_the_ID()) . substr($c, $i); }
    if (uoop_cu_on() && strpos($c, 'data-uocc-c=') !== false) { /* cupones de la ficha: se les pone su clave */
        $n = sanitize_title(uoti_todas()['cb'][get_post_field('post_name', get_the_ID())]['n'] ?? ''); $K = array(); foreach (uocu_lista() as $x) { if ($x['codigo'] !== '' && sanitize_title($x['tienda']) === $n) { $K[mb_strtoupper($x['codigo'])] = uocu_clave($x); } } $h = 0;
        $c = (string) preg_replace_callback('/(<button type="button" data-uocc-c="([^"]+)")/', function ($q) use ($K, &$h) { $k = $K[mb_strtoupper(html_entity_decode($q[2], ENT_QUOTES))] ?? ''; if ($k === '') { return $q[1]; } $h = 1; return $q[1] . ' data-ku-k="' . $k . '"'; }, $c); if ($h) { $c .= uoop_cu_js(); }
    } return $c;
}, 10000);

/* ── cupones ── */
/* votos de los últimos 60 días: clave => [sí, no] */
function uoop_cu_votos() { static $r = null; if ($r !== null) { return $r; } $r = array(); if (get_option('uoop_v') !== '1') { return $r; } global $wpdb; foreach ((array) $wpdb->get_results($wpdb->prepare('SELECT clave,SUM(v=1) s,SUM(v=-1) n FROM ' . uoop_tc() . ' WHERE act>%d AND v<>0 GROUP BY clave', time() - 60 * DAY_IN_SECONDS)) as $f) { $r[$f->clave] = array((int) $f->s, (int) $f->n); } return $r; }
function uoop_cu_falla($q) { return $q && $q[0] + $q[1] >= uoop_min() && $q[1] >= 0.6 * ($q[0] + $q[1]); }
/* 846 la llama al armar la lista: los que fallan van al final, en el mismo orden en que estaban */
add_filter('uocu_orden', function ($l) { if (!uoop_cu_on()) { return $l; } $V = uoop_cu_votos(); if (!$V) { return $l; } $a = array(); $b = array(); foreach ($l as $x) { if (uoop_cu_falla($V[uocu_clave($x)] ?? null)) { $x['falla'] = 1; $b[] = $x; } else { $a[] = $x; } } return array_merge($a, $b); });
function uoop_cu_guarda() { global $wpdb; $u = wp_upload_dir(); $d = $u['basedir'] . '/opiniones'; if (!wp_mkdir_p($d)) { return false; } $m = array(); foreach ((array) $wpdb->get_results($wpdb->prepare('SELECT clave,SUM(v=1) s,SUM(v=-1) n FROM ' . uoop_tc() . ' WHERE act>%d AND v<>0 GROUP BY clave HAVING s+n>=%d', time() - 60 * DAY_IN_SECONDS, uoop_min())) as $f) { $m[$f->clave] = array((int) $f->s, (int) $f->n); } $f = $d . '/c.json'; return @file_put_contents($f . '.tmp', wp_json_encode((object) $m)) !== false && @rename($f . '.tmp', $f); }
function uoop_cu_vota() {
    $no = function ($x) { uoop_sal(array('ok' => 0, 'x' => $x)); };
    if (!uoop_cu_on() || !function_exists('uorug_quien') || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_SERVER['HTTP_X_UO_CUPON'] ?? '') !== '1' || (function_exists('uoclic_robot') && uoclic_robot('voto'))) { $no('No se pudo guardar.'); }
    $k = (string) ($_POST['k'] ?? ''); $hay = 0; if (preg_match('/^[a-f0-9]{32}$/', $k)) { foreach (uocu_lista() as $x) { if (uocu_clave($x) === $k) { $hay = 1; break; } } } if (!$hay) { $no('Este cupón ya no está.'); }
    uoop_monta(); global $wpdb; $T = uoop_tc(); $v = (int) ($_POST['v'] ?? 0); $v = $v > 0 ? 1 : ($v < 0 ? -1 : 0); $q = uorug_quien(true); $u = get_current_user_id(); $red = uorug_red(); $h = time();
    $cu = function () use ($wpdb, $T, $k) { $r = $wpdb->get_row($wpdb->prepare("SELECT COALESCE(SUM(v=1),0) s,COALESCE(SUM(v=-1),0) n FROM $T WHERE clave=%s AND act>%d", $k, time() - 60 * DAY_IN_SECONDS)); return array((int) $r->s, (int) $r->n); }; $an = uoop_cu_falla($cu());
    $f = $wpdb->get_row($wpdb->prepare("SELECT id,v FROM $T WHERE clave=%s AND quien=%s", $k, $q));
    if ($f) { if ((int) $f->v !== $v) { $wpdb->update($T, array('v' => $v, 'act' => $h), array('id' => $f->id)); } }
    else {
        if ((int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $T WHERE red=%s AND act>%d", $red, $h - DAY_IN_SECONDS)) >= 40) { $no('Llegaste al límite de respuestas de hoy.'); }
        if ((int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $T WHERE red=%s AND clave=%s", $red, $k)) >= 3) { $no('Ya hay varias respuestas desde esta conexión.'); }
        if ($v) { $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $T (clave,quien,usuario,v,red,act) VALUES (%s,%s,%d,%d,%s,%d)", $k, $q, $u, $v, $red, $h)); }
    }
    $r = $cu(); uoop_cu_guarda(); if ($an !== uoop_cu_falla($r)) { delete_transient('uocu_l'); } uoop_sal(array('ok' => 1, 'v' => $v, 'c' => $r[0] + $r[1] >= uoop_min() ? $r : null));
}
add_action('wp_ajax_uoop_cu', 'uoop_cu_vota'); add_action('wp_ajax_nopriv_uoop_cu', 'uoop_cu_vota');
/* pregunta en la hoja del cupón y en la ficha de la tienda; cifras desde un archivo fijo, para que la copia guardada de la página no estorbe */
function uoop_cu_js() {
    static $y = 0; if ($y++ || !uoop_cu_on()) { return ''; }
    return '<style>.kuv{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:8px;margin:14px 0 6px;color:#12234A;font-size:16px;font-weight:600;line-height:1.3}.kuv button{display:flex!important;align-items:center;gap:6px;width:auto!important;max-width:none!important;min-height:44px!important;margin:0!important;padding:0 16px!important;border:2px solid #CBD5E8!important;border-radius:22px!important;background:#fff!important;color:#12234A!important;font:inherit!important;font-size:16px!important;letter-spacing:0!important;text-transform:none!important;box-shadow:none!important;cursor:pointer}.kuv button svg{flex:none;width:18px;height:18px;fill:none;stroke-width:2.6}.kuv [data-w="1"] svg{color:#1E7A44}.kuv [data-w="-1"] svg{color:#B5371B}.kuv button[aria-pressed=true]{background:#12234A!important;border-color:#12234A!important;color:#fff!important}.kuv button[aria-pressed=true] svg{color:#FFC72E}.kuv button:focus-visible{outline:3px solid #3D6BE5;outline-offset:2px}.kuv small{flex-basis:100%;font-size:14px!important;font-weight:400;color:#55617C!important}.kuv small:empty{display:none!important}.kuv+.r{margin-top:12px!important}li .kuv{grid-column:1/-1;justify-content:flex-start;gap:6px;margin:4px 0 0}li .kuv button{padding:0 12px!important}li .kuv span{font-size:15px}.ucu .tk .m .kur{color:#1E6B3C;font-weight:600}.ucu .tk .m .kur.no{color:#8A220A}</style>'
    . '<script data-no-optimize="1">(function(){var D=document,C={},V={},LK="uoop_cu";try{V=JSON.parse(localStorage.getItem(LK))||{}}catch(e){}function T(c,l){if(!c)return"";var n=c[0]+c[1];return c[1]>=.6*n?(l?"A "+c[1]+" de "+n+" no les funcionó":"Falló a "+c[1]+" de "+n):(l?"A "+c[0]+" de "+n+" les funcionó":"Funcionó a "+c[0]+" de "+n)}'
    . 'function K(){var d=D.createElement("div");d.className="kuv";d.innerHTML=\'<span>¿Te funcionó?</span><button type="button" data-w="1" aria-pressed="false">' . uoop_cara(1) . 'Sí</button><button type="button" data-w="-1" aria-pressed="false">' . uoop_cara(0) . 'No</button><small role="status"></small>\';return d}'
    . 'function pon(d,k,m){d.dataset.k=k;d.querySelectorAll("button").forEach(function(b){b.setAttribute("aria-pressed",V[k]==b.dataset.w)});d.querySelector("small").textContent=m||T(C[k],1)}'
    . 'function sello(){D.querySelectorAll(".tk[data-ku-k]").forEach(function(b){var c=C[b.dataset.kuK],m=b.querySelector(".m"),s=m.querySelector(".kur");if(!c){if(s)s.remove();return}if(!s){s=D.createElement("small");m.insertBefore(s,m.lastElementChild)}s.className="kur"+(c[1]>=.6*(c[0]+c[1])?" no":"");s.textContent=T(c)})}'
    . 'function va(d,w){if(d.dataset.b)return;var k=d.dataset.k,v=V[k]==w?0:+w;d.dataset.b=1;d.querySelector("small").textContent="Guardando…";fetch("/wp-admin/admin-ajax.php",{method:"POST",credentials:"same-origin",headers:{"X-UO-Cupon":"1"},body:new URLSearchParams({action:"uoop_cu",k:k,v:v})}).then(function(r){return r.json()}).then(function(j){delete d.dataset.b;if(!j.ok){d.querySelector("small").textContent=j.x;return}if(j.v)V[k]=j.v;else delete V[k];try{localStorage.setItem(LK,JSON.stringify(V))}catch(e){}if(j.c)C[k]=j.c;else delete C[k];if(d.dataset.k===k)pon(d,k,j.v?"Gracias. "+(T(C[k],1)||"Tu respuesta ayuda a los demás."):"");sello()}).catch(function(){delete d.dataset.b;d.querySelector("small").textContent="No se guardó. Inténtalo otra vez."})}'
    . 'D.addEventListener("click",function(e){var w=e.target.closest(".kuv button"),t=e.target.closest(".tk[data-ku-k]");if(w){e.stopPropagation();va(w.closest(".kuv"),w.dataset.w);return}if(t){var d=t.closest(".ucu").querySelector("dialog"),q=d.querySelector(".kuv");if(!q){q=K();d.insertBefore(q,d.querySelector(".r"))}pon(q,t.dataset.kuK)}});'
    . 'function li(){D.querySelectorAll("button[data-uocc-c][data-ku-k]").forEach(function(b){var l=b.closest("li"),q=l.querySelector(".kuv");if(!q){q=K();l.appendChild(q)}pon(q,b.dataset.kuK)})}function ini(){li();fetch("/wp-content/uploads/opiniones/c.json?"+Math.floor(Date.now()/3e5)).then(function(r){return r.ok?r.json():{}}).then(function(j){C=j||{};sello();li()}).catch(function(){})}if(D.readyState==="loading")D.addEventListener("DOMContentLoaded",ini);else ini()})()</script>';
}

/* ── panel ── */
function uoop_faltan() { global $wpdb; return get_option('uoop_v') ? (int) $wpdb->get_var('SELECT COUNT(*) FROM ' . uoop_t() . " WHERE estado='pend' OR (estado='si' AND reportes<>'')") : 0; }
add_action('admin_menu', function () { $n = uoop_faltan(); add_management_page('Opiniones', 'Opiniones' . ($n ? ' <span class="awaiting-mod">' . $n . '</span>' : ''), 'manage_options', 'uo-opiniones', 'uoop_panel'); });
add_action('admin_post_uoop', function () {
    if (!current_user_can('manage_options')) { wp_die('Sin permiso', 403); } check_admin_referer('uoop_p'); global $wpdb; $id = absint($_POST['id'] ?? 0); $h = sanitize_key($_POST['h'] ?? '');
    if ($h === 'si') { $wpdb->update(uoop_t(), array('estado' => 'si', 'motivo' => '', 'reportes' => ''), array('id' => $id)); } elseif ($h === 'no') { $wpdb->update(uoop_t(), array('estado' => 'no', 'motivo' => mb_substr(sanitize_text_field(wp_unslash($_POST['m'] ?? '')), 0, 150), 'reportes' => ''), array('id' => $id)); }
    wp_safe_redirect(admin_url('tools.php?page=uo-opiniones&listo=1')); exit;
});
function uoop_panel() {
    global $wpdb; uoop_monta(); $T = uoop_t(); $e = 'esc_html';
    echo '<div class="wrap" style="max-width:820px"><h1>Opiniones</h1>' . (isset($_GET['listo']) ? '<div class="notice notice-success"><p>Guardado. A quien no ha entrado a su cuenta puede tardarle hasta una hora en verse.</p></div>' : '') . '<p>Los comentarios solo los puede escribir quien ya tiene cashback confirmado en esa tienda. Aprueba también las quejas si son respetuosas. Rechaza insultos, datos personales y anuncios.</p>';
    foreach (array('Comentarios por revisar' => "estado='pend' OR (estado='si' AND reportes<>'')", 'Comentarios publicados' => "estado='si' AND (reportes='' OR reportes IS NULL)", 'Comentarios rechazados' => "estado='no'") as $t => $w) {
        $l = $wpdb->get_results("SELECT * FROM $T WHERE $w ORDER BY cambiada DESC LIMIT 60"); echo '<h2>' . $t . ' (' . count($l) . ')</h2>'; if (!$l) { echo '<p>No hay ninguno.</p>'; }
        foreach ($l as $q) { $rp = count(array_filter(explode(',', (string) $q->reportes))); $bt = function ($h, $x, $c) { return '<button class="button ' . $c . '" name="h" value="' . $h . '" style="min-height:40px">' . $x . '</button> '; };
            echo '<div style="background:#fff;border-radius:12px;padding:14px 16px;margin:0 0 12px"><strong>' . $e(get_the_title($q->tienda)) . '</strong>: ' . ($q->voto ? 'sí le funcionó' : 'no le funcionó') . ($q->compra ? ', con compra registrada' : '') . ($rp ? '. <strong style="color:#b32d2e">' . $rp . ' reporte' . ($rp > 1 ? 's' : '') . '</strong>' : '') . '<p style="font-size:15px;margin:8px 0">' . $e($q->texto) . '</p><p style="margin:0 0 10px;color:#50575e">' . $e(uoop_nombre($q->usuario)) . ', ' . $e($q->cambiada) . ($q->motivo !== '' ? '. Motivo: ' . $e($q->motivo) : '') . '</p><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' . wp_nonce_field('uoop_p', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uoop"><input type="hidden" name="id" value="' . (int) $q->id . '">' . ($q->estado !== 'si' || $rp ? $bt('si', $rp ? 'Está bien, dejarlo' : 'Aprobar', 'button-primary') : '') . ($q->estado !== 'no' ? '<input type="text" name="m" maxlength="150" placeholder="Motivo (lo ve la persona)" style="min-height:40px"> ' . $bt('no', $q->estado === 'si' ? 'Quitar' : 'Rechazar', '') : '') . '</form></div>'; }
    }
    $ta = function ($h, $f) use ($e) { echo '<h2>' . $h . '</h2>'; if (!$f) { echo '<p>Todavía no hay respuestas.</p>'; return; } echo '<table class="widefat striped"><thead><tr><th>Nombre</th><th>Sí</th><th>No</th></tr></thead><tbody>'; foreach ($f as $x) { echo '<tr><td>' . $e($x[0]) . '</td><td>' . (int) $x[1] . '</td><td>' . (int) $x[2] . '</td></tr>'; } echo '</tbody></table>'; };
    $f = array(); foreach ((array) $wpdb->get_results("SELECT tienda,SUM(voto=1) s,SUM(voto=0) n FROM $T GROUP BY tienda ORDER BY COUNT(*) DESC LIMIT 60") as $x) { $f[] = array(get_the_title($x->tienda), $x->s, $x->n); } $ta('Tiendas: ¿te funcionó?', $f);
    $f = array(); $V = uoop_cu_votos(); if ($V && uoop_cu_on()) { foreach (uocu_lista() as $x) { $q = $V[uocu_clave($x)] ?? null; if ($q) { $f[] = array($x['tienda'] . ', ' . $x['titulo'] . ($x['codigo'] !== '' ? ' (' . $x['codigo'] . ')' : '') . (uoop_cu_falla($q) ? ': está fallando, bajó al final' : ''), $q[0], $q[1]); } } } usort($f, function ($a, $b) { return $b[2] <=> $a[2]; }); $ta('Cupones: ¿te funcionó? (últimos 60 días)', array_slice($f, 0, 80)); echo '</div>';
}
}
