"""Une los cuadros de fieltro: resplandor de los focos, títulos, subtítulos, música y efectos propios. acabado602.py carpeta_cuadros salida.mp4 [solo_cuadro]"""
import sys, os, json, subprocess, math, numpy as np, cv2
from PIL import Image, ImageDraw, ImageFont
AQ = os.path.dirname(os.path.abspath(__file__)); H3 = AQ+'/..'; T = json.load(open(AQ+'/tiempos602.json')); D = T['D']; FPS = 12; W, H = 1080, 1920; I = T['ini']; U = T['dur']; S = T['tomas']; ENC = T['enciende']
FT = lambda n, s: ImageFont.truetype(f'{H3}/{n}', s)
SUB = {'01': ['Abuelo...', '¿y si los Reyes', 'no encuentran mi casa?', '¡Está bien oscuro!'], '02': ['Ay, mi niña...', 'eso tiene arreglo.', 'Detenme aquí.'], '03': ['¿Y eso qué es?'], '04': ['Tú nomás dile:', '¡préndete!'], '05': ['¡Guau!', '¡Ahora sí la van a ver!'], '06': ['Esa noche, los Reyes', 'ya sabían a dónde ir.', '¿Y tu casa...', 'ya está lista?']}
CAP = []
for k, fr in SUB.items():
    n = sum(len(x)+4 for x in fr); a = I[k]
    for x in fr: d = U[k]*(len(x)+4)/n; CAP.append((a, a+d, x)); a += d
if T.get('cap06'):   # subtitulos de la narradora en sus pausas reales
    c6 = T['cap06']; CAP = [x for x in CAP if x[0] < I['06']-.01] + [(I['06']+c6[i], I['06']+c6[i+1], x) for i, x in enumerate(['Esa noche,', 'los Reyes ya sabían\na dónde ir.', '¿Y tu casa?', '¿Ya está lista?'])]
def capa(txt, fuente, y, col=(255, 255, 255), borde=9, bcol=(24, 16, 40)):
    im = Image.new('RGBA', (W, H)); d = ImageDraw.Draw(im)
    for i, l in enumerate(txt.split('\n')): d.text((W/2, y+i*fuente.size*1.08), l, font=fuente, fill=col+(255,), anchor='mm', stroke_width=borde, stroke_fill=bcol+(235,))
    a = np.asarray(im).astype(np.uint8); ys, xs = np.nonzero(a[..., 3]); y0, y1 = ys.min(), ys.max()+1; return y0, y1, a[y0:y1]
FS = FT('pop.ttf', 62); CAPAS = [(a, b, capa(x, FS, 1455)) for a, b, x in CAP]
CAPAS.append((.15, 4.9, capa('¿Y si los Reyes\nno la encuentran?', FT('lil.ttf', 96), 250, (255, 222, 120), 14)))
pub = Image.new('RGBA', (W, H)); ImageDraw.Draw(pub).text((54, 118), 'Publicidad', font=FT('pop.ttf', 30), fill=(255, 255, 255, 215), stroke_width=3, stroke_fill=(0, 0, 0, 130)); a = np.asarray(pub); ys = np.nonzero(a[..., 3])[0]; CAPAS.append((0, 99, (ys.min(), ys.max()+1, a[ys.min():ys.max()+1])))
def cuadro(f, dirr):
    im = cv2.cvtColor(cv2.imread(f'{dirr}/{f:04d}.jpg'), cv2.COLOR_BGR2RGB); im = im if im.shape[1] == W else cv2.resize(im, (W, H), interpolation=cv2.INTER_CUBIC); t = f/FPS
    p = cv2.resize(im, (W//4, H//4), interpolation=cv2.INTER_AREA); m = cv2.threshold(p.max(2), 232, 255, cv2.THRESH_TOZERO)[1]; g = cv2.bitwise_and(p, p, mask=m); g = cv2.addWeighted(cv2.GaussianBlur(g, (0, 0), 5), .8, cv2.GaussianBlur(g, (0, 0), 16), .9, 0); g = cv2.multiply(g, np.array([1.0, .74, .42, 0]), dtype=cv2.CV_8U)
    im = cv2.add(im, cv2.resize(g, (W, H), interpolation=cv2.INTER_LINEAR))
    for a, b, (y0, y1, c) in CAPAS:
        if a <= t < b: al = c[..., 3:].astype(np.uint16); r = im[y0:y1].astype(np.uint16); im[y0:y1] = ((r*(255-al) + c[..., :3].astype(np.uint16)*al)//255).astype(np.uint8)
    return im
dirr, sal = sys.argv[1], sys.argv[2]
if len(sys.argv) > 3:
    for f in sys.argv[3].split(','): Image.fromarray(cuadro(int(f), dirr)).save(sal.replace('%', f), quality=92)
    sys.exit()
# --- sonido ---
os.chdir(H3); exec(open('sonido.py').read().split('# uso:')[0]); N = int(D*SR); f_ = lambda m: 440*2**((m-69)/12); bed = np.zeros((N, 2)); fx = np.zeros((N, 2))
def pad(ch, d):
    t = tt(d); e = np.minimum(1, t/1.2)*np.minimum(1, (d-t)/1.4); return lp(sum(np.sin(2*np.pi*f_(m)*t*(1+q)) for m in ch for q in (-.0022, .0019)), 1700)*e
def caj(m): t = tt(1.5); w = f_(m); return (np.sin(2*np.pi*w*t)+.35*np.sin(2*np.pi*3*w*t)*np.exp(-t*9))*np.exp(-t*3.4)
t = 0; i = 0
OSC = [[50, 57, 62, 65], [46, 53, 62, 65], [43, 55, 58, 62], [45, 57, 61, 64]]; CLA = [[50, 57, 62, 66], [47, 54, 59, 62], [43, 55, 59, 62], [45, 57, 61, 64]]
while t < ENC-.2: put(bed, pad(OSC[i % 4], 4.6), t, .045); [put(bed, caj(m), t+j*.8, .05, -.2) for j, m in enumerate((74, 77, 81) if i % 2 == 0 else (76, 74, 69)) if t+j*.8 < ENC-1]; t += 3.4; i += 1
t = ENC; i = 0; MEL = [74, 78, 81, 86, 83, 81, 78, 81, 79, 78, 76, 78, 74, 76, 73, 69]
while t < D-1.2:
    c = CLA[(i//4) % 4]
    if i % 4 == 0: put(bed, pad(c, 3.4), t, .055); put(bed, np.sin(2*np.pi*f_(c[0]-12)*tt(1.2))*np.exp(-tt(1.2)*2.2), t, .12)
    put(bed, pluck(f_(c[1+i % 3]+12)), t, .06, .3); put(bed, caj(MEL[i % 16]), t, .10, -.2); t += .46; i += 1
[put(bed, caj(m), D-1.5+j*.05, .07) for j, m in enumerate((62, 66, 69, 74, 78))]
for q in np.arange(.2, D-1, .62):   # grillos
    x = tt(.16); put(fx, np.sin(2*np.pi*4300*x)*(np.sin(2*np.pi*31*x) > 0)*np.hanning(len(x)), q+float(rng.uniform(0, .3)), .014, float(rng.uniform(-.9, .9)))
g = S[1]+.30*(S[2]-S[1]); [put(fx, pop(float(rng.uniform(900, 1700))), g+j*.06, .10, .3) for j in range(9)]; put(fx, whoosh(.6, 2500), g, .15)
put(fx, pop(1500), ENC-.03, .55); [put(fx, caj(86+[0, 2, 4, 7, 9][j % 5]+(12 if j > 6 else 0)), ENC+.05+j*.055, .06, -.8+j*.12) for j in range(14)]
[put(fx, pop(170), ENC+.95+j*.604, .3, -.3) for j in range(4)]
voz = np.zeros(N)
for k in I:
    raw = subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', f'voces/602/{k}.wav', '-af', 'highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5', '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True).stdout; q = np.frombuffer(raw, np.float32); a = int(I[k]*SR); q = q[:N-a]; voz[a:a+len(q)] += q
ev = np.sqrt(np.convolve(voz**2, np.ones(8820)/8820, 'same')); dk = 1-.6*np.clip(ev/.05, 0, 1); bed /= np.abs(bed).max(); fin(bed*dk[:, None]*.5+fx*.8+voz[:, None], D, '/tmp/602.m4a', 1.0)
p = subprocess.Popen(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'rawvideo', '-pix_fmt', 'rgb24', '-s', f'{W}x{H}', '-r', str(FPS), '-i', '-', '-i', '/tmp/602.m4a', '-r', '24', '-c:v', 'libx264', '-preset', 'medium', '-crf', '19', '-maxrate', '6M', '-bufsize', '9M', '-pix_fmt', 'yuv420p', '-c:a', 'copy', '-movflags', '+faststart', '-shortest', sal], stdin=subprocess.PIPE)
for f in range(int(D*FPS)): p.stdin.write(cuadro(f, dirr).tobytes())
p.stdin.close(); sys.exit(p.wait())
