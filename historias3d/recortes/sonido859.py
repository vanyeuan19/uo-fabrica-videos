"""Tiempos y sonido propios de la muestra 859 (voz de casa + efectos y música hechos por código)."""
import os,json,sys
AQ=os.path.dirname(os.path.abspath(__file__));os.chdir(AQ+'/..');exec(open('sonido.py').read().split('# uso:')[0])
def leer(f):
    x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-af','highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
    k=np.where(np.abs(x)>.012)[0];x=x[max(0,k[0]-900):k[-1]+2600];r=np.sqrt(np.mean(x[np.abs(x)>.02]**2));return x*(.15/r)
v=[leer(f'voces/859/0{i}.wav') for i in range(1,8)]+[leer('voces/cierre/n21.wav')];d=[len(x)/SR for x in v]
a=[.22];hue=[.14,.10,.50,.42,.42,.40,.40]
for i in range(7):a.append(a[-1]+d[i]+hue[i])
D=round(a[7]+d[7]+1.3,3)
t=[0,a[1]-.12,a[2]-.12,a[3]-.18,a[4]-.2,a[5]-.2,a[6]-.2,a[7]-.25]
def pausa(x,lo,hi):  # la pausa más larga dentro de la frase
    e=np.sqrt(np.convolve(x**2,np.ones(1500)/1500,'same'));q=e<.018;b=(0,0);i=0
    while i<len(x):
        if q[i]:
            j=i
            while j<len(x) and q[j]:j+=1
            if lo<i/len(x)<hi and j-i>b[0]:b=(j-i,j)
            i=j
        i+=200
    return b[1]/SR if b[0] else None
p1=pausa(v[5],.2,.6) or d[5]*.40;p2=pausa(v[5],p1/d[5]+.08,.85) or d[5]*.62
J={'D':D,'t':[round(x,3) for x in t],'t6b':round(a[5]+p1-.05,3),'t6c':round(max(a[5]+p2+.1,a[5]+p1+1.1),3)};json.dump(J,open(AQ+'/tiempos859.json','w'));print(J,[round(x,2) for x in d])
N=int(D*SR);voz=np.zeros(N)
for x,s in zip(v,a):i=int(s*SR);x=x[:N-i];voz[i:i+len(x)]+=x
fx=np.zeros((N,2));rui=np.zeros((N,2));bed=np.zeros((N,2));T=J['t']
def papel(dd=.34,k=5200):
    n=int(dd*SR);x=lp(rng.normal(size=n),k)-lp(rng.normal(size=n),900);g=np.interp(np.arange(n),np.linspace(0,n,28),rng.uniform(.15,1,28));return x*g*np.sin(np.pi*np.arange(n)/n)**.6
def pum():x=tt(.28);return np.sin(2*np.pi*(120*x-120*x*x))*np.exp(-x*17)+lp(rng.normal(size=len(x)),2600)*np.exp(-x*75)*.8
def guau(f=1.):
    x=tt(.19);w=f*(330+260*np.sin(np.pi*np.minimum(1,x/.15)));ph=2*np.pi*np.cumsum(w)/SR;s=sum(np.sin(ph*k)/k**.8*np.exp(-((w*k-900)/700)**2) for k in range(1,9));return (s+lp(rng.normal(size=len(x)),1800)*.5)*np.sin(np.pi*x/.19)**.7
def pi_(x0,x1,s,g):put(rui,s[:int((x1-x0)*SR)],x0,g)
fin_r=T[3]+.55
k=.05;j=0
while k<fin_r-.2:put(rui,guau(1+.08*(j%2)),k,.34 if k<T[1] else .15,-.4);k+=[.27,.55][j%2];j+=1
x=tt(fin_r-T[1]);m=lp(rng.normal(size=len(x)),1500)*.5+.4*np.sign(np.sin(2*np.pi*118*x+3*np.sin(2*np.pi*7*x)))*.4+.22*np.sin(2*np.pi*705*x);put(rui,lp(m,2600)*np.minimum(1,x*7),T[1],.14,.35)
for q,(f,l) in enumerate([(784,.15),(659,.15),(784,.15),(988,.32)]*4):  # cornetita inventada
    s=T[2]+.1+(q//4)*.95+[0,.17,.34,.51][q%4]
    if s<fin_r-.1:x=tt(l);put(rui,np.tanh(3*np.sin(2*np.pi*f*x))*np.minimum(1,x*60)*np.minimum(1,(l-x)*40),s,.07,.1)
# los audífonos tapan el ruido: se vuelve sordo y se va
i=int((T[3]+.12)*SR)
for c in(0,1):
    s=lp(rui[:,c].astype(float),260)*1.1;g=np.clip((np.arange(N)-i)/(.18*SR),0,1);f=np.clip(1-(np.arange(N)-i)/(.42*SR),0,1);rui[:,c]=rui[:,c]*(1-g)+s*g*f
for s in(.02,T[1]+.14,T[2]+.14,T[3]+.36,T[6]+.34,T[6]+.88,T[7]+.56):put(fx,pum(),s,.42)
for s in T[3:]:put(fx,papel(),s,.30)
for q in range(10):put(fx,pluck(392*2**(q/12*1.2)),T[4]+.15+1.5*(q+.4)/10*.96,.13)
[put(fx,pluck(f),T[4]+1.66+q*.05,.17) for q,f in enumerate((784,988,1175))]
for q in range(6):put(fx,pop(1500),J['t6b']+q*.12,.12)
[put(fx,pluck(f),J['t6c']+q*.07,.2) for q,f in enumerate((659,831,988,1319))]
# música: ritmo de palmas y bajo, 112 por minuto, entra cuando se calla el ruido
b=60/112;hz=lambda m:440*2**((m-69)/12);k=T[3]+.75;n=0;A=[(45,57,60,64),(41,57,60,65),(48,55,60,64),(43,55,59,62)]
while k<D-.5:
    c=A[(n//8)%4];h=n%8;x=tt(.42)
    if h in(0,3,6):put(bed,np.tanh(1.6*np.sin(2*np.pi*hz(c[0])*x))*np.exp(-x*6)*np.minimum(1,x*200),k,.42)
    if h in(0,4):x=tt(.22);put(bed,np.sin(2*np.pi*(52*x+9*(1-np.exp(-x*32))/3.2))*np.exp(-x*13),k,.8)
    if h in(2,6):x=tt(.14);put(bed,(lp(rng.normal(size=len(x)),5200)-lp(rng.normal(size=len(x)),1100))*np.exp(-x*32),k,.5,.15)
    if h%2:put(bed,(lambda y:y-lp(y,6000))(rng.normal(size=2200))*np.exp(-np.arange(2200)/420),k,.07,-.35)
    if h in(1,4,7):[put(bed,pluck(hz(m+12)),k+z*.008,.10,.35*(z-1)) for z,m in enumerate(c[1:])]
    k+=b/2;n+=1
ev=np.sqrt(np.convolve(voz**2,np.ones(6000)/6000,'same'));du=1-.55*np.clip(ev/.06,0,1);bed/=np.abs(bed).max()
fin(bed*du[:,None]*.30+rui*(1-.45*np.clip(ev/.06,0,1))[:,None]+fx*.8+voz[:,None]*1.15,D,'/tmp/rc/a.m4a',.7)
