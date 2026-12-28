# Acabado del 510 realista: color de cine, letras, sonido hecho por codigo y voz. Uso: acabado510.py limpio.mp4 voz.wav fuentes/ logo.png salida.mp4
import sys, os, subprocess, wave, numpy as np, cv2
from PIL import Image, ImageDraw, ImageFont
LIM, VOZ, FU, LOGO, SAL = sys.argv[1:6]
FPS, D, SR, W, H = 24, 25.9, 48000, 1080, 1920
SOLO = [float(x) for x in sys.argv[6:]]
rng = np.random.default_rng(5)
# ---------- letras: pocas, limpias, sin cajas ----------
F = lambda n, t: ImageFont.truetype(os.path.join(FU, n), t)
FR = [(.25, 1.95, 'El primer mouse'), (2.05, 3.4, 'era de madera.'), (3.75, 5.7, 'California, 1964.'), (5.95, 7.7, 'Doug Engelbart quería mover'), (7.7, 9.0, 'cosas en la pantalla con la mano.'), (9.1, 10.6, 'Su compañero Bill English'), (10.6, 11.85, 'le armó un bloque de madera'), (11.92, 13.0, 'con dos ruedas'), (13.08, 14.5, 'y un solo botón.'), (14.75, 15.95, '¿Y por qué se llama mouse?'), (16.1, 17.4, 'Porque el cable'), (17.4, 18.8, 'parecía la cola de un ratón.')]
def capa(dib):
    im = Image.new('RGBA', (W, H), (0, 0, 0, 0)); dib(ImageDraw.Draw(im), im); a = np.array(im).astype(np.float32); al = a[..., 3] / 255
    s = cv2.GaussianBlur(al, (0, 0), 14) * .75 + cv2.GaussianBlur(al, (0, 0), 4) * .35; ys = np.where(np.maximum(al, s).max(1) > .004)[0]; y0, y1 = ys[0], ys[-1] + 1
    return y0, y1, a[y0:y1, :, 2::-1], al[y0:y1, :, None], np.clip(s[y0:y1, :, None], 0, .85)
def frase(t):
    def d(g, im):
        f = F('T-Medium.ttf', 58)
        while g.textlength(t, font=f) > 960: f = F('T-Medium.ttf', f.size - 2)
        g.text((W / 2, 1490), t, font=f, fill=(255, 250, 240, 255), anchor='mm')
    return capa(d)
def titulo(a, b):
    def d(g, im):
        g.text((W / 2, 250), a, font=F('T-Medium.ttf', 54), fill=(255, 236, 205, 255), anchor='mm'); g.text((W / 2, 372), b, font=F('anton.ttf', 170), fill=(255, 250, 240, 255), anchor='mm')
    return capa(d)
def marca(g, im):
    g.text((60, 92), 'Escena recreada en 3D', font=F('T-Medium.ttf', 27), fill=(255, 250, 240, 190), anchor='lm')
def cierre(g, im):
    lo = Image.open(LOGO).convert('RGBA'); k = 520 / lo.width; lo = lo.resize((520, int(lo.height * k)), Image.LANCZOS)
    g.rounded_rectangle((W / 2 - 310, 1310 - 62, W / 2 + 310, 1310 + 62), 62, fill=(255, 255, 255, 255)); im.alpha_composite(lo, (W // 2 - 260, 1310 - lo.height // 2))
    g.text((W / 2, 1440), 'Únete gratis a nuestros canales', font=F('T-Medium.ttf', 46), fill=(255, 250, 240, 255), anchor='mm'); g.text((W / 2, 1520), 'ultraofertas.mx/canales', font=F('T-Bold.ttf', 66), fill=(255, 205, 96, 255), anchor='mm')
CAP = [(a, b, frase(t), .10) for a, b, t in FR] + [(.15, 3.3, titulo('El primer mouse', 'ERA DE MADERA'), .25), (0, D, capa(marca), .01), (19.5, D + 1, capa(cierre), .35)]
CAP = [c for i, c in enumerate(CAP) if i not in (0, 1)]   # al inicio manda el titulo grande
yy, xx = np.mgrid[0:H, 0:W].astype(np.float32); vin = 1 - .42 * np.clip((((xx - W / 2) / (W * .78)) ** 2 + ((yy - H / 2) / (H * .66)) ** 2), 0, 1.4) ** 1.5; vin = vin[..., None]
granos = [cv2.GaussianBlur(rng.normal(0, 1, (H, W)).astype(np.float32), (0, 0), .8)[..., None] * 4.2 for _ in range(6)]
CORTES = [3.46, 9.04, 11.88, 13.05, 14.5]
def cuadro(im, f):
    t = f / FPS; x = cv2.resize(im, (W, H), interpolation=cv2.INTER_LANCZOS4).astype(np.float32)
    x += .55 * (x - cv2.GaussianBlur(x, (0, 0), 1.3))
    p = cv2.resize(x, (W // 4, H // 4), interpolation=cv2.INTER_AREA); g = cv2.GaussianBlur(np.clip(p - 165, 0, 255), (0, 0), 11); x += .55 * cv2.resize(g, (W, H)) * np.array([.75, .92, 1.08], np.float32)
    x = np.clip(x * vin, 0, 255) / 255; x = np.clip(x * 1.10, 0, 1); x = x * (1 - .16) + .16 * x * x * (3 - 2 * x)
    l = x.mean(2, keepdims=True); x = x + (1 - l) ** 3 * np.array([.018, .008, .0], np.float32); x = np.clip(x, 0, 1) * 255
    x += granos[(f * 5) % 6][:, ::(1 if f % 2 else -1)] * (1.15 - l)
    a = min(1, t / .25); z = min(1, max(0, (D - t) / .35)); x *= (.35 + .65 * a) * z
    if t > 19.2: q = min(1, (t - 19.2) / .8); y0 = 1050; r = np.linspace(0, 1, H - y0, dtype=np.float32)[:, None, None]; x[y0:] *= 1 - q * .62 * np.clip(r * 2.4, 0, 1)
    for a0, b0, (y0, y1, c, al, s), fd in CAP:
        if a0 <= t < b0:
            k = min(1, (t - a0) / fd, max(0, (b0 - t) / fd) if b0 < D else 1); v = x[y0:y1]; v *= 1 - s * k; v[:] = v * (1 - al * k) + c * al * k
    return np.clip(x, 0, 255).astype(np.uint8)
# ---------- sonido ----------
def sonido(ruta):
    n = int(D * SR); T = np.arange(n) / SR; m = np.zeros(n)
    def banda(x, a, b):
        X = np.fft.rfft(x); f = np.fft.rfftfreq(len(x), 1 / SR); X *= 1 / (1 + (a / np.maximum(f, 1)) ** 4) / (1 + (f / b) ** 4); return np.fft.irfft(X, len(x))
    def pon(t, s, g=1.):
        i = int(t * SR); s = s[:max(0, n - i)]; m[i:i + len(s)] += s * g
    r = lambda d: rng.normal(0, 1, int(d * SR)); e = lambda d, k: np.exp(-np.arange(int(d * SR)) / SR * k)
    m += banda(rng.normal(0, 1, n), 60, 420) * .010                                           # aire del cuarto
    # piano suave: acordes largos
    def nota(f, d=4.5, g=1.):
        t = np.arange(int(d * SR)) / SR; s = sum(np.sin(2 * np.pi * f * h * t * (1 + .0002 * h * h)) * np.exp(-t * (.75 + .5 * h)) / h ** 1.7 for h in range(1, 8)); return s * np.minimum(1, t / .006) * g
    A = {'Am': (110, 220, 261.6, 329.6), 'F': (87.3, 174.6, 261.6, 349.2), 'C': (130.8, 196, 261.6, 329.6), 'G': (98, 196, 246.9, 293.7), 'E': (82.4, 207.7, 246.9, 329.6)}
    orden = ['Am', 'F', 'C', 'G', 'Am', 'F', 'G', 'C', 'F', 'C']; p = 2.62
    for i, k in enumerate(orden):
        for j, f in enumerate(A[k]): pon(.05 + i * p + j * .055, nota(f, 5, .055 if j == 0 else .040))
        for j, u in enumerate((2, 3, 1, 2)): pon(.05 + i * p + .66 * (j + .5), nota(A[k][u] * 2, 3, .017))
    # zumbido del monitor
    z = (T > 3.5) & (T < 9.0); en = np.convolve(z.astype(float), np.ones(4800) / 4800, 'same'); m[:] += en * (np.sin(2 * np.pi * 120 * T) * .010 + np.sin(2 * np.pi * 7860 * T) * .0012)
    # el mouse resbala sobre la mesa
    for a, d, g in ((4.86, 1.5, .05), (6.76, 1.0, .035), (14.6, 1.6, .022)): s = banda(r(d), 300, 2600) * np.sin(np.pi * np.linspace(0, 1, int(d * SR))) ** 1.2; pon(a, s, g)
    # formon
    for i in range(3): s = banda(r(.42), 900, 6200) * np.linspace(0, 1, int(.42 * SR)) ** .6 * (1 + .5 * np.sin(2 * np.pi * 38 * np.arange(int(.42 * SR)) / SR)); s[-900:] *= np.linspace(1, 0, 900); pon(9.12 + i * .95, s, .085); pon(9.54 + i * .95, banda(r(.09), 300, 3000) * e(.09, 60), .20)
    # ruedas
    for i in range(16): pon(11.95 + i * .064, banda(r(.02), 2500, 9000) * e(.02, 260), .06)
    # boton
    pon(13.52, banda(r(.05), 900, 7000) * e(.05, 130), .55); pon(13.53, np.sin(2 * np.pi * 185 * np.arange(int(.09 * SR)) / SR) * e(.09, 60), .20); pon(13.80, banda(r(.04), 1400, 8000) * e(.04, 170), .28)
    pon(.0, np.sin(2 * np.pi * np.cumsum(np.linspace(75, 42, int(1.4 * SR))) / SR) * e(1.4, 2.6), .22)
    w = wave.open(VOZ); sr = w.getframerate(); v = np.frombuffer(w.readframes(-1), np.int16) / 32768.; i0, i1 = int(18.80 * sr), int(IN * sr)
    v2 = np.concatenate([v[:i0] * np.minimum(1, (i0 - np.arange(i0)) / 400), np.zeros(int(.62 * sr)), v[i1:] * np.minimum(1, np.arange(len(v) - i1) / 300)])
    v2 = np.interp(np.arange(int(len(v2) * SR / sr)) * sr / SR, np.arange(len(v2)), v2)[:n]; v2 = np.pad(v2, (0, n - len(v2)))
    env = np.convolve(np.abs(v2), np.ones(9600) / 9600, 'same'); m *= 1 - .45 * np.clip(env / .05, 0, 1)
    x = v2 * 1.0 + m * 1.25; x[-int(.6 * SR):] *= np.linspace(1, 0, int(.6 * SR)); x = np.tanh(x * 1.1)
    q = wave.open(ruta, 'wb'); q.setnchannels(1); q.setsampwidth(2); q.setframerate(SR); q.writeframes((np.clip(x, -1, 1) * 32000).astype(np.int16).tobytes()); q.close()
IN = 32.30
if __name__ == '__main__':
    c = cv2.VideoCapture(LIM)
    if SOLO:
        for t in SOLO: c.set(cv2.CAP_PROP_POS_FRAMES, int(t * FPS)); o, im = c.read(); cv2.imwrite(f'{SAL}-{t:05.2f}.jpg', cuadro(im, int(t * FPS)), [1, 92])
        sys.exit()
    sonido(SAL + '.wav')
    p = subprocess.Popen(['ffmpeg', '-v', 'error', '-y', '-f', 'rawvideo', '-pix_fmt', 'bgr24', '-s', f'{W}x{H}', '-r', str(FPS), '-i', '-', '-i', SAL + '.wav', '-af', 'loudnorm=I=-12:TP=-1.2:LRA=9', '-ar', '48000', '-c:v', 'libx264', '-crf', '18', '-preset', 'medium', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '192k', '-movflags', '+faststart', '-shortest', SAL], stdin=subprocess.PIPE); f = 0
    while True:
        o, im = c.read()
        if not o: break
        p.stdin.write(cuadro(im, f).tobytes()); f += 1
    p.stdin.close(); p.wait(); os.remove(SAL + '.wav'); print('listo', f, SAL)
