"""Mundos: calle de tianguis de noche, sala de la casa y arena de duelo. x = desplazamiento para la cámara."""
from motor import *
_C = {}
def guarda(k, f):
    if k not in _C: _C[k] = f()
    return _C[k]
SUELO = 246
def calle(x, t, luces=True):
    im = guarda('ci', lambda: cielo([(34, 24, 74), (70, 40, 120), (170, 70, 130), (250, 140, 110)], W, 220)).copy(); r = Image.new('RGBA', (W, H), TIN+(255,)); r.alpha_composite(im); d = ImageDraw.Draw(r); g = random.Random(3)
    for i in range(38): a, b = g.uniform(0, W), g.uniform(0, 120); d.point((a, b), fill=CRE if math.sin(t*3+i) > -.4 else (140, 110, 180))
    el(d, 172-x*.04, 52, 15, 15, (255, 236, 190)); el(d, 178-x*.04, 47, 13, 13, (62, 38, 112))
    def fondo():   # casas lejanas
        c = capa(520, 130); q = ImageDraw.Draw(c); z = random.Random(8); px = 0
        while px < 520:
            w = z.randint(30, 52); h = z.randint(50, 96); q.rectangle((px, 130-h, px+w, 130), fill=(64, 38, 104)); q.rectangle((px, 130-h, px+w, 132-h), fill=(92, 56, 134))
            for a in range(px+6, px+w-6, 11):
                for b in range(140-h, 122, 14):
                    if z.random() < .55: q.rectangle((a, b, a+4, b+6), fill=(255, 200, 100) if z.random() < .7 else (110, 70, 150))
            if z.random() < .4: q.rectangle((px+w//2, 118-h, px+w//2+1, 130-h), fill=(64, 38, 104)); q.ellipse((px+w//2-7, 110-h, px+w//2+8, 124-h), fill=(64, 38, 104))
            px += w
        return c
    f = guarda('fo', fondo); o = -int(x*.35) % 520; r.alpha_composite(f.crop((0, 0, 520, 130)), (0, 108), (520-o if o else 0, 0)); 
    if o < W: r.alpha_composite(f, (o, 108))
    def puestos():
        c = capa(480, 170); q = ImageDraw.Draw(c); z = random.Random(12)
        for i, (a, b, m) in enumerate(((TUR, CRE, (64, 96, 120)), (ROS, CRE, (120, 62, 60)), (AMA, (226, 90, 60), (70, 84, 60)))):
            u = i*160+8; q.rectangle((u+4, 40, u+136, 166), fill=osc(m, .75)); q.rectangle((u+4, 116, u+136, 166), fill=m); q.rectangle((u+2, 112, u+138, 118), fill=cla(m, .3)); [q.rectangle((u+4+j*12, 122, u+5+j*12, 166), fill=osc(m)) for j in range(1, 11)]
            for w in (u+4, u+133): q.rectangle((w, 30, w+3, 118), fill=(96, 62, 50))
            for j in range(12): cc = a if j % 2 == 0 else b; q.rectangle((u-2+j*12, 20, u+9+j*12, 40), fill=cc); q.pieslice((u-2+j*12, 34, u+9+j*12, 47), 0, 180, fill=osc(cc, .86))
            q.rectangle((u-2, 18, u+141, 21), fill=cla(a))
            for j in range(14):
                X, Y = u+16+j % 7*17, 106-(j//7)*11; k = ((NAR, NAR), (ROJ, VER), (ROS, TUR))[i]
                if i == 2: q.rectangle((X-5, Y-6, X+5, Y+5), fill=k[j % 2]); q.line((X, Y-6, X, Y+5), fill=AMA)
                else: q.ellipse((X-6, Y-5, X+6, Y+6), fill=k[(j//3) % 2]); q.point((X-2, Y-2), fill=(255, 255, 255)); q.point((X, Y-5), fill=(60, 120, 60))
        return contorno(c)
    f = guarda('pu', puestos); o = -int(x*.75) % 480; pega(r, f, o-480, SUELO+2-170, cen=False); pega(r, f, o, SUELO+2-170, cen=False)
    d = ImageDraw.Draw(r); d.rectangle((0, SUELO-6, W, H), fill=(92, 62, 104)); d.rectangle((0, SUELO-6, W, SUELO-4), fill=(136, 98, 140))
    for j in range(10):
        yy = SUELO-4+j*(6+j); 
        d.line((0, yy, W, yy), fill=(74, 48, 90)); st = 22+j*5
        for i in range(-1, 13): a = i*st+(j % 2)*st//2-int(x*(1+j*.05)) % st; d.line((a, yy, a-2, yy+6+j), fill=(74, 48, 90))
    if luces:      # papel picado y focos
        for i in range(-1, 9): a = i*30-int(x*.75) % 30; y = 60+6*math.sin(i*1.3); cc = (ROS, TUR, AMA, VER)[(i+int(x*.75)//30) % 4]; d.line((a, y, a+30, 60+6*math.sin((i+1)*1.3)), fill=(230, 220, 240)); z = math.sin(t*3+i)*1.5; d.polygon([(a+5, y+2), (a+26, y+2), (a+26+z, y+18), (a+20+z, y+15), (a+15+z, y+19), (a+10+z, y+15), (a+5+z, y+18)], fill=cc); d.rectangle((a+12+z, y+6, a+18+z, y+11), fill=osc(cc, .6)); d.point((a+9+z, y+8), fill=osc(cc, .6)); d.point((a+22+z, y+8), fill=osc(cc, .6))
    return r
def vitrina(im, x, t, cierre=0, juguete=True, rotulo='OFERTA'):
    """puesto-aparador con el robot; cierre 0..1 baja la cortina metálica con AGOTADO"""
    c = capa(116, 170); d = lapiz(c); d.rectangle((6, 34, 109, 166), fill=(40, 132, 138)); d.rectangle((14, 44, 101, 130), fill=(255, 226, 150)); d.rectangle((14, 44, 101, 60), fill=(255, 240, 196)); d.rectangle((10, 128, 105, 134), fill=(255, 244, 220)); d.rectangle((14, 138, 101, 162), fill=(26, 96, 110)); d.rectangle((34, 112, 80, 128), fill=ROS); d.rectangle((34, 112, 80, 114), fill=cla(ROS))
    for i in range(3): d.polygon([(20+i*30, 60), (28+i*30, 60), (18+i*30, 80), (10+i*30, 80)], fill=(255, 246, 214)) if 10+i*30 > 13 else None
    if juguete:
        pega(c, robot(t), 58, 113+round(math.sin(t*4)))
        for i in range(4): k = (t*1.3+i*.27) % 1; a = i*1.7; X, Y = 58+math.cos(a)*32, 86+math.sin(a)*20; z = round(3*math.sin(k*math.pi)); d.line((X-z, Y, X+z, Y), fill=(255, 255, 255)); d.line((X, Y-z, X, Y+z), fill=(255, 255, 255))
    if cierre > 0:
        h = int(87*min(1, cierre)); d.rectangle((14, 44, 101, 44+h), fill=(150, 156, 182)); [d.line((14, y, 101, y), fill=(112, 116, 146)) for y in range(44+h % 7, 44+h, 7)]; d.rectangle((14, 41+h, 101, 45+h), fill=(206, 212, 232))
    for j in range(9): cc = AMA if j % 2 == 0 else CRE; d.rectangle((2+j*12, 14, 13+j*12, 36), fill=cc); d.pieslice((2+j*12, 30, 13+j*12, 42), 0, 180, fill=osc(cc, .86))
    if rotulo: d.rounded_rectangle((24, 0, 91, 17), 3, fill=ROJ if int(t*3) % 2 else (240, 90, 70)); d.text((58, 9), rotulo, font=F8, fill=(255, 255, 255), anchor='mm')
    pega(im, contorno(c), x, SUELO+2)
def sala(t, tele=None, x=0):
    r = guarda('sa', _sala).copy(); d = ImageDraw.Draw(r)
    for i in range(12): a = 6+i*19; y = 70+7*math.sin(i*.9); d.line((a, y, a+19, 70+7*math.sin((i+1)*.9)), fill=(60, 110, 70)); el(d, a, y+3, 2, 2, (AMA, ROS, TUR)[(i+int(t*3)) % 3])
    c = capa(112, 84); q = ImageDraw.Draw(c); q.rounded_rectangle((2, 2, 109, 72), 4, fill=(46, 40, 70)); q.rectangle((8, 8, 103, 66), fill=(20, 24, 50)); q.rectangle((20, 73, 34, 79), fill=(46, 40, 70)); q.rectangle((78, 73, 92, 79), fill=(46, 40, 70))
    if tele is not None: c.alpha_composite(tele.resize((96, 59), Image.NEAREST), (8, 8))
    pega(r, contorno(c), 108, 178); return r
def _sala():
    r = Image.new('RGBA', (W, H), (238, 150, 104, 255)); d = ImageDraw.Draw(r); 
    for i in range(0, W, 18): d.rectangle((i, 0, i+8, 196), fill=(230, 138, 96))
    d.rectangle((0, 176, W, 206), fill=(150, 74, 70)); d.rectangle((0, 174, W, 178), fill=(255, 220, 170)); d.rectangle((0, 204, W, H), fill=(120, 70, 84)); [d.line((0, y, W, y), fill=(98, 54, 72)) for y in range(204, H, 16)]; d.rectangle((0, 204, W, 206), fill=(84, 44, 62))
    d.rectangle((14, 92, 48, 138), fill=(120, 66, 56)); d.rectangle((17, 95, 45, 135), fill=(54, 40, 110)); el(d, 36, 106, 6, 6, (255, 236, 190)); d.line((31, 95, 31, 135), fill=(120, 66, 56), width=2); d.line((17, 115, 45, 115), fill=(120, 66, 56), width=2)
    d.rectangle((176, 100, 204, 130), fill=AMA); d.rectangle((179, 103, 201, 127), fill=TUR); el(d, 190, 112, 5, 5, CRE); d.polygon([(181, 127), (190, 117), (199, 127)], fill=ROS)
    d.rectangle((44, 178, 172, 200), fill=(172, 104, 66)); d.rectangle((44, 178, 172, 181), fill=(210, 140, 90)); d.rectangle((106, 184, 109, 200), fill=(120, 66, 56))
    d.ellipse((-10, 226, 226, 300), fill=(40, 150, 154)); d.ellipse((6, 232, 210, 294), fill=(255, 220, 150)); d.ellipse((20, 237, 196, 289), fill=(226, 80, 96)); 
    for i in range(24): a = 2*math.pi*i/24; el(d, 108+97*math.cos(a), 263+28*math.sin(a), 2, 2, (120, 40, 90))
    d.rectangle((4, 150, 20, 176), fill=(196, 88, 58)); [d.ellipse(q, fill=(60, 140, 90)) for q in ((3, 118, 21, 152), (-5, 108, 9, 128), (15, 104, 28, 124))]; return r
def arena(t, tinte=None):
    """arena de juego: pirámides, plaza de piedra y público de cuadritos"""
    def base():
        r = cielo([(24, 30, 92), (90, 50, 150), (244, 110, 130), (255, 206, 120)], W, H); d = ImageDraw.Draw(r); 
        for cx, y, n, c in ((40, 190, 6, (120, 60, 130)), (176, 196, 7, (104, 50, 124)), (108, 204, 5, (86, 42, 112))):
            for i in range(n): d.rectangle((cx-(n-i)*11, y-(i+1)*11, cx+(n-i)*11, y-i*11), fill=c); d.line((cx-(n-i)*11, y-(i+1)*11, cx+(n-i)*11, y-(i+1)*11), fill=cla(c, .25))
            d.rectangle((cx-5, y-n*11, cx+5, y), fill=osc(c, .8)); d.rectangle((cx-8, y-n*11-12, cx+8, y-n*11), fill=c); d.rectangle((cx-2, y-n*11-8, cx+2, y-n*11), fill=AMA)
        d.rectangle((0, 200, W, H), fill=(196, 130, 92)); d.rectangle((0, 200, W, 204), fill=(240, 190, 130))
        for j in range(8): y = 210+j*(9+j*2); d.line((0, y, W, y), fill=(160, 98, 80)); [d.line((i*30+(j % 2)*15-10, y, i*30+(j % 2)*15-14, y+9+j*2), fill=(160, 98, 80)) for i in range(9)]
        return r
    r = guarda('ar', base).copy(); d = ImageDraw.Draw(r); g = random.Random(2)
    for i in range(26): a = g.uniform(0, W); v = g.uniform(5, 14); y = 200-(t*v+g.uniform(0, 200)) % 200; d.point((a, y), fill=(255, 236, 170))
    for cx, y in ((50, 222), (164, 222)): d.ellipse((cx-44, y-9, cx+44, y+10), fill=(150, 88, 82)); d.ellipse((cx-42, y-10, cx+42, y+6), fill=(255, 214, 140)); d.ellipse((cx-34, y-7, cx+34, y+3), fill=(236, 170, 104))
    return r
def marcador(im, x, y, nom, vida, col, der=False):
    c = capa(); d = lapiz(c); caja(d, x, y, x+92, y+25, (38, 30, 78)); d.text((x+6, y+9), nom, font=F8, fill=(255, 255, 255), anchor='lm')
    for i in range(8): q = x+6+i*10; d.rectangle((q, y+15, q+7, y+20), fill=col if i < vida else (80, 70, 120)); 
    im.alpha_composite(c)
