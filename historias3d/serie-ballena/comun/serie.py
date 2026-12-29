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
nm_ = G.nm
def guajolote(p, g, pose, e=1., idx=120, alas=False):
    """Licenciado. pose(t) -> dict(giro, sube, ladea, ojo, alto): solo mueve cuello y cabeza"""
    fp = p if callable(p) else (lambda t, a=V(*p): a); fg = g if callable(g) else (lambda t: g)
    def ma_(t): q = pose(t); return AR3(fg(t))@rotx(q.get('cuerpo', 0))@roty(q.get('rueda', 0)), V(*fp(t))
    def W(t, v): R, p = ma_(t); return p+(np.asarray(v, float)*e)@R.T
    def ro(t): R, p = ma_(t); return np.vstack([np.c_[R*e, p], [0, 0, 0, 1]])
    def pa_(t, l): q = pose(t).get('paso'); z = l*pose(t).get('patas', 0); return V(z, 0, 0) if q is None else V(z, -.08*cos(q+(0 if l > 0 else pi)), max(0, sin(q+(0 if l > 0 else pi)))*.05)
    c1, c2, cl = '#8a5140', '#c07a48', '#fff0cf'
    v, F, n = G.esc_(lambda X, Y, Z: G.su(G.su(G.el(X, Y, Z, (0, .04, .40), (.21, .27, .22)), G.el(X, Y, Z, (0, -.12, .47), (.15, .15, .17)), .10), G.el(X, Y, Z, (0, .26, .46), (.12, .14, .10)), .08), (-.4, .4, -.5, .6, .05, .8), 70); G.malla('gcu', v, F, n, mat(c1), idx, ro)
    for l in (-1, 1):
        v, F, n = G.esc_(lambda X, Y, Z: G.el(X, Y, Z, (l*.20, .06, .40), (.05, .20, .13)), (-.4, .4, -.4, .5, .1, .7), 50); G.malla('gala', v, F, n, mat(c2), idx+1, ro); tubo('gpata', lambda t, l=l: (W(t, V(0, 0, 0)+AR([(l*.08, .02, .22), (l*.08, .03, .12), (l*.08, .0, .02)])+pa_(t, l)*AR([0, .5, 1])[:, None]), np.full(3, .016*e)), mat('#f08a4a'), 8, idx+2, 'personas')
        for a in (-.6, 0, .6): tubo('gdedo', lambda t, l=l, a=a: (W(t, AR([(l*.08, .0, .02), (l*.08+.09*sin(a), -.09*cos(a), .012)])+pa_(t, l)), AR([.015, .008])*e), mat('#f08a4a'), 8, idx+2, 'personas')
    for l in (-1, 1) if alas else ():   # alas abiertas: plumas en abanico
        for i in range(9):
            for j, (u0, u1, k_) in enumerate(((.0, .72, c2), (.72, 1., cl))):
                def pl(t, l=l, i=i, u0=u0, u1=u1):
                    ab = pose(t).get('abre', 0); a = (-.25+1.35*i/8)*ab+.9*(1-ab); d = V(l*cos(a), sin(a), .0); d = nm_(d+V(0, 0, pose(t).get('alza', .1)*ab*1.)); la = nm_(np.cross(d, (0, 0, 1))); L_ = (.30+.36*ab)*(1-.05*i); b = V(l*.19, .02+.03*i, .47); u = np.linspace(u0, u1, 5); w = .062*np.sqrt(np.clip(1-((u-.6)/.45)**2, .03, 1)); return W(t, np.stack([b+d*L_*u[:, None]+la*w[:, None]*s_-V(0, 0, .10)*(u[:, None]**2)*ab+V(0, 0, .006*i) for s_ in (-1, 1)], 1).reshape(-1, 3))
                din('gpluma', pl, mat(k_), [(r*2, r*2+1, r*2+3, r*2+2) for r in range(4)], idx+1, 'personas')
    for i in range(13):   # cola de abanico: tres franjas por pluma
        a = -1.25+2.5*i/12; d = V(sin(a), .30, cos(a)); d /= np.linalg.norm(d); b = V(0, .30, .42); lat = np.cross(d, (0, 1, 0)); lat /= np.linalg.norm(lat)
        for j, (u0, u1, k) in enumerate(((.05, .62, c2), (.62, .78, '#2a1a34'), (.78, .97, cl))):
            u = np.linspace(u0, u1, 8); w = .075*np.sqrt(np.clip(1-((u-.55)/.46)**2, .02, 1))*(.35+.9*u); q = np.stack([b+d*.50*u[:, None]+lat*w[:, None]*s_+V(0, .012*(i % 2), 0) for s_ in (-1, 1)], 1).reshape(-1, 3); G.malla('gcola', q, [(r*2, r*2+1, r*2+3, r*2+2) for r in range(7)], None, mat(k), idx+3+j, ro)
    def cz(t):
        q = dict(giro=0, sube=0, ladea=0, ojo=.55, alto=0, ade=0); q.update(pose(t)); C = V(q['ade']*sin(q['giro']), -.27-q['ade'], .82+q['alto']); return q, C
    def mc(t): q, C = cz(t); M = np.eye(4); R = ma_(t)[0]; M[:3, :3] = R@AR3(q['giro'])@rotx(q['sube'])@roty(q['ladea'])*e; M[:3, 3] = W(t, C); return M
    tubo('gcuello', lambda t: (W(t, suaviza([V(0, -.16, .50), V(0, -.27, .60), V(0, -.27, .72)*.5+cz(t)[1]*.5-V(0, 0, .02), cz(t)[1]+V(0, .01, .0)], 12)), np.linspace(.085, .048, 12)*e), mat('#7fb8d6'), 14, idx+7, 'personas')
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
# ---------- escenarios de la serie ----------
def quieto(dz): return lambda t: 0
def disco3(c, r, nor, m, idx, n=36, grupo='fondo'):
    nor = nm_(V(*nor)); u = nm_(np.cross(nor, (0, 0, 1.) if abs(nor[2]) < .9 else (1., 0, 0))); w = np.cross(nor, u); a = np.arange(n)*2*pi/n; return obj('disco', V(*c)+r*(np.cos(a)[:, None]*u+np.sin(a)[:, None]*w), [tuple(range(n))], m, idx, False, grupo=grupo)
def torre_reloj(p, e=1., hora=11, idx=150, luz=1.1, mins=0):
    """torre de Cielo Alto; la cara del reloj mira a -Y. hora puede ser función de t"""
    x, y, z = p; m, q = mat('#9a80b4'), mat('#a34a7a'); caja('tbase', (x, y, z+3.0*e), (2.3*e, 2.3*e, 6*e), m, idx); caja('tcorn', (x, y, z+6.1*e), (2.7*e, 2.7*e, .28*e), q, idx+1); caja('tcab', (x, y, z+7.4*e), (2.35*e, 2.35*e, 2.4*e), m, idx+2); caja('tcor2', (x, y, z+8.7*e), (2.8*e, 2.8*e, .26*e), q, idx+1); torno('ttecho', [(1.75*e, 0), (1.35*e, .5*e), (.6*e, 1.6*e), (.12*e, 2.3*e), (.03*e, 2.9*e)], (x, y, z+8.8*e), mat('#2fb7b0'), 8, idx+3)
    caja('tpta', (x, y-1.16*e, z+1.0*e), (.95*e, .08*e, 2.0*e), mat('#5b2350'), idx+4); yf = y-1.19*e; c = (x, yf, z+7.4*e); disco3((x, yf, c[2]), 1.02*e, (0, -1, 0), q, idx+4, 40); disco3((x, yf-.03*e, c[2]), .90*e, (0, -1, 0), mat('#ffe9b0', luz=luz), idx+5, 40)
    for i in range(12): a = i*pi/6; r = .76*e; b = .035*e if i % 3 else .06*e; caja('tmarca', (x+r*sin(a), yf-.05*e, c[2]+r*cos(a)), (b, .02*e, b*2.2), mat('#3a1f4a'), idx+6)
    h = hora if callable(hora) else (lambda t: hora)
    def ag(L_, w, f, k): din('taguja', lambda t: V(x, yf-(.06+.015*k)*e, c[2])+AR([(q_*cos(f(t))+r_*sin(f(t)), 0, -q_*sin(f(t))+r_*cos(f(t))) for q_, r_ in ((-w, -.12*e), (w, -.12*e), (w*.5, L_), (-w*.5, L_))]), mat('#3a1f4a'), [(0, 1, 2, 3)], idx+7, 'fondo')
    ag(.46*e, .055*e, lambda t: h(t)*pi/6, 0); ag(.70*e, .038*e, lambda t: h(t)*2*pi, 1)
    return c
def losas(x0, x1, y0, y1, n=160, z=-.045, col='#6f5694', piso='#8a6fa8', sem=4):
    caja('piso', ((x0+x1)/2, (y0+y1)/2, z-.255), (x1-x0+30, y1-y0+30, .5), mat(piso), 33); r = np.random.default_rng(sem); v = []; f = []
    for i in range(n): x, y, e = r.uniform(x0, x1), r.uniform(y0, y1), r.uniform(.10, .24); k = len(v); v += [(x+e*1.3*cos(a), y+e*sin(a), z) for a in np.arange(7)*2*pi/7]; f.append(tuple(range(k, k+7)))
    obj('laja', v, f, mat(col), 34, False)
def plaza(hora=11, luces=True, mins=0):
    """la plaza vista desde -Y: torre al fondo, casas en herradura, papel picado"""
    losas(-7, 7, -5, 9); C = ('#e8826a', '#4aa3b8', '#f0b25a', '#e0608f', '#fbe3bd', '#9a6fd0')
    for i, (x, y, r, w, h) in enumerate(((-6.6, 9.5, .25, 4, 4.2), (6.6, 9.5, -.25, 4, 3.8), (-8.4, 5.2, 1.2, 4, 3.6), (8.4, 5.2, -1.2, 4, 4.4), (-9.2, .8, 1.5, 4, 4.0), (9.2, .8, -1.5, 4, 3.5), (-3.3, 12.4, 0, 3.4, 3.4), (3.5, 12.4, 0, 3.6, 4.2))): N.casa((x, y, -.1), (w, 3, h), C[i % 6], r, luz=(i % 3 != 1) if luces else None)
    c = torre_reloj((0, 9.2, 0), 1., hora); [farol((x, y, -.05), 2.2) for x, y in ((-3.4, 5.4), (3.4, 5.4), (-5.2, 1.4), (5.2, 1.4))]
    N.picado((-6.8, 8, 4.3), (-1.1, 8.0, 5.6), 11, sem=1); N.picado((1.1, 8.0, 5.6), (6.8, 8, 4.3), 11, sem=3); return c
def gente(L, idx=300):
    """lista de (ropa, pose(t))"""
    return [Gente(p, idx+50*i, **r) for i, (r, p) in enumerate(L)]
def poste_(v): return lambda t, v=v: E0(t, **(v(t) if callable(v) else v))
CASA = {**CERCA, 'gan': 1.62, 'sombra': '#6a4a8a', 'media': '#c88a9a', 'claro': '#ffe2b0', 'niebla': (60, 400, 0), 'rimk': .2, 'pielt': (.90, 1.20, 1.5)}
def cuarto(abierta=False):
    """casa del abuelo por dentro: pared del fondo en y=2.2, puerta a la derecha, ventana a la izquierda"""
    W_ = mat('#d98a6a'); caja('pared', (-2.1, 2.3, 1.5), (3.6, .1, 3.4), W_, 31); caja('pared', (2.65, 2.3, 1.5), (1.5, .1, 3.4), W_, 31); caja('pared', (.80, 2.3, 2.75), (2.3, .1, .9), W_, 31); caja('pared', (.03, 2.3, 1.2), (.70, .1, 2.4), W_, 31); caja('pared', (1.70, 2.3, 1.2), (.52, .1, 2.4), W_, 31); [caja('jamba', (x, 2.24, 1.15), (.09, .14, 2.3), mat('#5a3040'), 35) for x in (.40, 1.42)]; caja('dintel', (.91, 2.24, 2.32), (1.12, .14, .10), mat('#5a3040'), 35); abierta or [caja('puerta', (.91, 2.27, 1.15), (.96, .06, 2.3), mat('#17857f'), 37), caja('perilla', (1.28, 2.21, 1.1), (.06, .06, .06), mat('#f0b25a'), 38)]+[caja('tabla', (.91, 2.23, z), (.80, .03, .06), mat('#0f6a66'), 38) for z in (.45, 1.15, 1.85)]; caja('lado', (-3.0, 0, 1.5), (.1, 6, 3.4), mat('#c4705a'), 32); caja('lado', (3.3, 0, 1.5), (.1, 6, 3.4), mat('#c4705a'), 32); caja('techo', (0, 0, 3.2), (7, 6, .1), mat('#7a4a5a'), 33); caja('piso', (0, 0, -.05), (7, 6, .1), mat('#8a5a6a'), 34)
    [caja('viga', (x, 0, 3.05), (.16, 6, .2), mat('#5a3040'), 35) for x in (-2, -.6, .8, 2.2)]; caja('marco', (-1.35, 2.22, 1.75), (1.05, .08, 1.05), mat('#17a59c'), 36); caja('cielo', (-1.35, 2.17, 1.75), (.88, .04, .88), mat('#2a2a7a', luz=.8), 37); caja('cruz', (-1.35, 2.14, 1.75), (.05, .03, .88), mat('#17a59c'), 36); caja('cruz', (-1.35, 2.14, 1.75), (.88, .03, .05), mat('#17a59c'), 36)
    caja('repisa', (-2.0, 2.12, 1.05), (.9, .28, .05), mat('#7a4a3a'), 38); [torno('jarro', [(.05*k, 0), (.09*k, .06*k), (.10*k, .14*k), (.06*k, .20*k), (.07*k, .24*k)], (x, 2.1, 1.08), mat(c), 16, 39) for x, k, c in ((-2.3, 1.1, '#4aa3b8'), (-2.0, .8, '#f0b25a'), (-1.75, 1.3, '#e0608f'))]
    N.picado((-2.9, 2.0, 2.9), (3.2, 2.0, 2.9), 13, sem=2)
def mesa(p=(0, .6, 0), w=1.5):
    x, y, z = p; caja('mesa', (x, y, z+.72), (w, .75, .06), mat('#a8623a'), 41); [caja('pata', (x+a*(w/2-.08), y+b*.3, z+.35), (.07, .07, .70), mat('#7a4228'), 42) for a in (-1, 1) for b in (-1, 1)]
def lampara(p, on=None, idx=64):
    """farol de mesa; on(t) apaga el foco"""
    x, y, z = p; torno('lamb', [(.09, 0), (.09, .03), (.06, .05)], p, mat('#3a2a5e'), 14, idx); o = torno('lamv', [(.06, .05), (.085, .12), (.085, .20), (.05, .28)], p, mat('#ffc45a', luz=1.8), 14, idx+1); torno('lamt', [(.07, .28), (.05, .33), (.012, .38)], p, mat('#3a2a5e'), 14, idx); return o
# ---------- piezas rígidas que se mueven juntas ----------
def rig(n, v, F, m, idx, M, suave=False, uv=None): o = obj(n, v, F, m, idx, suave, grupo='personas', uv=uv); G.MOV.append((o, M)); return o
CJ = [(3, 2, 1, 0), (4, 5, 6, 7), (0, 1, 5, 4), (1, 2, 6, 5), (2, 3, 7, 6), (3, 0, 4, 7)]
def rcaja(n, c, s, m, idx, M, rot=0): x, y, z = [q/2 for q in s]; v = AR([[a*x, b*y, d*z] for d in (-1, 1) for a, b in ((-1, -1), (1, -1), (1, 1), (-1, 1))]); return rig(n, v@AR3(rot).T+AR(c), CJ, m, idx, M)
def rtubo(n, P_, r, m, idx, M, k=10): P_ = AR(P_, float); return rig(n, anillos(P_, np.broadcast_to(r, len(P_)), k=k), caras(len(P_), k), m, idx, M, True)
def bolas(L, n=1):
    """muchas bolitas en una malla: (x, y, z, r)"""
    v, F = N.ico(n); vs = []; fs = []; k = 0
    for x, y, z, r in L: vs.append(v*r+AR([x, y, z])); fs.append(F+k); k += len(v)
    return np.vstack(vs), np.vstack(fs)
def Mt(p, g=0, inc=0, rol=0): M = np.eye(4); M[:3, :3] = AR3(g)@roty(inc)@rotx(rol); M[:3, 3] = p; return M
def letrero(txt, W_=512, H_=160, col='#fff1d0', fondo='#c4246f', borra=0.):
    import cairo; s = cairo.ImageSurface(cairo.FORMAT_ARGB32, W_, H_); c = cairo.Context(s); rgb = lambda h: [int(h[i:i+2], 16)/255 for i in (1, 3, 5)]; c.set_source_rgb(*rgb(fondo)); c.paint(); c.select_font_face('DejaVu Serif', cairo.FONT_SLANT_ITALIC, cairo.FONT_WEIGHT_BOLD); c.set_font_size(H_*.72); e = c.text_extents(txt); c.move_to((W_-e.width)/2-e.x_bearing, H_*.74); c.set_source_rgb(*rgb(col)); c.show_text(txt)
    if borra: c.set_source_rgb(*rgb(fondo)); R = random.Random(3); [(c.arc(W_*R.uniform(borra, 1), H_*R.uniform(.05, .95), R.uniform(10, 34), 0, 7), c.fill()) for _ in range(70)]
    return np.frombuffer(s.get_data(), np.uint8).reshape(H_, W_, 4)[..., [2, 1, 0, 3]].copy()
def trajinera(M, idx=170, vela=None, arco=True, media=0, letra='Lupita', borra=.60):
    """la Lupita. M(t) matriz; vela(t) 0 a 1 cuánto se infla (None = sin vela). media: 1 proa, -1 popa, 0 entera"""
    x = np.linspace(-2.1, 2.1, 22); x = x if not media else x[x*media > -.1]; u = np.abs(x)/2.1; zb = .55*u**3; zt = .40+.62*u**3; w = .74*(1-.22*u**4); v = np.stack([np.stack([x, s_*w*k, z], -1) for s_, k, z in ((-1, 1, zt), (-1, .90, zb), (1, .90, zb), (1, 1, zt), (1, .88, zt), (1, .80, zb+.08), (-1, .80, zb+.08), (-1, .88, zt))], 1).reshape(-1, 3); rig('casco_', v, caras(len(x), 8), mat('#c4506f'), idx, M)
    for s_ in (-1, 1): rtubo('borda', np.stack([x, s_*w*.95, zt+.01], -1), .045, mat('#e8b04a'), idx+1, M); rtubo('franja', np.stack([x, s_*w*.965, zb+(zt-zb)*.42], -1), .028, mat('#17a59c'), idx+2, M)
    for q in (-1.15, 0, 1.15): 
        if not media or q*media > 0: rcaja('banca', (q, 0, .34), (.26, 1.22, .05), mat('#8a5a4a'), idx+3, M)
    if media != -1 and letra:
        im = imagen('nom'+letra+str(borra), letrero(letra, borra=borra)); 
        q = AR([(-.62, -.762, .10), (.62, -.762, .10), (.62, -.772, .40), (-.62, -.772, .40)]); q = q if not media else q+V(.75, .02, .02); rig('nombre', q, [(0, 1, 2, 3)], mat(img=im), idx+4, M, uv=[(0, 0), (1, 0), (1, 1), (0, 1)])
    if arco and media != -1:
        a = np.linspace(0, pi, 20); P_ = np.stack([np.full(20, 1.62), .62*np.cos(a), .75+1.25*np.sin(a)**.8], -1); P_ = np.vstack([[(1.62, .62, .55)], P_, [(1.62, -.62, .55)]]); rtubo('arco', P_, .05, mat('#7a4a5a'), idx+5, M); R = random.Random(5); C = ('#d98a5a', '#b06a8a', '#c8a06a')
        for j in range(3): v, F = bolas([(1.62+R.uniform(-.09, .09), p[1]+R.uniform(-.07, .07), p[2]+R.uniform(-.07, .07), R.uniform(.05, .095)) for i, p in enumerate(P_[1:-1]) for _ in range(2) if (i+_) % 3 == j]); rig('flor', v, F, mat(C[j]), idx+6, M)
    if vela is not None:
        rtubo('mastil', [(-.25, 0, .3), (-.25, 0, 1.6), (-.25, 0, 3.0)], .045, mat('#7a4a5a'), idx+5, M); rtubo('verga', [(-.25, -.95, 2.9), (-.25, 0, 2.95), (-.25, .95, 2.9)], .03, mat('#7a4a5a'), idx+5, M); C = ('#ff3d86', '#ffb52e', '#17c2b2', '#a24fe0'); q = 12; r_ = 5
        for k in range(4):
            def f(t, k=k):
                h = vela(t); y = np.linspace(-.92, .92, q); z = np.linspace(2.88-.45*k, 2.88-.45*(k+1)+.02, r_); Y, Zz = np.meshgrid(y, z); e = np.sin(pi*(Y+.92)/1.84)*np.sin(pi*np.clip((2.95-Zz)/2.0, 0, 1))**.7; X_ = -.25+(.75*h+.05*sin(5*t)+.06*np.sin(6*t+3*Y+2*Zz)*(1.3-h))*e; p = np.stack([X_, Y, Zz], -1).reshape(-1, 3); m = M(t); return p@m[:3, :3].T+m[:3, 3]
            din('vela', f, mat(C[k]), [(i*q+j, i*q+j+1, (i+1)*q+j+1, (i+1)*q+j) for i in range(r_-1) for j in range(q-1) if not (i in (1, 2) and j in (1, 4, 6, 9))], idx+8, 'personas')
def en(M, p): return tuple(M[:3, :3]@V(*p)+M[:3, 3])
def nubecitas(x0=-9, x1=9, y0=-3, y1=16, z=-1.15, paso=1.45, sem=3, hueco=None, lejos=True):
    m = mat('#ffffff'); hu = lambda x, y: (hueco(x, y) if hueco else 0)+.55*float(sm(1.0, -2.5, y)); L = N.mar(m, x0, x1, y0, y1, z, paso, sem, hueco=hu); lejos and N.mar(m, -90, 90, y1+4, 420, -9, 11, 5, crece=.0032); return L
def hilo(f, r=.012, idx=74, col='#2fe0b0', luz=.6): tubo('hilo', lambda t: (lambda P_: (P_, np.full(len(P_), r)))(f(t)), mat(col, luz=luz), 6, idx, 'ondas')
def remo(per, t, l=1): pass
# ---------- dentro de la nube y el pueblo de abajo ----------
NUBE = {**BASE, 'trazo': '#4a3a8a', 'pielt': (.92, 1.15, 1.32), 'sombra': '#9a8ad0', 'media': '#d8ccf4', 'claro': '#fffaf0', 'rimc': '#ffffff', 'rimk': .35, 'gan': 1.22, 'sol': None, 'niebla': (7, 34, .92), 'nieblac': '#eee6ff', 'estrellas': 0, 'cirros': None, 'cielo': [(-1, '#cabff0'), (-.2, '#e6dcfc'), (.3, '#f6f0ff'), (1, '#ffffff')], 'pal': {20: ('#cdc2ee', '#f1eaff', '#ffffff', '#ddd2f6')}, 'suaves': (20, 70), 'sin_rim': (20, 70), 'corte': (.12, .16), 'corte2': (.60, .66)}
BAJO = {**BASE, 'trazo': '#0c1626', 'pielt': (.92, 1.16, 1.42), 'sombra': '#4c6684', 'media': '#8aa6b0', 'claro': '#ffe6b8', 'rimc': '#a8f0e0', 'rimk': .30, 'gan': 1.55, 'sol': None, 'niebla': (12, 110, .72), 'nieblac': '#4d6c78', 'estrellas': 0, 'cirros': None, 'cielo': [(-1, '#3e5a66'), (-.05, '#5f828a'), (.10, '#6f949a'), (.40, '#48646f'), (1, '#33495a')], 'pal': {20: ('#3c5464', '#5a7884', '#86a4a8', '#4c6874')}, 'suaves': (20, 70, 76), 'sin_rim': (20, 70, 76), 'corte': (.12, .16), 'corte2': (.60, .66)}
def lluvia(caja_, n=260, vel=11., largo=.42, r=.006, idx=76, luz=.55):
    R = np.random.default_rng(6); a, b = AR(caja_[0], float), AR(caja_[1], float); p0 = R.uniform(0, 1, (n, 3)); d = V(-.07, 0, -1)*largo; w = V(r, 0, 0)
    def fn(t): z = (p0[:, 2]-t*vel/(b-a)[2]) % 1; q = a+np.stack([p0[:, 0], p0[:, 1], z], -1)*(b-a); return np.stack([q-w, q+w, q+d+w, q+d-w], 1).reshape(-1, 3)
    return din('lluvia', fn, mat('#cfeaf0', luz=luz), [(i*4, i*4+1, i*4+2, i*4+3) for i in range(n)], idx, 'ondas')
def tapa(z=16, x=90, y0=-20, y1=200, paso=11, sem=4, m=None, hueco=None):
    """el techo de nubes visto desde abajo"""
    L = N.mar(m or mat('#ffffff'), -x, x, y0, y1, z, paso, sem, crece=.003)
    for o in L: s_ = o.scale; o.scale = (s_[0], s_[1], -s_[2]*.8); o.location.z = z+(hueco(o.location.x, o.location.y) if hueco else 0)
    return L
CAB = ('#8fa3a8', '#a8a0b0', '#9ab0a0', '#b0a898', '#8898b0')
def casa_b(p, w=2.4, h=2.2, d=2.2, rot=0, c=0, idx=31, luz=True):
    """casa de abajo: techo de dos aguas y el farol arriba"""
    p = V(*p); R = AR3(rot); caja('casa', p+V(0, 0, h/2), (w, d, h), mat(CAB[c % 5]), idx, rot); e = .22; q = AR([(-w/2-e, -d/2-e, h), (w/2+e, -d/2-e, h), (w/2+e, d/2+e, h), (-w/2-e, d/2+e, h), (-w/2-e, 0, h+.42*d), (w/2+e, 0, h+.42*d)])@R.T+p; obj('techo', q, [(0, 1, 5, 4), (2, 3, 4, 5), (0, 4, 3), (1, 2, 5), (3, 2, 1, 0)], mat('#5a6a86'), idx+1, False)
    for s_ in (-1, 1): caja('vent', p+R@V(s_*w*.27, -d/2-.02, h*.55), (w*.18, .05, h*.28), mat('#ffca5c', luz=1.2) if luz and (c+s_) % 3 else mat('#33405e'), idx+2, rot)
    caja('pta', p+R@V(0, -d/2-.02, h*.33), (w*.20, .05, h*.66), mat('#4a4058'), idx+3, rot); t = p+R@V(0, 0, h+.42*d); caja('palo', t+V(0, 0, .18), (.06, .06, .4), mat('#3a3a5a'), idx+4); v, F = bolas([(0, 0, 0, .17)], 2); obj('farolt', v+t+V(0, 0, .50), F, mat('#ffd27a', luz=1.7), 65); torno('tapita', [(.16, 0), (.10, .08), (.01, .14)], t+V(0, 0, .60), mat('#3a3a5a'), 10, idx+4)
def hongo(p, e=1., c='#cfe0e0', idx=47, luz=0, m=None):
    p = V(*p); obj('tallo', anillos(bez(p, p+V(.02, 0, .12)*e, p+V(-.02, 0, .22)*e, p+V(0, 0, .32)*e, 7), np.linspace(.055, .040, 7)*e, k=9), caras(7, 9), mat('#e6ddd0'), idx); torno('sombr', [(.03*e, -.02*e), (.19*e, -.05*e), (.215*e, 0), (.18*e, .09*e), (.10*e, .15*e), (.01*e, .17*e)], p+V(0, 0, .32*e), m or mat(c, luz=luz), 16, idx+1)
def pozo(p, e=1., idx=48):
    x, y, z = p; torno('brocal', [(.62*e, 0), (.62*e, .62*e), (.72*e, .64*e), (.72*e, .74*e), (.50*e, .74*e), (.50*e, .1*e), (.01, .08*e)], p, mat('#8a96a8'), 18, idx); [caja('poste', (x+s_*.62*e, y, z+1.15*e), (.09*e, .09*e, 1.0*e), mat('#5a4a5a'), idx+1) for s_ in (-1, 1)]; obj('tejadito', V(*p)+e*AR([(-.85, -.5, 1.6), (.85, -.5, 1.6), (.85, .5, 1.6), (-.85, .5, 1.6), (-.85, 0, 2.05), (.85, 0, 2.05)]), [(0, 1, 5, 4), (2, 3, 4, 5), (0, 4, 3), (1, 2, 5), (3, 2, 1, 0)], mat('#5a6a86'), idx+2, False)
def valle(casas=True, sem=3, y0=6, calle=1.9, n=6, charcos=True):
    """calle del pueblo de abajo, vista hacia +Y"""
    caja('piso', (0, 20, -.30), (80, 90, .5), mat('#4a665e'), 33); caja('camino', (0, 16, -.045), (calle*1.7, 60, .02), mat('#6a7a7c'), 34); R = random.Random(sem)
    if casas:
        for l in (-1, 1):
            for i in range(n): casa_b((l*(calle+1.5+R.uniform(0, .5)), y0-4+i*3.7+R.uniform(-.3, .3), -.05), R.uniform(2.2, 2.9), R.uniform(1.9, 2.7), 2.4, -l*pi/2*0+R.uniform(-.1, .1), i+(l > 0)*2)
        for i in range(26): x, y = R.uniform(-16, 16), R.uniform(16, 46); abs(x) > 4 and casa_b((x, y, R.uniform(-.1, .4)), R.uniform(2, 2.8), R.uniform(1.8, 2.6), 2.2, R.uniform(-.4, .4), i)
    for i in range(34): l = R.choice((-1, 1)); hongo((l*(calle*.88+R.uniform(0, .35)), R.uniform(-1.5, 16), -.05), R.uniform(.5, 1.3), ('#d8e4e0', '#c8c0dc', '#e8d8c0')[i % 3])
    if charcos:
        for i in range(12): x, y, e = R.uniform(-1.2, 1.2), R.uniform(-1, 12), R.uniform(.18, .5); a = np.arange(16)*2*pi/16; obj('charco', np.stack([x+e*1.5*np.cos(a), y+e*.7*np.sin(a), np.full(16, -.028)], -1), [tuple(range(16))], mat('#a8c4c8'), 35, False)
FAN = '#dfe0ff'
def fantasma(pose, idx=400, **r): return Gente(pose, idx, fantasma=FAN, **r)
def conchita(per, f, e=.2, idx=82, col='#f4f0ff'):
    q = G.torno_v([(.02, 0), (.10, .25), (.30, .60), (.26, .78), (.10, .95), (.01, 1.1)], 14)[:, [2, 1, 0]]; G.malla('conchita', q, caras(6, 14), None, mat(col, luz=.6), idx, f)
def carro(p, rot=0, idx=52, m=None):
    """carro de hongos"""
    p = V(*p); R = AR3(rot); w = m or mat('#7a5a4a'); [caja('tabla', p+R@V(0, s_*.52, .62), (1.9, .06, .40), w, idx, rot) for s_ in (-1, 1)]; [caja('tabla', p+R@V(s_*.93, 0, .62), (.06, 1.0, .40), w, idx, rot) for s_ in (-1, 1)]; caja('fondo', p+V(0, 0, .44), (1.9, 1.0, .06), w, idx, rot); caja('vara', p+R@V(1.5, 0, .5), (1.2, .07, .07), w, idx, rot)
    for s_ in (-1, 1):
        c = p+R@V(-.2, s_*.62, .34); a = np.arange(28)*2*pi/28; tubo('rueda', lambda t, c=c, a=a: (c+np.stack([.34*np.cos(np.r_[a, a[:1]]), np.zeros(29), .34*np.sin(np.r_[a, a[:1]])], -1)@R.T, np.full(29, .035)), mat('#4a3a44'), 8, idx+1, 'fondo'); [caja('rayo', c, (.03, .03, .64), mat('#4a3a44'), idx+1, 0) if k == 0 else tubo('rayo', lambda t, c=c: (AR([c+R@V(-.32, 0, 0), c, c+R@V(.32, 0, 0)]), np.full(3, .016)), mat('#4a3a44'), 6, idx+1, 'fondo') for k in (0, 1)]
    r = random.Random(3)
    for i in range(16): hongo(p+R@V(r.uniform(-.8, .8), r.uniform(-.38, .38), .56+r.uniform(0, .06)), r.uniform(.6, 1.05), ('#d8e4e0', '#c8c0dc', '#e8d8c0')[i % 3])
def circulo(c, r=1.0, idx=56, luz=lambda: .88):
    """el círculo amarillo pintado muchas veces encima; mira a -Y"""
    R = np.random.default_rng(2); c = V(*c); a = np.arange(48)*2*pi/48
    for j, (k, col, dx, dz) in enumerate(((1.0, '#b8903a', 0, 0), (.95, '#d9a83a', .03, -.02), (.88, '#eec04a', -.03, .02), (.76, '#ffd35a', .02, .02))): q = r*k*(1+.022*np.sin(3*a+j)+.016*np.sin(7*a+2*j)+.012*R.normal(size=48)); obj('circ', c+np.stack([dx*r+q*np.cos(a), np.full(48, -.012*(j+1)), dz*r+q*np.sin(a)], -1), [tuple(range(48))], mat(col, luz=luz()), idx+(j % 2), False)
    for i in range(14): b = i*2*pi/14+.1; u = V(cos(b), 0, sin(b)); w = V(-sin(b), 0, cos(b)); L_ = r*(1.18+.12*(i % 2)); obj('rayop', c+AR([u*r*1.07-w*.035*r, u*r*1.07+w*.035*r, u*L_+w*.012*r, u*L_-w*.012*r])+V(0, -.012, 0), [(0, 1, 2, 3)], mat('#d9a83a', luz=luz()), idx, False)
def sombra(f, largo=1.9, dire=(0, -1), idx=36, col='#22343e', brazo=None):
    """sombra larga de Alba pintada en el piso; f(t) da los pies"""
    d = V(*dire, 0); d = d/np.linalg.norm(d); u = V(-d[1], d[0], 0); m = mat(col); el = lambda x, y, a, b, n=26: AR([(x+a*cos(q), y+b*sin(q)) for q in np.arange(n)*2*pi/n])
    for j, L in enumerate((AR([(-.10, 0), (-.03, 0), (-.03, .2), (.03, .2), (.03, 0), (.10, 0), (.10, .2), (-.10, .2)]), AR([(-.23, .17), (.23, .17), (.20, .30), (.13, .46), (-.13, .46), (-.20, .30)]), AR([(-.145, .42), (.145, .42), (.13, .60), (.05, .67), (-.05, .67), (-.13, .60)]), AR([(-.13, .58), (-.22, .42), (-.18, .40), (-.09, .52)]), AR([(.13, .58), (.22, .42), (.18, .40), (.09, .52)]), el(0, .79, .150, .135), el(-.155, .66, .035, .085), el(.155, .66, .035, .085))): din('sombra', lambda t, L=L, j=j: V(*f(t))+L[:, :1]*u*1.25+L[:, 1:]*largo*d+V(0, 0, .010+.0006*j), m, [tuple(range(len(L)))], idx, 'fondo')
# ---------- el bordado del otro costado y el taller ----------
import cairo, ballena as BM
_bord0 = getattr(BM, '_bord0', BM.bordado); BM._bord0 = _bord0
def bordado_valle(lado=-1, k=1.):
    """cambia el bordado de un costado por el pueblo de abajo: valle, pozo, casitas con farol en el techo"""
    def f(W=4096, H=2048):
        A, B = _bord0(W, H); s = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); g = cairo.Context(s); T_, O_, M_, C_ = (.21, .94, .85), (1, .82, .37), (1, .37, .64), (.95, .93, 1.)
        Y = lambda y: H*(y if lado > 0 else 1-y); X = lambda x: W*x; g.set_line_cap(cairo.LINE_CAP_ROUND); g.set_line_join(cairo.LINE_JOIN_ROUND)
        def linea(P_, c, w, d=(26, 15)): g.set_source_rgb(*c); g.set_line_width(w); g.set_dash(d); g.move_to(X(P_[0][0]), Y(P_[0][1])); [g.line_to(X(x), Y(y)) for x, y in P_[1:]]; g.stroke(); g.set_dash([])
        for y0, a, c in ((.095, .030, M_), (.070, .022, T_)): linea([(x, y0-a*abs(sin(13*x+y0*40))) for x in np.linspace(.23, .80, 120)], c, 11)
        linea([(x, .232+.006*sin(20*x)) for x in np.linspace(.23, .80, 80)], T_, 11); linea([(x, .046+.004*sin(60*x)) for x in np.linspace(.24, .80, 80)], C_, 7, (10, 16))
        for i, x in enumerate((.262, .318, .374, .486, .542, .598, .654, .710, .762)):
            w, h, b = .019, .050+.012*(i % 3), .226; c = (T_, M_, O_)[i % 3]; linea([(x-w, b), (x-w, b-h), (x, b-h-.028), (x+w, b-h), (x+w, b), (x-w, b)], c, 13); linea([(x-w, b-h), (x+w, b-h)], c, 9); g.set_source_rgb(*O_); g.arc(X(x), Y(b-h-.050), 25, 0, 7); g.fill(); g.set_source_rgb(*C_); g.rectangle(X(x)-17, Y(b-h*.45)-20, 34, 40); g.fill()
            for q in range(6): v = q*pi/3+.3; g.set_source_rgb(*O_); g.set_line_width(6); g.move_to(X(x)+36*cos(v), Y(b-h-.050)+36*sin(v)); g.line_to(X(x)+52*cos(v), Y(b-h-.050)+52*sin(v)); g.stroke()
        x = .430; linea([(x-.020, .226), (x-.020, .190), (x+.020, .190), (x+.020, .226), (x-.020, .226)], C_, 14); linea([(x-.017, .190), (x-.017, .135)], C_, 11); linea([(x+.017, .190), (x+.017, .135)], C_, 11); linea([(x-.026, .137), (x, .108), (x+.026, .137), (x-.026, .137)], O_, 14)
        for i in range(60): R = random.Random(i); g.set_source_rgba(*T_, .9); g.arc(X(R.uniform(.24, .79)), Y(R.uniform(.02, .20)), 5, 0, 7); g.fill()
        q = np.frombuffer(s.get_data(), np.uint8).reshape(H, W, 4)[..., [2, 1, 0, 3]].copy(); m = np.zeros((H, W, 1), bool); a, b = (0, int(.275*H)) if lado > 0 else (int(.725*H), H); m[a:b, int(.215*W):int(.83*W)] = 1
        piel_ = np.array([70, 80, 176, 255], np.uint8); A = np.where(m, piel_, A); B = np.where(m, np.array([0, 0, 0, 255], np.uint8), B); al = q[..., 3:4]/255.*k; B = B.astype(float); B[..., :3] = B[..., :3]*(1-al)+q[..., :3]*al; A = A.astype(float); A[..., :3] = A[..., :3]*(1-al*.7)+q[..., :3]*.6*al*.7; return A.clip(0, 255).astype(np.uint8), B.clip(0, 255).astype(np.uint8)
    return f
def ballena_b(f, bord=None, **k):
    """ballena con otro bordado"""
    BM.bordado = bord or _bord0; b = ballena(f, **k); BM.bordado = _bord0; return b
TAL = {**BAJO, 'pielt': (.90, 1.26, 1.72), 'gan': 1.5, 'sombra': '#5a4a6e', 'media': '#b08a80', 'claro': '#ffdca0', 'niebla': (60, 400, 0), 'rimk': .15}
def frasco(p, e=1., c='#9fd8d8', luz=.35, idx=43): torno('frasco', [(.075*e, 0), (.085*e, .02*e), (.085*e, .19*e), (.055*e, .225*e), (.055*e, .25*e)], p, mat(c, luz=luz), 16, idx); torno('tapaf', [(.065*e, .25*e), (.065*e, .285*e), (.01, .29*e)], p, mat('#8a6a50'), 16, idx+1)
def taller():
    """taller de Bruno: aparatos para juntar luz. Pared del fondo en y=2.4"""
    caja('piso', (0, 0, -.1), (9, 9, .2), mat('#6a5a5a'), 33); caja('pared', (0, 2.5, 1.6), (8, .15, 3.6), mat('#7d8a92'), 31); [caja('pared', (l*2.75, 0, 1.6), (.15, 5.2, 3.6), mat('#7d8a92'), 32) for l in (-1,)]; [caja('viga', (x, 0, 3.05), (.15, 6, .2), mat('#4a3a44'), 35) for x in (-1.8, -.6, .6, 1.8)]
    R = random.Random(5); CO = ('#ffc45a', '#9fd8d8', '#c8c0ec', '#f0a070', '#a8e0b0')
    for j, z in enumerate((1.18, 1.72, 2.26)):
        caja('repisa', (0, 2.24, z-.03), (5.0, .34, .05), mat('#5a4448'), 38)
        for i in range(13): x = -2.2+i*.365+R.uniform(-.05, .05); q = R.random(); q < .62 and frasco((x, 2.2, z), R.uniform(.8, 1.3), CO[R.randrange(5)], R.choice((.35, .5, 1.1))); .62 <= q < .82 and disco3((x, 2.18, z+.17), .15, (0, -1, .1), mat('#d8ecf0', luz=.8), 45, 24); q >= .82 and caja('caja', (x, 2.22, z+.10), (.24, .2, .2), mat('#8a6a50'), 46, R.uniform(-.2, .2))
    for i, (x, y, z, r) in enumerate(((-1.5, 1.2, 2.35, .20), (-.75, 1.5, 2.55, .16), (.35, 1.3, 2.45, .22), (1.25, 1.4, 2.3, .17), (1.9, 1.0, 2.6, .2))): caja('hilo', (x, y, (z+r+3.0)/2), (.012, .012, 3.0-z-r), mat('#2a2234'), 47); disco3((x, y, z), r, (.25*sin(i*2), -1, -.15), mat(('#d8ecf0', '#e8c890', '#d8ecf0')[i % 3], luz=.75), 48, 28); disco3((x, y-.012, z), r*.8, (.25*sin(i*2), -1, -.15), mat(('#f4fbff', '#fff0c0', '#f4fbff')[i % 3], luz=.95), 49, 28)
def haz(x, cx, y0, y1, w0, w1, col, k, borde=.35):
    """rayo de luz en pantalla (0..1): baja de y0 a y1 y se abre de w0 a w1"""
    if k <= 0: return x
    h, w = x.shape[:2]; Y, X_ = np.mgrid[0:h, 0:w]; Y = Y/h; X_ = X_/w; u = np.clip((Y-y0)/(y1-y0), 0, 1); W_ = w0+(w1-w0)*u; d = np.abs(X_-cx)/W_; m = np.clip((1-d)/borde, 0, 1)**1.2*(Y >= y0-.02)*(1-.45*u); m = m*(1+.10*np.sin(38*(X_-cx)/W_)); return x+(1-np.clip(x, 0, 1))*m[..., None]*np.asarray(T.H(col))*k
def hoyo(x, cx, cy, a, b, col, k):
    """hueco brillante con orilla suave"""
    if k <= 0: return x
    h, w = x.shape[:2]; Y, X_ = np.mgrid[0:h, 0:w]; an = np.arctan2((Y/h-cy)/b, (X_/w-cx)/a); r_ = np.hypot((X_/w-cx)/a, (Y/h-cy)/b)/(1+.10*np.sin(5*an+1)+.06*np.sin(9*an)); m = np.clip((1.0-r_)/.10, 0, 1); g = np.exp(-np.maximum(0, r_-1)*2.4)*.55; q = np.maximum(m, g)[..., None]*min(1, k); return x*(1-q)+np.asarray(T.H(col))*q
def cama(p=(0, .9, 0), idx=58):
    x, y, z = p; M_ = mat('#7a4228'); caja('cama', (x, y, z+.28), (1.0, 1.9, .12), M_, idx); [caja('patac', (x+a*.44, y+b*.88, z+.22), (.09, .09, .44 if b < 0 else 1.0), M_, idx) for a in (-1, 1) for b in (-1, 1)]; caja('cabec', (x, y+.90, z+.72), (.9, .06, .40), M_, idx); caja('colchon', (x, y, z+.42), (.92, 1.78, .16), mat('#fff1da'), idx+1); q = N.ico(3); obj('almohada', q[0]*V(.34, .20, .09)+V(x, y+.62, z+.57), q[1], mat('#fbe3bd'), idx+1)
    u = np.linspace(-1, 1, 15); w = np.linspace(-.92, .25, 13); v = [(x+a*(.50+.05*sin(6*b)), y+b, z+.52+.03*sin(5*a+3*b)-.16*max(0, abs(a)-.86)/.14+(.10*math.exp(-((b-.25)/.10)**2))) for b in w for a in u]; obj('cobija', v, [(i*15+j, i*15+j+1, (i+1)*15+j+1, (i+1)*15+j) for i in range(12) for j in range(14)], mat('#c4246f'), idx+2)
def sombrilla(M, e=1., idx=94, col=('#e0453a', '#ffe9c0')):
    """sombrilla abierta: mango en el origen de M, apunta a +Z"""
    n = 24; a = np.arange(n+1)*2*pi/n; v = []; L = [(.02, 1.18), (.22, 1.13), (.42, 1.02), (.60, .84)]
    for r, z in L: k = 1-.07*(np.abs(np.sin(a*4)) if r > .3 else 0); v.append(np.stack([r*k*np.cos(a), r*k*np.sin(a), np.full(n+1, z)+(.03*np.abs(np.sin(a*4)) if r > .5 else 0)], -1))
    v = np.vstack(v)*e; k = n+1
    for c in (0, 1): F = [(i*k+j, i*k+j+1, (i+1)*k+j+1, (i+1)*k+j) for i in range(3) for j in range(n) if (j//3) % 2 == c]; rig('sombrilla', v, F, mat(col[c]), idx+c, M)
    rtubo('palo', [(0, 0, -.12*e), (0, 0, .5*e), (0, 0, 1.24*e)], .016*e, mat('#5a3040'), idx+2, M)
SEP = {**BASE, 'trazo': '#3a2418', 'pielt': (1., 1.08, 1.12), 'sombra': '#a08468', 'media': '#d8bc90', 'claro': '#fff2d0', 'rimc': '#fff2d0', 'rimk': .2, 'gan': 1.45, 'sol': None, 'niebla': (9, 70, .75), 'nieblac': '#c8a87c', 'estrellas': 0, 'cirros': None, 'cielo': [(-1, '#a88a62'), (.05, '#d0b088'), (.4, '#a88a62'), (1, '#806444')], 'pal': {20: ('#8a6c4c', '#b89870', '#ecd8a8', '#a0825c')}, 'suaves': (20, 70, 76), 'sin_rim': (20, 70, 76), 'corte': (.12, .16), 'corte2': (.60, .66)}
def sepia(x, k=.86):
    """tinta de recuerdo"""
    g = x@np.array([.30, .58, .12]); s_ = np.stack([g*1.10+.04, g*.90+.02, g*.66], -1); h, w = x.shape[:2]; Y, X_ = np.mgrid[0:h, 0:w]; v = np.clip(1.25-1.0*np.hypot((X_/w-.5)*1.1, (Y/h-.5)*1.0)**1.6*2.0, .35, 1)[..., None]; return (x*(1-k)+s_*k)*v+(1-v)*np.array([.10, .06, .03])
TORM = {**NUBE, 'trazo': '#1c1450', 'sombra': '#5a50a8', 'media': '#9a90dc', 'claro': '#f4f0ff', 'niebla': (7, 40, .85), 'nieblac': '#7a70c0', 'cielo': [(-1, '#4a409a'), (-.1, '#6a60b8'), (.4, '#8a80d0'), (1, '#5a50a8')], 'pal': {20: ('#5a50a4', '#8a80cc', '#d4ccf8', '#6e64b8')}, 'gan': 1.4}
# ---------- la Chispa ----------
class Chispa:
    """cría de ballena, lisa. M(t): matriz (mira a -Y, mide ~2.2 de largo con escala 1); pose(t) -> ojo, mira, aleta, cola, boca, estrella"""
    def __init__(s, M, pose=lambda t: {}, idx=500, estrella=None):
        s.M, s.po = M, pose; el = G.el; PIEL, PAN, INK = mat('#a9dcf2'), mat('#fff3fb'), mat('#140a30', luz=1.)
        cu = lambda X, Y, Z: G.su(G.su(el(X, Y, Z, (0, -.22, .02), (.62, .74, .56)), el(X, Y, Z, (0, .48, .04), (.42, .72, .36)), .22), el(X, Y, Z, (0, 1.05, .12), (.15, .50, .13)), .16)
        v, F, n = G.esc_(cu, (-.8, .8, -1.1, 1.7, -.7, .75), 110); G.malla('chcuerpo', v, F, n, PIEL, idx, M)
        v, F, n = G.esc_(lambda X, Y, Z: np.maximum(cu(X, Y, Z)-.008, Z-(-.10-.10*np.clip((-Y-.2)/.7, 0, 1)+.16*np.clip((Y-.1)/.9, 0, 1))), (-.8, .8, -1.1, 1.5, -.7, .3), 110); G.malla('chpanza', v, F, n, PAN, idx+1, M)
        for i in range(5):   # pliegues
            x = -.26+.13*i; P_ = [V(x*(1-.25*u), -.80+.62*u, 0) for u in np.linspace(0, 1, 9)]
            for q in P_: z = -.7; 
            q = []
            for p_ in P_:
                zz = np.linspace(-.72, 0, 160); d = cu(np.full(160, p_[0]), np.full(160, p_[1]), zz); k = np.argmax(d < 0); q.append(V(p_[0], p_[1], zz[k]-.012))
            rtubo('chpliegue', q, .008, mat('#b3a6dc'), idx+2, M, 6)
        yf = lambda x, z: (lambda yy: yy[np.argmax(cu(np.full(300, x), yy, np.full(300, z)) < 0)])(np.linspace(-1.2, 0, 300))
        q = [V(x, yf(x, z)-.006, z) for x in np.linspace(-.40, .40, 21) for z in (-.235+.42*x*x,)]; rtubo('chboca', q, np.r_[.004, np.full(19, .015), .004], INK, idx+3, M, 8)
        def oj(l, r, e_, dx=0, dz=0, px=0):
            x, z = l*.40, .045; y = yf(x, z); no = nm_(V(l*.72, -1, .10)); a = nm_(np.cross((0, 0, 1.), no)); b = np.cross(no, a); w = np.arange(30)*2*pi/30
            def f(t):
                p = s.po(t); o = p.get('ojo', 1); mi = p.get('mira', (0, 0)); m = M(t); c = V(x, y, z)+no*e_+a*(dx+px*mi[0])+b*((dz+px*mi[1])*o); L_ = c+np.cos(w)[:, None]*a*r[0]+np.sin(w)[:, None]*b*r[1]*max(.07, o); return L_@m[:3, :3].T+m[:3, 3]
            return f
        for l in (-1, 1):
            for nm, r, e_, m_, i, dx, dz, px in (('n', (.150, .172), .034, INK, 4, 0, 0, 0), ('b', (.132, .154), .038, mat('#fff7ea'), 5, 0, 0, 0), ('i', (.112, .132), .042, mat('#ffb63a'), 6, 0, -.008, .03), ('p', (.080, .098), .046, INK, 7, 0, -.004, .035), ('l', (.032, .036), .050, mat('#ffffff', luz=1.2), 8, -.034, .045, .02), ('l2', (.014, .016), .050, mat('#ffffff', luz=1.2), 8, .030, -.045, .02)): din('cho'+nm, oj(l, r, e_, dx, dz, px), m_, [tuple(range(30))], idx+i, 'personas')
            x, z = l*.47, -.13; y = yf(x, z); no = nm_(V(l*1.1, -1, -.05)); a = nm_(np.cross((0, 0, 1.), no)); b = np.cross(no, a); w = np.arange(20)*2*pi/20; rig('chrubor', V(x, y, z)+no*.012+np.cos(w)[:, None]*a*.055+np.sin(w)[:, None]*b*.030, [tuple(range(20))], mat('#f08ac0'), idx+9, M)
            v, F = N.ico(3); al = v*V(.34, .155, .035); al[:, 0] += .30; al[:, 1] += .30*np.clip(al[:, 0], 0, 1)**1.6; al[:, 0] *= l
            def Ma(t, l=l): a_ = s.po(t).get('aleta', .2*sin(2*t)); return M(t)@Mt((l*.48, -.02, -.16), 0, -l*(-.35+a_), 0)
            rig('chaleta', al, F if l > 0 else F[:, ::-1], PIEL, idx+10, Ma, True); co = v*V(.30, .16, .035); co[:, 0] += .24; co[:, 1] += .55*np.clip(co[:, 0], 0, 1)**1.3; co[:, 0] *= l; s_ = lambda t: M(t)@Mt((0, 1.45, .13), 0, 0, 0)@np.block([[rotx(s.po(t).get('cola', .3*sin(2.4*t))), np.zeros((3, 1))], [np.zeros((1, 3)), 1]]); rig('chcola', co, F if l > 0 else F[:, ::-1], PIEL, idx+10, s_, True)
            if estrella and l == estrella:   # estrella chueca bordada en la aleta
                w = np.arange(10)*2*pi/10+pi/2+.18; r = np.where(np.arange(10) % 2, .035, .092)*(1+.10*np.sin(np.arange(10)*2.3)); P_ = np.stack([l*(.36+r*np.cos(w)), .10+r*np.sin(w), np.full(10, .040)], -1); s.es = rtubo('chestrella', np.vstack([P_, P_[:1]]), .015, mat('#5cffd0', luz=1.2), idx+12, Ma, 6)
def chm(p, g=0, sube=0, rol=0, e=1.):
    """matriz para la Chispa: giro, cabeceo (sube>0 levanta la nariz), ladeo, escala"""
    m = np.eye(4); m[:3, :3] = AR3(g)@rotx(-sube)@roty(rol)*e; m[:3, 3] = p; return m
CUE = {**BASE, 'trazo': '#0a0c30', 'pielt': (.92, 1.18, 1.5), 'sombra': '#2c3a90', 'media': '#5a7ad8', 'claro': '#c8e8ff', 'rimc': '#7ff0ff', 'rimk': .45, 'gan': 1.55, 'sol': None, 'niebla': (16, 120, .6), 'nieblac': '#1c3a8a', 'estrellas': 0, 'cirros': None, 'cielo': [(-1, '#101a58'), (0, '#1c3a8a'), (1, '#0c1040')], 'pal': {20: ('#141c60', '#24409a', '#4a86d8', '#1c2c80')}, 'suaves': (20, 70), 'sin_rim': (20, 70), 'corte': (.12, .16), 'corte2': (.60, .66), 'emk': 1.}
def cueva(luzh=.0, sem=4, n=60, frente=True):
    """cueva dentro de la panza de la nube; luzh = luz de los hongos (0 apagados). Devuelve los hongos"""
    R = random.Random(sem); m = mat('#ffffff'); caja('piso', (0, 20, -.35), (120, 120, .5), mat('#4a5aa8'), 33)
    for i in range(46): a = R.uniform(-2.5, 2.5); r = R.uniform(15, 24); N.nube((r*sin(a)*1.0, 14+r*cos(a)*1.5, R.uniform(-1, 20)), R.uniform(3, 6), i, m)
    for i in range(26): N.nube((R.uniform(-22, 22), R.uniform(2, 46), R.uniform(17, 24)), R.uniform(4, 8), i, m)
    for l in (-1, 1):   # raíces
        for i in range(5): x = l*R.uniform(5.5, 13); y = R.uniform(4, 30); P_ = bez((x, y, 17), (x+R.uniform(-2, 2), y, 11), (x-l*2, y, 6), (x-l*R.uniform(0, 2), y, -.2), 20); obj('raiz', anillos(P_, np.linspace(.55, .16, 20)*R.uniform(.7, 1.3), k=10), caras(20, 10), mat('#5a4a8a'), 46)
    cs = ('#7ff0ff', '#ffd27a', '#ff9ad0', '#a8ffb8'); H_ = [mat(c, luz=luzh or .16) for c in cs]
    for i in range(n): l = R.choice((-1, 1)); x = l*R.uniform(1.7, 9); y = R.uniform(-1.0, 22); hongo((x, y, -.1), R.uniform(.7, 1.9)*(1+.03*y), m=H_[i % 4])
    return H_
def bolita(f, r=.16, idx=66, col='#ffe08a', luz=2.2): v, F = N.ico(3); return rig('bolita', v*r, F, mat(col, luz=luz), idx, lambda t: Mt(f(t)), True)
# ---------- la ballena amarrada ----------
def red_ballena(b, s0=.16, s1=.78, n=19, r=.20, idx=92, q0=-.36, q1=.36, abre=lambda t: 1.0):
    """red en rombos pegada al lomo y los costados. q es la vuelta (0 lomo)"""
    from ballena import NS, NK
    S_ = np.linspace(0, 1, 70); m = mat('#ecd09a'); 
    def pt(t, s_, q, k=1.035):
        b.eje(t); w = np.clip(np.interp(s_, b.s, np.arange(NS)), 0, NS-1.001); i = w.astype(int); w = (w-i)[:, None]; g = (np.asarray(q) % 1)*NK; j = g.astype(int); g = (g-j)[:, None]; me = lambda A: A[i]*(1-w)+A[i+1]*w; L_ = (b.loc[i, j]*(1-g)+b.loc[i, j+1]*g)*(1-w)+(b.loc[i+1, j]*(1-g)+b.loc[i+1, j+1]*g)*w; L_ = L_*k*abre(t); return me(b.P)+me(b.S)*L_[:, :1]+me(b.U)*L_[:, 1:]
    for d in (-1, 1):
        for a in np.linspace(-.5, 1.0, n):
            u = a+S_*.5; ok = (u >= 0) & (u <= 1); 
            if ok.sum() < 4: continue
            q = np.linspace(q0, q1, 70)*d; tubo('redb', lambda t, u=u[ok], q=q[ok]: (pt(t, s0+(s1-s0)*u, q), np.full(ok.sum() if len(u) == 0 else len(u), r)), m, 6, idx+(d > 0), 'ballena')
    b.pt = pt; return b
def cuerda(f, g, r=.05, idx=95, cae=.0, n=16, col='#ecd09a'):
    """cuerda tensa entre f(t) y g(t)"""
    def c(t): a, b = V(*f(t)), V(*g(t)); u = np.linspace(0, 1, n)[:, None]; return a+(b-a)*u-V(0, 0, 1)*cae*4*u*(1-u), np.full(n, r)
    return tubo('cuerda', c, mat(col), 8, idx, 'personas')
TARDE = {**DIA, 'trazo': '#3a1a3a', 'pielt': (1., 1.08, 1.16), 'gan': 1.34, 'sombra': '#a07ac0', 'media': '#ffd0a0', 'claro': '#fff0d0', 'niebla': (30, 260, .45), 'nieblac': '#ffd9a0', 'corte': (.12, .16), 'suaves': (20, 70), 'sin_rim': (20, 70), 'pal': {20: ('#c088b8', '#ffc08a', '#fff0d0', '#f09a90')}, 'cielo': [(-.3, '#ffe2a8'), (.0, '#ffcf80'), (.12, '#ffb56a'), (.32, '#f08a70'), (.62, '#8a7ac0'), (1, '#4a6ab8')], 'cirros': None}
_bor = getattr(T, '_bor', T.bordes); T._bor = _bor
T.bordes = lambda p, suaves=(20,), e=1.: _bor(p, tuple(suaves)+(74, 75, 512), e)   # los hilos brillan: sin contorno negro
