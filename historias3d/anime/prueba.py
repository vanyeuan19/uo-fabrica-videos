import sys, tinta, cv2; from personajes import *
def pl(t): return dict(mD=((-.20, -.10, .52), (-.2, -.2, -1), (0.3, -.3, 0), .35), mI=((.24, -.16, 1.02), (.15, 0, 1), (0, -1, 0), .12), pD=(-.06, 0, .04), pI=(.07, 0, .04), cab=(-.25, 0, .06), gesto=(1, (0, 0), .7, 1, .3), pos=(.35, 0, 0), viento=1)
def pc(t): return dict(mD=((-.30, -.12, .72), (-.1, -.2, -1), (.3, -.3, 0), .4), mI=((.33, -.22, .98), (.3, -.5, .5), (0, -.3, 1), .3), pD=(-.12, 0, .06), pI=(.13, 0, .06), cab=(.2, 0, -.05), gesto=(1, (.2, 0), 0, 1, 0), pos=(-.38, .15, 0), viento=1)
limpiar(); prepara(esc=int(sys.argv[2]), mu=6); A = Per(LUZ, pl); B = Per(CHEMA, pc); obj('piso', [(-9, -9, 0), (9, -9, 0), (9, 9, 0), (-9, 9, 0)], [(0, 1, 2, 3)], mat('#e8875a')); 
if sys.argv[1] == 'cara': camara((.30, -2.6, 1.12), (.32, 0, 1.0), 95)
elif sys.argv[1] == 'carac': camara((-.38, -2.6, 1.5), (-.38, 0, 1.45), 85)
else: camara((0, -4.4, 1.1), (0, 0, .86), 62)
cuadro(1.0); dibuja('/tmp/p.exr'); p = tinta.lee('/tmp/p.exr'); h, w = p['z'].shape; y = np.linspace(0, 1, h)[:, None, None]; ci = tinta.C(.10, .42, .75)*(1-y)+tinta.C(1, .55, .35)*y+np.zeros((h, w, 3), np.float32)
cv2.imwrite(sys.argv[3], (np.hstack([tinta.anime(p, ci), tinta.barro(p)])[..., ::-1]*255).astype(np.uint8))
