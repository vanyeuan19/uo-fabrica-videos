# 857: segunda toma con la foto real del escurridor (tarjeta) y el gato del clip 1 recortado como calcomanía. Faltaron los clips 2 y 3 de Muse (cupo).
# uso: tarjeta857.py <carpeta con t75-platos-clip1.mp4>   (pide: pip install rembg onnxruntime)
import subprocess,math,sys,os,numpy as np,cv2
from PIL import Image,ImageDraw,ImageFilter,ImageFont
from rembg import new_session,remove
C=os.path.abspath(sys.argv[1])+'/';AQ=os.path.dirname(os.path.abspath(__file__));W,H,F,L=1080,1920,24,11.4;CL=C+'t75-platos-clip1.mp4'
raw=np.frombuffer(subprocess.run(['ffmpeg','-v','error','-i',CL,'-frames:v','112','-f','rawvideo','-pix_fmt','rgb24','-'],capture_output=True,check=True).stdout,np.uint8).reshape(-1,1280,720,3)
ses=new_session('isnet-general-use');GE=1.36;cache={}
def gato(n):
    """solo la cabeza y el pecho: la torre de platos queda fuera"""
    if n in cache:return cache[n]
    im=Image.fromarray(raw[n]);m=np.array(remove(im,session=ses,only_mask=True)).astype(np.float32);y,x=np.mgrid[0:1280,0:720];u=n/110
    lim=np.where(y<1280*(.33+.03*u),.56,np.where(y<1280*.40,.43+.055*u,np.where(y<1280*.49,.41+.04*u,.41+.04*u-np.clip((y/1280-.49)*1.6,0,.085))))*720;m*=np.clip((lim-x)/3+.5,0,1);m[int(1280*.72):]=0
    q=raw[n].astype(int);m[(y>1280*.445)&(x>200)&(q[...,0]-q[...,2]<26)]=0;m=cv2.morphologyEx(m,cv2.MORPH_OPEN,cv2.getStructuringElement(cv2.MORPH_ELLIPSE,(15,15)));k,l,st,_=cv2.connectedComponentsWithStats((m>110).astype(np.uint8));m*=(l==1+np.argmax(st[1:,4]));m=m[60:int(1280*.72)];a=np.dstack([raw[n][60:int(1280*.72)],m.astype(np.uint8)])
    a=cv2.resize(a,None,fx=GE,fy=GE,interpolation=cv2.INTER_CUBIC);h,w=a.shape[:2];o=cv2.dilate((a[...,3]>100).astype(np.uint8)*255,cv2.getStructuringElement(cv2.MORPH_ELLIPSE,(27,27)));o=cv2.GaussianBlur(o,(0,0),2)
    z=Image.new('RGBA',(w,h));z.paste((255,255,255,255),(0,0),Image.fromarray(o));z.alpha_composite(Image.fromarray(a));cache[n]=z;return z
bg=Image.fromarray(raw[60]).resize((W,H)).filter(ImageFilter.GaussianBlur(34)).point(lambda v:int(min(255,v*.72+74)))
ph=Image.open(AQ+'/../../cine/ref/escurridor-31405.jpg').convert('RGB').crop((110,560,1344,1650));pw=860;ph=ph.resize((pw,int(pw*ph.height/ph.width)),Image.LANCZOS)
card=Image.new('RGBA',(pw+48,ph.height+48));ImageDraw.Draw(card).rounded_rectangle((0,0,card.width-1,card.height-1),44,fill='white');card.paste(ph,(24,24));CY=190+card.height//2
f1=ImageFont.truetype(AQ+'/../lil.ttf',84);f2=ImageFont.truetype(AQ+'/../lil.ttf',120)
def bola(t):
    b=Image.new('RGBA',(150,150));d=ImageDraw.Draw(b);d.ellipse((5,5,145,145),fill='#FFC524',outline='white',width=8);d.text((75,76),t,font=f1,fill='#18102A',anchor='mm');return b
B=[bola('1'),bola('2')];toc=Image.new('RGBA',(420,200));ImageDraw.Draw(toc).text((210,100),'¡toc!',font=f2,fill='#FFC524',stroke_width=12,stroke_fill='#18102A',anchor='mm')
ent=lambda u:1+2.7*(min(1,max(0,u))-1)**3+1.7*(min(1,max(0,u))-1)**2
sua=lambda u:(lambda q:q*q*(3-2*q))(min(1,max(0,u)))
TOC=(5.15,5.5)
def cuadro(t,q):
    im=bg.convert('RGBA');s=ent(t/.45)*(1+.012*min(1,t/9));c=card.resize((max(2,int(card.width*s)),max(2,int(card.height*s))),Image.LANCZOS)
    x,y=(W-c.width)//2,CY-c.height//2;sh=Image.new('RGBA',(W,H));sh.paste((0,0,0,120),(x+8,y+22),c.getchannel('A'));im.alpha_composite(sh.filter(ImageFilter.GaussianBlur(20)));im.alpha_composite(c,(max(0,x),max(0,y)))
    for k,(bx,by,t0) in enumerate(((195,310,3.15),(195,710,3.55))):
        if t0<t<5.0:e=max(.02,ent((t-t0)/.3));b=B[k].resize((int(150*e)+1,)*2,Image.LANCZOS);im.alpha_composite(b,(bx-b.width//2,by-b.height//2))
    for k,t0 in enumerate(TOC):
        if t0<t<t0+.75:e=max(.02,ent((t-t0)/.16));b=toc.resize((int(420*e)+1,int(200*e)+1),Image.LANCZOS).rotate(8-16*k,expand=True,resample=Image.BICUBIC);im.alpha_composite(b,([760,860][k]-b.width//2+60,[1130,1250][k]-b.height//2))
    # gato: mira el mueble (perfil), voltea a la cámara y se retira
    if t>.12:
        n=int((t-.12)*F)
        if t<5.05:n=n%44 if n%44<22 else 43-n%44  # perfil, ida y vuelta 0-21
        else:n=min(22+int((t-5.05)*F*.75),108);n=n if n<108 else 108
        g=gato(n);x=int(-700*(1-ent((t-.12)/.4)));yy=915
        for t0 in TOC:
            if t0-.08<t<t0+.14:x+=int(26*math.sin((t-t0+.08)/.22*math.pi))
        if t>10.35:u=(t-10.35)/.8;x-=int(900*u*u);yy-=int(26*abs(math.sin(u*9)));g=g.rotate(7*sua(u*2),resample=Image.BICUBIC,center=(0,g.height))
        z=Image.new('RGBA',(W,H));z.paste(g,(x,yy));s2=Image.new('RGBA',(W,H));s2.paste((0,0,0,95),(10,16),z.getchannel('A'));im.alpha_composite(s2.filter(ImageFilter.GaussianBlur(14)));im.alpha_composite(z)
    return im.convert('RGB')
if len(sys.argv)>2:
    ts=[float(x) for x in sys.argv[2].split(',')];G=Image.new('RGB',(324*len(ts),576));[G.paste(cuadro(t,0).resize((324,576)),(324*i,0)) for i,t in enumerate(ts)];G.save(C+'hoja857.jpg');sys.exit()
SR=44100;rng=np.random.default_rng(3);a=rng.normal(size=int(L*SR))*.0015
for t0 in TOC:
    x=np.arange(int(.12*SR))/SR;i=int(t0*SR);a[i:i+len(x)]+=(np.sin(2*np.pi*820*x)*np.exp(-x*60)+.5*np.sin(2*np.pi*1930*x)*np.exp(-x*90))*.30
a.astype(np.float32).tofile(C+'a.f32')
P=subprocess.Popen(['ffmpeg','-v','error','-y','-f','rawvideo','-pix_fmt','rgb24','-s',f'{W}x{H}','-r',str(F),'-i','-','-f','f32le','-ar',str(SR),'-ac','1','-i',C+'a.f32','-c:v','libx264','-crf','14','-pix_fmt','yuv420p','-c:a','aac','-shortest',C+'escurridor-foto.mp4'],stdin=subprocess.PIPE)
for i in range(int(L*F)):P.stdin.write(cuadro(i/F,i).tobytes())
P.stdin.close();assert P.wait()==0
