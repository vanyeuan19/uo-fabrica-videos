import sys; from escena901 import *
import escena901 as e
def go(out, cfg=None, fr=(0,)):
    e.monta(); prepara(esc=45, mu=5); pan = np.load('/tmp/pan901.npy'); I = []
    for q in (dict(cab=(0, 0, 0)), dict(cab=(-.45, 0, -.08), mira=(-.8, .1)), dict(cab=(.45, .05, .08), mira=(.4, .1))):
        p0 = pose_luz(bt('viento')+1.5); p = {**p0, 'cab': q['cab'], 'gesto': (1, q.get('mira', (0, 0)), .35, 1, .3)}; e.LU.pose = lambda u: p; e.LU.t = None; e.CH.t = None; pasos(B['viento']+1.5); [pone(o, 0) for o in GR['colibri']]; cuadro(1.5); e.LU.cara(1.5); camara((.42, -2.0, 1.02), (.42, -.15, .98), 60); x = tinta.lee((dibuja('/tmp/c.exr'), '/tmp/c.exr')[1]); h, w = x['z'].shape; I.append(tinta.anime(x, cielo(pan, w, h)))
    cv2.imwrite(out, (np.hstack(I)[..., ::-1]*255).astype(np.uint8))
go(sys.argv[1])
