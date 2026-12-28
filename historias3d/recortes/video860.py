"""860: el gato y la avalancha de sartenes, estilo «Recortes». Gato oficial de Muse (gato/*.png) y foto real del organizador.
uso: sonido_rc.py 860 y luego video860.py hoja t1,t2… | foto t salida.jpg | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos860.json'));s=T['s'];VA,VD=T['a'],T['d']
def sarten(col='tinta',mango='cafe',luz_='3A3A55'):
    S,c=lienzo(620,330)
    ruta(c,[(330,120),(600,128),(600,172),(330,180)]);pinta(c,mango);ov(c,578,150,9,9,'crema');ov(c,170,160,155,150,col);ov(c,170,160,122,118,luz_)
    c.set_source_rgba(1,1,1,.30);c.set_line_width(12);c.set_line_cap(1);c.arc(170,160,92,3.5,4.6);c.stroke();return Pieza(puntos(arr(S),10,.10),13,'blanco')
def alacena(abierta):
    S,c=lienzo(900,900);m,o='C98A4B','8E5A2B';ruta(c,[(10,10),(890,10),(890,890),(10,890)]);pinta(c,o)
    if abierta:
        ruta(c,[(50,50),(850,50),(850,850),(50,850)]);pinta(c,'3B2413');ruta(c,[(50,440),(850,440),(850,476),(50,476)]);pinta(c,m)
        for x,e in((10,1),(890,-1)):ruta(c,[(x,10),(x+e*150,70),(x+e*150,830),(x,890)]);pinta(c,m);ruta(c,[(x+e*34,80),(x+e*118,118),(x+e*118,782),(x+e*34,820)]);pinta(c,'B8783C')
    else:
        for x in(40,460):
            ruta(c,[(x,40),(x+400,40),(x+400,860),(x,860)]);pinta(c,m);ruta(c,[(x+52,96),(x+348,96),(x+348,804),(x+52,804)]);pinta(c,'B8783C');ruta(c,[(x+72,116),(x+328,116),(x+328,784),(x+72,784)]);pinta(c,m)
        for x in(404,496):ov(c,x,450,17,44,'amarillo')
    return Pieza(puntos(arr(S),11,.10),14,'blanco',sombra=22)
def corbata():
    S,c=lienzo(300,170);ruta(c,[(150,85),(14,14),(22,156)]);pinta(c,'rosa');ruta(c,[(150,85),(286,14),(278,156)]);pinta(c,'rosa');ov(c,150,85,32,36,'B3163F');return Pieza(puntos(arr(S),8,.12),9,'blanco',sombra=9)
def globo():
    S,c=lienzo(560,360);ov(c,280,160,262,148,'blanco');ruta(c,[(180,276),(290,290),(150,352)]);pinta(c,'blanco')
    for x in(150,280,410):ov(c,x,160,30,30,'tinta')
    return Pieza(arr(S),0,sombra=14)
def foto():
    i=cv2.imread(AQ+'/../../cine/ref/organizador-sartenes-31641.jpg')[0:880,20:900];i=cv2.resize(i,(930,930),interpolation=cv2.INTER_CUBIC);return Pieza(np.dstack([i,np.full(i.shape[:2],255,np.uint8)]),22,'blanco',sombra=24)
def cinta():S,c=lienzo(260,80);ruta(c,[(6,10),(250,4),(256,70),(10,76)]);c.set_source_rgba(*rgb('amarillo'),.92);c.fill();return Pieza(arr(S),0,sombra=5)
G=lambda n,al,**k:recorte(f'gato/{n}.png',al,**k)
Gf,Gs,Gc=G('frente',900),G('susto',900),G('camina',900);Gof=G('ofendido',900,y1=.80);Pf,Ps=G('frente',1150,y1=.56),G('susto',1150,y1=.56)
al,aa=alacena(0),alacena(1);SA=[sarten(),sarten('C9CCD6','tinta','E9EBF2'),sarten('E4236F','tinta','F37AA4'),sarten('0F9A7F','cafe','3FC4A8')];ft,ci,co,gl=foto(),cinta(),corbata(),globo()
cl=[texto(x,n,'amarillo','tinta') for x,n in(('¡CLANC!',230),('¡PUM!',210),('¡TILÍN!',190))];est=rayo('naranja',11,190,330,740);tit=texto('LA ALACENA\nESCANDALOSA',138,'blanco','tinta');shh=texto('SHHH…',230,'crema','tinta');chi=texto('¿Y EL CHISME?',165,'blanco','tinta')
ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('El organizador: ULTRA-YWSW · ultraofertas.mx',36)
def esc1(t,q):
    # la alacena brinca sola; el gato exige nombres
    fr=base('cielo',q);g=math.exp(-t*1.1);x=26*math.sin(t*47)*g;pega(fr,al,540+x,760-abs(18*math.sin(t*31))*g,1,1.8*math.sin(t*39)*g,1.3)
    k,r=cae(t,.0,.22)
    for j,(t0,X,Y,z) in enumerate(((-.15,300,640,-9),(.42,770,800,8),(.82,420,1010,-5))):
        k,r=cae(t,t0-.12,.18)
        if k and t<1.75:pega(fr,est,X,Y,k*.62,q*9+j*40,.3,.25);pega(fr,cl[j],X,Y,k*.72,z+r+tb(q,j,2),1.1)
    v=t-VA[0]
    if t>.95:pega(fr,Gs if v<1.75 else Gf,540,1290+(1-ent(t,.95,.32))*900+tb(q,7,2),.98*(1+.03*math.exp(-max(0,v-1.75)*7)*(v>1.75)),2*math.sin(v*5),1.4)
    k,r=cae(t,-.3);pega(fr,tit,540,330,k*.88,-3+tb(q,3,.7),1.1);return fr
CA=[(230,1235,-24,0),(820,1265,17,2),(560,1190,200,1),(300,1075,158,3),(790,1090,-38,1),(560,1040,12,0)]
def esc2(t,q):
    # se abre y cae todo; él estaba supervisando
    fr=base('amarillo',q);v=t-s[1];pega(fr,aa,540,690,1,.8*math.sin(v*24)*math.exp(-v*3),1.3)
    for j,(X,Y,z,n) in enumerate(CA):
        u=(v-.08-.10*j)/.34
        if u>0:y=Y if u>=1 else 520+(Y-520)*u*u;b=0 if u<1 else 46*abs(math.sin((u-1)*5))*math.exp(-(u-1)*1.9);pega(fr,SA[n],X,y-b,.92,z+(0 if u>=1 else (1-u)*150)+b*.1,1.1)
    a=ent(v,.62,.38);pega(fr,Gof,600+(1-a)*900,1010,1.0,1.5*math.sin(v*4),1.4);return fr
def pf(fr,v,q,y=640):
    k,r=cae(v,.05,.34);pega(fr,ft,540,y,k*.97,-2+r+tb(q,1,.25),1.5)
    if v>.4:pega(fr,ci,170,y-420,1,-34,.4);pega(fr,ci,912,y-440,1,28,.4)
def esc3(t,q):
    fr=base('verde',q);v=t-s[2];pf(fr,v,q);a=ent(v,.5,.4);z=t-VA[2];pega(fr,Gs if z<1.1 else Gf,300,1290+(1-a)*900+tb(q,3,2),.80,2.5*math.sin(v*4),1.3);return fr
def esc4(t,q):
    # desfila con corbata frente al mueble
    fr=base('rosa',q);v=t-s[3];pf(fr,v+1,q);x=1420-900*suave(v/2.1);p=v*9 if v<2.1 else 19;y=1210-16*abs(math.sin(p));g=2.2*math.sin(p);pega(fr,Gc,x,y,.80,g,1.4)
    pega(fr,co,x-232,y-112,.62,g-10,.6);return fr
def esc5(t,q):
    fr=base('noche',q);v=t-s[4];pega(fr,ran,540,900,1,3*v,0,0);pega(fr,al,540,470,.66,0,1.2);k,r=cae(v,.12)
    if k:pega(fr,shh,540,440,k*.95,-6+r+tb(q,2,.6),1.1)
    x=440+(34*math.sin(v*2.6));pega(fr,Ps,x,1190+(1-ent(v,.05))*900,1.0,3*math.sin(v*2.6),1.4);return fr
def esc6(t,q):
    fr=base('naranja',q);v=t-s[5];pega(fr,ray,540,900,1,(q//2)*4,0,0);k,r=cae(v,.05);pega(fr,Pf,540,1080,k*1.05,-r+2.5*math.sin(v*6),1.4);k,r=cae(v,.55)
    if k:pega(fr,chi,540,430,k,-4+r+tb(q,3,.8),1.1)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Gf,Gs,1010,.76)
SUB=[('¿Quién organizó este escándalo?','¡Exijo nombres!','amarillo'),('A mí no me miren…','yo estaba supervisando.','amarillo'),('Todas paraditas.','¡Qué educación tan repentina!','amarillo'),('Este orden…','sí combina con mi porte.','amarillo'),('Mmm…','qué silencio tan sospechoso.','amarillo'),('¡Ya extraño','el chisme!','amarillo'),('Somos UltraOfertas, la comunidad','que comparte ofertas y cupones','blanco')]
corre('860',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[2]+.4,s[6]))
