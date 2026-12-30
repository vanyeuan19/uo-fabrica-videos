/**
 * UO-AFILIA v1.0 (30 dic 2026) · Todo enlace a una tienda sale con las cuentas de afiliado de Sergio.
 * Sergio, 01:30 a 01:33: «cualquier enlace… en cualquier sección, en cualquier herramienta… debe redirigir siempre con nuestros enlaces de afiliado, siempre que tengamos un tag de afiliación».
 * - uoaf_fijo($u): convierte al momento (Amazon, Mercado Libre, SHEIN, Soicos, Awin, Admitad y, de último, Digidip). '' si hace falta abrirlo (enlace corto o de otra red).
 * - uoaf_href($u): lo que se pone en la página. Lo que no se puede convertir al momento pasa por /salida/, firmado, y se resuelve al hacer clic (se recuerda 30 días).
 * - Dónde actúa: comentarios, textos con uoaf_texto(), mensajes (915), todos los <a> de las páginas públicas y las redirecciones del sitio (/ir/).
 * - Amazon va siempre directo y a la vista, nunca por /salida/, salvo sus enlaces cortos.
 * - No toca: enlaces que ya son nuestros, los de anunciantes (data-uo-directo), los referidos propios de Mis Links ni sitios que no son tiendas.
 * Apagar: uoaf_off=1 · solo páginas: uoaf_pag_off=1 · solo redirecciones: uoaf_red_off=1. Prueba: admin-ajax action=uoaf&u=<enlace>. Doc: areas/afiliados/todo-con-nuestro-tag.md
 */
if (!defined('ABSPATH')) { return; }
if (!function_exists('uoaf_on')) {
function uoaf_on() { return !get_option('uoaf_off'); }
function uoaf_h($u) { return strtolower((string) wp_parse_url((string) $u, PHP_URL_HOST)); }
function uoaf_es_amazon($h) { return (bool) preg_match('~(^|\.)amazon\.(com|com\.mx|es|ca|co\.uk|de|fr|it|com\.br)$~', $h); }
function uoaf_es_corto($h) { return (bool) preg_match('~^(www\.)?(amzn\.(to|com|eu)|a\.co|link\.amazon|meli\.la|bit\.ly|tinyurl\.com|t\.co|cutt\.ly|ow\.ly|rebrand\.ly|is\.gd|shorturl\.at|temu\.to|tidd\.ly|walmrt\.us|pepper\.to|(s\.click|a|star)\.aliexpress\.com|onelink\.shein\.com(\.mx)?|api-shein\.shein\.com|share\.temu\.com)$~', $h); }
function uoaf_es_red($h) { return (bool) preg_match('~(^|\.)(soicos\.com|awin1\.com|zenaps\.com|digidip\.net|admitad\.com|alitems\.(com|co)|lenkmio\.com|linksredirect\.com|sjv\.io|pxf\.io|tradetracker\.net|tradedoubler\.com|shareasale\.com|anrdoezrs\.net|dpbolvw\.net|kqzyfj\.com|jdoqocy\.com|tkqlhce\.com|go2cloud\.org|skimresources\.com|viglink\.com)$~', $h); }
function uoaf_es_tienda($h) { return (bool) preg_match('~(^|\.)(amazon\.[a-z.]{2,6}|mercadolibre\.com(\.[a-z]{2})?|walmart\.com(\.mx)?|bodegaaurrera\.com\.mx|sams\.com\.mx|coppel\.com|elektra\.(mx|com\.mx)|liverpool\.com\.mx|suburbia\.com\.mx|homedepot\.com\.mx|shein\.[a-z.]{2,6}|temu\.com|aliexpress\.(com|us)|nike\.com|adidas\.mx|puma\.com|costco\.com\.mx|sephora\.com\.mx|sears\.com\.mx|sanborns\.com\.mx|officedepot\.com\.mx|office-depot\.com\.mx|samsung\.com|lg\.com|lenovo\.com|huawei\.com|honor\.com|cyberpuerta\.mx|ddtech\.mx|chedraui\.com\.mx|soriana\.com|elpalaciodehierro\.com|marti\.mx|innovasport\.com|steren\.com\.mx|levi\.com\.mx|hm\.com|whirlpool\.mx|petco\.com\.mx|farmaciasguadalajara\.com|ebay\.com|bestbuy\.com|booking\.com|zara\.com|cuidadoconelperro\.com\.mx|juguetron\.mx|gonvill\.com\.mx|gandhi\.com\.mx)$~', $h); }
/* ¿ya cobra para nosotros? */
function uoaf_nuestro($u) {
    $h = uoaf_h($u); $u = (string) $u;
    if (uoaf_es_amazon($h)) { return function_exists('uoamz_tag_es_autorizado') && uoamz_tag_es_autorizado($u); }
    if (strpos($h, 'mercadolibre.') !== false) { $t = function_exists('uoml_mio') ? (string) uoml_mio()['tool'] : ''; return $t !== '' && preg_match('~[?&#]matt_tool=' . preg_quote($t, '~') . '(\D|$)~', $u) === 1; }
    if (strpos($h, 'soicos.com') !== false) { return preg_match('~[?&]aid=45065(\D|$)~', $u) === 1; }
    if (preg_match('~awin1|zenaps~', $h)) { return preg_match('~[?&](awinaffid|id)=1067843(\D|$)~', $u) === 1; }
    if (strpos($h, 'digidip.net') !== false) { return strpos($h, 'ultraofertas-mx.') === 0; }
    if (strpos($h, 'onelink.shein') === 0) { $i = (string) get_option('uoep_shein_id', 'affiliate_koc_4530040755'); return strpos($u, $i) !== false; }
    return false;
}
function uoaf_ultimo($u) { if (!function_exists('uopm_affiliate_link')) { return ''; } try { $l = (string) uopm_affiliate_link($u); } catch (Throwable $e) { return ''; } return strpos($l, 'https://') === 0 ? $l : ''; }
/* tiendas: el enlace convertido. '' = hay que abrirlo antes. Lo que no es tienda vuelve igual */
function uoaf_fijo($u, $n = 0) {
    $u = trim(html_entity_decode((string) $u, ENT_QUOTES, 'UTF-8')); if (!uoaf_on() || !preg_match('~^https?://~i', $u) || $n > 3) { return $u; }
    $h = uoaf_h($u); if ($h === '' || preg_match('~(^|\.)ultraofertas\.mx$~', $h) || uoaf_nuestro($u)) { return $u; }
    if (uoaf_es_red($h)) { $x = function_exists('uopm_link_unwrap') ? (string) uopm_link_unwrap($u) : $u; if ($x === $u) { parse_str((string) wp_parse_url($u, PHP_URL_QUERY), $q); foreach (array('ued', 'p', 'murl') as $k) { if (!empty($q[$k]) && is_string($q[$k]) && preg_match('~^https?://~i', $q[$k])) { $x = $q[$k]; break; } } } return $x !== $u ? uoaf_fijo($x, $n + 1) : ''; }
    if (uoaf_es_corto($h) || (!$n && preg_match('~mercadolibre\.com(\.mx)?/(sec|social)/~i', $u))) { if (strpos($h, 'meli.la') !== false && in_array($u, array_column(function_exists('uoep_mapa') ? uoep_mapa() : array(), 0), true)) { return $u; } $c = get_transient('uoaf_' . md5($u)); return is_string($c) && $c !== '' ? $c : ''; }
    if (uoaf_es_amazon($h)) {
        $us = (bool) preg_match('~(^|\.)amazon\.com$~', $h); $t = $us ? (function_exists('uoeu_tag') ? (string) uoeu_tag() : '') : ''; if (!function_exists('uoamz_normaliza')) { return $u; }
        $l = $us ? ($t !== '' ? (string) uoamz_normaliza($u, $t) : '') : (string) uoamz_normaliza($u); if ($l !== '') { return $l; }
        $t = $us ? $t : (preg_match('~amazon\.com\.mx$~', $h) && function_exists('uoamz_tag_global') ? (string) uoamz_tag_global() : ''); return $t !== '' ? add_query_arg('tag', rawurlencode($t), remove_query_arg(array('tag', 'ascsubtag'), $u)) : $u;
    }
    if (preg_match('~(^|\.)mercadolibre\.com\.mx$~', $h)) {
        if (preg_match('~/(p|up)/(MLMU?\d{6,})|MLM-?\d{6,}~i', $u) && function_exists('uoep_ml')) { $l = (string) uoep_ml($u); if ($l !== '') { return $l; } if (function_exists('uoep_idml') && ($i = uoep_idml($u)) !== '') { uoep_pide($i, $u); } }
        $b = preg_match('~/p/MLM(\d+)|MLM-?(\d{6,})~i', $u, $m) && !preg_match('~/up/MLMU~i', $u) && function_exists('uoml_enlace_bueno') ? (string) uoml_enlace_bueno(!empty($m[2]) ? $m[2] : $m[1]) : ''; if ($b !== '') { return $b; }
        return function_exists('uoml_pon_tags') ? (string) uoml_pon_tags($u) : $u;
    }
    if (strpos($h, 'shein.') !== false && function_exists('uoep_shein') && ($l = (string) uoep_shein($u)) !== '') { return $l; }
    if (preg_match('~(^|\.)aliexpress\.~', $h)) { $c = get_transient('uoaf_' . md5($u)); return is_string($c) && $c !== '' ? $c : ''; } /* su enlace se pide a AliExpress: solo al hacer clic */
    $l = uoaf_ultimo($u); if ($l === '') { return $u; }
    return !uoaf_es_tienda($h) && strpos($l, 'digidip.net') !== false ? $u : $l; /* un sitio cualquiera no se manda a la red de último recurso */
}
function uoaf_firma($u) { return substr(hash_hmac('sha256', $u, wp_salt('auth') . 'uoaf'), 0, 20); }
function uoaf_href($u) { $u = trim(html_entity_decode((string) $u, ENT_QUOTES, 'UTF-8')); $l = uoaf_fijo($u); return $l !== '' ? $l : home_url('/salida/') . '?f=' . uoaf_firma($u) . '&u=' . rawurlencode($u); }

/* ---------- al hacer clic: abre el enlace corto o de otra red, y lo cambia por el nuestro ---------- */
function uoaf_abre($u) {
    for ($i = 0; $i < 5; $i++) { $h = uoaf_h($u); if (uoaf_es_tienda($h) && !uoaf_es_corto($h) && !preg_match('~/sec/~', $u)) { return $u; }
        $r = wp_safe_remote_get($u, array('timeout' => 6, 'redirection' => 0, 'limit_response_size' => 60000, 'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36')); if (is_wp_error($r)) { return $u; }
        $l = wp_remote_retrieve_header($r, 'location'); $l = is_array($l) ? (string) end($l) : (string) $l; if ($l === '') { return $u; } $l = WP_Http::make_absolute_url($l, $u); if (!preg_match('~^https?://~i', $l)) { return $u; }
        $x = uoaf_es_red(uoaf_h($l)) && function_exists('uopm_link_unwrap') ? (string) uopm_link_unwrap($l) : $l; $u = $x; }
    return $u;
}
function uoaf_resuelve($u) {
    $k = 'uoaf_' . md5($u); $c = get_transient($k); if (is_string($c) && $c !== '') { return $c; }
    $f = uoaf_abre($u);
    if (preg_match('~mercadolibre\.com\.mx/social/~i', $f)) { if (uoaf_nuestro($f) || (function_exists('uoml_mio') && preg_match('~/social/' . preg_quote((string) uoml_mio()['word'], '~') . '([/?#]|$)~i', $f))) { set_transient($k, $u, 30 * DAY_IN_SECONDS); return $u; } /* enlace oficial nuestro: igual */
        if (function_exists('uoml_resuelve_social')) { $r = uoml_resuelve_social($f); if (!empty($r['url'])) { $f = (string) $r['url']; } } }
    $l = uoaf_fijo($f, 1); if ($l === '' && uoaf_es_tienda(uoaf_h($f))) { $l = uoaf_ultimo($f); } if ($l === '' || !preg_match('~^https?://~i', $l)) { $l = $u; }
    set_transient($k, $l, $l === $u ? HOUR_IN_SECONDS : 30 * DAY_IN_SECONDS); return $l;
}
add_action('init', function () {
    if (strtok((string) ($_SERVER['REQUEST_URI'] ?? ''), '?') !== '/salida/') { return; }
    nocache_headers(); header('X-Robots-Tag: noindex, nofollow'); $u = (string) wp_unslash($_GET['u'] ?? ''); $f = (string) ($_GET['f'] ?? '');
    if (!preg_match('~^https?://~i', $u) || strlen($u) > 3000 || !hash_equals(uoaf_firma($u), $f)) { wp_safe_redirect(home_url('/'), 302); exit; }
    $GLOBALS['uoaf_listo'] = true; wp_redirect(uoaf_on() ? uoaf_resuelve($u) : $u, 302); exit;
}, 1);

/* ---------- textos de la gente ---------- */
function uoaf_a($u, $t) { return '<a href="' . esc_url(uoaf_href($u)) . '" target="_blank" rel="nofollow ugc sponsored noopener">' . $t . '</a>'; }
/* recibe texto YA escapado; enlaza solo tiendas y enlaces cortos */
function uoaf_texto($h) { if (!uoaf_on() || stripos((string) $h, 'http') === false) { return $h; } $r = preg_replace_callback('~(?<![\w"\'=/>])https?://[^\s<>"\']+~iu', function ($m) { $u = rtrim($m[0], '.,;:!?)»”'); $c = substr($m[0], strlen($u)); $x = html_entity_decode($u, ENT_QUOTES, 'UTF-8'); $o = uoaf_h($x); return uoaf_es_tienda($o) || uoaf_es_corto($o) || uoaf_es_red($o) ? uoaf_a($x, mb_strimwidth($u, 0, 60, '…', 'UTF-8')) . $c : $m[0]; }, (string) $h); return is_string($r) ? $r : $h; }
/* para los mensajes: enlace escrito => enlace convertido (el texto que se ve no cambia) */
function uoaf_mapa($t) { $o = array(); if (!uoaf_on() || !preg_match_all('~https?://[^\s<>"]+~i', (string) $t, $m)) { return $o; } foreach (array_slice(array_unique($m[0]), 0, 10) as $u) { $h = uoaf_h($u); if (uoaf_es_tienda($h) || uoaf_es_corto($h) || uoaf_es_red($h)) { $l = uoaf_href($u); if ($l !== $u) { $o[$u] = $l; } } } return $o; }
/* cambia los href de tienda de un trozo de página */
function uoaf_html($h) {
    if (!uoaf_on() || stripos((string) $h, 'href=') === false) { return $h; } static $ya = array();
    $r = preg_replace_callback('~<a\b[^>]*?\bhref=(["\'])(https?://[^"\']+)\1[^>]*>~i', function ($m) use (&$ya) {
        $u = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'); $o = uoaf_h($u); $ugc = (bool) preg_match('~\brel=["\'][^"\']*\bugc\b~i', $m[0]);
        if (strpos($m[0], 'data-uo-directo') !== false || !(uoaf_es_tienda($o) || ($ugc && (uoaf_es_corto($o) || uoaf_es_red($o)))) || preg_match('~^(ads|afiliados|affiliate-program|associates|sellercentral|vender|developers?|business|aws|music|news|press)\.~', $o) || preg_match('~amazon\.[a-z.]+/(gp/help|hz/|ap/)|/(ayuda|terminos|privacidad|legal)(/|$)~i', $u)) { return $m[0]; }
        if (!isset($ya[$u])) { $ya[$u] = uoaf_href($u); } return $ya[$u] === $u ? $m[0] : str_replace($m[1] . $m[2] . $m[1], $m[1] . esc_url($ya[$u]) . $m[1], $m[0]);
    }, (string) $h); return is_string($r) ? $r : $h;
}
add_filter('comment_text', 'uoaf_html', 12);
add_action('template_redirect', function () { if (uoaf_on() && !get_option('uoaf_pag_off') && !is_feed() && !is_robots() && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && !preg_match('~^/(anunciantes|collab|mislinks|salida)(/|$)~', strtok((string) $_SERVER['REQUEST_URI'], '?'))) { ob_start('uoaf_html'); } }, -9998);
/* redirecciones del sitio hacia una tienda (/lista/ir/, /gratis/ir/, /arbol/ir/…) */
add_filter('wp_redirect', function ($l) {
    if (!is_string($l) || !empty($GLOBALS['uoaf_listo']) || !uoaf_on() || get_option('uoaf_red_off') || is_admin() || strpos($l, 'http') !== 0 || !uoaf_es_tienda(uoaf_h($l)) && !preg_match('~^https://(?!ultraofertas-mx)[^/]*digidip\.net/~', $l)) { return $l; }
    if (preg_match('~^/(anunciantes|collab|mislinks|wp-)~', (string) ($_SERVER['REQUEST_URI'] ?? '')) || uoaf_nuestro($l)) { return $l; } $f = uoaf_fijo($l); return $f !== '' ? $f : uoaf_resuelve($l);
}, 60);
/* Mercado Libre y SHEIN envueltos en Digidip: se sacan y van con nuestra cuenta directa */
add_filter('wp_redirect', function ($l) { if (!is_string($l) || strpos($l, 'https://ultraofertas-mx.digidip.net/') !== 0 || !uoaf_on() || get_option('uoaf_red_off')) { return $l; } $x = function_exists('uopm_link_unwrap') ? (string) uopm_link_unwrap($l) : $l; if (!preg_match('~(^|\.)(mercadolibre\.com\.mx|meli\.la|shein\.[a-z.]+|amazon\.[a-z.]+|amzn\.to|a\.co)$~', uoaf_h($x))) { return $l; } $f = uoaf_fijo($x); return $f !== '' ? $f : uoaf_resuelve($x); }, 59);
add_action('wp_ajax_uoaf', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $u = (string) wp_unslash($_GET['u'] ?? ''); wp_send_json(array('ok' => true, 'sale' => uoaf_href($u), 'final' => uoaf_resuelve($u))); });
}
