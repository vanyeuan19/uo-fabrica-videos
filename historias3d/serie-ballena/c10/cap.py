"""Capítulo 10: Dos pueblos gritando"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from dia import *
SOST = dict(rD=((-.1, -.7, .3), (0, .3, 1)), rI=((.1, -.7, .3), (0, .3, 1)))
SOPN = lambda t, z0=0: dict(mD=(-.085, -.24, .91+.004*sin(40*t)), mI=(.085, -.24, .91+.004*sin(40*t)), rD=((.5, -.75, .15), (-.55, -.3, .4)), rI=((-.5, -.75, .15), (.55, -.3, .4)), codo=(1., .1, -.6), sopla=True, ojo=.06)
def toca(per, idx=80): return caracol(lambda t: conch(per, t, .32, -.13, .935, .21), idx)
def grito(t, i, g=0): return dict(giro=g, incl=.06+.06*sin(6*t+i), boca=.35+.45*abs(sin(7*t+1.3*i)), ceja=-.9, sonrisa=-.4, mD=(-.22, -.40, 1.24+.10*sin(7*t+i)), rD=((0, -.6, .8), (0, -.8, -.5)), cab=(.1*sin(3*t+i), .04, 0))
AA = lambda i, x, y, g=0, **k: (ABA[i], poste_(lambda t, k=k: {**dict(pos=(x, y, 0), giro=g, ojo=par(t, i*.9+.4)), **{q: (v(t) if callable(v) else v) for q, v in k.items()}}))
class C1:   # Chispa rompe la nube y sale a la luz
    luz = (-.30, -.70, .60); T0 = .55
    def z(s, t): return -14+27*sm(.1, 1.5, t)-3*sm(1.5, 3.2, t)+.3*sin(2*t)
    def monta(s):
        m = mat('#ffffff'); s.n = N.mar(m, -60, 60, 8, 260, -4, 6, 5, crece=.004); s.zz = [(o.location.z, math.hypot(o.location.x, o.location.y-15.5)) for o in s.n]; s.sal = [(N.nube((0, 0, 0), 1, i, m), i) for i in range(34)]
        M = lambda t: chm((.5*sin(1.3*t), 15.5, s.z(t)), .55-.3*sm(1, 3, t), .85*(1-sm(.9, 2.2, t)), .08*sin(2*t), 4.2); Chispa(M, lambda t: dict(ojo=1.1*par(t, .2), aleta=.5*sin(5*t), cola=.5*sin(5*t)))
        loc = lambda t, p: (M(t)@np.r_[np.array(p, float), 1])[:3]; g = lambda t: .55-.3*sm(1, 3, t)
        guajolote(lambda t: loc(t, (0, -.62, .42)), g, LIC(abre=1, alza=.3), 1.3, alas=True); nina(lambda t: ALB(t, pos=loc(t, (0, -.25, .52)), giro=g(t), mD=(-.36, -.1, 1.), mI=(.36, -.1, 1.), sonrisa=1, viento=1.3, dv=(0, 1, 0))); bruno(lambda t: BR(t, pos=loc(t, (0, .12, .52)), giro=g(t), mD=(-.10, -.30, .98), mI=(.10, -.30, .98))); abuelo(lambda t: ABU(t, pos=loc(t, (0, .48, .38)), giro=g(t), mD=(-.4, -.1, 1.6), mI=(.4, -.1, 1.6)))
    def cuadro(s, t):
        a = max(0, t-s.T0); r = 30*a**.8
        for o, (z, d) in zip(s.n, s.zz): o.location.z = z+(3*math.exp(-((d-r)/5)**2) if a > 0 else 0)-6*math.exp(-(d/6)**2)*sm(.4, .7, t)
        for o, i in s.sal: R = random.Random(i); an = R.uniform(0, 6.28); v = R.uniform(.5, 1.3); d = 2.5+13*v*(1-math.exp(-1.5*a)); z = -5+(22*v*a-13*a*a); q = 2.6*R.uniform(.5, 1.1)*min(1, a*4)+.01; o.location = (d*cos(an), 15.5+d*sin(an)*.7, max(-9, z)); o.scale = (q, q, q*.9)
        k = sm(0, 3.4, t); return (0, -6+1.0*k, 4), (0, 15.5, 4.5+5*sm(.3, 1.5, t)), 52, .01*ruido(9*t)*(t < 1.4)
    def estilo(s, t): return {**TARDE, 'sol': SOLQ((-.30, 1, .42), 6.5), 'rayos': .3, 'niebla': (60, 400, .5)}
    def post(s, x, t, p): x = T.lineas(x, .5, .45, t, T.H('#fffbe8'), 60, .42, .7*sm(.5, .7, t)*(1-sm(1.4, 2.4, t))); k = 1-sm(0, .35, t); return x*(1-k)+np.array([1., .95, .82])*k
class C2:   # «es muchísimo»: poco a poco abre los dedos
    luz = (-.40, -.80, .30)
    def monta(s): N.mar(mat('#ffffff'), -40, 40, 8, 120, -4, 5, 5, crece=.01); k = lambda t: sm(.5, 1.5, t); bruno(lambda t: BR(t, '1002', pos=(0, .1, 0), giro=-.12, cab=(-.05, -.10+.14*k(t), 0), mD=tuple(V(-.075, -.30, .985)*(1-k(t))+V(-.21, -.32, .86)*k(t)), mI=tuple(V(.075, -.30, .985)*(1-k(t))+V(.21, -.32, .86)*k(t)), rD=((.15, -.1, 1), (0, 1, .1)), rI=((-.15, -.1, 1), (0, 1, .1)), codo=(1, .1, -.8), ojo=(.35+.95*k(t))*par(t, 2.2), ceja=.95, sonrisa=.45*k(t), viento=.7))
    def cuadro(s, t): k = sm(0, D_[2], t); return (-.05, -1.9+.35*k, .95), (.0, 0, .97), 50, 0
    def estilo(s, t): k = .55*math.exp(-1.6*t); return {**TARDE, 'sol': None, 'gan': 1.4+k, 'claro': '#fff6d8'}
class C3:   # por el hueco sube la gente de abajo, con sus faroles
    luz = (-.42, -.72, .55)
    def monta(s):
        N.cerro((0, 2.0, -.25), 6.5, 30, mat('#c79a86'), 8, cae=.4, mp=mat('#b8a878')); N.mar(mat('#ffffff'), -60, 60, 12, 160, -6, 6, 5, crece=.006); disco3((0, 1.6, .03), 1.75, (0, 0, 1), mat('#3a3a6a', luz=.5), 36, 30); R = random.Random(4)
        for i in range(18): a = i*2*pi/18; N.nube((2.0*cos(a), 1.6+1.5*sin(a), .0), R.uniform(.38, .62), i, mat('#ffffff'))
        for l in (-1, 1): obj('raiz', anillos(bez((l*.8, 1.6, -1), (l*.9, 1.4, .5), (l*1.6, 1.0, .7), (l*2.4, .6, 0), 16), np.linspace(.16, .06, 16), k=8), caras(16, 8), mat('#8a6a8a'), 46)
        def sube(i, x, y, t0): return lambda t: (lambda k, j: E0(t, pos=(x*(.45+.55*j), y+(1.6-y)*(1-j)*.8, -1.45*(1-k)), giro=-x*.25, paso=7*t+i if k < 1 or j < 1 else None, zanc=.10, cab=(.15*sin(t+i), .10, 0), ojo=.45+.5*sm(t0+.9, t0+1.4, t), ceja=.7, mI=(.24, -.30, 1.02), rI=((0, -.6, .3), (0, .3, 1))))(sm(t0, t0+.7, t), sm(t0+.4, t0+1.2, t))
        L = gente([(ABA[0], sube(0, -.25, .1, -.4)), (ABA[1], sube(1, .75, .5, .2)), (ABA[3], sube(2, -1.25, .8, .6)), (ABA[2], sube(3, 1.7, 1.0, 1.1)), (ABA[1], sube(4, .2, 1.5, 1.6))], 300); [linterna(p, 1, 66) for p in L[:4]]
    def cuadro(s, t): k = sm(0, 2.75, t); return (.2, -5.6+.6*k, 2.3), (.1, 1, .85), 46, 0
    def estilo(s, t): return {**TARDE, 'sol': None}
class PE(PD):
    oj = .32; emi = .42
    def h(s, t): return 22
class C4(PE):   # «¡entonces era cierto!»
    def gen(s): L = gente([(ABA[2], poste_(lambda t: {**grito(t, 0, -.25), **dict(pos=(0, .1, 0), boca=boca('1003', t), ojo=1.05*par(t, 1.4), cab=(-.1, .04+.05*sin(7*t)*hab('1003', t), 0))})), AA(1, .95, 1.1, -.3, ceja=-.5), AA(0, -.95, 1.3, .1, ceja=-.5), AA(3, 1.9, 2.2, -.3)]); linterna(L[1], 1, 66)
    def cam(s, t): return (-.08, -2.5+.06*t, 1.38), (.0, 0, 1.38), 50, 0
class C5(PE):   # «¿y estos quiénes son?»
    def gen(s): gente([(VEC[1], poste_(lambda t: dict(pos=(0, .1, 0), giro=.35, boca=boca('1004', t), ceja=-.5, ojo=1.05, sonrisa=-.2, cab=(.15, .02, .05), mI=(.34, -.34, 1.14), rI=((.6, -.7, .2), (0, .3, 1))))), VV(0, -1.0, 1.1, .3, ceja=.6), VV(4, .95, 1.4, .2, ceja=.6)])
    def cam(s, t): return (.08, -2.5, 1.40), (.0, 0, 1.40), 50, 0
class C6(PE):   # «los que vivimos debajo de su piso»
    def gen(s): gente([(ABA[2], poste_(lambda t: {**grito(t, 0, -.2), **dict(pos=(0, .1, 0), boca=boca('1005', t), ojo=1.05, mD=(-.10, -.34, .78+.05*sin(12*t)), rD=((0, -.2, -1), (0, -1, .1)))})), AA(3, -.9, 1.0, .1, ceja=-.7), AA(1, .95, 1.2, -.3, ceja=-.7)])
    def cam(s, t): return (-.05, -2.2, 1.40), (.0, 0, 1.40), 50, 0
class C7(PE):   # jalan en direcciones contrarias; la torre cruje
    oj = .8
    def gen(s):
        s.tir = lambda t: .5+.5*sin(4.2*t); L = []
        for l, W_ in ((-1, VEC), (1, ABA)):
            for i in range(3): L.append((W_[i], (lambda t, l=l, i=i: E0(t, pos=(l*(1.25+.85*i)+.13*sin(4.2*t), 1.0+.5*(i % 2)-.4*i, 0), giro=-l*pi/2, incl=-.30, ceja=-.9, boca=.3+.4*abs(sin(6*t+i)), mD=(-.08, -.42, .98), mI=(.08, -.46, 1.04), rD=((0, -1, .1), (0, .2, 1)), rI=((0, -1, .1), (0, .2, 1)), paso=.5, zanc=.16))))
        G_ = gente(L, 300)
        cuerda(lambda t: (-4.2, .7, 1.0), lambda t: (4.2, .7, 1.0), .045, 96, -.08); s.tt = [o for o in GR.get('fondo', []) if o.name.startswith('t')]; [cuerda(lambda t, l=l: (l*1.5+.13*sin(4.2*t), .95, 1.02), lambda t, l=l: s.b.pt(t, np.array([.30+.12*l]), np.array([-.20]))[0], .035, 97, .3) for l in (-1, 1)]
    def cam(s, t): g = .012*ruido(20*t); return (.0+g, -7.6+.4*sm(0, 3, t), 2.1+g), (.0, 4, 3.05), 58, .02*sin(4.2*t)
class C8(PE):   # «¡si la soltamos, no vuelve!»
    def gen(s): Gente(lambda t: EN(t, '1006', pos=(0, .1, 0), giro=.2, incl=.05, cab=(.05, .02+.05*sin(7*t), 0), ceja=-.5, ojo=1.1, sonrisa=-.3, mD=(-.30, -.30, 1.06), mI=(.30, -.30, 1.06), rD=((-.3, -.7, .5), (0, .6, .7)), rI=((.3, -.7, .5), (0, .6, .7))), 60, **ENG); gente([VV(3, -1.05, 1.3, .4, ceja=-.6), VV(2, 1.05, 1.5, -.1, ceja=-.6)])
    def cam(s, t): return (.05, -2.25, 1.38), (.0, 0, 1.38), 50, 0
class C9(PE):   # «¡eso no es volver, es no poder irse!»
    def gen(s): i = V_['1007'][1]+1.4; k = lambda t: sm(i, i+.3, t); nina(lambda t: ALB(t, '1007', pos=(0, .1, 0), giro=-.15, incl=.05, cab=(-.05, .06+.05*sin(8*t), 0), ceja=-.2+1.0*k(t), ojo=1.12*par(t, 2.6), sonrisa=-.5, viento=.5, mD=tuple(V(-.24, -.24, .78)*(1-k(t))+V(-.36, -.12, 1.10)*k(t)), rD=((-.5, -.4, .8), (0, .8, .4)), mI=(.24, -.24, .76), rI=((.4, -.7, .4), (0, .5, .8)))); gente([VV(5, -1.1, 1.5, .1, ceja=-.6, boca=lambda t: .4*abs(sin(6*t))), AA(0, 1.1, 1.4, -.2, ceja=-.6, boca=lambda t: .4*abs(sin(7*t)))])
    def cam(s, t): k = sm(0, D_[9], t); return (-.05, -2.4+.55*k, .95), (.0, 0, 1.02), 50, 0
TB = (0, 7.72, 6.24)
class TO(PE):
    """Bruno arriba de la torre, delante del reloj, con un caracol en cada mano"""
    dos = (1, 1)
    def pb(s, t): return BR(t, pos=TB, giro=0, cab=(0, -.10, 0), mD=(-.17, -.27, .67), mI=(.17, -.27, .67), viento=.6, **SOST)
    def gen(s): s.B_ = bruno(s.pb); [caracol(lambda t, l=l: cuna(s.B_, t, (l*.17, -.32, .72), (l*.95, -.2, .1), .21), 80+4*(l > 0)) for l, o in ((-1, s.dos[0]), (1, s.dos[1])) if o]; s.mas()
    def mas(s): pass
class C10(TO):   # Bruno subió a la torre: todos se callan
    def pb(s, t): q = TO.pb(s, t); k = sm(.2, 1.0, t); q.update(mD=(-.17-.12*k, -.27+.1*k, .67+.42*k), mI=(.17+.12*k, -.27+.1*k, .67+.42*k)); return q
    def mas(s): gente([(W_[i], (lambda t, x=x, y=y, j=j: (lambda k: E0(t, pos=(x, y, 0), giro=pi+(1-k)*(.9 if x < 0 else -.9), cab=(0, .30*k, 0), boca=0))(sm(.3+.12*j, .7+.12*j, t)))) for j, (W_, i, x, y) in enumerate(((VEC, 0, -2.1, 1.6), (VEC, 1, -1.25, .5), (VEC, 3, -.45, 1.4), (ABA, 0, .5, .7), (ABA, 1, 1.3, 1.5), (ABA, 3, 2.1, .6)))], 400)
    def cam(s, t): k = sm(.2, 2.8, t); return (.2, -6.6+1.2*k, 1.7+.5*k), (.0, 9, 4.5+.5*k), 60, 0
class C11(PE):   # «¡tócalo, Bruno! ¡Nos toca!»
    def gen(s): gente([(ABA[2], poste_(lambda t: dict(pos=(0, .1, 0), giro=-.1, cab=(0, .22, 0), boca=boca('1008', t), ceja=.6, ojo=1.1, mD=(-.13, -.34, 1.36), mI=(.13, -.34, 1.36), rD=((.3, -.2, 1), (1, 0, 0)), rI=((-.3, -.2, 1), (-1, 0, 0))))), AA(1, -.95, 1.1, .1, cab=(0, .25, 0), ceja=.6), AA(0, .95, 1.2, -.1, cab=(0, .25, 0), ceja=.6), AA(3, 1.8, 2.0, -.1, cab=(0, .25, 0))])
    def cam(s, t): return (.05, -2.5, 1.55), (.0, 0, 1.45), 50, 0
class C12(TO):   # mira a su gente, mira a Alba, mira al viejo
    def pb(s, t): a = sm(.6, .9, t); b = sm(1.6, 1.9, t); c = sm(2.6, 2.9, t); return {**TO.pb(s, t), **dict(cab=(-.45*a+.75*b-.30*c, -.16-.06*c, 0), mira=(-.3*a+.5*b-.2*c, .3), ceja=.75, sonrisa=-.1+.2*sm(3, 3.4, t), ojo=par(t, 1.4))}
    def cam(s, t): k = sm(0, 3.75, t); return (.05, 5.6+.35*k, 7.25), (.0, 7.7, 7.20), 50, 0
class C13(TO):   # «Alba. Toma.» Le lanza uno
    dos = (1, 0)
    def L(s): return D_[13]-.75
    def pb(s, t): L = s.L(); a = sm(L-.45, L-.12, t); b = sm(L-.12, L+.06, t); m = V(.17, -.27, .67)*(1-a)+V(.30, .12, .92)*a*(1-b)+V(.20, -.42, .96)*b; return {**TO.pb(s, t), **dict(boca=boca('1009', t), cab=(.05, -.18, 0), sonrisa=.35, ceja=.4, mI=tuple(m), incl=-.08*a+.20*b, ojo=par(t, 1))}
    def mas(s): 
        def M(t):
            L = s.L(); A = cuna(s.B_, min(t, L), tuple(V(*s.pb(min(t, L))['mI'])+V(0, -.05, .05)), (.95, -.2, .1), .21); a = max(0, t-L)
            if a > 0: A = A.copy(); A[:3, :3] = rotx(9*a)@A[:3, :3]; A[:3, 3] += V(-.25*a, -3.4*a, 1.4*a-3*a*a)
            return A
        caracol(M, 84)
    def cam(s, t): return (.35, 4.9, 6.9), (.0, 7.7, 7.10), 50, 0
class C14(PE):   # ella lo atrapa
    T0 = .75
    def ab(s, t): k = sm(.2, .6, t); j = sm(s.T0, s.T0+.2, t); return ALB(t, pos=(0, .1, .10*sin(pi*sm(.5, .95, t))), giro=.0, cab=(0, .30-.34*j, 0), ceja=.9, ojo=1.15, boca=.4*(1-j), sonrisa=.3+.6*j, mD=tuple(V(-.17, -.12, .60)*(1-k)+(V(-.12, -.24, 1.16)*(1-j)+V(-.09, -.25, .73)*j)*k), mI=tuple(V(.17, -.12, .60)*(1-k)+(V(.12, -.24, 1.16)*(1-j)+V(.09, -.25, .73)*j)*k), rD=((.2, -.5, .8), (-.6, .3, .6)), rI=((-.2, -.5, .8), (.6, .3, .6)), viento=.5)
    def gen(s): s.A_ = nina(lambda t: s.ab(t)); caracol(lambda t: (lambda C, a: np.vstack([np.c_[(rotx(-9*a)@C[:3, :3]), C[:3, 3]+V(.2*a, 2.4*a, 5.2*a-1.5*a*a)], [0, 0, 0, 1]]))(cuna(s.A_, t, tuple((V(*s.ab(t)['mD'])+V(*s.ab(t)['mI']))/2+V(-.02, -.03, .05)), (.92, -.2, .12), .22), max(0, s.T0-t)))
    def cam(s, t): return (.05, -2.5, .95), (.0, 0, 1.08), 50, 0
class C15(TO):   # «con la panza, ¿no?»
    dos = (1, 0)
    def pb(s, t): return BR(t, '1010', pos=TB, giro=.05, cab=(.05, -.10, .08), sonrisa=.6, ceja=.4, ojo=par(t, 1.2), viento=.6, mD=(-.17, -.27, .70), mI=(.05, -.22, .56), rD=SOST['rD'], rI=((-.8, -.3, .1), (0, -1, .1)))
    def cam(s, t): return (.05, 5.75, 7.12), (.0, 7.7, 7.12), 50, 0
class C16(PE):   # tocan los dos: ella
    oj = .32
    def gen(s): s.A_ = nina(lambda t: ALB(t, pos=(0, .1, 0), giro=.35, incl=-.05, cab=(0, .06, 0), ceja=.2, viento=.9, **SOPN(t))); toca(s.A_)
    def cam(s, t): return (.15, -2.1+.12*t, .95), (.05, 0, 1.0), 48, 0
    def post(s, x, t, p): return ondas(x, .62, .47, t, '#5cffd0')
class C17(TO):   # y él
    dos = (0, 0)
    def pb(s, t): return BR(t, pos=TB, giro=-.35, incl=-.05, cab=(0, .06, 0), ceja=.2, viento=.9, **SOPN(t))
    def mas(s): toca(s.B_)
    def cam(s, t): return (-.15, 5.65+.12*t, 7.15), (-.05, 7.7, 7.20), 48, 0
    def post(s, x, t, p): return ondas(x, .38, .47, t, '#ffd25e')
def ondas(x, cx, cy, t, col):
    """círculos de sonido"""
    h, w = x.shape[:2]; Y, X_ = np.mgrid[0:h, 0:w]; r = np.hypot((X_/w-cx)*w/h, Y/h-cy); m = np.zeros((h, w))
    for i in range(6): q = (t*.62+i/6*.75) % .75; m += np.exp(-((r-q-.06-.006*np.sin(8*np.arctan2(Y/h-cy, X_/w-cx)+9*t))/.0045)**2)*(1-q/.75)
    return x+(1-x)*np.clip(m, 0, 1)[..., None]*np.asarray(T.H(col))*.85
class C18(C10):   # las dos notas se acomodan: es la misma canción
    dos = (0, 0)
    def pb(s, t): return BR(t, pos=TB, giro=0, incl=-.05, cab=(0, .06, 0), viento=.9, **SOPN(t))
    def e_(s, t): return .42+.9*sm(.8, 2.6, t)
    def mas(s): toca(s.B_); s.A_ = nina(lambda t: ALB(t, pos=(-.55, -.6, 0), giro=pi-.5, incl=-.05, cab=(0, .22, 0), viento=.9, **SOPN(t))); toca(s.A_, 84); gente([(W_[i], (lambda t, x=x, y=y: E0(t, pos=(x, y, 0), giro=pi, cab=(0, .30, 0)))) for W_, i, x, y in ((VEC, 1, -2.0, 1.6), (VEC, 3, -1.2, 2.2), (ABA, 0, .7, 1.8), (ABA, 1, 1.6, 1.3), (ABA, 3, 2.3, 2.1))], 400)
    def cam(s, t): k = sm(0, 2.75, t); return (.1, -5.6-.4*k, 1.45), (.1, 9, 4.75), 62, 0
    def post(s, x, t, p): return ondas(ondas(x, .36, .84, t, '#5cffd0'), .5, .36, t+.3, '#ffd25e')
class C19(PE):   # la ballena abre el ojo
    def e_(s, t): return .5+1.0*sm(.9, 2.2, t)
    def monta(s): PE.monta(s); s.b.ojo = lambda t: (.10+.95*sm(.7, 1.2, t)*(1-.95*math.exp(-((t-1.75)/.07)**2)), .02+.05*sin(2*t), -.05)
    def cam(s, t): k = sm(0, 2.75, t); return (1.8, 18+4*k, 15), (1.4, 46, 21.0), 36, 0
    def post(s, x, t, p): return x*(1-sm(2.45, 2.75, t))
arranca(globals())
