"""867: Luz y la bolsa de los asuntos importantes, estilo «Recortes». Luz oficial (luz/*.png), el abuelo Chema de video865.py y la bolsa de la foto real (bolsa-31403.png, de cine/ref/bolsa-negra-31403.jpg).
uso: sonido_rc.py 867 y luego video867.py hoja t1,t2… | foto t salida.png | todo"""
from comun import *
from video865 import sillon,brazos,cuerpo,cabeza,rr,letras
T=json.load(open(AQ+'/tiempos867.json'));s=T['s'];VA,VD=T['a'],T['d']
def hojita(w,h,col='crema',borde=None):
    S,c=lienzo(w,h);ruta(c,[(9,14),(w-8,7),(w-14,h-9),(14,h-6)]);pinta(c,borde or col)
    if borde:ruta(c,[(28,32),(w-27,26),(w-32,h-28),(33,h-25)]);pinta(c,col)
    return S,c
def piedra(serio=0):
    """Don Chon, la piedra gerente: misma cara que en el 861, ahora con corbata"""
    S,c=lienzo(560,640);c.move_to(40,330);c.curve_to(10,190,120,70,270,50);c.curve_to(420,36,540,160,530,310);c.curve_to(520,410,440,414,280,412);c.curve_to(130,414,60,410,40,330);c.close_path();pinta(c,'9AA0AE')
    for x,y,r in((130,170,26),(420,130,19),(460,330,24),(110,320,15),(330,96,12)):ov(c,x,y,r,r*.7,'7F8595')
    for x in(210,350):
        ov(c,x,216,34,38,'blanco');ov(c,x+(0 if serio else 5),222,17,20,'tinta');ov(c,x+7,214,6,6,'blanco')
        if serio:ruta(c,[(x-40,170),(x+40,170),(x+40,208),(x-40,208)]);pinta(c,'8B91A0');c.set_source_rgb(*rgb('tinta'));c.set_line_width(12);c.move_to(x-38,207);c.line_to(x+38,207);c.stroke()
    ov(c,150,280,28,17,'F2A0B4');ov(c,410,280,28,17,'F2A0B4');c.set_source_rgb(*rgb('tinta'));c.set_line_width(11);c.set_line_cap(1)
    if serio:c.move_to(236,306);c.line_to(324,306)
    else:c.arc(280,276,46,.45,2.69)
    c.stroke();ruta(c,[(246,384),(314,384),(298,440),(262,440)]);pinta(c,'C8202F');ruta(c,[(262,436),(298,436),(330,580),(280,630),(230,580)]);pinta(c,'E4236F');return Pieza(puntos(arr(S),9,.10),14,'blanco')
def periodico():
    S,c=hojita(820,560,'F3EFE4');letras(c,'EL DIARIO DE LA SIESTA',410,110,74);c.set_source_rgb(*rgb('tinta'));c.set_line_width(5);c.move_to(40,136);c.line_to(780,132);c.stroke();letras(c,'Hoy: sillón parcialmente ocupado',410,186,36,f='Poppins',peso=1)
    ruta(c,[(50,220),(390,218),(390,500),(50,502)]);pinta(c,'cielo');ov(c,220,360,96,84,'amarillo')
    c.set_source_rgb(*rgb('gris'));c.set_line_width(13)
    for i in range(8):c.move_to(424,236+i*37);c.line_to(770-(90 if i%3==2 else 0),234+i*37);c.stroke()
    return Pieza(puntos(arr(S),11,.05),10,'blanco',sombra=20)
def curri():
    S,c=hojita(820,560);letras(c,'CURRÍCULUM',410,122,104,'rosa')
    for i,(a,b) in enumerate((('Puesto','abuelo'),('Experiencia','60 años de siestas'),('Idiomas','ronquido fluido'))):
        y=224+i*112;letras(c,a,50,y,42,'8E5A2B','Poppins',1,False);letras(c,b,50,y+50,50,'tinta','Poppins',1,False)
    ov(c,690,210,64,64,'EBCB87');ov(c,690,206,40,42,'D19A6C');ruta(c,[(620,190),(760,190),(724,160),(656,160)]);pinta(c,'DDB468');return Pieza(puntos(arr(S),11,.05),10,'blanco',sombra=20)
def placa(a,b,w=760,col='amarillo'):S,c=hojita(w,270,col,'tinta');letras(c,a,w/2,140,112,'tinta' if col=='amarillo' else 'blanco');letras(c,b,w/2,214,54,'rosa' if col=='amarillo' else 'amarillo','Poppins',1);return Pieza(puntos(arr(S),11,.07),13,'blanco',sombra=20)
def sello(t,col='rosa',n=130):
    S,c=lienzo(1000,270);c.set_source_rgb(*rgb(col));c.set_line_width(16);rr(c,20,20,960,230,26);c.stroke();letras(c,t,500,186,n,col);return Pieza(arr(S),12,'blanco',sombra=14)
def escritorio():
    S,c=lienzo(900,470);rr(c,8,8,884,80,18);pinta(c,'C98A4B');ruta(c,[(40,86),(860,86),(846,462),(54,462)]);pinta(c,'8E5A2B')
    for x in(90,470):rr(c,x,130,340,130,14);pinta(c,'A86B36');ov(c,x+170,195,18,18,'amarillo')
    return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=20)
def galleta():
    S,c=lienzo(260,260);c.arc(130,120,110,.25,3.4);c.close_path();pinta(c,'B9722F');c.arc(130,120,96,.25,3.4);c.close_path();pinta(c,'DB9A52');[ov(c,x,y,13,11,'4A2814') for x,y in((90,150),(140,180),(175,156),(110,196),(62,126))];return Pieza(puntos(arr(S),9,.1),11,'blanco')
def boton():S,c=lienzo(200,200);ov(c,100,100,90,90,'cielo');ov(c,100,100,66,66,'8AD4F0');[ov(c,100+22*a,100+22*b,10,10,'20285E') for a in(-1,1) for b in(-1,1)];return Pieza(puntos(arr(S),9,.1),11,'blanco')
L=lambda n,al,**k:recorte(f'luz/{n}.png',al,**k)
Lp,Lse,Lho,Lal=[L(k,1060) for k in('pie','senala','hombros','alto')];Lfel=L('feliz',860);Lris=L('risa',860)
def bolsa(al):return recorte('bolsa-31403.png',al,nit=.3,orilla=11)
B,Bm=bolsa(620),bolsa(210);si,br,cu,c1=sillon(),brazos(),cuerpo(),cabeza(1)
d0,d1=piedra(0),piedra(1);pd,cv,es,ga,bo=periodico(),curri(),escritorio(),galleta(),boton();pg=placa('DON CHON','gerente general');ps=placa('ENTREVISTAS','pase el siguiente',820,'noche');sc=sello('CONFIDENCIAL');sd=sello('CARÁCTER: PIEDRA','rosa',112)
tit=texto('ASUNTOS MUY\nIMPORTANTES',150,'blanco','tinta');ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('La bolsa negra: ULTRA-YNBT · ultraofertas.mx',36)
def abuelo(fr,x,y,e,t,papel,g=0):
    """el abuelo en su sillón, con un papel en las manos"""
    b=math.sin(t*2.4);pega(fr,si,x,y,e,0,1.5);pega(fr,cu,x,y+20*e,e*.86,0,.8);pega(fr,c1,x+4*e,y-372*e-6*b*e,e*.74,1.6*b,1);pega(fr,br,x,y+230*e,e,0,.7);pega(fr,papel,x,y+290*e-5*b*e,e*.86,g+.8*b,1.2)
def luzb(fr,P,x,y,e,g,dx,dy):
    """Luz de pie con la bolsita colgada de la mano (dx, dy = la mano)"""
    c,z=math.cos(math.radians(g)),math.sin(math.radians(g));pega(fr,P,x,y,e,g,1.4);pega(fr,Bm,x+e*(dx*c+dy*z),y+e*(-dx*z+dy*c)+72*e,e*1.0,-g*1.5,.9)
def esc1(t,q):
    fr=base('amarillo',q);abuelo(fr,335,985,.66,t,pd);b=10*abs(math.sin(t*5));luzb(fr,Lp,790,1010-b,.86,2*math.sin(t*5),-158,130);pega(fr,tit,540,345,.88*cae(t,-.3)[0],-2+tb(q,3,.6),1.1);return fr
def esc2(t,q):
    # la foto real de la bolsa, con sello de confidencial
    fr=base('noche',q);v=t-s[1];z=(t-VA[1])/VD[1];pega(fr,ran,540,820,1,(q//2)*3,0,0);pega(fr,Lfel,540,590+(1-ent(v,.05))*900,.72,2.2*math.sin(v*5),1.2);k,r=cae(v,.02);pega(fr,B,540,1055,k*1.0,r*.4+.6*math.sin(v*3),1.6);k,r=cae(z,.55,.10)
    if k:pega(fr,sc,560,1150,k*.80,8+r,.8)
    return fr
def esc3(t,q):
    # Don Chon sale de la bolsa
    fr=base('verde',q);v=t-s[2];z=(t-VA[2])/VD[2];u=ent(z,.02,.14);y=1010-365*u
    for p,X,Y,g,a in((ga,190,560,-12,.20),(bo,900,600,14,.28)):
        h=ent(z,a,.12);h>0 and pega(fr,p,540+(X-540)*h,980+(Y-980)*h,.95*min(1,.2+h),g+3*math.sin(v*4),1)
    if u>0:pega(fr,d0,540,y-10*abs(math.sin(v*5)),.98,3*math.sin(v*4),1.2)
    pega(fr,B,540,1115,.86,1.2*math.sin(v*6)*math.exp(-v),1.5);k,r=cae(z,.64,.08)
    if k:pega(fr,pg,540,290,k*1.0,-3+r+tb(q,2,.5),1.2)
    return fr
def esc4(t,q):
    fr=base('cielo',q);v=t-s[3];abuelo(fr,540,880,1.0,t,cv,-2);return fr
def esc5(t,q):
    # la sala de entrevistas
    fr=base('naranja',q);v=t-s[4];z=(t-VA[4])/VD[4];k,r=cae(v,.05);pega(fr,ps,600,330,k*1.0,-2+r+tb(q,1,.4),1.2);pega(fr,d0 if z<.62 else d1,770,800,.74,1.5*math.sin(v*3),1);pega(fr,es,760,1160,.68,0,1.4);pega(fr,B,905,930,.34,0,.9);pega(fr,Lse,262,1000+(1-ent(v,.08))*900,.85,2*math.sin(v*4.5),1.4);return fr
def esc6(t,q):
    # duelo de miradas: gana la piedra
    fr=base('rosa',q);v=t-s[5];z=(t-VA[5])/VD[5];abuelo(fr,270,1010,.58,t*.7,cv,-3);k=1+.10*suave(v/2.5);pega(fr,d1,735,850,1.05*k,0,1.5);k,r=cae(z,.70,.09)
    if k:pega(fr,sd,540,360,k*.98,-4+r,1)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Lfel,Lris)
SUB=[('¿Y esa bolsita','tan seria, jefa?','amarillo'),('¡Traigo pendientes','muy importantes!','blanco'),('Esta piedra se llama Don Chon…','¡y es el gerente!','blanco'),('¿Y no habrá vacante','para un abuelo?','amarillo'),('¡Sí! Pero la entrevista','es con Don Chon.','blanco'),('Uy… se ve que es','de carácter duro.','amarillo'),('En UltraOfertas buscamos ofertas todos','los días, y las compartimos gratis','blanco')]
if __name__=='__main__':corre('867',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
