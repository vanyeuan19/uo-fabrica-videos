"""Citlali y su abuelo: cabezas esculpidas por campos de distancia, ropa por anillos y caras dibujadas encima."""
from base import *; import cairo
from skimage.measure import marching_cubes
V = lambda *a: np.array(a, float); nm = lambda v: v/(np.linalg.norm(v)+1e-9)
def su(a, b, k): h = np.clip(.5+.5*(b-a)/k, 0, 1); return b*(1-h)+a*h-k*h*(1-h)
def esc_(f, lim, n=88, sua=None):
    x0, x1, y0, y1, z0, z1 = lim; X, Y, Z = np.meshgrid(np.linspace(x0, x1, n), np.linspace(y0, y1, n), np.linspace(z0, z1, n), indexing='ij'); D = f(X, Y, Z); v, F, N_, _ = marching_cubes(D, 0); v = v/(n-1)*V(x1-x0, y1-y0, z1-z0)+V(x0, y0, z0); c = v.mean(0); sg = 1 if ((v-c)*N_).sum(1).mean() > 0 else -1; q = np.cross(v[F[:, 1]]-v[F[:, 0]], v[F[:, 2]]-v[F[:, 0]]); fo = 1 if (q*(v[F].mean(1)-c)).sum(1).mean() > 0 else -1; return v, F[:, ::fo], N_*sg
el = lambda X, Y, Z, c, r: (np.sqrt(((X-c[0])/r[0])**2+((Y-c[1])/r[1])**2+((Z-c[2])/r[2])**2)-1)*min(r)
def cap(X, Y, Z, a, b, r, r2=None):
    a, b = V(*a), V(*b); d = b-a; h = np.clip(((X-a[0])*d[0]+(Y-a[1])*d[1]+(Z-a[2])*d[2])/(d@d), 0, 1); return np.sqrt((X-a[0]-d[0]*h)**2+(Y-a[1]-d[1]*h)**2+(Z-a[2]-d[2]*h)**2)-(r if r2 is None else r*(1-h)+r2*h)
def cabeza(viejo):
    """unidad: alto de cabeza = 1. mira hacia -Y"""
    def f(X, Y, Z):
        A = np.abs(X); d = el(X, Y, Z, (0, .03, .10), (.43, .46, .42)); q = el(X, Y, Z, (0, -.10, -.17), (.33 if not viejo else .335, .33, .30)); d = su(d, q, .16); d = su(d, el(A, Y, Z, (.17, -.24, -.13), (.17, .15, .13)), .10)
        d = su(d, el(X, Y, Z, (0, -.33, -.38 if not viejo else -.40), (.10, .09, .08)), .10); d = su(d, cap(X, Y, Z, (0, -.41, .02), (0, -.462 if not viejo else -.54, -.12), .016, .036 if not viejo else .060), .07)
        d = su(d, el(X, Y, Z, (0, -.405, -.235), (.09, .05, .022)), .04); e = el(A, Y, Z, (.42, .05, -.03), (.05, .09, .12)); return np.minimum(d, su(d, e, .03))
    v, F, n = esc_(f, (-.62, .62, -.66, .62, -.62, .62), 96); g = v-V(0, .05, .0); g[:, 2] *= .7; g /= np.linalg.norm(g, axis=1)[:, None]; n = n*.45+g*.55; n /= np.linalg.norm(n, axis=1)[:, None]
    x = np.linspace(-.5, .5, 141); y = np.linspace(-.66, .1, 260); z = np.linspace(-.5, .5, 141); X, Y, Z = np.meshgrid(x, y, z, indexing='ij'); D = f(X, Y, Z) < 0; i = D.argmax(1); ho = np.where(D.any(1), y[i], .1); from scipy.interpolate import RegularGridInterpolator as RG; from scipy.ndimage import gaussian_filter as gf
    return v, F, n, RG((x, z), gf(ho, .8), bounds_error=False, fill_value=None)
def malla(n_, v, F, N_, m, idx, fn, grupo='personas'):
    """malla rígida con normales propias, movida con matriz por cuadro"""
    o = obj(n_, v, F, m, idx, grupo=grupo); 
    if N_ is not None: o.data.normals_split_custom_set_from_vertices(N_.tolist())
    MOV.append((o, fn)); return o
MOV = []; GEN = []
def ik(a, c, l1, l2, h):
    d = c-a; D = np.linalg.norm(d); D2 = min(D, (l1+l2)*.999); u = d/(D+1e-9); c = a+u*D2; x = (l1*l1-l2*l2+D2*D2)/(2*D2+1e-9); r = math.sqrt(max(0, l1*l1-x*x)); p = h-u*(h@u); return a+u*x+nm(p)*r, c
def franjas(W, H, cs, dib=None):
    s = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); c = cairo.Context(s); rgb = lambda h: [int(h[i:i+2], 16)/255 for i in (1, 3, 5)]
    y = 0
    for a, k in cs: c.set_source_rgb(*rgb(k)); c.rectangle(0, H*y, W, H*a+1); c.fill(); y += a
    if dib: dib(c, W, H, rgb)
    return np.frombuffer(s.get_data(), np.uint8).reshape(H, W, 4)[..., [2, 1, 0, 3]].copy()
def huipil():
    def d(c, W, H, rgb):
        P = ('#ff3d86', '#ffb52e', '#17c2b2', '#7a3fd0')
        for r in (.10, .22, .86):
            for i in range(20):
                x = W*(i+.5)/20; c.set_source_rgb(*rgb(P[i % 4])); 
                for j in range(6): a = j*pi/3; c.arc(x+13*cos(a), H*r+13*sin(a), 8, 0, 7); c.fill()
                c.set_source_rgb(*rgb('#ffe08a')); c.arc(x, H*r, 7, 0, 7); c.fill()
        for r in (.03, .16, .28, .80, .93): c.set_source_rgb(*rgb('#d6256e')); c.rectangle(0, H*r, W, 7); c.fill()
    return franjas(1024, 512, [(1, '#fff4e2')], d)
def falda():
    def d(c, W, H, rgb):
        for r, k in ((.60, '#ffcf4a'), (.66, '#17c2b2'), (.88, '#ffcf4a')):
            c.set_source_rgb(*rgb(k)); c.set_line_width(12); c.move_to(0, H*r)
            for i in range(65): c.line_to(W*i/64, H*r+(14 if i % 2 else -4))
            c.stroke()
        for i in range(16):
            x = W*(i+.5)/16
            for j in range(6): a = j*pi/3; c.set_source_rgb(*rgb('#fff1d0')); c.arc(x+17*cos(a), H*.77+17*sin(a), 10, 0, 7); c.fill()
            c.set_source_rgb(*rgb('#ff8a2e')); c.arc(x, H*.77, 10, 0, 7); c.fill()
    return franjas(1024, 512, [(1, '#c4246f')], d)
def sarape():
    c = ['#7a1f4e', '#e0453a', '#ff9a34', '#ffe08a', '#17a59c', '#22407e', '#17a59c', '#ffe08a', '#ff9a34', '#e0453a', '#7a1f4e']; L = []
    for r in range(3): L += [(1/33, k) for k in c]
    return franjas(512, 1024, L)
def mano():
    """puño entreabierto, dedos hacia +X curvados hacia -Z; unidad: palma = 1"""
    def f(X, Y, Z):
        d = el(X, Y, Z, (0, 0, 0), (.52, .46, .24))
        for i, y in enumerate((-.33, -.11, .11, .32)): l = (.9, 1, .96, .8)[i]; a = (.38, y, .03); b = (.38+.40*l, y*1.03, -.05); c = (.40+.46*l, y*1.02, -.42*l); d = su(d, cap(X, Y, Z, a, b, .125, .115), .05); d = su(d, cap(X, Y, Z, b, c, .115, .095), .03)
        d = su(d, cap(X, Y, Z, (-.1, -.38, -.05), (.32, -.62, -.28), .14, .11), .08); return su(d, cap(X, Y, Z, (-.35, 0, 0), (-.75, 0, .02), .25, .23), .12)
    return esc_(f, (-1.05, 1.15, -.85, .6, -.75, .4), 60)
class Persona:
    def __init__(s, q, pose, piel=None, idx=50):
        """pose(t) -> dict: pos, giro, cab(giro, sube, ladea), mD, mI (mano: punto local), rD, rI (dirección de dedos, dorso), ojo, boca, sonrisa, ceja, mira, incl, viento, baja"""
        s.q, s.pose, s.i = q, pose, idx; s.v = q == 'abuelo'; s.ve = q == 'vecina'; s.t = None; s.h = (.245 if s.ve else .285) if not s.v else .27; GEN.append(s)
        s.D = dict(cz=1.0, cu=.845, ho=.79, an=.105, ci=.55, l1=.165, l2=.17) if not s.v else dict(cz=1.50, cu=1.355, ho=1.255, an=.135, ci=.80, l1=.25, l2=.25)
        PI = '#eaa173' if not s.v else '#e8a87c'; s.mp = mat(PI); v, F, n, s.fr = cabeza(s.v); malla('cab', v, F, n, s.mp, idx, s.mc); s.pelo(); s.cara_()
        D = s.D
        if not s.v:
            s.anil('cuello', [(D['cu']-.06, .043, .04), (D['cu']+.035, .040, .038)], s.mp, idx+1)
            s.anil('huipil', [(.865, .045, .042), (.835, .075, .062), (.80, .125, .078), (.74, .135, .092), (.62, .150, .110), (.50, .175, .130), (.485, .172, .128)], mat(img=imagen('huipil', huipil())) if not s.ve else mat('#6fc3c9'), idx+2, vu=.35, uv=not s.ve)
            s.anil('falda', [(.60, .10, .08), (.52, .15, .12), (.42, .185, .155), (.30, .225, .19), (.20, .255, .215), (.19, .245, .205)], mat(img=imagen('falda', falda())), idx+3, vu=1., uv=True, pl=.05); s.piernas((.055, .19, .034, .028), s.mp, '#8a4a2a'); s.ve or s.rebozo()
        else:
            s.anil('cuello', [(D['cu']-.07, .058, .056), (D['cu']+.04, .054, .052)], s.mp, idx+1); s.anil('camisa', [(1.36, .06, .06), (1.32, .11, .085), (1.25, .20, .115), (1.0, .20, .13), (.74, .20, .14)], mat('#fff1da'), idx+2, vu=.1)
            s.anil('sarape', [(1.375, .085, .08), (1.34, .135, .11), (1.28, .225, .145), (1.15, .29, .17), (.95, .335, .19), (.72, .37, .215), (.70, .36, .205)], mat(img=imagen('sarape', sarape())), idx+3, vu=1., uv=True, pl=.035); s.piernas((.085, .82, .078, .062), mat('#f3e4cc'), '#5a3322')
        vm, fm, nn = mano(); s.vm = vm; k = .052 if not s.v else .068
        for l in (-1, 1):
            tubo('h_brazo', lambda t, l=l: s.brazo(t, l, 0), s.mp if not s.v else mat('#fff1da'), 14, idx+4, 'personas'); tubo('h_manga', lambda t, l=l: s.brazo(t, l, 1), (mat('#6fc3c9') if s.ve else mat(img=imagen('huipil', huipil()))) if not s.v else mat('#fff1da'), 18, idx+5, 'personas')
            malla('mano', vm*V(1, l, 1)*k, fm if l > 0 else fm[:, ::-1], nn*V(1, l, 1), s.mp, idx+6, lambda t, l=l: s.mm(t, l))
    # --- marcos ---
    def P(s, t):
        if s.t != t:
            s.t = t; p = dict(pos=(0, 0, 0), giro=0, cab=(0, 0, 0), ojo=1, boca=0, sonrisa=.5, ceja=0, mira=(0, 0), incl=0, viento=1, baja=0, rubor=1, dv=(1, .25, 0)); p.update(s.pose(t)); s.p = p; g = p['giro']; s.R = AR3(g); s.o = V(*p['pos'])-V(0, 0, p['baja'])
            s.Rt = s.R@rotx(p['incl']); D = s.D; s.C = s.o+s.Rt@V(0, 0, D['cz']); a, b, c = p['cab']; s.Rc = s.Rt@AR3(a)@rotx(b)@roty(c); s.vi = s.R.T@nm(V(*p['dv']))
        return s.p
    def W(s, v): return s.o+np.asarray(v, float)@s.Rt.T
    def Hc(s, v): return s.C+(np.asarray(v, float)*s.h+V(0, 0, 0))@s.Rc.T
    def mc(s, t): s.P(t); M = np.eye(4); M[:3, :3] = s.Rc*s.h; M[:3, 3] = s.C; return M
    def anil(s, n, L, m, idx, vu=0, uv=False, pl=0, k=48):
        L = np.array(L); mm = 26 if len(L) > 2 else 6; j = np.linspace(0, len(L)-1, mm); z, rx, ry = (np.interp(j, range(len(L)), L[:, i]) for i in range(3)); a = np.arange(k+1)*2*pi/k; u = (z.max()-z)/(z.max()-z.min())
        def fn(t):
            p = s.P(t); w = p['viento']; pli = 1+pl*np.sin(a*11+1.5*np.sin(3*u)[:, None])*u[:, None]**1.2; X = rx[:, None]*np.cos(a)*pli; Y = ry[:, None]*np.sin(a)*pli; q = u[:, None]**2*vu*w; ola_ = .055*np.sin(9*t-5*u[:, None]+1.2*a)+.035*np.sin(14*t-7*u[:, None]-2*a); d = s.vi; X = X+q*(d[0]*(.075+ola_*.5)); Y = Y+q*(d[1]*.075+ola_*.35)
            return s.W(np.stack([X, Y, np.repeat(z[:, None], k+1, 1)+q*ola_*.35], -1).reshape(-1, 3))
        F = [(i*(k+1)+j, (i+1)*(k+1)+j, (i+1)*(k+1)+j+1, i*(k+1)+j+1) for i in range(mm-1) for j in range(k)]; kw = dict(uv=np.stack([np.repeat(a[None]/(2*pi), mm, 0), np.repeat(1-u[:, None], k+1, 1)], -1).reshape(-1, 2)) if uv else {}
        din('h_'+n, fn, m, F, idx, 'personas', **kw)
    def paso(s, l):
        f = s.p.get('paso'); 
        if f is None: return V(0, 0, 0)
        a = f+(0 if l > 0 else pi); k = s.p.get('zanc', .17); return V(0, -k*cos(a), max(0, sin(a))*k*.75)
    def piernas(s, d, m, zap):
        x, z0, r0, r1 = d; K = s.p if s.t is not None else None
        for l in (-1, 1):
            tubo('h_pierna', lambda t, l=l: (s.P(t), (np.linspace(0, 1, 8)[:, None]*(s.W((l*x*1.1, .0, z0+.12))-(s.o+V(0, 0, s.p['baja'])+s.R@(V(l*x*1.15, .01, .03)+s.paso(l))))+(s.o+V(0, 0, s.p['baja'])+s.R@(V(l*x*1.15, .01, .03)+s.paso(l))), np.linspace(r1, r0, 8)))[1], m, 14, s.i+7, 'personas')
            tubo('h_pie', lambda t, l=l: (s.P(t), (s.o+V(0, 0, s.p['baja'])+(np.array([(l*x*1.15, .055-.17*u*(1.25 if s.v else 1), .032-.008*u) for u in np.linspace(0, 1, 10)])+s.paso(l))@s.R.T, redondo(10, .036 if not s.v else .046, .3, .35), redondo(10, .03, .3, .35)))[1], mat(zap), 14, s.i+8, 'personas', eje=(1, 0, 0))
    def brazo(s, t, l, manga):
        p = s.P(t); D = s.D; a = s.W((l*D['an'], .0, D['ho'])); c = s.W(p['mI' if l > 0 else 'mD']); h = s.Rt@V(l*.6, .25, -.9) if 'codo' not in p else s.Rt@V(l*p['codo'][0], *p['codo'][1:]); e, c = ik(a, c, D['l1'], D['l2'], h); C = suaviza([a, (a+e)/2, e, (e+c)/2, c], 16); s.ma = getattr(s, 'ma', {}); s.ma[l] = (c, nm(c-e)); k = getattr(s, 'kb', 1 if not s.v else 1.45)
        if manga: n = 9 if not s.v else 15; Q = C[:n]; r = np.linspace(.050, .068, n)*k if not s.v else np.interp(np.linspace(0, 1, n), [0, .3, 1], [.055, .078, .064]); return Q, r
        return C, np.linspace(.034, .024, 16)*k
    def mm(s, t, l):
        s.brazo(t, l, 0); c, d = s.ma[l]; p = s.p; r = p.get('rI' if l > 0 else 'rD'); X = nm(s.Rt@V(*r[0])) if r else d; Z = s.Rt@V(*r[1]) if r else s.Rt@V(l, 0, .2); Z = nm(Z-X*(X@Z)); Y = np.cross(Z, X); M = np.eye(4); M[:3, 0], M[:3, 1], M[:3, 2] = X, Y, Z; M[:3, 3] = c+X*(.030 if not s.v else .04); return M
    # --- pelo, sombrero ---
    def pelo(s):
        c = ('#4a2338' if s.ve else '#231634') if not s.v else '#d9d3e6'; m = mat(c); i = s.i+9
        def cas(X, Y, Z):
            d = el(X, Y, Z, (0, .06, .12), (.475, .50, .465))
            if not s.v: d = su(d, el(X, Y, Z, (0, .20, -.16), (.40, .36, .26)), .10); return np.maximum(np.maximum(d, -(np.sqrt(((Y+.60)/.46)**2+((Z+.12)/.46)**2)-1)*.4), -(Z+.42))
            return np.maximum(np.maximum(d, -(Y+.02+.0*Z)), -(Z+.30))
        v, F, n = esc_(cas, (-.6, .6, -.6, .68, -.5, .7), 80); malla('casco', v, F, n, m, i, s.mc)
        if not s.v:
            # fleco: mechones que caen desde la coronilla
            for j, (x0, x1, z1, w) in enumerate(((-.02, -.36, .02, .15), (.0, -.25, .10, .13), (.03, -.10, .135, .12), (.05, .06, .13, .12), (.06, .22, .09, .13), (.08, .37, .0, .15))):
                Q = bez((x0, -.12, .60), (x0*1+x1*.35, -.42, .54), (x1*.95, -.52, .33), (x1, -.44+.55*max(0, abs(x1)-.2), z1), 14); r = np.sin(pi*np.clip(np.linspace(.18, 1, 14), 0, 1))**.7*w+.004; v = anillos(Q, r, r*.30, eje=(1, 0, 0), k=12); malla('fleco', v, caras(14, 12), None, m, i, s.mc)
            if s.ve:   # rulos
                for x, y, z, g in ((-.29, -.30, .46, .5), (0, -.36, .57, 0), (.29, -.30, .46, -.5), (-.40, .0, .24, 1.1), (.40, .0, .24, -1.1), (-.17, .10, .58, .3), (.17, .10, .58, -.3)):
                    d = V(cos(g), 0, sin(g))*.15; Q = np.linspace(V(x, y, z)-d, V(x, y, z)+d, 12); malla('rulo', anillos(Q, .092*(1+.10*np.cos(np.arange(12)*pi)), k=14), caras(12, 14), None, mat('#ff6fa8'), i+1, s.mc)
            for l in (-1, 1) if not s.ve else ():
                def tre(t, l=l):
                    p = s.P(t); a = s.Hc((l*.40, .10, -.10)); w = s.R@s.vi*p['viento']; r = []; q = a.copy(); d = V(0, 0, -1)
                    for u in range(9): sw = .5*sin(8*t-.7*u+l); q = q+nm(V(0, 0, -1)+w*(.10+.13*u)*(1+.25*sw)+V(0, 0, .05*sw*u)+s.R@V(l*.25*(u < 2), 0, 0))*.040; r.append(q.copy())
                    return np.array(r)
                k0, f0 = 10, None
                V0, F0 = None, None; t0 = np.linspace(0, pi, 10); a0 = np.arange(18)*2*pi/18; es = np.stack([np.sin(t0)[:, None]*np.cos(a0), np.sin(t0)[:, None]*np.sin(a0), np.repeat(np.cos(t0)[:, None], 18, 1)], -1).reshape(-1, 3); fs = caras(10, 18, False); FF = [tuple(x+180*u for x in q) for u in range(9) for q in fs]
                def bol(t, tre=tre):
                    P_ = tre(t); T_ = np.gradient(P_, axis=0); o = []
                    for u in range(9): Z = nm(T_[u]); X = nm(np.cross(Z, V(0, 1, .1))); Y = np.cross(Z, X); k = (.036-.0016*u)*(1 if u < 8 else .7); o.append(P_[u]+(es[:, :1]*X*k+es[:, 1:2]*Y*k*.85+es[:, 2:]*Z*.029*(1 if u < 8 else 1.5)))
                    return np.vstack(o)
                din('h_trenza', bol, m, FF, i+1, 'personas')
                def mo(t, tre=tre):   # moño
                    P_ = tre(t); c_ = P_[7]; X = s.R@V(1, 0, 0); Z = nm(P_[8]-P_[7]); o = []
                    for q in (-1, 1):
                        for u in np.linspace(0, 1, 6): 
                            r = .006+.024*sin(pi*min(1, u*.8+.1)); d = nm(X*q-Z*.35)*.062*u; o += [c_+d+Z*r*cos(a)+np.cross(X, Z)*r*.5*sin(a) for a in np.arange(8)*2*pi/8]
                    return np.array(o)
                din('h_mono', mo, mat('#ff3d86'), caras(6, 8)+[tuple(x+48 for x in q) for q in caras(6, 8)], i+2, 'personas')
        else:
            v = torno_v([(.02, .92), (.17, .93), (.27, .86), (.315, .70), (.36, .52), (.43, .36), (.50, .325), (.85, .27), (1.18, .31), (1.38, .44), (1.42, .50), (1.36, .43), (1.16, .275), (.85, .235), (.44, .28)], 56); w = v.copy(); r = np.hypot(v[:, 0], v[:, 1]); w[:, 2] += np.where(r > .5, .10*(v[:, 0]/1.4)**2*1.6, 0)-np.where(r > .5, .16*(r-.5)*np.clip(-v[:, 1]/1.4, 0, 1)**2, 0); w[:, 1] += .02; w[:, 2] -= .04; malla('sombrero', w, caras(15, 56, True), None, mat('#f2cf8a'), i+1, lambda t: s.msom(t))
            v = torno_v([(.435, .34), (.445, .40), (.40, .50), (.372, .50)], 48); v[:, 2] -= .03; v[:, 1] += .02; malla('cinta', v, caras(4, 48, False), None, mat('#c4246f'), i+2, lambda t: s.msom(t))
            for l in (-1, 1): Q = bez((l*.015, -.50, -.20), (l*.10, -.53, -.17), (l*.20, -.45, -.24), (l*.27, -.36, -.37), 12); r = np.array([.045, .062, .070, .072, .068, .062, .054, .046, .037, .028, .017, .005]); malla('bigote', anillos(Q, r, r*.7, eje=(0, 0, 1), k=12), caras(12, 12), None, mat('#f4eefc'), i+3, s.mc)
    def msom(s, t):
        p = s.P(t); M = s.mc(t); q = p.get('sombrero'); 
        if q: M = M.copy(); A = np.eye(4); A[:3, 3] = q[0]; R4 = np.eye(4); R4[:3, :3] = rotx(q[1]); M = M@A@R4
        return M
    # --- cara dibujada ---
    def cara_(s):
        i = s.i+40; INK = mat('#1a0c22', luz=1.); bl = mat('#fff7ea'); iris = mat('#5a2c18' if not s.v else '#3a2418'); lz = mat('#ffffff', luz=1.); bo = mat('#8c2338', luz=.0); X0, Z0 = (.185, -.015) if not s.v else (.165, .0); A, B = ((.078, .080) if s.ve else (.098, .118)) if not s.v else (.066, .060); K = 26; a = np.arange(K)*2*pi/K
        def pega(pts, e): pts = np.asarray(pts, float); return np.stack([pts[:, 0], s.fr(pts)-e, pts[:, 1]], -1)
        def disco(fn, m, idx, e, n=K):
            F = [tuple(range(n))]
            def g(t): s.P(t); q = fn(t); return s.Hc(pega(np.vstack([q, q.mean(0)[None]]), e))
            return din('h_cara', g, m, [(n, (j+1) % n, j) for j in range(n)], idx, 'personas')
        def oj(l, rx, rz, dx=0, dz=0, mv=0):
            def f(t):
                p = s.P(t); o = max(.0, p['ojo']); x = l*X0+rx*np.cos(a)+dx+p['mira'][0]*mv; z = Z0+dz+p['mira'][1]*mv+rz*np.sin(a); up = Z0+B*o*(1-.35*((x-l*X0)/A)**2)*.92; lo = Z0-B*o*(1-.45*((x-l*X0)/A)**2)*.95; z = np.clip(z, lo, up); q = A*np.sqrt(np.clip(1-((z-Z0)/B)**2, 0, 1)); return np.stack([l*X0+np.clip(x-l*X0, -q, q), z], -1)
            return f
        def cinta(l, fn, m, e, idx, n=14):
            """trazo con grosor: fn(t) -> puntos (n,2), grosor (n)"""
            def g(t): P_, r = fn(t); T_ = np.gradient(P_, axis=0); N_ = np.stack([-T_[:, 1], T_[:, 0]], -1); N_ /= np.linalg.norm(N_, axis=1)[:, None]+1e-9; r = np.asarray(r)[:, None]; return s.Hc(pega(np.vstack([P_+N_*r, P_-N_*r]), e))
            din('h_trazo', g, m, [(j, j+1, j+1+n, j+n) for j in range(n-1)], idx, 'personas')
        u = np.linspace(-1, 1, 14)
        for l in (-1, 1):
            if not s.v: disco(oj(l, A, B), bl, i, .006)
            else: disco(oj(l, A, B), bl, i, .006)
            q = (.050 if s.ve else .068) if not s.v else .042; disco(oj(l, q, q*1.28, mv=.045), iris, i, .010); disco(oj(l, q*.55, q*.74, mv=.045), INK, i, .013); disco(oj(l, q*.34, q*.36, -.022, .042 if not s.v else .02, .045), lz, i, .017)
            def pest(t, l=l): p = s.P(t); o = p['ojo']; c = .055*(p['sonrisa'] > .8)*(1-min(1, o*3)); x = l*X0+u*A*1.12; z = Z0+B*o*(1-.35*u**2)*.92+c*(1-u*u)*1.3-.02*(1-o); return np.stack([x, z+.012*u*l*0], -1), (.016+.012*(u*l > .2)*np.abs(u))*(1 if not s.v else .72)*np.sqrt(np.clip(1.02-u**8, 0, 1))
            cinta(l, pest, INK, .019, i)
            def cej(t, l=l): p = s.P(t); k = p['ceja']; x = l*X0*1.02+u*.10; z = Z0+(.205 if not s.v else .15)+.05*k+.022*(1-u*u)+.02*k*(-u*l); return np.stack([x, z], -1), (.012 if not s.v else .030)*np.sqrt(np.clip(1.05-u**2, 0, 1))
            cinta(l, cej, mat('#2a1736') if not s.v else mat('#f4eefc'), .02, i)
            if not s.v and not s.ve: disco(lambda t, l=l: np.stack([l*.265+.062*np.cos(a), -.165+.030*np.sin(a)], -1), mat('#ea7a62'), i, .009)
        zb = -.262 if not s.v else -.315
        def boc(t):
            p = s.P(t); b, sn = p['boca'], p['sonrisa']; w = .060+.055*sn-.02*b*(sn < .3); x = w*np.cos(a); z = np.sin(a); zz = np.where(z > 0, .016*b*z, (.020*b+.095*b)*z); 
            if p.get('sopla'): return np.stack([.030*np.cos(a), zb+.028*np.sin(a)], -1)
            return np.stack([x, zb+zz+.045*sn*(x/w)**2*(1-.0*b)-.0], -1)
        disco(boc, mat('#7a1c34'), i, .008); 
        def lab(t): p = s.P(t); b, sn = p['boca'], p['sonrisa']; w = .060+.055*sn; x = u*w*1.05; return np.stack([x, zb+.016*b*np.sqrt(np.clip(1-u*u, 0, 1))+.045*sn*u*u], -1), .0085*np.sqrt(np.clip(1.05-u**2, 0, 1))*(0 if p.get('sopla') else 1)
        cinta(1, lab, INK, .012, i)
        def len_(t): p = s.P(t); b = p['boca']; return np.stack([.042*np.cos(a), zb-.075*b+.022*b*np.sin(a)], -1)
        disco(len_, mat('#ff7d8a'), i, .011 if not s.v else .009)
    # --- rebozo al viento ---
    def rebozo(s):
        n, k = 40, 9; u = np.linspace(0, 1, n); v = np.linspace(-1, 1, k)
        def cue(t):   # vuelta sobre los hombros
            s.P(t); a = np.linspace(0, 2*pi, 26); r = []
            for q in np.linspace(-1, 1, 7): r.append(np.stack([(.112+.022*(1-q*q)+.022*q*-1)*np.sin(a), (.082+.022*(1-q*q)-.02*q)*np.cos(a)*-1, .825+.034*q-.030*np.cos(a)], -1))
            return s.W(np.stack(r).reshape(-1, 3))
        m = mat('#12b5a6'); din('h_reb', cue, m, [(i*26+j, i*26+j+1, (i+1)*26+j+1, (i+1)*26+j) for i in range(6) for j in range(25)], s.i+12, 'personas')
        for l, largo in ((-1, .62), (1, .78)):
            def col(t, l=l, La=largo):
                p = s.P(t); w = p['viento']; a = s.W((l*.075, .075, .80)); d = s.R@s.vi; q = a.copy(); C = []; lat = nm(np.cross(d, V(0, 0, 1)))
                for i_ in range(n): x = u[i_]; ca = -.95*(1-min(1, w*.8))-.32*(1-x)+.10*sin(7*t-6*x+l); q = q+(d*1.0+V(0, 0, ca)+lat*.42*sin(8.5*t-8*x+l*1.3)*x)*La/n; C.append(q.copy())
                C = np.array(C); T_ = np.gradient(C, axis=0); T_ /= np.linalg.norm(T_, axis=1)[:, None]; anc = np.cross(T_, lat*np.ones((n, 1))); anc /= np.linalg.norm(anc, axis=1)[:, None]+1e-9; g = 1.1*np.sin(6*t-7*u+l)[:, None]*u[:, None]; an = anc*np.cos(g)+lat*np.sin(g); W_ = (.045+.055*u)[:, None, None]
                return (C[:, None]+an[:, None]*v[None, :, None]*W_+lat*(.012*np.sin(v*5+9*t-9*u[:, None]))[..., None]).reshape(-1, 3)
            din('h_reb', col, m, [(i*k+j, i*k+j+1, (i+1)*k+j+1, (i+1)*k+j) for i in range(n-1) for j in range(k-1)], s.i+12, 'personas')
def torno_v(pf, k): a = np.arange(k)*2*pi/k; return np.array([(r*cos(x), r*sin(x), z) for r, z in pf for x in a])
AR3 = lambda g: np.array([[cos(g), -sin(g), 0], [sin(g), cos(g), 0], [0, 0, 1.]]); rotx = lambda a: np.array([[1, 0, 0], [0, cos(a), -sin(a)], [0, sin(a), cos(a)]]); roty = lambda a: np.array([[cos(a), 0, sin(a)], [0, 1, 0], [-sin(a), 0, cos(a)]])
def caracol(fn, idx=80):
    """caracol marino; boquilla en el origen, crece hacia +X. fn(t) -> matriz 4x4"""
    n, k = 70, 40; u = np.linspace(0, 1, n); a = np.arange(k)*2*pi/k; from scipy.interpolate import PchipInterpolator as Pc; r = Pc([0, .04, .22, .42, .60, .72, .80, .88, .95, 1], [.030, .042, .115, .29, .37, .33, .235, .14, .065, .008])(u); v = []
    for i in range(n):
        x = u[i]; pasos = 1+.10*np.abs(np.sin(x*pi*11))*(x > .66)+.012*np.sin(x*60); kn = 1+.24*np.maximum(0, np.cos(a*4+x*5))**6*math.exp(-((x-.61)/.06)**2)+.12*np.maximum(0, np.cos(a*5+x*9))**5*math.exp(-((x-.76)/.03)**2); R = r[i]*pasos*kn; v.append(np.stack([np.full(k, x*1.25), R*np.cos(a), R*np.sin(a)], -1))
    malla('caracol', np.vstack(v), caras(n, k), None, mat('#ffe2b8'), idx, fn)
    m, q = 26, 14; w = []   # labio abierto
    for i in range(m):
        x = i/(m-1); c = .30+.66*x; e = sin(pi*x)**.6; r0 = np.interp(c/1.25, u, r)
        for j in range(q): b = j/(q-1); an = -1.75-1.15*b; R = r0*(.96+.75*e*b**1.4); w.append((c, R*cos(an)*1.0, R*sin(an)))
    malla('labio', np.array(w), [(i*q+j, i*q+j+1, (i+1)*q+j+1, (i+1)*q+j) for i in range(m-1) for j in range(q-1)], None, mat('#ff8f8a'), idx+1, fn)
def cuadro_gente(t):
    for g in GEN: g.t = None
    for o, fn in MOV: o.matrix_world = Matrix(fn(t).tolist())
def limpia_gente(): MOV.clear(); GEN.clear()
