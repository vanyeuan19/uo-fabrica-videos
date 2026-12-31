/**
 * UO-TIENDAS-ORDEN v1.0.2 (27 dic 2026) · Populares primero, orden, filtros, buscador y favoritas en las listas de tiendas y cashback.
 * Dónde: portada (Cashback y Explorar > Tiendas), /tiendas-con-cashback/, /tiendas-afiliadas/ y /cashback/. /shops/ pasa a /tiendas-con-cashback/.
 * No cambia porcentajes, enlaces ni clics: solo lee. Apagar: uoti_off=1
 * Popular = lista corta de tiendas conocidas en México que están en nuestros programas y, después, las que más abre la gente aquí (tekq_uo_clics, 90 días).
 */
if (!function_exists('uoti_on')) {
function uoti_on() { return !get_option('uoti_off'); }
function uoti_fijas() { return array('amazon', 'mercadolibre', 'walmart', 'aliexpress', 'bodega-aurrera', 'shein', 'coppel', 'sams-club', 'elektra', 'the-home-depot', 'sephora'); }
function uoti_cats() { return array('Supermercados', 'De todo en línea', 'Departamentales', 'Moda', 'Deportes', 'Tecnología', 'Salud y belleza', 'Hogar y herramientas', 'Viajes', 'Regalos y diversión', 'Comida y bebidas', 'Papelería y libros', 'Mascotas', 'Servicios'); }
function uoti_key($s) { $a = array('amazon_' => 'amazon', 'sephora-mexico' => 'sephora', 'home-depot' => 'the-home-depot'); return $a[$s] ?? $s; }
/* categoría de las tiendas que no están en la lista de cashback (las demás la toman de su ficha) */
function uoti_cat_ds($k) {
    static $m = null; if ($m === null) { $m = array(); foreach (array('De todo en línea' => 'amazon mercadolibre ebay', 'Departamentales' => 'liverpool', 'Supermercados' => 'waldos', 'Tecnología' => 'apple-mexico att best-buy-mexico gopro honor intercompras macstore movistar panasonic pcel radioshack steren telcel xiaomi-mexico',
        'Salud y belleza' => 'arome-mexico beauty-creations-mexico fragancenet iherb-com laroche mac-cosmetics sally-beauty vichy yves-roche', 'Deportes' => 'innovasport marti puma taf-mexico', 'Moda' => 'zara') as $c => $l) { foreach (explode(' ', $l) as $s) { $m[$s] = $c; } } }
    return $m[$k] ?? '';
}
function uoti_clics() {
    $r = get_transient('uoti_clics'); if (is_array($r)) { return $r; } global $wpdb; $p = $wpdb->prefix; $r = array(); $er = $wpdb->suppress_errors(true);
    foreach ((array) $wpdb->get_results("SELECT p.post_name k,COUNT(DISTINCT c.visitante) v FROM {$p}uo_clics c JOIN {$p}posts p ON p.ID=c.post_id AND p.post_type='cbtrkr_shop' WHERE c.dia>=CURDATE()-INTERVAL 90 DAY GROUP BY p.post_name") as $x) { $r[$x->k] = (int) $x->v; }
    foreach ((array) $wpdb->get_results("SELECT t.slug k,COUNT(DISTINCT c.visitante) v FROM {$p}uo_clics c JOIN {$p}term_relationships r ON r.object_id=c.post_id JOIN {$p}term_taxonomy x ON x.term_taxonomy_id=r.term_taxonomy_id AND x.taxonomy='dealstore' JOIN {$p}terms t ON t.term_id=x.term_id WHERE c.dia>=CURDATE()-INTERVAL 90 DAY GROUP BY t.slug") as $x) { $k = uoti_key($x->k); $r[$k] = ($r[$k] ?? 0) + (int) $x->v; }
    $wpdb->suppress_errors($er); set_transient('uoti_clics', $r, 12 * HOUR_IN_SECONDS); return $r;
}
/* todas las tiendas en una sola forma: k n u c p m s x(solo nuevos) d(fecha) i(logo) w(dominio) of(ofertas) r(lugar) */
function uoti_todas() {
    static $o = null; if ($o !== null) { return $o; } $o = array('cb' => array(), 'ti' => array()); $tx = function ($v) { return html_entity_decode((string) $v, ENT_QUOTES, 'UTF-8'); };
    $ds = array(); foreach ((array) get_terms(array('taxonomy' => 'dealstore', 'hide_empty' => false)) as $t) { if (!is_object($t) || strpos($t->slug, 'ultraofertas') === 0) { continue; } $u = get_term_link($t); if (is_string($u)) { $ds[uoti_key($t->slug)] = array('n' => $tx($t->name), 'u' => $u, 'i' => (string) get_term_meta($t->term_id, 'brandimage', true), 'of' => (int) $t->count); } }
    foreach (get_posts(array('post_type' => 'cbtrkr_shop', 'post_status' => 'publish', 'numberposts' => -1)) as $p) {
        $m = (string) get_post_meta($p->ID, '_cbtrkr_shop_cashback', true); $pc = preg_match('/([\d.]+)\s*%/', $m, $x) ? (float) $x[1] : 0; $mo = !$pc && preg_match('/(Hasta )?\$\s*([\d,]+)/i', $m, $x) ? trim(($x[1] !== '' ? 'hasta ' : '') . '$' . $x[2]) : '';
        $c = wp_get_post_terms($p->ID, 'uorec_tienda_cat', array('fields' => 'names')); $k = $p->post_name;
        $o['cb'][$k] = array('k' => $k, 'id' => $p->ID, 'n' => $tx($p->post_title), 'u' => get_permalink($p), 'c' => is_array($c) && $c ? $tx($c[0]) : '', 'p' => $pc, 'm' => $mo, 's' => !$pc && $mo === '', 'x' => stripos($m, 'clientes nuevos') !== false, 'd' => substr($p->post_date, 0, 10), 'i' => $ds[$k]['i'] ?? '', 'w' => preg_replace('/[^a-z0-9.\-]/i', '', (string) get_post_meta($p->ID, '_cbtrkr_shop_domain', true)), 'of' => 0);
    }
    foreach ($ds as $k => $x) { $b = $o['cb'][$k] ?? null; $o['ti'][$k] = array('k' => $k, 'id' => $b['id'] ?? 0, 'n' => $b['n'] ?? $x['n'], 'u' => $x['u'], 'c' => $b['c'] ?? uoti_cat_ds($k), 'p' => $b['p'] ?? 0, 'm' => $b['m'] ?? '', 's' => $b['s'] ?? true, 'x' => $b['x'] ?? false, 'd' => '', 'i' => $x['i'], 'w' => $b['w'] ?? '', 'of' => $x['of']); }
    /* Amazon y Mercado Libre no permiten cashback: salen en la lista, siempre dichas como «Sin cashback» */
    foreach (array('amazon', 'mercadolibre') as $k) { if (isset($o['ti'][$k])) { $o['cb'][$k] = array('s' => true, 'p' => 0, 'm' => '', 'id' => 0, 'x' => false, 'fijo' => 1) + $o['ti'][$k]; } }
    $f = array_flip(uoti_fijas()); $cl = uoti_clics();
    foreach ($o as $g => $l) { uasort($l, function ($a, $b) use ($f, $cl) { $z = function ($x) use ($f, $cl) { return array(isset($f[$x['k']]) ? 0 : ($x['c'] === 'Servicios' ? 2 : 1), $f[$x['k']] ?? 0, -($cl[$x['k']] ?? 0), $x['s'] ? 1 : 0, $x['of'] ? 0 : 1, mb_strtolower(remove_accents($x['n']))); }; return $z($a) <=> $z($b); }); $r = 0; foreach ($l as $k => $x) { $l[$k]['r'] = $r++; } $o[$g] = $l; }
    return $o;
}
function uoti_usadas($l) { $h = array_column($l, 'c'); return array_values(array_filter(uoti_cats(), function ($c) use ($h) { return in_array($c, $h, true); })); }
function uoti_attr($x) { return ' data-ti data-tn="' . esc_attr(mb_strtolower(remove_accents($x['n']))) . '" data-tc="' . esc_attr($x['c']) . '" data-tp="' . esc_attr($x['p']) . '" data-tm="' . ($x['m'] !== '' ? (int) preg_replace('/\D/', '', $x['m']) : 0) . '" data-td="' . esc_attr($x['d']) . '" data-to="' . (int) $x['of'] . '" data-tr="' . (int) $x['r'] . '" data-tf="' . esc_attr($x['n']) . '"'; }
function uoti_chips($l, $fav) { $o = '<button type="button" data-t="" aria-pressed="true">Todas</button>' . ($fav ? '<button type="button" data-t="*" aria-pressed="false">Favoritas</button>' : ''); foreach (uoti_usadas($l) as $c) { $o .= '<button type="button" data-t="' . esc_attr($c) . '" aria-pressed="false">' . esc_html($c) . '</button>'; } return $o; }
function uoti_sel($g) {
    $q = $g === 'cb' ? array('pop' => 'Populares', 'cash' => 'Mayor cashback', 'az' => 'De la A a la Z', 'new' => 'Recién agregadas') : array('pop' => 'Populares', 'of' => 'Más ofertas', 'cash' => 'Mayor cashback', 'az' => 'De la A a la Z');
    $w = $g === 'cb' ? array('' => 'Todas', 'p' => 'En porcentaje', 'm' => 'Monto fijo') : array('' => 'Todas', 'c' => 'Con cashback'); $o = '<div class="uoti-s"><label><span>Ordenar</span><select data-uo="o">'; foreach ($q as $v => $t) { $o .= '<option value="' . $v . '">' . $t . '</option>'; }
    $o .= '</select></label><label><span>' . ($g === 'cb' ? 'Recompensa' : 'Mostrar') . '</span><select data-uo="w">'; foreach ($w as $v => $t) { $o .= '<option value="' . $v . '">' . $t . '</option>'; } return $o . '</select></label></div>';
}
function uoti_nota($g) { return '<p class="uoti-n" role="status" aria-live="polite"></p><p class="uoti-e">Populares son tiendas conocidas en México y las que más se abren aquí en los últimos 90 días.' . ($g === 'cb' ? ' No todas dan cashback.' : '') . '</p>'; }
function uoti_logo($x) { $w = $x['w'] ? 'https://www.google.com/s2/favicons?domain=' . $x['w'] . '&sz=128' : ''; $a = $x['i'] ?: $w; return '<span class="uoti-l"><b aria-hidden="true">' . esc_html(mb_strtoupper(mb_substr($x['n'], 0, 1))) . '</b>' . ($a ? '<img loading="lazy" alt="" src="' . esc_url($a) . '" onerror="this.remove()">' : '') . '</span>'; }
function uoti_ficha($x, $g, $fav = true) {
    $cb = $x['p'] ? '<b class="uoti-c">hasta ' . $x['p'] . '%</b><small>de cashback en puntos</small>' : ($x['m'] !== '' ? '<b class="uoti-c">' . esc_html($x['m']) . '</b><small>en puntos por compra</small>' : '<b class="uoti-z">Sin cashback</b>');
    $rb = $x['id'] && !$x['s'] && class_exists('UORec_Directorio') ? (string) UORec_Directorio::ribbon_tienda($x['id']) : '';
    return '<div class="uoti-k"' . uoti_attr($x) . '><a href="' . esc_url($x['u']) . '">' . uoti_logo($x) . '<strong>' . esc_html($x['n']) . '</strong><em>' . esc_html($g === 'ti' && $x['of'] ? number_format($x['of']) . ($x['of'] === 1 ? ' oferta' : ' ofertas') : $x['c']) . '</em><span class="uoti-v">' . $cb . '</span>' . ($x['x'] ? '<i>Solo clientes nuevos</i>' : '') . ($rb !== '' ? '<i>Cashback ' . esc_html($rb) . ' hoy</i>' : '') . '<u>' . ($g === 'ti' || !empty($x['fijo']) ? 'Ver ofertas' : 'Ver tienda') . '</u></a>' . ($fav ? '<button type="button" class="uoti-f" aria-pressed="false" aria-label="Guardar ' . esc_attr($x['n']) . ' en favoritas"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M12 20.3C7 16.6 3.5 13.4 3.5 9.3A4.6 4.6 0 0 1 12 6.8a4.6 4.6 0 0 1 8.5 2.5c0 4.1-3.5 7.3-8.5 11z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>' : '') . '</div>';
}
function uoti_dir($g) {
    $l = uoti_todas()[$g]; if (!$l) { return ''; } $o = uoti_css() . '<div class="uoti" data-uoti="' . $g . '"><label class="uoti-b"><svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true"><path d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zm5 12 4.5 4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><input type="search" data-uo="q" aria-label="Buscar tienda" placeholder="Buscar tienda" autocomplete="off"></label><div class="uoti-t" role="group" aria-label="Tipo de tienda">' . uoti_chips($l, true) . '</div>' . uoti_sel($g) . uoti_nota($g) . '<div class="uoti-g" data-uo="l">';
    foreach ($l as $x) { $o .= uoti_ficha($x, $g); } return $o . '</div></div>' . uoti_js();
}
function uoti_css() {
    static $y = 0; if ($y++) { return ''; }
    return '<style>.uoti{color:#12234A;font-size:16px;line-height:1.4;margin:18px 0}.uoti *{box-sizing:border-box}.uoti-b{display:flex!important;align-items:center;gap:10px;height:52px;padding:0 16px;border-radius:18px;background:#fff;box-shadow:0 1px 2px rgba(24,40,84,.05),0 8px 24px rgba(24,40,84,.07);color:#5C6883;margin:0 0 14px}.uoti-b input{flex:1;min-width:0;height:44px!important;border:0!important;background:none!important;box-shadow:none!important;padding:0!important;margin:0!important;font-size:17px!important;color:#12234A!important}'
        . '.uoti-t{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 12px;scrollbar-width:none}.uoti-t::-webkit-scrollbar{display:none}.uoti-t button{flex:none;height:44px;padding:0 17px;border:0;border-radius:22px;background:#fff;box-shadow:0 1px 2px rgba(24,40,84,.08);font:500 15px/1 inherit;font-family:inherit;color:#12234A;cursor:pointer}.uoti-t [aria-pressed=true]{background:#12234A;color:#fff}'
        . '.uoti-s{display:flex;gap:10px;margin:4px 0 10px;max-width:560px}.uoti-s label{flex:1;min-width:0;margin:0;color:#5C6883;font-size:13px;font-weight:500}.uoti-s span{display:block;margin:0 0 5px 4px}.uoti-s select{appearance:none;-webkit-appearance:none;width:100%;height:46px;border:0;border-radius:16px;padding:0 36px 0 14px;margin:0;color:#12234A;font-size:16px;font-weight:600;font-family:inherit;background:#fff url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2312234A\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'m6 9.5 6 6 6-6\'/%3E%3C/svg%3E") no-repeat right 12px center/18px!important;box-shadow:0 1px 2px rgba(24,40,84,.05),0 8px 24px rgba(24,40,84,.07)}'
        . '.uoti-n{margin:10px 4px 0!important;font-size:15px;color:#12234A}.uoti-n:empty{display:none}.uoti-e{margin:4px 4px 14px!important;font-size:14px;line-height:1.4;color:#5C6883}.uoti-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:14px}.uoti-h{grid-column:1/-1;margin:10px 4px 0!important;font-size:21px!important;line-height:1.25!important;font-weight:700!important;color:#12234A!important}'
        . '.uoti-k{position:relative}.uoti-k[hidden]{display:none!important}.uoti-k>a{display:flex;flex-direction:column;align-items:center;height:100%;text-align:center;text-decoration:none!important;color:#12234A!important;background:#fff;border-radius:22px;padding:20px 12px 16px;box-shadow:0 1px 2px rgba(24,40,84,.05),0 8px 24px rgba(24,40,84,.07)}.uoti-l{position:relative;display:flex;align-items:center;justify-content:center;width:112px;height:60px;margin-bottom:10px}.uoti-l b{font-size:26px;color:#5C6883}.uoti-l img{position:absolute;inset:0;width:100%!important;height:100%!important;max-width:none!important;margin:0!important;object-fit:contain;background:#fff}'
        . '.uoti-k strong{font-size:16px;line-height:1.25;font-weight:600}.uoti-k em{font-style:normal;font-size:13px;color:#5C6883}.uoti-v{display:block;margin:8px 0 0}.uoti-v small{display:block;font-size:13px;color:#5C6883;line-height:1.3}.uoti-c{font-size:19px;color:#CF3A12;font-weight:700}.uoti-z{font-size:15px;font-weight:600;color:#5C6883}.uoti-k i{font-style:normal;font-size:13px;font-weight:600;background:#FFF0C2;color:#6B4A00;border-radius:10px;padding:3px 9px;margin-top:8px}.uoti-k u{margin-top:auto;padding-top:12px;text-decoration:none;font-size:15px;font-weight:600;color:#2A56C6}'
        . '.uoti-f{position:absolute;top:4px;right:4px;width:44px;height:44px;border:0;background:none;padding:0;color:#5C6883;cursor:pointer;display:flex;align-items:center;justify-content:center}.uoti-f[aria-pressed=true]{color:#CF3A12}.uoti-f[aria-pressed=true] path{fill:currentColor}.uoti button:focus-visible,.uoti a:focus-visible,.uoti select:focus-visible{outline:3px solid #2A56C6;outline-offset:2px}.uoti-m{display:block;margin:16px auto 0;width:max-content;padding:14px 26px;border-radius:26px;background:#12234A;color:#fff!important;font-weight:600;text-decoration:none!important}'
        . '#lc .uoti-h{padding:16px 16px 6px;margin:0!important;font-size:18px!important}#lc .cb+.uoti-h{border-top:1px solid var(--l,#E6E9F1)}.v .uoti-s{margin:0 20px 10px}.v .uoti-n,.v .uoti-e{margin-left:24px!important;margin-right:24px!important}.v #gt .fi{margin-bottom:4px}.v .uoti-x{display:block;font-size:13px;font-weight:600;color:#2A56C6}@media(max-width:600px){.uoti-g{grid-template-columns:1fr 1fr;gap:10px}.uoti-l{max-width:92px}}</style>';
}
function uoti_mias() { $u = get_current_user_id(); if (!$u) { return array('u' => 0); } $f = get_user_meta($u, 'uoti_fav', true); return array('u' => $u, 'f' => is_array($f) ? array_values($f) : array(), 'n' => wp_create_nonce('uoti'), 'a' => admin_url('admin-ajax.php')); }
/* favoritas: en el teléfono (uomv_f, la misma lista de la portada) y, con sesión, también en la cuenta. Va antes que el código de la portada para que ya las encuentre. */
function uoti_favjs() {
    static $y = 0; if ($y++) { return ''; }
    return '<script data-no-optimize="1">(function(){var Y=' . wp_json_encode(uoti_mias(), JSON_HEX_TAG) . ',K="uomv_f",L=function(){try{return JSON.parse(localStorage.getItem(K))||{}}catch(e){return{}}},S=function(o){try{localStorage.setItem(K,JSON.stringify(o))}catch(e){}},w="";function env(){var j=JSON.stringify(Object.keys(L()).sort());if(j===w)return;w=j;if(Y.u)fetch(Y.a,{method:"POST",credentials:"same-origin",body:new URLSearchParams({action:"uoti_fav",_ajax_nonce:Y.n,f:j})})}'
        . 'if(Y.u){var c=L(),s={},z="";Y.f.forEach(function(n){s[n]=1});w=JSON.stringify(Y.f.slice().sort());try{z=localStorage.getItem("uoti_s")}catch(e){}if(z!==String(Y.u))Object.keys(c).forEach(function(n){s[n]=1});S(s);try{localStorage.setItem("uoti_s",Y.u)}catch(e){}env()}else w=JSON.stringify(Object.keys(L()).sort());window.UOTI={L:L,S:S,env:env};document.addEventListener("click",function(){setTimeout(env,120)})})()</script>';
}
function uoti_js() {
    static $y = 0; if ($y++) { return ''; }
    return uoti_favjs() . '<script data-no-optimize="1">(function(){var U=window.UOTI,lim=function(t){return t.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g,"").trim()};window.uotiM=function(o){var it=[].slice.call(o.l.querySelectorAll("[data-ti]")),cat="",q=o.q,so=o.o,sw=o.w,O={pop:function(){return 0},cash:function(a,b){return b.p-a.p||b.m-a.m},az:function(a,b){return a.f.localeCompare(b.f,"es")},"new":function(a,b){return a.d<b.d?1:a.d>b.d?-1:0},of:function(a,b){return b.o-a.o}};'
        . 'it=it.map(function(e){var d=e.dataset;return{e:e,n:d.tn,c:d.tc,p:+d.tp,m:+d.tm,d:d.td,o:+d.to,r:+d.tr,f:d.tf}});function h(t){var x=document.createElement("h3");x.className="uoti-h";x.textContent=t;return x}'
        . 'function ap(){var t=q?lim(q.value):"",fv=U.L(),w=sw.value,l=it.filter(function(x){return x.n.indexOf(t)>-1&&(!cat||(cat==="*"?!!fv[x.f]:x.c===cat))&&(!w||(w==="p"?x.p>0:w==="m"?x.m>0:x.p>0||x.m>0))}).sort(function(a,b){return O[so.value](a,b)||a.r-b.r});[].forEach.call(o.l.querySelectorAll(".uoti-h"),function(x){x.remove()});it.forEach(function(x){x.e.hidden=l.indexOf(x)<0;var b=x.e.querySelector(".uoti-f");if(b){var y=!!fv[x.f];b.setAttribute("aria-pressed",y);b.setAttribute("aria-label",(y?"Quitar ":"Guardar ")+x.f+(y?" de favoritas":" en favoritas"))}});var F=document.createDocumentFragment(),j=so.value==="pop"&&!cat&&!t&&!w;l.forEach(function(x,i){if(j&&i===0)F.append(h("Populares"));if(j&&i===12)F.append(h("Más tiendas"));F.append(x.e)});o.l.append(F);o.l.hidden=!l.length;'
        . 'o.v.textContent=l.length?(j?"":l.length+(l.length===1?" tienda":" tiendas")):cat==="*"&&!t?"Todavía no tienes favoritas. Guarda una y la verás aquí.":"No encontramos esa tienda. Prueba con otro nombre o quita los filtros."}'
        . 'if(q)q.oninput=ap;so.onchange=ap;sw.onchange=ap;o.b.forEach(function(b){b.onclick=function(){cat=b.dataset.t;o.b.forEach(function(z){z.setAttribute("aria-pressed",z===b)});ap()}});o.l.addEventListener("click",function(e){var b=e.target.closest(".uoti-f");if(!b)return;var f=b.closest("[data-ti]").dataset.tf,v=U.L();if(v[f])delete v[f];else v[f]=1;U.S(v);ap()});document.addEventListener("click",function(){if(cat||sw.value)setTimeout(ap,60)});ap();return ap};'
        . '[].forEach.call(document.querySelectorAll("[data-uoti]"),function(r){var g=function(k){return r.querySelector("[data-uo="+k+"]")};uotiM({l:g("l"),q:g("q"),o:g("o"),w:g("w"),v:r.querySelector(".uoti-n"),b:[].slice.call(r.querySelectorAll(".uoti-t button"))})})})()</script>';
}
add_action('wp_ajax_uoti_fav', function () {
    check_ajax_referer('uoti'); $f = json_decode(wp_unslash((string) ($_POST['f'] ?? '')), true); if (!is_array($f)) { wp_send_json_error(); } $ok = array(); foreach (uoti_todas() as $l) { foreach ($l as $x) { $ok[$x['n']] = 1; } }
    $g = array(); foreach (array_slice($f, 0, 200) as $n) { if (is_string($n) && isset($ok[$n])) { $g[] = $n; } } update_user_meta(get_current_user_id(), 'uoti_fav', array_values(array_unique($g))); wp_send_json_success(count($g));
});
/* ── páginas ── */
add_filter('do_shortcode_tag', function ($h, $tag) {
    if (!is_string($h) || !uoti_on()) { return $h; }
    if ($tag === 'uorec_tiendas') { return uoti_dir('cb') ?: $h; }
    if ($tag === 'uorec_landing_cashback') { $l = array_slice(uoti_todas()['cb'], 0, 8); $o = uoti_css() . '<section class="uoti" style="max-width:1100px;margin:26px auto;padding:0 16px"><h2 class="uoti-h" style="margin-bottom:12px!important">Tiendas populares</h2><div class="uoti-g">'; foreach ($l as $x) { $o .= uoti_ficha($x, 'cb', false); }
        $o .= '</div><a class="uoti-m" href="' . esc_url(home_url('/tiendas-con-cashback/')) . '">Ver todas las tiendas</a></section>'; return preg_replace_callback('~(<section class="uo-full uo-stats">.*?</section>)~s', function ($m) use ($o) { return $m[1] . $o; }, $h, 1); }
    return $h;
}, 50, 2);
add_filter('the_content', function ($h) {
    if (!uoti_on() || !is_page('tiendas-afiliadas') || !in_the_loop() || !is_main_query()) { return $h; }
    $i = strpos($h, 'Las tiendas con las ofertas más'); if (!$i) { return $h; } $j = strrpos(substr($h, 0, $i), '<p'); if (!$j) { return $h; } $a = substr($h, 0, $j); $k = strripos($a, '</h1>'); $k = $k === false ? 0 : $k + 5; /* 31 dic: la lista primero; la presentación, debajo */ return substr($a, 0, $k) . uoti_dir('ti') . '<div class="uoti-pie" style="margin-top:34px">' . substr($a, $k) . '</div>';
}, 99);
/* ficha de una tienda: «sigue acumulando» y la lista lateral salían por orden alfabético, con tiendas sin cashback. Ahora, populares que sí dan */
add_action('pre_get_posts', function ($q) {
    if (is_admin() || !uoti_on() || $q->is_main_query() || $q->get('post_type') !== 'cbtrkr_shop' || !did_action('wp') || !is_singular('cbtrkr_shop')) { return; }
    $n = (int) ($q->get('posts_per_page') ?: $q->get('numberposts')); if ($n < 1 || $n > 30) { return; } $yo = get_queried_object_id(); $i = array(); foreach (uoti_todas()['cb'] as $x) { if ($x['id'] && !$x['s'] && $x['id'] !== $yo) { $i[] = $x['id']; } } if (!$i) { return; }
    $q->set('post__not_in', array()); $q->set('post__in', array_slice($i, 0, $n)); $q->set('orderby', 'post__in');
});
/* ── portada (837): se ordena lo que guarda y se completa al salir, sin tocar su código ── */
add_filter('transient_uomv_s3', function ($o) {
    if (!is_array($o) || !uoti_on() || empty($o['cb'])) { return $o; } $t = uoti_todas(); $pu = array(); foreach ($o['cb'] as $x) { $pu[$x['n']] = $x; }
    $n = array(); foreach ($t['cb'] as $x) { $y = $pu[$x['n']] ?? array('s' => true, 'n' => $x['n'], 'u' => $x['u'], 'p' => 0, 'm' => 0, 'i' => $x['i'], 'd' => $x['w'], 'v' => 0); $y['c'] = $x['c'] !== '' ? array($x['c']) : array(); $n[] = $y; } $o['cb'] = $n; $o['cbc'] = uoti_usadas($t['cb']);
    $pu = array(); foreach ($o['ti'] as $x) { $pu[(string) $x['u']] = $x; } $n = array(); foreach ($t['ti'] as $x) { $y = $pu[$x['u']] ?? null; if ($y) { $y['n'] = $x['n']; $n[] = $y; } } if (count($n) >= count($o['ti'])) { $o['ti'] = $n; } return $o;
});
add_action('template_redirect', function () {
    if (!uoti_on()) { return; } if (is_post_type_archive('cbtrkr_shop')) { wp_safe_redirect(home_url('/tiendas-con-cashback/'), 301); exit; }
    $r = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); if (!in_array($r, array('', 'm', 'inicio-movil'), true) || !function_exists('uomv_sitio') || (function_exists('uomv_accion') && uomv_accion())) { return; }
    if (!is_array(get_transient('uomv_s3'))) { uomv_sitio(); } ob_start('uoti_portada');
}, -5);
function uoti_portada($h) {
    if (strpos($h, 'id="lc"') === false) { return $h; }
    try {
        $t = uoti_todas(); $cb = array_values($t['cb']); $car = array(); $z = $h;
        $h = preg_replace_callback('~(<div class="li" id="lc">)(.*?)(</div>)~s', function ($m) use ($cb, &$car) {
            return $m[1] . preg_replace_callback('~<a href="[^"]*" class="cb" data-cb="(\d+)".*?</a>~s', function ($a) use ($cb, &$car) { $x = $cb[(int) $a[1]] ?? null; if (!$x) { return $a[0]; } $s = $a[0]; if (!$x['s']) { $car[] = $s; }
                if ($x['x']) { $s = str_replace('</small></span><span class="pc">', '. Solo clientes nuevos</small></span><span class="pc">', $s); }
                if (!empty($x['fijo'])) { $s = preg_replace('~ data-cb="\d+"~', '', $s, 1); $s = str_replace('Sin cashback por ahora</b>', 'Sin cashback</b><span class="uoti-x">Ver ofertas</span>', $s); }
                return preg_replace('~ class="cb"~', ' class="cb"' . str_replace(array('\\', '$'), array('\\\\', '\\$'), uoti_attr($x)), $s, 1); }, $m[2]) . $m[3];
        }, $h, 1);
        $h = preg_replace_callback('~(<div class="fi r" id="fc"[^>]*>)(.*?</div>)~s', function ($m) { return $m[1] . $m[2] . uoti_sel('cb') . uoti_nota('cb'); }, $h, 1);
        if (count($car) > 3) { $h = preg_replace_callback('~<h2>Cashback más alto</h2>(.*?<div class="li">).*?</div>~s', function ($m) use ($car) { return '<h2>Cashback en tiendas populares</h2>' . $m[1] . implode('', array_slice($car, 0, 4)) . '</div>'; }, $h, 1); }
        $ti = array(); foreach ($t['ti'] as $x) { $ti[esc_url($x['u'])] = $x; }
        $h = preg_replace_callback('~<div class="t3" id="gt" hidden>(.*?)</div>~s', function ($m) use ($ti, $t) {
            $q = preg_replace_callback('~<a href="([^"]*)"~', function ($a) use ($ti) { return isset($ti[$a[1]]) ? $a[0] . uoti_attr($ti[$a[1]]) : $a[0]; }, $m[1]);
            return '<div id="gt" hidden><label class="bu">' . (function_exists('uomv_ic') ? uomv_ic('lupa', 21) : '') . '<input type="search" id="gtq" aria-label="Buscar tienda" placeholder="Buscar tienda" autocomplete="off"></label><div class="fi r" id="gtc" role="group" aria-label="Tipo de tienda">' . uoti_chips($t['ti'], false) . '</div>' . uoti_sel('ti') . uoti_nota('ti') . '<div class="t3" id="gtl">' . $q . '</div></div>'; }, $h, 1);
        if (!is_string($h) || $h === '') { return $z; }
        $js = '<script data-no-optimize="1">(function(){var q=function(s){return document.querySelector(s)},b=function(s){return[].slice.call(document.querySelectorAll(s))};var g=function(l,i,c,r){if(q(l)&&q(c))uotiM({l:q(l),q:q(i),o:q(r+" [data-uo=o]"),w:q(r+" [data-uo=w]"),v:q(r+" .uoti-n"),b:b(c+" button")})};g("#lc","#bt","#fc","[data-v=cashback]");g("#gtl","#gtq","#gtc","#gt")})()</script>';
        return str_replace(array('</head>', '</body>'), array(uoti_css() . uoti_favjs() . '</head>', uoti_js() . $js . '</body>'), $h);
    } catch (Throwable $e) { return $z ?? $h; }
}
}
