"""Resorte de feria (853): la escena de cine con título, sonido propio y cierre."""
import os, subprocess, numpy as np
from PIL import Image, ImageDraw, ImageFont
AQ=os.path.dirname(os.path.abspath(__file__)); H3=AQ+'/..'; os.chdir(H3); W,H=1080,1920
exec(open('sonido.py').read().split('# uso:')[0])
def leer(f,af='anull'): return np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-af',af,'-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
AF='highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5'
R='../cine/salida/resorte.mp4'; s4=6.95; a1,a2=(leer(f'voces/cierre/{k}.wav',AF) for k in('n11','n21')); t1=s4+.25; t2=t1+len(a1)/SR+.1; D=t2+len(a2)/SR+.8; N=int(D*SR)
def capa(txt,fu,y,p,b=14):
    im=Image.new('RGBA',(W,H)); g=ImageDraw.Draw(im)
    for i,l in enumerate(txt.split('\n')): g.text((W/2,y+i*fu.size*1.08),l,font=fu,fill=(255,255,255,255),anchor='mm',stroke_width=b,stroke_fill=(24,16,40,235))
    im.save(p)
capa('¿Quién tuvo\nuno de estos?',ImageFont.truetype('lil.ttf',116),290,'/tmp/r1.png'); capa('Dilo en los comentarios',ImageFont.truetype('pop.ttf',62),1500,'/tmp/r2.png',9)
bed=np.zeros((N,2)); voz=np.zeros(N); hz=lambda m:440*2**((m-69)/12)
def piz(m,dd=.5): t=tt(dd); w=hz(m); return (np.sin(2*np.pi*w*t)+.45*np.sin(4*np.pi*w*t)*np.exp(-t*9))*np.exp(-t*7)*np.minimum(1,t*400)
A=[(48,64,67,72),(53,65,69,72),(43,62,67,71),(48,64,67,72)]; t=0; i=0
while t<D-.9:
    c=A[(i//8)%4]; put(bed,piz(c[[0,2,1,3][i%4]]+(0 if i%4 else 0)),t,.4 if i%4==0 else .2,.2*(i%3-1)); 
    if i%2: put(bed,lp(rng.normal(size=int(.04*SR)),7000)*np.exp(-tt(.04)*90),t,.05,.4)
    t+=.2125; i+=1
x=leer(R); amb=np.zeros((N,2)); put(amb,x[:int(s4*SR)],0,1)
for v,a in((a1,t1),(a2,t2)): v=v[:N-int(a*SR)]; voz[int(a*SR):int(a*SR)+len(v)]+=v
fxx=np.zeros((N,2)); put(fxx,whoosh(.6,2500),s4-.3,.25); [put(fxx,pluck(q),s4+.05+j*.1,.16) for j,q in enumerate((1047,1319,1568))]
ev=np.sqrt(np.convolve(voz**2,np.ones(8820)/8820,'same')); dk=1-.62*np.clip(ev/.05,0,1); bed/=np.abs(bed).max()
fin(bed*dk[:,None]*.30+amb*1.1+fxx*.7+voz[:,None],D,'/tmp/853p.m4a',.6)
E=f'scale={W}:{H},setsar=1,fps=24'
subprocess.run(['ffmpeg','-y','-loglevel','error','-i',R,'-loop','1','-i','/tmp/cierre951.png','-i','/tmp/r1.png','-i','/tmp/r2.png','-i','/tmp/853p.m4a','-filter_complex',f"[0:v]{E},trim=0:{s4},setpts=PTS-STARTPTS[a];[1:v]{E},trim=0:{D-s4:.3f}[b];[a][b]concat=n=2:v=1:a=0,format=yuv420p[v];[v][2:v]overlay=enable='lt(t,{s4})'[w];[w][3:v]overlay=enable='between(t,2.4,{s4})'[z];[4:a]loudnorm=I=-13:TP=-2,aresample=44100,volume=-1.5dB,alimiter=limit=0.78:level=false[m]",'-map','[z]','-map','[m]','-c:v','libx264','-preset','medium','-crf','18','-maxrate','9M','-bufsize','14M','-pix_fmt','yuv420p','-c:a','aac','-b:a','192k','-movflags','+faststart','-t',f'{D:.3f}','../salida-3d/853.mp4'],check=True); print('853',D)
