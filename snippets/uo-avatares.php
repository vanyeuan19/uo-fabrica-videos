/**
 * UO-AVATARES v1.0 (30 dic 2026, pedido de Sergio) · Avatares propios, elegir uno o subir tu foto
 * «muchos usuarios que no tienen foto de perfil… quiero que tú me rediseñes varios… con el mismo feeling que tiene nuestro sitio… y puedan elegir uno de ahí… o que ellos suban su propia foto».
 * - Quien no tiene foto recibe uno fijo por su número de cuenta (uomia_def). Quien ya tiene foto se queda igual.
 * - A quien Google le mandó solo su letra en un cuadro de color también le toca avatar (uomia_ini); el archivo no se borra.
 * - El elegido se guarda en usermeta uomia (solo la clave). Si además tiene foto, la foto se conserva y puede volver a ella.
 * - Todo pasa por BuddyPress (bp_core_fetch_avatar), así sale igual en comentarios, tarjeta, mensajes, campana, comunidad y encabezado.
 * - Ya no se pregunta a Gravatar, que recibía una huella del correo. Excepción: cuentas con foto propia allá (opción uomia_grav).
 * - Página /mi-foto/. Dibujos: avatares/dibuja.py del repo, en uploads/uo-avatares/<clave>.webp (400) y <clave>-p.webp (96).
 * - Las 26 de uomia_lista() no se reordenan ni se quitan: el orden decide el avatar por defecto. Los nuevos van en uomia_extra().
 * Apagar: uomia_off=1. Doc: areas/cuenta/avatares.md
 */
if (!function_exists('uomia_on')) {
function uomia_on() { return !get_option('uomia_off') && function_exists('bp_core_fetch_avatar'); }
function uomia_lista() { return array('ajolote' => 'Ajolote', 'xolo' => 'Xolo', 'colibri' => 'Colibrí', 'buho' => 'Búho', 'lobo' => 'Lobo mexicano', 'conejo' => 'Conejo', 'tortuga' => 'Tortuga marina', 'aguila' => 'Águila', 'venado' => 'Venado', 'monarca' => 'Mariposa monarca', 'cacomixtle' => 'Cacomixtle', 'iguana' => 'Iguana', 'toro' => 'Toro', 'gallo' => 'Gallo', 'flamenco' => 'Flamenco', 'chapulin' => 'Chapulín', 'serpiente' => 'Serpiente', 'nopal' => 'Nopal', 'mascara' => 'Máscara de lucha', 'sol' => 'Sol', 'concha' => 'Concha', 'chile' => 'Chile', 'cempasuchil' => 'Cempasúchil', 'jarrito' => 'Jarrito', 'pinata' => 'Piñata', 'maguey' => 'Maguey'); }
function uomia_extra() { return array(); }
function uomia_todos() { return uomia_lista() + uomia_extra(); }
function uomia_url($k, $z = 96) { return content_url('/uploads/uo-avatares/' . $k . ($z > 0 && $z <= 96 ? '-p' : '') . '.webp?v=1'); }
function uomia_def($x) { $l = array_keys(uomia_lista()); return $l[crc32('uomia' . $x) % count($l)]; }
function uomia_elegido($u) { $k = (string) get_user_meta((int) $u, 'uomia', true); return $k !== '' && isset(uomia_todos()[$k]) ? $k : ''; }
function uomia_propia($u) { $d = bp_core_avatar_upload_path() . '/avatars/' . (int) $u; return is_dir($d) && (bool) glob($d . '/*-bpfull*'); }
/* Google manda un cuadro de color con la letra a quien no tiene foto: tampoco es una foto. Se mira una vez por archivo (usermeta uomia_i); no se borra nada */
function uomia_letra($f) {
    $i = is_file($f) && filesize($f) < 400000 ? @imagecreatefromstring((string) file_get_contents($f)) : false; if (!$i) { return false; } $q = imagecreatetruecolor(48, 48); imagecopyresampled($q, $i, 0, 0, 0, 0, 48, 48, imagesx($i), imagesy($i)); imagedestroy($i);
    $z = imagecolorat($q, 3, 3); $c = array($z >> 16 & 255, $z >> 8 & 255, $z & 255); $es = false; foreach (array(0x78909C, 0x546E7A, 0x455A64, 0x5C6BC0, 0x7B1FA2, 0xAB47BC, 0x7E57C2, 0x512DA8, 0xEC407A, 0xC2185B, 0xF4511E, 0xEF6C00, 0xBF360C, 0x689F38, 0x33691E, 0x00897B, 0x004D40, 0x0097A7, 0x0288D1, 0x01579B, 0x5D4037) as $g) { if (max(abs(($g >> 16 & 255) - $c[0]), abs(($g >> 8 & 255) - $c[1]), abs(($g & 255) - $c[2])) <= 14) { $es = true; break; } }
    $d = $w = 0; if ($es) { for ($x = 0; $x < 48; $x++) { for ($y = 0; $y < 48; $y++) { $z = imagecolorat($q, $x, $y); $a = array($z >> 16 & 255, $z >> 8 & 255, $z & 255); if (max(abs($a[0] - $c[0]), abs($a[1] - $c[1]), abs($a[2] - $c[2])) < 14) { $d++; } elseif (min($a) > 225) { $w++; } } } } imagedestroy($q); return $es && $d > 1500 && $w > 8 && $d + $w > 1930;
}
function uomia_ini($u) { /* ¿su «foto» es la letra de Google? */
    static $m = array(); $u = (int) $u; if (isset($m[$u])) { return $m[$u]; } $f = glob(bp_core_avatar_upload_path() . '/avatars/' . $u . '/*-bpfull*'); if (!$f) { return $m[$u] = false; } $b = basename($f[0]); $v = explode('|', (string) get_user_meta($u, 'uomia_i', true)); if ($v[0] !== $b) { $v = array($b, uomia_letra($f[0]) ? '1' : '0'); update_user_meta($u, 'uomia_i', implode('|', $v)); } return $m[$u] = ($v[1] ?? '0') === '1';
}
/* el avatar que toca pintar encima de lo que haya guardado, o '' si se usa su foto */
function uomia_toca($u) { return uomia_elegido($u) ?: (uomia_ini($u) ? uomia_def($u) : ''); }
function uomia_grav($u) { return in_array((int) $u, array_map('intval', (array) get_option('uomia_grav', array())), true); }
function uomia_ancho($p) { return !empty($p['width']) ? (int) $p['width'] : (($p['type'] ?? '') === 'full' ? 150 : 55); }
function uomia_es($p) { return uomia_on() && ($p['object'] ?? 'user') === 'user' && (int) ($p['item_id'] ?? 0) > 0; }

/* ---------- la foto de cada quien ---------- */
add_filter('bp_core_fetch_avatar_no_grav', function ($v, $p) { return uomia_es($p) && !uomia_grav($p['item_id']) ? true : $v; }, 20, 2);
add_filter('bp_core_default_avatar', function ($a, $p) { if (!is_array($p) || !uomia_es($p) || uomia_grav($p['item_id'])) { return $a; } return uomia_url(uomia_elegido($p['item_id']) ?: uomia_def($p['item_id']), uomia_ancho($p)); }, 20, 2);
add_filter('bp_core_fetch_avatar_url', function ($a, $p) { return uomia_es($p) && ($k = uomia_toca($p['item_id'])) !== '' ? uomia_url($k, uomia_ancho($p)) : $a; }, 20, 2);
add_filter('bp_core_fetch_avatar', function ($h, $p) { if (!uomia_es($p) || ($k = uomia_toca($p['item_id'])) === '') { return $h; } return preg_replace('~\ssrc="[^"]*"~', ' src="' . esc_url(uomia_url($k, uomia_ancho($p))) . '"', $h, 1); }, 20, 2);
/* BuddyPress compara contra su muñeco gris; aquí la respuesta es si subió foto. La tarjeta de quien comenta sí debe pintar el avatar */
add_filter('bp_get_user_has_avatar', function ($v, $u) { if (!uomia_on()) { return $v; } if (wp_doing_ajax() && ($_REQUEST['action'] ?? '') === 'uotm') { return true; } return uomia_propia($u) && !uomia_ini($u) || uomia_grav($u) && $v; }, 20, 2);
/* quien comentó sin cuenta: también uno fijo, sin mandar nada a Gravatar */
add_filter('get_avatar_data', function ($d, $x) {
    if (!uomia_on() || empty($d['url']) || strpos($d['url'], 'gravatar.com') === false) { return $d; } $u = is_numeric($x) ? (int) $x : ($x instanceof WP_User ? $x->ID : ($x instanceof WP_Comment ? (int) $x->user_id : ($x instanceof WP_Post ? (int) $x->post_author : 0))); if ($u && uomia_grav($u)) { return $d; }
    $q = $x instanceof WP_Comment ? strtolower($x->comment_author_email . $x->comment_author) : (is_string($x) ? strtolower($x) : (string) $u); if (is_string($x) && is_email($x) && ($w = get_user_by('email', $x)) && uomia_grav($w->ID)) { return $d; }
    $d['url'] = uomia_url(uomia_def($q), (int) ($d['size'] ?? 96)); $d['found_avatar'] = true; return $d;
}, 99, 2);

/* ---------- guardar ---------- */
function uomia_tope($k, $n, $s) { $k = 'uomia_' . $k; $v = (int) get_transient($k); if ($v >= $n) { return false; } set_transient($k, $v + 1, $s); return true; }
/* devuelve '' si quedó, o el motivo. Se vuelve a dibujar entera: la foto guardada no lleva ubicación ni otros datos del teléfono */
function uomia_guarda_foto($u, $f) {
    if (!is_file($f) || filesize($f) > 6 * MB_IN_BYTES) { return 'La foto pesa demasiado. Prueba con otra.'; } $i = @getimagesize($f);
    if (!$i || !in_array($i[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), true)) { return 'Usa una foto JPG, PNG o WebP.'; } if (min($i[0], $i[1]) < 120) { return 'La foto es muy pequeña. Usa una de al menos 120 píxeles.'; } if ($i[0] * $i[1] > 24000000) { return 'La foto es demasiado grande. Prueba con otra.'; }
    $o = @imagecreatefromstring((string) file_get_contents($f)); if (!$o) { return 'No pudimos leer esa foto. Prueba con otra.'; }
    $l = min($i[0], $i[1]); $n = imagecreatetruecolor(400, 400); imagefill($n, 0, 0, imagecolorallocate($n, 255, 255, 255)); imagecopyresampled($n, $o, 0, 0, (int) (($i[0] - $l) / 2), (int) (($i[1] - $l) / 2), 400, 400, $l, $l); imagedestroy($o);
    /* mismos nombres que usa BuddyPress; 300 y 110 para que se vea nítida */
    $d = bp_core_avatar_upload_path() . '/avatars/' . (int) $u; if (!wp_mkdir_p($d)) { imagedestroy($n); return 'No se pudo guardar. Inténtalo otra vez.'; } $viejas = array_merge((array) glob($d . '/*-bpfull*'), (array) glob($d . '/*-bpthumb*')); $h = $d . '/' . time() . bin2hex(random_bytes(4)); $ok = true;
    foreach (array('full' => 300, 'thumb' => 110) as $k => $z) { $q = imagecreatetruecolor($z, $z); imagecopyresampled($q, $n, 0, 0, 0, 0, $z, $z, 400, 400); $ok = imagejpeg($q, $h . '-bp' . $k . '.jpg', 88) && $ok; imagedestroy($q); } imagedestroy($n);
    if (!$ok) { @unlink($h . '-bpfull.jpg'); @unlink($h . '-bpthumb.jpg'); return 'No se pudo guardar. Inténtalo otra vez.'; } foreach ($viejas as $x) { @unlink($x); }
    delete_user_meta($u, 'uomia'); if (function_exists('uofk_perfil')) { wp_schedule_single_event(time() + 5, 'uofk_perfil', array((int) $u, 'av', 0)); } return '';
}
function uomia_estado($u) { $f = uomia_propia($u) && !uomia_ini($u); return array('ok' => true, 'k' => uomia_elegido($u) ?: ($f || uomia_grav($u) ? '' : uomia_def($u)), 'p' => $f, 'g' => bp_core_fetch_avatar(array('item_id' => $u, 'type' => 'full', 'html' => false)), 'c' => bp_core_fetch_avatar(array('item_id' => $u, 'type' => 'thumb', 'html' => false))); }
add_action('wp_ajax_uomia', function () {
    nocache_headers(); $no = function ($m) { wp_send_json(array('ok' => false, 'm' => $m)); }; $u = get_current_user_id(); if (!uomia_on() || !$u || !wp_verify_nonce((string) ($_POST['n'] ?? ''), 'uomia')) { $no('Recarga la página e inténtalo otra vez.'); } $op = sanitize_key((string) ($_POST['op'] ?? ''));
    if ($op === 'elige') { $k = sanitize_key((string) ($_POST['k'] ?? '')); if (!isset(uomia_todos()[$k])) { $no('Ese avatar no existe.'); } if (!uomia_tope('e' . $u, 60, HOUR_IN_SECONDS)) { $no('Espera un momento antes de cambiarlo otra vez.'); } update_user_meta($u, 'uomia', $k); }
    elseif ($op === 'mia') { if (!uomia_propia($u)) { $no('No tienes una foto guardada.'); } delete_user_meta($u, 'uomia'); }
    elseif ($op === 'quita') { if (uomia_propia($u)) { bp_core_delete_existing_avatar(array('item_id' => $u, 'object' => 'user')); } }
    elseif ($op === 'foto') { if (!uomia_tope('f' . $u, 10, DAY_IN_SECONDS)) { $no('Ya cambiaste tu foto varias veces hoy. Inténtalo mañana.'); } $f = $_FILES['foto'] ?? null; if (!is_array($f) || ($f['error'] ?? 1) || !is_uploaded_file($f['tmp_name'])) { $no('La foto no llegó completa. Inténtalo otra vez.'); } $m = uomia_guarda_foto($u, $f['tmp_name']); if ($m !== '') { $no($m); } }
    else { $no(''); }
    wp_send_json(uomia_estado($u));
});

/* ---------- pantalla ---------- */
function uomia_css() { return '<style id="uomia-css">.uomia{color:#12234A;font-size:16px;line-height:1.45;-webkit-text-size-adjust:100%}.uomia *{box-sizing:border-box}.uomia button{font-family:inherit;text-transform:none;letter-spacing:0;cursor:pointer}.uomia :focus-visible{outline:3px solid #1F4FD8;outline-offset:3px}.uomia [hidden]{display:none!important}
.uomiap{max-width:860px;margin:26px auto 130px;padding:0 20px}.uomiap h1{font-size:30px!important;line-height:1.15!important;margin:0 0 4px!important;color:#12234A!important;font-weight:700;letter-spacing:-.02em}.uomiap h2{font-size:21px!important;margin:30px 0 4px!important;color:#12234A!important;font-weight:700;letter-spacing:-.01em}.uomia p{margin:0 0 14px!important;color:#4A5674}
.uomiap .ho{display:flex;align-items:center;gap:22px;margin:18px 0 0;padding:20px;border-radius:26px;background:#fff;box-shadow:0 1px 4px rgba(18,35,74,.08)}.uomiap .ho>img{flex:none;width:132px!important;height:132px!important;border-radius:50%!important;object-fit:cover;background:#EEF1F8}@media(max-width:520px){.uomiap .ho{gap:16px;padding:18px}.uomiap .ho>img{width:104px!important;height:104px!important}}.uomiap .ho b{display:block;font-size:20px;line-height:1.25;overflow-wrap:anywhere}.uomiap .ho p{font-size:15px}
.uomia .bo{display:flex;flex-wrap:wrap;gap:10px}.uomia .bt{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 20px;border:0;border-radius:24px;background:#EEF1F8;color:#12234A!important;font-size:16px;font-weight:600;text-decoration:none!important}.uomia .bt.p{background:#FFC72E}.uomia .ms{min-height:24px;margin:12px 0 0!important;font-size:15px;color:#12234A}.uomia .ms.no{color:#A8321A}
.uomia .ga{display:grid;grid-template-columns:repeat(auto-fill,minmax(78px,1fr));gap:14px;margin:14px 0 0;padding:0}.uomia .ga button{position:relative;aspect-ratio:1;width:100%;padding:0;border:0;border-radius:50%;background:none}.uomia .ga img{display:block;width:100%!important;height:100%!important;border-radius:50%!important;transition:transform .16s}.uomia .ga button[aria-checked=true] img{transform:scale(.86)}.uomia .ga button[aria-checked=true]{box-shadow:inset 0 0 0 4px #1F4FD8}.uomia .ga button[aria-checked=true]:after{content:"";position:absolute;right:0;bottom:0;width:26px;height:26px;border-radius:50%;border:3px solid #fff;background:#1F4FD8 url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 20 20\' fill=\'none\' stroke=\'%23fff\' stroke-width=\'3\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3E%3Cpath d=\'M5 10.500l3.500 3.500L15 7\'/%3E%3C/svg%3E") center/16px no-repeat}@media(min-width:700px){.uomia .ga{grid-template-columns:repeat(auto-fill,minmax(98px,1fr));gap:18px}}
.uomia .tira{display:flex;gap:12px;overflow-x:auto;margin:12px -20px 0;padding:4px 20px 12px;scrollbar-width:none;-webkit-overflow-scrolling:touch}.uomia .tira::-webkit-scrollbar{display:none}.uomia .tira button{flex:none;width:74px}.uomias{margin:18px 0 20px;padding:18px 20px;border-radius:24px;background:#fff;box-shadow:0 1px 4px rgba(18,35,74,.08);overflow:hidden}.uomias b{display:block;font-size:18px}.uomias p{margin:2px 0 0!important}.uomias .en{display:inline-flex;align-items:center;min-height:44px;color:#1F4FD8!important;font-weight:600;text-decoration:underline}
dialog.uomiad{width:min(420px,100vw);max-width:none;margin:auto auto 0;border:0;border-radius:28px 28px 0 0;padding:22px 22px calc(22px + env(safe-area-inset-bottom));background:#fff;z-index:100002}dialog.uomiad::backdrop{background:rgba(12,22,48,.6)}@media(min-width:700px){dialog.uomiad{margin:auto;border-radius:28px}}.uomiad h2{margin:0 0 4px!important;font-size:22px!important;color:#12234A!important}.uomiad canvas{display:block;width:min(300px,80vw);height:auto;aspect-ratio:1;margin:12px auto;border-radius:50%;background:#EEF1F8;touch-action:none;cursor:grab}.uomiad label{display:block;font-size:15px;font-weight:600}.uomiad input[type=range]{width:100%;height:44px;margin:0 0 10px;accent-color:#1F4FD8}.uomiad .bo .bt{flex:1}</style>'; }
function uomia_galeria($u, $c) { $s = uomia_estado($u)['k']; $o = '<div class="' . $c . '" role="radiogroup" aria-label="Avatares">'; foreach (uomia_todos() as $k => $n) { $o .= '<button type="button" role="radio" aria-checked="' . ($s === $k ? 'true' : 'false') . '" data-k="' . $k . '" aria-label="' . esc_attr($n) . '" title="' . esc_attr($n) . '"><img src="' . esc_url(uomia_url($k, $c === 'ga' ? 200 : 96)) . '" alt="" width="98" height="98" data-no-lazy="1" decoding="async"></button>'; } return $o . '</div>'; }
function uomia_js() { return '<script data-no-optimize="1" data-cfasync="false">(function(){var C=document.getElementById("uomia"),U="' . esc_url_raw(admin_url('admin-ajax.php')) . '";if(!C)return;' . <<<'JS'
var Q=function(s){return C.querySelector(s)},M=Q(".ms"),oc=0,seg=0;
function di(t,no){M.textContent=t||"";M.classList.toggle("no",!!no)}
/* el sitio puede haber puesto srcset o <picture>: se quitan para que se vea el cambio */
function pon(i,u){i.removeAttribute("srcset");var p=i.parentNode;if(p&&p.tagName==="PICTURE")p.querySelectorAll("source").forEach(function(x){x.remove()});i.src=u}
function marca(k){C.querySelectorAll("[data-k]").forEach(function(b){b.setAttribute("aria-checked",b.dataset.k===k)})}
function pinta(j){marca(j.k);var g=Q("[data-g]");if(g)pon(g,j.g);
var v=C.dataset.c;if(v)document.querySelectorAll("img").forEach(function(i){if(!C.contains(i)&&(i.src===v||i.getAttribute("src")===v))pon(i,j.c)});C.dataset.c=j.c;
var q=Q("[data-op=quita]"),m=Q("[data-op=mia]");if(q)q.hidden=!j.p;if(m)m.hidden=!(j.p&&j.k)}
function manda(op,x,bien){if(oc)return;oc=1;di("Guardando…");var f=new FormData;f.append("action","uomia");f.append("op",op);f.append("n",C.dataset.n);if(x&&x.k)f.append("k",x.k);if(x&&x.foto)f.append("foto",x.foto,"foto.jpg");
fetch(U,{method:"POST",credentials:"same-origin",body:f}).then(function(r){return r.json()}).then(function(j){oc=0;if(!j.ok){di(j.m||"No se pudo. Inténtalo otra vez.",1);return}pinta(j);di(bien)}).catch(function(){oc=0;di("No hubo conexión. Inténtalo otra vez.",1)})}
C.addEventListener("click",function(e){var b=e.target.closest("[data-k],[data-op]");if(!b)return;
if(b.dataset.k){if(oc)return;marca(b.dataset.k);manda("elige",{k:b.dataset.k},"Listo. Ya se ve en todo el sitio.");return}
var o=b.dataset.op;if(o==="mia")manda("mia",0,"Listo. Volviste a tu foto.");
if(o==="quita"){if(!seg){seg=1;b.textContent="Sí, quitar mi foto";di("Se borra de UltraOfertas y queda tu avatar.");setTimeout(function(){seg=0;b.textContent="Quitar mi foto"},6000);return}seg=0;b.textContent="Quitar mi foto";manda("quita",0,"Quitamos tu foto.")}
if(o==="sube")Q("input[type=file]").click()});
var t=Q(".tira [aria-checked=true]");if(t)t.parentNode.scrollLeft=t.offsetLeft-t.parentNode.offsetLeft-90;
var F=Q("input[type=file]"),D=Q("dialog");if(!F||!D)return;var K=D.querySelector("canvas"),X=K.getContext("2d"),Z=D.querySelector("input[type=range]"),I=null,x=0,y=0,z=1,a=null;
function lim(){var e=K.width/Math.min(I.width,I.height)*z,w=I.width*e,h=I.height*e;x=Math.min(0,Math.max(K.width-w,x));y=Math.min(0,Math.max(K.height-h,y));return[w,h]}
function dib(){var q=lim();X.fillStyle="#fff";X.fillRect(0,0,K.width,K.height);X.drawImage(I,x,y,q[0],q[1])}
F.addEventListener("change",function(){var f=F.files[0];F.value="";if(!f)return;if(f.size>30e6){di("La foto pesa demasiado. Prueba con otra.",1);return}var u=URL.createObjectURL(f),i=new Image;i.onload=function(){I=i;z=1;Z.value=1;if(Math.min(i.width,i.height)<120){di("La foto es muy pequeña. Usa una de al menos 120 píxeles.",1);return}var e=K.width/Math.min(i.width,i.height);x=(K.width-i.width*e)/2;y=(K.height-i.height*e)/2;di("");dib();D.showModal()};i.onerror=function(){di("No pudimos leer esa foto. Usa JPG, PNG o WebP.",1)};i.src=u});
Z.addEventListener("input",function(){var n=+Z.value,c=K.width/2;x=c-(c-x)*n/z;y=c-(c-y)*n/z;z=n;dib()});
K.addEventListener("pointerdown",function(e){a=[e.clientX,e.clientY];K.setPointerCapture(e.pointerId)});K.addEventListener("pointermove",function(e){if(!a)return;var r=K.width/K.getBoundingClientRect().width;x+=(e.clientX-a[0])*r;y+=(e.clientY-a[1])*r;a=[e.clientX,e.clientY];dib()});["pointerup","pointercancel"].forEach(function(n){K.addEventListener(n,function(){a=null})});
D.addEventListener("click",function(e){if(e.target===D||e.target.closest("[data-no]"))D.close();if(e.target.closest("[data-si]"))K.toBlob(function(b){D.close();if(b)manda("foto",{foto:b},"Listo. Tu foto ya se ve en todo el sitio.");else di("No se pudo leer la foto. Prueba con otra.",1)},"image/jpeg",.92)});
JS
    . '})()</script>'; }
/* tira para los primeros pasos (la pide el 862) */
add_filter('uorg_antes', function ($h, $u) { if (!uomia_on()) { return $h; } $s = uomia_estado($u); return $h . uomia_css() . '<div class="uomia uomias" id="uomia" data-n="' . wp_create_nonce('uomia') . '" data-c="' . esc_attr($s['c']) . '"><b>Elige tu avatar</b><p>Así te ven en los comentarios. Toca uno o sube tu foto.</p>' . uomia_galeria($u, 'ga tira') . '<p class="ms" role="status"></p><a class="en" href="' . esc_url(home_url('/mi-foto/?de=pasos')) . '">Subir mi foto</a></div>' . uomia_js(); }, 10, 2);
add_action('template_redirect', function () {
    if (!uomia_on()) { return; } $r = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($r !== 'mi-foto') { if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && preg_match('~/profile/change-avatar$~', $r) && function_exists('bp_is_my_profile') && bp_is_my_profile()) { nocache_headers(); wp_safe_redirect(home_url('/mi-foto/'), 302); exit; } return; }
    nocache_headers(); header('X-Robots-Tag: noindex'); if (!is_user_logged_in()) { wp_safe_redirect(home_url('/entrar/?ir=/mi-foto/'), 302); exit; }
    global $wp_query; $wp_query->is_404 = false; status_header(200); add_filter('pre_get_document_title', function () { return 'Tu foto de perfil | UltraOfertas'; }, 99); $u = get_current_user_id(); $s = uomia_estado($u); $w = wp_get_current_user(); $pa = ($_GET['de'] ?? '') === 'pasos'; $b = function_exists('uocu_url') ? uocu_url($u) : home_url('/'); add_filter('uopu_sin', '__return_true'); get_header();
    echo uomia_css() . '<style>html body .uopb-fab.uopb-fab{visibility:hidden!important;pointer-events:none!important}.uopb-fab *{visibility:hidden!important}</style><div class="uomia uomiap" id="uomia" data-n="' . wp_create_nonce('uomia') . '" data-c="' . esc_attr($s['c']) . '"><h1>Tu foto de perfil</h1><p>Sale junto a tu nombre en comentarios, mensajes y tu perfil.</p><div class="ho"><img data-g src="' . esc_url($s['g']) . '" alt="Tu foto actual" width="132" height="132" data-no-lazy="1"><div><b>' . esc_html(function_exists('uocu_nombre') ? uocu_nombre($u) : $w->display_name) . '</b><p>Sube una foto tuya o elige un avatar.</p><div class="bo"><button type="button" class="bt p" data-op="sube">Subir mi foto</button><button type="button" class="bt" data-op="mia"' . ($s['p'] && $s['k'] ? '' : ' hidden') . '>Usar mi foto</button><button type="button" class="bt" data-op="quita"' . ($s['p'] ? '' : ' hidden') . '>Quitar mi foto</button></div></div></div><p class="ms" role="status"></p><input type="file" accept="image/jpeg,image/png,image/webp,image/heic" hidden aria-label="Foto"><h2>Elige un avatar</h2><p>Se guarda al tocarlo.</p>' . uomia_galeria($u, 'ga') . '<p style="margin:26px 0 0!important"><a class="bt" href="' . esc_url($pa ? home_url('/primeros-pasos/') : $b) . '">' . ($pa ? 'Volver a primeros pasos' : 'Ver mi perfil') . '</a></p><dialog class="uomiad" aria-label="Acomoda tu foto"><h2>Acomoda tu foto</h2><p style="margin:0!important">Muévela con el dedo.</p><canvas width="600" height="600"></canvas><label>Acercar<input type="range" min="1" max="4" step="0.01" value="1"></label><div class="bo"><button type="button" class="bt" data-no>Cancelar</button><button type="button" class="bt p" data-si>Guardar</button></div></dialog></div>' . uomia_js(); get_footer(); exit;
}, 2);
}
