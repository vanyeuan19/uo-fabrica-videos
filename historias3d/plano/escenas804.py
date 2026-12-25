"""804 · 10 inventos por accidente. Cada escena se registra con @e(frases, luz); f(z, t, d, m) como en escenas801."""
from motor import *
import escenas801 as V8
from escenas801 import pared, acerca, camina, PIEL, NINO, TIA, TIO, COC, MAMA, HOY, INV, COL
SC = []; HIST = set(); TAGS = {}; _c = [0]
NOM = {1: '10 · El pegamento', 2: '9 · El resorte', 3: '8 · La masita', 4: '7 · El teflón', 5: '6 · La paleta', 6: '5 · La ensalada', 7: '4 · Las papas', 8: '3 · El velcro', 9: '2 · Las notitas', 10: '1 · Los nachos'}
def e(ks, x=540, y=1050, h=1):
    def w(f):
        k = ks.split(); f.__name__ = 's'+k[0]; SC.append((f, k, (x, y))); c = int(k[0][:-2]) if len(k[0]) > 2 else 0
        if c: TAGS[f.__name__] = NOM[c]
        if h: HIST.add(f.__name__)
        return f
    return w
def P(ropa, pant='#3b3a4c', piel=PIEL, pelo='#4a2c1f', **k): return dict(ropa=ropa, pant=pant, piel=piel, pelo=pelo, **k)
COO = P('#eef0f2', '#3d4a66', camisa='#cfe0ee', corbata='#c8453a', pelo='#6a4a30', lentes='#24242c'); AYU = P('#eef0f2', '#54486a', piel='#c98d64', pelo='#20140f', camisa='#f0d9a0', corbata='#2f8f8a')
RIC = P('#c9803c', '#33415e', camisa='#f3ead6', corbata='#2f5f8f'); BET = P('#e0567a', falda='#c23a62', pelo='#8a4a26', peinado='largo'); GENTE = [P('#3f8f8a'), P('#e0a93a', falda='#c98a2c', pelo='#20140f', peinado='largo', piel='#b97f57'), P('#7a5fb0', pelo='#8a5a30'), P('#d8583f', falda='#a83e33', peinado='chongo'), P('#4f7fc0', piel='#a8704c', pelo='#1c120e'), P('#5fa05a', pelo='#d8d2c8', bigote='#d8d2c8')]
KAY = P('#f0a03c', falda='#3f7fb0', pelo='#7a4426', peinado='chongo'); NIN = [dict(NINO, ropa=c, gorra=None, pelo=h, piel=p, peinado=q) for c, h, p, q in (('#e2473c', '#2b1912', PIEL, 'nino'), ('#ffd166', '#6b3a20', '#b97f57', 'largo'), ('#4fb0c8', '#c98a3c', PIEL, 'nino'), ('#8f63d8', '#20140f', '#a8704c', 'largo'))]
FRA = dict(NINO, ropa='#3f9fc0', gorra='#c8453a'); PAP = P('#3f9fc0', '#4a3a34', bigote='#5a3524', pelo='#5a3524'); CES = P('#f6f2ea', '#22242e', camisa='#ffffff', corbata='#1c1c24', pelo='#1c1210', bigote='#1c1210', piel='#d3a37f'); RICO = P('#2b2f4a', '#22253a', ancho=150, pelo='#d8d2c8', bigote='#d8d2c8', camisa='#ffffff', corbata='#c8453a', gorra='#1c1e30')
CRU = P('#f6f2ea', '#4a5260', piel='#8f5f3f', pelo='#1c120e', gorra='#ffffff', mandil='#dfe6ea'); GEO = P('#5f8f4a', '#6a4a30', pelo='#7a4a26', gorra='#3f5f38', bigote='#7a4a26'); SIL = P('#eef0f2', '#3d4a66', pelo='#d0a050', camisa='#bcd8ea', corbata='#e0a93a', lentes='#24242c'); ART = P('#4f7fc0', '#33363f', pelo='#5a3524', camisa='#f3ead6', corbata='#e2473c', bigote='#5a3524')
NAC = P('#f8f4ec', '#1f2230', piel='#c08a5c', pelo='#1c120e', camisa='#ffffff', corbata='#c8262e', bigote='#1c120e'); SEN = [P('#ff7f6a', falda='#e0604c', pelo='#c98a3c', peinado='largo'), P('#4fb8b0', falda='#38988f', pelo='#6b3a20', peinado='chongo'), P('#f2b53c', falda='#d0932a', pelo='#8a3a20', peinado='largo')]
ARC = ['#e2473c', '#ff9a3c', '#ffd166', '#4fb06a', '#3f8fd0', '#8f63d8']
def luz(z, t, x=540, y=1080, r=1050, c='#ffe6bc', b='#2f3272', f=.82, p=18): z.sombra([(x, y, r, c, 1)], b, f); z.polvo(t, p) if p else None
def txt(z, c, x, y, n, col='#ffffff', a=1.0, borde=0, f='Poppins'):
    z.c.save(); z.c.select_font_face(f, 0, 1); z.c.set_font_size(n); w = z.c.text_extents(c).x_advance; z.c.move_to(x-w/2, y); z.c.text_path(c)
    if borde: z.col('#1a1838', a); z.c.set_line_width(borde); z.c.stroke_preserve()
    z.col(col, a); z.c.fill(); z.c.restore()
def cuarto(z, a, b, piso, y=1500, rayas=0):
    pared(z, a, b, piso, y)
    if rayas: [z.rect(i*120, 0, 56, y-16, mez(a, '#ffffff', .12), 0, .5) for i in range(10)]
def mesa(z, y=1260, col='#a86a42', x=60, w=960, al=300): z.rect(x+40, y+30, 40, al, mez(col, '#000000', .3)); z.rect(x+w-80, y+30, 40, al, mez(col, '#000000', .3)); z.rect(x, y, w, 44, col, 12); z.rect(x, y+34, w, 12, mez(col, '#000000', .3), 6)
def lab(z, t, a='#4f86a8', b='#31567e'):
    cuarto(z, a, b, '#5c5470'); z.rect(60, 780, 420, 18, '#7a5a48'); z.rect(620, 700, 400, 18, '#7a5a48')
    for i, (x, y) in enumerate(((90, 780), (180, 780), (280, 780), (390, 780), (650, 700), (750, 700), (850, 700), (940, 700))): c = ARC[i % 6]; h = 80+26*(i % 3); z.poli([(x+14, y-h), (x+40, y-h), (x+40, y-h*.6), (x+62, y), (x-8, y), (x+14, y-h*.6)], '#cfe4ee', .85); z.poli([(x+2, y-h*.32), (x+52, y-h*.32), (x+62, y), (x-8, y)], c)
def gota(z, x, y, r, col, a=1.0): z.curva([(x, y-r*1.7), (x+r*.85, y-r*.1), (x+r*.6, y+r*.8), (x, y+r), (x-r*.6, y+r*.8), (x-r*.85, y-r*.1)], col, a)
def frasco(z, x, y, s_=1, col='#ffd166', tapa='#e2473c'): z.en(x, y, s_); z.rect(-70, -200, 140, 200, col, 22); z.poli([(-46, -196), (46, -196), (16, -260), (-16, -260)], col); z.poli([(-20, -256), (20, -256), (7, -340), (-7, -340)], tapa); z.rect(-70, -140, 140, 80, '#ffffff', 0, .9); gota(z, 0, -94, 22, '#3f8fd0'); z.fin()
def reloj_(z, x, y, r, t=0): z.circ(x, y, r, '#e0a93a'); z.circ(x, y, r*.84, '#fff8e8'); z.lin([(x, y), (x+r*.5*math.sin(t), y-r*.5*math.cos(t))], r*.09, '#2b2f4a'); z.lin([(x, y), (x+r*.3, y+r*.2)], r*.11, '#2b2f4a')
def taza(z, x, y, s_=1, col='#e2473c', a=0): z.en(x, y, s_, a); z.arco(58, -44, 30, -1.5, 1.5, 15, col); z.rect(-60, -96, 120, 104, col, 20); z.rect(-60, -96, 120, 18, mez(col, '#ffffff', .4), 9); z.fin()
def llave(z, x, y, s_=1, a=0): z.en(x, y, s_, a); z.circ(0, 0, 44, '#e0a93a'); z.circ(0, 0, 20, '#2f3272'); z.rect(36, -10, 130, 20, '#e0a93a', 6); z.rect(120, 6, 16, 30, '#e0a93a'); z.rect(146, 6, 16, 24, '#e0a93a'); z.fin()
def multitud(z, y, n, t, esc=1.0, brinca=0, x0=60, x1=1020, boca='son', mira=None, sem=0):
    for i in range(n): x = x0+(x1-x0)*(i+.5)/n; r = GENTE[(i+sem) % 6]; u = abs(onda(t, 5, i*1.3))*brinca; gente(z, x, y-60*u, r, t, esc=esc, mira=(1 if x < 540 else -1) if mira is None else mira, brb=(2.4+.2*onda(t, 7, i), .4) if brinca else (.25, .5), bra=(2.2, .5) if brinca and i % 2 else (.1, .3), boca=boca)
def confeti(z, t, n=70, sem=3):
    q = random.Random(sem)
    for i in range(n): x = q.uniform(0, W)+40*onda(t, q.uniform(1, 3), i); y = (q.uniform(0, H)+t*q.uniform(160, 380)) % H; z.en(x, y, 1, t*q.uniform(-4, 4)+i); z.rect(-11, -6, 22, 12, ARC[i % 6], 3); z.fin()
def coraz(z, x, y, r, col='#ff5c8a', a=1.0): z.curva([(x, y+r), (x-r, y-r*.1), (x-r*.55, y-r*.85), (x, y-r*.4), (x+r*.55, y-r*.85), (x+r, y-r*.1)], col, a)
def quiz(z, t, k, x, y, c='¡!', n=120, col='#ffd166'): u = reb(k, k+.4, t); (z.en(x, y+8*onda(t, 3), u), txt(z, c, 0, 0, n, col, 1, 18), z.fin()) if u > 0 else None
def sello(z, t, k, c, x, y, n=70, col='#e2473c', rot=-.14):
    u = t-k
    if u > 0: q = 1+1.3*(1-s(0, .16, u)); z.en(x, y, q, rot); z.c.select_font_face('Poppins', 0, 1); z.c.set_font_size(n); w = z.c.text_extents(c).x_advance; z.rect(-w/2-34, -n*.95, w+68, n*1.45, '#fff8e8', 16, .94); z.c.new_path(); z.c.rectangle(-w/2-24, -n*.85, w+48, n*1.25); z.col(col); z.c.set_line_width(8); z.c.stroke(); txt(z, c, 0, n*.12, n, col); z.fin()
def anio(z, t, k, c, x=540, y=700, col='#ffd166'): u = reb(k, k+.45, t); (z.en(x, y, u), txt(z, c, 0, 0, 190, col, 1, 26), z.fin()) if u > 0 else None
# ---------- intro ----------
def nacho(z, x, y, r, a=0, queso=1, ch=1): z.en(x, y, 1, a); z.curva([(0, -r), (r*.9, r*.6), (0, r*.78), (-r*.9, r*.6)], '#f0b23c'); z.curva([(0, -r*.6), (r*.6, r*.4), (r*.1, r*.62), (-r*.55, r*.42)], '#ffd84a') if queso else None; (z.circ(0, r*.12, r*.22, '#3f9a4a'), z.circ(0, r*.12, r*.10, '#e6f2c0')) if ch else None; z.fin()
def espiral(z, p0, p1, alto, n=14, r=70, cols=None, g=9):
    """resorte en arco entre dos puntos"""
    N = n*14; q = []
    for i in range(N+1): u = i/N; x = p0[0]+(p1[0]-p0[0])*u; y = p0[1]+(p1[1]-p0[1])*u-alto*math.sin(math.pi*u); a = u*n*6.2832; q.append((x+r*math.cos(a), y+r*.32*math.sin(a)))
    for i in range(0, N, 7): z.lin(q[i:i+8], g, (cols or ['#c8d2dc', '#8f9cab'])[(i//7) % len(cols or [0, 0])])
@e('001', h=0)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#5a2fa0', 1), (.55, '#e0487a', 1), (1, '#ff9a3c', 1)]); [z.poli([(540, 1050), (540+1700*math.cos(a+t*.12), 1050+1700*math.sin(a+t*.12)), (540+1700*math.cos(a+.2+t*.12), 1050+1700*math.sin(a+.2+t*.12))], '#ffffff', .08) for a in [i*.4189 for i in range(15)]]
    k = [0, .9, 1.8]; u = [reb(x, x+.5, t) for x in k]; 
    if u[0]: z.en(540, 760+14*onda(t, 2), 1.5*u[0], .06*onda(t, 1.5)); [nacho(z, 90*math.cos(i*1.05)*1.3, 60*math.sin(i*1.05), 90, i*1.05+.4) for i in range(6)]; nacho(z, 0, -10, 110); z.fin()
    if u[1]: z.en(280, 1290+14*onda(t, 2, 1), 1.15*u[1], -.12); z.rect(-190, -70, 380, 70, '#2f8fd0', 14); z.rect(-190, 26, 380, 70, '#1c5f9a', 14); [z.arco(-160+36*i, 2, 12, 2.8, 6.2, 7, '#bfe4ff') for i in range(10)]; [z.circ(-150+36*i, 24, 10, '#0f3f70') for i in range(9)]; z.fin()
    if u[2]: frasco(z, 800, 1440+14*onda(t, 2, 2), 1.25*u[2], '#ffd166')
    z.halo(540, 1000, 700, '#fff0c0', .18)
@e('002 003', h=0)
def _(z, t, d, m):
    k = m('003'); u = t-k; z.grad(0, 0, 0, H, [(0, '#164a8a', 1), (1, '#38b0b8', 1)])
    if u < 0:
        for i, (x, c) in enumerate(((210, RIC), (540, FRA), (870, NAC))): b = abs(onda(t, 4, i))*14; gente(z, x, 1480-b, c, t+i, esc=1.15, mira=1 if x < 700 else -1, brb=(2.3+.15*onda(t, 6, i), .6), bra=(2.1, .7), boca='oh', ceja=14); quiz(z, t, .3+.5*i, x, 800, '?', 150, ARC[i+1])
        z.rect(0, 1470, W, 500, '#0f3868'); luz(z, t, b='#3a4a9a', f=.5)
    else:
        for i in range(10):
            q = reb(.12*i, .12*i+.4, u); x, y = 200+230*(i % 4)+(115 if i > 7 else 0), 760+290*(i//4)
            if q: z.en(x, y, q, .05*onda(t, 2, i)); z.rect(-98, -118, 196, 236, '#fff8e8', 26); z.rect(-84, -104, 168, 208, ARC[i % 6], 20); txt(z, str(10-i), 0, 42, 120, '#ffffff', 1, 12); z.fin()
        a = u-1.5; b = u-3.0; (z.lin([(130, 1250), (130+140*min(1, a*4), 1430)], 0, '#000000') if 0 else None)
        if a > 0: sello(z, u, 1.5, '1 mentira', 330, 1560, 58)
        if b > 0: sello(z, u, 3.0, '2 de México', 760, 1560, 58, '#1f8a4c', .08)
@e('004', h=0)
def _(z, t, d, m):
    cuarto(z, '#ff9f5a', '#e0603c', '#7a3a2c', 1500); z.rect(330, 640, 420, 830, '#e8f0f2', 34); z.rect(330, 640, 420, 290, '#d4e0e4', 34); z.rect(690, 700, 18, 170, '#7f8e98', 9); q = s(.2, .9, t)
    z.rect(350, 960, 380, 480, '#ffe9a8'); [z.rect(350, 1100+i*130, 380, 10, '#c8b070') for i in range(3)]; z.poli([(350, 950), (350-250*q, 910), (350-250*q, 1500), (350, 1450)], '#d4e0e4'); nacho(z, 460, 1060, 50, .2, 0, 0); nacho(z, 540, 1066, 50, -.3, 0, 0); z.poli([(600, 1230), (700, 1230), (700, 1170)], '#ffd84a'); z.curva([(400, 1330), (470, 1310), (520, 1340), (470, 1356)], '#3f9a4a'); luz(z, t, 540, 1180, 900, '#fff0c0', '#5a2a5a', .7); z.halo(540, 1180, 420, '#fff0b0', .3*q); gente(z, 860, 1560, NAC, t, esc=1.25, mira=-1, brb=(1.7, 1.2), bra=(.2, .4), boca='oh', ceja=10, lado=-1); anio(z, t, .5, '#1', 520, 850)
# ---------- 10 pegamento ----------
def pegote(z, t, q=1): z.curva([(330, 1010), (420, 850), (560, 820), (700, 860), (770, 1010), (700, 1180), (540, 1220), (390, 1170)], '#bfe8ff', .55*q); [gota(z, x, 1190+((t*40+i*37) % 120)*.5, 24, '#bfe8ff', .6) for i, x in enumerate((420, 540, 660))]
@e('101')
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#103a7a', 1), (1, '#2a9ac0', 1)]); acerca(z, t, d, 540, 1000, .12); w = 8*onda(t, 9)*(t % 1.4 < .5); taza(z, 430+w, 960, 1.7, a=-.3); reloj_(z, 660+w, 930, 100, t); llave(z, 420+w, 1120, 1.4, .5); z.en(640+w, 1120, 1, .4); z.rect(-90, -40, 180, 80, '#ff9a3c', 14); [z.circ(-55+37*i, 0, 13, '#7a3a1c') for i in range(4)]; z.fin(); pegote(z, t); z.halo(480, 900, 140, '#ffffff', .35)
    y = 1560-70*s(.1, .6, t); z.curva([(120, 1950), (150, 1500), (260, y-240), (350, y-260), (380, y-170), (300, y-60), (330, 1950)], PIEL); z.curva([(960, 1950), (930, 1500), (830, y-240), (740, y-260), (700, y-170), (790, y-60), (760, 1950)], PIEL); luz(z, t, 540, 1000, 1000, '#ffffff', '#1c2a6a', .75); quiz(z, t, 1.6, 860, 720)
@e('102 103 104')
def _(z, t, d, m):
    k = m('103'); k2 = m('104'); lab(z, t); acerca(z, t, d); mesa(z, 1250, '#c8d2dc'); peg = s(k+.6, k+1.0, t); ti = 8*onda(t, 26)*(k+1 < t < k2)
    gente(z, 420, 1590, COO, t, esc=1.45, brb=(1.25+ti*.012, .2), bra=(1.0+ti*.01, .5), boca='x' if t < k else 'oh', ceja=14*peg, cab=.1); z.rect(630, 1080, 150, 170, '#e6f6ff', 14, .75); z.rect(630, 1150, 150, 100, '#8fd8ff', 14, .9)
    if peg: z.en(700+ti*2, 1040-ti, 1); taza(z, 60, 20, .8); llave(z, -30, 40, .8, 1.2); z.rect(10, -110, 70, 90, '#ffd166', 8); z.fin(); [z.lin([(640+30*i, 1090), (650+26*i+ti, 1030)], 9, '#bfe8ff', .8) for i in range(5)]
    luz(z, t, 560, 1080); anio(z, t, .6, '1942', 540, 700) if t < k else None; sello(z, t, k2+.7, 'DESCARTADO', 560, 1420, 96)
@e('105 106', 640, 1080)
def _(z, t, d, m):
    k = m('106'); lab(z, t, '#5a6ab0', '#3a3f7a'); acerca(z, t, d); jal = onda(t, 14)*(t > k-1.4); f = s(k+3.1, k+3.5, t); gente(z, 250, 1600, AYU, t, esc=1.42, brb=(1.35+.05*jal, .1), bra=(1.2, .3), inc=-.12*(t > k-1.4), boca='x' if t < k-1.4 else 'oh', ceja=16*(t > k-1.4)); gente(z, 860, 1600, COO, t, esc=1.42, mira=-1, brb=(.4, 1.7) if not f else (2.0, 1.2), bra=(.1, .3), boca='x' if not f else 'ja', ceja=18*f, lado=-1)
    z.en(560+6*jal, 1040, 1.3, .05*jal); z.rect(-120, -50, 120, 100, '#e0a93a', 12); z.poli([(-20, -70), (30, 0), (-20, 70)], '#cdf0ff', .9); z.poli([(34, -70), (-14, 0), (34, 70)], '#a8dcf8', .9); z.rect(20, -50, 100, 100, '#c8773a', 12); z.fin(); luz(z, t, 560, 1060, 1050, b='#2a2a72'); quiz(z, t, k+.2, 540, 820, '¡No sale!', 80, '#ff9a8a') if t < k+3.1 else None
    if f: z.halo(860, 700, 330, '#ffe27a', .7*f); z.circ(860, 700, 70*reb(k+3.1, k+3.5, t), '#ffe27a'); z.rect(832, 760, 56, 44, '#8f9cab', 8)
@e('107 108', 540, 1000)
def _(z, t, d, m):
    k = m('108'); u = t-k
    if u < 0:
        z.grad(0, 0, 0, H, [(0, '#ff8a3c', 1), (1, '#ffd166', 1)]); [z.poli([(540, 900), (540+1800*math.cos(a+t*.2), 900+1800*math.sin(a+t*.2)), (540+1800*math.cos(a+.2+t*.2), 900+1800*math.sin(a+.2+t*.2))], '#ffffff', .22) for a in [i*.4189 for i in range(15)]]; b = reb(.1, .6, t); z.en(540, 1330+10*onda(t, 3), b*1.7); z.poli([(-60, -180), (60, -180), (190, 60+20*onda(t, 5)), (60, 30), (-60, 60), (-190, 30+20*onda(t, 5, 2))], '#c8262e'); frasco(z, 0, 0, 1, '#4fb0ff', '#c8262e'); z.circ(-26, -170, 12, '#1a1838'); z.circ(26, -170, 12, '#1a1838'); z.arco(0, -158, 24, .3, 2.8, 7, '#1a1838'); z.fin()
    else:
        cuarto(z, '#38a89f', '#1f6f7a', '#5a4030', rayas=1); [z.rect(90, 760+i*250, 900, 22, '#7a4a30') for i in range(3)]; [frasco(z, 170+148*i, 758+250*j, .6*reb(.05*(i+j*3), .05*(i+j*3)+.35, u), ARC[(i+j) % 6], '#2b2f4a') for j in range(3) for i in range(6)]; gente(z, 300, 1640, GENTE[1], t, esc=1.3, brb=(1.9, .3), boca='ja'); gente(z, 780, 1640, GENTE[4], t, esc=1.3, mira=-1, brb=(1.6, .5), lado=-1); luz(z, t, b='#23457a', f=.7); anio(z, u, .5, '1958', 540, 700)
@e('109', h=0)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#7a3fc0', 1), (1, '#ff6f91', 1)]); w = 22*abs(onda(t, 5)); [z.curva([(sg*620+540, 1300), (540+sg*(330+w), 1010), (540+sg*(60+w), 930), (540+sg*(8+w*.4), 960), (540+sg*(10+w*.4), 1040), (540+sg*(150+w), 1090), (540+sg*(360+w), 1300), (540+sg*620, 1600)], c) for sg, c in ((-1, PIEL), (1, '#c98d64'))]; [z.lin([(530-w*.4, 965+22*i), (550+w*.4, 965+22*i)], 12, '#d8f4ff', .9) for i in range(4)]; z.circ(540, 1000, 46+w*.4, '#d8f4ff', .55); quiz(z, t, .3, 540, 760, '¿Tú?', 150); luz(z, t, 540, 1000, 1200, b='#5a2a8a', f=.5)
# ---------- 9 resorte ----------
def camina_res(z, t, pts, v=1.6, cols=None, r=70):
    """resorte que baja de punto en punto"""
    p = t*v; i = int(p); u = p-i
    if i >= len(pts)-1: a = pts[-1]; [z.c.save(), z.c.restore()]; [z.circ(a[0], a[1]-i_*9, r, (cols or ['#c8d2dc', '#8f9cab'])[i_ % len(cols or [0, 0])], 1, r*.3) for i_ in range(12)]; return
    a, b = pts[i], pts[i+1]; q = s(0, .7, u); h = s(.3, 1, u); x0, y0 = a; x1, y1 = a[0]+(b[0]-a[0])*q, a[1]-0+(b[1]-a[1])*q; xx0, yy0 = a[0]+(b[0]-a[0])*h, a[1]+(b[1]-a[1])*h; espiral(z, (xx0, yy0-10), (x1, y1-10), 90+190*math.sin(math.pi*u), 16, r, cols)
@e('201', 600, 900)
def _(z, t, d, m):
    cuarto(z, '#ffb04a', '#e8803c', '#7a4a3a', 1560); z.rect(60, 820, 420, 34, '#7a4a30', 8); [z.rect(90+80*i, 700, 56, 120, c, 8) for i, c in enumerate(('#2f8fd0', '#e2473c', '#4fb06a'))]; [z.rect(480+i*2, 1090+i*36, 300, 34, ARC[i], 6) for i in range(5)]; mesa(z, 1270, '#a05a3a', 440, 420, 290); pts = [(400, 810), (600, 1080), (780, 1265), (930, 1610), (1200, 1610)]; tt = max(0, t-.3); z.en(0, 0); camina_res(z, tt, pts, 1.15); z.fin(); luz(z, t, 600, 1050, 1100, '#fff2cc', '#7a3a5a', .6)
@e('202', 540, 1000)
def _(z, t, d, m):
    z.grad(0, 0, 0, 1300, [(0, '#1d3f78', 1), (1, '#7fb8d8', 1)]); a = .10*onda(t, 1.7); q = random.Random(3); [z.circ(150+i*200+60*onda(t, .5, i), 640+40*(i % 3), 100, '#d8e6f0', .5, 44) for i in range(5)]; z.en(540, 1230+36*onda(t, 1.7, 1), 1, a); z.poli([(-400, 0), (420, 0), (330, 200), (-320, 200)], '#c8453a'); z.rect(-400, -20, 820, 40, '#f3ead6', 8); z.rect(-200, -220, 380, 200, '#f3ead6', 14); [z.circ(-130+120*i, -120, 34, '#3f8fd0') for i in range(3)]; z.rect(40, -380, 90, 170, '#ff9a3c', 8); z.rect(40, -380, 90, 40, '#2b2f4a', 8); z.fin()
    [z.curva([(-60, 1360+j*110+26*onda(t, 1.7, j))]+[(x, 1330+j*110+34*onda(t, 1.8, x*.011+j*1.3)) for x in range(60, 1100, 120)]+[(1160, 1980), (-60, 1980)], c) for j, c in enumerate(('#2f7fb0', '#236a9c', '#1a5484', '#143f6a'))]
    k = d*.40; b = reb(k, k+.5, t)
    if b: z.en(540, 900, b); z.circ(0, 0, 300, '#ffd166'); z.circ(0, 0, 280, '#2b4a78'); g = 16*onda(t, 5); [espiral(z, (sg*150, -230), (sg*70, -60+g), 0, 7, 26, None, 7) for sg in (-1, 1)]; z.rect(-120, -60+g, 240, 180, '#8a5a38', 18); z.circ(0, 30+g, 66, '#fff8e8'); z.lin([(0, 30+g), (40*math.sin(1+a*2), 30+g-40*math.cos(1+a*2))], 8, '#c8453a'); z.fin()
    luz(z, t, b='#2a3a7a', f=.45, p=0); anio(z, t, .2, '1943', 540, 660) if t < k else None
@e('203 204', 540, 1050)
def _(z, t, d, m):
    k = m('204'); cuarto(z, '#5fb0a0', '#3a7f88', '#7a4a3a', rayas=1); acerca(z, t, d); mesa(z, 1290)
    gente(z, 290, 1600, RIC, t, esc=1.35, brb=(1.5+.2*onda(t, 5), .5), bra=(1.2-.2*onda(t, 5), .5), boca='ja', ceja=12); espiral(z, (430, 1130+40*onda(t, 5)), (600, 1130-40*onda(t, 5)), 130, 15, 50)
    if t > k-.3: gente(z, 830-200*0, 1600, BET, t, esc=1.32, mira=-1, brb=(1.2, .7), bra=(1.0, .8), boca='son' if t < k+2 else 'ja', vistay=5, lado=-1); z.en(700, 1150, 1.25); z.poli([(-120, -60), (0, -40), (0, 60), (-120, 40)], '#fff8e8'); z.poli([(120, -60), (0, -40), (0, 60), (120, 40)], '#f3ead6'); [z.rect(-104+118*j, -34+20*i, 84, 7, '#a8a090', 3) for i in range(4) for j in range(2)]; z.rect(14, -14, 84, 14, '#ffd166', 4, s(k+1, k+1.4, t)); z.fin()
    luz(z, t, 540, 1080, b='#2a4a7a', f=.7); v = t-(d-2.0); (txt(z, '%d' % (400*s(0, 1.1, v)), 540, 740, 190, '#ffd166', 1, 26) if v > 0 else quiz(z, t, .8, 540, 800, '¡Un juguete!', 90) if t < k-.3 else None)
def tienda(z, t): cuarto(z, '#e05a78', '#a83a68', '#d8b890', rayas=1); z.rect(0, 560, W, 60, '#ffd166'); [z.circ(40+i*90, 620, 45, ('#ffffff', '#ffd166')[i % 2]) for i in range(12)]; z.rect(120, 1210, 840, 330, '#8a4a30', 14); z.rect(100, 1190, 880, 40, '#a86038', 10)
@e('205', 540, 1100)
def _(z, t, d, m):
    tienda(z, t); [[z.circ(210+110*i, 1180-k_*8, 44, ('#c8d2dc', '#8f9cab')[k_ % 2], 1, 13) for k_ in range(9)] for i in range(7)]; gente(z, 540, 1480, RIC, t, esc=1.15, bra=(.1, .2), brb=(.1, .2), boca='x', ceja=-10, cab=.12, vistay=6)
    z.rect(120, 1210, 840, 330, '#8a4a30', 14); z.rect(100, 1190, 880, 40, '#a86038', 10)
    for i in range(4): v = 230+30*i; x = (i*380+t*v) % 1500-200; gente(z, x if i % 2 else W-x, 1740, GENTE[i], t+i, esc=1.35, mira=1 if i % 2 else -1, **camina(t+i, 6, .4), boca='x')
    luz(z, t, b='#5a2a6a', f=.6)
@e('206 207', 540, 1100)
def _(z, t, d, m):
    k = m('207'); tienda(z, t); z.poli([(180, 860), (240, 860), (900, 1190), (180, 1190)], '#ffd166'); [z.rect(190+118*i, 880+i*55, 118, 14, '#c8902a') for i in range(6)]; gente(z, 110, 1190, RIC, t, esc=.95, brb=(1.7, .3), boca='ja'); pts = [(260+118*i, 880+55*i) for i in range(6)]; camina_res(z, (t*1.7) % 5, pts, 1.0, ARC, 44); u = s(k-.2, k+.2, t)
    multitud(z, 1800, 5, t, 1.25, u, boca='ja' if u else 'oh', mira=None, sem=1); luz(z, t, b='#5a2a6a', f=.55); v = t-k
    if v > 0: confeti(z, t); n = int(400*(1-s(.2, 2.2, v))); z.rect(290, 600, 500, 190, '#1a1838', 30); txt(z, 'Quedan %d' % n if n else '¡Agotado!', 540, 725, 80, '#ffd166' if n else '#ff7f7a')
@e('208 209', 540, 1000, 0)
def _(z, t, d, m):
    k = m('209'); z.grad(0, 0, 0, H, [(0, '#2f8fd0', 1), (1, '#7ae0c8', 1)]); [z.rect(i*180-40, 900+i*150, W, 1200, mez('#ff9a5a', '#c23a62', i/6), 10) for i in range(7)]
    if t < k: [camina_res(z, (t*1.5+j*1.7) % 6, [(90+180*i, 895+150*i) for i in range(7)], 1.0, [ARC[j], mez(ARC[j], '#ffffff', .5)], 66) for j in range(3)]; quiz(z, t, .4, 640, 720, '¡Millones!', 120)
    else:
        q = random.Random(8); z.c.save(); z.c.translate(540, 1000); [(z.en(0, 0, 1, i*.9+.05*onda(t, 6, i)), espiral(z, (-230, 40*onda(i, 1)), (230, -40*onda(i, 2)), 120*q.uniform(-1, 1), 11, 70, [ARC[i % 6], mez(ARC[i % 6], '#ffffff', .5)], 11), z.fin()) for i in range(5)]; z.c.restore(); gente(z, 540, 1780, NIN[0], t, esc=1.9, brb=(2.2, .7), bra=(2.2, .7), boca='oh', ceja=14, vistay=-6)
    luz(z, t, b='#2a5a9a', f=.4)
# ---------- 8 masita ----------
def tapiz(z, col='#f3d9a0', y=1500): z.rect(0, 0, W, y, col); [z.rect(i*180, 0, 70, y, mez(col, '#e0a070', .35)) for i in range(7)]; [(z.circ(125+180*i, 560+j*170, 20, '#d8583f'), z.circ(112+180*i, 590+j*170, 11, '#4f9a5c')) for i in range(6) for j in range(6)]; z.rect(0, y, W, H-y, '#8a5a3c'); z.rect(0, y-40, W, 40, '#fff4e0')
def hollin(z, x0, y0, w, h, a=.62): q = random.Random(4); [z.circ(x0+q.random()*w, y0+q.random()*h, q.uniform(60, 130), '#2a2430', a*.35) for _ in range(46)] if w > 20 else None
@e('301', 540, 1000)
def _(z, t, d, m):
    tapiz(z); x = 120+800*(.5+.5*math.sin(t*1.5-1.5)); lim = 120+800*(s(0, 2.1, t)); z.c.save(); z.c.rectangle(lim, 0, W, 1460); z.c.clip(); hollin(z, 0, 500, W, 900, 1); z.c.restore(); x = lim if t < 2.1 else x; c = ARC[int(t*1.2) % 6]; z.curva([(x-90, 880), (x, 850), (x+90, 880), (x+104, 1010), (x+80, 1130), (x, 1160), (x-80, 1130), (x-104, 1010)], '#ffd166'); [z.curva([(x-90, 900+60*i), (x, 890+60*i+20*onda(t, 6, i)), (x+92, 910+60*i), (x+92, 936+60*i), (x-92, 930+60*i)], ARC[(i*2) % 6]) for i in range(4)]
    z.curva([(x+300, 1950), (x+260, 1400), (x+170, 1180), (x+60, 1080), (x+20, 1010), (x+90, 960), (x+210, 1000), (x+330, 1160), (x+520, 1950)], PIEL); luz(z, t, 540, 1000, 1200, b='#6a3a6a', f=.5)
@e('302 303', 540, 1050)
def _(z, t, d, m):
    k = m('303'); q = s(k+.8, k+3.2, t); tapiz(z); z.c.save(); z.c.rectangle(0, 0, W*(1-q)+1, 1460); z.c.clip(); hollin(z, 0, 480, W, 960, 1); z.c.restore(); z.rect(60, 1080, 270, 420, '#33303c', 20); z.rect(110, 1240, 170, 130, '#ff8a3c' if t < k else '#5a4a4a', 10); z.rect(160, 480, 70, 610, '#33303c'); (z.halo(195, 1300, 240, '#ff8a3c', .6), [z.circ(330+160*((t*.5+i/6) % 1)+30*onda(t, 2, i), 1050-500*((t*.5+i/6) % 1), 40+60*((t*.5+i/6) % 1), '#3a3440', .45*(1-(t*.5+i/6) % 1)) for i in range(6)]) if t < k else None
    if t < k: gente(z, 720, 1640, TIA, t, esc=1.4, mira=-1, brb=(1.8+.3*onda(t, 8), 1.0), bra=(.3, .4), boca='oh', ceja=-8, lado=-1)
    else: x = W-(W-330)*q; gente(z, x-60, 1640, TIA, t, esc=1.4, mira=1, brb=(2.0+.35*onda(t, 7), .2), bra=(.3, .4), boca='son'); z.circ(x+150, 1010-90*onda(t, 7), 74, mez('#ffd9e0', '#6a5a60', q))
    luz(z, t, b='#4a2f5a', f=.6)
@e('304', 540, 1050)
def _(z, t, d, m):
    cuarto(z, '#7a86a8', '#4a5480', '#4a4658'); k = d*.45; [z.en(180+180*i, 1500-130*j) or (z.rect(-80, -120, 160, 116, '#c08a54', 8), z.rect(-14, -120, 28, 116, '#e0b880'), z.fin()) for j in range(3) for i in range(5-j)]; z.rect(190, 640, 700, 400, '#fff8e8', 20); g = s(.4, 2.6, t); p = [(240, 720), (380, 700), (520, 790), (660, 900), (840, 1000)]; n = g*4; q_ = p[:int(n)+1]+([(p[int(n)][0]+(p[int(n)+1][0]-p[int(n)][0])*(n-int(n)), p[int(n)][1]+(p[int(n)+1][1]-p[int(n)][1])*(n-int(n)))] if n < 4 else []); z.lin(q_, 20, '#e2473c'); z.circ(*q_[-1], 24, '#e2473c'); gente(z, 540, 1690, INV, t, esc=1.4, brb=(2.3, 2.2), bra=(2.2, 2.3), boca='oh', ceja=-12); luz(z, t, 540, 1100, b='#2a2f6a', f=.7)
@e('305 306', 540, 1100)
def _(z, t, d, m):
    k = m('306'); cuarto(z, '#ffd98a', '#ffb85a', '#c8794a'); acerca(z, t, d); z.rect(140, 620, 800, 420, '#2f7a5a', 18); z.rect(130, 1030, 820, 24, '#8a5a38', 8); [coraz(z, 260+190*i, 800, 50, ARC[i]) if i % 2 else V8.palomita(z, 260+190*i, 800, 0.1) for i in range(4)]; txt(z, 'A B C', 540, 960, 100, '#fff8e8', .9)
    if t < k: gente(z, 540, 1640, KAY, t, esc=1.55, brb=(1.2, .9), bra=(1.0, 1.0), boca='oh' if t > 2 else 'son', vistay=6, ceja=10); z.en(690, 1130, 1.2, -.1); z.rect(-110, -80, 220, 190, '#f3efe4', 6); [z.rect(-90, -20+26*i, 180, 9, '#9a968a', 4) for i in range(4)]; z.rect(-90, -64, 110, 26, '#2b2f4a', 4); z.fin()
    else:
        mesa(z, 1420, '#4fb0c8', 30, 1020, 260); [gente(z, 160+250*i, 1700, NIN[i], t, esc=1.5, mira=1 if i < 2 else -1, brb=(1.3+.3*onda(t, 7, i), .7), bra=(1.2-.3*onda(t, 7, i), .7), boca='ja') for i in range(4)]; mesa(z, 1500, '#4fb0c8', 30, 1020, 260); q = random.Random(2)
        for i in range(4): x = 160+250*i; c = '#fff4d8'; (z.circ(x+40, 1470-10*abs(onda(t, 7, i)), 44, c), z.circ(x+40, 1405, 30, c)) if i % 2 == 0 else (z.curva([(x, 1500), (x+10, 1420+14*onda(t, 6, i)), (x+60, 1380), (x+100, 1440), (x+110, 1500)], c), coraz(z, x+55, 1445, 22, '#ff5c8a'))
    luz(z, t, 540, 1150, b='#a04a6a', f=.45)
@e('307 308', 540, 1100)
def _(z, t, d, m):
    k = m('308'); u = t-k; z.grad(0, 0, 0, H, [(0, '#ff7f9f', 1), (1, '#ffc65a', 1)]); [z.circ(100+i*230, 620+130*(i % 2)+10*onda(t, 1, i), 60, '#ffffff', .25) for i in range(5)]
    if u < 0: mesa(z, 1330, '#fff4e0'); gente(z, 230, 1640, KAY, t, esc=1.4, brb=(1.4+.15*onda(t, 5), .5), boca='ja'); gente(z, 860, 1640, INV, t, esc=1.4, mira=-1, brb=(1.2, .5), boca='oh' if t < 2 else 'ja', ceja=12, lado=-1); q = s(d*.0+2.4, 3.8, t); z.curva([(430, 1330), (440, 1200+14*onda(t, 4)), (540, 1150), (650, 1200-14*onda(t, 4)), (660, 1330)], mez('#efe6d4', ARC[int(t*2) % 6], q)); [gota(z, 470+70*i, 900+((t*500+i*160) % 280), 24, ARC[i]) for i in range(3)] if q else None
    else:
        for i in range(12): x, y = 150+260*(i % 4), 1550-260*(i//4); b = reb(.08*i, .08*i+.4, u); (z.en(x, y, b), z.rect(-95, -170, 190, 170, ARC[i % 6], 18), z.rect(-104, -200, 208, 44, mez(ARC[i % 6], '#ffffff', .45), 14), z.rect(-95, -110, 190, 60, '#fff8e8', 0, .9), z.fin()) if b else None
        anio(z, u, .4, '1956', 540, 700, '#ffffff'); confeti(z, t, 40)
@e('309', h=0)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#3f8fd0', 1), (1, '#8fe0d0', 1)]); z.rect(240, 900, 600, 620, '#e2473c', 40); z.circ(540, 910, 300, '#b8322a', 1, 90); z.curva([(330, 930), (380, 850), (520, 810), (680, 840), (750, 930), (540, 985)], '#c8a03c'); [z.lin([(400+70*i, 860+10*(i % 2)), (420+66*i, 900), (400+72*i, 940)], 7, '#7a5a1c') for i in range(5)]; z.rect(240, 1120, 600, 220, '#fff8e8'); quiz(z, t, .2, 540, 760, '¡Seca!', 130, '#ffffff'); gente(z, 900, 1760, NIN[2], t, esc=1.6, mira=-1, brb=(1.9, 1.3), boca='x', ceja=-12, lado=-1); luz(z, t, b='#2a4a9a', f=.4)
# ---------- 7 teflón ----------
def tanque(z, x, y, s_=1, corte=0, a=0):
    z.en(x, y, s_, a); z.rect(-110, -440, 220, 440, '#4fa06a', 60); z.rect(-110, -300, 220, 50, '#ffd166'); z.rect(-34, -510, 68, 84, '#8f9cab', 10); z.circ(0, -520, 44, '#c8453a', 1, 20); z.rect(28, -486, 74, 26, '#8f9cab', 8); z.fin()
@e('401', 540, 1050)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#0f5f6a', 1), (1, '#3fc0a0', 1)]); acerca(z, t, d, 540, 900, .14); tanque(z, 540, 1640, 1.9); a = t*4 if t < 1.4 else 5.6; z.en(540, 652, 1); z.circ(0, 0, 100, '#e2473c', 1, 40); z.circ(80*math.cos(a), 32*math.sin(a), 18, '#ffffff'); z.fin(); z.curva([(1100, 900), (900, 760), (720, 660), (600, 610), (560, 660), (640, 730), (820, 900), (1100, 1100)], PIEL); quiz(z, t, 1.5, 860, 560, '...', 150); luz(z, t, 540, 950, 1100, b='#1c3a6a', f=.6)
@e('402 403', 540, 1100)
def _(z, t, d, m):
    k = m('403'); lab(z, t, '#48a090', '#2a6a7a'); acerca(z, t, d); v = 5*onda(t, 30)*(t < k and t > 3.5)
    if t < k: tanque(z, 640+v, 1500, 1.35); gente(z, 330, 1620, COO | dict(pelo='#c98a3c', lentes=None), t, esc=1.42, brb=(2.15+.1*onda(t, 6), .1), boca='x' if t < 3.6 else 'oh', ceja=12*(t > 3.6)); gente(z, 930, 1620, AYU, t, esc=1.35, mira=-1, brb=(.5, 1.9), boca='x', lado=-1)
    else: u = t-k; z.rect(330, 1440, 420, 60, '#5d6874', 12); z.rect(300, 1500, 480, 120, '#8f9cab', 16); z.circ(540, 1560, 70, '#fff8e8'); a = -2.3+3.1*reb(.2, 1.0, u); z.lin([(540, 1575), (540+54*math.cos(a), 1575+54*math.sin(a))], 9, '#e2473c'); tanque(z, 540, 1440, 1.3); quiz(z, u, .9, 850, 960, '¿Lleno?', 90); gente(z, 180, 1700, COO | dict(pelo='#c98a3c', lentes=None), t, esc=1.4, brb=(.5, 2.0), boca='oh', ceja=14)
    luz(z, t, b='#1f3f72'); anio(z, t, 1.2, '1938', 540, 700) if t < k else None
@e('404', 540, 1150)
def _(z, t, d, m):
    lab(z, t, '#48a090', '#2a6a7a'); w = 70*onda(t, 11); z.rect(130, 1340, 820, 60, '#8a5a38', 10); z.rect(180, 1400, 50, 260, '#6b4630'); z.rect(850, 1400, 50, 260, '#6b4630'); tanque(z, 300, 1230, 1.15, a=math.pi/2); gente(z, 860, 1660, AYU, t, esc=1.35, mira=-1, brb=(1.3, .2), boca='oh', lado=-1); z.en(560+w, 1200, 1.2, .5); z.rect(-190, 0, 380, 22, '#dfe6ee'); [z.poli([(-190+19*i, 22), (-171+19*i, 22), (-180+19*i, 36)], '#dfe6ee') for i in range(20)]; z.rect(180, -40, 120, 90, '#ff9a3c', 18); z.fin(); gente(z, 230, 1660, COO | dict(pelo='#c98a3c', lentes=None), t, esc=1.42, brb=(1.2+.2*onda(t, 11), .3), inc=.14, boca='x'); q = random.Random(int(t*24)); [z.lin([(560, 1240), (560+q.uniform(-170, 170), 1240+q.uniform(-30, 260))], 6, '#ffd166', .9) for _ in range(9)]; luz(z, t, 560, 1200, 1000, b='#1f3f72'); z.halo(560, 1240, 260, '#ffb84d', .5)
@e('405', 540, 1100)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#12305e', 1), (1, '#2f8fa8', 1)]); acerca(z, t, d, 540, 1100, .1); z.curva([(140, 1500), (300, 1330), (470, 1230), (560, 1210), (680, 1260), (820, 1370), (960, 1500)], '#f4f8ff'); z.curva([(300, 1500), (460, 1350), (600, 1310), (760, 1420), (820, 1500)], '#ffffff'); z.rect(0, 1490, W, 460, '#1c4a78'); q = random.Random(5); [z.circ(540+q.uniform(-150, 150), 560+((t*q.uniform(300, 600)+i*80) % 720), q.uniform(5, 14), '#ffffff', .9) for i in range(40)]
    for i in range(3):
        u = (t*.7+i/3) % 1; x = 560+430*u; y = 1190+520*u*u-160*math.sin(math.pi*min(1, u*2))*(u < .5); gota(z, x, y, 34, ('#e2473c', '#ffd166', '#4fb06a')[i])
    z.halo(540, 1300, 520, '#bfe8ff', .3); k = d-1.7; quiz(z, t, k, 540, 760, 'teflón', 150, '#ffffff'); z.polvo(t, 20)
def sarten(z, x, y, s_=1, a=0): z.en(x, y, s_, a); z.rect(200, -22, 330, 44, '#7a3a2c', 20); z.circ(0, 0, 230, '#5d6874', 1, 86); z.circ(0, -8, 206, '#2b3038', 1, 70); z.fin()
@e('406 407', 540, 1100)
def _(z, t, d, m):
    k = m('407'); k2 = m('407:colette')-.2; u = t-k
    if u < 0: cuarto(z, '#8a86b0', '#5a5486', '#4a4458'); mesa(z, 1330); q = random.Random(3); z.circ(540, 1330, 190, '#f4f8ff', 1, 90); [z.lin([(540, 1240), (540+500*math.cos(a), 1240+500*math.sin(a))], 3, '#e8e8f0', .6) for a in (-2.6, -2.9, -3.4, -.3, .1)]; [z.arco(200+i*300, 600, 80+30*j, .2, 2.9, 3, '#e8e8f0', .5) for i in (0, 2) for j in range(4)]; quiz(z, t, .5, 540, 960, 'zzz', 130, '#d8dcff'); luz(z, t, b='#2a2f6a', f=.75)
    elif t < k2: z.grad(0, 0, 0, 1300, [(0, '#5ac0e8', 1), (1, '#ffe6b0', 1)]); z.circ(830, 760, 80, '#fff4c0'); [z.curva([(-60, 1200+60*j), (300, 1100+60*j), (700, 1190+60*j), (1140, 1120+60*j), (1140, 1500), (-60, 1500)], c) for j, c in enumerate(('#7ac06a', '#58a858'))]; z.rect(0, 1400, W, 560, '#2f8fc0'); [z.lin([(60+260*(i % 4)+30*onda(t, 1.4, i), 1470+60*i), (190+260*(i % 4)+30*onda(t, 1.4, i), 1470+60*i)], 8, '#bfe8ff', .6) for i in range(8)]; z.rect(-20, 1400, 480, 40, '#8a5a38', 8); f = gente(z, 260, 1410, GEO | dict(ropa='#e2473c'), t, esc=1.3, sent=0, brb=(1.6+.1*onda(t, 2), .1), boca='son'); z.lin([f[0], (760, 860), (800, 900)], 9, '#7a4a26'); z.lin([(800, 900), (800, 1520+20*onda(t, 3))], 3, '#ffffff'); z.circ(800, 1520+20*onda(t, 3), 18, '#e2473c'); luz(z, t, b='#3a5a9a', f=.4)
    else: cuarto(z, '#ffd98a', '#f0a05a', '#a8603c', rayas=1); acerca(z, t-k2, d-k2); z.rect(0, 1330, W, 60, '#fff4e0'); z.rect(0, 1390, W, 600, '#3f8f8a'); f = lambda z, a, b: sarten(z, a[0]+120, a[1]-30, .62, 3.0); gente(z, 330, 1640, BET | dict(ropa='#e0487a', pelo='#2b1912', peinado='chongo'), t, esc=1.45, brb=(1.7+.1*onda(t, 4), .3), boca='ja', ceja=12, algo=f); gente(z, 850, 1640, GEO | dict(ropa='#e2473c', gorra=None), t, esc=1.45, mira=-1, brb=(1.9, 1.3), boca='oh', ceja=16, lado=-1); quiz(z, t, k2+.8, 540, 800, '¡Ajá!', 130); luz(z, t, b='#a04a5a', f=.45)
@e('408 409', 540, 1200, 0)
def _(z, t, d, m):
    k = m('409'); z.grad(0, 0, 0, H, [(0, '#ff9a5a', 1), (1, '#ffd98a', 1)]); [z.rect(i*135, 560, 130, 130, ('#ffffff', '#3fb0a8')[i % 2], 6, .7) for i in range(8)]; [z.rect(i*135, 695, 130, 130, ('#3fb0a8', '#ffffff')[i % 2], 6, .7) for i in range(8)]
    if t < k: z.rect(0, 1420, W, 600, '#c8d2dc'); [z.curva([(330+60*i, 1400), (350+60*i, 1340+12*onda(t, 12, i)), (370+60*i, 1400)], '#3f9ff0') for i in range(8)]; a = .10*onda(t, 3); sarten(z, 480, 1300, 1.5, a); x = 480+150*onda(t, 3, .8); y = 1270-150*max(0, onda(t, 3, 2.2)); z.curva([(x-130, y), (x-60, y-50), (x+50, y-46), (x+130, y+6), (x+60, y+40), (x-70, y+38)], '#ffffff'); z.circ(x, y-10, 50, '#ffb92e', 1, 36); quiz(z, t, 1.6, 540, 990, '¡Se resbala!', 90, '#ffffff')
    else: z.rect(0, 1420, W, 600, '#5a8fc0'); gente(z, 540, 1720, HOY, t, esc=1.8, brb=(1.2+.3*onda(t, 12), .7), bra=(1.1, .6), inc=.1, boca='x', ceja=-12); sarten(z, 640, 1440, 1.1, .05*onda(t, 12)); q = random.Random(1); [z.circ(420+q.uniform(0, 460), 1420-((t*90+i*40) % 260), q.uniform(10, 30), '#ffffff', .6) for i in range(20)]
    luz(z, t, b='#a0506a', f=.4)
# ---------- 6 paleta ----------
def paleta(z, x, y, s_=1, c=('#e2473c', '#ff7f6a'), a=0, mord=0): z.en(x, y, s_, a); z.rect(-22, 160, 44, 190, '#e0b880', 20); z.rect(-120, -230, 240, 420, c[0], 110); z.rect(-120, 40, 240, 150, c[0], 26); z.rect(-70, -160, 40, 270, c[1], 20); z.rect(30, -160, 40, 270, c[1], 20); (z.circ(120, -210, 70, '#000000', 0)) if mord else None; z.fin()
def noche(z, t, y=1480, est=60): z.grad(0, 0, 0, y, [(0, '#141c50', 1), (1, '#3f5aa0', 1)]); q = random.Random(6); [z.circ(q.uniform(0, W), q.uniform(480, 1100), q.uniform(2, 5), '#fff4d6', .4+.6*abs(onda(t, 1.5, i))) for i in range(est)]; z.circ(840, 720, 80, '#f6edcf')
def vaso(z, x, y, s_=1, hielo=0): z.en(x, y, s_); z.lin([(30, -40), (70, -290)], 18, '#e0b880'); z.poli([(-80, -210), (80, -210), (62, 0), (-62, 0)], '#dff4ff', .5); z.poli([(-74, -150), (74, -150), (62, 0), (-62, 0)], mez('#ff7f3c', '#ffc8b0', hielo*.5)); ([z.lin([(-40+40*i, -140), (-20+30*i, -20)], 5, '#ffffff', .8) for i in range(3)], z.rect(-84, -214, 168, 14, '#ffffff', 6)) if hielo else None; z.fin()
@e('501', 540, 1000)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#2fb8e0', 1), (1, '#b8f0ff', 1)]); [z.poli([(540, 980), (540+1700*math.cos(a+t*.15), 980+1700*math.sin(a+t*.15)), (540+1700*math.cos(a+.2+t*.15), 980+1700*math.sin(a+.2+t*.15))], '#ffffff', .25) for a in [i*.4189 for i in range(15)]]; b = reb(0, .5, t); paleta(z, 560, 960, 1.55*b, a=.08*onda(t, 2)); [gota(z, 420+130*i, 1250+((t*180+i*120) % 420), 18, '#e2473c') for i in range(3)]; gente(z, 210, 1720, FRA, t, esc=1.8, brb=(2.0+.1*onda(t, 5), .4), boca='ja', ceja=12, vistay=-5); quiz(z, t, 1.2, 880, 760, '11 años', 78)
@e('502 503', 540, 1100)
def _(z, t, d, m):
    k = m('503'); u = s(k+.8, k+1.8, t); z.grad(0, 0, 0, 1480, [(0, mez('#ff9a6a', '#141c50', u), 1), (1, mez('#ffd98a', '#3f5aa0', u), 1)]); z.circ(840, 720+500*(1-u), 80, '#f6edcf') if u else z.circ(840, 900, 90, '#fff0b0'); z.rect(0, 640, 640, 860, '#e8c890'); [z.rect(0, 660+56*i, 640, 6, '#c8a468') for i in range(15)]; z.rect(110, 860, 230, 640, '#a84a38', 8); z.circ(310, 1190, 14, '#ffd166'); z.poli([(-40, 660), (720, 660), (560, 500), (-40, 500)], '#7a3a3c'); z.rect(0, 1480, W, 480, '#a8683c'); [z.rect(0, 1540+70*i, W, 6, '#8a5230') for i in range(6)]
    [z.rect(690+90*i, 1180, 24, 310, '#fff4e0') for i in range(5)]; z.rect(660, 1160, 460, 30, '#fff4e0', 6)
    if t < k+.7: x = 470 if t < k else 470-300*s(k, k+.7, t); gente(z, x, 1660, FRA, t, esc=1.6, mira=1 if t < k else -1, **(dict(brb=(1.2+.25*onda(t, 9), .4)) if t < k else camina(t, 8, .5)), boca='son')
    vaso(z, 690, 1480 if t < k else 1500, 1.15, s(k+1.8, k+2.6, t)); luz(z, t, 640, 1200, 1100, mez('#fff0c8', '#a8c8ff', u), '#1c2a6a', .35+.4*u, 0)
    if u > .5: q = random.Random(4); [z.circ((q.uniform(0, W)+40*onda(t, 1, i)) % W, (q.uniform(0, H)+t*q.uniform(80, 200)) % 1700, q.uniform(4, 9), '#ffffff', .8) for i in range(50)]; txt(z, 'Brrr...', 760, 1000, 90, '#d8f0ff', s(k+2, k+2.4, t), 14)
    anio(z, t, .5, '1905', 640, 700) if t < k else None
@e('504 505', 540, 1100)
def _(z, t, d, m):
    k = m('505'); z.grad(0, 0, 0, 1480, [(0, '#5ac8f0', 1), (1, '#ffe8b8', 1)]); z.circ(200, 720, 110, '#fff4b0'); z.halo(200, 720, 460, '#fff0a0', .5); [z.circ(620+i*130, 640+24*(i % 2), 60, '#ffffff', .8) for i in range(4)]; z.rect(0, 1480, W, 480, '#a8683c'); acerca(z, t, d)
    if t < k: vaso(z, 700, 1500, 2.0, 1); gente(z, 300, 1680, FRA, t, esc=1.75, brb=(1.6+.1*onda(t, 8), .2), bra=(1.3, .5), boca='oh', ceja=18); quiz(z, t, .4, 780, 860, '¡!', 150)
    else: f = lambda z, a, b: paleta(z, a[0]+20, a[1]-120, .42, ('#ff7f3c', '#ffc27a')); gente(z, 300, 1700, FRA, t, esc=1.7, brb=(1.9+.1*onda(t, 5), .6), boca='ja', ceja=10, algo=f); [gente(z, 640+180*i, 1700-24*abs(onda(t, 6, i)), NIN[i], t, esc=1.5, mira=-1, brb=(2.0, .4), boca='oh' if i % 2 else 'ja', ceja=14, lado=-1) for i in range(3)]
    luz(z, t, b='#5a5ab0', f=.3)
@e('506 507', 540, 1100)
def _(z, t, d, m):
    k = m('507'); cuarto(z, '#f7b0c0', '#e0789a', '#8a5a4a', rayas=1)
    if t < k: c = s(.2, 1.5, t); z.rect(330, 600, 420, 440, '#fff8e8', 24); z.rect(330, 600, 420, 110, '#e2473c', 24); txt(z, str(int(1905+18*c)), 540, 930, 170, '#2b2f4a'); u = s(1.4, 1.8, t); gente(z, 540, 1680, FRA if u < .5 else PAP, t, esc=1.35 if u < .5 else 1.3, brb=(1.3, .8), boca='son'); z.halo(540, 1300, 400*math.sin(math.pi*u), '#ffffff', .8) if 0 < u < 1 else None
    else: f = lambda z, a, b: paleta(z, a[0]+10, a[1]-120, .42); gente(z, 330, 1660, PAP, t, esc=1.5, brb=(2.0, .5), boca='son' if t < k+3.4 else 'x', ceja=12, algo=f); [gente(z, 640+160*i, 1680-50*abs(onda(t, 6, i)), NIN[i], t, esc=1.35, mira=-1, brb=(2.5, .2), bra=(2.4, .3), boca='ja', lado=-1) for i in range(3)]; quiz(z, t, k+2.6, 780, 900, '¡Así no!', 100)
    luz(z, t, b='#7a3a8a', f=.45)
@e('508 509', 540, 1050, 0)
def _(z, t, d, m):
    k = m('509'); z.grad(0, 0, 0, H, [(0, '#ff5c8a', 1), (1, '#ffd166', 1)])
    if t < k: cs = [('#e2473c', '#ff8a7a'), ('#ffb02e', '#ffe08a'), ('#4fb06a', '#a0e0a8'), ('#8f63d8', '#c8a8f8'), ('#2f9fd8', '#a0dcff')]; [paleta(z, 130+205*i, 1050+50*onda(t, 3, i*1.1), .78*reb(.1*i, .1*i+.4, t), cs[i], .1*onda(t, 2, i)) for i in range(5)]
    else: u = t-k; paleta(z, 300, 1050+16*onda(t, 3), 1.25*reb(0, .4, u), ('#2f9fd8', '#a0dcff'), -.08); paleta(z, 780, 1050+16*onda(t, 3, 2), 1.25*reb(.5, .9, u), ('#fff0d8', '#ff9ab0'), .08); txt(z, 'agua', 300, 1620, 96, '#ffffff', 1, 18); txt(z, 'leche', 780, 1620, 96, '#ffffff', s(.5, .8, u), 18)
# ---------- 5 ensalada ----------
def hoja(z, x, y, r, a=0, c='#5fb04a'): z.en(x, y, 1, a); z.curva([(0, -r), (r*.45, -r*.6), (r*.4, 0), (r*.5, r*.5), (0, r), (-r*.5, r*.5), (-r*.4, 0), (-r*.45, -r*.6)], c); z.lin([(0, -r*.7), (0, r*.9)], r*.12, '#d8f0b0'); z.fin()
def ensal(z, x, y, s_=1, t=0, vuela=0):
    z.en(x, y, s_); q = random.Random(3)
    for i in range(16): v = vuela*max(0, onda(t, 4, i*.9)); hoja(z, -170+q.uniform(0, 340), -60-v*(160+q.uniform(0, 200)), 74, q.uniform(-1.4, 1.4)+v*2, ('#5fb04a', '#8fd05a', '#3f9048')[i % 3])
    for i in range(9): v = vuela*max(0, onda(t, 4, i*1.7)); z.en(-150+q.uniform(0, 300), -90-v*(200+q.uniform(0, 160)), 1, i+v*3); z.rect(-22, -22, 44, 44, '#e8a848', 8); z.fin()
    z.curva([(-250, -50), (250, -50), (190, 110), (0, 160), (-190, 110)], '#a8683c'); z.rect(-262, -66, 524, 30, '#c8885a', 14); z.fin()
@e('601', 540, 1050)
def _(z, t, d, m):
    k = d*.62; z.grad(0, 0, 0, H, [(0, '#ff9a4a', 1), (1, '#ffe0a0', 1)])
    if t < k: [z.rect(x, 700, 120, 860, '#fff4e4', 10) or [z.rect(x+18+30*i, 740, 10, 780, '#e0c8a8') for i in range(3)] or z.rect(x-20, 660, 160, 50, '#fff4e4', 8) for x in (90, 870)]; gente(z, 540, 1660, P('#ffffff', falda='#f0e6e0', pelo='#5a3524', manga='#c8262e'), t, esc=1.7, brb=(1.9, .6), boca='x', ceja=-6); [hoja(z, 540-90+36*i, 770+16*abs(i-2.5), 40, -1+.4*i, '#e0b030') for i in range(6)]; sello(z, t, 1.5, '¡NO!', 540, 1180, 210)
    else: u = t-k; z.rect(0, 1500, W, 460, '#c8703c'); z.arco(540, 1500, 380, math.pi, 6.28, 40, '#8f9cab'); [z.lin([(540+380*math.cos(a), 1500+380*math.sin(a)), (540, 1120)], 3, '#ffffff', .6) for a in (3.6, 4.0, 4.4, 5.0, 5.4, 5.8)]; [z.rect(60+170*i, 1500-(i % 3)*60-150, 150, 150+(i % 3)*60, ARC[i], 8) for i in range(6)]; ensal(z, 540, 1500, 1.4*reb(0, .5, u), t, .4); txt(z, '¡Tijuana!', 540, 860, 170, '#ffffff', s(0, .3, u), 28); confeti(z, t, 40)
def resta(z, t, a='#d8584a', b='#a03a4a'): cuarto(z, a, b, '#6a3a3a', 1520, rayas=1); [z.rect(90+330*i, 720, 200, 240, '#ffd98a', 12) or z.rect(108+330*i, 738, 164, 204, ('#5aa0c0', '#7ab06a', '#e0a050')[i], 8) for i in range(3)]; [V8.foco_techo(z, 230+310*i, 380, 160, 1, ang=.03*onda(t, 1, i)) for i in range(3)]
@e('602 603', 540, 1100)
def _(z, t, d, m):
    k = m('603'); resta(z, t); acerca(z, t, d); multitud(z, 1500, 6, t, 1.0, 0, 40, 1040, 'ja', sem=2); [z.rect(70+340*i, 1470, 280, 30, '#ffffff', 12) or z.rect(200+340*i, 1500, 24, 200, '#8a5a38') for i in range(3)]; x = 540+300*onda(t, 1.2); gente(z, x, 1720, CES, t, esc=1.4, mira=1 if math.cos(t*1.2) > 0 else -1, **camina(t, 8, .4), boca='oh', ceja=10); luz(z, t, b='#4a2a6a', f=.55); anio(z, t, 1.0, '1924', 540, 700) if t < k else confeti(z, t, 60)
@e('604 605', 540, 1100)
def _(z, t, d, m):
    k = m('605'); u = t-k; cuarto(z, '#4fa8b0', '#2f7088', '#5a4a4a')
    if u < 0: [z.rect(120, 760+230*i, 840, 24, '#8a5a38', 6) for i in range(3)]; z.circ(820, 728, 34, '#ffd84a'); gente(z, 420, 1660, CES, t, esc=1.55, brb=(1.9, .6), bra=(1.7, .8), boca='oh', ceja=16); quiz(z, t, .6, 740, 720, '¿Y ahora?', 84)
    else:
        mesa(z, 1420, '#c88a54'); n = d-k; it = [lambda: hoja(z, 0, 0, 130, .2), lambda: (z.rect(-75, -65, 150, 130, '#d8903c', 24), z.rect(-55, -48, 110, 96, '#f4c878', 18)), lambda: (z.poli([(-110, 60), (110, 60), (110, -70)], '#ffd84a'), z.circ(40, 20, 16, '#e0b030'), z.circ(80, -10, 12, '#e0b030')), lambda: z.circ(0, 0, 66, '#fff4e4', 1, 84), lambda: (z.circ(0, 0, 76, '#b8d83c'), z.circ(0, 0, 60, '#e4f4a0'), [z.lin([(0, 0), (56*math.cos(a), 56*math.sin(a))], 5, '#b8d83c') for a in (0, 1.05, 2.1, 3.14, 4.2, 5.2)]), lambda: (z.rect(-44, -90, 88, 190, '#8fa83c', 20), z.rect(-16, -140, 32, 60, '#7a3a2c', 8))]
        for i, f in enumerate(it): a = i*n/6.4; b = s(a, a+.35, u); x, y = 220+320*(i % 3), 930+300*(i//3); (z.en(x, y-500*(1-b)+10*onda(t, 2, i), 1.15, .06*onda(t, 2, i)), f(), z.fin()) if b > 0 else None
    luz(z, t, b='#22406a', f=.55)
@e('606 607', 540, 1150)
def _(z, t, d, m):
    k = m('607'); resta(z, t); acerca(z, t, d); multitud(z, 1540, 4, t, 1.05, t > k, 30, 1050, 'ja' if t > k else 'oh', sem=3)
    if t < k+2.2: gente(z, 540, 1700, CES, t, esc=1.5, brb=(1.2+.5*onda(t, 8), .6), bra=(1.1-.5*onda(t, 8), .6), boca='ja', ceja=12); z.rect(250, 1500, 580, 30, '#ffffff', 12); ensal(z, 540, 1450, 1.0, t, 1); [z.circ(340+400*i, 1700, 50, '#5d6874') for i in range(2)]; z.rect(280, 1530, 520, 130, '#c88a54', 10)
    else: gente(z, 330, 1700, TIA | dict(ropa='#8f63d8', pelo='#d8d2c8'), t, esc=1.5, brb=(1.8, .8), boca='son'); gente(z, 800, 1700, COC, t, esc=1.45, mira=-1, brb=(1.5, .3), boca='ja', lado=-1); quiz(z, t, k+2.4, 540, 720, '¿La mamá?', 90)
    luz(z, t, b='#4a2a6a', f=.5)
@e('608 609', 540, 1100, 0)
def _(z, t, d, m):
    k = m('609'); z.grad(0, 0, 0, 1400, [(0, '#3f6fd8', 1), (.6, '#ff8a6a', 1), (1, '#ffd98a', 1)]); [z.curva([(-60, 1300), (200, 1120), (420, 1230), (700, 1080), (900, 1210), (1140, 1120), (1140, 1500), (-60, 1500)], '#8a4a7a')]; z.arco(540, 1480, 430, math.pi, 6.28, 46, '#e8eef4'); [z.lin([(540+430*math.cos(a), 1480+430*math.sin(a)), (540, 1060)], 3, '#ffffff', .7) for a in (3.4, 3.7, 4.0, 4.3, 5.1, 5.4, 5.7, 6.0)]; [z.rect(-20+160*i, 1480-130-50*(i % 3), 150, 190+50*(i % 3), ARC[i % 6], 6) or [z.rect(10+160*i+56*j, 1390-50*(i % 3)+10, 34, 44, '#fff0b0', 4) for j in range(2)] for i in range(7)]; z.rect(0, 1500, W, 460, '#6a3a5a')
    ensal(z, 540, 1700, 1.25, t, .35); luz(z, t, b='#4a3a8a', f=.35); quiz(z, t, .5, 540, 760, '100 años', 130) if t < k else quiz(z, t, k+.1, 540, 760, '¿Lo sabías?', 110)
# ---------- 4 papas ----------
def papa(z, x, y, r, a=0, c='#ffd05a'): z.en(x, y, 1, a); z.curva([(-r, -r*.2), (-r*.4, -r*.8), (r*.5, -r*.7), (r, 0), (r*.5, r*.75), (-r*.5, r*.7)], c); z.curva([(-r*.6, -r*.1), (0, -r*.35), (r*.55, 0), (0, r*.2)], mez(c, '#c8802a', .3)); z.fin()
@e('701', 540, 1050)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#e2473c', 1), (1, '#ffb02e', 1)]); q = random.Random(4); [papa(z, 120+q.uniform(0, 840), 560+((q.uniform(0, 1200)+t*q.uniform(120, 260)) % 1300), q.uniform(40, 80), t*q.uniform(-2, 2)+i) for i in range(14)]; b = reb(0, .4, t); z.en(540, 1130, b*1.3, .05*onda(t, 3)); z.poli([(-220, -330), (220, -330), (200, 320), (-200, 320)], '#ffd166'); [z.poli([(-220+44*i, -330), (-176+44*i, -330), (-198+44*i, -366)], '#ffd166') for i in range(10)]; z.circ(0, 0, 150, '#ffffff'); papa(z, 0, 0, 100, .3); z.fin(); sello(z, t, 1.2, 'MENTIRA', 540, 1480, 130)
@e('702', 540, 1100)
def _(z, t, d, m):
    resta(z, t, '#4a8a78', '#2f5f68'); mesa(z, 1400, '#f3efe4', 330, 480, 300); k = d*.5; gente(z, 760, 1620, RICO, t, esc=1.45, mira=-1, brb=(1.3, .2) if t > k else (.8, 1.0), boca='x', ceja=-16, lado=-1); mv = camina(t, 6, .3) if t > k+.6 else {}; x = 260-260*s(k+.6, d, t); px = 560-330*s(k, k+.6, t); gente(z, x, 1660, CES, t, esc=1.4, mira=1 if t < k+.6 else -1, **{**mv, 'brb': (1.2, .3)}, boca='oh', ceja=12); z.circ(px, 1380, 110, '#ffffff', 1, 30); [z.rect(px-80+34*i, 1330-10*(i % 2), 26, 54, '#e8b040', 6) for i in range(5)]; luz(z, t, b='#23406a', f=.6); anio(z, t, .5, '1853', 540, 700)
@e('703', 540, 1150)
def _(z, t, d, m):
    k = d*.6; cuarto(z, '#c87a4a', '#8a4438', '#4a3434'); mesa(z, 1360, '#c88a54'); r = random.Random(int(t*12)); gente(z, 420, 1660, CRU, t, esc=1.6, brb=(1.3+.35*onda(t, 22), .5) if t < k else (2.2+.2*onda(t, 20), .8), bra=(1.1, .4), boca='x', ceja=-20); [z.circ(420+130*(1 if i % 2 else -1)+r.uniform(-10, 10), 760-((t*200+i*60) % 240), 26, '#ffffff', .6) for i in range(6)]
    if t < k: [papa(z, 640+((t*900+i*130) % 520), 1330-240*math.sin(math.pi*((t*900+i*130) % 520)/520), 46, i+t*5) for i in range(4)]; papa(z, 610, 1330, 70, 0, '#c89058')
    else: z.circ(760, 1330, 200, '#5d6874', 1, 60); [papa(z, 640+48*i, 1290-14*(i % 2)-8*abs(onda(t, 12, i)), 46, i) for i in range(6)]; [z.circ(620+r.uniform(0, 260), 860+r.uniform(0, 400), 5, '#ffffff') for _ in range(50)]; z.en(720, 800, 1.2, 2.6+.2*onda(t, 20)); z.rect(-50, -110, 100, 160, '#dfe6ee', 20); z.rect(-50, -110, 100, 44, '#8f9cab', 16); z.fin()
    luz(z, t, 560, 1150, b='#4a2a5a', f=.6)
@e('704 705', 540, 1100)
def _(z, t, d, m):
    k = m('705'); resta(z, t, '#4a8a78', '#2f5f68'); mesa(z, 1420, '#f3efe4', 200, 680, 300); gente(z, 540, 1640, RICO, t, esc=1.6, brb=(1.6+.5*onda(t, 6), 1.2), boca='ja', ceja=16); [papa(z, 400+48*i, 1390-20*(i % 2), 44, i) for i in range(7)]; [coraz(z, 200+170*i, 1000-((t*160+i*130) % 420), 34) for i in range(5)] if t < k else None; luz(z, t, b='#23406a', f=.55); z.rect(0, 0, W, H, '#1a1838', 0, .45*s(k, k+.3, t)); sello(z, t, k+1.4, 'NO CUADRA', 540, 1050, 130)
@e('706', 540, 1050)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#5a3a8a', 1), (1, '#c8587a', 1)]); acerca(z, t, d); z.en(540, 1050, 1.15*reb(0, .5, t), -.05+.02*onda(t, 1.5)); z.rect(-320, -300, 640, 620, '#7a3a2c', 20); z.poli([(-300, -280), (0, -250), (0, 300), (-300, 280)], '#fff4dc'); z.poli([(300, -280), (0, -250), (0, 300), (300, 280)], '#f3e6c8'); [z.rect(40, -190+34*i, 220-(i % 3)*30, 11, '#a89878', 5) for i in range(12)]; papa(z, -150, -90, 80, .3); papa(z, -190, 60, 60, 1.2); papa(z, -90, 90, 60, 2.2); z.fin(); a = s(1.6, 2.1, t); b = s(2.3, 2.8, t); z.lin([(150, 1600), (150+780*b, 1600)], 12, '#ffffff', a); txt(z, '1817', 200, 1560, 100, '#ffd166', a, 18); txt(z, '1853', 870, 1560, 100, '#ffffff', b, 18); quiz(z, t, 3.0, 540, 720, '36 años antes', 90, '#ffffff'); z.polvo(t, 18)
@e('707 708', 540, 1100)
def _(z, t, d, m):
    k = m('708'); resta(z, t, '#e0a04a', '#b86a3c'); acerca(z, t, d); multitud(z, 1520, 3, t, 1.1, 0, 30, 1050, 'ja', sem=4)
    for i in range(3): x = 200+340*i; z.rect(x-140, 1470, 280, 28, '#ffffff', 12); z.poli([(x-90, 1380), (x+90, 1380), (x+70, 1470), (x-70, 1470)], '#a8683c'); [papa(z, x-60+30*j, 1370-16*(j % 2), 36, j) for j in range(5)]
    gente(z, 540, 1740, CRU, t, esc=1.5, brb=(1.0, 1.6) if t < k else (2.3, .4), bra=(1.0, 1.6) if t < k else (2.3, .4), boca='son' if t < k else 'ja', ceja=8); luz(z, t, b='#6a2f5a', f=.5); (z.en(540, 850, reb(k+.8, k+1.2, t)+.001), z.poli([(130*math.sin(i*.628)*(1 if i % 2 == 0 else .45), -130*math.cos(i*.628)*(1 if i % 2 == 0 else .45)) for i in range(10)], '#ffd166'), z.fin()) if t > k+.8 else None
@e('709', h=0)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#3fb06a', 1), (1, '#d8f08a', 1)]); z.circ(540, 1250, 400, '#ffffff', 1, 180); q = random.Random(9); [papa(z, 540+q.uniform(-270, 270), 1210+q.uniform(-110, 90), 70, q.uniform(0, 6)) for _ in range(16)]; a, b = s(.9, 1.2, t), s(1.6, 1.9, t); z.en(260, 860, 1.4*a+.01, .3); z.circ(0, 0, 76, '#8fc83c'); z.circ(0, 0, 60, '#e4f4a0'); [z.lin([(0, 0), (56*math.cos(i), 56*math.sin(i))], 5, '#8fc83c') for i in range(6)]; z.fin(); [gota(z, 330+40*i, 940+((t*400+i*90) % 220), 14, '#c8e86a') for i in range(3)] if a else None; z.en(800, 830, 1.2*b+.01, .4); z.rect(-60, -140, 120, 250, '#e2262e', 24); z.poli([(-30, -140), (30, -140), (10, -210), (-10, -210)], '#ffffff'); z.rect(-60, -60, 120, 90, '#fff8e8'); z.fin(); [gota(z, 700+40*i, 960+((t*420+i*70) % 200), 14, '#e2262e') for i in range(3)] if b else None; quiz(z, t, 2.3, 540, 1640, '¿Con todo?', 120, '#ffffff')
# ---------- 3 velcro ----------
def perro(z, x, y, t, s_=1, bolas=1, corre=0, col='#c8793c', mira=1):
    z.en(x, y, (s_*mira, s_)); c2 = mez(col, '#000000', .2); b = 8*abs(onda(t, 9))*corre
    for i, px in enumerate((-120, -80, 90, 130)): a = .5*onda(t, 9, i*1.6)*corre; _p = px+110*math.sin(a); z.lin([(px, -130-b), (_p, -6)], 34, c2 if i % 2 else col)
    z.lin([(-170, -200-b), (-240, -280+26*onda(t, 11)-b)], 26, col); z.curva([(-190, -190-b), (-150, -260-b), (0, -270-b), (140, -270-b), (180, -190-b), (120, -110-b), (-130, -110-b)], col); z.curva([(120, -240-b), (150, -350-b), (240, -380-b), (300, -330-b), (380, -300-b), (370, -250-b), (260, -230-b), (180, -190-b)], col); z.curva([(170, -360-b), (140, -300-b), (150, -230-b), (190, -250-b), (210, -340-b)], c2); z.circ(268, -322-b, 12, '#1c1210'); z.circ(378, -286-b, 18, '#1c1210'); z.arco(330, -262-b, 26, .4, 2.4, 6, '#5a2a1c')
    if bolas: q = random.Random(2); [abrojo(z, q.uniform(-160, 130), q.uniform(-260, -130)-b, 24) for _ in range(9)]; abrojo(z, 210, -270-b, 22)
    z.fin()
def abrojo(z, x, y, r): [z.lin([(x, y), (x+r*1.5*math.cos(i*.5236), y+r*1.5*math.sin(i*.5236))], r*.16, '#5a7a2c') for i in range(12)]; z.circ(x, y, r, '#8fa83c'); z.circ(x-r*.25, y-r*.25, r*.4, '#b8d05a')
def monte(z, t, y=1420): z.grad(0, 0, 0, y, [(0, '#3fa0e0', 1), (1, '#d8f4ff', 1)]); z.circ(850, 700, 90, '#fff4b0'); [z.poli([(x-330, y-60), (x, y-h), (x+330, y-60)], c) or z.poli([(x-80, y-h+130), (x, y-h), (x+80, y-h+130), (x+20, y-h+100), (x-30, y-h+140)], '#ffffff') for x, h, c in ((180, 640, '#7a8ac8'), (620, 760, '#6a7ab8'), (980, 580, '#8a9ad0'))]; z.curva([(-60, y-40), (300, y-120), (700, y-60), (1140, y-130), (1140, y+60), (-60, y+60)], '#6ab85a'); z.rect(0, y, W, H-y, '#4f9a48')
@e('801', 540, 1050)
def _(z, t, d, m):
    monte(z, t); w = 14*onda(t, 40)*(t % 1.5 < .5); perro(z, 480+w, 1640, t, 1.7); quiz(z, t, 1.5, 250, 860, '¿Velcro?', 100); luz(z, t, b='#3a6a9a', f=.3)
@e('802 803', 540, 1100)
def _(z, t, d, m):
    k = m('803'); z.c.save(); monte(z, t); z.c.restore(); o = t*160; [(z.lin([(x, 1500+60*(i % 3)), (x+10*onda(t, 2, i), 1390+60*(i % 3))], 10, '#3f7a38'), abrojo(z, x+10*onda(t, 2, i), 1380+60*(i % 3), 26)) for i in range(9) for x in [(i*150-o) % 1350-130]]
    if t < k: gente(z, 420, 1660, GEO, t, esc=1.45, **camina(t, 6, .45), boca='son'); perro(z, 780, 1680, t, .95, 0, 1)
    else: gente(z, 330, 1680, GEO, t, esc=1.6, brb=(.7+.2*onda(t, 10), .3), bra=(.5, .4), inc=.2, cab=.2, boca='x', ceja=-14); [abrojo(z, 270+q_[0], 1400+q_[1], 22) for q_ in ((10, 0), (60, 60), (20, 130), (80, 190), (40, -120), (110, -80))]; perro(z, 780, 1690, t, 1.15, 1)
    luz(z, t, b='#3a6a9a', f=.3); anio(z, t, .6, '1941', 540, 700) if t < k else None
@e('804 805', 540, 1050)
def _(z, t, d, m):
    k = m('805'); u = t-k
    if u < 0:
        cuarto(z, '#c89058', '#8a5a48', '#4a3438'); mesa(z, 1360); gente(z, 330, 1640, GEO | dict(gorra=None), t, esc=1.5, brb=(1.2, .6), inc=.12, cab=.18, boca='son'); z.en(700, 1360, 1.35); z.rect(-110, -26, 220, 26, '#2b2f4a', 8); z.lin([(70, -20), (70, -190), (10, -240)], 30, '#2b2f4a'); z.rect(-50, -90, 130, 16, '#8f9cab', 5); z.en(-20, -190, 1, -.35); z.rect(-26, -110, 52, 190, '#e0a93a', 12); z.rect(-34, -140, 68, 40, '#2b2f4a', 10); z.fin(); abrojo(z, 0, -112, 18); z.fin(); luz(z, t, 640, 1120, 950, b='#33265a', f=.7)
    else:
        z.rect(0, 0, W, H, '#0f1c3c'); z.circ(540, 1060, 500, '#d8f4c0'); z.c.save(); z.c.new_path(); z.c.arc(540, 1060, 500, 0, 6.3); z.c.clip(); acerca(z, u, d-k, 540, 1060, .25); jal = 26*max(0, onda(t, 3)); [z.curva([(x, 1700), (x-6, 1100-jal), (x+10, 960-jal), (x+70, 900-jal), (x+130, 960-jal), (x+116, 1030-jal)], '#5f8a2c', 1, False, 34) for x in range(80, 1000, 180)]; [z.arco(150+180*i+20, 1000, 74, .2, 3.0, 20, '#e0567a') or z.arco(150+180*i+20, 940, 74, 3.3, 6.2, 20, '#ff8fb0', .8) for i in range(-1, 6)]; z.c.restore(); z.arco(540, 1060, 500, 0, 6.3, 34, '#2b2f4a'); quiz(z, u, .5, 540, 640, '¡Ganchos!', 120)
@e('806 807', 540, 1050)
def _(z, t, d, m):
    k = m('807'); u = t-k
    if u < 0: z.grad(0, 0, 0, H, [(0, '#1f6fb0', 1), (1, '#5ad0c0', 1)]); c = s(.3*d*.5, d*.25+.6, t); c = .5+.5*math.sin(t*2.2-1.5); g = 210*(1-c); z.rect(80, 780-g, 920, 120, '#e2473c', 20); [z.curva([(130+90*i, 895-g), (130+90*i, 970-g), (160+90*i, 1000-g), (190+90*i, 960-g)], '#ffd166', 1, False, 16) for i in range(10)]; z.rect(80, 1180+g*.3, 920, 120, '#2b4a9a', 20); [z.arco(130+90*i, 1130+g*.3, 48, 3.0, 6.4, 13, '#bfe4ff') for i in range(10)]; txt(z, 'ganchos', 540, 860-g, 72, '#ffffff'); txt(z, 'rizos', 540, 1264+g*.3, 72, '#ffffff')
    else:
        q = s(2.0, 2.4, u); cuarto(z, '#9a7ac0', '#5a4a8a', '#4a3a58'); 
        if q < .5: gente(z, 540, 1660, GEO | dict(gorra=None), t, esc=1.4, brb=(1.5, .7), bra=(1.3, .8), boca='x', ceja=-8); [gente(z, x, 1690, GENTE[i], t, esc=1.35, mira=1 if x < 540 else -1, inc=.1*onda(t, 9, i), brb=(1.5, .1), boca='ja') for i, x in enumerate((130, 330, 780, 970))]; [txt(z, 'JA', 200+680*(i % 2)+40*onda(t, 3, i), 860+110*(i//2), 80, ARC[i+1], 1, 14) for i in range(4)]
        else: z.rect(120, 820, 840, 640, '#8a5a38', 14); [z.lin([(170+30*i, 860), (170+30*i, 1420)], 6, ARC[i % 6]) for i in range(26)]; y = 1080; x = 540+340*onda(t, 5); z.rect(150, y-20, 780, 40, '#ffd166', 8); z.curva([(x-90, y), (x, y-34), (x+90, y), (x, y+34)], '#ffffff'); gente(z, 540, 1800, GEO | dict(gorra=None), t, esc=1.3, brb=(1.9, .3), bra=(1.8, .3), boca='ja'); quiz(z, u, 3.4, 540, 740, '¡Nylon!', 110)
    luz(z, t, b='#33306a', f=.4)
@e('808 809', 540, 1100, 0)
def _(z, t, d, m):
    k = m('809'); z.grad(0, 0, 0, H, [(0, '#ffb02e', 1), (1, '#ff6f5a', 1)])
    if t < k: u = t; anio(z, t, .2, '1955', 540, 700, '#ffffff'); a = s(2.4, 2.9, t); z.rect(110, 900, 860*reb(1.9, 2.4, t)+.1, 190, '#7a2f8a', 30); txt(z, 'velours', 400, 1030, 110, '#ffffff', a); z.rect(110, 1180, 860*reb(3.0, 3.5, t)+.1, 190, '#1f6fb0', 30); txt(z, 'crochet', 400, 1310, 110, '#ffffff', s(3.1, 3.5, t)); txt(z, 'terciopelo', 790, 1015, 46, '#f0c8ff', a); txt(z, 'gancho', 790, 1295, 46, '#bfe4ff', s(3.1, 3.5, t))
    else: o = max(0, onda(t, 5)); z.curva([(170, 1500), (160, 1200), (330, 1080), (520, 1120), (760, 1330), (930, 1390), (960, 1500)], '#3fb0e0'); z.rect(150, 1480, 830, 80, '#ffffff', 30); z.rect(240, 1040, 260, 90, '#2f8fc0', 40); [(z.en(400+110*i, 1190+66*i, 1, .4-1.3*o), z.rect(-30, -42, 270, 74, '#ffd166', 24), z.fin()) for i in range(2)]; [z.lin([(740+60*math.cos(a), 1010+60*math.sin(a)), (740+130*math.cos(a), 1010+130*math.sin(a))], 14, '#ffffff', o) for a in [i*.785 for i in range(8)]]; txt(z, '¡Rrrras!', 540, 820+10*onda(t, 20), 150, '#ffffff', .3+.7*o, 24)
# ---------- 2 notitas ----------
def nota(z, x, y, r, a=0, c='#ffe04a', l=1, dob=.12): z.en(x, y, 1, a); z.poli([(-r, -r), (r, -r), (r, r*(1-dob*2)), (r*(1-dob*3), r), (-r, r)], c); z.poli([(r, r*(1-dob*2)), (r*(1-dob*3), r), (r*(1-dob*2.4), r*(1-dob*2.6))], mez(c, '#000000', .18)); [z.lin([(-r*.65, -r*.4+r*.42*i), (r*(.6-.3*(i % 2)), -r*.4+r*.42*i)], r*.08, '#7a6a2a', .8) for i in range(3)] if l else None; z.fin()
@e('901', 540, 1000)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#2f9f8a', 1), (1, '#a8e8a0', 1)]); k = d*.6; z.rect(140, 700, 800, 660, '#fff8e8', 26); u = (t % 1.7)/1.7; f = s(.45, 1, u); nota(z, 540+60*onda(t, 4)*f, 960+900*f*f, 170, .7*f*onda(t, 5)); frasco(z, 860, 1660, 1.1, '#bfe8ff', '#8f9cab'); quiz(z, t, .4, 250, 1580, '¿?', 150, '#ffffff'); luz(z, t, b='#2a5a8a', f=.35); confeti(z, t, 60) if t > k else None
@e('902 903', 540, 1100)
def _(z, t, d, m):
    k = m('903'); 
    if t < k: lab(z, t, '#e08a5a', '#b05a5a'); mesa(z, 1330, '#c8d2dc'); q = .5+.5*onda(t, 4); gente(z, 330, 1640, SIL, t, esc=1.5, brb=(1.3+.25*q, .3), boca='x' if t < 3 else 'oh', ceja=12); z.rect(560, 1290, 340, 40, '#fff8e8', 8); z.poli([(580, 1290), (880, 1290), (880-40*q, 1290-220*q), (580+30*q, 1290-240*q)], '#8fc8ff'); [z.lin([(620+60*i, 1290), (620+56*i, 1290-60*q)], 4, '#ffffff', 1-q) for i in range(5)]
    else: cuarto(z, '#6a8ac8', '#4a5a9a', '#4a4458'); z.rect(330, 660, 620, 420, '#fff8e8', 14); [gota(z, 470+150*i, 880, 50, '#8fc8ff') for i in range(3)]; gente(z, 180, 1560, SIL, t, esc=1.35, brb=(1.9+.1*onda(t, 5), .1), boca='ja', ceja=10); [gente(z, 330+230*i, 1780, GENTE[i+2], t, esc=1.35, mira=-1, brb=(.4, 2.1), boca='x', ojos=.35, cab=.1*onda(t, 1.5, i)) for i in range(4)]; quiz(z, t, k+.8, 800, 1240, 'zzz', 100, '#d8dcff')
    luz(z, t, b='#3a2f6a', f=.55); anio(z, t, .6, '1968', 540, 700) if t < k else None
@e('904 905', 540, 1100)
def _(z, t, d, m):
    k = m('905')+1.6; z.grad(0, 0, 0, 1500, [(0, '#7a3f9a', 1), (1, '#e07a8a', 1)]); [z.rect(110+240*i, 640, 140, 460, ARC[(i*2) % 6], 70, .55) for i in range(4)]; z.rect(0, 1500, W, 460, '#5a2f4a'); acerca(z, t, d); [gente(z, 90+225*i, 1480, GENTE[i], t, esc=1.1, brb=(1.0, 1.1), bra=(1.0, 1.1), boca='oh' if onda(t, 5, i) > 0 else 'ja') for i in range(5)]
    gente(z, 540, 1720, ART, t, esc=1.6, brb=(1.0, 1.0), bra=(.9, 1.1), boca='oh' if t < k else 'x', ceja=0 if t < k else 18, vistay=0 if t < k else 6); z.en(650, 1330, 1.4); z.poli([(-120, -50), (0, -20), (0, 60), (-120, 30)], '#fff4dc'); z.poli([(120, -50), (0, -20), (0, 60), (120, 30)], '#f3e6c8'); z.fin()
    for i in range(7): u = max(0, t-k-.12*i); y = 1290+500*u*u; z.en(560+50*i+60*onda(u, 5, i)*min(1, u*2), min(1760+10*i, y), 1, u*3+i); z.rect(-16, -46, 32, 92, ARC[i % 6], 4); z.fin()
    [txt(z, '♪', 140+190*i, 900-((t*120+i*90) % 330), 100, '#ffffff', .8, 0, 'DejaVu Sans') for i in range(5)] if t < k else None; luz(z, t, b='#4a2a7a', f=.45)
@e('906 907', 540, 1100)
def _(z, t, d, m):
    k = m('907'); 
    if t < k: z.grad(0, 0, 0, H, [(0, '#ff8a5a', 1), (1, '#ffd98a', 1)]); z.en(540, 1200, 1.2); z.rect(-400, -330, 800, 640, '#7a3a5a', 20); z.poli([(-380, -310), (0, -280), (0, 290), (-380, 270)], '#fff8e8'); z.poli([(380, -310), (0, -280), (0, 290), (380, 270)], '#f6ead2'); [z.rect(-340+390*j, -210+60*i, 280-(i % 2)*50, 14, '#c8b898', 6) for i in range(7) for j in range(2)]; z.fin(); c = (t*.75) % 1; q = s(0, .35, c)-s(.6, .95, c); nota(z, 760, 900-330*(1-q)+0, 130, .5*(1-q)); quiz(z, t, 1.2, 330, 740, '¡Funciona!', 90, '#ffffff')
    else: u = t-k; lab(z, t, '#5a9ac8', '#3a6a9a'); z.rect(90, 1000, 440, 520, '#8a5a38', 10); z.rect(110, 1020, 400, 500, '#2a3050', 8); [z.rect(150, 1440-24*i, 320, 20, mez('#ffe04a', '#e0b82a', (i % 2)*.6), 4) for i in range(14)]; gente(z, 780, 1660, ART, t, esc=1.5, mira=-1, brb=(1.5+.1*onda(t, 5), .1), boca='oh' if u < 2 else 'ja', ceja=14, lado=-1); [nota(z, 330+90*i, 900-40*i+16*onda(t, 3, i), 70, .3*onda(t, 2, i), '#ffe04a', 0) for i in range(3)] if u > 2 else None; quiz(z, u, .4, 540, 720, '¿Amarillas?', 100)
    luz(z, t, b='#3a3a8a', f=.35)
@e('908 909', 540, 1100, 0)
def _(z, t, d, m):
    k = m('909'); u = t-k; cuarto(z, '#5ac0b0', '#3a8a98', '#6a5a5a'); q = random.Random(7); n = int(46*s(0, 2.6, t)); [nota(z, 90+130*(i % 8)+q.uniform(-14, 14), 580+125*(i//8)+q.uniform(-14, 14), 54, q.uniform(-.2, .2)+.03*onda(t, 2, i), ('#ffe04a', '#ff8fb0', '#8fe08a', '#8fd0ff')[i % 4]) for i in range(n)]; gente(z, 540, 1740, HOY, t, esc=1.5, brb=(2.0+.2*onda(t, 6), .3), boca='ja'); luz(z, t, b='#2a5a8a', f=.35); anio(z, t, .4, '1980', 540, 1480, '#ffffff') if u < 0 else None
    if u > 0: b = reb(0, .4, u); nota(z, 540, 1000, 330*b+.1, .05*onda(t, 2), '#ffe04a', 0); txt(z, 'No olvidar:', 540, 940, 80, '#5a4a1a', b); txt(z, '¿¿??', 540, 1120, 150, '#e2473c', b)
# ---------- 1 nachos ----------
def plato(z, x, y, s_=1, t=0): z.en(x, y, s_); z.circ(0, 40, 330, '#ffffff', 1, 120); z.circ(0, 34, 270, '#e0ecf4', 1, 92); q = random.Random(5); [nacho(z, q.uniform(-210, 210), q.uniform(-80, 60), 84, q.uniform(-1.6, 1.6)) for _ in range(13)]; z.fin(); [z.curva([(x-120*s_+110*i*s_, y-120*s_), (x-100*s_+110*i*s_+16*onda(t, 3, i), y-200*s_), (x-120*s_+110*i*s_-16*onda(t, 3, i), y-280*s_)], '#ffffff', .5, False, 12) for i in range(3)]
def papel(z, t, y=640): [z.poli([(30+130*i, y+20*onda(t, 2, i)*.4), (140+130*i, y+20*onda(t, 2, i)*.4), (140+130*i+10*onda(t, 3, i), y+110), (85+130*i+10*onda(t, 3, i), y+140), (30+130*i+10*onda(t, 3, i), y+110)], ARC[i % 6]) or z.circ(85+130*i+6*onda(t, 3, i), y+62, 24, '#ffffff', .6) for i in range(8)]; z.lin([(0, y), (W, y)], 6, '#ffffff')
@e('1001', 540, 1100)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#1f8a4c', 1), (.5, '#ffd166', 1), (1, '#e2473c', 1)]); papel(z, t); k = d-1.0; gente(z, 540, 1680, NAC, t, esc=1.75, brb=(1.7+.1*onda(t, 5), .7), bra=(1.5, .8), boca='ja', ceja=10); plato(z, 540, 1590, 1.0*reb(.3, .8, t)+.01, t); quiz(z, t, k, 540, 1370, '¡Nacho!', 170, '#ffffff'); luz(z, t, b='#6a3a6a', f=.25)
@e('1002', 540, 1100)
def _(z, t, d, m):
    noche(z, t, 1500); z.rect(140, 720, 800, 780, '#d8703c', 10); z.rect(110, 690, 860, 60, '#8a3a2c', 8); z.rect(240, 780, 600, 150, '#1a2a5a', 20); txt(z, 'Club Victoria', 540, 880, 80, '#ffd166'); [z.circ(250+58*i, 775+160*j, 9, '#fff0b0', .4+.6*(int(t*4+i) % 2)) for i in range(11) for j in range(2)]; z.rect(440, 1060, 200, 440, '#ffcf7a', 100); z.rect(440, 1200, 200, 300, '#ffcf7a'); [V8.ventana(z, x, 1080, 150, 170, '#ffcf7a', '#8a3a2c') for x in (210, 720)]; z.rect(0, 1500, W, 460, '#5a4a6a'); [z.curva([(x, 1500), (x-10, 1300), (x+10, 1250), (x+40, 1300), (x+40, 1500)], '#3f9a5a') for x in (50, 990)]; gente(z, 400, 1640, NAC, t, esc=1.35, brb=(1.9+.25*onda(t, 4), .3), boca='ja'); z.sombra([(540, 1200, 850, '#ffdca0', 1)], '#33377a', .6); z.halo(540, 1300, 380, '#ffcf7a', .4); anio(z, t, 2.0, '1943', 540, 620)
@e('1003', 540, 1100)
def _(z, t, d, m):
    k = d*.62; resta(z, t, '#3f9a8a', '#2a6a78'); 
    if t < k: v = s(0, 1.0, t); [gente(z, 1120+180*i-500*v, 1660, SEN[i], t, esc=1.45, mira=-1, **(camina(t, 7, .35) if v < 1 else dict(brb=(.6, 1.5), bra=(.2, .3))), boca='oh' if v == 1 else 'son', lado=-1) for i in range(3)]; gente(z, 250, 1680, NAC, t, esc=1.45, brb=(1.6, .3), boca='son', ceja=8); quiz(z, t, 1.3, 740, 720, '¡Hambre!', 96)
    else: u = t-k; z.rect(0, 0, W, 1520, '#c8a878'); [z.rect(i*120, 520, 114, 114, ('#ffffff', '#3f8fb0')[i % 2], 4) for i in range(9)]; z.rect(560, 1100, 420, 420, '#5d6874', 16); z.rect(600, 1200, 340, 240, '#2b2f3a', 12); z.lin([(330, 700), (330, 780)], 10, '#5a3a2c'); z.curva([(290, 780), (370, 780), (400, 1080), (330, 1110), (260, 1080)], '#ffffff'); z.curva([(610, 1090), (600, 1010), (640, 960), (720, 950), (790, 980), (790, 1090)], '#ffffff'); gente(z, 250, 1700, NAC, t, esc=1.5, mira=1, brb=(1.4, .8), bra=(1.3, .8), boca='oh', ceja=18, vista=6*onda(t, 6)); quiz(z, u, .3, 700, 860, '¿Y el chef?', 90)
    luz(z, t, b='#23306a', f=.5)
@e('1004 1005', 540, 1150)
def _(z, t, d, m):
    k = m('1005'); u = t-k; z.rect(0, 0, W, 1520, '#ffc27a'); [z.rect(i*120, 520+120*j, 114, 114, ('#ffffff', '#e2473c')[(i+j) % 2], 4, .8) for i in range(9) for j in range(2)]; z.rect(0, 1520, W, 440, '#8a4a38')
    if u < 0: x = -100+640*s(0, 1.1, t); gente(z, x, 1680, NAC, t, esc=1.6, **(camina(t, 8, .4) if t < 1.1 else dict(brb=(1.9, .9), bra=(1.8, 1.0))), boca='son', ceja=-6); z.rect(640, 1150, 400, 370, '#5d6874', 16); z.rect(680, 1240, 320, 220, '#2b2f3a', 12); quiz(z, t, 1.6, 800, 900, '¡Yo mero!', 110)
    else:
        n = d-k; h = s(n-1.5, n-1.1, u); mesa(z, 1420, '#c88a54')
        if h < .5: z.circ(540, 1390, 330, '#8f9cab', 1, 60); q = random.Random(5); a, b, c = s(.5, 1.3, u), s(1.5, 2.1, u), s(2.2, 2.9, u); [nacho(z, 320+72*i, 1350-30*(i % 2)-700*(1-min(1, a*1.6-i*.08) if a*1.6-i*.08 > 0 else 1), 84, q.uniform(-.8, .8), b > .8, c > .8) for i in range(7)]; [z.en(300+q.uniform(0, 480), 760+((u*600+i*70) % 560), 1, i) or z.rect(-22, -5, 44, 10, '#ffd84a', 4) or z.fin() for i in range(16)] if 0 < b < 1 else None; [z.circ(320+72*i, 800+560*s(0, 1, c*1.3-i*.04), 20, '#3f9a4a') for i in range(7)] if 0 < c < 1 else None; gente(z, 540, 1330, NAC, t, esc=1.35, brb=(1.4+.3*onda(t, 9), .6), bra=(1.3-.3*onda(t, 9), .6), boca='son') if 0 else None
        else: z.rect(190, 800, 700, 700, '#5d6874', 30); z.rect(240, 900, 600, 460, '#ff8a2e', 24); z.rect(240, 1160, 600, 12, '#5a3a2c'); [nacho(z, 330+84*i, 1110-16*(i % 2), 76, .1*onda(t, 8, i)) for i in range(6)]; [z.curva([(290+80*i, 1350), (320+80*i, 1270+24*onda(t, 11, i)), (350+80*i, 1350)], '#ffd84a') for i in range(7)]; z.halo(540, 1130, 560, '#ffb03c', .5); [z.circ(300+120*i, 850, 20, '#e8eef4') for i in range(5)]
    luz(z, t, 540, 1200, b='#8a3a5a', f=.4)
@e('1006 1007', 540, 1150)
def _(z, t, d, m):
    k = m('1007'); resta(z, t, '#3f9a8a', '#2a6a78'); acerca(z, t, d); mesa(z, 1440, '#fff4e0', 60, 960, 260)
    if t < k: [gente(z, 200+340*i, 1650, SEN[i], t, esc=1.35, mira=1 if i < 1 else -1, brb=(1.4+.5*onda(t, 5, i), 1.2), boca='ja', ceja=12) for i in range(3)]; mesa(z, 1500, '#fff4e0', 60, 960, 260); plato(z, 540, 1470, .85, t); a = m('1006:nachos')-.2; (z.en(540, 740, reb(a, a+.5, t)), z.rect(-400, -100, 800, 210, '#1a2a5a', 26), txt(z, 'Nachos especiales', 0, 36, 84, '#ffd166'), z.fin()) if t > a else None
    else: gente(z, 540, 1700, NAC, t, esc=1.7, brb=(.9, 1.9), bra=(.2, .3), boca='son', ceja=6, cab=.06); [coraz(z, 200+170*i, 1000-((t*130+i*120) % 380), 32) for i in range(5)]; z.en(840, 1060, reb(k+.3, k+.7, t)+.001, .12); z.rect(-130, -170, 260, 330, '#fff8e8', 10); txt(z, 'PATENTE', 0, -100, 46, '#4a5a7a'); z.lin([(-100, -140), (100, 130)], 22, '#e2473c'); z.lin([(100, -140), (-100, 130)], 22, '#e2473c'); z.fin()
    luz(z, t, b='#23306a', f=.45)
@e('1008 1009', 540, 1100, 0)
def _(z, t, d, m):
    k = m('1009'); z.grad(0, 0, 0, H, [(0, '#5a2fa0', 1), (.6, '#ff5c8a', 1), (1, '#ffb02e', 1)]); papel(z, t); papel(z, t+1, 480)
    if t < k: multitud(z, 1760, 5, t, 1.25, 1, boca='ja', sem=1); z.en(540, 1180+20*onda(t, 3), 1.0, .05*onda(t, 2)); nacho(z, 0, 0, 330); [z.circ(-110+110*i, 60+40*(i % 2), 44, '#3f9a4a') or z.circ(-110+110*i, 60+40*(i % 2), 20, '#e6f2c0') for i in range(3)]; z.fin(); confeti(z, t, 80)
    else: u = t-k; plato(z, 540, 1300, 1.35, t); quiz(z, u, .3, 290, 900, '¿Con?', 120, '#ffffff'); quiz(z, u, 1.0, 790, 900, '¿Sin?', 120, '#ffffff'); z.curva([(200, 1700), (330, 1640), (480, 1690), (520, 1740), (380, 1760), (260, 1750)], '#3f9a4a'); z.lin([(200, 1700), (150, 1670)], 14, '#2a6a34')
# ---------- final ----------
@e('011 012', h=0)
def _(z, t, d, m):
    k = m('012'); z.grad(0, 0, 0, H, [(0, '#1f4f9a', 1), (1, '#4fc0c8', 1)]); it = [lambda: frasco(z, 0, 90, .5), lambda: espiral(z, (-50, 40), (50, 40), 80, 9, 34, ARC, 7), lambda: (z.rect(-50, -30, 100, 90, '#e2473c', 10), z.rect(-56, -50, 112, 26, '#ff9a8a', 8)), lambda: sarten(z, -30, 10, .34), lambda: paleta(z, 0, -10, .3), lambda: ensal(z, 0, 20, .34, t, .2), lambda: papa(z, 0, 0, 62), lambda: abrojo(z, 0, 0, 44), lambda: nota(z, 0, 0, 58), lambda: nacho(z, 0, 0, 72)]
    if t < k: [(z.en(200+230*(i % 4)+(115 if i > 7 else 0), 780+270*(i//4)+12*onda(t, 2.4, i), reb(.14*i, .14*i+.4, t)+.001), z.circ(0, 0, 104, '#ffffff', .92), f(), z.fin()) for i, f in enumerate(it)]
    else: u = t-k; z.rect(0, 1500, W, 460, '#1c3f78'); gente(z, 430, 1680, HOY, t, esc=1.7, brb=(1.3, .8), bra=(1.1, .8), boca='x' if u < 2.2 else 'ja', ceja=-10 if u < 2.2 else 16, cab=.14, vistay=5); z.curva([(620, 1330), (680, 1230), (800, 1210), (900, 1300), (840, 1390), (690, 1400)], '#8a5a8a'); q = s(2.2, 2.7, u); z.halo(760, 1300, 420*q+1, '#ffe27a', .9*q); [z.lin([(760+150*math.cos(a), 1300+150*math.sin(a)), (760+(150+80*q)*math.cos(a), 1300+(150+80*q)*math.sin(a))], 12, '#ffe27a', q) for a in [i*.628 for i in range(10)]]
@e('013', h=0)
def _(z, t, d, m):
    z.grad(0, 0, 0, H, [(0, '#e0487a', 1), (1, '#ff9a3c', 1)]); [(z.en(200+230*(i % 4)+(115 if i > 7 else 0), 800+280*(i//4)+16*onda(t, 5, i), reb(.05*i, .05*i+.35, t)+.001, .06*onda(t, 4, i)), z.rect(-94, -110, 188, 220, '#ffffff', 26), txt(z, str(10-i), 0, 42, 120, ARC[i % 6]), z.fin()) for i in range(10)]; quiz(z, t, .8, 540, 1640, 'Escribe el número', 84, '#ffffff')
def cierre(z, t, d, m): V8.cierre(z, t, d, lambda k: m('022'))
SC.append((cierre, ['021', '022'], (540, 1000)))
