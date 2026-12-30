"""Videos de prueba «con forma de viral» (30 dic 2026, pedido de Sergio). Uso: python3 v4/revelado/hacer.py <871|872|873> [hoja]
Dibuja escena.html cuadro por cuadro con Chromium. Voces: historias3d/voces/viral1/. Precios: solo los de nuestro monitor, comprobados a mano."""
import sys,os,re,json,subprocess,wave,math,glob,base64
A=os.path.dirname(os.path.abspath(__file__));RZ=os.path.dirname(os.path.dirname(A));sys.path[:0]=[RZ+'/v4',RZ+'/v4/recortes']
import numpy as np
from recortes import musica,sfx,SR
from playwright.sync_api import sync_playwright
n=sys.argv[1];solo=len(sys.argv)>2;F=30
PER={'871':('ricardo','r01 r02 r03 r04 r05'),'872':('fer','c01 c02 c03 c04'),'873':('gaby','t00 t04 t03 t02 t01 t05')}[n]
RP=json.load(open(RZ+'/historias3d/repartoviral1.json'))['personajes'][PER[0]]['frases'];cl=PER[1].split()
SUB={'mil noventa y nueve pesos':'$1,099','mil noventa y nueve':'$1,099','Setecientos cuarenta y nueve':'$749','setecientos cuarenta y nueve':'$749','trescientos cincuenta y nueve':'$359','trescientos cincuenta pesos':'$350','dos mil doscientos nueve':'$2,209','mil cuatrocientos cuarenta y nueve':'$1,449','mil trescientos nueve':'$1,309','ochocientos cuarenta y nueve':'$849','setecientos veintiocho':'$728','ultraofertas punto eme equis, diagonal canales':'ultraofertas.mx/canales'}
def wav(k):
    p=f'{RZ}/historias3d/voces/viral1/{k}.wav'
    if not os.path.exists(p):assert solo,'falta '+k;return np.zeros(int(SR*max(1.4,len(RP[k])*.062)),np.float32)
    x=np.frombuffer(subprocess.run(['ffmpeg','-v','error','-i',p,'-f','f32le','-ac','1','-ar',str(SR),'-'],capture_output=True,check=True).stdout,np.float32);q=np.flatnonzero(np.abs(x)>.012);return x[max(0,q[0]-600):q[-1]+1800]
vz=[wav(k) for k in cl];T=lambda x:len(x)/SR;pre=[.12]+[.10]*(len(vz)-1);col=[.10]*(len(vz)-1)+[.9]
dur=[T(x)+a+b for x,a,b in zip(vz,pre,col)];ini=[0.]
for d in dur[:-1]:ini.append(ini[-1]+d)
D=sum(dur);sub=[]
for k,x,a,p in zip(cl,vz,ini,pre):
    s=RP[k];pesos=[]
    for q in sorted(SUB,key=len,reverse=True):s=s.replace(q,'§'+SUB[q].replace(' ','_')+'~%d'%len(q))
    G=[];g=[]
    for w in s.split():
        m=re.match(r'(.*)§([^~]+)~(\d+)(.*)',w);tx=(m[1]+m[2]+m[4]) if m else w;ln=int(m[3]) if m else len(w)
        if m:
            if g and len(' '.join(y[0] for y in g))>4:G.append(g);g=[]
            G.append(g+[(tx,ln,1)]);g=[];continue
        g.append((tx,ln,0))
        if len(' '.join(y[0] for y in g))>=10 or tx[-1] in '.,:;?!':G.append(g);g=[]
    if g:G.append(g)
    to=sum(sum(y[1]+1 for y in g) for g in G);t=a+p
    for g in G:
        b=t+T(x)*sum(y[1]+1 for y in g)/to;tx=' '.join(y[0] for y in g).strip('.,:;');'canales' in tx or sub.append([round(t,3),round(b,3),tx,max(y[2] for y in g)]);t=b
rev={j:round(max(z[0] for z in sub if z[3] and a<=z[0]<a+d)-a,3) for j,(a,d) in enumerate(zip(ini,dur)) if any(z[3] and a<=z[0]<a+d for z in sub)}
P=dict(rev={str(k):v for k,v in rev.items()},id=n,ini=ini,dur=dur,sub=sub,pie='Publicidad. Precios vistos el 30 dic 2026; pueden cambiar.')
S=f'{RZ}/salida-3d/{n}';ch=glob.glob('/opt/pw-browsers/chromium-*/chrome-linux*/chrome')
with sync_playwright() as pw:
    b=pw.chromium.launch(executable_path=ch[0] if ch else None,args=['--allow-file-access-from-files']);g=b.new_page(viewport=dict(width=1080,height=1920));g.goto('file://'+A+'/escena.html');g.evaluate('p=>pon(p)',P);g.evaluate('dibuja(0)');g.evaluate("Promise.all([document.fonts.load('50px A'),document.fonts.load('50px P')])")
    g.evaluate("Promise.all(['sony','lego','oster','micro','balam'].map(n=>{const i=new Image();i.src='img/'+n+'.png';(window.G_=window.G_||[]).push(i);return i.decode()}))")
    if solo:
        ts=[0.0]+[a+d*f for a,d in zip(ini,dur) for f in((.3,.85) if len(ini)<6 else (.35,.8))]
        for i,t in enumerate(ts):g.evaluate(f'dibuja({t})');g.wait_for_timeout(60);g.screenshot(path=f'/tmp/im/h{i}.jpg',type='jpeg',quality=85)
        m=math.ceil(len(ts)/2);subprocess.run(['ffmpeg','-v','error','-y']+sum([['-i',f'/tmp/im/h{i}.jpg'] for i in range(len(ts))],[])+['-filter_complex',''.join(f'[{i}]scale=324:576[a{i}];' for i in range(len(ts)))+''.join(f'[a{i}]' for i in range(len(ts)))+f'xstack=inputs={len(ts)}:fill=black:layout='+'|'.join(f'{(i%m)*330}_{(i//m)*582}' for i in range(len(ts))),f'/tmp/im/hoja{n}.jpg'],check=True);print('hoja',n,round(D,1));sys.exit()
    N=int(D*SR);vo=np.zeros(N,np.float32)
    def put(z,x,a,q=1.):i=int(max(0,a)*SR);x=x[:max(0,N-i)];z[i:i+len(x)]+=x*q
    for x,a,p in zip(vz,ini,pre):r=np.sqrt(np.mean(x[np.abs(x)>.02]**2));put(vo,np.tanh(x*(.34/r)*1.15)*.9,a+p)
    m=musica(D)[:N]*.26;m=np.pad(m,(0,N-len(m)));env=np.convolve(np.abs(vo[::50]),np.ones(180)/180,'same');du=np.pad(1-.55*np.clip(np.repeat(env,50)[:N]/.03,0,1),(0,max(0,N-len(env)*50)),mode='edge')[:N];mz=m*du+vo*.95
    tt=np.arange(int(.16*SR))/SR;pip=(np.sin(2*np.pi*1760*tt)*np.minimum(1,tt*300)*np.exp(-tt*9)).astype(np.float32)
    for a in ini[1:]:put(mz,sfx('whoosh'),a-.05,.4)
    if n=='871':put(mz,pip,ini[2]+rev[2],.4);put(mz,sfx('pop'),ini[3]+.6,.6)
    if n=='873':
        for j in range(1,5):put(mz,pip,ini[j]+rev[j],.32)
    if n=='872':
        for q in(.35,.75,1.15,1.55):put(mz,sfx('pop'),ini[1]+q,.6)
    w=f'/tmp/im/{n}.wav';o=wave.open(w,'wb');o.setnchannels(1);o.setsampwidth(2);o.setframerate(SR);o.writeframes((np.clip(np.tanh(mz*1.05),-1,1)*32000).astype(np.int16).tobytes());o.close()
    X=subprocess.Popen(['ffmpeg','-y','-v','error','-f','image2pipe','-c:v','mjpeg','-r',str(F),'-i','-','-i',w,'-c:v','libx264','-preset','veryfast','-crf','20','-maxrate','5M','-bufsize','10M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-shortest','-movflags','+faststart',S+'.tmp.mp4'],stdin=subprocess.PIPE)
    for i in range(int(D*F)):g.evaluate(f'dibuja({i/F})');X.stdin.write(g.screenshot(type='jpeg',quality=92))
    X.stdin.close();assert X.wait()==0;os.replace(S+'.tmp.mp4',S+'.mp4');b.close()
print(subprocess.run([sys.executable,RZ+'/v4/final.py',S+'.mp4',S+'.mp4','sintarjeta'],capture_output=True,text=True).stdout.strip(),'|',n,round(D,1),'s')
