viento([(0, .4), (I[3], .2), (FIN, .2), (FIN+.1, 0), (TOTAL, 0)]); lluvia(0, FIN+.1, 1.15); misterio(I[1], X(2, .1), 1.)
pon(fx, soplo(.7, 2600, 400, .5), X(2, 0), .9); pon(fx, golpazo(1.0), X(2, .62), .5); [toc(X(2, .64+a), .3, h) for a, h in ((0, 190), (.10, 260), (.18, 330))]; glu(X(2, .75), 4, .10, 420); [pon(eco, tepo(m), X(2, a), .28) for a, m in ((1.5, 57), (1.75, 52), (2.0, 45))]
platica(X(3, .3), Z(6), .6, c=1.6); subida(X(5, 1.3), .9, .3); CORTE.append((X(7, .0), 1.1)); pon(eco, tepo(45), X(7, .5), .28); pon(eco, tepo(50), X(7, 1.3), .28); platica(I[8], Z(10), .85, ACA, 1.2); glu(X(10, 1.25), 2, .10, 520)
pasos(X(11, .1), Z(11), .60, .14); misterio(I[11], Z(11), .75); [pon(seco, marimba(m), X(12, a), .14) for a, m in ((.05, 74), (.2, 78), (.35, 81), (.5, 78))]; CORTE.append((X(12, 1.1), .8))
misterio(I[13], X(14, .5), .8); pon(eco, camp(81), X(13, 1.3), .10); pon(seco, tepo(45), V_['0512'][1]-V_['0512'][1]+Z(14)-.7, .3); platica(X(14, .6), Z(14), .4)
triste(X(15, .1), Z(18), .95); acorde(X(16, 1.4), 2.6, .3, True); [pon(eco, camp(m, 2.2), X(18, a), .09) for a, m in ((1.2, 74), (2.0, 69), (2.8, 65))]
