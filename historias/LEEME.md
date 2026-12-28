# Historias UltraOfertas (ultraofertas.mx/historias/)
El sitio lee `indice.json` cada hora (fragmento 834). No hace falta tocar el servidor: con el push basta.

## Agregar una historia para leer
1. Tema real, curioso y alegre. Nada de muerte, salud, política ni frases inventadas de personas. Datos comprobados en DOS fuentes serias; si no coinciden, se dice o se quita el dato.
2. En `textos.py`, una llamada `h(clave, serie, título, bajada, [5 párrafos cortos], dato, [(fuente, enlace), (fuente, enlace)])`. Series: mexico, naturaleza, ideas, juegos, letras. Español de México, sencillo, 150 a 200 palabras.
3. Un dibujo ORIGINAL en `dibujos3.py` (o el último), función con el mismo nombre que la clave (guion = guion bajo), con las piezas de `arte.py`. Sin personajes, logos ni marcas ajenas. Agregar el módulo nuevo a la lista de `render.py`.
4. `python3 render.py clave` (necesita Chrome y la letra Poppins) y MIRAR /tmp/art/hoja.jpg. Corregir lo encimado o cortado.
5. `python3 indice.py` y push de textos.py, dibujos, img/, fechas.json e indice.json.

## Agregar un video a su serie
En `indice.py`, `VIDEOS`: número y título corto, AL FINAL de la serie (los números de capítulo ya compartidos no deben cambiar). Portada opcional `portadas/<id>.jpg`, 480x720, recorte del video sin letras. Luego `python3 indice.py` y push. Si a nadie se le ocurre, los 513 a 599 entran solos en «Inventos con historia».
