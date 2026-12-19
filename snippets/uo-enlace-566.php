

/* UO-AUTO · Publicar desde un enlace (7 dic 2026, sesion claude-7dic-enlaces)
   Sergio: "que yo solamente te pase un enlace y tu crees todo para que se publique de forma automatica,
   como ya lo hacemos en Telegram y en el sitio". Lo pueden usar Sergio (usuario 1) y Mariviuc (usuario 3):
   ella SOLO esto. Lista en la opcion uoenl_usuarios.
   Sin sistema paralelo: misma materia prima (uopm_ext_deals), misma cola de borradores (244 -> 135),
   mismo tag por autor (328/398) y las mismas guardas de tag del publicador automatico (391).
   Diferencias con el 391, pedidas por Sergio: el enlace lo elige una persona, asi que NO se exige
   descuento minimo ni precio anterior mayor. Se mantiene: foto, precio, titulo y el tag del autor
   (sin eso no se publica: es la comision). Solo Amazon por ahora.
   Entradas: Herramientas -> Publicar enlace, y admin-ajax.php?action=uoenl_nueva (POST JSON {n, url}).
   Estado: admin-ajax.php?action=uoenl_estado. Revision cada 5 min por cron y en cada consulta de estado.
   Escotilla: opcion uoenl_off = 1. */
if (!defined('ABSPATH')) { return; }

function uoenl_usuarios() {
    $u = get_option('uoenl_usuarios');
    return is_array($u) && $u ? array_map('intval', $u) : array(1, 3);
}
function uoenl_puede($uid = 0) {
    $uid = $uid ? (int) $uid : get_current_user_id();
    return $uid > 0 && in_array($uid, uoenl_usuarios(), true);
}
function uoenl_opt_guarda($k, $v) {
    delete_option($k);
    add_option($k, $v, '', 'no');
    wp_cache_delete('notoptions', 'options');
    wp_cache_delete('alloptions', 'options');
    wp_cache_delete($k, 'options');
}
function uoenl_lee($k) {
    global $wpdb;
    $v = $wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $k));
    $v = $v ? maybe_unserialize($v) : array();
    return is_array($v) ? $v : array();
}
function uoenl_anota($txt, $uid = 0, $post = 0) {
    $l = uoenl_lee('uoenl_log');
    array_unshift($l, array('t' => current_time('mysql'), 'u' => (int) $uid, 'txt' => $txt, 'post' => (int) $post));
    uoenl_opt_guarda('uoenl_log', array_slice($l, 0, 150));
}

/* Sigue redirecciones a mano (enlaces cortos) y devuelve la URL final. */
function uoenl_final($url) {
    for ($i = 0; $i < 6; $i++) {
        $h = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (preg_match('~(^|\.)amazon\.[a-z.]+$~', $h) && preg_match('~/(?:dp|gp/product|gp/aw/d|product)/([A-Z0-9]{10})~i', $url)) { return $url; }
        $ua = array('redirection' => 0, 'timeout' => 12, 'user-agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148');
        $r = wp_remote_head($url, $ua);
        $loc = is_wp_error($r) ? '' : wp_remote_retrieve_header($r, 'location');
        if (is_array($loc)) { $loc = end($loc); }
        /* 19 dic 2026: a.co y link.amazon no siempre contestan a HEAD (405/403): se repite con GET. */
        if (!$loc) { $r = wp_remote_get($url, $ua); if (is_wp_error($r)) { return $url; } $loc = wp_remote_retrieve_header($r, 'location'); if (is_array($loc)) { $loc = end($loc); }
            if (!$loc) { $b = (string) wp_remote_retrieve_body($r); if (preg_match('~(?:/dp/|/gp/product/|"asin"\s*:\s*"|data-asin="|name="ASIN" value=")([A-Z0-9]{10})~', $b, $mm)) { return 'https://www.amazon.com.mx/dp/' . $mm[1]; } return $url; } }
        if (strpos($loc, 'http') !== 0) { $p = parse_url($url); $loc = $p['scheme'] . '://' . $p['host'] . '/' . ltrim($loc, '/'); }
        $url = $loc;
    }
    return $url;
}
function uoenl_asin($url) {
    $url = trim(html_entity_decode((string) $url));
    if (preg_match('~https?://\S+~i', $url, $mu)) { $url = rtrim($mu[0], '.,;)>»"\''); } /* 19 dic: el texto de «Compartir» de la app de Amazon trae palabras antes del enlace */
    if (!preg_match('~^https?://~i', $url)) { return array('', ''); }
    $h = strtolower((string) parse_url($url, PHP_URL_HOST));
    $es_amz = preg_match('~(^|\.)amazon\.[a-z.]+$~', $h) || preg_match('~(^|\.)(amzn\.to|amzn\.eu|a\.co|amzlinks\.in)$~', $h) || strpos($h, 'link.amazon') !== false;
    if (!$es_amz) { return array('', $h); }
    $f = uoenl_final($url);
    $fh = strtolower((string) parse_url($f, PHP_URL_HOST));
    if (!preg_match('~/(?:dp|gp/product|gp/aw/d|product|d)/([A-Z0-9]{10})(?:[/?#]|$)~i', $f, $m) && !preg_match('~[?&](?:asin|ASIN|pd_rd_i)=([A-Z0-9]{10})~', $f, $m)) { uoenl_anota('Sin producto en el enlace: ' . mb_substr($url, 0, 120) . ' -> ' . mb_substr($f, 0, 160)); return array('', $fh); }
    return array(strtoupper($m[1]), $fh);
}

/* Recibe un enlace y lo manda a la cola de borradores. Devuelve array(ok, motivo|id). */
function uoenl_nueva($url, $uid, $seco = false) {
    global $wpdb;
    if (get_option('uoenl_off')) { return array('ok' => false, 'motivo' => 'Publicar desde enlace esta apagado (uoenl_off).'); }
    if (!uoenl_puede($uid)) { return array('ok' => false, 'motivo' => 'Tu usuario no tiene permiso para publicar enlaces.'); }
    $cnt = (int) get_transient('uoenl_cnt_' . $uid);
    if ($cnt >= 40) { return array('ok' => false, 'motivo' => 'Llevas muchos enlaces en la ultima hora. Espera un poco.'); }
    set_transient('uoenl_cnt_' . $uid, $cnt + 1, HOUR_IN_SECONDS);
    list($asin, $host) = uoenl_asin($url);
    if ($asin === '') {
        if ($host && strpos($host, 'mercadoli') !== false || strpos((string) $host, 'meli.la') !== false) { return array('ok' => false, 'motivo' => 'Mercado Libre todavia no: por ahora solo enlaces de Amazon.'); }
        return array('ok' => false, 'motivo' => 'No encontre un producto de Amazon en ese enlace.');
    }
    if (strpos($host, 'amazon.com.mx') === false) { return array('ok' => false, 'motivo' => 'Por ahora solo Amazon Mexico (amazon.com.mx).'); }
    $t = $wpdb->prefix . 'uopm_ext_deals';
    $ta = $wpdb->prefix . 'uopm_tracked_asins';
    $ya = (int) $wpdb->get_var($wpdb->prepare("SELECT x.post_id FROM {$ta} x JOIN {$wpdb->posts} p ON p.ID = x.post_id WHERE x.asin = %s AND p.post_status = 'publish' AND p.post_date > DATE_SUB(NOW(), INTERVAL 3 DAY) ORDER BY x.post_id DESC LIMIT 1", $asin));
    if ($ya) { return array('ok' => false, 'motivo' => 'Ese producto ya se publico en los ultimos 3 dias.', 'post' => $ya, 'ver' => get_permalink($ya)); }
    foreach (uoenl_lee('uoenl_pend') as $p) { if ($p['asin'] === $asin) { return array('ok' => false, 'motivo' => 'Ese producto ya se esta preparando.'); } }
    if (!class_exists('UOPM_Creators_API')) { return array('ok' => false, 'motivo' => 'No esta la API de Amazon del plugin.'); }
    $api = new UOPM_Creators_API();
    $res = $api->get_items(array($asin));
    if (is_wp_error($res)) { return array('ok' => false, 'motivo' => 'API de Amazon: ' . $res->get_error_message()); }
    $d = isset($res[$asin]) ? $res[$asin] : null;
    if (!$d || empty($d['price'])) { return array('ok' => false, 'motivo' => 'Amazon no da precio para ese producto (puede estar agotado o sin oferta).'); }
    $tit = trim((string) $d['title']);
    $hoy = (float) $d['price'];
    $antes = !empty($d['list_price']) ? (float) $d['list_price'] : null;
    $sav = isset($d['savings_pct']) ? (float) $d['savings_pct'] : null;
    $canon = 'https://www.amazon.com.mx/dp/' . $asin;
    $tag = function_exists('uoamz_tag') ? (string) uoamz_tag($uid, 'amazon.com.mx') : '';
    if ($seco) { return array('ok' => true, 'seco' => 1, 'asin' => $asin, 'tit' => $tit, 'precio' => $hoy, 'antes' => $antes, 'desc' => $sav, 'tag' => $tag, 'foto' => (string) $d['thumbnail'] !== '' ? 1 : 0); }
    $ahora = gmdate('Y-m-d H:i:s');
    $fila = array(
        'source' => 'manual', 'source_ref' => 'Enlace de ' . get_the_author_meta('user_login', $uid), 'ext_id' => md5('uoenl|' . $asin . '|' . microtime(true)),
        'title' => mb_substr($tit, 0, 250), 'body' => $tit . "\n" . '$' . $hoy . ($sav ? ' (-' . round($sav) . '%)' : '') . "\n" . $canon,
        'url' => $canon, 'image' => (string) $d['thumbnail'], 'store' => 'amazon', 'price' => $hoy, 'orig_price' => $antes, 'currency' => 'MXN',
        'disc_pct' => $sav, 'posted_at' => $ahora, 'status' => 'enlace', 'created_at' => $ahora, 'updated_at' => current_time('mysql'),
        'final_url' => $canon, 'product_id' => $asin, 'aff_url' => $canon . ($tag !== '' ? '?tag=' . $tag : ''), 'link_status' => 'propio',
    );
    if (!$wpdb->insert($t, $fila)) { return array('ok' => false, 'motivo' => 'No pude guardar la oferta: ' . $wpdb->last_error); }
    $id = (int) $wpdb->insert_id;
    if (!function_exists('uobg_cola_get') || !function_exists('uobg_cola_set') || !function_exists('uobg_despacha')) { return array('ok' => false, 'motivo' => 'No esta la cola de borradores (snippet 244).'); }
    $cola = uobg_cola_get();
    $cola[] = array('i' => $id, 'u' => (int) $uid);
    uobg_cola_set($cola);
    if (function_exists('uobg_estado_pon')) { uobg_estado_pon($id, 'encolado', array('titulo' => wp_trim_words($tit, 10), 'post' => 0, 'editar' => '')); }
    uobg_despacha();
    $pend = uoenl_lee('uoenl_pend');
    $pend[$id] = array('asin' => $asin, 'u' => (int) $uid, 'hoy' => $hoy, 'ts' => time(), 'tit' => wp_trim_words($tit, 12), 'estado' => 'preparando', 'motivo' => '', 'post' => 0);
    uoenl_opt_guarda('uoenl_pend', $pend);
    uoenl_anota('Recibido ' . $asin . ': ' . wp_trim_words($tit, 10) . ' ($' . $hoy . '), preparando borrador', $uid);
    return array('ok' => true, 'id' => $id, 'tit' => $tit, 'precio' => $hoy, 'desc' => $sav);
}

/* Revisa los borradores ya creados y publica los que pasan. */
function uoenl_revisa() {
    if (get_transient('uoenl_lock')) { return; }
    set_transient('uoenl_lock', 1, 3 * MINUTE_IN_SECONDS);
    global $wpdb;
    $t = $wpdb->prefix . 'uopm_ext_deals';
    $pend = uoenl_lee('uoenl_pend');
    $cambio = false;
    foreach ($pend as $id => $p) {
        if ($p['estado'] !== 'preparando') {
            if (time() - (int) $p['ts'] > 2 * DAY_IN_SECONDS) { unset($pend[$id]); $cambio = true; }
            continue;
        }
        $post = (int) $wpdb->get_var($wpdb->prepare("SELECT post_id FROM {$t} WHERE id = %d", $id));
        if (!$post) {
            if (time() - (int) $p['ts'] > 40 * MINUTE_IN_SECONDS) { $pend[$id]['estado'] = 'error'; $pend[$id]['motivo'] = 'el borrador no se creo en 40 min'; $cambio = true; uoenl_anota($p['tit'] . ': el borrador no se creo en 40 min', $p['u']); }
            continue;
        }
        $cambio = true;
        $pend[$id]['post'] = $post;
        $po = get_post($post);
        if (!$po) { $pend[$id]['estado'] = 'error'; $pend[$id]['motivo'] = 'el borrador desaparecio'; continue; }
        if ($po->post_status === 'publish') { $pend[$id]['estado'] = 'publicada'; continue; }
        if ($po->post_status !== 'draft') { $pend[$id]['estado'] = 'error'; $pend[$id]['motivo'] = 'el borrador esta en ' . $po->post_status; continue; }
        $num = function ($s) { $s = preg_replace('/[^0-9.,]/', '', (string) $s); return (float) str_replace(',', '', $s); };
        $pr = $num(get_post_meta($post, 'rehub_offer_product_price', true));
        $fallos = array();
        if (!has_post_thumbnail($post)) { $fallos[] = 'sin foto'; }
        if ($pr <= 0) { $fallos[] = 'sin precio'; }
        if (trim($po->post_title) === '') { $fallos[] = 'sin titulo'; }
        if (!function_exists('uocorto_arregla_post')) { $fallos[] = 'TAG: falta la guarda de enlaces cortos (398)'; } else { uocorto_arregla_post($post, true); }
        // 8 dic 2026: las guardas del 391 son de Amazon. Las ofertas de otras tiendas (575, desde el navegador) no pasan por ellas;
        // las de Mercado Libre se comprueban con el matt_word de la casa.
        $urlp = rawurldecode((string) get_post_meta($post, 'rehub_offer_product_url', true));
        $amz = stripos($urlp, 'amazon.') !== false || stripos($urlp, 'amzn.') !== false || stripos($urlp, 'a.co/') !== false;
        if ($amz) {
            if (!function_exists('uoauto_tag_mal')) { $fallos[] = 'TAG: falta la guarda del publicador (391)'; } else { $tm = uoauto_tag_mal($post); if ($tm !== '') { $fallos[] = 'TAG: ' . $tm; } }
        } elseif (stripos($urlp, 'mercadoli') !== false && (!function_exists('uoml_mio') || stripos($urlp, 'matt_word=' . uoml_mio()['word']) === false)) {
            $fallos[] = 'TAG: el enlace de Mercado Libre no lleva el matt_word de la casa';
        }
        if (trim($po->post_title) === 'Mercado Libre' || mb_strlen(trim($po->post_title)) < 8) { $fallos[] = 'titulo generico (' . trim($po->post_title) . ')'; }
        if ($fallos) {
            $pend[$id]['estado'] = 'borrador'; $pend[$id]['motivo'] = implode(', ', $fallos);
            uoenl_anota($p['tit'] . ': se queda en borrador (' . implode(', ', $fallos) . ')', $p['u'], $post);
            continue;
        }
        $r = wp_update_post(array('ID' => $post, 'post_status' => 'publish'), true);
        if (is_wp_error($r)) { $pend[$id]['estado'] = 'error'; $pend[$id]['motivo'] = $r->get_error_message(); continue; }
        $tr = !$amz ? '' : (function_exists('uoauto_tag_render') ? uoauto_tag_render($post) : 'falta la guarda del publicador (391)');
        if ($tr !== '') {
            wp_update_post(array('ID' => $post, 'post_status' => 'draft'));
            $pend[$id]['estado'] = 'borrador'; $pend[$id]['motivo'] = 'vuelta a borrador: ' . $tr;
            uoenl_anota('ALERTA ' . $p['tit'] . ': vuelta a borrador, ' . $tr, $p['u'], $post);
            wp_mail(get_option('admin_email'), 'UltraOfertas · publicar enlace: tag revisado', 'La oferta #' . $post . ' se devolvio a borrador: ' . $tr . "\n" . admin_url('tools.php?page=uo-enlace'));
            continue;
        }
        update_post_meta($post, '_uoenl', (int) $p['u']);
        $pend[$id]['estado'] = 'publicada';
        uoenl_anota($p['tit'] . ' publicada ($' . $pr . ')', $p['u'], $post);
    }
    if ($cambio) { uoenl_opt_guarda('uoenl_pend', $pend); }
    delete_transient('uoenl_lock');
}

add_filter('cron_schedules', function ($s) {
    if (!isset($s['uoenl_5min'])) { $s['uoenl_5min'] = array('interval' => 300, 'display' => 'Cada 5 minutos (publicar desde enlace)'); }
    return $s;
});
add_action('uoenl_ev', function () { if (!get_option('uo_pausa_trabajos') && !get_option('uoenl_off')) { uoenl_revisa(); } });
if (!wp_next_scheduled('uoenl_ev')) { wp_schedule_event(time() + 60, 'uoenl_5min', 'uoenl_ev'); }

function uoenl_lista($uid) {
    $out = array();
    foreach (uoenl_lee('uoenl_pend') as $id => $p) {
        if ((int) $p['u'] !== (int) $uid && (int) $uid !== 1) { continue; }
        $out[] = array('id' => (int) $id, 'tit' => $p['tit'], 'estado' => $p['estado'], 'motivo' => $p['motivo'], 'precio' => $p['hoy'], 'ver' => $p['post'] && $p['estado'] === 'publicada' ? get_permalink($p['post']) : '', 'editar' => $p['post'] ? get_edit_post_link($p['post'], 'raw') : '', 'hace' => human_time_diff((int) $p['ts']));
    }
    return array_reverse($out);
}

add_action('wp_ajax_uoenl_nueva', function () {
    nocache_headers();
    $in = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($in) || empty($in['n']) || !wp_verify_nonce((string) $in['n'], 'uoenl')) { wp_send_json(array('ok' => false, 'motivo' => 'La pagina caduco. Recargala.')); }
    $uid = get_current_user_id();
    if (!uoenl_puede($uid)) { wp_send_json(array('ok' => false, 'motivo' => 'Sin permiso'), 403); }
    $res = array();
    $urls = preg_split('~\s+~', trim((string) (isset($in['url']) ? $in['url'] : '')));
    $seco = !empty($in['seco']);
    foreach (array_slice(array_filter($urls), 0, 10) as $u) { $res[] = array('url' => $u) + uoenl_nueva($u, $uid, $seco); }
    wp_send_json(array('ok' => true, 'r' => $res));
});
add_action('wp_ajax_uoenl_estado', function () {
    nocache_headers();
    $uid = get_current_user_id();
    if (!uoenl_puede($uid)) { wp_send_json(array('ok' => false, 'motivo' => 'Sin permiso'), 403); }
    uoenl_revisa();
    wp_send_json(array('ok' => true, 'l' => uoenl_lista($uid)));
});

add_action('admin_menu', function () {
    if (!uoenl_puede()) { return; }
    add_management_page('Publicar enlace', 'Publicar enlace', 'edit_posts', 'uo-enlace', 'uoenl_pantalla');
});

function uoenl_pantalla() {
    if (!uoenl_puede()) { wp_die('Sin permiso'); }
    $aj = admin_url('admin-ajax.php');
    echo '<div class="wrap"><h1>Publicar enlace</h1><p>Pega uno o varios enlaces de Amazon México (uno por linea). Se arma la oferta con los datos de Amazon, tu tag y las fotos, y se publica sola en unos minutos; publicar avisa a Telegram y a redes como siempre. No se exige descuento minimo.</p>';
    echo '<textarea id="uoenl-u" rows="4" class="large-text" placeholder="https://www.amazon.com.mx/..."></textarea>';
    echo '<p><button class="button button-primary" id="uoenl-b">Publicar</button> <span id="uoenl-m"></span></p>';
    echo '<h2>Mis enlaces</h2><table class="widefat striped" style="max-width:1000px"><thead><tr><th>Oferta</th><th>Estado</th><th>Precio</th><th></th></tr></thead><tbody id="uoenl-l"><tr><td colspan="4">Cargando...</td></tr></tbody></table>';
    if (current_user_can('manage_options') && get_current_user_id() === 1) {
        echo '<h2>Registro</h2><table class="widefat striped" style="max-width:1000px"><tbody>';
        foreach (array_slice(uoenl_lee('uoenl_log'), 0, 40) as $l) { echo '<tr><td>' . esc_html($l['t']) . '</td><td>' . esc_html(get_the_author_meta('user_login', $l['u'])) . '</td><td>' . esc_html($l['txt']) . ($l['post'] ? ' · <a href="' . esc_url(get_edit_post_link($l['post'])) . '">#' . (int) $l['post'] . '</a>' : '') . '</td></tr>'; }
        echo '</tbody></table>';
    }
    echo '</div>';
    echo '<script>(function(){var AJ=' . wp_json_encode($aj) . ',N=' . wp_json_encode(wp_create_nonce('uoenl')) . ';var u=document.getElementById("uoenl-u"),b=document.getElementById("uoenl-b"),m=document.getElementById("uoenl-m"),l=document.getElementById("uoenl-l");'
        . 'var E={preparando:"Preparando",publicada:"Publicada",borrador:"Se quedo en borrador",error:"Error"};'
        . 'function td(t){var x=document.createElement("td");x.textContent=t;return x;}'
        . 'function lista(){fetch(AJ+"?action=uoenl_estado",{credentials:"same-origin",cache:"no-store"}).then(function(r){return r.json();}).then(function(j){if(!j.ok){return;}l.innerHTML="";if(!j.l.length){var tr=document.createElement("tr");tr.appendChild(td("Todavia no hay enlaces."));l.appendChild(tr);}j.l.forEach(function(x){var tr=document.createElement("tr");tr.appendChild(td(x.tit+" (hace "+x.hace+")"));tr.appendChild(td((E[x.estado]||x.estado)+(x.motivo?": "+x.motivo:"")));tr.appendChild(td("$"+x.precio));var c=document.createElement("td");if(x.ver){var a=document.createElement("a");a.href=x.ver;a.target="_blank";a.textContent="Ver";c.appendChild(a);}if(x.editar){var e=document.createElement("a");e.href=x.editar;e.textContent=" Editar";c.appendChild(e);}tr.appendChild(c);l.appendChild(tr);});});}'
        . 'b.onclick=function(){var v=u.value.trim();if(!v){return;}b.disabled=true;m.textContent="Enviando...";fetch(AJ+"?action=uoenl_nueva",{method:"POST",credentials:"same-origin",headers:{"Content-Type":"application/json"},body:JSON.stringify({n:N,url:v})}).then(function(r){return r.json();}).then(function(j){b.disabled=false;if(!j.ok){m.textContent=j.motivo||"Error";return;}var ok=0,mal=[];j.r.forEach(function(x){if(x.ok){ok++;}else{mal.push(x.motivo);}});m.textContent=(ok?ok+" en preparacion. ":"")+(mal.length?mal.join(" | "):"");if(ok){u.value="";}lista();}).catch(function(){b.disabled=false;m.textContent="Error de conexion";});};'
        . 'lista();setInterval(lista,15000);})();</script>';
}

/* Acceso directo en el menu de usuario del sitio (el de Monitor de Precios, Cola para compartir y Voz de Claude),
   pedido por Sergio el 7 dic 2026: solo administradores que ademas pueden publicar enlaces (uoenl_usuarios). */
add_action('wp_footer', function () {
    if (!is_user_logged_in() || !current_user_can('manage_options') || !uoenl_puede() || get_option('uoenl_off')) { return; }
    echo '<script>(function(){var U=' . wp_json_encode(admin_url('tools.php?page=uo-enlace')) . ';function pon(){document.querySelectorAll("ul.user-dropdown-intop-menu").forEach(function(ul){if(ul.querySelector("li.uoenl-link-intop")){return;}var li=document.createElement("li");li.className="uoenl-link-intop menu-item";var a=document.createElement("a");a.href=U;var s1=document.createElement("span");s1.style.marginRight="7px";s1.textContent="\u{1F517}";var s2=document.createElement("span");s2.textContent="Publicar enlace";a.appendChild(s1);a.appendChild(s2);li.appendChild(a);var ref=ul.querySelector("li.uopm-monitor-link-intop");if(ref&&ref.nextSibling){ul.insertBefore(li,ref.nextSibling);}else{ul.insertBefore(li,ul.querySelector("li.user-logout-link-intop")||null);}});}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",pon);}else{pon();}setTimeout(pon,1500);setTimeout(pon,4000);})();</script>';
}, 99);

