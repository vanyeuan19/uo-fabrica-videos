# El primer mouse era de madera (1964), version realista. Uso: python3 escena510.py salida desde hasta paso escala% muestras
import sys, os, math, random
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from base import *
FPS = 24
TOMAS = [(0, 3.46), (3.46, 9.04), (9.04, 11.88), (11.88, 13.05), (13.05, 14.5), (14.5, 18.72), (18.72, 25.9)]
rng = random.Random(7)
limpia()
M = dict(
    bloque=madera('bloque', (.50, .25, .095), (.20, .078, .026), 1., (0, .9, 1.25), 8., .40, .4),
    mesa=madera('mesa', (.20, .090, .036), (.060, .024, .010), .42, (0, .7, -2.3), 5., .36, .55),
    viruta=madera('viruta', (.80, .56, .32), (.60, .36, .16), 1.6, (0, .5, .8), 9., .55, .05),
    acero=metal('acero', (.56, .55, .53), .2, (60, 60, 1), .3), acero2=metal('acero2', (.50, .50, .49), .3, (2, 60, 60), .35), laton=metal('laton', (.62, .42, .16), .28, (40, 40, 2), .4),
    rojo=plastico('rojo', (.42, .012, .010), .28, .06, .5), negro=plastico('negro', (.012, .012, .013), .34), goma=plastico('goma', (.035, .033, .031), .55, 0, 0),
    gris=pintura('gris', (.30, .315, .29), .46, .16, .4), crema=pintura('crema', (.56, .50, .37), .42, .14, .4), verde=pintura('verde', (.075, .12, .095), .5, .2, .4),
    papel=papel('papel'), papel2=papel('papel2', (.60, .52, .38)), vidrio=vidrio('vidrio'), oscuro=pintura('oscuro', (.03, .026, .022), .8, .1, 0),
    pared=pintura('pared', (.16, .15, .115), .85, .25, 0), ceramica=plastico('ceramica', (.46, .42, .34), .2, .05, .8), cafe=plastico('cafe', (.020, .008, .004), .06, 0, .6), tinta=pintura('tinta', (.03, .045, .10), .8, 0, 0), grafito=pintura('grafito', (.03, .03, .03), .5, 0, 0), amarillo=plastico('amarillo', (.58, .30, .03), .32, 0, .5), rosa=plastico('rosa', (.55, .20, .18), .7, .1, 0))

# ---------- el mouse ----------
raton = vacio('raton')
cuerpo = caja('cuerpo', (1.06, .74, .40), (0, 0, .315), M['bloque'], .045, seg=6)
base = caja('base', (1.05, .73, .075), (0, 0, .073), M['bloque'], .02)
for o in (cuerpo, base): hijo(o, raton)
# la talla a mano: caras apenas irregulares
def tallar(o, f=.006):
    s = o.modifiers.new('sub', 'SUBSURF'); s.subdivision_type = 'SIMPLE'; s.levels = s.render_levels = 5
    o.modifiers.move(len(o.modifiers) - 1, 0)
    tx = D.textures.new('t', 'CLOUDS'); tx.noise_scale = .45; d = o.modifiers.new('d', 'DISPLACE'); d.texture = tx; d.strength = f; d.mid_level = .5
tallar(cuerpo); tallar(base, .003)
# boton con aro
bx, by = .30, -.19
aro = torno('aro', [(.062, .0), (.105, .0), (.112, .010), (.108, .030), (.090, .036), (.074, .034), (.070, .0)], M['acero'], 96, (bx, by, .512)); hijo(aro, raton)
boton = torno('boton', [(0, .073), (.030, .074), (.052, .079), (.060, .076), (.0635, .066), (.0635, -.02), (0, -.02)], M['rojo'], 96, (bx, by, .512)); hijo(boton, raton)
# tornillos laterales y de la tapa
def tornillo(pos, giro, r=.026):
    g = vacio('tor', pos); g.rotation_euler = giro
    c = torno('cab', [(0, .012), (r * .6, .011), (r, .004), (r, -.02), (0, -.02)], M['laton'], 40); hijo(c, g)
    a = rng.uniform(0, 3); k = caja('ran', (r * 1.7, .006, .01), (0, 0, .010), M['negro'], 0, (0, 0, a)); hijo(k, g); hijo(g, raton)
for x in (-.40, .40): tornillo((x, -.371, .16), (math.pi / 2, 0, 0)); tornillo((x, .371, .16), (-math.pi / 2, 0, 0))
for x in (-.42, .42):
    for y in (-.28, .28): tornillo((x, y, .034), (math.pi, 0, 0), .03)
# ruedas perpendiculares, de canto afilado, asomando por ranuras
def rueda(pos, eje, r=.20):
    g = vacio('eje', pos); g.rotation_euler = (math.pi / 2, 0, 0) if eje == 'x' else (0, math.pi / 2, 0)
    w = torno('rueda', [(0, .022), (.045, .022), (.05, .012), (.12, .012), (.165, .012), (r - .012, .010), (r, .0), (r - .012, -.010), (.165, -.012), (.12, -.012), (.05, -.012), (.045, -.022), (0, -.022)], M['acero'], 128); hijo(w, g)
    for i in range(5):
        a = i * 2 * math.pi / 5; k = torno('hoyo', [(0, .0135), (.018, .0135), (.018, -.0135), (0, -.0135)], M['negro'], 24, (.09 * math.cos(a), .09 * math.sin(a), 0)); hijo(k, w)
    hijo(g, raton); return w
r1 = rueda((-.30, .02, .18), 'x'); r2 = rueda((.14, .05, .18), 'y')
for p, t in (((-.30, .02, .034), (.46, .07, .012)), ((.14, .05, .034), (.07, .46, .012))): hijo(caja('ranura', t, p, M['negro'], .003), raton)
bola = torno('patin', [(0, -.035), (.02, -.03), (.035, -.012), (.035, .02), (0, .02)], M['acero'], 40, (.40, -.10, .032)); hijo(bola, raton)
ojal = torno('ojal', [(.030, .0), (.052, .0), (.056, .012), (.050, .034), (.036, .038), (.030, .03)], M['goma'], 48, (-.53, .02, .24), (0, -math.pi / 2, 0)); hijo(ojal, raton)

# ---------- escritorio ----------
for i in range(9):
    caja('tabla', (26, 1.52, .5), (rng.uniform(-3, 3), -4.6 + i * 1.535, -.25), M['mesa'], .018)
# ---------- monitor redondo de los sesenta ----------
crt = vacio('crt', (.35, 5.0, 0))
hijo(caja('mueble', (4.6, 3.2, 4.3), (0, 1.6, 2.2), M['gris'], .10, seg=6), crt)
hijo(caja('panel', (4.3, .08, 4.0), (0, -.03, 2.2), M['crema'], .03), crt)
hijo(torno('bisel', [(1.30, -.02), (1.34, .10), (1.42, .17), (1.55, .19), (1.66, .16), (1.72, .05), (1.72, -.05)], M['negro'], 160, (-.25, -.06, 2.55), (math.pi / 2, 0, 0)), crt)
fosf = N('fosforo'); v = fosf.a('TexCoord').outputs['Object']; sx = fosf.a('SeparateXYZ'); fosf.l(v, sx.inputs[0])
def raya(c, paso, an):
    f = fosf.mate('ABSOLUTE', fosf.mate('SUBTRACT', fosf.mate('FRACT', fosf.mate('DIVIDE', fosf.mate('ADD', c, 50 * paso + paso / 2), paso)), .5)); return fosf.mate('LESS_THAN', f, an / paso)
reja = fosf.mate('MAXIMUM', raya(sx.outputs[0], .4, .006), raya(sx.outputs[1], .4, .006))
g = fosf.mate('ADD', fosf.mate('MULTIPLY', reja, .16), .035); nd = fosf.ruido(fosf.coord((1, 90, 1)), 1., 1); g = fosf.mate('MULTIPLY', g, fosf.mate('ADD', nd, .5))
fosf.pon(color=(.01, .018, .013), rug=.25, emi=(.10, 1., .34), emis=g)
pant = torno('pantalla', [(0, .055), (.35, .053), (.7, .046), (1.0, .034), (1.38, .012)], fosf.m, 128, (-.25, -.10, 2.55), (math.pi / 2, 0, 0)); hijo(pant, crt)
vcrt = torno('cristal', [(0, .21), (.3, .207), (.6, .19), (.9, .16), (1.15, .12), (1.38, .06)], M['vidrio'], 128, (-.25, -.10, 2.55), (math.pi / 2, 0, 0)); hijo(vcrt, crt); vcrt.modifiers.new('s', 'SOLIDIFY').thickness = .02
L = luzmat('trazo', (.16, 1., .42), 7.)
def trazo(ps, r=.014, ciclo=False):
    cu = D.curves.new('tr', 'CURVE'); cu.dimensions = '3D'; cu.bevel_depth = r; s = cu.splines.new('POLY'); s.points.add(len(ps) - 1); s.use_cyclic_u = ciclo
    for a, p in zip(s.points, ps): a.co = (*p, 1)
    o = D.objects.new('tr', cu); bpy.context.scene.collection.objects.link(o); cu.materials.append(L); return o
cuad = trazo([(-.24, 0, -.24), (.24, 0, -.24), (.24, 0, .24), (-.24, 0, .24)], .013, True); hijo(cuad, crt)
curs = vacio('curs'); hijo(curs, crt)
for ps in ([(-.13, 0, 0), (-.035, 0, 0)], [(.035, 0, 0), (.13, 0, 0)], [(0, 0, -.13), (0, 0, -.035)], [(0, 0, .035), (0, 0, .13)]): hijo(trazo(ps, .014), curs)
meta = trazo([(.17 * math.cos(a * math.pi / 24), 0, .17 * math.sin(a * math.pi / 24)) for a in range(48)], .011, True); hijo(meta, crt); meta.location = (.40, -.185, 3.12)
def perilla(p, r=.15, mat='negro'):
    hijo(torno('per', [(0, .17), (r * .72, .17), (r * .8, .15), (r * .86, .05), (r * 1.25, .035), (r * 1.3, .0)], M[mat], 64, p, (math.pi / 2, 0, 0)), crt)
    a = rng.uniform(-1, 1.6); hijo(caja('ind', (.018, .01, r * .7), (p[0] + math.sin(a) * r * .4, p[1] - .172, p[2] + math.cos(a) * r * .4), M['crema'], 0, (0, a, 0)), crt)
    for k in range(9):
        a = -2.2 + k * .55; hijo(caja('mar', (.012, .006, .05), (p[0] + math.sin(a) * r * 1.65, p[1] + .004, p[2] + math.cos(a) * r * 1.65), M['grafito'], 0, (0, a, 0)), crt)
for i in range(4): perilla((1.72, -.07, 3.7 - i * .62), .13)
for i in range(5): perilla((-1.5 + i * .62, -.07, .62), .12, 'negro' if i % 2 else 'gris')
for i in range(2): hijo(torno('foco', [(0, .09), (.05, .08), (.075, .04), (.08, 0)], (luzmat('ambar', (1., .32, .05), 5.) if i == 0 else M['rojo']), 40, (1.62 + i * .26, -.07, .62), (math.pi / 2, 0, 0)), crt)
for x in (-2.0, 2.0):
    for z in (.32, 4.05): hijo(torno('tp', [(0, .02), (.05, .018), (.06, 0)], M['acero'], 24, (x, -.07, z), (math.pi / 2, 0, 0)), crt)
# ---------- lo que hay sobre la mesa ----------
def hojas(pos, giro, n=5, t=(2.15, 2.78), mat='papel'):
    for i in range(n):
        o = nuevo('hoja', [((x / 10 - .5) * t[0], (y / 12 - .5) * t[1], .012 * i + .010 + .02 * noise.noise(Vector((x * .22 + i * 3, y * .2, i))) + (.05 * max(0, x - 7) ** 1.5 * max(0, y - 9) * .22 if i == n - 1 else 0)) for y in range(13) for x in range(11)], [(y * 11 + x, y * 11 + x + 1, y * 11 + x + 12, y * 11 + x + 11) for y in range(12) for x in range(10)], M[mat])
        o.location = (pos[0] + rng.uniform(-.05, .05), pos[1] + rng.uniform(-.05, .05), 0); o.rotation_euler = (0, 0, giro + rng.uniform(-.05, .05)); o.modifiers.new('s', 'SOLIDIFY').thickness = .004
    return o
plano = hojas((-1.55, .95), .22, 4)
def linea(ps, r=.006, ciclo=False):
    cu = D.curves.new('li', 'CURVE'); cu.dimensions = '3D'; cu.bevel_depth = r; s = cu.splines.new('POLY'); s.points.add(len(ps) - 1); s.use_cyclic_u = ciclo
    for a, p in zip(s.points, ps): a.co = (p[0], p[1], 0, 1)
    o = D.objects.new('li', cu); bpy.context.scene.collection.objects.link(o); cu.materials.append(M['tinta']); o.scale = (1, 1, .15); o.location = (0, 0, .062); return hijo(o, plano)
# dibujo a lapiz del mouse en el papel
linea([(-.7, .3), (.3, .3), (.3, .95), (-.7, .95)], ciclo=True); linea([(-.7, .95), (-.5, 1.12), (.5, 1.12), (.3, .95)]); linea([(.5, 1.12), (.5, .47), (.3, .3)])
linea([(.10 + .08 * math.cos(a / 3), .50 + .08 * math.sin(a / 3)) for a in range(19)], ciclo=True); linea([(-.5 + .14 * math.cos(a / 4), -.45 + .14 * math.sin(a / 4)) for a in range(25)], ciclo=True); linea([(.2 + .14 * math.cos(a / 4), -.45 + .05 * math.sin(a / 4)) for a in range(25)], ciclo=True)
linea([(-.75, -.1), (.55, -.1)], .004); linea([(-.75, -.8), (.55, -.8)], .004)
for i in range(4): linea([(-.75, -.95 - i * .09), (.2 + rng.uniform(-.2, .3), -.95 - i * .09)], .004)
lap = vacio('lapiz', (-1.0, .02, .075)); lap.rotation_euler = (0, 0, .62)
hijo(torno('mad', [(.036, -.78), (.036, .55)], M['amarillo'], 6, giro=(0, math.pi / 2, 0)), lap); hijo(torno('pun', [(.036, .55), (.011, .74)], M['viruta'], 30, giro=(0, math.pi / 2, 0)), lap); hijo(torno('gra', [(.011, .74), (0, .79)], M['grafito'], 20, giro=(0, math.pi / 2, 0)), lap); hijo(torno('cas', [(.038, -.90), (.040, -.87), (.038, -.84), (.040, -.81), (.037, -.78)], M['laton'], 30, giro=(0, math.pi / 2, 0)), lap); hijo(torno('gom', [(0, -1.0), (.03, -.99), (.036, -.96), (.036, -.88)], M['rosa'], 30, giro=(0, math.pi / 2, 0)), lap)
taza = vacio('taza', (2.0, 1.9, 0)); hijo(torno('tz', [(0, .03), (.30, .03), (.33, .0), (.36, .02), (.40, .2), (.415, .85), (.41, .93), (.395, .94), (.385, .92), (.375, .3), (.33, .09), (0, .08)], M['ceramica'], 96), taza); hijo(torno('cf', [(0, .74), (.379, .74)], M['cafe'], 64), taza); hijo(tubo('asa', [(.39, 0, .74), (.62, 0, .70), (.64, 0, .38), (.40, 0, .24)], .048, M['ceramica']), taza); taza.rotation_euler = (0, 0, -.5)
for i, (c, t, g) in enumerate((('verde', (2.3, 1.6, .30), .1), ('rojo', (2.1, 1.5, .24), -.06), ('crema', (2.0, 1.45, .20), .16))): caja('libro', t, (-2.3, 3.35, .15 + (0, .275, .50)[i]), M[c], .03, (0, 0, g)); caja('hojasl', (t[0] - .08, t[1] - .03, t[2] - .07), (-2.27, 3.30, .15 + (0, .275, .50)[i]), M['papel'], .005, (0, 0, g))
# ---------- fondo ----------
caja('pared', (30, .2, 14), (0, 9.6, 6), M['pared'], 0)
for z in (2.6, 5.2): caja('rep', (12, 1.1, .14), (-5.5, 8.9, z), M['mesa'], .02)
x = -11
while x < .2:
    a = rng.uniform(.18, .42); h = rng.uniform(1.4, 2.0); caja('lb', (a - .02, .95, h), (x, 8.85, 2.67 + h / 2), M[rng.choice(['verde', 'rojo', 'crema', 'gris', 'papel2', 'tinta'])], .02, (0, rng.uniform(-.03, .03), 0)); x += a
# ---------- taller: solo se ve en la toma 3 ----------
T3 = []
formon = vacio('formon'); hijo(caja('hoja', (.95, .20, .032), (.0, 0, 0), M['acero2'], .004), formon)
fi = nuevo('filo', [(-.475, -.1, -.016), (-.475, .1, -.016), (-.475, .1, .016), (-.475, -.1, .016), (-.60, -.1, -.016), (-.60, .1, -.016)], [(0, 1, 2, 3), (3, 2, 5, 4), (0, 4, 5, 1), (0, 3, 4), (1, 5, 2)], M['acero2'], False); hijo(fi, formon)
hijo(torno('mango', [(0, .45), (.05, .45), (.07, .47), (.075, .52), (.066, .56), (.085, .75), (.098, 1.0), (.092, 1.25), (.075, 1.38), (.08, 1.42), (.07, 1.46), (0, 1.47)], M['viruta'], 48, giro=(0, math.pi / 2, 0), pos=(0, 0, 0)), formon)
T3.append(formon); rizos = []
for i in range(34):
    o = viruta(rng, M['viruta'], rng.uniform(.05, .13), rng.uniform(1.6, 3.6), rng.uniform(.04, .08)); a = rng.uniform(0, 6.28); d = rng.uniform(.62, 1.9)
    o.location = (d * math.cos(a), d * math.sin(a) * .8, rng.uniform(.07, .12)); o.rotation_euler = (rng.uniform(1.2, 1.9), rng.uniform(-.4, .4), rng.uniform(0, 6.3)); T3.append(o)
for i in range(9):
    o = viruta(rng, M['viruta'], rng.uniform(.05, .10), rng.uniform(1.8, 3.2), rng.uniform(.04, .065)); o['s'] = i * .28; o['v'] = (rng.uniform(-.9, -.25), rng.uniform(-.5, .3), rng.uniform(.9, 1.7)); o['g'] = (rng.uniform(-7, 7), rng.uniform(-7, 7), rng.uniform(-7, 7)); rizos.append(o); T3.append(o)
aserrin = []
for i in range(260):
    q = rng.uniform(.004, .012); o = nuevo('as', [(-q, -q, 0), (q * 2, -q * .6, 0), (q, q, q), (-q, q * .5, q * .6)], [(0, 1, 2), (0, 2, 3), (0, 3, 1), (1, 3, 2)], M['viruta'], False); a = rng.uniform(0, 6.3); d = rng.gauss(0, .9); o.location = (d * math.cos(a), d * math.sin(a), .001); T3.append(o)
# polvo en el aire
polvo = []; mp = N('polvo'); mp.pon(color=(.9, .8, .6), rug=.9, emi=(1., .72, .42), emis=.5)
for i in range(70):
    o = torno('p', [(0, .004), (.004, 0), (0, -.004)], mp.m, 6); o['b'] = (rng.uniform(-1.6, 1.8), rng.uniform(-1.4, 2.2), rng.uniform(.2, 2.6)); polvo.append(o)

# ---------- luz: sol por la persiana, lampara calida y el verde del monitor ----------
w = D.worlds.new('w'); bpy.context.scene.world = w; w.use_nodes = True; bg = w.node_tree.nodes.get('Background') or w.node_tree.nodes.new('ShaderNodeBackground'); bg.inputs[0].default_value = (.20, .27, .38, 1); bg.inputs[1].default_value = .10
sol = D.lights.new('sol', 'SUN'); sol.energy = 7.5; sol.color = (1., .74, .45); sol.angle = .012; so = D.objects.new('sol', sol); bpy.context.scene.collection.objects.link(so)
dirs = Vector((.80, .30, -.52)).normalized(); so.rotation_euler = dirs.to_track_quat('-Z', 'Y').to_euler()
# persiana: tablillas entre el sol y la mesa
pers = vacio('persiana', tuple(Vector((0, .6, 0)) - dirs * 9)); pers.rotation_euler = dirs.to_track_quat('-Z', 'Y').to_euler()
for i in range(34): hijo(caja('tab', (14, .30, .02), (0, -8 + i * .50, 0), M['oscuro'], 0), pers)
hijo(caja('marco', (.5, 17, .05), (.6, 0, .1), M['oscuro'], 0), pers)
relleno = area((-3.2, -3.0, 3.4), (0, .3, .3), (2.4, 1.6), 95, (1., .80, .58)); contra = area((2.6, 3.6, 2.6), (0, 0, .4), (.7, 2.2), 70, (.70, .85, 1.)); arriba = area((0, 1.5, 6.5), (0, .5, 0), 4., 60, (.95, .92, .85)); fondo = area((-6, 5, 6), (-4, 9, 3.5), 2., 160, (1., .62, .30))
luzp = area((.1, 4.55, 2.5), (.1, 0, .4), 2.2, 26, (.25, 1., .5)); luzp.visible_glossy = False; luzp.visible_camera = False; luzp.visible_transmission = False
cam = camara()

# cola: cable en tubo; se rehace en cada cuadro para que ondule
cable = tubo('cable', [(0, 0, 0)] * 8, .030, M['goma'])
def pon_cable(p, ang, onda, t):
    c, s = math.cos(ang), math.sin(ang); a = lambda x, y, z: (p[0] + x * c - y * s, p[1] + x * s + y * c, p[2] + z)
    pts = [a(-.52, .02, .24), a(-.64, .02, .235)]
    for i in range(6):
        k = i + 1; y = onda * math.sin(k * 1.15 - t * 2.4) * (.16 + .10 * k); q = a(-.64 - .42 * k, .02 + y, 0); z = .031 if k > 1 else .06; pts.append((q[0], q[1], max(z, q[2] - p[2] + (.031 if k > 1 else .07))))
    for b, q in zip(cable.data.splines[0].bezier_points, pts): b.co = q
def ver(os, si):
    for o in os:
        o.hide_render = not si
        for h in o.children_recursive: h.hide_render = not si

def cuadro(t):
    i = next((k for k, (a, b) in enumerate(TOMAS) if a <= t < b), len(TOMAS) - 1); a, b = TOMAS[i]; u = t - a; k = u / (b - a)
    raton.location = (0, 0, 0); raton.rotation_euler = (0, 0, 0); boton.location.z = .512; ang = 0; onda = .55; r1.rotation_euler = r2.rotation_euler = (0, 0, 0); cp = (0, 0, 0)
    ver(T3, i == 2); ver([lap], i != 2); cable.hide_render = i in (2, 3); ver([aro, boton], i != 2)
    curs.location = (-.9, -.185, 1.9); cuad.location = (-.95, -.185, 2.75); luzp.data.energy = 26; relleno.data.energy = 95; contra.data.energy = 34
    if i == 0:   # aparece el objeto: muy de cerca y se abre
        ang = -.62; raton.rotation_euler.z = ang; q = suave(t, -.6, 3.9)
        mira(cam, va(q, 0, 1, (.30, -1.95, 1.02), (.95, -3.55, 1.75)), va(q, 0, 1, (.10, -.20, .44), (.0, .10, .40)), t, enfoque=va(q, 0, 1, (.26, -.33, .5), (.10, -.30, .42))); cam.data.lens = 62; cam.data.dof.aperture_fstop = .55
    elif i == 1:  # 1964: el mouse se mueve y el cursor lo sigue
        mx = -.55 + 1.0 * suave(u, 1.4, 2.7) - .28 * suave(u, 3.3, 4.2); my = -.15 + .55 * suave(u, 1.9, 3.0) - .22 * suave(u, 3.4, 4.3); raton.location = (mx, my, 0); ang = math.pi / 2 * -1 + .12 * math.sin(u * 1.3); raton.rotation_euler.z = ang; cp = (mx, my, 0)
        r1.rotation_euler.z = -mx * 5; r2.rotation_euler.z = my * 5
        curs.location = (-.25 + (mx + .05) * 1.35, -.185, 2.30 + (my) * 1.55); cuad.location = (-.95, -.185, 3.0); q = suave(u, -.8, 5.9); onda = .35
        mira(cam, va(q, 0, 1, (-.35, -3.9, 1.75), (.28, -3.45, 1.85)), va(q, 0, 1, (.05, 2.0, 1.12), (.10, 2.0, 1.12)), t, enfoque=va(suave(u, 1.9, 3.0), 0, 1, (mx, my - .4, .45), (.1, 4.9, 2.5))); cam.data.lens = 34; cam.data.dof.aperture_fstop = .55; luzp.data.energy = 60
    elif i == 2:  # el taller: formon y virutas
        ang = .5; raton.rotation_euler.z = ang; gol = .10 * suave((u % .95), .0, .55) - .10 * suave((u % .95), .62, .95)
        d = Vector((-math.cos(ang), -math.sin(ang), 0)); p0 = Vector((.62, .22, .60)) + d * (.24 + gol * 1.6); formon.location = p0; formon.rotation_euler = (0, -.30, ang)
        for o in rizos:
            s = u - o['s'] + .5; o.hide_render = s < 0
            if s >= 0: v = o['v']; g = o['g']; z = .56 + v[2] * s - 4.6 * s * s; piso = z < .08; s2 = s if not piso else (v[2] + math.sqrt(v[2] ** 2 + 4 * 4.6 * .48)) / 9.2; o.location = (.05 + v[0] * s2, -.05 + v[1] * s2, max(.08, z)); o.rotation_euler = (g[0] * s2, g[1] * s2, g[2] * s2)
        q = k; mira(cam, va(q, 0, 1, (-1.75, -1.75, .95), (-1.25, -2.15, 1.15)), (.05, .0, .38), t, enfoque=(.05, -.18, .56)); cam.data.lens = 52; cam.data.dof.aperture_fstop = .6; relleno.data.energy = 60; contra.data.energy = 75
    elif i == 3:  # las dos ruedas: el mouse recostado, girando
        raton.location = (0, .30, .37); raton.rotation_euler = (-math.pi / 2 - .16, 0, .16); r1.rotation_euler.z = u * 4.4; r2.rotation_euler.z = u * 3.4
        mira(cam, va(k, 0, 1, (.95, -3.05, 1.25), (.40, -3.3, .95)), (.0, .1, .40), t, enfoque=(-.06, -.05, .37)); cam.data.lens = 58; cam.data.dof.aperture_fstop = .6; relleno.data.energy = 260
    elif i == 4:  # un solo boton: se oprime
        ang = -.35; raton.rotation_euler.z = ang; h = suave(u, .45, .55) - suave(u, .72, .86); boton.location.z = .512 - .026 * h
        c, s = math.cos(ang), math.sin(ang); q = Vector((bx * c - by * s, bx * s + by * c, .575)); mira(cam, tuple(q + Vector(va(k, 0, 1, (-.72, -1.22, .66), (-.55, -1.10, .54)))), tuple(q + Vector((-.03, 0, -.03))), t, .003, tuple(q)); cam.data.lens = 60; cam.data.dof.aperture_fstop = .42
    else:  # la cola: vista alta, el cable ondula; y cierre
        T = t - TOMAS[5][0]; ang = -.85 + .10 * math.sin(T * .9); raton.location = (.42 - .06 * T * (T < 4.3) - .26 * (T >= 4.3), -.28, 0); raton.rotation_euler.z = ang; cp = tuple(raton.location); onda = .75; q = suave(T, 0, 4.2); q2 = suave(T, 4.2, 11.5)
        ps = va(q, 0, 1, (2.0, -2.35, 1.25), (.9, -3.3, 3.3)); at = va(q, 0, 1, (.35, -.25, .25), (-.05, .28, .1)); ps = va(q2, 0, 1, ps, (.5, -3.7, 2.5)); at = va(q2, 0, 1, at, (.05, .9, .75))
        mira(cam, ps, at, t, enfoque=(raton.location.x, -.30, .4)); cam.data.lens = 46; cam.data.dof.aperture_fstop = .75; relleno.data.energy = 170
    if i not in (2, 3): pon_cable(cp if i else (0, 0, 0), ang, onda, t if i != 1 else t * .3)
    for j, o in enumerate(polvo):
        x, y, z = o['b']; o.location = (x + .12 * math.sin(t * .35 + j), y + .10 * math.sin(t * .28 + j * 2), .1 + (z - t * .05 * (1 + j % 3)) % 2.6)

if __name__ == '__main__':
    fuera, A, B, P, ESC, MU = sys.argv[1], int(sys.argv[2]), int(sys.argv[3]), int(sys.argv[4]), int(sys.argv[5]), int(sys.argv[6]); os.makedirs(fuera, exist_ok=True); s = salida(ESC, MU)
    import time
    for f in range(A, B, P):
        z = time.time(); cuadro(f / FPS); s.render.filepath = os.path.join(os.path.abspath(fuera), f'{f:05d}.png'); bpy.ops.render.render(write_still=True); print('CUADRO', f, round(time.time() - z, 1), flush=True)
