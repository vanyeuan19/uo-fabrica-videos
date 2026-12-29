"""Capítulo 11: El hilo"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from dia import *
AA = lambda i, x, y, g=0, **k: (ABA[i], poste_(lambda t, k=k: {**dict(pos=(x, y, 0), giro=g, ojo=par(t, i*.9+.4)), **{q: (v(t) if callable(v) else v) for q, v in k.items()}}))
eng = lambda pose, idx=60: Gente(pose, idx, **ENG)
VERDE = '#5cffd0'
class PT(PD):
    """la torre se puede inclinar"""
    oj = 1.; emi = 1.1; hora = 22
    def monta(s): PD.monta(s); s.cae = cae_torre(0)
    def a(s, t): return 0
    def cuadro(s, t): s.cae(s.a(t)); return PD.cuadro(s, t)
class C1(PT):   # la ballena tira, la red se tensa, la torre empieza a caer
    def a(s, t): return .11*sm(1.6, 4.0, t)+.010*sin(17*t)*sm(.5, 1, t)
    def gen(s): gente([(W_[i], (lambda t, x=x, y=y, j=j: E0(t, pos=(x+(x*.5)*sm(2.2, 4, t), y, 0), giro=pi*(1-sm(1.9, 2.3, t))+(.4*x), cab=(0, .25*(1-sm(1.9, 2.2, t)), 0), paso=9*t+j if t > 2.2 else None, zanc=.14, ceja=.9, boca=.5*(t > 1.8), mD=(-.34, -.2, 1.2) if t > 2 else (-.24, -.10, .78), mI=(.34, -.2, 1.2) if t > 2 else (.24, -.10, .78)))) for j, (W_, i, x, y) in enumerate(((VEC, 1, -1.5, .8), (VEC, 3, -.7, 1.6), (ABA, 0, .3, .9), (ABA, 1, 1.2, 1.5)))], 400)
    def cam(s, t): g = .03*ruido(15*t)*sm(.5, 1.5, t); k = sm(0, 4, t); return (.2+g, -9.6+.8*k, 2.2+g), (.3*k, 9, 4.9), 66, g*.3
class C2(PT):   # «¡mi reloj…!»
    def a(s, t): return .13+.02*t
    def gen(s): eng(lambda t: EN(t, '1102', pos=(0, .1, 0), giro=.0, cab=(.10, .16, 0), ceja=.9, ojo=1.15, sonrisa=-.3, mD=(-.11, -.26, 1.20), mI=(.11, -.26, 1.20), rD=((.3, 0, 1), (.2, 1, 0)), rI=((-.3, 0, 1), (-.2, 1, 0))))
    def cam(s, t): k = sm(0, D_[2], t); return (-.1, -2.5+.35*k, 1.36), (.0, 0, 1.38), 50, 0
class C3(PT):   # Chispa, debajo, atorada
    def a(s, t): return .17+.05*t
    def gen(s): Chispa(lambda t: chm((1.3, 4.2, 1.15+.05*sin(3*t)), -.30+.25*sin(2.4*t), .15*sin(1.8*t), .10*sin(5*t), 1.45), lambda t: dict(ojo=1.1, mira=(.8*sin(2.4*t), .5), aleta=.35*sin(11*t), cola=.5*sin(9*t))); [cuerda(lambda t, l=l: (1.3+l*1.6, 4.4, .0), lambda t, l=l: (1.3-l*.35, 3.6+.3*l, 2.0+.05*sin(5*t)), .05, 96, -.1) for l in (-1, 1)]; [cuerda(lambda t, y=y: (.3, y, .5), lambda t, y=y: (2.3, y, .9), .05, 97, -1.1) for y in (3.4, 4.5)]
    def cam(s, t): k = sm(0, 2.25, t); return (.4, -3.2+.5*k, 1.6), (1.1, 4, 1.9), 52, .01*ruido(9*t)
class C4(PT):   # se le va el color; saca las tijeras
    def a(s, t): return .22+.02*t
    def gen(s): k = lambda t: sm(.9, 1.3, t); s.E_ = eng(lambda t: EN(t, pos=(0, .1, 0), giro=.25, cab=(.20*(1-k(t)), -.05, 0), ceja=.9-1.5*k(t), ojo=1.15-.2*k(t), sonrisa=-.4, mD=tuple(V(-.12, -.22, .80)*(1-k(t))+V(-.20, -.34, 1.14)*k(t)), rD=((.2, -.4, .9), (-.6, -.5, .1)), mI=(.14, -.20, .84))); tijeras(lambda t: (lambda c: Mt((0, 0, 0))@np.block([[AR([[.12, 0, -.99], [0, 1, 0], [.99, 0, .12]]), c[:, None]], [np.zeros((1, 3)), 1]]))((s.E_.brazo(t, -1, 0), s.E_.ma[-1][0]+V(.0, -.05, .22))[1]) if t > .95 else Mt((0, 0, -9)), lambda t: .30*sm(1.4, 1.6, t)*(1-sm(1.75, 1.85, t))+.10, 1.15)
    def cam(s, t): return (.05, -2.3+.08*t, 1.36), (.0, 0, 1.36), 50, 0
class C5:   # una cuerda, otra
    luz = (-.42, -.72, .55); T1 = .55
    def monta(s):
        N.mar(mat('#ffffff'), -40, 40, 14, 120, -3, 5, 5, crece=.01); c = lambda t: t > s.T1
        for l in (-1, 1):
            def f(t, l=l): a = max(0, t-s.T1); u = np.linspace(0, 1, 22)[:, None]; e = V(l*.0, 0, .62)+(V(l*(1.1*a+.03), .1*a, .5*a*sin(11*a)) if a > 0 else 0); b = V(l*1.7, .05, .75 if l > 0 else .50); return b+(e-b)*u+V(0, 0, 1)*(.15*np.sin(9*u+20*a)*u*min(1, a*4)), np.full(22, .052)
            tubo('soga', f, mat('#e8c98a'), 10, 95, 'personas')
            for j in range(5): tubo('hebra', lambda t, l=l, j=j: (lambda P_, a: (P_[-1]+np.linspace(0, 1, 6)[:, None]*(V(-l*.16, .05*cos(j*1.3), .07*sin(j*1.3))*(a > 0)+V(0, 0, .0001)), np.linspace(.013, .003, 6)))(f(t)[0], max(0, t-s.T1)), mat('#fff0c8'), 6, 96, 'personas')
        cuerda(lambda t: (-1.7, .35, .22), lambda t: (1.7, .35, .36), .045, 97); tijeras(lambda t: Mt((-.18+.0*t, -.12, .62))@np.block([[rotx(pi/2)@AR3(.0), np.zeros((3, 1))], [np.zeros((1, 3)), 1]]), lambda t: .42*(1-sm(.35, s.T1, t))+.02+.40*sm(.9, 1.2, t), 1.9)
    def cuadro(s, t): g = golpe(t, s.T1, .02, 6); return (.05, -1.9, .72+g), (.0, 0, .60+g), 44, 0
    def estilo(s, t): return {**TARDE, 'sol': None}
    def post(s, x, t, p): i = round((t-s.T1)*FPS); return T.impacto(x, '#5a1a4a', '#fff3cf', .5, .5, t) if i == 0 else x
class C6(PT):   # «¡no se queden viendo! ¡Corten!»
    def a(s, t): return .24
    def gen(s): s.E_ = eng(lambda t: EN(t, '1103', pos=(0, .1, 0), giro=-.1+.3*sin(3*t), incl=.05, cab=(.15*sin(3*t), .04+.05*sin(8*t), 0), ceja=-.8, ojo=1.1, sonrisa=-.3, mD=(-.32, -.28, 1.34+.05*sin(9*t)), rD=((-.1, -.3, 1), (-.6, -.5, .1)), mI=(.36, -.30, 1.10), rI=((.5, -.8, .2), (0, .3, 1)))); tijeras(lambda t: (lambda c: np.block([[AR([[.1, 0, -.99], [0, 1, 0], [.99, 0, .1]]), c[:, None]], [np.zeros((1, 3)), 1]]))((s.E_.brazo(t, -1, 0), s.E_.ma[-1][0]+V(-.02, -.05, .22))[1]), lambda t: .25, 1.15)
    def cam(s, t): return (.0, -2.45, 1.40), (.0, 0, 1.42), 50, 0
class C7(PT):   # los de arriba y los de abajo cortan juntos
    def a(s, t): return .25+.03*t
    def gen(s):
        L = []; 
        for j, (W_, i, x, y) in enumerate(((VEC, 1, -.95, 1.2), (ABA, 0, -.32, .6), (VEC, 0, .32, 1.3), (ABA, 1, .95, .7))): L.append((W_[i], (lambda t, x=x, y=y, j=j: E0(t, pos=(x, y, 0), giro=(.5 if j % 2 else -.5), incl=.10+.05*sin(8*t+j), cab=(0, -.12, 0), ceja=-.6, mD=(-.10, -.36, .98+.06*sin(8*t+j)), mI=(.10, -.38, .98-.06*sin(8*t+j)), rD=((.3, -.8, .3), (0, .4, 1)), rI=((-.3, -.8, .3), (0, .4, 1))))))
        s.G_ = gente(L, 400)
        for j in range(4):
            t0 = .5+.45*j; x = (-.95, -.32, .32, .95)[j]
            for l in (-1, 1):
                def f(t, l=l, t0=t0, x=x, j=j): a = max(0, t-t0); u = np.linspace(0, 1, 16)[:, None]; e = V(x+.02*l, .1+.3*(j % 2), 1.02)+V(l*2.2*a, .6*a, 2.6*a-3*a*a+.3*sin(13*a)*(a > 0)); b = V(x+l*2.6, .5, 1.0+.9*l*(j % 2-.5)); return b+(e-b)*u, np.full(16, .032)
                tubo('soga', f, mat('#e8c98a'), 8, 95, 'personas')
    def cam(s, t): g = .015*ruido(12*t); return (.0+g, -6.4, 1.6+g), (.0, 0, 1.45), 48, 0
class C8(PT):   # la torre cae a un lado; el reloj se detiene; la ballena está libre
    net = False
    def a(s, t): return .30+1.18*sm(.1, 1.5, t)**2.2 if t < 1.5 else 1.48+.03*golpe(t, 1.5, 1, 6)
    def monta(s):
        PD.monta(s)
        for o in list(bpy.data.objects):
            if o.name.split('.')[0] in ('redb', 'cuerda'): o.hide_render = True
        m = mat('#ffffff'); s.po = [(N.nube((0, 0, -9), .5, i, m), R_.uniform(1.5, 11), R_.uniform(-1.6, 1.6), R_.uniform(.5, 1.3)) for i in range(26)]; s.cae = cae_torre(0)
        s.b.cur.f = lambda x, t: AR([26-x+4*sm(1, 3, t), 48-.05*x, 19.5+9*sm(.9, 3.0, t)+1.2*sin(1.4*t+.05*x)-.0016*(x-45)**2])
    def cuadro(s, t):
        a = max(0, t-1.45)
        for o, x, y, r in s.po: q = r*sm(0, .25, a)*(1-.5*sm(.6, 1.7, a))+.001; o.location = (x*(1+.2*a), 8.6+y*(1+a), .3+1.2*a*r) if a > 0 else (0, 0, -9); o.scale = (q, q, q)
        return PT.cuadro(s, t)
    def cam(s, t): g = golpe(t, 1.5, .18, 4); k = sm(.8, 3.0, t); return (.6, -12.5, 2.3+g), (2.2+.3*k, 9, 5.0+2.2*k+g), 72, g*.05
R_ = random.Random(5)
class LOM:
    """encima del lomo de la ballena"""
    luz = (-.42, -.72, .55); ap = .0; s0 = .43; em = .35; lado = None
    def f(s, x, t): return AR([54-x, 0, -8.9+.12*sin(.9*t)-.0009*(x-54)**2])
    def monta(s):
        s.b = ballena_b(s.f, bordado_valle(1) if s.lado else None, aleta=lambda t: (-.1, .2)); m = mat('#ffffff'); N.mar(m, -120, 120, 25, 330, -26, 13, 5, crece=.003); s.gen()
    def top(s, t, x, y=0):
        """punto del lomo: x a lo largo, y hacia la cámara (<0)"""
        q = -y/62.; return s.b.pt(t, np.array([(54-x)/120.]), np.array([q]))[0]
    def cuadro(s, t): ola(s.b.m, 1.3, s.em_(t)); ola(s.b.ma, 5, s.em_(t)); return s.cam(t)
    def em_(s, t): return s.em
    def estilo(s, t): return {**TARDE, 'sol': SOLQ((-.25, 1, .28), 7), 'niebla': (60, 420, .5), 'emk': 1.}
def pega(b):   # solo para tener b.pt sin red
    def pt(t, s_, q, k=1.004):
        from ballena import NS, NK
        b.eje(t); w = np.clip(np.interp(s_, b.s, np.arange(NS)), 0, NS-1.001); i = w.astype(int); w = (w-i)[:, None]; g = (np.asarray(q, float) % 1)*NK; j = g.astype(int); g = (g-j)[:, None]; me = lambda A: A[i]*(1-w)+A[i+1]*w; L_ = ((b.loc[i, j]*(1-g)+b.loc[i, j+1]*g)*(1-w)+(b.loc[i+1, j]*(1-g)+b.loc[i+1, j+1]*g)*w)*k; return me(b.P)+me(b.S)*L_[:, :1]+me(b.U)*L_[:, 1:]
    b.pt = pt; return b
_mo = LOM.monta
class C9:   # no se eleva: los hilos del lomo se rompieron y el sol se le resbala
    luz = (-.42, -.72, .55)
    def monta(s):
        N.mar(mat('#ffffff'), -110, 110, 20, 330, -14, 12, 5, crece=.0022); f = lambda x, t: AR([46-x, 105, 20-3*sm(.8, 2.6, t)+1.2*sin(1.3*t+.05*x)-.0045*(x-46)**2]); s.b = pega(ballena(f, aleta=lambda t: (-.2+.35*sin(4*t), .2), cola=lambda t: .3*sin(4*t), ojo=lambda t: (.8, 0, .3)))
        s.ps = lambda t: V(2-26*sm(.7, 2.7, t)**1.5, 101, 39.5-24*sm(1.1, 2.9, t)**2); bolita(s.ps, 8.5, luz=2.3)
        for i in range(9): u = .30+.045*i; R = random.Random(i); a0 = R.uniform(-1, 1); tubo('roto', lambda t, u=u, a0=a0, i=i: (s.b.pt(t, np.array([u]), np.array([-.10+.02*(i % 3)]))[0]+np.stack([a0*3*np.linspace(0, 1, 12)+.8*np.sin(5*np.linspace(0, 1, 12)+4*t+i), -np.linspace(0, 1, 12)*1.5, 5.5*np.linspace(0, 1, 12)*(.6+.4*sin(3*t+i))], -1), np.linspace(.45, .12, 12)), mat(('#35f0d8', '#ffd25e', '#ff5fa2')[i % 3], luz=1.1), 6, 74, 'ondas')
    def cuadro(s, t): ola(s.b.m, 1.3, .5-.35*sm(.5, 2.5, t)+.15*sin(23*t)*(t < 2)); ola(s.b.ma, 5, .3); return (0, -10, 18), (-1, 105, 21), 48, 0
    def estilo(s, t): p = s.ps(t); return {**TARDE, 'sol': None, 'niebla': (90, 520, .5), 'brillos': [(tuple(p), (30, 40, 26), '#ffb84a', .8)]}
class OR:
    """en la orilla, de día"""
    luz = (-.42, -.78, .45)
    def monta(s): mirador(False, False); N.mar(mat('#ffffff'), -60, 60, 7, 160, -4, 5, 5, crece=.007); s.gen()
    def cuadro(s, t): return s.cam(t)
    def estilo(s, t): return {**TARDE, 'sol': None}
class C10(OR):   # «sin hilo no lo puede cargar»
    luz = (-.42, -.88, .16)
    def gen(s): abuelo(lambda t: ABU(t, '1104', pos=(0, .2, .05), giro=.25, cab=(.10, .08-.12*sm(1.5, 2, t), 0), ceja=.85, sonrisa=-.1, ojo=par(t, 1.2), viento=.6, dv=(-1, .3, 0)))
    def cam(s, t): k = sm(0, D_[10], t); return (.05, -2.3+.25*k, 1.45), (.0, 0, 1.46), 46, 0
class C11(OR):   # «hilo sí tenemos»
    def gen(s):
        k = lambda t: sm(.5, .9, t); s.A_ = nina(lambda t: ALB(t, '1105', pos=(0, .1, .05), giro=.1, cab=(.0, -.24+.22*k(t), 0), ceja=.3+.4*k(t), sonrisa=.1+.7*k(t), ojo=par(t, .3), viento=.6, mD=(-.16, -.27, .70+.10*k(t)), mI=(.16, -.27, .70+.10*k(t)), rD=((.3, -.7, .4), (0, .3, 1)), rI=((-.3, -.7, .4), (0, .3, 1))))
        def h(t): s.A_.brazo(t, -1, 0); s.A_.brazo(t, 1, 0); a, b = s.A_.ma[-1][0]+V(0, -.05, .05), s.A_.ma[1][0]+V(0, -.05, .05); u = np.linspace(0, 1, 60)[:, None]; return np.vstack([a+(b-a)*u+np.stack([0*u[:, 0], .025*np.cos(40*u[:, 0]), .035*np.sin(40*u[:, 0])-.05*np.sin(pi*u[:, 0])], -1), b+np.stack([np.linspace(0, 1.6, 30), .1*np.linspace(0, 1, 30), -.75*np.linspace(0, 1, 30)**.7+.05*np.sin(9*np.linspace(0, 1, 30)-5*t)], -1)])
        hilo(h, .012, col=VERDE, luz=1.)
    def cam(s, t): k = sm(0, D_[11], t); return (.0, -2.1+.3*k, .95), (.0, 0, .95), 48, 0
class C12:   # kilómetros de hilo cruzan la nube
    luz = (-.42, -.62, .66)
    def monta(s):
        N.mar(mat('#ffffff'), -120, 120, 10, 460, -10, 11, 5, crece=.0028); N.cerro((-26, 150, 14), 11.5, 40, mat('#d8a98f'), 5, mp=mat('#7cc49a')); N.pueblo((-26, 150, 14.3), 10.6, 22, .95, 4, ((-2.2, 1.2, 0), 1.05))
        def f(t): u = np.linspace(0, 1, 160)*sm(-.6, 2.4, t); return np.stack([-20+46*u+10*np.sin(7*u), 140-128*u, 15*(1-u)**6+2.5*np.sin(23*u)*.6+.5+1.2*np.sin(9*u+2*t)*.4], -1)
        tubo('hilo', lambda t: (lambda P_: (P_, .62*(.30+.70*(P_[:, 1]/140))))(f(t)), mat(VERDE, luz=1.2), 8, 74, 'ondas')
    def cuadro(s, t): k = sm(0, 3, t); return (6-6*k, -18+8*k, 24), (-3, 80, 2), 46, 0
    def estilo(s, t): return {**TARDE, 'sol': None, 'niebla': (90, 500, .5)}
class CO(LOM):
    def gen(s): pega(s.b); s.mas()
    def aguja(s, per, t0=0, f=5.0, l=1):
        """puntada: la mano sube y baja con la aguja; hilo del suelo a la mano"""
        def m(t): per.brazo(t, l, 0); return per.ma[l][0]
        tubo('aguja', lambda t: (np.linspace(m(t)+V(.02, -.05, .06), m(t)+V(-.05, -.09, -.16), 5), np.linspace(.010, .003, 5)), mat('#e8f0ff'), 6, 561, 'personas'); hilo(lambda t: (lambda a: (lambda u: a+(s.gr(t, per)-a)*u-V(0, 0, 1)*.10*4*u*(1-u))(np.linspace(0, 1, 18)[:, None]))(m(t)+V(.02, -.05, .06)), .010, col=VERDE, luz=1.)
    def gr(s, t, per): p = per.o; q = s.top(t, p[0]-.25, p[1]-.45); return q
    def cose(s, x, y, g=0, f=4.2, fa=0, ni=0, **k):
        z = (.42, .80) if ni else (.60, 1.10)
        def P_(t): w = .5+.5*sin(f*t+fa); c = s.top(t, x, y); return {**dict(pos=(c[0], c[1], c[2]), giro=g, incl=.28, cab=(0, -.30, 0), baja=.22 if not ni else .12, mI=(.12, -.40, z[0]+(z[1]-z[0])*w*.6), mD=(-.12, -.40, z[0]), rI=((-.3, -.7, .1), (0, .3, 1)), rD=((.3, -.8, -.2), (0, .3, 1)), ojo=.75*par(t, fa), ceja=.1, sonrisa=.3), **k}
        return P_
    def puntadas(s, x0, x1, y, t0, t1, n=26, r=.045):
        """hilera de puntadas verdes sobre el lomo, que va creciendo"""
        for i in range(n):
            a = x0+(x1-x0)*i/n; b = a+(x1-x0)/n*.62; ti = t0+(t1-t0)*i/n
            tubo('puntada', lambda t, a=a, b=b, ti=ti: ((lambda P_: (P_+V(0, 0, .03), np.full(5, r if t >= ti else .0005)))(np.array([s.top(t, a+(b-a)*u, y+.10*sin(1.3*a)+.05*sin(9*a)) for u in np.linspace(0, 1, 5)]))), mat(VERDE, luz=1.05), 6, 75, 'ondas')
class C13(CO):   # la primera puntada, mal hecha
    def mas(s): s.A_ = nina(lambda t: ALB(t, **{k: v for k, v in s.cose(0, 0, .15, 3.6, 0, 1)(t).items()}, viento=.4)); s.aguja(s.A_); s.puntadas(-1.6, -.1, -.55, -1, 2.6, 9)
    def cam(s, t): k = sm(0, 3, t); return (-.15, -2.6+.2*k, 1.35), (-.1, 0, .60), 46, 0
class C14(CO):   # Bruno, una señora de arriba, un señor de abajo…
    def mas(s):
        s.B_ = bruno(s.cose(-1.05, -.2, .35, 4.4, 1, 1)); L = gente([(VEC[0], s.cose(-.30, .35, .1, 4.0, 2)), (ABA[1], s.cose(.50, .30, -.1, 4.6, 3.4)), (VEC[3], s.cose(1.25, .1, -.3, 3.8, 4.4)), (ABA[0], s.cose(2.0, .5, -.3, 4.2, 5.4))], 400); [s.aguja(p) for p in [s.B_]+L]; s.puntadas(-2.6, 3.2, -.75, -1, 3.2, 30)
    def cam(s, t): k = sm(0, 3.25, t); return (-.9+1.3*k, -4.4, 1.75), (-.7+1.3*k, 0, .72), 46, 0
class C15(CO):   # «más chiquita la puntada»
    def mas(s): s.E_ = eng(lambda t: {**s.cose(0, 0, .15, 3.4, 0)(t), **dict(boca=boca('1106', t), cab=(.25*sin(1.4*t), -.16, 0), sonrisa=.35, ceja=.3, ojo=par(t, 1.6))}); s.aguja(s.E_); s.B_ = bruno(s.cose(.95, .35, -.3, 4.4, 1, 1)); s.aguja(s.B_); s.puntadas(-1.8, 2, -.65, -2, 6, 26, .035)
    def cam(s, t): k = sm(0, D_[15], t); return (.1, -2.6+.25*k, 1.45), (.15, 0, 1.05), 46, 0
class C16:   # el hilo verde une los dos bordados
    luz = (-.35, -.80, .40)
    def monta(s):
        global _BV
        N.mar(mat('#ffffff'), -110, 110, 60, 330, -26, 12, 5, crece=.0022); f = lambda x, t: AR([54-x, 60, 4+.4*sin(.9*t)-.0012*(x-54)**2]); s.b = pega(ballena_b(f, bordado_dos(), aleta=lambda t: (-.55, .25), ojo=lambda t: (.8, 0, .1)))
        def h(t): u = np.linspace(0, 1, 220)*sm(-.2, 3.4, t)+1e-4*np.arange(220); x = .26+.52*u; return s.b.pt(t, x, (.125+.040*np.sin(26*u)+.010*np.sin(90*u)), 1.012), np.full(220, .34)
        tubo('hiloc', h, mat(VERDE, luz=1.3), 8, 74, 'ondas')
    def cuadro(s, t): ola(s.b.m, 1.3, .30+.55*sm(1, 3.8, t)); ola(s.b.ma, 5, .4); k = sm(-.1, 3.7, t); return (20-42*k, -6, 9), (18-42*k, 60, 5.5), 30, 0
    def estilo(s, t): return {**TARDE, 'sol': None, 'niebla': (90, 520, .5), 'emk': 1.15}
def bordado_dos():
    f1 = bordado_valle(1)
    def f(W=4096, H=2048):
        A, B = BM._bord0(W, H); C, D = f1(W, H); m = np.zeros((1, W, 1), bool); m[:, int(.50*W):] = 1; return np.where(m, C, A), np.where(m, D, B)
    return f
class CH:
    """Chispa en la orilla, con la aleta hacia Alba"""
    luz = (-.42, -.78, .45); es = 1
    def monta(s): mirador(False, False); N.mar(mat('#ffffff'), -60, 60, 7, 160, -4, 5, 5, crece=.007); s.gen()
    def M(s, t): return chm((-.42, 1.35, .98+.04*sin(1.7*t)), -.30, .04, .0, 1.05)
    def po(s, t): return dict(ojo=1.05*par(t, .8), mira=(.9, -.3), aleta=.22+.03*sin(2*t), cola=.3*sin(3*t))
    def cuadro(s, t): return s.cam(t)
    def estilo(s, t): return {**TARDE, 'sol': None}
class C17(CH):   # Alba le borda en la aleta una estrella chueca
    def gen(s): s.c = Chispa(s.M, s.po, estrella=1); s.A_ = nina(lambda t: ALB(t, pos=(.86, .86, .05), giro=-1.15, incl=.12, cab=(-.05, -.22, 0), sonrisa=.5, ojo=.8*par(t, 1.4), mD=(-.16, -.36, .74+.08*sin(5*t)), mI=(.10, -.34, .72), rD=((.3, -.8, .1), (0, .3, 1)), rI=((-.3, -.8, .1), (0, .3, 1)), viento=.4)); s.v0 = AR([v.co[:] for v in s.c.es.data.vertices])
    def cam(s, t): return (.45, -1.9+.08*t, 2.35), (.32, 1, .80), 44, 0
class C18(C17):   # «para que te acuerdes de hoy»
    def gen(s): s.c = Chispa(s.M, s.po, estrella=1); nina(lambda t: ALB(t, '1107', pos=(.86, .86, .05), giro=-1.0, cab=(-.12, .02, .05), sonrisa=.7, ceja=.4, ojo=par(t, 1.4), mD=(-.20, -.38, .86), mI=(.14, -.24, .70), rD=((-.3, -.8, .2), (0, .3, 1)), viento=.4))
    def cam(s, t): k = sm(0, D_[18], t); return (.40, -2.1+.2*k, 1.75), (.28, 1, .95), 46, 0
class C19:   # el bordado entero se enciende
    luz = (-.35, -.80, .40)
    def monta(s):
        N.mar(mat('#ffffff'), -130, 130, 60, 400, -30, 13, 5, crece=.0022); f = lambda x, t: AR([52-x+2*t, 120-.10*x, 6+9*sm(1.6, 4.2, t)+1.0*sin(.9*t+.04*x)-.0016*(x-54)**2]); s.b = pega(ballena_b(f, bordado_dos(), aleta=lambda t: (-.25+.35*sin(1.9*t), .25), cola=lambda t: .3*sin(1.9*t), ojo=lambda t: (1, .1, .2)))
        u = np.linspace(0, 1, 220); tubo('hiloc', lambda t: (s.b.pt(t, .26+.52*u, (.125+.040*np.sin(26*u)+.010*np.sin(90*u)), 1.012), np.full(220, .42)), mat(VERDE, luz=1.4), 8, 74, 'ondas'); bolita(lambda t: tuple(s.b.pt(t, np.array([.40]), np.array([0.]))[0]+V(0, 0, 8.2)), 8.5, luz=2.4)
        petalos(260, ((-45, 60, -20), (45, 130, 60)), 8, .7, viento=(5, 0))
    def cuadro(s, t): ola(s.b.m, 1.3*sm(.2, 1.9, t)+.02, 1.7); ola(s.b.ma, 5*sm(1, 2, t), 1.5); k = sm(0, 4.2, t); return (0, -28-6*k, 10), (-1, 120, 10+7*k), 46, 0
    def estilo(s, t): p = s.b.cur(48, t); return {**TARDE, 'sol': None, 'gan': 1.2, 'niebla': (120, 640, .5), 'emk': 1.3, 'brillos': [((p[0], p[1], p[2]+16), (34, 50, 26), '#ffb84a', .7)]}
    def post(s, x, t, p): x = T.lineas(x, .5, .42, t, T.H('#fffbe8'), 50, .46, .45*sm(1.6, 2.1, t)*(1-sm(3, 3.8, t))); return x*(1-sm(3.95, 4.25, t))
arranca(globals())
