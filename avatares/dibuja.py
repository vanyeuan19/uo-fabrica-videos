"""Avatares propios de UltraOfertas (30 dic 2026). Dibujos originales por código: animales y objetos de México con motivos de papel picado y puntos.
Uso: python3 avatares/dibuja.py <carpeta>   -> <clave>.svg, <clave>.webp (400) y <clave>-p.webp (96), hoja.jpg"""
import sys,os,math,glob
I,Y,R,G,Z,N,K,P,T,M,L,W='#12234A','#FFC72E','#F23D5B','#14A67B','#2A56C6','#FF8A1F','#FFF1D2','#FF6FA5','#22BFC4','#7446DB','#A9D53A','#FFFFFF'
_u=[0]
def uid():_u[0]+=1;return f'u{_u[0]}'
def rgb(c):c=c.lstrip('#');return [int(c[i:i+2],16) for i in(0,2,4)]
def mez(a,b,t):return '#'+''.join('%02X'%round(x+(y-x)*t) for x,y in zip(rgb(a),rgb(b)))
osc=lambda c,t=.25:mez(c,'#0A1433',t)
cla=lambda c,t=.3:mez(c,'#FFFFFF',t)
p=lambda d,f,ex='':f'<path d="{d}" fill="{f}" {ex}/>'
s=lambda d,c,w,ex='':f'<path d="{d}" fill="none" stroke="{c}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round" {ex}/>'
c=lambda x,y,r,f,ex='':f'<circle cx="{x}" cy="{y}" r="{r}" fill="{f}" {ex}/>'
e=lambda x,y,a,b,f,ex='':f'<ellipse cx="{x}" cy="{y}" rx="{a}" ry="{b}" fill="{f}" {ex}/>'
g=lambda h,t:f'<g transform="{t}">{h}</g>'
def mm(h):return h+g(h,'translate(512 0) scale(-1 1)')           # simetria
def forma(d,f,sombra=.13,alto=True):
    """silueta con volumen: luz arriba y la mitad derecha un poco mas oscura"""
    k=uid();return f'<clipPath id="{k}"><path d="{d}"/></clipPath><linearGradient id="{k}g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{cla(f,.16)}"/><stop offset=".55" stop-color="{f}"/><stop offset="1" stop-color="{osc(f,.16)}"/></linearGradient><path d="{d}" fill="url(#{k}g)"/><g clip-path="url(#{k})"><rect x="256" width="256" height="512" fill="{I}" opacity="{sombra}"/></g>'
def dentro(d,h):
    k=uid();return f'<clipPath id="{k}"><path d="{d}"/></clipPath><g clip-path="url(#{k})">{h}</g>'
def gota(x,y,l,w,a,f):return f'<path transform="translate({x} {y}) rotate({a})" d="M0 {-l/2} C{w*.7} {-l*.1} {w*.6} {l*.5} 0 {l/2} C{-w*.6} {l*.5} {-w*.7} {-l*.1} 0 {-l/2}Z" fill="{f}"/>'
def puntos(L,r,f):return ''.join(c(x,y,r if not isinstance(r,(list,tuple)) else r[i],f) for i,(x,y) in enumerate(L))
def arcp(x,y,r,a,b,n):return [(round(x+r*math.cos(math.radians(a+(b-a)*i/(n-1))),1),round(y+r*math.sin(math.radians(a+(b-a)*i/(n-1))),1)) for i in range(n)]
def ojo(x,y,r,iris,lid=0,ang=0,col=I,pup='r',ln=1,bajo=0):
    k=uid();py=0;h=f'<clipPath id="{k}"><circle cx="{x}" cy="{y}" r="{r}"/></clipPath><radialGradient id="{k}i" cx=".5" cy=".72" r=".75"><stop offset="0" stop-color="{cla(iris,.5)}"/><stop offset=".6" stop-color="{iris}"/><stop offset="1" stop-color="{osc(iris,.35)}"/></radialGradient>'
    h+=c(x,y,r*1.14,I)+c(x,y,r,f'url(#{k}i)')+(c(x,y,r*.56,'#0A1230') if pup=='r' else e(x,y,r*.24,r*.72,'#0A1230') if pup=='v' else e(x,y,r*.7,r*.28,'#0A1230'))
    h+=c(x-r*.3,y-r*.3,r*.24,W)+c(x+r*.3,y+r*.32,r*.11,W,'opacity=".85"')
    if lid:
        yy=y-r+2*r*lid;h+=f'<g clip-path="url(#{k})"><g transform="rotate({ang} {x} {yy})"><rect x="{x-2*r}" y="{yy-3*r}" width="{4*r}" height="{3*r}" fill="{col}"/><rect x="{x-2*r}" y="{yy-r*.09}" width="{4*r}" height="{r*.18}" fill="{I}"/></g></g>'
    if bajo:h+=f'<g clip-path="url(#{k})"><ellipse cx="{x}" cy="{y+r*(2.25-bajo)}" rx="{r*1.7}" ry="{r*1.25}" fill="{col}"/></g>'
    return h
def ojos(dx,y,r,iris,lid=0,ang=0,col=I,pup='r',cx=256,bajo=0):return ojo(cx-dx,y,r,iris,lid,ang,col,pup,1,bajo)+ojo(cx+dx,y,r,iris,lid,-ang,col,pup,1,bajo)
def guino(x,y,r,w=9,arr=1):return s(f'M{x-r} {y+(6 if arr else -6)} Q{x} {y-(r*.9 if arr else -r*.9)} {x+r} {y+(6 if arr else -6)}',I,w)
# ---------- fondos ----------
def fondo(a,tipo,b=None):
    b=b or mez(a,W,.16);h=f'<rect width="512" height="512" fill="{a}"/>'
    if tipo=='rayos':
        for i in range(14):
            q=math.radians(i*360/14);w=math.radians(360/28);h+=p(f'M256 270 L{256+480*math.cos(q):.0f} {270+480*math.sin(q):.0f} L{256+480*math.cos(q+w):.0f} {270+480*math.sin(q+w):.0f}Z',b)
    if tipo=='aros':
        for r in(330,270,210):h+=f'<circle cx="256" cy="250" r="{r}" fill="none" stroke="{b}" stroke-width="22"/>'
    if tipo=='greca':
        q='M0 0h48v48H16V16h16v16'
        for y in range(-10,520,84):
            for x in range(-10+(42 if (y//84)%2 else 0),540,84):h+=f'<path transform="translate({x} {y})" d="{q}" fill="none" stroke="{b}" stroke-width="10"/>'
    if tipo=='picado':
        for j,y in enumerate((40,150,260,370,480)):
            for i in range(-1,6):
                x=i*102+(51 if j%2 else 0);h+=p(f'M{x+51} {y-34} L{x+84} {y} L{x+51} {y+34} L{x+18} {y}Z',b)+c(x+102,y,8,b)
    if tipo=='ondas':
        for y in range(20,540,58):h+=s('M-20 %d '%y+' '.join(f'q32 -34 64 0 t64 0' for _ in range(5)),b,13)
    if tipo=='hojas':
        for i in range(12):
            h+=g(p('M0 -120 C46 -200 40 -290 0 -340 C-40 -290 -46 -200 0 -120Z',b),f'translate(256 270) rotate({i*30})')
    k=uid();return h+f'<radialGradient id="{k}" cx=".5" cy=".45" r=".72"><stop offset=".55" stop-color="{I}" stop-opacity="0"/><stop offset="1" stop-color="{I}" stop-opacity=".28"/></radialGradient><rect width="512" height="512" fill="url(#{k})"/>'
cuerpo=lambda f,w=120,y=400:forma(f'M{256-w} 540 C{256-w} {y+20} {256-w*.5} {y-10} 256 {y-10} C{256+w*.5} {y-10} {256+w} {y+20} {256+w} 540Z',f)
def collar(y,w,cols,r=11):
    L=[(256+w*math.cos(math.radians(a)),y+w*.42*math.sin(math.radians(a))) for a in range(18,163,18)];return ''.join(c(round(x),round(q),r,cols[i%len(cols)]) for i,(x,q) in enumerate(L))
A={}
def av(clave,nombre):
    def d(f):A[clave]=(nombre,f);return f
    return d
# ---------- animales ----------
@av('ajolote','Ajolote')
def _():
    h=fondo(I,'ondas','#1C3468');ca='M256 128 C360 128 420 190 420 268 C420 350 350 398 256 398 C162 398 92 350 92 268 C92 190 152 128 256 128Z'
    br=lambda a,y,l,f:g(p(f'M0 -22 C{-l*.5} -46 {-l} -34 {-l-18} -6 C{-l*.9} 4 {-l*.5} 22 0 22Z',f)+s(f'M-8 0 Q{-l*.5} -12 {-l+6} -8',cla(f,.45),6)+puntos([(-l*q,-24+q*6) for q in(.3,.52,.74)],6,Y),f'translate(120 {y}) rotate({a})')
    h+=cuerpo(P,104)+mm(br(38,190,112,R)+br(4,246,124,M)+br(-30,304,104,R))+forma(ca,P)
    h+=dentro(ca,e(256,420,150,86,cla(P,.45))+mm(puntos([(150,190),(176,164),(206,148)],[8,7,6],K)))
    h+=gota(256,168,46,26,180,R)+puntos([(228,180),(284,180)],7,Y)+ojos(98,268,33,Y,.12,0,P)
    return h+s('M196 324 Q256 368 316 324',I,10)+puntos([(240,300),(272,300)],4.5,I)+mm(e(128,322,20,12,R,'opacity=".55"'))
@av('xolo','Xolo')
def _():
    h=fondo(N,'rayos');q='#33405F';ca='M256 118 C318 118 350 152 356 214 C360 262 330 300 318 344 C308 392 284 420 256 420 C228 420 204 392 194 344 C182 300 152 262 156 214 C162 152 194 118 256 118Z'
    h+=cuerpo(q,112,410)+collar(424,104,[Y,R,T])
    h+=mm(forma('M178 168 C128 150 96 82 104 26 C158 46 214 92 222 146Z',q,0)+p('M172 142 C142 122 124 86 124 62 C156 80 188 106 198 134Z',P))+forma(ca,q)
    h+=p('M256 210 C282 236 300 300 296 352 C292 392 276 408 256 408 C236 408 220 392 216 352 C212 300 230 236 256 210Z',cla(q,.2))
    h+=gota(256,164,58,24,180,Y)+mm(gota(226,170,40,16,160,T)+puntos([(196,186),(182,206)],6,R))+ojos(52,250,25,Y,.3,14,q)
    return h+p('M222 350 C222 332 290 332 290 350 C290 372 270 382 256 382 C242 382 222 372 222 350Z','#0A1230')+e(244,348,9,5,W,'opacity=".6"')+s('M256 382 V396 M226 398 Q241 408 256 396 Q271 408 286 398','#0A1230',7)
@av('colibri','Colibrí')
def _():
    h=fondo(P,'hojas');cu='M150 540 C140 440 150 380 176 330 L330 330 C356 392 366 440 362 540Z';ca='M250 104 C330 104 376 160 372 228 C368 298 318 344 250 344 C180 344 136 296 136 226 C136 156 182 104 250 104Z'
    h+=p('M150 238 C100 250 50 272 -10 312 C50 292 110 284 166 276Z',I)+forma(cu,G)
    for i,(y,w) in enumerate(((368,86),(410,98),(452,104),(494,106))):h+=''.join(p(f'M{256-w+j*(2*w/5)} {y} q{w/5} 44 {2*w/5} 0Z',[T,L,Y,T][i]) for j in range(5))
    h+=forma(ca,G)+dentro(ca,p('M120 262 C190 246 300 260 390 210 L400 380 H110Z',R)+''.join(p(f'M{150+i*44} {286+(i%2)*4} q22 34 44 0Z',cla(R,.28)) for i in range(5))+p('M160 90 H380 V160 C310 132 230 134 150 176Z',M))
    h+=puntos([(220,132),(250,122),(282,122),(314,130)],[7,8,8,7],Y)+c(214,218,44,K)+ojo(212,218,31,N,.16,-8,G)
    return h+s('M262 188 C300 178 330 182 352 200',Y,9)+puntos([(290,214),(316,218),(340,228)],6,Y)
@av('buho','Búho')
def _():
    h=fondo(M,'aros');q='#8A5A34';ca='M108 108 C158 112 200 128 256 128 C312 128 354 112 404 108 C412 170 420 220 416 270 C410 360 344 412 256 412 C168 412 102 360 96 270 C92 220 100 170 108 108Z'
    h+=cuerpo(osc(q,.2),130)+forma(ca,q)+dentro(ca,p('M256 120 L330 190 L256 300 L182 190Z',Y)+p('M256 150 L300 192 L256 256 L212 192Z',R)+mm(''.join(p(f'M{104+i*34} {352+i*10} q17 34 34 0Z',cla(q,.35)) for i in range(5))))
    h+=mm(c(178,236,78,K)+''.join(gota(*pt,26,13,a+90,N) for pt,a in zip(arcp(178,236,62,100,260,6),range(100,261,32))))+ojos(78,236,42,Y,.2,10,q)
    return h+p('M256 262 L282 296 L256 346 L230 296Z',N)+p('M256 262 L282 296 L256 346Z',osc(N,.2))+mm(puntos([(132,140),(154,152),(178,160)],7,T))
@av('lobo','Lobo mexicano')
def _():
    h=fondo(T,'picado');q='#7C8AA6';ca='M256 132 C300 132 334 146 356 186 C372 222 408 262 424 306 C382 316 354 330 326 366 C304 398 284 418 256 418 C228 418 208 398 186 366 C158 330 130 316 88 306 C104 262 140 222 156 186 C178 146 212 132 256 132Z'
    h+=cuerpo(osc(q,.2),132)+mm(forma('M158 214 C130 160 122 96 134 44 C182 70 222 108 238 150Z',q,0)+p('M172 176 C152 142 148 106 152 80 C182 98 204 122 212 146Z',P))+forma(ca,q)
    h+=dentro(ca,mm(p('M256 420 C214 404 190 356 178 318 C146 316 116 312 80 312 L90 430Z',K)+p('M100 292 C140 280 170 284 190 300 C170 312 130 312 92 312Z',W)))
    h+=p('M256 236 C284 262 300 312 292 350 C286 380 226 380 220 350 C212 312 228 262 256 236Z',K)+gota(256,180,64,28,180,I)+mm(gota(224,184,44,16,158,Y)+puntos([(196,196),(178,214)],6.5,R)+gota(160,248,34,14,60,T))
    h+=ojos(58,260,25,Y,.34,18,q)
    return h+p('M222 330 C222 314 290 314 290 330 C290 350 270 360 256 360 C242 360 222 350 222 330Z',I)+e(244,328,9,5,W,'opacity=".6"')+s('M256 360 V376 M222 376 Q240 390 256 376 Q272 390 290 376',I,8)
@av('conejo','Conejo')
def _():
    h=fondo(Z,'greca','#3563D4');q='#F4EEE4';ca='M256 178 C336 178 384 228 384 296 C384 368 326 414 256 414 C186 414 128 368 128 296 C128 228 176 178 256 178Z'
    h+=cuerpo('#DCD3C4',110)+mm(g(forma('M0 0 C-44 -40 -50 -140 -8 -196 C44 -160 52 -50 40 4Z',q,0)+p('M4 -18 C-20 -56 -22 -124 -4 -160 C22 -126 28 -60 20 -12Z',P)+puntos([(1,-128),(3,-102),(6,-76),(8,-50)],6,K),'translate(196 206) rotate(-9)'))+forma(ca,q,.08)
    h+=gota(256,226,54,26,180,M)+mm(gota(222,232,38,16,150,T)+puntos([(192,238),(174,254)],6,N)+e(166,340,24,16,P,'opacity=".7"'))+ojos(64,296,30,M,.1,-6,q)
    return h+p('M236 330 H276 C276 346 264 354 256 354 C248 354 236 346 236 330Z',R)+s('M256 354 V366 M224 364 Q240 384 256 366 Q272 384 288 364',I,8)+mm(s('M150 356 L98 346 M150 370 L104 378',W,5,'opacity=".9"'))+p('M242 378 H270 V396 Q256 402 242 396Z',W)+s('M256 378 V398',I,3)
@av('tortuga','Tortuga marina')
def _():
    h=fondo('#2AA9C9','ondas');co='M256 60 C390 60 470 170 470 320 C470 440 400 520 256 520 C112 520 42 440 42 320 C42 170 122 60 256 60Z';ca='M256 196 C326 196 364 240 364 300 C364 370 316 412 256 412 C196 412 148 370 148 300 C148 240 186 196 256 196Z'
    h+=forma(co,'#174F3C')+dentro(co,''.join(p(d,f) for d,f in (('M256 66 L320 100 L306 170 H206 L192 100Z','#C98B2E'),('M176 104 L190 176 L130 230 L72 206 L104 140Z','#7FA83B'),('M336 104 L322 176 L382 230 L440 206 L408 140Z','#7FA83B'),('M62 226 L122 250 L130 330 L44 350Z','#C98B2E'),('M450 226 L390 250 L382 330 L468 350Z','#C98B2E'),('M44 372 L132 350 L152 420 L80 470Z','#7FA83B'),('M468 372 L380 350 L360 420 L432 470Z','#7FA83B'))))
    h+=cuerpo('#2FA36B',70,420)+forma(ca,'#3DBB7B')+dentro(ca,mm(puntos([(176,250),(196,228),(222,214)],[9,8,7],K)+puntos([(172,350),(190,372),(214,388)],[9,8,7],Y)))
    h+=p('M256 208 L278 232 L256 262 L234 232Z',Y)+ojos(56,292,29,N,.36,-10,'#3DBB7B')
    return h+s('M206 350 Q256 384 306 350',I,9)+puntos([(244,322),(268,322)],4.5,I)
@av('aguila','Águila')
def _():
    h=fondo(R,'rayos');q='#6B3F22';ca='M250 92 C342 92 396 150 396 232 C396 300 376 350 384 430 L300 408 L256 440 L206 404 L140 424 C152 360 126 316 126 240 C126 150 170 92 250 92Z'
    h+=cuerpo(osc(q,.25),150,410)+p('M330 110 L430 96 L384 142 L456 158 L392 184 L450 224 L380 226Z',osc(q,.1))+forma(ca,q)+dentro(ca,p('M126 200 C180 150 300 130 400 176 L400 80 H120Z',K)+''.join(gota(x,y,44,22,a,f) for x,y,a,f in ((336,250,-14,Y),(352,306,-6,N),(338,360,-4,Y),(296,316,4,T),(300,376,0,N),(248,372,6,Y),(206,352,10,T))))
    h+=p('M196 236 C148 216 82 226 60 292 C58 316 70 330 80 336 C84 300 110 292 160 304 C200 312 224 290 226 262Z',Y)+p('M80 336 C84 300 110 292 160 304 C196 311 216 296 224 276 C180 288 100 262 60 292 C58 316 70 330 80 336Z',osc(Y,.18))+s('M136 254 q12 -8 24 -2',I,7)
    return h+ojo(246,214,30,Y,.36,20,K)+s('M196 180 L292 196',I,13)+puntos([(230,124),(262,116),(296,118),(328,130)],7,R)
@av('venado','Venado')
def _():
    h=fondo(G,'hojas');q='#B9692F';ca='M256 158 C306 158 338 190 340 236 C342 280 318 312 308 350 C300 392 282 418 256 418 C230 418 212 392 204 350 C194 312 170 280 172 236 C174 190 206 158 256 158Z'
    h+=cuerpo(osc(q,.2),112,410)+mm(s('M216 172 C196 130 142 122 128 66 M176 130 C162 116 130 122 104 110 M150 104 C156 82 170 66 172 40',K,17)+s('M216 172 C196 130 142 122 128 66',Y,5,'stroke-dasharray="1 17"')+forma('M184 220 C142 224 98 206 80 172 C126 158 176 170 200 196Z',q,0)+p('M172 206 C144 206 120 196 108 182 C136 176 164 184 182 196Z',P))+forma(ca,q)
    h+=p('M256 272 C282 290 292 330 288 362 C284 396 272 408 256 408 C240 408 228 396 224 362 C220 330 230 290 256 272Z',K)+gota(256,208,56,26,180,R)+mm(gota(228,212,38,15,156,Y)+puntos([(204,216),(192,232),(188,250)],5.5,K))
    h+=ojos(56,268,25,'#7A4A1E',.12,-8,q)
    return h+p('M228 362 C228 348 284 348 284 362 C284 380 268 388 256 388 C244 388 228 380 228 362Z',I)+e(247,360,8,4,W,'opacity=".6"')+s('M240 400 Q256 408 272 400',I,6)
@av('monarca','Mariposa monarca')
def _():
    h=fondo(I,'picado','#1D3569');al='M250 236 C200 110 110 60 44 78 C30 160 70 250 150 270 C100 290 84 350 110 430 C190 430 240 360 250 290Z'
    h+=mm(forma(al,'#0A1230',0)+p('M232 226 C200 150 150 112 108 100 C120 150 160 206 232 238Z',N)+p('M92 104 C66 100 60 104 62 128 C74 180 110 230 160 248 C196 252 214 250 226 248 C150 206 112 160 92 104Z',mez(N,Y,.45))+p('M232 292 C196 290 150 300 132 330 C156 340 200 336 236 304Z',N)+p('M128 346 C116 372 116 398 124 414 C170 406 210 366 230 326 C196 350 160 356 128 346Z',Y)+puntos([(56,150),(66,184),(84,214),(108,240)],7,W)+puntos([(98,356),(98,382),(104,406)],7,W)+puntos([(76,88),(100,84)],6,W))
    ca='M256 150 C300 150 326 180 326 220 C326 262 296 288 256 288 C216 288 186 262 186 220 C186 180 216 150 256 150Z'
    h+=forma('M226 262 H286 C296 340 286 420 256 470 C226 420 216 340 226 262Z','#2B3A66')+''.join(s(f'M{232+i} {316+i*9} H{280-i}',Y,9) for i in range(0,13,4))+mm(s('M236 160 C226 116 200 96 172 92',I,10)+s('M236 160 C226 116 200 96 172 92','#2B3A66',5)+c(170,92,11,R))+forma(ca,'#2B3A66')
    return h+ojos(36,220,25,T,.14,8,'#2B3A66')+s('M238 258 Q256 272 274 258',K,7)+gota(256,178,26,14,180,Y)
@av('cacomixtle','Cacomixtle')
def _():
    h=fondo('#0F6E5C','hojas');q='#A67B52';ca='M256 140 C330 140 372 180 384 240 C392 290 356 330 318 360 C296 392 278 412 256 412 C234 412 216 392 194 360 C156 330 120 290 128 240 C140 180 182 140 256 140Z'
    h+=g(''.join(p(f'M{-34+i*0} {-i*46} h68 v-46 h-68Z',[K,'#2A2F45'][i%2]) for i in range(9)),'translate(420 500) rotate(14)')
    h+=cuerpo(osc(q,.2),118)+mm(forma('M166 200 C126 170 106 120 114 72 C164 78 212 112 226 156Z',q,0)+p('M166 172 C142 150 132 120 134 98 C166 106 192 128 202 152Z',P))+forma(ca,q)
    h+=mm(p('M236 300 C222 230 190 202 150 214 C134 250 150 296 186 306 C206 312 226 310 236 300Z',K)+p('M226 290 C216 246 194 226 166 236 C158 262 172 288 196 294 C210 297 220 296 226 290Z','#2A2F45'))+p('M256 268 C286 290 304 330 292 366 C282 396 230 396 220 366 C208 330 226 290 256 268Z',K)
    h+=gota(256,190,54,24,180,R)+mm(puntos([(224,178),(204,172),(184,172)],[7,6,5],Y))+ojos(60,264,27,L,.08,6,'#2A2F45')
    return h+p('M234 338 H278 C278 354 266 362 256 362 C246 362 234 354 234 338Z',I)+s('M256 362 V374 M228 374 Q242 388 256 374 Q270 388 284 374',I,7)
@av('iguana','Iguana')
def _():
    h=fondo(N,'picado');q='#4FB04A';ca='M286 118 C356 118 396 166 392 230 C390 282 420 330 410 420 L250 420 C250 380 236 356 200 350 C140 344 88 340 72 300 C66 272 96 246 140 226 C186 204 214 118 286 118Z'
    h+=''.join(p(f'M{x} {y} L{x+dx} {y+dy} L{x+34} {y+26}Z',f) for x,y,dx,dy,f in ((262,126,2,-66,R),(300,114,20,-66,Y),(338,126,40,-56,R),(368,156,56,-36,Y),(384,198,64,-12,R),(388,244,64,8,Y),(394,292,62,24,R)))
    h+=forma('M250 380 C330 400 380 300 420 330 C452 420 450 480 456 540 H190 C196 470 220 420 250 380Z',osc(q,.1))+forma(ca,q,0)+dentro(ca,p('M60 312 C130 336 220 322 262 350 L250 440 H40Z',L)+puntos([(330,176),(352,204),(362,236),(334,232),(316,204)],[9,10,9,7,7],Y))
    h+=c(318,318,34,T)+c(318,318,20,Y)+c(318,318,9,R)+puntos([(366,300),(372,332),(360,364),(332,372)],7,K)
    return h+s('M84 312 C140 330 210 322 252 300',I,9)+c(104,276,6,I)+c(250,214,46,osc(q,.22))+ojo(248,214,34,Y,.3,-12,q,'v')
@av('toro','Toro')
def _():
    h=fondo('#B9263F','aros');q='#2B3152';ca='M256 136 C320 136 352 168 354 220 C356 270 330 300 326 346 C322 400 292 424 256 424 C220 424 190 400 186 346 C182 300 156 270 158 220 C160 168 192 136 256 136Z'
    h+=cuerpo(osc(q,.2),150,404)+mm(p('M186 170 C120 172 76 132 82 52 C112 104 150 122 214 128Z',K)+p('M82 52 C112 104 150 122 214 128 L206 144 C140 140 100 112 82 52Z',osc(K,.18))+forma('M170 214 C126 236 84 228 60 198 C98 176 146 174 178 188Z',q,0)+p('M154 208 C126 216 104 212 90 200 C114 190 138 190 158 196Z',P))+forma(ca,q)
    h+=p('M196 338 C200 312 312 312 316 338 C326 390 296 414 256 414 C216 414 186 390 196 338Z',cla(q,.55))+p('M256 156 L280 190 L256 236 L232 190Z',Y)+c(256,192,9,R)+mm(gota(212,186,40,16,140,T)+puntos([(184,212),(180,234)],6.5,N))
    h+=ojos(56,266,25,N,.4,20,q)+mm(e(228,352,11,8,I))
    return h+f'<path d="M236 362 C228 400 284 400 276 362" fill="none" stroke="{Y}" stroke-width="10" stroke-linecap="round"/>'+s('M216 396 Q256 410 296 396',I,6)
@av('gallo','Gallo')
def _():
    h=fondo('#1B8FD6','rayos');q='#F7EFE0';ca='M248 140 C322 140 364 188 362 252 C360 320 392 380 420 470 L110 480 C140 400 134 330 134 258 C134 190 180 140 248 140Z'
    h+=forma('M170 176 C150 130 170 84 206 86 C204 48 254 32 270 74 C296 44 346 62 338 104 C376 104 382 150 352 178 C300 150 220 148 170 176Z',R)+forma(ca,q,.08)+dentro(ca,''.join(gota(*t) for t in ((330,330,60,26,-24,N),(290,366,64,28,-10,Y),(240,380,64,28,2,G),(190,374,60,26,14,Z),(356,392,64,28,-20,R),(306,430,64,28,-8,T),(250,446,64,28,0,R),(194,440,64,28,8,Y),(146,420,56,24,18,N))))
    h+=p('M176 250 L70 268 L176 306 Z',Y)+p('M176 280 L70 268 L176 306Z',osc(Y,.2))+forma('M160 300 C130 320 126 372 154 384 C184 380 192 332 186 300Z',R,0)+c(228,236,52,R)
    return h+ojo(228,232,32,Y,.3,14,R)+puntos([(296,190),(318,214),(328,244)],[7,8,7],Z)
@av('flamenco','Flamenco')
def _():
    h=fondo('#12A79B','hojas');q='#FF7F8F'
    h+=forma('M120 540 C120 450 180 410 270 420 C370 430 420 480 430 540Z',q)+''.join(gota(x,y,56,26,a,f) for x,y,a,f in ((210,470,60,R),(262,480,70,N),(316,488,80,R),(370,498,90,N)))
    h+=s('M330 470 C420 400 400 320 340 290 C290 262 300 210 300 190',osc(q,.12),74)+s('M324 466 C410 398 392 324 334 294 C286 268 292 212 292 190',q,62)+forma('M280 90 C340 90 374 130 370 180 C366 236 322 262 274 258 C226 254 190 226 192 176 C194 124 226 90 280 90Z',q)
    h+=p('M212 146 C160 152 110 184 108 250 C108 292 128 318 150 322 C146 284 166 262 214 246 C228 210 226 170 212 146Z',K)+p('M112 226 C104 280 122 316 150 322 C146 292 156 272 180 260 C160 244 136 232 112 226Z',I)+s('M140 216 q10 -8 20 -4',I,6)
    return h+ojo(270,172,31,Y,.42,-10,q)+puntos([(300,118),(324,132),(342,154)],[8,8,7],Y)+puntos([(352,300),(376,328),(382,360),(372,392)],8,K)
@av('chapulin','Chapulín')
def _():
    h=fondo(R,'picado');q='#7CC242';ca='M256 130 C330 130 380 170 372 236 C366 300 330 390 256 410 C182 390 146 300 140 236 C132 170 182 130 256 130Z'
    h+=mm(s('M222 146 C200 70 130 40 60 60',I,13)+s('M222 146 C200 70 130 40 60 60',Y,6)+c(58,60,11,Y))+cuerpo(osc(q,.2),110)+forma(ca,q)
    h+=p('M256 134 C284 170 290 240 284 300 C276 330 236 330 228 300 C222 240 228 170 256 134Z',G)+puntos([(256,176),(256,206),(256,236),(256,266)],[7,8,9,8],Y)
    h+=mm(e(156,226,52,66,osc(q,.35),'transform="rotate(14 156 226)"'))+ojos(100,226,42,R,.18,14,q)
    return h+p('M206 330 C226 318 286 318 306 330 C300 366 280 384 256 392 C232 384 212 366 206 330Z',L)+s('M222 352 Q256 372 290 352',I,8)+mm(s('M214 384 C190 402 176 398 166 386',I,8))
@av('serpiente','Serpiente')
def _():
    h=fondo(Y,'rayos');q='#12856B';ca='M256 116 C340 116 384 166 380 226 C376 282 340 312 326 352 C314 392 290 412 256 412 C222 412 198 392 186 352 C172 312 136 282 132 226 C128 166 172 116 256 116Z'
    pl=''
    for i,a in enumerate((-68,-46,-24,0,24,46,68)):pl+=g(gota(0,-206,130,46,0,[R,T,N,M,N,T,R][i])+gota(0,-196,70,20,0,[Y,K,Y,K,Y,K,Y][i]),f'translate(256 300) rotate({a})')
    h+=pl+cuerpo(q,104)+collar(428,92,[R,Y,T],10)+forma(ca,q)+dentro(ca,p('M150 360 C200 330 312 330 362 360 V430 H150Z',L))
    h+=p('M256 134 L286 172 L256 214 L226 172Z',R)+c(256,172,10,Y)+mm(puntos([(212,150),(186,166),(166,190)],[8,8,7],Y)+gota(164,276,34,16,30,T))+ojos(68,240,31,Y,.34,18,q,'v')
    return h+puntos([(242,310),(270,310)],5,I)+s('M196 348 Q256 378 316 348',I,9)+s('M256 366 V402 M256 402 L242 420 M256 402 L270 420',R,8)
# ---------- objetos ----------
@av('nopal','Nopal')
def _():
    h=fondo('#FF7A59','aros');q='#2F9E57'
    pen=lambda d:forma(d,q)
    h+=mm(g(forma('M0 60 C-46 40 -52 -40 0 -66 C52 -40 46 40 0 60Z',osc(q,.08),0)+puntos([(0,-30),(-16,0),(14,4),(0,28)],5,K),'translate(126 208) rotate(-34)'))+g(c(0,0,26,R)+c(0,0,14,Y),'translate(84 146)')+g(c(0,0,22,P)+c(0,0,12,Y),'translate(430 150)')
    ca='M256 82 C360 82 404 180 398 282 C392 390 340 440 256 440 C172 440 120 390 114 282 C108 180 152 82 256 82Z';h+=pen(ca)
    es=lambda x,y:s(f'M{x-9} {y-9} L{x+9} {y+9} M{x+9} {y-9} L{x-9} {y+9}',K,5)
    h+=''.join(es(x,y) for x,y in ((190,146),(256,126),(322,146),(160,206),(352,206),(150,330),(362,330),(200,400),(312,400),(256,176)))
    h+=''.join(g(p('M0 0 C-16 -18 -12 -40 0 -50 C12 -40 16 -18 0 0Z',R),f'translate(256 84) rotate({a})') for a in(-56,-28,0,28,56))+c(256,82,15,Y)
    return h+ojos(64,262,33,Y,.36,-8,q)+s('M210 330 Q256 366 302 330',I,10)+mm(e(158,300,18,11,R,'opacity=".6"'))+p('M100 540 L124 430 H388 L412 540Z',I)+''.join(p(f'M{130+i*50} 470 l25 -24 l25 24 l-25 24Z',[Y,T][i%2]) for i in range(5))
@av('mascara','Máscara de lucha')
def _():
    h=fondo(I,'rayos','#1D3569');q=Z;ca='M256 74 C356 74 404 146 400 246 C398 330 360 424 256 440 C152 424 114 330 112 246 C108 146 156 74 256 74Z'
    h+=cuerpo('#C98A5E',150,420)+forma(ca,q)+dentro(ca,p('M256 60 L300 180 L256 300 L212 180Z',Y)+p('M256 100 L280 180 L256 250 L232 180Z',R)+mm(p('M100 330 C150 330 190 350 200 460 H90Z',Y)+p('M104 160 C140 150 160 120 170 70 L90 80Z',R)))
    h+=mm(p('M232 246 C214 190 168 178 128 204 C130 262 166 300 212 290 C230 284 236 268 232 246Z',W)+p('M222 246 C208 206 174 196 144 214 C146 256 174 282 208 276 C220 272 226 262 222 246Z',I)+puntos([(136,310),(154,326),(176,336)],6,K))
    h+=ojos(72,242,25,T,.26,16,I)+p('M202 346 C220 330 292 330 310 346 C306 386 206 386 202 346Z',W)+p('M212 348 C230 338 282 338 300 348 C294 374 218 374 212 348Z','#C98A5E')
    return h+s('M226 356 Q256 368 286 354',I,8)+s('M256 74 V60',Y,8)
@av('sol','Sol')
def _():
    h=fondo('#2B2F86','aros','#3A3FA0')
    for i in range(16):h+=g(p('M-26 -128 L0 -222 L26 -128Z',[N,Y][i%2]) if i%2 else p('M-20 -128 C-34 -170 24 -176 0 -216 C44 -186 12 -160 24 -128Z',N),f'translate(256 256) rotate({i*22.5})')
    ca='M256 116 A140 140 0 1 1 255.900 116Z';h+=forma(ca,Y,.1)+f'<circle cx="256" cy="256" r="124" fill="none" stroke="{N}" stroke-width="7" stroke-dasharray="2 16" stroke-linecap="round"/>'
    h+=mm(c(178,296,22,R,'opacity=".55"')+s('M172 206 Q200 188 228 204',osc(N,.35),9))+ojos(50,240,25,'#C5541A',.42,-10,Y)+p('M256 238 C270 264 276 280 256 286 C236 280 242 264 256 238Z',N)
    return h+s('M204 310 Q256 356 308 310',I,10)+gota(256,168,40,22,180,R)+mm(gota(228,172,28,12,150,T))
@av('concha','Concha de pan')
def _():
    h=fondo('#6FC7E8','picado');ca='M256 100 C372 100 440 190 436 288 C434 372 360 418 256 418 C152 418 78 372 76 288 C72 190 140 100 256 100Z';q='#D98B45';to='M256 112 C362 112 424 194 420 280 C418 334 350 356 256 356 C162 356 94 334 92 280 C88 194 150 112 256 112Z'
    h+=e(256,432,170,26,I,'opacity=".22"')+forma(ca,q)+forma(to,P,.08)+dentro(to,''.join(s(f'M256 100 Q{256+dx*.7:.0f} 210 {256+dx} 380',cla(P,.62),12) for dx in(-230,-160,-84,84,160,230))+''.join(s(f'M{256-r*1.5:.0f} 380 Q256 {110+k*62} {256+r*1.5:.0f} 380',cla(P,.62),0) for k,r in enumerate((60,))))
    return h+ojos(66,264,33,'#8A4B2A',.1,-4,P)+s('M218 322 Q256 352 294 322',I,10)+mm(e(148,312,20,12,R,'opacity=".6"'))+puntos([(130,386),(170,398),(214,404),(300,404),(342,398),(384,386)],4,K)
@av('chile','Chile')
def _():
    h=fondo('#0E7C66','rayos');ca='M196 136 C290 100 380 150 384 250 C388 350 316 430 196 470 C176 476 168 462 182 448 C214 412 214 384 184 338 C140 268 120 176 196 136Z'
    h+=forma(ca,R,.1)+s('M330 180 C352 220 354 270 336 312',cla(R,.45),12)+p('M170 164 C190 110 300 88 356 158 C330 150 312 160 304 178 C286 156 262 156 250 180 C234 160 206 156 170 164Z',G)+s('M270 122 C274 84 300 64 330 60',G,22)+s('M270 122 C274 84 300 64 330 60',L,6)
    return h+ojos(48,248,31,Y,.34,18,R,cx=262)+s('M226 318 Q262 338 296 306',I,10)+puntos([(318,350),(290,384),(258,412)],[8,7,6],Y)
@av('cempasuchil','Cempasúchil')
def _():
    h=fondo(M,'greca','#8458E6')
    for r,n,f,l,w in ((178,16,N,104,62),(134,13,mez(N,Y,.5),96,58),(98,10,Y,80,50)):
        for i in range(n):h+=g(p(f'M0 {l*.3} C{-w*.7} {-l*.1} {-w*.6} {-l*.55} {-w*.2} {-l*.5} Q0 {-l*.7} {w*.2} {-l*.5} C{w*.6} {-l*.55} {w*.7} {-l*.1} 0 {l*.3}Z',f,f'stroke="{osc(f,.16)}" stroke-width="3"'),f'translate(256 256) rotate({i*360/n+(r%7)*6}) translate(0 {-r+20})')
    h+=forma('M256 160 A96 96 0 1 1 255.900 160Z','#E8791A',.1)+puntos(arcp(256,256,84,0,346,24),4,Y)
    return h+ojos(36,248,24,'#5B2A12',.14,-8,'#E8791A')+s('M224 292 Q256 320 288 292',I,9)
@av('jarrito','Jarrito')
def _():
    h=fondo('#F5A524','hojas');q='#A8452A';ca='M168 130 H344 C340 170 352 190 380 226 C424 290 400 420 330 440 H182 C112 420 88 290 132 226 C160 190 172 170 168 130Z'
    h+=e(256,446,130,22,I,'opacity=".25"')+f'<path d="M370 210 C470 190 470 350 388 356" fill="none" stroke="{osc(q,.12)}" stroke-width="30"/>'+forma(ca,q)+e(256,130,90,24,osc(q,.35))+e(256,134,72,15,'#3B1A12')
    h+=dentro(ca,s('M100 200 H420',Y,9)+s('M90 392 H430',Y,9)+''.join(g(''.join(gota(0,-15,24,14,0,f) if a==0 else g(gota(0,-15,24,14,0,f),f'rotate({a})') for a in range(0,360,72))+c(0,0,7,Y),f'translate({x} 416) scale(.8)') for x,f in ((150,T),(203,W),(256,T),(309,W),(362,T))))
    h+=''.join(s(f'M{x} 104 q-14 -18 0 -36 t0 -34',W,9,'opacity=".75"') for x in(222,256,290))
    return h+ojos(58,276,31,T,.2,6,q)+s('M216 338 Q256 368 296 338',I,10)+mm(e(158,322,18,11,N,'opacity=".7"'))
@av('pinata','Piñata')
def _():
    h=fondo('#E23B77','picado')
    for i,a in enumerate((0,72,144,216,288)):h+=g(forma('M-54 -84 L0 -214 L54 -84Z',[Y,T,G,M,N][i],0)+s('M-38 -118 H38 M-24 -150 H24',W,8,'opacity=".7"')+''.join(s(f'M0 -212 q{d} -18 {d*1.4} -34',[R,Y,W,Y,R][i],6) for d in(-12,0,12)),f'translate(256 268) rotate({a})')
    ca='M256 148 A120 120 0 1 1 255.900 148Z';h+=forma(ca,Z)+dentro(ca,''.join(s('M120 %d '%y+'q17 22 34 0 '*8,f,12) for y,f in ((176,Y),(204,R),(350,T),(376,Y))))
    return h+ojos(52,262,31,Y,.1,-6,Z)+s('M214 318 Q256 352 298 318',K,10)
@av('maguey','Maguey')
def _():
    h=fondo('#F26B3A','ondas');q='#2E8C8A'
    for a,l,f in ((-74,190,osc(q,.25)),(74,190,osc(q,.25)),(-52,232,osc(q,.12)),(52,232,osc(q,.12)),(-27,258,q),(27,258,q),(0,276,cla(q,.1))):
        h+=g(p(f'M-40 0 C-50 {-l*.5} -22 {-l*.85} 0 {-l} C22 {-l*.85} 50 {-l*.5} 40 0Z',f)+s(f'M0 -40 V{-l+40}',cla(f,.35),7)+p(f'M-6 {-l+16} L0 {-l-14} L6 {-l+16}Z',Y),f'translate(256 350) rotate({a})')
    ca='M256 246 C340 246 378 294 374 350 C370 408 322 440 256 440 C190 440 142 408 138 350 C134 294 172 246 256 246Z';h+=forma(ca,cla(q,.28))+dentro(ca,mm(puntos([(160,400),(184,418),(214,428)],7,Y)))
    return h+ojos(56,334,31,Y,.3,12,cla(q,.28))+s('M216 390 Q256 414 296 390',I,9)+gota(256,276,30,16,180,Y)
def svg(k):_u[0]=0;return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="512" height="512">{A[k][1]()}</svg>'
if __name__=='__main__':
    from playwright.sync_api import sync_playwright
    from PIL import Image,ImageDraw
    d=sys.argv[1];os.makedirs(d,exist_ok=True);solo=sys.argv[2].split(',') if len(sys.argv)>2 else list(A)
    with sync_playwright() as pw:
        b=pw.chromium.launch(executable_path=glob.glob('/opt/pw-browsers/chromium-*/chrome-linux*/chrome')[0]);g_=b.new_page(viewport=dict(width=800,height=800))
        for k in solo:
            x=svg(k);open(f'{d}/{k}.svg','w').write(x);g_.set_content(f'<body style="margin:0">{x.replace("width=\"512\" height=\"512\"","width=\"800\" height=\"800\"",1)}');g_.screenshot(path=f'{d}/{k}.png')
        b.close()
    for k in solo:
        im=Image.open(f'{d}/{k}.png').convert('RGB');im.resize((400,400),3).save(f'{d}/{k}.webp',quality=86,method=6);im.resize((96,96),3).save(f'{d}/{k}-p.webp',quality=84,method=6);os.remove(f'{d}/{k}.png')
    ks=list(A);H=Image.new('RGB',(7*214+20,((len(ks)+6)//7)*276+20),'white')
    for i,k in enumerate(ks):
        im=Image.open(f'{d}/{k}.webp');x,y=20+(i%7)*214,16+(i//7)*276
        for z,ox,oy in((196,0,0),(56,0,206),(32,70,218),(24,116,222)):
            q=im.resize((z,z),3);m=Image.new('L',(z*4,z*4),0);ImageDraw.Draw(m).ellipse((0,0,z*4,z*4),fill=255);H.paste(q,(x+ox,y+oy),m.resize((z,z),3))
    H.save(d+'/hoja.jpg',quality=90);print(len(ks),'avatares',sum(os.path.getsize(f'{d}/{k}.webp') for k in ks)//1024,'KB')
