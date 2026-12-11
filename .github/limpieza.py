#!/usr/bin/env python3
"""Limpieza de la Fabrica de Videos (11 dic 2026, pendiente #8).

Quita del arbol del repositorio los clips, trabajos y portadas viejos para que cada corrida no tenga que bajarlos.
El sitio (snippet 444) se lleva cada MP4 a uploads/uo-fab/ en cuanto GitHub lo termina, y si en 2 horas no
aparece lo descarta; las portadas tambien se las lleva el sitio al terminar. Asi que pasados unos dias la copia
del repositorio ya no la usa nadie. Se guarda en el historial de git: si hace falta, se recupera.

Plazos (se cuenta desde el ultimo commit que toco la pieza):
  - clips de ofertas y editoriales (salida/<id>.*, salida/hf_<id>/, trabajos/<id>/): 7 dias
  - videos largos (salida/largo-*, trabajos/largo-*): 30 dias
  - portadas del blog (portadas/salida/<id>*, portadas/trabajos/<id>/): 7 dias
Ademas se conservan siempre los 30 clips mas recientes, pase lo que pase.

Uso: python .github/limpieza.py [--seco]   (necesita un clon con historial; vale --filter=blob:none)
"""
import os
import subprocess
import sys
import time

DIAS = 7
DIAS_LARGO = 30
MINIMO_CLIPS = 30
RAICES = ('salida', 'trabajos', 'portadas/salida', 'portadas/trabajos')


def git(*a, entrada=None):
    return subprocess.run(('git',) + a, check=True, capture_output=True, text=True, input=entrada).stdout


def pieza(ruta):
    """A que pieza pertenece una ruta: (grupo, clave)."""
    p = ruta.split('/')
    if p[0] == 'portadas' and len(p) >= 3 and p[1] in ('salida', 'trabajos'):
        nombre = p[2] if p[1] == 'trabajos' else p[2].split('.')[0]
        if p[1] == 'salida' and '-c' in nombre and nombre.rsplit('-c', 1)[1].isdigit():
            nombre = nombre.rsplit('-c', 1)[0]  # <id>-c1.jpg, <id>-c2.jpg van con <id>
        return ('portada', nombre)
    if p[0] == 'trabajos' and len(p) >= 2:
        return ('clip', p[1])
    if p[0] == 'salida' and len(p) >= 2:
        n = p[1]
        if n.startswith('hf_'):
            n = n[3:]
        return ('clip', n.split('.')[0])
    return None


def main():
    seco = '--seco' in sys.argv
    ahora = time.time()
    vivos = set(git('ls-tree', '-r', '--name-only', 'HEAD', '--', *RAICES).split('\n')) - {''}
    if not vivos:
        print('nada que mirar'); return
    # ultimo cambio de cada ruta viva (un solo git log, del mas nuevo al mas viejo)
    ultimo = {}
    t = 0
    for linea in git('log', '--format=@%ct', '--name-only', '--no-renames', 'HEAD', '--', *RAICES).split('\n'):
        if linea.startswith('@'):
            t = int(linea[1:])
        elif linea and linea in vivos and linea not in ultimo:
            ultimo[linea] = t
    piezas = {}
    for r in vivos:
        k = pieza(r)
        if not k:
            continue
        d = piezas.setdefault(k, {'rutas': [], 't': 0})
        d['rutas'].append(r)
        d['t'] = max(d['t'], ultimo.get(r, ahora))
    recientes = sorted((k for k in piezas if k[0] == 'clip'), key=lambda k: piezas[k]['t'], reverse=True)[:MINIMO_CLIPS]
    borrar, cuenta = [], {}
    for k, d in piezas.items():
        dias = DIAS_LARGO if k[1].startswith('largo-') else DIAS
        if k in recientes or ahora - d['t'] < dias * 86400:
            continue
        borrar.extend(d['rutas'])
        cuenta[k[0]] = cuenta.get(k[0], 0) + 1
    # El tamano no se mide aqui: en un clon sin blobs (--filter=blob:none) pedirlo obliga a bajar cada archivo.
    print('piezas: %d, a borrar: %s, archivos: %d' % (len(piezas), cuenta or 0, len(borrar)))
    if os.environ.get('GITHUB_STEP_SUMMARY'):
        with open(os.environ['GITHUB_STEP_SUMMARY'], 'a') as fh:
            fh.write('Limpieza: %d archivos (%s)%s\n' % (len(borrar), cuenta, ' (en seco)' if seco else ''))
    open('/tmp/borrados.txt', 'w').write('\n'.join(borrar) + '\n')
    if seco or not borrar:
        return
    git('rm', '-r', '-q', '--cached', '--sparse', '--ignore-unmatch', '--pathspec-from-file=-', entrada='\n'.join(borrar) + '\n')
    git('commit', '-q', '-m', 'limpieza: %d archivos viejos de la fabrica' % len(borrar))
    print('commit hecho')


if __name__ == '__main__':
    main()
