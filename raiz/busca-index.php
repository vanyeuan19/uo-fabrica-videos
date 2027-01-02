<?php
/* /busca/?s=… · La página de resultados sin arrancar WordPress (2 ene 2027). Entrega la copia que prepara UO-BUSCA-LISTO (974) y pone la búsqueda.
   Visitante: pag.php (se renueva cada 30 min). Con cuenta: la copia de SU sesión, máximo 15 min. Sin copia: a /?s=, la de siempre. */
$q = isset($_GET['s']) && is_string($_GET['s']) ? $_GET['s'] : (isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '');
$q = mb_check_encoding($q, 'UTF-8') ? trim(preg_replace('/\s+/u', ' ', preg_replace('/[^\p{L}\p{N} .,$%+\-\/]+/u', ' ', $q))) : ''; $q = mb_substr($q, 0, 120, 'UTF-8');
header('X-Robots-Tag: noindex, follow'); header('Cache-Control: private, no-store, max-age=0'); if ($q === '') { header('Location: /ofertas/', true, 302); exit; }
$d = dirname(__DIR__) . '/wp-content/cache/uobub/'; $c = ''; foreach ($_COOKIE as $k => $v) { if (strpos((string) $k, 'wordpress_logged_in_') === 0 && is_string($v) && $v !== '') { $c = $v; } }
$f = $c !== '' ? $d . 'pag-' . hash('sha256', $c) . '.php' : $d . 'pag.php'; $t = is_file($f) ? time() - filemtime($f) : 1e9;
if ($t > ($c !== '' ? 900 : 21600) || !($h = file_get_contents($f))) { header('Location: /?s=' . rawurlencode($q), true, 302); exit; }
header('Content-Type: text/html; charset=UTF-8'); echo str_replace(array('You searched for uobubq', 'uobubq'), array('Resultados de ' . $q, $q), substr($h, strpos($h, "\n") + 1));
