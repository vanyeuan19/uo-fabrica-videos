"""Estilo «Recortes» de UltraOfertas: papel de colores, tijera, medios tonos y cuadro por cuadro. Todo dibujado aquí; solo la foto del producto es ajena."""
import cv2,math,os,shutil,subprocess,numpy as np
_f=os.path.expanduser("~/.fonts");os.makedirs(_f,exist_ok=True)
for _n in ("Poppins-Bold.ttf","Anton-Regular.ttf"):
    if not os.path.exists(_f+"/"+_n):shutil.copy(os.path.join(os.path.dirname(os.path.abspath(__file__)),"fuentes",_n),_f)
subprocess.run(["fc-cache","-f",_f],capture_output=True)
try:
    if os.environ.get("UO_CFFI"):raise ImportError
    import cairo
except ImportError:import cairocffi as cairo
AQ=os.path.dirname(os.path.abspath(__file__));W,H,F=1080,1920,24
rng=np.random.default_rng(7)
C=dict(naranja='F2661A',amarillo='FFC524',noche='20285E',rosa='E4236F',verde='0F9A7F',crema='FBF1DC',tinta='17162B',cielo='6CC5E9',blanco='FFFFFF',cafe='9A5A2C',gris='C9CCD6')
def rgb(n):h=C.get(n,n);return tuple(int(h[i:i+2],16)/255 for i in(0,2,4))
def bgr(n):return tuple(int(v*255) for v in rgb(n)[::-1])
def ruido(h,w,k):
    n=rng.random((max(2,h//k+2),max(2,w//k+2)),np.float32);return cv2.resize(n,(w,h),interpolation=cv2.INTER_CUBIC)-.5
def grano(h,w,f=1.):return 1+f*(ruido(h,w,1)*.085+ruido(h,w,3)*.05+ruido(h,w,240)*.10)
def hoja(col,h=H+80,w=W+80):
    a=np.ones((h,w,3),np.float32)*np.array(bgr(col),np.float32);p=ruido(h,w,190)+.5*ruido(h,w,70)
    a*=(grano(h,w)+np.clip(cv2.Sobel(p,cv2.CV_32F,1,1,ksize=5)*1.2,-.05,.05))[...,None]
    for _ in range(420):
        x,y=int(rng.integers(0,w)),int(rng.integers(0,h));q=rng.uniform(0,6.28);l=rng.uniform(5,17);cv2.line(a,(x,y),(int(x+math.cos(q)*l),int(y+math.sin(q)*l)),tuple(float(v) for v in a[y,x]*rng.choice([.9,1.09])),1,cv2.LINE_AA)
    return np.clip(a,0,255).astype(np.uint8)
def lienzo(w,h):
    s=cairo.ImageSurface(cairo.FORMAT_ARGB32,w,h);return s,cairo.Context(s)
def arr(s):s.flush();return np.frombuffer(s.get_data(),np.uint8).reshape(s.get_height(),s.get_stride()//4,4)[:,:s.get_width()].copy()
def puntos(a,paso=9,f=.26):
    """sombra de imprenta: puntos que crecen hacia abajo a la derecha"""
    h,w=a.shape[:2];y,x=np.mgrid[0:h,0:w].astype(np.float32);u=(x+y)/paso*np.pi/1.414;v=(x-y)/paso*np.pi/1.414
    t=(np.cos(u)*np.cos(v)+1)/2;g=np.clip((x/w*.45+y/h*.75)-.25,0,.8);m=np.clip((g-t)*6+.5,0,1)*f
    a[...,:3]=(a[...,:3]*(1-m[...,None])).astype(np.uint8);return a
class Pieza:
    """recorte listo para pegar: imagen con orilla de papel y su sombra"""
    def __init__(s,a,orilla=15,papel='crema',recto=2.6,sombra=17):
        q=orilla+sombra*2+6;a=cv2.copyMakeBorder(a,q,q,q,q,cv2.BORDER_CONSTANT,value=(0,0,0,0));h,w=a.shape[:2];al=a[...,3]
        if orilla:
            m=cv2.dilate((al>90).astype(np.uint8)*255,cv2.getStructuringElement(cv2.MORPH_ELLIPSE,(2*orilla+1,)*2));k,_=cv2.findContours(m,cv2.RETR_CCOMP,cv2.CHAIN_APPROX_NONE)
            m=np.zeros((h*2,w*2),np.uint8);cv2.fillPoly(m,[cv2.approxPolyDP(c,recto,True)*2 for c in k if cv2.contourArea(c)>500],255);m=cv2.resize(m,(w,h),interpolation=cv2.INTER_AREA)
            f=m[...,None]/255.;p=np.array(bgr(papel),np.float32)*grano(h,w,.7)[...,None]*f;b=a[...,:3]+p*(1-al[...,None]/255.);t=np.maximum(m,al)
            a=np.dstack([np.minimum(np.clip(b,0,255),t[...,None]),t]).astype(np.uint8)
        s.a=a;s.w,s.h=w,h;s.s=cv2.GaussianBlur(a[...,3],(0,0),sombra*.55)
def pega(fr,p,x,y,e=1.,g=0.,alza=1.,op=.42,ex=None):
    if e<=.01:return
    M=cv2.getRotationMatrix2D((p.w/2,p.h/2),g,1);S=np.diag([(ex or 1)*e,e]);A=S@M[:,:2]if ex else e*M[:,:2];M=np.hstack([A,(np.array([x,y])-A@np.array([p.w/2,p.h/2]))[:,None]])
    c=(M@np.array([[0,p.w,p.w,0],[0,0,p.h,p.h],[1,1,1,1.]]));d=int(26*alza)+2
    x0,y0=max(0,int(c[0].min())),max(0,int(c[1].min()));x1,y1=min(W,int(c[0].max())+d),min(H,int(c[1].max())+d)
    if x1<=x0 or y1<=y0:return
    r=fr[y0:y1,x0:x1];n=(x1-x0,y1-y0);M[:,2]-=(x0,y0);it=cv2.INTER_AREA if e<.6 else cv2.INTER_LINEAR
    if op:
        N=M.copy();N[:,2]+=(11*alza,19*alza);z=cv2.warpAffine(p.s,N,n,flags=it);z=cv2.merge([255-cv2.convertScaleAbs(z,alpha=op)]*3);cv2.multiply(r,z,r,1/255)
    b=cv2.warpAffine(p.a,M,n,flags=it);k=255-b[...,3];cv2.multiply(r,cv2.merge([k]*3),r,1/255);cv2.add(r,b[...,:3],r)
def ruta(c,ps,cierra=True):
    c.move_to(*ps[0]);[c.line_to(*q) for q in ps[1:]];cierra and c.close_path()
def pinta(c,col):c.set_source_rgb(*rgb(col));c.fill()
def ov(c,x,y,a,b,col,g=0):c.save();c.translate(x,y);c.rotate(g);c.scale(a,b);c.arc(0,0,1,0,6.2832);c.restore();pinta(c,col)
def texto(t,n,col='tinta',papel='crema',orilla=15,baile=3.,fuente='Anton',peso=0,sombra=14,junto=.0):
    """letras cortadas a mano: cada una un poco chueca"""
    s,c=lienzo(10,10);c.select_font_face(fuente,0,peso);c.set_font_size(n);L=t.split('\n');an=[[c.text_extents(q)[4]+n*junto for q in l] for l in L];w=int(max(map(sum,an))+n*.5);lh=n*1.18;h=int(lh*len(L)+n*.35)
    s,c=lienzo(w,h);c.select_font_face(fuente,0,peso)
    for i,l in enumerate(L):
        x=(w-sum(an[i]))/2
        for q,av in zip(l,an[i]):
            c.save();c.translate(x+av/2,lh*(i+.5)+n*.12);c.rotate(math.radians(rng.uniform(-baile,baile)));c.set_font_size(n*(1+rng.uniform(-.01,.01)*baile));e=c.text_extents(q);c.move_to(-e[4]/2,n*.40+rng.uniform(-1,1)*baile);c.set_source_rgb(*rgb(col));c.show_text(q);c.restore();x+=av
    return Pieza(puntos(arr(s),8,.10),orilla,papel,sombra=sombra)
def tira(t,n,col='crema',papel='tinta',fuente='Poppins'):
    """renglón chico sobre una tira de papel cortada"""
    s,c=lienzo(10,10);c.select_font_face(fuente,0,1);c.set_font_size(n);e=c.text_extents(t);w,h=int(e[4]+n*1.5),int(n*2);s,c=lienzo(w,h);r=n*.13
    ruta(c,[(r,r*1.5),(w*.4,r*.4),(w-r,r*1.7),(w-r*.3,h-r*1.4),(w*.55,h-r*.4),(r*.3,h-r)]);pinta(c,papel);c.select_font_face(fuente,0,1);c.set_font_size(n);c.set_source_rgb(*rgb(col));c.move_to(n*.75,h/2+n*.35);c.show_text(t);return Pieza(arr(s),0,sombra=10)
def producto(f,alto,contraste=1.25):
    """foto con fondo blanco -> recorte en blanco y negro de revista"""
    i=cv2.imread(f);g=cv2.cvtColor(i,cv2.COLOR_BGR2GRAY);n,l,st,_=cv2.connectedComponentsWithStats((g>246).astype(np.uint8));bl=np.isin(l,[k for k in range(1,n) if st[k,4]>150]);m=(~bl).astype(np.uint8)*255;n,l,st,_=cv2.connectedComponentsWithStats(m);m=(l==1+np.argmax(st[1:,4])).astype(np.uint8)*255
    x,y,w,h=cv2.boundingRect(m);x-=3;y-=3;w+=6;h+=6;k=alto/h;z=(int(w*k),alto);g=cv2.resize(g[y:y+h,x:x+w],z,interpolation=cv2.INTER_LANCZOS4).astype(np.float32);m=cv2.resize(m[y:y+h,x:x+w],z,interpolation=cv2.INTER_CUBIC);m=cv2.GaussianBlur(m,(0,0),k*.9);m=np.clip((m.astype(np.float32)-120)*5,0,255)
    g=g+(g-cv2.GaussianBlur(g,(0,0),4))*1.1;g=cv2.GaussianBlur(g,(0,0),.8);g=255*np.clip(g/255,0,1)**.80;g=np.clip((g-110)*contraste+110,0,255)
    Y,X=np.mgrid[0:z[1],0:z[0]].astype(np.float32);p=7.;t=(np.cos((X+Y)/p*2.2214)*np.cos((X-Y)/p*2.2214)+1)/2*255;d=np.clip((g-t)*2.2+128,0,255);g=g*.74+d*.26;g=(22+g*.90)*grano(z[1],z[0],.6)
    return Pieza((np.dstack([g*1.04,g,g*.97,np.full_like(g,255)]).clip(0,255)*(m/255)[...,None]).astype(np.uint8),20,recto=3.2,sombra=24)
def orilla_rota(n,amp):
    v=np.zeros(n,np.float32)
    for k,a in((260,1.),(70,.5),(19,.28),(5,.16)):v+=np.interp(np.arange(n)/k,np.arange(n//k+3),rng.uniform(-1,1,n//k+3))*a
    return v*amp
class Rasgado:
    """la hoja nueva entra encima, con la orilla arrancada"""
    def __init__(s,lado):s.lado=lado;s.v=lado in'abajo arriba';n=W if s.v else H;s.e=orilla_rota(n,22);s.b=s.e+15+np.abs(orilla_rota(n,13))
    def une(s,a,b,u):
        L=H if s.v else W;p=(1-u)*(L+90)-60;neg=s.lado in('arriba','izquierda');k=np.arange(L,dtype=np.float32);k=L-k if neg else k
        d=(k[:,None]-p) if s.v else (k[None,:]-p);e,f=(s.e[None],s.b[None]) if s.v else (s.e[:,None],s.b[:,None])
        blanco=np.clip(d-e,0,1);dentro=np.clip(d-f,0,1);som=np.clip(1+(d-e)/46,0,1)**2*.38*(1-blanco);o=a*(1-som[...,None]);w=np.array(bgr('FFFBF2'),np.float32)*s_g;o=o*(1-blanco[...,None])+w*blanco[...,None];return np.clip(o*(1-dentro[...,None])+b*dentro[...,None],0,255).astype(np.uint8)
s_g=grano(H,W,1.3)[...,None]
