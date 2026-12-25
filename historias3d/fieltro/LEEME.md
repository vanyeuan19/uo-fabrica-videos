# Muñecos de fieltro (Blender, gratis, sin tarjeta gráfica)
Pedido de Sergio (24 dic 2026): arreglar los personajes (ropa, pelo, que hablen) y usar Blender si es mejor. Es mejor que Humanoit para nuestros cortos.
- `muneco.py`: arma cualquier personaje. `REPARTO` tiene a luz, chema, melchor, gaspar y baltasar con cara y ropa fijas: no cambiarlas entre videos. Sus voces están en `../voces/_banco/`.
- La boca se abre con el volumen de cada voz; parpadean, mueven cabeza, cejas, codos y manos.
- `foto.py luz,chema salida.jpg [pelusa] [distancia] [escala%]`: foto de revisión.
- `escena602.py salida f0 f1 [paso] [escala%] [muestras]`: escena de ejemplo a 12 posturas por segundo. `tiempos602.json` manda en voces y tomas. `acabado602.py` pone resplandor, letras, música y efectos.
- Render completo: escribir `602 75 28` en `pedido.txt` y push (workflow `fieltro.yml`, 20 partes). Deja `../../salida-3d/602.mp4`. No publica nada.
- Detalle aprendido: nada de fibras donde van boca y ojos; fibra corta en cara y manos; luz de luna fría antes y cálida al encender.
