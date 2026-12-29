import mas
from hacer import P_,pie,fondo,g,fr,Y,N,X
from mas import S,Q,t,cta,ic
X.clear();ve=fondo('#0B6B4F','#0F7D5D')
D={'dona':'<circle cx="12" cy="12" r="8.500" fill="#FFC72E"/><circle cx="12" cy="12" r="3" fill="#fff"/><path d="M8 7.500l1 1M15.500 7l-.6 1.200M17 13l-1.200-.3M8.500 16.500l.8-1M14.500 17l-.4-1.200"/>','juego':'<path d="M7.500 8h9a4.500 4.500 0 0 1 4.400 3.600l.9 4.300a2.300 2.300 0 0 1-4.100 1.800L16 15.500H8l-1.700 2.200a2.300 2.300 0 0 1-4.100-1.800l.9-4.300A4.500 4.500 0 0 1 7.500 8z" fill="#FFC72E"/><path d="M8 10.500v3M6.500 12h3M15.500 11h.01M17.500 13h.01"/>','tele':'<rect x="3" y="5" width="18" height="12" rx="2.500" fill="#FFC72E"/><path d="M8.500 20.500h7M10.500 8.500v5l4-2.500z"/>','curso':'<path d="M6.500 11.500v4.500c3.500 2.500 7.500 2.500 11 0v-4.500M21.500 9.500V15"/><path d="M2.500 9.500L12 5l9.500 4.500L12 14z" fill="#FFC72E"/>','libro':'<path d="M12 6.500C9.500 5 7 4.500 4 4.500v13.500c3 0 5.500.5 8 2 2.500-1.500 5-2 8-2V4.500c-3 0-5.500.5-8 2z" fill="#FFC72E"/><path d="M12 6.500V20"/>','cumple':'<path d="M4.500 20h15v-7a2 2 0 0 0-2-2h-11a2 2 0 0 0-2 2z" fill="#FFC72E"/><path d="M4.500 15.500c2.500 2 5 2 7.500 0s5-2 7.500 0M12 11V7.500M12 4.500v.01"/>','cafe':'<path d="M4.500 9h12v6a4.500 4.500 0 0 1-4.500 4.500H9A4.500 4.500 0 0 1 4.500 15z" fill="#FFC72E"/><path d="M16.500 10.500H18a2.500 2.500 0 0 1 0 5h-1.500M8 3.500v2.500M12.500 3.500v2.500"/>','camp':'<path d="M6.500 16.500V11a5.500 5.500 0 0 1 11 0v5.500l1.500 1.500H5zM10 20.500h4" fill="#FFC72E"/>','helado':'<path d="M7 11l5 10 5-10z" fill="#FFC72E"/><path d="M6 11a6 6 0 0 1 12 0z"/>'}
def malla(top,L,h,gap,z,fs):
    w=(920-2*gap)//3
    return ''.join(f'<div style="position:absolute;left:{80+(i%3)*(w+gap)}px;top:{top+(i//3)*(h+gap)}px;width:{w}px;height:{h}px;background:#fff;color:{N};border-radius:40px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px"><svg width="{z}" height="{z}" viewBox="0 0 24 24" fill="none" stroke="{N}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{D[d]}</svg><div style="font-size:{fs}px;font-weight:700">{x}</div></div>' for i,(d,x) in enumerate(L))
A=[('cafe','Comida'),('cumple','Cumpleaños'),('tele','Películas'),('juego','Juegos'),('curso','Cursos'),('libro','Libros')]
def fila(top,items,h,z,f1,f2):
    return ''.join(f'<div style="position:absolute;left:80px;top:{top+i*(h+20)}px;width:920px;height:{h}px;background:#fff;color:{N};border-radius:38px;display:flex;align-items:center;gap:32px;padding:0 36px"><svg width="{z}" height="{z}" viewBox="0 0 24 24" fill="none" stroke="{N}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="flex:none">{D[d]}</svg><div><div style="font-size:{f1}px;font-weight:700;line-height:1.15">{a}</div><div style="font-size:{f2}px;font-weight:500;line-height:1.25">{b}</div></div></div>' for i,(d,a,b) in enumerate(items))
C=[('dona','Donas y café','Algunas marcas te los dan en tu mes'),('helado','Postres y helados','Casi siempre piden registrarte antes'),('cafe','Una bebida','Con la app de la marca')]
V=[('camp','Te avisamos','Máximo una vez al día'),('juego','Vemos si sigue gratis','Lo que ya cobra se quita'),('cumple','Compártelo tú','Si sabes de algo gratis, mándalo')]
X['gratis1h']=(1920,S(ve,0,t('COSAS <b>GRATIS</b> EN MÉXICO','Te decimos qué piden y cuándo termina.')+malla(740,A,290,22,130,36)+cta('ultraofertas.mx/gratis')))
X['gratis2h']=(1920,S(ve,0,t('¿CUMPLES <b>AÑOS?</b>','Mira qué marcas te regalan algo y qué te piden a cambio.')+fila(745,C,190,104,46,33)+cta('ultraofertas.mx/gratis')))
X['gratis3h']=(1920,S(ve,0,t('QUE NO SE <b>TE PASE</b>','Lo gratis se acaba rápido. Activa el aviso.')+fila(745,V,190,104,46,33)+cta('ultraofertas.mx/gratis')))
X['gratis1']=(1080,Q(ve,t('COSAS <b>GRATIS</b> EN MÉXICO','',10)+malla(400,A,225,18,100,32),112))
X['gratis2']=(1080,Q(ve,t('¿CUMPLES <b>AÑOS?</b>','Mira qué marcas te regalan algo.',38)+fila(365,C,155,88,42,30),124))
X['gratis3']=(1080,Q(ve,t('QUE NO SE <b>TE PASE</b>','Lo gratis se acaba rápido.',38)+fila(365,V,155,88,42,30),124))
E=[('dona','Sube tu foto','Tus donas, tu helado o tu juego'),('cafe','Di si te lo dieron','Y en qué sucursal, si no quisieron'),('cumple','Comparte algo gratis','Si sabes de uno, mándalo')]
X['gratis4h']=(1920,S(ve,0,t('¿TE LO <b>DIERON?</b>','Cuéntalo con foto. Le ahorras la vuelta a alguien más.')+fila(745,E,190,104,46,33)+cta('ultraofertas.mx/gratis')))
X['gratis4']=(1080,Q(ve,t('¿TE LO <b>DIERON?</b>','Le ahorras la vuelta a alguien más.',38)+fila(365,E,155,88,42,30),124))
if __name__=='__main__':
    from playwright.sync_api import sync_playwright
    with sync_playwright() as p:
        b=p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for k,(h,c) in X.items():
            open('t4.html','w').write(c);pg=b.new_page(viewport={'width':1080,'height':h});pg.goto('file:///home/claude/cbal/t4.html');pg.wait_for_timeout(250);pg.screenshot(path=f'o/{k}.png');pg.close()
