import cairocffi as cairo,math,random
from PIL import Image,ImageFilter
src=open('nav.py').read();a=src.index('def pil2cairo');b=src.index('T=[]')
W,H=1080,1920
from PIL import ImageDraw,ImageFont
GV='/home/claude/nav/fonts/GreatVibes-Regular.ttf';PB='/usr/share/fonts/truetype/google-fonts/Poppins-Bold.ttf';import os
PM='/usr/share/fonts/truetype/google-fonts/Poppins-Medium.ttf'
if not os.path.exists(PM):PM='/usr/share/fonts/truetype/google-fonts/Poppins-Light.ttf'
exec(src[a:b])
random.seed(21);U=random.uniform
def surf():s=cairo.ImageSurface(cairo.FORMAT_ARGB32,W,H);return s,cairo.Context(s)
def topil(s):return Image.frombuffer('RGBA',(W,H),bytes(s.get_data()),'raw','BGRA',0,1).copy()
S,c=surf()
g=cairo.LinearGradient(0,0,0,H)
for p,q in((0,(.03,.13,.22)),(.3,(.05,.14,.33)),(.7,(.09,.17,.42)),(1,(.13,.24,.50))):g.add_color_stop_rgb(p,*q)
c.set_source(g);c.paint()
def glow(x,y,r,col,al):
    g=cairo.RadialGradient(x,y,0,x,y,r)
    for k in range(9):u=k/8;g.add_color_stop_rgba(u,*col,al*(1-u)**2.2)
    c.set_source(g);c.arc(x,y,r,0,7);c.fill()
glow(870,300,330,(1,.93,.7),.20);glow(540,1420,720,(1,.72,.35),.26)
for _ in range(330):
    x,y=U(0,W),U(0,1350);t=140<x<940 and 330<y<930;r=U(.6,1.5) if t else U(.7,2.5);al=U(.25,.6) if t else U(.4,1)
    c.set_source_rgba(1,1,1,al);c.arc(x,y,r,0,7);c.fill()
    if r>2.1:
        c.set_line_width(1.1);c.set_source_rgba(1,1,1,al*.55);c.move_to(x-9,y);c.line_to(x+9,y);c.move_to(x,y-9);c.line_to(x,y+9);c.stroke()
c.push_group();c.set_source_rgb(1,.96,.83);c.arc(870,300,52,0,7);c.fill();c.set_operator(cairo.OPERATOR_DEST_OUT);c.arc(897,284,48,0,7);c.fill();c.pop_group_to_source();c.paint()
# lomas con pinos lejanos
def loma(y0,amp,ph,c1,c2):
    c.move_to(0,H);[c.line_to(x,y0-amp*math.sin(x/W*3.6+ph)) for x in range(0,W+9,8)];c.line_to(W,H);c.close_path();g=cairo.LinearGradient(0,y0-amp,0,y0+260);g.add_color_stop_rgb(0,*c1);g.add_color_stop_rgb(1,*c2);c.set_source(g);c.fill()
def pino(x,y,h,col,nv):
    for k in range(5):
        yy=y-h*k*.19;w=h*.27*(1-k*.17);c.move_to(x,yy-h*.33);c.curve_to(x+w*.3,yy-h*.12,x+w*.7,yy-h*.02,x+w,yy);c.curve_to(x+w*.4,yy+h*.035,x-w*.4,yy+h*.035,x-w,yy);c.curve_to(x-w*.7,yy-h*.02,x-w*.3,yy-h*.12,x,yy-h*.33);c.set_source_rgb(*col);c.fill()
        c.move_to(x,yy-h*.33);c.curve_to(x-w*.3,yy-h*.12,x-w*.7,yy-h*.02,x-w,yy);c.curve_to(x-w*.55,yy-h*.02,x-w*.2,yy-h*.1,x,yy-h*.33);c.set_source_rgba(.85,.92,1,nv);c.fill()
loma(1490,45,.6,(.30,.42,.68),(.22,.33,.6))
for x,h in((40,150),(120,200),(205,140),(880,170),(960,220),(1045,160)):pino(x,1490-45*math.sin(x/W*3.6+.6)+14,h,(.10,.22,.38),.35)
loma(1600,55,2.4,(.62,.74,.93),(.45,.58,.84))
for x,h in((70,230),(170,170),(925,190),(1020,260)):pino(x,1600-55*math.sin(x/W*3.6+2.4)+18,h,(.07,.24,.28),.55)
loma(1735,40,4.4,(.97,.985,1),(.74,.83,.96))
# ---- árbol: ramas con agujas, de abajo hacia arriba
TX=540;TOP=1030;BASE=1735
g=cairo.LinearGradient(TX-34,0,TX+34,0);g.add_color_stop_rgb(0,.25,.14,.07);g.add_color_stop_rgb(.45,.50,.30,.16);g.add_color_stop_rgb(1,.2,.11,.06);c.set_source(g);c.rectangle(TX-32,BASE-70,64,110);c.fill()
c.save();c.translate(TX,BASE+44);c.scale(1,.13);g=cairo.RadialGradient(0,0,20,0,0,360);g.add_color_stop_rgba(0,.12,.2,.42,.55);g.add_color_stop_rgba(1,.12,.2,.42,0);c.set_source(g);c.arc(0,0,360,0,7);c.fill();c.restore()
ancho=lambda y:18+(y-TOP)/(BASE-TOP)*322
# fondo oscuro del follaje
c.move_to(TX,TOP+20);c.curve_to(TX+60,TOP+250,TX+190,BASE-170,TX+270,BASE-30);c.curve_to(TX+120,BASE+8,TX-120,BASE+8,TX-270,BASE-30);c.curve_to(TX-190,BASE-170,TX-60,TOP+250,TX,TOP+20);c.set_source_rgb(.015,.13,.09);c.fill()
def rama(x0,y0,x1,y1,luz,nieve,esc=1):
    n=int(math.hypot(x1-x0,y1-y0)/3.1)+4;cxp,cyp=(x0+x1)/2,min(y0,y1)-(8+abs(x1-x0)*.10);P=[]
    for i in range(n+1):
        u=i/n;P.append(((1-u)**2*x0+2*u*(1-u)*cxp+u*u*x1,(1-u)**2*y0+2*u*(1-u)*cyp+u*u*y1))
    for i in range(n):
        u=i/n;x,y=P[i];dx,dy=P[i+1][0]-x,P[i+1][1]-y;an=math.atan2(dy,dx);L=(27-11*u)*esc
        for s in(-1,1):
            for k in range(2):
                q=an+s*U(.55,1.05);l=L*U(.7,1.12);f=luz*(.45+.62*u)*U(.78,1.22)*(1.14 if s*math.cos(an)<0 else .84)
                c.set_source_rgb(min(1,.10*f+.02),min(1,.52*f),min(1,.29*f));c.set_line_width(U(1.7,2.9)*esc);ex,ey=x+math.cos(q)*l,y+math.sin(q)*l+2;c.move_to(x,y);c.line_to(ex,ey);c.stroke()
                if nieve and u>.35 and math.sin(q)<-.1 and random.random()<nieve:c.set_source_rgba(.95,.98,1,.92);c.set_line_width(3.1*esc);c.move_to(x+math.cos(q)*l*.35,y+math.sin(q)*l*.35);c.line_to(ex,ey);c.stroke()
c.set_line_cap(cairo.LINE_CAP_ROUND);tips=[]
pisos=19
for p in range(pisos):
    v=1-p/(pisos-1);y=TOP+50+(BASE-TOP-75)*v**.93;w=ancho(y)*U(.95,1.05);n=int(6+17*v)
    ks=list(range(n));ks.sort(key=lambda k:-abs(k-(n-1)/2))
    for k in ks:
        s=(k/(n-1)-.5)*2;x1=TX+s*w+U(-10,10);ca=(1-s*s)**.5;y1=y+ca*(16+34*v)+U(-7,7)+8;rama(TX+s*w*.22,y-(30+40*v),x1,y1,.72+.5*ca*U(.75,1.1)+(.18 if s>0 else 0),.42 if abs(s)>.3 or random.random()<.5 else .18,.72+.36*v);tips.append((x1,y1,v,s))
for k in range(9):a=-math.pi/2+(k-4)*.33;rama(TX,TOP+66,TX+math.cos(a)*36,TOP+66+math.sin(a)*62,1.05,.25,.6)
# listón dorado y luces
def banda(y0,y1,w0,w1,sg):
    P=[]
    for i in range(61):
        u=i/60;s=(u*2-1)*sg;y=y0+(y1-y0)*u+math.sqrt(max(0,1-s*s))*(26+w0*.10);P.append((TX+s*(w0+(w1-w0)*u),y))
    return P
luces=[]
for q,(y0,y1) in enumerate(((1175,1235),(1290,1365),(1420,1500),(1555,1640))):
    P=banda(y0,y1,ancho(y0)*.9,ancho(y1)*.92,1 if q%2 else -1)
    for lw,co in((15,(.55,.33,.03)),(11,(.93,.68,.16)),(4,(1,.92,.55))):
        c.set_line_width(lw*(.7+.1*q));c.set_source_rgb(*co);c.move_to(*P[0]);[c.line_to(*p) for p in P[1:]];c.stroke()
random.shuffle(tips);sel=[]
def lejos(x,y,d):return all(math.hypot(x-a,y-b)>d for a,b in sel)
cols=[((.93,.12,.2),(.42,.0,.05)),((1,.78,.2),(.6,.33,0)),((.12,.78,.8),(0,.28,.36)),((.96,.95,.98),(.5,.55,.68)),((.93,.12,.2),(.42,0,.05))]
for x,y,v,s in tips:
    if abs(s)<.93 and y>TOP+95 and lejos(x,y,58+20*v):sel.append((x,y))
for i,(x,y) in enumerate(sel):
    r=15+13*(y-TOP)/(BASE-TOP);y+=r*.7;a,b2=cols[i%5];c.set_source_rgba(0,.06,.04,.45);c.arc(x+4,y+6,r*1.05,0,7);c.fill()
    c.set_source_rgb(.85,.65,.25);c.rectangle(x-r*.2,y-r*1.25,r*.4,r*.4);c.fill();c.set_line_width(1.8);c.arc(x,y-r*1.36,r*.16,0,7);c.stroke()
    g=cairo.RadialGradient(x-r*.35,y-r*.4,r*.05,x,y,r);g.add_color_stop_rgb(0,*[min(1,k*.6+.42) for k in a]);g.add_color_stop_rgb(.35,*a);g.add_color_stop_rgb(1,*b2);c.set_source(g);c.arc(x,y,r,0,7);c.fill()
    c.set_source_rgba(1,1,1,.85);c.save();c.translate(x-r*.38,y-r*.42);c.rotate(-.7);c.scale(1,.55);c.arc(0,0,r*.24,0,7);c.restore();c.fill();c.set_source_rgba(1,.85,.6,.35);c.set_line_width(2);c.arc(x,y,r*.82,.4,1.5);c.stroke()
random.shuffle(tips);n=0
for x,y,v,s in tips+[(TX+U(-1,1)*ancho(yy)*.85,yy,1,0) for yy in [U(TOP+90,BASE-40) for _ in range(120)]]:
    if n>150 or not lejos(x,y,24):continue
    n+=1;r=U(3.2,5);glow(x,y,r*6.5,(1,.72,.28),.75);c.set_source_rgb(1,.97,.82);c.arc(x,y,r,0,7);c.fill()
# estrella
sy=TOP+8;glow(TX,sy,210,(1,.82,.35),.75)
for k in range(12):
    a=k*math.pi/6+.26;c.move_to(TX+math.cos(a-.05)*52,sy+math.sin(a-.05)*52);c.line_to(TX+math.cos(a)*(150 if k%2 else 105),sy+math.sin(a)*(150 if k%2 else 105));c.line_to(TX+math.cos(a+.05)*52,sy+math.sin(a+.05)*52);c.set_source_rgba(1,.9,.55,.20);c.fill()
pt=[(TX+math.cos(-math.pi/2+i*math.pi/5)*(68 if i%2==0 else 28),sy+math.sin(-math.pi/2+i*math.pi/5)*(68 if i%2==0 else 28)) for i in range(10)]
for i in range(10):
    c.move_to(TX,sy);c.line_to(*pt[i]);c.line_to(*pt[(i+1)%10]);c.close_path();c.set_source_rgb(*((1,.90,.48) if i%2 else (.94,.64,.10)));c.fill_preserve();c.set_line_width(1);c.stroke()
# regalos con volumen
def regalo(x,y,w,h,a,b2):
    d=w*.30;osc=lambda q,k:tuple(m*k for m in q)
    c.save();c.translate(x+w*.55,y+4);c.scale(1,.16);g=cairo.RadialGradient(0,0,5,0,0,w*.85);g.add_color_stop_rgba(0,.12,.2,.42,.55);g.add_color_stop_rgba(1,.12,.2,.42,0);c.set_source(g);c.arc(0,0,w*.85,0,7);c.fill();c.restore()
    def poli(P,q):c.move_to(*P[0]);[c.line_to(*p) for p in P[1:]];c.close_path();c.set_source_rgb(*q);c.fill()
    g=cairo.LinearGradient(x,y-h,x+w,y);g.add_color_stop_rgb(0,*[min(1,m*1.12) for m in a]);g.add_color_stop_rgb(1,*osc(a,.85));c.set_source(g);c.rectangle(x,y-h,w,h);c.fill()
    poli([(x+w,y),(x+w+d,y-d*.5),(x+w+d,y-h-d*.5),(x+w,y-h)],osc(a,.6));poli([(x,y-h),(x+d,y-h-d*.5),(x+w+d,y-h-d*.5),(x+w,y-h)],tuple(min(1,m*1.25+.06) for m in a))
    k=w*.16;m=x+w/2-k/2;poli([(m,y),(m+k,y),(m+k,y-h),(m,y-h)],b2);poli([(m,y-h),(m+k,y-h),(m+k+d,y-h-d*.5),(m+d,y-h-d*.5)],tuple(min(1,q*1.1) for q in b2));poli([(x+w+d*.38,y-d*.19),(x+w+d*.66,y-d*.33),(x+w+d*.66,y-h-d*.33),(x+w+d*.38,y-h-d*.19)],osc(b2,.72))
    bx,by=x+w/2+d/2,y-h-d*.25
    for s in(-1,1):
        c.move_to(bx,by);c.curve_to(bx+s*w*.12,by-w*.36,bx+s*w*.46,by-w*.34,bx+s*w*.40,by-w*.10);c.curve_to(bx+s*w*.34,by+w*.03,bx+s*w*.1,by+w*.02,bx,by);c.set_source_rgb(*b2);c.fill_preserve();c.set_source_rgba(0,0,0,.18);c.set_line_width(2);c.stroke()
        c.move_to(bx+s*w*.05,by-w*.03);c.curve_to(bx+s*w*.14,by-w*.22,bx+s*w*.36,by-w*.23,bx+s*w*.32,by-w*.10);c.curve_to(bx+s*w*.26,by-w*.02,bx+s*w*.1,by,bx+s*w*.05,by-w*.03);c.set_source_rgb(*osc(b2,.62));c.fill()
    c.set_source_rgb(*osc(b2,.92));c.arc(bx,by-w*.03,w*.075,0,7);c.fill()
regalo(395,1790,104,84,(.07,.55,.36),(1,.86,.42));regalo(690,1782,98,96,(.52,.22,.72),(1,.93,.85));regalo(265,1822,140,112,(.84,.12,.2),(1,.80,.28));regalo(560,1828,120,78,(1,.74,.2),(.82,.12,.2));regalo(742,1840,132,92,(.07,.62,.67),(1,1,1))
# nieve al frente
g=cairo.LinearGradient(0,1815,0,H);g.add_color_stop_rgba(0,1,1,1,0);g.add_color_stop_rgba(1,.93,.96,1,.9);c.set_source(g);c.rectangle(0,1815,W,105);c.fill()
for _ in range(150):
    x,y=U(0,W),U(0,H);
    if 110<x<970 and 330<y<950:continue
    r=U(2,6.5);c.set_source_rgba(1,1,1,U(.5,.95));c.arc(x,y,r,0,7);c.fill()
# logo y textos
c.set_source_rgba(1,1,1,.97);x1,y1,x2,y2,rr=290,110,790,222,56;c.new_path();c.arc(x1+rr,y1+rr,rr,math.pi/2,3*math.pi/2);c.arc(x2-rr,y1+rr,rr,-math.pi/2,math.pi/2);c.close_path();c.fill()
lo=cairo.ImageSurface.create_from_png('logo.png');k=86/lo.get_height();c.save();c.translate(540-lo.get_width()*k/2,123);c.scale(k,k);c.set_source_surface(lo);c.get_source().set_filter(cairo.FILTER_BEST);c.paint();c.restore()
def pon(t,y):s,_k=t;c.set_source_surface(s,(W-s.get_width())/2,y);c.paint();KEEP.append(t)
KEEP=[]
pon(textimg(['¡Feliz Navidad!'],GV,168,(255,214,82,255),glow=(255,180,40,190)),318);pon(textimg(['Gracias por estar con nosotros','en cada oferta de este 2026.'],PB,46,(255,255,255,255)),522);pon(textimg(['Que hoy tu casa se llene de paz, amor','y momentos que no tienen precio.'],PM,39,(226,238,255,255)),655);pon(textimg(['Con cariño, la familia UltraOfertas'],GV,76,(125,236,236,255),glow=(25,195,195,130)),786)
topil(S).convert('RGB').save('navidad-noche.jpg',quality=93)
