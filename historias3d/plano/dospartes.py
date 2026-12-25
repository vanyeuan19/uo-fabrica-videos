"""dospartes.py <id>: corta ../../salida-3d/<id>.mp4 en dos reels de menos de 90 s, en un cambio de escena, con «Parte 1/2» y una tarjeta de «sigue»."""
import sys, json, subprocess, cairo
from motor import *
I = sys.argv[1]; T = json.load(open(f'tiempos{I}.json')); D = T['D']; S = f'../../salida-3d/{I}'; C = 2.4
c = [e['a'] for e in T['escenas'] if e['a']+C < 89 and D-e['a'] < 89]; assert c, 'no se puede partir en menos de 90 s'
c = min(c, key=lambda a: abs(a-D/2)); print('corte en', c, 'partes de', round(c+C, 1), round(D-c, 1))
def png(n, txt, fin=False):
    sf = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); z = Lz(sf); f = lambda q: z.c.select_font_face('Poppins', 0, 1) or z.c.set_font_size(q)
    if fin:
        z.rect(0, 0, W, H, '#0b0d24'); z.halo(540, 900, 700, '#ff9a3c', .35); micro(z, 540, 1180, 1.5, 1, 0); f(84)
        for i, l in enumerate(txt.split('\n')): w = z.c.text_extents(l).x_advance; z.c.move_to(540-w/2, 460+i*100); z.col('#ffd166' if i else '#ffffff'); z.c.show_text(l)
    else: f(30); w = z.c.text_extents(txt).x_advance; z.rect(1020-w-36, 208, w+36, 46, '#0c0e22', 20, .5); z.c.move_to(1020-w-18, 241); z.col('#ffd166'); z.c.show_text(txt)
    sf.write_to_png(n)
png('/tmp/1.png', 'Parte 1 de 2'); png('/tmp/2.png', 'Parte 2 de 2'); png('/tmp/f.png', 'Sigue en la parte 2:\n¡pesaba 340 kilos!', True)
q = ['-c:v', 'libx264', '-preset', 'medium', '-crf', '20', '-pix_fmt', 'yuv420p', '-r', str(FPS), '-c:a', 'aac', '-b:a', '160k', '-movflags', '+faststart']; r = lambda a: subprocess.run(['ffmpeg', '-y', '-loglevel', 'error']+a, check=True)
r(['-t', str(c), '-i', S+'.mp4', '-i', '/tmp/1.png', '-loop', '1', '-framerate', str(FPS), '-t', str(C), '-i', '/tmp/f.png', '-f', 'lavfi', '-t', str(C), '-i', 'anullsrc=r=44100:cl=stereo', '-filter_complex', f'[0:v][1:v]overlay,fps={FPS},setsar=1[a];[2:v]format=yuv420p,setsar=1[b];[0:a]afade=t=out:st={c-.4:.3f}:d=0.4[x];[a][x][b][3:a]concat=n=2:v=1:a=1[v][s]', '-map', '[v]', '-map', '[s]']+q+[S+'-1.mp4'])
r(['-ss', str(c), '-i', S+'.mp4', '-i', '/tmp/2.png', '-filter_complex', '[0:v][1:v]overlay[v]', '-map', '[v]', '-map', '0:a']+q+[S+'-2.mp4'])
