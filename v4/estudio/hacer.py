"""Estudio de videos de UltraOfertas (31 dic 2026, idea de Sergio: «nuestra propia plataforma»). Código propio.
El sitio (snippet UO-ESTUDIO-VIDEO) sube estudio/<id>/pedido.json y lanza estudio.yml. NADA se publica: el video cae en la Sala.
  hacer.py <id> voces     voz propia del banco (Qwen3-TTS), una sola voz en todo el video; si una frase no sale bien, para
  hacer.py <id> tomas     baja y prepara las fotos y videos (solo dominios conocidos)
  hacer.py <id> hoja      muestra de cuadros en /tmp/est-<id>.jpg (sirve sin voces)
  hacer.py <id> video     salida-3d/<id>.mp4, sala/p/<id>.jpg, revisión en estudio/<id>/listo.json y alta en sala/cola.json"""
import sys, os, re, json, subprocess, glob, wave, math, shutil, urllib.request, urllib.parse
A = os.path.dirname(os.path.abspath(__file__)); RZ = os.path.dirname(os.path.dirname(A)); I = sys.argv[1]; Q = sys.argv[2]
assert re.fullmatch(r'e[0-9]{1,5}', I), 'id no válido'
B = f'{RZ}/estudio/{I}'; TM = f'/tmp/est-{I}'; os.makedirs(TM, exist_ok=True)
P = json.load(open(B + '/pedido.json', encoding='utf-8')); S = P['segs']; F = 30
CIERRE = 'Y si te gustó, únete gratis a nuestros canales, en ultraofertas punto eme equis, diagonal canales.'
S.append({'voz': CIERRE, 'grande': '', 'cifra': ''})
DOM = r'(^|\.)(wikimedia\.org|nasa\.gov|staticflickr\.com|rawpixel\.com|stocksnap\.io|cdn\.stocksnap\.io|openverse\.org|smugmug\.com|clevelandart\.org|si\.edu|metmuseum\.org|ultraofertas\.mx)$'


def voces():
    sys.path.insert(0, RZ + '/v4'); import voz_libre as V, soundfile as sf
    vet = V.BANCO + '/no.txt'; nom = P['voz']; assert nom not in open(vet).read().split(), 'voz vetada'
    v = V.Voz(nom)
    for i, s in enumerate(S):
        print(i, s['voz'], flush=True); r = v.dice(s['voz'])
        if not r: raise SystemExit('VOZ: la frase %d no salió bien: %s' % (i + 1, s['voz']))
        sf.write(f'{TM}/v{i}.wav', V.nivel(r[0]), r[1], subtype='PCM_16')


def tomas():
    for i, s in enumerate(S):
        t = s.get('toma') or {}; u = t.get('url', '')
        if not u: continue
        h = urllib.parse.urlparse(u); assert h.scheme == 'https' and re.search(DOM, h.hostname or ''), 'dominio no permitido: ' + str(h.hostname)
        f = f'{TM}/t{i}.bin'; q = urllib.request.Request(u, headers={'User-Agent': 'UltraOfertasEstudio/1.0 (https://ultraofertas.mx; info@ultraofertas.mx)'})
        for v in range(4):
            try:
                with urllib.request.urlopen(q, timeout=90) as r, open(f, 'wb') as o: shutil.copyfileobj(r, o, 1 << 20)
                break
            except Exception as e:
                print('toma', i, 'intento', v, e); import time; time.sleep(6 * (v + 1))
        else: raise SystemExit('TOMA: no se pudo bajar la imagen de la escena %d' % (i + 1))
        if t.get('tipo') == 'video':
            d = f'{TM}/c{i}'; os.makedirs(d, exist_ok=True)
            subprocess.run(['ffmpeg', '-v', 'error', '-y', '-stream_loop', '-1', '-ss', '1', '-i', f, '-t', '14', '-an', '-vf', 'fps=30,scale=1080:1920:force_original_aspect_ratio=increase,crop=1080:1920', '-q:v', '4', d + '/%04d.jpg'], check=True)
        else:
            subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', f, '-frames:v', '1', '-vf', "scale='min(2600,iw)':-2", '-q:v', '3', f'{TM}/i{i}.jpg'], check=True)


def tiempos(vacio=False):
    import numpy as np
    sys.path[:0] = [RZ + '/v4', RZ + '/v4/recortes']
    t = 0.; vz = []
    for i, s in enumerate(S):
        p = f'{TM}/v{i}.wav'
        if os.path.exists(p):
            x = np.frombuffer(subprocess.run(['ffmpeg', '-v', 'error', '-i', p, '-f', 'f32le', '-ac', '1', '-ar', '44100', '-'], capture_output=True, check=True).stdout, np.float32)
        else:
            assert vacio, 'falta la voz %d' % i; x = np.zeros(int(44100 * max(1.4, len(s['voz']) * .064)), np.float32)
        du = len(x) / 44100; a = t + .12; s['t0'] = round(t, 3); s['t1'] = round(a + du + (.9 if i == len(S) - 1 else .16), 3); t = s['t1']; vz.append((a, x))
        g, G = [], []
        for w in re.sub(r'\s+', ' ', s['voz']).split(' '):
            g.append(w)
            if len(' '.join(g)) >= 17 or w[-1] in '.,:;?!…': G.append(' '.join(g)); g = []
        if g: G.append(' '.join(g))
        to = sum(len(z) + 1 for z in G); c = a; s['sub'] = []
        for z in G: e = c + du * (len(z) + 1) / to; s['sub'].append([round(c, 3), round(e, 3), z.strip('.,:; ')]); c = e
        if os.path.exists(f'{TM}/i{i}.jpg'): s['img'] = f'file://{TM}/i{i}.jpg'
        n = len(glob.glob(f'{TM}/c{i}/*.jpg'))
        if n: s['cuadros'] = n; s['dir'] = f'file://{TM}/c{i}/'
        s['credito'] = (s.get('toma') or {}).get('credito', '')
    if P.get('fuente'): S[-1]['credito'] = 'Datos: ' + P['fuente']
    return t, vz


def pagina(pw):
    ch = glob.glob('/opt/pw-browsers/chromium-*/chrome-linux*/chrome'); b = pw.chromium.launch(executable_path=ch[0] if ch else None, args=['--allow-file-access-from-files'])
    g = b.new_page(viewport=dict(width=1080, height=1920)); g.goto('file://' + A + '/escena.html'); g.evaluate('p=>pon(p)', {'formato': P['formato'], 'segs': S}); return b, g


def hoja():
    from playwright.sync_api import sync_playwright
    D, _ = tiempos(True)
    with sync_playwright() as pw:
        b, g = pagina(pw); ts = [0.] + [s['t0'] + (s['t1'] - s['t0']) * k for s in S for k in (.3, .8)]
        for i, t in enumerate(ts): g.evaluate(f'dibuja({t})'); g.screenshot(path=f'{TM}/h{i:02d}.jpg', type='jpeg', quality=80)
        b.close()
    subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', f'{TM}/h%02d.jpg', '-vf', f'scale=270:-1,tile=7x{math.ceil(len(ts) / 7)}:padding=6', '-frames:v', '1', f'/tmp/est-{I}.jpg'], check=True); print('hoja', round(D, 1), 's')


def video():
    import numpy as np
    from playwright.sync_api import sync_playwright
    D, vz = tiempos(); from recortes import musica, sfx, SR
    N = int(D * SR); vo = np.zeros(N, np.float32)
    def put(z, x, a, q=1.): i = int(max(0, a) * SR); x = x[:max(0, N - i)]; z[i:i + len(x)] += x * q
    for a, x in vz: r = np.sqrt(np.mean(x[np.abs(x) > .02] ** 2)); put(vo, np.tanh(x * (.34 / r) * 1.15) * .9, a)
    m = musica(D)[:N] * .24; m = np.pad(m, (0, N - len(m))); env = np.convolve(np.abs(vo[::50]), np.ones(180) / 180, 'same')
    du = np.pad(1 - .55 * np.clip(np.repeat(env, 50)[:N] / .03, 0, 1), (0, max(0, N - len(env) * 50)), mode='edge')[:N]; mz = m * du + vo * .95
    for s in S[1:]: put(mz, sfx('whoosh'), s['t0'] - .05, .35)
    w = f'{TM}/m.wav'
    with wave.open(w, 'wb') as o: o.setnchannels(1); o.setsampwidth(2); o.setframerate(SR); o.writeframes((np.clip(np.tanh(mz * 1.05), -1, 1) * 32000).astype(np.int16).tobytes())
    out = f'{RZ}/salida-3d/{I}.mp4'; os.makedirs(os.path.dirname(out), exist_ok=True)
    with sync_playwright() as pw:
        b, g = pagina(pw)
        X = subprocess.Popen(['ffmpeg', '-y', '-v', 'error', '-f', 'image2pipe', '-c:v', 'mjpeg', '-r', str(F), '-i', '-', '-i', w, '-c:v', 'libx264', '-preset', 'medium', '-crf', '21', '-maxrate', '2600k', '-bufsize', '5200k', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '160k', '-shortest', '-movflags', '+faststart', out + '.t.mp4'], stdin=subprocess.PIPE)
        for i in range(int(D * F)): g.evaluate(f'dibuja({i / F})'); X.stdin.write(g.screenshot(type='jpeg', quality=92))
        X.stdin.close(); assert X.wait() == 0; b.close()
    os.replace(out + '.t.mp4', out); print(subprocess.run([sys.executable, RZ + '/v4/final.py', out, out, 'sintarjeta'], capture_output=True, text=True).stdout)
    z = json.loads(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'stream=codec_type,width,height:format=duration,size', '-of', 'json', out], capture_output=True, text=True, check=True).stdout)
    dur = float(z['format']['duration']); assert abs(dur - D) < .7 and {'video', 'audio'} <= {x['codec_type'] for x in z['streams']}, 'REVISIÓN: el video no quedó completo'
    n = subprocess.run(['ffmpeg', '-v', 'info', '-i', out, '-vf', 'blackdetect=d=0.4:pix_th=0.05', '-an', '-f', 'null', '-'], capture_output=True, text=True).stderr.count('black_start'); assert not n, 'REVISIÓN: hay partes en negro'
    os.makedirs(f'{RZ}/sala/p', exist_ok=True); subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', out, '-frames:v', '1', '-vf', 'scale=540:-2', '-q:v', '4', f'{RZ}/sala/p/{I}.jpg'], check=True)
    json.dump({'id': I, 'seg': round(dur), 'mb': round(int(z['format']['size']) / 1e6, 1), 'voz': P['voz'], 'formato': P['formato']}, open(B + '/listo.json', 'w'))
    sala()


def sala():
    c = json.load(open(RZ + '/sala/cola.json', encoding='utf-8')); e = 'estudio-' + P['formato']; l = json.load(open(B + '/listo.json'))
    c['estilos'].setdefault(e, {'n': 'Estudio: tomas reales' if P['formato'] == 'tomas' else 'Estudio: cartel que cambia', 'd': 'Videos hechos con tu idea en el Estudio de videos.'})
    c['videos'] = [v for v in c['videos'] if v['id'] != I] + [{'id': I, 'titulo': P['titulo'], 'estilo': e, 'estado': 'Hecho en el Estudio, sin publicar', 'seg': l['seg'], 'ancho': 0, 'mp4': f'repo:salida-3d/{I}.mp4', 'img': f'sala/p/{I}.jpg', 'v': int(P.get('v', 1))}]
    open(RZ + '/sala/cola.json', 'w', encoding='utf-8').write(json.dumps(c, ensure_ascii=False, indent=1))


{'voces': voces, 'tomas': tomas, 'hoja': hoja, 'video': video, 'sala': sala}[Q]()
