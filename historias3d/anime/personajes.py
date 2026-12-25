"""Luz y el abuelo Chema en anime. Cada pieza se calcula con la postura del cuadro: piernas y brazos con codo y rodilla, dedos, falda, pelo con viento y cara dibujada."""
from base import *
import cairocffi as cairo
V = lambda *a: np.array(a, float)
def rz(a): return np.array([[cos(a), -sin(a), 0], [sin(a), cos(a), 0], [0, 0, 1.]])
def rx_(a): return np.array([[1., 0, 0], [0, cos(a), -sin(a)], [0, sin(a), cos(a)]])
def ry_(a): return np.array([[cos(a), 0, sin(a)], [0, 1., 0], [-sin(a), 0, cos(a)]])
def hex3(h): return tuple(int(h[i:i+2], 16)/255 for i in (1, 3, 5))
def ik(S, T, a, b, pista):
    S, T = np.array(S), np.array(T); d = T-S; L = np.linalg.norm(d); m = (a+b)*.995
    if L > m: d = d*m/L; T = S+d; L = m
    u = d/(L+1e-9); x = (a*a-b*b+L*L)/(2*L+1e-9); h = math.sqrt(max(a*a-x*x, 0)); p = np.array(pista, float); p = p-u*(p@u); p /= np.linalg.norm(p)+1e-9; return S+u*x+p*h, T
def cara_img(n, c, e, px=760):
    """dibuja la cara: e = ojo, mira(x,y), boca, risa, ceja"""
    s = cairo.ImageSurface(cairo.FORMAT_ARGB32, px, px); g = cairo.Context(s); k = px/2.3; g.translate(px/2, px/2); g.scale(k, -k); P = hex3(c['piel']); g.set_source_rgb(*P); g.paint()
    ab, (mx, my), bo, ri, ce = e; W = c['ojo']; g.set_line_cap(cairo.LINE_CAP_ROUND); g.set_line_join(cairo.LINE_JOIN_ROUND); os = tuple(q*.45 for q in P)
    for q in (-1, 1):   # mejillas
        r = cairo.RadialGradient(q*.50, -.36, .02, q*.50, -.36, .24); r.add_color_stop_rgba(0, 1, .30, .25, .62); r.add_color_stop_rgba(1, 1, .35, .3, 0); g.set_source(r); g.paint()
        g.set_source_rgba(1, .30, .28, .75); g.set_line_width(.014)
        for i in range(3): g.move_to(q*.50+.045*(i-1)-.014, -.385); g.line_to(q*.50+.045*(i-1)+.014, -.325); g.stroke()
    for q in (-1, 1):
        x, y = q*.375, c['oy']; a, h = W[0], W[1]
        if ab > .12:
            def forma():
                g.new_path(); g.move_to(x-q*a*.92, y-h*.10); g.curve_to(x-q*a*.80, y+h*1.15*ab, x+q*a*.55, y+h*1.30*ab, x+q*a, y+h*.35*ab); g.curve_to(x+q*a*.95, y-h*.75, x+q*a*.55, y-h*1.02, x, y-h*1.02); g.curve_to(x-q*a*.55, y-h*1.0, x-q*a*.88, y-h*.7, x-q*a*.92, y-h*.10); g.close_path()
            g.save(); forma(); g.clip(); g.set_source_rgb(1, .985, .97); g.paint(); ix, iy = x+mx*a*.36, y+my*h*.25+h*.04; rx, ry = a*.68, h*.98
            g.save(); g.translate(ix, iy); g.scale(rx, ry); r = cairo.LinearGradient(0, 1, 0, -1); C1, C2, C3 = [hex3(z) for z in c['iris']]; r.add_color_stop_rgb(0, *C1); r.add_color_stop_rgb(.45, *C2); r.add_color_stop_rgb(1, *C3); g.set_source(r); g.arc(0, 0, 1, 0, 2*pi); g.fill()
            g.set_source_rgb(*[z*.55 for z in C1]); g.set_line_width(.13); g.arc(0, 0, .95, 0, 2*pi); g.stroke(); g.arc(0, .05, .43, 0, 2*pi); g.fill(); g.set_source_rgba(1, .9, .6, .55); g.save(); g.scale(1, .55); g.arc(0, -1.05, .55, 0, 2*pi); g.fill(); g.restore()
            g.set_source_rgb(1, 1, 1); g.save(); g.translate(-.36, .42); g.scale(1, .82); g.arc(0, 0, .30, 0, 2*pi); g.fill(); g.restore(); g.arc(.40, -.42, .14, 0, 2*pi); g.fill(); g.restore()
            g.set_source_rgba(.45, .25, .45, .38); g.new_path(); g.rectangle(x-a*1.2, y+h*(1.12*ab)-h*.42, a*2.4, h*.8); g.fill(); g.restore()
            g.set_source_rgb(*c['linea']); g.set_line_width(c['pest']); g.move_to(x-q*a*.98, y+h*.02*ab); g.curve_to(x-q*a*.80, y+h*1.17*ab, x+q*a*.55, y+h*1.34*ab, x+q*a*1.04, y+h*.34*ab); g.stroke()
            g.set_line_width(c['pest']*.75); g.move_to(x+q*a*.92, y+h*.62*ab); g.line_to(x+q*a*1.30, y+h*.66*ab); g.stroke()
            g.set_line_width(.013); g.set_source_rgba(*os, .9); g.move_to(x-q*a*.35, y-h*1.06); g.curve_to(x, y-h*1.13, x+q*a*.4, y-h*1.08, x+q*a*.72, y-h*.80); g.stroke(); g.set_line_width(.015); g.move_to(x-q*a*.62, y+h*1.36*ab); g.curve_to(x-q*.1*a, y+h*1.62*ab, x+q*a*.5, y+h*1.55*ab, x+q*a*.95, y+h*1.02*ab); g.stroke()
        else:
            g.set_source_rgb(*c['linea']); g.set_line_width(c['pest']*.95); f = 1 if ri > .5 else -1; g.move_to(x-a*.95, y-h*.22*f); g.curve_to(x-a*.5, y+h*.42*f, x+a*.5, y+h*.42*f, x+a*.95, y-h*.22*f); g.stroke()
        if c.get('cejas', 1):
            g.set_source_rgb(*c['ceja']); g.set_line_width(.036); yb = y+h*1.55+.07+ce*.06; g.move_to(x-q*a*.8, yb-.02); g.curve_to(x-q*a*.2, yb+.05, x+q*a*.5, yb+.055, x+q*a*1.0, yb-.02); g.stroke()
        for i in range(c.get('arrugas', 0)):
            g.set_source_rgba(*os, .75); g.set_line_width(.013); g.move_to(x+q*a*1.18, y-.02-.05*i); g.line_to(x+q*a*1.52, y+.03-.085*i); g.stroke()
    g.set_source_rgba(*os, .85); g.set_line_width(.018)
    if c.get('nariz', 1): g.move_to(.015, -.335); g.curve_to(.055, -.36, .04, -.39, .005, -.385); g.stroke()
    y = c['by']; w = .13+.07*ri
    if bo > .06:
        g.new_path(); g.move_to(-w, y+.035*ri); g.curve_to(-w*.5, y+.005, w*.5, y+.005, w, y+.035*ri); g.curve_to(w*.85, y-.30*bo-.03, w*.35, y-.36*bo-.03, 0, y-.36*bo-.03); g.curve_to(-w*.35, y-.36*bo-.03, -w*.85, y-.30*bo-.03, -w, y+.035*ri); g.close_path(); p = g.copy_path(); g.set_source_rgb(.50, .08, .13); g.fill(); g.save(); g.append_path(p); g.clip()
        g.set_source_rgb(1, 1, 1); g.rectangle(-w, y-.035, 2*w, .09); g.fill(); g.set_source_rgb(.98, .45, .45); g.save(); g.translate(0, y-.36*bo-.05); g.scale(w*.8, .16*bo+.02); g.arc(0, 0, 1, 0, 2*pi); g.fill(); g.restore(); g.restore(); g.append_path(p); g.set_source_rgb(*c['linea']); g.set_line_width(.022); g.stroke()
    else: g.set_source_rgb(.45, .13, .13); g.set_line_width(.024); g.move_to(-w, y+.05*ri); g.curve_to(-w*.5, y-.045*ri, w*.5, y-.045*ri, w, y+.05*ri); g.stroke()
    a = np.frombuffer(s.get_data(), np.uint8).reshape(px, px, 4)[..., [2, 1, 0, 3]]; return imagen(n, a)
def mano(M, d, n, lado, R, cur, sep=.16):
    """palma, cuatro dedos y pulgar; d = hacia los dedos, n = hacia donde mira la palma"""
    d = d/np.linalg.norm(d); n = n-d*(n@d); n /= np.linalg.norm(n)+1e-9; s = np.cross(n, d)*lado; o = []
    P = np.array([M+d*R*q for q in np.linspace(-.25, 1.05, 8)]); ps, U, W = marcos(P); r = redondo(8, 1, .25, .3); a = np.arange(10)*2*pi/10; o.append(np.array([P[i]+s*np.cos(a)[j]*R*.52*r[i]*(.72+.28*min(1, i/4))+n*np.sin(a)[j]*R*.24*r[i] for i in range(8) for j in range(10)]))
    for j in range(5):
        if j < 4: b = M+d*R*(.88-.05*abs(j-1.3))+s*R*(.40-.265*j); u = d+s*(sep*(1.3-j)); l = R*(.70, .78, .73, .56)[j]; c = cur
        else: b = M+d*R*.18+s*R*.44; u = d*.55+s*.85; l = R*.78; c = cur*.55
        u = u/np.linalg.norm(u); q = [b]; f = 0
        for i in range(6): f += c*(1.55 if i in (0, 2, 3) else .75)/6*1.35; v = u*cos(f)+n*sin(f); q.append(q[-1]+v*l/6)
        o.append(anillos(np.array(q), redondo(7, lambda t: R*(.185-.045*t), .05, .3), k=8))
    return np.vstack(o)
def mano_caras():
    f = caras(8, 10); b = 80
    for j in range(5): f += [tuple(i+b for i in q) for q in caras(7, 8)]; b += 56
    return f
class Per:
    def __init__(s, c, pose):
        s.c, s.pose, s.t, s.q = c, pose, None, None; R = c['R']; g = c['n']; s.idx = c['idx']; piel = mat(c['piel']); s.piel = piel
        # cabeza
        na, ne = 56, 36; vs = []; uv = []
        for i in range(ne+1):
            e = -pi/2+pi*i/ne
            for j in range(na):
                a = 2*pi*j/na; vs.append(s.craneo(a, e)); uv.append((vs[-1][0]/(2.3*R)+.5, vs[-1][2]/(2.3*R)+.5))
        s.cab = np.array(vs); f = [q for q in caras(ne+1, na, False)]; o = din(g+'cab', lambda t: s.H(s.cab, t), piel, f, 2, g, uv=uv); s.img = None; s.ocab = o; s.cara(0); o.data.materials.append(mat(img=s.img)); cy = s.cab[np.array(f)][:, :, 1].mean(1); o.data.polygons.foreach_set('material_index', (cy < -.02*R).astype(int))
        for q in (-1, 1):   # orejas
            b = V(q*R*.90, R*.10, -.16*R); tubo(g+'oreja', lambda t, q=q, b=b: (s.H(np.array([b+V(0, .03*R, .20*R), b+V(q*.10*R, 0, .13*R), b+V(q*.13*R, 0, 0), b+V(q*.06*R, -.02*R, -.16*R), b+V(0, 0, -.22*R)]), t), redondo(5, .10*R, .3, .3), redondo(5, .055*R, .3, .3)), piel, 10, 2, g)
        tubo(g+'cuello', lambda t: (np.array([s.P(t)['cu']+(s.P(t)['hc']-s.P(t)['cu'])*x for x in np.linspace(-.25, .7, 6)]), c['cuello']), piel, 14, 4, g)
        # brazos
        for l, q in (('D', -1), ('I', 1)):
            A = c['brazo']
            tubo(g+'brazo'+l, lambda t, l=l: (suaviza(s.P(t)['b'+l], 16), np.interp(np.linspace(0, 1, 16), [0, .45, .55, .75, 1], [A[2]*.55, A[2]*.88, A[2]*.86, A[2]*.82, A[2]*.60])), piel, 14, 4, g)
            def manga(t, l=l):
                B = suaviza(s.P(t)['b'+l], 30); n = int(30*c['manga'][0]); x = np.linspace(0, 1, n); return B[:n], A[2]*np.interp(x, [0, .22, .8, 1], c['manga'][1])
            tubo(g+'manga'+l, manga, mat(c['manga'][2]), 20, 7, g)
            if c.get('puno'):
                def pu(t, l=l): B = suaviza(s.P(t)['b'+l], 60); n = int(60*c['manga'][0]); return B[n-4:n+1], A[2]*c['manga'][1][-1]*np.array([1.02, 1.09, 1.10, 1.09, 1.0])
                tubo(g+'puno'+l, pu, mat(c['puno']), 20, 8, g)
            din(g+'mano'+l, lambda t, l=l, q=q: mano(s.P(t)['m'+l][0], s.P(t)['m'+l][1], s.P(t)['m'+l][2], q, c['mano'], s.P(t)['m'+l][3]), piel, mano_caras(), 4, g)
            # piernas
            G = c['pierna']
            tubo(g+'pierna'+l, lambda t, l=l: (suaviza(s.P(t)['g'+l], 16), np.interp(np.linspace(0, 1, 16), [0, .4, .5, .7, 1], G[2])), mat(G[3]), 16, 9, g)
            def pie(t, l=l):
                K, d = s.P(t)['pie'+l]; L = c['pie']; P = np.array([K+d*L*x+V(0, 0, z*L) for x, z in ((-.30, .10), (-.27, .02), (-.05, .0), (.2, -.03), (.45, -.07), (.66, -.09), (.74, -.09))]); return P, L*np.array([.12, .20, .235, .24, .25, .20, .07]), L*np.array([.12, .24, .27, .22, .17, .13, .05])
            tubo(g+'zapato'+l, pie, mat(c['zapato']), 16, 10, g)
            def suela(t, l=l): K, d = s.P(t)['pie'+l]; L = c['pie']; return np.array([K+d*L*x+V(0, 0, -.235*L) for x in np.linspace(-.34, .80, 9)]), L*redondo(9, .265, .25, .3), L*.055
            tubo(g+'suela'+l, suela, mat(c['suela']), 14, 11, g)
        # torso
        T = c['torso']; tubo(g+'torso', lambda t: (s.P(t)['esp'], np.interp(np.linspace(0, 1, len(s.P(t)['esp'])), T[0], T[1]), np.interp(np.linspace(0, 1, len(s.P(t)['esp'])), T[0], T[2]), s.P(t)['M'][:, 0]), mat(c['ropa']), 28, 6, g)
        c['extra'](s)
        for l in 'DI':
            if c.get('calceta'): tubo(g+'calc'+l, lambda t, l=l: (suaviza(s.P(t)['g'+l], 24)[17:], np.linspace(G[2][3], G[2][4]*1.05, 7)*1.12), mat(c['calceta']), 16, 12, g)
    def craneo(s, a, e, k=1.0):
        R = s.c['R']; dx, dy, dz = sin(a)*cos(e), -cos(a)*cos(e), sin(e); m = s.c['menton']; x, y, z = dx*.97, dy*.98, dz*1.02
        if dz < 0: w = abs(dz); x *= 1-m[0]*w**(m[3] if len(m) > 3 else 1.7); y = y*(1-.32*w**1.6)-m[1]*w**2.2; z *= m[2]
        if dy < 0: y *= .95
        return V(x, y, z)*R*k
    def P(s, t):
        if s.t == t and s.q: return s.q
        s.t = t; c = s.c; p = s.pose(t); M = rz(p.get('giro', 0)); O = V(*p.get('pos', (0, 0, 0))); W = lambda x: M@np.asarray(x, float)+O; q = {}; ha, cu = c['cadera'], c['cu']; bz = p.get('baja', 0); la = V(*p.get('lado', (0, 0))+(0,)); inc = V(*p.get('incl', (0, 0))+(0,))
        c0 = V(0, 0, ha-bz)+la; c1 = V(0, 0, cu-bz)+la*.6+inc+V(0, 0, p.get('resp', 0)*.006); mid = (c0+c1)/2+la*.25-inc*.12; esp = suaviza([c0+V(0, 0, -.02), mid, c1], 18); q['esp'] = np.array([W(x) for x in esp]); q['cu'] = W(c1); dirp = (c1-c0)/np.linalg.norm(c1-c0)
        hy, hp, hr = p.get('cab', (0, 0, 0)); HR = rz(p.get('giro', 0))@rz(hy)@ry_(hr)@rx_(hp); hc = c1+dirp*c['hc']+V(0, -.10*c['R'], 0); q['hc'] = W(hc); q['HR'] = HR; q['M'] = M; q['W'] = W; h = c['homb']; tor = p.get('tuerce', 0)
        for l, sg in (('D', -1), ('I', 1)):
            S = c1+rz(tor)@V(sg*h, 0, -.035*c['cu'])+V(0, 0, p.get('hom'+l, 0)); T, dd, nn, cur = p['m'+l]; E, T2 = ik(S, V(*T), c['brazo'][0], c['brazo'][1], p.get('codo'+l, (sg*.55, .55, -.6))); q['b'+l] = np.array([W(x) for x in (S-V(sg*.02, 0, -.004), S*.65+E*.35, E, E*.5+T2*.5, T2)]); q['b'+l][1] += M@V(0, 0, .004)
            q['m'+l] = (W(T2), M@V(*dd), M@V(*nn), cur); F = V(*p['p'+l]); hx = V(sg*c['ancho'], 0, 0)+c0; K, F2 = ik(hx, F, c['pierna'][0], c['pierna'][1], p.get('rod'+l, (sg*.12, -1, 0))); q['g'+l] = np.array([W(x) for x in (hx, hx*.5+K*.5, K, K*.5+F2*.5, F2)]); a = p.get('pg'+l, sg*.25); b = p.get('pt'+l, 0); d = V(sin(a)*cos(b), -cos(a)*cos(b), sin(b)); q['pie'+l] = (W(F2), M@d)
        q['p'] = p; s.q = q; return q
    def H(s, v, t): q = s.P(t); return np.asarray(v)@q['HR'].T+q['hc']
    def cara(s, t): s.img = cara_img('cara'+s.c['n'], s.c['cara'] | {'piel': s.c['piel']}, s.pose(t)['gesto'])
    def mechon(s, n, pts, r, m, idx=3, plano=.5, viento=1.0, fase=0, k=10, nn=16, punta=.62):
        """mechón de pelo terminado en punta; pts en unidades de cabeza"""
        R = s.c['R']; B = suaviza(np.array(pts)*R, nn); x = np.linspace(0, 1, nn); rr = np.interp(x, [0, .12, .45, 1], [.55, .9, 1, .0])*r*R; rr = np.maximum(rr, .004*R); L = np.sum(np.linalg.norm(np.diff(B, axis=0), axis=1))/R
        def fn(t):
            v = viento*x**1.8*L*R; w = s.P(t)['p'].get('viento', 1); q = B.copy(); f = fase+B[0, 0]*9; q[:, 0] += v*w*(.10+.085*np.sin(2.6*t+f-x*2.6)+.03*np.sin(6.1*t+f*2-x*4)); q[:, 1] += v*w*.05*np.sin(2.1*t+f*1.7-x*2.2); q[:, 2] += v*w*.045*(1+np.sin(3.3*t+f-x*3)); return s.H(q, t), rr, rr*plano
        return tubo(s.c['n']+n, fn, m, k, idx, s.c['n'])
def falda_tex(c, bor, w=2400, h=420):
    s = cairo.ImageSurface(cairo.FORMAT_ARGB32, w, h); g = cairo.Context(s); g.set_source_rgb(*hex3(c)); g.paint(); f = lambda q: g.set_source_rgb(*hex3(q)); fl = ['#ffd23f', '#ff7a1a', '#fff4e2', '#39d5c9']
    for y, a, q in ((.60, .025, '#ffd23f'), (.63, .012, '#fff4e2'), (.90, .10, '#19b8b0'), (.895, .012, '#fff4e2')): f(q); g.rectangle(0, y*h, w, a*h); g.fill()
    n = 24
    for i in range(n):
        x = (i+.5)*w/n; y = .765*h; f('#2fae4a')
        for q in (-1, 1): g.save(); g.translate(x+q*34, y+10); g.rotate(q*.5); g.scale(1.9, .8); g.arc(0, 0, 11, 0, 2*pi); g.fill(); g.restore()
        f(fl[i % 4])
        for k in range(6): b = k*pi/3; g.arc(x+19*cos(b), y+19*sin(b), 13.5, 0, 2*pi); g.fill()
        f('#e0263a' if i % 4 != 1 else '#ffd23f'); g.arc(x, y, 12, 0, 2*pi); g.fill(); f('#ffd23f'); g.arc(x+w/n/2, .945*h, 9, 0, 2*pi); g.fill()
    return np.frombuffer(s.get_data(), np.uint8).reshape(h, w, 4)[..., [2, 1, 0, 3]].copy()
def extra_luz(s):
    c = s.c; g = c['n']; R = c['R']; pe = mat(c['pelo']); Rn = random.Random(4)
    # casco de pelo
    na, ne = 56, 26; vs = []; ks = []
    for i in range(ne+1):
        for j in range(na):
            a = 2*pi*j/na; fr = (1+cos(a))/2; lo = -.62+1.22*fr**1.5; e = lo+(pi/2-lo)*i/ne; vs.append(s.craneo(a, e, 1.085+.02*math.cos(a*9)*(1-i/ne)))
    vs = np.array(vs); din(g+'casco', lambda t: s.H(vs, t), pe, caras(ne+1, na, False), 3, g)
    fl = [(-1.02, -.12, .20), (-.72, .10, .23), (-.40, .00, .23), (-.10, .10, .22), (.18, .02, .22), (.46, .08, .22), (.74, .06, .23), (1.02, -.12, .20)]
    for i, (az, ef, r) in enumerate(fl): s.mechon('fl%d' % i, [s.craneo(az*k_, e_, q_)/R for k_, e_, q_ in ((.45, 1.22, 1.06), (.80, .86, 1.10), (.98, .50, 1.12), (1.0+.06*(-1)**i, ef, 1.10))], r, pe, viento=.22, fase=i, plano=.42)
    for q in (-1, 1):
        s.mechon('pat%d' % q, [(q*.80, -.50, .45), (q*1.00, -.46, .12), (q*1.04, -.46, -.28), (q*.96, -.56, -.72)], .15, pe, viento=.6, fase=q); s.mechon('pat2%d' % q, [(q*.82, -.30, .50), (q*1.06, -.25, .10), (q*1.10, -.22, -.30), (q*1.08, -.30, -.50)], .15, pe, viento=.6, fase=q+1)
        b = (q*1.02, .22, .28)
        for i in range(9):   # coletas onduladas
            a = i*2.4; e = .10+.05*(i % 3); w = Rn.uniform(.8, 1.15); L = 1.55*w; p = [b]
            for j in range(1, 7): x = j/6; p.append((b[0]+q*(.30*sin(min(1, x*1.6)*pi/2)+.08*x)+e*2.1*cos(a)*sin(pi*min(1, x*1.3+.15))+.11*sin(x*9+i), b[1]+.10*x+e*2.0*sin(a)*sin(pi*min(1, x*1.3+.15)), b[2]+.10*sin(x*pi)-L*x**1.25+.02*cos(x*9+i)))
            s.mechon('col%d%d' % (q, i), p, .27, pe, viento=1.25, fase=i*.35+q, nn=22, plano=.7)
        li = mat(c['liston'])   # moños
        for z in (-1, 1):
            for w in (0, 1):
                P0 = V(b[0]-q*.02, b[1]-.16, b[2]+.05)*R; d = V(z*.52, -.16, .30-.42*w)*R
                def lazo(t, P0=P0, d=d, w=w): x = np.linspace(0, 1, 9); return s.H(P0+x[:, None]*d+np.stack([0*x, 0*x, .04*R*np.sin(3*t+x*3+w)*x], 1), t), R*np.interp(x, [0, .30, .78, 1], [.05, .20, .27, .13]), R*.06, s.P(t)['HR'][:, 2]
                if w == 0 or True: tubo(g+'lazo', lazo, li, 12, 13+w, g)
        tubo(g+'nudo', lambda t, b=b: (s.H(np.array([V(b[0]-q*.09, b[1]-.17, b[2]+.03), V(b[0], b[1]-.21, b[2]+.03), V(b[0]+q*.09, b[1]-.17, b[2]+.03)])*R, t), R*np.array([.07, .10, .07])), li, 12, 15, g)
    # vestido: falda con pliegues, bordado y viento
    nk, m = 72, 16; bor = c['bordado']
    def falda(t):
        q = s.P(t); p = q['p']; w = p.get('viento', 1); a = pi/2+np.arange(nk+1)*2*pi/nk; o = []; ba = q['esp'][6]; M = q['M']; bx, by = p.get('falda', (0, 0))
        for i in range(m):
            x = i/(m-1); r = .098+.205*x**.72; pl = 1+.085*x*np.cos(a*12+.6*np.sin(2.2*t+x*2)); fl = .055*w*x**1.6*np.sin(3.1*t-x*2.4+np.cos(a)*1.3); X = r*np.cos(a)*pl; Y = r*.86*np.sin(a)*pl; Z = -.275*x+fl*.8+.012*x*np.cos(a*12); l = np.stack([X+x**1.5*(.055*w*(1+.6*np.sin(2.6*t))+bx), Y+x**1.5*by, Z], 1); o.append(l@M.T+ba)
        return np.vstack(o)
    din(g+'falda', falda, mat(img=imagen('falda', falda_tex(c['ropa'], bor))), [(i*(nk+1)+j, i*(nk+1)+j+1, (i+1)*(nk+1)+j+1, (i+1)*(nk+1)+j) for i in range(m-1) for j in range(nk)], 16, g, uv=[(j/nk, 1-i/(m-1)) for i in range(m) for j in range(nk+1)])
    tubo(g+'cinto', lambda t: (s.P(t)['esp'][6:9], .108, .092, s.P(t)['M'][:, 0]), mat(bor[1]), 28, 17, g)
    # cuello bordado con olanes
    def olan(t):
        q = s.P(t); a = np.arange(48)*2*pi/48; o = []; M = q['M']
        for i in range(5): x = i/4; r = .055+.085*x; o.append(np.stack([r*1.18*np.cos(a), r*.98*np.sin(a), .012-.075*x**1.3+.010*x*np.cos(a*10+2*t)], 1)@M.T+q['cu'])
        return np.vstack(o)
    din(g+'olan', olan, mat('#fff4e2'), caras(5, 48, False), 18, g)
def extra_chema(s):
    c = s.c; g = c['n']; R = c['R']; bl = mat('#f7f3ee'); pa = mat(c['sombrero'])
    na, ne = 48, 18; vs = []
    for i in range(ne+1):
        for j in range(na):
            a = 2*pi*j/na; fr = (1+cos(a))/2; lo = -.45+1.15*fr**2.2; e = lo+(pi/2-lo)*i/ne; vs.append(s.craneo(a, e, 1.05+.02*cos(a*13)*(1-i/ne)))
    vs = np.array(vs); din(g+'casco', lambda t: s.H(vs, t), bl, caras(ne+1, na, False), 3, g)
    for q in (-1, 1):
        for i, (y, z) in enumerate(((-.42, -.28), (-.20, -.36), (.05, -.50), (.35, -.62))): s.mechon('pat%d%d' % (q, i), [(q*.90, y, .34), (q*1.03, y, .05), (q*1.03, y-.02, z*.6), (q*.95, y-.05, z)], .16, bl, viento=.25, fase=i)
        for i, (dx, dz, r) in enumerate(((.62, -.10, .17), (.56, -.22, .16), (.42, -.27, .15))): s.mechon('big%d%d' % (q, i), [(q*.02, -1.10, -.42), (q*dx*.45, -1.13, -.40+dz*.15), (q*dx*.85, -1.02, -.44+dz*.7), (q*dx*1.12, -.88, -.46+dz)], r, bl, viento=.12, fase=i, plano=.7)
        s.mechon('cej%d' % q, [(q*.12, -1.02, .33), (q*.30, -1.04, .37), (q*.48, -.97, .30), (q*.66, -.82, .10)], .10, bl, viento=.05, plano=.6)
    v = bola_v(.20*R); v[:, 0] *= 1.05; v[:, 2] *= .95; v += V(0, -1.10*R, -.20*R); din(g+'nariz', lambda t: s.H(v, t), s.piel, caras(13, 20), 2, g)
    # sombrero de paja
    def ala(a): return 1
    vs = []; col = []; nk = 72; pr = [(.0, 1.52), (.42, 1.55), (.66, 1.47), (.76, 1.28), (.84, 1.0), (.90, .80), (.93, .70), (1.10, .64), (1.45, .60), (1.80, .66), (1.95, .72), (1.93, .69), (1.45, .565), (1.0, .60), (.90, .62)]
    for i, (r, z) in enumerate(pr):
        for j in range(nk): a = 2*pi*j/nk; b = .20*max(0, r-1)*(abs(cos(a))**2); ab = -.13*max(0, 1-abs(r-.2)/.5)*max(0, cos(a*1))**0; vs.append((r*cos(a)*(1.0 if r > 1 else .98), r*sin(a)*1.02, z+b-(.12*math.exp(-(r*cos(a)/.22)**2) if i < 3 else 0))); h = c['sombrero'] if (j//3+i) % 2 else c['sombrero2']; h = c['cinta'] if i in (5, 6) else h; col.append(lin(h))
    vs = np.array(vs)*R*V(1, 1, 1)+V(0, .02*R, -.06*R); vs = vs@rx_(-.10).T; din(g+'sombrero', lambda t: s.H(vs, t), mat(vc=True), caras(len(pr), nk, False), 13, g, col=col)
    # camisa: faldón, solapa, botones, paliacate
    T = c['torso']; tubo(g+'faldon', lambda t: (np.array([s.P(t)['esp'][4]+(s.P(t)['esp'][0]-s.P(t)['esp'][4])*x+s.P(t)['M']@V(.012*x*sin(2.6*t)*2, 0, 0) for x in np.linspace(0, 1.55, 8)]), np.linspace(.170, .206, 8), np.linspace(.128, .160, 8), s.P(t)['M'][:, 0]), mat(c['ropa']), 32, 6, g, onda=lambda a: (1+.02*np.cos(a*9))[None])
    def frente(t, z, d): q = s.P(t); e = q['esp']; i = z*17; k = int(min(16, i)); p = e[k]+(e[k+1]-e[k])*(i-k); r = np.interp(z, T[0], T[2]); return p+q['M']@V(d, -r*math.sqrt(max(0, 1-(d/np.interp(z, T[0], T[1]))**2))-.003, 0)
    for d in (-.055, .055):
        for e in (-.011, .011): tubo(g+'alf', lambda t, d=d, e=e: (np.array([frente(t, z, d+e) for z in np.linspace(.12, .90, 12)]), .0035), mat('#cfe0f2'), 6, 19, g)
    for z in (.2, .38, .56, .74): din(g+'boton', lambda t, z=z: bola_v(.011, 10, 6)+frente(t, z, 0), mat('#8a5a34'), caras(7, 10), 20, g)
    a = np.linspace(0, 2*pi, 25); tubo(g+'pal', lambda t: (np.stack([.092*np.cos(a), .082*np.sin(a)-.004, .012-.018*np.sin(a)*-1+0*a], 1)@s.P(t)['M'].T+s.P(t)['cu'], .026), mat(c['paliacate']), 12, 21, g)
    for q in (-1, 1): tubo(g+'pun', lambda t, q=q: (np.array([V(.0, -.095, .0), V(q*.03, -.118, -.03), V(q*.055+.02*sin(3*t+q), -.125, -.085)])@s.P(t)['M'].T+s.P(t)['cu'], np.array([.016, .034, .006]), np.array([.016, .014, .006])), mat(c['paliacate']), 10, 21, g)
def bola_v(r, k=20, n=12): return np.array([(r*max(.02, sin(pi*i/n))*cos(2*pi*j/k), r*max(.02, sin(pi*i/n))*sin(2*pi*j/k), -r*cos(pi*i/n)) for i in range(n+1) for j in range(k)])
LUZ = dict(n='luz', idx=1, R=.170, piel='#f6bd92', cadera=.50, cu=.80, hc=.215, homb=.098, ancho=.055, menton=(.36, .05, .97, 2.6), cuello=np.linspace(.034, .031, 6), brazo=(.150, .145, .036), mano=.050, manga=(.40, [.95, 1.70, 1.85, 1.15], '#fff4e2'), puno='#19b8b0', pierna=(.225, .225, [.060, .048, .045, .044, .034], '#f6bd92'), pie=.125, zapato='#e0263a', suela='#ffffff', calceta='#ffffff',
    torso=([0, .25, .55, .85, 1], [.105, .098, .104, .098, .040], [.090, .082, .086, .076, .036]), ropa='#ff3d8b', pelo='#8a4630', liston='#19c5c0', bordado=['#ffd23f', '#19b8b0', '#ffd23f', '#ff7a1a', '#fff4e2'], extra=extra_luz,
    cara=dict(ojo=(.225, .275), oy=-.155, by=-.60, iris=('#4a1a16', '#a04a20', '#ffb648'), linea=hex3('#3a1418'), pest=.050, ceja=hex3('#6a3224')))
CHEMA = dict(n='chema', idx=2, R=.172, piel='#dd9a68', cadera=.80, cu=1.25, hc=.235, homb=.150, ancho=.085, menton=(.24, .05, 1.0), cuello=np.linspace(.062, .058, 6), brazo=(.265, .250, .050), mano=.074, manga=(.44, [.62, 1.36, 1.44, 1.42], '#fffdf8'), puno='#e4edf7', pierna=(.36, .36, [.098, .078, .074, .078, .072], '#2f62c4'), pie=.20, zapato='#a2562a', suela='#5c2d1a',
    torso=([0, .3, .6, .85, .95, 1], [.158, .160, .168, .160, .11, .060], [.118, .124, .126, .108, .085, .055]), ropa='#fffdf8', sombrero='#ffd873', sombrero2='#f3bf4f', cinta='#e0263a', paliacate='#e0263a', extra=extra_chema,
    cara=dict(ojo=(.150, .125), oy=-.06, by=-.66, iris=('#2a1410', '#5a2a18', '#a8642a'), linea=hex3('#3a1a14'), pest=.040, ceja=hex3('#ffffff'), cejas=0, arrugas=3, nariz=0))
