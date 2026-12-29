"""Dibujos propios de papel recortado para las campañas de funciones."""
import math,os
from papel import *
def R(c,x,y,w,h,col,r=20,g=0):
    c.save();c.translate(x+w/2,y+h/2);c.rotate(math.radians(g));c.new_path();a,b=-w/2,-h/2
    for(px,py,s)in((a+w-r,b+r,-90),(a+w-r,b+h-r,0),(a+r,b+h-r,90),(a+r,b+r,180)):c.arc(px,py,r,math.radians(s),math.radians(s+90))
    c.close_path();c.set_source_rgb(*rgb(col));c.fill();c.restore()
def PO(c,ps,col):
    c.new_path();[c.line_to(*p) for p in ps];c.close_path();c.set_source_rgb(*rgb(col));c.fill()
def O(c,x,y,r,col,ry=None):
    c.save();c.translate(x,y);c.scale(1,(ry or r)/r);c.new_path();c.arc(0,0,r,0,6.3);c.set_source_rgb(*rgb(col));c.fill();c.restore()
def L(c,ps,w,col,cap=1):
    c.new_path();[c.line_to(*p) for p in ps];c.set_line_width(w);c.set_line_cap(cap);c.set_line_join(1);c.set_source_rgb(*rgb(col));c.stroke()
def TX(c,t,x,y,n,col,f='Anton'):
    c.select_font_face(f,0,1 if f!='Anton' else 0);c.set_font_size(n);w=c.text_extents(t)[4];c.set_source_rgb(*rgb(col));c.move_to(x-w/2,y);c.show_text(t)
def corazon(c,x,y,s,col):
    c.new_path();c.move_to(x,y+s*.9);c.curve_to(x-s*1.5,y-.1*s,x-s*.8,y-s*1.1,x,y-s*.35);c.curve_to(x+s*.8,y-s*1.1,x+s*1.5,y-.1*s,x,y+s*.9);c.set_source_rgb(*rgb(col));c.fill()
def estrella(c,x,y,r,col,n=5,q=.45):PO(c,[(x+(r if i%2==0 else r*q)*math.sin(i*math.pi/n),y-(r if i%2==0 else r*q)*math.cos(i*math.pi/n)) for i in range(2*n)],col)
# lienzo de 800x800
def cupon(c):
    c.save();c.translate(400,400);c.rotate(-.12);R(c,-360,-190,720,380,'crema',26);PO(c,[(-360,-160),(-130,-180),(-130,180),(-360,160)],'rosa')
    for y in(-190,190):
        O(c,-130,y,34,'tinta')
    c.set_dash([4,30]);L(c,[(-130,-130),(-130,140)],11,'crema');c.set_dash([]);TX(c,'%',-245,70,210,'amarillo');R(c,-70,-110,360,46,'noche',12);R(c,-70,-30,260,34,'gris',10);R(c,-70,50,330,84,'verde',18);TX(c,'CÓDIGO',95,112,62,'blanco');c.restore()
def campana(c):
    PO(c,[(150,560),(215,470),(230,300),(290,190),(400,150),(510,190),(570,300),(585,470),(650,560)],'amarillo');R(c,110,545,580,66,'naranja',30);O(c,400,650,62,'naranja');R(c,366,86,68,80,'naranja',30);PO(c,[(270,300),(320,215),(350,215),(305,310),(292,470),(258,470)],'FFE59A')
    c.save();c.translate(590,240);c.rotate(.25);R(c,-125,-78,250,156,'rosa',22);O(c,-86,0,17,'crema');TX(c,'BAJÓ',22,36,96,'blanco');c.restore();L(c,[(90,330),(60,250),(95,170)],20,'cielo');L(c,[(710,400),(745,470),(715,550)],20,'cielo')
def libro(c):
    PO(c,[(60,230),(390,280),(390,660),(60,600)],'noche');PO(c,[(740,230),(410,280),(410,660),(740,600)],'noche');PO(c,[(95,215),(390,262),(390,625),(95,570)],'crema');PO(c,[(705,215),(410,262),(410,625),(705,570)],'blanco')
    for i in range(4):L(c,[(140,320+i*58),(345,352+i*58)],16,'gris')
    PO(c,[(455,330),(660,298),(660,500),(455,535)],'cielo');PO(c,[(455,535),(520,420),(570,470),(610,400),(660,500)],'verde');O(c,600,352,26,'amarillo');estrella(c,400,150,92,'amarillo');estrella(c,215,120,46,'rosa');estrella(c,600,105,54,'naranja');O(c,300,60,18,'cielo');O(c,520,48,16,'verde')
def sobre(c):
    R(c,70,300,660,400,'rosa',24);PO(c,[(95,310),(400,60),(705,310)],'C11B5B');R(c,150,140,500,420,'crema',18);corazon(c,400,315,135,'rosa');PO(c,[(70,320),(400,560),(730,320),(730,690),(70,690)],'F2558F');PO(c,[(70,700),(380,470),(420,470),(730,700)],'rosa');estrella(c,120,170,48,'amarillo');estrella(c,700,130,60,'amarillo')
def moneda(c):
    O(c,400,400,270,'naranja');O(c,400,390,250,'amarillo');O(c,400,390,200,'FFD75E');TX(c,'$',400,520,360,'noche');
    for a in(0,math.pi):
        c.save();c.translate(400,400);c.rotate(a);c.new_path();c.arc(0,0,335,-1.1,.35);c.set_line_width(46);c.set_source_rgb(*rgb('verde'));c.stroke();x,y=335*math.cos(.35),335*math.sin(.35);PO(c,[(x-85,y-12),(x+80,y+30),(x-32,y+118)],'verde');c.restore()
def reloj(c):
    moneda_=0;O(c,400,420,285,'noche');O(c,400,420,235,'crema');[L(c,[(400+190*math.cos(a),420+190*math.sin(a)),(400+215*math.cos(a),420+215*math.sin(a))],16,'tinta') for a in[i*math.pi/6 for i in range(12)]];L(c,[(400,420),(400,265)],30,'rosa');L(c,[(400,420),(515,480)],30,'noche');O(c,400,420,26,'tinta');R(c,360,70,80,70,'naranja',14);O(c,640,610,105,'naranja');O(c,640,602,96,'amarillo');TX(c,'$',640,655,140,'noche')
def regalo(c):
    R(c,130,330,540,380,'rosa',16);R(c,95,240,610,130,'F2558F',16);R(c,345,240,110,470,'amarillo',6)
    for s in(-1,1):c.save();c.translate(400,235);c.scale(s,1);c.new_path();c.move_to(0,0);c.curve_to(60,-210,270,-190,220,-60);c.curve_to(190,20,70,10,0,0);c.set_source_rgb(*rgb('naranja'));c.fill();c.new_path();c.move_to(40,-20);c.curve_to(80,-130,200,-120,175,-55);c.curve_to(150,-10,80,-10,40,-20);c.set_source_rgb(*rgb('amarillo'));c.fill();c.restore()
    O(c,400,225,48,'naranja');TX(c,'?',222,640,240,'crema');TX(c,'?',580,640,240,'crema')
def lupa(c):
    c.save();c.translate(330,330);c.rotate(.75);R(c,215,-42,260,84,'noche',40);c.restore();O(c,330,330,250,'noche');O(c,330,330,200,'cielo');PO(c,[(195,300),(330,185),(455,215),(480,340),(365,455)],'amarillo');O(c,425,255,20,'noche');TX(c,'$',325,385,170,'rosa');L(c,[(190,250),(230,200)],20,'blanco')
def correo(c):
    R(c,70,190,660,450,'cielo',26);PO(c,[(80,205),(720,205),(400,470)],'blanco');L(c,[(85,630),(320,415)],14,'noche');L(c,[(715,630),(480,415)],14,'noche');L(c,[(80,205),(400,475),(720,205)],18,'noche');O(c,690,190,96,'rosa');TX(c,'1',690,248,160,'blanco')
def listita(c):
    R(c,150,70,500,680,'crema',22);R(c,285,35,230,96,'naranja',24)
    for i,(t,ok) in enumerate((('leche',1),('huevo',1),('pan',0),('café',0))):
        y=235+i*125;R(c,200,y-45,76,76,'verde' if ok else 'gris',14);ok and L(c,[(217,y-8),(234,y+12),(262,y-28)],15,'blanco');c.select_font_face('Poppins',0,1);c.set_font_size(74);c.set_source_rgb(*rgb('tinta'));c.move_to(310,y+18);c.show_text(t);ok and L(c,[(305,y-6),(570,y-10)],11,'rosa')
def periodico(c):
    R(c,90,110,620,590,'crema',16);R(c,130,150,540,110,'noche',10);TX(c,'BLOG',400,240,96,'amarillo');R(c,130,300,250,220,'cielo',10);PO(c,[(130,520),(215,400),(280,460),(330,380),(380,520)],'verde');O(c,325,350,24,'amarillo')
    for i in range(4):R(c,415,304+i*56,255-(i==3)*90,28,'gris',8)
    for i in range(2):R(c,130,560+i*52,540-i*130,28,'gris',8)
    O(c,640,640,120,'rosa');L(c,[(585,645),(625,685),(700,600)],32,'blanco')
def gustos(c):
    corazon(c,400,430,250,'rosa');corazon(c,400,425,190,'F2558F');estrella(c,400,395,110,'amarillo');estrella(c,130,190,56,'cielo');estrella(c,680,170,64,'verde');O(c,120,560,24,'naranja');O(c,690,560,28,'amarillo')
def candado(c):
    c.new_path();c.arc(400,310,150,math.pi,0);c.set_line_width(64);c.set_source_rgb(*rgb('gris'));c.stroke();L(c,[(250,310),(250,420)],64,'gris',0);L(c,[(550,310),(550,420)],64,'gris',0);R(c,180,380,440,340,'amarillo',36);O(c,400,520,46,'noche');R(c,378,530,44,110,'noche',18)
def tienda(c):
    R(c,130,330,540,380,'crema',14);R(c,190,450,190,260,'noche',8);R(c,430,450,190,150,'cielo',8);w=100
    for i in range(6):PO(c,[(100+i*w,200),(200+i*w,200),(200+i*w,350),(100+i*w,350)],'rosa' if i%2==0 else 'blanco');O(c,150+i*w,350,50,'rosa' if i%2==0 else 'blanco')
    R(c,100,150,600,66,'noche',14);O(c,345,585,13,'amarillo');O(c,650,650,110,'verde');TX(c,'US$',650,684,92,'blanco')
def avion(c):
    O(c,400,400,320,'cielo');[O(c,x,y,r,'blanco',r*.55) for x,y,r in((210,560,90),(290,540,80),(560,250,80),(630,265,70))];c.save();c.translate(400,400);c.rotate(-.5);PO(c,[(-300,-10),(-230,-45),(200,-50),(290,-10),(200,38),(-230,30)],'crema');PO(c,[(-60,0),(60,0),(-60,245),(-130,245)],'rosa');PO(c,[(-40,-40),(50,-40),(-50,-230),(-110,-230)],'rosa');PO(c,[(-290,-20),(-220,-30),(-265,-140),(-315,-140)],'naranja');[O(c,-120+i*62,-16,15,'noche') for i in range(5)];c.restore()
def cadena(c):
    c.save();c.translate(400,400);c.rotate(-.7)
    for x,col in((-135,'verde'),(135,'rosa')):c.new_path();c.arc(x-70,0,105,math.pi/2,-math.pi/2);c.arc(x+70,0,105,-math.pi/2,math.pi/2);c.close_path();c.set_line_width(62);c.set_source_rgb(*rgb(col));c.stroke()
    c.new_path();c.arc(-65,0,105,-math.pi/2,0);c.set_line_width(62);c.set_source_rgb(*rgb('verde'));c.stroke();c.restore();estrella(c,150,170,54,'amarillo');estrella(c,650,640,60,'amarillo')
def trofeo(c):
    for s in(-1,1):c.new_path();c.arc(400+s*175,280,92,0,6.3);c.set_line_width(40);c.set_source_rgb(*rgb('naranja'));c.stroke()
    PO(c,[(210,130),(590,130),(560,380),(470,480),(330,480),(240,380)],'amarillo');R(c,190,100,420,64,'naranja',20);R(c,360,470,80,120,'naranja',10);R(c,255,580,290,70,'noche',16);R(c,215,640,370,76,'noche',16);estrella(c,400,300,100,'blanco')
def megafono(c):
    c.save();c.translate(380,400);c.rotate(-.2);PO(c,[(-130,-90),(210,-250),(210,250),(-130,90)],'rosa');R(c,-280,-95,170,190,'noche',30);PO(c,[(-200,90),(-90,90),(-60,270),(-165,270)],'naranja');O(c,215,0,56,'amarillo',250);c.restore()
    for a,b in(((640,190),(715,120)),((680,330),(775,315)),((665,470),(750,520))):L(c,[a,b],28,'amarillo')
def calendario(c):
    R(c,110,140,580,560,'crema',24);R(c,110,140,580,140,'rosa',24);[R(c,x,95,52,110,'noche',20) for x in(220,528)];TX(c,'VENCIDO',400,252,92,'blanco')
    for i in range(12):R(c,160+(i%4)*125,325+(i//4)*118,100,86,'gris' if i!=6 else 'amarillo',12)
    L(c,[(200,360),(600,660)],44,'rosa');L(c,[(600,360),(200,660)],44,'rosa')
def balam(c):pass
def pieza(n,z=760):
    if n=='balam': # el personaje del sitio, recortado
        a=cv2.imread(os.path.join(os.path.dirname(os.path.abspath(__file__)),'balam.png'),-1).astype(np.uint8);q=z/max(a.shape[:2]);return Pieza(cv2.resize(a,None,fx=q,fy=q,interpolation=cv2.INTER_LANCZOS4),15,'blanco')
    s,c=lienzo(800,800);globals()[n](c);a=puntos(arr(s),11,.13);return Pieza(cv2.resize(a,(z,z),interpolation=cv2.INTER_AREA),15,'blanco')
