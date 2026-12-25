"""Azotea mexicana al atardecer: muros de color, talavera, bugambilia, macetas, papel picado, gato, papalote, colibrí y el pueblo atrás."""
from personajes import *
import cv2
Q = random.Random(11); N_ = np.random.default_rng(5)
def lienzo(w, h, f): s = cairo.ImageSurface(cairo.FORMAT_ARGB32, w, h); g = cairo.Context(s); f(g, w, h); return np.frombuffer(s.get_data(), np.uint8).reshape(h, w, 4)[..., [2, 1, 0, 3]].copy()
def var(h, a): c = np.array(hex3(h)); return tuple(np.clip(c*(1+Q.uniform(-a, a))+Q.uniform(-a, a)*.12, 0, 1))
def tex_piso(g, w, h):
    g.set_source_rgb(*hex3('#c9603f')); g.paint(); n = 14; u = w/n
    for i in range(n):
        for j in range(n): g.set_source_rgb(*var('#f08a56' if (i+j) % 2 else '#e9774a', .06)); g.rectangle(i*u+3, j*u+3, u-6, u-6); g.fill(); g.set_source_rgba(1, .85, .6, .25); g.rectangle(i*u+8, j*u+8, u*.5, 4); g.fill()
def tex_talavera(g, w, h):
    n = 12; u = h; cs = ['#1c5fd0', '#ffb81c', '#16a6a0', '#e8452f']
    for i in range(int(w/u)+1):
        x = i*u; g.set_source_rgb(1, .98, .93); g.rectangle(x, 0, u, u); g.fill(); g.set_source_rgb(*hex3('#1c5fd0')); g.set_line_width(5); g.rectangle(x+3, 3, u-6, u-6); g.stroke(); g.save(); g.translate(x+u/2, u/2)
        for k in range(8): g.save(); g.rotate(k*pi/4); g.set_source_rgb(*hex3(cs[(i+k % 2) % 4])); g.save(); g.scale(.55, 1); g.arc(0, -u*.24, u*.13, 0, 2*pi); g.fill(); g.restore(); g.restore()
        g.set_source_rgb(*hex3('#ffb81c')); g.arc(0, 0, u*.10, 0, 2*pi); g.fill()
        for a, b in ((-1, -1), (1, -1), (1, 1), (-1, 1)): g.set_source_rgb(*hex3('#1c5fd0')); g.arc(a*u*.42, b*u*.42, u*.10, 0, 2*pi); g.fill()
        g.restore()
def tex_muro(c1, zoc, ladr=True):
    def f(g, w, h):
        g.set_source_rgb(*hex3(c1)); g.paint()
        for _ in range(60): c = var(c1, .10); g.set_source_rgba(*c, .30); x, y = Q.uniform(0, w), Q.uniform(0, h); g.save(); g.translate(x, y); g.scale(Q.uniform(1, 3), 1); g.arc(0, 0, Q.uniform(14, 70), 0, 2*pi); g.fill(); g.restore()
        if ladr:
            for bx, by in ((w*.72, h*.30), (w*.22, h*.62)):
                for i in range(5):
                    for j in range(-(3-i//2), 3-i//2+Q.randint(0, 1)): g.set_source_rgb(*var('#d9573a', .10)); g.rectangle(bx+j*46+(i % 2)*22, by+i*20, 42, 16); g.fill()
        g.set_source_rgb(*hex3(zoc)); g.rectangle(0, h*.80, w, h*.2); g.fill(); g.set_source_rgb(1, .95, .8); g.rectangle(0, h*.79, w, h*.012); g.fill()
    return f
def tex_papel(c, k):
    def f(g, w, h):
        a = hex3(c); g.set_source_rgb(*a); g.paint(); g.set_source_rgb(*[min(1, q*.45+.55) for q in a]); u = w/12
        for i in range(12):
            for y in (.08, .86): g.arc((i+.5)*u, h*y, u*.28, 0, 2*pi); g.fill()
        g.save(); g.translate(w/2, h*.48)
        if k % 3 == 0:
            for r, n, s in ((.30, 12, .055), (.19, 8, .05), (.09, 6, .035)):
                for i in range(n): b = 2*pi*i/n; g.save(); g.rotate(b); g.translate(0, -r*w); g.scale(.6, 1.3); g.arc(0, 0, s*w, 0, 2*pi); g.fill(); g.restore()
        elif k % 3 == 1:   # sol
            g.arc(0, 0, w*.13, 0, 2*pi); g.fill()
            for i in range(12): g.save(); g.rotate(2*pi*i/12); g.move_to(-w*.035, -w*.17); g.line_to(w*.035, -w*.17); g.line_to(0, -w*.32); g.fill(); g.restore()
        else:   # colibrí con flor
            for q in (-1, 1): g.save(); g.scale(q, 1); g.move_to(w*.04, h*.05); g.curve_to(w*.12, -h*.05, w*.22, -h*.02, w*.36, -h*.20); g.curve_to(w*.32, h*.02, w*.24, h*.12, w*.08, h*.16); g.fill(); g.restore()
            g.arc(0, -h*.10, w*.05, 0, 2*pi); g.fill()
            for i in range(8): b = 2*pi*i/8; g.arc(w*.10*cos(b), h*.24+w*.10*sin(b), w*.035, 0, 2*pi); g.fill()
        g.restore()
    return f
PAP = ['#ff2e88', '#ffb300', '#12b5cb', '#7b3ff2', '#2fbf4a', '#ff5a1f']
class Nube:   # junta muchas hojas o pétalos en una sola malla que se mueve
    def __init__(s, n, grupo='plantas', idx=1): s.n, s.g, s.i = n, grupo, idx; s.v, s.f, s.c, s.a = [], [], [], []
    def hoja(s, p, d, w, l, col, amp=1.0, dobla=.25):
        d = np.array(d, float); d /= np.linalg.norm(d)+1e-9; u = np.cross(d, N_.normal(size=3)); u /= np.linalg.norm(u)+1e-9; n = np.cross(d, u); b = len(s.v); p = np.array(p, float)
        s.v += [p, p+d*l*.45+u*w*.5+n*dobla*w, p+d*l, p+d*l*.45-u*w*.5+n*dobla*w, p+d*l*.45]; s.f += [(b, b+1, b+4), (b+1, b+2, b+4), (b+2, b+3, b+4), (b+3, b, b+4)]; s.c += [lin(col) if isinstance(col, str) else col]*5; s.a += [amp]*5
    def listo(s):
        v = np.array(s.v); a = np.array(s.a)[:, None]; f0 = v@np.array([2.1, 1.3, 1.7])
        def fn(t): w = np.stack([.022*np.sin(2.3*t+f0)+.012*np.sin(5.3*t+f0*2.7)+.010, .012*np.sin(1.9*t+f0*1.4), .010*np.sin(3.1*t+f0*1.9)], 1)*a; return v+w
        return din(s.n, fn, mat(vc=True), s.f, s.i, s.g, col=s.c)
def maceta(x, y, r, h, c, base=0): return torno('mac', [(r*.70, 0), (r*.95, h*.80), (r*1.12, h*.82), (r*1.12, h), (r*.95, h), (r*.9, h*.9), (.001, h*.9)], (x, y, base), mat(c), 28, 1, 'plantas')
def azotea():
    I = lambda n, w, h, f: imagen(n, lienzo(w, h, f)); E = 'estructura'
    o = obj('piso', [(-1.9, -4, 0), (2.6, -4, 0), (2.6, 1.7, 0), (-1.9, 1.7, 0)], [(0, 1, 2, 3)], mat(img=I('piso', 1400, 1400, tex_piso)), uv=[(0, 0), (.79, 0), (.79, 1), (0, 1)], grupo=E, suave=False)
    ta = I('tal', 1536, 128, tex_talavera); mr = I('mur', 1024, 1024, tex_muro('#ff5fa0', '#d92f7c')); ma = I('mua', 1400, 512, tex_muro('#ffc233', '#f08a1f'))
    obj('murA', [(-1.9, 1.62, 0), (2.6, 1.62, 0), (2.6, 1.62, .62), (-1.9, 1.62, .62)], [(0, 1, 2, 3)], mat(img=ma), uv=[(0, 0), (1, 0), (1, 1), (0, 1)], grupo=E, suave=False)
    caja('capA', (.35, 1.70, .66), (4.6, .26, .09), mat('#e8693c'), bisel=.02, grupo=E); obj('talA', [(-1.9, 1.612, .47), (2.6, 1.612, .47), (2.6, 1.612, .60), (-1.9, 1.612, .60)], [(0, 1, 2, 3)], mat(img=ta), uv=[(0, 0), (2.9, 0), (2.9, 1), (0, 1)], grupo=E, suave=False); mat(img=ta).node_tree.nodes['Image Texture'].extension = 'REPEAT'
    obj('murI', [(-1.72, -4, 0), (-1.72, 1.7, 0), (-1.72, 1.7, 2.75), (-1.72, -4, 2.75)], [(0, 1, 2, 3)], mat(img=mr), uv=[(0, 0), (1.9, 0), (1.9, 1), (0, 1)], grupo=E, suave=False); mat(img=mr).node_tree.nodes['Image Texture'].extension = 'REPEAT'
    obj('murIc', [(-1.72, 1.7, 0), (-2.3, 1.7, 0), (-2.3, 1.7, 2.75), (-1.72, 1.7, 2.75)], [(3, 2, 1, 0)], mat('#e84a8e'), grupo=E, suave=False); caja('capI', (-1.80, -1.1, 2.80), (.34, 5.8, .12), mat('#ffb21e'), bisel=.02, grupo=E)
    # puerta y ventana en el muro
    caja('marco', (-1.70, .25, 1.02), (.08, .98, 2.08), mat('#fff0c8'), bisel=.02, grupo=E); caja('puerta', (-1.67, .25, 1.0), (.07, .82, 1.96), mat('#12b0a6'), bisel=.015, grupo=E)
    for z in (.52, 1.42):
        for y in (.05, .45): caja('tab', (-1.63, y, z), (.03, .30, .66), mat('#0f958f'), bisel=.02, grupo=E)
    torno('perilla', [(.001, 0), (.03, .01), (.03, .04), (.001, .05)], (-1.62, -.06, .98), mat('#ffd34d'), 14, grupo=E)
    # tinaco sobre base de tabique, a la derecha
    caja('base', (2.02, 1.0, .42), (.86, .86, .84), mat('#d9573a'), bisel=.02, grupo=E); torno('tinaco', [(.001, .84), (.42, .84), (.43, .88)]+[(.43+.012*(i % 2), .92+i*.055) for i in range(13)]+[(.40, 1.66), (.26, 1.80), (.14, 1.84), (.14, 1.90), (.001, 1.91)], (2.02, 1.0, 0), mat('#2b8fe0'), 36, grupo=E)
    # poste de los hilos
    torno('poste', [(.03, 0), (.028, 2.95), (.05, 2.96), (.05, 3.02), (.001, 3.05)], (1.55, 1.50, 0), mat('#19a89f'), 12, grupo=E)
    plantas(); banderas(); gato(); ciudad(); 
def plantas():
    ho = ['#2fa84f', '#1f8f4a', '#57c04e', '#8ed04a']; fl = ['#ff2f92', '#ff5cae', '#e01a78', '#ff86c8', '#c61e9a']; b = Nube('bugambilia')
    ram = [suaviza([(-1.62, -1.5, 2.95), (-1.50, -.9, 2.75), (-1.52, -.6, 2.35), (-1.50, -.5, 1.95)], 40), suaviza([(-1.65, -.9, 2.95), (-1.35, -.3, 2.98), (-1.10, .4, 2.80), (-1.15, .9, 2.45), (-1.2, 1.1, 2.05)], 60), suaviza([(-1.6, .9, 2.92), (-1.45, 1.25, 2.4), (-1.50, 1.38, 1.7), (-1.48, 1.42, 1.0)], 60), suaviza([(-1.6, .2, 3.0), (-1.0, .9, 3.08), (-.35, 1.35, 2.98), (.1, 1.5, 2.70)], 50), suaviza([(-1.65, -2.6, 2.9), (-1.45, -2.0, 2.7), (-1.45, -1.7, 2.2)], 40)]
    for r in ram:
        for p in r:
            for _ in range(9): e = N_.normal(size=3)*np.array([.13, .15, .13]); b.hoja(p+e, N_.normal(size=3)+V(.3, -.4, -.2), .055, .085, Q.choice(ho), 1.3)
            for _ in range(5):
                c = p+N_.normal(size=3)*np.array([.15, .17, .15])+V(.03, -.05, 0); k = Q.choice(fl)
                for j in range(3): a = 2.1*j+Q.uniform(0, 1); b.hoja(c, V(cos(a), sin(a)*.6-.5, sin(a)), .062, .066, k, 1.4)
                b.hoja(c+V(.004, -.012, 0), V(0, -1, 0), .02, .02, '#ffe66a', 1.4)
    b.listo(); tr = mat('#7a4a2c'); [obj('rama', anillos(r, .016, k=8), caras(len(r), 8), tr, grupo='plantas') for r in ram]
    # nopal
    maceta(1.12, 1.18, .20, .30, '#e8562f'); v = bola_v(1, 22, 14)
    for (x, z, w, h, g) in ((0, .50, .14, .22, 0), (-.15, .76, .11, .17, .5), (.14, .80, .12, .18, -.45), (-.05, .98, .10, .15, .1), (.27, 1.02, .09, .13, -.3), (-.27, .97, .08, .12, .6)):
        q = v*V(w, .042, h)@ry_(-g).T+V(1.12+x, 1.18-.05*(z > .6)-.035*(x > 0), z); obj('nopal', q, caras(15, 22), mat('#35b36a' if h > .14 else '#5acb74'), grupo='plantas')
        if z > .7:
            for i in range(3): a = (i-1)*.55; p = V(1.12+x, 1.18, z)+ry_(-g)@V(w*sin(a), 0, h*cos(a)); obj('tuna', bola_v(.028, 12, 8)*V(.8, .8, 1.2)+p, caras(9, 12), mat('#ff2f6d'), grupo='plantas')
    # agave
    maceta(-.62, 1.28, .19, .26, '#1c6fd6'); 
    for i in range(22):
        a = i*2.4; e = .35+.9*(i/22); l = .50-.10*(i/22); d = V(cos(a)*cos(e), sin(a)*cos(e), sin(e)); P = np.array([V(-.62, 1.28, .26)+d*l*x+V(0, 0, -.10*x*x*(1-i/30)) for x in np.linspace(0, 1, 9)]); obj('agave', anillos(P, np.interp(np.linspace(0, 1, 9), [0, .4, 1], [.026, .040, .002]), np.interp(np.linspace(0, 1, 9), [0, .4, 1], [.012, .013, .002]), k=8), caras(9, 8), mat('#3fc0a0' if i % 2 else '#7fe0a8'), grupo='plantas')
    # cempasúchil, girasoles y geranios
    def mata(x, y, r, col, n, flor, base=0, mc='#ffb21e', alto=.25):
        maceta(x, y, r, r*1.35, mc, base); z = base+r*1.3; m = Nube('mata'); 
        for _ in range(170): a = Q.uniform(0, 2*pi); q = r*1.35*math.sqrt(Q.random()); m.hoja((x+q*cos(a), y+q*sin(a), z+Q.uniform(0, alto)*(1.2-q/(r*1.6))), (cos(a), sin(a)-.3, Q.uniform(0, 1)), .05, .10, Q.choice(ho), .8)
        for i in range(n):
            a = i*2.4; q = r*1.25*math.sqrt((i+.5)/n); c = V(x+q*cos(a), y+q*sin(a)-.03, z+alto*(1.15-.5*q/(r*1.3))+Q.uniform(0, .05))
            for k in range(flor[0]): b_ = k*2.4; e = 1.45*(1-k/flor[0]); d = V(cos(b_)*cos(e)*1.0, sin(b_)*cos(e)*.8-.35, sin(e)+.1); m.hoja(c, d, flor[1], flor[2], Q.choice(col), .9, .3)
        m.listo()
    mata(.28, 1.32, .17, ['#ff9a1f', '#ffb52e', '#ff7a12'], 13, (22, .036, .052), mc='#7b3ff2'); mata(1.62, -.30, .20, ['#ff9a1f', '#ffc21f', '#ff7a12'], 16, (22, .040, .058), mc='#12b0a6'); mata(-1.38, 1.25, .17, ['#ff3b30', '#ff6a4d'], 12, (10, .04, .055), mc='#ffb21e'); mata(-1.36, -.62, .20, ['#ffffff', '#ffd1ea', '#ff9ccb'], 16, (12, .04, .062), mc='#e8562f')
    g = Nube('girasol'); 
    for i, (x, y, h) in enumerate(((1.58, .62, 1.18), (1.80, .42, .96), (1.44, .40, .80))):
        P = suaviza([(x, y, .2), (x+.03, y, h*.6), (x-.02, y-.03, h)], 14); obj('tallo', anillos(P, .014, k=8), caras(14, 8), mat('#2f9a48'), grupo='plantas')
        for k in range(26): a = 2*pi*k/13+(k > 12)*.24; r_ = 1; g.hoja((x-.02+.05*cos(a), y-.07, h+.05*sin(a)), (cos(a), -.18-.1*(k > 12), sin(a)), .052, .125, '#ffc516' if k < 13 else '#ffdd3c', .8)
        obj('centro', bola_v(.062, 18, 10)*V(1, .4, 1)+V(x-.02, y-.075, h), caras(11, 18), mat('#7a3d1a'), grupo='plantas')
        for k in range(7): a = k*2.4; g.hoja((x, y, .35+.09*k*h), (cos(a), sin(a)-.2, .25), .11, .19, Q.choice(ho), .8)
    g.listo(); maceta(1.62, .50, .26, .32, '#d92f7c')
CUER = []
def hilo(k, x, t):
    a, b, s = CUER[k]; p = a+(b-a)*x; p = p.copy(); p[2] -= s*4*x*(1-x); p[0] += .02*sin(1.7*t+k+x*4); p[2] += .018*sin(2.3*t+k*2+x*5)*sin(pi*x); return p
SUELTA = (1, 6)
def banderas():
    im = [[mat(img=imagen('pap%d%d' % (i, k), lienzo(300, 240, tex_papel(c, k)))) for k in range(3)] for i, c in enumerate(PAP)]
    CUER.extend([(V(-1.62, -.70, 2.62), V(1.55, 1.50, 2.98), .34), (V(-1.62, .55, 2.62), V(1.55, 1.50, 2.80), .30), (V(-1.62, 1.45, 2.45), V(2.6, 1.6, 2.35), .26)])
    for k in range(3):
        din('hilo', lambda t, k=k: anillos(np.array([hilo(k, x, t) for x in np.linspace(0, 1, 30)]), .005, k=6), mat('#fff2d8'), caras(30, 6), 1, 'papel'); n = 11 if k < 2 else 14; m, h = 9, 7
        for i in range(n):
            x0, x1 = (i+.08)/n, (i+.92)/n
            def fn(t, k=k, i=i, x0=x0, x1=x1):
                a, b = hilo(k, x0, t), hilo(k, x1, t); o = []; L = .235; f = i*1.3+k*2
                for r in range(h):
                    y = r/(h-1); an = .42*sin(2.4*t+f)+.20*sin(4.3*t+f*2)+.22; 
                    for c in range(m): u = c/(m-1); p = a+(b-a)*u; bo = 1-(.10*abs(sin(u*pi*3)) if r == h-1 else 0); s = L*y*bo; q = an*y+.10*sin(5*t+f+u*4+y*3)*y; o.append(p+V(.10*sin(q), sin(q)*.95, -cos(q))*s)
                return np.array(o)
            f = [(r*m+c, r*m+c+1, (r+1)*m+c+1, (r+1)*m+c) for r in range(h-1) for c in range(m-1)]; o = din('ban', fn, im[(i+k*2) % 6][(i+k) % 3], f, 1, 'papel', uv=[(c/(m-1), 1-r/(h-1)) for r in range(h) for c in range(m)])
            if (k, i) == SUELTA: GR['suelta'] = [o]
def gato():
    c = mat('#ff9a3c'); b = V(-.05, 1.70, .705); y = lambda t: .006*sin(1.6*t); 
    din('gcu', lambda t: anillos(np.array([b+V(x, 0, .085+.02*sin(pi*(x+.17)/.4)) for x in np.linspace(-.19, .19, 12)]), redondo(12, .098, .4, .4), redondo(12, .090, .4, .4)*(1+y(t)*2)*1.0, k=20), c, caras(12, 20), 31, 'plantas')
    H0 = b+V(-.22, -.05, .135)
    def ca(t): return H0+V(0, 0, y(t)*1.5)
    din('gca', lambda t: bola_v(.082, 20, 12)*V(1.08, .95, .90)+ca(t), c, caras(13, 20), 32, 'plantas')
    for q in (-1, 1): din('gor', lambda t, q=q: anillos(np.array([ca(t)+V(q*.045, 0, .045), ca(t)+V(q*.055, -.005, .085), ca(t)+V(q*.060, -.005, .118)]), np.array([.036, .022, .003]), np.array([.02, .012, .003]), k=10), c, caras(3, 10), 32, 'plantas'); din('gojo', lambda t, q=q: anillos(np.array([ca(t)+V(q*.034+.017*sin(a), -.079+.006*abs(sin(a)), -.004-.010*cos(a)) for a in np.linspace(-1.3, 1.3, 7)]), .0035, k=6), mat('#4a1d14'), caras(7, 6), 33, 'plantas')
    din('gna', lambda t: bola_v(.009, 8, 6)+ca(t)+V(0, -.082, -.018), mat('#ff5f7a'), caras(7, 8), 33, 'plantas')
    din('gco', lambda t: anillos(suaviza([b+V(.17, 0, .06), b+V(.27, -.06, .03), b+V(.30, -.14, -.06), b+V(.27+.05*sin(1.8*t), -.155, -.20), b+V(.30+.09*sin(1.8*t-.7), -.15, -.28)], 16), redondo(16, .024, .1, .2), k=10), c, caras(16, 10), 31, 'plantas')
def ciudad():
    v, f, c = [], [], []
    def cj(x, y, z, w, d, h, col):
        b = len(v); C = lin(col) if isinstance(col, str) else col
        for q in ([(0, 1, 5, 4), (1, 2, 6, 5), (2, 3, 7, 6), (3, 0, 4, 7), (4, 5, 6, 7)]):
            P = [(x+a*w/2, y+e*d/2, z+g*h) for g in (0, 1) for a, e in ((-1, -1), (1, -1), (1, 1), (-1, 1))]; k = len(v); v.extend(P[i] for i in q); f.append((k, k+1, k+2, k+3)); s = 1.0 if q[0] != 4 else 1.05; c.extend([C]*4)
    cs = ['#ff6f91', '#ffc145', '#38c6c0', '#ff8a4c', '#8a6cf0', '#5fb8ff', '#fff0d2', '#f2527d', '#9bd45a', '#ff9fb8', '#ffdf6b']; alt = lambda x, y: -3.1+max(0, y-10)*.135+.6*sin(x*.22+y*.1)
    for fila in range(17):
        y = 10.5+fila*2.5; x = -13-fila*1.2
        while x < 13+fila*1.2:
            w = Q.uniform(1.7, 3.0); h = Q.uniform(1.7, 3.6); z = alt(x, y); k = Q.choice(cs); d = 2.4; cj(x+w/2, y, z-2, w*.96, d, h+2, k); cj(x+w/2, y-d/2, z+h, w*.98, .16, .14, '#fff4dc')
            n = max(1, int(w/.85))
            for i in range(n):
                for j in range(int(h/1.15)):
                    if Q.random() < .82: xx = x+w*(i+.5)/n; zz = z+.45+j*1.12; cj(xx, y-d/2, zz, .42, .06, .62, '#fff4dc'); cj(xx, y-d/2-.03, zz+.05, .32, .06, .52, Q.choice(['#ffdd7a', '#ffe9a6', '#2f5f8f', '#345a92', '#7a3a2a']))
            if Q.random() < .35: cj(x+w*.7, y, z+h, .5, .5, .6, Q.choice(['#2b6fc0', '#e8562f', '#f0ece0']))
            x += w+Q.uniform(0, .15)
    o = obj('casas', v, f, mat(vc=True), 1, False, col=c, grupo='ciudad')
    x, y = 3.4, 24; z = alt(x, y); pi_ = mat('#ff9f80'); ro = mat('#ff7f9c'); az = mat('#ffc83d'); G = 'ciudad'
    caja('igl', (x, y, z+2.2), (5.2, 5, 5.4), pi_, grupo=G)
    for q in (-1, 1):
        for i, (w, h, b) in enumerate(((1.5, 7.2, 0), (1.25, 1.7, 7.2), (1.0, 1.3, 8.9))): caja('tor', (x+q*2.4, y-2.3, z-.5+b+h/2), (w, w, h), pi_ if i % 2 == 0 else ro, grupo=G)
        torno('cup', [(.60, 9.7), (.58, 10.1), (.38, 10.6), (.10, 10.9), (.05, 11.4), (.001, 11.5)], (x+q*2.4, y-2.3, z), az, 18, grupo=G)
        for b in (7.5, 9.1): caja('arc', (x+q*2.4, y-3.0, z+b+.05), (.42, .12, .85), mat('#6a2a4a'), grupo=G)
    torno('domo', [(2.1, 4.6), (2.1, 5.8), (2.05, 6.4), (1.75, 7.3), (1.15, 8.0), (.4, 8.4), (.32, 8.5), (.32, 9.1), (.1, 9.4), (.05, 10), (.001, 10.1)], (x, y+1, z), az, 30, grupo=G); torno('ros', [(.001, 0), (.8, .01), (.8, .1)], (x, y-2.62, z+3.6), mat('#8fe0ff'), 24, grupo=G)
    for (X, Y, Z, w, h, k) in ((-16, 74, -4, 26, 17, '#7a5bd0'), (14, 82, -4, 34, 21, '#8f63d8'), (44, 78, -4, 26, 15, '#a86fd8'), (-46, 80, -4, 30, 20, '#9a66d8')):
        a = np.arange(40)*2*pi/40; o = torno('monte', [(w*(1-(i/12)**1.5)+.01, h*(i/12)) for i in range(13)], (X, Y, Z), mat(k), 40, grupo=G, onda=lambda a: 1+.10*np.sin(a*5)+.05*np.sin(a*11))
# ---------- cosas que vuelan ----------
def papalote(pos):
    """pos(t) -> centro, giro, mano que lo sostiene"""
    P4 = [(0, .52), (.40, .12), (0, -.52), (-.40, .12)]; cs = ['#ff2e88', '#ffd21f', '#12b5cb', '#ff6a1f']; v0 = []; c = []
    for i in range(4): a, b = P4[i], P4[(i+1) % 4]; v0 += [(0, -.05, .10), (a[0], 0, a[1]), (b[0], 0, b[1])]; c += [lin(cs[i])]*3
    v0 = np.array(v0); din('papalote', lambda t: v0@ry_(pos(t)[1]).T@rx_(-.5).T+pos(t)[0], mat(vc=True), [(0, 1, 2), (3, 4, 5), (6, 7, 8), (9, 10, 11)], 24, 'vuelo', col=c, suave=False)
    def cola(t): C, g, _ = pos(t); x = np.linspace(0, 1, 30); b = C+ry_(g)@V(0, 0, -.50); return np.stack([b[0]+.55*x*1.2+.20*np.sin(3*t-x*8)*x, b[1]+.3*x, b[2]-1.35*x+.12*np.sin(4*t-x*7)*x], 1)
    din('cola', lambda t: anillos(cola(t), .012, k=6), mat('#ffffff'), caras(30, 6), 25, 'vuelo')
    for i in range(6):
        for q in (-1, 1): din('mon', lambda t, i=i, q=q: (lambda p: np.array([p, p+V(q*.13, 0, .06+.02*sin(6*t+i)), p+V(q*.13, 0, -.07+.02*sin(6*t+i))]))(cola(t)[4+i*5]), mat(PAP[i]), [(0, 1, 2)], 26, 'vuelo', suave=False)
    din('cuerda', lambda t: (lambda C, g, M: anillos(np.array([M+(C-M)*x-V(0, 0, 1)*.35*sin(pi*x) for x in np.linspace(0, 1, 24)]), np.linspace(.0035, .012, 24), k=5))(*pos(t)), mat('#fffbe8'), caras(24, 5), 1, 'vuelo')
def colibri(pos, esc=1.0, grupo='colibri'):
    """pos(t) -> centro, rumbo (giro z), inclinación"""
    E = esc; ve = mat('#12b86a'); mo = mat('#ff2e88'); bl = mat('#fff3e0'); A = lambda t, v: (np.asarray(v, float)*E)@rx_(pos(t)[2]).T@rz(pos(t)[1]).T+pos(t)[0]
    cu = suaviza([(0, -.075, .038), (0, -.045, .036), (0, -.01, .012), (0, .035, -.022), (0, .070, -.050)], 16); din('cco', lambda t: A(t, anillos(cu, redondo(16, lambda x: np.interp(x, [0, .25, .5, 1], [.024, .022, .029, .010]), .2, .1), k=14)), ve, caras(16, 14), 27, grupo)
    din('cpe', lambda t: A(t, bola_v(.022, 14, 10)*V(.95, 1.15, 1.25)+V(0, -.040, .008)), mo, caras(11, 14), 28, grupo); din('cvi', lambda t: A(t, bola_v(.024, 14, 10)*V(.9, 1.2, .9)+V(0, .006, -.012)), bl, caras(11, 14), 28, grupo)
    din('cpi', lambda t: A(t, anillos(np.array([(0, -.095, .038), (0, -.13, .036), (0, -.172, .028)]), np.array([.0055, .0040, .0012])/1, k=8)), mat('#2a1a2a'), caras(3, 8), 29, grupo)
    for q in (-1, 1):
        din('coj', lambda t, q=q: A(t, bola_v(.0075, 10, 8)+V(q*.0195, -.082, .044)), mat('#170c14'), caras(9, 10), 30, grupo); din('cob', lambda t, q=q: A(t, bola_v(.0026, 8, 6)+V(q*.0255, -.0865, .0475)), mat('#ffffff', luz=1.0), caras(7, 8), 30, grupo)
        for w, (fa, cw) in enumerate(((0, '#7ff0e0'), (.55, '#38c8e8'))):
            def ala(t, q=q, fa=fa):
                b = V(q*.018, -.012, .030); an = 1.05*sin(2*pi*7.3*t+fa)+.15; o = []
                for i in range(8):
                    x = i/7; r = .125*x; ch = .048*(1-.55*x**2)*(.55+.45*min(1, x*3)); s = an*(1-.25*x); d = V(q*cos(s), .10*x, sin(s)); p = b+d*r+V(0, .035*x*x, 0); o += [p+V(0, -ch*.35, 0), p+V(0, ch*.65, -.004)]
                return A(t, np.array(o))
            din('cal', ala, mat(cw), [(2*i, 2*i+1, 2*i+3, 2*i+2) for i in range(7)], 34, grupo)
        for i in range(3): din('cca', lambda t, q=q, i=i: A(t, (lambda d: np.array([V(0, .066, -.048), V(q*.004, .066, -.048)+d*.07+V(q*.007, 0, 0), V(0, .066, -.048)+d*(.085+.01*i), V(0, .066, -.048)+d*.07-V(q*.007, 0, 0)]))(V(q*(.10+.22*i), .75, -.62+.05*sin(5*t))/1.0)), mat('#1550c8' if i % 2 else '#7b3ff2'), [(0, 1, 2, 3)], 35, grupo, suave=False)
def petalos(n=70, caja_=((-1.8, 2.2), (-1.25, 1.6), (0, 3.2))):
    s = N_.random((n, 6)); fl = ['#ff2f92', '#ff86c8', '#ff5cae', '#ffb52e']
    def fn(t):
        o = []
        for a in s: x = (a[0]+t*(.10+.06*a[3])) % 1; z = 1-(a[2]+t*(.11+.07*a[4])) % 1; p = np.array([caja_[i][0]+(caja_[i][1]-caja_[i][0])*q for i, q in enumerate((x, a[1], z))])+V(.12*sin(3*t+a[5]*9), .1*cos(2.2*t+a[5]*7), 0); g = rz(a[5]*6+t*2)@rx_(t*(2+3*a[3])+a[4]*6); o += [p+g@V(*q)*.034 for q in ((0, -1, 0), (.62, 0, .15), (0, 1, 0), (-.62, 0, .15))]
        return np.array(o)
    return din('petalos', fn, mat(vc=True), [(4*i, 4*i+1, 4*i+2, 4*i+3) for i in range(n)], 36, 'magia', col=[lin(fl[i % 4]) for i in range(n) for _ in range(4)], suave=False)
# ---------- cielo pintado ----------
def panorama(w=6144, h=2048, semilla=3):
    """azimut -90..90 (x), elevación -10..70 (y): degradado, sol y nubes de tarde"""
    e = np.linspace(70, -10, h)[:, None, None]; k = [(-10, (1, .52, .22)), (1, (1, .66, .26)), (6, (1, .55, .38)), (11, (1, .47, .60)), (16, (.74, .50, .88)), (22, (.30, .62, .96)), (34, (.08, .48, .93)), (70, (.03, .22, .72))]
    im = np.concatenate([np.interp(e, [q[0] for q in k], [q[1][i] for q in k]) for i in range(3)], 2).astype(np.float32); im = np.repeat(im, w, 1); az = np.linspace(-90, 90, w)[None]; el = np.linspace(70, -10, h)[:, None]
    d = np.sqrt((az+5)**2+(el-11)**2); im += (np.exp(-(d/17)**2)*.55)[..., None]*np.array([1, .62, .20], np.float32); im += (np.exp(-(d/7)**2)*.8)[..., None]*np.array([1, .8, .35], np.float32)
    s = tinta_sm(3.3, 3.15, d)[..., None]; im = im*(1-s)+np.array([1.35, 1.12, .62], np.float32)*s; R = random.Random(semilla); px = w/180
    def nube(cx, cy, W, H, n, cl, cs):
        """bultos redondos convertidos en relieve y pintados en tres tonos"""
        fl = H < W*.75; P = []
        for i in range(n):
            u = R.triangular(-1, 1, R.uniform(-.3, .3)); a = max(0, 1-abs(u))**.7; y_ = R.random()**.75; r = (.13+.27*a*(1.1-y_)+.05*R.random())*H; P.append((cx+u*W, cy-y_*H*a*.80, r*(2.2 if fl else 1.15), r, R.uniform(0, .5)*r))
        for i in range(16): u = -1+2*i/15; r = (.10+.17*(1-abs(u)))*H; P.append((cx+u*W, cy+r*.15, r*(3.0 if fl else 1.7), r, 0))
        x0, x1, y0, y1 = max(0, int(cx-W*1.6)), min(w, int(cx+W*1.6)), max(0, int(cy-H*1.7)), min(h, int(cy+H*.5)); X, Y = np.meshgrid(np.arange(x0, x1, dtype=np.float32), np.arange(y0, y1, dtype=np.float32)); hh = np.full(X.shape, -1e3, np.float32)
        for x, y, rx, r, z in P: hh = np.maximum(hh, np.sqrt(np.maximum(0, 1-((X-x)/rx)**2-((Y-y)/r)**2))*r+z-1e3*(((X-x)/rx)**2+((Y-y)/r)**2 > 1))
        A = cv2.GaussianBlur((hh > -1).astype(np.float32), (0, 0), 1.5); A *= 1-tinta_sm(cy+H*.02, cy+H*.16, Y+H*.03*np.sin(X/W*9)); q = cv2.GaussianBlur(np.maximum(hh, 0).astype(np.float32), (0, 0), H*.018); gx, gy = cv2.Sobel(q, cv2.CV_32F, 1, 0, ksize=3)/8, cv2.Sobel(q, cv2.CV_32F, 0, 1, ksize=3)/8; nn_ = np.sqrt(gx*gx+gy*gy+1); lx = .55 if cx < 85*px else -.55
        L = (-gx*lx+gy*.62+.55)/nn_-.30*np.clip((Y-(cy-H*.55))/H, 0, 1); M = tinta_sm(.22, .30, L)[..., None]; B = tinta_sm(.62, .70, L)[..., None]; cl, cs = np.array(cl), np.array(cs); col = cs*(1-M)+(cs*.42+cl*.58)*M; col = col*(1-B)+cl*1.02*B; z = im[y0:y1, x0:x1]; A = A[..., None]; im[y0:y1, x0:x1] = (z*(1-A)+col*A).astype(np.float32)
    yy = lambda e_: (70-e_)/80*h
    for (a, e_, W, H, n, cl, cs) in ((-34, 23, 13, 15, 60, (1, .82, .70), (.80, .45, .78)), (27, 24, 15, 19, 80, (1, .86, .74), (.76, .44, .82)), (-3, 31, 10, 6, 40, (1, .90, .90), (.55, .55, .92)), (66, 22, 16, 15, 60, (1, .76, .60), (.86, .42, .66)), (-76, 20, 16, 16, 60, (1, .74, .58), (.86, .42, .66)), (-18, 15, 9, 6, 36, (1, .84, .52), (.98, .50, .50)), (13, 13, 10, 5, 36, (1, .84, .50), (1, .48, .48)), (46, 12, 13, 4.5, 36, (1, .78, .48), (.98, .44, .50)), (-52, 11, 13, 5, 36, (1, .78, .48), (.98, .44, .50))): nube((a+90)*px, yy(e_), W*px, H/80*h*.9, n, cl, cs)
    return np.clip(im, 0, 1.6).astype(np.float32)
def tinta_sm(a, b, x): t = np.clip((x-a)/(b-a), 0, 1); return t*t*(3-2*t)
def cielo(pan, w, h, t=0):
    """muestra el cielo según la cámara actual"""
    c = bpy.context.scene.camera; M = np.array(c.matrix_world.to_3x3() if False else c.rotation_euler.to_matrix()); f = c.data.lens/36*h; X, Y = np.meshgrid(np.arange(w)-w/2+.5, h/2-np.arange(h)-.5); d = np.stack([X/f, Y/f, -np.ones_like(X)], -1)@M.T; az = np.degrees(np.arctan2(d[..., 0], d[..., 1]))-t*.25; el = np.degrees(np.arctan2(d[..., 2], np.hypot(d[..., 0], d[..., 1]))); H, W = pan.shape[:2]
    r = cv2.remap(pan, np.clip((az+90)/180*W, 0, W-1).astype(np.float32), np.clip((70-el)/80*H, 0, H-1).astype(np.float32), cv2.INTER_LINEAR); return np.where(r <= .04045, r/12.92, ((np.minimum(r, 1.6)+.055)/1.055)**2.4)
