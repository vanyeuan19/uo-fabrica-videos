/* UO-RAPIDO · Publicar ya (19 dic 2026, Claude, pedido de Sergio por voz)
   «pego un enlace, me muestra el preview, le doy publicar y se publica al momento y se manda a Telegram al momento…
    y si es un error de precio, que me deje marcarlo y lo publique con el formato de corran, aprovechen».
   - Pantalla mínima: Herramientas → ⚡ Publicar ya (tools.php?page=uo-rapido), también en el menú lateral y en la barra de arriba.
   - Usa la tubería del 566 (uoenl_nueva: datos de Amazon, tag de quien publica, borrador del 135, guardas del tag en uoenl_revisa).
   - Mientras la pantalla está abierta, cada 2 s despacha la cola y revisa; al quedar publicada manda el aviso a Telegram
     en ese momento (sin esperar el turno de 4 min de la cola del snippet 10), una sola vez (_uo_tg_enviado).
   - Error de precio: título con «🚨 ERROR DE PRECIO ·», franja roja arriba de la ficha y aviso de Telegram que empieza
     con «¡ERROR DE PRECIO! Corran…» (función uorap_ajustar, la llama el snippet 10).
   - Solo los usuarios de uoenl_usuarios. Escotilla: opción uorap_off = 1. */
if (!defined('ABSPATH')) { return; }

function uorap_puede() { return is_user_logged_in() && function_exists('uoenl_puede') && uoenl_puede(get_current_user_id()) && !get_option('uorap_off'); }
function uorap_pend() { $p = get_option('uorap_pend', array()); return is_array($p) ? $p : array(); }
function uorap_post_de($id) { global $wpdb; return (int) $wpdb->get_var($wpdb->prepare('SELECT post_id FROM ' . $wpdb->prefix . 'uopm_ext_deals WHERE id = %d', $id)); }

/* Al pasar a publicada: si se marcó como error de precio, se le pone el formato (título, franja y aviso). */
add_action('transition_post_status', function ($nuevo, $viejo, $post) {
    if ($nuevo !== 'publish' || $viejo === 'publish' || $post->post_type !== 'post') { return; }
    global $wpdb;
    $ext = (int) $wpdb->get_var($wpdb->prepare('SELECT id FROM ' . $wpdb->prefix . 'uopm_ext_deals WHERE post_id = %d LIMIT 1', $post->ID));
    $p = uorap_pend();
    if (!$ext || empty($p[$ext]['err']) || get_post_meta($post->ID, '_uorap_error', true)) { return; }
    update_post_meta($post->ID, '_uorap_error', 1);
    update_post_meta($post->ID, '_notice_custom', '⚡ Puede durar segundos: si lo quieres, cómpralo ya');
    $tit = $post->post_title; if (mb_stripos($tit, 'error de precio') === false) { $tit = '🚨 ERROR DE PRECIO · ' . $tit; }
    $franja = '<p class="uorap-error" style="background:#d0021b;color:#fff;padding:12px 14px;border-radius:10px;font-weight:800;text-align:center;font-size:17px">' . esc_html(uorap_frase($post->ID)) . '<br><span style="font-weight:600;font-size:15px">Entra al enlace ahora mismo y cómpralo antes de que lo corrijan.</span></p>';
    $slug = wp_unique_post_slug(sanitize_title('error de precio ' . preg_replace('~^.*?ERROR DE PRECIO\s*·\s*~u', '', $tit)), $post->ID, 'publish', 'post', 0);
    $wpdb->update($wpdb->posts, array('post_title' => $tit, 'post_name' => $slug, 'post_content' => $franja . "\n" . $post->post_content), array('ID' => $post->ID));
    clean_post_cache($post->ID);
}, 5, 3);

/* 19 dic 2026, Sergio: en los eventos grandes de compras se publica también de madrugada y al triple (432 y canal del 666 lo consultan).
   Solo con fecha confirmada y ya en curso (no en la fase de anuncio). Forzar a mano: opción uo_evento_fuerte_forzar = 1. */
function uorap_evento_fuerte() {
    static $v = null; if ($v !== null) { return $v; }
    $v = false;
    if (get_option('uo_evento_fuerte_forzar')) { return $v = true; }
    if (!function_exists('uoev_actual')) { return $v; }
    $e = uoev_actual(); if (!$e) { return $v; }
    $s = (string) ($e['uoev_slug'] ?? ''); $f = (string) ($e['uoev_fase'] ?? '');
    $v = in_array($s, array('el-buen-fin', 'black-friday', 'cyber-monday', 'hot-sale', 'hot-fashion', 'hot-travel', '11-11', 'amazon-prime-day', 'melidays', 'walmart-hot-days', 'walmart-fin-irresistible'), true)
        && $f !== 'anuncio' && ($e['uoev_estado'] ?? '') !== 'estimada';
    return $v;
}

/* Frases de error de precio aprobadas por Sergio (19 dic, voz), rotando por oferta. */
function uorap_frases() { return array('🚨 ¡Error de precio! Lo van a corregir en cualquier momento. ¡Entra ya!', '⏰ Error de precio: no dura ni minutos. ¡Corre!', '🔥 Precio por error y piezas contadas. ¡Entra antes de que se acabe!'); }
function uorap_frase($post_id) { $f = uorap_frases(); return $f[((int) $post_id) % count($f)]; }

/* Página de Facebook, Instagram, Threads y Bluesky (432): el texto lleva la frase al principio. */
add_filter('uosoc_texto', function ($txt, $d = null, $red = '') {
    $id = is_array($d) && !empty($d['id']) ? (int) $d['id'] : 0;
    if (!$id || !get_post_meta($id, '_uorap_error', true)) { return $txt; }
    $t = uorap_frase($id) . "\n👉 Entra al enlace ahora mismo y cómpralo antes de que lo corrijan.\n\n" . $txt;
    if ($red === 'threads' && mb_strlen($t) > 430) { $t = mb_substr($t, 0, 430); }
    if ($red === 'bluesky' && mb_strlen($t) > 295) { $t = mb_substr($t, 0, 295); }
    return $t;
}, 99, 3); /* al final: la frase queda arriba de todo y el recorte de Threads/Bluesky es el último */

/* Clip de la fábrica (444 llama uorap_guion después de escribir el guion): en error de precio el gancho y el cierre avisan. */
function uorap_guion($id) {
    if (!get_post_meta($id, '_uorap_error', true) || !function_exists('uofab_dir')) { return; }
    $f = uofab_dir($id) . '/datos.json'; if (!file_exists($f)) { return; }
    $d = json_decode((string) file_get_contents($f), true); if (!is_array($d) || empty($d['segs'])) { return; }
    foreach ($d['segs'] as $k => $sg) {
        if ($sg['tipo'] === 'gancho') { $d['segs'][$k]['titulo'] = '🚨 ¡ERROR DE PRECIO!'; $d['segs'][$k]['voz'] = '¡Alerta! Error de precio. ' . $sg['voz']; $d['segs'][$k]['sub'] = '🚨 ¡Error de precio! ' . $sg['sub']; }
        if ($sg['tipo'] === 'cierre') { $d['segs'][$k]['voz'] = 'Es un error de precio y lo van a corregir en cualquier momento. Entra ya al enlace en ultraofertas punto eme equis o en nuestro Telegram, ¡antes de que se acabe!'; $d['segs'][$k]['sub'] = uorap_frase($id) . ' Enlace en ultraofertas.mx y en nuestro Telegram.'; }
    }
    file_put_contents($f, wp_json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

/* ---------- Difusión a todas las redes (19 dic, Sergio: «que se publique en todas las redes donde ya podemos») ----------
   uorap_dif[post] = {t, err, soc:{red:{ok|pend|err}}, rep:{dest:1}, reel:{estado}, aviso} */
function uorap_dif() { $d = get_option('uorap_dif', array()); return is_array($d) ? $d : array(); }
function uorap_dif_guarda($d) { update_option('uorap_dif', $d, false); }
function uorap_difunde($post) {
    $D = uorap_dif(); if (isset($D[$post])) { return; }
    $D[$post] = array('t' => time(), 'err' => (int) get_post_meta($post, '_uorap_error', true), 'soc' => array(), 'rep' => array(), 'reel' => '', 'aviso' => 0);
    /* Redes del 432, ahora mismo (sin esperar su turno ni su tope del día). */
    if (function_exists('uosoc_cfg') && function_exists('uosoc_datos')) {
        $cfg = uosoc_cfg(); $sec = uosoc_sec(); $dd = uosoc_datos($post);
        foreach (uosoc_redes() as $red => $nom) {
            if (!uosoc_lista($red, $cfg, $sec)) { continue; }
            if ($cfg['modo'] !== 'activo') { $D[$post]['soc'][$red] = array('err' => 'redes en modo ' . $cfg['modo']); continue; }
            if (get_post_meta($post, '_uosoc_' . $red, true) !== '') { $D[$post]['soc'][$red] = array('ok' => 'ya'); continue; }
            $fn = 'uosoc_pub_' . $red; $r = $dd ? $fn($dd, $cfg, $sec) : array('ok' => false, 'err' => 'sin datos');
            if ($r['ok'] && !empty($r['pend'])) { update_post_meta($post, '_uosoc_' . $red, 'preparando'); $D[$post]['soc'][$red] = array('pend' => $r['pend'], 'ts' => time()); }
            elseif ($r['ok']) { update_post_meta($post, '_uosoc_' . $red, $r['id']); $D[$post]['soc'][$red] = array('ok' => $r['id']); }
            else { update_post_meta($post, '_uosoc_' . $red, 'error'); $D[$post]['soc'][$red] = array('err' => (string) $r['err']); }
        }
    }
    /* Canal de WhatsApp y grupos de Facebook (666, PC de casa): con prioridad, ver el gancho de uorep_trabajo. */
    if (function_exists('uorep_cfg')) {
        $rc = uorep_cfg();
        foreach ($rc['dest'] as $k => $dst) {
            if (empty($dst['on'])) { continue; }
            if ($dst['tipo'] !== 'fb' ? trim((string) $dst['nombre']) === '' : !preg_match('~^https://(www\.|m\.|web\.)?facebook\.com/groups/~', (string) $dst['url'])) { continue; }
            $D[$post]['rep'][$k] = 0;
        }
    }
    /* Reel corto: primero en la cola de la fábrica. */
    if (function_exists('uofab_cfg')) {
        $fc = uofab_cfg();
        if (empty($fc['activo'])) { $D[$post]['reel'] = 'fábrica pausada'; }
        else {
            $cola = get_option('uofab_cola', array()); if (!is_array($cola)) { $cola = array(); }
            array_unshift($cola, array('id' => (int) $post, 'fase' => 'hacer', 't' => time()));
            update_option('uofab_cola', $cola, false); update_post_meta($post, '_uofab_hecho', time());
            $D[$post]['reel'] = 'en la fábrica';
        }
    }
    uorap_dif_guarda($D);
    if (function_exists('uohis_ya')) { uohis_ya($post); } /* 21 dic: también a historias de IG y página de FB */
}

/* Lo que queda pendiente: contenedores de Instagram/Threads, reel listo para publicar, aviso final. */
function uorap_dif_paso() {
    $D = uorap_dif(); if (!$D) { return; }
    $cambio = false;
    $cfg = function_exists('uosoc_cfg') ? uosoc_cfg() : null; $sec = function_exists('uosoc_sec') ? uosoc_sec() : null;
    $er = function_exists('uorep_est') ? uorep_est() : array();
    $pub = function_exists('uofab_pub_lista') ? uofab_pub_lista() : array();
    foreach ($D as $post => $x) {
        if (!empty($x['aviso'])) { if (time() - (int) $x['t'] > 3 * DAY_IN_SECONDS) { unset($D[$post]); $cambio = true; } continue; }
        foreach ($x['soc'] as $red => $r) {
            if (empty($r['pend']) || !$cfg) { continue; }
            $fn = 'uosoc_fin_' . $red; $f = $fn($r['pend'], $cfg, $sec);
            if ($f['ok']) { update_post_meta($post, '_uosoc_' . $red, $f['id']); $D[$post]['soc'][$red] = array('ok' => $f['id']); $cambio = true; }
            elseif (time() - (int) $r['ts'] > 30 * MINUTE_IN_SECONDS) { update_post_meta($post, '_uosoc_' . $red, 'error'); $D[$post]['soc'][$red] = array('err' => (string) $f['err']); $cambio = true; }
        }
        foreach ($x['rep'] as $k => $v) { if (!$v && !empty($er['hist'][$k][$post])) { $D[$post]['rep'][$k] = 1; $cambio = true; } }
        if ($x['reel'] === 'en la fábrica' && function_exists('uofab_dir') && file_exists(uofab_dir() . '/' . $post . '.mp4')) {
            $r = function_exists('uofab_publicar') ? uofab_publicar($post) : array('error' => 'sin 444');
            $D[$post]['reel'] = !empty($r['ok']) ? 'subido' : ('error: ' . ($r['error'] ?? '?')); $cambio = true;
        }
        $x = $D[$post];
        $pend_soc = false; foreach ($x['soc'] as $red => $r) { if (!empty($r['pend']) || get_post_meta($post, '_uosoc_' . $red, true) === 'preparando') { $pend_soc = true; } }
        $pend_rep = in_array(0, $x['rep'], true);
        $res = isset($pub[$post]['res']) ? $pub[$post]['res'] : array();
        $pend_reel = $x['reel'] === 'en la fábrica' || ($x['reel'] === 'subido' && !empty($res['instagram']['pend']));
        $edad = time() - (int) $x['t'];
        if (($pend_soc || $pend_reel || $pend_rep) && $edad < 3 * HOUR_IN_SECONDS) { continue; }
        uorap_aviso_final($post, $x, $res, $er);
        $D[$post]['aviso'] = time(); $cambio = true;
    }
    if ($cambio) { uorap_dif_guarda($D); }
}
function uorap_aviso_final($post, $x, $res, $er) {
    $n = array('facebook' => 'Página de Facebook', 'instagram' => 'Instagram', 'threads' => 'Threads', 'bluesky' => 'Bluesky');
    $ok = array('Sitio', 'Telegram'); $mal = array();
    foreach ($x['soc'] as $red => $r) {
        $nom = $n[$red] ?? $red; $m = (string) get_post_meta($post, '_uosoc_' . $red, true); /* el 432 también la pudo publicar por su cuenta */
        if (!empty($r['ok']) && $r['ok'] !== 'ya' || preg_match('~^[0-9_]{5,}$~', $m)) { $ok[] = $nom; } else { $mal[] = $nom . ' (' . ($r['err'] ?? ($m !== '' ? $m : 'sin terminar')) . ')'; }
    }
    $rc = function_exists('uorep_cfg') ? uorep_cfg() : array('dest' => array());
    foreach ($x['rep'] as $k => $v) { $nom = $k === 'wa' ? 'Canal de WhatsApp' : 'Grupo de Facebook «' . ($rc['dest'][$k]['nombre'] ?: $k) . '»'; if ($v) { $ok[] = $nom; } else { $mal[] = $nom . ' (no salió: ¿PC prendida y en horario?)'; } }
    if ($x['reel'] === 'subido') {
        foreach (array('instagram' => 'Reel en Instagram', 'facebook' => 'Reel en Facebook') as $r => $nom) { if (!empty($res[$r]['id'])) { $ok[] = $nom; } else { $mal[] = $nom . ' (' . ($res[$r]['err'] ?? 'procesando') . ')'; } }
    } elseif ($x['reel'] !== '') { $mal[] = 'Reel (' . $x['reel'] . ')'; }
    $tit = html_entity_decode(get_the_title($post), ENT_QUOTES, 'UTF-8');
    $cuerpo = $tit . "\n" . get_permalink($post) . "\n\n✅ Publicada en: " . implode(', ', $ok) . ($mal ? "\n⚠️ Faltó: " . implode('; ', $mal) : "\n🎉 Salió en todas.") . "\n\nVideo largo: entra a las candidatas de mañana con prioridad.";
    if (has_action('uopp_aviso')) { do_action('uopp_aviso', ($x['err'] ? '🚨 Error de precio publicado' : 'Oferta publicada') . ' en ' . count($ok) . ' lugares', $cuerpo, false); }
    else { wp_mail(get_option('admin_email'), 'UltraOfertas · Publicar ya: ' . $tit, $cuerpo); }
}
add_filter('cron_schedules', function ($s) { if (!isset($s['uorap_5min'])) { $s['uorap_5min'] = array('interval' => 300, 'display' => 'Cada 5 min (Publicar ya)'); } return $s; });
add_action('uorap_ev', function () {
    /* Las que se publicaron sin la pantalla abierta: Telegram lo manda la cola normal; aquí arranca la difusión. */
    $pe = function_exists('uoenl_lee') ? uoenl_lee('uoenl_pend') : array();
    foreach (uorap_pend() as $id => $v) { if (!empty($pe[$id]) && $pe[$id]['estado'] === 'publicada' && !empty($pe[$id]['post'])) { uorap_difunde((int) $pe[$id]['post']); } }
    uorap_dif_paso();
});
add_action('init', function () { if (!wp_next_scheduled('uorap_ev')) { wp_schedule_event(time() + 120, 'uorap_5min', 'uorap_ev'); } });

/* Repartidor (666): la oferta de Publicar ya pasa primero, a cualquier hora y sin esperar su momento al azar.
   Se respetan las pausas por bloqueo, el trabajo en curso y los 10 min entre dos grupos de Facebook. */
add_action('wp_ajax_uorep_trabajo', function () {
    if (!current_user_can('manage_options') || !function_exists('uorep_cfg') || !function_exists('uorep_est') || !function_exists('uocola_datos')) { return; }
    $c = uorep_cfg();
    if ($c['modo'] === 'apagado' || get_option('uorep_off') || get_option('uo_pausa_trabajos')) { return; }
    $e = uorep_est(); $ahora = time();
    if (!empty($e['res'])) { return; }
    $D = uorap_dif();
    foreach ($D as $post => $x) {
        if (!empty($x['aviso']) || empty($x['rep'])) { continue; }
        foreach ($x['rep'] as $k => $v) {
            if ($v || !empty($e['hist'][$k][$post]) || empty($c['dest'][$k])) { continue; }
            $d = $c['dest'][$k]; $red = uorep_red($d['tipo']);
            if (!empty($e['pausa'][$red]['hasta']) && $ahora < (int) $e['pausa'][$red]['hasta']) { continue; }
            if (!empty($e['pausa'][$k]['hasta']) && $ahora < (int) $e['pausa'][$k]['hasta']) { continue; }
            if ($ahora < (int) ($e['prox'][$k] ?? 0)) { continue; }
            if ($d['tipo'] === 'fb' && $ahora - (int) ($e['ult_fb'] ?? 0) < (int) $c['fb_entre'] * MINUTE_IN_SECONDS) { continue; }
            /* Grupos de WhatsApp: tope por grupo (3 al día), 8-14 min entre dos grupos y al menos 3 min después del canal. */
            if ($d['tipo'] === 'wag') {
                $hh = (int) current_time('G'); if ($hh < 8 || $hh >= 23) { continue; } /* en grupos, no de noche */
                if ((int) ($e['cuenta'][$k] ?? 0) >= (int) $d['tope']) { continue; }
                $uw = get_option('uorap_wag', array()); $gap = (int) ($uw['gap'] ?? 0);
                if ($ahora - (int) ($uw['t'] ?? 0) < $gap) { continue; }
                $ucan = !empty($e['hist']['wa']) ? max($e['hist']['wa']) : 0;
                if ($ahora - (int) $ucan < 180) { continue; }
                update_option('uorap_wag', array('t' => $ahora, 'gap' => wp_rand(8 * 60, 14 * 60)), false);
            }
            $dat = uocola_datos($post);
            $img = function_exists('uotarj_url') ? uotarj_url($post) : ''; if ($img === '') { $img = (string) get_the_post_thumbnail_url($post, 'large'); }
            $txt = uorep_texto($dat, $k, $d['tipo'] === 'wag' ? 'wa' : $d['tipo']);
            if ($d['tipo'] === 'wag') { $ab = array('📢 ¡Ofertón para el grupo!', '👀 Miren lo que encontramos:', '🛒 Chéquenlo antes de que se acabe:', '🔥 Para los del grupo:', '💥 Oferta del momento:', '⚡ Recién encontrada:'); $txt = $ab[wp_rand(0, count($ab) - 1)] . "\n" . $txt; }
            if (!empty($x['err'])) { $txt = uorap_frase($post) . "\n👉 Entra al enlace ahora mismo y cómpralo antes de que lo corrijan.\n\n" . $txt; }
            $job = wp_generate_password(12, false);
            $e['res'] = array('job' => $job, 'dst' => $k, 'id' => (int) $post, 'ts' => $ahora);
            $e['latido'] = $ahora; $e['ult_motivo'] = 'Publicar ya #' . $post . ' → ' . $k;
            uorep_guarda($e);
            wp_send_json(array('ok' => true, 'n' => wp_create_nonce('uorep'), 'job' => array(
                'job' => $job, 'dst' => $k, 'tipo' => $d['tipo'], 'nombre' => $d['nombre'], 'url' => $d['url'], 'modo' => ($d['tipo'] === 'wag' && !get_option('uorap_wag_activo')) ? 'prueba' : $c['modo'], /* grupos de WA: en prueba hasta uorap_wag_activo=1 */
                'id' => (int) $post, 'titulo' => $dat['tit'], 'texto' => $txt, 'img' => $img)));
        }
    }
}, 4);

/* Si el creador del 135 no dejó foto, se pone la de Amazon de la fila (en grande). */
function uorap_foto($id, $post) {
    global $wpdb;
    if (get_post_meta($post, '_uorap_foto_int', true)) { return; }
    update_post_meta($post, '_uorap_foto_int', 1);
    $img = (string) $wpdb->get_var($wpdb->prepare('SELECT image FROM ' . $wpdb->prefix . 'uopm_ext_deals WHERE id = %d', $id));
    if ($img === '') { return; }
    $img = preg_replace('~\._[A-Z0-9_,]+_\.(jpg|png)$~i', '._AC_SL1000_.$1', $img);
    require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
    $aid = media_sideload_image($img, $post, get_the_title($post), 'id');
    if (!is_wp_error($aid)) { set_post_thumbnail($post, $aid); }
}

/* La llama el snippet 10 al armar el aviso de Telegram. */
function uorap_ajustar($msg, $post_id) {
    if (!get_post_meta($post_id, '_uorap_error', true)) { return $msg; }
    return uorap_frase($post_id) . "\n👉 Entra al enlace ahora mismo y cómpralo antes de que lo corrijan.\n\n" . $msg;
}

/* Manda el aviso a Telegram ahora mismo, una sola vez, con el mismo candado que la cola del snippet 10. */
function uorap_tg_ya($post_id) {
    global $wpdb;
    if (!function_exists('ultraofertas_enviar_telegram') || get_post_status($post_id) !== 'publish') { return 'sin función de Telegram'; }
    if (1 !== (int) $wpdb->get_var("SELECT GET_LOCK('uo_tg_enviar', 5)")) { return 'cola ocupada: sale con la cola normal'; }
    $ya = $wpdb->get_var($wpdb->prepare("SELECT meta_id FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = '_uo_tg_enviado' LIMIT 1", $post_id));
    if (!$ya) {
        add_post_meta($post_id, '_uo_tg_enviado', time());
        ultraofertas_enviar_telegram($post_id);
        delete_post_meta($post_id, '_uo_tg_encolado');
        update_option('uo_tg_ult_envio', time(), false);
    }
    $pen = maybe_unserialize($wpdb->get_var("SELECT option_value FROM {$wpdb->options} WHERE option_name = 'uo_telegram_pendientes'"));
    if (is_array($pen)) { update_option('uo_telegram_pendientes', array_values(array_diff(array_map('intval', $pen), array((int) $post_id))), false); }
    $wpdb->query("SELECT RELEASE_LOCK('uo_tg_enviar')");
    return $ya ? 'ya estaba enviada' : '';
}

add_action('wp_ajax_uorap', function () {
    if (!uorap_puede() || !check_ajax_referer('uorap', 'n', false)) { wp_send_json(array('ok' => false, 'motivo' => 'Sin permiso.')); }
    $op = isset($_POST['op']) ? sanitize_key($_POST['op']) : '';
    $uid = get_current_user_id();
    if ($op === 'ver') {
        $url = (string) wp_unslash($_POST['url'] ?? '');
        if (!function_exists('uoenl_asin')) { wp_send_json(array('ok' => false, 'motivo' => 'Falta el snippet 566.')); }
        list($asin, $host) = uoenl_asin($url);
        if ($asin === '') { wp_send_json(array('ok' => false, 'motivo' => (strpos((string) $host, 'mercadoli') !== false || strpos((string) $host, 'meli.la') !== false) ? 'Mercado Libre todavía no: por ahora solo Amazon.' : 'No encontré un producto de Amazon en ese enlace.')); }
        if (strpos($host, 'amazon.com.mx') === false) { wp_send_json(array('ok' => false, 'motivo' => 'Por ahora solo Amazon México.')); }
        if (!class_exists('UOPM_Creators_API')) { wp_send_json(array('ok' => false, 'motivo' => 'No está la API de Amazon.')); }
        $res = (new UOPM_Creators_API())->get_items(array($asin));
        if (is_wp_error($res)) { wp_send_json(array('ok' => false, 'motivo' => 'Amazon: ' . $res->get_error_message())); }
        $d = isset($res[$asin]) ? $res[$asin] : null;
        if (!$d || empty($d['price'])) { wp_send_json(array('ok' => false, 'motivo' => 'Amazon no da precio para ese producto (agotado o sin oferta).')); }
        wp_send_json(array('ok' => true, 'asin' => $asin, 'tit' => (string) $d['title'], 'foto' => (string) $d['thumbnail'], 'precio' => (float) $d['price'], 'antes' => !empty($d['list_price']) ? (float) $d['list_price'] : 0, 'desc' => isset($d['savings_pct']) ? round((float) $d['savings_pct']) : 0));
    }
    if ($op === 'pub') {
        $url = (string) wp_unslash($_POST['url'] ?? '');
        $r = uoenl_nueva($url, $uid);
        if (empty($r['ok'])) { wp_send_json(array('ok' => false, 'motivo' => $r['motivo'] ?? 'No se pudo.', 'ver' => $r['ver'] ?? '')); }
        $p = uorap_pend(); $p[(int) $r['id']] = array('err' => !empty($_POST['err']) ? 1 : 0, 'u' => $uid, 'ts' => time());
        foreach ($p as $k => $v) { if (time() - (int) $v['ts'] > 2 * DAY_IN_SECONDS) { unset($p[$k]); } }
        update_option('uorap_pend', $p, false);
        wp_send_json(array('ok' => true, 'id' => (int) $r['id']));
    }
    if ($op === 'estado') {
        $id = (int) ($_POST['id'] ?? 0);
        $p = uorap_pend();
        if (!isset($p[$id])) { wp_send_json(array('ok' => false, 'motivo' => 'No encuentro esa oferta.')); }
        if (function_exists('uobg_despacha')) { uobg_despacha(); }
        $post = uorap_post_de($id);
        if ($post && get_post_status($post) === 'draft' && !has_post_thumbnail($post) && time() - (int) get_post_time('U', true, $post) > 40) { uorap_foto($id, $post); }
        /* No revisar mientras el 135 todavía está poniendo las fotos (antes de 3 min sin foto). */
        if ($post && get_post_status($post) === 'draft' && function_exists('uoenl_revisa') && (has_post_thumbnail($post) || time() - (int) get_post_time('U', true, $post) > 180)) { delete_transient('uoenl_lock'); uoenl_revisa(); }
        $pe = function_exists('uoenl_lee') ? uoenl_lee('uoenl_pend') : array();
        $e = isset($pe[$id]) ? $pe[$id] : array('estado' => 'preparando', 'motivo' => '');
        $out = array('ok' => true, 'estado' => $e['estado'], 'motivo' => (string) $e['motivo'], 'post' => $post);
        if ($e['estado'] === 'publicada' && $post) {
            $out['tg'] = uorap_tg_ya($post);
            uorap_difunde($post);
            $out['ver'] = get_permalink($post);
        } elseif ($post) { $out['editar'] = get_edit_post_link($post, 'raw'); }
        wp_send_json($out);
    }
    wp_send_json(array('ok' => false));
});

function uorap_url() { return home_url('/publicar-ya/'); }
/* 19 dic (Sergio): que quede en la misma herramienta de siempre. Herramientas → Publicar enlace (tools.php?page=uo-enlace)
   abre esta pantalla; la lista y el registro de antes siguen en tools.php?page=uo-enlace&lista=1. */
add_action('admin_init', function () {
    if (!uorap_puede() || wp_doing_ajax() || ($_GET['page'] ?? '') !== 'uo-enlace' || isset($_GET['lista'])) { return; }
    wp_safe_redirect(uorap_url()); exit;
});
add_action('admin_bar_menu', function ($bar) {
    if (!uorap_puede()) { return; }
    $bar->add_node(array('id' => 'uo-rapido', 'title' => '⚡ Publicar ya', 'href' => uorap_url()));
}, 30);

/* Página propia, ligera y para el celular: https://ultraofertas.mx/publicar-ya/ (se puede añadir a la pantalla de inicio). */
add_action('template_redirect', function () {
    $ruta = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($ruta !== 'publicar-ya') { return; }
    if (!is_user_logged_in()) { wp_safe_redirect(wp_login_url(uorap_url())); exit; }
    if (!uorap_puede()) { status_header(403); exit('Sin permiso.'); }
    global $wp_query; $wp_query->is_404 = false; status_header(200);
    nocache_headers(); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN');
    uorap_pantalla(); exit;
}, 1);

function uorap_pantalla() {
    $n = wp_create_nonce('uorap'); $aj = admin_url('admin-ajax.php');
    $ico = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 180 180"><rect width="180" height="180" rx="40" fill="#ff3b30"/><text x="90" y="122" font-size="110" text-anchor="middle">⚡</text></svg>');
    ?><!doctype html><html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>⚡ Publicar ya · UltraOfertas</title>
<meta name="theme-color" content="#ff3b30"><meta name="apple-mobile-web-app-capable" content="yes"><meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Publicar ya"><meta name="robots" content="noindex">
<link rel="icon" href="<?php echo esc_attr($ico); ?>"><link rel="apple-touch-icon" href="<?php echo esc_attr($ico); ?>">
<style>
*{box-sizing:border-box}html,body{margin:0;min-height:100%}
body{font-family:-apple-system,system-ui,"Segoe UI",Roboto,sans-serif;background:linear-gradient(160deg,#ff512f 0%,#dd2476 55%,#7b2ff7 100%);color:#1c1c1e;min-height:100vh;padding:env(safe-area-inset-top) 0 30px}
.top{color:#fff;text-align:center;padding:26px 18px 14px}.top h1{margin:0;font-size:30px;letter-spacing:-.5px}.top p{margin:6px 0 0;opacity:.9;font-size:15px}
.box{max-width:520px;margin:0 auto;padding:0 14px}
.panel{background:#fff;border-radius:24px;padding:18px;box-shadow:0 18px 50px rgba(40,0,60,.35)}
.campo{position:relative}
textarea{width:100%;height:76px;resize:none;font-size:17px;padding:14px 92px 14px 14px;border-radius:16px;border:2px solid #ececf1;background:#f7f7fa;outline:none;font-family:inherit}
textarea:focus{border-color:#dd2476;background:#fff}
.pegar{position:absolute;right:10px;top:10px;border:0;background:#1c1c1e;color:#fff;border-radius:12px;padding:10px 12px;font-weight:700;font-size:14px}
.buscando{display:none;align-items:center;gap:10px;color:#666;margin-top:14px;font-size:15px}.buscando.on{display:flex}
.spin{width:22px;height:22px;border:3px solid #eee;border-top-color:#dd2476;border-radius:50%;animation:g .8s linear infinite}@keyframes g{to{transform:rotate(360deg)}}
.prod{display:none;margin-top:16px;animation:sube .35s ease}.prod.on{display:block}@keyframes sube{from{opacity:0;transform:translateY(10px)}}
.fila{display:flex;gap:14px;align-items:center}
.fila img{width:104px;height:104px;object-fit:contain;border-radius:14px;background:#f7f7fa;flex:none}
.tit{font-weight:700;font-size:15px;line-height:1.3;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.pr{margin-top:6px;display:flex;align-items:baseline;gap:8px;flex-wrap:wrap}.pr b{font-size:26px;color:#0a7d32}.pr s{color:#999;font-size:14px}.pr i{font-style:normal;background:#ff3b30;color:#fff;border-radius:8px;padding:2px 8px;font-size:13px;font-weight:800}
.tipos{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px}
.tipo{border:2px solid #ececf1;border-radius:16px;padding:14px 10px;text-align:center;font-weight:800;font-size:15px;background:#fff;cursor:pointer;transition:.15s}
.tipo small{display:block;font-weight:500;color:#888;font-size:12px;margin-top:3px}
.tipo.sel{border-color:#2f80ed;background:#eef5ff}.tipo.err.sel{border-color:#ff3b30;background:#fff1f0;animation:late .6s ease 2}
@keyframes late{50%{transform:scale(1.04)}}
.go{width:100%;margin-top:16px;padding:18px;font-size:20px;font-weight:900;border:0;border-radius:18px;color:#fff;background:linear-gradient(90deg,#2f80ed,#5b5bf7);box-shadow:0 8px 20px rgba(47,128,237,.35);cursor:pointer}
.go.err{background:linear-gradient(90deg,#ff3b30,#ff7a00);box-shadow:0 8px 20px rgba(255,59,48,.4)}
.aviso{display:none;margin-top:14px;padding:12px 14px;border-radius:14px;font-size:15px;background:#fff1f0;color:#a1140b}.aviso.on{display:block}.aviso a{color:inherit;font-weight:700}
.capa{position:fixed;inset:0;background:rgba(20,8,40,.75);backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;z-index:9;padding:20px}.capa.on{display:flex}
.tarj{background:#fff;border-radius:26px;padding:30px 22px;text-align:center;width:100%;max-width:380px;animation:sube .3s ease}
.cohete{font-size:64px;animation:vuela 1.1s ease-in-out infinite}@keyframes vuela{50%{transform:translateY(-12px) rotate(-8deg)}}
.tarj h2{margin:12px 0 6px;font-size:22px}.tarj p{margin:0;color:#666;font-size:15px}
.barra{height:8px;background:#f0f0f5;border-radius:8px;overflow:hidden;margin-top:18px}.barra div{height:100%;width:0;background:linear-gradient(90deg,#ff512f,#dd2476,#7b2ff7);border-radius:8px;transition:width .6s ease}
.ok{width:90px;height:90px;border-radius:50%;background:#34c759;margin:0 auto;display:flex;align-items:center;justify-content:center;animation:pop .5s cubic-bezier(.2,1.6,.4,1)}@keyframes pop{from{transform:scale(0)}}
.ok svg{width:50px;stroke:#fff;stroke-width:6;fill:none;stroke-linecap:round;stroke-dasharray:60;stroke-dashoffset:60;animation:dib .5s .3s forwards}@keyframes dib{to{stroke-dashoffset:0}}
.btns{display:grid;gap:10px;margin-top:20px}.btns a,.btns button{display:block;padding:15px;border-radius:14px;font-weight:800;font-size:16px;text-decoration:none;border:0;cursor:pointer}
.b1{background:#1c1c1e;color:#fff}.b2{background:#f2f2f7;color:#1c1c1e}
.conf{position:fixed;top:-10px;width:10px;height:14px;z-index:10;animation:cae linear forwards}@keyframes cae{to{transform:translateY(110vh) rotate(720deg)}}
.pie{text-align:center;color:#fff;opacity:.85;font-size:13px;margin-top:16px}.pie a{color:#fff}
</style></head><body>
<div class="top"><h1>⚡ Publicar ya</h1><p>Pega el enlace y sale al instante en el sitio y en Telegram</p></div>
<div class="box"><div class="panel">
 <div class="campo"><textarea id="u" placeholder="Pega aquí el enlace de Amazon" autocomplete="off"></textarea><button class="pegar" id="pegar">📋 Pegar</button></div>
 <div class="buscando" id="bus"><div class="spin"></div>Buscando el producto…</div>
 <div class="aviso" id="av"></div>
 <div class="prod" id="prod">
  <div class="fila"><img id="foto" alt=""><div><div class="tit" id="tit"></div><div class="pr"><b id="pr"></b><s id="an"></s><i id="ds"></i></div></div></div>
  <div class="tipos"><div class="tipo sel" id="tNor">🛍️ Oferta normal<small>Formato de siempre</small></div><div class="tipo err" id="tErr">🚨 Error de precio<small>«¡Corran, vuela!»</small></div></div>
  <button class="go" id="go">🚀 Publicar ahora</button>
 </div>
</div>
<div class="pie">Tip: en el celular usa «Agregar a pantalla de inicio» para abrirlo con un toque · <a href="<?php echo esc_url(admin_url('tools.php?page=uo-enlace&lista=1')); ?>">Historial y varios enlaces a la vez</a></div></div>
<div class="capa" id="capa"><div class="tarj" id="tarj"></div></div>
<script>
(function(){
 var N=<?php echo wp_json_encode($n); ?>,A=<?php echo wp_json_encode($aj); ?>,$=function(i){return document.getElementById(i)},url='',vista='',t=null,err=0;
 function post(d){var f=new FormData();f.append('action','uorap');f.append('n',N);for(var k in d)f.append(k,d[k]);return fetch(A,{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()})}
 function money(x){return '$'+Number(x).toLocaleString('es-MX',{maximumFractionDigits:2})}
 function aviso(h){var a=$('av');a.innerHTML=h;a.className='aviso'+(h?' on':'')}
 function tipo(e){err=e;$('tNor').className='tipo'+(e?'':' sel');$('tErr').className='tipo err'+(e?' sel':'');$('go').className='go'+(e?' err':'');$('go').textContent=e?'🚨 Publicar ERROR DE PRECIO':'🚀 Publicar ahora'}
 function ver(){var u=$('u').value.trim();if(!u||u===vista)return;vista=u;$('prod').className='prod';aviso('');$('bus').className='buscando on';
  post({op:'ver',url:u}).then(function(r){$('bus').className='buscando';if(!r.ok){aviso('❌ '+(r.motivo||'No se pudo.'));return}
   url=u;$('foto').src=r.foto||'';$('tit').textContent=r.tit;$('pr').textContent=money(r.precio);$('an').textContent=r.antes>r.precio?money(r.antes):'';$('ds').textContent=r.desc?('-'+r.desc+'%'):'';$('ds').style.display=r.desc?'':'none';tipo(0);$('prod').className='prod on'})
  .catch(function(){$('bus').className='buscando';aviso('❌ Sin conexión, intenta de nuevo.');vista=''})}
 $('u').addEventListener('input',function(){clearTimeout(t);t=setTimeout(ver,350)});
 $('pegar').addEventListener('click',function(){if(navigator.clipboard&&navigator.clipboard.readText){navigator.clipboard.readText().then(function(x){$('u').value=x;ver()}).catch(function(){$('u').focus()})}else{$('u').focus()}});
 $('tNor').onclick=function(){tipo(0)};$('tErr').onclick=function(){tipo(1)};
 function capa(h){$('tarj').innerHTML=h;$('capa').className='capa on'}
 function cargando(txt,pct){capa('<div class="cohete">🚀</div><h2>Estamos publicando tu oferta</h2><p id="ct">'+txt+'</p><div class="barra"><div id="br" style="width:'+pct+'%"></div></div>')}
 function confeti(){var c=['#ff3b30','#ffcc00','#34c759','#2f80ed','#af52de','#ff9500'];for(var i=0;i<70;i++){var d=document.createElement('div');d.className='conf';d.style.left=Math.random()*100+'vw';d.style.background=c[i%6];d.style.animationDuration=(1.6+Math.random()*1.6)+'s';d.style.animationDelay=(Math.random()*.4)+'s';document.body.appendChild(d);setTimeout(function(x){x.remove()}.bind(null,d),3600)}}
 function otra(){$('capa').className='capa';$('u').value='';vista='';url='';$('prod').className='prod';aviso('');$('u').focus()}
 window.uorapOtra=otra;
 $('go').addEventListener('click',function(){var b=this;b.disabled=true;cargando('Preparando…',8);
  post({op:'pub',url:url,err:err}).then(function(r){
   if(!r.ok){b.disabled=false;capa('<div style="font-size:60px">😕</div><h2>No se pudo publicar</h2><p>'+(r.motivo||'')+'</p><div class="btns">'+(r.ver?'<a class="b1" href="'+r.ver+'" target="_blank">Ver la oferta</a>':'')+'<button class="b2" onclick="uorapOtra()">Volver</button></div>');return}
   var id=r.id,n=0,pasos=['Leyendo el producto en Amazon…','Armando la ficha con fotos y tu enlace…','Revisando precio y enlace de afiliado…','Casi lista…'];
   (function sondeo(){post({op:'estado',id:id}).then(function(e){n++;
     if(e.estado==='publicada'){b.disabled=false;confeti();capa('<div class="ok"><svg viewBox="0 0 52 52"><path d="M14 27l8 8 16-17"/></svg></div><h2>¡Éxito! Tu oferta ya está publicada</h2><p>'+(err?'🚨 Salió como <b>error de precio</b>. ':'')+(e.tg&&e.tg!=='ya estaba enviada'?'Telegram: '+e.tg:'Ya salió en Telegram. Ahora se está mandando a tu página de Facebook, Instagram, Threads, canal de WhatsApp, grupos de Facebook y se arma su reel. Te aviso por Telegram en cuáles salió.')+'</p><div class="btns"><a class="b1" href="'+e.ver+'" target="_blank">Ver mi oferta</a><button class="b2" onclick="uorapOtra()">⚡ Publicar otra</button></div>');return}
     if(e.estado==='borrador'||e.estado==='error'){b.disabled=false;capa('<div style="font-size:60px">⚠️</div><h2>Se quedó en borrador</h2><p>'+(e.motivo||e.estado)+'</p><div class="btns">'+(e.editar?'<a class="b1" href="'+e.editar+'" target="_blank">Abrir el borrador</a>':'')+'<button class="b2" onclick="uorapOtra()">Volver</button></div>');return}
     var ct=$('ct'),br=$('br');if(ct){ct.textContent=pasos[Math.min(pasos.length-1,Math.floor(n/4))]+' ('+(n*2)+' s)'}if(br){br.style.width=Math.min(92,10+n*4)+'%'}
     setTimeout(sondeo,2000)}).catch(function(){setTimeout(sondeo,3000)})})();
  }).catch(function(){b.disabled=false;capa('<div style="font-size:60px">📶</div><h2>Sin conexión</h2><p>Intenta de nuevo.</p><div class="btns"><button class="b2" onclick="uorapOtra()">Volver</button></div>')})});
 $('u').focus();
})();
</script></body></html><?php
}
