"""Capítulo 4: Dentro de la nube"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.35, sonrisa=.2), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
def bruma(n=26, sem=2, y=(5, 26), x=11, z=(-6, 8), r=(1.4, 3.6)):
    R = random.Random(sem); m = mat('#ffffff'); return [N.nube((R.uniform(-x, x), R.uniform(*y), R.uniform(*z)), R.uniform(*r), i, m) for i in range(n)]
class C1:   # flotan en lo blanco
    luz = (-.45, -.55, .7); est = NUBE
    def B(s, t): return Mt((0, 0, .10*sin(1.1*t)), .25, .05*sin(1.0*t), .04*sin(.8*t))
    def monta(s):
        bruma(); trajinera(s.B); s.n = Persona('nina', s.pn, idx=200); guajolote(lambda t: (1.45, -.1, 2.15+.10*sin(1.3*t)), .3, LIC(rueda=lambda t: pi+.08*sin(t), giro=lambda t: .3*sin(1.1*t), ojo=.6), .95); s.mas()
    def mas(s): pass
    def pn(s, t): return ALB(t, pos=en(s.B(t), (-.35, 0, .10)), giro=.3, cab=(.5*sin(.9*t), -.10, 0), ceja=.5, mD=(-.15, -.14, .64), mI=(.15, -.14, .64))
    def cuadro(s, t): k = sm(0, D_[1], t); return (.2, -8.2+1.3*k, 1.7), (.25, 0, 1.15), 38, .05*sin(.8*t)
    def estilo(s, t): return s.est
class C2(C1):   # «yo tengo las patas para arriba»
    def pn(s, t): k = sm(2.0, 2.35, t); return ALB(t, '0402', pos=en(s.B(t), (.25, -.1, .10)), giro=.35-.35*k, cab=(.35*(1-k), -.24+.24*k, .05*sin(2*t)), ceja=.3+.5*k, ojo=1.1*par(t, .3), sonrisa=.1, mI=(.17, -.12, .60))
    def cuadro(s, t): k = sm(3.0, 3.75, t); return (.78, -3.5-.3*k, 1.38), (.78, 0, 1.38), 46, .04*sin(t)+pi*k
R = random.Random(5)
class C3(C1):   # «¿hola?»
    def mas(s): pass
    def B(s, t): return Mt((0, 26, -1+.5*sin(.6*t)), .3, .04*sin(t), .03*sin(.7*t))
    def monta(s):
        [N.nube((x*(1 if x > 0 else 1), y, z), q, i, mat('#ffffff')) for i, (x, y, z, q) in enumerate([(l*R.uniform(5.5, 24), R.uniform(12, 60), R.uniform(-14, 14), R.uniform(2, 4.5)) for l in (-1, 1) for _ in range(20)]+[(R.uniform(-9, 9), R.uniform(12, 24), l*R.uniform(7, 12), 3) for l in (-1, 1) for _ in range(5)]+[(R.uniform(-14, 14), R.uniform(46, 60), R.uniform(-10, 12), 5) for _ in range(14)])]; trajinera(s.B); s.n = Persona('nina', lambda t: ALB(t, pos=en(s.B(t), (-.35, 0, .10)), giro=.1, boca=boca('0403', t), mD=(-.10, -.20, .97), mI=(.10, -.20, .97)), idx=200); guajolote(lambda t: en(s.B(t), (.6, 0, .10)), .2, LIC(giro=lambda t: .4*sin(t)), .95)
    def cuadro(s, t): k = sm(0, D_[3], t); return (0, 0-2.5*k, 1), (0, 26, .3), 46, .02*sin(t)
    def estilo(s, t): return {**NUBE, 'niebla': (12, 70, .75)}
class C4(C1):   # «¿hay alguien?» «hay alguien»
    def pn(s, t): k = sm(V_['0406'][1]+.25, V_['0406'][1]+.5, t); return ALB(t, '0405', pos=en(s.B(t), (-.10, -.2, .10)), giro=.1, cab=(.4*sin(1.3*t)*(1-k), -.10, 0), ceja=.35+.6*k, ojo=1.+.12*k if k else par(t), sonrisa=.15*(1-k), mira=(0, 0), mD=(-.12, -.18, .66+.08*k), mI=(.12, -.18, .66+.08*k))
    def cuadro(s, t): k = sm(0, D_[4], t); return (.0, -2.3+.55*k, 1.12), (-.08, 0, 1.10), 50, 0
SOP = lambda x, y, g, z=0, ni=0, **k: (lambda t: E0(t, **{**dict(pos=(x, y, z+.06*sin(.9*t+x)), giro=g, cab=(0, -.18, 0), viento=.5, codo=(1., .1, -.6), rD=((.5, -.75, .15), (-.55, -.3, .4)), rI=((-.5, -.75, .15), (.55, -.3, .4)), **(dict(mD=(-.085, -.24, .91), mI=(.085, -.24, .91)) if ni else dict(mD=(-.09, -.27, 1.33), mI=(.09, -.27, 1.33)))), **k}))
def soplones(L, idx=300):
    R = [dict(falda=1, corte='chongo', chal=FAN), dict(falda=0, corte='corto', sombrero=FAN), dict(nino=1, corte='corto'), dict(falda=1, corte='melena'), dict(falda=0, corte='calvo', bigote=1), dict(falda=1, corte='capucha')]
    for i, (x, y, g, z) in enumerate(L):
        r = R[i % 6]; ni = r.get('nino', 0); p = fantasma(SOP(x, y, g, z, ni), idx+50*i, **r)
        def mc(t, p=p, ni=ni): M = conch(p, t, .32, -.13 if ni else -.145, .935 if ni else 1.36, .20 if ni else .24); return M
        conchita(p, mc, idx=82+i*20)
class C5:   # generaciones que llamaron
    luz = (-.45, -.55, .7)
    def monta(s): bruma(34, 7, (7, 34), 13, (-5, 9), (1.4, 4)); soplones([(-1.7, 1.2, .9, 0), (-.2, 3.0, .7, .5), (1.6, 1.8, -.7, .1), (-2.6, 5.2, .9, 1.0), (1.0, 6.0, -.4, 1.3), (2.9, 4.6, -.9, .8), (-.9, 8.5, .3, 2.3), (2.6, 9.5, -.6, 2.7)])
    def cuadro(s, t): k = sm(0, 3.3, t); return (-.9+1.7*k, -4.6+.6*k, 1.3+.3*k), (.2, 4, 1.9), 34, 0
    def estilo(s, t): return {**NUBE, 'niebla': (6, 24, .88), 'emk': .9, 'nieblac': '#e6defc'}
class C6(C1):   # «son las llamadas»
    def monta(s): bruma(20, 9, (6, 26)); soplones([(-1.05, 1.6, .5, .15), (1.15, 2.0, -.5, .2), (.55, 4.2, -.1, .9), (-1.6, 4.6, .3, 1.0)]); s.n = Persona('nina', s.pn, idx=200)
    def pn(s, t): h = hab('0407', t); k = sm(2.2, 2.6, t); return ALB(t, '0407', giro=-.15+.3*sm(1, 2, t), cab=(-.55+.9*sm(.2, 1.6, t)-.35*k, -.16, 0), ceja=.7, sonrisa=.1, mI=(.20, -.24, .80), rI=((.3, -.7, .5), (0, .4, 1)))
    def cuadro(s, t): k = sm(0, D_[6], t); return (.0, -3.0+.6*k, 1.05), (0, 0, 1.12), 46, 0
    def estilo(s, t): return {**NUBE, 'niebla': (4.5, 20, .85), 'emk': .9}
def BO_(s, sube=True): return lambda t: E0(t, pos=s.pb(t), giro=s.gb(t), cab=s.cb(t), mD=s.mdb(t), mI=(.15, -.12, .62), rD=s.rdb(t), viento=.3)
class C7(C1):   # un niño que sube con un caracol bajo el brazo
    pb = lambda s, t: (-1.5+.62*t, 2.2, .2+.42*t+.03*abs(sin(6.2*t))); gb = lambda s, t: pi/2-.35; cb = lambda s, t: (0, -.05, 0); mdb = lambda s, t: (-.13, -.13, .60); rdb = lambda s, t: ((.5, -.6, -.2), (-.8, 0, .2))
    def monta(s):
        bruma(30, 12, (6, 26)); m = mat('#ffffff'); [N.nube((-3.2+.75*i, 2.4+.2*(i % 2), -1.45+.50*i), (.85, .8, .55), i, m) for i in range(9)]
        def po(t): q = BO_(s)(t); q.update(paso=6.2*t, zanc=.10); return q
        s.b = fantasma(po, 300, nino=1, corte='corto', sombrero=FAN); conchita(s.b, lambda t: cuna(s.b, t, (-.13, -.20, .66), (.25, -.95, .1), .30))
        s.n = Persona('nina', lambda t: ALB(t, pos=(-.75, -.35, -.62), giro=pi-.55, cab=(-.25, -.10, 0)), idx=200)
    def cuadro(s, t): k = sm(0, 3, t); return (-.1, -4.4+.3*k, .9+.3*k), (-.05, 2, .95+.45*k), 42, 0
class C8(C6):   # «¿por qué vienes subiendo?»
    def monta(s): bruma(20, 9, (6, 26)); s.n = Persona('nina', s.pn, idx=200)
    def pn(s, t): return ALB(t, '0408', giro=.15, cab=(.15, -.20+.03*sin(5*t)*hab('0408', t), .05), ceja=.85, sonrisa=.05, ojo=1.08*par(t, 1.1), mD=(-.12, -.20, .70), mI=(.12, -.20, .70))
    def cuadro(s, t): k = sm(0, D_[8], t); return (.12, -1.95+.2*k, .98), (.0, 0, 1.0), 52, 0
class C9(C1):   # se lleva un dedo a los labios
    pb = lambda s, t: (0, 0, .03*sin(1.3*t)); gb = lambda s, t: pi/2-(pi/2-.05)*sm(.25, .8, t); cb = lambda s, t: (-.2*sm(.1, .5, t)*(1-sm(.6, .9, t)), .04, .08*sm(1, 1.3, t))
    def mdb(s, t): return (-.13, -.13, .60)
    rdb = C7.rdb
    def monta(s):
        bruma(26, 15, (4, 20)); k = lambda t: sm(1.0, 1.3, t); po = lambda t: {**BO_(s)(t), 'mI': tuple(V(.15, -.12, .62)*(1-k(t))+V(.035, -.235, .895)*k(t)), 'rI': ((-.25, -.15, 1), (.1, -1, .1)) if k(t) > .5 else ((0, -.25, -1), (1, 0, 0))}
        s.b = fantasma(po, 300, nino=1, corte='corto', sombrero=FAN); s.cc = conchita(s.b, lambda t: cuna(s.b, t, (-.13, -.20, .66), (.25, -.95, .1), .30)); m = mat('#ffffff'); R = random.Random(4); s.pf = [(N.nube((0, 0, -9), .3, i, m), R.uniform(-.32, .32), R.uniform(-.25, .1), R.uniform(.05, 1.25), R.uniform(-.6, .6), R.uniform(.3, 1.0)) for i in range(40)]; a = V(0, 0, 0); INK = mat('#8a86c8', luz=1.)
        for l in (-1, 1): v = np.stack([l*.17+.050*np.cos(np.arange(16)*2*pi/16), np.full(16, -.50), .0+.075*np.sin(np.arange(16)*2*pi/16)], -1); G.malla('ojito', v, [tuple(range(16))], None, INK, 340, s.b.mc)
        s.per = [o for o in GR.get('personas', [])]
    def cuadro(s, t):
        q = max(0, t-1.95)
        for o, x, y, z, vx, v in s.pf: r = .20*sm(0, .35, q)*(1-sm(.5, 1.05, q))+.0005; o.location = (x+vx*q*1.1, y-.15, z+v*q*.9); o.scale = (r*1.3, r*1.3, r*1.3)
        for o in s.per: o.hide_render = q > .28
        k = sm(0, 3, t); return (.05, -2.7+.35*k, .95), (0, 0, .82), 46, 0
class C10(C1):   # trueno: la trajinera se parte
    T0 = .42
    def monta(s):
        bruma(30, 21, (5, 24)); a = lambda t: max(0, t-s.T0); trajinera(lambda t: Mt((1.15*a(t), 0, .1-.5*a(t)**2), .25, .75*sm(0, 1.1, a(t))), media=1); trajinera(lambda t: Mt((-1.15*a(t), 0, .1-.7*a(t)**2), .25, -.75*sm(0, 1.1, a(t))), media=-1)
        Persona('nina', lambda t: ALB(t, pos=(-.35-.5*a(t), -.1, .2+1.1*a(t)-1.7*a(t)**2), giro=.2, incl=.25*sin(5*a(t)), mD=(-.34, -.10, .95), mI=(.34, -.10, .95), ceja=1, boca=.9*(t > s.T0), sonrisa=0, viento=1.5, dv=(.2, .1, 1), ojo=1.12, codo=(1, .1, -.3)), idx=200); guajolote(lambda t: (.75+.7*a(t), 0, .2+.9*a(t)-1.4*a(t)**2), .2, LIC(giro=0, rueda=lambda t: .5*a(t), ojo=1.1, alto=.06), .95)
    def cuadro(s, t): g = golpe(t, s.T0, .10, 3.5); return (.15, -6.0, 1.3+g), (.1, 0, .85+g), 40, g*.4
    def estilo(s, t): k = sm(s.T0-.1, s.T0, t); return mezcla(NUBE, TORM, k) if k < 1 else TORM
    def post(s, x, t, p):
        i = round((t-s.T0)*FPS)
        if i in (0, 1): return T.impacto(x, '#1a1450', '#fffbe8', .5, .45, t)
        if i in (2, 3): return T.impacto(x, '#4a3aa8', '#fff6d0', .5, .45, t, True)
        return T.lineas(x, .5, .5, t, T.H('#ffffff'), 60, .36, .6*(1-sm(.6, 1.3, t))) if i > 3 else x
TORM = {**NUBE, 'trazo': '#1c1450', 'sombra': '#5a50a8', 'media': '#9a90dc', 'claro': '#f4f0ff', 'niebla': (7, 40, .85), 'nieblac': '#7a70c0', 'cielo': [(-1, '#4a409a'), (-.1, '#6a60b8'), (.4, '#8a80d0'), (1, '#5a50a8')], 'pal': {20: ('#5a50a4', '#8a80cc', '#d4ccf8', '#6e64b8')}, 'gan': 1.4}
class C11(C1):   # colgada del rebozo que se deshila
    est = TORM; luz = (-.45, -.60, .65)
    def fx(s, t): return .16*sin(2.3*t)
    def monta(s):
        bruma(26, 23, (6, 22)); trajinera(lambda t: Mt((1.35, .3, 2.55+.05*sin(7*t)), .25, .95+.05*sin(5*t)), media=-1, arco=False); s.z = lambda t: .15-.16*t-.05*(int(t*4)-t*4)
        s.n = Persona('nina', lambda t: ALB(t, '0409', pos=(s.fx(t)-.05, 0, s.z(t)), giro=.15+.3*sin(2.3*t), cab=(.1, -.34, .10*sin(4*t)), mD=(-.36, -.12, .92+.06*sin(5*t)), mI=(.23, -.08, 1.15), rD=((-.5, -.2, .8), (0, .9, .1)), rI=((0, -.1, 1), (0, -.9, .1)), ceja=1., sonrisa=0, ojo=1.1, viento=1.0, dv=(.2, .3, .9), paso=5*t, zanc=.10, codo=(1, .1, -.2)), idx=200)
        a0 = V(.62, .12, 2.25)
        def tela(t):
            s.n.P(t); b = s.n.W((.23, -.08, 1.15)); u = np.linspace(0, 1, 24)[:, None]; k = .55-.05*t; P_ = a0+(b-a0)*(k+(1.05-k)*u); w = .070*(1-.45*(1-u)); q = V(1, 0, 0); return np.stack([P_-q*w, P_+q*w*.6+V(0, .02, 0)*np.sin(9*u+6*t)], 1).reshape(-1, 3)
        din('h_tela', tela, mat('#12b5a6'), [(i*2, i*2+1, i*2+3, i*2+2) for i in range(23)], 262, 'personas')
        def f(t): s.n.P(t); b = s.n.W((.23, -.08, 1.15)); u = np.linspace(0, 1, 90); k = .56-.05*t; P_ = a0+(b-a0)*(k*u)[:, None]; r = .055+.02*np.sin(9*u); return P_+np.stack([r*np.cos(46*u+16*t), r*np.sin(46*u+16*t), 0*u], -1)
        hilo(f, .010, luz=.7); guajolote(lambda t: (-.85, .5, -.10-.12*t+.05*sin(6*t)), .6, LIC(giro=.1, sube=-.35, ojo=1.0, abre=lambda t: .45+.35*sin(20*t), alza=.3), .9, alas=True)
    def cuadro(s, t): g = .015*ruido(8*t); return (.05+g, -4.1, .75), (.05, 0, 1.28-.10*t+g), 42, .05*sin(3*t)
class C12(C1):   # abre las alas, con enorme dignidad
    est = {**TORM, 'rayos': .2}; luz = (.3, -.65, .6)
    def monta(s): bruma(26, 25, (5, 22)); s.k = lambda t: sm(.75, 1.15, t); guajolote(lambda t: (0, 0, .2-.35*min(t, .9)+.12*sm(1, 1.6, t)+.05*sin(2*t)), .0, LIC(giro=lambda t: .5*(1-sm(.3, .5, t)), alto=lambda t: .07*sm(.3, .5, t), sube=lambda t: -.12*sm(.3, .5, t), ojo=.55, abre=s.k, alza=lambda t: .30*sm(1.0, 1.3, t)), 1.15, alas=True)
    def cuadro(s, t): k = sm(0, 2.2, t); return (0, -3.3+.3*k, .15), (0, 0, .72), 40, 0
    def post(s, x, t, p): return T.lineas(x, .5, .48, t, T.H('#fff6d8'), 46, .40, .6*sm(1.0, 1.15, t)*(1-.4*sm(1.4, 2.2, t)))
class PLA(C1):
    est = TORM; luz = (.3, -.65, .6)
    def vuelo(s, x=0, y=0, z=0, g=0):
        s.g = lambda t: g+.25*sin(1.5*t); s.pg = lambda t: (x+.12*sin(1.6*t), y, z+1.35+.08*sin(2.1*t)); guajolote(s.pg, s.g, LIC(giro=lambda t: .15*sin(1.1*t), abre=1, alza=lambda t: .24+.06*sin(3*t), ojo=.55, alto=.05, sube=-.05, rueda=lambda t: .10*sin(1.6*t), patas=.115), 1.15, alas=True)
        s.n = Persona('nina', s.pn, idx=200)
    def pn(s, t, k=None): p = s.pg(t); return ALB(t, k, pos=(p[0], p[1]+.02, p[2]-1.10), giro=s.g(t), cab=(.05, -.30, 0), mD=(-.225, -.05, 1.12), mI=(.225, -.05, 1.12), rD=((0, -.1, 1), (0, -.9, .1)), rI=((0, -.1, 1), (0, -.9, .1)), viento=1.1, dv=(.1, .5, .8), codo=(1, .1, -.2), paso=3*t, zanc=.05)
class C13(PLA):   # «¿usted planea?»
    def monta(s): s.L = bruma(40, 27, (2, 20), 10, (-9, 9), (.8, 2.4)); s.z0 = [o.location.z for o in s.L]; s.vuelo()
    def pn(s, t): q = PLA.pn(s, t, '0410'); q.update(ceja=.6, sonrisa=.5+.4*sin(2*t), ojo=1.1); return q
    def cuadro(s, t):
        for o, z in zip(s.L, s.z0): o.location.z = (z+4.5*t+9) % 18-9
        k = sm(0, D_[13], t); return (.10, -3.7+.3*k, .95), (0, 0, 1.28), 42, .06*sin(1.5*t)
class C14(PLA):   # se acaba la nube: abajo hay luces
    luz = (.35, -.55, .65)
    def monta(s):
        s.vuelo(z=2.0, g=pi); caja('piso', (0, 170, -46), (900, 700, 1), mat('#4a665e'), 33); R = random.Random(8); v = []
        for i in range(330):
            r = 90*math.sqrt(R.random()); a = R.uniform(0, 6.28); x, y = r*cos(a)*1.0, 120+r*sin(a); h = R.uniform(1.6, 3); q = R.uniform(2.2, 4); caja('c', (x, y, -45.5+h/2), (q, q*.9, h), mat(CAB[i % 5]), 31, R.uniform(-.5, .5)); v.append((x, y, -45.2+h+.8, R.uniform(.55, .85)))
        a, F = bolas(v, 1); obj('luces', a, F, mat('#ffd27a', luz=2.), 65); s.t = tapa(14, 130, -30, 330, 14, 4); m = mat('#ffffff'); s.fr = [(N.nube((0, 0, 0), 5, i, m), R.uniform(-9, 9), R.uniform(3, 14), R.uniform(-12, 14)) for i in range(26)]; lluvia(((-7, -3, -4), (7, 16, 12)), 300, 12, .5, .009)
    def cuadro(s, t):
        for o, x, y, z in s.fr: o.location = (x*(1+.5*t), y, z+2+17*max(0, t-.1)**1.25)
        k = sm(.6, 3.2, t); return (.3, -5.2, 4.3+.5*k), (0, 12, 3.4-3.2*k), 32, .05*sin(1.4*t)
    def estilo(s, t): return mezcla(TORM, {**BAJO, 'niebla': (40, 420, .55), 'claro': '#b8d0cc'}, float(sm(.5, 1.3, t)))
class C15(PLA):   # «hay casas»
    est = {**BAJO, 'niebla': (30, 200, .5)}; luz = (.25, -.75, -.10)
    def monta(s): s.vuelo(); tapa(16, 90, -10, 160, 11, 4); lluvia(((-2.5, -1.8, -1), (2.5, 4, 4)), 170, 9, .30, .004)
    def pn(s, t): q = PLA.pn(s, t, '0411'); q.update(cab=(.10+.15*sin(.9*t), .16, 0), mira=(0, -.4), ceja=.8, ojo=1.1*par(t, 1.4), sonrisa=.25); return q
    def cuadro(s, t): k = sm(0, D_[15], t); return (.12, -2.3+.3*k, .82), (.02, 0, 1.12), 48, .03*sin(1.4*t)
    def post(s, x, t, p): return x*(1-sm(D_[15]-.45, D_[15]-.05, t))
arranca(globals())
