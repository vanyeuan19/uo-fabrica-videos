import math,subprocess,base64,sys
from PIL import Image
N='#12234A'
O=f'stroke="{N}" stroke-width="11" stroke-linejoin="round" stroke-linecap="round"'
def el(cx,cy,rx,ry,f,x='',o=O):return f'<ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" fill="{f}" {o} {x}/>'
def ci(cx,cy,r,f,o=''):return f'<circle cx="{cx}" cy="{cy}" r="{r}" fill="{f}" {o}/>'
def pa(d,f='none',o=O):return f'<path d="{d}" fill="{f}" {o}/>'
def li(d,c=N,w=9,x=''):return f'<path d="{d}" fill="none" stroke="{c}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round" {x}/>'
def rot(s,a,x=256,y=240):return f'<g transform="rotate({a} {x} {y})">{s}</g>'
def star(x,y,r,f='#fff'):return f'<path d="M{x} {y-r}Q{x+r*.16} {y-r*.16} {x+r} {y}Q{x+r*.16} {y+r*.16} {x} {y+r}Q{x-r*.16} {y+r*.16} {x-r} {y}Q{x-r*.16} {y-r*.16} {x} {y-r}Z" fill="{f}"/>'

def maiz():
    g='';import itertools
    for r in range(8):
        y=140+r*27;w=[1,2,3,3,3,3,3,2][r];
        for c in range(w):
            x=256+(c-(w-1)/2)*33;g+=ci(round(x,1),y,14.5,'#FFE58A' if (r+c)%2 else '#FFD23F')
    return pa('M256 104C312 140 326 216 312 290C304 334 282 356 256 366C230 356 208 334 200 290C186 216 200 140 256 104Z','#F2A516')+f'<g>{g}</g>'+pa('M256 380C186 380 132 326 134 214C186 232 236 280 256 380Z','#3DBB6C')+pa('M256 380C326 380 380 326 378 214C326 232 276 280 256 380Z','#27A05A')+li('M160 250C196 280 226 318 244 360','#8FE3AC',7)+li('M352 250C316 280 286 318 268 360','#7AD79A',7)
def cacao():
    p=pa('M256 84C334 106 366 186 356 262C348 328 306 372 256 396C206 372 164 328 156 262C146 186 178 106 256 84Z','#E0702B')+li('M184 158C168 204 168 270 190 320','#FFB47A',10)+pa('M256 84C250 68 254 52 274 44','none',f'stroke="{N}" stroke-width="20" stroke-linecap="round"')
    p+=pa('M256 124C312 142 334 200 328 258C322 306 292 340 256 356C220 340 190 306 184 258C178 200 200 142 256 124Z','#FFF0D2')
    for x,y,a in ((256,168,0),(224,214,-24),(288,214,24),(222,264,-10),(290,264,10),(256,240,0),(256,306,0)): p+=rot(el(x,y,20,25,'#8A4A24',o=f'stroke="{N}" stroke-width="7"')+li(f'M{x-5} {y-11}Q{x-9} {y-2} {x-6} {y+7}','#D9A06A',5),a,x,y)
    return rot(p,14)
def luna():
    m=pa('M284 92C196 96 128 162 130 248C132 332 202 392 284 384C330 380 364 358 386 324C312 344 238 300 236 228C234 170 256 120 284 92Z','#FFF3CF')+li('M172 214C166 270 194 324 240 346','#FFFFFF',11)
    c=el(318,268,52,40,'#fff')+ci(368,282,16,'#fff',O)+rot(el(268,170,13,44,'#fff'),-14,268,210)+rot(el(300,166,13,44,'#FFD3DC'),10,300,210)+el(282,226,38,32,'#fff')+ci(272,222,6.5,N)
    return m+c+star(366,146,30,'#FFE58A')+star(330,106,15)
def rayo():
    n=pa('M156 236C116 236 100 206 108 180C116 154 144 146 162 152C172 112 212 92 250 102C278 86 326 92 342 132C382 126 408 154 404 188C400 220 376 236 350 236Z','#fff')+li('M150 184C156 172 172 170 182 176','#BFE9F5',9)
    return pa('M150 262L132 300A25 25 0 1 0 170 300Z','#8FE8FF')+pa('M372 262L354 300A25 25 0 1 0 392 300Z','#8FE8FF')+n+pa('M276 178L196 296H248L226 400L330 262H274L304 178Z','#FFC72E')+li('M284 200L238 274','#FFF0B8',9)
def serp():
    f=''
    for a,c in zip((-104,-78,-52,-26,0),('#12A26B','#E8463A','#1AA7D6','#E8463A','#12A26B')):
        f+=rot(pa('M176 214C146 176 146 106 176 62C206 106 206 176 176 214Z',c)+li('M176 96V176','#fff',6,'opacity=".7"'),a,176,220)
    body=pa('M150 228C120 290 134 366 206 388C268 406 322 384 326 348C328 322 300 312 276 322C246 334 214 322 216 288Z','#2FBF80')+li('M160 300C166 336 190 358 224 362','#B8F5D8',10)
    h=pa('M150 236C146 176 204 134 272 140C336 146 398 166 426 200C438 216 428 232 410 232H318C304 238 304 250 318 254L396 262C410 264 414 276 406 288C384 316 326 326 270 318C200 310 154 288 150 236Z','#35C486')
    k=f'stroke="{N}" stroke-width="7" stroke-linejoin="round"'
    t=pa('M336 234L347 270L362 234Z','#fff',k)+pa('M382 234L390 258L404 234Z','#fff',k)
    l=pa('M320 254C352 246 384 256 398 286','none','stroke="#E8463A" stroke-width="13" stroke-linecap="round"')
    return f+body+h+l+t+ci(258,198,33,'#FFE58A',O)+ci(268,200,13,N)+li('M206 160C226 142 268 140 296 152',N,15)+li('M330 176C354 180 376 188 392 200','#B8F5D8',10)+ci(404,208,6.5,N)
def garra():
    c='#38D0FF';h='#BFF2FF';g=pa('M256 236C304 236 350 282 350 330C350 366 322 380 296 370C270 360 242 360 216 370C190 380 162 366 162 330C162 282 208 236 256 236Z',c)
    for x,y,a in ((146,226,-24),(212,162,-8),(300,162,8),(366,226,24)): g+=rot(pa(f'M{x-13} {y-40}L{x} {y-76}L{x+13} {y-40}Z','#fff')+el(x,y,34,45,c)+li(f'M{x-14} {y-14}Q{x-10} {y-26} {x} {y-28}',h,8),a,x,y)
    return g+li('M196 306C204 284 220 268 240 262','#BFF2FF',11)
def caracol():
    s=''
    for a in (-118,-84,-50,-16): s+=rot(pa('M222 128L240 74L262 128Z','#FFB36B'),a,240,240)
    s+=pa('M116 300C98 200 172 112 270 120C346 128 390 186 376 252C366 298 332 322 300 328L236 404C180 402 130 362 116 300Z','#FFE0BC')+pa('M236 404C214 370 230 330 300 328C290 362 268 390 236 404Z','#E8463A')
    s+=li('M300 328C230 336 180 288 192 234C204 184 260 168 298 194C330 218 322 268 284 270C256 270 246 240 264 226','#D9772E',16)+li('M146 262C146 206 180 162 232 148','#fff',12)
    return f'<g transform="translate(-26 0)">{s}</g>'+li('M384 124C404 148 412 176 410 206','#fff',15)
def palabra():
    b=pa('M150 112H362C392 112 412 132 412 162V282C412 312 392 332 362 332H250L178 392V332H150C120 332 100 312 100 282V162C100 132 120 112 150 112Z','#fff')
    return b+li('M176 262C150 214 190 160 250 166C300 172 316 224 284 248C258 266 226 246 236 222C242 208 262 210 262 224','#F0731F',17)+ci(334,190,14,'#1AA7D6')+ci(334,232,14,'#1AA7D6')+ci(334,274,14,'#1AA7D6')
def codice():
    p='';X=[92,174,256,338,420];C=['#FFF6DC','#F4DFB0','#FFF6DC','#F4DFB0']
    for i in range(4):
        a,b=X[i],X[i+1];u,v=(0,34) if i%2==0 else (34,0)
        p+=pa(f'M{a} {128+u}L{b} {128+v}V{338+v}L{a} {338+u}Z',C[i])
    def d(x,y,c):return ci(x,y,10.5,c)
    p+=d(120,190,'#E8463A')+d(146,196,'#E8463A')+li('M114 222L152 232','#12234A',11)+li('M114 254L152 264','#12234A',11)+li('M114 292L152 302','#1AA7D6',9)
    p+=rot(pa('M196 196H234V240H196Z','#38C6A0',f'stroke="{N}" stroke-width="7" stroke-linejoin="round"')+ci(215,218,8,N),-20,215,218)+li('M196 286L236 270','#E8463A',11)+li('M196 314L236 298','#1AA7D6',9)
    p+=d(282,186,'#F0731F')+d(310,192,'#F0731F')+li('M278 218L316 228','#12234A',11)+ci(297,274,20,'#FFC72E',f'stroke="{N}" stroke-width="7"')
    p+=li('M360 210L400 194','#12234A',11)+li('M360 242L400 226','#12234A',11)+d(368,280,'#38C6A0')+d(394,270,'#38C6A0')+li('M360 318L400 302','#E8463A',9)
    return p
def ceiba():
    t=pa('M228 236H284C284 296 300 340 356 372C324 380 296 376 278 360C270 372 262 380 256 384C250 380 242 372 234 360C216 376 188 380 156 372C212 340 228 296 228 236Z','#C98754')+li('M256 268V344','#8A4F25',9)
    c=pa('M256 88C292 80 326 98 336 126C376 126 404 154 400 190C398 228 364 252 328 244C308 266 278 268 256 254C234 268 204 266 184 244C148 252 114 228 112 190C108 154 136 126 176 126C186 98 220 80 256 88Z','#2FB56A')+li('M150 178C156 160 170 152 186 152','#9BEDBB',11)+li('M222 122C234 112 252 110 266 114','#9BEDBB',11)
    return t+c+ci(212,196,13,'#FF7BA5')+ci(292,176,13,'#FF7BA5')+ci(340,196,13,'#FFC72E')+ci(256,222,13,'#FFC72E')
def observa():
    b=pa('M110 344H402V384H110Z','#F4DFB0')+pa('M146 300H366V344H146Z','#FFF0CC')+pa('M186 206H326V300H186Z','#FFF6DC')+pa('M176 206C176 150 212 116 256 116C300 116 336 150 336 206Z','#8FA3D9')
    b+=pa('M256 116C276 116 294 124 308 138L270 206H230Z','#12234A','')+pa('M232 300V262C232 246 242 236 256 236C270 236 280 246 280 262V300Z','#12234A','')
    z=pa('M262 186L330 70L408 128L276 196Z','#FFE58A',' opacity=".85"')
    return b+z+star(376,92,40)+star(140,132,26,'#FFE58A')+star(184,86,14)
def colibri():
    w=pa('M250 214C214 168 176 112 116 104C120 170 156 232 226 254Z','#8B6BE8')+pa('M268 206C262 154 256 104 212 74C188 132 196 192 236 236Z','#B79BFF')
    b=pa('M330 158C362 160 376 188 362 214C340 262 300 300 236 312C214 330 184 352 146 392C150 344 164 306 196 280C216 236 262 160 330 158Z','#19B8A0')+pa('M352 212C336 256 300 292 246 306C256 260 296 222 352 212Z','#FFF3CF','')
    bk=li('M366 186C396 180 420 168 440 148',N,13)
    return w+bk+b+ci(334,190,10,N)+ci(337,187,3.500,'#fff')+pa('M300 176C318 196 340 210 360 212C346 236 324 246 304 236C290 220 288 196 300 176Z','#F2457C','')+li('M216 262C196 286 178 318 166 350','#A7F3E5',8)+ci(334,190,10,N)+ci(337,187,3.5,'#fff')
def sol():
    r=''
    for i in range(7): r+=rot(pa('M222 142L256 66L290 142Z','#FFC72E' if i%2==0 else '#FF8A1F'),i*360/7)
    f=ci(256,240,96,'#FFD84D',O)+li('M196 214C202 190 222 172 246 168','#FFF3C2',11)+ci(222,232,11,N)+ci(290,232,11,N)+li('M218 268C232 292 280 292 294 268',N,11)+ci(196,262,13,'#FF9F5A')+ci(316,262,13,'#FF9F5A')
    return r+f
def rueda():
    t=''
    for i in range(12): t+=rot('<rect x="234" y="76" width="44" height="50" rx="9" fill="%s" %s/>'%('#FFC72E' if i%3 else '#E8463A',O),i*30)
    g=''
    for i in range(12): g+=rot(ci(256,150,8.5,N),i*30+15)
    return t+ci(256,240,120,'#FFE9AE',O)+g+ci(256,240,62,'#1AA7D6',O)+li('M226 268H286','#fff',14)+li('M226 244H286','#fff',14)+ci(232,214,10,'#fff')+ci(256,214,10,'#fff')+ci(280,214,10,'#fff')
def escudo():
    p=''
    for x,c in ((176,'#E8463A'),(216,'#FFC72E'),(256,'#19B8A0'),(296,'#FFC72E'),(336,'#E8463A')): p+=el(x,344 if x in(216,256,296) else 326,19,58,c)
    return p+ci(256,222,128,'#FFC72E',O)+ci(256,222,90,'#fff',O)+li('M210 224L244 260L306 190','#12A26B',27)+''.join(rot(ci(256,113,9,N),i*36+18,256,222) for i in range(10))

def cupon():
    t=pa('M112 150H400C410 150 418 158 418 168V212A30 30 0 0 0 418 272V316C418 326 410 334 400 334H112C102 334 94 326 94 316V272A30 30 0 0 0 94 212V168C94 158 102 150 112 150Z','#FFF6DC')+pa('M330 156V328','none',f'stroke="{N}" stroke-width="8" stroke-dasharray="4 19" stroke-linecap="round"')
    return rot(t+ci(214,242,62,'#12A26B',O)+li('M184 244L206 266L246 218','#fff',21)+li('M360 206V278','#F0731F',15),-11)
def pino():
    a=pa('M232 344H280V392H232Z','#A8602F')+pa('M256 236L370 356H142Z','#1E9A5B')+pa('M256 162L350 276H162Z','#2DB56C')+pa('M256 98L326 196H186Z','#45CB82')
    a+=ci(214,262,13,'#E8463A',O.replace('11','7'))+ci(300,254,13,'#FFC72E',O.replace('11','7'))+ci(256,316,13,'#38D0FF',O.replace('11','7'))+ci(196,334,13,'#FFC72E',O.replace('11','7'))+ci(318,336,13,'#E8463A',O.replace('11','7'))
    e='';p=[]
    for i in range(10):
        q=-math.pi/2+i*math.pi/5;R=42 if i%2==0 else 18;p.append(f'{256+R*math.cos(q):.1f} {90+R*math.sin(q):.1f}')
    return a+pa('M'+'L'.join(p)+'Z','#FFC72E')

def ojo():
    e=rot(pa('M168 128H274L384 238C392 246 392 258 384 266L286 364C278 372 266 372 258 364L148 254V148C148 136 156 128 168 128Z','#FFF6DC')+ci(196,176,17,N),0)
    l=pa('M318 306L394 382','none',f'stroke="{N}" stroke-width="42" stroke-linecap="round"')+li('M322 310L392 380','#E8463A',20)
    j=ci(268,250,84,'#FFC72E',O)+ci(268,250,62,'#BDF3E2',O.replace('11','7'))+pa('M268 194C290 222 290 278 268 306C246 278 246 222 268 194Z',N,'')+li('M226 236C230 222 240 212 250 206','#fff',9)
    return rot(e,-4)+l+j+star(376,128,26)+star(136,328,18)

M=[('yumkaax',maiz,('#7FE3B0','#118A5C')),('ekchuah',cacao,('#FFE3A3','#E79A22')),('ixchel',luna,('#8E7BF2','#3B2A9C')),('chaac',rayo,('#4FC3EE','#125CA8')),('kukulkan',serp,('#FFE08A','#EE9A1B')),
('garra',garra,('#2B4A8F','#0D1B3D')),('palabra',palabra,('#FFC06B','#F0731F')),('codice',codice,('#F27C6B','#B02A3A')),('ceiba',ceiba,('#BDEBFF','#4CA8E0')),('cupon',cupon,('#9FE8C8','#1B9C6E')),
('observatorio',observa,('#4A5FC4','#1A2466')),('escudo',escudo,('#6D8FEA','#2A4BB0')),('caracol',caracol,('#45C9E8','#1465B8')),('colibri',colibri,('#FFD1E0','#F27CA6')),('soles',sol,('#5CC8F2','#1C7FCB')),
('rueda',rueda,('#3FC7A5','#0C7A68')),('pino',pino,('#FF9A8A','#C8323F')),('ojo',ojo,('#5B7BE0','#1B2B6B'))]
FIJO={'yumkaax':0,'ekchuah':1,'ixchel':2,'chaac':2,'kukulkan':2}
def marco(c,oro):
    R=(('#FFD9B8','#D98A4E','#8F4A1C'),('#FFFFFF','#CFDAEE','#8092BA'),('#FFF3C4','#FFC72E','#C98500'))[oro]
    d=f'<defs><linearGradient id="r" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{R[0]}"/><stop offset=".5" stop-color="{R[1]}"/><stop offset="1" stop-color="{R[2]}"/></linearGradient><radialGradient id="e" cx=".5" cy=".3" r=".85"><stop offset="0" stop-color="{c[0]}"/><stop offset="1" stop-color="{c[1]}"/></radialGradient><clipPath id="k"><rect x="68" y="52" width="376" height="376" rx="114"/></clipPath></defs>'
    # base de tres pies, como los cartuchos de los días mayas
    b=''.join(f'<rect x="{x}" y="404" width="78" height="88" rx="36" fill="{"url(#r)" if q in ((1,),(0,2),(0,1,2))[oro] else "#5B6C95"}" stroke="{N}" stroke-width="12"/>' for q,x in enumerate((120,217,314)))
    b+=f'<rect x="22" y="6" width="468" height="468" rx="156" fill="{N}"/><rect x="34" y="18" width="444" height="444" rx="144" fill="url(#r)"/><rect x="68" y="52" width="376" height="376" rx="114" fill="url(#e)" stroke="{N}" stroke-width="8"/>'
    g='<g clip-path="url(#k)"><path d="M58 42H454V150C380 196 150 196 58 250Z" fill="#fff" opacity=".13"/>'
    for a in (0,90,180,270): g+=f'<g transform="rotate({a} 256 240)"><path d="M84 150V122Q84 68 138 68H168M110 150V130Q110 94 146 94H168" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".32"/></g>'
    b2=(star(92,64,30)+star(424,414,24)) if oro==2 else (star(92,64,20) if oro==1 else '')
    return d+b+g+'</g>'+b2
def medalla(f,c,oro):
    esc={'luna':1.04,'rayo':1.04,'serp':.93,'palabra':1.02,'codice':1.0,'observa':1.0,'colibri':1.03,'sol':1.06,'rueda':1.06,'caracol':.95,'cacao':1.0,'cupon':1.04,'pino':1.03}.get(f.__name__,1.12)
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">{marco(c,oro)}<g transform="translate(256 240) scale({esc}) translate(-256 -240)">{f()}</g></svg>'

# ---------- niveles: medallón redondo con Balam y su número maya
def b64(n):return 'data:image/png;base64,'+base64.b64encode(open(f'/tmp/med/bal/{n}.png','rb').read()).decode()
def nivel(i,c,rim,rayos,img,box):
    x,y,w,h=box
    d=f'<defs><linearGradient id="r" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{rim[0]}"/><stop offset=".5" stop-color="{rim[1]}"/><stop offset="1" stop-color="{rim[2]}"/></linearGradient><radialGradient id="e" cx=".5" cy=".35" r=".75"><stop offset="0" stop-color="{c[0]}"/><stop offset="1" stop-color="{c[1]}"/></radialGradient><clipPath id="k"><path d="M0 -60H512V240H424A168 168 0 0 1 88 240H0Z"/></clipPath></defs>'
    s=''
    for n,(num,lar,anc,cols) in enumerate(rayos):
        for j in range(num):
            a=-90+180*j/(num-1) if num>1 else 0
            s+=rot(f'<path d="M{256-anc} 110Q{256-anc*1.25} {240-lar+46} 256 {240-lar}Q{256+anc*1.25} {240-lar+46} {256+anc} 110Z" fill="{cols[j%len(cols)]}" {O}/>'+f'<path d="M256 {240-lar+34}V96" stroke="#fff" stroke-width="6" stroke-linecap="round" opacity=".55"/>',a)
    s+=ci(256,240,196,N)+ci(256,240,184,'url(#r)')+f'<circle cx="256" cy="240" r="160" fill="url(#e)" stroke="{N}" stroke-width="8"/>'
    for a in range(0,360,45): s+=rot('<path d="M232 104H280M244 122H268" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".35"/>',a)
    s+=f'<g clip-path="url(#k)"><image href="{b64(img)}" x="{x}" y="{y}" width="{w}" height="{h}"/></g>'
    # placa con el número maya
    s+=f'<rect x="150" y="384" width="212" height="84" rx="42" fill="url(#r)" stroke="{N}" stroke-width="12"/>'
    b,pt=divmod(i,5);h=b*17+(20 if pt else 0);y=426-h/2+(2 if pt else 0)
    if pt:
        rr=13.5 if not b else 9.5
        for q in range(pt): s+=ci(256+(q-(pt-1)/2)*(40 if not b else 30),426 if not b else 412,rr,N)
    for q in range(b): s+=f'<rect x="190" y="{(414 if b==1 and not pt else 430 if pt else 404+q*25)}" width="132" height="{24 if b==1 and not pt else 18}" rx="9" fill="{N}"/>'
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">{d}<g transform="translate(256 268) scale({.98 if i==1 else .88 if i<9 else .85}) translate(-256 -240)">{s}</g></svg>'
PL=('#FFF3C4','#FFC72E','#C98500')
PZ=('#fff','#CDEBDF','#7FB8A2');BR=('#FFD9B8','#D98A4E','#8F4A1C');PT=('#FFFFFF','#CFDAEE','#8092BA')
FU=('f',(134,124,244,243));HE=('h',(104,118,300,302));CA=('f',(100,84,420,419));GU=('balam',(120,70,272,325));GG=('balam',(68,64,380,455))
def Lv(n,i,c,rim,ray,p): return (n,i,c,rim,ray,p[0],p[1])
L=[Lv('novato',1,('#D7F5E9','#4DBE97'),PZ,[],FU),
Lv('rastreador',2,('#DDF3B0','#7DB52E'),PZ,[(1,236,40,['#7DB52E'])],HE),
Lv('explorador',3,('#A9F0EE','#159C9C'),BR,[(3,240,40,['#19B8A0','#FFC72E'])],GU),
Lv('cazaofertas',4,('#FFE0AE','#F28A2A'),BR,[(5,246,38,['#F28A2A','#FFC72E'])],CA),
Lv('conocedor',5,('#FFC9C0','#D8453B'),BR,[(7,248,36,['#E8463A','#fff'])],FU),
Lv('experto',6,('#A9E6FF','#1C7FCB'),PT,[(7,250,36,['#1AA7D6','#fff'])],GG),
Lv('estratega',7,('#C6D2FF','#3A50C8'),PT,[(9,252,34,['#4A6BE8','#12A26B'])],HE),
Lv('maestro',8,('#D9C9FF','#6A45C9'),PL,[(9,254,34,['#8B6BE8','#FFC72E'])],GU),
Lv('guardian',9,('#FFC7DE','#B32E72'),PL,[(11,262,34,['#F2457C','#FFC72E','#8B6BE8'])],CA),
Lv('leyenda',10,('#FFF6D2','#F5A300'),PL,[(11,286,42,['#12A26B','#E8463A','#1AA7D6']),(10,236,30,['#FFC72E'])],GG)]
if __name__=='__main__':
    import os
    al=[]
    for n,f,c in M:
        for q in ([FIJO[n]] if n in FIJO else (0,1,2)):
            k=n if n in FIJO else f'{n}-{q+1}';open(f'out/{k}.svg','w').write(medalla(f,c,q));al.append(k)
    for n,i,c,r_,ra,im,bx in L: open(f'out/nivel-{n}.svg','w').write(nivel(i,c,r_,ra,im,bx));al.append('nivel-'+n)
    for f in al: subprocess.run(['rsvg-convert','-w','512','-h','512',f'out/{f}.svg','-o',f'out/{f}.png'],check=True)
    open('lista.txt','w').write('\n'.join(al))
    W=Image.new('RGB',(8*170,7*180),'#F1F4FA')
    for i,f in enumerate(al):
        im=Image.open(f'out/{f}.png').convert('RGBA');a=im.resize((160,160),Image.LANCZOS);W.paste(a,((i%8)*170+5,(i//8)*180+8),a)
    W.save('hoja.png')
