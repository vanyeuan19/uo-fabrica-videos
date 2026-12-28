# Bruno, el perro: mediano, color miel, orejas caidas. Sentado, visto de espaldas o de tres cuartos. Mira hacia +Y.
from animales import *
MIE, MIO, CLA = (.50, .27, .10), (.20, .085, .028), (.74, .55, .34)
def perro(M, densidad=1.):
    G = vacio('perro'); m = pelo_mat('pelo_perro'); K = lambda n: int(n * densidad); pp = piel('piel_perro', (.22, .12, .06))
    cu = funde('cuerpo_p', [((0, -.20, .85), (1.10, 1.02, .86)), ((0, .05, 1.7), (.92, .84, .95)), ((0, .28, 2.6), (.80, .70, .85)), ((0, .42, 3.25), (.60, .56, .60)), ((0, .48, 3.75), (.50, .48, .50)), ((-.86, .25, .60), (.50, .90, .62)), ((.86, .25, .60), (.50, .90, .62)), ((-.42, .95, 1.1), (.27, .27, 1.15)), ((.42, .95, 1.1), (.27, .27, 1.15))], .055); cu.data.materials.append(pp); hijo(cu, G)
    def col(P, N_):
        silla = esc(-N_[:, 1], -.1, .5) * esc(P[:, 2], .9, 2.2) * esc(-np.abs(P[:, 0]), -.95, -.35); c = lerp(MIE, MIO, np.clip(silla * (.75 + .5 * ruido3(P, 1.8)), 0, 1)); cl = esc(-P[:, 2], -.7, 0) * .6; c = c * (1 - cl[:, None]) + np.asarray(CLA)[None, :] * cl[:, None]; return c * (.85 + .3 * esc(ruido3(P, 3.4, 5), -.5, .7)[:, None])
    pelo(cu, K(140000), lambda P, N_: .27 + .14 * esc(P[:, 2], 2.6, 3.5) + .08 * esc(-N_[:, 2], -.2, .8), col, lambda P, N_: np.stack([P[:, 0] * .3, -.12 * np.ones(len(P)), -np.ones(len(P))], 1), m, 21, .0072, .20, .24, lambda P, N_: P[:, 2] < .04)
    ca = vacio('cabeza_p', (0, .52, 4.10)); hijo(ca, G); cr = funde('craneo_p', [((0, .05, .32), (.62, .66, .52)), ((0, .55, .15), (.42, .40, .34)), ((0, 1.02, .06), (.26, .42, .22)), ((0, -.22, -.02), (.50, .42, .46)), ((-.32, .2, .1), (.34, .4, .32)), ((.32, .2, .1), (.34, .4, .32))], .05); cr.data.materials.append(pp); hijo(cr, ca)
    def colc(P, N_): h = esc(P[:, 1], .5, .9); c = lerp(MIE, MIO, np.clip(.55 * esc(P[:, 2], .3, .7) + .3 * ruido3(P, 2.2), 0, 1)); return c * (1 - h[:, None]) + np.asarray(CLA)[None, :] * h[:, None]
    pelo(cr, K(56000), lambda P, N_: .10 + .24 * esc(-P[:, 1], -.15, .5) * esc(-P[:, 2], -.5, .15), colc, lambda P, N_: np.stack([P[:, 0] * .5, -.9 + .75 * esc(-P[:, 1], .05, .5), -.25 - 1.1 * esc(-P[:, 1], .0, .5)], 1), m, 22, .0062, .16, .20)
    orejas = []
    for sx in (-1, 1):
        e = vacio('oreja_p', (sx * .50, .06, .62)); hijo(e, ca); o = funde('oreja_pm', [((sx * .10, 0, -.06), (.17, .20, .15)), ((sx * .21, .02, -.32), (.085, .27, .30)), ((sx * .22, .04, -.66), (.07, .25, .28)), ((sx * .20, .06, -.90), (.06, .16, .16))], .04); o.data.materials.append(pp); hijo(o, e)
        pelo(o, K(15000), lambda P, N_: .13 + .10 * esc(-P[:, 2], .3, .9), lambda P, N_: lerp(MIO, tuple(q * .6 for q in MIO), esc(-P[:, 2], .2, .9)), lambda P, N_: np.stack([np.zeros(len(P)), np.zeros(len(P)), -np.ones(len(P))], 1), m, 23 + sx, .0062, .12, .22); orejas.append(e)
    for sx in (-1, 1): q = ojo(.13, (.16, .07, .02), (.07, .03, .01)); q.location = (sx * .25, .66, .40); q.rotation_euler = (0, 0, math.pi - sx * .25); hijo(q, ca)
    nz = funde('nariz_p', [((0, 1.40, .16), (.13, .08, .09))], .02); nz.data.materials.append(plastico('nariz_p', (.012, .010, .010), .22, .05, .6)); hijo(nz, ca)
    co = vacio('cola_p', (0, -1.02, .42)); hijo(co, G); cl = funde('cola_pm', [((.10 * i, -.10 * i + .012 * i * i, .012 * i * i), (.17 - .006 * i, .17 - .006 * i, .17 - .006 * i)) for i in range(15)], .05); cl.data.materials.append(pp); hijo(cl, co)
    pelo(cl, K(30000), lambda P, N_: .26 + .16 * esc(P[:, 0], .2, 1.0), lambda P, N_: lerp(MIO, MIE, esc(-N_[:, 2] + ruido3(P, 2.5) * .5, -.4, .7)), lambda P, N_: np.stack([np.ones(len(P)), -.5 + .5 * P[:, 0], .1 + .5 * P[:, 0]], 1), m, 26, .0070, .22, .26)
    return dict(todo=G, cuerpo=cu, cabeza=ca, orejas=orejas, cola=co)
