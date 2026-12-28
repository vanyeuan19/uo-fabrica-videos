/* UO-SEO · Páginas de cupones por tienda v1 (24 dic 2026, pedido de Sergio).
   La página de la tienda (/tiendasafiliadas/x/) es la principal; la de cashback (/shops/x/) la señala como canónica y la enlaza.
   Datos en uotda_datos(): cada promoción trae su fuente, el día en que se revisó y hasta cuándo se muestra. Al vencer desaparece sola.
   v2 (28 dic 2026, SEO diario): Elektra y Sephora revisadas en su propia página, Intercompras nueva, preguntas con vencimiento,
   enlaces entre páginas de cupones y las que no tienen ofertas (Huawei, Intercompras) entran al sitemap.
   'fin' = 1 cuando 'v' es la fecha que publica la tienda; si no, 'v' es sólo cuándo hay que volver a revisarla y no se enseña.
   No se inventan códigos ni descuentos. Apagar: update_option('uotda_off', 1). */
function uotda_datos() {
    return array(
        'elektra' => array('n' => 'Elektra', 'shop' => 'elektra', 'busca' => 'elektra', 'rev' => '2026-12-28', 'cash' => 1,
            'promos' => array(
                array('d' => '10 %', 't' => 'En tu primera compra con Préstamo Elektra', 'c' => 'En la app o en elektra.mx. Tope de $500. No participan algunos vendedores. Es una compra a crédito: revisa el costo total antes de aceptarla.', 'v' => '2026-12-31', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
                array('d' => '5 %', 't' => 'En tu primera compra en la app o en elektra.mx', 'c' => 'Pagando de contado, con un tope de $500. No aplica en motos ni con algunos vendedores.', 'v' => '2026-12-31', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
                array('d' => '15 %', 't' => 'En cómputo reacondicionado', 'c' => 'En equipos participantes de los vendedores laps y computecnectonic, con cualquier forma de pago. El descuento se ve en el carrito.', 'v' => '2027-01-04', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
                array('d' => 'Bono', 't' => 'Para tu siguiente compra, en línea blanca participante', 'c' => 'Sólo pagando con Préstamo Elektra, en tienda o en línea. Es una compra a crédito: revisa el costo total antes de aceptarla.', 'v' => '2027-01-04', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
            ),
            'nota' => 'En Elektra casi todos los descuentos se activan por la forma de pago o por ser tu primera compra. Los códigos para escribir son pocos.',
            'pasos' => array('Entra a tu cuenta de Elektra o crea una. El descuento de primera compra sólo cuenta una vez.', 'Agrega el producto y fíjate quién lo vende: los de otros vendedores pueden quedar fuera de la promoción.', 'Si tienes un código, escríbelo en el resumen de la compra, antes de pagar.', 'Comprueba que el total bajó. Si no bajó, revisa la forma de pago y las condiciones.'),
            'faq' => array('¿Elektra da cupón de primera compra?' => array('Sí. Hasta el 31 de diciembre de 2026 hay 5 % de contado y 10 % con Préstamo Elektra, cada uno con un tope de $500 y sus condiciones.', '2026-12-31'), '¿Por qué no me aplica el descuento?' => 'Las causas más comunes son que ya habías comprado antes, que el producto es de otro vendedor o que elegiste otra forma de pago.')),
        'huawei' => array('n' => 'Huawei', 'shop' => 'huawei', 'busca' => 'huawei', 'rev' => '2026-12-24', 'cash' => 1,
            'promos' => array(
                array('d' => 'Hasta 20 %', 't' => 'Descuento para estudiantes', 'c' => 'En la tienda oficial, con tu registro de estudiante en Destu. Aplica en productos participantes, como teléfonos, relojes, audífonos y tabletas.', 'v' => '2027-02-07', 'f' => 'https://consumer.huawei.com/mx/offer/huawei-destu/'),
                array('d' => '5 %', 't' => 'Cupón por crear tu cuenta en la tienda oficial', 'c' => 'Se ve en el resumen del pedido con tu sesión iniciada. Huawei puede cambiarlo sin aviso.', 'v' => '2027-01-15', 'f' => 'https://www.eluniversal.com.mx/descubre-y-compra/cupon-huawei-en-agosto-2026/'),
            ),
            'nota' => 'Los cupones por monto, como los de $300, $800 o $2,000, salieron en Black Friday y vencieron el 1 de diciembre de 2026. Si los ves en otra página, ya no sirven.',
            'pasos' => array('Inicia sesión en la tienda oficial de Huawei México. Sin sesión no aparecen los cupones.', 'Agrega el producto al carrito y abre el resumen del pedido.', 'Elige el cupón disponible o escribe tu código de estudiante.', 'Compara el precio final con el de Amazon y Mercado Libre: a veces ahí sale más barato sin cupón.'),
            'faq' => array('¿Cómo consigo el descuento de estudiante?' => 'Te registras en Destu como estudiante y usas el beneficio en la tienda oficial de Huawei México. Llega hasta 20 % en productos participantes.', '¿El cupón de Huawei sirve en Amazon o Mercado Libre?' => 'No. Los cupones de esta página son para la tienda oficial de Huawei México.')),
        'sephora-mexico' => array('n' => 'Sephora', 'shop' => 'sephora', 'busca' => 'sephora', 'rev' => '2026-12-28', 'cash' => 1,
            'promos' => array(
                array('d' => '10 %', 't' => 'En tu primera compra, al registrarte', 'c' => 'Compra mínima de $899 en maquillaje y cuidado de la piel seleccionados. No entran perfumes ni marcas como Chanel, Dyson o The Ordinary. Un código por compra.', 'v' => '2026-12-31', 'fin' => 1, 'f' => 'https://www.picodi.com/mx/sephora'),
                array('d' => 'Regalo', 't' => 'Neceser gratis con el código', 'cod' => 'STAR26', 'c' => 'En compras de más de $2,499. Hasta agotar existencias.', 'v' => '2027-01-08', 'f' => 'https://www.sephora.com.mx/'),
                array('d' => 'Regalo', 't' => 'Regalo sorpresa con el código', 'cod' => 'MYSTERY', 'c' => 'Sephora lo anuncia en su portada sin decir la compra mínima ni la fecha de término. Comprueba en el carrito que se agregó.', 'v' => '2027-01-08', 'f' => 'https://www.sephora.com.mx/'),
                array('d' => 'Regalo', 't' => 'Mini bolsa al comprar productos mini', 'c' => 'En compras de más de $1,899, según la portada de Sephora.', 'v' => '2027-01-08', 'f' => 'https://www.sephora.com.mx/'),
            ),
            'nota' => 'Sephora suele dar regalos o muestras en lugar de bajar el precio, y sólo acepta un código por compra. Escoge el que más te convenga.',
            'pasos' => array('Crea tu cuenta en Sephora para recibir el código de primera compra y juntar puntos de Sephora Rewards.', 'Agrega tus productos y revisa que la marca participe.', 'Escribe el código antes de pagar. Sólo se acepta uno.', 'Mira cuánto te falta para el envío gratis: el carrito te lo dice.'),
            'faq' => array('¿Puedo juntar dos códigos en Sephora?' => 'No, sólo se usa un código por compra.', '¿El cupón sirve para perfumes?' => array('El de primera compra no incluye perfumes ni varias marcas. Revisa las condiciones antes de pagar.', '2026-12-31'))),
        'intercompras' => array('n' => 'Intercompras', 'shop' => '', 'busca' => 'intercompras', 'rev' => '2026-12-28', 'cash' => 0,
            'promos' => array(
                array('d' => '$100', 't' => 'De bienvenida, al crear tu cuenta', 'c' => 'Para tu primer pedido, si es mayor a $800. Llega en el correo de confirmación, dura 15 días y se usa una sola vez. Un cupón por cliente.', 'v' => '2027-01-31', 'f' => 'https://intercompras.com/crear-cuenta'),
            ),
            'nota' => 'Es el único cupón que Intercompras explica en su propia página. No encontramos otro código con condiciones publicadas por la tienda.',
            'pasos' => array('Crea tu cuenta en Intercompras con un correo que revises: ahí llega el cupón.', 'Junta un pedido de más de $800.', 'En el último paso, antes de confirmar, escribe el código en la casilla «Ingresar cupón».', 'Comprueba que el total bajó $100.'),
            'faq' => array('¿Cuánto dura el cupón de Intercompras?' => '15 días desde que lo recibes en tu correo.', '¿Puedo comprar sin crear cuenta?' => 'Sí, Intercompras deja comprar como invitado, pero el cupón de $100 sólo se da al crear una cuenta.')),
    );
}
function uotda_hoy() { return wp_date('Y-m-d', time(), new DateTimeZone('America/Mexico_City')); }
function uotda_fecha($f) { return wp_date('j \d\e F \d\e Y', strtotime($f . ' 12:00 UTC'), new DateTimeZone('UTC')); }
function uotda_actual() { if (get_option('uotda_off') || is_admin() || !is_tax('dealstore')) { return null; } $q = get_queried_object(); $d = uotda_datos(); return ($q && isset($d[$q->slug])) ? $d[$q->slug] : null; }
function uotda_vigentes($d) { $h = uotda_hoy(); return array_values(array_filter($d['promos'], function ($p) use ($h) { return $p['v'] >= $h; })); }
function uotda_html($d) {
    $n = esc_html($d['n']); $pr = uotda_vigentes($d);
    $o = '<div class="uotda"><p class="uotda-i">' . ($pr ? 'Estos son los descuentos de ' . $n . ' que encontramos vigentes. Última revisión: ' . uotda_fecha($d['rev']) . '.' : 'Hoy no tenemos un descuento de ' . $n . ' confirmado. Cuando haya uno, saldrá aquí con sus condiciones y su fecha. Última revisión: ' . uotda_fecha($d['rev']) . '.') . '</p>';
    if ($pr) { $o .= '<h2>Cupones y descuentos de ' . $n . '</h2><ul class="uotda-l">';
        foreach ($pr as $p) { $o .= '<li><b class="uotda-d">' . esc_html($p['d']) . '</b><div><strong>' . esc_html($p['t']) . (!empty($p['cod']) ? ' <code>' . esc_html($p['cod']) . '</code>' : '') . '</strong><span>' . esc_html($p['c']) . '</span><small>' . (!empty($p['fin']) ? 'Hasta el ' . uotda_fecha($p['v']) . '. ' : '') . '<a href="' . esc_url($p['f']) . '" target="_blank" rel="nofollow noopener">De dónde sale este dato</a></small></div></li>'; }
        $o .= '</ul>'; }
    $o .= '<p>' . esc_html($d['nota']) . '</p>';
    $s = $d['shop'] !== '' ? get_page_by_path($d['shop'], OBJECT, 'cbtrkr_shop') : null; if ($s && $s->post_status === 'publish') { $cb = trim((string) get_post_meta($s->ID, '_cbtrkr_shop_cashback', true)); $o .= '<p class="uotda-c"><a class="uotda-b" href="' . esc_url(get_permalink($s)) . '">Comprar en ' . $n . ' con cashback</a>' . ($cb ? '<span>' . esc_html($cb) . '</span>' : '') . '</p>'; }
    $o .= '<h2>Cómo usar un cupón en ' . $n . '</h2><ol>'; foreach ($d['pasos'] as $x) { $o .= '<li>' . esc_html($x) . '</li>'; } $o .= '</ol>';
    $l = uotda_ofertas($d['busca']); if ($l) { $o .= '<h2>Ofertas recientes de ' . $n . '</h2><ul class="uotda-o">' . $l . '</ul>'; }
    $o .= '<h2>Preguntas frecuentes</h2>'; foreach ($d['faq'] as $q => $a) { if (is_array($a)) { if (uotda_hoy() > $a[1]) { continue; } $a = $a[0]; } if (!$pr && strpos($q, 'primera compra') !== false) { continue; } $o .= '<h3>' . esc_html($q) . '</h3><p>' . esc_html($a) . '</p>'; }
    $m = array(); foreach (uotda_datos() as $slug => $y) { if ($y['n'] === $d['n']) { continue; } $l = get_term_link($slug, 'dealstore'); if (!is_wp_error($l)) { $m[] = '<a href="' . esc_url($l) . '">Cupones de ' . esc_html($y['n']) . '</a>'; } }
    if ($m) { $o .= '<h2>Cupones de otras tiendas</h2><p>' . implode(' · ', $m) . ' · <a href="' . esc_url(home_url('/cupones/')) . '">Todos los cupones</a></p>'; }
    return $o . '<p class="uotda-n">Si compras desde nuestros enlaces podemos recibir una comisión, sin costo extra para ti. La tienda puede cambiar sus promociones: confirma el descuento en el carrito.</p></div>';
}
/* Ofertas de la marca publicadas en los últimos 30 días, sin las caducadas */
function uotda_ofertas($b) {
    $k = 'uotda_o_' . md5($b); $h = get_transient($k); if ($h !== false) { return $h; }
    global $wpdb; $h = '';
    $ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_title LIKE %s AND post_date > %s ORDER BY post_date DESC LIMIT 12", '%' . $wpdb->esc_like($b) . '%', wp_date('Y-m-d', time() - 30 * DAY_IN_SECONDS)));
    $i = 0; foreach ($ids as $id) { if (get_post_meta($id, 're_post_expired', true) === '1' || $i >= 6) { continue; } $i++; $p = get_post_meta($id, 'rehub_offer_product_price', true); $h .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . esc_html(html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8')) . '</a>' . ($p ? ' <b>' . esc_html($p) . '</b>' : '') . '</li>'; }
    set_transient($k, $h, HOUR_IN_SECONDS); return $h;
}
add_filter('term_description', function ($t, $id = 0, $tax = '') { static $ya = 0; $d = uotda_actual(); if (!$d || $ya || ($tax && $tax !== 'dealstore')) { return $t; } if (!did_action('wp_body_open')) { return $t; } $ya = 1; return uotda_html($d); }, 99, 3);
function uotda_mes() { return wp_date('F Y', time(), new DateTimeZone('America/Mexico_City')); }
add_filter('wpseo_title', function ($t) { $d = uotda_actual(); return $d && !is_paged() ? 'Cupones ' . $d['n'] . ' ' . uotda_mes() . (uotda_vigentes($d) ? ': descuentos vigentes' : ': cómo usarlos') : $t; }, 30);
add_filter('wpseo_metadesc', function ($t) { $d = uotda_actual(); if (!$d) { return $t; } $p = uotda_vigentes($d); return $p ? 'Descuentos de ' . $d['n'] . ' vigentes: ' . mb_strtolower($p[0]['d']) . ', ' . mb_strtolower(mb_substr($p[0]['t'], 0, 1)) . mb_substr($p[0]['t'], 1) . '. Condiciones, fechas y cómo usar tu cupón paso a paso.' : 'Cómo usar un cupón de ' . $d['n'] . ', qué revisar antes de pagar y las ofertas recientes que hemos publicado.'; }, 30);
add_action('wp_head', function () { if (!uotda_actual()) { return; } echo '<style>.uotda{font-size:16px;line-height:1.6}.uotda h2{font-size:21px;margin:26px 0 12px}.uotda h3{font-size:17px;margin:16px 0 4px}.uotda-l,.uotda-o{list-style:none!important;margin:0!important;padding:0!important}.uotda-l li{display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e3e6ef;border-radius:12px;padding:16px;margin:0 0 10px!important}.uotda-l li:before{display:none}.uotda-d{flex:0 0 92px;font-size:21px;line-height:1.15;color:#b4400a}.uotda-l div{display:grid;gap:4px;min-width:0}.uotda-l small{color:#555;font-size:14px}.uotda code{background:#fff3d6;border:1px dashed #c98a00;border-radius:6px;padding:1px 8px;font-size:16px;color:#3a2a00}.uotda-c{display:flex;flex-wrap:wrap;gap:12px;align-items:center}.uotda-b{background:#b4400a;color:#fff!important;border-radius:10px;padding:12px 18px;font-weight:700;text-decoration:none!important}.uotda-o li{border-bottom:1px solid #e3e6ef;padding:9px 0!important;margin:0!important}.uotda-n{font-size:14px;color:#555;margin-top:22px}@media(max-width:480px){.uotda-d{flex-basis:74px;font-size:18px}}</style>'; });
/* La página de cashback señala a la de cupones */
function uotda_de_shop() { if (get_option('uotda_off') || !is_singular('cbtrkr_shop')) { return ''; } $s = get_post_field('post_name', get_queried_object_id()); foreach (uotda_datos() as $slug => $d) { if ($s !== '' && $d['shop'] === $s) { $l = get_term_link($slug, 'dealstore'); return is_wp_error($l) ? '' : $l; } } return ''; }
add_filter('wpseo_canonical', function ($c) { $u = uotda_de_shop(); return $u ? $u : $c; }, 30);
add_filter('the_content', function ($c) { if (!in_the_loop() || !is_main_query()) { return $c; } $u = uotda_de_shop(); return $u ? $c . '<p><a href="' . esc_url($u) . '">Ver cupones y descuentos vigentes de ' . esc_html(get_the_title()) . '</a></p>' : $c; }, 30);
/* Yoast deja fuera del sitemap las tiendas sin ofertas ligadas: aquí se añaden sólo las que tienen página de cupones */
add_filter('wpseo_sitemap_dealstore_content', function ($x) {
    if (get_option('uotda_off')) { return $x; }
    foreach (uotda_datos() as $slug => $d) { $t = get_term_by('slug', $slug, 'dealstore'); if (!$t || $t->count > 0) { continue; } $l = get_term_link($t); if (!is_wp_error($l)) { $x .= '<url><loc>' . esc_url($l) . '</loc><lastmod>' . $d['rev'] . 'T12:00:00+00:00</lastmod></url>'; } }
    return $x;
});