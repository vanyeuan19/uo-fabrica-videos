"""partes804.py 804: del video completo saca 10 cortos (811-820) y 3 medianos (821-823), cada uno con el cierre. Todos pesan menos de 19.5 MB."""
import json, subprocess, os
I = '804'; T = json.load(open(f'tiempos{I}.json')); D = T['D']; S = '../../salida-3d/'; ES = T['escenas']; Z = next(e['a'] for e in ES if e['n'] == 'cierre'); cap = lambda e: int(e['n'][1:-2]) if e['n'][0] == 's' and e['n'][1] != '0' else 0
R = {c: (min(e['a'] for e in ES if cap(e) == c), max(e['b'] for e in ES if cap(e) == c)) for c in range(1, 11)}; info = {}
def corta(sal, a, b):
    d = b-a+D-Z; k = int(min(3200, 19.0*8192/d-150)); ff = ['ffmpeg', '-y', '-loglevel', 'error', '-ss', f'{a:.3f}', '-t', f'{b-a:.3f}', '-i', S+I+'.mp4', '-ss', f'{Z:.3f}', '-i', S+I+'.mp4', '-filter_complex', f'[0:v]setpts=PTS-STARTPTS,fps=24[a];[1:v]setpts=PTS-STARTPTS,fps=24[b];[0:a]asetpts=PTS-STARTPTS,afade=t=in:d=0.05,afade=t=out:st={b-a-.25:.3f}:d=0.25[x];[1:a]asetpts=PTS-STARTPTS,afade=t=in:d=0.1[y];[a][x][b][y]concat=n=2:v=1:a=1[v][s]', '-map', '[v]', '-map', '[s]', '-c:v', 'libx264', '-preset', 'medium', '-crf', '20', '-maxrate', f'{k}k', '-bufsize', f'{2*k}k', '-pix_fmt', 'yuv420p', '-r', '24', '-c:a', 'aac', '-b:a', '128k', '-movflags', '+faststart', S+sal+'.mp4']; subprocess.run(ff, check=True); info[sal] = [round(d, 1), round(os.path.getsize(S+sal+'.mp4')/1e6, 1)]
for c in range(1, 11): corta(str(810+c), *R[c])
for i, (a, b) in enumerate(((1, 3), (4, 6), (7, 9))): corta(str(821+i), R[a][0], R[b][1])
json.dump(info, open(S+'804-partes.json', 'w'), indent=1); print(info)
