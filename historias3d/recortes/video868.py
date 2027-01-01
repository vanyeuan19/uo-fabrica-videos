"""868: el gato y el palacio distinguido, estilo «Recortes». Gato oficial de Muse (gato/*.png) y foto real del arenero (arenero-32461.png, de corta868.py).
uso: sonido_rc.py 868 y luego video868.py hoja t1,t2… | foto t salida.png | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos868.json'));s=T['s'];VA,VD=T['a'],T['d']
def letras(c,t,x,y,n,col='tinta',f='Anton',peso=0,centro=True):
    c.select_font_face(f,0,peso);c.set_font_size(n);e=c.text_extents(t);c.move_to(x-(e.x_advance/2 if centro else 0),y);c.set_source_rgb(*rgb(col));c.show_text(t)
def hojita(w,h,col='crema',borde=None):
    S,c=lienzo(w,h);ruta(c,[(9,14),(w-8,7),(w-14,h-9),(14,h-6)]);pinta(c,borde or col)
    if borde:ruta(c,[(28,32),(w-27,26),(w-32,h-28),(33,h-25)]);pinta(c,col)
    return S,c
def estrella(c,x,y,r,col='amarillo'):ruta(c,[(x+(r if i%2==0 else r*.45)*math.sin(i*math.pi/5),y-(r if i%2==0 else r*.45)*math.cos(i*math.pi/5)) for i in range(10)]);pinta(c,col)
def estrellas():
    S,c=hojita(800,210,'noche','amarillo');[estrella(c,150+i*125,108,54) for i in range(5)];return Pieza(puntos(arr(S),11,.06),13,'blanco',sombra=20)
def letrero(a,b,col='amarillo',w=820,n=112,m=50):
    S,c=hojita(w,300,col,'tinta');k='tinta' if col=='amarillo' else 'blanco';letras(c,a,w/2,160,n,k);letras(c,b,w/2,240,m,'rosa' if col=='amarillo' else 'amarillo','Poppins',1);return Pieza(puntos(arr(S),11,.07),13,'blanco',sombra=20)
def flecha():
    S,c=lienzo(260,300);c.set_source_rgb(*rgb('rosa'));c.set_line_width(34);c.set_line_cap(1);c.move_to(40,40);c.curve_to(190,40,200,130,170,200);c.stroke();ruta(c,[(90,176),(238,196),(140,284)]);pinta(c,'rosa');return Pieza(arr(S),11,'blanco',sombra=12)
def ojos():
    S,c=lienzo(230,140)
    for x in(62,168):ov(c,x,70,54,60,'blanco');ov(c,x,76,27,31,'tinta');ov(c,x+9,64,9,10,'blanco')
    return Pieza(arr(S),9,'tinta',sombra=12)
def cortina():
    S,c=lienzo(900,620);c.move_to(10,20);c.line_to(890,20)
    c.line_to(890,560);[c.curve_to(890-i*110-20,620,890-i*110-90,620,890-(i+1)*110,560) for i in range(8)];c.line_to(10,20);c.close_path();pinta(c,'rosa')
    for i in range(8):c.move_to(40+i*110,40);c.curve_to(20+i*110,260,70+i*110,420,46+i*110,580);c.set_line_width(26);c.set_source_rgba(.45,.02,.2,.35);c.stroke()
    c.rectangle(0,0,900,46);pinta(c,'A3154A');return Pieza(puntos(arr(S),11,.10),12,'blanco',sombra=22)
def mono():
    S,c=lienzo(300,170);ruta(c,[(150,85),(20,14),(8,150)]);pinta(c,'noche');ruta(c,[(150,85),(280,14),(292,150)]);pinta(c,'noche');[ov(c,x,y,9,9,'amarillo') for x,y in((50,60),(60,106),(96,84),(250,60),(240,106),(204,84))];ov(c,150,85,30,34,'rosa');return Pieza(puntos(arr(S),9,.08),9,'blanco',sombra=10)
def regla(i,t):
    S,c=hojita(640,140,'crema');c.set_source_rgb(*rgb('tinta'));ov(c,80,70,40,40,'rosa');letras(c,str(i),80,92,60,'blanco');letras(c,t,146,92,56,'tinta','Poppins',1,False);return Pieza(puntos(arr(S),11,.04),9,'blanco',sombra=16)
def agenda():
    S,c=hojita(900,600);ruta(c,[(9,14),(892,7),(890,140),(10,146)]);pinta(c,'noche');letras(c,'AGENDA DEL SEÑOR',450,112,90,'amarillo')
    for i,(a,b,k) in enumerate((('Lunes','siesta','tinta'),('Martes','siesta larga','tinta'),('Miércoles','1 caricia','rosa'),('Jueves','descansar de eso','tinta'))):
        y=236+i*98;letras(c,a,52,y,50,'8E5A2B','Poppins',1,False);letras(c,b,350,y,50,k,'Poppins',1,False)
        if i<3:c.set_source_rgb(*rgb('gris'));c.set_line_width(5);c.move_to(46,y+28);c.line_to(854,y+28);c.stroke()
    return Pieza(puntos(arr(S),11,.05),11,'blanco',sombra=20)
def croqueta():S,c=lienzo(120,110);ov(c,60,55,50,42,'A8642E',.3);ov(c,54,48,36,28,'C98A4B',.3);return Pieza(puntos(arr(S),8,.1),8,'blanco',sombra=10)
def brillo():
    S,c=lienzo(160,160);ps=[]
    for i in range(8):a=i*math.pi/4;r=74 if i%2==0 else 20;ps.append((80+r*math.sin(a),80-r*math.cos(a)))
    ruta(c,ps);pinta(c,'blanco');return Pieza(arr(S),0,sombra=6)
# el arenero real; dentro() mete al gato: detrás del faldón de enfrente y, a la izquierda, visto a través de la pared transparente
AR=cv2.imread(AQ+'/arenero-32461.png',-1);KA=1.3;ALTO=330
def q(ps):return np.array([((x*KA-85),(y*KA-404)+ALTO) for x,y in ps],np.int32)
_h,_w=AR.shape[:2];LZ=np.zeros((_h+ALTO,_w,4),np.float32);al=AR[...,3:]/255.;LZ[ALTO:]=np.dstack([AR[...,:3]*al,AR[...,3]])
ABRE=np.zeros(LZ.shape[:2],np.uint8);cv2.fillPoly(ABRE,[q([(60,100),(860,100),(860,560),(782,672),(756,683),(438,764),(400,790),(90,586),(84,560)])],255);ABRE=cv2.GaussianBlur(ABRE,(0,0),1.2)[...,None]/255.
PARED=np.zeros(LZ.shape[:2],np.uint8);cv2.fillPoly(PARED,[q([(100,452),(112,438),(135,436),(392,612),(400,622),(442,764),(404,792),(88,586)])],255);PARED=cv2.GaussianBlur(PARED,(0,0),1.)[...,None]/255.
def dentro(n,alto,cx,cy,g=0,esp=False):
    i=cv2.imread(f'{AQ}/gato/{n}.png',-1);i=i[:,::-1] if esp else i;k=alto/i.shape[0];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_AREA).astype(np.float32);a=i[...,3:]/255.;i=np.dstack([i[...,:3]*a,i[...,3]])
    h,w=i.shape[:2];x,y=q([(cx,cy)])[0];M=cv2.getRotationMatrix2D((w/2,h),g,1);M[:,2]+=(x-w/2,y-h);z=cv2.warpAffine(i,M,(LZ.shape[1],LZ.shape[0]),flags=cv2.INTER_LINEAR)*ABRE
    z*=1-.50*PARED*np.array([1,1,1,0]);f=LZ*(1-z[...,3:]/255.)+z;t=PARED*.30*(z[...,3:]/255.);f[...,:3]=f[...,:3]*(1-t)+np.array([70,74,92.])*t;return Pieza(np.clip(f,0,255).astype(np.uint8),13,'blanco',sombra=26)
G=lambda n,a,**k:recorte(f'gato/{n}.png',a,**k)
P={n:G(n,900) for n in('ladeado','perfil','frente','inocente','bostezo','echado')};Pd=G('dormido',430)
Av=Pieza(AR.copy() if False else np.clip(LZ,0,255).astype(np.uint8),13,'blanco',sombra=26)
A2=[dentro('inocente',600,440,742,g) for g in(-1.5,0,1.5)];A3=[dentro('susto',600,430,742,g) for g in(-1,0,1)];A4=[dentro('frente',590,430,742,g) for g in(-1,1)]
tit=texto('EL PALACIO\nDEL GATO',175,'blanco','tinta');rem=texto('¡CON CITA!',185,'amarillo','tinta');xx=texto('¡QUÉ INDISCRECIÓN!',124,'amarillo','tinta')
es,ej,fl,oj,cu,mo,ag,cr,br=estrellas(),letrero('ESPACIO EJECUTIVO','uso exclusivo: la cola',w=900),flecha(),ojos(),cortina(),mono(),agenda(),croqueta(),brillo();nm=letrero('NO MOLESTAR','señor pensando','noche',860,128)
rg=[regla(i+1,t) for i,t in enumerate(('un saludo','una reverencia','¡y croquetas!'))];rt=letrero('REGLAMENTO','para pasar','noche',700,104,46)
ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('El arenero con pala: ULTRA-ZPD8 · ultraofertas.mx',36)
def brillos(fr,t,L):
    for j,(x,y,e) in enumerate(L):u=.5+.5*math.sin(t*5+j*2.1);pega(fr,br,x,y,e*(.35+.65*u),t*40+j*30,.3,.2)
osc=lambda L,t,f=3:L[int(round((math.sin(t*f)*.5+.5)*(len(L)-1)))]
def esc1(t,qq):
    fr=base('amarillo',qq);z=(t-VA[0])/VD[0];b=2*math.sin(t*3);pega(fr,Av,655,880,.80,0,1.5);pega(fr,P['ladeado'],215,1100,.72,b,1.4);pega(fr,tit,540,345,.84*cae(t,-.3)[0],-3+tb(qq,3,.6),1.1);k,r=cae(z,.55,.12)
    if k:pega(fr,es,690,1270,k*.72,-3+r,1.1);brillos(fr,t,((930,660,.9),(480,700,.7),(1000,1010,.8)))
    return fr
def esc2(t,qq):
    fr=base('noche',qq);pega(fr,ran,540,820,1,(qq//2)*3,0,0);v=t-s[1];z=(t-VA[1])/VD[1];k,r=cae(v,.02);pega(fr,osc(A2,t),540,850,k*.98,r*.3+.6*math.sin(v*3),1.6);k,r=cae(z,.42,.10)
    if k:pega(fr,ej,540,310,k*.92,-3+r+tb(qq,2,.5),1.2);pega(fr,fl,735+6*math.sin(v*8),985-6*math.sin(v*8),.72*max(k,.01),0,.9,ex=-.72)
    return fr
def esc3(t,qq):
    # lo están viendo por todos lados
    fr=base('verde',qq);v=t-s[2];z=(t-VA[2])/VD[2];pega(fr,osc(A3,t,9),540,900,.90,.8*math.sin(v*8),1.5)
    for j,(x,y,g) in enumerate(((130,560,-12),(950,600,10),(120,1190,8),(960,1230,-8))):
        k=ent(v,.25+.16*j,.25);k>0 and pega(fr,oj,x+6*math.sin(t*7+j),y,k*.92 if (t*1.7+j*.37)%1>.10 else .01,g,1)
    k,r=cae(z,.56,.10)
    if k:pega(fr,xx,540,330,k*.94,-4+r+tb(qq,1,.6),1.1)
    return fr
def esc4(t,qq):
    # se corre la cortina; el señor trae moño
    fr=base('cielo',qq);v=t-s[3];z=(t-VA[3])/VD[3];b=1.2*math.sin(v*3);pega(fr,P['frente'],540,930,.86,b,1.3);pega(fr,mo,540+4*b,838,.80,b,.8);pega(fr,cu,540,1180-(1-ent(v,.10,.40))*0+(1-ent(v,.10,.40))*900,.98,.5*math.sin(v*2),1.5);k,r=cae(z,.48,.10)
    if k:pega(fr,nm,540,1190,k*.84,-3+r+tb(qq,2,.5),1.1)
    return fr
def esc5(t,qq):
    fr=base('naranja',qq);v=t-s[4];z=(t-VA[4])/VD[4];pega(fr,ray,540,850,1,(qq//2)*3,0,0);pega(fr,osc(A4,t),540,1060,.82,0,1.5);k,r=cae(v,.05);pega(fr,rt,205,330,k*.50,-5+r,1.1)
    for j,a in enumerate((.20,.44,.72)):
        k,r=cae(z,a,.08);k and pega(fr,rg[j],705,262+j*138,k*.92,[-2,1.5,-1.5][j]+r,1.1)
    if z>.72:
        for j in range(7):u=(z-.72)*VD[4]-.07*j;y=520+u*u*1500;0<u and y<1390 and pega(fr,cr,120+j*140,y,.8,u*200+j*40,.6)
    return fr
def esc6(t,qq):
    fr=base('rosa',qq);v=t-s[5];z=(t-VA[5])/VD[5];k,r=cae(v,.05);pega(fr,ag,540,690,k*.98,-2+r+tb(qq,1,.4),1.3);pega(fr,Av,800,1180,.42,0,1.2);pega(fr,Pd,330,1215-3*math.sin(v*2.5),.88+.008*math.sin(v*2.5),0,1.3);k,r=cae(z,.58,.09)
    if k:pega(fr,rem,540,300,k*.92,-4+r,1.1)
    return fr
def esc7(t,qq):return cierre(base('noche',qq),t-s[6],t-VA[7],qq,P['perfil'],P['inocente'],1010,.76)
SUB=[('¡Qué palacio','tan distinguido!','amarillo'),('Hasta mi cola…','¡tiene espacio ejecutivo!','amarillo'),('¿La pared es transparente?','¡Qué indiscreción!','amarillo'),('Privacidad, por favor…','¡soy un señor!','amarillo'),('Para entrar: saludo,','reverencia… y croquetas.','amarillo'),('Se aceptan caricias…','¡pero con cita!','amarillo'),('Somos UltraOfertas: buscamos','ofertas y te avisamos gratis','blanco')]
if __name__=='__main__':corre('868',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
