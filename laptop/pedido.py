# Arma un pedido para la laptop, con las huellas de sus archivos. Uso: python3 laptop/pedido.py <id> <escena.py> <desde> <hasta> <paso> <escala%> <muestras> [fps]
# Deja laptop/pedidos/<id>.json y dice que archivos necesita la carpeta escena de la laptop. La laptop hace los pedidos en orden alfabetico de id.
import sys, json, hashlib, os, re
R = os.path.dirname(os.path.abspath(__file__)); S = os.path.join(R, '..', 'historias3d', 'realista')
i, e, *n = sys.argv[1:]; n = [int(x) for x in n]; assert re.fullmatch(r'[a-z0-9][a-z0-9-]{0,50}', i)
donde = lambda f: os.path.join(R if f in ('gpu.py', 'unir.py') else S, f); F = ['base.py', 'gpu.py', 'unir.py']; q = [e]
while q:
    f = q.pop()
    if f in F and f != 'base.py': continue
    if f not in F: F.append(f)
    if f == 'base.py': continue
    for m in re.findall(r'^\s*(?:from|import)\s+([a-z0-9_]+)', open(donde(f)).read(), re.M):
        if os.path.exists(donde(m + '.py')) and m + '.py' not in F: q.append(m + '.py')
H = {f: hashlib.sha256(open(donde(f), 'rb').read()).hexdigest() for f in sorted(F)}
os.makedirs(os.path.join(R, 'pedidos'), exist_ok=True); json.dump(dict(escena=e, desde=n[0], hasta=n[1], paso=n[2], escala=n[3], muestras=n[4], fps=n[5] if len(n) > 5 else 24, huellas=H), open(os.path.join(R, 'pedidos', i + '.json'), 'w'), indent=1); print(i, 'necesita:', *sorted(F))
