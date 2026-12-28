"""861: Luz y la mochila gigante, estilo «Recortes». Luz sale de su hoja oficial (luz/*.png) y la mochila, de la foto real (mochila-31642.png).
uso: sonido_rc.py 861 y luego video861.py hoja t1,t2… | foto t salida.jpg | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos861.json'));s=T['s'];VA,VD=T['a'],T['d']
def peluche():
    S,c=lienzo(420,520);m,o='C98A4B','9A5A2C'
    for x in(110,310):ov(c,x,86,52,52,m);ov(c,x,86,27,27,'F3C79A')
    for x in(70,350):ov(c,x,300,44,82,m,.5 if x<200 else -.5)
    for x in(130,290):ov(c,x,460,66,48,m);ov(c,x,464,34,24,'F3C79A')
    ov(c,210,350,132,140,m);ov(c,210,362,80,92,'F3C79A');ov(c,210,160,142,126,m);ov(c,210,200,62,46,'F3C79A');ov(c,210,180,22,15,'tinta')
    for x in(156,264):ov(c,x,146,16,18,'tinta');ov(c,x+5,140,5,5,'blanco')
    c.set_source_rgb(*rgb('tinta'));c.set_line_width(7);c.set_line_cap(1);c.arc(210,196,24,.5,2.64);c.stroke();ruta(c,[(210,268),(140,240),(146,300)]);pinta(c,'cielo');ruta(c,[(210,268),(280,240),(274,300)]);pinta(c,'cielo');ov(c,210,268,16,18,'20285E');return Pieza(puntos(arr(S),9,.10),13,'blanco')
def galletas():
    S,c=lienzo(430,300)
    for x,y in((135,165),(300,130)):
        ov(c,x,y,122,118,'B9722F');ov(c,x,y,108,104,'DB9A52')
        for i in range(8):a=i*2.4;r=22+i*9;ov(c,x+r*math.cos(a),y+r*math.sin(a),15,13,'4A2814')
    return Pieza(puntos(arr(S),9,.10),13,'blanco')
def piedra(lentes=0):
    S,c=lienzo(560,430);c.move_to(40,330);c.curve_to(10,190,120,70,270,50);c.curve_to(420,36,540,160,530,310);c.curve_to(520,410,440,414,280,412);c.curve_to(130,414,60,410,40,330);c.close_path();pinta(c,'9AA0AE')
    for x,y,r in((130,170,26),(420,130,19),(460,330,24),(110,320,15),(330,96,12)):ov(c,x,y,r,r*.7,'7F8595')
    if lentes:
        for x in(200,360):ruta(c,[(x-72,176),(x+72,176),(x+58,258),(x-46,258)]);pinta(c,'tinta');ruta(c,[(x-40,190),(x-14,190),(x-34,236),(x-50,236)]);pinta(c,'cielo')
        ruta(c,[(260,180),(300,180),(300,200),(260,200)]);pinta(c,'tinta')
    else:
        for x in(210,350):ov(c,x,216,34,38,'blanco');ov(c,x+5,222,17,20,'tinta');ov(c,x+11,214,6,6,'blanco')
    ov(c,150,280,28,17,'F2A0B4');ov(c,410,280,28,17,'F2A0B4');c.set_source_rgb(*rgb('tinta'));c.set_line_width(11);c.set_line_cap(1);c.arc(280,276,46,.45,2.69);c.stroke();return Pieza(puntos(arr(S),9,.10),14,'blanco')
def lista():
    S,c=lienzo(560,700);ruta(c,[(12,20),(548,8),(552,690),(8,694)]);pinta(c,'crema');c.set_source_rgb(*rgb('tinta'));c.select_font_face('Anton',0,0);c.set_font_size(92);c.move_to(54,130);c.show_text('PLANES');c.select_font_face('Poppins',0,1);c.set_font_size(44)
    for i,x in enumerate(('Ver a la tía','Tomar el sol','Rodar poquito','Hacer amigos')):
        y=236+i*112;c.set_source_rgb(*rgb('verde'));c.set_line_width(12);c.move_to(50,y-14);c.line_to(70,y+6);c.line_to(106,y-40);c.stroke();c.set_source_rgb(*rgb('tinta'));c.move_to(134,y);c.show_text(x)
    return Pieza(puntos(arr(S),10,.06),0,sombra=18)
def casa(pared,techo,puerta):
    S,c=lienzo(460,560);ruta(c,[(50,220),(410,220),(410,545),(50,545)]);pinta(c,pared);ruta(c,[(8,232),(230,20),(452,232)]);pinta(c,techo);ruta(c,[(180,330),(290,330),(290,545),(180,545)]);pinta(c,puerta);ov(c,268,440,9,9,'amarillo')
    for x in(80,316):ruta(c,[(x,300),(x+66,300),(x+66,376),(x,376)]);pinta(c,'blanco');ruta(c,[(x+7,307),(x+59,307),(x+59,369),(x+7,369)]);pinta(c,'cielo')
    return Pieza(puntos(arr(S),10,.10),13,'blanco')
def puerta():
    S,c=lienzo(640,1150);ruta(c,[(6,6),(634,6),(634,1144),(6,1144)]);pinta(c,'crema');ruta(c,[(50,50),(590,50),(590,1144),(50,1144)]);pinta(c,'0F9A7F')
    for y in(110,620):ruta(c,[(110,y),(530,y),(530,y+420),(110,y+420)]);pinta(c,'0B7A65');ruta(c,[(130,y+20),(510,y+20),(510,y+400),(130,y+400)]);pinta(c,'13AE90')
    ov(c,540,590,26,26,'amarillo');return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=22)
def timbre(on):S,c=lienzo(170,230);ruta(c,[(8,8),(162,8),(162,222),(8,222)]);pinta(c,'blanco');ov(c,85,115,52,52,'tinta');ov(c,85,115,40,40,'amarillo' if on else 'rosa');return Pieza(arr(S),8,'tinta',sombra=10)
def calle():
    """jardín con caminito de piedras: nada de coches"""
    S,c=lienzo(1160,330);c.move_to(0,40)
    for i in range(29):c.line_to(i*41.5,40+(0 if i%2 else -24))
    c.line_to(1160,330);c.line_to(0,330);c.close_path();pinta(c,'3FA65A')
    for i in range(8):ov(c,70+i*146,170+(16 if i%2 else -10),56,27,'E8D9B5')
    for x,y,q in((40,285,'rosa'),(330,300,'blanco'),(640,290,'amarillo'),(930,300,'rosa'),(1100,275,'blanco')):[ov(c,x+15*math.cos(z*1.57),y+15*math.sin(z*1.57),11,11,q) for z in range(4)];ov(c,x,y,8,8,'naranja' if q!='naranja' else 'tinta')
    return Pieza(puntos(arr(S),11,.08),0,sombra=8)
L=lambda n,al:recorte(f'luz/{n}.png',al)
Lpie,Llad=L('pie',980),L('ladeada',980);Lfel,Lris,Lreo=[L(k,860) for k in('feliz','risa','reojo')]
mo,mg=recorte('mochila-31642.png',1130,nit=.35),recorte('mochila-31642.png',980,nit=.35)
pe,ga,pi,pl,li,pu,ca=peluche(),galletas(),piedra(),piedra(1),lista(),puerta(),calle();ti=[timbre(0),timbre(1)];cs=[casa('F7D9A8','E4236F','7A4320'),casa('BFE5F5','0F9A7F','F2661A')]
tit=texto('LA MOCHILA\nGIGANTE',165,'blanco','tinta');mis=texto('¡MISIÓN!',210,'amarillo','tinta');enf=texto('¡ENFRENTE!',200,'amarillo','tinta');din=[texto('¡DING!',190,'amarillo','tinta'),texto('¡DONG!',190,'blanco','tinta')];tia=tira('casa de mi tía',38,'tinta','amarillo');mia=tira('mi casa',38);ray=rayos('F98A2B');est=rayo('rosa',11,190,320,720)
cod=tira('La mochila: ULTRA-YWT3 · ultraofertas.mx',38)
def cargada(fr,x,y,e,g,P,m=mg):
    """Luz con la mochila en la espalda: la mochila asoma por detrás"""
    c,z=math.cos(math.radians(g)),math.sin(math.radians(g));f=lambda dx,dy:(x+e*(dx*c+dy*z),y+e*(-dx*z+dy*c))
    pega(fr,m,*f(26,-120),e*1.0,g,1.3);pega(fr,P,*f(0,0),e,g,.9)
def esc1(t,q):
    fr=base('amarillo',q);p=t*7 if t<1.15 else 8.05;u=suave(t/1.15);b=22*abs(math.sin(p));v=t-VA[1];sal=30*abs(math.sin(v*9))*math.exp(-v*2.2) if v>0 else 0
    cargada(fr,190+350*u if t<1.15 else 540,985-b-sal,1.10,3.5*math.sin(p) if t<1.15 else 2.2*math.sin(t*3),Lpie if v<-.1 or v>.6 else Llad)
    if v<.55:k,r=cae(t,-.3);pega(fr,tit,540,385,k*.86*(1-suave((v-.3)/.2)),-3+r+tb(q,3,.7),1.1)
    k,r=cae(v,.62)
    if k:pega(fr,mis,540,330,k,-5+r+tb(q,4,1.2),1.1)
    return fr
def esc2(t,q):
    # sale de la mochila lo que va nombrando
    fr=base('verde',q);v=t-s[1];z=(t-VA[2])/VD[2];g=sum(5*math.sin((z-w)*60)*math.exp(-(z-w)*16) for w in(.16,.44,.72) if z>w);k,r=cae(v,.03,.32);pega(fr,mo,665,800,k*.95,g+r*.5,1.5)
    for w,p,X,Y,e,gi in((.14,pe,250,470,.95,-8),(.42,ga,300,800,.92,7),(.70,pi,560,1010,.90,-5)):
        u=(z-w)/.11
        if u>0:h=suave(u);k=min(1,.3+.7*u)*(1+.12*math.exp(-max(0,u-1)*3)*math.sin(max(0,u-1)*9));pega(fr,p,640+(X-640)*h,430+(Y-430)*h-190*math.sin(math.pi*min(1,u)),e*k,gi+tb(q,2,1)+(1-h)*50,1.2)
    a=ent(v,.35,.4);pega(fr,Lfel if z<.72 else Lris,250,1235+(1-a)*900+tb(q,3,2),.52,3*math.sin(v*4),1.1);return fr
def esc3(t,q):
    fr=base('cielo',q);v=t-s[2];k,r=cae(v,.05,.34);pega(fr,li,560,560,k*1.12,3+r,1.4);k,r=cae(v,.3);pega(fr,pl,540,1130,k*1.25,-4+r+3*math.sin(v*5),1.5);return fr
def esc4(t,q):
    # dos casas, una frente a otra
    fr=base('amarillo',q);v=t-s[3];z=(t-VA[4])/VD[4];pega(fr,ca,540,1240,1,0,.6);k,r=cae(v,.04);pega(fr,cs[0],250,860,k*.98,-1.5+r,1.2);k,r=cae(v,.2);pega(fr,cs[1],830,860,k*.98,1.5+r,1.2)
    if v>.45:pega(fr,mia,250,540,1,-3,.5);pega(fr,tia,830,540,1,3,.5)
    u=suave((z-.05)/.9);b=16*abs(math.sin(v*9));cargada(fr,230+560*u,1130-b,.42,4*math.sin(v*9),Lpie);k,r=cae(z,.60,.12)
    if k:pega(fr,est,540,350,k*.78,q*7,.4,.3);pega(fr,enf,540,350,k*.95,-5+r+tb(q,4,1.3),1.2)
    return fr
def esc5(t,q):
    # la mochila llega primero y toca el timbre
    fr=base('rosa',q);v=t-s[4];w=VA[5]+VD[5];on=t>=w-.02;pega(fr,pu,700,760,1,0,1.3);u=suave((v-.3)/2.4);b=18*abs(math.sin(v*8))*(1-u)
    pega(fr,ti[on],265,560,1.05,0,.8);y=1010-b;pega(fr,mg,430+(1-u)*620,y,.80,4*math.sin(v*8)*(1-u)-6*u,1.4);pega(fr,Lreo if not on else Lris,800,1215+(1-ent(v,.2,.4))*900,.62,2.5*math.sin(v*4),1.2)
    if on:
        for j,(X,Y) in enumerate(((300,330),(640,480))):
            k,r=cae(t,w-.1+.34*j,.2)
            if k:pega(fr,din[j],X,Y,k*.85,[-7,6][j]+r+tb(q,j,1.5),1.1)
    return fr
def esc6(t,q):return cierre(base('noche',q),t-s[5],t-VA[7],q,Lfel,Lris)
SUB=[('Luz… ¿a dónde vas','con esa mochila?','amarillo'),('¡A una misión familiar,','abuelito!','blanco'),('Llevo un peluche, dos galletas…','¡y una piedra simpática!','blanco'),('Esa piedra ya tiene','más planes que yo.','amarillo'),('Voy con mi tía…','¡vive enfrente!','blanco'),('Perfecto… que la mochila','toque el timbre.','amarillo'),('En UltraOfertas buscamos ofertas','todos los días, y las compartimos gratis','blanco')]
corre('861',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6))),SUB,cod,cod_en=(s[1]+.3,s[5]))
