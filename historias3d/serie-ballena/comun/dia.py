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
def cae_torre(n0, pivote=(1.15, 9.2, 0)):
    """junta los objetos de la torre; devuelve f(ángulo) que la inclina hacia +X"""
    from mathutils import Matrix; L = [(o, o.matrix_world.copy()) for o in bpy.data.objects if o.type == 'MESH' and o.name.split('.')[0] in ('tbase', 'tcorn', 'tcab', 'tcor2', 'ttecho', 'tpta', 'disco', 'tmarca', 'taguja', 'talon', 'tarco')]; A = Matrix.Translation(pivote)
    def f(a):
        R = A@Matrix.Rotation(a, 4, 'Y')@A.inverted()
        for o, m in L: o.matrix_world = R@m
    return f
def tijeras(M, abre=lambda t: .3, e=1., idx=560):
    """tijeras de relojera: el eje en el origen, puntas hacia +X"""
    AC_ = mat('#d8e0f0'); RO = mat('#c4246f')
    for l in (-1, 1):
        Q = lambda t, l=l: M(t)@np.block([[AR3(l*abre(t)), np.zeros((3, 1))], [np.zeros((1, 3)), 1]]); v = AR([(-.10, -.014*l, z) for z in (-.006, .006)]+[(-.10, .014*l, z) for z in (-.006, .006)]+[(.10, .020*l, z) for z in (-.005, .005)]+[(.34, 0, 0)]+[(.10, -.004*l, z) for z in (-.005, .005)])*e; v[:, 2] += .008*l*e
        rig('hoja', v, [(0, 2, 4, 6, 7), (1, 8, 6, 5, 3), (2, 3, 5, 4), (4, 5, 6), (0, 7, 8, 1), (7, 6, 8), (0, 1, 3, 2)], AC_, idx, Q); a = np.linspace(0, 2*pi, 19); rtubo('ojot', np.stack([-.17+.075*np.cos(a), -.045*l+.055*np.sin(a), 0*a+.008*l], -1)*e, .015*e, RO, idx+1, Q, 8)
def sombra_b(f, al, largo=1.9, dire=(0, -1), idx=36, col='#8a6a7a'):
    """sombra de Bruno en el piso; al(t) 0..1 levanta el brazo izquierdo"""
    d = V(*dire, 0); d = d/np.linalg.norm(d); u = V(-d[1], d[0], 0); m = mat(col); el = lambda x, y, a, b, n=26: AR([(x+a*cos(q), y+b*sin(q)) for q in np.arange(n)*2*pi/n])
    def bra(t, l): k = al(t) if l > 0 else 0; a = -1.25+2.35*k; p = AR([l*.11, .58]); q = p+AR([l*cos(a), sin(a)])*.34; n = AR([-sin(a)*l, cos(a)]); return np.vstack([p-n*.045, p+n*.045, q+n*.03, q+AR([l*cos(a), sin(a)])*.03, q-n*.03])
    P_ = [lambda t: AR([(-.10, 0), (-.03, 0), (-.03, .32), (.03, .32), (.03, 0), (.10, 0), (.10, .36), (-.10, .36)]), lambda t: AR([(-.20, .30), (.20, .30), (.12, .60), (.05, .67), (-.05, .67), (-.12, .60)]), lambda t: el(0, .80, .150, .145), lambda t: bra(t, -1), lambda t: bra(t, 1)]
    for j, L in enumerate(P_): din('sombra', lambda t, L=L, j=j: (lambda q: V(*f(t))+q[:, :1]*u*1.25+q[:, 1:]*largo*d+V(0, 0, .010+.0006*j))(L(t)), m, [tuple(range(len(L(0))))], idx, 'fondo')
def reloj_sol(p=(0, 0, 0), e=1., idx=62):
    x, y, z = p; torno('pie', [(.16*e, 0), (.16*e, .06*e), (.06*e, .12*e), (.05*e, .62*e), (.12*e, .70*e)], p, mat('#a08ab8'), 18, idx); torno('cara', [(.30*e, .70*e), (.32*e, .74*e), (.30*e, .78*e), (.01, .78*e)], p, mat('#f0dca8'), 30, idx+1); obj('gnomon', V(*p)+e*AR([(0, .10, .78), (0, -.16, .78), (0, .10, 1.02), (.018, .10, .78), (.018, -.16, .78), (.018, .10, 1.02)]), [(0, 1, 2), (5, 4, 3), (0, 3, 4, 1), (1, 4, 5, 2), (2, 5, 3, 0)], mat('#c4246f'), idx+2, False)
    for i in range(8): a = pi+(i-3.5)*.38; caja('raya', (x+.24*e*sin(a), y+.24*e*cos(a), z+.782*e), (.02*e, .07*e, .006), mat('#5b2350'), idx+3, -a)
OCASO = [{**TARDE}, {**TARDE, 'sombra': '#6a4aa0', 'media': '#e8786a', 'claro': '#ffc890', 'nieblac': '#ff9a6a', 'cielo': [(-.3, '#ff9a4a'), (.0, '#ff8a3a'), (.12, '#ff6a4a'), (.32, '#e04a7a'), (.62, '#6a3a9a'), (1, '#2a2a7a')], 'pal': {20: ('#7a3a9a', '#ff7a5a', '#ffd08a', '#d04a8a')}},
    {**TARDE, 'sombra': '#5a4ab0', 'media': '#f08ac0', 'claro': '#ffd0e0', 'nieblac': '#ff9ad0', 'cielo': [(-.3, '#ffb0c0'), (.0, '#ff90b8'), (.12, '#f070c8'), (.32, '#b060e0'), (.62, '#5a4ac8'), (1, '#20307a')], 'pal': {20: ('#6a4ab8', '#f080c8', '#ffd8e8', '#a860d8')}},
    {**TARDE, 'sombra': '#3a5ab0', 'media': '#8ab8e0', 'claro': '#f0ffe8', 'nieblac': '#90e8d8', 'cielo': [(-.3, '#fff0b0'), (.0, '#c8f8c0'), (.10, '#70e8d0'), (.30, '#50a8f0'), (.58, '#7a5ae0'), (1, '#2a2080')], 'pal': {20: ('#4a5ac0', '#70c8e0', '#f4ffe0', '#8a70e0')}}]
def ocaso(u):
    """u 0..3: tarde, naranja, rosa, y un color sin nombre"""
    i = min(2, int(u)); return mezcla(OCASO[i], OCASO[i+1], float(np.clip(u-i, 0, 1)))
VIVO = {**TARDE, 'trazo': '#3a2a3a', 'niebla': (16, 120, .45), 'nieblac': '#ffe8b0', 'sombra': '#7a8ab0', 'media': '#f0d8a0', 'claro': '#fff6d8', 'cielo': [(-1, '#ffe8b0'), (0, '#ffe0a0'), (.3, '#ffd0a0'), (1, '#d0a8c8')], 'pal': {20: ('#a890c0', '#ffd0a0', '#fff6dc', '#e0a8b0')}, 'suaves': (20, 70, 76), 'sin_rim': (20, 70, 76)}
