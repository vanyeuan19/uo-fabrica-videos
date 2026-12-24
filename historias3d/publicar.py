# uso: publicar.py 505 506  → apunta en cola.json las huellas de los videos YA REVISADOS; el sitio los programa solo en ~5 min
import sys,json,hashlib,re,datetime
c=json.load(open('cola.json'));h=lambda p:hashlib.sha1(open(p,'rb').read()).hexdigest()
for e in sys.argv[1:]:
    assert re.fullmatch(r'[5-8]\d\d',e);t=json.load(open(f'../assets/campana/s{e}.json'))
    for k in('t','tg','wa','fb','ig','th','tt','yt_titulo','oferta'):assert t.get(k),(e,'falta',k)
    assert len(t['th'])<=495 and len(t['tg'])<=1000 and len(t['yt_titulo'])<=95 and 'ublicidad' in t['tg']+t['ig']
    assert 'ublicidad' in t['fb'] and 'ublicidad' in t['th'] and 'ublicidad' in t['tt']
    datetime.datetime.strptime(t['t'],'%Y-%m-%d %H:%M')
    c['publicar'][e]={'mp4':h(f'../salida-3d/{e}.mp4'),'img':h(f'../salida-3d/{e}-historia.jpg'),'txt':h(f'../assets/campana/s{e}.json')};print(e,t['t'],c['publicar'][e])
json.dump(c,open('cola.json','w'),ensure_ascii=False,indent=1)
