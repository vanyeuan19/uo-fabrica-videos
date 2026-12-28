"""orden y duración de los planos, y dónde entra cada voz"""
import os; FPS = 24; AQ = os.path.dirname(os.path.abspath(__file__))
PLANOS = [(1, 4.25), (2, 3.875), (3, 2.625), (4, 2.125), (5, 2.25), (6, 5.0), (7, 3.375), (8, 2.875), (9, 2.875), (10, 5.25)]
INI = {}; _t = 0
for n, d in PLANOS: INI[n] = _t; _t += round(d*FPS)/FPS
FIN = _t; CIERRE = 4.6; TOTAL = FIN+CIERRE
CUADROS = [(n, i) for n, d in PLANOS for i in range(round(d*FPS))]
V3 = AQ+'/../voces/3001/'; VC = AQ+'/../voces/cierre/'
VOZ = [(V3+'01.wav', INI[1]+1.0, ['Dicen que en este pueblo,', 'el sol no sale solo.'], 'n'), (V3+'02.wav', INI[2]+.35, ['Sóplale fuerte, mija.', '¡Que te oiga hasta el fondo!'], 'c'), (V3+'03.wav', INI[7]+.10, ['¡Abuelo!', '¡Es más grande que el cerro!'], 'l'), (V3+'04.wav', INI[10]+.75, ['¡Muy buenos días, comadre!'], 'c'),
       (VC+'c12.wav', FIN-2.35, ['Somos UltraOfertas,', 'la comunidad que comparte', 'ofertas y cupones.'], 'c'), (VC+'l21.wav', FIN+2.05, [], 'l')]
if __name__ == '__main__': print(len(CUADROS), FIN, TOTAL, INI)
