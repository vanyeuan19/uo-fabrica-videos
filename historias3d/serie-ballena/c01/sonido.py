"""música, efectos y voces del capítulo 1. sonido.py salida.wav. Los instrumentos vienen de corto-anime/sonido.py"""
import os, sys; _d = os.path.dirname(os.path.abspath(__file__)); sys.path.insert(0, _d); from tiempos import *
_s = open(AQ+'/sonido.py').read(); exec(_s[:_s.index('# ---------- ambiente')]); I = INI; X = lambda n, a=0: I[n]+a
if TOTAL*SR > N: N = int(TOTAL*SR)
# ---------- ambiente: viento y grillos ----------
T_ = np.arange(N)/SR; v = fil(rng.normal(size=N), 160, 900)*(.55+.45*np.sin(2*np.pi*.13*T_)); P_ = [(0, 0), (.8, .8), (I[2], .6), (I[3], .4), (I[6]-.01, .4), (I[6], 1.1), (I[7], .5), (I[9], .55), (I[19]-.2, .55), (I[19]+.4, 1.5), (I[20], .8), (I[23], .8), (I[23]+.5, 1.5), (I[24], .8), (I[28], .7), (I[31], 1.2), (I[31]+1.2, .55), (FIN-.5, .3), (FIN, 0), (TOTAL, 0)]; e = np.interp(T_, *zip(*P_)); pon(fx, v*e, 0, .16, -.2); pon(fx, np.roll(v, 9000)*e, 0, .16, .2)
def grillo(t0, p): t = tt(.32); pon(fx, np.sin(2*np.pi*4300*t)*(np.sin(2*np.pi*31*t) > 0)*np.hanning(len(t)), t0, .012, p)
for a, b in ((.3, I[2]), (I[6]+.4, I[14]-.2), (I[16], I[17]), (I[20], I[22]), (I[24], I[31]+1.)): [grillo(q, (-.7, .6)[i % 2]) for i, q in enumerate(np.arange(a, b, .47))]
def bloque(t, bajo, ac, mel, d, g=1.):
    pon(eco, coro(ac, d+.35, .10, .45), t, .95*g); pon(seco, cuerdas([bajo, bajo+12], d+.2, .04, .2, 900), t, .50*g); pon(eco, cuerdas([x+12 for x in ac], d+.3, .15, .4, 4200), t, .34*g); [pon(eco, metal(m, dd, br=1.), t+a, .30*g) for m, a, dd in mel]
def ritmo(t0, t1, b, g=1.):
    p = [1, 0, 0, .55, 0, .5, .85, 0, .4, .55, 0, .5]; i = 0; q = t0
    while q < t1-.02:
        k = p[i % 12]; k and (pon(seco, tambor(1, 58 if k > .8 else 84), q, .40*k*g), pon(eco, tambor(1, 58), q, .12*k*g)); pon(seco, fil(rng.normal(size=int(.06*SR)), 5000)*np.exp(-tt(.06)*60), q, (.06 if i % 3 else .10)*g, .35); q += b; i += 1
def llamada(t, m=50, d=2.7, g=1.): pon(seco, concha(m, d), t, .50*g); pon(eco, concha(m, d), t, .42*g); pon(eco, concha(m+7, d*.8), t+d*.35, .22*g, .5); pon(fx, golpazo(1.4), t, .30*g)
# ---------- 1-2: la mañana de siempre ----------
pon(eco, cuerdas([38, 45, 50], I[2]+1.2, 1.8, .6, 900), 0, .60); pon(eco, cuerdas([62, 65, 69], 3.9, 2., 1., 2200), 1., .22)
for m, a, d, m0 in ((69, .45, .7, 65), (74, 1.15, .45, None), (72, 1.6, .28, None), (69, 1.88, 1.0, None), (67, 3.05, .4, None), (69, 3.45, .9, 67)): pon(eco, flauta(m, d, m0), a, .15, .25)
llamada(X(2, .7), 50, 2.0, .62); pon(eco, reves(1.0, [50, 57, 62, 69]), X(3, -1.), .7)
# ---------- 3-5: ella lo trae ----------
S = I[3]; b = 3.25/2; pon(fx, golpazo(), S+.05, .75); bloque(S, 38, [62, 65, 69, 74], ((62, 0, .4), (69, .40, .4), (74, .8, .8)), b); bloque(S+b, 34, [62, 65, 70, 74], ((77, 0, .4), (76, .4, .4), (74, .8, .8)), b); ritmo(S, I[4]-.05, b/8); pon(fe, ballena(2.8, 45, 57, 50), S+.1, .45, .2); pon(fx, soplo(2.6, 500, 3400, .3), S-.3, 1.2)
t = I[4]; b = 2.875/2; bloque(t, 43, [62, 67, 71, 74], ((74, 0, .24), (79, .24, .7), (78, .96, .22), (76, 1.2, .22)), b, .8); bloque(t+b, 45, [61, 64, 69, 73], ((81, 0, .7), (76, .72, .22), (78, .96, .22), (79, 1.2, .24)), b, .8); ritmo(t, I[5], b/6, .8); [pon(eco, marimba(m), t+i*b/6, .16, .3*(-1)**i) for i, m in enumerate((74, 79, 83, 79, 86, 83, 73, 76, 81, 76, 85, 81))]; pon(fx, soplo(2.8, 180, 900, .45), t, 1.9); pon(fe, ballena(2., 50, 57, 45), t+.4, .3)
T1 = X(5, .80); pon(eco, reves(.8, [57, 64, 69, 73, 76]), T1-.8, .8); pon(fx, golpazo(2.2), T1, .95); D5 = I[6]-T1; pon(eco, coro([62, 66, 69, 74, 78], D5, .05, .08), T1+.05, 1.); pon(eco, cuerdas([38, 50, 57, 66, 74], D5, .05, .08, 5000), T1+.05, .65); [pon(eco, metal(m, dd), T1+a, .30) for m, a, dd in ((74, .1, .4), (78, .5, .4), (81, .9, .9))]; [pon(eco, camp(m, 1.2), T1+.12+.07*i, .10, -.6+.13*i) for i, m in enumerate((74, 78, 81, 86, 90, 93, 98))]
# ---------- 6: menos hoy ----------
pon(eco, tepo(50), X(6, 1.5), .55); pon(eco, cuerdas([38, 45], 2.2, .02, 1.4, 700), X(6, 1.5), .6); [pon(eco, camp(m), X(6, 1.5+a), .16, p) for m, a, p in ((74, 0, -.2), (77, .28, .2), (76, .56, 0), (69, .95, 0))]
# ---------- 7-9: corre ----------
b = .1852; ME = [62, 69, 74, None, 72, 74, 69, None, 65, 69, 72, None, 71, 69, 67, None]; q = I[7]; i = 0
while q < X(9, 1.05):
    m = ME[i % 16]; m and (pon(seco, marimba(m), q, .22, -.15), pon(eco, marimba(m+12), q, .05, .3)); i % 4 == 0 and pon(seco, tambor(.7, 66), q, .26); i % 4 == 2 and [pon(eco, tepo(k), q, .10, .3) for k in (62, 65)]; pon(seco, fil(rng.normal(size=int(.04*SR)), 6000)*np.exp(-tt(.04)*70), q, .05, .3); i % 2 == 0 and pon(fx, fil(rng.normal(size=int(.07*SR)), 200, 1500)*np.exp(-tt(.07)*55), q, .30*(1 if I[8] > q or q > I[9] else .6)); q += b; i += 1
pon(seco, marimba(74), X(9, 1.12), .25); pon(fx, fil(rng.normal(size=int(.35*SR)), 500, 3500)*np.exp(-tt(.35)*9), X(9, 1.0), .20)
for j in range(3): pon(fx, soplo(.34, 900, 1800, .4), X(9, 1.15+.42*j), .22)
# glugluteo de Licenciado
def glu(t0, n=5, g=.2, f0=620):
    for i in range(n): t = tt(.075); w = f0*(1-.05*i)*(1+.55*np.sin(np.pi*t/.075)); x = np.sin(2*np.pi*np.cumsum(w)/SR); x = np.tanh(3*x)*np.hanning(len(t)); pon(fx, fil(x, 400, 3200), t0+.085*i, g*(1-.10*i), .2)
glu(X(8, 1.42), 3, .16)
# ---------- 10-13: plática ----------
AC = [[50, 62, 65, 69], [46, 62, 65, 70], [43, 62, 67, 70], [45, 61, 64, 69]]; b = 1.36; q = I[10]; i = 0
while q < I[14]-.3:
    c = AC[i % 4]; pon(eco, cuerdas(c[1:], b+.4, .3, .5, 1800), q, .17); pon(seco, tepo(c[0]), q, .20, -.2); [pon(eco, marimba(m), q+b*a, .085, .3) for m, a in ((c[1]+12, .25), (c[2]+12, .5), (c[3]+12, .75))]; q += b; i += 1
for m, a, p in ((74, .7, 0), (78, .85, .2), (81, 1.0, -.2)): pon(eco, camp(m), X(12, a), .10, p)
# ---------- 14-15: el soplido ridículo ----------
t = tt(.85); g = 70+2.2*np.sin(2*np.pi*7*t)+5*(t/.85)**2-9*np.maximum(0, t-.6); w = 2*np.pi*np.cumsum(f(g))/SR; x = np.tanh(2.5*(np.sin(w)+.5*np.sin(2*w)))*(.6+.4*np.sin(2*np.pi*26*t)); x = fil(x, 350, 2600)*env(.85, .03, .12)+fil(rng.normal(size=len(t)), 1200, 6000)*.25*env(.85, .05, .2); pon(fx, x, X(14, .62), .30); pon(fe, x, X(14, .62), .10)
pon(fx, soplo(.5, 700, 1500, .8), X(14, .05), .5); glu(X(15, .30), 6, .30, 680); [pon(eco, tepo(m), X(15, a), .3) for m, a in ((57, 1.05), (50, 1.32))]
# ---------- 16-18: ahora sí ----------
pon(eco, cuerdas([50, 57, 62, 65], 2.6, .8, .5, 1700), X(16, .1), .26); pon(eco, cuerdas([46, 58, 62, 67], 2.4, .4, .4, 2300), X(16, 2.4), .30); [pon(eco, flauta(m, d), X(16, a), .11, .2) for m, a, d in ((69, 2.0, .6), (74, 2.6, .5), (77, 3.1, 1.1))]
T0 = X(17, 1.35); pon(eco, reves(1.15, [50, 57, 62, 69]), T0-1.15, .55); llamada(T0, 50, 2.7); [pon(fe, concha(50, 1.4), X(18, .45+.55*i), .16/(1+i), (-1)**i*.7) for i in range(3)]; pon(fx, soplo(2.3, 300, 2600, .25), X(18, -.05), 1.)
# ---------- 19-24: nada ----------
[pon(eco, camp(m), X(20, a), .09, p) for m, a, p in ((69, .1, -.3), (65, 1.6, .2), (67, 2.6, 0), (62, 3.6, .1))]; pon(eco, cuerdas([50, 57, 65], 4.2, 1., .8, 1300), X(20), .20)
T2 = X(22, .60); pon(eco, reves(.6, [45, 52, 57]), T2-.6, .5); llamada(T2, 45, 2.6, 1.08); pon(fe, concha(45, 1.2), X(23, .5), .10, .4); pon(eco, cuerdas([38, 45, 53], 2.8, .6, 1., 800), X(24, -.1), .40); [pon(eco, camp(m), X(24, a), .08) for m, a in ((65, .5), (64, 1.3))]
# ---------- 25-27: se despierta el pueblo ----------
_r = __import__('random').Random(5); [pon(eco, marimba(m), X(25, q), .13, p) for q, m, p in [(.25+1.35*_r.random()**.8, _r.choice((62, 65, 69, 72, 74, 77)), _r.uniform(-.7, .7)) for _ in range(12)]]; pon(fx, fil(rng.normal(size=int(.12*SR)), 300, 2400)*np.exp(-tt(.12)*30), X(26, .02), .35)
for i, (m, a) in enumerate(((62, 0), (65, .25), (69, .5), (65, .75), (62, 1.), (65, 1.25), (69, 1.5), (74, 1.75), (61, 2.35))): pon(seco, marimba(m), X(27, .15+a), .13, -.2)
# ---------- 28-30: el secreto ----------
pon(eco, cuerdas([50, 57, 60, 65], 3.9, .8, .8, 1500), X(28), .27); pon(eco, cuerdas([46, 58, 62, 65], 3.4, .6, .7, 1500), X(29, -.1), .27); pon(eco, cuerdas([45, 57, 61, 64], 3.2, .6, .9, 1500), X(30, -.1), .25); [pon(eco, flauta(m, d, m0), X(28, a), .10, .2) for m, a, d, m0 in ((69, .1, .8, 67), (65, 3.3, .7, None), (67, 4.0, .5, None), (69, 6.4, .5, None), (64, 7.0, 1.2, 65))]
# ---------- 31-33: otro caracol ----------
def lejos(t, m, d, g): x = fil(concha(m, d), 80, 620); pon(fe, x, t, .62*g, -.1); pon(eco, x, t, .5*g, .15)
lejos(X(31, 1.35), 47, 3.0, 1.0); pon(eco, cuerdas([35, 42], 4., 1.2, 1., 420), X(31, 1.3), .5); lejos(X(32, 1.95), 47, 2.6, .75); [pon(seco, tambor(.8, 46), X(32, a), .22) for a in (0, .28, 1.3, 1.58, 2.6, 2.88, 3.7, 3.98, 4.7, 4.98)]
pon(eco, cuerdas([35, 47, 54, 59], 3.0, 1.2, .1, 1700), X(33, -.1), .42); pon(eco, reves(2.3, [47, 54, 59, 62, 66]), X(33, .55), .8); pon(fx, golpazo(2.2), X(33, 2.85), .9)
# ---------- cierre ----------
b = .21; ME = [78, None, 81, 86, None, 85, 83, None, 79, 83, None, 81, 81, 79, 76]
for i, m in enumerate(ME):
    q = FIN+.2+i*b; c = [[38, 62, 66, 69], [43, 62, 67, 71], [45, 61, 64, 69]][min(2, i//6)]
    if i % 6 == 0: pon(seco, tambor(.7, 66), q, .22); pon(eco, cuerdas(c[1:], 6*b+.2, .15, .3, 3200), q, .20)
    m and pon(seco, marimba(m), q, .15, -.15)
[pon(eco, camp(m, 1.2), TOTAL-.75+.04*i, .10) for i, m in enumerate((62, 69, 74, 78, 81))]
_m = _s[_s.index('# ---------- sala, voces y mezcla'):]; _m = _m.replace("[0, T0-.10, T0, T1-.07, T1-.069, T1-.001, T1, TOTAL], [1, 1, 1, 1, .0, .0, 1, 1]", "[0, I[6]-.02, I[6], I[6]+.12, TOTAL], [1, 1, .55, 1, 1]"); exec(_m)
