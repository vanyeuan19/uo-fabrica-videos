# Compara motores de voz libres para un reparto. uso: casting.py <motor> <reparto> <personaje> | casting.py base
# motores: chatter (Chatterbox español de México, MIT) · vox (VoxCPM2, Apache 2.0) · qwen (Qwen3-TTS, Apache 2.0)
# De cada frase saca varias tomas y se queda con la más viva entre las que se entienden bien (Whisper).
# «Viva» = cuánto sube y baja la voz, en semitonos. Las de Gemini que le gustan a Sergio andan en 5.6 a 7.0; la narradora que sonó robótica, en 1.7.
# La nota UTMOS sola NO sirve: les pone 2 a las de Gemini y 4 a las que a Sergio le sonaron poco naturales. Solo se usa para descartar tomas rotas.
import sys,json,re,os,glob,unicodedata,difflib,time,numpy as np,torch,soundfile as sf,librosa
torch.set_num_threads(os.cpu_count());M=sys.argv[1]
from faster_whisper import WhisperModel
W=WhisperModel('small',device='cpu',compute_type='int8');U=torch.hub.load('tarepan/SpeechMOS:v1.2.0','utmos22_strong',trust_repo=True,skip_validation=True)
nz=lambda s:re.sub(r'[^a-z0-9 ]','',unicodedata.normalize('NFD',s.lower()).encode('ascii','ignore').decode()).split()
def mos(w,sr):
    x=librosa.resample(w.astype(np.float32),orig_sr=sr,target_sr=16000);x=x/max(1e-6,np.abs(x).max())*.8
    if len(x)<20000:x=np.pad(x,(4000,20000-len(x)))
    with torch.no_grad():return round(float(U(torch.from_numpy(x).unsqueeze(0),16000)),3)
def oye(w,sr):return ' '.join(s.text for s in W.transcribe(librosa.resample(w.astype(np.float32),orig_sr=sr,target_sr=16000),language='es',beam_size=2)[0])
import parselmouth as pm
def viva(w,sr):
    p=pm.Sound(w.astype(np.float64),sr).to_pitch_ac(0.01,60,pitch_ceiling=600);f=p.selected_array['frequency'];f=f[f>0]
    if len(f)<12:return 0.
    x=12*np.log2(f/np.median(f));x=x[np.abs(x)<14];return round(float(np.std(x)),2)
nota=lambda t,h:difflib.SequenceMatcher(None,''.join(nz(t)),''.join(nz(h))).ratio()
def limpia(w,sr):
    e=np.convolve(np.abs(w),np.ones(int(sr*.02))/int(sr*.02),'same');i=np.where(e>max(.006,e.max()*.02))[0];return w[max(0,i[0]-int(.05*sr)):i[-1]+int(.14*sr)] if len(i) else w
if M=='base':
    r={}
    for f in sorted(glob.glob('voces/50*.wav')+glob.glob('voces/601/[01]*.wav')):
        w,sr=sf.read(f);w=w if w.ndim==1 else w.mean(1);r[f]=mos(w[:sr*12],sr);print(f,r[f],flush=True)
    os.makedirs('voces/_casting',exist_ok=True);json.dump(r,open('voces/_casting/base.json','w'),indent=1);sys.exit()
R=json.load(open(sys.argv[2]+'.json'));q=sys.argv[3];P=R['personajes'][q];out=f"voces/_casting/{R['id']}-{M}";os.makedirs(out,exist_ok=True);ref=f'{out}/_ref-{q}.wav';old=f"voces/{R['id']}/_ref-{q}.wav"
mejor=lambda c:max(c,key=lambda z:min(z[4],META)*.8+min(z[0],3.6)*.5-(8*max(0,.95-z[1])))
META=P.get('viveza',5.0)
def diseno(gen,n):
    B=P.get('banco') and f"voces/_banco/{P['banco']}.wav"
    if B and os.path.exists(B):
        import shutil;shutil.copy(B,ref);L={**{x['id']:x for x in json.load(open('banco/lista.json'))},**json.load(open('voces/_banco/banco.json'))};P['muestra']=L[P['banco']]['muestra'];return ['banco',P['banco']]
    c=[]
    for s in range(n):
        torch.manual_seed(100+s);t=time.time();w,sr=gen(s);w=limpia(w,sr);a=nota(P['muestra'],oye(w,sr));m=mos(w,sr);v=viva(w,sr);print('ref',q,s,'mos',m,'viva',v,round(a,3),round(len(w)/sr,1),'s en',round(time.time()-t),flush=True);c.append((m,a,w,sr,v))
    b=mejor(c);sf.write(ref,b[2],b[3]);return [b[0],b[4]]
if M=='qwen':
    from qwen_tts import Qwen3TTSModel;import gc;K=dict(device_map='cpu',dtype=torch.float32)
    d=Qwen3TTSModel.from_pretrained('Qwen/Qwen3-TTS-12Hz-1.7B-VoiceDesign',**K)
    def g(s):
        w,sr=d.generate_voice_design(text=P['muestra'],language='Spanish',instruct=P['voz']);return np.asarray(w[0],np.float32),sr
    rm=diseno(g,8);del d;gc.collect();w,sr=sf.read(ref);m=Qwen3TTSModel.from_pretrained('Qwen/Qwen3-TTS-12Hz-1.7B-Base',**K);pr=m.create_voice_clone_prompt(ref_audio=(w,sr),ref_text=P['muestra'])
    def di(t,tono,s):
        x,sr=m.generate_voice_clone(text=t,language='Spanish',voice_clone_prompt=pr);return np.asarray(x[0],np.float32),sr
elif M=='vox':
    from voxcpm import VoxCPM;m=VoxCPM.from_pretrained('openbmb/VoxCPM2',load_denoiser=False);SR=m.tts_model.sample_rate
    rm=diseno(lambda s:(np.asarray(m.generate(text=f"({P['voz']})"+P['muestra'],cfg_value=2.0,inference_timesteps=10),np.float32),SR),8)
    def di(t,tono,s):return np.asarray(m.generate(text=(f'({tono})' if tono and s%2==0 else '')+t,reference_wav_path=ref,cfg_value=2.0,inference_timesteps=10),np.float32),SR
else:
    from huggingface_hub import hf_hub_download as H;import shutil;D='/tmp/cb';os.makedirs(D,exist_ok=True)
    for r,f,g in [('ResembleAI/chatterbox','ve.pt','ve.pt'),('ResembleAI/chatterbox','Cangjie5_TC.json','Cangjie5_TC.json'),('ResembleAI/Chatterbox-Multilingual-es-mx-latam','t3_es_mx_latam.safetensors','t3_es_mx_latam.safetensors'),('ResembleAI/Chatterbox-Multilingual-es-mx-latam','s3gen_v3.pt','s3gen.pt'),('ResembleAI/Chatterbox-Multilingual-es-mx-latam','grapheme_mtl_merged_expanded_v1.json','grapheme_mtl_merged_expanded_v1.json')]:shutil.copy(H(r,f),f'{D}/{g}')
    import chatterbox.mtl_tts as cm;C=cm.ChatterboxMultilingualTTS;L0=cm.S3Gen.load_state_dict
    def L(self,sd,strict=True):
        r=L0(self,sd,strict=False);print('s3gen faltan',r.missing_keys[:6],'sobran',r.unexpected_keys[:6],flush=True);return r
    cm.S3Gen.load_state_dict=L;m=C.from_local(D,'cpu',t3_model='t3_es_mx_latam.safetensors');src=f"voces/_casting/{R['id']}-qwen/_ref-{q}.wav";shutil.copy(src if os.path.exists(src) else old,ref);rm=None
    def di(t,tono,s):
        w=m.generate(t,'es',audio_prompt_path=ref,exaggeration=[.6,.9,.75,1.1][s%4],cfg_weight=[.45,.3,.4,.3][s%4],temperature=.8);return w.squeeze().numpy().astype(np.float32),m.sr
inf={'_ref':rm}
for k,t in P['frases'].items():
    c=[]
    for s in range(6 if len(t)<40 else 4):
        torch.manual_seed(20+s)
        try:x,sr=di(t,P.get('tono',{}).get(k),s)
        except Exception as e:print(k,s,'error',e,flush=True);continue
        x=limpia(x,sr);h=oye(x,sr);n=nota(t,h);d=len(x)/sr;v=len(nz(t))/max(d,.1);n-=.3 if v>4.8 or v<.6 else 0;z=mos(x,sr);y=viva(x,sr);print(k,s,'mos',z,'viva',y,round(n,3),round(d,2),h,flush=True);c.append((z,n,x,h,y,d))
    b=mejor(c);sf.write(f'{out}/{k}.wav',b[2],sr,subtype='PCM_16');inf[k]={'mos':b[0],'viva':b[4],'texto':round(b[1],3),'oye':b[3],'dur':round(b[5],2)}
json.dump(inf,open(f'{out}/_{q}.json','w'),ensure_ascii=False,indent=1)
if len(sys.argv)>4 and sys.argv[4]=='final':  # deja las voces donde las busca el video
    import shutil;d=f"voces/{R['id']}";os.makedirs(d,exist_ok=True)
    for k in P['frases']:shutil.copy(f'{out}/{k}.wav',f'{d}/{k}.wav')
    shutil.copy(ref,f'{d}/_ref-{q}.wav');shutil.copy(f'{out}/_{q}.json',f'{d}/_{q}.json')
