viento([(0, .5), (I[3], .35), (I[16]-.01, .35), (I[16], .08), (I[21]-.01, .08), (I[21], .5), (I[22], .9), (FIN, .5), (FIN+.1, 0), (TOTAL, 0)]); grillos(I[21], FIN, 1.2); grillos(.2, I[2], .8)
tictac(0, I[2], .5, .16); campanada(X(1, .05), .26, 45); campanada(X(2, .1), .20, 45); pon(eco, cuerdas([38, 45, 50], 4.6, 1.2, .8, 900), 0, .45); murmullo(I[2], X(3, .3), 1.1); acorde(X(2, .2), 2.4, .35, False)
platica(I[3], X(6, 0), .75); murmullo(X(4, 2.0), X(5, .1), 1.)
subida(X(6, .85), .8, .45); pon(fx, soplo(.7, 500, 3600, .35), X(6, .75), 1.5); pon(fx, golpazo(1.6), X(6, .95), .45); [toc(X(6, .95+a), .3, h) for a, h in ((.05, 220), (.13, 180), (.24, 260))]; tension(X(6, 1.0), Z(7), .75)
for i in range(14): pon(fx, fil(rng.normal(size=int(.05*SR)), 900, 5000)*np.exp(-tt(.05)*70), X(8, .05+i*.13+rng.uniform(0, .04)), .16, rng.uniform(-.6, .6))
pon(eco, cuerdas([50, 53, 57], 2.2, .4, .5, 1300), X(8), .22); pon(seco, tambor(1, 60), X(9, .05), .35); platica(X(10), X(11), .6)
[toc(X(11, a), .22, h) for a, h in ((.45, 700), (1.15, 640))]; tictac(X(11, .1), X(12, .2), .5, .08); pon(eco, camp(74), X(12, 1.4), .10); [pon(fx, fil(rng.normal(size=int(.09*SR)), 500, 1700)*np.hanning(int(.09*SR)), X(11, 1.55+.13*i), .22, .4) for i in range(3)]
pon(eco, cuerdas([46, 58, 62, 65], 4.6, 1.2, .8, 1500), X(14), .26); triste(X(15, -.1), Z(15), .8)
grillos(I[16], I[20], .7); [pon(fx, fil(rng.normal(size=int(.22*SR)), 2200, 6000)*np.hanning(int(.22*SR)), q, .06, .2) for q in np.arange(I[16], X(18, -.1), .35)]; triste(I[16], Z(19), .75)
toc(X(20, .68), .4, 900); pon(fx, soplo(.4, 1500, 500, .3), X(20, .70), .5); misterio(X(20, .8), X(21), .7); pon(eco, camp(81), X(20, 1.65), .12)
glu(X(21, .45), 3, .15); pon(eco, tepo(50), X(21, .45), .35); [pon(eco, tepo(m), X(21, 3.1+a), .22) for m, a in ((57, 0), (50, .28))]
pasos(X(22, .05), Z(22), .24, .22); q = X(22); i = 0
while q < FIN-.3: m = (62, None, 65, 69, None, 65, 67, None, 64, 62, None, 57)[i % 12]; m and pon(seco, marimba(m), q, .17, -.15); i % 6 == 0 and pon(seco, tepo(50), q, .3); i % 6 == 0 and pon(eco, cuerdas([50, 57, 62, 65], 1.6, .3, .4, 1700), q, .18); q += .24; i += 1
