# hoja de cuadros sueltos: python3 serie/fotos.py <ep> t1 t2 …  → /tmp/F/f<ep>.jpg
import sys,os,http.server,threading,base64,io
from PIL import Image
from playwright.sync_api import sync_playwright
os.chdir(os.path.join(os.path.dirname(os.path.abspath(__file__)),'..'))
class Q(http.server.SimpleHTTPRequestHandler):
    def log_message(s,*a):pass
srv=http.server.ThreadingHTTPServer(('127.0.0.1',0),Q);threading.Thread(target=srv.serve_forever,daemon=True).start();im=[]
with sync_playwright() as p:
    b=p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--no-sandbox','--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist']);g=b.new_page(viewport={'width':1080,'height':1920});g.on('pageerror',lambda x:print('ERR',x,flush=True))
    g.goto(f'http://127.0.0.1:{srv.server_address[1]}/ep.html?e={sys.argv[1]}');g.wait_for_function('window.listo===true',timeout=60000)
    for t in sys.argv[2:]:im.append(Image.open(io.BytesIO(base64.b64decode(g.evaluate(f"(cuadro({t}),document.querySelector('canvas').toDataURL('image/jpeg',.9))").split(',')[1]))).resize((324,576)))
    b.close()
c=min(6,len(im));w=Image.new('RGB',(c*328,-(-len(im)//c)*580))
for i,x in enumerate(im):w.paste(x,(i%c*328,i//c*580))
w.save(f'/tmp/F/f{sys.argv[1]}.jpg',quality=88)
