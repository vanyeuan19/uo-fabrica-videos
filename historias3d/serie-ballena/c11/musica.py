viento([(0, .5), (I[8], .9), (I[9], .7), (I[13], .35), (FIN, .5), (FIN+.1, 0), (TOTAL, 0)]); cruje = lambda q, g=.3: pon(fx, fil(rng.normal(size=int(.7*SR)), 90, 600)*np.hanning(int(.7*SR))*np.sign(np.sin(2*np.pi*(26+8*tt(.7))*tt(.7))), q, g)
tension(I[1], I[3], 1.); ritmo(X(1, 1.5), I[5], .17, .6); [cruje(q) for q in (X(1, 1.6), X(1, 2.6), X(1, 3.6), X(2, 1.0), X(3, 1.2), X(6, 1.5), X(7, .6), X(7, 1.7))]; pon(fe, ballena(2.0, 50, 57, 47), X(1, 1.0), .5); murmullo(X(1, 2), I[3], 1.6); [pon(eco, ballena(.6, 66, 74, 70), X(3, a), .26) for a in (.2, 1.2)]
CORTE.append((X(4, .15), .7)); pon(seco, tambor(1, 46), X(4, .9), .4); pon(fx, fil(rng.normal(size=int(.25*SR)), 3500, 9000)*np.exp(-tt(.25)*14), X(4, 1.45), .4); pon(eco, camp(93, 1.2), X(4, 1.5), .12)
def corta(q, g=.5): pon(fx, fil(rng.normal(size=int(.12*SR)), 3000, 9500)*np.exp(-tt(.12)*30), q, g); toc(q+.02, g*.7, 170)
corta(X(5, .53), .7); aventura(X(5, .6), X(8, .3), .95, 1.2); [corta(X(7, .5+.45*j), .5) for j in range(4)]; murmullo(I[7], Z(7), 1.4)
pon(fx, soplo(1.4, 200, 900, .8), X(8, .1), 1.3); pon(fx, golpazo(3.4), X(8, 1.48), 1.4); pon(fx, fil(rng.normal(size=int(1.8*SR)), 50, 1400)*np.exp(-tt(1.8)*2.2), X(8, 1.48), 1.2); campanada(X(8, 1.5), .45, 45); CORTE.append((X(8, 1.42), .10)); pon(fe, ballena(1.8, 50, 60, 57), X(8, 1.9), .4); tension(I[9], Z(9), .8); pon(fx, soplo(2.0, 1500, 200, .4), X(9, .8), .9); triste(I[10], X(11, .9), .9)
[pon(eco, camp(m, 2.), X(11, 1.0+.12*i), .12) for i, m in enumerate((74, 78, 81))]
def costura(a, b, g=1.):
    ME = (74, 78, 81, 83, 81, 78, 76, 79, 83, 86, 83, 79, 73, 76, 81, 85, 81, 76, 74, 78, 81, 86, 81, 78); c = .30; q = a; i = 0
    while q < b-.1:
        k = ACA[(i//6) % 4]
        if i % 6 == 0: pon(eco, cuerdas(k[1:], min(6*c, b-q)+.4, .4, .6, 1500+60*i), q, .26*g); pon(seco, tepo(k[0]), q, .2*g)
        pon(seco, marimba(ME[i % 24]), q, .10*g, .25*(-1)**i); i % 12 == 0 and pon(eco, flauta(ME[(i//2) % 24], 1.4), q, .10*g); i % 2 and pon(fx, fil(rng.normal(size=int(.06*SR)), 2500, 7000)*np.hanning(int(.06*SR)), q, .05*g); q += c; i += 1
costura(X(11, 1.3), I[16], .85); costura(I[16], I[19], 1.); pon(eco, coro([62, 66, 69, 74], I[19]-I[16], 1.5, .8), I[16], .45); [pon(eco, camp(m, 2.), X(18, 1.6+.13*i), .11) for i, m in enumerate((86, 90, 93))]
subida(X(19, .2), 1.4, .7); acorde(X(19, .2), 4.2, 1.1); pon(eco, coro([50, 57, 62, 66, 69, 74], 4.3, .5, .9), X(19, .2), .8); [pon(eco, camp(m, 1.8), X(19, .3+.15*i), .10, (-.5, .5)[i % 2]) for i, m in enumerate((74, 78, 81, 86, 90, 93, 90, 86, 93, 98))]; pon(fe, ballena(2.8, 45, 57, 62), X(19, 1.2), .5)
