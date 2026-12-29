"""Capítulo 7: Lo que callaba el abuelo"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.0), **q})
def ABU(t, k=None, **q): return C0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, .06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.05, mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), ceja=.4), **q})
def BR(t, k=None, **q): return E0(t, **{**dict(boca=boca(k, t) if k else 0, mD=(-.19, -.14, .52), mI=(.19, -.14, .52), viento=.1, sonrisa=0), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
def bruno(pose, idx=300): return Gente(pose, idx, **BRU)
def abuelo(pose, idx=100): return Persona('abuelo', pose, idx=idx)
def mano_m(per, t, l, dz=0): per.brazo(t, l, 0); M = Mt(per.ma[l][0]+V(0, 0, dz)); return M
SOST = dict(mD=(-.10, -.25, .69), mI=(.10, -.25, .69), rD=((.2, -.7, .3), (0, .3, 1)), rI=((-.2, -.7, .3), (0, .3, 1)))
CHE = dict(nino=1, c1='#fff1da', c2='#e8dcc0', manga='#fff1da', sombrero='#f2cf8a', pelo='#3a2418', corte='corto', piel='#eab088')
class CASA_:   # la cama vacía y un hilo verde en la puerta
    luz = (.35, -.80, .35); est = {**CASA, 'gan': 1.85, 'sombra': '#4a4a9a', 'media': '#7a6ab8', 'claro': '#c8b8ff', 'pielt': (.95, 1.2, 1.45)}
    def estilo(s, t): return s.est
class C1(CASA_):
    def monta(s):
        cuarto(True); cama((-.75, .9, 0)); farol((.92, 4.0, -.05), 2.0); caja('noche', (.9, 14, 2), (14, .1, 9), mat('#3a2a7a', luz=.8), 37); caja('calle', (.9, 6, -.1), (6, 7.6, .1), mat('#6a5a90'), 33)
        s.a = abuelo(lambda t: ABU(t, pos=(.92-.05*t, 1.9-.25*t, 0), giro=-.7, cab=(-.35, .10-.18*sm(1.2, 1.8, t), 0), ojo=1.1*par(t), paso=3.4*t if t < 1.6 else 5.44, zanc=.08)); lamp = linterna(s.a, 1)
        hilo(lambda t: (lambda u: np.stack([-.55+1.45*u+.18*np.sin(6*u), .1-0*u+3.4*u**1.3, .03+.0*u], -1))(np.linspace(0, 1, 60)), .028, col='#5cffd0', luz=1.)
    def cuadro(s, t): k = sm(0, D_[1], t); return (.05, -3.7+.6*k, 1.75-.1*k), (.0, 1, .95), 48, 0
class C2:   # sigue el hilo hasta la orilla… y se tira
    luz = (.50, -.72, .32); est = CALLE; TS = 1.55
    def monta(s):
        mirador(False, False); N.mar(mat('#ffffff'), -40, 40, 5, 90, -3.2, 3.4, 5, crece=.02); hilo(lambda t: (lambda u: np.stack([-1.6+1.75*u+.15*np.sin(9*u), -1.6+4.2*u, .06-2.6*np.maximum(0, u-.72)**1.4*4], -1))(np.linspace(0, 1, 60)), .028, col='#5cffd0', luz=1.); j = lambda t: max(0, t-s.TS)
        def po(t): w = 5.5*min(t, s.TS); y = -1.5+1.75*min(t, s.TS)+2.2*j(t); return ABU(t, pos=(.0+.1*min(t, 1.5), y, .06+2.6*j(t)-4.6*j(t)**2), giro=pi, incl=.12, paso=w if t < s.TS else 1.2, zanc=.17, mI=(.30, -.22, 1.42), rI=((0, 0, 1), (1, 0, 0)), viento=.8, dv=(.1, 1, .1))
        s.a = abuelo(po); sombrilla(lambda t: mano_m(s.a, t, 1), 1.15)
    def cuadro(s, t): return (.35, -5.4+.5*t, 1.6), (.12, 1.2, 1.35), 44, 0
    def estilo(s, t): return s.est
class C3:   # «¡Ay, Diosito!»
    luz = (.35, -.85, .12)
    def monta(s):
        R = random.Random(6); m = mat('#ffffff'); s.L = [N.nube((R.uniform(-9, 9), R.uniform(4, 18), R.uniform(-9, 9)), R.uniform(.9, 2.4), i, m) for i in range(36)]; s.z = [o.location.z for o in s.L]
        s.a = abuelo(lambda t: ABU(t, '0702', pos=(.12*sin(2.2*t), 0, 0), giro=.15+.15*sin(1.7*t), incl=-.05, cab=(0, .02, 0), mI=(.16, -.16, 1.76), rI=((0, 0, 1), (1, 0, 0)), mD=(-.50, -.18, 1.30), rD=((-.7, -.3, .5), (0, .8, .5)), ojo=.06 if t < 1.6 else 1.15, ceja=.95, viento=1.4, dv=(.1, .15, 1), paso=5*t, zanc=.14)); sombrilla(lambda t: mano_m(s.a, t, 1), 1.2)
    def cuadro(s, t):
        for o, z in zip(s.L, s.z): o.location.z = (z+5.5*t+9) % 18-9
        return (.1, -4.3, 1.55), (.05, 0, 1.62), 48, .05*sin(2*t)
    def estilo(s, t): return {**TORM, 'claro': '#fff0d8', 'pielt': (.92, 1.2, 1.45)}
class CAL:
    luz = (.55, -.70, .30); est = {**BAJO, 'niebla': (9, 60, .70)}; far = (.5, -.3, .9); fk = .55; caja_ = ((-3, -2.2, 0), (3, 7, 4.5)); nll = 230; vk = {}
    def monta(s): valle(**s.vk); tapa(17, 70, -12, 130, 9, 4); lluvia(s.caja_, s.nll, 9, .28, .004); s.gen()
    def estilo(s, t): return {**s.est, 'brillos': [(s.far, (1.6, 1.6, 1.6), '#ffb84a', s.fk)]} if s.far else s.est
HV = [(.4+i*.42, 1.0+.35*(i % 3), 2.2+.35*(i % 4)) for i in range(14)]
def vuelan(a, c=(.1, .2, .75)):
    for i, (g, v, w) in enumerate(HV): q = G.torno_v([(.03, -.02), (.12, -.04), (.13, 0), (.11, .055), (.06, .09), (.006, .10)], 12); G.malla('hvuela', q, caras(6, 12), None, mat(('#d8e4e0', '#c8c0dc', '#e8d8c0')[i % 3]), 47, lambda t, g=g, v=v, w=w: (lambda A, z: Mt((c[0]+v*cos(g)*A, c[1]+.6*v*sin(g)*A, z if A > 0 and z > .02 else (-3 if A == 0 else .02)), 0, 5*min(A, .9)))(a(t), c[2]+w*a(t)-3.6*a(t)**2))
class C4(CAL):   # el mismo carro de hongos
    T0 = .55; far = (1.6, .4, 1.); fk = .4
    def gen(s): a = lambda t: max(0, t-s.T0); carro((.1, .2, 0), .12); vuelan(a); s.a = abuelo(lambda t: ABU(t, pos=(-.05, .2, .10+3.0*max(0, 1-t/s.T0)+.10*math.exp(-5*a(t))*abs(sin(14*a(t)))), giro=.1, cab=(0, -.1+.25*golpe(t, s.T0, 1, 4), 0), mI=(.16, -.16, 1.70), rI=((0, 0, 1), (1, 0, 0)), mD=(-.44, -.2, 1.12), ceja=.9, ojo=1.1, boca=.7*(t < .8), viento=1.1*(t < .7)+.1, dv=(0, 0, 1))); sombrilla(lambda t: mano_m(s.a, t, 1), 1.2)
    def cuadro(s, t): g = golpe(t, s.T0, .09, 5); return (-.05, -5.2, 1.7+g), (-.05, 0, 1.25+g), 46, 0
class C5(CAL):   # «era el viento, ¿no?»
    def gen(s): Persona('nina', lambda t: ALB(t, '0703', pos=(0, .1, 0), giro=.15, cab=(.10, -.03, .06*sm(.2, .5, t)), ceja=-.55, ojo=.80*par(t, 1.5), sonrisa=-.35, mD=(.10, -.20, .66), mI=(-.10, -.23, .69), rD=((1, -.1, .1), (0, -1, .2)), rI=((-1, -.1, .1), (0, -1, .2)), codo=(1, -.3, -.6)), idx=200); guajolote((.75, .5, 0), -.3, LIC(giro=0, ojo=.4, ladea=.12), 1.1)
    def cuadro(s, t): k = sm(0, D_[5], t); return (.18, -2.7+.2*k, .95), (.16, 0, .86), 46, 0
class C6(CAL):   # «yo nací aquí, mija»
    far = (.0, -.3, 1.2)
    def gen(s): i = V_['0704'][1]+1.5; k = lambda t: sm(i, i+.4, t); s.a = abuelo(lambda t: ABU(t, '0704', pos=(-.10, .2, 0), giro=.10+.35*k(t), cab=(.05+.35*k(t), -.14*(1-k(t)), 0), ceja=.8, sonrisa=-.05, ojo=(.75+.25*k(t))*par(t, 1.3), mI=tuple(V(.31, -.10, .84)*(1-k(t))+V(.52, -.22, 1.12)*k(t)), rI=((.8, -.4, .2), (0, .3, 1)) if t > i+.15 else ((0, -.2, -1), (1, 0, 0))))
    def cuadro(s, t): k = sm(0, D_[6], t); return (.10, -2.75+.2*k, 1.35), (.10, 0, 1.36), 46, 0
class C7(CAL):   # «había dos…»
    far = (.4, -.3, 1.2)
    def gen(s): s.a = abuelo(lambda t: ABU(t, '0705', pos=(0, .2, 0), giro=.05, cab=(-.05, -.10-.05*sm(.5, 2, t), 0), ceja=.85, ojo=.7*par(t, 1.1)))
    def cuadro(s, t): k = sm(0, D_[7], t); return (.05, -1.95-.0+.45*k, 1.42), (.0, 0, 1.42), 46, 0
    def post(s, x, t, p): k = sm(D_[7]-.35, D_[7], t); return x*(1-k)+np.array([.93, .80, .58])*k
class REC:
    luz = (.45, -.70, .35); est = SEP
    def estilo(s, t): return s.est
    def post(s, x, t, p): x = sepia(x); k = 1-sm(0, .25, t); return x*(1-k)+np.array([.93, .80, .58])*k
class C8(REC):   # el niño Chente, con dos caracoles
    def monta(s):
        valle(); tapa(17, 70, -12, 130, 9, 4); lluvia(((-3, -2.2, 0), (3, 7, 4.5)), 200, 9, .28, .004); pozo((.95, 1.5, 0), 1.0)
        s.b = Gente(lambda t: E0(t, pos=(-.10, .2, 0), giro=.05, cab=(.35*sin(1.7*t), -.05-.12*abs(sin(1.7*t)), 0), mD=(-.22, -.24, .72), mI=(.22, -.24, .72), rD=((-.2, -.7, .3), (0, .3, 1)), rI=((.2, -.7, .3), (0, .3, 1)), ceja=.5, sonrisa=.3), 300, **CHE)
        for l in (-1, 1): caracol(lambda t, l=l: cuna(s.b, t, (l*.24+.03, -.29, .77), (.95*l, -.2, .1), .21), 80+4*(l > 0))
    def cuadro(s, t): k = sm(0, D_[8], t); return (.05, -2.6+.35*k, .95), (.05, 0, .84), 48, 0
class C9(REC):   # un día de cada quien
    luz = (-.4, -.7, .5); est = {**SEP, 'niebla': (60, 500, .7)}
    def monta(s):
        N.mar(mat('#ffffff'), -110, 110, 30, 320, -8, 12, 5, crece=.0022); f = lambda x, t: AR([-18+20*t-x+46, 105, 16+14*sin(.055*(20*t-x+46)+.6)]); s.b = ballena(f, aleta=lambda t: (-.15+.3*sin(2.6*t), .2), cola=lambda t: .3*sin(3*t))
    def cuadro(s, t): ola(s.b.m, 1.3, .55); ola(s.b.ma, 5, .4); return (0, -10, 16), (0, 105, 16), 46, 0
class C10(REC):   # «agarré uno, subí»
    luz = (-.45, -.55, .7); est = {**SEP, 'niebla': (7, 34, .8)}
    def monta(s):
        R = random.Random(12); m = mat('#ffffff'); [N.nube((R.uniform(-11, 11), R.uniform(6, 26), R.uniform(-6, 8)), R.uniform(1.4, 3.6), i, m) for i in range(30)]; [N.nube((-3.2+.75*i, 2.4+.2*(i % 2), -1.45+.50*i), (.85, .8, .55), i, m) for i in range(9)]
        s.b = Gente(lambda t: E0(t, pos=(-1.1+.62*t, 2.2, .45+.42*t+.03*abs(sin(6.2*t))), giro=pi/2-.35, mD=(-.13, -.16, .62), mI=(.15, -.16, .64), rD=((.5, -.6, .2), (-.3, 0, 1)), paso=6.2*t, zanc=.10, cab=(0, .12, 0), sonrisa=.8, ceja=.3), 300, **CHE); caracol(lambda t: cuna(s.b, t, (-.02, -.27, .68), (.9, -.4, .1), .24))
    def cuadro(s, t): return (-.1, -2.2, 1.2+.25*t), (-.2, 2, 1.35+.25*t), 42, 0
class C11(REC):   # el otro, al pozo
    luz = (.35, -.45, .85); est = {**SEP, 'gan': 1.15}
    def monta(s):
        n = 26; a = np.arange(n+1)*2*pi/n; v = np.vstack([np.stack([(1.25+.03*np.sin(9*a+i))*np.cos(a), (1.25+.03*np.sin(9*a+i))*np.sin(a), np.full(n+1, 3.2-i*.8)], -1) for i in range(16)]); obj('muro', v, [(i*(n+1)+j, i*(n+1)+j+1, (i+1)*(n+1)+j+1, (i+1)*(n+1)+j) for i in range(15) for j in range(n)], mat('#8a7a68'), 48)
        for i in range(12): z = 3-.72*i; tubo('junta', lambda t, z=z: (np.stack([1.22*np.cos(a), 1.22*np.sin(a), np.full(n+1, z)], -1), np.full(n+1, .02)), mat('#5a4a3c'), 6, 49, 'fondo')
        disco3((0, 0, -7.6), 1.4, (0, 0, 1), mat('#3a2e24'), 50); caracol(lambda t: (lambda k: Mt((.10*sin(3*t), .05, 1.6-.6*t-2.0*t*t), 1.5*t, 1.9*t, 1.2*t)@np.diag([.55, .55, .55, 1]))(0))
    def cuadro(s, t): return (.05, -.35, 4.6), (0, .02, -2), 46, .10*t
    def post(s, x, t, p): x = REC.post(s, x, t, p); return x*(1-sm(D_[11]-.7, D_[11]-.1, t))
class C12(CAL):   # «tenías ocho años»
    def gen(s): Persona('nina', lambda t: ALB(t, '0706', pos=(0, .1, 0), giro=-.2, cab=(-.10, .06, .07), ceja=.85, ojo=par(t, 1.9), sonrisa=-.05), idx=200)
    def cuadro(s, t): k = sm(0, D_[12], t); return (-.08, -2.0+.2*k, .95), (.0, 0, .98), 48, 0
class C13(CAL):   # «me quedé callado los otros sesenta»
    far = (.4, -.3, 1.2)
    def gen(s): s.a = abuelo(lambda t: ABU(t, '0707', pos=(0, .2, 0), giro=.10, cab=(.05-.10*sm(1.8, 2.4, t), .02-.20*sm(1.9, 2.6, t), 0), ceja=.85, sonrisa=.10-.2*sm(1.9, 2.4, t), ojo=(1-.45*sm(2, 2.6, t))*par(t, 1.6)))
    def cuadro(s, t): k = sm(0, D_[13], t); return (.04, -2.2+.45*k, 1.42), (.0, 0, 1.42), 46, 0
class C14(CAL):   # Bruno lo oyó todo y se va corriendo
    far = (.2, 1.0, 1.)
    def gen(s):
        casa_b((-1.55, 1.6, -.05), 2.4, 2.6, 2.2, 0, 1); h = lambda t: 13*max(0, t-.85); r = lambda t: sm(.75, 1.0, t)
        s.b = bruno(lambda t: BR(t, pos=(-.10+.15*r(t)+.35*max(0, t-.9), .35+2.6*max(0, t-.9), 0), giro=-.25+(pi-.1)*r(t), cab=(0, .04, 0), ceja=.9, sonrisa=-.45, ojo=1.05*(1-.2*sm(.3, .7, t)), incl=.15*r(t), paso=h(t) if t > .85 else None, zanc=.18, mD=(-.19, -.14-.12*sin(h(t))*r(t), .56), mI=(.19, -.14+.12*sin(h(t))*r(t), .56), viento=.3+.8*r(t), dv=(.1, -1, .1)))
    def cuadro(s, t): return (.35, -2.7, 1.0), (.15, .6, .86), 48, 0
class C15(CAL):   # «este perdón no es tuyo»
    far = (.1, -.3, 1.1)
    def gen(s): Persona('nina', lambda t: ALB(t, pos=(-.42, -.05, 0), giro=.9-.45*sm(.4, .8, t), cab=(.35, .30, 0), ceja=.8, ojo=1.05*par(t, 1), viento=.4), idx=200); s.a = abuelo(lambda t: ABU(t, '0708', pos=(.32, .25, 0), giro=-.45, cab=(-.20, -.18, 0), ceja=.6, sonrisa=.15, mD=(-.46, -.34, .94), rD=((-.7, -.4, -.2), (0, .2, 1))))
    def cuadro(s, t): k = sm(0, D_[15], t); return (-.02, -3.0+.25*k, 1.25), (.0, 0, 1.15), 46, 0
class POZ(CAL):   # junto al pozo, bajo la lluvia
    vk = dict(calle=2.4); far = (.1, -.6, 1.0); fk = .45; nll = 320; con = 1; dado = False
    def pb(s, t): return BR(t, pos=(-.42, -.62, .42), giro=.25, incl=.10, cab=(-.05, -.32, 0), ceja=.8, sonrisa=-.4, mD=(-.10, -.26, .56), mI=(.10, -.26, .56))
    def pa(s, t): return ABU(t, pos=(.42, -.58, 0), giro=-.45, cab=(-.15, -.14, 0), ceja=.7)
    def gen(s): pozo((0, .1, 0), 1.25); s.b = bruno(s.pb); s.a = abuelo(s.pa); s.mas()
    def mas(s): pass
    def cuadro(s, t): k = sm(0, s.dur, t); return (.0, -4.6+.4*k, 1.5), (.0, 0, 1.0), 46, 0
class C16(POZ):   # se sienta a su lado, sin sombrilla
    def pa(s, t): k = sm(.2, 1.5, t); j = sm(1.6, 2.1, t); return ABU(t, pos=(1.9-1.42*k, -.78, 0), giro=-pi/2+(pi/2-.35)*sm(1.3, 1.8, t), baja=.30*j, cab=(-.1, -.16, 0), ceja=.7, paso=8*t if t < 1.5 else None, zanc=.13)
class C17(POZ):   # «vengo a devolverte lo que es tuyo»
    def pb(s, t): i = V_['0709'][1]; k = sm(i+2.4, i+2.9, t); return BR(t, pos=(-.44, -.62, .42), giro=.25+.25*k, incl=.05, cab=(-.05+.35*k, -.28+.22*k, 0), ceja=.7, sonrisa=-.3, ojo=par(t, 1.1), mD=(-.10, -.26, .56), mI=(.10, -.26, .56))
    def pa(s, t): i = V_['0709'][1]; k = sm(i+2.0, i+2.6, t); return ABU(t, '0709', pos=(.46, -.78, 0), giro=-.40, baja=.30, cab=(-.25, -.12, 0), ceja=.7, sonrisa=.05, mD=tuple(V(-.12, -.30, .98)*(1-k)+V(-.22, -.40, 1.02)*k), mI=tuple(V(.12, -.30, .98)*(1-k)+V(-.0, -.42, 1.02)*k), rD=((.2, -.7, .3), (0, .3, 1)), rI=((-.2, -.7, .3), (0, .3, 1)))
    def mas(s): caracol(lambda t: cuna(s.a, t, tuple((V(*s.pa(t)['mD'])+V(*s.pa(t)['mI']))/2+V(-.02, -.02, .05)), (.9, -.2, .1), .24))
    def cuadro(s, t): k = sm(0, s.dur, t); return (.0, -4.1+.45*k, 1.35), (.0, 0, 1.02), 46, 0
class C18(POZ):   # ahora tiene los dos: pesan
    fk = .6; far = (-.0, -1., 1.05)
    def pb(s, t): g = .035*sm(1.05, 1.25, t)*(1+.2*sin(7*t)); return BR(t, pos=(0, 0, 0), giro=.0, incl=.05+.03*sm(1.05, 1.3, t), cab=(.12*sin(1.6*t), -.34, 0), ceja=.8, ojo=par(t, 1.6), mD=(-.17, -.27, .70-g), mI=(.17, -.27, .70-g), rD=((-.1, -.7, .3), (0, .3, 1)), rI=((.1, -.7, .3), (0, .3, 1)))
    def gen(s):
        s.b = bruno(s.pb); caracol(lambda t: cuna(s.b, t, (-.17, -.32, .75), (-.95, -.2, .1), .21)); caracol(lambda t: (lambda A: A+np.outer(V(.55, -.15, .30).tolist()+[0], [0, 0, 0, 1])*(1-sm(.55, 1.05, t)))(cuna(s.b, t, (.17, -.32, .75), (.95, -.2, .1), .21)), 84)
    def cuadro(s, t): k = sm(0, 2.5, t); return (.0, -1.7+.1*k, 1.25), (.0, -.15, .84), 46, 0
class C19(C18):   # «¿y si ahora yo me lo quedo todo?»
    def pb(s, t): return BR(t, '0710', pos=(0, 0, 0), giro=.25, cab=(.10, .04, 0), ceja=-.45, sonrisa=-.45, ojo=.9*par(t, 1.6), mD=(-.17, -.27, .67), mI=(.17, -.27, .67), rD=((-.1, -.7, .3), (0, .3, 1)), rI=((.1, -.7, .3), (0, .3, 1)))
    def gen(s): s.b = bruno(s.pb); [caracol(lambda t, l=l: cuna(s.b, t, (l*.17, -.32, .72), (l*.95, -.2, .1), .21), 80+4*(l > 0)) for l in (-1, 1)]
    def cuadro(s, t): k = sm(0, D_[19], t); return (.08, -1.95+.2*k, .92), (.0, 0, .92), 48, 0
class C20(POZ):   # «vas a dormir tan mal como yo»
    def pb(s, t): j = sm(D_[20]-1.7, D_[20]-1.1, t); return BR(t, pos=(-.44, -.62, .42), giro=.45-.4*j, cab=(.25-.2*j, .02-.30*j, 0), ceja=.4+.4*j, sonrisa=-.2, ojo=par(t, 1.1), mD=(-.15, -.26, .62), mI=(.15, -.26, .62), rD=((-.1, -.7, .3), (0, .3, 1)), rI=((.1, -.7, .3), (0, .3, 1)))
    def pa(s, t): j = sm(D_[20]-1.7, D_[20]-1.1, t); return ABU(t, '0711', pos=(.46, -.78, 0), giro=-.40+.3*j, baja=.30, cab=(-.25+.25*j, -.10+.15*j, 0), ceja=.7, sonrisa=.10, ojo=(1-.3*j)*par(t, 1.8), mD=(-.16, -.30, .84), mI=(.16, -.30, .84))
    def mas(s): [caracol(lambda t, l=l: cuna(s.b, t, (l*.15, -.31, .67), (l*.95, -.2, .1), .20), 80+4*(l > 0)) for l in (-1, 1)]
    def cuadro(s, t): k = sm(.3, D_[20], t); return (.0, -3.4-2.2*k, 1.35+.45*k), (.0, 0, 1.12-.05*k), 46, 0
    def post(s, x, t, p): return x*(1-sm(D_[20]-.4, D_[20], t))
arranca(globals())
