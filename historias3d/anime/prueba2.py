import sys, tinta, os; from azotea import *; import prueba_pose as pp
limpiar(); prepara(esc=int(sys.argv[2]), mu=int(sys.argv[4]) if len(sys.argv) > 4 else 6); A = Per(LUZ, pp.pl); B = Per(CHEMA, pp.pc); azotea(); papalote(lambda t: (V(1.5+.2*sin(t), 7, 5.6), .3, V(-.05, -.07, .98))); colibri(lambda t: (V(.10, -.42, 1.12), 1.2, -.25)); petalos()
if not os.path.exists('/tmp/pan.npy'): np.save('/tmp/pan.npy', panorama())
pan = np.load('/tmp/pan.npy'); C_ = {'todo': ((.55, -3.75, 1.05), (-.02, .3, 1.20), 38), 'cara': ((.30, -2.4, 1.15), (.32, 0, 1.0), 80), 'carac': ((-.38, -2.6, 1.5), (-.38, 0, 1.45), 80)}[sys.argv[1]]
camara(*C_); cuadro(1.0); import time; T0 = time.time(); dibuja('/tmp/p.exr'); T1 = time.time(); p = tinta.lee('/tmp/p.exr'); h, w = p['z'].shape; r = tinta.anime(p, cielo(pan, w, h)); print('render', round(T1-T0, 1), 'tinta', round(time.time()-T1, 1)); cv2.imwrite(sys.argv[3], (r[..., ::-1]*255).astype(np.uint8))
