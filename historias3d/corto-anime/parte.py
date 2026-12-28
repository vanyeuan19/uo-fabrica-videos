"""dibuja una parte de los cuadros: parte.py <carpeta> <parte> <de> <escala> <muestras> [planos]. Reparte seguido por plano para armar pocas escenas."""
import sys; from tiempos import *; import planos as P
d, k, n, esc, mu = sys.argv[1], *map(int, sys.argv[2:6]); so = set(map(int, sys.argv[6].split(','))) if len(sys.argv) > 6 and sys.argv[6] else None; C = [c for c in CUADROS if not so or c[0] in so]; a, b = len(C)*k//n, len(C)*(k+1)//n; M = {}
for p, i in C[a:b]: M.setdefault(p, []).append(i)
for p, L in M.items(): P.corre(p, d, L[0], L[-1]+1, 1, esc, mu)
