viento([(0, .25), (I[10], .25), (X(10, .4), 1.1), (I[14], 1.2), (I[15], .7), (FIN, .6), (FIN+.1, 0), (TOTAL, 0)])
eter = lambda a, b, g=1.: [pon(eco, coro([62+d, 69+d], min(4.4, b-q)+.4, 1.4, 1.4), q, .26*g) or pon(eco, camp(m, 2.4), q+1.1, .07*g, p) for q, d, m, p in [(a+4*i, (0, -2, 3)[i % 3], (81, 84, 77)[i % 3], (-.4, .4, 0)[i % 3]) for i in range(int((b-a)/4)+1)] if b-q > .8]
eter(I[1], X(2, 1.8)); platica(X(2, 1.9), Z(2), .5); glu(X(2, 2.0), 3, .12, 480); pon(fx, soplo(.8, 300, 1600, .4), X(2, 3.0), .6); eter(I[3], X(4, 1.5), .8); tension(X(4, 1.0), Z(4), .55)
misterio(I[5], I[7], 1.); lejos(X(5, .2), 50, 2.4, .55); lejos(X(5, 1.3), 47, 2.6, .45); lejos(X(5, 2.0), 54, 2.2, .35); triste(I[7], X(9, 1.2), .8); pasos(X(7, .1), Z(7), .50, .08)
[pon(eco, camp(m, 1.8), X(9, 1.95+a), .11, p) for a, m, p in ((0, 86, -.3), (.10, 83, .3), (.22, 79, 0), (.38, 74, .2))]; pon(fx, soplo(1., 2200, 500, .4), X(9, 1.95), .4)
CORTE.append((X(10, .02), .38)); pon(fx, golpazo(3.0), X(10, .42), 1.3); pon(fx, fil(rng.normal(size=int(1.6*SR)), 50, 900)*np.exp(-tt(1.6)*2.4), X(10, .42), 1.1); [toc(X(10, .44+a), .5, h) for a, h in ((0, 160), (.07, 240), (.15, 130))]
aventura(X(10, .5), X(12, .7), .75, 1.2); [pon(fx, fil(rng.normal(size=int(.05*SR)), 2500, 7000)*np.hanning(int(.05*SR)), q, .16, .3) for q in np.arange(I[11], Z(11), .085)]
CORTE.append((X(12, .55), .22)); acorde(X(12, .80), 2.2, .9); pon(fx, soplo(.6, 300, 2400, .3), X(12, .7), .9); alegre(I[13], X(14, .3), .9); subida(X(14, .55), .7, .5); pon(fx, soplo(1.1, 2400, 300, .4), X(14, .05), .9)
lluvia(X(14, .6), FIN+.1, 1.1); acorde(X(14, .9), 3.0, .5, False); misterio(X(14, 1.4), FIN, .8); [pon(eco, camp(m, 2.), X(15, a), .08) for a, m in ((1.0, 74), (2.0, 77), (3.0, 81))]
