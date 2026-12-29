<?php
/* 29 dic, 11:40: el aviso de cookies sí existe y ahora junta los permisos; las IP se conservan sin fecha de borrado (decisión de Sergio). Bloques 2194, 2198 y 2202. Se corre una vez por consola; guarda copia antes. Cada cambio exige encontrar su texto exactamente una vez. */
$_SERVER['HTTP_HOST'] = 'ultraofertas.mx'; $_SERVER['REQUEST_URI'] = '/'; $_SERVER['HTTPS'] = 'on'; require '/home/n781727/public_html/wp-load.php'; while (ob_get_level()) { ob_end_flush(); }
global $wpdb; $seco = !in_array('escribe', $argv, true); $dir = '/home/n781727/respaldos-snippets/'; $mal = 0;
$T = array(2194 => (string) $wpdb->get_var("SELECT post_content FROM {$wpdb->posts} WHERE ID=2194"), 2198 => (string) $wpdb->get_var("SELECT post_content FROM {$wpdb->posts} WHERE ID=2198"), 2202 => (string) $wpdb->get_var("SELECT post_content FROM {$wpdb->posts} WHERE ID=2202"));
if (strpos($T[2194], 'id="seccion-19"') !== false) { echo "ya estaba\n"; exit; } $A = $T;
$cam = function ($id, $de, $a) use (&$T, &$mal) { $n = substr_count($T[$id], $de); if ($n !== 1) { echo "FALLA $id ($n veces): " . mb_substr($de, 0, 70) . "\n"; $mal++; return; } $T[$id] = str_replace($de, $a, $T[$id]); };
/* agrega antes del cierre de la sección $sec */
$fin = function ($id, $sec, $h) use (&$T, &$mal) { $i = strpos($T[$id], 'id="' . $sec . '"'); $j = $i === false ? false : strpos($T[$id], '<div class="legal-section"', $i); if ($j === false) { $j = $i === false ? false : strpos($T[$id], '<!-- Caja de contacto -->', $i); } $k = $j === false ? false : strrpos(substr($T[$id], 0, $j), '</div>'); if (!$k || $k < $i) { echo "FALLA seccion $id $sec\n"; $mal++; return; } $T[$id] = substr($T[$id], 0, $k) . $h . "\n      " . substr($T[$id], $k); };


$conf = '<a href="#permisos">«Configurar permisos»</a>';
/* ===== PRIVACIDAD ===== */
$cam(2194, '<li><a href="#seccion-18">18. Cómo contamos las visitas y para qué usamos tu estado</a></li>', '<li><a href="#seccion-18">18. Cómo contamos las visitas y para qué usamos tu estado</a></li>' . "\n        " . '<li><a href="#seccion-19">19. Dirección IP: qué guardamos, cómo y por qué</a></li>');
$cam(2194, 'desde la configuración de su navegador o con los enlaces de la <a href="/cookies/#seccion-8">Sección 8 de la Política de Cookies</a>, sin que', 'en el aviso de cookies y permisos que aparece en la parte de abajo del Sitio, o más adelante en ' . $conf . ', sin que');
$cam(2194, 'Solo si tocas «Sí, personalizar», anotamos', 'Solo si lo aceptas en el aviso de cookies y permisos o lo enciendes en «Mis gustos», anotamos');
$cam(2194, 'Si tocas «No, gracias», solo', 'Si no lo aceptas, solo');
$cam(2194, 'no te contamos.</p>', 'no te contamos. Tampoco si apagas «Medir visitas» en ' . $conf . '.</p>');
if (preg_match_all('~<li>(?:(?!</li>).)*Dirección IP en las tarjetas(?:(?!</li>).)*</li>|<li>(?:(?!</li>).)*IP(?:(?!</li>).)*nadie gane dos veces(?:(?!</li>).)*</li>~su', $T[2194], $m) === 1) { $T[2194] = str_replace($m[0][0], '<li>Dirección IP: sin fecha de borrado. Qué guardamos, cómo y por qué está en la <a href="#seccion-19">Sección 19</a>.</li>', $T[2194]); } else { echo "FALLA li IP\n"; $mal++; }
$s19 = '<div class="legal-section" id="seccion-19">
        <h2>19. DIRECCIÓN IP: QUÉ GUARDAMOS, CÓMO Y POR QUÉ <span class="legal-badge">Nuevo</span></h2>
        <p><strong>19.1 Qué guardamos.</strong> La dirección IP es el número de tu conexión a internet. Guardamos la que usas al entrar a tu cuenta, al comentar, al participar o reclamar en las tarjetas de regalo, al usar Mi Árbol y al hacer un pedido, junto con la fecha y, en algunos casos, el tipo de navegador o aparato.</p>
        <p><strong>19.2 Cómo.</strong> Se anota de forma automática en la base de datos del Sitio en el momento en que haces una de esas acciones. Solo la consulta quien administra el Sitio y la tratan los proveedores que lo alojan y lo protegen (<a href="#seccion-6">Sección 6</a>). No la publicamos ni la vendemos.</p>
        <p><strong>19.3 Por qué.</strong> Para que nadie gane dos veces con cuentas distintas, para detectar robots, fraudes y accesos no autorizados, y para mejorar el Sitio: saber, en totales, desde qué zonas y tipos de conexión nos visitan y qué hay que arreglar.</p>
        <p><strong>19.4 Cuánto tiempo.</strong> No tiene fecha de borrado: la conservamos mientras el Sitio funcione. Las trampas y los accesos extraños se descubren comparando con registros anteriores, y ver cómo cambian las visitas con los años nos ayuda a mejorar. Algunos registros de seguridad se borran solos antes.</p>
        <p><strong>19.5 Tú decides.</strong> Puedes pedirnos que borremos la tuya o que dejemos de usarla, como se explica en la <a href="#seccion-9">Sección 9</a>. Si hace falta conservar algún dato por ley o por un premio ya entregado, te diremos cuál y por qué.</p>
      </div>

';
$cam(2194, '<!-- Caja de contacto -->', $s19 . '<!-- Caja de contacto -->');
/* ===== COOKIES ===== */
$cam(2198, 'Al navegar y participar en nuestra comunidad, usted acepta el uso de estas tecnologías conforme a los términos detallados a continuación.', 'Las que no son necesarias las decides tú en el aviso de cookies y permisos que aparece en la parte de abajo del Sitio.');
$cam(2198, 'El Sitio no muestra por ahora un banner de cookies. Con este aviso te informamos cuáles se usan, y puedes rechazar las que no son esenciales desde tu navegador o con los enlaces de la <a href="#seccion-8">Sección 8</a>. Puedes', 'En tu primera visita aparece, en la parte de abajo, un solo aviso de cookies y permisos. Ahí puedes tocar «Aceptar todo», «Solo lo necesario» o «Elegir qué permito», y decidir por separado sobre: <strong>Medir visitas</strong> (Google Analytics, Jetpack y nuestros conteos), <strong>Anuncios personalizados</strong> (Google) y <strong>Ofertas según tus gustos</strong>. Mientras no eliges, funcionan la medición y los anuncios de Google; «Ofertas según tus gustos» no se enciende hasta que lo aceptas. Si dices que no a los anuncios personalizados, seguirás viendo anuncios, pero sin personalizar. El permiso para recibir avisos lo pide aparte tu teléfono o navegador. Puedes cambiar tu elección cuando quieras en ' . $conf . ', al pie de las páginas. Puedes');
$cam(2198, 'Puedes gestionar, bloquear o eliminar las cookies en cualquier momento a través de la configuración de tu navegador.', 'Puedes cambiar lo que permites en ' . $conf . ', y también bloquear o eliminar las cookies desde la configuración de tu navegador.');
/* ===== TÉRMINOS ===== */
$cam(2202, 'Solo funciona si la aceptas, y puedes', 'Solo funciona si la aceptas en el aviso de cookies y permisos o en «Mis gustos», y puedes');

foreach ($T as $id => $h) { $a = $A[$id]; echo "$id: " . strlen($a) . ' -> ' . strlen($h) . ' · div ' . (substr_count($a, '<div') - substr_count($a, '</div>')) . ' -> ' . (substr_count($h, '<div') - substr_count($h, '</div>')) . ' · banner ' . substr_count($h, 'banner') . "\n"; if (substr_count($h, '<div') - substr_count($h, '</div>') !== substr_count($a, '<div') - substr_count($a, '</div>')) { $mal++; } }
if ($mal || $seco) { echo $mal ? "NO SE ESCRIBE\n" : "PRUEBA BIEN\n"; exit; }
foreach ($T as $id => $h) { $f = $dir . "bloque-$id-antes-permisos-29dic2026.html"; if (!file_exists($f)) { file_put_contents($f, $A[$id]); } if (md5_file($f) !== md5($A[$id])) { echo "copia mala\n"; exit; } $wpdb->update($wpdb->posts, array('post_content' => $h, 'post_modified' => current_time('mysql'), 'post_modified_gmt' => current_time('mysql', 1)), array('ID' => $id)); clean_post_cache($id); }
foreach (array(2195, 2199, 2203) as $p) { clean_post_cache($p); if (function_exists('wp_cache_post_change')) { wp_cache_post_change($p); } } echo "ESCRITO\n";
