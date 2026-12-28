"""un cuadro de varios planos en una hoja: prueba.py salida.jpg esc plano:seg ..."""
import sys, subprocess, os, cv2, numpy as np
o, e = sys.argv[1:3]; I = []; A = [x.split(':') for x in sys.argv[3:]]; d = '/tmp/pr'; os.makedirs(d, exist_ok=True)
from concurrent.futures import ThreadPoolExecutor as T
def f(a): i = round(float(a[1])*24); r = subprocess.run([sys.executable, 'cap.py', a[0], d, str(i), str(i+1), '1', e, '4'], capture_output=True, text=True); p = f'{d}/{int(a[0]):02d}_{i:04d}.jpg'; ok = 'CUADRO' in r.stdout; ok or print(a, r.stderr[-900:]); return cv2.imread(p) if ok else None
R = [x for x in T(2).map(f, A)]; h = max([x.shape[0] for x in R if x is not None] or [1]); w = max([x.shape[1] for x in R if x is not None] or [1]); R = [np.zeros((h, w, 3), np.uint8) if x is None else x for x in R]; k = 5; R += [R[0]*0]*(-len(R) % k); cv2.imwrite(o, np.vstack([np.hstack(R[i:i+k]) for i in range(0, len(R), k)]), [1, 88])
