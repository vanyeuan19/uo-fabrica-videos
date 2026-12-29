import sys
from playwright.sync_api import sync_playwright
glifo="""<svg xmlns='http://www.w3.org/2000/svg' width='220' height='220' fill='none' stroke='%s' stroke-width='9' stroke-linejoin='round'><path d='M20 90V20h70v50H50V50h14'/><path d='M130 20h70v70h-50V50h20v18'/><path d='M55 130l35 35-35 35-35-35z'/><path d='M55 152l13 13-13 13-13-13z'/><path d='M130 200v-70h70v50h-40v-20h14'/></svg>"""
import urllib.parse as U
def fondo(c,g):return f"background-color:{c};background-image:url(\"data:image/svg+xml,{U.quote(glifo%g)}\")"
CSS="""@font-face{font-family:An;src:url(file:///usr/share/fonts/truetype/google-fonts/ofl/anton/Anton-Regular.ttf)}*{box-sizing:border-box;margin:0}
body{width:1080px;height:var(--h);overflow:hidden;font-family:Poppins,sans-serif;color:var(--c);position:relative}
h1{font:400 var(--f)/1.12 An;letter-spacing:.005em;text-wrap:balance}h1 b{font-weight:400;color:var(--a)}
p{font-size:44px;line-height:1.32;font-weight:600;text-wrap:balance}
.t{position:absolute;left:80px;right:80px;top:var(--ty)}.t p{margin-top:26px}
.pie{position:absolute;left:80px;right:80px;bottom:var(--by);display:flex;align-items:center;justify-content:space-between;gap:30px}
.lg{background:#fff;border-radius:26px;padding:16px 26px 16px 18px;display:flex}.lg img{height:76px}
.pu{font-size:25px;font-weight:500;line-height:1.3;text-align:right;max-width:480px}
.cta{position:absolute;left:80px;right:80px;background:#FFC72E;color:#12234A;border-radius:34px;font-weight:700;font-size:46px;text-align:center;padding:26px 20px}
img.b{position:absolute;filter:drop-shadow(0 26px 34px rgba(4,10,40,.38))}
.bub{position:absolute;background:#fff;color:#12234A;border-radius:44px;font-weight:600;font-size:46px;padding:26px 42px;white-space:nowrap}
.bub:after{content:"";position:absolute;bottom:-20px;right:60px;border:22px solid transparent;border-top-color:#fff;border-bottom:0}
.card{position:absolute;border-radius:48px;text-align:center;overflow:hidden}.card strong{position:absolute;left:0;right:0;bottom:92px;font:400 100px/1 An}.card span{position:absolute;left:20px;right:20px;bottom:30px;font-size:36px;font-weight:600}
.pill{position:absolute;display:flex;align-items:center;gap:26px;background:#fff;color:#12234A;border-radius:99px;font-weight:700;font-size:44px;padding:14px 46px 14px 14px;white-space:nowrap}.pill i{width:88px;height:88px;border-radius:50%;background:#12234A url(front.png) 12% 0/230% no-repeat;flex:none}
"""
N='#12234A';Y='#FFC72E'
PU='Publicidad: podemos recibir una comisión si compras.'
def pie(pu=1):return '<div class="pie"><div class="lg"><img src="logo.png"></div>'+(f'<div class="pu">{PU}</div>' if pu else '<div class="pu">ultraofertas.mx</div>')+'</div>'
def P_(alto,bg,c,a,f,ty,by,cuerpo):return f'<!doctype html><meta charset=utf8><style>{CSS}body{{--h:{alto}px;--c:{c};--a:{a};--f:{f}px;--ty:{ty}px;--by:{by}px;{bg}}}</style>{cuerpo}'
az=fondo('#12234A','#1C356D');ro=fondo('#1F56D8','#2C66EA');am=fondo('#FFC72E','#F7B90F');ve=fondo('#0B7A5B','#118A68');mo=fondo('#4A2AA8','#5836BC')
g='<img class="b" src="guino.png" style="%s">';tr='<img class="b" src="triste.png" style="%s">';fr='<img class="b" src="front.png" style="%s">'
def duelo(top,h,w1,w2):
    return f'''<div class="card" style="left:80px;top:{top}px;width:445px;height:{h}px;background:{Y};color:{N}"><img src="guino.png" style="position:absolute;left:{(445-w1)//2}px;top:32px;width:{w1}px"><div style="position:absolute;left:0;right:0;bottom:0;height:232px;background:{Y}"></div><strong>¡GRRR!</strong><span>Está buena</span></div>
<div class="card" style="right:80px;top:{top}px;width:445px;height:{h}px;background:#E3E9F6;color:{N}"><img src="triste.png" style="position:absolute;left:{(445-w2)//2}px;top:{60 if w2>300 else 46}px;width:{w2}px"><div style="position:absolute;left:0;right:0;bottom:0;height:232px;background:#E3E9F6"></div><strong>MIAU</strong><span>Está floja</span></div>'''
X={}
# historias
X['balam1h']=(1920,P_(1920,az,'#fff',Y,168,240,240,'<div class="t"><h1>CONOCE A <b>BALAM</b></h1><p>El jaguar que busca ofertas contigo en UltraOfertas.</p></div>'+fr%'left:200px;top:745px;width:660px'+'<div class="cta" style="bottom:390px">Toca su carita, abajo a la derecha</div>'+pie()))
X['balam2h']=(1920,P_(1920,ro,'#fff',Y,160,240,240,'<div class="t"><h1>PREGÚNTALE <b>COMO HABLAS</b></h1><p>Busca entre las ofertas del sitio y te enseña lo que encuentra.</p></div><div class="bub" style="left:80px;top:780px">cobijas para mi suegra</div><div class="bub" style="left:80px;top:925px">un regalo para mi sobrino</div>'+g%'right:80px;top:1080px;width:400px'+'<div class="cta" style="left:80px;right:auto;width:420px;bottom:560px;font-size:42px">Es gratis</div>'+pie()))
X['balam3h']=(1920,P_(1920,az,'#fff',Y,176,240,240,'<div class="t"><h1>¿RUGE <b>O NO?</b></h1><p>Dinos si la oferta está buena o está floja. Es un toque y no necesitas cuenta.</p></div>'+duelo(700,660,330,330)+'<div class="cta" style="bottom:390px">Vota en cada oferta</div>'+pie()))
X['balam4h']=(1920,P_(1920,ve,'#fff',Y,160,240,240,'<div class="t"><h1>OFERTAS <b>A TU GUSTO</b></h1><p>Di que sí en «Para ti», elige lo que te interesa y eso te sale primero.</p></div>'+fr%'left:200px;top:745px;width:660px'+'<div class="cta" style="bottom:390px;font-size:42px">Tú decides, y lo apagas cuando quieras</div>'+pie()))
X['balam5h']=(1920,P_(1920,am,N,'#C4320B',156,240,240,'<div class="t"><h1>TU RUGIDO <b>NOS GUÍA</b></h1><p>Con tus votos sabemos qué ofertas te gustan y cuáles no.</p></div>'+g%'right:60px;top:745px;width:500px'+f'<div style="position:absolute;left:80px;top:850px;width:420px;background:{N};color:#fff;border-radius:40px;padding:34px 36px"><div style="font:400 78px/1.1 An;color:{Y}">1 PUNTO</div><p style="font-size:36px">por voto con tu cuenta, hasta 10 al día</p></div><div class="cta" style="bottom:390px;background:{N};color:#fff;font-size:42px">Míralos en «Mis rugidos»</div>'+'<div style="position:absolute;left:80px;top:1230px;width:400px;font-size:29px;font-weight:500">Son puntos de la comunidad, no dinero.</div>'+pie()))
# cuadradas
X['balam1']=(1080,P_(1080,az,'#fff',Y,132,64,56,'<div class="t"><h1>CONOCE A <b>BALAM</b></h1><p style="font-size:40px">El jaguar que busca ofertas contigo.</p></div>'+fr%'left:200px;top:315px;width:600px'+pie()))
X['balam2']=(1080,P_(1080,ro,'#fff',Y,118,64,56,'<div class="t"><h1>PREGÚNTALE <b>COMO HABLAS</b></h1></div><div class="bub" style="left:80px;top:420px;font-size:40px">cobijas para mi suegra</div><div class="bub" style="left:80px;top:555px;font-size:40px">un regalo para mi sobrino</div>'+g%'right:50px;top:440px;width:370px'+'<p style="position:absolute;left:80px;top:710px;width:540px;font-size:38px">Te enseña las ofertas que encuentra. Es gratis.</p>'+pie()))
X['balam3']=(1080,P_(1080,az,'#fff',Y,132,56,50,'<div class="t"><h1>¿RUGE <b>O NO?</b></h1><p style="font-size:38px;margin-top:14px">Vota cada oferta con un toque. No necesitas cuenta.</p></div>'+duelo(345,550,232,232)+pie()))
X['balam4']=(1080,P_(1080,ve,'#fff',Y,122,64,56,'<div class="t"><h1>OFERTAS <b>A TU GUSTO</b></h1><p style="font-size:38px;margin-top:16px">Di que sí en «Para ti» y elige lo que te interesa.</p></div>'+fr%'left:235px;top:400px;width:520px'+pie()))
X['balam5']=(1080,P_(1080,am,N,'#C4320B',122,64,56,'<div class="t"><h1>TU RUGIDO <b>NOS GUÍA</b></h1><p style="font-size:38px;margin-top:16px;max-width:900px">Con tus votos sabemos qué ofertas te gustan.</p></div>'+g%'right:70px;top:345px;width:440px'+f'<div style="position:absolute;left:80px;top:440px;width:430px;background:{N};color:#fff;border-radius:38px;padding:30px 34px"><div style="font:400 74px/1.1 An;color:{Y}">1 PUNTO</div><p style="font-size:34px">por voto con tu cuenta, hasta 10 al día</p></div><div style="position:absolute;left:80px;top:745px;width:430px;font-size:28px;font-weight:500">Son puntos de la comunidad, no dinero.</div>'+pie()))
BAN=f'''<!doctype html><meta charset=utf8><style>*{{box-sizing:border-box;margin:0}}body{{width:400px;height:204px;font-family:Inter,sans-serif}}a{{position:relative;width:400px;height:204px;border-radius:26px;overflow:hidden;padding:20px;display:flex;flex-direction:column;align-items:flex-start;color:#fff;background:radial-gradient(circle at 88% 60%,#2B6BFF 0,#1B3F9E 34%,#12234A 66%)}}strong{{font-size:23px;line-height:1.1;letter-spacing:-.022em;max-width:54%}}p{{margin:7px 0 0;font-size:14px;line-height:1.35;max-width:53%}}em{{margin-top:auto;font-style:normal;font-size:14.5px;font-weight:600;padding:9px 16px;border-radius:20px;background:#FFC72E;color:#12234A}}img{{position:absolute;right:8px;bottom:-14px;width:172px}}</style>'''
X['banner1']=(204,BAN+'<a><strong>¿Buscas algo? Pregúntale a Balam</strong><p>Escríbele como hablas.<br>Es gratis.</p><em>Preguntar</em><img src="guino.png"></a>')
X['banner2']=(204,BAN+'<a><strong>¿Ruge o no?<br>Tú votas</strong><p>Dinos qué ofertas te gustan y cuáles no.</p><em>Votar ofertas</em><img src="front.png" style="width:205px;right:-14px;bottom:4px"></a>')
if __name__=='__main__':
    sel=sys.argv[1:] or list(X)
    with sync_playwright() as p:
        b=p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for k in sel:
            h,c=X[k];open('t.html','w').write(c);an=k.startswith('banner')
            pg=b.new_page(viewport={'width':400 if an else 1080,'height':h},device_scale_factor=3 if an else 1);pg.goto('file:///home/claude/cbal/t.html');pg.wait_for_timeout(300)
            pg.screenshot(path=f'o/{k}.png',omit_background=an);pg.close()
