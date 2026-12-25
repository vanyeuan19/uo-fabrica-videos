"""Videos de píxeles 701a (únete a los canales) y 701b (cartas y videojuegos).
video701.py a|b salida.mp4      ·      video701.py a|b hoja.png t1,t2,…"""
import sys, json, wave, subprocess
from escenario import *
import sonido8 as Z
CUAL, SAL = sys.argv[1], sys.argv[2]; VO = AQ+'/../voces/701'; R7 = json.load(open(AQ+'/../reparto701.json'))['personajes']
C7 = json.load(open(AQ+'/../repartocierre.json'))['personajes']; TXT = {k: v for p in R7.values() for k, v in p['frases'].items()}; QUIEN = {k: p for p, d in R7.items() for k in d['frases']}; TXT.update({k: v for p in C7.values() for k, v in p['frases'].items()}); QUIEN.update({k: p for p, d in C7.items() for k in d['frases']})
TXT.update({'05': 'Bien fácil: entra a ultraofertas.mx /canales', '06': 'Y toca WhatsApp, o Telegram. El que más uses.', '12': '¡A ver si le gana a mi ajolote de fuego!', '15': 'Aquí siempre hay una pila cargada. ¡Toma!', '17': '¡Otra vez me ganaste! ¿Revancha?'})
REC = {'06': (0, 3.7), '12': (1.42, 9), '15': (1.8, 9), '17': (1.38, 9)}   # pedazo de la toma que se usa (para que dure menos)
LIN = {'a': (('01', .45), ('02', 1.0), ('03', .8), ('04', .25), ('05', .5), ('06', .6), ('07', 1.5), ('l11', 2.0), ('l21', .12)), 'b': (('11', 1.3), ('12', .65), ('13', 1.0), ('14', 1.1), ('15', .4), ('16', 1.2), ('l31', 1.75), ('c32', .12), ('18', 1.5), ('c12', 1.3), ('c22', .12))}[CUAL]
I, U, ENV = {}, {}, {}; t = 0
for k, g in LIN:
    p0 = f'{VO}/{k}.wav' if k[0] in '01' else f'{AQ}/../voces/cierre/{k}.wav'; p = f'/tmp/v701-{k}.wav'
    if os.path.exists(p0):       # sin silencios en las orillas y un pelín más ágil
        subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', p0, '-af', f'atrim={REC.get(k, (0, 9))[0]}:{REC.get(k, (0, 9))[1]},asetpts=N/SR/TB,'+'silenceremove=stop_periods=-1:stop_duration=0.2:stop_threshold=-38dB,silenceremove=start_periods=1:start_threshold=-42dB:start_silence=0.03,areverse,silenceremove=start_periods=1:start_threshold=-42dB:start_silence=0.06,areverse,atempo=1.08', '-c:a', 'pcm_s16le', p], check=True)
        w = wave.open(p); sr = w.getframerate(); a = np.frombuffer(w.readframes(w.getnframes()), np.int16).astype(float).reshape(-1, w.getnchannels())[:, 0]; U[k] = len(a)/sr; h = sr//FPS; e = np.array([np.sqrt(np.mean(a[i:i+h]**2)) for i in range(0, len(a)-h, h)]); ENV[k] = np.clip(e/np.percentile(e, 92), 0, 1)
    else: U[k] = .5+len(TXT[k])*.062; ENV[k] = abs(np.sin(np.arange(int(U[k]*FPS))*.7))
    t += g; I[k] = t; t += U[k]
D = round(t+1.4, 2); F = {k: I[k]+U[k] for k in I}
def hab(q, t):
    for k in I:
        i = int((t-I[k])*FPS)
        if QUIEN[k] == q and 0 <= i < len(ENV[k]): return float(ENV[k][min(len(ENV[k])-1, i//2*2)]) if ENV[k][i] > .12 else 0
    return 0
def dice(im, t, y=262):
    for k in I:
        if I[k]-.05 <= t < F[k]+.22:
            q = QUIEN[k]; a = hab(q, t); c = retrato(luz(t, a, animo='triste' if k in ('02', '14') else 'bien', bi=0, bd=0), 46) if q == 'luz' else retrato(chema(t, a, bi=0, bd=0), 50); dialogo(im, 'LUZ' if q == 'luz' else 'ABUELO', TXT[k], (t-I[k])/U[k]*1.12, c, t, y)
def corte(im, t, *cs):
    for c in cs: bloques(im, 1-abs(t-c)/.28 if abs(t-c) < .28 else 0)
def titulo(im, txt, y, t, t0, f=F16, col=AMA):
    k = rebote(t0, t0+.35, t)
    if k > 0: texto(im, txt, W/2, y-(1-k)*60, f, col, TIN, 2, sombra=ROJ)
def acerca(im, cx, cy): x, y = int(min(W/2, max(0, cx-W/4))), int(min(H/2, max(0, cy-H/4))); return im.crop((x, y, x+W//2, y+H//2)).resize((W, H), Image.NEAREST)

def cierre(t, t0, a, b, abuelo=False):
    """final de todos los videos: qué somos (frase a) y la invitación (frase b). Lo dice Luz o el abuelo."""
    im = calle(300+t*6, t)
    c = chema(t, hab('chema', t), bi=155 if t >= I[b] else 25, bd=155 if t >= I[b] else 95+20*math.sin(t*5), cd=30, mira=-1 if t < I[b] else 1) if abuelo else chema(t, 0, bi=155 if t >= I[b] else 15, bd=155 if t >= I[b] else 15, mira=-1)
    l = luz(t, 0 if abuelo else hab('luz', t), bi=150 if t >= I[b] else 25, bd=150 if t >= I[b] else (20 if abuelo else 100+20*math.sin(t*5)), mira=1)
    pega(im, c, 150, SUELO+16-(round(abs(math.sin(t*7+1))*8) if t >= I[b] else 0)); pega(im, l, 76, SUELO+16-(round(abs(math.sin(t*7))*12) if t >= I[b] else 0)); pega(im, robot(t), 24, SUELO+14) if not abuelo else None
    q = capa(); d = lapiz(q); caja(d, 8, 268, 207, 316, (38, 30, 78)); d.text((109, 281), 'ultraofertas.mx', font=F8, fill=(255, 255, 255), anchor='mm'); d.text((109, 299), '/canales', font=F16, fill=AMA, anchor='mm'); im.alpha_composite(q) if t > t0+.35 else None
    if t < I[b]-.05:
        titulo(im, 'SOMOS', 34, t, t0+.1, F16, CRE); titulo(im, 'ULTRAOFERTAS', 56, t, t0+.2, F16)
        k = rebote(t0+.6, t0+.9, t); texto(im, {'11': 'BUSCAMOS OFERTAS\nY TE AVISAMOS GRATIS', '12': 'LA COMUNIDAD QUE COMPARTE\nOFERTAS Y CUPONES', '13': 'OFERTAS TODOS LOS DÍAS\nY GRATIS'}[a[1:]], W/2, 96+(1-k)*60, F8, (255, 255, 255), TIN, 2) if k > .1 else None
    else:
        confeti(im, I[b]-.05, t+.6); titulo(im, '¡ÚNETE\nGRATIS!', 48, t, I[b]-.05, F24); pega(im, ico_wa(13), 78, 120-round(abs(math.sin(t*5))*4)); pega(im, ico_tg(13), 140, 120-round(abs(math.sin(t*5+1))*4))
    return im

# ================= A · ÚNETE A LOS CANALES =================
if CUAL == 'a':
    CIE = F['01']+.35; TEL = I['05']-.35; PAG = I['06']-.45; TAP = F['06']+.25; CAL = TAP+1.05; GAN = F['07']+.15; FIN = I['l11']-.4; PING = I['03']-.55
    def pantalla(t):
        def di(p, d):
            url = 'ultraofertas.mx/canales'; n = int(len(url)*s(I['05']+U['05']*.30, I['05']+U['05']*.95, t)+.01); w = p.width
            if t < PAG:
                d.rectangle((0, 0, w, 40), fill=(226, 230, 244)); d.rounded_rectangle((5, 14, w-6, 32), 4, fill=(255, 255, 255)); d.rectangle((5, 14, w-6, 32), outline=TUR)
                a, b = url[:n][:16], url[:n][16:]; q = capa(260, 14); z = lapiz(q); z.text((2, 7), url[:n], font=F8, fill=(40, 36, 76), anchor='lm'); wd = F8.getlength(url[:n]); of = max(0, wd-(w-22)); p.alpha_composite(q.crop((int(of), 0, int(of)+w-16, 14)), (8, 16))
                if int(t*5) % 2: x = 10+min(wd, w-22); d.rectangle((x, 18, x+1, 28), fill=TUR)
                for i in range(3): d.rounded_rectangle((14, 58+i*42, w-15, 90+i*42), 4, fill=(232, 236, 246)); d.rectangle((22, 66+i*42, 50+i*42*0+22, 70+i*42), fill=(208, 214, 232)); d.rectangle((22, 76+i*42, w-34, 79+i*42), fill=(218, 224, 238))
                d.rectangle((0, 164, w, p.height), fill=(208, 212, 228))      # teclado
                for j in range(3):
                    for i in range(9-j): x = 5+j*6+i*12.6; d.rounded_rectangle((x, 170+j*13, x+10, 180+j*13), 1, fill=(255, 255, 255) if (i*3+j*5) % 11 != n % 11 or n == 0 or t > F['05'] else TUR)
                return
            k = s(PAG, PAG+.3, t); p.alpha_composite(cielo([(24, 34, 84), (20, 96, 122)], w, p.height)); d.text((w/2+1, 18), 'CANALES', font=F16, fill=AMA, anchor='mm') if w >= 112 else None; d.text((w/2+1, 36), '100% GRATIS', font=F8, fill=(255, 255, 255), anchor='mm')
            for i, (nm, c, ic) in enumerate((('WhatsApp', (44, 186, 88), ico_wa()), ('Telegram', (44, 148, 222), ico_tg()))):
                y = 58+i*58; v = rebote(I['06']+i*.5-.2, I['06']+i*.5+.15, t); pul = (i == 0 and TAP <= t < TAP+.14); sel = i == 0 and t > TAP-.5
                if v <= 0: continue
                x0 = 6+(1-v)*w; d.rounded_rectangle((x0, y+3, x0+w-13, y+46), 5, fill=osc(c, .6)); d.rounded_rectangle((x0, y+(3 if pul else 0), x0+w-13, y+(44 if pul else 41)), 5, fill=c); 
                if sel: d.rounded_rectangle((x0, y+(3 if pul else 0), x0+w-13, y+(44 if pul else 41)), 5, outline=(255, 255, 255))
                p.alpha_composite(ic, (max(0, int(min(w-30, x0+2))), y+8)) if x0+5 < w-26 else None; d.text((x0+29, y+13), 'UNIRME EN', font=F8, fill=(255, 255, 255), anchor='lm'); d.text((x0+28, y+28), nm, font=FD, fill=(255, 255, 255), anchor='lm')
        return telefono(di, 138, 238)
    def cuadro(t):
        if t < I['05']-.35:                                  # calle: la ve, se agota, llega el abuelo
            x = 40*(1-s(0, .75, t)); im = calle(x, t); c = s(CIE, CIE+.16, t); vitrina(im, 152-x*.0+x*1.4, t, c, True, 'OFERTA' if t < CIE else 'CERRADO')
            if t >= CIE+.14:
                q = capa(140, 60); k = 1-s(CIE+.12, CIE+.24, t); d = ImageDraw.Draw(q); d.rectangle((6, 14, 133, 44), fill=ROJ); d.rectangle((8, 16, 131, 42), outline=CRE); texto(q, 'AGOTADO', 70, 30, F16, CRE, osc(ROJ, .5)); pega(im, q, 146, 172-k*150)
            lx = -20+88*s(0, .75, t); tr = t >= CIE+.2 and t < I['03']+.9
            if t < .75: l = luz(t, 0, 'bien', bi=60, bd=60, anda=t*17); lx = lx
            elif t < CIE: j = abs(math.sin(t*8)); l = luz(t, hab('luz', t), 'bien', bi=135, bd=120, brillo=True)
            elif t < I['03']+.9: l = luz(t, hab('luz', t), 'triste', bi=150 if t < F['02'] else 20, bd=150 if t < F['02'] else 20, mira=1)
            else: l = luz(t, hab('luz', t), 'bien', bi=15, bd=60 if t > I['04'] else 20, mira=-1)
            y = SUELO+6-(round(abs(math.sin(t*9))*9) if .75 <= t < CIE else 0)
            if t > I['03']-.8:                                # entra el abuelo con el robot y el celular
                e = s(I['03']-.8, I['03']+.1, t); ax = -46+82*e; ab = hab('chema', t); sube = s(I['03']+U['03']*.55, I['03']+U['03']*.75, t)
                a = chema(t, ab, bi=35, ci=60, bd=30+115*sube, cd=10, anda=t*13 if e < 1 else 0, mira=1); lx += 26*s(I['03']-.6, I['03']+.1, t); pega(im, a, ax, SUELO+8); pega(im, robot(t), ax-14, SUELO-18) 
                hx, hy = ax+a.manos[1][0], SUELO+8-6+a.manos[1][1]; q = ImageDraw.Draw(im); q.rounded_rectangle((hx-5, hy-14, hx+5, hy+4), 2, fill=TIN); q.rectangle((hx-3, hy-12, hx+3, hy+1), fill=(120, 250, 200) if sube > .5 or int(t*8) % 2 else (70, 120, 160))
                if PING-.0 <= t < I['03']+.5 or sube >= 1 and t < I['04']: globo(im, min(hx+34, 100), hy-20, '¡AVISO!', AMA, TIN, -20)
            pega(im, l, lx, y)
            if I['04'] <= t: texto(im, '?', lx+20, y-86-round(abs(math.sin(t*6))*4), F16, AMA)
            if CIE+.16 <= t < I['03']-.4:                    # nubecita encima
                q = capa(60, 60); d = ImageDraw.Draw(q); [el(d, a, b, r, r-2, (120, 124, 160)) for a, b, r in ((18, 14, 9), (30, 11, 11), (42, 15, 8))]; q = contorno(q); d = ImageDraw.Draw(q); [d.line((14+i*6, 26+(t*70+i*13) % 26, 13+i*6, 30+(t*70+i*13) % 26), fill=(110, 200, 250)) for i in range(6)]; pega(im, q, lx, y-58)
            chispas(im, 152, SUELO-34, CIE+.15, t, 18, ((200, 200, 220), CRE), 90, 4, .5, 4); im = tiembla(im, round(5*(1-s(CIE+.15, CIE+.5, t))) if t > CIE+.13 else 0, t)
            if t < CIE: titulo(im, '¿SIEMPRE\nLLEGAS TARDE?', 40, t, .1)
            if CIE+1.0 < t < F['02'] : im = acerca(im, lx+14, 206); 
            dice(im, t)
        elif t < CAL:                                       # el teléfono
            im = Image.new('RGBA', (W, H)); rayos(im, W/2, 150, t, (44, 34, 96), (56, 46, 116)); g = random.Random(4)
            for i in range(26): x, yy = g.uniform(0, W), (g.uniform(0, H)-t*g.uniform(8, 22)) % H; q = ImageDraw.Draw(im); z = g.choice((1, 2, 3)); q.rectangle((x, yy, x+z, yy+z), fill=g.choice(((90, 76, 160), TUR, (120, 100, 190))))
            sube = rebote(TEL+.25, TEL+.75, t); T = pantalla(t); top = 20 if t > I['05'] else 20; pega(im, T, W/2, 258+(1-sube)*260+math.sin(t*2)*1.5)
            if t > I['06']+.3:
                e = s(I['06']+.3, I['06']+U['06']*.45, t); e2 = s(I['06']+U['06']*.45, I['06']+U['06']*.62, t); e3 = s(I['06']+U['06']*.75, TAP-.1, t); mx = 190+(130-190)*e; my = 300+(126-300)*e+58*e2-58*e3; clic = abs(t-TAP) < .12; pega(im, mano(clic), mx, my+14)
            if t > TAP+.1:
                k = rebote(TAP+.12, TAP+.42, t); q = capa(120, 100); d = ImageDraw.Draw(q); d.rounded_rectangle((30, 6, 90, 62), 10, fill=(58, 200, 98)); d.line((43, 36, 55, 48, 78, 22), fill=(255, 255, 255), width=9); pega(im, contorno(q, TIN, 2), W/2, 170+50, max(.05, k)); texto(im, '¡LISTO!', W/2, 214, F24, AMA, TIN, 2, sombra=ROJ) if k > .8 else None; chispas(im, W/2, 160, TAP+.15, t, 40, v=230, dura=.9, tam=4)
            pega(im, luz(t, hab('luz', t), bi=20, bd=20, mira=1), 30, 372) if False else None
            if t < TAP+.1: dice(im, t, 272)
        elif t < FIN:                                       # suena su celular y ahora sí la alcanza
            c = CAL; x = 40+260*s(c+.55, GAN-.1, t); im = calle(x, t); v = 152+260*(1-s(c+.55, GAN-.1, t))+0; vitrina(im, v, t, .45*s(c+1.0, GAN-.1, t) if t < GAN else .45, t < GAN, 'OFERTA')
            corre = c+.55 < t < GAN-.1; l = luz(t, hab('luz', t), 'bien', bi=60 if corre else 172 if t > GAN else 20, bd=70 if corre else 172 if t > GAN else 95, cd=40 if t < c+.55 else 0, anda=t*22 if corre else 0, brillo=t > GAN); lx = 60+20*s(c+.55, GAN, t); y = SUELO+6-(round(abs(math.sin(t*10))*7) if t > GAN else 0); pega(im, l, lx, y)
            if not corre and t < GAN: hx, hy = lx+l.manos[1][0], y-6+l.manos[1][1]; q = ImageDraw.Draw(im); q.rounded_rectangle((hx-4, hy-13, hx+4, hy+2), 2, fill=TIN); q.rectangle((hx-2, hy-11, hx+2, hy-1), fill=(120, 250, 200)); globo(im, lx+36, y-66, '¡AVISO!', AMA, TIN, -10)
            if corre:
                q = ImageDraw.Draw(im); [q.line((lx-24-i*7-(t*300 % 14), y-14-i*13, lx-40-i*9-(t*300 % 14), y-14-i*13), fill=CRE) for i in range(4)]; chispas(im, lx-12, y-3, math.floor(t*6)/6, t, 5, ((190, 160, 200),), 30, int(t*6), .3, 3)
            if t > GAN:
                q = capa(); rr = 34; d = ImageDraw.Draw(q); [d.polygon([(lx, y-112), (lx+math.cos(a+t)*70, y-112+math.sin(a+t)*70), (lx+math.cos(a+t+.25)*70, y-112+math.sin(a+t+.25)*70)], fill=(255, 226, 120, 150)) for a in [i*math.pi/4 for i in range(8)]]; im.alpha_composite(q); pega(im, robot(t), lx, y-78); titulo(im, '¡LA ALCANCÉ!', 40, t, GAN+.05); chispas(im, lx, y-110, GAN, t, 30, v=110, dura=1.0, tam=4)
            dice(im, t) if t < GAN+.1 else None
        else:                                               # cierre
            im = cierre(t, FIN, 'l11', 'l21')
        corte(im, t, TEL+.0, CAL, FIN); return im
    def suena(M):
        C = [(60, 64, 67), (57, 60, 64), (65, 69, 72), (67, 71, 74)]; A_ = [76, None, 79, 84, None, 83, 79, None, 76, None, 72, 76, None, 74, 72, None, 77, None, 81, 84, None, 81, 77, None, 79, None, 83, 86, 88, 86, 83, None]
        M.musica(0, CIE, C, A_, .17); M.musica(CIE+1.0, I['03']-.9, [(57, 60, 64), (53, 57, 60)], [69, None, None, 67, None, None, 64, None], .26, .7, False); M.musica(I['03']-.8, TEL, C, [None, 72, None, 76, None, 74, None, 71], .2, .8); M.musica(TEL, TAP, C, [76, 79, 76, 79, 77, 81, 77, 81], .18, .8); M.musica(CAL, GAN, [(57, 60, 64), (65, 69, 72)], [81, 81, 84, 81, 88, 86, 84, 83], .125, 1.1); M.musica(FIN, D-.35, C, A_, .15, 1.15)
        [M.fx(Z.paso(), i*.18, .5) for i in range(4)]; [M.fx(Z.salto(), .78+i*.35, .22) for i in range(int((CIE-.8)/.35))]; M.fx(Z.rui(.16, 4, 8), CIE, .5); M.fx(Z.golpe(), CIE+.15, .9); M.fx(Z.triste(), CIE+.42, .30); M.fx(Z.ding(), PING, .5); M.fx(Z.ding(), I['03']+U['03']*.7, .4); M.fx(Z.salto(), I['04']-.05, .25)
        a, b = I['05']+U['05']*.30, I['05']+U['05']*.95; [M.fx(Z.tecla(), a+(b-a)*(i+.5)/23, .22, .2) for i in range(23)]; M.fx(Z.moneda(), PAG, .3); [M.fx(Z.tono(), I['06']+i*.5, .4) for i in range(2)]; M.fx(Z.tecla(), TAP, .9); M.fx(Z.fanfarria(), TAP+.14, .34); [M.fx(Z.ding(), CAL+.2+i*.4, .5) for i in range(1)]; M.fx(Z.fanfarria(), GAN, .38); M.fx(Z.moneda(), FIN+.3, .4); M.fx(Z.fanfarria(), I['l21']-.08, .25)

# ================= B · CARTAS Y VIDEOJUEGOS =================
else:
    ABR = .75; SALE = I['11']-.05; AJO = I['12']-.45; VS = F['12']+.1; ATQ = F['13']+.05; MUE = I['14']-.45; CAS = I['15']-.3; METE = I['16']-.75; GOL = F['16']+.2; GANA = I['l31']-.5; PRO = I['c32']+U['c32']*.12; ELI = I['18']-.4; FIN = I['c12']-.4
    def pelea(t, congela=False, va=8, vc=8, carga=0, golpe=0, dano_a=False, feliz=False, fuera=0):
        im = arena(t); y = 222; cx = 50+golpe*70*(1 if golpe > 0 else 0); pega(im, colibri(t, carga, feliz=feliz), cx, y-4-golpe*18); a = ajolote(t, 0, dano_a); pega(im, a, 164+fuera*70, y+2-fuera*90*math.sin(min(1, fuera)*2.2), ang=-fuera*300 if fuera else 0); marcador(im, 8, 62, 'COLIBRÍ', vc, TUR); marcador(im, 116, 62, 'AJOLOTE', va, NAR); return im
    def producto(t, t0):
        im = Image.new('RGBA', (W, H)); rayos(im, W/2, 150, t, (20, 92, 112), (28, 118, 132), 12, .4); k = rebote(t0+.05, t0+.35, t); c = cargador(t, 2); pega(im, c.resize((c.width*2, c.height*2), Image.NEAREST), W/2, 196+(1-k)*200+math.sin(t*3)*2)
        for i in range(2): pega(im, pila(True), 72+i*72, 122-abs(math.sin(t*4+i))*7) if k > .9 else None
        titulo(im, 'CARGADOR\nDOBLE', 52, t, t0, F24); texto(im, 'PARA CONTROL DE XBOX', W/2, 216, F8, (255, 255, 255), TIN, 2) if t > t0+.3 else None
        k = rebote(t0+.6, t0+.9, t); q = capa(); d = lapiz(q); caja(d, 14, 236, 201, 300, CRE); escribe(d, 108, 249, 'CÓDIGO', F8, TIN); d.text((109, 267), 'ULTRA-X86Q', font=F16, fill=(200, 40, 60), anchor='mm'); d.text((109, 287), 'en ultraofertas.mx', font=F8, fill=TIN, anchor='mm')
        if k > .6: im.alpha_composite(q)
        chispas(im, W/2, 150, t0+.1, t, 40, (VER, AMA, CRE), 170, 6, .9, 4); return im
    def cuadro(t):
        if t < AJO:                                         # se abre el sobre
            im = Image.new('RGBA', (W, H)); rayos(im, W/2, 140, t, (52, 34, 112), (68, 48, 140), 12, .4); g = random.Random(6)
            for i in range(20): x, yy = g.uniform(0, W), (g.uniform(0, H)-t*g.uniform(8, 26)) % H; ImageDraw.Draw(im).rectangle((x, yy, x+2, yy+2), fill=g.choice((AMA, TUR, (110, 90, 190))))
            if t > ABR: q = capa(); d = ImageDraw.Draw(q); k = s(ABR, ABR+.4, t); [d.polygon([(W/2, 120), (W/2+math.cos(a+t)*200*k, 120+math.sin(a+t)*200*k), (W/2+math.cos(a+t+.22)*200*k, 120+math.sin(a+t+.22)*200*k)], fill=(255, 220, 110, 170)) for a in [i*math.pi/5 for i in range(10)]]; im.alpha_composite(q)
            z = 3 if t < ABR else 0; baj = 150*s(SALE-.25, SALE+.2, t); sube = rebote(SALE-.45, SALE, t)
            if t > SALE-.45:
                gi = min(1, max(0, (t-SALE+.35)/.35)); an = abs(math.cos(gi*math.pi)); c = dorso(66, 92) if gi < .5 else carta('c', t, dorada=True); c = c.resize((max(2, round(c.width*1.0*an)), c.height), Image.NEAREST); c = c.resize((c.width*2, c.height*2), Image.NEAREST); pega(im, c, W/2, 262-(1-sube)*-60-round(math.sin(t*3)*3)) 
            if baj < 149: pega(im, sobre(t, rebote(ABR, ABR+.3, t) if t > ABR else 0).resize((240, 255), Image.NEAREST), W/2+(math.sin(t*50)*z), 292+baj*1.6)
            chispas(im, W/2, 90, ABR, t, 40, v=140, dura=1.0, tam=4); chispas(im, W/2, 160, SALE, t, 50, (AMA, CRE), 170, 9, 1.0, 5)
            if t < ABR+.35: titulo(im, '¿QUÉ TE\nVA A SALIR?', 48, t, .05)
            elif t > SALE: titulo(im, '¡DORADA!', 48, t, SALE+.05, F24)
            dice(im, t, 276)
        elif t < VS:                                        # el abuelo saca la suya
            im = Image.new('RGBA', (W, H)); rayos(im, W/2, 150, t, (128, 34, 60), (156, 48, 66), 12, -.5); k = rebote(AJO+.15, AJO+.5, t); c = carta('a', t); c = c.resize((c.width*2, c.height*2), Image.NEAREST); im2 = im; pega(im, c, W/2+(1-k)*200, 262-round(math.sin(t*3)*3), ang=(1-k)*-40)
            for i in range(26): q = random.Random(i); x = q.uniform(0, W); yy = H-(t*q.uniform(50, 110)+q.uniform(0, H)) % H; r = q.choice((2, 3, 4)); ImageDraw.Draw(im).rectangle((x, yy, x+r, yy+r), fill=q.choice((AMA, NAR, ROJ)))
            titulo(im, '¡DE FUEGO!', 48, t, I['12']+.2, F16, AMA); dice(im, t, 276)
        elif t < CAS-.0 and t < MUE:                         # duelo
            im = pelea(t, carga=s(I['13'], F['13'], t)*1.5 if t > I['13'] else 0); k = t-VS
            if k < .9:                                      # presentación diagonal
                q = capa(); d = ImageDraw.Draw(q); e = 1-s(.6, .9, k); a = W*(1-s(0, .2, k)) if k < .2 else 0; d.polygon([(0-a-(1-e)*W, 0), (W-a-(1-e)*W, 0), (W-a-(1-e)*W, 150), (0-a-(1-e)*W, 234)], fill=TUR); d.polygon([(a+(1-e)*W, 240), (W+a+(1-e)*W, 156), (W+a+(1-e)*W, H), (a+(1-e)*W, H)], fill=(230, 80, 70)); im.alpha_composite(q); m = colibri(t); pega(im, m, 90-a-(1-e)*W, 180, 2); m = ajolote(t); pega(im, m, 130+a+(1-e)*W, 356, 2); 
                if e > .5: texto(im, 'VS', W/2, 194, F24, CRE, TIN, 3, sombra=ROJ)
            elif t > ATQ-.0: im = tiembla(im, 1, t); 
            if t > I['13'] and t < ATQ+.4: texto(im, '¡RAYO TOTAL!', W/2, 118, F16, AMA if int(t*10) % 2 else CRE, TIN, 2)
            dice(im, t, 262)
        elif t < CAS:                                       # se muere el control
            T = pelea(MUE, carga=1.2).crop((0, 60, W, 193)); q = capa(W, 133); d = ImageDraw.Draw(q); d.rectangle((0, 0, W, 133), fill=(10, 10, 30, 170)); T = T.copy(); T.alpha_composite(q); texto(T, 'SIN PILA', W/2, 64, F24, ROJ if int(t*4) % 2 else CRE, TIN, 2); im = sala(t, T); dice_y = 262
            c = control(t, .08); sal = 0; l = luz(t, hab('luz', t), 'triste', bi=60, bd=60, ci=60, cd=60, cosa=None); y = 262
            if t < I['14']+.0: 
                im = Image.new('RGBA', (W, H)); rayos(im, W/2, 160, t, (70, 24, 60), (92, 30, 70)); k = rebote(MUE, MUE+.2, t); c = c.resize((c.width*2, c.height*2), Image.NEAREST); pega(im, c, W/2+math.sin(t*40)*2, 230); texto(im, '¡PIP PIP!', W/2, 86, F16, ROJ if int(t*8) % 2 else CRE, TIN, 2)
            else:
                pega(im, chema(t, 0, bd=10), 166, 258); pega(im, l, 66, y); hy = y-30; pega(im, c.resize((46, 31), Image.NEAREST), 66, y-24); globo(im, 66, y-84, '¡PIP!', ROJ, (255, 255, 255)) if int(t*3) % 2 else None; dice(im, t, 268)
        elif t < GOL-F['16']+I['16']-.35:                    # la base con pilas cargadas
            T = pelea(MUE, carga=1.2).crop((0, 60, W, 193)); im = sala(t, T); e = s(CAS, CAS+.5, t); da = s(I['15']+U['15']*.72, I['15']+U['15']*.95, t); l = luz(t, hab('luz', t), 'bien', bi=60, bd=60+40*da, ci=60, cd=60-40*da, mira=1); ch = chema(t, hab('chema', t), bi=20+75*da, bd=70, ci=0, cd=30, mira=-1); pega(im, ch, 156, 260); pega(im, l, 56, 262)
            d = ImageDraw.Draw(im); caja(d, 170, 224, 214, 262, (172, 104, 66)); pega(im, cargador(t, 2 if da < .1 else 1).resize((46, 22), Image.NEAREST), 191, 226); pega(im, control(t, .08 if t < METE else 1).resize((46, 31), Image.NEAREST), 56, 238)
            if .05 < da < 1: px = 180+(66-180)*da; pega(im, pila(True, t), px, 190-math.sin(da*math.pi)*50+da*36)
            if t < I['15']+U['15']*.72 and t > I['15']-.05:   # acercamiento al cargador
                q = capa(116, 84); d = lapiz(q); d.rounded_rectangle((2, 2, 113, 81), 6, fill=CRE); d.rounded_rectangle((5, 5, 110, 78), 4, fill=(40, 150, 154)); pega(q, cargador(t, 2), 58, 66); k = rebote(I['15']-.05, I['15']+.2, t); pega(im, contorno(q), 100, 152+(1-k)*-150); texto(im, 'CARGADOR DOBLE', 100, 82+(1-k)*-150, F8, AMA)
            if t >= METE:                                   # clic: entra la pila
                im = Image.new('RGBA', (W, H)); rayos(im, W/2, 160, t, (22, 96, 112), (30, 126, 136)); k = s(METE, METE+.2, t); c = control(t, 1 if k == 1 else .08); c = c.resize((c.width*2, c.height*2), Image.NEAREST); pega(im, c, W/2, 230+(3 if .2 < t-METE < .3 else 0)); 
                if k < 1: p = pila(); pega(im, p.resize((p.width*2, p.height*2), Image.NEAREST), W/2, 40+110*k)
                else: texto(im, '¡CLIC!', W/2, 84, F24, AMA, TIN, 2, sombra=ROJ); chispas(im, W/2, 150, METE+.2, t, 40, (VER, AMA, CRE), 150, 3, .8, 4)
            else: dice(im, t, 268)
        elif t < GANA:                                      # rayo total
            c0 = I['16']; im = pelea(t, carga=1+2*s(c0, GOL, t), va=8 if t < GOL+.1 else 0, dano_a=t > GOL+.05, fuera=s(GOL+.15, GOL+1.0, t)*1.0, golpe=0, feliz=t > GOL+.9); 
            if t < GOL: q = capa(); ImageDraw.Draw(q).rectangle((0, 0, W, H), fill=(20, 10, 60, int(130*s(c0, GOL, t)))); im.alpha_composite(q); pega(im, colibri(t, 2), 50, 218)
            if GOL <= t < GOL+.45:
                d = ImageDraw.Draw(im); g = random.Random(int(t*30))
                for w, c in ((11, AMA), (5, (255, 255, 255))):
                    g = random.Random(int(t*30)); p = [(64, 190)]+[(64+i*17, 190+g.randint(-16, 16)) for i in range(1, 6)]+[(166, 196)]; d.line(p, fill=c, width=w); p = [(166, 0)]+[(166+g.randint(-14, 14), i*40) for i in range(1, 5)]+[(166, 196)]; d.line(p, fill=c, width=w)
                if t < GOL+.1 or .2 < t-GOL < .26: im = Image.new('RGBA', (W, H), (255, 250, 210, 255))
                im = tiembla(im, 6, t)
            chispas(im, 166, 196, GOL+.05, t, 60, (AMA, NAR, ROJ, CRE), 190, 8, 1.1, 6); 
            if t < GOL: dice(im, t, 262)
            else: titulo(im, '¡GANA\nCOLIBRÍ!', 120, t, GOL+.55)
        elif PRO <= t < ELI:                                # qué es: el cargador, para qué sirve y el código
            im = producto(t, PRO)
        elif t < ELI:                                       # festejo y «¿de dónde salió esa pila?»
            T = pelea(t, va=0, fuera=1.6, feliz=True).crop((0, 60, W, 193)); texto(T, '¡GANASTE!', W/2, 60, F16, AMA, TIN, 2); im = sala(t, T); q = s(GANA, GANA+.3, t); rev = t > I['l31']-.1; pega(im, chema(t, hab('chema', t), bi=150 if not rev else 20, bd=150 if not rev else 15, mira=-1), 158, 262); y = 262-round(abs(math.sin(t*9))*11); pega(im, luz(t, hab('luz', t), bi=165 if not rev else 20, bd=165 if not rev else 75, brillo=not rev, mira=1), 60, y if not rev else 262); pega(im, control(t, 1).resize((46, 31), Image.NEAREST), 60, y-66) if not rev else None; confeti(im, GANA, t+1, 50); dice(im, t, 268)
        elif t >= FIN: im = cierre(t, FIN, 'c12', 'c22', True)
        else:                                               # elige
            im = Image.new('RGBA', (W, H)); rayos(im, W/2, 170, t, (40, 32, 92), (52, 44, 112)); q = capa(); d = ImageDraw.Draw(q); d.polygon([(0, 0), (W/2+16, 0), (W/2-16, H), (0, H)], fill=(24, 120, 130)); im.alpha_composite(q); sel = 0 if t < I['18']+U['18']*.62 else 1; sel = sel if t < F['18']+.1 else int(t*3) % 2
            for i, (c, x) in enumerate((('c', 56), ('a', 160))): k = rebote(ELI+.2+i*.12, ELI+.55+i*.12, t); m = carta(c, t, dorada=c == 'c'); m = m.resize((round(m.width*1.5), round(m.height*1.5)), Image.NEAREST) if False else m; pega(im, m, x, 208+(1-k)*260-(10 if sel == i else 0)-round(abs(math.sin(t*6))*4 if sel == i else 0), 1.0); 
            d = ImageDraw.Draw(im); x = (56, 160)[sel]; z = round(abs(math.sin(t*8))*4); d.polygon([(x-8, 98-z), (x+8, 98-z), (x, 108-z)], fill=TIN); d.polygon([(x-5, 99-z), (x+5, 99-z), (x, 106-z)], fill=AMA); texto(im, '1', 56, 226, F16, CRE); texto(im, '2', 160, 226, F16, CRE); titulo(im, '¿CON CUÁL\nTE QUEDAS?', 44, t, ELI+.15)
            if t > F['18']+.2: k = rebote(F['18']+.2, F['18']+.5, t); q = capa(); d = lapiz(q); caja(d, 14, 270, 201, 304, (38, 30, 78)); d.text((109, 288), 'COMENTA 1 O 2', font=F16 if F16.getlength('COMENTA 1 O 2') < 180 else F8, fill=AMA, anchor='mm'); im.alpha_composite(q)
            else: dice(im, t, 262)
        texto(im, 'Publicidad', 208, 14, F8, (255, 255, 255), TIN, 1, 'rm')
        corte(im, t, AJO, VS, CAS+.0, GANA, ELI, FIN); return im
    def suena(M):
        C = [(62, 66, 69), (59, 62, 66), (67, 71, 74), (69, 73, 76)]; A_ = [78, None, 81, 86, 85, None, 81, None, 74, 78, None, 81, 78, None, 74, None, 79, None, 83, 86, 91, None, 86, None, 81, 85, 88, None, 85, 81, None, 73]; B_ = [69, 69, 76, 69, 74, 69, 72, 71, 69, 69, 76, 69, 79, 76, 74, 71]; P = [(57, 60, 64), (57, 60, 64), (53, 57, 60), (55, 59, 62)]
        M.musica(0, ABR, C, [None], .1, .7, False); M.musica(SALE, AJO, C, A_, .17); M.musica(AJO, VS, P, [None, 69, None, 72, None, 71, None, 67], .2, .8); M.musica(VS, MUE, P, B_, .135, 1.1); M.musica(CAS, METE, C, [None, 74, None, 78, None, 76, None, 73], .2, .7); M.musica(I['16']-.35, GOL, P, B_, .125, 1.15); M.musica(GANA, D-.35, C, A_, .155, 1.05)
        [M.fx(Z.paso(), i*.09, .5) for i in range(8)]; M.fx(Z.rasga(), ABR-.05, .5); M.fx(Z.carga_(), ABR+.05, .16) if SALE-ABR > .5 else None; M.fx(Z.fanfarria(), SALE, .32); M.fx(Z.salto(), AJO+.2, .3); M.fx(Z.golpe(), AJO+.45, .4); M.fx(Z.golpe(), VS+.18, .7); M.fx(Z.carga_(), max(I['13'], F['13']-.9), .2); M.fx(Z.apaga(), MUE, .6); [M.fx(Z.cuad(1500, .07, .5, 5), MUE+.35+i*.5, .3) for i in range(3)]
        M.fx(Z.moneda(), I['15'], .25); M.fx(Z.salto(), I['15']+U['15']*.75, .35); M.fx(Z.golpe()[:9000], METE+.2, .5); M.fx(Z.ding(), METE+.25, .5); M.fx(Z.carga_(), GOL-.92, .28); M.fx(Z.rayo(), GOL, .7); M.fx(Z.explota(), GOL+.08, .6); M.fx(Z.fanfarria(), GOL+.6, .4); M.fx(Z.tono(), ELI+.3, .4); M.fx(Z.tono(), ELI+.45, .4); M.fx(Z.tono(), I['18']+U['18']*.62, .5); M.fx(Z.moneda(), F['18']+.25, .4); M.fx(Z.moneda(), PRO+.1, .4); M.fx(Z.ding(), PRO+.65, .4); M.fx(Z.moneda(), FIN+.3, .4); M.fx(Z.fanfarria(), I['c22']-.08, .22)
print(CUAL, 'D', D, {k: round(v, 2) for k, v in I.items()})
if len(sys.argv) > 3:
    ts = [float(x) for x in sys.argv[3].split(',')]; n = min(8, len(ts)); h = Image.new('RGB', (n*(W+4), (len(ts)+n-1)//n*(H+4)), (255, 255, 255)); [h.paste(cuadro(x).convert('RGB'), (i % n*(W+4), i//n*(H+4))) for i, x in enumerate(ts)]; h.save(SAL); sys.exit()
M = Z.Mezcla(D); suena(M); [M.voz(f'/tmp/v701-{k}.wav', I[k]) for k in I]; au = f'/tmp/701{CUAL}.m4a'; M.guarda(au)
if os.environ.get('SOLOAUDIO'): sys.exit()
p = subprocess.Popen(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'rawvideo', '-pix_fmt', 'rgb24', '-s', f'{W*E}x{H*E}', '-r', str(FPS), '-i', '-', '-i', au, '-c:v', 'libx264', '-preset', 'medium', '-crf', '17', '-maxrate', '5500k', '-bufsize', '8M', '-pix_fmt', 'yuv420p', '-c:a', 'copy', '-movflags', '+faststart', '-shortest', SAL], stdin=subprocess.PIPE)
for i in range(int(D*FPS)): p.stdin.write(grande(cuadro(i/FPS)).tobytes())
p.stdin.close(); sys.exit(p.wait())
