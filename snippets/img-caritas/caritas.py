# Caritas de Balam: dibujo propio por piezas. python3 caritas.py -> car/<codigo>.svg + hoja de muestra
import os,html
N='#1C2648';O='#0D1430';G='#E3E8F5';C='#38C6FF';A='#FFB020';W='#fff';R='#E8354A';Y='#FFC72E';P='#FF8FA3';B='#4FB4FF'
def c(x,y,r,f,e=''):return f'<circle cx="{x}" cy="{y}" r="{r}" fill="{f}"{e}/>'
def el(x,y,a,b,f,e=''):return f'<ellipse cx="{x}" cy="{y}" rx="{a}" ry="{b}" fill="{f}"{e}/>'
def p(d,f='none',s=None,w=3,e=''):return f'<path d="{d}" fill="{f}"'+(f' stroke="{s}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round"' if s else '')+e+'/>'
def base(f=N,oreja='#6B3F63',glifo=C,caidas=False):
    o=''
    if caidas:o+=el(8,27,7,11,f,' transform="rotate(28 8 27)"')+el(56,27,7,11,f,' transform="rotate(-28 56 27)"')+el(8.5,29,3.4,6.5,oreja,' transform="rotate(28 8.5 29)"')+el(55.5,29,3.4,6.5,oreja,' transform="rotate(-28 55.5 29)"')
    else:o+=c(13,15,10,f)+c(51,15,10,f)+c(13,15,5.2,oreja)+c(51,15,5.2,oreja)
    o+=f'<path d="M32 8.5c15.5 0 27 10.5 27 26 0 15-12 24.5-27 24.5S5 49.5 5 34.5c0-15.5 11.5-26 27-26z" fill="{f}"/>'
    o+=p('M32 11.5v4M26 12.8l1.5 3.7M38 12.8l-1.5 3.7M28.8 20.5L32 17.8l3.2 2.7',s=glifo,w=2.4)
    o+=p('M8.5 40.5l5 1M9.5 46l4.5-.6M55.5 40.5l-5 1M54.5 46l-4.5-.6',s=glifo,w=2.2)
    return o+el(32,47.5,14.5,9.5,G)
nariz=p('M28.3 39.5h7.4c1 0 1.4 1.2.7 1.9L33 44.6a1.5 1.5 0 0 1-2 0l-3.4-3.2c-.7-.7-.3-1.9.7-1.9z',O)
def ojo(x,px=0,py=0,r=8,pu=4.6,y=31):return c(x,y,r,A)+c(x+px,y+py,pu,O)+c(x+px+1.7,y+py-1.8,1.6,W)
def ojos(px=0,py=0,**k):return ojo(20,px,py,**k)+ojo(44,px,py,**k)
cerr=p('M13.5 33c1.8-5 11.2-5 13 0M37.5 33c1.8-5 11.2-5 13 0',s=A,w=3.8)
dorm=p('M13.5 31c1.8 4.5 11.2 4.5 13 0M37.5 31c1.8 4.5 11.2 4.5 13 0',s=A,w=3.8)
apre=p('M14 26.5l11 5-11 5M50 26.5l-11 5 11 5',s=A,w=3.8)
def cejas(t,col=C):
    d={'enojo':'M12.5 20.5l13 5.5M51.5 20.5l-13 5.5','pena':'M12.5 25l11-5M51.5 25l-11-5','alta':'M13 24.5l12-1M38 18l12.5-1.5','sube':'M14 19.5c3-2 8-2 11 0M39 19.5c3-2 8-2 11 0'}[t];return p(d,s=col,w=3.6)
sonr=p('M23.5 46.5c1.5 6.5 15.5 6.5 17 0',s=O,w=2.8)
rec=p('M27 51h10',s=O,w=2.8);malb=p('M25 53c2-5 12-5 14 0',s=O,w=2.8)
def boca(l=True):return p('M22 45.5h20c0 8.5-4.5 12.5-10 12.5s-10-4-10-12.5z','#8E1230',O,2)+(p('M26 54.5c1.5-3.2 10.5-3.2 12 0-1.5 2.4-3.6 3.3-6 3.3s-4.5-.9-6-3.3z',P) if l else '')+p('M24.5 46.3h3.8l-1.9 4zM35.7 46.3h3.8l-1.9 4z',W)
oh=el(32,51.5,4.6,5.3,'#8E1230',f' stroke="{O}" stroke-width="2"')
col=el(12.5,42,5,3.2,P,' opacity=".75"')+el(51.5,42,5,3.2,P,' opacity=".75"')
def lag(x,y,k=1):return f'<path transform="translate({x} {y}) scale({k})" d="M0 0c4 5 4.6 7 4.6 8.7a4.6 4.6 0 0 1-9.2 0C-4.6 7-4 5 0 0z" fill="{B}" stroke="{W}" stroke-width="1.2"/>'
def cor(x,y,k=1,f=R,s=''):return f'<path transform="translate({x} {y}) scale({k})" d="M0 9C-5 5-9.5 1.5-9.5-3.2-9.5-6.5-7-8.5-4.6-8.5-2.5-8.5-.9-7.3 0-5.5.9-7.3 2.5-8.5 4.6-8.5 7-8.5 9.5-6.5 9.5-3.2 9.5 1.5 5 5 0 9z" fill="{f}"{s}/>'
def pata(x,y,r=9,rot=0):return f'<g transform="translate({x} {y}) rotate({rot})">'+c(0,0,r,'#2C3A6B',f' stroke="{W}" stroke-width="2"')+p(f'M{-r*.35:.1f} {-r*.85:.1f}v{r*.55:.1f}M{r*.35:.1f} {-r*.85:.1f}v{r*.55:.1f}',s=C,w=2)+'</g>'
def pulg(rot=0,x=51,y=50):return f'<g transform="translate({x} {y}) rotate({rot})">'+f'<path d="M-9.5-1.5h4.5l3.8-9.5c.4-1.200 1.5-1.700 2.700-1.500 2 .4 3 2.200 2.600 4.200l-1 4.800h5.400c2.400 0 3.700 1.800 3.200 4l-1.700 7.300c-.4 1.900-1.800 3-3.700 3H-9.500z" fill="#2C3A6B" stroke="{W}" stroke-width="2" stroke-linejoin="round"/>'+p('M-5-1v11',s=C,w=2.2)+'</g>'
def txt(x,y,t,s,f,e=''):return f'<text x="{x}" y="{y}" font-family="Arial,Helvetica,sans-serif" font-weight="900" font-size="{s}" fill="{f}" text-anchor="middle"{e}>{t}</text>'
B0=base()
X={}
def k(cod,nom,uni,*z):X[cod]=(nom,uni,''.join(z))
gui=p('M37.5 32.5c3-4 10-4 13 0',s=A,w=3.8)
k('feliz','Feliz','😊',B0,cerr,col,nariz,sonr)
k('sonrisa','Sonrisa','😀',B0,ojos(),nariz,boca())
k('risa','Risa','😂',B0,apre,nariz,boca(),lag(8,33,.95),lag(56,33,.95))
k('guino','Guiño','😉',B0,ojo(20),gui,nariz,boca())
k('amor','Me encanta','😍',B0,cor(20,31,1.02),cor(44,31,1.02),nariz,boca())
k('beso','Beso','😘',B0,ojo(20),gui,nariz,p('M30 47.5c5 .5 5 3.5 1 4 4.5.5 4 4-1 4.2',s=O,w=2.6),cor(52,50,.95,R,f' stroke="{W}" stroke-width="1.8"'))
k('lengua','Qué rico','😋',B0,cerr,nariz,sonr,p('M32 51.5h7.5v4a3.75 3.75 0 0 1-7.5 0z',P,'#D9486A',1.6),col)
k('ojos','Atento','👀',B0,ojos(3.2,1,r=9,pu=5),cejas('sube'),nariz,rec)
k('sorpresa','Sorpresa','😮',B0,ojos(r=9.5,pu=3.4),nariz,oh)
k('boom','No lo puedo creer','🤯',B0,p('M32-1l4 6.500 7-5.500-.5 8 9-.5-6 8.500H18.500l-6-8.500 9 .5-.5-8 7 5.500z','#FF7A1A',Y,2.4),ojos(r=9,pu=3),nariz,oh)
k('pensando','Pensando','🤔',B0,ojos(2,-2.6),cejas('alta'),nariz,p('M27 51.5c3-1.8 7-1.8 10 .5',s=O,w=2.8),pata(16,55,8.5,30))
k('duda','Tengo una duda','❓',B0,ojos(0,-2),cejas('pena'),nariz,rec,c(52,12,11,Y),txt(52,18.5,'?',19,N))
k('triste','Triste','😢',base(caidas=True),ojos(0,1.5),cejas('pena'),nariz,malb,lag(14,38,.95))
k('llorando','Llorando','😭',base(caidas=True),p('M14 34h11v24.5c-5-1.5-8.5-4-11-7.5zM39 34h11v17c-2.5 3.5-6 6-11 7.5z',B),dorm,cejas('pena'),nariz,p('M25 54.5c0-9 14-9 14 0z','#8E1230',O,2))
k('enojado','Enojado','😡',base('#A8213A','#5F1022','#FFB3A8'),ojos(0,1),cejas('enojo','#FFD2CB'),nariz,malb)
k('grrr','Grrr','😤',B0,ojos(0,1),cejas('enojo'),nariz,p('M21.5 47.5h21v5.5a3 3 0 0 1-3 3h-15a3 3 0 0 1-3-3z',W,O,2.2),p('M27 48v7.5M32 48v7.5M37 48v7.5M22 51.8h20',s=O,w=1.7))
Z=lambda x,y,t,s:txt(x,y,t,s,'#2F7BEA',f' stroke="{W}" stroke-width="3.5" paint-order="stroke"')
k('sueno','Con sueño','😴',B0,dorm,nariz,el(32,52,3.4,3,'#8E1230'),Z(49,20,'Z',23),Z(60,9.5,'z',15))
k('frio','Qué frío','🥶',base('#5AA9E6','#3C7FB8',W),ojos(pu=3.4),cejas('pena',W),nariz,p('M23 51l3-3 3 3 3-3 3 3 3-3 3 3',s=O,w=2.6),p('M11 57l3-10 3 10zM47 57l3-10 3 10z',W))
k('calor','Qué calor','🥵',base('#D9603F','#8E2F1D','#FFE0A8'),ojos(0,-2),cejas('pena','#FFE0A8'),nariz,p('M24 47.5h16',s=O,w=2.8),p('M28 48h8.5v8a4.25 4.25 0 0 1-8.5 0z',P,'#C23A5A',1.6),lag(52,8,1.15))
k('nervioso','Uy','😅',B0,cerr,nariz,boca(),lag(51,6,1.3))
k('pena','Qué pena','🙈',B0,col,nariz,p('M26 50.5c3 2.5 9 2.5 12 0',s=O,w=2.8),p('M7 63c0-14 5-22 12-30M57 63c0-14-5-22-12-30',s=W,w=13),p('M7 63c0-14 5-22 12-30M57 63c0-14-5-22-12-30',s='#2C3A6B',w=9.500),pata(20,31,11.5,15),pata(44,31,11.5,-15))
k('mareado','Mareado','😵',B0,p('M14.5 25.5l11 11M25.5 25.5l-11 11M38.5 25.5l11 11M49.5 25.5l-11 11',s=A,w=4),nariz,p('M23 51c2-3 4.500-3 6 0s4 3 6 0 4-3 6 0',s=O,w=2.6))
k('callado','No digo nada','🤐',B0,ojos(),nariz,p('M22 50.5h20',s='#8791AB',w=4.6),p('M25 48.5v4M29.7 48.5v4M34.3 48.5v4M39 48.5v4',s=O,w=1.6),p('M42 50.5l4 5.500',s=Y,w=3.4))
k('lentes','Con todo','😎',B0,p('M6 25.5h52l-1.5 5C55 37.5 51 40 45.5 40c-6 0-10-3-10.5-9.5h-6C28.5 37 24.5 40 18.5 40 13 40 9 37.5 7.5 30.5z','#0A0F22',W,1.8),p('M13 29.5l5 6M39.5 29.5l5 6',s='#7C8BB8',w=2.4),nariz,p('M25 50.5c4 3 10 2.5 14-1.5',s=O,w=2.8))
k('listo','Hice la cuenta','🤓',B0,ojos(r=7),c(20,31,10,'none',f' stroke="{W}" stroke-width="3"'),c(44,31,10,'none',f' stroke="{W}" stroke-width="3"'),p('M30 30h4',s=W,w=3),nariz,sonr,p('M29 50.5h6v4.5h-6z',W,O,1.4))
k('dinero','Cuánto ahorro','🤑',B0,c(20,31,9,'#1FAE6B'),c(44,31,9,'#1FAE6B'),txt(20,37,'$',17,W),txt(44,37,'$',17,W),nariz,boca())
k('fuego','Está que arde','🔥',p('M32-2c4 7 10 6 13 11 5-1 6-5 6-5 8 8 13 19 13 31 0 16-13 28-32 28S0 51 0 35C0 25 5 13 12 6c0 4 2 7 5 7C18 6 27 5 32-2z','#FF6A1A'),p('M32 6c3 6 9 7 12 12 4 0 6-2 7-4 5 6 8 14 8 22 0 14-11 24-27 24S5 50 5 36c0-7 2-14 7-20 1 4 3 5 6 5C19 13 28 13 32 6z',Y),'<g transform="translate(9 17) scale(.72)">',B0,ojos(),nariz,boca(),'</g>')
k('fiesta','Fiesta','🥳',B0,p('M32-1l11 17.500H21z','#C62FA8',W,1.8),p('M27.5 8.5l9 5.5',s=Y,w=2.8),c(32,.5,3.4,Y),cerr,nariz,boca(),c(7,3,2.8,R),c(57,4,2.8,'#1FAE6B'),p('M1 24l4.500 2M63 25l-4.500 1',s='#C62FA8',w=3.200))
k('bien','Bien','👍',B0,ojos(),nariz,sonr,pulg(0,50,51))
k('mal','No me gustó','👎',B0,ojos(0,1),cejas('pena'),nariz,malb,'<g transform="translate(50 50) scale(1 -1)">',pulg(0,0,0),'</g>')
k('aplauso','Aplauso','👏',B0,cerr,nariz,p('M26 47.5c2 3 10 3 12 0',s=O,w=2.8),pata(25,56,8,28),pata(39,56,8,-28),p('M10 52l-5-2.5M12 58l-6 1M54 52l5-2.5M52 58l6 1',s='#F2A900',w=3.2))
k('gracias','Gracias','🙏',B0,cerr,col,nariz,p('M26.5 46.8c2 2 9 2 11 0',s=O,w=2.6),p('M31 63V53c0-2.500-1-4.500-2.500-3.500S24 56 24 58v5zM33 63V53c0-2.500 1-4.500 2.500-3.500S40 56 40 58v5z','#2C3A6B',W,1.8))
k('fuerza','Fuerza','💪',B0,p('M5.8 27C12 18.500 52 18.500 58.200 27l-.6-7C50 12 14 12 6.400 20z',R),p('M56 21l9-6-2 7 3 5-10-2z',R,W,1.6),ojos(0,1.500),p('M13 24.500l12 4.500M51 24.500l-12 4.500',s=C,w=3.400),nariz,p('M24 47.500c3 5 13 5 16 0',s=O,w=2.8))
k('corazon','Con cariño','❤️',B0,cerr,col,nariz,p('M26 46.5c2 2 10 2 12 0',s=O,w=2.6),cor(32,55,1.05,R,f' stroke="{W}" stroke-width="2"'),pata(17,57,6.5,40),pata(47,57,6.5,-40))
k('regalo','Regalo','🎁',B0,ojos(),nariz,sonr,p('M38 47h23v15H38z',R,W,1.8),p('M49.5 47v15M38 52h23',s=Y,w=3.2),p('M49.5 46.5c-3-6-8-5-6.500-1.500 1 1.800 4 1.700 6.500 1.500 2.500.2 5.500.3 6.500-1.500 1.500-3.500-3.500-4.500-6.500 1.500z','none',Y,2.8))
k('paquete','Ya llegó','📦',B0,ojos(),nariz,boca(),p('M37 45h25v17.5H37z','#D59A55',W,1.8),p('M37 50.5h25','none','#A86F2F',2),p('M46.5 45h6v8h-6z','#F4DDB6'))
k('carrito','Al carrito','🛒',B0,cerr,nariz,sonr,p('M33.5 42.5h4.500l3.500 12.500h16.500l3.500-9.500H39',W,W,6),p('M33.5 42.5h4.500l3.500 12.500h16.500l3.500-9.500H39',Y,'#D07A00',2.6),c(44,60.3,2.7,O),c(56,60.3,2.7,O))
pal=lambda x,y,r:c(x,y,r,'#FFF1C4',' stroke="#E3B341" stroke-width="1.5"')
k('palomitas','Viendo el chisme','🍿',B0,ojos(3,1.5),nariz,p('M27 50.5c3 1.5 7 1.5 10 0',s=O,w=2.6),p('M38 46h24l-3 17.5H41z',W,W,2.4),p('M42.5 46h4.500l1 17.500h-4zM53 46h4.500l-2.500 17.500h-3.500z',R),pal(41.5,44,4.5),pal(50,41.5,5),pal(58.5,44,4.5))
k('lupa','Buscando','🔎',B0,ojo(20,1,1),nariz,sonr,p('M53 42l8 11',s='#8A5A22',w=6),c(45,31,13,'#DDF3FF',f' stroke="{Y}" stroke-width="4"'),c(45,31,9,A),c(45,31,5.2,O),c(47,28.8,1.9,W))
k('cafe','Con café','☕',B0,dorm,nariz,sonr,p('M38 47.5h17v9a6 6 0 0 1-6 6h-5a6 6 0 0 1-6-6z',W,'#A9B4CF',1.8),p('M55.5 50.5h2a3.5 3.5 0 0 1 0 7h-2.3',s='#A9B4CF',w=2.6),p('M38.9 49.3h15.3','none','#7A4524',3),p('M43 43c-2-2.500 2-3.500 0-6.500M50 43c-2-2.500 2-3.500 0-6.500',s=W,w=2.6))
k('navidad','Navidad','🎅',B0,ojos(),nariz,boca(),p('M9 17C12 5 24-1 36 .8 50 3 57 10 60 23l-6-1C52 15 47 12.5 42 12.500L55 17.500z',R),p('M9 17c12-5.500 34-5.500 46 0',s=W,w=6.5),c(59,24,5.2,W,' stroke="#C9D2E6" stroke-width="1.2"'))
k('rey','Rey de las ofertas','👑',B0,p('M15 16L12 0l11 7.5L32-1.5 41 7.500 52 0l-3 16z',Y,'#C98A00',2),c(32,10,2.6,R),c(22.5,11.5,2,'#1FAE6B'),c(41.5,11.5,2,'#1FAE6B'),ojos(),nariz,sonr)
import re
def svg(x):
    x=re.sub(r'(\.\d*?[1-9])0+(?=\D)',r'\1',x)
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -3 68 68">'+x+'</svg>'
if __name__=='__main__':
    os.makedirs('car',exist_ok=True)
    for q,(n,u,x) in X.items():open(f'car/{q}.svg','w').write(svg(x))
    f=lambda q,s:f'<img src="car/{q}.svg" width={s} height={s}>'
    open('hoja.html','w').write('<meta charset=utf8><body style="margin:0;width:1160px;padding:40px;background:#F4F5F9;font:600 17px -apple-system,Segoe UI,Arial;color:#12234A"><h1 style="margin:0 0 6px;font-size:34px">Caritas de Balam</h1><p style="margin:0 0 24px;color:#5C6883;font-weight:400">'+str(len(X))+' dibujos nuestros. Abajo, al tamaño en que se ven dentro de un comentario.</p><div style="display:grid;grid-template-columns:repeat(7,1fr);gap:14px">'+''.join(f'<div style="background:#fff;border-radius:20px;padding:16px 6px 12px;text-align:center">{f(q,96)}<div style="font-size:15px;margin-top:8px;line-height:1.2">{html.escape(v[0])}</div></div>' for q,v in X.items())+'</div><div style="margin-top:22px;background:#fff;border-radius:20px;padding:18px;display:flex;flex-wrap:wrap;gap:10px">'+''.join(f(q,28) for q in X)+'</div></body>')
    print(len(X),sum(os.path.getsize(f'car/{q}.svg') for q in X))
