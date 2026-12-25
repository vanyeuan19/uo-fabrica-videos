"""Muñecos de fieltro en Blender (sin tarjeta gráfica, gratis). Todo dibujado desde cero.
muneco(cfg) arma un personaje con ropa, pelo de estambre y boca que habla; devuelve sus piezas para animar."""
import bpy, math, random
from mathutils import Vector, Matrix
R = random.Random(7)
def limpiar():
    bpy.ops.wm.read_factory_settings(use_empty=True)
def lin(h):
    h = h.lstrip('#'); c = [int(h[i:i+2], 16)/255 for i in (0, 2, 4)]
    return tuple((x/12.92 if x <= .04045 else ((x+.055)/1.055)**2.4) for x in c) + (1,)
def pon(ob, padre=None, mat=None):
    bpy.context.scene.collection.objects.link(ob)
    if padre: ob.parent = padre
    if mat and ob.data: ob.data.materials.append(mat)
    return ob
def vacio(n, loc=(0, 0, 0), padre=None):
    e = bpy.data.objects.new(n, None); e.location = loc; return pon(e, padre)
_m = {}
def fieltro(col, franjas=None, mejillas=None, esc=1.0):
    """franjas: [(z_desde, z_hasta, color)] en coordenadas de la pieza; mejillas: [(x,y,z,radio)]"""
    k = (col, str(franjas), str(mejillas), esc)
    if k in _m: return _m[k]
    m = bpy.data.materials.new('fieltro'); m.use_nodes = True; nt = m.node_tree; N = nt.nodes; L = nt.links
    b = N['Principled BSDF']; b.inputs['Roughness'].default_value = 1; b.inputs['Specular IOR Level'].default_value = .1
    b.inputs['Sheen Weight'].default_value = .45; b.inputs['Sheen Roughness'].default_value = .45
    tc = N.new('ShaderNodeTexCoord'); base = N.new('ShaderNodeRGB'); base.outputs[0].default_value = lin(col); sal = base.outputs[0]
    def mate(op, a, c):
        n = N.new('ShaderNodeMath'); n.operation = op
        for i, v in enumerate((a, c)):
            if v is None: continue
            if isinstance(v, (int, float)): n.inputs[i].default_value = v
            else: L.new(v, n.inputs[i])
        return n.outputs[0]
    def mezcla(f, a, c2):
        n = N.new('ShaderNodeMix'); n.data_type = 'RGBA'; L.new(f, n.inputs[0]); L.new(a, n.inputs[6])
        if isinstance(c2, tuple): n.inputs[7].default_value = c2
        else: L.new(c2, n.inputs[7])
        return n.outputs[2]
    if franjas:
        s = N.new('ShaderNodeSeparateXYZ'); L.new(tc.outputs['Object'], s.inputs[0])
        for a, z, c in franjas:
            f = mate('MULTIPLY', mate('GREATER_THAN', s.outputs[2], a), mate('LESS_THAN', s.outputs[2], z)); sal = mezcla(f, sal, lin(c))
    for x, y, z, r in (mejillas or []):
        d = N.new('ShaderNodeVectorMath'); d.operation = 'DISTANCE'; L.new(tc.outputs['Object'], d.inputs[0]); d.inputs[1].default_value = (x, y, z)
        mr = N.new('ShaderNodeMapRange'); mr.inputs[1].default_value = r; mr.inputs[2].default_value = r*.25; mr.inputs[4].default_value = .6 if lin(col)[0] > .2 else .3
        L.new(d.outputs['Value'], mr.inputs[0]); sal = mezcla(mr.outputs[0], sal, lin('#d8604f'))
    n1 = N.new('ShaderNodeTexNoise'); n1.inputs['Scale'].default_value = 14*esc; n1.inputs['Detail'].default_value = 8; L.new(tc.outputs['Object'], n1.inputs['Vector'])
    mr = N.new('ShaderNodeMapRange'); mr.inputs[1].default_value = .3; mr.inputs[2].default_value = .7; mr.inputs[3].default_value = .72; mr.inputs[4].default_value = 1.12; L.new(n1.outputs[0], mr.inputs[0])
    mu = N.new('ShaderNodeVectorMath'); mu.operation = 'SCALE'; L.new(sal, mu.inputs[0]); L.new(mr.outputs[0], mu.inputs['Scale']); L.new(mu.outputs[0], b.inputs['Base Color'])
    n2 = N.new('ShaderNodeTexNoise'); n2.inputs['Scale'].default_value = 95*esc; n2.inputs['Detail'].default_value = 5; n2.inputs['Distortion'].default_value = 2.5; L.new(tc.outputs['Object'], n2.inputs['Vector'])
    bu = N.new('ShaderNodeBump'); bu.inputs['Strength'].default_value = .55; bu.inputs['Distance'].default_value = .012; L.new(n2.outputs[0], bu.inputs['Height']); L.new(bu.outputs[0], b.inputs['Normal'])
    m.diffuse_color = lin(col); _m[k] = m; return m
def liso(col, rug=.3, luz=0, metal=0):
    k = ('liso', col, rug, luz, metal)
    if k in _m: return _m[k]
    m = bpy.data.materials.new('liso'); m.use_nodes = True; b = m.node_tree.nodes['Principled BSDF']
    b.inputs['Base Color'].default_value = lin(col); b.inputs['Roughness'].default_value = rug; b.inputs['Metallic'].default_value = metal
    if luz: b.inputs['Emission Color'].default_value = lin(col); b.inputs['Emission Strength'].default_value = luz
    _m[k] = m; return m
PELUSA = 1.0
def pelusa(ob, area, largo=.012, dens=26000):
    """fibras cortas sobre la pieza: es lo que la hace ver de fieltro"""
    if PELUSA <= 0: return
    p = ob.modifiers.new('pelusa', 'PARTICLE_SYSTEM').particle_system; s = p.settings; p.seed = R.randint(1, 999)
    s.type = 'HAIR'; s.count = max(50, int(area*dens*PELUSA*1.7)); s.use_advanced_hair = True; s.hair_length = largo*.62; s.hair_step = 3
    s.brownian_factor = .006; s.factor_random = .006; s.normal_factor = .004; s.root_radius = .5; s.tip_radius = .15; s.radius_scale = .0016; s.length_random = .7; s.render_step = 3
def malla(n, v, f, padre=None, mat=None, suave=True):
    me = bpy.data.meshes.new(n); me.from_pydata([tuple(p) for p in v], [], f); me.update()
    if suave: me.polygons.foreach_set('use_smooth', [True]*len(me.polygons))
    return pon(bpy.data.objects.new(n, me), padre, mat)
def torno(n, perfil, padre=None, mat=None, seg=48, ay=1.0, onda=None):
    v = []; f = []
    for i, (r, z) in enumerate(perfil):
        for j in range(seg):
            a = 2*math.pi*j/seg; rr = r*(1 + (onda(a, i/(len(perfil)-1)) if onda else 0)); v.append((rr*math.cos(a), ay*rr*math.sin(a), z))
    for i in range(len(perfil)-1):
        for j in range(seg):
            k = (j+1) % seg; f.append((i*seg+j, i*seg+k, (i+1)*seg+k, (i+1)*seg+j))
    f.append(tuple(reversed(range(seg)))); f.append(tuple((len(perfil)-1)*seg+j for j in range(seg)))
    return malla(n, v, f, padre, mat)
def bola(n, r, loc=(0, 0, 0), padre=None, mat=None, esc=(1, 1, 1), seg=40):
    p = [(r*math.sin(math.pi*i/(seg//2)) + 1e-5, -r*math.cos(math.pi*i/(seg//2))) for i in range(seg//2+1)]
    o = torno(n, p, padre, mat, seg); o.location = loc; o.scale = esc; return o
def tubo(n, pts, r, padre=None, mat=None, afila=None, res=4):
    c = bpy.data.curves.new(n, 'CURVE'); c.dimensions = '3D'; c.bevel_depth = r; c.bevel_resolution = res; c.use_fill_caps = True
    listas = pts if isinstance(pts[0][0], (list, tuple, Vector)) else [pts]
    for q in listas:
        s = c.splines.new('POLY'); s.points.add(len(q)-1)
        for i, p in enumerate(q):
            s.points[i].co = (*p, 1); s.points[i].radius = afila(i/(len(q)-1)) if afila else 1
        s.use_smooth = True
    return pon(bpy.data.objects.new(n, c), padre, mat)
def area_bola(r): return 4*math.pi*r*r

def muneco(c):
    """cfg: nombre, alto_cuerpo, ancho, cabeza, piel, ropa…; mira hacia -Y"""
    P = {'cfg': c}; raiz = vacio(c['nombre'], c.get('loc', (0, 0, 0))); P['raiz'] = raiz; H = c['cabeza']; A = c['alto']; W = c['ancho']; pat = c.get('piernas', .22)
    piel = c['piel']; zc = pat + A + H*.80
    cuerpo = vacio('cuerpo', (0, 0, 0), raiz); P['cuerpo'] = cuerpo
    # piernas y zapatos
    for s in (-1, 1):
        torno('pierna', [(.062, 0), (.066, .1), (.075, pat+.12)], raiz, fieltro(c.get('pantalon', '#3a4256')), 20).location = (s*W*.38, 0, .03)
        z = bola('zapato', .1, (s*W*.4, -.045, .055), raiz, fieltro(c.get('zapato', '#4b2c1c')), (.82, 1.35, .62)); pelusa(z, .08)
    # cuerpo acampanado
    pr = []
    for i in range(22):
        t = i/21; r = W*(1.0 - .50*t**1.25)*(1 if t > .06 else .93); 
        if t > .88: r *= math.cos((t-.88)/.12*1.05)
        pr.append((r, pat + A*t))
    o = torno('torso', pr, cuerpo, fieltro(c['ropa'], c.get('franjas')), 72, .82, (lambda a, t: .035*math.sin(a*9)*(1-t)) if c.get('falda') else None); pelusa(o, 5*W*A)
    for z in c.get('botones', []): bola('boton', .026, (0, -W*.82*(1.0-.5*((z-pat)/A)**1.25)-.004, z), cuerpo, liso(c.get('boton', '#f1c04a'), .35), (1, .5, 1), 16)
    if c.get('capa'):
        pr = [(W*(1.32-.70*(i/15)**.8), pat*.35 + (A+pat*.60)*i/15) for i in range(16)]; v = []; f = []; n = 40
        for i, (r, z) in enumerate(pr):
            for j in range(n+1):
                a = math.radians(-28 + 236*j/n); rr = r*(1+.03*math.sin(a*11)*(1-i/15)); v.append((rr*math.cos(a), .82*rr*math.sin(a)+.02, z))
        for i in range(15):
            for j in range(n): k = i*(n+1)+j; f.append((k, k+1, k+n+2, k+n+1))
        o = malla('capa', v, f, cuerpo, fieltro(c['capa'])); m = o.modifiers.new('g', 'SOLIDIFY'); m.thickness = .022; pelusa(o, 3*W*A)
        t = tubo('cuello', [(W*.62*math.cos(a), .55*W*math.sin(a), pat+A*.93) for a in [2*math.pi*i/30 for i in range(31)]], .055, cuerpo, fieltro('#f2ece0')); 
        pelusa_curva(t, .09, .03)
    if c.get('bufanda'):
        t = tubo('bufanda', [(W*.60*math.cos(a), .52*W*math.sin(a), pat+A*.945+.012*math.sin(3*a)) for a in [2*math.pi*i/36 for i in range(37)]], .058, cuerpo, fieltro(c['bufanda'])); pelusa_curva(t, .12, .02)
        t = tubo('cola', [(W*.22+.01*i, -W*.50-.05-.012*i, pat+A*.93-.045*i) for i in range(8)], .05, cuerpo, fieltro(c['bufanda'])); pelusa_curva(t, .08, .02)
    # brazos con codo
    for s, nom in ((-1, 'D'), (1, 'I')):
        la = A*.40; h = vacio('hombro'+nom, (s*W*.56, 0, pat+A*.80), cuerpo); h.rotation_euler = (0, -s*.42, 0); m = fieltro(c.get('manga', c['ropa']), c.get('franjas_manga'))
        o = torno('brazo', [(.045, -la), (.078, -la*.95), (.082, -la*.4), (.074, -.02), (.05, .035)], h, m, 24); pelusa(o, .1)
        co = vacio('codo'+nom, (0, 0, -la), h); co.rotation_euler = (-.35, 0, 0)
        o = torno('antebrazo', [(.092, -la*.80), (.088, -la*.72), (.076, -la*.3), (.070, 0), (.045, .045)], co, m, 24); pelusa(o, .1)
        ma = bola('mano', .068, (0, 0, -la*.80-.045), co, fieltro(piel), (.9, .72, 1.05), 24); pelusa(ma, .05, .006)
        bola('pulgar', .028, (-s*.055, -.02, -la*.80-.03), co, fieltro(piel), (.8, .8, 1.3), 16)
        P['hombro'+nom] = h; P['codo'+nom] = co
    # cabeza
    cab = vacio('cabeza', (0, 0, zc - H*.75), cuerpo); P['cabeza'] = cab; C = Vector((0, 0, H*.75)); ex = (1.0, .93, .96)
    def cara(az, el, off=1.0): return C + Vector((H*ex[0]*off*math.sin(az)*math.cos(el), -H*ex[1]*off*math.cos(az)*math.cos(el), H*ex[2]*off*math.sin(el)))
    mj = [tuple(cara(s*.62, -.20)-C) + (H*.27,) for s in (-1, 1)]
    k = bola('craneo', H, C, cab, fieltro(piel, None, [(x/ex[0], y/ex[1], z/ex[2], r) for x, y, z, r in mj]), ex, 64); pelusa(k, area_bola(H), .0055, 22000)
    if PELUSA > 0:   # sin fibras donde van la boca y los ojos
        vg = k.vertex_groups.new(name='cara'); bo = cara(0, c.get('boca_el', -.40)-.08)-C; oj = [cara(q*.36, .10)-C for q in (-1, 1)]
        for v in k.data.vertices:
            p = Vector((v.co.x*ex[0], v.co.y*ex[1], v.co.z*ex[2])); d = p-bo; fuera = (d.x/(H*c.get('boca_an', .30)*1.25))**2+(d.z/(H*.30))**2+(d.y/(H*.5))**2 < 1 or any((p-o).length < H*.15 for o in oj); vg.add([v.index], 0 if fuera else 1, 'REPLACE')
        k.particle_systems[0].vertex_group_density = 'cara'
    bola('nariz', H*c.get('nariz', .13), cara(0, -.08, 1.02), cab, fieltro(c.get('nariz_col', piel)), (1.1, .9, .95), 24)
    for s in (-1, 1):
        e = bola('oreja', H*.17, cara(s*1.52, -.06, 1.02), cab, fieltro(piel), (.5, .8, 1.1), 24)
    ojos = []
    for s in (-1, 1):
        e = bola('ojo', H*c.get('ojo', .115), cara(s*.36, .10, .985), cab, liso('#120c0a', .08), (.92, .6, 1.12), 28); ojos.append(e)
        er = H*c.get('ojo', .115); q = bola('brillo', er*.24, (-er*.36, -er*.80, er*.42), e, liso('#ffffff', .2, 1.0), (1, .6, 1), 12)
    P['ojos'] = ojos; P['ojo_esc'] = tuple(ojos[0].scale)
    cejas = []
    for s in (-1, 1):
        g = c.get('ceja', .017); pv = vacio('ceja', cara(s*.38, .36, 1.02), cab)
        t = tubo('ceja', [tuple(cara(s*(.38+.17*(u-.5)*2), .36+.05*(1-(2*u-1)**2), 1.02)-pv.location) for u in [i/8 for i in range(9)]], g, pv, fieltro(c.get('ceja_col', c['pelo_col'])), lambda u: .45+.55*math.sin(math.pi*min(1, max(0, u*.9+.05)))); pelusa_curva(t, .02, .03 if g > .02 else .012); cejas.append((pv, s))
    P['cejas'] = cejas
    # boca: rejilla sobre la cara con forma clave (0 = cerrada, 1 = abierta)
    bz = c.get('boca_el', -.40); nu, nv = 25, 9; an = c.get('boca_an', .30)
    def boca(ab, dentro, rec=0):
        L = []
        for i in range(nu):
            u = -1 + 2*i/(nu-1); top = bz + .085*u*u
            for j in range(nv):
                w = j/(nv-1); prof = ab*.30*(max(0, 1-u*u))**.55
                L.append(cara(u*an*(1-.18*ab), top - prof*(rec + (1-rec)*w), dentro))
        return L
    fa = [(i*nv+j, (i+1)*nv+j, (i+1)*nv+j+1, i*nv+j+1) for i in range(nu-1) for j in range(nv-1)]; bocas = []
    for nom, d, rec, col in (('boca', 1.024, 0, '#4a1016'), ('lengua', 1.032, .58, '#d9606a')):
        o = malla(nom, boca(0.0, d, rec), fa, cab, fieltro(col)); o.shape_key_add(name='Basis'); ky = o.shape_key_add(name='abre')
        for i, p in enumerate(boca(1.0, d, rec)): ky.data[i].co = p
        bocas.append(ky)
    P['boca'] = bocas
    if not c.get('sin_labio'): tubo('labio', [tuple(cara(u*an*1.02, bz+.085*u*u, 1.024)) for u in [-1+2*i/16 for i in range(17)]], H*.022, cab, fieltro('#7a2a24'), lambda u: .5+.5*math.sin(math.pi*u))
    # pelo de estambre
    pc = fieltro(c['pelo_col'], esc=2.2); g = H*.062
    def arco(a, b, off, n=12, sube=0):
        a = a.normalized(); b = b.normalized(); an_ = a.angle(b); q = []
        for i in range(n):
            t = i/(n-1); d = (a*math.sin((1-t)*an_) + b*math.sin(t*an_))/math.sin(an_); o_ = off + sube*math.sin(math.pi*t)
            q.append(tuple(C + Vector((d.x*H*ex[0]*o_, d.y*H*ex[1]*o_, d.z*H*ex[2]*o_))))
        return q
    pl = c.get('pelo')
    if pl == 'coletas':
        for s in (-1, 1):
            fin = Vector((s*.98, .16, -.10)); L = []
            for i in range(26):
                fi = math.radians(50 + 138*i/25); L.append(arco(Vector((s*.03, -math.cos(fi), math.sin(fi))), fin + Vector((0, R.uniform(-.09, .09), R.uniform(-.09, .09))), 1.045+R.uniform(0, .02)))
            t = tubo('pelo', L, g, cab, pc); pelusa_curva(t, .5, .012)
            b = C + Vector((fin.x*H*1.12, fin.y*H, fin.z*H)); L = []
            for i in range(15):
                a = R.uniform(0, 6.28); r = R.uniform(.2, 1)*H*.24; q = []
                for u in [j/9 for j in range(10)]:
                    ab = math.sin(math.pi*min(1, u*1.15))**.7 if u*1.15 < 1 else 0; q.append((b.x+s*H*(.30*u)+math.cos(a)*r*ab, b.y+math.sin(a)*r*ab-.02*u, b.z+H*(.10*math.sin(3*u)-1.0*u**1.3)))
                L.append(q)
            pv = vacio('coleta', (0, 0, 0), cab); t = tubo('coleta', L, g*.95, pv, pc); pelusa_curva(t, .3, .012); P.setdefault('coletas', []).append(pv)
            mo = fieltro(c.get('mono', '#d2332e'))
            for d in (-1, 1): q = bola('mono', H*.17, (b.x+s*H*.02, b.y-H*.15, b.z+d*H*.15+H*.05), cab, mo, (.55, .35, 1), 24); q.rotation_euler = (0, d*.35, 0)
            bola('nudo', H*.075, (b.x+s*H*.02, b.y-H*.19, b.z+H*.05), cab, mo, seg=20)
        L = [arco(Vector((x*.5, -.55, .84)), Vector((x*1.75, -.86, .47-.10*abs(x)+R.uniform(-.02, .02))), 1.06, 8, .03) for x in [-.40+.80*i/12 for i in range(13)]]
        t = tubo('fleco', L, g*.95, cab, pc, lambda u: 1-.45*u**3); pelusa_curva(t, .1, .012)
    elif pl in ('canas', 'corto'):
        L = []
        for i in range(44):
            az = math.radians(62 + 236*i/43); z0 = .55; 
            L.append(arco(Vector((math.sin(az)*.75, -math.cos(az)*.75, .66)), Vector((math.sin(az), -math.cos(az), -.28 if pl == 'canas' else -.36)), 1.03+R.uniform(0, .02), 9))
        if pl == 'corto': L += [arco(Vector((math.sin(a)*.05, -math.cos(a)*.05, 1)), Vector((math.sin(a), -math.cos(a)*.95, .55)), 1.045, 9) for a in [2*math.pi*i/38 for i in range(38)]]
        t = tubo('pelo', L, g*.85, cab, pc, lambda u: 1-.4*u**4); pelusa_curva(t, .3, .014)
    bc = fieltro(c.get('barba_col', c['pelo_col']), esc=2.2)
    if c.get('bigote'):
        L = []
        for s in (-1, 1):
            for i in range(9):
                v = i/8; L.append([tuple(cara(s*(.03+.46*u*(1-.15*v)), -.19-.17*v - .20*u**1.8, 1.06+.07*math.sin(math.pi*(.25+.6*u)))) for u in [j/8 for j in range(9)]])
        t = tubo('bigote', L, g*.62, cab, bc, lambda u: 1.1-.75*u**2); pelusa_curva(t, .06, .016)
    if c.get('barba'):
        L = []; lg = c['barba']
        for fila in range(3):
            for i in range(30):
                a = -1.42 + 2.84*i/29; e0 = -.62 - .12*fila + .62*(abs(a)/1.42)**2.2; p = cara(a*(1-.12*fila), e0, 1.02); q = []
                for u in [j/8 for j in range(9)]:
                    d = lg*H*(1-.55*(abs(a)/1.42)**1.5)*(1-.12*fila); q.append((p.x*(1-.42*u*u), p.y-.05*H*math.sin(2.6*u)-.02, p.z-d*u+R.uniform(-.004, .004)))
                L.append(q)
        t = tubo('barba', L, g*.85, cab, bc, lambda u: 1-.6*u**3); pelusa_curva(t, .3, .016)
    if c.get('sombrero'):
        so = vacio('sombrero', C + Vector((0, .02, H*.52)), cab); so.rotation_euler = (.10, 0, 0); col = c['sombrero']; m = fieltro(col)
        o = torno('ala', [(H*.86, 0), (H*1.2, -.012), (H*1.62, .02), (H*1.82, .075), (H*1.83, .098), (H*1.62, .045), (H*1.2, .02), (H*.9, .03)], so, m, 72, .95); pelusa(o, .9)
        o = torno('copa', [(H*.93, 0), (H*.90, H*.25), (H*.80, H*.52), (H*.62, H*.68), (H*.35, H*.66), (.001, H*.60)], so, m, 64, .97); pelusa(o, .6)
        torno('cinta', [(H*.955, .01), (H*.96, .015), (H*.945, H*.20), (H*.93, H*.205)], so, fieltro(c.get('cinta', '#8c2f25')), 64, .97)
    if c.get('corona'):
        co = vacio('corona', C + Vector((0, .01, H*.50)), cab); co.rotation_euler = (.08, 0, 0); m = liso('#e8b23a', .28, 0, .9); n = 10; seg = n*8; v = []; f = []
        for i in range(seg):
            a = 2*math.pi*i/seg; t = abs(((i % 8)/8)*2-1); v += [(H*.90*math.sin(a), -H*.86*math.cos(a), 0), (H*.98*math.sin(a), -H*.93*math.cos(a), H*(.22+.34*t))]
        f = [(2*i, 2*((i+1) % seg), 2*((i+1) % seg)+1, 2*i+1) for i in range(seg)]
        o = malla('corona', v, f, co, m, False); q = o.modifiers.new('g', 'SOLIDIFY'); q.thickness = .014
        o = bola('gorro', H*.88, (0, 0, .01), co, fieltro(c['corona']), (1, .96, .62), 40); pelusa(o, .4)
        for i in range(n):
            a = 2*math.pi*i/n; bola('perla', H*.055, (H*1.0*math.sin(a), -H*.95*math.cos(a), H*.58), co, m, seg=14); a += math.pi/n; bola('gema', H*.06, (H*.955*math.sin(a), -H*.91*math.cos(a), H*.13), co, liso(('#c8252f', '#1f7fc4', '#2f9a58')[i % 3], .12), seg=14)
    if c.get('turbante'):
        tu = vacio('turbante', C + Vector((0, .01, H*.42)), cab); m = fieltro(c['turbante'])
        for i in range(7):
            z = H*(.02+.13*i); r = H*(.95*math.cos(i/7*1.15)+.05); inc = .16*(1 if i % 2 else -1)
            t = tubo('vuelta', [(r*math.sin(a), -r*.95*math.cos(a), z+inc*H*math.sin(a)+.04*H*math.cos(a)) for a in [2*math.pi*j/40 for j in range(41)]], H*.155, tu, m); pelusa_curva(t, .2, .012)
        bola('tapa', H*.5, (0, 0, H*.70), tu, m, (1, 1, .6)); bola('gema', H*.12, (0, -H*1.09, H*.30), tu, liso('#1c8f7a', .1), (1, .6, 1.25), 24); 
        tubo('pluma', [(0, -H*1.05+.12*H*u*u, H*(.40+.85*u)) for u in [j/8 for j in range(9)]], H*.09, tu, fieltro('#f4efe2'), lambda u: .3+math.sin(math.pi*min(1, u*.9+.1)))
    return P
def pelusa_curva(ob, area, largo=.012):
    """convierte la curva en malla y le pone fibras"""
    if PELUSA <= 0: return ob
    dg = bpy.context.evaluated_depsgraph_get(); me = bpy.data.meshes.new_from_object(ob.evaluated_get(dg)); n = bpy.data.objects.new(ob.name, me); pon(n, ob.parent); n.matrix_parent_inverse = ob.matrix_parent_inverse.copy(); n.location = ob.location
    if not me.materials and ob.data.materials: me.materials.append(ob.data.materials[0])
    me.polygons.foreach_set('use_smooth', [True]*len(me.polygons)); bpy.data.objects.remove(ob); pelusa(n, area, largo); return n

# --- Reparto fijo: misma cara, ropa y voz en todos los videos ---
REPARTO = {
 'luz': dict(nombre='luz', alto=.50, ancho=.27, cabeza=.27, piernas=.17, piel='#c98a5e', ropa='#d8a02c', falda=1, franjas=[(.20, .235, '#c0392b'), (.255, .27, '#f3e7cf')], manga='#d8a02c', franjas_manga=[(-.17, -.13, '#c0392b')], bufanda='#2f8f8a', pantalon='#7b3f61', zapato='#8e2f2a', pelo='coletas', pelo_col='#2a1a14', mono='#d2332e', ojo=.135, ceja=.011, nariz=.10, nariz_col='#c47c55', boca_an=.27),
 'chema': dict(nombre='chema', alto=.74, ancho=.33, cabeza=.27, piernas=.26, piel='#b57a50', ropa='#6d2f2b', franjas=[(.34, .37, '#e9dcc0'), (.40, .47, '#2f6f73'), (.50, .53, '#e9dcc0'), (.70, .73, '#e9dcc0'), (.76, .83, '#2f6f73'), (.86, .89, '#e9dcc0')], manga='#efe6d2', pantalon='#3b4a63', zapato='#4b2c1c', pelo='canas', pelo_col='#ece7dc', ceja=.026, bigote=1, sombrero='#d9b36a', cinta='#7c2a22', nariz=.18, nariz_col='#b06f49', boca_el=-.47, boca_an=.22, ojo=.10),
 'melchor': dict(nombre='melchor', alto=.80, ancho=.35, cabeza=.27, piernas=.20, piel='#d9a27a', ropa='#4a2f7a', franjas=[(.22, .27, '#e8b23a')], manga='#5d3d95', capa='#8c1f2f', pelo='canas', pelo_col='#efeae0', ceja=.024, bigote=1, barba=.95, corona='#8c1f2f', nariz=.16, boca_el=-.47, boca_an=.21, ojo=.10),
 'gaspar': dict(nombre='gaspar', alto=.76, ancho=.38, cabeza=.27, piernas=.20, piel='#c98f63', ropa='#2f7a4a', franjas=[(.22, .27, '#e8b23a')], manga='#3a925a', capa='#c9772a', pelo='corto', pelo_col='#8a4a22', ceja=.020, bigote=1, barba=.45, corona='#2f7a4a', nariz=.17, boca_el=-.47, boca_an=.23, ojo=.105),
 'baltasar': dict(nombre='baltasar', alto=.82, ancho=.33, cabeza=.27, piernas=.20, piel='#6b4229', ropa='#1f5f8f', franjas=[(.22, .27, '#e8b23a')], manga='#2a74aa', capa='#d9a930', pelo='corto', pelo_col='#1c1310', ceja=.015, turbante='#efe4cc', nariz=.15, nariz_col='#633b24', boca_el=-.42, boca_an=.25, ojo=.11),
}
