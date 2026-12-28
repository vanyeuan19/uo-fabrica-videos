"""703 · «Deja de buscar ofertas una por una»: tutorial de píxeles en tres pasos (canales). 28 dic 2026.
Sergio mandó un anuncio de referencia y dijo «me gusta la fórmula, ármalo»: problema en grande, pasos numerados, cursor que da clic, marcador y un solo botón.
De la referencia solo la idea: mundo, personaje (Mar), pantallas y textos son nuestros.
video703.py salida.mp4   ·   video703.py hoja.png t1,t2,…"""
import sys, json, wave, subprocess
from escenario import *
import sonido8 as Z
SAL = sys.argv[1]; VO = AQ+'/../voces/703'
TXT = {'01': '¡Deja de *buscar* *ofertas* una por una!', '02': 'Mejor, que ellas *te* *busquen* a ti. ¡Mira qué *fácil!*', '03': 'Paso *uno:* entra a *ultraofertas.mx* */canales*', '04': 'Paso *dos:* elige *WhatsApp* o *Telegram.* El que más uses.', '05': 'Paso *tres:* toca *unirme.* ¡Y ya *quedó!*', '06': 'Ahora las *ofertas* y los *cupones* te llegan *solitos* al celular.', '07': 'Nosotros las *buscamos* todos los días, y te avisamos *gratis.*', '08': 'Somos *UltraOfertas.* ¿Qué esperas? ¡Únete *gratis!*'}
I, U, ENV, F = {}, {}, {}, {}; t = 0
for k, g in (('01', .35), ('02', .55), ('03', .75), ('04', .8), ('05', .7), ('06', 1.0), ('07', .65), ('08', .7)):
    p0 = f'{VO}/{k}.wav'; p = f'/tmp/v703-{k}.wav'
    if os.path.exists(p0):
        q = 'silenceremove=stop_periods=-1:stop_duration=0.24:stop_threshold=-38dB,silenceremove=start_periods=1:start_threshold=-42dB:start_silence=0.03,areverse,silenceremove=start_periods=1:start_threshold=-42dB:start_silence=0.06,areverse,atempo=1.05'
        if k == '08': q = q[q.index('silenceremove=start'):]      # aquí no se recortan las pausas: se comía el inicio de «qué» y «únete»
        subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', p0, '-af', q, '-ac', '1', '-c:a', 'pcm_s16le', p], check=True)
        w = wave.open(p); sr = w.getframerate(); a = np.frombuffer(w.readframes(w.getnframes()), np.int16).astype(float); U[k] = len(a)/sr; h = sr//FPS
        e = np.array([np.sqrt(np.mean(a[i:i+h]**2)) for i in range(0, len(a)-h, h)]); ENV[k] = np.clip(e/np.percentile(e, 92), 0, 1)
    else: U[k] = .5+len(TXT[k])*.058; ENV[k] = abs(np.sin(np.arange(int(U[k]*FPS))*.7))
    t += g; I[k] = t; t += U[k]; F[k] = t
D = round(t+2.2, 2)
def en(k, x): return I[k]+U[k]*x
def hab(t):
    for k in I:
        i = int((t-I[k])*FPS)
        if 0 <= i < len(ENV[k]): return float(ENV[k][i//2*2]) if ENV[k][i] > .12 else 0
    return 0
# momentos
VUEL = I['02']-.15; P1 = I['03']-.4; IR = F['03']+.12; P2 = I['04']-.42; WA = en('04', .33); TG = en('04', .55); P3 = I['05']-.4; TAP = en('05', .60); OK = TAP+.12; AV = I['06']-.55; BU = I['07']-.4; FIN = I['08']-.4; BOT = F['08']-.02

# ================= mundo de día =================
PISO = 280
def casas():
    c = capa(540, 120); d = lapiz(c); z = random.Random(21); x = 0; cols = ((240, 120, 98), (250, 196, 84), (92, 184, 190), (236, 128, 160), (244, 232, 206), (140, 176, 96)); i = 0
    while x < 540:
        w = (46, 58, 40, 52, 62, 44)[i % 6]; w = min(w, 540-x) if 540-x-w < 34 else w; h = z.randint(52, 84); m = cols[i % 6]; y = 119-h
        d.rectangle((x, y, x+w-1, 119), fill=m); d.rectangle((x, y, x+w-1, y+5), fill=cla(m, .45)); d.rectangle((x, 105, x+w-1, 119), fill=osc(m, .7)); d.line((x+w-1, y, x+w-1, 119), fill=osc(m, .6))
        if i % 2: [d.pieslice((x+a, y-5, x+a+9, y+5), 180, 360, fill=cla(m, .45)) for a in range(0, w-9, 10)]
        d.rounded_rectangle((x+w//2-7, 84, x+w//2+7, 119), 4, fill=osc(m, .42)); d.rectangle((x+w//2-5, 90, x+w//2+5, 119), fill=((92, 58, 50), (40, 96, 130), (150, 60, 60))[i % 3]); d.point((x+w//2+3, 105), fill=AMA)
        for a in (x+5, x+w-16):
            if w < 44 and a > x+5: continue
            d.rectangle((a, y+14, a+10, y+27), fill=CRE); d.rectangle((a+2, y+16, a+8, y+25), fill=(70, 110, 150)); d.line((a+5, y+16, a+5, y+25), fill=CRE); d.rectangle((a-1, y+28, a+11, y+30), fill=(176, 92, 60)); [el(d, a+q, y+27, 1, 1, ((236, 70, 110), AMA)[q % 2]) for q in (1, 4, 7, 10)]
        if w >= 52: d.polygon([(x+4, 72), (x+w-6, 72), (x+w-2, 82), (x, 82)], fill=CRE); [d.polygon([(x+4+a, 72), (x+8+a, 72), (x+8+a, 82), (x+3+a, 82)], fill=ROJ) for a in range(0, w-12, 9)]
        x += w; i += 1
    return contorno(c)
def cerros(): 
    c = capa(480, 80); d = ImageDraw.Draw(c)
    for cx, r, col in ((40, 60, (112, 190, 150)), (150, 76, (98, 176, 146)), (270, 58, (120, 196, 152)), (370, 80, (98, 176, 146)), (460, 58, (112, 190, 150))):
        for dx in (-480, 0, 480): d.ellipse((cx+dx-r, 80-r*.8, cx+dx+r, 80+r*.8), fill=col); d.arc((cx+dx-r+6, 84-r*.8, cx+dx+r-14, 80+r*.7), 200, 262, fill=cla(col, .3), width=2)
    return c
def nube(w):
    c = capa(w+4, w//2+4); d = ImageDraw.Draw(c); r = w//6; [el(d, a, b, q, q*.8, (255, 255, 255)) for a, b, q in ((w*.22, w*.32, r), (w*.45, w*.22, r*1.35), (w*.7, w*.3, r*1.1))]; d.rectangle((w*.12, w*.32, w*.84, w*.40), fill=(255, 255, 255)); d.rectangle((w*.12, w*.40, w*.84, w*.42), fill=(196, 230, 240)); return c
def bucle(r, f, x, y):
    o = -int(x) % f.width
    for a in (o-f.width, o, o+f.width):
        if a < W and a+f.width > 0: pega(r, f, a, y, cen=False)
def mundo(x, t):
    r = guarda('dia', lambda: cielo([(66, 176, 226), (120, 210, 232), (196, 238, 226), (255, 240, 200)], W, H)).copy(); d = ImageDraw.Draw(r)
    el(d, 180, 60, 17, 17, (255, 246, 190)); el(d, 180, 60, 13, 13, (255, 226, 110))
    for i, (a, y, w) in enumerate(((20, 40, 58), (130, 84, 44), (230, 30, 66), (300, 104, 40))): pega(r, guarda(f'n{w}', lambda w=w: nube(w)), (a-x*.12-t*3) % 340-70, y, cen=False)
    bucle(r, guarda('ce', cerros), x*.25, 150); bucle(r, guarda('ca', casas), x*.6, PISO-120-10)
    for i in range(-1, 10):      # papel picado
        w = 26; a = i*w-int(x*.6) % (w*4); y = lambda q: 160+5*math.sin(q*1.1); d.line((a, y(i), a+w, y(i+1)), fill=(255, 255, 255)); c = (ROS, AMA, TUR, NAR)[i % 4]; d.rectangle((a+4, y(i)+2, a+w-5, y(i)+13), fill=c); [d.polygon([(a+4+j*6, y(i)+13), (a+9+j*6, y(i)+13), (a+6+j*6, y(i)+16)], fill=c) for j in range(3)]; d.rectangle((a+9, y(i)+5, a+11, y(i)+8), fill=CRE); d.rectangle((a+15, y(i)+5, a+17, y(i)+8), fill=CRE)
    d.rectangle((0, PISO-11, W, H), fill=(226, 170, 120)); d.rectangle((0, PISO-11, W, PISO-9), fill=(255, 226, 170)); d.rectangle((0, PISO+3, W, PISO+5), fill=(168, 104, 86)); d.rectangle((0, PISO+6, W, H), fill=(198, 128, 98))
    for j in range(7):
        y = PISO+6+j*18; d.line((0, y, W, y), fill=(168, 104, 86)); [d.line((a, y, a, y+18), fill=(168, 104, 86)) for a in range(-int(x+(j % 2)*17) % 34, W, 34)]; [d.line((a+3, y+3, a+12, y+3), fill=(222, 156, 118)) for a in range(-int(x+(j % 2)*17) % 34-34, W, 34)]
    def maceta(): c = capa(30, 34); q = ImageDraw.Draw(c); [q.polygon([(15, 22), (15+a, 4+abs(a)*.6), (15+a*.5+2, 22)], fill=(60, 150, 96) if a % 2 else (86, 180, 104)) for a in (-13, -8, -3, 4, 9, 13)]; q.polygon([(6, 20), (24, 20), (21, 32), (9, 32)], fill=(206, 98, 62)); q.rectangle((5, 19, 25, 22), fill=(232, 128, 84)); return contorno(c)
    [pega(r, guarda('ma', maceta), (a-x) % 330-50, PISO+2) for a in (30, 205)]
    return r

# ================= Mar, la que ya no busca =================
def mar(t, habla=0, animo='bien', bi=18, bd=18, ci=0, cd=0, anda=0, brillo=False, mira=1, lupa=False, cel=False):
    im = capa(96, 124); d = ImageDraw.Draw(im); X, Y = 48, 118; P = (196, 128, 88); PE = (46, 30, 42); S = (255, 130, 64); M = (250, 246, 236); b = round(abs(math.sin(anda))*2) if anda else round(.5+.5*math.sin(t*4))
    for q in (-1, 1):
        ph = anda+(0 if q < 0 else math.pi); dx = round(math.sin(ph)*8) if anda else 0; up = max(0, round(math.cos(ph)*4)) if anda else 0
        d.line((X+q*5, Y-30, X+q*6+dx//2, Y-17-up, X+q*6+dx, Y-6-up), fill=(48, 96, 150), width=8); d.rounded_rectangle((X+q*6-5+dx, Y-8-up, X+q*6+7+dx, Y-1-up), 2, fill=M); d.rectangle((X+q*6-5+dx, Y-3-up, X+q*6+7+dx, Y-1-up), fill=(230, 70, 90))
    y = Y-28-b; d.rounded_rectangle((X-19, y-25, X-7, y-3), 3, fill=(40, 156, 150)); atras = brazo(d, X-10, y-22, -bi, 24, osc(S, .82), P, 3, -ci)   # mochila y brazo de atrás
    d.rounded_rectangle((X-11, y-27, X+11, y+3), 4, fill=S); d.rectangle((X-11, y-1, X+11, y+3), fill=osc(S, .8)); d.rectangle((X-5, y-25, X+5, y-10), fill=M); d.line((X-7, y-26, X-7, y-3), fill=(24, 108, 112), width=2); d.rectangle((X-3, y-20, X+3, y-14), fill=AMA); d.rectangle((X-1, y-22, X+1, y-20), fill=AMA)
    hy = y-41
    for a, bb, r in ((-15, -4, 9), (-17, 6, 8), (15, -4, 9), (17, 6, 7), (-9, -14, 10), (9, -14, 10), (0, -17, 10), (-14, 12, 6)): el(d, X+a, hy+bb+round(math.sin(t*5+a)*.6), r, r, PE)
    el(d, X, hy+2, 15, 14, P); d.rectangle((X-4, hy+14, X+4, hy+18), fill=osc(P, .85)); [el(d, X+a, hy+bb, 5, 4, PE) for a, bb in ((-10, -9), (-3, -11), (4, -11), (11, -8))]
    d.polygon([(X-17, hy-9), (X+17, hy-9), (X+16, hy-14), (X-16, hy-14)], fill=AMA); [d.rectangle((X+a, hy-12, X+a+2, hy-11), fill=ROJ) for a in (-12, -4, 4, 12)]; d.polygon([(X-16, hy-12), (X-26, hy-18), (X-22, hy-10), (X-27, hy-4)], fill=AMA)
    ojos(d, X, hy+3, 6, mira, t % 2.9 < .12, brillo, alto=5); [d.rectangle((X+q*10-1+mira, hy+8, X+q*10+1+mira, hy+9), fill=(232, 104, 84)) for q in (-1, 1)]; boca(d, X+mira, hy+9, habla, animo); el(d, X-15, hy+9, 1, 2, AMA); el(d, X+15, hy+9, 1, 2, AMA)
    if animo == 'triste': d.rectangle((X+15, hy-6+int(t*8) % 6, X+17, hy-2+int(t*8) % 6), fill=(98, 200, 250)); [d.line((X+q*9, hy-2, X+q*4, hy-4), fill=PE) for q in (-1, 1)]
    f = brazo(d, X+10, y-21, bd, 24, S, P, 3, cd); u, v = f
    if lupa: d.line((u, v, u+6, v-7), fill=(120, 72, 50), width=3); el(d, u+12, v-14, 9, 9, (120, 72, 50)); el(d, u+12, v-14, 7, 7, (190, 236, 246)); d.line((u+8, v-17, u+11, v-19), fill=(255, 255, 255))
    if cel: d.rounded_rectangle((u-4, v-13, u+5, v+3), 2, fill=TIN); d.rectangle((u-2, v-11, u+3, v), fill=(120, 250, 200) if int(t*6) % 2 else (190, 255, 226))
    r = contorno(im); r.manos = (atras[0]-X, atras[1]-Y), (f[0]-X, f[1]-Y); return r
def ofertin(t, col, anda=0, feliz=True):
    """etiqueta de oferta con patitas"""
    c = capa(40, 46); d = ImageDraw.Draw(c); X, Y = 20, 40; b = round(abs(math.sin(anda))*3) if anda else 0
    for q in (-1, 1): z = round(math.sin(anda+(0 if q < 0 else math.pi))*4) if anda else 0; d.line((X+q*5, Y-9-b, X+q*5+z, Y-2), fill=(90, 56, 60), width=2); d.rectangle((X+q*5+z-1, Y-2, X+q*5+z+3, Y), fill=CRE)
    y = Y-9-b; d.polygon([(X-11, y), (X+11, y), (X+11, y-20), (X+5, y-27), (X-5, y-27), (X-11, y-20)], fill=col); d.line((X-10, y-2, X+10, y-2), fill=osc(col)); el(d, X, y-22, 2, 2, CRE); ojos(d, X, y-13, 5, 1, t % 2.2 < .1, False, alto=4); boca(d, X+1, y-8, .5 if feliz else 0, 'bien', 3)
    for q in (-1, 1): d.line((X+q*11, y-10, X+q*16, y-17+round(math.sin(t*12+q)*2)), fill=col, width=2)
    return contorno(c)
# ================= cosas de regalo para los avisos =================
def cosa(n):
    c = capa(30, 28); d = lapiz(c)
    if n == 0: d.arc((6, 3, 23, 22), 180, 360, fill=(60, 66, 110), width=3); [d.rounded_rectangle((x, 12, x+5, 23), 2, fill=ROS) for x in (4, 20)]
    if n == 1: d.polygon([(9, 3), (21, 3), (19, 17), (11, 17)], fill=(190, 236, 244)); d.polygon([(10, 9), (20, 9), (19, 17), (11, 17)], fill=(250, 150, 90)); d.rectangle((9, 1, 21, 3), fill=TIN); d.rectangle((9, 17, 21, 24), fill=ROJ); el(d, 15, 21, 1, 1, CRE)
    if n == 2: d.polygon([(4, 9), (11, 9), (16, 15), (25, 17), (26, 21), (4, 21)], fill=TUR); d.rectangle((3, 21, 26, 23), fill=CRE); [d.line((11+i*3, 12+i*2, 14+i*3, 10+i*2), fill=CRE) for i in range(3)]
    if n == 3: k = control(0).resize((29, 20), Image.NEAREST); return k
    if n == 4: d.rectangle((3, 7, 26, 21), fill=AMA); [el(d, x, 14, 2, 2, (0, 0, 0, 0)) for x in (2, 27)]; [d.line((18, y, 18, y+1), fill=TIN) for y in range(8, 21, 3)]; d.rectangle((6, 11, 14, 12), fill=ROJ); d.rectangle((6, 15, 14, 16), fill=ROJ)
    if n == 5: d.rounded_rectangle((7, 5, 23, 24), 4, fill=(120, 96, 200)); d.arc((11, 1, 19, 9), 180, 360, fill=(120, 96, 200), width=2); d.rounded_rectangle((9, 14, 21, 22), 2, fill=(156, 132, 228)); d.rectangle((14, 16, 16, 17), fill=AMA)
    return contorno(c)
# ================= ventana, letrero, marcador, subtítulos =================
VX, VY, VW, VH = 10, 70, 196, 112
def ventana(im, t, t0, t1, barra, pinta):
    """ventana del navegador; entra de abajo y sale hacia arriba"""
    k = rebote(t0, t0+.35, t); o = s(t1-.2, t1, t)
    if k <= 0 or o >= 1: return
    c = capa(VW+6, VH+6); d = lapiz(c); d.rounded_rectangle((4, 5, VW+4, VH+5), 5, fill=(27, 20, 46, 120)); d.rounded_rectangle((0, 0, VW, VH), 5, fill=TIN); d.rounded_rectangle((2, 2, VW-2, VH-2), 4, fill=(46, 150, 156)); [el(d, 9+i*8, 9, 2, 2, q) for i, q in enumerate((ROJ, AMA, VER))]; d.rounded_rectangle((32, 4, VW-8, 14), 3, fill=(24, 104, 112)); d.text((38, 9), barra, font=F8, fill=(214, 250, 244), anchor='lm')
    p = Image.new('RGBA', (VW-8, VH-22), (255, 250, 236, 255)); pinta(p, lapiz(p)); c.alpha_composite(p, (4, 18)); pega(im, c, VX, VY+(1-k)*250-o*260, cen=False)
def letrero(im, t, t0, t1, n, a, b):
    k = rebote(t0+.1, t0+.42, t); o = s(t1-.2, t1, t)
    if k <= 0 or o >= 1: return
    c = capa(200, 34); d = lapiz(c); caja(d, 26, 4, 196, 30, (214, 52, 84)); d.rounded_rectangle((0, 0, 32, 33), 4, fill=TIN); d.rounded_rectangle((2, 2, 30, 31), 3, fill=AMA); escribe(d, 17, 17, n, F16, TIN); escribe(d, 40, 11, a, F8, (255, 226, 200), 'lm'); escribe(d, 40, 23, b, F8, (255, 255, 255), 'lm'); pega(im, c, 8-(1-k)*220+o*230, 34, cen=False)
def marcador3(im, t):
    c = capa(W, 22); d = lapiz(c); niv = 1+(t > P2)+(t > P3)+(t > OK); av = 0 if t < AV+.5 else min(6, 1+int((t-AV-.5)/.32)); ti = min(12, 1+int(t/.22)) if t < VUEL else None
    if ti: a, b = 'MAR', f'BUSCANDO x{ti:02d}'
    else: a, b = f'NIVEL {niv}', f'AVISOS {av:02d}'
    for x, tx, anc, col in ((8, a, 'l', AMA), (W-8, b, 'r', (255, 255, 255))):
        n = len(tx)*8+10; x0 = x if anc == 'l' else x-n; d.rounded_rectangle((x0, 3, x0+n, 17), 3, fill=TIN); escribe(d, x0+6, 10, tx, F8, col, 'lm')
    im.alpha_composite(c, (0, 14))
def grupos(tx):
    P = [(p.strip('*'), p.startswith('*')) for p in tx.split()]; g = [[]]
    for p in P:
        if g[-1] and (FD.getlength(' '.join(q[0] for q in g[-1]+[p])) > 172 or g[-1][-1][0][-1] in '.:!?,'): g.append([])
        g[-1].append(p)
    return g
COR = {'02': (.16, .475, .59), '03': (.155, .27, .71), '04': (.19, .47, .69), '05': (.28, .69), '08': (.45, .715)}   # dónde cambia el subtítulo, medido en los silencios de la voz
SUB = {k: grupos(v) for k, v in TXT.items()}
def subtitulo(im, t):
    for k in I:
        if not I[k]-.03 <= t < F[k]+.25: continue
        G = SUB[k]; u = min(.999, max(0, (t-I[k])/U[k])); pes = [sum(len(p[0])+(3 if p[0][-1] in '.:!?,' else 1) for p in g) for g in G]; co = COR.get(k) if len(COR.get(k, ()))+1 == len(G) else np.cumsum(pes)[:-1]/sum(pes)
        lim = [0, *co, 1]; i = sum(u >= z for z in lim[1:-1]); fr = (u-lim[i])/(lim[i+1]-lim[i])
        c = capa(200, 34); d = lapiz(c); d.rounded_rectangle((0, 0, 199, 30), 5, fill=TIN); d.rounded_rectangle((2, 2, 197, 28), 4, outline=(255, 255, 255)); an = sum(FD.getlength(p[0]) for p in G[i])+5*(len(G[i])-1); x = 100-an/2; v = fr*len(G[i])*1.3
        for j, (p, h) in enumerate(G[i]):
            if j <= v: d.text((round(x), 15), p, font=FD, fill=AMA if h else (255, 255, 255), anchor='lm')
            x += FD.getlength(p)+5
        pega(im, c, 8, 299, cen=False); return
def boton(d, x0, y0, x1, y1, tx, col, pul=False, f=F8, tin=(255, 255, 255)):
    d.rounded_rectangle((x0, y0+3, x1, y1+3), 4, fill=osc(col, .6)); h = 3 if pul else 0; d.rounded_rectangle((x0, y0+h, x1, y1+h), 4, fill=col); d.line((x0+4, y0+2+h, x1-4, y0+2+h), fill=cla(col)); escribe(d, (x0+x1)//2+1, (y0+y1)//2+h, tx, f, tin)
def cursor(im, t, pts, clics):
    """pts: (momento, x, y) en el lienzo"""
    if t < pts[0][0]: return
    x, y = pts[-1][1:]
    for (a, x0, y0), (b, x1, y1) in zip(pts, pts[1:]):
        if a <= t < b: q = s(a, b, t); x, y = x0+(x1-x0)*q, y0+(y1-y0)*q; break
    c = next((z for z in clics if 0 <= t-z < .3), None)
    if c is not None: r = 3+(t-c)*50; ImageDraw.Draw(im).ellipse((x-r, y-r, x+r, y+r), outline=(255, 255, 255), width=2)
    pega(im, mano(c is not None and t-c < .13), x+3, y+26)
def grito(im, tx, y, t, t0, f=F16, col=AMA, t1=99):
    k = rebote(t0, t0+.3, t)*(1-s(t1-.15, t1, t))
    if k > .02: texto(im, tx, W/2, y-(1-k)*90, f, col, TIN, 2, sombra=(214, 52, 84))
# ================= pantallas =================
URL = 'ultraofertas.mx/canales'
def pag_url(p, d):
    n = int(len(URL)*s(en('03', .27), en('03', .97), T)+.01); w = p.width; escribe(d, w/2, 9, 'ESCRIBE EN TU CELULAR', F8, (46, 110, 120)); d.rounded_rectangle((14, 17, w-15, 57), 5, fill=TIN); d.rounded_rectangle((16, 19, w-17, 55), 4, fill=(255, 255, 255))
    a, b = URL[:n][:15], URL[:n][15:]; d.text((24, 29), a, font=FD, fill=(30, 26, 60), anchor='lm'); d.text((24, 45), b, font=FD, fill=(214, 52, 84), anchor='lm')
    if int(T*5) % 2: x, y = 25+FD.getlength(b or a), 45 if b else 29; d.rectangle((x, y-6, x+1, y+6), fill=ROS)
    boton(d, w//2-40, 63, w//2+40, 82, 'ENTRAR', (238, 110, 48), 0 <= T-IR < .14, F8)
def pag_canal(p, d):
    w = p.width; escribe(d, w/2, 11, '¿DÓNDE TE AVISAMOS?', F8, (46, 110, 120))
    for i, (n, c, ic, t0) in enumerate((('WhatsApp', (38, 178, 84), ico_wa(), WA), ('Telegram', (40, 140, 214), ico_tg(), TG))):
        x = 6+i*91; k = rebote(P2+.3+i*.12, P2+.6+i*.12, T)
        if k <= 0: continue
        y = 24+round((1-k)*70)-(3 if t0-.1 <= T < t0+.75 else 0); act = t0-.1 <= T < t0+.75 or (i == 0 and T > F['04']-.25); d.rounded_rectangle((x, y, x+85, y+56), 5, fill=AMA if act else TIN); d.rounded_rectangle((x+2, y+2, x+83, y+54), 4, fill=c); q = ic.resize((ic.width*3//2, ic.height*3//2), Image.NEAREST); p.alpha_composite(q, (x+43-q.width//2, max(0, y+2))) if y+q.height < p.height else None; d.text((x+43, y+44), n, font=FD, fill=(255, 255, 255), anchor='mm')
def pag_unir(p, d):
    w = p.width; d.rectangle((0, 0, w, 26), fill=(38, 178, 84)); p.alpha_composite(ico_wa(8), (4, 2)); d.text((28, 13), 'UltraOfertas', font=FD, fill=(255, 255, 255), anchor='lm')
    if T < OK: escribe(d, w/2, 37, 'OFERTAS Y CUPONES', F8, (90, 80, 110)); boton(d, 30, 50, w-31, 76, 'UNIRME', (38, 178, 84), 0 <= T-TAP < .13, F16)
    else:
        k = rebote(OK, OK+.3, T); r = 15*k; el(d, w/2, 48, r, r, (38, 178, 84)); d.line((w/2-7*k, 48, w/2-2*k, 48+6*k, w/2+8*k, 48-6*k), fill=(255, 255, 255), width=4) if k > .5 else None; escribe(d, w/2, 77, '¡YA ESTÁS DENTRO!', F8, (30, 120, 66)) if k > .9 else None
def pag_avisos(p, d):
    w = p.width; d.rectangle((0, 0, w, p.height), fill=(232, 246, 244))
    for i in range(6):
        k = rebote(AV+.5+i*.32, AV+.75+i*.32, T); x, y = 4+(i % 3)*61, 3+(i//3)*44
        if k <= 0: d.rounded_rectangle((x+2, y+2, x+56, y+39), 4, outline=(170, 204, 206)); continue
        c = ((255, 214, 224), (255, 230, 190), (206, 240, 226), (222, 220, 250), (255, 240, 180), (232, 220, 250))[i]; nuevo = T-(AV+.5+i*.32) < .45; d.rounded_rectangle((x, y, x+58, y+41), 4, fill=AMA if nuevo else TIN); d.rounded_rectangle((x+2, y+2, x+56, y+39), 3, fill=c); im = cosa(i); p.alpha_composite(im, (x+29-im.width//2, y+1+round((1-k)*8))); escribe(d, x+30, y+33, 'CUPÓN' if i == 4 else 'OFERTA', F8, (200, 40, 70) if i != 4 else (150, 90, 10))
def pag_busca(p, d):
    w = p.width; d.rectangle((0, 0, w, p.height), fill=(30, 34, 80))
    for i, n in enumerate(('TIENDAS', 'PRECIOS', 'CUPONES')):
        y = 6+i*19; k = s(BU+.35+i*.4, BU+1.15+i*.4, T); escribe(d, 6, y+6, n, F8, (190, 220, 250), 'lm'); d.rounded_rectangle((70, y, 162, y+12), 2, fill=(16, 18, 50)); [d.rectangle((73+j*9, y+3, 79+j*9, y+9), fill=(AMA, TUR, ROS)[i]) for j in range(int(10*k))]
        if k >= 1: d.line((168, y+6, 172, y+10, 180, y+2), fill=(90, 230, 130), width=3)
    q = rebote(en('07', .55), en('07', .55)+.3, T)
    if q > 0: c = capa(w, 30); z = lapiz(c); caja(z, 8, 2, w-9, 27, (238, 110, 48)); escribe(z, w/2, 15, 'TE AVISAMOS GRATIS', F8, (255, 255, 255)); p.alpha_composite(c, (0, 61+round((1-min(1, q))*30))) if q > .05 else None
# ================= cuadro =================
def pasos(t):
    """cuánto ha caminado el mundo"""
    x = 60*min(t, VUEL)
    for a in (P1, P2, P3, AV, BU, FIN): x += 120*s(a-.15, a+.55, t)
    return x+90*s(VUEL+.5, P1-.2, t)
def quieto(t, a): return t > a+.55
def cuadro(t):
    global T; T = t; x = pasos(t); im = mundo(x, t); an = (pasos(t+.03)-pasos(t-.03)) > 1.2; ab = hab(t)
    if t < P1:
        if t < VUEL:                                     # el problema
            grito(im, 'DEJA DE', 48, t, -.3, F16, CRE); grito(im, 'BUSCAR', 72, t, -.3, F24); grito(im, 'OFERTAS', 100, t, -.3, F24); grito(im, 'UNA POR UNA', 125, t, -.3, F16, CRE)
            for i, (tx, a, y, c) in enumerate((('¿Y ESTA?', 46, 184, CRE), ('OTRA TIENDA...', 70, 204, (190, 236, 246)), ('AGOTADO', 40, 224, (255, 170, 160)), ('Y OTRA...', 58, 244, CRE), ('¿Y ESTA OTRA?', 66, 264, (190, 236, 246)))):
                k = rebote(.15+i*.38, .4+i*.38, t)
                if k > .1: globo(im, a-(1-k)*120, y, tx.replace('Á', 'A'), c, TIN, 14)
            m = mar(t, ab, 'triste', bi=30, bd=75+14*math.sin(t*6), anda=t*11, lupa=True); pega(im, m, 158, PISO+4)
        else:                                            # ahora ellas la buscan
            grito(im, 'QUE ELLAS', 56, t, VUEL+.1, F16, CRE); grito(im, 'TE BUSQUEN', 80, t, VUEL+.2, F16); grito(im, 'A TI', 108, t, VUEL+.35, F24)
            e = s(VUEL+.3, VUEL+1.3, t); m = mar(t, ab, bi=120 if t > en('02', .5) else 40, bd=140 if t > en('02', .5) else 40, anda=t*11 if an else 0, brillo=VUEL+.5 < t < en('02', .6)); 
            for i, c in enumerate((ROS, AMA, TUR, (150, 120, 230), NAR)): X = -190+i*30+e*(204+i*4-(i > 2)*0); pega(im, ofertin(t+i*.4, c, t*18+i if e < 1 or an else 0), X if i < 4 else 196+(1-e)*60, PISO+4-(round(abs(math.sin(t*9+i))*10) if e >= 1 and not an else 0))
            pega(im, m, 152, PISO+4)
            if t > VUEL+.9: [globo(im, a, 226-round(abs(math.sin(t*5+a))*4), '¡OFERTA!', CRE, TIN, 0) for a in (44,)] if t < P1-.25 else None
    elif t < FIN:
        ven = ((P1, P2, '1', 'PASO 1', 'ENTRA A LA PÁGINA', 'INICIO', pag_url), (P2, P3, '2', 'PASO 2', 'ELIGE TU CANAL', 'ultraofertas.mx', pag_canal), (P3, AV, '3', 'PASO 3', 'TOCA UNIRME', 'CANAL DE OFERTAS', pag_unir), (AV, BU, '!', '¡LISTO!', 'TE LLEGAN SOLITAS', 'TUS AVISOS', pag_avisos), (BU, FIN, '+', 'NOSOTROS', 'BUSCAMOS POR TI', 'A DIARIO', pag_busca))
        fest = OK < t < AV-.1; ba = 165 if fest else 25; bd = 165 if fest else 130 if t < AV else 95 if t < BU else 110+18*math.sin(t*5)
        m = mar(t, ab, bi=ba, bd=bd if not an else 40, cd=30 if AV <= t < BU else 0, anda=t*15 if an else 0, brillo=OK < t < OK+.8 or AV+.5 < t < AV+1.4, cel=AV <= t < BU, mira=1 if t < AV else 1); hop = round(abs(math.sin(t*9))*9) if fest else 0; pega(im, m, 44, PISO+4-hop)
        if t > AV: [pega(im, ofertin(t+i, c, t*15+i if an else 0), 92+i*30, PISO+4-(0 if an else round(abs(math.sin(t*6+i*1.3))*7))) for i, c in enumerate((ROS, AMA, TUR, NAR))]
        else: [pega(im, ofertin(t+i, c, t*15+i if an else 0), 150+i*32, PISO+4-(round(abs(math.sin(t*9+i))*9) if fest else 0)) for i, c in enumerate((ROS, AMA))]
        for a, b, n, l1, l2, ba_, f in ven: 
            if a-.05 <= t < b+.02: ventana(im, t, a, b, ba_, f); letrero(im, t, a, b, n, l1, l2)
        cursor(im, t, [(P1+.5, 200, 230), (F['03']-.35, 186, 222), (IR-.03, 116, 162), (P2, 116, 162), (P2+.3, 150, 236)] if t < P2+.3 else [(P2+.3, 150, 236), (WA-.05, 58, 144), (WA+.45, 58, 144), (TG-.02, 150, 144), (TG+.55, 150, 144), (F['04']-.15, 58, 144), (P3, 58, 144), (P3+.3, 180, 220)] if t < P3+.3 else [(P3+.3, 180, 220), (TAP-.05, 112, 152), (OK+.5, 112, 152), (OK+.9, 260, 260)], (IR, F['04']-.02, TAP))
        if t > OK: confeti(im, OK, t, 60) if t < AV+.3 else None; chispas(im, W/2, 138, OK, t, 50, v=190, dura=1.0, tam=5, cols=(AMA, CRE, (38, 178, 84), ROS))
    else:                                                # un solo botón
        rayos_ = capa(); q = ImageDraw.Draw(rayos_); [q.polygon([(W/2, 168), (W/2+math.cos(a+t*.4)*330, 168+math.sin(a+t*.4)*330), (W/2+math.cos(a+t*.4+.26)*330, 168+math.sin(a+t*.4+.26)*330)], fill=(255, 250, 210, 90)) for a in [i*math.pi/6 for i in range(12)]]; im.alpha_composite(rayos_)
        grito(im, 'SOMOS', 43, t, FIN+.1, F16, CRE); grito(im, 'ULTRAOFERTAS', 63, t, FIN+.2, F16); k = rebote(FIN+.45, FIN+.8, t)
        c = capa(204, 100); d = lapiz(c); pu = 0 <= t-BOT < .16; lat = 0 if t < BOT else round(abs(math.sin((t-BOT)*5))*2); boton(d, 18-lat, 4, 184+lat, 76, 'ÚNETE\nGRATIS', (238, 84, 44), pu, F24); d.rounded_rectangle((5, 84, 197, 99), 4, fill=TIN); escribe(d, 101, 92, URL, F8, AMA)
        if k > .02: pega(im, c, 7, 78+(1-k)*250, cen=False)
        if k > .9: pega(im, ico_wa(12), 34, 216-round(abs(math.sin(t*5))*4)); pega(im, ico_tg(12), 182, 216-round(abs(math.sin(t*5+1))*4))
        hop = round(abs(math.sin(t*8))*5) if t > BOT else 0; pega(im, mar(t, ab, bi=135 if t > BOT else 30, bd=135 if t > BOT else 150+15*math.sin(t*6), anda=t*15 if an else 0, brillo=t > BOT), 108, PISO+6-hop)
        [pega(im, ofertin(t+i*.4, c_, t*15 if an else 0), a, PISO+5-round(abs(math.sin(t*8+i))*(12 if t > BOT else 4))) for i, (a, c_) in enumerate(((26, ROS), (58, AMA), (160, TUR), (192, NAR)))]
        cursor(im, t, [(FIN+.7, 210, 250), (BOT-.05, 160, 128), (99, 160, 128)], (BOT,)); confeti(im, BOT, t, 90, 9); chispas(im, W/2, 116, BOT, t, 60, v=210, dura=1.1, tam=5)
    marcador3(im, t); subtitulo(im, t); return im
def suena(M):
    C = [(60, 64, 67), (65, 69, 72), (57, 60, 64), (67, 71, 74)]; A = [79, None, 76, 79, 81, None, 79, None, 77, 81, None, 84, 81, None, 77, None, 76, None, 81, 79, 76, None, 72, None, 74, None, 79, 83, None, 81, 79, None]
    M.musica(0, VUEL-.05, [(57, 60, 64), (55, 58, 62)], [69, None, 69, 67, None, 64, None, 63], .19, .85); M.musica(VUEL+.1, TAP, C, A, .165, .85); M.musica(OK+.75, FIN-.05, C, A[8:]+A[:8], .165, .9); M.musica(FIN, BOT, C, [72, None, None, 76, None, None, 74, None], .15, .4, False); M.musica(BOT, D-.4, C, [84, None, 83, 79, None, 81, 84, None, 86, None, 84, 81, 77, None, 81, None], .15, 1.15)
    [M.fx(Z.tono(), .15+i*.38, .4, (-1)**i*.3) for i in range(5)]; M.fx(Z.triste(), max(.6, VUEL-.75), .16); M.fx(Z.moneda(), VUEL+.05, .4); [M.fx(Z.salto(), VUEL+.45+i*.17, .24) for i in range(5)]
    for a in (P1, P2, P3, AV, BU, FIN): M.fx(Z.rui(.22, 9, 3)*.7, a-.1, .35); M.fx(Z.ding(), a+.28, .3)
    a, b = en('03', .27), en('03', .97); [M.fx(Z.tecla(), a+(b-a)*(i+.5)/len(URL), .2, .2) for i in range(len(URL))]
    for a in (IR, F['04']-.02, TAP, BOT): M.fx(Z.tecla(), a, .9); M.fx(Z.golpe()[:3000]*.5, a, .3)
    [M.fx(Z.tono(), a, .35) for a in (WA, TG)]; M.fx(Z.fanfarria(), OK+.03, .36); [M.fx(Z.moneda(), AV+.5+i*.32, .3, (-1)**i*.35) for i in range(6)]; [M.fx(Z.ding(), BU+1.15+i*.4, .3) for i in range(3)]; M.fx(Z.golpe(), en('07', .55)+.1, .4); M.fx(Z.fanfarria(), BOT+.05, .34)

if SAL.endswith('.png'):
    ts = [float(a) for a in sys.argv[2].split(',')] if len(sys.argv) > 2 else np.linspace(.5, D-.4, 16); n = len(ts); co = min(8, n); hoja = Image.new('RGB', (co*W, -(-n//co)*H))
    for i, a in enumerate(ts): hoja.paste(cuadro(a).convert('RGB'), (i % co*W, i//co*H))
    hoja.resize((hoja.width*(2 if n < 5 else 1), hoja.height*(2 if n < 5 else 1)), Image.NEAREST).save(SAL); print('D', D, {k: (round(I[k], 2), round(F[k], 2)) for k in I})
else:
    N = int(D*FPS); M = Z.Mezcla(D); suena(M); [M.voz(f'/tmp/v703-{k}.wav', I[k]) for k in I if os.path.exists(f'/tmp/v703-{k}.wav')]; M.guarda('/tmp/v703.m4a')
    p = subprocess.Popen(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'rawvideo', '-pix_fmt', 'rgb24', '-s', f'{W}x{H}', '-r', str(FPS), '-i', '-', '-i', '/tmp/v703.m4a', '-vf', 'scale=1080:1920:flags=neighbor,format=yuv420p', '-c:v', 'libx264', '-preset', 'medium', '-crf', '17', '-c:a', 'copy', '-movflags', '+faststart', '-t', str(D), SAL], stdin=subprocess.PIPE)
    for i in range(N): p.stdin.write(cuadro(i/FPS).convert('RGB').tobytes())
    p.stdin.close(); sys.exit(p.wait())
