"""tiempos.py <id> [sin]: une las voces voces/<id>/<nn>.wav, saca el tiempo de cada palabra (Whisper) y arma tiempos<id>.json. «sin» = tiempos inventados para probar el dibujo."""
import sys, json, os, re, wave, difflib, unicodedata, importlib
I = sys.argv[1]; F = importlib.import_module('guion'+I).F; E = importlib.import_module('escenas'+I); sin = len(sys.argv) > 2; V = f'../voces/{I}'
import subprocess, numpy as np
oido = lambda r: np.frombuffer(subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', r, '-ac', '1', '-ar', '16000', '-f', 's16le', '-'], capture_output=True, check=True).stdout, np.int16).astype(np.float32)/32768
nz = lambda x: re.sub(r'[^a-z0-9]', '', unicodedata.normalize('NFD', x.lower()).encode('ascii', 'ignore').decode())
PA = getattr(importlib.import_module('guion'+I), 'PAUSA', {}); t = .15; fr = {}; pal = []; es = []; dic = dict(F); wm = None
if not sin: from faster_whisper import WhisperModel; wm = WhisperModel('small', device='cpu', compute_type='int8')
for f, ks, _ in E.SC:
    a = 0 if not es else t; t = a+(.15 if not es else .30)
    for k in ks:
        W = dic[k].split()
        if sin: d = len(dic[k])*.062+.3; pos = [(0, d)]; tot = sum(len(w)+2 for w in W); x = 0; seg = []; [seg.append((d*x/tot, d*(x := x+len(w)+2)/tot)) for w in W]
        else:
            r_ = getattr(importlib.import_module('guion'+I), 'SRC', {}).get(k, f'{V}/{k}.wav'); w_ = wave.open(r_); d = w_.getnframes()/w_.getframerate(); O = [(nz(q.word), q.start, q.end) for s_ in wm.transcribe(oido(r_), language='es', word_timestamps=True, beam_size=5, initial_prompt=dic[k])[0] for q in s_.words]; O = [o for o in O if o[0]]; N = [nz(w) for w in W]; seg = [None]*len(W)
            for m in difflib.SequenceMatcher(None, N, [o[0] for o in O], autojunk=False).get_matching_blocks():
                for j in range(m.size): seg[m.a+j] = O[m.b+j][1:]
            j = 0; falt = sum(x is None for x in seg)
            while j < len(seg):  # reparte las que no casaron
                if seg[j] is None:
                    q = j
                    while q < len(seg) and seg[q] is None: q += 1
                    a0 = seg[j-1][1] if j else 0; b0 = seg[q][0] if q < len(seg) else d-.12; b0 = max(b0, a0+.1); L = sum(len(W[i])+1 for i in range(j, q)); x = a0
                    for i in range(j, q): y = x+(b0-a0)*(len(W[i])+1)/L; seg[i] = (x, y); x = y
                    j = q
                else: j += 1
            print(k, round(d, 2), 'sin casar:', falt, ' '.join(o[0] for o in O))
        fr[k] = [round(t, 3), round(t+d, 3)]; pal += [{'p': w, 'k': k, 'a': round(t+x[0], 3), 'b': round(t+x[1], 3)} for w, x in zip(W, seg)]; t += d+PA.get(k, .22)
    es.append({'n': f.__name__, 'a': round(a, 3), 'b': round(t, 3)})
for viejo, nuevo in getattr(importlib.import_module('guion'+I), 'LETRA', []):   # en pantalla los números van con cifra
    v = viejo.split(); i = 0
    while i <= len(pal)-len(v):
        if [nz(x['p']) for x in pal[i:i+len(v)]] == [nz(x) for x in v]: cola = re.search(r'[^\w]*$', pal[i+len(v)-1]['p']).group(); cab = re.match(r'[^\w]*', pal[i]['p']).group(); pal[i:i+len(v)] = [dict(pal[i], p=cab+nuevo+cola, b=pal[i+len(v)-1]['b'])]
        i += 1
D = round(t+.5, 2); es[-1]['b'] = D; pub = next((e for e in es if e['n'] == 'hoy'), None); json.dump({'D': D, 'frases': fr, 'escenas': es, 'palabras': pal, 'publi': [pub['a'], next((e['a'] for e in es if e['n'] == 'cierre'), D)] if pub else None}, open(f'tiempos{I}.json', 'w'), ensure_ascii=False, indent=0); print('duración', D)
