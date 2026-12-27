"""Reel «cupones del día» con el estilo Recortes (27 dic 2026). Varios cupones en un solo video y en una sola publicación.
Uso: python3 v4/cupones/reel.py v4/cupones/<id>.json          -> salida-3d/<id>.mp4, -historia.jpg, -hoja.jpg y assets/campana/s<id>.json
     python3 v4/cupones/reel.py v4/cupones/<id>.json hoja     -> solo la hoja, para revisar antes
Receta: {"id":7001,"t":"2026-12-27 15:40","tienda":"Mercado Libre","voz":"l|c","gancho":"l01","cupones":[{"d":"$600","q":"de descuento","m":"Desde $5,000. Vence hoy","c":"CODIGO"}, …de 3 a 6]}
Solo cupones vigentes y con fuente. Después: cd historias3d && python3 publicar.py <id>, y push."""
import sys,os,json,re,subprocess,wave
A=os.path.dirname(os.path.abspath(__file__));RZ=os.path.dirname(os.path.dirname(A));sys.path[:0]=[RZ+'/v4',RZ+'/v4/recortes']
import recortes as Q
from recortes import *
import papel
r=json.load(open(sys.argv[1]));ID=str(r['id']);cs=r['cupones'];assert 3<=len(cs)<=6 and all(re.fullmatch(r'[A-Za-z0-9_-]{3,40}',c['c']) for c in cs);v=r.get('voz','l');td=r['tienda'];papel.rng=np.random.default_rng(int(ID))
def wav(f):
    p=subprocess.run(['ffmpeg','-v','error','-i',f,'-f','f32le','-ac','1','-ar',str(SR),'-'],capture_output=True,check=True).stdout;x=np.frombuffer(p,np.float32);k=np.flatnonzero(np.abs(x)>.012);return x[max(0,k[0]-900):k[-1]+2400]
V=lambda n:wav(f'{RZ}/historias3d/voces/cupones/{n}.wav')
gan=V(r.get('gancho') or v+'01');cop=V(v+('11' if int(ID)%2 else '12'));rev=V(v+'21');tod=V(v+'31');T=lambda x:len(x)/SR
PAR=[cs[i:i+2] for i in range(0,len(cs),2)];t=[0.];t.append(max(2.5,T(gan)+.65));DP=3.7
for _ in PAR:t.append(t[-1]+DP)
t.append(t[-1]+max(3.,T(rev)+.7));t.append(t[-1]+max(2.8,T(tod)+.8));D=t[-1];ini=t[:-1]
COL=['amarillo','noche','verde','rosa','naranja'];k0=int(ID)%4;fondo=[COL[(k0+i)%4] for i in range(len(PAR)+1)]+['naranja','noche'];HJ={c:hoja(c) for c in set(fondo)};RA=[Rasgado(['abajo','derecha','arriba','izquierda'][(i+k0)%4]) for i in range(len(ini))]
claro=lambda c:'blanco' if c=='amarillo' else 'amarillo'
def boleto(c,n):
    w,h=920,470;s,g=lienzo(w,h);ruta(g,[(6,10),(w*.5,3),(w-8,9),(w-3,h-9),(w*.5,h-3),(8,h-7)]);pinta(g,'crema');yy=h*.60
    for x in(0,w):g.save();g.set_operator(cairo.OPERATOR_CLEAR);g.arc(x,yy,34,0,6.3);g.fill();g.restore()
    g.set_source_rgba(*rgb('tinta'),.35);g.set_line_width(5);g.set_dash([4,16]);g.set_line_cap(1);g.move_to(56,yy);g.line_to(w-56,yy);g.stroke();g.set_dash([])
    g.select_font_face('Anton',0,0);z=170
    while ancho(c['d'],z,'Anton')>400:z-=6
    g.set_font_size(z);g.set_source_rgb(*rgb('rosa'));g.move_to(48,40+z*.92);g.show_text(c['d']);x0=48+ancho(c['d'],z,'Anton')+34
    nq,Lq=parte(c['q'],w-x0-36,range(56,33,-2),'Poppins',1,3);g.select_font_face('Poppins',0,1);g.set_font_size(nq);g.set_source_rgb(*rgb('tinta'));y=40+z*.5-(len(Lq)-1)*nq*.6
    for l in Lq:g.move_to(x0,y+nq*.35);g.show_text(l);y+=nq*1.2
    nm=34
    while ancho(c['m'],nm,'Poppins',1)>w-96:nm-=1
    g.set_font_size(nm);g.move_to(48,yy-24);g.show_text(c['m'])
    g.set_font_size(30);g.move_to(48,yy+58);g.show_text('Código');z=112
    while ancho(c['c'],z,'Anton')>w-96-150:z-=4
    g.select_font_face('Anton',0,0);g.set_font_size(z);tw=ancho(c['c'],z,'Anton');px=w-48-tw-56;py=yy+22;ph=h-yy-44;ruta(g,[(px,py+4),(px+tw*.5,py-3),(px+tw+56,py+5),(px+tw+52,py+ph),(px+4,py+ph-5)]);pinta(g,'noche');g.set_source_rgb(*rgb('amarillo'));g.move_to(px+28,py+ph/2+z*.37);g.show_text(c['c']);return Pieza(arr(s),0,sombra=20)
B=[[boleto(c,i) for i,c in enumerate(p)] for p in PAR]
tit=letras('Cupones',900,claro(fondo[0]),ns=range(260,120,-10),maxl=1);tt=letras(td,820,'crema','tinta',ns=range(170,59,-6),maxl=1);nn=nota(f'{len(cs)} códigos para tus compras',820,54);es=estallido({'amarillo':'rosa','rosa':'amarillo','verde':'amarillo','noche':'naranja'}[fondo[0]],900)
cab=[letras('Copia el código',800,claro(c),ns=range(120,79,-6),maxl=1) for c in fondo[1:len(PAR)+1]]
r1=letras('Revisa que tu producto participe',920,'amarillo',ns=range(180,99,-8),maxl=3);r2=nota('Cada cupón tiene compra mínima, tope y fecha. Escríbelo antes de pagar.',860,52);lo=logo();f1=letras('Todos los cupones',900,'amarillo',ns=range(200,99,-10),maxl=2);f2=nota('ultraofertas.mx/cupones',880,62,'crema','tinta',1);rb=rayos(TONO['naranja']);ry=rayos(TONO['noche'])
pie=nota(f'Publicidad. Podemos recibir una comisión. {td} puede cambiar o agotar sus cupones.',1000,38,'crema','tinta',2);mini=[boleto(c,0) for c in cs[:3]]
def esc(k,t_,q):
    dx,dy=[(0,0),(9,4),(3,11),(12,7)][q%4];fr=HJ[fondo[k]][20+dy:20+dy+H,20+dx:20+dx+W].copy();x=t_-ini[k]+(.55 if k==0 else 0)
    if k==0:
        pega(fr,es,540,1030,1+.03*tb(q,1),q*7,.3,.25)
        for i,p in enumerate(mini[::-1]):e,w=cae(x,.0+.12*i);pega(fr,p,540+[-60,50,0][i],1030+[-95,75,0][i],e*.74,[-13,10,-3][i]+w+tb(q,i,.6),1.3)
        e,w=cae(x,.2);pega(fr,tit,540,400,e,-3+w+tb(q,3,.6),1);e,w=cae(x,.45);pega(fr,tt,540,640,e,2+w,.9);e,w=cae(x,.9);e and pega(fr,nn,540,1440,e,-1.5+w,.8)
    elif k<=len(PAR):
        e,w=cae(x,.05);pega(fr,cab[k-1],540,330,e,-2+w+tb(q,2,.5),.9);n=len(B[k-1])
        for i,p in enumerate(B[k-1]):
            a=.2+i*.5
            if x>a:pega(fr,p,540+(1-ent(x,a))*(1100 if i%2 else -1100),(910 if n==1 else 720+i*545),1.0,[-1.6,1.4][i]+tb(q,i,.25),1)
    elif k==len(PAR)+1:
        pega(fr,rb,540,800,1,(q//2)*4,0,0);e,w=cae(x,.1);pega(fr,r1,540,760,e,-2+w+tb(q,3,.5),1);e,w=cae(x,.7);e and pega(fr,r2,540,1280,e,1+w,.8)
    else:
        pega(fr,ry,540,900,1,(q//2)*4,0,0);pega(fr,lo,540,430-(1-ent(x,.05))*600,1.,-1.5,1);e,w=cae(x,.3);pega(fr,f1,540,880,e,-2+w+tb(q,3,.5),1);e,w=cae(x,.8);e and pega(fr,f2,540,1290,e*(1+.02*math.sin(x*6)),1+w,.9)
    return fr
def cuadro(x):
    q=int(x*8);k=max(i for i,a in enumerate(ini) if x>=a-1e-6);fr=esc(k,x,q);u=(x-ini[k])/.34
    if k and u<1:fr=RA[k].une(esc(k-1,x,q),fr,suave(u*1.05))
    pega(fr,pie,540,1655,1,0,.3,.2);return fr
S=RZ+'/salida-3d/'+ID;ts=[ini[0]+1.7]+[a+2.2 for a in ini[1:-1]]+[ini[-1]+2.2];cv2.imwrite(S+'-hoja.jpg',np.hstack([cv2.resize(cuadro(x),(432,768),interpolation=cv2.INTER_AREA) for x in ts]),[1,86])
# --- imagen (historia de Instagram y grupos de WhatsApp): todos los cupones en una sola lámina
fr=HJ[fondo[1]][20:20+H,20:20+W].copy();pega(fr,tit,540,235,.74,-2,.9);pega(fr,tt,540,410,.72,1.5,.8);n=len(cs)
if n>4:
    for i,c in enumerate(cs):pega(fr,B[i//2][i%2],285+510*(i%2),650+(i//2)*300,.535,[-1,1][i%2],.7)
    y=1540
else:
    for i,c in enumerate(cs):pega(fr,B[i//2][i%2],540,610+i*255,.52,[-1,1][i%2],.7)
    y=1590
pega(fr,f2,540,y,.8,-1,.8);pega(fr,pie,540,1720,1,0,.3,.2);cv2.imwrite(S+'-historia.jpg',fr,[1,90])
if len(sys.argv)>2:sys.exit()
n=int(D*SR);m=musica(D)[:n]*.30;m=np.pad(m,(0,n-len(m)));vz=np.zeros(n,np.float32)
def put(x,a,k=1.):i=int(a*SR);x=x[:max(0,n-i)];vz[i:i+len(x)]+=x*k
put(gan,.25);put(cop,ini[1]+.35);put(rev,ini[len(PAR)+1]+.25);put(tod,ini[-1]+.35);env=np.convolve(np.abs(vz[::50]),np.ones(180)/180,'same');du=1-.55*np.clip(np.repeat(env,50)[:n]/.03,0,1);du=np.pad(du,(0,n-len(du)),mode='edge');mz=m*du+vz*.95
def g_(x,a,k):
    i=int(a*SR);x=x[:n-i];mz[i:i+len(x)]+=x*k
for i,a in enumerate(ini):i and g_(sfx('whoosh'),a-.05,.5)
for k,p in enumerate(B):[g_(sfx('pop'),ini[k+1]+.42+i*.5,.6) for i in range(len(p))]
mz=np.tanh(mz*1.05);w=wave.open('/tmp/cup.wav','wb');w.setnchannels(1);w.setsampwidth(2);w.setframerate(SR);w.writeframes((np.clip(mz,-1,1)*32000).astype(np.int16).tobytes());w.close()
P=subprocess.Popen(['ffmpeg','-y','-v','error','-f','rawvideo','-pix_fmt','bgr24','-s',f'{W}x{H}','-r',str(F),'-i','-','-i','/tmp/cup.wav','-c:v','libx264','-preset','veryfast','-crf','21','-maxrate','5M','-bufsize','10M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-shortest','-movflags','+faststart',S+'.mp4'],stdin=subprocess.PIPE)
for i in range(int(D*F)):P.stdin.write(cuadro(i/F).tobytes())
P.stdin.close();assert P.wait()==0;subprocess.run(['python3',RZ+'/v4/final.py',S+'.mp4'],check=True)
# --- textos: una sola publicación con todos los códigos
L=lambda b='':'\n'.join(f"🎟️ {b}{c['c']}{b}: {c['d']} {c['q']}\n{c['m']}" for c in cs)
U='https://ultraofertas.mx/cupones/';ca=f"Revisa que tu producto participe y escribe el código antes de pagar. {td} puede cambiar o agotar sus cupones."
def tx(u,b=''):return f"🛍️ {len(cs)} cupones de {td}\n\n{L(b)}\n\n{ca}\n\nTodos los cupones 👉 {u}?utm_source=@@&utm_medium=canal&utm_campaign=cupones\nÚnete gratis: https://ultraofertas.mx/canales\n\nPublicidad: podemos recibir una comisión."
h='#Cupones #'+re.sub(r'\W','',td)+' #Descuentos #OfertasMéxico';ig=f"🛍️ {len(cs)} cupones de {td}\n\n{L()}\n\n{ca}\n\n✍️ Todos en ultraofertas.mx/cupones\nÚnete gratis: ultraofertas.mx/canales\n\nPublicidad: podemos recibir una comisión.\n{h}"
co='\n'.join(f"🎟️ {c['c']}: {c['d']} {c['q']}" for c in cs);th=f"🛍️ Cupones de {td}\n\n{co}\n\nRevisa mínimo y fecha 👉 {U}\n\nPublicidad"
assert len(th)<=495,'Threads largo'
o={'t':r['t'],'oferta':0,'yt_titulo':f'{len(cs)} cupones de {td}','tg':tx(U).replace('@@','telegram'),'wa':tx(U,'*').replace('@@','whatsapp'),'fb':tx(U).replace('@@','facebook'),'ig':ig,'th':th,'tt':f"{len(cs)} cupones de {td} 🛍️\n\n{co}\n\nRevisa mínimo y fecha. Todos en ultraofertas.mx/cupones\nPublicidad\n{h}"};assert len(o['tg'])<=1000,'Telegram largo';json.dump(o,open(f'{RZ}/assets/campana/s{ID}.json','w'),ensure_ascii=False,indent=1);print('listo',ID,f'{D:.1f}s',os.path.getsize(S+'.mp4')/1e6,'MB')
