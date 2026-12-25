"""Convierte los pases en dibujo anime: dos tonos, borde de luz naranja, tinta de color, sol y cielo pintado."""
import numpy as np, cv2, OpenEXR
def lee(r):
    P = {}
    for q in OpenEXR.File(r).parts:
        for k, c in q.channels.items(): P[(q.name()+'.' if 'ViewLayer' not in k else '')+k] = c
    def b(s):
        for k, v in P.items():
            q = k.replace('ViewLayer.', '')
            if q.startswith(s): return v.pixels.astype(np.float32)
        raise KeyError((s, list(P)))
    return {'col': b('Diffuse Color'), 'luz': b('Diffuse Direct')[..., 0], 'nor': np.stack([b('Normal.'+q).squeeze() for q in 'XYZ'], -1), 'z': b('Depth').squeeze(), 'id': b('Object Index').squeeze(), 'emi': b('Emission'), 'a': b('Combined')[..., 3]}
sm = lambda a, b, x: (lambda t: t*t*(3-2*t))(np.clip((x-a)/(b-a), 0, 1))
def srgb(x): x = np.clip(x, 0, 1); return np.where(x <= .0031308, 12.92*x, 1.055*np.power(np.maximum(x, 1e-6), 1/2.4)-.055)
C = lambda *c: np.array(c, np.float32)
def bordes(p, e=1.0):
    h, w = p['z'].shape; z = np.where(p['a'] > .5, p['z'], 400.); z = np.minimum(z, 400); lz = np.log(z+.3); idd = np.round(p['id']); K = np.ones((3, 3), np.uint8)
    dz = cv2.dilate(lz, K)-cv2.erode(lz, K); di = (cv2.dilate(idd, K) != cv2.erode(idd, K)).astype(np.float32); n = p['nor']; dn = sum(cv2.dilate(n[..., i], K)-cv2.erode(n[..., i], K) for i in range(3))
    per = (p['id'] >= 2).astype(np.float32); per = cv2.dilate(per, K)
    b = np.maximum(sm(.035, .10, dz), np.maximum(di*per, sm(.95, 1.5, dn)*np.where(np.abs(p['id']-4) < .5, .22, np.where(p['id'] >= 2, .55, .8)))); b *= np.where(z > 14, .35, 1)*np.where(z > 399, 0, 1)
    g = max(1.0, 1.5*h/1920*e); f = cv2.GaussianBlur(np.maximum(b, 0), (0, 0), g*.62); return np.clip(f*1.75, 0, 1)*np.where(per > 0, 1, .72)
def anime(p, cielo, k=1.0, tinta=1.0, sat=1.16, flor=1.0):
    """k: 0 = color plano sin sombras; 1 = luz completa"""
    c, L, n, idd, z = p['col'], p['luz'], p['nor'], p['id'], np.minimum(p['z'], 500); h, w = L.shape; cara = np.abs(idd-2) < .5; pelo = np.abs(idd-3) < .5
    u0 = np.where(cara, .05, .20); s = sm(u0, u0+np.where(cara, .06, .07), L)[..., None]; s2 = sm(.70, .78, L)[..., None]
    cie = np.clip(n[..., 2:3]*.5+.5, 0, 1)
    kc = np.where(cara, 1.45, 1.0)[..., None].astype(np.float32); somb = kc*c*(C(.50, .36, .62)*(1-cie)+C(.50, .50, .86)*cie)+c*c*C(.10, .02, .03); luzc = c*(C(1.10, .97, .80)+s2*C(.16, .13, .06))
    x = somb*(1-s)+luzc*s; bor = np.exp(-((L-(u0+.05))/.045)**2)[..., None]*(1-.35*cara[..., None]); x = x+bor*c*C(.55, .10, -.02)*.75
    if pelo.any():
        q = n[..., 2]+.035*np.sin(n[..., 0]*15); r = np.exp(-((q-.56)/.055)**2)*pelo; x = x*(1-r[..., None]*.0)+r[..., None]*(c*2.2+C(.05, .04, .07))*(.35+.65*s)
    fr = np.clip(1-np.abs(n[..., 1]), 0, 1); rim = sm(.80, .93, fr)*sm(.15, .5, -n[..., 0]*.80+n[..., 2]*.40)*(idd >= 2); x = x+rim[..., None]*C(1.0, .62, .25)*.42
    x = c*(1-k)*.92+x*k; em = p['emi']; x = np.where(em.max(-1, keepdims=True) > .002, em, x)
    b = bordes(p)[..., None]*tinta; x = x*(1-b)+(c*C(.16, .09, .14)+C(.012, .006, .016))*b
    f = (1-np.exp(-np.maximum(z-15, 0)/60))[..., None]*.50*k; x = x*(1-f)+C(1.0, .60, .55)*f
    a = p['a'][..., None]; x = x*a+cielo*(1-a) if cielo is not None else x
    x = np.clip(x, 0, 4)
    if flor and k > 0:
        m = np.clip(x-.70, 0, 1.2); q = cv2.resize(m, (w//4, h//4), interpolation=cv2.INTER_AREA); q = cv2.GaussianBlur(q, (0, 0), h/150)+.6*cv2.GaussianBlur(q, (0, 0), h/45); x = x+cv2.resize(q, (w, h))*C(1, .72, .5)*.42*flor
    g = srgb(x/(1+np.maximum(x.max(-1, keepdims=True)-1, 0)*.75)); y = g@C(.299, .587, .114); return np.clip(y[..., None]+(g-y[..., None])*sat, 0, 1)
def barro(p, fondo=(.36, .43, .53)):
    n, L = p['nor'], p['luz']; v = .30+.26*np.clip(n[..., 2]*.6-n[..., 1]*.5-n[..., 0]*.3, -1, 1)+.34*np.clip(L, 0, 1); a = p['a']; b = bordes(p)*.45; v = v*(1-b); x = v[..., None]*C(.93, .97, 1.04); f = (1-np.exp(-np.maximum(np.minimum(p['z'], 500)-9, 0)/40))[..., None]*.6
    h = L.shape[0]; F = (C(*fondo)*(1.25-.5*np.linspace(0, 1, h)[:, None, None])); x = x*(1-f)+F*f; return np.clip(x*a[..., None]+F*(1-a[..., None]), 0, 1).astype(np.float32)
