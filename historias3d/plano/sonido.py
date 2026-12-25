"""sonido.py <id>: música y efectos propios (hechos por código) más las voces → <id>.m4a. El ambiente de cada escena sale de MUS y FX en sonido<id>_plan (aquí, plan de 801)."""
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
tramo('dulce_', MIS, .56, 1, B, .8, .7); tramo('bebe', DUL, .72, 1.1, A); tramo('fabrica', DUL, .50, .8, B, .9, .7, .7); tramo('barco', DUL, .54, 1, A, .3, .6); tramo('tubos', LAB, .46, .9, None, 1, 1, .8, .7)
tramo('bolsa', MIS, .60, 1.1, None, .7, .6); tramo('duda', MIS, .54, .8, None, 1, .8, .6); tramo('maiz', ALE, .40, .8, A, 1, 1, .9, 1); tramo('huevo', LAB, .46, .5, None, 1.1, .9, .7, .4); tramo('patente', LAB, .5, 1, B, .8, .9, .6, .6)
tramo('gigan', MIS, .52, .9, None, .9, 1.2, .8); tramo('rest', LAB, .44, .8, B, .9, 1, .8, .8); tramo('hogar', ALE, .42, .9, A, .9, 1, 1, 1); tramo('leyenda', MIS, .60, 1.1, B, .6, .6); tramo('monedas', MIS, .60, .8, None, .7, .5)
tramo('hoy', DUL, .60, 1, B, .4, .5); tramo('nino', DUL, .62, 1.3, A, .4, .8); tramo('final', DUL, .56, 1.1, A, .6, .8); tramo('cierre', ALE, .44, .9, A, 1, 1, .9, .8); [put(bed, caja(m), D-1.7+j*.07, .10) for j, m in enumerate((60, 64, 67, 72, 76))]
e = lambda n, k=0: E[n][0]+k; p = lambda k: F_[k][0]; XE = next((w['a'] for w in T['palabras'] if w['k'] == '15' and 'explot' in w['p']), F_['15'][0]+2)+.1 if '15' in F_ else 0
def gota(): t = tt(.12); return np.sin(2*np.pi*(500+900*t/.12)*t)*np.exp(-t*30)
def viento(d): return lp(rng.normal(size=int(d*SR)), 380)*np.sin(np.pi*tt(d)[:int(d*SR)]/d)
def chispa(d=.5): x = lp(rng.normal(size=int(d*SR)), 9000)*(rng.random(int(d*SR)) > .985)*6; return lp(x, 7000)
def zum(d, h=100): t = tt(d); return (np.sin(2*np.pi*h*t)+.5*np.sin(4*np.pi*h*t)+.25*np.sin(6*np.pi*h*t))*np.minimum(1, t*3)*np.minimum(1, (d-t)*4)
def ding(): t = tt(1.8); return (np.sin(2*np.pi*1568*t)+.5*np.sin(2*np.pi*3140*t)*np.exp(-t*4))*np.exp(-t*2.6)
def clic(h=1300): return pop(h)
for n in ('bebe', 'fabrica', 'barco', 'tubos', 'bolsa', 'duda', 'maiz', 'huevo', 'patente', 'gigan', 'rest', 'hogar', 'leyenda', 'monedas', 'hoy', 'nino', 'final', 'cierre'): put(fx, whoosh(.45, 1500), E[n][0]-.24, .16)
put(fx, whoosh(.6, 2500), .1, .2); [put(fx, gota(), 1.4+i*.62, .16, .3*(-1)**i) for i in range(int((E['dulce_'][1]-1.6)/.62))]; [put(fx, pop(500+120*i), p('02')+.12*i, .22) for i in range(3)]
put(fx, viento(E['bebe'][1]-e('bebe')), e('bebe'), .30); [put(fx, pop(150), p('04')-.1+i*.26, .10) for i in range(6)]
for t in np.arange(e('fabrica')+.1, p('06')-.4, .455): put(fx, pop(120), t, .28, .3); put(fx, clic(900), t+.2, .10, .4)
put(fx, chispa(.8), p('06')+1.3, .5); put(fx, ding(), p('06')+1.65, .06)
[put(fx, viento(3.4), e('barco')+i*2.9, .45, .4*(-1)**i) for i in range(max(1, int((E['barco'][1]-e('barco'))/2.9)))]
for i, g in enumerate('.-. .- -.. .. ---'.replace(' ', '  ')):
    if g != ' ': d = .06 if g == '.' else .17; put(fx, np.sin(2*np.pi*720*tt(d))*np.hanning(int(d*SR)), e('barco')+.5+i*.16, .06, .4)
[put(fx, np.sin(2*np.pi*1100*tt(.5))*np.exp(-tt(.5)*7), e('tubos')+.3+i*2.86, .10) for i in range(2)]; put(fx, whoosh(.5, 3000), e('tubos')+.45*(p('09')-e('tubos')), .3); put(fx, zum(p('09')-e('tubos')-2), e('tubos')+2.2, .035)
[put(fx, pop(200), t, .20, .3) for t in np.arange(p('09')+.2, E['tubos'][1]-2.9, .7)]; [put(fx, clic(700+40*(i % 4)), t, .14, .3*(-1)**i) for i, t in enumerate(np.arange(E['tubos'][1]-2.4, E['tubos'][1]-.2, .16))]
for n in ('bolsa', 'maiz', 'huevo'): put(fx, zum(E[n][1]-E[n][0]), E[n][0], .030)
put(fx, whoosh(.5, 2500), p('11')+1.0, .25); [put(fx, gota(), p('11')+1.7+i*.33, .2) for i in range(5)]; put(fx, whoosh(.4, 3500), e('duda')+1.75, .25); [put(fx, gota(), e('duda')+.5+i*.7, .16) for i in range(6)]; put(fx, pop(600), p('13')+1.9, .4)
a, b = E['maiz']; q = np.random.default_rng(5); k = a+.40*(b-a); [put(fx, pop(float(q.uniform(260, 620))), k+float(q.random())**.7*(b-k-.1), .34, float(q.uniform(-.8, .8))) for _ in range(70)]
put(fx, np.sin(2*np.pi*(300*tt(1.3)+240*tt(1.3)**2))*np.linspace(0, 1, int(1.3*SR))**2, XE-1.3, .05); x = XE; put(fx, boom()[:int(.6*SR)], x, .30); put(fx, lp(rng.normal(size=int(.3*SR)), 2600)*np.exp(-tt(.3)*14), x, .8); [put(fx, gota(), x+.3+i*.17, .2, .3) for i in range(4)]
[put(fx, lp(rng.normal(size=int(.22*SR)), 3800)*np.hanning(int(.22*SR)), e('patente')+.4+i*.38, .16) for i in range(6)]; put(fx, pop(90), e('patente')+2.95, 1.0); put(fx, pop(240), e('patente')+2.96, .4)
put(fx, whoosh(.5, 1200), e('gigan')+.45, .4); put(fx, boom()[:int(.9*SR)], e('gigan')+.93, .40); put(fx, zum(E['gigan'][1]-p('18')), p('18'), .045); put(fx, viento(E['gigan'][1]-p('18')), p('18'), .15); [put(fx, caja(88+[0, 3, 7, 10][i % 4]), p('18')+2.6+i*.09, .05, float(q.uniform(-.7, .7))) for i in range(20)]
put(fx, zum(E['rest'][1]-e('rest')), e('rest'), .025); put(fx, ding(), e('rest')+1.3, .07); [put(fx, pop(130), e('rest')+1.9+i*.26, .12) for i in range(6)]; put(fx, pop(110), E['rest'][1]-1.25, .8); put(fx, np.sign(np.sin(2*np.pi*150*tt(.35)))*np.exp(-tt(.35)*5), E['rest'][1]-1.2, .06)
put(fx, clic(500), e('hogar')+1.95, .35); put(fx, whoosh(.5, 2000), p('21')+.9, .3); put(fx, pop(170), p('21')+1.35, .5); put(fx, ding(), p('21')+1.6, .07); [put(fx, pop(140), p('21')+2.0+i*.52, .16) for i in range(4)]
put(fx, lp(rng.normal(size=int(.35*SR)), 3000)*np.hanning(int(.35*SR)), e('leyenda')+.2, .2); put(fx, whoosh(.9, 3500), p('23')-1.7, .16); [put(fx, pop(170+20*i), p('23')+.2+.3*i, .22) for i in range(4)]
k = E['monedas'][0]+max(.8, E['monedas'][1]-E['monedas'][0]-1.9); [put(fx, caja(m), k+.66+i*.45, .20) for i, m in enumerate((93, 97))]
a, b = E['hoy']; put(fx, np.sin(2*np.pi*1900*tt(.09))*np.hanning(int(.09*SR)), a+.72, .22); put(fx, zum(b-a-1.5, 120), a+.8, .07); put(fx, ding(), b-.75, .30); put(fx, whoosh(.9, 3200), e('nino')+.5*(E['nino'][1]-e('nino')), .18)
a, b = E['final']; put(fx, zum(b-a-.8, 120), a, .05); [put(fx, pop(float(q.uniform(300, 600))), a+1.6+float(q.random())*2.5, .22, float(q.uniform(-.6, .6))) for _ in range(12)]
import importlib; sys.path.insert(0, '.'); SRC = getattr(importlib.import_module('guion'+I), 'SRC', {}); voz = np.zeros(N); falta = []
for k, (a, b) in F_.items():
    r = SRC.get(k, f'../voces/{I}/{k}.wav')
    if not os.path.exists(r): falta.append(k); continue
    raw = subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', r, '-af', 'highpass=f=120,equalizer=f=280:t=q:w=1:g=-3,equalizer=f=2600:t=q:w=0.8:g=5,acompressor=threshold=-24dB:ratio=3:attack=6:release=110:knee=6', '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True).stdout; x = np.frombuffer(raw, np.float32); ee = np.sqrt(np.convolve(x**2, np.ones(2205)/2205, 'same')); x = x*(.20/np.sqrt(np.mean(ee[ee > ee.max()*.18]**2))); i = int(a*SR); x = x[:N-i]; voz[i:i+len(x)] += x
ev = np.sqrt(np.convolve(voz**2, np.ones(8820)/8820, 'same')); dk = 1-.60*np.clip(ev/.05, 0, 1); bed /= np.abs(bed).max(); fx /= max(1, np.abs(fx).max()/1.1)
for i in range(3): put(fx, caja(84+4*i), E['cierre'][0]+1.0+i*.55, .16)
put(fx, pop(220), p('29'), .4)
Fq = np.fft.rfftfreq(N, 1/SR); bed = np.stack([np.fft.irfft(np.fft.rfft(bed[:, c])/np.sqrt(1+(110/np.maximum(Fq, 1))**4), N) for c in (0, 1)], 1); bed /= np.abs(bed).max()
m = (bed*(1-.66*np.clip(ev/.05, 0, 1))[:, None]*.27+fx*(1-.45*np.clip(ev/.05, 0, 1))[:, None]*.36+voz[:, None]); n = int(.5*SR); m[-n:] *= np.linspace(1, 0, n)[:, None]; m = m.astype(np.float32); g = 0
# volumen para teléfono: -12 LUFS, pico -1.5 dBTP (GUIA.md, Sergio 24 dic)
for _ in range(5):
    F2 = f'volume={g:.2f}dB,aresample=176400,alimiter=limit={10**(-2.0/20):.4f}:attack=5:release=70:level=0,aresample={SR}'
    q = subprocess.run(['ffmpeg', '-hide_banner', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', '-af', F2+',ebur128', '-f', 'null', '-'], input=m.tobytes(), capture_output=True).stderr.decode(); lu = float(q[q.rindex('I:')+2:].split()[0]); g += -12-lu
    if abs(-12-lu) < .15: break
subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', '-af', F2, '-ar', str(SR), '-c:a', 'aac', '-b:a', '192k', f'{I}.m4a'], input=m.tobytes(), check=True); print(I, 'sonido', D, 'LUFS', lu, 'faltan voces:', falta)
