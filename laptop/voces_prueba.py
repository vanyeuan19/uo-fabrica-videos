# Prueba de voces en la tarjeta de la laptop 3050. Uso: voces_prueba.py <carpeta de salida>. No sube ni publica nada.
import sys, os, time, gc, traceback
import numpy as np, torch, soundfile as sf
from qwen_tts import Qwen3TTSModel
D = sys.argv[1]; os.makedirs(D, exist_ok=True); GB = 1024**3
def di(*a): print('PRUEBA', *a, flush=True)
di('tarjeta', torch.cuda.is_available(), torch.cuda.get_device_name(0) if torch.cuda.is_available() else 'no la veo', 'torch', torch.__version__)
if not torch.cuda.is_available(): sys.exit(2)
TX = '¡Icen las velas, holgazanes! El tesoro está a diez pasos. Uno, dos, tres... ¿Quién puso aquí este coco?'
QUE = 'An older man with a deep gravelly raspy low voice, Mexican accent, funny and boastful, speaking clearly at a calm pace. Natural human recording, clean, no music.'
def carga(n):
    t = time.time(); m = Qwen3TTSModel.from_pretrained('Qwen/' + n, device_map='cuda:0', dtype=torch.bfloat16); di('cargo', n, round(time.time()-t), 's, ocupa', round(torch.cuda.memory_allocated()/GB, 2), 'GB'); return m
def mide(nombre, fn):
    torch.cuda.reset_peak_memory_stats(); t = time.time(); w, sr = fn(); torch.cuda.synchronize(); s = time.time()-t; w = np.asarray(w[0], np.float32); d = len(w)/sr
    di(nombre, 'audio', round(d, 1), 's, tardo', round(s, 1), 's, por segundo de voz', round(s/d, 2), 'memoria', round(torch.cuda.max_memory_allocated()/GB, 2), 'GB'); sf.write(os.path.join(D, nombre + '.wav'), w, sr); return w, sr
ok = 0
try:
    m = carga('Qwen3-TTS-12Hz-1.7B-VoiceDesign'); ref = None
    for i in range(3): torch.manual_seed(100+i); ref = mide('nueva%d' % (i+1), lambda: m.generate_voice_design(text=TX, language='Spanish', instruct=QUE)); ok += 1
    del m; gc.collect(); torch.cuda.empty_cache()
    m = carga('Qwen3-TTS-12Hz-1.7B-Base'); pr = m.create_voice_clone_prompt(ref_audio=ref, ref_text=TX)
    for i, x in enumerate(('En este pueblo, el sol no sale solo.', 'Con la panza, mija. Como si llamaras a alguien que quieres.')): torch.manual_seed(7+i); mide('frase%d' % (i+1), lambda: m.generate_voice_clone(text=x, language='Spanish', voice_clone_prompt=pr)); ok += 1
except Exception as e: di('FALLO', type(e).__name__, str(e).split('\n')[0][:300]); traceback.print_exc()
di('TERMINO', ok, 'de 5'); sys.exit(0 if ok == 5 else 1)
