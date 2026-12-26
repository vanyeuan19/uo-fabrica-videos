"""Gato y bebedero (951): une los 3 clips de Muse con voces, subtítulos, música propia y cierre. video951.py carpeta_clips salida.mp4 [borrador]"""
import sys, os, subprocess, json, numpy as np
from PIL import Image, ImageDraw, ImageFont
AQ = os.path.dirname(os.path.abspath(__file__)); H3 = AQ + '/..'; CL, SAL = sys.argv[1], os.path.abspath(sys.argv[2]); BOR = len(sys.argv) > 3; CL = os.path.abspath(CL); os.chdir(H3)
exec(open('sonido.py').read().split('# uso:')[0])
W, H, FPS = 1080, 1920, 24
dur = lambda f: float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', f], capture_output=True, text=True).stdout)
def leer(f, af='anull'): return np.frombuffer(subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', f, '-af', af, '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True, check=True).stdout, np.float32).copy()
def recorta(v, u=.012):  # quita silencio de los extremos
    e = np.sqrt(np.convolve(v**2, np.ones(441)/441, 'same')); q = np.nonzero(e > u)[0]; return v[max(0, q[0]-900):q[-1]+2600]
AF = 'highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5'
V = {}; TX = {'01': ['¿Agua quieta?', '¿Otra vez?'], '02': ['No, gracias.', 'Yo me retiro.'], '03': ['A muchos gatos', 'les llama más', 'el agua que se mueve.'], '04': ['A ver, a ver...', '¿y eso qué es?'], '05': ['Mmm...', 'ahora sí nos entendemos.'], '06': ['¿El tuyo también es', 'así de especial?']}
for k in TX:
    f = f'voces/951/{k}.wav'; V[k] = recorta(leer(f, AF)) if os.path.exists(f) else np.zeros(int(SR*(.35+.062*len(' '.join(TX[k])))))
V['n11'], V['n21'] = (recorta(leer(f'voces/cierre/{k}.wav', AF)) for k in ('n11', 'n21')); d = {k: len(v)/SR for k, v in V.items()}
# --- tiempos: el dibujo manda y la voz se acomoda ---
T1a, T2a, T3a = .55, 0., 3.0; L1 = 9.0; L2 = 7.2; L3 = max(4.6, min(5.0, .35+d['05']+.45+d['06']+.35)); X = .0
I = {'01': .95, '02': 4.35}; I['03'] = max(I['02']+d['02']+.35, L1-1.3); I['04'] = max(L1+3.9, I['03']+d['03']+.25); s3 = L1+L2; I['05'] = s3+.35; I['06'] = I['05']+d['05']+.4
L3 = max(L3, I['06']+d['06']+.3-s3); lento = max(1, L3/4.95); s4 = s3+L3; I['n11'] = s4+.25; I['n21'] = I['n11']+d['n11']+.2; D = I['n21']+d['n21']+.9
assert I['04']+d['04'] < s3+.3, 'la 04 no cabe'
print({k: round(x, 2) for k, x in I.items()}, 'cortes', L1, s3, s4, 'D', D, 'lento', round(lento, 2))
FT = lambda n, s: ImageFont.truetype(n, s)
def capa(txt, fu, y, col=(255, 255, 255), b=9, bc=(24, 16, 40), sal='x'):
    im = Image.new('RGBA', (W, H)); g = ImageDraw.Draw(im)
    for i, l in enumerate(txt.split('\n')): g.text((W/2, y+i*fu.size*1.08), l, font=fu, fill=col+(255,), anchor='mm', stroke_width=b, stroke_fill=bc+(235,))
    p = f'/tmp/c951_{sal}.png'; im.save(p); return p
O = []; F = FT('pop.ttf', 66)
for k, fr in TX.items():
    n = sum(len(x)+4 for x in fr); a = I[k]
    for j, x in enumerate(fr): q = d[k]*(len(x)+4)/n; O.append((a, a+q+(.18 if j == len(fr)-1 else 0), capa(x, F, 1440, (255, 222, 120) if k in ('01', '02', '04', '05') else (255, 255, 255), sal=f'{k}{j}'))); a += q
O.append((0, 3.6, capa('Este gato es\ndemasiado especial', FT('lil.ttf', 104), 270, (255, 255, 255), 15, sal='tit')))
im = Image.new('RGBA', (W, H)); g = ImageDraw.Draw(im); f = FT('pop.ttf', 38); t = 'Bebedero automático · en ultraofertas.mx'; w = g.textlength(t, font=f)
g.rounded_rectangle((W/2-w/2-34, 1562, W/2+w/2+34, 1642), 40, fill=(24, 16, 40, 215)); g.text((W/2, 1602), t, font=f, fill=(255, 255, 255, 255), anchor='mm'); im.save('/tmp/c951_prod.png'); O.append((s3+.2, s4, '/tmp/c951_prod.png'))
im = Image.new('RGBA', (W, H)); ImageDraw.Draw(im).text((54, 118), 'Publicidad · imágenes creadas con IA', font=FT('pop.ttf', 32), fill=(255, 255, 255, 225), stroke_width=3, stroke_fill=(0, 0, 0, 150)); im.save('/tmp/c951_pub.png'); O.append((0, s4, '/tmp/c951_pub.png'))
# --- sonido ---
N = int(D*SR); bed = np.zeros((N, 2)); amb = np.zeros((N, 2)); fx = np.zeros((N, 2)); voz = np.zeros(N)
C = [f'{CL}/t63-gato-clip{i}.mp4' for i in ('1-plato', '2-bebedero', '3-bebiendo')]
def pega(c, a, l, t, g, vel=1):
    x = leer(c, 'alimiter=limit=0.3'+(f',atempo={1/vel:.4f}' if vel > 1.001 else ''))[int(a*vel*SR):][:int(l*SR)]*g; e = int(.12*SR); x[:e] *= np.linspace(0, 1, e); x[-e:] *= np.linspace(1, 0, e); put(amb, x, t, 1)
pega(C[0], T1a, L1, 0, .8); pega(C[1], T2a, L2, L1, 3.2); pega(C[2], T3a, L3, s3, 4.2, lento)
hz = lambda m: 440*2**((m-69)/12)
def piz(m, dd=.4): t = tt(dd); w = hz(m); return (np.sin(2*np.pi*w*t)+.5*np.sin(4*np.pi*w*t)*np.exp(-t*10)+.2*np.sin(6*np.pi*w*t)*np.exp(-t*18))*np.exp(-t*9)*np.minimum(1, t*400)
B = .29; A = [(48, 55, 60, 64), (45, 52, 60, 64), (50, 57, 62, 65), (43, 55, 59, 65)]; t = 0; i = 0   # pizzicato travieso
MEL = [72, None, 71, 72, None, 67, None, None, 69, None, 68, 69, None, 64, None, None, 74, None, 73, 74, None, 69, 71, None, 71, None, 67, 71, 74, None, 79, None]
while t < D-1:
    c = A[(i//8) % 4]
    if i % 4 == 0: put(bed, piz(c[0], .6), t, .5)
    if i % 4 == 2: [put(bed, piz(m), t+j*.01, .17, -.3+.3*j) for j, m in enumerate(c[1:])]
    m = MEL[i % 32]
    if m and not (L1-1.2 < t < L1+.1): put(bed, piz(m), t, .22, .25)
    if i % 2: put(bed, lp(rng.normal(size=int(.04*SR)), 7000)*np.exp(-tt(.04)*90), t, .05, .4)
    t += B; i += 1
[put(bed, piz(m, .9), D-1.0+j*.07, .3) for j, m in enumerate((60, 64, 67, 72))]
put(fx, whoosh(.5, 3000), L1-.25, .2); put(fx, whoosh(.5, 3000), s3-.25, .16); put(fx, whoosh(.6, 2500), s4-.3, .25); [put(fx, pluck(q), s4+.05+j*.1, .16) for j, q in enumerate((1047, 1319, 1568))]
for k, a in I.items(): x = V[k][:N-int(a*SR)]; voz[int(a*SR):int(a*SR)+len(x)] += x
ev = np.sqrt(np.convolve(voz**2, np.ones(8820)/8820, 'same')); dk = 1-.62*np.clip(ev/.05, 0, 1); bed /= np.abs(bed).max()
fin(bed*dk[:, None]*.30+amb*(.5+.5*dk)[:, None]+fx*.7+voz[:, None], D, '/tmp/951p.m4a', .7)
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', '/tmp/951p.m4a', '-af', 'loudnorm=I=-12.5:TP=-1.2:LRA=9', '-ar', '44100', '-c:a', 'aac', '-b:a', '192k', '/tmp/951.m4a'], check=True)
# --- imagen ---
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-sseof', '-0.6', '-i', AQ+'/../../salida-3d/602.mp4', '-frames:v', '1', '/tmp/cierre951.png'], check=True)
E = f'scale={W}:{H}:flags=lanczos,unsharp=5:5:0.45,setsar=1,fps={FPS}'
fc = [f'[0:v]trim={T1a}:{T1a+L1},setpts=PTS-STARTPTS,{E}[a]', f'[1:v]trim={T2a}:{T2a+L2},setpts=PTS-STARTPTS,{E}[b]', f'[2:v]crop=590:1049:0:0,trim={T3a}:8,setpts=(PTS-STARTPTS)*{lento:.4f},{E},trim=0:{L3}[c]', f'[3:v]scale={W}:{H},setsar=1,fps={FPS},trim=0:{D-s4:.3f}[e]', '[a][b][c][e]concat=n=4:v=1:a=0,format=yuv420p[v0]']
inp = [x for c in C for x in ('-i', c)] + ['-loop', '1', '-i', '/tmp/cierre951.png']
for i, (a, b, p) in enumerate(O): inp += ['-i', p]; fc.append(f'[v{i}][{i+4}:v]overlay=0:0:enable=\'between(t,{a:.3f},{b:.3f})\'[v{i+1}]')
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', *inp, '-i', '/tmp/951.m4a', '-filter_complex', ';'.join(fc), '-map', f'[v{len(O)}]', '-map', f'{len(O)+4}:a', '-c:v', 'libx264', '-preset', 'ultrafast' if BOR else 'medium', '-crf', '26' if BOR else '18', '-maxrate', '9M', '-bufsize', '14M', '-pix_fmt', 'yuv420p', '-c:a', 'copy', '-movflags', '+faststart', '-t', f'{D:.3f}', SAL], check=True)
