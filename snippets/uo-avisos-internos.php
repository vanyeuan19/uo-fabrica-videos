/**
 * UO-AVISOS-INTERNOS v1.0 (2 ene 2027) · Los correos que el sitio le manda a Sergio (una decisión pendiente, un video por revisar, espacio del servidor…) llegan también a la campana y al teléfono, y con el diseño de los demás correos.
 * Sergio (2 ene, 00:41): «estos ¿por qué no me llegan a mi centro de notificaciones?» y «igual estos».
 * - Solo mira correos dirigidos al correo de administración y con un asunto de los conocidos (uoai_es). Los de usuarios y clientes no se tocan.
 * - Los de la puerta 461 ya llegan en un solo correo al día (2 ene), así que también entran.
 * - El correo sigue saliendo siempre. El mismo asunto no repite campana en 3 días (6 horas si es urgente). De noche no suena; queda en la campana.
 * - Avisa a la cuenta 1 (la misma opción uovp_quien del 956). Nadie más lo ve.
 * Apagar todo: uoai_off=1. Solo el teléfono: uoai_push_off=1. Solo el diseño: uoai_html_off=1. Doc: areas/avisos/avisos-internos.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoai_on')) {
function uoai_on() { return !get_option('uoai_off'); }
function uoai_todo() { $d = get_option('uoai', array()); return is_array($d) ? $d : array(); }
function uoai_es($s) { return (bool) preg_match('/^(\[IMPORTANTE\]\s*)?(\[?UltraOfertas\b|Video largo listo|F[aá]brica de Videos|SEO:|Tu semana en UltraOfertas|Hay un bono|Nueva solicitud de afiliado|Nuevo vendedor|Solicitud de devoluci[oó]n en|Vendedor pide|Corte semanal)/iu', (string) $s); }
function uoai_mio($to) { $a = strtolower(trim((string) get_option('admin_email'))); $t = is_array($to) ? $to : explode(',', (string) $to); return $a !== '' && count($t) === 1 && strtolower(trim(preg_replace('/^.*<|>.*$/', '', (string) reset($t)))) === $a; }
/* título corto, texto y a dónde lleva */
function uoai_lee($s, $m) {
    $s = trim(preg_replace('/^(\[IMPORTANTE\]\s*)?(\[UltraOfertas[^\]]*\]|UltraOfertas\s*[·:-])\s*/iu', '', $s)); $s = str_replace(array('Te espera una decision', 'cambio de codigo', 'sin sesion'), array('Te espera una decisión', 'cambio de código', 'sin sesión'), $s); $s = mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    $p = trim(html_entity_decode(wp_strip_all_tags(preg_replace('~<(style|title)[^>]*>.*?</\1>~is', '', (string) $m)), ENT_QUOTES, 'UTF-8')); $l = '';
    if (preg_match_all('~https?://[^\s<>"\']+~', (string) $m, $x)) { foreach (array_reverse($x[0]) as $u) { $u = set_url_scheme(rtrim(html_entity_decode($u), '.,)'), 'https'); if (wp_parse_url($u, PHP_URL_HOST) === wp_parse_url(home_url(), PHP_URL_HOST) && strpos($u, '/wp-admin/') !== false) { $l = $u; break; } } }
    if (preg_match('/^Te espera una decisión: #(\d+)\s*(.*)$/u', $s, $x)) { return array('Te espera una decisión', $p, $l ?: admin_url('tools.php?page=uo-pendientes&id=' . $x[1]), $x[2]); }
    if (strpos($s, 'Video largo listo') === 0) { return array('Un video largo espera tu autorización', $p, home_url('/estudio/'), trim(preg_replace('/^[^:]*:\s*/', '', $s))); }
    if (preg_match('/^Tu semana en UltraOfertas:\s*(.+)$/u', $s, $x)) { return array('Tu semana en UltraOfertas', ucfirst($x[1]) . '. Toca para ver las gráficas.', home_url('/mi-semana/'), ''); }
    return array($s, $p, $l ?: admin_url(), '');
}
function uoai_texto($k) { $v = uoai_todo()[(string) $k] ?? null; return $v ? array($v['a'], $v['b'], $v['l']) : null; }
function uoai_anota($s, $m) {
    global $wp_filter; list($a, $b, $l, $sub) = uoai_lee($s, $m); $b = trim(preg_replace('~\s*(Verlo:)?\s*https?://\S+~u', ' ', $b)); $b = preg_match('/correo\]/i', $s) ? '' : mb_strimwidth(trim(preg_replace('/\s+/u', ' ', ($sub !== '' ? $sub . '. ' : '') . ($sub !== '' && strpos($a, 'video') ? 'Si no lo autorizas, no sale.' : $b))), 0, 180, '…', 'UTF-8');
    $ur = (bool) preg_match('/IMPORTANTE|Espacio|detuvieron|NO se public|pagado|RECHAZADO/u', $s); $k = substr(md5(preg_replace('/\d{2,}(?=\s*%)/', '', $s)), 0, 10); $D = uoai_todo(); if (isset($D[$k]) && time() - $D[$k]['t'] < ($ur ? 6 * HOUR_IN_SECONDS : 3 * DAY_IN_SECONDS)) { return false; }
    unset($D[$k]); $D = array($k => array('a' => $a, 'b' => $b, 'l' => $l, 't' => time())) + $D; update_option('uoai', array_slice($D, 0, 80, true), false);
    foreach (function_exists('uovp_quien') ? uovp_quien() : array(1) as $u) { if (!user_can($u, 'manage_options') || !function_exists('bp_notifications_add_notification')) { continue; }
        $h = 'bp_notification_after_save'; $g = $wp_filter[$h] ?? null; if ($g) { unset($wp_filter[$h]); } /* el complemento mandaría otro push igual */
        try { bp_notifications_add_notification(array('user_id' => $u, 'item_id' => time(), 'secondary_item_id' => 0, 'component_name' => 'uoai', 'component_action' => $k, 'date_notified' => bp_core_current_time(), 'is_new' => 1, 'allow_duplicate' => true)); } finally { if ($g) { $wp_filter[$h] = $g; } }
        if (!get_option('uoai_push_off') && function_exists('uoav_push') && !(function_exists('uoav_de_noche') && uoav_de_noche())) { uoav_push(uoav_fichas('u' . $u), $a, $b, $l); } }
    return $k;
}
function uoai_html($s, $m) {
    list($a, $b, $l, $sub) = uoai_lee($s, $m); if (strpos($s, 'Video largo listo') === 0 && !get_option('uoest_libre')) { $b = preg_replace('/Se publica solo hoy.*$/su', 'No sale en tus redes hasta que lo autorices en el Estudio de videos.', $b); } $b = preg_replace('~\s*Verlo:\s*https?://\S+\s*$~u', '', $b); $h = '<h1 style="font-size:26px;line-height:1.25;margin:0 0 12px;color:#12234A">' . esc_html($a) . '</h1>' . ($sub !== '' ? '<p style="margin:0 0 14px;font-size:18px;line-height:1.4"><b>' . esc_html($sub) . '</b></p>' : '');
    foreach (preg_split('/\n\s*\n/', trim(str_replace("\r", '', $b))) as $p) { if (trim($p) === '') { continue; } $h .= '<p style="margin:0 0 14px;overflow-wrap:anywhere;word-break:break-word">' . nl2br(str_replace('<a ', '<a style="color:#1F4FD8" ', make_clickable(esc_html(trim($p))))) . '</p>'; }
    $h .= '<p style="margin:22px 0 0"><a href="' . esc_url($l) . '" style="font-size:18px;font-weight:bold"><img src="' . esc_url(uobl_img('b-abrir')) . '" width="194" height="52" alt="Abrir en el sitio" style="display:block;border:0"></a></p>';
    return uobl_pon(uobl_html((object) array('id' => 0, 'correo' => '', 'usuario' => 0, 'cats' => '', 'clave' => '', 'confirmado' => null), $a, $h, ''), '0');
}
add_filter('wp_mail', function ($m) {
    try { if (!uoai_on() || !is_string($m['message'] ?? null) || !uoai_mio($m['to'] ?? '') || !uoai_es($m['subject'] ?? '')) { return $m; } uoai_anota((string) $m['subject'], $m['message']);
        if (!get_option('uoai_html_off') && function_exists('uobl_html') && stripos($m['message'], '<html') === false && stripos(wp_json_encode($m['headers'] ?? ''), 'text\/html') === false) { $m['message'] = uoai_html((string) $m['subject'], $m['message']); $m['headers'] = array_merge(is_array($m['headers'] ?? null) ? $m['headers'] : array_filter(explode("\n", str_replace("\r", '', (string) ($m['headers'] ?? '')))), array('Content-Type: text/html; charset=UTF-8')); }
        elseif (!get_option('uoai_html_off') && function_exists('uobl_html') && strpos((string) $m['subject'], 'Tu semana en UltraOfertas') === 0 && stripos($m['message'], '<html') === false) { $m['message'] = uobl_pon(uobl_html((object) array('id' => 0, 'correo' => '', 'usuario' => 0, 'cats' => '', 'clave' => '', 'confirmado' => null), 'Tu semana en UltraOfertas', '<p style="margin:0 0 6px">Aquí va el resumen. Las gráficas están en el sitio.</p><p style="margin:0 0 4px"><a href="' . esc_url(home_url('/mi-semana/')) . '" style="font-size:18px;font-weight:bold"><img src="' . esc_url(uobl_img('b-abrir')) . '" width="194" height="52" alt="Abrir en el sitio" style="display:block;border:0"></a></p>' . str_replace('padding:20px"', 'padding:10px 0"', $m['message']), ''), '0'); }
    } catch (Throwable $e) { update_option('uoai_err', wp_date('c') . ' ' . mb_substr($e->getMessage(), 0, 200), false); } return $m;
}, 6);
add_filter('bp_notifications_get_registered_components', function ($c) { $c = (array) $c; if (!in_array('uoai', $c, true)) { $c[] = 'uoai'; } return $c; });
add_filter('bp_notifications_get_notifications_for_user', function ($x, $item = 0, $sec = 0, $n = 1, $f = 'string', $a = '', $comp = '') {
    if ($comp !== 'uoai') { return $x; } $t = uoai_texto($a !== '' ? $a : (string) $x); $s = $t ? $t[0] . ': ' . $t[1] : 'Aviso del sitio'; $u = $t ? $t[2] : admin_url();
    return $f === 'string' ? '<a href="' . esc_url($u) . '">' . esc_html($s) . '</a>' : array('text' => $s, 'link' => $u);
}, 10000, 7);
}
