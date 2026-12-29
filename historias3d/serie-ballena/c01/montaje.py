"""montaje.py <cuadros> <salida.mp4>: usa el montaje del corto con los tiempos, el título y el sonido de este capítulo"""
import os, sys; _d = os.path.dirname(os.path.abspath(__file__)); sys.path.insert(0, _d); from tiempos import *
_s = open(AQ+'/montaje.py').read()
for a, b in (("for n, _ in PLANOS", "for n, _, _ in PLANOS"), ("'l': (150, 246, 232)}", "'l': (150, 246, 232), 'v': (255, 176, 208)}"), ("AQ+'/sonido.py'", "AC+'/sonido.py'"), ("pega(f, im, 1478,", "pega(f, im, 1478 if im.shape[0] < 200 else 560,"), ("t+k+(.30 if i == len(L)-1 else 0)", "t+k+(.30 if i == len(L)-1 else -.045)"), ("18.4*8192", "44*8192")): assert a in _s, a; _s = _s.replace(a, b)
_i = _s.index("if __name__"); exec(_s[:_i])
def titulo():
    a = Image.new('RGBA', (W, 420), INK+(0,)); d = ImageDraw.Draw(a); g = lambda n: ImageFont.truetype(AQ+'/../pop.ttf', n)
    for s, y, n, c in (('La ballena que trae el sol', 20, 46, (150, 246, 232)), ('El día que', 95, 112, (255, 246, 224)), ('no amaneció', 215, 112, (255, 214, 120)), ('Capítulo 1', 350, 46, (255, 246, 224))): q = g(n); x = (W-d.textlength(s, font=q))/2; d.text((x, y+6), s, font=q, fill=INK, stroke_width=7, stroke_fill=INK); d.text((x, y), s, font=q, fill=c)
    return np.array(a)
SUB.append((INI[6]+1.5, INI[7], titulo())); exec(_s[_i:])
