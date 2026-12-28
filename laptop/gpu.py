# UltraOfertas: dibuja una escena de historias3d/realista con la tarjeta NVIDIA (OptiX, y si no CUDA). Sin tarjeta, usa el procesador.
# blender -b --factory-startup -P gpu.py -- <carpeta escena> <escena.py> <salida> <desde> <hasta> <paso> <escala%> <muestras>
# Antes de cada cuadro cuida la laptop: mas de 87 grados o sin corriente = pausa de 5 minutos. Con UO_AVANCE deja escrito como va. Si existe el archivo PARAR (junto a la carpeta escena), termina.
import sys, os, runpy, subprocess, time, re, bpy
a = sys.argv[sys.argv.index('--') + 1:]; carpeta, escena, resto = a[0], a[1], a[2:]
sys.path.insert(0, carpeta); import base
RAIZ = os.path.dirname(os.path.abspath(carpeta)); AVANCE = os.environ.get('UO_AVANCE', ''); T = {'ini': time.time(), 'n': 0, 'pausa': 0.}
PAUSA = float(os.environ.get('UO_PAUSA', 300))
def equipo():
    try: p = bpy.context.preferences.addons['cycles'].preferences
    except KeyError: return 'CPU'
    for tipo in ('OPTIX', 'CUDA'):
        try: p.compute_device_type = tipo; p.refresh_devices()
        except Exception: continue
        d = [x for x in p.devices if x.type == tipo]
        if d:
            for x in p.devices: x.use = x.type == tipo
            print('EQUIPO', tipo, ', '.join(x.name for x in d), flush=True); return 'GPU'
    return 'CPU'
def grados():
    try: return int(subprocess.run(['nvidia-smi', '--query-gpu=temperature.gpu', '--format=csv,noheader,nounits'], capture_output=True, text=True, timeout=20, creationflags=getattr(subprocess, 'CREATE_NO_WINDOW', 0)).stdout.split()[0])
    except Exception: return -1
def con_corriente():
    if os.name != 'nt': return True
    try:
        import ctypes
        class E(ctypes.Structure): _fields_ = [('ac', ctypes.c_ubyte), ('b', ctypes.c_ubyte), ('p', ctypes.c_ubyte), ('r', ctypes.c_ubyte), ('t', ctypes.c_ulong), ('tt', ctypes.c_ulong)]
        e = E(); ctypes.windll.kernel32.GetSystemPowerStatus(ctypes.byref(e)); return e.ac != 0
    except Exception: return True
def apunta(estado, g):
    if not AVANCE: return
    s = (time.time() - T['ini'] - T['pausa']) / max(1, T['n'])
    try:
        with open(AVANCE + '.tmp', 'w', encoding='utf-8') as f: f.write(f"{time.strftime('%Y-%m-%d %H:%M:%S')}\ntrabajo: {os.environ.get('UO_ID', escena)}\nestado: {estado}\nultimo cuadro: {T.get('f', '-')}\nhechos en esta vuelta: {T['n']}\nsegundos por cuadro: {s if T['n'] else 0:.1f}\ngrados: {g}\nminutos en pausa: {T['pausa'] / 60:.0f}\n")
        os.replace(AVANCE + '.tmp', AVANCE)
    except OSError: pass
def cuida(*_):
    while True:
        if os.path.exists(os.path.join(RAIZ, 'PARAR')): apunta('detenido por el archivo PARAR', grados()); print('PARAR', flush=True); os._exit(0)
        g = grados(); falta = 'sin corriente' if not con_corriente() else 'caliente' if g > 87 else ''
        apunta('pausa: ' + falta if falta else 'dibujando', g)
        if not falta: return
        print('PAUSA', falta, g, flush=True); time.sleep(PAUSA); T['pausa'] += PAUSA
def listo(*_):
    T['n'] += 1; m = re.search(r'(\d+)\.png$', bpy.context.scene.render.filepath); T['f'] = m.group(1) if m else '-'
antes = base.salida
def salida(*k, **q):
    s = antes(*k, **q); s.cycles.device = equipo()
    if s.cycles.device == 'CPU': print('EQUIPO PROCESADOR', flush=True)
    else:
        s.cycles.use_auto_tile = True; s.cycles.tile_size = 1024   # tarjeta de 4 GB
        try: s.cycles.denoising_use_gpu = True
        except AttributeError: pass
    bpy.app.handlers.render_pre.append(cuida); bpy.app.handlers.render_post.append(listo)
    return s
base.salida = salida; f = os.path.join(carpeta, escena); sys.argv = [f] + resto; runpy.run_path(f, run_name='__main__')
