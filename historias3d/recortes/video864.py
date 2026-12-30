"""864: el gato y el tocador demasiado ordenado, estilo «Recortes». Gato oficial de Muse (gato/*.png) y foto real del organizador (cine/ref/organizador-tocador-31402.jpg).
uso: sonido_rc.py 864 y luego video864.py hoja t1,t2… | foto t salida.png | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos864.json'));s=T['s'];VA,VD=T['a'],T['d']
def letras(c,t,x,y,n,col='tinta',f='Anton',peso=0,centro=True):
    c.select_font_face(f,0,peso);c.set_font_size(n);e=c.text_extents(t);c.move_to(x-(e.x_advance/2 if centro else 0),y);c.set_source_rgb(*rgb(col));c.show_text(t)
def frasco(cara=0):
    """frasquito con cara: 0 nervioso, 1 mareado, 2 tranquilo"""
    S,c=lienzo(300,470);ruta(c,[(92,14),(208,14),(214,126),(86,126)]);pinta(c,'tinta');ruta(c,[(100,122),(200,122),(200,158),(100,158)]);pinta(c,'amarillo')
    c.move_to(70,156);c.line_to(230,156);c.curve_to(280,170,284,200,284,240);c.line_to(276,440);c.curve_to(270,460,30,460,24,440);c.line_to(16,240);c.curve_to(16,200,20,170,70,156);c.close_path();pinta(c,'rosa')
    ruta(c,[(24,212),(48,206),(56,420),(34,424)]);pinta(c,'F47BA6')
    for x in(108,196):
        if cara==1:
            c.set_source_rgb(*rgb('tinta'));c.set_line_width(10);c.set_line_cap(1)
            for q in(-1,1):c.move_to(x-20,270-20*q);c.line_to(x+20,270+20*q);c.stroke()
        else:ov(c,x,270,32,36,'blanco');ov(c,x-(12 if not cara else 0),272,15,17,'tinta')
    c.set_source_rgb(*rgb('tinta'));c.set_line_width(10);c.set_line_cap(1)
    if cara==1:c.arc(152,372,26,3.5,5.9);c.stroke()
    else:
        c.move_to(112,356);[c.line_to(112+16*i,356+(12 if i%2 else -4)) for i in range(1,6)];c.stroke();ov(c,246,214,11,17,'cielo')
    return Pieza(puntos(arr(S),9,.10),13,'blanco')
def cartel():
    S,c=lienzo(760,620);ruta(c,[(14,20),(748,8),(740,606),(10,612)]);pinta(c,'crema');letras(c,'SE BUSCA',380,150,132,'rosa');letras(c,'MI DESORDEN',380,540,92)
    # el desorden de antes: todo tirado
    for x,y,g,q in((190,320,-.9,'cielo'),(330,372,1.3,'naranja'),(450,300,.5,'verde'),(580,366,-1.2,'rosa')):
        c.save();c.translate(x,y);c.rotate(g);ruta(c,[(-30,-34),(30,-34),(36,60),(-36,60)]);pinta(c,q);ruta(c,[(-18,-72),(18,-72),(18,-34),(-18,-34)]);pinta(c,'tinta');c.restore()
    ruta(c,[(60,440),(700,436),(700,446),(60,450)]);pinta(c,'8E5A2B');return Pieza(puntos(arr(S),11,.07),0,sombra=20)
def mesa(w=900):
    S,c=lienzo(w,560);ruta(c,[(8,8),(w-8,8),(w-8,76),(8,76)]);pinta(c,'C98A4B');ruta(c,[(8,74),(w-8,74),(w-22,98),(22,98)]);pinta(c,'8E5A2B');ruta(c,[(w-130,98),(w-70,98),(w-82,556),(w-118,556)]);pinta(c,'8E5A2B');ruta(c,[(60,98),(120,98),(108,556),(72,556)]);pinta(c,'8E5A2B');return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=20)
def cojin():
    S,c=lienzo(700,280);c.move_to(30,60);c.curve_to(200,10,250,96,350,96);c.curve_to(450,96,500,10,670,60);c.curve_to(700,140,690,210,660,250);c.curve_to(480,272,220,272,40,250);c.curve_to(10,210,0,140,30,60);c.close_path();pinta(c,'cielo')
    for x in(130,350,570):ov(c,x,182,24,24,'amarillo')
    return Pieza(puntos(arr(S),11,.12),13,'blanco',sombra=20)
def pizarra():
    S,c=lienzo(880,470);ruta(c,[(8,14),(872,6),(866,460),(14,464)]);pinta(c,'8E5A2B');ruta(c,[(38,42),(842,36),(838,430),(44,434)]);pinta(c,'0B5E4E');letras(c,'EXPERIMENTO 1',440,142,76,'crema');letras(c,'GRAVEDAD',400,290,128,'amarillo');letras(c,'(sigue funcionando)',440,378,46,'blanco','Poppins',1)
    c.set_source_rgb(*rgb('F9A8C4'));c.set_line_width(26);c.set_line_cap(1);c.set_line_join(1);c.move_to(672,236);c.line_to(710,280);c.line_to(792,176);c.stroke();return Pieza(puntos(arr(S),11,.07),13,'blanco',sombra=22)
def placa():
    S,c=lienzo(820,300);ruta(c,[(10,14),(812,8),(806,288),(16,292)]);pinta(c,'tinta');ruta(c,[(28,32),(793,27),(788,270),(34,274)]);pinta(c,'amarillo');letras(c,'OFICINA',410,150,122);letras(c,'DEL SEÑOR GATO',410,246,76,'rosa');return Pieza(puntos(arr(S),11,.08),13,'blanco',sombra=20)
def horario():
    S,c=lienzo(820,560);ruta(c,[(10,14),(812,8),(806,548),(16,552)]);pinta(c,'crema');ruta(c,[(10,14),(812,8),(810,130),(12,134)]);pinta(c,'rosa');letras(c,'HORARIO DE ATENCIÓN',410,104,82,'blanco')
    for i,(a,b) in enumerate((('Mañana','siesta'),('Mediodía','siesta larga'),('Tarde','recuperarme'))):letras(c,a,56,232+i*110,58,f='Poppins',peso=1,centro=False);c.select_font_face('Poppins',0,1),c.set_font_size(58),letras(c,b,764-c.text_extents(b).x_advance,232+i*110,58,'verde','Poppins',1,False)
    c.set_source_rgb(*rgb('gris'));c.set_line_width(5)
    for y in(264,374):c.move_to(50,y);c.line_to(770,y);c.stroke()
    return Pieza(puntos(arr(S),11,.05),10,'blanco',sombra=20)
def flecha():S,c=lienzo(300,220);c.set_source_rgb(*rgb('rosa'));c.set_line_width(30);c.set_line_cap(1);c.move_to(30,40);c.curve_to(60,150,150,170,210,150);c.stroke();ruta(c,[(200,92),(286,138),(204,206)]);pinta(c,'rosa');return Pieza(arr(S),9,'blanco',sombra=9)
G=lambda n,al,**k:recorte(f'gato/{n}.png',al,**k)
Gp,Ga,Ge,Gf,Gs=[G(n,900) for n in('perfil','pata','echado','frente','susto')];Pf=G('frente',1250,y1=.52)
B=recorte('tocador-31402.png',800,nit=.35);f0,f1=frasco(0),frasco(1);ct,me,co,pz,pl,ho,fl=cartel(),mesa(),cojin(),pizarra(),placa(),horario(),flecha()
tit=texto('DEMASIADO\nORDENADO',160,'blanco','tinta');nun=texto('¡NUNCA!',220,'amarillo','tinta');ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('El organizador: ULTRA-YNAK · ultraofertas.mx',36)
def esc1(t,q):
    # todo está en su lugar: para él, una ofensa
    fr=base('amarillo',q);pega(fr,tit,540,375,.92*cae(t,-.3)[0],-3+tb(q,3,.7),1.1);pega(fr,B,672,985,.86+.02*math.sin(t*1.6),0,1.5)
    k=suave((t-VA[0]-VD[0]*.45)/.15);pega(fr,Gp if k<.5 else Gs,215,1140-14*abs(math.sin(k*math.pi)),.62,1.8*math.sin(t*3.2)+(3*math.sin(t*40)*math.exp(-abs(t-VA[0]-VD[0]*.5)*4) if k>.5 else 0),1.4);return fr
def esc2(t,q):
    fr=base('noche',q);v=t-s[1];pega(fr,ran,540,820,1,(q//2)*3,0,0);k,r=cae(v,.12);pega(fr,Pf,540,1080+(1-ent(v,.02))*800,.92,2.2*math.sin(v*6),1.4);pega(fr,ct,540,490,k*.98,-3+r+tb(q,1,.5),1.3);return fr
def esc3(t,q):
    # empuja el frasco, tantito a tantito, sobre un cojín
    fr=base('verde',q);v=t-s[2];z=(t-VA[2])/VD[2];u=sum(suave((z-c)/.10) for c in(.12,.39,.66))/3;e=sum(math.exp(-((z-c-.05)/.06)**2) for c in(.12,.39,.66))
    pega(fr,co,850,1330,.62,0,1.2);pega(fr,me,390,1190,.88,0,1.4);pega(fr,Ga,300+38*u+10*e,745,.90,1.5+2*e,1.4);pega(fr,f0,650+98*u,950,.62,3*math.sin(t*34)*(.35+e)+7*u,1.1);return fr
def esc4(t,q):
    fr=base('cielo',q);v=t-s[3];k,r=cae(v,.55);u=min(1,max(0,v/.45));y=-200+1210*u*u if u<1 else 1010-120*abs(math.sin((v-.45)*7))*math.exp(-(v-.45)*3.2)
    pega(fr,pz,540,440,k*.98,-2+r+tb(q,1,.4),1.3);pega(fr,co,735,1180,.92,0,1.4,ex=1+.07*math.exp(-abs(v-.47)*8));pega(fr,f1,735,y,.68,(v-.45)*-0+(u*300 if u<1 else 300+60*suave((v-.45)/.4)),1.1);pega(fr,Gf,260,1100+(1-ent(v,.05))*800,.76,2*math.sin(v*5),1.4);return fr
def esc5(t,q):
    # la foto real: los cajones quedan señalados
    fr=base('naranja',q);v=t-s[4];z=(t-VA[4])/VD[4];pega(fr,ray,540,850,1,(q//2)*3,0,0);g=suave((z-.40)/.12);g and pega(fr,Gf,800,745+(1-g)*330,.62,2.5*math.sin(v*5),1.2);k,r=cae(v,.02);pega(fr,B,560,1010,k*1.0,r*.4,1.5)
    k,r=cae(v,.40)
    if k and z<.44:pega(fr,fl,105+14*math.sin(v*9),1010,k*.62,-25,.9)
    k,r=cae(z,.46,.12)
    if k:pega(fr,pl,420,370,k*.92,-3+r+tb(q,2,.6),1.2)
    return fr
def esc6(t,q):
    fr=base('rosa',q);v=t-s[5];z=(t-VA[5])/VD[5];pega(fr,ho,540,500+(1-ent(v,.03))*-800,1,1.5+tb(q,1,.3),1.4);pega(fr,B,850,1130,.42,0,1.2);pega(fr,Ge,390,1080+(1-ent(v,.12))*900,.80,1.4*math.sin(v*3),1.5)
    k,r=cae(z,.84,.09)
    if k:pega(fr,nun,540,520,k*1.02,-9+r+tb(q,6,1),1.3)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Gf,Gs,1010,.76)
SUB=[('¿Todos formaditos?','¡Esto es una provocación!','amarillo'),('¿Y mi desorden, quién','lo autorizó a irse?','amarillo'),('Tranquilo, frasquito…','esto es pura ciencia.','amarillo'),('¡Confirmado! La gravedad','sigue trabajando.','amarillo'),('¿Y estos cajones?','¡Mi oficina, por fin!','amarillo'),('Horario de atención: después','de mi siesta… o sea, nunca.','amarillo'),('En UltraOfertas buscamos ofertas todos','los días, y las compartimos gratis','blanco')]
if __name__=='__main__':corre('864',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
