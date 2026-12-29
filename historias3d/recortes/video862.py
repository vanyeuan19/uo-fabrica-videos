"""862: el gato y la maleta rosa, estilo «Recortes». Gato oficial de Muse (gato/*.png, tareas 82 y 96) y foto real de la cosmetiquera.
uso: sonido_rc.py 862 y luego video862.py hoja t1,t2… | foto t salida.jpg | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos862.json'));s=T['s'];VA,VD=T['a'],T['d']
def letras(c,t,x,y,n,col='tinta',f='Anton',peso=0,centro=True):
    c.select_font_face(f,0,peso);c.set_font_size(n);e=c.text_extents(t);c.move_to(x-(e.x_advance/2 if centro else 0),y);c.set_source_rgb(*rgb(col));c.show_text(t)
def atril():
    S,c=lienzo(980,560);ruta(c,[(30,20),(950,20),(900,120),(80,120)]);pinta(c,'8E5A2B');ruta(c,[(90,112),(890,112),(850,550),(130,550)]);pinta(c,'C98A4B')
    ruta(c,[(180,170),(800,170),(785,420),(195,420)]);pinta(c,'crema');letras(c,'COMITÉ',490,278,104);letras(c,'NARANJA',490,392,104,'naranja');return Pieza(puntos(arr(S),11,.10),14,'blanco',sombra=22)
def mazo():
    S,c=lienzo(420,330);c.translate(210,140);c.rotate(-.35);ruta(c,[(-14,20),(14,20),(18,180),(-18,180)]);pinta(c,'8E5A2B');ruta(c,[(-120,-62),(120,-62),(120,44),(-120,44)]);pinta(c,'C98A4B')
    for x in(-120,96):ruta(c,[(x,-72),(x+24,-72),(x+24,54),(x,54)]);pinta(c,'amarillo')
    return Pieza(puntos(arr(S),9,.10),12,'blanco')
def mono(c,x,y,k=1.):
    c.save();c.translate(x,y);c.scale(k,k);ruta(c,[(0,0),(-96,-52),(-90,54)]);pinta(c,'rosa');ruta(c,[(0,0),(96,-52),(90,54)]);pinta(c,'rosa');ov(c,0,0,23,26,'B3163F');c.restore()
def raton():
    S,c=lienzo(640,430);g,o='C9CCD6','9AA0AE'
    c.set_source_rgb(*rgb('F2A0B4'));c.set_line_width(16);c.set_line_cap(1);c.move_to(480,300);c.curve_to(600,310,560,150,622,120);c.stroke()
    ov(c,330,270,190,118,g);ov(c,150,250,112,94,g);ov(c,196,146,62,62,o);ov(c,196,146,38,38,'F2A0B4');ov(c,48,262,20,17,'F2A0B4')
    ov(c,112,232,17,20,'tinta');ov(c,118,225,6,6,'blanco');c.set_source_rgb(*rgb('tinta'));c.set_line_width(6)
    for y in(270,292):c.move_to(86,y);c.line_to(20,y+(y-281)*2);c.stroke()
    for x in(270,410):ov(c,x,384,42,20,'F2A0B4')
    mono(c,222,338,.8);ruta(c,[(108,92),(216,64),(222,84),(112,112)]);pinta(c,'tinta');ruta(c,[(124,16),(188,0),(204,72),(140,88)]);pinta(c,'tinta');ruta(c,[(137,62),(200,46),(204,62),(141,78)]);pinta(c,'rosa')
    return Pieza(puntos(arr(S),9,.10),14,'blanco')
def croquetas():
    S,c=lienzo(720,470)
    for i in range(26):a=i*2.4;r=16+i*8.5;x,y=360+r*math.cos(a)*1.25,150+r*math.sin(a)*.34-max(0,60-r*.5);ov(c,x,y,34,28,['B9722F','8E5A2B','DB9A52'][i%3],a)
    ruta(c,[(60,170),(660,170),(590,440),(130,440)]);pinta(c,'0F9A7F');ruta(c,[(44,150),(676,150),(668,206),(52,206)]);pinta(c,'0B7A65');mono(c,360,318,1.35);return Pieza(puntos(arr(S),11,.12),14,'blanco')
def lista():
    S,c=lienzo(640,560);ruta(c,[(12,20),(628,8),(632,550),(8,554)]);pinta(c,'crema');letras(c,'EQUIPAJE',320,116,88)
    for i,x in enumerate(('Ratón de gala','Croquetas finas','Cobija de siesta','Caja vacía')):
        y=200+i*92;c.set_source_rgb(*rgb('tinta'));c.set_line_width(7);c.rectangle(52,y-34,42,42);c.stroke();letras(c,x,124,y+2,46,f='Poppins',peso=1,centro=False)
    return Pieza(puntos(arr(S),10,.06),0,sombra=18)
def pase():
    S,c=lienzo(760,330);ruta(c,[(10,10),(750,16),(746,320),(14,316)]);pinta(c,'blanco');ruta(c,[(10,10),(750,16),(748,92),(11,86)]);pinta(c,'0F9A7F');letras(c,'PASE DE ABORDAR',380,72,56,'blanco')
    letras(c,'Pasajero: el gato',40,160,42,f='Poppins',peso=1,centro=False);letras(c,'Asiento: el que yo diga',40,222,42,f='Poppins',peso=1,centro=False);letras(c,'Regreso: ya veremos',40,284,42,f='Poppins',peso=1,centro=False)
    for i in range(16):ruta(c,[(626+i*7,116),(626+i*7+(5 if i%3 else 3),116),(626+i*7+(5 if i%3 else 3),296),(626+i*7,296)]);pinta(c,'tinta')
    return Pieza(puntos(arr(S),10,.06),10,'blanco',sombra=16)
def lentes():
    S,c=lienzo(560,200)
    for x in(140,420):ruta(c,[(x-126,20),(x+126,20),(x+104,150),(x+52,184),(x-52,184),(x-104,150)]);pinta(c,'tinta');ruta(c,[(x-88,44),(x-44,44),(x-76,132),(x-98,120)]);pinta(c,'cielo')
    ruta(c,[(258,30),(302,30),(302,66),(258,66)]);pinta(c,'tinta');return Pieza(arr(S),8,'blanco',sombra=10)
G=lambda n,al,**k:recorte(f'gato/{n}.png',al,**k)
Gp,Go,Ga,Ge=G('perfil',900),G('olfatea',760),G('pata',900),G('echado',900);Gf,Gs=G('frente',900),G('susto',900);Pf=G('frente',1250,y1=.52)
B=recorte('cosmetiquera-31976.png',760,nit=.35)
at,ma,ra,cr,li,pa,le=atril(),mazo(),raton(),croquetas(),lista(),pase(),lentes()
tit=texto('LA MALETA\nSOSPECHOSA',150,'blanco','tinta');q1=texto('¿?',230,'amarillo','tinta');voy=texto('¡YO VOY!',210,'amarillo','tinta');per=texto('¡PURA\nPERSONALIDAD!',150,'blanco','tinta');ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('La cosmetiquera: ULTRA-Z785 · ultraofertas.mx',36)
def esc1(t,q):
    # la maleta aterriza sola en la sala; él ya la está juzgando
    fr=base('amarillo',q);u=min(1,t/.24);y=1130 if u>=1 else 500+630*u*u;b=1+.06*math.exp(-max(0,t-.24)*8)*math.cos(max(0,t-.24)*26) if t>.24 else 1
    pega(fr,B,722,y+20,b*.86,1.6*math.sin(t*22)*math.exp(-t*2),1.4);pega(fr,Gp,285-10*suave((t-2.4)/.6),1060-16*math.exp(-max(0,t-.24)*9)*(t>.24),.94,(1.6*math.sin(t*3.2)) if t<2.6 else -3+1.2*math.sin(t*4),1.4)
    k,r=cae(t,-.3);pega(fr,tit,540,350,k*.92,-3+tb(q,3,.7),1.1);k,r=cae(t,.8)
    if k:pega(fr,q1,800,640,k*.75,9+r+tb(q,4,1.5),1.1)
    return fr
def esc2(t,q):
    fr=base('noche',q);v=t-s[1];pega(fr,ran,540,820,1,(q//2)*3,0,0);pega(fr,Pf,540,745+(1-ent(v,.02))*800,1,2.4*math.sin(v*6),1.4);pega(fr,at,540,1130+(1-ent(v,.1))*800,1,0,1.4)
    g=-28*abs(math.sin((v-.28)*math.pi/.16)) if .28<v<.76 else 0;k,r=cae(v,.15);pega(fr,ma,860,820-18*(g<-8),k*.95,g+tb(q,2,1),1.2);return fr
def esc3(t,q):
    # olfatea la maleta y sale lo que imagina
    fr=base('cielo',q);v=t-s[2];pega(fr,B,735,1130,.82,1.2*math.sin(v*18)*math.exp(-v*2),1.4);sn=8*math.sin(v*26) if v<1 else 0
    pega(fr,Go,345-(1-ent(v,.02))*800,915+sn,.76,3+1.5*math.sin(v*4),1.3);z=(t-VA[2])/VD[2];k,r=cae(z,.52,.14)
    if k:pega(fr,ra,610,440,k*1.05,-6+r+tb(q,4,1.2),1.3)
    return fr
def esc4(t,q):
    fr=base('verde',q);v=t-s[3];k,r=cae(v,.03,.26);pega(fr,li,690,520,k*.98,4+r,1.3);z=(t-VA[3])/VD[3];pega(fr,Ga,300,1010,.96,2*math.sin(v*5),1.4);k,r=cae(z,.22,.16)
    if k:pega(fr,cr,770,1130,k*.80,3+r+tb(q,2,.8),1.3)
    return fr
def esc5(t,q):
    # ya se instaló: la maleta le queda de barandal
    fr=base('naranja',q);v=t-s[4];pega(fr,ray,540,800,1,(q//2)*3,0,0);pega(fr,Pf,540,850+(1-ent(v,.05,.4))*700,.86,2*math.sin(v*4),1.3);pega(fr,B,540,1170,.86,0,1.4)
    k,r=cae(v,.62)
    if k:pega(fr,voy,540,350,k*.95,-4+r+tb(q,5,1),1.1)
    return fr
def esc6(t,q):
    fr=base('cielo',q);v=t-s[5];z=(t-VA[5])/VD[5];k,r=cae(v,.05);pega(fr,pa,540,385,k*(1-suave((z-.40)/.08)),-4+r+tb(q,1,.5),1.3)
    y=1015+(1-ent(v,.02))*800;g=1.6*math.sin(v*4);pega(fr,Ge,470,y,.98,g,1.5);pega(fr,B,890,1230,.42,5,1.2);u=suave((z-.44)/.09);pega(fr,le,452,y-168-(1-u)*1100,.72,g+1,.7)
    k,r=cae(z,.52,.10)
    if k:pega(fr,per,540,370,k*.92,-4+r+tb(q,6,1),1.1)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Gf,Gs,1010,.76)
SUB=[('Esa maleta trae planes…','¡y yo, sospechas!','amarillo'),('¡Nadie convocó','al comité naranja!','amarillo'),('A ver… ¿empacaron','mi ratón de gala?','amarillo'),('¿Y mis croquetas','de etiqueta?','amarillo'),('Perfecto.','Voy con ustedes.','amarillo'),('Llevo poco equipaje…','¡pura personalidad!','amarillo'),('Somos UltraOfertas: buscamos ofertas','y te avisamos gratis','blanco')]
corre('862',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
