# Realismo en Blender (Cycles) hecho solo con codigo: materiales, objetos y camara reutilizables.
# 1 unidad = 10 cm. No se descarga ningun modelo ni textura.
import bpy, math, random
from mathutils import Vector, noise
D = bpy.data

def limpia():
    bpy.ops.wm.read_factory_settings(use_empty=True)

class N:
    """Atajo para armar materiales por nodos."""
    def __init__(s, nombre):
        s.m = D.materials.new(nombre); s.m.use_nodes = True; s.t = s.m.node_tree; s.n = s.t.nodes
        s.b = next(x for x in s.n if x.type == 'BSDF_PRINCIPLED'); s.out = next(x for x in s.n if x.type == 'OUTPUT_MATERIAL')
    def a(s, tipo, **k):
        x = s.n.new('ShaderNode' + tipo)
        for q, v in k.items(): setattr(x, q, v)
        return x
    def l(s, o, i): s.t.links.new(o, i)
    def coord(s, esc=(1, 1, 1), giro=(0, 0, 0), pos=(0, 0, 0)):
        c = s.a('TexCoord'); m = s.a('Mapping'); m.inputs['Scale'].default_value = esc; m.inputs['Rotation'].default_value = giro; m.inputs['Location'].default_value = pos
        s.l(c.outputs['Object'], m.inputs['Vector']); return m.outputs[0]
    def ruido(s, v, esc=5, det=4, rug=.55, dist=0):
        x = s.a('TexNoise'); s.l(v, x.inputs['Vector']); x.inputs['Scale'].default_value = esc; x.inputs['Detail'].default_value = det; x.inputs['Roughness'].default_value = rug; x.inputs['Distortion'].default_value = dist
        return x.outputs[0]
    def rampa(s, f, puntos, interp='LINEAR'):
        r = s.a('ValToRGB'); e = r.color_ramp; e.interpolation = interp
        while len(e.elements) > 1: e.elements.remove(e.elements[-1])
        for i, (p, c) in enumerate(puntos):
            if not isinstance(c, (tuple, list)): c = (c, c, c)
            q = e.elements[0] if i == 0 else e.elements.new(p); q.position = p; q.color = (*c[:3], 1)
        s.l(f, r.inputs[0]); return r.outputs[0]
    def mate(s, op, a, b=0., c=0.):
        x = s.a('Math', operation=op)
        for i, v in enumerate((a, b, c)):
            if isinstance(v, (int, float)): x.inputs[i].default_value = v
            else: s.l(v, x.inputs[i])
        return x.outputs[0]
    def mezcla(s, f, a, b, modo='MIX'):
        x = s.a('MixRGB', blend_type=modo)
        for i, v in enumerate((f, a, b)):
            if isinstance(v, (int, float)): x.inputs[i].default_value = v if i == 0 else (v, v, v, 1)
            elif isinstance(v, tuple): x.inputs[i].default_value = (*v[:3], 1)
            else: s.l(v, x.inputs[i])
        return x.outputs[0]
    def relieve(s, alto, fuerza=.3, dist=.01, previo=None):
        b = s.a('Bump'); b.inputs['Strength'].default_value = fuerza; b.inputs['Distance'].default_value = dist; s.l(alto, b.inputs['Height'])
        if previo: s.l(previo, b.inputs['Normal'])
        return b.outputs[0]
    def pon(s, **k):
        nom = {'color': 'Base Color', 'metal': 'Metallic', 'rug': 'Roughness', 'normal': 'Normal', 'coat': 'Coat Weight', 'coatr': 'Coat Roughness', 'sss': 'Subsurface Weight', 'trans': 'Transmission Weight', 'ior': 'IOR', 'emi': 'Emission Color', 'emis': 'Emission Strength', 'aniso': 'Anisotropic', 'alfa': 'Alpha', 'sheen': 'Sheen Weight'}
        for q, v in k.items():
            i = s.b.inputs[nom[q]]
            if isinstance(v, (int, float)): i.default_value = v
            elif isinstance(v, tuple): i.default_value = (*v[:3], 1)
            else: s.l(v, i)
        return s

def madera(nombre, claro, oscuro, esc=1., centro=(0, -1.1, -1.6), anillos=9., rug=.42, sucio=.35, veta_z=0.):
    """Madera maciza: anillos del tronco en 3D (la testa y los lados coinciden), fibra, poros y desgaste. Veta a lo largo de X."""
    s = N(nombre); v = s.coord((esc, esc, esc), (0, 0, veta_z), centro)
    deform = s.ruido(s.coord((.35 * esc, 1.3 * esc, 1.3 * esc)), 1.6, 3, .5)
    x = s.a('SeparateXYZ'); s.l(v, x.inputs[0])
    r = s.mate('SQRT', s.mate('ADD', s.mate('POWER', x.outputs[1], 2.), s.mate('POWER', x.outputs[2], 2.)))
    r = s.mate('ADD', r, s.mate('MULTIPLY', deform, .20))
    fr = s.mate('FRACT', s.mate('MULTIPLY', r, anillos))
    anillo = s.rampa(fr, [(0, 0), (.62, .38), (.9, 1), (1, .05)])
    fibra = s.ruido(s.coord((1.2 * esc, 55 * esc, 55 * esc)), 1.5, 5, .65)
    poro = s.rampa(s.ruido(s.coord((5 * esc, 95 * esc, 95 * esc)), 1.2, 2, .5), [(.30, 1), (.40, 0)])
    mancha = s.ruido(s.coord((.8 * esc, 1.6 * esc, 1.6 * esc)), 1.3, 5, .6)
    c = s.mezcla(anillo, claro, oscuro)
    c = s.mezcla(.55, c, s.rampa(fibra, [(.25, .42), (.72, 1.0)]), 'MULTIPLY')
    c = s.mezcla(s.mate('MULTIPLY', poro, .55), c, tuple(q * .28 for q in oscuro))
    c = s.mezcla(s.mate('MULTIPLY', s.rampa(mancha, [(.42, 0), (.72, 1)]), sucio), c, tuple(q * .35 for q in oscuro))
    # aristas gastadas: mas claras
    g = s.a('NewGeometry'); arista = s.rampa(g.outputs['Pointiness'], [(.505, 0), (.56, 1)]); c = s.mezcla(s.mate('MULTIPLY', arista, .35), c, tuple(min(1, q * 1.25) for q in claro))
    ray = s.rampa(s.ruido(s.coord((2.2 * esc, 26 * esc, 9 * esc), (0, 0, .5)), 1.8, 2, .5), [(.66, 0), (.70, 1)])
    ru = s.mate('ADD', s.mate('MULTIPLY', fibra, .28), rug - .14)
    ru = s.mate('ADD', ru, s.mate('MULTIPLY', mancha, .12))
    n = s.relieve(fibra, .28, .006); n = s.relieve(poro, -.5 if False else .35, -.004, n); n = s.relieve(ray, .25, -.004, n)
    s.pon(color=c, rug=ru, normal=n, coat=.12, coatr=.3); return s.m

def metal(nombre, color=(.62, .61, .58), rug=.24, rayas=(1, 60, 60), oxido=.25):
    s = N(nombre); f = s.ruido(s.coord(rayas), 3, 4, .6); m = s.ruido(s.coord((1, 1, 1)), 6, 6, .65)
    ox = s.mate('MULTIPLY', s.rampa(m, [(.52, 0), (.72, 1)]), oxido)
    s.pon(color=s.mezcla(ox, color, (.16, .09, .05)), metal=1., rug=s.mate('ADD', s.mate('MULTIPLY', f, .2), s.mate('ADD', rug - .08, s.mate('MULTIPLY', ox, .4))), normal=s.relieve(f, .12, .003)); return s.m

def pintura(nombre, color, rug=.42, grano=.12, desgaste=.35, base=(.10, .09, .08)):
    s = N(nombre); g = s.ruido(s.coord((1, 1, 1)), 60, 3, .5); m = s.ruido(s.coord((1, 1, 1)), 3.2, 8, .7)
    geo = s.a('NewGeometry'); ar = s.rampa(geo.outputs['Pointiness'], [(.52, 0), (.6, 1)])
    d = s.mate('MULTIPLY', s.mate('MULTIPLY', ar, s.rampa(m, [(.45, 0), (.6, 1)])), desgaste * 2.4)
    c = s.mezcla(.35, color, s.rampa(m, [(.3, .55), (.7, 1.)]), 'MULTIPLY')
    s.pon(color=s.mezcla(s.mate('MINIMUM', d, 1.), c, base), rug=s.mate('ADD', s.mate('MULTIPLY', m, .25), rug - .12), normal=s.relieve(g, grano, .004)); return s.m

def plastico(nombre, color, rug=.3, sss=0., coat=.3):
    s = N(nombre); m = s.ruido(s.coord((1, 1, 1)), 9, 7, .7); g = s.ruido(s.coord((1, 1, 1)), 70, 2, .5)
    s.pon(color=s.mezcla(.22, color, s.rampa(m, [(.35, .5), (.65, 1.)]), 'MULTIPLY'), rug=s.mate('ADD', s.mate('MULTIPLY', m, .3), rug - .15), normal=s.relieve(g, .05, .002), sss=sss, coat=coat, coatr=.12)
    s.b.inputs['Subsurface Radius'].default_value = (.08, .02, .01); return s.m

def papel(nombre, color=(.80, .74, .60)):
    s = N(nombre); f = s.ruido(s.coord((1, 1, 1)), 45, 5, .6); m = s.ruido(s.coord((1, 1, 1)), .9, 6, .65)
    s.pon(color=s.mezcla(s.rampa(m, [(.45, 0), (.75, .5)]), color, (.52, .40, .24)), rug=.85, normal=s.relieve(f, .15, .004)); return s.m

def vidrio(nombre, color=(1, 1, 1), rug=.02):
    s = N(nombre); s.pon(color=color, trans=1., rug=rug, ior=1.48); return s.m
def luzmat(nombre, color, f):
    s = N(nombre); s.pon(color=(0, 0, 0), emi=color, emis=f); return s.m

# ---------- formas ----------
def nuevo(nombre, verts, caras, mat=None, suave=True):
    me = D.meshes.new(nombre); me.from_pydata([tuple(v) for v in verts], [], caras); me.update()
    o = D.objects.new(nombre, me); bpy.context.scene.collection.objects.link(o)
    if mat: me.materials.append(mat)
    if suave:
        for p in me.polygons: p.use_smooth = True
    return o
def bisel(o, r=.03, seg=4, ang=.6):
    b = o.modifiers.new('b', 'BEVEL'); b.width = r; b.segments = seg; b.limit_method = 'ANGLE'; b.angle_limit = ang; b.harden_normals = True; return o
def caja(nombre, t, pos=(0, 0, 0), mat=None, r=.03, giro=(0, 0, 0), seg=4):
    x, y, z = [q / 2 for q in t]
    o = nuevo(nombre, [(a * x, b * y, c * z) for a in (-1, 1) for b in (-1, 1) for c in (-1, 1)], [(0, 1, 3, 2), (4, 6, 7, 5), (0, 4, 5, 1), (2, 3, 7, 6), (0, 2, 6, 4), (1, 5, 7, 3)], mat)
    o.location = pos; o.rotation_euler = giro
    if r: bisel(o, r, seg)
    return o
def torno(nombre, perfil, mat=None, seg=96, pos=(0, 0, 0), giro=(0, 0, 0), r=0):
    """Pieza torneada: perfil [(radio, z)...] alrededor de Z."""
    v = []; c = []; n = len(perfil)
    for i in range(seg):
        a = 2 * math.pi * i / seg; v += [(p * math.cos(a), p * math.sin(a), z) for p, z in perfil]
    for i in range(seg):
        j = (i + 1) % seg
        for k in range(n - 1): c.append((i * n + k, j * n + k, j * n + k + 1, i * n + k + 1))
    o = nuevo(nombre, v, c, mat); o.location = pos; o.rotation_euler = giro
    w = o.modifiers.new('w', 'WELD'); w.merge_threshold = .0005
    if r: bisel(o, r, 3, .5)
    return o
def tubo(nombre, puntos, radio, mat, ciclo=False, res=24):
    cu = D.curves.new(nombre, 'CURVE'); cu.dimensions = '3D'; cu.bevel_depth = radio; cu.bevel_resolution = 5; cu.resolution_u = res; cu.use_fill_caps = True
    s = cu.splines.new('BEZIER'); s.bezier_points.add(len(puntos) - 1); s.use_cyclic_u = ciclo
    for b, p in zip(s.bezier_points, puntos): b.co = p; b.handle_left_type = b.handle_right_type = 'AUTO'
    o = D.objects.new(nombre, cu); bpy.context.scene.collection.objects.link(o); cu.materials.append(mat); return o
def viruta(rng, mat, ancho=.16, vueltas=2.2, r0=.10):
    """Rizo de madera cepillada: cinta delgada enrollada."""
    n = 70; v = []; c = []; paso = rng.uniform(.02, .16); r1 = r0 * rng.uniform(.35, .7)
    for i in range(n + 1):
        t = i / n; a = t * vueltas * 2 * math.pi; r = r0 + (r1 - r0) * t; w = ancho * (1 - .5 * t ** 3) * (1 + .12 * math.sin(a * 2.3)); z = paso * vueltas * t
        for q in (-.5, .5): v.append((r * math.cos(a), r * math.sin(a), z + q * w + .01 * math.sin(9 * t + q * 4)))
    for i in range(n): c.append((2 * i, 2 * i + 2, 2 * i + 3, 2 * i + 1))
    o = nuevo('viruta', v, c, mat); s = o.modifiers.new('s', 'SOLIDIFY'); s.thickness = .004; return o
def hijo(h, p):
    h.parent = p; return h
def vacio(nombre='grupo', pos=(0, 0, 0)):
    o = D.objects.new(nombre, None); bpy.context.scene.collection.objects.link(o); o.location = pos; return o

# ---------- luz, camara y salida ----------
def area(pos, hacia, tam, fuerza, color=(1, 1, 1), forma=None):
    l = D.lights.new('area', 'AREA'); l.energy = fuerza; l.color = color; l.size = tam if not isinstance(tam, tuple) else tam[0]
    if isinstance(tam, tuple): l.shape = 'RECTANGLE'; l.size_y = tam[1]
    o = D.objects.new('area', l); bpy.context.scene.collection.objects.link(o); o.location = pos; o.rotation_euler = (Vector(hacia) - Vector(pos)).to_track_quat('-Z', 'Y').to_euler(); return o
def camara(lente=60, f=.35):
    c = D.cameras.new('cam'); c.lens = lente; c.sensor_width = 36; c.sensor_fit = 'VERTICAL'; c.sensor_height = 36; c.dof.use_dof = True; c.dof.aperture_fstop = f; c.dof.aperture_blades = 7; c.clip_start = .02
    o = D.objects.new('cam', c); bpy.context.scene.collection.objects.link(o); bpy.context.scene.camera = o; return o
def mira(cam, pos, a, t=0, mano=.006, enfoque=None, giro=0):
    """Apunta la camara con un temblor de mano muy leve."""
    q = lambda k: noise.noise(Vector((t * .45, k * 7.3, 1.7))) * mano
    p = Vector(pos) + Vector((q(1), q(2), q(3))); a2 = Vector(a) + Vector((q(4), q(5), q(6))) * 1.4
    cam.location = p; r = (a2 - p).to_track_quat('-Z', 'Y').to_euler(); cam.rotation_euler = r
    if giro: cam.rotation_euler.rotate_axis('Z', giro)
    cam.data.dof.focus_distance = (Vector(enfoque if enfoque else a) - p).length
def salida(esc=100, muestras=64, hilos=0):
    s = bpy.context.scene; s.render.engine = 'CYCLES'; c = s.cycles; c.device = 'CPU'; c.samples = muestras; c.use_adaptive_sampling = True; c.adaptive_threshold = .02
    c.use_denoising = True; c.denoiser = 'OPENIMAGEDENOISE'; c.denoising_input_passes = 'RGB_ALBEDO_NORMAL'; c.max_bounces = 7; c.diffuse_bounces = 3; c.glossy_bounces = 4; c.transmission_bounces = 5; c.caustics_reflective = False; c.caustics_refractive = False; c.sample_clamp_indirect = 6; c.blur_glossy = .6
    s.render.resolution_x = 1080; s.render.resolution_y = 1920; s.render.resolution_percentage = esc; s.render.use_persistent_data = True
    s.view_settings.view_transform = 'AgX'; s.view_settings.look = 'AgX - Medium High Contrast'; s.render.image_settings.file_format = 'PNG'; s.render.image_settings.color_mode = 'RGB'; s.render.film_transparent = False
    return s
def suave(t, a, b):
    x = min(1, max(0, (t - a) / (b - a))); return x * x * (3 - 2 * x)
def va(t, a, b, x, y):
    k = suave(t, a, b); return tuple(p + (q - p) * k for p, q in zip(x, y)) if isinstance(x, tuple) else x + (y - x) * k
