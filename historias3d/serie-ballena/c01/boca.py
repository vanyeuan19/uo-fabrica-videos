"""de las voces a la boca: volumen 12 veces por segundo -> boca.json"""
import json, subprocess, os, numpy as np; from tiempos import *
o = {}
for k in V_:
    r = VB+k+'.wav'
    if not os.path.exists(r): continue
    x = np.frombuffer(subprocess.run(['ffmpeg', '-v', 'error', '-i', r, '-ac', '1', '-ar', '24000', '-f', 'f32le', '-'], capture_output=True).stdout, np.float32); n = 2000; e = np.array([np.sqrt(np.mean(x[i:i+n]**2)) for i in range(0, len(x), n)]); e = np.clip(e/np.percentile(e, 85), 0, 1.25)**.75; o[k] = [round(float(v), 2) for v in np.where(e < .16, 0, e)]
json.dump(o, open(AC+'/boca.json', 'w'))
