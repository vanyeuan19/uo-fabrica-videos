"""Capítulo 5: El pueblo de abajo"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2), **q})
def BR(t, k=None, **q): return E0(t, **{**dict(boca=boca(k, t) if k else 0, mD=(-.19, -.14, .52), mI=(.24, -.22, .74), rI=((0, -.5, .3), (0, .3, 1)), viento=.1, sonrisa=.1), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
def bruno(pose, idx=300, luz=True): b = Gente(pose, idx, **BRU); luz and linterna(b, 1); return b
TECHO = lambda: tapa(17, 70, -12, 130, 9, 4)
class CAL:
    """en la calle; el farol de Bruno pinta la luz cálida"""
    luz = (.55, -.70, .30); est = {**BAJO, 'niebla': (9, 60, .70)}; far = (.5, -.3, .7); fk = .55; caja_ = ((-3, -2.2, 0), (3, 7, 4.5)); nll = 240
    def monta(s): valle(); TECHO(); lluvia(s.caja_, s.nll, 9, .28, .004); s.gen()
    def estilo(s, t): return {**s.est, 'brillos': [(s.far, (1.5, 1.5, 1.4), '#ffb84a', s.fk)]} if s.far else s.est
class C1(CAL):   # debajo de las nubes
    far = None; luz = (.35, -.60, .55); est = {**BAJO, 'niebla': (14, 120, .72)}; caja_ = ((-7, -6, 0), (7, 10, 9)); nll = 420
    def gen(s): guajolote(lambda t: (2.2-1.0*t*.55, 7+1.5*t, 7.6-.62*t), pi-.5, LIC(abre=1, alza=lambda t: .24+.05*sin(3*t), patas=.115, rueda=lambda t: .12*sin(1.4*t)), 1.15, alas=True); Persona('nina', lambda t: ALB(t, pos=(2.2-.55*t, 7+1.5*t, 7.6-.62*t-1.10), giro=pi-.5, mD=(-.225, -.05, 1.12), mI=(.225, -.05, 1.12), paso=3*t, zanc=.05, viento=.7), idx=200)
    def cuadro(s, t): k = sm(0, D_[1], t); return (0, -10.5+1.6*k, 5.6-1.0*k), (.2, 10, 4.2-.4*k), 48, 0
class C2(CAL):   # cae en un carro de hongos
    far = (1.9, .9, .8); fk = .5; T0 = .62
    def gen(s):
        carro((.1, .2, 0), .12); a = lambda t: max(0, t-s.T0); y = lambda t: .30+2.8*max(0, 1-t/s.T0)+.10*math.exp(-5*a(t))*abs(sin(14*a(t)))*(t > s.T0)
        Persona('nina', lambda t: ALB(t, pos=(-.05, .2, y(t)+.10), giro=.1, cab=(.1*sin(5*a(t)), -.1+.2*golpe(t, s.T0, 1, 4), 0), mD=(-.30, -.12, .92-.12*sm(1, 1.4, t)), mI=(.30, -.12, .92-.12*sm(1, 1.4, t)), ceja=.9, ojo=1.1*par(t), boca=.8*(t < s.T0+.2), sonrisa=0, viento=1.2-1.*sm(.7, 1.2, t), dv=(.1, .1, 1)), idx=200)
        guajolote(lambda t: (-1.55, -.15, 2.6*max(0, 1-t/1.35)), .5, LIC(giro=lambda t: .4*sm(1.6, 1.9, t), abre=lambda t: 1-sm(1.4, 1.7, t), alza=.3, ojo=.6, alto=lambda t: .04*sm(1.8, 2, t)), 1.0, alas=True); R = random.Random(2); G_ = [(R.uniform(0, 6.28), R.uniform(.6, 1.6), R.uniform(2.0, 3.6)) for _ in range(16)]
        for i, (g, v, w) in enumerate(G_): q = G.torno_v([(.03, -.02), (.12, -.04), (.13, 0), (.11, .055), (.06, .09), (.006, .10)], 12); G.malla('hvuela', q, caras(6, 12), None, mat(('#d8e4e0', '#c8c0dc', '#e8d8c0')[i % 3]), 47, lambda t, g=g, v=v, w=w: Mt((.1+v*cos(g)*a(t), .2+.6*v*sin(g)*a(t), (.75+w*a(t)-3.6*a(t)**2) if a(t) > 0 and .75+w*a(t)-3.6*a(t)**2 > .02 else (-3 if a(t) == 0 else .02)), 0, 5*min(a(t), .9), 0))
    def cuadro(s, t): g = golpe(t, s.T0, .08, 5); return (-.25, -4.9, 1.45+g), (-.25, 0, .95+g), 44, 0
class C3(CAL):   # «Te caíste del techo»
    far = (.35, -.45, .72)
    def gen(s): s.b = bruno(lambda t: BR(t, '0502', pos=(0, .2, 0), giro=.05, cab=(0, -.02, .06*sm(.2, .5, t)), mI=(.25, -.26, .66+.12*sm(0, .5, t)), ceja=.15))
    def cuadro(s, t): k = sm(0, D_[3], t); return (.10, -2.25+.2*k, .92), (.05, 0, .96), 50, 0
class C4(CAL):   # «¿Cuál techo?»
    far = (.75, -.55, .75); fk = .7
    def gen(s): carro((.1, .2, 0), .12); Persona('nina', lambda t: ALB(t, '0503', pos=(-.05, .2, .40), giro=.25, cab=(.15, -.14, .10*sm(.2, .5, t)), ceja=.7, ojo=1.05*par(t, 1), mD=(-.24, -.24, .82), mI=(.24, -.24, .82), sonrisa=0), idx=200); G.malla('hsomb', G.torno_v([(.03, -.02), (.12, -.04), (.13, 0), (.11, .055), (.06, .09), (.006, .10)], 14), caras(6, 14), None, mat('#e8d8c0'), 47, lambda t: Mt((-.02, .16, 1.70), 0, .16))
    def cuadro(s, t): k = sm(0, D_[4], t); return (.25, -2.6+.2*k, 1.30), (.0, 0, 1.24), 48, 0
class C5(CAL):   # él apunta a las nubes
    far = (.45, .2, .75); est = {**BAJO, 'niebla': (12, 90, .62)}; caja_ = ((-3, -2.2, 0), (3, 7, 7))
    def gen(s): s.b = bruno(lambda t: BR(t, pos=(0, .6, 0), giro=-.25, cab=(-.1, .28*sm(.2, .7, t), 0), mD=(-.19-.05*sm(.2, .6, t), -.14, .52+.66*sm(.2, .6, t)), rD=((0, -.1, 1), (0, .9, .1)) if t > .4 else ((0, -.25, -1), (-1, 0, 0))))
    def cuadro(s, t): k = sm(.6, 1.7, t); return (.5, -2.6, .55), (.0, .6+2*k, 1.0+1.25*k), 60, 0
class C6(C4):   # «eso es… el piso»
    def gen(s): carro((.1, .2, 0), .12); Persona('nina', lambda t: ALB(t, '0504', pos=(-.05, .2, .40), giro=.15, cab=(.10-.1*sm(1.6, 2, t), .22*(1-sm(1.7, 2.1, t)), 0), mira=(0, -.4*(1-sm(1.7, 2.1, t))), ceja=.7, ojo=1.1*par(t, 1), mD=(-.24, -.24, .82), mI=(.24, -.24, .82), sonrisa=0), idx=200)
    def cuadro(s, t): k = sm(0, D_[6], t); return (.12, -2.45+.4*k, 1.22), (-.03, 0, 1.26), 48, 0
class C7(CAL):   # se miran: los dos creen que el otro está loco
    far = (.05, -.2, .75)
    def gen(s): Persona('nina', lambda t: ALB(t, pos=(-.62, 0, 0), giro=pi/2-.35, cab=(.15, -.02, -.10*sm(.6, .9, t)), ceja=-.3, ojo=.8, sonrisa=-.1), idx=200); s.b = bruno(lambda t: BR(t, pos=(.62, 0, 0), giro=-pi/2+.35, cab=(-.15, 0, .10*sm(.6, .9, t)), ceja=-.3, ojo=.8, mI=(.12, -.24, .72), sonrisa=-.1)); guajolote(lambda t: (0, 1.0, 0), 0, LIC(giro=lambda t: -.8*sm(.4, .6, t)+1.6*sm(1.2, 1.4, t), ojo=.55), 1.1)
    def cuadro(s, t): return (0, -3.5+.08*t, 1.0), (0, 0, .78), 42, 0
class C8(C3):   # «Soy Bruno. ¿Y tu guajolote?»
    def gen(s): s.b = bruno(lambda t: BR(t, '0505', pos=(0, .2, 0), giro=-.1, cab=(-.35*sm(1.0, 1.4, t), -.02-.10*sm(1., 1.4, t), 0), ceja=.35, sonrisa=.4, mD=(-.19-.05*sm(.1, .4, t), -.14-.1*sm(.1, .4, t), .52+.26*sm(.1, .4, t)*(1-sm(1., 1.3, t)))))
    def cuadro(s, t): return (-.12, -2.15, .92), (.0, 0, .95), 50, 0
class C9(CAL):   # «Es licenciado»
    far = (.9, -.4, .7); fk = .6
    def gen(s): Persona('nina', lambda t: ALB(t, '0506', pos=(-.30, .1, 0), giro=.25, cab=(.05, -.05, 0), ceja=.1, sonrisa=.45, mI=(.34, -.16, .72), rI=((.7, -.6, .2), (0, .3, 1))), idx=200); guajolote((.52, .1, 0), -.15, LIC(giro=lambda t: .1*sin(t), alto=lambda t: .06*sm(.3, .7, t), sube=.08, ojo=.5), 1.12)
    def cuadro(s, t): k = sm(0, D_[9], t); return (.12, -3.0+.15*k, .95), (.12, 0, .82), 44, 0
class C10(CAL):   # «Mucho gusto»: se saludan
    far = (-.2, -.3, .75)
    def gen(s): s.r = lambda t: sm(.15, .5, t)*(1-sm(1.1, 1.5, t)); s.b = bruno(lambda t: BR(t, '0507', pos=(-.62, 0, 0), giro=pi/2-.25, incl=.30*s.r(t), cab=(0, -.15*s.r(t), 0), mI=(.25, -.22, .72), mD=(-.10, -.18, .62), sonrisa=.4)); guajolote((.62, .05, 0), -pi/2+.35, LIC(giro=0, cuerpo=lambda t: .30*sm(1.0, 1.35, t)*(1-sm(1.8, 2.2, t)), sube=lambda t: -.25*sm(1.0, 1.35, t)*(1-sm(1.8, 2.2, t)), ojo=lambda t: .55-.3*sm(1.0, 1.2, t)), 1.15)
    def cuadro(s, t): return (0, -3.3, .95), (0, 0, .70), 42, 0
class C11(CAL):   # caminan; la gente se asoma, callada
    far = None
    def y(s, t): return 6.2-.85*t
    def gen(s):
        w = lambda t: 5.2*t; Persona('nina', lambda t: ALB(t, '0508', pos=(-.42, s.y(t), 0), giro=.05, cab=(.5*sin(.8*t)+.25, .02, 0), paso=w(t), zanc=.12, mD=(-.18, -.08-.08*sin(w(t)), .60), mI=(.18, -.08+.08*sin(w(t)), .60), sonrisa=.3), idx=200); s.b = bruno(lambda t: BR(t, '0509', pos=(.42, s.y(t)+.1, 0), giro=-.05, cab=(-.35*sm(D_[11]-1.6, D_[11]-1.2, t), 0, 0), paso=w(t)+1, zanc=.12, mD=(-.19, -.10+.08*sin(w(t)), .53), ceja=.6*sm(D_[11]-1.6, D_[11]-1.2, t))); guajolote(lambda t: (-1.15, s.y(t)+.5, 0), .05, LIC(giro=lambda t: .5*sin(1.3*t), paso=lambda t: 9*t, ojo=.7), 1.)
        gente([(ABA[i % 4], (lambda t, x=x, y=y, l=l, i=i: E0(t, pos=(x, y, 0), giro=l*pi/2*.7, cab=(-l*.3*sin(.4*t+i)*0-l*.25, 0, 0), sonrisa=-.1, ojo=par(t, i, 3.3)))) for i, (x, y, l) in enumerate(((-2.0, 8.6, 1), (2.05, 7.6, -1), (-2.1, 11.4, 1), (2.1, 10.8, -1)))], 400)
    def cuadro(s, t): y = s.y(t); return (.0, y-3.7, 1.15), (0, y, .82), 44, 0
    def estilo(s, t): return {**s.est, 'brillos': [((.68, s.y(t)-.1, .6), (1.5, 1.5, 1.4), '#ffb84a', .55)]}
class C12(C7):   # Alba se ríe. Bruno no
    def gen(s): Persona('nina', lambda t: ALB(t, pos=(-.40, 0, .015*abs(sin(16*t))*(t < 1.1)), giro=.45, cab=(.1, .10*(1-sm(1.0, 1.4, t)), .05*sin(12*t)*(t < 1.1)), sonrisa=1-.9*sm(1.0, 1.4, t), boca=.7*(1-sm(.9, 1.2, t)), ojo=.10+.95*sm(1.0, 1.3, t), ceja=.2+.5*sm(1., 1.4, t), mD=(-.10, -.20, .66)), idx=200); s.b = bruno(lambda t: BR(t, pos=(.42, .05, 0), giro=-.45, cab=(-.1, 0, .06), sonrisa=0, ceja=.5))
    def cuadro(s, t): return (0, -2.7+.08*t, .98), (0, 0, .88), 46, 0
class SOM(CAL):   # la sombra de Alba
    luz = (.55, -.62, .32); far = (.35, .3, .45); fk = .75
    def gen(s): s.p = (0, 0, 0); s.alza = lambda t: sm(1.3, 1.7, t); sombra(lambda t: s.p, 1.9, (-.30, -1)); Persona('nina', s.pn, idx=200); s.b = bruno(s.pb)
    def pn(s, t): return ALB(t, pos=s.p, giro=.2, cab=(.35, -.05-.25*sm(1.6, 2.1, t), 0), ceja=.5, sonrisa=.1)
    def pb(s, t): return BR(t, '0510', pos=(.55, 1.0, 0), giro=-.35, cab=(-.15, -.28, 0), mI=(-.05, -.30, .80), ceja=.5)
class C13(SOM):   # «¿y eso qué es?»
    def cuadro(s, t): k = sm(0, D_[13], t); return (.75-.3*k, -3.3, 2.5), (.12, -.30, .40), 46, 0
class C14(CAL):   # «Es mi sombra.» «¿Muerde?»
    far = (.45, -.2, .75)
    def gen(s): i = V_['0512'][1]; sombra(lambda t: (-.42, 0, 0), 1.5, (-.55, -.5)); Persona('nina', lambda t: ALB(t, '0511', pos=(-.42, 0, 0), giro=.55, cab=(.05, -.08, 0), ceja=.3, sonrisa=.3+.3*sm(i+.7, i+1, t)), idx=200); s.b = bruno(lambda t: BR(t, '0512', pos=(.45+.10*sm(i-.3, i-.1, t), .1, 0), giro=-.60, cab=(-.10, -.32+.26*sm(i-.1, i+.2, t), 0), ceja=.8, ojo=1.1*par(t), sonrisa=0, mD=(-.14, -.22, .66)))
    def cuadro(s, t): return (.02, -3.05+.05*t, 1.05), (.02, 0, .76), 48, 0
def pared(): caja('escuela', (0, 2.0, 1.8), (9, .2, 4.4), mat('#a8b0ac'), 38); caja('zoclo', (0, 1.88, .25), (9, .06, .6), mat('#5a7088'), 39); [caja('grieta', (x, 1.885, z), (.02, .02, h), mat('#7a8488'), 39, 0) for x, z, h in ((-1.9, 1.6, .7), (2.0, 2.3, .5), (1.7, 1.0, .4))]; circulo((0, 1.88, 1.78), .95); caja('piso', (0, 0, -.30), (20, 14, .5), mat('#5a6e6c'), 33); [hongo((x, 1.55, -.05), e, c) for x, e, c in ((-1.7, 1.1, '#d8e4e0'), (-1.45, .7, '#c8c0dc'), (1.6, .9, '#e8d8c0'), (1.9, 1.2, '#d8e4e0'))]
class PAR(CAL):
    luz = (.45, -.75, .25); caja_ = ((-2.5, -2, 0), (2.5, 1.7, 4)); nll = 120; est = {**BAJO, 'niebla': (12, 60, .3)}; far = (.5, .3, .9); fk = .55
    def monta(s): pared(); lluvia(s.caja_, s.nll, 9, .26, .004); s.gen()
class C15(PAR):   # «un farol tan grande que alcanzaba para todos»
    def gen(s): k = lambda t: sm(.1, .8, t); s.b = bruno(lambda t: BR(t, '0513', pos=(.60, .85, 0), giro=-.35+2.4*(1-sm(.7, 1.2, t)), cab=(-.12, .05, .03*sin(2*t)*hab('0513', t)), mI=(.24, -.22, .74+.22*k(t)), ceja=.3+.3*sm(5, 5.4, t), sonrisa=.25-.3*sm(5, 5.4, t))); Persona('nina', lambda t: ALB(t, pos=(-.62, .75, 0), giro=pi-.55, cab=(-.1, .12, 0)), idx=200)
    def cuadro(s, t): k = sm(0, D_[15], t); return (.0, -4.2+1.5*k, 1.15), (0, 1, 1.35-.10*k), 44, 0
class C16(PAR):   # mira el círculo, mira la nube: «yo le creo»
    def gen(s): Persona('nina', lambda t: ALB(t, '0514', pos=(-.18, .75, 0), giro=.25, cab=(.4*(1-sm(.7, 1.1, t))+.1, .30*sm(.1, .5, t)*(1-sm(1.0, 1.4, t))-.10*sm(1., 1.4, t), 0), mira=(0, -.4*(1-sm(1., 1.4, t))), ceja=.7, sonrisa=.05, ojo=1.05*par(t, 1.9)), idx=200)
    def cuadro(s, t): k = sm(0, D_[16], t); return (.10, -1.7+.25*k, .98), (.05, 1, 1.15), 48, 0
class C17(PAR):   # «¿Tú lo has visto?»
    def gen(s): s.b = bruno(lambda t: BR(t, '0515', pos=(.12, .75, 0), giro=-.3, cab=(-.15, -.02, .05), ceja=.9, ojo=1.15*par(t, 2), sonrisa=0, mI=(.24, -.24, .80)))
    def cuadro(s, t): return (-.05, -1.45, .98), (.0, 1, 1.12), 48, 0
class C18(C16):   # «todos los días»
    def gen(s): Persona('nina', lambda t: ALB(t, '0516', pos=(-.05, .75, 0), giro=.12, cab=(.10-.2*sm(1.6, 2.2, t), -.16-.10*sm(1.7, 2.3, t), 0), ceja=.9, sonrisa=-.1, ojo=(1-.35*sm(1.7, 2.2, t))*par(t, 1.7)), idx=200)
    def cuadro(s, t): k = sm(0, D_[18], t); return (.0, -1.2-1.7*k, .98+.15*k), (.0, 1, 1.13+.15*k), 48, 0
arranca(globals())
