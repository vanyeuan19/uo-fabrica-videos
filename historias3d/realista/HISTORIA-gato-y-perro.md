# «La mitad de la cobija» — corto realista, unos 2 minutos (serie 31xx)
Pedido de Sergio (28 dic 2026): corto realista de dos minutos del gato y el perro, primero la historia y una escena terminada. Sin producto. Propuesta de Claude; si Sergio pide cambios, mandan los suyos.

**Idea:** una noche de tormenta, un gato que no comparte nada termina compartiendo lo único que cuida: su cobija.
**Quiénes:** el gato naranja (voz fija `chema`, gruñón y chistoso, se oye lo que piensa) y Fito, perro color miel, que no habla: respira, gime, mueve la cola. Una narradora solo al final, para el cierre obligatorio.
**Dónde:** siempre la misma banca junto a la ventana, con la cobija de rayas. Mismo cuarto en todas las escenas (`escena3101.py`).

| Clave | Segundos | Qué se ve | Qué se oye |
|---|---|---|---|
| 3101 ✅ escena | 14 | El gato, de espaldas, mira la lluvia. Relámpago: baja las orejas y voltea | «Mi ventana. Mi lluvia. Mi cobija.» Trueno. «…Eso no fue mío.» |
| 3103 | 10 | Muy cerca: gotas que resbalan en el vidrio, los focos de la calle; se va la luz | Lluvia, el clic de la lámpara. «Perfecto. También se fue la luz.» |
| 3104 | 12 | La orilla de la banca: aparecen dos orejas caídas y mojadas. Fito, de espaldas, tiembla | Gemido bajito. «No. Ni lo pienses.» |
| 3105 | 14 | Los dos de espaldas, uno en cada orilla; la cobija entera del lado del gato | «El piso también es cómodo. Bueno… eso dicen.» |
| 3106 | 12 | Trueno grande. Fito se hace chiquito. La cola del gato deja de moverse | Silencio. «Ay, no. No me mires así.» |
| 3107 | 16 | De cerca: una pata naranja empuja la cobija, poquito a poco, hacia Fito | «Se me resbaló. La cobija. Solita.» |
| 3108 | 14 | Los dos bajo la misma cobija; la lluvia afloja; la luz de la calle entra | «La mitad. Dije la mitad.» |
| 3102 ✅ escena | 10 | Amanece. Fito se recarga; el gato lo mira, lo piensa y se recarga también | «Fue por el frío. Que quede claro.» |
| 3109 | 10 | La ventana con el sol, ellos chiquitos abajo; cierre con ultraofertas.mx/canales | Cierre obligatorio de `GUIA.md` |

**Cómo se filma:** casi todo de espaldas, de muy cerca o en silueta; ahí el pelo hecho con código se ve real. Las caras de frente NO se han probado: no usarlas hasta ver un cuadro que convenza.
**Piezas:** `animales.py` (pelo, ojos, esferas fundidas), `gato.py`, `perro.py`. Una escena nueva hace `from escena3101 import *` y cambia luz, cámara y movimiento, como `escena3102.py`.
- El perro se llama Fito (en el comentario de `perro.py` dice Bruno, pero ese nombre ya lo usa un niño de la serie de la ballena).
