"""602 · Luces para los Reyes (prueba de fieltro). python3 escena602.py salida f0 f1 [paso] [escala%] [muestras]
12 posturas por segundo, como animación cuadro por cuadro con muñecos."""
import bpy, math, sys, json, os, wave, random; sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import numpy as np, muneco as M
from muneco import *
AQ = os.path.dirname(os.path.abspath(__file__)); T = json.load(open(AQ+'/tiempos602.json')); FPS = 12
M.PELUSA = float(os.environ.get('PELUSA', .8))
sal, f0, f1 = sys.argv[1], int(sys.argv[2]), int(sys.argv[3]); paso = int(sys.argv[4]) if len(sys.argv) > 4 else 1; esc = int(sys.argv[5]) if len(sys.argv) > 5 else 100; mu = int(sys.argv[6]) if len(sys.argv) > 6 else 40
Q = {k: T['ini'][k] for k in T['ini']}; DUR = T['dur']; D = T['D']; QUIEN = {'01': 'luz', '03': 'luz', '05': 'luz', '02': 'chema', '04': 'chema'}
S = T['tomas']  # [inicio de cada toma]
ENC = T['enciende']
ENV = {}
for k in QUIEN:
    p = AQ+f'/../voces/602/{k}.wav'
    if os.path.exists(p):
        w = wave.open(p); a = np.frombuffer(w.readframes(w.getnframes()), np.int16).astype(float).reshape(-1, w.getnchannels())[:, 0]; sr = w.getframerate(); h = sr//FPS
        e = np.array([np.sqrt(np.mean(a[i:i+h]**2)) for i in range(0, len(a)-1, h)]); ENV[k] = np.clip(e/np.percentile(e, 92), 0, 1)**.8
    else: ENV[k] = np.array([abs(math.sin(i*1.9)) for i in range(int(DUR[k]*FPS)+1)])
def habla(q, t):
    for k, w in QUIEN.items():
        i = int(round((t-Q[k])*FPS))
        if w == q and 0 <= i < len(ENV[k]): return float(ENV[k][i]) if ENV[k][i] > .10 else 0.0
    return 0.0
def s(a, b, t): x = min(1, max(0, (t-a)/(b-a))); return x*x*(3-2*x)
limpiar(); sc = bpy.context.scene; toma0 = sum(1 for x in S if f0/FPS >= x-1e-6)
# --- casa y patio ---
malla('piso', [(-14, -9, 0), (14, -9, 0), (14, 9, 0), (-14, 9, 0)], [(0, 1, 2, 3)], None, fieltro('#6b5636', esc=.5))
def caja(n, x0, x1, y0, y1, z0, z1, m, p=None, bis=.03):
    v = [(x, y, z) for x in (x0, x1) for y in (y0, y1) for z in (z0, z1)]; o = malla(n, v, [(0, 1, 3, 2), (4, 6, 7, 5), (0, 4, 5, 1), (2, 3, 7, 6), (0, 2, 6, 4), (1, 5, 7, 3)], p, m); b = o.modifiers.new('b', 'BEVEL'); b.width = bis; b.segments = 4; return o
caja('casa', -2.3, 1.25, 1.0, 3.6, 0, 2.35, fieltro('#c65f3f', [(0, .34, '#7e2f33')], esc=.6))
caja('techo', -2.5, 1.45, .82, 3.8, 2.35, 2.50, fieltro('#8d4a2c', esc=.6))
for i in range(16): t = tubo('teja', [(-2.44+i*.255, .72, 2.40), (-2.44+i*.255, 1.05, 2.56), (-2.44+i*.255, 3.7, 2.72)], .125, None, fieltro('#b4512f')); 
caja('marco', -.28, .72, .955, 1.02, 0, 1.78, fieltro('#efe0bd')); pu = caja('puerta', -.18, .62, .93, 1.02, 0, 1.68, fieltro('#2c7c8c', esc=.8)); bola('perilla', .035, (.52, .90, .85), None, liso('#e0a83a', .3, 0, .8), seg=16)
for i in range(4): caja('tabla', -.12+i*.18, .02+i*.18, .905, .95, .12, 1.56, fieltro('#348ea0', esc=.8), None, .02)
caja('marcoV', -1.75, -.75, .955, 1.02, .80, 1.68, fieltro('#efe0bd')); VEN = bpy.data.materials.new('v'); VEN.use_nodes = True; vb = VEN.node_tree.nodes['Principled BSDF']; vb.inputs['Base Color'].default_value = lin('#2a2436'); vb.inputs['Emission Color'].default_value = lin('#ffb24d')
caja('vidrio', -1.66, -.84, .935, 1.0, .89, 1.59, VEN, None, .01); m = fieltro('#8d4a2c'); caja('cruz', -1.28, -1.22, .91, .96, .88, 1.60, m, None, .01); caja('cruz', -1.67, -.83, .91, .96, 1.21, 1.27, m, None, .01)
def maceta(x, y, r, nop=True, sem=1):
    g = random.Random(sem); o = torno('maceta', [(r*.62, 0), (r*.92, r*1.15), (r*1.08, r*1.18), (r*1.08, r*1.42), (r*.85, r*1.42)], None, fieltro('#a8452c'), 32); o.location = (x, y, 0); pelusa(o, r*r*8); m = fieltro('#4f8a4a')
    if nop:
        for (dx, dz, e, a) in ((0, 1.9, 1, 0), (-.55, 3.0, .75, .5), (.5, 3.1, .8, -.45), (.05, 3.4, .55, .1)):
            q = bola('penca', r*.72*e, (x+dx*r, y, dz*r), None, m, (.80, .22, 1.15), 28); q.rotation_euler = (0, -a, .2); pelusa(q, r*r*5*e, .02)
    else:
        for i in range(9): a = g.uniform(0, 6.28); u = g.uniform(0, .7)*r; q = bola('flor', r*.30, (x+math.cos(a)*u*1.3, y+math.sin(a)*u, r*(1.7+g.uniform(0, .5))), None, fieltro(g.choice(['#d8384a', '#e07aa8', '#e9b13d'])), (1, 1, .7), 20); pelusa(q, .06, .02)
maceta(-1.95, .55, .20, True); maceta(-1.45, .72, .14, False, 3); maceta(.98, .70, .15, False, 5)
poste = torno('poste', [(.07, 0), (.06, 2.75), (.001, 2.78)], None, fieltro('#7a5232', esc=.6), 20); poste.location = (2.05, .35, 0)
for i, (x, y, r, z) in enumerate(((-7, 9, 5.2, -2.2), (0.6, 11, 6.4, -2.6), (8, 9.5, 5.6, -2.4))): bola('cerro', r, (x, y, z), None, fieltro(('#2f5a55', '#274a52', '#33605a')[i], esc=.35), (1.5, .6, .95), 56)
malla('cielo', [(-26, 16, -3), (26, 16, -3), (26, 16, 26), (-26, 16, 26)], [(0, 1, 2, 3)], None, fieltro('#1d2c5c', esc=.12))
g = random.Random(4)
def estrella(x, y, z, r, lz, n=5, col='#ffe6a0'):
    v = [(x, y-.04*r/.1, z)]+[(x+math.sin(math.pi*i/n)*r*(1 if i % 2 == 0 else .46), y, z+math.cos(math.pi*i/n)*r*(1 if i % 2 == 0 else .46)) for i in range(2*n)]
    o = malla('estrella', v, [(0, 1+(i+1) % (2*n), 1+i) for i in range(2*n)], None, liso(col, .8, lz), False); return o
for i in range(75): estrella(g.uniform(-10, 10), 15.6, g.uniform(4.2, 15), g.uniform(.05, .13), g.uniform(.8, 2.2))
LUNA = bola('luna', .75, (-3.6, 15.4, 9.6), None, fieltro('#fff0cf', esc=.5), (1, .3, 1), 40)
EST = estrella(0, 15.3, 0, .62, 7, 8, '#fff0b8'); EST.location = (1.1, 0, 9.2)
# --- guirnalda de focos ---
def cat(a, b, c, n): return [(a[0]+(b[0]-a[0])*u, a[1]+(b[1]-a[1])*u, a[2]+(b[2]-a[2])*u-4*c*u*(1-u)) for u in [i/(n-1) for i in range(n)]]
CB = liso('#17120f', .6); tramos = [cat((-2.42, .66, 2.42), (.05, .10, 2.52), .26, 40), cat((.05, .10, 2.52), (2.05, .35, 2.70), .24, 40)]
FOCOS = []; colgada = vacio('colgada')
def foco(p, padre, r=.048, luzp=True):
    m = bpy.data.materials.new('foco'); m.use_nodes = True; b = m.node_tree.nodes['Principled BSDF']; b.inputs['Base Color'].default_value = lin('#e8b45a'); b.inputs['Roughness'].default_value = .12; b.inputs['Emission Color'].default_value = lin('#ff9a2e'); b.inputs['Emission Strength'].default_value = 0
    k = torno('casq', [(r*.42, 0), (r*.42, r*.9), (r*.2, r*1.1)], padre, CB, 16); k.location = (p[0], p[1], p[2]-r*1.1)
    o = torno('foco', [(.001, -r*1.55), (r*.45, -r*1.45), (r*.85, -r*1.05), (r*.98, -r*.6), (r*.8, -r*.1), (r*.42, r*.45)], padre, m, 24); o.location = (p[0], p[1], p[2]-r*1.45); l = None
    if luzp:
        q = bpy.data.lights.new('f', 'POINT'); q.energy = 0; q.color = lin('#ffb765')[:3]; q.shadow_soft_size = .09; l = pon(bpy.data.objects.new('f', q), padre); l.location = (p[0], p[1]-.04, p[2]-r*3.6)
    return b, l
for tr in tramos: tubo('cable', tr, .010, colgada, CB)
n = 0
for a, tr in enumerate(tramos):
    for i in range(3, 39, 5): b, l = foco(tr[i], colgada, luzp=n % 2 == 0); FOCOS.append((b, l, tr[i][0])); n += 1
tubo('aguanta', [(.05, 1.0, 2.52), (.05, .08, 2.53)], .022, None, fieltro('#7a5232'))
# --- personajes ---
Lz = muneco(dict(REPARTO['luz'], loc=(-.42, 0, 0))); Ch = muneco(dict(REPARTO['chema'], loc=(.46, .02, 0))); ROLLO = vacio('rollo', (0, 0, 0)); 
for i in range(5): r = .125+.008*i; tubo('vuelta', [(r*math.cos(a), .016*(i-2)+.010*math.sin(3*a+i), r*math.sin(a)) for a in [2*math.pi*j/36 for j in range(37)]], .010, ROLLO, CB)
ROF = [foco((.14*math.cos(a), -.045+.02*(i % 2), .14*math.sin(a)-(.0)), ROLLO, .036, False)[0] for i, a in enumerate([2*math.pi*j/7+.3 for j in range(7)])]
REYES = []
if toma0 >= 5:
    M.PELUSA = .35
    for i, q in enumerate(('melchor', 'gaspar', 'baltasar')): REYES.append(muneco(dict(REPARTO[q], loc=(0, 0, 0))))
# --- luces ---
def area(loc, mira, e, tam, col):
    l = bpy.data.lights.new('l', 'AREA'); l.energy = e; l.size = tam; l.color = lin(col)[:3]; o = pon(bpy.data.objects.new('l', l)); o.location = loc; o.rotation_euler = (Vector(mira)-Vector(loc)).to_track_quat('-Z', 'Y').to_euler(); return l
LN = area((-3.2, -3.6, 4.4), (0, 0, .9), 230, 2.2, '#c3d2ff'); RE = area((3.0, -2.6, 1.8), (0, 0, .8), 60, 2.4, '#9fb6ff'); CO = area((1.2, 2.2, 4.6), (0, 0, 1), 90, 1.4, '#b9cbff'); CA = area((.2, -3.4, 2.6), (0, .2, .9), 0, 2.6, '#ffc27a'); CI = area((0, 6, 12), (0, 16, 7), 500, 8, '#5b78d8'); KR = area((-1.5, 5.5, 7.5), (1.2, 9.6, 4), 0, 1.5, '#ffe2a8'); CR = area((-4, -2, 9), (1, 10, 3), 900, 5, '#7e9be8')
area((-5.2, 11.5, 11), (-3.6, 15.4, 9.6), 330, 1.5, '#fff0d0'); w = bpy.data.worlds.new('w'); sc.world = w; w.use_nodes = True; bg = w.node_tree.nodes['Background'].inputs
cd = bpy.data.cameras.new('c'); cam = pon(bpy.data.objects.new('c', cd)); sc.camera = cam; cd.sensor_fit = 'VERTICAL'; cd.sensor_height = 36; cd.lens = 45; cd.dof.use_dof = True; cd.dof.aperture_fstop = 1.1
def mira(p, a, foc=None): cam.location = p; cam.rotation_euler = (Vector(a)-Vector(p)).to_track_quat('-Z', 'Y').to_euler(); cd.dof.focus_distance = foc or (Vector(a)-Vector(p)).length
def brazo(P, l, h, c, z=0): P['hombro'+l].rotation_euler = (h[0], h[1], h[2]); P['codo'+l].rotation_euler = (c, 0, z)
def pose(f):
    t = f/FPS; k = sum(1 for x in S if t >= x-1e-6); j = random.Random(f); u = (t-S[k-1])/((S[k] if k < len(S) else D)-S[k-1])
    on = s(ENC, ENC+.9, t)
    for q, P in (('luz', Lz), ('chema', Ch)):
        a = habla(q, t); [setattr(y, 'value', .08 + .92*a if a > 0 else 0) for y in P['boca']]
        ph = 0 if q == 'luz' else 1.3; bl = (t+ph) % 2.9 < .13
        for e in P['ojos']: x, y, z = P['ojo_esc']; e.scale = (x, y, z*(.12 if bl else 1))
        P['h'] = a; P['cabeza'].rotation_euler = (-.05*a+.015*math.sin(t*2.1+ph)+j.uniform(-.006, .006), .05*math.sin(t*1.3+ph), .03*math.sin(t*.9+ph)); P['cuerpo'].rotation_euler = (0, .012*math.sin(t*1.7+ph), 0); P['raiz'].location.z = 0
        for p, sg in P['cejas']: p.rotation_euler = (0, 0, 0); p.location.z = p.get('z0', p.location.z); p['z0'] = p.location.z
    for pv in Lz['coletas']: pv.rotation_euler = (0, .03*math.sin(t*3.1), 0)
    Lz['raiz'].rotation_euler = (0, 0, .18); Ch['raiz'].rotation_euler = (0, 0, -.30)
    brazo(Lz, 'D', (-.15, .35, 0), -.4); brazo(Lz, 'I', (-.15, -.35, 0), -.4); brazo(Ch, 'D', (-.2, .38, 0), -.45); brazo(Ch, 'I', (-.2, -.38, 0), -.45)
    ROLLO.location = (.30, -.42, .88); ROLLO.rotation_euler = (.1, 0, .2); ROLLO.scale = (1, 1, 1); vis = k in (2, 3); [setattr(o, 'hide_render', not vis) for o in ROLLO.children]; [setattr(o, 'hide_render', k < 4) for o in colgada.children]
    if k == 1:   # Luz mira al cielo, preocupada
        Lz['raiz'].rotation_euler.z = .05; Lz['cabeza'].rotation_euler.x += -.10+.16*s(.45, .75, u); Lz['cabeza'].rotation_euler.z += .28*s(.0, .2, u)-.28*s(.4, .6, u); brazo(Lz, 'D', (-.95, .30, .35), -1.35); brazo(Lz, 'I', (-.95, -.30, -.35), -1.35)
        for p, sg in Lz['cejas']: p.rotation_euler.y = sg*.38; p.location.z += .010
        mira((-.55+.10*u, -1.72+.22*u, .92+.02*u), (-.40, 0, .80), 1.35)
    elif k == 2:  # el abuelo saca el rollo de focos
        Ch['cabeza'].rotation_euler.z += -.30; Ch['cabeza'].rotation_euler.x += .20; Lz['raiz'].rotation_euler.z = .75; Lz['cabeza'].rotation_euler.x += -.18; Lz['cabeza'].rotation_euler.z += .2
        g = s(.30, .55, u); brazo(Ch, 'D', (-.2-.75*g, .38-.12*g, .30*g), -.45-.75*g); brazo(Ch, 'I', (-.2-.75*g+.10*Ch['h'], -.38+.12*g, -.30*g), -.45-.75*g); ROLLO.location = (.33, -.42, .72+.19*g); q = s(.45, .75, g); ROLLO.scale = (max(q, .01),)*3; [setattr(o, 'hide_render', q < .05) for o in ROLLO.children]
        mira((.10-.05*u, -4.45+.30*u, 1.16), (.10, 0, 1.0), 4.1)
    elif k == 3:  # el rollo cerca, pregunta de Luz y respuesta
        brazo(Ch, 'D', (-1.0, .26, .30), -1.2); brazo(Ch, 'I', (-1.0, -.26, -.30), -1.2); ROLLO.location = (.30, -.44, .90+.008*math.sin(t*5)); Lz['raiz'].rotation_euler.z = .85; Lz['cabeza'].rotation_euler.z += .25; Lz['cabeza'].rotation_euler.x += -.06
        Ch['cabeza'].rotation_euler.z += -.38; Ch['cabeza'].rotation_euler.x += .24; brazo(Lz, 'I', (-1.25-.15*s(.1, .3, u), -.25, 0), -.35)
        for p, sg in Lz['cejas']+Ch['cejas']: p.location.z += .012
        mira((.06+.06*u, -3.75+.45*u, 1.12), (.10+.05*u, -.05, 1.12), 3.3)
    elif k == 4:  # se prenden
        Lz['raiz'].rotation_euler.z = .08; Ch['raiz'].rotation_euler.z = -.12; hp = s(ENC+.5, ENC+.8, t); sal_ = abs(math.sin((t-ENC-.5)*5.2))*.13*hp*(1-s(Q['05']+DUR['05']-.5, Q['05']+DUR['05'], t)); Lz['raiz'].location.z = sal_
        up = s(ENC+.1, ENC+.5, t); Lz['cabeza'].rotation_euler.x += -.30*up; Ch['cabeza'].rotation_euler.x += -.24*up; brazo(Lz, 'D', (-.15-.35*hp, .35+1.75*hp+.12*math.sin(t*9)*hp, 0), -.4); brazo(Lz, 'I', (-.15-.35*hp, -.35-1.75*hp-.12*math.sin(t*9)*hp, 0), -.4)
        for p, sg in Lz['cejas']: p.location.z += .016*up
        for y in Lz['boca']: y.value = max(y.value, .55*up*(1-s(Q['05']+DUR['05'], Q['05']+DUR['05']+.2, t)*.5))
        mira((-.05, -5.3+.45*u, 1.10), (-.05, .2, 1.42), 5.2)
    else:        # sube la mirada: la estrella y los tres Reyes en el cerro
        g = s(0, .8, u); Lz['raiz'].rotation_euler.z = .30; Ch['raiz'].rotation_euler.z = -.10; brazo(Ch, 'D', (-.25, 1.0, .2), -.35); Lz['cabeza'].rotation_euler.x += -.12
        mira((-.1, -7.2-1.6*g, 1.5+.7*g), (0, 2, 1.9+1.75*g), 9.5); cd.dof.use_dof = False
        for i, P in enumerate(REYES):
            x = .55+1.05*i-.7*u; P['raiz'].location = (x, 9.4, -2.62+6.08*math.sqrt(1-(1.6/3.84)**2-((x-.6)/9.6)**2)+.07*abs(math.sin(t*5+i))); P['raiz'].scale = (1.12,)*3; P['raiz'].rotation_euler = (0, .05*math.sin(t*5+i), -.6)
    if k != 5: cd.dof.use_dof = True
    for b, l, x in FOCOS:
        o = s(ENC+(x+2.42)*.16, ENC+(x+2.42)*.16+.14, t); o *= 1-.05*j.random(); b.inputs['Emission Strength'].default_value = 5.0*o
        if l: l.data.energy = 6.0*o
    KR.energy = 330 if k == 5 else 0; CA.energy = 20+58*on; vb.inputs['Emission Strength'].default_value = .20+.62*on; LN.energy = 260-150*on; bg[0].default_value = (.035+.02*on, .05+.008*on, .11, 1); EST.scale = (1, 1, 1); q = .7+.06*math.sin(t*6)+.5*s(S[4], S[4]+1.5, t); EST.scale = (q, 1, q); RE.energy = 70-45*on; sc.view_settings.exposure = .65-.35*on
sc.render.engine = 'CYCLES'; cy = sc.cycles; cy.device = 'CPU'; cy.samples = mu; cy.use_adaptive_sampling = True; cy.adaptive_threshold = .03; cy.use_denoising = True; cy.denoiser = 'OPENIMAGEDENOISE'; cy.max_bounces = 4; cy.sample_clamp_indirect = 4; sc.render.use_persistent_data = True
sc.view_settings.view_transform = 'AgX'; sc.view_settings.look = 'AgX - Medium High Contrast'; sc.view_settings.exposure = .65
sc.render.resolution_x = 1080; sc.render.resolution_y = 1920; sc.render.resolution_percentage = esc; sc.render.image_settings.file_format = 'JPEG'; sc.render.image_settings.quality = 95
import time
for f in range(f0, f1, paso):
    q = time.time(); pose(f); sc.render.filepath = f'{sal}/{f:04d}.jpg'; bpy.ops.render.render(write_still=True); print('CUADRO', f, round(time.time()-q, 1), flush=True)
