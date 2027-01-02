# Historias 3D: cómo hacer un episodio nuevo

Videos verticales 1080×1920, 30–50 s, muñequitos 3D (three.js), una historia REAL y curiosa ligada a un producto que hoy está en oferta. Sergio aprobó este estilo el 24 dic 2026 y pidió varios al día en todas las redes.

Antes de empezar lee también `ESTILO.md`: lo que Sergio quiere que tomemos de los videos que le gustan.

## Reglas que no se rompen
- Datos reales, comprobados en al menos 2 fuentes serias. Si las fuentes difieren, usa «casi», «unos», «una de las primeras».
- Siempre dice «Publicidad» en pantalla y en los textos. Nada de precios, descuentos, «vendidos», «envío gratis» ni meses sin intereses.
- Nada de personajes, logos, marcas dibujadas, música ni imágenes de otros. Todo se dibuja desde cero. La marca del producto no se dibuja.
- Personas históricas: caricatura genérica, sin inventarles frases dañinas. Nada de política, guerra, tragedias, religión, alcohol, tabaco, armas ni salud.
- Producto: de `ofertas.json` (ofertas vivas), que sirva en México y pegue con la historia. Nada de /tienda/, Mi Árbol, colaboraciones ni sorteos.
- No repetir tema: ver los `ep*.js` y `estado.json`. No tocar otros archivos del repositorio.
- Un video que no pase la revisión NO se publica. Mejor uno bueno que dos regulares.

## El producto va DENTRO de la historia (Sergio, 24 dic 2026, 14:12)
«De alguna forma metas productos que se metan en el video de forma natural… no forzado como publicidad».
- Un personaje lo USA porque le hace falta en la escena (se le acaba la pila, está oscuro, tiene frío, cocina), en un momento que ya importaba. Si al quitarlo la historia queda igual, está pegado con calzador: cambia la escena.
- Se ve de 2 a 4 segundos, ya en uso. Nadie lo nombra como anuncio, nadie dice «compra», no hay cierre de venta ni marca dibujada.
- La voz no habla del producto más de una frase corta. En los textos, el enlace va al final, en una línea sencilla.
- Se conserva la palabra «Publicidad», chica y discreta, porque el enlace da comisión.

## Fórmula «récord extremo» (del video del frío, 24 dic 2026)
A Sergio le gustó cómo jaló el 501 en TikTok: 1,295 vistas y 54 me gusta en 10 h, contra 108 y 4 del 502 (cafetera) en sus primeras 4 h. **Ojo, son dos videos y de distinta edad:** el 501 llevaba unas 76 vistas en sus primeras 3 h y despegó en la cuarta. En Facebook e Instagram el 502 va igual o mejor. Es una pista, no una prueba.
De cada dos episodios diarios, **uno** sigue esta fórmula y el otro sigue siendo invento o historia, para poder comparar:
1. **Segundo 0: el lugar, enorme y en movimiento** (planeta, volcán, fosa, cueva). Título en forma de pregunta: «¿EL LUGAR MÁS FRÍO?». El 502 abría con cuadros grises que tardan 5 s en entenderse: no repetir eso.
2. **Antes del segundo 4, una sorpresa que corrige lo que todos creen:** «no es el Polo Sur».
3. **Un número que crece en pantalla** (termómetro, profundímetro, decibeles).
4. **Comparación que cualquiera imagina:** «más frío que Marte».
5. **Un segundo secreto a la mitad:** el lago escondido bajo el hielo.
6. **Del extremo a la casa:** alguien normal, con humor, usa el producto porque le hace falta ahí.
7. **Pregunta de reto:** «¿Aguantarías una noche?» con 1 y 2.
La mayoría se va en el primer segundo y solo 4 % termina: gasta el mayor cuidado en el arranque y prefiere 30 a 38 s sobre 45.

**Lista grande y al día de temas (28 dic 2026): `TEMAS-RECORDS.md`.** Úsala primero; de la tabla de abajo ya se hicieron todos menos Krakatoa, que queda fuera.

### Temas listos (revisar la segunda fuente al hacerlos)
| Tema y título | Dato comprobado | Fuente | Producto natural |
|---|---|---|---|
| ¿LA CUEVA MÁS BRUTAL? Naica, Chihuahua | Hasta 58 °C y 90 a 99 % de humedad; cristales de 11.4 m; sin equipo se aguantan unos 10 min; inundada desde 2015 | en.wikipedia.org/wiki/Cave_of_the_Crystals; buscar segunda en nationalgeographic.com | Ventilador o termo |
| ¿EL RAYO MÁS LARGO? | 829 km (±8), 22 oct 2017, de Texas a cerca de Kansas City; otro duró 17.1 s | wmo.int (récord certificado) | Batería portátil o lámpara recargable |
| ¿EL LUGAR MÁS SILENCIOSO? | −24.9 dB, cámara de Orfield, Minneapolis, 2021 (el de Microsoft ya no es el récord) | guinnessworldrecords.com «Quietest place» | Audífonos con cancelación de ruido |
| ¿EL RUIDO QUE CRUZÓ EL MAR? Krakatoa, 1883 | Se oyó a 4,653 km, como cañones lejanos. Hubo tsunami y muertos: contar solo el sonido, con respeto, o dejarlo fuera | guinnessworldrecords.com (74129) | Bocina |
| ¿EL FONDO DEL MAR? Abismo Challenger | Unos 10,935 m; presión de más de 1,000 veces la de la superficie; el Everest cabría y le sobraría más de 1.6 km de agua; llegaron en 1960 | rmg.co.uk (Challenger Deep) | Linterna o reloj resistente al agua |

## Banner de Mercado Libre en Facebook (24 dic 2026)
Si la oferta es de Mercado Libre con enlace de afiliado (meli.la), la PC de Sergio sube el reel a Facebook con el banner del producto (snippet UO-REELFB, repartidor 1.9). Si la PC está apagada, sale como siempre, sin banner. A igualdad de historia, prefiere un producto de Mercado Libre; nunca fuerces la historia por el banner. El producto debe verse en el video y el reel durar más de 10 s (reglas de Facebook).

## Pasos
1. `git pull`. Elige tema, busca las fuentes y elige la oferta en `ofertas.json`. El id es el siguiente libre (501–899).
2. Voz: agrega `"voces":{"<id>":{"voz":"Fenrir|Kore","texto":"…"}}` a `cola.json` (alterna las voces; 75–100 palabras; los números van con letra; termina con una pregunta y «Uno: … Dos: …»). Haz push. En unos 5–10 min el sitio deja `voces/<id>.wav` y lo apunta en `estado.json`.
3. Tiempos: `ffmpeg -i voces/<id>.wav -af silencedetect=noise=-34dB:d=0.13 -f null -` y reparte las frases entre los silencios.
4. Escribe `ep<id>.js` con las piezas de `motor.js` (modelos: `ep503.js`, `ep504.js`; más piezas en `../videos3d/`) y `ep<id>.json` = `{"D":segundos,"poster":t,"fx":[…]}` (efectos en `sonido.py`). D = fin de la voz + unos 3.5 s para la tarjeta final.
   - Primeros 2 s: algo grande, raro y en movimiento, con título. Un plano nuevo cada 3–5 s. Título arriba (y≈290–330), subtítulos en y≈1395, tarjeta final con `cierre()`. Nada importante debajo de y=1620.
   - Cámara: con fov 42 se ve de ancho ±0,216 × distancia. Que nadie quede cortado.
5. Fotos: `npm i --no-save --prefix . three@0.170.0`, `pip install playwright numpy pillow`, y `python3 hoja.py <id> t1 t2 …` (una por toma). MÍRALAS: nada cortado, encimado, atravesado ni ilegible. Corrige y repite.
6. Render: escribe los ids en `pedido.txt` y haz push. En unos 6–10 min GitHub deja `../salida-3d/<id>.mp4`, `<id>-hoja.jpg`, `<id>-historia.jpg` y `<id>-voz.json`.
7. Revisión: mira la hoja y la imagen de historia; compara `<id>-voz.json` con el guion (que no falten ni sobren frases); dura lo que dice D y pesa menos de 19.8 MB.
8. Textos: `../assets/campana/s<id>.json` (modelo: `s503.json`) con t (hora de Cancún), tg, wa, fb, ig, th (≤495), tt, yt_titulo (≤95), oferta (id del post). Enlace solo en tg, wa y fb; en ig, th y tt va el código ULTRA.
9. `python3 publicar.py <id>` y push (también crea `<id>-wa.mp4`, la copia de menos de 10 MB que necesita WhatsApp; súbela). El sitio lo programa solo y lo apunta en `estado.json` (`pub.<id>.ok`). Si dice err, corrige.

## Horarios
Dos al día: 14:30 y 17:30 (hora de Cancún). Si ya hay algo de la serie a esa hora, pasa al día siguiente libre.

## Redes
A la hora el sitio publica en Telegram, Facebook (reel), Instagram (reel e historia), Threads, WhatsApp (con la PC), y por Buffer en TikTok y los dos canales de YouTube. Resultado por red en `estado.json` → `redes`.

## Voces sin cupo (24 dic 2026, segunda receta)
Sergio: sin depender de cupos ni planes de pago, una misma voz por personaje en todo el video, y que suene natural como las de Gemini.
- Motor: Qwen3-TTS (modelo abierto, Apache 2.0) en GitHub Actions. Unos 20 a 50 min por reparto, un trabajo por personaje.
- **Qué la hace natural:** que suba y baje. Se mide en semitonos: las de Gemini que le gustan andan en 5.6 a 7.0; la primera narradora, que sonó robótica, en 1.7. La toma copia a su voz de referencia, así que la `muestra` debe ser expresiva: preguntas, exclamaciones, pausas. `casting.py` diseña 8 referencias, saca 4 a 6 tomas por frase y se queda con la más viva que se entienda bien. La nota UTMOS sola NO sirve para elegir.
- **Uso:** `reparto<id>.json` con personajes (`voz` en inglés, `muestra`, `viveza` 4.5 a 5.5, `frases`), su nombre sin .json en `pedido-voces.txt` y push. Quedan en `voces/<id>/<nn>.wav`.
- **Banco de voces** en `voces/_banco/`: narradora, melchor, gaspar, baltasar, chema y luz. Con `"banco":"narradora"` en el personaje se usa esa voz sin diseñar otra (y tarda menos).
- **Si Gemini no tiene cupo** (estado.json dice err en la voz), no esperes: haz el episodio completo con el banco. NUNCA mezcles voces de Gemini y libres en un mismo video.
- Revisa siempre: transcripción completa, y tono parecido entre las frases de un mismo personaje.

## Narradora nueva y voz propia en todas las fábricas (24 dic 2026, noche)
- Sergio, del reel 602: la voz de la niña (`luz`) y la del abuelo (`chema`) están «muy perfectas»: no tocarlas. La narradora no le sonó natural. Quiere que TODAS las voces de todo lo que publicamos suenen naturales.
- **Narradora nueva** en `_banco/narradora.wav`: una mujer de unos 30 años que platica con una amiga. La anterior quedó en `narradora_vieja`, no usarla. Falta que Sergio la oiga.
- **Lección:** a la voz se le describe una persona concreta en una plática normal, no una locutora ni una cuentacuentos («susurros, asombro» sonaba actuado). La muestra es algo que diría en su cocina. Preguntas con signos completos en vez de puntos suspensivos.
- **Dentro de un reparto**, los personajes comparten el nombre de archivo `<nn>.wav`: usar números distintos por personaje.
- **Historias 3D:** si Gemini falla 4 veces (unos 20 min), el flujo `voz-historia.yml` hace la voz con la narradora y deja `voces/<id>.wav` solo, en unos 25 a 40 min. No hay que hacer nada: esperar el archivo.
- **Reels de ofertas, duelo, top, calculadora y largos cortos:** si Gemini no da voz, `clip-v4.yml` usa `v4/voz_libre.py` antes que Microsoft. Todo o nada: nunca dos voces en un video.

## Cierre obligatorio: qué somos y la invitación (Sergio, 24 dic 2026, 22:19)
«Siempre, en todos los videos, hay que invitar a que se unan a nuestros canales… decirles qué somos, qué hacemos en nuestra comunidad» y mandar a **ultraofertas.mx/canales**. Vale para historias 3D, fieltro, píxeles y largos.
- Va al final, después de la pregunta o la sorpresa. Dura de 5 a 8 s: una frase A (qué somos) y una B (invitación), habladas, con la dirección en pantalla todo ese rato.
- Lo dice un personaje de la historia o la misma voz que narró. Nunca otra voz pegada.
- Alterna: no repitas la misma frase A en dos videos seguidos. Se puede adaptar a la historia, sin perder qué somos + gratis + la dirección.

| Clave | Frase A: qué somos |
|---|---|
| 11 | Somos UltraOfertas: buscamos ofertas y te avisamos gratis. |
| 12 | Somos UltraOfertas, la comunidad que comparte ofertas y cupones. |
| 13 | En UltraOfertas buscamos ofertas todos los días, y las compartimos gratis. |

| Clave | Frase B: invitación |
|---|---|
| 21 | ¡Únete gratis a nuestros canales! (con la dirección en pantalla) |
| 22 | Únete en ultraofertas punto eme equis, diagonal, canales. |

- Audio ya hecho en `voces/cierre/`: `l` = Luz, `c` = Chema, `n` = narradora, más la clave (ejemplo: `c12.wav` y `c22.wav`). Textos en `repartocierre.json`. Si la voz del episodio es de Gemini, escribe el cierre al final de su guion.
- **No decir nada falso:** ni «revisamos cada oferta a mano», ni «las mejores ofertas de México», ni cuántos somos, ni «antes que nadie».
- La dirección en pantalla va escrita «ultraofertas.mx/canales», por encima de y=1620.

## Volumen (Sergio, 24 dic 2026: «está muy bajo» con el teléfono al máximo)
- Meta: -11.5 LUFS integrado y pico real de -1.5 dBTP como máximo. La voz manda: la música baja cuando alguien habla.
- No basta el número total: mide también con filtro de bocina de teléfono, en mono (`highpass=f=450:p=2,highpass=f=450,lowpass=f=7000`). La voz necesita presencia entre 2 y 4 kHz y pocos graves; ahí debe quedar cerca de -17 LUFS (los que Sergio oyó bajos estaban en -19.5).
- `pixel/sonido8.py` (`voz` y `guarda`) ya lo hace y sirve de modelo.

## Si hay producto, que se entienda
Al final, o al resolverse la escena, 2 a 4 s con el producto dibujado sin marca, qué es, para qué sirve y «Código ULTRA-… en ultraofertas.mx». Sin precio ni urgencia. Con «Publicidad».

## Último paso de todos los videos (24 dic 2026)
Si el video no trae ya la invitación hablada: `python3 ../v4/final.py ../salida-3d/<id>.mp4` ANTES de `publicar.py`. Sube el volumen a -12 LUFS y agrega 3 s de tarjeta con ultraofertas.mx/canales. Si ya la trae, agrega la palabra `sintarjeta` como tercer argumento (entrada, salida, sintarjeta). Los reels diarios de ofertas lo hacen solos en `clip-v4.yml`.

## Videos que no son historias 3D (píxeles, plano, fieltro): cómo se programan (25 dic 2026)
- Id entre 501 y 899: `salida-3d/<id>.mp4` (≤19.8 MB), `<id>-historia.jpg` (`portada.py <video> <segundo> <salida> [pastilla] [solida] [publicidad] ["título|título"]`), `assets/campana/s<id>.json` y luego `publicar.py <id>`. `oferta: 0` = video propio sin producto (sin «Publicidad»).
- Facebook no acepta reels de más de 90 s: los largos van en partes. 801 es la historia completa (todas las redes menos Facebook); 802 y 803 son sus dos partes y solo salen en Facebook (las demás redes quedan marcadas «no aplica» en el estado de la campaña).
- YouTube (Buffer) solo admite 1 video al día por canal: ese día se lo lleva el que sale primero. Ya apartados: 701 (26 dic 12:00), 702 (27 dic 10:30), 801 (30 dic 12:30), 602 (2 ene 11:00). No programes una historia antes de esas horas esos días.

## Videos de producto con clips de Muse (26 dic 2026)
Reparto del trabajo: **Muse** hace los clips, **DeepSeek** los diálogos y títulos, **Codex** los guiones de historias, **Claude** revisa, arma con voz y programa. Ids 851 en adelante.
1. Elige una oferta viva (`ofertas.json`), de preferencia Mercado Libre o SHEIN, con foto limpia. Pon la foto en `cine/ref/` (Muse no puede abrir las del sitio).
2. Encarga a Muse 3 clips en la biblioteca (modelos: tareas 69 y 70) y a DeepSeek los diálogos (modelo: tarea 72).
3. Voces: `reparto<id>.json` (modelos: 854, 855) y su nombre en `pedido-voces.txt`; push. Tardan de 10 a 25 min. Voces del banco: las eliges tú según el video (ver «Qué voz lleva cada video»). Revisa `voces/<id>/_*.json`: que «oye» diga lo mismo que el guion.
4. Arma: `python3 producto/armar_clips.py producto/receta<id>.json <carpeta de clips> ../salida-3d/<id>.mp4` (modelo: `receta852.json`; la receta se explica al inicio del programa). Mira una hoja de cuadros: nada deforme, letreros inventados ni producto distinto a la foto.
5. Portada `<id>-historia.jpg` (1080×1920), textos `assets/campana/s<id>.json` (modelos: s851 con producto, s852 sin producto), `publicar.py <id>` y push.
Personajes fijos: el gato naranja (voz chema) y Luz (diseño 2 de Muse, voz luz). La Luz de anime quedó descartada.

### Lo aprendido con el 854 y el 855 (26 dic 2026)
- Los archivos de Muse también se bajan sin la PC: conector UltraOfertas_Agentes, `bajar_archivo` (partes de 1 MB, con sha256 para comprobar).
- Las fotos limpias de muchas ofertas ya están en `trabajos/<id de la oferta>/img_0.jpg`: copiarlas a `cine/ref/`.
- **Si Muse cambia el producto**, no uses ese clip: usa la foto real en una tarjeta animada (modelo: `producto/tarjeta855.py`) y devuelve solo ese clip.
- Mira los clips a 6 cuadros por segundo donde el gato entra o sale: en el 854 apareció duplicado menos de un segundo.
- Cierre con la misma voz: copia `voces/cierre/c12.wav` (o `n13`) a `voces/<id>/` y pon `"cierre_voz":"c12","invita":"c21"`.
- Portada: sácala del clip original, no del video armado, para que no se vean los subtítulos detrás de la pastilla.
- Dos IAs con la misma cola: si DeepSeek está ocupado, los diálogos los puede hacer Codex.

### Cuando Muse no tiene cupo de video (27 dic 2026, 857 y 858)
- El cupo de video de Muse es **semanal** y se agotó con unos 14 clips. Pídele IMÁGENES de poses con fondo liso: aquí se recortan y se animan.
- **Calcomanía sobre foto real** (`producto/tarjeta857.py`): la foto del producto en tarjeta y el personaje recortado cuadro por cuadro de un clip bueno, con orilla blanca. Recorte con `rembg` (modelo isnet-general-use; se instala con pip).
- **Luz en estilo Recortes** (`recortes/video858.py` y `sonido858.py`): sus expresiones ya están recortadas en `recortes/luz/` (pie, ladeada, feliz, susto, risa, reojo). Pide `pip install pycairo`.
- El título del armador se puede mover: `"titulo_y"` y `"titulo_t"` en la receta, para no tapar la cara del personaje. Subtítulos en y≈1440: que la cara quede arriba de eso.
- Muse avisa con honestidad qué cuadros salieron mal: leer su entrega antes de cortar.
- Repositorio en la nube sin rama: `git push origin HEAD:main`.

## Llevar lo nuevo a ultraofertas.mx/historias/ (desde el 28 dic 2026, abierta al público)
Sergio pidió que esa sección esté siempre llena. Se hace todo con archivos del repo; el sitio los lee cada hora. Instrucciones completas: `historias/LEEME.md`. Agrega `historias` al sparse-checkout.
- **Cada video nuevo** (5xx, 8xx) con historia: ponlo AL FINAL de su serie en `historias/indice.py` (título de 4 a 8 palabras) y deja su portada en `historias/portadas/<id>.jpg` (480x720, recorte del video SIN letras ni subtítulos).
- PENDIENTE del sí de Sergio, NO hacerlo todavía: que la tarea diaria de historias 3D agregue además una historia para leer al día (dos fuentes serias, dibujo original con `historias/arte.py`).
- Al final: `python3 historias/indice.py`, push, y a la hora comprueba que https://ultraofertas.mx/historias/leer/<clave>/ abra.

## Voz por frases con el banco (28 dic 2026, 513 a 515)
- `reparto513.json` trae los tres guiones; `tiempos_rec.py <id>` junta las frases, pone tiempos, cortes y efectos (`fx_rec.json`) y el cierre del banco. Marca con `silencedetect` dónde pausa la voz dentro de una frase larga, para que el dibujo cambie ahí.
- Si GitHub tiene la fila llena (20 trabajos a la vez), se arma en la nube de la sesión: `cap.py <id> video a b parte.mp4`, `sonido.py`, `armar.py`. Unos 15 a 20 min por video.
- La imagen de historia sale de `poster`: que no caiga a media transición. Agrega cada video nuevo a `sala/cola.json` y su imagen a `sala/p/`.

## Qué voz lleva cada video (28 dic 2026)
Sergio: «yo no quiero elegir las voces, quiero que tú las elijas conforme mejor se adapten a cada video». No le preguntes ni le mandes listas para escoger.
- El catálogo está en `banco/indice.json` (nombre, grupo, cómo es, tono): niños, jóvenes, mujeres, hombres, mayores, locución, personajes y otros acentos. Se crean solas; cómo agregar más, en `banco/LEEME.md`.
- Elige por el video: quién habla (edad, carácter, región), el tema y el ánimo. En un reparto pon `"banco":"<id>"`. Para un narrador puedes pedir ayuda: `python3 voces/_banco/elige.py "<guion>" <id del video>`.
- **Varía:** no repitas narrador en dos videos seguidos ni uses siempre luz, chema y narradora. En un diálogo, voces que se distingan (diferencia de tono `hz` de 25 % o más, o distinta edad).
- **Personaje fijo, voz fija:** Luz siempre `luz`, su abuelo siempre `chema`, el gato naranja siempre `chema`. Un personaje nuevo que vuelva a salir conserva la suya; apúntala aquí.
- Mar (píxeles, `pixel/video703.py`) siempre `elena`.
- El cierre lo dice la misma voz que narró o un personaje: si no es luz, chema o narradora, agrega su frase de cierre al reparto.
- Antes de usar una voz nueva por primera vez, revisa su ficha: `texto` de .95 o más, `viva` de 3.5 o más y que no sea casi igual a otra del mismo video (`parecida`).
- Si Sergio dice que una no le gusta (aquí, o con «No» en /sala-voces/, que queda en la biblioteca en `areas/videos/voces-aprobadas.json`), agrega su id a `voces/_banco/no.txt`: `elige.py` ya no la da. Revisa esa lista antes de cada tanda de videos.

## Personajes en «Recortes» (28 dic 2026, 860 y 861)
Lo más rápido cuando Muse solo entrega imágenes: unos 20 min por video y sin esperar a GitHub.
- El gato oficial está recortado en `recortes/gato/` (frente, susto, ofendido, camina) y Luz en `recortes/luz/`. Pide `pip install pycairo`.
- `recortes/comun.py` trae lo de siempre (subtítulos, cierre, grabado y volumen). Un video nuevo es una tabla en `sonido_rc.py` (voces, cortes, cierre) y un `video<id>.py` con sus escenas (modelos: 860 gato, 861 Luz).
- Pasos: `sonido_rc.py <id>`, `video<id>.py hoja t1,t2…`, mirar, `video<id>.py todo`. Para la portada, `video<id>.py foto <segundo> x.png` sale sin el renglón del código.
- `gato/ofendido.png` pierde la cola y las patas al recortar: usarlo solo hasta el 80 % de su alto.
- Muse genera 4 imágenes por vuelta: encargarle tareas de 4, no de 6 u 8.
- Para que Luz ande sola, jardín o andador; nunca una calle con carril.
- **29 dic (862 y 863):** el gato ya tiene 8 poses (se suman perfil, pata, echado y olfatea; recortadas con `rembg`, modelo isnet-general-use). Para recortar un producto con foto limpia sirve el mismo modelo. Modelos nuevos con letreros, lista, pase de abordar y taza con cara: `video862.py` y `video863.py`.
- En `video<id>.py foto`, sube al personaje (y≈1090) para que la pastilla de la portada no le tape la cara.
- **YouTube por Buffer:** desde el 26 dic contesta que el plan gratis ya no publica solo en YouTube. No es «espera turno»; en `estado.json` sale el mensaje completo.

## Obras largas y series: se aprueban una sola vez (Sergio, 29 dic 2026)
- A la Sala va **la obra completa**, en un solo video. Sus capítulos o clips se cortan después, ya aprobada. Si ya están en `sala/cola.json`, llevan `"de":"<id de la obra>"` y la Sala no los enseña.
- Antes de armar algo de más de un minuto en un estilo nuevo, enseñar una **escena de prueba de 20 a 30 segundos con acercamientos y diálogo**. Un paisaje bonito no prueba que las caras funcionen.
- «La ballena que trae el sol» no se aprobó: «No me gusta la calidad de los dibujos, se ven raros como si un niño pequeño los hubiera hecho; necesitamos mejor calidad profesional tipo studio, y algunas voces sonaban agringadas».

## Lo que enseñaron los virales (30 dic 2026)
- **Primer cuadro completo:** producto o personaje y título desde el segundo 0. Nada de negro, toma de archivo sola ni letras que entran después: esa imagen es la portada en Facebook.
- **Ofertas de 10 a 25 segundos.** Precio en dos tiempos (antes y hoy) solo con lecturas de nuestro monitor, con las fechas a la vista y el precio comprobado en la tienda ese día. De Amazon no se usa historial.
- **Portada distinta en cada video.** Al invitar, se enseña el canal en un teléfono dibujado y ultraofertas.mx/canales.
- Formato «Precio al descubierto» en `v4/revelado/` (`hacer.py <id> hoja` y luego `hacer.py <id>`). Muestras 871, 872 y 873 en la Sala: no publicarlas ni hacer más hasta que Sergio las califique.
- **Campaña de Reyes** en `v4/reyes/` (`hacer.py <874 a 877> hoja` y luego sin `hoja`): cuatro Reels para el 1, 3, 4 y 5 de enero, en la Sala, sin publicar hasta el sí de Sergio. Reyes, camellos, juguetes y teléfono dibujados en `escena.html`: sirven para otras temporadas. Nunca insinuar quién trae los regalos.

### 30 dic 2026 (864 y 865)
- Luz ya tiene 4 poses de cuerpo completo más: `recortes/luz/` senala, silencio, hombros y alto.
- **Producto blanco o sobre fondo claro:** `rembg` lo deja con huecos. Se recorta con un polígono a mano sobre la foto con rejilla de coordenadas (`cv2.fillPoly`): `recortes/tocador-31402.png` y `manta-31644.png`.
- El abuelo Chema en su sillón está dibujado en `recortes/video865.py` (`cabeza`, `cuerpo`, `sillon`): despierto o con el sombrero sobre los ojos.
- Las fotos de ofertas solo están en `trabajos/<id>/` si ya tuvieron clip: mirar la foto ANTES de elegir la oferta y encargar los diálogos.
- `pedido-voces.txt` admite UN reparto por push: para dos, dos pushes.
- Siguientes: 866 (gato y espejo, oferta 33102, foto `cine/ref/espejo-luz-33102.jpg`) y 867 (Luz y la bolsa de asuntos importantes, oferta 31403, foto `cine/ref/bolsa-negra-31403.jpg`). En la 867 los números 01, 04 y 06 son de Chema y 02, 03 y 05 de Luz.

## Sala antes de publicar (31 dic 2026, Sergio 11:37)
- «Estaba esperando que llegaran más a la sala de videos para aprobar y para verlos antes». Todo video animado (501 a 899) se programa **al menos con un día de anticipación**: el sitio lo mete solo a /sala-videos/ con su fecha.
- Si Sergio marca «No aprobado», no sale en ninguna red. No lo vuelvas a programar ni lo publiques con otro número. Lee sus notas en `areas/videos/estilos-aprobados.json` antes de hacer otro parecido.

### 31 dic 2026 (866 y 867)
- El gato tiene 4 poses más en `recortes/gato/`: inocente, dormido, ladeado y bostezo (Muse, tarea 105). A `ladeado` se le quitaron los bigotes que salían de la silueta: con la orilla blanca parecían otra cosa.
- **Espejo con reflejo:** `espejo()` en `recortes/video866.py` pone cualquier pose, volteada, dentro del vidrio de la foto real. Al vidrio se le desenfocó el fondo para borrar la marca de agua del vendedor.
- **Don Chon**, la piedra gerente de Luz, ya es personaje: `piedra(serio)` en `recortes/video867.py`. El abuelo con un papel en las manos: `abuelo(..., papel)` ahí mismo.
- Cortar bien la foto ya en `trabajos/<id>/img_0.jpg`: `git show HEAD:trabajos/<id>/img_0.jpg > cine/ref/<nombre>.jpg`, sin bajar toda la carpeta.
- Siguientes: 868 (el gato y la suite distinguida, oferta 32461, ULTRA-ZPD8, foto `cine/ref/arenero-32461.jpg`: cortar al perrito de la esquina) y 869 (Luz y la báscula de las cosas importantes, oferta 31866, ULTRA-Z3T3, foto `cine/ref/bascula-31866.jpg`). En la 869 los números 01, 03 y 05 son de Chema y 02, 04 y 06 de Luz. Nunca pesar a una persona ni a un animal.
- Voces: 869 lista y revisada. En la 868, la 01 sonó a «suerte» en vez de «suite»: usar `voces/868b/01.wav` («¡Qué palacio tan distinguido!»), pedida el 31 dic a las 18:35. Falta revisarla.

### 31 dic 2026 (520 y 521)
- El 518 quedó en «No aprobado» por la voz: «El video bien, pero la voz suena angringada» (`rocio`, ya en `no.txt`). Prefiere las voces que Sergio marcó «me gusta» en `areas/videos/voces-aprobadas.json`. En 520 va `lorena` y en 521 `emiliano`.
- **Revisa `areas/videos/estilos-aprobados.json` antes de contar los días cubiertos:** un «No» deja ese horario vacío aunque `estado.json` diga ok.
- Piezas nuevas: `pelo()` con mechones que vuelan (`sopla`), `aire()` y `manguera()` en `ep520.js`; `arco()` (arcoíris que se dibuja), `camara()`, `foto()` y `destello()` en `ep521.js`.
- Para subir sin esperar: en la nube, `git fetch` del clon con descarga parcial puede tardar minutos. Sirve otro clon nuevo solo para subir (`--depth 1`) y copiar ahí los archivos.

### 1 ene 2027 (868 y 869)
- **Meter al gato DENTRO de un producto:** `dentro()` en `recortes/video868.py` lo pone detrás del faldón y oscurece lo que se ve a través de la pared transparente. Se marcan dos polígonos sobre la foto: el hueco y la pared.
- **Quitar lo que trae encima la foto** (manzanas de la báscula) y recortar a mano: `recortes/corta868.py`. El producto no cambia; `bascula(a, b)` en `video869.py` solo escribe un recado en la pantalla.
- `voces/868/01.wav` es ya la toma buena de 868b.
- Siguientes: 870 (el gato y el tapete real, oferta 32549, ULTRA-ZS5G, foto `cine/ref/tapete-32549.jpg`: tapar los pies de la esquina con el gato o con un recorte) y 878 (Luz y los recibos importantes, oferta 33572, ULTRA-10S49, foto `cine/ref/impresora-33572.jpg`: recortar solo la impresora y poner nuestros tickets). En la 878 los números 01, 03 y 05 son de Chema y 02, 04 y 06 de Luz. Los números 871 a 877 y 881 a 893 ya están ocupados.
- Voces: 878 lista; la 03 se oyó «y me cuenta» en vez de «y mi cuenta», se pidió `voces/878b/03.wav` («¿Y cómo va mi cuenta, jefa?»). La 870 está lista y revisada.

### 1 ene 2027 (522 y 523)
- `piezas2.js` nuevo, para reutilizar: `nubecita()` (nube con cara: `cara(ánimo, ojos)`), `sombrilla()`, `gorra()`, `pelo()`, `corto()`, `gotaG`, `mano()`, `hablar()`. En `ep522.js`: `wafflera()`, `tenis()` y `suela()`; en `ep523.js`: `termo()`, `don()` con barba que crece y la ciudad del desierto.
- **No poner un objeto grande abierto delante del personaje:** la tapa de la wafflera tapaba al entrenador. Él a un lado y el objeto al otro.
- **Cambios a media frase:** medir las pausas de cada voz con `silencedetect` y poner ahí el cambio de título; a ojo quedan antes de tiempo.
- Voces: `valeria` (522) y `tono` (523), las dos con «me gusta». El reparto tardó unos 45 min.
