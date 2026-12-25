"""música y efectos propios del 901, con las voces encima. sonido901.py salida.wav"""
import json, os, sys; A = os.path.dirname(os.path.abspath(__file__)); sys.path.insert(0, A)
exec(open(A+'/../sonido.py').read().split('# uso:')[0]); from tiempos901 import lee
J = json.load(open(A+'/tiempos901.json')); B = J['b']; CI = 4.6; D = B['fin']+CI; N = int(D*SR); bed = np.zeros((N, 2)); fx = np.zeros((N, 2)); f = lambda m: 440*2**((m-69)/12)
def marimba(m): t = tt(.7); w = f(m); return (np.sin(2*np.pi*w*t)+.35*np.sin(2*np.pi*4*w*t)*np.exp(-t*22)+.10*np.sin(2*np.pi*9.2*w*t)*np.exp(-t*45))*np.exp(-t*7)
def caj(m): t = tt(1.4); w = f(m); return (np.sin(2*np.pi*w*t)+.3*np.sin(2*np.pi*3*w*t)*np.exp(-t*9))*np.exp(-t*3.6)
def cuerda(m, d=.9):
    n = int(SR/f(m)); y = np.zeros(int(d*SR)); y[:n] = lp(rng.uniform(-1, 1, n), 5000); from_ = n+1
    for i in range(from_, len(y), n): k = min(n, len(y)-i); y[i:i+k] = .497*(y[i-n:i-n+k]+y[i-n-1:i-n-1+k])
    return y*np.minimum(1, (d-tt(d))*20)
def bajo(m): t = tt(.55); return (np.sin(2*np.pi*f(m)*t)+.25*np.sin(4*np.pi*f(m)*t))*np.exp(-t*4.5)*np.minimum(1, t*90)
def pad(ch, d): t = tt(d); e = np.minimum(1, t/.6)*np.minimum(1, (d-t)/.7); return lp(sum(np.sin(2*np.pi*f(m)*t*(1+q)) for m in ch for q in (-.0024, .002)), 1900)*e
sh = lambda k=26: lp(rng.normal(size=int(.09*SR)), 9000)*np.exp(-tt(.09)*k*1.6)
def bombo(): t = tt(.28); return np.sin(2*np.pi*(52*t+9*(1-np.exp(-t*28))))*np.exp(-t*13)
def palma():
    o = np.zeros(int(.14*SR))
    for d in (0, .011, .023): x = lp(rng.normal(size=int(.10*SR)), 3200)*np.exp(-tt(.10)*42); k = int(d*SR); o[k:k+len(x)] += x
    return o
# compás de 6/8 alegre en sol mayor; capas que se suman con cada paso
C = [[43, 59, 62, 67], [48, 60, 64, 67], [45, 60, 64, 69], [50, 60, 62, 66]]; M1 = [71, 74, 79, 78, None, 74, 76, 79, 76, 72, None, 76, 74, 72, 69, 72, None, 76, 74, None, 78, 74, None, None]; M2 = [79, None, 83, 86, None, 83, 84, 83, 79, 76, None, 79, 81, None, 84, 88, None, 84, 86, 84, 81, 78, None, 74]
c8 = .195; ini = B['azotea']; pt = {n: i for i, n in enumerate(('azotea', 'personajes', 'color', 'plantas', 'sol', 'viento', 'papel', 'luz', 'chema', 'cielo', 'final'))}
def capa(t): return max([pt[n] for n in pt if B[n] <= t+.05], default=-1)
i = 0; t = .0
while t < B['fin']+.6:
    k = capa(t); c = C[(i//6) % 4]; p = i % 6; hush = pt['papel'] == k; full = t < ini or k >= pt['viento'] and not hush; rit = 0 if hush else 1
    if rit and p == 0: put(bed, bajo(c[0]), t, .30 if k >= 2 or t < ini else .20)
    if rit and p == 4: put(bed, bajo(c[0]+7), t, .17)
    if rit and (k >= 1 or t < ini) and p in (2, 3, 5): [put(bed, cuerda(m, .45), t+j*.008, .16, .35) for j, m in enumerate(c[1:])]
    if rit and (k >= 3 or t < ini): put(bed, sh(), t, .10 if p in (0, 3) else .055, -.4)
    if rit and (k >= 2 or t < ini) and p == 0: put(bed, bombo(), t, .42)
    if full and p in (3,): put(bed, palma(), t, .20, .15)
    if (k >= 4 or t < ini) and p == 0: put(bed, pad(c[1:], c8*6+.7), t, .014 if not hush else .020)
    m = (M2 if k >= pt['chema'] else M1)[i % 24]
    if m and rit and (k >= 2 or t < ini): put(bed, marimba(m), t, .17, -.2); full and put(bed, caj(m+12), t, .035, .3)
    if hush and p in (0, 2, 4): put(bed, caj([79, 83, 86, 90, 91, 95][(i//2) % 6]), t, .06, .3*(-1)**i)
    t += c8; i += 1
[put(bed, caj(m), B['fin']+.7+j*.05, .10) for j, m in enumerate((67, 71, 74, 79, 83, 86))]; put(bed, bajo(43), B['fin']+.7, .3)
for x0, d in ((B['fin']+1.3, CI-1.5),): put(bed, pad([59, 62, 67, 71], d), x0, .022)
# efectos
w = lambda a, d, k, g, p=0: put(fx, whoosh(d, k), a, g, p)
for a in (.05, 1.4, 2.5): w(a, .8, 2600, .16)
a = B['azotea']; put(fx, boom()[:int(.8*SR)], a, .16); [put(fx, pop(float(rng.uniform(130, 420))), a+.05+.085*j, .30, float(rng.uniform(-.7, .7))) for j in range(16)]; w(a+1.0, 1.6, 700, .4); [put(fx, pop(q), a+d, .6) for q, d in ((90, 1.55), (110, 2.35), (85, 2.9))]
a = B['personajes']; [(put(fx, pop(q), a+d, .8), put(fx, caj(m), a+d, .10)) for q, d, m in ((95, .46, 74), (130, .66, 81))]
for n, d in (('color', .0), ('sol', .1)): a = B[n]+d; w(a, 1.1, 4200, .45); [put(fx, caj(m), a+.1+j*.075, .055, -.5+.1*j) for j, m in enumerate((74, 78, 81, 83, 86, 90, 93, 95, 98))]
a = B['plantas']; [put(fx, pop(float(rng.uniform(280, 900))), a+.08+.075*j, .26, float(rng.uniform(-.8, .8))) for j in range(24)]; x = tt(.42); put(fx, np.sin(2*np.pi*(620*x+160*np.sin(np.pi*x/.42)))*np.hanning(len(x))*(1+.4*np.sin(2*np.pi*3*620*x)), a+2.15, .06, .3)
a = B['viento']; w(a, 2.0, 900, .55); w(a+.9, 1.6, 1300, .28, .5)
a = B['papel']; w(a+.35, .7, 2600, .30); [put(fx, lp(rng.normal(size=int(.05*SR)), 5000)*np.exp(-tt(.05)*50), a+.5+.075*j, .16, .3*(-1)**j) for j in range(10)]; m_ = a+1.45; [put(fx, caj(m), m_+j*.045, .085, -.6+.12*j) for j, m in enumerate((79, 83, 86, 90, 91, 95, 98, 102, 103))]; put(fx, boom()[:int(.9*SR)], m_-.05, .12); w(m_-.5, .8, 5200, .35)
def zumba(d, g, a, p=0): x = tt(d); put(fx, (.6*np.sin(2*np.pi*88*x+1.5*np.sin(2*np.pi*6*x))+lp(rng.normal(size=len(x)), 700))*(.6+.4*np.sin(2*np.pi*29*x))*np.minimum(1, x*4)*np.minimum(1, (d-x)*4), a, g, p)
zumba(B['luz']-m_, .10, m_); zumba(B['chema']-B['luz'], .07, B['luz'], -.5); zumba(1.6, .06, B['chema']+.2, .4)
a = B['cielo']; d = B['final']-a; w(a, 1.8, 1500, .4); [put(fx, pop(150), a+q+.37, .35) for q in np.arange(0, d-.3, 1/1.35)]; [put(fx, caj(m), B['final']+j*.06, .05, .3) for j, m in enumerate((86, 91, 95))]
w(B['fin']-.2, .6, 3000, .3)
# voces
voz = np.zeros(N)
def norma(x): x = x-lp(x, 70); e = np.sqrt(np.mean(x[np.abs(x) > .02]**2)); return np.tanh(x*(.15/e)*1.1)
for k, a, d in J['voz']: x = norma(lee(k)); i = int(a*SR); voz[i:i+len(x)] += x*(1.12 if k in ('09', '10', '11') else 1)
for q, a in (('n12', B['fin']-4.35), ('n22', B['fin']+.25)):
    x = np.frombuffer(subprocess.run(['ffmpeg', '-v', 'error', '-i', A+f'/../voces/cierre/{q}.wav', '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True).stdout, np.float32); i = int(a*SR); x = norma(x)[:N-i]; voz[i:i+len(x)] += x
du = np.convolve(np.abs(voz), np.ones(int(.16*SR))/int(.16*SR), 'same'); du = 1/(1+np.minimum(du/.035, 1.0)*1.15)
m = bed*1.05*du[:, None]+fx*.62*(.5+.5*du[:, None])+voz[:, None]*1.25; m = np.tanh(m*1.02); n = int(.5*SR); m[-n:] *= np.linspace(1, 0, n)[:, None]
subprocess.run(['ffmpeg', '-y', '-v', 'error', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', sys.argv[1]], input=m.astype(np.float32).tobytes(), check=True)
