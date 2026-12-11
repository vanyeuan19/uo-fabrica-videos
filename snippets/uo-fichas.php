/**
 * UO-FICHAS · Las publicaciones automaticas quedan igual que las manuales (11 dic 2026)
 * - Precio y precio anterior con "$" (como las de Sergio y Mariviuc), prefijos, "Verificado",
 *   aviso de comision y frase corta verde (_notice_custom) escrita por Gemini con el texto del post.
 * - AliExpress que llega del Navegador de casa: el precio se comprueba con la API (MXN). Si la API
 *   no da precio en pesos, el post vuelve a borrador: nada de precios en dolares como si fueran pesos.
 * - Logo de la tienda en las fichas de portada y listados (JS ligero + ajax uofi_logos con cache).
 * Interruptores: uofi_off (todo), uofi_ali_off (comprobacion AliExpress), uofi_logo_off (logos).
 * Ops (admin): admin-ajax.php?action=uofi&op=estado | lote&n=200 | uno&id=X | ali&id=X | frases&n=5
 */
if (!defined('ABSPATH')) { return; }

function uofi_es_oferta($pid) {
    $p = get_post($pid);
    if (!$p || $p->post_type !== 'post') { return false; }
    $u = (string) get_post_meta($pid, 'rehub_offer_product_url', true);
    $pr = (string) get_post_meta($pid, 'rehub_offer_product_price', true);
    return ($u !== '' || $pr !== '');
}

function uofi_con_signo($v) {
    $v = trim((string) $v);
    if ($v === '' || strpos($v, '$') !== false) { return $v; }
    $n = str_replace(',', '', $v);
    if (!is_numeric($n)) { return $v; }
    $f = (float) $n;
    if ($f <= 0) { return $v; }
    $s = (floor($f) == $f) ? (string) (int) $f : rtrim(rtrim(number_format($f, 2, '.', ''), '0'), '.');
    return '$' . $s;
}

/* 1) Cualquier codigo que guarde el precio sin signo: se le pone "$" (las manuales ya lo llevan). */
function uofi_meta_signo($mid, $pid, $key, $val) {
    static $dentro = false;
    if ($dentro || get_option('uofi_off')) { return; }
    if ($key !== 'rehub_offer_product_price' && $key !== 'rehub_offer_product_price_old') { return; }
    $n = uofi_con_signo($val);
    if ($n === (string) $val) { return; }
    $dentro = true;
    update_post_meta($pid, $key, $n);
    $dentro = false;
}
add_action('added_post_meta', 'uofi_meta_signo', 20, 4);
add_action('updated_post_meta', 'uofi_meta_signo', 20, 4);

function uofi_aviso_texto() {
    return 'Al hacer clic o comprar podríamos recibir una comisión por ser afiliados de la tienda. Más info en <strong>FAQS</strong>'; /* texto exacto de las fichas de Mariviuc */
    $t = get_option('uofi_aviso');
    if (is_string($t) && $t !== '' && stripos($t, 'patrocinad') === false) { return $t; }
    /* El aviso normal de Mariviuc (no el de publicaciones patrocinadas). */
    foreach (array(21758, 21752, 21739, 20934) as $m) {
        $x = (string) get_post_meta($m, 'rehub_offer_disclaimer', true);
        if ($x !== '' && stripos($x, 'patrocinad') === false) { update_option('uofi_aviso', $x, false); return $x; }
    }
    return 'Al hacer clic o comprar podríamos recibir una comisión por ser afiliados de la tienda. Más info en <strong>FAQS</strong>';
}

/* Si el texto del post venia sin acentos, la frase tambien: se corrigen las palabras mas comunes. */
function uofi_acentos($f) {
    $d = array('diseno' => 'diseño', 'disenada' => 'diseñada', 'disenado' => 'diseñado', 'bateria' => 'batería', 'baterias' => 'baterías', 'facil' => 'fácil', 'faciles' => 'fáciles',
        'rapido' => 'rápido', 'rapida' => 'rápida', 'rapidos' => 'rápidos', 'autonomia' => 'autonomía', 'versatil' => 'versátil', 'versatiles' => 'versátiles', 'portatil' => 'portátil',
        'tamano' => 'tamaño', 'camara' => 'cámara', 'camaras' => 'cámaras', 'ergonomico' => 'ergonómico', 'ergonomica' => 'ergonómica', 'electrico' => 'eléctrico', 'electrica' => 'eléctrica',
        'automatico' => 'automático', 'automatica' => 'automática', 'practico' => 'práctico', 'practica' => 'práctica', 'comodo' => 'cómodo', 'comoda' => 'cómoda', 'comodos' => 'cómodos',
        'energia' => 'energía', 'musica' => 'música', 'ninos' => 'niños', 'nino' => 'niño', 'ninas' => 'niñas', 'pequeno' => 'pequeño', 'pequena' => 'pequeña', 'tecnologia' => 'tecnología',
        'util' => 'útil', 'utiles' => 'útiles', 'optimo' => 'óptimo', 'optima' => 'óptima', 'nitido' => 'nítido', 'nitida' => 'nítida', 'solido' => 'sólido', 'solida' => 'sólida',
        'termico' => 'térmico', 'termica' => 'térmica', 'clasico' => 'clásico', 'clasica' => 'clásica', 'basico' => 'básico', 'basica' => 'básica', 'magnetico' => 'magnético',
        'tactil' => 'táctil', 'agil' => 'ágil', 'dificil' => 'difícil', 'unico' => 'único', 'unica' => 'única', 'ultimo' => 'último', 'ultima' => 'última', 'senal' => 'señal',
        'carga rapida' => 'carga rápida', 'compania' => 'compañía', 'dia' => 'día', 'dias' => 'días', 'ano' => 'año', 'anos' => 'años', 'mas' => 'más', 'tambien' => 'también',
        'facilmente' => 'fácilmente', 'rapidamente' => 'rápidamente', 'comodidad' => 'comodidad', 'higienico' => 'higiénico', 'economico' => 'económico', 'economica' => 'económica',
        'acustico' => 'acústico', 'estetico' => 'estético', 'estetica' => 'estética', 'tipico' => 'típico', 'organico' => 'orgánico', 'organica' => 'orgánica', 'ceramica' => 'cerámica',
        'metalico' => 'metálico', 'plastico' => 'plástico', 'lampara' => 'lámpara', 'telefono' => 'teléfono', 'bebe' => 'bebé', 'bebes' => 'bebés', 'facil de' => 'fácil de');
    $f = preg_replace_callback('/\b([A-Za-z]+)(cion|sion)(es)?\b/u', function ($m) { return $m[1] . ($m[2] === 'cion' ? (empty($m[3]) ? 'ción' : 'ciones') : (empty($m[3]) ? 'sión' : 'siones')); }, $f);
    return preg_replace_callback('/\b([A-Za-z]+)\b/u', function ($m) use ($d) {
        $w = $m[1]; $l = strtolower($w);
        if (!isset($d[$l])) { return $w; }
        $r = $d[$l];
        return ($w[0] === strtoupper($w[0]) && $w[0] !== strtolower($w[0])) ? mb_strtoupper(mb_substr($r, 0, 1)) . mb_substr($r, 1) : $r;
    }, $f);
}

/* Frase verde corta, solo con lo que dice el propio post. */
function uofi_frase($pid) {
    if (!function_exists('uopr_gem')) { return ''; }
    $p = get_post($pid);
    if (!$p) { return ''; }
    $txt = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags(strip_shortcodes($p->post_content))));
    $txt = mb_substr($txt, 0, 2500);
    if (mb_strlen($txt) < 80) { return ''; }
    $q = "Producto: " . $p->post_title . "\nTexto del artículo: " . $txt . "\n\n"
       . "Escribe UNA frase corta en español de México, con ortografía y acentos correctos (3 a 7 palabras, máximo 55 caracteres), "
       . "que destaque la ventaja principal del producto, como las de una ficha de ofertas: por ejemplo «Tamaño muy compacto. Buena calidad» "
       . "o «Excelente rasuradora, eficaz y fácil de limpiar». Usa SOLO datos que estén en el texto. "
       . "Sin precios, sin porcentajes, sin emojis, sin comillas, sin signos de exclamación. "
       . "Responde JSON: {\"f\":\"...\"}";
    $o = uopr_gem($q);
    $f = is_array($o) && isset($o['f']) ? trim(wp_strip_all_tags((string) $o['f']), " \"'") : '';
    if ($f === '' || mb_strlen($f) > 60 || preg_match('/\d+\s*%|\$|mxn|pesos/i', $f)) { return ''; }
    return uofi_acentos($f);
}

/* AliExpress que vino del Navegador de casa: precio real en MXN por la API. */
function uofi_ali_id($pid) {
    foreach (array('_uopm_product_url_orig', 'rehub_offer_product_url', '_uopm_product_url_aff') as $k) {
        $u = rawurldecode((string) get_post_meta($pid, $k, true));
        if (preg_match('~/item/(\d{8,})\.html~', $u, $m)) { return $m[1]; }
        if (preg_match('~productId[=:](\d{8,})~i', $u, $m)) { return $m[1]; }
    }
    /* Enlace corto (s.click / a.aliexpress): se siguen las redirecciones hasta ver el /item/<id>. */
    foreach (array('_uopm_product_url_orig', 'rehub_offer_product_url') as $k) {
        $u = (string) get_post_meta($pid, $k, true);
        if (!preg_match('~^https?://(s\.click|a)\.aliexpress\.~i', $u)) { continue; }
        for ($i = 0; $i < 5 && $u !== ''; $i++) {
            $r = wp_remote_get($u, array('redirection' => 0, 'timeout' => 8, 'user-agent' => 'Mozilla/5.0'));
            if (is_wp_error($r)) { break; }
            $loc = (string) wp_remote_retrieve_header($r, 'location');
            if ($loc === '') { $b = (string) wp_remote_retrieve_body($r); if (preg_match('~/item/(\d{8,})\.html~', $b, $m)) { update_post_meta($pid, '_uofi_ali_id', $m[1]); return $m[1]; } break; }
            $d = rawurldecode($loc);
            if (preg_match('~/item/(\d{8,})\.html~', $d, $m) || preg_match('~productId[=:](\d{8,})~i', $d, $m)) { update_post_meta($pid, '_uofi_ali_id', $m[1]); return $m[1]; }
            $u = $loc;
        }
    }
    return '';
}
function uofi_ali_api($id) {
    if ($id === '' || !class_exists('UOPM_Aliexpress_Adapter')) { return null; }
    try { $ad = new UOPM_Aliexpress_Adapter(); $x = (array) $ad->get_products(array($id)); } catch (Throwable $z) { return null; }
    return !empty($x[0]) ? (array) $x[0] : null;
}
function uofi_num_de($a, $keys) {
    foreach ($keys as $k) {
        if (isset($a[$k]) && is_numeric(str_replace(',', '', (string) $a[$k])) && (float) str_replace(',', '', (string) $a[$k]) > 0) {
            return (float) str_replace(',', '', (string) $a[$k]);
        }
    }
    return 0.0;
}
function uofi_ali_verifica($pid, $simula = false) {
    $res = array('id' => $pid, 'ali' => '', 'antes' => array(get_post_meta($pid, 'rehub_offer_product_price', true), get_post_meta($pid, 'rehub_offer_product_price_old', true)));
    $aid = uofi_ali_id($pid);
    $res['ali'] = $aid;
    $a = uofi_ali_api($aid);
    $res['api'] = $a ? array_intersect_key($a, array_flip(array('price', 'sale_price', 'orig_price', 'original_price', 'list_price', 'currency', 'target_sale_price', 'target_original_price', 'target_sale_price_currency'))) : null;
    $cur = $a ? strtoupper((string) ($a['currency'] ?? ($a['target_sale_price_currency'] ?? 'MXN'))) : '';
    $p = $a ? uofi_num_de($a, array('target_sale_price', 'sale_price', 'price')) : 0;
    $o = $a ? uofi_num_de($a, array('target_original_price', 'original_price', 'orig_price', 'list_price')) : 0;
    if (!$a || $p <= 0 || ($cur !== '' && $cur !== 'MXN')) {
        $res['accion'] = 'borrador (la API no confirma precio en pesos)';
        if (!$simula) {
            wp_update_post(array('ID' => $pid, 'post_status' => 'draft'));
            update_post_meta($pid, '_uofi_ali', 'borrador ' . current_time('mysql') . ' sin precio MXN de la API');
        }
        return $res;
    }
    $antes = (float) preg_replace('/[^0-9.]/', '', str_replace(',', '', (string) $res['antes'][0]));
    if ($antes > 0 && abs($antes - $p) / $p <= 0.12) {
        /* El lector leyo pesos (coincide con la API): se queda como esta, con su precio anterior. */
        $res['accion'] = 'coincide con la API (pesos), sin cambios';
        if (!$simula) { update_post_meta($pid, '_uofi_ali', 'ok ' . current_time('mysql') . ' coincide ' . $p . ' MXN'); }
        return $res;
    }
    $res['accion'] = 'precio MXN de la API';
    if (!$simula) {
        update_post_meta($pid, 'rehub_offer_product_price', uofi_con_signo($p));
        update_post_meta($pid, 'rehub_main_product_price', $p);
        if ($o > $p && $o <= $p * 3) {
            update_post_meta($pid, 'rehub_offer_product_price_old', uofi_con_signo($o));
        } else {
            delete_post_meta($pid, 'rehub_offer_product_price_old'); /* descuento exagerado o sin dato: sin precio tachado */
        }
        update_post_meta($pid, '_uofi_ali', 'ok ' . current_time('mysql') . ' ' . $p . '/' . $o . ' MXN');
    }
    $res['nuevo'] = array($p, $o);
    return $res;
}
function uofi_es_ali_navegador($pid) {
    $src = (string) get_post_meta($pid, '_uopm_ext_source', true);
    if (stripos($src, 'navegador') === false) { return false; }
    $t = wp_get_post_terms($pid, 'dealstore', array('fields' => 'slugs'));
    if (!is_wp_error($t) && in_array('aliexpress', array_map('strtolower', (array) $t), true)) { return true; }
    return uofi_ali_id($pid) !== '' && stripos((string) get_post_meta($pid, '_uopm_product_url_orig', true), 'aliexpress') !== false;
}

/* Deja la ficha como las manuales. $frase=true pide la frase a Gemini si falta. */
function uofi_igualar($pid, $frase = true) {
    if (get_option('uofi_off') || !uofi_es_oferta($pid)) { return 'no-oferta'; }
    $hecho = array();
    foreach (array('rehub_offer_product_price', 'rehub_offer_product_price_old') as $k) {
        $v = (string) get_post_meta($pid, $k, true);
        $n = uofi_con_signo($v);
        if ($n !== $v) { update_post_meta($pid, $k, $n); $hecho[] = $k; }
    }
    $fijos = array('rehub_offer_product_price_prefix' => '1', 'rehub_offer_product_price_old_prefix' => '1',
        'rehub_offer_verify_label' => 'Verificado', 'rehub_post_fields' => 'rehub_framework_post_type');
    foreach ($fijos as $k => $v) {
        if ((string) get_post_meta($pid, $k, true) === '') { update_post_meta($pid, $k, $v); $hecho[] = $k; }
    }
    if ((string) get_post_meta($pid, 'rehub_offer_disclaimer', true) === '') { update_post_meta($pid, 'rehub_offer_disclaimer', uofi_aviso_texto()); $hecho[] = 'aviso'; }
    if ($frase && trim((string) get_post_meta($pid, '_notice_custom', true)) === '' && !get_post_meta($pid, '_uofi_sinfrase', true)) {
        $f = uofi_frase($pid);
        if ($f !== '') { update_post_meta($pid, '_notice_custom', $f); update_post_meta($pid, '_uofi_frase', 1); $hecho[] = 'frase'; }
        else { update_post_meta($pid, '_uofi_sinfrase', time()); }
    }
    update_post_meta($pid, '_uofi', current_time('mysql'));
    return $hecho;
}

/* 2) Al publicar: al terminar la peticion (ya con todos los metadatos puestos). */
$GLOBALS['uofi_cola'] = array();
add_action('wp_after_insert_post', function ($pid, $post, $update, $antes) {
    if (get_option('uofi_off') || !$post || $post->post_type !== 'post' || $post->post_status !== 'publish') { return; }
    if ($antes && $antes->post_status === 'publish') { return; }
    $GLOBALS['uofi_cola'][$pid] = 1;
}, 50, 4);
add_action('shutdown', function () {
    if (empty($GLOBALS['uofi_cola'])) { return; }
    foreach (array_keys($GLOBALS['uofi_cola']) as $pid) {
        try {
            if (!get_option('uofi_ali_off') && uofi_es_ali_navegador($pid) && !get_post_meta($pid, '_uofi_ali', true)) {
                $r = uofi_ali_verifica($pid);
                if (strpos($r['accion'], 'borrador') === 0) { continue; }
                /* 11 dic (Sergio): solo productos que lleguen al envio gratis (MX$170+) y que llamen la atencion. */
                $pf = (float) preg_replace('/[^0-9.]/', '', (string) get_post_meta($pid, 'rehub_offer_product_price', true));
                $min = (float) get_option('uofi_ali_min', 170);
                $feo = function_exists('uoali2_feo') ? uoali2_feo(get_the_title($pid)) : false;
                if (($pf > 0 && $pf < $min) || $feo) {
                    wp_update_post(array('ID' => $pid, 'post_status' => 'draft'));
                    update_post_meta($pid, '_uofi_ali', 'borrador ' . current_time('mysql') . ($feo ? ' producto poco atractivo' : ' menos de ' . $min . ' MXN: sin envio gratis'));
                    continue;
                }
            }
            uofi_igualar($pid, true);
        } catch (Throwable $e) { update_option('uofi_ult_error', $e->getMessage() . ' · ' . $pid, false); }
    }
}, 5);

/* 3) Relleno de las ya publicadas: metadatos al instante (op=lote) y frases poco a poco en la cola de 15 min. */
add_action('uofab_ev_cola', function () {
    if (get_option('uofi_off')) { return; }
    $ids = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 6, 'fields' => 'ids',
        'orderby' => 'date', 'order' => 'DESC', 'date_query' => array(array('after' => '45 days ago')),
        'meta_query' => array('relation' => 'AND',
            array('key' => '_notice_custom', 'compare' => 'NOT EXISTS'),
            array('key' => '_uofi_sinfrase', 'compare' => 'NOT EXISTS'),
            array('key' => 'rehub_offer_product_url', 'compare' => 'EXISTS'))));
    foreach ($ids as $pid) { uofi_igualar($pid, true); }
    update_option('uofi_ult_cola', current_time('mysql') . ' · ' . count($ids), false);
}, 95);

/* 4) Logo de la tienda en las fichas. */
function uofi_logo_de($pid) {
    $t = wp_get_post_terms($pid, 'dealstore');
    if (is_wp_error($t) || empty($t)) { return null; }
    $t = $t[0];
    $img = '';
    foreach (array('brandimage', 'brand_image', 'store_logo', 'thumbnail_id') as $k) {
        $v = get_term_meta($t->term_id, $k, true);
        if ($v) { $img = is_numeric($v) ? (string) wp_get_attachment_image_url((int) $v, 'medium') : (string) $v; if ($img !== '') { break; } }
    }
    return array('n' => $t->name, 'i' => $img);
}
function uofi_logos_ajax() {
    $us = isset($_POST['u']) ? (array) $_POST['u'] : array();
    $out = array();
    foreach (array_slice($us, 0, 40) as $u) {
        $u = esc_url_raw((string) wp_unslash($u));
        if ($u === '') { continue; }
        $ck = 'uofi_l_' . md5($u);
        $r = get_transient($ck);
        if ($r === false) {
            $pid = url_to_postid($u);
            $r = $pid ? uofi_logo_de($pid) : null;
            set_transient($ck, $r ? $r : 0, DAY_IN_SECONDS);
        }
        if ($r) { $out[$u] = $r; }
    }
    wp_send_json($out);
}
add_action('wp_ajax_uofi_logos', 'uofi_logos_ajax');
add_action('wp_ajax_nopriv_uofi_logos', 'uofi_logos_ajax');

/* Pagina del articulo: insignia "Verificado" limpia y logo de la tienda en "Disponible en" (no el "#"). */
add_action('wp_footer', function () {
    if (get_option('uofi_off') || is_admin() || !is_singular('post')) { return; }
    $lg = uofi_logo_de(get_queried_object_id());
    ?>
<style>
.uo-verif{display:inline-flex!important;align-items:center;gap:6px;background:#e8f7ee;color:#18864b!important;border:1px solid #bfe8cf;border-radius:999px;padding:3px 12px 3px 5px!important;font-size:13px!important;font-weight:600;line-height:1.4;width:auto!important}
.uo-verif svg{width:18px!important;height:18px!important;flex:0 0 18px;margin:0!important}
.uo-avail .uofi-tienda img{max-height:22px;width:auto;vertical-align:middle}
</style>
<script>
(function(){var LG=<?php echo wp_json_encode($lg); ?>;
var OK='<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#1fa463"/><path d="M7 12.4l3.2 3.2L17.2 8.6" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
function go(){document.querySelectorAll('.uo-verif svg').forEach(function(s){if(s.getAttribute('data-uofi'))return;var t=document.createElement('span');t.innerHTML=OK;var n=t.firstChild;n.setAttribute('data-uofi','1');s.parentNode.replaceChild(n,s);});
if(LG&&LG.i){document.querySelectorAll('.uo-avail a').forEach(function(a){if(a.querySelector('img')||a.getAttribute('data-uofi'))return;a.setAttribute('data-uofi','1');a.textContent='';var sp=document.createElement('span');sp.className='uofi-tienda';var im=document.createElement('img');im.src=LG.i;im.alt=LG.n;sp.appendChild(im);a.appendChild(sp);var p=a.previousSibling;if(p&&p.nodeType===3){p.textContent=p.textContent.replace(/#\s*$/,'');}});
document.querySelectorAll('.uo-avail').forEach(function(d){d.childNodes.forEach(function(n){if(n.nodeType===3&&/#/.test(n.textContent))n.textContent=n.textContent.replace(/#/g,'');});var h=d.querySelector('i.rhi-hashtag, .rhi-hashtag');if(h)h.style.display='none';});}}
if(document.readyState!=='loading')go();else document.addEventListener('DOMContentLoaded',go);
})();
</script>
    <?php
}, 98);

add_action('wp_footer', function () {
    if (get_option('uofi_off') || get_option('uofi_logo_off') || is_admin()) { return; }
    $aj = esc_url(admin_url('admin-ajax.php'));
    ?>
<style>.uofi-logo{display:inline-flex;align-items:center;height:20px;margin:0 8px 5px 0;float:left;line-height:20px}.uofi-logo img{max-height:18px;max-width:80px;width:auto;object-fit:contain}.uofi-logo span{font-size:12px;color:#666}</style>
<script>
(function(){var AJ=<?php echo wp_json_encode($aj); ?>,hecho=new WeakSet(),pend=0;
function enlace(c){var d=c.querySelector('[data-uo-href]');if(d)return d.getAttribute('data-uo-href');var a=c.querySelector('h2 a,h3 a');return a?a.href:'';}
function tarjetas(){var r=[];document.querySelectorAll('.priced_block').forEach(function(pb){var c=pb.closest('.rh_offer_list,article,.news-community,.col_item');if(!c||hecho.has(c)||c.querySelector('.uofi-logo'))return;if(c.closest('.single_post_hero, .rh-post-wrapper .single_priced_block'))return;var u=enlace(c);if(!u||u.indexOf(location.host)<0)return;hecho.add(c);r.push([c,pb,u]);});return r;}
function poner(){var t=tarjetas();if(!t.length)return;var us=[];t.forEach(function(x){if(us.indexOf(x[2])<0)us.push(x[2]);});var fd=new FormData();fd.append('action','uofi_logos');us.forEach(function(u){fd.append('u[]',u);});
fetch(AJ,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(m){t.forEach(function(x){var g=m[x[2]];if(!g)return;var s=document.createElement('span');s.className='uofi-logo';s.title=g.n;if(g.i){var im=document.createElement('img');im.src=g.i;im.alt=g.n;im.loading='lazy';s.appendChild(im);}else{var sp=document.createElement('span');sp.textContent=g.n;s.appendChild(sp);}
var lab=x[0].querySelector('.rh-label-string');var st=x[0].querySelector('.more-from-store-a');if(st){st.style.display='none';}
if(lab&&lab.parentNode){lab.parentNode.insertBefore(s,lab.nextSibling);}else{x[1].parentNode.insertBefore(s,x[1].nextSibling);}});}).catch(function(){});}
function luego(){clearTimeout(pend);pend=setTimeout(poner,300);}
if(document.readyState!=='loading')poner();else document.addEventListener('DOMContentLoaded',poner);
try{new MutationObserver(luego).observe(document.body,{childList:true,subtree:true});}catch(e){}
})();
</script>
    <?php
}, 99);

/* 5) Operaciones de mantenimiento (solo administradores). */
add_action('wp_ajax_uofi', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $op = isset($_GET['op']) ? sanitize_key($_GET['op']) : 'estado';
    if ($op === 'uno') { $id = (int) ($_GET['id'] ?? 0); wp_send_json(array('ok' => true, 'id' => $id, 'hecho' => uofi_igualar($id, true))); }
    if ($op === 'ali') { $id = (int) ($_GET['id'] ?? 0); wp_send_json(uofi_ali_verifica($id, !empty($_GET['simula']))); }
    if ($op === 'logo') { $id = (int) ($_GET['id'] ?? 0); wp_send_json(uofi_logo_de($id)); }
    if ($op === 'lote') {
        $n = max(1, min(400, (int) ($_GET['n'] ?? 200)));
        $ids = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $n, 'fields' => 'ids',
            'orderby' => 'date', 'order' => 'DESC',
            'meta_query' => array('relation' => 'AND', array('key' => '_uofi', 'compare' => 'NOT EXISTS'), array('key' => 'rehub_offer_product_url', 'compare' => 'EXISTS'))));
        $c = 0;
        foreach ($ids as $pid) { uofi_igualar($pid, false); $c++; }
        wp_send_json(array('ok' => true, 'procesados' => $c));
    }
    if ($op === 'monitor') {
        /* Diagnostico de solo lectura del monitor /ofertas/: cuanto historial entra y de que tiendas. */
        global $wpdb; $p = $wpdb->prefix; $o = array();
        $o['log_por_dia'] = $wpdb->get_results("SELECT DATE(checked_at) d, SUM(asin LIKE 'ali\\_%') ali, SUM(asin NOT LIKE 'ali\\_%') otros FROM {$p}uopm_price_log WHERE checked_at >= DATE_SUB(NOW(), INTERVAL 10 DAY) GROUP BY DATE(checked_at) ORDER BY d DESC", ARRAY_A);
        $o['vigilados'] = $wpdb->get_results("SELECT IF(asin LIKE 'ali\\_%','aliexpress','amazon') t, COUNT(*) n, SUM(active=1) activos, SUM(last_checked_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)) hoy FROM {$p}uopm_tracked_asins GROUP BY t", ARRAY_A);
        if (!empty($_GET['pesado'])) $o['con_5_muestras_90d'] = $wpdb->get_var("SELECT COUNT(*) FROM (SELECT asin FROM {$p}uopm_price_log WHERE checked_at >= DATE_SUB(NOW(), INTERVAL 90 DAY) GROUP BY asin HAVING COUNT(*) >= 5) x");
        $o['watch'] = $wpdb->get_row("SELECT COUNT(*) n, MAX(updated_at) ult FROM {$p}uopm_price_watch", ARRAY_A);
        if (!empty($_GET['pesado'])) $o['hist_fuentes'] = $wpdb->get_results("SELECT fuente, COUNT(*) n, MAX(visto_en) ult FROM {$p}uopm_precio_hist WHERE visto_en >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY fuente ORDER BY n DESC LIMIT 15", ARRAY_A);
        if (!empty($_GET['pesado'])) $o['awin_por_fuente'] = $wpdb->get_results("SELECT LEFT(merchant_name,30) m, COUNT(*) n FROM {$p}uopm_awin_products GROUP BY m ORDER BY n DESC LIMIT 12", ARRAY_A);
        $o['ext_casa_7d'] = $wpdb->get_results("SELECT store, COUNT(*) n FROM {$p}uopm_ext_deals WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY store ORDER BY n DESC LIMIT 15", ARRAY_A);
        $o['err'] = $wpdb->last_error;
        wp_send_json($o);
    }
    if ($op === 'navcfg') {
        /* Ajustes del Navegador de casa (snippet 585): espacio entre publicaciones, lote por vuelta, horas de vigencia, tope. */
        $v = get_option('uofc_cfg'); $v = is_array($v) ? $v : array();
        foreach (array('espacio' => array(1, 120), 'lote' => array(1, 6), 'horas' => array(1, 96), 'tope' => array(1, 400)) as $k => $lim) {
            if (isset($_GET[$k])) { $v[$k] = max($lim[0], min($lim[1], (int) $_GET[$k])); }
        }
        update_option('uofc_cfg', $v, false);
        wp_send_json(array('ok' => true, 'uofc_cfg' => function_exists('uofc_cfg') ? uofc_cfg() : $v));
    }
    if ($op === 'tiendas') {
        /* Publicaciones por tienda: todas, y las que llegaron por el Navegador de casa (canales) en los ultimos N dias. */
        global $wpdb;
        $d = max(1, min(365, (int) ($_GET['dias'] ?? 30)));
        $q = "SELECT t.name AS tienda, COUNT(DISTINCT p.ID) AS n, SUM(CASE WHEN s.meta_value LIKE '%%Navegador%%' THEN 1 ELSE 0 END) AS nav
              FROM {$wpdb->posts} p
              JOIN {$wpdb->term_relationships} r ON r.object_id=p.ID
              JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id=r.term_taxonomy_id AND x.taxonomy='dealstore'
              JOIN {$wpdb->terms} t ON t.term_id=x.term_id
              LEFT JOIN {$wpdb->postmeta} s ON s.post_id=p.ID AND s.meta_key='_uopm_ext_source'
              WHERE p.post_type='post' AND p.post_status='publish' AND p.post_date >= DATE_SUB(NOW(), INTERVAL %d DAY)
              GROUP BY t.name ORDER BY n DESC";
        $rows = $wpdb->get_results($wpdb->prepare($q, $d), ARRAY_A);
        $hoy = $wpdb->get_results("SELECT t.name AS tienda, COUNT(DISTINCT p.ID) AS n FROM {$wpdb->posts} p JOIN {$wpdb->term_relationships} r ON r.object_id=p.ID JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id=r.term_taxonomy_id AND x.taxonomy='dealstore' JOIN {$wpdb->terms} t ON t.term_id=x.term_id WHERE p.post_type='post' AND p.post_status='publish' AND p.post_date >= CURDATE() GROUP BY t.name ORDER BY n DESC", ARRAY_A);
        wp_send_json(array('ok' => true, 'dias' => $d, 'por_tienda' => $rows, 'hoy' => $hoy));
    }
    if ($op === 'aviso_fix') {
        global $wpdb;
        delete_option('uofi_aviso');
        $bien = uofi_aviso_texto();
        $ids = $wpdb->get_col("SELECT d.post_id FROM {$wpdb->postmeta} d JOIN {$wpdb->postmeta} f ON f.post_id=d.post_id AND f.meta_key='_uofi' LEFT JOIN {$wpdb->postmeta} s ON s.post_id=d.post_id AND s.meta_key='_uog_patrocinado' AND s.meta_value<>'' AND s.meta_value<>'0' WHERE d.meta_key='rehub_offer_disclaimer' AND (d.meta_value LIKE '%patrocinad%' OR d.meta_value='Al hacer clic o comprar podríamos recibir una comisión por ser afiliados de la tienda.' OR d.meta_value='') AND s.meta_id IS NULL");
        foreach ($ids as $pid) { update_post_meta((int) $pid, 'rehub_offer_disclaimer', $bien); }
        wp_send_json(array('ok' => true, 'corregidos' => count($ids), 'aviso' => wp_strip_all_tags($bien)));
    }
    if ($op === 'acentos_fix') {
        /* Frases verdes ya guardadas en publicaciones automaticas: se corrigen los acentos que falten. */
        global $wpdb;
        $rows = $wpdb->get_results("SELECT n.post_id, n.meta_value FROM {$wpdb->postmeta} n JOIN {$wpdb->postmeta} m ON m.post_id=n.post_id AND m.meta_key='_uofi' JOIN {$wpdb->posts} p ON p.ID=n.post_id AND p.post_author=1 WHERE n.meta_key='_notice_custom' AND n.meta_value<>''");
        $o = array();
        foreach ($rows as $r) { $x = uofi_acentos($r->meta_value); if ($x !== $r->meta_value) { update_post_meta((int) $r->post_id, '_notice_custom', $x); $o[$r->post_id] = $x; } }
        wp_send_json(array('ok' => true, 'corregidas' => count($o), 'ej' => array_slice($o, 0, 12, true)));
    }
    if ($op === 'frases') {
        $n = max(1, min(10, (int) ($_GET['n'] ?? 5)));
        $ids = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $n, 'fields' => 'ids', 'orderby' => 'date', 'order' => 'DESC',
            'meta_query' => array('relation' => 'AND', array('key' => '_notice_custom', 'compare' => 'NOT EXISTS'), array('key' => '_uofi_sinfrase', 'compare' => 'NOT EXISTS'), array('key' => 'rehub_offer_product_url', 'compare' => 'EXISTS'))));
        $o = array();
        foreach ($ids as $pid) { uofi_igualar($pid, true); $o[$pid] = get_post_meta($pid, '_notice_custom', true); }
        wp_send_json(array('ok' => true, 'frases' => $o));
    }
    if ($op === 'alis') {
        global $wpdb;
        $ids = $wpdb->get_col("SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id=p.ID AND m.meta_key='_uopm_ext_source' AND m.meta_value LIKE '%Navegador%' WHERE p.post_type='post' AND p.post_status='publish' ORDER BY p.ID DESC LIMIT 200");
        $o = array();
        foreach ($ids as $pid) { if (uofi_es_ali_navegador((int) $pid)) { $o[] = (int) $pid; } }
        wp_send_json(array('ok' => true, 'ali_navegador' => $o));
    }
    global $wpdb;
    $sin = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} u ON u.post_id=p.ID AND u.meta_key='rehub_offer_product_url' LEFT JOIN {$wpdb->postmeta} f ON f.post_id=p.ID AND f.meta_key='_uofi' WHERE p.post_type='post' AND p.post_status='publish' AND f.meta_id IS NULL");
    wp_send_json(array('ok' => true, 'sin_igualar' => $sin, 'ult_cola' => get_option('uofi_ult_cola'), 'ult_error' => get_option('uofi_ult_error'), 'off' => (bool) get_option('uofi_off')));
});
