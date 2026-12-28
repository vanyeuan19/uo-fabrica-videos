"""mar de nubes de bolas con sombra dura, cerro con pueblo y piezas sueltas"""
from base import *
def ico(n=3):
    import bmesh; m = bpy.data.meshes.new('i'); q = bmesh.new(); bmesh.ops.create_icosphere(q, subdivisions=n, radius=1); q.to_mesh(m); v = np.array([x.co for x in m.vertices]); f = np.array([list(p.vertices) for p in m.polygons]); bpy.data.meshes.remove(m); return v, f
def mata(sem, n=34, plano=.62, det=4):
    """un cúmulo: bolas grandes abajo, chicas arriba, con normales mezcladas para que se lea como una sola masa"""
    R = random.Random(sem); V, F = ico(det); vs, fs, ns = [], [], []; k = 0
    B = [(0, 0, 0, 1.0)]
    for i in range(n):
        x, y, z, r = R.choice(B[:max(1, len(B)//2+1)]); a = R.uniform(0, 2*pi); e = R.uniform(-.1, 1.15); q = r*R.uniform(.38, .74); d = r*.86; B.append((x+d*cos(a)*cos(e), y+d*sin(a)*cos(e), max(-.1, z+d*sin(e)*.9), q))
    for x, y, z, r in B:
        w = V*(1+.05*np.sin(3*V[:, :1]*2+sem)+.04*np.sin(5*V[:, 1:2]+2*V[:, 2:]))*r+np.array([x, y, z]); vs.append(w); fs.append(F+k); k += len(V); g = w-np.array([0, 0, -.9]); g /= np.linalg.norm(g, axis=1)[:, None]; m = V*.62+g*.38; ns.append(m/np.linalg.norm(m, axis=1)[:, None])
    v = np.vstack(vs); v[:, 2] *= plano+.2; me = bpy.data.meshes.new(f'mata{sem}'); me.from_pydata(v.tolist(), [], np.vstack(fs).tolist()); me.polygons.foreach_set('use_smooth', [True]*len(me.polygons)); me.update(); me.normals_split_custom_set_from_vertices(np.vstack(ns).tolist()); return me
_M = []
def matas():
    if not _M: _M.extend(mata(s, 26+s % 3*8) for s in range(7))
    return _M
def nube(p, r, sem, m, idx=20, grupo='nubes', giro=None):
    me = matas()[sem % 7]; 
    if not me.materials: me.materials.append(m)
    o = bpy.data.objects.new('n', me); bpy.context.scene.collection.objects.link(o); o.location = p; r = (r, r, r) if np.isscalar(r) else r; o.scale = r; o.rotation_euler = (0, 0, giro if giro is not None else sem*2.399); o.pass_index = idx; GR.setdefault(grupo, []).append(o); return o
def mar(m, x0, x1, y0, y1, z, paso, sem=1, hueco=None, alto=1., crece=.0):
    """tapete de cúmulos; hueco(x, y) -> 0 a 1 cuánto baja la nube"""
    R = random.Random(sem); y = y0; i = 0; o = []
    while y < y1:
        k = paso*(1+crece*(y-y0)); x = x0-(R.random()*k); q = x1+k
        esc = 1+crece*(y-y0)*.8
        while x < q*max(1, 1): 
            r = k*R.uniform(.62, 1.02); h = R.uniform(.35, 1.0)**1.5*alto; b = hueco(x, y) if hueco else 0
            o.append(nube((x+R.uniform(-.3, .3)*k, y+R.uniform(-.3, .3)*k, z-r*.35-b), (r, r, r*(.45+.75*h)), i*5+sem, m, giro=R.uniform(0, 6.28))); i += 1; x += k*.88
        y += k*.72
    return o
def cerro(c, r, h, m, sem=3, idx=30, puntas=.10, n=120, k=150, cae=.75, mp=None):
    """peñón de caras planas con repisas y pasto arriba"""
    R = np.random.default_rng(sem); z = np.linspace(0, 1, n); a = np.linspace(0, 2*pi, k, endpoint=False); q = R.uniform(0, 2*pi, 26); u = R.uniform(.86, 1.10, 26); aa = np.cos(a[:, None]-q[None]); F = np.min(np.where(aa > .12, u[None]/np.maximum(aa, .12), 9), 1)   # planos de roca
    q2 = R.uniform(0, 2*pi, 17); u2 = R.uniform(.88, 1.12, 17); a2 = np.cos(a[:, None]-q2[None]); F2 = np.min(np.where(a2 > .12, u2[None]/np.maximum(a2, .12), 9), 1); mez = np.clip((z[:, None]*7+1.2*np.sin(a*3)[None]) % 2-.5, 0, 1); f = F[None]*mez+F2[None]*(1-mez)
    es = 1+puntas*(np.floor(z*9+.6*0)/9-z)[:, None]*3; pr = (1-cae*(z**1.35))[:, None]; pr = pr*(1.0)+0; rr = r/(1-cae)*pr*np.clip(f, .7, 1.25)*es; v = np.stack([rr*np.cos(a)[None], rr*np.sin(a)[None], np.repeat(h*z[:, None]-h, k, 1)], -1).reshape(-1, 3)+np.array(c); o = obj('cerro', v, caras(n, k), m, idx, False, grupo='cerro')
    if mp: rr = rr[-1]*1.02; v = np.vstack([np.stack([rr*s_*np.cos(a), rr*s_*np.sin(a), np.full(k, z_)], -1) for s_, z_ in ((.99, -.018*r), (1.02, .0), (.97, .02*r), (.5, .035*r), (.01, .04*r))])+np.array(c); obj('pasto', v, caras(5, k), mp, idx+9, False, grupo='cerro')
    return o
def maguey(p, e, sem=0, idx=44, m=None):
    R = random.Random(sem); vs, fs = [], []; k = 0
    for i in range(17):
        a = i*2.4+R.uniform(-.2, .2); el_ = .35+.75*(i/17); L_ = e*(1-.25*i/17)*R.uniform(.85, 1.1); d = np.array([cos(a)*cos(el_), sin(a)*cos(el_), sin(el_)]); Q = bez((0, 0, 0), d*L_*.35, d*L_*.7+np.array([0, 0, .06*e]), d*L_+np.array([0, 0, .02*e]), 9); r = e*np.array([.05, .085, .10, .10, .09, .075, .05, .025, .002]); vs.append(anillos(Q, r, r*.28, eje=np.cross(d, (0, 0, 1)), k=8)); fs += [tuple(x+k for x in q) for q in caras(9, 8)]; k += 72
    return obj('maguey', np.vstack(vs)+np.array(p), fs, m or mat('#2f8f86'), idx, True, grupo='cerro')
def cipres(p, e, sem=0, idx=45): t = np.linspace(0, 1, 14); R = np.random.default_rng(sem); return torno('cipres', [(e*.17*np.sin(pi*min(1, x*.9+.1))**.8*(1+.12*R.normal())+.004, x*e) for x in t], p, mat('#1f6b5e'), 14, idx, 'cerro', onda=lambda a: 1+.12*np.cos(a*5+sem))
def picado(a, b, n, idx=60, e=1., sem=0, grupo='personajes'):
    """cuerda con banderitas de papel picado que se mueven con el aire; a, b puntos"""
    a, b = np.array(a, float), np.array(b, float); C = ('#ff3d86', '#ffb52e', '#17c2b2', '#ff6a3d', '#a24fe0', '#fff1d0'); la = np.linalg.norm(b-a); cu = lambda u: a+(b-a)*u-np.array([0, 0, 1])*la*.10*4*u*(1-u); ej = (b-a)/la; w = la/n*.82/2*e
    tubo('cuerda', lambda t: (np.array([cu(u) for u in np.linspace(0, 1, 20)]), np.full(20, la*.0018)), mat('#fff1d0'), 5, idx+1, grupo)
    for i in range(n):
        u = (i+.5)/n; fr = np.array([-ej[1], ej[0], 0]); k, q = 6, 7
        def fn(t, u=u, i=i):
            c = cu(u); o = []; v = sin(6.5*t+i*.8+sem)*.5+sin(11*t+i*1.7)*.25+.5
            for r in range(q): y = r/(q-1); off = fr*w*2.2*y*y*v*.8; o += [c+ej*w*x+off-np.array([0, 0, 1])*w*2.5*y*(1-.12*v)*(1 if r < q-1 else 1-.10*(j % 2)) for j, x in enumerate(np.linspace(-1, 1, k))]
            return np.array(o)
        din('papel', fn, mat(C[(i+sem) % 6]), [(r*k+j, r*k+j+1, (r+1)*k+j+1, (r+1)*k+j) for r in range(q-1) for j in range(k-1) if not (r in (2, 4) and j in (1, 3))], idx, grupo)
def pueblo(c, r, n, e, sem=2, igl=None):
    R = random.Random(sem); c = np.array(c, float); P = []
    if igl: iglesia(c+np.array(igl[0]), igl[1]); P.append((igl[0][0], igl[0][1]+1.0*igl[1], igl[1]*2.6))
    i = 0
    while i < n:
        i += 1; a = R.uniform(0, 6.283); d = r*math.sqrt(R.uniform(.02, .86)); x, y = d*cos(a), d*sin(a); w = e*R.uniform(1.3, 2.3)
        if any(hypot_(x-p, y-q) < s+w*.45 for p, q, s in P): continue
        P.append((x, y, w*.5)); casa(c+np.array([x, y, -.25*e]), (w, w*R.uniform(.7, .95), e*R.uniform(1.0, 1.9)), R.choice(('#e8826a', '#f0b25a', '#4aa3b8', '#e0608f', '#fbe3bd', '#9a6fd0')), R.uniform(-.25, .25), luz=R.random() < .75)
    for j in range(n//2):
        a = R.uniform(0, 6.283); d = r*R.uniform(.45, .93); x, y = d*cos(a), d*sin(a)
        if not any(hypot_(x-p, y-q) < s+.25*e for p, q, s in P): cipres(c+np.array([x, y, 0]), e*R.uniform(1.3, 2.7), j)
hypot_ = math.hypot
def casa(p, s, col, rot=0, techo='#b8432f', idx=31, luz=None):
    w, d, h = s; p = np.array(p, float); o = [caja('casa', p+[0, 0, h/2], s, mat(col), idx, rot), caja('pretil', p+[0, 0, h+.06*h], (w*1.06, d*1.06, h*.13), mat(techo), idx+1, rot)]; R = np.array([[cos(rot), -sin(rot), 0], [sin(rot), cos(rot), 0], [0, 0, 1]])
    for q in (-1, 1): o.append(caja('vent', p+R@np.array([q*w*.24, -d/2-.01*d, h*.52]), (w*.17, d*.04, h*.34), mat('#ffca5c', luz=1.5) if luz else mat('#241a55'), idx+2, rot))
    return o
def iglesia(p, e, col='#ffe3b8', idx=34, rot=0):
    p = np.array(p, float); m = mat(col); q = mat('#e2703a'); t = mat('#2fb7b0')
    caja('nave', p+[0, 1.2*e, 1.3*e], (2.6*e, 4.4*e, 2.6*e), m, idx); torno('cupula', [(1.25*e, 0), (1.27*e, .25*e), (1.2*e, .6*e), (.98*e, 1.0*e), (.62*e, 1.34*e), (.2*e, 1.5*e), (.16*e, 1.85*e), (.02*e, 2.0*e)], p+[0, 1.8*e, 2.6*e], t, 32, idx+1)
    for s in (-1, 1):
        caja('torre', p+[s*1.35*e, -1.0*e, 2.0*e], (1.0*e, 1.0*e, 4.0*e), m, idx); caja('camp', p+[s*1.35*e, -1.0*e, 4.45*e], (.82*e, .82*e, .9*e), m, idx+2); caja('hueco', p+[s*1.35*e, -1.42*e, 4.45*e], (.36*e, .05*e, .58*e), mat('#2a1a50'), idx+3); torno('cup', [(.50*e, 0), (.48*e, .22*e), (.34*e, .50*e), (.08*e, .66*e), (.05*e, .95*e)], p+[s*1.35*e, -1.0*e, 4.9*e], q, 20, idx+1)
    caja('fach', p+[0, -1.05*e, 1.75*e], (1.75*e, .5*e, 3.5*e), m, idx); caja('puerta', p+[0, -1.32*e, .75*e], (.75*e, .06*e, 1.5*e), mat('#5b2350'), idx+3); torno('roseton', [(.34*e, 0), (.34*e, .06*e)], (0, 0, 0), mat('#ffca5c', luz=1.2), 20, idx+3)
    o = GR['fondo'][-1]; o.matrix_world = Matrix.Translation(Vector(p+[0, -1.30*e, 2.5*e]))@Matrix.Rotation(pi/2, 4, 'X')
