import numpy as np,subprocess
exec(open('sonido.py').read().split("esc=[")[0].replace("import numpy as np,subprocess,sys","import sys"))
D=45.4;N=int(D*SR);t=np.arange(N)/SR;m=np.zeros((N,2),np.float32)
raw=subprocess.run(['ffmpeg','-loglevel','error','-i','voz-frio.wav','-af','highpass=f=70,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout
v=np.frombuffer(raw,np.float32)[:N];voz=np.zeros(N);voz[:len(v)]=v
# colchón musical original: acordes lentos + arpegio de campanas
ac=[(0,[146.8,220,293.7,349.2]),(8.2,[116.5,174.6,233.1,293.7]),(14.05,[130.8,196,261.6,329.6]),(16.6,[98,146.8,196,233.1]),(22.5,[116.5,174.6,220,293.7]),(26.05,[174.6,220,261.6,349.2]),(32.1,[98,146.8,196,233.1]),(34.05,[174.6,220,261.6,349.2]),(37.1,[146.8,220,293.7,349.2]),(42.95,[174.6,261.6,349.2,440])]
bed=np.zeros((N,2))
for i,(a,fs) in enumerate(ac):
    b=ac[i+1][0] if i+1<len(ac) else D;n0,n1=int(a*SR),min(N,int((b+.7)*SR));x=np.arange(n1-n0)/SR;env=np.minimum(1,x/.6)*np.minimum(1,(b+.7-a-x)/.7).clip(0)
    for k,f in enumerate(fs):
        for d,p in((.997,0),(1.003,1)):bed[n0:n1,p]+=(np.sin(2*np.pi*f*d*x)+.35*np.sin(4*np.pi*f*d*x)+.12*np.sin(6*np.pi*f*d*x))*env*.05
        bed[n0:n1]+=(np.sin(2*np.pi*fs[0]/2*x)*env*.03)[:,None]
    for j,q in enumerate(np.arange(a+.1,b,.3)):put(bed,pluck(fs[(j*2+j//4)%4]*(4 if j%3 else 2)),q,.045,.6*np.sin(j))
vien=lp(np.random.default_rng(1).normal(size=N),700)*(.6+.4*np.sin(t*.9)*np.sin(t*.37));ex=np.zeros(N)
for a,b,g in((8.2,14.05,1),(22.5,26.05,.8),(26.05,32.1,.18),(32.1,34.05,1.9),(34.05,37.1,.15),(37.1,42.95,.8)):ex+=g*np.clip((t-a)/.15,0,1)*np.clip((b-t)/.15,0,1)
fx=np.zeros((N,2));fx+=(vien*ex*.55)[:,None]
for c in(8.2,14.05,16.6,22.5,26.05,32.1,34.05,37.1,42.95):put(fx,whoosh(.55,3500),c-.28,.28)
for c in(1.95,4.2,14.35,14.8,39.45,41.25,43.1):put(fx,pop(170),c,.42)
for i in range(16):put(fx,pluck(900-i*36),9.7+i*.2,.10)
x=tt(3.7);put(fx,lp(np.sign(np.sin(2*np.pi*(46+6*np.sin(x*3))*x)),420)*np.minimum(1,x*3)*np.minimum(1,(3.7-x)*3),16.8,.10)
for i in range(14):put(fx,pluck(500+((i*233)%700)),20.3+i*.16,.09,np.sin(i))
x=tt(1.2);put(fx,(np.sin(2*np.pi*1860*x)+.7*np.sin(2*np.pi*2480*x))*(np.sin(2*np.pi*22*x)>0)*np.exp(-x*.5),34.15,.10)
put(fx,whoosh(.5,1200),35.3,.4)
e=np.sqrt(np.convolve(voz**2,np.ones(4410)/4410,'same'));duck=1-.62*np.clip(e/.05,0,1)
m=bed*duck[:,None]*1.0+fx*(1-.45*np.clip(e/.05,0,1))[:,None]+voz[:,None]*1.0
fin(m,D,'frio.m4a',.8)
q=lambda a:20*np.log10(np.sqrt(np.mean(a**2))+1e-9)
i0,i1=int(28.3*SR),int(31.4*SR)
print('voz',q(voz[i0:i1]),'musica',q((bed*duck[:,None])[i0:i1]),'fx',q((fx*(1-.45*np.clip(e/.05,0,1))[:,None])[i0:i1]));i0,i1=int(8.5*SR),int(13.3*SR);print('voz',q(voz[i0:i1]),'musica',q((bed*duck[:,None])[i0:i1]),'fx',q((fx*(1-.45*np.clip(e/.05,0,1))[:,None])[i0:i1]))
