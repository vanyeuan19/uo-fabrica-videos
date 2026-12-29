from PIL import Image,ImageDraw,ImageFont
F=lambda s,b='Bold':ImageFont.truetype(f'/usr/share/fonts/truetype/google-fonts/Poppins-{b}.ttf',s)
import glob
scr=Image.open(glob.glob('/tmp/claude-tool-results/*/mcp-claude-in-chrome-blob-1798557720156*')[0]).convert('RGB')
def hoja(sal,tit,sub,filas):
    W=1800;H=170;parts=[]
    for t,ims,w in filas:
        hh=max(int(i.height*w/i.width) for i,_ in ims);parts.append((t,ims,w,hh));H+=70+hh+58
    I=Image.new('RGB',(W,H+10),'white');d=ImageDraw.Draw(I);d.text((40,30),tit,font=F(52),fill='#12234A');d.text((40,102),sub,font=F(27,'Medium'),fill='#5C6883');y=170
    for t,ims,w,hh in parts:
        d.text((40,y),t,font=F(32),fill='#12234A');y+=60;g=(W-80-w*len(ims))//max(1,len(ims)-1) if len(ims)>2 else 30;x=40
        for i,c in ims:
            r=i.resize((w,int(i.height*w/i.width)),Image.LANCZOS);I.paste(r,(x,y));d.text((x,y+hh+8),c,font=F(23,'Medium'),fill='#5C6883');x+=w+min(g,34)
        y+=hh+68
    I.save(sal,quality=90)
o=lambda k:Image.open(f'o/{k}.png').convert('RGB')
b=lambda i:scr.crop((14+(i%3)*324,14+(i//3)*220,14+(i%3)*324+308,14+(i//3)*220+204))
R=lambda v:Image.open(f'/home/claude/fv5/salida-3d/f_balam_{v}-historia.jpg').convert('RGB')
if __name__=='__main__':
    hoja('Campana de Balam.jpg','Campaña de Balam y los rugidos','Todo está apagado hasta tu visto bueno. Una publicación al día, 6:50 de la tarde, del 4 al 10 de enero.',[
     ('Banner de la portada (se turnan)',[(b(0),'Un día este'),(b(1),'Al otro día este')],560),
     ('Historias',[(o('balam1h'),'Lunes 4'),(o('balam3h'),'Miércoles 6'),(o('balam4h'),'Jueves 7'),(o('balam5h'),'Sábado 9'),(o('balam2h'),'Domingo 10')],320),
     ('Publicaciones',[(o('balam1'),'Lunes 4'),(o('balam3'),'Miércoles 6'),(o('balam4'),'Jueves 7'),(o('balam5'),'Sábado 9'),(o('balam2'),'Domingo 10')],320),
     ('Videos (ya están en tu Sala de videos)',[(R('a'),'Martes 5'),(R('b'),'Viernes 8')],320)])
    K=[('botones','Guardar, Avísame y Compartir','13 y 16 de enero',2),('comentarios','Dudas y comentarios','20 y 23 de enero',3),('discusiones','Discusiones','27 y 30 de enero',4),('opiniones','¿Te funcionó el cupón?','3 y 6 de febrero',5)]
    hoja('Campanas de lo nuevo.jpg','Campañas de lo nuevo','Todo está apagado hasta tu visto bueno. Dos publicaciones por función, para que no salga todo junto.',[
     (f'{t}: {f}',[(b(i),'Banner'),(o(k+'1h'),'Historia 1'),(o(k+'2h'),'Historia 2'),(o(k+'1'),'Publicación 1'),(o(k+'2'),'Publicación 2')],320) for k,t,f,i in K])
