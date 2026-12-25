"""dospartes.py <id>: corta ../../salida-3d/<id>.mp4 en dos reels de menos de 90 s, en un cambio de escena, con «Parte 1/2» y una tarjeta de «sigue»."""
import sys, json, subprocess, cairo
from motor import *
I = sys.argv[1]; T = json.load(open(f'tiempos{I}.json')); D = T['D']; S = f'../../salida-3d/{I}'; Z = next(e['a'] for e in T['escenas'] if e['n'] == 'cierre'); C = D-Z   # las dos partes llevan el cierre
c = min((e['a'] for e in T['escenas']), key=lambda a: max(a+C, D-a)); v1, v2 = max(1, (c+C)/88.9), max(1, (D-c)/88.9); assert max(v1, v2) < 1.06, f'muy largo para dos partes: {D}'   # si se pasa un poco, se acelera menos de 6 %
print('corte en', c, 'partes de', round((c+C)/v1, 1), round((D-c)/v2, 1), 'velocidad', round(v1, 3), round(v2, 3))
def png(n, txt, fin=False):
    sf = cairo.ImageSurface(cairo.FORMAT_ARGB32, W, H); z = Lz(sf); f = lambda q: z.c.select_font_face('Poppins', 0, 1) or z.c.set_font_size(q)
    if fin: f(50); w = z.c.text_extents(txt).x_advance; z.c.move_to(540-w/2, 225); z.col('#ffd166'); z.c.show_text(txt)
    else: f(30); w = z.c.text_extents(txt).x_advance; z.rect(1020-w-36, 208, w+36, 46, '#0c0e22', 20, .5); z.c.move_to(1020-w-18, 241); z.col('#ffd166'); z.c.show_text(txt)
    sf.write_to_png(n)
png('/tmp/1.png', 'Parte 1 de 2'); png('/tmp/2.png', 'Parte 2 de 2'); png('/tmp/f.png', 'La historia sigue en la parte 2', True)
q = ['-c:v', 'libx264', '-preset', 'medium', '-crf', '20', '-pix_fmt', 'yuv420p', '-r', str(FPS), '-c:a', 'aac', '-b:a', '160k', '-movflags', '+faststart']; r = lambda a: subprocess.run(['ffmpeg', '-y', '-loglevel', 'error']+a, check=True)
r(['-i', S+'.mp4', '-i', '/tmp/1.png', '-i', '/tmp/f.png', '-filter_complex', f'[0:v]split[a][b];[a]trim=0:{c},setpts=PTS-STARTPTS[a1];[a1][1:v]overlay[a2];[b]trim={Z}:{D},setpts=PTS-STARTPTS[b1];[b1][2:v]overlay[b2];[0:a]asplit[x][y];[x]atrim=0:{c},asetpts=PTS-STARTPTS,afade=t=out:st={c-.3:.3f}:d=0.3[x1];[y]atrim={Z}:{D},asetpts=PTS-STARTPTS,afade=t=in:d=0.15[y1];[a2][x1][b2][y1]concat=n=2:v=1:a=1[v0][s0];[v0]setpts=PTS/{v1:.5f}[v];[s0]atempo={v1:.5f}[s]', '-map', '[v]', '-map', '[s]']+q+[S+'-1.mp4'])
r(['-ss', str(c), '-i', S+'.mp4', '-i', '/tmp/2.png', '-filter_complex', f'[0:v][1:v]overlay,setpts=PTS/{v2:.5f}[v];[0:a]atempo={v2:.5f}[s]', '-map', '[v]', '-map', '[s]']+q+[S+'-2.mp4'])
