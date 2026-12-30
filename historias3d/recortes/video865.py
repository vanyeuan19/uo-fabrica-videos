"""865: Luz y los guardianes de la siesta, estilo «Recortes». Luz con las 4 poses de Muse (tarea 97, luz/{senala,silencio,hombros,alto}.png) y la manta, de la foto real (cine/ref/manta-dinosaurios-31644.jpg).
uso: sonido_rc.py 865 y luego video865.py hoja t1,t2… | foto t salida.png | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos865.json'));s=T['s'];VA,VD=T['a'],T['d']
def letras(c,t,x,y,n,col='tinta',f='Anton',peso=0,centro=True):
    c.select_font_face(f,0,peso);c.set_font_size(n);e=c.text_extents(t);c.move_to(x-(e.x_advance/2 if centro else 0),y);c.set_source_rgb(*rgb(col));c.show_text(t)
def rr(c,x,y,w,h,r):c.new_path();[c.arc(px,py,r,g,g+math.pi/2) for px,py,g in((x+w-r,y+r,-math.pi/2),(x+w-r,y+h-r,0),(x+r,y+h-r,math.pi/2),(x+r,y+r,math.pi))];c.close_path()
def sillon():
    S,c=lienzo(1000,1060);rr(c,150,20,700,800,130);pinta(c,'0F9A7F');rr(c,215,90,570,640,90);pinta(c,'13B092')
    for x,y in((370,250),(630,250),(500,390)):ov(c,x,y,15,15,'0B7A65')
    for x in(200,720):rr(c,x,980,80,70,12);pinta(c,'8E5A2B')
    rr(c,120,700,760,300,60);pinta(c,'0B7A65');return Pieza(puntos(arr(S),12,.10),14,'blanco',sombra=26)
def brazos():
    S,c=lienzo(1000,520)
    for x in(20,800):rr(c,x,20,180,470,85);pinta(c,'0F9A7F');ov(c,x+90,104,54,54,'0B7A65');ov(c,x+90,104,30,30,'13B092')
    return Pieza(puntos(arr(S),12,.10),0,sombra=14)
def cuerpo():
    """el abuelo: camisa de cuadritos, tirantes y paliacate; la manta le tapa lo demás"""
    S,c=lienzo(760,640)
    def torso():c.move_to(270,40);c.curve_to(150,62,60,96,44,210);c.curve_to(26,330,20,480,20,630);c.line_to(740,630);c.curve_to(740,480,734,330,716,210);c.curve_to(700,96,610,62,490,40);c.close_path()
    torso();pinta(c,'6CA6D9');c.save();torso();c.clip();c.set_line_width(9);c.set_source_rgba(1,1,1,.42)
    for i in range(0,800,58):c.move_to(i,0);c.line_to(i,640);c.stroke();c.move_to(0,i);c.line_to(760,i);c.stroke()
    c.restore()
    for k in(-1,1):  # mangas y tirantes
        c.save();c.translate(380,0);c.scale(k,1);c.set_source_rgb(*rgb('2F6696'));c.set_line_width(9);c.set_line_cap(1);c.move_to(222,250);c.curve_to(214,380,220,500,214,630);c.stroke();ruta(c,[(96,48),(146,60),(168,630),(118,630)]);pinta(c,'8E5A2B');c.restore()
    c.set_source_rgb(*rgb('2F6696'));c.set_line_width(7);c.move_to(380,130);c.line_to(380,630);c.stroke();[ov(c,380,y,12,12,'blanco') for y in(260,370,480)]
    c.move_to(236,40);c.curve_to(330,90,430,90,524,40);c.curve_to(520,110,440,170,380,236);c.curve_to(320,170,240,110,236,40);c.close_path();pinta(c,'C8202F');[ov(c,x,y,9,9,'blanco') for x,y in((290,86),(345,104),(415,104),(470,86),(330,142),(380,150),(430,142),(380,196))]
    return Pieza(puntos(arr(S),11,.10),12,'blanco',sombra=14)
def cabeza(ojo=0):
    """sombrero de palma caído sobre los ojos; con ojo=1 se lo levanta"""
    S,c=lienzo(860,700);p,o='D19A6C','B97F52';Y=205 if ojo else 262
    for x in(248,612):ov(c,x,400,36,52,p);ov(c,x,402,18,30,o)
    c.move_to(258,220);c.curve_to(250,420,262,520,330,582);c.curve_to(384,624,476,624,530,582);c.curve_to(598,520,610,420,602,220);c.close_path();pinta(c,p)
    for x,k in((258,1),(602,-1)):c.move_to(x-2*k,300);c.curve_to(x+44*k,340,x+40*k,430,x+18*k,486);c.curve_to(x-14*k,450,x-16*k,360,x-2*k,300);c.close_path();pinta(c,'E9EBF2')
    ov(c,322,452,36,26,'DE8F74');ov(c,538,452,36,26,'DE8F74')
    c.set_line_cap(1)
    if ojo:
        for x,k in((352,-1),(508,1)):
            ov(c,x,366,38,34,'blanco');ov(c,x+6,370,19,21,'4A2A14');ov(c,x+13,362,7,7,'blanco');c.set_source_rgb(*rgb(o));c.set_line_width(9);c.arc(x,366,40,3.45,5.97);c.stroke();c.arc(x,372,46,.7,2.4);c.stroke()
            c.set_source_rgb(*rgb('F4F5F9'));c.set_line_width(22);c.move_to(x-38,312-(10 if k>0 else -2));c.curve_to(x-10,290-(12 if k>0 else 0),x+14,290-(8 if k>0 else 0),x+40,310);c.stroke()
    c.move_to(430,360);c.curve_to(412,410,378,440,392,466);c.curve_to(410,488,450,488,468,466);c.curve_to(482,440,448,410,430,360);c.close_path();pinta(c,o);ov(c,426,446,24,18,'DDA97C')
    c.set_source_rgb(*rgb('8A3B2E'));c.set_line_width(10);c.arc(430,520,34,.5,2.64);c.stroke()
    for k in(-1,1):
        c.save();c.translate(430,0);c.scale(k,1);c.move_to(0,474);c.curve_to(44,456,112,474,166,538);c.curve_to(120,556,44,556,0,512);c.close_path();pinta(c,'F4F5F9');c.set_source_rgb(*rgb('C9CCD6'));c.set_line_width(5)
        for j in range(3):c.move_to(18,488+j*9);c.curve_to(56,482+j*14,96,500+j*13,124,528+j*6);c.stroke()
        c.restore()
    c.save();c.translate(430,Y);c.rotate(-.05 if ojo else .04)
    def ala():c.move_to(-400,-58);c.curve_to(-300,10,-190,-34,0,-34);c.curve_to(190,-34,300,10,400,-58);c.curve_to(330,100,170,112,0,112);c.curve_to(-170,112,-330,100,-400,-58);c.close_path()
    c.move_to(-178,20);c.curve_to(-172,-150,-130,-236,-60,-226);c.curve_to(-30,-222,-20,-204,0,-204);c.curve_to(20,-204,30,-222,60,-226);c.curve_to(130,-236,172,-150,178,20);c.close_path();pinta(c,'EBCB87');ala();pinta(c,'DDB468')
    c.save();ala();c.clip();c.set_source_rgb(*rgb('C79A4C'));c.set_line_width(5)
    for j in range(5):c.move_to(-400,-40+j*30);c.curve_to(-200,30+j*30,200,30+j*30,400,-40+j*30);c.stroke()
    c.restore();c.move_to(-180,-44);c.curve_to(-90,-14,90,-14,180,-44);c.line_to(181,8);c.curve_to(90,36,-90,36,-181,8);c.close_path();pinta(c,'7A3E1B');c.restore()
    return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=18)
def zeta(n):return texto('Z',n,'blanco','tinta')
def letrero():
    S,c=lienzo(860,330);ruta(c,[(10,14),(850,6),(846,320),(16,324)]);pinta(c,'rosa');ruta(c,[(30,34),(830,27),(827,300),(35,304)]);pinta(c,'noche');letras(c,'SIESTA EN CURSO',430,158,112,'amarillo');letras(c,'zona vigilada por dinosaurios',430,250,44,'blanco','Poppins',1);return Pieza(puntos(arr(S),11,.08),13,'blanco',sombra=20)
def placa(a,b,col):S,c=lienzo(640,210);ruta(c,[(8,14),(632,8),(626,198),(14,202)]);pinta(c,col);letras(c,a,320,96,74,'blanco' if col!='amarillo' else 'tinta');letras(c,b,320,166,44,'blanco' if col!='amarillo' else 'tinta','Poppins',1);return Pieza(puntos(arr(S),10,.08),11,'blanco',sombra=16)
def lentes():
    S,c=lienzo(420,190);c.set_source_rgb(*rgb('tinta'));c.set_line_width(20)
    for x in(110,310):ov(c,x,100,72,66,'CFEAF5');c.set_source_rgb(*rgb('tinta'));c.save();c.translate(x,100);c.arc(0,0,72,0,6.283);c.restore();c.stroke()
    c.arc(210,96,30,math.pi*1.1,math.pi*1.9);c.stroke();return Pieza(arr(S),10,'blanco',sombra=12)
def aro():S,c=lienzo(360,360);c.set_source_rgb(*rgb('rosa'));c.set_line_width(20);c.arc(180,180,160,0,6.283);c.stroke();return Pieza(arr(S),7,'blanco',sombra=8)
def tabla():
    S,c=lienzo(860,560);ruta(c,[(10,16),(852,8),(846,550),(14,554)]);pinta(c,'crema');letras(c,'RONQUIDOS DE HOY',430,122,92);return Pieza(puntos(arr(S),11,.05),10,'blanco',sombra=20)
def palitos(n):
    """n rayitas, de cinco en cinco"""
    S,c=lienzo(760,340);c.set_source_rgb(*rgb('rosa'));c.set_line_width(17);c.set_line_cap(1)
    for i in range(n):
        g,j=divmod(i,5);x=40+(g%4)*182;y=26+(g//4)*170
        if j<4:c.move_to(x+j*32,y);c.line_to(x+j*32-4,y+118)
        else:c.move_to(x-22,y+92);c.line_to(x+122,y+24)
        c.stroke()
    return Pieza(arr(S),0,sombra=3)
L=lambda n,al,**k:recorte(f'luz/{n}.png',al,**k)
Lse,Lsi,Lho,Lal=[L(k,1060) for k in('senala','silencio','hombros','alto')];Lfel=L('feliz',860);Lris=L('risa',860)
M=recorte('manta-31644.png',1080,nit=.3);Mt=recorte('manta-31644.png',760,nit=.3)
# dos dinosaurios de la misma foto, de cerca
def dino(cx,cy,r,al,giro=0):
    i=cv2.imread(AQ+'/manta-31644.png',-1)[cy-r:cy+r,cx-r:cx+r];i=cv2.resize(i,(al,al),interpolation=cv2.INTER_CUBIC);m=np.zeros((al,al),np.uint8);cv2.circle(m,(al//2,)*2,al//2-3,255,-1,cv2.LINE_AA);i=i[::-1,::-1] if giro else i;a=np.minimum(m,i[...,3]);return Pieza(np.dstack([(i[...,:3]*(a[...,None]/255.)).astype(np.uint8),a]),16,'amarillo',sombra=18)
d1,d2=dino(284,254,72,470),dino(420,956,64,470,1)
si,br,cu,c0,c1=sillon(),brazos(),cuerpo(),cabeza(0),cabeza(1);zz=[zeta(n) for n in(110,150,200)];le,pa,pb,ln,ta=letrero(),placa('GUARDIÁN 1','cuida los lentes','noche'),placa('GUARDIÁN 2','cuenta ronquidos','rosa'),lentes(),tabla();pl=[palitos(n) for n in range(0,41)]
tit=texto('LOS GUARDIANES\nDE LA SIESTA',142,'blanco','tinta');mil=texto('¡YA NO CABEN!',150,'amarillo','tinta');seg=texto('¡SIESTA\nNÚMERO 2!',170,'amarillo','tinta');ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('La manta de dinosaurios: ULTRA-YWWH · ultraofertas.mx',33)
def abuelo(fr,x,y,e,t,des=0,br_=1.):
    """sillón, abuelo y la manta real, que sube y baja con la respiración"""
    b=math.sin(t*2.4)*br_;pega(fr,si,x,y,e,0,1.5);pega(fr,cu,x,y+20*e,e*.86,0,.8);pega(fr,c1 if des else c0,x+4*e,y-372*e-6*b*e,e*.74,(0 if des else 4)+1.4*b,1)
    pega(fr,br,x,y+230*e,e,0,.7);pega(fr,Mt,x+6*e,y+250*e-9*b*e,e*1.02,-62+.6*b,1.3,ex=1+.012*b)
def zetas(fr,x,y,t,k=1.):
    for j,p in enumerate(zz):
        u=(t*.55+j/3)%1;pega(fr,p,x+120*u*k+26*math.sin(u*7+j),y-300*u*k,.5*k*(.5+.6*u)*min(1,(1-u)*5),12*math.sin(u*6+j),.8)
def esc1(t,q):
    fr=base('naranja',q);pega(fr,ray,540,900,1,(q//2)*2,0,0);w=t>VA[0]-.12;abuelo(fr,540,1000,.90,t,w);pega(fr,tit,540,336,.84*cae(t,-.3)[0],-2+tb(q,3,.6),1.1)
    if not w:zetas(fr,800,760,t+.6,.9)
    return fr
def esc2(t,q):
    fr=base('noche',q);v=t-s[1];pega(fr,ran,540,820,1,(q//2)*3,0,0);k,r=cae(v,.30);pega(fr,Lsi,540,965+(1-ent(v,.02))*900,.90,2.2*math.sin(v*4),1.4);pega(fr,le,540,320,k*.98,-2+r+tb(q,1,.5),1.3);return fr
def esc3(t,q):
    # la manta entera y dos guardianes de cerca
    fr=base('verde',q);v=t-s[2];z=(t-VA[2])/VD[2];pega(fr,M,690,800+(1-ent(v,.02))*-900,.98,0,1.5);pega(fr,Lse,235,1130+(1-ent(v,.12))*900,.66,2*math.sin(v*5),1.3)
    k,r=cae(z,.04,.09)
    if k and z<.52:pega(fr,d1,760,560,k*1.0,r+3*math.sin(v*4),1.3);pega(fr,pa,700,300,k*.86,-2+r,1);pega(fr,ln,775,900,k*.80,6*math.sin(v*5),.9)
    k,r=cae(z,.52,.08)
    if k:pega(fr,d2,760,600,k*1.0,r+3*math.sin(v*4),1.3);pega(fr,pb,700,320,k*.86,2+r,1);zetas(fr,820,1010,v,.8)
    return fr
def esc4(t,q):
    fr=base('amarillo',q);v=t-s[3];abuelo(fr,540,930,1.02,t*1.3,1);return fr
def esc5(t,q):
    fr=base('cielo',q);v=t-s[4];z=(t-VA[4])/VD[4];pega(fr,ta,540,470+(1-ent(v,.02))*-800,1,1+tb(q,1,.3),1.4);pega(fr,pl[int(min(40,max(0,(v-.2)*20)))],545,515,.96,1,.1)
    pega(fr,Lho,330,1110+(1-ent(v,.1))*900,.72,2.6*math.sin(v*4.5),1.4);k,r=cae(v,.35);pega(fr,d2,810,1040,k*.80,r+5*math.sin(v*7),1.2)
    k,r=cae(z,.52,.09)
    if k:pega(fr,mil,560,690,k*.80,-5+r+tb(q,5,1),1.2)
    return fr
def esc6(t,q):
    # se vuelve a tapar los ojos y sigue
    fr=base('rosa',q);v=t-s[5];z=(t-VA[5])/VD[5];d=z<.48;abuelo(fr,440,1020,.84,t,d);pega(fr,Lal,890,1190+(1-ent(v,.1))*900,.54,2*math.sin(v*4),1.3)
    k,r=cae(z,.52,.10)
    if k:pega(fr,seg,540,345,k*.80,-4+r+tb(q,6,1),1.1);zetas(fr,690,810,v,.9)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Lfel,Lris)
SUB=[('¿Y estos dinosaurios…','qué hacen en mi panza?','amarillo'),('¡Shhh! Son los guardianes','de tu siesta.','blanco'),('Este vigila tus lentes…','¡y este cuenta tus ronquidos!','blanco'),('¿Y cuántos lleva?','','amarillo'),('¡Uy! Ya se le acabaron','los dedos, abuelito.','blanco'),('Pues que pida ayuda…','¡porque voy por la segunda!','amarillo'),('Somos UltraOfertas: buscamos ofertas','y te avisamos gratis','blanco')]
if __name__=='__main__':corre('865',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
