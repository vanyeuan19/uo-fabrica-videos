/**
 * UO-CONTEOS v1.0.1 (29 dic 2026) · Quién nos visita, en totales y sin guardar quién es nadie.
 * Sergio (29 dic, 11:11): «ármalo así… por ubicación, por tipo de dispositivo… con el fin de entregar cada día una mejor calidad… tenemos que ponerlo en el aviso de privacidad».
 * - Tabla uo_conteos: día, qué se cuenta, valor y cuántos. NUNCA IP, cuenta, código de visitante ni texto libre. Todo valor sale de una lista cerrada.
 * - Aparato, abierto desde el icono, de dónde llegó, hora, estado, y clics por tienda y categoría (sin salud, bebés ni niños: usa uogu_cats).
 * - Estado: el que la persona eligió en «Mis gustos» (861) o, si no, el aproximado por su red, calculado aquí mismo con /home/n781727/uo-geo (DB-IP Lite, CC BY 4.0) y sin guardar la IP. Nada de GPS.
 * - Una visita se cuenta cuando la persona toca, baja o escribe. No cuenta administradores ni robots (filtro del 341), ni a quien pide «No rastrear» o Global Privacy Control.
 * - Lo dice el aviso: /privacidad/#seccion-18. Si se agrega algo que contar, primero se cambia el aviso.
 * Apagar: uoco_off=1. Se borra solo a los 13 meses. Panel: Herramientas > Quién nos visita. Doc: areas/privacidad/datos-y-aviso.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoco_on')) {
function uoco_on() { return !get_option('uoco_off'); }
function uoco_t() { global $wpdb; return $wpdb->prefix . 'uo_conteos'; }
function uoco_estados() { return array(1 => 'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas', 'Chihuahua', 'Ciudad de México', 'Coahuila', 'Colima', 'Durango', 'Estado de México', 'Guanajuato', 'Guerrero', 'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León', 'Oaxaca', 'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora', 'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz', 'Yucatán', 'Zacatecas'); }
function uoco_canales() { return array('buscador' => 'Buscador (Google y otros)', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'threads' => 'Threads', 'whatsapp' => 'WhatsApp', 'telegram' => 'Telegram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'pinterest' => 'Pinterest', 'x' => 'X', 'correo' => 'Correo', 'ia' => 'ChatGPT y otras IAs', 'otro' => 'Otro sitio', 'directo' => 'Directo o sin dato'); }
function uoco_aparatos() { return array('iphone' => 'iPhone y iPad', 'android' => 'Android', 'compu' => 'Computadora'); }
add_action('init', function () {
    if (get_option('uoco_v') !== '1') { global $wpdb; $wpdb->query("CREATE TABLE IF NOT EXISTS " . uoco_t() . " (dia DATE NOT NULL, q CHAR(4) NOT NULL, a VARCHAR(60) NOT NULL DEFAULT '', b VARCHAR(20) NOT NULL DEFAULT '', n INT UNSIGNED NOT NULL DEFAULT 0, PRIMARY KEY (dia,q,a,b)) " . $wpdb->get_charset_collate()); update_option('uoco_v', '1', true); }
    if (!wp_next_scheduled('uoco_dia')) { wp_schedule_event(time() + 5400, 'daily', 'uoco_dia'); }
});
add_action('uoco_dia', function () { global $wpdb; $wpdb->query("DELETE FROM " . uoco_t() . " WHERE dia < DATE_SUB(CURDATE(), INTERVAL 395 DAY)"); });
/* estado aproximado por la red: 1-32, 0 = no es México o no se sabe. La IP entra, se busca y se olvida */
function uoco_geo($ip) {
    $b = @inet_pton($ip); if ($b === false) { return 0; } if (strlen($b) === 16 && strncmp($b, str_repeat("\0", 10) . "\xff\xff", 12) === 0) { $b = substr($b, 12); }
    $w = strlen($b) === 4 ? 4 : 8; $k = substr($b, 0, $w); $s = @file_get_contents('/home/n781727/uo-geo/mx' . ($w === 4 ? 4 : 6) . '.bin'); if (!$s) { return 0; }
    $lo = 0; $hi = intdiv(strlen($s), $w + 1) - 1; $r = -1; while ($lo <= $hi) { $m = ($lo + $hi) >> 1; if (strcmp(substr($s, $m * ($w + 1), $w), $k) <= 0) { $r = $m; $lo = $m + 1; } else { $hi = $m - 1; } }
    return $r < 0 ? 0 : ord($s[$r * ($w + 1) + $w]);
}
function uoco_suma($q, $a, $b = '') { global $wpdb; $wpdb->query($wpdb->prepare("INSERT INTO " . uoco_t() . " (dia,q,a,b,n) VALUES (%s,%s,%s,%s,1) ON DUPLICATE KEY UPDATE n=n+1", current_time('Y-m-d'), $q, mb_substr((string) $a, 0, 60), $b)); }
function uoco_recibe() {
    nocache_headers(); $fin = function () { status_header(204); exit; };
    if (!uoco_on() || $_SERVER['REQUEST_METHOD'] !== 'POST' || current_user_can('manage_options')) { $fin(); }
    if (($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1') { $fin(); }
    if (!in_array(wp_parse_url((string) ($_SERVER['HTTP_ORIGIN'] ?? ''), PHP_URL_HOST), array('ultraofertas.mx', 'www.ultraofertas.mx'), true) || (function_exists('uoclic_robot') && uoclic_robot('salida'))) { $fin(); }
    $k = ($_POST['k'] ?? '') === '1' ? 'k' : 'v'; $ap = (string) ($_POST['d'] ?? ''); if (!isset(uoco_aparatos()[$ap])) { $fin(); } $ca = (string) ($_POST['c'] ?? ''); if (!isset(uoco_canales()[$ca])) { $ca = 'directo'; }
    $e = (int) ($_POST['e'] ?? 0); $di = $e >= 1 && $e <= 32; if (!$di) { $e = uoco_geo((string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '')); } $pa = strtoupper((string) ($_SERVER['HTTP_CF_IPCOUNTRY'] ?? ''));
    $es = $e ? (string) $e : ($pa !== '' && $pa !== 'MX' && $pa !== 'XX' ? 'fuera' : 'nose');
    uoco_suma($k . '_ap', $ap); uoco_suma($k . '_ic', ($_POST['i'] ?? '') === '1' ? 'icono' : 'web'); uoco_suma($k . '_ca', $ca); uoco_suma($k . '_ho', current_time('G')); uoco_suma($k . '_ed', $es, $di ? 'dicho' : '');
    $p = (int) ($_POST['p'] ?? 0); if ($k === 'k' && $p > 0 && ($o = get_post($p)) && $o->post_status === 'publish') {
        $cs = array(); $t = ''; if ($o->post_type === 'cbtrkr_shop') { $t = $o->post_title; } elseif ($o->post_type === 'post' && function_exists('uogu_cats')) { $cs = uogu_cats($p); $x = $cs ? get_the_terms($p, 'dealstore') : 0; $t = is_array($x) && $x ? $x[0]->name : ''; }
        if ($t !== '') { $t = html_entity_decode($t, ENT_QUOTES, 'UTF-8'); uoco_suma('k_ta', $t, $ap); uoco_suma('k_te', $t, $es); } foreach ($cs as $c) { uoco_suma('k_ka', $c, $ap); uoco_suma('k_ke', $c, $es); } }
    $fin();
}
add_action('wp_ajax_uoco', 'uoco_recibe'); add_action('wp_ajax_nopriv_uoco', 'uoco_recibe');

function uoco_js($p) { return '<script id="uoco" data-no-optimize="1">(function(){var U="' . esc_url_raw(admin_url('admin-ajax.php?action=uoco')) . '",P=' . (int) $p . <<<'JS'
,n=navigator,w=window,a=n.userAgent;if(n.globalPrivacyControl||n.doNotTrack==="1"||w.doNotTrack==="1"||n.webdriver||!n.sendBeacon||(w.uoCookiePrefs&&w.uoCookiePrefs.analytics===false))return;
function g(s,k){try{return w[s].getItem(k)}catch(e){return null}}
var d=/iPhone|iPad|iPod/.test(a)||(/Macintosh/.test(a)&&n.maxTouchPoints>1)?"iphone":/Android/.test(a)?"android":"compu",i=n.standalone===true||(w.matchMedia&&matchMedia("(display-mode:standalone)").matches)?1:0,V=g("sessionStorage","uo_visita");
function canal(){var h="",q=location.search,s="";try{h=document.referrer?new URL(document.referrer).hostname:""}catch(e){}s=((q.match(/[?&]utm_source=([^&#]*)/)||[])[1]||"").toLowerCase()+" "+h.replace(/^(.*\.)?ultraofertas\.mx$/,"")+" ";
if(/fbclid=/.test(q)||/FBAN|FBAV/.test(a))s+="facebook ";if(/Instagram/.test(a))s="instagram";
var L=[["instagram",/instagram/],["threads",/threads/],["facebook",/facebook|fb\.|meta_affiliate/],["whatsapp",/whatsapp|wa\.me/],["telegram",/telegram|t\.me/],["tiktok",/tiktok/],["youtube",/youtu/],["pinterest",/pinterest|pin\.it/],["correo",/mail|correo|boletin|newsletter/],["ia",/chatgpt|openai|perplexity|gemini\.|copilot|claude\.ai/],["buscador",/google|bing\.|duckduckgo|yahoo|ecosia|brave|yandex/],["x",/(^|\s|\.)(twitter\.com|x\.com|t\.co)\s/]];
for(var j=0;j<L.length;j++)if(L[j][1].test(s))return L[j][0];return s.trim()?"otro":"directo"}
var C=V||canal();function manda(o){var f=new FormData();o.d=d;o.i=i;o.c=C;var e=g("localStorage","uogu_e");if(e)o.e=e;for(var k in o)f.append(k,o[k]);try{n.sendBeacon(U,f)}catch(x){}}
if(!V){var E=["pointerdown","touchstart","scroll","keydown"],y=0,una=function(ev){if(y||!ev.isTrusted)return;y=1;E.forEach(function(k){w.removeEventListener(k,una,true)});if(g("sessionStorage","uo_visita"))return;try{sessionStorage.setItem("uo_visita",C)}catch(x){return}manda({k:0})};E.forEach(function(k){w.addEventListener(k,una,{capture:true,passive:true})})}
var ul="",ut=0;document.addEventListener("click",function(ev){var l=ev.isTrusted&&ev.target.closest?ev.target.closest("a[href]"):null;if(!l||!/^https?:/.test(l.href))return;var m=l.href.match(/[?&]uo(?:rec|amz)_ir=(\d+)/),h=l.hostname;if(!m&&(/(^|\.)ultraofertas\.mx$/.test(h)||/(^|\.)(facebook|fb|instagram|threads|whatsapp|wa|telegram|t|tiktok|youtube|youtu|pinterest|twitter|x|google|aboutads|db-ip|wordpress|cloudflare)\.(com|net|me|be|info|org)$/.test(h)))return;if(l.href===ul&&Date.now()-ut<4000)return;ul=l.href;ut=Date.now();manda({k:1,p:m?m[1]:P})},true)})();</script>
JS; }
add_action('wp_footer', function () { if (!uoco_on() || is_admin() || current_user_can('manage_options')) { return; } echo uoco_js(is_singular(array('post', 'cbtrkr_shop')) ? get_queried_object_id() : 0); }, 99);
/* la portada nueva no llama a wp_footer */
add_action('template_redirect', function () { if (!uoco_on() || is_admin() || current_user_can('manage_options')) { return; } $p = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); if (!in_array($p, array('', 'm', 'inicio-movil'), true)) { return; }
    ob_start(function ($h) { if (strpos($h, 'id="uoco"') !== false) { return $h; } $i = strripos($h, '</body>'); return $i === false ? $h : substr($h, 0, $i) . uoco_js(0) . substr($h, $i); }); }, -9);

/* ── panel ── */
add_action('admin_menu', function () { add_management_page('Quién nos visita', 'Quién nos visita', 'manage_options', 'uo-publico', 'uoco_panel'); });
function uoco_lee($d) { global $wpdb; $o = array(); foreach ($wpdb->get_results($wpdb->prepare("SELECT q,a,b,SUM(n) n FROM " . uoco_t() . " WHERE dia>=%s GROUP BY q,a,b", $d)) as $r) { $o[$r->q][$r->a][$r->b] = (int) $r->n; } return $o; }
function uoco_tot($o, $q) { $r = array(); foreach ($o[$q] ?? array() as $a => $x) { $r[$a] = array_sum($x); } arsort($r); return $r; }
function uoco_hh($x) { $x = (int) $x % 24; return ($x % 12 ?: 12) . ($x < 12 ? ' a. m.' : ' p. m.'); }
function uoco_h($h) { return uoco_hh($h) . ' a ' . uoco_hh($h + 1); }
function uoco_panel() {
    if (!current_user_can('manage_options')) { return; } if (isset($_POST['uoco_g']) && check_admin_referer('uoco')) { empty($_POST['on']) ? update_option('uoco_off', 1, true) : delete_option('uoco_off'); }
    global $wpdb; $n = in_array((int) ($_GET['d'] ?? 30), array(7, 30, 90), true) ? (int) ($_GET['d'] ?? 30) : 30; $de = wp_date('Y-m-d', time() - ($n - 1) * DAY_IN_SECONDS); $o = uoco_lee($de); $ES = uoco_estados(); $AP = uoco_aparatos(); $CA = uoco_canales();
    $es = function ($a) use ($ES) { return $a === 'fuera' ? 'Fuera de México' : ($a === 'nose' ? 'Sin dato' : ($ES[(int) $a] ?? $a)); }; $ct = function ($s) { $t = get_term_by('slug', $s, 'category'); return $t ? html_entity_decode($t->name, ENT_QUOTES, 'UTF-8') : $s; };
    $v = array(); $k = array(); foreach (array('ap', 'ic', 'ca', 'ed') as $q) { $v[$q] = uoco_tot($o, 'v_' . $q); $k[$q] = uoco_tot($o, 'k_' . $q); } $V = array_sum($v['ap']); $K = array_sum($k['ap']);
    /* horas: los clics de personas que ya se guardaban desde antes; cada persona cuenta una vez por hora y día */
    $C = $wpdb->prefix . 'uo_clics'; $ho = array(); foreach ($wpdb->get_results($wpdb->prepare("SELECT HOUR(creado) h, COUNT(DISTINCT visitante,dia) n FROM $C WHERE dia>=%s GROUP BY h", $de)) as $r) { $ho[(int) $r->h] = (int) $r->n; } $hs = array_sum($ho); $fr = array(); for ($i = 0; $i < 24; $i++) { $fr[$i] = ($ho[$i] ?? 0) + ($ho[($i + 1) % 24] ?? 0); } $mh = $fr ? array_search(max($fr), $fr, true) : 0;
    $tab = function ($t, $q, $nom, $pie = '') use ($v, $k, $V) { $h = '<section class="t"><h2>' . $t . '</h2>'; if (!$v[$q]) { return $h . '<p class="g">Todavía no hay visitas contadas.</p></section>'; } $h .= '<table><tr><th></th><th>Visitas</th><th>Fueron a la tienda</th></tr>'; foreach (array_slice($v[$q], 0, 34, true) as $a => $x) { $c = $k[$q][$a] ?? 0; $h .= '<tr><td>' . esc_html($nom($a)) . '<i style="width:' . max(1, round(100 * $x / max($v[$q]))) . '%"></i></td><td>' . number_format($x) . '<small>' . round(100 * $x / max(1, $V)) . '%</small></td><td>' . number_format($c) . ($x >= 20 ? '<small>' . round(100 * $c / $x) . ' por cada 100</small>' : '') . '</td></tr>'; } return $h . '</table>' . ($pie ? '<p class="g">' . $pie . '</p>' : '') . '</section>'; };
    /* cruces: solo se muestran con 5 clics o más */
    $cru = function ($t, $q, $fa, $fb) use ($o) { $l = array(); foreach ($o[$q] ?? array() as $a => $x) { foreach ($x as $b => $c) { if ($c >= 5 && $b !== 'nose') { $l[(string) $b][$a] = $c; } } } $h = '<section class="t"><h2>' . $t . '</h2>'; if (!$l) { return $h . '<p class="g">Aún hay muy pocos clics. Aparece cuando algo junta 5 o más.</p></section>'; } uasort($l, function ($x, $y) { return array_sum($y) <=> array_sum($x); }); $h .= '<table>'; foreach (array_slice($l, 0, 12, true) as $b => $x) { arsort($x); $p = array(); foreach (array_slice($x, 0, 3, true) as $a => $c) { $p[] = esc_html($fa($a)) . ' (' . $c . ')'; } $h .= '<tr><td><b>' . esc_html($fb($b)) . '</b></td><td style="text-align:left">' . implode(', ', $p) . '</td></tr>'; } return $h . '</table></section>'; };
    $id = function ($x) { return $x; }; $re = array();
    if ($hs >= 60) { $re[] = 'Manda los avisos importantes entre las <b>' . esc_html(uoco_hh($mh) . ' y las ' . uoco_hh($mh + 2)) . '</b>: es cuando más personas van a las tiendas (hora de ' . esc_html(str_replace(array('America/', '_', 'Cancun'), array('', ' ', 'Cancún'), wp_timezone_string())) . ').'; }
    if ($V >= 100) { $x = array_key_first($v['ap']); $re[] = 'De cada 100 visitas, ' . round(100 * $v['ap'][$x] / $V) . ' son desde <b>' . esc_html($AP[$x]) . '</b>: revisa primero ahí cualquier cambio.';
        $m = ''; $mx = 0; foreach ($v['ca'] as $a => $x) { if ($x >= 30 && $a !== 'directo' && ($z = ($k['ca'][$a] ?? 0) / $x) > $mx) { $mx = $z; $m = $a; } } if ($m) { $re[] = 'La gente que llega por <b>' . esc_html($CA[$m]) . '</b> es la que más va a las tiendas (' . round(100 * $mx) . ' por cada 100 visitas): conviene publicar más ahí.'; }
        foreach ($v['ed'] as $a => $x) { if ((int) $a && $x >= 20) { $re[] = 'El estado con más visitas es <b>' . esc_html($es($a)) . '</b>. Busca ofertas con envío o sucursal ahí.'; break; } } $ic = (int) ($v['ic']['icono'] ?? 0); $re[] = $ic ? 'De cada 100 visitas, ' . round(100 * $ic / $V) . ' abren desde el icono de su pantalla.' : 'Todavía nadie abre desde el icono de su pantalla.'; }
    else { $re[] = 'Llevamos ' . number_format($V) . ' visitas contadas. Con 100 empiezan los consejos por aparato, canal y estado.'; }
    echo '<div class="wrap uocow"><style>.uocow{max-width:1180px;font-size:16px;line-height:1.45}.uocow h1{font-size:28px;font-weight:700;margin:0 0 14px}.uocow .n{display:flex;gap:8px;margin:0 0 16px}.uocow .n a{min-height:44px;display:flex;align-items:center;padding:0 18px;border-radius:22px;background:#fff;color:#12234a;text-decoration:none;font-weight:600}.uocow .n a[aria-current]{background:#12234a;color:#fff!important}.uocow .r{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,330px),1fr));gap:16px}.uocow .t{background:#fff;border-radius:16px;padding:18px;min-width:0}.uocow .t.a{background:#fff6da;margin:0 0 16px}.uocow h2{font-size:19px;margin:0 0 10px}.uocow li{margin:0 0 8px}.uocow ul{list-style:disc;margin:0 0 0 20px}.uocow p{font-size:15px}.uocow table{width:100%;border-collapse:collapse;font-size:15px}.uocow td,.uocow th{padding:8px 4px;text-align:right;vertical-align:top;border-top:1px solid #edf0f8}.uocow th{border:0;font-size:13px;color:#56617c}.uocow td:first-child{text-align:left}.uocow i{display:block;height:6px;border-radius:3px;background:#ffc72e!important;margin-top:5px}.uocow small{display:block;color:#56617c;font-size:13px}.uocow .g{color:#56617c}</style><h1>Quién nos visita</h1><nav class="n">';
    foreach (array(7 => '7 días', 30 => '30 días', 90 => '90 días') as $d => $t) { echo '<a href="' . esc_url(admin_url('tools.php?page=uo-publico&d=' . $d)) . '"' . ($d === $n ? ' aria-current="page"' : '') . '>' . $t . '</a>'; }
    echo '</nav><section class="t a"><h2>Qué hacer con esto</h2><ul><li>' . implode('</li><li>', $re) . '</li></ul></section><div class="r">';
    echo $tab('Aparato', 'ap', function ($a) use ($AP) { return $AP[$a] ?? $a; }), $tab('De dónde llegan', 'ca', function ($a) use ($CA) { return $CA[$a] ?? $a; }, 'WhatsApp casi nunca avisa de dónde viene la gente: muchas de esas visitas salen como «Directo».');
    $dd = 0; foreach ($o['v_ed'] ?? array() as $x) { $dd += (int) ($x['dicho'] ?? 0); } echo $tab('Estado', 'ed', $es, number_format($dd) . ' visitas son de personas que nos dijeron su estado. Las demás son aproximadas por su conexión: con datos del celular a veces sale otro estado.'), $tab('Cómo abren', 'ic', function ($a) { return $a === 'icono' ? 'Desde el icono de su pantalla' : 'Desde el navegador'; });
    echo '<section class="t"><h2>A qué hora van a las tiendas</h2>'; if ($hs) { echo '<table>'; for ($i = 0; $i < 24; $i++) { $x = $ho[$i] ?? 0; echo '<tr><td>' . esc_html(uoco_h($i)) . '<i style="width:' . max(1, round(100 * $x / max($ho))) . '%"></i></td><td>' . number_format($x) . '</td></tr>'; } echo '</table><p class="g">Personas que tocaron una oferta. Se guarda desde agosto.</p>'; } else { echo '<p class="g">Sin datos en este periodo.</p>'; } echo '</section>';
    echo $cru('Tiendas por estado', 'k_te', $id, $es), $cru('Categorías por estado', 'k_ke', $ct, $es), $cru('Tiendas por aparato', 'k_ta', $id, function ($a) use ($AP) { return $AP[$a] ?? $a; }), $cru('Categorías por aparato', 'k_ka', $ct, function ($a) use ($AP) { return $AP[$a] ?? $a; });
    echo '<section class="t"><h2>Qué se guarda</h2><p>Solo sumas por día. Nunca quién fue, su cuenta ni su IP. No cuenta robots, administradores ni a quien pide que no lo rastreen. Se borra a los 13 meses. Está explicado en el <a href="' . esc_url(home_url('/privacidad/#seccion-18')) . '">aviso de privacidad</a>.</p><form method="post">' . wp_nonce_field('uoco', '_wpnonce', true, false) . '<label style="display:flex;gap:10px;align-items:center;min-height:44px"><input type="checkbox" name="on" value="1"' . checked(uoco_on(), true, false) . '> Contar visitas</label><button class="button button-primary" name="uoco_g" value="1">Guardar</button></form></section></div><p class="g">Estados aproximados: <a href="https://db-ip.com" target="_blank" rel="noopener">IP Geolocation by DB-IP</a>. Tablas de junio de 2026.</p></div>';
}
}
