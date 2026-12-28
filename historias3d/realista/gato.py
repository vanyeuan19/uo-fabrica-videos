# El gato naranja sentado, para verlo de espaldas o de tres cuartos. Mira hacia +Y. Origen en el piso, entre las patas.
from animales import *

def rayas(P, k=0.):
    """Atigrado: bandas que rodean el cuerpo, rotas por ruido."""
    n = ruido3(P, 1.1, 3 + k); f = np.sin(P[:, 2] * 7.6 + n * 5.2 + np.abs(P[:, 0]) * 1.5); return esc(f, .25, .85) * esc(ruido3(P, 2.3, 9 + k), -.45, .1)

def gato(M, densidad=1.):
    G = vacio('gato'); m = pelo_mat('pelo_gato'); K = lambda n: int(n * densidad); piel_g = piel('piel_gato', (.42, .20, .09))
    # ---- cuerpo: pera sentada, ancas y espalda ----
    cu = funde('cuerpo', [((0, -.18, .78), (1.02, .98, .80)), ((0, .02, 1.45), (.82, .80, .80)), ((0, .22, 2.12), (.64, .60, .72)), ((0, .34, 2.62), (.52, .50, .52)), ((0, .36, 3.0), (.44, .42, .40)), ((-.72, .20, .52), (.46, .80, .56)), ((.72, .20, .52), (.46, .80, .56)), ((-.30, .78, .9), (.22, .22, .95)), ((.30, .78, .9), (.22, .22, .95))], .05)
    cu.data.materials.append(piel_g); hijo(cu, G)
    def col(P, N_):
        lomo = np.exp(-(P[:, 0] / .16) ** 2) * (N_[:, 1] < .2); r = np.maximum(rayas(P) * 1., lomo * .9); c = lerp(NAR, NAR2, r); cl = esc(N_[:, 1], .35, .9) * esc(P[:, 2], .3, 1.4); c = c * (1 - cl[:, None]) + np.asarray(BLA)[None, :] * cl[:, None]; b = esc(ruido3(P, 3.), -.5, .7); return c * (.86 + .26 * b[:, None])
    pe = lambda P, N_: np.stack([P[:, 0] * .25, -.15 - .25 * N_[:, 1] * 0, -np.ones(len(P))], 1)
    pelo(cu, K(125000), lambda P, N_: .24 + .10 * esc(-N_[:, 2], -.2, .8) + .07 * esc(P[:, 2], 2.0, 2.8), col, pe, m, 1, .0062, .22, .17, lambda P, N_: P[:, 2] < .04)
    # ---- cabeza ----
    ca = vacio('cabeza', (0, .44, 3.05)); hijo(ca, G)
    cr = funde('craneo', [((0, 0, .30), (.62, .60, .54)), ((-.30, .22, .16), (.34, .34, .30)), ((.30, .22, .16), (.34, .34, .30)), ((0, .56, .12), (.25, .22, .18)), ((0, -.22, .02), (.46, .40, .42))], .045); cr.data.materials.append(piel_g); hijo(cr, ca)
    def colc(P, N_):
        a = np.arctan2(P[:, 0], P[:, 2] + .35); r = esc(np.sin(a * 13 + ruido3(P, 1.6) * 1.8), .1, .8) * esc(P[:, 2], .12, .5); c = lerp(NAR, NAR2, r * .85); h = esc(P[:, 1], .42, .62) * esc(-P[:, 2], -.28, -.08); return c * (1 - h[:, None]) + np.asarray(BLA)[None, :] * h[:, None]
    def pec(P, N_): return np.stack([P[:, 0] * (.9 - .5 * esc(-P[:, 1], .1, .5)), -.9 + .75 * esc(-P[:, 1], .05, .5), (P[:, 2] - .3) * .7 * (1 - esc(-P[:, 1], .05, .5)) - .25 - 1.1 * esc(-P[:, 1], .0, .5)], 1)
    pelo(cr, K(62000), lambda P, N_: .085 + .21 * esc(-P[:, 1], -.15, .5) * esc(-P[:, 2], -.45, .15) + .06 * esc(-P[:, 1], -.25, .45) + .10 * esc(np.abs(P[:, 0]), .38, .62) * esc(-P[:, 2], -.25, .1), colc, pec, m, 2, .0052, .16, .19)
    # ---- orejas: concha curva con pelo corto atras y mechones adentro ----
    or_ = []
    for sx in (-1, 1):
        e = vacio('oreja', (sx * .37, .02, .66)); hijo(e, ca); n1, n2 = 14, 16; v = []; f = []
        for i in range(n1 + 1):
            t = i / n1; w = .31 * (1 - t) ** .72 * (1 + .25 * t); z = .62 * t
            for j in range(n2 + 1):
                u = j / n2 * 2 - 1; v.append((u * w + sx * .10 * t, -.02 - .16 * (1 - u * u) * (1 - t * .75) + .05 * t, z - .05 * u * u * (1 - t)))
        for i in range(n1):
            for j in range(n2): a = i * (n2 + 1) + j; f.append((a, a + 1, a + n2 + 2, a + n2 + 1))
        o = nuevo('oreja', v, f, piel('piel_oreja', (.60, .26, .18), .35, .5)); hijo(o, e)
        if o.data.polygons[len(f) // 2].normal.y > 0: o.data.flip_normals()
        pelo(o, K(9000), lambda P, N_: .07 + .05 * esc(-P[:, 2], -.25, 0), lambda P, N_: lerp(NAR, NAR2, esc(P[:, 2], .15, .6) * .8), lambda P, N_: np.stack([P[:, 0] * .4, np.zeros(len(P)), np.ones(len(P))], 1), m, 3 + sx, .0045, 0, .10)
        s = o.modifiers.new('s', 'SOLIDIFY'); s.thickness = .022; s.offset = -1; e.rotation_euler = (-.10, sx * .30, -sx * .30); or_.append(e)
    # bigotes
    mb = plastico('bigote', (.9, .88, .82), .25, 0, .2); rb = random.Random(4)
    for sx in (-1, 1):
        for i in range(9): a = rb.uniform(-.35, .30); L = rb.uniform(.75, 1.15); p = Vector((sx * .22, .68, .10 + a * .12)); hijo(tubo('big', [p, p + Vector((sx * L * .5, .10, a * L * .45 + .03)), p + Vector((sx * L, -.08, a * L * .8 - .08))], .0032, mb, res=8), ca)
    # ojos y nariz, por si voltea
    for sx in (-1, 1): q = ojo(.155, (.70, .50, .06), (.38, .33, .05), True); q.location = (sx * .235, .50, .33); q.rotation_euler = (.0, 0, math.pi - sx * .28); hijo(q, ca)
    nz = funde('nariz', [((0, .765, .19), (.055, .04, .035)), ((0, .775, .16), (.03, .03, .03))], .012); nz.data.materials.append(piel('nariz', (.62, .24, .20), .3, .35)); hijo(nz, ca)
    # ---- cola: pelo que sigue una linea que cambia en cada cuadro ----
    LC = 3.3; g = np.random.default_rng(8); n, sg = K(42000), 6; s0 = g.random(n) ** .9; an = g.random(n) * 2 * math.pi; mz = np.array([noise.noise(Vector((s * 9, math.cos(a) * 1.2, math.sin(a) * 1.2))) for s, a in zip(s0, an)]); L = (.20 + .07 * np.sin(s0 * 3.1)) * (.8 + .4 * g.random(n) + .25 * mz); R0 = .155 * (1 - .45 * s0 ** 2) * np.sqrt(np.clip((1 - s0) * 6, 0, 1))
    t = np.linspace(0, 1, sg)[None, :]; S = s0[:, None] * LC + L[:, None] * (.80 * t ** 1.3); fino = np.sqrt(np.clip((1 - s0) * 5, 0, 1)); RA = R0[:, None] + (L * fino)[:, None] * (.50 * t - .24 * t * t); AN = an[:, None] + (mz * .5 + g.normal(0, .12, n))[:, None] * t
    an_ = esc(np.sin(s0 * 34 + 1.), .1, .7); C = lerp(NAR, NAR2, np.maximum(an_ * .85, esc(s0, .86, .95)))
    h = D.hair_curves.new('cola_pelo'); h.add_curves([sg] * n); r = h.attributes.get('radius') or h.attributes.new('radius', 'FLOAT', 'POINT'); r.data.foreach_set('value', (.006 * np.broadcast_to(1 - .86 * t ** 1.6, (n, sg))).astype(np.float32).ravel()); c = h.attributes.new('color', 'FLOAT_COLOR', 'CURVE'); c.data.foreach_set('color', np.concatenate([C, np.ones((n, 1))], 1).astype(np.float32).ravel()); h.materials.append(m)
    co = D.objects.new('cola_pelo', h); bpy.context.scene.collection.objects.link(co); hijo(co, G); nu = tubo('cola', [(0, 0, i) for i in range(12)], .14, piel_g); hijo(nu, G)
    def pon_cola(pts):
        """pts: 12 puntos de la cola, en coordenadas del gato."""
        q = np.array(pts, float); k = np.concatenate([[0], np.cumsum(np.linalg.norm(np.diff(q, axis=0), axis=1))]); k = k / k[-1]; u = np.linspace(0, 1, 160)
        # suaviza la linea
        X = np.stack([np.interp(u, k, q[:, i]) for i in range(3)], 1); ke = np.hanning(25); ke /= ke.sum(); Xp = np.pad(X, ((12, 12), (0, 0)), mode='reflect', reflect_type='odd'); X = np.stack([np.convolve(Xp[:, i], ke, 'valid') for i in range(3)], 1)
        T = np.gradient(X, axis=0); T /= np.linalg.norm(T, axis=1)[:, None]; A = np.zeros_like(T); a = np.cross(T[0], (0, 0, 1.)); a = a if np.linalg.norm(a) > .1 else np.array((1., 0, 0)); a /= np.linalg.norm(a)
        for i in range(160): a = a - T[i] * a.dot(T[i]); a = a / np.linalg.norm(a); A[i] = a
        B = np.cross(T, A); f = np.clip(S / LC, 0, None); fi = np.clip(f, 0, 1); it = lambda Z: np.stack([np.interp(fi.ravel(), u, Z[:, i]) for i in range(3)], 1).reshape(n, sg, 3); W = it(X) + it(A) * (np.cos(AN) * RA)[..., None] + it(B) * (np.sin(AN) * RA)[..., None] + it(T) * ((f - fi) * LC)[..., None]
        W[:, :, 2] = np.maximum(W[:, :, 2], .012); h.position_data.foreach_set('vector', W.astype(np.float32).ravel()); h.update_tag()
        for b, i in zip(nu.data.splines[0].bezier_points, np.linspace(0, 152, 12).astype(int)): b.co = X[i]; b.radius = 1 - .5 * (i / 152) ** 2
    pon_cola([(.25 * i, -1.0, .2) for i in range(12)])
    return dict(todo=G, cuerpo=cu, cabeza=ca, orejas=or_, cola=pon_cola)
