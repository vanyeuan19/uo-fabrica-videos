# Dibujos originales, tercera tanda (desde el 28 dic 2026). Mismas piezas de arte.py.
import math,random
from arte import A
D={}
def d(f): D[f.__name__.replace('_','-')]=f; return f

def _corta(pol,p,q):
    """Se queda con la parte de pol más cercana a p que a q."""
    mx,my=(p[0]+q[0])/2,(p[1]+q[1])/2; nx,ny=q[0]-p[0],q[1]-p[1]; f=lambda a:(a[0]-mx)*nx+(a[1]-my)*ny; o=[]
    for a,b in zip(pol,pol[1:]+pol[:1]):
        u,v=f(a),f(b)
        if u<=0: o.append(a)
        if u*v<0: t=u/(u-v); o.append((a[0]+(b[0]-a[0])*t,a[1]+(b[1]-a[1])*t))
    return o
def _quiebra(a,b,n=3):
    """Frontera irregular, igual para las dos piezas que la comparten."""
    k=tuple(sorted(((round(a[0]),round(a[1])),(round(b[0]),round(b[1]))))); L=math.dist(a,b)
    if n==0 or L<34: return [a]
    j=(random.Random(str(k)).uniform(-.13,.13))*L*(1 if (round(a[0]),round(a[1]))==k[0] else -1)
    m=((a[0]+b[0])/2-(b[1]-a[1])/L*j,(a[1]+b[1])/2+(b[0]-a[0])/L*j)
    return _quiebra(a,m,n-1)+_quiebra(m,b,n-1)
@d
def rompecabezas():
    s=A(81); s.fondo('#8A4F2C','#6E3B20')
    for y in range(0,1600,200): s.a(f'<rect x="0" y="{y}" width="1200" height="5" fill="#4E2814" opacity=".6"/>'); [s.ln(f'M{s.r.randint(-100,900)} {y+q} q160 {s.r.randint(-14,14)} {s.r.randint(240,420)} 0','#A9683E',4,0,'opacity=".35"') for q in (50,105,160)]
    # tabla con el mar
    s.q(95,130,1010,1010,'#C9955A',18,3,-2); s.q(125,160,950,950,s.grad('#8FCFD6','#5FB0C2'),8,0,-2)
    for x,y in ((210,300),(930,250),(960,880),(230,930),(860,1010),(200,620)): s.ln(f'M{x-45} {y} q22 -20 45 0 t45 0','#DDF3F0',7,0,'opacity=".8"')
    n=26; R=random.Random(5); costa=[]
    for i in range(n): a=2*math.pi*i/n; r=R.uniform(.84,1.08); costa.append((600+400*r*math.cos(a),630+385*r*math.sin(a)))
    S=[(390,430),(600,370),(810,430),(330,650),(530,580),(710,620),(890,680),(430,850),(640,830),(800,890)]
    C=['#E4573D','#F2B632','#2E9E77','#F4E3BE','#8B5FBF','#F28C4B','#E98BA6','#3F8FD2','#F2D35E','#5DBB7A']
    mov={2:(95,-60,9),6:(0,0,0),7:(-150,560,-16),9:(150,500,14)}
    P=[]
    for i,p in enumerate(S):
        g=costa
        for j,q in enumerate(S):
            if i!=j: g=_corta(g,p,q)
        P.append([z for a,b in zip(g,g[1:]+g[:1]) for z in _quiebra(a,b)])
    dd=lambda g:'M'+' L'.join(f'{x:.1f} {y:.1f}' for x,y in g)+'Z'
    def icono(i,x,y):
        k=i%5
        if k==0: s.pol([(x-46,y+30),(x-12,y-34),(x+8,y),(x+24,y-22),(x+52,y+30)],'#26324F',0); s.pol([(x-22,y-15),(x-12,y-34),(x-1,y-15)],'#fff',0)
        elif k==1: [ (s.q(x+q-4,y,8,28,'#6B4226',2,0), s.pol([(x+q-24,y+8),(x+q,y-38),(x+q+24,y+8)],'#1E7A55',0)) for q in (-28,24)]
        elif k==2: s.q(x-30,y-14,60,44,'#F4E3BE',0,0); s.pol([(x-42,y-12),(x,y-46),(x+42,y-12)],'#B23A24',0); s.q(x-9,y+4,18,26,'#6B4226',0,0)
        elif k==3: s.ln(f'M{x-48} {y-14} q24 26 48 0 t48 0 M{x-48} {y+16} q24 26 48 0 t48 0','#3F8FD2',9)
        else: s.c(x,y,25,'#F2B632',0); [s.ln(f'M{x+34*math.cos(a):.0f} {y+34*math.sin(a):.0f} L{x+46*math.cos(a):.0f} {y+46*math.sin(a):.0f}','#F2B632',7) for a in [q*math.pi/4 for q in range(8)]]
    for i in sorted(range(10),key=lambda i:i in mov):
        x,y=S[i]
        if i in mov and mov[i]!=(0,0,0):
            s.p(dd(P[i]),'#3E8194',0,'opacity=".45"'); dx,dy,an=mov[i]
            s.a(f'<g transform="translate({dx} {dy}) rotate({an} {x} {y})" filter="url(#s3)"><path d="{dd(P[i])}" fill="#8A5A30" transform="translate(5 13)"/>')
        else: s.a('<g>')
        s.p(dd(P[i]),C[i],0,'stroke="#5B3418" stroke-width="5" stroke-linejoin="round"'); icono(i,x,y); s.a('</g>')
    # rosa de los vientos
    s.a('<g transform="translate(205 1010) rotate(-2)">'); [s.a(f'<path d="M0 -58 L12 -12 L0 0 L-12 -12Z" fill="{"#B23A24" if q==0 else "#26324F"}" transform="rotate({q*90})"/>') for q in range(4)]; s.c(0,0,9,'#F4E3BE',0); s.a('</g>')
    # sierrita
    s.a('<g transform="translate(600 1430) rotate(-10)" filter="url(#s2)"><path d="M-120 0 V-95 H120 V0" fill="none" stroke="#AEB6C2" stroke-width="18" stroke-linejoin="round"/><path d="M-120 0 H120" stroke="#E6EAF0" stroke-width="7"/><path d="M-120 4 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9 l10 9 l10 -9" fill="none" stroke="#E6EAF0" stroke-width="4"/><rect x="118" y="-20" width="105" height="40" rx="18" fill="#B23A24"/></g>')
    return s
@d
def pez_circulos():
    s=A(82); s.fondo('#0B4F78','#1B86A0','#6FB9AE'); s.a('<path d="M150 0 L330 0 L560 1000 L250 1000Z M560 0 L690 0 L1010 980 L800 1000Z M900 0 L980 0 L1330 900 L1200 980Z" fill="#CFF6EC" opacity=".14"/>')
    s.loma(690,24,'#C9B27C',6); s.loma(760,18,s.grad('#E9D5A0','#D3B878'),5,1)
    # círculo visto un poco de lado
    s.a('<g transform="translate(600 1170) scale(1 .66)">'); s.c(0,0,545,'#C4A768',0); s.c(0,0,520,'#E2CB92',0); N=30
    for i in range(N):
        a=360*i/N
        s.a(f'<g transform="rotate({a})"><path d="M250 0 C300 -40 440 -56 505 -22 Q528 0 505 22 C440 56 300 40 250 0Z" fill="#A98A4E"/><path d="M250 -4 C300 -38 440 -50 500 -24 Q515 -8 498 0 L250 0Z" fill="#F8E9BE"/><path d="M262 0 L498 0" stroke="#D9BE80" stroke-width="7"/></g>')
        for r,c in ((468,'#FFFFFF'),(420,'#F2A08A'),(372,'#FFFFFF')): b=math.radians(a); s.c(round(r*math.cos(b),1),round(r*math.sin(b),1),9,c,0)
    s.c(0,0,245,'#B99A5B',0); s.c(0,0,232,'#F1DDA9',0)
    for i in range(22): b=2*math.pi*i/22+.1; w=math.sin(i*2.4)*26; s.ln(f'M{70*math.cos(b):.0f} {70*math.sin(b):.0f} Q{150*math.cos(b+.14):.0f} {150*math.sin(b+.14):.0f} {(196+w*.6)*math.cos(b):.0f} {(196+w*.6)*math.sin(b):.0f}','#CDB072',9)
    s.a('</g>')
    # algas y coral en las orillas
    for x,h,c in ((40,520,'#1E7A55'),(110,360,'#2A9668'),(1165,560,'#1E7A55'),(1095,340,'#3BB273')): s.ln(f'M{x} 800 q46 {-h*.25:.0f} 0 {-h*.5:.0f} t0 {-h*.5:.0f}',c,26,1)
    for x,z,c in ((215,1,'#E4573D'),(985,.9,'#E98BA6')): s.ln(f'M{x} 800 V{800-150*z:.0f} M{x} {800-50*z:.0f} q{-60*z:.0f} -10 {-62*z:.0f} {-80*z:.0f} M{x} {800-70*z:.0f} q{60*z:.0f} -10 {62*z:.0f} {-85*z:.0f}',c,24,1)
    # pez globo
    s.a('<g transform="translate(610 440) rotate(8)">')
    s.a('<g filter="url(#s3)"><path d="M-190 -8 L-318 -92 Q-292 0 -318 88Z" fill="#E8B23E"/><path d="M-60 -120 Q-110 -205 -175 -190 Q-150 -130 -128 -92Z" fill="#E8B23E"/><path d="M-215 0 C-150 -118 -20 -152 90 -128 C180 -108 232 -50 238 0 C232 72 170 128 60 138 C-50 146 -150 92 -215 0Z" fill="#8C7748"/></g>')
    s.p('M-215 0 C-100 40 90 52 238 6 C230 74 170 128 60 138 C-50 146 -150 92 -215 0Z','#FBF6E6',0)
    for x,y,r in ((-120,-30,10),(-80,-68,13),(-40,-20,11),(-20,-92,12),(20,-50,14),(50,-104,11),(-150,0,8),(72,-8,10),(100,-80,9),(-86,-4,8),(0,8,9)): s.c(x,y,r,'#FFFFFF',0)
    s.p('M-10 20 C-90 0 -140 50 -126 108 C-80 118 -20 90 -10 20Z','#F2C85A',1); [s.ln(f'M-22 34 L{x} {y}','#C99227',4) for x,y in ((-112,62),(-108,86),(-86,100))]
    s.c(150,-42,38,'#FFFFFF',0); s.c(158,-40,23,'#1B2433',0); s.c(166,-49,8,'#FFFFFF',0)
    s.ln('M206 34 q22 10 34 -6','#7A4A32',9); s.c(150,26,20,'#F2A08A',0,13); s.a('</g>')
    for x,y,r in ((905,390,20),(945,310,30),(900,235,16),(970,190,22)): s.a(f'<circle cx="{x}" cy="{y}" r="{r}" fill="#DFF8F2" opacity=".3"/><circle cx="{x}" cy="{y}" r="{r}" fill="none" stroke="#DFF8F2" stroke-width="5" opacity=".7"/>')
    return s
@d
def carrito():
    s=A(91); s.fondo('#F6D9A0','#F2BE7A','#E89A5B')
    # anaqueles de la tienda
    r=s.r; cs=['#D9482B','#2F8F8A','#F2B632','#3F6FB0','#F4E3BE','#8A5AA8','#5FA052']
    for lado in (0,1):
        x0=-30 if not lado else 800
        s.q(x0,150,430,900,'#8A5230',10,3); s.q(x0+16,166,398,868,'#6B3D22',6,0)
        for f in range(4):
            y=370+f*215; x=x0+34
            while x<x0+392:
                w=r.choice([44,54,64]); hh=r.choice([92,112,134]); c=r.choice(cs); k=r.choice([0,1,2])
                if x+w>x0+402: break
                if k==0: s.q(x,y-hh,w,hh,c,6,1); s.q(x+7,y-hh*.66,w-14,hh*.3,'#FFF6E0',4,0)
                elif k==1: s.q(x,y-hh*.8,w,hh*.8,c,14,1); s.q(x,y-hh*.52,w,hh*.24,'#FFF6E0',0,0); s.c(x+w/2,y-hh*.8,w/2,'#E6EAF0',0,7)
                else: s.p(f'M{x} {y} V{y-hh*.6:.0f} q2 -16 {w*.3:.0f} -20 V{y-hh} h{w*.4:.0f} V{y-hh*.6-20:.0f} q{w*.3-2:.0f} 4 {w*.3:.0f} 20 V{y}Z',c,1); s.q(x+5,y-hh*.42,w-10,hh*.22,'#FFF6E0',3,0)
                x+=w+10
            s.q(x0+10,y,410,22,'#B9743F',4,2)
    # letrero propio y lamparas
    s.ln('M470 0 V88 M730 0 V88','#6B3D22',7); s.q(420,86,360,120,'#2F6F6A',20,3); s.t(600,168,'ESTRENO 1937',44,'#FFF1D0')
    # piso
    s.p('M-20 1050 H1220 V1620 H-20Z','#F4E3BE',2)
    for i in range(-7,9):
        s.a(f'<path d="M{600+i*92} 1050 L{600+i*250} 1600 L{600+i*250+125} 1600 L{600+i*92+46} 1050Z" fill="#D98A5A" opacity=".45"/>')
    # idea: la silla plegable
    for x,y,q in ((604,548,13),(600,506,20)): s.c(x,y,q,'#FFFFFF',1)
    s.c(600,352,142,'#FFFFFF',2,118)
    s.ln('M548 424 L640 292 M652 424 L560 292','#8A5230',13); s.ln('M556 300 H644','#8A5230',18); s.q(540,352,120,18,'#D9482B',8,1); s.q(560,268,80,26,'#D9482B',8,1)
    # el que no quiere carrito
    s.gente(196,1330,1.22,'#E0A878','#3F6FB0','#5A3420','#26324F',-8,-28)
    s.a('<g transform="translate(290 1118) rotate(6)" filter="url(#s2)"><path d="M-74 0 Q0 -150 74 0" fill="none" stroke="#8A5230" stroke-width="14"/><path d="M-92 0 H92 L70 104 H-70Z" fill="#C98A48"/><path d="M-86 34 H86 M-78 70 H78" stroke="#8A5230" stroke-width="7"/></g>')
    s.c(262,1106,25,'#D9482B',0); s.c(312,1102,28,'#5FA052',0); s.q(280,1050,26,62,'#F4E3BE',10,1,-8)
    s.a('<g filter="url(#s2)" transform="translate(212 742)"><rect x="-150" y="-62" width="300" height="104" rx="34" fill="#fff"/><path d="M-30 38 L-18 78 L14 38Z" fill="#fff"/></g>'); s.t(212,742,'¡Yo puedo!',46,'#26324F')
    # la que lo empuja feliz
    s.gente(965,1420,1.32,'#B9764A','#D9482B','#2B1B17','#26324F',86,24,1,None,0,'chongo')
    s.a('<g transform="translate(-78 0)">')
    # el carrito: marco de silla, dos canastas y cuatro ruedas
    s.ln('M846 1046 L560 1400 M486 1190 L812 1400','#7E8794',20,2); s.ln('M846 1046 L786 1046','#7E8794',20,1); s.ln('M790 1046 H850','#D9482B',26,1)
    s.ln('M560 1400 H812','#7E8794',16,1)
    for x,y in ((574,1424),(800,1424)): s.c(x,y,38,'#2A2F3A',2); s.c(x,y,16,'#C9D1DC',0)
    def canasta(x,y,w,h):
        s.p(f'M{x} {y} H{x+w} L{x+w-34} {y+h} H{x+34}Z','#E6EAF0',2,'opacity=".96"')
        for i in range(1,9): k=i/9; s.ln(f'M{x+w*k:.0f} {y+6} L{x+34+(w-68)*k:.0f} {y+h-4}','#98A2B0',5)
        for j in (1,2): k=j/3; s.ln(f'M{x+34*k:.0f} {y+h*k:.0f} H{x+w-34*k:.0f}','#98A2B0',5)
        s.ln(f'M{x-4} {y} H{x+w+4}','#7E8794',15,1)
    # lo comprado
    s.q(500,1000,78,130,'#F2B632',8,2,-6); s.q(510,1040,56,40,'#FFF6E0',4,0,-6); s.p('M600 1130 V1010 q0 -20 18 -26 V952 h30 V984 q18 6 18 26 V1130Z','#FFFFFF',2); s.q(604,1040,60,40,'#3F8FD2',4,0)
    s.a('<g transform="translate(712 1062) rotate(28)" filter="url(#s2)"><rect x="-26" y="-108" width="52" height="190" rx="26" fill="#D99A50"/><path d="M-14 -74 L14 -58 M-14 -34 L14 -18 M-14 6 L14 22" stroke="#A9692C" stroke-width="7" stroke-linecap="round"/></g>')
    s.c(566,1118,36,'#D9482B',2); s.ln('M566 1086 q4 -16 16 -20','#5B7A2E',7); s.c(672,1118,34,'#5FA052',2)
    canasta(470,1128,320,120)
    s.c(600,1296,30,'#F2A03A',2); s.c(660,1298,30,'#F2A03A',2); s.q(700,1246,52,70,'#8A5AA8',8,2,6); canasta(520,1306,264,82)
    s.a('</g>'); s.c(744,1054,21,'#B9764A',1)
    return s

@d
def monedas():
    s=A(57); s.fondo('#2B1E55','#5A2F7A','#B5487A'); r=s.r
    s.rayos(600,640,'#FFD98A',20,1500,.13)
    # foquitos del local
    s.ln('M-20 120 Q300 250 600 130 T1220 120','#1C1438',8)
    for i in range(13):
        x=20+i*97; k=x/600 if x<600 else (x-600)/600; y=(130+120*math.sin(k*math.pi)*(.52 if x<600 else -.45))
        s.a(f'<circle cx="{x}" cy="{y+34:.0f}" r="44" fill="#FFE9A8" opacity=".2"/>'); s.c(x,round(y+34),21,['#FFD23F','#FF8A5A','#7FE0D0'][i%3],1)
    # piso
    s.p('M-20 1180 H1220 V1620 H-20Z','#E9B45E',2)
    for i in range(-8,10): s.a(f'<path d="M{600+i*110} 1180 L{600+i*250} 1600 L{600+i*250+125} 1600 L{600+i*110+55} 1180Z" fill="#C9803A" opacity=".45"/>')
    # la máquina: caja de madera inventada
    s.p('M352 330 L402 268 H798 L848 330 V1330 H352Z','#7A4526',3); s.p('M352 330 L402 268 H798 L848 330Z','#9A5C34',1)
    s.q(378,352,444,952,'#B9743F',14,1)
    for y in (372,1010,1120,1230): s.ln(f'M392 {y} H808','#9A5C34',5)
    s.q(404,384,392,330,'#2A2440',34,2); s.q(430,410,340,278,'#0F1626',46,0)
    for k in range(7): s.q(596,424+k*37,8,20,'#8FA2B8',0,0)
    s.q(462,452,16,82,'#F6F8FC',3,0); s.q(722,560,16,82,'#F6F8FC',3,0); s.q(664,520,18,18,'#F6F8FC',2,0)
    for k in (1,2,3): s.a(f'<rect x="{664-k*32}" y="{520-k*13}" width="18" height="18" rx="2" fill="#F6F8FC" opacity="{.42-k*.1:.2f}"/>')
    s.p('M446 430 Q540 414 610 422 L470 640 Q440 560 446 430Z','#FFFFFF',0,'opacity=".07"')
    # tablero con dos perillas
    s.p('M364 742 H836 L858 838 H342Z','#D9482B',2)
    for x in (470,730): s.c(x,790,42,'#2A2440',2,34); s.c(x,782,34,'#F4E3BE',0,27); s.ln(f'M{x} 780 L{x+18} 764','#2A2440',7)
    s.q(566,770,68,38,'#F2B632',8,1); s.q(594,776,12,26,'#2A2440',5,0)
    # puerta abierta y hueco
    s.q(452,880,296,300,'#1A1226',10,0); s.p('M748 880 L884 846 V1214 L748 1180Z','#9A5C34',2); s.c(860,1034,13,'#F2B632',1)
    def mon(x,y,q,sm=1,rot=0):
        s.a(f'<g transform="translate({x:.0f} {y:.0f}) rotate({rot:.0f})" {"filter=%curl(#s1)%c"%(34,34) if sm else ""}><ellipse rx="{q}" ry="{q*.86:.0f}" fill="#E0962A"/><ellipse cy="-3" rx="{q*.92:.0f}" ry="{q*.76:.0f}" fill="#FFCF4A"/><ellipse cy="-3" rx="{q*.6:.0f}" ry="{q*.48:.0f}" fill="none" stroke="#E0962A" stroke-width="5"/></g>')
    # envase de leche repleto
    s.p('M508 1010 H692 V1180 H508Z','#FFFFFF',2); s.p('M508 1010 L482 960 L520 978Z M692 1010 L718 960 L680 978Z','#DDE6F2',1); s.q(508,1070,184,76,'#3F8FD2',0,0); s.t(600,1126,'LECHE',50,'#FFFFFF')
    for f,n in ((0,6),(1,5),(2,4),(3,2)):
        for i in range(n): mon(600+(i-(n-1)/2)*36,1004-f*30,25,1,r.uniform(-20,20))
    # cascada de monedas
    for i in range(46):
        k=i/46; mon(600+(r.random()-.5)*(150+k*330),1192+k*190+r.uniform(-14,14),27,1,r.uniform(-28,28))
    for x,y in ((430,1130),(520,900),(655,915),(770,1120),(400,1230)): mon(x,y,24,1,r.uniform(-30,30))
    # el ingeniero, sorprendido
    s.gente(1010,1440,1.35,'#E0A878','#2F8F8A','#5A3420','#26324F',128,22)
    s.c(1010,983,30,'#E0A878',0,13); s.c(1010,988,17,'#7A2E22',0,20)
    for x in (984,1036): s.a(f'<circle cx="{x}" cy="948" r="26" fill="none" stroke="#2A2440" stroke-width="6"/>')
    s.ln('M1010 948 h0','#2A2440',6)
    # los que esperan turno
    s.gente(104,1390,1.12,'#B9764A','#F2B632','#2B1B17','#5A2F7A',0,6,1,None,0,'largo'); s.gente(262,1470,1.22,'#8A5636','#D9482B','#1C1210','#26324F',12,118)
    mon(338,1206,28)
    s.a('<g filter="url(#s2)" transform="translate(232 812)"><rect x="-172" y="-70" width="344" height="116" rx="36" fill="#fff"/><path d="M-6 42 L10 92 L42 42Z" fill="#fff"/></g>'); s.t(232,826,'¡Sigo yo!',56,'#2A2440')
    return s
