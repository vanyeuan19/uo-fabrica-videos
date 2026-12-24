import numpy as np,subprocess
exec(open('sonido.py').read().split("esc=[")[0].replace("import numpy as np,subprocess,sys","import sys"))
D=46.8;N=int(D*SR);t=np.arange(N)/SR
raw=subprocess.run(['ffmpeg','-loglevel','error','-i','voz-cafe.wav','-af','highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout
v=np.frombuffer(raw,np.float32)[:N];voz=np.zeros(N);voz[:len(v)]=v
# colchón original: vals ligero de café, bajo y acordes punteados
pr=[[130.8,164.8,196,246.9],[110,164.8,196,261.6],[146.8,174.6,220,261.6],[98,174.6,220,246.9]];bed=np.zeros((N,2));neg=.42;i=0;a=0
while a<D-.4:
    ch=pr[(i//4)%4];b=i%4
    if b==0:x=tt(.5);put(bed,np.sin(2*np.pi*ch[0]*x)*np.exp(-x*6),a,.16)
    else:
        for k,f in enumerate(ch[1:]):put(bed,pluck(f*2),a+k*.012,.05,.3*(k-1))
    if i%2:put(bed,lp(rng.normal(size=int(.05*SR)),6000)*np.exp(-tt(.05)*70),a+neg*.5,.03,.4)
    if i%8 in(3,6,7):put(bed,pluck(ch[(i//2)%4]*4),a+neg*.5,.045,-.4)
    a+=neg;i+=1
fx=np.zeros((N,2))
for c in(5.85,10.05,13.8,16.0,18.2,20.4,22.85,27.95,29.8,33.5,39.0,44.1):put(fx,whoosh(.5,3200),c-.25,.24)
x=tt(4.4);put(fx,lp(rng.normal(size=len(x)),5000)*(1-x/4.4)**1.5,0.05,.05)
for c in(1.1,2.2,3.3,4.62):put(fx,pop(260),c,.3)
for j in range(15):put(fx,pluck(620+(j*97)%420),10.45+j*.085,.10,np.sin(j))
for c in np.arange(13.9,15.7,.35):put(fx,pop(110),c,.22)
x=tt(.7);put(fx,np.sin(2*np.pi*(330*x-160*x*x))*np.exp(-x*2.5),16.15,.14)
put(fx,pop(180),18.45,.5);put(fx,pluck(1250),18.95,.12)
for j in range(13):put(fx,pluck(500+j*55),23.35+j*.2,.10,np.sin(j*2))
x=tt(.45);put(fx,np.sin(2*np.pi*(900*x-900*x*x))*np.exp(-x*7),29.0,.18)
put(fx,boom(),31.0,.35);put(fx,pop(140),31.0,.8)
x=tt(1.8);put(fx,lp(rng.normal(size=len(x)),3500)*np.minimum(1,x*4)*np.exp(-x*1.4),31.1,.16)
x=tt(1.8);put(fx,lp(rng.normal(size=len(x)),1500)*(.5+.5*np.sin(2*np.pi*11*x+3*np.sin(9*x)))*np.minimum(1,x*4)*np.minimum(1,(1.8-x)*4),35.9,.22)
for j,f in enumerate((1047,1319,1568)):put(fx,pluck(f),36.8+j*.13,.16)
for c in(40.05,42.5,44.3):put(fx,pop(200),c,.4)
e=np.sqrt(np.convolve(voz**2,np.ones(4410)/4410,'same'));duck=1-.6*np.clip(e/.05,0,1)
m=bed*duck[:,None]*1.25+fx*(1-.45*np.clip(e/.05,0,1))[:,None]+voz[:,None]
fin(m,D,'cafe.m4a',.8)
q=lambda a:round(float(20*np.log10(np.sqrt(np.mean(a**2))+1e-9)),1);i0,i1=int(24*SR),int(27*SR);print('voz',q(voz[i0:i1]),'musica',q((bed*duck[:,None]*1.25)[i0:i1]),'pausa musica',q(bed[int(6*SR):int(7*SR)]*1.25))
