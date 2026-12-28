from arte import A
import math
D={}
def d(f): D[f.__name__.replace('_','-')]=f; return f
@d
def paricutin():
    s=A(3); s.fondo('#2B1240','#7E2346','#E8632E','#F9B04A'); s.estrellas(50,500)
    for x,y,z,c in ((600,210,3.2,'#4A2140'),(330,330,2.3,'#5C2747'),(880,350,2.5,'#6B2C4A'),(610,430,2.0,'#8A3A50')): s.nube(x,y,z,c)
    for i in range(26):
        a=s.r.uniform(-2.3,-.85); L=s.r.uniform(150,470); s.ln(f'M600 640 Q{600+math.cos(a)*L*.7:.0f} {640+math.sin(a)*L*1.2:.0f} {600+math.cos(a)*L*1.25:.0f} {640+math.sin(a)*L*.7:.0f}','#FFC24A' if i%2 else '#FF7A2E',s.r.choice([7,10,14]))
    s.p('M520 640 Q600 610 680 640 L1010 1210 L190 1210Z','#3A1B2E',3); s.p('M520 640 Q600 665 680 640 L700 676 Q640 720 620 900 Q600 980 585 860 Q570 720 500 676Z','#FF8A2B',1); s.p('M556 646 Q600 658 644 646 Q620 720 606 830 Q592 720 556 646Z','#FFE07A',0)
    s.loma(1130,26,'#5A2B22'); s.loma(1240,20,'#7A3B22')
    for fila,(y,h,n) in enumerate(((1330,190,9),(1470,250,8),(1640,330,7))):
        for i in range(n):
            x=i*1300/n-20+fila*40
            if fila==2 and 380<x<760: continue
            c=('#4F7A35','#5F9440','#79AF4B')[fila]; s.planta(x,y,h,c,5,20)
    s.gente(600,1540,1.05,ropa='#F4EBD8',pant='#EADFC6',brazo=130,brazo2=60,gorro='sombrero',espalda=1); return s
@d
def monarca():
    s=A(5); s.fondo('#F9D88F','#F3A85A','#C9643C'); s.sol(880,300,120,'#FFF2C2')
    for y,c in ((760,'#A95A3C'),(900,'#7F4A36'),(1050,'#56402F')): s.loma(y,60,c)
    for x,h in ((120,900),(330,700),(1010,980),(1140,760)):
        for k in range(6): w=70+k*34; yy=1500-h+k*h*.15; s.p(f'M{x} {yy} L{x+w} {yy+h*.22} L{x-w} {yy+h*.22}Z',('#2F4A38','#38583F')[k%2],1)
    def mar(x,y,z,r):
        s.a(f'<g transform="translate({x} {y}) rotate({r}) scale({z})" filter="url(#s2)">')
        for k in (-1,1): s.a(f'<g transform="scale({k} 1)"><path d="M6 -6 C50 -120 170 -140 178 -96 C182 -50 110 6 10 10Z" fill="#1B1310"/><path d="M22 -16 C60 -100 142 -116 150 -88 C152 -56 90 -10 22 -4Z" fill="#F07A1E"/><path d="M8 4 C70 -4 128 22 112 74 C92 116 26 78 6 22Z" fill="#1B1310"/><path d="M20 14 C66 8 104 30 92 62 C76 86 36 62 20 26Z" fill="#F79A35"/><path d="M22 -14 L120 -96 M24 -10 L146 -70 M24 -8 L112 -34 M24 18 L78 74 M24 14 L96 44" stroke="#1B1310" stroke-width="6"/><circle cx="160" cy="-108" r="5" fill="#fff"/><circle cx="170" cy="-84" r="5" fill="#fff"/><circle cx="104" cy="80" r="4" fill="#fff"/></g>')
        s.a('<ellipse cx="0" cy="8" rx="9" ry="46" fill="#1B1310"/><path d="M-3 -36 Q-20 -80 -34 -86 M3 -36 Q20 -80 34 -86" stroke="#1B1310" stroke-width="4" fill="none"/></g>')
    mar(560,760,2.3,-14)
    for x,y,z,r in ((250,420,.9,24),(960,620,.8,-30),(860,1010,1.05,18),(220,1010,.85,-20),(620,330,.6,8),(420,210,.42,-20),(740,180,.36,20),(560,1220,.7,34),(1060,1240,.6,-14),(330,1330,.55,12),(120,640,.5,-34),(1080,420,.4,20)): mar(x,y,z,r)
    return s
@d
def cacao():
    s=A(7); s.fondo('#0F6B5E','#157C68','#0B4B45'); s.rayos(600,700,'#1FA083',16,1500,.22)
    s.q(-20,1180,1240,460,'#8C3B22',0,2)
    for i in range(16): s.q(i*80-10,1180,40,460,'#A34A2A' if i%2 else '#7A3320',0,0)
    s.p('M190 1130 Q600 1440 1010 1130 L930 1400 Q600 1530 270 1400Z','#C6702F',3); s.c(600,1130,412,'#7A3B1D',1,96)
    for i in range(70):
        a=s.r.uniform(0,6.28); q=math.sqrt(s.r.random()); s.c(600+q*370*math.cos(a),1105+q*74*math.sin(a)-30*(1-q),34,s.r.choice(['#5A2A18','#6E3520','#4A2114','#80432A']),1,23,s.r.uniform(-60,60))
    s.a('<g transform="translate(600 620) rotate(-24)" filter="url(#s3)"><path d="M-360 0 C-250 -190 180 -200 350 -20 C370 0 370 16 350 30 C180 200 -250 180 -360 0Z" fill="#D9612B"/><path d="M-330 -10 Q0 -150 330 -6 M-340 4 Q0 -60 345 8 M-335 10 Q0 90 335 18 M-300 30 Q0 170 300 40" stroke="#A8401C" stroke-width="13" fill="none"/><path d="M-250 0 C-160 -110 110 -112 230 -6 C120 104 -160 104 -250 0Z" fill="#FBEBD2"/></g>')
    for i in range(9): x=-190+i*46; s.a(f'<g transform="translate(600 620) rotate(-24)"><ellipse cx="{x}" cy="{-30 if i%2 else 28}" rx="36" ry="27" fill="#F6D9B8" stroke="#D8A97A" stroke-width="5"/></g>')
    s.a('<g filter="url(#s2)" transform="translate(180 990) rotate(-12)"><path d="M-110 -40 L110 -40 L130 50 L-130 50Z" fill="#E9D08F"/><path d="M-110 -40 L-60 -70 L60 -70 L110 -40Z" fill="#F5E3AE"/><path d="M-20 -72 L-14 50 M30 -72 L34 50" stroke="#B9963F" stroke-width="8"/></g>')
    for x,y,r in ((960,300,20),(1050,420,-30),(150,360,40),(260,210,-10)): s.hoja(x,y,260,60,r+90,'#2C9A6A','#177A55',2)
    return s
@d
def chicle():
    s=A(9); s.fondo('#F7C6CF','#F29BB0','#D9658B'); s.rayos(600,760,'#FFFFFF',20,1500,.16)
    s.q(-20,1260,1240,400,'#4A2A58',0,2)
    s.a('<g filter="url(#s3)" transform="translate(600 800)"><circle r="350" fill="#2A2233"/><circle r="232" fill="#F7F1E6"/>')
    for i in range(28): a=i*2*math.pi/28; s.a(f'<rect x="-22" y="-372" width="44" height="54" rx="8" fill="#2A2233" transform="rotate({i*360/28})"/>')
    s.a('<circle r="206" fill="#E94F7C"/><circle r="206" fill="none" stroke="#fff" stroke-width="8"/>')
    for i in range(10): s.a(f'<rect x="-10" y="-200" width="20" height="150" rx="8" fill="#F98FAF" transform="rotate({i*36})"/>')
    s.a('<circle r="62" fill="#2A2233"/><circle r="30" fill="#F7C6CF"/></g>')
    s.p('M250 1090 Q300 1180 260 1290 Q330 1360 400 1290 Q440 1220 420 1130 Q520 1190 560 1150 Q600 1270 590 1330 Q660 1400 730 1330 Q750 1240 770 1140 Q860 1180 930 1080 Q800 1230 600 1210 Q380 1200 250 1090Z','#FF9DBB',2)
    for i,(x,r) in enumerate(((180,-14),(420,6),(720,-5),(980,12))): s.q(x-70,1400,240,74,('#FFE3EA','#FFF3D6','#D7F1E4','#FFE3EA')[i],14,2,r); s.q(x-40,1414,180,46,('#E94F7C','#F2A32C','#2E9E77','#7A54B8')[i],10,0,r)
    return s
@d
def vainilla():
    s=A(11); s.fondo('#0E3B3C','#17605A','#3F9C77'); s.sol(930,280,110,'#FFF0B8','#FFE9A8')
    for i in range(22): s.hoja(s.r.uniform(-60,1260),s.r.uniform(0,1600),s.r.uniform(240,420),s.r.uniform(40,80),s.r.uniform(0,360),s.r.choice(['#1D6E58','#2A8163','#14544B']),None,1)
    s.ln('M150 1640 C260 1250 80 1000 330 760 S560 380 420 -40','#5DA44A',34,2)
    for x,y,r in ((210,1180,-160),(300,820,-20),(430,560,-170),(470,260,-15),(170,1420,-10)): s.hoja(x,y,300,70,r,'#6DBB55','#4C8E3D',2)
    for r in (0,72,144,216,288): s.hoja(720,640,330,74,r-90,'#F7F0C4','#D9C978',2)
    s.p('M720 640 C600 660 590 830 720 880 C850 830 840 660 720 640Z','#F6D95B',2); s.p('M720 680 C660 700 660 790 720 820 C780 790 780 700 720 680Z','#E8A32E',1); s.ln('M720 660 L720 740','#FFF9DA',22,1)
    s.ln('M1010 940 L760 740','#8A5A2E',12,2); s.gente(1010,1500,1.35,piel='#6B3F28',ropa='#F2E7CF',pant='#8D6B47',pelo='#1A100C',brazo=150,brazo2=20)
    for i in range(5): s.ln(f'M{420+i*46} 1180 q-20 170 {10+i*4} 330','#4B2A17' if i%2 else '#5F3720',24,2)
    return s
@d
def metro():
    s=A(13); s.fondo('#FFB03A','#FF8A2A'); s.q(-20,980,1240,700,'#3B3F52',0,2); s.q(-20,980,1240,40,'#FFD15C',0,0)
    cs=['#E6397E','#1D79C2','#8E9A2F','#29A6A6','#F2C21B','#C2352B','#8B4BA8','#2C9C5A','#F07A1E']
    ic=['<path d="M0 -44 L44 34 L-44 34Z"/>','<path d="M-46 10 q46 -70 92 0 q-46 50 -92 0"/>','<path d="M-14 46 V0 H-44 L0 -48 L44 0 H14 V46Z"/>','<path d="M-46 30 q14 -80 46 -80 q32 0 46 80Z"/>','<circle r="24"/><path d="M0 -52 V-34 M0 34 V52 M-52 0 H-34 M34 0 H52 M-37 -37 L-25 -25 M25 25 L37 37 M37 -37 L25 -25 M-25 25 L-37 37" stroke="#fff" stroke-width="10"/>','<path d="M-46 36 V-6 H-22 V-26 H-8 V-46 H8 V-26 H22 V-6 H46 V36Z"/>','<path d="M0 46 C-60 0 -40 -46 0 -18 C40 -46 60 0 0 46Z"/>','<path d="M-8 48 V16 C-54 20 -44 -52 0 -50 C44 -52 54 20 8 16 V48Z"/>','<path d="M-48 14 q20 -26 40 0 t40 0 l14 0 v22 h-94z M-20 -10 l30 -34 l10 34z"/>']
    for i in range(9):
        x=170+(i%3)*290;y=130+(i//3)*270; s.q(x,y,240,230,cs[i],48,2,(-4,2,3)[i%3]); s.a(f'<g transform="translate({x+120} {y+115}) scale(1.55)" fill="#fff">{ic[i]}</g>')
    s.a('<g filter="url(#s3)"><path d="M-40 1090 H1010 Q1130 1090 1160 1250 L1180 1420 H-40Z" fill="#F26A1B"/><path d="M-40 1300 H1166 L1180 1420 H-40Z" fill="#D9530F"/></g>')
    for x in (30,300,570): s.q(x,1140,210,120,'#BFE3EE',18,0)
    s.p('M850 1140 H990 Q1060 1144 1084 1262 H850Z','#BFE3EE',0)
    for x,c in ((90,'#B9764A'),(180,'#8A5232'),(380,'#D29A6B'),(640,'#B9764A'),(720,'#8A5232')): s.c(x,1222,28,c,0); s.q(x-34,1240,68,20,'#26324F',8,0)
    for x in (120,360,640,900,1060): s.c(x,1430,46,'#1E2233',1); s.c(x,1430,18,'#8D93A8',0)
    s.q(-20,1476,1240,24,'#9AA0B4',0,1); return s
@d
def hule():
    s=A(15); s.fondo('#1C2B52','#3D4F7A','#F2A65A'); s.sol(600,560,170,'#FFE2A0')
    for y,c in ((820,'#2E5B4A'),(930,'#23493D')): s.loma(y,50,c,7)
    for k in range(5): s.q(70+k*46,1130-k*78,330-k*46*1.2,84,('#C9A171','#B98F60')[k%2],4,1); s.q(1200-70-k*46-(330-k*46*1.2),1130-k*78,330-k*46*1.2,84,('#C9A171','#B98F60')[k%2],4,1)
    s.q(-20,1200,1240,440,'#D9A766',0,2)
    for x in (410,790): s.a(f'<g filter="url(#s2)" transform="translate({x} 800)"><circle r="78" fill="#E0BE8C"/><circle r="40" fill="#3A2B2A"/></g>')
    s.ln('M200 1500 Q330 700 600 640 T960 1460','#FFF3D0',7,0,'stroke-dasharray="4 30"')
    s.c(600,640,118,'#3A2320',3)
    for a in range(0,180,30): s.a(f'<ellipse cx="600" cy="640" rx="112" ry="38" fill="none" stroke="#6B4238" stroke-width="11" transform="rotate({a} 600 640)"/>')
    s.gente(260,1500,1.35,piel='#A5653C',ropa='#C0392B',pant='#A5653C',brazo=150,brazo2=95); s.gente(960,1500,1.35,piel='#8A5232',ropa='#1E8A7A',pant='#8A5232',brazo=100,brazo2=155)
    for x in (260,960): s.p(f'M{x-60} 910 q-40 -90 10 -130 M{x} 900','none',0); s.hoja(x-10,925,130,22,-110,'#3BB273',None,1); s.hoja(x+6,922,140,22,-80,'#F2B632',None,1); s.hoja(x+20,928,120,22,-50,'#E4573D',None,1)
    return s
@d
def cuadritos():
    s=A(17); s.fondo('#0B1026','#141C3F','#1B2A5C'); s.estrellas(40,1500,'#6FE3C0')
    s.q(150,250,900,860,'#C9BFA6',46,3); s.q(150,1080,900,130,'#B5AA8E',30,2); s.q(230,330,740,690,'#06140F',40,1)
    G='#7CFFB5'; b=68
    def pz(x,y,cel,c=G):
        for i,j in cel: s.t(x+i*b+34,y+j*b+52,'[ ]',56,c,700,'DejaVu Sans Mono,monospace')
    pz(420,360,[(0,0),(1,0),(1,1),(2,1)]); pz(660,560,[(0,0),(0,1),(0,2),(1,2)],'#B9FFD6')
    pz(260,890,[(0,0),(0,1),(1,1),(2,1),(3,1),(3,0),(4,1),(6,1),(7,1),(8,1),(9,1),(8,0),(9,0)],'#4FD694')
    for y in range(350,1010,14): s.a(f'<rect x="230" y="{y}" width="740" height="4" fill="#000" opacity=".22"/>')
    for i in range(4): s.c(830+i*50,1145,15,('#E4573D','#F2B632','#3BB273','#6B6453')[i],1)
    s.p('M100 1330 H1100 L1180 1560 H20Z','#D8CFB8',3)
    for f in range(4):
        for k in range(14): s.q(140+k*66-f*12,1350+f*48,54+f,34,'#F4EEDC' if (k*f)%5 else '#E4573D',8,1)
    return s
@d
def ladrillo():
    s=A(19); s.fondo('#8FD3F0','#CDEFFB'); s.nube(260,240,1.3); s.nube(930,360,1.0)
    def br(x,y,n,c,o,l):
        w=n*96
        for k in range(n): s.a(f'<path d="M{x+18+k*96} {y+6} v-26 a30 11 0 0 1 60 0 v26z" fill="{o}"/><ellipse cx="{x+48+k*96}" cy="{y-20}" rx="30" ry="11" fill="{l}"/>')
        s.q(x,y,w,112,c,6,1); s.q(x+8,y+8,w-16,14,l,6,0,0,'opacity=".6"')
    C=[('#E23B2E','#B92B20','#F26A5C'),('#F7C325','#D9A40F','#FFDD6B'),('#1F7FD1','#155E9E','#57A8EA'),('#2EA65A','#1F7D42','#5CC983'),('#F28A1E','#C96B0B','#FFAF5C')]
    filas=[(60,[4,3,4]),(108,[2,4,4]),(156,[4,2,3]),(252,[3,4]),(252,[4,2]),(348,[4]),(396,[3]),(444,[2])]
    s.loma(1490,16,'#4DB36A',3)
    for j in range(len(filas)-1,-1,-1): pass
    for j,(x0,ns) in enumerate(filas):
        x=x0; y=1470-(j+1)*112
        for k,n in enumerate(ns): br(x,y,n,*C[(j*2+k)%5]); x+=n*96
    s.a('<g transform="rotate(14 560 330)">'); br(420,300,3,*C[0]); s.a('</g>'); s.ln('M560 470 v70 M520 500 l40 44 l40 -44','#12234A',14,0); s.gente(1010,1510,1.05,ropa='#F28A1E',pant='#1F5FA8',brazo=165,brazo2=30); return s
@d
def patitos():
    s=A(21); s.fondo('#24365F','#3F6C97','#8CC6D6'); s.nube(300,200,2.0,'#4A6289'); s.nube(900,280,2.3,'#5A7499')
    s.a('<g filter="url(#s2)" transform="translate(860 560) rotate(-7)"><path d="M-300 0 H300 L240 120 H-240Z" fill="#B23A2B"/><path d="M-300 0 H300 L290 24 H-290Z" fill="#F4EEDC"/><rect x="180" y="-150" width="90" height="150" fill="#F4EEDC"/><rect x="200" y="-130" width="50" height="26" fill="#24365F"/>')
    for i in range(5): s.a(f'<rect x="{-260+i*84}" y="{-56}" width="78" height="54" fill="{("#F2A32C","#2E9E77","#1F7FD1","#E4573D","#F2A32C")[i]}"/>')
    s.a('<rect x="-220" y="-112" width="78" height="54" fill="#1F7FD1"/><rect x="-50" y="-112" width="78" height="54" fill="#E4573D"/></g>')
    s.q(420,560,110,76,'#2E9E77',4,2,34)
    def pa(x,y,z,f=1,r=0,c='#FFD23C'): s.a(f'<g transform="translate({x} {y}) rotate({r}) scale({z*f} {z})" filter="url(#s2)"><path d="M-120 -10 Q-150 -70 -90 -52 Q-40 -30 10 -46 Q-10 -140 60 -146 Q128 -140 120 -72 Q116 -44 98 -30 Q120 60 20 72 Q-100 76 -120 -10Z" fill="{c}"/><path d="M112 -104 Q170 -104 172 -84 Q140 -66 108 -78Z" fill="#F0762B"/><circle cx="82" cy="-104" r="11" fill="#1D1A20"/><path d="M-60 0 Q-10 -30 30 6 Q-10 50 -60 0Z" fill="#F2B414"/></g>')
    cs=['#2C6E93','#235A80','#1A466A','#123455']
    s.olas(690,cs[0],190,40); pa(230,720,.5,1,-8); pa(620,735,.45,-1,6); pa(1010,740,.42,1,4)
    s.olas(840,cs[1],220,46,2,60); pa(150,900,.8,1,-10); pa(840,900,.85,-1,8,)
    s.olas(1050,cs[2],250,56,2,-40); pa(560,1080,1.6,1,-5); s.olas(1290,cs[3],280,60,3,80); pa(200,1400,1.05,1,8); pa(960,1420,1.2,-1,-6); s.olas(1520,'#0C2542',260,46,3); return s
@d
def eiffel():
    s=A(23); s.fondo('#F6B6A0','#F9D9B0','#FFF0D2'); s.sol(860,420,120,'#FFF6DA','#FFFFFF')
    for r in (150,240,330,420): s.a(f'<path d="M{600-r} {250} A{r} {r} 0 0 1 {600-r*.5:.0f} {250-r*.866:.0f} M{600+r} 250 A{r} {r} 0 0 0 {600+r*.5:.0f} {250-r*.866:.0f}" stroke="#D9482B" stroke-width="14" fill="none" opacity="{1-r/520:.2f}" stroke-linecap="round"/>')
    s.nube(240,560,1.2,'#FFFFFF'); s.nube(1010,680,.9,'#FFFFFF')
    x=-20
    while x<1220: h=s.r.uniform(120,240); w=s.r.uniform(80,130); s.q(x,1290-h,w,420,s.r.choice(['#C98F7B','#B97F70','#D8A48C']),0,1); s.p(f'M{x-6} {1290-h} L{x+16} {1250-h} H{x+w-16} L{x+w+6} {1290-h}Z','#6D5A6B',1); x+=w
    c='#4A3646'; s.ln('M600 180 V320','#4A3646',12,1)
    s.g(3); s.a(f'<path d="M588 300 H612 C622 620 660 860 720 1010 H480 C540 860 578 620 588 300Z" fill="{c}"/><path d="M470 1010 H730 L744 1050 H456Z" fill="{c}"/><path d="M462 1050 C420 1200 350 1330 250 1450 H420 C470 1330 540 1280 600 1280 C660 1280 730 1330 780 1450 H950 C850 1330 780 1200 738 1050Z" fill="{c}"/><path d="M400 1230 H800 L812 1262 H388Z" fill="#5E4759"/><path d="M560 640 H640 L646 664 H554Z" fill="#5E4759"/>'); s.f()
    for y in range(700,1000,60): w=20+(y-640)*.2; s.ln(f'M{600-w} {y} L{600+w} {y+50} M{600+w} {y} L{600-w} {y+50}','#F9D9B0',5)
    for y in range(1070,1220,50): w=100+(y-1050)*.55; s.ln(f'M{600-w} {y} L{600-w+90} {y+44} M{600-w+90} {y} L{600-w-10} {y+44} M{600+w} {y} L{600+w-90} {y+44} M{600+w-90} {y} L{600+w+10} {y+44}','#F9D9B0',5)
    s.loma(1450,10,'#5C8A58',4); s.gente(240,1560,.62,ropa='#1F5FA8',brazo=20,cabello='chongo',falda=1); s.gente(880,1560,.62,ropa='#D9482B',brazo2=150); return s
@d
def jeans():
    s=A(25); s.fondo('#24457A','#1B3563')
    for i in range(-20,40): s.a(f'<path d="M{i*60} 0 L{i*60-900} 1600" stroke="#3A62A0" stroke-width="10" opacity=".35"/>')
    s.p('M90 300 H1110 V1050 L600 1360 L90 1050Z','#2C559A',3); s.ln('M130 340 H1070 V1028 L600 1312 L130 1028Z','#F2A33A',11,0,'stroke-dasharray="34 18"'); s.ln('M160 370 H1040 V1012 L600 1278 L160 1012Z','#F2A33A',9,0,'stroke-dasharray="34 18"')
    s.ln('M160 640 Q380 820 600 700 Q820 820 1040 640','#F2A33A',11,0,'stroke-dasharray="34 18"')
    for x,y in ((140,330),(1060,330)): s.c(x,y,58,'#B5652A',2); s.c(x,y,44,'#D98A45',0); s.c(x,y,20,'#8E4A1B',1); s.c(x-12,y-14,9,'#FFD9A8',0)
    s.a('<g filter="url(#s3)" transform="translate(560 560) rotate(38)"><rect x="-34" y="-20" width="68" height="560" rx="26" fill="#A66A38"/><rect x="-26" y="0" width="16" height="520" rx="8" fill="#C98B52"/><path d="M-170 -130 H110 Q170 -120 190 -60 L110 -20 H-170Z" fill="#8D96A8"/><path d="M-170 -130 H110 Q150 -122 166 -100 H-170Z" fill="#B9C2D2"/></g>')
    for x,y in ((250,1470),(420,1520),(900,1480),(1040,1400)): s.c(x,y,44,'#D98A45',2); s.c(x,y,18,'#8E4A1B',1)
    s.ln('M-20 1420 Q300 1300 520 1450 T1220 1300','#F2A33A',9,1); return s
@d
def intento40():
    s=A(27); s.fondo('#0D1B3E','#1E3E78','#4E86B8'); s.estrellas(70,800); s.c(980,240,120,'#F4EBD0',2); s.c(945,215,24,'#DDD0AC',0); s.c(1010,280,16,'#DDD0AC',0)
    s.a('<g filter="url(#s3)"><path d="M600 170 Q720 330 720 560 V1060 H480 V560 Q480 330 600 170Z" fill="#D7DEE8"/><path d="M600 170 Q720 330 720 560 V1060 H600Z" fill="#AEB9C9"/><path d="M600 170 Q664 256 694 370 H506 Q536 256 600 170Z" fill="#E4573D"/><path d="M480 860 L350 1080 V1160 L480 1060Z M720 860 L850 1080 V1160 L720 1060Z" fill="#E4573D"/><rect x="520" y="1060" width="160" height="50" fill="#3A4256"/></g>'); s.c(600,560,62,'#7FD0EA',1); s.c(600,560,62,'none',0); s.t(600,860,'40',150,'#12234A',800)
    s.p('M530 1110 Q600 1420 670 1110Z','#FFB02E',1); s.p('M560 1110 Q600 1300 640 1110Z','#FFF0B0',0)
    for x,y,z in ((300,1400,1.8),(620,1440,2.2),(960,1390,1.9)): s.nube(x,y,z,'#EAF1F8')
    s.q(-20,1450,1240,200,'#2A3350',0,2)
    for i in range(13): x=40+i*92; h=(110,130)[i%2]; s.q(x,1450-h,54,h,'#EAF1F8',10,1); s.q(x,1450-h*.55,54,h*.55,('#E4573D','#F2B632','#3BB273','#7A54B8')[i%4],8,0); s.ln(f'M{x+8} {1450-h-14} l38 0','#8D6B47',10)
    s.ln('M10 1320 L1190 1320','#E4573D',0); return s
@d
def bomba():
    s=A(29); s.fondo('#7FE0D2','#BFF3E6'); s.rayos(600,760,'#FFFFFF',22,1500,.35)
    s.a('<g filter="url(#s3)"><path d="M230 1640 Q240 1230 600 1220 Q960 1230 970 1640Z" fill="#F2B632"/><rect x="510" y="1080" width="180" height="190" rx="60" fill="#D29A6B"/><ellipse cx="600" cy="820" rx="300" ry="340" fill="#E0AC7E"/><ellipse cx="300" cy="840" rx="50" ry="74" fill="#D29A6B"/><ellipse cx="900" cy="840" rx="50" ry="74" fill="#D29A6B"/><path d="M280 780 Q250 420 600 420 Q950 420 920 780 Q860 600 640 600 Q560 680 420 640 Q320 660 280 780Z" fill="#6B3A22"/></g>')
    for x in (470,730): s.c(x,770,26,'#23150F',0); s.c(x-8,760,8,'#fff',0); s.ln(f'M{x-50} 690 q50 -34 100 0','#6B3A22',16)
    s.c(600,1010,215,'#FF7FB0',3); s.c(600,1010,215,'none',0); s.p('M470 900 Q520 830 600 836 Q520 870 494 940Z','#FFD3E4',0); s.c(690,1130,22,'#FFB4D0',0)
    for x,y,r,c in ((130,300,44,'#FF7FB0'),(1060,260,60,'#FF9DC2'),(1010,560,30,'#FF7FB0'),(170,600,26,'#FF9DC2'),(300,160,24,'#FF7FB0'),(900,120,30,'#FF7FB0')): s.c(x,y,r,c,2); s.c(x-r*.3,y-r*.3,r*.22,'#fff',0)
    return s
@d
def disco_oro():
    s=A(31); s.fondo('#070A1F','#121A45','#3B2A63'); s.estrellas(160,1600); s.c(200,1450,330,'#3E7FB8',3); s.p('M20 1300 Q120 1200 230 1250 Q300 1330 200 1380 Q80 1400 20 1300Z','#5BB56B',0); s.p('M260 1450 Q400 1420 440 1500 Q400 1600 280 1590Z','#5BB56B',0)
    s.a('<g filter="url(#s3)" transform="translate(620 700)"><circle r="400" fill="#D79A2B"/>')
    for r in range(180,392,14): s.a(f'<circle r="{r}" fill="none" stroke="#A8701A" stroke-width="4" opacity=".7"/>')
    s.a('<path d="M0 0 L-280 -286 A400 400 0 0 1 -90 -390Z M0 0 L280 286 A400 400 0 0 1 90 390Z" fill="#FFF0B8" opacity=".4"/><circle r="160" fill="#F2C55A"/><circle r="160" fill="none" stroke="#A8701A" stroke-width="6"/><circle r="22" fill="#121A45"/>')
    s.a('<path d="M-110 -20 q18 -50 36 0 t36 0 M40 -20 q18 -50 36 0 t36 0 M-90 70 h180" stroke="#8A5710" stroke-width="10" fill="none" stroke-linecap="round"/></g>')
    s.a('<g filter="url(#s2)" transform="translate(980 1230) rotate(-24) scale(1.150)"><path d="M-110 -30 Q0 60 110 -30 Q70 -66 0 -66 Q-70 -66 -110 -30Z" fill="#F4F1E6"/><rect x="-60" y="0" width="120" height="60" fill="#C9CFDD"/><path d="M0 -60 V-130" stroke="#C9CFDD" stroke-width="9"/><circle cy="-136" r="12" fill="#E4573D"/><path d="M60 30 L290 70 M-60 30 L-230 90" stroke="#8E98AF" stroke-width="12"/><rect x="-262" y="70" width="50" height="60" fill="#8E98AF"/></g>')
    s.ln('M70 230 q80 -70 160 0 t160 0','#7FD0EA',8,0,'opacity=".7"'); return s
@d
def tule():
    s=A(33); s.fondo('#8ED2EC','#D9F1E8'); s.nube(1000,220,1.2); s.loma(1240,24,'#8DBB57')
    s.g(3)
    for x,y,r in ((600,430,390),(230,560,260),(970,560,270),(420,300,260),(800,310,270),(120,760,190),(1090,770,190)): s.a(f'<circle cx="{x}" cy="{y}" r="{r}" fill="#2F7D46"/>')
    s.f()
    for _ in range(60): x=s.r.uniform(40,1160); y=s.r.uniform(130,840); s.c(x,y,s.r.uniform(40,90),s.r.choice(['#3C9152','#46A25D','#2A7040','#57B56B']),1)
    s.p('M250 1400 Q330 1200 340 1000 Q260 880 180 800 Q330 850 420 900 Q420 760 380 640 Q500 760 540 860 Q590 720 580 560 Q660 720 660 860 Q720 760 830 660 Q780 800 780 900 Q880 850 1010 790 Q900 900 860 1010 Q880 1220 960 1400 Q860 1370 800 1420 Q740 1370 670 1430 Q600 1380 530 1430 Q460 1370 390 1420 Q320 1380 250 1400Z','#8A5A36',3)
    for x,a in ((400,-20),(470,14),(560,-10),(640,12),(720,-14),(800,18)): s.ln(f'M{x} 980 Q{x+a} 1180 {x-a} 1370','#6B4226',13); s.ln(f'M{x+28} 1010 Q{x+28+a} 1190 {x+20-a} 1350','#A87247',8)
    s.c(600,1130,26,'#5A351D',0); s.c(600,1130,10,'#A87247',0); s.loma(1400,10,'#6FA045',4)
    for i,(x,c,p) in enumerate(((90,'#D9482B','#B9764A'),(210,'#F2B632','#8A5232'),(330,'#1F7FD1','#B9764A'),(870,'#7A54B8','#8A5232'),(990,'#E6397E','#B9764A'),(1110,'#2E9E77','#D29A6B'))): s.gente(x,1545,.52,ropa=c,piel=p,brazo=95,brazo2=95,cabello=('corto','largo')[i%2])
    return s
@d
def vikingo():
    s=A(35); s.fondo('#123E7C','#2C73BE','#8FC7E8'); s.a('<circle cx="600" cy="640" r="520" fill="#1E5AA0" opacity=".5"/>'); s.nube(180,260,1.1,'#CFE6F4'); s.nube(1040,360,1,'#CFE6F4')
    s.olas(1230,'#1B4F86',210,44); 
    s.a('<g filter="url(#s3)"><path d="M250 1640 Q260 1230 600 1200 Q940 1230 950 1640Z" fill="#8C2F2A"/><path d="M330 1250 Q600 1400 870 1250 L900 1330 Q600 1500 300 1330Z" fill="#D9C7A6"/><ellipse cx="600" cy="800" rx="235" ry="260" fill="#E8B48A"/><path d="M350 790 Q350 1240 600 1290 Q850 1240 850 790 Q800 900 700 890 Q600 850 500 890 Q400 900 350 790Z" fill="#D9862F"/><path d="M345 760 Q340 470 600 460 Q860 470 855 760 L800 700 Q600 640 400 700Z" fill="#8D98AC"/><path d="M345 730 Q600 640 855 730 L850 790 Q600 700 350 790Z" fill="#C9A24A"/><rect x="574" y="470" width="52" height="260" rx="14" fill="#C9A24A"/></g>')
    s.p('M360 640 Q230 600 210 430 Q320 520 400 560Z','#F2E7CF',2); s.p('M840 640 Q970 600 990 430 Q880 520 800 560Z','#F2E7CF',2)
    for x in (500,700): s.c(x,830,24,'#1D1A20',0); s.ln(f'M{x-44} 780 q44 -26 88 0','#A85F1C',16)
    s.ln('M500 990 Q600 1060 700 990','#7A2A20',10); s.p('M530 998 Q600 1046 670 998 Q640 1066 600 1066 Q560 1066 530 998Z','#fff',0); s.q(588,1012,40,40,'#2A7FE0',4,0)
    for x in (330,870): s.q(x-52,760,104,170,'#12234A',44,3); s.q(x-34,784,68,122,'#3B8BEA',30,0)
    s.ln('M330 770 Q330 330 600 330 Q870 330 870 770','#12234A',38,3)
    for r in (70,130,190): s.a(f'<path d="M{1010+r*.5:.0f} {860-r*.8:.0f} A{r} {r} 0 0 1 {1010+r*.5:.0f} {860+r*.8:.0f}" stroke="#fff" stroke-width="16" fill="none" stroke-linecap="round"/><path d="M{190-r*.5:.0f} {860-r*.8:.0f} A{r} {r} 0 0 0 {190-r*.5:.0f} {860+r*.8:.0f}" stroke="#fff" stroke-width="16" fill="none" stroke-linecap="round"/>')
    return s
@d
def arroba():
    s=A(37); s.fondo('#F4D9A8','#E8B878'); s.p('M120 210 Q600 150 1080 220 L1050 1010 Q600 1060 150 1000Z','#FBF0D6',3)
    for i in range(9): s.ln(f'M210 {330+i*72} Q600 {320+i*72} {980-(i%3)*90} {334+i*72}','#C9AE7C',7)
    s.a('<g filter="url(#s3)" transform="translate(600 640)"><circle r="300" fill="#1F4E8C"/><path d="M96 -40 A100 112 0 1 0 90 78 M100 -108 V70 Q104 128 156 120 Q214 100 208 -6 A208 208 0 1 0 122 176" fill="none" stroke="#FFD15C" stroke-width="46" stroke-linecap="round"/></g>')
    s.a('<g filter="url(#s2)" transform="translate(180 1000)"><path d="M-50 -170 h100 l-14 70 q80 60 60 200 q-20 130 -96 160 q-76 -30 -96 -160 q-20 -140 60 -200z" fill="#C0562C"/><path d="M-92 60 h184 v30 h-184z" fill="#F2C18A"/><path d="M-46 -90 q-70 10 -50 110 M46 -90 q70 10 50 110" stroke="#9A4120" stroke-width="18" fill="none"/></g>')
    s.p('M320 1260 H1160 L1200 1620 H280Z','#2A2F45',3)
    for f in range(4):
        for k in range(9): s.q(360-f*10+k*88,1290+f*78,74,62,'#F4EEDC',12,1)
    s.q(712,1368-0,74,62,'#FFD15C',12,1); s.t(749,1414,'@',46,'#1F4E8C',800); s.a('<g filter="url(#s2)" transform="translate(960 1130) rotate(-10)"><rect x="-120" y="-80" width="240" height="160" rx="12" fill="#fff"/><path d="M-120 -72 L0 20 L120 -72" stroke="#E4573D" stroke-width="14" fill="none"/></g>'); return s
@d
def qr():
    s=A(39); s.fondo('#E9B765','#D69A45'); s.q(80,240,1040,1040,'#E3AC58',20,3); n=17; b=56; x0=600-b*(n-1)/2; y0=760-b*(n-1)/2
    for i in range(n): s.ln(f'M{x0+i*b} {y0} V{y0+b*(n-1)}','#8A5A20',4); s.ln(f'M{x0} {y0+i*b} H{x0+b*(n-1)}','#8A5A20',4)
    def es(i,j): 
        for a,c in ((0,0),(n-6,0),(0,n-6)):
            u,v=i-a,j-c
            if -1<=u<=6 and -1<=v<=6: return (0<=u<=5 and 0<=v<=5 and (u in(0,5) or v in(0,5) or (u in(2,3) and v in(2,3)))),1
        return s.r.random()<.48,0
    for i in range(n):
        for j in range(n):
            k,m=es(i,j)
            if k: s.c(x0+i*b,y0+j*b,26,'#23212B',1); s.c(x0+i*b-7,y0+j*b-9,6,'#6B6878',0)
            elif s.r.random()<.5 or m: s.c(x0+i*b,y0+j*b,26,'#FAF6EA',1)
    for x,c in ((250,'#23212B'),(950,'#FAF6EA')): s.a(f'<g filter="url(#s3)"><path d="M{x-150} 1420 Q{x} 1640 {x+150} 1420Z" fill="#8C4A22"/><ellipse cx="{x}" cy="1420" rx="150" ry="44" fill="#A85F30"/></g>'); [s.c(x+s.r.uniform(-95,95),1412+s.r.uniform(-18,14),28,c,1) for _ in range(14)]
    return s
