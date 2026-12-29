viento([(0, .5), (I[5], .7), (I[10], .4), (I[15], .6), (I[16], 1.), (I[17], 1.3), (Z(17), .9), (I[18]+.4, .25), (FIN, .3), (FIN+.1, 0), (TOTAL, 0)]); grillos(.1, I[3], .9); grillos(I[18]+.5, FIN, .8)
pasos(X(1, 1.2), Z(1), .30, .16); misterio(I[1], X(2, .4), .7); platica(X(2, .3), I[3], .75)
pon(fx, fil(rng.normal(size=int(.8*SR)), 300, 1800)*np.hanning(int(.8*SR)), X(3, .1), .5); [toc(X(3, a), .25, h) for a, h in ((.15, 260), (.45, 210))]; pon(fx, soplo(.7, 2600, 500, .4), X(3, .85), .7); pon(fx, golpazo(1.1), X(3, 1.55), .22); [pon(eco, tepo(m), X(3, a), .32) for a, m in ((1.6, 45), (2.05, 52), (2.4, 57))]
platica(X(4, .2), Z(4), .8, ACA, 1.0); subida(I[5]+.02, .8, .5, (50, 57, 62, 66)); alegre(I[5], X(7, .3)); pon(fx, soplo(.8, 400, 2600, .4), X(5, .9), .5); [pon(fx, fil(rng.normal(size=int(.35*SR)), 500, 2200)*np.hanning(int(.35*SR)), q, .16, .3) for q in np.arange(X(5, .2), I[7], .84)]
CORTE.append((X(7, .3), .55)); glu(X(7, .55), 4, .16, 380); pon(seco, tepo(45), X(7, 1.35), .3)
tension(I[8], Z(8), .8); lejos(X(8, .4), 47, 2.6, .8); pon(eco, cuerdas([38, 50, 57, 62], 3.2, 1.2, .8, 1600), I[8], .4); platica(I[9], I[10], .8, ACA)
acorde(X(10, .2), 3.2, .8, True); pon(eco, ballena(3.0, 45, 57, 50), X(10, .4), .45); misterio(I[11], I[12], .7); triste(I[12], I[13], .8)
llamada(X(13, .15), 45, 1.3, .35); lejos(X(13, 1.1), 47, 2.1, 1.1); triste(X(13, .2), I[15], .75)
lejos(X(15, -.3), 49, 2.6, 1.3); subida(X(15, 1.9), 1.2, .5); tension(I[15], I[16], .9); aventura(I[16], Z(17), .8, 1.2); pon(fx, soplo(2.0, 300, 1500, .6), X(17, -.1), 1.2); pon(fx, golpazo(1.8), X(17, 1.6), .5)
CORTE.append((I[18], .5)); pon(eco, cuerdas([50, 57, 62], 3.4, 1.2, 1., 1200), X(18, .5), .30); [pon(eco, camp(m, 2.2), X(18, a), .10) for a, m in ((.9, 81), (1.5, 77), (2.3, 74))]
