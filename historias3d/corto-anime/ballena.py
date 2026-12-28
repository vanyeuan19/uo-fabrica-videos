"""La ballena del amanecer: cuerpo por anillos que sigue una curva, aletas, cola, ojo y bordado que brilla."""
from base import *; import cairo
L = 120.; NS, NK = 190, 112
def perfil(s):
    """s 0 (hocico) a 1 (cola): medio ancho, alto de arriba, alto de abajo, desvío del centro"""
    x = np.array([0, .012, .04, .09, .16, .25, .34, .45, .56, .68, .80, .90, .96, 1.0])
    f = lambda y: np.interp(s, x, y); from scipy.interpolate import PchipInterpolator as Q; g = lambda y: Q(x, y)(s)
    return g([.2, 2.6, 5.3, 8.0, 10.2, 11.6, 11.8, 11.0, 9.2, 6.6, 3.9, 2.0, 1.35, .9]), g([.2, 1.6, 2.9, 4.3, 5.8, 7.4, 8.6, 9.0, 8.0, 6.2, 4.2, 2.7, 2.0, .5]), g([.2, 3.0, 6.0, 9.2, 11.2, 12.0, 11.4, 9.6, 7.6, 5.4, 3.6, 2.3, 1.7, .5]), g([-1.2, -1.1, -.9, -.5, -.1, 0, 0, 0, 0, .2, .4, .5, .5, .5])
def bordado(W=4096, H=2048):
    """x = del hocico a la cola, y = vuelta (0 lomo, 1/2 panza). Devuelve color y máscara de brillo."""
    s1 = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); c = cairo.Context(s1); s2 = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); g = cairo.Context(s2)
    def rgb(h): h = h.lstrip('#'); return [int(h[i:i+2], 16)/255 for i in (0, 2, 4)]
    c.set_source_rgb(*rgb('#4650b0')); c.paint()
    # panza clara con orilla curva y pliegues
    c.set_source_rgb(*rgb('#cfc4ea')); c.move_to(0, H*.31)
    for x in np.linspace(0, 1, 90): c.line_to(W*x, H*(.29+.03*sin(9*x)+.17*max(0, x-.42)/.58*1.25))
    for x in np.linspace(1, 0, 90): c.line_to(W*x, H*(.71-.03*sin(9*x)-.17*max(0, x-.42)/.58*1.25))
    c.close_path(); c.fill(); c.set_source_rgb(*rgb('#6f63ad')); c.set_line_width(7)
    for i in range(23):
        y = .345+.31*i/22; c.move_to(W*.045, H*(.5+(y-.5)*.72)); fin = .50-.16*abs(y-.5)/.155
        c.curve_to(W*.14, H*y, W*.3, H*y, W*fin, H*(.5+(y-.5)*.85)); c.stroke()
    # boca
    for q in (1, -1):
        Y = lambda y: H*(y if q > 0 else 1-y); c.set_source_rgb(*rgb('#120c33')); c.set_line_width(20); c.set_line_cap(cairo.LINE_CAP_ROUND); c.move_to(0, Y(.30)); c.curve_to(W*.07, Y(.235), W*.14, Y(.245), W*.205, Y(.315)); c.stroke()
        # manchas claras
        R = random.Random(4)
        for _ in range(150):
            x, y = R.uniform(.02, .95), R.uniform(.02, .27); r = R.uniform(3, 12); c.set_source_rgba(*rgb('#8f96e0'), .8); c.arc(W*x, Y(y), r, 0, 7); c.fill()
    # bordado luminoso: flores, hojas, grecas, estrellas
    g.set_line_cap(cairo.LINE_CAP_ROUND); g.set_line_join(cairo.LINE_JOIN_ROUND); K = lambda h, a=1: g.set_source_rgba(*rgb(h), a); ASP = 1.9  # estira a lo largo
    def con(x, y, r, a, fn):
        g.save(); g.translate(W*x, H*y); g.scale(r/100., r/100.); g.rotate(a); fn(); g.restore()
    def petalo(a, l, w):
        g.save(); g.rotate(a); g.move_to(12, 0); g.curve_to(l*.35, -w, l*.8, -w*.9, l, 0); g.curve_to(l*.8, w*.9, l*.35, w, 12, 0); g.restore()
    def flor(n, l, w, c1, c2):
        def f():
            for i in range(n): K(c1); petalo(i*2*pi/n, l, w); g.fill()
            for i in range(n): K('#1a1450'); petalo(i*2*pi/n, l*.72, w*.42); g.fill()
            for i in range(n): K(c2); g.arc(l*1.14*cos((i+.5)*2*pi/n), l*1.14*sin((i+.5)*2*pi/n), 6.5, 0, 7); g.fill()
            K(c2); g.arc(0, 0, 17, 0, 7); g.fill(); K('#1a1450'); g.arc(0, 0, 8, 0, 7); g.fill()
        return f
    def rizo(c1):
        def f():
            K(c1); g.set_line_width(12); g.move_to(-150, 30); g.curve_to(-80, -70, 40, -70, 60, 0); g.curve_to(70, 50, 0, 60, -5, 20); g.curve_to(-8, -5, 25, -10, 28, 12); g.stroke()
            for i in range(4): g.save(); g.translate(-120+42*i, -8-24*sin(.8*i+.3)); g.rotate(-.9+.35*i); petalo(0, 58, 15); g.fill(); g.restore()
        return f
    def ave():
        K('#ffe08a'); g.move_to(-70, 10); g.curve_to(-30, -45, 30, -30, 60, -20); g.line_to(92, -8); g.line_to(60, 0); g.curve_to(40, 40, -20, 40, -70, 10); g.fill(); K('#35f0d8'); g.move_to(-10, -18); g.curve_to(-30, -90, -80, -90, -95, -70); g.curve_to(-60, -60, -40, -30, -38, -5); g.fill()
        for i in range(3): g.set_line_width(10); g.move_to(-65, 10); g.curve_to(-100, 5+18*i, -130, -10+26*i, -150, 6+30*i); g.stroke()
    T, O, M = '#35f0d8', '#ffd25e', '#ff5fa2'
    for q in (1, -1):
        Y = lambda y: y if q > 0 else 1-y
        for x, y, r, n, a, b in ((.30, .155, 118, 8, T, O), (.415, .10, 84, 6, O, T), (.50, .175, 104, 8, M, O), (.60, .10, 78, 7, T, M), (.68, .175, 74, 8, O, T), (.76, .105, 58, 6, M, O), (.835, .17, 50, 6, T, O), (.235, .055, 62, 6, M, O)): con(x, Y(y), r, .2, flor(n, 92, 26, a, b))
        for x, y, r, a, k in ((.365, .20, 70, 0, T), (.455, .235, 62, .3, O), (.555, .225, 60, .1, T), (.355, .055, 62, .2, O), (.475, .045, 60, -.1, T), (.64, .235, 50, .1, M), (.725, .20, 48, .1, T), (.55, .045, 56, .1, M), (.68, .05, 50, 0, T), (.80, .05, 42, 0, O)): con(x, Y(y), r, a*q, rizo(k))
        for x, y, r in ((.255, .215, 66), (.585, .165, 54), (.79, .215, 40)): con(x, Y(y), r, 0, ave)
        # greca que recorre el costado
        K(O); g.set_line_width(9); P = [(.215+.70*i/160, (.272+.03*sin(9*(.215+.70*i/160))+.17*max(0, .215+.70*i/160-.42)/.58*1.25-.018)) for i in range(161)]
        for i in range(0, 160, 2):
            (x0, y0), (x1, y1) = P[i], P[i+1]; g.move_to(W*x0, H*Y(y0)); g.line_to(W*x0, H*Y(y0-.017)); g.line_to(W*x1, H*Y(y1-.017)); g.line_to(W*x1, H*Y(y1)); g.stroke()
        R = random.Random(8); K(T)
        for _ in range(210): x, y = R.uniform(.03, .95), R.uniform(.015, .25); g.arc(W*x, H*Y(y), R.uniform(2.5, 6.5), 0, 7); g.fill()
        for i in range(7): x = .045+.026*i; K(O if i % 2 else T); con(x, Y(.13-.008*i), 26+2*i, 0, flor(4, 80, 24, O if i % 2 else T, M))
    a = lambda s: np.frombuffer(s.get_data(), np.uint8).reshape(H, W, 4)[..., [2, 1, 0, 3]].copy()
    b = a(s2); m = b[..., 3:4].astype(np.float32)/255; col = a(s1); k = b[..., :3].astype(np.float32); col[..., :3] = (col[..., :3]*(1-m*.75)+k*.55*.75*(m > 0)).clip(0, 255).astype(np.uint8); b[..., 3] = 255; return col, b
def mat_piel(col, luz):
    m = bpy.data.materials.new('piel'); m.use_nodes = True; N, K = m.node_tree.nodes, m.node_tree.links; N.clear(); o = N.new('ShaderNodeOutputMaterial'); a = N.new('ShaderNodeAddShader'); d = N.new('ShaderNodeBsdfDiffuse'); e = N.new('ShaderNodeEmission')
    t = N.new('ShaderNodeTexImage'); t.image = col; t2 = N.new('ShaderNodeTexImage'); t2.image = luz; K.new(t.outputs[0], d.inputs[0]); K.new(t2.outputs[0], e.inputs[0])
    uv = N.new('ShaderNodeUVMap'); sp = N.new('ShaderNodeSeparateXYZ'); r = N.new('ShaderNodeMapRange'); r.name = 'ola'; r.interpolation_type = 'SMOOTHSTEP'; K.new(uv.outputs[0], sp.inputs[0]); K.new(sp.outputs[0], r.inputs[0]); K.new(r.outputs[0], e.inputs[1])
    K.new(d.outputs[0], a.inputs[0]); K.new(e.outputs[0], a.inputs[1]); K.new(a.outputs[0], o.inputs[0]); return m
def ola(m, frente, k=1.6, ancho=.12):
    """el bordado se enciende de la cabeza a la cola; frente va de 0 a 1.2"""
    r = m.node_tree.nodes['ola']; r.inputs[1].default_value = frente-ancho; r.inputs[2].default_value = frente; r.inputs[3].default_value = k; r.inputs[4].default_value = 0
class Ballena:
    """cur(s, t) -> punto (m) de la columna; s en metros desde el hocico. rollo(t), aleta(t) -> (abre, barre), cola(t)"""
    def __init__(b, cur, rollo=lambda t: 0, aleta=lambda t: (0, 0), cola=lambda t: 0, ojo=lambda t: (1, 0, 0), idx=10):
        b.cur, b.rollo, b.aleta, b.cola, b.ojo = cur, rollo, aleta, cola, ojo; b.t = None
        s = np.linspace(0, 1, NS)**1.12; b.s = s; w, a, d, z = perfil(s); q = np.linspace(0, 2*pi, NK+1); b.q = q; ca, sa = np.cos(q), np.sin(q)
        up = np.where(ca[None] > 0, a[:, None], d[:, None]); e = .92; f = lambda x: np.sign(x)*np.abs(x)**e
        pl = np.where((ca < -.05)[None], 1-.022*(.5+.5*np.cos(q*46))[None]*np.interp(s, [.04, .1, .40, .5], [0, 1, 1, 0])[:, None], 1)
        qj = np.exp(-((q-.30*2*pi)/.16)**2)+np.exp(-((q-.70*2*pi)/.16)**2)   # labio
        lab = 1+.045*qj[None]*np.interp(s, [0, .03, .17, .215], [0, 1, 1, 0])[:, None]
        b.loc = np.stack([f(sa)[None]*w[:, None]*pl*lab, f(ca)[None]*up*pl*lab+z[:, None]], -1)  # (NS, NK+1, 2): lado, alto
        k = NK+1; F = [(i*k+j, (i+1)*k+j, (i+1)*k+j+1, i*k+j+1) for i in range(NS-1) for j in range(NK)]; uv = np.stack([np.repeat(s[:, None], k, 1), np.repeat(1-q[None]/(2*pi), NS, 0)], -1).reshape(-1, 2)
        A, B = bordado(); b.m = mat_piel(imagen('piel', A), imagen('luces', B)); b.m2 = mat('#4650b0')
        din('cuerpo', b.cuerpo, b.m, F, idx, 'ballena', uv=uv)
        # aletas largas
        n, m = 34, 15; u = np.linspace(0, 1, n); v = np.linspace(-1, 1, m); G = [(i*m+j, i*m+j+1, (i+1)*m+j+1, (i+1)*m+j) for i in range(n-1) for j in range(m-1)]; o = n*m; G2 = G+[tuple(x+o for x in reversed(q)) for q in G]+[(i*m, (i+1)*m, (i+1)*m+o, i*m+o) for i in range(n-1)]+[((i+1)*m+m-1, i*m+m-1, i*m+m-1+o, (i+1)*m+m-1+o) for i in range(n-1)]
        cu = 5.0*np.sqrt(np.clip(1-u**3.2, 0, 1))*(.62+.75*np.sin(pi*np.clip(u*1.05+.10, 0, 1))**.8*.6); bor = 1+.10*np.sin(u*34)*(u > .12)
        b.al = []
        for sg in (0, 1):
            x = -v[None]*cu[:, None]*np.where(v[None] < 0, bor[:, None], 1)-7.5*u[:, None]**1.7; y = np.repeat(38*u[:, None], m, 1); h = (1.35*(1-u[:, None]*.75))*np.sqrt(np.clip(1-v[None]**2, 0, 1)); b.al.append(np.stack([x, y, h], -1))
        T = np.stack([np.repeat(u[:, None], m, 1), np.repeat(v[None]*.5+.5, n, 0)], -1).reshape(-1, 2); ima, iml = b.tela(); mm = mat_piel(imagen('alt', ima), imagen('all', iml)); b.ma = mm
        for lado in (1, -1): din('aleta', lambda t, l=lado: b.aletas(t, l), mm, G2, idx+1, 'ballena', uv=np.vstack([T, T]))
        # cola
        n2 = 30; u2 = np.linspace(0, 1, n2); G = [(i*m+j, i*m+j+1, (i+1)*m+j+1, (i+1)*m+j) for i in range(n2-1) for j in range(m-1)]; o = n2*m; G3 = G+[tuple(x+o for x in reversed(q)) for q in G]
        fr = 7.6*u2**1.25-1.6*np.sin(pi*u2); at = -(6.5*np.sqrt(np.clip(1-u2**2, 0, 1))*(1-.25*np.sin(pi*u2)))-7.6*u2**1.25*1.0-3.2*u2; x = -(fr[:, None]*(1-(v[None]*.5+.5)))+(at[:, None])*(v[None]*.5+.5); y = np.repeat(23*u2[:, None], m, 1); h = 1.1*(1-.8*u2[:, None])*np.sqrt(np.clip(1-v[None]**2, 0, 1)); b.fl = np.stack([x, y, h], -1)
        T = np.stack([np.repeat(u2[:, None], m, 1), np.repeat(v[None]*.5+.5, n2, 0)], -1).reshape(-1, 2)
        for lado in (1, -1): din('cola', lambda t, l=lado: b.colas(t, l), mm, G3, idx+1, 'ballena', uv=np.vstack([T, T]))
        # aleta del lomo
        din('lomo', b.dorsal, b.m2, caras(8, 12), idx+1, 'ballena')
        # ojo
        a = np.linspace(0, pi, 14); p = np.linspace(0, 2*pi, 28, endpoint=False); b.esf = np.stack([np.sin(a)[:, None]*np.cos(p)[None], np.sin(a)[:, None]*np.sin(p)[None], np.repeat(np.cos(a)[:, None], 28, 1)], -1)
        for lado in (1, -1):
            for nm, r, dz, c, lz in (('parpado', 1.5, -.62, '#3d47a4', 0), ('blanco', 1.22, -.22, '#d9c8f0', 0), ('iris', .98, .20, '#f0a62c', 0), ('pupila', .62, .52, '#140a30', 0), ('brillo', .15, .92, '#ffffff', 1.5)): din(nm, lambda t, l=lado, r=r, dz=dz, nm=nm: b.ojos(t, l, r, dz, nm), mat(c, luz=lz), caras(14, 28, False), idx+2+('parpado', 'blanco', 'iris', 'pupila', 'brillo').index(nm), 'ballena')
    def tela(b):
        W, H = 1024, 512; s1 = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); c = cairo.Context(s1); c.set_source_rgb(.275, .314, .69); c.paint(); s2 = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); g = cairo.Context(s2); g.set_source_rgb(0, 0, 0); g.paint(); g.set_line_cap(cairo.LINE_CAP_ROUND)
        for i in range(9):
            x = W*(.14+.092*i); k = 1-.05*i; col = ((.21, .94, .85), (1, .82, .37), (1, .37, .64))[i % 3]; g.set_source_rgb(*col); g.set_line_width(9*k); g.move_to(x, H*.22); g.curve_to(x+40, H*.38, x+40, H*.62, x, H*.78); g.stroke()
            for j in range(5): g.arc(x+18+16*sin(pi*j/4), H*(.26+.12*j), 7*k, 0, 7); g.fill()
        f = lambda s: np.frombuffer(s.get_data(), np.uint8).reshape(H, W, 4)[..., [2, 1, 0, 3]].copy(); return f(s1), f(s2)
    def eje(b, t):
        if b.t == t: return
        b.t = t; s = b.s*L; P = np.array([b.cur(x, t) for x in s], float); T = -np.gradient(P, s, axis=0); T /= np.linalg.norm(T, axis=1)[:, None]   # T apunta a la cabeza
        up0 = np.array(b.cur.arriba if hasattr(b.cur, 'arriba') else (0, 0, 1.)); S = np.cross(T, up0); S /= np.linalg.norm(S, axis=1)[:, None]; U = np.cross(S, T); r = np.array([b.rollo(t)+0*x if not callable(getattr(b, 'giro', None)) else b.giro(x, t) for x in b.s])[:, None]
        b.S = S*np.cos(r)+U*np.sin(r); b.U = U*np.cos(r)-S*np.sin(r); b.P, b.T = P, T
    def en(b, f): i = f; j = np.interp(i, b.s, np.arange(NS)); k = int(min(NS-2, j)); w = j-k; m = lambda A: A[k]*(1-w)+A[k+1]*w; return m(b.P), m(b.T), m(b.S), m(b.U)
    def cuerpo(b, t): b.eje(t); return (b.P[:, None]+b.S[:, None]*b.loc[..., :1]+b.U[:, None]*b.loc[..., 1:]).reshape(-1, 3)
    def aletas(b, t, l):
        b.eje(t); P, T, S, U = b.en(.285); S = S*l; ab, ba = b.aleta(t); o = P+S*8.6-U*5.6; r = []
        for q, A in ((1, b.al[0]), (-1, b.al[1])):
            u = A[..., 1]/38; an = ab+.55*u*np.sign(ab+1e-6)*abs(ab)-.10*u; Y = S[None, None]*(A[..., 1:2]*np.cos(an)[..., None])+U[None, None]*(A[..., 1:2]*np.sin(an)[..., None]); r.append(o+Y+T[None, None]*(A[..., :1]-ba*A[..., 1:2])+(U[None, None]*np.cos(an)[..., None]-S[None, None]*np.sin(an)[..., None])*A[..., 2:]*q)
        return np.vstack([x.reshape(-1, 3) for x in r])
    def colas(b, t, l):
        b.eje(t); P, T, S, U = b.en(.975); S = S*l; a = b.cola(t); T2 = T*cos(a)+U*sin(a); U2 = U*cos(a)-T*sin(a); r = []
        for q in (1, -1): A = b.fl; y = A[..., 1:2]; r.append((P+S*(y-.3)+T2*A[..., :1]+U2*(A[..., 2:]*q-.0045*y*y*np.sin(a)*1.0+.6)).reshape(-1, 3))
        return np.vstack(r)
    def dorsal(b, t):
        b.eje(t); P, T, S, U = b.en(.66); r = []
        for i in range(8): u = i/7; w = 4.6*(1-u)**.8+.15; c = P+U*(5.2+4.0*u)-T*(5.0*u**1.5); r += [c+T*w*cos(a)+S*.75*(1-.8*u)*sin(a) for a in np.arange(12)*2*pi/12]
        return np.array(r)
    def ojos(b, t, l, r, dz, nm):
        b.eje(t); P, T, S, U = b.en(.205); S = S*l; ab, mx, my = b.ojo(t); i = np.argmin(abs(b.s-.205)); j = int(NK*.262); y, z = b.loc[i, j]; c = P+S*y*.99+U*z; N = S*.93+U*.28; N /= np.linalg.norm(N); X = T-N*(T@N); X /= np.linalg.norm(X); Y = np.cross(N, X); Y = Y if Y@U > 0 else -Y
        k = np.array([1.35, 1.0]) if nm == 'parpado' else np.array([1.22, .98*max(.05, ab)]) if nm == 'blanco' else np.array([1, min(1, max(.05, ab*1.12))]); E = b.esf*r*getattr(b, 'ke', 1); q_ = getattr(b, 'ke', 1); dz = dz*q_; mx, my = mx*q_, my*q_; m = (mx, my) if nm in ('iris', 'pupila', 'brillo') else (0, 0); ex = (.20*q_, .16*q_) if nm == 'brillo' else (0, 0)
        yy = E[..., 1:2]*k[1]+m[1]*ab+ex[1]*ab; yy = np.minimum(yy, (.62*q_*ab)*(1-.10*((E[..., :1]*k[0]+m[0])/q_)**2)) if nm in ('blanco', 'iris', 'pupila') else yy
        return (c+X*(E[..., :1]*k[0]+m[0]+ex[0])+Y*yy+N*(E[..., 2:]*.62+dz)).reshape(-1, 3)
