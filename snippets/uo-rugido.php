/**
 * UO-RUGIDO v1.2 (30 dic 2026) · Votos «El rugido de Balam» en las ofertas publicadas y en las del monitor.
 * Sergio (29 dic, 09:36): «usa el de Balam. Pero que no robe tanto espacio en cada tarjeta… en todos lados en donde aparezca cualquier oferta». Diseño elegido: https://claude.ai/artifact/8cHxdwb1h7UNujJV61fZRR
 * v1.1 (Sergio, 29 dic 09:50: «no me gustó eso de solo la carita porque no se entiende»; 09:52, sobre el diseño: «Así me gustaba, pero donde dice miau y gur que tenga las caritas correspondientes»):
 *   en las tarjetas, barrita con texto («¿Ruge o no?», «Ruge 312», «Miau 9») que al tocarla se abre ahí mismo en «Miau» y «¡Grrr!»; en el detalle, los dos botones con su carita.
 * Un voto por persona y producto. Una oferta publicada y su producto del monitor comparten votos (meta _uom5_k). Votar da 1 punto de comunidad, hasta 10 al día (no valen dinero).
 * Los totales salen de uploads/rugido/t.json, que se rehace con cada voto: abrir páginas no carga el servidor. Reemplaza a la vista el voto viejo del tema (no se importan sus números ni se borran).
 * v1.2 (Sergio, 30 dic 01:52: los usuarios quizá no entienden «Miau, floja» y «Grrr, buena»): en el detalle, línea que explica el voto y resultado con palabras; la primera vez que alguien toca un voto, globito de Balam (una vez por navegador). Apagar solo esto: uorug_guia_off=1.
 *   Lo que hacen los votos: con 3 rugidos en 14 días y más del doble que miaus, la oferta entra en «Las que más rugen», arriba de las ofertas en la portada y en /ofertas/ (sale desde 4 ofertas). No cambian el orden de las demás.
 * uorug_lista($usuario, $n, $desde) da los rugidos de una persona (Actividad, 888). Apagar: uorug_off=1. Estado: admin-ajax.php?action=uorug_estado
 */
if (!function_exists('uorug_on')) {
function uorug_on() { return !get_option('uorug_off'); }
function uorug_t() { return $GLOBALS['wpdb']->prefix . 'uo_rugidos'; }
function uorug_dir() { $u = wp_upload_dir(); return array($u['basedir'] . '/rugido', set_url_scheme($u['baseurl'] . '/rugido', 'https')); }
function uorug_monta() {
    if (get_option('uorug_v') === '1') { return; } global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . uorug_t() . " (\n id bigint unsigned NOT NULL AUTO_INCREMENT,\n clave varchar(40) NOT NULL,\n quien varchar(40) NOT NULL,\n usuario bigint unsigned NOT NULL DEFAULT 0,\n v tinyint NOT NULL DEFAULT 0,\n post bigint unsigned NOT NULL DEFAULT 0,\n red char(16) NOT NULL DEFAULT '',\n creado int unsigned NOT NULL DEFAULT 0,\n act int unsigned NOT NULL DEFAULT 0,\n PRIMARY KEY  (id),\n UNIQUE KEY uno (clave,quien),\n KEY usuario (usuario,act),\n KEY red (red,act)\n) " . $wpdb->get_charset_collate() . ';');
    list($d) = uorug_dir(); wp_mkdir_p($d); if (!is_file($d . '/t.json')) { uorug_guarda(); } update_option('uorug_v', '1', true);
}
add_action('admin_init', 'uorug_monta');
/* p32716, s:direccion-de-la-oferta o clave del monitor -> array(clave común, id de la oferta) */
function uorug_clave($k) {
    $k = trim((string) $k); $id = 0;
    if (preg_match('/^p(\d{1,10})$/', $k, $m)) { $id = (int) $m[1]; }
    elseif (preg_match('/^s:([a-z0-9\-]{2,200})$/', $k, $m)) { $p = get_page_by_path($m[1], OBJECT, 'post'); $id = $p ? (int) $p->ID : 0; }
    elseif (preg_match('/^[A-Za-z0-9_\-]{6,40}$/', $k) && function_exists('uomon4_fila') && uomon4_fila($k)) {
        global $wpdb; return array($k, (int) $wpdb->get_var($wpdb->prepare("SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id AND p.post_status='publish' WHERE m.meta_key='_uom5_k' AND m.meta_value=%s ORDER BY p.post_date DESC LIMIT 1", $k)));
    }
    if (!$id || get_post_type($id) !== 'post' || get_post_status($id) !== 'publish') { return array('', 0); }
    $c = (string) get_post_meta($id, '_uom5_k', true); return array($c !== '' && $c !== 'no' && strlen($c) <= 40 ? $c : 'p' . $id, $id);
}
function uorug_dato($c, $post) { /* título, imagen, tienda y enlace de hoy */
    if ($post && get_post_status($post) === 'publish') {
        return array('t' => html_entity_decode(wp_strip_all_tags(get_the_title($post)), ENT_QUOTES, 'UTF-8'), 'i' => (string) get_the_post_thumbnail_url($post, 'medium'), 'u' => get_permalink($post), 's' => function_exists('uodes_tienda') ? uodes_tienda($post) : '', 'p' => 0);
    }
    $r = function_exists('uomon4_fila') && $c !== '' && $c[0] !== 'p' ? uomon4_fila($c) : null; if (!$r) { return null; }
    return array('t' => wp_trim_words(html_entity_decode((string) $r->title, ENT_QUOTES, 'UTF-8'), 18, '…'), 'i' => (string) $r->thumbnail_url, 'u' => home_url('/ofertas/?ver=alertas&pr=' . rawurlencode($c)), 's' => (string) uomon4_nombre($r), 'p' => 0);
}
function uorug_guarda() {
    global $wpdb; $t = uorug_t(); $m = array(); $P = array(); $S = array(); $top = array(); $x90 = time() - 90 * DAY_IN_SECONDS; $x14 = time() - 14 * DAY_IN_SECONDS;
    foreach ((array) $wpdb->get_results("SELECT clave c, SUM(v=1) u, SUM(v=-1) d, SUM(v=1 AND act>$x14) r, MAX(post) p FROM $t WHERE v<>0 AND act>$x90 GROUP BY clave ORDER BY MAX(act) DESC LIMIT 3000") as $f) { $m[$f->c] = array((int) $f->u, (int) $f->d); if ($f->c[0] === 'p' && ctype_digit(substr($f->c, 1))) { $P[(int) substr($f->c, 1)] = $f->c; } if ($f->r >= 3 && $f->u > 2 * $f->d) { $top[] = array((int) $f->r - (int) $f->d, $f->c, (int) $f->p, (int) $f->u); } }
    foreach (array_chunk(array_keys($m), 500) as $l) { $in = implode(',', array_map(function ($c) { return "'" . esc_sql($c) . "'"; }, $l)); foreach ((array) $wpdb->get_results("SELECT m.post_id i, m.meta_value c, p.post_name s FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id AND p.post_status='publish' WHERE m.meta_key='_uom5_k' AND m.meta_value IN ($in)") as $f) { $P[(int) $f->i] = $f->c; $S[$f->s] = (int) $f->i; } }
    foreach (array_keys($P) as $i) { $n = (string) get_post_field('post_name', $i); if ($n !== '') { $S[$n] = $i; } }
    rsort($top); $T = array(); foreach ($top as $x) { if (count($T) >= 10) { break; } if ($x[2] && (string) get_post_meta($x[2], 're_post_expired', true) === '1') { continue; } $d = uorug_dato($x[1], $x[2]); if ($d && $d['i'] !== '') { $T[] = array('k' => $x[1], 't' => $d['t'], 'i' => $d['i'], 'u' => $d['u'], 's' => $d['s'], 'n' => $x[3]); } }
    list($d) = uorug_dir(); $f = $d . '/t.json'; return @file_put_contents($f . '.tmp', wp_json_encode(array('ts' => time(), 'm' => (object) $m, 'p' => (object) $P, 's' => (object) $S, 'top' => count($T) >= 4 ? $T : array()), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !== false && @rename($f . '.tmp', $f);
}
function uorug_red() { return substr(hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), wp_salt()), 0, 16); }
function uorug_quien($crea = false) {
    $u = get_current_user_id(); if ($u) { return 'u' . $u; } $c = (string) ($_COOKIE['uorug'] ?? ''); if (preg_match('/^[a-f0-9]{24}$/', $c)) { return 'v' . $c; } if (!$crea) { return ''; }
    $c = bin2hex(random_bytes(12)); setcookie('uorug', $c, array('expires' => time() + YEAR_IN_SECONDS, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax')); return 'v' . $c;
}
function uorug_vota() {
    nocache_headers(); $no = function ($m) { wp_send_json(array('ok' => false, 'm' => $m)); };
    if (!uorug_on() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_SERVER['HTTP_X_UO_RUGIDO'] ?? '') !== '1' || (function_exists('uoclic_robot') && uoclic_robot('voto'))) { $no('No se pudo votar.'); }
    $v = (int) ($_POST['v'] ?? 0); $v = $v > 0 ? 1 : ($v < 0 ? -1 : 0); list($c, $post) = uorug_clave(wp_unslash((string) ($_POST['k'] ?? ''))); if ($c === '') { $no('Esta oferta ya no está.'); }
    global $wpdb; $t = uorug_t(); $q = uorug_quien(true); $u = get_current_user_id(); $red = uorug_red(); $h = time();
    $f = $wpdb->get_row($wpdb->prepare("SELECT id, v FROM $t WHERE clave=%s AND quien=%s", $c, $q));
    if (!$f) {
        if ((int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE red=%s AND act>%d", $red, $h - DAY_IN_SECONDS)) >= ($u ? 200 : 60)) { $no('Llegaste al límite de votos de hoy. Mañana puedes seguir.'); }
        if (!$u && (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $t WHERE red=%s AND clave=%s AND usuario=0", $red, $c)) >= 3) { $no('Ya hay varios votos desde esta conexión.'); }
        if ($v) { $wpdb->query($wpdb->prepare("INSERT IGNORE INTO $t (clave,quien,usuario,v,post,red,creado,act) VALUES (%s,%s,%d,%d,%d,%s,%d,%d)", $c, $q, $u, $v, $post, $red, $h, $h)); $f = (object) array('id' => (int) $wpdb->insert_id, 'v' => 0); }
    } elseif ((int) $f->v !== $v) { $wpdb->update($t, array('v' => $v, 'act' => $h, 'post' => $post), array('id' => $f->id)); }
    $pt = 0; if ($u && $v && $f && $f->id && function_exists('uopt_da') && uopt_cuenta('uorug', $u, uopt_dia0()) < 10 && uopt_da('uorug', $u, 1, '%plural% por votar una oferta', (int) $f->id)) { $pt = 1; }
    uorug_guarda(); $n = $wpdb->get_row($wpdb->prepare("SELECT SUM(v=1) u, SUM(v=-1) d FROM $t WHERE clave=%s", $c));
    wp_send_json(array('ok' => true, 'c' => $c, 'n' => array((int) ($n->u ?? 0), (int) ($n->d ?? 0)), 'v' => $v, 'pt' => $pt, 'cta' => $u ? 1 : 0));
}
add_action('wp_ajax_uorug', 'uorug_vota'); add_action('wp_ajax_nopriv_uorug', 'uorug_vota');
add_action('wp_ajax_uorug_yo', function () { nocache_headers(); global $wpdb; $o = array(); foreach ((array) $wpdb->get_results($wpdb->prepare('SELECT clave, v FROM ' . uorug_t() . ' WHERE usuario=%d AND v<>0 ORDER BY act DESC LIMIT 400', get_current_user_id())) as $f) { $o[$f->clave] = (int) $f->v; } wp_send_json(array('ok' => true, 'v' => (object) $o)); });
add_action('wp_ajax_uorug_estado', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } uorug_monta(); global $wpdb; $t = uorug_t(); wp_send_json(array('ok' => true, 'on' => uorug_on(), 'votos' => $wpdb->get_row("SELECT SUM(v=1) rugidos, SUM(v=-1) miaus, COUNT(DISTINCT quien) personas FROM $t"), 'archivo' => uorug_guarda())); });
add_action('template_redirect', function () { /* /mis-rugidos/: lleva a su Actividad, ya filtrada */
    if (!uorug_on() || trim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/') !== 'mis-rugidos') { return; } nocache_headers(); $u = get_current_user_id();
    if (!$u) { wp_safe_redirect(home_url('/entrar/?ir=/mis-rugidos/')); exit; } $d = function_exists('bp_members_get_user_url') ? bp_members_get_user_url($u) : (function_exists('bp_core_get_user_domain') ? bp_core_get_user_domain($u) : home_url('/')); wp_safe_redirect(add_query_arg('ver', 'rugidos', trailingslashit($d) . 'activity/')); exit;
}, -9999);
add_filter('mycred_all_references', function ($r) { $r['uorug'] = 'Votar ofertas'; return $r; });
function uorug_lista($u, $n = 20, $desde = 0) {
    global $wpdb; $o = array(); if (!uorug_on() || !$u) { return $o; }
    foreach ((array) $wpdb->get_results($wpdb->prepare('SELECT clave, post, act FROM ' . uorug_t() . ' WHERE usuario=%d AND v=1 ORDER BY act DESC LIMIT %d,%d', $u, max(0, (int) $desde), max(1, min(100, (int) $n)))) as $f) { $d = uorug_dato($f->clave, (int) $f->post); if ($d) { $o[] = array('k' => $f->clave, 'ts' => (int) $f->act) + $d; } }
    return $o;
}
/* ---------- a la vista ---------- */
function uorug_pinta() {
    static $ya = false; if ($ya || !uorug_on() || is_admin() || is_feed() || get_option('uorug_v') !== '1') { return; } $ya = true; list(, $b) = uorug_dir(); $bal = content_url('/uploads/balam/');
    $pid = is_singular('post') && get_post_type() === 'post' ? (int) get_queried_object_id() : 0;
    ?>
<style id="uorug-css">
.rug{display:block;box-sizing:border-box;width:100%;margin:8px 0 0;position:relative;z-index:2;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;text-align:left}
.rug button{display:flex!important;flex-direction:row!important;align-items:center!important;float:none!important;position:static!important;gap:7px;box-sizing:border-box;width:100%;min-width:0;height:40px;margin:0!important;padding:0 10px 0 4px!important;border:0!important;border-radius:20px!important;background:#EEF1F7!important;color:#12234A!important;box-shadow:none!important;font:700 14px/1 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif!important;letter-spacing:0!important;text-transform:none!important;white-space:nowrap;cursor:pointer;-webkit-tap-highlight-color:transparent;transition:background .15s}
.rug img,#rugd .bs img{display:block!important;width:32px!important;height:32px!important;max-width:none!important;max-height:none!important;min-width:0!important;margin:0!important;padding:0!important;border:0!important;border-radius:50%!important;position:static!important;transform:none;object-fit:cover!important;background:none!important;flex:none;mix-blend-mode:normal!important}
.rug.rsi>.rp{background:#12234A!important;color:#fff!important}.rug.rmi>.rp{box-shadow:inset 0 0 0 2px #FFC72E!important}.rug .rv{display:grid;grid-template-columns:1fr 1fr;gap:6px}.rug [hidden]{display:none!important}@media(max-width:380px){.rug .rp{gap:5px;padding-right:4px!important;font-size:13px!important}}.rug .rv button{justify-content:center;gap:4px;padding:0 6px 0 3px!important;font-size:13px!important}.rug .rv .rg{background:#FFC72E!important}.rug .rv img{width:25px!important;height:25px!important}
.rug button:focus-visible{outline:3px solid #2A56C6!important;outline-offset:1px}.rug.rya .rp img{animation:rugsalta .5s ease-out}@keyframes rugsalta{30%{transform:scale(1.4) rotate(-9deg)}60%{transform:scale(1.1) rotate(7deg)}}
article .post_thumbs_wrap.rugc{display:block;float:none;width:auto;min-width:142px}article .post_thumbs_wrap.rugc .rug{margin:0}
.uo-vote{display:none!important}
#rugd{box-sizing:border-box;margin:14px 0;padding:12px;border-radius:22px;background:#fff;box-shadow:0 1px 2px rgba(24,40,84,.06),0 6px 18px rgba(24,40,84,.08);color:#12234A;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
#rugd .p{position:relative;height:138px;padding:0 136px 0 16px;border-radius:16px;background:#12234A;color:#fff;display:flex;flex-direction:column;justify-content:center;overflow:hidden;transition:background .2s}#rugd .p.m{background:#4A587A}#rugd .p strong{font-size:24px;line-height:1.1;font-weight:700;letter-spacing:-.02em;color:#fff}#rugd .p small{margin-top:5px;font-size:14px;line-height:1.35;color:#E4EAF8}#rugd .p img{position:absolute;right:2px;bottom:4px;height:126px;width:auto;max-width:none;margin:0}
#rugd .bs{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px}#rugd h2{margin:14px 2px 0!important;padding:0;font-size:17px!important;line-height:1.25;font-weight:700;color:#12234A;letter-spacing:0}#rugd .bs button{display:flex;align-items:center;justify-content:center;gap:6px;height:52px;margin:0;padding:0 8px;border:0;border-radius:15px;font-family:inherit;font-size:15px;line-height:1.1;font-weight:700!important;white-space:nowrap;padding:0 8px 0 4px!important;color:#12234A;background:#EEF1F7;cursor:pointer;box-shadow:none;text-transform:none;letter-spacing:0}#rugd .bs .r{background:#FFF1C9}#rugd .bs button[aria-pressed=true]{background:#4A587A;color:#fff}#rugd .bs .r[aria-pressed=true]{background:#FFC72E;color:#12234A}#rugd button:focus-visible{outline:3px solid #2A56C6;outline-offset:2px}
#rugt{position:fixed;left:50%;bottom:calc(100px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:2147482600;width:max-content;max-width:min(360px,calc(100vw - 32px));box-sizing:border-box;padding:11px 16px;border-radius:16px;background:#12234A;color:#fff;font:500 14.500px/1.35 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;box-shadow:0 8px 28px rgba(18,35,74,.35)}#rugt[hidden]{display:none}#rugt a{color:#FFC72E;font-weight:700;text-decoration:none;white-space:nowrap}
#rugd .gu{margin:6px 0 10px;padding:0;text-align:center;font-size:14px;line-height:1.35;color:#5C6883}
#rugg{position:fixed;left:0;top:0;z-index:2147482500;box-sizing:border-box;width:min(300px,calc(100vw - 24px));display:flex;gap:10px;align-items:center;margin:0;padding:12px 40px 12px 12px;border-radius:18px;background:#fff;color:#12234A;box-shadow:0 0 0 2px #FFC72E,0 10px 30px rgba(18,35,74,.28);font:500 14.5px/1.35 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;text-align:left;cursor:pointer;animation:ruggin .22s ease-out}#rugg[hidden]{display:none}#rugg img{flex:none;width:46px!important;height:46px!important;margin:0!important;border-radius:50%;object-fit:cover}#rugg p{margin:0;padding:0;font:inherit;color:inherit}#rugg b{font-weight:700}#rugg button{position:absolute;right:2px;top:2px;width:36px;height:36px;margin:0;padding:0;border:0;border-radius:50%;background:none;color:#5C6883;font:400 22px/1 Arial,sans-serif;box-shadow:none;cursor:pointer}#rugg button:focus-visible{outline:3px solid #2A56C6}#rugg i{position:absolute;left:var(--f,40px);width:14px;height:14px;margin-left:-7px;background:#fff;transform:rotate(45deg);bottom:-8px;border:solid #FFC72E;border-width:0 2px 2px 0}#rugg.ab i{bottom:auto;top:-8px;border-width:2px 0 0 2px}@keyframes ruggin{from{opacity:0;transform:scale(.94)}}
#rugs{margin:22px 0 8px}#rugs h2{margin:0 0 10px;font-size:22px;line-height:1.2;color:#12234A}#rugs .l{display:flex;gap:12px;overflow-x:auto;padding:2px 2px 12px;scrollbar-width:none}#rugs .l::-webkit-scrollbar{display:none}#rugs .c{position:relative;flex:none;width:148px;border-radius:20px;background:#fff;box-shadow:0 1px 2px rgba(24,40,84,.06),0 6px 18px rgba(24,40,84,.07);overflow:hidden}#rugs .c a{display:block;padding:10px 10px 12px;color:#12234A;text-decoration:none}#rugs .c a>img{display:block;width:100%;height:112px;object-fit:contain}#rugs small{display:block;margin-top:8px;font-size:12.500px;color:#5C6883}#rugs .c a>span{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:14px;line-height:1.3}
@media(prefers-reduced-motion:reduce){.rug.rya .rp img,#rugg{animation:none}}
</style>
<script data-no-optimize="1" data-cfasync="false">(function(){
var J=<?php echo wp_json_encode($b . '/t.json', JSON_UNESCAPED_SLASHES); ?>,B=<?php echo wp_json_encode($bal, JSON_UNESCAPED_SLASHES); ?>,PID=<?php echo $pid; ?>,A="/wp-admin/admin-ajax.php",D=document,T={m:{},p:{},s:{},top:[]},Y={},L=[],tm=0,GU=<?php echo get_option('uorug_guia_off') ? 0 : 1; ?>,GT=GU,gt=0,ga=null;
function lee(){try{Y=JSON.parse(localStorage.getItem("uorug"))||{}}catch(z){}}lee();addEventListener("storage",function(e){if(e.key==="uorug"){lee();todo()}});
function guarda(){try{localStorage.setItem("uorug",JSON.stringify(Y))}catch(z){}}
function canon(k){if(k.slice(0,2)==="s:"){var i=T.s[k.slice(2)];if(!i)return k;k="p"+i}return k.charAt(0)==="p"&&T.p[k.slice(1)]||k}
function mio(k){return Y[k]||Y[canon(k)]||0}function num(k){return T.m[canon(k)]||[0,0]}
function corto(n){return n<1000?String(n):(n/1000).toFixed(n<10000?1:0)+"k"}
function aviso(t,h){var e=D.getElementById("rugt");if(!e){e=D.createElement("div");e.id="rugt";e.setAttribute("role","status");D.body.appendChild(e)}e.textContent=t;if(h){e.appendChild(D.createTextNode(" "));var a=D.createElement("a");a.href=h[1];a.textContent=h[0];e.appendChild(a)}e.hidden=false;clearTimeout(tm);tm=setTimeout(function(){e.hidden=true},4200)}
/* globito que explica el voto: una vez por navegador */
function gcierra(){var g=D.getElementById("rugg");if(g)g.hidden=true;ga=null;clearTimeout(gt);removeEventListener("scroll",gpon,true);removeEventListener("resize",gpon)}
function gpon(){var g=D.getElementById("rugg");if(!g||!ga)return;var r=ga.getBoundingClientRect(),w=g.offsetWidth,h=g.offsetHeight,W=D.documentElement.clientWidth;if(!ga.isConnected||r.bottom<60||r.top>innerHeight-20){gcierra();return}var x=Math.max(12,Math.min(W-w-12,r.left+r.width/2-w/2)),ab=r.top-h-14<72;g.classList.toggle("ab",ab);g.style.left=x+"px";g.style.top=(ab?r.bottom+14:r.top-h-14)+"px";g.style.setProperty("--f",Math.max(22,Math.min(w-22,r.left+r.width/2-x))+"px")}
function guia(a){if(!GU||!a)return false;try{if(localStorage.getItem("uorug_g"))return false;localStorage.setItem("uorug_g","1")}catch(z){return false}GU=0;var g=D.createElement("div"),b=D.createElement("button"),p=D.createElement("p");g.id="rugg";g.innerHTML='<img src="'+B+'c-balam.webp" alt="" width="46" height="46"><i></i>';p.setAttribute("role","status");b.type="button";b.textContent="×";b.setAttribute("aria-label","Cerrar explicación");g.insertBefore(p,g.lastChild);g.appendChild(b);g.addEventListener("click",function(e){e.stopPropagation();gcierra()});D.addEventListener("keydown",function(e){if(e.key==="Escape")gcierra()});D.body.appendChild(g);p.innerHTML="<b>Grrr</b> es buena oferta, <b>Miau</b> es floja. Las que más rugen salen destacadas en la portada.";ga=a;gpon();addEventListener("scroll",gpon,true);addEventListener("resize",gpon);gt=setTimeout(gcierra,10000);return true}
function cara(n){return '<img src="'+B+'c-'+n+'.webp" alt="" width="32" height="32" loading="lazy">'}
function pinta(d){var n=num(d.dataset.rk),v=mio(d.dataset.rk),t=n[0]+n[1],r=t&&n[0]>=n[1],p=d.firstChild,c=t?(r?"grrr":"miau"):"balam",i=p.querySelector("img"),u=B+"c-"+c+".webp";d.classList.toggle("rsi",!!r);d.classList.toggle("rmi",!!v);p.querySelector("b").textContent=t?(r?"Ruge "+corto(n[0]):"Miau "+corto(n[1])):"¿Ruge o no?";if(i.getAttribute("src")!==u)i.setAttribute("src",u);p.setAttribute("aria-label",(t?(n[0]+" dicen que es buena y "+n[1]+" que es floja. "):"")+(v?"Cambiar tu voto":"Vota si es buena oferta"));var q=d.querySelectorAll(".rv button");q[0].setAttribute("aria-pressed",v===-1);q[1].setAttribute("aria-pressed",v===1)}
function todo(){L=L.filter(function(b){return b.isConnected});L.forEach(pinta);grande()}
function suma(k,de,a){var c=canon(k),n=(T.m[c]||[0,0]).slice();if(de===1)n[0]--;if(de===-1)n[1]--;if(a===1)n[0]++;if(a===-1)n[1]++;T.m[c]=[Math.max(0,n[0]),Math.max(0,n[1])]}
function vota(k,v){lee();var c=canon(k),de=mio(k);if(de===v)v=0;suma(k,de,v);delete Y[k];if(v)Y[c]=v;else delete Y[c];guarda();todo();
fetch(A,{method:"POST",credentials:"same-origin",headers:{"X-UO-Rugido":"1"},body:new URLSearchParams({action:"uorug",k:k,v:v})}).then(function(r){return r.json()}).then(function(j){if(!j.ok)throw j.m||"";T.m[j.c]=j.n;if(k.charAt(0)==="p")T.p[k.slice(1)]=j.c;if(j.c!==c){delete Y[c];if(v)Y[j.c]=v;if(k.slice(0,2)==="s:"&&v)Y[k]=v;guarda()}todo();if(v)aviso((v>0?"¡Grrr! Guardada en Mis rugidos.":"Miau. Gracias por avisar.")+(j.pt?" Ganaste 1 punto.":""),v>0?(j.cta?["Ver","/mis-rugidos/"]:["Entrar para no perderla","/entrar/"]):null)}).catch(function(e){lee();suma(k,v,de);if(de)Y[c]=de;else{delete Y[c];delete Y[k]}guarda();todo();aviso(typeof e==="string"&&e?e:"No se pudo votar. Inténtalo otra vez.")});return v}
function boton(k){var d=D.createElement("div"),x=0;d.className="rug";d.dataset.rk=k;d.innerHTML='<button type="button" class="rp">'+cara("balam")+'<b></b></button><span class="rv" hidden><button type="button" class="rm" aria-label="Miau, está floja">'+cara("miau")+'Miau</button><button type="button" class="rg" aria-label="Grrr, está buena">'+cara("grrr")+'Grrr</button></span>';var p=d.firstChild,r=d.lastChild;function abre(a){p.hidden=a;r.hidden=!a;clearTimeout(x);if(a)x=setTimeout(function(){abre(false)},ga===d?10000:8000)}
d.addEventListener("click",function(e){e.preventDefault();e.stopPropagation();var b=e.target.closest("button");if(!b)return;if(b===p){guia(d);abre(true);return}abre(false);vota(k,b.className==="rg"?1:-1);d.classList.remove("rya");void d.offsetWidth;d.classList.add("rya");p.focus({preventScroll:true})});L.push(d);pinta(d);return d}
function slug(h){try{var u=new URL(h,location.href);if(u.hostname!=="ultraofertas.mx")return"";var m=u.pathname.match(/^\/([a-z0-9\-]{12,200})\/$/);return m?"s:"+m[1]:""}catch(z){return""}}
function clavepr(h){try{return new URL(h,location.href).searchParams.get("pr")||""}catch(z){return""}}
function cada(s,f){D.querySelectorAll(s).forEach(function(e){if(e.dataset.rug)return;e.dataset.rug="1";f(e)})}
function busca(){
cada(".o[data-id]",function(o){var a=o.querySelector(".ac"),t=o.querySelector(".tx");var k=/^\d+$/.test(o.dataset.id)?"p"+o.dataset.id:o.dataset.k;if(t&&k&&!o.closest(".uofr"))t.appendChild(boton(k))});
cada(".uom2-card",function(o){var h=o.querySelector('a[href*="pr="]'),k=o.dataset.k||h&&clavepr(h.href),n=o.querySelector("a[href]"),z=o.querySelector(".uom2-body");if(!k)k=slug(n?n.href:o.href||"");if(k&&z){var g=z.querySelector(".uom2-btn"),b=boton(k);b.style.marginBottom="8px";z.insertBefore(b,g||null)}});
cada("li.dc[data-id]",function(o){var t=o.querySelector(".dt");if(t)t.appendChild(boton("p"+o.dataset.id))});
cada("#uo-grid .uo-card",function(o){var k=slug(o.href||""),i=o.querySelector(".uo-info");if(k&&i)i.appendChild(boton(k))});
cada("#uocat .up>a",function(o){var k=slug(o.href);if(k)o.appendChild(boton(k))});
cada("article .post_thumbs_wrap",function(o){var i=o.querySelector("[data-post_id]"),k=i?"p"+i.getAttribute("data-post_id"):"",a=o.closest("article").querySelector('h3 a,h2 a,a.img-centered-flex');if(!k&&a)k=slug(a.href);if(k){var g=o.closest("article").querySelector(".meta_for_grid"),b=boton(k);o.innerHTML="";if(g){b.style.margin="4px 0 10px";g.parentElement.insertBefore(b,g)}else{o.classList.add("rugc");o.appendChild(b)}}});
}
function dice(n){var a=n[0]?n[0]+(n[0]===1?" persona dice":" personas dicen")+" que es buena":"";return n[1]?(a?a+" y "+n[1]+" que está floja.":n[1]+(n[1]===1?" persona dice":" personas dicen")+" que está floja."):a+"."}
function kd(){if(PID)return"p"+PID;return D.getElementById("uofp")?clavepr(location.href):""}
function grande(){var e=D.getElementById("rugd"),k=kd();if(!k)return;if(!e){var z=PID?D.querySelector(".uo-cta-zone"):D.querySelector("#uofp section.pd");if(!z)return;e=D.createElement("section");e.id="rugd";e.setAttribute("aria-label","Vota esta oferta");e.innerHTML='<div class="p"><strong></strong><small aria-live="polite"></small><img alt="" height="126"></div>'+(GT?'<p class="gu">¿Vale la pena esta oferta? Vota y ayuda a que las buenas suban.</p>':"<h2>¿Balam debe rugir por esta oferta?</h2>")+'<div class="bs"><button type="button">'+cara("miau")+'Miau, floja</button><button type="button" class="r">'+cara("grrr")+'¡Grrr, buena!</button></div>';z.insertAdjacentElement("afterend",e);var bb=e.querySelectorAll("button");bb[0].onclick=function(){vota(k,-1);guia(e.querySelector(".bs"))};bb[1].onclick=function(){vota(k,1);guia(e.querySelector(".bs"))}}
var v=mio(k),n=num(k),p=e.querySelector(".p"),q=e.querySelectorAll("button"),i=e.querySelector("img"),f=B+(v===1?"b-guino":v===-1?"b-triste":"b-front")+".webp";p.classList.toggle("m",v===-1);e.querySelector("strong").textContent=v===1?(GT?"¡Grrr, buena!":"¡Grrr!"):v===-1?(GT?"Miau, floja":"Miau…"):"¿Ruge o no?";e.querySelector("small").textContent=GT&&n[0]+n[1]?dice(n):n[0]?n[0]+(n[0]===1?" rugido":" rugidos")+(n[1]?" y "+n[1]+(n[1]===1?" miau":" miaus"):""):n[1]?n[1]+(n[1]===1?" miau":" miaus"):"Sé el primero en votar esta oferta.";if(i.src!==f)i.src=f;var gu=e.querySelector(".gu");if(gu){var ra=D.createRange();ra.selectNodeContents(e.querySelector("strong"));gu.style.textAlign=ra.getBoundingClientRect().left-gu.getBoundingClientRect().left<20?"left":"center"}q[0].setAttribute("aria-pressed",v===-1);q[1].setAttribute("aria-pressed",v===1)}
function tira(){var h=D.getElementById("ofertas"),m=D.querySelector(".uom2-card");if(!T.top||!T.top.length||D.getElementById("rugs"))return;var z=location.pathname==="/"&&h?h:location.pathname==="/ofertas/"&&!location.search&&m?m.parentElement:null;if(!z)return;var s=D.createElement("section");s.id="rugs";s.innerHTML='<h2>Las que más rugen</h2><div class="l"></div>';var l=s.querySelector(".l");T.top.forEach(function(o){var c=D.createElement("div"),a=D.createElement("a"),i=D.createElement("img"),t=D.createElement("small"),n=D.createElement("span");c.className="c";a.href=o.u;i.src=o.i;i.alt="";i.loading="lazy";t.textContent=o.s;n.textContent=o.t;a.append(i,t,n);var w=D.createElement("div");w.style.padding="0 10px 10px";w.appendChild(boton(o.k));c.append(a,w);l.appendChild(c)});z.parentElement.insertBefore(s,z)}
var w=0;function luego(){clearTimeout(w);w=setTimeout(busca,120)}
busca();grande();new MutationObserver(luego).observe(D.body,{childList:true,subtree:true});
fetch(J+"?v="+Math.floor(Date.now()/6e4)).then(function(r){return r.json()}).then(function(j){T=j;["m","p","s"].forEach(function(x){if(!T[x])T[x]={}});todo();tira()}).catch(function(){});
var ses=0;try{ses=sessionStorage.getItem("uorug_s")}catch(z){}if(!ses&&(D.body.classList.contains("logged-in")||D.querySelector('a[href*="logout"],a[href*="/salir"],[data-salir]')))fetch(A+"?action=uorug_yo",{credentials:"same-origin",cache:"no-store"}).then(function(r){return r.json()}).then(function(j){if(!j.ok)return;Y=j.v||{};guarda();try{sessionStorage.setItem("uorug_s","1")}catch(z){}todo()}).catch(function(){});
})();</script>
    <?php
}
add_action('wp_footer', 'uorug_pinta', 28);
add_action('template_redirect', function () { /* la portada tiene plantilla propia, sin wp_footer */
    if (!uorug_on() || is_admin() || is_feed() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) !== 'ultraofertas.mx' || trim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/') !== '' || isset($_GET['clasico'])) { return; }
    ob_start(); uorug_pinta(); $w = (string) ob_get_clean(); if ($w === '') { return; }
    ob_start(function ($h) use ($w) { $i = strripos($h, '</body>'); return $i === false || strpos($h, 'id="uorug-css"') !== false ? $h : substr($h, 0, $i) . $w . substr($h, $i); });
}, -9998);
}
