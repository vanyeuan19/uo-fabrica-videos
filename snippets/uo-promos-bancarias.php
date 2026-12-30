/*
 * UO-BLACKFRIDAY (antes UO-BUENFIN) · Promos bancarias: calculadora, enlace afiliado y tabla automatica
 * 13 nov 2026 (Cowork, sesion uo-13nov-buenfin).
 *
 * Una sola base de promociones (uopb_promos) alimenta tres piezas:
 *  1. [uo_calculadora_bancaria]  calculadora + generador de enlace afiliado.
 *  2. Tabla automatica en cada oferta (post) con precio y tienda reconocida.
 *  3. Redirector /?uopb_ir=<base64url> con lista blanca de tiendas: afilia y redirige
 *     por wp_redirect, asi pasa por toda la cadena del sitio (Amazon 328, Soicos 325,
 *     Awin 326, AliExpress 355, subID 343, contador 341).
 * Las fechas las evalua el navegador del visitante (hora de CDMX), asi la cache de
 * Cloudflare no deja promos vencidas a la vista.
 * Escotillas: opcion uopb_off (todo) y uopb_tabla_off (solo la tabla automatica).
 * v1.6 (30 dic 2026): si UO-CALCULADORA (uopc_on) está activa, ella pinta botón, ventana, cuadro y código corto; aquí siguen los datos, el precio y el enlace.
 * v1.5: Black Friday 2026: nuevas promos, UOPB_FIN 30 nov, textos Black Friday, boton flotante hasta 30 nov. v1.4: cupones que faltaban (Mifel, Afirme, Openbank, BanCoppel en Amazon; Santander, Banorte, HSBC, Scotiabank, Afirme en Mercado Libre), Invex a 10%, y no se suman cupon y bonificacion de plazos incompatibles.
 * v1.3: enlaces cortos (link.amazon, amzlinks.in) se siguen con GET salto a salto; precio automatico ya funciona con ellos.
 * v1.2: boton flotante en todo el sitio (popup), boton grande de compra, sin promos sin tope en el primer puesto.
 * v1.1: precio automatico al pegar el enlace (admin-ajax.php?action=uopb_precio&b=<base64url>).
 * Estado: admin-ajax.php?action=uopb_estado[&post=<id>]
 */
if (!defined('ABSPATH')) { return; }
if (get_option('uopb_off')) { return; }

if (!defined('UOPB_FIN')) { define('UOPB_FIN', '2026-11-30 23:59:59'); }
if (!defined('UOPB_TAG_MX')) { define('UOPB_TAG_MX', '19366245-20'); }
if (!defined('UOPB_TAG_US')) { define('UOPB_TAG_US', 'sergioechi-20'); }

function uopb_tiendas() {
	return array(
		'amazon'       => array('Amazon', array('amazon.com.mx', 'amazon.com', 'amzn.to', 'amzn.com', 'a.co', 'amzn.eu', 'link.amazon')),
		'mercadolibre' => array('Mercado Libre', array('mercadolibre.com.mx', 'mercadolibre.com', 'meli.la')),
		'walmart'      => array('Walmart', array('walmart.com.mx')),
		'bodega'       => array('Bodega Aurrera', array('bodegaaurrera.com.mx')),
		'sams'         => array("Sam's Club", array('sams.com.mx')),
		'liverpool'    => array('Liverpool', array('liverpool.com.mx')),
		'palacio'      => array('El Palacio de Hierro', array('elpalaciodehierro.com')),
		'sears'        => array('Sears', array('sears.com.mx')),
		'sanborns'     => array('Sanborns', array('sanborns.com.mx')),
		'suburbia'     => array('Suburbia', array('suburbia.com.mx')),
		'coppel'       => array('Coppel', array('coppel.com')),
		'homedepot'    => array('The Home Depot', array('homedepot.com.mx')),
		'chedraui'     => array('Chedraui', array('chedraui.com.mx')),
		'soriana'      => array('Soriana', array('soriana.com')),
		'costco'       => array('Costco', array('costco.com.mx')),
		'samsung'      => array('Samsung', array('samsung.com')),
		'macstore'     => array('MacStore', array('macstoreonline.com.mx')),
		'ishop'        => array('iShop', array('ishopmixup.com')),
		'elektra'      => array('Elektra', array('elektra.com.mx')),
		'officedepot'  => array('Office Depot', array('officedepot.com.mx')),
		'aliexpress'   => array('AliExpress', array('aliexpress.com', 'aliexpress.us', 's.click.aliexpress.com')),
		'shein'        => array('SHEIN', array('shein.com.mx', 'shein.com')),
		'claroshop'    => array('Claro Shop', array('claroshop.com')),
		'otra'         => array('Otra tienda', array('nike.com', 'adidas.mx', 'apple.com', 'lenovo.com', 'hp.com', 'dell.com', 'sephora.com.mx', 'petco.com.mx', 'gandhi.com.mx', 'officemax.com.mx', 'motorola.com', 'lg.com', 'xiaomi.com')),
	);
}

function uopb_bancos() {
	return array(
		'bbva' => 'BBVA', 'banamex' => 'Banamex', 'santander' => 'Santander', 'hsbc' => 'HSBC',
		'banorte' => 'Banorte', 'scotiabank' => 'Scotiabank', 'invex' => 'Invex / Walmart Invex',
		'access' => 'Amazon Access', 'amex' => 'American Express', 'nu' => 'Nu',
		'mercadopago' => 'Mercado Pago', 'bancoppel' => 'BanCoppel', 'afirme' => 'Afirme', 'mifel' => 'Mifel', 'openbank' => 'Openbank', 'didi' => 'DiDi', 'kueski' => 'Kueski Pay', 'falabella' => 'Falabella Soriana', 'mercadocredito' => 'Mercado Crédito', 'liverpool' => 'Liverpool Activa', 'sears' => 'Tarjeta Sears', 'coppel' => 'Coppel',
	);
}

/*
 * k: cupon (descuento inmediato en el carrito) | bonif (porcentaje que llega al estado de cuenta)
 *    | fijo (monto fijo al estado de cuenta) | info (sin ahorro, beneficio de pago)
 * msi: lista de plazos validos (0 = una sola exhibicion) o '*' = cualquiera
 * t: tiendas o array('*') = comercios participantes del banco
 * acc: el minimo es acumulado en el periodo (no por ticket)
 * niv: niveles opcionales [etiqueta => %]
 * g: grupo excluyente (solo cuenta el mejor del grupo)
 */
function uopb_promos() {
	$bf = array('2026-11-26', '2026-11-30');
	$plazos_6 = array(6, 9, 12, 13, 15, 18, 20, 24);
	$bf = array('2026-11-26', '2026-11-30'); $p = array( array('id' => 'bf-liv-activa', 'b' => 'liverpool', 'k' => 'bonif', 'p' => 15, 'min' => 0, 'tope' => 0, 'msi' => '*', 'd' => $bf, 't' => array('liverpool'), 'n' => 'Cashback Liverpool Activa. Minimo y tope sin publicar.'), array('id' => 'bf-sears', 'b' => 'sears', 'k' => 'bonif', 'p' => 10, 'min' => 0, 'tope' => 0, 'msi' => '*', 'd' => $bf, 't' => array('sears'), 'n' => '10% con Tarjeta Sears / Credito Sears; 15% en moda. Minimo y tope sin publicar.'), array('id' => 'bf-hd-bnmx', 'b' => 'banamex', 'k' => 'bonif', 'p' => 15, 'min' => 8500, 'tope' => 0, 'msi' => array(12), 'd' => array('2026-11-26', '2026-11-30'), 't' => array('homedepot'), 'n' => 'Bonificacion en The Home Depot. $8,500 por ticket. Tope sin publicar. Con Tarjeta THD Banamex tambien a 12–18 MSI.'), array('id' => 'bf-hd-bbva', 'b' => 'bbva', 'k' => 'bonif', 'p' => 15, 'min' => 10000, 'tope' => 5000, 'msi' => array(13), 'd' => array('2026-11-26', '2026-11-30'), 't' => array('homedepot'), 'n' => 'Bonificacion en The Home Depot. Tope $5,000 por dia y cliente.'), array('id' => 'bf-hd-bnrt', 'b' => 'banorte', 'k' => 'bonif', 'p' => 15, 'min' => 8500, 'tope' => 0, 'msi' => array(12), 'd' => array('2026-11-26', '2026-11-30'), 't' => array('homedepot'), 'n' => 'Bonificacion en The Home Depot. $8,500 por ticket. Tope sin publicar.'), array('id' => 'bf-coppel-1a', 'b' => 'coppel', 'k' => 'bonif', 'p' => 10, 'min' => 0, 'tope' => 0, 'msi' => '*', 'd' => array('2026-11-26', '2026-12-01'), 't' => array('coppel'), 'n' => 'Primera compra digital en Coppel. Minimo y tope sin publicar.'), array('id' => 'bf-coppel-30d', 'b' => 'coppel', 'k' => 'info', 'p' => 0, 'min' => 0, 'tope' => 0, 'msi' => '*', 'd' => array('2026-11-26', '2026-12-01'), 't' => array('coppel'), 'n' => '30 dias sin intereses en ropa y calzado; plazos 12–36 meses.'),  array('id' => 'bf-wm-12', 'b' => array('bbva', 'invex'), 'k' => 'cupon', 'cod' => 'WB12CYBER26', 'p' => 15, 'min' => 7000, 'tope' => 0, 'msi' => array(12), 'd' => array('2026-11-24', '2026-11-30'), 't' => array('walmart'), 'n' => 'Cupon de Walmart a 12 MSI. Solo en linea/app. Tope sin publicar.'), array('id' => 'bf-wm-18', 'b' => array('bbva', 'invex'), 'k' => 'cupon', 'cod' => 'WB18CYBER26', 'p' => 15, 'min' => 7000, 'tope' => 0, 'msi' => array(18), 'd' => array('2026-11-24', '2026-11-30'), 't' => array('walmart'), 'n' => 'Cupon de Walmart a 18 MSI. Solo en linea/app. Tope sin publicar.'), array('id' => 'bf-wm-bnmx', 'b' => 'banamex', 'k' => 'cupon', 'cod' => 'WBCYBER24N', 'p' => 10, 'min' => 5000, 'tope' => 0, 'msi' => array(9), 'd' => array('2026-11-24', '2026-11-30'), 't' => array('walmart'), 'n' => 'Cupon de Walmart a 9 MSI. Solo en linea/app. La pagina oficial dice 10% en el titulo y 15% en el paso 6; se cargo 10%. Tope sin publicar.'), array('id' => 'bf-wm-sant', 'b' => 'santander', 'k' => 'cupon', 'cod' => 'WBSANCW', 'p' => 10, 'min' => 5000, 'tope' => 0, 'msi' => array(9), 'd' => array('2026-11-24', '2026-11-30'), 't' => array('walmart'), 'n' => 'Cupon de Walmart a 9 MSI. Solo en linea/app. La pagina oficial dice 10% en el titulo y 15% en el paso 6; se cargo 10%. Tope sin publicar.'), array('id' => 'bf-bbva-mar', 'b' => 'bbva', 'k' => 'info', 'p' => 0, 'min' => 3500, 'tope' => 0, 'msi' => array(0), 'd' => array('2026-11-27', '2026-11-27'), 't' => array('*'), 'reg' => 1, 'n' => 'Solo hoy 27 nov: compra de contado y empieza a pagar en marzo 2027 a 3 MSI (activala en la app BBVA).'), array('id' => 'bf-bbva-cm', 'b' => 'bbva', 'k' => 'bonif', 'p' => 10, 'min' => 5000, 'tope' => 2500, 'msi' => array(6, 9, 12, 15, 18, 24), 'd' => array('2026-11-30', '2026-11-30'), 't' => array('*'), 'n' => 'Solo Cyber Monday 30 nov. Bonificacion 10%, tope $2,500 por dia y cliente. Plazo 6–24 MSI segun bbva.mx (LiquidAhorros dice 6–15).'), array('id' => 'bf-bnrt-dig', 'b' => 'banorte', 'k' => 'bonif', 'p' => 10, 'min' => 8000, 'tope' => 3000, 'msi' => array(3, 6, 9, 12, 13, 15, 18, 20, 24), 'd' => array('2026-11-27', '2026-11-30'), 't' => array('amazon', 'mercadolibre', 'palacio', 'liverpool', 'suburbia', 'sears', 'sanborns', 'macstore', 'ishop'), 'reg' => 1, 'n' => 'Tarjeta digital Banorte; activar en banorte.com/tutarjetafavorita. $8,000 por ticket, tope $3,000 por cliente. Excluye Banorte Basica, Conmigo, Corporativa, Empuje Negocios, Negocios y Empresas, RappiCard y VA Credito.'), array('id' => 'bf-sor-bnrt-pp', 'b' => 'banorte', 'k' => 'bonif', 'p' => 10, 'min' => 8000, 'tope' => 0, 'msi' => array(3, 6, 9, 12, 15, 18), 'd' => array('2026-11-27', '2026-11-30'), 't' => array('soriana'), 'n' => 'Tarjeta digital Banorte via PayPal en Soriana. Tope sin publicar.'), array('id' => 'bf-sor-fal', 'b' => 'falabella', 'k' => 'bonif', 'p' => 20, 'min' => 1000, 'tope' => 1000, 'msi' => '*', 'd' => array('2026-11-20', '2026-11-30'), 't' => array('soriana'), 'reg' => 1, 'n' => 'Cashback Falabella Soriana Mastercard (dinero electronico). Inscripcion por WhatsApp #OnlineFalabella.'), array('id' => 'bf-sams-bbva500', 'b' => 'bbva', 'k' => 'fijo', 'f' => 500, 'min' => 5000, 'tope' => 500, 'msi' => array(12, 18), 'd' => array('2026-11-27', '2026-11-27'), 't' => array('sams'), 'n' => '$500 de bonificacion solo hoy 27 nov (350 bonificaciones).'),  array('id' => 'bf-ml-mp', 'b' => 'mercadopago', 'k' => 'cupon', 'cod' => 'TCMPBFY', 'p' => 10, 'min' => 4000, 'tope' => 500, 'msi' => '*', 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Tarjeta de Credito Mercado Pago, hasta 24 MSI.'), array('id' => 'bf-ml-mc', 'b' => 'mercadocredito', 'k' => 'cupon', 'cod' => 'CREDITOBFY', 'p' => 10, 'min' => 3000, 'tope' => 500, 'msi' => '*', 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Mercado Credito. Plazo sin especificar en la fuente.'), array('id' => 'bf-ml-amex', 'b' => 'amex', 'k' => 'cupon', 'cod' => 'AMEXBFY', 'p' => 10, 'min' => 5000, 'tope' => 600, 'msi' => array(0, 3), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre a 1 o 3 MSI.'), array('id' => 'bf-ml-didi', 'b' => 'didi', 'k' => 'cupon', 'cod' => 'DIDIBFY', 'p' => 15, 'min' => 3000, 'tope' => 500, 'msi' => array(0), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre, solo a una exhibicion.'), array('id' => 'bf-ml-afirme', 'b' => 'afirme', 'k' => 'cupon', 'cod' => 'AFRMBFY', 'p' => 15, 'min' => 3000, 'tope' => 1000, 'msi' => array(0, 3, 6, 9, 12), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre. La fuente lista 1, 3, 6, 9 y 12 MSI.'), array('id' => 'bf-ml-mifel', 'b' => 'mifel', 'k' => 'cupon', 'cod' => 'MIFEBFY', 'p' => 15, 'min' => 3500, 'tope' => 1000, 'msi' => array(3, 6, 9, 12), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre, combinable con MSI.'), array('id' => 'bf-ml-fal', 'b' => 'falabella', 'k' => 'bonif', 'p' => 15, 'min' => 0, 'tope' => 0, 'msi' => '*', 'd' => array('2026-11-20', '2026-11-30'), 't' => array('mercadolibre'), 'n' => 'Cashback Falabella Soriana Mastercard. Minimo y tope sin verificar en la fuente.'), array('id' => 'bf-ml-nu', 'b' => 'nu', 'k' => 'info', 'p' => 0, 'min' => 3000, 'tope' => 0, 'msi' => array(6, 9, 12, 15, 18, 24), 'd' => array('2026-11-13', '2026-11-30'), 't' => array('*'), 'reg' => 1, 'n' => 'Bonificacion Nu de $300 a $100,000 segun el monto acumulado (tramos sin verificar en la fuente). Desde 6 MSI. Compras 13–30 nov.'), array('id' => 'bf-mp-friday15', 'b' => array('afirme', 'mercadocredito'), 'k' => 'cupon', 'cod' => 'FRIDAYMP', 'p' => 15, 'min' => 2500, 'tope' => 800, 'msi' => '*', 'd' => array('2026-11-26', '2026-11-30'), 't' => array('mercadolibre'), 'n' => 'Pagando con Mercado Pago en cualquier tienda que cobre con MP (hora Centro).'), array('id' => 'bf-mp-friday10', 'b' => array('banamex', 'bbva', 'amex', 'hsbc', 'santander', 'mercadopago'), 'k' => 'cupon', 'cod' => 'FRIDAYMP', 'p' => 10, 'min' => 2500, 'tope' => 800, 'msi' => '*', 'd' => array('2026-11-26', '2026-11-30'), 't' => array('mercadolibre'), 'n' => 'Pagando con Mercado Pago en cualquier tienda que cobre con MP (hora Centro). Incluye tarjeta MP y saldo.'),  array('id' => 'bf-amz-acc2', 'b' => 'access', 'k' => 'cupon', 'cod' => 'ACCESS2DA20', 'p' => 20, 'min' => 500, 'tope' => 300, 'msi' => array(0), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Segunda compra con Amazon Access. Tope solo en LiquidAhorros.'), array('id' => 'bf-amz-kueski', 'b' => 'kueski', 'k' => 'info', 'p' => 0, 'min' => 2000, 'tope' => 200, 'msi' => '*', 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon Kueski Pay (KUESKIMANIA). % sin especificar en la fuente; tope $200.'), array('id' => 'bf-amz-fal', 'b' => 'falabella', 'k' => 'bonif', 'p' => 15, 'min' => 1000, 'tope' => 1000, 'msi' => '*', 'd' => array('2026-11-26', '2026-11-30'), 't' => array('amazon'), 'reg' => 1, 'n' => 'Bonificacion Falabella Soriana. Registro por WhatsApp.'), array('id' => 'bf-amz-didi', 'b' => 'didi', 'k' => 'bonif', 'p' => 15, 'min' => 0, 'tope' => 500, 'msi' => array(0), 'd' => $bf, 't' => array('amazon'), 'reg' => 1, 'n' => 'Bonificacion DiDi Card. Registro en la app.'), array('id' => 'bf-amz-bbva-biz', 'b' => 'bbva', 'k' => 'bonif', 'p' => 15, 'min' => 12000, 'tope' => 2000, 'msi' => array(15), 'd' => $bf, 't' => array('amazon'), 'n' => 'Amazon Business. Sin codigo verificado en la fuente.'), array('id' => 'bf-ml-bbva', 'b' => 'bbva', 'k' => 'cupon', 'cod' => 'BBVABFY', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => array(6, 9), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre a 6 o 9 MSI. Verificado en vivo en mercadolibre.com.mx/ofertas/bbva. 10,000 cupones; no acumulable con otros cupones.'), array('id' => 'bf-ml-bnrt', 'b' => 'banorte', 'k' => 'cupon', 'cod' => 'BNRTBFY', 'p' => 10, 'min' => 3500, 'tope' => 500, 'msi' => array(0), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre, solo a una exhibicion (credito y debito).'), array('id' => 'bf-ml-sant', 'b' => 'santander', 'k' => 'cupon', 'cod' => 'SANTBFY', 'p' => 10, 'min' => 3000, 'tope' => 500, 'msi' => array(3, 6, 9, 12), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre, combinable con MSI.'), array('id' => 'bf-ml-bnmx', 'b' => 'banamex', 'k' => 'cupon', 'cod' => 'BNMXBFY', 'p' => 10, 'min' => 4000, 'tope' => 500, 'msi' => array(3), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre a 3 MSI. Codigo BNMXBFY (Chulapalooza, Gadgets y El Ofertologo coinciden; un post de FB escribe BNMBXBFY).'), array('id' => 'bf-ml-hsbc', 'b' => 'hsbc', 'k' => 'cupon', 'cod' => 'HSBCBFY', 'p' => 15, 'min' => 3000, 'tope' => 500, 'msi' => array(0, 3), 'd' => $bf, 't' => array('mercadolibre'), 'n' => 'Cupon en Mercado Libre de contado o a 3 MSI.'),  array('id' => 'bf-amz-bbva', 'b' => 'bbva', 'k' => 'cupon', 'cod' => 'BBVAPAVO', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => array(3, 6, 9, 12, 15), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon, combinable con MSI. La fuente lista 26, 28 y 29 nov (no confirma el 27 nov).'), array('id' => 'bf-amz-bnmx', 'b' => 'banamex', 'k' => 'cupon', 'cod' => 'BNMXT526', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => '*', 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon. La fuente lista 26, 28 y 29 nov (no confirma el 27 nov). Plazo sin especificar en la fuente.'), array('id' => 'bf-amz-sant', 'b' => 'santander', 'k' => 'cupon', 'cod' => 'SANTT526', 'p' => 15, 'min' => 3500, 'tope' => 1000, 'msi' => array(3, 6, 9, 12), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon, combinable con MSI.'), array('id' => 'bf-amz-bnrt', 'b' => 'banorte', 'k' => 'cupon', 'cod' => 'BNRTT526', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => array(0), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon, solo a una exhibicion (credito y debito).'), array('id' => 'bf-amz-hsbc', 'b' => 'hsbc', 'k' => 'cupon', 'cod' => 'HSBCT526', 'p' => 10, 'min' => 3500, 'tope' => 750, 'msi' => array(3, 6, 9, 12), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon, combinable con MSI.'), array('id' => 'bf-amz-invex', 'b' => 'invex', 'k' => 'cupon', 'cod' => 'INVEXPAVO', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => array(3, 6, 9, 12), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon, combinable con MSI.'), array('id' => 'bf-amz-bcplc', 'b' => 'bancoppel', 'k' => 'cupon', 'cod' => 'BCOPPAVOC', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => array(3, 6, 9, 12), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon con tarjeta de credito BanCoppel.'), array('id' => 'bf-amz-bcpld', 'b' => 'bancoppel', 'k' => 'cupon', 'cod' => 'BCOPPAVOD', 'p' => 10, 'min' => 1000, 'tope' => 300, 'msi' => array(0), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon solo con debito BanCoppel (LiquidAhorros).'), array('id' => 'bf-amz-afirme', 'b' => 'afirme', 'k' => 'cupon', 'cod' => 'AFIRMEPAVO', 'p' => 10, 'min' => 4500, 'tope' => 500, 'msi' => '*', 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Cupon en Amazon. Tope $500 segun Promodescuentos; LiquidAhorros dice $1,000.'), array('id' => 'bf-amz-acc1', 'b' => 'access', 'k' => 'cupon', 'cod' => 'ACCESST526', 'p' => 15, 'min' => 500, 'tope' => 300, 'msi' => array(0), 'd' => array('2026-11-26', '2026-11-29'), 't' => array('amazon'), 'n' => 'Primera compra con Amazon Access. Tope solo en LiquidAhorros.'), 
	);
	return apply_filters('uopb_promos', $p);
}

function uopb_tienda_de_host($host) {
	$host = strtolower(preg_replace('/^www\./', '', (string) $host));
	if ($host === '') { return ''; }
	foreach (uopb_tiendas() as $id => $t) {
		foreach ($t[1] as $d) {
			if ($host === $d || substr($host, -strlen('.' . $d)) === '.' . $d) { return $id; }
		}
	}
	return '';
}

/* Desenvuelve enlaces de redes (digidip, soicos, awin, admitad, el redirector propio...) */
function uopb_desenvuelve($url, $vueltas = 0) {
	$url = trim((string) $url);
	if ($vueltas > 3 || $url === '') { return $url; }
	$h = strtolower((string) parse_url($url, PHP_URL_HOST));
	if ($h && uopb_tienda_de_host($h) !== '') { return $url; }
	$q = (string) parse_url($url, PHP_URL_QUERY);
	if ($q === '') { return $url; }
	parse_str($q, $a);
	foreach (array('dl', 'url', 'ued', 'murl', 'u', 'p', 'destination', 'r', 'redirect', 'to', 'link') as $k) {
		if (!empty($a[$k]) && is_string($a[$k]) && preg_match('#^https?%3A|^https?://#i', $a[$k])) {
			$v = $a[$k];
			if (stripos($v, 'http%3A') === 0 || stripos($v, 'https%3A') === 0) { $v = rawurldecode($v); }
			return uopb_desenvuelve($v, $vueltas + 1);
		}
	}
	return $url;
}

function uopb_precio_num($v) {
	$v = (string) $v;
	if ($v === '') { return 0; }
	$v = preg_replace('/[^0-9.,]/', '', $v);
	if (preg_match('/,\d{2}$/', $v) && strpos($v, '.') !== false) { $v = str_replace('.', '', $v); $v = str_replace(',', '.', $v); }
	$v = str_replace(',', '', $v);
	return (float) $v;
}

function uopb_datos_post($post_id) {
	$precio = 0;
	foreach (array('rehub_offer_product_price', 'rehub_main_product_price', '_price') as $k) {
		$precio = uopb_precio_num(get_post_meta($post_id, $k, true));
		if ($precio > 0) { break; }
	}
	$url = '';
	foreach (array('_uopm_product_url_orig', 'rehub_offer_product_url', '_uopm_final_url', 'rehub_main_product_url') as $k) {
		$v = (string) get_post_meta($post_id, $k, true);
		if ($v !== '') {
			$v = uopb_desenvuelve($v);
			if (uopb_tienda_de_host(parse_url($v, PHP_URL_HOST)) !== '') { $url = $v; break; }
			if ($url === '') { $url = $v; }
		}
	}
	$tienda = $url ? uopb_tienda_de_host(parse_url($url, PHP_URL_HOST)) : '';
	if ($tienda === '' || $tienda === 'otra') {
		$terms = get_the_terms($post_id, 'dealstore');
		if ($terms && !is_wp_error($terms)) {
			foreach ($terms as $t) {
				$s = strtolower($t->slug . ' ' . $t->name);
				foreach (uopb_tiendas() as $id => $tt) {
					$nom = strtolower(remove_accents($tt[0]));
					if ($id !== 'otra' && (strpos($s, $id) !== false || strpos(remove_accents($s), $nom) !== false)) { $tienda = $id; break 2; }
				}
				if (strpos($s, 'mercado') !== false) { $tienda = 'mercadolibre'; break; }
			}
		}
	}
	return array('precio' => $precio, 'tienda' => $tienda, 'url' => $url);
}

/* ---------- Redirector con afiliacion ---------- */
function uopb_b64d($s) {
	$s = strtr((string) $s, '-_', '+/');
	$pad = strlen($s) % 4;
	if ($pad) { $s .= str_repeat('=', 4 - $pad); }
	return (string) base64_decode($s, true);
}

function uopb_resuelve_corto($url) {
	// link.amazon responde 404 a HEAD y 302 a GET (pasa por amzlinks.in): se sigue con GET, salto a salto.
	$cortos = array('amzn.to', 'a.co', 'amzn.eu', 'link.amazon', 'amzlinks.in', 'meli.la', 'mercadolibre.com/sec');
	for ($i = 0; $i < 6; $i++) {
		$h = preg_replace('/^www\./', '', strtolower((string) parse_url($url, PHP_URL_HOST)));
		$es = in_array($h, $cortos, true) || ($h === 'mercadolibre.com' && strpos($url, '/sec/') !== false);
		if (!$es && $i > 0) { break; }
		$r = wp_remote_get($url, array('redirection' => 0, 'timeout' => 6, 'limit_response_size' => 65536, 'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36'));
		if (is_wp_error($r)) { break; }
		$loc = wp_remote_retrieve_header($r, 'location');
		if (is_array($loc)) { $loc = end($loc); }
		if (!$loc) { break; }
		if (strpos($loc, '//') === 0) { $loc = 'https:' . $loc; }
		elseif (!preg_match('#^https?://#i', $loc)) { $loc = 'https://' . parse_url($url, PHP_URL_HOST) . '/' . ltrim($loc, '/'); }
		$url = $loc;
	}
	return $url;
}

function uopb_afilia($url) {
	$host = strtolower((string) parse_url($url, PHP_URL_HOST));
	$tienda = uopb_tienda_de_host($host);
	if ($tienda === 'amazon' && in_array(preg_replace('/^www\./', '', $host), array('amzn.to', 'a.co', 'amzn.eu', 'link.amazon'), true)) {
		$url = uopb_resuelve_corto($url);
		$host = strtolower((string) parse_url($url, PHP_URL_HOST));
	}
	if ($tienda === 'mercadolibre' && preg_replace('/^www\./', '', $host) === 'meli.la') {
		$url = uopb_resuelve_corto($url);
		$host = strtolower((string) parse_url($url, PHP_URL_HOST));
	}
	$labels = explode('.', preg_replace('/^www\./', '', $host));
	if (in_array('amazon', $labels, true)) {
		$tag = preg_match('/(^|\.)amazon\.com\.mx$/', $host) ? UOPB_TAG_MX : (preg_match('/(^|\.)amazon\.com$/', $host) ? UOPB_TAG_US : '');
		if ($tag) { $url = add_query_arg('tag', $tag, remove_query_arg(array('tag', 'ascsubtag', 'linkCode', 'linkId', 'ref_', 'fbclid'), $url)); }
		return $url;
	}
	if (preg_match('/(^|\.)mercadolibre\./', $host)) {
		return add_query_arg(array('matt_word' => 'ultraofertasmx', 'matt_tool' => '36133449'), remove_query_arg(array('matt_word', 'matt_tool', 'fbclid'), $url));
	}
	if (function_exists('uopm_affiliate_link')) {
		$a = uopm_affiliate_link($url);
		if (is_string($a) && preg_match('#^https?://#i', $a)) { return $a; }
	}
	return $url;
}

function uopb_cuenta_clic($tienda) {
	$k = 'uopb_clics';
	$v = get_option($k);
	if (!is_array($v)) { $v = array(); }
	$dia = current_time('Y-m-d');
	if (!isset($v[$dia])) { $v[$dia] = array(); }
	$v[$dia][$tienda] = isset($v[$dia][$tienda]) ? $v[$dia][$tienda] + 1 : 1;
	if (count($v) > 40) { ksort($v); $v = array_slice($v, -40, null, true); }
	if (get_option('uopb_clics_ok') !== 'si') {
		delete_option($k);
		add_option($k, $v, '', 'yes');
		add_option('uopb_clics_ok', 'si', '', 'yes');
		wp_cache_delete('notoptions', 'options');
		wp_cache_delete('alloptions', 'options');
	} else {
		update_option($k, $v);
	}
}

add_action('template_redirect', function () {
	if (!isset($_GET['uopb_ir'])) { return; }
	nocache_headers();
	$url = uopb_b64d(wp_unslash($_GET['uopb_ir']));
	$ok = $url && preg_match('#^https?://#i', $url) && !preg_match('/[\s<>"]/', $url);
	$tienda = $ok ? uopb_tienda_de_host(parse_url($url, PHP_URL_HOST)) : '';
	if (!$ok || $tienda === '') {
		wp_safe_redirect(home_url('/'), 302);
		exit;
	}
	$dest = uopb_afilia($url);
	if (!current_user_can('manage_options')) { uopb_cuenta_clic($tienda); }
	header('X-Robots-Tag: noindex, nofollow', true);
	wp_redirect($dest, 302, 'UltraOfertas');
	exit;
}, 1);


/* ---------- Precio automatico (v1.1, 13 nov 2026) ----------
 * Usa lo que el sitio ya tiene: uoan_datos_tienda() (resuelve cortos y llama a la Creators API de
 * Amazon o a uopm_ml_datos para Mercado Libre); si no esta, ru_amazon_get_item_details().
 * Cache 30 min por URL y tope de 30 consultas por IP cada 10 min, para no gastar la API.
 */
function uopb_asin($u) {
	if (preg_match('~/(?:dp|gp/product|gp/aw/d|exec/obidos/asin|d)/([A-Z0-9]{10})~i', $u, $m)) { return strtoupper($m[1]); }
	return '';
}
function uopb_datos_url($url) {
	$out = array('ok' => 0, 'precio' => 0, 'antes' => 0, 'titulo' => '', 'imagen' => '', 'tienda' => '', 'url' => $url);
	if (function_exists('uoan_datos_tienda')) {
		$d = uoan_datos_tienda($url);
		if (is_array($d)) {
			$out['url'] = !empty($d['url_final']) ? $d['url_final'] : $url;
			$out['precio'] = (float) $d['precio']; $out['antes'] = (float) $d['precio_antes'];
			$out['titulo'] = (string) $d['titulo']; $out['imagen'] = (string) $d['imagen'];
			if (isset($d['disponible']) && $d['disponible'] === false) { $out['agotado'] = 1; }
		}
	}
	if ($out['precio'] <= 0) {
		$u = $out['url'];
		$h = strtolower((string) parse_url($u, PHP_URL_HOST));
		if (in_array(preg_replace('/^www\./', '', $h), array('amzn.to', 'a.co', 'amzn.eu', 'link.amazon', 'amzlinks.in', 'meli.la'), true)) { $u = uopb_resuelve_corto($u); $out['url'] = $u; }
		$asin = uopb_asin($u);
		if ($asin && function_exists('ru_amazon_get_item_details')) {
			$a = ru_amazon_get_item_details($asin);
			if (is_array($a)) {
				$out['precio'] = uopb_precio_num(isset($a['price']) ? $a['price'] : 0);
				$out['antes'] = uopb_precio_num(isset($a['old_price']) ? $a['old_price'] : 0);
				$out['titulo'] = (string) (isset($a['title']) ? $a['title'] : '');
				$out['imagen'] = (string) (isset($a['image']) ? $a['image'] : '');
			}
		}
	}
	$out['tienda'] = uopb_tienda_de_host(parse_url($out['url'], PHP_URL_HOST));
	$out['ok'] = $out['precio'] > 0 ? 1 : 0;
	$out['titulo'] = wp_strip_all_tags(html_entity_decode($out['titulo'], ENT_QUOTES, 'UTF-8'));
	if ($out['imagen'] && !preg_match('#^https://#i', $out['imagen'])) { $out['imagen'] = ''; }
	return $out;
}
function uopb_ajax_precio() {
	nocache_headers();
	$url = uopb_b64d(isset($_GET['b']) ? wp_unslash($_GET['b']) : '');
	if (!$url || !preg_match('#^https?://#i', $url) || preg_match('/[\s<>"]/', $url) || uopb_tienda_de_host(parse_url($url, PHP_URL_HOST)) === '') {
		wp_send_json(array('ok' => 0, 'error' => 'tienda'));
	}
	$k = 'uopb_p2_' . md5($url);
	$c = get_transient($k);
	if (is_array($c)) { $c['cache'] = 1; wp_send_json($c); }
	if (!current_user_can('manage_options')) {
		$ip = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '');
		$ki = 'uopb_rl_' . md5($ip);
		$n = (int) get_transient($ki);
		if ($n >= 30) { wp_send_json(array('ok' => 0, 'error' => 'limite')); }
		set_transient($ki, $n + 1, 10 * MINUTE_IN_SECONDS);
	}
	try { $d = uopb_datos_url($url); } catch (Throwable $e) { $d = array('ok' => 0, 'error' => 'api'); }
	set_transient($k, $d, ($d['ok'] ? 30 : 5) * MINUTE_IN_SECONDS);
	wp_send_json($d);
}
add_action('wp_ajax_uopb_precio', 'uopb_ajax_precio');
add_action('wp_ajax_nopriv_uopb_precio', 'uopb_ajax_precio');

/* ---------- Datos para el navegador ---------- */
function uopb_config() {
	$t = array();
	foreach (uopb_tiendas() as $id => $v) { $t[$id] = array('n' => $v[0], 'd' => $v[1]); }
	return array(
		'promos' => uopb_promos(),
		'bancos' => uopb_bancos(),
		'tiendas' => $t,
		'ir' => home_url('/?uopb_ir='),
		'ajax' => admin_url('admin-ajax.php'),
		'guia' => (string) get_option('uopb_guia_url', home_url('/promociones-bancarias-black-friday-2026/')),
		'v' => '1.5',
	);
}

$GLOBALS['uopb_pinta'] = false;

function uopb_css() {
	return '.uopb{font-family:inherit;margin:18px 0;border:1px solid #e5e7eb;border-radius:14px;background:#fff;overflow:hidden;color:#111827}'
	. '.uopb-h{background:linear-gradient(90deg,#0b3d91,#1565c0);color:#fff;padding:12px 16px;font-weight:700;font-size:16px;line-height:1.3}'
	. '.uopb-h small{display:block;font-weight:400;opacity:.9;font-size:12px;margin-top:2px}'
	. '.uopb-b{padding:14px 16px}'
	. '.uopb table{width:100%;border-collapse:collapse;font-size:14px;margin:0}'
	. '.uopb th{background:#f3f4f6;text-align:left;padding:8px;font-size:12px;color:#374151;border:0}'
	. '.uopb td{padding:8px;border-top:1px solid #eef0f3;vertical-align:top;border-left:0;border-right:0}'
	. '.uopb .uopb-ah{color:#047857;font-weight:700;white-space:nowrap}'
	. '.uopb .uopb-pf{font-weight:700;white-space:nowrap}'
	. '.uopb .uopb-cod{display:inline-block;background:#fff7ed;border:1px dashed #f97316;color:#9a3412;border-radius:6px;padding:1px 6px;font-family:monospace;font-size:12px;cursor:pointer}'
	. '.uopb .uopb-n{font-size:12px;color:#6b7280;margin-top:3px}'
	. '.uopb .uopb-pie{font-size:12px;color:#6b7280;padding:10px 16px;background:#fafafa;border-top:1px solid #eef0f3}'
	. '.uopb .uopb-pie a{color:#1565c0;font-weight:600}'
	. '.uopb-f{display:grid;grid-template-columns:1fr 1fr;gap:10px}'
	. '.uopb-f label{display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:4px}'
	. '.uopb-f input,.uopb-f select{width:100%;box-sizing:border-box;padding:9px 10px;border:1px solid #d1d5db;border-radius:8px;font-size:15px;background:#fff;color:#111827}'
	. '.uopb-f .uopb-full{grid-column:1 / -1}'
	. '.uopb-btn{display:inline-block;background:#f97316;color:#fff!important;font-weight:700;padding:12px 18px;border-radius:10px;text-decoration:none!important;border:0;cursor:pointer;font-size:16px;text-align:center}'
	. '.uopb-btn:hover{background:#ea580c}'
	. '.uopb-res{margin-top:14px}'
	. '.uopb-top{background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;padding:12px 14px;margin-bottom:12px}'
	. '.uopb-top b{font-size:18px}'
	. '.uopb-av{background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:10px 12px;font-size:13px;margin:8px 0}'
	. '.uopb-tag{display:inline-block;font-size:11px;padding:1px 6px;border-radius:20px;background:#e0e7ff;color:#3730a3;margin-left:4px}'
	. '.uopb-mut{color:#9ca3af}'
	. '.uopb-prod{display:flex;gap:12px;align-items:center;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:10px;margin-top:10px}'
	. '.uopb-prod img{width:64px;height:64px;object-fit:contain;background:#fff;border-radius:8px;flex:0 0 64px}'
	. '.uopb-prod .t{font-size:13px;line-height:1.3;color:#111827}'
	. '.uopb-prod .p{font-weight:700;color:#047857;margin-top:3px}'
	. '.uopb-prod .a{color:#9ca3af;text-decoration:line-through;font-weight:400;margin-left:6px}'
	. '.uopb-cta{display:block;text-align:center;margin-top:12px;padding:15px 16px;border-radius:14px;background:linear-gradient(135deg,#ff8a00,#ff3d00);color:#fff!important;text-decoration:none!important;box-shadow:0 8px 22px rgba(255,61,0,.35);animation:uopbLatir 1.8s ease-in-out infinite;cursor:pointer;font-family:inherit}'
	. '.uopb-cta:hover{filter:brightness(1.08);transform:translateY(-1px)}'
	. '.uopb-cta-t{display:block;font-size:20px;font-weight:800;letter-spacing:.2px;line-height:1.2}'
	. '.uopb-cta-s{display:block;font-size:13px;font-weight:500;opacity:.95;margin-top:4px}'
	. '.uopb-cta-no{margin-top:12px;padding:12px;border:2px dashed #fb923c;border-radius:12px;color:#9a3412;font-size:14px;text-align:center;background:#fff7ed}'
	. '@keyframes uopbLatir{0%,100%{box-shadow:0 8px 22px rgba(255,61,0,.35)}50%{box-shadow:0 8px 34px rgba(255,61,0,.6)}}'
	. '.uopb-ov{position:fixed;inset:0;z-index:2147483000;background:rgba(15,23,42,.6);display:flex;align-items:flex-start;justify-content:center;overflow:auto;padding:24px 12px}'
	. '.uopb-mod{position:relative;width:100%;max-width:720px;background:#fff;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.35)}'
	. '.uopb-x{position:absolute;right:10px;top:8px;z-index:2;background:rgba(255,255,255,.2);color:#fff;border:0;border-radius:50%;width:34px;height:34px;font-size:24px;line-height:34px;cursor:pointer;padding:0}'
	. '@media (prefers-reduced-motion:reduce){.uopb-cta,.uopb-fab{animation:none}}'
	. '@media (max-width:600px){.uopb-f{grid-template-columns:1fr}.uopb td,.uopb th{padding:6px;font-size:13px}.uopb .uopb-hide{display:none}}';
}

/* Tabla automatica en cada oferta */
add_filter('the_content', function ($c) {
	if (get_option('uopb_tabla_off')) { return $c; }
	if (is_admin() || !is_singular('post') || !in_the_loop() || !is_main_query()) { return $c; }
	if (current_time('Y-m-d H:i:s') > UOPB_FIN) { return $c; }
	if (strpos($c, 'uopb-auto') !== false || strpos($c, 'uopc-t') !== false) { return $c; }
	$id = get_the_ID();
	if (get_post_meta($id, '_uopb_sin_tabla', true)) { return $c; }
	$d = uopb_datos_post($id);
	if ($d['precio'] < 100 || $d['tienda'] === '' || $d['tienda'] === 'otra') { return $c; }
	if (function_exists('uopc_on') && uopc_on()) { return uopc_cuadro($d) . $c; } /* v1.6: el diseño nuevo vive en UO-CALCULADORA */
	$GLOBALS['uopb_pinta'] = true;
	$box = '<div class="uopb-auto" data-precio="' . esc_attr($d['precio']) . '" data-tienda="' . esc_attr($d['tienda']) . '" data-url="' . esc_attr($d['url']) . '"></div>';
	return $box . $c;
}, 8);

/* Shortcode de la calculadora */
add_shortcode('uo_calculadora_bancaria', function ($atts) {
	$a = shortcode_atts(array('tienda' => ''), $atts);
	if (function_exists('uopc_on') && uopc_on()) { return uopc_corto($a['tienda']); }
	$GLOBALS['uopb_pinta'] = true;
	return '<div class="uopb uopb-calc" data-tienda="' . esc_attr($a['tienda']) . '"><div class="uopb-h">Calculadora de promociones bancarias<small>Pega el enlace de tu compra, elige tu tarjeta y el plazo: te decimos cuanto ahorras y te damos tu enlace para comprar.</small></div><div class="uopb-b"><noscript>Activa JavaScript para usar la calculadora.</noscript></div></div>';
});

add_action('wp_footer', function () {
	if (is_admin() || is_feed() || current_time('Y-m-d H:i:s') > UOPB_FIN) { return; }
	if (function_exists('uopc_on') && uopc_on()) { uopc_pie(); return; }
	if (!get_option('uopb_boton_off')) { echo '<style id="uopb-fab-css">' . uopb_fab_css() . '</style><script id="uopb-fab">' . uopb_fab_js() . '</script>'; }
	if (empty($GLOBALS['uopb_pinta'])) { return; }
	echo '<style id="uopb-css">' . uopb_css() . '</style>';
	echo '<script id="uopb-cfg">window.UOPB=' . wp_json_encode(uopb_config()) . ';</script>';
	echo '<script id="uopb-js">' . uopb_js() . '</script>';
	echo '<!-- uo-pb: calculadora bancaria -->';
}, 30);


/* ---------- Boton flotante en todo el sitio (v1.2) ----------
 * Pequeno: solo CSS y ~1 KB de JS. La calculadora completa se carga al tocarlo desde
 * admin-ajax.php?action=uopb_js. Escotilla: opcion uopb_boton_off.
 */
function uopb_config_guia() { return (string) get_option('uopb_guia_url', home_url('/promociones-bancarias-black-friday-2026/')); }
function uopb_fab_css() {
	return '.uopb-fab{position:fixed;left:16px;bottom:20px;z-index:2147482000;display:flex;align-items:center;gap:10px;background:linear-gradient(135deg,#ff8a00,#ff3d00);color:#fff;border:0;border-radius:999px;padding:10px 18px 10px 10px;box-shadow:0 10px 28px rgba(255,61,0,.45);cursor:pointer;font-family:inherit;text-align:left;animation:uopbFab 2.4s ease-in-out infinite}'
	. '.uopb-fab b{display:flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:50%;background:#fff;color:#ff3d00;font-size:20px;font-weight:900;flex:0 0 38px}'
	. '.uopb-fab span{display:block;font-size:15px;font-weight:800;line-height:1.1}'
	. '.uopb-fab small{display:block;font-size:11px;font-weight:500;opacity:.95}'
	. '.uopb-fab .uopb-fab-x{position:absolute;top:-8px;right:-6px;width:20px;height:20px;border-radius:50%;background:#111827;color:#fff;font-size:13px;line-height:20px;text-align:center;font-style:normal}'
	. '@keyframes uopbFab{0%,100%{transform:translateY(0)}50%{transform:translateY(-3px)}}'
	. '@media (max-width:767px){.uopb-fab{bottom:86px;left:10px;padding:8px 14px 8px 8px}.uopb-fab b{width:32px;height:32px;flex-basis:32px;font-size:17px}.uopb-fab span{font-size:13px}.uopb-fab small{font-size:10px}}';
}
function uopb_fab_js() {
	$src = add_query_arg(array('action' => 'uopb_js', 'v' => '16'), admin_url('admin-ajax.php'));
	return '(function(){try{var d=new Intl.DateTimeFormat("en-CA",{timeZone:"America/Mexico_City",year:"numeric",month:"2-digit",day:"2-digit"}).format(new Date()).slice(0,10);if(d>"' . substr(UOPB_FIN, 0, 10) . '"){return;}}catch(e){}'
	. 'try{if(sessionStorage.getItem("uopb_fab_no")){return;}}catch(e){}'
	. 'var cargando=0;function abre(pre){if(window.UOPB_modal){window.UOPB_modal(pre);return;}if(cargando){return;}cargando=1;var s=document.createElement("script");s.src=' . wp_json_encode($src) . ';s.onload=function(){cargando=0;if(window.UOPB_modal){window.UOPB_modal(pre);}};s.onerror=function(){cargando=0;location.href=' . wp_json_encode(uopb_config_guia() . '#calculadora') . ';};document.head.appendChild(s);}'
	. 'window.UOPB_abrir=abre;'
	. 'function pon(){if(document.querySelector(".uopb-fab")){return;}var b=document.createElement("button");b.type="button";b.className="uopb-fab";b.setAttribute("aria-label","Abrir calculadora de promociones bancarias");b.innerHTML="<b>%</b><div><span>Calcula tu ahorro</span><small>Promos bancarias</small></div><i class=\"uopb-fab-x\" title=\"Ocultar\">&times;</i>";'
	. 'b.addEventListener("click",function(e){if(e.target&&e.target.className==="uopb-fab-x"){e.stopPropagation();if(b.parentNode){b.parentNode.removeChild(b);}try{sessionStorage.setItem("uopb_fab_no","1");}catch(x){}return;}abre();});document.body.appendChild(b);}'
	. 'if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",pon);}else{pon();}})();';
}

add_action('wp_ajax_uopb_js', 'uopb_ajax_js');
add_action('wp_ajax_nopriv_uopb_js', 'uopb_ajax_js');
function uopb_ajax_js() {
	header('Content-Type: application/javascript; charset=utf-8');
	header('Cache-Control: public, max-age=600');
	header_remove('Pragma');
	header_remove('Expires');
	if (function_exists('uopc_on') && uopc_on()) { echo 'window.UOPC=' . wp_json_encode(uopc_config()) . ';' . uopc_js(); exit; }
	echo '(function(){if(!document.getElementById("uopb-css")){var st=document.createElement("style");st.id="uopb-css";st.textContent=' . wp_json_encode(uopb_css()) . ';document.head.appendChild(st);}})();';
	echo 'window.UOPB=' . wp_json_encode(uopb_config()) . ';';
	echo uopb_js();
	exit;
}

/* Estado y prueba */
add_action('wp_ajax_uopb_estado', function () {
	if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
	$out = array('ok' => true, 'v' => '1.5', 'uoan' => function_exists('uoan_datos_tienda') ? 1 : 0, 'ruamz' => function_exists('ru_amazon_get_item_details') ? 1 : 0, 'mlapi' => function_exists('uopm_ml_datos') ? 1 : 0, 'fin' => UOPB_FIN, 'ahora' => current_time('Y-m-d H:i:s'), 'promos' => count(uopb_promos()), 'clics' => get_option('uopb_clics'), 'afiliador' => function_exists('uopm_affiliate_link') ? 1 : 0, 'tabla_off' => get_option('uopb_tabla_off') ? 1 : 0);
	if (!empty($_GET['post'])) { $out['post'] = uopb_datos_post((int) $_GET['post']); }
	if (!empty($_GET['url'])) {
		$u = esc_url_raw(wp_unslash($_GET['url']));
		$out['prueba'] = array('tienda' => uopb_tienda_de_host(parse_url($u, PHP_URL_HOST)), 'afiliado' => uopb_afilia($u));
	}
	wp_send_json($out);
});

function uopb_js() {
	return <<<'JS'
(function(){
var C=window.UOPB;if(!C||!C.promos){return;}
var MX='America/Mexico_City';
function hoy(){try{var p=new Intl.DateTimeFormat('en-CA',{timeZone:MX,year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date());return p.slice(0,10);}catch(e){var d=new Date();return d.toISOString().slice(0,10);}}
function hora(){try{return parseInt(new Intl.DateTimeFormat('en-US',{timeZone:MX,hour:'numeric',hour12:false}).format(new Date()),10)%24;}catch(e){return new Date().getHours();}}
function $m(n){n=Math.round(n*100)/100;return '$'+n.toLocaleString('es-MX',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2});}
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
function host(u){try{return new URL(u).hostname.toLowerCase().replace(/^www\./,'');}catch(e){return '';}}
function tiendaDe(h){if(!h){return '';}for(var id in C.tiendas){var ds=C.tiendas[id].d;for(var i=0;i<ds.length;i++){var d=ds[i];if(h===d||h.slice(-(d.length+1))==='.'+d){return id;}}}return '';}
function desenv(u,n){n=n||0;if(n>3){return u;}var h=host(u);if(!h||tiendaDe(h)){return u;}try{var q=new URL(u).searchParams;var ks=['dl','url','ued','murl','u','p','destination','r','redirect','to','link'];for(var i=0;i<ks.length;i++){var v=q.get(ks[i]);if(v&&/^https?:/i.test(v)){return desenv(v,n+1);}}}catch(e){}return u;}
function b64u(s){var b=btoa(unescape(encodeURIComponent(s)));return b.replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'');}
function enlace(u){return C.ir+b64u(u);}
function bancosDe(p){return typeof p.b==='string'?[p.b]:p.b;}
function enFecha(p,dia){return dia>=p.d[0]&&dia<=p.d[1];}
function tiendaOk(p,t){return p.t.indexOf('*')>=0||p.t.indexOf(t)>=0;}
function plazoOk(p,m){if(p.msi==='*'){return true;}return p.msi.indexOf(m)>=0;}
function plazoTxt(p){if(p.msi==='*'){return 'Contado o MSI';}var a=p.msi.slice().sort(function(x,y){return x-y;});if(a.length===1&&a[0]===0){return 'Una sola exhibicion';}var z=a.filter(function(x){return x>0;});var t=z.length?(z.length>4?'desde '+z[0]+' MSI':(z.length>1?z.slice(0,-1).join(', ')+' o '+z[z.length-1]:z[0])+' MSI'):'';if(a[0]===0){t='Contado o '+t;}return t;}
function pct(p,precio,nivel,t){var x=p.p||0;if(p.niv&&nivel!=null&&nivel!==''){x=parseFloat(nivel);}if(p.esc){for(var i=0;i<p.esc.length;i++){if(precio>=p.esc[i][0]){x=p.esc[i][1];}}}if(p.extra&&p.extra[t]){x+=p.extra[t];}return x;}
/* evalua una promo: devuelve {p, est, ah, falta, porc} */
function evalua(p,o){
 var r={p:p,est:'ok',ah:0,falta:0,porc:0,inm:p.k==='cupon'};
 if(!enFecha(p,o.dia)){r.est='fecha';}
 else if(o.msi!=null&&!plazoOk(p,o.msi)){r.est='plazo';}
 if(p.k==='info'){r.est=r.est==='ok'?'info':r.est;return r;}
 if(p.min&&o.precio<p.min){r.falta=p.min-o.precio;if(r.est==='ok'){r.est=p.acc?'acum':'min';}}
 if(p.k==='fijo'){r.ah=p.f;}else{r.porc=pct(p,o.precio,o.niveles?o.niveles[p.id]:null,o.tienda);r.ah=o.precio*r.porc/100;if(p.tope&&r.ah>p.tope){r.ah=p.tope;r.topado=1;}}
 if(p.k!=='fijo'&&!p.tope){r.sinTope=1;}
 return r;}
function aplicables(o){var out=[];for(var i=0;i<C.promos.length;i++){var p=C.promos[i];if(o.banco&&bancosDe(p).indexOf(o.banco)<0){continue;}if(!tiendaOk(p,o.tienda)){continue;}out.push(evalua(p,o));}return out;}
/* mejor combinacion por banco: un cupon + una bonificacion/fijo; grupos excluyentes */
function plazoComun(a,b){if(a.msi==='*'||b.msi==='*'){return true;}for(var i=0;i<a.msi.length;i++){if(b.msi.indexOf(a.msi[i])>=0){return true;}}return false;}
function mejorBanco(rs,precio,estricto){var cup=null,bon=null,gr={};rs.forEach(function(r){if(r.est!=='ok'||r.ah<=0){return;}if(estricto&&r.sinTope){return;}if(r.inm){if(!cup||r.ah>cup.ah){cup=r;}}else{var g=r.p.g||r.p.id;if(!gr[g]||r.ah>gr[g].ah){gr[g]=r;}}});for(var g in gr){if(!bon||gr[g].ah>bon.ah){bon=gr[g];}}if(cup&&bon&&!plazoComun(cup.p,bon.p)){if(cup.ah>=bon.ah){bon=null;}else{cup=null;}}if(cup&&bon&&bon.porc&&precio){var nb=(precio-cup.ah)*bon.porc/100;if(bon.p.tope&&nb>bon.p.tope){nb=bon.p.tope;}bon={p:bon.p,est:bon.est,ah:nb,porc:bon.porc,inm:false,sinTope:bon.sinTope};}var tot=(cup?cup.ah:0)+(bon?bon.ah:0);return{cup:cup,bon:bon,tot:tot};}
function promoTxt(r){var p=r.p,s='';if(p.k==='fijo'){s=$m(p.f)+' de bonificacion';}else{s=r.porc+'% '+(p.k==='cupon'?'de descuento con cupon':'de bonificacion');}if(p.niv&&p.k!=='fijo'){var mx=0;for(var k in p.niv){mx=Math.max(mx,p.niv[k]);}if(mx>r.porc){s+=', hasta '+mx+'%';}}if(p.tope){s+=' (tope '+$m(p.tope)+')';}return s;}
function codTxt(p){return p.cod?' <span class="uopb-cod" title="Toca para copiar" data-c="'+esc(p.cod)+'">'+esc(p.cod)+'</span>':'';}
function copiar(e){var c=e.target&&e.target.getAttribute&&e.target.getAttribute('data-c');if(!c){return;}try{navigator.clipboard.writeText(c);var o=e.target.textContent;e.target.textContent='Copiado';setTimeout(function(){e.target.textContent=o;},1200);}catch(x){}}
document.addEventListener('click',copiar);
function tituloTienda(t){return C.tiendas[t]?C.tiendas[t].n:'esta tienda';}

/* ===== Tabla automatica en las fichas ===== */
function tablaAuto(el){
 var precio=parseFloat(el.getAttribute('data-precio')),t=el.getAttribute('data-tienda'),url=el.getAttribute('data-url');
 if(!precio||!t){return;}
 var dia=hoy(),filas=[];
 for(var b in C.bancos){var rs=aplicables({banco:b,tienda:t,precio:precio,dia:dia,msi:null});var m=mejorBanco(rs,precio,true);if(m.tot>0){filas.push({b:b,m:m});}}
 if(!filas.length){el.parentNode&&el.parentNode.removeChild(el);return;}
 filas.sort(function(a,c){return c.m.tot-a.m.tot;});filas=filas.slice(0,8);
 var h='<div class="uopb"><div class="uopb-h">Cuanto te ahorras pagando con promociones bancarias<small>Promociones vigentes en '+esc(tituloTienda(t))+' &middot; calculado sobre '+$m(precio)+' &middot; promociones vigentes hoy</small></div><div class="uopb-b" style="padding:0"><table><thead><tr><th>Tarjeta</th><th>Promocion</th><th>Te ahorras</th><th class="uopb-hide">Pagas en total</th></tr></thead><tbody>';
 filas.forEach(function(f){var m=f.m,partes=[],pl=[];[m.cup,m.bon].forEach(function(r){if(!r){return;}partes.push(promoTxt(r)+codTxt(r.p));});pl.push(plazoTxt(m.bon?m.bon.p:m.cup.p));
  var reg=(m.bon&&m.bon.p.reg)||(m.cup&&m.cup.p.reg);
  h+='<tr><td><b>'+esc(C.bancos[f.b])+'</b></td><td>'+partes.join('<br>+ ')+'<div class="uopb-n">'+esc(pl.filter(function(x,i,a){return a.indexOf(x)===i;}).join(' / '))+(reg?' &middot; requiere registro':'')+((m.bon&&m.bon.sinTope)||(m.cup&&m.cup.sinTope)?' &middot; revisa tope':'')+'</div></td><td class="uopb-ah">'+$m(m.tot)+'</td><td class="uopb-pf uopb-hide">'+$m(precio-m.tot)+'</td></tr>';});
 h+='</tbody></table></div><div style="padding:12px 16px 0"><button type="button" class="uopb-cta uopb-abre" style="border:0;width:100%"><span class="uopb-cta-t">Calcula con TU tarjeta y plazo</span><span class="uopb-cta-s">mensualidad, cuanto te regresan y tu enlace para comprar</span></button></div><div class="uopb-pie">Los cupones se aplican al pagar; las bonificaciones llegan despues a tu estado de cuenta. Algunas exigen un minimo acumulado o registro previo: revisa las bases del banco antes de comprar. <a href="'+esc(C.guia)+'">Ver todas las promociones y la calculadora</a></div></div>';
 el.innerHTML=h;var bt=el.querySelector('.uopb-abre');if(bt){bt.addEventListener('click',function(){modal({url:url,precio:precio,tienda:t});});}}

/* ===== Calculadora ===== */
function opts(o,sel){var s='';for(var k in o){s+='<option value="'+esc(k)+'"'+(k===sel?' selected':'')+'>'+esc(o[k])+'</option>';}return s;}
function calc(el,pre){
 var b=el.querySelector('.uopb-b');var dia0=hoy();var dias={};var dn=['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];var hayP={};(C.promos||[]).forEach(function(p){if(p.k!=='info'&&p.d&&p.d[0]){hayP[p.d[0]+'|'+(p.d[1]||p.d[0])]=1;}});for(var i=0;i<21&&Object.keys(dias).length<8;i++){var dt=new Date(dia0+'T12:00:00');dt.setDate(dt.getDate()+i);var ds=dt.getFullYear()+'-'+('0'+(dt.getMonth()+1)).slice(-2)+'-'+('0'+dt.getDate()).slice(-2);var ok=i===0;for(var r in hayP){var q=r.split('|');if(ds>=q[0]&&ds<=q[1]){ok=true;break;}}if(ok){dias[ds]=i===0?'Hoy':(i===1?'Mañana':dn[dt.getDay()]+' '+dt.getDate());}} /* 3 dic 2026: dias de compra = hoy y los dias con alguna promo (antes, fijos los del Black Friday) */
 if(!dias[dia0]){dias[dia0]='Hoy';}
 var plz={'0':'Una sola exhibicion (contado)','3':'3 MSI','6':'6 MSI','9':'9 MSI','12':'12 MSI','13':'13 MSI','15':'15 MSI','18':'18 MSI','24':'24 MSI'};
 var tiendasSel={'':'(detectar por el enlace)'};for(var t in C.tiendas){tiendasSel[t]=C.tiendas[t].n;}
 b.innerHTML='<div class="uopb-f">'
 +'<div class="uopb-full"><label>Enlace del producto</label><input type="url" class="uopb-url" placeholder="Pega aqui el enlace de Amazon, Mercado Libre, Walmart, Liverpool..."></div>'
 +'<div><label>Precio del producto (MXN)</label><input type="number" inputmode="decimal" min="1" class="uopb-pr" placeholder="Ej. 12999"></div>'
 +'<div><label>Tienda</label><select class="uopb-ti">'+opts(tiendasSel,el.getAttribute('data-tienda')||'')+'</select></div>'
 +'<div><label>Tu tarjeta</label><select class="uopb-ba"><option value="">Comparar todas</option>'+opts(C.bancos,'')+'</select></div>'
 +'<div><label>Plazo</label><select class="uopb-ms">'+opts(plz,'12')+'</select></div>'
 +'<div><label>Dia de compra</label><select class="uopb-di">'+opts(dias,dias[dia0]?dia0:'2026-11-27')+'</select></div>'
 +'<div class="uopb-niv-w" style="display:none"><label class="uopb-niv-l">Nivel</label><select class="uopb-niv"></select></div>'
 +'</div><div class="uopb-prod-w"></div><div class="uopb-res"></div>';
 var q=function(c){return b.querySelector(c);};
 var url=q('.uopb-url'),pr=q('.uopb-pr'),ti=q('.uopb-ti'),ba=q('.uopb-ba'),ms=q('.uopb-ms'),di=q('.uopb-di'),nw=q('.uopb-niv-w'),nv=q('.uopb-niv'),res=q('.uopb-res'),pw=q('.uopb-prod-w'),urlFinal='',precioAuto=0,pedido='';
 function nivelPromo(banco){for(var i=0;i<C.promos.length;i++){var p=C.promos[i];if(p.niv&&bancosDe(p).indexOf(banco)>=0){return p;}}return null;}
 function pintaNivel(){var p=ba.value?nivelPromo(ba.value):null;if(!p){nw.style.display='none';return;}var o={};for(var k in p.niv){o[String(p.niv[k])]=k+' ('+p.niv[k]+'%)';}nv.innerHTML=opts(o,nv.value||String(p.p));q('.uopb-niv-l').textContent='Nivel '+C.bancos[ba.value];nw.style.display='';nv.setAttribute('data-p',p.id);}

 function traePrecio(){
  var u=(url.value||'').trim(),uu=u?desenv(u):'';
  if(!uu||!tiendaDe(host(uu))||!C.ajax){pw.innerHTML='';return;}
  if(uu===pedido){return;}pedido=uu;urlFinal='';
  pw.innerHTML='<div class="uopb-mut" style="margin-top:8px">Buscando el precio del producto...</div>';
  fetch(C.ajax+'?action=uopb_precio&b='+b64u(uu),{credentials:'same-origin'}).then(function(r){return r.json();}).then(function(d){
   if(pedido!==uu){return;}
   if(!d||!d.ok){pw.innerHTML='<div class="uopb-av">'+(d&&d.error==='limite'?'Hiciste muchas consultas seguidas; espera unos minutos o escribe el precio a mano.':'No pudimos leer el precio de ese producto. Escribelo a mano para calcular.')+'</div>';return;}
   urlFinal=d.url||'';var t=tiendaDe(host(urlFinal));if(t&&!ti.value){ti.value=t;}
   if(!pr.value||parseFloat(pr.value)===precioAuto){pr.value=d.precio;precioAuto=d.precio;}
   pw.innerHTML='<div class="uopb-prod">'+(d.imagen?'<img src="'+esc(d.imagen)+'" alt="" loading="lazy">':'')+'<div><div class="t">'+esc(d.titulo||'Producto')+'</div><div class="p">'+$m(d.precio)+(d.antes>d.precio?'<span class="a">'+$m(d.antes)+'</span>':'')+'</div><div class="uopb-n">Precio leido de '+esc(tituloTienda(t||tiendaDe(host(uu))))+' en este momento'+(d.agotado?' &middot; <b>aparece agotado</b>':'')+'. Si en tu carrito ves otro, cambialo arriba.</div></div></div>';
   corre();
  }).catch(function(){if(pedido===uu){pw.innerHTML='';}});}
 var tPrecio=null;function programaPrecio(){clearTimeout(tPrecio);tPrecio=setTimeout(traePrecio,450);}
 function corre(){
  var u=(url.value||'').trim(),uu=u?desenv(u):'',h=host(uu),tAuto=tiendaDe(h),t=ti.value||tAuto,precio=parseFloat(pr.value)||0;
  if(tAuto&&!ti.value){ti.setAttribute('data-auto',tAuto);}
  var msi=parseInt(ms.value,10),dia=di.value,hs='';
  if(u&&!h){res.innerHTML='<div class="uopb-av">Ese enlace no parece valido. Copialo completo desde la tienda o la app.</div>';return;}
  if(u&&!tAuto&&!ti.value){hs+='<div class="uopb-av">No reconocemos esa tienda. Elige la tienda en la lista para ver las promociones; el enlace de compra solo lo generamos para tiendas participantes.</div>';}
  if(!t){res.innerHTML=hs+'<div class="uopb-mut">Pega el enlace o elige la tienda y escribe el precio para calcular.</div>';return;}
  if(!precio){res.innerHTML=hs+'<div class="uopb-mut">Escribe el precio que ves en '+esc(tituloTienda(t))+' para calcular tu ahorro.</div>';return;}
  var niveles={};if(nv.getAttribute('data-p')&&nw.style.display!=='none'){niveles[nv.getAttribute('data-p')]=nv.value;}
  var o={tienda:t,precio:precio,dia:dia,msi:msi,niveles:niveles};
  var bancos=ba.value?[ba.value]:Object.keys(C.bancos),filas=[],pistas=[];
  bancos.forEach(function(bb){o.banco=bb;var rs=aplicables(o);var m=mejorBanco(rs,precio,false);rs.forEach(function(r){if(r.p.k==='info'){if(r.est==='info'&&ba.value){pistas.push('<b>'+esc(C.bancos[bb])+':</b> '+esc(r.p.n));}return;}
    if(r.est==='plazo'&&enFecha(r.p,dia)){var o2={tienda:t,precio:precio,dia:dia,msi:null,niveles:niveles};var r2=evalua(r.p,o2);if(r2.est==='ok'&&r2.ah>0){pistas.push('<b>'+esc(C.bancos[bb])+':</b> si eliges <b>'+esc(plazoTxt(r.p))+'</b> te ahorras '+$m(r2.ah)+' ('+esc(promoTxt(r2))+').');}}
    else if((r.est==='acum'||r.est==='min')&&plazoOk(r.p,msi)){pistas.push('<b>'+esc(C.bancos[bb])+':</b> te faltan '+$m(r.falta)+(r.est==='acum'?' en compras acumuladas':'')+' para '+esc(promoTxt(r))+'.');}
    else if(r.est==='fecha'&&ba.value&&r.p.d[0]>=hoy()){pistas.push('<b>'+esc(C.bancos[bb])+':</b> '+esc(r.p.n));}});
   var ms1=mejorBanco(rs,precio,true);if(ms1.tot>0){filas.push({b:bb,m:ms1});}else if(m.tot>0){filas.push({b:bb,m:m,nt:1});}});
  filas.sort(function(a,c){return (a.nt||0)-(c.nt||0)||c.m.tot-a.m.tot;});
  var ok=tAuto&&uu?true:false,cta='';
  var href=ok?enlace(urlFinal&&tiendaDe(host(urlFinal))===tAuto?urlFinal:uu):'';
  function bigCta(sub){if(!ok){return t&&C.tiendas[t]&&t!=='otra'?'<div class="uopb-cta-no">Pega arriba el enlace del producto y aqui te aparece tu boton para comprar con esta promocion.</div>':'';}return '<a class="uopb-cta" href="'+esc(href)+'" target="_blank" rel="nofollow sponsored noopener"><span class="uopb-cta-t">&#128722; Comprar en '+esc(tituloTienda(t))+' &rarr;</span>'+(sub?'<span class="uopb-cta-s">'+sub+'</span>':'')+'</a>';}
  if(!filas.length){
   hs+=(ok?'<div class="uopb-top">'+bigCta('')+'</div>':'')+'<div class="uopb-av">'+(ba.value?'Con '+esc(C.bancos[ba.value])+' no':'No')+' encontramos una promocion que aplique a '+$m(precio)+' a '+esc(plz[String(msi)])+' en '+esc(tituloTienda(t))+' el '+esc(dias[dia]||dia)+'.</div>';
  }else{
   var best=filas[0],m=best.m,cup=m.cup?m.cup.ah:0,neto=precio-cup,men=msi>0?neto/msi:0;
   hs+='<div class="uopb-top">Mejor opcion: <b>'+esc(C.bancos[best.b])+'</b> &middot; te ahorras <b>'+$m(m.tot)+'</b><br>'
    +(cup?'Pagas al momento '+$m(neto)+(m.cup.p.cod?' con el cupon'+codTxt(m.cup.p):'')+'. ':'Pagas '+$m(precio)+'. ')
    +(msi>0?'Mensualidad: <b>'+$m(men)+'</b> x '+msi+'. ':'')
    +(m.bon?'Despues te regresan '+$m(m.bon.ah)+' al estado de cuenta. ':'')
    +'<br>Costo real: <b>'+$m(precio-m.tot)+'</b> ('+Math.round(m.tot/precio*100)+'% menos).'+(best.nt?'<br><span class="uopb-n">Esta promocion no publica tope: revisa el descuento final en tu carrito.</span>':'')
    +bigCta('Paga con '+esc(C.bancos[best.b])+(m.cup&&m.cup.p.cod?' y usa el cupon '+esc(m.cup.p.cod):'')+' &middot; te ahorras '+$m(m.tot))+'</div>';
   hs+='<table><thead><tr><th>Tarjeta</th><th>Promocion</th><th>Ahorro</th><th class="uopb-hide">Costo real</th></tr></thead><tbody>';
   filas.forEach(function(f){var mm=f.m,partes=[],notas=[];[mm.cup,mm.bon].forEach(function(r){if(!r){return;}partes.push(promoTxt(r)+codTxt(r.p));notas.push(r.p.n);});
    hs+='<tr><td><b>'+esc(C.bancos[f.b])+'</b>'+(f.nt?'<div class="uopb-n">sin tope publicado</div>':'')+'</td><td>'+partes.join('<br>+ ')+'<div class="uopb-n">'+esc(notas.join(' '))+'</div></td><td class="uopb-ah">'+$m(mm.tot)+'</td><td class="uopb-pf uopb-hide">'+$m(precio-mm.tot)+'</td></tr>';});
   hs+='</tbody></table>';
  }
  if(pistas.length){hs+='<div class="uopb-av"><b>Para ahorrar mas:</b><br>'+pistas.slice(0,6).join('<br>')+'</div>';}
  var hh=hora();if((ba.value==='banamex'||!ba.value)&&((hh>=11&&hh<13)||(hh>=19&&hh<21))&&dia===hoy()&&(C.promos||[]).some(function(p){return /hora/i.test(p.id||'')&&p.d&&p.d[0]<=dia&&dia<=(p.d[1]||p.d[0]);})){hs+='<div class="uopb-av">Son <b>Horas Banamex</b>: 5 a 10% extra en los comercios del dia (revisa cuales en la app Banamex).</div>';}
  hs+=(filas.length&&ok?'<p style="margin:12px 0 4px">'+bigCta('')+'</p>':'')+'<div class="uopb-n">Calculo orientativo con las bases publicadas por cada banco y tienda. Los cupones son por pedido y algunos no se combinan con la bonificacion del mismo banco; las bonificaciones llegan semanas despues. Verifica en tu carrito antes de pagar.</div>';
  res.innerHTML=hs;
 }
 [url,pr,ti,ba,ms,di,nv].forEach(function(x){x.addEventListener('input',function(){if(x===ba){pintaNivel();}if(x===url){programaPrecio();}corre();});x.addEventListener('change',function(){if(x===ba){pintaNivel();}corre();});});
 url.addEventListener('paste',function(){setTimeout(function(){var t=tiendaDe(host(desenv(url.value.trim())));if(t){ti.value=t;}corre();traePrecio();},30);});
 url.addEventListener('change',programaPrecio);
 if(pre){if(pre.url){url.value=pre.url;}if(pre.tienda&&C.tiendas[pre.tienda]){ti.value=pre.tienda;}if(pre.precio){pr.value=pre.precio;precioAuto=parseFloat(pre.precio);}}
 corre();if(pre&&pre.url){traePrecio();}}


function modal(pre){
 var ov=document.createElement('div');ov.className='uopb-ov';
 ov.innerHTML='<div class="uopb-mod" role="dialog" aria-label="Calculadora de promociones bancarias"><button type="button" class="uopb-x" aria-label="Cerrar">&times;</button><div class="uopb uopb-calc" style="margin:0"><div class="uopb-h">Calculadora de promociones bancarias<small>Pega el enlace de tu compra: traemos el precio, te decimos con que tarjeta ahorras mas y te damos tu boton para comprar.</small></div><div class="uopb-b"></div></div></div>';
 document.body.appendChild(ov);var ovf=document.documentElement.style.overflow;document.documentElement.style.overflow='hidden';
 function cierra(){document.documentElement.style.overflow=ovf;if(ov.parentNode){ov.parentNode.removeChild(ov);}document.removeEventListener('keydown',esc1);}
 function esc1(e){if(e.key==='Escape'){cierra();}}
 ov.addEventListener('click',function(e){if(e.target===ov||e.target.className==='uopb-x'){cierra();}});document.addEventListener('keydown',esc1);
 calc(ov.querySelector('.uopb-calc'),pre||null);
 var u=ov.querySelector('.uopb-url');if(u&&!(pre&&pre.url)){setTimeout(function(){try{u.focus();}catch(e){}},60);}
}
window.UOPB_modal=modal;
function init(){var a=document.querySelectorAll('.uopb-auto');for(var i=0;i<a.length;i++){try{tablaAuto(a[i]);}catch(e){}}var c=document.querySelectorAll('.uopb-calc');for(var j=0;j<c.length;j++){try{calc(c[j]);}catch(e){}}window.UOPB_LISTO=1;}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init);}else{init();}
})();
JS;
}
