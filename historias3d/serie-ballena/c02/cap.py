"""Capítulo 2: La red de Doña Engracia"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
PLZ = {**CALLE, 'niebla': (16, 70, .45)}
def h_(k): return lambda t: hab(k, t)
VV = lambda i, x, y, g=0, **k: (VEC[i], poste_(lambda t, k=k: {**dict(pos=(x, y, 0), giro=g, mI=(.20, -.24, .92), rI=((-.2, -.8, 0), (0, .2, 1)), ojo=par(t, i*.7), cab=(0, .02+.02*sin(1.3*t+i), .03*sin(.9*t+i))), **{q: (v(t) if callable(v) else v) for q, v in k.items()}}))
def coro_(cara=0, far=True):
    """los vecinos detrás, con farolitos"""
    L = gente([VV(0, -1.9, 2.3, .15), VV(1, -1.05, 2.75, .05), VV(2, .05, 2.9, 0), VV(3, 1.1, 2.7, -.05), VV(4, 1.95, 2.3, -.15), VV(5, -2.7, 1.6, .4)]); far and [linterna(L[i], 1, 66) for i in (0, 2, 3, 5)]; return L
def red(p=(0, 4.2, 0), r=1.9, h=1.15):
    """montón de red con anclas"""
    x, y, z = p; H = lambda a, b: h*max(0, 1-(a*a+b*b)/r**2)**.7*(1+.16*sin(5*a+2)*cos(4*b)); u = np.linspace(-r, r, 26)
    for q in np.linspace(-r*.94, r*.94, 19):
        for e in (0, 1):
            m = math.sqrt(max(.02, r*r-q*q)); w = np.linspace(-m, m, 26); P_ = AR([(x+(q if e else s_), y+(s_ if e else q), z+H(q, s_)+.02) for s_ in w]); obj('red', anillos(P_, np.full(26, .019), k=6), caras(26, 6), mat('#e8c98a'), 44+e)
    for a, b, g in ((-1.75, -1.0, .5), (1.7, -1.1, -.6), (.1, -1.75, .1)):
        ax = lambda u_: V(x+a+u_*sin(g), y+b, z+.05); obj('ancla', anillos(np.linspace(V(x+a, y+b, .1), V(x+a+.5*sin(g), y+b+.1, 1.05), 6), .055, k=10), caras(6, 10), mat('#6a6a8a'), 46); obj('ancla', anillos(bez(V(x+a-.38, y+b-.1, .42), V(x+a-.2, y+b, -.08), V(x+a+.2, y+b, -.08), V(x+a+.38, y+b-.1, .42), 12), np.interp(np.linspace(0, 1, 12), [0, .15, .85, 1], [.015, .06, .06, .015]), k=8), caras(12, 8), mat('#6a6a8a'), 46); obj('ancla', anillos(np.linspace(V(x+a+.25*sin(g)-.22, y+b, .82), V(x+a+.25*sin(g)+.22, y+b, .82), 5), .04, k=8), caras(5, 8), mat('#6a6a8a'), 46)
class PZ:
    """base de la plaza: coro atrás, casting en e(ngracia), c(hente), n(iña)"""
    luz = (-.45, -.80, .32); est = PLZ; cam = ((0, -4, 1.4), (0, 0, 1.2), 50); cam2 = None; dur = 3; red_ = False; co = True; e = c = n = None
    def monta(s):
        plaza(); s.co and coro_(); s.red_ and red()
        if s.e: s.E = Gente(s.e, 50, **ENG)
        if s.c: s.C = Persona('abuelo', s.c, idx=100)
        if s.n: s.N = Persona('nina', s.n, idx=200)
        s.mas()
    def mas(s): pass
    cuadro = Q.cuadro
    def estilo(s, t): return s.est
def EN(t, k=None, **q): return E0(t, **{**dict(giro=0, mD=(-.12, -.22, .98), mI=(.12, -.22, .98), rD=((.9, -.3, .1), (0, -.6, .8)), rI=((-.9, -.3, .1), (0, -.6, .8)), ceja=-.1, sonrisa=.1, boca=boca(k, t) if k else 0, cab=(.0, .02+.04*sin(6*t)*(hab(k, t) if k else 0), 0)), **q})
def A2(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.08, 0), boca=boca(k, t) if k else 0, viento=.35, sonrisa=.1), **q})
def C2_(t, k=None, **q): return C0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, .04, 0), mD=(-.30, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), boca=boca(k, t) if k else 0, viento=.3, sonrisa=.3), **q})
class C1(PZ):   # el reloj: las once
    co = False
    def cuadro(s, t): k = sm(0, D_[1], t); return (0, -3.5+1.2*k, 4.6), (0, 9.2, 7.5), 62, .01*ruido(t)
class C2(PZ):   # la plaza a oscuras
    e = lambda s, t: EN(t, pos=(-.55, 1.0, .0)); c = lambda s, t: C2_(t, pos=(1.0, .7, 0), giro=-.35, cab=(-.3, .05, 0)); n = lambda s, t: A2(t, pos=(1.75, .4, 0), giro=-.4, cab=(-.35, -.12, 0))
    def cuadro(s, t): k = sm(0, 2.8, t); return (0, -7.2+.8*k, 5.0-2.6*k), (0, 5, 4.3-1.6*k), 36, 0
class C3(PZ):   # «no se ve ni la nariz»
    cam = ((-.12, -2.35, 1.42), (0, 0, 1.38), 50); cam2 = ((-.08, -2.05, 1.42), (0, 0, 1.40), 50)
    def e(s, t): k = sm(3.0, 3.3, t); return EN(t, '0202', mI=(.12+.16*k, -.22+.02*k, .98+.28*k), rI=((.3, -.4, .9), (-.6, -.6, 0)) if k > .5 else ((-.9, -.3, .1), (0, -.6, .8)), mira=(.5*sin(1.6*t), 0), ceja=-.15+.5*k, cab=(.25*sin(1.4*t), .02+.04*sin(6*t)*hab('0202', t), 0))
class C4(PZ):   # «es ballena, no empleada»
    cam = ((.10, -3.0, 1.15), (.02, 0, 1.18), 50); cam2 = ((.06, -2.75, 1.15), (.02, 0, 1.18), 50)
    def c(s, t): k = sm(1.6, 1.9, t); return C2_(t, '0203', pos=(.32, .05, 0), giro=-.35, cab=(-.10, .03+.03*sin(6*t)*hab('0203', t), .06*k), mD=(-.28, -.22, .95+.20*k), rD=((-.7, -.6, .3), (0, .2, 1)), sonrisa=.55, ceja=.5*k)
    def n(s, t): return A2(t, pos=(-.36, -.05, 0), giro=.3, cab=(.25, -.16, 0), sonrisa=.6*sm(1.8, 2.2, t)+.1, ceja=.3)
class C5(PZ):   # «ese es el problema»
    cam = ((.15, -2.6, 1.30), (0, 0, 1.30), 50); cam2 = ((.12, -2.25, 1.32), (0, 0, 1.34), 50)
    def e(s, t): h = hab('0204', t); b = abs(sin(3.1*t))*h; return EN(t, '0204', mD=(-.26-.04*b, -.24, 1.02+.14*b), mI=(.26+.04*b, -.24, 1.02+.14*b), rD=((-.3, -.7, .5), (0, .3, 1)), rI=((.3, -.7, .5), (0, .3, 1)), ceja=-.5, incl=.05*b, codo=(1, .2, -.4))
class C6(PZ):   # quita la lona
    red_ = True; co = False; T0 = .85
    def e(s, t): k = sm(s.T0-.25, s.T0+.25, t); return EN(t, pos=(-1.02, 2.2, 0), giro=2.3-1.3*k, mD=(-.10-.2*k, -.30, .75+.45*k), mI=(.10, -.30, .75+.35*k), incl=.16*(1-k)-.10*k, ceja=-.4)
    def mas(s):
        gente([VV(1, -3.0, 5.4, .8), VV(2, 2.5, 5.6, -.5), VV(3, 3.2, 4.7, -.8), VV(0, 2.9, 3.4, -1.1)]); r, h = 2.1, 1.45; u = np.linspace(-1, 1, 26)
        def lona(t):
            k = max(0, t-s.T0); q = min(1, k/.42); X, Y = np.meshgrid(u*r, u*r, indexing='ij'); R_ = np.sqrt(X**2+Y**2)/r; z = h*np.clip(1-np.minimum(R_, 1)**2.2, 0, 1)**.8+.05+.05*np.sin(7*X)*np.sin(6*Y+1); X2 = X-7.5*q**1.6*(.35+.65*(X+r)/(2*r))-1.4*q; Z2 = z*(1-.5*q)+1.9*np.sin(pi*q)*(.4+.6*(X+r)/(2*r))+.28*np.sin(5*Y-16*t)*q; return np.stack([X2, Y+4.2-1.2*q, np.maximum(Z2, .03)], -1).reshape(-1, 3)
        din('lona', lona, mat('#4a7ab0'), [(i*26+j, (i+1)*26+j, (i+1)*26+j+1, i*26+j+1) for i in range(25) for j in range(25)], 48)
    def cuadro(s, t): g = golpe(t, s.T0+.1, .02, 4); k = sm(0, 2, t); return (.3, -3.6+.4*k, 2.0+g), (-.1, 4, 1.25+g), 40, 0
    def post(s, x, t, p): return T.lineas(x, .5, .62, t, T.H('#ffe9c8'), 50, .42, .45*sm(.95, 1.05, t)*(1-sm(1.3, 1.8, t)))
class C7(PZ):   # «la amarramos a la torre»
    red_ = True; co = False; cam = ((.28, -1.7, 1.38), (-.05, 1.0, 1.40), 44); cam2 = ((.20, -1.35, 1.38), (-.05, 1.0, 1.42), 44); luz = (.45, -.80, .32)
    def e(s, t): h = hab('0205', t); a = sm(1.0, 1.3, t)*(1-sm(2.2, 2.5, t)); b = sm(2.6, 2.9, t); return EN(t, '0205', pos=(-.22, 1.0, 0), giro=.15, mI=(.24+.05*a, -.18+.10*a, 1.05+.42*a), rI=((.1, .3, 1), (-.8, 0, .2)) if a > .4 else ((.2, -.8, .1), (0, .4, 1)), mD=(-.20, -.26, 1.0+.05*sin(9*t)*b), ceja=-.25, sonrisa=.45*sm(5, 6, t))
class C8(PZ):   # unos aplauden, otros se miran los pies
    co = False; cam = ((-.1, -2.0, 1.35), (0, 2.4, 1.15), 38); cam2 = ((.1, -1.9, 1.35), (.1, 2.4, 1.15), 38)
    def mas(s):
        ap = lambda i: dict(mD=lambda t: (-.03-.055*(.5+.5*sin(15*t+i)), -.26, 1.12), mI=lambda t: (.03+.055*(.5+.5*sin(15*t+i)), -.26, 1.12), sonrisa=.9, rD=((0, -.6, .8), (-1, 0, 0)), rI=((0, -.6, .8), (1, 0, 0)))
        pie = lambda i: dict(cab=lambda t: (.1*i, .42+.02*sin(1.1*t), 0), ceja=.7, sonrisa=0, mD=(-.10, -.20, .82), mI=(.10, -.20, .82), ojo=.6, mira=(0, -.4))
        gente([VV(0, -.95, 2.2, .1, **ap(0)), VV(1, -.35, 2.55, .05, **pie(-1)), VV(3, .35, 2.3, -.05, **ap(2)), VV(4, 1.0, 2.5, -.1, **pie(1)), VV(5, .72, 3.2, 0, **ap(1)), VV(2, -.72, 3.25, 0, **pie(0))])
class C9(PZ):   # «¡no es suya!»
    cam = ((.10, -2.6, .92), (0, 0, .98), 50); cam2 = ((.06, -1.95, .94), (0, 0, .99), 52)
    def n(s, t): k = sm(0, .3, t); return A2(t, '0206', pos=(0, .35-.35*k, .03*sin(pi*k)), incl=.06, mD=(-.19, -.10, .52), mI=(.19, -.10, .52), rD=((0, -.5, -.6), (-1, 0, 0)), rI=((0, -.5, -.6), (1, 0, 0)), ceja=-.8, sonrisa=0, cab=(.12, -.14+.05*sin(8*t)*hab('0206', t), 0), viento=.7)
class C10(PZ):   # «tampoco es tuya, criatura»
    cam = ((-.12, -3.0, 1.08), (0, 0, 1.12), 50); cam2 = ((-.10, -2.7, 1.06), (0, 0, 1.10), 50)
    def e(s, t): k = sm(.05, .4, t); j = sm(2.1, 2.4, t); return EN(t, '0207', pos=(.34, .05, 0), giro=-.6, incl=.20*k, cab=(-.10, .10+.03*sin(6*t)*hab('0207', t), .10*j), mD=(-.22, -.20, .92), mI=(.20, -.12, .85), ceja=.3*j, sonrisa=.25)
    def n(s, t): return A2(t, pos=(-.40, 0, 0), giro=.65, cab=(.15, -.24, 0), ceja=-.5*(1-sm(2.4, 2.8, t)), sonrisa=0, mD=(-.19, -.10, .54), mI=(.19, -.10, .54))
class C11(PZ):   # abre la boca y no sale nada
    cam = ((.0, -2.0, 1.02), (0, 0, 1.0), 52); cam2 = ((.0, -1.75, 1.02), (0, 0, 1.0), 52)
    def n(s, t): a = sm(.25, .4, t)*(1-sm(.75, .85, t))+.8*sm(1.05, 1.15, t)*(1-sm(1.4, 1.5, t)); k = sm(1.5, 1.9, t); return A2(t, boca=.5*a, sonrisa=0, ceja=.5*a+.6*k, cab=(-.10+.25*sm(1.0, 1.3, t)-.2*k, -.06+.22*k, 0), mira=(.5*sin(4*t)*(1-k), -.4*k), mI=(.17-.03*a, -.12-.12*a, .60+.20*a))
class C12(PZ):   # «ir a preguntarle»
    cam = ((.08, -1.85, 1.0), (0, 0, 1.0), 52); cam2 = ((.04, -1.5, 1.0), (0, 0, 1.0), 52)
    def n(s, t): k = sm(.25, .55, t); return A2(t, '0208', cab=(.05, .14-.26*k, 0), mira=(0, -.4*(1-k)), ceja=.3, sonrisa=.15*k, ojo=1.05*par(t, 1.6))
class C13(C3):   # «¿preguntarle? ¿a la ballena?»
    cam = ((-.12, -2.2, 1.40), (0, 0, 1.38), 52); cam2 = ((-.08, -2.0, 1.40), (0, 0, 1.40), 52)
    def e(s, t): return EN(t, '0209', giro=-.25, cab=(-.05, .06, -.10*sm(.2, .5, t)), ceja=.9, sonrisa=.15, ojo=1.1*par(t, 2), mI=(.24, -.20, 1.1), rI=((.6, -.6, .4), (0, .3, 1)))
class C14(PZ):   # «nadie le ha preguntado nada»
    cam = ((.0, -3.3, 1.12), (.0, 0, 1.08), 50); cam2 = ((.0, -2.8, 1.08), (-.10, 0, 1.05), 50)
    def e(s, t): return EN(t, pos=(.42, .15, 0), giro=-.65, cab=(-.10, .16, 0), ceja=.4*sm(2, 3.5, t), sonrisa=0)
    def n(s, t): h = hab('0210', t); k = sm(.4, .7, t)*(1-sm(3.4, 3.7, t)); return A2(t, '0210', pos=(-.36, -.08, 0), giro=.6, cab=(.12, -.24+.04*sin(6*t)*h, 0), mD=(-.10-.05*k, -.12-.16*k, .60+.26*k), rD=((.4, -.9, .2), (0, .3, 1)) if k > .5 else ((0, -.25, -1), (-1, 0, 0)), ceja=-.2, sonrisa=.05)
class C15(C3):   # se le mueve algo por dentro
    cam = ((-.05, -1.75, 1.42), (0, 0, 1.41), 54); cam2 = ((-.05, -1.55, 1.42), (0, 0, 1.41), 54)
    def e(s, t): k = sm(.45, .9, t); return EN(t, giro=-.2, cab=(-.10, .05+.14*k, 0), mira=(-.3, -.5*k), ceja=.5*k, sonrisa=0, ojo=(1-.25*k)*(.06 if .35 < t < .47 else 1), mD=(-.10, -.2, .95), mI=(.08, -.22, .97))
class CS(PZ):   # en casa
    luz = (.12, -.92, .24); est = CASA; lam = (.05, .62, .75); mes = (0, .75, 0); con = True
    def monta(s):
        cuarto(); mesa(s.mes); s.la = lampara(s.lam)
        if s.con: caracol(lambda t: AR([[.20, 0, 0, s.mes[0]-.62], [0, .19, 0, s.mes[1]-.05], [0, 0, .19, .82], [0, 0, 0, 1]], float))
        if s.c: s.C = Persona('abuelo', s.c, idx=100)
        if s.n: s.N = Persona('nina', s.n, idx=200)
        s.mas()
def taza(f, m='#4aa3b8', idx=68):
    v = np.vstack([G.torno_v([(.0, 0), (.045, 0), (.052, .03), (.055, .10), (.047, .10), (.042, .02), (0, .015)], 18)]); G.malla('taza', v, caras(7, 18), None, mat(m), idx, f)
def lava(t, on=1.): return dict(mD=(-.05+.03*cos(9*t)*on, -.31, 1.03+.03*sin(9*t)*on), mI=(.07, -.31, 1.02), rD=((.7, -.6, -.2), (-.3, -.3, .9)), rI=((-.7, -.6, -.1), (.3, -.3, .9)))
class C16(CS):   # lava una taza limpia
    cam = ((-.2, -3.3, 1.2), (.0, 0, 1.08), 48); cam2 = ((-.15, -2.95, 1.2), (0, 0, 1.08), 48)
    def c(s, t): return C2_(t, pos=(.55, .0, 0), giro=.45, cab=(.05, .22, 0), **lava(t), sonrisa=.2)
    def n(s, t): return A2(t, '0211', pos=(-.55, -.05, 0), giro=.8, cab=(.10, -.14+.03*sin(6*t)*hab('0211', t), 0), mD=(-.14, -.16, .60), mI=(.14, -.16, .60), ceja=-.15, sonrisa=0)
    def mas(s): taza(lambda t: (lambda c: np.vstack([np.c_[np.eye(3)*1.15, c-V(0, 0, .02)], [0, 0, 0, 1]]))((s.C.P(t), s.C.W((.01, -.37, 1.03)))[1]))
class C17(CS):   # «era el viento»
    cam = ((.05, -2.1, 1.38), (.40, 0, 1.38), 52); cam2 = ((.10, -1.9, 1.38), (.40, 0, 1.40), 52); mas = C16.mas
    def c(s, t): k = sm(.05, .3, t); return C2_(t, '0212', pos=(.45, 0, 0), giro=.25, cab=(.10, .18, 0), **lava(t, 1-k*(t < 1.3)), mira=(.5*k, -.2), sonrisa=.1, ceja=.3*k)
class C18(CS):   # «tú me enseñaste a distinguir el viento»
    cam = ((.18, -1.95, 1.05), (-.40, 0, 1.0), 52); cam2 = ((.10, -1.65, 1.04), (-.40, 0, 1.0), 52)
    def n(s, t): return A2(t, '0213', pos=(-.45, 0, 0), giro=.45, cab=(.10, -.12+.03*sin(6*t)*hab('0213', t), .05), ceja=.55, sonrisa=.05)
class C19(CS):   # él no contesta
    luz = (.10, -.98, .02); cam = ((.12, -1.7, 1.42), (.42, 0, 1.40), 54); cam2 = ((.18, -1.45, 1.42), (.42, 0, 1.42), 54); mas = C16.mas
    def c(s, t): k = sm(.3, 1.2, t); return C2_(t, pos=(.45, 0, 0), giro=.05, cab=(-.02, .10+.12*k, 0), **lava(t, max(0, 1-t*1.6)), mira=(-.3*(1-k), -.5*k), ojo=(1-.3*k)*(.06 if 1.35 < t < 1.5 else 1), ceja=.6*k, sonrisa=0)
class C20(CS):   # se apaga el farol; Alba toma el caracol
    T0 = .7; con = False; luz = (.12, -.92, .24); cam = ((-.25, -2.7, 1.12), (-.22, .4, .92), 48); cam2 = ((-.35, -2.2, 1.10), (-.36, .4, .90), 48); mes = (0, .15, 0); lam = (.55, .2, .75)
    def n(s, t): k = sm(1.15, 1.45, t); j = sm(1.65, 2.05, t); return A2(t, pos=(-.62-.0*k, .75, 0), giro=.35, cab=(.2-.5*j, .16-.1*j, 0), mD=(-.12, -.18-.26*k+.24*j, .66+.20*k+.02*j), mI=(.14, -.18-.24*k+.22*j, .66+.20*k+.02*j), rD=((.3, -.8, .1), (0, .3, 1)), rI=((-.3, -.8, .1), (0, .3, 1)), ceja=.1, sonrisa=0, ojo=1.05)
    def mas(s):
        s.la2 = s.la; caracol(lambda t: mzc(AR([[.20, 0, 0, -.62], [0, .19, 0, .16], [0, 0, .19, .84], [0, 0, 0, 1]], float), cuna(s.N, t, (0, -.30, .775), (.92, -.2, .12), .195), sm(1.55, 1.7, t))); v, F, n = G.esc_(lambda X_, Y_, Z_: el_(X_, Y_, Z_, (0, 0, 0), (.15, .09, .07)), (-.2, .2, -.15, .15, -.1, .1), 40); G.malla('pan', v, F, n, mat('#e09a4a'), 69, lambda t: np.vstack([np.c_[np.eye(3), (.02, .02, .81)], [0, 0, 0, 1]])); a = np.linspace(0, 2*pi*3, 60); obj('cuerda', anillos(np.stack([.28+.11*np.cos(a), .10+.09*np.sin(a), .77+.018*a/pi], -1), .018, k=6), caras(60, 6), mat('#d8b070'), 70)
    def estilo(s, t): k = 1 if t > s.T0 else 0; s.la.data.materials[0] = mat('#6a5a9a') if k else mat('#ffc45a', luz=1.8); return {**CASA, 'gan': 1.15, 'sombra': '#3a3a8a', 'media': '#5a6ac0', 'claro': '#a8c4ff', 'pielt': (.95, 1.2, 1.4)} if k else CASA
class C21(CS):   # el guajolote en la puerta
    con = False; luz = (-.25, -.90, .28); est = {**CASA, 'gan': 1.30, 'sombra': '#4a4aa0', 'media': '#6a7ad0', 'claro': '#c4d8ff', 'pielt': (.95, 1.2, 1.4)}; cam = ((-.55, -2.6, .95), (.45, .8, .72), 44); cam2 = ((-.50, -2.3, .92), (.50, .8, .70), 44)
    def monta(s): cuarto(True); s.N = Persona('nina', s.n, idx=200); guajolote((.85, 1.75, 0), -.15, lambda t: dict(giro=-.45-.35*sm(.35, .55, t)+.25*sm(3.4, 3.6, t), alto=.05*sm(.35, .55, t), ladea=.10*sm(2.8, 3.0, t), sube=-.05), 1.05); caracol(lambda t: cuna(s.N, t, (0, -.30, .775), (.92, -.2, .12), .185)); m = mat('#ffffff'); N.mar(m, -40, 60, 30, 300, -14, 9, 5, crece=.003); farol((2.0, 5, -.3)); caja('patio', (1, 6, -.12), (9, 7.4, .1), mat('#5a6ab0'), 33)
    def n(s, t): k = sm(0, .45, t); j = sm(.6, .85, t); return acuna(t, pos=(-.35+.45*k-.0*j, .35, .03*abs(sin(9*t))*(t < .45)), giro=2.4-.95*j, cab=(.15*j, .10*j, 0), boca=boca('0214', t), ceja=.7*j, ojo=1.1*par(t, 1.1), sonrisa=0, mI=(.09, -.25, .73), mD=(-.09+.05*sm(1.2, 1.4, t), -.25, .73+.20*sm(1.2, 1.4, t)*(t < 3.0)))
class C22:   # se va, y él la sigue
    luz = (.45, .55, .70); est = {**CALLE, 'gan': 1.5}
    def monta(s):
        callejon(); y = lambda t: 2.0+1.15*t; h = lambda t: 2*pi*1.05*t; s.N = Persona('nina', lambda t: A0(t, pos=(-.10, y(t), .025*abs(sin(h(t)))), giro=pi, paso=h(t), zanc=.11, cab=(0, .02, 0), mD=(-.10, -.22, .70), mI=(.10, -.22, .70), viento=.6, dv=(.15*sin(h(t)), -1, .05)), idx=200)
        guajolote(lambda t: (.32+.03*sin(2*h(t)), y(t)-1.55-.5*(1-sm(0, 1.2, t)), .02*abs(sin(1.6*h(t)))), pi, lambda t: dict(paso=1.6*h(t), giro=.12*sin(1.2*t), alto=.02*sin(3.2*h(t)), ade=.03*sin(3.2*h(t))), .95)
    def cuadro(s, t): k = sm(0, 4, t); return (.15, -2.0+.6*k, .85+.9*k), (.0, 6, 1.35+.3*k), 34, 0
    def estilo(s, t): return s.est
arranca(globals())
