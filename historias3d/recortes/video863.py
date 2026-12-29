"""863: Luz y el hotel de las tazas, estilo «Recortes». Luz sale de su hoja oficial (luz/*.png) y la caja, de la foto real (cine/ref/caja-escurridora-32123.jpg).
uso: sonido_rc.py 863 y luego video863.py hoja t1,t2… | foto t salida.jpg | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos863.json'));s=T['s'];VA,VD=T['a'],T['d']
def letras(c,t,x,y,n,col='tinta',f='Anton',peso=0,centro=True):
    c.select_font_face(f,0,peso);c.set_font_size(n);e=c.text_extents(t);c.move_to(x-(e.x_advance/2 if centro else 0),y);c.set_source_rgb(*rgb(col));c.show_text(t)
def estrella(c,x,y,r,col='amarillo'):ruta(c,[(x+(r if i%2==0 else r*.45)*math.sin(i*math.pi/5),y-(r if i%2==0 else r*.45)*math.cos(i*math.pi/5)) for i in range(10)]);pinta(c,col)
def taza(cara=1,llave=0,cafe=0):
    S,c=lienzo(620,560);a='cielo'
    c.set_source_rgb(*rgb(a));c.set_line_width(46);c.arc(430,300,98,-1.35,1.35);c.stroke()
    c.move_to(80,130);c.line_to(450,130);c.curve_to(450,360,420,500,350,510);c.line_to(180,510);c.curve_to(110,500,80,360,80,130);c.close_path();pinta(c,a);ov(c,265,130,185,46,'4FA9CC');ov(c,265,136,162,34,'5E3214' if cafe else '2E7D9E')
    ruta(c,[(84,196),(446,196),(444,226),(86,226)]);pinta(c,'blanco')
    if cara:
        for x in(200,330):
            if cara==2:c.set_source_rgb(*rgb('tinta'));c.set_line_width(10);c.set_line_cap(1);c.arc(x,310,24,.3,2.84);c.stroke()
            else:ov(c,x,316,20,24,'tinta');ov(c,x+6,307,7,7,'blanco')
        for x in(158,372):ov(c,x,362,24,15,'F2A0B4')
        c.set_source_rgb(*rgb('tinta'));c.set_line_width(10);c.set_line_cap(1);c.arc(265,356,34,.35,2.79);c.stroke()
    if llave:c.set_source_rgb(*rgb('tinta'));c.set_line_width(6);c.move_to(500,360);c.line_to(520,420);c.stroke();ruta(c,[(478,414),(576,404),(586,516),(488,526)]);pinta(c,'amarillo');letras(c,'7',532,500,76)
    return Pieza(puntos(arr(S),9,.10),13,'blanco')
def hueco():
    """repisa con el lugar vacío de la taza"""
    S,c=lienzo(1000,560);ruta(c,[(10,430),(990,430),(990,500),(10,500)]);pinta(c,'C98A4B');ruta(c,[(10,500),(990,500),(970,528),(30,528)]);pinta(c,'8E5A2B')
    for x,q in((60,'E4236F'),(730,'0F9A7F')):
        c.set_source_rgb(*rgb(q));c.set_line_width(26);c.arc(x+168,320,42,-1.4,1.4);c.stroke();ruta(c,[(x,230),(x+170,230),(x+156,430),(x+14,430)]);pinta(c,q);ruta(c,[(x+3,268),(x+167,268),(x+165,290),(x+5,290)]);pinta(c,'blanco')
    c.set_source_rgb(*rgb('tinta'));c.set_line_width(10);c.set_dash([26,18]);ruta(c,[(370,190),(610,190),(592,424),(388,424)]);c.stroke();c.arc(612,300,56,-1.4,1.4);c.stroke();c.set_dash([]);letras(c,'?',490,384,190,'rosa');return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=22)
def letrero():
    S,c=lienzo(860,300);ruta(c,[(10,14),(850,6),(846,290),(16,294)]);pinta(c,'rosa');ruta(c,[(30,34),(830,27),(827,270),(35,274)]);pinta(c,'noche');letras(c,'HOTEL LUZ',430,176,138,'amarillo')
    for i in range(5):estrella(c,250+i*90,230,28)
    return Pieza(puntos(arr(S),11,.08),13,'blanco',sombra=20)
def foto():
    i=cv2.imread(AQ+'/../../cine/ref/caja-escurridora-32123.jpg')[330:1200,20:890];i=cv2.resize(i,(940,940),interpolation=cv2.INTER_CUBIC);return Pieza(np.dstack([i,np.full(i.shape[:2],255,np.uint8)]),22,'blanco',sombra=24)
def flecha(col):
    S,c=lienzo(300,220);c.set_source_rgb(*rgb(col));c.set_line_width(30);c.set_line_cap(1);c.move_to(30,40);c.curve_to(60,150,150,170,210,150);c.stroke();ruta(c,[(200,92),(286,138),(204,206)]);pinta(c,col);return Pieza(arr(S),9,'blanco',sombra=9)
def mostrador():
    S,c=lienzo(1040,470);ruta(c,[(10,10),(1030,10),(1030,84),(10,84)]);pinta(c,'8E5A2B');ruta(c,[(40,84),(1000,84),(1000,460),(40,460)]);pinta(c,'0F9A7F');ruta(c,[(180,140),(860,140),(860,300),(180,300)]);pinta(c,'crema');letras(c,'RECEPCIÓN',520,262,118);return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=22)
def campana():S,c=lienzo(260,190);c.arc(130,150,104,math.pi,0);c.close_path();pinta(c,'amarillo');ruta(c,[(12,146),(248,146),(248,178),(12,178)]);pinta(c,'tinta');ov(c,130,36,20,20,'tinta');return Pieza(puntos(arr(S),8,.12),11,'blanco')
def cuenta():
    S,c=lienzo(720,830);p=[(10,10),(710,10)]+[(710-i*50,(820 if i%2 else 790)) for i in range(15)];ruta(c,p);pinta(c,'blanco');letras(c,'LA CUENTA',360,140,118);c.set_source_rgb(*rgb('tinta'));c.set_line_width(6);c.set_dash([18,12]);c.move_to(50,180);c.line_to(670,180);c.stroke();c.set_dash([])
    letras(c,'Un abrazo',60,290,58,f='Poppins',peso=1,centro=False);letras(c,'Dos galletas',60,470,58,f='Poppins',peso=1,centro=False);letras(c,'(imaginarias)',60,540,46,'rosa','Poppins',1,False);c.set_dash([18,12]);c.set_source_rgb(*rgb('tinta'));c.move_to(50,620);c.line_to(670,620);c.stroke();letras(c,'Propina: una sonrisa',360,706,48,f='Poppins',peso=1);return Pieza(puntos(arr(S),11,.05),8,'blanco',sombra=20)
def corazon():S,c=lienzo(220,200);c.move_to(110,190);c.curve_to(-60,80,30,-30,110,50);c.curve_to(190,-30,280,80,110,190);pinta(c,'rosa');return Pieza(puntos(arr(S),8,.12),11,'blanco')
def galleta():
    """imaginaria: solo el contorno"""
    S,c=lienzo(210,210);ov(c,105,105,92,92,'FFF3D6');c.set_source_rgb(*rgb('cafe'));c.set_line_width(9);c.set_dash([18,13]);c.arc(105,105,88,0,6.28);c.stroke();c.set_dash([])
    for i in range(5):ov(c,105+(18+i*9)*math.cos(i*2.4),105+(18+i*9)*math.sin(i*2.4),9,9,'cafe')
    return Pieza(arr(S),0,sombra=8)
def vapor(k):
    S,c=lienzo(320,260);c.set_source_rgba(1,1,1,.92);c.set_line_width(24);c.set_line_cap(1)
    for i in range(3):x=70+i*90;w=26*(1 if (i+k)%2 else -1);c.move_to(x,240);c.curve_to(x+w,180,x-w,110,x+w*.4,30);c.stroke()
    return Pieza(arr(S),0,sombra=4)
def star():S,c=lienzo(210,210);estrella(c,105,110,100);return Pieza(puntos(arr(S),8,.12),11,'blanco')
L=lambda n,al:recorte(f'luz/{n}.png',al)
Llad=L('ladeada',980);Lfel,Lris,Lreo,Lsus=[L(k,860) for k in('feliz','risa','reojo','susto')]
ca=recorte('caja-32123.png',800,nit=.35);hu,le,ft,mo,cp,cu,co,ga,es=hueco(),letrero(),foto(),mostrador(),campana(),cuenta(),corazon(),galleta(),star();ta,tl,tc=taza(2,1),taza(1,1),taza(1,0,1);va=[vapor(0),vapor(1)];f1,f2=flecha('rosa'),flecha('naranja')
tit=texto('EL HOTEL\nDE LAS TAZAS',160,'blanco','tinta');ding=texto('¡DING!',180,'amarillo','tinta');e1=tira('techo que se abre',50,'tinta','amarillo');e2=tira('vista al fregadero',50,'tinta','amarillo');ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('La caja escurridora: ULTRA-ZBVA · ultraofertas.mx',34)
def esc1(t,q):
    # falta una taza en la repisa; Luz se hace la distraída
    fr=base('amarillo',q);k,r=cae(t,-.3);pega(fr,hu,540,850,1,1.4*math.sin(t*20)*math.exp(-t*3),1.4);pega(fr,tit,540,350,k*.88,-3+tb(q,3,.7),1.1)
    pega(fr,Lreo,700,1330+(1-ent(t,.12,.4))*900,.70,2.2*math.sin(t*3.4),1.3);return fr
def esc2(t,q):
    fr=base('noche',q);v=t-s[1];pega(fr,ran,540,820,1,(q//2)*3,0,0);k,r=cae(v,.02,.26);pega(fr,ca,540,840,k*.92,r*.6,1.5);k,r=cae(v,.34);pega(fr,le,540,340,k*.98,-2+r+tb(q,1,.5),1.3)
    P=sys.argv[1]=='foto';pega(fr,Lfel,215 if P else 270,1090 if P else 1330+(1-ent(v,.5,.4))*900,.50 if P else .62,3*math.sin(v*5),1.2);k,r=cae(v,.95);pega(fr,tl,850,1285,k*.52,6+r+3*math.sin(v*6),1.2);return fr
def esc3(t,q):
    # en la foto real se ven las dos cosas: la tapa y el fregadero
    fr=base('verde',q);v=t-s[2];z=(t-VA[2])/VD[2];k,r=cae(v,.03,.3);pega(fr,ft,540,790,k*.98,-1+r*.5,1.5);k,r=cae(z,.10,.1)
    if k:pega(fr,e1,540,268,k*1.1,-2+r,.9);pega(fr,f1,690,372,k*.62,-95,.8)
    k,r=cae(z,.58,.1)
    if k:pega(fr,e2,330,1325,k*1.0,2+r,.9);pega(fr,f2,300,1212,k*.60,85,.8)
    pega(fr,Lris if z>.55 else Lfel,850,1330+(1-ent(v,.3,.4))*900,.50,3*math.sin(v*5),1.2);return fr
def esc4(t,q):
    fr=base('rosa',q);v=t-s[3];pega(fr,Lreo,560,800+(1-ent(v,.02))*300,.92,2*math.sin(v*4),1.2);pega(fr,mo,540,1190,1,0,1.4);pega(fr,cp,240,915,.82,5*math.sin(v*40)*math.exp(-abs(v-.3)*4),1);pega(fr,ta,870,860,.56,2*math.sin(v*3),1.1);k,r=cae(v,.18,.2)
    if k:pega(fr,ding,300,440,k*.85,-7+r+tb(q,2,1.4),1.1)
    return fr
def esc5(t,q):
    fr=base('cielo',q);v=t-s[4];z=(t-VA[4])/VD[4];pega(fr,cu,600,590+(1-ent(v,.03))*-900,.98,2+tb(q,1,.3),1.4);pega(fr,Llad,205,1235+(1-ent(v,.1))*900,.62,2*math.sin(v*4.5),1.3)
    k,r=cae(z,.30,.08);pega(fr,co,820,495,k*.8,r+6*math.sin(v*6),1);
    for j in(0,1):
        k,r=cae(z,.62+.07*j,.08);pega(fr,ga,760+j*140,670+j*24,k*.72,r+tb(q,j,2),1)
    return fr
def esc6(t,q):
    # por fin, el café; y cinco estrellas
    fr=base('naranja',q);v=t-s[5];z=(t-VA[5])/VD[5];pega(fr,ray,540,850,1,(q//2)*4,0,0);k,r=cae(v,.03);pega(fr,tc,380,960,k*1.02,r+1.5*math.sin(v*5),1.4);pega(fr,va[(q//2)%2],345,585-6*(q%2),.95*min(1,v*3),0,.2);pega(fr,Lris,800,1300+(1-ent(v,.15))*900,.62,3*math.sin(v*6),1.2)
    for j in range(5):
        k,r=cae(z,.42+.075*j,.09);pega(fr,es,170+j*185,360-30*math.sin(j*math.pi/4),k*.86,r+tb(q,j,2.5),1.1)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Lfel,Lris)
SUB=[('Luz… ¿dónde quedó','mi taza?','amarillo'),('¡Está hospedada en mi hotel,','abuelito!','blanco'),('Tiene techo que se abre…','¡y vista al fregadero!','blanco'),('¿Y a qué hora','me la entregan?','amarillo'),('¡Cuando pague! Un abrazo…','y dos galletas imaginarias.','blanco'),('Carísimo…','¡pero qué buen servicio!','amarillo'),('Somos UltraOfertas, la comunidad','que comparte ofertas y cupones','blanco')]
corre('863',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
