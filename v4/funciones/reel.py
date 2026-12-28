"""Reel de una función del sitio, estilo Recortes (28 dic 2026). Uso: python3 v4/funciones/reel.py <funcion> <a|b> [hoja]
Lee guion.py (voz), piezas.py (letreros y recortes) y historias3d/voces/funciones/. Deja salida-3d/f_<funcion>_<a|b>.mp4, -historia.jpg y -hoja.jpg."""
import sys,os,subprocess,wave,math,zlib
A=os.path.dirname(os.path.abspath(__file__));RZ=os.path.dirname(os.path.dirname(A));sys.path[:0]=[A,RZ+'/v4',RZ+'/v4/recortes']
import recortes as Q
from recortes import *
import papel
from guion import F as G
from piezas import P as PZ
import iconos
f,k=sys.argv[1:3];solo=len(sys.argv)>3;g,pz=G[f],PZ[f];n=f'f_{f}_{k}';h=zlib.crc32(n.encode());papel.rng=np.random.default_rng(h);v=g['v']
def wav(p):
    if solo and not os.path.exists(p):return np.zeros(int(2.6*SR),np.float32)
    p=subprocess.run(['ffmpeg','-v','error','-i',p,'-f','f32le','-ac','1','-ar',str(SR),'-'],capture_output=True,check=True).stdout;x=np.frombuffer(p,np.float32);q=np.flatnonzero(np.abs(x)>.012);return x[max(0,q[0]-900):q[-1]+2400]
VF=f'{RZ}/historias3d/voces/funciones/';VC=f'{RZ}/historias3d/voces/cierre/'
voz=[wav(VF+f+k+'.wav')]+[wav(VF+f+c+'.wav') for c in '123'];ci=[wav(VC+v+str(11+(h//3)%3)+'.wav'),wav(VC+v+'21.wav')];T=lambda x:len(x)/SR
dur=[max(2.4,T(voz[0])+.6)]+[max(2.6,T(x)+.65) for x in voz[1:]]+[T(ci[0])+T(ci[1])+1.5];ini=[0.]
for d in dur[:-1]:ini.append(ini[-1]+d)
D=sum(dur);O=['amarillo','noche','verde','rosa'];z=(sum(map(ord,f))+(k=='b')*2)%4;fondo=[O[(z+i)%4] for i in range(4)]+['naranja' if z%2 else 'noche'];HJ={c:hoja(c) for c in set(fondo)};RA=[Rasgado(['abajo','derecha','arriba','izquierda'][(i+z)%4]) for i in range(5)]
claro=lambda c:'blanco' if c=='amarillo' else 'amarillo';CB={'amarillo':'rosa','rosa':'amarillo','verde':'amarillo','noche':'naranja','naranja':'amarillo'}
def recorte(cs):
    """pedazos de la pantalla real, impresos y pegados con cinta"""
    L=[]
    if cs[0]=='web': # portadas verticales de nuestras historias, tres en abanico
        for c in cs[1:]:
            i=cv2.resize(cv2.imread(f'{RZ}/historias3d/web/{c}.jpg'),(330,587),interpolation=cv2.INTER_AREA);i=cv2.copyMakeBorder(i,16,16,16,16,cv2.BORDER_CONSTANT,value=bgr('FFFDF7'));L.append(Pieza(np.dstack([i,np.full(i.shape[:2],255,np.uint8)]),0,sombra=18))
        return L
    for a,p,y0,y1 in cs:
        i=cv2.imread(f'{A}/capturas/{a}.jpg')[y0:min(y1,768),(2 if p=='A' else 655):(635 if p=='A' else 1288)];q=(860/i.shape[1]) if (y1-y0)*860/633<830 else 830/(y1-y0);i=cv2.resize(i,None,fx=q,fy=q,interpolation=cv2.INTER_LANCZOS4).astype(np.float32);i=np.clip(i+(i-cv2.GaussianBlur(i,(0,0),1.6))*.7,0,255);b=22;al=np.full((i.shape[0]+2*b,i.shape[1]+2*b,4),255,np.uint8);al[...,:3]=np.clip(np.array(bgr('FFFDF7'),np.float32)*grano(*al.shape[:2],.5)[...,None],0,255);al[b:-b,b:-b,:3]=i
        al=cv2.copyMakeBorder(al,30,0,0,0,cv2.BORDER_CONSTANT,value=(0,0,0,0));w=al.shape[1];x=w//2+(-150 if len(L)%2 else 120);c=cv2.fillPoly(np.zeros(al.shape[:2],np.uint8),[np.int32([(x-105,8),(x+103,2),(x+107,54),(x-101,60)])],255)>0;al[c]=np.array([*bgr('amarillo' if len(L)%2==0 else 'cielo'),255],np.uint8);L.append(Pieza(al,0,sombra=20))
    return L
tit=letras(pz['t'][k=='b'],930,claro(fondo[0]),ns=range(190,119,-6),maxl=2)
if tit.h>560:tit=letras(pz['t'][k=='b'],930,claro(fondo[0]),ns=range(140,79,-6),maxl=3)
es=estallido(CB[fondo[0]],980);ic=iconos.pieza(pz['i'],760);ic2=iconos.pieza(pz['i'],380)
ES=[]
for j,(t,cs) in enumerate(pz['e']):
    c=fondo[j+1];ES.append(dict(w=isinstance(cs,list) and cs[0]=='web',t=letras(t,930,claro(c),ns=range(150,69,-6),maxl=2),r=recorte(cs) if isinstance(cs,list) else None,i=iconos.pieza(cs,700) if isinstance(cs,str) else None,e=estallido(CB[c],900) if isinstance(cs,str) else None))
lo=logo();url=nota(pz['u'],900,64,'crema','tinta',1);cf=letras(pz['c'],900,'amarillo',ns=range(150,69,-6),maxl=2);can=nota('Únete gratis: ultraofertas.mx/canales',900,46,'tinta','crema',1);ry=rayos(TONO[fondo[4]]);pie=nota(pz.get('p','Publicidad: podemos recibir una comisión.'),1000,34,'crema','tinta',1) if pz.get('p','x') else None
subs=[]
for j,x in enumerate(voz):
    t=(g['g'][k=='b'] if j==0 else g['p'][j-1]);L=[]
    for o in re.findall(r'.+?[.!?](?=\s|$)|.+$',t):
        o=o.strip();n_=math.ceil(len(o)/31);mx=len(o)/n_+3;l=''
        for w in o.split():
            if l and len(l+' '+w)>mx and n_>1:L.append(l);l=w;n_-=1
            else:l=(l+' '+w).strip()
        L.append(l)
    t0=ini[j]+.28;to=sum(len(q)+3 for q in L);a=t0
    for q in L:b=a+T(x)*(len(q)+3)/to;subs.append([a,b,q]);a=b
    subs[-1][1]+=.2
cp={}
def esc(j,t,q):
    dx,dy=[(0,0),(9,4),(3,11),(12,7)][q%4];fr=HJ[fondo[j]][20+dy:20+dy+H,20+dx:20+dx+W].copy();x=t-ini[j]+(.6 if j==0 else 0);m=1+.012*math.sin(x*4);gi=2.2*math.sin(x*1.5)
    if j==0:
        pega(fr,es,540,990,1+.03*tb(q,1),q*7,.3,.25);e,w=cae(x,0);pega(fr,ic,540,990,e*m,gi+w,1.4);e,w=cae(x,.35);pega(fr,tit,540,350,e,-2+w+tb(q,3,.6),1)
    elif j<4:
        s=ES[j-1];e,w=cae(x,.08);pega(fr,s['t'],540,330,e,-1.6+w+tb(q,2,.5),.9);yt=330+(s['t'].h-88)/2+45
        if s['i']:pega(fr,s['e'],540,960,1+.03*tb(q,1),q*7,.3,.25);e,w=cae(x,.35);pega(fr,s['i'],540,960,e*m,gi+w,1.4)
        elif s['w']:
            for i,p in enumerate(s['r']):
                e,w=cae(x,.3+i*.4);e and pega(fr,p,[255,825,540][i],[900,930,1010][i],e*m,[-8,7,-1][i]+w+tb(q,i,.4),1.2)
        else:
            al=sum(p.h-60 for p in s['r']);ex=al<470;y=yt+max(0,(1410-yt-al-(330 if ex else 0))/2)
            if ex:e,w=cae(x,.9);e and pega(fr,ic2,540+(230 if j%2 else -230),y+al+215,e*m,gi+w,1.2)
            for i,p in enumerate(s['r']):
                a=.3+i*.55;yy=y+(p.h-60)/2;y+=p.h-60
                if x>a:pega(fr,p,540+(1-ent(x,a))*(1100 if (i+j)%2 else -1100),yy,min(1,1.0),[-1.3,1.1,-.8][(i+j)%3]+tb(q,i,.2),1.1)
    else:
        pega(fr,ry,540,900,1,(q//2)*4,0,0);pega(fr,lo,540,285-(1-ent(x,.05))*600,.95,-1.5,1);e,w=cae(x,.25);pega(fr,cf,540,655,e,-2+w+tb(q,3,.5),1);e,w=cae(x,.45);pega(fr,ic2,540,1015,e*m,gi+w,1.2);e,w=cae(x,.8);e and pega(fr,url,540,1290,e*(1+.02*math.sin(x*6)),1+w,.9)
        e,w=cae(x,T(ci[0])+.55);e and pega(fr,can,540,1450,e,-1+w,.8)
    return fr
def cuadro(t):
    q=int(t*8);j=max(i for i,a in enumerate(ini) if t>=a-1e-6);fr=esc(j,t,q);u=(t-ini[j])/.34
    if j and u<1:fr=RA[j].une(esc(j-1,t,q),fr,suave(u*1.05))
    for i,(a,b,s) in enumerate(subs):
        if a<=t<b:
            if i not in cp:cp[i]=nota(s,960,54,'crema','tinta',1)
            pega(fr,cp[i],540,1505,min(1,.86+(t-a)*1.4),.5 if i%2 else -.5,.7);break
    pie and pega(fr,pie,540,1635,1,0,.3,.2);return fr
S=f'{RZ}/salida-3d/{n}';os.makedirs(RZ+'/salida-3d',exist_ok=True);ts=[1.6]+[ini[j]+min(1.9,dur[j]-.2) for j in(1,2,3)]+[D-.4];cv2.imwrite(S+'-hoja.jpg',np.hstack([cv2.resize(cuadro(x),(432,768),interpolation=cv2.INTER_AREA) for x in ts]),[1,84])
# imagen fija: historia de Instagram y respaldo de WhatsApp
fr=HJ[fondo[0]][20:20+H,20:20+W].copy();pega(fr,es,540,960,1,4,.3,.25);pega(fr,ic,540,930,1,-2,1.4);pega(fr,tit,540,420,.95,-2,1);pega(fr,url,540,1420,1,-1,.9);pega(fr,lo,540,1590,.5,1,.8);cv2.imwrite(S+'-historia.jpg',fr,[1,90])
if solo:sys.exit()
N=int(D*SR);m=musica(D)[:N]*.28;m=np.pad(m,(0,N-len(m)));vz=np.zeros(N,np.float32)
def put(b,x,a,q=1.):i=int(a*SR);x=x[:max(0,N-i)];b[i:i+len(x)]+=x*q
def fuerte(x): # la voz pareja y al frente: mismo nivel en todas las frases y picos suavizados
    r=np.sqrt(np.mean(x[np.abs(x)>.02]**2));return np.tanh(x*(.34/r)*1.15)*.9
voz=[fuerte(x) for x in voz];ci=[fuerte(x) for x in ci]
for j,x in enumerate(voz):put(vz,x,ini[j]+.28)
put(vz,ci[0],ini[4]+.35);put(vz,ci[1],ini[4]+.35+T(ci[0])+.25);env=np.convolve(np.abs(vz[::50]),np.ones(180)/180,'same');du=1-.55*np.clip(np.repeat(env,50)[:N]/.03,0,1);du=np.pad(du,(0,N-len(du)),mode='edge');mz=m*du+vz*.95
for j,a in enumerate(ini):
    if j:put(mz,sfx('whoosh'),a-.05,.45)
    if 0<j<4:put(mz,sfx('pop'),a+.45,.5)
w=f'/tmp/{n}.wav';o=wave.open(w,'wb');o.setnchannels(1);o.setsampwidth(2);o.setframerate(SR);o.writeframes((np.clip(np.tanh(mz*1.05),-1,1)*32000).astype(np.int16).tobytes());o.close()
X=subprocess.Popen(['ffmpeg','-y','-v','error','-f','rawvideo','-pix_fmt','bgr24','-s',f'{W}x{H}','-r',str(Q.F),'-i','-','-i',w,'-c:v','libx264','-preset','veryfast','-crf','23','-maxrate','3500k','-bufsize','7M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-shortest','-movflags','+faststart',S+'.mp4'],stdin=subprocess.PIPE)
for i in range(int(D*Q.F)):X.stdin.write(cuadro(i/Q.F).tobytes())
X.stdin.close();assert X.wait()==0;print(subprocess.run(['python3',RZ+'/v4/final.py',S+'.mp4',S+'.mp4','sintarjeta'],capture_output=True,text=True).stdout.strip());os.remove(w)
b=int(min(2600,8.2*8000/D-110));subprocess.run(['ffmpeg','-v','error','-y','-i',S+'.mp4','-vf','scale=720:1280','-c:v','libx264','-crf','22','-maxrate',f'{b}k','-bufsize',f'{2*b}k','-pix_fmt','yuv420p','-c:a','aac','-b:a','96k','-movflags','+faststart',S+'-wa.mp4'],check=True);print('listo',n,f'{D:.1f}s',round(os.path.getsize(S+'.mp4')/1e6,1),'MB')
