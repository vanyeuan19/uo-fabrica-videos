# hoja de revisión: python3 serie/hoja.py <cap> [paso] → una foto por toma (al 55 % de la toma)
import sys,asyncio,subprocess,os,json
from PIL import Image
os.chdir(os.path.join(os.path.dirname(os.path.abspath(__file__)),'..'))
n=int(sys.argv[1]);e=f'20{n:02d}';J=json.load(open(f'serie/cap{n:02d}.json'))
import http.server,threading,base64,io
from playwright.sync_api import sync_playwright
class Q(http.server.SimpleHTTPRequestHandler):
    def log_message(s,*a):pass
srv=http.server.ThreadingHTTPServer(('127.0.0.1',0),Q);threading.Thread(target=srv.serve_forever,daemon=True).start()
with sync_playwright() as p:
    b=p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--no-sandbox','--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist']);g=b.new_page(viewport={'width':1080,'height':1920});g.on('pageerror',lambda x:print('ERR',x,flush=True))
    g.goto(f'http://127.0.0.1:{srv.server_address[1]}/ep.html?e={e}');g.wait_for_function('window.listo===true',timeout=60000)
    T=[max(0,x) for x in g.evaluate('window.tomas')]+[J['fin']];ts=[float(x) for x in sys.argv[2:]] or [round(T[i]+(T[i+1]-T[i])*.6,2) for i in range(len(T)-1)]+[J['fin']+2];im=[]
    for t in ts:im.append(Image.open(io.BytesIO(base64.b64decode(g.evaluate(f"(cuadro({t}),document.querySelector('canvas').toDataURL('image/jpeg',.9))").split(',')[1]))).resize((324,576)))
    b.close()
c=6 if len(im)>8 else min(4,len(im));w=Image.new('RGB',(c*328,-(-len(im)//c)*580))
for i,x in enumerate(im):w.paste(x,(i%c*328,i//c*580))
w.save(f'/tmp/F/s{n}.jpg',quality=86);print(n,len(im),w.size,ts)
