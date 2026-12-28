/* UO-MISLINKS · Mis Links de UltraOfertas (fase 1, 21 dic 2026, Claude)
   Sergio (voz, 21 dic): un sistema tipo Linktree/Beacons propio, enfocado en enlaces de referido, en subdominio
   independiente (mislinks.ultraofertas.mx). Cada usuario crea su página con su dirección; catálogo de programas de
   México; a quien no tiene cuenta en una app se le ofrece «Regístrate» con el enlace de referido de Sergio; gratis con
   ofertas de UltraOfertas y la marca abajo, plan Pro para quitarlas. Todo responsivo (celular primero).
   Fase 1: páginas de usuario, editor, catálogo, directorio por marca (páginas «código promocional <marca>»),
   clics y visitas. Después: tienda (storefront), media kit, respuestas automáticas, pagos del plan Pro.
   Mientras no exista el subdominio, todo vive en ultraofertas.mx/mislinks/.
   Escotilla: opción uoml_off = 1 (apaga las páginas; los datos quedan). */
if (!defined('ABSPATH')) { return; }
define('UOML_V', 3);
define('UOML_HOST', 'mislinks.ultraofertas.mx');

/* ---------- Base de datos ---------- */
function uoml_tablas() {
    global $wpdb; $p = $wpdb->prefix;
    return array('pag' => $p . 'uoml_pag', 'link' => $p . 'uoml_link', 'dia' => $p . 'uoml_dia');
}
add_action('init', function () {
    if ((int) get_option('uoml_db') >= UOML_V) { return; }
    global $wpdb; $t = uoml_tablas(); $c = $wpdb->get_charset_collate();
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta("CREATE TABLE {$t['pag']} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        usuario bigint(20) unsigned NOT NULL DEFAULT 0,
        slug varchar(40) NOT NULL DEFAULT '',
        nombre varchar(80) NOT NULL DEFAULT '',
        bio varchar(300) NOT NULL DEFAULT '',
        tema varchar(20) NOT NULL DEFAULT 'uva',
        redes text NULL,
        pro tinyint(1) NOT NULL DEFAULT 0,
        visitas bigint(20) unsigned NOT NULL DEFAULT 0,
        activo tinyint(1) NOT NULL DEFAULT 1,
        creado datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        PRIMARY KEY  (id),
        UNIQUE KEY slug (slug),
        KEY usuario (usuario)
    ) $c;");
    dbDelta("CREATE TABLE {$t['link']} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        pag bigint(20) unsigned NOT NULL DEFAULT 0,
        marca varchar(40) NOT NULL DEFAULT '',
        titulo varchar(80) NOT NULL DEFAULT '',
        url varchar(500) NOT NULL DEFAULT '',
        codigo varchar(60) NOT NULL DEFAULT '',
        orden int(11) NOT NULL DEFAULT 0,
        clics bigint(20) unsigned NOT NULL DEFAULT 0,
        activo tinyint(1) NOT NULL DEFAULT 1,
        reportes int(11) NOT NULL DEFAULT 0,
        creado datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        PRIMARY KEY  (id),
        KEY pag (pag),
        KEY marca (marca)
    ) $c;");
    dbDelta("CREATE TABLE {$t['dia']} (
        pag bigint(20) unsigned NOT NULL DEFAULT 0,
        link bigint(20) unsigned NOT NULL DEFAULT 0,
        dia date NOT NULL DEFAULT '0000-00-00',
        tipo varchar(8) NOT NULL DEFAULT '',
        n int(11) NOT NULL DEFAULT 0,
        PRIMARY KEY  (pag,link,dia,tipo)
    ) $c;");
    dbDelta("CREATE TABLE {$wpdb->prefix}uoml_rep (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        pag bigint(20) unsigned NOT NULL DEFAULT 0,
        link bigint(20) unsigned NOT NULL DEFAULT 0,
        quien varchar(64) NOT NULL DEFAULT '',
        motivo varchar(30) NOT NULL DEFAULT '',
        nota varchar(300) NOT NULL DEFAULT '',
        estado varchar(12) NOT NULL DEFAULT 'nuevo',
        creado datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
        PRIMARY KEY  (id),
        KEY pag (pag),
        KEY estado (estado)
    ) $c;");
    $col = $wpdb->get_var("SHOW COLUMNS FROM {$t['pag']} LIKE 'oculto'");
    if (!$col) { $wpdb->query("ALTER TABLE {$t['pag']} ADD oculto tinyint(1) NOT NULL DEFAULT 0, ADD bloqueo varchar(200) NOT NULL DEFAULT ''"); }
    update_option('uoml_db', UOML_V, false);
});
function uoml_cuenta($pag, $link, $tipo) {
    global $wpdb; $t = uoml_tablas();
    $wpdb->query($wpdb->prepare("INSERT INTO {$t['dia']} (pag,link,dia,tipo,n) VALUES (%d,%d,%s,%s,1) ON DUPLICATE KEY UPDATE n=n+1", $pag, $link, wp_date('Y-m-d'), $tipo));
}

/* ---------- Catálogo de programas (México) ----------
   tu = lo que gana quien comparte; amigo = lo que gana quien se registra. Montos genéricos: cambian seguido y
   cada tarjeta pide confirmarlos en la app. dom = dominios permitidos para el enlace (evita enlaces falsos).
   El enlace de Sergio para «Abre tu cuenta» sale de la opción uoml_sergio[marca] (él pega sus enlaces). */
function uoml_cats() {
    return array(
        'finanzas' => array('Finanzas y bancos', '🏦'),
        'cripto' => array('Cripto e inversión', '📈'),
        'transporte' => array('Transporte', '🚗'),
        'comida' => array('Comida y súper a domicilio', '🍔'),
        'internet' => array('Internet y telefonía', '📡'),
        'compras' => array('Compras y cashback', '🛍️'),
    );
}
function uoml_marcas() {
    $m = array(
        'mercado-pago' => array('Mercado Pago', 'finanzas', '#00A6E2', 'Dinero o beneficios por cada amigo que use tu invitación (varía por producto).', 'Beneficio de bienvenida al abrir su cuenta o usar el producto.', 'En la app de Mercado Pago: Inicio → «Invita y gana». Hay invitaciones para varios productos (cuenta, tarjeta, Point).', array('mercadopago.com.mx', 'mercadopago.com', 'mpago.la', 'mpago.li')),
        'openbank' => array('Openbank', 'finanzas', '#E2001A', 'Hasta $400 por amigo según el producto que contrate (promoción «Conecta y Gana»).', 'Hasta $400 al cumplir las condiciones de la promoción.', 'En la app de Openbank: «Conecta y Gana». Cada código es de un solo uso.', array('openbank.mx')),
        'stori' => array('Stori', 'finanzas', '#1A1F71', 'Bono por cada amigo que active su tarjeta.', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Stori, en la sección de invitar amigos.', array('storicard.com', 'stori.mx')),
        'klar' => array('Klar', 'finanzas', '#111111', 'Recompensa por amigos que abran su cuenta.', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Klar, en «Invita a tus amigos».', array('klar.mx')),
        'uala' => array('Ualá', 'finanzas', '#3564FD', 'Recompensa por cada amigo invitado.', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Ualá, en «Invitar amigos».', array('uala.mx')),
        'plata' => array('Plata', 'finanzas', '#6C2BD9', 'Recompensa por cada amigo invitado.', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Plata, en la sección para invitar.', array('plata.com.mx')),
        'hey-banco' => array('Hey Banco', 'finanzas', '#000000', 'Recompensa por cada amigo invitado (si hay promoción).', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Hey, en «Invita y gana» cuando esté disponible.', array('heybanco.com')),
        'bbva' => array('BBVA México', 'finanzas', '#072146', 'Recompensa por recomendar productos (si hay promoción).', 'Beneficio de bienvenida según la promoción vigente.', 'En la app BBVA México, busca «Recomienda y gana».', array('bbva.mx')),
        'nu' => array('Nu México', 'finanzas', '#820AD1', 'Recompensa por amigos invitados (si hay promoción).', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Nu, en «Invitar amigos».', array('nu.com.mx', 'nubank.com.br')),
        'revolut' => array('Revolut México', 'finanzas', '#191C1F', 'Recompensa por amigos que cumplan los requisitos.', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de Revolut, en «Invitar amigos».', array('revolut.com')),
        'didi-cuenta' => array('DiDi Cuenta', 'finanzas', '#FC4C02', 'Recompensa por amigos invitados (si hay promoción).', 'Beneficio de bienvenida según la promoción vigente.', 'En la app de DiDi, en la sección de la cuenta.', array('didiglobal.com', 'didi.com.mx', 'onelink.me')),
        'bitso' => array('Bitso', 'cripto', '#1B2D3E', 'Recompensa cuando tu amigo verifica su cuenta y opera.', 'Según la promoción vigente.', 'En la app de Bitso, en «Invita amigos».', array('bitso.com')),
        'binance' => array('Binance', 'cripto', '#F0B90B', 'Comisión o cupones por amigos referidos.', 'Cupones de bienvenida según la promoción vigente.', 'En la app de Binance, en «Referidos».', array('binance.com')),
        'hapi' => array('Hapi', 'cripto', '#4F46E5', 'Recompensa por amigos que depositen.', 'Recompensa al registrarse y depositar.', 'En la app de Hapi, en la sección de referidos.', array('hapi.trade', 'hapitrade.com')),
        'uber' => array('Uber', 'transporte', '#000000', 'Crédito o beneficio por amigos que hagan su primer viaje (según la ciudad).', 'Descuento en sus primeros viajes.', 'En la app de Uber: Cuenta → «Invita a tus amigos» / Promociones.', array('uber.com')),
        'didi' => array('DiDi', 'transporte', '#FC4C02', 'Cupones por cada amigo que viaje.', 'Descuento en sus primeros viajes.', 'En la app de DiDi, en «Invita amigos».', array('didiglobal.com', 'didi.com.mx', 'onelink.me')),
        'cabify' => array('Cabify', 'transporte', '#7145D6', 'Descuento por cada amigo que viaje.', 'Descuento en su primer viaje.', 'En la app de Cabify, en «Códigos descuento» / invitar.', array('cabify.com')),
        'indrive' => array('inDrive', 'transporte', '#C1F11D', 'Beneficio por invitar (si hay promoción).', 'Según la promoción vigente.', 'En la app de inDrive, en el menú de invitar.', array('indrive.com')),
        'uber-eats' => array('Uber Eats', 'comida', '#06C167', 'Crédito para tus pedidos por cada amigo que pida.', 'Descuento en su primer pedido.', 'En la app de Uber Eats: Cuenta → Promociones → «Invita a tus amigos».', array('ubereats.com', 'uber.com')),
        'rappi' => array('Rappi', 'comida', '#FF441F', 'Créditos de Rappi por cada amigo que haga su primer pedido.', 'Descuento o envíos gratis en su primer pedido.', 'En la app de Rappi: Perfil → «Invita a tus amigos».', array('rappi.com.mx', 'rappi.com', 'rappi.app.link')),
        'didi-food' => array('DiDi Food', 'comida', '#FC4C02', 'Cupones por cada amigo que pida.', 'Descuento en su primer pedido.', 'En la app de DiDi Food, en «Invita amigos».', array('didi-food.com', 'onelink.me', 'didiglobal.com')),
        'starlink' => array('Starlink', 'internet', '#111827', 'Crédito de servicio o dinero por cada amigo que contrate (según la promoción).', 'Beneficio al contratar con tu enlace (según la promoción).', 'En tu cuenta de Starlink, en «Referidos».', array('starlink.com')),
    );
    $extra = get_option('uoml_marcas_extra', array());
    if (is_array($extra)) { foreach ($extra as $k => $v) { if (is_array($v) && count($v) >= 7) { $m[sanitize_key($k)] = $v; } } }
    return $m;
}
function uoml_sergio($marca) { $s = get_option('uoml_sergio', array()); return is_array($s) && !empty($s[$marca]) ? (string) $s[$marca] : ''; }
function uoml_url_ok($url, $doms) {
    $h = strtolower((string) parse_url($url, PHP_URL_HOST));
    if ($h === '' || stripos($url, 'https://') !== 0) { return false; }
    foreach ((array) $doms as $d) { if ($h === $d || substr($h, -strlen('.' . $d)) === '.' . $d) { return true; } }
    return false;
}
/* Redes del perfil: solo estas (nada de enlaces libres en la fase 1, para que no se use para estafas). */
function uoml_redes() {
    return array('instagram' => array('Instagram', 'https://instagram.com/'), 'tiktok' => array('TikTok', 'https://tiktok.com/@'), 'facebook' => array('Facebook', 'https://facebook.com/'),
        'youtube' => array('YouTube', 'https://youtube.com/@'), 'x' => array('X', 'https://x.com/'), 'threads' => array('Threads', 'https://threads.net/@'), 'whatsapp' => array('WhatsApp', 'https://wa.me/'));
}
function uoml_temas() {
    return array('uva' => array('#5B21B6', '#DB2777', '#ffffff'), 'mar' => array('#0369A1', '#14B8A6', '#ffffff'), 'sol' => array('#EA580C', '#FACC15', '#1f1300'),
        'noche' => array('#0F172A', '#334155', '#ffffff'), 'menta' => array('#047857', '#84CC16', '#ffffff'), 'rosa' => array('#BE185D', '#FB7185', '#ffffff'));
}
/* Marcas conocidas: nadie las usa como dirección salvo la empresa verificada (Sergio, 21 dic). Coincidencia exacta,
   y para nombres de 5+ letras también si la dirección los contiene (facebookmx, telcel-oficial…). Ampliable con la opción uoml_marcas_bloq. */
function uoml_es_marca($slug) {
    $l = array('facebook','whatsapp','instagram','tiktok','youtube','google','gmail','apple','iphone','samsung','huawei','xiaomi','motorola','microsoft','windows','amazon','mercadolibre','mercado-libre','meli','mercadopago','mercado-pago','walmart','bodega-aurrera','aurrera','sams','sams-club','costco','liverpool','palacio','palacio-de-hierro','coppel','elektra','sears','sanborns','suburbia','soriana','chedraui','heb','oxxo','seven-eleven','7eleven','telcel','telmex','movistar','att','izzi','totalplay','megacable','bait','bbva','banamex','citibanamex','santander','banorte','hsbc','scotiabank','inbursa','azteca','banco-azteca','bancoppel','nu','nubank','revolut','stori','klar','uala','plata','hey','heybanco','openbank','spin','bitso','binance','paypal','visa','mastercard','amex','american-express','uber','ubereats','uber-eats','didi','didi-food','rappi','cabify','indrive','netflix','spotify','disney','hbo','max','primevideo','prime','claro','claro-video','starlink','tesla','nike','adidas','puma','shein','temu','aliexpress','alibaba','ebay','nintendo','playstation','sony','xbox','lg','hp','dell','lenovo','asus','pepsi','cocacola','coca-cola','bimbo','telcel-oficial','pemex','cfe','sat','imss','infonavit','gobierno','gob','presidencia','ultraofertas','mislinks','linktree','beacons','cinepolis','cinemex','aeromexico','volaris','vivaaerobus','viva-aerobus','ado','airbnb','booking','despegar','expedia','mcdonalds','burger-king','kfc','starbucks','dominos','little-caesars','oxxo-premia','mercado','telcelmx');
    $x = get_option('uoml_marcas_bloq', array()); if (is_array($x)) { $l = array_merge($l, $x); }
    $l = array_merge($l, array_keys(uoml_marcas()));
    $plano = str_replace('-', '', $slug);
    foreach ($l as $m) { $mp = str_replace('-', '', $m); if ($plano === $mp || (strlen($mp) >= 5 && strpos($plano, $mp) !== false)) { return true; } }
    return false;
}
/* Filtro de texto: usa el del árbol (groserías, sexual, odio en español de México) y suma lo de estafas. */
function uoml_texto_ok($s) {
    $s = (string) $s; if ($s === '') { return true; }
    if (function_exists('uoarbol_limpio') && !uoarbol_limpio(str_replace('-', ' ', $s), true)) { return false; }
    return !preg_match('~(gana\s*dinero\s*f[aá]cil|inversi[oó]n\s*segura|duplica\s*tu\s*dinero|cripto\s*garantizad|bit\.ly|tinyurl|wa\.me/|t\.me/|https?://|www\.)~iu', $s);
}
function uoml_reservados() { return array('editar', 'codigos', 'codigo', 'ir', 'api', 'admin', 'login', 'entrar', 'salir', 'pro', 'ayuda', 'terminos', 'privacidad', 'ultraofertas', 'sergio-admin', 'mislinks', 'www', 'soporte', 'precios', 'tienda', 'kit', 'blog'); }

/* ---------- Rutas ---------- */
function uoml_en_sub() { return strtolower((string) ($_SERVER['HTTP_HOST'] ?? '')) === UOML_HOST; }
function uoml_url($p = '') { $p = ltrim($p, '/'); if (strpos($p, 'editar') === 0) { return home_url('/mislinks/' . $p); } /* la sesión de WordPress vive en ultraofertas.mx */ return get_option('uoml_sub') ? 'https://' . UOML_HOST . '/' . $p : home_url('/mislinks/' . $p); }
add_action('template_redirect', function () {
    if (get_option('uoml_off')) { return; }
    $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    if (uoml_en_sub()) { $r = trim($path, '/'); }
    elseif (preg_match('~^/mislinks(?:/(.*))?$~', $path, $m)) { $r = trim((string) ($m[1] ?? ''), '/'); }
    else { return; }
    $seg = $r === '' ? array() : explode('/', $r);
    status_header(200); nocache_headers();
    if (!$seg) { uoml_inicio(); }
    if ($seg[0] === 'editar') { if (uoml_en_sub()) { wp_redirect(home_url('/mislinks/editar') . (isset($_GET['marca']) ? '?marca=' . sanitize_key($_GET['marca']) : ''), 302); exit; } uoml_editor(); }
    if (!uoml_en_sub() && get_option('uoml_sub') && $seg && $seg[0] !== 'editar') { wp_redirect('https://' . UOML_HOST . '/' . $r, 301); exit; } /* una sola dirección para Google */
    if ($seg[0] === 'codigos') { uoml_directorio(); }
    if ($seg[0] === 'codigo' && !empty($seg[1])) { uoml_marca_pagina(sanitize_key($seg[1])); }
    if ($seg[0] === 'ir' && !empty($seg[1])) { uoml_ir((int) $seg[1]); }
    uoml_publica(sanitize_title($seg[0]));
}, 1);

/* ---------- Plantilla ---------- */
function uoml_head($titulo, $desc = '', $canon = '', $tema = 'uva') {
    $t = uoml_temas(); $c = $t[$tema] ?? $t['uva'];
    $h = '<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">'
        . '<title>' . esc_html($titulo) . '</title>'
        . ($desc !== '' ? '<meta name="description" content="' . esc_attr($desc) . '"><meta property="og:description" content="' . esc_attr($desc) . '">' : '')
        . '<meta property="og:title" content="' . esc_attr($titulo) . '"><meta name="theme-color" content="' . esc_attr($c[0]) . '">'
        . ($canon !== '' ? '<link rel="canonical" href="' . esc_url($canon) . '">' : '')
        . uoml_fuentes()
        . '<style>' . uoml_css($c) . '</style></head><body>';
    return $h;
}
function uoml_css($c) {
    return ':root{--a:' . $c[0] . ';--b:' . $c[1] . ';--ink:' . $c[2] . ';--card:#fff;--tx:#1d1b2e;--mu:#6b6880;--r:20px}'
        . '*{box-sizing:border-box}html,body{margin:0}body{font:500 16px/1.5 "Figtree",system-ui,sans-serif;color:var(--tx);background:#f4f2fb;-webkit-font-smoothing:antialiased}'
        . 'a{color:inherit}img{max-width:100%}button,input,select,textarea{font:inherit}'
        . '.hero{background:linear-gradient(135deg,var(--a),var(--b));color:var(--ink);padding:28px 18px 70px;text-align:center;position:relative;overflow:hidden}'
        . '.hero:after{content:"";position:absolute;inset:auto -20% -60% -20%;height:120%;background:radial-gradient(closest-side,rgba(255,255,255,.18),transparent);pointer-events:none}'
        . '.w{width:100%;max-width:640px;margin:0 auto;padding:0 16px}.ww{max-width:1080px}'
        . '.top{display:flex;justify-content:space-between;align-items:center;gap:10px;max-width:1080px;margin:0 auto 18px;font-weight:800}'
        . '.top a{text-decoration:none}.chip{display:inline-block;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:6px 12px;font-size:14px;text-decoration:none}'
        . '.av{width:96px;height:96px;border-radius:50%;margin:0 auto 10px;display:grid;place-items:center;font:800 38px "Bricolage Grotesque";background:rgba(255,255,255,.22);border:3px solid rgba(255,255,255,.7)}'
        . 'h1{font-size:clamp(26px,5vw,40px);line-height:1.15;margin:4px 0 6px;font-weight:800}h2{font-size:20px;margin:26px 0 10px}.sub{opacity:.9;max-width:560px;margin:0 auto}'
        . '.redes{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:12px}'
        . '.main{margin-top:-46px;position:relative;z-index:2}'
        . '.card{background:var(--card);border-radius:var(--r);box-shadow:0 10px 30px rgba(40,20,90,.10);padding:16px;margin-bottom:14px}'
        . 'details.sec{background:var(--card);border-radius:var(--r);box-shadow:0 10px 30px rgba(40,20,90,.10);margin-bottom:12px;overflow:hidden}'
        . 'details.sec>summary{list-style:none;cursor:pointer;padding:16px 18px;font-weight:800;display:flex;align-items:center;gap:10px}details.sec>summary::-webkit-details-marker{display:none}'
        . 'details.sec>summary .n{margin-left:auto;font-size:13px;color:var(--mu);font-weight:700}details.sec>summary:after{content:"▾";transition:.2s}details.sec[open]>summary:after{transform:rotate(180deg)}'
        . '.ln{display:flex;align-items:center;gap:12px;padding:12px 16px;border-top:1px solid #eeebf7}'
        . '.logo{flex:0 0 44px;width:44px;height:44px;border-radius:12px;display:grid;place-items:center;color:#fff;font-weight:800;font-size:16px}'
        . '.mc .logo{align-self:flex-start}.hero .logo{margin:0 auto 8px;width:64px;height:64px;font-size:22px;border:3px solid rgba(255,255,255,.6)}.ln .tx{flex:1;min-width:0}.ln .tx b{display:block}.ln .tx small{color:var(--mu);display:block;line-height:1.3}'
        . '.bt{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:12px;padding:10px 14px;font-weight:800;cursor:pointer;text-decoration:none;background:linear-gradient(135deg,var(--a),var(--b));color:#fff;white-space:nowrap;min-height:44px}'
        . '.bt.o{background:#f1edff;color:var(--a)}.bt.full{width:100%}.acc{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}'
        . '.code{font:800 14px ui-monospace,Menlo,monospace;background:#f6f4ff;border:1px dashed #c9bff5;border-radius:10px;padding:8px 10px;word-break:break-all}'
        . '.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px}'
        . '.mc{background:#fff;border-radius:16px;padding:14px;text-decoration:none;box-shadow:0 6px 18px rgba(40,20,90,.08);display:flex;flex-direction:column;gap:8px;min-height:120px}.mc:hover{transform:translateY(-2px)}'
        . '.ofs{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}@media(min-width:560px){.ofs{grid-template-columns:repeat(4,1fr)}}'
        . '.of{background:#fff;border-radius:14px;overflow:hidden;text-decoration:none;font-size:13px;box-shadow:0 6px 16px rgba(40,20,90,.08)}.of img{aspect-ratio:1;object-fit:contain;width:100%;background:#fff}.of div{padding:8px}'
        . '.aviso{font-size:12.5px;color:var(--mu);text-align:center;margin:18px auto}.pie{text-align:center;padding:18px 16px 40px;font-size:13px;color:var(--mu)}.pie a{font-weight:800;color:var(--a)}'
        . 'label{display:block;font-weight:700;font-size:14px;margin:12px 0 4px}input[type=text],input[type=url],textarea,select{width:100%;border:1.5px solid #ddd6f3;border-radius:12px;padding:11px 12px;background:#fff;min-height:44px}textarea{min-height:80px}'
        . '.row{display:flex;gap:8px;align-items:center}.row>*{flex:1}.ok{color:#047857;font-weight:800}.err{color:#b91c1c;font-weight:800}'
        . '.toast{position:fixed;left:50%;bottom:22px;transform:translateX(-50%);background:#1d1b2e;color:#fff;padding:10px 16px;border-radius:999px;font-weight:700;opacity:0;transition:.3s;pointer-events:none;z-index:9}.toast.v{opacity:1}'
        . '.feat{display:grid;grid-template-columns:1fr;gap:12px}@media(min-width:720px){.feat{grid-template-columns:repeat(3,1fr)}}'
        . '@media(min-width:900px){.hero{padding:40px 24px 90px}}';
}
function uoml_pie($pro = false) {
    $h = '';
    if (!$pro) {
        $h .= '<h2 style="text-align:center">🔥 Ofertas de hoy en UltraOfertas</h2><div class="ofs">' . uoml_ofertas() . '</div>';
        $h .= '<div class="pie">Hecho con <a href="' . esc_url(uoml_url()) . '">Mis Links</a> de <a href="https://ultraofertas.mx/">UltraOfertas.mx</a> · Crea tu página gratis</div>';
    }
    return $h . '<div class="toast" id="toast"></div><script>function uomlCopia(t){(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).catch(function(){var a=document.createElement("textarea");a.value=t;document.body.appendChild(a);a.select();document.execCommand("copy");a.remove();});var o=document.getElementById("toast");o.textContent="Código copiado: "+t;o.classList.add("v");setTimeout(function(){o.classList.remove("v")},1800);}function uomlReporta(p,l){var m=l?"no_funciona":prompt("¿Qué tiene de malo? Escribe: estafa, adultos, insultos, falso u otro");if(!m)return false;var f=new FormData();f.append("action","uoml_rep");f.append("pag",p);f.append("link",l);f.append("motivo",m);fetch(' . wp_json_encode(admin_url('admin-ajax.php')) . ',{method:"POST",body:f,mode:"no-cors"}).then(function(){var o=document.getElementById("toast");o.textContent="Gracias, lo vamos a revisar.";o.classList.add("v");setTimeout(function(){o.classList.remove("v")},2200)});return false;}</script></body></html>';
}
function uoml_ofertas() {
    $ids = get_transient('uoml_ofertas');
    if (!is_array($ids)) {
        $q = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 12, 'no_found_rows' => true, 'fields' => 'ids', 'meta_query' => array(array('key' => '_thumbnail_id', 'compare' => 'EXISTS'))));
        $ids = $q->posts; set_transient('uoml_ofertas', $ids, 20 * MINUTE_IN_SECONDS);
    }
    shuffle($ids); $h = '';
    foreach (array_slice($ids, 0, 4) as $id) {
        $pr = get_post_meta($id, 'rehub_offer_product_price', true);
        $h .= '<a class="of" href="' . esc_url(add_query_arg('utm_source', 'mislinks', get_permalink($id))) . '"><img loading="lazy" src="' . esc_url((string) get_the_post_thumbnail_url($id, 'medium')) . '" alt=""><div><b>' . esc_html(wp_trim_words(get_the_title($id), 8)) . '</b>' . ($pr !== '' ? '<br>' . esc_html((string) $pr) : '') . '</div></a>';
    }
    return $h;
}
function uoml_logo($nombre, $color) { $ini = mb_strtoupper(mb_substr(preg_replace('~[^\p{L}\p{N}]~u', '', $nombre), 0, 2)); return '<span class="logo" style="background:' . esc_attr($color) . '">' . esc_html($ini) . '</span>'; }

/* ---------- Página pública de un usuario ---------- */
function uoml_pag_por_slug($slug) { global $wpdb; $t = uoml_tablas(); return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$t['pag']} WHERE slug=%s AND activo=1 AND oculto=0 AND bloqueo=''", $slug), ARRAY_A); }
/* Bitácora de seguridad (filtros, reportes, acciones del panel): opción uoml_seg, últimas 300. */
function uoml_marca_evento($tipo, $quien, $det) { $l = get_option('uoml_seg', array()); if (!is_array($l)) { $l = array(); } $l[] = array('t' => time(), 'tipo' => $tipo, 'u' => (int) $quien, 'd' => mb_substr((string) $det, 0, 200)); update_option('uoml_seg', array_slice($l, -300), false); }
function uoml_links($pag) { global $wpdb; $t = uoml_tablas(); return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$t['link']} WHERE pag=%d AND activo=1 ORDER BY orden, id", $pag), ARRAY_A); }
function uoml_publica($slug) {
    $p = $slug !== '' ? uoml_pag_por_slug($slug) : null;
    if (!$p) { status_header(404); echo uoml_head('Página no encontrada · Mis Links') . '<div class="mk">' . uoml_barra() . '<main class="wrap"><div class="vacio" style="margin-top:30px"><h1 style="margin:0 0 6px">Esta página no existe</h1><p>Revisa el enlace o crea la tuya en un minuto.</p><p><a class="cta-b" href="' . esc_url(uoml_url('editar')) . '">Crear mi página gratis</a></p></div></main>' . uoml_pie2() . '</div>' . uoml_pie(true); exit; }
    global $wpdb; $t = uoml_tablas();
    if (!preg_match('~bot|crawl|spider|preview|facebookexternalhit|whatsapp~i', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''))) { $wpdb->query($wpdb->prepare("UPDATE {$t['pag']} SET visitas=visitas+1 WHERE id=%d", $p['id'])); uoml_cuenta((int) $p['id'], 0, 'vista'); }
    $M = uoml_marcas(); $C = uoml_cats(); $grupos = array(); $total = 0;
    foreach (uoml_links((int) $p['id']) as $l) { $cat = isset($M[$l['marca']]) ? $M[$l['marca']][1] : 'otros'; $grupos[$cat][] = $l; $total++; }
    $h = uoml_head($p['nombre'] . ' · Mis Links', $p['bio'] !== '' ? $p['bio'] : 'Códigos y enlaces de invitación de ' . $p['nombre'] . ': úsalos y gana beneficios al registrarte.', uoml_url($p['slug']), $p['tema']);
    $h .= '<div class="mk perf"><div class="portada" aria-hidden="true"><svg viewBox="0 0 400 120" preserveAspectRatio="none"><circle cx="40" cy="20" r="60" fill="#fff" opacity=".08"/><circle cx="360" cy="100" r="80" fill="#fff" opacity=".08"/><circle cx="300" cy="10" r="20" fill="#fff" opacity=".12"/><path d="M0 120 Q200 70 400 120Z" fill="#fff" opacity=".06"/></svg></div>';
    $h .= '<main class="wrap" style="max-width:720px"><section class="ficha"><div class="av2">' . esc_html(mb_strtoupper(mb_substr($p['nombre'], 0, 1))) . '</div><h1>' . esc_html($p['nombre']) . '</h1>';
    if ($p['bio'] !== '') { $h .= '<p class="bio">' . esc_html($p['bio']) . '</p>'; }
    $R = uoml_redes(); $rd = json_decode((string) $p['redes'], true); $rs = '';
    foreach ((array) $rd as $k => $v) { if (isset($R[$k]) && $v !== '') { $rs .= '<a rel="nofollow noopener" target="_blank" href="' . esc_url($R[$k][1] . rawurlencode(ltrim($v, '@'))) . '">' . esc_html($R[$k][0]) . '</a>'; } }
    if ($rs !== '') { $h .= '<nav class="redes2" aria-label="Redes">' . $rs . '</nav>'; }
    $h .= '<p class="cuenta">' . $total . ' ' . ($total === 1 ? 'código' : 'códigos') . ' para que ganes al registrarte</p></section>';
    if (!$grupos) { $h .= '<div class="vacio">Todavía no hay códigos aquí.</div>'; }
    else {
        if (count($grupos) > 1) {
            $h .= '<div class="filtros" role="tablist" aria-label="Filtrar por categoría"><button class="on" data-f="">Todos</button>';
            foreach (array_merge(array_keys($C), array('otros')) as $cat) { if (!empty($grupos[$cat])) { $h .= '<button data-f="' . esc_attr($cat) . '">' . esc_html(isset($C[$cat]) ? $C[$cat][1] . ' ' . $C[$cat][0] : '✨ Más') . '</button>'; } }
            $h .= '</div>';
        }
        $h .= '<div class="lista2">';
        foreach (array_merge(array_keys($C), array('otros')) as $cat) { if (empty($grupos[$cat])) { continue; } foreach ($grupos[$cat] as $l) { $h .= uoml_fila($l, $M, $cat); } }
        $h .= '</div>';
    }
    $h .= '<p class="aviso">Son enlaces y códigos de invitación: si te registras con ellos, ' . esc_html($p['nombre']) . ' puede recibir un beneficio y tú también. Revisa las condiciones de cada app. · <a href="#" onclick="return uomlReporta(' . (int) $p['id'] . ',0)">Reportar esta página</a></p>';
    if (!$p['pro']) { $h .= '<section class="franja"><div><h2>¿Tú también tienes códigos?</h2><p>Crea gratis tu página como esta y compártela en tu bio.</p></div><a href="' . esc_url(uoml_url('editar')) . '">Crear mi página</a></section><div class="tit"><h2>Ofertas de hoy en UltraOfertas</h2><a href="https://ultraofertas.mx/">Ver más</a></div><div class="ofs">' . uoml_ofertas() . '</div>'; }
    $h .= '</main>' . (!$p['pro'] ? uoml_pie2() : '') . '</div>';
    $h .= '<script>(function(){var b=document.querySelectorAll(".filtros button"),c=document.querySelectorAll(".lista2 .cod");b.forEach(function(x){x.onclick=function(){b.forEach(function(y){y.classList.toggle("on",y===x)});var f=x.getAttribute("data-f");c.forEach(function(k){k.hidden=!!f&&k.getAttribute("data-c")!==f})}})})();</script>';
    echo $h . uoml_pie(true); exit;
}
function uoml_fila($l, $M, $cat = '') {
    $m = $M[$l['marca']] ?? null; $nom = $m ? $m[0] : $l['titulo']; $col = $m ? $m[2] : '#7c3aed';
    $h = '<article class="cod" data-c="' . esc_attr($cat) . '"><div class="cab">' . uoml_logo2($nom, $col) . '<div><b>' . esc_html($l['titulo'] !== '' ? $l['titulo'] : $nom) . '</b>' . ($m ? '<small>Tú recibes: ' . esc_html($m[4]) . '</small>' : '') . '</div></div><div class="acc2">';
    if ($l['codigo'] !== '') { $h .= '<div class="codigo"><div>' . esc_html($l['codigo']) . '</div><button onclick="uomlCopia(' . esc_attr(wp_json_encode($l['codigo'])) . ')">Copiar</button></div>'; }
    if ($l['url'] !== '') { $h .= '<a class="bt2" rel="nofollow sponsored noopener" target="_blank" href="' . esc_url(uoml_url('ir/' . $l['id'])) . '">Abrir ' . esc_html($nom) . ' con invitación</a>'; }
    return $h . '</div></article>';
}
function uoml_ir($id) {
    global $wpdb; $t = uoml_tablas(); $M = uoml_marcas();
    $l = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$t['link']} WHERE id=%d AND activo=1", $id), ARRAY_A);
    if (!$l || $l['url'] === '' || !isset($M[$l['marca']]) || !uoml_url_ok($l['url'], $M[$l['marca']][6])) { wp_safe_redirect(uoml_url(), 302); exit; }
    $wpdb->query($wpdb->prepare("UPDATE {$t['link']} SET clics=clics+1 WHERE id=%d", $id)); uoml_cuenta((int) $l['pag'], (int) $id, 'clic');
    header('Location: ' . $l['url'], true, 302); exit; // el dominio ya se validó contra la lista de la marca
}

/* ---------- Directorio y páginas por marca (las que traen tráfico de Google) ---------- */
function uoml_turno($marca) {
    global $wpdb; $t = uoml_tablas();
    $rows = $wpdb->get_results($wpdb->prepare("SELECT l.*, p.slug, p.nombre, p.pro FROM {$t['link']} l JOIN {$t['pag']} p ON p.id=l.pag WHERE l.marca=%s AND l.activo=1 AND p.activo=1 AND p.oculto=0 AND p.bloqueo='' AND l.reportes<3", $marca), ARRAY_A);
    if (!$rows) { return null; }
    $bolsa = array(); foreach ($rows as $r) { $bolsa[] = $r; if ($r['pro']) { $bolsa[] = $r; } }
    return $bolsa[wp_rand(0, count($bolsa) - 1)];
}
/* ---------- Inicio ---------- */
/* ---------- Diseño v2 (22 dic): estilo marketplace, cupones, banners ilustrados propios ---------- */
function uoml_css2() {
    return '.mk{--uva:#4C1D95;--mag:#E11D74;--sol:#FFC531;--menta:#0E9F6E;--tx:#1A1530;--mu:#5E5873;--papel:#F6F4FB;font-family:"Figtree",system-ui,sans-serif;background:var(--papel);color:var(--tx)}'
        . '.mk h1,.mk h2,.mk h3,.mk .disp{font-family:"Bricolage Grotesque","Figtree",sans-serif;letter-spacing:-.01em}'
        . '.mk a:focus-visible,.mk button:focus-visible,.mk input:focus-visible{outline:3px solid var(--sol);outline-offset:2px}'
        . '.barra{background:var(--uva);color:#fff;position:sticky;top:0;z-index:20}.barra .in{max-width:1180px;margin:0 auto;padding:10px 16px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}'
        . '.marca{display:flex;align-items:center;gap:8px;color:#fff;text-decoration:none;font:800 20px "Bricolage Grotesque",sans-serif;white-space:nowrap}.marca i{width:32px;height:32px;border-radius:9px;background:var(--sol);display:grid;place-items:center;font-style:normal;color:var(--uva);font-size:17px}'
        . '.busca{flex:1 1 280px;display:flex;background:#fff;border-radius:12px;overflow:hidden;min-width:0}.busca input{flex:1;border:0;padding:11px 14px;font:500 15px "Figtree",sans-serif;color:var(--tx);min-width:0;min-height:44px}.busca button{border:0;background:var(--sol);color:var(--uva);font-weight:800;padding:0 16px;cursor:pointer}'
        . '.cta-b{background:var(--mag);color:#fff;text-decoration:none;font-weight:800;border-radius:12px;padding:11px 14px;white-space:nowrap}'
        . '.cats{background:#3B1578}.cats .in{max-width:1180px;margin:0 auto;padding:6px 16px;display:flex;gap:6px;overflow-x:auto;scrollbar-width:none}.cats a{color:#E9E2FF;text-decoration:none;font-size:14px;padding:6px 10px;border-radius:999px;white-space:nowrap}.cats a:hover,.cats a.on{background:rgba(255,255,255,.14);color:#fff}'
        . '.wrap{max-width:1180px;margin:0 auto;padding:16px}'
        . '.carrusel{position:relative;border-radius:22px;overflow:hidden;margin-top:6px}.pistas{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none}.pistas::-webkit-scrollbar{display:none}'
        . '.slide{flex:0 0 100%;scroll-snap-align:start;display:grid;grid-template-columns:1.1fr .9fr;align-items:center;min-height:260px;padding:28px 34px;color:#fff;gap:10px}.slide h1,.slide h2{font-size:clamp(26px,4.2vw,46px);line-height:1.02;margin:0 0 10px;max-width:14ch}.slide p{margin:0 0 16px;max-width:38ch;opacity:.92}.slide svg{width:100%;max-height:230px}'
        . '.slide .bt-s{display:inline-block;background:#fff;color:var(--uva);font-weight:800;text-decoration:none;border-radius:12px;padding:11px 16px}'
        . '.puntos{position:absolute;left:34px;bottom:14px;display:flex;gap:6px}.puntos button{width:9px;height:9px;border-radius:9px;border:0;background:rgba(255,255,255,.45);padding:0;cursor:pointer}.puntos button.on{width:24px;background:#fff}'
        . '@media(max-width:700px){.slide{grid-template-columns:1fr;padding:22px 20px 40px;min-height:0}.slide svg{max-height:150px;order:-1}.puntos{left:20px}}'
        . '.tit{display:flex;justify-content:space-between;align-items:baseline;margin:26px 0 12px;gap:10px}.tit h2{font-size:24px;margin:0}.tit a{color:var(--uva);font-weight:700;text-decoration:none;white-space:nowrap}'
        . '.catg{display:grid;grid-template-columns:repeat(6,1fr);gap:10px}@media(max-width:800px){.catg{grid-template-columns:repeat(3,1fr)}}'
        . '.catg a{background:#fff;border-radius:16px;padding:14px 8px;text-align:center;text-decoration:none;color:var(--tx);font-weight:700;font-size:14px;box-shadow:0 1px 0 #e7e2f3}.catg a span{display:grid;place-items:center;width:52px;height:52px;margin:0 auto 8px;border-radius:50%;background:#EFE9FF;font-size:24px}'
        . '.riel{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(230px,1fr);gap:14px;overflow-x:auto;padding-bottom:6px;scroll-snap-type:x mandatory}.riel>*{scroll-snap-align:start}'
        . '.grid2{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:14px}'
        /* El cupón: la pieza memorable */
        . '.cupon{position:relative;background:#fff;border-radius:16px;text-decoration:none;color:var(--tx);display:flex;flex-direction:column;overflow:hidden;box-shadow:0 1px 0 #e7e2f3}'
        . '.cupon .cab{display:flex;align-items:center;gap:10px;padding:14px 14px 12px}.cupon .cab b{font-size:16px}.cupon .cab small{display:block;color:var(--mu);font-size:12.5px}'
        . '.cupon .corte{position:relative;border-top:2px dashed #E4DDF3;margin:0 14px}.cupon .corte:before,.cupon .corte:after{content:"";position:absolute;top:-11px;width:20px;height:20px;border-radius:50%;background:var(--papel)}.cupon .corte:before{left:-25px}.cupon .corte:after{right:-25px}'
        . '.cupon .gana{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:12px 14px 14px;font-size:13px;line-height:1.3}.cupon .gana div{background:#F7F4FF;border-radius:10px;padding:8px}.cupon .gana em{display:block;font-style:normal;font-weight:800;color:var(--uva);font-size:12px;margin-bottom:2px}.cupon .gana div+div em{color:var(--menta)}'
        . '.cupon .ver{margin-top:auto;background:var(--uva);color:#fff;text-align:center;font-weight:800;padding:10px}.cupon:hover .ver{background:var(--mag)}'
        . '.logo2{flex:0 0 46px;width:46px;height:46px;border-radius:12px;display:grid;place-items:center;color:#fff;font:800 16px "Bricolage Grotesque",sans-serif}'
        . '.pasos{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}@media(max-width:760px){.pasos{grid-template-columns:1fr}}.pasos div{background:#fff;border-radius:16px;padding:18px}.pasos b{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:var(--sol);color:var(--uva);font-weight:800;margin-bottom:8px}.pasos h3{margin:0 0 6px;font-size:18px}.pasos p{margin:0;color:var(--mu)}'
        . '.franja{margin:26px 0;border-radius:22px;background:var(--mag);color:#fff;display:grid;grid-template-columns:1fr auto;gap:16px;align-items:center;padding:22px 26px}.franja h2{margin:0 0 4px;font-size:26px}.franja p{margin:0;opacity:.92}.franja a{background:#fff;color:var(--mag);font-weight:800;text-decoration:none;border-radius:12px;padding:12px 16px;white-space:nowrap}@media(max-width:640px){.franja{grid-template-columns:1fr}}'
        . '.filtros{display:flex;gap:8px;overflow-x:auto;padding:4px 0 10px;scrollbar-width:none}.filtros button{border:1.5px solid #DCD3F1;background:#fff;color:var(--tx);border-radius:999px;padding:8px 14px;font-weight:700;cursor:pointer;white-space:nowrap;min-height:40px}.filtros button.on{background:var(--uva);border-color:var(--uva);color:#fff}'
        . '.vacio{background:#fff;border-radius:16px;padding:24px;text-align:center;color:var(--mu)}'
        . '.ticket{display:grid;grid-template-columns:auto 1fr;gap:18px;align-items:center;background:#fff;border-radius:22px;padding:22px;margin-top:-56px;position:relative;z-index:2;box-shadow:0 10px 30px rgba(60,20,120,.12)}.ticket .logo2{width:72px;height:72px;flex-basis:72px;font-size:24px;border-radius:18px}.ticket h1{margin:0;font-size:clamp(24px,3.6vw,36px);line-height:1.1}.ticket p{margin:4px 0 0;color:var(--mu)}'
        . '.cabm{background:var(--uva);color:#fff;padding:26px 16px 80px}.cabm .in{max-width:900px;margin:0 auto}.cabm a{color:#E9E2FF}'
        . '.col2{display:grid;grid-template-columns:1.2fr .8fr;gap:16px;margin-top:16px}@media(max-width:820px){.col2{grid-template-columns:1fr}}.caja{background:#fff;border-radius:18px;padding:18px}.caja h2{margin:0 0 10px;font-size:21px}'
        . '.codigo{display:flex;gap:8px;align-items:stretch}.codigo div{flex:1;border:2px dashed var(--uva);border-radius:12px;padding:12px;font:800 20px ui-monospace,Menlo,monospace;color:var(--uva);text-align:center;word-break:break-all}.codigo button{border:0;background:var(--uva);color:#fff;font-weight:800;border-radius:12px;padding:0 16px;cursor:pointer}'
        . '.bt2{display:block;text-align:center;background:var(--mag);color:#fff;font-weight:800;text-decoration:none;border-radius:12px;padding:13px;margin-top:10px}.bt2.o{background:#F1EBFF;color:var(--uva)}'
        . '.gana2{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:12px 0}.gana2 div{border-radius:14px;padding:12px;background:#F7F4FF}.gana2 div+div{background:#E8FBF3}.gana2 em{display:block;font-style:normal;font-weight:800;font-size:13px;color:var(--uva)}.gana2 div+div em{color:var(--menta)}'
        . 'details.faq{border-top:1px solid #EEE8F8;padding:10px 0}details.faq summary{font-weight:700;cursor:pointer}details.faq p{margin:6px 0 0;color:var(--mu)}'
        . '.pie2{background:#1F1540;color:#CFC7EA;margin-top:30px}.pie2 .in{max-width:1180px;margin:0 auto;padding:26px 16px;display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;font-size:14px}.pie2 b{color:#fff;display:block;margin-bottom:6px}.pie2 a{color:#CFC7EA;text-decoration:none;display:block;padding:3px 0}'
        . '.perf .portada{height:150px;background:linear-gradient(120deg,var(--a),var(--b))}.perf .portada svg{width:100%;height:100%}'
        . '.ficha{background:#fff;border-radius:22px;margin-top:-80px;position:relative;padding:58px 20px 20px;text-align:center;box-shadow:0 10px 30px rgba(40,20,90,.12)}.av2{position:absolute;left:50%;top:-46px;transform:translateX(-50%);width:92px;height:92px;border-radius:50%;background:linear-gradient(135deg,var(--a),var(--b));color:#fff;display:grid;place-items:center;font:800 40px "Bricolage Grotesque",sans-serif;border:5px solid #fff}'
        . '.ficha h1{margin:0;font-size:clamp(24px,5vw,32px)}.ficha .bio{margin:6px auto 0;color:var(--mu);max-width:46ch}.ficha .cuenta{margin:12px 0 0;font-weight:700;color:var(--a)}'
        . '.redes2{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:12px}.redes2 a{border:1.5px solid #E4DDF3;border-radius:999px;padding:6px 12px;text-decoration:none;color:var(--tx);font-weight:700;font-size:14px}'
        . '.perf .filtros{margin-top:16px}.perf .filtros button.on{background:var(--a);border-color:var(--a)}'
        . '.lista2{display:grid;gap:12px;margin-top:8px}.cod{background:#fff;border-radius:18px;padding:14px;box-shadow:0 1px 0 #e7e2f3}.cod .cab{display:flex;gap:12px;align-items:center}.cod .cab b{font-size:17px}.cod .cab small{display:block;color:var(--mu);font-size:13.5px;margin-top:2px}'
        . '.acc2{margin-top:12px;border-top:2px dashed #EEE8F8;padding-top:12px}.acc2 .codigo div{font-size:17px;padding:10px}.acc2 .bt2{margin-top:8px;background:var(--a)}'
        . '.perf .franja{background:linear-gradient(120deg,var(--a),var(--b))}'
        . '.edcab{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;background:var(--uva);color:#fff;border-radius:22px;padding:22px 24px;margin:6px 0 16px}.edcab h1{margin:0;font-size:clamp(24px,4vw,32px)}.edcab p{margin:4px 0 0;opacity:.9}.edcab .cta-b{background:var(--sol);color:var(--uva)}'
        . '.ed .card{background:#fff;border-radius:18px;padding:18px;margin-bottom:14px;box-shadow:0 1px 0 #e7e2f3}.ed .card h2{font-size:21px}.ed input,.ed select,.ed textarea{width:100%;box-sizing:border-box;border:1.5px solid #DCD3F1;border-radius:12px;padding:11px 12px;font:500 15px Figtree,sans-serif;min-height:44px;margin:4px 0 8px}.ed input:focus,.ed select:focus,.ed textarea:focus{border-color:var(--uva);outline:3px solid #E9E2FF}.ed label{font-weight:700;font-size:14px;display:block;margin-top:6px}'
        . '.ed .bt{background:var(--uva);color:#fff;border:0;border-radius:12px;padding:12px 16px;font-weight:800;cursor:pointer;text-decoration:none;display:inline-block;text-align:center}.ed .bt.o{background:#F1EBFF;color:var(--uva)}.ed .bt.full{display:block;width:100%}'
        . '@media (prefers-reduced-motion:reduce){.pistas{scroll-behavior:auto}}';
}
function uoml_fuentes() { return '<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Figtree:wght@500;600;700;800&display=swap" rel="stylesheet"><style>' . uoml_css2() . '</style>'; }
function uoml_logo2($nombre, $color) { $ini = mb_strtoupper(mb_substr(preg_replace('~[^\p{L}\p{N}]~u', '', $nombre), 0, 2)); return '<span class="logo2" style="background:' . esc_attr($color) . '" aria-hidden="true">' . esc_html($ini) . '</span>'; }
function uoml_barra($q = '', $cat = '') {
    $h = '<header class="barra"><div class="in"><a class="marca" href="' . esc_url(uoml_url()) . '"><i>%</i>Mis Links</a><form class="busca" role="search" action="' . esc_url(uoml_url('codigos')) . '"><input name="q" value="' . esc_attr($q) . '" placeholder="Busca una app: Rappi, Mercado Pago, Uber…" aria-label="Buscar app"><button aria-label="Buscar">Buscar</button></form><a class="cta-b" href="' . esc_url(uoml_url('editar')) . '">Crear mi página</a></div></header>';
    $h .= '<nav class="cats" aria-label="Categorías"><div class="in"><a href="' . esc_url(uoml_url('codigos')) . '"' . ($cat === '' && $q === '' ? ' class="on"' : '') . '>Todas</a>';
    foreach (uoml_cats() as $k => $c) { $h .= '<a href="' . esc_url(uoml_url('codigos') . '?cat=' . $k) . '"' . ($cat === $k ? ' class="on"' : '') . '>' . esc_html($c[1] . ' ' . $c[0]) . '</a>'; }
    return $h . '</div></nav>';
}
/* Ilustraciones propias (SVG), sin marcas de terceros. */
function uoml_ilus($k) {
    if ($k === 'monedas') { return '<svg viewBox="0 0 320 230" aria-hidden="true"><rect x="96" y="18" width="128" height="200" rx="22" fill="#fff"/><rect x="108" y="40" width="104" height="150" rx="10" fill="#EFE9FF"/><rect x="120" y="58" width="80" height="26" rx="8" fill="#4C1D95"/><text x="160" y="76" text-anchor="middle" font-family="monospace" font-weight="800" font-size="13" fill="#FFC531">TU-COD</text><rect x="120" y="94" width="80" height="12" rx="6" fill="#D9CEF5"/><rect x="120" y="112" width="56" height="12" rx="6" fill="#D9CEF5"/><rect x="120" y="140" width="80" height="30" rx="10" fill="#E11D74"/><circle cx="62" cy="150" r="34" fill="#FFC531"/><circle cx="62" cy="150" r="24" fill="#F5A90A"/><text x="62" y="159" text-anchor="middle" font-weight="800" font-size="26" fill="#fff">$</text><circle cx="262" cy="96" r="26" fill="#FFC531"/><circle cx="262" cy="96" r="18" fill="#F5A90A"/><text x="262" y="104" text-anchor="middle" font-weight="800" font-size="20" fill="#fff">$</text><circle cx="276" cy="168" r="16" fill="#FFC531"/><path d="M40 60l8-14 8 14-14-8 14 0z" fill="#FFC531" opacity=".8"/><circle cx="292" cy="40" r="5" fill="#fff" opacity=".7"/></svg>'; }
    if ($k === 'busca') { return '<svg viewBox="0 0 320 230" aria-hidden="true"><g transform="rotate(-8 160 115)"><rect x="40" y="70" width="150" height="70" rx="12" fill="#fff"/><path d="M118 70v70" stroke="#D9CEF5" stroke-width="3" stroke-dasharray="6 6"/><rect x="54" y="86" width="50" height="38" rx="8" fill="#0E9F6E"/><rect x="130" y="88" width="46" height="10" rx="5" fill="#D9CEF5"/><rect x="130" y="106" width="32" height="10" rx="5" fill="#D9CEF5"/></g><g transform="rotate(7 200 130)"><rect x="120" y="120" width="150" height="70" rx="12" fill="#FFF4D6"/><path d="M198 120v70" stroke="#F5C97A" stroke-width="3" stroke-dasharray="6 6"/><rect x="134" y="136" width="50" height="38" rx="8" fill="#E11D74"/><rect x="210" y="138" width="46" height="10" rx="5" fill="#F5C97A"/></g><circle cx="230" cy="70" r="38" fill="none" stroke="#FFC531" stroke-width="12"/><path d="M256 98l30 30" stroke="#FFC531" stroke-width="14" stroke-linecap="round"/></svg>'; }
    return '<svg viewBox="0 0 320 230" aria-hidden="true"><rect x="100" y="10" width="120" height="210" rx="22" fill="#fff"/><circle cx="160" cy="52" r="20" fill="#FFC531"/><rect x="118" y="84" width="84" height="22" rx="11" fill="#4C1D95"/><rect x="118" y="114" width="84" height="22" rx="11" fill="#E11D74"/><rect x="118" y="144" width="84" height="22" rx="11" fill="#0E9F6E"/><rect x="118" y="174" width="84" height="22" rx="11" fill="#D9CEF5"/><path d="M236 70c22 0 34 12 34 30" stroke="#fff" stroke-width="6" fill="none" stroke-linecap="round" opacity=".7"/><path d="M54 150c-16-6-24-20-20-36" stroke="#fff" stroke-width="6" fill="none" stroke-linecap="round" opacity=".7"/><circle cx="274" cy="118" r="8" fill="#FFC531"/><circle cx="40" cy="98" r="6" fill="#FFC531"/></svg>';
}
function uoml_cupon($s, $m) {
    return '<a class="cupon" href="' . esc_url(uoml_url('codigo/' . $s)) . '"><div class="cab">' . uoml_logo2($m[0], $m[2]) . '<div><b>' . esc_html($m[0]) . '</b><small>' . esc_html(uoml_cats()[$m[1]][0] ?? '') . '</small></div></div><div class="corte"></div><div class="gana"><div><em>Tú recibes</em>' . esc_html(wp_trim_words($m[4], 9)) . '</div><div><em>Quien invita</em>' . esc_html(wp_trim_words($m[3], 9)) . '</div></div><span class="ver">Ver código</span></a>';
}
function uoml_pie2() {
    $h = '<footer class="pie2"><div class="in"><div><b>Mis Links</b>Tu página de códigos de invitación. Parte de UltraOfertas.mx.</div><div><b>Explora</b><a href="' . esc_url(uoml_url('codigos')) . '">Todos los códigos</a>';
    foreach (array_slice(uoml_cats(), 0, 4, true) as $k => $c) { $h .= '<a href="' . esc_url(uoml_url('codigos') . '?cat=' . $k) . '">' . esc_html($c[0]) . '</a>'; }
    return $h . '</div><div><b>Tu página</b><a href="' . esc_url(uoml_url('editar')) . '">Crear mi página gratis</a><a href="https://ultraofertas.mx/">Ofertas de hoy</a></div><div><b>Aviso</b>Los beneficios los dan las apps y pueden cambiar. Revisa sus condiciones antes de registrarte.</div></div></footer>';
}
function uoml_carrusel() {
    $s = array(
        array('#4C1D95', 'Gana con cada amigo que invitas', 'Junta tus códigos de Mercado Pago, Rappi, Uber y más en un solo enlace para tu bio.', 'Crear mi página gratis', uoml_url('editar'), 'pagina'),
        array('#0E7C5A', '¿Te vas a registrar? Usa un código', 'Muchas apps te dan crédito o dinero si entras con una invitación. Aquí están las de México.', 'Ver códigos', uoml_url('codigos'), 'busca'),
        array('#B3125C', 'Tus códigos, trabajando por ti', 'Cuando alguien busca una app, el directorio le muestra códigos de la comunidad por turnos.', 'Agregar mis códigos', uoml_url('editar'), 'monedas'),
    );
    $h = '<section class="carrusel" aria-roledescription="carrusel" aria-label="Novedades"><div class="pistas" id="pistas">';
    foreach ($s as $i => $x) { $h .= '<div class="slide" style="background:' . $x[0] . '" role="group" aria-label="' . ($i + 1) . ' de ' . count($s) . '"><div><h' . ($i ? 2 : 1) . '>' . esc_html($x[1]) . '</h' . ($i ? 2 : 1) . '><p>' . esc_html($x[2]) . '</p><a class="bt-s" href="' . esc_url($x[4]) . '">' . esc_html($x[3]) . '</a></div>' . uoml_ilus($x[5]) . '</div>'; }
    $h .= '</div><div class="puntos">'; foreach ($s as $i => $x) { $h .= '<button aria-label="Ir al ' . ($i + 1) . '"' . ($i ? '' : ' class="on"') . '></button>'; } $h .= '</div></section>';
    return $h . '<script>(function(){var p=document.getElementById("pistas");if(!p)return;var b=p.parentNode.querySelectorAll(".puntos button"),n=b.length,i=0,t;function ir(k){i=(k+n)%n;p.scrollTo({left:p.clientWidth*i,behavior:"smooth"});b.forEach(function(x,j){x.classList.toggle("on",j===i)})}b.forEach(function(x,j){x.onclick=function(){ir(j);para()}});p.addEventListener("scroll",function(){var k=Math.round(p.scrollLeft/p.clientWidth);if(k!==i){i=k;b.forEach(function(x,j){x.classList.toggle("on",j===i)})}},{passive:true});function para(){clearInterval(t)}if(!matchMedia("(prefers-reduced-motion: reduce)").matches){t=setInterval(function(){ir(i+1)},6000);p.addEventListener("pointerdown",para);}})();</script>';
}
function uoml_inicio() {
    $h = uoml_head('Mis Links · Tus códigos de invitación en un solo enlace', 'Crea gratis tu página con tus códigos de invitación de Mercado Pago, Rappi, Uber y más. Encuentra códigos para registrarte con beneficio.', uoml_url());
    $M = uoml_marcas(); $C = uoml_cats();
    $h .= '<div class="mk">' . uoml_barra() . '<main class="wrap">' . uoml_carrusel();
    $h .= '<div class="tit"><h2>Explora por categoría</h2></div><div class="catg">'; foreach ($C as $k => $c) { $h .= '<a href="' . esc_url(uoml_url('codigos') . '?cat=' . $k) . '"><span>' . $c[1] . '</span>' . esc_html($c[0]) . '</a>'; } $h .= '</div>';
    $top = array('mercado-pago', 'rappi', 'uber', 'openbank', 'didi', 'starlink', 'uber-eats', 'amex-gold');
    $h .= '<div class="tit"><h2>Los más buscados</h2><a href="' . esc_url(uoml_url('codigos')) . '">Ver todos</a></div><div class="riel">';
    foreach ($top as $s) { if (isset($M[$s])) { $h .= uoml_cupon($s, $M[$s]); } } $h .= '</div>';
    $h .= '<div class="tit"><h2>Cómo funciona tu página</h2></div><div class="pasos"><div><b>1</b><h3>Elige tu dirección</h3><p>Entra con tu cuenta y escoge el nombre de tu página.</p></div><div><b>2</b><h3>Pega tus códigos</h3><p>Elige las apps del catálogo y pega tu código o enlace de invitación.</p></div><div><b>3</b><h3>Compártela</h3><p>Ponla en tu bio de Instagram, TikTok o WhatsApp y ve tus visitas y clics.</p></div></div>';
    $h .= '<section class="franja"><div><h2>Tu página de códigos, gratis</h2><p>Sin límite de códigos. Con el plan Pro quitas la publicidad y eliges tu foto y colores.</p></div><a href="' . esc_url(uoml_url('editar')) . '">Crear mi página</a></section>';
    $h .= '<div class="tit"><h2>Ofertas de hoy en UltraOfertas</h2><a href="https://ultraofertas.mx/">Ver más</a></div><div class="ofs">' . uoml_ofertas() . '</div></main>' . uoml_pie2() . '</div>';
    echo $h . uoml_pie(true); exit;
}
function uoml_directorio() {
    $M = uoml_marcas(); $C = uoml_cats(); $q = mb_substr(sanitize_text_field(wp_unslash($_GET['q'] ?? '')), 0, 40); $cat = sanitize_key($_GET['cat'] ?? ''); if (!isset($C[$cat])) { $cat = ''; }
    $norm = function ($x) { return strtolower(remove_accents($x)); };
    $tit = $cat ? $C[$cat][0] . ': códigos de invitación en México' : ($q !== '' ? 'Códigos para «' . $q . '»' : 'Códigos promocionales y de invitación en México');
    $h = uoml_head($tit . ' · Mis Links', 'Códigos de invitación de apps de México: ' . implode(', ', array_slice(array_map(function ($m) { return $m[0]; }, $M), 0, 10)) . ' y más.', uoml_url('codigos') . ($cat ? '?cat=' . $cat : ''));
    $h .= '<div class="mk">' . uoml_barra($q, $cat) . '<main class="wrap"><div class="tit"><h1 style="margin:0;font-size:clamp(24px,3.4vw,34px)">' . esc_html($tit) . '</h1></div>';
    $lista = array(); foreach ($M as $s => $m) { if ($cat && $m[1] !== $cat) { continue; } if ($q !== '' && strpos($norm($m[0] . ' ' . $C[$m[1]][0]), $norm($q)) === false) { continue; } $lista[$s] = $m; }
    if (!$lista) { $h .= '<div class="vacio">No encontramos «' . esc_html($q) . '». Prueba con otro nombre o <a href="' . esc_url(uoml_url('codigos')) . '">mira todas las apps</a>.</div>'; }
    else { $h .= '<div class="grid2">'; foreach ($lista as $s => $m) { $h .= uoml_cupon($s, $m); } $h .= '</div>'; }
    $h .= '<section class="franja"><div><h2>¿Tienes alguno de estos códigos?</h2><p>Agrégalo a tu página y aparece en el directorio para que otros lo usen.</p></div><a href="' . esc_url(uoml_url('editar')) . '">Agregar mis códigos</a></section></main>' . uoml_pie2() . '</div>';
    echo $h . uoml_pie(true); exit;
}
function uoml_marca_pagina($s) {
    $M = uoml_marcas(); if (!isset($M[$s])) { uoml_publica(''); }
    $m = $M[$s]; $C = uoml_cats(); $mes = wp_date('F Y'); $r = uoml_turno($s); $serg = uoml_sergio($s); $sok = $serg !== '' && uoml_url_ok($serg, $m[6]);
    $h = uoml_head('Código promocional ' . $m[0] . ' México ' . $mes . ' · Mis Links', 'Código de invitación de ' . $m[0] . ' en México. ' . $m[4] . ' Cómo usarlo y cómo conseguir el tuyo.', uoml_url('codigo/' . $s));
    $h .= '<div class="mk">' . uoml_barra('', $m[1]) . '<div class="cabm"><div class="in"><a href="' . esc_url(uoml_url('codigos') . '?cat=' . $m[1]) . '">' . esc_html($C[$m[1]][1] . ' ' . $C[$m[1]][0]) . '</a></div></div><main class="wrap" style="max-width:900px"><div class="ticket">' . uoml_logo2($m[0], $m[2]) . '<div><h1>Código promocional ' . esc_html($m[0]) . '</h1><p>Actualizado en ' . esc_html($mes) . '</p></div></div>';
    $h .= '<div class="col2"><div class="caja"><h2>Usa este código al registrarte</h2>';
    if ($r) {
        if ($r['codigo'] !== '') { $h .= '<div class="codigo"><div>' . esc_html($r['codigo']) . '</div><button onclick="uomlCopia(' . esc_attr(wp_json_encode($r['codigo'])) . ')">Copiar</button></div>'; }
        if ($r['url'] !== '') { $h .= '<a class="bt2" rel="nofollow sponsored noopener" target="_blank" href="' . esc_url(uoml_url('ir/' . $r['id'])) . '">Abrir ' . esc_html($m[0]) . ' con esta invitación</a>'; }
        $h .= '<p class="aviso" style="text-align:left">Compartido por <a href="' . esc_url(uoml_url($r['slug'])) . '">' . esc_html($r['nombre']) . '</a> · <a href="#" onclick="return uomlReporta(' . (int) $r['pag'] . ',' . (int) $r['id'] . ')">¿No funcionó? Avísanos</a></p>';
    } elseif ($sok) { $h .= '<a class="bt2" rel="nofollow sponsored noopener" target="_blank" href="' . esc_url($serg) . '">Abrir ' . esc_html($m[0]) . ' con invitación</a>'; }
    else { $h .= '<div class="vacio">Aún no hay códigos de ' . esc_html($m[0]) . '. Si tienes uno, compártelo.</div>'; }
    $h .= '<div class="gana2"><div><em>Tú recibes</em>' . esc_html($m[4]) . '</div><div><em>Quien invita recibe</em>' . esc_html($m[3]) . '</div></div><p class="aviso" style="text-align:left">El beneficio lo da ' . esc_html($m[0]) . ' y puede cambiar o pedir condiciones. Confírmalo en su app.</p></div>';
    $h .= '<div class="caja"><h2>¿Ya tienes ' . esc_html($m[0]) . '?</h2><p><b>Cómo encontrar tu código:</b> ' . esc_html($m[5]) . '</p><a class="bt2 o" href="' . esc_url(uoml_url('editar') . '?marca=' . $s) . '">Agregar mi código a Mis Links</a>' . ($sok && $r ? '<p style="margin-top:12px"><b>¿No tienes cuenta?</b> <a rel="nofollow sponsored noopener" target="_blank" href="' . esc_url($serg) . '">Ábrela con invitación</a> y luego comparte tu código.</p>' : '') . '</div></div>';
    $h .= '<div class="caja" style="margin-top:16px"><h2>Preguntas frecuentes</h2><details class="faq"><summary>¿Cuesta algo usar el código?</summary><p>No. Usar un código de invitación es gratis.</p></details><details class="faq"><summary>¿Sirve si ya tengo cuenta?</summary><p>Normalmente no: las invitaciones son para cuentas nuevas.</p></details><details class="faq"><summary>¿Quién gana?</summary><p>Según el programa, quien invita, quien se registra o los dos.</p></details></div>';
    $rel = array(); foreach ($M as $k => $x) { if ($k !== $s && $x[1] === $m[1]) { $rel[$k] = $x; } }
    if ($rel) { $h .= '<div class="tit"><h2>Más de ' . esc_html($C[$m[1]][0]) . '</h2></div><div class="riel">'; foreach (array_slice($rel, 0, 8, true) as $k => $x) { $h .= uoml_cupon($k, $x); } $h .= '</div>'; }
    echo $h . '</main>' . uoml_pie2() . '</div>' . uoml_pie(true); exit;
}

/* ---------- Editor (con cuenta de UltraOfertas: correo o Google, como Mi Árbol) ---------- */
function uoml_mia() { global $wpdb; $t = uoml_tablas(); $u = get_current_user_id(); return $u ? $wpdb->get_row($wpdb->prepare("SELECT * FROM {$t['pag']} WHERE usuario=%d ORDER BY id LIMIT 1", $u), ARRAY_A) : null; }
function uoml_editor() {
    $yo = uoml_url('editar') . (isset($_GET['marca']) ? '?marca=' . sanitize_key($_GET['marca']) : '');
    $h = uoml_head('Editar mi página · Mis Links', '', '', 'uva');
    if (!is_user_logged_in()) {
        $lg = wp_login_url($yo);
        $h .= '<div class="mk">' . uoml_barra() . '<main class="wrap ed" style="max-width:760px"><div class="edcab"><h1>Crea tu página de códigos</h1><p>Entra con tu cuenta de UltraOfertas para guardar tu página y tus códigos. Es gratis.</p></div><div class="card">'
            . '<p><a class="bt full" href="' . esc_url(add_query_arg(array('loginSocial' => 'google', 'redirect' => rawurlencode($yo)), wp_login_url())) . '">Continuar con Google</a></p>'
            . '<p><a class="bt o full" href="' . esc_url($lg) . '">Entrar con correo</a></p><p class="aviso">¿No tienes cuenta? <a href="' . esc_url(wp_registration_url()) . '">Regístrate</a>.</p></div></main>' . uoml_pie2() . '</div>';
        echo $h . uoml_pie(true); exit;
    }
    $p = uoml_mia(); $M = uoml_marcas(); $C = uoml_cats();
    $cat = array(); foreach ($M as $s => $m) { $cat[] = array('s' => $s, 'n' => $m[0], 'c' => $m[1], 'col' => $m[2], 'tu' => $m[3], 'como' => $m[5]); }
    $dat = array('ajax' => admin_url('admin-ajax.php'), 'n' => wp_create_nonce('uoml'), 'pag' => $p, 'links' => $p ? uoml_links((int) $p['id']) : array(), 'cat' => $cat, 'cats' => $C, 'redes' => uoml_redes(), 'temas' => array_keys(uoml_temas()), 'base' => uoml_url(), 'marca' => isset($_GET['marca']) ? sanitize_key($_GET['marca']) : '');
    if ($p) { global $wpdb; $t = uoml_tablas(); $dat['stats'] = $wpdb->get_results($wpdb->prepare("SELECT dia, tipo, SUM(n) n FROM {$t['dia']} WHERE pag=%d AND dia >= %s GROUP BY dia, tipo ORDER BY dia", $p['id'], wp_date('Y-m-d', time() - 29 * DAY_IN_SECONDS)), ARRAY_A); }
    $h .= '<div class="mk">' . uoml_barra() . '<main class="wrap ed" style="max-width:760px"><div class="edcab"><div><h1>' . ($p ? 'Edita tu página' : 'Crea tu página') . '</h1><p>' . ($p ? 'Cambia tus datos, agrega códigos y mira tus visitas.' : 'Elige tu dirección y agrega tus códigos de invitación.') . '</p></div>' . ($p ? '<a class="cta-b" target="_blank" href="' . esc_url(uoml_url($p['slug'])) . '">Ver mi página</a>' : '') . '</div><div id="app"></div></main>' . uoml_pie2() . '</div>';
    $h .= '<script>var D=' . wp_json_encode($dat) . ';</script><script>' . uoml_js() . '</script>';
    echo $h . uoml_pie(true); exit;
}
function uoml_js() {
    return <<<'JS'
(function(){var A=document.getElementById("app");function el(t,a,c){var e=document.createElement(t);for(var k in(a||{})){if(k==="on")for(var ev in a.on)e.addEventListener(ev,a.on[ev]);else if(k==="html")e.innerHTML=a[k];else e.setAttribute(k,a[k]);}(c||[]).forEach(function(x){e.append(x)});return e;}
function post(op,d){var f=new FormData();f.append("action","uoml");f.append("op",op);f.append("n",D.n);for(var k in d)f.append(k,d[k]);return fetch(D.ajax,{method:"POST",body:f,credentials:"same-origin"}).then(function(r){return r.json()});}
function toast(t){var o=document.getElementById("toast");o.textContent=t;o.classList.add("v");setTimeout(function(){o.classList.remove("v")},2200);}
function perfil(){var p=D.pag||{};var r={};try{r=JSON.parse(p.redes||"{}")||{}}catch(e){}
var c=el("div",{class:"card"});c.append(el("h2",{style:"margin-top:0"},[p.id?"Tu perfil":"1. Elige tu dirección"]));
var sl=el("input",{type:"text",value:p.slug||"",placeholder:"tu-nombre",maxlength:"30",autocapitalize:"off"});if(p.id&&!+p.pro)sl.setAttribute("readonly","readonly");var pv=el("small",{style:"color:var(--mu)"});function upd(){pv.textContent=D.base+(sl.value||"tu-nombre");}sl.addEventListener("input",function(){sl.value=sl.value.toLowerCase().replace(/[^a-z0-9-]/g,"");upd()});upd();
var nm=el("input",{type:"text",value:p.nombre||"",maxlength:"60",placeholder:"Tu nombre o marca"});var bio=el("textarea",{maxlength:"280",placeholder:"Ej.: Comparto mis códigos para que ahorres en tus apps favoritas"});bio.value=p.bio||"";
var tm=el("select");var TN={uva:"Uva (morado y rosa)",mar:"Mar (azul y turquesa)",sol:"Sol (naranja y amarillo)",noche:"Noche (oscuro)",menta:"Menta (verde)",rosa:"Rosa"};D.temas.forEach(function(t){var o=el("option",{value:t},[TN[t]||t]);if((p.tema||"uva")===t)o.selected=true;tm.append(o)});
c.append(el("label",{},["Dirección"]),sl,pv,el("small",{style:"display:block;color:var(--mu)"},[p.id&&!+p.pro?"Tu dirección queda fija. Cambiarla o usar una de 3-4 letras es parte del plan Pro.":"Usa tu nombre (mínimo 5 letras). Ojo: con el plan gratis ya no se puede cambiar."]),el("label",{},["Nombre"]),nm,el("label",{},["Descripción"]),bio,el("label",{},["Colores"]),tm);
var rs={};Object.keys(D.redes).forEach(function(k){var i=el("input",{type:"text",value:r[k]||"",placeholder:k==="whatsapp"?"52 998 000 0000":"usuario"});rs[k]=i;c.append(el("label",{},[D.redes[k][0]]),i)});
var b=el("button",{class:"bt full",style:"margin-top:14px"},[p.id?"Guardar perfil":"Crear mi página"]);b.onclick=function(){var rr={};for(var k in rs)rr[k]=rs[k].value.trim();b.disabled=true;post("perfil",{slug:sl.value,nombre:nm.value,bio:bio.value,tema:tm.value,redes:JSON.stringify(rr)}).then(function(j){b.disabled=false;if(!j.ok){toast(j.error||"No se pudo guardar");return}D.pag=j.pag;toast("¡Guardado!");pinta();})};c.append(b);return c;}
function enlaces(){var c=el("div",{class:"card"});c.append(el("h2",{style:"margin-top:0"},["Tus códigos de invitación"]));
if(!D.links.length)c.append(el("p",{style:"color:var(--mu)"},["Aún no agregas ninguno. Elige una app abajo."]));
D.links.forEach(function(l){var m=D.cat.find(function(x){return x.s===l.marca})||{n:l.titulo,col:"#7c3aed"};var del=el("button",{class:"bt o"},["Quitar"]);del.onclick=function(){if(!confirm("¿Quitar "+m.n+"?"))return;post("borrar",{id:l.id}).then(function(j){if(j.ok){D.links=D.links.filter(function(x){return x.id!==l.id});pinta()}})};
c.append(el("div",{class:"ln",style:"padding-left:0;padding-right:0"},[el("span",{class:"logo",style:"background:"+m.col},[m.n.slice(0,2).toUpperCase()]),el("div",{class:"tx"},[el("b",{},[m.n]),el("small",{},[(l.codigo?"Código: "+l.codigo:"")+(l.url?" · con enlace":"")+" · "+(l.clics||0)+" clics"])]),del]))});return c;}
function agregar(){var c=el("div",{class:"card"});c.append(el("h2",{style:"margin-top:0"},["Agregar una app"]));var s=el("select");s.append(el("option",{value:""},["Elige una app…"]));
Object.keys(D.cats).forEach(function(k){var g=el("optgroup",{label:D.cats[k][1]+" "+D.cats[k][0]});D.cat.filter(function(m){return m.c===k}).forEach(function(m){var o=el("option",{value:m.s},[m.n]);if(D.marca===m.s)o.selected=true;g.append(o)});s.append(g)});
var info=el("p",{style:"color:var(--mu);font-size:14px"});var cod=el("input",{type:"text",placeholder:"Tu código (ej. JUAN123)",maxlength:"50"});var url=el("input",{type:"url",placeholder:"Tu enlace de invitación (https://…)"});
function inf(){var m=D.cat.find(function(x){return x.s===s.value});info.textContent=m?("Tú ganas: "+m.tu+" Cómo encontrarlo: "+m.como):""}s.onchange=inf;inf();
var b=el("button",{class:"bt full",style:"margin-top:12px"},["Agregar"]);b.onclick=function(){if(!D.pag){toast("Primero crea tu página");return}if(!s.value){toast("Elige una app");return}if(!cod.value.trim()&&!url.value.trim()){toast("Pega tu código o tu enlace");return}b.disabled=true;post("agregar",{marca:s.value,codigo:cod.value.trim(),url:url.value.trim()}).then(function(j){b.disabled=false;if(!j.ok){toast(j.error||"No se pudo agregar");return}D.links.push(j.link);D.marca="";toast("¡Agregado!");pinta()})};
c.append(s,info,el("label",{},["Código"]),cod,el("label",{},["Enlace (opcional)"]),url,b,el("p",{class:"aviso",style:"text-align:left"},["Solo se aceptan enlaces del sitio oficial de cada app. Comparte únicamente tus propios códigos."]));return c;}
function numeros(){var c=el("div",{class:"card"});c.append(el("h2",{style:"margin-top:0"},["Tus números (30 días)"]));var v=0,k=0;(D.stats||[]).forEach(function(x){if(x.tipo==="vista")v+=+x.n;if(x.tipo==="clic")k+=+x.n});c.append(el("div",{class:"row"},[el("div",{},[el("b",{style:"font-size:28px;display:block"},[String(v)]),"visitas"]),el("div",{},[el("b",{style:"font-size:28px;display:block"},[String(k)]),"clics"])]));
var u=D.base+D.pag.slug;var cp=el("button",{class:"bt o full",style:"margin-top:12px"},["Copiar mi enlace"]);cp.onclick=function(){uomlCopia(u)};c.append(el("p",{class:"code",style:"margin-top:12px"},[u]),cp);return c;}
function pinta(){A.innerHTML="";if(D.pag){A.append(numeros(),enlaces(),agregar(),perfil())}else{A.append(perfil())}}pinta();})();
JS;
}

/* ---------- AJAX del editor ---------- */
add_action('wp_ajax_uoml', function () {
    if (!wp_verify_nonce($_POST['n'] ?? '', 'uoml')) { wp_send_json(array('ok' => false, 'error' => 'La sesión caducó. Recarga la página.')); }
    global $wpdb; $t = uoml_tablas(); $u = get_current_user_id(); $op = sanitize_key($_POST['op'] ?? '');
    $k = 'uoml_rl_' . $u; $n = (int) get_transient($k); if ($n > 60) { wp_send_json(array('ok' => false, 'error' => 'Demasiados cambios seguidos. Espera unos minutos.')); } set_transient($k, $n + 1, 10 * MINUTE_IN_SECONDS);
    $p = uoml_mia();
    if ($op === 'perfil') {
        $slug = substr(preg_replace('~[^a-z0-9-]~', '', strtolower((string) wp_unslash($_POST['slug'] ?? ''))), 0, 30); $slug = trim($slug, '-');
        $adm = current_user_can('manage_options'); $pro = $p ? (int) $p['pro'] === 1 : $adm;
        if ($p && $slug !== $p['slug'] && !$pro) { wp_send_json(array('ok' => false, 'error' => 'Con el plan gratis tu dirección queda fija. Cambiarla es parte del plan Pro.')); }
        if (strlen($slug) < ($pro ? 3 : 5)) { wp_send_json(array('ok' => false, 'error' => $pro ? 'La dirección necesita al menos 3 letras o números.' : 'La dirección necesita al menos 5 letras o números. Las de 3 o 4 son del plan Pro.')); }
        if (!$adm && (in_array($slug, uoml_reservados(), true) || uoml_es_marca($slug))) {
            $perm = get_option('uoml_permitidos', array()); /* marcas reales verificadas: uoml_permitidos[slug] = id de usuario */
            if (!is_array($perm) || (int) ($perm[$slug] ?? 0) !== $u) { wp_send_json(array('ok' => false, 'error' => 'Esa dirección es de una marca o está reservada. Usa tu nombre. Si eres la empresa, escríbenos para verificarte.')); }
        }
        $otro = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$t['pag']} WHERE slug=%s", $slug));
        if ($otro && (!$p || (int) $otro !== (int) $p['id'])) { wp_send_json(array('ok' => false, 'error' => 'Esa dirección ya la tiene alguien más.')); }
        $nombre = mb_substr(sanitize_text_field(wp_unslash($_POST['nombre'] ?? '')), 0, 60); if ($nombre === '') { $nombre = $slug; }
        $bio = mb_substr(sanitize_textarea_field(wp_unslash($_POST['bio'] ?? '')), 0, 280);
        if (!uoml_texto_ok($slug) || !uoml_texto_ok($nombre) || !uoml_texto_ok($bio)) { uoml_marca_evento('filtro', $u, $slug . ' | ' . $nombre . ' | ' . mb_substr($bio, 0, 80)); wp_send_json(array('ok' => false, 'error' => 'Tu dirección, nombre o descripción tiene palabras o enlaces que no se permiten. Corrígelo, por favor.')); }
        if ($p && !empty($p['bloqueo'])) { wp_send_json(array('ok' => false, 'error' => 'Tu página está suspendida. Escríbenos si crees que es un error.')); }
        $tema = sanitize_key($_POST['tema'] ?? 'uva'); if (!isset(uoml_temas()[$tema])) { $tema = 'uva'; }
        $rin = json_decode(wp_unslash((string) ($_POST['redes'] ?? '{}')), true); $red = array();
        foreach (uoml_redes() as $rk => $rv) { $v = isset($rin[$rk]) ? preg_replace('~[^A-Za-z0-9._@-]~', '', (string) $rin[$rk]) : ''; if ($rk === 'whatsapp') { $v = preg_replace('~\D~', '', $v); } if ($v !== '') { $red[$rk] = substr($v, 0, 40); } }
        $row = array('slug' => $slug, 'nombre' => $nombre, 'bio' => $bio, 'tema' => $tema, 'redes' => wp_json_encode($red));
        if ($p) { $wpdb->update($t['pag'], $row, array('id' => $p['id'])); }
        else { $row['usuario'] = $u; $row['creado'] = current_time('mysql'); $row['pro'] = user_can($u, 'manage_options') ? 1 : 0; $wpdb->insert($t['pag'], $row); }
        wp_send_json(array('ok' => true, 'pag' => uoml_mia()));
    }
    if (!$p) { wp_send_json(array('ok' => false, 'error' => 'Primero crea tu página.')); }
    if ($op === 'agregar') {
        $M = uoml_marcas(); $marca = sanitize_key($_POST['marca'] ?? '');
        if (!isset($M[$marca])) { wp_send_json(array('ok' => false, 'error' => 'Elige una app del catálogo.')); }
        $cod = substr(preg_replace('~[^A-Za-z0-9_-]~', '', (string) wp_unslash($_POST['codigo'] ?? '')), 0, 50);
        $url = esc_url_raw(trim((string) wp_unslash($_POST['url'] ?? '')));
        if ($url !== '' && !uoml_url_ok($url, $M[$marca][6])) { wp_send_json(array('ok' => false, 'error' => 'Ese enlace no es del sitio oficial de ' . $M[$marca][0] . '.')); }
        if ($cod === '' && $url === '') { wp_send_json(array('ok' => false, 'error' => 'Pega tu código o tu enlace.')); }
        if ((int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$t['link']} WHERE pag=%d AND activo=1", $p['id'])) >= 60) { wp_send_json(array('ok' => false, 'error' => 'Llegaste al máximo de 60 enlaces.')); }
        if ($wpdb->get_var($wpdb->prepare("SELECT id FROM {$t['link']} WHERE pag=%d AND marca=%s AND activo=1", $p['id'], $marca))) { wp_send_json(array('ok' => false, 'error' => 'Ya tienes ' . $M[$marca][0] . ' en tu página. Quítalo para cambiarlo.')); }
        $orden = (int) $wpdb->get_var($wpdb->prepare("SELECT COALESCE(MAX(orden),0)+1 FROM {$t['link']} WHERE pag=%d", $p['id']));
        $wpdb->insert($t['link'], array('pag' => $p['id'], 'marca' => $marca, 'titulo' => $M[$marca][0], 'url' => $url, 'codigo' => $cod, 'orden' => $orden, 'creado' => current_time('mysql')));
        wp_send_json(array('ok' => true, 'link' => $wpdb->get_row($wpdb->prepare("SELECT * FROM {$t['link']} WHERE id=%d", $wpdb->insert_id), ARRAY_A)));
    }
    if ($op === 'borrar') { $wpdb->update($t['link'], array('activo' => 0), array('id' => (int) ($_POST['id'] ?? 0), 'pag' => $p['id'])); wp_send_json(array('ok' => true)); }
    wp_send_json(array('ok' => false, 'error' => 'Operación desconocida'));
});

/* ---------- Reportes (sin cuenta) ----------
   3 personas distintas reportan una página → se oculta sola hasta revisión. 3 «no funcionó» en un código → sale del turno. */
function uoml_rep_ajax() {
    global $wpdb; $t = uoml_tablas();
    $ip = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''); $quien = hash('sha256', $ip . wp_salt('nonce'));
    $k = 'uoml_rp_' . substr($quien, 0, 16); $n = (int) get_transient($k); if ($n >= 10) { wp_send_json(array('ok' => true)); } set_transient($k, $n + 1, HOUR_IN_SECONDS);
    $pag = (int) ($_POST['pag'] ?? 0); $link = (int) ($_POST['link'] ?? 0);
    $mot = sanitize_key(mb_substr(remove_accents((string) wp_unslash($_POST['motivo'] ?? '')), 0, 30)); if ($mot === '') { $mot = 'otro'; }
    if (!$pag || !$wpdb->get_var($wpdb->prepare("SELECT id FROM {$t['pag']} WHERE id=%d", $pag))) { wp_send_json(array('ok' => true)); }
    $ya = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}uoml_rep WHERE pag=%d AND link=%d AND quien=%s", $pag, $link, $quien));
    if ($ya) { wp_send_json(array('ok' => true)); }
    $wpdb->insert($wpdb->prefix . 'uoml_rep', array('pag' => $pag, 'link' => $link, 'quien' => $quien, 'motivo' => $mot, 'creado' => current_time('mysql')));
    if ($link) { $wpdb->query($wpdb->prepare("UPDATE {$t['link']} SET reportes=reportes+1 WHERE id=%d AND pag=%d", $link, $pag)); }
    else {
        $c = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT quien) FROM {$wpdb->prefix}uoml_rep WHERE pag=%d AND link=0 AND estado='nuevo'", $pag));
        if ($c >= 3) { $wpdb->update($t['pag'], array('oculto' => 1), array('id' => $pag)); uoml_marca_evento('auto_oculta', 0, 'pagina ' . $pag . ' oculta por ' . $c . ' reportes'); if ($c === 3) { do_action('uopp_aviso', 'Mis Links: página oculta por reportes', 'Una página de Mis Links recibió 3 reportes y se ocultó sola. Revísala en el panel de Mis Links.', false); } }
    }
    wp_send_json(array('ok' => true));
}
add_action('wp_ajax_uoml_rep', 'uoml_rep_ajax'); add_action('wp_ajax_nopriv_uoml_rep', 'uoml_rep_ajax');

/* ---------- Estado para admin ---------- */
add_action('wp_ajax_uomls', function () {
    if (!current_user_can('manage_options')) { wp_die('', 403); }
    global $wpdb; $t = uoml_tablas();
    wp_send_json(array('ok' => true, 'v' => UOML_V, 'paginas' => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$t['pag']}"), 'enlaces' => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$t['link']} WHERE activo=1"), 'marcas' => count(uoml_marcas()), 'sub' => (int) get_option('uoml_sub'), 'url' => uoml_url()));
});

/* ---------- Panel de Mis Links (Herramientas → Mis Links) ----------
   Resumen y gráficas, moderación (reportes), páginas (ocultar, suspender, Pro, borrar), enlaces de Sergio, bitácora. */
add_action('admin_menu', function () { add_management_page('Mis Links', 'Mis Links', 'manage_options', 'uo-mislinks', 'uoml_panel'); });
add_action('admin_post_uoml_acc', function () {
    if (!current_user_can('manage_options') || !check_admin_referer('uoml_acc')) { wp_die('Sin permiso', 403); }
    global $wpdb; $t = uoml_tablas(); $a = sanitize_key($_POST['a'] ?? ''); $id = (int) ($_POST['id'] ?? 0); $yo = get_current_user_id(); $msg = '';
    if ($a === 'ocultar' || $a === 'mostrar') { $wpdb->update($t['pag'], array('oculto' => $a === 'ocultar' ? 1 : 0), array('id' => $id)); $msg = $a === 'ocultar' ? 'Página oculta.' : 'Página visible.'; }
    if ($a === 'suspender') { $why = mb_substr(sanitize_text_field(wp_unslash($_POST['why'] ?? '')), 0, 190); $wpdb->update($t['pag'], array('bloqueo' => $why !== '' ? $why : 'Suspendida por incumplir las reglas'), array('id' => $id)); $msg = 'Página suspendida.'; }
    if ($a === 'reactivar') { $wpdb->update($t['pag'], array('bloqueo' => '', 'oculto' => 0), array('id' => $id)); $msg = 'Página reactivada.'; }
    if ($a === 'pro' || $a === 'nopro') { $wpdb->update($t['pag'], array('pro' => $a === 'pro' ? 1 : 0), array('id' => $id)); $msg = $a === 'pro' ? 'Ahora es Pro.' : 'Ya no es Pro.'; }
    if ($a === 'borrar' && ($_POST['confirma'] ?? '') === 'BORRAR') { $wpdb->delete($t['link'], array('pag' => $id)); $wpdb->delete($t['dia'], array('pag' => $id)); $wpdb->delete($wpdb->prefix . 'uoml_rep', array('pag' => $id)); $wpdb->delete($t['pag'], array('id' => $id)); $msg = 'Página y sus datos borrados.'; }
    if ($a === 'rep_ok') { $wpdb->update($wpdb->prefix . 'uoml_rep', array('estado' => 'revisado'), array('pag' => $id, 'estado' => 'nuevo')); $msg = 'Reportes marcados como revisados.'; }
    if ($a === 'link_off') { $wpdb->update($t['link'], array('activo' => 0), array('id' => $id)); $msg = 'Enlace quitado.'; }
    if ($a === 'sergio') { $M = uoml_marcas(); $s = array(); foreach ((array) ($_POST['ser'] ?? array()) as $k => $u) { $k = sanitize_key($k); $u = esc_url_raw(trim(wp_unslash($u))); if (isset($M[$k]) && $u !== '' && uoml_url_ok($u, $M[$k][6])) { $s[$k] = $u; } } update_option('uoml_sergio', $s, false); $msg = 'Enlaces guardados (' . count($s) . ').'; }
    if ($a === 'off') { update_option('uoml_off', empty($_POST['v']) ? 0 : 1, false); $msg = 'Listo.'; }
    if ($msg !== '' && $a !== 'sergio') { uoml_marca_evento('panel_' . $a, $yo, 'página ' . $id); }
    wp_safe_redirect(add_query_arg(array('page' => 'uo-mislinks', 'tab' => sanitize_key($_POST['tab'] ?? 'resumen'), 'm' => rawurlencode($msg)), admin_url('tools.php'))); exit;
});
function uoml_f($a, $id, $txt, $tab, $extra = '', $cls = 'button') {
    return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="display:inline">' . wp_nonce_field('uoml_acc', '_wpnonce', true, false)
        . '<input type="hidden" name="action" value="uoml_acc"><input type="hidden" name="a" value="' . esc_attr($a) . '"><input type="hidden" name="id" value="' . (int) $id . '"><input type="hidden" name="tab" value="' . esc_attr($tab) . '">' . $extra
        . '<button class="' . esc_attr($cls) . '">' . esc_html($txt) . '</button></form> ';
}
function uoml_barras($serie, $col) {
    $max = max(1, max($serie ?: array(1))); $w = 18; $h = 120; $svg = '<svg viewBox="0 0 ' . (count($serie) * $w) . ' ' . ($h + 4) . '" style="width:100%;height:140px">';
    $i = 0; foreach ($serie as $d => $v) { $bh = (int) round($v / $max * $h); $svg .= '<rect x="' . ($i * $w + 2) . '" y="' . ($h - $bh) . '" width="' . ($w - 4) . '" height="' . max(1, $bh) . '" rx="3" fill="' . $col . '"><title>' . esc_html($d . ': ' . $v) . '</title></rect>'; $i++; }
    return $svg . '</svg>';
}
function uoml_panel() {
    if (!current_user_can('manage_options')) { return; }
    global $wpdb; $t = uoml_tablas(); $rt = $wpdb->prefix . 'uoml_rep'; $tab = sanitize_key($_GET['tab'] ?? 'resumen'); $M = uoml_marcas();
    $tabs = array('resumen' => 'Resumen', 'moderacion' => 'Moderación', 'paginas' => 'Páginas', 'ajustes' => 'Mis enlaces y ajustes', 'bitacora' => 'Bitácora');
    $nrep = (int) $wpdb->get_var("SELECT COUNT(DISTINCT pag) FROM $rt WHERE estado='nuevo'");
    echo '<div class="wrap"><h1>🔗 Mis Links <a class="page-title-action" target="_blank" href="' . esc_url(uoml_url()) . '">Ver sitio</a></h1>';
    if (!empty($_GET['m'])) { echo '<div class="notice notice-success"><p>' . esc_html(wp_unslash($_GET['m'])) . '</p></div>'; }
    echo '<style>.uoml-k{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;margin:14px 0}.uoml-k div{background:#fff;color:#1d2327;border:1px solid #e2e4e7;border-radius:10px;padding:12px}.uoml-k b{display:block;font-size:26px;color:#1d2327}.uoml-c h3,.uoml-c th,.uoml-c td,.uoml-c p{color:#1d2327}.uoml-c{background:#fff;color:#1d2327;border:1px solid #e2e4e7;border-radius:10px;padding:14px;margin:12px 0}.uoml-g{display:grid;grid-template-columns:1fr;gap:12px}@media(min-width:1000px){.uoml-g{grid-template-columns:1fr 1fr}}</style>';
    echo '<h2 class="nav-tab-wrapper">'; foreach ($tabs as $k => $v) { echo '<a class="nav-tab' . ($tab === $k ? ' nav-tab-active' : '') . '" href="' . esc_url(admin_url('tools.php?page=uo-mislinks&tab=' . $k)) . '">' . esc_html($v) . ($k === 'moderacion' && $nrep ? ' <span class="awaiting-mod">' . $nrep . '</span>' : '') . '</a>'; } echo '</h2>';
    if ($tab === 'resumen') {
        $k = array('Páginas' => $wpdb->get_var("SELECT COUNT(*) FROM {$t['pag']}"), 'Nuevas (7 días)' => $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$t['pag']} WHERE creado >= %s", wp_date('Y-m-d', time() - 7 * DAY_IN_SECONDS))), 'Pro' => $wpdb->get_var("SELECT COUNT(*) FROM {$t['pag']} WHERE pro=1"), 'Códigos activos' => $wpdb->get_var("SELECT COUNT(*) FROM {$t['link']} WHERE activo=1"), 'Visitas (total)' => $wpdb->get_var("SELECT COALESCE(SUM(visitas),0) FROM {$t['pag']}"), 'Clics (total)' => $wpdb->get_var("SELECT COALESCE(SUM(clics),0) FROM {$t['link']}"), 'Reportes nuevos' => $wpdb->get_var("SELECT COUNT(*) FROM $rt WHERE estado='nuevo'"), 'Ocultas/suspendidas' => $wpdb->get_var("SELECT COUNT(*) FROM {$t['pag']} WHERE oculto=1 OR bloqueo<>''"));
        echo '<div class="uoml-k">'; foreach ($k as $n => $v) { echo '<div>' . esc_html($n) . '<b>' . number_format((int) $v) . '</b></div>'; } echo '</div>';
        $dias = array(); for ($i = 29; $i >= 0; $i--) { $dias[wp_date('Y-m-d', time() - $i * DAY_IN_SECONDS)] = array('vista' => 0, 'clic' => 0); }
        foreach ($wpdb->get_results($wpdb->prepare("SELECT dia, tipo, SUM(n) n FROM {$t['dia']} WHERE dia >= %s GROUP BY dia, tipo", array_key_first($dias)), ARRAY_A) as $r) { if (isset($dias[$r['dia']][$r['tipo']])) { $dias[$r['dia']][$r['tipo']] = (int) $r['n']; } }
        $alt = array(); foreach ($dias as $d => $x) { $alt[$d] = 0; } foreach ($wpdb->get_results($wpdb->prepare("SELECT DATE(creado) d, COUNT(*) n FROM {$t['pag']} WHERE creado >= %s GROUP BY d", array_key_first($dias)), ARRAY_A) as $r) { if (isset($alt[$r['d']])) { $alt[$r['d']] = (int) $r['n']; } }
        echo '<div class="uoml-g"><div class="uoml-c"><h3>Visitas por día (30 días)</h3>' . uoml_barras(array_map(function ($x) { return $x['vista']; }, $dias), '#7c3aed') . '</div><div class="uoml-c"><h3>Clics a las apps por día</h3>' . uoml_barras(array_map(function ($x) { return $x['clic']; }, $dias), '#db2777') . '</div><div class="uoml-c"><h3>Páginas nuevas por día</h3>' . uoml_barras($alt, '#0ea5e9') . '</div>';
        echo '<div class="uoml-c"><h3>Marcas con más códigos</h3><table class="widefat striped"><tr><th>Marca</th><th>Códigos</th><th>Clics</th></tr>';
        foreach ($wpdb->get_results("SELECT marca, COUNT(*) n, SUM(clics) c FROM {$t['link']} WHERE activo=1 GROUP BY marca ORDER BY n DESC LIMIT 12", ARRAY_A) as $r) { echo '<tr><td>' . esc_html($M[$r['marca']][0] ?? $r['marca']) . '</td><td>' . (int) $r['n'] . '</td><td>' . (int) $r['c'] . '</td></tr>'; }
        echo '</table></div><div class="uoml-c"><h3>Páginas con más visitas</h3><table class="widefat striped"><tr><th>Página</th><th>Visitas</th></tr>';
        foreach ($wpdb->get_results("SELECT slug, visitas FROM {$t['pag']} ORDER BY visitas DESC LIMIT 10", ARRAY_A) as $r) { echo '<tr><td><a target="_blank" href="' . esc_url(uoml_url($r['slug'])) . '">' . esc_html($r['slug']) . '</a></td><td>' . (int) $r['visitas'] . '</td></tr>'; }
        echo '</table></div></div>';
    }
    if ($tab === 'moderacion') {
        echo '<p>Páginas reportadas por visitantes. Con 3 reportes de personas distintas la página se oculta sola hasta que la revises. Los códigos con 3 «no funcionó» salen del turno del directorio.</p><table class="widefat striped"><tr><th>Página</th><th>Reportes</th><th>Motivos</th><th>Estado</th><th>Acciones</th></tr>';
        $rows = $wpdb->get_results("SELECT r.pag, COUNT(*) n, GROUP_CONCAT(DISTINCT r.motivo) mot, MAX(r.creado) ult, p.slug, p.nombre, p.bio, p.oculto, p.bloqueo FROM $rt r LEFT JOIN {$t['pag']} p ON p.id=r.pag WHERE r.estado='nuevo' GROUP BY r.pag ORDER BY n DESC, ult DESC LIMIT 100", ARRAY_A);
        if (!$rows) { echo '<tr><td colspan="5">Sin reportes pendientes. 👍</td></tr>'; }
        foreach ($rows as $r) {
            $est = $r['bloqueo'] !== '' ? 'Suspendida' : ($r['oculto'] ? 'Oculta' : 'Visible');
            echo '<tr><td><b>' . esc_html($r['nombre']) . '</b> · <a target="_blank" href="' . esc_url(uoml_url($r['slug'])) . '">/' . esc_html($r['slug']) . '</a><br><small>' . esc_html(mb_substr((string) $r['bio'], 0, 120)) . '</small></td><td>' . (int) $r['n'] . '</td><td>' . esc_html($r['mot']) . '</td><td>' . $est . '</td><td>'
                . uoml_f('rep_ok', $r['pag'], 'Está bien (descartar)', 'moderacion') . uoml_f('ocultar', $r['pag'], 'Ocultar', 'moderacion')
                . uoml_f('suspender', $r['pag'], 'Suspender', 'moderacion', '<input name="why" placeholder="Motivo" style="width:120px">', 'button button-link-delete') . '</td></tr>';
        }
        echo '</table>';
    }
    if ($tab === 'paginas') {
        $q = sanitize_text_field(wp_unslash($_GET['q'] ?? ''));
        echo '<form method="get"><input type="hidden" name="page" value="uo-mislinks"><input type="hidden" name="tab" value="paginas"><input name="q" value="' . esc_attr($q) . '" placeholder="Buscar dirección o nombre"> <button class="button">Buscar</button></form>';
        $w = $q !== '' ? $wpdb->prepare(' WHERE slug LIKE %s OR nombre LIKE %s', '%' . $wpdb->esc_like($q) . '%', '%' . $wpdb->esc_like($q) . '%') : '';
        echo '<table class="widefat striped" style="margin-top:10px"><tr><th>Página</th><th>Cuenta</th><th>Códigos</th><th>Visitas</th><th>Estado</th><th>Acciones</th></tr>';
        foreach ($wpdb->get_results("SELECT p.*, (SELECT COUNT(*) FROM {$t['link']} l WHERE l.pag=p.id AND l.activo=1) nl FROM {$t['pag']} p$w ORDER BY p.id DESC LIMIT 200", ARRAY_A) as $r) {
            $u = get_userdata((int) $r['usuario']); $est = $r['bloqueo'] !== '' ? 'Suspendida: ' . $r['bloqueo'] : ($r['oculto'] ? 'Oculta' : 'Visible'); $id = (int) $r['id'];
            echo '<tr><td><b>' . esc_html($r['nombre']) . '</b><br><a target="_blank" href="' . esc_url(uoml_url($r['slug'])) . '">/' . esc_html($r['slug']) . '</a>' . ($r['pro'] ? ' <span style="background:#7c3aed;color:#fff;border-radius:6px;padding:1px 6px">PRO</span>' : '') . '<br><small>' . esc_html($r['creado']) . '</small></td><td>' . esc_html($u ? $u->user_login : '—') . '</td><td>' . (int) $r['nl'] . '</td><td>' . (int) $r['visitas'] . '</td><td>' . esc_html($est) . '</td><td>'
                . ($r['bloqueo'] !== '' || $r['oculto'] ? uoml_f('reactivar', $id, 'Reactivar', 'paginas') : uoml_f('ocultar', $id, 'Ocultar', 'paginas') . uoml_f('suspender', $id, 'Suspender', 'paginas', '<input name="why" placeholder="Motivo" style="width:110px">'))
                . uoml_f($r['pro'] ? 'nopro' : 'pro', $id, $r['pro'] ? 'Quitar Pro' : 'Dar Pro', 'paginas')
                . uoml_f('borrar', $id, 'Borrar todo', 'paginas', '<input name="confirma" placeholder="Escribe BORRAR" style="width:110px">', 'button button-link-delete') . '</td></tr>';
        }
        echo '</table><p><small>Borrar quita la página, sus códigos, visitas y reportes para siempre. Suspender la oculta y no deja que el usuario la edite.</small></p>';
    }
    if ($tab === 'ajustes') {
        $S = get_option('uoml_sergio', array()); if (!is_array($S)) { $S = array(); }
        echo '<div class="uoml-c"><h3>Tus enlaces de referido (botón «Regístrate» y respaldo cuando nadie tiene código)</h3><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' . wp_nonce_field('uoml_acc', '_wpnonce', true, false) . '<input type="hidden" name="action" value="uoml_acc"><input type="hidden" name="a" value="sergio"><input type="hidden" name="tab" value="ajustes"><table class="form-table">';
        foreach ($M as $k => $m) { echo '<tr><th>' . esc_html($m[0]) . '</th><td><input type="url" name="ser[' . esc_attr($k) . ']" value="' . esc_attr($S[$k] ?? '') . '" style="width:100%;max-width:520px" placeholder="https://… (solo del sitio oficial: ' . esc_attr(implode(', ', $m[6])) . ')"></td></tr>'; }
        echo '</table><button class="button button-primary">Guardar enlaces</button></form></div>';
        $off = (int) get_option('uoml_off');
        echo '<div class="uoml-c"><h3>Interruptor general</h3><p>Mis Links está <b>' . ($off ? 'APAGADO' : 'encendido') . '</b>.</p>' . uoml_f('off', 0, $off ? 'Encender' : 'Apagar Mis Links', 'ajustes', '<input type="hidden" name="v" value="' . ($off ? 0 : 1) . '">', $off ? 'button button-primary' : 'button button-link-delete') . '</div>';
    }
    if ($tab === 'bitacora') {
        echo '<table class="widefat striped"><tr><th>Fecha</th><th>Qué</th><th>Quién</th><th>Detalle</th></tr>';
        foreach (array_reverse((array) get_option('uoml_seg', array())) as $e) { $u = !empty($e['u']) ? get_userdata((int) $e['u']) : null; echo '<tr><td>' . esc_html(wp_date('d M H:i', (int) $e['t'])) . '</td><td>' . esc_html($e['tipo']) . '</td><td>' . esc_html($u ? $u->user_login : 'sistema') . '</td><td>' . esc_html($e['d']) . '</td></tr>'; }
        echo '</table>';
    }
    echo '</div>';
}
