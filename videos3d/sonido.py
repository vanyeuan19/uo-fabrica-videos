# música + efectos hechos por código, sincronizados con cada caja / puntada
import numpy as np,subprocess,sys
SR=44100;rng=np.random.default_rng(4)
def mus(n,d,g):
    raw=subprocess.run(['ffmpeg','-loglevel','error','-i',f'/home/claude/fv5/assets/arbol-musica/uoarbol-m-{n}.mp3','-ac','2','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout
    a=np.frombuffer(raw,np.float32).reshape(-1,2).copy()[:int(d*SR)];a/=np.abs(a).max();b=np.zeros((int(d*SR),2),np.float32);b[:len(a)]=a*g;return b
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
esc=[261.6,293.7,329.6,392,440,523.3,587.3,659.3,784,880]
if sys.argv[1]=='torre':
    D=18;m=mus('auld',D,.55);put(m,whoosh(.4),0,.25);put(m,pop(110),.35,.9)
    ts=np.sort(1+8.6*np.linspace(0,1,95)**.93+rng.uniform(0,.5,95))
    for i,t in enumerate(ts):put(m,pop(120+t*32+rng.uniform(-15,15)),t,.30,rng.uniform(-.6,.6))
    for t in np.arange(1,9.5,.75):put(m,whoosh(.55),t,.07,rng.uniform(-.7,.7))
    for i,f in enumerate([523,659,784,1047]):put(m,pluck(f),9.9+i*.07,.3)
    for i in range(4):put(m,pluck([523,587,659,1047][i]),10.95+i*.14,.32)
    for w in [10.9,11.15,11.4,11.9,12.3,12.8,13.2,13.8,14.3,14.9,15.4,16,16.5,17]:put(m,boom(),w+.08,.17,rng.uniform(-.7,.7));put(m,whoosh(.5,4000),w-.5,.03)
    fin(m,D,'torre.m4a',.9)
else:
    D=19;m=mus('adeste',D,.6)
    for i,t in enumerate(np.arange(.2,15.7,2*np.pi/21)):put(m,pluck(esc[(i*3+i//7)%10]*(1 if t<13 else 2)),t,.10,.5*np.sin(i));put(m,whoosh(.09,5000),t-.03,.05)
    for t in (2.9,7.6,9.35,11.1,12.5):
        for i,f in enumerate([659,784,1047]):put(m,pluck(f),t+i*.07,.2)
    put(m,whoosh(.5),15.1,.2);put(m,pop(130),15.45,.7);[put(m,pluck(f),15.5+i*.08,.25) for i,f in enumerate([523,659,784,1047])]
    fin(m,D,'lana.m4a',.8)
