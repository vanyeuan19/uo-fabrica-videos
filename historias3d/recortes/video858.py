"""858: Luz y la mancha de jamaica, estilo «Recortes». Muse no tuvo cupo para los clips: Luz sale de su hoja oficial (luz/*.png) y la funda, de la foto real.
uso: video858.py hoja t1,t2…  |  video858.py todo   (antes: sonido858.py)"""
import sys,json,subprocess
from dibujos import *
os.makedirs('/tmp/rc',exist_ok=True)
T=json.load(open(AQ+'/tiempos858.json'));D=T['D'];s=T['s'];VA,VD=T['a'],T['d']
fondo={k:hoja(k) for k in('amarillo','cielo','verde','rosa','naranja','noche')}
def luz(n,alto):
    i=cv2.imread(AQ+f'/luz/{n}.png',-1);k=alto/i.shape[0];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_CUBIC if k>1 else cv2.INTER_AREA);c=i[...,:3].astype(np.float32);c=c+(c-cv2.GaussianBlur(c,(0,0),3))*.5
    a=i[...,3:]/255.;return Pieza(np.dstack([np.clip(c*a,0,255),i[...,3]]).astype(np.uint8),16,'blanco',3.2)
def silla(funda=0,mancha=0.):
    """silla de comedor vista de frente; con funda gris de rayitas en zigzag, solo en el asiento"""
    S,c=lienzo(520,900);c.scale(.8125,1);m='7A4320';o='5E3214'
    for x in(70,510):ruta(c,[(x,20),(x+58,20),(x+52,560),(x+4,560)]);pinta(c,m)
    ruta(c,[(60,30),(580,30),(574,110),(66,110)]);pinta(c,m)
    for x in(170,248,326,404):ruta(c,[(x,100),(x+40,100),(x+36,470),(x+4,470)]);pinta(c,o)
    ruta(c,[(80,430),(560,430),(560,486),(80,486)]);pinta(c,m)
    for x in(66,500):ruta(c,[(x,600),(x+72,600),(x+58,888),(x+12,888)]);pinta(c,m)
    p=[(66,486),(574,486),(622,600),(618,680),(22,680),(18,600)]
    c.move_to(80,486);c.line_to(560,486);c.curve_to(600,490,628,590,622,640);c.curve_to(620,690,600,694,560,694);c.line_to(80,694);c.curve_to(40,694,20,690,18,640);c.curve_to(12,590,40,490,80,486);c.close_path()
    if not funda:
        pinta(c,'F3E3C0');c.set_source_rgba(.35,.22,.1,.25);c.set_line_width(5);c.move_to(24,622);c.curve_to(200,640,440,640,618,622);c.stroke()
        if mancha>0:
            c.save();c.translate(330,560);c.scale(mancha,mancha*.55);c.move_to(130,0)
            for i in range(1,25):a=i*math.pi/12;r=118+26*math.sin(i*2.3)+14*math.cos(i*4.1);c.line_to(r*math.cos(a),r*math.sin(a))
            c.close_path();c.restore();pinta(c,'B0123B')
            for x,y,r in((180,590,16),(500,548,13),(470,610,19)):ov(c,x,y,r*mancha,r*mancha*.6,'B0123B')
    else:
        c.save();c.clip_preserve();pinta(c,'9BA0AA');c.set_line_width(9);c.set_line_cap(1)
        for j in range(16):
            for i in range(24):
                x=i*28+(j%2)*14;y=486+j*15;q=1 if (i+j//1)%2 else -1;c.set_source_rgb(*rgb('C9CCD6' if q>0 else 'B4B8C2'));c.move_to(x-9,y-5*q);c.line_to(x+9,y+5*q);c.stroke()
        c.set_source_rgba(.1,.1,.15,.30);c.set_line_width(5);c.move_to(24,622);c.curve_to(200,640,440,640,618,622);c.stroke();c.restore()
    return Pieza(puntos(arr(S),10,.10),14,'blanco')
def vaso(n,k=1.):
    S,c=lienzo(int(300*k),int(420*k));c.scale(k,k)
    ruta(c,[(40,30),(260,30),(232,392),(68,392)]);pinta(c,'E7F3F7');y=70+(1-n)*300;f=lambda y,q:40+28*(y-30)/362+q if q>0 else 260-28*(y-30)/362+q
    ruta(c,[(f(y,12),y),(f(y,-12),y-(0)),(222,380),(78,380)]);pinta(c,'B0123B');c.set_source_rgba(1,1,1,.55);c.set_line_width(12);c.move_to(84,100);c.line_to(98,330);c.stroke();return Pieza(puntos(arr(S),9,.08),12,'blanco')
def gotas():
    S,c=lienzo(220,220)
    for x,y,r in((60,60,30),(130,110,38),(80,170,24),(180,50,18)):c.move_to(x,y-r*1.7);c.curve_to(x+r*1.3,y,x+r*.9,y+r,x,y+r);c.curve_to(x-r*.9,y+r,x-r*1.3,y,x,y-r*1.7);pinta(c,'B0123B')
    return Pieza(arr(S),8,'blanco',sombra=8)
def mano(e):
    """manita de papel que agarra el vaso"""
    S,c=lienzo(230,210);c.translate(115 if e>0 else 115,0);c.scale(e,1)
    for i in range(4):c.save();c.translate(20,44+i*36);c.move_to(-60,-17);c.line_to(52,-17);c.curve_to(76,-17,76,17,52,17);c.line_to(-60,17);c.close_path();c.restore();pinta(c,['D98A5B','E0935F'][i%2])
    c.move_to(-95,30);c.curve_to(-20,14,-10,30,-10,100);c.curve_to(-10,180,-30,190,-95,180);c.close_path();pinta(c,'DC8E5D');return Pieza(puntos(arr(S),9,.10),0,sombra=9)
def foto():
    i=cv2.imread(AQ+'/../../cine/ref/funda-silla-31406.jpg')[440:1130,0:860];k=900/860;i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_CUBIC);h,w=i.shape[:2];return Pieza(np.dstack([i,np.full((h,w),255,np.uint8)]),22,'blanco',sombra=24)
def cinta():S,c=lienzo(260,80);ruta(c,[(6,10),(250,4),(256,70),(10,76)]);c.set_source_rgba(*rgb('amarillo'),.92);c.fill();return Pieza(arr(S),0,sombra=5)
Lpie,Llad=luz('pie',1050),luz('ladeada',1050);Lfel,Lsus,Lris,Lreo=[luz(k,860) for k in('feliz','susto','risa','reojo')]
sl=[silla(0,m) for m in(0,.35,.75,1.05,1.0)];slf=silla(1);vs=[vaso(n) for n in(.92,.72,.55)];vg=vaso(.55,1.35);go=gotas();mi,md=mano(1),mano(-1);ft=foto();ci=cinta()
ups=texto('¡UPS!',330,'rosa','blanco');tit=texto('LA SILLA\nCALLADA',140,'amarillo','tinta');est=rayo('rosa',11,170,300,680);pg=texto('¿?',420,'tinta','blanco');dirc=texto('¡DIRECTORA!',190,'blanco','tinta')
ray=rayos('F98A2B');cod=tira('La funda: ULTRA-YNEF · ultraofertas.mx',40);lg=marca();uni=texto('¡ÚNETE GRATIS!',190,'blanco','tinta');url=tira('ultraofertas.mx/canales',58,'tinta','amarillo');pub=tira('Publicidad · imágenes creadas con IA',28)
SUB=[('Luz… ¿por qué esa silla','está tan callada?','amarillo'),('Eh…','¡está pensando, abuelito!','blanco'),('¡Ya quedó grisecita!','','blanco'),('¡Muy elegante,','la señora silla!','amarillo'),('Ahora sí…','¡con las dos manos!','blanco'),('Eso.','¡Manos de directora!','amarillo'),('Somos UltraOfertas:','buscamos ofertas y te avisamos gratis','blanco')]
SU=[[tira(x,50 if len(x)<30 else 42,q,'tinta') for x in(a,b) if x] for a,b,q in SUB]
R=[Rasgado(k) for k in('derecha','abajo','izquierda','arriba','abajo')]
def cae(t,t0,d=.30):
    u=(t-t0)/d
    if u<0:return 0,0
    if u>=1:v=t-t0-d;return 1+.05*math.exp(-v*9)*math.cos(v*30),0
    return 1+.75*(1-u)**2,14*(1-u)
def ent(t,t0,d=.35):u=min(1,max(0,(t-t0)/d));u-=1;return 1+2.7*u**3+1.7*u*u
def suave(u):u=min(1,max(0,u));return u*u*(3-2*u)
def base(c,q):dx,dy=[(0,0),(9,4),(3,11),(12,7)][q%4];return fondo[c][20+dy:20+dy+H,20+dx:20+dx+W].copy()
def tb(q,k,a=1.):n=math.sin(q*12.9898+k*78.233)*43758.5453;return (n-math.floor(n)-.5)*2*a
def esc1(t,q):
    # Luz trae el vaso, se ladea y cae un chorrito en la silla
    fr=base('amarillo',q);m=0 if t<1.5 else min(4,1+int((t-1.5)*9));pega(fr,sl[m],760,1130,1.02,tb(q,1,.5),1)
    x=300;L=Lpie if t<1.1 else Llad;pega(fr,L if t<1.55 else Lpie,x,1090+tb(q,2,4),1,-2+3*math.sin(t*3),1.1)
    w=suave((t-.75)/.4);n=0 if t<1.1 else 1 if t<1.4 else 2;pega(fr,vs[n],490+70*w,900-60*w,.62,8+62*w-50*suave((t-1.75)/.3),.9)
    if 1.05<t<1.85:u=(t-1.05)/.55;pega(fr,go,690+60*u,960+330*min(1,u)**1.5,.75*(1-.7*max(0,u-1)),q*20,.4)
    k,r=cae(t,0 if t<1.6 else 9);pega(fr,tit,540,365,max(1,k)*(1-suave((t-1.5)/.15)) if t<1.65 else 0,-3+tb(q,3,.8),1.1)
    k,r=cae(t,1.65)
    if k:pega(fr,est,560,400,k*1.05,q*7,.4,.3);pega(fr,ups,560,400,k,-7+r+tb(q,4,1.5),1.2)
    return fr
def esc2(t,q):
    # se para enfrente para taparla; el abuelo pregunta desde fuera de cuadro
    fr=base('cielo',q);v=t-s[1];z=t-VA[1]
    pega(fr,sl[4],560,1010,1.38,tb(q,1,.4),1)
    a=ent(v,.12,.4)
    if z<-.1:
        L=Lsus if v<1.3 else Lreo;pega(fr,L,520-(1-a)*900,880+tb(q,2,3),1.0,2*math.sin(v*4),1.3)
        k,r=cae(v,.55)
        if k:pega(fr,pg,870,380,k*.8,10+r+tb(q,3,2),1)
    else:pega(fr,Lreo if z<.55 else Lfel,520+8*math.sin(z*18)*math.exp(-z*2),880,1.08*(1+.03*math.exp(-z*6)),4*math.sin(z*5),1.3)
    return fr
def esc3(t,q):
    # la funda: foto real pegada con cinta y la silla que se viste
    fr=base('verde',q);v=t-s[2];k,r=cae(v,.05,.34);pega(fr,ft,540,560,k,-2.5+r+tb(q,1,.3),1.5)
    if v>.4:pega(fr,ci,180,212,1,-34,.4);pega(fr,ci,905,190,1,28,.4)
    z=t-VA[3];a=ent(v,.35,.4);f=slf if v>.55 else sl[4];g=6*math.sin(z*9)*math.exp(-z*1.6) if z>0 else 0
    pega(fr,f,770,1200+(1-a)*900,.66*(1+.10*math.exp(-max(0,v-.55)*8)*(v>.55)),g+tb(q,2,.5),1.1)
    a=ent(v,.55,.4);pega(fr,Lfel if z<.1 else Lris,290,1190+(1-a)*900+tb(q,3,3),.60,3*math.sin(v*4),1.1);return fr
def esc4(t,q):
    # vaso con las dos manos, con muchísimo cuidado
    fr=base('rosa',q);v=t-s[3];pega(fr,slf,540,820,1.7,0,1);z=t-VA[4];a=ent(v,.05,.4);u=suave((z-.75)/.5)
    pega(fr,Lsus if z<.7 else Lfel,540,760+(1-a)*900,1.10,1.5*math.sin(v*3),1.3);y=1190+(1-a)*900+tb(q,4,2.5*(1-u));gx=1.5*math.sin(v*9)*(1-u)
    pega(fr,vg,540,y,.92,gx,1);pega(fr,mi,540-190-(1-u)*330,y+20,1.15,gx,.6);pega(fr,md,540+190+(1-u)*330,y+20,1.15,gx,.6);return fr
def esc5(t,q):
    fr=base('naranja',q);v=t-s[4];pega(fr,ray,540,800,1,(q//2)*4,0,0);k,r=cae(v,.05);pega(fr,Lris,540,820,k*1.12,-r+3*math.sin(v*6),1.4)
    k,r=cae(v,.9)
    if k:pega(fr,dirc,540,330,k*.98,-4+r+tb(q,3,.8),1.1)
    return fr
def esc6(t,q):
    fr=base('noche',q);v=t-s[5];a=ent(v,.05);pega(fr,lg,540,330-(1-a)*600,.95,-2+tb(q,1,.5),1.1);k,r=cae(v,.35)
    pega(fr,Lfel if t<VA[7] else Lris,540,1010+(1-ent(v,.15))*900,.86,3*math.sin(v*5),1.2);z=t-VA[7]
    if z>-.1:
        k,r=cae(z,-.1);fr=fr;pega(fr,uni,540,590,k*.86,3+r+tb(q,2,.8),1.1)
    a=ent(v,.6)
    if v>.6:pega(fr,url,540,1580+(1-a)*500,1,-1.5,.8)
    return fr
ES=[(0,esc1),(s[1],esc2),(s[2],esc3),(s[3],esc4),(s[4],esc5),(s[5],esc6)];PASO=.30
def cuadro(t):
    q=int(t*8);i=max(k for k,(a,_) in enumerate(ES) if t>=a-1e-6);fr=ES[i][1](t,q);u=(t-ES[i][0])/PASO
    if i and u<1:fr=R[i-1].une(ES[i-1][1](t,q),fr,suave(min(1,u*1.05)))
    for k,p in enumerate(SU):
        if VA[k]-.05<=t<VA[k]+VD[k]+.22:
            for j,x in enumerate(p):pega(fr,x,540,(1440 if k<6 else 1390)+j*92+(46 if len(p)==1 else 0),min(1,.8+(t-VA[k]+.05)*2),[-1,1][j],.5)
    if s[2]+.3<t<s[5]:pega(fr,cod,540,1640,1,0,.4)
    pega(fr,pub,340,120,1,0,.3,.2);return fr
if __name__=='__main__':
    if sys.argv[1]=='hoja':
        L=[cv2.resize(cuadro(float(x)),(324,576),interpolation=cv2.INTER_AREA) for x in sys.argv[2].split(',')];n=6;L+=[np.zeros_like(L[0])]*(-len(L)%n);cv2.imwrite('/tmp/rc/hoja.jpg',np.vstack([np.hstack(L[i:i+n]) for i in range(0,len(L),n)]),[1,88])
    else:
        P=subprocess.Popen(['ffmpeg','-y','-v','error','-f','rawvideo','-pix_fmt','rgb24','-s',f'{W}x{H}','-r',str(F),'-i','-','-c:v','libx264','-preset','veryfast','-crf','18','-pix_fmt','yuv420p','/tmp/rc/v.tmp.mp4'],stdin=subprocess.PIPE)
        for i in range(int(D*F)):P.stdin.write(cv2.cvtColor(cuadro(i/F),cv2.COLOR_BGR2RGB).tobytes())
        P.stdin.close();assert P.wait()==0;os.replace('/tmp/rc/v.tmp.mp4','/tmp/rc/v.mp4')
