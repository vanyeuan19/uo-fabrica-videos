"""Motor de dibujo plano para historias largas (24 dic 2026). Todo dibujado por código, sin tarjeta gráfica.
Idea: se pinta la escena en colores normales, luego se apaga todo menos una luz (sombra), y encima van el haz y el polvo."""
import cairo, math, random, numpy as np
W, H = 1080, 1920; FPS = 24
def rgb(h, a=1.0): h = h.lstrip('#'); return (int(h[0:2], 16)/255, int(h[2:4], 16)/255, int(h[4:6], 16)/255, a)
def mez(a, b, u): A, B = rgb(a), rgb(b); return '#%02x%02x%02x' % tuple(int(255*(A[i]+(B[i]-A[i])*u)+.5) for i in range(3))
def s(a, b, t): x = min(1, max(0, (t-a)/(b-a) if b != a else float(t >= a))); return x*x*(3-2*x)
def reb(a, b, t):  # entra con rebote
    x = min(1, max(0, (t-a)/(b-a))); return 0 if x <= 0 else 1 if x >= 1 else 1+2.2*(x-1)**3+1.2*(x-1)**2
def onda(t, v, f=0): return math.sin(t*v+f)
class Lz:
    """lienzo con atajos; coordenadas en píxeles de 1080x1920"""
    def __init__(z, surf=None): z.sf = surf or cairo.ImageSurface(cairo.FORMAT_RGB24, W, H); z.c = cairo.Context(z.sf); z.c.set_line_join(cairo.LINE_JOIN_ROUND); z.c.set_line_cap(cairo.LINE_CAP_ROUND)
    def col(z, h, a=1.0): z.c.set_source_rgba(*rgb(h, a))
    def rect(z, x, y, w, h, col, r=0, a=1.0):
        c = z.c; r = min(r, w/2, h/2); c.new_path()
        if r <= 0: c.rectangle(x, y, w, h)
        else:
            c.arc(x+w-r, y+r, r, -math.pi/2, 0); c.arc(x+w-r, y+h-r, r, 0, math.pi/2); c.arc(x+r, y+h-r, r, math.pi/2, math.pi); c.arc(x+r, y+r, r, math.pi, 1.5*math.pi); c.close_path()
        z.col(col, a); c.fill()
    def circ(z, x, y, r, col, a=1.0, ry=None):
        c = z.c; c.save(); c.translate(x, y); c.scale(1, (ry or r)/r if r else 1); c.new_path(); c.arc(0, 0, max(r, .01), 0, 6.2832); c.restore(); z.col(col, a); c.fill()
    def poli(z, p, col, a=1.0): z.c.new_path(); [z.c.line_to(*q) for q in p]; z.c.close_path(); z.col(col, a); z.c.fill()
    def curva(z, p, col, a=1.0, cierra=True, g=None):
        """curva suave que pasa por los puntos"""
        c = z.c; n = len(p); c.new_path(); c.move_to(*p[0]); rango = n if cierra else n-1; q = lambda i: p[i % n] if cierra else p[min(n-1, max(0, i))]
        for i in range(rango):
            p0, p1, p2, p3 = q(i-1), q(i), q(i+1), q(i+2); c.curve_to(p1[0]+(p2[0]-p0[0])/6, p1[1]+(p2[1]-p0[1])/6, p2[0]-(p3[0]-p1[0])/6, p2[1]-(p3[1]-p1[1])/6, *p2)
        z.col(col, a)
        if g: c.set_line_width(g); c.stroke()
        else: c.close_path(); c.fill()
    def lin(z, p, g, col, a=1.0): z.c.new_path(); [z.c.line_to(*q) for q in p]; z.col(col, a); z.c.set_line_width(g); z.c.stroke()
    def arco(z, x, y, r, a0, a1, g, col, a=1.0): z.c.new_path(); z.c.arc(x, y, r, a0, a1); z.col(col, a); z.c.set_line_width(g); z.c.stroke()
    def grad(z, x0, y0, x1, y1, par, caja=None):
        g = cairo.LinearGradient(x0, y0, x1, y1); [g.add_color_stop_rgba(o, *rgb(h, a)) for o, h, a in par]; z.c.set_source(g); z.c.rectangle(*(caja or (0, 0, W, H))); z.c.fill()
    def halo(z, x, y, r, col, a=.6, caja=None):
        c = z.c; c.save(); c.set_operator(cairo.OPERATOR_ADD); g = cairo.RadialGradient(x, y, 0, x, y, r)
        for o, k in ((0, 1), (.25, .55), (.55, .18), (1, 0)): g.add_color_stop_rgba(o, *rgb(col, a*k))
        c.set_source(g); c.rectangle(x-r, y-r, 2*r, 2*r); c.fill(); c.restore()
    def haz(z, x, y, ancho0, x2, y2, ancho1, col, a=.35):
        c = z.c; c.save(); c.set_operator(cairo.OPERATOR_ADD); g = cairo.LinearGradient(x, y, x2, y2); g.add_color_stop_rgba(0, *rgb(col, a)); g.add_color_stop_rgba(.7, *rgb(col, a*.25)); g.add_color_stop_rgba(1, *rgb(col, 0)); c.set_source(g)
        c.new_path(); c.move_to(x-ancho0/2, y); c.line_to(x+ancho0/2, y); c.line_to(x2+ancho1/2, y2); c.line_to(x2-ancho1/2, y2); c.close_path(); c.fill(); c.restore()
    def sombra(z, luces, base='#161a38', fuerza=.90):
        """apaga la escena con un mapa de luz: luces = [(x,y,radio,color,intensidad)]"""
        w, h = W//6, H//6; m = cairo.ImageSurface(cairo.FORMAT_RGB24, w, h); k = cairo.Context(m); k.set_source_rgb(*rgb(base)[:3]); k.paint(); k.set_operator(cairo.OPERATOR_ADD)
        for x, y, r, col, i in luces:
            g = cairo.RadialGradient(x/6, y/6, 0, x/6, y/6, r/6)
            for o, q in ((0, 1), (.3, .82), (.6, .38), (.85, .08), (1, 0)): g.add_color_stop_rgba(o, *rgb(col, min(1, i*q)))
            k.set_source(g); k.paint()
        c = z.c; c.save(); c.scale(6, 6); c.set_operator(cairo.OPERATOR_MULTIPLY); c.set_source_surface(m); c.get_source().set_filter(cairo.FILTER_BILINEAR); c.get_source().set_extend(cairo.EXTEND_PAD); c.paint_with_alpha(fuerza); c.restore()
    def polvo(z, t, n=26, x0=0, x1=W, y0=300, y1=1500, col='#ffe9c0', a=.5, sem=1):
        q = random.Random(sem)
        for i in range(n):
            x = x0+(q.random()*(x1-x0)+t*q.uniform(-14, 14)+20*onda(t, q.uniform(.4, 1), i)) % (x1-x0); y = y0+(q.random()*(y1-y0)-t*q.uniform(5, 20)) % (y1-y0); z.circ(x, y, q.uniform(1.5, 4), col, a*(.4+.6*abs(onda(t, q.uniform(.5, 1.4), i))))
    def grupo(z): z.c.push_group()
    def suelta(z, borde=None, dx=5, dy=-5, a=1.0):
        """termina el grupo; borde = color de la orilla iluminada"""
        p = z.c.pop_group(); c = z.c
        if borde: c.save(); m = p.get_matrix(); m2 = cairo.Matrix(*m); m2.translate(-dx, -dy); p.set_matrix(m2); c.set_source_rgba(*rgb(borde, a)); c.mask(p); p.set_matrix(m); c.restore()
        c.set_source(p); c.paint_with_alpha(a)
    def en(z, x, y, esc=1, rot=0):
        z.c.save(); z.c.translate(x, y); z.c.rotate(rot); z.c.scale(*[(v if abs(v) > 1e-3 else 1e-3) for v in (esc if isinstance(esc, tuple) else (esc, esc))])
    def fin(z): z.c.restore()
# ---------- personaje articulado ----------
def _hueso(z, x, y, a, l, g0, g1, col):
    """segmento con grosor que se afila; a=0 apunta hacia abajo; devuelve la punta"""
    x2, y2 = x+l*math.sin(a), y+l*math.cos(a); nx, ny = math.cos(a), -math.sin(a)
    z.circ(x, y, g0/2, col); z.circ(x2, y2, g1/2, col); z.poli([(x+nx*g0/2, y+ny*g0/2), (x2+nx*g1/2, y2+ny*g1/2), (x2-nx*g1/2, y2-ny*g1/2), (x-nx*g0/2, y-ny*g0/2)], col); return x2, y2
def gente(z, x, y, r, t=0, borde='#ffd89a', **p):
    """r = ropa/rasgos (dict fijo por personaje); p = postura. x,y = suelo entre los pies. mira=1 a la derecha, -1 a la izquierda.
    ángulos en radianes: bra/brb = (hombro, codo) brazo de atrás/adelante; pia/pib = (cadera, rodilla)"""
    e = r.get('esc', 1)*p.get('esc', 1); m = p.get('mira', 1); z.grupo(); z.en(x, y, (e*m, e)); L = r.get('pierna', 200); T = r.get('torso', 210); B = r.get('brazo', 105); an = r.get('ancho', 118)
    sent = p.get('sent', 0); inc = p.get('inc', 0); cad = p.get('alto', 0); pia, pib = p.get('pia', (.06, 0)), p.get('pib', (-.06, 0))
    if sent: pia, pib = p.get('pia', (1.45, -1.45)), p.get('pib', (1.38, -1.38)); hy = -L*.52
    else: hy = -L*max(math.cos(pia[0])*.5+math.cos(pia[0]+pia[1])*.5, math.cos(pib[0])*.5+math.cos(pib[0]+pib[1])*.5)-14
    hy -= cad; resp = 2.5*onda(t, 1.8, x)
    def pierna(q, dx, osc):
        c = mez(r['pant'], '#000000', osc); k = _hueso(z, dx, hy, q[0], L*.5, 50, 42, c); f = _hueso(z, *k, q[0]+q[1], L*.5, 42, 32, c); z.en(*f, 1, 0); z.rect(-20, -8, 66, 28, r.get('zap', '#2a1c18'), 13); z.fin()
    def brazo(q, dx, osc):
        c = mez(r['ropa'], '#000000', osc); hx, hyy = dx+(T-34)*math.sin(inc), hy-(T-34)*math.cos(inc)-resp; k = _hueso(z, hx, hyy, q[0], B, 46, 38, c); f = _hueso(z, *k, q[0]+q[1], B*.92, 38, 30, r.get('manga', c)); a = q[0]+q[1]; z.circ(f[0]+12*math.sin(a), f[1]+12*math.cos(a), 20, mez(r['piel'], '#000000', osc)); return f[0]+14*math.sin(a), f[1]+14*math.cos(a)
    ma = brazo(p.get('bra', (-.15, .25)), -6, .28); pierna(pia, -14, .25); pierna(pib, 12, .05)
    # torso
    ux, uy = math.sin(inc), -math.cos(inc); nx, ny = math.cos(inc), math.sin(inc); P = lambda a, l: (a*nx+l*ux, hy+a*ny+l*uy-resp*(l/T))
    if r.get('falda'): z.curva([P(-an*.42, 60), P(an*.42, 60), (an*.74, hy+L*.42), (0, hy+L*.47), (-an*.74, hy+L*.42)], r['falda'])
    z.curva([P(-an*.44, -12), P(-an*.50, T*.45), P(-an*.46, T*.86), P(-an*.18, T), P(an*.18, T), P(an*.46, T*.86), P(an*.47, T*.45), P(an*.42, -12)], r['ropa'])
    if r.get('camisa'): z.poli([P(6, T), P(an*.36, T), P(an*.16, T*.52)], r['camisa'])
    if r.get('corbata'): z.poli([P(an*.13, T-4), P(an*.23, T-4), P(an*.22, T*.56), P(an*.15, T*.50), P(an*.10, T*.57)], r['corbata'])
    if r.get('mandil'): z.curva([P(-an*.20, T*.72), P(an*.44, T*.72), P(an*.50, 0), (an*.46, hy+L*.30), (-an*.24, hy+L*.30), P(-an*.26, 0)], r['mandil'])
    if r.get('bolsa'): q = P(an*.06, T*.55); z.rect(q[0]-4, q[1], 44, 46, mez(r['ropa'], '#000000', .22), 7)
    # cabeza
    cx, cy = P(4, T+58); R = r.get('cab', 62); z.lin([P(2, T-14), P(4, T+20)], 36, mez(r['piel'], '#000000', .16)); z.en(cx, cy, 1, inc*.5+p.get('cab', 0)); hp = r.get('pelo', '#2b1b16'); st = r.get('peinado', 'corto')
    if st in ('largo', 'chongo'): z.curva([(-R*.9, -R*.5), (-R*1.12, R*.3), (-R*.95, R*1.15), (-R*.2, R*1.0), (R*.1, 0), (0, -R)], hp)
    if st == 'chongo': z.circ(-R*.95, -R*.55, R*.42, hp)
    z.curva([(-R*.82, -R*.62), (-R*.90, R*.15), (-R*.50, R*.86), (R*.22, R*1.02), (R*.72, R*.70), (R*.88, R*.05), (R*.78, -R*.62), (0, -R)], r['piel']); z.circ(-R*.40, R*.10, R*.19, mez(r['piel'], '#7a2f1c', .22)); z.circ(R*.42, R*.42, R*.17, '#e0705a', .30)
    if st == 'calvo': z.curva([(-R*.92, -R*.30), (-R*.98, R*.2), (-R*.62, R*.42), (-R*.50, -R*.05), (-R*.62, -R*.55)], hp)
    elif st == 'nino': z.curva([(-R*.95, -R*.1), (-R*1.02, -R*.7), (-R*.3, -R*1.2), (R*.5, -R*1.12), (R*.98, -R*.55), (R*.7, -R*.42), (R*.2, -R*.55), (-R*.35, -R*.35), (-R*.55, R*.1)], hp)
    elif st: z.curva([(-R*.62, R*.05), (-R*.98, R*.05), (-R*1.0, -R*.62), (-R*.35, -R*1.14), (R*.45, -R*1.10), (R*.92, -R*.62), (R*.35, -R*.62), (-R*.42, -R*.45)], hp)
    if r.get('gorra'): z.curva([(-R*1.0, -R*.42), (-R*.85, -R*1.05), (0, -R*1.28), (R*.80, -R*1.05), (R*.98, -R*.42)], r['gorra']); z.rect(-R*1.02, -R*.62, R*2.04, R*.26, mez(r['gorra'], '#000000', .15), 9)
    oj = p.get('ojos', 1.0)*(0.1 if (t+x*.013) % 3.4 < .11 else 1); mx = p.get('vista', 0)
    for ox in (R*.24, R*.66): z.circ(ox+mx, -R*.02+p.get('vistay', 0), R*.095, '#1c1210', 1, max(1, R*.125*oj))
    cj = p.get('ceja', 0); z.lin([(R*.08, -R*.30-cj*.6), (R*.36, -R*.36-cj)], 7, hp); z.lin([(R*.54, -R*.36-cj), (R*.82, -R*.30-cj*.6)], 7, hp)
    z.curva([(R*.46, R*.02), (R*.62, R*.30), (R*.42, R*.32)], mez(r['piel'], '#7a2f1c', .28))
    b = p.get('boca', 'son')
    if b == 'son': z.arco(R*.42, R*.42, R*.24, .5, 2.6, 6, '#6b2a22')
    elif b == 'oh': z.circ(R*.46, R*.64, R*.13, '#5a1d1a', 1, R*.17)
    elif b == 'ja': z.c.new_path(); z.c.arc(R*.44, R*.50, R*.28, 0, math.pi); z.c.close_path(); z.col('#5a1d1a'); z.c.fill()
    else: z.lin([(R*.28, R*.64), (R*.62, R*.62)], 6, '#6b2a22')
    if r.get('bigote'): z.curva([(R*.12, R*.50), (R*.42, R*.34), (R*.78, R*.50), (R*.44, R*.54)], r['bigote'])
    if r.get('lentes'): [z.arco(ox+mx*.5, 0, R*.21, 0, 6.3, 5, r['lentes']) for ox in (R*.22, R*.68)]
    z.fin(); mb = brazo(p.get('brb', (.15, .25)), 10, .06)
    if p.get('algo'): p['algo'](z, mb, ma)
    M = z.c.get_matrix(); z.fin(); z.suelta(borde, 5*p.get('lado', 1), -4); return z.c.device_to_user(*M.transform_point(*mb)), z.c.device_to_user(*M.transform_point(*ma))
def camina(t, v=5.2, k=.42): a = math.sin(t*v)*k; return dict(pia=(a, -abs(math.sin(t*v/1+.6))*.5*(a < 0)), pib=(-a, -.5*max(0, a)), bra=(-a*.8, .35), brb=(a*.8, .35))
# ---------- objetos ----------
def ventana(z, x, y, w, h, cielo='#1c3560', marco='#4a3340', luna=False):
    z.rect(x-14, y-14, w+28, h+28, marco, 6); z.rect(x, y, w, h, cielo); 
    if luna: z.circ(x+w*.66, y+h*.32, w*.13, '#f4ecd0')
    z.rect(x+w/2-6, y, 12, h, marco); z.rect(x, y+h*.5-6, w, 12, marco)
def foco_techo(z, x, y, largo, on=1, col='#ffdf9a', ang=0):
    z.en(x, y, 1, ang); z.lin([(0, 0), (0, largo)], 5, '#14101c'); z.poli([(-26, largo), (26, largo), (70, largo+56), (-70, largo+56)], '#2d5a55'); z.circ(0, largo+62, 26, mez('#5a5348', '#fff3cf', on)); z.fin(); return x-(largo+62)*math.sin(ang), y+(largo+62)*math.cos(ang)
def tubo(z, x, y, e=1, on=1.0, t=0):
    """magnetrón sencillo: cuerpo de cobre con aletas y antena"""
    z.en(x, y, e); z.rect(-16, -118, 32, 60, '#d9cdb8', 10); z.rect(-60, -66, 120, 22, '#8a4a2a', 6)
    for i in range(5): z.rect(-74, -40+i*19, 148, 10, '#b06a3c', 4)
    z.rect(-50, -48, 100, 106, '#c97b45', 10); z.circ(0, 4, 32, mez('#4a2c20', '#ffb14a', on)); [z.circ(20*math.cos(i*1.047+t), 4+20*math.sin(i*1.047+t), 5, mez('#2a1812', '#fff0c0', on)) for i in range(6)]; z.rect(-60, 58, 120, 18, '#6e3b24', 6); z.fin()
def micro(z, x, y, e=1, on=0, t=0, abierto=0, taza=True, col='#3a4452'):
    """microondas de hoy, sin marca"""
    z.en(x, y, e); z.rect(-230, -250, 460, 250, col, 20); z.rect(-206, -226, 300, 202, '#11151d', 14); z.rect(-196, -216, 280, 182, mez('#1b2029', '#ffc766', on), 10)
    if on: z.halo(-56, -120, 210, '#ffb84d', .5*on)
    z.circ(-56, -46, 92, mez('#2a313d', '#e8a848', on), 1, 13)
    if taza: k = math.cos(t*1.3); z.rect(-92, -116, 72, 70, '#e8e2d6', 12); z.arco(-56+44*k, -82, 20, 0, 6.3, 9, '#e8e2d6') if abs(k) > .25 else None; z.rect(-92, -96, 72, 12, '#2f8f8a')
    z.rect(112, -226, 96, 46, '#0c1016', 8); [z.circ(130+30*(i % 3), -150+30*(i//3), 9, '#8b96a8') for i in range(9)]; z.rect(116, -58, 88, 30, '#2f8f8a', 10); z.fin()
def gigante(z, x, y, e=1, on=0, t=0):
    """el primer aparato: un armario metálico con tubos de agua"""
    z.en(x, y, e); z.lin([(150, -520), (215, -520), (215, -60), (150, -60)], 22, '#5a86a0'); z.rect(-170, -720, 340, 720, '#8f9aa5', 16); z.rect(-150, -700, 300, 270, '#aab4bd', 12); z.rect(-118, -668, 236, 190, '#2b3038', 10); z.rect(-104, -654, 208, 162, mez('#343a44', '#ffbe5a', on), 8)
    z.rect(60, -590, 20, 60, '#d9dee3', 8); [z.rect(-130, -390+i*26, 260, 12, '#6d7883', 5) for i in range(7)]; z.circ(-90, -160, 34, '#e9e3d2'); z.lin([(-90, -160), (-90+22*math.cos(-2+on*2+.1*onda(t, 9)), -160+22*math.sin(-2+on*2+.1*onda(t, 9)))], 5, '#b03a2e'); [z.circ(0+44*i, -160, 13, c) for i, c in enumerate(('#c8453a', '#e0a93a', '#4f9a5c'))]; z.rect(-150, -14, 44, 18, '#3b4149', 5); z.rect(106, -14, 44, 18, '#3b4149', 5); z.fin()
def palomita(z, x, y, r, a=0): z.en(x, y, 1, a); [z.circ(r*.55*math.cos(i*1.57), r*.5*math.sin(i*1.57), r*.55, '#fff6dc') for i in range(4)]; z.circ(0, r*.1, r*.32, '#f0cf83'); z.fin()
def dulce(z, x, y, e, der, t, tipo='choco'):
    """barra que se derrite (der 0..1)"""
    c = '#6a3a22' if tipo == 'choco' else '#c08a45'; z.en(x, y, e); q = random.Random(3)
    for i in range(6): L = der*(60+q.random()*150)*(.6+.4*s(0, 1, der*1.6-i*.08)); px = -120+48*i; z.rect(px-13, 30, 26, 24+L, c, 13); z.circ(px, 54+L, 17*min(1, der*3), c)
    z.curva([(-160, -44-8*der), (0, -52+10*der), (160, -46+16*der), (170, 20+24*der), (90, 52+20*der*abs(onda(t, 1.2))), (0, 48+26*der), (-100, 54+16*der), (-170, 18+20*der)], c)
    if tipo == 'choco': [z.lin([(-80+80*i, -40), (-80+80*i, 34)], 5, '#4c2716', .8*(1-der)) for i in range(3)]
    else: [z.circ(-120+48*i, -10+14*(i % 2), 17, '#e2bd80', 1, 12) for i in range(6)]
    z.curva([(-172, -50), (-70, -58), (-86, 0), (-60, 56), (-172, 60)], '#d9d3c5'); z.curva([(-172, -50), (-110, -54), (-120, 4), (-104, 56), (-172, 60)], '#c2453a'); z.fin()
