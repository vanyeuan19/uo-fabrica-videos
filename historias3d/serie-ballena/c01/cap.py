"""Capítulo 1: El día que no amaneció. cap.py <plano> <carpeta> <a> <b> <paso> <escala%> <muestras>"""
import sys, os, json; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../../corto-anime']; from tiempos import V_; import planos as P; from planos import *
BO = json.load(open(os.path.dirname(os.path.abspath(__file__))+'/boca.json')); V = lambda *a: AR(a, float)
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
# ---------- la mañana de siempre ----------
def soplando(t, t0=.45, **k):
    a = sm(0, t0-.12, t); b = sm(t0-.12, t0, t); so = t >= t0; v = .006*sin(40*t)*so
    return C0(t, **{**dict(pos=(.0, 0, .06), giro=-.75, incl=.05*a*(1-b)-.10*b, cab=(0, .02+.06*a*(1-b)-.14*b, 0), mD=(-.095, -.335, 1.25+.145*b+v), mI=(.095, -.335, 1.25+.145*b+v), rD=((.5, -.75, .15), (-.55, -.3, .4)), rI=((-.5, -.75, .15), (.55, -.3, .4)), sopla=t > t0-.05, sonrisa=.1, ceja=.15-.7*b, ojo=1-.94*b, viento=.9+.8*so, dv=(-1, .2, .1), codo=(1., .1, -.6)), **k})
def boquilla(per, t, t0=.45, e=.235): b = sm(t0-.12, t0, t); return conch(per, t, .16+.24*b, -.175, 1.30+.125*b, e)
class C2(Q):   # el abuelo toca, como cada mañana
    dur = 2.5; luz = (-.62, -.72, .18)
    def monta(s): mirador(); s.a = Persona('abuelo', lambda t: soplando(t, .7), idx=100); caracol(lambda t: boquilla(s.a, t, .7))
    def cuadro(s, t): g = golpe(t, .7, .012, 3.5); k = sm(0, 2.5, t); return (-.22, -2.75+.35*k, 1.36+g), (-.16, 0, 1.46+g*2), 50, g*.5
    def post(s, x, t, p): return T.lineas(x, .18, .52, t, T.H('#c9fff6'), 60, .36, .55*sm(.7, .85, t)*(1-.4*sm(1.6, 2.5, t)))
class C6(P.P1):   # el mismo pueblo, a oscuras
    def cuadro(s, t): k = sm(-.6, 4.2, t); return (3-3*k, -58+5*k, 7.5), (1.0, 40, 15), 30, 0
# ---------- el callejón ----------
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
class C7(Q):
    luz = (.55, -.72, .40); est = CALLE
    def monta(s): callejon(); s.y = lambda t: 11.6-3.1*t; Persona('nina', lambda t: corre_(t, pos=(.10*sin(1.6*t), s.y(t), .045*abs(sin(2*pi*1.35*t))+.0)), idx=50)
    def cuadro(s, t): y = s.y(t)-3.0+.4*sm(0, 3.2, t); return (.30-.45*sm(0, 3.2, t), y, .62+.02*sin(8.5*t)), (0, y+3, .82), 40, .02*ruido(t)
class C8(Q):   # Licenciado la ve pasar
    luz = (-.45, -.80, .35); est = CALLE
    def monta(s): callejon(); guajolote((.30, 1.6, -.05), -.35, lambda t: dict(giro=-1.05+1.9*sm(.45, .85, t)-.75*sm(1.35, 1.5, t), alto=.03*sm(1.3, 1.45, t), sube=.0-.10*sm(1.3, 1.45, t)), 1.); Persona('nina', lambda t: corre_(t, pos=(-3.2+4.6*t, 3.05, .04*abs(sin(2*pi*1.35*t)))) | dict(giro=pi/2, dv=(-1, .1, .1)), idx=50)
    def cuadro(s, t): return (.0, -.35, .62), (.08, 2.0, .80), 46, 0
# ---------- mirador ----------
class C9(Q):   # llega tarde
    dur = 3.125; cam = ((-.1, -4.3, 1.0), (.0, 0, 1.12), 50); cam2 = ((-.1, -3.7, 1.02), (0, 0, 1.10), 50)
    def pa(s, t): k = sm(1.45, 1.75, t); return C0(t, giro=-.55-1.75*(1-k), cab=(-.12*k, .02+.10*k, 0), boca=boca('02', t), ceja=.35*k, sonrisa=.35)
    def pn(s, t):
        k = sm(0, 1.05, t); c = t < 1.0; p = corre_(t); h = p['paso']; r = .5+.5*sin(7.5*t)
        if c: return {**p, 'pos': (-2.6+2.26*min(1, t/1.02), .25-.30*k, .06+.045*abs(sin(h))), 'giro': pi/2-.2, 'dv': (-1, .2, .1)}
        j = sm(1.0, 1.25, t); return A0(t, incl=.42*j-.30*sm(2.3, 2.7, t), giro=.75, mD=(-.10, -.19, .50+.10*sm(2.3, 2.7, t)), mI=(.10, -.19, .50+.10*sm(2.3, 2.7, t)), cab=(.0, -.25*j+.02*r, 0), boca=.45*r, sonrisa=.3, viento=1.1-.5*j, ojo=.35+.65*sm(1.9, 2.1, t), baja=.03*r)
class C10(Q):   # «entonces llego temprano»
    dur = 4; cam = ((.42, -2.15, 1.10), (-.24, 0, .98), 50); cam2 = ((.36, -2.0, 1.10), (-.24, 0, .99), 50)
    def pa(s, t): return C0(t, pos=(.55, .12, .06))
    def pn(s, t): k = sm(2.2, 2.5, t); return A0(t, giro=.55, cab=(.12, -.16-.04*sin(5*t)*hab('03', t)-.05*k, .06*k), boca=boca('03', t), sonrisa=.45+.55*k, ceja=.2+.4*k, mI=(.17-.05*k, -.12-.10*k, .60+.24*k) if k > .01 else (.17, -.12, .60), rI=((-.1, -.4, 1), (.3, .9, 0)) if k > .4 else ((0, -.25, -1), (1, 0, 0)), ojo=.45 if 3.4 < t < 3.9 else par(t, .4))
class C11(Q):   # «así no funciona… bueno, así sí funciona»
    dur = 6.375; cam = ((-.30, -2.2, 1.30), (.34, 0, 1.40), 54); cam2 = ((-.24, -1.95, 1.32), (.34, 0, 1.42), 54)
    def pn(s, t): return A0(t, pos=(-.52, -.02, .06))
    def pa(s, t):
        d = sm(1.35, 1.6, t)*(1-sm(2.2, 2.4, t)); m = sm(2.2, 2.5, t); o = sm(4.0, 4.5, t); return C0(t, cab=(-.10-.35*d+.0*m, .12-.10*d+.03*sin(6*t)*hab('04', t), .05*d), mira=(.5*d, .6*d), boca=boca('04', t), ceja=.7*d+.35*o-.1, sonrisa=.35+.5*m, mD=(-.20, -.27-.06*o, 1.02+.10*o), mI=(.31-.10*d, -.10-.12*d, .84+.42*d), rI=((-.5, -.3, .8), (.3, -.9, .1)) if d > .5 else ((0, -.2, -1), (1, 0, 0)))
    def cc(s, t): o = sm(4.0, 4.5, t); return cuna(s.a, t, (-.17, -.33-.06*o, 1.10+.10*o), (-.75, -.45, .25), .23)
class C12(Q):   # le da el caracol
    dur = 3.25; cam = ((-.10, -3.3, 1.0), (.02, 0, 1.10), 50); cam2 = ((-.12, -2.9, .98), (-.06, 0, 1.06), 50)
    def pa(s, t): k = sm(.05, .55, t); f = sm(1.0, 1.3, t); return C0(t, incl=.22*k-.12*f, cab=(-.15, .16, 0), mD=(-.20, -.27-.13*k+.12*f, 1.02-.17*k+.0*f), sonrisa=.8, ceja=.3)
    def pn(s, t): k = sm(.35, .75, t); j = sm(1.35, 1.55, t); return A0(t, giro=.70, cab=(.05, -.02-.16*j, .05*j), mD=(-.09, -.12-.13*k, .60+.13*k), mI=(.09, -.12-.13*k, .60+.13*k), rD=((.2, -.7, .3), (0, .3, 1)) if k > .5 else ((0, -.25, -1), (-1, 0, 0)), rI=((-.2, -.7, .3), (0, .3, 1)) if k > .5 else ((0, -.25, -1), (1, 0, 0)), ojo=1.05 if t > 1.2 else par(t), ceja=.2+.8*j, sonrisa=.3, boca=boca('05', t))
    def cc(s, t): k = sm(.65, 1.05, t); a = cuna(s.a, min(t, 1.05), (-.17, -.33-.13*sm(.05, .55, min(t, 1.05)), 1.10-.17*sm(.05, .55, t)), (-.75, -.45, .25), .23); b = cuna(s.n, t, (0, -.30, .775), (.92, -.2, .12), .185); return mzc(a, b, k)
def acuna(t, **k): return A0(t, **{**dict(giro=.60, mD=(-.09, -.25, .73), mI=(.09, -.25, .73), rD=((.2, -.7, .3), (0, .3, 1)), rI=((-.2, -.7, .3), (0, .3, 1))), **k})
class QN(Q):
    def pn(s, t): return acuna(t)
    def cc(s, t): return cuna(s.n, t, (0, -.30, .775), (.92, -.2, .12), .185)
class C13(QN):   # «ella hace la parte pesada»
    dur = 3.25; cam = ((-.32, -2.1, 1.28), (.30, 0, 1.38), 54); cam2 = ((-.28, -1.95, 1.28), (.30, 0, 1.38), 54)
    def pn(s, t): return acuna(t, pos=(-.52, -.02, .06))
    def pa(s, t): k = sm(.9, 1.2, t)*(1-sm(2.75, 3.05, t)); return C0(t, cab=(-.12+.55*k, .10+.05*sin(6*t)*hab('06', t), -.04), mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), mI=(.31-.02*k, -.10-.16*k, .84+.44*k), rI=((.35, .5, .9), (.3, -.9, .2)) if k > .5 else ((0, -.2, -1), (1, 0, 0)), boca=boca('06', t), sonrisa=.85, ceja=.4, ojo=.5 if 2.7 < t < 3.1 else par(t, 1.5))
class C14(QN):   # el soplido ridículo
    dur = 2.25; cam = ((.32, -1.75, 1.02), (-.10, 0, .98), 52); conc = 'nina'; T0 = .62
    def pn(s, t): a = sm(.05, .5, t); k = sm(.5, .62, t)*(1-sm(1.55, 1.75, t)); v = .012*sin(55*t)*(.65 < t < 1.45); return acuna(t, pos=(-.12, 0, .06), giro=.95, incl=.06*a*(1-k), cab=(-.45*sm(1.7, 1.95, t), .0-.04*k, 0), mD=(-.082, -.24, .77+.14*k+v), mI=(.082, -.24, .77+.14*k+v), rD=((.5, -.75, .1), (-.55, -.3, .4)), rI=((-.5, -.75, .1), (.55, -.3, .4)), sopla=.55 < t < 1.6, ojo=1-.93*k if t < 1.6 else 1.1, ceja=.2-1.0*k+.9*sm(1.7, 1.9, t), sonrisa=.15, mira=(-.4*sm(1.7, 1.9, t), 0), codo=(1., .1, -.7))
    def pa(s, t): return C0(t, pos=(.95, .5, .06))
    def cc(s, t): k = sm(.5, .62, t)*(1-sm(1.55, 1.75, t)); return conch(s.n, t, .25+.12*k, -.122, .80+.128*k, .20)
    def extra(s):
        for i in range(3):
            def an(t, i=i): u = max(0, min(1, (t-.72-.22*i)/.5)); r = .001+.035*sin(pi*u)*(1+.3*i); s.n.P(.8); c = s.n.W((.0, -.45-.22*u, 1.02+.10*u+.03*i)); a = np.arange(16)*2*pi/16; X, Z = s.n.Rt@V(1, 0, 0), V(0, 0, 1); return np.vstack([c+q*(X*np.cos(a)[:, None]+Z*np.sin(a)[:, None]) for q in (r*.72, r)])
            din('aro', an, mat('#9fe8ff', luz=1.2), [(j, (j+1) % 16, 16+(j+1) % 16, 16+j) for j in range(16)], 71, 'ondas')
    def estilo(s, t): return {**CERCA, 'suaves': (20, 70, 71), 'sin_rim': (20, 70, 71)}
class C15(Q):   # el guajolote, ofendido
    dur = 1.75; luz = (.5, -.62, .58); conc = None
    def monta(s): mirador(); guajolote((0, -.6, .05), .25, lambda t: dict(giro=.95-1.75*sm(.18, .34, t), alto=.05*sm(.18, .34, t), ade=-.03*sm(.18, .34, t), sube=-.10*sm(.3, .5, t), ladea=.10*sm(1.0, 1.15, t)), 1.05)
    def cuadro(s, t): k = sm(.15, .3, t); return (0, -2.75+.35*k, .74), (0, 0, .74), 50, 0
class C16(QN):   # «con la panza, mija»
    dur = 4.5; cam = ((-.05, -3.0, .98), (.02, 0, 1.02), 50); cam2 = ((-.05, -2.6, .96), (.0, 0, .99), 50)
    def pa(s, t): k = sm(0, .35, t); j = sm(.45, .65, t)*(1-sm(1.35, 1.6, t)); h = sm(2.0, 2.4, t); return C0(t, pos=(.36, .06, .06), baja=.34*k, giro=-.75, cab=(-.10, .06+.03*sin(5*t)*hab('07', t), 0), mD=(-.10-.10*(1-j), -.21-.02*j, 1.02+.03*sin(12*t)*j+.18*h*(1-j)) if h < .02 else (-.12, -.20, 1.02+.16*h), rD=((.9, -.2, 0), (0, -1, .1)), mI=(.31, -.10, .92), boca=boca('07', t), sonrisa=.75, ceja=.25+.2*h, ojo=1-.93*sm(2.5, 2.7, t)*(1-sm(3.3, 3.5, t)))
    def pn(s, t): return acuna(t, giro=.80, cab=(.05, -.02+.10*sm(4.0, 4.2, t), 0), ceja=.35, sonrisa=.35, mira=(.1, 0))
class C19(Q):   # esperan
    dur = 2.75; luz = (-.4, .7, .5); est = {**NOCHE, 'sol': None, 'niebla': (30, 420, .85)}
    def monta(s):
        ledge(); m = mat('#ffffff'); N.mar(m, -90, 90, 26, 420, -22, 11, 5, crece=.0032); s.n = Persona('nina', lambda t: dict(pos=(-.42, .15, .06), giro=pi+.12, cab=(-.5*sm(1.5, 1.8, t), .16, 0), mD=(-.10, -.23, .62), mI=(.10, -.23, .62), rD=((.2, -.6, .5), (-.8, -.3, .2)), rI=((-.2, -.6, .5), (.8, -.3, .2)), viento=.8+.1*sin(3*t), dv=(1, .3, .1)), idx=50)
        s.a = Persona('abuelo', lambda t: dict(pos=(.38, .02, .06), giro=pi-.10, cab=(0, .02, 0), mD=(-.30, -.12, .86), mI=(.33, -.06, .82), viento=.7, dv=(1, .3, 0)), idx=100); caracol(lambda t: conch(s.n, t, .2, -.13, .72))
    def cuadro(s, t): k = sm(0, 3, t); return (.2, -5.6+.4*k, .95), (0, 3, 1.75), 34, 0
class C20(QN):   # «¿lo hice mal?»
    dur = 2.125; cam = ((.38, -2.0, 1.14), (-.22, 0, 1.0), 52)
    def pn(s, t): return acuna(t, giro=.6, cab=(.10, -.02-.12*sm(.35, .6, t), 0), boca=boca('08', t)*.8, sonrisa=0, ceja=.95, mira=(.15*sm(.35, .6, t), .25*sm(.35, .6, t)))
    def pa(s, t): return C0(t, pos=(.70, .2, .06), mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)))
class C21(QN):   # «lo hiciste muy bien»
    dur = 2.25; cam = ((-.12, -2.9, 1.12), (.04, 0, 1.16), 52); cam2 = ((-.12, -2.7, 1.12), (.04, 0, 1.16), 52)
    def pa(s, t): k = sm(.05, .4, t); return C0(t, pos=(.34, .10, .06), giro=-.45, cab=(-.28, .20, 0), mD=(-.31+.0*k, -.10-.10*k, .84+.10*k), rD=((-.8, -.2, -.4), (-.2, 0, 1)), boca=boca('09', t), sonrisa=.8, ceja=.35)
    def pn(s, t): return acuna(t, pos=(-.30, .02, .06), giro=.55, cab=(.18, -.16, 0), sonrisa=.15+.35*sm(1.3, 1.7, t), ceja=.6)
class C22(Q):   # sopla él, con todo
    dur = 2.625; luz = (.62, -.72, .15)
    def monta(s): mirador(); s.a = Persona('abuelo', lambda t: soplando(t, .6, giro=.80, dv=(-1, .3, .1), viento=1.1+1.1*(t > .6)), idx=100); caracol(lambda t: boquilla(s.a, t, .6))
    def cuadro(s, t): g = golpe(t, .6, .02, 3); b = .15*sm(.6, .8, t); return (.10, -2.3-b, 1.22+g), (.14, 0, 1.45+g*2), 50, g*.6-.05
    def post(s, x, t, p): return T.lineas(x, .80, .50, t, T.H('#c9fff6'), 80, .34, .7*sm(.6, .72, t)*(1-.5*sm(1.7, 2.6, t)))
class C23:   # la llamada se pierde
    luz = (-.35, .75, .45)
    def monta(s):
        m = mat('#ffffff'); s.n = N.mar(m, -170, 170, -25, 460, -17, 15, 11, crece=.0022); s.z = [o.location.z for o in s.n]
        for j in range(3):
            def an(t, j=j): r = 8+46*max(0, t+.2-.16*j)**.7; a = np.arange(120)*2*pi/120; e = .50*max(0, 1-t/1.35-.1*j)+.0005; k = np.arange(6)*2*pi/6; return np.stack([(r+e*np.cos(k)[None])*np.cos(a)[:, None], (r+e*np.cos(k)[None])*np.sin(a)[:, None]+18, -3-1.*j+e*np.sin(k)[None]+.5*np.sin(a*9+6*t)[:, None]], -1).reshape(-1, 3)
            din('onda', an, mat('#7dfff0', luz=1.4), [(i*6+q, i*6+(q+1) % 6, ((i+1) % 120)*6+(q+1) % 6, ((i+1) % 120)*6+q) for i in range(120) for q in range(6)], 40, 'ondas')
    def cuadro(s, t): k = sm(0, 2.4, t); return (0, -48, 26-2*k), (0, 80, 0+2*k), 30, 0
    def estilo(s, t): return {**NOCHE, 'sol': None, 'suaves': (20, 40), 'sin_rim': (20, 40), 'emk': 1.2}
class C24(Q):   # la sonrisa se le apaga
    dur = 2.25; cam = ((.02, -1.75, 1.42), (.36, 0, 1.47), 52); cam2 = ((.08, -1.5, 1.43), (.36, 0, 1.48), 52)
    def pa(s, t): k = sm(.35, 1.7, t); return C0(t, giro=-.25, cab=(0, .04, 0), mD=(-.10, -.33, 1.12), sonrisa=.95*(1-k), ceja=.4*(1-k)-.0+.45*k, mira=(-.3, -.35*k), ojo=(1-.12*k)*(par(t, 1.3, 3)))
    def cc(s, t): return cuna(s.a, t, (-.05, -.38, 1.17), (-.8, -.3, .3), .23)
class C25:   # se prenden las ventanas
    luz = (-.35, -.65, .60)
    def monta(s):
        cerro_pueblo(); m = mat('#ffffff'); N.mar(m, -120, 120, 14, 380, -17, 14, 3, crece=.0022); N.mar(m, -30, 30, -20, -10, -19, 9, 4); s.v = [o for o in GR['fondo'] if o.name.startswith('vent')]; r = random.Random(5); s.t = [.25+1.35*r.random()**.8 for _ in s.v]; s.on, s.of = mat('#ffca5c', luz=1.6), mat('#241a55')
    def cuadro(s, t):
        for o, q in zip(s.v, s.t): o.data.materials[0] = s.on if t > q else s.of
        k = sm(0, 2.2, t); return (0, -33+2*k, 9), (0, 0, 2.6), 48, 0
    def estilo(s, t): return {**NOCHE, 'sol': None, 'gan': 1.35, 'niebla': (45, 300, .7)}
class C26:   # la vecina
    luz = (.45, -.65, .60)
    def monta(s):
        W = mat('#e0608f'); [caja('muro', c, q, W, 31) for c, q in (((-2.05, .3, 1), (3, .3, 8)), ((2.05, .3, 1), (3, .3, 8)), ((0, .3, -1.35), (1.3, .3, 3.3)), ((0, .3, 3.35), (1.3, .3, 3.1)))]; caja('dentro', (0, 1.6, 1), (4, .1, 4), mat('#ffb84e', luz=1.1), 32); caja('repisa', (0, .10, .28), (1.5, .30, .09), mat('#fbe3bd'), 33)
        for l in (-1, 1): caja('hoja', (l*.98, .08, 1.05), (.58, .06, 1.42), mat('#17a59c'), 35); [caja('tabla', (l*.98, .04, .55+.2*i), (.46, .03, .05), mat('#0f7f7c'), 36) for i in range(6)]
        torno('maceta', [(.07, 0), (.10, .14), (.115, .15), (.115, .18)], (-.50, .06, .33), mat('#c9603a'), 16, 37); [N.maguey((-.50, .06, .50), .26, 3)]; N.picado((-2.2, -.1, 2.5), (2.2, -.15, 2.2), 11, sem=2)
        s.b = Persona('vecina', s.p, idx=50)
    def p(s, t): k = sm(.0, .3, t); return dict(pos=(.05, .52-.12*k, .02), giro=-.35*k, incl=.16*k, cab=(-.05, -.02+.05*sin(6*t)*hab('10', t), .05*sin(3*t)), mD=(-.20, -.24, .74), mI=(.27-.02*k, -.24, .98+.05*sin(9*t)), rD=((.6, -.7, 0), (0, .1, 1)), rI=((.1, -.2, 1), (.1, .9, 0)), boca=boca('10', t), sonrisa=.25, ceja=.8, ojo=par(t, .9), viento=.1)
    def cuadro(s, t): k = sm(0, 2.75, t); return (-.16, -2.0+.15*k, .80), (.06, .4, .93), 50, .015
    def estilo(s, t): return {**CALLE, 'emk': 1., 'rayos': 0}
class C27(Q):   # «se le pegaron las cobijas»
    dur = 3.125; cam = ((-.12, -3.3, 1.08), (.06, 0, 1.22), 50); cam2 = ((-.10, -3.1, 1.08), (.06, 0, 1.22), 50); conc = None
    def pa(s, t): w = sin(12*t)*(t < 2.7); k = sm(0, .25, t); return C0(t, giro=-.95, cab=(-.05, -.10+.05*sin(7*t)*hab('11', t), .04*w), mD=(-.34-.05*w*k, -.16-.26*k, 1.46*k+.9*(1-k)), rD=((-.1+.4*w, 0, 1), (0, .9, 0)), mI=(.31, -.10, .84), boca=boca('11', t)*1.05, sonrisa=1.1*(1-sm(2.8, 3.05, t)), ceja=.7, ojo=.08 if 1.2 < t < 2.3 else 1, codo=(1., .2, -.3))
    def pn(s, t): return A0(t, pos=(-.40, .25, .06), giro=.8, cab=(.1, -.2, 0), ceja=.6, sonrisa=.1)
class C28(Q):   # «en cuarenta años…»
    dur = 3.625; cam = ((-.18, -3.0, 1.12), (.05, 0, 1.20), 50); cam2 = ((-.12, -2.45, 1.14), (.06, 0, 1.22), 50); conc = None
    def pa(s, t): k = sm(.05, .45, t); return C0(t, giro=-.95+.70*k, cab=(-.05-.10*k, .02+.10*k, .03), mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), boca=boca('12', t)*.75, sonrisa=.10, ceja=.45, mira=(-.35, -.30), ojo=.86*par(t, .2, 2.4))
    def pn(s, t): return A0(t, pos=(-.36, .05, .06), giro=.75, cab=(.12, -.20, 0), ceja=.7, sonrisa=.1)
class C29(QN):   # «¿de dónde sacaste el caracol?»
    dur = 3.25; cam = ((.34, -1.95, 1.10), (-.22, 0, .96), 52); cam2 = ((.28, -1.8, 1.08), (-.22, 0, .96), 52)
    def pn(s, t): k = sm(.75, 1.05, t); return acuna(t, giro=.5, cab=(.05*k+.05, .24-.40*k, .05*k), boca=boca('13', t)*.9, sonrisa=.1, ceja=.35+.3*k, mira=(.0, -.35*(1-k)+.2*k))
    def pa(s, t): return C0(t, pos=(.75, .2, .06), mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)))
class C30(QN):   # «ponte el rebozo»
    dur = 3.0; cam = ((-.08, -2.85, 1.05), (.0, 0, 1.10), 52); cam2 = ((-.08, -2.6, 1.05), (.0, 0, 1.10), 52)
    def pa(s, t): k = sm(.35, .7, t); q = .015*sin(11*t)*(.8 < t < 2.3); return C0(t, pos=(.30, .06, .06), giro=-.80, incl=.20*k, cab=(-.10+.45*(1-k), .16, 0), mD=(-.22*k-.31*(1-k), -.10-.26*k, .84-.03*k+q), mI=(.31-.25*k, -.10-.28*k, .84-.03*k-q), rD=((.2, -.9, -.2), (0, .2, 1)), rI=((-.2, -.9, -.2), (0, .2, 1)), boca=boca('14', t), sonrisa=.45, ceja=.1, ojo=.62*par(t, 1.), mira=(0, -.4))
    def pn(s, t): return acuna(t, pos=(-.30, -.10, .06), giro=.45, cab=(.10, -.20, .06), ceja=.45, sonrisa=.05, mira=(.2, .25))
def abajo(t): return sm(1.35, 2.1, t)*(.78+.22*sin(5*t))
class C31(C19):   # otro caracol, desde abajo
    dur = 4.5
    def monta(s):
        C19.monta(s); s.n.pose = lambda t: dict(pos=(-.42, .15, .06), giro=pi+.12, cab=(.0, .16+.20*sm(1.6, 1.9, t), 0), mD=(-.10, -.23, .62), mI=(.10, -.23, .62), rD=((.2, -.6, .5), (-.8, -.3, .2)), rI=((-.2, -.6, .5), (.8, -.3, .2)), viento=.45, dv=(1, .3, .1)); s.a.pose = lambda t: dict(pos=(.38, .02, .06), giro=pi-.10, cab=(0, .02+.22*sm(1.5, 1.7, t), 0), mD=(-.30, -.12, .86), mI=(.33, -.06, .82), viento=.4, dv=(1, .3, 0))
    def cuadro(s, t): k = sm(0, 4.6, t); return (.1, -5.2+.6*k, 1.7+.45*k), (0, 6, 2.0-.55*k), 36, 0
    def estilo(s, t): k = abajo(t); return {**NOCHE, 'sol': None, 'niebla': (30, 420, .85), 'brillos': [((2, 62, -20), (30, 26, 13), '#ffa040', 1.9*k), ((-26, 110, -22), (26, 30, 12), '#ff7a5a', .55*k)]}
class C32(QN):   # «¿quién está tocando?»
    dur = 3.0; luz = (.2, -.70, -.12); cam = ((.30, -1.8, 1.02), (-.24, 0, 1.0), 52); cam2 = ((.24, -1.6, 1.02), (-.24, 0, 1.01), 52); est = {**CERCA, 'claro': '#ffc078', 'media': '#a684c8', 'niebla': (45, 420, .6)}
    def pn(s, t): k = sm(.25, .5, t); return acuna(t, giro=.35, cab=(-.35+.70*k, .16-.34*k, 0), boca=boca('15', t)*.9, sonrisa=.05, ceja=1., ojo=1.08*par(t, 1.9, 3.4), mira=(.15*k, .2*k))
    def pa(s, t): return C0(t, pos=(.75, .2, .06), mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)))
class C33(Q):   # él sí sabe
    dur = 3.5; conc = None; luz = (-.15, -.75, -.22); cam = ((.18, -1.45, 1.44), (.40, 0, 1.485), 56); cam2 = ((.26, -1.02, 1.47), (.40, 0, 1.50), 56); est = {**CERCA, 'claro': '#ffb870', 'media': '#c09ac8', 'gan': 1.75, 'niebla': (45, 420, .6)}
    def pa(s, t): k = sm(1.2, 1.7, t); return C0(t, giro=-.15, cab=(.0+.10*k, .06+.06*k, 0), sonrisa=0, ceja=.55, mira=(-.35+.35*k, -.45-.1*k), ojo=(.95-.20*k)*(.06 if 1.9 < t < 2.1 else 1), viento=.35)
    def pn(s, t): return A0(t, pos=(-1.2, .4, .06))
    def post(s, x, t, p): return x*(1-sm(2.75, 3.3, t))
class H(Q):   # hoja de prueba
    dur = 3; conc = None
    def monta(s): mirador(); guajolote((-.45, -.3, .05), .4, lambda t: {}, 1.); None
P.PL.update({1: P.P1, 2: C2, 3: P.P6, 4: P.P8, 5: P.P9, 6: C6, 17: P.P3, 18: P.P4, 99: H, **{int(k[1:]): v for k, v in list(globals().items()) if k[0] == 'C' and k[1:].isdigit()}})
if __name__ == '__main__': P.corre(int(sys.argv[1]), sys.argv[2], *map(int, sys.argv[3:8]))
