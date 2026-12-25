"""Motor propio de pixel art: lienzo de 216x384 que se amplía x5 sin suavizar (1080x1920, 30 fps).
Todo se dibuja con figuras simples; contorno() pone la orilla oscura. Ver LEEME.md."""
import os, math, random, numpy as np
from PIL import Image, ImageDraw, ImageFont, ImageFilter
AQ = os.path.dirname(os.path.abspath(__file__)); W, H, E, FPS = 216, 384, 5, 30
F8 = ImageFont.truetype(AQ+'/consola.ttf', 8); F16 = ImageFont.truetype(AQ+'/consola.ttf', 16); F24 = ImageFont.truetype(AQ+'/consola.ttf', 24); FD = ImageFont.truetype(AQ+'/dialogo.ttf', 16)
TIN = (27, 20, 46)          # tinta de los contornos
TUR, AMA, ROS, NAR, CRE, VER, AZU, ROJ = (36, 196, 190), (255, 206, 58), (244, 92, 132), (247, 138, 56), (255, 244, 220), (74, 190, 96), (52, 140, 232), (222, 56, 62)
def s(a, b, t): x = min(1, max(0, (t-a)/(b-a))) if b != a else float(t >= a); return x*x*(3-2*x)
def rebote(a, b, t):
    x = min(1, max(0, (t-a)/(b-a))); return 1+2.7*(x-1)**3+1.7*(x-1)**2 if x < 1 else 1
def mez(a, b, k): return tuple(int(a[i]+(b[i]-a[i])*k) for i in range(3))
def osc(c, k=.72): return tuple(int(x*k) for x in c[:3])
def cla(c, k=.35): return mez(c, (255, 255, 255), k)
def capa(w=W, h=H): return Image.new('RGBA', (w, h))
def lapiz(im): d = ImageDraw.Draw(im); d.fontmode = '1'; return d
_B = np.array([[0, 8, 2, 10], [12, 4, 14, 6], [3, 11, 1, 9], [15, 7, 13, 5]])/16
def cielo(cols, w=W, h=H, paso=4):
    """degradado con trama de puntos entre pocos colores"""
    y = np.linspace(0, len(cols)-1.001, h)[:, None]; b = np.tile(_B, (h//4+1, w//4+1))[:h, :w]
    k = np.floor(y*paso+b)/paso; i = np.clip(k.astype(int), 0, len(cols)-2); f = np.clip(k-i, 0, 1)[..., None]; c = np.array(cols, float)
    return Image.fromarray((c[i]*(1-f)+c[i+1]*f).astype(np.uint8)).convert('RGBA')
def contorno(im, col=TIN, g=1):
    a = im.getchannel('A').point(lambda v: 255 if v > 127 else 0); b = np.asarray(a) > 0; o = b.copy()
    for _ in range(g):
        n = o.copy(); n[1:] |= o[:-1]; n[:-1] |= o[1:]; n[:, 1:] |= o[:, :-1]; n[:, :-1] |= o[:, 1:]; o = n
    r = np.zeros((*b.shape, 4), np.uint8); r[o] = (*col, 255); r = Image.fromarray(r); r.alpha_composite(im); return r
def pega(dst, im, x, y, esc=1, voltea=False, ang=0, cen=True):
    """x,y = centro abajo del dibujo (cen) o esquina"""
    if esc != 1: im = im.resize((max(1, round(im.width*esc)), max(1, round(im.height*esc))), Image.NEAREST)
    if voltea: im = im.transpose(Image.FLIP_LEFT_RIGHT)
    if ang: im = im.rotate(ang, Image.NEAREST, expand=True)
    x, y = round(x-(im.width/2 if cen else 0)), round(y-(im.height if cen else 0))
    if x >= dst.width or y >= dst.height or x+im.width <= 0 or y+im.height <= 0: return
    sx, sy = max(0, -x), max(0, -y); dst.alpha_composite(im, (max(0, x), max(0, y)), (sx, sy))
def escribe(d, x, y, t, f, col, ancla='mm'):
    """texto de consola con mayúsculas acentuadas del mismo alto (la fuente las trae chicas)"""
    ls = t.split('\n'); z = f.size; u = z//8; alto = z+4+(2*u if any(c in 'ÁÉÍÓÚ' for c in t) else 0); y0 = y-(len(ls)-1)*alto/2
    for i, l in enumerate(ls):
        n = len(l)*z; x0 = round({'m': x-n/2, 'l': x, 'r': x-n}[ancla[0]]); yy = round(y0+i*alto-z/2); d.text((x0, yy), l.translate(str.maketrans('ÁÉÍÓÚ', 'AEIOU')), font=f, fill=col, anchor='lt' if False else 'la')
        for j, c in enumerate(l):
            if c in 'ÁÉÍÓÚ': a = x0+j*z; d.rectangle((a+4*u, yy-3*u, a+6*u-1, yy-2*u-1), fill=col); d.rectangle((a+3*u, yy-2*u, a+5*u-1, yy-u-1), fill=col)
def texto(dst, t, x, y, f=F8, col=(255, 255, 255), orilla=TIN, g=1, ancla='mm', sombra=None):
    c = capa(dst.width, dst.height); d = lapiz(c); escribe(d, x, y, t, f, col+(255,), ancla)
    if orilla: c = contorno(c, orilla, g)
    if sombra:
        z = np.asarray(c).copy(); z[..., :3] = sombra; z = Image.fromarray(z); dst.alpha_composite(z, (0, g+1))
    dst.alpha_composite(c)
def caja(d, x0, y0, x1, y1, col, orilla=TIN, luz=True, r=2):
    d.rounded_rectangle((x0, y0, x1, y1), r, fill=orilla); d.rounded_rectangle((x0+1, y0+1, x1-1, y1-1), r, fill=col)
    if luz: d.line((x0+3, y0+2, x1-3, y0+2), fill=cla(col)); d.line((x0+3, y1-2, x1-3, y1-2), fill=osc(col))
def el(d, cx, cy, rx, ry, col): d.ellipse((cx-rx, cy-ry, cx+rx, cy+ry), fill=col)

# ---------- personajes (miran a la derecha si lado=1) ----------
def ojos(d, cx, cy, sep, mira, cierra, brillo, col=(38, 22, 30), alto=4):
    for q in (-1, 1):
        x = cx+q*sep+mira
        if cierra: d.line((x-1, cy+1, x+2, cy+1), fill=col); continue
        if brillo:
            d.polygon([(x, cy-4), (x+1, cy-1), (x+4, cy), (x+1, cy+1), (x, cy+4), (x-1, cy+1), (x-4, cy), (x-1, cy-1)], fill=AMA); d.point((x, cy), fill=(255, 255, 255)); continue
        d.rectangle((x-1, cy-alto//2, x+2, cy+alto//2+1), fill=col); d.rectangle((x-1, cy-alto//2, x, cy-alto//2+1), fill=(255, 255, 255))
def boca(d, x, y, ab, animo, an=4):
    if ab > .12:
        h = 1+round(ab*5); d.rounded_rectangle((x-an, y, x+an, y+h), 2, fill=(112, 24, 38))
        if h > 3: d.rectangle((x-an+2, y+h-1, x+an-2, y+h), fill=(236, 110, 120))
        if h > 2: d.line((x-an+1, y, x+an-1, y), fill=(255, 255, 255))
    elif animo == 'triste': d.line((x-3, y+3, x-2, y+2), fill=(112, 24, 38)); d.line((x-1, y+1, x+1, y+1), fill=(112, 24, 38)); d.line((x+2, y+2, x+3, y+3), fill=(112, 24, 38))
    else: d.line((x-4, y, x-3, y+1), fill=(112, 24, 38)); d.line((x-2, y+2, x+2, y+2), fill=(112, 24, 38)); d.line((x+3, y+1, x+4, y), fill=(112, 24, 38))
def brazo(d, x, y, ang, largo, manga, piel, g=3, codo=0):
    """ang en grados: 0 = abajo, 90 = al frente (derecha), 180 = arriba"""
    a = math.radians(ang); m = (x+math.sin(a)*largo*.5, y+math.cos(a)*largo*.5); a2 = math.radians(ang+codo); f = (m[0]+math.sin(a2)*largo*.5, m[1]+math.cos(a2)*largo*.5)
    d.line((x, y, *m, *f), fill=manga, width=g*2-1, joint='curve'); el(d, x, y, g-1, g-1, manga); el(d, *m, g-1, g-1, manga); el(d, *f, g, g, piel); return f
def luz(t, habla=0, animo='bien', bi=20, bd=20, ci=0, cd=0, anda=0, parp=None, brillo=False, mira=1, cosa=None):
    """niña del reparto de fieltro, en píxeles. bi/bd = ángulo de cada brazo; anda = fase de caminata (0 quieta)"""
    im = capa(84, 104); d = ImageDraw.Draw(im); X, Y = 42, 98; P = (222, 160, 112); PE = (52, 32, 34); V = (243, 176, 44); b = round(abs(math.sin(anda))*2) if anda else round(.5+.5*math.sin(t*4)); Y -= 0
    for q in (-1, 1):
        dx = round(math.sin(anda+(0 if q < 0 else math.pi))*6) if anda else 0; up = max(0, round(math.cos(anda+(0 if q < 0 else math.pi))*3)) if anda else 0
        d.rectangle((X+q*6-2+dx//2, Y-15, X+q*6+2+dx//2, Y-5-up), fill=(124, 62, 100)); d.rounded_rectangle((X+q*6-4+dx, Y-7-up, X+q*6+5+dx, Y-1-up), 2, fill=(196, 52, 50))
    y = Y-12-b; atras = brazo(d, X-10, y-20, -bi, 18, osc(V, .82), P, 3, -ci)
    d.polygon([(X-9, y-24), (X+9, y-24), (X+16, y), (X-16, y)], fill=V); d.polygon([(X-9, y-24), (X-4, y-24), (X-9, y), (X-16, y)], fill=osc(V, .84)); d.rectangle((X-15, y-5, X+15, y-4), fill=CRE); d.rectangle((X-16, y-3, X+16, y-1), fill=(200, 50, 48))
    hy = y-40   # centro de la cabeza
    for q in (-1, 1):   # coletas
        z = round(math.sin(t*5+q)*1.5)+(-round(math.sin(anda))*2 if anda else 0); el(d, X+q*21+z, hy+7, 5, 8, PE); el(d, X+q*22+z, hy+13, 3, 5, PE); d.rectangle((X+q*18-2, hy-4, X+q*18+2, hy+1), fill=(226, 50, 56)); 
    el(d, X, hy-1, 19, 17, PE); el(d, X, hy+2, 17, 14, P); d.rectangle((X-10, hy+13, X+10, hy+14), fill=osc(P, .86))
    d.pieslice((X-18, hy-17, X+18, hy+15), 180, 360, fill=PE); d.rectangle((X-17, hy-3, X-14, hy+3), fill=PE); d.rectangle((X+14, hy-3, X+17, hy+3), fill=PE)
    for i in range(-12, 13, 4): d.polygon([(X+i-2, hy-3), (X+i+2, hy-3), (X+i, hy)], fill=PE)
    d.arc((X-13, hy-14, X+13, hy+8), 215, 290, fill=(104, 72, 74))
    ojos(d, X, hy+5, 7, mira, (t % 2.7 < .12) if parp is None else parp, brillo, alto=5); 
    for q in (-1, 1): d.rectangle((X+q*12-1+mira//2, hy+9, X+q*12+1+mira//2, hy+10), fill=(240, 120, 104))
    boca(d, X+mira, hy+10, habla, animo); 
    if animo == 'triste':
        for q in (-1, 1): z = int(t*16+q*3) % 9; d.rectangle((X+q*8-1, hy+9+z, X+q*8, hy+11+z), fill=(98, 200, 250)); d.line((X+q*8-2, hy+(1 if q < 0 else -1), X+q*8+2, hy+(-1 if q < 0 else 1)), fill=PE)
    d.rounded_rectangle((X-11, y-27, X+11, y-21), 3, fill=(40, 168, 168)); d.rectangle((X+3, y-22, X+8, y-10), fill=(40, 168, 168)); d.line((X+3, y-10, X+8, y-10), fill=(150, 226, 220)); d.line((X-9, y-26, X+9, y-26), fill=(96, 212, 206))
    if cosa: cosa(d, X, y)
    f = brazo(d, X+10, y-19, bd, 18, V, P, 3, cd); r = contorno(im); r.manos = (atras[0]-X, atras[1]-Y), (f[0]-X, f[1]-Y); return r
def chema(t, habla=0, animo='bien', bi=12, bd=12, ci=0, cd=0, anda=0, parp=None, brillo=False, mira=-1, cosa=None):
    im = capa(104, 128); d = ImageDraw.Draw(im); X, Y = 52, 122; P = (198, 134, 88); CA = (240, 236, 226); S = (132, 46, 50); M = (244, 236, 216); b = round(abs(math.sin(anda))*2) if anda else round(.5+.5*math.sin(t*3+1))
    for q in (-1, 1):
        dx = round(math.sin(anda+(0 if q < 0 else math.pi))*7) if anda else 0; up = max(0, round(math.cos(anda+(0 if q < 0 else math.pi))*3)) if anda else 0
        d.rectangle((X+q*8-4+dx//2, Y-24, X+q*8+4+dx//2, Y-6-up), fill=(58, 82, 128)); d.rounded_rectangle((X+q*8-5+dx, Y-8-up, X+q*8+6+dx, Y-1-up), 2, fill=(96, 56, 36))
    y = Y-19-b; atras = brazo(d, X-14, y-31, -bi, 26, osc(M, .85), P, 4, -ci); 
    d.polygon([(X-13, y-37), (X+13, y-37), (X+20, y), (X-20, y)], fill=S)
    for a, z, c in ((-33, -31, M), (-27, -21, (40, 134, 140)), (-17, -15, M), (-11, -5, (40, 134, 140)), (-3, -1, M)):
        an = 20-7*(-a/37); d.rectangle((X-an+1, y+a, X+an-1, y+z), fill=c)
    d.polygon([(X-13, y-37), (X-10, y-37), (X-15, y), (X-20, y)], fill=(88, 28, 40))
    hy = y-51; el(d, X-19, hy+3, 4, 7, CA); el(d, X+19, hy+3, 4, 7, CA); el(d, X, hy, 18, 16, P); d.rectangle((X-11, hy+14, X+11, hy+15), fill=osc(P, .84))
    ojos(d, X, hy+1, 7, mira, (t % 3.1 < .12) if parp is None else parp, brillo, alto=4)
    for q in (-1, 1): d.rectangle((X+q*7-3+mira, hy-5, X+q*7+3+mira, hy-4), fill=CA); d.rectangle((X+q*13-1, hy+5, X+q*13+1, hy+6), fill=(226, 112, 86))
    boca(d, X+mira, hy+10, habla, animo, 4); el(d, X+mira, hy+4, 3, 3, (216, 146, 98))
    for q in (-1, 1): d.polygon([(X+mira, hy+6), (X+mira+q*12, hy+7), (X+mira+q*10, hy+11), (X+mira+q*2, hy+9)], fill=CA)
    P2 = (226, 184, 96); el(d, X, hy-9, 32, 6, osc(P2, .8)); el(d, X, hy-11, 32, 5, P2); d.rounded_rectangle((X-15, hy-26, X+15, hy-10), 6, fill=P2); d.rectangle((X-15, hy-15, X+15, hy-12), fill=(178, 52, 46)); d.line((X-11, hy-24, X+6, hy-24), fill=cla(P2, .5)); d.line((X-28, hy-13, X-18, hy-14), fill=cla(P2, .5))
    if cosa: cosa(d, X, y)
    f = brazo(d, X+14, y-30, bd, 26, M, P, 4, cd); r = contorno(im); r.manos = (atras[0]-X, atras[1]-Y), (f[0]-X, f[1]-Y); return r

# ---------- criaturas inventadas ----------
def colibri(t, carga=0, dano=False, feliz=False):
    """Colibrillo: colibrí de rayo. Mira a la derecha."""
    im = capa(92, 84); d = ImageDraw.Draw(im); X, Y = 40, 46+round(math.sin(t*6)*2); C, C2, P = (34, 178, 168), (18, 122, 138), (255, 240, 196); a = math.sin(t*34)
    d.polygon([(X-10, Y+6), (X-20, Y+12), (X-15, Y+14), (X-28, Y+24), (X-20, Y+23), (X-30, Y+34), (X-10, Y+20), (X-15, Y+20), (X-4, Y+12)], fill=AMA); d.line((X-14, Y+12, X-22, Y+27), fill=(255, 246, 180))
    ry = 24*a; d.polygon([(X-4, Y-2), (X-28, Y-6-ry), (X-22, Y+1-ry*.7), (X-20, Y+5-ry*.35), (X-6, Y+7)], fill=C2); d.polygon([(X-4, Y-2), (X-28, Y-6-ry), (X-23, Y-2-ry*.75)], fill=AMA)
    el(d, X, Y+3, 13, 14, C); el(d, X+3, Y+6, 9, 10, P); el(d, X+8, Y-12, 14, 13, C); el(d, X+10, Y-4, 9, 4, (236, 72, 120))
    d.polygon([(X+20, Y-14), (X+42, Y-11), (X+20, Y-8)], fill=(74, 56, 92)); d.line((X+21, Y-12, X+36, Y-11), fill=(140, 116, 160))
    d.polygon([(X+2, Y-22), (X-6, Y-34), (X+4, Y-29), (X+4, Y-38), (X+11, Y-25)], fill=AMA)
    if dano: d.line((X+9, Y-17, X+15, Y-12), fill=TIN); d.line((X+9, Y-12, X+15, Y-17), fill=TIN)
    elif feliz: d.arc((X+8, Y-18, X+16, Y-9), 190, 350, fill=TIN)
    else: d.rectangle((X+9, Y-18, X+14, Y-11), fill=TIN); d.rectangle((X+10, Y-17, X+11, Y-15), fill=(255, 255, 255))
    d.rectangle((X+4, Y-9, X+6, Y-8), fill=(250, 140, 120)); d.polygon([(X+2, Y+4), (X-18, Y+12+ry*.6), (X-6, Y+14)], fill=C2)
    r = contorno(im)
    if carga > 0:
        d = ImageDraw.Draw(r); g = random.Random(int(t*20))
        for _ in range(int(carga*7)): x, y = X+g.randint(-34, 30), Y+g.randint(-34, 26); d.line((x, y, x+g.randint(-7, 7), y+4, x+g.randint(-4, 4), y+10), fill=(255, 250, 170))
    return r
def ajolote(t, carga=0, dano=False, feliz=False):
    """Lavalote: ajolote de fuego. Mira a la izquierda."""
    im = capa(100, 84); d = ImageDraw.Draw(im); X, Y = 50, 50+round(math.sin(t*3)*1.5); C, C2, P = (250, 122, 130), (212, 78, 104), (255, 214, 190)
    d.polygon([(X+18, Y+8), (X+40, Y+2+math.sin(t*5)*4), (X+34, Y+16), (X+14, Y+22)], fill=C2); d.polygon([(X+34, Y+4), (X+45, Y-8+math.sin(t*9)*3), (X+42, Y+8)], fill=NAR)
    for x in (X-10, X+14): d.rounded_rectangle((x-5, Y+16, x+5, Y+29), 3, fill=C2)
    el(d, X+6, Y+12, 19, 14, C); el(d, X+2, Y+16, 13, 9, P)
    for q in (-1, 1):
        for i, (ax, ay) in enumerate(((17, -26), (25, -14), (24, -2))):
            z = math.sin(t*11+i*2+q)*3; bx, by = X-6+q*ax, Y-4+ay; d.polygon([(X-6+q*12, Y-6+i*4-6), (bx+z*.6, by-6-z), (bx-q*2, by+3), (X-6+q*14, Y-2+i*4)], fill=NAR); d.polygon([(X-6+q*13, Y-5+i*4-3), (bx-q*4+z*.4, by-1-z*.6), (X-6+q*14, Y-3+i*4)], fill=AMA)
    el(d, X-6, Y-5, 20, 15, C); d.line((X-17, Y-15, X-3, Y-18), fill=cla(C, .5))
    for q in (-1, 1):
        x = X-7+q*11
        if dano: d.line((x-3, Y-8, x+2, Y-3), fill=TIN); d.line((x-3, Y-3, x+2, Y-8), fill=TIN)
        elif feliz: d.arc((x-4, Y-9, x+3, Y-1), 190, 350, fill=TIN)
        else: d.rectangle((x-2, Y-8, x+2, Y-2), fill=TIN); d.rectangle((x-2, Y-7, x-1, Y-6), fill=(255, 255, 255))
        d.rectangle((x-2+q*4, Y+1, x+1+q*4, Y+2), fill=(255, 170, 110))
    d.arc((X-14, Y-3, X, Y+6), 10, 170, fill=(130, 30, 56)); r = contorno(im)
    if carga > 0:
        d = ImageDraw.Draw(r); g = random.Random(int(t*15))
        for _ in range(int(carga*9)): x, y = X+g.randint(-34, 34), Y+g.randint(-34, 26); d.rectangle((x, y, x+2, y+2), fill=g.choice((AMA, NAR, ROJ)))
    return r

# ---------- objetos ----------
def telefono(dibuja, w=134, h=236):
    """teléfono grande; dibuja(im_pantalla, d) pinta la pantalla de (w-14)x(h-26)"""
    im = capa(w+4, h+4); d = ImageDraw.Draw(im); d.rounded_rectangle((2, 2, w+1, h+1), 11, fill=(48, 40, 78)); d.rounded_rectangle((3, 3, w, h), 10, outline=(110, 98, 158)); p = Image.new('RGBA', (w-14, h-26), (246, 248, 252, 255)); dibuja(p, lapiz(p)); im.alpha_composite(p, (9, 15)); d.rounded_rectangle((w/2-12, 7, w/2+14, 10), 1, fill=TIN); d.rounded_rectangle((w/2-8, h-7, w/2+10, h-5), 1, fill=(110, 98, 158)); return contorno(im)
def mano(clic=False):
    im = capa(26, 30); d = ImageDraw.Draw(im); y = 2 if clic else 0; c = (255, 255, 255)
    d.rounded_rectangle((8, 2+y, 12, 18), 2, fill=c); d.rounded_rectangle((8, 11, 22, 24), 3, fill=c); d.polygon([(8, 14), (3, 13), (2, 16), (9, 23)], fill=c)
    for x in (13, 17): d.line((x, 11, x, 16), fill=(180, 184, 206))
    d.rectangle((9, 24, 21, 27), fill=TUR); return contorno(im)
def globo(dst, x, y, t, col=(255, 255, 255), tinta=TIN, cola=0):
    w = F8.getlength(t)+10; c = capa(); d = lapiz(c); d.rounded_rectangle((x-w/2, y-16, x+w/2, y), 4, fill=col); d.polygon([(x+cola-3, y), (x+cola+3, y), (x+cola, y+5)], fill=col); d.text((x+1, y-7), t, font=F8, fill=tinta, anchor='mm'); dst.alpha_composite(contorno(c))
def ico_wa(r=9):
    im = capa(2*r+6, 2*r+6); d = ImageDraw.Draw(im); c = r+2; el(d, c, c, r, r, (56, 200, 96)); d.polygon([(c-r+1, c+2), (c-r, c+r+1), (c-1, c+r-1)], fill=(56, 200, 96)); 
    for i in (-4, 0, 4): d.rectangle((c+i-1, c-1, c+i, c), fill=(255, 255, 255))
    return contorno(im)
def ico_tg(r=9):
    im = capa(2*r+6, 2*r+6); d = ImageDraw.Draw(im); c = r+2; el(d, c, c, r, r, (56, 160, 226)); d.polygon([(c-5, c), (c+5, c-5), (c+3, c+5), (c-1, c+2)], fill=(255, 255, 255)); d.line((c-1, c+2, c+4, c-4), fill=(150, 200, 236)); return contorno(im)
def robot(t, feliz=True):
    """el juguete que todos quieren (inventado)"""
    im = capa(44, 50); d = ImageDraw.Draw(im); X, Y = 22, 46
    for q in (-1, 1): d.rectangle((X+q*6-3, Y-9, X+q*6+3, Y-1), fill=(92, 104, 140)); z = math.sin(t*7)*3; d.line((X+q*11, Y-21, X+q*16, Y-15-q*z), fill=(150, 164, 200), width=3); el(d, X+q*16, Y-14-q*z, 2, 2, AMA)
    d.rounded_rectangle((X-10, Y-24, X+10, Y-8), 3, fill=TUR); d.rectangle((X-5, Y-20, X+5, Y-13), fill=(20, 90, 104)); el(d, X, Y-17, 2, 2, ROS if int(t*4) % 2 else AMA)
    d.rounded_rectangle((X-12, Y-40, X+12, Y-25), 4, fill=(210, 222, 240)); d.rounded_rectangle((X-9, Y-37, X+9, Y-28), 2, fill=TIN)
    for q in (-1, 1): d.rectangle((X+q*4-1, Y-35, X+q*4+1, Y-32), fill=(110, 250, 220))
    d.line((X, Y-44, X, Y-41), fill=(150, 164, 200)); el(d, X, Y-45, 2, 2, ROJ); return contorno(im)
def carta(cual, t, w=66, h=92, dorada=False):
    im = capa(w, h); d = lapiz(im); f = AMA if dorada else (214, 220, 236); d.rounded_rectangle((0, 0, w-1, h-1), 5, fill=f); d.rounded_rectangle((3, 3, w-4, h-4), 3, fill=(24, 92, 108) if cual == 'c' else (116, 34, 58))
    c = cielo([(120, 220, 214), (30, 110, 140)] if cual == 'c' else [(255, 190, 90), (190, 50, 70)], w-12, 48); im.alpha_composite(c, (6, 17)); d.rectangle((5, 16, w-6, 65), outline=f); escribe(d, w/2, 11, 'COLIBRÍ' if cual == 'c' else 'AJOLOTE', F8, (255, 255, 255))
    m = colibri(t) if cual == 'c' else ajolote(t); m = m.resize((m.width*5//8, m.height*5//8), Image.NEAREST); im.alpha_composite(m, ((w-m.width)//2+1, 14))
    for i in range(5): _estr(d, w/2-20+i*10, 73, 3, AMA if i < (5 if dorada else 4) else osc(f, .5))
    d.rectangle((9, 79, w-10, 80), fill=cla((24, 92, 108) if cual == 'c' else (116, 34, 58), .4)); d.rectangle((9, 83, w-20, 84), fill=cla((24, 92, 108) if cual == 'c' else (116, 34, 58), .4))
    if dorada:
        k = int(t*60) % (w+h+50)-20; a = np.asarray(im).copy(); yy, xx = np.mgrid[:h, :w]; q = (abs(xx+yy-k) < 5) & (a[..., 3] > 0); a[q, :3] = (a[q, :3]*.45+255*.55).astype(np.uint8); im = Image.fromarray(a)
    return contorno(im)
def _estr(d, x, y, r, col): d.polygon([(x+math.sin(math.pi*i/5)*r*(1 if i % 2 == 0 else .45), y-math.cos(math.pi*i/5)*r*(1 if i % 2 == 0 else .45)) for i in range(10)], fill=col)
def dorso(w=66, h=92):
    im = capa(w, h); d = ImageDraw.Draw(im); d.rounded_rectangle((0, 0, w-1, h-1), 5, fill=(240, 240, 250)); d.rounded_rectangle((3, 3, w-4, h-4), 3, fill=(66, 46, 128))
    for i in range(6):
        for j in range(9): d.polygon([(8+i*10, 6+j*10), (12+i*10, 10+j*10), (8+i*10, 14+j*10), (4+i*10, 10+j*10)], fill=(88, 64, 160)) if 4+i*10 > 3 and 12+i*10 < w-3 and 14+j*10 < h-3 else None
    _estr(d, w/2, h/2, 16, AMA); _estr(d, w/2, h/2, 9, NAR); return contorno(im)
def sobre(t, abre=0):
    """sobre de cartas; abre 0..1 arranca la tira de arriba"""
    im = capa(110, 150); d = lapiz(im); c = cielo([(130, 80, 200), (60, 40, 140), (24, 120, 150)], 78, 104); y = 34; im.alpha_composite(c, (16, y)); d.rectangle((16, y, 20, y+103), fill=(170, 130, 230)); d.rectangle((89, y, 93, y+103), fill=(40, 26, 96)); d.rectangle((16, y+96, 93, y+103), fill=(220, 224, 240))
    for x in range(16, 94, 4): d.line((x, y+96, x, y+103), fill=(160, 166, 196))
    _estr(d, 55, y+44, 25, AMA); _estr(d, 55, y+44, 14, NAR); d.text((56, y+80), 'BICHOS', font=F8, fill=(255, 255, 255), anchor='mm'); d.text((56, y+90), 'DEL SOL', font=F8, fill=AMA, anchor='mm')
    im = contorno(im); ti = capa(96, 16); q = ImageDraw.Draw(ti); q.rectangle((4, 3, 81, 11), fill=(220, 224, 240)); [q.line((x, 3, x, 11), fill=(160, 166, 196)) for x in range(4, 82, 4)]; r = capa(160, 170); r.alpha_composite(im, (24, 20)); pega(r, contorno(ti), 24+58+abre*46, 20+38-abre*20, ang=-abre*55); return r
def control(t, pila=1.0, luzp=True):
    """control de videojuegos genérico, visto de frente"""
    im = capa(92, 62); d = ImageDraw.Draw(im); C = (238, 240, 248); X, Y = 46, 26
    for q in (-1, 1): el(d, X+q*28, Y+13, 12, 17, C)
    d.rounded_rectangle((X-34, Y-15, X+34, Y+14), 13, fill=C); d.line((X-24, Y-13, X+24, Y-13), fill=(255, 255, 255)); d.rectangle((X-25, Y-3, X-15, Y), fill=(70, 64, 100)); d.rectangle((X-22, Y-6, X-19, Y+3), fill=(70, 64, 100))
    for (x, y) in ((24, -7), (30, -1), (18, -1), (24, 5)): el(d, X+x, Y+y, 2, 2, NAR)
    for x in (-10, 10): el(d, X+x, Y+9, 6, 6, (70, 64, 100)); el(d, X+x, Y+8, 4, 4, (112, 104, 150))
    c = VER if pila > .5 else ROJ; on = pila > .5 or int(t*5) % 2 == 0; d.rectangle((X-6, Y-10, X+5, Y-5), fill=TIN); d.rectangle((X+6, Y-9, X+7, Y-6), fill=TIN)
    if on: d.rectangle((X-5, Y-9, X-5+int(9*max(.15, pila)), Y-6), fill=c)
    return contorno(im)
def pila(cargada=True, t=0):
    im = capa(30, 22); d = ImageDraw.Draw(im); d.rounded_rectangle((3, 4, 24, 17), 2, fill=(52, 56, 78)); d.rectangle((25, 8, 26, 13), fill=AMA); d.rectangle((6, 7, 21, 14), fill=(80, 220, 120) if cargada else ROJ); d.polygon([(15, 6), (10, 11), (13, 11), (12, 15), (17, 10), (14, 10)], fill=(255, 255, 255)); return contorno(im)
def cargador(t, n=2):
    """base de carga doble con pilas y luz azul"""
    im = capa(92, 44); d = ImageDraw.Draw(im); d.rounded_rectangle((6, 20, 85, 38), 5, fill=(58, 60, 86)); d.rounded_rectangle((8, 22, 83, 26), 2, fill=(92, 96, 130)); 
    for i in range(2):
        x = 28+i*36; d.rectangle((x-13, 17, x+13, 21), fill=(34, 34, 52))
        if i < n: d.rounded_rectangle((x-11, 4, x+11, 19), 2, fill=(52, 56, 78)); d.rectangle((x-8, 7, x+8, 15), fill=(80, 220, 120)); d.polygon([(x+1, 6), (x-4, 11), (x-1, 11), (x-2, 16), (x+3, 10), (x, 10)], fill=(255, 255, 255))
        el(d, x, 32, 2, 2, (90, 190, 255) if i < n else (90, 90, 110))
    return contorno(im)

# ---------- pantalla y remates ----------
def dialogo(dst, quien, txt, k, cara, t, y=262):
    """caja de diálogo de consola con retrato; k 0..1 = cuánto texto va escrito"""
    c = capa(); d = lapiz(c); col = {'LUZ': AMA, 'ABUELO': TUR}[quien]; d.rounded_rectangle((6, y, 209, y+50), 5, fill=TIN); d.rounded_rectangle((7, y+1, 208, y+49), 4, fill=CRE); d.rounded_rectangle((9, y+3, 206, y+47), 3, fill=(38, 30, 78))
    d.rounded_rectangle((12, y+6, 49, y+44), 2, fill=mez(col, (38, 30, 78), .35)); r = cara.crop((cara.width//2-18, 0, cara.width//2+18, 38)) if cara.size == (36, 38) else cara; c.alpha_composite(r, (13, y+6)); n = F8.getlength(quien)+8; d.rounded_rectangle((12, y-6, 12+n, y+5), 2, fill=col); d.text((17, y), quien, font=F8, fill=TIN, anchor='lm')
    ls = []; l = ''
    for p in txt.split():
        if FD.getlength((l+' '+p).strip()) > 150: ls.append(l); l = p
        else: l = (l+' '+p).strip()
    ls.append(l); q = len(txt)*min(1, k)      # de dos en dos renglones; la página cambia sola y se escribe rápido
    pag = [ls[i:i+2] for i in range(0, len(ls), 2)]
    for g in pag:
        n = sum(len(l)+1 for l in g)
        if q <= n or g is pag[-1]: break
        q -= n
    q = int(3+q*2.4)
    yy = y+26-8*(len(g)-1)
    for l in g: d.text((54, yy), l[:max(0, q)], font=FD, fill=(255, 255, 255), anchor='lm'); q -= len(l)+1; yy += 16
    if k >= 1 and int(t*4) % 2: d.polygon([(198, y+40), (204, y+40), (201, y+44)], fill=AMA)
    dst.alpha_composite(c)
def retrato(im, yc):
    """recorta la cabeza de un personaje para la caja de diálogo"""
    return im.crop((im.width//2-18, yc-19, im.width//2+18, yc+19))
def bloques(im, k, col=TIN):
    """transición: la pantalla se tapa por cuadritos (k 0..1)"""
    if k <= 0: return
    d = ImageDraw.Draw(im); q = 18
    for j in range(H//q+1):
        for i in range(W//q):
            v = (_B[j % 4, i % 4]*.45+(i+j)/(W/q+H/q)*.55); z = min(1, max(0, (k*1.35-v)/.35))
            if z > 0: r = z*q/2; cx, cy = i*q+q/2, j*q+q/2; d.rectangle((cx-r, cy-r, cx+r, cy+r), fill=col)
def tiembla(im, a, t):
    if a <= 0: return im
    g = random.Random(int(t*30)); r = Image.new('RGBA', im.size, TIN+(255,)); dx, dy = g.randint(-a, a), g.randint(-a, a); r.paste(im, (dx, dy)); return r
def chispas(dst, x, y, t0, t, n=14, cols=(AMA, CRE, ROS, TUR), v=60, sem=1, dura=.8, tam=2):
    u = t-t0
    if not 0 <= u < dura: return
    d = ImageDraw.Draw(dst); g = random.Random(sem)
    for _ in range(n):
        a = g.uniform(0, 6.28); w = g.uniform(.4, 1)*v; px, py = x+math.cos(a)*w*u, y+math.sin(a)*w*u+60*u*u; r = tam*(1-u/dura); d.rectangle((px-r/2, py-r/2, px+r/2, py+r/2), fill=g.choice(cols))
def confeti(dst, t0, t, n=70, sem=5):
    if t < t0: return
    d = ImageDraw.Draw(dst); g = random.Random(sem)
    for _ in range(n): x = g.uniform(0, W); v = g.uniform(38, 80); y = (g.uniform(-H, 0)+(t-t0)*v+90*min(1, t-t0)); x += math.sin(t*3+x)*5; w = 1+int(abs(math.sin(t*5+x))*3); d.rectangle((x, y, x+w, y+2), fill=g.choice((AMA, ROS, TUR, CRE, VER, NAR))) if 0 < y < H else None
def rayos(dst, x, y, t, c1, c2, n=12, v=.5):
    d = ImageDraw.Draw(dst); d.rectangle((0, 0, W, H), fill=c1)
    for i in range(n): a = 2*math.pi*i/n+t*v; b = a+math.pi/n; d.polygon([(x, y), (x+math.cos(a)*460, y+math.sin(a)*460), (x+math.cos(b)*460, y+math.sin(b)*460)], fill=c2)
def grande(im): return np.asarray(im.convert('RGB')).repeat(E, 0).repeat(E, 1)
