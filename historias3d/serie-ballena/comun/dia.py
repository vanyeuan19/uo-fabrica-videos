"""plaza de día con la ballena atada, y poses de siempre; se incluye con: from dia import *"""
from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2), **q})
def ABU(t, k=None, **q): return C0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, .06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2, mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), ceja=.4), **q})
def BR(t, k=None, **q): return E0(t, **{**dict(boca=boca(k, t) if k else 0, mD=(-.19, -.14, .52), mI=(.19, -.14, .52), viento=.1, sonrisa=.1), **q})
def EN(t, k=None, **q): return E0(t, **{**dict(giro=0, mD=(-.12, -.22, .98), mI=(.12, -.22, .98), rD=((.9, -.3, .1), (0, -.6, .8)), rI=((-.9, -.3, .1), (0, -.6, .8)), ceja=-.1, sonrisa=.1, boca=boca(k, t) if k else 0, cab=(.0, .02+.04*sin(6*t)*(hab(k, t) if k else 0), 0)), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
bruno = lambda pose, idx=300: Gente(pose, idx, **BRU); abuelo = lambda pose, idx=100: Persona('abuelo', pose, idx=idx); nina = lambda pose: Persona('nina', pose, idx=200)
SOLQ = lambda d=(-.28, 1, .52), r=5.5: dict(dir=d, r=r, c=('#fffdf0', '#ffe9a0', '#ffc060'), halo=.6, k=1.2)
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
