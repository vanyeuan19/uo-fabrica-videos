"""Capítulo 6: El otro caracol"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.05, sonrisa=.1), **q})
def BR(t, k=None, **q): return E0(t, **{**dict(boca=boca(k, t) if k else 0, mD=(-.19, -.14, .52), mI=(.19, -.14, .52), viento=.05, sonrisa=.1), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
def bruno(pose, idx=300): return Gente(pose, idx, **BRU)
SOST = dict(mD=(-.10, -.25, .69), mI=(.10, -.25, .69), rD=((.2, -.7, .3), (0, .3, 1)), rI=((-.2, -.7, .3), (0, .3, 1)))   # caracol en las dos manos
def conC(b): return caracol(lambda t: cuna(b, t, (-.02, -.27, .74), (.95, -.2, .1), .24))
class TA:
    luz = (.50, -.72, .32); est = TAL
    def monta(s): taller(); s.gen()
    def estilo(s, t): return s.est
def bulto(f, idx=54):
    """trapo que tapa el caracol; f(t): 0 puesto, 1 quitado"""
    v, F = N.ico(3); v = v.copy(); v[:, 2] = np.maximum(v[:, 2], -.45); a = np.arctan2(v[:, 1], v[:, 0]); v *= (1+.07*np.sin(5*a)*(v[:, 2] < .3)[:])[:, None]
    def M(t): k = f(t); m = Mt((-.0-.55*k, .30-.10*k, .90+.55*sin(pi*min(k, .6)/1.2)*1.0-.25*max(0, k-.6)), 0, -.9*k); m[:3, :3] = m[:3, :3]@np.diag([.27-.13*k, .20-.08*k, .20+.07*k]); return m
    rig('trapo', v, F, mat('#c06a5a'), idx, M, True)
class C1(TA):   # un taller para juntar luz
    def gen(s): mesa((0, .35, 0), 1.7); lampara((.62, .35, .75)); bulto(lambda t: 0); s.b = bruno(lambda t: BR(t, pos=(.42, -.35, .0), giro=-.55, cab=(-.15, -.05, 0), mD=(-.34, -.16, .74), sonrisa=.3)); Persona('nina', lambda t: ALB(t, pos=(-.52, -.45, 0), giro=.5-.5*sin(.6*t), cab=(.45*sin(.7*t), .16, 0), ojo=1.08*par(t), ceja=.6), idx=200); guajolote((1.15, .3, 0), -.6, LIC(giro=lambda t: .4*sin(.9*t), sube=.15, ojo=.7), 1.05)
    def cuadro(s, t): k = sm(0, D_[1], t); return (.3-.3*k, -4.6+.7*k, 1.55), (.05, 0, 1.15), 48, 0
class C2(TA):   # destapa el bulto
    def gen(s): s.k = lambda t: sm(.5, 1.1, t); mesa((0, .35, 0), 1.7); lampara((.62, .45, .75)); bulto(s.k); caracol(lambda t: Mt((-.13, .33, .885), .25)@np.diag([.27, .27, .27, 1])); s.b = bruno(lambda t: BR(t, pos=(-.10, 1.05, .10), giro=.05, cab=(.05, -.22, 0), mD=tuple(V(-.12, -.42, .92)*(1-s.k(t))+V(-.46, -.42, .92)*s.k(t)), mI=(.24, -.40, .74), rD=((0, -.8, -.4), (-1, 0, 0)), ceja=.4))
    def cuadro(s, t): k = sm(0, 2, t); return (.05, -1.75+.2*k, 1.45), (.0, .35, .98), 48, 0
class C3(TA):   # «lo encontré en el pozo seco»
    def gen(s): s.b = bruno(lambda t: BR(t, '0602', pos=(0, .2, 0), giro=.15, cab=(-.05+.15*sm(1.8, 2.2, t), -.16*(1-sm(1.8, 2.3, t)), .05*sm(2, 2.4, t)), ceja=.3, sonrisa=.2, **SOST)); conC(s.b)
    def cuadro(s, t): k = sm(0, D_[3], t); return (.12, -2.1+.25*k, .98), (.0, 0, .96), 50, 0
class C4(TA):   # «¿y qué pasó?»
    def gen(s): Persona('nina', lambda t: ALB(t, '0603', pos=(0, .2, 0), giro=-.2, incl=.06, cab=(-.10, -.10, 0), ceja=.7, ojo=1.1*par(t, 1.4)), idx=200)
    def cuadro(s, t): return (-.12, -1.95, .98), (.0, 0, .98), 50, 0
class C5(C3):   # «se movió el techo»
    def gen(s): s.b = bruno(lambda t: BR(t, '0604', pos=(0, .2, 0), giro=.1, cab=(0, .24*sm(.2, .8, t), 0), mira=(0, -.3), ceja=.6, ojo=1.1*par(t, 2), **SOST)); conC(s.b)
    def cuadro(s, t): k = sm(0, D_[5], t); return (.05, -1.8, .82+.05*k), (.0, 0, 1.0+.05*k), 50, 0
REC = {**BAJO, 'sombra': '#7a5a6a', 'media': '#d8a070', 'claro': '#fff0c0', 'nieblac': '#c89a6a', 'cielo': [(-1, '#8a6a5a'), (.0, '#c89a6a'), (.3, '#8a705a'), (1, '#5a4a4a')], 'pal': {20: ('#5a4a50', '#8a7060', '#c8a078', '#705a58')}, 'gan': 1.6}
class C6:   # recuerdo: la nube se abre un segundo
    luz = (.10, -.45, .90)
    def ab(s, t): return sm(.5, 1.1, t)*(1-sm(3.0, 3.55, t))
    def monta(s):
        valle(); s.te = tapa(17, 70, -12, 130, 9, 4); s.z = [(o.location.x, o.location.y) for o in s.te]; lluvia(((-3, -2.2, 0), (3, 7, 4.5)), 130, 9, .28, .004); disco3((0, 14, 26), 9, (0, 0, -1), mat('#fff0b0', luz=1.8), 71)
        gente([(ABA[i % 4], (lambda t, x=x, y=y, g=g, i=i: (lambda k: E0(t, pos=(x, y, 0), giro=g, cab=(0, .28*k, 0), mD=tuple(V(-.24, -.10, .78)*(1-k)+V(-.36, -.42, 1.22)*k), mI=tuple(V(.24, -.10, .78)*(1-k)+V(.36, -.42, 1.22)*k), rD=((-.2, -.7, .6), (0, .6, .8)) if k > .3 else ((0, -.25, -1), (-1, 0, 0)), rI=((.2, -.7, .6), (0, .6, .8)) if k > .3 else ((0, -.25, -1), (1, 0, 0)), sonrisa=.7*k, ojo=1.1))(sm(1.0+.15*i, 1.5+.15*i, t)*(1-sm(3.3, 3.8, t))))) for i, (x, y, g) in enumerate(((-1.0, 4.2, .4), (.95, 4.6, -.4), (-.1, 6.2, 0), (-1.5, 7.8, .3), (1.5, 7.4, -.3)))], 400)
        s.b = bruno(lambda t: BR(t, pos=(.05, 2.3, 0), giro=.1, cab=(0, .28*sm(.6, 1.2, t), 0), ojo=1.1, sonrisa=.6*s.ab(t), **SOST), 800); conC(s.b)
    def cuadro(s, t):
        k = s.ab(t)
        for o, (x, y) in zip(s.te, s.z): d = V(x, y-14); r = np.linalg.norm(d)+1e-6; e = 8.5*k*math.exp(-(r/10)**2)*1.6; o.location.x, o.location.y = x+d[0]/r*e, y+d[1]/r*e
        return (.0, -2.4+.35*t, .75), (0, 6, 2.3), 56, 0
    def estilo(s, t): k = s.ab(t); return {**mezcla({**REC, 'gan': 1.0}, REC, k), 'brillos': [((0, 5, 2), (3.6, 6.5, 6), '#ffe08a', .75*k)]}
    def post(s, x, t, p): k = s.ab(t); return hoyo(haz(x, .5, .20, .95, .05+.30*k, .10+.50*k, '#ffe08a', .62*k), .5, .20, .05+.33*k, .02+.10*k, '#fff6cc', k)
class C7(C3):   # «desde entonces soplo todas las noches»
    def gen(s): s.b = bruno(lambda t: BR(t, '0605', pos=(0, .2, 0), giro=.2, cab=(.05, -.10-.12*sm(2, 2.6, t), 0), ceja=.6, sonrisa=.0, **SOST)); conC(s.b)
    def cuadro(s, t): k = sm(0, D_[7], t); return (.10, -2.3+.35*k, .95), (.0, 0, .95), 48, 0
class C8(TA):   # «eras tú»
    def gen(s): s.k = lambda t: sm(.55, .75, t); Persona('nina', lambda t: ALB(t, '0606', pos=(-.05, .2-.10*s.k(t), 0), giro=-.25, incl=.10*s.k(t), cab=(-.05, -.08, 0), ceja=-.9*s.k(t), sonrisa=-.5, ojo=1.08*par(t, 1), mD=tuple(V(-.17, -.12, .60)*(1-s.k(t))+V(-.12, -.42, .82)*s.k(t)), rD=((.1, -1, .1), (-.3, 0, 1)) if t > .6 else ((0, -.25, -1), (-1, 0, 0)), mI=(.18, .02, .56)), idx=200)
    def cuadro(s, t): return (-.15, -2.2, .98), (.0, 0, .92), 50, .0
class C9(TA):   # «¿cuánto llevan?»
    def gen(s): s.b = bruno(lambda t: BR(t, '0607', pos=(0, .2, 0), giro=.2, cab=(.05, -.05, 0), ceja=.35, sonrisa=-.1, ojo=par(t, .9), **SOST)); conC(s.b)
    def cuadro(s, t): return (.1, -2.0, .98), (.0, 0, .98), 48, 0
class C10(C8):   # «¡dos días!»
    def gen(s): Persona('nina', lambda t: ALB(t, '0608', pos=(-.05, .1, .03*abs(sin(9*t))*(t < .8)), giro=-.2, incl=.10, cab=(-.05, -.04, 0), ceja=-1, sonrisa=-.6, ojo=1.12, mD=(-.34, -.16, .98), mI=(.34, -.16, .98), rD=((-.3, -.4, .8), (0, .8, .4)), rI=((.3, -.4, .8), (0, .8, .4))), idx=200)
    def cuadro(s, t): return (-.1, -1.95, .98), (.0, 0, 1.0), 50, 0
class C11:   # él no dice nada: mira su valle
    luz = (.40, -.55, .35); est = {**BAJO, 'niebla': (10, 70, .72)}
    def monta(s):
        valle(calle=2.6); TE = tapa(17, 70, -12, 130, 9, 4); lluvia(((-4, .6, 0), (4, 9, 6)), 340, 9, .30, .006); w = mat('#4a4450'); [caja('jambag', (l*1.15, -.55, 1.5), (.5, .2, 3.4), w, 90) for l in (-1, 1)]; caja('dintelg', (0, -.55, 2.35), (3, .2, .6), w, 90); caja('umbral', (0, -.7, .01), (3, .8, .06), mat('#5a5058'), 91)
        s.b = bruno(lambda t: BR(t, pos=(.0, -.75, .04), giro=pi-.12, cab=(.10, .02, 0), mD=(-.10, -.25, .60), mI=(.10, -.25, .60)))
    def cuadro(s, t): k = sm(0, 2.75, t); return (.1, -3.7+.45*k, 1.12), (0, 2, 1.05), 44, 0
    def estilo(s, t): return s.est
class C12(TA):   # «…dos días»
    def gen(s): Persona('nina', lambda t: ALB(t, '0609', pos=(-.05, .15, 0), giro=-.2+.1*sm(.5, 1, t), cab=(-.12, -.05-.18*sm(1.8, 2.3, t), 0), ceja=-.8+1.7*sm(.3, .9, t), sonrisa=-.1, ojo=(1.1-.3*sm(1.8, 2.3, t))*par(t, 1.9), mira=(0, .4*sm(1.8, 2.3, t))), idx=200)
    def cuadro(s, t): k = sm(0, D_[12], t); return (-.05, -1.95+.35*k, .98), (.0, 0, .99), 48, 0
class C13(TA):   # el suelo tiembla
    T0 = .35
    def gen(s): Persona('nina', lambda t: ALB(t, pos=(-.40, .2, 0), giro=.3, cab=(-.2+.2*sm(.7, 1, t), .32*sm(.6, 1, t), 0), mira=(0, -.3), ceja=.9, ojo=1.12, mD=(-.30, -.16, .72), mI=(.30, -.16, .72)), idx=200); s.b = bruno(lambda t: BR(t, pos=(.42, .25, 0), giro=-.3, cab=(.2-.2*sm(.7, 1, t), .32*sm(.6, 1, t), 0), ceja=.9, ojo=1.12, mira=(0, -.3), **SOST)); conC(s.b); s.o = [(o, tuple(o.location)) for n in ('fondo',) for o in GR.get(n, [])]
    def cuadro(s, t): g = .035*ruido(26*t)*sm(s.T0, s.T0+.2, t); return (.02+g*.6, -3.2, 1.10+g), (.02, 0, 1.15+g), 46, .012*ruido(21*t, 3)*sm(s.T0, s.T0+.2, t)
    def estilo(s, t): return {**TAL, 'gan': 1.5-.25*abs(ruido(17*t))*sm(s.T0, s.T0+.2, t)}
class C14:   # la ballena pasa bajo la nube y enseña el otro costado
    luz = (-.25, -.80, .30)
    def monta(s):
        valle(calle=3.2, charcos=False); s.te = tapa(66, 340, -40, 520, 26, 5); lluvia(((-7, -5, 0), (7, 9, 12)), 260, 11, .5, .008); f = lambda x, t: AR([-50+15*t-x+60, 100+.0*x, 38+1.6*sin(.7*t)-.0016*(x-50)**2])
        s.b = ballena_b(f, bordado_valle(1), rollo=lambda t: -1.0, aleta=lambda t: (-.25+.14*sin(1.5*t), .25), cola=lambda t: .2*sin(1.6*t)); bruno(lambda t: BR(t, pos=(.42, .6, 0), giro=pi, cab=(0, .42, 0))); Persona('nina', lambda t: ALB(t, pos=(-.42, .6, 0), giro=pi, cab=(0, .42, 0), viento=.4), idx=200)
    def cuadro(s, t): ola(s.b.m, 1.3, .85+.12*sin(2*t)); ola(s.b.ma, 5, .5); k = sm(0, 4.2, t); return (.0, -4.2+.5*k, .55), (0, 20, 7.2), 58, 0
    def estilo(s, t): c = s.b.cur(50, t); return {**BAJO, 'niebla': (30, 420, .55), 'gan': 1.35, 'emk': 1.25, 'brillos': [((c[0], c[1]-8, c[2]), (52, 20, 18), '#35d8d8', .40)]}
class FUERA:
    luz = (.45, -.75, .25); est = {**BAJO, 'niebla': (9, 60, .7)}
    def monta(s): valle(); tapa(17, 70, -12, 130, 9, 4); lluvia(((-3, -2.2, 0), (3, 7, 4.5)), 220, 9, .28, .004); s.gen()
    def estilo(s, t): return {**s.est, 'brillos': [((0, -.2, 2.2), (2.2, 2, 1.6), '#35d8d8', .35)]}
class C15(FUERA):   # «es mi pueblo»
    def gen(s): s.b = bruno(lambda t: BR(t, '0610', pos=(0, .2, 0), giro=.15, cab=(.05+.1*sm(1.5, 2, t), .22-.22*sm(1.4, 1.9, t), 0), mira=(0, -.4*(1-sm(1.4, 1.9, t))), ceja=.9, ojo=1.15*par(t, 2), sonrisa=-.05))
    def cuadro(s, t): k = sm(0, D_[15], t); return (.08, -1.95+.2*k, .90), (.0, 0, 1.0), 50, 0
class C16(FUERA):   # «antes también venía con ustedes»
    def gen(s): Persona('nina', lambda t: ALB(t, '0611', pos=(0, .2, 0), giro=-.2, cab=(-.05, .10-.14*sm(.6, 1.2, t), 0), ceja=.6, sonrisa=.2, viento=.4, ojo=par(t, 1.2)), idx=200)
    def cuadro(s, t): k = sm(0, D_[16], t); return (-.08, -2.1+.25*k, .95), (.0, 0, .97), 48, 0
class C17(FUERA):   # «¿y por qué dejó de venir?»
    def gen(s): s.b = bruno(lambda t: BR(t, '0612', pos=(0, .2, 0), giro=.2, cab=(.05, -.05, .06), ceja=.8, sonrisa=-.2, ojo=1.05*par(t, 2)))
    def cuadro(s, t): k = sm(0, D_[17], t); return (.05, -1.85+.15*k, .95), (.0, 0, .98), 48, 0
class C18:   # el niño de nube, subiendo con un caracol
    luz = (-.45, -.55, .7)
    def monta(s):
        R = random.Random(12); m = mat('#ffffff'); [N.nube((R.uniform(-11, 11), R.uniform(6, 26), R.uniform(-6, 8)), R.uniform(1.4, 3.6), i, m) for i in range(30)]; [N.nube((-3.2+.75*i, 2.4+.2*(i % 2), -1.45+.50*i), (.85, .8, .55), i, m) for i in range(9)]
        s.b = fantasma(lambda t: E0(t, pos=(-1.1+.62*t, 2.2, .45+.42*t+.03*abs(sin(6.2*t))), giro=pi/2-.35, mD=(-.13, -.13, .60), mI=(.15, -.12, .62), rD=((.5, -.6, -.2), (-.8, 0, .2)), paso=6.2*t, zanc=.10), 300, nino=1, corte='corto', sombrero=FAN); conchita(s.b, lambda t: cuna(s.b, t, (-.13, -.20, .66), (.25, -.95, .1), .30))
    def cuadro(s, t): return (-.1, -2.2, 1.3+.2*t), (-.2, 2, 1.45+.2*t), 40, 0
    def estilo(s, t): return {**NUBE, 'gan': 1.22+1.6*math.exp(-7*t)}
class C19(FUERA):   # «creo que sé quién sabe»
    def gen(s): Persona('nina', lambda t: ALB(t, '0613', pos=(0, .2, 0), giro=.05, cab=(.12*(1-sm(.3, .8, t)), -.06, 0), ceja=-.35, sonrisa=-.1, viento=.5, ojo=(.92)*par(t, 1.6)), idx=200)
    def cuadro(s, t): k = sm(0, D_[19], t); return (.0, -1.9+.55*k, .98), (.0, 0, 1.02), 46, 0
arranca(globals())
