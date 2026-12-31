// UO-BLOG · Difusion de los articulos del blog a Facebook, Instagram, Threads y Bluesky (3 dic 2026, sesion claude-3dic-blog-p)
// Telegram va por el snippet 10 (acepta el tipo blog desde hoy y usa uobd_texto_tg()).
// Reutiliza las claves y publicadores del 432 sin tocarlo. Cola propia: opcion uobd_cola. Registro: uobd_estado.
// Escotillas: opcion uoblogd_off = 1, y las del 432 (uosoc_off, uo_pausa_trabajos, modo distinto de activo).
// Ritmo: por red, un articulo cada 15 min como minimo; nada de 0:00 a 6:59.
if (!defined('ABSPATH')) { return; }

function uobd_cat($id) {
    $t = get_the_terms($id, 'blog_category');
    if (!$t || is_wp_error($t)) { return ''; }
    foreach ($t as $x) { if ($x->slug !== 'guias-de-compra') { return $x->name; } }
    return $t[0]->name;
}

function uobd_resumen($id, $max = 240) {
    $p = get_post($id);
    $txt = ($p && $p->post_excerpt !== '') ? $p->post_excerpt : wp_strip_all_tags(strip_shortcodes((string) get_post_field('post_content', $id)));
    $txt = trim(preg_replace('/\s+/u', ' ', html_entity_decode($txt, ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($txt) > $max) { $txt = rtrim(mb_substr($txt, 0, $max - 1)) . '…'; }
    return $txt;
}

function uobd_titulo($id) {
    return trim(html_entity_decode(wp_strip_all_tags(get_the_title($id)), ENT_QUOTES, 'UTF-8'));
}

function uobd_texto_tg($id) {
    $cat = uobd_cat($id);
    $m = '📰 <b>Nuevo en el blog</b>' . ($cat !== '' ? ' · ' . htmlspecialchars($cat, ENT_QUOTES) : '') . "\n\n";
    $m .= '✅ <b>' . htmlspecialchars(uobd_titulo($id), ENT_QUOTES) . "</b>\n\n";
    $m .= htmlspecialchars(uobd_resumen($id, 300), ENT_QUOTES) . "\n\n";
    $m .= '📖 Léelo completo 👉🏻 ' . (function_exists('uopm_short_url') ? uopm_short_url($id) . '?r=t' : get_permalink($id)); // 15 dic 2026: mide clics de Telegram
    return $m;
}

function uobd_texto_red($id, $red) {
    $tit = uobd_titulo($id);
    $link = get_permalink($id);
    $uo_m = array('facebook' => 'fp', 'instagram' => 'ig', 'threads' => 'th'); // 15 dic 2026: enlace corto con la marca de cada red
    if (isset($uo_m[$red]) && function_exists('uopm_short_url')) { $link = uopm_short_url($id) . '?r=' . $uo_m[$red]; }
    if ($red === 'bluesky') {
        if (mb_strlen($tit) > 180) { $tit = mb_substr($tit, 0, 177) . '…'; }
        return '📰 Nuevo en el blog: ' . $tit . "\n\n👉 " . $link;
    }
    $l = array('📰 Nuevo en el blog: ' . $tit, '', uobd_resumen($id, $red === 'threads' ? 220 : 300), '');
    if ($red === 'instagram') {
        $l[] = '👉 Léelo completo en ultraofertas.mx/blog (enlace en nuestra bio)';
        $l[] = '';
        $l[] = '#UltraOfertas #Ahorro #Ofertas #Mexico';
    } else {
        $l[] = '👉 ' . $link;
        if ($red === 'threads') { $l[] = '#Ahorro'; }
    }
    $txt = implode("\n", $l);
    if ($red === 'threads' && mb_strlen($txt) > 495) { $txt = mb_substr($txt, 0, 495); }
    return $txt;
}

// Los publicadores del 432 piden su texto con este filtro: para un articulo del blog se usa el nuestro.
add_filter('uosoc_texto', function ($txt, $d, $red) {
    if (empty($d['id']) || get_post_type((int) $d['id']) !== 'blog') { return $txt; }
    return uobd_texto_red((int) $d['id'], $red);
}, 50, 3);

function uobd_datos($id) {
    $img = ''; $ruta = '';
    if (!has_post_thumbnail($id) && function_exists('uobp_portada')) { uobp_portada($id); } // 3 dic: portada propia (551) si no tiene imagen
    if (function_exists('uosoc_imagen')) { list($img, $ruta) = uosoc_imagen($id); }
    $link = get_permalink($id);
    return array('id' => (int) $id, 'tit' => uobd_titulo($id), 'pr' => 0, 'old' => 0, 'pct' => 0, 'tienda' => '', 'amazon' => false,
        'link' => $link, 'perma' => $link, 'img' => $img, 'ruta' => $ruta);
}

/* 31 dic 2026 (Sergio: «solamente trae foto de un producto y no la portada que tiene el blog»):
   - Se esperaba 2 minutos y la portada tarda unos 10. Ahora todas las redes esperan la portada (613), hasta 20 min.
   - En Facebook iba como enlace y Facebook elegia sola la imagen: la foto de un producto o el logo. Ahora va la portada entera como foto, con el enlace en el texto. */
function uobd_espera($id) { return function_exists('uopr_espera_tg') && uopr_espera_tg((int) $id); }
function uobd_portada_url($id) {
    $u = function_exists('uopr_url_tg') ? (string) uopr_url_tg((int) $id) : '';
    if ($u === '' && function_exists('uosoc_imagen')) { $x = uosoc_imagen((int) $id); $u = (string) $x[0]; }
    return preg_match('/\.(jpe?g|png)$/i', $u) ? $u : '';
}
function uobd_pub_facebook($d, $cfg, $sec) {
    $u = uobd_portada_url($d['id']);
    if ($u !== '') {
        list($c, $j) = uosoc_http('https://graph.facebook.com/' . $cfg['gv'] . '/' . rawurlencode($cfg['fb_page']) . '/photos', array('method' => 'POST',
            'body' => array('url' => $u, 'caption' => uosoc_texto($d, 'facebook'), 'access_token' => $sec['fb_token']), 'timeout' => 30));
        if ($c === 200 && (!empty($j['post_id']) || !empty($j['id']))) { return array('ok' => true, 'id' => !empty($j['post_id']) ? $j['post_id'] : $j['id']); }
        if ($c === 0 || $c >= 500) { return array('ok' => false, 'err' => uosoc_err($c, $j)); } // pudo haber salido: no se repite como enlace
    }
    return uosoc_pub_facebook($d, $cfg, $sec);
}

function uobd_anota(&$e, $tipo, $txt, $post = 0) {
    if (!isset($e['log']) || !is_array($e['log'])) { $e['log'] = array(); }
    array_unshift($e['log'], array('t' => current_time('mysql'), 'tipo' => $tipo, 'txt' => $txt, 'post' => (int) $post));
    $e['log'] = array_slice($e['log'], 0, 120);
}

add_action('transition_post_status', function ($nuevo, $viejo, $p) {
    if ($nuevo !== 'publish' || $viejo === 'publish' || !$p || $p->post_type !== 'blog') { return; }
    if (get_option('uoblogd_off')) { return; }
    $c = get_option('uobd_cola', array());
    if (!is_array($c)) { $c = array(); }
    $c[(int) $p->ID] = time();
    update_option('uobd_cola', $c, false);
}, 20, 3);

function uobd_vuelta() {
    if (get_option('uoblogd_off') || get_option('uosoc_off') || get_option('uo_pausa_trabajos')) { return; }
    if (!function_exists('uosoc_cfg') || !function_exists('uosoc_lista')) { return; }
    if ((int) current_time('G') < 7) { return; }
    $cola = get_option('uobd_cola', array());
    if (!is_array($cola) || !$cola) { return; }
    if (get_transient('uobd_lock')) { return; }
    set_transient('uobd_lock', 1, 4 * MINUTE_IN_SECONDS);
    $t0 = microtime(true);
    $cfg = uosoc_cfg();
    $sec = uosoc_sec();
    $e = get_option('uobd_estado', array());
    if (!is_array($e)) { $e = array(); }
    if (!isset($e['red']) || !is_array($e['red'])) { $e['red'] = array(); }
    $ahora = time();
    asort($cola);
    if ($cfg['modo'] === 'activo') {
        foreach (uosoc_redes() as $red => $nombre) {
            if (microtime(true) - $t0 > 25) { break; }
            if (!uosoc_lista($red, $cfg, $sec)) { continue; }
            $er = array_merge(array('ult' => 0, 'pend' => null), isset($e['red'][$red]) && is_array($e['red'][$red]) ? $e['red'][$red] : array());
            if (!empty($er['pend']) && is_array($er['pend'])) {
                $fn = 'uosoc_fin_' . $red;
                $r = $fn($er['pend']['c'], $cfg, $sec);
                if (!empty($r['ok'])) {
                    update_post_meta($er['pend']['post'], '_uobd_' . $red, $r['id']);
                    uobd_anota($e, 'publicada', $nombre . ': ' . uobd_titulo($er['pend']['post']), $er['pend']['post']);
                    $er['pend'] = null;
                } elseif ($ahora - (int) $er['pend']['ts'] > 30 * MINUTE_IN_SECONDS) {
                    update_post_meta($er['pend']['post'], '_uobd_' . $red, 'error');
                    uobd_anota($e, 'error', $nombre . ': no se pudo terminar (' . (isset($r['err']) ? $r['err'] : '?') . ')', $er['pend']['post']);
                    $er['pend'] = null;
                }
                $e['red'][$red] = $er;
                continue;
            }
            if ($ahora - (int) $er['ult'] < 15 * MINUTE_IN_SECONDS) { $e['red'][$red] = $er; continue; }
            $pid = 0;
            foreach ($cola as $id => $ts) {
                if ($ahora - (int) $ts < 120 || get_post_status($id) !== 'publish') { continue; }
                if (get_post_meta($id, '_uobd_' . $red, true) !== '') { continue; }
                if (uobd_espera($id)) { continue; } // 31 dic 2026: igual que Telegram, espera su portada
                $pid = (int) $id;
                break;
            }
            if (!$pid) { $e['red'][$red] = $er; continue; }
            $fn = $red === 'facebook' ? 'uobd_pub_facebook' : 'uosoc_pub_' . $red;
            $r = $fn(uobd_datos($pid), $cfg, $sec);
            $er['ult'] = $ahora;
            if (!empty($r['ok']) && !empty($r['pend'])) {
                $er['pend'] = array('c' => $r['pend'], 'post' => $pid, 'ts' => $ahora);
                update_post_meta($pid, '_uobd_' . $red, 'preparando');
                uobd_anota($e, 'cola', $nombre . ': preparando «' . uobd_titulo($pid) . '»', $pid);
            } elseif (!empty($r['ok'])) {
                update_post_meta($pid, '_uobd_' . $red, $r['id']);
                uobd_anota($e, 'publicada', $nombre . ': ' . uobd_titulo($pid), $pid);
            } else {
                update_post_meta($pid, '_uobd_' . $red, empty($r['saltar']) ? 'error' : 'saltada');
                uobd_anota($e, empty($r['saltar']) ? 'error' : 'info', $nombre . ': ' . (isset($r['err']) ? $r['err'] : '?') . ' · «' . uobd_titulo($pid) . '»', $pid);
            }
            $e['red'][$red] = $er;
        }
    }
    foreach ($cola as $id => $ts) {
        if ($ahora - (int) $ts > DAY_IN_SECONDS || get_post_status($id) !== 'publish') { unset($cola[$id]); continue; }
        $falta = false;
        foreach (uosoc_redes() as $red => $n) {
            if (uosoc_lista($red, $cfg, $sec) && in_array(get_post_meta($id, '_uobd_' . $red, true), array('', 'preparando'), true)) { $falta = true; break; }
        }
        if (!$falta) { unset($cola[$id]); }
    }
    update_option('uobd_cola', $cola, false);
    update_option('uobd_estado', $e, false);
    delete_transient('uobd_lock');
}

add_filter('cron_schedules', function ($s) {
    if (!isset($s['uobd_5min'])) { $s['uobd_5min'] = array('interval' => 300, 'display' => 'Cada 5 minutos (difusion del blog)'); }
    return $s;
});
add_action('uobd_ev', 'uobd_vuelta');
if (!wp_next_scheduled('uobd_ev')) { wp_schedule_event(time() + 120, 'uobd_5min', 'uobd_ev'); }

// Estado para revisar sin abrir la base: admin-ajax.php?action=uobd_estado (solo administradores).
add_action('wp_ajax_uobd_estado', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $e = get_option('uobd_estado', array());
    wp_send_json(array('ok' => true, 'cola' => get_option('uobd_cola', array()), 'log' => isset($e['log']) ? array_slice($e['log'], 0, 40) : array(),
        'modo_432' => function_exists('uosoc_cfg') ? uosoc_cfg()['modo'] : 'sin 432', 'tg_pendientes' => get_option('uo_telegram_pendientes', array())));
});
