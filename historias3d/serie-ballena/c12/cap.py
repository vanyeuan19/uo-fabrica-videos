"""Capítulo 12: El primer atardecer"""
import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from dia import *
AA = lambda i, x, y, g=0, **k: (ABA[i], poste_(lambda t, k=k: {**dict(pos=(x, y, 0), giro=g, ojo=par(t, i*.9+.4)), **{q: (v(t) if callable(v) else v) for q, v in k.items()}}))
eng = lambda pose, idx=60: Gente(pose, idx, **ENG)
def orilla(casas=False): mirador(False, False); N.mar(mat('#ffffff'), -60, 60, 8, 160, -4, 5, 5, crece=.007)
class OR:
    luz = (-.42, -.78, .45); u0 = u1 = 0; tinte = None
    def monta(s): orilla(); s.gen()
    def cuadro(s, t): return s.cam(t)
    def estilo(s, t): E = {**ocaso(s.u0+(s.u1-s.u0)*sm(0, s.dur, t)), 'sol': None}; return E
class C1:   # la ballena se levanta con el sol encima; todos aguantan la respiración
    luz = (-.35, -.80, .40)
    def monta(s):
        orilla(); f = lambda x, t: AR([46-x, 105-.10*x, 8+17*sm(.1, 4.2, t)+1.0*sin(.9*t+.04*x)-.0024*(x-46)**2]); s.b = ballena_b(f, None, aleta=lambda t: (-.25+.35*sin(1.7*t), .25), cola=lambda t: .3*sin(1.7*t)); s.ps = lambda t: tuple(AR([46-48, 100, 8+17*sm(.1, 4.2, t)+17.5+1.0*sin(.9*t+1.9)])); bolita(s.ps, 8.5, luz=2.4)
        gente([(W_[i], (lambda t, x=x, y=y: E0(t, pos=(x, y, .03), giro=pi, cab=(0, .10+.14*sm(.5, 4, t), 0), viento=.5))) for W_, i, x, y in ((VEC, 0, -1.55, .3), (ABA, 1, -.80, -.2), (ABA, 0, .75, .1), (VEC, 1, 1.5, -.3))], 400); nina(lambda t: ALB(t, pos=(-.18, -.7, .05), giro=pi, cab=(0, .15+.12*sm(.5, 4, t), 0), viento=.6)); bruno(lambda t: BR(t, pos=(.24, -.65, .05), giro=pi, cab=(0, .15+.12*sm(.5, 4, t), 0)))
    def cuadro(s, t): ola(s.b.m, 1.3, 1.35); ola(s.b.ma, 5, 1.2); k = sm(0, 4.5, t); return (.0, -5.8+.4*k, 1.6), (.0, 20, 5.6+.7*k), 54, 0
    def estilo(s, t): p = s.ps(t); return {**TARDE, 'sol': None, 'niebla': (60, 520, .5), 'emk': 1.2, 'brillos': [(p, (32, 40, 26), '#ffb84a', .8)]}
class C2(OR):   # «¿se lo lleva?»
    def gen(s): gente([(VEC[1], poste_(lambda t: dict(pos=(0, .1, .05), giro=.25, boca=boca('1202', t), cab=(.05, .10, 0), ceja=.9, ojo=1.1, sonrisa=-.3))), (VEC[2], poste_(lambda t: dict(pos=(-.95, 1.0, .05), giro=.1, cab=(0, .12, 0), ceja=.8, ojo=1.1))), (ABA[0], poste_(lambda t: dict(pos=(.95, 1.1, .05), giro=-.1, cab=(0, .12, 0), ceja=.8, ojo=1.1)))])
    def cam(s, t): return (.05, -2.4, 1.42), (.0, 0, 1.42), 48, 0
class C3(OR):   # «espérense. Miren.»
    u1 = .5
    def gen(s): k = lambda t: sm(.9, 1.3, t); nina(lambda t: ALB(t, '1203', pos=(0, .1, .05), giro=.05+.25*k(t), cab=(.05+.2*k(t), .02+.06*k(t), 0), ceja=.4, sonrisa=.5, ojo=1.05*par(t, 1.8), viento=.6, mD=(-.30, -.30, .92), rD=((-.3, -.3, 1), (0, -1, .3)), mI=tuple(V(.17, -.12, .60)*(1-k(t))+V(.38, -.14, 1.02)*k(t)), rI=((.7, -.2, .6), (0, .6, .7)) if t > 1.05 else ((0, -.25, -1), (1, 0, 0))))
    def cam(s, t): k = sm(0, D_[3], t); return (.05, -2.2+.2*k, 1.0), (.03, 0, 1.0), 48, 0
class C4:   # el sol toca la nube: naranja, rosa… y un color sin nombre
    luz = (-.10, .80, .30)
    def z(s, t): return .165-.235*sm(.2, 5.4, t)
    def monta(s):
        m = mat('#ffffff'); N.mar(m, -170, 170, 26, 700, -16, 14, 5, crece=.0026); orilla_ = N.cerro((0, -4.0, -.25), 7.2, 30, mat('#7a5a90'), 8, cae=.4, mp=mat('#4a5a80')); f = lambda x, t: AR([40-x*.86, 300, 34-46*sm(.2, 5.6, t)+(46-x)*-.20+2*sin(.8*t+.03*x)]); s.b = ballena(f, aleta=lambda t: (-.15+.2*sin(1.4*t), .25), cola=lambda t: .3*sin(1.4*t))
        gente([(W_[i], (lambda t, x=x, y=y: E0(t, pos=(x, y, .03), giro=pi, cab=(0, .08, 0), viento=.5))) for W_, i, x, y in ((VEC, 0, -1.3, .3), (ABA, 1, -.62, -.1), (ABA, 0, .72, .1), (VEC, 1, 1.35, .3))], 400); nina(lambda t: ALB(t, pos=(-.16, -.45, .05), giro=pi, cab=(0, .08, 0), viento=.7)); bruno(lambda t: BR(t, pos=(.24, -.4, .05), giro=pi, cab=(0, .08, 0)))
    def cuadro(s, t): ola(s.b.m, 1.3, 1.1); ola(s.b.ma, 5, 1.); k = sm(0, 6, t); return (.0, -6.2-.5*k, 1.7), (.0, 60, 6.5), 44, 0
    def estilo(s, t):
        u = 3*sm(.7, 5.4, t); E = ocaso(u); c = [('#fff6d0', '#ffd25a', '#ff8a3a'), ('#ffe8a0', '#ff9a3a', '#ff4a3a'), ('#ffe0c0', '#ff80a0', '#f050c0'), ('#fffbe0', '#d0ffb0', '#60e8d0')]; i = min(2, int(u)); q = float(np.clip(u-i, 0, 1)); co = tuple(hexm(a, b, q) for a, b in zip(c[i], c[i+1]))
        return {**E, 'gan': 1.25, 'sol': dict(dir=(.0, 1, s.z(t)), r=9.5, c=co, halo=.9, k=1.2), 'rayos': .28, 'abraza': .15, 'niebla': (80, 700, .6), 'emk': 1.}
class CAR(OR):
    luz = (.25, -.92, .20)
class C5(CAR):   # «¿qué es eso?»
    u0 = 1.6; u1 = 2.2
    def gen(s): eng(lambda t: EN(t, '1204', pos=(0, .1, .05), giro=.1, cab=(.0, .08, .04), ceja=.9, ojo=1.15*par(t, 2), sonrisa=.15, mD=(-.10, -.28, 1.10), mI=(.10, -.28, 1.10), rD=((.4, -.2, .8), (.2, 1, 0)), rI=((-.4, -.2, .8), (-.2, 1, 0)), viento=.4))
    def cam(s, t): k = sm(0, D_[5], t); return (.05, -2.2+.2*k, 1.38), (.0, 0, 1.39), 48, 0
class C6(CAR):   # «no sé, Engracia. Nunca había pasado»
    luz = (.25, -.95, .06); u0 = 2.1; u1 = 2.8
    def gen(s): abuelo(lambda t: ABU(t, '1205', pos=(-.05, .15, .05), giro=.15, cab=(.20*(1-sm(.9, 1.4, t)), .08, 0), ceja=.6, sonrisa=.45, ojo=par(t, 1.6), viento=.5, sombrero=None)); eng(lambda t: EN(t, pos=(.95, .5, .05), giro=-.1, cab=(-.1, .10, 0), ceja=.7, sonrisa=.2, viento=.4), 700)
    def cam(s, t): k = sm(0, D_[6], t); return (.10, -2.4+.15*k, 1.42), (.12, 0, 1.42), 48, 0
class VA:
    """el valle recibe la luz: k(t) va de lluvia a sol"""
    luz = (.45, -.75, .30)
    def k(s, t): return 1.
    def monta(s): valle(**getattr(s, 'vk', {})); s.te = tapa(17, 70, -12, 130, 9, 4) if getattr(s, 'techo', True) else []; s.gen()
    def cuadro(s, t): return s.cam(t)
    def estilo(s, t): return {**mezcla({a: b for a, b in BAJO.items() if a != 'cirros'}, {a: b for a, b in VIVO.items() if a != 'cirros'}, float(s.k(t))), 'sol': None}
class C7(VA):   # por el hueco entra la luz; se quita la lluvia
    luz = (.10, -.60, .75)
    def k(s, t): return sm(.6, 2.4, t)
    def gen(s):
        s.z = [(o.location.x, o.location.y, tuple(o.scale)) for o in s.te]; s.ll = lluvia(((-3, -2.2, 0), (3, 9, 6)), 260, 9, .28, .005)
        gente([(ABA[i % 4], (lambda t, x=x, y=y, g=g, i=i: (lambda k: E0(t, pos=(x, y, 0), giro=g, cab=(0, .26*k, 0), mD=tuple(V(-.24, -.10, .78)*(1-k)+V(-.34, -.34, 1.30)*k), mI=tuple(V(.24, -.10, .78)*(1-k)+V(.34, -.34, 1.30)*k), rD=((-.2, -.5, .8), (0, .8, .6)) if k > .3 else ((0, -.25, -1), (-1, 0, 0)), rI=((.2, -.5, .8), (0, .8, .6)) if k > .3 else ((0, -.25, -1), (1, 0, 0)), sonrisa=.9*k, ojo=1.1))(sm(1.0+.2*i, 1.6+.2*i, t)))) for i, (x, y, g) in enumerate(((-.62, 3.0, .3), (.60, 3.5, -.3), (-.1, 5.0, 0), (-1.2, 6.4, .3), (1.2, 6.0, -.3)))], 400)
    def cam(s, t):
        k = sm(.4, 2.8, t); s.ll.hide_render = t > 2.0
        for o, (x, y, e) in zip(s.te, s.z): d = V(x, y-16); r = np.linalg.norm(d)+1e-6; q = 26*k*math.exp(-(r/34)**2); o.location.x, o.location.y = x+d[0]/r*q, y+d[1]/r*q; j = 1-.55*k*math.exp(-(r/40)**2); o.scale = tuple(a*j for a in e)
        return (.0, -3.6+.4*sm(0, 3.7, t), 1.2), (0, 8, 3.6), 56, 0
    def post(s, x, t, p): k = sm(.5, 1.6, t)*(1-.5*sm(2.4, 3.6, t)); return haz(hoyo(x, .5, .22, .04+.55*sm(.4, 2.6, t), .015+.16*sm(.4, 2.6, t), '#fff6cc', k*.9), .5, .22, .95, .05+.5*sm(.4, 2.6, t), .1+.75*sm(.4, 2.6, t), '#ffe08a', .45*k)
class C8:   # el círculo pintado se enciende; la abuela se ríe: ella ya lo había dicho
    luz = (.40, -.85, .30)
    def monta(s):
        caja('escuela', (0, 2.0, 1.8), (9, .2, 4.4), mat('#dcd0b0'), 38); caja('zoclo', (0, 1.88, .25), (9, .06, .6), mat('#5a8098'), 39); circulo((-.30, 1.88, 1.95), .80, luz=lambda: 1.25); caja('piso', (0, 0, -.30), (20, 14, .5), mat('#8a9a80'), 33); caja('jamb', (1.0, 1.9, 1.0), (.95, .12, 2.0), mat('#4a3a44'), 40); caja('hueco', (1.0, 1.86, .95), (.75, .10, 1.85), mat('#2a2234'), 41); [hongo((x, 1.5, -.05), e, c) for x, e, c in ((-1.6, 1.1, '#d8e4e0'), (-1.35, .7, '#c8c0dc'))]
        k = lambda t: sm(.2, 1.0, t); s.a = Gente(lambda t: E0(t, pos=(.95-.62*k(t), 1.35-.75*k(t), .012*abs(sin(13*t))*(t > 1.5)), giro=-.25, paso=7*t if t < 1 else None, zanc=.07, incl=.05, cab=(-.05, .02+.05*sin(13*t)*(t > 1.5), .05), sonrisa=1, ojo=.08 if t > 1.5 else .9, boca=.65*(t > 1.5), ceja=.5, mD=(-.12, -.28, 1.02), mI=(.14, -.27, 1.0), rD=((.6, -.3, .5), (0, -1, .3)), rI=((-.6, -.3, .5), (0, -1, .3))), 60, c1='#a08aa8', c2='#66708a', corte='chongo', pelo='#e8e2f0', chal='#b8c4c8', piel='#e6bda0', h=.25)
    def cuadro(s, t): k = sm(0, 3.2, t); return (.05, -2.5+.25*k, 1.35), (.05, 1, 1.38), 48, 0
    def estilo(s, t): k = sm(0, 1.0, t); return {**mezcla({a: b for a, b in BAJO.items() if a != 'cirros'}, {a: b for a, b in VIVO.items() if a != 'cirros'}, .35+.65*float(k)), 'sol': None, 'brillos': [((-.30, 1.9, 1.95), (1.9, 1.2, 1.9), '#ffd25e', .55*k)]}
class C9:   # Chispa recibe el sol del otro lado, con la nariz, como la bolita
    luz = (-.35, -.75, .50); T0 = 1.35
    def ps(s, t): u = sm(0, s.T0, t); a = max(0, t-s.T0); return V(-9*(1-u)+0*a, 52, 30-17.2*u+3.2*sin(min(pi, a*2.2))*(a > 0))
    def monta(s): tapa(33, 120, 10, 200, 14, 4); caja('piso', (0, 120, -20), (400, 300, 2), mat('#7aa080'), 33); R = random.Random(2); [caja('c', (R.uniform(-50, 50), R.uniform(70, 130), -17.6), (4.6, 4.4, R.uniform(3, 5)), mat(CAB[i % 5]), 31, R.uniform(-.4, .4)) for i in range(50)]; bolita(s.ps, 4.6, luz=2.4); s.c = Chispa(lambda t: chm((1.0, 53, 5.0-.9*golpe(t, s.T0, .5, 4)+.4*sin(2*t)), .40, .60, .06*sin(2*t), 6.0), lambda t: dict(ojo=1.1, mira=(0, .3), aleta=.3*sin(4*t), cola=.4*sin(4*t)), estrella=1)
    def cuadro(s, t): return (0, 6, 4), (0, 52, 8.5), 40, 0
    def estilo(s, t): p = s.ps(t); return {**VIVO, 'niebla': (60, 330, .5), 'gan': 1.35, 'brillos': [(tuple(p), (17, 20, 17), '#ffd25e', .85)]}
class C10(OR):   # «cuando aquí se mete, allá sale»
    u0 = 2.9; u1 = 3
    def gen(s): nina(lambda t: ALB(t, '1206', pos=(0, .1, .05), giro=-.10, cab=(.0, -.02-.04*sm(1.4, 1.9, t), .04), ceja=.3, sonrisa=.8, ojo=par(t, 1.5), viento=.6, mD=(-.10, -.24, .70), mI=(.10, -.24, .70), rD=((.8, -.4, .2), (0, .2, 1)), rI=((-.8, -.4, .2), (0, .2, 1))))
    def cam(s, t): k = sm(0, D_[10], t); return (-.03, -2.2+.3*k, .98), (.0, 0, .99), 48, 0
class PL(VA):
    techo = False
    luz = (.45, .55, .55); al = lambda s, t: sm(1.6, 2.1, t)*(.8+.2*cos(6*(t-2.1))*(t > 2.1))
    def monta(s):
        VA.monta(s)
        for o in bpy.data.objects:
            n = o.name.split('.')[0]
            if n in ('piso', 'camino'): o.data.materials[0] = mat({'piso': '#a8c49a', 'camino': '#d8cca8'}[n])
    def gen(s): s.p = (0, .4, 0); sombra_b(lambda t: s.p, s.al, 1.9, (-.30, -1), col='#7a7288'); bruno(s.pb)
    def pb(s, t): k = s.al(t); a = -1.25+2.35*k; return BR(t, pos=s.p, giro=-.2, cab=(-.05, -.32, 0), ceja=.7, ojo=1.1*par(t, 1), sonrisa=.2+.5*k, mI=(.105+.30*cos(a), -.10, .79+.30*sin(a)), rI=((cos(a), 0, sin(a)), (0, -1, 0)))
class C11(PL):   # levanta un brazo; la sombra también
    luz = (.50, -.70, .32)
    def cam(s, t): k = sm(0, 3.4, t); return (.55-.3*k, -3.5, 2.75-.2*k), (-.02, -.15, .42), 46, 0
class C12(PL):   # «no muerde»
    luz = (.45, -.78, .30); al = lambda s, t: 0
    def pb(s, t): i = V_['1207'][1]; return BR(t, '1207', pos=s.p, giro=.1, cab=(.0, -.30+.32*sm(i-.25, i+.05, t), 0), ceja=.4, sonrisa=.75, ojo=par(t, 1.9) if t < i+1.3 else .08, mD=(-.19, -.14, .52), mI=(.19, -.14, .52))
    def cam(s, t): k = sm(0, D_[12], t); return (.05, -1.75+.15*k, .95), (.0, .4, .93), 48, 0
class NO:
    """el mirador, de noche, días después"""
    luz = (.50, -.80, .20); est = CERCA; casas = True; rs = (.0, .55, .02)
    def monta(s): mirador(s.casas); reloj_sol(s.rs, 1.05); s.gen()
    def cuadro(s, t): return s.cam(t)
    def estilo(s, t): return s.est
class C13(NO):   # «llegas tarde»
    def gen(s): eng(lambda t: EN(t, '1208', pos=(-.50, .30, .06), giro=.35, cab=(.35*sm(.8, 1.2, t), -.02, 0), ceja=-.15, sonrisa=.35, ojo=par(t, 1.4))); a = lambda t: min(1., t/1.15); nina(lambda t: {**(corre_(t) if t < 1.15 else ALB(t, sonrisa=.6, viento=.7, boca=.35*abs(sin(5*t))*(t < 2.2))), **dict(pos=(1.7-1.25*a(t), -1.2+1.2*a(t), .06), giro=-pi/2-.5 if t < 1.05 else -.7)})
    def cam(s, t): return (.0, -3.9+.06*t, 1.3), (.0, 0, 1.08), 48, 0
class C14(NO):   # «entonces llego temprano»
    def gen(s): nina(lambda t: ALB(t, '1209', pos=(.10, 0, .06), giro=-.35, cab=(-.1, .02, .06*sm(1.8, 2.2, t)), ceja=.4, sonrisa=.9, ojo=par(t, 1.7), mI=(.18, -.12, .62), mD=(-.22, -.24, .78), rD=((-.2, -.6, .8), (0, .8, .4)), viento=.7)); eng(lambda t: EN(t, pos=(-.72, .45, .06), giro=.55, cab=(.15, -.05, 0), sonrisa=.35+.35*sm(2.4, 2.9, t), ceja=.1))
    def cam(s, t): k = sm(0, D_[14], t); return (.05, -2.4+.15*k, 1.05), (-.05, 0, 1.06), 50, 0
SOPN = lambda t: dict(mD=(-.085, -.24, .91+.004*sin(40*t)), mI=(.085, -.24, .91+.004*sin(40*t)), rD=((.5, -.75, .15), (-.55, -.3, .4)), rI=((-.5, -.75, .15), (.55, -.3, .4)), codo=(1., .1, -.6), sopla=True, ojo=.06)
def toca(per, idx=80): return caracol(lambda t: conch(per, t, .32, -.13, .935, .21), idx)
def ondas(x, cx, cy, t, col):
    h, w = x.shape[:2]; Y, X_ = np.mgrid[0:h, 0:w]; r = np.hypot((X_/w-cx)*w/h, Y/h-cy); m = np.zeros((h, w))
    for i in range(6): q = (t*.62+i/6*.75) % .75; m += np.exp(-((r-q-.06-.006*np.sin(8*np.arctan2(Y/h-cy, X_/w-cx)+9*t))/.0045)**2)*(1-q/.75)
    return x+(1-x)*np.clip(m, 0, 1)[..., None]*np.asarray(T.H(col))*.85
class C15(NO):   # Alba toca
    def gen(s): toca(nina(lambda t: ALB(t, pos=(0, 0, .06), giro=.40, incl=-.05, cab=(0, .08, 0), viento=.9, **SOPN(t))))
    def cam(s, t): return (.10, -2.3+.1*t, 1.05), (.05, 0, 1.06), 48, 0
    def post(s, x, t, p): return ondas(x, .63, .47, t, '#5cffd0')
class C16(VA):   # de abajo, Bruno contesta
    techo = True; vk = dict(charcos=False); luz = (.50, -.80, .20)
    def k(s, t): return .0
    def gen(s): toca(bruno(lambda t: BR(t, pos=(0, .1, 0), giro=-.40, incl=-.05, cab=(0, .08, 0), viento=.6, **SOPN(t))))
    def cam(s, t): return (-.10, -2.2+.1*t, .98), (-.05, 0, 1.0), 48, 0
    def estilo(s, t): return {**BAJO, 'gan': 1.65, 'niebla': (10, 80, .65), 'cielo': [(-1, '#3a3a7a'), (0, '#4a4a9a'), (.3, '#2a2a6a'), (1, '#1a1a4a')], 'nieblac': '#4a4a9a', 'sombra': '#4a4a90', 'media': '#8a80c0', 'pal': {20: ('#2a2a6a', '#4a4a9a', '#7a78c8', '#3a3a80')}}
    def post(s, x, t, p): return ondas(x, .37, .47, t, '#ffd25e')
class C17:   # la ballena sube con su cría
    luz = (-.45, -.55, .55)
    def monta(s):
        N.mar(mat('#ffffff'), -130, 130, 16, 430, -14, 12, 5, crece=.0026); s.za = lambda t: 34*sm(.0, 3.0, t); f = lambda x, t: AR([36-.72*x, 150-.1*x, -34+s.za(t)+.62*(60-x)+1.4*sin(.05*x+1.5*t)]); s.b = ballena_b(f, None, aleta=lambda t: (.1+.35*sin(2.4*t), .2), cola=lambda t: .4*sin(2.4*t-1)); s.c = Chispa(lambda t: chm((13+2*sin(t), 118, -20+31*sm(.35, 3.0, t)), -.55, .55, .10*sin(2*t), 7.5), lambda t: dict(ojo=1.1*par(t, .5), aleta=.45*sin(5*t), cola=.5*sin(5*t)), estrella=1)
    def cuadro(s, t): ola(s.b.m, 1.3, 1.45); ola(s.b.ma, 5, 1.4); k = sm(0, 3.2, t); return (0, -14, 7), (2, 130, 12+10*k), 44, 0
    def estilo(s, t): k = sm(.2, 3, t); return {**mezcla({a: b for a, b in NOCHE.items() if a != 'cirros'}, {a: b for a, b in ALBA.items() if a != 'cirros'}, .35+.65*float(k)), 'sol': dict(dir=(-.10, 1, -.06+.13*k), r=8, c=SOLC, halo=.9, k=1.2), 'niebla': (70, 560, .6), 'emk': 1.3, 'rayos': .25}
class AM(NO):
    est = {**ALBA, 'sol': None, 'pielt': (1., 1.08, 1.16), 'gan': 1.35, 'sombra': '#7a5ab0', 'media': '#f0a0a0', 'claro': '#ffe0b0', 'niebla': (45, 420, .6), 'corte': (.12, .16), 'corte2': (.60, .66), 'suaves': (20, 70), 'sin_rim': (20, 70)}; luz = (-.45, -.78, .40); casas = False
class C18(AM):   # «¡muy buenos días, comadres!»
    def gen(s):
        def pa(t): k = sm(.15, .5, t); return ABU(t, '1210', pos=(0, .1, .06), giro=.05, cab=(.0, .10, -.05), sonrisa=1, ceja=.6, ojo=par(t, 1.5), viento=.7, mI=tuple(V(.33, -.12, .88)*(1-k)+V(.235, -.20, 1.52)*k), rI=((-.75*k, -.1, .75), (.3, .2, 1)) if k > .5 else ((0, -.2, -1), (1, 0, 0)), sombrero=((.25*k, -.10*k, .46*k), .34*k) if k > .001 else None)
        abuelo(pa)
    def cam(s, t): return (.05, -2.7, 1.45), (.03, 0, 1.48), 48, 0
class C19(AM):   # la Chispa pasa junto al mirador; en la aleta, la estrella verde y chueca
    def gen(s):
        M = lambda t: chm((-2.9+1.55*t, 2.6, 1.25+.10*sin(2*t)), pi/2-.30, .06*sin(2*t), -.22, 1.05); Chispa(M, lambda t: dict(ojo=1.1 if not 1.6 < t < 1.75 else .06, mira=(-.4, 0), aleta=.30+.10*sin(2.6*t), cola=.35*sin(3*t)), estrella=-1); s.ne = nina(lambda t: ALB(t, pos=(.55, .05, .06), giro=pi-.5+.9*sm(.8, 2.6, t), cab=(-.1, .08, 0), sonrisa=1, mI=(.30, -.12, 1.05+.05*sin(9*t)), rI=((.2+.3*sin(9*t), 0, 1), (0, .9, 0)), viento=1.))
    def cam(s, t): k = sm(0, 3.2, t); return (.0, -3.9, 2.2), (.05, 1.6, 1.15), 50, 0
class C20:   # lo traen entre todos
    luz = (-.40, -.70, .50)
    def monta(s):
        N.cerro((-27, 170, 22), 11.5, 24, mat('#d8a98f'), 5, mp=mat('#7cc49a')); N.pueblo((-27, 170, 22.3), 10.6, 24, .95, 4, ((-2.2, 1.2, 0), 1.05)); m = mat('#ffffff'); R = random.Random(4)
        for i in range(90): x = R.uniform(-62, 62); y = R.uniform(140, 200); abs(x-12) > 14 and N.nube((x, y, R.uniform(-4, 4)), R.uniform(6, 11), i, m)
        caja('piso', (0, 200, -48), (400, 220, 2), mat('#8ab080'), 33); caja('fondo', (0, 262, -26), (500, 2, 48), mat('#ffe0a0', luz=.9), 34); L = []
        for i in range(60): x, y = R.uniform(-45, 50), R.uniform(125, 190); h = R.uniform(3, 5); caja('c', (x, y, -47+h/2), (4.6, 4.4, h), mat(CAB[i % 5]), 31, R.uniform(-.4, .4)); L.append((x, y, -45.8+h, .75))
        a, F = bolas(L, 1); obj('luces', a, F, mat('#ffd27a', luz=2.), 65); D = D_[20]; s.w = lambda t: 1.55-1.85*t/D
        s.ps = lambda t: V(4+14*cos(s.w(t)*1.6+.2), 128, 10+40*sin(s.w(t)*1.6+.2)); f = lambda x, t: (lambda a: AR([3+28*cos(a), 142, 8+38*sin(a)]))(s.w(t)*1.6+.55+(x-46)*.0185); s.b = ballena_b(f, None, aleta=lambda t: (-.1+.3*sin(1.8*t), .2), cola=lambda t: .3*sin(1.8*t)); bolita(s.ps, 6.0, luz=2.4)
        s.c = Chispa(lambda t: (lambda a: chm((4+13*cos(a), 112, 6+30*sin(a)), -(a+pi/2)*0-.6*cos(a), .3*sin(a), .15*sin(2*t), 5.0))(s.w(t)*1.6-.75), lambda t: dict(ojo=1.1*par(t, .4), aleta=.4*sin(4*t), cola=.4*sin(4*t)), estrella=1); petalos(240, ((-40, 90, -40), (40, 140, 60)), 6, .6, viento=(4, 0))
    def cuadro(s, t): ola(s.b.m, 1.3, 1.35); ola(s.b.ma, 5, 1.2); k = sm(0, D_[20], t); return (0, -14-10*k, 8), (0, 150, 6), 47, 0
    def estilo(s, t): p = s.ps(t); E = mezcla({a: b for a, b in ALBA.items() if a != 'cirros'}, TARDE, .75); return {**E, 'sol': None, 'gan': 1.3, 'suaves': (20, 70), 'sin_rim': (20, 70), 'niebla': (150, 900, .4), 'emk': 1.2, 'brillos': [(tuple(p), (34, 60, 30), '#ffb84a', .8)]}
    def post(s, x, t, p): return x*(1-sm(D_[20]-.5, D_[20], t))
arranca(globals())
