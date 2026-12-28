# Sonido de «La llave azul»: voces + música propia (hecha por código) + efectos. python3 serie/sonido.py <n> → 20nn.m4a
import numpy as np,subprocess,sys,os,json
AQ=os.path.dirname(os.path.abspath(__file__));SR=44100;rng=np.random.default_rng(7);PI2=2*np.pi
def tt(d):return np.arange(int(d*SR))/SR
def lp(x,k):X=np.fft.rfft(x);f=np.fft.rfftfreq(len(x),1/SR);return np.fft.irfft(X/(1+(f/k)**4),len(x))
def hp(x,k):return x-lp(x,k)
def ru(d):return rng.normal(size=int(d*SR))
def put(m,s,t,g=1,pan=0):
    i=int(t*SR)
    if i<0:s=s[-i:];i=0
    if i>=len(m):return
    s=s[:len(m)-i];m[i:i+len(s),0]+=s*g*(1-max(0,pan));m[i:i+len(s),1]+=s*g*(1+min(0,pan))
hz=lambda n:440*2**((n-69)/12)
# instrumentos
def caja(n,d=1.8):t=tt(d);f=hz(n);return (np.sin(PI2*f*t)*np.exp(-t*3.2)+.35*np.sin(PI2*f*4.02*t)*np.exp(-t*9)+.12*np.sin(PI2*f*9.1*t)*np.exp(-t*22))*np.minimum(1,t*900)
def guit(n,d=1.6):
    p=max(2,int(SR/hz(n)));b=lp(rng.uniform(-1,1,p*4),4200)[:p];b-=b.mean();N=int(d*SR);y=np.zeros(N+p);y[:p]=b
    for i in range(p,N+p,p):
        k=min(p,N+p-i);a=y[i-p:i];y[i:i+k]=(.498*(a+np.roll(a,1)))[:k]
    y=y[:N]/(np.abs(b).max()+1e-9);return y*np.minimum(1,np.arange(N)[::-1]/2000)
def pad(ns,d):
    t=tt(d);y=sum(np.sin(PI2*hz(n)*t*(1+q*.0018)+q)+.25*np.sin(PI2*2*hz(n)*t+q) for n in ns for q in(-1,0,1))/len(ns)/3;return y*np.minimum(1,t/.9)*np.minimum(1,(d-t)/.9)
def bajo(n,d=.5):t=tt(d);f=hz(n);return (np.sin(PI2*f*t)+.3*np.sin(PI2*2*f*t))*np.exp(-t*6)*np.minimum(1,t*300)
def escob(d=.06):t=tt(d);return hp(ru(d),5000)*np.exp(-t*60)
MEL=[(76,79,81),(79,0,76),(74,76,79),(76,0,0),(72,76,79),(77,0,74),(71,74,77),(72,0,0),(76,79,84),(83,0,79),(81,79,77),(76,0,0),(74,77,81),(79,0,74),(71,74,79),(72,0,0)]
ACO=[(48,64,67),(48,64,67),(43,62,65),(48,64,67),(45,64,69),(41,65,69),(43,62,65),(48,64,67),(48,64,67),(40,64,67),(41,65,69),(48,64,67),(50,65,69),(43,62,67),(43,62,65),(48,64,67)]
def musica(m,a,z,tipo):
    w=np.zeros((int((z-a)*SR)+SR*2,2));d=z-a
    if tipo=='carrusel':
        b=.36;k=0
        while k*b*3<d:
            t=k*b*3;q=k%16;put(w,bajo(ACO[q][0]),t,.30)
            for j in(1,2):
                for n in ACO[q][1:]:put(w,caja(n-12 if n>66 else n,.4),t+j*b,.05,.3)
                put(w,escob(),t+j*b,.035,-.3)
            for j,n in enumerate(MEL[q]):
                if n:put(w,caja(n),t+j*b,.20,-.1);put(w,caja(n+12,.8),t+j*b+.015,.05,.4)
            k+=1
    elif tipo=='cajita':
        b=.52;k=0
        while k*b*3<d:
            for j,n in enumerate(MEL[k%16]):
                if n:put(w,caja(n),k*b*3+j*b+rng.uniform(0,.02),.17)
            put(w,pad([ACO[k%16][1],ACO[k%16][2]],b*3+.8),k*b*3,.07);k+=1
    elif tipo=='juego':
        b=.27;k=0;P=[(48,60,64,67),(45,60,64,69),(41,60,65,69),(43,59,62,67)]
        while k*b<d:
            c=P[(k//8)%4]
            if k%4==0:put(w,bajo(c[0]),k*b,.28)
            if k%2:[put(w,guit(n,.4),k*b,.07,.25*(i-1)) for i,n in enumerate(c[1:])]
            if k%16 in(0,3,6,10,12):put(w,caja(c[1+(k//3)%3]+12,.7),k*b,.09,-.35)
            if k%2:put(w,escob(),k*b,.03,.4)
            k+=1
    elif tipo=='misterio':
        k=0;P=[(57,60,64),(53,57,60),(50,57,62),(52,56,59)];S=[76,0,72,0,74,71,0,0]
        while k*3.2<d:
            c=P[k%4];put(w,pad([c[0]-12,*c],4.2),k*3.2,.15)
            for j in range(4):
                n=S[(k*4+j)%8]
                if n:put(w,caja(n),k*3.2+j*.8,.10,.3*(-1)**j)
            k+=1
    elif tipo=='ternura':
        k=0;P=[(48,55,60,64),(43,55,59,62),(45,57,60,64),(41,53,57,60)];O=[0,1,2,3,2,1]
        while k*2.4<d:
            c=P[k%4];put(w,pad(c[1:],3.2),k*2.4,.10)
            for j,o in enumerate(O):put(w,guit(c[o]+(12 if o==3 else 0),1.8),k*2.4+j*.4,.12,.2*(-1)**j)
            k+=1
    n=int(d*SR);e=int(.7*SR);w=w[:n];f=np.ones(n);f[:e]=np.linspace(0,1,e);f[-e:]*=np.linspace(1,0,e);i=int(a*SR);w*=f[:,None];z2=min(len(m)-i,n);m[i:i+z2]+=w[:z2]
# efectos
def soplo(d,k=1800):t=tt(d);return lp(ru(d),k)*np.sin(np.pi*t/d)**2
def golpe(f=70):t=tt(.5);return np.sin(PI2*(f*t-20*t*t))*np.exp(-t*12)+lp(ru(.5),500)*np.exp(-t*25)*1.6
def clic(f=1700):t=tt(.09);return (np.sin(PI2*f*t)+hp(ru(.09),2500)*.7)*np.exp(-t*70)
def ding(f=1318):t=tt(1.4);return (np.sin(PI2*f*t)+.5*np.sin(PI2*f*2.76*t)*np.exp(-t*4)+.25*np.sin(PI2*f*5.4*t)*np.exp(-t*9))*np.exp(-t*3.6)
def brillo():y=np.zeros(int(1.6*SR));[y.__setitem__(slice(int(i*.07*SR),int(i*.07*SR)+int(.6*SR)),y[int(i*.07*SR):int(i*.07*SR)+int(.6*SR)]+caja(n,.6)*.5) for i,n in enumerate((84,88,91,96,100))];return y
def rechina(d=1.1,f=310):t=tt(d);h=f*(1+.35*t/d+.05*np.sin(PI2*5*t));y=np.sin(np.cumsum(PI2*h/SR));y=np.sign(y)*np.abs(y)**.5;return lp(y,2200)*(.4+.6*(np.sin(PI2*17*t)>-.2))*np.sin(np.pi*t/d)*.5
def freno():t=tt(1.2);y=np.sin(np.cumsum(PI2*(1500-500*t/1.2+40*np.sin(PI2*31*t))/SR))*.35+hp(ru(1.2),1500)*.3;return y*np.sin(np.pi*(t/1.2)**.6)
def motor(d):t=tt(d);x=np.sin(PI2*46*t+2*np.sin(PI2*11.5*t))+.6*np.sin(PI2*92*t);return lp(x*(.6+.4*np.sin(PI2*11.5*t))+ru(d)*.3,420)*np.minimum(1,t*2)*np.minimum(1,(d-t)*3)
def alas(d=1.0):t=tt(d);return lp(ru(d),1500)*(np.maximum(0,np.sin(PI2*8*t))**2)*np.sin(np.pi*t/d)
def pasos(d,v=2.6):
    y=np.zeros(int(d*SR));k=0
    while k<d-.1:s=lp(ru(.07),700)*np.exp(-tt(.07)*55)*2;i=int(k*SR);y[i:i+len(s)]+=s[:len(y)-i];k+=1/v
    return y
def cascos(d):
    y=np.zeros(int(d*SR));k=0
    while k<d-.1:t=tt(.08);s=np.sin(PI2*(620+rng.uniform(-60,60))*t)*np.exp(-t*60);i=int(k*SR);y[i:i+len(s)]+=s[:len(y)-i];k+=.21 if int(k*10)%2 else .27
    return y
def fuego(d):
    y=lp(ru(d),380)*.8
    for k in rng.uniform(0,max(.1,d-.05),int(d*16)):s=hp(ru(.02),1500)*np.exp(-tt(.02)*260);i=int(k*SR);y[i:i+len(s)]+=s[:len(y)-i]*rng.uniform(.3,1.4)
    t=tt(d);return y[:len(t)]*np.minimum(1,t*2)*np.minimum(1,(d-t)*2)
def corta():t=tt(.9);return np.sin(np.cumsum(PI2*(420*np.exp(-t*3.4)+30)/SR))*np.exp(-t*2.2)*.8
def grillos(d):t=tt(d);return np.sin(PI2*4300*t)*(np.sin(PI2*28*t)>0)*(np.sin(PI2*1.1*t)>.35)*.5
def aves(d):
    y=np.zeros(int(d*SR));k=.3
    while k<d-.5:
        for j in range(int(rng.integers(2,5))):t=tt(.09);s=np.sin(np.cumsum(PI2*(2600+rng.uniform(-300,500)+1400*np.sin(np.pi*t/.09))/SR))*np.sin(np.pi*t/.09);i=int((k+j*.13)*SR);y[i:i+len(s)]+=s[:max(0,len(y)-i)]
        k+=rng.uniform(1.6,3.4)
    return y
def gente(d):
    y=np.zeros(int(d*SR));t=tt(d)
    for _ in range(14):f=rng.uniform(140,330);y+=np.sin(PI2*f*t+3*np.sin(PI2*rng.uniform(1.5,4)*t+rng.uniform(0,6)))*np.maximum(0,np.sin(PI2*rng.uniform(.3,.9)*t+rng.uniform(0,6)))
    return lp(y+ru(d)*1.5,900)*.12*np.minimum(1,t)*np.minimum(1,(d-t))
def graznido():
    y=np.zeros(int(.6*SR))
    for j in range(3):t=tt(.12);s=np.sign(np.sin(np.cumsum(PI2*(900-1500*t+90*np.sin(PI2*70*t))/SR)))*np.sin(np.pi*t/.12);i=int(j*.17*SR);y[i:i+len(s)]+=lp(s,2600)
    return y
def main(n):
    J=json.load(open(f'{AQ}/cap{n:02d}.json'));D=J['D'];N=int(D*SR);T=J['v'];A=lambda k:T[min(k,len(T))-1][0];B=lambda k:T[min(k,len(T))-1][1];F=J['fin'];R=os.path.join(AQ,'..')
    voz=np.zeros((N,1))
    def lee(f,niv):
        r=subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-af',f'highpass=f=85,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I={niv}:TP=-1.5','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout;return np.frombuffer(r,np.float32).astype(float)
    for k,v in enumerate(T,1):
        x=lee(f'{R}/voces/2000/{n:02d}{k:02d}.wav',-16);i=int(v[0]*SR);x=x[:N-i];voz[i:i+len(x),0]+=x
    for q,a,_ in J['cierre']:x=lee(f'{R}/voces/cierre/{q}.wav',-16);i=int(a*SR);x=x[:N-i];voz[i:i+len(x),0]+=x
    mu=np.zeros((N,2));fx=np.zeros((N,2));am=np.zeros((N,2));tg=B(7)+1.35 if n==12 else 0;tf=B(7)+.3 if n==11 else 0
    MU={1:[(0,A(5)-.6,'juego'),(A(5)-.6,F,'misterio')],2:[(0,B(6),'juego'),(B(6),F,'misterio')],3:[(0,A(9)-.4,'juego'),(A(9)-.4,F,'misterio')],
     4:[(0,A(2)-.5,'misterio'),(A(2)-.5,F-1.8,'cajita')],5:[(0,A(4)-.8,'misterio'),(A(4)-.8,B(10),'ternura'),(B(10),F,'misterio')],6:[(0,A(8)-.3,'juego'),(A(8)-.3,F,'misterio')],
     7:[(0,A(1)+1.5,'ternura'),(A(1)+1.5,B(2)-.5,'carrusel'),(A(4)-.3,B(9),'ternura'),(B(9),F,'juego')],8:[(0,A(6)-.4,'juego'),(A(6)-.4,A(10),'misterio'),(A(10),F,'cajita')],
     9:[(0,A(7)-.2,'ternura'),(A(9),B(10)+1.6,'cajita'),(A(11)-.1,F,'misterio')],10:[(0,A(6)-.4,'juego'),(A(6)-.4,A(8)-.2,'misterio'),(A(8)-.2,A(9)+1,'cajita'),(A(9)+1.2,F,'ternura')],
     11:[(0,A(2)-.2,'ternura'),(A(2)-.2,B(4)+.2,'juego'),(B(4)+.2,tf,'ternura'),(tf,A(9),'cajita'),(A(10)-.6,F,'ternura')],12:[(0,A(3)-.3,'ternura'),(A(3)-.3,tg-.5,'juego'),(tg,A(11)-.5,'carrusel'),(A(11)-.5,F,'misterio')]}[n]
    for a,z,q in MU:
        if z-a>1.6:musica(mu,max(0,a),min(D,z),q)
    musica(mu,F+.1,D,'cajita')
    dia,noc=lambda a,z,g=.02:put(am,aves(z-a),a,g,.3),lambda a,z,g=.012:put(am,grillos(z-a),a,g,-.3)
    X=[]
    if n==1:dia(0,F);X=[(motor(2.5),0,.35),(freno(),1.35,.30),(golpe(),2.3,.5),(brillo(),B(2)+.2,.3),(ding(),A(3)-.1,.16),(soplo(.5),A(5)-.2,.3),(soplo(.4),B(5)-.75,.3),(clic(900),A(7)-.1,.2),(ding(900),B(8)+.3,.08),(brillo(),A(11)+.6,.3)]
    if n==2:noc(0,F);X=[(clic(),A(2)-.3,.35),(clic(1400),A(2)-.15,.3),(rechina(.8),B(6)+.3,.22),(golpe(90),B(6)+1,.3),(brillo(),A(8)-.1,.3),(soplo(.5),A(8)-.5,.3)]
    if n==3:dia(0,F);X=[(ding(),A(6)+1.2,.14),(cascos(.8),B(7)+.05,.25),(ding(700),A(9)-.1,.15),(clic(1100),A(11)+.3,.5),(clic(800),A(11)+1.1,.5),(rechina(1.5,220),B(11)-.4,.35),(golpe(60),B(11)+.6,.35)]
    if n==4:X=[(clic(600),.4,.3),(soplo(1.3,2600),A(4)-.2,.5),(golpe(60),A(4)+1.1,.2),(brillo(),A(6)-.4,.25),(pasos(1.4),A(9)-.6,.3),(rechina(.9),B(10)+.3,.15),(alas(1.2),B(10)+.7,.4)]
    if n==5:X=[(golpe(80),.5,.25),(ding(620),A(4)-.4,.12),(soplo(.6),A(8)-.3,.2),(alas(1.1),B(10)-.1,.4),(soplo(.9),B(10)+.5,.2),(clic(900),A(11)+2.2,.2)]
    if n==6:put(am,gente(3),0,.25);dia(0,F,.010);X=[*[(clic(2300),.4+.14*i,.10) for i in range(11)],(soplo(.4),B(2)-1.35,.3),*[(clic(2300),A(7)+.2+.28*i,.13) for i in range(8)],(soplo(.4),B(7)+.45,.35),(ding(),B(7)+.8,.16),(golpe(55),B(11)+.1,.5)]
    if n==7:X=[(soplo(.8),A(1)+1.1,.3),(gente(2.6),A(1)+1.5,.3),(soplo(.5),B(2)-.8,.35),(golpe(90),B(2)-.2,.6),(ding(520),B(2)-.2,.3),(ding(660),B(2)+.25,.18),(corta(),B(2)+.15,.35),(pasos(1.6,4.5),A(3)+1.2,.4),(cascos(1.6),B(9)+.2,.3),(ding(1100),A(11)-.1,.14)]
    if n==8:dia(0,A(6));noc(A(6),F,.008);X=[(cascos(2.4),.2,.3),(pasos(2.4,4),.2,.2),(clic(1200),A(6)+.9,.2),(ding(1500),A(6)+1.5,.09),(brillo(),B(6)-.6,.25),(graznido(),B(7)+.3,.25),(graznido(),A(9)-.1,.16),(brillo(),A(10)+1.2,.4),(pasos(.8),A(11)-.7,.3),(golpe(60),A(11)-.1,.4)]
    if n==9:noc(0,F);X=[(graznido(),A(9)+1.4,.18),(brillo(),B(10)+.2,.2),(alas(2.2),A(11)+1.1,.5),(graznido(),A(11)+1.4,.2)]
    if n==10:noc(0,F);X=[(alas(1.6),0,.5),(pasos(1.8,4.5),.4,.3),(brillo(),A(4)-.1,.25),(clic(900),B(6)+.12,.3),(alas(.5),B(6)+.6,.4),(ding(880),B(7)+1.1,.28),(golpe(100),B(7)+1.1,.25),(brillo(),A(8)-.1,.25),(clic(500),A(9)+1.1,.6),(ding(420),A(9)+1.15,.15)]
    if n==11:noc(0,B(7));X=[(ding(1500),A(3)-.05,.14),(ding(1100),A(4),.13),(brillo(),A(4)+1.6,.3),(soplo(.9,900),tf,.6),(ding(1300),tf+.7,.12),(ding(1000),tf+.95,.12),(fuego(max(2.5,A(8)-tf+.3)),tf,.45),(soplo(.6),B(8)+.1,.3),(clic(700),B(8)+1.2,.5),(brillo(),B(8)+1.25,.4),(rechina(.5,180),B(9)+.25,.3),(rechina(.5,170),B(9)+.8,.3),(corta(),B(9)+1.2,.3)]
    if n==12:put(am,gente(tg),0,.14);put(am,gente(max(3,A(10)-tg)),tg,.35);X=[(pasos(.9),A(1)-.4,.2),(rechina(.6),B(7)+.5,.12),(clic(500),tg-.15,.5),(rechina(.9,170),tg-.1,.18),(brillo(),tg+.3,.5),(ding(),tg+.7,.14),(alas(1.1),B(10)+.3,.4),(ding(1000),A(11)-.1,.18),(golpe(60),A(11)-.05,.3)]
    for s,t,g in X:put(fx,s,t,g,0)
    put(fx,brillo(),F+.1,.25)
    ev=np.sqrt(np.convolve(voz[:,0]**2,np.ones(6615)/6615,'same'));du=np.clip(ev/.05,0,1);rm=lambda m:m/(np.sqrt((m**2).mean())+1e-9)
    mu=rm(mu)*.055 if np.abs(mu).max()>0 else mu
    m=np.tanh((mu*(1-.55*du)[:,None]+(fx*.8+am)*(1-.4*du)[:,None]+voz)*1.05);k=int(.8*SR);m[-k:]*=np.linspace(1,0,k)[:,None]
    subprocess.run(['ffmpeg','-y','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','2','-i','-','-c:a','aac','-b:a','192k',f'{R}/{2000+n}.m4a'],input=m.astype(np.float32).tobytes(),check=True);print('sonido',n,D)
if __name__=='__main__':main(int(sys.argv[1]))
