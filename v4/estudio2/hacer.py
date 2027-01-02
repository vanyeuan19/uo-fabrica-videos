"""Estudio de videos, versión 2 (2 ene 2027). Código propio. NADA se publica aquí: el video cae en la Sala y en /estudio/ por autorizar.
  hacer.py <id> voces     graba las frases que falten con el banco propio (Qwen3-TTS) en estudio/voces/<voz>-<huella>.mp3
  hacer.py <id> tomas     baja las fotos reales que use el proyecto (solo dominios conocidos)
  hacer.py <id> video     dibuja cada cuadro con motor.js (el mismo del editor), hace la música y los efectos, revisa y lo da de alta
  hacer.py <id> sala      vuelve a apuntarlo en sala/cola.json"""
import sys, os, re, json, subprocess, glob, hashlib, base64, shutil, time, urllib.request, urllib.parse
A = os.path.dirname(os.path.abspath(__file__)); RZ = os.path.dirname(os.path.dirname(A)); I = sys.argv[1]; Q = sys.argv[2]
assert re.fullmatch(r'e[0-9]{1,5}', I), 'id no válido'
B = f'{RZ}/estudio/{I}'; TM = f'/tmp/e2-{I}'; os.makedirs(TM, exist_ok=True); VD = f'{RZ}/estudio/voces'; os.makedirs(VD, exist_ok=True)
J = json.load(open(B + '/pedido.json', encoding='utf-8')); P = J['p']; F = 30
CIERRE = 'Únete gratis, en ultraofertas punto eme equis, diagonal canales.'
DOM = r'(^|\.)(wikimedia\.org|nasa\.gov|staticflickr\.com|rawpixel\.com|stocksnap\.io)$'
def frases():
    L = [(e.get('vz') or J['voz'], re.sub(r'\s+', ' ', e.get('voz') or '').strip()) for e in P['esc']]
    if P.get('cierre', 1): L.append((J['voz'], CIERRE))
    return [(v, t, f"{VD}/{v}-{hashlib.md5((v + '|' + t).encode()).hexdigest()[:12]}.mp3") for v, t in L]


def voces():
    L = [x for x in frases() if x[1] and not os.path.exists(x[2])]; print('faltan', len(L), flush=True)
    if not L: return
    sys.path.insert(0, RZ + '/v4'); import voz_libre as V, soundfile as sf
    import gc; vet = open(V.BANCO + '/no.txt').read().split(); mo = an = None; L.sort(key=lambda x: x[0])
    for n, t, f in L:
        if os.path.exists(f): continue
        assert re.fullmatch(r'[a-z0-9]{2,20}', n) and n not in vet, 'voz vetada'
        print(n, '|', t, flush=True); 
        if n != an: mo = None; gc.collect(); mo = V.Voz(n); an = n  # una voz en memoria a la vez
        r = mo.dice(t)
        if not r: raise SystemExit('VOZ: una frase no salió bien: ' + t)
        w = f'{TM}/v.wav'; sf.write(w, V.nivel(r[0]), r[1], subtype='PCM_16'); subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', w, '-ac', '1', '-ar', '44100', '-b:a', '112k', f], check=True)


def tomas():
    for i, e in enumerate(P['esc']):
        u = (e.get('toma') or {}).get('url', '')
        if not u: continue
        h = urllib.parse.urlparse(u); assert h.scheme == 'https' and re.search(DOM, h.hostname or ''), 'dominio no permitido'
        q = urllib.request.Request(u, headers={'User-Agent': 'UltraOfertasEstudio/2.0 (https://ultraofertas.mx; info@ultraofertas.mx)'})
        for v in range(4):
            try:
                with urllib.request.urlopen(q, timeout=90) as r, open(f'{TM}/t{i}.bin', 'wb') as o: shutil.copyfileobj(r, o, 1 << 20)
                break
            except Exception as x: print('toma', i, x); time.sleep(6 * (v + 1))
        else: raise SystemExit('TOMA: no se pudo bajar la foto de la escena %d' % (i + 1))
        subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', f'{TM}/t{i}.bin', '-frames:v', '1', '-vf', "scale='min(2400,iw)':-2", '-q:v', '3', f'{TM}/t{i}.jpg'], check=True)


def abre(pw):
    ch = glob.glob('/opt/pw-browsers/chromium-*/chrome-linux*/chrome'); b = pw.chromium.launch(executable_path=ch[0] if ch else None, args=['--allow-file-access-from-files'])
    g = b.new_page(viewport=dict(width=1080, height=1920)); er = []; g.on('pageerror', lambda e: er.append(str(e))); g.goto('file://' + A + '/hoja.html')
    dv, au = {}, {}
    for i, (v, t, f) in enumerate(frases()):
        if t and os.path.exists(f):
            au[str(i)] = base64.b64encode(open(f, 'rb').read()).decode(); dv[str(i)] = float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', f], capture_output=True, text=True, check=True).stdout)
    lo = {e['toma']['url']: f'file://{TM}/t{i}.jpg' for i, e in enumerate(P['esc']) if (e.get('toma') or {}).get('url')}
    D = g.evaluate('([p,o])=>pon(p,o)', [P, {'durVoz': dv, 'local': lo or None}]); assert not er, er; return b, g, D, au, er


def hoja():
    from playwright.sync_api import sync_playwright
    with sync_playwright() as pw:
        b, g, D, au, er = abre(pw); T = g.evaluate('M.T.map(s=>[s.a,s.d])'); n = 0
        for a, d in T:
            for k in (.25, .55, .9): g.evaluate(f'M.dibuja({a + d * k})'); g.screenshot(path=f'{TM}/h{n:02d}.jpg', type='jpeg', quality=80); n += 1
        b.close(); assert not er, er
    subprocess.run(['ffmpeg', '-v', 'error', '-y', '-i', f'{TM}/h%02d.jpg', '-vf', f'scale=230:-1,tile=9x{-(-n // 9)}:padding=6', '-frames:v', '1', f'/tmp/e2-{I}.jpg'], check=True); print('hoja', round(D, 1), 's')


def video():
    from playwright.sync_api import sync_playwright
    for v, t, f in frases(): assert not t or os.path.exists(f), 'VOZ: falta una frase'
    out = f'{RZ}/salida-3d/{I}.mp4'; os.makedirs(os.path.dirname(out), exist_ok=True); w = f'{TM}/m.wav'
    with sync_playwright() as pw:
        b, g, D, au, er = abre(pw); open(w, 'wb').write(base64.b64decode(g.evaluate('([p,u])=>audio(p,M.T,u)', [P, au])))
        X = subprocess.Popen(['ffmpeg', '-y', '-v', 'error', '-f', 'image2pipe', '-c:v', 'mjpeg', '-r', str(F), '-i', '-', '-i', w, '-c:v', 'libx264', '-preset', 'medium', '-crf', '20', '-maxrate', '2700k', '-bufsize', '5400k', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '160k', '-shortest', '-movflags', '+faststart', out + '.t.mp4'], stdin=subprocess.PIPE)
        for i in range(int(D * F)): g.evaluate(f'M.dibuja({i / F})'); X.stdin.write(g.screenshot(type='jpeg', quality=93))
        X.stdin.close(); assert X.wait() == 0; T = g.evaluate('M.T.map(s=>[s.a,s.d])'); b.close(); assert not er, er
    os.replace(out + '.t.mp4', out); print(subprocess.run([sys.executable, RZ + '/v4/final.py', out, out, 'sintarjeta'], capture_output=True, text=True).stdout)
    z = json.loads(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'stream=codec_type:format=duration,size', '-of', 'json', out], capture_output=True, text=True, check=True).stdout)
    du = float(z['format']['duration']); assert abs(du - D) < .7 and {'video', 'audio'} <= {x['codec_type'] for x in z['streams']}, 'REVISIÓN: el video no quedó completo'
    assert subprocess.run(['ffmpeg', '-v', 'info', '-i', out, '-vf', 'blackdetect=d=0.5:pix_th=0.03', '-an', '-f', 'null', '-'], capture_output=True, text=True).stderr.count('black_start') == 0, 'REVISIÓN: hay partes en negro'
    os.makedirs(f'{RZ}/sala/p', exist_ok=True); t = T[0][0] + T[0][1] * .6; subprocess.run(['ffmpeg', '-v', 'error', '-y', '-ss', str(t), '-i', out, '-frames:v', '1', '-q:v', '4', f'{RZ}/sala/p/{I}.jpg'], check=True)
    json.dump({'id': I, 'v': int(J.get('v', 1)), 'seg': round(du), 'mb': round(int(z['format']['size']) / 1e6, 1), 'voz': J['voz'], 'estilo': P['estilo'].get('k', 'tinta')}, open(B + '/listo.json', 'w')); sala()


def sala():
    c = json.load(open(RZ + '/sala/cola.json', encoding='utf-8')); k = P['estilo'].get('k', 'tinta'); e = 'estudio-' + k; l = json.load(open(B + '/listo.json'))
    N = {'tinta': 'Historieta', 'brillo': 'Volumen', 'recorte': 'Recorte', 'garabato': 'Garabato', 'neon': 'Neón', 'cartel': 'Cartel', 'pixel': 'Pixel', 'sombras': 'Sombras'}
    c['estilos'].setdefault(e, {'n': 'Estudio: ' + N.get(k, k), 'd': 'Videos hechos con tu idea en el Estudio de videos.'})
    c['videos'] = [v for v in c['videos'] if v['id'] != I] + [{'id': I, 'titulo': J['titulo'], 'estilo': e, 'estado': 'Hecho en el Estudio, sin publicar', 'seg': l['seg'], 'ancho': 0, 'mp4': f'repo:salida-3d/{I}.mp4', 'img': f'sala/p/{I}.jpg', 'v': int(J.get('v', 1))}]
    open(RZ + '/sala/cola.json', 'w', encoding='utf-8').write(json.dumps(c, ensure_ascii=False, indent=1))


{'voces': voces, 'tomas': tomas, 'hoja': hoja, 'video': video, 'sala': sala}[Q]()
