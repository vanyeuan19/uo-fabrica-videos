"""De los pases de Blender al dibujo: tres tonos con corte duro, contorno, luz de orilla, niebla, rayos de sol, brillo, grano."""
import numpy as np, cv2, OpenEXR
from math import *
sm = lambda a, b, x: (lambda t: t*t*(3-2*t))(np.clip((x-a)/(b-a), 0, 1))
def H(h): h = h.lstrip('#'); return np.array([int(h[i:i+2], 16)/255 for i in (0, 2, 4)], np.float32)
def lee(r):
    P = {}
    for q in OpenEXR.File(r).parts:
        for k, c in q.channels.items(): P[(q.name()+'.' if 'ViewLayer' not in k else '')+k] = c
    def b(s):
        for k, v in P.items():
            if k.replace('ViewLayer.', '').startswith(s): return v.pixels.astype(np.float32)
        raise KeyError((s, list(P)))
    return {'col': b('Diffuse Color'), 'luz': b('Diffuse Direct')[..., 0], 'nor': np.stack([b('Normal.'+q).squeeze() for q in 'XYZ'], -1), 'z': b('Depth').squeeze(), 'id': b('Object Index').squeeze(), 'emi': b('Emission'), 'a': b('Combined')[..., 3]}
def g2(x, s):
    h, w = x.shape[:2]; d = max(1, int(s/3)); 
    if d == 1: return cv2.GaussianBlur(x, (0, 0), s)
    y = cv2.resize(x, (max(2, w//d), max(2, h//d)), interpolation=cv2.INTER_AREA); return cv2.resize(cv2.GaussianBlur(y, (0, 0), s/d), (w, h))
def bordes(p, suaves=(20,), e=1.):
    h, w = p['z'].shape; z = np.where(p['a'] > .5, p['z'], 1e4); lz = np.log(z+.5); idd = np.round(p['id']); pl = np.isin(idd, (90, 140)); idd = np.where(pl, idd-40, idd); K = np.ones((3, 3), np.uint8); pl = cv2.dilate(pl.astype(np.uint8), np.ones((5, 5), np.uint8)) > 0; dz = cv2.dilate(lz, K)-cv2.erode(lz, K); di = (cv2.dilate(idd, K) != cv2.erode(idd, K)).astype(np.float32); dn = sum(cv2.dilate(p['nor'][..., i], K)-cv2.erode(p['nor'][..., i], K) for i in range(3))
    b = np.maximum(np.maximum(sm(.05, .14, dz), di), .8*sm(1.0, 1.6, dn)*~pl); nub = np.isin(idd, suaves); nub2 = cv2.dilate(nub.astype(np.uint8), K) > 0; b = np.where(nub2, 0, b)
    g = max(.7, 1.45*h/1920*e); return np.clip(cv2.GaussianBlur(b.astype(np.float32), (0, 0), g*.62)*1.7, 0, 1)
def cielo(E, w, h, cam):
    """E: arriba, medio, abajo, sol (dir, radio en grados, colores), estrellas"""
    yy, xx = np.mgrid[0:h, 0:w].astype(np.float32); R, f = cam; d = np.stack([(xx-w/2)/f, -(yy-h/2)/f, -np.ones_like(xx)], -1); d /= np.linalg.norm(d, axis=-1, keepdims=True); D = d@R.T.astype(np.float32); el = D[..., 2]
    x = np.zeros((h, w, 3), np.float32); c = E['cielo']; n = len(c)
    for i in range(n-1): (a, ca), (b, cb) = c[i], c[i+1]; k = sm(a, b, el)[..., None]; x = np.where((el >= a)[..., None], H(ca)*(1-k)+H(cb)*k, x) if i else H(ca)*(1-k)+H(cb)*k
    az = np.arctan2(D[..., 0], D[..., 1])
    if E.get('cirros'):   # tiras largas de nube pintadas
        for q, (e0, an, cc, op, fr) in enumerate([(a+j*b*1.1, b*(.9-.22*j), c_, o_*(1-.22*j), f_+j*1.3) for a, b, c_, o_, f_ in E['cirros'] for j in range(3)]): o = .055*np.sin(az*1.1+q)+ .010*np.sin(az*fr+q*2.1)+.005*np.sin(az*fr*2.7+q)+.003*np.sin(az*fr*6.1+q*5); b = np.clip(1-np.abs((el-e0-o)/(an*(.55+.45*np.sin(az*fr*.7+q*1.7)))), 0, 1); m = sm(.0, .12, b)*op*sm(-.55, .1, np.sin(az*fr*.55+q*2.9)); x = x*(1-m[..., None])+H(cc)*m[..., None]
    if E.get('estrellas'):
        r = np.random.default_rng(5); n = 520; A = r.uniform(-pi, pi, n); B = r.uniform(.02, 1, n); v = np.stack([np.sin(A)*np.sqrt(1-B*B), np.cos(A)*np.sqrt(1-B*B), B], -1)@R; ok = v[:, 2] < -.05; px = w/2+v[:, 0]/-v[:, 2]*f; py = h/2-v[:, 1]/-v[:, 2]*f; S = np.zeros((h, w), np.float32); mag = r.uniform(.3, 1, n)**3
        for i in np.where(ok & (px > 0) & (px < w) & (py > 0) & (py < h))[0]: cv2.circle(S, (int(px[i]*16), int(py[i]*16)), int(max(.8, 3.0*mag[i]*h/1920)*16), float(.35+.65*mag[i]), -1, cv2.LINE_AA, 4)
        x = x+(S*E['estrellas']*sm(.05, .4, el))[..., None]*H('#dfe6ff')
    s = E.get('sol'); m = None
    if s:
        v = np.array(s['dir'], np.float32); v /= np.linalg.norm(v); an = np.degrees(np.arccos(np.clip(D@v, -1, 1))); r = s['r']; px = degrees(1/f); m = np.clip((r-an)/px+.5, 0, 1); q = np.clip(an/r, 0, 1); d1 = H(s['c'][0])*(1-sm(.0, 1, q)[..., None])+H(s['c'][1])*sm(.0, 1, q)[..., None]; x = x+(np.exp(-np.maximum(an-r, 0)/(r*.55))*s.get('halo', .5))[..., None]*H(s['c'][2]); x = x*(1-m[..., None])+d1*m[..., None]*s.get('k', 1.25)
    return x, m, D
def rayos(m, cx, cy, n=26, largo=.55):
    """estira la luz desde el sol, tapada por lo que esté enfrente"""
    h, w = m.shape; e = 5; q = cv2.resize(m, (w//e, h//e), interpolation=cv2.INTER_AREA); o = np.zeros_like(q); cx, cy = cx/e, cy/e; t = 0
    for i in range(n): k = 1+largo*2.2*i/n; W = .94**i; M = np.float32([[k, 0, cx*(1-k)], [0, k, cy*(1-k)]]); o += W*cv2.warpAffine(q, M, (w//e, h//e)); t += W
    return cv2.resize(cv2.GaussianBlur(o/t, (0, 0), 1.6), (w, h))
def dibuja(p, E, cam, tm=0, semilla=0):
    """E = estilo del plano. pal: id -> (sombra, medio, luz) o None = color propio"""
    h, w = p['z'].shape; e = h/1920; ci, sol, D = cielo(E, w, h, cam); L, n, idd, z, c = p['luz'], p['nor'], np.round(p['id']), np.minimum(p['z'], 1e4), p['col']; c = c*np.where(np.isin(idd, (50, 51, 56, 57, 100, 101, 106)), E.get('piel', 1.22), np.where((idd >= 10) & (idd <= 12), E.get('ball', 1.7), 1))[..., None].astype(np.float32); R, f = cam
    if 'pielt' in E: q_ = np.isin(idd, (50, 51, 56, 100, 101, 106)); c = c.copy(); c[q_] *= np.array(E['pielt'], np.float32)
    nb_ = ((idd == 20) | ((idd >= 10) & (idd <= 16))).astype(np.float32); q_ = 4.5*e; L = np.where(nb_ > .5, g2(L*nb_, q_)/np.maximum(g2(nb_, q_), .02), L)
    s1 = sm(*E.get('corte', (.10, .16)), L)[..., None]; s2 = sm(*E.get('corte2', (.62, .68)), L)[..., None]; up = np.clip(n[..., 2:3]*.5+.5, 0, 1)
    som, med, luz = H(E['sombra']), H(E['media']), H(E['claro']); x = c*(som*(.72+.55*up)*(1-s1)+med*s1*(1-s2)+luz*s2)*E.get('gan', 1.5)
    for i, q in E.get('pal', {}).items():
        m = idd == i
        if m.any():
            nb = E.get('nieb_up', .5); a = H(q[0])*(1-nb+2*nb*up[m]); k = a*(1-s1[m])+H(q[1])*s1[m]*(1-s2[m])+H(q[2])*s2[m]
            if len(q) > 3: t3 = sm(.30, .36, L[m])[..., None]*(1-s2[m]); k = k*(1-t3)+H(q[3])*t3
            x[m] = k
    # orilla encendida por el sol: lo que mira hacia él y está de canto
    V = -D; sv = np.array(E['sol']['dir'] if E.get('sol') else E['luzdir'], np.float32); sv /= np.linalg.norm(sv); fr = 1-np.clip((n*V).sum(-1), 0, 1); hac = (n*sv).sum(-1); ri = sm(*E.get('rim', (.66, .74)), fr)*sm(-.05, .25, hac)*(p['a'] > .3); rk = np.where(np.isin(idd, E.get('sin_rim', ())), 0, 1); x = x+(ri*rk*E.get('rimk', .9))[..., None]*H(E['rimc'])
    if E.get('brillos') or E.get('hondo'):
        W = E['ojo']+D*z[..., None]; nu = (idd == 20)[..., None]
        for ce, ra, co, fu in E.get('brillos', ()): dd = ((W-np.array(ce, np.float32))/np.array(ra, np.float32)); x = x+nu*(fu*np.exp(-(dd*dd).sum(-1)))[..., None]*H(co)*(.35+.9*(1-up)+.5*(1-s1))
    em = p['emi']; x = x+em*E.get('emk', 1.)
    b = bordes(p, E.get('suaves', (20,)), E.get('linea', 1.))[..., None]*E.get('tinta', .92); x = x*(1-b)+H(E['trazo'])*b
    d0, d1, fk = E['niebla']; fo = (1-np.exp(-np.maximum(z-d0, 0)/d1))*fk; hz = E.get('bajo')   # niebla por distancia y por altura
    if hz: P = E['ojo']+D*z[..., None]; fo = np.maximum(fo, hz[2]*(1-sm(hz[0], hz[1], P[..., 2]))*sm(d0*.2, d0, z))
    fc = H(E['nieblac']); fc2 = fc if sol is None else fc*(1-.0)+.0; x = x*(1-fo[..., None])+fc2*fo[..., None]
    a = p['a'][..., None]; x = x*a+ci*(1-a)
    if sol is not None:
        sv2 = sv@R; cx, cy = w/2+sv2[0]/-sv2[2]*f, h/2-sv2[1]/-sv2[2]*f; vis = sol*(1-p['a']); sc = H(E['sol']['c'][2])
        if sv2[2] < 0: x = x+rayos(vis, cx, cy)[..., None]*sc*E.get('rayos', .55); x = x+g2(vis, 75*e)[..., None]*sc*E.get('abraza', .30)
    return x
def remata(x, E, tm, semilla):
    h, w = x.shape[:2]; e = h/1920; m = np.clip(x-E.get('umbral', .86), 0, 1.5); x = x+(g2(m, 9*e)*.55+g2(m, 34*e)*.42+g2(m, 110*e)*.25)*E.get('brillo', 1.)
    x = x/(1+np.maximum(x.max(-1, keepdims=True)-1, 0)*.80); x = np.clip(x, 0, 1); y = x@np.array([.299, .587, .114], np.float32); x = y[..., None]+(x-y[..., None])*E.get('sat', 1.08); yy, xx = np.ogrid[0:h, 0:w]; v = 1-E.get('vin', .34)*(((xx/w-.5)*1.25)**2+((yy/h-.5)*1.05)**2)*1.7; x = x*v[..., None].astype(np.float32)
    r = np.random.default_rng(semilla); g = cv2.GaussianBlur(r.normal(size=(h, w)).astype(np.float32), (0, 0), max(.6, 1.0*e)); x = x+(g*E.get('grano', .028)*(1-.5*np.abs(2*y-1)))[..., None]; return np.clip(x, 0, 1).astype(np.float32)

def lineas(x, cx, cy, t, col=(1, 1, 1), n=90, r0=.34, fu=.9, gr=1., sem=0):
    """líneas de velocidad que apuntan a un punto"""
    h, w = x.shape[:2]; R = np.random.default_rng(int(t*12)*7+sem); m = np.zeros((h, w), np.float32); cx, cy = cx*w, cy*h; L = hypot(w, h)
    for i in range(n): a = R.uniform(0, 2*pi); d = L*(r0+R.uniform(0, .20)); g = R.uniform(.0025, .010)*gr; p = np.array([(cx+d*cos(a), cy+d*sin(a)), (cx+L*cos(a-g), cy+L*sin(a-g)), (cx+L*cos(a+g), cy+L*sin(a+g))]); cv2.fillPoly(m, [(p*16).astype(np.int32)], 1., cv2.LINE_AA, 4)
    return x*(1-m[..., None]*fu)+np.array(col, np.float32)*m[..., None]*fu
def impacto(x, a, b, cx, cy, t, inv=False, p=None):
    """cuadro de impacto: dos tintas y rayas"""
    y = cv2.GaussianBlur(x@np.array([.299, .587, .114], np.float32), (0, 0), x.shape[0]/1920*4); m = sm(.42, .45, y)[..., None]; m = 1-m if inv else m
    if p is not None:   # figura recortada: fondo de un color, persona del otro, con sus luces y contornos
        fi = cv2.GaussianBlur((np.round(p['id']) >= 50).astype(np.float32), (0, 0), 1.); lu = sm(.10, .2, p['luz']); bo = bordes(p, (20,), 1.6); fg = np.clip(1-lu+bo, 0, 1); m = ((1-fi)+fi*(1-fg))[..., None]; m = 1-m if inv else m
    q = H(a)*(1-m)+H(b)*m; q = lineas(q, cx, cy, t, H(a) if not inv else H(b), 70, .40, 1, 1.2, 8) if p is not None else q; return lineas(q, cx, cy, t, H(b) if not inv else H(a), 120, .26, 1, 1.5, 3)
def grafo(x, P, col, r, cam, ojo, k=1.):
    """puntos del mundo como manchitas de color (pétalos, chispas)"""
    return x
