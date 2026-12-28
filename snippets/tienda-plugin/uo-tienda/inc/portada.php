<?php
/**
 * UO Tienda · Portada (28 dic 2026): escaparate con banners 3D propios, «sigue viendo», módulos por categoría y catálogo.
 * Los banners son escenas dibujadas por nosotros con fotos recortadas de productos que están en la tienda.
 * Escotilla: uot_mod_off_portada.
 */
if (!defined('ABSPATH')) { return; }

add_action('template_redirect', function () {
    if (!function_exists('is_shop') || !is_shop() || is_search() || is_paged() || isset($_GET['clasica'])) { return; }
    if (!empty($_GET['orderby'])) { wp_safe_redirect(uot_url($_GET['orderby'] === 'date' ? 'lo-nuevo' : 'catalogo')); exit; }
    get_header(); uotp_render(); get_footer(); exit;
}, 9);

function uotp_banners() {
    return array(
        array('orden', 'hogar-y-cocina', 'Año nuevo, casa en orden', 'Organizadores y ayudas para la cocina y el baño', '#fff'),
        array('audio', 'audio', 'Súbele a la música', 'Bocinas, audífonos y karaoke', '#fff'),
        array('taller', 'herramientas-y-auto', 'Listo para el camino', 'Herramienta y accesorios para tu auto', '#1A1F3A'),
        array('belleza', 'belleza', 'Tu tocador, completo', 'Espejos con luz, brochas y cuidado', '#fff'),
        array('salir', 'deportes', 'Sal de casa', 'Lámparas solares, linternas y herramienta', '#fff'),
    );
}
function uotp_cat_url($slug) { $t = get_term_by('slug', $slug, 'product_cat'); return $t ? get_term_link($t) : uot_url('catalogo'); }

function uotp_render() {
    $cats = uot_cats_menu(); $reb = uot_rebajados(12); $ven = uot_vendidos(12); $des = uot_destacados(16); $nue = uot_prods(array('limit' => 16)); $uo = uot_ofertas_uo(12);
    $porcat = array(); foreach ($cats as $c) { $t = get_term_by('slug', $c[0], 'product_cat'); if ($t && $t->count) { $porcat[$c[0]] = uot_prods(array('category' => array($c[0]), 'limit' => 12)); } }
    ?>
<div class="ut">
  <h1 class="screen-reader-text">Tienda UltraOfertas</h1>
  <section class="ut-esc" aria-label="Destacados">
    <div class="ut-sigue" id="ut-sigue">
      <h2>Para empezar</h2>
      <div class="ut-sigue-g"><?php foreach (array_slice($des ?: $nue, 0, 4) as $p) { echo '<a href="' . esc_url($p->get_permalink()) . '"><span>' . uot_foto($p, 'woocommerce_thumbnail', false) . '</span><b>' . esc_html(uot_pesos($p->get_price())) . '</b></a>'; } ?></div>
    </div>
    <div class="ut-ban-c">
      <div class="ut-ban" id="ut-ban"><?php foreach (uotp_banners() as $i => $b) { echo '<a class="ut-b ut-b-' . esc_attr($b[0]) . '" style="color:' . esc_attr($b[4]) . '" href="' . esc_url(uotp_cat_url($b[1])) . '"><img src="' . esc_url(uot_art('ban-' . $b[0] . '.webp')) . '" width="640" height="1000" alt="" ' . ($i < 3 ? 'fetchpriority="high"' : 'loading="lazy"') . '><span><b>' . esc_html($b[2]) . '</b><em>' . esc_html($b[3]) . '</em></span></a>'; } ?></div>
      <button class="ut-fl a" type="button" aria-label="Banners anteriores" hidden><?php echo uot_icon('M15 5l-7 7 7 7', '#1A1F3A', 24); ?></button><button class="ut-fl s" type="button" aria-label="Más banners"><?php echo uot_icon('M9 5l7 7-7 7', '#1A1F3A', 24); ?></button>
    </div>
    <div class="ut-tiras"><?php $k = 0; foreach ($porcat as $s => $ps) { if (!$ps || $k > 5) { continue; } $p = $ps[min($k % 3, count($ps) - 1)]; $n = ''; foreach ($cats as $c) { if ($c[0] === $s) { $n = $c[1]; } } $k++; echo '<a href="' . esc_url(uotp_cat_url($s)) . '"><b>' . esc_html($n) . '</b><span>' . uot_foto($p) . '</span></a>'; } ?></div>
  </section>

  <nav class="ut-cats" aria-label="Categorías"><?php foreach ($cats as $c) { if (empty($porcat[$c[0]])) { continue; } echo '<a href="' . esc_url(uotp_cat_url($c[0])) . '">' . uot_icon($c[2], 'currentColor', 26) . '<span>' . esc_html($c[1]) . '</span></a>'; } ?></nav>

  <?php
    if ($reb) { echo uot_fila('Bajaron de precio', $reb, uot_url('ofertas-del-dia'), 'Comparado con el precio que tenían aquí mismo.', 'ofertas'); }
    if ($ven) { echo uot_fila('Lo que más se vende', $ven, uot_url('mas-vendidos')); }
    echo uot_fila('Recién llegados', array_slice($nue, 0, 12), uot_url('lo-nuevo'));
  ?>

  <?php $g = array(array('hogar-y-cocina', 'Para la cocina de diario'), array('audio', 'Sonido para llevar'), array('belleza', 'Para arreglarte'), array('herramientas-y-auto', 'En la cajuela'));
    echo '<section class="ut-mods">'; foreach ($g as $q) { $ps = array_slice($porcat[$q[0]] ?? array(), 4, 4); if (count($ps) < 4) { $ps = array_slice($porcat[$q[0]] ?? array(), 0, 4); } if (count($ps) < 4) { continue; } echo '<div class="ut-mod"><h2>' . esc_html($q[1]) . '</h2><div>'; foreach ($ps as $p) { echo '<a href="' . esc_url($p->get_permalink()) . '"><span>' . uot_foto($p) . '</span><em>' . esc_html($p->get_name()) . '</em></a>'; } echo '</div><a class="ut-link" href="' . esc_url(uotp_cat_url($q[0])) . '">Ver la categoría</a></div>'; } echo '</section>'; ?>

  <a class="ut-ancho" href="<?php echo esc_url(uot_url('lo-nuevo')); ?>"><img src="<?php echo esc_url(uot_art('ancho.webp')); ?>" width="1600" height="520" alt="" loading="lazy"><span><b>Todo lo que acaba de llegar</b><em>Productos con envío desde bodegas en México</em><i>Ver lo nuevo</i></span></a>

  <?php foreach (array('tecnologia', 'audio', 'hogar-y-cocina', 'mascotas', 'juguetes', 'deportes') as $s) { if (count($porcat[$s] ?? array()) < 3) { continue; } foreach ($cats as $c) { if ($c[0] === $s) { echo uot_fila($c[1], $porcat[$s], uotp_cat_url($s)); } } } ?>

  <?php if ($uo) { echo '<section class="ut-sec ut-otras"><header><div><h2>Ofertas de hoy en otras tiendas</h2><p>Las publicamos en UltraOfertas. La compra se hace en la otra tienda y podemos recibir una comisión.</p></div><a href="https://ultraofertas.mx/ofertas/">Ver todas</a></header><div class="ut-fila">'; foreach ($uo as $o) { echo uot_oferta_card($o); } echo '</div></section>'; } ?>

  <section class="ut-duo">
    <a href="<?php echo esc_url(uot_url('vende')); ?>" class="v"><b>Vende en UltraOfertas</b><em>Abre tu tienda sin mensualidad. Pagas una comisión cuando vendes.</em><i>Conoce cómo</i></a>
    <a href="<?php echo esc_url(uot_url('ayuda')); ?>" class="a"><b>¿Primera compra aquí?</b><em>Te explicamos los pasos, los envíos y qué hacer si algo sale mal.</em><i>Ir a la ayuda</i></a>
  </section>
</div>
<script>
(function(){document.querySelectorAll('.ut-fila').forEach(function(z){var w=document.createElement('div');w.className='ut-carr';z.before(w);w.append(z);var b=[-1,1].map(function(d){var k=document.createElement('button');k.type='button';k.className='ut-fl '+(d<0?'a':'s');k.setAttribute('aria-label',d<0?'Anteriores':'Más productos');k.innerHTML='<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1A1F3A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="'+(d<0?'M15 5l-7 7 7 7':'M9 5l7 7-7 7')+'"/></svg>';k.onclick=function(){z.scrollBy({left:d*z.clientWidth*.85,behavior:'smooth'})};w.append(k);return k});var f=function(){b[0].hidden=z.scrollLeft<8;b[1].hidden=z.scrollLeft+z.clientWidth>z.scrollWidth-8};z.addEventListener('scroll',f,{passive:true});addEventListener('resize',f);f()});var c=document.getElementById('ut-ban');if(c){var a=document.querySelector('.ut-fl.a'),s=document.querySelector('.ut-fl.s'),f=function(){a.hidden=c.scrollLeft<8;s.hidden=c.scrollLeft+c.clientWidth>c.scrollWidth-8;};a.onclick=function(){c.scrollBy({left:-c.clientWidth*.8,behavior:'smooth'});};s.onclick=function(){c.scrollBy({left:c.clientWidth*.8,behavior:'smooth'});};c.addEventListener('scroll',f,{passive:true});addEventListener('resize',f);f();}
try{var v=JSON.parse(localStorage.getItem('uot_vistos')||'[]').slice(0,4),x=document.getElementById('ut-sigue');if(v.length&&x){x.querySelector('h2').textContent='Sigue viendo';var g=x.querySelector('.ut-sigue-g'),r=[].slice.call(g.children);g.textContent='';v.forEach(function(p){if(!/^https:\/\/tienda\.ultraofertas\.mx\//.test(p.u))return;var l=document.createElement('a');l.href=p.u;var q=document.createElement('span'),m=new Image();m.src=p.i;m.alt=p.t;q.append(m);l.append(q);var b=document.createElement('b');b.textContent=p.p;l.append(b);g.append(l);});r.some(function(l){if(g.children.length>=4)return true;if(![].some.call(g.children,function(z){return z.href===l.href;}))g.append(l);});}}catch(e){}})();
</script>
    <?php
}

/* «Sigue viendo» vive solo en el navegador del visitante: no se manda ni se guarda en el servidor. */
add_action('woocommerce_after_single_product', function () {
    global $product; if (!$product) { return; }
    $i = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail'); if (!$i) { return; }
    $d = array('u' => $product->get_permalink(), 'i' => $i, 't' => $product->get_name(), 'p' => uot_pesos($product->get_price()));
    echo '<script>try{var p=' . wp_json_encode($d, JSON_HEX_TAG | JSON_HEX_AMP) . ',v=JSON.parse(localStorage.getItem("uot_vistos")||"[]").filter(function(x){return x.u!==p.u});v.unshift(p);localStorage.setItem("uot_vistos",JSON.stringify(v.slice(0,12)))}catch(e){}</script>';
});
