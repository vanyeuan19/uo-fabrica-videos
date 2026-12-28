"""Lo que comparten los «Recortes» de personaje (860 en adelante): cargar recortes, subtítulos, cierre y grabado. Cada video define ES=[(inicio,escena)] y llama corre(...)."""
import sys,json,subprocess
from dibujos import *
os.makedirs('/tmp/rc',exist_ok=True)
fondo={k:hoja(k) for k in('amarillo','cielo','verde','rosa','naranja','noche')}
def recorte(f,alto,y0=0.,y1=1.,orilla=15,nit=.5,espejo=False):
    i=cv2.imread(AQ+'/'+f,-1);h=i.shape[0];i=i[int(h*y0):int(h*y1)];i=i[:,::-1] if espejo else i
    k=alto/i.shape[0];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_CUBIC if k>1 else cv2.INTER_AREA);c=i[...,:3].astype(np.float32);c=c+(c-cv2.GaussianBlur(c,(0,0),3))*nit
    a=i[...,3:]/255.;return Pieza(np.dstack([np.clip(c*a,0,255),i[...,3]]).astype(np.uint8),orilla,'blanco',3.2)
def cae(t,t0,d=.30):
    u=(t-t0)/d
    if u<0:return 0,0
    if u>=1:v=t-t0-d;return 1+.05*math.exp(-v*9)*math.cos(v*30),0
    return 1+.75*(1-u)**2,14*(1-u)
def ent(t,t0,d=.35):u=min(1,max(0,(t-t0)/d));u-=1;return 1+2.7*u**3+1.7*u*u
def suave(u):u=min(1,max(0,u));return u*u*(3-2*u)
def base(c,q):dx,dy=[(0,0),(9,4),(3,11),(12,7)][q%4];return fondo[c][20+dy:20+dy+H,20+dx:20+dx+W].copy()
def tb(q,k,a=1.):n=math.sin(q*12.9898+k*78.233)*43758.5453;return (n-math.floor(n)-.5)*2*a
lg=marca();uni=texto('¡ÚNETE GRATIS!',190,'blanco','tinta');url=tira('ultraofertas.mx/canales',58,'tinta','amarillo');pub=tira('Publicidad · imágenes creadas con IA',28)
def cierre(fr,v,z,q,a,b,y=1010,e=.86):
    """v = segundos en la escena, z = segundos desde la invitación; a, b = personaje antes y después"""
    k=ent(v,.05);pega(fr,lg,540,330-(1-k)*600,.95,-2+tb(q,1,.5),1.1);pega(fr,a if z<0 else b,540,y+(1-ent(v,.15))*900,e,2.5*math.sin(v*5),1.2)
    if z>-.1:k,r=cae(z,-.1);pega(fr,uni,540,590,k*.86,3+r+tb(q,2,.8),1.1)
    if v>.6:pega(fr,url,540,1580+(1-ent(v,.6))*500,1,-1.5,.8)
    return fr
def corre(ID,T,ES,SUB,cod,lados=('derecha','abajo','izquierda','arriba','abajo','derecha'),cod_en=(0,1),PASO=.30):
    D=T['D'];VA,VD=T['a'],T['d'];SU=[[tira(x,50 if len(x)<27 else 42,q,'tinta') for x in(a,b) if x] for a,b,q in SUB];R=[Rasgado(k) for k in lados]
    def cuadro(t):
        q=int(t*8);i=max(k for k,(a,_) in enumerate(ES) if t>=a-1e-6);fr=ES[i][1](t,q);u=(t-ES[i][0])/PASO
        if i and u<1:fr=R[i-1].une(ES[i-1][1](t,q),fr,suave(min(1,u*1.05)))
        for k,p in enumerate(SU):
            if VA[k]-.05<=t<min(VA[k]+VD[k]+.22,VA[k+1]-.05 if k+1<len(VA) else D):
                for j,x in enumerate(p):pega(fr,x,540,(1440 if k<6 else 1390)+j*92+(46 if len(p)==1 else 0),min(1,.8+(t-VA[k]+.05)*2),[-1,1][j],.5)
        if cod_en[0]<t<cod_en[1] and sys.argv[1]!='foto':pega(fr,cod,540,1640,1,0,.4)
        pega(fr,pub,340,120,1,0,.3,.2);return fr
    if sys.argv[1]=='hoja':
        L=[cv2.resize(cuadro(float(x)),(324,576),interpolation=cv2.INTER_AREA) for x in sys.argv[2].split(',')];n=6;L+=[np.zeros_like(L[0])]*(-len(L)%n);cv2.imwrite(f'/tmp/rc/hoja{ID}.jpg',np.vstack([np.hstack(L[i:i+n]) for i in range(0,len(L),n)]),[1,88])
    elif sys.argv[1]=='foto':cv2.imwrite(sys.argv[3],cuadro(float(sys.argv[2])),[1,95])
    else:
        V=f'/tmp/rc/v{ID}.mp4';P=subprocess.Popen(['ffmpeg','-y','-v','error','-f','rawvideo','-pix_fmt','rgb24','-s',f'{W}x{H}','-r',str(F),'-i','-','-c:v','libx264','-preset','veryfast','-crf','18','-pix_fmt','yuv420p',V],stdin=subprocess.PIPE)
        for i in range(int(D*F)):P.stdin.write(cv2.cvtColor(cuadro(i/F),cv2.COLOR_BGR2RGB).tobytes())
        P.stdin.close();assert P.wait()==0
        subprocess.run(['ffmpeg','-y','-v','error','-i',V,'-i',f'/tmp/rc/{ID}.m4a','-map','0:v','-map','1:a','-af','loudnorm=I=-12.5:TP=-1.5:LRA=9,aresample=44100,volume=1.0dB,alimiter=limit=0.80:level=false','-c:v','libx264','-preset','medium','-crf','20','-maxrate','4600k','-bufsize','7M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-movflags','+faststart','-t',str(D),AQ+f'/../../salida-3d/{ID}.mp4'],check=True);print(ID,round(os.path.getsize(AQ+f'/../../salida-3d/{ID}.mp4')/1e6,1),'MB')
