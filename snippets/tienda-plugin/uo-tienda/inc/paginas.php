<?php
/**
 * UO Tienda · Páginas de ayuda, envíos, pagos, acerca y legales (28 dic 2026).
 * Solo cuentan lo que la tienda hace de verdad. Si cambia una regla, se cambia aquí.
 * Escotilla: uot_mod_off_paginas (vuelve a salir el texto guardado en WordPress).
 */
if (!defined('ABSPATH')) { return; }

function uotg_lista() { return array('ayuda' => 'Ayuda', 'envios-y-devoluciones' => 'Envíos y devoluciones', 'medios-de-pago' => 'Medios de pago', 'acerca' => 'Acerca de', 'terminos-y-condiciones' => 'Términos y condiciones', 'aviso-de-privacidad' => 'Aviso de privacidad'); }
add_action('template_redirect', function () {
    if (!is_page(array_keys(uotg_lista())) || isset($_GET['clasica'])) { return; }
    $s = get_post_field('post_name', get_queried_object_id()); get_header(); echo '<div class="ut ut-pg ut-pg-' . esc_attr($s) . '">'; call_user_func('uotg_' . str_replace('-', '_', $s)); echo '</div>'; get_footer(); exit;
}, 8);

function uotg_cab($t, $p, $img = '') { echo '<header class="ut-pcab' . ($img ? ' con' : '') . '"><div><h1>' . esc_html($t) . '</h1><p>' . esc_html($p) . '</p></div>' . ($img ? '<img src="' . esc_url(uot_art($img)) . '" alt="" width="900" height="520">' : '') . '</header>'; }
function uotg_pregs($l) { foreach ($l as $q) { echo '<details class="ut-q"><summary>' . esc_html($q[0]) . '</summary><div>' . wp_kses_post($q[1]) . '</div></details>'; } }
function uotg_contacto() { echo '<section class="ut-cont"><div><h2>¿No quedó claro?</h2><p>Escríbenos con tu número de pedido, si ya tienes uno.</p></div><a class="ut-bot" href="mailto:info@ultraofertas.mx">info@ultraofertas.mx</a></section>'; }
function uotg_ruta() {
    $p = array(array('Haces tu pedido', 'Te llega un correo con el resumen y tu número de pedido.'), array('Se confirma el pago', 'Con tarjeta suele ser al momento. En efectivo o transferencia, cuando el banco lo reporta.'), array('El proveedor lo prepara', 'Sale de una bodega en México, no de nuestra oficina.'), array('Va en camino', 'Te mandamos por correo la guía para seguir el paquete.'), array('Lo recibes', 'Revísalo. Tienes 30 días para pedir una devolución.'));
    echo '<ol class="ut-ruta">'; foreach ($p as $x) { echo '<li><b>' . esc_html($x[0]) . '</b><span>' . esc_html($x[1]) . '</span></li>'; } echo '</ol>';
}

function uotg_ayuda() {
    $u = 'uot_url';
    uotg_cab('¿En qué te ayudamos?', 'Busca tu duda o entra al tema que necesitas.', 'pag-ayuda.webp');
    echo '<div class="ut-busca"><label for="ut-bq">Buscar en la ayuda</label><input id="ut-bq" type="search" placeholder="Por ejemplo: guía, devolución, OXXO" autocomplete="off"><p id="ut-bn" role="status"></p></div>';
    echo '<nav class="ut-temas"><a href="' . esc_url($u('rastrear-pedido')) . '">' . uot_icon('M3 7h11v9H3zM14 10h4l3 3v3h-7M7 18h.01M17 18h.01', 'currentColor', 30) . 'Rastrear mi pedido</a><a href="' . esc_url($u('envios-y-devoluciones')) . '#devolver">' . uot_icon('M4 9h11a5 5 0 0 1 0 10H8M4 9l4-4M4 9l4 4', 'currentColor', 30) . 'Devolver algo</a><a href="' . esc_url($u('medios-de-pago')) . '">' . uot_icon('M3 6h18v12H3zM3 10h18M7 15h4', 'currentColor', 30) . 'Formas de pago</a><a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">' . uot_icon('M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 21a8 8 0 0 1 16 0', 'currentColor', 30) . 'Mi cuenta</a></nav>';
    $g = array(
        'Comprar' => array(
            array('¿Cómo compro?', '<ol><li>Elige un producto y toca «Agregar».</li><li>Abre el carrito y revisa cantidades.</li><li>Escribe tu dirección para ver el costo de envío.</li><li>Elige cómo pagar y confirma.</li></ol>' . (uot_cobro_listo() ? '' : '<p>Por ahora puedes armar tu carrito. Los pagos se abren cuando terminemos de conectar Mercado Pago.</p>')),
            array('¿Necesito una cuenta?', '<p>No. Puedes comprar como invitado. Con una cuenta ves tus pedidos juntos y pides una devolución sin escribirnos. La creas en <a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">Mi cuenta</a>.</p>'),
            array('¿Quién me vende?', '<p>Casi todo lo vende Tienda UltraOfertas y lo envía un proveedor desde su bodega en México. Si un producto lo vende otro comercio, su nombre aparece en la ficha.</p>'),
            array('¿Por qué algunas ofertas me mandan a otra página?', '<p>Las que dicen «En otra tienda» son ofertas que publicamos en UltraOfertas. Esa compra se hace allá, con las reglas de esa tienda.</p>')),
        'Pedidos y envíos' => array(
            array('¿Cuándo llega mi pedido?', '<p>Depende de tu código postal y de la paquetería. Cuando el paquete sale te mandamos la guía por correo para que veas la fecha estimada.</p>'),
            array('¿Dónde veo mi guía?', '<p>En el correo de envío y en <a href="' . esc_url($u('rastrear-pedido')) . '">Rastrear mi pedido</a>.</p>'),
            array('Me equivoqué en la dirección', '<p>Escríbenos cuanto antes a info@ultraofertas.mx con tu número de pedido. Si el paquete todavía no sale, lo corregimos.</p>')),
        'Pagos' => array(
            array('¿Con qué puedo pagar?', '<p>Los pagos pasan por Mercado Pago. En <a href="' . esc_url($u('medios-de-pago')) . '">Medios de pago</a> está la lista y cuánto tarda en confirmarse cada uno.</p>'),
            array('¿Ustedes ven mi tarjeta?', '<p>No. Los datos se escriben en Mercado Pago. Nosotros solo recibimos si el pago pasó o no.</p>'),
            array('¿Me dan factura?', '<p>Escríbenos a info@ultraofertas.mx con tu número de pedido y tu constancia de situación fiscal antes de que termine el mes de tu compra.</p>')),
        'Devoluciones' => array(
            array('¿Puedo devolver un producto?', '<p>Sí. Tienes 30 días para pedirlo desde Mi cuenta, dentro de tu pedido, con «Solicitar devolución o garantía». <a href="' . esc_url($u('envios-y-devoluciones')) . '#devolver">Ver los pasos</a>.</p>'),
            array('Llegó roto o no es lo que pedí', '<p>Tómale fotos al paquete y al producto y pide la devolución. En ese caso el envío de regreso no te cuesta.</p>'),
            array('¿Cuándo me regresan mi dinero?', '<p>El reembolso se hace por el mismo medio con el que pagaste, a través de Mercado Pago. El tiempo en verlo depende de tu banco.</p>')));
    echo '<div class="ut-ayuda" id="ut-ayuda">'; foreach ($g as $t => $l) { echo '<section><h2>' . esc_html($t) . '</h2>'; uotg_pregs($l); echo '</section>'; } echo '</div>'; uotg_contacto();
    echo '<script>(function(){var q=document.getElementById("ut-bq"),n=document.getElementById("ut-bn"),z=function(s){return s.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g,"")};q.oninput=function(){var v=z(q.value.trim()),c=0;document.querySelectorAll("#ut-ayuda section").forEach(function(s){var h=0;s.querySelectorAll("details").forEach(function(d){var k=!v||z(d.textContent).indexOf(v)>-1;d.hidden=!k;d.open=!!v&&k;if(k){h++;c++}});s.hidden=!h});n.textContent=v?(c?c+(c===1?" respuesta":" respuestas"):"No hay respuestas con esa palabra. Escríbenos a info@ultraofertas.mx."):""}})();</script>';
}

function uotg_envios_y_devoluciones() {
    uotg_cab('Envíos y devoluciones', 'Qué pasa desde que pides hasta que lo tienes en casa, y qué hacer si algo no salió bien.', 'pag-envios.webp');
    echo '<section class="ut-blq"><h2>El camino de tu pedido</h2>'; uotg_ruta(); echo '<a class="ut-bot" href="' . esc_url(uot_url('rastrear-pedido')) . '">Rastrear mi pedido</a></section>';
    echo '<section class="ut-blq ut-dosc"><div><h2>Envío</h2><ul><li>Enviamos dentro de México por paquetería nacional.</li>' . (function_exists('uop_env_on') && uop_env_on() ? '<li>Cada paquete cuesta ' . uop_pesos(uop_cfg('env_tarifa')) . ' a todo México. Si varios productos salen de la misma bodega, pagas un solo envío.</li><li>Los productos que se pueden juntar piden un mínimo de ' . uop_pesos(uop_cfg('env_min')) . ' entre todos, sin contar el envío.</li><li>Si un producto sale de una bodega donde no hay nada más, viaja solo: verás su envío individual y no pide mínimo.</li>' : '<li>El costo aparece en el carrito al poner tu dirección, antes de pagar.</li>') . '<li>Si pides varios productos pueden llegar en paquetes separados, porque salen de bodegas distintas.</li><li>Todos los paquetes llevan número de guía.</li></ul></div><div><h2>Si no llega</h2><ul><li>Revisa la guía: a veces la paquetería deja un aviso.</li><li>Si no se mueve en varios días, escríbenos y lo reclamamos nosotros a la paquetería.</li></ul></div></section>';
    echo '<section class="ut-blq" id="devolver"><h2>Cómo devolver un producto</h2><ol class="ut-pasos"><li><b>Pídelo dentro de 30 días.</b> Entra a <a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">Mi cuenta</a>, abre tu pedido y toca «Solicitar devolución o garantía».</li><li><b>Dinos qué pasó.</b> Elige el motivo y descríbelo. Si llegó dañado, guarda fotos y la caja.</li><li><b>Espera nuestra respuesta por correo.</b> Ahí van la dirección y las instrucciones.</li><li><b>Mándalo.</b> Cuando lo recibimos y revisamos, hacemos el reembolso o el cambio.</li></ol>';
    echo '<table class="ut-tab"><thead><tr><th>Qué pasó</th><th>Quién paga el regreso</th></tr></thead><tbody><tr><td>Llegó dañado o incompleto</td><td>Nosotros</td></tr><tr><td>No es lo que pediste</td><td>Nosotros</td></tr><tr><td>Cambiaste de opinión</td><td>Tú. El producto debe ir sin usar y en su empaque</td></tr></tbody></table><p class="ut-nota">Por higiene, no se devuelven artículos de cuidado personal ya abiertos, salvo que hayan llegado defectuosos.</p></section>'; uotg_contacto();
}

function uotg_medios_de_pago() {
    $on = uot_cobro_listo();
    uotg_cab('Medios de pago', $on ? 'Todos los pagos pasan por Mercado Pago.' : 'Los pagos pasarán por Mercado Pago. Estamos terminando de conectarlo.', 'pag-pago.webp');
    if (!$on) { echo '<div class="ut-aviso ut-pagoaviso"><b>Todavía no recibimos pagos.</b> Puedes ver productos y armar tu carrito. Esta tabla muestra lo que habrá cuando abramos.</div>'; }
    echo '<section class="ut-blq"><table class="ut-tab"><thead><tr><th>Forma de pago</th><th>Cuándo se confirma</th></tr></thead><tbody><tr><td><b>Tarjeta de crédito o débito</b></td><td>Al momento, casi siempre</td></tr><tr><td><b>Dinero en tu cuenta de Mercado Pago</b></td><td>Al momento</td></tr><tr><td><b>Transferencia</b></td><td>Cuando el banco la reporta</td></tr><tr><td><b>Efectivo en tiendas</b></td><td>Cuando la tienda reporta el pago. Tu pedido sale después</td></tr></tbody></table><p class="ut-nota">Las opciones exactas te las muestra Mercado Pago al pagar y pueden cambiar según el monto.</p></section>';
    echo '<section class="ut-blq ut-dosc"><div><h2>Tu tarjeta</h2><ul><li>Se escribe en Mercado Pago, no en nuestra página.</li><li>No la vemos ni la guardamos.</li><li>Nunca te la pediremos por correo, WhatsApp o Telegram.</li></ul></div><div><h2>Si el pago no pasa</h2><ul><li>Revisa que los datos y el saldo estén bien.</li><li>Prueba con otra forma de pago: tu carrito se conserva.</li><li>Si se cobró y no ves tu pedido, escríbenos con la hora y el monto.</li></ul></div></section>'; uotg_contacto();
}

function uotg_acerca() {
    uotg_cab('Somos los de las ofertas', 'UltraOfertas busca y publica ofertas para México. Esta es nuestra propia tienda.', 'pag-acerca.webp');
    echo '<section class="ut-blq ut-dosc"><div><h2>Dos cosas distintas</h2><p><b>UltraOfertas.mx</b> reúne ofertas y cupones de otras tiendas. Tú compras allá y a veces recibimos una comisión.</p><p><b>Esta tienda</b> vende productos con nuestro nombre. Aquí respondemos nosotros por tu compra.</p></div><div><h2>Cómo trabajamos</h2><p>No tenemos una bodega propia. Elegimos productos de proveedores que ya los tienen en México, y ellos los envían.</p><p>Por eso no todos los paquetes salen del mismo lugar, y por eso revisamos existencias antes de publicar.</p></div></section>';
    echo '<section class="ut-blq"><h2>Lo que puedes esperar</h2><ul class="ut-prom"><li><b>Precios sin trucos.</b> Si ves un precio anterior tachado, es el que tuvo aquí.</li><li><b>Nada de números inflados.</b> «Vendidos» y «quedan» salen de los pedidos y las existencias.</li><li><b>Un lugar a donde escribir.</b> Contestamos en info@ultraofertas.mx.</li></ul></section>';
    echo '<section class="ut-duo"><a class="v" href="' . esc_url(uot_url('vende')) . '"><b>Vende con nosotros</b><em>Si tienes un negocio, puedes abrir tu tienda aquí.</em><i>Conoce cómo</i></a><a class="a" href="https://ultraofertas.mx/canales"><b>Recibe las ofertas</b><em>Tenemos canales gratis de WhatsApp y Telegram.</em><i>Ver los canales</i></a></section>';
}

function uotg_doc($t, $intro, $sec, $act) {
    uotg_cab($t, $intro); $m = ''; $c = ''; $i = 0;
    foreach ($sec as $k => $h) { $i++; $m .= '<li><a href="#s' . $i . '">' . esc_html($k) . '</a></li>'; $c .= '<section id="s' . $i . '"><h2>' . $i . '. ' . esc_html($k) . '</h2>' . wp_kses_post($h) . '</section>'; }
    echo '<div class="ut-doc"><nav aria-label="Contenido"><b>Contenido</b><ol>' . $m . '</ol></nav><article><p class="ut-nota">Última actualización: ' . esc_html($act) . '</p>' . $c . '</article></div>';
}
function uotg_resp() { $r = trim((string) get_option('uot_responsable', '')); return $r !== '' ? esc_html($r) : 'el titular de UltraOfertas México (ultraofertas.mx). Su nombre completo, RFC y domicilio se publicarán en esta sección antes de recibir el primer pago'; }

function uotg_terminos_y_condiciones() {
    uotg_doc('Términos y condiciones', 'Las reglas para comprar aquí, escritas para que se entiendan.', array(
        'Quiénes somos' => '<p>Esta tienda (tienda.ultraofertas.mx) la opera ' . uotg_resp() . '. Contacto: info@ultraofertas.mx.</p><p>Al comprar aceptas estos términos. Si algo no te queda claro, pregúntanos antes de pagar.</p>',
        'Productos y existencias' => '<p>Describimos cada producto con la información del proveedor. El color puede verse distinto según tu pantalla.</p><p>Las existencias cambian. Si algo se agota después de que pagaste, te avisamos y te devolvemos todo tu dinero, o lo cambiamos si tú quieres.</p>',
        'Precios' => '<p>Los precios están en pesos mexicanos e incluyen IVA. El envío se suma aparte y lo ves antes de pagar.</p><p>Vale el precio que aparece cuando confirmas tu pedido. Si hubo un error evidente de captura, te escribimos: puedes aceptar el precio correcto o cancelar sin costo.</p>',
        'Pagos' => '<p>Los pagos los procesa Mercado Pago con sus propias condiciones. No recibimos ni guardamos los datos de tu tarjeta.</p><p>Tu pedido se confirma cuando Mercado Pago aprueba el pago.</p>',
        'Envíos' => '<p>Enviamos dentro de México por paquetería. Los tiempos son estimados y dependen de la paquetería y de tu dirección.</p><p>Tú respondes de que la dirección esté bien escrita. Más detalles en <a href="' . esc_url(uot_url('envios-y-devoluciones')) . '">Envíos y devoluciones</a>.</p>',
        'Devoluciones y garantía' => '<p>Tienes 30 días desde tu compra para pedir una devolución. Si el producto llegó dañado, incompleto o equivocado, pagamos el regreso.</p><p>Estos plazos no quitan los derechos que te da la Ley Federal de Protección al Consumidor.</p>',
        'Vendedores independientes' => '<p>Algunos productos pueden ser de otros comercios. Su nombre aparece en la ficha. Te ayudamos si tienes un problema con ellos.</p>',
        'Ofertas de otras tiendas' => '<p>Los productos marcados «En otra tienda» llevan a UltraOfertas.mx y de ahí a otro sitio. Esa compra es con esa tienda y se rige por sus términos. Podemos recibir una comisión, sin costo para ti.</p>',
        'Tu cuenta' => '<p>Cuida tu contraseña. Podemos cerrar cuentas que se usen para fraude o para dañar a otras personas.</p>',
        'Quejas' => '<p>Escríbenos primero a info@ultraofertas.mx. También puedes acudir a la <a href="https://www.gob.mx/profeco">PROFECO</a>.</p>',
        'Cambios' => '<p>Si cambiamos estos términos, publicamos la nueva fecha aquí. A tu pedido se le aplican los que estaban vigentes cuando lo hiciste.</p>'), '28 de diciembre de 2026');
}
function uotg_aviso_de_privacidad() {
    uotg_doc('Aviso de privacidad', 'Qué datos usamos, para qué y cómo pedir que los borremos.', array(
        'Responsable' => '<p>El responsable de tus datos es ' . uotg_resp() . '. Contacto: info@ultraofertas.mx.</p>',
        'Qué datos usamos' => '<ul><li><b>Para tu pedido:</b> nombre, correo, teléfono y dirección de entrega.</li><li><b>Si creas una cuenta:</b> correo, contraseña cifrada e historial de pedidos.</li><li><b>Si pides una devolución:</b> el motivo y lo que nos cuentes.</li><li><b>Si quieres vender:</b> los datos de tu negocio que pongas en la solicitud.</li></ul><p>No pedimos datos sensibles. Los de tu tarjeta los recibe Mercado Pago, no nosotros.</p>',
        'Para qué los usamos' => '<p>Son necesarios para cobrar, enviar tu pedido, avisarte de su avance, atender devoluciones y cumplir obligaciones fiscales.</p><p>No los usamos para mandarte publicidad si no la pediste.</p>',
        'Con quién los compartimos' => '<ul><li>El proveedor que prepara tu pedido.</li><li>La paquetería que lo entrega.</li><li>Mercado Pago, para el cobro.</li><li>Las autoridades, cuando la ley lo exija.</li></ul><p>No vendemos tus datos.</p>',
        'Cookies y tu navegador' => '<p>Usamos cookies para recordar tu carrito y tu sesión. Sin ellas la tienda no funciona.</p><p>Otra cookie, «uo_junta», recuerda por dos días qué envíos ya lleva tu carrito. Así, aquí y en ultraofertas.mx te decimos qué productos se suman sin pagar otro envío. No dice quién eres.</p><p>«Sigue viendo» guarda en tu propio navegador los últimos productos que abriste. Esa lista no nos llega y se borra al limpiar los datos del sitio.</p>',
        'Tus derechos' => '<p>Puedes pedir ver tus datos, corregirlos, borrarlos u oponerte a que los usemos (derechos ARCO), y retirar tu permiso. Escribe a info@ultraofertas.mx con tu nombre, el correo de tu cuenta y lo que necesitas. Podemos pedirte que confirmes tu identidad.</p><p>Hay datos de tus compras que debemos conservar por ley durante un tiempo.</p>',
        'Cambios a este aviso' => '<p>Si lo cambiamos, publicamos aquí la nueva versión con su fecha.</p>'), '28 de diciembre de 2026');
}

/* ---------- Rastrear pedido: el buscador es de uo-gestion; aquí va el marco ---------- */
add_filter('the_content', function ($c) {
    if (!is_page('rastrear-pedido') || !in_the_loop() || !is_main_query()) { return $c; }
    ob_start(); echo '<div class="ut-rastreo">'; uotg_cab('¿Dónde va mi pedido?', 'Escribe tu número de pedido y el correo con el que compraste.', 'pag-envios.webp'); echo $c;
    echo '<section class="ut-blq"><h2>Qué significa cada paso</h2>'; uotg_ruta(); echo '</section><section class="ut-blq ut-dosc"><div><h2>¿Y mi número de pedido?</h2><p>Está en el correo de confirmación. Si no lo ves, revisa la carpeta de no deseados.</p></div><div><h2>¿Tienes cuenta?</h2><p>Todos tus pedidos están juntos en <a href="' . esc_url(wc_get_account_endpoint_url('orders')) . '">Mis pedidos</a>.</p></div></section>'; uotg_contacto(); echo '</div>';
    return ob_get_clean();
}, 99);

/* ---------- Mi cuenta ---------- */
add_filter('woocommerce_account_menu_items', function ($m) { unset($m['downloads']); if (isset($m['dashboard'])) { $m['dashboard'] = 'Resumen'; } if (isset($m['edit-account'])) { $m['edit-account'] = 'Datos y contraseña'; } return $m; }, 99);
add_action('woocommerce_account_dashboard', function () {
    $l = array(array(wc_get_account_endpoint_url('orders'), 'Mis pedidos', 'Estado, guía y devoluciones', 'M4 7h16v13H4zM8 7a4 4 0 0 1 8 0'), array(wc_get_account_endpoint_url('edit-address'), 'Direcciones', 'A dónde te enviamos', 'M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11zM12 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4z'), array(wc_get_account_endpoint_url('edit-account'), 'Datos y contraseña', 'Nombre, correo y acceso', 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 21a8 8 0 0 1 16 0'), array(uot_url('ayuda'), 'Ayuda', 'Pagos, envíos y devoluciones', 'M4 5h16v11H9l-5 4z'));
    echo '<div class="ut-cta">'; foreach ($l as $x) { echo '<a href="' . esc_url($x[0]) . '">' . uot_icon($x[3], '#E8480C', 30) . '<b>' . esc_html($x[1]) . '</b><span>' . esc_html($x[2]) . '</span></a>'; } echo '</div>';
}, 1);

/* ---------- Direcciones que la gente escribe o que quedaron en textos viejos, y página de error útil ---------- */
add_action('template_redirect', function () {
    if (!is_404()) { return; }
    $r = trim((string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/');
    if ($r === 'mismo-envio') { return; } /* la pinta catalogo.php */
    $a = array('mi-cuenta' => 'my-account', 'cuenta' => 'my-account', 'pedidos' => 'my-account/orders', 'mis-pedidos' => 'my-account/orders', 'carrito' => 'cart', 'pagar' => 'checkout', 'finalizar-compra' => 'checkout', 'tienda' => '', 'ofertas' => 'ofertas-del-dia', 'vender' => 'vende', 'seguimiento' => 'rastrear-pedido', 'terminos' => 'terminos-y-condiciones', 'privacidad' => 'aviso-de-privacidad', 'devoluciones' => 'envios-y-devoluciones', 'envios' => 'envios-y-devoluciones', 'contacto' => 'ayuda');
    if (isset($a[$r])) { wp_safe_redirect($a[$r] === '' ? home_url('/') : uot_url($a[$r]), 301); exit; }
    status_header(404); nocache_headers(); get_header(); echo '<div class="ut ut-pg">'; uotg_cab('Esta página ya no está', 'Quizá el producto se retiró o la dirección cambió. Busca arriba o entra al catálogo.', 'pag-ayuda.webp');
    echo '<p><a class="ut-bot" href="' . esc_url(uot_url('catalogo')) . '">Ver el catálogo</a></p>' . uot_fila('Recién llegados', uot_prods(array('limit' => 12)), uot_url('lo-nuevo')) . '</div>'; get_footer(); exit;
}, 7);
add_filter('body_class', function ($c) { if (is_page('rastrear-pedido')) { $c[] = 'ut-lim'; } return $c; });
/* En el panel del vendedor hay enlaces con ?uo=…&p=ID; WordPress tomaba esa «p» como entrada y daba error 404. */
add_filter('request', function ($q) { if (isset($_GET['uo'], $q['p']) && !empty($q['pagename'])) { unset($q['p']); } return $q; });
