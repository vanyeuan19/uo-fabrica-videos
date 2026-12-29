<?php
/* Complementa los bloques 2194 (Privacidad) y 2198 (Cookies). Se corre una vez por consola; guarda copia antes. Cada cambio exige encontrar su texto exactamente una vez. */
$_SERVER['HTTP_HOST'] = 'ultraofertas.mx'; $_SERVER['REQUEST_URI'] = '/'; $_SERVER['HTTPS'] = 'on'; require '/home/n781727/public_html/wp-load.php'; while (ob_get_level()) { ob_end_flush(); }
global $wpdb; $seco = !in_array('escribe', $argv, true); $dir = '/home/n781727/respaldos-snippets/'; $mal = 0;
$T = array(2194 => (string) $wpdb->get_var("SELECT post_content FROM {$wpdb->posts} WHERE ID=2194"), 2198 => (string) $wpdb->get_var("SELECT post_content FROM {$wpdb->posts} WHERE ID=2198"));
if (strpos($T[2194], 'id="seccion-18"') !== false) { echo "ya estaba\n"; exit; } $A = $T;
$cam = function ($id, $de, $a) use (&$T, &$mal) { $n = substr_count($T[$id], $de); if ($n !== 1) { echo "FALLA $id ($n veces): " . mb_substr($de, 0, 70) . "\n"; $mal++; return; } $T[$id] = str_replace($de, $a, $T[$id]); };
/* agrega antes del cierre de la sección $sec */
$fin = function ($id, $sec, $h) use (&$T, &$mal) { $i = strpos($T[$id], 'id="' . $sec . '"'); $j = $i === false ? false : strpos($T[$id], '<div class="legal-section"', $i); if ($j === false) { $j = $i === false ? false : strpos($T[$id], '<!-- Caja de contacto -->', $i); } $k = $j === false ? false : strrpos(substr($T[$id], 0, $j), '</div>'); if (!$k || $k < $i) { echo "FALLA seccion $id $sec\n"; $mal++; return; } $T[$id] = substr($T[$id], 0, $k) . $h . "\n      " . substr($T[$id], $k); };

/* ===== PRIVACIDAD ===== */
$cam(2194, '29 de noviembre de 2026</span>', '<span>Última actualización: 29 de diciembre de 2026</span>');
$cam(2194, '<li><a href="#seccion-17">17. Uso de los servicios de la API de YouTube</a></li>', '<li><a href="#seccion-17">17. Uso de los servicios de la API de YouTube</a></li>' . "\n        " . '<li><a href="#seccion-18">18. Cómo contamos las visitas y para qué usamos tu estado</a></li>');
$cam(2194, 'a través del banner de consentimiento del Sitio o la configuración de su navegador, sin que', 'desde la configuración de su navegador o con los enlaces de la <a href="/cookies/#seccion-8">Sección 8 de la Política de Cookies</a>, sin que');
$fin(2194, 'seccion-2', '  <p><strong>También guardamos lo siguiente, solo si usas esa parte del Sitio:</strong></p>
        <ul>
          <li><strong>Comentarios, dudas, discusiones y votos:</strong> lo que escribes, el nombre con el que participas y, para frenar el spam y las trampas, la dirección IP y el navegador desde donde se envió un comentario. El texto aprobado y tu nombre de usuario son públicos.</li>
          <li><strong>Avisos:</strong> lo que eliges recibir (palabras, tiendas, categorías, horario) y por dónde. Si tienes cuenta, también te avisamos cuando pasa algo con lo que publicaste. Todo se cambia o se apaga en <a href="/avisos/">Avisos</a>.</li>
          <li><strong>Accesos a tu cuenta:</strong> fecha, dirección IP y navegador con que se entra o se intenta entrar, para proteger tu cuenta.</li>
          <li><strong>Clics hacia las tiendas:</strong> fecha, oferta, tienda, un código calculado a partir de tu conexión (no la dirección IP tal cual) y, si entraste a tu cuenta, tu número de usuario, para saber qué ofertas sirven y seguir tu cashback.</li>
          <li><strong>Tu estado de la República, si quieres decirlo.</strong> Se explica en la <a href="#seccion-18">Sección 18</a>.</li>
        </ul>');
$cam(2194, '<p>UltraOfertasMX no vende, alquila ni comercializa datos personales. La información se comparte únicamente bajo los siguientes supuestos:</p>', '<p>UltraOfertasMX no vende, alquila ni comercializa datos personales. La información se comparte únicamente bajo los siguientes supuestos:</p>
        <p><strong>Para que quede claro:</strong> nunca vendemos tus datos. Usamos lo que sabemos para que el Sitio funcione mejor. Aparte, cuando ves un anuncio, Google usa sus propias cookies; y cuando vas a una tienda desde un enlace nuestro, la tienda y su red de afiliados usan las suyas para saber que llegaste desde aquí. Eso lo hacen ellas, con sus propias reglas. Lo detallamos en la <a href="#seccion-10">Sección 10</a> y en la <a href="/cookies/">Política de Cookies</a>.</p>');
$fin(2194, 'seccion-6', '  <p>Entre los proveedores que nos ayudan a operar están:</p>
        <ul>
          <li><strong>Cloudflare:</strong> protege el Sitio y lo hace más rápido, por lo que tu conexión pasa por su red.</li>
          <li><strong>Google Analytics y Jetpack (Automattic):</strong> nos dan estadísticas de visitas, como páginas vistas, tipo de aparato y ciudad o región aproximada.</li>
          <li><strong>Inteligencia artificial de Google y de Cloudflare:</strong> cuando le escribes a Balam o dejas una duda, el texto puede enviarse a esos servicios para entenderlo y contestarte. No mandamos tu nombre, tu correo ni tu cuenta, y no se envían los textos donde detectamos un correo o un teléfono. Aun así, no escribas ahí datos personales.</li>
        </ul>');
$fin(2194, 'seccion-8', '  <p><strong>Otros plazos:</strong></p>
        <ul>
          <li>Clics hacia las tiendas: hasta 180 días.</li>
          <li>Tus gustos («Para ti»): hasta 90 días; tus búsquedas, 30 días y solo en tu aparato.</li>
          <li>Tu estado, si lo dijiste: hasta que lo quites, apagues «Para ti» o cierres tu cuenta.</li>
          <li>Conteos de visitas de la <a href="#seccion-18">Sección 18</a>: hasta 13 meses. No contienen datos de personas.</li>
          <li>Dirección IP en las tarjetas de regalo: se usa solo para que nadie gane dos veces con cuentas distintas y se conserva mientras haga falta para detectar esas trampas.</li>
        </ul>');
$fin(2194, 'seccion-9', '  <p><strong>Cómo pedirlo.</strong> Escríbenos a ese correo con tu nombre, el correo de tu cuenta y lo que necesitas: ver tus datos, corregirlos, borrarlos u oponerte a algún uso. También puedes retirar un permiso que ya habías dado. Es gratis. Si tu solicitud procede, la cumplimos en los 15 días hábiles siguientes a nuestra respuesta.</p>
        <p><strong>Sin escribirnos</strong> puedes: ver, borrar o apagar tus gustos y tu estado en «Mis gustos», en la <a href="/">portada</a>; cambiar o apagar tus avisos en <a href="/avisos/">Avisos</a>; y <a href="/eliminar-datos/">eliminar tu cuenta</a>.</p>
        <p>Si no quedas conforme con nuestra respuesta, puedes acudir a la Secretaría Anticorrupción y Buen Gobierno, que es la autoridad en protección de datos personales en México, dentro de los 15 días hábiles siguientes.</p>');
$fin(2194, 'seccion-10', '  <p><strong>Anuncios de Google.</strong> Mostramos anuncios de Google AdSense. Google y otros proveedores usan cookies para mostrar anuncios según tus visitas a este y a otros sitios. Puedes apagar los anuncios personalizados en la <a href="https://adssettings.google.com" target="_blank" rel="noopener">Configuración de anuncios de Google</a> o en <a href="https://www.aboutads.info" target="_blank" rel="noopener">aboutads.info</a>. Google explica cómo usa estos datos en <a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener">su página para sitios asociados</a>. Nosotros no le damos a Google tu nombre, tu correo, tus gustos ni tu estado para mostrarte anuncios.</p>');
$fin(2194, 'seccion-12', '  <p>Los cambios se publican en esta misma página, con su fecha arriba. Si vamos a usar tus datos para algo distinto de lo que dice este aviso, te lo diremos en el Sitio antes de hacerlo y, cuando la ley lo pida, te pediremos permiso.</p>');
$s18 = '<div class="legal-section" id="seccion-18">
        <h2>18. CÓMO CONTAMOS LAS VISITAS Y PARA QUÉ USAMOS TU ESTADO <span class="legal-badge">Nuevo</span></h2>
        <p><strong>18.1 Qué contamos.</strong> Llevamos la cuenta de cuántas visitas y cuántos clics hacia las tiendas hay cada día según: el tipo de aparato (iPhone, Android o computadora), si el Sitio se abrió desde el icono de la pantalla de inicio, de dónde llegó la visita (buscador, red social, avisos u otro sitio), la hora, el estado de la República y la tienda y la categoría de la oferta.</p>
        <p><strong>18.2 Son sumas, no expedientes.</strong> Guardamos totales, por ejemplo «hoy hubo 40 visitas desde iPhone». En esos conteos no hay nombre, cuenta, dirección IP ni un identificador tuyo, y no sirven para saber qué hizo una persona. No contamos categorías de salud, bebés ni niños.</p>
        <p><strong>18.3 Tu estado, si quieres decirlo.</strong> En «Mis gustos» puedes elegir de qué estado eres. Es opcional. Se guarda en tu aparato y, si entraste a tu cuenta, también en ella. Puedes cambiarlo o quitarlo ahí mismo cuando quieras.</p>
        <p><strong>18.4 Si no lo dices,</strong> calculamos tu estado aproximado a partir de tu conexión en el momento de la visita, sumamos uno a la cuenta de ese estado y no guardamos la dirección IP con ese dato. Es aproximado y puede fallar. No te pedimos la ubicación exacta de tu teléfono ni usamos el GPS. El cálculo se hace en nuestro servidor, con una tabla pública: <a href="https://db-ip.com" target="_blank" rel="noopener">IP Geolocation by DB-IP</a>.</p>
        <p><strong>18.5 Para qué.</strong> Para publicar ofertas y avisos a mejores horas, saber qué tiendas y categorías interesan en cada estado y arreglar lo que falla en cada tipo de aparato. No los vendemos ni los compartimos y no se usan para publicidad.</p>
        <p><strong>18.6 Cómo no entrar en la cuenta.</strong> Si tu navegador tiene encendida la opción «No rastrear» o «Control de privacidad global», no te contamos.</p>
      </div>

';
$i = strpos($T[2194], '<!-- Caja de contacto -->'); if ($i === false || substr_count($T[2194], '<!-- Caja de contacto -->') !== 1) { echo "FALLA caja\n"; $mal++; } else { $T[2194] = substr($T[2194], 0, $i) . $s18 . substr($T[2194], $i); }

/* ===== COOKIES ===== */
$cam(2198, '5 de agosto de 2026</span>', '<span>Última actualización: 29 de diciembre de 2026</span>');
$cam(2198, 'El tratamiento de cookies no esenciales se basa en tu consentimiento libre, específico e informado, otorgado a través del banner de cookies que aparece en tu primera visita al Sitio. Puedes', 'El Sitio no muestra por ahora un banner de cookies. Con este aviso te informamos cuáles se usan, y puedes rechazar las que no son esenciales desde tu navegador o con los enlaces de la <a href="#seccion-8">Sección 8</a>. Puedes');
$cam(2198, 'La lista completa y detallada, con nombres técnicos exactos, está disponible en tiempo real en el panel de configuración de nuestro banner de cookies.', 'Los nombres exactos pueden cambiar; los que hay en tu aparato los puedes ver en la configuración de tu navegador.');
$cam(2198, ', o ajustando tus preferencias directamente desde nuestro banner de cookies (disponible siempre en la parte inferior del Sitio). También', '. También');
$fin(2198, 'seccion-4', '  <p><strong>Anuncios de Google AdSense.</strong> Google y otros proveedores usan cookies para mostrarte anuncios según tus visitas a este y a otros sitios. Puedes apagar los anuncios personalizados en <a href="https://adssettings.google.com" target="_blank" rel="noopener">adssettings.google.com</a> o en <a href="https://www.aboutads.info" target="_blank" rel="noopener">aboutads.info</a>.</p>');
$fila = function ($a) { $h = "<tr>\n"; foreach ($a as $x) { $h .= '                <td>' . $x . "</td>\n"; } return $h . "              </tr>\n            "; };
$cam(2198, '</tbody>', '  ' . $fila(array('Google AdSense', 'Publicitaria (tercero)', 'Mostrar anuncios, limitar cuántas veces se repiten y medir su resultado', 'La define Google')) . '  ' . $fila(array('Jetpack (Automattic)', 'Analítica (tercero)', 'Contar visitas y páginas vistas', 'La define Automattic')) . '  ' . $fila(array('uogu (Local Storage)', 'Personalización (propia)', 'Guardar tus gustos, tus búsquedas y tu estado, solo si lo aceptas en «Para ti» o «Mis gustos»', 'Gustos 90 días; búsquedas 30 días; tu estado, hasta que lo quites')) . '  ' . $fila(array('uo_visita (Session Storage)', 'Medición (propia)', 'Recordar que esta visita ya se contó y de dónde llegó, para sumar totales sin identificarte', 'Se borra al cerrar la pestaña')) . '</tbody>');

foreach ($T as $id => $h) { $a = $A[$id]; echo "$id: " . strlen($a) . ' -> ' . strlen($h) . ' · div ' . (substr_count($a, '<div') - substr_count($a, '</div>')) . ' -> ' . (substr_count($h, '<div') - substr_count($h, '</div>')) . ' · banner ' . substr_count($h, 'banner') . "\n"; if (substr_count($h, '<div') - substr_count($h, '</div>') !== substr_count($a, '<div') - substr_count($a, '</div>')) { $mal++; } }
if ($mal || $seco) { echo $mal ? "NO SE ESCRIBE\n" : "PRUEBA BIEN\n"; exit; }
foreach ($T as $id => $h) { $f = $dir . "bloque-$id-antes-aviso-29dic2026.html"; if (!file_exists($f)) { file_put_contents($f, $A[$id]); } if (md5_file($f) !== md5($A[$id])) { echo "copia mala\n"; exit; } $wpdb->update($wpdb->posts, array('post_content' => $h, 'post_modified' => current_time('mysql'), 'post_modified_gmt' => current_time('mysql', 1)), array('ID' => $id)); clean_post_cache($id); }
foreach (array(2195, 2199) as $p) { clean_post_cache($p); if (function_exists('wp_cache_post_change')) { wp_cache_post_change($p); } } echo "ESCRITO\n";
