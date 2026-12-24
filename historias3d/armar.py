# uso: armar.py <id>  → une las partes p<id>-*.mp4 con el sonido, menos de 20 MB (tope de Telegram por enlace)
import sys,subprocess,glob,json,os
e=sys.argv[1];D=json.load(open(f'ep{e}.json'))['D'];ps=sorted(glob.glob(f'p{e}-*.mp4'));open('l.txt','w').write(''.join(f"file '{p}'\n" for p in ps))
lim=19e6 if D<90 else 95e6
for crf in(20,22,24,26,28):
    subprocess.run(['ffmpeg','-y','-loglevel','error','-f','concat','-safe','0','-i','l.txt','-i',f'{e}.m4a','-map','0:v','-map','1:a','-c:v','libx264','-preset','medium','-crf',str(crf),'-maxrate','3300k' if D<90 else '5200k','-bufsize','7000k','-pix_fmt','yuv420p','-g','60','-c:a','copy','-movflags','+faststart','-t',str(D),f'{e}.mp4'],check=True)
    if os.path.getsize(f'{e}.mp4')<lim:break
d=float(subprocess.run(['ffprobe','-v','error','-show_entries','stream=duration','-select_streams','v','-of','csv=p=0',f'{e}.mp4'],capture_output=True,text=True).stdout.strip().strip(','))
assert abs(d-D)<.15,(d,D);print('OK',e,d,os.path.getsize(f'{e}.mp4'),'crf',crf)
