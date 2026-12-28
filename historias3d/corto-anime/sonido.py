"""música y efectos hechos con código para el corto, con las voces encima. sonido.py salida.wav"""
import sys, subprocess, numpy as np; from scipy.signal import butter, sosfilt, fftconvolve; from tiempos import *
SR = 44100; N = int(TOTAL*SR); rng = np.random.default_rng(3); f = lambda m: 440*2**((m-69)/12); tt = lambda d: np.arange(int(d*SR))/SR; I = INI
def fil(x, a=None, b=None, o=2):
    if a and b: s = butter(o, [a, b], 'band', fs=SR, output='sos')
    elif a: s = butter(o, a, 'high', fs=SR, output='sos')
    else: s = butter(o, b, 'low', fs=SR, output='sos')
    return sosfilt(s, x)
def pon(B, x, t, g=1., p=0.):
    i = int(t*SR); 
    if i < 0: x = x[-i:]; i = 0
    n = min(len(x), len(B)-i)
    if n > 0: B[i:i+n, 0] += x[:n]*g*min(1, 1-p); B[i:i+n, 1] += x[:n]*g*min(1, 1+p)
seco, eco, fx, fe = (np.zeros((N, 2)) for _ in range(4))   # música directa, música al eco, efectos, efectos al eco
env = lambda d, a, r: np.minimum(1, tt(d)/a)*np.minimum(1, (d-tt(d))/r)
def coro(notas, d, a=.5, r=.8, br=1700, vib=5.2):
    t = tt(d); x = np.zeros((len(t)));
    for m in notas:
        for q in (-.055, -.02, .03, .06): w = f(m+q)*(1+.004*np.sin(2*np.pi*(vib+q*6)*t+m)); ph = 2*np.pi*np.cumsum(w)/SR; x += sum(np.sin(k*ph)/k for k in range(1, 9))
    y = fil(x, 480, 900)*1.3+fil(x, 1000, 1500)*.6+fil(x, 2300, 3000)*.30+fil(x, None, 420)*.5; return y/len(notas)*env(d, a, r)*.22
def metal(m, d, a=.05, r=.25, br=1.):
    t = tt(d); x = sum(np.sin(2*np.pi*f(m+q)*k*t+k*q*9)*(1/k**1.05)*np.minimum(1, t*(26/k)) for k in range(1, 12) for q in (-.04, .03)); return np.tanh(x*.55)*env(d, a, r)*.35*br
def cuerdas(notas, d, a=.35, r=.6, co=2600):
    t = tt(d); x = sum(2*((f(m+q)*t+.13*i+m*.37) % 1)-1 for m in notas for i, q in enumerate((-.07, -.02, .03, .08))); return fil(x, 120, co)/len(notas)*env(d, a, r)*.22
def flauta(m, d, m0=None):
    t = tt(d); g = m if m0 is None else m0+(m-m0)*np.minimum(1, t/.10); w = 2*np.pi*np.cumsum(f(g)*(1+.007*np.sin(2*np.pi*5.4*t)*np.minimum(1, t*3)))/SR; s = fil(rng.normal(size=len(t)), f(m)*.8, min(9000, f(m)*2.4)); return (np.sin(w)+.22*np.sin(2*w)+.06*np.sin(3*w)+.17*s)*env(d, .06, .14)*.5
def tepo(m): t = tt(.5); w = f(m); return (np.sin(2*np.pi*w*t)+.45*np.sin(2*np.pi*2.76*w*t)*np.exp(-t*30))*np.exp(-t*13)*.8
def marimba(m): t = tt(.9); w = f(m); return (np.sin(2*np.pi*w*t)+.33*np.sin(2*np.pi*4*w*t)*np.exp(-t*20)+.1*np.sin(2*np.pi*9.2*w*t)*np.exp(-t*45))*np.exp(-t*5.5)*.7
def camp(m, d=2.2): t = tt(d); w = f(m); return sum(a*np.sin(2*np.pi*w*k*t)*np.exp(-t*q) for k, a, q in ((1, 1, 1.8), (2.01, .5, 2.7), (3.02, .28, 4), (5.4, .13, 7)))*.45
def tambor(g=1., h=62): t = tt(1.1); return (np.sin(2*np.pi*(h*t+h*.16*(1-np.exp(-t*24))))*np.exp(-t*5.2)+fil(rng.normal(size=len(t)), None, 900)*np.exp(-t*34)*1.4)*g
def golpazo(d=3.2):
    t = tt(d); return np.tanh(2.2*(np.sin(2*np.pi*(38*t+16*(1-np.exp(-t*8))))*np.exp(-t*1.7)+fil(rng.normal(size=len(t)), None, 420)*np.exp(-t*3.2)*2.2+fil(rng.normal(size=len(t)), 900, 6000)*np.exp(-t*9)*.7))*.75
def soplo(d, a, b, pico=.5):
    """aire que pasa; a y b son los tonos del filtro al inicio y al fin"""
    n = int(d*SR); x = rng.normal(size=n); o = np.zeros(n); h = 2048; w = np.hanning(h*2); 
    for i in range(0, n, h): k = i/n; c = a*(b/a)**k; s = x[i:i+2*h]; s = np.pad(s, (0, 2*h-len(s))); y = fil(s*1., c*.6, min(c*1.7, 16000), 1)*w; m = min(2*h, n-i); o[i:i+m] += y[:m]
    u = np.linspace(0, 1, n); return .27*o*np.where(u < pico, (u/pico)**1.6, ((1-u)/(1-pico))**1.4)
def reves(d, notas): return (cuerdas(notas, d, .02, .02, 6000)+fil(rng.normal(size=int(d*SR)), 2500, 11000)*.16)*np.linspace(0, 1, int(d*SR))**2.6
def concha(m, d):
    """caracol soplado: arranca abajo, se asienta y vibra"""
    t = tt(d); g = m-3.2*np.exp(-t*9)+.12*np.sin(2*np.pi*5*t)*np.minimum(1, t); w = 2*np.pi*np.cumsum(f(g))/SR; x = sum(np.sin(k*w)*a for k, a in ((1, 1), (2, .85), (3, .6), (4, .42), (5, .27), (6, .16), (7, .10), (8, .06))); return np.tanh((x+fil(rng.normal(size=len(t)), 300, 2400)*.5*np.exp(-t*5))*.7)*env(d, .06, .5)*np.minimum(1, .75+t*.4)*.6
def ballena(d, a, b, c):
    t = tt(d); u = t/d; g = np.interp(u, [0, .3, .65, 1], [a, b, b, c]); w = 2*np.pi*np.cumsum(f(g)*(1+.012*np.sin(2*np.pi*6.3*t)))/SR; return fil((np.sin(w)+.6*np.sin(2*w+.4*np.sin(w*.5))+.35*np.sin(3*w)+.15*np.sin(5*w)), 90, 2800)*env(d, .35, .7)*.5
# ---------- ambiente ----------
v = fil(rng.normal(size=N), 160, 900)*(.55+.45*np.sin(2*np.pi*.13*np.arange(N)/SR)); e = np.interp(np.arange(N)/SR, [0, .8, I[3], I[6], I[7], I[8], I[10], I[10]+1, FIN, FIN+.4], [0, .9, .8, .5, .7, .6, .5, .30, .25, 0]); pon(fx, v*e, 0, .16, -.2); pon(fx, np.roll(v, 9000)*e, 0, .16, .2)
def grillo(t0, p): t = tt(.32); pon(fx, np.sin(2*np.pi*4300*t)*(np.sin(2*np.pi*31*t) > 0)*np.hanning(len(t)), t0, .012, p)
pon(fx, soplo(2.4, 260, 1100, .3), 0, .9)
[grillo(q, (-.7, .6)[i % 2]) for i, q in enumerate(np.arange(.3, I[3]+.6, .47))]
# ---------- música (re menor -> re mayor) ----------
pon(eco, cuerdas([38, 45, 50], I[3]+1.6, 1.8, .6, 900), 0, .60); pon(eco, cuerdas([62, 65, 69], 4.4, 2., 1.4, 2200), I[1]+1.0, .22)
for m, a, d, m0 in ((69, .45, .7, 65), (74, 1.15, .45, None), (72, 1.6, .28, None), (69, 1.88, 1.0, None), (67, 3.05, .4, None), (69, 3.45, 1.0, 67)): pon(eco, flauta(m, d, m0), I[1]+a, .15, .25)
pon(eco, cuerdas([62, 65, 72], 3.6, .9, .7, 2400), I[2], .26); [pon(eco, tepo(m), I[2]+a, .22, -.3) for m, a in ((62, .1), (62, .9), (65, 1.3), (62, 1.7), (62, 2.5), (69, 2.9), (67, 3.3))]
T0 = I[3]+1.35; pon(eco, reves(1.15, [50, 57, 62, 69]), T0-1.15, .55); pon(seco, concha(50, 2.7), T0, .50); pon(eco, concha(50, 2.7), T0, .42); pon(eco, concha(57, 2.2), T0+1.0, .22, .5); pon(fx, golpazo(1.6), T0, .42)
[pon(fe, concha(50, 1.4), I[4]+.45+.55*i, .16/(1+i), (-1)**i*.7) for i in range(3)]; pon(fx, soplo(2.4, 300, 2600, .25), I[4]-.05, 1.0)
for i in range(16): t = tt(.09); pon(fx, np.sin(2*np.pi*(2600+500*np.sin(i))*t+6*np.sin(2*np.pi*30*t))*np.hanning(len(t)), I[4]+.5+.09*i+rng.uniform(0, .05), .035, rng.uniform(-.8, .8))
# algo se mueve: tambores que se acercan
q = I[5]-.55; g = .28
while q < I[6]-.12: pon(seco, tambor(1), q, g); pon(eco, tambor(1), q, g*.35); q += max(.17, .52-.115*(q-I[5]+.55)); g += .035
pon(eco, cuerdas([38, 39, 45], 3.0, .8, .1, 1300), I[5]-.4, .62); pon(fe, ballena(1.9, 38, 43, 40), I[5]+.15, .55); pon(eco, reves(1.5, [50, 57, 62, 65, 69]), I[6]-1.5, .75); pon(fx, soplo(2.2, 120, 420, .6), I[5], 1.3)
# salto: coro, metales, tambores
def bloque(t, bajo, ac, mel, d, g=1.):
    pon(eco, coro(ac, d+.35, .10, .45), t, .95*g); pon(seco, cuerdas([bajo, bajo+12], d+.2, .04, .2, 900), t, .50*g); pon(eco, cuerdas([x+12 for x in ac], d+.3, .15, .4, 4200), t, .34*g); [pon(eco, metal(m, dd, br=1.), t+a, .30*g) for m, a, dd in mel]
def ritmo(t0, t1, b, g=1.):
    p = [1, 0, 0, .55, 0, .5, .85, 0, .4, .55, 0, .5]; i = 0; q = t0
    while q < t1-.02:
        k = p[i % 12]; k and (pon(seco, tambor(1, 58 if k > .8 else 84), q, .40*k*g), pon(eco, tambor(1, 58), q, .12*k*g)); pon(seco, fil(rng.normal(size=int(.06*SR)), 5000)*np.exp(-tt(.06)*60), q, (.06 if i % 3 else .10)*g, .35); q += b; i += 1
S = I[6]+.40; pon(fx, golpazo(), S, .85); b = 4.6/2
bloque(S, 38, [62, 65, 69, 74], ((62, 0, .55), (69, .575, .55), (74, 1.15, 1.1)), b); bloque(S+b, 34, [62, 65, 70, 74], ((74, 0, .55), (77, .575, .28), (76, .86, .28), (74, 1.15, 1.1)), b); ritmo(S, I[7]-.05, .1917)
pon(fe, ballena(3.4, 45, 57, 50), S+.35, .50, .2); pon(fx, soplo(2.8, 500, 3400, .3), S-.1, 1.2)
# ojo: todo se calla
t = I[7]; pon(eco, coro([57, 62, 66], 3.4, .5, .9), t, .42); pon(eco, cuerdas([38, 45], 3.5, .5, .8, 700), t, .5); [pon(eco, camp(m), t+a, .13, p) for m, a, p in ((78, .55, -.4), (81, .8, .3), (86, 1.05, -.2), (85, 1.75, .4), (81, 2.05, -.3), (78, 2.4, .2), (86, 2.75, 0))]; pon(fe, ballena(1.5, 33, 38, 36), t+.4, .50); pon(eco, reves(.9, [55, 62, 67, 71]), I[8]-.9, .5)
# vuelo sobre el pueblo
t = I[8]; b = 2.875/2; bloque(t, 43, [62, 67, 71, 74], ((74, 0, .24), (79, .24, .7), (78, .96, .22), (76, 1.2, .22)), b, .95); bloque(t+b, 45, [61, 64, 69, 73], ((81, 0, .7), (76, .72, .22), (78, .96, .22), (79, 1.2, .24)), b, .95); ritmo(t, I[9], b/6, .95); [pon(eco, marimba(m), t+i*b/6, .16, .3*(-1)**i) for i, m in enumerate((74, 79, 83, 79, 86, 83, 73, 76, 81, 76, 85, 81))]
pon(fx, soplo(2.9, 180, 900, .45), t, 2.4); pon(fx, soplo(1.6, 700, 2600, .4), t+.3, 1.0, .4); [pon(fx, fil(rng.normal(size=int(.05*SR)), 2500, 7500)*np.exp(-tt(.05)*70), t+.1+.075*i+rng.uniform(0, .03), .14, rng.uniform(-.8, .8)) for i in range(32)]; pon(fe, ballena(2., 50, 57, 45), t+.4, .35)
# coletazo
t = I[9]; T1 = t+1.25; pon(eco, cuerdas([45, 57, 61, 64, 67], 1.3, .1, .03, 3000), t, .55); [pon(seco, tambor(1, 70), t+a, .12+.30*a) for a in np.arange(0, 1.12, .0958)]; pon(eco, reves(1.2, [57, 64, 69, 73, 76]), T1-1.2, .85); pon(fx, soplo(.55, 400, 2600, .85), T1-.5, 1.6)
pon(fx, golpazo(3.6), T1, 1.05); pon(fx, soplo(1.8, 5200, 500, .08), T1, 1.5); D_ = FIN-T1
pon(eco, coro([62, 66, 69, 74, 78], 2.6, .05, 1.2), T1+.08, 1.0); pon(eco, cuerdas([38, 50, 57, 66, 74], 2.7, .05, 1.0, 5000), T1+.08, .65); [pon(eco, metal(m, dd), T1+a, .30) for m, a, dd in ((74, .1, .4), (78, .5, .4), (81, .9, .9))]; [pon(eco, camp(m, 1.6), T1+.12+.07*i, .10, -.6+.13*i) for i, m in enumerate((74, 78, 81, 86, 90, 93, 98, 102, 105))]
# buenos días: marimba y cuerdas claras
t = I[10]; b = .21; AC = [[38, 62, 66, 69], [43, 62, 67, 71], [45, 61, 64, 69], [38, 62, 66, 69]]; ME = [78, None, 81, 86, None, 85, 83, None, 79, 83, None, 81, 81, 79, 76, 73, None, 76, 78, None, None, 74, None, None]
n = int((TOTAL-t)/b); 
for i in range(n):
    q = t+i*b; c = AC[(i//6) % 4]; k = .8 if q < FIN-2.3 else .42
    if q > TOTAL-1.3: break
    if i % 6 == 0: pon(seco, tambor(.7, 66), q, .30*k); pon(eco, cuerdas(c[1:], 6*b+.4, .15, .4, 3200), q, .26*k); pon(seco, cuerdas([c[0]], 5*b, .02, .15, 700), q, .45*k)
    if i % 6 in (2, 4, 5): [pon(eco, marimba(m), q, .075*k, .4) for m in c[1:]]
    m = ME[i % 24]; m and (pon(seco, marimba(m), q, .20*k, -.15), pon(eco, flauta(m, b*1.5), q, .06*k, .2))
    pon(seco, fil(rng.normal(size=int(.05*SR)), 6000)*np.exp(-tt(.05)*60), q, .05*k, .3)
[pon(eco, camp(m, 1.5), TOTAL-1.35+.05*i, .12) for i, m in enumerate((62, 69, 74, 78, 81, 86))]; pon(seco, tambor(.8, 62), TOTAL-1.35, .35); pon(fe, ballena(1.6, 52, 60, 55), t+2.6, .16, -.5)
for i in range(9): u = tt(.11); pon(fx, np.sin(2*np.pi*(3000+900*np.sin(u*90+i))*u)*np.hanning(len(u)), t+.15+rng.uniform(0, 4.6), .035, rng.uniform(-.9, .9))
# ---------- sala, voces y mezcla ----------
n = int(2.6*SR); ir = rng.normal(size=(n, 2))*np.exp(-np.arange(n)/SR*2.7)[:, None]; ir = np.stack([fil(ir[:, i], 180, 5200, 1) for i in (0, 1)], -1); ir /= np.sqrt((ir**2).sum(0)); re = lambda x: np.stack([fftconvolve(x[:, i], ir[:, i])[:N] for i in (0, 1)], -1)
mus = seco+eco*.62+re(eco)*.42+re(seco)*.06; efe = fx+fe*.45+re(fe)*.55+re(fx)*.10; voz = np.zeros(N)
def lee(r): return np.frombuffer(subprocess.run(['ffmpeg', '-v', 'error', '-i', r, '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True, check=True).stdout, np.float32).astype(float)
for r, a, _, q in VOZ: x = fil(lee(r), 75); x = x*(.16/np.sqrt(np.mean(x[np.abs(x) > .02]**2))); x = x+.35*fil(x, 2200, 5000, 1); x = np.tanh(x*1.15); i = int(a*SR); x = x[:N-i]; voz[i:i+len(x)] += x*(1.06 if q == 'l' else 1)
_r = lambda x, a, b: 20*np.log10(np.sqrt(np.mean(x[int(a*SR):int(b*SR)]**2))+1e-9)
for _n in INI: _b = INI.get(_n+1, FIN); print(_n, "musica %.1f efectos %.1f voz %.1f" % (_r(mus, INI[_n], _b), _r(efe, INI[_n], _b), _r(voz, INI[_n], _b)))
du = np.convolve(np.abs(voz), np.ones(int(.22*SR))/int(.22*SR), 'same'); du = 1/(1+np.minimum(du/.03, 1)*1.5); vr = np.repeat(voz[:, None], 2, 1)
cu = np.interp(np.arange(N)/SR, [0, T0-.10, T0, T1-.07, T1-.069, T1-.001, T1, TOTAL], [1, 1, 1, 1, .0, .0, 1, 1])
m = (mus*.80*du[:, None]+efe*.62*(.45+.55*du[:, None]))*cu[:, None]+vr*1.25+re(vr)*.045; m = np.tanh(m*.95); k = int(.45*SR); m[-k:] *= np.linspace(1, 0, k)[:, None]; k = int(.15*SR); m[:k] *= np.linspace(0, 1, k)[:, None]
subprocess.run(['ffmpeg', '-y', '-v', 'error', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', sys.argv[1]], input=m.astype(np.float32).tobytes(), check=True)
