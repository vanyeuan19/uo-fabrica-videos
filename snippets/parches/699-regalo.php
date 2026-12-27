        $nn = uonav_nombre(uonav_texto_base($id)) ?: array('detalle', 'm');
        $fr = array(
            '🎄 ¡Mira {este} {sust}! Aprovecha para regalar{los} esta Navidad 🎁',
            '🎁 ¿Ya tienes el regalo? Mira {este} {sust} para esta Navidad 🎄',
            '🎅 Mira {este} {sust}: aprovecha el precio para regalar{los} esta Navidad 🎁',
            '🎄 {Este} {sust} {puede} ser el regalo perfecto para esta Navidad 🎁',
            '✨ Mira {este} {sust} para quedar bien en el intercambio o en Nochebuena 🎄',
            '🎁 Ojo con {este} {sust}: regalo seguro para esta Navidad 🎅',
            '🎄 ¿Buscas qué regalar? Mira {este} {sust} 🎁',
            '🎅 Tacha uno de tu lista de regalos: mira {este} {sust} 🎄',
            '🎄 Para el intercambio, la familia o para ti: mira {este} {sust} 🎁',
        );
        $arriba = uonav_frase($fr[array_rand($fr)], $nn);
