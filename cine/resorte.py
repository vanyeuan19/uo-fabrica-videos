# Escena de prueba con calidad de cine: un resorte de metal baja una escalera mexicana (barro y azulejo propio).
# Uso: python resorte.py salida/ ini fin [escala%] [muestras]
import bpy, math, sys, os, random
from mathutils import Vector
out, a, b = sys.argv[1], int(sys.argv[2]), int(sys.argv[3]); esc = int(sys.argv[4]) if len(sys.argv) > 4 else 100; mu = int(sys.argv[5]) if len(sys.argv) > 5 else 72
paso_f = int(sys.argv[6]) if len(sys.argv) > 6 else 1
FPS = 24; NF = 168; CIC = 17.0            # cuadros por escalon
RUN, RISE, NST = .22, .15, 15
R, N, TH, SEP = .057, 58, .00185, .0084   # radio, vueltas, grosor apilado, separacion en el arco
os.makedirs(out, exist_ok=True)
bpy.ops.wm.read_factory_settings(use_empty=True); sc = bpy.context.scene; D = bpy.data
def nodo(nt, t, **k):
    n = nt.nodes.new(t)
    for x, v in k.items():
        if x.startswith('i_'): n.inputs[x[2:].replace('_', ' ')].default_value = v
        else: setattr(n, x, v)
    return n
def mat(nom, col=(.8, .8, .8), rug=.5, met=0):
    m = D.materials.new(nom); m.use_nodes = True; p = m.node_tree.nodes['Principled BSDF']
    p.inputs['Base Color'].default_value = (*col, 1); p.inputs['Roughness'].default_value = rug; p.inputs['Metallic'].default_value = met; return m, m.node_tree, p
def ruido_mat(nom, c1, c2, esc_, rug=(.45, .75), bump=.15, det=8, mapeo=(1, 1, 1)):
    m, nt, p = mat(nom); tc = nodo(nt, 'ShaderNodeTexCoord'); mp = nodo(nt, 'ShaderNodeMapping'); mp.inputs['Scale'].default_value = mapeo
    n = nodo(nt, 'ShaderNodeTexNoise', i_Scale=esc_, i_Detail=det, i_Roughness=.62); r = nodo(nt, 'ShaderNodeValToRGB'); r.color_ramp.elements[0].color = (*c1, 1); r.color_ramp.elements[1].color = (*c2, 1); r.color_ramp.elements[0].position = .33; r.color_ramp.elements[1].position = .68
    mr = nodo(nt, 'ShaderNodeMapRange'); mr.inputs['To Min'].default_value = rug[0]; mr.inputs['To Max'].default_value = rug[1]
    f = nodo(nt, 'ShaderNodeTexNoise', i_Scale=esc_ * 9, i_Detail=6); bu = nodo(nt, 'ShaderNodeBump', i_Strength=bump, i_Distance=.002); L = nt.links.new
    geo = nodo(nt, 'ShaderNodeNewGeometry')
    L(geo.outputs['Position'], mp.inputs['Vector']); L(mp.outputs[0], n.inputs['Vector']); L(mp.outputs[0], f.inputs['Vector'])
    L(n.outputs[0], r.inputs[0]); L(r.outputs[0], p.inputs['Base Color']); L(n.outputs[0], mr.inputs['Value']); L(mr.outputs[0], p.inputs['Roughness']); L(f.outputs[0], bu.inputs['Height']); L(bu.outputs[0], p.inputs['Normal']); return m
def malla(nom, v, f, m, suave=False, uv=None):
    me = D.meshes.new(nom); me.from_pydata(v, [], f); me.update(); o = D.objects.new(nom, me); sc.collection.objects.link(o)
    if m: me.materials.append(m)
    if suave: me.polygons.foreach_set('use_smooth', [True] * len(me.polygons))
    if uv:
        u = me.uv_layers.new()
        for i, x in enumerate(uv): u.data[i].uv = x
    return o
def caja(nom, x0, x1, y0, y1, z0, z1, m, bis=.004):
    v = [(x, y, z) for x in (x0, x1) for y in (y0, y1) for z in (z0, z1)]
    o = malla(nom, v, [(0, 1, 3, 2), (4, 6, 7, 5), (0, 4, 5, 1), (2, 3, 7, 6), (0, 2, 6, 4), (1, 5, 7, 3)], m)
    if bis: q = o.modifiers.new('b', 'BEVEL'); q.width = bis; q.segments = 3; q.limit_method = 'NONE'; o.data.polygons.foreach_set('use_smooth', [True] * 6)
    return o
# ---- azulejo propio (dibujado aqui) ----
import numpy as np
def azulejo(k, n=512):
    y, x = np.mgrid[0:n, 0:n] / (n - 1) * 2 - 1; r = np.hypot(x, y); t = np.arctan2(y, x); g = np.array
    im = np.ones((n, n, 3)) * g([.86, .83, .74]); azul = g([.015, .07, .30]); ama = g([.88, .47, .03]); ver = g([.03, .27, .17]); roj = g([.55, .07, .03])
    def pon(m, c): im[m] = c
    if k == 0:
        pon(r < .80 + .10 * np.cos(8 * t), azul); pon(r < .66 + .10 * np.cos(8 * t), g([.86, .83, .74])); pon(r < .50 * np.abs(np.cos(4 * t)) ** .5 + .05, ama); pon(r < .20, azul); pon(r < .10, ama)
    elif k == 1:
        d = np.abs(x) + np.abs(y); pon(np.abs(d - 1) < .10, ver); pon(np.abs(d - .72) < .045, azul); pon(r < .42 * np.abs(np.cos(2 * t)) ** .6 + .06, azul); pon(r < .14, ama)
    else:
        pon((np.minimum(np.abs(np.hypot(np.abs(x) - 1, np.abs(y) - 1) - .72), 9) < .07), azul); pon(np.hypot(np.abs(x) - 1, np.abs(y) - 1) < .34, ama); pon(r < .36 + .09 * np.cos(6 * t), roj); pon(r < .15, ama)
    e = np.maximum(np.abs(x), np.abs(y)) > .965; im[e] = [.33, .30, .25]
    I = D.images.new('az%d' % k, n, n); I.pixels.foreach_set(np.dstack([np.clip(im, 0, 1) ** (1 / 2.2), np.ones((n, n))]).astype('f').ravel()); I.pack(); return I
az = []
for k in range(3):
    m, nt, p = mat('azulejo%d' % k, rug=.13); ti = nodo(nt, 'ShaderNodeTexImage', image=azulejo(k)); L = nt.links.new; L(ti.outputs[0], p.inputs['Base Color'])
    n = nodo(nt, 'ShaderNodeTexNoise', i_Scale=14); bu = nodo(nt, 'ShaderNodeBump', i_Strength=.12, i_Distance=.003); L(n.outputs[0], bu.inputs['Height']); L(bu.outputs[0], p.inputs['Normal'])
    p.inputs['Coat Weight'].default_value = .7; p.inputs['Coat Roughness'].default_value = .05; az.append(m)
barro = ruido_mat('barro', (.27, .085, .035), (.50, .20, .095), 7, (.42, .7), .25)
muro = ruido_mat('muro', (.60, .26, .055), (.78, .39, .10), 3.2, (.7, .95), .5)
muro2 = ruido_mat('zoclo', (.02, .10, .20), (.035, .16, .29), 4, (.6, .9), .4)
junta = ruido_mat('junta', (.22, .19, .15), (.34, .30, .24), 20)
# ---- escalera (baja hacia +x) ----
Y0, Y1 = -.62, .30
def zpiso(i): return -i * RISE
def xc(i): return i * RUN
random.seed(4)
for i in range(-3, NST):
    x0, x1, z = xc(i) - RUN / 2, xc(i) + RUN / 2, zpiso(i)
    caja('cuerpo', x0 - .02, x1 - .012, Y0, Y1, z - RISE - .4, z - .028, junta, 0)
    w = (Y1 - Y0) / 4
    for j in range(4): caja('losa', x0 - .004, x1 + .012, Y0 + j * w + .0015, Y0 + (j + 1) * w - .0015, z - .026 + random.uniform(-.0006, .0006), z + (0 if j == 2 else random.uniform(-.0008, 0)), barro, .005)
    s = RISE - .030; n = int((Y1 - Y0) / s) + 1
    for j in range(n):
        yb = Y0 + j * s; ya = min(yb + s - .0012, Y1); 
        if ya - yb < .01: continue
        xx = x1 - .008; zt = z - .028; zb = zt - s
        malla('az', [(xx, yb, zb), (xx, ya, zb), (xx, ya, zt), (xx, yb, zt)], [(0, 1, 2, 3)], az[(i + j) % 3 if i % 2 else (i // 2) % 3], uv=[(0, 0), ((ya - yb) / s, 0), ((ya - yb) / s, 1), (0, 1)])
xa, xb = -1.4, xc(NST) + 1
malla('muro', [(xa, Y1, -4), (xb, Y1, -4), (xb, Y1, 3), (xa, Y1, 3)], [(0, 3, 2, 1)], muro)
sl = -RISE / RUN
malla('zoclo', [(xa, Y1 - .006, xa * sl + .08 - 1), (xb, Y1 - .006, xb * sl + .08 - 1), (xb, Y1 - .006, xb * sl + .20), (xa, Y1 - .006, xa * sl + .20)], [(0, 3, 2, 1)], muro2)
malla('piso', [(-6, -6, -2.6), (8, -6, -2.6), (8, 6, -2.6), (-6, 6, -2.6)], [(0, 1, 2, 3)], barro)
# ---- macetas con agave ----
hoja, nt, p = mat('hoja', (.06, .20, .12), .42); p.inputs['Subsurface Weight'].default_value = .15
n_ = nodo(nt, 'ShaderNodeTexNoise', i_Scale=30); cr = nodo(nt, 'ShaderNodeValToRGB'); cr.color_ramp.elements[0].color = (.025, .11, .07, 1); cr.color_ramp.elements[1].color = (.13, .30, .17, 1); nt.links.new(n_.outputs[0], cr.inputs[0]); nt.links.new(cr.outputs[0], p.inputs['Base Color'])
vid = [ruido_mat('maceta%d' % i, c, tuple(x * 1.5 for x in c), 9, (.3, .5), .1) for i, c in enumerate([(.02, .13, .32), (.42, .13, .05), (.45, .25, .02)])]
def torno(perf, x, y, z, m, seg=64):
    v = [(x + r * math.cos(2 * math.pi * k / seg), y + r * math.sin(2 * math.pi * k / seg), z + h) for r, h in perf for k in range(seg)]
    f = [(i * seg + k, i * seg + (k + 1) % seg, (i + 1) * seg + (k + 1) % seg, (i + 1) * seg + k) for i in range(len(perf) - 1) for k in range(seg)]
    return malla('torno', v, f, m, True)
def agave(x, y, z, e, sem):
    rd = random.Random(sem); torno([(.0, 0), (.055 * e, 0), (.075 * e, .10 * e), (.085 * e, .105 * e), (.085 * e, .125 * e), (.074 * e, .125 * e), (.070 * e, .105 * e), (0, .105 * e)], x, y, z, vid[sem % 3])
    for c in range(30):
        an = c * 2.399963; q = c / 30; lar = (.19 - .08 * q) * e; inc = math.radians(18 + 62 * q + rd.uniform(-6, 6)); v = []; S = 14
        for i in range(S + 1):
            t = i / S; w = .017 * e * (math.sin(math.pi * min(1, t * .85 + .22)) ** .8) * (1 - t ** 5); g = inc + t * .35 * (1 - q); d = lar * t; rr = d * math.cos(g) + .008 * e; h = d * math.sin(g) + .11 * e
            for s, u in ((-1, .35), (0, 0), (1, .35)): v.append((x + rr * math.cos(an) - s * w * math.sin(an) , y + rr * math.sin(an) + s * w * math.cos(an), z + h + u * w))
        o = malla('hoja', v, [(i * 3 + k, i * 3 + k + 1, i * 3 + k + 4, i * 3 + k + 3) for i in range(S) for k in (0, 1)], hoja, True); so = o.modifiers.new('s', 'SOLIDIFY'); so.thickness = .0035 * e; ss = o.modifiers.new('u', 'SUBSURF'); ss.levels = ss.render_levels = 1
for i, e, s in ((1, .95, 1), (4, 1.1, 2), (7, .9, 3), (9, 1.15, 4), (12, 1, 5)): agave(xc(i) - .01, .19, zpiso(i), e, s)
# ---- resorte ----
acero, nt, p = mat('plastico', (.8, .2, .2), .24); p.inputs['Subsurface Weight'].default_value = .12; p.inputs['Subsurface Radius'].default_value = (.004, .003, .002); p.inputs['Coat Weight'].default_value = .5; p.inputs['Coat Roughness'].default_value = .08
at = nodo(nt, 'ShaderNodeAttribute', attribute_name='arco'); nt.links.new(at.outputs['Color'], p.inputs['Base Color'])
ARCO = [(1.0, .02, .22), (1.0, .06, .10), (1.0, .30, .01), (1.0, .72, .01), (.42, .85, .03), (.02, .72, .30), (.01, .60, .72), (.02, .42, .80), (1.0, .03, .38)]
def bez(P0, T0, P1, T1, n=160):
    h = (P1 - P0).length * (.34 + .61 * (1 - T0.dot(T1)) / 2); A, B, C, E = P0, P0 + T0 * h, P1 - T1 * h, P1; r = []
    for i in range(n + 1): t = i / n; u = 1 - t; r.append(A * u ** 3 + B * 3 * u * u * t + C * 3 * u * t * t + E * t ** 3)
    return r
def sm(x): x = max(0, min(1, x)); return x * x * (3 - 2 * x)
def linea(fr):
    """centros y tangentes por vuelta (indice material) en el plano xz"""
    g = fr / CIC; k = int(g // 1); ta = g - k; k0 = k; V = Vector
    ab = zpiso(k0 + 1); xB = xc(k0 + 1); C1 = .46
    if ta < C1: # A y B en el piso: pasan vueltas de A a B
        f = sm(ta / C1) ; L = .40; est = 0
    else: u = (ta - C1) / (1 - C1); u = u * .55 + sm(u) * .45; f = 1; est = 1
    def arco(nA, nB):
        if est == 0: P0 = V((xc(k0), zpiso(k0) + nA * TH)); T0 = V((0, 1)); P1 = V((xB, ab + nB * TH)); T1 = V((0, -1))
        else:
            al = math.pi * (1 - u); P1 = V((xB, ab + nB * TH)); T1 = V((0, -1)); dz = RISE * (1 - 2 * u); amp = .165
            P0 = V((xB + RUN * math.cos(al), ab + dz + (amp + nB * TH * .7) * math.sin(al)))
            an = math.radians(270 - 360 * u); T0 = -V((math.cos(an), math.sin(an)))
        return bez(P0, T0, P1, T1)
    nA = nB = N * .3
    for _ in range(6):
        c = arco(nA, nB); Lg = [0]
        for i in range(1, len(c)): Lg.append(Lg[-1] + (c[i] - c[i - 1]).length)
        nar = min(N * .93, Lg[-1] / SEP); resto = N - nar; nB = resto * f; nA = resto * (1 - f)
    M = N * 40; pts = []; 
    for i in range(M + 1):
        q = i / 40
        if nA > 1e-6 and q <= nA: pts.append((V((xc(k0), zpiso(k0) + q * TH)), V((0, 1)))); continue
        if q >= N - nB: pts.append((V((xB, ab + (N - q) * TH)), V((0, -1)))); continue
        w = (q - nA) / nar; w = w + .13 * math.sin(2 * math.pi * w) / (2 * math.pi) * -1; s = w * Lg[-1]
        lo, hi = 0, len(Lg) - 1
        while hi - lo > 1:
            mi = (lo + hi) // 2
            if Lg[mi] <= s: lo = mi
            else: hi = mi
        t = (s - Lg[lo]) / max(1e-9, Lg[hi] - Lg[lo]); p_ = c[lo].lerp(c[hi], t)
        a0 = c[max(0, lo - 1)]; a1 = c[min(len(c) - 1, hi + 1)]; pts.append((p_, (a1 - a0).normalized()))
    if k0 % 2: pts = [(p_, -t) for p_, t in reversed(pts)]
    # suaviza tangentes para que no haya quiebres entre pila y arco
    T = [t for _, t in pts]; K = 60; out_ = []; ac = [V((0, 0))]
    for t in T: ac.append(ac[-1] + t)
    for i, (p_, t) in enumerate(pts):
        lo, hi = max(0, i - K), min(len(T), i + K + 1); m = ac[hi] - ac[lo]; out_.append((p_, m.normalized() if m.length > 1e-6 else t))
    return out_
YS = -.115
def malla_resorte(fr):
    pts = linea(fr); v = []; f = []; wr, wt = .0052, .00078
    for i, (c, t) in enumerate(pts):
        th = 2 * math.pi * i / 40; n = Vector((-t.y, t.x)); rad = Vector((n.x * math.cos(th), math.sin(th), n.y * math.cos(th))); ax = Vector((t.x, 0, t.y)); C = Vector((c.x, YS, c.y + .0006))
        for (dr, da) in ((-wr, -wt), (wr, -wt), (wr, wt), (-wr, wt)): q = C + rad * (R + dr) + ax * da; v.append(q)
        if i:
            b_ = i * 4; a_ = b_ - 4
            for k in range(4): f.append((a_ + k, a_ + (k + 1) % 4, b_ + (k + 1) % 4, b_ + k))
    return v, f
res = malla('resorte', *malla_resorte(0), acero, True); 
ca = res.data.color_attributes.new('arco', 'FLOAT_COLOR', 'POINT'); nv = len(res.data.vertices); cc = []
for i in range(nv):
    q = i / nv * (len(ARCO) - 1) * .9999; k = int(q); t = q - k; t = t * t * (3 - 2 * t); cc += [ARCO[k][j] * (1 - t) + ARCO[k + 1][j] * t for j in range(3)] + [1]
ca.data.foreach_set('color', cc)
bv = res.modifiers.new('b', 'BEVEL'); bv.width = .0004; bv.segments = 2; bv.limit_method = 'ANGLE'; bv.angle_limit = math.radians(60)
def pone(sc_, *_):
    v, _f = malla_resorte(sc_.frame_current_final if hasattr(sc_, 'frame_current_final') else sc_.frame_current); res.data.vertices.foreach_set('co', [x for q in v for x in q]); res.data.update()
# ---- luz: sol de tarde con sombra de hojas, relleno de cielo ----
def mira(o, a): o.rotation_euler = (Vector(a) - o.location).to_track_quat('-Z', 'Y').to_euler()
su = D.lights.new('sol', 'SUN'); su.energy = 5.2; su.angle = .012; su.color = (1, .74, .46); so = D.objects.new('sol', su); sc.collection.objects.link(so); so.location = (1.5, -3, 2.6); mira(so, (0.2, 0, 0))
dv = Vector((0.2, 0, 0)) - so.location; dv.normalize(); rd = random.Random(9); vv, ff = [], []
for i in range(150):  # hojas fuera de cuadro que dan sombra moteada
    x = rd.uniform(-1, 4.4); base = Vector((x, 0, x * sl + rd.uniform(-.55, .75))) - dv * rd.uniform(1.5, 2.1); an = rd.uniform(0, 6.28); L_ = rd.uniform(.05, .12); u1 = Vector((math.cos(an), .3, math.sin(an))).normalized() * L_; u2 = u1.cross(dv).normalized() * L_ * .2; b_ = len(vv)
    vv += [base - u1, base + u2, base + u1, base - u2]; ff.append((b_, b_ + 1, b_ + 2, b_ + 3))
ho = malla('sombras', vv, ff, hoja); ho.visible_camera = False; ho.visible_glossy = False
def area(nom, loc, a_, e, col, t): l = D.lights.new(nom, 'AREA'); l.energy = e; l.color = col; l.size = t; o = D.objects.new(nom, l); sc.collection.objects.link(o); o.location = loc; mira(o, a_); return o
w = D.worlds.new('w'); sc.world = w; w.use_nodes = True; w.node_tree.nodes['Background'].inputs[0].default_value = (.30, .44, .66, 1); w.node_tree.nodes['Background'].inputs[1].default_value = .42
# ---- camara que lo sigue ----
cam = D.cameras.new('c'); cam.lens = 58; cam.sensor_width = 36; cam.sensor_fit = 'VERTICAL'; cam.sensor_height = 36; cam.dof.use_dof = True; cam.dof.aperture_fstop = 1.1; co = D.objects.new('c', cam); sc.collection.objects.link(co); sc.camera = co
refl = area('contra', (0, 0, 0), (0, 0, 1), 5, (.55, .75, 1), .7)
def sigue(fr):
    g = fr / CIC; x = (g + .42) * RUN; z = x * sl; q = fr / NF
    tgt = Vector((x + .02, YS, z + .085)); az_ = math.radians(-52 + 20 * q); d = 1.12 - .20 * sm(q); al = .16 + .12 * q
    co.location = tgt + Vector((math.cos(az_) * d, math.sin(az_) * d, al)); co.location += Vector((.004 * math.sin(fr * .11), 0, .004 * math.sin(fr * .083 + 1))); mira(co, tgt)
    cam.dof.focus_distance = (co.location - tgt).length - .035
    refl.location = tgt + Vector((-.9, -.5, .55)); mira(refl, tgt)
r = sc.render; r.engine = 'CYCLES'; c = sc.cycles; c.device = 'CPU'; c.samples = mu; c.use_adaptive_sampling = True; c.adaptive_threshold = .02; c.use_denoising = True; c.denoiser = 'OPENIMAGEDENOISE'; c.max_bounces = 6; c.diffuse_bounces = 3; c.glossy_bounces = 4; c.sample_clamp_indirect = 6; c.caustics_reflective = False
r.resolution_x, r.resolution_y, r.resolution_percentage = 1080, 1920, esc; r.fps = FPS; r.use_persistent_data = True
sc.view_settings.view_transform = 'AgX'; sc.view_settings.look = 'AgX - Medium High Contrast'; sc.view_settings.exposure = .35
r.image_settings.file_format = 'PNG' if esc < 100 else 'JPEG'; r.image_settings.quality = 96
lista = list(range(a, b + 1, paso_f))
if os.environ.get('SOLO_VUELO'):  # solo los cuadros con el resorte en el aire, repartidos entre maquinas
    vuelo = [f for f in range(NF) if f / CIC - int(f / CIC) >= .46]; lista = vuelo[a::paso_f]
for fr in lista:
    # desenfoque de movimiento propio no hace falta a 24 fps con obturador corto: el resorte se rehace por cuadro
    sc.frame_set(fr); v, _ = malla_resorte(fr); res.data.vertices.foreach_set('co', [x for q in v for x in q]); res.data.update(); sigue(fr)
    r.filepath = os.path.join(os.path.abspath(out), 'f%04d' % fr); bpy.ops.render.render(write_still=True); print('CUADRO', fr, flush=True)
