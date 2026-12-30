"""Cuento de Balam en video (30 dic 2026, pedido de Sergio). Uso: python3 v4/balam/hacer.py v|h [hoja]
Mismas escenas de /balam/ (snippets/balam-vivo/fuente). Voz: chema, historias3d/voces/balamorigen/. No publicar sin el visto bueno de Sergio en la Sala."""
import sys,os,re,json,subprocess,wave,math,threading,http.server
A=os.path.dirname(os.path.abspath(__file__));RZ=os.path.dirname(os.path.dirname(A));sys.path[:0]=[RZ+'/v4',RZ+'/v4/recortes']
import numpy as np
from recortes import sfx,SR
from playwright.sync_api import sync_playwright
o=sys.argv[1];solo=len(sys.argv)>2;F=30;W,H=(1080,1920) if o=='v' else (1920,1080);n='balam-origen'+('' if o=='v' else '-h');os.makedirs('/tmp/im',exist_ok=True)
RP=json.load(open(RZ+'/historias3d/repartobalamorigen.json'))['personajes']['chema']['frases'];cl=['o%d'%i for i in range(1,11)]
def wav(k):
    p=f'{RZ}/historias3d/voces/balamorigen/{k}.wav'
    if not os.path.exists(p):assert solo,'falta '+k;return np.zeros(int(SR*max(1.6,len(RP[k])*.066)),np.float32)
    x=np.frombuffer(subprocess.run(['ffmpeg','-v','error','-i',p,'-f','f32le','-ac','1','-ar',str(SR),'-'],capture_output=True,check=True).stdout,np.float32);q=np.flatnonzero(np.abs(x)>.012);return x[max(0,q[0]-600):q[-1]+2200]
vz=[wav(k) for k in cl];pre=[.25]+[.2]*9;col=[.22]*9+[1.3];dur=[len(x)/SR+a+b for x,a,b in zip(vz,pre,col)];dur[7]=max(dur[7],4.6);dur[1]=max(dur[1],2.6);dur[8]=max(dur[8],4.6);ini=[0.]
for d in dur[:-1]:ini.append(ini[-1]+d)
D=sum(dur);sub=[]
for k,x,a,p in zip(cl,vz,ini,pre):
    s=RP[k].replace('Balám','Balam').replace('ultraofertas punto eme equis, diagonal canales','ultraofertas.mx/canales');G=[];g=[]
    for w in s.split():
        g.append(w)
        if len(' '.join(g))>=19 or w[-1] in '.,:;?!' and len(' '.join(g))>7:G.append(' '.join(g));g=[]
    if g:G.append(' '.join(g))
    to=sum(len(y)+1 for y in G);t=a+p;T=len(x)/SR
    for g in G:b=t+T*(len(g)+1)/to;sub.append([round(t,3),round(b,3),re.sub(r'(?<!\.)[.,:;]$','',g)]);t=b
P=dict(w=W,h=H,ini=ini,dur=dur,sub=sub);print([round(d,1) for d in dur],round(D,1))
class Q(http.server.SimpleHTTPRequestHandler):
    def __init__(s,*a,**k):super().__init__(*a,directory=RZ,**k)
    def log_message(s,*a):pass
S0=http.server.ThreadingHTTPServer(('127.0.0.1',0),Q);threading.Thread(target=S0.serve_forever,daemon=True).start()
def audio():
    N=int(D*SR);vo=np.zeros(N,np.float32);mu=np.zeros(N,np.float32);r=np.random.default_rng(7)
    def put(z,x,a,q=1.):i=int(max(0,a)*SR);x=x[:max(0,N-i)];z[i:i+len(x)]+=x*q
    for x,a,p in zip(vz,ini,pre):q=np.sqrt(np.mean(x[np.abs(x)>.02]**2)) if len(x[np.abs(x)>.02]) else 1;put(vo,np.tanh(x*(.34/q)*1.15)*.9,a+p)
    f=lambda m:440*2**((m-69)/12)
    def mar(m,l=1.1):t=np.arange(int(l*SR))/SR;return (np.sin(2*np.pi*f(m)*t)*np.exp(-t*5)+.32*np.sin(2*np.pi*f(m)*3.93*t)*np.exp(-t*15)+.05*r.standard_normal(len(t))*np.exp(-t*90)).astype(np.float32)*np.minimum(1,t*700).astype(np.float32)
    def pad(ms,l):t=np.arange(int(l*SR))/SR;e=np.minimum(1,np.minimum(t/.7,(l-t)/.7));return (sum(np.sin(2*np.pi*f(m)*t+.6*np.sin(t*2+m))+.4*np.sin(2*np.pi*f(m)*1.003*t) for m in ms)*e/len(ms)).astype(np.float32)
    AC=[(57,60,64),(53,57,60),(48,55,64),(55,59,62)];b=.3;t=0.;c=0
    while t<D:
        a=AC[c%4];put(mu,pad([x-12 for x in a]+[a[1]],b*8+.7),t,.20)
        pat=[0,2,1,2,0,2,1,None] if t<ini[5] else [0,1,2,1,0,2,1,2]
        for j,k in enumerate(pat):
            if k is not None:put(mu,mar(a[k]+(12 if (j+c)%3==0 or t>=ini[5] else 0)),t+j*b+r.uniform(-.006,.006),.17 if j%4 else .25)
        put(mu,mar(a[0]-12,1.4),t,.3)
        if t>=ini[5]-.1:
            for j in range(8):
                tt=np.arange(int(.05*SR))/SR;put(mu,(r.standard_normal(len(tt))*np.exp(-tt*70)).astype(np.float32),t+j*b,.035 if j%2 else .02)
        t+=b*8;c+=1
    tt=np.arange(N)/SR;gr=np.sin(2*np.pi*4300*tt)*(np.sin(2*np.pi*23*tt)>.2)*((tt%1.3)<.55)*.012;gr[int(ini[2]*SR):]=0;mu+=gr.astype(np.float32)
    env=np.convolve(np.abs(vo[::50]),np.ones(180)/180,'same');du=np.pad(1-.5*np.clip(np.repeat(env,50)[:N]/.03,0,1),(0,max(0,N-len(env)*50)),mode='edge')[:N];mz=mu*.62*du+vo*.95
    for a in ini[1:]:put(mz,sfx('whoosh'),a-.06,.28)
    put(mz,sfx('pop'),ini[3]+.4,.45);put(mz,sfx('pop'),ini[4]+.15,.6)
    for j,m in enumerate([76,79,83,88,91,95]):put(mz,mar(m,1.6),ini[5]+.45+j*.09,.16)
    for j in range(5):put(mz,sfx('pop'),ini[7]+.3+j*.22,.3)
    put(mz,sfx('pop'),ini[7]+2.6,.6);put(mz,sfx('pop'),ini[8]+2.2,.4);put(mz,sfx('pop'),ini[9]+.5,.5)
    fa=np.ones(N);k=int(.8*SR);fa[-k:]=np.linspace(1,0,k);mz*=fa
    w=f'/tmp/im/{n}.wav';q=wave.open(w,'wb');q.setnchannels(1);q.setsampwidth(2);q.setframerate(SR);q.writeframes((np.clip(np.tanh(mz*1.05),-1,1)*32000).astype(np.int16).tobytes());q.close();return w
S=f'{RZ}/salida-3d/{n}'
with sync_playwright() as pw:
    b=pw.chromium.launch(args=['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist']);g=b.new_page(viewport=dict(width=W,height=H));g.on('pageerror',lambda m:print('ERR',m));g.goto(f'http://127.0.0.1:{S0.server_port}/v4/balam/origen.html');g.evaluate('p=>pon(p)',P)
    cua=lambda t:__import__('base64').b64decode(g.evaluate("t=>{dibuja(t);return cv.toDataURL('image/jpeg',.93).slice(23)}",t))
    if solo:
        from PIL import Image;import io
        ts=[0.]+[a+d*f for a,d in zip(ini,dur) for f in (.35,.85)];im=[Image.open(io.BytesIO(cua(t))) for t in ts];z=(270,480) if o=='v' else (512,288);cc=7 if o=='v' else 4;X=Image.new('RGB',(cc*z[0],math.ceil(len(im)/cc)*z[1]))
        for i,q in enumerate(im):X.paste(q.resize(z),((i%cc)*z[0],(i//cc)*z[1]))
        X.save(f'/tmp/im/hoja-{o}.jpg',quality=88);b.close();sys.exit()
    w=audio();X=subprocess.Popen(['ffmpeg','-y','-v','error','-f','image2pipe','-c:v','mjpeg','-r',str(F),'-i','-','-i',w,'-c:v','libx264','-preset','veryfast','-crf','19','-maxrate','5M','-bufsize','10M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-shortest','-movflags','+faststart',S+'.tmp.mp4'],stdin=subprocess.PIPE)
    for i in range(int(D*F)):X.stdin.write(cua(i/F))
    X.stdin.close();assert X.wait()==0;os.replace(S+'.tmp.mp4',S+'.mp4');b.close()
print(subprocess.run([sys.executable,RZ+'/v4/final.py',S+'.mp4',S+'.mp4','sintarjeta'],capture_output=True,text=True).stdout.strip(),'|',n,round(D,1),'s')
