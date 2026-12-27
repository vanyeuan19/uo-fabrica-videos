"""Tiempos y sonido del 858: Luz y la mancha de jamaica (voces del banco + efectos y música hechos por código)."""
import os,json
AQ=os.path.dirname(os.path.abspath(__file__));os.chdir(AQ+'/..');os.makedirs('/tmp/rc',exist_ok=True);exec(open('sonido.py').read().split('# uso:')[0])
def leer(f):
    x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-af','highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
    k=np.where(np.abs(x)>.012)[0];x=x[max(0,k[0]-900):k[-1]+2600];r=np.sqrt(np.mean(x[np.abs(x)>.02]**2));return x*(.15/r)
v=[leer(f'voces/858/0{i}.wav') for i in range(1,7)]+[leer('voces/cierre/l11.wav'),leer('voces/cierre/l21.wav')];d=[len(x)/SR for x in v]
hue=[.55,.75,.45,.75,.45,.95,.25];a=[3.0]
for i in range(7):a.append(a[-1]+d[i]+hue[i])
D=round(a[7]+d[7]+1.0,3);T=dict(D=D,a=[round(x,3) for x in a],d=[round(x,3) for x in d],s=[0,round(a[0]-.25,3),round(a[2]-.45,3),round(a[4]-.45,3),round(a[5]-.2,3),round(a[6]-.3,3)])
json.dump(T,open(AQ+'/tiempos858.json','w'));print(T);s=T['s']
N=int(D*SR);voz=np.zeros(N)
for x,q in zip(v,a):i=int(q*SR);x=x[:N-i];voz[i:i+len(x)]+=x
fx=np.zeros((N,2));bed=np.zeros((N,2))
def papel(dd=.34,k=5200):
    n=int(dd*SR);x=lp(rng.normal(size=n),k)-lp(rng.normal(size=n),900);g=np.interp(np.arange(n),np.linspace(0,n,28),rng.uniform(.15,1,28));return x*g*np.sin(np.pi*np.arange(n)/n)**.6
def pum():x=tt(.28);return np.sin(2*np.pi*(120*x-120*x*x))*np.exp(-x*17)+lp(rng.normal(size=len(x)),2600)*np.exp(-x*75)*.8
def gota(f):x=tt(.16);return np.sin(2*np.pi*(f*x+f*2.2*x*x))*np.exp(-x*26)
for q in s[1:]:put(fx,papel(),q,.30)
for q in(.02,.35,s[2]+.55,s[4]+.1,s[5]+.35):put(fx,pum(),q,.42)
for i in range(6):put(fx,gota(520+90*(i*7%5)),1.12+i*.09,.26,-.2+.08*i)
put(fx,pum(),1.62,.5);[put(fx,pluck(f),1.66+q*.11,.2) for q,f in enumerate((622,587,554,523))]
put(fx,papel(.6,3600),s[2]+.45,.4);[put(fx,pluck(f),s[4]+.1+q*.07,.2) for q,f in enumerate((659,831,988,1319))]
b=60/104;hz=lambda m:440*2**((m-69)/12);k=.1;n=0;A=[(48,60,64,67),(45,57,60,64),(41,57,60,65),(43,55,59,62)];M=[76,None,79,76,None,72,None,None,74,None,76,74,None,69,None,None]
while k<D-.5:
    c=A[(n//8)%4];h=n%8;x=tt(.42)
    if h in(0,4):put(bed,np.tanh(1.6*np.sin(2*np.pi*hz(c[0])*x))*np.exp(-x*6)*np.minimum(1,x*200),k,.42)
    if h in(2,6):x=tt(.12);put(bed,(lp(rng.normal(size=len(x)),5200)-lp(rng.normal(size=len(x)),1100))*np.exp(-x*36),k,.32,.15)
    if h%2:[put(bed,pluck(hz(m+12)),k+z*.008,.11,.35*(z-1)) for z,m in enumerate(c[1:])]
    if M[n%16]:put(bed,pluck(hz(M[n%16])),k,.17,.2)
    k+=b/2;n+=1
ev=np.sqrt(np.convolve(voz**2,np.ones(6000)/6000,'same'));du=1-.55*np.clip(ev/.06,0,1);bed/=np.abs(bed).max()
fin(bed*du[:,None]*.30+fx*.8+voz[:,None]*1.15,D,'/tmp/rc/a.m4a',.7)
