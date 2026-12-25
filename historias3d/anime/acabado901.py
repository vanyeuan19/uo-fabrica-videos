"""letras, barra de pasos, tarjeta final y sonido. acabado901.py <carpeta cuadros> <salida.mp4>"""
import sys, os, json, subprocess, math, numpy as np, cv2; from PIL import Image, ImageDraw, ImageFont
A = os.path.dirname(os.path.abspath(__file__)); H3 = A+'/..'; J = json.load(open(A+'/tiempos901.json')); B = J['b']; FPS = 24; W, H = 1080, 1920; CI = 4.6
F = lambda n, s: ImageFont.truetype(f'{H3}/{n}.ttf', s); INK = (58, 18, 52)
def letrero(t, s, col=(255, 255, 255), n='lil', borde=10, sombra=8, marca=None):
    f = F(n, s); L = t.split('\n'); g = ImageDraw.Draw(Image.new('L', (1, 1))); an = [g.textlength(l, font=f) for l in L]; hl = int(s*1.08); w, h = int(max(an))+4*borde+20, hl*len(L)+4*borde+20; im = Image.new('RGBA', (w, h), INK+(0,)); d = ImageDraw.Draw(im)
    for dy, c in ((sombra, None), (0, col)):
        for i, l in enumerate(L):
            x = (w-an[i])/2; y = 2*borde+i*hl
            if c is None: d.text((x, y+dy), l, font=f, fill=INK, stroke_width=borde, stroke_fill=INK)
            else:
                d.text((x, y), l, font=f, fill=INK, stroke_width=borde, stroke_fill=INK)
        if c is not None:
            for i, l in enumerate(L):
                x = (w-an[i])/2
                for p in l.split(' '): q = p.strip('¡!¿?.,…:'); d.text((x, 2*borde+i*hl), p, font=f, fill=marca[1] if marca and q in marca[0] else c); x += g.textlength(p+' ', font=f)
    return np.array(im)
def pega(b, im, cx, cy, k=1.0, a=1.0):
    if k <= .02 or a <= .01: return
    if abs(k-1) > .004: im = cv2.resize(im, None, fx=k, fy=k, interpolation=cv2.INTER_AREA if k < 1 else cv2.INTER_LINEAR)
    h, w = im.shape[:2]; x, y = int(round(cx-w/2)), int(round(cy-h/2)); x0, y0, x1, y1 = max(0, x), max(0, y), min(W, x+w), min(H, y+h)
    if x1 <= x0 or y1 <= y0: return
    s = im[y0-y:y1-y, x0-x:x1-x]; m = s[..., 3:].astype(np.float32)*(a/255); r = b[y0:y1, x0:x1]; b[y0:y1, x0:x1] = (r*(1-m)+s[..., :3]*m+.5).astype(np.uint8)
def rebote(x): return 0 if x <= 0 else 1 if x >= 1 else 1+2.7*(x-1)**3+1.7*(x-1)**2
AM, RO, TU = (255, 214, 48), (255, 92, 150), (92, 240, 224)
PA = [('azotea', 'Bloques'), ('personajes', 'Personajes'), ('color', 'Color'), ('plantas', 'Plantas'), ('sol', 'Atardecer'), ('viento', 'Viento'), ('papel', 'Magia')]; NP = [letrero(n, 104, AM if i % 2 == 0 else (255, 255, 255), borde=11) for i, (_, n) in enumerate(PA)]
def placa(i): im = Image.new('RGBA', (120, 120)); d = ImageDraw.Draw(im); d.ellipse((4, 10, 114, 120), fill=INK); d.ellipse((4, 2, 114, 112), fill=(255, 61, 139), outline=INK, width=8); f = F('lil', 68); q = str(i+1); d.text((59-d.textlength(q, font=f)/2, 19), q, font=f, fill=(255, 255, 255)); return np.array(im)
NU = [placa(i) for i in range(7)]; TT = letrero('De bloques\na anime', 150, borde=15, sombra=12, marca=(('anime',), AM)); FQ = letrero('¿Cuál paso\nte gustó más?', 128, borde=14, sombra=11, marca=(('paso',), AM)); FI = letrero('Escríbelo en los comentarios', 52, borde=7, sombra=5, n='pop')
SU = {'02': ['Primero, la azotea…', 'y todo un pueblo atrás'], '03': ['Luego llegan Luz', 'y su abuelo Chema'], '04': ['Ahora sí: ¡color!'], '05': ['Bugambilias, un nopal…', '¡y hasta un gato dormido!'], '06': ['Con el sol del atardecer,', 'todo cambia'], '07': ['Y con tantito viento…', 'cobra vida'], '08': ['Ojo con ese papel picado…'], '09': ['¡Abuelo, mira!', '¡Se volvió colibrí!'], '10': ['¡Suéltale hilo, mija!', '¡Que toque el cielo!'], '11': ['¡Más alto!', '¡Más alto!'], '01': ['Este anime empezó siendo', 'puros bloques', '¡Mira en qué se convierte!']}
CS = {'09': (255, 170, 205), '11': (255, 170, 205), '10': (150, 240, 232)}; SUB = []
for k, a, d in J['voz']:
    if k not in SU: continue
    L = SU[k]; n = sum(map(len, L)); t = a
    for i, l in enumerate(L): q = d*len(l)/n; SUB.append((t, t+q+(.25 if i == len(L)-1 else 0), letrero(l, 66, CS.get(k, (255, 255, 255)), borde=9, sombra=6))); t += q
for i, l in enumerate(('Somos UltraOfertas,', 'la comunidad que comparte', 'ofertas y cupones')): SUB.append((B['fin']-4.35+1.35*i, B['fin']-4.35+1.35*(i+1)+(.3 if i == 2 else 0), letrero(l, 66, borde=9, sombra=6)))
def barra(b, t):
    x0, x1, y = 90, 990, 372; n = 7; u = (x1-x0+12)/n
    for i in range(n):
        a = B[PA[i][0]]; z = B[PA[i+1][0]] if i < 6 else B['luz']; f = min(1, max(0, (t-a)/(z-a))); p, q = int(x0+i*u), int(x0+(i+1)*u-12); cv2.rectangle(b, (p-4, y-4), (q+4, y+18), INK, -1, cv2.LINE_AA); cv2.rectangle(b, (p, y), (q, y+14), (150, 110, 145), -1); f > 0 and cv2.rectangle(b, (p, y), (int(p+(q-p)*f), y+14), AM if i % 2 == 0 else TU, -1)
def pinta(b, t):
    if t < B['azotea']: k = rebote((t-.10)/.4); f = 1-max(0, (t-B['azotea']+.18)/.18); pega(b, TT, W/2, 330, k*(1+.012*math.sin(3*t)), f)
    elif t < B['luz']:
        barra(b, t); i = max(j for j in range(7) if B[PA[j][0]] <= t+1e-6); x = t-B[PA[i][0]]; k = rebote(x/.34); an = NP[i].shape[1]; X = (W-an-90)/2; pega(b, NU[i], X+55, 278, k); pega(b, NP[i], X+105+an/2, 280, .7+.3*k, min(1, x/.12))
    if t >= B['final']: x = t-B['final']; pega(b, FQ, W/2, 350, rebote((x-.15)/.42)*(1+.012*math.sin(3*t))); pega(b, FI, W/2, 545, rebote((x-1.1)/.4))
    for a, z, im in SUB:
        if a <= t < z: pega(b, im, W/2, 1470, .86+.14*rebote((t-a)/.2), min(1, (t-a)/.07+.3))
if __name__ == '__main__':
    d, out = sys.argv[1:3]; n = int(round(B['fin']*FPS)); subprocess.run([sys.executable, A+'/sonido901.py', '/tmp/901.wav'], check=True); tj = cv2.cvtColor(cv2.resize(cv2.imread(A+'/../../v4/cierre/tarjeta1.png'), (W, H)), cv2.COLOR_BGR2RGB); T = '/tmp/901-crudo.mp4'
    p = subprocess.Popen(['ffmpeg', '-y', '-v', 'error', '-f', 'rawvideo', '-pix_fmt', 'rgb24', '-s', f'{W}x{H}', '-r', '24', '-i', '-', '-i', '/tmp/901.wav', '-c:v', 'libx264', '-crf', '17', '-preset', 'medium', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '192k', '-shortest', '-movflags', '+faststart', T], stdin=subprocess.PIPE); u = None
    for i in range(n+int(CI*FPS)):
        t = i/FPS
        if i < n:
            f = cv2.imread(f'{d}/{i:05d}.jpg'); assert f is not None, i; f = cv2.cvtColor(f, cv2.COLOR_BGR2RGB); f = f if f.shape[1] == W else cv2.resize(f, (W, H)); f = f.copy(); pinta(f, t); u = f
        else: x = (i-n)/FPS; a = min(1, x/.3); f = cv2.addWeighted(tj, a, u, 1-a, 0)
        p.stdin.write(f.tobytes())
    p.stdin.close(); assert p.wait() == 0
    z = '/tmp/901-vol.mp4'; print(subprocess.run([sys.executable, A+'/../../v4/final.py', T, z, 'sintarjeta'], capture_output=True, text=True).stdout); src = z if os.path.exists(z) else T
    D = B['fin']+CI; br = int(min(6000, 18.6*8192/D-150))   # menos de 19.8 MB
    for q in (1, 2): subprocess.run(['ffmpeg', '-y', '-v', 'error', '-i', src, '-c:v', 'libx264', '-preset', 'slow', '-b:v', f'{br}k', '-maxrate', f'{br*2}k', '-bufsize', f'{br*3}k', '-pass', str(q), '-passlogfile', '/tmp/901p', '-pix_fmt', 'yuv420p', *(['-an', '-f', 'null', '-'] if q == 1 else ['-c:a', 'copy', '-movflags', '+faststart', out])], check=True)
    print(os.path.getsize(out)/1e6, 'MB', D, 's')
