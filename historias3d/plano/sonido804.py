"""sonido804.py 804: música distinta por capítulo, efectos y voces. Usa las piezas de sonido.py."""
import sys, json, os
I = sys.argv[1]; T = json.load(open(f'tiempos{I}.json')); os.chdir('..'); exec(open('sonido.py').read().split('# uso:')[0]); os.chdir('plano')
D = T['D']; N = int(D*SR); F_ = T['frases']; E = {e['n']: (e['a'], e['b']) for e in T['escenas']}; bed = np.zeros((N, 2)); fx = np.zeros((N, 2)); f = lambda m: 440*2**((m-69)/12)
def pad(ch, d, k=1500): t = tt(d); e = np.minimum(1, t/1.1)*np.minimum(1, (d-t)/1.3); return lp(sum(np.sin(2*np.pi*f(m)*t*(1+q))+.3*np.sin(4*np.pi*f(m)*t*(1+q)) for m in ch for q in (-.002, .0021)), k)*e
def caja(m): t = tt(1.4); w = f(m); return (np.sin(2*np.pi*w*t)+.3*np.sin(6*np.pi*w*t)*np.exp(-t*9))*np.exp(-t*3.6)
def bajo(m, d=.7): t = tt(d); return (np.sin(2*np.pi*f(m)*t)+.35*np.sin(4*np.pi*f(m)*t))*np.exp(-t*3.6)*np.minimum(1, t*80)
def pizz(m): return pluck(f(m))
def rim(): t = tt(.07); return np.sin(2*np.pi*1700*t)*np.exp(-t*90)+lp(rng.normal(size=len(t)), 5000)*np.exp(-t*110)*.5
def escoba(): t = tt(.16); return lp(rng.normal(size=len(t)), 7500)*np.exp(-t*24)
MIS = [[50, 57, 62, 65], [46, 53, 58, 65], [43, 55, 58, 62], [45, 52, 57, 61]]; DUL = [[48, 55, 60, 64], [45, 52, 57, 60], [41, 53, 57, 60], [43, 55, 59, 62]]; ALE = [[48, 55, 64, 67], [53, 57, 60, 69], [50, 57, 62, 65], [43, 55, 59, 65]]; LAB = [[50, 57, 62, 64], [50, 57, 60, 65], [48, 55, 60, 64], [46, 53, 58, 62]]
def tramo(n, ac, neg, pd=1, cj=None, pz=0, bj=0, rm=0, es=0):
    a, b = E[n]; t = a; i = 0; r = np.random.default_rng(len(n)+int(a))
    while t < b-.05:
        c = ac[(i//8) % len(ac)]
        if i % 8 == 0 and pd: put(bed, pad(c, min(8*neg/2+1.2, b-t+1.0)), t, .045*pd)
        if bj and i % 4 == 0: put(bed, bajo(c[0]-(12 if c[0] > 47 else 0)+(7 if i % 8 == 4 else 0)), t, .15*bj)
        if pz and i % 8 in (0, 3, 6): put(bed, pizz(c[1+(i//3) % 3]+12), t, .075*pz, .25)
        if pz and i % 8 in (2, 5): put(bed, pizz(c[2]+24), t, .045*pz, -.35)
        if cj and cj[i % len(cj)] is not None and i % 2 == 0: put(bed, caja(c[cj[i % len(cj)] % 4]+12*(1+cj[i % len(cj)]//4)), t, .085, -.2)
        if rm and i % 4 == 2: put(bed, rim(), t, .05*rm, .1)
        if es: put(bed, escoba(), t, (.028 if i % 2 == 0 else .016)*es, .35 if i % 2 else -.35)
        t += neg/2; i += 1
A = [3, None, 5, None, 6, None, 7, None, 5, None, 3, None, 2, None, 1, None]; B = [7, None, None, None, 6, None, None, None, 5, None, None, None, 3, None, None, None]
MEX = [[48, 55, 60, 64], [43, 55, 59, 62], [48, 55, 60, 67], [41, 53, 57, 60]]; ALT = [[50, 57, 62, 66], [47, 54, 59, 62], [43, 55, 59, 62], [45, 57, 61, 64]]
# cada capítulo con su propio aire: (acordes, pulso, colchón, melodía, pizzicato, bajo, aro, escobilla)
AIR = {0: (ALE, .42, .8, A, 1, 1, 1, 1), 1: (LAB, .48, .8, B, 1, .9, .8, .7), 2: (ALT, .40, .7, A, 1, 1, 1, 1), 3: (DUL, .48, .9, A, .8, .8, .6, .6), 4: (MIS, .50, .9, B, .9, 1, .8, .5), 5: (ALT, .52, 1, A, .6, .7, .4, .6), 6: (ALE, .40, .7, A, 1, 1.1, 1, 1), 7: (LAB, .44, .7, B, 1.1, 1, 1, .8), 8: (DUL, .44, .9, A, .9, .9, .7, .8), 9: (ALT, .46, .9, B, .9, .8, .7, .7), 10: (MEX, .38, .7, A, 1.1, 1.1, 1, 1)}
def ding(): t = tt(1.8); return (np.sin(2*np.pi*1568*t)+.5*np.sin(2*np.pi*3140*t)*np.exp(-t*4))*np.exp(-t*2.6)
def golpe(): t = tt(.35); return np.sin(2*np.pi*(150*t-120*t*t))*np.exp(-t*12)
qf = np.random.default_rng(8); ES = T['escenas']; ant = -1
for i, e_ in enumerate(ES):
    n, a, b = e_['n'], e_['a'], e_['b']; c = int(n[1:-2]) if n[0] == 's' and len(n) > 3 else 0; c = c if n[0] == 's' and len(n[1:]) > 3 or (n[0] == 's' and n[1] != '0') else 0; ac, ne, pd, cj, pz, bj, rm, es = AIR[c]; tramo(n, ac, ne, pd, cj, pz, bj, rm, es)
    if i: put(fx, whoosh(.45, 1500+300*(i % 4)), a-.24, .16, .4*(-1)**i)
    if c != ant and i: put(fx, golpe(), a, .5); [put(fx, caja(m), a+.05+.07*j, .12, -.4+.2*j) for j, m in enumerate((72, 76, 79, 84))]
    ant = c
    for _ in range(int((b-a)/2.6)): put(fx, pop(float(qf.uniform(200, 700))), a+float(qf.uniform(.5, b-a-.2)), .16, float(qf.uniform(-.7, .7)))
for w in T['palabras']:   # golpecito en cada exclamación y campanita en cada año
    if w['p'].endswith('!'): put(fx, pop(330), w['a'], .30, .3); put(fx, caja(88), w['a'], .05)
    if any(q.isdigit() for q in w['p']): put(fx, ding(), w['a'], .07)
import importlib; sys.path.insert(0, '.'); SRC = getattr(importlib.import_module('guion'+I), 'SRC', {}); voz = np.zeros(N); falta = []
for k, (a, b) in F_.items():
    r = SRC.get(k, f'../voces/{I}/{k}.wav')
    if not os.path.exists(r): falta.append(k); continue
    raw = subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', r, '-af', 'highpass=f=120,equalizer=f=280:t=q:w=1:g=-3,equalizer=f=2600:t=q:w=0.8:g=5,acompressor=threshold=-24dB:ratio=3:attack=6:release=110:knee=6', '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True).stdout; x = np.frombuffer(raw, np.float32); ee = np.sqrt(np.convolve(x**2, np.ones(2205)/2205, 'same')); x = x*(.20/np.sqrt(np.mean(ee[ee > ee.max()*.18]**2))); i = int(a*SR); x = x[:N-i]; voz[i:i+len(x)] += x
_c = np.cumsum(np.concatenate([np.zeros(4411), voz**2, np.zeros(4410)])); ev = np.sqrt(np.maximum((_c[8820:]-_c[:-8820])[:N], 0)/8820); dk = 1-.60*np.clip(ev/.05, 0, 1); bed /= np.abs(bed).max(); fx /= max(1, np.abs(fx).max()/1.1)
for i in range(3): put(fx, caja(84+4*i), E['cierre'][0]+1.0+i*.55, .16)
put(fx, pop(220), F_['022'][0], .4)
Fq = np.fft.rfftfreq(N, 1/SR); bed = np.stack([np.fft.irfft(np.fft.rfft(bed[:, c])/np.sqrt(1+(110/np.maximum(Fq, 1))**4), N) for c in (0, 1)], 1); bed /= np.abs(bed).max()
m = (bed*(1-.66*np.clip(ev/.05, 0, 1))[:, None]*.27+fx*(1-.45*np.clip(ev/.05, 0, 1))[:, None]*.36+voz[:, None]); n = int(.5*SR); m[-n:] *= np.linspace(1, 0, n)[:, None]; m = m.astype(np.float32); g = 0
# volumen para teléfono: -12 LUFS, pico -1.5 dBTP (GUIA.md, Sergio 24 dic)
for _ in range(5):
    F2 = f'volume={g:.2f}dB,aresample=176400,alimiter=limit={10**(-2.0/20):.4f}:attack=5:release=70:level=0,aresample={SR}'
    q = subprocess.run(['ffmpeg', '-hide_banner', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', '-af', F2+',ebur128', '-f', 'null', '-'], input=m.tobytes(), capture_output=True).stderr.decode(); lu = float(q[q.rindex('I:')+2:].split()[0]); g += -12-lu
    if abs(-12-lu) < .15: break
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', '-af', F2, '-ar', str(SR), '-c:a', 'aac', '-b:a', '192k', f'{I}.m4a'], input=m.tobytes(), check=True); print(I, 'sonido', D, 'LUFS', lu, 'faltan voces:', falta)
