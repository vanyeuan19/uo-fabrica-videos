/**
 * UO-BUSCA-LISTO v1.0 · Un solo cerebro para los dos buscadores: el de Balam y el del sitio (2 ene 2027)
 * Sergio: «yo quiero que también el buscador principal de la página… funcione así como el de Balam… o mucho mejor. Incluso si puedes
 * mejorar ambos buscadores… aprovechando toda la información y toda la tecnología que ya tenemos».
 * - Entiende: faltas de ortografía (vocabulario propio, salido de nuestros títulos), sinónimos de México, plurales, precios escritos
 *   («menos de mil», «de 500 a 1000»), tiendas, «más barato» y «con más descuento». Se cuelga de uobal_lee (883), que sigue siendo el lector.
 * - Busca con uobub_local (publicado + monitor) y ordena por parecido: primero el producto, al final los accesorios.
 * - Página de resultados (/?s=): arriba lo encontrado con la misma respuesta de Balam (y las tiendas si falta); abajo, todo lo de siempre.
 * No guarda quién busca. No usa IA nueva: la de Balam, gratuita y con tope. Amazon: lo mismo que ya hacía Balam.
 * Apagar: uobub_off=1 (los dos buscadores como antes); uobub_pag_off=1 (solo la página y el desplegable).
 */
if (!function_exists('uobub_local')) {
function uobub_on() { return !get_option('uobub_off'); }
function uobub_n($t) { return trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9]+/', ' ', strtolower(remove_accents((string) $t))))); }
function uobub_fon($w) { return preg_replace('/(.)\1+/', '$1', strtr(preg_replace(array('/h/', '/qu?(?=[ei])/', '/c(?=[ei])/', '/g(?=[ei])/', '/ll/', '/ph/'), array('', 'k', 's', 'j', 'y', 'f'), $w), array('v' => 'b', 'z' => 's', 'c' => 'k', 'q' => 'k', 'w' => 'u'))); }
function uobub_raiz($w) { return strlen($w) > 6 ? preg_replace('/(es|s)$/', '', $w) : (strlen($w) > 4 ? preg_replace('/s$/', '', $w) : $w); }
/* cada renglón es lo mismo dicho de varias formas */
function uobub_sin() { static $s = null; if ($s === null) { $s = array_map(function ($l) { return explode('|', $l); }, array(
    'laptop|lap top|laptops|lap|notebook|computadora portatil|macbook|chromebook', 'pantalla|tele|teles|tv|television|televisor|televisiones|smart tv', 'celular|celulares|cel|celu|telefono|telefonos|smartphone|movil', 'refrigerador|refri|refris|refrigeradora|nevera|frigobar',
    'audifonos|audifono|auriculares|auricular|headset|headphones|earbuds|airpods|diadema', 'bocina|bocinas|altavoz|parlante|speaker', 'tenis|tennis|zapatillas|sneakers|zapatos deportivos', 'playera|playeras|camiseta|camisetas|remera', 'chamarra|chamarras|chaqueta|jacket|rompevientos',
    'freidora de aire|airfryer|air fryer|freidora', 'computadora|compu|computadora de escritorio|pc|desktop|all in one', 'aire acondicionado|minisplit|mini split|clima', 'microondas|horno de microondas', 'carriola|carreola|cochecito', 'ps5|playstation 5|play station 5|play 5', 'ps4|playstation 4|play 4',
    'smartwatch|reloj inteligente|smart watch|smartband', 'perfume|perfumes|fragancia|eau de parfum|eau de toilette|locion|colonia', 'bolsa|bolsas|bolso|bolso de mano', 'mochila|mochilas|backpack', 'lentes|gafas|anteojos', 'termo|termos|vaso termico|botella termica', 'cobija|cobijas|manta|frazada|cobertor|edredon',
    'power bank|powerbank|bateria portatil|pila portatil|banco de energia', 'memoria usb|usb stick|pendrive', 'calefactor|calenton|calentador de ambiente|calefaccion', 'patines|patin|patin electrico|scooter electrico|scooter', 'pañales|panales|panal', 'bicicleta|bici|bicis', 'zapatos|zapato|calzado', 'pantalon|pantalones|jeans|mezclilla',
    'cafetera|cafeteras|maquina de cafe|nespresso|dolce gusto', 'sarten|sartenes|bateria de cocina|ollas', 'maleta|maletas|equipaje|veliz', 'labial|lipstick|tinta de labios', 'rasuradora|afeitadora|rastrillo', 'secadora de cabello|secadora de pelo|secador de cabello|secador', 'rojo|roja', 'negro|negra', 'blanco|blanca', 'amarillo|amarilla', 'morado|morada', 'dorado|dorada', 'plateado|plateada', 'tablet|tableta|tabletas|ipad', 'juguete|juguetes|jugete|jugetes')); foreach ($s as &$g) { $g = array_values(array_unique(array_map('uobub_n', $g))); } unset($g); } return $s; }
/* palabras de la búsqueda como grupos: [[audifono, auricular…], [sony]] */
function uobub_grupos($q) {
    $t = ' ' . uobub_n($q) . ' '; $t = preg_replace('/ (\d+) (gb|tb|kg|ml|w|hz|l|mah) /', ' $1$2 ', $t); $t = preg_replace('/ (\d+(?:\.\d+)?) (?:pulgadas|pulgada|pulg|plg|in) /', ' $1 ', $t); $G = array();
    foreach (uobub_sin() as $g) { $f = $g; usort($f, function ($a, $b) { return strlen($b) - strlen($a); }); foreach ($f as $a) { $i = strpos($t, ' ' . $a . ' '); if ($i !== false) { $G[$i] = $g; $t = substr_replace($t, str_repeat('#', strlen($a)), $i + 1, strlen($a)); break; } } }
    $i = 0; foreach (preg_split('/ /', $t) as $x) { if ($x !== '' && $x[0] !== '#' && (strlen($x) > 1 || ctype_digit($x))) { $G[$i] = array($x); } $i += strlen($x) + 1; } ksort($G); return array_slice(array_values($G), 0, 6);
}
function uobub_re($g) { static $c = array(); $k = implode('|', $g); if (!isset($c[$k])) { $r = array(); foreach ($g as $a) { $z = implode(' ', array_map('uobub_raiz', explode(' ', $a))); if (preg_match('/^(\d+)([a-z]+)$/', $z, $m)) { $r[] = $m[1] . ' ?' . $m[2] . '\b'; } else { $r[] = str_replace(' ', ' (?:de )?', preg_replace('/(?<= )de /', '', $z)) . (ctype_digit($z) ? '\b' : (strlen($z) <= 4 ? '(?:s|es)?\b' : '')); } } $c[$k] = '/\b(?:' . implode('|', array_unique($r)) . ')/'; } return $c[$k]; }
function uobub_sql($g, $col) { global $wpdb; $o = array(); foreach ($g as $a) { $w = array(); foreach (explode(' ', $a) as $x) { if ($x === 'de') { continue; } $x = $wpdb->esc_like(preg_replace('/^(\d+)[a-z]+$/', '$1', uobub_raiz($x))); $w[] = strlen($x) <= 3 ? $wpdb->prepare("($col LIKE %s OR $col LIKE %s)", $x . '%', '% ' . $x . '%') : $wpdb->prepare("$col LIKE %s", '%' . $x . '%'); } if ($w) { $o[] = '(' . implode(' AND ', $w) . ')'; } } return '(' . implode(' OR ', array_unique($o)) . ')'; }
/* qué tanto es lo que se busca: 0 = no es */
function uobub_punto($t, $G) {
    static $acc = '/^(?:\w+ ){0,2}?(fundas?|micas?|protector(?:es)?|cables?|cargador(?:es)?|soportes?|organizador(?:es)?|repuestos?|refaccion(?:es)?|filtros?|control(?:es)?|manijas?|adaptador(?:es)?|estuches?|correas?|bases?|tapetes?|forros?|cubiertas?|cojines|almohadillas?|limpiador(?:es)?|bolsas?|stand|extensible|pilas?|bateria|montaje|kit de limpieza|calcomanias?|skin|case|maletin|mochila|cinta|rack|mueble|antena|lampara|tiras? led)\b/';
    $n = uobub_n($t); $p = 100; $pr = null; foreach ($G as $i => $g) { if (!preg_match(uobub_re($g), $n, $m, PREG_OFFSET_CAPTURE)) { return 0; } if ($i === 0) { $pr = $m[0][1]; } }
    $an = substr($n, 0, (int) $pr); $p -= 6 * min(9, substr_count($an, ' ')); $q = implode(' ', array_map(function ($g) { return implode(' ', $g); }, $G));
    if (preg_match('/\b(para|compatible)\b[a-z0-9 ]*$/', $an)) { $p -= 45; } if (preg_match($acc, $n, $m) && !preg_match('/\b' . preg_quote(uobub_raiz($m[1]), '/') . '/', $q)) { $p -= 45; } return max(1, $p);
}
function uobub_tienda($s, $t) { $a = uobub_n($s); $b = uobub_n($t); return $b === '' || $a !== '' && (strpos($a, $b) === 0 || strpos($b, $a) === 0); }
function uobub_uno($q, $o, $tope, $G) {
    global $wpdb; $r = array(); $ya = array(); $sql = array(); foreach ($G as $g) { $sql[] = uobub_sql($g, 'post_title'); }
    $mete = function ($x, $pub, $dias) use (&$r, &$ya, $G, $o, $q) { if (!$x) { return; } $pt = uobub_punto((string) ($x['t'] ?? ''), $G); if (!$pt) { return; } $y = uobal_item($x); if (!$y || $o['max'] && $y['p'] > $o['max'] || $o['min'] && $y['p'] < $o['min'] || !uobub_tienda($y['s'], $o['tienda'])) { return; } $n = uobub_n($y['t']); if (preg_match('/\b(perros?|gatos?|mascotas?)\b/', $n) && !preg_match('/perr|gat|mascot/', uobub_n($q . ' ' . $o['para']))) { return; }
        $k = substr($n, 0, 26); if (isset($ya[$k])) { return; } $ya[$k] = 1; $y['s'] = html_entity_decode($y['s'], ENT_QUOTES, 'UTF-8'); if ($pt < 50) { $y['w'] = 1; } $y['z'] = $pt + ($pub ? 14 - min(45, $dias) / 4 : 0) + min(60, $y['d']) / 5; $r[] = $y; };
    $lee = function ($d, $a) use ($wpdb, $sql, $mete) { foreach ((array) $wpdb->get_results("SELECT ID, DATEDIFF(NOW(), post_date) d FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_date BETWEEN DATE_SUB(NOW(), INTERVAL $d DAY) AND DATE_SUB(NOW(), INTERVAL $a DAY) AND " . implode(' AND ', $sql) . ' ORDER BY post_date DESC LIMIT 40') as $x) { if ((string) get_post_meta($x->ID, 're_post_expired', true) !== '1') { $mete(uomon2_post_card((int) $x->ID), 1, (int) $x->d); } } };
    if (function_exists('uomon2_post_card')) { $lee(45, -1); }
    if (function_exists('uomon3_busca')) { foreach (uomon3_busca(array_map(function ($g) { return array('sql' => uobub_sql($g, 'title')); }, $G), 120) as $x) { $mete($x, 0, 0); } }
    usort($r, function ($a, $b) { return $b['z'] <=> $a['z']; }); $f = array_values(array_filter($r, function ($y) { return empty($y['w']); })); $w = array_values(array_filter($r, function ($y) { return !empty($y['w']); }));
    if (($o['orden'] ?? '') === 'precio') { usort($f, function ($a, $b) { return $a['p'] <=> $b['p']; }); } elseif (($o['orden'] ?? '') === 'desc') { usort($f, function ($a, $b) { return $b['d'] <=> $a['d']; }); }
    return array_slice(array_merge($f, count($f) >= 4 ? array() : $w), 0, $tope);
}
/* reemplaza a la búsqueda local de Balam; w=1 marca lo que solo se parece */
function uobub_local($o) {
    $o += array('tienda' => '', 'para' => '', 'min' => 0, 'max' => 0); $Q = array_slice($o['q'], 0, 4); $n = count($Q); $L = array();
    foreach ($Q as $q) { $G = uobub_grupos($q); if (!$G) { continue; } $x = uobub_uno($q, $o, $n > 1 ? 4 : 14, $G);
        if (!$x && $n === 1 && $o['tienda'] !== '') { $x = uobub_uno($q, array('tienda' => '') + $o, 12, $G); foreach ($x as &$y) { $y['w'] = 1; } unset($y); }
        if (!$x && $n === 1 && count($G) > 1) { $c = array(array_slice($G, 0, -1)); if (count($G) > 2) { $c[] = array_slice($G, 0, 1); } else { $c[] = array_slice($G, 1); } foreach ($c as $g) { if (!preg_grep('/^\D/', array_column($g, 0))) { continue; } $x = array_values(array_filter(uobub_uno($q, $o, 8, $g), function ($y) { return empty($y['w']); })); if ($x) { foreach ($x as &$y) { $y['w'] = 1; } unset($y); break; } } }
        $L[] = $x; }
    $r = array(); $ya = array(); for ($i = 0; $i < 14; $i++) { foreach ($L as $x) { if (isset($x[$i]) && !isset($ya[$x[$i]['u']])) { $ya[$x[$i]['u']] = 1; unset($x[$i]['z']); $r[] = $x[$i]; } } }
    return uobal_claves(array_slice($r, 0, 14));
}
/* ---------- entender lo que escriben ---------- */
function uobub_voc() { static $v = null; if ($v === null) { $x = get_option('uobub_voc'); $v = is_array($x) && !empty($x['w']) ? $x['w'] : array(); } return $v; }
function uobub_acento() { $x = get_option('uobub_voc'); return is_array($x) ? (array) ($x['a'] ?? array()) : array(); }
function uobub_voc_hace() { /* palabras de nuestros títulos, una vez al día */
    global $wpdb; $c = array(); $A = array(); $T = array_merge((array) $wpdb->get_col("SELECT post_title FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' ORDER BY ID DESC LIMIT 7000"), (array) $wpdb->get_col("SELECT title FROM {$wpdb->prefix}uopm_tracked_asins WHERE active=1 AND title<>'' ORDER BY id DESC LIMIT 20000"));
    foreach ($T as $t) { if (preg_match_all('/\p{L}{4,18}/u', mb_strtolower((string) $t), $m)) { foreach ($m[0] as $z) { if (preg_match('/[áéíóúñü]/u', $z)) { $A[$z] = ($A[$z] ?? 0) + 1; } } } foreach (array_unique(explode(' ', uobub_n(html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8')))) as $w) { if (strlen($w) >= 4 && strlen($w) <= 18 && !preg_match('/\d/', $w)) { $c[$w] = ($c[$w] ?? 0) + 1; } } }
    $c = array_filter($c, function ($n) { return $n >= 4; }); arsort($c); $c = array_slice($c, 0, 9000, true); foreach (uobub_sin() as $g) { foreach ($g as $a) { foreach (explode(' ', $a) as $w) { if (strlen($w) >= 4) { $c[$w] = max(60, $c[$w] ?? 0); } } } } foreach (array('jugete', 'jugetes') as $m) { unset($c[$m]); }
    $Z = array(); arsort($A); foreach ($A as $z => $n) { $k = uobub_n($z); if (isset($c[$k]) && !isset($Z[$k]) && $n * 3 > $c[$k]) { $Z[$k] = $z; } }
    if (count($c) > 500) { update_option('uobub_voc', array('ts' => time(), 'w' => $c, 'a' => $Z), false); wp_cache_delete('notoptions', 'options'); } return count($c);
}
add_action('uobal_ev', function () { $x = get_option('uobub_voc'); if (uobub_on() && !get_option('uo_pausa_trabajos') && (!is_array($x) || time() - (int) ($x['ts'] ?? 0) > DAY_IN_SECONDS)) { uobub_voc_hace(); } }, 30);
function uobub_corrige($w) { /* solo palabras que no existen en nuestros títulos */
    $v = uobub_voc(); $n = uobub_n($w); if (!$v || strlen($n) < 4 || preg_match('/[\d ]/', $n) || isset($v[$n]) || isset($v[uobub_raiz($n)]) || isset($v[$n . 's'])) { return $w; } $f = uobub_fon($n); $l = strlen($n); $b = ''; $mb = 99.0;
    foreach ($v as $c => $k) { $c = (string) $c; if (abs(strlen($c) - $l) > 2) { continue; } $d = levenshtein($n, $c); if ($d > 3) { continue; } $fc = uobub_fon($c); if ($fc === $f) { $d = min($d, 0.5); } elseif ($d === 2 && strlen($c) === $l && count_chars($n, 3) === count_chars($c, 3)) { $d = 1; } if ($d > ($l >= 7 ? 2 : 1) || $d >= 1 && $k < 8) { continue; } $s = $d + ($c[0] === $n[0] ? 0 : 0.6) - min(0.4, log10($k + 1) / 8); if ($s < $mb) { $mb = $s; $b = $c; } }
    return $b !== '' ? (uobub_acento()[$b] ?? $b) : $w;
}
add_filter('uobal_texto', function ($t) {
    if (!uobub_on()) { return $t; } $t = (string) $t; static $F = null; if ($F === null) { $F = array(); foreach (array('necesito', 'quiero', 'busco', 'buscar', 'oferta', 'ofertas', 'regalo', 'regalos', 'barato', 'barata', 'baratos', 'baratas', 'hasta', 'menos', 'pesos') as $x) { $F[uobub_fon($x)] = $x; } }
    $t = preg_replace_callback('/\p{L}{4,}/u', function ($m) use ($F) { $n = uobub_n($m[0]); $k = uobub_fon($n); return isset($F[$k]) ? $F[$k] : $m[0]; }, $t);
    $u = array('cien' => 100, 'doscientos' => 200, 'trescientos' => 300, 'cuatrocientos' => 400, 'quinientos' => 500, 'seiscientos' => 600, 'setecientos' => 700, 'ochocientos' => 800, 'novecientos' => 900); $d = array('un' => 1, 'dos' => 2, 'tres' => 3, 'cuatro' => 4, 'cinco' => 5, 'seis' => 6, 'siete' => 7, 'ocho' => 8, 'nueve' => 9, 'diez' => 10, 'quince' => 15, 'veinte' => 20);
    $t = preg_replace_callback('/\b(' . implode('|', array_keys($d)) . ') mil\b/iu', function ($m) use ($d) { return (string) ($d[mb_strtolower($m[1])] * 1000); }, $t); $t = preg_replace('/\b(menos de|hasta|maximo|máximo|mas de|más de|desde|por) mil\b(?: pesos)?/iu', '$1 1000', $t); $t = preg_replace('/\b1000 quinientos\b/iu', '1500', $t);
    $t = preg_replace_callback('/\b(' . implode('|', array_keys($u)) . ')\b/iu', function ($m) use ($u) { return (string) $u[mb_strtolower($m[1])]; }, $t);
    $t = preg_replace('/\b(menos de|hasta|m[aá]ximo|m[aá]s de|desde) ?\$? ?(\d{1,3}) ?k\b/iu', '$1 $2 mil', $t); $t = preg_replace('/\bde \$?(\d{2,6}) a \$?(\d{2,6})\b(?! ?(?:gb|tb|ml|kg|w|a[nñ]os|meses|pulg))/iu', 'entre $1 y $2', $t); $t = preg_replace('/\bmenos (\d{2,6})\b/iu', 'menos de $1', $t);
    $t = preg_replace('/\b(\d+) (gb|tb)\b/iu', '$1$2', $t); if (preg_match('/regal|para (?:mi|un|una|el|la) /iu', $t)) { $t = preg_replace('/\b(?:de|como de|unos|tengo) (\d{2,5})(?=\s*$|,)(?! ?(?:gb|ml|pulg|a[nñ]os))/iu', 'de \$$1 pesos', $t); } return preg_replace('/\btengo (\d{2,6})\b/iu', 'hasta $1', $t);
});
add_filter('uobal_entiende', function ($o, $txt) {
    if (!uobub_on()) { return $o; } $n = ' ' . uobub_n($txt) . ' '; $o['ir'] = array();
    if (preg_match('/ (mas|lo) (barat[oa]s?|economic[oa]s?) | menor precio | barat[oa]s? /', $n)) { $o['orden'] = 'precio'; } if (preg_match('/ (mas|mayor|mejor|buen) descuento | mas rebajad[oa]s? /', $n)) { $o['orden'] = 'desc'; }
    if (preg_match('/ (cupon|cupones|codigo de descuento|promocodigo) /', $n)) { $o['ir'][] = array('Ver los cupones' . ($o['tienda'] !== '' ? ' de ' . $o['tienda'] : ' de hoy'), '/cupones/'); } if (preg_match('/ (gratis|freebies?) /', $n) && !preg_match('/envio gratis/', $n)) { $o['ir'][] = array('Ver cosas gratis en México', '/gratis/'); } if (preg_match('/ (folletos?|cuponeras?|catalogos?) /', $n)) { $o['ir'][] = array('Ver los folletos', '/folletos/'); } if (preg_match('/ cashback /', $n)) { $o['ir'][] = array('Ver el cashback', '/cashback/'); }
    if (count($o['q']) !== 1 || $o['q'] === array('')) { return $o; }
    $w = preg_split('/\s+/u', $o['q'][0]); $w = array_values(array_filter($w, function ($x) { return !preg_match('/^(cupon|cupones|codigo|gratis|freebies?|folletos?|cuponeras?|cashback|descuentos?|mayor|menor|mas|más|rebajad[oa]s?|envio|envío|mil|aqui|ahora|urgente|favor|porfa|podrias|puedes|ver|encontrar|conseguir|venden|vendes|cosas|producto|productos)$/iu', $x); }));
    if ($o['tienda'] === '') { foreach (array('Soriana', 'Costco', 'Chedraui', 'Sears', 'Sanborns', 'Cyberpuerta', 'Suburbia', 'Sephora', 'Office Depot', 'Claro Shop', 'Temu') as $t) { $x = uobub_n($t); if (preg_match('/ (?:en|de) (?:el |la )?' . $x . ' /', $n)) { $o['tienda'] = $t; $w = array_values(array_diff($w, explode(' ', $x))); break; } } }
    if (strpos(wp_json_encode($o['ir']), 'gratis') !== false) { $o['q'] = array(); $o['wt'] = ''; return $o; }
    $ID = array('frio' => array('cobija', 'calefactor', 'chamarra', 'sudadera'), 'calor' => array('ventilador', 'aire acondicionado', 'termo'), 'lluvia' => array('impermeable', 'paraguas', 'botas'), 'gym' => array('mancuernas', 'tenis', 'termo', 'leggings'), 'gimnasio' => array('mancuernas', 'tenis', 'termo', 'leggings'), 'playa' => array('traje de baño', 'sandalias', 'toalla', 'lentes de sol'), 'escuela' => array('mochila', 'libreta', 'lápices', 'lonchera'), 'oficina' => array('silla de oficina', 'escritorio', 'organizador'), 'viaje' => array('maleta', 'mochila', 'power bank'), 'cocina' => array('sartén', 'licuadora', 'cafetera', 'cuchillos'), 'bano' => array('toalla', 'regadera', 'organizador baño'), 'auto' => array('cámara para auto', 'aspiradora para auto', 'soporte celular auto'), 'carro' => array('cámara para auto', 'aspiradora para auto', 'soporte celular auto')); $s1 = count($w) === 1 ? uobub_n($w[0]) : '';
    if (isset($ID[$s1])) { $o['q'] = $ID[$s1]; $o['wt'] = $w[0]; return $o; }
    /* un número suelto después de «para mi mamá» es presupuesto */
    if ($o['para'] !== '' && count($w) === 1 && preg_match('/^\d{2,5}$/', $w[0])) { if (!$o['max']) { $o['max'] = (float) $w[0]; } $w = array(); } if (!$w && $o['para'] !== '') { foreach (uobal_regalos() as $g) { if ($g[0] === $o['para']) { $o['q'] = $g[1]; } } return $o; }
    /* «lap top» junto y faltas de ortografía */
    $v = uobub_voc(); $c = array(); $sn = array(); foreach (uobub_sin() as $g) { foreach ($g as $a) { $sn[$a] = 1; } } $cam = 0;
    for ($i = 0; $i < count($w); $i++) { $x = $w[$i]; $a = uobub_n($x); $y = isset($w[$i + 1]) ? uobub_n($w[$i + 1]) : ''; if ($y !== '' && !isset($sn[$a . ' ' . $y]) && !isset($v[$a]) && !ctype_digit($a) && !ctype_digit($y) && ($v[$a . $y] ?? 0) >= 8) { $c[] = $a . $y; $i++; $cam = 1; continue; } $z = isset($sn[$a]) ? $x : uobub_corrige($x); if ($z !== $x) { $cam = 1; } $c[] = $z; }
    $o['q'] = $c ? array(implode(' ', $c)) : array(); $o['wt'] = implode(' ', $c); if ($cam) { $o['corr'] = $o['wt']; } return $o;
}, 10, 2);
/* copia de 15 minutos que /uo-listo.php entrega sin arrancar WordPress: repetir una búsqueda o pasar del desplegable a la página es inmediato */
function uobub_copia($q, $s) { $d = WP_CONTENT_DIR . '/cache/uobub'; if (mb_strlen($q) < 3 || !is_dir($d) && !wp_mkdir_p($d)) { return; } $f = $d . '/' . md5(mb_strtolower($q)) . '.json'; if (@file_put_contents($f . '.t', wp_json_encode($s, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))) { @rename($f . '.t', $f); } }
add_action('uobal_ev', function () { foreach ((array) glob(WP_CONTENT_DIR . '/cache/uobub/*.json') as $f) { if (time() - (int) @filemtime($f) > 1200) { @unlink($f); } } }, 31);
/* lo que acompaña a la respuesta: a dónde ir, qué entendí y las palabras para la lista completa */
add_filter('uobal_sale', function ($s, $o) {
    if (!uobub_on()) { return $s; } $r = (array) ($s['r'] ?? array()); $f = count(array_filter($r, function ($y) { return empty($y['w']); })); $s['ir'] = (array) ($o['ir'] ?? array()); $b = count($o['q']) === 1 ? $o['q'][0] : '';
    if ($r && !$f && $b !== '') { $s['txt'] = $o['tienda'] !== '' ? 'En ' . $o['tienda'] . ' no encontré eso. Mira en otras tiendas' : 'No tengo justo eso, pero se parece'; } elseif (!empty($o['corr'])) { $s['txt'] = trim('Busqué «' . $o['corr'] . '»' . ($o['max'] ? ' hasta $' . number_format($o['max']) : '') . ($o['tienda'] !== '' ? ' en ' . $o['tienda'] : '')); }
    if ($r && $f < 6 && isset($s['mas'])) { $s['mas'] = in_array($o['tienda'], array('', 'Amazon', 'AliExpress'), true) && !get_option('uobal_api_off') ? 1 : 0; }
    $g = array(); foreach (array_slice($o['q'], 0, 4) as $q) { $x = array(); foreach (uobub_grupos($q) as $k) { $h = array(); foreach ($k as $a) { if (strlen($a) >= 3 && strpos($a, ' ') === false) { $h[] = uobub_raiz($a); } } if ($h) { $x[] = implode('|', array_slice(array_unique($h), 0, 8)); } } if ($x) { $g[] = implode(',', $x); } }
    $s['g'] = count($g) === 1 ? $g[0] : implode('|', array_map(function ($x) { return strtok($x, ','); }, $g)); $s['min'] = $o['min']; $s['max'] = $o['max']; $s['tienda'] = $o['tienda']; $s['corr'] = (string) ($o['corr'] ?? '');
    $s['np'] = count(array_filter($r, function ($y) { return empty($y['w']) && empty($y['e']); })); if (($s['ok'] ?? 0) && (empty($_GET['rap']) || count($r) > 1)) { uobub_copia(uobal_pregunta(), $s); }
    if (($_GET['fin'] ?? '') === '1' && ($_GET['de'] ?? '') === '' && $b !== '' && function_exists('uobq_anota')) { $p = count(array_filter($r, function ($y) { return empty($y['w']) && empty($y['e']); })); if (!$p) { uobq_anota($b, 'buscador', 0); } } return $s;
}, 10, 2);
/* ---------- página de resultados ---------- */
add_action('wp_footer', 'uobub_pinta', 98);
function uobub_pinta() {
    $p = get_post(); if (!uobub_on() || get_option('uobub_pag_off') || get_option('uobal_off') || is_admin() || !(is_search() || is_page('buscar') || $p && has_shortcode((string) $p->post_content, 'uopm_buscador'))) { return; }
    echo <<<'H'
<style>#uobub{max-width:1280px;margin:4px 0 26px;text-align:left}#uobub[hidden]{display:none!important}#uobub h2{margin:0 0 14px!important;font-size:22px!important;line-height:1.25!important;font-weight:700!important;color:#12234A!important;text-wrap:balance}#uobub h3{margin:24px 0 12px!important;font-size:18px!important;font-weight:700!important;color:#12234A!important}#uobub .ub-l{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px}#uobub .ub-l a,#uobub .ub-a button{display:inline-flex;align-items:center;min-height:46px;padding:10px 18px;border:0;border-radius:23px;background:#E4E9F5;color:#12234A!important;font:600 15px/1.25 inherit;font-family:inherit;font-size:15px;font-weight:600;text-decoration:none!important;cursor:pointer}#uobub .ub-a{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}#uobub .ub-n{font-size:13px;line-height:1.3;color:#5C6883;margin-top:6px}#uobub .ub-v{color:#5C6883;font-size:16px;margin:0 0 6px}#uobub .uo-card[hidden],#uo-grid .uo-card[hidden]{display:none!important}#uobub a:focus-visible,#uobub button:focus-visible{outline:3px solid #2F6FED;outline-offset:2px}</style>
<script data-no-optimize="1">(function(){var R=document.getElementById("uo-buscador"),Q=document.getElementById("uo-q"),G=document.getElementById("uo-grid"),F=window.fetch;if(!R||!Q||!G||!F||R.dataset.ub)return;R.dataset.ub="1";
var S=document.createElement("section"),M={},K="",V={},tu=0;S.id="uobub";S.hidden=true;S.setAttribute("aria-live","polite");var C=document.getElementById("uo-abrir-filtros")||R.querySelector(".uo-cuerpo");C.parentNode.insertBefore(S,C);
function e(s){var x=document.createElement("i");x.textContent=s==null?"":String(s);return x.innerHTML.replace(/"/g,"&quot;")}function liga(u){return/^(https:\/\/|\/)/.test(u||"")?e(u):"/ofertas/"}function din(n){return"$"+Number(n).toLocaleString("es-MX",{maximumFractionDigits:n%1?2:0,minimumFractionDigits:n%1?2:0})}
function pal(q){return q.split(/\s+/).filter(Boolean).length}function A(q,x){return"/wp-admin/admin-ajax.php?action=uobal_q&q="+encodeURIComponent(q)+x}
function lee(q,fin){var k=q.toLowerCase();if(!M[k])M[k]=F("/uo-listo.php?q="+encodeURIComponent(q),{credentials:"omit"}).then(function(r){return r.json()}).catch(function(){return{}}).then(function(j){if(j.ok){if(fin&&!j.np)F(A(q,"&fin=1"),{credentials:"omit"}).catch(function(){});return j}return F(A(q,fin?"&fin=1":"&rap=1"),{credentials:"omit"}).then(function(r){return r.json()})}).catch(function(){delete M[k];return null});return M[k]}
function carta(o){return'<a class="uo-card" href="'+liga(o.u)+'"'+(o.e?' target="_blank" rel="nofollow sponsored noopener"':"")+'><div class="uo-img"><img src="'+liga(o.i)+'" alt="" loading="lazy">'+(o.d>=5?'<span class="uo-badge">-'+Number(o.d)+"%</span>":"")+'</div><div class="uo-info"><div class="uo-tienda">'+e(o.s)+'</div><div class="uo-titulo">'+e(o.t)+'</div><div class="uo-precios"><span class="uo-ahora">'+din(o.p)+"</span>"+(o.a>o.p?'<span class="uo-antes">'+din(o.a)+"</span>":"")+"</div>"+(o.n?'<div class="ub-n">'+e(o.n)+"</div>":"")+"</div></a>"}
function grid(l){return'<div class="uo-grid">'+l.map(carta).join("")+"</div>"}
function dobles(){G.querySelectorAll("a.uo-card").forEach(function(a){a.hidden=!S.hidden&&!!V[a.href.split(/[?#]/)[0]]})}new MutationObserver(dobles).observe(G,{childList:true});
function pinta(q,j,x,carga){var l=j.r||[],h="",t=j.txt||"";V={};l.forEach(function(o){if(!o.e)V[o.u.split(/[?#]/)[0]]=1});if(!l.length&&!x.length&&!carga&&!(j.ir||[]).length){if(j.vago){S.hidden=true;dobles();return}t="Todavía no tenemos eso";h='<p class="ub-v">Abajo está lo más parecido del catálogo. Si quieres, Balam te avisa cuando salga.</p>'}
if(!l.length&&(carga||x.length))t="Esto hay en las tiendas";if(!t)t="Lo mejor de «"+(q.length<32?q:q.slice(0,30)+"…")+"»";h="<h2>"+e(t)+"</h2>"+((j.ir||[]).length?'<div class="ub-l">'+j.ir.map(function(i){return'<a href="'+liga(i[1])+'">'+e(i[0])+"</a>"}).join("")+"</div>":"")+h+(l.length?grid(l):"");if(carga)h+="<h3>Buscando también en las tiendas…</h3><div class=\"uo-grid\"><div class=\"uo-esq\"></div><div class=\"uo-esq\"></div></div>";else if(x.length)h+="<h3>Directo de las tiendas</h3>"+grid(x);
if(!carga&&j.b)h+='<div class="ub-a"><button type="button">Avísame cuando salga «'+e(j.b)+"»</button></div>";h+="<h3>Todo el catálogo</h3>";S.innerHTML=h;S.hidden=false;dobles();var b=S.querySelector(".ub-a button");if(b)b.onclick=function(k){k.stopPropagation();if(window.uobalPregunta)window.uobalPregunta(j.b)}}
S.addEventListener("error",function(k){if(k.target.tagName==="IMG")k.target.style.visibility="hidden"},true);
function arriba(q,fin){if(K===q&&!fin)return;K=q;var y=++tu;if(q.length<3){S.hidden=true;dobles();return}lee(q,fin).then(function(j){if(y!==tu)return;if(!j||!j.ok){S.hidden=true;dobles();return}var t=fin&&j.mas;pinta(q,j,[],t);if(t)F(A(q,"&de=tiendas"),{credentials:"omit"}).then(function(r){return r.json()}).catch(function(){return{}}).then(function(k){if(y!==tu)return;var n={};(j.r||[]).forEach(function(o){n[o.t.slice(0,22).toLowerCase()]=1});pinta(q,j,(k.r||[]).filter(function(o){return!n[o.t.slice(0,22).toLowerCase()]}),0)})})}
var ini=true,ent=false,ti=0;Q.addEventListener("keydown",function(k){if(k.key==="Enter"){ent=true;clearTimeout(ti);K="";arriba(Q.value.trim(),true);ini=false}},true);
window.fetch=function(u,o){if(typeof u!=="string"||u.indexOf("/uo-buscar.php?")!==0)return F.apply(this,arguments);var p=new URLSearchParams(u.split("?")[1]),q=(p.get("q")||"").trim(),esp=["tipo","tienda","desc_min","pmin","pmax"].some(function(k){return p.has(k)})||p.get("orden")!=="relevancia",fin=ini||ent,w=this;ini=ent=false;
function fin2(r){setTimeout(function(){if(Q.value.trim()!==q)Q.dispatchEvent(new Event("input"))},30);return r}
if(esp){tu++;K="";S.hidden=true;dobles()}else if(p.get("pagina")==="1"){clearTimeout(ti);if(fin)arriba(q,true);else ti=setTimeout(function(){if(Q.value.trim()===q)arriba(q,false)},500)}
if(q.length<3)return F.call(w,u,o).then(fin2);function pide(j){if(!j||!j.ok||!j.g)return F.call(w,u,o);p.set("m",j.g);if(j.max&&!p.has("pmax"))p.set("pmax",j.max);if(j.min&&!p.has("pmin"))p.set("pmin",j.min);return F.call(w,"/uo-buscar.php?"+p,o).then(function(r){return r.clone().json().then(function(d){return d.total?r:F.call(w,u,o)})})}
if(pal(q)>1||fin)return lee(q,fin).then(pide).then(fin2);return F.call(w,u,o).then(function(r){return r.clone().json().then(function(d){return d.total?r:lee(q,false).then(pide)})}).then(fin2)};
})()</script>
H;
}
add_action('wp_ajax_uobub', function () { if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); } $n = ($_GET['op'] ?? '') === 'voc' ? uobub_voc_hace() : 0; $v = get_option('uobub_voc'); wp_send_json(array('ok' => true, 'hechas' => $n, 'palabras' => is_array($v) ? count($v['w']) : 0, 'ts' => is_array($v) ? $v['ts'] : 0, 'off' => (bool) get_option('uobub_off'))); });
}
