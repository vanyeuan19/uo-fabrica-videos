        $n = uonav_nombre(uonav_texto_base($id));
        $fr = $n ? array(
            '👀 Miren {este} {sust} que me encontré, échenle un ojo 👇',
            '💬 Oigan, ¿ya vieron {este} {sust}? Vale la pena revisar{los} 👇',
            '🙌 Les comparto {este} {sust}, por si andaban buscando {uno} 👇',
            '👀 Échenle un ojo a {este} {sust}, a mí me {llamo} la atención 👇',
            '💡 Por si les sirve: miren {este} {sust} 👇',
            '😮 Miren nada más {este} {sust}, ¡chéquen{los}! 👇',
            '👉 {Este} {sust} me {gusto} para compartírse{los}, denle una mirada 👇',
            '🛍️ Si andaban pensando en {un} {sust}, miren {este} 👇',
            '🤩 Me topé con {este} {sust} y se {los} tenía que compartir 👇',
            '👀 ¿Qué les {parece} {este} {sust}? Ahí se {los} dejo 👇',
        ) : array(
            '👀 Miren lo que me encontré, échenle un ojo 👇',
            '💬 Oigan, ¿ya vieron esto? Vale la pena revisarlo 👇',
            '🙌 Les comparto esto, por si lo andaban buscando 👇',
            '💡 Por si les sirve, échenle un ojo 👇',
            '👉 Esto me gustó para compartírselos, denle una mirada 👇',
            '👀 ¿Qué les parece? Ahí se los dejo 👇',
        );
        $t = $fr[array_rand($fr)]; if ($n) { $t = uonav_frase($t, $n); }
