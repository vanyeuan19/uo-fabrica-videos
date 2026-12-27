/**
 * UO-BANCOS v1.0 (27 dic 2026, pedido de Sergio) · Descuentos bancarios claros en cada oferta
 * Antes: el canal de origen traía la lista de bancos y códigos, pero solo se guardaba la palabra «BANCARIO», que salía como si fuera un código.
 * 1) «BANCARIO», «cupón bancario» y parecidos nunca se muestran como código.
 * 2) Si la oferta trae descuentos de bancos vigentes: tabla por banco (código, mínimo, tope, precio final) y pasos para usarlo.
 * 3) Vigencia: un código cuenta como vigente si algún canal lo publicó en las últimas 36 h y no pasó su fecha oficial (opción uobk_fin). El navegador lo vuelve a comprobar.
 * Apagar: uobk_off=1. Estado: admin-ajax.php?action=uobk[&post=ID]
 */
if (!function_exists('uobk_generico')) {
/* ?uobk_dia=2026-12-21 (solo administradores): ver una oferta como se vio ese día */
function uobk_dia() { static $d = null; if ($d === null) { $d = isset($_GET['uobk_dia']) && function_exists('wp_get_current_user') && did_action('init') && current_user_can('manage_options') ? (int) strtotime(sanitize_text_field(wp_unslash($_GET['uobk_dia'])) . ' 05:00:00 UTC') : 0; } return $d; }
function uobk_ahora() { return (int) apply_filters('uobk_ahora', uobk_dia() ?: time()); }
function uobk_generico($v) { return is_string($v) && preg_match('/bancari/i', $v) === 1; }
/* lo que sí es código cuando venía junto: «REGRESO10 + cupón bancario» */
function uobk_limpio($v) { return preg_match('/^["“”\s]*([A-Z0-9]{5,20})["“”\s]*\+/u', $v, $m) && !in_array($m[1], array('ACUMULABLE', 'CUPON', 'CUPONES', 'BANCARIO'), true) ? $m[1] : ''; }
function uobk_num($s) { return (float) str_replace(array('$', ',', ' '), '', (string) $s); }
function uobk_banco($n) {
    $n = trim(preg_replace('/^(tarjetas?|tc|tdc|cup[oó]n)\s+/iu', '', trim((string) $n))); $k = strtolower(remove_accents($n));
    $b = array('bbva' => 'BBVA', 'banamex' => 'Banamex', 'citibanamex' => 'Banamex', 'santander' => 'Santander', 'hsbc' => 'HSBC', 'banorte' => 'Banorte', 'scotiabank' => 'Scotiabank', 'invex' => 'Invex', 'amex' => 'American Express', 'american express' => 'American Express', 'nu' => 'Nu', 'mercado pago' => 'Mercado Pago', 'mercado credito' => 'Mercado Crédito', 'bancoppel' => 'BanCoppel', 'afirme' => 'Afirme', 'mifel' => 'Mifel', 'openbank' => 'Openbank', 'didi' => 'DiDi', 'inbursa' => 'Inbursa', 'banregio' => 'Banregio', 'hey banco' => 'Hey Banco', 'banco azteca' => 'Banco Azteca', 'stori' => 'Stori', 'plata' => 'Plata', 'klar' => 'Klar', 'rappicard' => 'RappiCard', 'kueski pay' => 'Kueski Pay', 'kueski' => 'Kueski Pay', 'falabella' => 'Falabella', 'uala' => 'Ualá'); return $b[$k] ?? '';
}
/* Dos formatos: «Santander: CODIGO | $7,199» y «Banamex 10%* · CODIGO · Mín. $3,000 · Tope $500». Bonificación: «Banamex (10% bonif.): $7,199». */
function uobk_lee($t) {
    $o = array(); $msi = preg_match('/^\s*\*\s*Solo pagando a meses/miu', (string) $t) === 1;
    foreach (preg_split('/\R/u', (string) $t) as $l) { $l = trim(preg_replace('/^[^\p{L}*]+/u', '', $l));
        if (preg_match('/^([\p{L} ]{2,24}?)\s*:\s*([A-Z][A-Z0-9]{3,19})\s*\|\s*\$?\s*([\d,.]+)/u', $l, $m) && ($b = uobk_banco($m[1])) !== '') { $o[$m[2]] = array('b' => $b, 'c' => $m[2], 'q' => uobk_num($m[3])); }
        elseif (preg_match('/^([\p{L} ]{2,24}?)\s+(\d{1,2})\s*%(\*?)[^·]*·\s*([A-Z][A-Z0-9]{3,19})\b(.*)$/u', $l, $m) && ($b = uobk_banco($m[1])) !== '') { $o[$m[4]] = array('b' => $b, 'c' => $m[4], 'p' => (int) $m[2], 'msi' => $m[3] !== '' && $msi ? 1 : 0, 'min' => preg_match('/m[ií]n\.?\s*\$?\s*([\d,.]+)/iu', $m[5], $x) ? uobk_num($x[1]) : 0, 'tope' => preg_match('/tope\s*\$?\s*([\d,.]+)/iu', $m[5], $x) ? uobk_num($x[1]) : 0, 'nota' => stripos($l, 'prime') !== false ? 'con Prime' : ''); }
        elseif (preg_match('/^([\p{L} ]{2,24}?)\s*\((\d{1,2})\s*%\s*bonif[^)]*\)\s*:\s*\$?\s*([\d,.]+)/iu', $l, $m) && ($b = uobk_banco($m[1])) !== '') { $o['~' . $b] = array('b' => $b, 'c' => '', 'p' => (int) $m[2], 'q' => uobk_num($m[3]), 'bon' => 1); } }
    return $o;
}
function uobk_tienda($s, $t) { $h = strtolower((string) $s); if (strpos($h, 'amazon') !== false || preg_match('~amazon\.com\.mx|^\W*amazon\b~imu', $t)) { return 'amazon'; } if (strpos($h, 'mercadolibre') !== false || preg_match('~mercadolibre|meli\.la|mercado libre~iu', $t)) { return 'mercadolibre'; } return ''; }
/* código => datos juntados de todos los canales, con la última vez que se vio */
function uobk_catalogo() {
    $c = uobk_dia() ? null : get_transient('uobk_cat'); if (is_array($c)) { return $c; } global $wpdb; $c = array(); $t = $wpdb->prefix . 'uopm_ext_deals';
    foreach ((array) $wpdb->get_results($wpdb->prepare("SELECT store,body,posted_at FROM $t WHERE posted_at > %s AND posted_at <= %s AND (body LIKE '%%ancari%%' OR body LIKE '%%onif%%') ORDER BY id DESC LIMIT 1500", gmdate('Y-m-d H:i:s', uobk_ahora() - 6 * DAY_IN_SECONDS), gmdate('Y-m-d H:i:s', uobk_ahora() + 600))) as $r) {
        $ti = uobk_tienda($r->store, $r->body); if ($ti === '') { continue; } $u = strtotime($r->posted_at . ' UTC');
        foreach (uobk_lee($r->body) as $k => $x) { $k = $ti . '|' . $k; unset($x['q']); if (!isset($c[$k])) { $c[$k] = $x + array('t' => $ti, 'u' => $u); } else { $c[$k]['u'] = max($c[$k]['u'], $u); foreach ($x as $a => $v) { if (empty($c[$k][$a]) && $v) { $c[$k][$a] = $v; } } } } }
    if (!uobk_dia()) { set_transient('uobk_cat', $c, 20 * MINUTE_IN_SECONDS); } return $c;
}
/* hasta cuándo se puede mostrar (0 = ya no) */
function uobk_hasta($k, $c) { $x = $c[$k] ?? null; if (!$x) { return 0; } $h = $x['u'] + 36 * HOUR_IN_SECONDS; $f = (array) get_option('uobk_fin', array()); if (!empty($x['c']) && !empty($f[$x['c']])) { $d = new DateTime($f[$x['c']] . ' 23:59:59', new DateTimeZone('America/Mexico_City')); $h = min($h, $d->getTimestamp()); } return $h > uobk_ahora() ? $h : 0; }
function uobk_filas($id) {
    static $m = array(); if (isset($m[$id])) { return $m[$id]; } $m[$id] = array(); if (get_option('uobk_off') || !function_exists('uopb_datos_post')) { return array(); }
    try { $d = uopb_datos_post($id); } catch (Throwable $e) { return array(); } $pr = (float) ($d['precio'] ?? 0); $ti = (string) ($d['tienda'] ?? ''); if ($pr < 100 || !in_array($ti, array('amazon', 'mercadolibre'), true)) { return array(); }
    global $wpdb; $t = $wpdb->prefix . 'uopm_ext_deals'; $g = (int) get_post_meta($id, '_uopm_ext_deal_id', true); $r = $g ? $wpdb->get_row($wpdb->prepare("SELECT body,orig_price,price FROM $t WHERE id=%d", $g)) : null;
    uobk_crudo(true); $gen = uobk_generico((string) get_post_meta($id, 'rehub_offer_product_coupon', true)); uobk_crudo(false);
    $p = $r ? uobk_lee($r->body) : array(); if (!$p && !$gen) { return array(); } /* solo ofertas que de verdad traían descuento bancario */
    $base = 0; if ($r && preg_match('/\$\s?([\d,]+(?:\.\d+)?)/u', $r->body, $x)) { $base = uobk_num($x[1]); }
    $c = uobk_catalogo(); $o = array(); $ks = array_keys($p); if ($gen) { foreach ($c as $k => $x) { if ($x['t'] === $ti && $x['c'] !== '') { $ks[] = substr($k, strlen($ti) + 1); } } }
    foreach (array_unique($ks) as $k) { $h = uobk_hasta($ti . '|' . $k, $c); if (!$h) { continue; } $x = ($p[$k] ?? array()) + $c[$ti . '|' . $k]; foreach ($c[$ti . '|' . $k] as $a => $v) { if (empty($x[$a])) { $x[$a] = $v; } }
        if (!empty($x['min']) && $pr < $x['min']) { continue; } $ah = 0; if (!empty($x['p'])) { $ah = $pr * $x['p'] / 100; if (!empty($x['tope'])) { $ah = min($ah, $x['tope']); } }
        if (isset($p[$k]['q']) && $base > $p[$k]['q']) { $s = $base - $p[$k]['q']; if (!$ah || (empty($x['tope']) && abs($base - $pr) < 1)) { $ah = min($s, $s * $pr / $base + .01); } }
        if ($ah < 1 || $ah > $pr * .6) { continue; } $o[] = array('b' => $x['b'], 'c' => $x['c'], 'bon' => empty($x['bon']) ? 0 : 1, 'p' => (int) ($x['p'] ?? 0), 'min' => (float) ($x['min'] ?? 0), 'tope' => (float) ($x['tope'] ?? 0), 'msi' => (int) ($x['msi'] ?? 0), 'nota' => (string) ($x['nota'] ?? ''), 'ah' => $ah, 'f' => $pr - $ah, 'h' => $h); }
    usort($o, function ($a, $b) { return $a['bon'] <=> $b['bon'] ?: $a['f'] <=> $b['f']; }); return $m[$id] = array_slice($o, 0, 12);
}
function uobk_crudo($v = null) { static $c = false; if ($v !== null) { $c = $v; } return $c; }
add_filter('get_post_metadata', function ($v, $id, $k, $uno) {
    if ($k !== 'rehub_offer_product_coupon' && $k !== '_uopb_sin_tabla') { return $v; } if (uobk_crudo() || get_option('uobk_off') || (is_admin() && !wp_doing_ajax()) || (defined('REST_REQUEST') && REST_REQUEST)) { return $v; }
    if ($k === '_uopb_sin_tabla') { return is_singular('post') && uobk_filas((int) $id) ? array('1') : $v; } /* no repetir la tabla de eventos */
    uobk_crudo(true); $x = (string) get_post_meta($id, $k, true); uobk_crudo(false); return uobk_generico($x) ? array(uobk_limpio($x)) : $v;
}, 20, 4);
function uobk_m($n) { return '$' . number_format($n, 0); }
add_filter('the_content', function ($c) {
    if (is_admin() || is_feed() || !is_singular('post') || !in_the_loop() || !is_main_query() || strpos($c, 'id="tu-banco"') !== false) { return $c; }
    $id = get_the_ID(); $F = uobk_filas($id); if (!$F) { return $c; } $d = uopb_datos_post($id); $e = 'esc_html'; $h = max(array_column($F, 'h')); $n = count(array_unique(array_column($F, 'b')));
    $cod = array_filter($F, function ($x) { return !$x['bon']; }); $bon = array_filter($F, function ($x) { return $x['bon']; });
    $o = '<section id="tu-banco" class="uobk" data-h="' . (int) $h . '" data-f="' . esc_attr(round(min(array_column($F, 'f')))) . '" data-n="' . $n . '"><h2>' . ($n > 1 ? 'El descuento depende de tu tarjeta' : 'Descuento solo con tarjeta ' . $e($F[0]['b'])) . '</h2><p>El precio de ' . $e(uobk_m($d['precio'])) . ' es para cualquier forma de pago. ' . ($n > 1 ? 'Baja más si pagas con uno de estos bancos. Cada banco tiene su propio descuento: busca el tuyo.' : 'Baja más si pagas con ese banco.') . '</p>';
    $fila = function ($x) use ($e) { $q = array(); if ($x['p']) { $q[] = $x['p'] . '%' . ($x['bon'] ? ' de bonificación' : ' de descuento'); } if ($x['min']) { $q[] = 'compra mínima ' . uobk_m($x['min']); } if ($x['tope']) { $q[] = 'tope ' . uobk_m($x['tope']); } if ($x['msi']) { $q[] = 'solo a meses sin intereses'; } if ($x['nota']) { $q[] = $x['nota']; } if (!$x['min'] && !$x['tope'] && !$x['bon']) { $q[] = 'revisa el mínimo y el tope en la tienda'; }
        return '<li data-h="' . (int) $x['h'] . '"><div><b>' . $e($x['b']) . '</b>' . ($q ? '<small>' . $e(ucfirst(implode(', ', $q))) . '</small>' : '') . '</div>' . ($x['c'] !== '' ? '<button type="button" data-c="' . esc_attr($x['c']) . '" aria-label="Copiar el código ' . esc_attr($x['c']) . '">' . $e($x['c']) . '<small>Copiar</small></button>' : '<i>Sin código</i>') . '<strong>' . $e(uobk_m($x['f'])) . '<small>' . ($x['bon'] ? 'después de la bonificación' : 'te queda en') . '</small></strong></li>'; };
    if ($cod) { $o .= '<h3>Con cupón de tu banco</h3><ul>' . implode('', array_map($fila, $cod)) . '</ul><ol><li>Copia el código de <b>tu</b> banco. El de otro banco no funciona con tu tarjeta.</li><li>En la tienda, agrega el producto y escribe el código antes de pagar.</li><li>Elige tu tarjeta de ese banco como forma de pago.</li><li>Revisa que el total haya bajado. Si no bajó, no pagues: la promoción se agotó o tu tarjeta no participa.</li></ol>'; }
    if ($bon) { $o .= '<h3>Con bonificación</h3><ul>' . implode('', array_map($fila, $bon)) . '</ul><p>No lleva código. Pagas el precio completo y el banco te regresa el dinero después. Suele pedir registro y meses sin intereses: revísalo con tu banco.</p>'; }
    return $o . '<p class="nt">Los cupones bancarios se agotan rápido y pueden tener límite por cliente. Las condiciones las pone cada banco.</p></section>' . $c;
}, 13); /* después de wpautop: antes metía <p> dentro de cada fila */
add_action('wp_footer', function () {
    if (!is_singular('post') || !uobk_filas(get_queried_object_id())) { return; }
    echo '<style>.uobk{background:#F3F6FD;border-radius:22px;padding:20px;margin:0 0 24px;color:#12234A;scroll-margin-top:90px}.uobk h2{font-size:21px!important;line-height:1.25!important;margin:0 0 6px!important;letter-spacing:-.01em}.uobk h3{font-size:16px!important;margin:18px 0 8px!important}.uobk p{margin:0 0 10px;font-size:15px;line-height:1.45}.uobk ul{list-style:none!important;margin:0!important;padding:0!important}.uobk ul li{display:flex!important;gap:14px;align-items:center;background:#fff;border-radius:15px;padding:12px 16px!important;margin:0 0 8px!important}.uobk ul li:before,.uobk ul li:after{display:none!important;content:none!important}.uobk ul li>div{flex:1;min-width:0}.uobk b,.uobk-ir b{font-weight:700!important}.uobk small{display:block;font-size:12.500px;font-weight:400;color:#5C6883;line-height:1.3}.uobk ul button{border:2px dashed #C99A17;background:#FFF9E3;border-radius:11px;min-height:46px;padding:4px 12px;font-weight:700;font-size:14px;color:#12234A;cursor:pointer;text-transform:none;letter-spacing:0}.uobk ul i{font-style:normal;font-size:13px;color:#5C6883}.uobk ul strong{flex:none;width:96px;text-align:right;font-size:18px;font-weight:700!important}.uobk ul button{flex:none;text-align:center}.uobk ol{margin:12px 0 0!important;padding-left:22px!important;font-size:15px}.uobk ol li{margin:0 0 6px!important}.uobk .nt{margin:12px 0 0;font-size:13px;color:#5C6883}.uobk-ir{display:flex;align-items:center;gap:10px;width:100%;box-sizing:border-box;margin:10px 0;padding:12px 16px;border-radius:15px;background:#E7EEFF;color:#12234A!important;text-decoration:none!important;font-size:15px;line-height:1.3;text-align:left}.uobk-ir b{display:block}.uobk-ir svg{flex:none;margin-left:auto}@media(max-width:520px){.uobk{padding:18px 14px}.uobk ul li{flex-wrap:wrap;gap:10px}.uobk ul button,.uobk ul i{order:3;flex:1 0 100%}}</style>'
        . '<script>(function(){var D=document,s=D.getElementById("tu-banco");if(!s)return;var a=' . (uobk_dia() ?: 'Date.now()/1e3') . ';s.querySelectorAll("li[data-h]").forEach(function(l){if(+l.dataset.h<a)l.remove()});if(+s.dataset.h<a||!s.querySelector("li[data-h]")){s.remove();return}s.addEventListener("click",function(e){var b=e.target.closest("button[data-c]");if(!b)return;var t=b.querySelector("small");navigator.clipboard&&navigator.clipboard.writeText(b.dataset.c).then(function(){t.textContent="Copiado";setTimeout(function(){t.textContent="Copiar"},1600)})});var p=[].slice.call(D.querySelectorAll(".btn_offer_block")).filter(function(x){return x.offsetWidth&&!x.closest("aside,.sidebar,#tu-banco,[class*=sticky],[class*=float]")&&!(x.compareDocumentPosition(s)&2)})[0];if(!p)return;var n=+s.dataset.n,l=D.createElement("a");l.className="uobk-ir";l.href="#tu-banco";l.innerHTML="<span><b>Baja hasta $"+(+s.dataset.f).toLocaleString("es-MX")+" según tu tarjeta</b>"+(n>1?"Hay "+n+" bancos con descuento. Mira cuál te toca y cómo usarlo.":"Mira con qué banco y cómo usarlo.")+"</span><svg width=\\"18\\" height=\\"18\\" viewBox=\\"0 0 24 24\\" fill=\\"none\\" stroke=\\"currentColor\\" stroke-width=\\"2.2\\" stroke-linecap=\\"round\\"><path d=\\"M12 5v14M6 13l6 6 6-6\\"/></svg>";(p.closest(".priced_block")||p).insertAdjacentElement("afterend",l)})()</script>';
}, 40);
add_action('wp_ajax_uobk', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $c = uobk_catalogo(); $v = array(); foreach ($c as $k => $x) { $v[$k] = array('visto' => wp_date('Y-m-d H:i', $x['u']), 'vigente' => uobk_hasta($k, $c) ? 1 : 0); } wp_send_json(array('ok' => true, 'codigos' => $v, 'post' => !empty($_GET['post']) ? uobk_filas((int) $_GET['post']) : null)); });
}
