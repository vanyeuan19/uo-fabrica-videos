"""Tiempos y sonido de los «Recortes» con voces del banco (sale del sonido858.py, ahora para cualquier id de la tabla R).
uso: sonido_rc.py <id>  → recortes/tiempos<id>.json y /tmp/rc/<id>.m4a"""
import os,json,sys
ID=sys.argv[1];AQ=os.path.dirname(os.path.abspath(__file__));os.chdir(AQ+'/..');os.makedirs('/tmp/rc',exist_ok=True);exec(open('sonido.py').read().split('# uso:')[0])
def leer(f):
    x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-af','highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
    k=np.where(np.abs(x)>.012)[0];x=x[max(0,k[0]-900):k[-1]+2600];r=np.sqrt(np.mean(x[np.abs(x)>.02]**2));return x*(.15/r)
# ini: cuándo entra la primera voz; hue: silencio después de cada una; cor: (voz con la que empieza cada escena, adelanto); pulso y acordes de la música
R={'860':dict(ini=1.25,hue=[.35,.6,.35,.6,.35,.6,.25],cor=[(1,.2),(2,.45),(3,.2),(4,.45),(5,.2),(6,.3)],cierre=('c12','c21'),bpm=112,A=[(45,57,60,64),(50,57,62,65),(43,55,59,62),(48,55,60,64)],M=[69,None,72,None,71,69,None,None,74,None,72,None,71,None,67,None]),
   '861':dict(ini=1.0,hue=[.3,.6,.4,.6,.45,.7,.25],cor=[(2,.45),(3,.25),(4,.4),(5,.3),(6,.3)],cierre=('l13','l21'),bpm=100,A=[(41,57,60,65),(43,58,62,67),(48,55,60,64),(41,57,60,65)],M=[77,None,76,77,None,72,None,None,74,None,72,74,None,70,69,None]),
   '862':dict(ini=1.2,hue=[.4,.5,.3,.55,.35,.6,.25],cor=[(1,.25),(2,.3),(3,.2),(4,.35),(5,.25),(6,.35)],cierre=('c11','c21'),bpm=106,A=[(38,57,62,65),(43,58,62,67),(45,57,61,64),(38,57,62,65)],M=[74,None,None,73,74,None,77,None,76,None,74,None,69,None,None,None]),
   '863':dict(ini=1.1,hue=[.45,.4,.55,.35,.6,.7,.25],cor=[(1,.25),(2,.25),(3,.3),(4,.25),(5,.35),(6,.35)],cierre=('l12','l21'),bpm=96,A=[(48,55,60,64),(45,57,60,64),(41,57,60,65),(43,55,59,62)],M=[72,None,76,None,79,None,76,None,77,None,76,74,None,71,None,None]),
   '864':dict(ini=1.0,hue=[.35,.45,.45,.45,.35,.6,.25],cor=[(1,.25),(2,.25),(3,.40),(4,.25),(5,.25),(6,.35)],cierre=('c13','c21'),bpm=110,A=[(43,55,59,62),(48,55,60,64),(45,57,60,64),(50,57,62,66)],M=[71,None,74,None,None,76,74,None,72,None,71,None,69,None,66,None]),
   '865':dict(ini=1.3,hue=[.35,.45,.45,.3,.5,.7,.25],cor=[(1,.2),(2,.25),(3,.25),(4,.15),(5,.3),(6,.35)],cierre=('l11','l21'),bpm=92,A=[(41,57,60,65),(46,58,62,65),(43,58,62,67),(48,55,60,64)],M=[77,None,None,76,74,None,72,None,70,None,72,None,74,None,None,None]),
   '866':dict(ini=1.15,hue=[.45,.45,.4,.4,.45,.7,.25],cor=[(1,.25),(2,.25),(3,.25),(4,.25),(5,.25),(6,.35)],cierre=('c12','c21'),bpm=104,A=[(40,55,59,64),(45,57,60,64),(38,57,62,66),(43,55,59,62)],M=[76,None,None,75,76,None,79,None,78,None,76,None,74,None,71,None]),
   '867':dict(ini=1.1,hue=[.35,.4,.55,.4,.65,.7,.25],cor=[(1,.2),(2,.25),(3,.25),(4,.25),(5,.35),(6,.35)],cierre=('l13','l21'),bpm=98,A=[(43,59,62,67),(40,55,59,64),(48,55,60,64),(50,57,62,66)],M=[79,None,78,None,76,None,74,None,None,76,None,74,71,None,None,None]),
   '868':dict(ini=1.15,hue=[.45,.5,.5,.45,.5,.7,.25],cor=[(1,.25),(2,.25),(3,.25),(4,.25),(5,.25),(6,.35)],cierre=('c11','c21'),bpm=108,A=[(41,57,60,64),(46,58,62,65),(43,58,62,65),(48,55,58,64)],M=[72,None,76,77,None,76,None,72,74,None,None,77,None,74,70,None]),
   '869':dict(ini=1.1,hue=[.4,.55,.4,.55,.45,.75,.25],cor=[(1,.2),(2,.25),(3,.2),(4,.3),(5,.25),(6,.35)],cierre=('l12','l21'),bpm=102,A=[(38,57,62,66),(47,59,62,66),(43,59,62,67),(45,57,61,64)],M=[74,None,78,None,81,None,None,78,79,None,78,None,76,None,73,None])}[ID]
v=[leer(f'voces/{ID}/0{i}.wav') for i in range(1,7)]+[leer(f'voces/cierre/{k}.wav') for k in R['cierre']];d=[len(x)/SR for x in v];a=[R['ini']]
for i in range(7):a.append(a[-1]+d[i]+R['hue'][i])
D=round(a[7]+d[7]+1.0,3);s=[0]+[round(a[i]-k,3) for i,k in R['cor']];T=dict(D=D,a=[round(x,3) for x in a],d=[round(x,3) for x in d],s=s);json.dump(T,open(AQ+f'/tiempos{ID}.json','w'));print(T)
N=int(D*SR);voz=np.zeros(N)
for x,q in zip(v,a):i=int(q*SR);x=x[:N-i];voz[i:i+len(x)]+=x
fx=np.zeros((N,2));bed=np.zeros((N,2))
def papel(dd=.34,k=5200):
    n=int(dd*SR);x=lp(rng.normal(size=n),k)-lp(rng.normal(size=n),900);g=np.interp(np.arange(n),np.linspace(0,n,28),rng.uniform(.15,1,28));return x*g*np.sin(np.pi*np.arange(n)/n)**.6
def pum():x=tt(.28);return np.sin(2*np.pi*(120*x-120*x*x))*np.exp(-x*17)+lp(rng.normal(size=len(x)),2600)*np.exp(-x*75)*.8
def clanc(f=900,dd=.7):
    x=tt(dd);return sum(np.sin(2*np.pi*f*k*x+k)*np.exp(-x*(6+3*j))*g for j,(k,g) in enumerate(((1,.6),(1.51,.5),(2.37,.45),(3.18,.3),(4.6,.2))))+lp(rng.normal(size=len(x)),7000)*np.exp(-x*90)*.6
def grillo():x=tt(.34);return np.sin(2*np.pi*4300*x)*(np.sin(2*np.pi*26*x)>0)*np.exp(-((x-.17)/.11)**2)
def ding(f,dd=1.1):x=tt(dd);return (np.sin(2*np.pi*f*x)+.4*np.sin(2*np.pi*f*2.01*x)*np.exp(-x*4)+.2*np.sin(2*np.pi*f*3.9*x)*np.exp(-x*9))*np.exp(-x*3.4)
for q in s[1:]:put(fx,papel(),q,.30)
if ID=='860':
    for q,f,g in((.02,820,.34),(.20,1130,.25),(.46,700,.32),(.62,1310,.2),(.86,930,.26)):put(fx,clanc(f),q,g,rng.uniform(-.3,.3));put(fx,pum(),q,.3)
    for j in range(6):put(fx,clanc(620+140*(j*5%6)),s[1]+.10+.10*j,.24-.02*j,-.3+.12*j)
    for j in range(7):put(fx,pluck(700+90*j),s[2]+.35+.07*j,.12)
    for q in(0,.55,1.1):put(fx,grillo(),s[4]+.30+q,.16,.4)
    put(fx,clanc(1500,.5),a[5]+d[5]+.02,.16)
elif ID=='862':
    put(fx,pum(),.22,.7);[put(fx,pluck(f),.75+.12*j,.14) for j,f in enumerate((523,494,466))]
    for j in range(3):put(fx,pum(),s[1]+.28+.16*j,.45)
    for q in(.0,.12,.24):put(fx,lp(rng.normal(size=1500),2500)*np.exp(-np.arange(1500)/500),s[2]+.45+q,.25)
    put(fx,pluck(988),a[2]+d[2]*.55,.25);put(fx,pluck(1175),a[3]+d[3]*.35,.25)
    [put(fx,pum(),s[4]+k,.45) for k in(.12,.75)];put(fx,ding(1175,.9),a[5]+d[5]*.52,.3);put(fx,pum(),a[5]+d[5]*.52,.5)
elif ID=='863':
    [put(fx,pluck(f),.35+.14*j,.15) for j,f in enumerate((659,622,587))]
    put(fx,pum(),s[1]+.2,.5);[put(fx,pluck(f),s[1]+.45+.09*j,.16) for j,f in enumerate((784,988,1175))]
    for q in(.12,.62):put(fx,pluck(1047),a[2]+d[2]*q,.25);put(fx,pum(),a[2]+d[2]*q,.35)
    put(fx,ding(1318),s[3]+.25,.32);put(fx,ding(1318),s[3]+.62,.24)
    for q in(.02,.30,.62):put(fx,pluck(880+300*q),a[4]+d[4]*q,.25);put(fx,pum(),a[4]+d[4]*q,.3)
    [put(fx,pluck(f),a[5]+d[5]*.42+.13*j,.22) for j,f in enumerate((784,880,988,1175,1318))]
elif ID=='864':
    put(fx,pum(),.10,.5);[put(fx,pluck(f),.45+.12*j,.14) for j,f in enumerate((587,554,523))]
    put(fx,pum(),s[1]+.35,.5);put(fx,clanc(880,.4),s[1]+.36,.12)
    for j in range(3):put(fx,papel(.18,3000),a[2]+d[2]*(.12+.27*j),.25)
    x=tt(.55);put(fx,np.sin(2*np.pi*np.cumsum(1500-1500*x)/SR)*np.minimum(1,(.55-x)*12),s[3]-.12,.16)  # cae el frasco: silbido y cojín
    put(fx,pum(),s[3]+.45,.85);put(fx,papel(.30,2400),s[3]+.45,.35);put(fx,ding(1175,.8),a[3]+d[3]*.22,.26)
    [put(fx,pluck(f),s[4]+.35+.09*j,.16) for j,f in enumerate((784,988,1175))];put(fx,pum(),a[4]+d[4]*.5,.4)
    put(fx,pum(),a[5]+d[5]*.84,.8);put(fx,ding(784,.8),a[5]+d[5]*.84,.2)
elif ID=='865':
    ron=lambda:lp(rng.normal(size=int(.8*SR)),700)*(.55+.45*np.sin(2*np.pi*27*tt(.8)))*np.sin(np.pi*tt(.8)/.8)**1.5
    put(fx,ron()*4,.12,.32);[put(fx,pluck(f),s[1]+.2+.1*j,.14) for j,f in enumerate((988,1175,1318))]
    for q in(.10,.55):put(fx,pluck(1047),a[2]+d[2]*q,.25);put(fx,pum(),a[2]+d[2]*q,.35)
    for j in range(8):put(fx,pluck(760+70*j),s[4]+.25+.12*j,.12)
    put(fx,pum(),a[4]+d[4]*.35,.4);put(fx,ding(1318),a[5]+d[5]*.55,.28);put(fx,pum(),a[5]+d[5]*.55,.5)
elif ID=='866':
    [put(fx,ding(f,.8),.12+.16*j,.13) for j,f in enumerate((1318,1568,1976))];put(fx,ding(1976,.7),a[0]+d[0]*.72,.22)
    for j in range(4):put(fx,papel(.13,6500),a[1]+d[1]*(.08+.24*j),.22)
    put(fx,pum(),s[2]+.3,.5);[put(fx,pum(),a[2]+d[2]*q,.35) for q in(.18,.62)]
    for q in(.10,.55):put(fx,grillo(),a[3]+d[3]*.33+q*.5,.12,.4)
    put(fx,ding(1568,.9),a[3]+d[3]*.62,.24);[put(fx,pluck(f),a[4]+d[4]*.5+.09*j,.2) for j,f in enumerate((784,988,1175,1568))]
    put(fx,pum(),a[5]+d[5]*.40,.6);put(fx,ding(988,.8),a[5]+d[5]*.40,.2)
elif ID=='868':
    put(fx,pum(),.10,.5);[put(fx,ding(f,.8),a[0]+d[0]*.62+.10*j,.14) for j,f in enumerate((1318,1568,1976))]
    put(fx,papel(.2,3200),s[1]+.25,.3);put(fx,pum(),a[1]+d[1]*.45,.55)
    [put(fx,pluck(1047+160*j),s[2]+.25+.16*j,.2) for j in range(4)];put(fx,pum(),a[2]+d[2]*.58,.6)
    put(fx,papel(.55,4200),a[3]+.1,.42);put(fx,ding(988,.8),a[3]+d[3]*.62,.2)
    for q in(.24,.50,.84):put(fx,pluck(1175),a[4]+d[4]*q,.25);put(fx,pum(),a[4]+d[4]*q,.35)
    put(fx,papel(.25,5200),s[5]+.2,.25);put(fx,pum(),a[5]+d[5]*.60,.8);put(fx,ding(784,.8),a[5]+d[5]*.60,.2)
elif ID=='869':
    pip=lambda f:np.sin(2*np.pi*f*tt(.11))*np.minimum(1,(.11-tt(.11))*90)
    put(fx,pum(),.10,.5);put(fx,pip(1760),.55,.10)
    put(fx,pum(),s[1]+.30,.5);[put(fx,pip(1760),a[1]+d[1]*q,.11) for q in(.30,.34)];put(fx,ding(1568,.8),a[1]+d[1]*.62,.16)
    put(fx,pum(),a[2]+d[2]*.16,.95);put(fx,pip(1480),a[2]+d[2]*.70,.11)
    put(fx,pip(1760),s[3]+.25,.11);put(fx,ding(1318),a[3]+d[3]*.45,.25);put(fx,pum(),a[3]+d[3]*.45,.5)
    put(fx,ding(1175,.9),a[4]+d[4]*.25,.2)
    [put(fx,pluck(f),a[5]+d[5]*.12+.10*j,.2) for j,f in enumerate((784,988,1175,1318,1568,1760))];[put(fx,pip(1480+140*j),a[5]+d[5]*.5+.16*j,.11) for j in range(3)];put(fx,pum(),a[5]+d[5]*.66,.8)
elif ID=='867':
    put(fx,pum(),.10,.5);[put(fx,pluck(f),.4+.12*j,.14) for j,f in enumerate((587,554,587))]
    put(fx,pum(),a[1]+d[1]*.55,.75)
    put(fx,pluck(1047),a[2]+d[2]*.08,.25);put(fx,pum(),a[2]+d[2]*.36,.4);[put(fx,pluck(f),a[2]+d[2]*.66+.09*j,.2) for j,f in enumerate((784,988,1175,1318))]
    put(fx,papel(.3,4200),s[3]+.3,.3);put(fx,ding(1318),a[4]+.02,.24);put(fx,pum(),a[4]+d[4]*.62,.5)
    for q in(0,.5):put(fx,grillo(),a[5]+d[5]*.16+q,.13,.4)
    put(fx,pum(),a[5]+d[5]*.70,.8)
else:
    put(fx,pum(),.03,.6);[put(fx,pum(),.35+.33*j,.3) for j in range(2)]
    for q in(.16,.44,.72):put(fx,pluck(880+500*q),a[2]+d[2]*q,.25);put(fx,pum(),a[2]+d[2]*q,.35)
    [put(fx,pluck(f),s[2]+.15+j*.09,.16) for j,f in enumerate((659,784,988))]
    [put(fx,pum(),a[4]+d[4]*.62,.6)]
    put(fx,ding(988),a[5]+d[5]+.02,.30);put(fx,ding(784),a[5]+d[5]+.36,.30)
for q in(.05,.35):put(fx,pum(),s[-1]+q,.4)
b=60/R['bpm'];hz=lambda m:440*2**((m-69)/12);k=.1;n=0;A,M=R['A'],R['M']
while k<D-.5:
    c=A[(n//8)%4];h=n%8;x=tt(.42);w=.18 if ID=='860' and s[4]<=k<a[5]-.05 else 1  # en el «silencio sospechoso» la música casi se calla
    if h in(0,4):put(bed,np.tanh(1.6*np.sin(2*np.pi*hz(c[0])*x))*np.exp(-x*6)*np.minimum(1,x*200),k,.42*w)
    if h in(2,6):x=tt(.12);put(bed,(lp(rng.normal(size=len(x)),5200)-lp(rng.normal(size=len(x)),1100))*np.exp(-x*36),k,.32*w,.15)
    if h%2:[put(bed,pluck(hz(m+12)),k+z*.008,.11*w,.35*(z-1)) for z,m in enumerate(c[1:])]
    if M[n%16]:put(bed,pluck(hz(M[n%16])),k,.17*w,.2)
    k+=b/2;n+=1
ev=np.sqrt(np.convolve(voz**2,np.ones(6000)/6000,'same'));du=1-.55*np.clip(ev/.06,0,1);bed/=np.abs(bed).max()
fin(bed*du[:,None]*.30+fx*.8+voz[:,None]*1.15,D,f'/tmp/rc/{ID}.m4a',.7)
