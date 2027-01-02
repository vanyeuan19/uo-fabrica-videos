/**
 * UO-PIE v1.3 (2 ene 2027) · Pie de página de todo el sitio, con «UltraOfertas México» en grande y de colores.
 * Sergio (2 ene, 12:31): en la vista clásica «teníamos el nombre de UltraOfertas México como con letras de colores… me gustaba mucho… mejorar nuestro pie de página». 12:32: «no son colores aleatorios. Son esos colores en específico tal cual están ahí».
 * Los colores salen tal cual del pie clásico (bloque 2110, .logo-text): M #ff4757, é #e4007b, x #ff9f43, i #9b59b6, c #006847, o #2980b9 y UltraOfertas #2c3e50. No cambiarlos.
 * Lo pinta la portada (837) y el resto de las páginas (838) llamando a uopie_html(). Si devuelve '', sale el pie de antes.
 * En el tema oscuro las letras van sobre una placa blanca para no cambiarles el color (data-uotz-no; lab() porque el motor del tema oscurece los blancos en #fff).
 * El aviso de cookies (902) agrega solo «Configurar permisos» junto a la liga de Cookies.
 * Apagar: uopie_off=1 · Verlo solo Sergio: uopie_previa=1. Doc: areas/rediseno/pie-de-pagina.md
 */
if (!function_exists('uopie_html')) {
function uopie_html() {
    static $y = 0;
    if ($y++ || get_option('uopie_off') || isset($_GET['clasico'])) { return ''; }
    if (get_option('uopie_previa') && !(function_exists('uobal_dueno') && uobal_dueno())) { return ''; }
    $L = array(
        'Ofertas' => array('Todas las ofertas' => '/ofertas/', 'Cupones' => '/cupones/', 'Cashback' => '/tiendas-con-cashback/', 'Tiendas' => '/tiendas-afiliadas/', 'Categorías' => '/categorias/', 'Viajes' => '/viajes/', 'Estados Unidos' => '/usa/'),
        'Comunidad' => array('Todos los canales' => '/canales/', 'Discusiones' => '/discusiones/', 'Publicar una oferta' => '/add-deal/', 'Blog y noticias' => '/blog/', 'Reglas' => '/reglas/'),
        'Ayuda' => array('Contacto' => '/contacto/', 'Reportar o sugerir' => '/reportar/', 'Danos tu opinión' => '/retroalimentacion/', 'Errores de precio: qué son' => '/faq-error-de-precio/', 'Eliminar mi cuenta' => '/eliminar-datos/'),
        'UltraOfertas' => array('Nosotros' => '/nosotros/', 'Anúnciate con nosotros' => '/anunciantes/', 'Publicidad y paquetes' => '/collab/', 'Trabaja con nosotros' => '/trabaja-con-nosotros/'),
    );
    $R = array( /* solo canales que abren. El TikTok es @ultraofertasmx: @ultraofertas.mx ya no abre (2 ene 2027) */
        array('WhatsApp', 'https://whatsapp.com/channel/0029VbCc8bgG8l5Go9Di5l1Y', '#128C4B', 'M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.81 9.81 0 0 0 12.04 2zm5.8 14.25c-.24.67-1.39 1.28-1.91 1.36-.47.07-.93.12-2.78-.61-2.37-.93-3.9-3.34-4.02-3.5-.12-.17-1.02-1.36-1.02-2.59 0-1.23.64-1.83.87-2.08.24-.25.52-.31.69-.31.17 0 .34.01.49.02.16.01.37-.06.57.43.21.51.73 1.79.79 1.91.06.12.1.27.02.43-.08.17-.12.27-.25.42-.12.14-.26.32-.37.43-.12.13-.25.27-.11.51.14.24.63 1.03 1.35 1.67.93.83 1.71 1.08 1.95 1.2.24.12.38.1.52-.06.14-.17.61-.71.77-.95.16-.24.33-.2.55-.12.22.08 1.42.67 1.66.79.24.12.4.18.46.28.06.1.06.58-.18 1.25z'),
        array('Telegram', 'https://t.me/UltraOfertasMXCanal', '#1B7FB8', 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 0 0-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .33z'),
        array('Facebook', 'https://www.facebook.com/groups/ultraofertasmx', '#1877F2', 'M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z'),
        array('YouTube', 'https://www.youtube.com/@UltraOfertasMX', '#E00000', 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.200 5 12 5 12 5s-6.200 0-7.800.4A2.500 2.500 0 0 0 2.400 7.200C2 8.800 2 12 2 12s0 3.200.4 4.800a2.500 2.500 0 0 0 1.800 1.800C5.800 19 12 19 12 19s6.200 0 7.800-.4a2.500 2.500 0 0 0 1.800-1.800c.4-1.600.4-4.800.4-4.800s0-3.200-.4-4.800zM10 15V9l5.200 3z'),
        array('TikTok', 'https://www.tiktok.com/@ultraofertasmx', 'currentColor', 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z'),
        array('Chat de la comunidad', 'https://chat.whatsapp.com/KUq3MljVGZ0EBegzG6NyOK', '#128C4B', 'M4 4h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-8l-5 4v-4H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z'),
    );
    $a = function ($n, $u) { return '<a href="' . esc_url($u[0] === '/' ? home_url($u) : $u) . '">' . esc_html($n) . '</a>'; };
    $o = '<style>#uopie{display:block;box-sizing:border-box;width:auto;max-width:none;margin:36px 0 0;padding:0 20px calc(168px + env(safe-area-inset-bottom));border:0;background:#fff;color:#4A566E;font-size:15px;line-height:1.45;text-align:left;clear:both}#uopie *{box-sizing:border-box}'
        . '#uopie:before{content:"";display:block;height:5px;margin:0 -20px 30px;background:linear-gradient(90deg,#ff4757 0 16.66%,#e4007b 0 33.33%,#ff9f43 0 50%,#9b59b6 0 66.66%,#006847 0 83.33%,#2980b9 0)}#uopie>div{max-width:1240px;margin:0 auto}'
        . '#uopie .pi-no{margin:0;color:#2c3e50;font-size:clamp(29px,8.900vw,64px);font-weight:800;line-height:1.05;letter-spacing:-.03em;white-space:nowrap}#uopie .pi-no b{display:inline-block;margin:0 0 0 .2em;font-weight:800}#uopie .pi-no i{margin:0;font-style:normal;letter-spacing:-.01em}html.osc #uopie .pi-no b{padding:.01em .15em .09em;border-radius:.2em;background:lab(100% 0 0)}'
        . '#uopie .pi-le{max-width:none;margin:10px 0 18px;font-size:17px;color:#4A566E}#uopie .pi-re{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 30px;padding:0}'
        . '#uopie .pi-re a{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 15px 0 12px;border:1px solid #DDE2EC;border-radius:22px;background:#fff;color:#12234A;font-weight:600;text-decoration:none}#uopie .pi-re a:hover{border-color:#12234A}#uopie svg{width:20px;height:20px;flex:none;stroke:none}'
        . '#uopie .pi-co{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px 18px;margin:0 0 26px}#uopie .pi-ti{margin:0 0 4px;color:#12234A;font-size:16px;font-weight:700}#uopie ul{list-style:none;margin:0;padding:0}#uopie li{margin:0;padding:0}#uopie li:before{content:none}'
        . '#uopie li a{display:block;padding:8px 0;color:#4A566E;text-decoration:none}#uopie li a:hover,#uopie .pi-fi a:hover{color:#12234A;text-decoration:underline}'
        . '#uopie .pi-fi{padding-top:20px;border-top:1px solid #E6E9F1;font-size:14px}#uopie .pi-fi p{max-width:85ch;margin:0 0 10px;color:#4A566E;font-size:14px}#uopie .pi-lg{display:flex;flex-wrap:wrap;gap:0 20px}#uopie .pi-lg a{padding:9px 0;color:#4A566E;text-decoration:none}#uopie a:focus-visible{outline:3px solid #2A56C6;outline-offset:2px;border-radius:6px}'
        . '#uopie .pi-fi .pi-cr{margin:8px 0 0}@media(min-width:768px){#uopie{padding:0 24px 140px}#uopie:before{margin:0 -24px 40px}#uopie .pi-co{grid-template-columns:repeat(4,minmax(0,1fr));margin-bottom:32px}#uopie li a{padding:5px 0}}'
        . '#uesf:has(#uopie){display:block!important;max-width:none!important;margin:0!important;padding:0!important;border:0!important;background:none!important}body:has(#uopie) .pie{display:none}</style>';
    $o .= '<footer id="uopie"><div><p class="pi-no" aria-label="UltraOfertas México"><span aria-hidden="true">UltraOfertas<b><i data-uotz-no style="color:#ff4757">M</i><i data-uotz-no style="color:#e4007b">é</i><i data-uotz-no style="color:#ff9f43">x</i><i data-uotz-no style="color:#9b59b6">i</i><i data-uotz-no style="color:#006847">c</i><i data-uotz-no style="color:#2980b9">o</i></b></span></p>'
        . '<p class="pi-le">Ofertas, cupones y cashback de tiendas en México, en un solo lugar.</p><div class="pi-re">';
    foreach ($R as $r) { $o .= '<a href="' . esc_url($r[1]) . '" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="' . $r[2] . '" d="' . $r[3] . '"/></svg>' . $r[0] . '</a>'; }
    $o .= '</div><div class="pi-co">';
    foreach ($L as $t => $l) { $o .= '<div><p class="pi-ti">' . $t . '</p><ul>'; foreach ($l as $n => $u) { $o .= '<li>' . $a($n, $u) . '</li>'; } $o .= '</ul></div>'; }
    $o .= '</div><div class="pi-fi"><p>Algunos enlaces son de afiliado: si compras con ellos podemos ganar una comisión, sin costo extra para ti. Los precios pueden cambiar en la tienda.</p><div class="pi-lg">';
    foreach (array('Privacidad' => '/privacidad/', 'Términos' => '/terminos/', 'Aviso de afiliados' => '/afiliados/', 'Cookies' => '/cookies/') as $n => $u) { $o .= $a($n, $u); }
    if (function_exists('uotz_on') && uotz_on()) { $o .= '<a href="#tema">Tema claro u oscuro</a>'; }
    return $o . '</div><p class="pi-cr">© ' . wp_date('Y') . ' UltraOfertas México</p></div></div></footer>';
}
}
