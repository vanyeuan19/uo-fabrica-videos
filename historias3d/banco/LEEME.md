# Banco de voces UltraOfertas
Voces propias, inventadas con palabras (Qwen3-TTS VoiceDesign, licencia Apache 2.0). Sin costo y sin imitar a nadie.
- `lista.json`: qué voces queremos. Para agregar una: id (minúsculas y números), nombre, grupo, tipo (nina, nino, mujer, hombre, libre), es, que (descripción en inglés de una persona concreta), muestra (lo que diría en su casa, con preguntas y exclamaciones, 100 a 150 letras). Push y se crea sola.
- `indice.json`: las que ya están, con tono, viveza y la voz a la que más se parecen. `oir/<id>.mp3`: muestra.
- Para usarla en un video: `"banco":"<id>"` en el personaje del reparto, igual que luz y chema.
- Si una no gusta: borra su wav de `voces/_banco`, cambia `que` o pon `"semilla": 50` y haz push; sale otra.
- No tocar luz, chema ni narradora: Sergio ya las aprobó.
- La voz de cada video la elige Claude, no Sergio: reglas en `../GUIA.md`, «Qué voz lleva cada video».
