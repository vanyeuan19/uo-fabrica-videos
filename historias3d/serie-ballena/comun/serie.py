"""Piezas de la serie de la ballena: escenarios, personajes y ayudas que comparten los capítulos. Cada cNN/cap.py hace: from serie import *"""
import sys, os, json; from tiempos import V_, AC; import planos as P; from planos import *
BO = json.load(open(AC+'/boca.json')) if os.path.exists(AC+'/boca.json') else {}; V = lambda *a: AR(a, float)
def boca(k, t):
    """cuánto se abre la boca en este momento de la voz k"""
    i = int((t-V_[k][1])*12+1e-6); L = BO.get(k, []); return .12+.80*min(1, L[i])*(1 if i % 2 else .82) if t >= V_[k][1] and i < len(L) and L[i] > 0 else 0
hab = lambda k, t: V_[k][1]-.05 <= t <= V_[k][1]+len(BO.get(k, []))/12
def par(t, s=0., c=2.7): return .06 if (t+s) % c < .13 else 1.
MUD = {'cielo': NOCHE['cielo']}
CERCA = {**NOCHE, 'gan': 1.62, 'piel': 1.12, 'pielt': (.90, 1.22, 1.55), 'sombra': '#7068ba', 'media': '#bcaae4', 'claro': '#fff0dc', 'rimc': '#8fe6ff', 'rimk': .42, 'sol': None, 'niebla': (45, 420, .66), 'corte': (.12, .16), 'corte2': (.60, .66), 'suaves': (20, 70), 'sin_rim': (20, 70)}
CALLE = {**CERCA, 'niebla': (14, 60, .55)}
def farol(p, h=1.9, col='#ffc45a', idx=64):
    x, y, z = p; tubo('poste', lambda t: (AR([(x, y, z), (x, y, z+h*.5), (x, y, z+h)]), np.full(3, .035)), mat('#3a2a5e'), 8, idx, 'fondo'); caja('luzf', (x, y, z+h+.16), (.20, .20, .28), mat(col, luz=1.7), idx+1); torno('tapa', [(.17, 0), (.15, .05), (.03, .14), (.01, .18)], (x, y, z+h+.30), mat('#3a2a5e'), 12, idx+2)
def mirador(casas=True, mar=True):
    N.cerro((0, -4.0, -.25), 7.2, 30, mat('#5b4aa0'), 8, cae=.4, mp=mat('#2b5f78')); N.maguey((-1.75, 1.3, 0), 1.0, 3); N.maguey((2.1, 1.9, 0), .8, 5); m = mat('#ffffff'); farol((1.32, 1.05, 0))
    if mar: N.mar(m, -90, 90, 34, 420, -20, 11, 5, crece=.0032)
    if casas: N.cerro((-7, 165, 16), 11.5, 60, mat('#5b4aa0'), 5, mp=mat('#3f8f86')); N.pueblo((-7, 165, 16.3), 10.6, 22, .95, 4, ((-2.2, 1.2, 0), 1.05))
def cuna(per, t, p0, d, e=.21):
    """caracol acostado sobre la mano: p0 y d en los ejes de la persona"""
    per.P(t); X = per.Rt@G.nm(AR(d, float)); Z = G.nm(per.Rt@V(0, -.35, .9)); Z = G.nm(Z-X*(X@Z)); Y = np.cross(Z, X); M = np.eye(4); M[:3, 0], M[:3, 1], M[:3, 2] = X*e, Y*e, Z*e; M[:3, 3] = per.W(p0)-X*e*.55; return M
def mzc(A, B, k):
    M = A*(1-k)+B*k; e = np.linalg.norm(A[:3, 0]); X = G.nm(M[:3, 0]); Z = G.nm(M[:3, 2]-X*(X@M[:3, 2])); M[:3, 0], M[:3, 2], M[:3, 1] = X*e, Z*e, np.cross(Z, X)*e; return M
# poses de base: Alba a la izquierda, el abuelo a la derecha
def A0(t, **k): return {**dict(pos=(-.34, -.05, .06), giro=.55, cab=(.10, -.04, .02*sin(1.3*t)), mD=(-.17, -.12, .60), mI=(.17, -.12, .60), rD=((0, -.25, -1), (-1, 0, 0)), rI=((0, -.25, -1), (1, 0, 0)), sonrisa=.45, ojo=par(t, .4), viento=.55+.12*sin(1.7*t), dv=(1, .35, .1), ceja=.1), **k}
def C0(t, **k): return {**dict(pos=(.42, .10, .06), giro=-.55, cab=(-.10, .06, 0), mD=(-.20, -.27, 1.02), mI=(.31, -.10, .84), rD=((.55, -.7, .15), (0, .1, 1)), rI=((0, -.2, -1), (1, 0, 0)), sonrisa=.6, ojo=par(t, 1.5, 3.1), viento=.45+.1*sin(1.4*t), dv=(1, .4, 0), ceja=0), **k}
class Q:
    """plano en el mirador: pa y pn dan las poses; conc dice quién lleva el caracol"""
    luz = (.50, -.80, .20); casas = True; est = CERCA; cam = ((-.15, -4.7, 1.05), (0, 0, 1.18), 50); cam2 = None; dur = 3; conc = 'abuelo'; extra = None
    def pn(s, t): return A0(t)
    def pa(s, t): return C0(t)
    def cc(s, t): return cuna(s.a, t, (-.17, -.33, 1.10), (-.75, -.45, .25), .23)
    def monta(s):
        mirador(s.casas); s.n = Persona('nina', s.pn, idx=50); s.a = Persona('abuelo', s.pa, idx=100)
        if s.conc: caracol(s.cc)
        if s.extra: s.extra()
    def cuadro(s, t): a, b = s.cam, s.cam2 or s.cam; k = sm(-.3, s.dur+.3, t); q = [tuple(AR(x, float)*(1-k)+AR(y, float)*k) for x, y in zip(a[:2], b[:2])]; return q[0], q[1], a[2]*(1-k)+b[2]*k, .004*ruido(t)
    def estilo(s, t): return s.est
# ---------- el guajolote ----------
def guajolote(p, g, pose, e=1., idx=120):
    """Licenciado. pose(t) -> dict(giro, sube, ladea, ojo, alto): solo mueve cuello y cabeza"""
    R = AR3(g); p = V(*p); W = lambda v: p+(np.asarray(v, float)*e)@R.T; ro = lambda t: np.vstack([np.c_[R*e, p], [0, 0, 0, 1]])
    c1, c2, cl = '#8a5140', '#c07a48', '#fff0cf'
    v, F, n = G.esc_(lambda X, Y, Z: G.su(G.su(G.el(X, Y, Z, (0, .04, .40), (.21, .27, .22)), G.el(X, Y, Z, (0, -.12, .47), (.15, .15, .17)), .10), G.el(X, Y, Z, (0, .26, .46), (.12, .14, .10)), .08), (-.4, .4, -.5, .6, .05, .8), 70); G.malla('gcu', v, F, n, mat(c1), idx, ro)
    for l in (-1, 1):
        v, F, n = G.esc_(lambda X, Y, Z: G.el(X, Y, Z, (l*.20, .06, .40), (.05, .20, .13)), (-.4, .4, -.4, .5, .1, .7), 50); G.malla('gala', v, F, n, mat(c2), idx+1, ro); tubo('gpata', lambda t, l=l: (W([(l*.08, .02, .22), (l*.08, .03, .12), (l*.08, .0, .02)]), np.full(3, .016*e)), mat('#f08a4a'), 8, idx+2, 'personas')
        for a in (-.6, 0, .6): tubo('gdedo', lambda t, l=l, a=a: (W([(l*.08, .0, .02), (l*.08+.09*sin(a), -.09*cos(a), .012)]), AR([.015, .008])*e), mat('#f08a4a'), 8, idx+2, 'personas')
    for i in range(13):   # cola de abanico: tres franjas por pluma
        a = -1.25+2.5*i/12; d = V(sin(a), .30, cos(a)); d /= np.linalg.norm(d); b = V(0, .30, .42); lat = np.cross(d, (0, 1, 0)); lat /= np.linalg.norm(lat)
        for j, (u0, u1, k) in enumerate(((.05, .62, c2), (.62, .78, '#2a1a34'), (.78, .97, cl))):
            u = np.linspace(u0, u1, 8); w = .075*np.sqrt(np.clip(1-((u-.55)/.46)**2, .02, 1))*(.35+.9*u); q = np.stack([b+d*.50*u[:, None]+lat*w[:, None]*s_+V(0, .012*(i % 2), 0) for s_ in (-1, 1)], 1).reshape(-1, 3); G.malla('gcola', q, [(r*2, r*2+1, r*2+3, r*2+2) for r in range(7)], None, mat(k), idx+3+j, ro)
    def cz(t):
        q = dict(giro=0, sube=0, ladea=0, ojo=.55, alto=0, ade=0); q.update(pose(t)); C = V(q['ade']*sin(q['giro']), -.27-q['ade'], .82+q['alto']); return q, C
    def mc(t): q, C = cz(t); M = np.eye(4); M[:3, :3] = R@AR3(q['giro'])@rotx(q['sube'])@roty(q['ladea'])*e; M[:3, 3] = W(C); return M
    tubo('gcuello', lambda t: (W(suaviza([V(0, -.16, .50), V(0, -.27, .60), V(0, -.27, .72)*.5+cz(t)[1]*.5-V(0, 0, .02), cz(t)[1]+V(0, .01, .0)], 12)), np.linspace(.085, .048, 12)*e), mat('#7fb8d6'), 14, idx+7, 'personas')
    v, F, n = G.esc_(lambda X, Y, Z: G.su(G.el(X, Y, Z, (0, 0, 0), (.075, .088, .078)), G.el(X, Y, Z, (0, -.06, -.02), (.05, .05, .042)), .03), (-.15, .15, -.2, .15, -.15, .15), 50); G.malla('gcab', v, F, n, mat('#9fd0e6'), idx+8, mc)
    G.malla('gpico', anillos(bez((0, -.09, -.01), (0, -.14, 0), (0, -.18, -.01), (0, -.20, -.055), 9), AR([.036, .036, .034, .030, .026, .021, .015, .010, .003]), k=10, eje=(1, 0, 0)), caras(9, 10), None, mat('#ffb63a'), idx+9, mc)
    G.malla('gmoco', anillos(bez((.0, -.09, .05), (.02, -.17, .06), (.058, -.19, .0), (.052, -.165, -.10), 10), AR([.014, .02, .022, .023, .023, .022, .021, .020, .017, .006]), k=10, eje=(1, 0, 0)), caras(10, 10), None, mat('#ff3b4a'), idx+10, mc)
    for x, y, z, r in ((0, -.07, -.10, .034), (.022, -.05, -.145, .028), (-.02, -.055, -.15, .028), (0, -.05, -.19, .024)): v, F, n = G.esc_(lambda X, Y, Z: G.el(X, Y, Z, (x, y, z), (r, r*.8, r*1.2)), (-.1, .1, -.15, .05, -.26, .0), 40); G.malla('gbarba', v, F, n, mat('#ff3b4a'), idx+10, mc)
    a = np.arange(24)*2*pi/24; dis = lambda c, r1, r2, y: np.stack([c[0]+r1*np.cos(a), np.full(24, y), c[1]+r2*np.sin(a)], -1); INK = mat('#1a0c22', luz=1.)
    for l in (-1, 1):
        RL = np.array([[cos(l*.92), -sin(l*.92), 0], [sin(l*.92), cos(l*.92), 0], [0, 0, 1]])
        def ojo_(r1, r2, y, m, i, corta, dx=0): 
            def mt(t): M = mc(t).copy(); L = np.eye(4); L[:3, :3] = RL; return M@L
            def fnp(t): o = cz(t)[0]['ojo']; q = dis((dx, .018), r1, r2, y); 
            v = dis((dx, .018), r1, r2, y); 
            if corta is not None: v[:, 2] = np.minimum(v[:, 2], .018+corta)
            G.malla('gojo', v, [tuple(range(24))], None, m, i, mt)
        ojo_(.040, .040, -.0855, INK, idx+11, .020); ojo_(.034, .034, -.087, mat('#fff7ea'), idx+11, .012); ojo_(.018, .020, -.0885, INK, idx+11, .010, l*-.006)
        G.malla('gceja', np.stack([np.r_[np.linspace(-.027, .027, 8), np.linspace(.027, -.027, 8)], np.full(16, -.0905), np.r_[.026+.010*l*np.linspace(-1, 1, 8), .042+.010*l*np.linspace(1, -1, 8)]], -1), [tuple(range(16))], None, mat('#3a2140'), idx+12, lambda t, L=np.block([[RL, np.zeros((3, 1))], [np.zeros((1, 3)), 1]]): mc(t)@L)
    for l in (-1, 1): G.malla('gmono', V(0, -.365, .575)+AR([(0, 0, .012), (l*.095, -.0, .052), (l*.105, 0, 0), (l*.095, 0, -.052), (0, 0, -.012)]), [(0, 1, 2, 3, 4)], None, mat('#d6256e', luz=.0), idx+13, ro)
    G.malla('gnudo', *(lambda q: (q[0], q[1], None))(G.esc_(lambda X, Y, Z: G.el(X, Y, Z, (0, -.372, .575), (.022, .016, .024)), (-.05, .05, -.42, -.3, .52, .63), 30)), mat('#ff5fa2'), idx+14, ro)
def soplando(t, t0=.45, **k):
    a = sm(0, t0-.12, t); b = sm(t0-.12, t0, t); so = t >= t0; v = .006*sin(40*t)*so
    return C0(t, **{**dict(pos=(.0, 0, .06), giro=-.75, incl=.05*a*(1-b)-.10*b, cab=(0, .02+.06*a*(1-b)-.14*b, 0), mD=(-.095, -.335, 1.25+.145*b+v), mI=(.095, -.335, 1.25+.145*b+v), rD=((.5, -.75, .15), (-.55, -.3, .4)), rI=((-.5, -.75, .15), (.55, -.3, .4)), sopla=t > t0-.05, sonrisa=.1, ceja=.15-.7*b, ojo=1-.94*b, viento=.9+.8*so, dv=(-1, .2, .1), codo=(1., .1, -.6)), **k})
def boquilla(per, t, t0=.45, e=.235): b = sm(t0-.12, t0, t); return conch(per, t, .16+.24*b, -.175, 1.30+.125*b, e)
def callejon(m=None):
    R = random.Random(7)
    for l in (-1, 1):
        for i in range(7): N.casa((l*(2.55+R.uniform(0, .25)), -1+i*2.7, -.1), (2.6, 2.55, R.uniform(3.2, 4.8)), ('#e8826a', '#4aa3b8', '#f0b25a', '#e0608f', '#fbe3bd')[(i+(l > 0)*2) % 5], 0, luz=(i*3+(l > 0)) % 4 == 0); caja('pta', (l*1.24, -.1+i*2.7, .75), (.06, .62, 1.5), mat('#5b2350'), 37)
        for i in (0, 2, 4): farol((l*1.08, .8+i*2.7+(l > 0)*2.7, -.05), 2.1)
    N.iglesia((0, 27, 0), 2.0); caja('piso', (0, 12, -.3), (20, 60, .5), mat('#8a6fa8'), 33); r = np.random.default_rng(4); v = []; f = []
    for i in range(150): x, y, e = r.uniform(-1.15, 1.15), r.uniform(-2, 17), r.uniform(.07, .15); k = len(v); v += [(x+e*1.3*cos(a), y+e*sin(a), -.045) for a in np.arange(7)*2*pi/7]; f.append(tuple(range(k, k+7)))
    obj('laja', v, f, mat('#6f5694'), 34, False)
    for i, y in enumerate((1.5, 5, 8.5, 12, 15.5)): N.picado((-1.35, y, 2.75+.05*i), (1.35, y+.3, 2.95), 7, sem=i)
def corre_(t, f=2.7, **k): h = 2*pi*f/2*t*2/2; b = abs(sin(h)); return dict(paso=h, zanc=.19, incl=.17, giro=0, cab=(.05*sin(h), -.12, 0), mD=(-.20, -.10-.12*sin(h), .64+.06*sin(h)), mI=(.20, -.10+.12*sin(h), .64-.06*sin(h)), rD=((.2, -1, .2), (-1, 0, .2)), rI=((-.2, -1, .2), (1, 0, .2)), codo=(.8, 1., -.2), viento=1.35, dv=(.12*sin(h), 1, .12), boca=.45+.2*b, sonrisa=1., ceja=.5, ojo=par(t, .5), **k)
def acuna(t, **k): return A0(t, **{**dict(giro=.60, mD=(-.09, -.25, .73), mI=(.09, -.25, .73), rD=((.2, -.7, .3), (0, .3, 1)), rI=((-.2, -.7, .3), (0, .3, 1))), **k})
# ---------- gente nueva ----------
from tiempos import D_
class Gente(Persona):
    """vecinos, doña Engracia y Bruno. ropa: nino, falda, c1 torso, c2 abajo, pelo, corte (chongo, corto, melena, capucha, calvo), y extras: lentes, delantal, bigote, sombrero, chal, botas, fantasma"""
    def __init__(s, pose, idx=50, **r):
        s.ro = r; s.q, s.pose, s.i = 'gente', pose, idx; ni = r.get('nino'); s.v = False; s.ve = not ni; s.t = None; s.h = r.get('h', .285 if ni else .262); G.GEN.append(s); s.kb = 1.05 if ni else 1.32
        s.D = dict(cz=1.0, cu=.845, ho=.79, an=.105, ci=.55, l1=.165, l2=.17) if ni else dict(cz=1.43, cu=1.285, ho=1.19, an=.128, ci=.78, l1=.238, l2=.238)
        D = s.D; fa = r.get('fantasma'); M = lambda c: mat(fa, luz=.55) if fa else mat(c); s.mp = M(r.get('piel', '#e4a077')); v, F, n, s.fr = G.cabeza(False); G.malla('cab', v, F, n, s.mp, idx, s.mc); s.pelo2(M); 
        if not fa: s.cara_()
        s.anil('cuello', [(D['cu']-.06, .043 if ni else .052, .04 if ni else .050), (D['cu']+.04, .040 if ni else .048, .038 if ni else .046)], s.mp, idx+1); c1, c2 = r.get('c1', '#4aa3b8'), r.get('c2', '#6a4a8a'); e = r.get('ancho', 1.)
        esc = lambda L, k=1: [(z, a*e*k, b*e*k) for z, a, b in L]
        if ni:
            s.anil('abrigo', esc([(.870, .05, .05), (.835, .085, .07), (.80, .135, .088), (.70, .155, .115), (.55, .18, .145), (.36, .215, .185), (.35, .205, .175)]), M(c1), idx+2, vu=.35, pl=.02); s.piernas((.055, .30, .044, .036), M(c2), r.get('zap', '#7a3b2a')); 
        else:
            s.anil('torso', esc([(1.300, .06, .058), (1.265, .11, .085), (1.20, .185, .110), (1.05, .180, .128), (.90, .160, .120), (.76, .180, .138), (.75, .172, .13)]), M(c1), idx+2, vu=.08)
            if r.get('falda', 1): s.anil('falda', esc([(.90, .135, .115), (.78, .19, .155), (.50, .25, .21), (.16, .315, .275), (.15, .30, .262)]), M(c2), idx+3, vu=.7, pl=.045); s.piernas((.07, .22, .045, .036), s.mp, '#5a2a3a')
            else: s.piernas((.085, .80, .076, .060), M(c2), '#5a3322')
        vm, fm, nn = G.mano(); k = .054 if ni else .060
        for l in (-1, 1):
            tubo('h_brazo', lambda t, l=l: s.brazo(t, l, 0), s.mp, 14, idx+4, 'personas'); tubo('h_manga', lambda t, l=l: s.mangal(t, l), M(r.get('manga', c1)), 18, idx+5, 'personas'); G.malla('mano', vm*V(1, l, 1)*k, fm if l > 0 else fm[:, ::-1], nn*V(1, l, 1), s.mp, idx+6, lambda t, l=l: s.mm(t, l))
        if r.get('delantal'):
            a = np.linspace(-2.35, -.79, 16); L = AR([(1.02, .186, .134), (.86, .172, .130), (.78, .200, .163), (.55, .250, .212), (.36, .285, .245)])
            def de(t): s.P(t); return s.W(np.stack([L[:, 1:2]*np.cos(a), L[:, 2:3]*np.sin(a), np.repeat(L[:, :1], 16, 1)], -1).reshape(-1, 3))
            din('h_delantal', de, M(r['delantal']), [(i*16+j, (i+1)*16+j, (i+1)*16+j+1, i*16+j+1) for i in range(4) for j in range(15)], idx+13, 'personas')
        if r.get('chal'): s.chal(M(r['chal']))
        if r.get('parche'):
            for x, z, c, g in ((-.10, .52, '#e0608f', .2), (.09, .66, '#4aa3b8', -.15), (.02, .43, '#f0b25a', .1)):
                y = -math.sqrt(max(.01, 1-(x/np.interp(z, [.36, .55, .7, .8], [.215, .18, .155, .135]))**2))*np.interp(z, [.36, .55, .7, .8], [.185, .145, .115, .088])-.006; q = AR([(-.032, -.03), (.032, -.03), (.032, .03), (-.032, .03)]); q = AR([(u*cos(g)-w*sin(g), u*sin(g)+w*cos(g)) for u, w in q]); din('h_parche', lambda t, q=q, x=x, y=y, z=z: (s.P(t), s.W([(x+u, y+.10*abs(u), z+w) for u, w in q]))[1], M(c), [(0, 1, 2, 3)], idx+13, 'personas')
    def mangal(s, t, l):
        C, r = s.brazo(t, l, 0); n = 13 if s.ro.get('larga', 1) else 8; k = .82 if s.ro.get('nino') else 1.2; return C[:n], np.linspace(.050, .054, n)*k*s.ro.get('mg', 1.)
    def chal(s, m):
        D = s.D; z0 = D['ho']; k = 1.55 if not s.ro.get('nino') else 1.05
        def cue(t): s.P(t); a = np.linspace(0, 2*pi, 30); return s.W(np.stack([np.stack([w*k*np.sin(a), w*k*.72*np.cos(a)*-1, np.full(30, z)-.05*np.cos(a)*(j/5)], -1) for j, (z, w) in enumerate(((z0+.10, .045), (z0+.07, .085), (z0+.02, .135), (z0-.08, .165), (z0-.20, .185), (z0-.21, .178)))]).reshape(-1, 3))
        din('h_chal', cue, m, [(i*30+j, (i+1)*30+j, (i+1)*30+j+1, i*30+j+1) for i in range(5) for j in range(29)], s.i+12, 'personas')
    def pelo2(s, M):
        r = s.ro; c = r.get('pelo', '#2a1838'); m = M(c); i = s.i+9; co = r.get('corte', 'corto')
        def cas(X, Y, Z):
            d = el_(X, Y, Z, (0, .06, .12), (.475, .50, .465))
            if co in ('melena', 'chongo'): d = G.su(d, el_(X, Y, Z, (0, .20, -.10), (.41, .36, .26)), .10)
            if co == 'calvo': return np.maximum(np.maximum(d, Z-.12), -(Y-.02))
            return np.maximum(np.maximum(d, -(np.sqrt(((Y+.60)/.46)**2+((Z+.12)/.46)**2)-1)*.4), -(Z+(.42 if co != 'corto' else .16)))
        if co != 'capucha': v, F, n = G.esc_(cas, (-.6, .6, -.6, .68, -.5, .7), 70); G.malla('casco', v, F, n, m, i, s.mc)
        if co == 'corto':
            for x0, x1, z1, w in ((-.10, -.34, .16, .13), (-.04, -.20, .24, .14), (.02, -.02, .22, .14), (.08, .17, .25, .14), (.12, .34, .15, .13)):
                Q_ = bez((x0, -.10, .62), (x0*.6+x1*.5, -.40, .62), (x1*.95, -.52, .42), (x1, -.45+.45*max(0, abs(x1)-.2), z1), 12); q = np.sin(pi*np.clip(np.linspace(.18, 1, 12), 0, 1))**.7*w+.004; G.malla('fleco', anillos(Q_, q, q*.32, eje=(1, 0, 0), k=12), caras(12, 12), None, m, i, s.mc)
            if r.get('gallito', 0): Q_ = bez((.02, .0, .55), (.02, .02, .72), (.08, .08, .80), (.17, .04, .76), 10); G.malla('gallo', anillos(Q_, np.linspace(.07, .008, 10), k=10), caras(10, 10), None, m, i, s.mc)
        if co in ('chongo', 'melena'):
            for l in (-1, 1): Q_ = bez((l*.03, -.14, .60), (l*.22, -.42, .52), (l*.40, -.40, .26), (l*.43, -.16, -.02), 14); q = np.sin(pi*np.clip(np.linspace(.15, 1, 14), 0, 1))**.7*.13+.004; G.malla('fleco', anillos(Q_, q, q*.35, eje=(1, 0, 0), k=12), caras(14, 12), None, m, i, s.mc)
        if co == 'chongo': v, F, n = G.esc_(lambda X, Y, Z: el_(X, Y, Z, (0, .16, .66), (.20, .20, .17)), (-.4, .4, -.2, .5, .3, .95), 40); G.malla('chongo', v, F, n, m, i+1, s.mc)
        if co == 'capucha':
            def ca(X, Y, Z): d = el_(X, Y, Z, (0, .05, .08), (.56, .56, .60)); return np.maximum(np.maximum(d, -(np.sqrt((X/.40)**2+((Z-.02)/.47)**2+np.where(Y > 0, 9, 0))-1)*.4), -(Z+.46))
            v, F, n = G.esc_(ca, (-.7, .7, -.7, .75, -.6, .8), 80); G.malla('capucha', v, F, n, M(r.get('capucha', r.get('c1', '#5a7a9a'))), i, s.mc)
        if r.get('lentes'):
            a = np.linspace(0, 2*pi, 30)
            for l in (-1, 1): Q_ = np.stack([l*.185+.125*np.cos(a), -.492-.0*a+.10*abs(np.cos(a)*.5+.5*l*np.cos(a))*0, -.015+.125*np.sin(a)], -1); G.malla('lente', anillos(Q_[:-1], .013, k=6), [(u*6+j, u*6+(j+1) % 6, ((u+1) % 29)*6+(j+1) % 6, ((u+1) % 29)*6+j) for u in range(29) for j in range(6)], None, M('#3a1f4a'), i+3, s.mc); G.malla('varilla', anillos(np.linspace(V(l*.31, -.48, .0), V(l*.45, .0, .02), 6), .012, k=6), caras(6, 6), None, M('#3a1f4a'), i+3, s.mc)
            G.malla('puente', anillos(bez((-.06, -.50, .0), (-.03, -.53, .02), (.03, -.53, .02), (.06, -.50, .0), 6), .012, k=6), caras(6, 6), None, M('#3a1f4a'), i+3, s.mc)
        if r.get('bigote'):
            for l in (-1, 1): Q_ = bez((l*.012, -.48, -.19), (l*.08, -.51, -.17), (l*.16, -.45, -.21), (l*.21, -.38, -.24), 10); q = AR([.03, .042, .048, .048, .044, .038, .03, .022, .013, .004]); G.malla('bigote', anillos(Q_, q, q*.7, eje=(0, 0, 1), k=10), caras(10, 10), None, m, i+3, s.mc)
        if r.get('sombrero'):
            w = G.torno_v([(.02, .80), (.20, .80), (.32, .72), (.38, .52), (.44, .34), (.52, .30), (.80, .27), (.98, .33), (.96, .29), (.78, .23), (.44, .26)], 48); w[:, 1] += .03; G.malla('sombrero', w, caras(11, 48, True), None, M(r['sombrero']), i+4, s.mc)
        if r.get('gorro'): v, F, n = G.esc_(lambda X, Y, Z: np.maximum(el_(X, Y, Z, (0, .05, .16), (.52, .54, .50)), -(Z-.12)), (-.7, .7, -.7, .75, 0, .8), 60); G.malla('gorro', v, F, n, M(r['gorro']), i+4, s.mc)
el_ = G.el
ENG = dict(c1='#7a2f6a', c2='#4a2a6e', pelo='#b9a4c9', corte='chongo', lentes=1, delantal='#e9dcc0', piel='#e8b088', manga='#7a2f6a')
BRU = dict(nino=1, c1='#f2b632', c2='#4a5a8a', pelo='#3a2030', corte='corto', gallito=1, zap='#d0453a', piel='#d99a78', parche=1, manga='#f2b632')
VEC = [dict(c1='#6fc3c9', c2='#c4246f', corte='chongo', pelo='#3a1f38', chal='#e8826a'), dict(falda=0, c1='#fff1da', c2='#5a4a8a', bigote=1, sombrero='#e8b85a', pelo='#2a1838'), dict(c1='#f0b25a', c2='#2f8f86', corte='melena', pelo='#5a2a2a'), dict(falda=0, c1='#e0453a', c2='#3a4a7a', corte='calvo', bigote=1, pelo='#d9d3e6', ancho=1.12), dict(c1='#9a6fd0', c2='#e0608f', corte='chongo', pelo='#d9d3e6', chal='#fbe3bd'), dict(falda=0, c1='#4aa3b8', c2='#6a4a3a', gorro='#c4246f', pelo='#2a1838')]
ABA = [dict(c1='#7d8fa6', c2='#5d6b85', corte='capucha', capucha='#8fa3b8', piel='#e6bda0', pelo='#4a3a4a'), dict(falda=0, c1='#8a9a86', c2='#5a6470', sombrero='#a8a890', piel='#e6bda0', bigote=1, pelo='#5a4a50'), dict(c1='#a08aa8', c2='#66708a', corte='melena', piel='#e6bda0', pelo='#4a3a50', chal='#b8c4c8'), dict(falda=0, c1='#6f8a98', c2='#4a5568', corte='capucha', capucha='#6f8a98', piel='#e6bda0', pelo='#4a3a50')]
def E0(t, **k): return {**dict(pos=(0, 0, 0), giro=0, cab=(0, .02, 0), mD=(-.24, -.10, .78), mI=(.24, -.10, .78), rD=((0, -.25, -1), (-1, 0, 0)), rI=((0, -.25, -1), (1, 0, 0)), sonrisa=.2, ojo=par(t, .7, 3.3), viento=.3, dv=(1, .3, 0), ceja=0), **k}
def linterna(per, l=1, idx=66, col='#ffc45a', dz=0.):
    """farolito que cuelga de la mano"""
    def c(t): per.brazo(t, l, 0); return per.ma[l][0]-V(0, 0, .17-dz)
    ma = lambda dz_: (lambda t: np.vstack([np.c_[np.eye(3), c(t)+V(0, 0, dz_)], [0, 0, 0, 1]])); q = AR([(x*.055, y*.055, z*.075) for z in (-1, 1) for x, y in ((-1, -1), (1, -1), (1, 1), (-1, 1))]); G.malla('lz', q, [(3, 2, 1, 0), (4, 5, 6, 7), (0, 1, 5, 4), (1, 2, 6, 5), (2, 3, 7, 6), (3, 0, 4, 7)], None, mat(col, luz=1.6), idx, ma(0)); v = G.torno_v([(.085, .07), (.075, .10), (.02, .15), (.006, .19)], 12); G.malla('lt', v, caras(4, 12), None, mat('#3a2a5e'), idx+1, ma(0))
def gira(n, d, a, b, c, dd, e): pass
def arranca(g):
    P.PL.clear(); P.PL.update({int(k[1:]): v for k, v in g.items() if k[0] == 'C' and k[1:].isdigit()})
    for k, v in P.PL.items(): 
        if k in D_: v.dur = D_[k]
    if g['__name__'] == '__main__': P.corre(int(sys.argv[1]), sys.argv[2], *map(int, sys.argv[3:8]))
