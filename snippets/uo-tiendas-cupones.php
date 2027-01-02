/* UO-SEO · Páginas de cupones por tienda v1 (24 dic 2026, pedido de Sergio).
   La página de la tienda (/tiendasafiliadas/x/) es la principal; la de cashback (/shops/x/) la señala como canónica y la enlaza.
   Datos en uotda_datos(): cada promoción trae su fuente, el día en que se revisó y hasta cuándo se muestra. Al vencer desaparece sola.
   v7 (2 ene 2027, SEO diario): Coppel con página propia, leída en su portada (rebajas con fecha; hoy no anuncia códigos); Elektra, Sephora y
   Bodega releídas; y las promociones de un banco que son sólo para una tienda («Amazon: 10 % ... Banamex») salen también en la página de
   esa tienda (apagar: uotda_v7_off = 1). 'tt', 'md' y 'h' cambian título, descripción y el subtítulo de los pasos cuando no hay códigos.
   v6 (1 ene 2027, SEO diario): Bodega Aurrera con página propia, leída en su Ayuda; 'i' = día en que empieza una promoción (antes de ese día se
   anuncia, no cuenta como vigente); las tiendas enseñan las condiciones de cada cupón y sus promociones bancarias aparte (apagar: uotda_v6_off = 1).
   v5 (31 dic 2026, SEO diario): Sephora leída en sus propios Términos y Condiciones (código PRIMERAVEZ y meses sin intereses con fecha);
   Elektra comprobada otra vez en su página.
   v4 (30 dic 2026, SEO diario): Sephora con los códigos que hoy anuncia en su portada; título y descripción de Mercado Libre, Amazon,
   Walmart y AliExpress con lo que hay hoy (apagar: uotda_g4_off = 1); y las páginas de cashback vuelven a enlazar a las ofertas y cupones
   de su tienda, enlace que se perdió con el portal nuevo (apagar: uotda_enl_off = 1).
   v3 (28 dic 2026, sí de Sergio): las demás tiendas dejan el texto de plantilla, igual en 45 páginas y con promesas que no se cumplían, y
   dicen lo que hay hoy: cuántas ofertas, qué cupones vigentes y si dan cashback. Amazon, Mercado Libre, Walmart y AliExpress conservan su
   texto debajo. Apagar sólo esto: uotda_gen_off = 1.
   v2 (28 dic 2026, SEO diario): Elektra y Sephora revisadas en su propia página, Intercompras nueva, preguntas con vencimiento,
   enlaces entre páginas de cupones y las que no tienen ofertas (Huawei, Intercompras) entran al sitemap.
   'fin' = 1 cuando 'v' es la fecha que publica la tienda; si no, 'v' es sólo cuándo hay que volver a revisarla y no se enseña.
   No se inventan códigos ni descuentos. Apagar: update_option('uotda_off', 1). */
function uotda_datos() {
    return array(
        'elektra' => array('n' => 'Elektra', 'shop' => 'elektra', 'busca' => 'elektra', 'rev' => '2027-01-02', 'cash' => 1,
            'promos' => array(
                array('d' => '10 %', 't' => 'Extra en productos participantes de smartbamboo', 'c' => 'De contado o con Préstamo Elektra, con envío a domicilio. Se ve en el carrito y no se junta con otras promociones.', 'v' => '2027-01-04', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
                array('d' => '15 %', 't' => 'En cómputo reacondicionado', 'c' => 'En equipos participantes de los vendedores laps y computecnectonic, con cualquier forma de pago. El descuento se ve en el carrito.', 'v' => '2027-01-04', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
                array('d' => 'Bono', 't' => 'Para tu siguiente compra, en línea blanca participante', 'c' => 'Sólo pagando con Préstamo Elektra, en tienda o en línea. Es una compra a crédito: revisa el costo total antes de aceptarla.', 'v' => '2027-01-04', 'fin' => 1, 'f' => 'https://www.elektra.mx/terminos-de-promociones'),
            ),
            'nota' => 'En Elektra casi todos los descuentos se activan por la forma de pago o por ser tu primera compra. Los códigos para escribir son pocos.',
            'pasos' => array('Entra a tu cuenta de Elektra o crea una. El descuento de primera compra sólo cuenta una vez.', 'Agrega el producto y fíjate quién lo vende: los de otros vendedores pueden quedar fuera de la promoción.', 'Si tienes un código, escríbelo en el resumen de la compra, antes de pagar.', 'Comprueba que el total bajó. Si no bajó, revisa la forma de pago y las condiciones.'),
            'faq' => array('¿Elektra da cupón de primera compra?' => 'En diciembre de 2026 dio 5 % de contado y 10 % con Préstamo Elektra, y las dos promociones acabaron el 31. El 2 de enero de 2027 su página todavía no publicaba la nueva; cuando lo haga, saldrá aquí con sus condiciones.', '¿Elektra tiene algún plazo sin intereses?' => array('Sí, hasta el 15 de enero de 2027. Con Préstamo Elektra, si liquidas toda la compra en 21 días naturales y vas al corriente, no pagas intereses. En línea sólo cuentan las compras con entrega a domicilio, y no todos los productos participan. Si no terminas de pagar en ese plazo, sí se cobran.', '2027-01-15'), '¿Por qué no me aplica el descuento?' => 'Las causas más comunes son que ya habías comprado antes, que el producto es de otro vendedor o que elegiste otra forma de pago.')),
        'huawei' => array('n' => 'Huawei', 'shop' => 'huawei', 'busca' => 'huawei', 'rev' => '2026-12-24', 'cash' => 1,
            'promos' => array(
                array('d' => 'Hasta 20 %', 't' => 'Descuento para estudiantes', 'c' => 'En la tienda oficial, con tu registro de estudiante en Destu. Aplica en productos participantes, como teléfonos, relojes, audífonos y tabletas.', 'v' => '2027-02-07', 'f' => 'https://consumer.huawei.com/mx/offer/huawei-destu/'),
                array('d' => '5 %', 't' => 'Cupón por crear tu cuenta en la tienda oficial', 'c' => 'Se ve en el resumen del pedido con tu sesión iniciada. Huawei puede cambiarlo sin aviso.', 'v' => '2027-01-15', 'f' => 'https://www.eluniversal.com.mx/descubre-y-compra/cupon-huawei-en-agosto-2026/'),
            ),
            'nota' => 'Los cupones por monto, como los de $300, $800 o $2,000, salieron en Black Friday y vencieron el 1 de diciembre de 2026. Si los ves en otra página, ya no sirven.',
            'pasos' => array('Inicia sesión en la tienda oficial de Huawei México. Sin sesión no aparecen los cupones.', 'Agrega el producto al carrito y abre el resumen del pedido.', 'Elige el cupón disponible o escribe tu código de estudiante.', 'Compara el precio final con el de Amazon y Mercado Libre: a veces ahí sale más barato sin cupón.'),
            'faq' => array('¿Cómo consigo el descuento de estudiante?' => 'Te registras en Destu como estudiante y usas el beneficio en la tienda oficial de Huawei México. Llega hasta 20 % en productos participantes.', '¿El cupón de Huawei sirve en Amazon o Mercado Libre?' => 'No. Los cupones de esta página son para la tienda oficial de Huawei México.')),
        'sephora-mexico' => array('n' => 'Sephora', 'shop' => 'sephora', 'busca' => 'sephora', 'rev' => '2027-01-02', 'cash' => 1,
            'promos' => array(
                array('d' => 'Regalo', 't' => 'En compras desde $899 con el código', 'cod' => 'TOP27', 'c' => 'Sephora lo anuncia en su portada sin decir cuándo termina: comprueba en el carrito que se agregó.', 'v' => '2027-01-08', 'f' => 'https://www.sephora.com.mx/'),
                array('d' => 'Regalo', 't' => 'Bolsa en compras de más de $1,599 con el código', 'cod' => 'NEWME27', 'c' => 'Sephora lo anuncia en su portada sin decir cuándo termina.', 'v' => '2027-01-08', 'f' => 'https://www.sephora.com.mx/'),
            ),
            'nota' => 'Sephora suele dar regalos o muestras en lugar de bajar el precio, y sólo acepta un código por compra. Escoge el que más te convenga.',
            'pasos' => array('Crea tu cuenta en Sephora para recibir el código de primera compra y juntar puntos de Sephora Rewards.', 'Agrega tus productos y revisa que la marca participe.', 'Escribe el código antes de pagar. Sólo se acepta uno.', 'Mira cuánto te falta para el envío gratis: el carrito te lo dice.'),
            'faq' => array('¿Sephora tiene código para la primera compra?' => 'En 2026 fue PRIMERAVEZ: 10 % en compras mayores a $899, válido hasta el 31 de diciembre de 2026. El 2 de enero sus Términos y Condiciones todavía no traían el de 2027; cuando lo publiquen, saldrá en esta página.', '¿Sephora tiene meses sin intereses?' => array('Sí, 3 o 6 meses en compras de $1,500 o más, hasta el 5 de enero de 2027, con tarjetas de crédito de Banamex, BBVA, Santander, HSBC, Nu, RappiCard, American Express y Banorte. Con PayPal, sólo en la página y la app. Lo dicen sus Términos y Condiciones.', '2027-01-05'), '¿Puedo juntar dos códigos en Sephora?' => 'No, sólo se usa un código por compra.', '¿Los cupones de Sephora sirven para perfumes?' => 'El de primera compra de 2026 no incluía perfumes ni marcas como Chanel, Dyson, The Ordinary o Shark. Revisa las condiciones de cada código antes de pagar.')),
        'bodega-aurrera' => array('n' => 'Bodega Aurrera', 'shop' => 'bodega-aurrera', 'busca' => 'bodega aurrera', 'rev' => '2027-01-02', 'cash' => 1,
            'promos' => array(
                array('d' => '12 %', 't' => 'Extra a 12 meses sin intereses con BBVA, Walmart Invex o Sam\'s Invex', 'cod' => 'BB12EX', 'c' => 'Compra mínima de $6,000 en productos participantes, sin contar el envío. Con tarjeta de crédito, menos BBVA Crea, Mi Primera Tarjeta, Negocios y Micronegocios. En la tienda en línea y la app, no en pago en tienda. Un ahorro por cliente.', 'i' => '2027-01-02', 'v' => '2027-01-07', 'fin' => 1, 'f' => 'https://www.bodegaaurrera.com.mx/ayuda/articulo/promos-bancarias-2027/ef5bfd3e2c2440aa840f6a3cf6a628b8'),
                array('d' => '8 %', 't' => 'Extra a 12 meses sin intereses con BBVA', 'cod' => 'BB8BV', 'c' => 'Compra mínima de $5,000 en productos participantes, sin contar el envío. Con tarjeta de crédito, menos Crea, Mi Primera Tarjeta, Negocios y Micronegocios. En la tienda en línea y la app; no en pago en tienda ni con otras promociones.', 'v' => '2027-01-02', 'fin' => 1, 'f' => 'https://www.bodegaaurrera.com.mx/ayuda'),
                array('d' => '$50', 't' => 'En productos Santa Clara', 'c' => 'Compra mínima de $350 en productos participantes, en la sección Tu Bodega de la app o de la página. Se ve solo en «Revisar tu pedido». Hasta dos veces por cliente o hasta que se acaben los 23,000 ahorros.', 'v' => '2027-01-31', 'fin' => 1, 'f' => 'https://www.bodegaaurrera.com.mx/ayuda/articulo/promociones-enero-2027/a83351c4bf2a47af8bcf5252f0d6c75e'),
            ),
            'nota' => 'Los códigos de Bodega Aurrera que encontramos son de bancos, para la tienda en línea y la app. Los descuentos de marcas no llevan código: se ven al revisar el pedido.',
            'pasos' => array('Inicia sesión en la app o en bodegaaurrera.com.mx. Los descuentos de súper están en la sección Tu Bodega.', 'Junta la compra mínima con productos participantes. El envío no cuenta.', 'Si es una promoción de banco, paga con esa tarjeta y elige el plazo que pide.', 'En «Revisa tu pedido», escribe el código en «Código promocional», en mayúsculas y sin espacios, y aplícalo.', 'Comprueba que el descuento salga en el desglose antes de pagar.'),
            'faq' => array('¿Los cupones de Bodega Aurrera sirven en la tienda física?' => 'Los de esta página no: sus condiciones dicen que no aplican en pago en tienda. Son para la app y la tienda en línea.', '¿Bodega Aurrera tiene meses sin intereses?' => array('Sí, en línea. Del 5 al 31 de enero de 2027 hay 3 y 6 meses desde $1,000, 9 desde $2,999, 12 desde $4,000 y 18 desde $4,999, en productos participantes y con las tarjetas de crédito que acepta. Banamex sólo entra a 6 y 9 meses. Con BBVA hay además 13 y 15 meses desde $4,000 y 20 desde $6,999; con PayPal, 3, 6 y 9 desde $1,500.', '2027-01-31'), '¿Por qué no pasa mi código de Bodega Aurrera?' => 'Lo más común es que el producto no participe, que no llegues al mínimo sin contar el envío, que tu tarjeta esté excluida o que hayas elegido otro plazo.')),
        'coppel' => array('n' => 'Coppel', 'shop' => 'coppel', 'busca' => 'coppel', 'rev' => '2027-01-02', 'cash' => 1, 'h' => 'Cómo aprovechar las rebajas de Coppel', 'tt' => 'Cupones Coppel %s: rebajas vigentes y si hay códigos', 'md' => 'Hoy Coppel no anuncia un cupón con código. Sí tiene rebajas de hasta 60 % en productos seleccionados, hasta el 10 de enero de 2027. Qué departamentos entran.',
            'promos' => array(
                array('d' => 'Hasta 60 %', 't' => 'En productos seleccionados de las rebajas', 'c' => 'Sin código. Entran, entre otros, juguetes y bicicletas, colchones, botas, línea blanca, cómputo y celulares; el porcentaje cambia por departamento.', 'v' => '2027-01-10', 'fin' => 1, 'f' => 'https://www.coppel.com/'),
            ),
            'nota' => 'El 2 de enero de 2027 la portada de Coppel anunciaba rebajas, pero ningún código. Si ves uno en otra página, comprueba en el carrito que de verdad baje el total.',
            'pasos' => array('Elige tu ciudad de entrega: Coppel la pide para enseñarte los productos disponibles, los precios y las fechas de entrega.', 'Fíjate que el producto sea de los seleccionados: no todo el departamento está rebajado.', 'Si vas a pagar con Crédito Coppel, compara el precio de contado con el total de los abonos. Cambian según el plazo y tu historial.', 'Si quieres cashback, actívalo antes de entrar a la tienda.'),
            'faq' => array('¿Coppel tiene cupones o códigos de descuento?' => 'El 2 de enero de 2027 no encontramos ninguno en su portada: sus descuentos salen ya aplicados en el precio. Si publica un código, lo pondremos aquí con sus condiciones.', '¿Qué está rebajado en Coppel y hasta cuándo?' => array('Hasta el 10 de enero de 2027, en productos seleccionados: juguetes y bicicletas, hasta 60 %; ropa infantil, hasta 50 %; colchones y botas, hasta 45 %; línea blanca, cómputo y tabletas, hasta 35 %; celulares y accesorios, hasta 30 %; consolas y videojuegos, hasta 20 %. En motos y cuatrimotos, hasta $18,000 menos.', '2027-01-10'), '¿A cuántas quincenas se paga con Crédito Coppel?' => 'Su página habla de 24, 36, 48, 60 o 72 quincenas en muebles y 24 en ropa. El plazo y el pago inicial dependen de tu margen de crédito y de tu historial.')),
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
function uotda_vigentes($d) { $h = uotda_hoy(); return array_values(array_filter($d['promos'], function ($p) use ($h) { return $p['v'] >= $h && ($p['i'] ?? '') <= $h; })); }
/* Las que empiezan en los próximos 7 días: se anuncian con su fecha, no cuentan como vigentes */
function uotda_proximas($d) { $h = uotda_hoy(); $m = wp_date('Y-m-d', time() + 7 * DAY_IN_SECONDS, new DateTimeZone('America/Mexico_City')); return array_values(array_filter($d['promos'], function ($p) use ($h, $m) { return ($p['i'] ?? '') > $h && $p['i'] <= $m; })); }
/* Lo que la lista de cupones del sitio trae de esta tienda y no está escrito aquí (lo carga cada día la tarea de cupones) */
function uotda_extra($d) {
    $c = array(); foreach ($d['promos'] as $p) { if (!empty($p['cod'])) { $c[mb_strtoupper($p['cod'])] = 1; } } $o = array();
    foreach (function_exists('uocu_lista') ? uocu_lista() : array() as $x) { if (sanitize_title($x['tienda']) === sanitize_title($d['n']) && ((string) $x['uid'])[0] !== 't' && ($x['codigo'] === '' || !isset($c[mb_strtoupper($x['codigo'])]))) { $o[] = $x; } } return $o;
}
/* Promociones de un banco que valen sólo en esta tienda: su detalle empieza con el nombre de la tienda («Amazon: 10 % ...») */
function uotda_banco($nombres) {
    $o = array(); if (get_option('uotda_v7_off')) { return $o; }
    foreach (function_exists('uocu_lista') ? uocu_lista() : array() as $x) {
        if ($x['cat'] !== 'bancos' || ((string) $x['uid'])[0] !== 'b' || !preg_match('~^([^:.]{3,30}):\s+(.+)$~us', (string) $x['detalle'], $m) || sanitize_title($m[1]) === sanitize_title($x['tienda']) || !in_array(sanitize_title($m[1]), $nombres, true)) { continue; }
        $x['titulo'] .= ' con ' . $x['tienda']; $x['detalle'] = $m[2]; $o[] = $x;
    } return $o;
}
function uotda_tx($t) { return strtr((string) $t, array('cupónes' => 'cupones', 'emitida en Mexico' => 'emitida en México', 'promociónes' => 'promociones', 'terminos' => 'términos', 'fisica' => 'física', 'fisicas' => 'físicas', ' envio' => ' envío', 'maximo' => 'máximo', 'Maximo' => 'Máximo', 'bonificaciones' => 'bonificaciones', 'Bonificaciones' => 'Bonificaciones', 'bonificacion' => 'bonificación', 'Bonificacion' => 'Bonificación', 'minima' => 'mínima', 'maxima' => 'máxima', ' dia ' => ' día ', 'FISICA' => 'física', 'Educacion' => 'Educación')); }
/* Lista con condiciones; la frase que se repite en todos se dice una sola vez, arriba */
function uotda_ul($l) {
    $f = function ($x) { return array_filter(array_map('trim', preg_split('~(?<=\\.)\\s+~u', trim(uotda_tx($x['detalle'] ?? ''))))); }; $c = null;
    if (count($l) > 2) { foreach ($l as $x) { $c = $c === null ? $f($x) : array_intersect($c, $f($x)); } } $c = $c ? array_values($c) : array();
    if ($c) { foreach ($l as &$x) { $x['detalle'] = implode(' ', array_diff($f($x), $c)); } unset($x); }
    return ($c ? '<p>En todos: ' . esc_html(implode(' ', $c)) . '</p>' : '') . '<ul class="uotda-o">' . implode('', array_map('uotda_li', $l)) . '</ul>';
}
/* Un cupón de la lista del sitio, con sus condiciones, su fecha y su código */
function uotda_li($x) { $v = substr((string) ($x['vence'] ?? ''), 0, 10); $de = trim(uotda_tx($x['detalle'] ?? '')); return '<li><strong>' . esc_html(preg_replace('~ con NU$~', ' con Nu', $x['titulo'])) . '</strong>' . ($x['codigo'] !== '' ? ' <code>' . esc_html($x['codigo']) . '</code>' : '') . ($v !== '' && ((string) $x['uid'])[0] !== 't' ? ' · vence el ' . uotda_fecha($v) : '') . ($de !== '' ? '<span class="uotda-s">' . esc_html($de) . '</span>' : '') . '</li>'; }
function uotda_html($d) {
    $n = esc_html($d['n']); $pr = uotda_vigentes($d); $px = uotda_proximas($d); $ex = get_option('uotda_v6_off') ? array() : uotda_extra($d);
    $o = '<div class="uotda"><p class="uotda-i">' . ($pr || $ex ? 'Estos son los descuentos de ' . $n . ' que encontramos vigentes. Última revisión: ' . uotda_fecha($d['rev']) . '.' : 'Hoy no tenemos un descuento de ' . $n . ' confirmado. Cuando haya uno, saldrá aquí con sus condiciones y su fecha. Última revisión: ' . uotda_fecha($d['rev']) . '.') . '</p>';
    if ($pr || $px) { $o .= '<h2>Cupones y descuentos de ' . $n . '</h2><ul class="uotda-l">';
        foreach (array_merge($pr, $px) as $p) { $o .= '<li><b class="uotda-d">' . esc_html(str_replace(' %', "\u{00A0}%", $p['d'])) . '</b><div><strong>' . esc_html($p['t']) . (!empty($p['cod']) ? ' <code>' . esc_html($p['cod']) . '</code>' : '') . '</strong><span>' . esc_html($p['c']) . '</span><small>' . (!empty($p['i']) && $p['i'] > uotda_hoy() ? '<b>Empieza el ' . uotda_fecha($p['i']) . '.</b> ' : '') . (!empty($p['fin']) ? 'Hasta el ' . uotda_fecha($p['v']) . '. ' : '') . '<a href="' . esc_url($p['f']) . '" target="_blank" rel="nofollow noopener">De dónde sale este dato</a></small></div></li>'; }
        $o .= '</ul>'; }
    if ($ex) { $o .= '<h2>' . ($pr || $px ? 'Más promociones de ' : 'Promociones de ') . $n . '</h2>' . uotda_ul(array_slice($ex, 0, 12)); }
    $o .= '<p>' . esc_html($d['nota']) . '</p>';
    $s = $d['shop'] !== '' ? get_page_by_path($d['shop'], OBJECT, 'cbtrkr_shop') : null; if ($s && $s->post_status === 'publish') { $cb = trim((string) get_post_meta($s->ID, '_cbtrkr_shop_cashback', true)); $o .= '<p class="uotda-c"><a class="uotda-b" href="' . esc_url(get_permalink($s)) . '">Comprar en ' . $n . ' con cashback</a>' . ($cb ? '<span>' . esc_html($cb) . '</span>' : '') . '</p>'; }
    $o .= '<h2>' . (!empty($d['h']) ? esc_html($d['h']) : 'Cómo usar un cupón en ' . $n) . '</h2><ol>'; foreach ($d['pasos'] as $x) { $o .= '<li>' . esc_html($x) . '</li>'; } $o .= '</ol>';
    $l = uotda_ofertas($d['busca'], !empty($d['promos']) && $d['shop'] === 'bodega-aurrera' ? 'bodega-aurrera' : ''); if ($l) { $o .= '<h2>Ofertas recientes de ' . $n . '</h2><ul class="uotda-o">' . $l . '</ul>'; }
    $o .= '<h2>Preguntas frecuentes</h2>'; foreach ($d['faq'] as $q => $a) { if (is_array($a)) { if (uotda_hoy() > $a[1]) { continue; } $a = $a[0]; } if (!$pr && strpos($q, 'primera compra') !== false) { continue; } $o .= '<h3>' . esc_html($q) . '</h3><p>' . esc_html($a) . '</p>'; }
    $m = array(); foreach (uotda_datos() as $slug => $y) { if ($y['n'] === $d['n']) { continue; } $l = get_term_link($slug, 'dealstore'); if (!is_wp_error($l)) { $m[] = '<a href="' . esc_url($l) . '">Cupones de ' . esc_html($y['n']) . '</a>'; } }
    if ($m) { $o .= '<h2>Cupones de otras tiendas</h2><p>' . implode(' · ', $m) . ' · <a href="' . esc_url(home_url('/cupones/')) . '">Todos los cupones</a></p>'; }
    return $o . '<p class="uotda-n">Si compras desde nuestros enlaces podemos recibir una comisión, sin costo extra para ti. La tienda puede cambiar sus promociones: confirma el descuento en el carrito.</p></div>';
}
/* Ofertas de la marca publicadas en los últimos 30 días, sin las caducadas */
function uotda_ofertas($b, $term = '') {
    $k = 'uotda_o2_' . md5($b . $term); $h = get_transient($k); if ($h !== false) { return $h; }
    global $wpdb; $h = '';
    $ids = $term !== '' ? get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 12, 'fields' => 'ids', 'date_query' => array(array('after' => '60 days ago')), 'tax_query' => array(array('taxonomy' => 'dealstore', 'field' => 'slug', 'terms' => $term)))) : $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_title LIKE %s AND post_date > %s ORDER BY post_date DESC LIMIT 12", '%' . $wpdb->esc_like($b) . '%', wp_date('Y-m-d', time() - 30 * DAY_IN_SECONDS)));
    $i = 0; foreach ($ids as $id) { if (get_post_meta($id, 're_post_expired', true) === '1' || $i >= 6) { continue; } $i++; $p = get_post_meta($id, 'rehub_offer_product_price', true); $h .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . esc_html(html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8')) . '</a>' . ($p ? ' <b>' . esc_html(preg_match('~^\$?(\d+)(\.\d+)?$~', trim((string) $p), $y) ? '$' . number_format((float) ($y[1] . ($y[2] ?? '')), empty($y[2]) ? 0 : 2) : $p) . '</b>' : '') . '</li>'; }
    set_transient($k, $h, HOUR_IN_SECONDS); return $h;
}
/* ---------- Tiendas sin página de cupones propia ---------- */
function uotda_g_term() { if (get_option('uotda_off') || get_option('uotda_gen_off') || is_admin() || !is_tax('dealstore')) { return null; } $q = get_queried_object(); return $q && strpos($q->slug, 'ultraofertas') !== 0 && !isset(uotda_datos()[$q->slug]) ? $q : null; }
function uotda_g($q) {
    static $m = array(); if (isset($m[$q->slug])) { return $m[$q->slug]; }
    $n = array('taf-mexico' => 'TAF México', 'xiaomi-mexico' => 'Xiaomi México', 'apple-mexico' => 'Apple México', 'best-buy-mexico' => 'Best Buy México', 'beauty-creations-mexico' => 'Beauty Creations México', 'arome-mexico' => 'Arome México', 'aliexpress' => 'AliExpress', 'ebay' => 'eBay', 'iherb-com' => 'iHerb', 'laroche' => 'La Roche-Posay', 'mac-cosmetics' => 'MAC Cosmetics', 'amazon_' => 'Amazon México')[$q->slug] ?? html_entity_decode($q->name, ENT_QUOTES, 'UTF-8');
    /* marcas que se venden en otras tiendas: palabra exacta en el título de la oferta */
    $b = array('vichy' => 'Vichy', 'honor' => 'Honor', 'xiaomi-mexico' => 'Xiaomi', 'apple-mexico' => 'Apple', 'lenovo' => 'Lenovo', 'gopro' => 'GoPro', 'puma' => 'Puma', 'radioshack' => 'RadioShack', 'samsung' => 'Samsung', 'panasonic' => 'Panasonic', 'adidas' => 'Adidas', 'nike' => 'Nike', 'steren' => 'Steren', 'laroche' => 'La Roche')[$q->slug] ?? '';
    $k = 'uotda_g3_' . $q->slug; $r = get_transient($k);
    if (!is_array($r)) {
        global $wpdb; $r = array('c' => (int) $q->count, 'u' => '', 'm' => array());
        if ($q->count > 0) { $p = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'tax_query' => array(array('taxonomy' => 'dealstore', 'field' => 'term_id', 'terms' => $q->term_id)))); $r['u'] = $p ? get_post_time('Y-m-d', false, $p[0]) : ''; }
        if ($b !== '') { $ya = $q->count > 0 ? (array) get_objects_in_term($q->term_id, 'dealstore') : array();
            foreach ((array) $wpdb->get_results($wpdb->prepare("SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND post_title LIKE %s AND post_date > %s ORDER BY post_date DESC LIMIT 60", '%' . $wpdb->esc_like($b) . '%', wp_date('Y-m-d', time() - 60 * DAY_IN_SECONDS))) as $p) {
                if (count($r['m']) >= 6) { break; } $ti = html_entity_decode($p->post_title, ENT_QUOTES, 'UTF-8');
                if (in_array((string) $p->ID, array_map('strval', $ya), true) || !preg_match('~\b(?:' . preg_quote($b, '~') . '|' . preg_quote(mb_strtoupper($b), '~') . ')\b~u', $ti) || preg_match('~\b(?:para|compatible|compatibles|tipo|funda|case|mica|apple home|homekit)\b~iu', $ti) || get_post_meta($p->ID, 're_post_expired', true) === '1') { continue; }
                $t = get_the_terms($p->ID, 'dealstore'); $r['m'][] = array((int) $p->ID, $ti, trim((string) get_post_meta($p->ID, 'rehub_offer_product_price', true)), $t && !is_wp_error($t) ? html_entity_decode($t[0]->name, ENT_QUOTES, 'UTF-8') : ''); } }
        set_transient($k, $r, HOUR_IN_SECONDS);
    }
    $r['n'] = $n; $r['b'] = $b; $r['cu'] = array(); $z = array_unique(array(sanitize_title($n), sanitize_title($q->name), $q->slug));
    foreach (function_exists('uocu_lista') ? uocu_lista() : array() as $x) { if (in_array(sanitize_title($x['tienda']), $z, true) && stripos((string) $x['codigo'], 'bancari') === false) { $r['cu'][] = $x; } }
    foreach (uotda_banco($z) as $x) { $r['cu'][] = $x; }
    $kk = function_exists('uoti_key') ? uoti_key($q->slug) : $q->slug; $T = function_exists('uoti_todas') ? uoti_todas() : array(); $r['cb'] = $T['cb'][$kk] ?? null; $r['sim'] = array(); $ca = $T['ti'][$kk]['c'] ?? '';
    if ($ca !== '') { foreach ($T['ti'] as $j => $x) { if ($j !== $kk && $x['c'] === $ca && $x['of'] > 0 && count($r['sim']) < 5) { $r['sim'][] = array($x['n'], $x['u']); } } }
    return $m[$q->slug] = $r;
}
function uotda_g_cash($x) { if (!$x || !empty($x['fijo'])) { return null; } return $x['s'] ? 0 : ($x['p'] ? 'hasta ' . rtrim(rtrim(number_format($x['p'], 1), '0'), '.') . ' %' : $x['m']); }
function uotda_g_html($q) {
    $r = uotda_g($q); $n = esc_html($r['n']); $c = $r['c']; $nc = count($r['cu']); $e = 'esc_html';
    if ($c > 0) { $o = 'Tenemos ' . ($c === 1 ? '1 oferta publicada' : number_format($c) . ' ofertas publicadas') . ' de ' . $n . ($r['u'] ? '; la más reciente es del ' . uotda_fecha($r['u']) : '') . '.' . ($r['u'] && strtotime($r['u']) < time() - 45 * DAY_IN_SECONDS ? ' Ya tiene tiempo: confirma el precio en la tienda antes de comprar.' : ''); }
    else { $o = 'Hoy no tenemos ofertas publicadas de la tienda ' . $n . '.' . ($r['m'] ? ' Sí hay productos ' . $e($r['b']) . ' con descuento en otras tiendas: aquí están los más recientes.' : ' Cuando publiquemos una, saldrá aquí con su precio.'); }
    $o = '<div class="uotda"><p class="uotda-i">' . $o . ($nc ? ' También encontramos ' . ($nc === 1 ? '1 cupón o promoción vigente' : $nc . ' cupones o promociones vigentes') . '.' : '') . '</p>';
    $v6 = !get_option('uotda_v6_off'); $ba = $v6 ? array_values(array_filter($r['cu'], function ($x) { return $x['cat'] === 'bancos'; })) : array();
    if ($v6 && $nc) { $cu = array_values(array_filter($r['cu'], function ($x) { return $x['cat'] !== 'bancos'; })); usort($cu, function ($a, $b) { return ($b['codigo'] !== '') - ($a['codigo'] !== ''); });
        if ($cu) { $o .= '<h2>Cupones de ' . $n . ' vigentes</h2>' . uotda_ul(array_slice($cu, 0, 12)); }
        if ($ba) { $o .= '<h2>Promociones bancarias de ' . $n . '</h2>' . uotda_ul(array_slice($ba, 0, 10)); }
        $o .= '<p><a href="' . esc_url(home_url('/cupones/')) . '">' . (count($cu) > 12 ? 'Ver los ' . $nc . ' cupones y promociones de ' . $n . ' y de otras tiendas' : 'Ver cupones de todas las tiendas') . '</a></p>'; }
    elseif ($nc) { $o .= '<h2>Cupones de ' . $n . ' vigentes</h2><ul class="uotda-o">'; foreach (array_slice($r['cu'], 0, 6) as $x) { $v = (string) ($x['vence'] ?? ''); $o .= '<li><strong>' . $e($x['titulo']) . '</strong>' . ($x['codigo'] !== '' ? ' <code>' . $e($x['codigo']) . '</code>' : '') . ($v !== '' && $x['uid'][0] !== 't' ? ' · vence el ' . uotda_fecha(substr($v, 0, 10)) : '') . '</li>'; } $o .= '</ul><p><a href="' . esc_url(home_url('/cupones/')) . '">Ver condiciones y todos los cupones</a></p>'; }
    if ($r['m']) { $o .= '<h2>Ofertas de productos ' . $e($r['b']) . ' en otras tiendas</h2><ul class="uotda-o">'; foreach ($r['m'] as $x) { $o .= '<li><a href="' . esc_url(get_permalink($x[0])) . '">' . $e($x[1]) . '</a>' . ($x[2] !== '' ? ' <b>' . $e(preg_match('~^\$?(\d+)(\.\d+)?$~', $x[2], $y) ? '$' . number_format((float) ($y[1] . ($y[2] ?? '')), empty($y[2]) ? 0 : 2) : $x[2]) . '</b>' : '') . ($x[3] !== '' ? ' en ' . $e($x[3]) : '') . '</li>'; } $o .= '</ul>'; }
    $k = uotda_g_cash($r['cb']);
    $o .= '<h2>Preguntas sobre ' . $n . '</h2><h3>¿Hay cupones de ' . $n . ' hoy?</h3><p>' . ($nc ? 'Sí, encontramos ' . $nc . '. Confirma el descuento en el carrito antes de pagar: la tienda puede cambiarlo sin aviso.' : 'No encontramos ninguno vigente hoy. La lista de <a href="' . esc_url(home_url('/cupones/')) . '">cupones vigentes</a> se revisa cada día.') . '</p>';
    if ($ba) { $l = array(); foreach ($ba as $x) { $x['titulo'] = preg_replace('~ con NU$~', ' con Nu', $x['titulo']); $l[mb_strtolower($x['titulo'])] = mb_strtolower(mb_substr($x['titulo'], 0, 1)) . mb_substr($x['titulo'], 1) . ', hasta el ' . uotda_fecha(substr((string) $x['vence'], 0, 10)); } $o .= '<h3>¿Qué promociones bancarias tiene ' . $n . ' hoy?</h3><p>' . $e(implode('; ', array_slice($l, 0, 5))) . '. Cada una pide una compra mínima y cierto plazo: revisa arriba sus condiciones.</p>'; }
    if ($k !== null) { $o .= '<h3>¿' . $n . ' da cashback?</h3><p>' . ($k ? 'Sí, ' . $e($k) . ($r['cb']['x'] ? ', sólo para clientes nuevos' : '') . '. Se activa desde <a href="' . esc_url($r['cb']['id'] ? get_permalink($r['cb']['id']) : home_url('/tiendas-con-cashback/')) . '">la página de cashback de ' . $n . '</a>.' : 'Por ahora no. Mira <a href="' . esc_url(home_url('/tiendas-con-cashback/')) . '">las tiendas que sí dan cashback</a>.') . '</p>'; }
    $o .= '<h3>¿Cómo sé si el precio de verdad es bueno?</h3><p>Compáralo con el de otras tiendas y revisa <a href="' . esc_url(home_url('/ofertas/')) . '">el historial de precios</a>. Si está mucho más barato de lo normal, puede ser <a href="' . esc_url(home_url('/faq-error-de-precio/')) . '">un error de precio</a>.</p>';
    if ($r['sim']) { $l = array(); foreach ($r['sim'] as $x) { $l[] = '<a href="' . esc_url($x[1]) . '">' . $e($x[0]) . '</a>'; } $o .= '<h2>Tiendas parecidas con ofertas</h2><p>' . implode(' · ', $l) . '</p>'; }
    return $o . '<p class="uotda-n">Si compras desde nuestros enlaces podemos recibir una comisión, sin costo extra para ti.</p></div>';
}
function uotda_g_plantilla($t) { return trim(wp_strip_all_tags((string) $t)) === '' || strpos((string) $t, 'Buscas las mejores ofertas de') !== false || strpos((string) $t, 'uotda-vacia') !== false; }
add_filter('term_description', function ($t, $id = 0, $tax = '') { static $ya = 0; $q = uotda_g_term(); if (!$q || $ya || ($tax && $tax !== 'dealstore') || !did_action('wp_body_open')) { return $t; } $ya = 1;
    $h = uotda_g_html($q); if (uotda_g_plantilla($t)) { return $h; }
    return $h . strtr($t, array('Del 13 al 16 de noviembre de 2026, el evento' => 'En 2026 fue del 13 al 17 de noviembre. Es el evento', 'Del 25 de mayo al 2 de junio de 2026, organizado' => 'En 2026 fue del 25 de mayo al 2 de junio, organizado'));
}, 98, 3);
function uotda_g_meta() {
    $q = uotda_g_term(); if (!$q || is_paged()) { return null; } $r = uotda_g($q); $n = $r['n']; $nc = count($r['cu']); $c = $r['c']; $pl = uotda_g_plantilla($q->description); if (!$pl && get_option('uotda_g4_off')) { return null; }
    $t = $nc ? 'Cupones ' . $n . ' ' . uotda_mes() . ': ' . $nc . ($nc === 1 ? ' vigente' : ' vigentes') . ($c ? ' y ofertas' : '') : ($c || $r['m'] ? 'Ofertas de ' . $n . ': precios y descuentos recientes' : $n . ': ofertas, cupones y tiendas parecidas');
    $ba = 0; foreach ($r['cu'] as $x) { $ba += $x['cat'] === 'bancos' ? 1 : 0; } $ba = get_option('uotda_v6_off') ? 0 : $ba; if ($ba && $nc > $ba && mb_strlen($z = 'Cupones ' . $n . ' ' . uotda_mes() . ': ' . $nc . ' vigentes y promociones bancarias') <= 65) { $t = $z; }
    $k = uotda_g_cash($r['cb']);
    if (!$pl && !$nc) { $t = $n . (strpos($n, 'México') === false ? ' México' : '') . ': ' . number_format($c) . ' ofertas' . ($k ? ' y ' . $k . ' de cashback' : ' con precio y descuento'); }
    $d = ($c ? ($c === 1 ? '1 oferta publicada' : number_format($c) . ' ofertas publicadas') . ' de ' . $n : ($r['m'] ? 'Productos ' . $r['b'] . ' con descuento en otras tiendas' : 'Hoy no hay ofertas publicadas de ' . $n)) . ($nc ? ($c || $r['m'] ? ' y ' : ', pero sí ') . $nc . ($nc === 1 ? ' cupón vigente' : ' cupones vigentes') . ($ba ? ', ' . ($ba === $nc ? 'de bancos' : $ba . ($ba === 1 ? ' de banco' : ' de bancos')) : '') : '') . '. ' . ($k ? 'Cashback de ' . $k . '. ' : '') . 'Precios, cupones y cómo saber si el descuento es real.';
    return array('t' => $t, 'd' => $d);
}
add_filter('wpseo_title', function ($t) { $m = uotda_g_meta(); return $m ? $m['t'] : $t; }, 29);
add_filter('wpseo_metadesc', function ($t) { $m = uotda_g_meta(); return $m ? $m['d'] : $t; }, 29);
add_action('wp_head', function () { if (!uotda_g_term()) { return; } echo '<style>.uotda-s{display:block;margin-top:3px;font-size:15px;line-height:1.5;color:#46536F}.uotda{font-size:16px;line-height:1.6}.uotda h2{font-size:21px;margin:22px 0 10px}.uotda h3{font-size:17px;margin:14px 0 4px}.uotda-o{list-style:none!important;margin:0!important;padding:0!important}.uotda-o li{border-bottom:1px solid #e3e6ef;padding:9px 0!important;margin:0!important}.uotda-o li:before{display:none}.uotda code{background:#fff3d6;border:1px dashed #c98a00;border-radius:6px;padding:1px 8px;font-size:15px;color:#3a2a00}.uotda-n{font-size:14px;color:#555;margin-top:18px}</style>'; });
add_filter('term_description', function ($t, $id = 0, $tax = '') { static $ya = 0; $d = uotda_actual(); if (!$d || $ya || ($tax && $tax !== 'dealstore')) { return $t; } if (!did_action('wp_body_open')) { return $t; } $ya = 1; return uotda_html($d); }, 99, 3);
function uotda_mes() { return wp_date('F Y', time(), new DateTimeZone('America/Mexico_City')); }
add_filter('wpseo_title', function ($t) { $d = uotda_actual(); if ($d && !is_paged() && !empty($d['tt']) && uotda_vigentes($d)) { return sprintf($d['tt'], uotda_mes()); } return $d && !is_paged() ? 'Cupones ' . $d['n'] . ' ' . uotda_mes() . (uotda_vigentes($d) ? ': descuentos vigentes' : ': cómo usarlos') : $t; }, 30);
add_filter('wpseo_metadesc', function ($t) { $d = uotda_actual(); if (!$d) { return $t; } $p = uotda_vigentes($d); if (!$p) { return 'Cómo usar un cupón de ' . $d['n'] . ', qué revisar antes de pagar y las ofertas recientes que hemos publicado.'; } if (!empty($d['md'])) { return $d['md']; }
    $l = array(); foreach (array_slice($p, 0, 2) as $x) { $y = mb_strtolower(mb_substr($x['t'], 0, 1)) . mb_substr($x['t'], 1); $l[] = ($x['d'] === 'Regalo' && strpos($x['t'], 'En ') !== 0 ? '' : mb_strtolower($x['d']) . ' ') . $y . (!empty($x['cod']) ? (strpos($y, 'código') !== false ? ' ' : ', código ') . $x['cod'] : ''); }
    $a = 'Cupones de ' . $d['n'] . ' vigentes: '; $o = $a . implode(' y ', $l) . '. Condiciones y fechas.'; return mb_strlen($o) <= 158 ? $o : $a . $l[0] . '. Condiciones, fechas y cómo usarlo paso a paso.'; }, 30);
add_action('wp_head', function () { if (!uotda_actual()) { return; } echo '<style>.uotda-s{display:block;margin-top:3px;font-size:15px;line-height:1.5;color:#46536F}.uotda{font-size:16px;line-height:1.6}.uotda h2{font-size:21px;margin:26px 0 12px}.uotda h3{font-size:17px;margin:16px 0 4px}.uotda-l,.uotda-o{list-style:none!important;margin:0!important;padding:0!important}.uotda-l li{display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e3e6ef;border-radius:12px;padding:16px;margin:0 0 10px!important}.uotda-l li:before{display:none}.uotda-d{flex:0 0 92px;font-size:21px;line-height:1.15;color:#b4400a}.uotda-l div{display:grid;gap:4px;min-width:0}.uotda-l small{color:#555;font-size:14px}.uotda code{background:#fff3d6;border:1px dashed #c98a00;border-radius:6px;padding:1px 8px;font-size:16px;color:#3a2a00}.uotda-c{display:flex;flex-wrap:wrap;gap:12px;align-items:center}.uotda-b{background:#b4400a;color:#fff!important;border-radius:10px;padding:12px 18px;font-weight:700;text-decoration:none!important}.uotda-o li{border-bottom:1px solid #e3e6ef;padding:9px 0!important;margin:0!important}.uotda-n{font-size:14px;color:#555;margin-top:22px}@media(max-width:480px){.uotda-d{flex-basis:74px;font-size:18px}}</style>'; });
/* La página de cashback señala a la de cupones */
function uotda_de_shop() { if (get_option('uotda_off') || !is_singular('cbtrkr_shop')) { return ''; } $s = get_post_field('post_name', get_queried_object_id()); foreach (uotda_datos() as $slug => $d) { if ($s !== '' && $d['shop'] === $s) { $l = get_term_link($slug, 'dealstore'); return is_wp_error($l) ? '' : $l; } } return ''; }
add_filter('wpseo_canonical', function ($c) { $u = uotda_de_shop(); return $u ? $u : $c; }, 30);
add_filter('the_content', function ($c) { if (!in_the_loop() || !is_main_query()) { return $c; } $u = uotda_de_shop(); return $u ? $c . '<p><a href="' . esc_url($u) . '">Ver cupones y descuentos vigentes de ' . esc_html(get_the_title()) . '</a></p>' : $c; }, 30);
/* El portal de cashback (prioridad 9999) arma la página entera y se llevaba ese enlace: se agrega después, y en todas las tiendas que tienen algo publicado */
add_filter('the_content', function ($c) {
    if (get_option('uotda_off') || get_option('uotda_enl_off') || !is_singular('cbtrkr_shop') || !in_the_loop() || get_the_ID() !== get_queried_object_id() || strpos((string) $c, 'uotda-enl') !== false || !function_exists('uoti_key') || !function_exists('uoti_todas')) { return $c; }
    $x = uoti_todas()['ti'][uoti_key((string) get_post_field('post_name', get_queried_object_id()))] ?? null; if (!$x || empty($x['u'])) { return $c; }
    $q = get_term_by('slug', basename((string) wp_parse_url($x['u'], PHP_URL_PATH)), 'dealstore'); if (!$q) { return $c; }
    $r = uotda_g($q); $nc = count($r['cu']); $of = (int) $q->count; if (!$nc && !$of) { return $c; }
    $p = array(); if ($of) { $p[] = $of === 1 ? '1 oferta publicada' : number_format($of) . ' ofertas publicadas'; } if ($nc) { $p[] = $nc === 1 ? '1 cupón vigente' : $nc . ' cupones vigentes'; }
    return $c . '<p class="uotda-enl" style="margin:20px 0;font-size:16px;line-height:1.5">En UltraOfertas también tenemos ' . implode(' y ', $p) . ' de ' . esc_html($r['n']) . ': <a style="color:#1d4ed8;text-decoration:underline" href="' . esc_url($x['u']) . '">ver ofertas y cupones de ' . esc_html($r['n']) . '</a>.</p>';
}, 10050);
/* Yoast deja fuera del sitemap las tiendas sin ofertas ligadas: aquí se añaden sólo las que tienen página de cupones */
add_filter('wpseo_sitemap_dealstore_content', function ($x) {
    if (get_option('uotda_off')) { return $x; }
    foreach (uotda_datos() as $slug => $d) { $t = get_term_by('slug', $slug, 'dealstore'); if (!$t || $t->count > 0) { continue; } $l = get_term_link($t); if (!is_wp_error($l)) { $x .= '<url><loc>' . esc_url($l) . '</loc><lastmod>' . $d['rev'] . 'T12:00:00+00:00</lastmod></url>'; } }
    return $x;
});