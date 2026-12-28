# Banco de voces propias. uso: crear.py plan <por_tanda> <max> | crear.py haz id1,id2… | crear.py junta
# lista.json dice qué personas o personajes queremos; las que no tienen audio en ../voces/_banco se crean solas (flujo banco-voces.yml).
# Todas son INVENTADAS con Qwen3-TTS VoiceDesign (Apache 2.0): se describen con palabras. Aquí no se clona a nadie ni se imita a famosos.
import sys,json,os,glob
A=os.path.dirname(os.path.abspath(__file__));B=os.path.join(A,'..','voces','_banco');F=os.path.join(A,'fichas');L=json.load(open(A+'/lista.json',encoding='utf8'));M=sys.argv[1]
if M=='plan':
    n,mx=int(sys.argv[2]),int(sys.argv[3]);P=[x['id'] for x in L if not os.path.exists(f"{B}/{x['id']}.wav")][:mx]
    print(json.dumps([','.join(P[i::max(1,-(-len(P)//n))]) for i in range(-(-len(P)//n))]));sys.exit()
if M=='junta':  # banco.json, muestras en mp3, índice y parecidos entre voces
    import subprocess,numpy as np
    b=json.load(open(B+'/banco.json',encoding='utf8'));os.makedirs(A+'/oir',exist_ok=True);R=[];V={}
    try:
        import torch;_l=torch.load;torch.load=lambda *q,**k:_l(*q,**{**k,'weights_only':False})  # el archivo de resemblyzer es de formato viejo
        from resemblyzer import VoiceEncoder,preprocess_wav;E=VoiceEncoder('cpu')
    except Exception as e:print('sin parecidos',e);E=None
    for x in L:
        i=x['id'];w=f'{B}/{i}.wav';f=f'{F}/{i}.json'
        if not os.path.exists(w):continue
        b[i]={'que':x['que'],'muestra':x['muestra']};o=f'{A}/oir/{i}.mp3'
        if not os.path.exists(o) or os.path.getmtime(o)<os.path.getmtime(w):subprocess.run(['ffmpeg','-v','error','-y','-i',w,'-af','loudnorm=I=-16:TP=-1.5','-ac','1','-ar','24000','-b:a','56k',o],check=True)
        if E is not None:V[i]=E.embed_utterance(preprocess_wav(w))
        R.append({**{k:x[k] for k in('id','nombre','grupo','tipo','es','muestra')},**(json.load(open(f)) if os.path.exists(f) else {})})
    for r in R:
        if r['id'] in V:
            z=sorted(((float(np.dot(V[r['id']],V[k])),k) for k in V if k!=r['id']),reverse=True)[:1]
            if z:r['parecida']=[z[0][1],round(z[0][0],3)]
    json.dump(b,open(B+'/banco.json','w',encoding='utf8'),ensure_ascii=False,indent=1);json.dump(R,open(A+'/indice.json','w',encoding='utf8'),ensure_ascii=False,indent=1);print(len(R),'voces de',len(L));sys.exit()
import re,time,subprocess,unicodedata,difflib,numpy as np,torch,soundfile as sf,librosa,parselmouth as pm
torch.set_num_threads(os.cpu_count())
from faster_whisper import WhisperModel
from qwen_tts import Qwen3TTSModel
W=WhisperModel('small',device='cpu',compute_type='int8');U=torch.hub.load('tarepan/SpeechMOS:v1.2.0','utmos22_strong',trust_repo=True,skip_validation=True)
D=Qwen3TTSModel.from_pretrained('Qwen/Qwen3-TTS-12Hz-1.7B-VoiceDesign',device_map='cpu',dtype=torch.float32)
nz=lambda s:re.sub(r'[^a-z0-9]','',unicodedata.normalize('NFD',s.lower()).encode('ascii','ignore').decode())
T={'nina':(215,440),'nino':(200,430),'mujer':(150,320),'hombre':(65,185),'libre':(50,600)}  # tono medio esperado, en Hz: evita que un señor salga con voz de señora
def mide(w,sr,t):
    x=librosa.resample(w,orig_sr=sr,target_sr=16000);h=' '.join(s.text for s in W.transcribe(x,language='es',beam_size=2)[0]);a=difflib.SequenceMatcher(None,nz(t),nz(h),autojunk=False).ratio()
    y=x/max(1e-6,np.abs(x).max())*.8
    with torch.no_grad():m=float(U(torch.from_numpy(y).unsqueeze(0),16000))
    f=pm.Sound(w.astype(np.float64),sr).to_pitch_ac(0.01,55,pitch_ceiling=700).selected_array['frequency'];f=f[f>0]
    if len(f)<12:return a,m,0.,0.,h
    q=12*np.log2(f/np.median(f));return a,m,float(np.std(q[np.abs(q)<14])),float(np.median(f)),h
def limpia(w,sr):
    e=np.convolve(np.abs(w),np.ones(int(sr*.02))/int(sr*.02),'same');i=np.where(e>max(.006,e.max()*.02))[0];return w[max(0,i[0]-int(.05*sr)):i[-1]+int(.14*sr)] if len(i) else w
def guarda(i):
    subprocess.run(['git','add','--sparse','-f',f'{B}/{i}.wav',f'{F}/{i}.json'],check=True);subprocess.run(['git','commit','-qm',f'Banco de voces: {i}'],check=True)
    for k in range(15):
        if subprocess.run('git pull -q --rebase -X theirs && git push -q',shell=True).returncode==0:return
        subprocess.run('git rebase --abort 2>/dev/null',shell=True);time.sleep(np.random.randint(3,14))
os.makedirs(F,exist_ok=True)
for i in sys.argv[2].split(','):
    x=next(z for z in L if z['id']==i);lo,hi=x.get('hz') or T[x['tipo']];c=[]
    for s in range(7):
        torch.manual_seed(100+s+x.get('semilla',0));t=time.time()
        try:w,sr=D.generate_voice_design(text=x['muestra'],language='Spanish',instruct=x['que']);w=limpia(np.asarray(w[0],np.float32),sr);a,m,v,f,h=mide(w,sr,x['muestra'])
        except Exception as e:print(i,s,'error',e,flush=True);continue
        d=len(w)/sr;r=len(x['muestra'])/d;ok=a>x.get('texto',.93) and lo<=f<=hi and 6<r<x.get('ritmo',22);lento=i in('tortuga','arbol','robotg')
        if lento and a>.9 and r>3:ok=True
        n=min(v,5.2)*.8+min(m,3.6)*.5-8*max(0,.95-a)-(0 if ok else 4);print(i,s,'texto',round(a,3),'mos',round(m,2),'viva',round(v,2),'hz',round(f),round(d,1),'s',ok,'en',round(time.time()-t),flush=True);c.append((n,ok,s,w,sr,a,m,v,f,d,h))
        if sum(z[1] for z in c)>=3 and max(z[7] for z in c if z[1])>4:break
    if not c:continue
    z=max(c,key=lambda z:z[0])
    if not z[1]:print(i,'NINGUNA TOMA BUENA; queda pendiente',flush=True);continue
    w=z[3]/max(1e-6,np.abs(z[3]).max())*.9;sf.write(f'{B}/{i}.wav',w,z[4],subtype='PCM_16');json.dump({'hz':round(z[8]),'viva':round(z[7],2),'texto':round(z[5],3),'mos':round(z[6],2),'dur':round(z[9],1),'toma':z[2]},open(f'{F}/{i}.json','w'));guarda(i)
