/*
 * UO-BLOG · Portadas revista (D, F, G, H) con foto real del producto, armadas en GitHub
 * 9 dic 2026, sesion claude-9dic-portadas-b. Sergio aprobo los estilos D, F, G y H «con el gancho grande» y pidio
 * «que cuando se envien los blog al tg se envien con estas portadas».
 * Como funciona:
 *   1. Al publicarse un articulo del blog (y 60 s despues, para dejar trabajar al 551), uopr_pedir():
 *      - Gemini saca la palabra gigante, la seccion, 3 titulares y que productos buscar (uopr_copia, meta _uopr_copia).
 *      - El gancho es el de la miniatura (uobt_gancho del 598); si no hay, el titulo.
 *      - Busca en las OFERTAS PUBLICADAS del sitio productos cuyo titulo contenga la palabra y cuya foto tenga fondo
 *        blanco (>= 90 % del borde). Si no hay, usa la foto limpia de la miniatura como respaldo.
 *      - Estilo por categoria (guias D/G, noticias F/G, hogar y super H/D, resto rota), sin repetir el anterior.
 *      - Sube job.json y las fotos al repo de la fabrica (portadas/trabajos/<t>/) y dispara el workflow portada.yml.
 *   2. Cada 5 min uopr_recoger() baja portadas/salida/<t>.jpg; la pone como imagen destacada (y como _uobp_portada,
 *      para que el 551 no la cambie, y como imagen OG de Yoast). Si a los 25 min no esta, queda «fallo» y se queda
 *      la portada del 551.
 *   3. Telegram (snippet 10) espera hasta 20 min a que este lista y la manda como foto (sendPhoto) con el texto.
 * Repo: vanyeuan19/uo-fabrica-videos, portadas/render.js y .github/workflows/portada.yml (los sube op=subir).
 * Usa uoed_gh, uoed_rama y uoed_commit del 476 y el token de la fabrica.
 * Escotilla: uopr_off = 1. Estado: admin-ajax.php?action=uopr&op=estado ; op=hacer&id=<post>[&aplicar=0] ; op=recoger.
 */
if (!defined('ABSPATH')) { return; }

function uopr_log($t) {
    $l = get_option('uopr_log', array());
    if (!is_array($l)) { $l = array(); }
    array_unshift($l, wp_date('d M H:i') . ' · ' . $t);
    update_option('uopr_log', array_slice($l, 0, 60), false);
}

function uopr_gem($p) {
    $s = get_option('uoia_sec');
    $k = is_array($s) && !empty($s['g_key']) ? $s['g_key'] : '';
    if ($k === '') { return null; }
    $body = array('contents' => array(array('parts' => array(array('text' => $p)))), 'generationConfig' => array('responseMimeType' => 'application/json', 'temperature' => 0.4));
    foreach (array('gemini-3.5-flash', (string) get_option('uobp3_modelo', 'gemini-3.5-flash-lite')) as $mod) {
        $r = wp_remote_post('https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($mod) . ':generateContent?key=' . rawurlencode($k),
            array('timeout' => 30, 'headers' => array('Content-Type' => 'application/json'), 'body' => wp_json_encode($body)));
        if (is_wp_error($r)) { continue; }
        $j = json_decode(wp_remote_retrieve_body($r), true);
        $t = isset($j['candidates'][0]['content']['parts'][0]['text']) ? $j['candidates'][0]['content']['parts'][0]['text'] : '';
        $t = trim(str_replace(chr(96), '', $t)); if (stripos($t, 'json') === 0) { $t = substr($t, 4); }
        $o = json_decode(trim($t), true);
        if (is_array($o)) { return $o; }
    }
    return null;
}

function uopr_copia($pid) {
    $c = get_post_meta($pid, '_uopr_copia', true);
    if (is_array($c) && !empty($c['grande'])) { return $c; }
    $p = get_post($pid);
    preg_match_all('~<h2[^>]*>(.*?)</h2>~is', $p->post_content, $m);
    $h2 = array_map(function ($x) { return trim(wp_strip_all_tags($x)); }, array_slice($m[1], 0, 6));
    $q = "Eres director de arte de una revista de consumo mexicana al estilo de la Revista del Consumidor de Profeco. Escribe en espanol de Mexico con acentos correctos (á, é, í, ó, ú, ñ, ¿). Para la portada de este articulo devuelve SOLO un JSON con:\n"
       . "grande: lista de 1 a 3 lineas en MAYUSCULAS con EL NOMBRE del producto o del tema (el sustantivo principal: LICUADORAS, LUCES, REGALOS, AUDÍFONOS), nunca una caracteristica suelta; maximo 3 lineas de 3 a 9 letras; puedes partir una palabra larga en silabas (LICUA/DORAS) sin guiones. Sin numeros ni signos.\n"
       . "palabra: el nombre del tema completo, con sus espacios, como se lee (LICUADORAS, LUCES NAVIDEÑAS, REGALOS).\n"
       . "titulares: lista de 3 objetos {e: etiqueta de 1 a 3 palabras, t: titular de 3 a 6 palabras} sacados de lo que el articulo realmente cuenta, sin inventar datos ni cifras.\n"
       . "productos: lista de 1 a 3 objetos {buscar: termino de busqueda corto, palabra: palabra que debe aparecer en el nombre del producto} con los productos fisicos que mejor representan el tema: tipos de producto concretos que se venden en tiendas (audífonos, Echo Dot, LEGO, licuadora, serie de luces, freidora de aire), NUNCA categorias como ropa, tecnología, juguetes o electrónica. Si el tema es general, como regalos, 3 productos distintos y populares; si es un producto, solo ese.\n"
       . "TITULO: " . $p->post_title . "\nSECCIONES: " . implode(' | ', $h2);
    $c = uopr_gem($q);
    if (!is_array($c) || empty($c['grande'])) {
        $pal = '';
        foreach (preg_split('~\s+~u', remove_accents(wp_strip_all_tags($p->post_title))) as $w) { if (mb_strlen($w) > mb_strlen($pal)) { $pal = $w; } }
        $c = array('grande' => array(mb_strtoupper($pal)), 'seccion' => '', 'titulares' => array(), 'productos' => array(), 'respaldo' => 1);
        foreach (array_slice($h2, 0, 3) as $h) { $c['titulares'][] = array('e' => 'Clave', 't' => wp_trim_words($h, 6, '')); }
    }
    $g = array_values(array_filter(array_map(function ($x) { return mb_strtoupper(trim((string) $x)); }, (array) $c['grande'])));
    while (count($g) > 3) { $b = 0; $min = 99; for ($i = 0; $i < count($g) - 1; $i++) { $l = mb_strlen($g[$i] . $g[$i + 1]); if ($l < $min) { $min = $l; $b = $i; } } $g[$b] = $g[$b] . $g[$b + 1]; array_splice($g, $b + 1, 1); }
    $c['grande'] = $g ? $g : array('OFERTAS');
    update_post_meta($pid, '_uopr_copia', $c);
    return $c;
}

// Parte del borde que es blanco (0 a 1).
function uopr_blanco($f) {
    $im = @imagecreatefromstring((string) @file_get_contents($f));
    if (!$im) { return 0; }
    $w = imagesx($im); $h = imagesy($im); $n = 0; $b = 0;
    $pasos = 60;
    for ($i = 0; $i <= $pasos; $i++) {
        foreach (array(array((int) ($i * ($w - 1) / $pasos), 0), array((int) ($i * ($w - 1) / $pasos), $h - 1), array(0, (int) ($i * ($h - 1) / $pasos)), array($w - 1, (int) ($i * ($h - 1) / $pasos))) as $pt) {
            $c = imagecolorat($im, $pt[0], $pt[1]); $n++;
            if ((($c >> 16) & 255) > 232 && (($c >> 8) & 255) > 232 && ($c & 255) > 232) { $b++; }
        }
    }
    imagedestroy($im);
    return $n ? $b / $n : 0;
}

function uopr_productos($copia) {
    $fs = array(); $usados = array();
    foreach (array_slice((array) (isset($copia['productos']) ? $copia['productos'] : array()), 0, 3) as $pr) {
        $buscar = trim((string) (isset($pr['buscar']) ? $pr['buscar'] : ''));
        $pal = mb_strtolower(remove_accents(trim((string) (isset($pr['palabra']) ? $pr['palabra'] : $buscar))));
        if ($buscar === '' || $pal === '') { continue; }
        $ids = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 's' => $buscar, 'posts_per_page' => 30, 'fields' => 'ids', 'no_found_rows' => true, 'suppress_filters' => false));
        $prob = 0;
        foreach ($ids as $id) {
            if ($prob >= 10) { break; }
            if (strpos(mb_strtolower(remove_accents(get_the_title($id))), $pal) === false) { continue; }
            if ((string) get_post_meta($id, 'rehub_offer_product_price', true) === '') { continue; } // 15 dic 2026: solo ofertas de producto con precio, no promos de bancos ni eventos
            $tid = (int) get_post_thumbnail_id($id);
            if (!$tid || isset($usados[$tid])) { continue; }
            $f = get_attached_file($tid);
            if (!$f || !file_exists($f) || filesize($f) < 4000) { continue; }
            $prob++;
            if (uopr_blanco($f) >= 0.9) { $fs[] = $f; $usados[$tid] = 1; break; }
        }
    }
    return $fs;
}

/* 15 dic 2026, Sergio: salian portadas de puro texto porque la busqueda en las ofertas no encontraba el producto
   (termos, juguetes...). Si no llena 3 fotos, se completan con las fotos de producto que trae el propio articulo
   en el cuerpo (Amazon / Mercado Libre, ya guardadas en uploads), primero las de fondo mas blanco. */
function uopr_completa($pid, $fs) {
    $fs = array_values((array) $fs);
    if (count($fs) >= 3 || get_option('uopr_cuerpo_off')) { return $fs; }
    $p = get_post($pid);
    if (!$p) { return $fs; }
    $d = wp_upload_dir(null, false);
    $base = preg_replace('~^https?:~', '', $d['baseurl']);
    preg_match_all('~<img[^>]+src=["\']([^"\']+)["\']~i', (string) $p->post_content, $m);
    $cand = array();
    foreach (array_slice($m[1], 0, 12) as $u) {
        $u2 = preg_replace('~\?.*$~', '', preg_replace('~^https?:~', '', html_entity_decode($u)));
        if (strpos($u2, $base) !== 0) { continue; }
        $f = $d['basedir'] . substr($u2, strlen($base));
        if (in_array($f, $fs, true) || isset($cand[$f]) || !file_exists($f) || filesize($f) < 4000) { continue; }
        // 15 dic 2026: solo fotos de producto de Amazon o Mercado Libre; nada de banners de bancos, logos ni capturas con texto.
        if (!preg_match('~(_S[LXY]\d+_|_AC_|D_N?Q_NP)~i', basename($f))) { continue; }
        $cand[$f] = uopr_blanco($f);
    }
    arsort($cand);
    foreach ($cand as $f => $b) {
        if (count($fs) >= 3) { break; }
        if ($b < 0.6) { continue; }
        $fs[] = $f;
    }
    return $fs;
}

function uopr_sin_productos($pid) {
    $ids = wp_get_post_terms($pid, 'blog_category', array('fields' => 'ids'));
    $ids = is_array($ids) ? array_map('intval', $ids) : array();
    $lista = get_option('uopr_cats_sin_prod', array(56, 59, 9647, 9648, 9649));
    return (bool) array_intersect(array_map('intval', (array) $lista), $ids);
}

function uopr_ilus_tema($pid, $cat) {
    if (get_option('uopr_ilus_off') || !function_exists('uobp3_ilus') || !function_exists('uobp3_ia')) { return ''; }
    $d = array('id' => (int) $pid, 'tit' => html_entity_decode(get_the_title($pid), ENT_QUOTES, 'UTF-8'), 'chip' => (string) $cat[0], 'bul' => array());
    $ia = uobp3_ia($d);
    if (!is_array($ia) || empty($ia['escena'])) { $ia = uobp3_ia($d, true); }
    if (!is_array($ia) || empty($ia['escena'])) { return ''; }
    /* 28 dic 2026: la escena decía «magazine cover» y la IA pintaba títulos inventados («Pronuct Testing»). Se pide la foto sola, sin letras. */
    $ia['escena'] = trim((string) preg_replace(array('~\b(a |an |the )?(magazine|book|editorial) cover( photo| shot| image)?( of)?~i', '~\b(headline|masthead|title|caption|text overlay)s?\b~i'), array('Clean studio photo of', ''), (string) $ia['escena'])) . ' Plain photograph with absolutely no text, no letters, no words, no logos, no magazine title.';
    $GLOBALS['uobp3_err'] = array();
    $f = (string) uobp3_ilus($d, $ia);
    if (!empty($GLOBALS['uopr_otra']) && $f !== '' && is_file($f)) { @unlink($f); $f = (string) uobp3_ilus($d, $ia); }
    if ($f === '' && !empty($GLOBALS['uobp3_err'])) { uopr_log('sin ilustracion ' . $pid . ' · ' . implode(' / ', $GLOBALS['uobp3_err'])); }
    return ($f !== '' && file_exists($f)) ? $f : '';
}

function uopr_respaldo($pid) {
    $u = (string) get_post_meta($pid, '_uobt_limpia', true);
    $d = wp_upload_dir(null, false);
    $f = $u !== '' ? str_replace($d['baseurl'], $d['basedir'], $u) : '';
    return ($f !== '' && file_exists($f)) ? $f : '';
}

/* 28 dic 2026: salió una portada con la foto rota porque el archivo de la ilustración estaba vacío. Nada se sube sin comprobar que sea una imagen de verdad. */
function uopr_buena($f) { if ($f === '' || !is_file($f)) { return false; } clearstatcache(true, $f); if (filesize($f) < 4000) { return false; } $m = @getimagesize($f); return is_array($m) && $m[0] >= 200 && $m[1] >= 200; }

function uopr_estilo($pid) {
    $ids = wp_get_post_terms($pid, 'blog_category', array('fields' => 'ids'));
    $ids = is_array($ids) ? array_map('intval', $ids) : array();
    $op = array('D', 'F', 'G', 'H');
    if (in_array(9646, $ids, true)) { $op = array('D', 'G'); }
    elseif (array_intersect(array(56, 59, 9647, 9648), $ids)) { $op = array('F', 'G'); }
    elseif (array_intersect(array(9651, 9652), $ids)) { $op = array('H', 'D'); }
    $ult = (string) get_option('uopr_ultimo', '');
    $n = (int) get_option('uopr_n', 0);
    update_option('uopr_n', $n + 1, false);
    $e = $op[$n % count($op)];
    if ($e === $ult) { $e = $op[($n + 1) % count($op)]; }
    if ($e === $ult) { foreach (array('D', 'F', 'G', 'H') as $x) { if ($x !== $ult) { $e = $x; break; } } }
    update_option('uopr_ultimo', $e, false);
    return $e;
}

function uopr_pedir($pid, $aplicar = true) {
    $pid = (int) $pid;
    if (get_option('uopr_off') || !function_exists('uoed_commit') || !function_exists('uoed_gh')) { return array('ok' => false, 'm' => 'apagado o sin el 476'); }
    $p = get_post($pid);
    if (!$p || $p->post_type !== 'blog') { return array('ok' => false, 'm' => 'no es del blog'); }
    $copia = uopr_copia($pid);
    $cat = function_exists('uobt_cat') ? uobt_cat($pid) : array('Blog', '#c2410c');
    // El gancho grande: la primera parte del titulo («Cómo elegir una licuadora»); si no sirve, el gancho de la miniatura.
    $tt = trim(preg_split('~\s*[:|—–]\s*~u', wp_strip_all_tags(html_entity_decode(get_the_title($pid), ENT_QUOTES, 'UTF-8')))[0]);
    $g = (mb_strlen($tt) >= 12 && mb_strlen($tt) <= 64) ? $tt : '';
    if ($g === '' && function_exists('uobt_gancho')) { $x = uobt_gancho($pid); if (is_array($x) && !empty($x[1])) { $g = (string) $x[0]; } }
    if ($g === '') { $g = wp_strip_all_tags(get_the_title($pid)); }
    $estilo = uopr_estilo($pid);
    $job = array(
        'estilo' => $estilo, 'col' => (string) $cat[1], 'w' => $copia['grande'], 'wf' => !empty($copia['palabra']) ? mb_strtoupper((string) $copia['palabra']) : implode('', $copia['grande']),
        'sec' => (string) $cat[0], 'g' => $g,
        'tit' => array_slice((array) $copia['titulares'], 0, 3), 'imgs' => array(),
    );
    $t = 'b' . $pid . '-' . strtolower(wp_generate_password(4, false, false));
    $arch = array();
    // 15 dic 2026: noticias, tendencias, promos, eventos y viajes no son de producto: no se buscan productos (salian banners de bancos);
    // llevan una foto del tema (ilustracion IA del 572: Cloudflare o Pollinations) y, si no hay, la foto de la miniatura.
    $sin_prod = uopr_sin_productos($pid);
    foreach (array_values(array_filter($sin_prod ? array() : uopr_completa($pid, uopr_productos($copia)), 'uopr_buena')) as $i => $f) { $n = 'p' . ($i + 1) . '.' . strtolower(pathinfo($f, PATHINFO_EXTENSION)); $job['imgs'][] = $n; $arch['portadas/trabajos/' . $t . '/' . $n] = file_get_contents($f); }
    if (!$job['imgs']) { $r = uopr_ilus_tema($pid, $cat); if (!uopr_buena($r)) { if ($r !== '' && is_file($r)) { @unlink($r); $r = uopr_ilus_tema($pid, $cat); } if (!uopr_buena($r)) { $r = uopr_respaldo($pid); } } if (!uopr_buena($r)) { update_post_meta($pid, '_uopr_estado', 'fallo'); uopr_log('NO ' . $pid . ' · sin una foto buena: se queda la portada normal'); return array('ok' => false, 'm' => 'sin foto buena'); } if ($r !== '') { $job['foto'] = 'foto.' . strtolower(pathinfo($r, PATHINFO_EXTENSION)); $arch['portadas/trabajos/' . $t . '/' . $job['foto']] = file_get_contents($r); } }
    $arch['portadas/trabajos/' . $t . '/job.json'] = wp_json_encode($job, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    $c = uoed_commit($arch, 'portada ' . $t);
    for ($i = 0; $c !== true && $i < 2; $i++) { sleep(4); $c = uoed_commit($arch, 'portada ' . $t); } // choque con otro commit (ref 422): reintenta
    if ($c !== true) { update_post_meta($pid, '_uopr_estado', 'fallo'); uopr_log('NO ' . $pid . ' · commit: ' . $c); return array('ok' => false, 'm' => 'commit: ' . $c); }
    list($cd, $j) = uoed_gh('POST', '/actions/workflows/portada.yml/dispatches', array('ref' => uoed_rama(), 'inputs' => array('trabajo' => $t)));
    if ($cd !== 204) { update_post_meta($pid, '_uopr_estado', 'fallo'); uopr_log('NO ' . $pid . ' · dispatch ' . $cd); return array('ok' => false, 'm' => 'dispatch ' . $cd); }
    update_post_meta($pid, '_uopr_trab', $t);
    update_post_meta($pid, '_uopr_pedida', time());
    update_post_meta($pid, '_uopr_estado', 'pedida');
    update_post_meta($pid, '_uopr_aplicar', $aplicar ? 1 : 0);
    uopr_log('pedida ' . $pid . ' · ' . $estilo . ' · ' . count($job['imgs']) . ' productos' . (isset($job['foto']) ? ' (foto de respaldo)' : '') . ' · ' . $t);
    return array('ok' => true, 'trabajo' => $t, 'job' => $job);
}

function uopr_aplicar($pid, $bytes) {
    $d = wp_upload_dir(null, false);
    $dir = trailingslashit($d['basedir']) . 'uo-blog-portadas/';
    if (!is_dir($dir)) { wp_mkdir_p($dir); }
    $n = 'rev-' . (int) $pid . '-' . substr(md5(microtime()), 0, 8) . '.jpg';
    file_put_contents($dir . $n, $bytes);
    $url = trailingslashit($d['baseurl']) . 'uo-blog-portadas/' . $n;
    update_post_meta($pid, '_uopr_url', $url);
    update_post_meta($pid, '_uopr_listo', time());
    update_post_meta($pid, '_uopr_estado', 'lista');
    if (!(int) get_post_meta($pid, '_uopr_aplicar', true)) { uopr_log('lista (sin aplicar) ' . $pid . ' · ' . $n); return $url; }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $att = wp_insert_attachment(array('post_mime_type' => 'image/jpeg', 'post_title' => get_the_title($pid), 'post_status' => 'inherit'), $dir . $n, $pid);
    if (is_wp_error($att) || !$att) { uopr_log('NO adjunto ' . $pid); return $url; }
    wp_update_attachment_metadata($att, wp_generate_attachment_metadata($att, $dir . $n));
    set_post_thumbnail($pid, $att);
    update_post_meta($pid, '_uobp_portada', $att);
    if (function_exists('uobp_ver')) { update_post_meta($pid, '_uobp_ver', uobp_ver()); }
    update_post_meta($pid, '_yoast_wpseo_opengraph-image', $url);
    update_post_meta($pid, '_yoast_wpseo_opengraph-image-id', $att);
    clean_post_cache($pid);
    uopr_log('lista ' . $pid . ' · ' . $n);
    return $url;
}

function uopr_recoger() {
    if (get_option('uopr_off') || !function_exists('uoed_gh')) { return array(); }
    $ids = get_posts(array('post_type' => 'blog', 'post_status' => 'any', 'posts_per_page' => 10, 'fields' => 'ids', 'meta_key' => '_uopr_estado', 'meta_value' => 'pedida', 'no_found_rows' => true));
    $o = array();
    foreach ($ids as $pid) {
        $t = (string) get_post_meta($pid, '_uopr_trab', true);
        list($c, $b) = uoed_gh('GET', '/contents/portadas/salida/' . $t . '.jpg?ref=' . rawurlencode(uoed_rama()), null, true, 40);
        if ($c === 200 && is_string($b) && substr($b, 0, 3) === "\xFF\xD8\xFF") { $o[$pid] = uopr_aplicar($pid, $b); continue; }
        if (time() - (int) get_post_meta($pid, '_uopr_pedida', true) > 25 * MINUTE_IN_SECONDS) { update_post_meta($pid, '_uopr_estado', 'fallo'); uopr_log('NO ' . $pid . ' · no llego en 25 min (' . $c . ')'); $o[$pid] = 'fallo'; }
        else { $o[$pid] = 'esperando ' . $c; }
    }
    return $o;
}

// Para el snippet 10 (Telegram).
function uopr_url_tg($pid) {
    return get_post_meta($pid, '_uopr_estado', true) === 'lista' ? (string) get_post_meta($pid, '_uopr_url', true) : '';
}
function uopr_espera_tg($pid) {
    if (get_option('uopr_off')) { return false; }
    $e = (string) get_post_meta($pid, '_uopr_estado', true);
    if ($e === 'lista' || $e === 'fallo') { return false; }
    $desde = (int) get_post_meta($pid, '_uopr_pedida', true);
    if (!$desde) { $desde = (int) get_post_time('U', true, $pid); }
    return (time() - $desde) < 20 * MINUTE_IN_SECONDS;
}

add_action('wp_after_insert_post', function ($id, $post, $update, $antes) {
    if (!$post || $post->post_type !== 'blog' || $post->post_status !== 'publish') { return; }
    if ($antes && isset($antes->post_status) && $antes->post_status === 'publish') { return; }
    if (get_option('uopr_off') || get_post_meta($id, '_uopr_estado', true)) { return; }
    update_post_meta($id, '_uopr_estado', 'por_pedir');
    wp_schedule_single_event(time() + 60, 'uopr_ev', array((int) $id));
}, 30, 4);
add_action('uopr_ev', function ($id) { if (get_post_meta($id, '_uopr_estado', true) === 'por_pedir') { uopr_pedir((int) $id); } });
add_filter('cron_schedules', function ($s) { $s['uopr_5'] = array('interval' => 300, 'display' => 'Cada 5 min (portadas revista)'); return $s; });
add_action('init', function () { if (!wp_next_scheduled('uopr_rec')) { wp_schedule_event(time() + 120, 'uopr_5', 'uopr_rec'); } });
add_action('uopr_rec', 'uopr_recoger');

add_action('wp_ajax_uopr', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false)); }
    $op = isset($_REQUEST['op']) ? sanitize_key($_REQUEST['op']) : 'estado';
    @set_time_limit(120);
    if ($op === 'hacer' && !empty($_REQUEST['nueva'])) { delete_post_meta((int) $_REQUEST['id'], '_uopr_copia'); }
    if ($op === 'hacer' && !empty($_REQUEST['otrafoto'])) { $GLOBALS['uopr_otra'] = 1; }
    if ($op === 'hacer') { wp_send_json(uopr_pedir((int) $_REQUEST['id'], !isset($_REQUEST['aplicar']) || $_REQUEST['aplicar'] !== '0')); }
    if ($op === 'runs') { list($cc, $j) = uoed_gh('GET', '/actions/workflows/' . (isset($_REQUEST['wf']) ? sanitize_file_name($_REQUEST['wf']) : 'portada.yml') . '/runs?per_page=5'); $o = array(); foreach ((array) (isset($j['workflow_runs']) ? $j['workflow_runs'] : array()) as $r) { $o[] = array($r['id'], $r['status'], $r['conclusion'], $r['created_at']); } wp_send_json(array($cc, $o)); }
    if ($op === 'jobs') { list($cc, $j) = uoed_gh('GET', '/actions/runs/' . (int) $_REQUEST['run'] . '/jobs'); $o = array(); foreach ((array) (isset($j['jobs']) ? $j['jobs'] : array()) as $jb) { foreach ((array) $jb['steps'] as $s) { $o[] = $s['name'] . ':' . $s['conclusion']; } } wp_send_json(array($cc, $o)); }
    if ($op === 'run') { list($cc, $j) = uoed_gh('GET', '/actions/runs/' . (int) $_REQUEST['run']); list($c2, $cs) = uoed_gh('GET', '/check-suites/' . (int) (isset($j['check_suite_id']) ? $j['check_suite_id'] : 0) . '/check-runs'); wp_send_json(array($cc, isset($j['display_title']) ? $j['display_title'] : '', isset($j['path']) ? $j['path'] : '', $c2, $cs)); }
    if ($op === 'interruptor') { update_option('uopr_off', !empty($_REQUEST['off']) ? 1 : 0, false); wp_send_json(array('off' => (bool) get_option('uopr_off'))); }
    if ($op === 'rerun') { list($cc, $j) = uoed_gh('POST', '/actions/runs/' . (int) $_REQUEST['run'] . '/rerun', array()); wp_send_json(array($cc)); }
    if ($op === 'disparar') { $wf = sanitize_file_name((string) $_REQUEST['wf']); $tr = preg_replace('~[^a-z0-9-]~', '', (string) $_REQUEST['t']); list($cc, $j) = uoed_gh('POST', '/actions/workflows/' . $wf . '/dispatches', array('ref' => uoed_rama(), 'inputs' => array('trabajo' => $tr))); wp_send_json(array($cc, $wf, $tr)); }
    if ($op === 'leer') { $r = preg_replace('~[^a-zA-Z0-9_./-]~', '', (string) $_REQUEST['ruta']); list($cc, $b) = uoed_gh('GET', '/contents/' . $r . '?ref=' . rawurlencode(uoed_rama()), null, true); header('Content-Type: text/plain; charset=utf-8'); echo $cc === 200 ? $b : 'ERROR ' . $cc; exit; }
    if ($op === 'recoger') { wp_send_json(uopr_recoger()); }
    if ($op === 'ver') { $id = (int) $_REQUEST['id']; wp_send_json(array('estado' => get_post_meta($id, '_uopr_estado', true), 'trab' => get_post_meta($id, '_uopr_trab', true), 'url' => get_post_meta($id, '_uopr_url', true), 'copia' => get_post_meta($id, '_uopr_copia', true))); }
    if ($op === 'subir') {
        // Sube los archivos del repo que manda el navegador (solo estas rutas).
        $in = json_decode((string) file_get_contents('php://input'), true);
        $ok = array('portadas/render.js', 'portadas/mezcla.py', '.github/workflows/portada.yml');
        $arch = array();
        foreach ((array) $in as $r => $txt) { if (in_array($r, $ok, true) && is_string($txt)) { $arch[$r] = $txt; } }
        wp_send_json(array('ok' => $arch ? uoed_commit($arch, 'portadas revista: plantillas') : 'nada', 'rutas' => array_keys($arch)));
    }
    wp_send_json(array('ok' => true, 'off' => (bool) get_option('uopr_off'), 'ultimo' => get_option('uopr_ultimo'), 'log' => array_slice((array) get_option('uopr_log', array()), 0, 15), 'cron' => wp_next_scheduled('uopr_rec')));
});
