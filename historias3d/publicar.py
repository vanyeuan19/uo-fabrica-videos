# uso: publicar.py 505 506  → apunta en cola.json las huellas de los videos YA REVISADOS; el sitio los programa solo en ~5 min
import sys,json,hashlib,re,datetime,subprocess
c=json.load(open('cola.json'));h=lambda p:hashlib.sha1(open(p,'rb').read()).hexdigest()
for e in sys.argv[1:]:
    assert re.fullmatch(r'[5-8]\d\d|7\d\d\d',e);t=json.load(open(f'../assets/campana/s{e}.json'))
    for k in('t','tg','wa','fb','ig','th','tt','yt_titulo'):assert t.get(k),(e,'falta',k)
    assert 'oferta' in t,(e,'falta oferta; 0 = video propio sin producto')
    assert len(t['th'])<=495 and len(t['tg'])<=1000 and len(t['yt_titulo'])<=95 
    if t['oferta']:assert 'ublicidad' in t['tg']+t['ig'] and 'ublicidad' in t['fb'] and 'ublicidad' in t['th'] and 'ublicidad' in t['tt']
    datetime.datetime.strptime(t['t'],'%Y-%m-%d %H:%M')
    # copia ligera para WhatsApp, que no acepta más de 10 MB
    v=f'../salida-3d/{e}.mp4';d=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',v]));b=int(min(2600,8.2*8000/d-110))
    subprocess.run(['ffmpeg','-v','error','-y','-i',v,'-vf','scale=720:1280','-c:v','libx264','-crf','22','-maxrate',f'{b}k','-bufsize',f'{2*b}k','-pix_fmt','yuv420p','-c:a','aac','-b:a','96k','-movflags','+faststart',v[:-4]+'-wa.mp4'],check=True)
    c['publicar'][e]={'mp4':h(f'../salida-3d/{e}.mp4'),'img':h(f'../salida-3d/{e}-historia.jpg'),'txt':h(f'../assets/campana/s{e}.json')};print(e,t['t'],c['publicar'][e])
json.dump(c,open('cola.json','w'),ensure_ascii=False,indent=1)
