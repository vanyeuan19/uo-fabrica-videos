/**
 * UO-CATEGORIAS v2.1 (27 dic 2026) · iconos propios de categorías y subcategorías, y páginas de categoría más cómodas
 * Iconos: línea azul marino con un toque amarillo, como el menú de abajo. Los pinta 837 (portada y Explorar) y aquí.
 * Página de categoría: fila de subcategorías con ofertas vigentes, lo más popular y «Ordenar por». Todo son enlaces normales; con JavaScript cambia sin recargar.
 * «Popular» = personas distintas que abrieron ofertas en los últimos 30 días (tabla uo_clics, sin el equipo ni quien pasa de 100 clics).
 * No crea, borra ni reordena categorías. Las direcciones con ?orden= van con noindex. Apagar: uocat_off=1 (todo) o uocat_pag_off=1 (solo la página)
 */
if (!function_exists('uocat_ic')) {
function uocat_dibujos() {
    static $d = null; if ($d !== null) { return $d; }
    $d = array(
        'alimentos-bebidas' => '<path fill="#FFC72E" d="M4 10h16l-1.600 9.500H5.600z"/><path d="M8 10l3-5.500M16 10l-3-5.500M9.500 13v3.500M12 13v3.500M14.500 13v3.500"/>',
        'autos-motocicletas' => '<path d="M3.500 16.500v-3.800l1.800-.700 2-4.500h8.200l3 4.300 2 .900v3.800zM6 12h12.300M11.700 7.500V12"/><circle fill="#FFC72E" cx="7.500" cy="16.500" r="2.200"/><circle fill="#FFC72E" cx="16.500" cy="16.500" r="2.200"/>',
        'bebes-y-maternidad' => '<path fill="#FFC72E" d="M8 10.500h8V18a2.500 2.500 0 0 1-2.500 2.500h-3A2.500 2.500 0 0 1 8 18z"/><path d="M7.500 8h9v2.500h-9zM9.800 8c0-1.500 1-1.700 1-3a1.200 1.200 0 0 1 2.400 0c0 1.300 1 1.500 1 3M8 14h2.500M8 17h2.500"/>',
        'belleza-y-cuidado-personal' => '<path fill="#FFC72E" d="M9 12V7.500L15 4v8z"/><path d="M8 12h8v8.500H8zM8 15h8"/>',
        'celulares-telefonia' => '<path fill="#FFC72E" stroke="none" d="M9 6h6v9.500H9z"/><rect x="7" y="3" width="10" height="18" rx="2.500"/><path d="M11 18.300h2"/>',
        'computadoras-y-computo' => '<rect fill="#FFC72E" x="5" y="5" width="14" height="10.500" rx="1.800"/><path d="M5 15.500h14l1.800 3.500H3.200z"/>',
        'deportes-y-aire-libre' => '<circle fill="#FFC72E" cx="12" cy="12" r="8.500"/><path d="M12 3.500v17M3.500 12h17M6 6c2.700 3.300 2.700 8.700 0 12M18 6c-2.700 3.300-2.700 8.700 0 12"/>',
        'electrodomesticos-linea-blanca' => '<rect x="5" y="3.500" width="14" height="17" rx="2.500"/><circle fill="#FFC72E" cx="12" cy="13.500" r="4"/><path d="M8 6.800h3M16 6.800h.01"/>',
        'electronica-y-tecnologia' => '<rect fill="#FFC72E" x="7" y="7" width="10" height="10" rx="2"/><path d="M9.500 7V4M14.500 7V4M9.500 20v-3M14.500 20v-3M7 9.500H4M7 14.500H4M20 9.500h-3M20 14.500h-3"/>',
        'festividades' => '<rect x="4" y="5.500" width="16" height="14.500" rx="3"/><path d="M4 9.500h16M8.500 3.500v4M15.500 3.500v4"/><path fill="#FFC72E" stroke-width="1.200" d="M12 11.300l1.100 2.200 2.400.300-1.800 1.700.500 2.400-2.200-1.200-2.200 1.200.500-2.400-1.800-1.700 2.400-.300z"/>',
        'fiestas-manualidades' => '<path fill="#FFC72E" d="M12 3.500a5 5 0 0 1 5 5.200c0 3-2.500 5.800-5 5.800s-5-2.800-5-5.800a5 5 0 0 1 5-5.200z"/><path d="M12 14.500l-1.500 2h3zM12 16.500c0 2-1.500 2-1.500 4.200"/>',
        'herramientas-y-mejoras-el-hogar' => '<path fill="#FFC72E" d="M6 4.500h8.500c2.300 0 4 1.200 4.500 3.500h-4.500v2H6z"/><path d="M8.800 10h3.400v10.500H8.800z"/>',
        'hogar-y-cocina' => '<path fill="#FFC72E" d="M5.500 11h13v6a3 3 0 0 1-3 3h-7a3 3 0 0 1-3-3z"/><path d="M4 11h16M5.500 14h-2M18.500 14h2M7 11c0-2.600 2-4 5-4s5 1.400 5 4M12 7V5"/>',
        'instrumentos-musicales' => '<path d="M4.500 10v7c0 1.700 3.400 3 7.500 3s7.500-1.300 7.500-3v-7M8.500 12.700v6.800M15.500 12.700v6.800"/><ellipse fill="#FFC72E" cx="12" cy="10" rx="7.500" ry="3"/><path d="M10.500 9.500L5 3.500M13.500 9.500l5.500-6"/>',
        'joyeria-relojes' => '<circle cx="12" cy="15" r="5.500"/><path fill="#FFC72E" d="M9.700 3.500h4.600l2 2.400-4.300 4-4.300-4z"/>',
        'juguetes-y-ninos' => '<circle fill="#FFC72E" cx="6.800" cy="7" r="2.700"/><circle fill="#FFC72E" cx="17.200" cy="7" r="2.700"/><circle fill="#fff" cx="12" cy="12.700" r="7"/><path d="M9.300 11.300h.01M14.700 11.300h.01"/><ellipse fill="#FFC72E" stroke-width="1.400" cx="12" cy="15.300" rx="2.600" ry="2"/>',
        'mascotas' => '<path fill="#FFC72E" d="M12 12c2.600 0 5 2.800 5 5 0 1.700-1.300 2.500-2.700 2.500-.900 0-1.500-.400-2.300-.400s-1.400.400-2.300.400C8.300 19.500 7 18.700 7 17c0-2.200 2.400-5 5-5z"/><ellipse cx="5.500" cy="11.200" rx="1.600" ry="2.100"/><ellipse cx="9.500" cy="6.600" rx="1.700" ry="2.300"/><ellipse cx="14.500" cy="6.600" rx="1.700" ry="2.300"/><ellipse cx="18.500" cy="11.200" rx="1.600" ry="2.100"/>',
        'musica-peliculas-y-libros' => '<path fill="#FFC72E" d="M12 7c2-1.700 4.500-2 8-2v13c-3.500 0-6 .300-8 2z"/><path d="M12 7c-2-1.700-4.500-2-8-2v13c3.500 0 6 .300 8 2M6.800 9c1 .100 1.700.200 2.500.500M6.800 12.300c1 .100 1.700.200 2.500.500"/>',
        'negocios-digitales-entretenimiento' => '<rect x="3.500" y="4.500" width="17" height="15" rx="2.800"/><path d="M3.500 8.500h17M6.300 6.500h.01M8.500 6.500h.01"/><path fill="#FFC72E" d="M10.300 11.200v5.300l4.400-2.650z"/>',
        'negocios-y-oficina' => '<rect fill="#FFC72E" x="3.500" y="8" width="17" height="11.500" rx="2.500"/><path d="M9 8V6a1.500 1.500 0 0 1 1.500-1.500h3A1.500 1.500 0 0 1 15 6v2M3.500 13h17M12 12v2"/>',
        'otros' => '<path d="M4 7.500v9l8 4 8-4v-9M12 11.500v9"/><path fill="#FFC72E" d="M12 3.500l8 4-8 4-8-4z"/>',
        'pantallas-tv-audio' => '<rect fill="#FFC72E" x="3.500" y="5" width="17" height="11.500" rx="2"/><path d="M8.500 20h7M12 16.500V20"/>',
        'ropa-zapatos-y-accesorios' => '<path fill="#FFC72E" d="M8.500 4.500l-5 3 2 4 2-1V20h9v-9.500l2 1 2-4-5-3c-.500 1.500-1.700 2.300-3.500 2.300S9 6 8.500 4.500z"/>',
        'salud-bienestar' => '<path fill="#FFC72E" d="M12 20C6 16 3.500 12.800 3.500 9.300c0-2.800 2-4.500 4.300-4.500 1.800 0 3.300 1 4.200 2.500.900-1.500 2.400-2.500 4.200-2.500 2.300 0 4.300 1.700 4.300 4.500 0 3.500-2.500 6.700-8.500 10.700z"/><path d="M7 12.300h2l1.300-2.500 2.300 4.700 1.400-2.200h3"/>',
        'viajes-y-equipaje' => '<rect fill="#FFC72E" x="6" y="7.500" width="12" height="12" rx="2.500"/><path d="M9.500 7.500v-3h5v3M9.700 11v5M14.300 11v5M8.500 19.500V21M15.500 19.500V21"/>',
        'videojuegos' => '<path fill="#FFC72E" d="M8 7h8a5 5 0 0 1 4.800 6l-.600 2.900c-.400 1.900-2.700 2.200-3.700.600L15.200 14.700H8.800l-1.300 1.800c-1 1.600-3.300 1.300-3.700-.600L3.200 13A5 5 0 0 1 8 7z"/><path d="M8.500 9.300v3M7 10.800h3M15.200 9.800h.01M17 11.800h.01"/>',
    );
    $g = array(
        'vaso' => '<path fill="#FFC72E" d="M7 9h10l-1.200 11.500H8.200z"/><path d="M12 9l1.300-5.500H16"/>',
        'taza' => '<path fill="#FFC72E" d="M5 9h11v7a3.500 3.500 0 0 1-3.500 3.500h-4A3.500 3.500 0 0 1 5 16z"/><path d="M16 11h1.500a2.300 2.300 0 0 1 0 4.700H16M8.500 6V4M12.500 6V4"/>',
        'copav' => '<path fill="#FFC72E" d="M8 3.500h8l.500 4.700a4.500 4.500 0 0 1-9 0z"/><path d="M12 12.700v7.800M8.500 20.500h7"/>',
        'frasco' => '<path fill="#FFC72E" d="M7 8h10v10.500a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2z"/><path d="M8 4h8v4H8zM7 12h10M7 16.500h10"/>',
        'volante' => '<circle cx="12" cy="12" r="8.500"/><path d="M3.700 11h6M14.300 11h6M12 14.300v6.200"/><circle fill="#FFC72E" cx="12" cy="12" r="2.500"/>',
        'bocina' => '<rect x="6" y="3.500" width="12" height="17" rx="2.500"/><circle fill="#FFC72E" cx="12" cy="14.500" r="3.500"/><circle cx="12" cy="7.300" r="1.200"/>',
        'rocia' => '<path fill="#FFC72E" d="M8.500 11h7v7.500a2 2 0 0 1-2 2h-3a2 2 0 0 1-2-2z"/><path d="M10 11V7.500h4V11M9 4h6.500v3.500H9zM9 5.500H6.500M18.500 4h.01M18.500 7.500h.01M20.500 5.700h.01"/>',
        'desarm' => '<path fill="#FFC72E" d="M10 3.500h4v7.500h-4z"/><path d="M12 11v6M10.500 17h3l-.500 3.500h-2z"/>',
        'moto' => '<circle fill="#FFC72E" cx="6" cy="16.500" r="3"/><circle fill="#FFC72E" cx="18" cy="16.500" r="3"/><path d="M6 16.500l3.500-5.500h5.500l3 5.500M9.500 11l2.500 5.500H6M14 7.500h2.300l1.200 3.500"/>',
        'carriola' => '<path fill="#FFC72E" d="M12 11V4a7 7 0 0 1 7 7z"/><path d="M5 11h14c0 3.500-2.500 5.500-6 5.500h-2c-3.500 0-6-2-6-5.500zM5 11L3.500 8"/><circle cx="9" cy="19" r="1.500"/><circle cx="15" cy="19" r="1.500"/>',
        'cuna' => '<rect fill="#FFC72E" x="4" y="15.500" width="16" height="2.500"/><path d="M4 5.500v15M20 5.500v15M4 9.500h16M8 9.500v6M12 9.500v6M16 9.500v6"/>',
        'panal' => '<path fill="#FFC72E" d="M4 7h16v3.500c-3.500 0-5.500 3-5.500 7h-5c0-4-2-7-5.500-7z"/><path d="M4 8.800h3M17 8.800h3"/>',
        'tijera' => '<path d="M8.500 15.300L16 4M15.500 15.300L8 4"/><circle fill="#FFC72E" cx="7" cy="17.500" r="2.700"/><circle fill="#FFC72E" cx="17" cy="17.500" r="2.700"/>',
        'crema' => '<path fill="#FFC72E" d="M5 11h14v6.500a2.500 2.500 0 0 1-2.500 2.500h-9A2.500 2.500 0 0 1 5 17.500z"/><path d="M6 6.500h12V11H6zM9.500 15.500h5"/>',
        'secadora' => '<path fill="#FFC72E" d="M4 5.500h10a4 4 0 0 1 0 8H4z"/><path d="M8.500 13.500l1.500 7h3l-1-7M17.800 8.500h2.700v2h-2.700M11 9.500h.01"/>',
        'gota' => '<path fill="#FFC72E" d="M12 3.500c3.500 4.200 5.700 7.300 5.700 10.500a5.700 5.700 0 0 1-11.400 0c0-3.200 2.200-6.300 5.700-10.500z"/><path d="M9.300 14.300A2.700 2.700 0 0 0 12 17"/>',
        'perfume' => '<path fill="#FFC72E" d="M7 10.500h10V18a2.500 2.500 0 0 1-2.500 2.500h-5A2.500 2.500 0 0 1 7 18z"/><path d="M10 10.500V7.500h4v3M10.300 3.800h3.400v3.700h-3.400zM10 15.500h4"/>',
        'enchufe' => '<path fill="#FFC72E" d="M7 9h10v3a5 5 0 0 1-10 0z"/><path d="M9.500 9V4.500M14.500 9V4.500M12 17v3.500"/>',
        'funda' => '<rect fill="#FFC72E" x="7" y="3" width="10" height="18" rx="2.800"/><rect fill="#fff" x="9" y="5" width="4" height="5" rx="1.500"/>',
        'memoria' => '<path fill="#FFC72E" d="M7.500 3.500H14l4 4V19a1.500 1.500 0 0 1-1.500 1.500h-9A1.500 1.500 0 0 1 6 19V5a1.500 1.500 0 0 1 1.500-1.500z"/><path d="M9.500 7v3M12 7v3M14.500 8.500V10"/>',
        'impresora' => '<path d="M7 9V4h10v5"/><rect fill="#FFC72E" x="4" y="9" width="16" height="7.500" rx="2"/><rect fill="#fff" x="7.500" y="14" width="9" height="6.500" rx="1"/>',
        'torre' => '<rect fill="#FFC72E" x="7" y="3.500" width="10" height="17" rx="2"/><path d="M10 7h4M10 10h4M12 16.500h.01"/>',
        'raton' => '<rect x="7" y="3.500" width="10" height="17" rx="5"/><path fill="#FFC72E" d="M7 11V8.500a5 5 0 0 1 10 0V11z"/><path d="M12 3.500V11"/>',
        'tableta' => '<rect fill="#FFC72E" stroke="none" x="7.500" y="6" width="9" height="10"/><rect x="5" y="3.500" width="14" height="17" rx="2.500"/><path d="M11 18.300h2"/>',
        'tienda' => '<path d="M12 4.500L3.500 19.500h17z"/><path fill="#FFC72E" d="M12 11.500l-4 8h8z"/>',
        'bici' => '<circle fill="#FFC72E" cx="6.200" cy="15.800" r="3.500"/><circle fill="#FFC72E" cx="17.800" cy="15.800" r="3.500"/><path d="M6.200 15.800l3.300-6.800h5.500l2.800 6.800M9.500 9l2.700 6.800h-6M12.200 15.800L15 9l-.700-2.500h2.200M8 9h3"/>',
        'copa' => '<path fill="#FFC72E" d="M8 4h8v6a4 4 0 0 1-8 0z"/><path d="M8 5.500H4.500C4.500 9 6 10.500 8 10.500M16 5.500h3.500c0 3.500-1.500 5-3.500 5M12 14v6M8.500 20h7"/>',
        'pesa' => '<path fill="#FFC72E" d="M6 7.500h3v9H6zM15 7.500h3v9h-3z"/><path d="M9 12h6M3.500 10v4M20.500 10v4"/>',
        'tenis' => '<path fill="#FFC72E" d="M3.500 9c2 1 4 .500 5-1.500l6 5c1.500 1.200 6 .800 6 4v1h-17z"/><path d="M3.500 17.500v2h17v-2M10.800 10.300l-1.300 1.500M13 12l-1.300 1.500"/>',
        'venti' => '<circle cx="12" cy="9.500" r="6.500"/><path d="M12 16v4.500M8.500 20.500h7M12 7.500V5M13.700 10.500l2.200 1.300M10.300 10.500l-2.200 1.300"/><circle fill="#FFC72E" cx="12" cy="9.500" r="2"/>',
        'refri' => '<rect x="6.500" y="3" width="11" height="18" rx="2.500"/><path fill="#FFC72E" d="M6.500 9.500h11v-4A2.500 2.500 0 0 0 15 3H9a2.500 2.500 0 0 0-2.500 2.500z"/><path d="M9.300 5.700v1.500M9.300 12v3"/>',
        'horno' => '<rect x="4.500" y="3.500" width="15" height="17" rx="2.500"/><rect fill="#FFC72E" x="7.500" y="11" width="9" height="6.500" rx="1.200"/><path d="M4.500 8.200h15M8 5.900h.01M11 5.900h.01M16 5.900h.01"/>',
        'audifono' => '<path d="M4.500 15v-2.500a7.500 7.500 0 0 1 15 0V15"/><rect fill="#FFC72E" x="3.500" y="13" width="4.300" height="7" rx="1.900"/><rect fill="#FFC72E" x="16.200" y="13" width="4.300" height="7" rx="1.900"/>',
        'casared' => '<path fill="#FFC72E" d="M4 11l8-7 8 7v8a1.500 1.500 0 0 1-1.500 1.500h-13A1.500 1.500 0 0 1 4 19z"/><path d="M8.700 13.300a4.700 4.700 0 0 1 6.600 0M12 16.800h.01"/>',
        'casa' => '<path d="M4 11l8-7 8 7v8a1.500 1.500 0 0 1-1.500 1.500h-13A1.500 1.500 0 0 1 4 19z"/><path fill="#FFC72E" d="M9.500 14h5v6.500h-5z"/>',
        'camara' => '<path d="M5 8.500h2.500l1.500-2.700h6l1.500 2.700H19A1.500 1.500 0 0 1 20.500 10v7.500A1.500 1.500 0 0 1 19 19H5a1.500 1.500 0 0 1-1.500-1.500V10A1.500 1.500 0 0 1 5 8.500z"/><circle fill="#FFC72E" cx="12" cy="13.500" r="3.400"/>',
        'pila' => '<path fill="#FFC72E" stroke="none" d="M6 9.800h7v4.400H6z"/><rect x="4" y="7.800" width="14.500" height="8.400" rx="2"/><path d="M20.700 11v2"/>',
        'reloj' => '<path d="M9 7l.600-3.500h4.800L15 7M9 17l.600 3.500h4.800L15 17"/><rect fill="#FFC72E" x="6.700" y="7" width="10.600" height="10" rx="3"/><path d="M12 9.800v2.400l1.600 1"/>',
        'pino' => '<path fill="#FFC72E" d="M12 3l5 6.500h-2.500L19 15h-5.500v5.500h-3V15H5l4.500-5.500H7z"/>',
        'lapiz' => '<path fill="#FFC72E" d="M4.500 19.500l1-4.500L16 4.500l3.500 3.500L9 18.500z"/><path d="M13.500 7l3.500 3.500"/>',
        'antifaz' => '<path fill="#FFC72E" d="M3.500 9c5.500-2 11.500-2 17 0 0 5-2 7.500-4.500 7.500-2 0-2.800-2-4-2s-2 2-4 2c-2.500 0-4.500-2.500-4.500-7.500z"/><path d="M7.500 11.700h2M14.500 11.700h2"/>',
        'libreta' => '<rect fill="#FFC72E" x="6" y="3.500" width="13" height="17" rx="2"/><path d="M4.500 8h3M4.500 12h3M4.500 16h3M11 8h4.500"/>',
        'rayo' => '<path fill="#FFC72E" d="M13 3.500L5.500 13.500H12l-1 7 7.500-10H12z"/>',
        'taladro' => '<path fill="#FFC72E" d="M4 5h10.500v6H4z"/><path d="M14.500 6.500h3v3h-3M17.500 8H21M6 11l1 5.500h4.500l-1-5.500M6 16.500h6.500v3.500H6z"/>',
        'planta' => '<path fill="#FFC72E" d="M5 19C4 10 9 5 19 5c0 10-5 15-14 14z"/><path d="M5 19l8.500-8.500"/>',
        'candado' => '<rect fill="#FFC72E" x="5.500" y="10.500" width="13" height="10" rx="2.500"/><path d="M8.500 10.500V7.700a3.500 3.500 0 0 1 7 0v2.800M12 14.500v2"/>',
        'sofa' => '<path fill="#FFC72E" d="M4 11.500a1.900 1.900 0 0 1 3.500 1.200V14.500h9v-1.800a1.900 1.900 0 0 1 3.500-1.200V18H4z"/><path d="M6 10.500V8a2.500 2.500 0 0 1 2.500-2.500h7A2.500 2.500 0 0 1 18 8v2.500M6 18v2M18 18v2"/>',
        'tina' => '<path fill="#FFC72E" d="M3.500 12h17v2.500a4 4 0 0 1-4 4h-9a4 4 0 0 1-4-4z"/><path d="M6 12V6.300a2 2 0 0 1 4 0M7 18.500v2M17 18.500v2"/>',
        'licua' => '<path fill="#FFC72E" d="M7.500 3.500h9l-1.200 9.500H8.700z"/><path d="M8.700 13h6.600l1.200 7.500h-9zM16.300 5.500H19V10h-3.200M12 17h.01"/>',
        'cama' => '<path d="M5 13V7.500a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2V13M8 13v-2.500h8V13M3.500 18v2.500M20.500 18v2.500"/><path fill="#FFC72E" d="M3.500 13h17v5h-17z"/>',
        'maceta' => '<path fill="#FFC72E" d="M7 13h10l-1.300 7.500H8.300z"/><path d="M12 13V8.500M12 9c0-2.700-2-4.500-5-4.500 0 3 2 4.500 5 4.500zM12 10.800c0-2.300 1.800-4 4.800-4 0 2.700-1.800 4-4.800 4z"/>',
        'foco' => '<path fill="#FFC72E" d="M12 3.500a6 6 0 0 1 3.500 10.900V17h-7v-2.600A6 6 0 0 1 12 3.500z"/><path d="M9.500 20h5"/>',
        'cajonera' => '<rect x="4.500" y="3.500" width="15" height="17" rx="2"/><path fill="#FFC72E" d="M4.500 9.200h15v5.700h-15z"/><path d="M11 6.400h2M11 12h2M11 17.700h2"/>',
        'micro' => '<rect fill="#FFC72E" x="9" y="3.500" width="6" height="10.500" rx="3"/><path d="M6 11.500a6 6 0 0 0 12 0M12 17.500v3M9 20.500h6"/>',
        'nota' => '<path d="M9 17.500V6l9.500-2.500v12"/><ellipse fill="#FFC72E" cx="6.600" cy="17.700" rx="2.500" ry="2.100"/><ellipse fill="#FFC72E" cx="16.100" cy="15.700" rx="2.500" ry="2.100"/>',
        'piano' => '<rect fill="#FFC72E" x="3.500" y="6" width="17" height="12" rx="2"/><path d="M7.800 12.500V18M12 12.500V18M16.200 12.500V18M3.500 12.500h17"/>',
        'gema' => '<path fill="#FFC72E" d="M7 5h10l3.500 4.500L12 20 3.500 9.500z"/><path d="M3.500 9.500h17M9 9.500L12 20l3-10.500L12 5z"/>',
        'papalote' => '<path fill="#FFC72E" d="M12 3.500l6 6.500-6 8-6-8z"/><path d="M12 3.500V18M6 10h12M12 18c0 1.500-2 1-2 2.700"/>',
        'estrella' => '<path fill="#FFC72E" d="M12 3.500l2.600 5.400 5.900.800-4.300 4.100 1 5.900-5.200-2.800-5.200 2.800 1-5.900-4.300-4.100 5.900-.800z"/>',
        'cortina' => '<path d="M3.500 4.500h17"/><path fill="#FFC72E" d="M5 4.500h5.500C10.500 13 8.500 19.500 5 19.500zM19 4.500h-5.500c0 8.500 2 15 5.500 15z"/>',
        'dado' => '<rect fill="#FFC72E" x="4.500" y="4.500" width="15" height="15" rx="3.500"/><path stroke-width="2.200" d="M9 9h.01M15 9h.01M12 12h.01M9 15h.01M15 15h.01"/>',
        'bloques' => '<rect fill="#FFC72E" x="8" y="4" width="8" height="8" rx="1.500"/><rect x="4" y="12" width="8" height="8" rx="1.500"/><rect x="12" y="12" width="8" height="8" rx="1.500"/>',
        'plato' => '<path fill="#FFC72E" d="M5 12h14l1.500 7.500h-17z"/><path d="M7.500 12c0-2 2-3.300 4.500-3.300s4.500 1.300 4.500 3.300M10.500 15.700h3"/>',
        'tabla' => '<rect fill="#FFC72E" x="5.500" y="5" width="13" height="15.500" rx="2"/><rect fill="#fff" x="9" y="3.300" width="6" height="3.500" rx="1"/><path d="M9 11.500h6M9 15h4"/>',
        'barra' => '<rect fill="#FFC72E" x="3" y="9" width="18" height="6" rx="2"/><path d="M6.800 12h.01M10 12h4M17.200 12h.01M6 15v1.700M18 15v1.700"/>',
        'lentes' => '<circle fill="#FFC72E" cx="7" cy="14" r="3.500"/><circle fill="#FFC72E" cx="17" cy="14" r="3.500"/><path d="M10.500 13.500c1-.800 2-.800 3 0M3.500 13L6 6.500M20.500 13L18 6.500"/>',
        'bolso' => '<path fill="#FFC72E" d="M5.500 10h13l1.200 10.500H4.300z"/><path d="M8.500 13V7.500a3.500 3.500 0 0 1 7 0V13"/>',
        'gorra' => '<path fill="#FFC72E" d="M5 15a7 7 0 0 1 14 0z"/><path d="M4 15h11.500c2.800 0 4.700 1 5.500 3-5-.800-12-.800-17-.500zM12 8V6.500"/>',
        'cruz' => '<path fill="#FFC72E" d="M9.500 4h5v5.500H20v5h-5.500V20h-5v-5.500H4v-5h5.500z"/>',
        'pildora' => '<path d="M5.500 12.500l7-7a4.200 4.200 0 0 1 6 6l-7 7a4.200 4.200 0 0 1-6-6z"/><path fill="#FFC72E" d="M9 9l6 6-3.500 3.500a4.200 4.200 0 0 1-6-6z"/>',
        'mochila' => '<path fill="#FFC72E" d="M6 11a6 6 0 0 1 12 0v7a2.500 2.500 0 0 1-2.500 2.500h-7A2.500 2.500 0 0 1 6 18z"/><path d="M10 5.300V3.500h4v1.800M9 20.500V14h6v6.500M9.800 10.500h4.400"/>',
        'palanca' => '<path fill="#FFC72E" d="M4.500 15h15v5h-15z"/><path d="M12 15V8.500"/><circle cx="12" cy="6" r="2.500"/>',
        'silla' => '<path fill="#FFC72E" d="M8 3.500h8V13H8z"/><path d="M6.500 13h11v2.500h-11zM12 15.500v3M8 20.500l4-2 4 2"/>',
        'control' => '<rect x="8" y="3" width="8" height="18" rx="3"/><circle fill="#FFC72E" cx="12" cy="7.700" r="2"/><path d="M10.700 13h.01M13.300 13h.01M10.700 16.500h.01M13.300 16.500h.01"/>',
    );
    foreach (array('bebidas' => 'vaso', 'cafe-y-te' => 'taza', 'cervezas-vinos-y-licores' => 'copav', 'despensa' => 'frasco', 'accesorios-para-auto' => 'volante', 'audio-y-electronica-para-auto' => 'bocina', 'cuidado-y-limpieza-automotriz' => 'rocia', 'herramientas-automotrices' => 'desarm', 'motocicletas-y-accesorios' => 'moto', 'alimentacion-del-bebe' => '=bebes-y-maternidad', 'carriolas-y-sillas-de-auto' => 'carriola', 'cuidado-y-salud-del-bebe' => '=salud-bienestar', 'cunas-y-muebles-infantiles' => 'cuna', 'juguetes-para-bebes' => '=juguetes-y-ninos', 'panales-y-toallitas' => 'panal', 'ropa-de-bebe' => '=ropa-zapatos-y-accesorios', 'barberia' => 'tijera', 'cuidado-de-la-piel' => 'crema', 'cuidado-del-cabello' => 'secadora', 'herramientas-de-belleza' => 'tijera', 'higiene-y-cuidado' => 'gota', 'manicura-y-pedicura' => 'gota', 'maquillaje' => '=belleza-y-cuidado-personal', 'perfumes' => 'perfume', 'accesorios-para-celular' => '=celulares-telefonia', 'cargadores-y-cables' => 'enchufe', 'fundas-y-protectores' => 'funda', 'smartphones' => '=celulares-telefonia', 'almacenamiento-y-memorias' => 'memoria', 'impresoras-y-escaneres' => 'impresora', 'laptops' => '=computadoras-y-computo', 'monitores' => '=pantallas-tv-audio', 'pc-de-escritorio' => 'torre', 'perifericos' => 'raton', 'tablets' => 'tableta', 'camping-y-senderismo' => 'tienda', 'ciclismo' => 'bici', 'deportes-de-equipo' => 'copa', 'fitness-y-gimnasio' => 'pesa', 'ropa-y-calzado-deportivo' => 'tenis', 'aires-acondicionados-y-ventiladores' => 'venti', 'congeladores' => 'refri', 'estufas-y-hornos' => 'horno', 'microondas' => 'horno', 'lavadoras-y-secadoras' => '=electrodomesticos-linea-blanca', 'refrigeradores' => 'refri', 'accesorios-electronicos' => 'control', 'audio' => 'audifono', 'domotica-y-casa-inteligente' => 'casared', 'drones-y-camaras' => 'camara', 'pilas-y-cargadores' => 'pila', 'tecnologia' => '=electronica-y-tecnologia', 'wearables-y-smartwatches' => 'reloj', 'dia-del-nino' => '=fiestas-manualidades', 'navidad' => 'pino', 'halloween' => 'antifaz', 'arte-y-manualidades' => 'lapiz', 'decoracion-para-fiestas' => '=fiestas-manualidades', 'disfraces-y-cosplay' => 'antifaz', 'papeleria-creativa' => 'libreta', 'electricidad' => 'rayo', 'herramientas-electricas' => 'taladro', 'herramientas-manuales' => 'desarm', 'jardin-y-exteriores' => 'planta', 'seguridad-para-el-hogar' => 'candado', 'hogar' => 'casa', 'bano' => 'tina', 'cocina-y-electrodomesticos-pequenos' => 'licua', 'colchones-y-recamara' => 'cama', 'decoracion-del-hogar' => 'maceta', 'iluminacion' => 'foco', 'muebles-para-el-hogar' => 'sofa', 'organizacion-y-almacenamiento' => 'cajonera', 'accesorios-musicales' => 'nota', 'equipos-de-dj-y-audio-profesional' => 'bocina', 'guitarras-y-bajos' => 'nota', 'microfonos' => 'micro', 'teclados-y-pianos' => 'piano', 'bisuteria' => 'gema', 'joyeria-fina' => '=joyeria-relojes', 'relojes-para-hombre' => 'reloj', 'relojes-para-mujer' => 'reloj', 'aire-libre-y-montables' => 'papalote', 'colecccionables' => 'estrella', 'cortinas' => 'cortina', 'disfraces-infantiles' => 'antifaz', 'juegos-de-mesa-y-rompecabezas' => 'dado', 'juguetes-educativos' => 'bloques', 'juguetes-por-edad' => '=juguetes-y-ninos', 'munecas-y-figuras-de-accion' => '=juguetes-y-ninos', 'children' => '=juguetes-y-ninos', 'accesorios-y-juguetes-para-mascotas' => '=mascotas', 'alimento-para-gatos' => 'plato', 'alimento-para-perros' => 'plato', 'camas-y-transportadoras' => 'casa', 'higiene-y-cuidado-de-mascotas' => 'gota', 'ebooks' => '=musica-peliculas-y-libros', 'streaming-de-musica-y-audio' => 'nota', 'streaming-de-video-y-tv' => '=negocios-digitales-entretenimiento', 'equipos-y-suministros-de-oficina' => 'tabla', 'papeleria-y-oficina' => 'libreta', 'uniformes-y-ropa-de-trabajo' => '=ropa-zapatos-y-accesorios', 'barras-de-sonido-y-home-theater' => 'barra', 'streaming-y-accesorios-tv' => 'control', 'televisores' => '=pantallas-tv-audio', 'accesorios-de-moda' => 'lentes', 'bolsas-y-maletas' => 'bolso', 'ropa-de-mujer' => '=ropa-zapatos-y-accesorios', 'ropa-de-hombre' => '=ropa-zapatos-y-accesorios', 'ropa-deportiva' => 'tenis', 'sombreros-y-gorras' => 'gorra', 'zapatos' => 'tenis', 'cuidado-del-adulto-mayor' => '=salud-bienestar', 'equipo-medico' => 'cruz', 'salud-y-belleza' => 'pildora', 'accesorios-de-viaje' => '=viajes-y-equipaje', 'maletas-y-equipaje' => '=viajes-y-equipaje', 'mochilas' => 'mochila', 'accesorios-y-control-para-consolas' => 'palanca', 'consolas' => '=videojuegos', 'sillas-gamer' => 'silla', 'videojuegos-nintendo-switch' => '=videojuegos', 'videojuegos-pc' => 'torre') as $k => $v) { $d[$k] = $v[0] === '=' ? $d[substr($v, 1)] : $g[$v]; }
    return $d;
}
function uocat_svg($p, $z = 36) { return '<svg aria-hidden="true" width="' . (int) $z . '" height="' . (int) $z . '" viewBox="0 0 24 24" fill="none" stroke="#12234A" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg>'; }
/* $s: slug o dirección de la categoría */
function uocat_ic($s, $z = 36) {
    if (get_option('uocat_off')) { return ''; } $s = basename(untrailingslashit((string) strtok((string) $s, '?'))); $d = uocat_dibujos();
    return isset($d[$s]) ? uocat_svg($d[$s], $z) : '';
}
/* por categoría: v = ofertas vigentes, p = personas en 30 días (la madre suma a las hijas sin repetir). Y las ofertas más abiertas. */
function uocat_num() {
    static $r = null; if ($r !== null) { return $r; } $r = get_transient('uocat_num2'); if (is_array($r)) { return $r; }
    global $wpdb; $x = $wpdb->prefix; $r = array('v' => array(), 'p' => array(), 'o' => array()); $pad = array();
    foreach ((array) $wpdb->get_results("SELECT term_id t, parent p FROM {$wpdb->term_taxonomy} WHERE taxonomy='category'") as $q) { $pad[(int) $q->t] = (int) $q->p; }
    $viva = array(); foreach ((array) $wpdb->get_col("SELECT p.ID FROM {$wpdb->posts} p WHERE p.post_type='post' AND p.post_status='publish' AND NOT EXISTS (SELECT 1 FROM {$wpdb->postmeta} m WHERE m.post_id=p.ID AND ((m.meta_key='re_post_expired' AND m.meta_value='1') OR m.meta_key='_uo_giftcard'))") as $i) { $viva[(int) $i] = 1; }
    $de = array(); foreach ((array) $wpdb->get_results("SELECT r.object_id o, tt.term_id t FROM {$wpdb->term_relationships} r JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id=r.term_taxonomy_id AND tt.taxonomy='category'") as $q) { $o = (int) $q->o; if (!isset($viva[$o])) { continue; } $t = (int) $q->t; for ($n = 0; $t && $n < 5; $n++) { $de[$o][$t] = 1; $t = $pad[$t] ?? 0; } }
    foreach ($de as $ts) { foreach ($ts as $t => $_) { $r['v'][$t] = ($r['v'][$t] ?? 0) + 1; } }
    $eq = array_map('intval', get_users(array('role__in' => array('administrator', 'editor'), 'fields' => 'ID'))); $no = $eq ? ' AND user_id NOT IN (' . implode(',', $eq) . ')' : ''; $er = $wpdb->suppress_errors(true);
    $mu = array_flip((array) $wpdb->get_col("SELECT visitante FROM {$x}uo_clics WHERE dia>=CURDATE()-INTERVAL 30 DAY GROUP BY visitante HAVING COUNT(*)>100"));
    $pt = array(); $po = array(); foreach ((array) $wpdb->get_results("SELECT DISTINCT post_id o, visitante v FROM {$x}uo_clics WHERE dia>=CURDATE()-INTERVAL 30 DAY AND post_id>0 AND visitante<>''$no") as $q) { $o = (int) $q->o; if (isset($mu[$q->v]) || !isset($de[$o])) { continue; } $po[$o] = ($po[$o] ?? 0) + 1; foreach ($de[$o] as $t => $_) { $pt[$t][$q->v] = 1; } }
    $wpdb->suppress_errors($er); foreach ($pt as $t => $v) { $r['p'][$t] = count($v); } arsort($po); $r['o'] = array_filter($po, function ($n) { return $n >= 2; });
    set_transient('uocat_num2', $r, 2 * HOUR_IN_SECONDS); return $r;
}
/* las más populares: $n categorías con ofertas vigentes, primero las que más personas abren */
function uocat_populares($n = 8, $hijas = true) {
    $r = uocat_num(); arsort($r['p']); $o = array(); foreach ($r['p'] as $t => $c) { if (count($o) >= $n || $c < 3) { break; } $q = get_term((int) $t, 'category'); if (!$q || is_wp_error($q) || (bool) $q->parent !== $hijas || ($r['v'][$t] ?? 0) < 4 || $q->slug === 'sin-categoria' || uocat_ic($q->slug) === '') { continue; } $o[] = $q; } return $o;
}
function uocat_nom($t) { $n = html_entity_decode($t->name, ENT_QUOTES, 'UTF-8'); return $t->slug === 'colecccionables' ? 'Coleccionables' : $n; }
function uocat_ordenes() { return array('' => 'Más nuevas', 'populares' => 'Más populares', 'descuento' => 'Mayor descuento', 'precio' => 'Precio más bajo'); }
function uocat_orden() { $o = isset($_GET['orden']) && is_string($_GET['orden']) ? sanitize_key($_GET['orden']) : ''; return isset(uocat_ordenes()[$o]) ? $o : ''; }
function uocat_pag() { return !get_option('uocat_off') && !get_option('uocat_pag_off') && is_category(); }

add_filter('rh_category_args_query', function ($a) { if (uocat_pag() && uocat_orden() !== '') { $a['uocat_orden'] = uocat_orden(); $a['ignore_sticky_posts'] = true; } return $a; });
add_filter('posts_clauses', function ($c, $q) {
    $o = $q->get('uocat_orden'); if (!$o) { return $c; } global $wpdb; $p = $wpdb->posts; $m = $wpdb->postmeta;
    $c['where'] .= " AND NOT EXISTS (SELECT 1 FROM $m ux WHERE ux.post_id=$p.ID AND ux.meta_key='re_post_expired' AND ux.meta_value='1')";
    if ($o === 'populares') { $r = uocat_num(); $i = array_map('intval', array_slice(array_keys($r['o']), 0, 400)); if ($i) { $l = implode(',', $i); $c['orderby'] = "FIELD($p.ID,$l)=0, FIELD($p.ID,$l), $p.post_date DESC"; } return $c; }
    /* precio como número; si no se entiende, no entra en estos dos órdenes. Primero lo de los últimos 30 días */
    $num = function ($k) { return "CAST(REPLACE(REPLACE(REPLACE($k.meta_value,'\$',''),',',''),' ','') AS DECIMAL(12,2))"; }; $n = $num('up'); $v = $num('uv'); $re = "$p.post_date>=NOW()-INTERVAL 30 DAY DESC";
    $c['join'] .= " JOIN $m up ON up.post_id=$p.ID AND up.meta_key='rehub_offer_product_price'"; $c['where'] .= " AND $n>0"; $c['groupby'] = "$p.ID";
    if ($o === 'precio') { $c['orderby'] = "$re, $n ASC, $p.post_date DESC"; }
    else { $c['join'] .= " JOIN $m uv ON uv.post_id=$p.ID AND uv.meta_key='rehub_offer_product_price_old'"; $c['where'] .= " AND $v>$n"; $c['orderby'] = "$re, 1-$n/$v DESC, $p.post_date DESC"; }
    return $c;
}, 20, 2);
add_filter('wpseo_robots', function ($r) { return uocat_pag() && isset($_GET['orden']) ? 'noindex, follow' : $r; }, 99);

add_action('rh_after_category_args_query', function () {
    if (!uocat_pag()) { return; } $t = get_queried_object(); if (!$t || empty($t->term_id)) { return; }
    $r = uocat_num(); $ma = $t->parent ? get_term($t->parent, 'category') : $t; $h = array(); $or = uocat_orden(); $ba = get_term_link($t); if (is_wp_error($ba) || is_wp_error($ma)) { return; }
    foreach ((array) get_terms(array('taxonomy' => 'category', 'parent' => $ma->term_id, 'hide_empty' => false)) as $q) { if (($r['v'][$q->term_id] ?? 0) > 0) { $h[] = $q; } }
    usort($h, function ($a, $b) use ($r) { return ($r['p'][$b->term_id] ?? 0) <=> ($r['p'][$a->term_id] ?? 0) ?: ($r['v'][$b->term_id] ?? 0) <=> ($r['v'][$a->term_id] ?? 0); });
    $ic = function ($s) use ($ma) { return uocat_ic($s, 32) ?: (uocat_ic($ma->slug, 32) ?: uocat_ic('otros', 32)); }; $e = 'esc_html';
    echo '<div id="uocat">';
    if ($h) {
        echo '<nav class="uk" aria-label="Secciones de ' . esc_attr(uocat_nom($ma)) . '"><a href="' . esc_url(get_term_link($ma)) . '"' . ($t->term_id === $ma->term_id ? ' aria-current="page"' : '') . '><i>' . $ic($ma->slug) . '</i>Todo</a>';
        foreach ($h as $q) { echo '<a href="' . esc_url(get_term_link($q)) . '"' . ($t->term_id === $q->term_id ? ' aria-current="page"' : '') . '><i>' . $ic($q->slug) . '</i>' . $e(uocat_nom($q)) . '</a>'; } echo '</nav>';
    }
    if ($or === '' && !is_paged()) { /* lo más popular: solo si hay al menos 4 ofertas vigentes que abrieron 2 personas o más */
        $l = array(); foreach (array_slice(array_keys($r['o']), 0, 400) as $i) { if (count($l) >= 10) { break; } if (!has_term(array_merge(array($t->term_id), array_map('intval', (array) get_term_children($t->term_id, 'category'))), 'category', $i) || get_post_status($i) !== 'publish' || get_post_meta($i, 're_post_expired', true) === '1') { continue; } $im = get_the_post_thumbnail_url($i, 'medium'); $pr = (float) preg_replace('/[^\d.]/', '', (string) get_post_meta($i, 'rehub_offer_product_price', true)); if (!$im || $pr <= 0) { continue; } $l[] = array($i, $im, $pr); }
        if (count($l) >= 4) { echo '<div class="uh"><h2>Lo más popular</h2><a href="' . esc_url(add_query_arg('orden', 'populares', $ba)) . '" rel="nofollow">Ver más</a></div><div class="up' . (($fu = function_exists('uofic_on') && uofic_on()) ? ' uofg uofr' : '') . '">'; foreach ($l as $q) { if ($fu) { echo uofic_post($q[0]); continue; } echo '<a href="' . esc_url(get_permalink($q[0])) . '"><img loading="lazy" src="' . esc_url($q[1]) . '" alt="" width="120" height="120"><b>$' . number_format($q[2], floor($q[2]) == $q[2] ? 0 : 2) . '</b><span>' . $e(html_entity_decode(get_the_title($q[0]), ENT_QUOTES, 'UTF-8')) . '</span></a>'; } echo '</div>'; }
    }
    echo '<div class="uo2" role="group" aria-label="Ordenar por"><span>Ordenar por</span>'; foreach (uocat_ordenes() as $k => $n) { echo '<a href="' . esc_url($k === '' ? $ba : add_query_arg('orden', $k, $ba)) . '"' . ($k === '' ? '' : ' rel="nofollow"') . ($or === $k ? ' aria-current="true"' : '') . '>' . $n . '</a>'; } echo '</div></div>';
});
add_action('wp_head', function () {
    if (!uocat_pag()) { return; } ?>
<style>.main-side>.wpsm-cat-title,.main-side>.wpsm-cat-title *{overflow:visible!important;line-height:1.22!important}#uocat{order:0;margin:0 0 18px;color:#12234A;min-width:0}#uocat a{color:#12234A!important;text-decoration:none}#uocat i{font-style:normal}#uocat .uk,#uocat .up,#uocat .uo2{display:flex;overflow-x:auto;scrollbar-width:none;-webkit-overflow-scrolling:touch}#uocat .uk::-webkit-scrollbar,#uocat .up::-webkit-scrollbar,#uocat .uo2::-webkit-scrollbar{display:none}#uocat .uk{gap:6px;padding:4px 0 16px;scroll-padding:0 40px}#uocat .uk a{flex:0 0 88px;display:flex;flex-direction:column;align-items:center;gap:8px;font-size:12.5px;line-height:1.22;font-weight:500;text-align:center;hyphens:auto;overflow-wrap:break-word}#uocat .uk i{width:64px;height:64px;border-radius:50%;display:grid;place-items:center;background:#FCFCFE;box-shadow:0 1px 2px rgba(24,40,84,.05),0 6px 16px rgba(24,40,84,.07)}#uocat .uk a[aria-current]{font-weight:700}#uocat .uk a[aria-current] i{box-shadow:0 0 0 2.5px #12234A}#uocat .uh{display:flex;justify-content:space-between;align-items:center;margin:4px 0 10px}#uocat .uh h2{font-size:21px!important;line-height:1.2!important;margin:0!important;color:#12234A!important;letter-spacing:-.02em}#uocat .uh a{color:#2A56C6!important;font-size:15px;font-weight:500;padding:10px 0}#uocat .up{gap:12px;padding:2px 2px 20px}#uocat .up:not(.uofg) a{flex:0 0 142px;background:#FCFCFE;border-radius:18px;padding:10px;box-shadow:0 1px 2px rgba(24,40,84,.05),0 6px 16px rgba(24,40,84,.07);font-size:13px;line-height:1.3}#uocat .up:not(.uofg) img{width:100%;height:118px;object-fit:contain;background:#fff;border-radius:12px;margin:0 0 8px;display:block}#uocat .up:not(.uofg) b{display:block;font-size:17px;font-weight:700!important}#uocat .up:not(.uofg) span{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-top:3px}#uocat .uo2{gap:8px;align-items:center;padding:3px 2px 6px}#uocat .uo2 span{flex:none;font-size:14px;color:#5C6883;margin-right:2px}#uocat .uo2 a{flex:none;display:flex;align-items:center;height:42px;padding:0 16px;border-radius:21px;background:#FCFCFE;box-shadow:0 1px 2px rgba(24,40,84,.05),0 4px 12px rgba(24,40,84,.06);font-size:15px;font-weight:500}#uocat .uo2 a[aria-current]{background:#12234A;color:#fff!important}#uocat a:focus-visible{outline:3px solid #3D6BE5;outline-offset:2px}.main-side.uoc{opacity:.45;pointer-events:none}.main-side{min-width:0}@media(prefers-reduced-motion:no-preference){.main-side{transition:opacity .15s}}@media(max-width:767px){#uocat .uk,#uocat .up,#uocat .uo2{margin-right:-16px;padding-right:16px}#uocat .uo2{position:relative}}</style>
<?php });
add_action('wp_footer', function () {
    if (!uocat_pag()) { return; } ?>
<script>(function(){if(!window.fetch||!window.DOMParser)return;var S=document.querySelector('.main-side');if(!S||!document.getElementById('uocat'))return;var n=0;
function centra(){var a=S.querySelector('.uk a[aria-current]'),k=a&&a.parentNode;if(k)k.scrollLeft=a.offsetLeft-k.offsetLeft-k.clientWidth/2+a.clientWidth/2;var b=S.querySelector('.uo2 a[aria-current]');if(b)b.parentNode.scrollLeft=b.offsetLeft-b.parentNode.offsetLeft-90}
function va(u,emp){var m=++n;S.classList.add('uoc');S.setAttribute('aria-busy','true');fetch(u,{credentials:'same-origin'}).then(function(r){if(!r.ok)throw 0;return r.text()}).then(function(t){if(m!==n)return;var d=new DOMParser().parseFromString(t,'text/html'),X=d.querySelector('.main-side');if(!X||!X.querySelector('#uocat'))throw 0;
X.querySelectorAll('script').forEach(function(s){s.remove()});X.querySelectorAll('img[data-src]').forEach(function(i){i.src=i.getAttribute('data-src');i.removeAttribute('data-src')});var y=scrollY;S.innerHTML=X.innerHTML;document.title=d.title;if(emp)history.pushState({uocat:1},'',u);centra();var q=S.getBoundingClientRect().top+scrollY;if(y>q)scrollTo(0,Math.max(0,q-110));S.classList.remove('uoc');S.removeAttribute('aria-busy')}).catch(function(){location.href=u})}
S.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('#uocat .uk a,#uocat .uo2 a,#uocat .uh a');if(!a||e.defaultPrevented||e.button||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;e.preventDefault();if(a.href!==location.href)va(a.href,1)});
history.replaceState({uocat:1},'');addEventListener('popstate',function(e){if(e.state&&e.state.uocat)va(location.href,0)});centra()})();</script>
<?php });
}
