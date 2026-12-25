"""801 · El microondas. Una función por escena: f(z, t, d, m) — t segundos dentro de la escena, d duración, m('11') = cuándo empieza esa frase."""
from motor import *
PIEL = '#d9a47c'
NINO = dict(ropa='#5f7f8f', pant='#4a3a34', piel=PIEL, pelo='#5a3524', peinado='nino', esc=.98, pierna=150, torso=160, brazo=82, ancho=104, cab=64, gorra='#7b5a3c')
MAR = dict(ropa='#23416e', pant='#23416e', piel=PIEL, pelo='#4a2c1f', gorra='#eee7d8', camisa='#e8e0d0')
PER = dict(ropa='#7d6a4a', pant='#3b3a4c', piel=PIEL, pelo='#8a8078', peinado='calvo', camisa='#efe6d2', corbata='#a83e33', ancho=136, bolsa=1)
COL = dict(ropa='#4c7a72', pant='#38324a', piel='#b97f57', pelo='#241712', lentes='#1a1a22', camisa='#e9e2d2', corbata='#d8a53c')
TIA = dict(ropa='#8f4b5a', pant='#4a2f3e', falda='#6d3a4a', piel=PIEL, pelo='#6b4630', peinado='chongo', mandil='#e6dcc6')
TIO = dict(ropa='#5b6b48', pant='#40372f', piel='#cf9a72', pelo='#4a2f20', bigote='#4a2f20')
COC = dict(ropa='#e9e4d8', pant='#4a5260', piel='#a8704c', pelo='#20140f', gorra='#f3efe6', mandil='#b8c4c8')
MAMA = dict(ropa='#d08a3c', pant='#6b3b2c', falda='#c2603c', piel='#c98d64', pelo='#2b1912', peinado='largo')
HOY = dict(ropa='#4f8f94', pant='#39526e', manga='#4f8f94', piel='#b97f57', pelo='#1f1410', peinado='corto')
INV = dict(ropa='#5a5470', pant='#322e40', piel='#d3a37f', pelo='#d8d2c8', peinado='corto', lentes='#2a2630', camisa='#eee6d6', corbata='#3f7f7a')
CAL = '#ffcf86'
def pared(z, a='#6b5a78', b='#4a3d5c', piso='#5b4636', y=1470):
    z.grad(0, 300, 0, y, [(0, b, 1), (1, a, 1)]); z.rect(0, y, W, H-y, piso); z.rect(0, y-16, W, 18, mez(piso, '#000000', .35))
def acerca(z, t, d, x=540, y=1050, k=.07): e = 1+k*min(1, t/d); z.c.translate(x, y); z.c.scale(e, e); z.c.translate(-x, -y)

def dulce_(z, t, d, m):
    pared(z, '#5a4a6e', '#3a2f54', '#3f3350', 1640); acerca(z, t, d, 540, 1000, .10); k = m('02')
    # saco enorme en primer plano; la mano sube con el dulce
    of = '#5a4c36'; z.curva([(40, 2050), (70, 1420), (250, 1200), (540, 1150), (830, 1200), (1010, 1420), (1040, 2050)], of); z.poli([(450, 1158), (650, 1158), (560, 1560)], PER['camisa']); z.poli([(520, 1166), (586, 1166), (604, 1440), (556, 1520), (506, 1440)], PER['corbata']); z.lin([(450, 1158), (556, 1700), (556, 2050)], 8, '#40361f'); z.lin([(650, 1158), (560, 1560)], 8, '#40361f')
    u = s(.05, .8, t); by = 1500-600*u+8*onda(t, 2); q = .12+.88*s(.3, 4.2, t); z.rect(660, 1560, 270, 260, mez(of, '#000000', .2), 24); z.rect(660, 1560, 270, 24, mez(of, '#000000', .4), 10)
    z.grupo(); z.curva([(1010, 2100), (1090, 1500), (1010, by+330), (900, by+190), (790, by+200), (770, by+300), (800, 1560), (760, 2100)], PER['ropa']); z.curva([(888, by+205), (800, by+215), (776, by+120), (880, by+104)], PER['camisa']); z.suelta('#ffd89a', -7, -3)
    dulce(z, 500, by, 1.75, q, t); z.curva([(752, by+150), (712, by+40), (742, by-74), (836, by-100), (900, by-20), (896, by+130)], PIEL); [z.curva([(760, by-66+46*n), (664-6*(n % 2), by-58+46*n), (660, by-20+46*n), (764, by-18+46*n)], mez(PIEL, '#7a2f1c', .05+.06*n)) for n in range(4)]
    for i in range(5): v = ((t*.55+i*.37) % 1.3)/1.3; z.circ(330+i*78, by+260+v*v*800, 15*(1-v*.3), '#6a3a22') if t > 1.2 else None
    z.sombra([(560, 960, 980, '#ffd9a0', 1)], '#1d1b3c'); z.halo(540, 900, 520, '#ff9a4a', .22); z.polvo(z and t, 22)
    if t > k:
        for i, (x, y, e, a) in enumerate(((210, 660, .7, -.2), (520, 700, .75, .06), (870, 650, .62, .2))): u = reb(k+.12*i, k+.5+.12*i, t); z.en(x, y+10*onda(t, 2, i), e*u+.001, a); z.arco(0, -60, 70, -2.7, 1.1, 34, '#ffd166'); z.lin([(32, 0), (4, 36), (4, 66)], 34, '#ffd166'); z.circ(4, 128, 22, '#ffd166'); z.fin()

def bebe(z, t, d, m):
    z.grad(0, 0, 0, 1500, [(0, '#28386e', 1), (.7, '#4a5f94', 1), (1, '#7a86aa', 1)]); q = random.Random(5); acerca(z, t, d, 760, 1250, .12); [z.circ(q.uniform(0, W), q.uniform(330, 1000), q.uniform(1.5, 4), '#fff4d6', .9) for _ in range(60)]; z.circ(230, 720, 74, '#f6edcf')
    z.curva([(-60, 1500), (-60, 1160), (200, 1060), (480, 1150), (760, 1040), (1140, 1130), (1140, 1500)], '#2f4a5e'); z.rect(0, 1400, W, 560, '#dfe6ec'); z.curva([(-40, 1420), (300, 1370), (700, 1420), (1120, 1380), (1120, 1500), (-40, 1500)], '#eef2f4')
    for x, h in ((60, 420), (170, 330), (1010, 380), (400, 260)): [z.poli([(x-h*(.30-.07*i), 1410-h*.26*i), (x+h*(.30-.07*i), 1410-h*.26*i), (x, 1410-h*(.42+.26*i))], '#27514c') for i in range(3)]
    # casita
    z.rect(560, 1080, 420, 350, '#8a5a44'); [z.rect(560, 1110+i*46, 420, 5, '#734836') for i in range(7)]; z.poli([(520, 1090), (1020, 1090), (770, 890)], '#4a3040'); z.curva([(516, 1094), (770, 878), (1024, 1094), (770, 920)], '#eef2f4'); z.rect(885, 890, 44, 100, '#5d3a38'); z.rect(720, 1180, 130, 250, '#5b3428', 8); ventana(z, 596, 1190, 90, 100, '#ffcf7a', '#4a2c24'); ventana(z, 880, 1190, 76, 100, '#ffcf7a', '#4a2c24')
    for i in range(6): v = (t*.16+i/6) % 1; z.circ(907+30*v+16*onda(t, 1, i), 880-260*v, 20+44*v, '#c8cfdc', .45*(1-v))
    k = m('04'); on = s(k-.3, k+.3, t); z.sombra([(790, 1260, 560, '#ffcb85', .9), (230, 720, 700, '#8fa8dc', .55), (200, 1450, 700, '#7f94c4', .5)], '#26305c'); [z.halo(x, 1240, 150, '#ffb85a', .35) for x in (641, 918)]
    def bulto(z, a, b): z.en(a[0]-6, a[1]-20+4*onda(t, 2), 1, -.25); z.curva([(-60, 10), (-40, -36), (30, -40), (70, 0), (30, 40), (-40, 40)], '#e8d9c0'); z.circ(44, -12, 26, PIEL); z.arco(50, -8, 9, .3, 2.6, 4, '#7a3a2c'); z.circ(40, -18, 3, '#2a1712'); z.circ(56, -18, 3, '#2a1712'); z.fin()
    x = 1180-700*s(k-.2, k+1.4, t); mov = camina(t, 6, .3) if t < k+1.3 else dict(pia=(.05, 0), pib=(-.05, 0))
    if t > k-.2: gente(z, x, 1560, TIA, t, mira=-1, **{**mov, 'bra': (.45, 1.45), 'brb': (.5, 1.5)}, algo=bulto, cab=.16, vistay=4); gente(z, x+230, 1560, TIO, t, mira=-1, **{**mov, 'brb': (.35, .5)}, cab=.1)
    q = random.Random(9); [z.circ((q.uniform(0, W)+20*onda(t, 1, i)) % W, (q.uniform(0, H)+t*q.uniform(40, 90)) % 1700, q.uniform(2, 5), '#ffffff', .7) for i in range(60)]

def fabrica(z, t, d, m):
    k = m('06'); g = s(k-.35, k+.35, t)
    if t < k:
        pared(z, '#6a6076', '#40395a', '#5a4638'); acerca(z, t, k, 420, 1150, .08); [ventana(z, x, 660, 150, 260, '#33466e', '#3a3048') for x in (90, 465, 840)]
        z.rect(560, 1010, 470, 60, '#7a4c34', 10); [z.rect(x, 1010, 34, 470, '#6b412c') for x in (580, 976)]; z.rect(540, 1340, 510, 40, '#6b412c')
        for i in range(9): z.lin([(610+i*46, 1070), (610+i*46, 1340)], 4, '#e4d6b8')
        for i in range(4): z.en(620+i*118, 960, 1); z.rect(-12, -70, 24, 130, '#5d3a28', 6); z.rect(-34, -46+4*onda(t, 14, i), 68, 76, ('#c65a48', '#e0a93a', '#3f8f8a', '#d8cdb4')[i], 14); z.fin()
        sh = 640+330*abs(((t*1.1) % 2)-1); z.curva([(sh-50, 1200), (sh, 1182), (sh+50, 1200), (sh, 1218)], '#c98a4c'); z.lin([(sh, 1200), (600, 1190)], 3, '#e4d6b8')
        gente(z, 400, 1500, NINO, t, esc=1.25, brb=(1.25+.22*onda(t, 6.9), .35), bra=(1.05-.2*onda(t, 6.9), .4), inc=.10, cab=.08, boca='x', ceja=3)
        x, y = foco_techo(z, 500, 380, 330, 1, ang=.05*onda(t, 1.4)); z.sombra([(480, 1180, 820, '#ffd394', .95)], '#1c1b3a'); z.haz(x, y, 90, 480, 1560, 900, '#ffd894', .30); z.halo(x, y, 170, '#ffe6b0', .7); z.polvo(t, 30)
    else:
        u = t-k; pared(z, '#5f5a80', '#39345c', '#4b3a34'); acerca(z, u, d-k, 520, 1180, .10); ventana(z, 760, 700, 200, 260, '#2c4272', '#3a3048', True); z.rect(330, 1300, 480, 34, '#7a4c34', 8); [z.rect(x, 1330, 26, 170, '#6b412c') for x in (350, 764)]
        [z.rect(700, 1268-i*32, 130-10*(i % 2), 30, ('#a3473c', '#3f7f7a', '#d2a03c', '#6a5a8c')[i], 5) for i in range(4)]
        on = .35+.65*(s(1.6, 1.75, u) if u > 1.6 else 0)
        def nada(z, a, b): pass
        gente(z, 420, 1530, NINO, t, esc=1.25, sent=0, brb=(1.0, .75), bra=(.9, .8), inc=.13, cab=.12+.05*onda(u, 1.3), vistay=5, boca='son' if u > 1.7 else 'x'); z.poli([(505, 1290), (600, 1262), (600, 1300), (505, 1316)], '#efe6d0'); z.poli([(600, 1262), (694, 1290), (694, 1316), (600, 1300)], '#f8f1de'); [z.lin([(616, 1276+i*9+i), (676, 1290+i*7)], 3, '#8a7a68') for i in range(2)]
        lx, ly = 655, 1120; z.lin([(655, 1292), (655, 1180)], 6, '#c97b45'); z.lin([(655, 1200), (720, 1230), (790, 1300)], 6, '#c97b45'); z.rect(630, 1156, 50, 34, '#8f7a58', 5); z.circ(lx, ly, 50, mez('#54506a', '#fff1c0', on)); z.lin([(lx-16, ly+28), (lx-10, ly), (lx, ly+12), (lx+10, ly), (lx+16, ly+28)], 4, '#a8541e')
        z.sombra([(lx, ly, 240+820*on, '#ffd894', .55+.42*on), (850, 820, 380, '#7f9ade', .45)], '#1a1b40'); z.halo(lx, ly, 120+260*on, '#ffcf70', .3+.6*on)
        if 1.5 < u < 2.3: q = random.Random(int(u*12)); [z.lin([(lx, ly+50), (lx+q.uniform(-90, 90), ly+50+q.uniform(-60, 60))], 4, '#fff6c8') for _ in range(5)]
        z.polvo(t, 20)

def barco(z, t, d, m):
    z.en(540, 1100, 1, .018*onda(t, .9)); z.c.translate(-540, -1100); acerca(z, t, d, 560, 1150, .08); z.rect(-120, -120, 1340, 2120, '#5a7486'); [z.rect(-60, 420+i*170, 1200, 6, '#46606f') for i in range(6)]; [z.circ(x, 440+j*170, 6, '#7d97a6') for x in range(0, 1100, 90) for j in range(6)]; z.rect(-60, 1500, 1200, 500, '#4c4a4a')
    z.circ(270, 800, 160, '#a58a4c'); z.circ(270, 800, 128, '#22365f'); z.c.save(); z.c.new_path(); z.c.arc(270, 800, 128, 0, 6.3); z.c.clip(); z.circ(310, 740, 30, '#f4ecd0'); [z.curva([(60, 860+i*36+10*onda(t, 1.6, i)), (200, 838+i*36-12*onda(t, 1.6, i)), (340, 862+i*36+12*onda(t, 1.6, i)), (480, 846+i*36), (480, 1100), (60, 1100)], c) for i, c in enumerate(('#2f5580', '#27486f', '#1f3b5e'))]; z.c.restore(); [z.circ(270+144*math.cos(i*.785), 800+144*math.sin(i*.785), 9, '#7d6532') for i in range(8)]
    z.rect(560, 1250, 560, 36, '#6b4630', 6); z.rect(600, 1286, 30, 220, '#573826'); z.rect(700, 980, 350, 270, '#33403c', 14); z.circ(790, 1080, 52, '#e8dcb8'); z.lin([(790, 1080), (790+38*math.cos(-1.6+.7*onda(t, 2.6)), 1080+38*math.sin(-1.6+.7*onda(t, 2.6)))], 5, '#b03a2e'); [z.circ(900+70*(i % 2), 1060+80*(i//2), 24, '#b08a4c') for i in range(4)]; [z.circ(740+36*i, 1200, 9, '#ff9a4a' if (t*3+i) % 3 < 1.4 else '#5a3a24') for i in range(5)]
    z.rect(330, 1360, 170, 30, '#6b4630', 8); [z.rect(x, 1390, 20, 130, '#573826') for x in (345, 465)]
    k = d*.42; le = s(k, k+.5, t); f = gente(z, 420, 1520, MAR, t, esc=1.22, sent=1, brb=(1.15, .5-.15*le), bra=(1.0, .6), inc=.10, cab=.04+.12*le, vistay=6*le, boca='x' if not le else 'son'); z.arco(462, 1030, 66, -2.6, -.4, 12, '#20242c'); z.rect(396, 1010, 30, 54, '#20242c', 12)
    z.poli([(590, 1236-20*le), (668, 1206-20*le), (668, 1248), (590, 1256)], '#e9dfc8'); z.poli([(668, 1206-20*le), (746, 1236-20*le), (746, 1256), (668, 1248)], '#f6eeda'); z.lin([(560, 1250), (548, 1080), (600, 1000)], 9, '#a58a4c'); z.poli([(570, 960), (640, 990), (650, 1050), (560, 1014)], '#3f7f6a')
    z.sombra([(640, 1140, 700, '#ffdc9c', .95), (270, 800, 380, '#86a4e4', .55)], '#1a2146'); z.haz(608, 1020, 60, 650, 1400, 520, '#ffe0a0', .35); z.halo(608, 1024, 120, '#ffe6b0', .8); z.fin()
    if t < k+.6: [z.arco(880, 900, 60+((t*150+i*70) % 280), -2.5, -.6, 7, '#8fe0d0', .7*(1-((t*150+i*70) % 280)/280)) for i in range(4)]

def tubos(z, t, d, m):
    k = m('09'); z.rect(0, 0, W, H, '#3b4a63'); [z.rect(0, i*160, W, 5, '#324058') for i in range(13)]
    if t < k:
        cx, cy = 540, 1000; z.circ(cx, cy, 400, '#1c2c33'); z.circ(cx, cy, 380, '#123b36'); [z.arco(cx, cy, r, 0, 6.3, 4, '#2f7f6c') for r in (125, 250, 372)]; z.lin([(cx-372, cy), (cx+372, cy)], 3, '#2f7f6c'); z.lin([(cx, cy-372), (cx, cy+372)], 3, '#2f7f6c'); a = t*2.2
        for i in range(26): z.c.new_path(); z.c.move_to(cx, cy); z.c.arc(cx, cy, 372, a-.035*(i+1), a-.035*i); z.c.close_path(); z.col('#5fe0b0', .34*(1-i/26)); z.c.fill()
        for ang, r in ((1.0, 230), (2.6, 310), (4.4, 160)): z.circ(cx+r*math.cos(ang), cy+r*math.sin(ang), 13, '#c8ffe0', max(0, 1-((a-ang) % 6.28)/3))
        u = reb(k*.45, k*.45+.6, t); z.en(cx, cy+40, .01+2.5*u, .04*onda(t, 1.6)); tubo(z, 0, 0, 1, .4+.6*u, t*3); z.fin() if u > 0 else z.fin()
        z.sombra([(cx, cy, 760, '#d8f0d8' if u < .3 else '#ffe0b0', .95)], '#161c3c'); z.halo(cx, cy+50, 330, '#ff9a3c', .6*u) if u else None
        if u: [z.arco(cx, cy-240, 40+((t*190+i*90) % 360), -2.5, -.64, 9, '#ffcf70', .8*(1-((t*190+i*90) % 360)/360)) for i in range(4)]
    else:
        u = t-k; q = s(d-k-2.7, d-k-2.0, u); z.rect(0, 1470, W, 500, '#4a4148'); acerca(z, u, d-k, 540, 1200, .06); z.rect(-40, 1200, W+80, 60, '#6b5a52', 10); z.rect(-40, 1260, W+80, 220, '#54464a'); v = 60+520*q; off = (u*60 if q <= 0 else (d-k-2.7)*60+(u-(d-k-2.7))*v) % 190
        for i in range(-1, 7):
            if q > .2 or i == 3: tubo(z, i*190+off if q > .2 else 740, 1130, 1.05, .5+.5*q, t*2)
        for i in range(12): z.circ((i*96+off) % 1150-30, 1300, 26, '#8a7a72'); z.circ((i*96+off) % 1150-30, 1300, 9, '#3a3034')
        gente(z, 320, 1720, PER, t, esc=1.42, brb=((1.25+.3*onda(t, 9)) if q < .5 else 1.7+.25*onda(t, 6), .3), bra=(.8, .6), inc=.10*(1-q), cab=.1*(1-q), boca='x' if q < .5 else 'ja', ceja=6*q)
        x, y = foco_techo(z, 620, 380, 330, 1, ang=.03*onda(t, 1.1)); z.sombra([(600, 1180, 860, '#ffdcA0', .95)], '#191c3c'); z.haz(x, y, 90, 620, 1560, 1000, '#ffdc9c', .30); z.halo(x, y, 160, '#ffe6b0', .7); z.polvo(t, 24)

def _lab(z, t): pared(z, '#5a6a86', '#36405f', '#4c4452'); z.rect(640, 1230, 480, 40, '#7d8894', 6); z.rect(670, 1270, 420, 210, '#5d6874', 6); [z.rect(700+i*130, 1300, 110, 60, '#6d7884', 6) for i in range(3)]; tubo(z, 790, 1150, 1.05, .8+.2*onda(t, 11), t*4); tubo(z, 970, 1150, 1.05, .8+.2*onda(t, 9), t*4); [z.rect(60+i*70, 700-(i % 3)*18, 44, 110+(i % 3)*18, ('#8aa0a8', '#6f8a94', '#a88f6a')[i % 3], 8) for i in range(5)]; z.rect(40, 812, 380, 18, '#6b5a52')
def bolsa(z, t, d, m):
    k = m('11'); r = t-k; _lab(z, t); acerca(z, t, d, 480, 1150, .10); saca = s(k+.9, k+1.6, t); hb, cd = .35+.95*saca, 2.35-1.35*saca
    if t < k+.4: hb, cd = 1.2, .5
    elif saca <= 0: hb, cd = .25, 1.75
    def cosa(z, a, b): 
        if saca > .15: dulce(z, a[0]+46, a[1]-8, .44, .75, t)
    gente(z, 420, 1590, PER, t, esc=1.42, brb=(hb, cd), bra=(-.1, .3), cab=.05+.12*saca, boca='x' if saca < .5 else 'oh', ceja=16*saca, vistay=5*saca, algo=cosa); luz = .9+.1*onda(t, 13)
    z.sombra([(820, 1130, 900, '#ffcf8c', .95*luz), (420, 1100, 620, '#ffdcae', .45)], '#171c3e'); [z.halo(x, 1155, 230, '#ff9a3c', .55*luz) for x in (790, 970)]; z.polvo(t, 20)
    for i in range(4): u = (t*.8+i/4) % 1; z.arco(720-240*u, 1130, 60+60*u, 2.4, 3.9, 8, '#ffcf70', .65*(1-u))
def duda(z, t, d, m):
    k = m('13'); cam = s(1.75, 2.15, t)
    if t < k: pared(z, '#54507a', '#322e56', '#3a3454', 1600); acerca(z, t, k, 540, 1000, .06); [dulce(z, 540+(i*1100-1100*cam), 960+14*onda(t, 1.4, i), 1.9, .5+.35*s(0, k, t), t, q) for i, q in enumerate(('choco', 'cacahuate'))]; z.sombra([(540, 960, 860, '#ffdca4', .98)], '#1c1a40'); z.halo(540, 960, 420, '#ff9a4a', .22); z.polvo(t, 20)
    else:
        u = t-k; j = s(1.9, 2.4, u); _lab(z, t); acerca(z, u, d-k, 480, 1050, .12); f = gente(z, 440, 1680, PER, t, esc=1.75, brb=(1.0-.1*j, 1.6+.75*j), bra=(-.1, .3), cab=.05-.12*j, boca='x', ceja=-6+22*j, vistay=6-12*j, vista=4*j); z.sombra([(480, 1000, 860, '#ffd9a0', .95)], '#171c3e'); z.halo(960, 1150, 240, '#ff9a3c', .5); z.polvo(t, 20)
        if j: e = reb(1.9, 2.4, u); z.en(810, 800+10*onda(t, 2), .01+1.5*e, .1); z.arco(0, -60, 70, -2.7, 1.1, 34, '#ffd166'); z.lin([(32, 0), (4, 36), (4, 66)], 34, '#ffd166'); z.circ(4, 128, 22, '#ffd166'); z.fin()
def maiz(z, t, d, m):
    k = d*.40; _lab(z, t); acerca(z, t, d, 560, 1150, .08); u = t-k; z.curva([(560, 1190), (730, 1190), (700, 1232), (590, 1232)], '#d9d3c5'); [z.circ(590+18*i, 1186-6*(i % 2), 9, '#f0b83c') for i in range(7)] if u < .8 else None
    gente(z, 330, 1590, PER, t, esc=1.42, brb=(1.25, .2) if u < 0 else (2.2+.2*onda(t, 8), .4), bra=(-.1, .3) if u < 0 else (2.0+.2*onda(t, 7), .5), cab=.05, boca='x' if u < 0 else 'ja', ceja=0 if u < 0 else 14); z.sombra([(760, 1120, 960, '#ffd494', .98)], '#171c3e'); [z.halo(x, 1155, 230, '#ff9a3c', .55) for x in (790, 970)]
    q = random.Random(11)
    for i in range(110):
        t0 = q.random()**.7*(d-k-.2); v = u-t0; vx, vy = q.uniform(-420, 420), q.uniform(-1500, -820); r = q.uniform(20, 40)
        if v > 0:
            y = 1180+vy*v+1150*v*v; x = 645+vx*v; pis = q.uniform(1530, 1800)
            if v > .4 and y > pis: y = pis; x = 645+vx*((-vy+math.sqrt(vy*vy+4*1150*(pis-1180)))/2300)
            palomita(z, x, y, r, v*q.uniform(-6, 6) if y < pis else i)
def huevo(z, t, d, m):
    k = m('15:explotó')+.1; u = t-k; _lab(z, t); acerca(z, t, d, 560, 1100, .10); q = s(0, .2, u); sac = 16*math.exp(-max(0, u)*4)*(u > 0); z.c.translate(sac*onda(t, 70), sac*onda(t, 60))
    gente(z, 230, 1600, PER, t, esc=1.32, brb=(1.3, .15) if u < 0 else (.6, 1.6), bra=(-.1, .3), cab=.05-.1*q, boca='son' if u < 0 else 'oh', ceja=12*q)
    z.en(640, 1190); z.curva([(-90, 40), (-104, -40), (-60, -96), (60, -96), (104, -40), (90, 40)], '#9aa6b0'); z.arco(0, -96, 74, math.pi, 6.28, 12, '#5d6874'); z.lin([(96, -30), (150, -80)], 22, '#9aa6b0'); z.circ(0, -30, 44, '#2b3038'); 
    if u < 0: z.en(4*onda(t, 40)*s(-1.2, 0, u), -26, 1); z.curva([(-26, 12), (-18, -26), (0, -38), (18, -26), (26, 12), (0, 30)], '#f6ead2'); z.fin()
    z.fin(); gente(z, 860, 1600, COL, t, esc=1.32, mira=-1, brb=(.5, .9) if u < 0 else (1.9, 1.4), bra=(.3, .5) if u < 0 else (1.7, 1.2), inc=.18*(u < 0)*s(.3, 1.2, t), cab=.1 if u < 0 else -.22, boca='x' if u < 0 else 'oh', lado=-1)
    z.sombra([(660, 1080, 960, '#ffd9a0', .95)], '#171c3e'); z.halo(640, 1160, 200+100*q, '#ffb85a', .3+.4*q); z.polvo(t, 16)
    if u > 0:
        r = random.Random(2)
        for i in range(44): a = r.uniform(-2.9, .1); v = r.uniform(300, 1300); w = min(u, .9); z.circ(640+math.cos(a)*v*w, 1150+math.sin(a)*v*w+900*w*w, r.uniform(8, 24)*(1-.3*w), '#ffc83c' if i % 3 else '#fff8e4')
        for x, y, g in ((798, 1010, 40), (770, 1060, 26), (830, 1070, 30)): z.circ(x, y, g*q, '#fff8e4'); z.circ(x+4, y, g*.45*q, '#ffb92e'); z.rect(x-6, y, 12, (40+60*s(.2, 1.6, u))*q, '#fff8e4', 6)
        if u < .3: z.rect(0, 0, W, H, '#fff6dc', 0, .7*(1-u/.3))
def patente(z, t, d, m):
    z.rect(0, 0, W, H, '#6b4a38'); [z.rect(0, 200+i*230, W, 6, '#593c2e') for i in range(8)]; acerca(z, t, d, 540, 1080, .10); z.en(540, 1080, 1, -.05); z.rect(-330, -430, 660, 900, '#3a2620', 6, .4); z.rect(-345, -450, 660, 900, '#f3ead3', 6); [z.rect(-290, 250+i*34, (540, 500, 540, 380)[i], 10, '#b8ab90', 5) for i in range(5-1)]
    z.c.save(); z.c.set_source_rgba(*rgb('#4a5a7a')); z.c.select_font_face('DejaVu Serif', 0, 1); z.c.set_font_size(58); z.c.move_to(-290, -350); z.c.show_text('PATENTE'); z.c.set_font_size(34); z.c.move_to(-290, -290); z.c.show_text('Cocinar con microondas'); z.c.restore()
    g = s(.4, 2.6, t); tr = [((-250, 160), (-250, -190), (60, -190), (60, 160), (-250, 160)), ((-190, 100), (-190, -120), (0, -120), (0, 100), (-190, 100)), ((60, -60), (160, -60), (160, 20), (60, 20)), ((160, -40), (240, -80)), ((160, -20), (250, -20)), ((160, 0), (240, 40))]
    for i, p in enumerate(tr):
        v = min(1, max(0, g*len(tr)-i)); n = v*(len(p)-1); q = list(p[:int(n)+1]); 
        if v > 0 and int(n) < len(p)-1: a, b = p[int(n)], p[int(n)+1]; f = n-int(n); q.append((a[0]+(b[0]-a[0])*f, a[1]+(b[1]-a[1])*f))
        if len(q) > 1: z.lin(q, 6, '#3f5a86')
    [z.circ(-150+i*34, 60-20*(i % 2), 14*min(1, max(0, g*3-1.6)), '#d9a43c') for i in range(4)]
    k = 2.9; u = t-k; se = 1+1.6*(1-s(0, .16, u)); 
    if u > 0: z.en(170, 330, se, -.22); z.arco(0, 0, 96, 0, 6.3, 12, '#b8372c', .9); z.arco(0, 0, 74, 0, 6.3, 4, '#b8372c', .9); z.c.set_source_rgba(*rgb('#b8372c')); z.c.select_font_face('DejaVu Sans', 0, 1); z.c.set_font_size(36); z.c.move_to(-42, -4); z.c.show_text('OCT'); z.c.set_font_size(42); z.c.move_to(-54, 38); z.c.show_text('1945'); z.fin()
    z.fin(); z.sombra([(600, 1000, 900, '#ffe0a8', 1)], '#1c1a38'); z.halo(960, 560, 300, '#ffd48a', .35); z.polvo(t, 18)
def gigan(z, t, d, m):
    k = m('18'); pared(z, '#5c6076', '#3a3c58', '#4a4048', 1560); u = reb(.5, 1.0, t); acerca(z, t, d, 560, 1200, .05); on = s(k-.3, k+.4, t); gigante(z, 660, 1560-1500*(1-u), 1.28, on, t) if u else None; im = 1.0; sac = 18*math.exp(-max(0, t-.95)*5)*(t > .95)
    gente(z, 250, 1560+sac*onda(t, 60), MAMA, t, esc=1.18, brb=(.5, .7) if t < 2 else (1.9, 1.7), bra=(.1, .2), cab=-.18*s(1, 1.5, t), vistay=-6*s(1, 1.5, t), boca='oh' if t > 1 else 'son', ceja=12*s(1, 1.4, t))
    z.sombra([(620, 1050, 980, '#ffdca4', .97)], '#1a1c3c'); z.halo(660, 925, 260, '#ffb84d', .5*on); z.polvo(t, 20)
    def txt(x, y, c, n, a, al='#ffd166'): z.c.save(); z.c.select_font_face('Poppins', 0, 1); z.c.set_font_size(n); w = z.c.text_extents(c); z.c.move_to(x-w.width/2, y); z.c.set_source_rgba(*rgb(al, a)); z.c.show_text(c); z.c.restore()
    r = m('17')+3.3; v = s(r, r+.7, t)*(1-s(k, k+.3, t))
    if v: z.lin([(950, 1555), (950, 1555-915*v)], 8, '#ffd166', v); [z.lin([(925, y), (975, y)], 8, '#ffd166', v) for y in (1555, 1555-915*v)]; txt(900, 600, 'casi 1.80 m', 40, v)
    v = s(r+1.7, r+2.1, t)*(1-s(k, k+.3, t)); txt(235, 760, '340 kg', 92, v) if v else None
    if on: [z.circ(935, 1000+((t*300+i*90) % 460), 9, '#9fdcff', .9*on) for i in range(5)]
    g = t-(m('18')+2.1)
    if g > 0: q = random.Random(4); [z.circ(160+q.uniform(0, 760), min(1690+q.uniform(-60, 60), -100+1500*max(0, g-q.uniform(0, .9))**2+400*max(0, g-.1)), 30, '#e8b23a', 1, 30*abs(math.cos(g*6+i))+5) for i in range(26)]
def rest(z, t, d, m):
    z.rect(0, 0, W, H, '#7f9298'); [z.rect(0, 430+i*110, W, 4, '#6b7e85') for i in range(10)]; [z.rect(i*110, 430, 4, 1050, '#6b7e85') for i in range(11)]; z.rect(0, 1480, W, 500, '#4a4a52'); acerca(z, t, d, 600, 1150, .08); z.rect(-20, 830, 420, 20, '#5a4a48'); [z.circ(60+i*110, 790, 40, c, 1, 34) for i, c in enumerate(('#b8bec4', '#c97b45', '#b8bec4'))]
    gigante(z, 800, 1500, 1.15, 1, t); k = 1.4; pl = s(k, k+.6, t)
    def plato(z, a, b): z.circ(a[0]+30, a[1]-14, 70, '#f1ece0', 1, 16); z.curva([(a[0]-16, a[1]-24), (a[0]+30, a[1]-70), (a[0]+78, a[1]-24)], '#d08a4a'); [z.lin([(a[0]+10+i*22+6*onda(t, 4, i), a[1]-80), (a[0]+16+i*22-6*onda(t, 4, i), a[1]-124)], 5, '#fff6e0', .6) for i in range(3)]
    mv = camina(t, 6, .3) if t > k+.4 else dict(pia=(.05, 0), pib=(-.05, 0)); x = 520-130*s(k+.4, k+2.2, t); gente(z, x, 1580, COC, t, esc=1.3, mira=1 if t < k+.4 else -1, **{**mv, 'brb': (1.35, .25), 'bra': (1.2, .3)}, algo=plato if t > .7 else None, boca='son')
    x, y = foco_techo(z, 520, 380, 300, 1, ang=.03*onda(t, 1.2)); z.sombra([(560, 1130, 900, '#ffe2b0', .97)], '#1b2040'); z.haz(x, y, 90, 540, 1560, 1000, '#ffe0a4', .28); z.halo(x, y, 160, '#ffe6b0', .7); z.halo(800, 930, 230, '#ffb84d', .4)
    v = s(d-1.35, d-1.0, t)
    if v: z.rect(0, 0, W, H, '#141430', 0, .55*v); z.en(540, 1050, .3+.7*reb(d-1.35, d-.95, t)); z.poli([(-210, 40), (0, -170), (210, 40)], '#c65f48'); z.rect(-160, 30, 320, 230, '#e8d9bc', 6); z.rect(-44, 110, 88, 150, '#7a4c34', 6); z.lin([(-230, -190), (230, 280)], 40, '#e2473c'); z.arco(0, 45, 326, 0, 6.3, 40, '#e2473c'); z.fin()
def hogar(z, t, d, m):
    k = m('21')
    def txt(x, y, c, n, a, al='#ffd166', rot=0): z.en(x, y, 1, rot); z.c.select_font_face('Poppins', 0, 1); z.c.set_font_size(n); w = z.c.text_extents(c); z.c.move_to(-w.width/2, 0); z.c.set_source_rgba(*rgb(al, a)); z.c.show_text(c); z.fin()
    if t < k:
        pared(z, '#8a9a7a', '#5f7060', '#6b5244'); [z.rect(i*90, 700, 6, 770, '#7d8d6f') for i in range(13)]; acerca(z, t, k, 640, 1100, .07); z.rect(520, 830, 420, 640, '#b8a68a', 10); z.rect(555, 880, 350, 300, '#8f9aa5', 14); z.rect(580, 905, 240, 220, '#2b3038', 10); z.rect(592, 917, 216, 196, mez('#343a44', '#ffbe5a', .8), 8); [z.circ(862, 940+i*62, 18, '#d9dee3') for i in range(3)]; z.rect(555, 1220, 350, 210, '#a39172', 8); z.circ(870, 1320, 11, '#6b5244')
        gente(z, 330, 1570, dict(MAMA, ropa='#a8506a', falda='#8f3f5a'), t, esc=1.28, brb=(1.2, .4) if t < 1.8 else (2.0, 1.8), bra=(-.1, .3), cab=-.06, boca='son' if t < 1.9 else 'oh', ceja=14*s(1.8, 2.1, t)); u = reb(1.9, 2.4, t); z.sombra([(600, 1080, 900, '#ffdfa8', .97)], '#1f2342'); z.halo(700, 1015, 220, '#ffb84d', .45)
        if u: z.en(840, 800, u, .10+.05*onda(t, 2)); z.lin([(0, -90), (0, -40)], 5, '#fff3d6'); z.poli([(-120, -10), (0, -60), (120, -10), (120, 110), (-120, 110)], '#f7efd9'); z.circ(0, -26, 9, '#3a2a2a'); z.fin(); txt(840, 878, '$$$$', 74, min(1, u), '#b8372c', .10+.05*onda(t, 2))
    else:
        u = t-k; pared(z, '#c79a5a', '#8f6240', '#7a4a38'); q = random.Random(3); [z.circ(110+i*215, 640+j*190, 62, '#d8ab62' if (i+j) % 2 else '#b8743f') for i in range(5) for j in range(4)]; acerca(z, u, d-k, 560, 1120, .08); z.rect(330, 1240, 800, 40, '#e9dcc0', 8); z.rect(350, 1280, 780, 230, '#4f8f86'); [z.rect(380+i*190, 1310, 160, 170, '#459086', 8) for i in range(4)]
        v = reb(.9, 1.5, u); z.en(720, 1240-700*(1-v)) if v else None
        if v: z.rect(-190, -210, 380, 210, '#b9b2a4', 14); z.rect(-172, -192, 250, 172, '#2b3038', 10); z.rect(-162, -182, 230, 152, mez('#343a44', '#ffbe5a', .9), 8); z.circ(132, -140, 32, '#e8e0cc'); z.lin([(132, -140), (132+22*math.cos(t*2), -140+22*math.sin(t*2))], 5, '#b8372c'); z.rect(102, -80, 60, 40, '#7a4c34', 8); z.fin()
        sal = lambda f: 26*abs(onda(u, 6, f))*(u > 1.5); gente(z, 250, 1590-sal(0), dict(MAMA, ropa='#e0662f', falda='#d8a02c'), t, esc=1.28, brb=(2.0+.3*onda(t, 6), .5) if u > 1.5 else (.4, .5), bra=(1.8, .6) if u > 1.5 else (.1, .2), boca='ja' if u > 1.4 else 'son'); gente(z, 900, 1650-sal(1.2), dict(NINO, gorra=None, ropa='#d8443c'), t, esc=1.2, mira=-1, brb=(2.3, .3) if u > 1.5 else (.3, .4), bra=(2.2, .4) if u > 1.5 else (.1, .2), boca='ja' if u > 1.4 else 'son', lado=-1)
        z.sombra([(640, 1100, 980, '#fff0cc', 1)], '#4a3350'); z.halo(660, 1140, 240, '#ffb84d', .4*min(1, v)); a = s(.3, .7, u)*(1-s(2.6, 3, u)); txt(540, 660, '1967', 150, a, '#fff3d0')
def leyenda(z, t, d, m):
    k = m('23'); u = t-k
    if u < 0:
        pared(z, '#5e5272', '#3a3152', '#4a3a3c'); acerca(z, t, k, 520, 1100, .08); [z.rect(40+j*330, 600+i*200, 300, 14, '#6b4a38') for j in range(3) for i in range(4)]; q = random.Random(8); [z.rect(50+j*330+n*36, 600+i*200-(a := q.uniform(90, 150)), 30, a, q.choice(['#a3473c', '#3f7f7a', '#c89a3c', '#6a5a8c', '#8a7a62']), 4) for j in range(3) for i in range(4) for n in range(8)]
        z.rect(420, 1290, 620, 36, '#7a4c34', 8); z.rect(450, 1326, 30, 200, '#6b412c'); z.rect(980, 1326, 30, 200, '#6b412c'); [z.rect(600+(i % 3)*8, 1262-i*22, 220, 20, ('#efe6d0', '#e2d6ba')[i % 2], 3) for i in range(4)]
        def lupa(z, a, b): z.lin([a, (a[0]+34, a[1]-40)], 12, '#5d3a28'); z.arco(a[0]+62, a[1]-74, 42, 0, 6.3, 10, '#c89a3c'); z.circ(a[0]+62, a[1]-74, 38, '#cfe8f0', .3)
        gente(z, 330, 1590, INV, t, esc=1.36, brb=(1.2+.06*onda(t, 1.5), .55), bra=(.7, .6), inc=.08, cab=.08, vistay=4, algo=lupa, boca='x'); z.sombra([(620, 1050, 820, '#ffdca0', .97)], '#1b1a3a'); z.halo(900, 1180, 220, '#ffe0a0', .4); z.rect(890, 1190, 12, 100, '#8f7a4c'); z.poli([(840, 1200), (954, 1200), (926, 1130), (868, 1130)], '#3f7f6a')
        a = 1-s(k-1.7, k-.5, t); e = reb(.2, .7, t); z.circ(730, 800, 200*e, '#2a2348', .75*max(.35, a)); dulce(z, 730, 780, .75*e+.01, .4, t) if a > .02 else None
        if a < .98: z.c.save(); z.rect(530, 600, 400, 420, '#2a2348', 200, .75*(1-a)); z.c.select_font_face('Poppins', 0, 1); z.c.set_font_size(66); z.c.move_to(598, 822); z.c.set_source_rgba(*rgb('#ffd166', 1-a)); z.c.show_text('leyenda'); z.c.restore()
    else:
        z.rect(0, 0, W, H, '#56607c'); z.rect(0, 1500, W, 500, '#453f4c'); acerca(z, u, d-k, 540, 1150, .05); g = [(170, COL, 1), (330, COC, 1), (760, TIO, -1), (930, TIA, -1)]
        for i, (x, r, mi) in enumerate(g): e = s(.15+.3*i, .55+.3*i, u); gente(z, x+(1-e)*(-400 if mi > 0 else 400), 1530, r, t+i, esc=1.05, mira=mi, brb=(1.1+.25*onda(t, 3+i*.4, i), .5), bra=(.5, .5), boca='x', lado=mi)
        z.rect(250, 1290, 600, 34, '#7d8894', 6); [z.rect(x, 1324, 26, 180, '#5d6874') for x in (280, 800)]; [tubo(z, 380+i*150, 1230, .8, .5+.5*onda(t, 5, i), t*2) for i in range(3)]
        e = s(d-k-2.6, d-k-1.9, u); y = 1720-60*e; gente(z, 540, y, PER, t, esc=1.30+.18*e, brb=(1.2+1.0*e, .4), bra=(.4, .8), boca='x' if e < .5 else 'ja', ceja=10*e); x, yy = foco_techo(z, 540, 380, 280, 1, ang=.03*onda(t, 1.2)); z.sombra([(540, 1250, 900-330*e, '#ffe0aa', .97)], '#181b3a'); z.haz(x, yy, 90, 540, 1640, 1000-420*e, '#ffe0a4', .30+.12*e); z.halo(x, yy, 160, '#ffe6b0', .7); z.polvo(t, 22)
def monedas(z, t, d, m):
    pared(z, '#4a4670', '#2c2850', '#322c4c', 1700); acerca(z, t, d, 540, 1150, .08); k = max(.8, d-1.9)
    z.curva([(-60, 1500), (200, 1330), (420, 1320), (700, 1350), (820, 1330), (850, 1370), (740, 1430), (460, 1500), (200, 1640), (-60, 1760)], PIEL); [z.curva([(660, 1356+i*26), (860+18*i, 1330+i*30), (884+14*i, 1356+i*30), (690, 1400+i*24)], mez(PIEL, '#7a2f1c', .05+.05*i)) for i in range(3)]; z.poli([(-60, 1450), (110, 1380), (190, 1660), (-60, 1800)], PER['ropa']); z.poli([(110, 1376), (150, 1360), (232, 1636), (190, 1662)], PER['camisa'])
    z.en(860, 760, 1, .06*onda(t, 1.3)); z.rect(-230, -270, 420, 520, '#f3ead3', 8); [z.rect(-190, -150+i*42, 300-40*(i % 3), 11, '#b8ab90', 5) for i in range(6)]; z.arco(70, 150, 52, 0, 6.3, 9, '#b8372c'); z.fin()
    for i in range(2):
        u = t-k-i*.45
        if u > 0: y0 = 1310-i*26; y = min(y0, 500+1900*u*u) if u < .68 else y0-60*abs(math.sin((u-.68)*8))*math.exp(-(u-.68)*4); z.circ(520+i*56, y+9, 76, '#a87a24', 1, 26); z.circ(520+i*56, y, 76, '#f0c04a', 1, 26); z.circ(520+i*56, y, 54, '#dba637', 1, 17)
    z.sombra([(580, 1150, 880, '#ffe0a8', 1)], '#1a1838'); z.polvo(t, 20)
def hoy(z, t, d, m):
    pared(z, '#4f5f80', '#333f62', '#54464a'); acerca(z, t, d, 660, 1100, .09); ventana(z, 90, 640, 250, 330, '#22335f', '#5a5470', True); z.rect(400, 700, 660, 210, '#6a5a72', 10); [z.rect(420+i*212, 720, 196, 170, '#75647e', 8) for i in range(3)]; z.rect(380, 1290, 760, 40, '#d9cdb8', 8); z.rect(400, 1330, 740, 200, '#5a6f86'); on = s(.75, .9, t)*(1-s(d-.75, d-.6, t)); micro(z, 760, 1290, 1.12, on, t)
    ap = 1-s(.95, 1.4, t); gente(z, 270, 1610, HOY, t, esc=1.36, brb=(.35+.95*ap, .5+.1*ap) if t < d-.7 else (1.9, .7), bra=(.1, .3), cab=.05, boca='son' if t < d-.7 else 'ja', ojos=1 if t < 1.5 else .75 if t < d-.8 else 1.1); z.sombra([(690, 1160, 420+500*on, '#ffcf8c', .35+.6*on), (210, 800, 420, '#86a0e0', .5), (300, 1200, 500, '#8fa0d0', .30)], '#1a1f44'); z.halo(700, 1150, 330, '#ffb84d', .45*on); z.polvo(t, 16)
def nino(z, t, d, m):
    k = d*.50; e = s(k, k+.9, t); pared(z, '#4f4a74', '#2f2a54', '#3c3040', 1560); acerca(z, t, d, 540, 1150, .08); z.sf.flush()
    for i in range(3): x = 660+i*150; tubo(z, x, 700+16*onda(t, 1, i), .6*e+.01, .8, t) if e > .05 else None
    gente(z, 330, 1590, dict(NINO), t, esc=1.35, brb=(.95, .8), bra=(.9, .85), inc=.10*(1-e), cab=.12-.2*e, vistay=5-10*e, boca='son'); z.en(440, 1310, 1, .05); z.poli([(-70, -14), (0, 6), (0, 40), (-70, 22)], '#efe6d0'); z.poli([(0, 6), (70, -14), (70, 22), (0, 40)], '#fbf4e2'); z.fin()
    if e > .02: z.c.push_group(); gente(z, 760, 1590, PER, t, esc=1.42, mira=-1, brb=(.8, .8), bra=(.2, .3), cab=.10, boca='son', lado=-1); z.c.pop_group_to_source(); z.c.paint_with_alpha(e)
    z.sombra([(360+200*e, 1180, 620+320*e, '#ffdca0', .97)], '#1a1838'); z.halo(440, 1290, 200, '#ffe0a0', .35); z.polvo(t, 26); q = reb(k*.5, k*.5+.5, t)
    if q: z.en(560, 900+10*onda(t, 2), .95*q, .1); z.arco(0, -60, 70, -2.7, 1.1, 30, '#ffd166'); z.lin([(32, 0), (4, 36), (4, 66)], 30, '#ffd166'); z.circ(4, 124, 20, '#ffd166'); z.fin()
def final(z, t, d, m):
    pared(z, '#4f5f80', '#333f62', '#54464a', 1640); z.rect(0, 1390, W, 60, '#d9cdb8'); z.rect(0, 1450, W, 600, '#5a6f86'); micro(z, 540, 1390, 2.05, 1, t, taza=t < 1.6 or t > 4.2)
    if 1.6 <= t <= 4.2: [palomita(z, 340+44*i+3*onda(t, 20, i), 1240-36*(i % 3)-40*abs(onda(t, 7, i)), 32, i) for i in range(6)]
    z.sombra([(430, 1150, 900, '#ffd294', 1)], '#1a1f44'); z.halo(425, 1140, 480, '#ffb84d', .35)
    v = s(.5, .9, t); z.rect(110, 1500, 860, 150, '#0c0e22', 34, .6*v); z.c.select_font_face('Poppins', 0, 1)
    for c, n, y, col in (('Microondas compacto para tu cocina', 42, 1560, '#ffffff'), ('Código ULTRA-WCJB en ultraofertas.mx', 38, 1618, '#ffd166')): z.c.set_font_size(n); w = z.c.text_extents(c).x_advance; z.c.move_to(540-w/2, y); z.col(col, v); z.c.show_text(c)
_logo = None
def cierre(z, t, d, m):
    global _logo
    import os; _logo = _logo or cairo.ImageSurface.create_from_png(os.path.dirname(os.path.abspath(__file__))+'/../logo.png'); k = m('29')
    def txt(c, y, n, col, a=1.0): z.c.select_font_face('Poppins', 0, 1); z.c.set_font_size(n); w = z.c.text_extents(c); z.c.move_to(540-w.x_advance/2, y); z.col(col, a); z.c.show_text(c)
    z.grad(0, 0, 0, H, [(0, '#1d2350', 1), (.6, '#33306a', 1), (1, '#1a1838', 1)]); z.halo(540, 1000, 900, '#ff9a3c', .30); z.polvo(t, 30)
    u = reb(0, .5, t); z.en(540, 400, .4+.6*u); z.rect(-400, -115, 800, 230, '#ffffff', 40); z.c.save(); z.c.scale(740/2200, 740/2200); z.c.set_source_surface(_logo, -1100, -275); z.c.paint(); z.c.restore(); z.fin()
    a = s(.5, .9, t); txt('Ofertas y cupones', 640, 64, '#ffffff', a); txt('todos los días, gratis', 720, 64, '#ffffff', a)
    gente(z, 235, 1450, HOY, t, esc=1.12, brb=(2.3+.2*onda(t, 6), .4) if t > k else (1.0, 1.2), bra=(.2, .4), boca='ja' if t > k else 'son', cab=.08); gente(z, 850, 1450, MAMA, t, esc=1.08, mira=-1, brb=(2.2+.2*onda(t, 6, 1), .4) if t > k else (1.0, 1.2), bra=(.2, .4), boca='ja' if t > k else 'son', lado=-1)
    y = 1130+8*onda(t, 2); z.en(540, y, 1, .03*onda(t, 1.4)); z.rect(-125, -250, 250, 500, '#10131f', 36); z.rect(-110, -232, 220, 464, '#eef2f6', 24); z.rect(-110, -232, 220, 64, '#2f8f8a', 20)
    for i in range(3):
        e = reb(.9+i*.55, 1.3+i*.55, t)
        if e: z.en(0, -120+i*112, e); z.rect(-96, -44, 192, 92, '#ffffff', 16); z.circ(-64, 2, 22, ('#ff9a3c', '#2f8f8a', '#e2473c')[i]); z.rect(-30, -18, 110, 12, '#5d6874', 6); z.rect(-30, 8, 76, 12, '#b4bcc6', 6); z.fin()
    z.fin(); q = reb(k-.1, k+.4, t)
    if q: z.en(540, 1590, q*(1+.02*onda(t, 6))); z.rect(-455, -105, 910, 210, '#ffd166', 50); z.c.select_font_face('Poppins', 0, 1); [(z.c.set_font_size(n), z.c.move_to(-z.c.text_extents(c).x_advance/2, yy), z.col('#1a1838'), z.c.show_text(c)) for c, n, yy in (('Únete gratis', 62, -18), ('ultraofertas.mx/canales', 64, 62))]; z.fin()
SC = [(dulce_, ['01', '02'], (690, 980)), (bebe, ['03', '04'], (770, 1240)), (fabrica, ['05', '06'], (480, 1150)), (barco, ['07'], (600, 1120)), (tubos, ['08', '09'], (540, 1000)), (bolsa, ['10', '11'], (540, 1100)), (duda, ['12', '13'], (540, 960)), (maiz, ['14'], (650, 1150)), (huevo, ['15'], (640, 1150)), (patente, ['16'], (540, 1080)), (gigan, ['17', '18'], (660, 1100)), (rest, ['19'], (560, 1100)), (hogar, ['20', '21'], (640, 1080)), (leyenda, ['22', '23'], (540, 1050)), (monedas, ['24'], (540, 1200)), (hoy, ['25'], (720, 1150)), (nino, ['26'], (440, 1200)), (final, ['27'], (430, 1140)), (cierre, ['28', '29'], (540, 1000))]
HIST = {f.__name__ for f, _, _ in SC[1:14]}
