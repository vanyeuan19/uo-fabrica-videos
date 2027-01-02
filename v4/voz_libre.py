"""Voz natural propia, sin cupos ni pagos (Qwen3-TTS, modelo abierto Apache 2.0). 24 dic 2026.

Sergio: «todas las voces tienen que salir de forma natural». Gemini sigue siendo la primera opcion; cuando no da voz,
antes entraba Microsoft (Jorge/Dalia, robotica). Ahora entra esta, con la voz de historias3d/voces/_banco/.

  python v4/voz_libre.py reel <trabajo>       si datos.json dice tts=edge, hace una voz por segmento (libre_<n>.wav)
  python v4/voz_libre.py historia <id>        historias 3D: deja historias3d/voces/<id>.wav

Todo o nada: datos.json solo cambia cuando TODOS los segmentos pasan la revision (se entienden y llevan buen ritmo).
Si algo falla no se toca nada y sigue Microsoft como hasta hoy: nunca dos voces en un video y nunca se queda sin video.
"""
import difflib, json, os, re, sys, time, unicodedata
import numpy as np

RAIZ = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
BANCO = os.path.join(RAIZ, 'historias3d', 'voces', '_banco')
sys.path.insert(0, BANCO)


def cual(texto, clave):
    """La voz del banco que mejor le queda al tema (28 dic 2026). Si algo falla, la narradora."""
    try:
        from elige import elige
        v = elige(texto, clave)
        json.load(open(os.path.join(BANCO, 'banco.json'), encoding='utf-8'))[v]
    except Exception as e:
        print('sin elegir voz:', e); v = 'narradora'
    print('voz elegida:', v, flush=True)
    return v

LIMITE = int(os.environ.get('VOZ_LIMITE_S', '3600'))   # si no acaba en este tiempo, sigue Microsoft
T0 = time.time()


def nz(s):
    s = re.sub(r'ultra\s?ofertas?\s*(\.|punto)\s*(mx|m\.?x\.?|eme\s?equis)', ' ultraofertas punto eme equis ', s, flags=re.I)  # 2 ene: el oído escribe «ultraoferta.mx»
    s = unicodedata.normalize('NFD', s.lower()).encode('ascii', 'ignore').decode()
    return re.sub(r'[^a-z0-9 ]', ' ', s).split()


def parecido(a, b):
    # Whisper escribe los numeros en cifras: se pasan a letra para comparar tambien los precios
    from num2words import num2words
    def f(t):
        t = re.sub(r'(?<=\d)[.,](?=\d{3}(?!\d))', '', t)
        t = re.sub(r'\d+', lambda m: ' ' + num2words(int(m.group()), lang='es') + ' ', t)
        return ''.join(nz(t))
    return difflib.SequenceMatcher(None, f(a), f(b)).ratio()


def limpia(w, sr):
    e = np.convolve(np.abs(w), np.ones(int(sr * .02)) / int(sr * .02), 'same')
    i = np.where(e > max(.006, e.max() * .02))[0]
    return w[max(0, i[0] - int(.05 * sr)):i[-1] + int(.12 * sr)] if len(i) else w


def viva(w, sr):
    import parselmouth as pm
    f = pm.Sound(w.astype(np.float64), sr).to_pitch_ac(0.01, 60, pitch_ceiling=600).selected_array['frequency']
    f = f[f > 0]
    if len(f) < 12:
        return 0.
    x = 12 * np.log2(f / np.median(f)); x = x[np.abs(x) < 14]
    return float(np.std(x))


class Voz:
    def __init__(self, nombre):
        import torch, soundfile as sf
        from qwen_tts import Qwen3TTSModel
        from faster_whisper import WhisperModel
        torch.set_num_threads(os.cpu_count()); self.torch = torch
        info = json.load(open(os.path.join(BANCO, 'banco.json'), encoding='utf-8'))
        w, sr = sf.read(os.path.join(BANCO, nombre + '.wav'))
        self.m = Qwen3TTSModel.from_pretrained('Qwen/Qwen3-TTS-12Hz-1.7B-Base', device_map='cpu', dtype=torch.float32)
        self.p = self.m.create_voice_clone_prompt(ref_audio=(w, sr), ref_text=info[nombre]['muestra'])
        self.w = WhisperModel('small', device='cpu', compute_type='int8')
        print('modelos listos en %d s' % (time.time() - T0), flush=True)

    def dice(self, texto):
        """hasta 4 tomas; se queda con la primera buena y viva, o con la mejor de las que se entienden. None si ninguna."""
        import librosa
        n = max(1, len(nz(texto))); buenas = []
        for s in range(4):
            if time.time() - T0 > LIMITE:
                break
            self.torch.manual_seed(20 + s)
            x, sr = self.m.generate_voice_clone(text=texto, language='Spanish', voice_clone_prompt=self.p)
            x = limpia(np.asarray(x[0], np.float32), sr); d = len(x) / sr
            h = ' '.join(z.text for z in self.w.transcribe(librosa.resample(x, orig_sr=sr, target_sr=16000), language='es', beam_size=2)[0])
            a = parecido(texto, h); r = n / max(d, .1); v = viva(x, sr); ok = a >= .86 and 1.2 <= r <= 4.4
            print('  toma %d: parecido %.2f, %.1f palabras/s, viva %.1f, %.1f s%s | %s' % (s, a, r, v, d, '' if ok else ' NO', h.strip()[:120]), flush=True)
            if ok:
                buenas.append((min(v, 5) + 25 * (a - 1), x, sr))
                if (v >= 3.6 and a >= .97) or len(buenas) >= 2:
                    break
        return max(buenas, key=lambda z: z[0])[1:] if buenas else None


def nivel(x):
    r = np.sqrt(np.mean(x[np.abs(x) > .01] ** 2)) if np.any(np.abs(x) > .01) else 0
    return np.clip(x * (.11 / r), -.97, .97) if r else x


def reel(trab):
    import soundfile as sf
    base = os.path.join(RAIZ, 'trabajos', trab); ruta = os.path.join(base, 'datos.json')
    c = json.load(open(ruta, encoding='utf-8'))
    if c.get('tts') != 'edge' or c.get('audio_unico'):
        print('no hace falta: tts =', c.get('tts')); return
    nom = cual(' '.join(str(x.get('voz', '')) for x in c['segs']), trab); v = Voz(nom)
    for i, s in enumerate(c['segs']):
        print('segmento', i, s['voz'][:90], flush=True)
        r = v.dice(s['voz'])
        if not r:
            raise SystemExit('el segmento %d no salio bien o se acabo el tiempo: sigue Microsoft' % i)
        s['audio'] = 'libre_%d.wav' % i
        sf.write(os.path.join(base, s['audio']), nivel(r[0]), r[1], subtype='PCM_16')
    c['tts'] = 'libre'; c['voz'] = nom
    json.dump(c, open(ruta, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print('voz libre lista en %d s' % (time.time() - T0))


def historia(i):
    import soundfile as sf
    q = json.load(open(os.path.join(RAIZ, 'historias3d', 'cola.json'), encoding='utf-8'))['voces'][str(i)]
    v = Voz(q.get('banco') or cual(q['texto'], i)); partes = []; sr = 24000
    frases = [f.strip() for f in re.findall(r'[^.!?…]+[.!?…]+["»”]?|[^.!?…]+$', re.sub(r'\s+', ' ', q['texto'])) if f.strip()]
    juntas = []
    for f in frases:   # frases de 6 a 24 palabras: mas naturales que una a una
        if juntas and (len(nz(juntas[-1])) < 6 or len(nz(juntas[-1])) + len(nz(f)) <= 14):
            juntas[-1] += ' ' + f
        else:
            juntas.append(f)
    for f in juntas:
        print(f, flush=True); r = v.dice(f)
        if not r:
            raise SystemExit('una frase no salio bien: ' + f)
        sr = r[1]; partes += [nivel(r[0]), np.zeros(int(sr * .28), np.float32)]
    sf.write(os.path.join(RAIZ, 'historias3d', 'voces', '%s.wav' % i), np.concatenate(partes), sr, subtype='PCM_16')
    print('historia', i, 'lista en %d s' % (time.time() - T0))


if __name__ == '__main__':
    {'reel': reel, 'historia': historia}[sys.argv[1]](sys.argv[2])
