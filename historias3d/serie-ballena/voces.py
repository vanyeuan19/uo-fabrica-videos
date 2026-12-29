"""del guion a los repartos de voces: capítulos 2 a 12. Cada frase es CCNN (capítulo y orden). Escribe repartobal.json y guion.json"""
import re, json, os; A = os.path.dirname(os.path.abspath(__file__)); G = open(A+'/GUION.md').read()
Q = {'DON CHENTE': ('abuelo', 'chema', 4.8), 'ALBA': ('alba', 'luz', 5.2), 'BRUNO': ('bruno', 'emiliano', 4.8), 'DOÑA ENGRACIA': ('engracia', 'beatriz', 5.0), 'VECINA': ('vecina', 'rocio', 5.0), 'VECINO': ('vecino', 'memo', 5.0), 'MUJER DE ABAJO': ('abajo', 'patricia', 5.0), 'NARRADORA': ('narra', 'narradora', 4.6), 'ECO': ('alba', 'luz', 5.2)}
AB = {2: 'Son las once de la mañana. Y sigue siendo de noche.', 3: 'Esa noche, Alba salió a buscar a una ballena.', 4: 'Nadie sabe qué hay dentro de una nube. Alba, ahora sí.', 5: 'Debajo de las nubes, donde nadie se había asomado, vivía alguien.', 6: 'Había dos caracoles. Uno arriba, y otro abajo.', 7: 'Un secreto pesa más cuando se guarda sesenta años.', 8: 'La ballena no se fue. Estaba cuidando algo.', 9: 'Doña Engracia, por fin, atrapó al sol.', 10: 'Dos pueblos, y un solo sol.', 11: 'A veces, lo que se rompe se puede bordar.', 12: 'Ese día pasó algo que nadie había visto nunca.'}
TXT = {'¡AAAAAAH!': '¡Aaaaaay!', '…No. Yo': 'No... Yo', '«Lup…». Lupita.': 'Lup... Lupita.', '¿¡Usted planea!? ¿¡Y no dijo nada!?': '¿Usted planea? ¿Y no dijo nada?'}
P = {}; O = {}
for m in re.finditer(r'## Capítulo (\d+)\. (.+?)\n(.*?)(?=\n## |\n---)', G, re.S):
    c = int(m[1]); L = re.findall(r'\*\*([A-ZÑÍÓ ]+):\*\* (.+)', m[3])
    if c == 1: continue
    n = 1; O[c] = {'titulo': m[2], 'frases': []}
    for q, t in [('NARRADORA', AB[c])]+L:
        for a, b in TXT.items(): t = t.replace(a, b)
        s = re.sub(r'^\.\.\.\s*', '', t.replace('…', '...')); k = f'{c:02d}{n:02d}'; n += 1; i, bco, v = Q[q]; i2 = i+('b' if i == 'alba' and c > 7 else ''); P.setdefault(i2, {'banco': bco, 'voz': 'x', 'muestra': 'x', 'viveza': v, 'frases': {}, 'tono': {}})['frases'][k] = s; O[c]['frases'].append([k, 'eco' if q == 'ECO' else i, t])
json.dump({'id': 'bal', 'personajes': P}, open(A+'/../repartobal.json', 'w'), ensure_ascii=False, indent=1); json.dump(O, open(A+'/guion.json', 'w'), ensure_ascii=False, indent=1)
print({k: len(v['frases']) for k, v in P.items()})
