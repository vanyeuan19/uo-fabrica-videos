# Voces libres (Qwen3-TTS, licencia Apache 2.0) sin cupo ni clave: se diseña UNA voz por personaje y con esa misma se dicen todas sus frases.
# uso: voz_libre.py reparto601.json <personaje>   → voces/<id>/<nn>.wav + voces/<id>/_ref-<personaje>.wav
import sys,json,re,os,gc,unicodedata,time,numpy as np,torch,soundfile as sf
from qwen_tts import Qwen3TTSModel
R=json.load(open(sys.argv[1]));who=sys.argv[2];P=R['personajes'][who];out=f"voces/{R['id']}";os.makedirs(out,exist_ok=True)
torch.set_num_threads(os.cpu_count());K=dict(device_map='cpu',dtype=torch.float32);ref=f'{out}/_ref-{who}.wav'
nz=lambda s:re.sub(r'[^a-z0-9 ]','',unicodedata.normalize('NFD',s.lower()).encode('ascii','ignore').decode()).split()
from faster_whisper import WhisperModel
W=WhisperModel('small',device='cpu',compute_type='int8')
def oye(w,sr):
    x=np.interp(np.arange(0,len(w),sr/16000),np.arange(len(w)),w).astype(np.float32);return ' '.join(s.text for s in W.transcribe(x,language='es',beam_size=2)[0])
def nota(t,h):
    import difflib;return difflib.SequenceMatcher(None,''.join(nz(t)),''.join(nz(h))).ratio()
def limpia(w,sr):
    e=np.convolve(np.abs(w),np.ones(int(sr*.02))/int(sr*.02),'same');i=np.where(e>max(.006,e.max()*.02))[0];return w[max(0,i[0]-int(.05*sr)):i[-1]+int(.14*sr)] if len(i) else w
if not os.path.exists(ref):
    m=Qwen3TTSModel.from_pretrained('Qwen/Qwen3-TTS-12Hz-1.7B-VoiceDesign',**K);b=None
    for s in range(3):
        torch.manual_seed(P.get('semilla',7)+s);t=time.time();w,sr=m.generate_voice_design(text=P['muestra'],language='Spanish',instruct=P['voz']);w=limpia(np.asarray(w[0],np.float32),sr);n=nota(P['muestra'],oye(w,sr));print('ref',who,s,round(n,3),round(len(w)/sr,1),'s en',round(time.time()-t),flush=True)
        if b is None or n>b[0]:b=(n,w,sr)
        if n>.96:break
    sf.write(ref,b[1],b[2]);del m;gc.collect()
w,sr=sf.read(ref);m=Qwen3TTSModel.from_pretrained('Qwen/Qwen3-TTS-12Hz-1.7B-Base',**K);pr=m.create_voice_clone_prompt(ref_audio=(w,sr),ref_text=P['muestra']);inf={}
for k,t in P['frases'].items():
    b=None
    for s in range(4):
        torch.manual_seed(20+s);x,sr=m.generate_voice_clone(text=t,language='Spanish',voice_clone_prompt=pr);x=limpia(np.asarray(x[0],np.float32),sr);h=oye(x,sr);n=nota(t,h);d=len(x)/sr;v=len(nz(t))/max(d,.1)
        if v>4.6 or v<.7:n-=.3
        print(k,s,round(n,3),round(d,2),h,flush=True)
        if b is None or n>b[0]:b=(n,x,h,d)
        if n>.95:break
    sf.write(f'{out}/{k}.wav',b[1],sr,subtype='PCM_16');inf[k]={'nota':round(b[0],3),'oye':b[2],'dur':round(b[3],2)}
json.dump(inf,open(f'{out}/_{who}.json','w'),ensure_ascii=False,indent=1)
