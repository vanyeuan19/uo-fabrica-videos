/**
 * UO-DESCRIPCION-SEGURA v1.0 (30 dic 2026) · Ninguna oferta publicada se queda sin una descripción buena.
 * Sergio (30 dic, 03:11): «verifícame todas las ofertas, ya sean manuales o en automático… Todas deben generar la descripción».
 * Origen: la oferta 33030 entró con la lista copiada de Mercado Libre. El llenado (21) no reconoce los enlaces meli.la, así que ni trajo datos ni llamó a la IA; y en las demás tiendas nunca se llamaba.
 * - uode_falla($c): vacía, corta, código de la tienda, solo viñetas, versión básica, repetida, códigos rotos o comienzo a medias («Pero…»).
 * - Al publicar (a mano, navegador, automático, SHEIN, Mercado Libre…) se revisa a los segundos, y cada 10 minutos se repasan las de los últimos 3 días.
 * - La que falla se escribe con la redacción variada (896) y SOLO con modelos gratis. Lo que alguien escribió con sus palabras se conserva arriba. El texto anterior queda en _uodv_antes.
 * - Tres intentos; si no pasa, queda un texto básico y limpio, y Sergio recibe un solo aviso al día.
 * - Las viejas van a la cola de la madrugada de 896 (uodv_ren_tope por noche).
 * - Formulario: en cualquier tienda la IA llena «Características» sola si está vacía, y hay botón.
 * Apagar todo: uode_off=1 · solo el formulario: uode_sin_form=1. Doc: areas/contenido/descripcion-segura.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uode_on')) {
function uode_on() { return !get_option('uode_off') && function_exists('uodv_renueva_una') && function_exists('uoia_hechos'); }
function uode_plano($c) { return trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags(preg_replace(array('~\[/?(?:ru|uo)_[^\]]*\]~u', '~<(?:li|br|p|div|h\d)\b~i'), array(' ', ' $0'), (string) $c)), ENT_QUOTES, 'UTF-8'))); }
function uode_n($t) { return str_word_count(remove_accents($t)); }
function uode_tienda($c) { return (bool) preg_match('~class="[^"]*(?:ui-vpp|ui-pdp|a-list-item|a-unordered|a-section|a-spacing|a-size|a-row|andes-|seo-sellpoints|dangerous-html|product-intro)|\sdata-(?:asin|csa|testid)~i', (string) $c); }
/* '' = bien */
function uode_falla($c, $id = 0) {
    $t = uode_plano($c); $n = uode_n($t); $ru = (bool) preg_match('~\[ru_|<!--uodv~', $c); if ($n < 5) { return 'vacía'; } if (uode_tienda($c)) { return 'código de la tienda'; }
    if (strpos($t, 'es lo que más cambia entre versiones de un mismo producto') !== false) { return 'básica'; } if ($n < 40) { return 'corta'; }
    if (!$ru && preg_match_all('~<li[^>]*>(.*?)</li>~su', $c, $m) && uode_n(uode_plano(implode(' ', $m[1]))) / $n > .8) { return 'solo viñetas'; }
    if (!$ru && strpos($c, '<') !== false && preg_match_all('~^\s*[•●▪✔✅\-–*]\s*\S.*$~mu', wp_strip_all_tags($c), $m) && uode_n(implode(' ', $m[0])) / $n > .8) { return 'solo viñetas'; }
    if ($ru && function_exists('uodv_rota') && uodv_rota($c)) { return 'código roto'; } if ($ru && function_exists('uodv_nexo') && preg_match('/^' . uodv_nexo() . '\b/u', $t)) { return 'comienzo a medias'; }
    if ($id) { global $wpdb; if ($wpdb->get_var($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND ID<%d AND ID>%d AND CHAR_LENGTH(post_content)=%d AND post_content=%s LIMIT 1", $id, $id - 6000, mb_strlen($c), $c))) { return 'repetida'; } } return '';
}
/* ¿le toca? Lo local y los cupones no llevan ficha de producto */
function uode_toca($p) { if (!$p || $p->post_type !== 'post' || $p->post_status !== 'publish' || get_post_meta($p->ID, 're_post_expired', true) === '1' || get_post_meta($p->ID, 'uo_tipo', true) === 'local' || strpos((string) get_post_meta($p->ID, 'rehub_offer_product_url', true), 'http') !== 0) { return false; } return !preg_match('~cup[oó]n|c[oó]digo|\d+ ?% (?:off|de descuento|en )|meses sin intereses|tarjeta de regalo~iu', $p->post_title) || uode_tienda($p->post_content); }
/* lo que la persona escribió con sus palabras, fuera de lo copiado de la tienda */
function uode_humano($c, $f) { if (in_array($f, array('vacía', 'básica', 'repetida', 'código roto', 'comienzo a medias'), true) || preg_match('~\[ru_|<!--uodv~', $c)) { return ''; } if ($f !== 'corta') { $q = preg_match('~<(?:ul|ol|table|div|h\d)\b~i', $c, $m, PREG_OFFSET_CAPTURE) ? $m[0][1] : 0; $c = substr($c, 0, $q); } $x = trim(preg_replace('/\s+/u', ' ', strip_tags($c))); return uode_n($x) >= 3 ? $x : ''; }
/* los datos de la tienda que ya venían pegados, limpios */
function uode_puntos($c) { $o = array(); if (preg_match_all('~<li[^>]*>(.*?)</li>~su', (string) $c, $m)) { foreach ($m[1] as $x) { $x = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags($x), ENT_QUOTES, 'UTF-8'))); if (mb_strlen($x) > 6 && mb_strlen($x) < 400 && !in_array($x, $o, true)) { $o[] = $x; } } } return array_slice($o, 0, 12); }
function uode_basica($t, $tienda, $puntos, $url) { $t = trim(html_entity_decode(wp_strip_all_tags($t), ENT_QUOTES, 'UTF-8')); $d = '<p>' . esc_html($t) . ($tienda !== '' ? ', a la venta en ' . esc_html($tienda) : '') . '. Antes de pagar, confirma en la página de la tienda las medidas, lo que viene en la caja y la garantía: es lo que más cambia entre versiones de un mismo producto.</p>'; $l = ''; foreach (array_slice($puntos, 0, 8) as $x) { if (!preg_match('/\$\s?\d/', $x)) { $l .= '<li>' . esc_html($x) . '</li>'; } } return $d . ($l !== '' ? "\n<ul>" . $l . '</ul>' : '') . ($url !== '' ? "\n\n" . '[ru_cta url="' . esc_url_raw($url) . '" text="VER PRECIO ACTUAL"]' : ''); }

/* ---------- lo que 896 necesita saber de estas ofertas ---------- */
add_filter('uodv_ctx', function ($c, $id) { if (!uode_on() || !($p = get_post($id))) { return $c; } $a = (string) (get_post_meta($id, '_uodv_antes', true) ?: $p->post_content); if (preg_match('~\[ru_|<!--uodv~', $a) || !($x = uode_puntos($a))) { return $c; } $c['desc'] = trim(($c['desc'] ?? '') . ' ' . implode('. ', array_map(function ($z) { return rtrim($z, '. '); }, $x)) . '.'); return $c; }, 10, 2);
add_filter('uodv_forza', function ($v, $id) { return $v || (uode_on() && ($p = get_post($id)) && uode_falla($p->post_content) !== ''); }, 10, 2);
add_filter('uodv_nuevo', function ($d, $id, $old) { if (!uode_on()) { return $d; } $h = uode_humano($old, uode_falla($old)); return $h === '' ? $d : preg_replace('~^(\s*(?:<!--[^>]*-->)?)~', '$1' . str_replace(array('\\', '$'), array('\\\\', '\\$'), '<p>' . esc_html(html_entity_decode($h, ENT_QUOTES, 'UTF-8')) . "</p>\n"), $d, 1); }, 10, 3);
add_filter('uodv_cola', function ($o) { if (!uode_on()) { return $o; } $l = get_option('uode_viejas', array()); $n = 0; foreach (is_array($l) ? $l : array() as $i) { if (isset($o[$i]) || get_post_meta($i, '_uodv_ren', true)) { continue; } $p = get_post($i); if (!uode_toca($p) || ($f = uode_falla($p->post_content)) === '') { continue; } $o[$i] = $f; if (++$n >= 6) { break; } } return $o; });

/* ---------- arreglar una ---------- */
function uode_anota($id, $r, $d) { $l = get_option('uode_l', array()); $l = is_array($l) ? $l : array(); $l[] = array(time(), (int) $id, $r, mb_substr($d, 0, 140)); update_option('uode_l', array_slice($l, -150), false); }
function uode_arregla($id) { /* ok · bien · cupo · nopaso · basica · no */
    $p = get_post($id); if (!uode_toca($p)) { return 'no'; } $f = uode_falla($p->post_content, $id); if ($f === '') { update_post_meta($id, '_uode', 'bien'); return 'bien'; } if (get_transient('uode_c' . $id)) { return 'no'; } set_transient('uode_c' . $id, 1, 8 * MINUTE_IN_SECONDS); @set_time_limit(420);
    $GLOBALS['uodv_lim'] = 90; $nu = time() - (int) get_post_time('U', true, $id) < 3 * DAY_IN_SECONDS; if ($nu) { $GLOBALS['uodv_lite'] = 1; } /* recién publicada: también con los modelos gratis sencillos, para no dejarla sin texto */ try { $r = uodv_renueva_una($id, $f); } catch (Throwable $e) { $r = array('nopaso', 'error: ' . $e->getMessage()); } unset($GLOBALS['uodv_lim'], $GLOBALS['uodv_lite']); delete_transient('uode_c' . $id);
    if ($r[0] === 'ok') { update_post_meta($id, '_uode', 'ok:' . time()); delete_post_meta($id, '_uode_n'); uode_anota($id, 'ok', $f . ' → ' . $r[1]); return 'ok'; }
    if ($r[0] === 'cupo') { if (time() - (int) get_post_time('U', true, $id) < 6 * HOUR_IN_SECONDS || $f === 'básica') { uode_anota($id, 'cupo', $r[1]); return 'cupo'; } } $n = 1 + (int) get_post_meta($id, '_uode_n', true); update_post_meta($id, '_uode_n', $n); uode_anota($id, $r[0], $f . ': ' . $r[1]); if ($n < 3) { return $r[0]; }
    /* no hubo manera: texto básico y limpio, y aviso */
    if ($f !== 'básica') { $old = $p->post_content; $x = uodv_ctx($id); $h = uode_humano($old, $f); $d = ($h !== '' ? '<p>' . esc_html(html_entity_decode($h, ENT_QUOTES, 'UTF-8')) . "</p>\n" : '') . uode_basica(get_the_title($id), (string) $x['tienda'], uode_puntos($old), (string) get_post_meta($id, 'rehub_offer_product_url', true)); add_post_meta($id, '_uodv_antes', wp_slash($old), true); uodv_guarda($id, $d); }
    update_post_meta($id, '_uode', 'basica:' . time()); uode_anota($id, 'basica', $r[1]); if (!get_transient('uode_av') && has_action('uopp_aviso')) { set_transient('uode_av', 1, DAY_IN_SECONDS); do_action('uopp_aviso', 'Descripciones: una oferta quedó con texto básico', 'La IA gratis no pudo escribir la descripción de «' . html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8') . "» después de tres intentos. Ya tiene un texto básico y limpio.\n\n" . get_permalink($id), false); } return 'basica';
}
add_action('uode_una', function ($id) { if (uode_on() && !get_option('uo_pausa_trabajos')) { uode_arregla((int) $id); } });
/* al publicar o al guardar una ya publicada */
add_action('transition_post_status', function ($n, $v, $p) { if ($n !== 'publish' || $p->post_type !== 'post' || !uode_on()) { return; } delete_post_meta($p->ID, '_uode'); if (uode_falla($p->post_content) !== '' && !wp_next_scheduled('uode_una', array((int) $p->ID))) { wp_schedule_single_event(time() + 20, 'uode_una', array((int) $p->ID)); } }, 99, 3);
/* repaso: lo que se publicó sin pasar por ahí, lo que se quedó a medias y la cola de las recientes */
add_action('init', function () { if (uode_on() && !wp_next_scheduled('uode_ev')) { wp_schedule_event(time() + 240, 'uodv_10', 'uode_ev'); } });
function uode_repaso($max = 2, $seg = 200) {
    if (!uode_on() || get_option('uo_pausa_trabajos') || get_transient('uode_lock')) { return array(); } set_transient('uode_lock', 1, 8 * MINUTE_IN_SECONDS); global $wpdb; $t0 = time(); $h = 0; $o = array(); $c = (array) get_option('uode_cola', array());
    $r = $wpdb->get_col($wpdb->prepare("SELECT p.ID FROM {$wpdb->posts} p WHERE p.post_type='post' AND p.post_status='publish' AND p.post_date>%s AND p.post_date<%s AND NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} m WHERE m.post_id=p.ID AND m.meta_key='_uode') ORDER BY p.ID DESC LIMIT 80", wp_date('Y-m-d H:i:s', time() - 3 * DAY_IN_SECONDS), wp_date('Y-m-d H:i:s', time() - 120)));
    foreach (array_unique(array_map('intval', array_merge($r, $c))) as $id) { $p = get_post($id); if (!uode_toca($p)) { update_post_meta($id, '_uode', 'noaplica'); $c = array_diff($c, array($id)); continue; } if (uode_falla($p->post_content, $id) === '') { update_post_meta($id, '_uode', 'bien'); $c = array_diff($c, array($id)); continue; } if ($h >= $max || time() - $t0 > $seg) { continue; } $h++; $x = uode_arregla($id); $o[$id] = $x; if (in_array($x, array('ok', 'basica', 'bien'), true)) { $c = array_diff($c, array($id)); } if ($x === 'cupo') { break; } }
    update_option('uode_cola', array_values($c), false); delete_transient('uode_lock'); return $o;
}
add_action('uode_ev', function () { uode_repaso(); });

/* ---------- formulario: la IA escribe en cualquier tienda ---------- */
function uode_form() { return uode_on() && !get_option('uode_sin_form') && is_user_logged_in() && is_page(array('add-deal', 'editar-ofertas')); }
add_action('wp_ajax_uode', function () {
    nocache_headers(); if (!uode_on() || !check_ajax_referer('uode', 'n', false)) { wp_send_json(array('ok' => false)); } $u = get_current_user_id();
    if (!empty($_POST['k'])) { $r = get_transient('uode_f' . $u . '_' . sanitize_key($_POST['k'])); wp_send_json(array('ok' => true, 'd' => is_array($r) ? $r['d'] : '', 'b' => is_array($r) ? $r['b'] : 0)); }
    $t = mb_substr(sanitize_text_field(wp_unslash((string) ($_POST['t'] ?? ''))), 0, 200); $l = esc_url_raw(mb_substr(trim((string) wp_unslash($_POST['u'] ?? '')), 0, 1500), array('http', 'https')); if (mb_strlen($t) < 8 || $l === '' || (function_exists('uodi_tope') && !uodi_tope('uode' . $u, 40, HOUR_IN_SECONDS))) { wp_send_json(array('ok' => false)); }
    $k = substr(md5($t . '|' . $l), 0, 12); $K = 'uode_f' . $u . '_' . $k; if (get_transient($K) || get_transient($K . 'x')) { wp_send_json(array('ok' => true, 'k' => $k)); } set_transient($K . 'x', 1, 5 * MINUTE_IN_SECONDS); ignore_user_abort(true); @set_time_limit(300); $o = wp_json_encode(array('ok' => true, 'k' => $k));
    while (ob_get_level()) { ob_end_clean(); } header('Content-Type: application/json; charset=utf-8'); header('Content-Length: ' . strlen($o)); echo $o; if (session_id()) { session_write_close(); } if (function_exists('fastcgi_finish_request')) { fastcgi_finish_request(); } elseif (function_exists('litespeed_finish_request')) { litespeed_finish_request(); } else { flush(); }
    $x = array('titulo' => $t, 'asin' => function_exists('uoia_asin') ? (string) uoia_asin($l) : '', 'tienda' => mb_substr(sanitize_text_field(wp_unslash((string) ($_POST['s'] ?? ''))), 0, 40), 'precio' => '', 'antes' => ''); if ($x['asin'] !== '') { $x['tienda'] = 'Amazon México'; } $d = uode_escribe($x, $l); $b = $d === '' ? 1 : 0; if ($b) { $d = uode_basica($t, $x['tienda'], array(), $l); } set_transient($K, array('d' => $d, 'b' => $b), $b ? 5 * MINUTE_IN_SECONDS : HOUR_IN_SECONDS); delete_transient($K . 'x'); exit;
});
/* texto para un borrador que todavía no existe. '' si la IA gratis no pudo */
function uode_escribe($x, $url) { if (!class_exists('UOPM_AI')) { return ''; } $G = array('uodv_prueba', 'uodv_apunta', 'uodv_gratis'); foreach ($G as $g) { $GLOBALS[$g] = 1; } $GLOBALS['uodv_lim'] = 60; $GLOBALS['uodv_lite'] = 1; $GLOBALS['uodv_v'] = array(); $GLOBALS['uoia_ctx'] = $x; try { $r = UOPM_AI::instance()->generate($x['titulo'], uopm_draft_cats(), array()); } catch (Throwable $e) { $r = null; } $v = $GLOBALS['uodv_v'] ?? array(); unset($GLOBALS['uoia_ctx'], $GLOBALS['uodv_lim'], $GLOBALS['uodv_lite']); foreach ($G as $g) { unset($GLOBALS[$g]); }
    if (!is_array($r) || empty($v['ok'])) { $z = $v['inf'] ?? array(); uode_anota(0, 'formulario', mb_substr($x['titulo'], 0, 40) . ': ' . ($z ? end($z) : (string) ($GLOBALS['uodv_err'] ?? ''))); return ''; } $d = (string) $r['description']; $c = '[ru_cta url="' . esc_url_raw($url) . '" text="VER PRECIO ACTUAL"]'; $d = preg_replace_callback('~\[ru_cta[^\]]*\]~u', function () use ($c) { return $c; }, $d, 1); return strpos($d, 'AFFILIATE') !== false || strpos($d, '{MAIN') !== false || strlen($d) < 300 ? '' : $d; }
add_action('wp_footer', function () { if (!uode_form()) { return; } echo '<script data-no-optimize="1" id="uode-f">window.UODE=' . wp_json_encode(array('n' => wp_create_nonce('uode'), 'e' => is_page('editar-ofertas'))) . ';' . <<<'J'
(function(){var C=document.querySelector('[name="content"]');if(!C)return;var F=C.form,E=C.id,q=function(n){return F.querySelector('[name="'+n+'"]')},T=q("title"),U=q("rehub_offer_product_url"),S=q("dealstore")||F.querySelector('[name^="dealstore"]');if(!T||!U)return;
function ed(){var t=window.tinymce&&tinymce.get(E);return t&&!t.isHidden()?t:null}function lee(){var t=ed();return (t?t.getContent():C.value).replace(/<[^>]+>|&nbsp;/g," ").trim()}function pon(h){var t=ed();if(t){t.setContent(h);t.save()}else C.value=h;C.dispatchEvent(new Event("input",{bubbles:true}));if(window.jQuery)jQuery(C).trigger("change")}
var b=document.createElement("button"),m=document.createElement("p"),ca=C.closest(".wpfepp-form-field-container")||C.parentNode,oc=0,hecho="",vi="",qu=0;b.type="button";b.className="ru-amz-gen-desc uode-b";b.textContent="Que la escriba la IA";m.className="uode-m";m.setAttribute("role","status");m.style.cssText="margin:8px 0;font-size:15px";
var w=C.closest(".wp-editor-wrap")||C;w.before(b,m);
function pide(auto){var t=T.value.trim(),u=U.value.trim();if(oc)return;if(t.length<8||!/^https?:\/\//i.test(u)){if(!auto)m.textContent="Primero pon el enlace y el nombre del producto.";return}var L=lee();if(L&&auto)return;if(L&&!auto&&!confirm("Ya hay un texto. ¿Lo cambiamos por el de la IA?"))return;oc=1;hecho=t+u;b.disabled=true;b.textContent="Escribiendo…";m.textContent="Tarda alrededor de un minuto. Puedes seguir llenando lo demás.";
var o=S&&S.options&&S.selectedIndex>-1?S.options[S.selectedIndex].text.trim():"",d=new FormData();d.append("action","uode");d.append("n",UODE.n);d.append("t",t);d.append("u",u);d.append("s",o);var ir=function(f){return fetch("/wp-admin/admin-ajax.php",{method:"POST",credentials:"same-origin",body:f}).then(function(r){return r.json()})},fin=function(x){oc=0;b.disabled=false;b.textContent="Que la escriba la IA";m.textContent=x};
ir(d).then(function(j){if(!j.ok||!j.k)return fin("Ahora no se pudo. Escribe lo que sepas del producto; al publicar, la IA lo completa.");var n=0,z=setInterval(function(){if(++n>40){clearInterval(z);return fin("La IA está tardando. Escribe algo corto; al publicar, la IA lo completa.")}var g=new FormData();g.append("action","uode");g.append("n",UODE.n);g.append("k",j.k);ir(g).then(function(r){if(!r.d||!oc)return;clearInterval(z);if(auto&&lee())return fin("");pon(r.d);fin(r.b?"Dejamos un texto básico. Al publicar, la IA lo mejora sola.":"Listo. Léelo y cambia lo que quieras.")}).catch(function(){})},5000)}).catch(function(){fin("Ahora no se pudo. Al publicar, la IA la escribe sola.")})}
b.onclick=function(){pide(0)};
setInterval(function(){[].forEach.call(document.querySelectorAll(".ru-amz-gen-desc:not(.uode-b)"),function(x){x.style.display="none"});if(UODE.e||oc||!ca.offsetParent||hecho===T.value.trim()+U.value.trim())return;var a=T.value.trim()+U.value.trim();if(a!==vi||document.activeElement===T||document.activeElement===U){vi=a;qu=0;return}if(++qu<2)return;if(!lee())pide(1)},1500)})();
J
    . '</script>'; }, 120);
}
