/**
 * UO-DOBLE v1.0.1 (29 dic 2026) · Doble cashback un día a la semana en una tienda popular, de 00:00 a 23:59 hora del centro.
 * Sergio, 29 dic 07:57: «Sí, ármalo así, pero con las tiendas más populares»; 07:58: esa tienda, más visible arriba.
 * NACE APAGADO: opción uodc_on=1 lo enciende (Herramientas > Doble cashback). uodc_off=1 apaga todo, también la vista previa. Vista previa, solo administrador: ?ver_doble=1
 * No toca enlaces, redes, porcentajes ni aprobaciones. El extra se abona aparte (ref cashback_doble), solo si el administrador confirma la compra y ya aprobó el cashback normal.
 * Topes: por persona y promo (uodc_cfg[tope], pesos) y nunca más del 80 % de la comisión que pagó la red, sumando lo normal y el extra.
 * Las páginas viven hasta 1 hora en caché: por eso el calendario viaja en la página y es el navegador quien enseña y quita la promo a su hora.
 */
if (!function_exists('uodc_cfg')) {
function uodc_cfg() { return array_merge(array('primera' => '2027-01-07', 'tope' => 100, 'max' => 80, 'orden' => array('coppel', 'walmart', 'bodega-aurrera', 'sams-club', 'elektra', 'the-home-depot', 'sephora'), 'manual' => array()), (array) get_option('uodc_cfg', array())); }
function uodc_on() { return !get_option('uodc_off') && get_option('uodc_on') && function_exists('uoti_todas') && class_exists('UORec_Soicos'); }
function uodc_prev() { static $r = null; if ($r === null) { $r = !get_option('uodc_off') && isset($_GET['ver_doble']) && function_exists('uoti_todas') && class_exists('UORec_Soicos') && current_user_can('manage_options'); } return $r; }
function uodc_tz() { return new DateTimeZone('America/Mexico_City'); }
/* por qué una tienda no puede entrar; '' = puede. La red y la ruta se leen de la configuración viva */
function uodc_no($k) {
    static $c = array(); if (isset($c[$k])) { return $c[$k]; }
    $x = uoti_todas()['cb'][$k] ?? null; $f = uodc_cfg();
    if (!$x || !$x['id']) { return $c[$k] = 'sin ficha de cashback'; }
    if (preg_match('/^(amazon|mercadolibre|mercado-libre)/', $k)) { return $c[$k] = 'no permite cashback'; }
    if ($x['s']) { return $c[$k] = 'hoy no da cashback'; }
    if ($x['x']) { return $c[$k] = 'su porcentaje es solo para clientes nuevos'; }
    if (!$x['p']) { return $c[$k] = 'paga monto fijo'; }
    if ($k === 'aliexpress' && !get_option('uoacred_ali_ok')) { return $c[$k] = 'su lectura de ventas no está comprobada'; }
    if ((float) UORec_Soicos::opt('soicos_share') * 2 > (float) $f['max']) { return $c[$k] = 'el doble pasa del ' . $f['max'] . ' % de la comisión'; }
    if (function_exists('uoacred_sin_camino') && uoacred_sin_camino($x['id'])) { return $c[$k] = 'su programa está en pausa'; }
    $e = (string) UORec_Soicos::construir_enlace($x['id'], '', 1); if ($e !== '' && !preg_match('/(cbtrkr-1|=u1)(&|$)/', $e)) { return $c[$k] = 'el enlace no lleva al comprador'; }
    if ($e === '' && !(function_exists('uoaw_programa') && uoaw_programa('https://' . $x['w'] . '/'))) { return $c[$k] = 'sin enlace de afiliado'; }
    return $c[$k] = '';
}
function uodc_puede() { return array_values(array_filter(uodc_cfg()['orden'], function ($k) { return uodc_no($k) === ''; })); }
function uodc_arma($d, $k) { $x = uoti_todas()['cb'][$k]; $i = new DateTimeImmutable($d . ' 00:00:00', uodc_tz()); return array('d' => $d, 'k' => $k, 'id' => (int) $x['id'], 'n' => $x['n'], 'u' => $x['u'], 'l' => $x['i'] ?: 'https://www.google.com/s2/favicons?domain=' . $x['w'] . '&sz=128', 'p' => (float) $x['p'], 'ini' => $i->getTimestamp(), 'fin' => $i->modify('+1 day')->getTimestamp(), 't' => (float) uodc_cfg()['tope']); }
/* próximas promos. Con la promo encendida, las de los próximos 8 días quedan fijas: ni la tienda ni el tope cambian después de anunciarse */
function uodc_cal($n = 8) {
    $f = uodc_cfg(); $L = uodc_puede(); $fi = (array) get_option('uodc_fijas', array()); $o = array(); $hoy = time(); $b = DateTimeImmutable::createFromFormat('!Y-m-d', $f['primera'], uodc_tz()); if (!$b) { return array(); } $cam = false;
    for ($i = 0; $i < 520 && count($o) < $n; $i++) {
        $d = $b->modify('+' . ($i * 7) . ' day'); if ($d->getTimestamp() + DAY_IN_SECONDS <= $hoy) { continue; } $q = $d->format('Y-m-d');
        if (isset($fi[$q])) { $o[] = $fi[$q]; continue; }
        $k = $f['manual'][$q] ?? ''; if ($k === '' || uodc_no($k) !== '') { if (!$L) { continue; } $k = $L[$i % count($L)]; }
        $x = uodc_arma($q, $k); if (get_option('uodc_on') && $x['ini'] - $hoy < 8 * DAY_IN_SECONDS) { $fi[$q] = $x; $cam = true; } $o[] = $x;
    }
    if ($cam) { update_option('uodc_fijas', array_slice($fi, -60, null, true), true); } return $o;
}
/* si a media promo la tienda queda en pausa, se deja de enseñar */
function uodc_ver() {
    if (uodc_prev()) { $c = uodc_cal(1); if (!$c) { return array(); } $x = $c[0]; $x['ini'] = time() - 3600; $x['fin'] = time() + 5 * HOUR_IN_SECONDS + 754; $x['v'] = 1; return array($x); }
    return uodc_on() ? array_values(array_filter(uodc_cal(2), function ($x) { return uodc_no($x['k']) === ''; })) : array();
}
function uodc_ahora() { foreach (uodc_on() ? (array) get_option('uodc_fijas', array()) : array() as $x) { if (time() >= $x['ini'] && time() < $x['fin']) { return $x; } } return null; }

/* ── entrada del comprador: queda anotada solo si va con su cuenta, a esa tienda y dentro de las 24 horas ── */
add_action('template_redirect', function () {
    if (empty($_GET['uorec_ir']) || !is_user_logged_in() || !($x = uodc_ahora()) || (int) $_GET['uorec_ir'] !== $x['id']) { return; }
    $u = get_current_user_id(); $a = get_user_meta($u, 'uodc_act', true); $a = is_array($a) ? $a : array(); $p = $a[$x['d']] ?? array(time(), 0); $p[1] = time(); $a[$x['d']] = $p; update_user_meta($u, 'uodc_act', array_slice($a, -30, null, true));
}, -10001);
/* una compra de alguien que entró ese día queda señalada para revisar. Se guarda la fecha que manda la red: el aviso puede llegar después */
add_action('added_post_meta', function ($mid, $id, $k, $v) {
    if ($k !== '_uorec_user_id' || !(int) $v || get_post_type($id) !== 'uorec_conv') { return; }
    if (defined('REST_REQUEST') && REST_REQUEST && !empty($_REQUEST['fecha'])) { update_post_meta($id, '_uodc_fecha', mb_substr(sanitize_text_field(wp_unslash($_REQUEST['fecha'])), 0, 40)); }
    $a = get_user_meta((int) $v, 'uodc_act', true); $fi = (array) get_option('uodc_fijas', array()); $t = time();
    foreach (is_array($a) ? array_reverse($a, true) : array() as $d => $p) { if (isset($fi[$d]) && $t >= $p[0] && $t < $fi[$d]['fin'] + 30 * DAY_IN_SECONDS) { update_post_meta($id, '_uodc_promo', $d); break; } }
}, 10, 4);

/* ── cuentas, en puntos ── */
function uodc_ppp() { return max(.01, (float) uorec_get_option('puntos_por_peso')); }
function uodc_usado($u, $d, $menos = 0) { $s = 0; foreach (get_posts(array('post_type' => 'uorec_conv', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_query' => array(array('key' => '_uorec_user_id', 'value' => $u), array('key' => '_uodc_promo', 'value' => $d)))) as $i) { if ($i !== $menos) { $s += (float) get_post_meta($i, '_uodc_abonado', true); } } return $s; }
function uodc_cuenta($base, $share, $abonado, $usado, $tope, $max) { /* pura: para probarla sin datos */
    if ($base <= 0 || $share <= 0) { return 0.0; } $com = $base * 100 / $share; return max(0.0, floor(min($base, $com * $max / 100 - max($base, $abonado), $tope - $usado) * 100 + 1e-6) / 100);
}
function uodc_bono($id) {
    $g = function ($k) use ($id) { return get_post_meta($id, $k, true); }; $x = ((array) get_option('uodc_fijas', array()))[$g('_uodc_promo')] ?? null; if (!$x) { return 0.0; }
    /* el reparto se saca de la propia compra cuando trae su comisión, por si el 40 % cambió después */
    $c = (float) $g('_uorec_comision_usd') * (float) UORec_Soicos::opt('soicos_tc') * uodc_ppp(); $b = (float) $g('_uorec_puntos'); $s = $c > 0 ? $b * 100 / $c : (float) UORec_Soicos::opt('soicos_share');
    return uodc_cuenta($b, $s, (float) $g('_uorec_puntos_abonados'), uodc_usado((int) $g('_uorec_user_id'), $x['d'], $id), $x['t'] * uodc_ppp(), (float) uodc_cfg()['max']);
}
function uodc_paga($id) {
    if (get_option('uodc_off') || get_post_meta($id, '_uodc_ok', true) !== '1' || !get_post_meta($id, '_uorec_acreditado', true) || !function_exists('mycred_add')) { return 'no toca'; }
    $p = uodc_bono($id); if ($p <= 0) { return 'sin extra'; } if (!add_post_meta($id, '_uodc_abonado', $p, true)) { return 'ya abonado'; }
    $t = uorec_get_option('punto_type'); $m = class_exists('UORec_Eventos') ? (float) UORec_Eventos::multiplicador_vigente('cashback_doble', $t) : 1; $x = get_option('uodc_fijas')[get_post_meta($id, '_uodc_promo', true)];
    if (!mycred_add('cashback_doble', (int) get_post_meta($id, '_uorec_user_id', true), $m > 0 ? round($p / $m, 2) : $p, 'Extra por el día de doble cashback en ' . $x['n'], $id, null, $t)) { delete_post_meta($id, '_uodc_abonado'); return 'no se pudo abonar'; } return 'abonado';
}
function uodc_quita($id) { $p = (float) get_post_meta($id, '_uodc_abonado', true); if ($p <= 0 || !function_exists('mycred_subtract')) { return; } if (mycred_subtract('cashback_doble_revocado', (int) get_post_meta($id, '_uorec_user_id', true), $p, 'Reverso del extra de doble cashback: compra cancelada o devuelta', $id, null, uorec_get_option('punto_type'))) { delete_post_meta($id, '_uodc_abonado'); update_post_meta($id, '_uodc_ok', '0'); } }
add_action('updated_post_meta', function ($m, $id, $k, $v) { if ($k === '_uorec_estado' && $v === 'rechazada' && get_post_meta($id, '_uodc_abonado', true)) { uodc_quita($id); } }, 10, 4);
add_action('add_meta_boxes_uorec_conv', function ($p) {
    if (!get_post_meta($p->ID, '_uodc_promo', true)) { return; }
    add_meta_box('uodc', 'Doble cashback', function ($p) {
        $id = $p->ID; $x = ((array) get_option('uodc_fijas', array()))[get_post_meta($id, '_uodc_promo', true)] ?? null; if (!$x) { return; } $a = (array) get_user_meta((int) get_post_meta($id, '_uorec_user_id', true), 'uodc_act', true); $h = function ($t) { return wp_date('j \d\e F, H:i', $t, uodc_tz()); }; $y = (float) get_post_meta($id, '_uodc_abonado', true); wp_nonce_field('uodc', 'uodc_n');
        echo '<p>Esta persona entró a <b>' . esc_html($x['n']) . '</b> durante la promo' . (isset($a[$x['d']]) ? ' (' . esc_html($h($a[$x['d']][0])) . ', hora del centro)' : '') . '. La red no dice aquí de qué tienda fue la compra: compruébalo en su panel con el número de pedido.</p><p>Fecha que mandó la red: <b>' . esc_html(get_post_meta($id, '_uodc_fecha', true) ?: 'no la mandó') . '</b></p>';
        if ($y > 0) { echo '<p><b>Extra abonado: ' . esc_html(number_format($y, 2)) . ' puntos ($' . esc_html(number_format($y / uodc_ppp(), 2)) . ').</b></p>'; return; }
        $b = uodc_bono($id); echo '<p>Extra que tocaría: <b>' . esc_html(number_format($b, 2)) . ' puntos ($' . esc_html(number_format($b / uodc_ppp(), 2)) . ')</b>, ya con el tope de $' . esc_html($x['t']) . ' por persona.</p><p><label><input type="checkbox" name="uodc_ok" value="1"' . checked(get_post_meta($id, '_uodc_ok', true), '1', false) . '> Comprobé en la red que la compra es de ' . esc_html($x['n']) . ' y se hizo el ' . esc_html(wp_date('j \d\e F', $x['ini'], uodc_tz())) . '</label></p><p class="description">El extra se abona al guardar, solo si el cashback normal ya está aprobado.</p>';
    }, 'uorec_conv', 'normal', 'high');
});
add_action('save_post_uorec_conv', function ($id) {
    if (empty($_POST['uodc_n']) || !wp_verify_nonce($_POST['uodc_n'], 'uodc') || !current_user_can('manage_options') || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || get_post_meta($id, '_uodc_abonado', true)) { return; }
    update_post_meta($id, '_uodc_ok', empty($_POST['uodc_ok']) ? '0' : '1'); uodc_paga($id);
}, 99);

/* ── lo que ve la gente ── */
function uodc_pc($x) { return rtrim(rtrim(number_format($x, 2, '.', ''), '0'), '.') . '%'; }
function uodc_reglas($x) { return array('Entra con tu cuenta y toca «Activar» el día de la promo, antes de que termine.', 'Termina la compra en esa visita y ese mismo día, hora del centro.', 'El extra es igual a tu cashback normal, hasta $' . number_format($x['t']) . ' extra por persona.', 'La tienda confirma la compra en unos ' . (function_exists('uocb_dias') ? uocb_dias($x['id']) : 60) . ' días y puede rechazarla. Sin confirmación no se abona nada.', 'El porcentaje depende del producto; el que ves es el más alto.', 'No cuentan las compras canceladas o devueltas.'); }
function uodc_js() {
    static $y = 0; if ($y++) { return ''; } $L = array(); foreach (uodc_ver() as $x) { $L[] = array('i' => $x['ini'], 'f' => $x['fin'], 'id' => $x['id'], 'n' => $x['n'], 'u' => $x['u'] . (uodc_prev() ? '?ver_doble=1' : ''), 'l' => $x['l'], 'a' => uodc_pc($x['p']), 'b' => uodc_pc($x['p'] * 2), 't' => number_format($x['t']), 'r' => uodc_reglas($x), 'v' => (int) !empty($x['v'])); } if (!$L) { return ''; }
    return '<style>.ba .uodc-s{color:#fff;background:radial-gradient(circle at 92% 46%,#F0562B 0 36%,transparent 36.400%),#CF3A12}.ba .uodc-s strong{font-size:22px;max-width:62%}.ba .uodc-s p{max-width:60%;font-size:14px}.ba .uodc-s em{background:#FFC72E;color:#12234A;white-space:nowrap}.uodc-s .uodc-l{position:absolute;z-index:-1;right:18px;top:34px;width:112px;height:84px;border-radius:20px;background:#fff;display:grid;place-items:center;padding:12px;transform:rotate(4deg);box-shadow:0 10px 22px rgba(80,20,0,.28)}.uodc-s .uodc-l img{max-width:100%;max-height:100%;object-fit:contain}.uodc-s .uodc-x{position:absolute;z-index:-1;right:84px;top:104px;background:#12234A;color:#fff;font-weight:700;font-size:23px;line-height:1;padding:8px 12px;border-radius:13px;transform:rotate(-6deg)}.uodc-s small{position:absolute;right:16px;bottom:12px;font-size:12px;color:#fff}'
        . '.uodc-t{font-variant-numeric:tabular-nums;white-space:nowrap}.uoti-k{min-width:0}.uodc-e{display:block;width:fit-content;max-width:100%;white-space:normal;margin:6px 0 0;padding:4px 9px;border-radius:10px;background:#CF3A12;color:#fff;font-size:13px;line-height:1.3;font-weight:600;font-style:normal;text-align:left}.uoti-k .uodc-e{margin:8px auto 0;text-align:center;background:#CF3A12;color:#fff}.uoti-k.uodc-p>a{box-shadow:0 0 0 2.5px #CF3A12,0 8px 24px rgba(24,40,84,.10)!important}'
        . '.uodc-a{margin:0 0 16px;padding:20px 22px;border-radius:24px;background:#CF3A12;color:#fff;font-size:16px;line-height:1.45}.uodc-a h2{margin:0 0 4px!important;padding:0!important;color:#fff!important;font-size:23px!important;line-height:1.2!important}.uodc-a p{margin:0 0 6px;color:#fff}.uodc-a details{margin-top:10px}.uodc-a summary{color:#fff!important;cursor:pointer;font-weight:600;min-height:44px;display:flex;align-items:center}.uodc-a ul{margin:0;padding:0 0 0 20px}.uodc-a li{margin:0 0 6px;color:#fff}.uodc-v{position:fixed;left:12px;top:12px;z-index:2147483000;background:#12234A;color:#fff;padding:8px 14px;border-radius:14px;font:600 14px/1.3 system-ui}@container bn (max-width:340px){.ba .uodc-s strong{font-size:21px;max-width:58%}.ba .uodc-s p{max-width:54%;font-size:13px}.uodc-s .uodc-l{width:96px;height:72px;right:14px;top:44px}.uodc-s .uodc-x{right:72px;top:102px;font-size:20px}}</style>'
        . '<script data-no-optimize="1" data-cfasync="false">(function(){var L=' . wp_json_encode($L, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . ',D=document;function ya(){var t=Date.now()/1e3;return L.filter(function(x){return t>=x.i&&t<x.f})[0]}function E(s,c,t){var x=D.createElement(s);if(c)x.className=c;if(t!=null)x.textContent=t;return x}function dos(n){return(n<10?"0":"")+n}function falta(x){var s=Math.max(0,Math.floor(x.f-Date.now()/1e3));return dos(Math.floor(s/3600))+":"+dos(Math.floor(s/60)%60)+":"+dos(s%60)}'
        . 'var fin=[],on=0;function reloj(x,pre){var b=E("span","uodc-t",pre+falta(x));b._p=pre;b._x=x;return b}function late(){if(on)return;on=setInterval(function(){[].forEach.call(D.querySelectorAll(".uodc-t"),function(b){b.textContent=b._p+falta(b._x)});if(!ya()){clearInterval(on);on=0;fin.splice(0).forEach(function(f){f()})}},1000)}'
        . 'window.UODC={slide:function(c){var x=ya();if(!x||!c)return;var a=E("a","uodc-s"),l=E("span","uodc-l"),i=E("img"),p=E("p");a.href=x.u;a.append(E("strong","","Doble cashback hoy en "+x.n));p.append("Hasta "+x.b+", antes "+x.a+".",E("br"),reloj(x,"Termina en "));i.src=x.l;i.alt="";i.onerror=function(){l.textContent=x.n};l.append(i);l.setAttribute("aria-hidden","true");var m=E("b","uodc-x","x2");m.setAttribute("aria-hidden","true");a.append(p,E("em","","Activar"),l,m,E("small","","Publicidad"));c.prepend(a);fin.push(function(){a.querySelector("strong").textContent="Terminó el doble cashback en "+x.n;p.textContent="Vuelve la próxima semana con otra tienda.";m.remove()});late()},'
        . 'lista:function(){var x=ya();if(!x)return;[].forEach.call(D.querySelectorAll("[data-ti]"),function(e){if(e.dataset.tf!==x.n||e._d)return;e._d=1;var r=e.dataset.tr,o=E("i","uodc-e","Doble cashback hoy: hasta "+x.b),q=E("i","uodc-e"),s=e.nextSibling,pa=e.parentNode;q.append(reloj(x,"Termina en "));e.dataset.tr=-1;e.classList.add("uodc-p");var d=e.querySelector(".uoti-v");if(d)d.after(o,q);else{var z=e.querySelector("small");z?z.after(o,q):e.append(o,q)}pa.prepend(e);fin.push(function(){o.remove();q.remove();e.classList.remove("uodc-p");e.dataset.tr=r})});late()},'
        . 'ficha:function(id,c){var x=ya();if(!x||x.id!==id||!c)return;var a=E("section","uodc-a"),p=E("p"),d=E("details"),u=E("ul");a.append(E("h2","","Hoy, doble cashback en "+x.n));p.append("Recibes hasta "+x.b+" en lugar de "+x.a+". ",reloj(x,"Termina en "));a.append(p,E("p","","El extra llega hasta $"+x.t+" por persona. Actívalo con tu cuenta antes de comprar."));d.append(E("summary","","Ver condiciones"));x.r.forEach(function(t){u.append(E("li","",t))});d.append(u);a.append(d,E("p","","Publicidad: la tienda nos paga una comisión y te damos una parte."));c.replaceWith(a);fin.push(function(){a.remove()});late()}};if(L[0].v)D.addEventListener("DOMContentLoaded",function(){D.body.append(E("div","uodc-v","Vista previa: solo tú la ves"))})})()</script>';
}
/* listas: va justo antes del código que ordena, para que ya la encuentre en primer lugar */
function uodc_lista($h) { $j = uodc_js(); $i = strpos($h, '<script data-no-optimize="1">(function(){var U=window.UOTI'); return $i === false ? $h : substr($h, 0, $i) . $j . '<script data-no-optimize="1">window.UODC&&UODC.lista()</script>' . substr($h, $i); }
add_filter('do_shortcode_tag', function ($h, $tag) { return $tag === 'uorec_tiendas' && is_string($h) && uodc_ver() ? uodc_lista($h) : $h; }, 55, 2);
add_filter('the_content', function ($h) { return is_page('tiendas-afiliadas') && in_the_loop() && is_main_query() && uodc_ver() ? uodc_lista($h) : $h; }, 100);
add_filter('the_content', function ($h) { if (!is_singular('cbtrkr_shop') || get_the_ID() !== get_queried_object_id() || !in_the_loop() || !uodc_ver()) { return $h; } $a = uodc_js() . '<div id="uodc-f"></div><script data-no-optimize="1">window.UODC&&UODC.ficha(' . (int) get_the_ID() . ',document.getElementById("uodc-f"))</script>'; $i = strpos($h, '<section class="uocc-k uocc-t">'); return $i === false ? $a . $h : substr($h, 0, $i) . $a . substr($h, $i); }, 10000);
add_action('template_redirect', function () {
    if (uodc_prev()) { nocache_headers(); } $r = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); if (!in_array($r, array('', 'm', 'inicio-movil'), true) || !uodc_ver()) { return; }
    ob_start(function ($h) { $m = 'aria-label="Lo más destacado">'; $i = strpos($h, $m); if ($i === false || !($j = uodc_js())) { return $h; } $i += strlen($m); $h = substr($h, 0, $i) . '<script data-no-optimize="1">(function(){var s=document.currentScript,c=s.parentNode;s.remove();window.UODC&&UODC.slide(c)})()</script>' . substr($h, $i); return uodc_lista(str_replace('</head>', $j . '</head>', $h)); });
}, -7);
/* Mi cashback: que cada quien vea en qué promo entró y qué pasó con su extra */
add_filter('do_shortcode_tag', function ($h, $tag) {
    if ($tag !== 'uorec_mi_cashback' || !is_string($h) || !is_user_logged_in() || get_option('uodc_off')) { return $h; } $u = get_current_user_id(); $a = get_user_meta($u, 'uodc_act', true); $fi = (array) get_option('uodc_fijas', array()); if (!is_array($a) || !$a) { return $h; } $o = '';
    foreach (array_reverse($a, true) as $d => $p) { if (!isset($fi[$d])) { continue; } $x = $fi[$d]; $y = uodc_usado($u, $d) / uodc_ppp(); $o .= '<li><b>' . esc_html($x['n']) . ', ' . esc_html(wp_date('j \d\e F', $x['ini'], uodc_tz())) . '</b><br>' . ($y > 0 ? 'Extra abonado: $' . number_format($y, 2) . '.' : 'Si compraste ese día, el extra se suma cuando la tienda confirme tu compra. Hasta $' . number_format($x['t']) . '.') . '</li>'; }
    return $o === '' ? $h : $h . '<section class="uocc-k uocb"><h2>Tus días de doble cashback</h2><ul>' . $o . '</ul></section>';
}, 70, 2);

/* ── textos para los canales: aquí solo se escriben, nada se manda ── */
function uodc_textos($x) {
    $d = wp_date('l j \d\e F', $x['ini'], uodc_tz()); $b = uodc_pc($x['p'] * 2); $a = uodc_pc($x['p']); $u = strtok($x['u'], '?');
    return array('Un día antes' => "Mañana, {$d}, hay doble cashback en {$x['n']}: hasta {$b} en lugar de {$a}.\n\nSolo ese día, de 00:00 a 23:59, hora del centro. El extra llega hasta \$" . number_format($x['t']) . " por persona.\n\nCrea tu cuenta gratis hoy y mañana solo la activas: {$u}\n\nLa tienda confirma cada compra en unas semanas y puede rechazarla. Publicidad.",
        'El mismo día' => "Hoy es doble cashback en {$x['n']}: hasta {$b} en lugar de {$a}.\n\n1. Entra con tu cuenta y toca Activar\n2. Compra en esa misma visita\n3. Cuando la tienda confirme, se abona tu cashback y el extra\n\nTermina hoy a las 23:59, hora del centro. Hasta \$" . number_format($x['t']) . " extra por persona.\n{$u}\n\nLa confirmación tarda semanas y la tienda puede rechazarla. Publicidad.");
}
add_action('admin_menu', function () { add_management_page('Doble cashback', 'Doble cashback', 'manage_options', 'uo-doble', 'uodc_panel'); });
function uodc_panel() {
    if (!current_user_can('manage_options')) { return; } $f = uodc_cfg(); $e = 'esc_html'; $av = '';
    if (!empty($_POST['uodc_g']) && check_admin_referer('uodc_g')) {
        $d = sanitize_text_field(wp_unslash($_POST['primera'] ?? '')); $t = (float) ($_POST['tope'] ?? 0);
        if (get_option('uodc_on') && get_option('uodc_fijas') && ($d !== $f['primera'] || $t !== (float) $f['tope'])) { $av = 'Apaga la promo antes de cambiar la fecha o el tope: ya hay una anunciada.'; }
        elseif (!preg_match('/^\d{4}-\d\d-\d\d$/', $d) || $t < 10 || $t > 1000) { $av = 'Revisa la fecha y el tope (de $10 a $1,000).'; }
        else { $f['primera'] = $d; $f['tope'] = $t; $m = array(); foreach ((array) ($_POST['k'] ?? array()) as $q => $k) { $k = sanitize_title($k); if ($k !== '' && in_array($k, $f['orden'], true) && preg_match('/^\d{4}-\d\d-\d\d$/', $q)) { $m[$q] = $k; } } $f['manual'] = $m; update_option('uodc_cfg', $f, true);
            $on = empty($_POST['on']) ? 0 : 1; if (!$on) { $fi = (array) get_option('uodc_fijas', array()); update_option('uodc_fijas', array_filter($fi, function ($x) { return $x['ini'] <= time(); }), true); } update_option('uodc_on', $on, true); $av = $on ? 'Guardado. La promo está encendida.' : 'Guardado. La promo sigue apagada.'; }
    }
    $c = uodc_cal(8); echo '<div class="wrap"><h1>Doble cashback</h1>' . ($av ? '<div class="notice notice-info"><p>' . $e($av) . '</p></div>' : '') . '<p>Una tienda por semana, de 00:00 a 23:59, hora del centro. El extra sale de la comisión que ya pagó la tienda: entre lo normal y el extra nunca se da más del ' . $e($f['max']) . ' %.</p><p>Ver cómo quedará: ';
    foreach (array('Portada' => '/', 'Tiendas con cashback' => '/tiendas-con-cashback/', 'Tiendas' => '/tiendas-afiliadas/') + ($c ? array('Página de ' . $c[0]['n'] => wp_make_link_relative($c[0]['u'])) : array()) as $n => $u) { echo '<a class="button" target="_blank" href="' . esc_url(home_url($u . '?ver_doble=1')) . '">' . $e($n) . '</a> '; }
    echo '</p><form method="post">'; wp_nonce_field('uodc_g'); echo '<table class="form-table"><tr><th>Primer día</th><td><input type="date" name="primera" value="' . esc_attr($f['primera']) . '"> Después, cada 7 días</td></tr><tr><th>Extra máximo por persona</th><td>$<input type="number" name="tope" min="10" max="1000" step="10" value="' . esc_attr($f['tope']) . '"></td></tr></table><h2>Calendario</h2><table class="widefat striped" style="max-width:760px"><thead><tr><th>Día</th><th>Tienda</th><th>Normal</th><th>Ese día</th></tr></thead><tbody>';
    foreach ($c as $x) { echo '<tr><td>' . $e(wp_date('l j \d\e F', $x['ini'], uodc_tz())) . '</td><td><select name="k[' . esc_attr($x['d']) . ']"><option value="">' . $e($x['n']) . '</option>'; foreach (uodc_puede() as $k) { echo '<option value="' . esc_attr($k) . '"' . selected($f['manual'][$x['d']] ?? '', $k, false) . '>' . $e(uoti_todas()['cb'][$k]['n']) . '</option>'; } echo '</select></td><td>' . $e(uodc_pc($x['p'])) . '</td><td><b>' . $e(uodc_pc($x['p'] * 2)) . '</b></td></tr>'; }
    echo '</tbody></table>'; foreach ($f['orden'] as $k) { if (uodc_no($k) !== '') { echo '<p>Fuera por ahora: ' . $e($k) . ', ' . $e(uodc_no($k)) . '.</p>'; } }
    echo '<p style="margin-top:20px"><label><input type="checkbox" name="on" value="1"' . checked((int) get_option('uodc_on'), 1, false) . '> <b>Encender la promo para todos</b></label></p><p><button class="button button-primary" name="uodc_g" value="1">Guardar</button></p></form>';
    $l = get_posts(array('post_type' => 'uorec_conv', 'post_status' => 'any', 'numberposts' => 50, 'meta_key' => '_uodc_promo')); echo '<h2>Compras por revisar</h2>'; if (!$l) { echo '<p>Todavía no hay.</p>'; } foreach ($l as $p) { $y = (float) get_post_meta($p->ID, '_uodc_abonado', true); echo '<p><a href="' . esc_url(get_edit_post_link($p->ID)) . '">' . $e($p->post_title) . '</a>: ' . ($y ? 'extra abonado, $' . number_format($y / uodc_ppp(), 2) : 'falta comprobar') . '</p>'; }
    if ($c) { echo '<h2>Textos para tus canales</h2><p>No se mandan solos.</p>'; foreach (uodc_textos($c[0]) as $n => $t) { echo '<p><b>' . $e($n) . '</b></p><textarea readonly rows="11" style="width:100%;max-width:760px">' . esc_textarea($t) . '</textarea>'; } } echo '</div>';
}
}
