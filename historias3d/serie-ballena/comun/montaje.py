"""(dentro de cNN) ../comun/montaje.py <cuadros> <salida.mp4>. TIT = (plano, segundo, hasta) en tiempos.py dice cuándo sale el título"""
import os, sys; _d = os.path.dirname(os.path.abspath(__file__)); sys.path.insert(0, os.getcwd()); from tiempos import *; AH = _d
_s = open(AQ+'/montaje.py').read()
for a, b in (("for n, _ in PLANOS", "for n, _, _ in PLANOS"), ("'l': (150, 246, 232)}", "'l': (150, 246, 232), 'narra': (255, 246, 224), 'abuelo': (255, 214, 120), 'alba': (150, 246, 232), 'eco': (214, 224, 255), 'bruno': (255, 226, 92), 'engracia': (232, 176, 255), 'vecina': (255, 176, 208), 'vecino': (255, 196, 150), 'abajo': (186, 226, 255)}"), ("AQ+'/sonido.py'", "AH+'/sonido.py'"), ("pega(f, im, 1478,", "pega(f, im, 1478 if im.shape[0] < 200 else 560,"), ("t+k+(.30 if i == len(L)-1 else 0)", "t+k+(.30 if i == len(L)-1 else -.045)"), ("18.4*8192", "44*8192")): assert a in _s, a; _s = _s.replace(a, b)
_i = _s.index("if __name__"); exec(_s[:_i])
def titulo():
    P_ = TITULO.split(); m = min(range(1, len(P_)+1), key=lambda j: max(len(' '.join(P_[:j])), len(' '.join(P_[j:])))); L2 = [x for x in (' '.join(P_[:m]), ' '.join(P_[m:])) if x]
    a = Image.new('RGBA', (W, 430), INK+(0,)); d = ImageDraw.Draw(a); g = lambda n: ImageFont.truetype(AQ+'/../pop.ttf', n); z = 112
    while max(d.textlength(x, font=g(z)) for x in L2) > W-120: z -= 4
    F_ = [('La ballena que trae el sol', 20, 46, (150, 246, 232))]+[(x, 95+120*i, z, c) for i, (x, c) in enumerate(zip(L2, ((255, 246, 224), (255, 214, 120))))]+[(f'Capítulo {int(CAP)}', 110+120*len(L2), 46, (255, 246, 224))]
    for s, y, n, c in F_: q = g(n); x = (W-d.textlength(s, font=q))/2; d.text((x, y+6), s, font=q, fill=INK, stroke_width=7, stroke_fill=INK); d.text((x, y), s, font=q, fill=c)
    return np.array(a)
SUB.append((INI[TIT[0]]+TIT[1], INI[TIT[0]]+TIT[2], titulo())); exec(_s[_i:])
