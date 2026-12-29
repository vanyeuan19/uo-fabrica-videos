"""(dentro de cNN) música, efectos y voces. Los instrumentos vienen de corto-anime/sonido.py; la partitura, de cNN/musica.py"""
import os, sys; sys.path.insert(0, os.getcwd()); from tiempos import *
_s = open(AQ+'/sonido.py').read(); exec(_s[:_s.index('# ---------- ambiente')]); X = lambda n, a=0: I[n]+a; VOZ = [v for v in VOZ if os.path.exists(v[0])]
Z = lambda n: I[n]+dict((a, b) for a, b, _ in PLANOS)[n]   # fin del plano
def viento(L): v = fil(rng.normal(size=N), 160, 900)*(.55+.45*np.sin(2*np.pi*.13*np.arange(N)/SR)); e = np.interp(np.arange(N)/SR, *zip(*L)); pon(fx, v*e, 0, .16, -.2); pon(fx, np.roll(v, 9000)*e, 0, .16, .2)
def grillos(a, b, g=1.):
    for i, q in enumerate(np.arange(a, b, .47)): t = tt(.32); pon(fx, np.sin(2*np.pi*4300*t)*(np.sin(2*np.pi*31*t) > 0)*np.hanning(len(t)), q, .012*g, (-.7, .6)[i % 2])
def lluvia(a, b, g=1.):
    d = b-a; x = fil(rng.normal(size=int(d*SR)), 1400, 7500)*env(d, .5, .5); pon(fx, x, a, .035*g, -.3); pon(fx, np.roll(x, 7000), a, .035*g, .3); n = int(d*16)
    for q in rng.uniform(a, b-.1, n): t = tt(.05); h = rng.uniform(900, 2600); pon(fe, np.sin(2*np.pi*h*t*(1+t*3))*np.exp(-t*90), q, .05*g, rng.uniform(-.8, .8))
def murmullo(a, b, g=1.):
    d = b-a; t = tt(d); x = sum(fil(rng.normal(size=len(t)), h, h*1.5)*(.5+.5*np.sin(2*np.pi*q*t+q*7)) for h, q in ((240, 2.3), (420, 3.1), (700, 2.7), (1100, 3.7))); pon(fe, x*env(d, .3, .4), a, .10*g)
def bloque(t, bajo, ac, mel, d, g=1.):
    pon(eco, coro(ac, d+.35, .10, .45), t, .95*g); pon(seco, cuerdas([bajo, bajo+12], d+.2, .04, .2, 900), t, .50*g); pon(eco, cuerdas([x+12 for x in ac], d+.3, .15, .4, 4200), t, .34*g); [pon(eco, metal(m, dd, br=1.), t+a, .30*g) for m, a, dd in mel]
def ritmo(t0, t1, b, g=1.):
    p = [1, 0, 0, .55, 0, .5, .85, 0, .4, .55, 0, .5]; i = 0; q = t0
    while q < t1-.02:
        k = p[i % 12]; k and (pon(seco, tambor(1, 58 if k > .8 else 84), q, .40*k*g), pon(eco, tambor(1, 58), q, .12*k*g)); pon(seco, fil(rng.normal(size=int(.06*SR)), 5000)*np.exp(-tt(.06)*60), q, (.06 if i % 3 else .10)*g, .35); q += b; i += 1
def llamada(t, m=50, d=2.7, g=1.): pon(seco, concha(m, d), t, .50*g); pon(eco, concha(m, d), t, .42*g); pon(eco, concha(m+7, d*.8), t+d*.35, .22*g, .5); pon(fx, golpazo(1.4), t, .30*g)
def lejos(t, m=47, d=3., g=1.): x = fil(concha(m, d), 80, 620); pon(fe, x, t, .62*g, -.1); pon(eco, x, t, .5*g, .15)
def glu(t0, n=5, g=.2, f0=620):
    for i in range(n): t = tt(.075); w = f0*(1-.05*i)*(1+.55*np.sin(np.pi*t/.075)); x = np.sin(2*np.pi*np.cumsum(w)/SR); x = np.tanh(3*x)*np.hanning(len(t)); pon(fx, fil(x, 400, 3200), t0+.085*i, g*(1-.10*i), .2)
def pasos(a, b, c=.27, g=.3):
    for q in np.arange(a, b, c): pon(fx, fil(rng.normal(size=int(.07*SR)), 200, 1500)*np.exp(-tt(.07)*55), q, g)
def toc(t, g=.35, h=380): x = np.sin(2*np.pi*h*tt(.12))*np.exp(-tt(.12)*45)+fil(rng.normal(size=int(.12*SR)), 500, 2500)*np.exp(-tt(.12)*60); pon(fx, x, t, g); pon(fe, x, t, g*.3)
def campanada(t, g=.3, m=50): [pon(eco, camp(m+d, 3.2), t, g*k) for d, k in ((0, 1), (7, .45), (12, .4), (15.4, .25))]
def tictac(a, b, c=.5, g=.12):
    for i, q in enumerate(np.arange(a, b, c)): toc(q, g, 1500 if i % 2 else 1150)
ACM = [[50, 62, 65, 69], [46, 62, 65, 70], [43, 62, 67, 70], [45, 61, 64, 69]]; ACA = [[50, 62, 66, 69], [43, 62, 67, 71], [47, 62, 66, 71], [45, 61, 64, 69]]
def platica(a, b, g=1., A=ACM, c=1.36):
    q = a; i = 0
    while q < b-.4: k = A[i % 4]; d = min(c, b-q); pon(eco, cuerdas(k[1:], d+.4, .3, .5, 1800), q, .17*g); pon(seco, tepo(k[0]), q, .20*g, -.2); [pon(eco, marimba(m), q+c*u, .085*g, .3) for m, u in ((k[1]+12, .25), (k[2]+12, .5), (k[3]+12, .75)) if c*u < d]; q += c; i += 1
def triste(a, b, g=1., A=((50, 57, 60, 65), (46, 58, 62, 65), (45, 57, 61, 64), (43, 55, 58, 62)), mel=(69, 65, 67, 64), c=3.):
    q = a; i = 0
    while q < b-.5: d = min(c, b-q); pon(eco, cuerdas(list(A[i % 4]), d+.7, .7, .8, 1500), q, .27*g); pon(eco, flauta(mel[i % 4], min(1.1, d), mel[i % 4]-2), q+.3, .10*g, .2); q += c; i += 1
def misterio(a, b, g=1.):
    q = a; i = 0
    while q < b-.4: d = min(4., b-q); pon(eco, cuerdas([38, 45], d+.6, 1., .8, 600), q, .45*g); pon(eco, coro([62+(i % 2), 69], d+.4, 1.2, .9), q, .28*g); [pon(eco, camp(m, 2.), q+u, .06*g, p) for m, u, p in ((81, .5, -.5), (77, 1.3, .4), (84, 2.4, -.2)) if u < d]; q += 4; i += 1
def alegre(a, b, g=1., c=.21, A=ACA):
    ME = [74, None, 78, 81, None, 78, 79, None, 83, 81, 79, None, 78, 76, 74, None, 76, 78, 76, None, 73, 69, None, None]; q = a; i = 0
    while q < b-.1:
        k = A[(i//6) % 4]; m = ME[i % 24]
        if i % 6 == 0: pon(seco, tambor(.7, 66), q, .24*g); pon(eco, cuerdas(k[1:], min(6*c, b-q)+.2, .12, .3, 3200), q, .22*g); pon(seco, tepo(k[0]), q, .3*g)
        if i % 6 == 3: [pon(eco, tepo(z), q, .10*g, .3) for z in k[1:]]
        m and (pon(seco, marimba(m), q, .16*g, -.15), pon(eco, flauta(m, c*1.6), q, .05*g, .2)); pon(seco, fil(rng.normal(size=int(.04*SR)), 6000)*np.exp(-tt(.04)*70), q, .04*g, .3); q += c; i += 1
AV = ((38, [62, 65, 69, 74], ((62, 0, .4), (69, .40, .4), (74, .8, .8))), (34, [62, 65, 70, 74], ((77, 0, .4), (76, .4, .4), (74, .8, .8))), (43, [62, 67, 71, 74], ((74, 0, .24), (79, .24, .7), (78, .96, .22), (76, 1.2, .22))), (45, [61, 64, 69, 73], ((81, 0, .7), (76, .72, .22), (78, .96, .22), (79, 1.2, .24))))
def aventura(a, b, g=1., c=1.5):
    q = a; i = 0
    while q < b-.3: d = min(c, b-q); k = AV[i % 4]; bloque(q, k[0], k[1], [m for m in k[2] if m[1] < d], d, g); q += c; i += 1
    ritmo(a, b, c/8, g)
def tension(a, b, g=1., m=38):
    d = b-a; pon(eco, cuerdas([m, m+1, m+7], d+.1, d*.5, .15, 1100), a, .40*g); [pon(seco, tambor(.8, 46), q+o, .20*g) for q in np.arange(a, b-.3, 1.0) for o in (0, .27)]; t = tt(d); pon(eco, fil(cuerdas([m+24, m+25], d, d*.7, .1, 4000), 600), a, .16*g)
def subida(t, d=1.2, g=.7, L=(50, 57, 62, 69)): pon(eco, reves(d, list(L)), t-d, g)
def acorde(t, d=2.5, g=1., mayor=True): L = [62, 66, 69, 74, 78] if mayor else [62, 65, 69, 74]; pon(eco, coro(L, d, .05, .8), t, .9*g); pon(eco, cuerdas([38, 50, 57]+L[2:], d, .05, .8, 4500), t, .55*g); [pon(eco, camp(m, 1.4), t+.1+.07*i, .10*g, -.6+.2*i) for i, m in enumerate((74, 78 if mayor else 77, 81, 86, 90 if mayor else 89, 93))]
def cierre():
    b = .21; ME = [78, None, 81, 86, None, 85, 83, None, 79, 83, None, 81, 81, 79, 76]
    for i, m in enumerate(ME):
        q = FIN+.2+i*b; c = [[38, 62, 66, 69], [43, 62, 67, 71], [45, 61, 64, 69]][min(2, i//6)]
        if i % 6 == 0: pon(seco, tambor(.7, 66), q, .22); pon(eco, cuerdas(c[1:], 6*b+.2, .15, .3, 3200), q, .20)
        m and pon(seco, marimba(m), q, .15, -.15)
    [pon(eco, camp(m, 1.2), TOTAL-.75+.04*i, .10) for i, m in enumerate((62, 69, 74, 78, 81))]
CORTE = []   # momentos en que la música calla de golpe: (segundo, cuánto)
FXV = {}   # efecto sobre una voz: clave -> función
exec(open(AC+'/musica.py').read()); cierre()
_m = _s[_s.index('# ---------- sala, voces y mezcla'):]
_a = "cu = np.interp"; _p = _m.index(_a); _f = _m.index('\n', _p); _m = _m[:_p]+"cu = np.ones(N)\nfor _t, _d in CORTE: cu *= np.interp(np.arange(N)/SR, [_t-.05, _t, _t+_d, _t+_d+.08], [1, 0, 0, 1])"+_m[_f:]
_m = _m.replace("x = fil(lee(r), 75)", "x = fil(lee(r), 75); x = FXV.get(os.path.basename(r)[:-4], lambda y: y)(x)"); exec(_m)
