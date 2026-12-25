# Historias largas en dibujo plano (24 dic 2026)
Pedido de Sergio: historias reales de 2 a 3 minutos, tipo documental, con dibujo sencillo. Primera: 801, el microondas. Todo hecho por código, gratis y sin tarjeta gráfica.
- **`motor.py`**: lienzo, personajes con articulaciones (`gente`), luz única (`sombra`, `haz`, `halo`), objetos (tubo, microondas, palomitas…). La escena se pinta con colores normales y luego se apaga todo menos una luz.
- **`guion<id>.py`**: frases en orden (`F`), pausas (`PAUSA`) y cifras en pantalla (`LETRA`: la voz dice «mil novecientos cuarenta y cinco», la letra pone 1945).
- **`escenas<id>.py`**: una función por escena y la lista `SC` con sus frases y el punto de luz donde se cierra y se abre el cambio.
- **`tiempos.py <id> [sin]`**: saca el tiempo de cada palabra. Con `sin` inventa tiempos para dibujar antes de tener la voz.
- **`video.py <id> hoja todas`**: cuadros de revisión en `/tmp/plano`. **`sonido.py`**: música y efectos propios. **`dospartes.py`**: dos reels de menos de 90 s para Facebook.

## Pasos
1. Datos comprobados en 2 fuentes serias. Lo que sea leyenda se cuenta como leyenda («cuentan que…»). Sin frases inventadas entre comillas de personas reales; siempre el aviso «Recreación». Nada de famosos vivos.
2. Pregunta al principio que se responde al final. Cambio de lugar cada 5 a 12 s. El producto aparece solo cuando la historia llega a él; desde ahí dice «Publicidad».
3. `reparto<id>.json` con la voz repartida en varios trabajos (`chema1`, `chema2`… con `"banco":"chema"`), `plano/pedido-voz.txt` = `reparto<id> qwen` y push: deja las voces. Después, el id en `plano/pedido-tiempos.txt` y push: deja `tiempos<id>.json`.
4. Revisar cuadros, escribir el id en `plano/pedido.txt` y push: deja `salida-3d/<id>.mp4`, `-1`, `-2` y `-voz.json`. No publica nada.
5. Comparar `-voz.json` con el guion y mirar una hoja del video terminado.

## Fuentes de 801
- IEEE Spectrum, «A Brief History of the Microwave Oven»: Reader's Digest 1958 habla de una barra de cacahuate; Osepchuk (Raytheon, 1984) llama leyenda al hallazgo por accidente; huevo, palomitas; 1955 y 1967.
- American Physical Society, «First patent for microwave» (oct 2015): infancia, marina, dulce, huevo, patente del 8 de octubre de 1945, tamaño y peso, premio de 2 dólares.
- HISTORY, «Microwave oven invention»: palomitas, casi seis pies y 750 libras, agua, hospitales, Tappan 1955, Amana 1967, 2 dólares.
- Lemelson-MIT, «Percy Spencer»: dejó la escuela a los 12, estudiaba en sus guardias, fabricación en serie del magnetrón, patente.
- Las fuentes no coinciden en: año del primer aparato (1946 o 1947) y precio (3,000 o 5,000 dólares). Por eso el video dice «miles de dólares» y no da el año.

## Cierre y volumen (Sergio, 24 dic 22:19)
- Todo video termina con la escena `cierre`: qué somos, qué hacemos y «Únete gratis en ultraofertas.mx/canales», hablado (voces fijas en `../voces/cierre/`) y en pantalla. Las dos partes de Facebook también lo llevan.
- Volumen para teléfono: -12 LUFS y pico de -1.5 dBTP, voz por encima de la música (`sonido.py` lo deja así).
