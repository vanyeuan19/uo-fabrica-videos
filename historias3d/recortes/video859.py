"""Muestra 859: audífonos con estilo «Recortes». uso: video859.py hoja t1,t2…  |  video859.py todo"""
import sys,json,subprocess
from dibujos import *
T=json.load(open(AQ+'/tiempos859.json'));D=T['D'];t1,t2,t3,t4,t5,t6,t7,t8=T['t']
fondo={k:hoja(k) for k in('amarillo','noche','verde','rosa','naranja')}
fel=perro(1,1);per=[perro(0),perro(1)];lic=[licuadora(k) for k in range(3)];cam=[camion(k) for k in range(3)];est=[rayo('rosa'),rayo('cielo'),rayo('verde')]
aud=producto(AQ+'/audifonos-31792.jpg',980)
gu=texto('¡GUAU!',190,'blanco','tinta');rr=texto('RRRRRR',180,'rosa');gas=texto('¡EL GAAAS!',215,'blanco','tinta')
baja=texto('BAJAN\nEL RUIDO',250,'amarillo','tinta');num={k:texto(str(k),640,'crema','tinta',18,1.2) for k in(5,10,15,20,25,30,35,40,45,50)}
hor=texto('HORAS',250,'amarillo','tinta');canc=tira('con la cancelación prendida',47,'tinta','crema');bat=pila();fic=[ficha(64,166,['amarillo','naranja'][k%2]) for k in range(10)]
rel=reloj();ag=aguja(235,26,'rosa');mi=texto('10 MIN',230,'crema','tinta');mas=texto('+4 HORAS',260,'amarillo','tinta');olv=texto('¿SIN PILA?',190,'blanco','tinta')
ray=rayos('F98A2B');eti=etiqueta('$1,399');nom=tira('Skullcandy Hesh 540 ANC',48);lg=marca();uni=texto('ÚNETE\nGRATIS',270,'blanco','tinta');url=tira('ultraofertas.mx/canales',58,'tinta','amarillo');pub=tira('Publicidad',27)
R=[Rasgado(k) for k in('abajo','derecha','arriba','izquierda','abajo')]
def cae(t,t0,d=.30):
    """entra grande y se asienta de golpe: (escala, giro, visible)"""
    u=(t-t0)/d
    if u<0:return 0,0
    if u>=1:v=t-t0-d;return 1+.05*math.exp(-v*9)*math.cos(v*30),0
    return 1+.75*(1-u)**2,14*(1-u)
def ent(t,t0,d=.35):u=min(1,max(0,(t-t0)/d));u-=1;return 1+2.7*u**3+1.7*u*u
def suave(u):u=min(1,max(0,u));return u*u*(3-2*u)
def base(c,q):
    dx,dy=[(0,0),(9,4),(3,11),(12,7)][q%4];return fondo[c][20+dy:20+dy+H,20+dx:20+dx+W].copy()
def tb(q,k,a=1.):n=math.sin(q*12.9898+k*78.233)*43758.5453;return (n-math.floor(n)-.5)*2*a
def ruidos(t,q,f=1.,fr=None):
    fr=base('amarillo',q) if fr is None else fr
    def uno(t0,e0,p,x,y,g,s,tx,xt,yt,gt,k,gr=None,t9=0):
        m=1.
        if gr:u=1-suave((t-t9+.05)/.22);X,Y,S_,XT,YT,m=gr;x+=(X-x)*u;y+=(Y-y)*u;s+=(S_-s)*u;xt+=(XT-xt)*u;yt+=(YT-yt)*u;m=1+(m-1)*u
        e,r=cae(t,t0)
        if not e:return
        z=1+.035*tb(q,k);pega(fr,e0,x,y,e*1.14*s*(1+.05*tb(q,k+5)),q*9+k*30,.3,.25);pega(fr,p,x+tb(q,k,7*f),y+tb(q,k+1,7*f),e*s*z,g+r+tb(q,k+2,2.6*f),1.2);e,r=cae(t,t0+.12)
        if e:pega(fr,tx,xt+tb(q,k+3,9*f),yt+tb(q,k+4,9*f),e*m,gt-r+tb(q,k+6,2*f),.9)
    uno(t1,est[0],per[q//2%2],330,600,7,.98,gu,735,400,-9,1,(540,1010,1.55,560,440,1.5),t2);uno(t2,est[1],lic[q%3],800,915,-6,.86,rr,385,1000,8,2,(650,1220,1.15,440,1530,1.1),t3);uno(t3,est[2],cam[q%3],520,1330,3,.98,gas,560,1575,-4,3)
    return fr
def esc2(t,q):
    fr=base('noche',q);v=t-t4
    # los ruidos se apagan: chiquitos, hacia el centro, detrás de los audífonos
    u=suave(v/.9);e=1-u
    if e>.02:
        for p,x,y,s in((per[0],330,600,.98),(lic[0],800,915,.86),(cam[0],520,1330,.98)):pega(fr,p,x+(540-x)*u,y+(800-y)*u,s*e,u*40,.8)
    k,r=cae(v,.10,.34);b=1+.012*math.sin(v*5)
    if k:pega(fr,aud,540+tb(q,1,1.5),770+tb(q,2,1.5),k*b*.98,-r+2*math.sin(v*1.7),1.6)
    k=ent(v,.62)
    if v>.62:pega(fr,baja,540,1395+(1-k)*500,1,3*(1-k)+tb(q,3,.7),.9)
    return fr
def esc3(t,q):
    fr=base('verde',q);v=t-t5;u=suave((v-.15)/1.5);n=max(5,5*int(u*10+.01));k=1+.06*tb(q,1)*(1 if n<50 else .1);w=v-1.65;g=1+(.13*math.exp(-w*7)*math.cos(w*22) if w>0 else 0)
    pega(fr,num[n],540,610,k*g,tb(q,2,3 if n<50 else .8),1.3)
    a=ent(v,.35)
    if v>.35:pega(fr,hor,540+(1-a)*900,1075,1,-3+tb(q,3,.6),.9)
    pega(fr,bat,540,1330,1,-2,.6)
    for i in range(n//5):
        z,r=cae(v,.15+1.5*(i+.4)/10*.96,.12);pega(fr,fic[i],188+i*75.5,1343-i*2.6,max(z,1) if z else 1,tb(i,9,3),.5)
    a=ent(v,1.7)
    if v>1.7:pega(fr,canc,540,1515+(1-a)*420,1,1.5,.6)
    return fr
def esc4(t,q):
    fr=base('rosa',q);v=t-t6;w=t-T['t6b']
    a=ent(v,.05)
    if w<0:pega(fr,rel,540,810+(1-a)*900,1.22,tb(q,2,1),1.3);pega(fr,ag,540,810+(1-a)*900,1.22,0,.6);pega(fr,olv,540,1400,ent(v,.3) if v>.3 else 0,-4+tb(q,3,.8),.9)
    else:
        u=suave(w/.75);x=540;y=810-suave((w-1.05)/.35)*180;e=1.22-suave((w-1.05)/.35)*.30
        pega(fr,rel,x,y,e,tb(q,2,1),1.3);pega(fr,ag,x,y,e,-60*u,.6);z=t-T['t6c']
        k=ent(w,0,.3);pega(fr,mi,540,1400-suave((w-1.05)/.35)*210,k*(1-.12*suave((w-1.05)/.35)),-3+tb(q,3,.6),.9)
        if z>0:k,r=cae(z,0);pega(fr,mas,540,1455,k*1.06,4+r+tb(q,4,.8),1.1)
    return fr
def esc5(t,q):
    fr=base('naranja',q);v=t-t7;pega(fr,ray,540,720,1,(q//2)*4,.0,0);k,r=cae(v,.08);pega(fr,aud,560,690,k*.86*(1+.012*math.sin(v*5)),-r+4*math.sin(v*1.6),1.5)
    a=ent(v,.35)
    if v>.35:pega(fr,nom,540,1165+(1-a)*600,1,-1.5,.6)
    k,r=cae(v,.62)
    if k:pega(fr,eti,540,1420,k*.98,-5+r+tb(q,3,.6),1.3)
    return fr
def esc6(t,q):
    fr=base('noche',q);v=t-t8;a=ent(v,.05);pega(fr,lg,540,500-(1-a)*600,1.0,-2+tb(q,1,.5),1.1);k,r=cae(v,.3)
    if k:pega(fr,uni,540,960,k,3+r+tb(q,2,.8),1.1)
    a=ent(v,.6)
    if v>1.1:pega(fr,fel,540,1690+(1-ent(v,1.1))*500,.85,3*math.sin(v*6),1)
    if v>.6:pega(fr,url,540,1335+(1-a)*600,1,-1.5,.8)
    return fr
ES=[(t1,ruidos),(t4,esc2),(t5,esc3),(t6,esc4),(t7,esc5),(t8,esc6)];PASO=.34
def cuadro(t):
    q=int(t*8);i=max(k for k,(a,_) in enumerate(ES) if t>=a-1e-6 or k==0);fr=ES[i][1](t,q);u=(t-ES[i][0])/PASO
    if i and u<1:fr=R[i-1].une(ES[i-1][1](t,q),fr,suave(min(1,u*1.05)))
    pega(fr,pub,930,215,1,0,.3,.2);return fr
if __name__=='__main__':
    if sys.argv[1]=='hoja':
        L=[cv2.resize(cuadro(float(x)),(432,768),interpolation=cv2.INTER_AREA) for x in sys.argv[2].split(',')];n=4;L+=[np.zeros_like(L[0])]*(-len(L)%n);cv2.imwrite('/tmp/rc/hoja.jpg',np.vstack([np.hstack(L[i:i+n]) for i in range(0,len(L),n)]),[1,88])
    else:
        P=subprocess.Popen(['ffmpeg','-y','-v','error','-f','rawvideo','-pix_fmt','rgb24','-s',f'{W}x{H}','-r',str(F),'-i','-','-c:v','libx264','-preset','veryfast','-crf','18','-maxrate','11M','-bufsize','16M','-pix_fmt','yuv420p','/tmp/rc/v.tmp.mp4'],stdin=subprocess.PIPE)
        for i in range(int(D*F)):P.stdin.write(cv2.cvtColor(cuadro(i/F),cv2.COLOR_BGR2RGB).tobytes())
        P.stdin.close();assert P.wait()==0;os.replace('/tmp/rc/v.tmp.mp4','/tmp/rc/v.mp4')
