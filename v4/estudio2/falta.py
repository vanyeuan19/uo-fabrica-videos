import sys, os, re, json, hashlib
R = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__)))); J = json.load(open(f'{R}/estudio/{sys.argv[1]}/pedido.json', encoding='utf-8')); P = J['p']
L = [(e.get('vz') or J['voz'], re.sub(r'\s+', ' ', e.get('voz') or '').strip()) for e in P['esc']] + ([(J['voz'], 'Únete gratis, en ultraofertas punto eme equis, diagonal canales.')] if P.get('cierre', 1) else [])
print('faltan=%d' % sum(1 for v, t in L if t and not os.path.exists(f"{R}/estudio/voces/{v}-{hashlib.md5((v + '|' + t).encode()).hexdigest()[:12]}.mp3")))
