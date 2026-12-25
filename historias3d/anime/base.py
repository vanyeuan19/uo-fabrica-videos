"""Motor de anime en Blender sin tarjeta gráfica (25 dic 2026). Cycles entrega color, luz directa, normales y profundidad;
el dibujo plano, la tinta y el sol se arman después en tinta.py. Todas las piezas son mallas que se recalculan por cuadro (Din)."""
import bpy, math, random, numpy as np
from mathutils import Vector, Matrix
sin, cos, pi = math.sin, math.cos, math.pi
def limpiar(): bpy.ops.wm.read_factory_settings(use_empty=True); _m.clear(); DIN.clear()
_m = {}; DIN = []; GR = {}
def lin(h):
    h = h.lstrip('#'); c = [int(h[i:i+2], 16)/255 for i in (0, 2, 4)]
    return tuple((x/12.92 if x <= .04045 else ((x+.055)/1.055)**2.4) for x in c) + (1,)
def mat(col=None, img=None, luz=0, vc=False):
    k = (col, id(img) if img else 0, luz, vc)
    if k in _m: return _m[k]
    m = bpy.data.materials.new('m'); m.use_nodes = True; nt = m.node_tree; N, L = nt.nodes, nt.links; N.clear(); o = N.new('ShaderNodeOutputMaterial')
    s = N.new('ShaderNodeEmission' if luz else 'ShaderNodeBsdfDiffuse'); L.new(s.outputs[0], o.inputs[0])
    if luz: s.inputs[1].default_value = luz
    if img:
        t = N.new('ShaderNodeTexImage'); t.image = img; t.extension = 'EXTEND'; L.new(t.outputs[0], s.inputs[0])
    elif vc:
        t = N.new('ShaderNodeVertexColor'); t.layer_name = 'c'; L.new(t.outputs[0], s.inputs[0])
    else: s.inputs[0].default_value = lin(col)
    _m[k] = m; return m
def obj(n, v, f, m=None, idx=1, suave=True, uv=None, col=None, grupo='fondo'):
    me = bpy.data.meshes.new(n); v = np.asarray(v, float); me.from_pydata(v.tolist(), [], [tuple(int(i) for i in q) for q in f]); 
    if suave: me.polygons.foreach_set('use_smooth', [True]*len(me.polygons))
    if uv is not None:
        l = me.uv_layers.new(name='u'); ix = np.empty(len(me.loops), int); me.loops.foreach_get('vertex_index', ix); l.data.foreach_set('uv', np.asarray(uv, np.float32)[ix].ravel())
    if col is not None:
        a = me.color_attributes.new('c', 'FLOAT_COLOR', 'POINT'); a.data.foreach_set('color', np.asarray(col, np.float32).ravel())
    me.update(); o = bpy.data.objects.new(n, me); bpy.context.scene.collection.objects.link(o); o.pass_index = idx
    if m: me.materials.append(m)
    GR.setdefault(grupo, []).append(o); return o
def mueve(o, v): o.data.vertices.foreach_set('co', np.asarray(v, np.float32).ravel()); o.data.update()
def marcos(P, eje=None):
    """ejes que acompañan a la curva sin torcerse"""
    P = np.asarray(P, float); T = np.gradient(P, axis=0); T /= np.linalg.norm(T, axis=1)[:, None]+1e-9
    r = np.array([1., 0, 0]) if abs(T[0][0]) < .8 else np.array([0, 1., 0]); r = r if eje is None else np.asarray(eje, float); U = []; u = r-T[0]*(r@T[0]); u /= np.linalg.norm(u)
    for t in T: u = u-t*(u@t); u = u/(np.linalg.norm(u)+1e-9); U.append(u)
    U = np.array(U); return P, U, np.cross(T, U)
def anillos(P, rx, ry=None, eje=None, k=14, gir=0, onda=None):
    P, U, W = marcos(P, eje); m = len(P); rx = np.broadcast_to(rx, m); ry = rx if ry is None else np.broadcast_to(ry, m); a = np.arange(k)*2*pi/k+gir
    ca, sa = np.cos(a)[None, :, None], np.sin(a)[None, :, None]; q = 1 if onda is None else onda(a)[..., None]
    return (P[:, None]+(U[:, None]*ca*rx[:, None, None]+W[:, None]*sa*ry[:, None, None])*q).reshape(-1, 3)
def caras(m, k, tapa=True):
    f = [(i*k+j, i*k+(j+1) % k, (i+1)*k+(j+1) % k, (i+1)*k+j) for i in range(m-1) for j in range(k)]
    return f+([tuple(reversed(range(k))), tuple((m-1)*k+j for j in range(k))] if tapa else [])
def redondo(m, r, a=.12, b=.12):
    t = np.linspace(0, 1, m); q = np.ones(m); q = np.where(t < a, np.sqrt(np.clip(1-(1-t/a)**2, .02, 1)), q); q = np.where(t > 1-b, np.sqrt(np.clip(1-((t-1+b)/b)**2, .02, 1)), q); return q*(r(t) if callable(r) else r)
def bez(p0, p1, p2, p3, n=14):
    t = np.linspace(0, 1, n)[:, None]; p0, p1, p2, p3 = map(lambda p: np.asarray(p, float), (p0, p1, p2, p3)); return (1-t)**3*p0+3*(1-t)**2*t*p1+3*(1-t)*t*t*p2+t**3*p3
def suaviza(P, n=18):
    """curva suave que pasa por los puntos"""
    P = np.asarray(P, float); m = len(P); Q = np.vstack([2*P[0]-P[1], P, 2*P[-1]-P[-2]]); o = []
    for x in np.linspace(0, m-1-1e-6, n):
        i = int(x); t = x-i; a, b, c, d = Q[i:i+4]; o.append(.5*(2*b+(c-a)*t+(2*a-5*b+4*c-d)*t*t+(3*b-a-3*c+d)*t**3))
    return np.array(o)
def din(n, fn, m, f, idx=1, grupo='personajes', **k):
    o = obj(n, fn(0), f, m, idx, grupo=grupo, **k); DIN.append((o, fn)); return o
def tubo(n, fn, m, k=14, idx=1, grupo='personajes', **q):
    """fn(t) -> (puntos, rx[, ry])"""
    r = fn(0); return din(n, lambda t: anillos(*fn(t), k=k, **q), m, caras(len(r[0]), k), idx, grupo)
def cuadro(t):
    for o, fn in DIN:
        if not o.hide_render: mueve(o, fn(t))
def caja(n, c, s, m, idx=1, rot=0, bisel=0, grupo='fondo', uv=None):
    x, y, z = [q/2 for q in s]; v = np.array([[a*x, b*y, d*z] for d in (-1, 1) for a, b in ((-1, -1), (1, -1), (1, 1), (-1, 1))]); R = np.array([[cos(rot), -sin(rot), 0], [sin(rot), cos(rot), 0], [0, 0, 1]])
    o = obj(n, v@R.T+np.array(c), [(3, 2, 1, 0), (4, 5, 6, 7), (0, 1, 5, 4), (1, 2, 6, 5), (2, 3, 7, 6), (3, 0, 4, 7)], m, idx, False, grupo=grupo)
    if uv:
        l = o.data.uv_layers.new(name='u')
        for p in o.data.polygons:
            for q, u in zip(p.loop_indices, ((0, 0), (1, 0), (1, 1), (0, 1))): l.data[q].uv = u
    if bisel: b = o.modifiers.new('b', 'BEVEL'); b.width = bisel; b.segments = 3
    return o
def torno(n, perfil, loc, m, k=28, idx=1, grupo='fondo', onda=None):
    P = np.array([(0, 0, z) for r, z in perfil], float); a = np.arange(k)*2*pi/k; r = np.array([p[0] for p in perfil])[:, None]*(1 if onda is None else onda(a)[None])
    v = np.stack([r*np.cos(a), r*np.sin(a), np.repeat(P[:, 2:], k, 1)], -1).reshape(-1, 3)+np.array(loc); return obj(n, v, caras(len(perfil), k), m, idx, grupo=grupo)
def imagen(n, arr):
    """arr: alto×ancho×4 uint8 sRGB"""
    h, w = arr.shape[:2]; i = bpy.data.images.get(n) or bpy.data.images.new(n, w, h, alpha=True); i.pixels.foreach_set((arr[::-1].astype(np.float32)/255).ravel()); i.update(); return i
def camara(pos, mira, lente=50, giro=0):
    s = bpy.context.scene
    if not s.camera: c = bpy.data.objects.new('cam', bpy.data.cameras.new('cam')); s.collection.objects.link(c); s.camera = c; c.data.sensor_fit = 'VERTICAL'; c.data.sensor_height = 36
    c = s.camera; d = Vector(mira)-Vector(pos); c.location = pos; q = d.to_track_quat('-Z', 'Y'); c.rotation_euler = (q.to_matrix() @ Matrix.Rotation(giro, 3, 'Z')).to_euler(); c.data.lens = lente
def prepara(w=1080, h=1920, esc=100, mu=6, sol=(.42, -.72, .50)):
    s = bpy.context.scene; s.render.engine = 'CYCLES'; c = s.cycles; c.device = 'CPU'; c.samples = mu; c.use_adaptive_sampling = False; c.use_denoising = False; c.max_bounces = 0; c.filter_width = 1.1; c.transparent_max_bounces = 2
    s.render.use_persistent_data = False; s.render.film_transparent = True; s.render.resolution_x = w; s.render.resolution_y = h; s.render.resolution_percentage = esc; s.view_settings.view_transform = 'Raw'
    l = bpy.data.objects.new('sol', bpy.data.lights.new('sol', 'SUN')); l.data.energy = pi; l.data.angle = 0; l.rotation_euler = Vector(sol).to_track_quat('Z', 'Y').to_euler(); s.collection.objects.link(l)
    v = s.view_layers[0]; v.use_pass_diffuse_color = v.use_pass_diffuse_direct = v.use_pass_normal = v.use_pass_z = v.use_pass_object_index = v.use_pass_emit = True
    im = s.render.image_settings
    if hasattr(im, 'media_type'): im.media_type = 'MULTI_LAYER_IMAGE'
    im.file_format = 'OPEN_EXR_MULTILAYER'; im.color_depth = '16'; im.exr_codec = 'ZIP'
def dibuja(ruta): s = bpy.context.scene; s.render.filepath = ruta; bpy.ops.render.render(write_still=True)
