import sys,base64;from dibujos import D,C;from playwright.sync_api import sync_playwright
sys.argv=['x']
import importlib.util
src=open('eventos.py').read().split('def q(s)')[0];ns={};exec(src,ns);EV=ns['EV']
lg='data:image/png;base64,'+base64.b64encode(open('/home/claude/cbal/logo.png','rb').read()).decode()
import os;os.makedirs('og',exist_ok=True)
with sync_playwright() as p:
    b=p.chromium.launch(executable_path='/usr/bin/google-chrome')
    for k,v in EV.items():
        g=b.new_page(viewport={'width':1200,'height':630});g.set_content(f'''<style>*{{margin:0;box-sizing:border-box}}body{{width:1200px;height:630px;background:{C[k]};color:#fff;font-family:"Open Sans";position:relative;overflow:hidden}}.l{{position:absolute;left:64px;top:52px;background:#fff;border-radius:20px;padding:10px 20px}}.l img{{height:52px;display:block}}h1{{position:absolute;left:64px;top:190px;width:560px;font-size:{74 if len(v["h1"])<24 else 62}px;line-height:1.05;font-weight:800;letter-spacing:-.03em}}p{{position:absolute;left:64px;bottom:64px;font-size:30px;font-weight:600;opacity:.9}}svg{{position:absolute;right:10px;bottom:0;width:600px}}</style><div class="l"><img src="{lg}"></div><h1>{v["h1"]}</h1><p>ultraofertas.mx</p><svg viewBox="0 0 360 178">{D[k]}</svg>''');g.wait_for_timeout(120);g.screenshot(path=f'og/{k}.jpg',type='jpeg',quality=88);g.close()
