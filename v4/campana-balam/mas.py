import hacer as H,sys
from hacer import P_,pie,fondo,g,tr,fr,Y,N,X
PU=H.PU
co=fondo('#C4320B','#D3431B');mo=H.mo;te=fondo('#0B6E7A','#13808D');na=fondo('#F47B20','#FF8C33')
ic=lambda d:f'<svg width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="{N}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{d}</svg>'
G='<path d="M6 3.5h12V21l-6-4.5L6 21z" fill="#FFC72E"/>';C='<path d="M12 15V3M7.5 7L12 3l4.5 4M5 12v8h14v-8"/>';B='<path d="M6.5 16.5V11a5.500 5.500 0 0 1 11 0v5.500l1.500 1.500H5zM10 20.500h4" fill="#FFC72E"/>'
def fila(top,items,w=920,h=None):
    o=''
    for i,(d,t,s) in enumerate(items):o+=f'<div style="position:absolute;left:80px;top:{top+i*(h+22)}px;width:{w}px;height:{h}px;background:#fff;color:{N};border-radius:38px;display:flex;align-items:center;gap:32px;padding:0 38px">{ic(d)}<div><div style="font-size:46px;font-weight:700;line-height:1.15">{t}</div><div style="font-size:32px;font-weight:500;line-height:1.25">{s}</div></div></div>'
    return o
bt=[(G,'Guardar','Para verla después'),(B,'Avísame','Si baja de precio'),(C,'Compartir','Por WhatsApp o donde quieras')]
def hilo(top,preg,resp,w=780,fs=42):
    r=f'<div class="bub" style="left:80px;top:{top}px;font-size:{fs}px;white-space:normal;max-width:{w}px">{preg}</div>'
    return r+(f'<div style="position:absolute;right:80px;top:{top+165}px;width:{w}px;background:{Y};color:{N};border-radius:44px;padding:26px 38px;font-size:{fs-4}px;font-weight:600;line-height:1.3"><b style="font-weight:700">Balam contestó:</b><br>{resp}</div>' if resp else '')
def sino(top,h,w):
    k=lambda s,bg,img,t,ty:f'<div class="card" style="{s};top:{top}px;width:445px;height:{h}px;background:{bg};color:{N}"><img src="{img}" style="position:absolute;left:{(445-w)//2}px;top:{ty}px;width:{w}px"><strong style="bottom:40px">{t}</strong></div>'
    return k('left:80px',Y,'guino.png','SÍ',32)+k('right:80px','#E3E9F6','triste.png','NO',52)
S=lambda bg,h,cuerpo,f=156,c='#fff',a=Y:P_(1920,bg,c,a,f,240,240,cuerpo+pie())
Q=lambda bg,cuerpo,f=120,c='#fff',a=Y:P_(1080,bg,c,a,f,64,56,cuerpo+pie())
t=lambda h1,p,fs=44:f'<div class="t"><h1>{h1}</h1><p style="font-size:{fs}px;margin-top:20px">{p}</p></div>'
cta=lambda x,fs=44:f'<div class="cta" style="bottom:390px;font-size:{fs}px">{x}</div>'
X.clear()
X['botones1h']=(1920,S(co,0,t('QUE NO SE TE <b>ESCAPE</b>','Tres botones nuevos debajo de cada oferta.')+fila(745,bt,h=195)+cta('Pruébalos en ultraofertas.mx')))
X['botones2h']=(1920,S(co,0,t('AVÍSAME <b>SI BAJA</b>','Toca la campanita, mira el historial del precio y pide que te avisemos.')+g%'left:290px;top:745px;width:500px'+cta('Tú pones el precio que quieres')))
X['botones1']=(1080,Q(co,t('QUE NO SE TE <b>ESCAPE</b>','Debajo de cada oferta:',38)+fila(385,bt,h=152),116))
X['botones2']=(1080,Q(co,t('AVÍSAME <b>SI BAJA</b>','Toca la campanita y te decimos cuando baje.',38)+g%'left:330px;top:300px;width:470px',128))
X['comentarios1h']=(1920,S(mo,0,t('¿TIENES UNA <b>DUDA?</b>','Escríbela en la oferta. Si Balam tiene el dato, te contesta al momento.')+hilo(770,'¿Ha estado más barato antes?','Reviso su historial de precios y te digo.')+g%'left:110px;top:1115px;width:240px'+f'<div style="position:absolute;left:430px;top:1240px;width:570px;font-size:32px;font-weight:500">Es un ejemplo. Si no tiene el dato no inventa, y otra persona te puede ayudar.</div>'+cta('Busca «Dudas y comentarios»')))
X['comentarios2h']=(1920,S(mo,0,t('¿YA LO <b>COMPRASTE?</b>','Cuéntanos qué tal salió. Tu comentario le ayuda a otra persona a decidir.')+g%'right:60px;top:745px;width:500px'+f'<div style="position:absolute;left:80px;top:830px;width:440px;background:#fff;color:{N};border-radius:40px;padding:34px 36px"><div style="font:400 78px/1.1 An;color:#4A2AA8">10 PUNTOS</div><p style="font-size:34px">por comentario aprobado, hasta 5 al día</p></div><div style="position:absolute;left:80px;top:1190px;width:420px;font-size:29px;font-weight:500">Son puntos de la comunidad, no dinero.</div>'+cta('Comenta con tu cuenta')))
X['comentarios1']=(1080,Q(mo,t('¿TIENES UNA <b>DUDA?</b>','Escríbela en la oferta.',38)+hilo(320,'¿Ha estado más barato?','Reviso su historial y te digo.',620,40)+g%'left:90px;top:530px;width:270px'+'<div style="position:absolute;left:430px;top:730px;width:560px;font-size:30px;font-weight:500">Es un ejemplo. Balam contesta cuando tiene el dato.</div>',112))
X['comentarios2']=(1080,Q(mo,t('¿YA LO <b>COMPRASTE?</b>','Cuéntanos qué tal salió.',38)+g%'right:70px;top:320px;width:450px'+f'<div style="position:absolute;left:80px;top:390px;width:440px;background:#fff;color:{N};border-radius:38px;padding:28px 34px"><div style="font:400 74px/1.1 An;color:#4A2AA8">10 PUNTOS</div><p style="font-size:34px">por comentario aprobado, hasta 5 al día</p></div><div style="position:absolute;left:80px;top:715px;width:420px;font-size:28px;font-weight:500">Son puntos de la comunidad, no dinero.</div>',108))
def foro(top,fs=44,s=150):return ''.join(f'<div class="bub" style="{p}:80px;top:{top+i*s}px;font-size:{fs}px;{c}">{x}</div>' for i,(p,x,c) in enumerate([('left','¿Dónde está más barato?',''),('right','¿Qué me recomiendan?',f'background:{Y}'),('left','¿Cómo te fue con la tienda?','')]))
X['discusiones1h']=(1920,S(te,0,t('PLATÍCALO CON <b>LA COMUNIDAD</b>','Pregunta, recomienda y cuenta tu experiencia de compra.',42)+foro(770)+g%'right:110px;top:1125px;width:235px'+cta('Abre «Discusiones»')))
X['discusiones2h']=(1920,S(te,0,t('¿Y TÚ, <b>QUÉ OPINAS?</b>','Tu experiencia le puede servir a alguien que va a comprar lo mismo.')+fr%'right:40px;top:760px;width:560px'+f'<div style="position:absolute;left:80px;top:850px;width:400px;background:#fff;color:{N};border-radius:40px;padding:34px 34px"><div style="font:400 74px/1.1 An;color:#0B6E7A">10 PUNTOS</div><p style="font-size:33px">por tema aprobado, hasta 3 al día</p></div><div style="position:absolute;left:80px;top:1190px;width:400px;font-size:29px;font-weight:500">Son puntos de la comunidad, no dinero.</div>'+cta('Entra a «Discusiones»')))
X['discusiones1']=(1080,Q(te,t('PLATÍCALO CON <b>LA COMUNIDAD</b>','',10)+foro(400,40,132)+'<p style="position:absolute;left:80px;top:825px;font-size:34px">Pregunta, recomienda y cuenta tu experiencia.</p>',112))
X['discusiones2']=(1080,Q(te,t('¿Y TÚ, <b>QUÉ OPINAS?</b>','Tu experiencia le sirve a alguien más.',38)+fr%'left:235px;top:330px;width:590px',122))
X['opiniones1h']=(1920,S(na,0,t('¿TE FUNCIONÓ <b>EL CUPÓN?</b>','Dinos sí o no. Los que fallan bajan en la lista.')+sino(770,600,330)+cta('Toca Sí o No en cada cupón'),156,N,'#fff'))
X['opiniones2h']=(1920,S(na,0,t('CUPONES QUE <b>SÍ SIRVEN</b>','Con tu respuesta, la siguiente persona pierde menos tiempo buscando.')+g%'left:290px;top:745px;width:500px'+cta('Es un toque, sin cuenta'),156,N,'#fff'))
X['opiniones1']=(1080,Q(na,t('¿TE FUNCIONÓ <b>EL CUPÓN?</b>','Dinos sí o no.',38)+sino(400,470,220),112,N,'#fff'))
X['opiniones2']=(1080,Q(na,t('AYUDA AL <b>QUE SIGUE</b>','Tu «sí» o tu «no» ayuda a encontrar cupones que sirven.',38)+g%'left:330px;top:350px;width:440px',122,N,'#fff'))
if __name__=='__main__':
    from playwright.sync_api import sync_playwright
    with sync_playwright() as p:
        b=p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for k in sys.argv[1:] or list(X):
            h,c=X[k];open('t2.html','w').write(c);pg=b.new_page(viewport={'width':1080,'height':h});pg.goto('file:///home/claude/cbal/t2.html');pg.wait_for_timeout(250);pg.screenshot(path=f'o/{k}.png');pg.close()
