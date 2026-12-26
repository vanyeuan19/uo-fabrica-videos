# Sonido propio: roce metalico de las vueltas + golpecito en cada escalon
import numpy as np, sys
from scipy.signal import butter, sosfilt
sr=48000; T=168/24; n=int(sr*T); r=np.random.default_rng(3); o=np.zeros((n+sr,2)); cic=17/24
def bp(x,a,b): return sosfilt(butter(2,[a,b],'band',fs=sr,output='sos'),x)
k=0
while k*cic<T:
    t0=k*cic; pan=.5+.12*np.sin(k)
    for j in range(46):                       # vueltas que se van juntando
        t=t0+.02+.34*(j/46)**.85+r.normal(0,.002); i=int(max(0,t)*sr); L=int(.05*sr); u=np.arange(L)/sr; f=r.uniform(3200,7600)
        s=(np.sin(2*np.pi*f*u)+.5*np.sin(2*np.pi*f*1.51*u))*np.exp(-u*r.uniform(110,190))*.035*r.uniform(.5,1); o[i:i+L]+=s[:,None]*[1-pan,pan]
    i=int(t0*sr); L=int(.16*sr); u=np.arange(L)/sr; s=.30*np.sin(2*np.pi*(150-240*u)*u)*np.exp(-u*42)+.10*bp(r.normal(0,1,L),900,3000)*np.exp(-u*70); o[i:i+L]+=s[:,None]*[.5,.5]
    L=int(.42*sr); i=int((t0+.30)*sr); s=.05*bp(r.normal(0,1,L),2500,8500)*np.sin(np.pi*np.arange(L)/L)**2; o[i:i+L]+=s[:,None]*[1-pan,pan]; k+=1
o[:n]+=.004*np.stack([bp(r.normal(0,1,n),300,2500) for _ in 'ab'],1)
ir=(r.normal(0,1,(int(.5*sr),2))*np.exp(-np.arange(int(.5*sr))/sr*9)[:,None]); ir/=np.sqrt((ir**2).sum(0))
from scipy.signal import fftconvolve
o=o+.22*np.stack([fftconvolve(o[:,c],ir[:,c])[:len(o)] for c in (0,1)],1); o=o[:n]; o*=np.minimum(1,(n-np.arange(n))/(sr*.35))[:,None]; o/=np.abs(o).max()/.7
import wave; w=wave.open(sys.argv[1],'wb'); w.setnchannels(2); w.setsampwidth(2); w.setframerate(sr); w.writeframes((o*32767).astype('<i2').tobytes())
