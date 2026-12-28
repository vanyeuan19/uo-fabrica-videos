# Laptop 3050 (MSI, i5-11400H, 8 GB, RTX 3050 de 4 GB): dibuja los videos de Blender
Sergio (28 dic 2026): «¿qué sigue para que ya puedas automatizar el trabajo en ella?». Esto lo lee el chat que se abre EN la laptop, dentro del proyecto UltraOfertas, con la carpeta `C:\UltraOfertas-3050` agregada.

## Cómo está
- `preparar-laptop-3050.bat` ya corrió bien (28 dic, 11:07): Blender 5.3.1 en `C:\UltraOfertas-3050`, OptiX, 8.4 a 11.3 s por cuadro (escena510, 80 %, 56 muestras). `RESULTADO.txt` tiene el detalle.
- Memoria: tenía 0.8 GB libres de 7.7. Antes de un trabajo largo, pedirle a Sergio reiniciar y cerrar Chrome.
- El aviso «HIPEW initialization failed» no importa (busca una tarjeta AMD).

## Qué tiene que hacer ese chat, una sola vez
1. Protocolo de siempre: biblioteca (`arrancar`, área `laptop`), bitácora y cierre.
2. Comprobar qué puede hacer en la laptop. La consola de la carpeta (`device_bash`) es un Linux dentro de Windows y NO ve la tarjeta NVIDIA: Blender hay que lanzarlo en Windows. Lo más sencillo: un `.bat` que Sergio abre una vez y deja una tarea del Programador de tareas de Windows que cada 5 minutos corre `trabajador.ps1`. Ese programa solo mira la carpeta local `C:\UltraOfertas-3050\pedidos\` y nada de internet.
3. `trabajador.ps1` (por escribir y probar ahí): toma el primer `pedidos\<id>.json` (`escena`, `desde`, `hasta`, `paso`, `escala`, `muestras`), comprueba que el sha256 de la escena sea el que dice el pedido, corre `gpu.py`, guarda cada cuadro como imagen suelta (si se corta, sigue donde iba), escribe `avance.txt` y al terminar mueve el pedido a `hechos\`. Un solo Blender a la vez.
4. Crear la tarea programada de Claude CADA HORA, todo el día, con `requires_local_device`: lee `laptop/cola.json` del repositorio, copia a la carpeta las escenas y pedidos que falten (que siempre haya al menos dos esperando) y, si hay un trabajo terminado, arma el video, lo revisa y lo sube a la Sala de videos. Nunca publica.
5. Que nunca se quede parada: Sergio (28 dic, 16:49) «la quiero trabajando todo el día». `trabajador.ps1` empieza el siguiente pedido en cuanto acaba uno. Si la cola se vacía, el chat propone y prepara el siguiente video (ver GUIA.md) en vez de esperar.
6. Cuidar el calor: si `nvidia-smi` marca más de 87 grados, pausa de 5 minutos entre cuadros; anotarlo en `avance.txt`.

## Reglas
- Sin ejecutor de GitHub en la laptop: el repositorio es público.
- Ninguna llave ni contraseña en la carpeta ni en el repositorio.
- No tocar nada fuera de `C:\UltraOfertas-3050`.
- Tiempos: con la misma calidad, 26 s de video ≈ hora y media; 2 minutos ≈ 7 a 8 horas. Pelo realista (gato, perro) puede tardar bastante más: medir 3 cuadros antes de prometer.
- Primer trabajo pedido por Sergio: corto realista de dos minutos del gato y el perro. Primero la historia y una escena terminada, luego lo demás.

## Ya hecho (28 dic 2026, tarde): cómo funciona
- **En la laptop** (`C:\UltraOfertas-3050`): `trabajador.ps1` (lo despierta cada 5 minutos la tarea de Windows «UltraOfertas 3050»), `encender-laptop.bat` (crea la tarea) y `apagar-laptop.bat` (crea el archivo `PARAR` y la quita). No hay `device_bash` en esa laptop: Claude solo puede listar, traer y dejar archivos.
- **Carpetas:** `escena\` (los .py), `pedidos\` (lo que falta, se hace en orden alfabético), `trabajos\<id>\cuadros\` (las imágenes), `trabajos\<id>\<id>-limpio.mp4` (el video ya unido, sin sonido ni color), `hechos\` (terminado) y `fallidos\` (apartado; el motivo está en `bitacora.txt`).
- **Cómo va:** `avance.txt` (último cuadro, segundos por cuadro, grados) y `bitacora.txt`.
- **Pedido nuevo:** se prueba la escena en la nube (`pip install bpy==5.3.1`, al 40 % y 14 muestras, 3 o 4 cuadros, y se MIRAN), luego `python3 laptop/pedido.py <id> <escena.py> 0 <cuadros> 1 80 96`, que dice qué archivos lleva. Primero se copian los .py a `escena\` y al final el pedido a `pedidos\`. Si cambia un .py que usa un pedido en espera, hay que rehacer ese pedido: la huella ya no coincide y se aparta.
- **No cambiar** un .py que esté usando el trabajo en curso.
- **Cuidados que ya trae:** más de 87 grados o sin corriente, pausa de 5 minutos; si se corta, sigue donde iba; 45 minutos sin avanzar, lo cierra y reintenta; 3 fallas seguidas sin un cuadro nuevo, lo aparta y sigue con el siguiente.
- La prueba en la nube se hizo con otro sistema (Linux). La historia del primer corto está en `historias3d/realista/HISTORIA-gato-y-perro.md`.
