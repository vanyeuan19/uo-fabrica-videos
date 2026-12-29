<?php /* Carga inicial de /gratis/ (29 dic 2026). Se corre una vez por consola. Todo comprobado en el sitio oficial o en prensa reciente. */
$_SERVER['HTTP_HOST'] = 'ultraofertas.mx'; $_SERVER['REQUEST_URI'] = '/'; $_SERVER['HTTPS'] = 'on'; require '/home/n781727/public_html/wp-load.php'; while (ob_get_level()) { ob_end_flush(); }
if (!function_exists('uogr_pon')) { exit("sin snippet\n"); }
$L = array(
 array('comida', 'Krispy Kreme', 'Hasta 8 cafés americanos en enero', 'Con el Krispy Pass que sale en su app. Los puedes canjear durante todo enero.', 'La app de Krispy Kreme y registrarte gratis en Rewards.', 'https://www.krispykreme.mx/', '2027-01-31 23:59', '', '', '', '2027-01-01 00:00'),
 array('cumple', 'Krispy Kreme', 'Media docena de donas en tu cumpleaños', 'Seis donas glaseadas originales el día de tu cumpleaños.', 'Registrarte en Krispy Kreme Rewards desde un día antes y llevar tu identificación.', 'https://www.krispykreme.mx/'),
 array('cumple', 'Starbucks', 'Una bebida en tu cumpleaños', 'La bebida que tú elijas, con el cupón que aparece en tu cuenta.', 'Cuenta de Starbucks Rewards con tu fecha de nacimiento. Suelen pedir que ya hayas comprado antes.', 'https://www.starbucks.com.mx/'),
 array('cumple', 'Nutrisa', 'Un helado suave en tu cumpleaños', 'Se canjea con el cupón que llega a su app.', 'Descargar la app de Nutrisa y registrar tu fecha de nacimiento.', 'https://www.nutrisa.com/'),
 array('cumple', 'Vips', 'Una rebanada de pastel en tu cumpleaños', 'La pides en el restaurante al mostrar tu cuenta del programa de lealtad.', 'Cuenta gratis en Wow+. Confirma en tu sucursal antes de ir.', 'https://www.vips.com.mx/'),
 array('cursos', 'Fundación Carlos Slim', 'Más de 100 cursos de oficios y tecnología', 'Desde electricidad y ventas hasta inteligencia artificial. Al terminar te dan constancia.', 'Un correo para crear tu cuenta.', 'https://capacitateparaelempleo.org/'),
 array('cursos', 'PruébaT', 'Matemáticas, lectura e inglés a tu ritmo', 'Clases cortas con ejercicios, para niños y adultos.', '', 'https://pruebat.org/'),
 array('cursos', 'Universidad de Harvard', 'Cursos en línea de Harvard', 'Programación, historia, negocios y más. Tomar la clase no cuesta; el certificado casi siempre sí.', 'Un correo. La mayoría está en inglés.', 'https://pll.harvard.edu/catalog/free'),
 array('cursos', 'IBM SkillsBuild', 'Inteligencia artificial, datos y ciberseguridad', 'Cursos en español con insignias digitales para tu currículum.', 'Crear una cuenta gratis.', 'https://skillsbuild.org/es'),
 array('cursos', 'Google Skillshop', 'Certificaciones de Google Ads y Analytics', 'Estudias en línea y haces el examen ahí mismo.', 'Una cuenta de Google.', 'https://skillshop.withgoogle.com/intl/es-419_ALL/'),
 array('cursos', 'Microsoft Learn', 'Aprende Excel, Azure, programación y más', 'Lecciones cortas en español que puedes hacer en cualquier orden.', '', 'https://learn.microsoft.com/es-mx/training/'),
 array('cursos', 'HubSpot Academy', 'Marketing digital y ventas, con certificado', 'Clases en video en español y examen al final.', 'Crear una cuenta gratis.', 'https://academy.hubspot.com/es/'),
 array('libros', 'Amazon Kindle', 'Libros Kindle que hoy cuestan $0', 'La lista cambia seguido. Los pides y se quedan en tu biblioteca.', 'Cuenta de Amazon y la app Kindle, que también es gratis. Revisa que diga $0.00 antes de pedirlo.', 'https://www.amazon.com.mx/gp/bestsellers/digital-text/?tf=1', '', '', '', '1'),
 array('libros', 'Proyecto Gutenberg', 'Libros clásicos en español', 'Obras que ya son de dominio público, para leer en el celular, la computadora o el Kindle.', '', 'https://www.gutenberg.org/browse/languages/es'),
 array('libros', 'CONALITEG', 'Libros de texto de la SEP en digital', 'De preescolar a secundaria, para consultar en línea.', '', 'https://libros.conaliteg.gob.mx/'),
 array('libros', 'Descarga Cultura UNAM', 'Cuentos, poesía y conferencias para escuchar', 'Audios leídos por escritores y actores.', '', 'https://descargacultura.unam.mx/'),
 array('libros', 'Profeco', 'Revista del Consumidor en digital', 'Comparan productos en laboratorio y dicen cuáles cumplen.', '', 'https://revistadelconsumidor.profeco.gob.mx/'),
 array('tele', 'Pluto TV', 'Canales en vivo y películas', 'Lo ves con anuncios, en la tele, el celular o la computadora.', '', 'https://pluto.tv/'),
 array('tele', 'ViX', 'Telenovelas, noticias y películas', 'Tiene una parte gratis con anuncios. Lo que dice Premium sí se paga.', '', 'https://vix.com/es-es'),
 array('tele', 'Canela.TV', 'Series y películas en español', 'Se ve con anuncios. Tiene una sección para niños.', '', 'https://www.canela.tv/'),
 array('tele', 'Mercado Play', 'Películas y series de Mercado Libre', 'Con anuncios, desde la app o la página.', '', 'https://play.mercadolibre.com.mx/'),
 array('tele', 'Tubi', 'Películas y series con anuncios', 'Un catálogo grande, con títulos doblados y subtitulados.', '', 'https://tubitv.com/'),
 array('tele', 'Plex', 'Películas y canales en vivo', 'Lo ves con anuncios en la tele o en el navegador.', '', 'https://www.plex.tv/es/watch-free/'),
 array('pruebas', 'Amazon', '30 días de Amazon Prime', 'Envíos gratis, Prime Video y ofertas exclusivas durante la prueba. Después cobran $129 al mes.', 'No haber tenido Prime antes.', 'https://www.amazon.com.mx/amazonprime', '', '$129', '1', '1'),
 array('utiles', 'Google', '25 videos con inteligencia artificial', 'Escribes la idea y Google Vids arma el video. Normalmente dan 4 al mes.', 'Una cuenta de Google.', 'https://vids.new/', '2027-01-31 23:59'),
 array('utiles', 'Buró de Crédito', 'Tu reporte de crédito, una vez al año', 'Sirve para ver tus deudas y si alguien pidió un crédito a tu nombre. Mi Score se cobra aparte.', 'Tu identificación y los datos de tus créditos.', 'https://www.burodecredito.com.mx/'),
 array('utiles', 'INAH', 'Museos y zonas arqueológicas en domingo', 'Los domingos no pagan entrada los mexicanos ni los extranjeros que viven en México.', 'Identificación. Confirma el horario del lugar.', 'https://www.inah.gob.mx/museos'),
);
$n = 0; foreach (array_reverse($L) as $d) { if (get_posts(array('post_type' => 'uogr', 'post_status' => 'any', 'title' => $d[2], 'numberposts' => 1))) { continue; } if (uogr_pon(array('c' => $d[0], 'm' => $d[1], 't' => $d[2], 'x' => $d[3], 'q' => $d[4], 'u' => $d[5], 'v' => $d[6] ?? '', 'val' => $d[7] ?? '', 't2' => $d[8] ?? '', 'af' => $d[9] ?? '', 'i' => $d[10] ?? '', 'o' => 'equipo'))) { $n++; } } echo "cargadas $n\n"; uogr_ronda(); print_r(get_option('uogr_log'));
update_option('uogr_av_ult', gmdate('Y-m-d H:i:s'), false);
