<?php
/* 23 dic 2026 (Sergio): el programa de socios se paga en /collab con PayPal como los demás paquetes.
   Parche al snippet 415 (UO-PAGOS): acepta refs "pk|posts|socio|lite|standard|50|100"; cobra 3 meses por adelantado
   (precio mensual x 3, del catálogo del 357) y da de alta el paquete como socio (meses=3, posts_mes=tamaño). */
define("CODE_SNIPPETS_SAFE_MODE", true);
require "wp-load.php";
$s = \Code_Snippets\get_snippet(415); $c = $s->code; $orig = $c;
if (strpos($c, 'socio-paypal-23dic') !== false) { echo "ya aplicado\n"; exit; }
$R = array(
  "if ( ! in_array( \$prod, array( 'posts', 'tiktok' ), true ) || \$mod !== 'puntual' || ! in_array( \$niv, array( 'standard', 'lite' ), true ) ) { return null; }\n    \$precio = uogc_precio( \$prod, \$mod, \$niv, (int) \$tam );"
  => "if ( ! in_array( \$prod, array( 'posts', 'tiktok' ), true ) || ! in_array( \$mod, array( 'puntual', 'socio' ), true ) || ( \$mod === 'socio' && \$prod !== 'posts' ) || ! in_array( \$niv, array( 'standard', 'lite' ), true ) ) { return null; }\n    \$precio = uogc_precio( \$prod, \$mod, \$niv, (int) \$tam );\n    if ( \$mod === 'socio' ) { \$precio = \$precio * 3; } /* socio-paypal-23dic: 3 meses por adelantado */",
  "\$nom = \$prod === 'tiktok' ? ( (int) \$tam . ' video(s) en TikTok' ) : ( (int) \$tam . ' publicaciones ' . ( \$niv === 'lite' ? 'Lite' : 'Standard' ) );"
  => "\$nom = \$prod === 'tiktok' ? ( (int) \$tam . ' video(s) en TikTok' ) : ( (int) \$tam . ' publicaciones ' . ( \$niv === 'lite' ? 'Lite' : 'Standard' ) );\n    if ( \$mod === 'socio' ) { \$nom = 'Socio ' . ( \$niv === 'lite' ? 'Lite' : 'Standard' ) . ' · ' . (int) \$tam . ' posts al mes · 3 meses'; }",
  "'cliente_id' => \$cid, 'codigo' => '', 'tipo' => 'paquete', 'tamano' => (int) \$tam,"
  => "'cliente_id' => \$cid, 'codigo' => '', 'tipo' => 'paquete', 'tamano' => ( \$mod === 'socio' ? 3 * (int) \$tam : (int) \$tam ),",
  "array( 'producto' => \$prod, 'modalidad' => \$mod, 'nivel' => \$niv, 'inicio' => \$hoy )"
  => "array_merge( array( 'producto' => \$prod, 'modalidad' => \$mod, 'nivel' => \$niv, 'inicio' => \$hoy ), \$mod === 'socio' ? array( 'meses' => 3, 'posts_mes' => (int) \$tam ) : array() )",
);
foreach ($R as $a => $b) { $n = substr_count($c, $a); if ($n !== 1) { echo "NO ENCONTRE (", $n, "): ", substr($a, 0, 90), "\n"; exit; } $c = str_replace($a, $b, $c); }
$v = new \Code_Snippets\Validator($c); if ($e = $v->validate()) { echo "VAL ", wp_json_encode($e), "\n"; exit; }
$b = new \Code_Snippets\Snippet(); $b->name = "RESPALDO 415 · 23 dic antes de socios con PayPal"; $b->code = $orig; $b->active = false; $rb = \Code_Snippets\save_snippet($b); echo "respaldo ", $rb->id, "\n";
$s->code = $c; $s->active = true; $r = \Code_Snippets\save_snippet($s); echo "415 guardado active=", var_export($r->active, 1), "\n";
