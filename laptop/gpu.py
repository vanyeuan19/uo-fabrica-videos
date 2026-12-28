# UltraOfertas: dibuja una escena de historias3d/realista con la tarjeta NVIDIA (OptiX, y si no CUDA). Sin tarjeta, usa el procesador.
# blender -b --factory-startup -P gpu.py -- <carpeta escena> <escena.py> <salida> <desde> <hasta> <paso> <escala%> <muestras>
import sys, os, runpy, bpy
a = sys.argv[sys.argv.index('--') + 1:]; carpeta, escena, resto = a[0], a[1], a[2:]
sys.path.insert(0, carpeta); import base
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
antes = base.salida
def salida(*k, **q):
    s = antes(*k, **q); s.cycles.device = equipo()
    if s.cycles.device == 'CPU': print('EQUIPO PROCESADOR', flush=True)
    else:
        s.cycles.use_auto_tile = True; s.cycles.tile_size = 1024   # tarjeta de 4 GB
        try: s.cycles.denoising_use_gpu = True
        except AttributeError: pass
    return s
base.salida = salida; f = os.path.join(carpeta, escena); sys.argv = [f] + resto; runpy.run_path(f, run_name='__main__')
