"""Capítulo 9: Amarrada"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2), **q})
def ABU(t, k=None, **q): return C0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, .06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2, mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), ceja=.4), **q})
def BR(t, k=None, **q): return E0(t, **{**dict(boca=boca(k, t) if k else 0, mD=(-.19, -.14, .52), mI=(.19, -.14, .52), viento=.1, sonrisa=.1), **q})
def EN(t, k=None, **q): return E0(t, **{**dict(giro=0, mD=(-.12, -.22, .98), mI=(.12, -.22, .98), rD=((.9, -.3, .1), (0, -.6, .8)), rI=((-.9, -.3, .1), (0, -.6, .8)), ceja=-.1, sonrisa=.1, boca=boca(k, t) if k else 0, cab=(.0, .02+.04*sin(6*t)*(hab(k, t) if k else 0), 0)), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
bruno = lambda pose, idx=300: Gente(pose, idx, **BRU); abuelo = lambda pose, idx=100: Persona('abuelo', pose, idx=idx); nina = lambda pose: Persona('nina', pose, idx=200)
SOLQ = lambda d=(-.28, 1, .52), r=5.5: dict(dir=d, r=r, c=('#fffdf0', '#ffe9a0', '#ffc060'), halo=.6, k=1.2)
class C1:   # la ballena sale entre las nubes, enredada
    luz = (-.30, -.60, .70)
    def monta(s):
        mirador(False, False); m = mat('#ffffff'); s.n = N.mar(m, -90, 90, 26, 300, -10, 10, 5, crece=.003); f = lambda x, t: AR([34-x+3*sin(.8*t)-6*sin(2.2*t)*math.exp(-((x-90)/40)**2), 74, 15-24*(1-sm(0, 2.6, t))+2.2*sin(.05*x+3*t)-.004*(x-40)**2]); s.b = red_ballena(ballena(f, aleta=lambda t: (-.35+.35*sin(5*t), .2), cola=lambda t: .4*sin(4*t), ojo=lambda t: (1, .1, .2)))
        H_ = [(VEC[i], (lambda t, x=x, y=y, i=i: (lambda p: E0(t, pos=(x, y-.18*p, .05), giro=pi+.1*(i % 3-1), incl=-.22-.10*p, mD=(-.10, -.40, .98), mI=(.10, -.44, 1.06), rD=((0, -1, .2), (0, .2, 1)), rI=((0, -1, .2), (0, .2, 1)), paso=.6, zanc=.14, cab=(0, .15, 0)))(.5+.5*sin(3.2*t+.4*i)))) for i, (x, y) in enumerate(((-1.35, .3), (-.75, -.9), (.0, .4), (.6, -.8), (1.35, .3), (1.8, -1.1)))]; L = gente(H_, 300)
        for i, p in enumerate(L): cuerda(lambda t, p=p: (p.P(t), p.W((0, -.42, 1.02)))[1], lambda t, i=i: s.b.pt(t, np.array([.24+.10*i]), np.array([-.10+.02*(i % 3)]))[0], .035, 96, .4)
    def cuadro(s, t): ola(s.b.m, 1.3, 1.0+.2*sin(9*t)); ola(s.b.ma, 5, .8); g = .02*ruido(8*t); k = sm(0, 4, t); return (.1+g, -6.0+.4*k, 1.7+g), (.0, 20, 5.4), 50, .02*sin(1.5*t)
    def estilo(s, t): k = sm(0, 2.8, t); return {**mezcla({a: b for a, b in ALBA.items() if a != 'cirros'}, TARDE, .85*k), 'sol': SOLQ((-.18, 1, -.02+.36*k), 8), 'rayos': .25, 'emk': 1.}
def lona(): pass
class PD:
    """la plaza de día, con la ballena atada detrás de la torre"""
    luz = (-.42, -.72, .55); hora = 12; emi = .8; oj = .55; net = True; fd = (-.28, 1, .52)
    def h(s, t): return s.hora
    def e_(s, t): return s.emi
    def monta(s):
        plaza(hora=s.h, luces=None); f = lambda x, t: AR([26-x, 48-.05*x, 19.5+.35*sin(.9*t)-.0016*(x-45)**2]); s.b = ballena(f, aleta=lambda t: (-.55+.04*sin(1.2*t), .2), cola=lambda t: -.2+.08*sin(1.3*t), ojo=lambda t: (s.oj*(1-.95*math.exp(-((t-1.6)/.09)**2)), 0, -.12)); s.b.ke = 1.2; red_ballena(s.b, r=.17)
        for i, (u, q) in enumerate(((.20, -.20), (.30, -.24), (.42, -.22), (.52, -.20), (.36, -.12))): cuerda(lambda t, i=i: (-.9+.45*i, 9.0, 8.7), lambda t, u=u, q=q: s.b.pt(t, np.array([u]), np.array([q]))[0], .075, 96, .15)
        s.gen()
    def gen(s): pass
    def cuadro(s, t): ola(s.b.m, 1.3, s.e_(t)); ola(s.b.ma, 5, s.e_(t)*.7); return s.cam(t)
    def estilo(s, t): return {**TARDE, 'sol': SOLQ(s.fd)}
VV = lambda i, x, y, g=0, **k: (VEC[i], poste_(lambda t, k=k: {**dict(pos=(x, y, 0), giro=g, ojo=par(t, i*.7), cab=(0, .02+.02*sin(1.3*t+i), .03*sin(.9*t+i))), **{q: (v(t) if callable(v) else v) for q, v in k.items()}}))
class C2(PD):   # «¡con cuidado!»
    def gen(s): Gente(lambda t: EN(t, '0902', pos=(0, .1, 0), giro=.1*sin(2.1*t), cab=(.15*sin(2.6*t), .02+.04*sin(6*t), 0), ceja=.6*sin(2.6*t), ojo=1.05*par(t, 1.7), mD=(-.40, -.20, 1.18+.10*sin(5*t)), mI=(.40, -.20, 1.18-.10*sin(5*t)), rD=((-.4, -.4, .8), (0, .8, .4)), rI=((.4, -.4, .8), (0, .8, .4))), 60, **ENG); gente([VV(1, -1.5, 2.4, -.8, incl=-.2, mD=(-.10, -.40, 1.0), mI=(.10, -.44, 1.06)), VV(3, 1.5, 2.6, .8, incl=-.2, mD=(-.10, -.40, 1.0), mI=(.10, -.44, 1.06))])
    def cam(s, t): k = sm(0, D_[2], t); return (-.05, -2.6+.25*k, 1.35), (.0, 0, 1.34), 50, 0
class C3(PD):   # atada a la torre del reloj; el sol se queda quieto
    def cam(s, t): k = sm(0, 2.75, t); return (.6-.6*k, -11.5+.8*k, 3.0), (.4, 9, 8.2), 58, 0
    def gen(s): gente([VV(i, x, y, pi, mD=(-.30, -.12, 1.62), mI=(.30, -.12, 1.62), rD=((0, -.1, 1), (0, .9, 0)), rI=((0, -.1, 1), (0, .9, 0)), cab=(0, .15, 0)) for i, (x, y) in enumerate(((-2.4, 1.2), (-1.2, .4), (.2, 1.0), (1.4, .3), (2.6, 1.2)))])
class C4(PD):   # «¡tenemos sol!»
    def gen(s):
        br = lambda f: (lambda t: .10*abs(sin(8*t+f))); up = dict(mD=(-.34, -.12, 1.62), mI=(.34, -.12, 1.62), rD=((0, -.1, 1), (0, .9, 0)), rI=((0, -.1, 1), (0, .9, 0)), sonrisa=1.)
        gente([(VEC[1], poste_(lambda t: {**up, **dict(pos=(0, .1, br(0)(t)), giro=.05, boca=boca('0903', t), ojo=1.1, ceja=.8)}))]+[(VEC[i], poste_(lambda t, x=x, y=y, i=i: {**up, **dict(pos=(x, y, br(i)(t)), giro=-.1*x, boca=.6, ojo=.08 if (t+i*.4) % 1.6 < .9 else 1)})) for i, x, y in ((0, -.95, 1.2), (2, .95, 1.1), (4, -1.7, 2.2), (5, 1.7, 2.1))]); petalos(140, ((-3, -1.2, 0), (3, 4, 4.5)), 1.2, .045)
    def cam(s, t): return (.0, -2.9+.1*t, 1.35), (.0, 0, 1.42), 52, .02*sin(4*t)
class C5(PD):   # pasan las horas y el sol no se mueve
    def h(s, t): return 12+10*sm(.3, 3.1, t)
    def e_(s, t): return .8-.25*sm(.5, 3.2, t)
    def cam(s, t): k = sm(0, 3.5, t); return (0, -3.2+1.0*k, 4.4), (.35, 9.2, 8.3), 56, 0
    def monta(s): PD.monta(s); s.nb = [N.nube((-60+9*i, 80, 44+3*(i % 3)), (6, 4, 2.6), i, mat('#ffffff')) for i in range(14)]
    def cuadro(s, t): 
        for i, o in enumerate(s.nb): o.location.x = (-60+9*i+34*sm(.3, 3.1, t)*2+63) % 126-63
        return PD.cuadro(s, t)
class C6:   # las flores se doblan
    luz = (-.42, -.72, .55)
    def monta(s):
        caja('muro', (0, 1.2, 1.0), (8, .3, 3.4), mat('#e8a070'), 31); caja('repisa', (0, .55, .42), (3.4, .6, .10), mat('#a34a7a'), 38); k = lambda t: sm(.2, 2.2, t)
        for i, (x, c, h) in enumerate(((-.85, '#ff5fa2', .75), (-.28, '#ffd25e', .92), (.32, '#ff7a3a', .82), (.88, '#c86ae0', .70))):
            torno('maceta', [(.12, 0), (.17, .22), (.19, .22), (.19, .27), (.14, .27), (.01, .25)], (x, .5, .47), mat(('#4aa3b8', '#c4246f', '#4aa3b8', '#c4246f')[i]), 18, 40)
            def ta(t, x=x, h=h, i=i): q = k(t)*(1.0-.08*i); l = (-1)**i; u = np.linspace(0, 1, 14); a = q*2.35*u**1.3; d = np.stack([l*np.sin(a), -.35*np.sin(a), np.cos(a)], -1); return V(x, .5, .72)+np.cumsum(d, 0)*h/14*(1-.12*q), np.linspace(.022, .014, 14)
            tubo('tallof', ta, mat('#4fa070'), 8, 41, 'personas')
            def mf(t, ta=ta): P_ = ta(t)[0]; z = nm_(P_[-1]-P_[-2]); X = nm_(np.cross((0, 1, 0), z)); M = np.eye(4); M[:3, 0], M[:3, 1], M[:3, 2] = X, np.cross(z, X), z; e = 1-.22*k(t); M[:3, :3] *= e; M[:3, 3] = P_[-1]; return M
            for j in range(9): a = j*2*pi/9; v, F = N.ico(2); v = v*V(.105, .055, .022)+V(.10, 0, .02); v = v@AR3(a).T; rig('petal', v, F, mat(c), 42+(j % 2), mf, True)
            v, F = N.ico(2); rig('centro', v*V(.065, .065, .045)+V(0, 0, .03), F, mat('#7a3a2a'), 44, mf, True)
    def cuadro(s, t): k = sm(0, 2.5, t); return (.1, -3.1+.2*k, 1.25), (.0, .5, .98), 46, 0
    def estilo(s, t): return {**TARDE, 'sol': None}
class C7(PD):   # «¿y cómo se apaga?»
    oj = .35; emi = .55
    def h(s, t): return 22
    def gen(s): gente([(VEC[0], poste_(lambda t: dict(pos=(-.05, .1, 0), giro=.3, boca=boca('0904', t), cab=(.05, -.05, .06), ojo=.45*par(t, 1.2), ceja=.5, sonrisa=-.15, mD=(-.17, -.33, 1.53), rD=((1, -.15, .1), (0, -.2, 1)), codo=(1.3, 0, -.3)))), (VEC[3], poste_(lambda t: dict(pos=(-1.0, 1.4, 0), giro=.2, cab=(0, -.28+.1*sin(t), .10), ojo=.05, boca=.15, sonrisa=0))), (VEC[4], poste_(lambda t: dict(pos=(1.05, 1.5, 0), giro=-.3, cab=(0, -.05, -.12), ojo=.3, boca=.5*sm(.4, .9, t)*(1-sm(1.6, 2, t)), mI=(.05, -.36, 1.28), sonrisa=-.1)))])
    def cam(s, t): return (.05, -2.6+.05*t, 1.42), (.0, 0, 1.40), 48, 0
class C8(PD):   # «mañana… mañana lo ajusto»
    oj = .30; emi = .5
    def h(s, t): return 22
    def gen(s): Gente(lambda t: EN(t, '0905', pos=(0, .1, 0), giro=.15, cab=(.05+.30*sm(1.7, 2.2, t), -.22*(1-sm(.7, 1.1, t))-.04, 0), ceja=.7, sonrisa=-.2, ojo=(.85)*par(t, 1.4), mira=(.4*sm(1.7, 2.2, t), 0), mD=(-.08, -.30, 1.04), rD=((.8, -.4, .3), (0, .2, 1)), mI=(.16, -.24, .95)), 60, **ENG)
    def cam(s, t): k = sm(0, D_[8], t); return (.05, -2.4+.35*k, 1.38), (.0, 0, 1.37), 48, 0
class C9(PD):   # un bordado se apaga; luego otro
    oj = .28
    def e_(s, t): return .75*(1-.55*sm(.6, .9, t))*(1-.75*sm(1.6, 1.9, t))*(1+.25*sin(40*t)*(.55 < t < .95 or 1.55 < t < 1.95))+.02
    def cam(s, t): k = sm(0, 2.75, t); return (1.5, 13+2*k, 11), (1.2, 46, 21.5), 40, 0
class CV:
    luz = (.45, -.70, .30); br = [((0, 20, 8), (26, 26, 14), '#2a8af0', .35), ((0, 5, 1), (14, 14, 5), '#7fd8ff', .22)]
    def monta(s): cueva(.9); s.gen()
    def cuadro(s, t): return s.cam(t)
    def estilo(s, t): return {**CUE, 'brillos': s.br}
    def ch(s, M, po): return Chispa(M, po)
class C10(CV):   # Chispa llama a su mamá; nadie contesta
    def gen(s): c = lambda t: (.3 < t < 1.0)*1+(1.9 < t < 2.5)*1; s.ch(lambda t: chm((.1, 5.0, 1.6+.08*sin(1.6*t)), -.25+.2*sm(2.6, 3.1, t), .40-.65*sm(2.6, 3.1, t), .04*sin(2*t), 1.35), lambda t: dict(ojo=(1.05-.35*sm(2.6, 3.1, t))*par(t, 1), aleta=-.15+.15*c(t)*sin(14*t), cola=.12*sin(2*t), mira=(0, .5-1.1*sm(2.6, 3.1, t))))
    def cam(s, t): k = sm(0, 3.2, t); return (-.1, -3.6-.8*k, 1.3), (.0, 4, 2.2), 50, 0
class C11(CV):   # «vamos por ella»
    def gen(s): nina(lambda t: ALB(t, '0906', pos=(0, .1, 0), giro=.1, cab=(.0, -.02, 0), ceja=-.8, sonrisa=-.2, mD=(-.17, -.20, .66), mI=(.17, -.20, .66), viento=.3))
    def cam(s, t): k = sm(0, D_[11], t); return (.0, -2.1+.4*k, .96), (.0, 0, .99), 48, 0
class C12(CV):   # «no tenemos barco»
    def gen(s): bruno(lambda t: BR(t, '0907', pos=(0, .1, 0), giro=-.2, cab=(-.05, -.02, .06), ceja=.8, sonrisa=-.1, ojo=1.08*par(t, 2), mD=(-.34, -.20, .78), mI=(.34, -.20, .78), rD=((-.8, -.4, .3), (0, .2, 1)), rI=((.8, -.4, .3), (0, .2, 1))))
    def cam(s, t): return (-.05, -2.1, .92), (.0, 0, .90), 50, 0
class C13(CV):   # agacha la cabeza y los mira de reojo
    def gen(s): k = lambda t: sm(.3, .9, t); s.ch(lambda t: chm((.15, 3.8, 1.25-.38*k(t)), -.42, -.18*k(t), .08*k(t), 1.4), lambda t: dict(ojo=(1-.12*k(t))*par(t, .55), mira=(1.4*k(t)*(1 if t < 1.6 else 1), -.1), aleta=-.3+.1*sin(3*t), cola=.45*sin(5*t)))
    def cam(s, t): return (.1, -2.3+.1*t, 1.0), (.05, 3, 1.08), 48, 0
class C14(CV):   # «yo a mi edad no me subo a…»
    luz = (.35, -.9, .08)
    def gen(s): abuelo(lambda t: ABU(t, '0908', pos=(0, .2, 0), giro=-.05, cab=(.12*sin(3.4*t), .10, 0), ceja=-.4, sonrisa=-.2, mD=(-.30, -.36, 1.16), mI=(.30, -.36, 1.16), rD=((0, -.4, 1), (0, -1, -.3)), rI=((0, -.4, 1), (0, -1, -.3)), ojo=par(t, 1.4)))
    def cam(s, t): return (.0, -2.5, 1.40), (.0, 0, 1.38), 46, 0
class VUE:
    """los cuatro encima de Chispa"""
    luz = (.35, -.90, .22); e = 1.8
    def M(s, t): return chm((.15*sin(2.3*t), 0, 1.2+.18*sin(3.1*t)), .10*sin(1.7*t)+s.g, .12+.06*sin(3*t), .10*sin(2.1*t), s.e)
    g = .80
    def monta(s):
        m = mat('#ffffff'); R = random.Random(8); s.L = [(N.nube((0, 0, 0), R.uniform(1.4, 4.0), i, m), R.choice((-1, 1))*R.uniform(4.5, 15), R.uniform(0, 60), R.uniform(-9, 10)) for i in range(60)]; s.c = Chispa(s.M, lambda t: dict(ojo=1.1*par(t, .7), aleta=.45*sin(7*t), cola=.5*sin(7*t-1)))
        loc = lambda t, p: (s.M(t)@np.r_[np.array(p, float), 1])[:3]; g = lambda t: math.atan2(s.M(t)[1, 0], s.M(t)[0, 0]); z = .555
        guajolote(lambda t: loc(t, (0, -.74, .36)), g, LIC(abre=1, alza=lambda t: .20+.05*sin(6*t), ojo=.5, alto=.05, sube=.1, patas=.03), .95, alas=True)
        nina(lambda t: ALB(t, '0909x' if 0 else None, pos=loc(t, (0, -.32, z-.12)), giro=g(t), incl=.12, cab=(0, -.05, 0), sonrisa=1, boca=.6, ceja=.7, ojo=1.1, mD=(-.36, -.10, .95+.05*sin(9*t)), mI=(.36, -.10, .95-.05*sin(9*t)), viento=1.5, dv=(.1, 1, .1)))
        bruno(lambda t: BR(t, pos=loc(t, (0, .12, z-.13)), giro=g(t), incl=.10, cab=(0, .04, 0), sonrisa=1, boca=.7, ojo=1.15, ceja=.8, mD=(-.22, -.24, .70), mI=(.22, -.24, .70), viento=1.3, dv=(.1, 1, .1)))
        abuelo(lambda t: ABU(t, s.kv, pos=loc(t, (0, .56, z-.34)), giro=g(t), incl=.05, cab=(0, .12, 0), sonrisa=0, ojo=s.oa(t), ceja=1, mD=(-.40, -.16, 1.62), mI=(.40, -.16, 1.62), rD=((-.2, -.2, 1), (0, .9, .1)), rI=((.2, -.2, 1), (0, .9, .1)), viento=1.5, dv=(.1, 1, .1))); s.mas()
    kv = None
    def oa(s, t): return 1.2
    def mas(s): pass
    def cuadro(s, t):
        for o, x, y, z in s.L: o.location = (x, (y+34*t) % 60-10, z)
        return s.cam(t)
class C15(VUE):   # «¡aaaaay!»
    kv = '0909'
    def cam(s, t): g = .03*ruido(12*t); return (.45+g, -7.0+.5*t, 2.7+g), (.40, 0, 2.25), 48, .05*sin(3*t)
    def estilo(s, t): return {**CUE, 'gan': 1.7, 'niebla': (10, 50, .75), 'nieblac': '#3a6ad0', 'cielo': [(-1, '#1c3a9a'), (0, '#3a6ad0'), (1, '#2a4ab0')], 'pal': {20: ('#2a3a9a', '#4a70d0', '#a0c8ff', '#3450b0')}}
    def post(s, x, t, p): return T.lineas(x, .5, .45, t, T.H('#dff4ff'), 70, .40, .7)
class C16(VUE):   # el Licenciado, con las alas abiertas, feliz; arriba se ve la luz
    g = .55; oa = lambda s, t: .06
    def cam(s, t): k = sm(0, 3.2, t); return (-.3+.3*k, -4.9-1.0*k, 2.9-.5*k), (-.1+.15*k, 0, 2.30), 48, .05*sin(2*t)
    def estilo(s, t): k = sm(.8, 3.0, t); A = {**CUE, 'gan': 1.7, 'niebla': (10, 50, .75), 'nieblac': '#3a6ad0', 'cielo': [(-1, '#1c3a9a'), (0, '#3a6ad0'), (1, '#2a4ab0')], 'pal': {20: ('#2a3a9a', '#4a70d0', '#a0c8ff', '#3450b0')}}; B = {**A, 'gan': 1.5, 'nieblac': '#ffd9a0', 'claro': '#fff0d0', 'media': '#ffc8a0', 'sombra': '#a07ac0', 'cielo': [(-1, '#ffc890'), (0, '#ffd9a0'), (1, '#fff0c8')], 'pal': {20: ('#d090b0', '#ffc090', '#fff0d0', '#f0a090')}}; return mezcla(A, B, k)
    def post(s, x, t, p): x = T.lineas(x, .5, .45, t, T.H('#fff6e0'), 60, .42, .55); k = sm(2.5, 3.2, t); return x*(1-k)+np.array([1., .95, .82])*k
arranca(globals())
