# sonido propio de la 899: ambiente espacial, viento de caída, golpe, corazón y música hecha por código
import json,subprocess,numpy as np
from tiempos899 import lee,SR
rng=np.random.default_rng(9);J=json.load(open('ep899.json'));D=J['D'];N=int(D*SR);CO=J['CO'];P=J['pum'];FIN=CO[10];T=np.arange(N)/SR
def lp(x,k,o=4):X=np.fft.rfft(x);f=np.fft.rfftfreq(len(x),1/SR);return np.fft.irfft(X/(1+(f/k)**o),len(x))
def bp(x,a,b):return lp(x,b)-lp(x,a)
def ss(a,b,x):x=np.clip((x-a)/(b-a),0,1);return x*x*(3-2*x)
def put(m,s,t,g,pan=0):
    i=int(t*SR)
    if i<0 or i>=N:return
    s=s[:N-i];m[i:i+len(s),0]+=s*g*(1-max(0,pan));m[i:i+len(s),1]+=s*g*(1+min(0,pan))
tt=lambda d:np.arange(int(d*SR))/SR
nota=lambda m:440*2**((m-69)/12)
def pad(ch,d):
    x=tt(d);s=np.zeros((len(x),2))
    for m in ch:
        for q,(dt,p) in enumerate(((-.06,-.6),(.05,.6),(0,0))):
            w=np.sin(2*np.pi*nota(m+dt)*x+q)+.35*np.sin(4*np.pi*nota(m+dt)*x+q*2)+.12*np.sin(6*np.pi*nota(m+dt)*x);s[:,0]+=w*(1-max(0,p));s[:,1]+=w*(1+min(0,p))
    e=np.minimum(1,x/.7)*np.minimum(1,(d-x)/.7);return s*e[:,None]
def camp(m,d=2.2):x=tt(d);return (np.sin(2*np.pi*nota(m)*x)+.5*np.sin(2*np.pi*nota(m)*2.01*x)*np.exp(-x*5)+.25*np.sin(2*np.pi*nota(m)*3.98*x)*np.exp(-x*9))*np.exp(-x*2.6)
def pluc(m,d=.5):x=tt(d);return (np.sin(2*np.pi*nota(m)*x)+.4*np.sin(4*np.pi*nota(m)*x)*np.exp(-x*12))*np.exp(-x*9)
def bombo():x=tt(.45);return np.sin(2*np.pi*(48*x+5.5*(1-np.exp(-x*28))))*np.exp(-x*8)
def paso(d,k):x=tt(d);return bp(rng.normal(size=len(x)),k*.35,k)*np.sin(np.pi*x/d)**3
mus=np.zeros((N,2));fx=np.zeros((N,2))
# música: espacio (acordes largos), calle (guitarrita), caída (pulso que acelera), final (cuna)
def largo(a,b,g,ac=((45,57,60,64,71),(41,53,60,64,69),(48,55,60,64,71),(43,55,59,62,69))):
    t=a;i=0
    while t<b:
        d=min(3.4,b-t+.6);s=pad(ac[i%4],d);n=int(t*SR);s=s[:N-n];mus[n:n+len(s)]+=s*g;put(mus,camp(ac[i%4][-1]+12),t+.2,.05,.5);put(mus,camp(ac[i%4][2]+24),t+1.3,.03,-.5);t+=2.8;i+=1
largo(0,CO[1],.02);largo(CO[2],CO[6]+1,.02);largo(CO[9],D,.021,((48,55,60,64,67),(45,57,60,64,69),(41,53,57,60,65),(43,55,59,62,67)))
t=CO[1];i=0
while t<CO[2]-.2:
    ch=((57,60,64),(55,59,62),(53,57,60),(52,56,59))[(i//4)%4];put(mus,pluc(ch[0]-12),t,.13) if i%2==0 else [put(mus,pluc(m),t+k*.014,.055,.3*(k-1)) for k,m in enumerate(ch)];t+=.31;i+=1
def pulso(a,b,g0,g1,sube):
    t=a;i=0
    while t<b:
        k=(t-a)/(b-a);put(mus,bombo(),t,mix(g0,g1,k));
        for q in range(4):put(mus,pluc((45,52,57,60,57,52,55,59)[(i*4+q)%8]+sube*int(k*3.99)+12,.2),t+q*.12,.06*(.5+k),.4*(-1)**q)
        t+=.48;i+=1
mix=lambda a,b,k:a+(b-a)*k
m4=J['M']['picada']
pulso(.05,CO[1]-.2,.28,.34,0);pulso(m4,CO[5],.26,.36,1);pulso(CO[6],CO[7]-.1,.3,.42,2)
# nana final
for i,m in enumerate((76,79,84,83,79,76,74,79,72)):put(mus,camp(m,2.5),CO[9]+.3+i*.72,.05,.3*(-1)**i)
# viento: crece al caer
w=rng.normal(size=N);v=bp(w,250,1500);v2=bp(rng.normal(size=N),900,4200)
def tramo(a,b,k0,k1,fi=.25):return np.where((T>=a)&(T<b),mix(k0,k1,np.clip((T-a)/(b-a),0,1)),0)*np.minimum(1,np.maximum(0,(T-a)/fi))*np.minimum(1,np.maximum(0,(b-T)/fi))
en=tramo(0,CO[1],.8,1)+tramo(m4,CO[5]+.2,.5,1)+tramo(CO[5]+.2,CO[6],.25,.9)+tramo(CO[6]-.1,CO[7]+.1,1.,1.2)
trem=1+.25*np.sin(2*np.pi*3.1*T)+.2*np.sin(2*np.pi*5.7*T+1);viento=(v*.20+v2*.12*en)*en*trem;fx[:,0]+=viento*(1+.3*np.sin(T*2));fx[:,1]+=viento*(1-.3*np.sin(T*2))
# planetas y cometa que pasan
du=CO[5]-CO[4]
for u,p,k in((.13,.6,700),(.42,-.6,900),((J['M']['planetas']+.95-CO[4])/du,0,3200),(.72,-.4,700),(.85,.5,1500)):put(fx,paso(1.1,k),CO[4]+u*du-.55,.75,p)
for c in(CO[1],CO[2],CO[3],CO[7]):put(fx,paso(.6,2600),c-.3,.5)
put(fx,paso(1.2,5000),CO[6]-.6,.8)
# grillos de noche y pasos
gr=np.sin(2*np.pi*4300*T)*(np.sin(2*np.pi*26*T)>.2)*(np.sin(2*np.pi*1.15*T)>.1)
for a,b in((CO[1],CO[2]-.1),(P+.6,CO[9]-.1)):fx+=(lp(gr,9000)*tramo(a,b,.014,.014,.3))[:,None]
q=J['G'][1];qs=J['M']['dormido'];t=CO[1]+.2
while t<qs-.4:x=tt(.12);put(fx,np.sin(2*np.pi*95*x)*np.exp(-x*45)+lp(rng.normal(size=len(x)),1400)*np.exp(-x*70)*.5,t,.3);t+=.5
# de regreso al cuerpo: absorbe y golpe
x=tt(P-CO[8]+.05);put(fx,bp(rng.normal(size=len(x)),500,3500)*(x/x[-1])**2+.3*np.sin(2*np.pi*(180*x+260*x*x/x[-1]))*(x/x[-1])**2,CO[8]-.03,.5)
x=tt(1.8);put(fx,np.sin(2*np.pi*(58*x-8*x*x))*np.exp(-x*4)+lp(rng.normal(size=len(x)),500)*np.exp(-x*6)*1.8,P,.75);[put(fx,camp(m,1.6),P+.02,.05,p) for m,p in((88,-.4),(93,.4))]
x=tt(.16);lat=np.sin(2*np.pi*(62*x+3*(1-np.exp(-x*40))))*np.exp(-x*22);t=J['M']['corazon']-.1
while t<CO[9]-.15:put(fx,lat,t,.62);put(fx,lat,t+.17,.42);t+=.466
# títulos y ronquido suave
for t in(.05,CO[1]+.1,m4,J['M']['planetas'],J['M']['planetas']+.62,J['M']['planetas']+1.3,CO[6]+.1,J['M']['techos'],J['M']['calle'],J['M']['yo'],J['M']['ocho']):x=tt(.13);put(fx,np.sin(2*np.pi*(240*x+300*x*x))*np.exp(-x*32),t,.22)
t=FIN+.4
put(fx,camp(84,1.5),FIN+.15,.07);put(fx,camp(91,1.5),FIN+.27,.06)
voz=np.zeros(N)
for k,t in J['V']:
    y,_=lee(k);y=y/np.sqrt(np.mean(y[np.abs(y)>.02]**2))*.16;n=min(int(.012*SR),len(y)//4);y=y.copy();y[:n]*=np.linspace(0,1,n);y[-n*3:]*=np.linspace(1,0,n*3);i=int(t*SR);y=y[:N-i];voz[i:i+len(y)]+=y
r=subprocess.run(['ffmpeg','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','1','-i','-','-af','highpass=f=85,equalizer=f=3000:t=q:w=1.1:g=3,acompressor=threshold=-20dB:ratio=3:attack=6:release=110:makeup=2','-f','f32le','-'],input=voz.astype(np.float32).tobytes(),capture_output=True).stdout
voz=np.frombuffer(r,np.float32)[:N];voz=np.pad(voz,(0,N-len(voz)))
ev=np.sqrt(np.convolve(voz**2,np.ones(6615)/6615,'same'));h=np.clip(ev/.06,0,1)
m=mus*(1-.5*h)[:,None]*1.5+fx*(1-.55*h)[:,None]+voz[:,None]*1.5;f=int(1.2*SR);m[-f:]*=np.linspace(1,0,f)[:,None];m=np.tanh(m*1.1)
raw=m.astype(np.float32).tobytes();E=['-f','f32le','-ar',str(SR),'-ac','2','-i','-']
o=subprocess.run(['ffmpeg','-hide_banner',*E,'-af','loudnorm=I=-12:TP=-1.5:print_format=json','-f','null','-'],input=raw,capture_output=True).stderr.decode();I=float(json.loads(o[o.rindex('{'):])['input_i'])
subprocess.run(['ffmpeg','-y','-loglevel','error',*E,'-af',f'volume={-12-I}dB,alimiter=limit=.82:attack=3:release=60:level=0','-c:a','aac','-b:a','192k','899.m4a'],input=raw,check=True);print('sonido 899',D,'entrada',I)
