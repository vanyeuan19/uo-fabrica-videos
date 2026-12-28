"""planos.py <plano> <carpeta> <cuadro_a> <cuadro_b> <paso> <escala%> <muestras>  -> un plano del corto «La que trae el sol»"""
import sys, os; from ballena import *; import nubes as N, tinta as T, cv2; import gente as G; from gente import Persona, caracol, AR3, rotx, roty
FPS = 24; sm = T.sm; AR = np.array; lerp = lambda a, b, k: tuple(np.array(a, float)*(1-k)+np.array(b, float)*k)
def ruido(t, s=0): return sin(1.7*t+s)*.5+sin(2.9*t+1.3*s)*.3+sin(5.3*t+2.1*s)*.2
def golpe(t, t0, k=1., d=5.): return 0 if t < t0 else k*math.exp(-d*(t-t0))*sin(38*(t-t0))
def hexm(a, b, k): x = T.H(a)*(1-k)+T.H(b)*k; return '#%02x%02x%02x' % tuple(int(v*255+.5) for v in x)
def mezcla(A, B, k):
    """pasa de una paleta a otra"""
    if isinstance(A, str) and A.startswith('#'): return hexm(A, B, k)
    if isinstance(A, dict): return {q: mezcla(A[q], B[q], k) if q in A and q in B else B.get(q, A.get(q)) for q in {**A, **B}}
    if isinstance(A, (tuple, list)): return type(A)(mezcla(a, b, k) for a, b in zip(A, B))
    return A*(1-k)+B*k if isinstance(A, (int, float)) else B
BASE = dict(trazo='#0e0828', luzdir=(0, 1, .3), sin_rim=(20,), gan=1.5)
NOCHE = {**BASE, 'sombra': '#2c3480', 'media': '#5568c4', 'claro': '#9fb4ff', 'rimc': '#7fe8ff', 'rimk': .45, 'niebla': (50, 520, .85), 'nieblac': '#5a2f8f', 'estrellas': 1., 'cielo': [(-.3, '#a83a86'), (.0, '#b8407f'), (.06, '#7a2f8e'), (.22, '#33227a'), (.55, '#171a55'), (1, '#0b0d33')], 'pal': {20: ('#241c66', '#4a3aa8', '#9a7be0', '#3a2c8a')}, 'pal': {20: ('#241c66', '#4a3aa8', '#9a7be0', '#3a2c8a'), 30: ('#2a2272', '#40389a', '#6a62d0')}, 'cirros': [(.30, .010, '#5a3aa8', .55, 6), (.46, .012, '#3a3496', .6, 4)], 'umbral': .80}
ALBA = {**BASE, 'sombra': '#4b3f8f', 'media': '#8f6cc0', 'claro': '#ffb08a', 'rimc': '#ff9a4a', 'rimk': .9, 'niebla': (60, 900, .75), 'nieblac': '#a8386f', 'estrellas': .7, 'cielo': [(-.3, '#ff7a4a'), (.0, '#ff6a4e'), (.10, '#d23a6a'), (.30, '#6a2a8c'), (.62, '#241659'), (1, '#120b38')], 'pal': {20: ('#4c2580', '#c8427a', '#ffb46a', '#8a2f84'), 30: ('#2d1f70', '#5a3594', '#c0567e')}, 'cirros': [(.66, .010, '#ff8a6a', .55, 5), (.52, .008, '#d0457a', .7, 7), (.80, .009, '#8a3a9a', .7, 4)], 'umbral': .86}
DIA = {**BASE, 'trazo': '#3a1a3a', 'sombra': '#9a7fd0', 'media': '#ffd9a8', 'claro': '#fff0cf', 'rimc': '#fff0b0', 'rimk': .5, 'gan': 1.12, 'niebla': (60, 900, .6), 'nieblac': '#ffe2b0', 'estrellas': 0., 'cielo': [(-.3, '#ffe9b8'), (.0, '#ffd98f'), (.10, '#ffc07a'), (.30, '#8fd8cf'), (.62, '#35a8c4'), (1, '#1f7fb4')], 'pal': {20: ('#b98ad0', '#ffc99a', '#fff6dc', '#f0a0a0'), 30: ('#8f5f9c', '#d98f7c', '#ffd2a0')}, 'cirros': [(.66, .010, '#fff6dc', .75, 5), (.52, .008, '#ffe9b8', .8, 7), (.80, .009, '#d8f4ea', .7, 4)], 'umbral': .93, 'sat': 1.05}
SOLC = ('#fff6d0', '#ffc25a', '#ff7a3a')
def ballena(f, **k): return Ballena(Curva(f), **k)
class Curva:
    def __init__(s, f, arriba=(0, 0, 1.)): s.f, s.arriba = f, arriba
    def __call__(s, x, t): return s.f(x, t)
def petalos(n, caja_, vel, e, idx=70, sem=0, viento=(.6, 0)):
    """pétalos de cempasúchil: laminitas que caen girando dentro de una caja"""
    R = np.random.default_rng(sem); a, b = AR(caja_[0], float), AR(caja_[1], float); p0 = R.uniform(0, 1, (n, 3)); fa = R.uniform(0, 6.28, (n, 3)); sp = R.uniform(.7, 1.3, n)*vel; q = AR([(-1, 0), (-.35, .55), (.6, .42), (1, 0), (.6, -.42), (-.35, -.55)])*e
    def fn(t):
        z = (p0[:, 2]-t*sp/(b-a)[2]) % 1; x = (p0[:, 0]+t*viento[0]/(b-a)[0]+.02*np.sin(3*t+fa[:, 0])) % 1; y = (p0[:, 1]+t*viento[1]/(b-a)[1]) % 1; c = a+np.stack([x, y, z], -1)*(b-a); r1, r2 = fa[:, 1]+4*t, fa[:, 2]+5.3*t; X = np.stack([np.cos(r1), np.sin(r1), 0*r1], -1); Y = np.stack([-np.sin(r1)*np.cos(r2), np.cos(r1)*np.cos(r2), np.sin(r2)], -1); return (c[:, None]+X[:, None]*q[None, :, :1]+Y[:, None]*q[None, :, 1:]).reshape(-1, 3)
    return din('petalos', fn, mat('#ff9a1f', luz=.9), [tuple(i*6+j for j in range(6)) for i in range(n)], idx, 'petalos')
def aves(n, c, idx=72, col='#14102e', e=1., sem=0, vel=9., abre=1.):
    R = np.random.default_rng(sem); A = R.uniform(-.9, .9, n); V_ = R.uniform(.7, 1.3, n)*vel; F_ = R.uniform(0, 6, n); U_ = R.uniform(.25, .8, n); C = np.array(c, float)+R.normal(size=(n, 3))*AR([3, 3, .8])*e
    def fn(t):
        o = []
        for i in range(n):
            d = AR([sin(A[i]*abre), cos(A[i]*abre), 0]); p = C[i]+(d*V_[i]+AR([0, 0, U_[i]*vel*.6]))*max(0, t); s = np.cross(d, (0, 0, 1)); f = .75*sin(17*t+F_[i]); z = AR([0, 0, 1.]); L_ = e*1.0
            o += [p+d*L_*.45, p-d*L_*.35, p+s*L_*.55+z*f*L_*.5+d*.1*L_, p+s*L_*1.15+z*f*L_*.75-d*.25*L_, p-s*L_*.55+z*f*L_*.5+d*.1*L_, p-s*L_*1.15+z*f*L_*.75-d*.25*L_]
        return AR(o)
    return din('aves', fn, mat(col), [q for i in range(n) for q in ((i*6, i*6+2, i*6+1), (i*6+2, i*6+3, i*6+1), (i*6, i*6+1, i*6+4), (i*6+4, i*6+1, i*6+5))], idx, 'aves', suave=False)
def cerro_pueblo(e=1.): N.cerro((0, 0, 0), 11.5, 60, mat('#5b4aa0'), 5, mp=mat('#3f8f86')); N.pueblo((0, 0, .3), 10.6, 26, .95, 4, ((2.2, 1.2, 0), 1.05)); [N.maguey((x, y, .2), 1.5, i) for i, (x, y) in enumerate(((-9.2, -4.4), (8.6, -6.3), (-4.5, -9.6), (10.3, 2)))]
# ---------- 1: antes del amanecer ----------
class P1:
    dur = 4.3; luz = (-.35, .75, .45)
    def monta(s): m = mat('#ffffff'); N.mar(m, -190, 190, 26, 560, -17, 17, 3, crece=.0022); N.mar(m, -40, 40, -18, 22, -26, 12, 9); cerro_pueblo()
    def cuadro(s, t): k = sm(-.6, 4.6, t); u = 1-(1-min(1, t/2.2))**3; return (-15+9*k, -66+16*k, -15.5+23.5*u-1.5*k), (1.0, 40, 3+13.5*u-2*k), 30, .02*(1-u)
    def estilo(s, t): return {**NOCHE, 'sol': None}
    def post(s, x, t, p): return x
# ---------- 2: en la orilla ----------
def ledge(): N.cerro((0, -4.2, -.2), 6.3, 30, mat('#5b4aa0'), 8, cae=.4, mp=mat('#27566e')); N.maguey((-2.0, -.3, 0), 1.25, 3); N.maguey((1.9, .9, 0), .85, 5); N.maguey((-1.2, 1.9, 0), .6, 6)
class P2:
    dur = 3.9; luz = (-.4, .7, .5)
    def monta(s):
        ledge(); m = mat('#ffffff'); N.mar(m, -90, 90, 26, 420, -22, 11, 5, crece=.0032)
        def pn(t): k = sm(1.7, 2.5, t); return dict(pos=(-.42, .15, .06), giro=pi+.12, cab=(-.55*(1-k), .10+.12*k, 0), mD=(-.10, -.23, .62+.16*k), mI=(.10, -.23, .62+.16*k), rD=((.2, -.6, .5), (-.8, -.3, .2)), rI=((-.2, -.6, .5), (.8, -.3, .2)), viento=1.15+.15*sin(3*t), dv=(1, .30, .1))
        def pa(t): k = sm(.3, .9, t); return dict(pos=(.38, .02, .06), giro=pi-.10, cab=(.50*k*(1-sm(3, 3.7, t)), -.06+.03*sin(7*t)*(t > .5)*(t < 3.4), 0), mD=(-.30, -.12, .86), mI=(.33, -.02-.10*k, .80+.0*k), viento=1., dv=(1, .30, 0), baja=0)
        s.n = Persona('nina', pn, idx=50); Persona('abuelo', pa, idx=100); caracol(lambda t: conch(s.n, t, .55, -.13, .72))
    def cuadro(s, t): k = sm(0, 4.2, t); return (.75-.35*k, -4.9+.7*k, .62), (-.02, 3, 2.35-.18*k), 34, 0
    def estilo(s, t): return {**NOCHE, 'sol': None, 'niebla': (30, 420, .85)}
def conch(per, t, alza, ade, z, e=.21):
    """matriz del caracol frente al pecho o en la boca, en los ejes de la persona"""
    per.P(t); X = per.Rt@G.nm(AR([0, -cos(alza), sin(alza)])); Z = per.Rt@G.nm(AR([0, sin(alza), cos(alza)])); Y = np.cross(Z, X); M = np.eye(4); M[:3, 0], M[:3, 1], M[:3, 2] = X*e, Y*e, Z*e; M[:3, 3] = per.W((0, ade, z)); return M
# ---------- 3: el soplo ----------
class P3:
    dur = 2.7; luz = (.75, .1, .55); T0 = 1.35
    def monta(s):
        m = mat('#ffffff'); N.mar(m, -60, 60, 40, 200, -13, 9, 5, crece=.004)
        def pn(t):
            a = sm(.15, .75, t); k = sm(.95, 1.25, t); so = t >= 1.33; v = .010*sin(40*t)*so; return dict(pos=(-.03-.05*so, 0, 0), giro=pi/2-.16, incl=.07*a*(1-k)-.10*k, cab=(0, -.03+.10*a*(1-k)-.05*k, 0), mD=(-.082, -.24, .77+.14*k+v), mI=(.082, -.24, .77+.14*k+v), rD=((.5, -.75, .1), (-.55, -.3, .4)), rI=((-.5, -.75, .1), (.55, -.3, .4)), ojo=1.05-.98*sm(.85, 1.15, t), sonrisa=.45 if not so else .1, ceja=.2-1.1*k, sopla=t > 1.0, viento=1.1+.9*so, dv=(-1, .15, .12), mira=(.0, .2), codo=(1.0, .1, -.7))
        s.n = Persona('nina', pn, idx=50); caracol(lambda t: conch(s.n, t, .25+.22*sm(.95, 1.25, t), -.122, .80+.128*sm(.95, 1.25, t), .20))
    def cuadro(s, t): k = sm(0, 1.3, t); g = golpe(t, s.T0, .012, 3.5); b = .10*sm(1.35, 1.5, t); cx = .125-.095*sm(.85, 1.3, t); return (cx, -1.64+.14*k-b, .98+g), (cx, 0, .955+g*2), 59, g*.6
    def estilo(s, t): k = sm(1.30, 1.42, t)*(1-.6*sm(1.6, 2.6, t)); return {**NOCHE, 'gan': 1.75, 'sombra': '#4a4a96', 'media': '#8f8fe0', 'claro': '#d9d6ff', 'sol': None, 'niebla': (20, 160, .8), 'rimk': .5+.5*k, 'cielo': [(a, hexm(c, '#1fd6c4', .35*k)) for a, c in NOCHE['cielo']]}
    def post(s, x, t, p):
        i = round((t-s.T0)*FPS); 
        if i in (0, 1): return T.impacto(x, '#0b0d33', '#f4fbff', .80, .40, t, False, p)
        if i in (2, 3): return T.impacto(x, '#12103a', '#35f0d8', .80, .40, t, True, p)
        if i > 3: x = T.lineas(x, .78, .40, t, T.H('#c9fff6'), 80, .30+.10*sm(1.5, 2.6, t), .75*(1-.55*sm(1.6, 2.7, t)))
        return x
# ---------- 4: la llamada cruza el mar de nubes ----------
class P4:
    dur = 2.2; luz = (-.35, .75, .45)
    def monta(s):
        m = mat('#ffffff'); s.n = N.mar(m, -170, 170, -25, 460, -17, 15, 3, crece=.0022); s.z = [o.location.z for o in s.n]; s.d = [math.hypot(o.location.x, o.location.y+9) for o in s.n]; cerro_pueblo()
        for j in range(4):
            def an(t, j=j):
                r = max(.1, s.r(t)-13*j); a = np.arange(120)*2*pi/120; e = .55*(1-.15*j)*sm(8, 26, r)*(1-.5*sm(1.3, 2.2, t))+.001; k = np.arange(6)*2*pi/6; z = -3+4.5*sin(min(1, r/200)*pi)-1.5*j; return np.stack([(r+e*np.cos(k)[None])*np.cos(a)[:, None], (r+e*np.cos(k)[None])*np.sin(a)[:, None]-9, z+e*np.sin(k)[None]*1.+.8*np.sin(a*9+6*t)[:, None]], -1).reshape(-1, 3)
            din('onda', an, mat('#7dfff0', luz=1.5), [(i*6+q, i*6+(q+1) % 6, ((i+1) % 120)*6+(q+1) % 6, ((i+1) % 120)*6+q) for i in range(120) for q in range(6)], 40, 'ondas')
        aves(46, (0, 30, -8), e=2.6, vel=34)
    def r(s, t): return 6+150*(max(0, t)/2.2)**.8
    def cuadro(s, t):
        r = s.r(t)
        for o, z, d in zip(s.n, s.z, s.d): q = math.exp(-((d-r)/9)**2); tr = math.exp(-((d-r+20)/14)**2); o.location.z = z+7.5*q-7*tr
        k = sm(0, 2.4, t); return (0, -62-12*k, 34+12*k), (0, 70+20*k, -12), 27, .02*ruido(t)
    def estilo(s, t): r = s.r(t); return {**NOCHE, 'sol': None, 'suaves': (20, 40), 'sin_rim': (20, 40), 'emk': 1.3}
# ---------- 5: algo enorme se mueve abajo ----------
class P5:
    dur = 2.3; luz = (-.3, .7, .5)
    def monta(s):
        m = mat('#ffffff'); s.n = N.mar(m, -120, 120, -40, 380, -14, 12, 7, crece=.0025); s.z = [o.location.z for o in s.n]
        s.x = lambda t: 32+60*t
        def f(x, t): u = s.x(t)-x; return AR([-.42*u+10*sin(u*.02), u, -15.5+6.5*math.exp(-((x-60)/26)**2)*sm(.2, 1.0, t)-.0022*(x-60)**2])
        s.b = ballena(f, aleta=lambda t: (-.15, .6)); N.maguey((0, 0, -90), .1)
    def cuadro(s, t):
        ola(s.b.m, 1.3, 1.5); ola(s.b.ma, 5, 1.4); c = s.b.cur(56, t)
        for o, z in zip(s.n, s.z): dx, dy = o.location.x-c[0]+.42*(o.location.y-c[1]), o.location.y-c[1]; q = math.exp(-(dx/16)**2)*(1/(1+math.exp(-(dy+48)/9)))*(1/(1+math.exp((dy-40)/7))); o.location.z = z+3.5*math.exp(-((abs(dx)-21)/8)**2-(dy/46)**2)-17*q
        k = t/2.3; return (20-6*k, -44+20*k, 25), (-2-12*k, 34+46*k, -12), 30, .03*ruido(t, 2)+golpe(t, .45, .012, 3)
    def estilo(s, t): c = s.b.cur(60, t); return {**NOCHE, 'sol': None, 'niebla': (60, 300, .85), 'emk': 1.35, 'brillos': [((c[0]-.42*o, c[1]+o, -10), (30, 26, 16), q, .95) for o, q in ((-45, '#ff5fa2'), (-8, '#20e0d0'), (30, '#35f0d8'))]}
# ---------- 6: el salto ----------
class P6:
    dur = 5.0; luz = (.35, .62, .62)
    def monta(s):
        r = 92.; c = AR([50., 140., -34.])
        def f(x, t):
            a = (s.av(t)-x)/r; return c+AR([-r, 0, 0])+AR([0, 0, a*r]) if a <= 0 else c+AR([-r*cos(a), -a*9, r*1.22*sin(a)])
        s.av = lambda t: 6+134*(1-(1-min(1, t/4.9))**2.0)
        s.b = Ballena(Curva(f, (.0, -1., .0)), rollo=lambda t: -.45-.55*sm(.5, 5, t), aleta=lambda t: (.45-.85*sm(.8, 3.6, t)+.10*sin(1.6*t), .28), cola=lambda t: .3, ojo=lambda t: (1, .1, .1))
        m = mat('#ffffff'); N.mar(m, -50, 50, -46, 24, -19, 11, 12); s.n = N.mar(m, -210, 210, 30, 560, -30, 17, 3, crece=.0022); s.sal = [(N.nube((0, 0, 0), 1, i, m), i) for i in range(46)]; [N.nube((-44+15*cos(j*.8), 128+9*sin(j*.8), -29+3*(j % 3)), 12+j % 4*2, j, m) for j in range(9)]; cerro_pueblo(); s.go = petalos(900, ((-75, 95, -28), (70, 175, 120)), 26, .75, viento=(9, 0))
    def cuadro(s, t):
        ola(s.b.m, .02+1.25*sm(.7, 3.2, t)); ola(s.b.ma, 5*sm(1.0, 2.0, t))
        for o, i in s.sal:
            R = random.Random(i); a = R.uniform(0, 2*pi); v = R.uniform(.6, 1.2); k = max(0, t-R.uniform(-.1, 1.5)); d = 15+38*v*(1-math.exp(-1.1*k)); z = -34+(52*v*k-14*k*k)*R.uniform(.5, 1.05); q = 13*R.uniform(.5, 1.1)*min(1, k*2.2+.05); o.location = (-44+d*cos(a), 140+d*sin(a)*.8, max(-46, z)); o.scale = (q, q, q*.9)
        s.go.hide_render = t < 1.2; g = golpe(t, .40, .12, 1.8); k = sm(0, 5.2, t); return (-3+3*k+g*2, -84+9*k, 5.5-2*k+g*4), (-3+4*k, 60, 27+12*k), 29, g*.012
    def estilo(s, t):
        k = sm(0, 1.6, t); E = mezcla({**NOCHE, 'gan': 1.5}, ALBA, k); e = -.16+.40*sm(-.2, 3.4, t); E.update(sol=dict(dir=(.035, 1, e), r=15.5, c=SOLC, halo=.55, k=1.2), emk=1.3, rayos=.42, abraza=.20, suaves=(20, 70), sin_rim=(20, 70)); return E
# ---------- 7: el ojo ----------
class P7:
    dur = 3.3; luz = (-.55, -.30, .75)
    def monta(s):
        ledge(); f = lambda x, t: AR([23.7-x+.35*sin(.8*t), 16.2, 5.35+.35*sin(1.1*t)+.0018*(x-24)**2*-1])
        s.b = ballena(f, aleta=lambda t: (-.5, .2), ojo=lambda t: (sm(.35, .95, t)*(1-.95*math.exp(-((t-2.35)/.07)**2)), .10-.16*sm(.9, 1.4, t), -.18*sm(.9, 1.4, t))); s.b.ke = 1.3
        pn = lambda t: dict(pos=(-.62, .15, .06+.05*max(0, sin(10*t))*(t > 1.0)*(t < 2.0)), giro=pi+.12, cab=(-.05, .24, 0), mD=(-.12-.16*sm(.9, 1.3, t), -.16, .72+.24*sm(.9, 1.3, t)), mI=(.12+.14*sm(.9, 1.3, t), -.16, .72+.24*sm(.9, 1.3, t)), viento=.8, dv=(1, -.35, .1))
        pa = lambda t: dict(pos=(.80, .02, .06), giro=pi+.12, cab=(0, .16, 0), mD=(-.30, -.12, .86), mI=(.33, -.08, .84), viento=.7, dv=(1, -.3, 0)); Persona('nina', pn, idx=50); Persona('abuelo', pa, idx=100); m = mat('#ffffff'); N.mar(m, -40, 40, 8, 40, -13, 7, 5)
    def cuadro(s, t): ola(s.b.m, 1.3, 1.25+.25*sin(3*t)); ola(s.b.ma, 5); k = sm(0, 3.6, t); return (.55-.35*k, -5.6+.9*k, .70), (-.05, 3, 2.12), 34, 0
    def estilo(s, t): return {**ALBA, 'sol': None, 'luzdir': (-.7, .5, .6), 'niebla': (40, 600, .5), 'emk': 1.2, 'rimk': .8, 'pal': {}, 'corte': (.16, .20)}
# ---------- 8: pasa por encima ----------
class P8:
    dur = 2.9; luz = (.45, .75, .50)
    def monta(s):
        f = lambda x, t: AR([7+5*sin((x-60*t)*.018), 30+62*t-x+18, 47-.0011*(x-55)**2+2.5*sin(.05*x-3*t)])
        s.b = ballena(f, aleta=lambda t: (-.10+.30*sin(2.6*t+.4), .20), cola=lambda t: .35*sin(3*t-1)); R = random.Random(7)
        for l in (-1, 1):
            for i in range(5): w = 3.4; N.casa((l*(4.6+R.uniform(0, .5)), 3+i*4.3, -.2), (w, 4.0, R.uniform(3.2, 4.8)), ('#e8826a', '#4aa3b8', '#f0b25a', '#e0608f', '#fbe3bd')[(i+(l > 0)*2) % 5], 0, luz=1)
        N.iglesia((0, 27, 0), 2.3); caja('piso', (0, 15, -.3), (30, 60, .5), mat('#b98a8a'), 33)
        for i, y in enumerate((3.2, 7.5, 12, 17)): N.picado((-3.4, y, 4.6+.25*i), (3.4, y+.5, 4.9+.2*i), 9, sem=i)
        petalos(420, ((-6, 1, 0), (6, 22, 13)), 1.6, .085, viento=(1.2, 2.0)); m = mat('#ffffff'); N.mar(m, -120, 120, 90, 300, 34, 17, 5, crece=.002)
    def cuadro(s, t): ola(s.b.m, 1.3, 1.5); ola(s.b.ma, 5, 1.4); g = .012*ruido(9*t)*sm(.2, .8, t)*(1-sm(2.0, 2.9, t)); return (.15+g, -3.4, 1.25+g), (.25, 9, 9.6+1.2*sm(0, 2.9, t)), 24, .03*ruido(t)+g*.4
    def estilo(s, t): return {**ALBA, 'sol': dict(dir=(-.10, 1, .30), r=9, c=SOLC, halo=.8, k=1.2), 'niebla': (60, 500, .55), 'suaves': (20, 70), 'sin_rim': (20, 70), 'emk': 1.25, 'rayos': .35, 'abraza': .2, 'rimk': .7}
    def post(s, x, t, p): return T.lineas(x, .5, .62, t, T.H('#ffe9c8'), 46, .52, .55*sm(.2, .5, t)*(1-sm(1.9, 2.6, t)), .8)
# ---------- 9: el coletazo ----------
class P9:
    dur = 2.9; luz = (.2, .7, .6); T0 = 1.25
    def monta(s):
        def f(x, t): z = 34+20*sm(-.4, .75, t)-86*sm(.95, 1.32, t); q = 120-x; return AR([-6+.10*q+.0035*q*q*sm(.9, 1.3, t), 92, z-q])
        def co(t): return -1.0+1.05*sm(.0, .70, t)+1.35*sm(1.0, 1.28, t)
        s.b = Ballena(Curva(f, (.0, 1., .0)), rollo=lambda t: .22, cola=co); m = mat('#ffffff'); s.n = N.mar(m, -190, 190, 20, 560, -30, 17, 3, crece=.0022); s.z = [(o.location.z, math.hypot(o.location.x+4, o.location.y-92)) for o in s.n]; s.sal = [(N.nube((0, 0, 0), 1, i, m), i) for i in range(46)]; petalos(700, ((-75, 60, -20), (75, 160, 110)), 16, .8, viento=(6, 0)); cerro_pueblo()
    def cuadro(s, t):
        ola(s.b.m, 1.3, 1.5); ola(s.b.ma, 5, 1.6); x = max(0, t-s.T0); r = 150*x**.8
        for o, (z, d) in zip(s.n, s.z): o.location.z = z+(9*math.exp(-((d-r)/14)**2) if x > 0 else 0)
        for o, i in s.sal: R = random.Random(i); a = R.uniform(0, 2*pi); v = R.uniform(.6, 1.3); k = x*1.25; d = 6+46*v*(1-math.exp(-1.6*k)); z = -34+(56*v*k-20*k*k)*R.uniform(.6, 1.05); q = 13*R.uniform(.5, 1.1)*min(1, k*4)+.01; o.location = (-6+d*cos(a), 92+d*sin(a)*.8, max(-46, z)); o.scale = (q, q, q*.95)
        g = golpe(t, s.T0, .5, 3.2); k = sm(1.3, 2.9, t); return (0, -78, 6+g), (0, 60, 29+14*k+g*2), 29, g*.012
    def estilo(s, t):
        k = sm(1.32, 1.9, t); E = mezcla({**ALBA, 'estrellas': .3}, DIA, k); E.update(sol=dict(dir=(.02, 1, .07+.42*sm(1.32, 2.3, t)**.8), r=12.5-3.0*k, c=tuple(hexm(a, b, k) for a, b in zip(SOLC, ('#fffdf0', '#ffe9a0', '#ffd070'))), halo=.55+.2*k, k=1.2), rayos=.18+.25*k, abraza=.12+.10*k, suaves=(20, 70), sin_rim=(20, 70), emk=1.3); return E
    def post(s, x, t, p):
        i = round((t-s.T0)*FPS)
        if i in (0, 1): return T.impacto(x, '#2a0f4a', '#fff3cf', .48, .66, t)
        if i in (2, 3): return T.impacto(x, '#d23a6a', '#fff3cf', .48, .66, t, True)
        if i > 3: x = x+(1-sm(3, 9, i))*.7*T.H('#fff0c8'); x = T.lineas(x, .5, .45, t, T.H('#fffbe8'), 60, .42, .7*(1-sm(6, 26, i)))
        return x
# ---------- 10: buenos días ----------
class P10:
    dur = 5.2; luz = (-.42, -.62, .66)
    def monta(s):
        N.cerro((0, -4.0, -.25), 7.2, 30, mat('#c79a86'), 8, cae=.4, mp=mat('#5fae92')); N.maguey((-1.55, 1.2, 0), 1.1, 3, m=mat('#4fb7a0')); N.maguey((1.75, 1.7, 0), .9, 5, m=mat('#4fb7a0')); m = mat('#ffffff'); N.mar(m, -90, 90, 34, 420, -20, 11, 5, crece=.0032)
        N.cerro((-7, 165, 16), 11.5, 60, mat('#d8a98f'), 5, mp=mat('#7cc49a')); N.pueblo((-7, 165, 16.3), 10.6, 22, .95, 4, ((-2.2, 1.2, 0), 1.05)); f = lambda x, t: AR([-150+ (30*t+95-x)*.95, 330, 90+13*sin((30*t+95-x)*.022+.2)]); s.b = Ballena(Curva(f, (0, 0, 1.)), aleta=lambda t: (.2+.3*sin(1.5*t), .25), cola=lambda t: .4*sin(2*t))
        H0 = lambda t: sm(.55, .95, t)*(1-sm(3.0, 3.5, t))
        def pn(t): b = max(0, sin(2*pi*1.55*t))*sm(.1, .4, t)*(1-sm(3.4, 3.9, t)); s_ = sin(11*t); return dict(pos=(-.36, -.12, .06+.075*b), giro=-.12, baja=0, cab=(.12*sin(2*t), .10-.06*b, .05*sin(3*t)), mD=(-.245+.035*s_, -.09, 1.075), mI=(.13, -.20, .72), rD=((-.1+.5*s_, 0, 1), (0, .9, 0)), rI=((-.6, -.3, .4), (.5, -.6, .3)), boca=.72+.25*sin(9*t), sonrisa=1., ceja=.7, ojo=.06 if 1.5 < t % 2.9 < 2.3 else 1.05, viento=.75, dv=(1, .4, .1), codo=(1., .2, -.3))
        def pa(t): k = H0(t); hab = .5+.5*sin(13*t) if .7 < t < 2.5 else .12; return dict(pos=(.40, .12, .06), giro=.10, cab=(.10-.05*k, .02+.05*k+.03*sin(8*t)*(t < 2.6), -.05), mD=(-.27, -.13, .88), mI=(.33*(1-k)+.235*k, -.12*(1-k)-.20*k, .88*(1-k)+1.52*k), rI=((-.75*k+.0, -.1, .75), (.3, .2, 1)) if k > .5 else None, boca=.75*hab, sonrisa=.95, ceja=.6*k+.2, ojo=.08 if 2.7 < t < 4.4 else 1., viento=.55, dv=(1, .4, 0), sombrero=((.25*k, -.10*k, .46*k), .34*k) if k > .001 else None)
        Persona('nina', pn, idx=50); Persona('abuelo', pa, idx=100); petalos(150, ((-2.6, -1.6, -.4), (2.6, 3, 4.2)), .75, .034, viento=(.35, 0)); caracol(lambda t: AR([[.12, 0, 0, -.98], [0, .19*cos(.3), 0, -.35], [.0, 0, .19, .17], [0, 0, 0, 1]])@np.diag([1.55, 1, 1, 1]))
    def cuadro(s, t): ola(s.b.m, 1.3, .9); ola(s.b.ma, 5, .9); k = sm(0, 5.4, t); return (-.15+.15*k, -4.7-.5*k, 1.02), (.0, 0, 1.22+.05*k), 50, 0
    def estilo(s, t): return {**DIA, 'sol': None, 'pal': {20: DIA['pal'][20], 30: ('#c08fb4', '#ecae92', '#ffd9ac')}, 'luzdir': (-.8, .25, .7), 'suaves': (20, 70), 'sin_rim': (20, 70), 'niebla': (45, 420, .62), 'emk': 1., 'corte': (.12, .16)}
class P0:   # hoja de prueba de personajes
    luz = (-.5, -.6, .7)
    def monta(s): Persona('nina', lambda t: dict(pos=(-.35, 0, 0), giro=.5*t*3.14, mD=(-.16, -.16, .62), mI=(.16, -.16, .62), boca=.8, sonrisa=1, ceja=.5), idx=50); Persona('abuelo', lambda t: dict(pos=(.4, 0, 0), giro=.5*t*3.14, mD=(-.30, -.1, .85), mI=(.30, -.1, .85), viento=.6), idx=100)
    def cuadro(s, t): return ((0, -4.6, .95), (0, 0, .82), 60) if t < 3.9 else (((-.35, -1.6, 1.0), (-.35, 0, 1.0), 95) if t < 4.4 else ((.4, -1.7, 1.45), (.4, 0, 1.45), 95))
    def estilo(s, t): return {**ALBA, 'cielo': [(-1, '#8a5a9a'), (1, '#c08ac0')], 'niebla': (60, 900, 0), 'rimk': .3, 'vin': 0, 'cirros': None}
PL = {0: P0, 1: P1, 2: P2, 3: P3, 4: P4, 5: P5, 6: P6, 7: P7, 8: P8, 9: P9, 10: P10}
def sol(vec, e=pi):
    l = bpy.data.objects['sol']; l.rotation_euler = Vector(vec).to_track_quat('Z', 'Y').to_euler(); l.data.energy = e
def corre(n, d, a, b, pa, esc, mu, w=1080, h=1920):
    limpiar(); GR.clear(); N._M.clear(); G.limpia_gente(); prepara(w, h, esc, mu); bpy.context.scene.render.use_persistent_data = False; s = PL[n](); s.monta(); os.makedirs(d, exist_ok=True); tmp = f'/tmp/p{n}_{a}_{os.getpid()}.exr'
    for i in range(a, b, pa):
        t = i/FPS; q = s.cuadro(t); tq = int(t*12+1e-4)/12; G.cuadro_gente(tq); [mueve(o, f(tq if o.name.startswith('h_') else t)) for o, f in DIN if not o.hide_render]; sol(s.luz(t) if callable(s.luz) else s.luz); camara(*q); c = bpy.context.scene.camera; c.data.clip_end = 5000; c.data.clip_start = .05; bpy.context.view_layer.update(); dibuja(tmp); p = T.lee(tmp); os.remove(tmp); H, W = p['z'].shape; E = s.estilo(t); E['ojo'] = AR(c.location, np.float32)
        x = T.dibuja(p, E, (AR(c.matrix_world.to_3x3(), np.float32), c.data.lens/36*H), t, i); x = T.remata(x, E, t, i) if not hasattr(s, 'post') else np.clip(s.post(T.remata(x, E, t, i), t, p), 0, 1); cv2.imwrite(f'{d}/{n:02d}_{i:04d}.jpg', (x[..., ::-1]*255+.5).astype(np.uint8), [cv2.IMWRITE_JPEG_QUALITY, 95]); print('CUADRO', n, i, flush=True)
if __name__ == '__main__': corre(int(sys.argv[1]), sys.argv[2], *map(int, sys.argv[3:8]))
