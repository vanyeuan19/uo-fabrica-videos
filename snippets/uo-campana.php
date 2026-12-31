/* UO-CAMPANA · Campaña Mi Árbol Navidad y Año Nuevo 2026 (17 dic 2026, Claude, aprobada por Sergio)
   - 6 publicaciones programadas (17, 19, 21, 23, 27 y 30 dic) a Telegram, página de Facebook, Instagram y Threads.
   - Usa las credenciales que ya existen: bot de Telegram (uocod_tg), token de página/IG (uosoc_sec/uoed_meta), Threads (uosoc_sec th_token).
   - Canal de WhatsApp: lo publica el repartidor (666) desde el Chrome de casa (v1.2). Grupos de FB: programados en Facebook. TikTok: a mano.
   - Interruptor: opción uocamp_on (1 = publica). Estado: admin-ajax.php?action=uocamp&op=estado (admin). Termina solo el 31 dic. */
if (!defined('ABSPATH')) { return; }

function uocamp_tz() { return new DateTimeZone('America/Cancun'); }
function uocamp_ts($s) { return (new DateTime($s, uocamp_tz()))->getTimestamp(); }
function uocamp_url() { return 'https://miarbol.ultraofertas.mx'; }
function uocamp_plan0() {
    $u = uocamp_url(); $ig = '✍️ Escríbelo en tu navegador: miarbol.ultraofertas.mx';
    $h = '#Navidad #AñoNuevo #MensajesSecretos';
    return array(
        1 => array('t' => '2026-12-17 12:20', 'media' => 'reel', 'historia' => 1,
            'tg' => "🎄 ¿Qué te dirían tus amigos y tu familia en secreto?\n\nCrea gratis tu árbol de deseos 🎁 y compártelo: te dejan mensajes y buenos deseos que se abren el 24 de diciembre… o en Año Nuevo 🥂\n\n👨‍👩‍👧 Para ti, tu familia, tu pareja o tu bebé (privado con contraseña).\n⏱️ En 1 minuto y sin registro.\n\n👉 $u",
            'fb' => "🎄 ¿Qué te dirían tus amigos y tu familia en secreto? 💌\nCrea gratis tu árbol de deseos y compártelo en tus historias: te dejan mensajes que se abren el 24 de diciembre o en Año Nuevo 🥂\n👨‍👩‍👧 Árbol para ti, para tu familia, tu pareja o tu bebé (privado con contraseña).\n👉 $u\n#Navidad #AñoNuevo #MiÁrbol",
            'ig' => "🎄 ¿Qué te dirían en secreto? 💌\nCrea gratis tu árbol de deseos: tus amigos y familia te dejan mensajes que se abren el 24 de diciembre o en Año Nuevo 🥂\nPara ti, tu familia, tu pareja o tu bebé.\n$ig\n$h #Navidad2026",
            'th' => "🎄 ¿Qué te dirían tus amigos en secreto? Crea gratis tu árbol de deseos y compártelo: te dejan mensajes que se abren el 24 de diciembre o en Año Nuevo 🥂 Para ti, tu familia, tu pareja o tu bebé 👉 $u"),
        2 => array('t' => '2026-12-19 11:40', 'media' => 'post',
            'tg' => "🎁 Faltan 5 días para Nochebuena. ¿Ya tienes tu árbol de deseos?\n\nCréalo gratis, compártelo en tus historias y deja que te llenen de mensajes que se abren el 24 💌\n\n👉 $u"),
        3 => array('t' => '2026-12-21 19:20', 'media' => 'post',
            'tg' => "👨‍👩‍👧 ¿Y si este año toda la familia se deja buenos deseos? Haz un árbol familiar: todos escriben y lo abren juntos el 24 🎄\n\nTambién para tu pareja 💑 o tu bebé 👶 (privado con contraseña).\n\n👉 $u"),
        4 => array('t' => '2026-12-23 12:15', 'media' => 'post',
            'tg' => "⏰ ¡Mañana es Nochebuena! Último día para crear tu árbol y recibir mensajes secretos que se abren el 24 a medianoche 🎄💌\n\nGratis y en 1 minuto 👉 $u"),
        5 => array('t' => '2026-12-27 12:40', 'media' => 'anio',
            'tg' => "🥂 ¿Qué te desean para el 2027? Crea tu árbol de Año Nuevo gratis: te dejan deseos secretos que se abren a las 12 de la noche del 31 🎆\n\n👉 $u"),
        6 => array('t' => '2026-12-30 18:30', 'media' => 'anio',
            'tg' => "🎆 ¡Mañana se acaba el año! Crea tu árbol y recibe los deseos de tu gente para el 2027 justo a la medianoche 🥂\n\n👉 $u"),
        /* v1.3 (18 dic): mañana y noche hasta Nochebuena. Solo salen con la opción uocamp_ok2=1 (aprobación de Sergio). */
        7 => array('t' => '2026-12-18 20:40', 'media' => 'post', 'ap' => 1,
            'tg' => "🌙 Antes de dormir: crea tu árbol de deseos en 1 minuto y mándalo al grupo de la familia. Mañana amaneces con mensajes secretos 💌 que se abren el 24 🎄\n\nGratis 👉 $u"),
        8 => array('t' => '2026-12-19 20:10', 'media' => 'post', 'ap' => 1,
            'tg' => "💑 ¿Qué te diría tu pareja si fuera secreto? Hagan un árbol para los dos y ábranlo juntos en Nochebuena 🎄\n\nGratis y sin registro 👉 $u"),
        9 => array('t' => '2026-12-20 10:10', 'media' => 'post', 'ap' => 1,
            'tg' => "☕ ¡Buenos días! Faltan 4 días para Nochebuena 🎄 Crea tu árbol gratis, compártelo en tus historias y deja que tus amigos te escriban lo que nunca te dicen 💌\n\n👉 $u"),
        10 => array('t' => '2026-12-20 20:10', 'media' => 'post', 'ap' => 1,
            'tg' => "👶 ¿Primera Navidad de tu bebé? Haz su árbol: abuelos, tíos y padrinos le dejan mensajes y fotos para que los lea cuando crezca 💛\n\nPrivado con contraseña y gratis 👉 $u"),
        11 => array('t' => '2026-12-21 09:50', 'media' => 'post', 'ap' => 1,
            'tg' => "🎁 En tu árbol también puedes poner tu lista de deseos: así tu familia sabe qué regalarte y nadie repite 😉\n\nCréalo gratis 👉 $u"),
        12 => array('t' => '2026-12-22 09:50', 'media' => 'post', 'ap' => 1,
            'tg' => "⏳ Faltan 2 días para Nochebuena. Si creas tu árbol hoy, tu gente tiene todo mañana para escribirte 💌 y se abre el 24 🎄\n\nGratis 👉 $u"),
        13 => array('t' => '2026-12-22 20:10', 'media' => 'post', 'ap' => 1,
            'tg' => "🤫 Nadie ve los mensajes antes de tiempo: todo se abre al mismo tiempo en Nochebuena 🎄 ¿Te animas?\n\nCrea el tuyo gratis 👉 $u"),
        14 => array('t' => '2026-12-23 20:30', 'media' => 'post', 'ap' => 1,
            'tg' => "🌟 Última noche antes de Nochebuena. Crea tu árbol ahora y mándalo al grupo de la familia: mañana lo abren todos juntos 🎄💌\n\nGratis 👉 $u"),
        15 => array('t' => '2026-12-24 10:00', 'media' => 'post', 'ap' => 1,
            'tg' => "🎄 ¡Hoy es Nochebuena! Todavía estás a tiempo: crea tu árbol en 1 minuto y comparte el enlace. Los mensajes se abren esta noche 💌\n\nGratis 👉 $u"),
        16 => array('t' => '2026-12-26 10:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "🥂 Ya pasó Navidad… ¡ahora va el Año Nuevo! Crea tu árbol gratis y recibe los deseos secretos de tu gente para el 2027, se abren a las 12 de la noche del 31 🎆\n\nGratis 👉 $u"),
        17 => array('t' => '2026-12-26 20:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "👨‍👩‍👧 Este Año Nuevo, que toda la familia se deje sus deseos para el 2027 y los abran juntos a la medianoche 🎆\n\nGratis 👉 $u"),
        18 => array('t' => '2026-12-28 10:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "☕ ¡Buenos días! ¿Qué te desean para el 2027? Crea tu árbol de Año Nuevo y compártelo en tus historias 🥂\n\nGratis 👉 $u"),
        19 => array('t' => '2026-12-28 20:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "💑 ¿Qué le deseas a tu pareja para el 2027? Hagan un árbol para los dos y ábranlo juntos en Año Nuevo 🎆\n\nGratis 👉 $u"),
        20 => array('t' => '2026-12-29 10:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "⏳ Faltan 2 días para Año Nuevo. Si creas tu árbol hoy, tu gente tiene tiempo de escribirte sus deseos para el 2027 🥂\n\nGratis 👉 $u"),
        21 => array('t' => '2026-12-29 20:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "🤫 Nadie ve los deseos antes de tiempo: todo se abre al mismo tiempo a las 12 de la noche del 31 🎆 ¿Te animas?\n\nGratis 👉 $u"),
        22 => array('t' => '2026-12-30 10:10', 'media' => 'anio', 'ap' => 1,
            'tg' => "🌟 Último día completo del año para crear tu árbol y mandarlo al grupo de la familia 🥂\n\nGratis 👉 $u"),
        23 => array('t' => '2026-12-31 10:00', 'media' => 'anio', 'ap' => 1,
            'tg' => "🎆 ¡Hoy se acaba el año! Todavía estás a tiempo: crea tu árbol en 1 minuto y comparte el enlace. Los deseos se abren a la medianoche 🥂\n\nGratis 👉 $u"),
    );
}
/* v1.4 (18 dic, pedido de Sergio): desde enero, campañas de los otros eventos (bodas primero, luego XV años), una al día del 3 al 31 de enero. Gratis, sin precios. */
function uocamp_plan_ene() {
    $b = 'https://miarbol.ultraofertas.mx/bodas/'; $x = 'https://miarbol.ultraofertas.mx/xv/';
    $tb = array(
        array('boda', "💍 ¿Te casas este año? Que cada invitado te deje un recuerdo.\n\nPonen un QR en las mesas, sus invitados lo escanean y les dejan un mensaje bonito con su foto de la fiesta. Ustedes lo leen todo al final de la noche 💛\n\nGratis 👉 $b"),
        array('bodaa', "¿Conoces a alguien que se va a casar? 💍\n\nMándale esto: con Mi Árbol sus invitados escanean un QR en la fiesta y les dejan mensajes y fotos para leerlos al terminar la boda. Es gratis y se arma en un minuto.\n\n👉 $b"),
        array('boda', "📖 El libro de firmas que nadie vuelve a abrir… ahora es un QR.\n\nTus invitados escanean, escriben y suben su foto de la fiesta. Todo queda guardado en el árbol de tu boda 💛\n\nGratis 👉 $b"),
        array('boda', "💌 Lo más bonito de una boda son las palabras de la gente que te quiere. Que no se pierdan: pon un QR en las mesas y guárdalas todas en el árbol de tu boda.\n\nGratis 👉 $b"),
        array('bodaa', "👰🤵 Damas de honor, primos, mamás de la novia: ¿quién se casa este año? Pásenle esta idea para su boda 💍 Un QR en las mesas y cada invitado les deja un mensaje con foto.\n\nGratis 👉 $b"),
        array('boda', "📸 Las fotos que toman tus invitados en tu boda casi nunca te llegan. Con Mi Árbol, cada quien sube la suya junto a un mensaje para ustedes 💛\n\nGratis 👉 $b"),
        array('boda', "💍 Ideas para tu boda 2027: 1️⃣ crea el árbol de tu boda, 2️⃣ imprime la tarjeta con el QR (ya viene diseñada, estilo invitación), 3️⃣ tus invitados te dejan mensajes y fotos.\n\nGratis 👉 $b"),
    );
    $tx = array(
        array('xv', "👑 ¿Tus XV años este año? Que cada invitado te deje un recuerdo: con un QR en las mesas te dejan un mensaje con su foto, su voz o un video del vals 💜\n\nGratis 👉 $x"),
        array('xv', "💜 Mamás de quinceañera: un QR en las mesas para que familia y amigos le dejen a su hija mensajes, fotos y videos de su gran día. Todo guardado en un solo lugar.\n\nGratis 👉 $x"),
        array('xv', "🎬 El vals, la sorpresa, el brindis… Tus invitados lo graban y te lo dejan en el árbol de tus XV con un mensaje bonito 👑\n\nGratis 👉 $x"),
    );
    /* v1.6 (23 dic 2026): baby shower (landing /baby-shower/) los días 5, 15, 20 y 30 */
    $y = 'https://miarbol.ultraofertas.mx/baby-shower/';
    $ts = array(
        array('bs', "🍼 ¿Tienes baby shower pronto? Pon un QR en las mesas y cada invitado le deja a tu bebé un mensaje con su foto, su voz o un video 💙 Se queda guardado para cuando crezca.\n\nGratis 👉 $y"),
        array('bs', "👶 Las palabras de la abuela, los consejos de las tías, las fotos de la fiesta… Que no se pierdan: guárdalas en el árbol de tu baby shower.\n\nGratis 👉 $y"),
        array('bs', "💙💗 ¿Niño, niña o sorpresa? Arma el árbol de tu baby shower con invitaciones, mesa de regalos y mensajes para el bebé. En un minuto y gratis.\n\n👉 $y"),
        array('bs', "¿Conoces a alguien que espera bebé? 🍼 Mándale esto: sus invitados le dejan mensajes y fotos al bebé escaneando un QR en el baby shower. Es gratis.\n\n👉 $y"),
    );
    $out = array(); $ib = 0; $ix = 0; $is = 0;
    for ($d = 3; $d <= 31; $d++) {
        $esxv = ($d % 3 === 1);
        $esbs = ($d % 5 === 0 && !$esxv);
        $p = $esbs ? $ts[$is++ % count($ts)] : ($esxv ? $tx[$ix++ % count($tx)] : $tb[$ib++ % count($tb)]);
        $out[100 + $d] = array('t' => sprintf('2027-01-%02d %s', $d, $d % 2 ? '12:40' : '19:40'), 'media' => $p[0], 'tg' => $p[1]);
    }
    /* v1.7 (23 dic 2026, Sergio: «sí, campañas de todo eso»): bautizo, revelación, primera comunión y aniversario,
       una publicación extra los días pares de enero a las 16:20, rotando. Sin precios, siempre gratis. */
    $u = 'https://miarbol.ultraofertas.mx/';
    $te = array(
        array('bau', "🕊️ ¿Bautizo en puerta? Pon un QR en las mesas y cada invitado le deja al bebé una bendición con su foto, su voz o un video. Se guarda para cuando crezca 🤍\n\nGratis 👉 {$u}bautizo/"),
        array('rev', "🎈 ¿Niño o niña? En tu revelación de género, que cada invitado deje su apuesta 💙💗 y un mensaje para el bebé con foto o video.\n\nGratis 👉 {$u}revelacion/"),
        array('com', "⛪ Primera comunión: que nadie se quede sin dejarle un mensaje. Un QR en las mesas y cada invitado le deja un recuerdo con foto, voz o video 🤍\n\nGratis 👉 {$u}primera-comunion/"),
        array('ani', "💞 ¿Bodas de plata, de oro o un aniversario especial? Hijos, nietos y amigos les dejan mensajes con fotos, voz y video en un árbol que se queda para siempre.\n\nGratis 👉 {$u}aniversario/"),
        array('bau', "🤍 Las palabras de los padrinos y los abuelos el día de su bautizo, guardadas para que tu bebé las lea cuando crezca. Invitaciones y mesa de regalos incluidas.\n\nGratis 👉 {$u}bautizo/"),
        array('rev', "💙💗 ¿Quién atina? Arma el árbol de tu revelación: invitaciones, pizarrón de votos niño/niña y mensajes para el bebé. En un minuto.\n\nGratis 👉 {$u}revelacion/"),
        array('com', "🌾 Para su primera comunión: invitaciones con la iglesia y los padrinos, mesa de regalos y un libro de mensajes con fotos de todos los invitados.\n\nGratis 👉 {$u}primera-comunion/"),
        array('ani', "🥂 ¿Conoces a una pareja que cumple años de casados? Regálales esto: un árbol con mensajes, fotos y videos de toda la familia.\n\nGratis 👉 {$u}aniversario/"),
    );
    $ie = 0;
    for ($d = 4; $d <= 30; $d += 2) {
        $p = $te[$ie++ % count($te)];
        $out[200 + $d] = array('t' => sprintf('2027-01-%02d 16:20', $d), 'media' => $p[0], 'tg' => $p[1]);
    }
    return $out;
}
/* v1.5 (21 dic 2026, Sergio): campaña Starlink con su enlace de recomendación. El enlace de las redes lleva a la oferta
   del sitio (post 30010), no al enlace de recomendación directo. Hasta el 26 dic (fin de la promo). */
function uocamp_plan_starlink() {
    $L = 'https://ultraofertas.mx/starlink-mitad-de-precio-6-meses-bono-700-navidad/';
    $d = "\n\n(Enlace de recomendación: si contratas, UltraOfertas también recibe un bono.)";
    $tx = array(
        'A' => "🛰️ ¿Internet en tu casa a MITAD DE PRECIO? Starlink tiene 50% de descuento por 6 meses en su plan Residencial: desde $525 al mes (antes $1,050).\n🎁 Y contratando desde nuestro botón te llevas un bono de $700.\n⏳ Solo hasta el 26 de diciembre · clientes nuevos, zonas seleccionadas.\n\n👉 $L",
        'B' => "📡 ¿Donde vives no llega buen internet? Starlink a mitad de precio por 6 meses y, en algunas zonas, el kit a $0 con el plan Max (en renta).\n🎁 + bono de $700 si contratas desde nuestro enlace.\n\nPon tu dirección y ve tu precio 👉 $L",
        'C' => "🎄 Un regalo para toda la casa: internet satelital Starlink a mitad de precio 6 meses + $700 de bono contratando desde UltraOfertas.\nSolo clientes nuevos, hasta el 26 de diciembre.\n\n👉 $L",
        'D' => "⏳ ¡Quedan 2 días! Starlink a mitad de precio por 6 meses + bono de $700 desde nuestro enlace. Después del 26 vuelve al precio normal.\n\n👉 $L",
        'E' => "🚨 ÚLTIMO DÍA: hoy termina el 50% de descuento de Starlink por 6 meses (y el bono de $700 desde nuestro enlace). Pon tu dirección y ve tu precio antes de la medianoche.\n\n👉 $L",
    );
    $plan = array(
        301 => array('2026-12-22 10:20', 'A', 1), 302 => array('2026-12-22 19:40', 'B', 0),
        303 => array('2026-12-23 10:20', 'C', 1), 304 => array('2026-12-23 19:40', 'A', 0),
        305 => array('2026-12-24 10:00', 'B', 1), 306 => array('2026-12-24 18:30', 'C', 0),
        307 => array('2026-12-25 12:00', 'D', 1), 308 => array('2026-12-25 20:00', 'D', 0),
        309 => array('2026-12-26 09:30', 'E', 1), 310 => array('2026-12-26 17:30', 'E', 0),
    );
    $out = array();
    foreach ($plan as $id => $x) {
        $t = $tx[$x[1]] . $d;
        $out[$id] = array('t' => $x[0], 'media' => 'starlink', 'story' => 'starlinkh', 'historia' => $x[2], 'tg' => $t,
            'ig' => str_replace('👉 ' . $L, '🔗 Está en ultraofertas.mx (enlace en nuestro perfil)', $t) . "\n#Starlink #InternetSatelital #Ofertas #Navidad");
    }
    return $out;
}
/* v1.8 (23 dic, pedido de Sergio): felicitación de Navidad en todas las redes. Sale solo con uocamp_ok_nav=1 (su visto bueno). */
function uocamp_esvideo($m) { return in_array($m, array('reel', 'nav', 'an27', 'rey27'), true) || preg_match('/^(s\d{3,4}|f_[a-z]+_[ab])$/', (string) $m) === 1; }
/* v1.12 (27 dic 2026, Sergio: «varios cupones en una sola publicación… a nuestros canales»): ids 7001-7999 = reel de cupones del día.
   Van a Telegram, Instagram, Threads, TikTok, canal y grupos de WhatsApp y, desde el 28 dic 2026 (Sergio: «lo de facebook en riesgo no importa, envía ahí todo también»), a la página y los grupos de Facebook. A YouTube no (1 al día, reservado a las historias). Apagar: uocamp_cup_off=1. */
function uocamp_escupon($id) { return $id >= 7001 && $id <= 7999; }
/* v1.13 (28 dic 2026, Sergio: «no cada semana, más bien diario… sí quiero cada función»): campaña DIARIA de una función del sitio. Ids 8001 en adelante, uno por día.
   Opción uocamp_fun: ini, hora, orden (funciones), alt, fun[clave][a|b] = textos por red. Da la vuelta sola: primera vuelta con el video «a», la siguiente con el «b».
   v1.14 (28 dic 2026): va a Telegram, página y grupos de Facebook, Instagram (reel e historia), Threads, TikTok y canal de WhatsApp. No a los grupos de WhatsApp ni a YouTube. Sin la página: uocamp_sin_fb=1.
   Una función con «si» espera a que esa opción valga 1; mientras, sale la de «alt». Apagar: uocamp_fun_off=1. Textos y videos: repo v4/funciones/. */
function uocamp_esfun($id) { return $id >= 8001 && $id <= 9999; }
function uocamp_plan_fun() {
    static $m = null; if ($m !== null) { return $m; } $m = array(); $c = get_option('uocamp_fun', array());
    if (get_option('uocamp_fun_off') || !is_array($c) || empty($c['orden']) || empty($c['ini'])) { return $m; }
    $o = array_values($c['orden']); $n0 = (int) floor((uocamp_ts(wp_date('Y-m-d', null, uocamp_tz()) . ' 12:00') - uocamp_ts($c['ini'] . ' 12:00')) / DAY_IN_SECONDS + .5);
    for ($n = max(0, $n0 - 3); $n <= $n0 + 32; $n++) {
        $k = $o[$n % count($o)]; $v = intdiv($n, count($o)) % 2 ? 'b' : 'a'; $f = $c['fun'][$k] ?? array();
        if (!empty($f['si']) && get_option($f['si']) != '1') { $k = $c['alt']; $f = $c['fun'][$k] ?? array(); }
        $d = (new DateTime($c['ini'], uocamp_tz()))->modify('+' . $n . ' days')->format('Y-m-d');
        if (empty($f[$v]['tg']) || uocamp_media('f_' . $k . '_' . $v) === '' || in_array($d, (array) ($c['saltar'] ?? array()), true)) { continue; }
        if (empty($f[$v]['fb'])) { $f[$v]['fb'] = str_replace(array('utm_source=telegram', 'utm_medium=canal'), array('utm_source=facebook', 'utm_medium=pagina'), $f[$v]['tg']) . (preg_match('/(#\S+(?:\s+#\S+)*)\s*$/u', (string) ($f[$v]['ig'] ?? ''), $hh) ? "\n\n" . $hh[1] : ''); }
        $m[8001 + $n] = array_merge($f[$v], array('t' => $d . ' ' . ($c['horas'][$d] ?? $c['hora']), 'media' => 'f_' . $k . '_' . $v, 'story' => 'f_' . $k . '_' . $v . 'h', 'historia' => 1, 'fun' => $k));
    }
    return $m;
}
/* antes de publicar: la página de la función tiene que existir (404 o error del servidor = hoy no sale) */
function uocamp_fun_viva($id, $p) {
    $k = 'uocamp_fv_' . $id; $x = get_transient($k); if ($x !== false) { return $x === 'si'; }
    $r = wp_remote_get($p['url'], array('timeout' => 25, 'redirection' => 3)); $c = is_wp_error($r) ? 0 : (int) wp_remote_retrieve_response_code($r); $ok = !in_array($c, array(404, 410), true) && $c < 500;
    set_transient($k, $ok ? 'si' : 'no', $ok ? DAY_IN_SECONDS : HOUR_IN_SECONDS); uocamp_log('#' . $id . ' ' . $p['fun'] . ': la página responde ' . $c . ($ok ? '' : ', no se publica')); return $ok;
}
/* visitas que trae cada campaña: utm_campaign=fun_<clave>. Solo totales por función y red */
add_action('template_redirect', function () {
    $c = isset($_GET['utm_campaign']) ? sanitize_key($_GET['utm_campaign']) : ''; if (!preg_match('/^fun_([a-z]+)2?$/', $c, $m) || preg_match('/bot|crawl|spider|preview|facebookexternalhit|whatsapp|telegram|slurp|curl/i', (string) ($_SERVER['HTTP_USER_AGENT'] ?? 'bot'))) { return; }
    $v = (array) get_option('uocamp_fun_vis', array()); $s = substr(sanitize_key($_GET['utm_source'] ?? 'otro'), 0, 12); $v[$m[1]][$s] = (int) ($v[$m[1]][$s] ?? 0) + 1; update_option('uocamp_fun_vis', $v, false);
}, 1);
function uocamp_plan_nav() {
    $t = "🎄✨ ¡Feliz Navidad!\n\nGracias por estar con nosotros en cada oferta de este 2026. Que hoy tu casa se llene de paz, amor y momentos que no tienen precio. 💛\n\nCon cariño, la familia UltraOfertas 🎁";
    $h = "\n\n#FelizNavidad #Navidad2026 #UltraOfertas";
    return array(300 => array('t' => '2026-12-24 22:20', 'media' => 'nav', 'historia' => 1, 'story' => 'navh', 'apn' => 1,
        'tg' => $t, 'wa' => $t, 'fb' => $t . $h, 'ig' => $t . $h . ' #Navidad #Mexico', 'th' => $t));
}
/* v1.9 (24 dic): Año Nuevo y Reyes en video 3D, aprobados y programados por Sergio («si prográmalos»). */
function uocamp_plan_fiestas() {
    $a = "🎆🎁 ¡Feliz Año Nuevo!\n\nRegalo por regalo, así armamos este 2026 contigo. Que tu 2027 esté lleno de salud, regalos y buenas ofertas. 🥂\n\nGracias por ser parte de la familia UltraOfertas 💛";
    $r = "👑🐪 ¡Felices Reyes!\n\nYa vienen Melchor, Gaspar y Baltasar, puntada por puntada. ¿Ya pusiste tu zapato? 👟✨\n\nCuéntanos: ¿qué les pediste este año?\n\nCon cariño, la familia UltraOfertas 💛";
    $ha = "\n\n#FelizAñoNuevo #AñoNuevo2027 #UltraOfertas"; $hr = "\n\n#DiaDeReyes #ReyesMagos #UltraOfertas";
    return array(
        401 => array('t' => '2026-12-31 20:30', 'media' => 'an27', 'historia' => 1, 'story' => 'an27h', 'tg' => $a, 'wa' => $a, 'fb' => $a . $ha, 'ig' => $a . $ha . ' #Mexico', 'th' => $a),
        402 => array('t' => '2027-01-05 17:30', 'media' => 'rey27', 'historia' => 1, 'story' => 'rey27h', 'tg' => $r, 'wa' => $r, 'fb' => $r . $hr, 'ig' => $r . $hr . ' #Mexico', 'th' => $r));
}
/* v1.10 (24 dic, Sergio: «sí publícalo y hay que hacer más videos así para publicar en todas las redes a partir de ahora»):
   serie de reels con historia. Cada episodio vive en la opción uocamp_serie [id 501+ => t, tg, y textos por red]; su video es
   uocamp_media['s<id>'] y su imagen 's<id>h'. Un episodio nuevo no necesita tocar este código. */
function uocamp_plan_serie() {
    $out = array(); $s = get_option('uocamp_serie', array());
    /* 31 dic 2026 (Sergio: ver los videos en la Sala antes de que salgan): si ahí dice «No aprobado», no sale en ninguna red. El 30 dic salió el 863 aunque él había dicho que no. */
    $no = function_exists('uosala_no') ? uosala_no() : array();
    foreach ((is_array($s) ? $s : array()) as $id => $p) {
        $id = (int) $id; if (isset($no[$id]) || $id < 501 || ($id > 899 && !uocamp_escupon($id)) || empty($p['t']) || empty($p['tg']) || (function_exists('uosala_puede') && !uosala_puede($id, $p['t'])) || !empty($p['off']) || (uocamp_escupon($id) && (get_option('uocamp_cup_off') || (function_exists('uoest_puede') && !uoest_puede('cup', $id, $p['t']))))) { continue; }
        $out[$id] = array_merge($p, array('media' => 's' . $id, 'story' => 's' . $id . 'h', 'historia' => 1));
    }
    return $out;
}
function uocamp_plan() { $ok = get_option('uocamp_ok2') === '1'; $okn = get_option('uocamp_ok_nav') === '1'; return array_filter(uocamp_plan0() + uocamp_plan_ene() + uocamp_plan_starlink() + uocamp_plan_nav() + uocamp_plan_fiestas() + uocamp_plan_serie() + uocamp_plan_fun() + (function_exists('uocb_plan') ? uocb_plan() : array()) + (function_exists('uofl_plan') ? uofl_plan() : array()) + (function_exists('uocg_plan') ? uocg_plan() : array()), function ($p) use ($ok, $okn) { return (empty($p['ap']) || $ok) && (empty($p['apn']) || $okn); }); }
/* Texto por red: si no hay uno propio, sale del de Telegram (Instagram sin enlace clicable, Threads ≤ 500) */
function uocamp_texto($p, $red) {
    if (!empty($p[$red])) { return $p[$red]; }
    $t = $p['tg'];
    $m = isset($p['media']) ? $p['media'] : '';
    $hf = in_array($m, array('boda', 'bodaa'), true) ? '#boda #bodas2027 #novios #ideasparaboda' : ($m === 'xv' ? '#XVaños #quinceañera #misXV #ideasparaXV' : ($m === 'bs' ? '#babyshower #bebé #embarazo #ideasbabyshower' : (isset(array('bau' => '#bautizo #bautizobebé #ideasbautizo', 'rev' => '#revelacióndegénero #niñooniña #genderreveal #embarazo', 'com' => '#primeracomunión #comunión #ideasprimeracomunión', 'ani' => '#aniversario #bodasdeplata #bodasdeoro #amor')[$m]) ? array('bau' => '#bautizo #bautizobebé #ideasbautizo', 'rev' => '#revelacióndegénero #niñooniña #genderreveal #embarazo', 'com' => '#primeracomunión #comunión #ideasprimeracomunión', 'ani' => '#aniversario #bodasdeplata #bodasdeoro #amor')[$m] : '#Navidad #AñoNuevo #MiÁrbol')));
    $hi = in_array($m, array('boda', 'bodaa'), true) ? '#boda #bodas2027 #novios #ideasparaboda #bodamexicana #comprometidos' : ($m === 'xv' ? '#XVaños #quinceañera #misXV #ideasparaXV #fiestadeXV' : ($m === 'bs' ? '#babyshower #bebé #embarazo #ideasbabyshower #mamáprimeriza #babyshowerideas' : (isset(array('bau' => '#bautizo #bautizobebé #ideasbautizo', 'rev' => '#revelacióndegénero #niñooniña #genderreveal #embarazo', 'com' => '#primeracomunión #comunión #ideasprimeracomunión', 'ani' => '#aniversario #bodasdeplata #bodasdeoro #amor')[$m]) ? array('bau' => '#bautizo #bautizobebé #ideasbautizo', 'rev' => '#revelacióndegénero #niñooniña #genderreveal #embarazo', 'com' => '#primeracomunión #comunión #ideasprimeracomunión', 'ani' => '#aniversario #bodasdeplata #bodasdeoro #amor')[$m] . ' #MiÁrbol' : '#Navidad #AñoNuevo #MensajesSecretos')));
    if ($m === 'starlink') { $hf = '#Starlink #InternetSatelital #Ofertas'; }
    if ($red === 'fb') { return $t . "\n" . $hf; }
    if ($red === 'ig') { return preg_replace_callback('~👉 https://(miarbol\.ultraofertas\.mx[^\s]*?)/?(\s|$)~u', function ($mm) { return '✍️ Escríbelo en tu navegador: ' . $mm[1] . $mm[2]; }, str_replace('Gratis 👉', "Gratis 💛\n👉", $t)) . "\n" . $hi; }
    if ($red === 'th') { return mb_substr(preg_replace("~\n+~", ' ', $t), 0, 495); }
    return $t;
}
function uocamp_media($k) { $m = get_option('uocamp_media', array()); return is_array($m) && !empty($m[$k]) ? $m[$k] : ''; }
/* 24 dic 2026: WhatsApp Web rechaza videos de más de 10 MB. Se usa la copia ligera <video>-wa.mp4; sin ella y con un video pesado, '' (va la imagen). */
function uocamp_media_wa($k) {
    $u = uocamp_media($k); if (!uocamp_esvideo($k) || $u === '') { return $u; }
    $up = wp_upload_dir(); $w = preg_replace('/\.mp4$/', '-wa.mp4', $u); $r = str_replace($up['baseurl'], $up['basedir'], $w);
    if (is_file($r) && filesize($r) < 9.5e6) { return $w; }
    $r = str_replace($up['baseurl'], $up['basedir'], $u); return is_file($r) && filesize($r) < 9.5e6 ? $u : '';
}
function uocamp_est() { $e = get_option('uocamp_est', array()); return is_array($e) ? $e : array(); }
function uocamp_log($t) { $l = get_option('uocamp_log', array()); if (!is_array($l)) { $l = array(); } array_unshift($l, current_time('mysql') . ' · ' . $t); update_option('uocamp_log', array_slice($l, 0, 120), false); }
function uocamp_http($url, $body, $timeout = 60) {
    $r = wp_remote_post($url, array('timeout' => $timeout, 'body' => $body));
    if (is_wp_error($r)) { return array(0, array('error' => array('message' => $r->get_error_message()))); }
    return array((int) wp_remote_retrieve_response_code($r), json_decode(wp_remote_retrieve_body($r), true));
}
function uocamp_err($c, $j) { return 'HTTP ' . $c . ' ' . mb_substr(is_array($j) ? (isset($j['error']['message']) ? $j['error']['message'] : (isset($j['description']) ? $j['description'] : wp_json_encode($j))) : '', 0, 180); }

/* Publica una red de una publicación. Devuelve array con ok|pend|err. */
function uocamp_red($id, $p, $red) {
    $media = $p['media']; $url = uocamp_media($media); $txt = uocamp_texto($p, $red);
    if ($url === '') { return array('err' => 'sin media ' . $media); }
    if ($red === 'tg') {
        if (!function_exists('uocod_tg')) { return array('err' => 'sin bot'); }
        $chat = '@' . (function_exists('uocre_canal') ? uocre_canal() : 'UltraOfertasMXCanal');
        $r = uocamp_esvideo($media) ? uocod_tg('sendVideo', array('chat_id' => $chat, 'video' => $url, 'caption' => mb_substr($txt, 0, 1000), 'supports_streaming' => 'true'))
                               : uocod_tg('sendPhoto', array('chat_id' => $chat, 'photo' => $url, 'caption' => mb_substr($txt, 0, 1000)));
        $j = is_array($r) && isset($r[1]) ? $r[1] : $r;
        return (is_array($j) && !empty($j['ok'])) ? array('ok' => 'msg ' . ($j['result']['message_id'] ?? '')) : array('err' => 'telegram ' . mb_substr(wp_json_encode($j), 0, 180));
    }
    $m = function_exists('uoed_meta') ? uoed_meta() : null;
    if (in_array($red, array('fb', 'ig', 'igh'), true) && !$m) { return array('err' => 'sin token de Meta'); }
    $gv = 'https://graph.facebook.com/' . $m['gv'] . '/';
    if ($red === 'fb') {
        if (uocamp_esvideo($media)) {
            if (function_exists('uorfb_campana') && ($pc = uorfb_campana($id, $p, $url, $txt))) { return $pc; } /* 24 dic 2026: con banner de afiliado, desde la PC (UO-REELFB) */
            list($c, $j) = uocamp_http($gv . $m['page'] . '/video_reels', array('upload_phase' => 'start', 'access_token' => $m['tok']));
            if ($c !== 200 || empty($j['video_id'])) { return array('err' => 'fb start ' . uocamp_err($c, $j)); }
            $vid = $j['video_id'];
            $up = wp_upload_dir(); $ruta = str_replace($up['baseurl'], $up['basedir'], $url); /* subida binaria: Facebook no puede leer /uploads por robots.txt */
            $bytes = is_readable($ruta) ? file_get_contents($ruta) : '';
            if ($bytes === '' || !function_exists('uoed_rupload')) { return array('err' => 'fb sin archivo local'); }
            $u = uoed_rupload('https://rupload.facebook.com/video-upload/' . $m['gv'] . '/' . $vid, $m['tok'], $bytes);
            if ($u !== true) { return array('err' => 'fb subida ' . $u); }
            list($c, $j) = uocamp_http($gv . $m['page'] . '/video_reels', array('upload_phase' => 'finish', 'video_id' => $vid, 'video_state' => 'PUBLISHED', 'description' => mb_substr($txt, 0, 2000), 'access_token' => $m['tok']));
            return ($c === 200 && !empty($j['success'])) ? array('ok' => 'reel ' . $vid) : array('err' => 'fb finish ' . uocamp_err($c, $j));
        }
        list($c, $j) = uocamp_http($gv . $m['page'] . '/photos', array('url' => $url, 'caption' => $txt, 'access_token' => $m['tok']));
        return ($c === 200 && (!empty($j['post_id']) || !empty($j['id']))) ? array('ok' => 'foto ' . ($j['post_id'] ?? $j['id'])) : array('err' => 'fb ' . uocamp_err($c, $j));
    }
    if ($red === 'ig' || $red === 'igh') {
        $b = array('access_token' => $m['tok']);
        if ($red === 'igh') { $b['media_type'] = 'STORIES'; $b['image_url'] = uocamp_media(!empty($p['story']) ? $p['story'] : 'story'); }
        elseif (uocamp_esvideo($media)) { $b['media_type'] = 'REELS'; $b['video_url'] = $url; $b['caption'] = mb_substr($txt, 0, 2200); $b['share_to_feed'] = 'true'; $b['thumb_offset'] = '5000'; }
        else { $b['image_url'] = $url; $b['caption'] = mb_substr($txt, 0, 2200); }
        list($c, $j) = uocamp_http($gv . $m['ig'] . '/media', $b);
        return ($c === 200 && !empty($j['id'])) ? array('pend' => $j['id'], 'pt' => time()) : array('err' => 'ig ' . uocamp_err($c, $j));
    }
    if ($red === 'th') {
        $cfg = function_exists('uosoc_cfg') ? uosoc_cfg() : array(); $sec = function_exists('uosoc_sec') ? uosoc_sec() : array();
        if (empty($sec['th_token'])) { return array('err' => 'sin token de Threads'); }
        $u = 'https://graph.threads.net/v1.0/' . rawurlencode(!empty($cfg['th_user']) ? $cfg['th_user'] : 'me');
        $b = array('text' => $txt, 'access_token' => $sec['th_token']);
        if (uocamp_esvideo($media)) { $b['media_type'] = 'VIDEO'; $b['video_url'] = $url; } else { $b['media_type'] = 'IMAGE'; $b['image_url'] = $url; }
        list($c, $j) = uocamp_http($u . '/threads', $b);
        return ($c === 200 && !empty($j['id'])) ? array('pend' => $j['id'], 'pt' => time()) : array('err' => 'threads ' . uocamp_err($c, $j));
    }
    return array('err' => 'red desconocida');
}
/* Segundo paso de Instagram y Threads: publicar el contenedor cuando ya está procesado */
function uocamp_fin($red, $x) {
    if ($red === 'th') {
        $cfg = uosoc_cfg(); $sec = uosoc_sec(); $u = 'https://graph.threads.net/v1.0/' . rawurlencode(!empty($cfg['th_user']) ? $cfg['th_user'] : 'me');
        if (time() - (int) $x['pt'] < 40) { return $x; }
        list($c, $j) = uocamp_http($u . '/threads_publish', array('creation_id' => $x['pend'], 'access_token' => $sec['th_token']));
        if ($c === 200 && !empty($j['id'])) { return array('ok' => 'hilo ' . $j['id']); }
        return time() - (int) $x['pt'] > 3600 ? array('err' => 'threads publicar ' . uocamp_err($c, $j)) : $x;
    }
    $m = uoed_meta(); if (!$m) { return array('err' => 'sin token'); }
    $gv = 'https://graph.facebook.com/' . $m['gv'] . '/';
    $r = wp_remote_get(add_query_arg(array('fields' => 'status_code', 'access_token' => $m['tok']), $gv . $x['pend']), array('timeout' => 30));
    $st = is_wp_error($r) ? '' : (json_decode(wp_remote_retrieve_body($r), true)['status_code'] ?? '');
    if ($st === 'FINISHED') {
        list($c, $j) = uocamp_http($gv . $m['ig'] . '/media_publish', array('creation_id' => $x['pend'], 'access_token' => $m['tok']));
        return ($c === 200 && !empty($j['id'])) ? array('ok' => 'ig ' . $j['id']) : array('err' => 'ig publicar ' . uocamp_err($c, $j));
    }
    if ($st === 'ERROR' || $st === 'EXPIRED' || time() - (int) $x['pt'] > 2 * HOUR_IN_SECONDS) { return array('err' => 'ig contenedor ' . ($st ?: 'sin respuesta')); }
    return $x;
}
function uocamp_paso($forzar = 0) {
    if (!get_option('uocamp_on') && !$forzar) { return; }
    if (get_transient('uocamp_lock')) { return; } set_transient('uocamp_lock', 1, 240);
    $e = uocamp_est(); $ahora = time();
    foreach (uocamp_plan() as $id => $p) {
        $t = uocamp_ts($p['t']);
        if ($forzar !== $id && ($t > $ahora || $ahora - $t > 8 * HOUR_IN_SECONDS)) { continue; }
        $redes = array('tg', 'fb', 'ig', 'th'); if (!empty($p['historia'])) { $redes[] = 'igh'; } if ((uocamp_escupon($id) || uocamp_esfun($id)) && get_option('uocamp_sin_fb')) { $redes = array_diff($redes, array('fb')); }
        if (uocamp_esfun($id) && !uocamp_fun_viva($id, $p)) { continue; }
        if (isset($p['redes'])) { $redes = array_intersect($redes, (array) $p['redes']); } /* 29 dic: folletos (905), solo canales de Telegram y WhatsApp */
        foreach ($redes as $red) {
            $x = isset($e[$id][$red]) ? $e[$id][$red] : null;
            if ($x && (isset($x['ok']) || isset($x['err']))) { continue; }
            if ($red === 'fb' && $x && ($x['pend'] ?? '') === 'pc') { $pc = function_exists('uorfb_fin') ? uorfb_fin($id, $x) : null; $e[$id][$red] = $pc ?: uocamp_red($id, $p, $red); }
            elseif ($x && isset($x['pend'])) { $e[$id][$red] = uocamp_fin($red === 'igh' ? 'ig' : $red, $x); }
            else { $e[$id][$red] = uocamp_red($id, $p, $red); }
            $y = $e[$id][$red];
            if (isset($y['ok']) || isset($y['err'])) { uocamp_log('#' . $id . ' ' . $red . ': ' . (isset($y['ok']) ? 'publicado ' . $y['ok'] : 'ERROR ' . $y['err'])); }
            update_option('uocamp_est', $e, false);
        }
    }
    delete_transient('uocamp_lock');
}
add_filter('cron_schedules', function ($s) { $s['uocamp5'] = array('interval' => 300, 'display' => 'Cada 5 min (campaña)'); return $s; });
add_action('init', function () { if (time() < uocamp_ts('2027-12-31 23:59')) { if (!wp_next_scheduled('uocamp_paso')) { wp_schedule_event(time() + 60, 'uocamp5', 'uocamp_paso'); } } elseif ($n = wp_next_scheduled('uocamp_paso')) { wp_unschedule_event($n, 'uocamp_paso'); } });
add_action('uocamp_paso', 'uocamp_paso');

add_action('wp_ajax_uocamp', function () {
    if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
    $op = sanitize_key($_REQUEST['op'] ?? '');
    if ($op === 'media' && $_SERVER['REQUEST_METHOD'] === 'POST') { $m = (array) get_option('uocamp_media', array()); foreach (array('reel', 'story', 'post', 'anio', 'boda', 'bodaa', 'xv', 'bs', 'bau', 'rev', 'com', 'ani', 'starlink', 'starlinkh', 'nav', 'navh', 'an27', 'an27h', 'rey27', 'rey27h') as $k) { if (isset($_POST[$k])) { $m[$k] = esc_url_raw((string) wp_unslash($_POST[$k])); } } update_option('uocamp_media', $m, false); }
    if ($op === 'on' && $_SERVER['REQUEST_METHOD'] === 'POST') { update_option('uocamp_on', (int) ($_POST['v'] ?? 0), false); }
    if ($op === 'reintentar' && $_SERVER['REQUEST_METHOD'] === 'POST') { $e = uocamp_est(); $i = (int) ($_POST['id'] ?? 0); $rd = sanitize_key($_POST['red'] ?? ''); if (isset($e[$i][$rd]['err'])) { unset($e[$i][$rd]); update_option('uocamp_est', $e, false); } }
    if ($op === 'ahora' && $_SERVER['REQUEST_METHOD'] === 'POST') { delete_transient('uocamp_lock'); uocamp_paso((int) ($_POST['id'] ?? 0)); }
    $plan = array(); foreach (uocamp_plan() as $id => $p) { $plan[$id] = array('t' => $p['t'], 'media' => $p['media']); }
    wp_send_json(array('ok' => true, 'on' => (int) get_option('uocamp_on'), 'media' => get_option('uocamp_media'), 'plan' => $plan, 'est' => uocamp_est(), 'visitas_funciones' => get_option('uocamp_fun_vis', array()), 'log' => array_slice((array) get_option('uocamp_log', array()), 0, 30), 'cron' => wp_next_scheduled('uocamp_paso')));
});

/* ---------- v1.2 (17 dic 14:30, pedido de Sergio): canal de WhatsApp por el repartidor (666) del Chrome de casa ----------
   Como las dinamicas (702): el sitio decide y la extension de la PC publica. Publicaciones 2-6, 5 min despues de la hora
   del plan; validas hasta 6 h despues (si la PC estuvo apagada, despues ya no). Estado en uocamp_est[id]['wa']. */
/* v1.11 (24 dic, Sergio: «usa mi PC para hacerlo»): los videos van completos al canal y también al estado del canal
   (extensión 1.8). Si el video falla una vez, el canal lleva la imagen. */
function uocamp_ext18() { return version_compare(isset($_GET['v']) ? (string) $_GET['v'] : '0', '1.8', '>='); }
function uocamp_wah_toca() {
    if (get_option('uocamp_wah_off') || !uocamp_ext18()) { return 0; }
    $e = uocamp_est(); $ahora = time(); $h = (int) wp_date('G'); if (($h < 9 || $h >= 22) && wp_date('Y-m-d') !== '2026-12-24') { return 0; } /* 24 dic, Sergio: la felicitación sale esta noche */
    $w = get_option('uohis_wah', array()); if ($ahora - (int) ($w['ult']['t'] ?? 0) < 20 * MINUTE_IN_SECONDS) { return 0; }
    foreach (uocamp_plan() as $id => $p) {
        if ($id < 300 || !uocamp_esvideo($p['media']) || uocamp_media_wa($p['media']) === '' || !empty($e[$id]['wah']['ok']) || (int) ($e[$id]['wah']['n'] ?? 0) >= 2) { continue; }
        $t = uocamp_ts($p['t']) + 12 * MINUTE_IN_SECONDS;
        if ($t <= $ahora && $ahora - $t < 10 * HOUR_IN_SECONDS && !empty($e[$id]['wa']['ok'])) { return $id; }
    }
    return 0;
}
function uocamp_wa_toca() {
    $e = uocamp_est(); $ahora = time();
    foreach (uocamp_plan() as $id => $p) {
        if ($id < 2 || !empty($p['sinwa']) || !empty($e[$id]['wa']['ok'])) { continue; } /* sinwa y gr: UO-CAMPANAS (30 dic) elige canal por pieza */
        $t = uocamp_ts($p['t']) + 5 * MINUTE_IN_SECONDS;
        if ($t <= $ahora && $ahora - $t < 6 * HOUR_IN_SECONDS && (int) (isset($e[$id]['wa']['n']) ? $e[$id]['wa']['n'] : 0) < 3) { return $id; }
    }
    return 0;
}
/* 24 dic 2026 (Sergio: «a mis seguidores en todos mis canales, en todas las redes, lo de Feliz Navidad»): la felicitación (#300) va también,
   una sola vez, a cada grupo de WhatsApp y de Facebook del repartidor, con la imagen, de 9 a 22 h y con 10 min o más entre dos grupos de la misma red. */
function uocamp_grupos_toca($rc, $er) {
    if (get_option('uocamp_grupos_off')) { return; } $pl = uocamp_plan();
    foreach ($pl as $id => $p) { if ((int) $id === 300 || uocamp_escupon($id) || (uocamp_esfun($id) && !get_option('uocamp_sin_fb') && !empty(uocamp_est()[$id]['fb']['ok'])) || !empty($p['gr'])) { uocamp_grupo_uno((int) $id, $p, $rc, $er); } }
}
function uocamp_grupo_uno($id, $p, $rc, $er) { $fun = uocamp_esfun($id); $cup = uocamp_escupon($id) || $fun; /* la función del día va solo a los grupos de Facebook; todo cuenta dentro del tope diario de cada grupo */
    $ahora = time(); $t = uocamp_ts($p['t']) + ($cup ? 10 * MINUTE_IN_SECONDS : 0); $h = (int) wp_date('G'); $e = uocamp_est();
    if ($ahora < $t || $ahora - $t > ($cup ? 8 : 14) * HOUR_IN_SECONDS || (($h < 9 || $h >= 22) && wp_date('Y-m-d') !== '2026-12-24')) { return; }
    foreach ($rc['dest'] as $k => $d) {
        if (empty($d['on']) || !in_array($d['tipo'], array('wag', 'fb'), true) || trim((string) $d['nombre']) === '' || ($d['tipo'] === 'wag' && !get_option('uorap_wag_activo')) || ($fun && (isset($p['gr']) ? !in_array($d['tipo'], $p['gr'], true) : $d['tipo'] !== 'fb')) || ($cup && $d['tipo'] === 'fb' && get_option('uocamp_sin_fb')) || ($cup && (int) ($er['cuenta'][$k] ?? 0) >= (int) $d['tope'])) { continue; }
        $x = $e[$id]['g_' . $k] ?? array(); if (!empty($x['ok']) || (int) ($x['n'] ?? 0) >= 2) { continue; }
        $red = $d['tipo'] === 'fb' ? 'fb' : 'wa'; $ult = (int) ($er[$d['tipo'] === 'fb' ? 'ult_fb' : 'ult_wag'] ?? 0);
        if ($ahora - $ult < 10 * MINUTE_IN_SECONDS || $ahora < (int) ($er['pausa'][$red]['hasta'] ?? 0) || $ahora < (int) ($er['pausa'][$k]['hasta'] ?? 0)) { continue; }
        $tx = uocamp_texto($p, $red); $job = wp_generate_password(12, false);
        $e[$id]['g_' . $k] = array('n' => (int) ($x['n'] ?? 0) + 1, 'err' => 'enviado a la PC, sin respuesta'); update_option('uocamp_est', $e, false);
        $er['res'] = array('job' => $job, 'dst' => $k, 'id' => 0, 'ts' => $ahora, 'camp' => $id, 'grupo' => $k); $er['latido'] = $ahora; $er['ult_motivo'] = ($fun ? 'función del día ' : ($cup ? 'cupones ' : 'felicitación ')) . $k; if ($cup) { $er['cuenta'][$k] = (int) ($er['cuenta'][$k] ?? 0) + 1; } uorep_guarda($er);
        wp_send_json(array('ok' => true, 'n' => wp_create_nonce('uorep'), 'job' => array('job' => $job, 'dst' => $k, 'tipo' => $d['tipo'], 'nombre' => $d['nombre'], 'url' => $d['url'], 'modo' => $rc['modo'],
            'id' => 0, 'titulo' => (string) strtok($tx, "\n"), 'texto' => $tx, 'img' => uocamp_media($p['story']))));
    }
}
add_action('wp_ajax_uorep_trabajo', function () {
    if (!current_user_can('manage_options') || !function_exists('uorep_cfg') || !function_exists('uorep_est') || !function_exists('uorep_guarda')) { return; }
    if (!get_option('uocamp_on')) { return; }
    $rc = uorep_cfg();
    if ($rc['modo'] === 'apagado' || get_option('uorep_off') || get_option('uo_pausa_trabajos')) { return; }
    $d = isset($rc['dest']['wa']) ? $rc['dest']['wa'] : null;
    if (!$d || empty($d['on']) || trim((string) $d['nombre']) === '') { return; }
    $er = uorep_est(); $ahora = time();
    if (!empty($er['res'])) { return; }
    foreach (array('wa') as $r) { if (!empty($er['pausa'][$r]['hasta']) && $ahora < (int) $er['pausa'][$r]['hasta']) { return; } }
    $id = uocamp_wa_toca(); $est_ = 0;
    if (!$id) { $id = uocamp_wah_toca(); $est_ = $id ? 1 : 0; }
    if (!$id) { uocamp_grupos_toca($rc, $er); return; }
    $p = uocamp_plan()[$id];
    $texto = uocamp_texto($p, 'wa');
    $img = uocamp_media_wa($p['media']); $en = uocamp_est(); $vid = $img !== '' && uocamp_esvideo($p['media']) && uocamp_ext18() && ($est_ || empty($en[$id]['wa']['n'])); if (!$vid) if ($img === '' || uocamp_esvideo($p['media'])) { $img = uocamp_media(!empty($p['story']) ? $p['story'] : 'post'); }
    $job = wp_generate_password(12, false);
    $er['res'] = array('job' => $job, 'dst' => 'wa', 'id' => 0, 'ts' => $ahora, 'camp' => $id, 'estado' => $est_);
    $er['latido'] = $ahora; $er['ult_motivo'] = 'campaña #' . $id;
    uorep_guarda($er);
    wp_send_json(array('ok' => true, 'n' => wp_create_nonce('uorep'), 'job' => array(
        'job' => $job, 'dst' => 'wa', 'tipo' => $est_ ? 'wah' : 'wa', 'nombre' => $d['nombre'], 'url' => '', 'modo' => $rc['modo'],
        'id' => 0, 'titulo' => (string) strtok($texto, "\n"), 'texto' => $texto, 'img' => $img)));
}, 3);
add_action('wp_ajax_uorep_resultado', function () {
    if (!current_user_can('manage_options') || !function_exists('uorep_est')) { return; }
    $er = uorep_est(); $r = isset($er['res']) ? $er['res'] : null;
    if (!$r || empty($r['camp'])) { return; }
    $in = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($in) || !wp_verify_nonce(isset($in['n']) ? $in['n'] : '', 'uorep') || (string) $r['job'] !== (string) (isset($in['job']) ? $in['job'] : '')) { return; }
    $id = (int) $r['camp']; $er['res'] = null;
    $estado = sanitize_key(isset($in['estado']) ? $in['estado'] : '');
    $det = substr(sanitize_text_field(isset($in['detalle']) ? (string) $in['detalle'] : ''), 0, 300);
    if (!empty($r['grupo'])) {
        $e = uocamp_est(); $k = 'g_' . $r['grupo']; $bien = $estado === 'publicado'; $n = (int) ($e[$id][$k]['n'] ?? 1); $esfb = strpos((string) $r['grupo'], 'fb') === 0;
        $e[$id][$k] = array($bien ? 'ok' : 'err' => ($bien ? '' : $estado . ' ') . $det, 'n' => $n); $er[$esfb ? 'ult_fb' : 'ult_wag'] = time();
        if ($estado === 'bloqueo') { $er['pausa'][$esfb ? 'fb' : 'wa'] = array('hasta' => time() + 48 * HOUR_IN_SECONDS, 'motivo' => $det); }
        uorep_anota($er, ($bien ? 'PUBLICADA · ' : 'ERROR · ') . $r['grupo'] . ' · campaña #' . $id . ' · ' . $det);
        update_option('uocamp_est', $e, false); uocamp_log('#' . $id . ' ' . $r['grupo'] . ': ' . ($bien ? 'publicado' : 'ERROR ' . $estado . ' ' . $det)); uorep_guarda($er); wp_send_json(array('ok' => true));
    }
    if (!empty($r['estado'])) {
        $e = uocamp_est(); $n = (int) ($e[$id]['wah']['n'] ?? 0) + 1; $bien = $estado === 'publicado';
        $e[$id]['wah'] = array($bien ? 'ok' : 'err' => ($bien ? '' : $estado . ' ') . $det, 'n' => $n);
        if ($estado === 'bloqueo') { $er['pausa']['wa'] = array('hasta' => time() + 48 * HOUR_IN_SECONDS, 'motivo' => $det); }
        uorep_anota($er, ($bien ? 'ESTADO DEL CANAL · video #' : 'ESTADO ERROR · video #') . $id . ' · ' . $det);
        update_option('uocamp_est', $e, false); uocamp_log('#' . $id . ' estado WhatsApp: ' . ($bien ? 'publicado' : 'ERROR ' . $estado . ' ' . $det));
        uorep_guarda($er); wp_send_json(array('ok' => true));
    }
    $e = uocamp_est(); $n = (int) (isset($e[$id]['wa']['n']) ? $e[$id]['wa']['n'] : 0) + 1;
    if ($estado === 'publicado') { $e[$id]['wa'] = array('ok' => 'canal WhatsApp ' . $det, 'n' => $n); uorep_anota($er, 'PUBLICADA · wa · campaña Mi Árbol #' . $id); }
    else {
        $e[$id]['wa'] = array('err' => $estado . ' ' . $det, 'n' => $n);
        uorep_anota($er, 'ERROR campaña · wa · #' . $id . ' · ' . $estado . ' ' . $det);
        if ($estado === 'bloqueo') { $er['pausa']['wa'] = array('hasta' => time() + 48 * HOUR_IN_SECONDS, 'motivo' => $det); }
        elseif ($estado === 'sin_sesion') { $er['pausa']['wa'] = array('hasta' => time() + 6 * HOUR_IN_SECONDS, 'motivo' => $det); }
    }
    update_option('uocamp_est', $e, false);
    uocamp_log('#' . $id . ' wa: ' . ($estado === 'publicado' ? 'publicado' : 'ERROR ' . $estado . ' ' . $det));
    if (function_exists('uorep_guarda')) { uorep_guarda($er); }
    wp_send_json(array('ok' => true));
}, 3);
