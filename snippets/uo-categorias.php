/**
 * UO-CATEGORIAS v1.0 (27 dic 2026) · iconos propios de las categorías: línea azul marino con un toque amarillo, como el menú de abajo
 * Los pinta 837 (portada y Explorar). Si falta uno, 837 muestra la imagen de siempre. Apagar: uocat_off=1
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
    return $d;
}
function uocat_svg($p, $z = 36) { return '<svg aria-hidden="true" width="' . (int) $z . '" height="' . (int) $z . '" viewBox="0 0 24 24" fill="none" stroke="#12234A" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg>'; }
/* $s: slug o dirección de la categoría */
function uocat_ic($s, $z = 36) {
    if (get_option('uocat_off')) { return ''; } $s = basename(untrailingslashit((string) strtok((string) $s, '?'))); $d = uocat_dibujos();
    return isset($d[$s]) ? uocat_svg($d[$s], $z) : '';
}
}
