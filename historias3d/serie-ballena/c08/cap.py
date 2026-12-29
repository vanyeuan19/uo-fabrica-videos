"""Capítulo 8: La Chispa"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
def ALB(t, k=None, **q): return A0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, -.06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2), **q})
def ABU(t, k=None, **q): return C0(t, **{**dict(pos=(0, 0, 0), giro=0, cab=(0, .06, 0), boca=boca(k, t) if k else 0, viento=.12, sonrisa=.2, mD=(-.31, -.10, .84), rD=((0, -.2, -1), (-1, 0, 0)), ceja=.4), **q})
def BR(t, k=None, **q): return E0(t, **{**dict(boca=boca(k, t) if k else 0, mD=(-.19, -.14, .52), mI=(.19, -.14, .52), viento=.1, sonrisa=.1), **q})
def LIC(**k): return lambda t: {q: (v(t) if callable(v) else v) for q, v in k.items()}
def bruno(pose, idx=300): return Gente(pose, idx, **BRU)
def abuelo(pose, idx=100): return Persona('abuelo', pose, idx=idx)
def nina(pose): return Persona('nina', pose, idx=200)
class CV:
    """la cueva; la mamá es la pared del fondo"""
    luz = (.45, -.70, .45); lz = .0; ma = True; em = .8; ojom = (.10, 0, 0); br = [((0, 20, 8), (26, 26, 14), '#2a8af0', .35)]
    def ojo(s, t): return s.ojom
    def monta(s):
        s.H = cueva(s.lz)
        if s.ma: s.b = ballena(lambda x, t: AR([25-x, 40, 8.0+.35*sin(.9*t)-.0012*(x-24)**2]), aleta=lambda t: (-.62, .25), ojo=s.ojo); s.b.ke = 1.35
        s.gen()
    def antes(s, t): pass
    def cuadro(s, t):
        if s.ma: ola(s.b.m, 1.3, s.em*(1+.10*sin(1.5*t))); ola(s.b.ma, 5, .6)
        s.antes(t); return s.cam(t)
    def estilo(s, t): return {**CUE, 'brillos': s.bri(t)}
    def bri(s, t): return s.br
class C1:   # suben por una escalera de raíces hasta la panza de la nube
    luz = (.40, -.70, .40)
    def monta(s):
        valle(calle=3.4, charcos=False); s.te = tapa(19, 70, -14, 130, 8, 4, hueco=lambda x, y: 2.8*math.exp(-((x-.5)**2+(y-9)**2)/12)); lluvia(((-5, -4, 0), (5, 9, 9)), 300, 10, .3, .005); m = mat('#a890b8')
        s.f = lambda u, r=1.15: V(.5+r*cos(9*u-3.5), 9+r*sin(9*u-3.5), .2+17.5*u)
        for q in range(3): P_ = AR([V(.5+.42*cos(14*u+q*2.1), 9+.42*sin(14*u+q*2.1), 19*u-.3) for u in np.linspace(0, 1, 70)]); obj('raiz', anillos(P_, np.linspace(.42, .20, 70), k=10), caras(70, 10), m, 46)
        for i in range(46): p = s.f(i/46); d = p-V(.5, 9, p[2]); caja('escalon', p-d*.25-V(0, 0, .06), (1.15, .40, .10), m, 47, 9*i/46-3.5)
        u = lambda t, k: .16+.020*t+k; w = lambda t, k: 6*t+k
        def en_(t, k): p = s.f(u(t, k)); d = s.f(u(t, k)+.01)-p; return p+V(0, 0, .02), math.atan2(d[0], -d[1])
        nina(lambda t: (lambda e: ALB(t, pos=e[0], giro=e[1], cab=(0, .25, 0), paso=w(t, 0), zanc=.12))(en_(t, .085))); bruno(lambda t: (lambda e: BR(t, pos=e[0], giro=e[1], cab=(0, .25, 0), paso=w(t, 1), zanc=.12))(en_(t, .125))); abuelo(lambda t: (lambda e: ABU(t, pos=e[0], giro=e[1], cab=(0, .18, 0), paso=w(t, 2), zanc=.12))(en_(t, .03))); guajolote(lambda t: en_(t, .165)[0], lambda t: en_(t, .165)[1], LIC(giro=0, paso=lambda t: 9*t, ojo=.6), .95)
    def cuadro(s, t): k = sm(0, D_[1], t); return (-.2+.3*k, 1.2, 2.7+.5*k), (.5, 9, 5.3+.8*k), 56, 0
    def estilo(s, t): return {**BAJO, 'niebla': (14, 90, .6), 'gan': 1.8, 'brillos': [((.5, 9, 13), (5.5, 5.5, 8), '#3ab8ff', .9)]}
class C2(CV):   # «aquí duerme»
    def gen(s): nina(lambda t: ALB(t, '0802', pos=(-.55, .4, 0), giro=pi-.35+.0*t, cab=(-.1, .30, 0), viento=.2)); bruno(lambda t: BR(t, pos=(.15, .1, 0), giro=pi, cab=(0, .38, 0))); abuelo(lambda t: ABU(t, pos=(.95, .5, 0), giro=pi+.2, cab=(0, .22, 0)))
    def cam(s, t): k = sm(0, D_[2], t); return (.1, -4.6+.6*k, .9), (.0, 20, 5.8), 54, 0
class C3(CV):   # «¿y eso?»
    def gen(s): k = lambda t: sm(.2, .5, t); bruno(lambda t: BR(t, '0803', pos=(0, .1, 0), giro=.35, cab=(.15, -.04, 0), ceja=.8, ojo=1.1, mI=tuple(V(.19, -.14, .52)*(1-k(t))+V(.30, -.34, .80)*k(t)), rI=((.4, -.9, .1), (0, .3, 1)) if t > .3 else ((0, -.25, -1), (1, 0, 0))))
    def cam(s, t): return (.12, -2.0, .92), (.04, 0, .92), 50, 0
class CH(CV):
    """con la Chispa: s.M, s.po"""
    e = 1.5
    def po(s, t): return dict(aleta=.18*sin(2.2*t), cola=.25*sin(2.4*t), ojo=par(t, .8))
    def gen(s): s.c = Chispa(s.M, s.po); s.mas()
    def mas(s): pass
class C4(CH):   # algo pequeño respira
    def M(s, t): return chm((0, 3.2, 1.02+.05*sin(2.2*t)), .45, -.05, 0, 1.5)
    def po(s, t): k = sm(1.15, 1.5, t); return dict(ojo=.04+.96*k*(1-.95*(1.72 < t < 1.80)), aleta=-.25+.05*sin(2.2*t), cola=.08*sin(2*t))
    def cam(s, t): k = sm(0, 2.2, t); return (.5, -2.2+.6*k, 1.2), (.05, 3, 1.05), 44, 0
class C5(CV):   # «¡tuvo una bebé!»
    def gen(s): nina(lambda t: ALB(t, '0804', pos=(0, .1, .06*abs(sin(8*t))*(t < 1)), giro=-.1, cab=(-.05, -.04, 0), ceja=.9, sonrisa=1, ojo=1.15*par(t, 1.6), mD=(-.10, -.23, .80), mI=(.10, -.23, .80), rD=((.3, -.4, .9), (-.6, -.6, 0)), rI=((-.3, -.4, .9), (.6, -.6, 0))))
    def cam(s, t): return (-.05, -1.95, .98), (.0, 0, .97), 50, 0
class C6(CH):   # estornuda una burbuja de luz
    T0 = 1.75; ma = False
    def M(s, t): a = sm(1.1, 1.6, t)*(t < s.T0); g = golpe(t, s.T0, .10, 4); k = sm(0, .9, t); return chm((.0, 4.2-1.5*k+(.35*math.exp(-3*(t-s.T0)) if t > s.T0 else 0), 1.05+.06*sin(2.2*t)), .10*sin(t), .22*a-(.20*math.exp(-4*(t-s.T0)) if t > s.T0 else 0)+g, .08*sin(1.6*t), 1.35)
    def po(s, t): return dict(ojo=1.05 if t < 1.1 else (.10 if t < s.T0+.25 else 1.1*par(t, .2)), aleta=.1+.35*(t > s.T0)*math.exp(-3*max(0, t-s.T0)), cola=.3*sin(3*t), mira=(0, .3*(t > s.T0+.3)))
    def pb(s, t): a = max(0, t-s.T0); return V(.05+.5*a*.6, 1.45-1.0*a*.5, .95+1.15*a) if t >= s.T0 else V(0, 0, -5)
    def mas(s): bolita(s.pb, .17); s.M2 = [mat(c, luz=1.25) for c in ('#7ff0ff', '#ffd27a', '#ff9ad0', '#a8ffb8')]; s.hs = [(o, s.H.index(o.data.materials[0])) for o in bpy.data.objects if o.type == 'MESH' and o.data.materials and o.data.materials[0] in s.H]
    def antes(s, t):
        for o, i in s.hs: k = s.T0+.12+.045*math.hypot(o.location.x, o.location.y); d = np.linalg.norm(np.mean([v.co[:] for v in list(o.data.vertices)[:4]], 0)[:2]); o.data.materials[0] = s.M2[i] if t > s.T0+.10+.045*d else s.H[i]
    def cam(s, t): k = sm(0, 1, t); return (.15, -2.7+.2*k, 1.0), (.0, 2, 1.12), 50, 0
    def bri(s, t): p = s.pb(t); a = max(0, t-s.T0); return s.br+([(tuple(p), (1.8, 1.8, 1.8), '#ffe08a', .8), ((0, 5, 1), (14, 14, 5), '#7fd8ff', .35*sm(0, .6, a))] if a > 0 else [])
class LU(CV):
    lz = 1.25; br = [((0, 20, 8), (26, 26, 14), '#2a8af0', .35), ((0, 5, 1), (14, 14, 5), '#7fd8ff', .30)]
class C7(LU):   # «¡Chispa!»
    def gen(s): bruno(lambda t: BR(t, '0805', pos=(-.05, .1, 0), giro=.15, incl=-.05, cab=(.05, .06, .05*sin(9*t)), ceja=.8, sonrisa=1, ojo=1.1 if t < .9 else .12, mI=(.30, -.22, 1.04), rI=((.2, -.4, .9), (0, .8, .3)))); bolita(lambda t: V(.42+.12*t, -.1, .95+.22*t), .11)
    def cam(s, t): return (.08, -2.0, .92), (.05, 0, .92), 50, 0
    def bri(s, t): return s.br+[((.42+.12*t, -.1, .95+.22*t), (1.1, 1.1, 1.1), '#ffe08a', .6)]
class C8(LU):   # «con razón andaba tan cansada»
    luz = (.35, -.9, .08)
    def gen(s): abuelo(lambda t: ABU(t, '0806', pos=(0, .2, 0), giro=-.15, cab=(-.10, .10+.02*sin(5*t)*hab('0806', t), .03), ceja=.75, sonrisa=.3, ojo=par(t, 1.4)))
    def cam(s, t): k = sm(0, D_[8], t); return (-.06, -2.2+.2*k, 1.40), (.0, 0, 1.42), 46, 0
class C9(LU):   # mamá e hija
    em = .55
    def ojo(s, t): return (.42*(1-.93*math.exp(-((t-3.0)/.16)**2)), -.10, -.22)
    def gen(s): s.c = Chispa(lambda t: chm((1.2-.5*sm(0, 4, t), 24, 4.4+.25*sin(1.3*t)), -.75, .18, .10*sin(1.1*t), 2.6), lambda t: dict(ojo=par(t, .4), aleta=.2*sin(2*t), cola=.3*sin(2.2*t)))
    def cam(s, t): k = sm(0, D_[9], t); return (.6, .5+1.6*k, 4.6), (.4, 40, 9.2), 40, 0
class C10(LU):   # «no nos dejó. No le alcanza»
    def gen(s): nina(lambda t: ALB(t, '0807', pos=(0, .1, 0), giro=.2, cab=(.05-.1*sm(1.1, 1.5, t), .05-.18*sm(1.2, 1.7, t), 0), ceja=.9, sonrisa=-.1, ojo=par(t, .9)))
    def cam(s, t): k = sm(0, D_[10], t); return (.05, -2.05+.3*k, .96), (.0, 0, .98), 48, 0
class JU(LU):
    """el juego: la bolita sube a la mamá y baja"""
    per = 1.9; ini = .2
    def fase(s, t): return ((t-s.ini)/s.per) % 1
    def pb(s, t): u = s.fase(t); k = 1-abs(2*u-1); return V(-.6+1.2*k, 9+16*k, 3.15+5.4*k+2.2*sin(pi*k))
    def ojo(s, t): return (.55, .0, -.12+.16*sin(2*pi*s.fase(t)))
    def M(s, t): u = s.fase(t); return chm((-.9, 9.6, 1.9+.25*math.exp(-((u if u < .5 else 1-u)/.10)**2)), .35, .62, .05*sin(2*t), 1.7)
    def gen(s): bolita(s.pb, .42); s.c = Chispa(s.M, lambda t: dict(ojo=1.05, aleta=.25*sin(6*t), cola=.35*sin(5*t), mira=(0, .3))); s.mas()
    def mas(s): pass
    def bri(s, t): return s.br+[(tuple(s.pb(t)), (4.5, 5, 4.5), '#ffe08a', .75)]
class C11(JU):   # la levanta con la nariz; la mamá se la regresa
    def cam(s, t): k = sm(0, 4, t); return (.9-.3*k, -3.4+.4*k, 2.4), (-.1, 14, 5.0), 46, 0
class C12(LU):   # «¡háganlo otra vez!»
    def gen(s): nina(lambda t: ALB(t, '0808', pos=(0, .1, .05*abs(sin(8*t))*(t > 1)), giro=-.05, cab=(0, .02+.10*sin(3.3*t), 0), mira=(0, -.3*sin(3.3*t)), ceja=.95, sonrisa=.8, ojo=1.18, mD=(-.26, -.16, .92), mI=(.26, -.16, .92), rD=((-.2, -.5, .8), (0, .8, .4)), rI=((.2, -.5, .8), (0, .8, .4))))
    def cam(s, t): k = sm(0, D_[12], t); return (.0, -2.1+.55*k, .98), (.0, 0, 1.02), 48, 0
    def bri(s, t): return s.br+[((0, -.9, 1.3+.5*sin(3.3*t)), (1.2, 1.2, 1.2), '#ffe08a', .55)]
class C13(JU):   # sube… baja
    per = 2.2; ini = .1
    def mas(s): nina(lambda t: ALB(t, pos=(-.35, -.2, 0), giro=pi, cab=(0, .15+.25*(1-abs(2*s.fase(t)-1)), 0))); bruno(lambda t: BR(t, pos=(.45, -.1, 0), giro=pi, cab=(0, .15+.25*(1-abs(2*s.fase(t)-1)), 0)))
    def cam(s, t): return (.0, -3.6, 1.0), (.0, 14, 4.6), 54, 0
class C14(LU):   # «¿a dónde se va?»
    def gen(s): nina(lambda t: ALB(t, '0809', pos=(-.40, 0, 0), giro=.75-.2*sm(1, 2, t), cab=(.2, -.02, 0), ceja=.7, sonrisa=.4, ojo=1.1*par(t, 1.8), mI=(.30, -.24, .84), rI=((.4, -.5, .7), (0, .7, .5)))); bruno(lambda t: BR(t, pos=(.46, .15, 0), giro=-.65, cab=(-.1, -.02, .05), ceja=.3, ojo=par(t, 1)))
    def cam(s, t): return (.0, -3.0, 1.0), (.02, 0, .86), 46, 0
class C15(LU):   # «¿yo qué voy a saber?»
    def gen(s): k = lambda t: sm(.1, .35, t); bruno(lambda t: BR(t, '0810', pos=(0, .1, 0), giro=-.2, cab=(-.05, -.02, .10*k(t)), ceja=.9, sonrisa=-.1, ojo=1.1*par(t, 1.8), mD=tuple(V(-.19, -.14, .52)*(1-k(t))+V(-.36, -.18, .80)*k(t)), mI=tuple(V(.19, -.14, .52)*(1-k(t))+V(.36, -.18, .80)*k(t)), rD=((-.8, -.4, .3), (0, .2, 1)), rI=((.8, -.4, .3), (0, .2, 1))))
    def cam(s, t): return (-.05, -2.1, .92), (.0, 0, .90), 50, 0
class C16(LU):   # «¡nadie sabe! Ella lo guarda»
    def gen(s): nina(lambda t: ALB(t, '0811', pos=(0, .1, 0), giro=.05, cab=(.10*sin(2.2*t), -.04, .04*sin(3*t)), ceja=.8, sonrisa=.6, ojo=1.12*par(t, 1.5), mD=(-.28, -.22, .80+.10*sin(5*t)), mI=(.28, -.22, .80-.10*sin(5*t)), rD=((-.4, -.6, .6), (0, .7, .5)), rI=((.4, -.6, .6), (0, .7, .5))))
    def cam(s, t): k = sm(0, D_[16], t); return (.0, -2.1+.35*k, .96), (.0, 0, .96), 48, 0
class C17:   # la idea: el sol pasa de arriba a abajo
    luz = (-.35, -.75, .45)
    def u(s, t): return sm(D_[17]*.28, D_[17]*.80, t)
    def ps(s, t): u = s.u(t); return V(-10+34*u, 150, 62-82*u-10*sin(pi*u)*-1)
    def monta(s):
        N.cerro((-26, 160, 34), 11.5, 26, mat('#5b4aa0'), 5, mp=mat('#3f8f86')); N.pueblo((-26, 160, 34.3), 10.6, 22, .95, 4, ((-2.2, 1.2, 0), 1.05)); m = mat('#ffffff'); hu = lambda x, y: -40*math.exp(-((x-7)/15)**4) if y < 400 else 0
        for i in range(120): R = random.Random(i); x = R.uniform(-55, 60); y = R.uniform(138, 185); abs(x-9) > 11 and N.nube((x, y, R.uniform(4, 12)), R.uniform(7, 12), i, m)
        caja('piso', (0, 200, -52), (400, 220, 2), mat('#4a665e'), 33); caja('fondo', (0, 262, -24), (500, 2, 62), mat('#6f949a', luz=.85), 34); R = random.Random(2); L = []
        for i in range(60): x, y = R.uniform(-45, 60), R.uniform(120, 190); h = R.uniform(3, 5); caja('c', (x, y, -51+h/2), (4.6, 4.4, h), mat(CAB[i % 5]), 31, R.uniform(-.4, .4)); L.append((x, y, -49.8+h, .75))
        a, F = bolas(L, 1); obj('luces', a, F, mat('#ffd27a', luz=2.), 65); bolita(s.ps, 6.2, luz=2.4); f = lambda x, t: AR([-30+62*s.u(t)-.0*x-(x-24)*.86, 172, 34-66*s.u(t)+(x-24)*.42+1.5*sin(1.2*t)]); s.b = ballena(f, aleta=lambda t: (-.15+.2*sin(2*t), .2), cola=lambda t: .25*sin(2.2*t))
    def cuadro(s, t): ola(s.b.m, 1.3, 1.1); ola(s.b.ma, 5, .7); return (0, -10, 8), (0, 150, 5), 48, 0
    def estilo(s, t): u = s.u(t); p = s.ps(t); return {**NOCHE, 'sol': None, 'niebla': (150, 900, .4), 'emk': 1.1, 'gan': 1.35, 'brillos': [(tuple(p), (34, 60, 30), '#ffb84a', .85)]}
class C18(LU):   # un ancla de hierro atraviesa el techo
    T0 = .55; em = .6
    def ojo(s, t): return (.15+.85*sm(.2, .5, t), .1, .2)
    def gen(s):
        s.c = Chispa(lambda t: chm((-1.5, 6.5, 1.4), .55, .25, 0, 1.4), lambda t: dict(ojo=1.2, aleta=-.2+.05*sin(20*t), cola=.1, mira=(0, .5))); IR = mat('#8a8aa8')
        def A(t): a = max(0, t-s.T0); z = 14-11.5*sm(s.T0, s.T0+.16, t) if a > 0 else 16; return Mt((.9, 6.0, z+.10*golpe(t, s.T0+.16, 1, 5)), .5, .05*sin(6*a), 0)
        rtubo('ancla', [(0, 0, 0), (0, 0, 3.0)], .13, IR, 46, A); rtubo('ancla', bez((-1.15, 0, .85), (-.75, 0, -.25), (.75, 0, -.25), (1.15, 0, .85), 18), np.r_[.05, np.full(16, .14), .05], IR, 46, A); rtubo('ancla', [(-.6, 0, 2.6), (.6, 0, 2.6)], .09, IR, 46, A); rtubo('cuerda', [(0, 0, 3.0), (0, 0, 16)], .07, mat('#e8c98a'), 47, A)
        R = random.Random(3); m = mat('#ffffff'); s.tr = [(N.nube((0, 0, -9), .5, i, m), R.uniform(-3, 4.5), R.uniform(-1.5, 1.5), R.uniform(.25, .8), R.uniform(0, 2.5)) for i in range(22)]
    def antes(s, t):
        a = max(0, t-s.T0)
        for o, x, y, r, z in s.tr: o.location = (.9+x*min(1, .3+a), 6+y, 11+z-5*a-4*a*a if a > 0 else -20); q = r*(1-.0*a); o.scale = (q, q, q)
    def cam(s, t): g = .05*ruido(27*t)*(t > s.T0)*math.exp(-1.5*max(0, t-s.T0)); return (.2+g, -3.8, 1.4+g), (.0, 7, 3.7+g*2), 50, g*.3
    def post(s, x, t, p): i = round((t-s.T0-.14)*FPS); return T.impacto(x, '#0c1040', '#d8f4ff', .62, .55, t, i == 1) if i in (0, 1) else x
class C19(LU):   # «Engracia»
    luz = (.35, -.9, .08)
    br = [((0, 20, 8), (26, 26, 14), '#f07a3a', .20)]
    def gen(s): abuelo(lambda t: ABU(t, '0812', pos=(0, .2, 0), giro=.1, cab=(0, .20-.22*sm(.25, .6, t), 0), mira=(0, -.4*(1-sm(.25, .6, t))), ceja=-.7, sonrisa=-.4, ojo=.9))
    def cam(s, t): k = sm(0, D_[19], t); return (.04, -2.1+.7*k, 1.44), (.0, 0, 1.46), 44, 0
    def post(s, x, t, p): return x*(1-sm(D_[19]-.3, D_[19], t))
arranca(globals())
