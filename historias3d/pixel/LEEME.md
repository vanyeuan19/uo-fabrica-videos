# Videos de píxeles (motor propio)
Pedido de Sergio (24 dic 2026, voz): videos «estilo Pixelania» para promocionar las redes y canales, y la misma plantilla para videojuegos y cartas. De la referencia solo se toma la idea (píxeles, animado, pasos en un teléfono). Nada de su personaje, textos, logo ni escenas; nada de Pokémon, consolas, marcas ni portadas: criaturas y objetos inventados.
- `motor.py`: lienzo de 216×384 ampliado ×5 (1080×1920, 30 fps). Luz y el abuelo Chema (caminan, parpadean, hablan, lloran, brincan), Colibrí de rayo y Ajolote de fuego, cartas, sobre, teléfono, control, cargador, robot, caja de diálogo con retrato, transiciones, confeti, rayos.
- `escenario.py`: calle de tianguis de noche, aparador con cortina, sala con tele, arena de duelo y marcadores.
- `sonido8.py`: música y efectos de 8 bits hechos por código, y la mezcla con las voces.
- `video701.py a|b salida.mp4` arma el video; `video701.py a|b hoja.png 1,2,3` da una hoja de revisión en esos segundos. Los tiempos salen solos de la duración de `../voces/701/*.wav`.
- Para otro video: copiar `video701.py`, cambiar `LIN` (orden y pausas), textos en un `reparto<id>.json` y las escenas de `cuadro(t)`. Se arma en unos minutos, sin GitHub.
- Voces: `banco` luz y chema (a Sergio le parecieron perfectas).
- Nada importante debajo de y=324 del lienzo (1620 del video). Con producto de afiliado va «Publicidad»; para canales propios no.
- Fuentes: Press Start 2P (`consola.ttf`) y Pixelify Sans (`dialogo.ttf`), licencia SIL OFL 1.1.
- `cierre(t, t0, a, b, abuelo)` en `video701.py`: final reutilizable (qué somos + únete), lo dice Luz o el abuelo. `producto()` es la tarjeta del producto con su código.
- `video703.py`: fórmula de tutorial que le gustó a Sergio (28 dic 2026): problema en grande, 3 pasos numerados con ventana y cursor, avisos que llegan, marcador de nivel y un solo botón. Personaje propio Mar (`mar()`), etiquetas con patitas (`ofertin()`), pueblo de día (`mundo()`). Para otro tema: copiar, cambiar `TXT`, las páginas `pag_*` y los momentos; medir `COR` con silencedetect.
