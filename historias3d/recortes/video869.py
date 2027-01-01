"""869: Luz y la báscula de las cosas importantes, estilo «Recortes». Luz oficial (luz/*.png), el abuelo de video867.py, Don Chon y la báscula de la foto real (bascula-31866.png, de corta868.py; lo único cambiado es lo que dice la pantalla).
uso: sonido_rc.py 869 y luego video869.py hoja t1,t2… | foto t salida.png | todo"""
from comun import *
from video867 import piedra,abuelo,hojita,placa,sello,letras,rr
T=json.load(open(AQ+'/tiempos869.json'));s=T['s'];VA,VD=T['a'],T['d']
BA=cv2.imread(AQ+'/bascula-31866.png',-1);_k=1.15
def bascula(a,b=''):
    """la báscula con un recado en la pantalla verde"""
    S,c=lienzo(840,420);c.rectangle(0,0,840,420);pinta(c,'12D67E');n=190 if b else 250
    c.select_font_face('Anton',0,0);c.set_font_size(n);w=c.text_extents(a).x_advance;n=min(n,n*760/max(w,1));letras(c,a,420,(215 if b else 300)-(190-n)*.3*(1 if b else 0),n,'0A2A1C')
    if b:c.set_font_size(110);c.select_font_face('Poppins',0,1);m=min(104,104*760/max(1,c.text_extents(b).x_advance));letras(c,b,420,364,m,'0A2A1C','Poppins',1)
    L=arr(S)[...,:3];h,w=BA.shape[:2];M=cv2.getPerspectiveTransform(np.float32([(0,0),(840,0),(840,420),(0,420)]),np.float32([(390,427),(598,366),(647,465),(444,528)]));z=cv2.warpPerspective(L,M,(w,h),flags=cv2.INTER_AREA);m=cv2.warpPerspective(np.full((420,840),255,np.uint8),M,(w,h),flags=cv2.INTER_AREA)[...,None]/255.
    i=BA.copy();i[...,:3]=i[...,:3]*(1-m)+z*(m>0)*1.;i=cv2.resize(i,None,fx=_k,fy=_k,interpolation=cv2.INTER_CUBIC);al=i[...,3:]/255.;i[...,:3]=i[...,:3]*al;return Pieza(i,13,'blanco',sombra=26)
def sobre():
    S,c=lienzo(620,420);rr(c,8,8,604,404,16);pinta(c,'FFF3D6');ruta(c,[(14,14),(606,14),(310,250)]);pinta(c,'F4DFB0');c.set_source_rgb(*rgb('D8BC82'));c.set_line_width(7);c.move_to(14,16);c.line_to(310,250);c.line_to(606,16);c.stroke()
    corazon(c,310,240,70,'rosa');letras(c,'SECRETO',310,384,82,'tinta');return Pieza(puntos(arr(S),11,.06),12,'blanco',sombra=18)
def corazon(c,x,y,r,col):c.move_to(x,y+r);c.curve_to(x-r*1.9,y-r*.2,x-r*.9,y-r*1.35,x,y-r*.45);c.curve_to(x+r*.9,y-r*1.35,x+r*1.9,y-r*.2,x,y+r);c.close_path();pinta(c,col)
def cora(n,t=None):
    S,c=lienzo(int(n*3.2),int(n*2.5));corazon(c,n*1.6,n*1.25,n,'rosa')
    if t:
        for i,x in enumerate(t.split('\n')):letras(c,x,n*1.6,n*(1.08+.48*i),n*.37,'blanco')
    return Pieza(puntos(arr(S),10,.10),12,'blanco',sombra=16)
def vale():
    S,c=hojita(820,520,'FFF3D6','rosa');letras(c,'VALE POR',410,170,110);letras(c,'1 abrazo',410,300,130,'rosa','Poppins',1);letras(c,'(de los apretados)',410,400,54,'tinta','Poppins',1);return Pieza(puntos(arr(S),11,.05),11,'blanco',sombra=20)
def mesa():
    S,c=lienzo(1000,420);rr(c,8,8,984,80,18);pinta(c,'C98A4B');ruta(c,[(60,86),(940,86),(924,412),(76,412)]);pinta(c,'8E5A2B')
    for x in(120,540):rr(c,x,130,340,120,14);pinta(c,'A86B36');ov(c,x+170,190,18,18,'amarillo')
    return Pieza(puntos(arr(S),11,.10),13,'blanco',sombra=20)
L=lambda n,al,**k:recorte(f'luz/{n}.png',al,**k)
Lp,Lsi,Lse,Lho=[L(k,1060) for k in('ladeada','silencio','senala','hombros')];Lfel,Lris=L('feliz',860),L('risa',860)
d0,d1=piedra(0),piedra(1);so,va,me=sobre(),vale(),mesa();hs=[cora(n) for n in(60,90,120)];hg=cora(250,'ABRAZO\nDE ABUELO')
b0,bs,bq,bp,bj,bm,bn=[bascula(*x) for x in(('¿ ... ?',),('SHHH...',),('QUIETO','1 secreto'),('UY...','pesando'),('JEFE','lo justo'),('MUCHO',),('NO CABE','¡auxilio!'))]
pj=placa('PESO OFICIAL','lo justo para mandar',860);tit=texto('¿CUÁNTO PESA\nUN SECRETO?',150,'blanco','tinta');rem=texto('¡NO CABE!',190,'amarillo','tinta');qq_=texto('¡QUIETECITO!',150,'amarillo','tinta')
ray,ran=rayos('F98A2B'),rayos('2B2A70');cod=tira('La báscula del video: ULTRA-Z3T3 · ultraofertas.mx',36)
def sobreb(fr,p,x,y,e,g,pz,ez,dy=0,gz=0):
    """la báscula p en (x, y) con algo encima; dy = lo que le falta para caer"""
    pega(fr,p,x,y,e,g,1.5);k=e*_k;px,py=x+(415-452)*k,y+(222-320)*k;pega(fr,pz,px,py-(pz.h/2-45)*ez+dy,ez,gz,1.1)
def esc1(t,q):
    fr=base('amarillo',q);b=8*abs(math.sin(t*5));pega(fr,Lp,820,960-b,.84,2*math.sin(t*5),1.4);pega(fr,me,400,1255,.72,0,1.3);sobreb(fr,b0,390,1045,.60,.5*math.sin(t*4),so,.62,0,4+2*math.sin(t*3));pega(fr,tit,540,345,.90*cae(t,-.3)[0],-2+tb(q,3,.6),1.1);return fr
def esc2(t,q):
    # la foto real de la báscula, con el secreto encima
    fr=base('noche',q);v=t-s[1];z=(t-VA[1])/VD[1];pega(fr,ran,540,820,1,(q//2)*3,0,0);pega(fr,Lsi,830,760+(1-ent(v,.05))*900,.80,2*math.sin(v*4),1.3);k,r=cae(v,.02);dy=-700*(1-ent(v,.12,.3));sobreb(fr,bs if z<.60 else bq,545,1070,.88*k,r*.3,so,.72,dy,3*math.sin(v*(7 if z<.6 else 0)));k,r=cae(z,.62,.09)
    if k:pega(fr,qq_,420,330,k*.86,-4+r+tb(q,1,.5),1.1)
    return fr
def esc3(t,q):
    # cae Don Chon
    fr=base('verde',q);v=t-s[2];z=(t-VA[2])/VD[2];abuelo(fr,265,760,.52,t,va2,-2);u=min(1,max(0,z/.16));tem=10*math.exp(-max(0,(z-.16)*VD[2])*7)*math.sin(t*60)*(z>.16);sobreb(fr,bp,618,1095+tem,.80,0,d0,.74,-900*(1-u*u),3*math.sin(v*4)*(z>.3));return fr
def esc4(t,q):
    fr=base('naranja',q);v=t-s[3];z=(t-VA[3])/VD[3];pega(fr,ray,540,850,1,(q//2)*3,0,0);pega(fr,Lse,215,960+(1-ent(v,.02))*900,.72,2*math.sin(v*4.5),1.4);sobreb(fr,bj,655,1095,.77,0,d1,.74,0,0);k,r=cae(z,.40,.14)
    if k:pega(fr,pj,560,330,k*.96,-3+r+tb(q,2,.5),1.2)
    return fr
def esc5(t,q):
    fr=base('cielo',q);v=t-s[4];abuelo(fr,540,880,1.0,t,va,-2)
    for j,(x,y) in enumerate(((120,620),(960,560),(930,1000),(130,1080))):u=.5+.5*math.sin(t*4+j*1.9);pega(fr,hs[j%3],x,y-14*u,.5+.25*u,8*math.sin(t*3+j),.8)
    return fr
def esc6(t,q):
    # el abrazo no cabe: se desborda
    fr=base('rosa',q);v=t-s[5];z=(t-VA[5])/VD[5]
    pega(fr,Lris,810,660+(1-ent(v,.05))*900,.56,3*math.sin(v*6),1.2);gr=.45+.62*suave((z-.05)/.55);tem=(5*math.sin(t*50) if .1<z<.62 else 0);sobreb(fr,bm if z<.60 else bn,500,1095+tem,.86,0,hg,gr,0,2.5*math.sin(v*5))
    for j in range(9):
        u=z-.30-.045*j
        if u>0:u*=VD[5];x=440+(j-4)*115*min(1.25,u*1.5);y=900-620*u+620*u*u;y<1380 and pega(fr,hs[j%3],x,y,.62,u*90*(1 if j%2 else -1),.8)
    k,r=cae(z,.62,.08)
    if k:pega(fr,rem,400,300,k*.90,-4+r,1.1)
    return fr
def esc7(t,q):return cierre(base('noche',q),t-s[6],t-VA[7],q,Lfel,Lris)
from video867 import periodico
va2=periodico()
SUB=[('¿Y ahora qué estás','pesando, jefa?','amarillo'),('¡Un secreto! Y mira…','¡se quedó quietecito!','blanco'),('¿Y el gerente, Don Chon,','cuánto marca?','amarillo'),('¡Pesa lo justo','para mandar!','blanco'),('¿Y un abrazo mío…','cuánto pesa?','amarillo'),('¡Uy, abuelito!','¡Ese no cabe en la pantalla!','blanco'),('Somos UltraOfertas, la comunidad','que comparte ofertas y cupones','blanco')]
if __name__=='__main__':corre('869',T,list(zip(s,(esc1,esc2,esc3,esc4,esc5,esc6,esc7))),SUB,cod,cod_en=(s[1],s[6]))
