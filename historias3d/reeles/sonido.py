# sonido de los reeles 2101 (pedestal) y 2102 (cartel): música y efectos propios. python3 reeles/sonido.py <id>
import sys,os,json,subprocess,numpy as np
AQ=os.path.dirname(os.path.abspath(__file__));sys.path.insert(0,AQ+'/../serie')
from sonido import *;AQ=os.path.dirname(os.path.abspath(__file__))
e=sys.argv[1];J=json.load(open(f'{AQ}/{e}.json'));D=J['D'];N=int(D*SR);T=J['v'];A=lambda k:T[k-1][0];B=lambda k:T[k-1][1];R=AQ+'/..';F=J['cierre'][0][1]
voz=np.zeros((N,1));mu=np.zeros((N,2));fx=np.zeros((N,2))
def lee(f):
    r=subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-af','highpass=f=85,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-16:TP=-1.5','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout;return np.frombuffer(r,np.float32).astype(float)
def va(f,a):x=lee(f);i=int(a*SR);x=x[:N-i];voz[i:i+len(x),0]+=x
for a,_,_,q in T:va(f'{R}/voces/2000/{q}.wav',a)
for q,a,_ in J['cierre']:va(f'{R}/voces/cierre/{q}.wav',a)
def bombo():t=tt(.3);return np.sin(np.cumsum(PI2*(48+110*np.exp(-t*38))/SR))*np.exp(-t*11)
def palma():t=tt(.2);return hp(lp(ru(.2),5200),900)*(np.exp(-t*26)+.6*np.exp(-np.abs(t-.012)*300))
def rhodes(n,d=1.4):t=tt(d);f=hz(n);return np.sin(PI2*f*t+1.2*np.exp(-t*5)*np.sin(PI2*f*t))*np.exp(-t*2.2)*np.minimum(1,t*200)
def ritmo(a,z,b,ac,k=1,mel=True):
    t=a;i=0
    while t<z-.05:
        c=ac[(i//8)%len(ac)]
        if i%8 in(0,5):put(mu,bombo(),t,.5*k);put(mu,bajo(c[0],.5),t,.42*k)
        if i%8==4:put(mu,palma(),t,.20*k)
        if i%8==3:put(mu,bajo(c[0]+7,.3),t,.26*k)
        put(mu,escob(.05),t,(.05 if i%2 else .028)*k,.3)
        if i%8 in(0,3,6):[put(mu,rhodes(n,1.0),t,.075*k,.25*(j-1)) for j,n in enumerate(c[1:])]
        if mel and i%16 in(2,7,10,13):put(mu,caja(c[1+(i//2)%3]+12,.7),t,.07*k,-.35)
        t+=b;i+=1
if e=='2101':
    AC=[(45,64,67,72),(41,64,69,72),(48,64,67,71),(43,62,65,71)];ritmo(1.15,D-.2,.30,AC,.9);put(mu,pad([57,64,69],3.0),0,.12)
    t2=A(2)+(B(2)-A(2))*.40;t3=A(2)+(B(2)-A(2))*.74
    X=[(soplo(1.1,1200),.35,.4),(golpe(60),1.38,.55),(brillo(),1.45,.4),(soplo(.6),A(2)-.4,.4),(brillo(),A(2)-.05,.3),(clic(900),t2+.25,.6),(soplo(.5),t3-.25,.35),(ding(1760),t3+.05,.15),(ding(1500),A(3)+.42,.16),(ding(1420),A(3)+.85,.08),(motor(1.3)*.3,A(3)+.9,.25),(soplo(.5),A(4)-.3,.4),*[(clic(1200),A(4)+(B(4)-A(4))*q+.05,.35) for q in(0,.28,.56,.8)],(soplo(.5),A(5)-.3,.35),(clic(1000),A(5)+.2,.3),(brillo(),A(5)+1.1,.3),(brillo(),F-.2,.35)]
else:
    K=J['corte'];AC=[(40,59,64,67),(45,60,64,69),(43,59,62,67),(47,59,63,66)];AD=[(41,60,64,69),(43,62,65,71),(45,60,64,67),(48,60,64,67)]
    ritmo(0,K[3],.25,AC,1,False);ritmo(K[4],K[7],.25,AD,1);ritmo(K[7],D-.2,.25,AD,.8);put(mu,pad([65,69,72,76],K[4]-K[3]),K[3],.05)
    def tala(d):t=tt(d);x=np.sign(np.sin(PI2*(95+20*np.minimum(1,t*3))*t))*.4+hp(ru(d),2000)*.35;return lp(x,3500)*(.7+.3*np.sin(PI2*31*t))*np.minimum(1,t*20)*np.minimum(1,(d-t)*20)
    def claxon(n,d=.32):t=tt(d);return sum(np.sign(np.sin(PI2*hz(n+q)*t)) for q in(0,4))*.25*np.minimum(1,t*60)*np.minimum(1,(d-t)*30)
    def canta(d=1.6):
        t=tt(d);f=np.interp(t,[0,.35,.4,.8,.85,d],[220,226,300,290,392,415])*(1+.035*np.sin(PI2*6.2*t));ph=np.cumsum(PI2*f/SR);y=sum(np.sin(ph*k)*w for k,w in((1,1),(2,.7),(3,.5),(4,.45),(5,.2)));return np.tanh(y*.8)*np.minimum(1,t*9)*np.minimum(1,(d-t)*6)
    X=[(tala(1.7),.05,.16),(tala(1.6),2.1,.13),*[(claxon(n),K[1]+.05+i*.20,.17) for i,n in enumerate((76,72,76,79))],(canta(1.7),K[2]+1.7,.13),(canta(1.5),K[2]+.02,.07),(soplo(.8,900),K[3]-.1,.4)]
    c=[K[0],2.0,K[1],K[2],K[2]+2,K[3],K[3]+2,K[4],K[4]+2,K[5],K[5]+2,K[5]+4,K[6],K[6]+2,K[7]]
    for q in c[1:]:X+=[(hp(soplo(.34,5200),700),q-.02,.55),(golpe(95),q+.27,.22 if q not in(K[3],K[3]+2) else .06)]
    X+=[*[(clic(1500-90*i),K[6]+.5+i*.14,.25) for i in range(8)],(ding(1200),K[5]+2.5,.14),(ding(1500),K[5]+4.5,.14),(brillo(),K[7]+.3,.3)]
for s,t,g in X:put(fx,s,t,g)
ev=np.sqrt(np.convolve(voz[:,0]**2,np.ones(6615)/6615,'same'));du=np.clip(ev/.05,0,1);mu=mu/(np.sqrt((mu**2).mean())+1e-9)*.07
m=np.tanh((mu*(1-.55*du)[:,None]+fx*.8*(1-.45*du)[:,None]+voz)*1.05);k=int(.8*SR);m[-k:]*=np.linspace(1,0,k)[:,None]
subprocess.run(['ffmpeg','-y','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','2','-i','-','-c:a','aac','-b:a','192k',f'{R}/{e}.m4a'],input=m.astype(np.float32).tobytes(),check=True);print('sonido',e,D)
