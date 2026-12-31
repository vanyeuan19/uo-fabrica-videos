/**
 * UO-AVISOS-VIDEOS v1.0.2 (31 dic 2026) · Aviso a Sergio cuando un video ya salió en las redes, con el enlace para verlo.
 * Sergio (31 dic, 11:38): «¿hay alguna forma de que en mi perfil de admin me avises cuando los videos se suban a las plataformas… y que me des el link?». 11:40: «eso es solo para administradores… que cuando yo le haga clic me mande a ver el video… y yo pueda confirmar que estén publicados».
 * - Cada 5 min lee lo último de Instagram, Facebook y Threads (solo lectura) y junta el mismo video en un solo registro. Telegram, WhatsApp, TikTok y YouTube salen de los registros del sitio.
 * - Un aviso por video (campana y teléfono, sin sonar de noche). Si YouTube lo recibe horas después, va otro aviso solo de YouTube.
 * - Al tocarlo abre /videos-publicados/ (solo administradores) con un botón por red. No publica, reenvía ni borra nada.
 * Avisa a la cuenta 1 (opción uovp_quien). Apagar todo: uovp_off=1. Solo el teléfono: uovp_push_off=1. Doc: areas/videos/avisos-de-publicado.md
 */
if (!function_exists('uovp_on')) {
function uovp_on() { return !get_option('uovp_off'); }
function uovp_quien() { return array_map('intval', (array) get_option('uovp_quien', array(1))); }
function uovp_todo() { $d = get_option('uovp', array()); return is_array($d) ? $d : array(); }
function uovp_redes() { return array('ig' => 'Instagram', 'fb' => 'Facebook', 'th' => 'Threads', 'tt' => 'TikTok', 'yt' => 'YouTube', 'tg' => 'Telegram', 'wa' => 'Canal de WhatsApp'); }
/* renglón que identifica al video aunque cada red lleve otro saludo, y el título que se enseña */
function uovp_clave($t) {
    $L = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $t)))); if (!$L) { return array('', ''); } $k = $L[0]; $ti = $L[0];
    foreach (array_slice($L, 0, 6) as $x) { if (strpos($x, '🔥') === 0) { $k = $ti = $x; break; } if (strpos($x, "1\u{FE0F}\u{20E3}") === 0) { $k = $x; break; } }
    return array(substr(md5(mb_substr(trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower(remove_accents($k)))), 0, 60)), 0, 10), mb_strimwidth(trim(preg_replace('/[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}\x{FE0F}\x{20E3}\x{200D}]/u', '', $ti)), 0, 100, '…', 'UTF-8'));
}
function uovp_lee() {
    $o = array(); $m = function_exists('uoed_meta') ? uoed_meta() : null; $er = array();
    if ($m) {
        list($c, $j) = uoed_graph($m, 'GET', $m['ig'] . '/media', array('fields' => 'id,permalink,caption,timestamp,media_product_type', 'limit' => 20), 20); if ($c !== 200) { $er[] = 'ig ' . $c; }
        foreach ((array) ($j['data'] ?? array()) as $x) { if (($x['media_product_type'] ?? '') === 'REELS') { $o[] = array('ig', (string) $x['id'], (string) $x['permalink'], (string) ($x['caption'] ?? ''), strtotime($x['timestamp'])); } }
        list($c, $j) = uoed_graph($m, 'GET', $m['page'] . '/video_reels', array('fields' => 'id,permalink_url,description,created_time', 'limit' => 12), 20); if ($c !== 200) { $er[] = 'fb ' . $c; }
        foreach ((array) ($j['data'] ?? array()) as $x) { $o[] = array('fb', (string) $x['id'], 'https://www.facebook.com/reel/' . rawurlencode($x['id']) . '/', (string) ($x['description'] ?? ''), strtotime($x['created_time'] ?? 'now')); }
    }
    $s = function_exists('uosoc_sec') ? uosoc_sec() : array(); if (!empty($s['th_token'])) {
        $r = wp_remote_get(add_query_arg(array('fields' => 'id,permalink,text,timestamp,media_type', 'limit' => 20, 'access_token' => $s['th_token']), 'https://graph.threads.net/v1.0/me/threads'), array('timeout' => 20)); if (wp_remote_retrieve_response_code($r) !== 200) { $er[] = 'th'; }
        foreach ((array) (json_decode(wp_remote_retrieve_body($r), true)['data'] ?? array()) as $x) { if (($x['media_type'] ?? '') === 'VIDEO') { $o[] = array('th', (string) $x['id'], (string) $x['permalink'], (string) ($x['text'] ?? ''), strtotime($x['timestamp'])); } }
    }
    update_option('uovp_err', $er ? wp_date('Y-m-d H:i') . ' ' . implode(', ', $er) : '', false); usort($o, function ($a, $b) { return $a[4] <=> $b[4]; }); return $o;
}
/* $silencio = primera vuelta: guarda lo que ya había sin avisar */
function uovp_paso() {
    if (!uovp_on() || get_transient('uovp_lock')) { return; } set_transient('uovp_lock', 1, 120);
    $D = uovp_todo(); $ini = (int) get_option('uovp_ini'); $primera = !$ini; if ($primera) { $ini = time(); update_option('uovp_ini', $ini, false); }
    $est = function_exists('uocamp_est') ? uocamp_est() : array(); $de = array(); foreach ($est as $i => $x) { foreach (array('ig', 'fb', 'th') as $r) { if (preg_match('/(\d{8,})$/', (string) ($x[$r]['ok'] ?? ''), $m)) { $de[$m[1]] = (int) $i; } } }
    $visto = array(); foreach ($D as $k => $v) { foreach ($v['r'] as $r => $x) { if (!empty($x['i'])) { $visto[$r . $x['i']] = 1; } } }
    foreach (uovp_lee() as $x) {
        list($r, $i, $l, $txt, $t) = $x; if (isset($visto[$r . $i])) { continue; } list($c, $ti) = uovp_clave($txt); if ($c === '') { continue; } $cid = $de[$i] ?? 0; $k = '';
        foreach ($D as $q => $v) { if (abs($v['t'] - $t) < 20 * HOUR_IN_SECONDS && empty($v['r'][$r]) && (($cid && ($v['c'] ?? 0) === $cid) || $v['k'] === $c)) { $k = $q; } }
        if ($k === '') { $k = 'v' . substr(md5($c . $t), 0, 8); $D[$k] = array('k' => $c, 'n' => $ti, 't' => $t, 'c' => 0, 'r' => array(), 'a' => $primera || $t < $ini - 5 * MINUTE_IN_SECONDS ? 1 : 0); }
        $D[$k]['r'][$r] = array('i' => $i, 'l' => $l, 't' => $t); $D[$k]['t'] = min($D[$k]['t'], $t); if ($cid) { $D[$k]['c'] = $cid; }
    }
    $ids = array(); foreach ($D as $k => $v) { if (!empty($v['c'])) { $ids[$v['c']] = $k; } } $yn = array();
    /* YouTube puede subirlo horas o días después, también videos de antes */
    if (function_exists('uoytd_est')) { $pl = null; foreach (uoytd_est() as $i => $y) { $i = (int) $i; if (empty($y['id']) || ($y['st'] ?? '') !== 'public') { continue; } $t = (int) ($y['t'] ?? 0); $k = $ids[$i] ?? ''; if ($k === '') { if ($t < $ini - ($primera ? DAY_IN_SECONDS : 0)) { continue; } $pl = $pl ?? (function_exists('uocamp_plan') ? uocamp_plan() : array()); $k = 'y' . $i; $ids[$i] = $k; $D[$k] = array('k' => $k, 'n' => isset($pl[$i]) && function_exists('uobuf_titulo') ? uobuf_titulo($pl[$i]) : 'Video ' . $i, 't' => $t, 'c' => $i, 'r' => array(), 'a' => 1); }
        if (empty($D[$k]['r']['yt'])) { $D[$k]['r']['yt'] = array('l' => 'https://youtu.be/' . $y['id'], 't' => $t); if ($D[$k]['a'] && $t >= $ini) { $yn[] = $k; } } } }
    $canal = function_exists('uocre_canal') ? uocre_canal() : 'UltraOfertasMXCanal'; $bu = function_exists('uobuf_est') ? uobuf_est() : array();
    foreach ($ids as $i => $k) { $x = $est[$i] ?? array(); $f = array();
        if (preg_match('/^msg (\d+)/', (string) ($x['tg']['ok'] ?? ''), $m)) { $D[$k]['r']['tg'] = array('l' => 'https://t.me/' . $canal . '/' . $m[1]); } if (!empty($x['wa']['ok'])) { $D[$k]['r']['wa'] = array('l' => ''); }
        foreach ((array) ($bu[$i] ?? array()) as $b) { if (is_array($b) && strpos((string) ($b['url'] ?? ''), 'https://tiktok.com/') === 0) { $D[$k]['r']['tt'] = array('l' => $b['url']); } }
        foreach (array('ig', 'fb', 'th') as $r) { if (!empty($x[$r]['ok']) && empty($D[$k]['r'][$r]) && time() - $D[$k]['t'] > HOUR_IN_SECONDS) { $D[$k]['r'][$r] = array('l' => $r === 'fb' && preg_match('/^reel (\d+)$/', (string) $x[$r]['ok'], $m) ? 'https://www.facebook.com/reel/' . $m[1] . '/' : ''); } }
        foreach (array('ig', 'fb', 'th', 'tg', 'wa') as $r) { if (!empty($x[$r]['err']) && empty($D[$k]['r'][$r])) { $f[] = $r; } } $D[$k]['f'] = $f; }
    uasort($D, function ($a, $b) { return max(array_merge(array($b['t']), array_column($b['r'], 't'))) <=> max(array_merge(array($a['t']), array_column($a['r'], 't'))); }); $D = array_slice($D, 0, 150, true);
    $nu = array(); foreach ($D as $k => $v) { if (empty($v['a']) && (time() - $v['t'] >= 12 * MINUTE_IN_SECONDS || count(array_intersect_key($v['r'], array('ig' => 1, 'fb' => 1, 'th' => 1))) === 3)) { $D[$k]['a'] = time(); $nu[] = 'v_' . $k; } }
    foreach ($yn as $k) { if (isset($D[$k])) { $nu[] = 'y_' . $k; } }
    update_option('uovp', $D, false); if ($nu) { uovp_avisa(array_reverse($nu)); } delete_transient('uovp_lock');
}
/* ---------- el aviso ---------- */
function uovp_texto($a) { $p = explode('_', (string) $a, 2); $v = uovp_todo()[$p[1] ?? ''] ?? null; if (!$v) { return null; } $N = uovp_redes(); $R = array_values(array_intersect_key($N, $v['r'])); $z = count($R) > 1 ? implode(', ', array_slice($R, 0, -1)) . ' y ' . end($R) : ($R[0] ?? '');
    return array($p[0] === 'y' ? 'Ya está en YouTube' : 'Ya salió un video', (strpos($v['n'], '«') === false ? '«' . $v['n'] . '»' : $v['n']) . ($p[0] === 'y' ? '' : ' en ' . $z), home_url('/videos-publicados/?v=' . rawurlencode($p[1]))); }
function uovp_avisa($L) {
    global $wp_filter; foreach (uovp_quien() as $u) { if (!user_can($u, 'manage_options')) { continue; }
        foreach ($L as $a) { if (!function_exists('bp_notifications_add_notification')) { break; } $h = 'bp_notification_after_save'; $g = $wp_filter[$h] ?? null; if ($g) { unset($wp_filter[$h]); } /* el complemento de avisos mandaría otro push igual */
            try { bp_notifications_add_notification(array('user_id' => $u, 'item_id' => time(), 'secondary_item_id' => 0, 'component_name' => 'uovp', 'component_action' => $a, 'date_notified' => bp_core_current_time(), 'is_new' => 1, 'allow_duplicate' => true)); } catch (Throwable $e) { update_option('uovp_err', wp_date('c') . ' ' . $e->getMessage(), false); } if ($g) { $wp_filter[$h] = $g; } }
        if (get_option('uovp_push_off') || !function_exists('uoav_push') || (function_exists('uoav_de_noche') && uoav_de_noche())) { continue; }
        $T = array_values(array_filter(array_map('uovp_texto', $L))); if (!$T) { continue; } $x = count($T) === 1 ? $T[0] : array('Ya salieron ' . count($T) . ' videos', $T[0][1] . ' y más', home_url('/videos-publicados/'));
        uoav_push(uoav_fichas('u' . $u), $x[0], $x[1], $x[2]); }
}
add_filter('bp_notifications_get_registered_components', function ($c) { $c = (array) $c; if (!in_array('uovp', $c, true)) { $c[] = 'uovp'; } return $c; });
add_filter('bp_notifications_get_notifications_for_user', function ($x, $item = 0, $sec = 0, $n = 1, $f = 'string', $a = '', $comp = '') {
    if ($comp !== 'uovp') { return $x; } $t = uovp_texto($a !== '' ? $a : (string) $x); $s = $t ? $t[0] . ': ' . $t[1] : 'Videos publicados'; $u = $t ? $t[2] : home_url('/videos-publicados/');
    return $f === 'string' ? '<a href="' . esc_url($u) . '">' . esc_html($s) . '</a>' : array('text' => $s, 'link' => $u);
}, 10000, 7);
add_filter('cron_schedules', function ($s) { $s['uovp5'] = array('interval' => 300, 'display' => 'Cada 5 min (avisos de videos)'); return $s; });
add_action('init', function () { if (uovp_on()) { if (!wp_next_scheduled('uovp_paso')) { wp_schedule_event(time() + 90, 'uovp5', 'uovp_paso'); } } elseif ($n = wp_next_scheduled('uovp_paso')) { wp_unschedule_event($n, 'uovp_paso'); } });
add_action('uovp_paso', 'uovp_paso');
/* ---------- /videos-publicados/ ---------- */
add_action('template_redirect', function () {
    if (trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') !== 'videos-publicados' || !uovp_on()) { return; }
    nocache_headers(); header('X-Robots-Tag: noindex, nofollow'); if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
    if (!is_user_logged_in()) { wp_safe_redirect(home_url('/entrar/?ir=/videos-publicados/')); exit; } if (!current_user_can('manage_options')) { return; }
    global $wp_query; if ($wp_query) { $wp_query->is_404 = false; } status_header(200); header('Content-Type: text/html; charset=utf-8');
    $D = uovp_todo(); $s = sanitize_key($_GET['v'] ?? ''); if (isset($D[$s])) { $D = array($s => $D[$s]) + $D; } else { $s = ''; } $N = uovp_redes(); $dia = ''; $i = 0;
    ?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Videos publicados</title><style>
*{box-sizing:border-box}body{margin:0;background:#f3f5fa;color:#12234A;font:17px/1.45 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;-webkit-text-size-adjust:100%}header{background:#fff;border-bottom:1px solid #dbe1ee;padding:12px 18px;display:flex;justify-content:space-between;align-items:center;gap:12px}h1{font-size:20px;margin:0}header a{color:#2450B8;font-weight:600;text-decoration:none;padding:10px 0}main{max-width:760px;margin:0 auto;padding:18px 16px 70px}main>p{margin:0 0 16px;color:#46536F}h2{font-size:17px;margin:26px 0 10px}article{background:#fff;border-radius:20px;padding:16px;margin:0 0 12px}article.s{border:2px solid #FFC72E}h3{font-size:18px;line-height:1.3;margin:0}.h{margin:3px 0 12px;font-size:15px;color:#55617C}.b{display:flex;flex-wrap:wrap;gap:8px}.b a,.b span{display:inline-flex;align-items:center;min-height:46px;padding:0 16px;border-radius:23px;font-size:16px;font-weight:600;text-decoration:none}.b a{background:#12234A;color:#fff}.b span{background:#D9F2E1;color:#0F5B2C}.b .f{background:#FBE3DD;color:#8E2408}.p{margin:10px 0 0;font-size:15px;color:#55617C}:focus-visible{outline:3px solid #2b6cff;outline-offset:2px}</style></head><body><header><h1>Videos publicados</h1><a href="<?php echo esc_url(home_url('/sala-videos/')); ?>">Sala de videos</a></header><main><p>Toca una red para ver ahí el video. Solo aparece cuando la red confirmó que ya está publicado.</p><?php
    foreach (array_slice($D, 0, 60, true) as $k => $v) { $f = wp_date('Y-m-d', $v['t']); if ($k !== $s && $f !== $dia) { $dia = $f; echo '<h2>' . esc_html($f === wp_date('Y-m-d') ? 'Hoy' : ($f === wp_date('Y-m-d', time() - DAY_IN_SECONDS) ? 'Ayer' : wp_date('j \d\e F', $v['t']))) . '</h2>'; }
        echo '<article' . ($k === $s ? ' class="s"' : '') . '><h3>' . esc_html($v['n']) . '</h3><p class="h">' . esc_html(wp_date('j \d\e F, H:i', $v['t'])) . '</p><div class="b">'; $no = array();
        foreach ($N as $r => $n) { if (!empty($v['r'][$r]['l'])) { echo '<a target="_blank" rel="noopener" href="' . esc_url($v['r'][$r]['l']) . '">' . esc_html($n) . '</a>'; } elseif (isset($v['r'][$r])) { echo '<span>' . esc_html($n) . ': publicado</span>'; } elseif (in_array($r, (array) ($v['f'] ?? array()), true)) { echo '<span class="f">' . esc_html($n) . ': falló</span>'; } elseif (in_array($r, array('ig', 'fb', 'th'), true) || (!empty($v['c']) && in_array($r, array('tt', 'yt'), true))) { $no[] = $n; } }
        echo '</div>' . ($no && $v['t'] >= (int) get_option('uovp_ini') - HOUR_IN_SECONDS ? '<p class="p">Todavía no aparece en: ' . esc_html(implode(', ', $no)) . '.</p>' : '') . '</article>'; }
    if (!$D) { echo '<p>Todavía no hay videos. La lista se llena cada 5 minutos.</p>'; } echo '</main></body></html>'; exit;
}, 1);
}
