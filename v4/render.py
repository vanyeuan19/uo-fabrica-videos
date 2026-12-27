"""Fabrica de clips v4 de UltraOfertas: arma el MP4 de un trabajo que subio el sitio.

Uso: python v4/render.py <trabajo>
Lee trabajos/<trabajo>/datos.json, las voces (voz_N.wav) y las fotos (img_N.jpg) que subio el sitio
(snippet UO-FABRICA), y deja salida/<trabajo>.mp4. La voz la genera el sitio (Gemini TTS, Puck/Kore);
aqui solo se compone: musica y efectos de sonido generados por codigo (sin licencias).
"""
import json, os, subprocess, sys, wave
import numpy as np

RAIZ = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
V4 = os.path.join(RAIZ, 'v4')
SR = 44100
GAP = 0.25


def leer_wav(path):
    tmp = path + '.44k.wav'
    subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', path, '-ar', str(SR), '-ac', '1', tmp], check=True)
    with wave.open(tmp) as w:
        a = np.frombuffer(w.readframes(w.getnframes()), dtype=np.int16).astype(np.float32) / 32768
    os.remove(tmp)
    return recortar(a)  # recorta silencios al principio y al final (Gemini deja colas)


def recortar(a):
    idx = np.where(np.abs(a) > 0.02)[0]
    if len(idx):
        a = a[max(0, idx[0] - int(0.05 * SR)): idx[-1] + int(0.12 * SR)]
    return a


def dividir(a, segs):
    """Corta un solo audio (todo el guion) en tantos trozos como segmentos, en los silencios mas largos."""
    n = len(segs)
    fr = int(0.02 * SR)
    rms = np.array([np.sqrt(np.mean(a[i:i + fr] ** 2)) for i in range(0, len(a) - fr, fr)])
    silencio = rms < max(0.008, np.percentile(rms, 20) * 1.5)
    huecos = []  # (duracion, centro en muestras)
    i = 0
    while i < len(silencio):
        if silencio[i]:
            j = i
            while j < len(silencio) and silencio[j]:
                j += 1
            if (j - i) * 0.02 >= 0.28 and i > 0 and j < len(silencio):
                huecos.append(((j - i), ((i + j) // 2) * fr))
            i = j
        else:
            i += 1
    if len(huecos) >= n - 1:
        # 27 dic 2026: antes se tomaban las n-1 pausas mas largas y una pausa larga dentro de una frase descuadraba las
        # escenas (31455: la voz del precio salia con la escena del cierre). Ahora se elige la combinacion de pausas en la
        # que cada trozo dura lo que pide su texto; la pausa larga solo desempata.
        H = sorted(((c, d) for d, c in huecos)); L = [max(1, len(s['voz'])) for s in segs]
        P = [0] + [c for c, _ in H] + [len(a)]; k = len(a) / sum(L); dm = max(d for _, d in H)
        inf = float('inf'); M = [[inf] * len(P) for _ in range(n + 1)]; V = [[0] * len(P) for _ in range(n + 1)]; M[0][0] = 0
        for i in range(1, n + 1):
            for j in (range(1, len(P) - 1) if i < n else [len(P) - 1]):
                pausa = 0.10 * (1 - H[j - 1][1] / dm) if j < len(P) - 1 else 0
                for q in range(j):
                    if M[i - 1][q] < inf:
                        x = M[i - 1][q] + np.log((P[j] - P[q]) / (L[i - 1] * k)) ** 2 + pausa
                        if x < M[i][j]: M[i][j] = x; V[i][j] = q
        j = len(P) - 1; cortes = []
        for i in range(n, 1, -1): j = V[i][j]; cortes.append(P[j])
        cortes = sorted(cortes)
    else:  # respaldo: reparto por longitud del texto
        pesos = np.array([max(1, len(s['voz'])) for s in segs], dtype=float)
        acum = np.cumsum(pesos)[:-1] / pesos.sum()
        cortes = [int(x * len(a)) for x in acum]
        print('aviso: pocos silencios, reparto por texto', len(huecos))
    trozos, ini = [], 0
    for c in cortes + [len(a)]:
        trozos.append(recortar(a[ini:c])); ini = c
    return trozos


def voz_edge(texto, voz, out):
    subprocess.run(['edge-tts', '--voice', voz, '--rate=+8%', '--text', texto, '--write-media', out], check=True)


def musica(dur):
    n = int(dur * SR); t = np.arange(n) / SR; m = np.zeros(n, np.float32)
    beat = 60 / 116
    acordes = [[220.0, 277.18, 329.63], [196.0, 246.94, 293.66], [174.61, 220.0, 261.63], [196.0, 246.94, 329.63]]
    rng = np.random.default_rng(3)
    for b in range(int(dur / beat) + 1):
        t0 = b * beat; i0 = int(t0 * SR)
        L = int(0.25 * SR); tt = np.arange(L) / SR
        k = np.sin(2 * np.pi * (55 + 90 * np.exp(-tt * 30)) * tt) * np.exp(-tt * 9) * 0.9
        seg = m[i0:i0 + L]; seg += k[:len(seg)]
        i1 = int((t0 + beat / 2) * SR); L2 = int(0.06 * SR)
        h = rng.uniform(-1, 1, L2) * np.exp(-np.arange(L2) / SR * 60) * 0.18
        seg = m[i1:i1 + L2]; seg += h[:len(seg)]
    for c in range(int(dur / (4 * beat)) + 1):
        a = acordes[c % 4]; i0 = int(c * 4 * beat * SR); L = int(4 * beat * SR)
        tt = np.arange(L) / SR; env = np.minimum(1, tt / 0.3) * np.minimum(1, (4 * beat - tt) / 0.3)
        p = sum(np.sin(2 * np.pi * f * tt) + 0.3 * np.sin(4 * np.pi * f * tt) for f in a) * env * 0.07
        seg = m[i0:i0 + L]; seg += p[:len(seg)]
    fade = np.minimum(1, np.minimum(t / 0.5, (dur - t) / 1.5))
    return m * fade


def sfx(tipo):
    r = np.random.default_rng(7)
    if tipo == 'whoosh':
        L = int(0.45 * SR); tt = np.arange(L) / SR; n = r.uniform(-1, 1, L)
        n = np.convolve(n, np.ones(40) / 40, 'same') * 6
        return (n * np.sin(np.pi * tt / tt[-1]) ** 2 * 0.35).astype(np.float32)
    if tipo == 'pop':
        L = int(0.12 * SR); tt = np.arange(L) / SR
        return (np.sin(2 * np.pi * (900 - 2500 * tt) * tt) * np.exp(-tt * 35) * 0.5).astype(np.float32)
    if tipo == 'ding':
        L = int(1.2 * SR); tt = np.arange(L) / SR
        b = sum(a * np.sin(2 * np.pi * f * tt) for f, a in [(1318.5, .5), (2637, .25), (1975.5, .2), (3951, .08)])
        return ((b * np.exp(-tt * 3.2) + r.uniform(-1, 1, L) * np.exp(-tt * 60) * 0.3) * 0.45).astype(np.float32)
    if tipo == 'riser':
        L = int(1.4 * SR); tt = np.arange(L) / SR; x = tt / tt[-1]
        f = 200 + 1400 * x ** 2
        return (np.sin(2 * np.pi * np.cumsum(f) / SR) * x ** 2 * 0.22 + r.uniform(-1, 1, L) * x ** 3 * 0.08).astype(np.float32)
    return np.zeros(1, np.float32)


def palabras(sub, t0, du):
    ws = sub.split()
    pesos = [len(''.join(ch for ch in w if ch.isalnum())) + 2 for w in ws]
    tot = max(1, sum(pesos)); acc = 0; out = []
    for w, p in zip(ws, pesos):
        out.append({'w': w, 't': round(t0 + du * acc / tot, 3)}); acc += p
    return out


def construir(trab):
    base = os.path.join(RAIZ, 'trabajos', trab)
    c = json.load(open(os.path.join(base, 'datos.json'), encoding='utf-8'))
    rel = os.path.relpath(base, V4).replace(os.sep, '/')
    # voces: un solo audio de Gemini (audio_unico), voces de Microsoft (tts=edge) o un audio por segmento
    if c.get('audio_unico'):
        audios = dividir(leer_wav(os.path.join(base, c['audio_unico'])), c['segs'])
    elif c.get('tts') == 'edge':
        audios = []
        for i, s in enumerate(c['segs']):
            mp3 = os.path.join(base, 'edge_%d.mp3' % i)
            voz_edge(s['voz'], c.get('voz_edge', 'es-MX-JorgeNeural'), mp3)
            audios.append(leer_wav(mp3))
    else:
        audios = [leer_wav(os.path.join(base, s['audio'])) for s in c['segs']]
    t = 0.35; voces = []
    for i, s in enumerate(c['segs']):
        if s.get('img'):
            s['img'] = rel + '/' + s['img']
        a = audios[i]
        du = len(a) / SR
        if s['tipo'] == 'precio': du = max(du, 5.6)
        if s['tipo'] == 'specs': du = max(du, 4.5)
        s['t0'] = round(t, 3); s['t1'] = round(t + du, 3)
        s['palabras'] = palabras(s['sub'], t, len(a) / SR)
        if s['tipo'] == 'specs': s['ks'] = [round(t + du * k / 3, 3) for k in range(3)]
        voces.append((t, a))
        t += du + GAP
    c['total'] = round(t + 0.6, 3)
    n = int(c['total'] * SR); mix = np.zeros(n, np.float32)
    for t0, a in voces:
        i0 = int(t0 * SR); mix[i0:i0 + len(a)] += a[:max(0, n - i0)]
    ev = []
    for i, s in enumerate(c['segs']):
        if i > 0: ev.append((s['t0'] - 0.18, 'whoosh'))
        if s['tipo'] == 'gancho': ev.append((s['t0'] + 0.9, 'pop'))
        if s['tipo'] == 'specs': ev += [(k, 'pop') for k in s['ks']]
        if s['tipo'] == 'ideal': ev += [(s['t0'] + 0.5 + k * 0.45, 'pop') for k in range(len(s.get('chips', [])))]
        if s['tipo'] == 'precio': ev += [(s['t0'] + 2.1, 'riser'), (s['t0'] + 3.5, 'ding')]
    for t0, tipo in ev:
        a = sfx(tipo); i0 = max(0, int(t0 * SR)); mix[i0:i0 + len(a)] += a[:max(0, n - i0)]
    mus = musica(c['total'])
    voz_on = np.convolve(np.abs(mix) > 0.02, np.ones(int(0.3 * SR)) / int(0.3 * SR), 'same')
    mix += mus * (0.55 - 0.35 * np.minimum(1, voz_on * 3))
    mix = mix / max(1e-6, np.abs(mix).max()) * 0.92
    os.makedirs(os.path.join(RAIZ, 'salida'), exist_ok=True)
    audio = os.path.join(RAIZ, 'salida', trab + '_audio.wav')
    with wave.open(audio, 'w') as w:
        w.setnchannels(1); w.setsampwidth(2); w.setframerate(SR); w.writeframes((mix * 32767).astype(np.int16).tobytes())
    return c, audio


# 23nov2026: los primeros ~0,5 s del clip salian en negro y las redes usan ese cuadro de portada.
# Hasta ARRANQUE segundos se repite el cuadro de ese instante (ya se ve el producto); el audio no cambia.
ARRANQUE = float(os.environ.get('ARRANQUE', '0.6'))


def render(trab, c, audio):
    from playwright.sync_api import sync_playwright
    F = 30; N = int(c['total'] * F)
    out = os.path.join(RAIZ, 'salida', trab + '.mp4')
    with sync_playwright() as p:
        b = p.chromium.launch(); pg = b.new_page(viewport={'width': 1080, 'height': 1920})
        pg.goto('file://' + os.path.join(V4, 'clip.html'))
        pg.evaluate('d=>{montar(d)}', c)
        pg.wait_for_function('[...document.images].every(i=>i.complete)', timeout=60000)
        pg.evaluate('document.fonts.ready'); pg.evaluate('prep()')
        ff = subprocess.Popen(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'image2pipe', '-framerate', str(F), '-c:v', 'mjpeg', '-i', '-',
                               '-i', audio, '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '23', '-pix_fmt', 'yuv420p',
                               '-c:a', 'aac', '-b:a', '160k', '-shortest', '-movflags', '+faststart', out], stdin=subprocess.PIPE)
        for i in range(N):
            pg.evaluate('t=>setT(t)', max(i / F, ARRANQUE))  # 23nov: sin cuadros negros al inicio
            ff.stdin.write(pg.screenshot(type='jpeg', quality=88))
        ff.stdin.close(); ff.wait(); b.close()
    os.remove(audio)
    return out


if __name__ == '__main__':
    trab = sys.argv[1]
    c, audio = construir(trab)
    print('duracion', c['total'])
    print('listo', render(trab, c, audio))
