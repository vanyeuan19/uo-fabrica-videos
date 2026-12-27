"""Une clips ya hechos (Muse) con voces del banco, subtítulos, música propia y cierre de UltraOfertas.
   python3 armar_clips.py receta.json carpeta_clips salida.mp4
   receta: {"id":"852","clips":[{"f":"x.mp4","a":0,"l":9.8,"g":1.5}],          a = desde qué segundo del clip, l = cuánto dura, g = volumen del ambiente
            "voces":{"01":{"t":1.2,"tx":["una línea","otra línea"]}},           voces/<id>/<clave>.wav; t = segundo en que entra (o "+0.3" después de la anterior)
            "titulo":["línea 1\\nlínea 2",3.4], "producto":["Texto · en ultraofertas.mx",16.2], "aviso":"Publicidad · imágenes creadas con IA",
            "musica":"travieso|tierno", "cierre_voz":"04"}   (opcional: esa voz dice el cierre en lugar de la primera del banco)
   Se detiene con error si dos voces se enciman o si una se mete al cierre."""
import sys, os, subprocess, json, numpy as np
from PIL import Image, ImageDraw, ImageFont
AQ = os.path.dirname(os.path.abspath(__file__)); R = json.load(open(sys.argv[1])); CL = os.path.abspath(sys.argv[2]); SAL = os.path.abspath(sys.argv[3]); os.chdir(AQ+'/..'); ID = R['id']
exec(open('sonido.py').read().split('# uso:')[0])
W, H, FPS = 1080, 1920, 24; TMP = f'/tmp/ac{ID}_'
def leer(f, af='anull'): return np.frombuffer(subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', f, '-af', af, '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True, check=True).stdout, np.float32).copy()
def recorta(v, u=.012): e = np.sqrt(np.convolve(v**2, np.ones(441)/441, 'same')); q = np.nonzero(e > u)[0]; return v[max(0, q[0]-900):q[-1]+2600]
AF = 'highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5'
V = {k: recorta(leer(f'voces/{ID}/{k}.wav', AF)) for k in R['voces']}; CV = R.get('cierre_voz'); V.update({'n11': recorta(leer(f'voces/{ID}/{CV}.wav', AF)), 'n21': recorta(leer(f"voces/cierre/{R.get('invita', 'n21')}.wav", AF))} if CV else {k: recorta(leer(f'voces/cierre/{k}.wav', AF)) for k in ('n11', 'n21')}); d = {k: len(v)/SR for k, v in V.items()}
s4 = sum(c['l'] for c in R['clips']); I = {}; fin_ant = 0
for k in sorted(R['voces']):
    t = R['voces'][k]['t']; I[k] = fin_ant+float(t) if isinstance(t, str) else t; assert I[k] >= fin_ant-.02, f'la voz {k} se encima con la anterior ({I[k]:.2f} < {fin_ant:.2f})'; fin_ant = I[k]+d[k]
assert fin_ant <= s4+.15, f'las voces acaban en {fin_ant:.2f} y el cierre entra en {s4:.2f}'
I['n11'] = s4+.25; I['n21'] = I['n11']+d['n11']+.2; D = I['n21']+d['n21']+.9; print({k: (round(x, 2), round(x+d[k], 2)) for k, x in I.items()}, 'cierre', s4, 'total', round(D, 2))
FT = lambda n, s: ImageFont.truetype(n, s); O = []
def capa(txt, fu, y, sal, col=(255, 255, 255), b=9):
    im = Image.new('RGBA', (W, H)); g = ImageDraw.Draw(im)
    for i, l in enumerate(txt.split('\n')):
        assert g.textlength(l, font=fu) < W-70, 'no cabe: '+l
        g.text((W/2, y+i*fu.size*1.08), l, font=fu, fill=col+(255,), anchor='mm', stroke_width=b, stroke_fill=(24, 16, 40, 235))
    p = TMP+sal+'.png'; im.save(p); return p
for k, v in R['voces'].items():
    fr = v['tx']; n = sum(len(x)+4 for x in fr); a = I[k]
    for j, x in enumerate(fr): q = d[k]*(len(x)+4)/n; O.append((a, a+q+(.18 if j == len(fr)-1 else 0), capa(x, FT('pop.ttf', 66), 1440, f'{k}{j}', tuple(v.get('col', (255, 222, 120)))))); a += q
if R.get('titulo'): O.append((0, R['titulo'][1], capa(R['titulo'][0], FT('lil.ttf', R.get('titulo_t', 104)), R.get('titulo_y', 270), 'tit', b=15)))
if R.get('producto'):
    im = Image.new('RGBA', (W, H)); g = ImageDraw.Draw(im); f = FT('pop.ttf', 38); t = R['producto'][0]; w = g.textlength(t, font=f); assert w < 960
    g.rounded_rectangle((W/2-w/2-34, 1562, W/2+w/2+34, 1642), 40, fill=(24, 16, 40, 215)); g.text((W/2, 1602), t, font=f, fill=(255, 255, 255, 255), anchor='mm'); im.save(TMP+'prod.png'); O.append((R['producto'][1], s4, TMP+'prod.png'))
im = Image.new('RGBA', (W, H)); ImageDraw.Draw(im).text((54, 118), R.get('aviso', 'Imágenes creadas con IA'), font=FT('pop.ttf', 32), fill=(255, 255, 255, 225), stroke_width=3, stroke_fill=(0, 0, 0, 150)); im.save(TMP+'av.png'); O.append((0, s4, TMP+'av.png'))
# sonido
N = int(D*SR); bed, amb, fx = (np.zeros((N, 2)) for _ in range(3)); voz = np.zeros(N); t = 0; C = [f"{CL}/{c['f']}" for c in R['clips']]
for f, c in zip(C, R['clips']):
    x = leer(f, 'alimiter=limit=0.3')[int(c.get('a', 0)*SR):][:int(c['l']*SR)]*c.get('g', 1); e = int(.12*SR); x[:e] *= np.linspace(0, 1, e); x[-e:] *= np.linspace(1, 0, e); put(amb, x, t, 1)
    if t: put(fx, whoosh(.5, 3000), t-.25, .18)
    t += c['l']
hz = lambda m: 440*2**((m-69)/12)
def piz(m, dd=.4): t = tt(dd); w = hz(m); return (np.sin(2*np.pi*w*t)+.5*np.sin(4*np.pi*w*t)*np.exp(-t*10)+.2*np.sin(6*np.pi*w*t)*np.exp(-t*18))*np.exp(-t*(9 if dd < 1 else 2.4))*np.minimum(1, t*400)
if R.get('musica') == 'tierno': B, dd, A, MEL = .34, 1.6, [(48, 55, 64, 67), (45, 52, 60, 67), (41, 53, 60, 69), (43, 55, 62, 71)], [79, None, 76, None, 74, None, None, 72, 76, None, 72, None, 69, None, None, None, 77, None, 76, None, 72, None, 69, None, 74, None, None, 71, 67, None, None, None]
else: B, dd, A, MEL = .29, .4, [(48, 55, 60, 64), (45, 52, 60, 64), (50, 57, 62, 65), (43, 55, 59, 65)], [72, None, 71, 72, None, 67, None, None, 69, None, 68, 69, None, 64, None, None, 74, None, 73, 74, None, 69, 71, None, 71, None, 67, 71, 74, None, 79, None]
t = 0; i = 0; tierno = dd > 1
while t < D-1:
    c = A[(i//8) % 4]
    if tierno: put(bed, piz(c[[0, 1, 2, 3, 2, 3, 1, 2][i % 8]], dd), t, .3 if i % 8 == 0 else .16, .25*(i % 3-1))
    else:
        if i % 4 == 0: put(bed, piz(c[0], .6), t, .5)
        if i % 4 == 2: [put(bed, piz(m), t+j*.01, .17, -.3+.3*j) for j, m in enumerate(c[1:])]
        if i % 2: put(bed, lp(rng.normal(size=int(.04*SR)), 7000)*np.exp(-tt(.04)*90), t, .05, .4)
    if MEL[i % 32]: put(bed, piz(MEL[i % 32], dd), t, .2, .25)
    t += B; i += 1
[put(bed, piz(m, .9), D-1.0+j*.07, .3) for j, m in enumerate((60, 64, 67, 72))]
put(fx, whoosh(.6, 2500), s4-.3, .25); [put(fx, pluck(q), s4+.05+j*.1, .16) for j, q in enumerate((1047, 1319, 1568))]
for k, a in I.items(): x = V[k][:N-int(a*SR)]; voz[int(a*SR):int(a*SR)+len(x)] += x
ev = np.sqrt(np.convolve(voz**2, np.ones(8820)/8820, 'same')); dk = 1-.62*np.clip(ev/.05, 0, 1); bed /= np.abs(bed).max()
fin(bed*dk[:, None]*.30+amb*(.5+.5*dk)[:, None]+fx*.7+voz[:, None], D, TMP+'p.m4a', .7)
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-sseof', '-0.6', '-i', AQ+'/../../salida-3d/602.mp4', '-frames:v', '1', TMP+'cierre.png'], check=True)
E = f'scale={W}:{H}:force_original_aspect_ratio=increase:flags=lanczos,crop={W}:{H},unsharp=5:5:0.45,setsar=1,fps={FPS}'; n = len(C)
fc = [f"[{i}:v]"+(c['corte']+',' if c.get('corte') else '')+f"trim={c.get('a', 0)}:{c.get('a', 0)+c['l']},setpts=PTS-STARTPTS,{E}[c{i}]" for i, c in enumerate(R['clips'])]
fc += [f'[{n}:v]scale={W}:{H},setsar=1,fps={FPS},trim=0:{D-s4:.3f}[ce]', ''.join(f'[c{i}]' for i in range(n))+f'[ce]concat=n={n+1}:v=1:a=0,format=yuv420p[v0]']
inp = [x for c in C for x in ('-i', c)]+['-loop', '1', '-i', TMP+'cierre.png']
for i, (a, b, p) in enumerate(O): inp += ['-i', p]; fc.append(f"[v{i}][{i+n+1}:v]overlay=0:0:enable='between(t,{a:.3f},{b:.3f})'[v{i+1}]")
fc.append(f'[{len(O)+n+1}:a]loudnorm=I=-12.5:TP=-1.5:LRA=9,aresample=44100,volume=-0.8dB,alimiter=limit=0.78:level=false[m]')
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', *inp, '-i', TMP+'p.m4a', '-filter_complex', ';'.join(fc), '-map', f'[v{len(O)}]', '-map', '[m]', '-c:v', 'libx264', '-preset', 'medium', '-crf', '20', '-maxrate', '4600k', '-bufsize', '7M', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '160k', '-movflags', '+faststart', '-t', f'{D:.3f}', SAL], check=True)
mb = os.path.getsize(SAL)/1e6; print(SAL, round(mb, 1), 'MB', '¡PESA DE MÁS!' if mb > 19.5 else 'ok')
