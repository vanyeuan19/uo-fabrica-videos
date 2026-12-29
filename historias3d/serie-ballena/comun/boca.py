"""mide las voces: serie-ballena/dur.json (duraciones) y cNN/boca.json (volumen 12 veces por segundo). boca.py"""
import json, subprocess, os, glob, numpy as np; A = os.path.dirname(os.path.abspath(__file__))+'/..'; D = {}; B = {}
for r in sorted(glob.glob(A+'/../voces/bal/[01]*.wav')):
    k = os.path.basename(r)[:-4]; x = np.frombuffer(subprocess.run(['ffmpeg', '-v', 'error', '-i', r, '-ac', '1', '-ar', '24000', '-f', 'f32le', '-'], capture_output=True).stdout, np.float32); D[k] = round(len(x)/24000, 3); n = 2000; e = np.array([np.sqrt(np.mean(x[i:i+n]**2)) for i in range(0, len(x), n)]); e = np.clip(e/np.percentile(e, 85), 0, 1.25)**.75; B.setdefault(k[:2], {})[k] = [round(float(v), 2) for v in np.where(e < .16, 0, e)]
json.dump(D, open(A+'/dur.json', 'w'))
for c, b in B.items(): os.makedirs(f'{A}/c{c}', exist_ok=True); json.dump(b, open(f'{A}/c{c}/boca.json', 'w'))
print(len(D))
