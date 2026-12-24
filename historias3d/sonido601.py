# música y efectos propios del corto 601; las voces que ya existan en voces/601/<nn>.wav entran en su lugar
import json,os
exec(open('sonido.py').read().split('# uso:')[0])
J=json.load(open('ep601.json'));D=J['D'];N=int(D*SR);E={n:(a,b) for n,a,b in J['esc']};L={k:(a,d) for k,q,x,a,d in J['lineas']}
f=lambda m:440*2**((m-69)/12)
def pad(ch,d,g):
    t=tt(d);e=np.minimum(1,t/1.2)*np.minimum(1,(d-t)/1.4);s=sum(np.sin(2*np.pi*f(m)*t*(1+q))*(1 if m<60 else .7) for m in ch for q in(-.0022,.0019));return lp(s,1800)*e*g
def caj(m,g=1):t=tt(1.5);w=f(m);return (np.sin(2*np.pi*w*t)+.35*np.sin(2*np.pi*3*w*t)*np.exp(-t*9)+.12*np.sin(2*np.pi*5.4*w*t)*np.exp(-t*16))*np.exp(-t*3.4)*g
def bajo(m,d=.8):t=tt(d);return np.sin(2*np.pi*f(m)*t)*np.exp(-t*3)*np.minimum(1,t*60)
def casc(p=0):t=tt(.18);return lp(rng.normal(size=len(t)),7000+p)*np.exp(-t*26)
bed=np.zeros((N,2));fx=np.zeros((N,2))
# melodía original en re mayor, compás de 3: (grado midi o None)
A=[74,78,81, 79,78,76, 74,76,78, 76,None,69, 71,74,78, 76,74,73, 74,None,None, 69,None,None]
B=[81,83,81, 78,None,74, 79,81,79, 76,None,73, 74,76,78, 79,78,76, 74,None,81, 86,None,None]
C1=[[50,57,62,66],[52,59,62,67],[47,54,62,66],[45,57,61,64],[43,55,59,62],[45,57,61,64],[50,57,62,66],[45,57,61,64]]
C2=[[50,57,62,66],[47,54,59,62],[43,55,59,62],[45,57,61,64],[50,57,62,66],[43,55,59,62],[45,57,61,64],[50,57,62,66]]
Cm=[[47,54,59,62],[43,55,59,62],[40,55,59,64],[42,54,58,61]]
def tramo(a,b,ac,mel,neg,gm,gp,gb,cam=0,oct=0,desde=0):
    t=a;i=desde*3
    while t<b-.15:
        c=ac[(i//3)%len(ac)]
        if i%3==0:
            put(bed,pad(c,min(neg*3+1.6,b-t+1.4),gp),t,.05);
            if gb:put(bed,bajo(c[0]-(12 if c[0]>47 else 0)),t,.13*gb)
        elif gb:put(bed,sum(pluck(f(m))[:int(.3*SR)] for m in c[1:])*.33,t,.07*gb,.25)
        m=mel[i%len(mel)] if mel else None
        if m:put(bed,caj(m+oct),t,.12*gm,-.2)
        if cam:put(bed,casc(),t,.035*cam,.4);put(bed,casc(900),t+neg/2,.018*cam,-.4)
        t+=neg;i+=1
e=E;tramo(e['des'][0]+.3,e['des'][1],C1,A,.56,1,1,.55,.5);tramo(e['caja'][0],e['caja'][1],Cm,None,.7,0,.9,0)
tramo(e['sel'][0],e['sel'][1],C1,A,.6,.8,1,.25,desde=4)
t=e['viento'][0]+.7;i=0
while t<e['viento'][0]+3.0:put(bed,pluck(f([62,66,69,74,73,69,66,64][i%8])),t,.12,.3*(-1)**i);put(bed,bajo(38 if i%2 else 45,.3),t,.12);t+=.17;i+=1
tramo(e['viento'][0]+4.0,e['viento'][1],C1,[None,74,None,None,69,None],.45,.9,.4,.6)
tramo(e['ciu'][0],e['ciu'][1],Cm,[78,None,None,74,None,None,71,None,None,70,None,None],.72,.7,1.1,0)
tramo(e['caida'][0],e['caida'][0]+4.2,Cm,None,.72,0,1.2,0);tramo(e['caida'][0]+4.2,e['caida'][1],C2,[None,None,74,78,None,81],.66,1,1.1,.2)
tramo(e['car'][0],e['car'][1],[[45,52,57],[43,50,57]],None,.8,0,1.1,0);tramo(e['junta'][0]+.6,e['junta'][1],C1,A,.66,1.05,.7,0,desde=0)
tramo(e['abre'][0],e['abre'][0]+1.0,[[45,57,61,64]],None,.5,0,1.3,0);k=0
for q in np.arange(e['abre'][0]+.95,e['abre'][0]+3.0,.085):put(bed,caj([62,66,69,74,78,81,86,90][k%8]+12*(k//16)),q,.045+.002*k,.5*np.sin(k));k+=1
tramo(e['abre'][0]+3.0,e['luz'][1],C2,B,.4,1.25,1.4,1.25,1.4);tramo(e['ventana'][0],e['ventana'][1],C1,A,.62,.9,.8,0,desde=4);tramo(e['abrazo'][0],e['abrazo'][1],C2,B,.5,1.15,1.4,.9,.5);tramo(e['cielo'][0],D-1.6,C2,B,.56,1.1,1.4,.7,.7,desde=0)
for m in(50,57,62,66,74,78):put(bed,caj(m),D-2.0,.07)
# efectos
pas=lambda a,b,p,g:[put(fx,pop(170+40*(i%2)),q,g,-.3+.6*(i%2)) for i,q in enumerate(np.arange(a,b,p))]
pas(.4,e['des'][1]-.4,.37,.10);v=lambda d:lp(rng.normal(size=int(d*SR)),420)*np.sin(np.pi*tt(d)[:int(d*SR)]/d);put(fx,v(8.0),.0,.10);put(fx,v(9.0),6.5,.09)
a=e['caja'][0];put(fx,pop(320),a+.62,.5);put(fx,whoosh(.7,3500),a+1.1,.12)
a,b=e['sel'][0],e['viento'][0]
for q in np.arange(a,e['viento'][1],.0+.55):
    x=tt(.16);put(fx,np.sin(2*np.pi*4300*x)*(np.sin(2*np.pi*31*x)>0)*np.hanning(len(x)),q+float(rng.uniform(0,.3)),.012,float(rng.uniform(-.9,.9)))
put(fx,whoosh(2.4,1500),b+.2,.55);put(fx,lp(rng.normal(size=int(.12*SR)),6000)*np.exp(-tt(.12)*25),b+.58,.5);pas(b+1.0,b+2.3,.11,.22);put(fx,pop(80),b+3.15,1.0);put(fx,pop(70),b+3.3,.9);put(fx,pop(95),b+3.42,.7);x=tt(.5);put(fx,np.sin(2*np.pi*(700*x-600*x*x))*np.exp(-x*5),b+2.45,.12)
a=e['ciu'][0];put(fx,lp(rng.normal(size=int((e['caida'][1]-a)*SR)),260),a,.05)
for q in(1.0,2.6,4.4,5.3):put(fx,np.sin(2*np.pi*1900*tt(.09))*np.hanning(int(.09*SR)),a+q,.05,.5)
a=e['caida'][0];x=tt(2.6);put(fx,np.sin(2*np.pi*(1500*x-240*x*x))*np.sin(np.pi*x/2.6)*(.7+.3*np.sin(2*np.pi*9*x)),a+.4,.05);[put(fx,caj(m),a+3.0+j*.06,.07) for j,m in enumerate((86,90,93))];put(fx,pop(300),a+3.55,.4);put(fx,pop(210),a+5.75,.5);[put(fx,caj(m),a+5.9+j*.09,.06) for j,m in enumerate((81,86,90))]
a=e['car'][0];put(fx,v(e['junta'][1]-a),a,.13);[put(fx,pop(900),q,.10) for q in np.arange(a+.2,e['junta'][1],.45)];pas(a+.3,a+1.6,.2,.14)
a=e['junta'][0];put(fx,whoosh(.8,2600),a+1.0,.14);put(fx,pop(500),a+2.0,.25)
a=e['abre'][0];put(fx,pop(320),a+.52,.5);put(fx,boom()[:int(1.2*SR)],a+.95,.10);put(fx,whoosh(2.0,5000),a+.9,.4)
a,b=e['luz'];x=tt(b-a);put(fx,(lp(rng.normal(size=len(x)),300)*1.5+.35*np.sin(2*np.pi*58*x+2*np.sin(2*np.pi*7*x)))*np.minimum(1,x*2)*np.minimum(1,(b-a-x)*2),a,.12);[pas(a+.2+j*.06,b-.3,.30,.13) for j in range(3)]
a=e['ventana'][0];[put(fx,caj(m),a+2.4+j*.12,.06) for j,m in enumerate((78,81,86,90))]
a=e['abrazo'][0];put(fx,pop(260),a+.1,.4);pas(a+.35,a+1.8,.13,.25);put(fx,pop(110),a+1.9,.5);[put(fx,pop(float(rng.uniform(120,240))),a+1.0+i*.17,.16,float(rng.uniform(-.7,.7))) for i in range(13)]
voz=np.zeros(N);falta=[]
for k,(a,d) in L.items():
    p=f'voces/601/{k}.wav'
    if not os.path.exists(p):falta.append(k);continue
    raw=subprocess.run(['ffmpeg','-loglevel','error','-i',p,'-af','highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout;q=np.frombuffer(raw,np.float32);i=int(a*SR);q=q[:N-i];voz[i:i+len(q)]+=q
ev=np.sqrt(np.convolve(voz**2,np.ones(8820)/8820,'same'));dk=1-.62*np.clip(ev/.05,0,1);bed/=np.abs(bed).max()
fin(bed*dk[:,None]*.55+fx*(1-.4*np.clip(ev/.05,0,1))[:,None]*.8+voz[:,None],D,'601.m4a',1.2);print('601 listo',D,'faltan voces:',falta)
