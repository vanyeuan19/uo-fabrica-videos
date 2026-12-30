/* UO-LATERAL 1.0.1 (28 dic 2026). Sergio: «Arregla el diseño de estas partes y sus funcionalidades también».
 * Cambia la columna vieja del tema (publicaciones y comentarios en lista verde, «Las Ofertas del Día» con reloj inventado y el botón de avisos apagado)
 * por bloques propios con el diseño nuevo. No borra los widgets: con la opción uola_off=1 vuelve todo como estaba. */
if (!defined('ABSPATH')) { return; }
function uola_on() { return !is_admin() && !get_option('uola_off') && !(defined('REST_REQUEST') && REST_REQUEST) && !wp_doing_ajax() && !wp_doing_cron() && !is_customize_preview(); }
add_action('widgets_init', function () { wp_register_sidebar_widget('uola-1', 'UltraOfertas: columna', 'uola_pinta', array('classname' => 'uola-w')); }, 99);
add_filter('sidebars_widgets', function ($s) { if (is_array($s) && did_action('wp') && uola_on()) { foreach (array('rhsidebar', 'rhcustomsidebar') as $k) { if (!empty($s[$k])) { $s[$k] = array('uola-1'); } } } return $s; }, 99);
function uola_num($v) { $v = preg_replace('/[^0-9.]/', '', str_replace(',', '', (string) $v)); return $v === '' ? 0 : (float) $v; }
function uola_lista($modo) {
    $a = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 24, 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'meta_query' => array('p' => array('key' => 'rehub_offer_product_price', 'compare' => 'EXISTS')));
    if ($modo === 'visto') { $a['date_query'] = array(array('after' => '14 days ago')); $a['meta_query']['v'] = array('key' => 'rehub_views_day', 'type' => 'NUMERIC', 'compare' => '>', 'value' => 0); $a['orderby'] = array('v' => 'DESC'); }
    $o = array(); $hoy = current_time('j-n');
    foreach (get_posts($a) as $p) {
        if ((string) get_post_meta($p->ID, 're_post_expired', true) === '1') { continue; }
        if ($modo === 'visto') { $d = get_post_meta($p->ID, '_rehub_views_date', true); if (is_array($d) && isset($d['day'], $d['mon']) && ((int) $d['day']) . '-' . ((int) $d['mon']) !== $hoy) { continue; } }
        $pr = uola_num(get_post_meta($p->ID, 'rehub_offer_product_price', true)); $i = get_the_post_thumbnail_url($p->ID, 'thumbnail'); if ($pr <= 0 || !$i) { continue; }
        $an = uola_num(get_post_meta($p->ID, 'rehub_offer_product_price_old', true)); $t = wp_get_post_terms($p->ID, 'dealstore', array('fields' => 'names')); $t = is_array($t) && $t ? html_entity_decode($t[0], ENT_QUOTES, 'UTF-8') : ''; if (strpos($t, 'UltraOfertas') === 0) { $t = ''; }
        $o[] = array('id' => $p->ID, 'u' => get_permalink($p), 't' => html_entity_decode(get_the_title($p), ENT_QUOTES, 'UTF-8'), 'i' => $i, 'p' => $pr, 'a' => $an > $pr ? $an : 0, 's' => $t, 'h' => (int) get_post_time('U', true, $p));
        if (count($o) >= 12) { break; }
    }
    return $o;
}
function uola_datos() {
    $d = get_transient('uola_d2'); if (is_array($d)) { return $d; }
    $d = array('v' => uola_lista('visto'), 'n' => uola_lista('nuevo'), 'c' => array());
    foreach (get_comments(array('number' => 20, 'status' => 'approve', 'type' => 'comment', 'post_type' => 'post', 'post_status' => 'publish', 'date_query' => array(array('after' => '1 year ago')))) as $c) {
        if ((int) $c->user_id < 2) { continue; } $x = trim(wp_strip_all_tags($c->comment_content)); if (mb_strlen($x) < 6) { continue; }
        $n = trim(preg_replace('/@.*/', '', (string) $c->comment_author)); $n = $n === '' ? 'Miembro' : implode(' ', array_slice(preg_split('/\s+/', $n), 0, 2)); $u = get_comment_link($c);
        $d['c'][] = array('n' => $n, 'x' => mb_strimwidth($x, 0, 120, '…'), 'u' => $u, 'f' => function_exists('uomia_on') && uomia_on() ? (string) get_avatar_url($c, array('size' => 96)) : '', 't' => html_entity_decode(get_the_title($c->comment_post_ID), ENT_QUOTES, 'UTF-8')); if (count($d['c']) >= 3) { break; }
    }
    set_transient('uola_d2', $d, 10 * MINUTE_IN_SECONDS); return $d;
}
function uola_filas($l, $n, &$ya, $hace) {
    $f = function ($v) { return '$' . number_format($v, floor($v) == $v ? 0 : 2); }; $o = ''; $k = 0;
    foreach ($l as $q) { if ($k >= $n || isset($ya[$q['id']])) { continue; } $ya[$q['id']] = 1; $k++;
        $o .= '<li><a href="' . esc_url($q['u']) . '"><img src="' . esc_url($q['i']) . '" alt="" width="68" height="68" loading="lazy" decoding="async"><span class="ulx"><span class="ult">' . esc_html($q['t']) . '</span><span class="ulp"><b>' . $f($q['p']) . '</b>' . ($q['a'] ? '<s>' . $f($q['a']) . '</s>' : '') . '</span><span class="ulm">' . esc_html($q['s']) . ($hace ? '<span data-ulh="' . $q['h'] . '"></span>' : '') . '</span></span></a></li>'; }
    return $o === '' ? '' : '<ul>' . $o . '</ul>';
}
function uola_pinta($args) {
    static $una = 0; if ($una++) { return; } $d = uola_datos(); $ya = is_singular() ? array(get_queried_object_id() => 1) : array(); $e = 'esc_html';
    echo '<style>.uola{color:#12234A;font-size:16px;line-height:1.4;display:grid;gap:18px;text-align:left}.uola section{background:#fff;border-radius:24px;padding:20px 18px;box-shadow:0 6px 22px rgba(18,35,74,.07)}.uola h2{font-size:20px!important;line-height:1.25!important;font-weight:700!important;margin:0 0 6px!important;padding:0!important;border:0!important;color:#12234A!important}.uola ul{list-style:none!important;margin:0!important;padding:0!important}.uola li{margin:0!important;padding:0!important;border:0!important;list-style:none!important}.uola li::before{display:none!important}.uola li+li{border-top:1px solid #E8EBF3!important}.uola li>a{display:flex;gap:14px;align-items:center;padding:12px 0;min-height:48px;color:#12234A!important;text-decoration:none!important}.uola img{flex:none;width:68px!important;height:68px!important;object-fit:contain;border-radius:14px;background:#fff;margin:0!important}.ulx{min-width:0;flex:1;display:block}.ult{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:15px;line-height:1.35}.ulp{display:flex;gap:8px;align-items:baseline;margin-top:4px}.uola b{font-weight:700!important}.ulp b{font-size:17px}.ulp s{color:#5C6883;font-size:14px}.ulm{display:flex;flex-wrap:wrap;gap:0 10px;color:#5C6883;font-size:13px;margin-top:1px}.uola .ulv{display:flex;align-items:center;justify-content:center;min-height:48px;border-radius:24px;background:#F3F5FA;color:#12234A!important;font-weight:600;text-decoration:none!important;margin-top:8px}.uola .ulo{flex:none;display:grid;place-items:center;width:44px;height:44px;border-radius:22px;background:#FFF0C4;font-weight:700}.uola .ulc{display:block;font-size:15px}.uola .ulq{display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;color:#5C6883;font-size:13px;margin-top:2px}.uola .uln{background:#12234A;color:#fff}.uola .uln h2{color:#fff!important}.uola .uln p{color:#D3DBEE!important;font-size:16px!important;line-height:1.45!important;margin:0 0 16px!important}.uola .uln a{display:flex;align-items:center;justify-content:center;min-height:48px;border-radius:24px;font-weight:700;text-decoration:none!important;background:#FFC72E;color:#12234A!important}.uola .uln a+a{margin-top:10px;background:rgba(255,255,255,.14);color:#fff!important}.uola a:focus-visible{outline:3px solid #2A56C6;outline-offset:2px;border-radius:14px}.widget.uola-w{background:none!important;border:0!important;padding:0!important;box-shadow:none!important;overflow:visible!important}@media(max-width:1023px){.uola{margin:24px 0 12px}}</style><div class="uola">';
    $r = uola_filas($d['v'], 4, $ya, false); if ($r) { echo '<section><h2>Lo más visto hoy</h2>' . $r . '</section>'; }
    $r = uola_filas($d['n'], 4, $ya, true); if ($r) { echo '<section><h2>Recién publicadas</h2>' . $r . '<a class="ulv" href="' . esc_url(home_url('/ofertas/')) . '">Ver todas las ofertas</a></section>'; }
    if ($d['c']) { echo '<section><h2>Lo que comenta la gente</h2><ul>'; foreach ($d['c'] as $c) { echo '<li><a href="' . esc_url($c['u']) . '"><span class="ulo" aria-hidden="true">' . (!empty($c['f']) ? '<img src="' . esc_url($c['f']) . '" alt="" loading="lazy" style="width:100%!important;height:100%!important;border-radius:50%!important;object-fit:cover">' : $e(mb_strtoupper(mb_substr($c['n'], 0, 1)))) . '</span><span class="ulx"><b>' . $e($c['n']) . '</b><span class="ulc">' . $e($c['x']) . '</span><span class="ulq">En ' . $e($c['t']) . '</span></span></a></li>'; } echo '</ul></section>'; }
    echo '<section class="uln"><h2>Que no se te pase ninguna oferta</h2><p>Algunas duran pocas horas. Recíbelas gratis en WhatsApp o Telegram, o elige qué avisos quieres del sitio.</p><a href="' . esc_url(home_url('/canales/')) . '">Ver los canales</a><a href="' . esc_url(home_url('/avisos/')) . '">Elegir mis avisos</a></section></div>';
    echo '<script>(function(){var n=Date.now()/1000;document.querySelectorAll("[data-ulh]").forEach(function(e){var m=Math.max(1,Math.round((n-e.getAttribute("data-ulh"))/60));e.textContent=m>1439?(m>2879?"Hace "+Math.floor(m/1440)+" días":"Ayer"):m>59?"Hace "+Math.floor(m/60)+" h":"Hace "+m+" min"})})()</script>';
}
