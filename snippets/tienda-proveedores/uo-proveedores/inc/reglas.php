<?php
/* Precio: por impuestos (la calculadora de la tienda) o por rangos de costo. Nunca por debajo de no perder dinero. */
if (!defined('ABSPATH')) { return; }
function uop_termina9($n) { $n = (int) ceil($n); return uop_cfg('termina9') ? $n + (9 - $n % 10) : $n; }
/* $costo y $flete en pesos. $mx: sale de una bodega en México. Devuelve [precio, flete con comisión de plataforma, desglose] */
function uop_precio($costo, $flete, $mx = true, $prov = 'ae') {
    $c = uop_cfg(); $costo = (float) $costo; $flete = $prov === 'dropi' && uop_env_on() ? 0.0 : max(0, (float) $flete); /* con envío aparte, el precio no lo lleva */ $pct = $prov === 'dropi' ? $c['dropi_pct'] / 100 : 0; $or = $prov === 'dropi' ? 'mx_sin' : 'asia_mx'; $C = $mx ? $costo : $costo * (1 + $c['imp_fuera'] / 100);
    $calc = function ($margen) use ($C, $flete, $pct, $or) { $E = $flete; $d = null; for ($i = 0; $i < 12; $i++) { $d = function_exists('uotx_calcula') ? uotx_calcula($C, $E, $or, false, $margen) : array('precio_publico' => uop_termina9(($C + $E) * 1.5)); $n = round($flete + $pct * max(0, $d['precio_publico'] - $flete), 2); if (abs($n - $E) < .5) { break; } $E = $n; } return array((float) $d['precio_publico'], $E, $d); };
    $r = $calc(null); if ($c['modo'] !== 'rangos') { return $r; }
    $m = 0; foreach ($c['rangos'] as $x) { if (!$x[0] || $C <= $x[0]) { $m = $x; break; } } if (!$m) { $m = array(0, 60, 0); }
    $p = uop_termina9($C * (1 + $m[1] / 100) + $flete + $m[2]); $min = $calc(3); $p = max($p, $min[0]); $E = round($flete + $pct * max(0, $p - $flete), 2); return array((float) $p, $E, $min[2]);
}
/* Pasa a pesos con un pequeño colchón por si el dólar se mueve. */
function uop_mxn($n, $moneda) { $n = (float) $n; return round(strtoupper($moneda) === 'MXN' ? $n : $n * uop_cfg('usd') * (1 + uop_cfg('colchon') / 100), 2); }
/* Vuelve a poner el precio de un producto con el costo y el flete que tiene guardados. */
function uop_reprecia($pid) {
    $p = wc_get_product($pid); if (!$p) { return null; } $prov = get_post_meta($pid, '_uot_prov', true); $mx = get_post_meta($pid, '_uop_mx', true) !== '0'; $pr = $prov === 'dropi' ? 'dropi' : 'ae'; $fl = (float) get_post_meta($pid, '_uop_flete', true); $ult = null;
    if ($p->is_type('variable')) { foreach ($p->get_children() as $h) { $v = wc_get_product($h); $co = (float) get_post_meta($h, '_uot_costo', true); if (!$v || $co <= 0) { continue; } $ult = uop_precio($co, $fl, $mx, $pr); if ((float) $v->get_regular_price() !== $ult[0]) { $v->set_regular_price((string) $ult[0]); $v->save(); } } if ($ult) { update_post_meta($pid, '_uotx_envio', $ult[1]); WC_Product_Variable::sync($pid); } return $ult; }
    $co = (float) get_post_meta($pid, '_uot_costo', true); if ($co <= 0) { return null; } $ult = uop_precio($co, $fl, $mx, $pr); update_post_meta($pid, '_uotx_envio', $ult[1]); update_post_meta($pid, '_uotx_auto', 0); $d = $ult[2]; $d['precio_publico'] = $ult[0]; update_post_meta($pid, '_uotx_desglose', $d);
    if (get_post_meta($pid, '_uop_precio_fijo', true) === '1') { return $ult; }
    if ((float) $p->get_regular_price() !== $ult[0]) { $p = wc_get_product($pid); $p->set_regular_price((string) $ult[0]); $p->save(); } return $ult;
}
