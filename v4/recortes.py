"""Reels de ofertas con estilo «Recortes» (27 dic 2026, aprobado por Sergio): papel de colores, tijera y cuadro por cuadro.
Uso: python v4/recortes.py <trabajo>. Lee lo mismo que hf.py (voz y guion del sitio) y deja salida/<trabajo>.mp4 y .json.
Si algo falla sale con error y el flujo usa hf.py, así que no se pierde el clip. No pone el precio de antes ni el porcentaje.
hoja: python v4/recortes.py <trabajo> hoja  -> /tmp/recortes-<trabajo>.jpg"""
import sys,os,re,json,zlib,subprocess,textwrap
A4=os.path.dirname(os.path.abspath(__file__));sys.path[:0]=[A4,A4+'/recortes']
import render as R
from papel import *
import papel
SR=R.SR
# --- música y golpes propios del estilo ---
def _lp(x,k):X=np.fft.rfft(x);f=np.fft.rfftfreq(len(x),1/SR);return np.fft.irfft(X/(1+(f/k)**4),len(x))
def musica(dur):
    n=int(dur*SR);m=np.zeros(n+SR);g=np.random.default_rng(5);b=60/112;hz=lambda q:440*2**((q-69)/12);tt=lambda d:np.arange(int(d*SR))/SR;k=.1;j=0
    def put(s,t,v):i=int(t*SR);s=s[:len(m)-i];m[i:i+len(s)]+=s*v
    while k<dur-.4:
        c=[(45,57,60,64),(41,57,60,65),(48,55,60,64),(43,55,59,62)][(j//8)%4];h=j%8
        if h in(0,3,6):x=tt(.42);put(np.tanh(1.6*np.sin(2*np.pi*hz(c[0])*x))*np.exp(-x*6)*np.minimum(1,x*200),k,.42)
        if h in(0,4):x=tt(.22);put(np.sin(2*np.pi*(52*x+9*(1-np.exp(-x*32))/3.2))*np.exp(-x*13),k,.8)
        if h in(2,6):x=tt(.14);put((_lp(g.normal(size=len(x)),5200)-_lp(g.normal(size=len(x)),1100))*np.exp(-x*32),k,.45)
        if h%2:y=g.normal(size=2200);put((y-_lp(y,6000))*np.exp(-np.arange(2200)/420),k,.07)
        if h in(1,4,7):x=tt(.35);[put((np.sin(2*np.pi*hz(q+12)*x)+.4*np.sin(4*np.pi*hz(q+12)*x)*np.exp(-x*12))*np.exp(-x*13),k+z*.008,.10) for z,q in enumerate(c[1:])]
        k+=b/2;j+=1
    m=m[:n];t=np.arange(n)/SR;return (m/np.abs(m).max()*.62*np.minimum(1,np.minimum(t/.3,(dur-t)/1.2))).astype(np.float32)
_sfx=R.sfx
def sfx(t):
    g=np.random.default_rng(9)
    if t=='whoosh':n=int(.36*SR);x=_lp(g.normal(size=n),5200)-_lp(g.normal(size=n),900);return (x*np.interp(np.arange(n),np.linspace(0,n,28),g.uniform(.15,1,28))*np.sin(np.pi*np.arange(n)/n)**.6*.5).astype(np.float32)
    if t=='pop':x=np.arange(int(.26*SR))/SR;return ((np.sin(2*np.pi*(120*x-120*x*x))*np.exp(-x*17)+_lp(g.normal(size=len(x)),2600)*np.exp(-x*75)*.8)*.45).astype(np.float32)
    return _sfx(t)
R.musica,R.sfx=musica,sfx
# --- piezas ---
def limpio(t):return re.sub(r'\s+',' ',re.sub('[^\u0020-\u024f¡¿«»–—…“”’]','',str(t or ''))).strip()
def ancho(t,n,f,p=0):s,c=lienzo(8,8);c.select_font_face(f,0,p);c.set_font_size(n);return c.text_extents(t)[4]
def parte(t,mx,ns,f,p,maxl):
    """tamaño más grande con el que cabe el texto en maxl renglones, sin cortar palabras"""
    ws=t.split()
    for n in ns:
        L=[];l=''
        for w in ws:
            q=(l+' '+w).strip()
            if l and ancho(q,n,f,p)>mx:L.append(l);l=w
            else:l=q
        L.append(l)
        if len(L)<=maxl and all(ancho(x,n,f,p)<=mx for x in L):return n,L
    return n,L
def letras(t,mx,col='blanco',papel_='tinta',ns=range(200,79,-10),maxl=3,**k):n,L=parte(limpio(t).upper(),mx,ns,'Anton',0,maxl);return texto('\n'.join(L),n,col,papel_,baile=2.2,**k)
def nota(t,mx,n0=54,col='tinta',papel_='crema',maxl=3):
    """papelito con texto normal"""
    n,L=parte(limpio(t),mx,range(n0,33,-2),'Poppins',1,maxl);w=int(max(ancho(x,n,'Poppins',1) for x in L)+n*1.5);h=int(n*1.28*len(L)+n*.95);s,c=lienzo(w,h);r=n*.14
    ruta(c,[(r,r*1.4),(w*.42,r*.3),(w-r,r*1.6),(w-r*.3,h-r*1.3),(w*.55,h-r*.3),(r*.3,h-r)]);pinta(c,papel_);c.select_font_face('Poppins',0,1);c.set_font_size(n);c.set_source_rgb(*rgb(col))
    for i,x in enumerate(L):c.move_to((w-c.text_extents(x)[4])/2,n*.48+n*1.28*(i+.5)+n*.35);c.show_text(x)
    return Pieza(arr(s),0,sombra=10)
def rayos(col,n=14):
    s,c=lienzo(2300,2300)
    for i in range(n):a=i*2*math.pi/n;d=math.pi/n*.5;ruta(c,[(1150,1150),(1150+1140*math.cos(a-d),1150+1140*math.sin(a-d)),(1150+1140*math.cos(a+d),1150+1140*math.sin(a+d))]);pinta(c,col)
    a=arr(s);a[...,:3]=np.clip(a[...,:3]*grano(2300,2300,.8)[...,None],0,255);return Pieza(a,0,sombra=5)
def estallido(col,z,n=13):
    s,c=lienzo(z,z);ps=[]
    for i in range(n*2):a=i*math.pi/n+rng.uniform(-.06,.06);r=z*.49*(1 if i%2 else .70)*rng.uniform(.93,1);ps.append((z/2+r*math.cos(a),z/2+r*math.sin(a)))
    ruta(c,ps);pinta(c,col);return Pieza(puntos(arr(s),12,.12),0)
def etiqueta(precio):
    n=212
    while ancho(precio,n,'Anton')>545:n-=6
    s,c=lienzo(760,470);ruta(c,[(120,20),(745,34),(735,450),(118,440),(14,232)]);pinta(c,'amarillo');ov(c,96,232,26,26,'tinta');c.set_source_rgb(*rgb('tinta'));c.select_font_face('Poppins',0,1);c.set_font_size(54);c.move_to(170,112);c.show_text('Precio de hoy');c.select_font_face('Anton',0,0);c.set_font_size(n);c.move_to(162,250+n*.44);c.show_text(precio);c.select_font_face('Poppins',0,1);c.set_font_size(40);c.move_to(170,412);c.show_text('Puede cambiar');return Pieza(puntos(arr(s),10,.08),13,'blanco')
def foto(f,alto,mx,gris):
    """(pieza, recortada). Fondo blanco: recorte con tijera. Otro fondo: foto impresa pegada con cinta."""
    i=cv2.imread(f);assert i is not None,'foto ilegible '+f
    g=i.min(axis=2);h,w=g.shape;b=np.concatenate([g[:4].ravel(),g[-4:].ravel(),g[:,:4].ravel(),g[:,-4:].ravel()]);corta=(b>240).mean()>.80
    if corta:
        n,l,st,_=cv2.connectedComponentsWithStats((g>246).astype(np.uint8));mn=h*w*.0006;bo=set(np.unique(np.concatenate([l[0],l[-1],l[:,0],l[:,-1]])));bl=np.isin(l,[k for k in range(1,n) if k in bo or (st[k,4]>mn*4 and i[l==k].min(axis=1).mean()>253.5)]);m=(~bl).astype(np.uint8)*255;n,l,st,_=cv2.connectedComponentsWithStats(m)
        if n<2:corta=False
        else:
            mx_=st[1:,4].max();m=np.isin(l,[k for k in range(1,n) if st[k,4]>max(mn*.5,mx_*.012)]).astype(np.uint8)*255;x,y,ww,hh=cv2.boundingRect(m);q=(m[y:y+hh,x:x+ww]>0).mean();corta=ww*hh>h*w*.06 and q>.10
    if corta:x,y=max(0,x-3),max(0,y-3);i=i[y:y+hh+6,x:x+ww+6];m=m[y:y+hh+6,x:x+ww+6]
    else:  # fondo liso: se recorta el aire de sobra alrededor del producto
        bb=np.concatenate([i[:5].reshape(-1,3),i[:,:5].reshape(-1,3),i[:,-5:].reshape(-1,3)]).astype(np.float32);med=np.median(bb,0)
        if np.abs(bb-med).max(1).mean()<9:
            d=(np.abs(cv2.GaussianBlur(i,(0,0),2).astype(np.float32)-med).max(2)>42).astype(np.uint8)
            if d.mean()>.03:x,y,ww,hh=cv2.boundingRect(d);q=int(max(ww,hh)*.10)+6;i=i[max(0,y-q):y+hh+q,max(0,x-q):x+ww+q]
    h,w=i.shape[:2];k=min(alto/h,mx/w);z=(max(2,int(w*k)),max(2,int(h*k)));it=cv2.INTER_LANCZOS4 if k>1 else cv2.INTER_AREA;i=cv2.resize(i,z,interpolation=it).astype(np.float32)
    i=np.clip(i+(i-cv2.GaussianBlur(i,(0,0),max(1.5,k*1.6)))*(.8 if k>1 else .25),0,255)
    if gris:
        g=cv2.cvtColor(i.astype(np.uint8),cv2.COLOR_BGR2GRAY).astype(np.float32);g=255*(g/255)**.86;g=np.clip((g-118)*1.18+118,0,255);Y,X=np.mgrid[0:z[1],0:z[0]].astype(np.float32);t=(np.cos((X+Y)/7*2.2214)*np.cos((X-Y)/7*2.2214)+1)/2*255;g=(20+(g*.76+np.clip((g-t)*2.2+128,0,255)*.24)*.91)*grano(z[1],z[0],.6);i=np.dstack([g*1.03,g,g*.97])
    i=np.clip(i,0,255)
    if corta:
        m=cv2.GaussianBlur(cv2.resize(m,z,interpolation=cv2.INTER_CUBIC),(0,0),max(.8,k*.9)).astype(np.float32);m=np.clip((m-105)*4,0,255);return Pieza(np.dstack([i*(m/255)[...,None],m]).astype(np.uint8),20,recto=3.2,sombra=22),True
    b=24;a=np.full((z[1]+2*b,z[0]+2*b,4),255,np.uint8);a[...,:3]=np.clip(np.array(bgr('FFFDF7'),np.float32)*grano(*a.shape[:2],.5)[...,None],0,255);a[b:-b,b:-b,:3]=i;a=cv2.copyMakeBorder(a,34,0,0,0,cv2.BORDER_CONSTANT,value=(0,0,0,0));w=a.shape[1];ci=cv2.fillPoly(np.zeros(a.shape[:2],np.uint8),[np.int32([(w//2-120,8),(w//2+118,2),(w//2+122,62),(w//2-116,68)])],255)>0;a[ci]=np.array([*bgr('amarillo'),255],np.uint8);return Pieza(a,0,sombra=20),False
def cae(t,t0,d=.30):
    u=(t-t0)/d
    if u<0:return 0,0
    if u>=1:v=t-t0-d;return 1+.05*math.exp(-v*9)*math.cos(v*30),0
    return 1+.7*(1-u)**2,13*(1-u)
def ent(t,t0,d=.35):u=min(1,max(0,(t-t0)/d))-1;return 1+2.7*u**3+1.7*u*u
def suave(u):u=min(1,max(0,u));return u*u*(3-2*u)
def tb(q,k,a=1.):n=math.sin(q*12.9898+k*78.233)*43758.5453;return (n-math.floor(n)-.5)*2*a
TONO=dict(amarillo='FFD75E',noche='2C3A7C',verde='1FAE93',rosa='F04A8B',naranja='F98A2B')
class Reel:
    def __init__(s,trab,c):
        s.c=c;s.S=c['segs'];s.D=c['total'];h=zlib.crc32(trab.encode());papel.rng=np.random.default_rng(h);O=[['amarillo','noche','verde','rosa','naranja'],['rosa','verde','noche','amarillo','naranja'],['verde','amarillo','rosa','noche','naranja'],['noche','rosa','amarillo','verde','naranja']][h//7%4]
        s.f=[];s.G=[];s.hj={k:hoja(k) for k in O};s.ray={};s.R=[Rasgado(['abajo','derecha','arriba','izquierda'][(k+h)%4]) for k in range(len(s.S))]
        im=[x['img'] for x in s.S if x.get('img')]
        s.ini=[0.]+[x['t0']-.2 for x in s.S[1:]];ult=im[0];j=0
        for k,x in enumerate(s.S):
            T=x['tipo'];col=O[4] if T=='precio' else O[1] if T=='cierre' else O[j%4];j+=T not in('precio','cierre');s.f.append(col);f=os.path.join(A4,x.get('img') or ult);g=dict(T=T)
            if T=='gancho':t=letras(x['titulo'],900,maxl=3,ns=range(180,79,-10));y=1450-(t.h-88)/2;al=min(900,int(y-(t.h-88)/2-215+70));g.update(t=t,y=y,py=215+al/2,p=foto(f,al,900,True)[0],e=estallido({'amarillo':'rosa','rosa':'amarillo','verde':'amarillo','noche':'naranja'}[col],min(1040,al+240)))
            elif T=='foto':a=letras(x.get('rotulo') or s.c.get('modelo'),880,'amarillo' if col!='amarillo' else 'blanco',maxl=2,ns=range(150,63,-8));b=nota(x.get('detalle'),820,50) if limpio(x.get('detalle')) else None;y0=250+a.h-88;y1=1450-(b.h-55 if b else 0);al=y1-y0+30;p=foto(f,al-60,860,False)[0];g.update(a=a,b=b,p=p,ya=205+(a.h-88)/2,py=(y0+y1)/2+12,yb=1450-(b.h-55)/2 if b else 0)
            elif T=='specs':
                p,cc=foto(f,440,780,False)
                if cc and (p.w-140)/max(1,p.h-140)>3:f=os.path.join(A4,im[0])
                g.update(p=foto(f,440,780,False)[0],n=[s.boleto(y,i) for i,y in enumerate(x.get('specs',[])[:3])],ks=x.get('ks') or [])
            elif T=='ideal':g.update(p=foto(f,700,800,True)[0],a=texto('IDEAL PARA',150,'blanco','tinta',baile=2.2),n=[letras(y,430,q,ns=range(104,43,-6),maxl=1) for y,q in zip(x.get('chips',[])[:3],('amarillo','cielo','crema'))])
            elif T=='precio':g.update(p=foto(os.path.join(A4,im[0]),570,820,False)[0],r=rayos(TONO['naranja']),e=etiqueta(R_pesos(s.c.get('precio'))),n=nota(nombre(s.c),860,48,'crema','tinta',2))
            elif T=='cierre':g.update(p=foto(os.path.join(A4,im[0]),560,760,True)[0],l=logo(),a=letras('Enlace en ultraofertas.mx',900,'amarillo' if col!='amarillo' else 'blanco',maxl=2,ns=range(190,99,-10)))
            else:g.update(p=foto(f,700,840,False)[0],a=letras(x.get('titulo') or x.get('sub'),900,maxl=3,ns=range(130,55,-6)))
            s.G.append(g)
        s.cap=[]
        for x in s.S:
            ws=x.get('palabras') or [];g=[]
            for j,w in enumerate(ws):
                g.append(w);fin=re.search(r'[.!?;:]$|,$',w['w'])
                sg=' '.join(z['w'] for z in g)+' '+(ws[j+1]['w'] if j+1<len(ws) else '');
                if len(g)>=5 or len(sg)>30 or (fin and len(g)>1) or j==len(ws)-1 or (fin and w['w'][-1] in '.!?'):s.cap.append([g[0]['t'],ws[j+1]['t'] if j+1<len(ws) else x['t1']+.15,' '.join(q['w'] for q in g)]);g=[]
        s.cp={}
        n,L=parte(limpio(s.c.get('pie')),940,range(27,21,-1),'Poppins',1,3);w=int(max(ancho(x,n,'Poppins',1) for x in L)+40);hh=int(n*1.32*len(L)+24);q,c2=lienzo(w,hh);ruta(c2,[(3,4),(w-4,1),(w-1,hh-4),(1,hh-1)]);pinta(c2,'tinta');c2.select_font_face('Poppins',0,1);c2.set_font_size(n);c2.set_source_rgb(*rgb('crema'))
        for i,x in enumerate(L):c2.move_to((w-c2.text_extents(x)[4])/2,12+n*1.32*(i+.5)+n*.35);c2.show_text(x)
        s.pie=Pieza(arr(q),0,sombra=6)
    def boleto(s,y,i):
        a,b=limpio(y[1]),limpio(y[2]);w=880;n,L=parte(b,w-190,range(36,27,-1),'Poppins',1,2);na,La=parte(a.upper(),w-190,range(66,39,-3),'Anton',0,1);h=int(na*1.25+n*1.3*len(L)+44) if b else int(na*1.7);q,c=lienzo(w,h);ruta(c,[(5,8),(w*.5,2),(w-6,9),(w-2,h-6),(w*.45,h-2),(2,h-9)]);pinta(c,['crema','blanco','FFE9B0'][i%3]);ov(c,74,h/2,40,40,['rosa','verde','naranja'][i%3]);c.set_source_rgb(*rgb('blanco'));c.set_line_width(12);c.set_line_cap(1);c.set_line_join(1);c.move_to(55,h/2+2);c.line_to(69,h/2+17);c.line_to(94,h/2-15);c.stroke()
        c.set_source_rgb(*rgb('tinta'));c.select_font_face('Anton',0,0);c.set_font_size(na);c.move_to(144,18+na*.98);c.show_text(La[0]);c.select_font_face('Poppins',0,1);c.set_font_size(n)
        if b:
            for k,x in enumerate(L):c.move_to(144,18+na*1.22+n*1.3*(k+.5)+n*.35);c.show_text(x)
        return Pieza(arr(q),0,sombra=12)
    def esc(s,k,t,q):
        dx,dy=[(0,0),(9,4),(3,11),(12,7)][q%4];fr=s.hj[s.f[k]][20+dy:20+dy+H,20+dx:20+dx+W].copy();g=s.G[k];v=t-s.ini[k]+(.62 if k==0 else 0);T=g['T'];m=1+.012*math.sin(v*4);w=2.2*math.sin(v*1.5)
        if T=='gancho':
            pega(fr,g['e'],540,g['py'],1+.03*tb(q,1),q*7,.3,.25);e,r=cae(v,.0);pega(fr,g['p'],540,g['py'],e*m,w-r,1.5);e,r=cae(v,.5)
            if e:pega(fr,g['t'],540,g['y'],e,-2+r+tb(q,3,.6),1)
        elif T=='foto':
            e,r=cae(v,.12);pega(fr,g['a'],540,g['ya'],e,-1.5-r+tb(q,2,.5),.9);e,r=cae(v,.3);pega(fr,g['p'],540,g['py'],e*m,w+r,1.5)
            if g['b'] and v>.8:pega(fr,g['b'],540+(1-ent(v,.8))*1000,g['yb'],1,1,.8)
        elif T=='specs':
            e,r=cae(v,.1);pega(fr,g['p'],540,440,e*m,w-r,1.4);y=1452-sum(p.h-36 for p in g['n'])
            for i,p in enumerate(g['n']):
                h=p.h-52;t0=(g['ks'][i] if i<len(g['ks']) else s.S[k]['t0']+i)-.05;yy=y+h/2;y+=h+16
                if t>t0:pega(fr,p,540+(1-ent(t,t0))*(1000 if i%2 else -1000),yy,1,[-1.3,1,-.8][i%3]+tb(q,i,.2),.7)
        elif T=='ideal':
            e,r=cae(v,.1);pega(fr,g['a'],540,325,e,-3-r+tb(q,2,.5),.9);e,r=cae(v,.25);pega(fr,g['p'],540,790,e*m,w+r,1.5)
            for i,p in enumerate(g['n']):
                e,r=cae(t,s.S[k]['t0']+.5+i*.45)
                if e:pega(fr,p,[285,795,540][i],[1130,1190,1345][i],e,[-7,6,-2][i]+r+tb(q,i+4,.8),1)
        elif T=='precio':
            pega(fr,g['r'],540,640,1,(q//2)*4,0,0);e,r=cae(v,.1);pega(fr,g['p'],540,510,e*m,w-r,1.5);pega(fr,g['n'],540,960-(g['n'].h-55)/2+(1-ent(v,.4))*900,1 if v>.4 else 0,-1.2,.7);e,r=cae(t,s.S[k]['t0']+3.45)
            if e:pega(fr,g['e'],540,1222,e*.97,-4+r+tb(q,3,.6),1.3)
        elif T=='cierre':
            pega(fr,g['l'],540,320-(1-ent(v,.1))*500,.86,-1.5,1);e,r=cae(v,.25);pega(fr,g['p'],540,745,e*m,w-r,1.4);e,r=cae(v,.6)
            if e:pega(fr,g['a'],540,1245,e*(1+.02*math.sin(v*6)),-2+r+tb(q,3,.6),1)
        else:e,r=cae(v,.1);pega(fr,g['p'],540,700,e*m,w-r,1.4);pega(fr,g['a'],540,1260,ent(v,.4) if v>.4 else 0,-2,1)
        return fr
    def cuadro(s,t):
        t=max(0,t);q=int(t*8);k=max(i for i,a in enumerate(s.ini) if t>=a-1e-6);fr=s.esc(k,t,q);u=(t-s.ini[k])/.34
        if k and u<1:fr=s.R[k].une(s.esc(k-1,t,q),fr,suave(u*1.05))
        for i,(a,b,x) in enumerate(s.cap):
            if a<=t<b:
                if i not in s.cp:s.cp[i]=nota(x,930,50,'crema','tinta',1)
                pega(fr,s.cp[i],540,1515,min(1,.86+(t-a)*1.4),.5 if i%2 else -.5,.7);break
        pega(fr,s.pie,540,1650,1,0,.3,.2);return fr
def nombre(c):a,b=limpio(c.get('marca')),limpio(c.get('modelo'));return b if b.lower().startswith(a.lower()) else a+' '+b
def R_pesos(v):return '$'+format(int(round(float(v))),',')
def logo():
    i=cv2.imread(A4+'/recortes/logo.png',-1);k=700/i.shape[1];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_AREA);h,w=i.shape[:2];s,c=lienzo(w+80,h+70);ruta(c,[(8,14),(w*.5,4),(w+70,12),(w+74,h+60),(w*.6,h+66),(5,h+58)]);pinta(c,'blanco');a=arr(s);r=a[35:35+h,40:40+w]
    if i.shape[2]==4:o=i[...,3:]/255.;r[...,:3]=r[...,:3]*(1-o)+i[...,:3]*o
    else:r[...,:3]=np.minimum(r[...,:3],i[...,:3])
    return Pieza(a,0,sombra=14)
def main(trab,hoja_=False):
    c,audio=R.construir(trab);assert all(x['tipo'] in('gancho','foto','specs','ideal','precio','cierre') for x in c['segs']),'guion no apto';v=Reel(trab,c)
    if hoja_:
        os.remove(audio);ts=[]
        for k,a in enumerate(v.ini):b=v.ini[k+1] if k+1<len(v.ini) else v.D;ts+=[a+(b-a)*.35,b-.25]
        L=[cv2.resize(v.cuadro(t),(432,768),interpolation=cv2.INTER_AREA) for t in ts];cv2.imwrite(f'/tmp/recortes-{trab}.jpg',np.vstack([np.hstack(L[i:i+6]) for i in range(0,len(L),6)]),[1,86]);return
    out=os.path.join(R.RAIZ,'salida',trab+'.mp4');tmp=out[:-4]+'.tmp.mp4'
    P=subprocess.Popen(['ffmpeg','-y','-v','error','-f','rawvideo','-pix_fmt','rgb24','-s',f'{W}x{H}','-r',str(F),'-i','-','-i',audio,'-c:v','libx264','-preset','veryfast','-crf','22','-maxrate','4M','-bufsize','8M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-shortest','-movflags','+faststart',tmp],stdin=subprocess.PIPE)
    for i in range(int(v.D*F)):P.stdin.write(cv2.cvtColor(v.cuadro(i/F),cv2.COLOR_BGR2RGB).tobytes())
    P.stdin.close();assert P.wait()==0 and os.path.getsize(tmp)>200000,'ffmpeg';os.remove(audio);os.replace(tmp,out);json.dump({'trabajo':trab,'plantilla':'recortes','duracion':c['total']},open(os.path.join(R.RAIZ,'salida',trab+'.json'),'w'));print('listo',out)
if __name__=='__main__':main(sys.argv[1],len(sys.argv)>2)
