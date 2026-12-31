<?php
/* «Abrir la tienda»: qué falta para vender de principio a fin (cobrar, comprar al proveedor, enviar, entregar y devolver) y el botón que solo Sergio toca.
   Sergio (31 dic 2026, 03:11): los productos salen en el feed solo para él «hasta que la tienda esté al 100 configurada para vender desde 0 hasta completar el pago y envío y recibo de productos a la puerta del comprador».
   Lo que se puede comprobar solo se mide; lo demás lo marca él. El feed de ultraofertas.mx lee tienda-privado/feed.json (fuera de lo público). */
if (!defined('ABSPATH')) { return; }
function uog_li_marcas() { return (array) get_option('uog_li_marcas', array()); }
/* Pedidos de verdad: solo cuentan los pagados con Mercado Pago */
function uog_li_pedidos() { $r = array('pago' => 0, 'compra' => 0, 'guia' => 0, 'llego' => 0, 'dev' => 0); foreach (uog_pedidos(array('limit' => 200)) as $o) { if (strpos((string) $o->get_payment_method(), 'woo-mercado-pago') !== 0 || !$o->get_date_paid() || !preg_match('/\d{6,}/', $o->get_meta('_Mercado_Pago_Payment_IDs') . ' ' . $o->get_transaction_id())) { continue; } $r['pago']++; if ($o->get_meta('_uog_compra')) { $r['compra']++; } if ($o->get_meta('_uog_envio')) { $r['guia']++; } if ($o->get_meta('_uog_entregado')) { $r['llego']++; } if ((float) $o->get_total_refunded() > 0) { $r['dev']++; } } return $r; }
/* clave => [grupo, título, ¿listo?, explicación, enlace, ¿lo marca Sergio?] */
function uog_li_pasos() {
    global $wpdb; $m = uog_li_marcas(); $p = uog_li_pedidos(); $px = function_exists('uop_cfg'); $L = array(); $a = function ($k, $g, $t, $ok, $x, $u = '', $mano = 0) use (&$L) { $L[$k] = array($g, $t, (bool) $ok, $x, $u, $mano); }; $si = function ($k) use ($m) { return !empty($m[$k]); };
    $n = (int) wp_count_posts('product')->publish; $ex = (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM $wpdb->posts p JOIN $wpdb->postmeta m ON m.post_id=p.ID AND m.meta_key='_stock_status' AND m.meta_value='instock' WHERE p.post_type='product' AND p.post_status='publish'"); $sf = (int) $wpdb->get_var("SELECT COUNT(DISTINCT p.ID) FROM $wpdb->posts p JOIN $wpdb->postmeta v ON v.post_id=p.ID AND v.meta_key='_uot_prov' AND v.meta_value='dropi' LEFT JOIN $wpdb->postmeta f ON f.post_id=p.ID AND f.meta_key='_uop_flete' WHERE p.post_type='product' AND p.post_status='publish' AND (f.meta_value IS NULL OR f.meta_value+0<=0)");
    $a('mp', 'Cobrar', 'Mercado Pago conectado y encendido', uog_cobro_listo(), 'Vincula tu cuenta y enciende el cobro.', uog_pu('ajustes') . '#mp');
    $a('datos', 'Cobrar', 'Tus datos como vendedor', trim((string) get_option('uot_responsable', '')) !== '', 'Nombre o razón social, RFC y domicilio. Salen en Términos y en Privacidad.', '#datos');
    $a('envio', 'Productos y envío', 'Envío cotizado en todos los productos', $px && (float) uop_cfg('env_tarifa') > 0 && $n && !$sf, $sf ? 'Faltan ' . $sf . ' por cotizar.' : ($px ? 'El cliente paga ' . uog_pesos(uop_cfg('env_tarifa')) . ' por bodega. Los que se pueden juntar piden ' . uog_pesos(uop_cfg('env_min')) . ' entre todos; los que van solos, no.' : ''));
    $a('prods', 'Productos y envío', 'Productos publicados y con existencia', $ex > 0, $ex . ' de ' . $n . ' tienen existencia.', uog_pu('productos'));
    $a('precios', 'Productos y envío', 'Precios comparados con otras tiendas', $si('precios'), 'Que nadie encuentre lo mismo más barato, ya con el envío.', '', 1);
    $a('dropi', 'Proveedor', 'Dropi conectado', $px && uop_dropi_tk() !== '', 'La tienda ya puede leer su catálogo y mandarle pedidos.');
    $a('saldo', 'Proveedor', 'Dropi con correo verificado, identidad validada y saldo', $si('saldo'), 'Se hace en tu cuenta de Dropi. Sin saldo no sale ningún pedido.', '', 1);
    $a('auto', 'Proveedor', 'Compra automática encendida, con tope', function_exists('uop_auto_on') && uop_auto_on(), function_exists('uop_tope') ? 'Tope de ' . uog_pesos(uop_tope()) . ' al día.' : '', uog_pu('ajustes'));
    $a('t_pago', 'Compra de prueba, con dinero real', 'Entró un pago de verdad', $p['pago'], 'Compra tú un producto y mándalo a tu casa.');
    $a('t_compra', 'Compra de prueba, con dinero real', 'El pedido llegó al proveedor', $p['compra'], 'Se revisa solo.');
    $a('t_guia', 'Compra de prueba, con dinero real', 'Salió con su guía', $p['guia'], 'Se revisa solo.');
    $a('t_llego', 'Compra de prueba, con dinero real', 'Quedó como entregado', $p['llego'], 'Se revisa solo.');
    $a('puerta', 'Compra de prueba, con dinero real', 'Lo recibí en la puerta y venía bien', $si('puerta'), 'Revisa el empaque, el producto y cuántos días tardó.', '', 1);
    $a('correos', 'Compra de prueba, con dinero real', 'Me llegaron los correos del pedido', $si('correos'), 'Pago recibido, guía y entrega.', '', 1);
    $a('dev', 'Atención', 'Un reembolso de prueba salió bien', $p['dev'], 'Devuelve la compra de prueba, aunque sea una parte.', uog_pu('pedidos'));
    $a('atiende', 'Atención', 'Ya sé quién contesta dudas y devoluciones', $si('atiende'), 'Los mensajes llegan a este panel y a info@ultraofertas.mx.', '', 1);
    return $L;
}
function uog_li_faltan($L = null) { return count(array_filter($L ?: uog_li_pasos(), function ($x) { return !$x[2]; })); }

/* ── lo que lee ultraofertas.mx ── */
function uog_feed_escribe() {
    if (!uog_on() || !is_dir(UOG_PRIV)) { return 0; } $o = array(); $px = function_exists('uop_env_on') && uop_env_on();
    foreach (wc_get_products(array('limit' => 1000, 'status' => 'publish', 'stock_status' => 'instock')) as $p) {
        $i = $p->get_id(); $pr = (float) wc_get_price_to_display($p); $im = $p->get_image_id() ? wp_get_attachment_image_url($p->get_image_id(), 'woocommerce_thumbnail') : ''; if ($pr <= 0 || !$im || $p->get_catalog_visibility() === 'hidden' || !$p->is_purchasable()) { continue; }
        $c = get_the_terms($i, 'product_cat'); $v = uog_vend_de_prod($i); $re = $p->is_on_sale() ? (float) wc_get_price_to_display($p, array('price' => $p->get_regular_price())) : 0; $f = $p->get_date_created();
        $o[] = array('i' => $i, 'f' => $f ? $f->getTimestamp() : time(), 'n' => html_entity_decode($p->get_name(), ENT_QUOTES, 'UTF-8'), 'u' => get_permalink($i), 'im' => $im, 'c' => $c && !is_wp_error($c) ? $c[0]->slug : '', 'p' => round($pr, 2), 'a' => $re > $pr ? round($re, 2) : 0, 'v' => $v, 'e' => $px && uop_env_de($i) ? (float) uop_cfg('env_tarifa') : null, 'm' => $px && uop_env_de($i) ? (float) uop_cfg('env_min') : 0, 'j' => $px && uop_env_de($i) ? uop_env_juntos($i) : 0, 'b' => function_exists('uop_jun_cod') ? uop_jun_cod($i) : '');
    }
    $L = uog_li_pasos(); $fa = uog_li_faltan($L); $ab = (string) get_option('uog_li_abierta') === '1' && $L['mp'][2] && $L['datos'][2] && $L['envio'][2] ? 1 : 0;
    $t = UOG_PRIV . '/feed.tmp' . getmypid(); if (file_put_contents($t, wp_json_encode(array('ts' => time(), 'abierta' => $ab, 'faltan' => $fa, 'pasos' => count($L), 'o' => $o), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false) { return 0; } @chmod($t, 0600); rename($t, UOG_PRIV . '/feed.json'); return count($o);
}
/* Vacío = lo vende UltraOfertas; si no, el nombre de la tienda del vendedor */
function uog_vend_de_prod($i) { $a = (int) get_post_field('post_author', $i); return uog_es_vend($a) ? uog_tienda_nombre($a) : ''; }
function uog_feed_luego() { static $y = 0; if ($y++) { return; } add_action('shutdown', function () { try { uog_feed_escribe(); } catch (Throwable $e) { error_log('uog_feed: ' . $e->getMessage()); } }, 99); }
add_action('uog_hora', 'uog_feed_luego', 99);
foreach (array('woocommerce_update_product', 'woocommerce_new_product', 'woocommerce_product_set_stock_status', 'trashed_post') as $h) { add_action($h, 'uog_feed_luego'); }

/* ── acciones ── */
add_action('admin_post_uog_listo', function () {
    if (!current_user_can('manage_options')) { wp_die('Sin permiso', '', 403); } check_admin_referer('uog_listo'); $a = sanitize_key($_POST['a'] ?? ''); $k = sanitize_key($_POST['k'] ?? ''); $m = 'Guardado.'; $L = uog_li_pasos();
    if ($a === 'marca' && !empty($L[$k][5])) { $x = uog_li_marcas(); if (empty($x[$k])) { $x[$k] = time(); uog_bit('cfg', 0, 'Marcó listo: ' . $L[$k][1]); } else { unset($x[$k]); uog_bit('cfg', 0, 'Quitó la marca: ' . $L[$k][1]); } update_option('uog_li_marcas', $x, false); }
    if ($a === 'datos') { $t = uog_p('t', 400, true); update_option('uot_responsable', $t, false); uog_bit('cfg', 0, $t === '' ? 'Borró los datos del vendedor' : 'Guardó los datos del vendedor'); }
    if ($a === 'abrir') { if (uog_li_faltan($L)) { $m = 'Todavía falta algo. No se abrió.'; } elseif (empty($_POST['si'])) { $m = 'Marca la casilla para confirmar.'; } else { update_option('uog_li_abierta', '1', false); uog_bit('cfg', 0, 'ABRIÓ la tienda: sus productos ya salen en el feed para todos'); $m = 'Listo. En unos minutos todos ven tus productos en UltraOfertas.'; } }
    if ($a === 'cerrar') { update_option('uog_li_abierta', '0', false); uog_bit('cfg', 0, 'Quitó los productos del feed público'); $m = 'Tus productos ya solo los ves tú.'; }
    uog_feed_escribe(); set_transient('uog_ok_a' . get_current_user_id(), $m, 60); wp_safe_redirect(uog_pu('listo')); exit;
});
function uog_li_f($a, $k, $in, $btn, $cls = '') { return '<form method="post" class="f" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="uog_listo"><input type="hidden" name="a" value="' . $a . '"><input type="hidden" name="k" value="' . $k . '"><input type="hidden" name="_wpnonce" value="' . wp_create_nonce('uog_listo') . '">' . $in . '<button class="b ' . $cls . '">' . $btn . '</button></form>'; }

/* ── pantalla ── */
function uog_v_listo() {
    uog_feed_escribe(); $L = uog_li_pasos(); $f = uog_li_faltan($L); $n = count($L); $ab = (string) get_option('uog_li_abierta') === '1';
    echo '<style>.lp{list-style:none;margin:0;padding:0}.lp li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:4px 14px;padding:16px 0}.lp li+li{border-top:1px solid var(--l)}.lp li>i{width:26px;height:26px;border-radius:50%;box-shadow:inset 0 0 0 2px #A9B4CC;display:grid;place-items:center}.lp .si>i{background:#1B8A5A;box-shadow:none;color:#fff}.lp b{display:block}.lp small{display:block}.lp .f{margin:10px 0 0}.lb{height:10px;border-radius:5px;background:#DCE2EF;overflow:hidden;margin:0 0 14px}.lb span{display:block;height:100%;background:#1B8A5A}.lp a{display:inline-block;padding:10px 0;font-weight:600}</style>';
    echo '<h1>Abrir la tienda</h1><div class="c"><p><b>' . ($ab ? 'Abierta: todos ven tus productos en UltraOfertas.' : ($f ? 'Van ' . ($n - $f) . ' de ' . $n . '. ' . ($f === 1 ? 'Falta 1 paso.' : 'Faltan ' . $f . ' pasos.') : 'Todo listo. Ya puedes abrir.')) . '</b></p><div class="lb"><span style="width:' . (int) round(($n - $f) / $n * 100) . '%"></span></div><p class="s">' . ($ab ? 'Si se desconecta el cobro, dejan de salir solos.' : 'Por ahora tus productos salen en el feed solo con tu cuenta. Nadie más los ve ahí hasta que toques «Mostrar a todos».') . '</p></div>';
    $g = ''; foreach ($L as $k => $x) { if ($x[0] !== $g) { echo ($g !== '' ? '</ul></div>' : '') . '<h2>' . esc_html($x[0]) . '</h2><div class="c"><ul class="lp">'; $g = $x[0]; }
        echo '<li class="' . ($x[2] ? 'si' : 'no') . '"><i>' . ($x[2] ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500"/></svg>' : '') . '</i><div><b>' . esc_html($x[1]) . '</b><small>' . ($x[2] ? 'Listo. ' : 'Falta. ') . esc_html($x[3]) . '</small>'; if (!$x[2] && $x[4]) { echo '<a href="' . esc_url($x[4]) . '">Ir a hacerlo</a>'; } if ($x[5]) { echo uog_li_f('marca', $k, '', $x[2] ? 'Quitar la marca' : 'Ya está hecho', 'g'); } echo '</div></li>'; }
    echo '</ul></div><h2 id="datos">Tus datos como vendedor</h2><div class="c">' . uog_li_f('datos', '', '<label>Nombre o razón social, RFC y domicilio<textarea name="t" rows="3" maxlength="400">' . esc_textarea((string) get_option('uot_responsable', '')) . '</textarea><small>Se publican tal cual en Términos y en Aviso de privacidad.</small></label>', 'Guardar') . '</div><h2>Mostrar a todos</h2><div class="c">';
    if ($ab) { echo '<p>Tus productos salen en el feed para todos.</p>' . uog_li_f('cerrar', '', '', 'Volver a dejarlos solo para mí', 'g'); } elseif ($f) { echo '<p>Este botón aparece cuando los ' . $n . ' pasos estén listos.</p>'; } else { echo uog_li_f('abrir', '', '<label class="ck"><input type="checkbox" name="si" value="1"> Sí, que todos vean y compren mis productos en UltraOfertas</label>', 'Mostrar a todos'); } echo '</div>';
}
