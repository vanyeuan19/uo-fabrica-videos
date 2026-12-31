"""866: el gato y el vecino del espejo, estilo «Recortes». Gato oficial de Muse (gato/*.png, poses de la tarea 105) y foto real del espejo (espejo-33102.png, de cine/ref/espejo-luz-33102.jpg).
uso: sonido_rc.py 866 y luego video866.py hoja t1,t2… | foto t salida.png | todo"""
from comun import *
T=json.load(open(AQ+'/tiempos866.json'));s=T['s'];VA,VD=T['a'],T['d']
def letras(c,t,x,y,n,col='tinta',f='Anton',peso=0,centro=True):
    c.select_font_face(f,0,peso);c.set_font_size(n);e=c.text_extents(t);c.move_to(x-(e.x_advance/2 if centro else 0),y);c.set_source_rgb(*rgb(col));c.show_text(t)
def hojita(w,h,col='crema',borde=None):
    S,c=lienzo(w,h);ruta(c,[(9,14),(w-8,7),(w-14,h-9),(14,h-6)]);pinta(c,borde or col)
    if borde:ruta(c,[(28,32),(w-27,26),(w-32,h-28),(33,h-25)]);pinta(c,col)
    return S,c
def peine():
    S,c=lienzo(360,150);c.move_to(20,20);c.curve_to(120,2,240,2,340,20);c.line_to(340,62);c.line_to(20,62);c.close_path();pinta(c,'rosa')
    for i in range(16):x=24+i*20;ruta(c,[(x,58),(x+11,58),(x+9,136),(x+2,136)]);pinta(c,'rosa')
    return Pieza(puntos(arr(S),9,.10),10,'blanco',sombra=10)
def interro():
    S,c=hojita(860,560);ruta(c,[(9,14),(852,7),(850,126),(10,132)]);pinta(c,'rosa');letras(c,'INTERROGATORIO',430,104,92,'blanco')
    for i,(a,b) in enumerate((('Nombre','…'),('Domicilio','mi espejo'),('Dijo algo','nada'))):
        letras(c,a,56,236+i*112,56,f='Poppins',peso=1,centro=False);c.select_font_face('Poppins',0,1);c.set_font_size(56);letras(c,b,800-c.text_extents(b).x_advance,236+i*112,56,'verde','Poppins',1,False)
    c.set_source_rgb(*rgb('gris'));c.set_line_width(5)
    for y in(268,380):c.move_to(50,y);c.line_to(810,y);c.stroke()
    return Pieza(puntos(arr(S),11,.05),10,'blanco',sombra=20)
def globo():
    S,c=lienzo(360,260);ov(c,180,104,168,94,'blanco');ruta(c,[(90,170),(150,186),(70,250)]);pinta(c,'blanco');[ov(c,x,104,18,18,'tinta') for x in(110,180,250)];return Pieza(arr(S),11,'tinta',sombra=12)
def diploma():
    S,c=hojita(780,300,'amarillo','tinta');letras(c,'MODALES',300,150,118);letras(c,'conversación: 0',300,232,50,f='Poppins',peso=1);ov(c,640,150,92,92,'rosa');letras(c,'10',640,196,120,'blanco');return Pieza(puntos(arr(S),11,.07),13,'blanco',sombra=20)
def banda():
    S,c=lienzo(980,220);ruta(c,[(6,30),(120,30),(70,110),(120,190),(6,190)]);pinta(c,'A3154A');ruta(c,[(974,30),(860,30),(910,110),(860,190),(974,190)]);pinta(c,'A3154A');ruta(c,[(80,10),(900,10),(900,170),(80,170)]);pinta(c,'rosa');letras(c,'MÍSTER BAÑO 2027',490,132,102,'blanco');return Pieza(puntos(arr(S),11,.08),12,'blanco',sombra=18)
def renta():
    S,c=hojita(760,430,'amarillo','tinta');letras(c,'SE RENTA',380,190,160);letras(c,'media repisa',380,300,78,'rosa','Poppins',1);letras(c,'(la mitad chiquita)',380,372,44,f='Poppins',peso=1);return Pieza(puntos(arr(S),11,.07),13,'blanco',sombra=20)
def repisa():
    S,c=lienzo(1000,210);ruta(c,[(8,10),(992,10),(992,84),(8,84)]);pinta(c,'C98A4B');ruta(c,[(8,82),(992,82),(980,106),(20,106)]);pinta(c,'8E5A2B')
    for x in(170,830):ruta(c,[(x-20,104),(x+20,104),(x+14,200),(x-14,200)]);pinta(c,'8E5A2B')
    ruta(c,[(806,8),(816,8),(816,86),(806,86)]);pinta(c,'rosa');letras(c,'YO',410,66,56,'crema');letras(c,'TÚ',905,62,44,'crema');return Pieza(puntos(arr(S),11,.08),12,'blanco',sombra=20)
def brillo():
    S,c=lienzo(160,160);ps=[]
    for i in range(8):a=i*math.pi/4;r=74 if i%2==0 else 20;ps.append((80+r*math.sin(a),80-r*math.cos(a)))
    ruta(c,ps);pinta(c,'blanco');return Pieza(arr(S),0,sombra=6)
G=lambda n,al,**k:recorte(f'gato/{n}.png',al,**k)
P={n:G(n,900) for n in('ladeado','pata','frente','inocente','bostezo','echado','susto')};Pd=G('dormido',430);Pg=G('ladeado',1150)
# el espejo: la foto real, con otro gato (el mismo, volteado) del otro lado del vidrio
_i=cv2.imread(AQ+'/espejo-33102.png',-1);_i=cv2.resize(_i,(660,1102),interpolation=cv2.INTER_CUBIC);ME=Pieza(_i,13,'blanco',sombra=26);OQ=(ME.w-660)//2;KX=660/556
X0,Y0,X1,Y1=[int(round(v*KX))+OQ for v in(58,58,499,868)];VID=ME.a.copy();BOT=(slice(OQ+int(785*KX),OQ+int(829*KX)),slice(OQ+int(255*KX),OQ+int(301*KX)))
RE={}
def refl(n,al):
    if(n,al)not in RE:i=cv2.imread(f'{AQ}/gato/{n}.png',-1)[:,::-1];k=al/i.shape[0];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_AREA);a=i[...,3:]/255.;RE[n,al]=np.dstack([(i[...,:3]*a*np.array([.97,.93,.90])),i[...,3]]).astype(np.float32)
    return RE[n,al]
def espejo(fr,x,y,e,n=None,al=800,dx=0,dy=0,g=0,gi=0,extra=None):
    """espejo real; n = pose que se refleja, dx/dy = su lugar dentro del vidrio"""
    a=VID.copy()
    if n:
        r=refl(n,al);h,w=r.shape[:2];W2,H2=X1-X0,Y1-Y0;M=cv2.getRotationMatrix2D((w/2,h),gi,1);M[:,2]+=(W2/2-w/2+dx,H2-h+60+dy);z=cv2.warpAffine(r,M,(W2,H2),flags=cv2.INTER_LINEAR);f=a[Y0:Y1,X0:X1,:3];f[:]=np.clip(f*(1-z[...,3:]/255)+z[...,:3],0,255);
        for d in(-30,60):cv2.fillPoly(o:=np.zeros((H2,W2),np.uint8),[np.array([(W2*.55+d*2.2,0),(W2*.55+d*2.2+(50 if d<0 else 22),0),(d*2.2+(50 if d<0 else 22),H2*.72),(d*2.2,H2*.72)],np.int32)],255,cv2.LINE_AA);f[:]=np.clip(f+(o[...,None]/255.)*20,0,255)
    b=ME.a;ME.a=a;pega(fr,ME,x,y,e,g,1.5);ME.a=b
tit=texto('EL VECINO\nDEL ESPEJO',165,'blanco','tinta');fino=texto('¡PRECIOSO!',165,'amarillo','tinta');rem=texto('¡TRATO HECHO!',150,'amarillo','tinta')
pe,it,gl,di,ba,rt,rp,br=peine(),interro(),globo(),diploma(),banda(),renta(),repisa(),brillo();ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('El espejo con luz: ULTRA-10AEF · ultraofertas.mx',36)
def brillos(fr,t,L):
    for j,(x,y,e) in enumerate(L):u=.5+.5*math.sin(t*5+j*2.1);pega(fr,br,x,y,e*(.35+.65*u),t*40+j*30,.3,.2)
def esc1(t,q):
    # lo ve por primera vez: se asoman los dos al mismo tiempo
    fr=base('amarillo',q);b=2.2*math.sin(t*3);espejo(fr,735,960,.84,'ladeado',830,18-10*math.sin(t*3),0,1,-b);pega(fr,P['ladeado'],250,1090,.80,b,1.4);z=(t-VA[0])/VD[0];k,r=cae(z,.72,.09)
    if not k:pega(fr,tit,540,352,.86*cae(t,-.3)[0],-3+tb(q,3,.6),1.1)
    else:pega(fr,fino,540,330,k*1.0,-5+r+tb(q,4,.9),1.1);brillos(fr,t,((560,520,.8),(930,640,1),(620,1230,.7)))
    return fr
def esc2(t,q):
    # se peinan los dos, igualitos
    fr=base('noche',q);pega(fr,ran,540,820,1,(q//2)*3,0,0);v=t-s[1];p=math.sin(v*9);espejo(fr,770,830,.84,'pata',760,60,30,1.5,-2*p);X,Y=250,1050+(1-ent(v,.02))*800
    pega(fr,P['pata'],X,Y,.80,2*p,1.4);pega(fr,pe,X+172,Y+66+16*p,.62,-28+10*p,1);pega(fr,pe,648,1042+14*p,.50,28-10*p,.3,.2,ex=-1);return fr
def esc3(t,q):
    fr=base('verde',q);v=t-s[2];k,r=cae(v,.28);espejo(fr,800,1010,.60,'echado',620,0,0,2,1.5*math.sin(v*4));pega(fr,it,540,462,k*1.0,-2+r+tb(q,1,.4),1.3);pega(fr,P['echado'],330,1085+(1-ent(v,.02))*900,.66,1.6*math.sin(v*4),1.5);return fr
def esc4(t,q):
    # silencio total; aun así, diez en modales
    fr=base('cielo',q);v=t-s[3];z=(t-VA[3])/VD[3];espejo(fr,360,840,.92,'frente',860,0,10,-1.5,.8*math.sin(v*2));pega(fr,P['inocente'],850,1165+(1-ent(v,.05))*900,.66,1.5*math.sin(v*3),1.4)
    k,r=cae(v,.2)
    if k and z<.55:pega(fr,gl,780,430,k*1.1,r+2*math.sin(v*5),1)
    k,r=cae(z,.60,.10)
    if k:pega(fr,di,590,360,k*1.0,-4+r+tb(q,2,.6),1.3)
    return fr
def esc5(t,q):
    # el espejo de frente: se ve bien el producto
    fr=base('naranja',q);v=t-s[4];z=(t-VA[4])/VD[4];pega(fr,ray,540,850,1,(q//2)*3,0,0);k,r=cae(v,.02);espejo(fr,540,850,k*.96,'inocente',800,0,0,r*.3,1.3*math.sin(v*3));k,r=cae(z,.48,.11)
    if k:pega(fr,ba,540,1195,k*.90,-4+r+tb(q,2,.5),1.2)
    brillos(fr,t,((190,420,1),(900,560,1.1),(180,960,.8),(905,1010,.8)));return fr
def esc6(t,q):
    # media repisa: él ocupa casi toda
    fr=base('rosa',q);v=t-s[5];z=(t-VA[5])/VD[5];espejo(fr,850,640,.52,'susto',800,0,20,3,1.5*math.sin(v*4));pega(fr,rp,540,1265,1.0,0,1.4);pega(fr,Pd,430,1050-3*math.sin(v*2.5),.98+.008*math.sin(v*2.5),0,1.3);k,r=cae(z,.38,.09)
    if k:pega(fr,rt,340,540,k*.80,-4+r+tb(q,1,.5),1.2)
    k,r=cae(t,VA[5]+VD[5]+.05,.25)
    if k:pega(fr,rem,540,330,k*.86,-3+r,1.1)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,P['ladeado'],P['frente'],1010,.76)
SUB=[('Un vecino naranja, fino…','¡y precioso!','amarillo'),('¿También se peina','cuando yo me peino?','amarillo'),('¡Mucha copia,','y cero conversación!','amarillo'),('Ni una palabra…','pero qué modales.','amarillo'),('Bueno, admito','que tiene porte.','amarillo'),('Puede quedarse…','¡le rento media repisa!','amarillo'),('Somos UltraOfertas, la comunidad','que comparte ofertas y cupones','blanco')]
if __name__=='__main__':corre('866',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
