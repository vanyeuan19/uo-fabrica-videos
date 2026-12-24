import numpy as np,subprocess,sys
SR=44100;rng=np.random.default_rng(4)
def put(m,s,t,g,pan=0):
    i=int(t*SR)
    if i<0 or i>=len(m):return
    s=s[:len(m)-i];m[i:i+len(s),0]+=s*g*(1-max(0,pan));m[i:i+len(s),1]+=s*g*(1+min(0,pan))
def lp(x,k):
    X=np.fft.rfft(x);f=np.fft.rfftfreq(len(x),1/SR);return np.fft.irfft(X/(1+(f/k)**4),len(x))
def tt(d):return np.arange(int(d*SR))/SR
def pop(f):t=tt(.16);return np.sin(2*np.pi*(f*t+f*.5*(1-np.exp(-t*30))/30))*np.exp(-t*30)+lp(rng.normal(size=len(t)),900)*np.exp(-t*60)*.9
def pluck(f):t=tt(.35);return (np.sin(2*np.pi*f*t)+.4*np.sin(4*np.pi*f*t)*np.exp(-t*12))*np.exp(-t*13)
def whoosh(d,k=1800):t=tt(d);return lp(rng.normal(size=len(t)),k)*np.sin(np.pi*t/d)**2
def boom():
    t=tt(1.6);b=np.sin(2*np.pi*(62*t-9*t*t))*np.exp(-t*5)+lp(rng.normal(size=len(t)),420)*np.exp(-t*4.5)*2.2
    c=np.zeros(len(t));
    for k in rng.uniform(.25,1.3,70):i=int(k*SR);n=lp(rng.normal(size=500),6000)*np.exp(-np.arange(500)/70);c[i:i+500]+=n[:len(c)-i]*.25*(1.4-k)
    return b+c
def fin(m,d,out,fade):
    m=np.tanh(m*1.05);n=int(fade*SR);m[-n:]*=np.linspace(1,0,n)[:,None]
    subprocess.run(['ffmpeg','-y','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','2','-i','-','-c:a','aac','-b:a','160k',out],input=m.astype(np.float32).tobytes(),check=True)
# uso: sonido.py <id>  (lee ep<id>.json, voces/<id>.wav y los cortes de ep<id>.js; escribe <id>.m4a)
import json,re
e=sys.argv[1]
import os
if os.path.exists(f'sonido{e}.py'):sys.exit(subprocess.run([sys.executable,f'sonido{e}.py']).returncode)
J=json.load(open(f'ep{e}.json'));D=J['D'];N=int(D*SR)
raw=subprocess.run(['ffmpeg','-loglevel','error','-i',f'voces/{e}.wav','-af','highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout
v=np.frombuffer(raw,np.float32)[:N];voz=np.zeros(N);voz[:len(v)]=v
# música propia (hecha por código, sin derechos de nadie): tres estilos que se alternan
est=int(e)%3;bed=np.zeros((N,2));P=[[[130.8,164.8,196,246.9],[110,164.8,196,261.6],[146.8,174.6,220,261.6],[98,174.6,220,246.9]],[[146.8,185,220,277.2],[123.5,185,220,293.7],[98,196,246.9,293.7],[110,196,246.9,277.2]],[[110,164.8,220,261.6],[87.3,174.6,220,261.6],[130.8,164.8,196,261.6],[98,146.8,196,246.9]]][est];neg=[.42,.36,.39][est];i=0;a=0
while a<D-.4:
    ch=P[(i//8)%4];b=i%4
    if b==0 or(est and b==2):x=tt(.5);put(bed,np.sin(2*np.pi*ch[0]*x)*np.exp(-x*6),a,.16)
    else:
        for k,f in enumerate(ch[1:]):put(bed,pluck(f*2),a+k*.012,.05,.3*(k-1))
    if i%2:put(bed,lp(rng.normal(size=int(.05*SR)),6000)*np.exp(-tt(.05)*70),a+neg*.5,.03,.4)
    if i%8 in((3,6,7),(1,4,7),(2,5,6))[est]:put(bed,pluck(ch[(i//2)%4]*4),a+neg*.5,.045,-.4)
    a+=neg;i+=1
fx=np.zeros((N,2));cor=[float(q) for q in re.findall(r'\[([\d.]+),\w+\]',open(f'ep{e}.js').read().split('rodar([')[-1])][1:]
for c in cor:put(fx,whoosh(.5,3200),c-.25,.22)
for n,t,*q in J['fx']:
    if n=='pop':put(fx,pop(q[0]),t,q[1])
    elif n=='pluck':put(fx,pluck(q[0]),t,q[1])
    elif n=='whoosh':put(fx,whoosh(.6,q[0]),t-.2,q[1])
    elif n=='golpe':put(fx,boom(),t,.35);put(fx,pop(90),t,q[0])
    elif n=='sweep':x=tt(.7);put(fx,np.sin(2*np.pi*(500*x+500*x*x))*np.exp(-x*3),t,q[0])
    elif n=='ding':[put(fx,pluck(f),t+j*.13,q[0]) for j,f in enumerate((1047,1319,1568))]
    elif n=='crepita':[put(fx,pop(float(rng.uniform(300,900))),t+float(k),q[1],float(rng.uniform(-.7,.7))) for k in np.sort(rng.uniform(0,q[0],45))]
    elif n=='cascos':
        k=t
        while k<q[0]:[put(fx,pop(520+90*j)*.9,k+j*.11,q[1]*(1-.55*(k/q[0])**3),-.2+.4*(j%2)) for j in range(4)];k+=.45
    elif n in('motor','aspira'):
        x=tt(q[0]-t);w=lp(rng.normal(size=len(x)),1400 if n=='aspira' else 500);w=w*(.55+.45*np.sin(2*np.pi*(9 if n=='motor' else 23)*x))+(.5*np.sin(2*np.pi*(92 if n=='motor' else 210)*x));put(fx,w*np.minimum(1,x*3)*np.minimum(1,(q[0]-t-x)*3),t,q[1])
ev=np.sqrt(np.convolve(voz**2,np.ones(4410)/4410,'same'));duck=1-.6*np.clip(ev/.05,0,1)
fin(bed*duck[:,None]*1.9+fx*(1-.45*np.clip(ev/.05,0,1))[:,None]+voz[:,None],D,f'{e}.m4a',.8);print('sonido listo',e,D,cor)
