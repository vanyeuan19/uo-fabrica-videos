/*
 * UO-TG · Promos bancarias en los mensajes del canal (Buen Fin; desde el 27 nov 2026, Black Friday)
 * 13 nov 2026 (Cowork, sesion uo-13nov-buenfin-tg). Sergio: que el aviso de cada oferta en el canal
 * de Telegram lleve ya cuanto se ahorra con las promociones bancarias, sin tener que entrar al enlace.
 * No toca el snippet 10: filtra la llamada sendMessage a api.telegram.org que va al canal, reconoce
 * la oferta por su enlace y anade al final hasta 3 bancos con su ahorro, calculado con la misma base
 * del snippet 424 (uopb_promos) y las mismas reglas de la tabla de las fichas (sin promos sin tope).
 * Si algo no cuadra (sin precio, tienda no reconocida, ninguna promo hoy) el mensaje sale intacto.
 * Se apaga solo despues de UOPB_FIN. Escotilla: opcion uopbtg_off = 1.
 * 30 dic 2026 (Sergio, 02:30, «lo del HSBC sí»): tambien las promos generales del banco (valen en varias tiendas). El 513 les guarda
 *   la tienda en blanco y por eso nunca salian. Solo con fuente oficial, y diciendo que la tienda debe participar. No cambia horario ni numero de mensajes.
 * Prueba sin enviar nada: admin-ajax.php?action=uopbtg_prueba&post=<id>
 */
if (!defined('ABSPATH')) { return; }

function uopbtg_dia() {
	try { $d = new DateTime('now', new DateTimeZone('America/Mexico_City')); return $d->format('Y-m-d'); }
	catch (Exception $e) { return current_time('Y-m-d'); }
}

/* Cupon y bonificacion solo se suman si comparten algun plazo (contado o los mismos meses). */
function uopbtg_plazo_comun($a, $b) {
	if ($a['msi'] === '*' || $b['msi'] === '*') { return true; }
	return (bool) array_intersect((array) $a['msi'], (array) $b['msi']);
}

function uopbtg_mejores($precio, $tienda, $dia) {
	$out = array();
	if (!function_exists('uopb_promos') || !function_exists('uopb_bancos')) { return $out; }
	$promos = uopb_promos();
	foreach (uopb_bancos() as $b => $nom) {
		$cup = null; $grupos = array();
		foreach ($promos as $p) {
			if (!in_array($b, (array) $p['b'], true)) { continue; }
			if (empty($p['fuente'])) { continue; }
			$gen = in_array('*', (array) $p['t'], true) || in_array('', (array) $p['t'], true);
			if (!$gen && !in_array($tienda, (array) $p['t'], true)) { continue; }
			if ($p['k'] === 'info') { continue; }
			if ($dia < $p['d'][0] || $dia > $p['d'][1]) { continue; }
			if (!empty($p['min']) && $precio < $p['min']) { continue; }
			/* 30 dic 2026: si sus bases ponen un maximo de compra («Compras de $100 a $1,166.66»), arriba de eso no sale */
			$nota = (string) ($p['n'] ?? '');
			if (preg_match('/compras? de \$[\d,.]+ a \$([\d,]+(?:\.\d+)?)/iu', $nota, $mx) && $precio > (float) str_replace(',', '', $mx[1])) { continue; }
			$pc = 0;
			if ($p['k'] === 'fijo') { $ah = (float) $p['f']; }
			else {
				if (empty($p['tope'])) { continue; }
				$pc = (float) $p['p'];
				if (!empty($p['esc'])) { foreach ($p['esc'] as $e) { if ($precio >= $e[0]) { $pc = (float) $e[1]; } } }
				if (!empty($p['extra'][$tienda])) { $pc += (float) $p['extra'][$tienda]; }
				$ah = min($precio * $pc / 100, (float) $p['tope']);
			}
			if ($ah <= 0) { continue; }
			$r = array('p' => $p, 'ah' => $ah, 'pc' => $pc, 'gen' => $gen, 'nuevo' => (bool) preg_match('/(clientes?|usuarios?) nuev|primera compra/iu', $nota));
			if ($p['k'] === 'cupon') { if (!$cup || $ah > $cup['ah']) { $cup = $r; } }
			else { $g = isset($p['g']) ? $p['g'] : $p['id']; if (!isset($grupos[$g]) || $ah > $grupos[$g]['ah']) { $grupos[$g] = $r; } }
		}
		$bon = null;
		foreach ($grupos as $r) { if (!$bon || $r['ah'] > $bon['ah']) { $bon = $r; } }
		if ($cup && $bon && !uopbtg_plazo_comun($cup['p'], $bon['p'])) { if ($cup['ah'] >= $bon['ah']) { $bon = null; } else { $cup = null; } }
		if ($cup && $bon && $bon['pc'] > 0) { $bon['ah'] = min(($precio - $cup['ah']) * $bon['pc'] / 100, (float) $bon['p']['tope']); }
		$tot = ($cup ? $cup['ah'] : 0) + ($bon ? $bon['ah'] : 0);
		if ($tot > 0) { $out[] = array('nom' => $nom, 'tot' => $tot, 'cup' => $cup, 'bon' => $bon); }
	}
	usort($out, function ($a, $c) { return $c['tot'] < $a['tot'] ? -1 : ($c['tot'] > $a['tot'] ? 1 : 0); });
	return array_slice($out, 0, 3);
}

function uopbtg_pesos($n) { return '$' . number_format(round($n), 0, '.', ','); }

/* Devuelve el bloque HTML (formato de Telegram) o '' si no hay nada que decir. */
function uopbtg_bloque($post_id) {
	if (!function_exists('uopb_datos_post')) { return ''; }
	if (defined('UOPB_FIN') && current_time('Y-m-d H:i:s') > UOPB_FIN) { return ''; }
	$d = uopb_datos_post($post_id);
	if ($d['precio'] < 100 || $d['tienda'] === '' || $d['tienda'] === 'otra') { return ''; }
	$m = uopbtg_mejores((float) $d['precio'], $d['tienda'], uopbtg_dia());
	if (!$m) { return ''; }
	$l = array('&#128179; <b>' . esc_html(function_exists('uoev_promos_nombre') ? uoev_promos_nombre() : 'Black Friday') . ': paga menos con tu tarjeta</b>'); // 30 nov 2026: nombre del evento en curso
	$hay_bon = false;
	foreach ($m as $f) {
		$partes = array();
		if ($f['cup']) { $partes[] = 'cup&#243;n <code>' . esc_html($f['cup']['p']['cod']) . '</code>'; }
		if ($f['bon']) {
			$hay_bon = true;
			$partes[] = $f['bon']['p']['k'] === 'fijo' ? uopbtg_pesos($f['bon']['p']['f']) . ' de bonificaci&#243;n' : rtrim(rtrim(number_format($f['bon']['pc'], 1, '.', ''), '0'), '.') . '% de bonificaci&#243;n';
			if (!empty($f['bon']['gen'])) { $ms = array_filter((array) $f['bon']['p']['msi']); $partes[count($partes) - 1] .= ($f['bon']['p']['msi'] !== '*' && $ms && !in_array(0, (array) $f['bon']['p']['msi'], true) ? ' desde ' . min($ms) . ' meses sin intereses' : '') . ', si la tienda participa'; }
		}
		$l[] = '&#9642; <b>' . esc_html($f['nom']) . '</b>' . (!empty($f['cup']['nuevo']) || !empty($f['bon']['nuevo']) ? ', clientes nuevos' : '') . ': hasta ' . uopbtg_pesos($f['tot']) . ' menos (' . implode(' + ', $partes) . ')';
	}
	$guia = (string) get_option('uopb_guia_url', home_url('/promociones-bancarias-black-friday-2026/'));
	$l[] = '&#129518; <a href="' . esc_url($guia . '#calculadora') . '">Calcula tu ahorro con tu tarjeta</a>';
	if ($hay_bon) { $l[] = '<i>Las bonificaciones piden registro o un plazo concreto; revisa las bases de tu banco.</i>'; }
	return implode("\n", $l);
}

function uopbtg_post_de($textos) {
	$host = preg_quote((string) parse_url(home_url('/'), PHP_URL_HOST), '~');
	foreach ($textos as $t) {
		if (!is_string($t) || $t === '') { continue; }
		$t = str_replace('\\/', '/', $t); // el teclado puede venir ya como JSON, con las barras escapadas
		if (!preg_match_all('~https?://(?:www\.)?' . $host . '/[^\s"\'<>\\\\]*~i', $t, $mm)) { continue; }
		foreach ($mm[0] as $u) {
			$u = html_entity_decode($u, ENT_QUOTES);
			parse_str((string) parse_url($u, PHP_URL_QUERY), $q);
			$id = !empty($q['p']) ? (int) $q['p'] : (int) url_to_postid(strtok($u, '?#'));
			if (!$id) { $pp = get_page_by_path(basename(untrailingslashit((string) parse_url($u, PHP_URL_PATH))), OBJECT, 'post'); if ($pp) { $id = (int) $pp->ID; } }
			if ($id > 0 && get_post_type($id) === 'post') { return $id; }
		}
	}
	return 0;
}

add_filter('http_request_args', function ($args, $url) {
	if (get_option('uopbtg_off')) { return $args; }
	if (strpos((string) $url, 'api.telegram.org') === false || strpos((string) $url, '/sendMessage') === false) { return $args; }
	if (empty($args['body'])) { return $args; }
	$json = is_string($args['body']);
	$b = $json ? json_decode($args['body'], true) : $args['body'];
	if (!is_array($b) || empty($b['text']) || !is_string($b['text']) || empty($b['chat_id'])) { return $args; }
	$canal = strtolower((string) get_option('uopbtg_chat', '@UltraOfertasMXCanal'));
	if (strtolower((string) $b['chat_id']) !== $canal) { return $args; }
	if (strpos($b['text'], 'paga menos con tu tarjeta') !== false) { return $args; }
	if (isset($b['parse_mode']) && strtoupper((string) $b['parse_mode']) !== 'HTML') { return $args; }
	$rm = isset($b['reply_markup']) ? (is_string($b['reply_markup']) ? $b['reply_markup'] : wp_json_encode($b['reply_markup'], JSON_UNESCAPED_SLASHES)) : '';
	$id = uopbtg_post_de(array($b['text'], (string) $rm));
	$log = array('t' => current_time('mysql'), 'post' => $id, 'hecho' => 0);
	if ($id) {
		try { $blq = uopbtg_bloque($id); } catch (Throwable $e) { $blq = ''; $log['error'] = 1; }
		if ($blq !== '' && strlen($b['text']) + strlen($blq) < 3900) {
			$b['text'] = rtrim($b['text']) . "\n\n" . $blq;
			$args['body'] = $json ? wp_json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $b;
			$log['hecho'] = 1;
		}
	}
	// 27 nov 2026 (sesion uo-27nov-salud-bf): la imagen del aviso era la vista previa de la ficha, y con el servidor
	// lento Telegram se rendia al descargarla y la oferta salia sin imagen. Ahora la vista previa es la tarjeta de
	// redes del 481 (JPEG estatico en uploads/uo-tarjeta), grande y encima del texto. Escotilla: uopbtg_img_off = 1.
	if ($id && !get_option('uopbtg_img_off') && function_exists('uotarj_url') && empty($b['link_preview_options'])) {
		$img = '';
		try { $img = (string) uotarj_url($id); } catch (Throwable $e) { $img = ''; }
		if ($img !== '') {
			$lpo = array('url' => $img, 'prefer_large_media' => true, 'show_above_text' => true);
			$b['link_preview_options'] = $json ? $lpo : wp_json_encode($lpo, JSON_UNESCAPED_SLASHES);
			unset($b['disable_web_page_preview']);
			$args['body'] = $json ? wp_json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $b;
			$log['img'] = $img;
		}
	}
	set_transient('uopbtg_ultimo', $log, 2 * DAY_IN_SECONDS);
	return $args;
}, 20, 2);

add_action('wp_ajax_uopbtg_prueba', function () {
	if (!current_user_can('manage_options')) { wp_send_json(array('ok' => false), 403); }
	$id = isset($_GET['post']) ? (int) $_GET['post'] : 0;
	$out = array('ok' => true, 'off' => get_option('uopbtg_off') ? 1 : 0, 'dia' => uopbtg_dia(), 'ultimo' => get_transient('uopbtg_ultimo'));
	if ($id) {
		$out['bloque'] = uopbtg_bloque($id);
		// Simula la llamada del snippet 10 sin enviar nada: pasa un cuerpo de prueba por el filtro.
		$cuerpo = wp_json_encode(array('chat_id' => get_option('uopbtg_chat', '@UltraOfertasMXCanal'), 'parse_mode' => 'HTML', 'text' => 'PRUEBA', 'reply_markup' => array('inline_keyboard' => array(array(array('text' => 'Ver', 'url' => get_permalink($id)))))));
		$r = apply_filters('http_request_args', array('body' => $cuerpo), 'https://api.telegram.org/botX/sendMessage');
		$j = json_decode($r['body'], true);
		$out['simulado'] = isset($j['text']) ? $j['text'] : null;
	}
	wp_send_json($out);
});
