"""capítulo 1: planos (número, duración, segundo en que empieza), y dónde entra cada voz"""
import os; FPS = 24; AQ = os.path.dirname(os.path.abspath(__file__))+'/../../corto-anime'; AC = os.path.dirname(os.path.abspath(__file__))
PLANOS = [(1, 4.25, 0), (2, 2.5, 0), (3, 3.25, .5), (4, 2.875, 0), (5, 2.75, .45), (6, 3.5, 0),
          (7, 3.25, 0), (8, 2.0, 0), (9, 3.125, 0), (10, 4.0, 0), (11, 6.375, 0), (12, 3.25, 0), (13, 3.25, 0), (14, 2.25, 0), (15, 1.75, 0), (16, 4.5, 0),
          (17, 2.625, 0), (18, 2.125, 0), (19, 2.75, 0), (20, 2.125, 0), (21, 2.25, 0), (22, 2.625, 0), (23, 2.25, 0), (24, 2.25, 0), (25, 2.125, 0), (26, 2.75, 0), (27, 3.125, 0), (28, 3.625, 0), (29, 3.25, 0), (30, 3.0, 0), (31, 4.5, 0), (32, 3.0, 0), (33, 3.5, 0)]
INI = {}; _t = 0
for n, d, _ in PLANOS: INI[n] = _t; _t += round(d*FPS)/FPS
FIN = _t; CIERRE = 3.6; TOTAL = FIN+CIERRE
CUADROS = [(n, i+round(o*FPS)) for n, d, o in PLANOS for i in range(round(d*FPS))]
VB = AC+'/../../voces/b01/'; VC = AC+'/../../voces/cierre/'
# voz -> (plano, segundo dentro del plano, renglones, quién)
V_ = {'01': (1, .7, ['Dicen que en este pueblo,', 'el sol no sale solo.'], 'n'), '16': (2, .35, ['Cada mañana,', 'alguien toca un caracol.', 'Y ella lo trae.'], 'n'), '17': (4, .15, ['Así fue ayer. Y antier.', 'Y todos los días', 'que alguien recuerda.'], 'n'), '18': (6, .45, ['Menos hoy.'], 'n'),
      '02': (9, 1.95, ['Llegas tarde.'], 'c'), '03': (10, .25, ['El sol todavía no sale.', 'Entonces llego temprano.'], 'l'), '04': (11, .25, ['Así no funciona…', 'Bueno, así sí funciona.', 'Ándale, hoy te toca a ti.'], 'c'), '05': (12, 1.35, ['¿A mí? ¿Sola?'], 'l'), '06': (13, .3, ['Sola no.', 'Ella hace la parte pesada.'], 'c'),
      '07': (16, .35, ['Con la panza, mija.', 'Como si llamaras a alguien', 'que quieres.'], 'c'), '08': (20, .6, ['¿Lo hice mal?'], 'l'), '09': (21, .5, ['Lo hiciste muy bien.'], 'c'), '10': (26, .4, ['¡Don Chente! ¿Y el sol?'], 'v'), '11': (27, .3, ['¡Ahí viene!', '¡Se le pegaron las cobijas!'], 'c'),
      '12': (28, .55, ['En cuarenta años, nunca', 'me ha dejado esperando.'], 'c'), '13': (29, .3, ['Abuelo…', '¿De dónde sacaste el caracol?'], 'l'), '14': (30, .5, ['Ponte el rebozo,', 'que hace frío.'], 'c'), '15': (32, .5, ['Abuelo…', '¿Quién está tocando?'], 'l')}
VOZ = [(VB+k+'.wav', INI[p]+a, L, q) for k, (p, a, L, q) in V_.items()]+[(VC+'l21.wav', FIN+.75, [], 'l')]
if __name__ == '__main__': print(len(CUADROS), FIN, TOTAL, INI)
