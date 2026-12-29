import sys,os,importlib
from playwright.sync_api import sync_playwright
from PIL import Image
D={}
for m in ('dibujos1','dibujos2','dibujos3'):
    try: D.update(importlib.import_module(m).D)
    except ModuleNotFoundError: pass
q=sys.argv[1:] or list(D); os.makedirs('/tmp/art',exist_ok=True); os.makedirs('img',exist_ok=True)
with sync_playwright() as p:
    b=p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--no-sandbox']); g=b.new_page(viewport={'width':1200,'height':1600})
    for k in q:
        g.set_content('<style>*{margin:0}svg{display:block}</style>'+D[k]().svg()); g.screenshot(path=f'/tmp/art/{k}.png'); im=Image.open(f'/tmp/art/{k}.png').convert('RGB'); im.resize((900,1200),3).save(f'img/{k}.webp',quality=74,method=6)
    b.close()
w=6;T=[Image.open(f'/tmp/art/{k}.png').convert('RGB').resize((330,440)) for k in q]
o=Image.new('RGB',(w*336,-(-len(T)//w)*446),'#fff')
for i,t in enumerate(T): o.paste(t,(i%w*336,i//w*446))
o.save('/tmp/art/hoja.jpg',quality=88); print(len(q),sum(os.path.getsize(f'img/{k}.webp') for k in q)//len(q))
