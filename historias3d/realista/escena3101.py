# «La mitad de la cobija», escena 1: el gato mira la lluvia desde la ventana. 14 s. Uso: python3 escena3101.py salida desde hasta paso escala% muestras
import sys, os, math, random
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from gato import *
FPS = 24
TOMAS = [(0, 14.0)]
rng = random.Random(11)
limpia()
M = dict(banca=madera('banca', (.30, .15, .065), (.10, .042, .016), .5, (0, .7, -2.3), 6., .40, .5), marco=pintura('marco', (.40, .37, .31), .45, .14, .5), pared=pintura('pared', (.23, .17, .12), .85, .25, 0), negro=pintura('casas', (.006, .008, .013), .9, 0, 0), vidrio=vidrio('gota', (1, 1, 1), 0.), ceramica=plastico('ceramica', (.10, .19, .22), .22, .05, .8), hoja=plastico('hoja', (.035, .10, .03), .4, .1, .3), libro=pintura('libro', (.20, .045, .035), .6, .15, .4), papel=papel('papel'))
# ---------- la banca de la ventana y la cobija ----------
for i in range(4): caja('tabla', (17, 1.30, .35), (0, -2.0 + i * 1.31, -.175), M['banca'], .02)
caja('faldon', (17, .25, 4), (0, -2.55, -2.2), M['banca'], .02)
s = N('cobija'); v = s.coord(); x = s.a('SeparateXYZ'); s.l(v, x.inputs[0])
def pt(c, e): return s.mate('ABSOLUTE', s.mate('SINE', s.mate('MULTIPLY', c, e)))
tej = s.mate('MULTIPLY', pt(s.mate('ADD', x.outputs[0], s.mate('MULTIPLY', pt(x.outputs[1], 26.), .035)), 30.), s.mate('ADD', s.mate('MULTIPLY', pt(x.outputs[1], 26.), .5), .5)); fib = s.ruido(s.coord((60, 60, 60)), 1.5, 4, .7)
ban = s.mate('FRACT', s.mate('MULTIPLY', s.mate('ADD', x.outputs[0], 40.), .42)); c = s.rampa(ban, [(0, (.52, .40, .26)), (.52, (.40, .055, .040)), (.66, (.52, .40, .26)), (.72, (.045, .12, .15)), (.80, (.52, .40, .26))], 'CONSTANT')
s.pon(color=s.mezcla(.6, c, s.rampa(tej, [(0, .35), (.6, 1.)]), 'MULTIPLY'), rug=.95, sheen=.4, normal=s.relieve(fib, .35, .012, s.relieve(tej, .9, .05))); NX, NY = 150, 90; vv = []
for j in range(NY + 1):
    for i in range(NX + 1):
        X = -3.2 + 6.6 * i / NX; Y = -2.75 + 4.6 * j / NY; r = math.hypot(X / 1.7, (Y + .1) / 1.4); pl = noise.noise(Vector((X * .75, Y * .55, 3))) * .30 + abs(noise.noise(Vector((X * 1.5 + Y * .5, Y * .7, 8)))) * .34; z = .07 + max(0, pl) * min(1, max(0, (r - .75) * 1.3)) + .10 * math.exp(-((r - 1.05) / .22) ** 2)
        yy = Y
        if Y < -2.3: q = -2.3 - Y; z -= q * 2.6 + .1 * math.sin(X * 3) * q; yy = -2.62 - .06 * math.sin(X * 2.4 + 1)
        vv.append((X + .12 * noise.noise(Vector((Y, X, 1))), yy + .15 * noise.noise(Vector((X * .8, Y, 5))) * (Y > -2.2), z))
co = nuevo('cobija', vv, [(j * (NX + 1) + i, j * (NX + 1) + i + 1, (j + 1) * (NX + 1) + i + 1, (j + 1) * (NX + 1) + i) for j in range(NY) for i in range(NX)], s.m); co.modifiers.new('s', 'SOLIDIFY').thickness = .05; ss = co.modifiers.new('u', 'SUBSURF'); ss.levels = ss.render_levels = 1
# ---------- ventana ----------
Y0 = 3.05
for a, t in (((0, Y0, .22), (8.4, .7, .44)), ((0, Y0, 11.2), (8.4, .7, .5)), ((-4.0, Y0, 5.6), (.5, .7, 11.2)), ((4.0, Y0, 5.6), (.5, .7, 11.2)), ((0, Y0 + .05, 5.6), (.24, .34, 11.)), ((0, Y0 + .05, 6.6), (7.8, .33, .24)), ((0, Y0 + .05, 6.6), (.30, .38, .30))): caja('marco', t, a, M['marco'], .05)
for sx in (-1, 1): caja('pared', (8, .5, 16), (sx * 8.24, Y0 + .1, 5), M['pared'], 0)
vi = N('cristal'); mx = vi.a('MixShader'); tr = vi.a('BsdfTransparent'); gl = vi.a('BsdfGlossy'); gl.inputs['Roughness'].default_value = .02; mx.inputs[0].default_value = .05; vi.l(tr.outputs[0], mx.inputs[1]); vi.l(gl.outputs[0], mx.inputs[2]); vi.l(mx.outputs[0], vi.out.inputs[0])
nuevo('cristal', [(-3.9, Y0 + .1, .3), (3.9, Y0 + .1, .3), (3.9, Y0 + .1, 11), (-3.9, Y0 + .1, 11)], [(0, 1, 2, 3)], vi.m, False)
# gotas quietas (una sola malla) y gotas que resbalan
vs, fs = [], []
def gota(x, z, r, al=1.):
    b = len(vs); n = 12; y = Y0 + .09
    for k, (q, h) in enumerate(((1., 0), (.86, .26), (.55, .44), (.0, .5))):
        for i in range(n if q else 1): a = 2 * math.pi * i / n; e = al if math.sin(a) > 0 else 1.; vs.append((x + r * q * math.cos(a) * (1 - .25 * max(0, math.sin(a)) * (al > 1)), y - r * h, z + r * q * math.sin(a) * e))
    for k in range(2):
        for i in range(n): j = (i + 1) % n; fs.append((b + k * n + i, b + k * n + j, b + (k + 1) * n + j, b + (k + 1) * n + i))
    for i in range(n): fs.append((b + 2 * n + i, b + 2 * n + (i + 1) % n, b + 3 * n))
for i in range(3000): gota(rng.uniform(-3.8, 3.8), rng.uniform(.45, 9.6), min(.085, .012 + rng.expovariate(1 / .017)), rng.uniform(1, 1.5))
gm = nuevo('gotas', vs, fs, M['vidrio']); corren = []
for i in range(26):
    vs, fs = [], []; gota(0, 0, rng.uniform(.05, .085), 1.9)
    for k in range(rng.randint(8, 16)): gota(rng.uniform(-.02, .02), .16 + k * rng.uniform(.13, .19), rng.uniform(.010, .024))
    o = nuevo('corre', vs, fs, M['vidrio']); o['x'] = rng.uniform(-3.7, 3.7); o['z'] = rng.uniform(1, 12); o['v'] = rng.uniform(.35, 1.1); o['f'] = rng.uniform(0, 9); corren.append(o)
# ---------- afuera: calle de noche, casas oscuras, focos lejanos y lluvia ----------
def foco(x, y, z, r, c, f): o = torno('foco', [(0, r), (r * .7, r * .7), (r, 0), (r * .7, -r * .7), (0, -r)], luzmat('foco', c, f), 16, (x, y, z)); return o
CAL, AMB, AZU = (1., .50, .17), (1., .66, .30), (.35, .62, 1.)
x = -34
while x < 34: a = rng.uniform(5, 10); h = rng.uniform(5, 13); caja('casa', (a, 6, h), (x + a / 2, rng.uniform(44, 58), h / 2 - 5), M['negro'], 0); [foco(x + rng.uniform(.8, a - .8), 40, rng.uniform(-2, h - 6.5), rng.uniform(.10, .22), rng.choice([CAL, AMB, AMB, AZU]), rng.uniform(5, 16)) for _ in range(rng.randint(1, 3))]; x += a + rng.uniform(-.5, 1.4)
for fx, fy, fz in ((-7.5, 34, 6.2), (8.8, 38, 6.8), (2.6, 52, 6.4)): foco(fx, fy, fz, .34, CAL, 60); p = D.lights.new('p', 'POINT'); p.energy = 5000; p.color = CAL; q = D.objects.new('p', p); bpy.context.scene.collection.objects.link(q); q.location = (fx, fy - .6, fz)
ca = N('calle'); ca.pon(color=(.02, .022, .028), rug=ca.rampa(ca.ruido(ca.coord((.25, .25, 1)), 1.4, 5), [(.4, .05), (.65, .4)])); nuevo('calle', [(-60, 6, -5), (60, 6, -5), (60, 70, -5), (-60, 70, -5)], [(0, 1, 2, 3)], ca.m, False)
ll = N('lluvia'); ll.pon(color=(.5, .6, .8), rug=.2, emi=(.5, .66, 1.), emis=.22); vs, fs = [], []
for i in range(1300):
    X, Y, Z, l = rng.uniform(-16, 16), rng.uniform(6, 26), rng.uniform(-6, 18), rng.uniform(.5, 1.1); b = len(vs); g = .003 + .00022 * Y; vs += [(X - g, Y, Z), (X + g, Y, Z), (X + g - .06, Y, Z - l), (X - g - .06, Y, Z - l)]; fs.append((b, b + 1, b + 2, b + 3))
lluvia = [nuevo('lluvia', vs, fs, ll.m, False) for _ in range(2)]
# ---------- detalles del cuarto ----------
mac = vacio('maceta', (3.15, 1.5, 0)); hijo(torno('mac', [(0, 0), (.50, 0), (.56, .05), (.66, .95), (.72, 1.0), (.72, 1.18), (.64, 1.18), (.60, 1.0), (0, .95)], M['ceramica'], 80), mac)
for i in range(15):
    a = rng.uniform(0, 6.28); L = rng.uniform(1.3, 2.9); e = rng.uniform(.35, .95); w = rng.uniform(.13, .22); vh = []
    for k in range(13): t = k / 12; r = L * e * t; z = 1.0 + L * (t * 1.05 - .62 * e * t * t); an = w * math.sin(math.pi * min(1, t * .93 + .07)) ** .8; [vh.append((r * math.cos(a) - u * an * math.sin(a), r * math.sin(a) + u * an * math.cos(a), z + .06 * abs(u))) for u in (-1, 0, 1)]
    hijo(nuevo('hoja', vh, [(3 * k + u, 3 * k + u + 1, 3 * k + u + 4, 3 * k + u + 3) for k in range(12) for u in (0, 1)], M['hoja']), mac)
for i, (g, w) in enumerate(((.12, 2.1), (-.08, 1.9))): caja('libro', (w, 1.45, .26), (-3.25, 1.35, .14 + i * .28), M['libro' if i else 'ceramica'], .03, (0, 0, g)); caja('hojas', (w - .08, 1.40, .20), (-3.21, 1.32, .14 + i * .28), M['papel'], .004, (0, 0, g))
# ---------- gato ----------
G = gato(M, 1.); G['todo'].location = (-.10, -.10, .10); G['todo'].scale = (1.12,) * 3
# ---------- luz ----------
w = D.worlds.new('w'); bpy.context.scene.world = w; w.use_nodes = True; bg = w.node_tree.nodes.get('Background') or w.node_tree.nodes.new('ShaderNodeBackground'); bg.inputs[0].default_value = (.045, .085, .19, 1); bg.inputs[1].default_value = .35
lampara = area((5.2, -4.2, 5.4), (0, 0, 1.6), 1.5, 420, (1., .56, .25)); rell = area((-6, -6, 4), (0, 0, 1.6), 4., 55, (.55, .62, .85)); luna = area((-1.5, 7.5, 9.5), (0, -.5, 1.5), 5., 520, (.42, .62, 1.)); luna.visible_camera = False; luna.visible_transmission = False; luna.visible_glossy = False
rayo = area((2, 14, 15), (0, 0, 2), 9., 0, (.72, .84, 1.)); rayo.visible_camera = False; rayo.visible_transmission = False
cam = camara(50, .8)
RAYO = 6.0
def destello(t): return sum(a * math.exp(-(t - RAYO - d) * k) for d, a, k in ((0, 1., 16), (.17, .65, 12), (.42, .35, 6)) if t >= RAYO + d)

def cuadro(t):
    z = destello(t); rayo.data.energy = 26000 * z; bg.inputs[0].default_value = (.045 + .9 * z, .085 + 1.1 * z, .19 + 1.5 * z, 1)
    parp = 1 - .55 * (suave(t, RAYO + .05, RAYO + .12) - suave(t, RAYO + .30, RAYO + .5)) + .015 * math.sin(t * 23); lampara.data.energy = 420 * parp
    # respira, oye y voltea
    b = math.sin(t * 2 * math.pi / 3.1); G['cuerpo'].scale = (1 + .012 * b, 1 + .010 * b, 1 + .004 * b); susto = suave(t, RAYO + .10, RAYO + .28) * (1 - suave(t, RAYO + .9, RAYO + 2.4))
    gi = .16 * math.sin(t * .55 + .4) * (1 - suave(t, 5.2, 6.0)) + .62 * suave(t, RAYO + .75, RAYO + 1.7) * (1 - suave(t, 10.2, 11.4)) - .34 * suave(t, 10.6, 12.0); ba = .10 * suave(t, 2.0, 3.0) * (1 - suave(t, 4.0, 5.0)) + .16 * suave(t, 10.8, 12.2)
    c = G['cabeza']; c.location = (0, .44 - .05 * susto, 3.05 - .13 * susto + .012 * b); c.rotation_euler = (-ba + .10 * susto, .05 * math.sin(t * .7) + .10 * gi, gi)
    tic = lambda a: math.sin(math.pi * min(1, max(0, (t - a) / .22))) ** 2
    for o, sx in zip(G['orejas'], (-1, 1)): o.rotation_euler = (-.10 - .55 * susto - .25 * (tic(3.1) if sx < 0 else tic(4.4) + tic(9.3)), sx * (.30 + .38 * susto), -sx * .30 - (.55 * tic(3.1) if sx < 0 else -.55 * (tic(4.4) + tic(9.3))) - .25 * suave(t, 10.2, 10.7))
    pt_ = []; ve = 1 - .8 * susto
    for i in range(12):
        k = i / 11; a = -.55 + 2.35 * k; r = 1.42 + .10 * k; mv = (.34 * math.sin(t * 1.55 - k * 2.4) + .16 * math.sin(t * 2.7 - k * 3)) * k ** 2.2 * ve
        pt_.append((.25 + 1.55 * k ** .8 + .25 * math.sin(k * 5) * k, -.98 - .62 * math.sin(k * 2.3) + mv * .5, .17 + max(0, .75 * k ** 5 + mv * .9 * k)))
    G['cola'](pt_)
    for o in corren: q = (t + o['f']) * o['v']; q = q + .35 * math.sin(q * 2.2); o.location = (o['x'] + .05 * math.sin(q * 1.7 + o['f']), 0, (o['z'] - q * 1.3) % 11.5 - .6)
    for i, o in enumerate(lluvia): o.location.z = -((t * 19 + i * 12) % 24) + 12
    q = suave(t, -2.5, 15.5); mira(cam, va(q, 0, 1, (1.05, -11.6, 3.35), (.50, -9.9, 3.05)), va(q, 0, 1, (.15, .4, 2.75), (.20, .4, 2.50)), t, .010, (-.10, -.55, 2.3)); cam.data.lens = 50; cam.data.dof.aperture_fstop = .28

if __name__ == '__main__':
    fuera, A, B, P, ESC, MU = sys.argv[1], int(sys.argv[2]), int(sys.argv[3]), int(sys.argv[4]), int(sys.argv[5]), int(sys.argv[6]); os.makedirs(fuera, exist_ok=True); s = salida(ESC, MU); s.cycles.transparent_max_bounces = 12
    import time
    for f in range(A, B, P):
        z = time.time(); cuadro(f / FPS); s.render.filepath = os.path.join(os.path.abspath(fuera), f'{f:05d}.png'); bpy.ops.render.render(write_still=True); print('CUADRO', f, round(time.time() - z, 1), flush=True)
