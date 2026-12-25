# uso: portada.py <video> <segundo> <salida.jpg> [pastilla] [publicidad] [titulo1|titulo2]  → imagen de historia de Instagram a partir de un cuadro
import sys,subprocess,io,os
from PIL import Image,ImageDraw,ImageFont
v,s,o=sys.argv[1:4];x=sys.argv[4:];D=os.path.dirname(os.path.abspath(__file__))
im=Image.open(io.BytesIO(subprocess.check_output(['ffmpeg','-v','error','-ss',s,'-i',v,'-frames:v','1','-f','image2pipe','-c:v','png','-']))).convert('RGB').resize((1080,1920))
d=ImageDraw.Draw(im,'RGBA');P='/usr/share/fonts/truetype/google-fonts/Poppins-Bold.ttf';f=lambda n:ImageFont.truetype(P,n)
if 'pastilla' in x:
    w=20 if "solida" in x else 60;d.rounded_rectangle((w,1270,1080-w,1650),50,fill=(8,18,40,255) if 'solida' in x else (8,18,40,215));d.polygon([(130,1410),(130,1530),(230,1470)],fill='#FFD23F')
    d.text((600,1430),'Mira el video completo',font=f(54),fill='white',anchor='mm');d.text((600,1510),'en nuestro perfil',font=f(44),fill='#8FE9E4',anchor='mm')
if 'publicidad' in x:
    d.rounded_rectangle((834,92,1030,146),27,fill=(8,18,40,190));d.text((932,119),'Publicidad',font=f(28),fill='white',anchor='mm')
for i,t in enumerate([t for a in x if '|' in a for t in a.split('|')]):
    d.text((540,300+i*125),t,font=ImageFont.truetype(D+'/lil.ttf',112),fill='white' if i==0 else '#FFC447',stroke_width=12,stroke_fill='#0B1838',anchor='mm')
im.save(o,quality=90)
