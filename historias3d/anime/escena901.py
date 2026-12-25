"""901 «De bloques a anime»: escena, posturas, cámaras y pasos.  escena901.py <carpeta> <cuadro_a> <cuadro_b> <paso> <escala%> <muestras>"""
import sys, os, json; from azotea import *; import tinta
AQ = os.path.dirname(os.path.abspath(__file__)); TI = json.load(open(AQ+'/tiempos901.json')); B = TI['b']; FPS = 24
# B: inicio en segundos de cada parte: intro, azotea, personajes, color, plantas, sol, viento, papel, luz, chema, cielo, final, fin
U0 = B['viento']; bt = lambda n: B[n]-U0
def mez(a, b, k):
    if isinstance(a, dict): return {q: (mez(a[q], b[q], k) if q in a and q in b else b.get(q, a.get(q))) for q in {**a, **b}}
    if isinstance(a, (tuple, list)): return tuple(mez(x, y, k) for x, y in zip(a, b))
    return a*(1-k)+b*k
sm = tinta_sm
def boca(q, u):
    """abre la boca con el volumen real de la voz"""
    t = u+U0; m = None
    for t0, v in TI['boca'].get(q, []):
        i = (t-t0)*FPS
        if -.5 <= i < len(v): m = float(np.interp(i, range(len(v)), v))
    return m
def ojo(u, f=0, a=1.0):
    x = (u*.37+f) % 1; return a*(abs(x-.03)/.03 if x < .06 else 1) if u > .3 else a
# ---------- colibrí y papel ----------
P0 = V(.25, 1.08, 2.36); PM = V(.18, .30, 2.12); HL = V(.08, -.50, 1.06)
def bird(u):
    b, l, c, d, f = bt('papel'), bt('luz'), bt('chema'), bt('cielo'), bt('final'); w = V(.012*sin(5*u), .012*cos(4.1*u), .018*sin(6.3*u))
    if u > 90: return V(.02+.05*sin(1.7*u), -.55, 1.22)+w, 1.25+.2*sin(1.7*u), -.2
    m = b+1.45
    if u < l: k = sm(l-.55, l-.03, u); return PM*(1-k)+V(-.55, -.9, 1.75)*k+w, -.55-1.0*k, -.25+.5*k
    if u < c: k = sm(l-.2, l+.55, u); return V(-.35, -.7, 1.45)*(1-k)+HL*k+w, 1.35, -.30+.25*(1-k)
    if u < d: a = 2.0*(u-c); return V(-.38+.42*cos(a+.4), .02+.40*sin(a+.4), 1.80+.10*sin(1.3*a))+w, a+.4+pi, -.1
    if u < f: x = u-d; return V(.05+.20*x, -.50+.25*x, .95+.50*x)+w, 2.2+.3*x, -.6
    a = 1.5*(u-f); return V(.02+.62*sin(a), -.55-.15*cos(a), 1.42+.12*sin(2*a))+w, a+pi/2, -.15
def suelta(u):
    """papel que se desprende: (centro, giro, escala)"""
    b = bt('papel'); x = u-b-.55
    if x <= 0 or u > 90: return None
    k = sm(0, .90, x); p = P0*(1-k)+PM*k+V(.22*sin(5*x)*(1-k), -.10*sin(pi*k), .10*sin(pi*k)); return p, (.8*sin(6*x)+7*k*k, 3*k, 5*k*k), max(.0, 1-sm(.78, 1.0, x))*(1-.45*k)
# ---------- posturas ----------
def reposo_l(): return dict(mD=((-.24, .0, .40), (-.15, 0, -1), (.9, .3, 0), .2), mI=((.24, .0, .40), (.15, 0, -1), (-.9, .3, 0), .2), pD=(-.06, .0, .04), pI=(.06, .0, .04), cab=(0, 0, 0), incl=(0., 0.), lado=(0., 0.), gesto=(1, (0, 0), .0, .5, 0), pos=(.42, -.15, 0), giro=0., viento=0., falda=(0., 0.), baja=0., resp=0., tuerce=0.)
def reposo_c(): return dict(mD=((-.36, .0, .68), (-.12, 0, -1), (.9, .3, 0), .2), mI=((.36, .0, .68), (.12, 0, -1), (-.9, .3, 0), .2), codoD=(-.8, .4, -.4), codoI=(.8, .4, -.4), pD=(-.12, .0, .06), pI=(.12, .0, .06), cab=(0, 0, 0), incl=(0., 0.), lado=(0., 0.), gesto=(1, (0, 0), .0, .5, 0), pos=(-.42, .15, 0), giro=0., viento=0., baja=0., resp=0., tuerce=0.)
def saluda(u, a=1):
    s = sin(4.6*u); return dict(mD=((-.13, -.19, .72+.01*s), (.5, -.3, .8), (.5, .8, 0), .35), mI=((.29+.035*s, -.14, 1.05), (.35+.55*s, -.1, 1), (-.2, -1, 0), .08), pD=(-.07, .02, .04), pI=(.09, -.05, .04), cab=(-.10+.05*sin(1.9*u), .04, .08+.05*sin(2.3*u)), incl=(.012*sin(2.3*u), -.01), lado=(.012*sin(2.3*u+.4), 0), giro=-.15, falda=(.012*sin(2.3*u), 0.), baja=.006+.006*sin(4.6*u))
def pose_luz(u):
    r = reposo_l()
    if u <= 0: return r
    g = lambda **k: dict(gesto=k.get('g'), viento=1.25, resp=sin(2.2*u)); m = boca('luz', u); l, c, d, f = bt('luz'), bt('chema'), bt('cielo'), bt('final')
    if u > 90 or u < l-.02:
        p = {**r, **saluda(u), **g(g=(ojo(u, .2), (-.35, .15), .55+.2*sin(5*u), 1, .4))}; return p if u > 90 else mez(r, p, sm(0, .5, u))
    if u < c:   # descubre al colibrí
        x = u-l; k = sm(.0, .45, x); q = sm(1.1, 1.7, x); pp = bird(u)[0]; mx = float(np.clip((pp[0]-.42)*2.2, -.9, .9))
        return {**r, **g(g=(1.08*ojo(u, .55), (mx, .15), m if m is not None else .22+.25*(1-k), .8, .9)), 'mD': ((-.10, -.20, .74+.05*k+.05*q), (.4, -.35, .9), (.75, .6, 0), .30-.15*q), 'mI': ((.11, -.20, .74+.05*k+.05*q), (-.4, -.35, .9), (-.75, .6, 0), .30-.15*q), 'cab': (-.30-.08*sin(1.6*x), -.02, -.10*k+.06*sin(2.4*x)), 'incl': (-.015*k, -.03*k), 'giro': -.12, 'baja': .022*max(0, sin(2*pi*1.6*x))*(x > .5), 'homD': .010*k, 'homI': .010*k}
    if u < d: x = u-c; return {**r, **saluda(u), **g(g=(ojo(u), (-.3, .7), .4, 1, .5)), 'cab': (-.2, .28, 0)}
    if u < f:   # brinca con los brazos arriba
        x = u-d; y = max(0, sin(2*pi*1.35*x-.5)); ag = max(0, -sin(2*pi*1.35*x-.5)); s = sin(9*x); P = lambda q: (q, .02+.04*y, .04+.05*y)
        return {**r, **g(g=(ojo(u), (.1, .8), m if m is not None else .7, 1, .9)), 'pos': (.42, -.15, .20*y), 'baja': .055*ag, 'mD': ((-.335+.02*s, -.10, 1.00-.07*ag), (-.45+.3*s, 0, 1), (.2, -1, 0), .06), 'mI': ((.335+.02*s, -.10, 1.00-.07*ag), (.45+.3*s, 0, 1), (-.2, -1, 0), .06), 'pD': P(-.07), 'pI': (.07, .06*y, .04+.09*y), 'ptD': -.6*y, 'ptI': -.8*y, 'cab': (.10, .30, .05*s), 'incl': (0., .01), 'falda': (0., .0), 'viento': 1.25+.9*y, 'codoD': (-.8, .2, .1), 'codoI': (.8, .2, .1)}
    x = u-f; p = {**r, **saluda(u), **g(g=(ojo(u, .3), (.05, .05), m if m is not None else .5+.12*sin(6*u), 1, .5)), 'cab': (-.02+.05*sin(1.9*u), .0, .10*sin(2.3*u))}; p['giro'] = -.05; return p
def pose_chema(u):
    r = reposo_c()
    if u <= 0: return r
    m = boca('chema', u); s = sin(3.4*u); l, c, d, f = bt('luz'), bt('chema'), bt('cielo'), bt('final'); fu = 1.0 if c <= u < f else .35; a, b = .055*s*(.5+fu), .055*sin(3.4*u+pi)*(.5+fu)
    p = {**r, 'mD': ((-.03, -.33-.4*a, 1.02+a), (.7, -.4, .3), (.2, .3, -1), 1.0), 'mI': ((.23, -.36-.4*b, 1.16+b), (.1, -.6, .8), (-.9, 0, -.3), 1.0), 'codoD': (-.8, .2, -.7), 'codoI': (.8, .2, -.7), 'pD': (-.13, .03, .06), 'pI': (.14, -.08, .06), 'lado': (-.012+.014*sin(1.7*u), 0), 'incl': (.012*sin(1.7*u), -.02), 'giro': .18, 'viento': 1.25, 'resp': sin(1.9*u), 'baja': .008+.008*sin(3.4*u), 'tuerce': .05*s}
    if u > 90 or u < l: p.update(cab=(.35+.05*sin(1.3*u), .04, -.08+.04*sin(1.7*u)), gesto=(ojo(u, .6), (.5, .1), .22+.12*sin(4*u), 1, 0)); return p if u > 90 else mez(r, p, sm(.08, .65, u))
    if u < c: p.update(cab=(.45, -.10, 0), gesto=(ojo(u, .6), (.6, -.3), .15, 1, .5)); return p
    if u < d: x = u-c; k = sm(.0, .5, x)*(1-sm(1.9, 2.4, x)); p.update(cab=(.10+.12*sin(1.6*x), .02+.24*k, .06*sin(2.6*x)), gesto=(ojo(u, .35) if x < 2.0 else .05, (.35, .6*k), m if m is not None else .3, 1, .6), giro=.08); return p
    if u < f: p['mI'] = ((.31, -.30, 1.06+b), *p['mI'][1:]); p.update(cab=(.35, .28, 0), gesto=(ojo(u), (.4, .8), .4, 1, .5)); return p
    p.update(cab=(.12+.05*sin(1.5*u), .02, .05*sin(1.9*u)), gesto=(.05 if (u-f) % 2.2 > 1.2 else 1, (.1, 0), .28+.12*sin(6*u), 1, .3), giro=.10); return p
# ---------- montaje ----------
def monta():
    global LU, CH, KP
    limpiar(); GR.clear(); LU = Per(LUZ, pose_luz); CH = Per(CHEMA, pose_chema); azotea()
    def kp(u):
        c, d, f = bt('chema'), bt('cielo'), bt('final'); w = V(.28*sin(.9*u), 0, .16*sin(1.3*u)); a = V(1.95, 7, 5.6)
        if 0 < u < 90: a = a*(1-sm(c+.8, d, u))+V(1.15, 3.2, 5.55)*sm(c+.8, d, u); a = a*(1-sm(f-.05, f, u))+V(1.9, 7, 6.1)*sm(f-.05, f, u); a = a+V(0, 0, .55*sm(d, f, u)*(u < f))
        return a+w, .3+.16*sin(1.7*u), CH.P(u)['mI'][0]
    KP = kp; papalote(kp); colibri(bird); petalos()
    # muñecos y macetas de cubos para el arranque
    g = '#b9bdc6'; m = mat(g); G = 'bloques'
    for x, y, e, W, T, cd in ((.42, -.15, .17, .10, .80, .48), (-.42, .15, .172, .155, 1.25, .78)):
        caja('bq', (x, y, T+.22), (e*2, e*1.9, e*2.1), m, 40, grupo=G); caja('bq', (x, y, (T+cd)/2), (W*2, W*1.5, T-cd), m, 41, grupo=G)
        for q in (-1, 1): caja('bq', (x+q*W*.52, y, cd/2), (W*.8, W*.9, cd-.01), m, 42, grupo=G); caja('bq', (x+q*(W+.055), y, (T+cd)/2-.03), (.075, .085, T-cd+.02), m, 43, grupo=G)
    for x, y, w, h in ((1.12, 1.18, .42, 1.0), (-.62, 1.28, .5, .5), (.28, 1.32, .4, .5), (-1.38, 1.25, .4, .5), (1.62, -.30, .45, .55), (-1.36, -.62, .45, .55), (1.62, .5, .5, 1.2)): caja('bq', (x, y, h/2), (w, w, h), m, 1, grupo='bloquesp')
PIV = {}
def pone(o, k, dz=0, piv=None, M=None):
    """escala k desde la base de la pieza y sube dz"""
    k = float(k); o.hide_render = bool(k <= .003)
    if k <= .003: return
    if M is not None: o.matrix_world = M; return
    if abs(k-1) < 1e-4 and abs(dz) < 1e-5: o.matrix_world = Matrix.Identity(4); return
    if o.name not in PIV: v = np.empty(len(o.data.vertices)*3, np.float32); o.data.vertices.foreach_get('co', v); v = v.reshape(-1, 3); PIV[o.name] = ((v[:, 0].min()+v[:, 0].max())/2, (v[:, 1].min()+v[:, 1].max())/2, v[:, 2].min())
    c = Vector(piv if piv is not None else PIV[o.name]); o.matrix_world = Matrix.Translation(c+Vector((0, 0, dz)))@Matrix.Scale(k, 4)@Matrix.Translation(-c)
def bote(x): return 0 if x <= 0 else 1 if x >= 1 else 1+2.4*(x-1)**3+1.4*(x-1)**2   # llega, se pasa tantito y asienta
def pasos(t, bloques=False):
    """qué se ve en cada momento"""
    intro = t < B['azotea']; e = lambda n, d=0, w=.42: 1.0 if intro else bote((t-B[n]-d)/w); v = lambda n, k: [pone(o, k if not callable(k) else k(i)) for i, o in enumerate(GR[n])]
    if bloques:
        for n in ('luz', 'chema', 'plantas', 'papel', 'vuelo', 'colibri', 'magia'): v(n, 0)
        for n in ('estructura', 'ciudad', 'bloques', 'bloquesp'): v(n, 1)
        return
    n = len(GR['estructura']); v('estructura', lambda i: e('azotea', .02+1.3*i/n)); a = 1 if intro else sm(1.0, 2.5, t-B['azotea'])
    for i, o in enumerate(GR['ciudad']): pone(o, 1, -14*(1-a) if a < 1 else 0)
    v('bloquesp', 0 if intro else e('azotea', 1.5)*(1-sm(0, .15, t-B['plantas']))); q = B['personajes']; v('bloques', lambda i: 0 if intro else e('azotea', 2.3+.09*i)*(1-sm(.42, .55, t-q)))
    for n_, d, pv in (('chema', .42, (-.42, .15, 0)), ('luz', .62, (.42, -.15, 0))): [pone(o, e(n_ and 'personajes', d, .5), 0, pv) for o in GR[n_]]
    if not intro and t-q < .62: [pone(o, 1) for o in GR['bloques'][:6]] if t-q < .62 else 0
    if not intro and .42 <= t-q: [pone(o, 0) for o in GR['bloques'][6:]]
    m = len(GR['plantas']); v('plantas', lambda i: e('plantas', 2.05 if GR['plantas'][i].name.startswith('g') and GR['plantas'][i].pass_index > 30 else .05+1.7*((i*7) % m)/m, .5)); v('papel', e('plantas', .5, .5) if not intro else 1); v('magia', 1 if intro or t > B['viento'] else 0); v('vuelo', 1 if intro or t > B['viento']+.1 else 0); u = t-U0
    k = 1.0 if intro else (sm(1.40, 1.62, u-bt('papel'))); v('colibri', 0)
    if k > 0: c = bird(reloj(t))[0]; [pone(o, k, 0, c) for o in GR['colibri']]
    s = None if intro else suelta(u)
    for o in GR['suelta']:
        if s: (p, (x, y, z), f) = s; pone(o, f, M=Matrix.Translation(Vector(p))@Matrix.Rotation(z, 4, 'Z')@Matrix.Rotation(y, 4, 'Y')@Matrix.Rotation(x, 4, 'X')@Matrix.Scale(max(f, .004), 4)@Matrix.Translation(-Vector(P0)))
def reloj(t): return 100+t if t < B['azotea'] else max(0, t-U0)
def camino(P, x): return tuple(tuple(np.array(a)*(1-x)+np.array(b)*x) if isinstance(a, tuple) else a*(1-x)+b*x for a, b in zip(*P))
def toma(t):
    u = t-U0; f = lambda a, b: (t-B[a])/(B[b]-B[a]); r = (.006*sin(1.1*t), 0, .005*sin(1.4*t))
    if t < B['azotea']: c = camino((((.05, -4.25, 1.30), (.0, .3, 1.22), 38), ((.50, -3.65, 1.08), (-.02, .3, 1.18), 38)), sm(0, 1, f('intro', 'azotea')))
    elif t < B['papel']: c = camino((((1.35, -5.0, 1.95), (.0, .3, 1.15), 38), ((.25, -3.70, 1.08), (-.02, .3, 1.20), 38)), sm(0, 1, f('azotea', 'papel'))*.7+.3*f('azotea', 'papel'))
    elif t < B['luz']: x = u-bt('papel'); c = camino((((.50, -.95, 1.80), (.25, 1.0, 2.36), 56), ((.05, -.95, 1.98), (.18, .30, 2.14), 50)), sm(.4, 1.6, x))
    elif t < B['chema']: c = camino((((.46, -2.05, 1.18), (.23, -.15, 1.04), 48), ((.36, -1.80, 1.08), (.23, -.15, 1.03), 52)), sm(0, 1, f('luz', 'chema')))
    elif t < B['cielo']: c = camino((((.10, -2.25, 1.30), (-.36, .1, 1.42), 50), ((-.12, -1.95, 1.22), (-.36, .1, 1.45), 48)), sm(0, 1, f('chema', 'cielo')))
    elif t < B['final']: c = camino((((.95, -2.25, .30), (.30, .3, 1.45), 29), ((.80, -2.05, .34), (.36, .3, 1.95), 27)), sm(0, 1, f('cielo', 'final')))
    else: c = camino((((.25, -2.9, 1.12), (.0, .3, 1.15), 38), ((.55, -4.75, 1.62), (.0, .3, 1.42), 35)), sm(0, 1, f('final', 'fin')))
    return tuple(a+b for a, b in zip(c[0], r)), c[1], c[2]
def proy(p, w, h):
    c = bpy.context.scene.camera; M = np.array(c.rotation_euler.to_matrix()); q = (np.array(p)-np.array(c.location))@M; f = c.data.lens/36*h; return w/2+q[0]/-q[2]*f, h/2-q[1]/-q[2]*f, f/-q[2]
def barrido(h, w, x, alto=.10):
    """máscara de abajo hacia arriba con orilla diagonal, y la raya de luz"""
    Y = (np.arange(h)[:, None]/h+.10*(np.arange(w)[None]/w-.5)); y = 1.12-1.24*x; m = np.clip((Y-y)/.004, 0, 1).astype(np.float32); return m[..., None], np.exp(-((Y-y)/.006)**2).astype(np.float32)[..., None]+.35*np.exp(-((Y-y)/.035)**2).astype(np.float32)[..., None]
RA = np.array([1., .86, .45], np.float32)
def pase(ruta): dibuja(ruta); p = tinta.lee(ruta); os.remove(ruta); return p
def imagen_final(t, pan, tmp):
    u = reloj(t); 
    for q in (LU, CH): q.t = None
    pasos(t); cuadro(u); LU.cara(u); CH.cara(u); camara(*toma(t)); p = pase(tmp); h, w = p['z'].shape
    ce = lambda: cielo(pan, w, h, 0 if 0 <= t-B['azotea'] < U0-B['azotea'] else (t if t < B['azotea'] else t-U0)); plano = np.array([.30, .62, .95], np.float32)*np.linspace(.75, 1.15, h)[:, None, None]
    if t < B['azotea']:
        x = tinta.anime(p, ce()); pasos(t, True); cuadro(0) if False else None; g = tinta.barro(pase(tmp)); f = t/B['azotea']; d = w*(.5+.34*sin(2*pi*f*1.0-.5) if f < .74 else .5+.34*sin(2*pi*.74-.5)*(1-sm(.74, .98, f))+.62*sm(.74, .98, f)); X = np.arange(w)[None, :, None]; m = np.clip(X-d, 0, 1); x = x*(1-m)+g*m; r = np.clip(1.8*h/1920*2.2-np.abs(X-d), 0, 1); return x*(1-r)+r
    if t < B['color']: return tinta.barro(p)
    if t < B['sol']:
        x = tinta.anime(p, plano, 0, 1, 1.05, 0); f = sm(.0, 1.0, (t-B['color'])/.95)
        if f < 1: m, r = barrido(h, w, f); x = x*m+tinta.barro(p)*(1-m); x = x+r*RA*.9
        return np.clip(x, 0, 1)
    f = (t-B['sol']-.1)/1.05; x = tinta.anime(p, ce())
    if f < 1: m, r = barrido(h, w, sm(0, 1, f)); x = np.clip(x*m+tinta.anime(p, plano, 0, 1, 1.05, 0)*(1-m)+r*RA*.9, 0, 1)
    return chispas(x.astype(np.float32), t) if t > U0 else x
def chispas(x, t):
    """destello del cambio y polvo de luz detrás del colibrí"""
    h, w = x.shape[:2]; u = t-U0; b = bt('papel')+1.45; 
    if u < b-.35: return x
    lz = np.zeros((h, w, 3), np.float32); e = h/1920; R = random.Random(9)
    for i in range(int((u-1.1)*30), int(u*30)+1):   # rastro
        t0 = i/30; R.seed(i); 
        if t0 < b: continue
        q = [B[k]-U0 for k in ('luz', 'chema', 'cielo', 'final') if B[k] <= t]
        if q and t0 < max(q)-.3: continue
        ed = (u-t0)/1.1; p = bird(t0)[0]+V(R.gauss(0, .03), R.gauss(0, .03), R.gauss(0, .03)-.10*ed); X, Y, _ = proy(p, w, h); r = R.uniform(3, 9)*e*(1-ed)
        if 0 < X < w and 0 < Y < h and r > .5: estrella(lz, X, Y, r, R.choice(((1, .85, .35), (1, .5, .8), (.5, 1, .95))))
    k = (u-b+.10)
    if -.1 < k < .9:
        X, Y, _ = proy(PM, w, h); f = max(0, 1-abs(k-.10)/.22) if k < .32 else 0; cv2.circle(lz, (int(X), int(Y)), int((60+520*k)*e) if k > 0 else 30, (.9*max(0, 1-k/.6), .75*max(0, 1-k/.6), .35*max(0, 1-k/.6)), max(1, int(14*e*max(.1, 1-k))), cv2.LINE_AA)
        for i in range(40): R.seed(i+500); a = R.uniform(0, 2*pi); d = R.uniform(120, 620)*(1-math.exp(-4*max(0, k)))*e; r = R.uniform(6, 17)*e*max(0, 1-k/.9); r > .6 and estrella(lz, X+d*cos(a), Y+d*sin(a)+140*k*k*e, r, R.choice(((1, .85, .35), (1, .45, .75), (.4, .95, 1))))
        if f > 0: yy, xx = np.mgrid[0:h, 0:w]; lz += (1.5*f*np.exp(-((xx-X)**2+(yy-Y)**2)/(260*e)**2))[..., None].astype(np.float32)*np.array([1, .93, .70], np.float32)
    g = cv2.resize(cv2.GaussianBlur(cv2.resize(lz, (w//4, h//4), interpolation=cv2.INTER_AREA), (0, 0), h/260), (w, h)); return np.clip(x+lz+g*1.3, 0, 1)
def estrella(im, x, y, r, c):
    p = np.array([(x+(r*1.7 if i % 2 == 0 else r*.42)*cos(i*pi/4), y+(r*1.7 if i % 2 == 0 else r*.42)*sin(i*pi/4)) for i in range(8)]); cv2.fillPoly(im, [(p*16).astype(np.int32)], c, cv2.LINE_AA, 4)
if __name__ == '__main__':
    d, a, b, pa, esc, mu = sys.argv[1], *map(int, sys.argv[2:7]); os.makedirs(d, exist_ok=True); monta(); prepara(esc=esc, mu=mu); f = '/tmp/pan901.npy'
    if not os.path.exists(f): np.save(f, panorama())
    pan = np.load(f)
    for i in range(a, b, pa): x = imagen_final(i/FPS+.001, pan, f'/tmp/p901_{a}.exr'); cv2.imwrite(f'{d}/{i:05d}.jpg', (np.clip(x, 0, 1)[..., ::-1]*255+.5).astype(np.uint8), [cv2.IMWRITE_JPEG_QUALITY, 96]); print('CUADRO', i, flush=True)
