# Tarjeta con la foto real del producto (en lugar del clip 2 de Muse, que cambió el aparato)
import subprocess,math
from PIL import Image,ImageDraw,ImageFilter,ImageChops
import numpy as np
W,H=1080,1920;L=4.8;F=24;C='/home/claude/clips/'
subprocess.run(['ffmpeg','-v','error','-y','-ss','5.6','-i',C+'t70-llanta-clip1.mp4','-frames:v','1',C+'fondo.png'],check=True)
bg=Image.open(C+'fondo.png').convert('RGB').resize((W,H)).filter(ImageFilter.GaussianBlur(26)).point(lambda v:int(min(255,v*.75+70)))
ph=Image.open('/home/claude/uo-fabrica-videos/cine/ref/arrancador-31178.jpg').convert('RGB')
cw=820;ph=ph.resize((760,int(760*ph.height/ph.width)),Image.LANCZOS);card=Image.new('RGBA',(cw,ph.height+60),(0,0,0,0))
ImageDraw.Draw(card).rounded_rectangle((0,0,cw-1,card.height-1),56,fill='white');card.paste(ph,(30,30))
P=subprocess.Popen(['ffmpeg','-v','error','-y','-f','rawvideo','-pix_fmt','rgb24','-s',f'{W}x{H}','-r',str(F),'-i','-','-ss','2','-t',str(L),'-i',C+'t70-llanta-clip1.mp4','-map','0:v','-map','1:a','-c:v','libx264','-crf','14','-pix_fmt','yuv420p','-c:a','aac','-t',str(L),C+'arrancador-foto.mp4'],stdin=subprocess.PIPE)
def llanta(q): # q 0 baja, 1 firme
    S=2;im=Image.new('RGBA',(460*S,330*S));d=ImageDraw.Draw(im);cx=230*S;r=140*S;y0=26*S;suelo=y0+2*r;cy=y0+r+int((1-q)*44*S)
    pts=[]
    for k in range(361):
        a=math.radians(k);x=math.cos(a)*r;y=math.sin(a)*r;Y=cy+y
        if Y>suelo: x*=1+.28*(Y-suelo)/(44*S);Y=suelo
        elif y>0 and q<1: x*=1+.10*(1-q)*y/r
        pts.append((cx+x,Y))
    d.polygon(pts,fill=(34,34,40));e=86*S;d.ellipse((cx-e,cy-e,cx+e,cy+e),fill=(196,202,212));e=74*S;d.ellipse((cx-e,cy-e,cx+e,cy+e),fill=(120,126,138))
    for k in range(5):
        a=math.radians(k*72-90);d.line((cx,cy,cx+math.cos(a)*78*S,cy+math.sin(a)*78*S),fill=(214,219,228),width=24*S)
    e=24*S;d.ellipse((cx-e,cy-e,cx+e,cy+e),fill=(90,96,108));return im.resize((460,330),Image.LANCZOS)
for i in range(int(L*F)):
    t=i/F;im=bg.copy();u=min(1,t/.45);s=(1+1.9*(u-1)**3+.9*(u-1)**2) if u<1 else 1+.02*(t-.45)/4
    ang=2.2*math.sin(t*2.1) if t>.45 else 0;c=card.resize((max(2,int(cw*s)),max(2,int(card.height*s))),Image.LANCZOS).rotate(ang,expand=True,resample=Image.BICUBIC)
    sh=Image.new('RGBA',(W,H));x,y=(W-c.width)//2,690-c.height//2;sh.paste((0,0,0,130),(x+8,y+22),c.getchannel('A'));im=Image.alpha_composite(im.convert('RGBA'),sh.filter(ImageFilter.GaussianBlur(20)));im.alpha_composite(c,(x,max(0,y)))
    q=min(1,max(0,(t-1.6)/2.2));q=q*q*(3-2*q);w0=llanta(q);m=w0.getchannel('A').filter(ImageFilter.MaxFilter(13));w=Image.new('RGBA',w0.size,(0,0,0,0));w.paste((255,255,255,255),(0,0),m);w.alpha_composite(w0);j=int(3*math.sin(t*60)) if 1.6<t<3.8 else 0;im.alpha_composite(w,(310+j,1085))
    P.stdin.write(im.convert('RGB').tobytes())
P.stdin.close();P.wait()
