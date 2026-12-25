"""uso: video.py <id> hoja t1,t2…|todas   ·   video.py <id> parte a b salida.mp4   ·   lee tiempos<id>.json (lo hace tiempos.py)"""
import sys, json, subprocess, importlib, math, cairo, os
from motor import *
AQ = os.path.dirname(os.path.abspath(__file__)); I = sys.argv[1]; E = importlib.import_module('escenas'+I); T = json.load(open(f'{AQ}/tiempos{I}.json')); D = T['D']; ES = T['escenas']; PAL = T['palabras']
import ctypes
def fuente(z, n, peso=1): z.c.select_font_face('Poppins', 0, peso); z.c.set_font_size(n)
def renglones(z):
    """palabras en grupos de hasta 5, cortados en la puntuación; dos renglones como mucho"""
    G = []; g = []
    for i, w in enumerate(PAL):
        g.append(i); fin = w['p'][-1] in '.?!' or (w['p'][-1] in ',:' and len(g) >= 3) or i+1 == len(PAL) or PAL[i+1]['k'] != w['k']
        if not fin and len(g) >= 6:   # no terminar el grupo en una palabrita suelta
            c = []
            while len(g) > 3 and nz(PAL[g[-1]]['p']) in CORTAS: c.insert(0, g.pop())
            G.append(g); g = c
        elif fin: G.append(g); g = []
    # une colas de una palabra con el grupo anterior de la misma frase
    H_ = []
    for g in G:
        if H_ and len(g) == 1 and PAL[H_[-1][0]]['k'] == PAL[g[0]]['k'] and len(H_[-1]) < 7 and PAL[H_[-1][-1]]['p'][-1] not in '.?!': H_[-1] += g
        else: H_.append(g)
    return H_
GR = None; CORTAS = set('el la los las un una de del en que su sus y a por para lo le se con al mas bien no es fue mi me tu cuanto'.split())
import re, unicodedata
nz = lambda x: re.sub(r'[^a-z0-9]', '', unicodedata.normalize('NFD', x.lower()).encode('ascii', 'ignore').decode())
def letras(z, t):
    global GR; GR = GR or renglones(z)
    for n, g in enumerate(GR):
        a = PAL[g[0]]['a']-.08; b = PAL[GR[n+1][0]]['a']-.08 if n+1 < len(GR) else PAL[g[-1]]['b']+.8; b = min(b, PAL[g[-1]]['b']+.7)
        if a <= t < b:
            fuente(z, 72); sp = 20; A = [(i, z.c.text_extents(PAL[i]['p']).x_advance) for i in g]; an = lambda q: sum(w for _, w in q)+sp*(len(q)-1); L = [A]
            if an(A) > 900: L = min(([A[:n], A[n:]] for n in range(1, len(A))), key=lambda q: max(an(q[0]), an(q[1])))
            y = 400-44*(len(L)-1)
            for li in L:
                x = 540-(sum(w for _, w in li)+sp*(len(li)-1))/2
                for i, w in li:
                    on = s(PAL[i]['a']-.05, PAL[i]['a']+.06, t); act = t < PAL[i]['b']+.05 and on > 0; z.c.move_to(x, y); z.c.text_path(PAL[i]['p']); z.col('#0c0e22', .85); z.c.set_line_width(16); z.c.stroke_preserve(); z.col('#ffd166' if act else mez('#8a8fae', '#ffffff', on)); z.c.fill(); x += w+sp
                y += 90
            return
def chip(z, c, x, y, n=30): fuente(z, n); w = z.c.text_extents(c).x_advance; z.rect(x, y-n*1.05, w+36, n*1.5, '#0c0e22', 20, .45); z.c.move_to(x+18, y); z.col('#ffffff', .85); z.c.show_text(c)
def cuando(q):
    """'15' = inicio de la frase; '15:explotó' = inicio de esa palabra"""
    k, _, w = q.partition(':'); return next((x['a'] for x in PAL if w and x['k'] == k and nz(x['p']) == nz(w)), T['frases'][k][0])
def cuadro(t):
    z = Lz(); k = max(i for i, e in enumerate(ES) if t >= e['a']-1e-6); e = ES[k]; f, fr, (lx, ly) = E.SC[k]; lt = t-e['a']; d = e['b']-e['a']; z.c.save(); f(z, lt, d, lambda q: cuando(q)-e['a']); z.c.restore(); z.c.identity_matrix()
    # la luz se cierra y se abre entre escenas
    o = min(s(0, .28, lt) if k else 1, 1-s(d-.22, d, lt) if k+1 < len(ES) else 1)
    if o < 1: g = cairo.RadialGradient(lx, ly, 1500*o*.82, lx, ly, 1500*o+60); g.add_color_stop_rgba(0, .04, .045, .11, 0); g.add_color_stop_rgba(1, .04, .045, .11, 1); z.c.set_source(g); z.c.paint()
    z.grad(0, 150, 0, 560, [(0, '#080a1c', .55), (1, '#080a1c', 0)], (0, 0, W, 560)) if f.__name__ != 'cierre' else None; letras(z, t) if f.__name__ != 'cierre' else None
    if f.__name__ in E.HIST: chip(z, 'Recreación', 60, 240, 28)
    if f.__name__ in getattr(E, 'TAGS', {}): fuente(z, 34); c_ = E.TAGS[f.__name__]; w_ = z.c.text_extents(c_).x_advance; z.rect(1020-w_-44, 200, w_+44, 58, '#ffd166', 26); z.c.move_to(1020-w_-22, 241); z.col('#1a1838'); z.c.show_text(c_)
    if T.get('publi') and T['publi'][0] <= t < T['publi'][1]: chip(z, 'Publicidad', 60, 240, 28)
    if t > D-.6: z.rect(0, 0, W, H, '#080a1c', 0, s(D-.6, D-.05, t))
    z.sf.flush(); return z.sf
if sys.argv[2] == 'hoja':
    ts = [e['a']+(e['b']-e['a'])*u for e in ES for u in ((.2, .75) if e['b']-e['a'] < 5 else (.12, .45, .85))] if sys.argv[3] == 'todas' else [float(x) for x in sys.argv[3].split(',')]
    os.makedirs('/tmp/plano', exist_ok=True)
    for i, t in enumerate(ts): cuadro(t).write_to_png(f'/tmp/plano/{i:03d}.png')
    print(len(ts), [round(t, 1) for t in ts])
else:
    a, b, sal = int(sys.argv[3]), int(sys.argv[4]), sys.argv[5]; p = subprocess.Popen(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'rawvideo', '-pix_fmt', 'bgr0', '-s', f'{W}x{H}', '-r', str(FPS), '-i', '-', '-c:v', 'libx264', '-preset', 'medium', '-crf', '20', '-pix_fmt', 'yuv420p', '-g', '48', sal], stdin=subprocess.PIPE)
    for n in range(a, b): p.stdin.write(bytes(cuadro(n/FPS).get_data()))
    p.stdin.close(); sys.exit(p.wait())
