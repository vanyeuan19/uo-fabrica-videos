import mas,sys
from hacer import P_,pie,fondo,g,fr,Y,N,X
from mas import S,Q,t,cta
X.clear();ma=fondo('#B4185F','#C62A71')
sv=lambda d,z:f'<svg width="{z}" height="{z}" viewBox="0 0 24 24" fill="none" stroke="{N}" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" style="flex:none">{d}</svg>'
com='<path d="M12 15V4M8 7.5L12 3.5l4 4M6.5 11H5v9.5h14V11h-1.5"/>';mas_='<rect x="4" y="4" width="16" height="16" rx="4.500"/><path d="M12 8.500v7M8.500 12h7"/>';glo='<circle cx="12" cy="12" r="8.500"/><path d="M3.500 12h17M12 3.500c5 5 5 12 0 17M12 3.500c-5 5-5 12 0 17"/>'
def pasos(top,h,gap,f1,f2,z):
    L=[(sv(glo,z),'Abre ultraofertas.mx','En Safari'),(sv(com,z),'Toca Compartir','Si no lo ves, toca antes los tres puntos'),(sv(mas_,z),'Agregar a inicio','Baja un poco si no lo ves'),(f'<img src="icono.png" style="width:{z}px;height:{z}px;border-radius:24%;box-shadow:0 0 0 3px {Y}">','Ábrela desde el icono','Entra a tu cuenta y activa los avisos')]
    return ''.join(f'<div style="position:absolute;left:80px;right:80px;top:{top+i*(h+gap)}px;height:{h}px;background:#fff;color:{N};border-radius:36px;display:flex;align-items:center;gap:28px;padding:0 30px"><div style="font:400 {f1+22}px/1 An;color:#B4185F;width:44px;text-align:center">{i+1}</div>{a}<div><div style="font-size:{f1}px;font-weight:700;line-height:1.15">{b}</div><div style="font-size:{f2}px;font-weight:500;line-height:1.25">{c}</div></div></div>' for i,(a,b,c) in enumerate(L))
def tel(l,tp,w,h):
    k=w/420;c=''.join(f'<i style="position:absolute;left:{(44+(n%3)*120)*k}px;top:{(300+(n//3)*150)*k}px;width:{92*k}px;height:{92*k}px;border-radius:{24*k}px;background:#D9E0F0"></i>' for n in range(6) if n!=1)
    return f'''<div style="position:absolute;left:{l}px;top:{tp}px;width:{w}px;height:{h}px;overflow:hidden"><div style="position:absolute;inset:0 0 -80px;background:#EEF1F7;border:{12*k}px solid {N};border-bottom:0;border-radius:{64*k}px {64*k}px 0 0"></div><div style="position:absolute;left:{36*k}px;right:{36*k}px;top:{70*k}px;background:#fff;border-radius:{30*k}px;padding:{22*k}px;display:flex;gap:{18*k}px;align-items:center;color:{N}"><img src="icono.png" style="width:{70*k}px;border-radius:24%"><div style="font-size:{27*k}px;line-height:1.25;font-weight:600"><b style="font-weight:700">UltraOfertas</b><br>Bajó de precio</div></div>{c}<img src="icono.png" style="position:absolute;left:{(44+120-5)*k}px;top:{(300-5)*k}px;width:{102*k}px;border-radius:24%;box-shadow:0 0 0 {5*k}px {Y}"><div style="position:absolute;left:{130*k}px;width:{160*k}px;text-align:center;top:{406*k}px;font-size:{20*k}px;font-weight:600;color:{N}">UltraOfertas</div></div>'''
pun=lambda s,fs:f'<div style="position:absolute;{s};background:{Y};color:{N};border-radius:40px;padding:30px 34px"><div style="font:400 {fs}px/1.1 An">20 PUNTOS</div><p style="font-size:32px">una sola vez, al abrirla desde el icono con tu cuenta</p></div>'
X['icono1h']=(1920,S(ma,0,t('AVISOS EN TU <b>IPHONE</b>','Pon UltraOfertas en tu pantalla de inicio y te llegan los avisos que elijas.')+tel(80,750,470,655)+pun('left:590px;top:830px;width:410px',74)+'<div style="position:absolute;left:600px;top:1175px;width:390px;font-size:29px;font-weight:500">Son puntos de la comunidad, no dinero.</div>'+cta('Te decimos cómo en un minuto'.replace(' en un minuto',', paso a paso'))))
X['icono2h']=(1920,S(ma,0,t('ASÍ SE PONE EN TU <b>IPHONE</b>','')+pasos(620,176,20,44,31,96)+cta('Los avisos necesitan iOS 16.4 o más',42)))
X['icono1']=(1080,Q(ma,t('AVISOS EN TU <b>IPHONE</b>','Pon UltraOfertas en tu pantalla de inicio.',38)+tel(90,335,400,545)+pun('left:560px;top:380px;width:430px',70)+'<div style="position:absolute;left:575px;top:690px;width:400px;font-size:28px;font-weight:500">Son puntos de la comunidad, no dinero.</div>',118))
X['icono2']=(1080,Q(ma,t('ASÍ SE PONE <b>EN TU IPHONE</b>','',10)+pasos(225,146,16,38,28,80),86))
if __name__=='__main__':
    from playwright.sync_api import sync_playwright
    with sync_playwright() as p:
        b=p.chromium.launch(executable_path='/usr/bin/google-chrome')
        for k,(h,c) in X.items():
            open('t3.html','w').write(c);pg=b.new_page(viewport={'width':1080,'height':h});pg.goto('file:///home/claude/cbal/t3.html');pg.wait_for_timeout(250);pg.screenshot(path=f'o/{k}.png');pg.close()
