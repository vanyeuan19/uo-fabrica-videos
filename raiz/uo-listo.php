<?php
/* uo-listo.php · Contesta el buscador sin arrancar WordPress (2 ene 2027): lo publicado, con el cerebro de uo-busca-nucleo.php.
   Lo lento (otras tiendas vigiladas, Amazon, AliExpress, IA) lo pide después el navegador a admin-ajax (snippet 974). Copia de 15 minutos por frase. */
define('SHORTINIT', true);
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim(preg_replace('/\s+/u', ' ', strip_tags($_GET['q']))) : '';
header('Content-Type: application/json; charset=utf-8'); header('X-Robots-Tag: noindex'); header('Cache-Control: no-store');
if ($q === '' || !mb_check_encoding($q, 'UTF-8')) { echo '{}'; exit; } $q = mb_substr($q, 0, 120, 'UTF-8'); if (mb_strlen($q, 'UTF-8') < 3) { echo '{}'; exit; }
$d = __DIR__ . '/wp-content/cache/uobub'; $f = $d . '/p-' . md5(mb_strtolower($q, 'UTF-8')) . '.json';
if (is_file($f) && time() - filemtime($f) < 900) { readfile($f); exit; }
require __DIR__ . '/wp-load.php'; require __DIR__ . '/uo-busca-nucleo.php';
if (get_option('uobub_off')) { echo '{}'; exit; }
$j = json_encode(uobub_responde($q), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE); echo $j;
if (!is_dir($d)) { @mkdir($d, 0755, true); } if ($j && @file_put_contents($f . '.t', $j)) { @rename($f . '.t', $f); }
