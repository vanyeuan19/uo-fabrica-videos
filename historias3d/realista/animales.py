# Gato y perro realistas hechos solo con codigo: cuerpo por esferas fundidas, pelo de verdad (curvas) y ojos humedos. 1 unidad = 10 cm.
# Cada parte (cuerpo, cabeza, orejas, cola) es un objeto con su pelo: se animan girando la parte; el pelo tapa las uniones.
import bpy, math, random
import numpy as np
from mathutils import Vector, Matrix, noise
from base import *

def funde(nombre, bolas, paso=.035, k=14.):
    """Superficie suave de elipsoides [(centro, radios)...]: metabolas -> malla."""
    mb = D.metaballs.new(nombre); mb.resolution = mb.render_resolution = paso; mb.threshold = .35; o = D.objects.new(nombre, mb); bpy.context.scene.collection.objects.link(o)
    for b in bolas:
        c, r = b[0], b[1]; e = mb.elements.new(type='ELLIPSOID'); m = max(r); e.co = c; e.radius = m * 1.55; e.size_x, e.size_y, e.size_z = [q / m for q in r]; e.stiffness = 2.
        if len(b) > 2: e.rotation = b[2].to_quaternion() if hasattr(b[2], 'to_quaternion') else b[2]
    bpy.context.view_layer.update(); dg = bpy.context.evaluated_depsgraph_get(); me = D.meshes.new_from_object(o.evaluated_get(dg)); D.objects.remove(o); p = D.objects.new(nombre, me); bpy.context.scene.collection.objects.link(p)
    for q in me.polygons: q.use_smooth = True
    return p

def pelo_mat(nombre):
    s = N(nombre); a = s.a('Attribute', attribute_name='color'); h = s.n.new('ShaderNodeBsdfHairPrincipled'); h.model = 'CHIANG'; h.parametrization = 'COLOR'
    i = s.a('HairInfo'); v = s.rampa(i.outputs['Random'], [(0, .72), (1, 1.18)]); pu = s.rampa(i.outputs['Intercept'], [(0, .55), (.45, .95), (1, 1.12)])
    s.l(s.mezcla(1., s.mezcla(1., a.outputs['Color'], v, 'MULTIPLY'), pu, 'MULTIPLY'), h.inputs['Color'])
    for q, z in (('Roughness', .34), ('Radial Roughness', .5), ('Coat', .0), ('Random Roughness', .2)):
        if q in h.inputs: h.inputs[q].default_value = z
    s.l(h.outputs[0], s.out.inputs[0]); return s.m

def pelo(o, n, largo, color, peina, mat, semilla=1, grueso=.0055, caida=.35, desorden=.18, quita=None, seg=6):
    """Pelo sobre la malla o. largo(p, n)->u; color(p, n)->rgb; peina(p, n)->direccion. Todo en coordenadas del objeto."""
    me = o.data; me.calc_loop_triangles(); V = np.array([v.co for v in me.vertices]); NV = np.array([v.normal for v in me.vertices]); T = np.array([t.vertices for t in me.loop_triangles])
    A = np.linalg.norm(np.cross(V[T[:, 1]] - V[T[:, 0]], V[T[:, 2]] - V[T[:, 0]]), axis=1); g = np.random.default_rng(semilla); q = g.choice(len(T), n, p=A / A.sum()); u, v = g.random(n), g.random(n); w = u + v > 1; u[w], v[w] = 1 - u[w], 1 - v[w]
    P = V[T[q, 0]] * (1 - u - v)[:, None] + V[T[q, 1]] * u[:, None] + V[T[q, 2]] * v[:, None]; Nn = NV[T[q, 0]] * (1 - u - v)[:, None] + NV[T[q, 1]] * u[:, None] + NV[T[q, 2]] * v[:, None]; Nn /= np.linalg.norm(Nn, axis=1)[:, None] + 1e-9
    if quita is not None: s = ~quita(P, Nn); P, Nn = P[s], Nn[s]; n = len(P)
    L = np.broadcast_to(largo(P, Nn), n).copy(); C = color(P, Nn); F = peina(P, Nn); F = F - Nn * (F * Nn).sum(1)[:, None]; F /= np.linalg.norm(F, axis=1)[:, None] + 1e-9
    # mechones: puntos vecinos comparten desviacion
    mz = np.array([noise.noise_vector(Vector(p) * 5.5) for p in P]); mf = np.array([noise.noise_vector(Vector(p) * 17.) for p in P])
    L *= .75 + .45 * g.random(n) + .25 * mz[:, 0]; R = F + mz * desorden * 1.6 + mf * desorden * 1.5 + g.normal(0, desorden * .45, (n, 3)); t = np.linspace(0, 1, seg)[None, :, None]
    base_ = P[:, None, :] - Nn[:, None, :] * .01; lev = .42 * t - .22 * t * t; X = base_ + (Nn[:, None, :] * lev + R[:, None, :] * (.18 * t + .74 * t * t ** .25)) * L[:, None, None]; X[:, :, 2] -= (caida * L[:, None] * t[..., 0] ** 2.2)
    h = D.hair_curves.new(o.name + '_pelo'); h.add_curves([seg] * n); h.position_data.foreach_set('vector', X.astype(np.float32).ravel())
    r = h.attributes.get('radius') or h.attributes.new('radius', 'FLOAT', 'POINT'); r.data.foreach_set('value', (grueso * np.broadcast_to((1 - .86 * t[..., 0] ** 1.6), (n, seg))).astype(np.float32).ravel())
    c = h.attributes.new('color', 'FLOAT_COLOR', 'CURVE'); c.data.foreach_set('color', np.concatenate([np.clip(C, 0, 1), np.ones((n, 1))], 1).astype(np.float32).ravel())
    ho = D.objects.new(o.name + '_pelo', h); bpy.context.scene.collection.objects.link(ho); h.materials.append(mat); ho.parent = o; return ho

def ruido3(P, e, k=0): return np.array([noise.noise(Vector((p[0] * e + k, p[1] * e, p[2] * e))) for p in P])
def lerp(a, b, k): return np.asarray(a)[None, :] * (1 - k[:, None]) + np.asarray(b)[None, :] * k[:, None]
def esc(x, a, b): q = np.clip((x - a) / (b - a), 0, 1); return q * q * (3 - 2 * q)

NAR, NAR2, CRE, BLA = (.62, .27, .075), (.36, .115, .022), (.80, .56, .33), (.86, .78, .66)
def piel(nombre, c, sss=.1, rug=.6): return plastico(nombre, c, rug, sss, .05)

def ojo(r, iris, iris2, rendija=False):
    """Globo con iris, pupila y cornea; mira hacia -Y."""
    g = vacio('ojo'); s = N('iris'); v = s.coord(); x = s.a('SeparateXYZ'); s.l(v, x.inputs[0]); d = s.mate('SQRT', s.mate('ADD', s.mate('POWER', x.outputs[0], 2.), s.mate('POWER', x.outputs[2], 2.)))
    if rendija: pu = s.mate('SQRT', s.mate('ADD', s.mate('POWER', s.mate('MULTIPLY', x.outputs[0], 1.45), 2.), s.mate('POWER', x.outputs[2], 2.)))
    else: pu = d
    fi = s.ruido(s.coord((14 / r, 3 / r, 14 / r)), .35, 4, .6); c = s.mezcla(fi, iris, iris2); c = s.mezcla(s.rampa(s.mate('DIVIDE', d, r), [(.0, 0), (.80, 0), (.90, 1)]), c, (.012, .008, .005)); c = s.mezcla(s.rampa(s.mate('DIVIDE', pu, r), [(.50, 1), (.55, 0)]), c, (.002, .002, .002))
    s.pon(color=c, rug=.25, coat=1., coatr=.02); bpy.ops.mesh.primitive_uv_sphere_add(segments=64, ring_count=32, radius=r); o = bpy.context.object; o.data.materials.append(s.m)
    for q in o.data.polygons: q.use_smooth = True
    hijo(o, g); return g
