/* UO-LOQUEBUSCAN v1.0 · Herramienta 1 de 2: apunta lo que la gente busca y no tenemos, y lo busca en las tiendas. 2 ene 2027.
   Sergio: «crea dos herramientas. Una que haga toda esta tarea que busque todo… de lo que no tenemos. Y dos… la verificación de esas ofertas», «no quiero que yo tenga que estarlo aprobando cada vez».
   - Apunta solo las palabras del producto y cuántas veces (conector de IA, buscador y Balam). Nunca quién lo buscó.
   - Cada 15 min toma la búsqueda más pedida y la busca en Amazon (misma API del publicador), en lo que vigila el monitor y en AliExpress (lo deja vigilado: se publica solo cuando su historial prueba la baja, como siempre, 607).
   - NO publica nada: todo candidato va al verificador (uo-verificador.php, uovf_recibe).
   Apagar: uobq_off=1. Pantalla: Herramientas > Lo que buscan. Respeta uo_pausa_trabajos y uo_carga_max. */
if (!defined('ABSPATH')) { return; }
function uobq_t() { global $wpdb; return $wpdb->prefix . 'uo_faltan'; }
function uobq_op($k, $d = null) { global $wpdb; $v = $wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name=%s", $k)); return $v === null ? $d : maybe_unserialize($v); }
function uobq_pon($k, $v) { if (uobq_op($k) === null) { delete_option($k); add_option($k, $v, '', 'no'); wp_cache_delete('notoptions', 'options'); } else { update_option($k, $v, false); } wp_cache_delete($k, 'options'); }
add_action('init', function () {
    if (uobq_op('uobq_tabla') === '1') { return; } global $wpdb; $t = uobq_t();
    $wpdb->query("CREATE TABLE IF NOT EXISTS $t (id bigint unsigned NOT NULL AUTO_INCREMENT, q varchar(80) NOT NULL, n int NOT NULL DEFAULT 0, ia int NOT NULL DEFAULT 0, buscador int NOT NULL DEFAULT 0, balam int NOT NULL DEFAULT 0, creado datetime NOT NULL, ultima datetime NOT NULL, intento datetime NULL, intentos int NOT NULL DEFAULT 0, estado varchar(20) NOT NULL DEFAULT 'nuevo', post_id bigint unsigned NOT NULL DEFAULT 0, nota varchar(250) NOT NULL DEFAULT '', PRIMARY KEY (id), UNIQUE KEY q (q), KEY estado (estado, ultima)) " . $wpdb->get_charset_collate());
    if ($wpdb->get_var("SHOW TABLES LIKE '$t'") === $t) { uobq_pon('uobq_tabla', '1'); }
}, 3);
/* temas que no se buscan ni se publican nunca; la usa también el verificador */
function uobq_vetado($t) { return (bool) preg_match('/\b(sex\w*|sexy|vibrador\w*|consolador\w*|dildo\w*|porn\w*|erotic\w*|lencer\w*|condon\w*|lubricante intimo|viagra|sildenafil\w*|pastillas?|medicament\w*|antibiotic\w*|esteroid\w*|anabolic\w*|ozempic|drogas?|marihuana|cannabis|cbd|vapes?|vapead\w*|cigar\w*|tabaco|nicotina|armas?|pistolas? (?:real|glock|9 ?mm|de fuego|traumatic\w*)|municion\w*|navajas?|gas pimienta|taser|replicas?|clon(?:es)?|piratas?|iptv|crack|hack\w*|cuentas? (?:netflix|disney|premium)|licencia windows|espiar|espia|adelgaza\w*|laxante\w*)\b/u', remove_accents(mb_strtolower((string) $t))); }
/* «busco audífonos bluetooth de menos de 500» -> «audifonos bluetooth»; '' si no es un producto */
function uobq_limpia($t) {
    $t = mb_substr(trim(wp_strip_all_tags((string) $t)), 0, 120); if ($t === '' || strpos($t, '@') !== false || preg_match('~https?:|www\.|\d{5,}~i', $t)) { return ''; }
    if (function_exists('uobal_lee')) { $o = uobal_lee($t); $k = (array) $o['q']; if (!$k || (count($k) !== 1 && !preg_match('/\b' . preg_quote((string) strtok($k[0], ' '), '/') . '/', remove_accents(mb_strtolower($t))))) { return ''; } $t = (string) $k[0]; }
    $t = trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9ñ ]+/u', ' ', str_replace('__N', 'ñ', remove_accents(str_replace('ñ', '__N', mb_strtolower($t)))))));
    $w = explode(' ', $t); if (mb_strlen($t) < 3 || mb_strlen($t) > 50 || count($w) > 5 || !preg_match('/[a-zñ]{3,}/u', $t) || preg_match('/([a-zñ])\1{3,}|[bcdfghjklmnpqrstvwxz]{6,}/u', $t) || uobq_vetado($t)) { return ''; }
    if (in_array($t, array('cupon', 'cupones', 'envio', 'envio gratis', 'gratis', 'descuento', 'descuentos', 'cashback', 'tienda', 'tiendas', 'juegos gratis', 'sorteo', 'rifa', 'prueba', 'test', 'hola', 'ayuda'), true)) { return ''; }
    return $t;
}
/* la llaman el conector (ia), el buscador y Balam: $n = cuántas ofertas publicadas salieron */
function uobq_anota($txt, $f, $n) {
    if ((int) $n > 0 || get_option('uobq_off') || uobq_op('uobq_tabla') !== '1') { return false; } $q = uobq_limpia($txt); if ($q === '') { return false; }
    if ($f !== 'ia') { if (preg_match('/bot|crawl|spider|curl|wget|python|headless/i', (string) ($_SERVER['HTTP_USER_AGENT'] ?? 'bot'))) { return false; } $k = 'uobq_i' . substr(md5(wp_salt() . wp_date('Ymd') . ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '')), 0, 16); $v = (array) get_transient($k); $v = array_filter($v); if (isset($v[md5($q)]) || count($v) >= 15) { return false; } $v[md5($q)] = 1; set_transient($k, $v, DAY_IN_SECONDS); }
    $k = 'uobq_d' . wp_date('Ymd'); $d = (int) get_transient($k); if ($d >= 500) { return false; } set_transient($k, $d + 1, DAY_IN_SECONDS);
    return uobq_suma($q, $f, 1);
}
function uobq_suma($q, $f, $n) { global $wpdb; $f = in_array($f, array('ia', 'buscador', 'balam'), true) ? $f : 'buscador'; $h = current_time('mysql'); return false !== $wpdb->query($wpdb->prepare('INSERT INTO ' . uobq_t() . " (q,n,$f,creado,ultima) VALUES (%s,%d,%d,%s,%s) ON DUPLICATE KEY UPDATE n=n+VALUES(n), $f=$f+VALUES($f), ultima=VALUES(ultima)", $q, $n, $n, $h, $h)); }
function uobq_log($t) { $l = uobq_op('uobq_log', array()); $l = is_array($l) ? $l : array(); array_unshift($l, array(current_time('mysql'), mb_substr($t, 0, 220))); uobq_pon('uobq_log', array_slice($l, 0, 80)); }
function uobq_marca($id, $e, $nota, $post = null) { global $wpdb; $d = array('estado' => $e, 'nota' => mb_substr($nota, 0, 240)); if ($post !== null) { $d['post_id'] = (int) $post; } $wpdb->update(uobq_t(), $d, array('id' => (int) $id)); }
/* Balam ya llevaba su lista (uobal_sin): se suma lo nuevo */
function uobq_de_balam() { $l = get_option('uobal_sin', array()); $v = uobq_op('uobq_balam', array()); $v = is_array($v) ? $v : array(); $z = array(); foreach (is_array($l) ? $l : array() as $b => $x) { $b = (string) $b; $n = (int) ($x[0] ?? 0); $d = $n - (int) ($v[$b] ?? 0); $z[$b] = $n; if ($d > 0 && ($q = uobq_limpia($b)) !== '') { uobq_suma($q, 'balam', $d); } } if ($z !== $v) { uobq_pon('uobq_balam', $z); } }
/* ¿el título es de verdad lo que se buscó? todas las palabras, y que no sea un accesorio de lo buscado */
function uobq_casa($tit, $q) {
    $t = ' ' . remove_accents(mb_strtolower($tit)) . ' '; $b = remove_accents(mb_strtolower($q));
    foreach (uobq_raices($q) as $x) { if (!preg_match('/\b' . preg_quote($x, '/') . '/u', $t)) { return false; } }
    $acc = '/\b(funda|carcasa|mica|protector|repuesto|refaccion|correa|soporte|cable|adaptador|cargador|bateria para|compatible con|control remoto para|estuche|almohadillas? para|filtro para|bolsa para|cubierta|calcomania|sticker|disfraz)\w*/u';
    if (!preg_match($acc, $b) && preg_match($acc, mb_substr($t, 0, 45))) { return false; }
    if (!preg_match('/escala|miniatura|maqueta/', $b) && preg_match('/\ba escala\b|\bescala 1:|\bminiatura|para munecas|casa de munecas/', $t)) { return false; }
    /* lo buscado tiene que ser el producto, no «cinta DE máquina» ni «funda PARA iphone»: antes de la palabra solo puede ir la marca */
    $r = uobq_raices($q); if (!$r) { return false; } if (!preg_match('/^(.*?)\b' . preg_quote($r[0], '/') . '/u', $t, $m)) { return false; }
    $a = preg_replace('/\b(juego|kit|set|par|paquete|pack|combo|\d+) de\b/', ' ', $m[1]); return mb_strlen($a) < 75 && !preg_match('/\b(de|del|para|tipo|estilo|modelo|con|compatible|forma|diseno|cinta|repuesto|refaccion|accesorios?|libro|figura|juguete)\b/u', $a);
}
function uobq_raices($q) { return array_values(array_filter(array_map(function ($x) { $x = remove_accents($x); return mb_strlen($x) > 4 ? preg_replace('/(es|s)$/', '', $x) : $x; }, array_diff(explode(' ', mb_strtolower($q)), array('de', 'para', 'con', 'en', 'el', 'la', 'y', 'a'))), 'strlen')); }
/* Amazon: mismo catálogo y misma llave que usa el publicador (489); una petición por búsqueda */
function uobq_amazon($q) {
    if (!function_exists('ru_amazon_get_token') || !defined('RU_AMZ_PARTNER_TAG') || !defined('RU_AMZ_MARKETPLACE')) { return 'Amazon: falta la conexión'; } if (get_transient('uoauto_espera')) { return 'Amazon: en pausa por límite'; } $tk = ru_amazon_get_token(); if (!$tk) { return 'Amazon: sin permiso ahora'; }
    $ver = defined('RU_AMZ_VERSION') ? RU_AMZ_VERSION : ''; $r = wp_remote_post('https://creatorsapi.amazon/catalog/v1/searchItems', array('timeout' => 9, 'headers' => array('Authorization' => 'Bearer ' . $tk . (strpos($ver, '3.') !== false ? '' : ', Version ' . $ver), 'Content-Type' => 'application/json', 'x-marketplace' => RU_AMZ_MARKETPLACE),
        'body' => wp_json_encode(array('keywords' => $q, 'itemCount' => 10, 'minSavingPercent' => 20, 'resources' => array('images.primary.large', 'itemInfo.title', 'offersV2.listings.price'), 'partnerTag' => RU_AMZ_PARTNER_TAG, 'partnerType' => 'Associates', 'marketplace' => RU_AMZ_MARKETPLACE))));
    $c = is_wp_error($r) ? 0 : (int) wp_remote_retrieve_response_code($r); if ($c === 429) { set_transient('uoauto_espera', 1, 15 * MINUTE_IN_SECONDS); } $j = $c === 200 ? json_decode((string) wp_remote_retrieve_body($r), true) : null; if ($c === 404) { return array(); } if (!is_array($j)) { return 'Amazon: no contestó (' . $c . ')'; }
    $o = array(); foreach ((array) ($j['searchResult']['items'] ?? array()) as $i) { $a = strtoupper((string) ($i['asin'] ?? '')); $t = wp_strip_all_tags((string) ($i['itemInfo']['title']['displayValue'] ?? '')); $p = (array) ($i['offersV2']['listings'][0]['price'] ?? array()); $m = (float) ($p['money']['amount'] ?? 0); if (!preg_match('/^[A-Z0-9]{10}$/', $a) || $t === '' || $m <= 0 || !uobq_casa($t, $q)) { continue; }
        $o[] = array('de' => 'amazon', 'pid' => $a, 't' => $t, 'p' => $m, 'a' => (float) ($p['savingBasis']['money']['amount'] ?? 0), 'img' => esc_url_raw((string) ($i['images']['primary']['large']['url'] ?? '')), 'url' => 'https://www.amazon.com.mx/dp/' . $a); } return $o;
}
/* lo que ya vigila el monitor en otras tiendas, con precio de las últimas 12 horas */
function uobq_monitor($q) {
    global $wpdb; $w = uobq_raices($q); if (!$w) { return array(); } $s = "SELECT asin,title,store,store_product_id,last_price,thumbnail_url,source_url FROM {$wpdb->prefix}uopm_tracked_asins WHERE active=1 AND last_in_stock=1 AND last_price>=100 AND post_id IS NOT NULL AND last_checked_at>%s AND store IN ('Walmart','Bodega Aurrera','Coppel','Elektra','Home Depot','Sam\\'s Club','Nike','Telcel','Lenovo')"; $v = array(wp_date('Y-m-d H:i:s', time() - 12 * HOUR_IN_SECONDS)); $s = str_replace(' AND post_id IS NOT NULL', '', $s);
    foreach ($w as $x) { $s .= ' AND title LIKE %s'; $v[] = '%' . $wpdb->esc_like($x) . '%'; } $o = array();
    foreach ((array) $wpdb->get_results($wpdb->prepare($s . ' ORDER BY last_checked_at DESC LIMIT 40', $v)) as $r) { if (uobq_casa($r->title, $q) && $r->source_url && $r->thumbnail_url) { $o[] = array('de' => 'tienda', 'pid' => (string) $r->store_product_id, 'clave' => $r->asin, 'tienda' => $r->store, 't' => $r->title, 'p' => (float) $r->last_price, 'a' => 0, 'img' => $r->thumbnail_url, 'url' => $r->source_url); } } return $o;
}
function uobq_hay($q) { /* cuántas ofertas vigentes son de verdad eso */ $w = array_slice(uobq_raices($q), 0, 5); if (!$w || !function_exists('uompub_halla')) { return 0; } $n = 0; foreach (uompub_halla($w, array('tienda' => '', 'max' => 0, 'min' => 0, 'n' => 12, 'orden' => 'recientes')) as $x) { if (uobq_casa((string) $x['titulo'], $q)) { $n++; } } return $n; }
function uobq_busca($f) { /* una búsqueda de la lista */
    global $wpdb; $wpdb->query($wpdb->prepare('UPDATE ' . uobq_t() . ' SET intento=%s, intentos=intentos+1 WHERE id=%d', current_time('mysql'), $f->id)); $q = $f->q;
    if (uobq_hay($q)) { uobq_marca($f->id, 'ya', 'Ya hay ofertas publicadas de esto'); return 'ya'; }
    $c = array(); $n = array(); $a = uobq_amazon($q); if (is_array($a)) { $c = $a; $n[] = count($a) . ' en Amazon'; } else { $n[] = $a; } $m = uobq_monitor($q); $c = array_merge($c, $m); $n[] = count($m) . ' en otras tiendas';
    $v = function_exists('uoali2_descubrir') && !get_option('uoali2_off') ? uoali2_descubrir($q, 6) : 0; $v = is_int($v) ? $v : 0; $n[] = $v . ' de AliExpress en vigilancia'; $n = implode(', ', $n);
    $k = $c && function_exists('uovf_recibe') ? uovf_recibe($f->id, $q, $c) : 0; if ($k) { uobq_marca($f->id, 'verificando', $n); } else { uobq_marca($f->id, $v || $f->estado === 'vigilando' ? 'vigilando' : 'nada', $n); } uobq_log('«' . $q . '»: ' . $n . ($k ? ' → ' . $k . ' al verificador' : '')); return $k ? 'verificando' : 'nada';
}
function uobq_vuelta($forzar = false) {
    if (get_option('uobq_off') || get_option('uo_pausa_trabajos') || uobq_op('uobq_tabla') !== '1') { return 'apagada'; } if (!$forzar && time() - (int) uobq_op('uobq_ult', 0) < 14 * MINUTE_IN_SECONDS) { return 'aún no toca'; }
    $l = function_exists('sys_getloadavg') ? sys_getloadavg() : array(0); if (!$forzar && $l[0] > (float) get_option('uo_carga_max', 8)) { return 'servidor ocupado'; } if (get_transient('uobq_lock')) { return 'ya hay una en marcha'; } set_transient('uobq_lock', 1, 120); uobq_pon('uobq_ult', time()); uobq_de_balam();
    global $wpdb; $z = function ($h) { return wp_date('Y-m-d H:i:s', time() - $h * HOUR_IN_SECONDS); }; $r = 'nada pendiente';
    for ($i = 0; $i < 4; $i++) { $f = $wpdb->get_row($wpdb->prepare('SELECT * FROM ' . uobq_t() . " WHERE ultima>%s AND ((estado='nuevo') OR (estado IN ('nada','vigilando') AND intento<%s) OR (estado IN ('ya','publicada') AND intento<%s AND ultima>intento)) ORDER BY (estado='nuevo') DESC, n DESC, ultima DESC LIMIT 1", $z(720), $z(48), $z(24))); if (!$f) { break; } $r = uobq_busca($f); if ($r !== 'ya') { break; } }
    $wpdb->query($wpdb->prepare('DELETE FROM ' . uobq_t() . ' WHERE ultima<%s', $z(24 * 180))); delete_transient('uobq_lock'); return $r;
}
add_action('uoauto_ev', function () { uobq_vuelta(); }, 4);
/* ---------- pantalla de Sergio ---------- */
add_action('admin_menu', function () { add_management_page('Lo que buscan', 'Lo que buscan', 'manage_options', 'uo-loquebuscan', 'uobq_pantalla'); });
function uobq_pantalla() {
    if (!current_user_can('manage_options')) { return; } global $wpdb; $t = uobq_t(); $av = '';
    if (isset($_POST['uobq_a']) && check_admin_referer('uobq')) { $a = sanitize_key($_POST['uobq_a']); if ($a === 'ya') { $r = uobq_vuelta(true); if (function_exists('uovf_vuelta')) { uovf_vuelta(true); } $av = 'Vuelta hecha: ' . $r . '.'; } elseif ($a === 'apaga') { uobq_pon('uobq_off', uobq_op('uobq_off') ? '' : '1'); } elseif ($a === 'quita') { uobq_marca((int) ($_POST['id'] ?? 0), 'descartada', 'Quitada por ti'); $av = 'Ya no se buscará.'; } }
    $E = array('nuevo' => array('Por buscar', '#1D4ED8'), 'verificando' => array('Verificando', '#B45309'), 'publicada' => array('Publicada', '#15803D'), 'ya' => array('Ya la tenemos', '#15803D'), 'vigilando' => array('Vigilando precio', '#0E7490'), 'nada' => array('Sin oferta real', '#6B7280'), 'descartada' => array('Quitada', '#6B7280')); $off = (bool) uobq_op('uobq_off'); $f = $wpdb->get_results("SELECT * FROM $t ORDER BY ultima DESC LIMIT 100"); $c = array(); foreach ((array) $wpdb->get_results("SELECT estado,COUNT(*) n FROM $t GROUP BY estado") as $x) { $c[$x->estado] = (int) $x->n; }
    echo '<div class="wrap"><style>.uobq{max-width:1040px;color:#14213D}.uobq h1{font-weight:700}.uobq section{background:#fff;border:1px solid #E4E6EB;border-radius:16px;padding:18px 20px;margin:16px 0;overflow-x:auto}.uobq section h2{margin:0 0 4px;font-size:18px}.uobq section p{margin:0 0 12px;color:#4B5563}.uobq table{width:100%;border-collapse:collapse;font-size:14px}.uobq td,.uobq th{text-align:left;padding:10px 8px;border-top:1px solid #EEF0F4;vertical-align:top}.uobq th{border:0;color:#6B7280;font-weight:600}.uobq b.e{white-space:nowrap}.uobq small{color:#6B7280;display:block}.uobq form{display:inline}</style><div class="uobq"><h1>Lo que buscan y no tenemos</h1>' . ($av ? '<div class="notice notice-success"><p>' . esc_html($av) . '</p></div>' : '');
    echo '<p>Aquí cae cada producto que alguien pidió y no estaba publicado. La primera herramienta lo busca en las tiendas; la segunda revisa que sea oferta de verdad y la publica sola.</p><form method="post">' . wp_nonce_field('uobq', '_wpnonce', true, false) . '<button class="button button-primary" name="uobq_a" value="ya">Buscar ahora</button> <button class="button" name="uobq_a" value="apaga">' . ($off ? 'Encender la búsqueda' : 'Apagar la búsqueda') . '</button></form>';
    echo '<section><h2>Búsquedas</h2><p>' . ($off ? 'La búsqueda está apagada. ' : '') . (int) ($c['nuevo'] ?? 0) . ' por buscar, ' . (int) ($c['publicada'] ?? 0) . ' publicadas, ' . (int) ($c['vigilando'] ?? 0) . ' vigilando precio, ' . (int) ($c['nada'] ?? 0) . ' sin oferta real por ahora.</p>';
    if (!$f) { echo '<p>Todavía no hay ninguna. Aparecerán cuando alguien busque algo que no tenemos.</p>'; } else { echo '<table><tr><th>Producto</th><th>Veces</th><th>Cómo va</th><th>Última vez</th><th></th></tr>'; foreach ($f as $x) { $e = $E[$x->estado] ?? array($x->estado, '#6B7280'); $d = array(); foreach (array('ia' => 'IA', 'buscador' => 'buscador', 'balam' => 'Balam') as $k => $n) { if ($x->$k) { $d[] = $n . ' ' . (int) $x->$k; } } echo '<tr><td><b>' . esc_html($x->q) . '</b></td><td>' . (int) $x->n . '<small>' . esc_html(implode(', ', $d)) . '</small></td><td><b class="e" style="color:' . $e[1] . '">' . esc_html($e[0]) . '</b>' . ($x->post_id ? ' <a href="' . esc_url(get_permalink((int) $x->post_id)) . '">ver oferta</a>' : '') . '<small>' . esc_html($x->nota) . '</small></td><td>' . esc_html(date_i18n('j M, H:i', strtotime($x->ultima))) . '</td><td>' . ($x->estado === 'descartada' ? '' : '<form method="post">' . wp_nonce_field('uobq', '_wpnonce', true, false) . '<input type="hidden" name="id" value="' . (int) $x->id . '"><button class="button-link" name="uobq_a" value="quita">Quitar</button></form>') . '</td></tr>'; } echo '</table>'; } echo '</section>';
    if (function_exists('uovf_panel')) { uovf_panel(); } echo '</div></div>';
}
