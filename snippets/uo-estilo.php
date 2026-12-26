/**
 * UO-ESTILO v0.1 (26 dic 2026) · Piel nueva de TODO el sitio, con el mismo estilo de la portada (837).
 * Sergio (26 dic, 18:20): «rediseña todo el sitio, cada entrada, cada página, cada sección, cada menú».
 * Pone la barra de arriba, el menú y el pie nuevos, y cambia el aspecto por CSS sin tocar las plantillas: siguen igual los enlaces de afiliado, comentarios, anuncios, datos SEO y formularios.
 * Opción uoes_modo: 0 apagado · 1 solo lo ven los administradores · 2 todos. Ver el diseño de siempre: ?clasico=1. La hoja de estilos es uploads/uo-estilo/sitio.css (fuente: estilo/sitio.css del repo).
 */
if (!function_exists('uoes_on')) {
function uoes_on() {
    static $r = null; if ($r !== null) { return $r; } $m = (int) get_option('uoes_modo'); $h = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if (!$m || is_admin() || is_feed() || is_embed() || isset($_GET['clasico']) || isset($_GET['elementor-preview']) || is_customize_preview() || !in_array($h, array('ultraofertas.mx', 'www.ultraofertas.mx'), true)) { return $r = false; }
    if (is_front_page() && (!function_exists('uomv_modo') || uomv_modo() !== 2)) { return $r = false; }
    return $r = $m === 2 || current_user_can('manage_options');
}
add_filter('body_class', function ($c) { if (uoes_on()) { $c[] = 'ues'; } return $c; });
add_action('wp_head', function () {
    if (!uoes_on()) { return; } $u = wp_upload_dir(); $f = $u['basedir'] . '/uo-estilo/sitio.css'; if (is_file($f)) { echo '<link rel="stylesheet" id="uo-estilo" href="' . esc_url($u['baseurl'] . '/uo-estilo/sitio.css?v=' . filemtime($f)) . '">'; }
}, 9999);
function uoes_ic($n, $z = 24) { return function_exists('uomv_ic') ? uomv_ic($n, $z) : ''; }
add_action('wp_body_open', function () {
    if (!uoes_on()) { return; } static $ya = 0; if ($ya++) { return; } $H = function ($p) { return esc_url(home_url($p)); }; $b = home_url(function_exists('uomv_modo') && uomv_modo() === 2 ? '/' : '/m/');
    $r = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'); $yo = get_current_user_id(); $sal = $yo && function_exists('uorec_saldo') ? (float) uorec_saldo($yo) : null;
    $ac = ''; if (preg_match('~^(shops|cashback|tiendas-con-cashback|mi-cashback|canjear-puntos|tarjetas-de-regalo)~', $r)) { $ac = 'cashback'; } elseif (preg_match('~^(cupones|agregar-cupon|editar-cupones)~', $r)) { $ac = 'cupones'; } elseif (is_category() || is_tax() || is_tag() || preg_match('~^(categorias|tiendas-afiliadas)~', $r)) { $ac = 'categorias'; } elseif (is_page() || strpos($r, 'blog') === 0 || strpos($r, 'miembros') === 0) { $ac = 'mas'; }
    echo '<div id="uesh"' . (is_search() || is_archive() ? ' class="b"' : '') . '><a class="lo" href="' . $H('/') . '"><img src="' . esc_url(content_url('/uploads/MediaUltraOfertas/LogosUltraOfertas/' . rawurlencode('UltraOfertas New Happy Logo-788x295.png'))) . '" alt="UltraOfertas" width="123" height="46" data-no-lazy="1"></a><button type="button" class="rd lu" id="uesl" aria-label="Buscar">' . uoes_ic('lupa', 24) . '</button><a class="sa" href="' . $H($yo ? '/mi-cashback/' : '/mi-cuenta/') . '">' . ($yo && $sal !== null ? number_format($sal) . ' puntos' : 'Entrar') . '</a><button type="button" class="rd" id="uesp" aria-label="Publicar"><i>' . uoes_ic('pub', 21) . '</i><span>Publicar</span></button><a class="rd ca" href="' . $H('/canales/') . '" aria-label="Recibir avisos de ofertas">' . uoes_ic('camp', 25) . '</a><form role="search" action="' . $H('/') . '">' . uoes_ic('lupa', 21) . '<input type="search" name="s" value="' . esc_attr(get_search_query(false)) . '" required aria-label="Buscar ofertas" placeholder="Buscar ofertas" enterkeyhint="search"></form><div id="uesn" role="navigation" aria-label="Principal">';
    foreach (array(array('inicio', 'casa', 'Inicio'), array('categorias', 'cuad', 'Explorar'), array('cashback', 'cash', 'Cashback'), array('cupones', 'cup', 'Cupones'), array('mas', 'mas', 'Más')) as $q) { echo '<a href="' . esc_url($q[0] === 'inicio' ? $b : $b . '#' . $q[0]) . '"' . ($ac === $q[0] ? ' aria-current="true"' : '') . '>' . uoes_ic($q[1], 25) . $q[2] . '</a>'; }
    echo '</div></div><dialog id="uesd" aria-label="Publicar"><div class="ce"><button type="button" aria-label="Cerrar">' . uoes_ic('x') . '</button></div><h2>Publicar</h2><p>Comparte lo que encontraste con la comunidad.</p>';
    foreach (array(array(array('pub', 'Publicar una oferta', '/add-deal/', '#CF3A12'), array('cup', 'Publicar un cupón', '/agregar-cupon/', '#1B8A5A'), array('hoja', 'Publicar en el blog', '/publica-un-blog-post/', '#2A56C6')), array(array('bolsa', 'Editar mis ofertas', '/editar-ofertas/', '#5C6883'), array('cup', 'Editar mis cupones', '/editar-cupones/', '#5C6883'), array('hoja', 'Editar mis notas del blog', '/editar-blog-posts/', '#5C6883'))) as $l) { echo '<ul>'; foreach ($l as $q) { echo '<li><a href="' . $H($q[2]) . '"><i style="--c:' . $q[3] . '">' . uoes_ic($q[0], 20) . '</i><span>' . $q[1] . '</span></a></li>'; } echo '</ul>'; }
    echo '</dialog><script data-no-optimize="1">(function(){var d=document,h=d.getElementById("uesh"),g=d.getElementById("uesd");d.getElementById("uesl").onclick=function(){h.classList.toggle("b");if(h.classList.contains("b"))h.querySelector("input").focus()};d.getElementById("uesp").onclick=function(){g.showModal()};g.querySelector(".ce button").onclick=function(){g.close()};g.onclick=function(e){if(e.target===g&&e.clientY<g.getBoundingClientRect().top)g.close()}})()</script>';
}, 0);
add_action('wp_footer', function () {
    if (!uoes_on()) { return; } echo '<div id="uesf"><p>© ' . wp_date('Y') . ' UltraOfertas México. Algunos enlaces son de afiliado: podemos ganar una comisión, sin costo extra para ti.</p>'; foreach (array('Nosotros' => '/nosotros/', 'Anunciantes' => '/anunciantes/', 'Contacto' => '/contacto/', 'Términos' => '/terminos/', 'Privacidad' => '/privacidad/', 'Cookies' => '/cookies/', 'Aviso de afiliados' => '/afiliados/') as $n => $x) { echo '<a href="' . esc_url(home_url($x)) . '">' . $n . '</a>'; } echo '</div>';
}, 1);
}
