"""Capítulo 3: La trajinera que volaba"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
MARN = {**CERCA, 'niebla': (25, 380, .75), 'pal': NOCHE['pal']}
def olas(t, a=.05, s=0): return a*sin(1.7*t+s)+.5*a*sin(2.9*t+2*s)
def muelle():
    N.cerro((-3.3, 1.4, -.05), 4.6, 24, mat('#5b4aa0'), 6, cae=.3, mp=mat('#2b5f78')); [caja('tabla', (-1.2+.34*i, .55, .02), (.31, 1.5, .07), mat('#8a5a5a' if i % 2 else '#9a6a62'), 45) for i in range(9)]; [caja('pilote', (x, y, -.5), (.12, .12, 1.7), mat('#5a3a4a'), 46) for x in (-.4, 1.35) for y in (-.12, 1.22)]; farol((1.42, 1.22, .3), 1.3); N.maguey((-1.9, 2.6, 0), .8, 4)
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.6, sonrisa=.4), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
class C1:   # el embarcadero viejo
    luz = (.45, -.75, .40); est = MARN
    def monta(s):
        muelle(); nubecitas(hueco=lambda x, y: 5 if x < -1.2 else 0); trajinera(lambda t: Mt((2.1, -.35, -.18+olas(t)), .06, .01*sin(1.3*t))); x = lambda t: -3.6+.85*t; h = lambda t: 2*pi*1.1*t; Persona('nina', lambda t: acuna(t, pos=(min(.55, x(t)), .55, .06+.02*abs(sin(h(t)))), giro=pi/2-.1, paso=h(t) if x(t) < .55 else None, zanc=.10, cab=(0, -.02, 0), sonrisa=.2, viento=.6), idx=200) 
        guajolote(lambda t: (min(-.35, x(t)-.95), .75, .05), pi/2, lambda t: dict(paso=1.6*h(t) if x(t) < .6 else None, giro=-.2, ade=.03*sin(3.2*h(t))), .95)
    def cuadro(s, t): k = sm(0, D_[1], t); return (.3+.5*k, -6.6+.9*k, 1.7), (.25+.45*k, 0, 1.0), 38, 0
    def estilo(s, t): return s.est
class C2(C1):   # «Lup… Lupita»
    def monta(s):
        muelle(); nubecitas(hueco=lambda x, y: 5 if x < -1.2 else 0); trajinera(lambda t: Mt((1.7, .3, -.10+olas(t, .025)), 0)); s.n = Persona('nina', lambda t: ALB(t, '0302', pos=(1.02, -.78, -.12), giro=.95, cab=(.35-.55*sm(2.2, 2.6, t), .16-.10*sm(2.2, 2.6, t), 0), baja=.22, incl=.10, mI=(.16+.10*sin(7*t)*(t < 1.4), -.40, .58), rI=((0, -.8, .4), (0, .3, 1)), dv=(-1, .4, .1), mD=(-.12, -.20, .60), sonrisa=.35+.5*sm(2.1, 2.5, t), ceja=.3), idx=200); obj('nube_', *bolas([(1.6, -1.5, -1.3, .9), (.6, -1.3, -1.2, .8), (2.6, -1.4, -1.3, .9)], 3), mat('#6a5ab8'), 20)
    def cuadro(s, t): k = sm(0, D_[2], t); return (1.55-.1*k, -3.0+.35*k, .72), (1.32, 0, .54), 45, 0
class C3(C1):   # cae como piedra… y rebota
    def z(s, t): 
        q = t-.55
        if q < 0: return -.15+olas(t)
        if q < .55: return -.15-9.5*q*q
        w = q-.55; return -3.0+2.95*(1-math.exp(-2.6*w)*cos(4.2*w))
    def monta(s):
        muelle(); nubecitas(hueco=lambda x, y: 5 if x < -1.2 else (2.2 if abs(x-2.9) < 1.6 and y < 2 else 0)); trajinera(lambda t: Mt((2.2+.8*sm(.25, .8, t), -.1, s.z(t)), .06, .10*sin(4*t)*(t > .55)*math.exp(-.7*max(0, t-.6)))); Persona('nina', lambda t: ALB(t, pos=(.75, .0, .06), giro=pi/2-.35, incl=.30*(1-sm(.6, .8, t))-.05, cab=(-.15, .05+.35*sm(.7, .95, t)*(1-sm(1.6, 2.1, t)), 0), mD=(-.12, -.32, .74), mI=(.12, -.32, .74), ceja=.8, boca=.7*(.75 < t < 1.7), sonrisa=.1+.9*sm(1.8, 2.2, t)), idx=200); guajolote((-.15, .5, .05), pi/2-.4, LIC(giro=-.1, alto=lambda t: .05*sm(.7, .9, t), sube=lambda t: .25*sm(.7, .95, t)*(1-sm(1.6, 2.1, t))), .95)
        for i in range(10):
            a = i*pi/5; o = N.nube((0, 0, -9), .5, i, mat('#ffffff')); s.p = getattr(s, 'p', [])+[(o, a)]
    def cuadro(s, t):
        for o, a in s.p: k = max(0, t-1.08); r = .5+2.4*(1-math.exp(-2.2*k)); q = .45*min(1, k*5)*math.exp(-.7*k)+.001; o.location = (3.0+r*cos(a), -.1+r*sin(a)*.7, -1.9+1.9*k*math.exp(-1.0*k)*1.6); o.scale = (q, q, q)
        g = golpe(t, 1.1, .03, 4); return (1.5, -6.0, 1.35+g), (1.35, 0, .45+g), 40, 0
class C4(C1):   # «¡Flota! Más o menos»
    def monta(s): muelle(); nubecitas(hueco=lambda x, y: 5 if x < -1.2 else 0); trajinera(lambda t: Mt((3.0, 1.2, -.05+olas(t, .16)), .1, .08*sin(1.6*t))); Persona('nina', lambda t: ALB(t, '0303', pos=(.25, 0, .06+.10*abs(sin(8*t))*(t < 1.0)), giro=.35, cab=(.10, -.10, .06*sin(4*t)), mD=(-.22, -.12, .98+.12*abs(sin(8*t))*(t < 1.)), mI=(.22, -.12, .98+.12*abs(sin(8*t))*(t < 1.)), rD=((0, -.2, 1), (0, .9, .1)), rI=((0, -.2, 1), (0, .9, .1)), sonrisa=1, ceja=.7-.4*sm(1.2, 1.5, t), viento=.9), idx=200)
    def cuadro(s, t): k = sm(0, D_[4], t); return (.35, -2.3+.3*k, .98), (.42, 0, 1.0), 50, 0
class NAV:
    """en altamar; B(t) = matriz de la trajinera, que avanza hacia +X"""
    luz = (.50, -.72, .42); est = MARN; vel = 1.5; ve = 1.; remando = True; pueblo_ = True; nz = -1.15; prof = None
    def B(s, t): return Mt((0, 0, -.12+olas(t, .07)), 0, .035*sin(1.5*t), .02*sin(1.1*t))
    def monta(s):
        s.nu = nubecitas(-11, 11, -3.5, 16, s.nz, 1.55); s.x0 = [o.location.x for o in s.nu]; s.nl = [o for o in GR['nubes'] if o not in s.nu]; trajinera(s.B, vela=lambda t: s.ve*(.8+.2*sin(2*t)))
        if s.pueblo_: N.cerro((-52, 95, 3), 9, 60, mat('#5b4aa0'), 5, mp=mat('#3f8f86')); N.pueblo((-52, 95, 3.3), 8.2, 18, .75, 4, ((-1.6, 1, 0), .85))
        s.n = Persona('nina', s.pn, idx=200); s.gua(); 
        if s.remando: s.rem()
        s.mas()
    def rem(s):
        def f(t): c = V(*en(s.B(t), (-.72, -.62, .62))); w = 2.6*t; d = nm_(V(-.55+.35*sin(w), -.75, -.62+.12*cos(w))); return AR([c-d*.75, c, c+d*.9, c+d*1.55]), AR([.022, .022, .022, .022])
        tubo('remo', f, mat('#a8703a'), 8, 172, 'personas'); s.fr = f
        def pala(t): P_ = f(t)[0]; d = nm_(P_[3]-P_[2]); u = nm_(np.cross(d, (0, 0, 1))); return np.vstack([P_[3]+d*a+u*b for a, b in ((-.1, -.02), (.05, -.10), (.40, -.10), (.46, 0), (.40, .10), (.05, .10), (-.1, .02))])
        din('pala', pala, mat('#a8703a'), [tuple(range(7))], 172, 'personas')
    def pn(s, t): w = 2.6*t; return ALB(t, pos=en(s.B(t), (-.75, .02, .10)), giro=.55, incl=.10+.12*sin(w), cab=(.25, -.10, 0), mD=(-.10+.02*sin(w), -.36+.10*cos(w), .66+.03*sin(w)), mI=(.10+.02*sin(w), -.33+.10*cos(w), .80+.03*sin(w)), sonrisa=.9, viento=.9, dv=(-1, .3, .1))
    def gua(s): guajolote(lambda t: en(s.B(t), (.55, .05, .10)), .75, LIC(giro=lambda t: .1*sin(1.5*t), ladea=lambda t: .10*sin(1.5*t), ojo=.8), .92)
    def mas(s): pass
    def cuadro(s, t):
        for o, x in zip(s.nu, s.x0): o.location.x = (x-s.vel*t+11) % 22-11
        return s.cam(t)
    def cam(s, t): k = sm(0, D_[5], t); return (.6, -6.2+.5*k, 1.7), (.2, 0, 1.45), 40, .01*sin(1.5*t)
    def estilo(s, t): return s.est
class C5(NAV):   # el pueblo se hace chiquito, se infla la vela
    def monta(s): s.inf = lambda t: sm(.7, 1.5, t); NAV.monta(s)
    def mas(s): petalos(60, ((-6, -2, -.3), (6, 6, 4)), .5, .045, viento=(-2.2, 0))
class C6(NAV):   # «¡Somos marineros!»
    remando = False
    def pn(s, t): k = sm(.15, .45, t); return ALB(t, '0304', pos=en(s.B(t), (.48, -.15, .28*k+.10)), giro=.25, cab=(.10, -.18, .05*sin(3*t)), mD=(-.34*k-.12, -.05, .70+.42*k), mI=(.34*k+.12, -.05, .70+.42*k), rD=((-.6, -.2, .8), (0, .9, 0)), rI=((.6, -.2, .8), (0, .9, 0)), sonrisa=1., ceja=.8, viento=1.1, dv=(-1, .3, .1), codo=(1, .1, -.3))
    def gua(s): guajolote(lambda t: en(s.B(t), (1.32, -.10, .10)), .10, LIC(giro=lambda t: -.55+.05*sin(2*t), ladea=lambda t: .16*sin(1.6*t), sube=.12, ojo=.9, alto=lambda t: -.04-.02*sin(1.6*t)), 1.0)
    def cam(s, t): k = sm(0, 2.6, t); return (.9, -3.6+.35*k, 1.15), (.88, 0, 1.12), 46, .02*sin(1.5*t)
class C7(NAV):   # el mareo (sin enseñar nada)
    remando = False
    def pn(s, t): k = sm(.35, .6, t); return ALB(t, pos=en(s.B(t), (.45, .05, .10)), giro=.5-.5*k, cab=(.3-.8*k, -.05-.1*k, -.12*k), mI=(.10+.02*sin(6*t)*k, -.22, .72), mira=(-.5*k, .5*k), sonrisa=.1, ceja=.9*k, boca=0)
    def gua(s): guajolote(lambda t: en(s.B(t), (1.30, .32, .10)), pi+.15, LIC(giro=0, cuerpo=lambda t: -.55*sm(.1, .4, t)+.05*sin(18*t)*(.5 < t < 1.3), alto=-.05, ade=.10, sube=.5), .95)
    def cam(s, t): return (.88, -3.5, 1.1), (.88, 0, .92), 46, .03*sin(1.5*t)
class C8:   # algo enorme pasa por debajo
    luz = (-.35, .70, .5)
    def monta(s):
        m = mat('#ffffff'); s.n = N.mar(m, -120, 120, -40, 380, -14, 12, 7, crece=.0025); s.z = [o.location.z for o in s.n]
        f = lambda x, t: AR([-.30*(46*t-x+62)+8*sin((46*t-x+62)*.02), 46*t-x+52, -15+5*math.exp(-((x-60)/26)**2)*sm(.3, 1.2, t)-.0022*(x-60)**2]); s.b = ballena(f, aleta=lambda t: (.05, .6)); s.bz = lambda t: -6.4+4.6*math.exp(-((46*t+2-30)/34)**2)+.4*sin(2*t); esc = 2.6
        def M(t): m_ = Mt((2.5, 14, s.bz(t)), -.5, .16*sin(2.2*t)*sm(.4, 1.2, t)); m_[:3, :3] *= esc; return m_
        trajinera(M, vela=lambda t: .6); N.maguey((0, 0, -90), .1)
    def cuadro(s, t):
        ola(s.b.m, 1.3, 1.35); ola(s.b.ma, 5, 1.3); c = s.b.cur(56, t)
        for o, z in zip(s.n, s.z): dx, dy = o.location.x-c[0]+.30*(o.location.y-c[1]), o.location.y-c[1]; o.location.z = z+8.0*math.exp(-(dx/20)**2-(dy/40)**2)-6*math.exp(-(dx/13)**2-(dy/34)**2)
        return (16-5*t, -36+4*t, 21), (1, 26, -6), 32, .03*ruido(t, 2)
    def estilo(s, t): c = s.b.cur(60, t); return {**NOCHE, 'sol': None, 'niebla': (60, 300, .85), 'emk': 1.3, 'brillos': [((c[0]-.30*o, c[1]+o, -10), (30, 26, 16), q, .95) for o, q in ((-45, '#ff5fa2'), (-8, '#20e0d0'), (30, '#35f0d8'))]}
class C9(NAV):   # «¡Comadre, soy yo!»
    remando = False; ve = .3
    def pn(s, t): h = hab('0305', t); return ALB(t, '0305', pos=en(s.B(t), (.35, -.25, .34)), giro=.25, incl=.12, cab=(.05, .06, 0), mD=(-.085, -.24, 1.0), mI=(.30, -.12, 1.10+.10*sin(7*t)*h), rD=((.7, -.4, .5), (0, .4, .9)), rI=((.2, -.2, 1), (0, .9, 0)), ceja=.8, sonrisa=.8, viento=.9)
    def cam(s, t): k = sm(0, D_[9], t); return (.60, -2.5+.25*k, 1.15), (.42, 0, 1.24), 48, .02*sin(1.6*t)
    def gua(s): guajolote(lambda t: en(s.B(t), (1.15, .20, .10)), .3, LIC(giro=lambda t: .3*sin(1.1*t), sube=.35, ojo=1., alto=-.03), .92)
CAN = {**NOCHE, 'sol': None, 'niebla': (40, 600, .55), 'emk': 1.15, 'rimk': .7, 'pal': NOCHE['pal'], 'corte': (.14, .18), 'gan': 1.55, 'ball': 1.15, 'sombra': '#4a4a9a', 'media': '#8a8ad0', 'claro': '#b8c8ff'}
class BAL:
    """la ballena junto a la trajinera; ojo(t)"""
    luz = (-.45, -.45, .75); est = CAN; y = 15.; alto = 4.2; emi = 1.
    def sube(s, t): return 0
    def ojo(s, t): return (.62*(1-.95*math.exp(-((t-1.4)/.08)**2)), .10, -.12)
    def monta(s):
        f = lambda x, t: AR([23.7-x+.35*sin(.8*t), s.y, s.alto+.30*sin(1.1*t)-.0018*(x-24)**2+s.sube(t)]); s.b = ballena(f, aleta=lambda t: (-.6, .2), ojo=s.ojo); s.b.ke = 1.3; s.nu = nubecitas(-14, 14, -3, 10, -1.25, 1.6, lejos=False); m = mat('#ffffff'); N.mar(m, -60, 60, 8, 60, -9.5, 6, 5)
        trajinera(s.B, vela=None); s.n = Persona('nina', s.pn, idx=200); guajolote(lambda t: en(s.B(t), (.70, .1, .10)), pi-.4, LIC(giro=0, sube=-.30, alto=-.03), .92)
    def B(s, t): return Mt((0, 0, -.12+olas(t, .06)), 0, .03*sin(1.4*t))
    def pn(s, t): return ALB(t, pos=en(s.B(t), (-.35, -.05, .10)), giro=pi+.1, cab=(0, .22, 0), viento=.5, mD=(-.16, -.16, .74), mI=(.16, -.16, .74))
    def cuadro(s, t): ola(s.b.m, 1.3, s.emi*(1.05+.2*sin(2*t))*(1-.45*max(0, sin(5.1*t))**6)); ola(s.b.ma, 5, .7); return s.cam(t)
    def estilo(s, t): return s.est
class C10(BAL):   # sale despacio
    def sube(s, t): return -13*(1-sm(.0, 2.6, t))
    def ojo(s, t): return (.60*sm(1.7, 2.6, t), .1, -.1)
    def B(s, t): return Mt((0, 0, -.12+olas(t, .06)+.35*sin(pi*sm(.2, 2.2, t))), 0, .10*sin(2.2*t)*(1-sm(1.5, 3, t)))
    def cam(s, t): k = sm(0, 3.3, t); return (.9-.4*k, -9.5+.8*k, 1.2), (.0, 4, 3.9), 30, 0
class C11(BAL):   # está cansada
    def cam(s, t): k = sm(0, 2.6, t); return (.5-.2*k, -6.0+.8*k, 1.35), (-.2, 3, 2.65), 40, 0
class C12(NAV):   # «¿te pesa el sol?»
    remando = False; vel = 0; ve = .15; pueblo_ = False; est = {**MARN, 'claro': '#d8ecff'}
    def pn(s, t): return ALB(t, '0306', pos=en(s.B(t), (.40, -.2, .10)), giro=.15, cab=(.12, -.20+.03*sin(5*t)*hab('0306', t), .08), mD=(-.10, -.26, .82), mI=(.10, -.26, .82), rD=((.6, -.7, .3), (0, .3, 1)), rI=((-.6, -.7, .3), (0, .3, 1)), ceja=.75, sonrisa=.1, viento=.35)
    def cam(s, t): k = sm(0, D_[12], t); return (.64, -2.0+.3*k, .88), (.48, 0, 1.0), 52, .01*sin(1.4*t)
class C13(BAL):   # abajo… arriba… abajo
    emi = 1.15
    def ojo(s, t): a = sm(.75, 1.0, t)*(1-sm(1.6, 1.85, t))+sm(2.4, 2.65, t); b = sm(1.6, 1.85, t)*(1-sm(2.4, 2.65, t)); return (.75, .10-.35*b+.12*a, -.10-.40*a+.42*b)
    def cam(s, t): k = sm(0, 3.3, t); return (.3, -3.2+.5*k, 2.3), (-.6, 8, 4.75), 40, 0
class C14(C12):   # «no sabes a quién hacerle caso»
    def pn(s, t): k = sm(1.4, 1.8, t); return ALB(t, '0307', pos=en(s.B(t), (.40, -.2, .10)), giro=.1, cab=(.10-.15*k, -.18+.03*sin(5*t)*hab('0307', t), 0), mD=(-.12, -.22, .70), mI=(.12, -.22, .70), ceja=.4+.4*k, ojo=1.05*par(t, 1.0), sonrisa=0, mira=(.1, .2-.5*k), viento=.35)
class REM:
    """remolino visto desde arriba"""; rm = 60
    luz = (-.4, .55, .7)
    def monta(s):
        m = mat('#ffffff'); R = random.Random(9); s.L = []
        for i in range(520): r = 1.5+s.rm*math.sqrt(R.random()); a = R.uniform(0, 6.283); s.L.append((N.nube((0, 0, 0), R.uniform(1.6, 3.4)*(1+r/40), i, m), r, a, R.uniform(-.6, .6)))
        disco3((0, 0, -34), 90, (0, 0, 1), m, 20); trajinera(s.MT, vela=lambda t: .3); N.maguey((0, 0, -90), .1)
    def rad(s, t): return 13-3.5*t
    def MT(s, t): r = s.rad(t); a = 1.0+2.0*t+.35*t*t; m = Mt((r*cos(a), r*sin(a), s.pr(r)+1.3), a+pi/2, 0, -.25); m[:3, :3] *= 1.5; return m
    def pr(s, r): return -22*math.exp(-r/9.)
    def cuadro(s, t):
        for o, r, a, z in s.L: b = a+1.15*t*(14/(r+6)); q = max(1.5, r-1.6*t); o.location = (q*cos(b), q*sin(b), s.pr(q)+z)
        k = t/2.5; return (0, -27+4*k, 32-4*k), (0, 1, -3), 34, .12*t
    def estilo(s, t): return {**NOCHE, 'sol': None, 'niebla': (30, 120, .5), 'brillos': [((0, 0, -20), (10, 10, 14), '#20e0d0', 1.0)]}
class C15(BAL):   # se hunde y jala
    def sube(s, t): return -15*sm(.5, 2.7, t)**1.4
    def ojo(s, t): return (.8, .1, -.45)
    def B(s, t): k = sm(.5, 2.3, t); return Mt((.4*k, 1.2*k, -.12-.9*k+olas(t, .10)), .5*k, .20*k+.12*sin(4*t)*k, -.25*k)
    def pn(s, t): k = sm(.5, 1.2, t); return ALB(t, pos=en(s.B(t), (-.35, -.05, .10)), giro=pi+.1, cab=(0, .2-.4*k, 0), viento=.6+.9*k, dv=(.3, 1, .1), mD=(-.30*k-.12, -.16, .74+.1*k), mI=(.30*k+.12, -.16, .74+.1*k))
    def cam(s, t): k = sm(.3, 2.4, t); g = .02*ruido(9*t)*k; return (.7, -8.0, 2.0+g), (.0, 4, 3.0-1.8*k+g), 34, .10*k*sin(2*t)
class C16(NAV):   # el rebozo se atora: «¡agárrese de algo!»
    vel = 6.; ve = 1.; pueblo_ = False
    def B(s, t): return Mt((0, 0, -.35+olas(3*t, .10)), 0, .12*sin(5*t), -.22+.10*sin(4*t))
    def pn(s, t): h = sin(9*t); return ALB(t, '0308', pos=en(s.B(t), (-.30, -.05, .10)), giro=.35, incl=.14+.06*h, cab=(.15, -.05, .10*sin(6*t)), mD=(-.10, -.32, .78), mI=(.22, -.26, .72), rD=((.2, -.9, -.2), (0, .2, 1)), rI=((.4, -.8, -.2), (0, .2, 1)), ceja=.9, sonrisa=0, viento=1.6, dv=(-1, .2, .35), ojo=1.1)
    def gua(s): guajolote(lambda t: en(s.B(t), (.55, -.05, .10+.10*abs(sin(7*t)))), .6, LIC(giro=lambda t: .35*sin(8*t), ojo=1.1, alto=lambda t: .05*sin(9*t), abre=lambda t: .5+.4*sin(14*t), alza=.5), .95, alas=True)
    def mas(s):
        def f(t): a = s.n.W((-.12, .10, .80)) if s.n.t is not None else V(0, 0, 1); b = s.fr(t)[0][1]; c = V(-3.6, .6, 2.1+.3*sin(5*t)); u = np.linspace(0, 1, 40)[:, None]; P_ = np.where(u < .3, a+(b-a)*u/.3, b+(c-b)*(u-.3)/.7); u = u[:, 0]; P_[:, 2] += .16*np.sin(18*u-14*t)*u; P_[:, 1] += .12*np.sin(13*u-11*t)*u; return P_
        hilo(f, .016)
    def cam(s, t): g = .02*ruido(8*t); return (-.10+g, -3.1, 1.35+g), (-.12, 0, 1.0), 44, .10*sin(3*t)
class C17(REM):   # se los traga
    rm = 26
    def rad(s, t): return max(.4, 6-2.9*t)
    def pr(s, r): return -30*math.exp(-r/7.)
    def cuadro(s, t): REM.cuadro(s, t); k = t/2.2; return (0, -15+6*k, 28-3*k), (0, 0, -8), 34, .3*t
    def post(s, x, t, p): return x*(1-sm(1.75, 2.2, t))+T.H('#1a1450')*sm(1.75, 2.2, t)
class C18:   # queda flotando un hilo verde
    luz = (-.35, .70, .5)
    def monta(s):
        nubecitas(-12, 12, -4, 18, -.9, 2.0)
        def f(t): u = np.linspace(0, 1, 90); x = -1.7+3.4*u; return np.stack([x+.25*np.sin(9*u+.8*t), .4+.5*np.sin(7*u+1.1*t), .55+.22*np.sin(6*u-1.0*t)+.10*np.sin(15*u+1.7*t)-.25*u], -1)
        hilo(f, .032, col='#5cffd0', luz=1.)
    def cuadro(s, t): k = sm(0, 3.6, t); return (0, -5.2-.8*k, 1.5+.9*k), (0, 1.5, .75+.2*k), 40, 0
    def estilo(s, t): return {**NOCHE, 'sol': None, 'niebla': (20, 300, .8)}
    def post(s, x, t, p): return x*(1-sm(3.0, 3.5, t))
arranca(globals())
