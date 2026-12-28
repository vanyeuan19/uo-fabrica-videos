<?php
/**
 * UO Tienda · Tema estilo marketplace (encabezado, menú de categorías, pie) sobre Storefront.
 * Encabezado, pie y estilos (assets/tienda.css). Escotilla: uot_mod_off_tema.
 */
if (!defined('ABSPATH')) { return; }

function uot_cats_menu() {
    return array(
        array('tecnologia', 'Tecnología', 'M4 5h16v10H4zM2 19h20'),
        array('audio', 'Audio y bocinas', 'M6 9v6h4l5 4V5L10 9H6zM18 9a4 4 0 0 1 0 6'),
        array('hogar-y-cocina', 'Hogar y cocina', 'M3 11l9-7 9 7v9H3zM9 20v-6h6v6'),
        array('herramientas-y-auto', 'Herramientas y auto', 'M14 6a4 4 0 0 0-5 5L3 17l4 4 6-6a4 4 0 0 0 5-5l-3 3-3-3z'),
        array('belleza', 'Belleza y cuidado', 'M12 3c3 4 5 6 5 10a5 5 0 0 1-10 0c0-4 2-6 5-10z'),
        array('mascotas', 'Mascotas', 'M8 13c-2 0-4 2-4 4s2 3 4 3 3-1 4-1 2 1 4 1 4-1 4-3-2-4-4-4-3 1-4 1-2-1-4-1zM7 9a2 2 0 1 0 0-.1M17 9a2 2 0 1 0 0-.1M10 6a2 2 0 1 0 0-.1M14 6a2 2 0 1 0 0-.1'),
        array('juguetes', 'Juguetes', 'M6 12h12M12 6v12M5 5h14v14H5z'),
        array('deportes', 'Deportes', 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18'),
        array('navidad', 'Navidad', 'M12 3l5 8h-3l4 6H6l4-6H7zM12 17v4'),
    );
}
function uot_icon($d, $c = 'currentColor', $s = 26) { return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="' . $c . '" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr($d) . '"/></svg>'; }

add_action('wp_body_open', function () {
    if (get_option('uot_mod_off_tema') || !function_exists('wc_get_page_permalink')) { return; }
    $acc = wc_get_page_permalink('myaccount'); $u = wp_get_current_user(); $en = is_product_category() ? get_queried_object()->slug : sanitize_title(wp_unslash($_GET['en'] ?? ''));
    $nav = array('ofertas-del-dia' => 'Ofertas del día', 'lo-nuevo' => 'Lo nuevo', 'mas-vendidos' => 'Más vendidos', 'catalogo' => 'Todo el catálogo');
    ?>
<a class="screen-reader-text" href="#content">Ir al contenido</a>
<header class="uoh">
  <div class="uoh-1">
    <a class="uoh-logo" href="<?php echo esc_url(home_url('/')); ?>"><span class="uoh-m" aria-hidden="true">%</span><span><b>Ultra</b>Ofertas<small>Tienda</small></span></a>
    <form class="uoh-q" role="search" action="<?php echo esc_url(home_url('/')); ?>"><select name="en" aria-label="Buscar en"><option value="">Todo</option><?php foreach (uot_cats_menu() as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); if ($t && $t->count) { echo '<option value="' . esc_attr($c[0]) . '"' . selected($en, $c[0], false) . '>' . esc_html($c[1]) . '</option>'; } } ?></select><label for="uoh-s" class="screen-reader-text">Buscar productos</label><input id="uoh-s" type="search" name="s" placeholder="¿Qué estás buscando?" value="<?php echo esc_attr(get_search_query()); ?>" required><input type="hidden" name="post_type" value="product"><button aria-label="Buscar"><?php echo uot_icon('M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4', '#fff', 22); ?></button></form>
    <div class="uoh-u">
      <a href="<?php echo esc_url($acc); ?>"><small><?php echo $u->exists() ? 'Hola, ' . esc_html(wp_trim_words($u->first_name ?: $u->display_name, 1, '')) : 'Entra o regístrate'; ?></small><b>Mi cuenta</b></a>
      <a class="uoh-ped" href="<?php echo esc_url($u->exists() ? wc_get_account_endpoint_url('orders') : uot_url('rastrear-pedido')); ?>"><small>Sigue tus</small><b>Pedidos</b></a>
      <a class="uoh-c" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Carrito"><?php echo uot_icon('M3 4h2l2.4 11h11l2-8H6.2M9 20h.01M18 20h.01', '#fff', 30); echo uot_contador(); ?></a>
    </div>
  </div>
  <nav class="uoh-2" aria-label="Secciones">
    <details class="uoh-cats"><summary><?php echo uot_icon('M4 6h16M4 12h16M4 18h16', 'currentColor', 20); ?>Categorías</summary><div><?php foreach (uot_cats_menu() as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); if ($t && $t->count) { echo '<a href="' . esc_url(get_term_link($t)) . '">' . uot_icon($c[2], '#E8480C', 20) . esc_html($c[1]) . '</a>'; } } ?></div></details>
    <?php foreach ($nav as $s => $n) { echo '<a href="' . esc_url(uot_url($s)) . '"' . (is_page($s) ? ' aria-current="page"' : '') . '>' . esc_html($n) . '</a>'; } ?>
    <a href="https://ultraofertas.mx/cupones/">Cupones</a><a href="<?php echo esc_url(uot_url('vende')); ?>">Vender</a><a href="<?php echo esc_url(uot_url('ayuda')); ?>">Ayuda</a>
  </nav>
</header>
<script>document.addEventListener('click',function(e){document.querySelectorAll('.uoh-cats[open]').forEach(function(d){if(!d.contains(e.target))d.removeAttribute('open')})});</script>
    <?php
}, 5);
function uot_contador() { $n = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; return '<i class="uoh-n"' . ($n ? '' : ' hidden') . '>' . (int) $n . '</i>'; }
add_filter('woocommerce_add_to_cart_fragments', function ($f) { $f['i.uoh-n'] = uot_contador(); return $f; });

add_action('storefront_before_footer', function () {
    if (get_option('uot_mod_off_tema')) { return; }
    $g = array(
        'Comprar' => array(array('catalogo', 'Todo el catálogo'), array('ofertas-del-dia', 'Ofertas del día'), array('lo-nuevo', 'Lo nuevo'), array('mas-vendidos', 'Más vendidos')),
        'Ayuda' => array(array('ayuda', 'Centro de ayuda'), array('rastrear-pedido', 'Rastrear mi pedido'), array('envios-y-devoluciones', 'Envíos y devoluciones'), array('medios-de-pago', 'Medios de pago')),
        'UltraOfertas' => array(array('acerca', 'Acerca de'), array('vende', 'Vende con nosotros'), array('https://ultraofertas.mx/', 'Ofertas de otras tiendas'), array('https://ultraofertas.mx/canales', 'Canales de WhatsApp y Telegram')),
        'Legal' => array(array('terminos-y-condiciones', 'Términos y condiciones'), array('aviso-de-privacidad', 'Aviso de privacidad')));
    echo '<footer class="uof"><div class="uof-in">'; foreach ($g as $t => $l) { echo '<div><b>' . esc_html($t) . '</b>'; foreach ($l as $x) { echo '<a href="' . esc_url(strpos($x[0], 'http') === 0 ? $x[0] : uot_url($x[0])) . '">' . esc_html($x[1]) . '</a>'; } echo '</div>'; }
    echo '</div><p>© ' . esc_html(date('Y')) . ' UltraOfertas México. Dudas: <a href="mailto:info@ultraofertas.mx">info@ultraofertas.mx</a></p></footer>';
}, 5);
add_filter('storefront_credit_link', '__return_false');
add_filter('storefront_customizer_css', '__return_empty_string');
add_action('wp_enqueue_scripts', function () {
    if (get_option('uot_mod_off_tema')) { return; }
    wp_dequeue_style('storefront-fonts');
    wp_enqueue_style('uot', plugins_url('assets/tienda.css', dirname(__DIR__) . '/uo-tienda.php'), array(), UOT_V);
    if (is_front_page() || is_page(array_keys(uotc_vistas())) || is_product_category() || is_search()) { wp_enqueue_script('wc-add-to-cart'); wp_enqueue_script('wc-cart-fragments'); }
}, 99);
add_filter('body_class', function ($c) { $c[] = 'uot'; return array_diff($c, array('right-sidebar', 'left-sidebar')); });
add_filter('is_active_sidebar', '__return_false', 99);
