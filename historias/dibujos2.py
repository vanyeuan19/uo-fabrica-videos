from arte import A
import math
D={}
def d(f): D[f.__name__.lstrip('_').replace('_','-')]=f; return f
@d
def caritas():
    s=A(41); s.fondo('#8D6BE8','#B793F2','#F2B6D8'); s.q(330,150,540,1300,'#F4F1FA',90,3); s.q(390,240,420,560,'#CFE3C4',22,1); s.q(540,184,120,18,'#B9B2CC',9,0)
    P={'c':(['....####....','..########..','.##########.','.##.####.##.','###.####.###','############','############','###.####.###','.###....###.','.##########.','..########..','....####....'],'#F2B632'),
       'h':(['............','..###..###..','.##########.','############','############','############','.##########.','..########..','...######...','....####....','.....##.....','............'],'#E6397E'),
       's':(['.....##.....','.#...##...#.','..#......#..','....####....','...######...','##.######.##','##.######.##','...######...','....####....','..#......#..','.#...##...#.','.....##.....'],'#F0762B'),
       'l':(['....####....','..######....','.#####......','.####.......','####........','####........','####........','####........','.####.......','.#####......','..######....','....####....'],'#3B6FD1')}
    def pix(k,x,y,z,sm=0):
        m,c=P[k]
        if sm: s.g(3)
        for j,f in enumerate(m):
            for i,q in enumerate(f):
                if q=='#': s.a(f'<rect x="{x+i*z:.1f}" y="{y+j*z:.1f}" width="{z-1.5:.1f}" height="{z-1.5:.1f}" fill="{c}"/>')
        if sm: s.f()
    pix('c',420,275,14); pix('h',612,275,14); pix('s',420,530,14); pix('l',612,530,14)
    for f in range(4):
        for k in range(3): s.q(410+k*136,880+f*116,110,82,'#fff',30,1); s.t(465+k*136,936+f*116,'123456789*0#'[f*3+k],44,'#5B4A8A')
    pix('h',40,330,24,1); pix('c',880,480,26,1); pix('l',30,900,22,1); pix('s',890,1010,24,1); return s
@d
def polilla():
    s=A(43); s.fondo('#2C3038','#444B57')
    for f in range(6):
        for k in range(5): x=30+k*232; y=30+f*150; s.q(x,y,210,128,'#5C6675',10,1); s.q(x+18,y+20,80,88,'#B5652A',8,0); [s.ln(f'M{x+20} {y+30+i*13} h76','#E0924E',5) for i in range(6)]; s.q(x+116,y+20,76,16,'#C9CFDD',4,0); s.q(x+116,y+56,76,16,'#C9CFDD',4,0); s.c(x+154,y+98,9,('#E4573D','#3BB273','#F2B632')[(f+k)%3],0)
    for x,c in ((180,'#E4573D'),(430,'#F2B632'),(760,'#3BB273'),(1010,'#3B8BEA')): s.ln(f'M{x} 0 Q{x+90} 420 {x-60} 940',c,13,1)
    s.a('<g filter="url(#s3)" transform="rotate(-4 600 1180)"><path d="M110 800 H1090 V1600 H110Z" fill="#F7EDD3"/>'); [s.a(f'<path d="M110 {880+i*66} H1090" stroke="#A9C3D9" stroke-width="4"/>') for i in range(11)]; s.a('<path d="M220 800 V1600" stroke="#E4573D" stroke-width="5"/></g>')
    s.a('<g transform="translate(620 1130) rotate(-8)" filter="url(#s2)"><path d="M0 -30 C-80 -190 -300 -190 -300 -40 C-300 60 -110 90 0 40 C110 90 300 60 300 -40 C300 -190 80 -190 0 -30Z" fill="#B08A5E"/><path d="M-20 40 C-90 70 -190 90 -170 170 C-110 210 -30 130 0 60 C30 130 110 210 170 170 C190 90 90 70 20 40Z" fill="#8F6B45"/><circle cx="-180" cy="-50" r="34" fill="#5E4229"/><circle cx="180" cy="-50" r="34" fill="#5E4229"/><circle cx="-180" cy="-50" r="14" fill="#F2D9A8"/><circle cx="180" cy="-50" r="14" fill="#F2D9A8"/><ellipse cx="0" cy="20" rx="30" ry="96" fill="#5E4229"/><path d="M-10 -70 Q-50 -150 -96 -156 M10 -70 Q50 -150 96 -156" stroke="#5E4229" stroke-width="9" fill="none"/></g>')
    s.q(560,1000,120,300,'#FFF6C9',0,1,82,'opacity=".62"'); s.ln('M300 1430 q40 -40 70 0 t70 0 t70 0 t70 0 M620 1430 q30 -30 60 0 t60 0 t60 0','#2B4A8A',9); s.ln('M300 1500 q30 -30 60 0 t60 0 t60 0','#2B4A8A',9); return s
@d
def diez_dias():
    s=A(45); s.fondo('#5B2A6E','#A2476E','#F2A56B'); s.estrellas(50,500); s.c(970,230,110,'#FBE7B8',2); s.c(1010,210,96,'#7A3570',0)
    for x,h,w in ((-20,380,180),(150,520,150),(290,340,190),(930,460,170),(1090,360,160)): s.q(x,1600-h,w,h+40,'#4A2350',0,1); s.p(f'M{x-14} {1600-h} L{x+w/2} {1600-h-90} L{x+w+14} {1600-h}Z','#35183D',1); [s.q(x+w/2-16,1600-h+50+i*110,32,50,'#FFD98A',16,0) for i in range(3)]
    s.a('<g filter="url(#s3)" transform="rotate(-3 600 760)"><rect x="180" y="330" width="840" height="900" rx="24" fill="#FBF2DC"/><rect x="180" y="330" width="840" height="190" rx="24" fill="#C0392B"/>'); [s.a(f'<rect x="{270+i*150}" y="290" width="30" height="96" rx="15" fill="#3A2A4A"/>') for i in range(5)]
    s.t(600,460,'OCTUBRE 1582',84,'#FFF3D6')
    n=[1,2,3,4]+['x']*10+list(range(15,29))
    for i,v in enumerate(n):
        x=250+(i%7)*117; y=600+(i//7)*150
        if v=='x': s.a(f'<rect x="{x-46}" y="{y-46}" width="92" height="112" rx="10" fill="#E9DBBB"/><path d="M{x-46} {y+66} l16 -14 l14 12 l16 -16 l16 16 l14 -12 l16 14" stroke="#C9B78F" stroke-width="4" fill="none"/>')
        else: s.t(x,y+30,v,60,'#C0392B' if v in(4,15) else '#3A2A4A')
    s.a('</g>')
    for x,y,r,v in ((130,560,-28,5),(1070,700,24,9),(90,960,14,7),(1100,1010,-18,12),(420,220,16,10),(700,180,-12,13),(980,1280,30,14)): s.q(x-52,y-60,104,124,'#FBF2DC',10,2,r); s.t(x,y+24,v,60,'#8A7BA0',800,'Poppins,Arial',0,r)
    return s
@d
def uvas():
    s=A(47); s.fondo('#0B1238','#1E2A6B','#5A3A8E'); s.estrellas(60,700)
    for x,y,c,r in ((200,250,'#FF6FA8',170),(1010,220,'#FFC94A',190),(980,640,'#6FE3C0',120),(170,680,'#FFC94A',110)):
        for i in range(18): a=i*math.pi/9; s.ln(f'M{x+r*.3*math.cos(a):.0f} {y+r*.3*math.sin(a):.0f} L{x+r*math.cos(a):.0f} {y+r*math.sin(a):.0f}',c,7); s.c(x+r*1.12*math.cos(a),y+r*1.12*math.sin(a),6,c,0)
    s.q(410,560,380,900,'#C98B5B',0,3); s.p('M380 560 L600 260 L820 560Z','#7E3B2E',3); s.q(590,190,20,90,'#F2B632',6,0); s.q(380,556,440,34,'#E8B27E',0,1); s.c(600,770,168,'#FBF3DD',2); s.a('<circle cx="600" cy="770" r="156" fill="none" stroke="#7E3B2E" stroke-width="12"/>')
    for i in range(12): a=i*math.pi/6; s.ln(f'M{600+128*math.sin(a):.0f} {770-128*math.cos(a):.0f} L{600+144*math.sin(a):.0f} {770-144*math.cos(a):.0f}','#3A2A4A',10)
    s.ln('M600 770 V672','#3A2A4A',16); s.ln('M600 770 L592 640','#C0392B',9); s.c(600,770,14,'#3A2A4A',0); s.q(-20,1230,1240,420,'#2A1B52',0,3)
    s.p('M250 1290 H950 L900 1420 Q600 1530 300 1420Z','#F4EEDC',2); s.c(600,1290,352,'#FFFFFF',1,64)
    for i in range(12): x=365+(i%6)*94+(i//6)*0; y=1262+(i//6)*54; s.c(x,y,46,('#8BC34A','#A2D45E')[i%2],1); s.c(x-14,y-16,11,'#E9F7C8',0)
    s.p('M590 1210 q-10 -70 60 -90 q6 70 -60 90z','#4E8A2F',1); return s
@d
def catatumbo():
    s=A(49); s.fondo('#0A0E2E','#2B1F5E','#6A3F8E'); 
    for x,y,z,c in ((200,200,3.0,'#1D1A46'),(700,170,3.6,'#262157'),(1080,280,2.7,'#322A6B'),(420,340,2.6,'#3D3380'),(860,390,2.4,'#4A3D92')): s.nube(x,y,z,c)
    def r(x,y,l,w,p=1):
        pts=[(x,y)]
        while y<l: x+=s.r.uniform(-62,62); y+=s.r.uniform(50,100); pts.append((x,min(y,l)))
        dd='M'+' L'.join(f'{a:.0f} {b:.0f}' for a,b in pts)
        s.ln(dd,'#B99BFF',w*3.2,0,'opacity=".28"'); s.ln(dd,'#FFF6C8',w)
        if p:
            for a,b in pts[2:-2:2]: r(a,b,b+s.r.uniform(110,220),w*.45,0)
    r(330,420,1090,15); r(840,440,1090,19); r(590,380,1000,8); r(1080,360,960,8); r(120,300,900,7)
    s.q(-20,1090,1240,560,s.grad('#3A2C78','#120E38'),0,0); 
    for x in (330,840): s.p(f'M{x-90} 1096 L{x+90} 1096 L{x+36} 1500 L{x-36} 1500Z','#FFF6C8',0,'opacity=".18"')
    for y in range(1130,1600,50): s.ln(f'M{s.r.uniform(0,500):.0f} {y} h{s.r.uniform(80,260):.0f} M{s.r.uniform(600,900):.0f} {y+20} h{s.r.uniform(80,240):.0f}','#8A74D6',5,0,'opacity=".5"')
    s.g(2); s.a('<path d="M130 1060 L250 930 L370 1060Z" fill="#6B3A2A"/><rect x="158" y="1050" width="184" height="100" fill="#C98B5B"/><rect x="222" y="1076" width="54" height="50" fill="#FFD98A"/><path d="M176 1150 V1260 M324 1150 V1260 M250 1150 V1250" stroke="#3A2230" stroke-width="13"/><path d="M130 1150 H372" stroke="#3A2230" stroke-width="14"/>'); s.f()
    s.p('M600 1330 Q800 1410 1010 1330 Q990 1430 800 1434 Q630 1430 600 1330Z','#B23A2B',2); s.gente(800,1390,.62,ropa='#F2B632',espalda=1,brazo2=60); return s
@d
def un_arbol():
    s=A(51); s.fondo('#9FD8EA','#DDF0EA'); s.sol(940,220,100,'#FFF2B8')
    for x,y,r in [(s.r.uniform(0,1200),s.r.uniform(160,560),s.r.uniform(80,150)) for _ in range(34)]: s.c(x,y,r,s.r.choice(['#F2B632','#F6C84A','#E99C22','#FFDB6B']),1)
    s.q(-20,1000,1240,640,'#5A3A26',0,2); s.loma(990,14,'#8A5E34',6)
    xs=[60,190,310,430,560,690,810,930,1050,1150]
    for i,x in enumerate(xs):
        w=34+(i%3)*9; s.q(x-w/2,430,w,590,'#F3EFE4',6,1); [s.p(f'M{x-w/2} {470+k*66+i%4*13} l{w*.7} 7 l{-w*.7} 9z','#3A342E',0) for k in range(8)]
        s.ln(f'M{x} 1010 Q{x+30} 1130 {(x+600)/2:.0f} 1200 T600 1400','#E9C48A',22 if i%2 else 28,1); s.ln(f'M{x} 1010 Q{x-60} 1100 {x-80} 1230 M{x} 1040 Q{x+50} 1130 {x+90} 1180','#D9AE70',10,0)
    s.c(600,1400,64,'#F2D29A',2)
    for i in range(8): a=i*math.pi/8+.1; s.ln(f'M600 1400 Q{600+200*math.cos(a):.0f} {1420+90*math.sin(a):.0f} {600+430*math.cos(a+.15):.0f} {1450+190*math.sin(a):.0f}','#D9AE70',13,0)
    for _ in range(46): s.c(s.r.uniform(0,1200),s.r.uniform(120,620),s.r.uniform(26,56),s.r.choice(['#FFDB6B','#F6C84A','#F2B632','#FFE796']),1)
    for _ in range(22): s.c(s.r.uniform(0,1200),s.r.uniform(650,1000),11,'#F2B632',0,8,s.r.uniform(0,90))
    s.gente(620,1010,.55,ropa='#D9482B',brazo=140); return s
@d
def colibri():
    s=A(53); s.fondo('#12306B','#2F5FA8','#F29BB0'); s.c(230,260,100,'#FBF3DD',2); s.estrellas(40,600)
    for i in range(14): s.hoja(s.r.uniform(-60,1260),s.r.uniform(1150,1640),s.r.uniform(260,460),70,s.r.uniform(-120,-40),s.r.choice(['#1E7A55','#2A9668','#175E45']),None,1)
    s.ln('M1010 1640 Q1090 1130 930 900','#2A9668',20,1)
    s.g(3)
    for a in (-58,-30,0,30,58): s.a(f'<g transform="translate(930 890) rotate({a+115})"><path d="M0 0 C60 -64 250 -84 330 -20 C250 60 60 56 0 0Z" fill="{("#E6397E","#F0609A")[(a//29)%2]}"/></g>')
    s.f(); s.c(918,900,54,'#B8235C',1); s.ln('M900 880 L790 760 M910 870 L830 730 M890 890 L770 800','#FFD15C',8); [s.c(x,y,12,'#FFE07A',0) for x,y in ((790,760),(830,730),(770,800))]
    s.a('<g transform="translate(430 660) rotate(18)" filter="url(#s3)"><path d="M-60 -40 C-200 -330 -120 -480 -40 -520 C10 -380 60 -200 50 -50Z" fill="#7FD6C2" opacity=".85"/><path d="M-90 -30 C-330 -200 -400 -330 -390 -420 C-240 -370 -60 -220 20 -50Z" fill="#2E9E8A"/><path d="M-90 90 L-330 250 L-250 250 L-310 330 L-200 280 L-220 360 L-40 170Z" fill="#1E5F8A"/><path d="M-130 100 C-160 -60 20 -120 130 -90 C190 -80 200 0 150 40 C80 120 -40 190 -130 100Z" fill="#2FA873"/><path d="M60 -10 C110 40 90 90 -20 130 C60 130 190 60 176 -10Z" fill="#E4315E"/><circle cx="140" cy="-60" r="74" fill="#2FA873"/><path d="M90 -20 Q150 30 206 -34 Q200 20 150 36 Q110 40 90 -20Z" fill="#E4315E"/><circle cx="164" cy="-72" r="14" fill="#101820"/><circle cx="169" cy="-77" r="5" fill="#fff"/><path d="M206 -66 L420 -30 L206 -44Z" fill="#1D2330"/></g>')
    for r in (60,120): s.ln(f'M{210-r} {330+r} q-40 60 -20 130','#FFFFFF',7,0,'opacity=".4"')
    return s
@d
def cartas():
    s=A(55); s.fondo('#B8322A','#8C1F24'); s.a('<circle cx="600" cy="520" r="430" fill="#C9423A"/>')
    def carta(x,y,r,f):
        s.a(f'<g transform="translate({x} {y}) rotate({r})"><g filter="url(#s3)"><rect x="-150" y="-240" width="300" height="480" rx="26" fill="#1D1A24"/><rect x="-132" y="-222" width="264" height="444" rx="14" fill="#F8EFD8"/></g>{f}</g>')
    pino='<path d="M-132 222 V120 Q-60 60 0 130 Q70 50 132 120 V222Z" fill="#1D1A24"/>'+''.join(f'<path d="M{x} {y} q46 -66 92 0z" fill="#2E7D4F"/>' for x,y in((-120,20),(-40,-40),(30,30),(-90,-100),(20,-120)))+'<circle cx="60" cy="-160" r="42" fill="#E4573D"/>'
    luna='<rect x="-132" y="-222" width="264" height="260" fill="#C9423A"/><circle cx="0" cy="-90" r="96" fill="#F8EFD8"/><path d="M-132 222 V60 Q0 -30 132 60 V222Z" fill="#1D1A24"/>'
    cer=''.join(f'<g transform="translate({x} {y})">'+''.join(f'<ellipse cx="0" cy="-26" rx="19" ry="27" fill="#F291B2" transform="rotate({a})"/>' for a in range(0,360,72))+'<circle r="10" fill="#C0392B"/></g>' for x,y in((-60,-130),(50,-80),(-40,10),(70,60),(-60,130),(30,-170),(20,150)))
    iris=''.join(f'<path d="M{x} 222 Q{x+10} 60 {x-6} -60" stroke="#2E7D4F" stroke-width="16" fill="none"/><path d="M{x-6} -40 q-70 -20 -50 -90 q40 10 50 40 q10 -30 50 -40 q20 70 -50 90z" fill="#5B4BB0"/>' for x in(-70,10,80))
    carta(330,560,-22,pino); carta(860,560,20,iris); carta(600,470,-2,luna); carta(480,930,-10,cer)
    s.q(-20,1200,1240,460,'#6B3A22',0,3); s.ln('M0 1290 H1200 M0 1400 H1200 M0 1510 H1200','#5A2E1A',7)
    s.a('<g filter="url(#s3)" transform="translate(800 1230) rotate(-6)"><rect x="-190" y="-80" width="380" height="210" rx="40" fill="#E8E3D6"/><rect x="-80" y="-52" width="160" height="120" rx="8" fill="#8FA36B"/><path d="M-160 6 h26 v-26 h26 v26 h26 v26 h-26 v26 h-26 v-26 h-26z" fill="#2A2F45"/><circle cx="116" cy="30" r="22" fill="#C0392B"/><circle cx="156" cy="-4" r="22" fill="#C0392B"/></g>')
    s.gente(280,1580,1.0,piel='#E3B58A',ropa='#26324F',pant='#26324F',pelo='#15121A',brazo2=110,cabello='chongo'); return s
@d
def escalera():
    s=A(57); s.fondo('#FFD98A','#F7A35C','#E4694A'); s.sol(210,260,90,'#FFF6DA')
    s.a('<g filter="url(#s2)" transform="translate(910 520)">'+''.join(f'<path d="M0 0 L{300*math.cos(i*math.pi/6):.0f} {300*math.sin(i*math.pi/6):.0f}" stroke="#8C3A5E" stroke-width="12"/><circle cx="{300*math.cos(i*math.pi/6):.0f}" cy="{300*math.sin(i*math.pi/6)+24:.0f}" r="34" fill="{("#1F7FD1","#F4EEDC","#2E9E77")[i%3]}"/>' for i in range(12))+'<circle r="300" fill="none" stroke="#8C3A5E" stroke-width="16"/><circle r="40" fill="#F4EEDC"/><path d="M0 0 L-120 440 M0 0 L120 440" stroke="#8C3A5E" stroke-width="20"/></g>')
    s.olas(1130,'#2F86B5',170,30,2); s.olas(1210,'#246E98',200,34,2,60); s.q(-20,1290,1240,360,'#A8703F',0,2)
    for i in range(14): s.q(i*90-10,1290,82,360,'#B87D49',0,0)
    s.p('M120 1420 L960 900 H1220 V1010 H1000 L230 1500 H120Z','#5A2B45',3); 
    for i in range(18): x=170+i*44; y=1404-i*27.3; s.q(x,y,34,16,'#E9C48A',4,0,-32)
    s.ln('M110 1230 L950 710 H1210','#C0392B',22,2); [s.ln(f'M{x} {y} v180','#7E2A3A',12) for x,y in ((130,1220),(400,1052),(680,880),(940,720),(1150,712))]
    for x,y,c,p,g,k in ((240,1370,'#1F5FA8','#E0AC7E',None,'chongo'),(430,1250,'#2E9E77','#B9764A','gorra','corto'),(620,1132,'#E6397E','#8A5232',None,'largo'),(800,1022,'#F2B632','#D29A6B','sombrero','corto')): s.gente(x,y,.72,ropa=c,piel=p,gorro=g,cabello=k,brazo2=35,brazo=20,falda=k!='corto')
    s.gente(1080,908,.72,ropa='#7A54B8',brazo=150,brazo2=150)
    for i,x in enumerate(range(0,1200,100)): s.p(f'M{x} {40+20*math.sin(i)} l100 0 l-50 84z',('#E4573D','#1F7FD1','#2E9E77','#F4EEDC')[i%4],1)
    return s
@d
def platillo():
    s=A(59); s.fondo('#6CC5EE','#C5ECF7'); s.nube(250,300,1.4); s.nube(1000,190,1.1); s.nube(760,620,.8)
    s.loma(1060,30,'#8CCB5E'); s.loma(1200,30,'#6DB548'); s.loma(1360,24,'#549A39')
    s.ln('M170 1000 Q360 420 760 440','#FFFFFF',12,0,'stroke-dasharray="6 36"')
    s.a('<g transform="translate(790 440) rotate(-16)" filter="url(#s3)"><ellipse rx="240" ry="84" fill="#E4573D"/><ellipse cy="-14" rx="204" ry="58" fill="#F47B5E"/><ellipse cy="-18" rx="118" ry="32" fill="#FFD15C"/></g>')
    s.a('<g filter="url(#s3)" transform="translate(850 940) rotate(-16)"><path d="M-180 30 Q-260 60 -290 0 Q-240 10 -190 -40Z" fill="#B5763C"/><path d="M-200 -50 Q0 -110 160 -60 Q200 40 120 70 Q-40 100 -190 60Z" fill="#C98A4B"/><path d="M-170 50 L-230 180 L-196 190 L-120 70Z M-120 60 L-150 190 L-116 196 L-70 70Z M90 60 L170 150 L196 126 L140 40Z M50 60 L110 176 L140 156 L110 50Z" fill="#B5763C"/><circle cx="200" cy="-90" r="84" fill="#C98A4B"/><path d="M150 -150 Q90 -150 100 -50 Q140 -60 160 -110Z" fill="#8A5528"/><path d="M250 -120 Q330 -120 330 -84 Q300 -50 250 -56Z" fill="#E3B27A"/><circle cx="326" cy="-104" r="14" fill="#23150F"/><circle cx="222" cy="-116" r="10" fill="#23150F"/><path d="M262 -56 Q290 -20 306 -56Z" fill="#E4573D"/></g>')
    s.gente(200,1470,1.2,ropa='#F2B632',pant='#1F5FA8',brazo2=140,brazo=40)
    s.a('<g filter="url(#s2)" transform="translate(620 1440)"><ellipse rx="190" ry="50" fill="#B9C2D2"/><path d="M-150 -16 Q0 -120 150 -16 Q0 30 -150 -16Z" fill="#E0A04F"/><path d="M-60 -50 l20 24 M0 -62 v26 M60 -50 l-20 24" stroke="#A8632A" stroke-width="10" stroke-linecap="round"/></g>'); return s
@d
def monopolio():
    s=A(61); s.fondo('#2E8B74','#1F6B5C'); s.a('<g transform="translate(600 700) rotate(-9)"><rect x="-440" y="-440" width="880" height="880" rx="20" fill="#F6EBCF" filter="url(#s3)"/>')
    C=['#E4573D','#F2A32C','#F6D04A','#3BB273','#1F7FD1','#7A54B8','#E6397E']
    for i in range(7):
        a=-300+i*86
        for r in (0,90,180,270): s.a(f'<g transform="rotate({r})"><rect x="{a}" y="-434" width="82" height="130" fill="#FFF8E6" stroke="#6B5A3A" stroke-width="4"/><rect x="{a}" y="-334" width="82" height="30" fill="{C[(i+r//90*2)%7]}"/><rect x="{a+24}" y="-412" width="34" height="34" rx="6" fill="#D9C79A"/></g>')
    s.a('<rect x="-300" y="-300" width="600" height="600" fill="#CFE6C8" stroke="#6B5A3A" stroke-width="5"/></g>')
    def casa(x,y,z,c): s.a(f'<g transform="translate({x} {y}) scale({z})" filter="url(#s2)"><path d="M-60 0 V-70 L0 -120 L60 -70 V0Z" fill="{c}"/><path d="M-74 -62 L0 -130 L74 -62 L62 -48 L0 -104 L-62 -48Z" fill="#1D2330" opacity=".35"/><rect x="-16" y="-44" width="32" height="44" fill="#FFF3D0"/></g>')
    for x,y,z,c in ((470,640,1.15,'#E4573D'),(640,560,1.4,'#2E9E77'),(760,700,1.1,'#1F7FD1'),(560,820,1.3,'#F2A32C')): casa(x,y,z,c)
    for x,y in ((300,470),(900,900),(880,430)): s.c(x,y,46,'#F2C55A',2); s.a(f'<circle cx="{x}" cy="{y}" r="32" fill="none" stroke="#B9861E" stroke-width="6"/>')
    for x,y,r,p in ((400,960,14,((-26,-26),(26,26),(0,0))),(760,960,-12,((-26,-26),(26,-26),(-26,26),(26,26),(0,0)))): s.q(x-60,y-60,120,120,'#fff',20,2,r); [s.c(x+a,y+b,12,'#C0392B',0) for a,b in p]
    s.gente(230,1590,1.15,piel='#E8BE98',ropa='#7A3B6E',cabello='chongo',falda=1,brazo2=130); s.gente(960,1600,1.05,piel='#8A5232',ropa='#F2B632',brazo=135); s.gente(600,1620,.95,ropa='#1F5FA8',brazo=60,brazo2=60,cabello='largo',falda=1); return s
@d
def crucigrama():
    s=A(63); s.fondo('#F4C542','#F0A52E'); s.a('<g transform="rotate(-5 600 700)">'); s.q(110,120,980,1240,'#F7F2E4',6,3); s.q(170,180,860,70,'#2A2733',4,0); [s.q(170,280+i*30,270 if i<5 else 200,12,'#B9B2A2',4,0) for i in range(6)]; [s.q(760,280+i*30,270,12,'#B9B2A2',4,0) for i in range(6)]
    b=74; n=9; k=n//2; cx,cy=600,790; P={(-1,-4):'F',(0,-4):'U',(1,-4):'N'}
    for j in range(-k,k+1):
        w=k-abs(j); 
        for i in range(-max(w,1),max(w,1)+1):
            if j==0 and abs(i)<1: continue
            if abs(j)<2 and abs(i)<2-abs(j) : continue
            s.a(f'<rect x="{cx+i*b-b/2}" y="{cy+j*b-b/2}" width="{b-4}" height="{b-4}" fill="#fff" stroke="#2A2733" stroke-width="5"/>')
            if (i,j) in P: s.t(cx+i*b-2,cy+j*b+20,P[(i,j)],54,'#C0392B')
    for i,l in zip(range(-3,4),'PALABRA'): s.t(cx+i*b-2,cy+1*b+20,l,50,'#1F4E8C') if abs(i)<=3 and not(abs(i)<1) else s.t(cx-2,cy+b+20,'A',50,'#1F4E8C')
    [s.q(170,1190+i*30,s.r.uniform(600,860),12,'#B9B2A2',4,0) for i in range(5)]; s.a('</g>')
    s.a('<g filter="url(#s3)" transform="translate(900 1010) rotate(38)"><path d="M-34 0 H34 V470 H-34Z" fill="#E4573D"/><path d="M-12 0 H12 V470 H-12Z" fill="#F47B5E"/><path d="M-34 0 L0 -100 L34 0Z" fill="#F2D9A8"/><path d="M-12 -64 L0 -100 L12 -64Z" fill="#2A2733"/><rect x="-34" y="440" width="68" height="36" fill="#C9CFDD"/><rect x="-34" y="476" width="68" height="54" rx="14" fill="#F29BB0"/></g>'); return s
@d
def espagueti():
    s=A(65); s.fondo('#A9DDEF','#E9F5E1'); 
    for p,c in (('M-40 760 L220 300 L420 620 L640 240 L900 640 L1060 400 L1260 760Z','#8FA9C9'),): s.p(p,c,2)
    for x,y,w in ((220,300,70),(640,240,84),(1060,400,60)): s.p(f'M{x} {y} L{x+w} {y+w*1.5} L{x+w*.4} {y+w*1.3} L{x} {y+w*1.75} L{x-w*.4} {y+w*1.3} L{x-w} {y+w*1.7}Z','#fff',0)
    s.loma(760,30,'#9CC96A'); s.loma(1160,24,'#7DB24E')
    for x,y,z in ((300,1240,1),(900,1200,1.08)):
        s.p(f'M{x-34*z} {y} Q{x-16*z} {y-250*z} {x-120*z} {y-420*z} L{x-80*z} {y-440*z} Q{x} {y-330*z} {x+6*z} {y-300*z} Q{x+30*z} {y-380*z} {x+110*z} {y-450*z} L{x+140*z} {y-420*z} Q{x+30*z} {y-250*z} {x+36*z} {y}Z','#8A5A36',2)
        for i in range(17): a=s.r.uniform(-240,240)*z; s.c(x+a,y-520*z+abs(a)*.35-s.r.uniform(0,150)*z,s.r.uniform(60,96)*z,s.r.choice(['#4C9A4A','#5DB156','#3C8240']),1)
        s.g(1)
        for i in range(44): a=-260*z+i*12*z; h=s.r.uniform(150,290)*z; yy=y-470*z+abs(a)*.3; s.a(f'<path d="M{x+a:.0f} {yy:.0f} q{s.r.uniform(-14,14):.0f} {h/2:.0f} {s.r.uniform(-8,8):.0f} {h:.0f}" stroke="{("#F6DE93","#EFCB6B")[i%2]}" stroke-width="8" fill="none" stroke-linecap="round"/>')
        s.f()
    s.loma(1420,14,'#5E9A3C'); s.gente(600,1500,1.15,piel='#E8BE98',ropa='#C0392B',cabello='largo',pelo='#C98A2E',falda=1,brazo=150,brazo2=60); s.gente(1010,1560,1.0,piel='#E0AC7E',ropa='#F4EEDC',pant='#6B4A2E',gorro='sombrero',brazo=140)
    s.a('<g filter="url(#s2)" transform="translate(290 1470)"><path d="M-130 -40 H130 L100 90 H-100Z" fill="#C98A4B"/><path d="M-130 -10 H130 M-118 30 H118" stroke="#9A642E" stroke-width="10"/></g>'); [s.ln(f'M{190+i*12} 1430 q{s.r.uniform(-30,30):.0f} -50 {s.r.uniform(-30,30):.0f} -90','#F6DE93',8) for i in range(17)]; return s
@d
def azul_maya():
    s=A(67); s.fondo('#1C8FB0','#117A9C'); 
    for _ in range(60): s.c(s.r.uniform(0,1200),s.r.uniform(0,1100),s.r.uniform(20,110),s.r.choice(['#1A86A6','#239BBC','#15708F']),0)
    s.a('<g filter="url(#s3)"><path d="M330 1040 Q300 760 420 640 Q360 560 380 470 Q420 320 600 330 Q760 340 780 480 Q860 520 850 580 L800 600 Q800 680 700 700 Q720 780 800 830 Q880 900 880 1040Z" fill="#C4703C"/><path d="M380 480 Q300 460 290 380 Q240 250 340 170 Q340 250 400 280 Q380 170 480 100 Q470 200 530 240 Q540 130 650 90 Q620 190 660 250 Q700 170 800 170 Q750 240 770 320 Q800 420 700 400 Q560 360 470 420 Q440 520 380 480Z" fill="#2E9E77"/><path d="M400 440 Q560 330 780 420 L780 470 Q560 390 400 490Z" fill="#F2C55A"/><circle cx="430" cy="600" r="42" fill="#F2C55A"/><circle cx="430" cy="600" r="20" fill="#117A9C"/><path d="M400 720 Q600 860 800 830 L840 900 Q600 960 380 800Z" fill="#F2C55A"/></g>')
    s.p('M640 500 Q690 470 740 500 Q690 530 640 500Z','#FBF2DC',0); s.c(694,500,14,'#23150F',0); s.ln('M620 466 Q690 436 756 470','#23150F',10); s.ln('M716 640 Q760 640 790 622','#7E3B22',9)
    for x,y in ((160,300),(1010,250),(1040,760),(140,820)): s.a(f'<g transform="translate({x} {y})" stroke="#F4E3B8" stroke-width="14" fill="none"><path d="M0 0 a22 22 0 1 1 -32 26 a56 56 0 1 1 88 28 a90 90 0 0 1 -120 -10"/></g>')
    s.q(-20,1080,1240,570,'#E3C08C',0,3); s.q(-20,1080,1240,34,'#B23A2B',0,0)
    for i in range(12): s.q(i*104,1130,70,26,'#117A9C',0,0)
    s.c(600,1330,240,'#8A4A2A',2,70); s.p('M360 1330 Q400 1540 600 1550 Q800 1540 840 1330Z','#A85F30',2); s.c(600,1330,206,'#1FA3C9',0,52); s.c(560,1318,80,'#57C6E3',0,16)
    s.ln('M740 1330 L930 1150','#6B3A22',24,2); [s.hoja(150+i*46,1440+(i%2)*40,170,34,-70+i*22,'#2E7D4F','#1E5F3A',1) for i in range(5)]
    for x,y in ((960,1430),(1050,1480),(1000,1520)): s.p(f'M{x-50} {y+30} L{x-20} {y-34} L{x+40} {y-24} L{x+56} {y+30}Z','#F4EEDC',1)
    return s
@d
def limpia():
    s=A(69); s.fondo('#5B7BA6','#A9C1DB'); 
    for x,h,w in ((-20,700,210),(180,900,190),(820,960,200),(1010,760,220)): s.q(x,1300-h,w,h+60,'#7F9BC0',0,1); [s.q(x+24+i*56,1300-h+50+j*110,30,56,'#FFE6A0' if (i+j)%3 else '#5B7BA6',4,0) for i in range(3) for j in range(6)]
    s.q(-20,1290,1240,360,'#EEF4FA',0,2); s.g(3); s.a('<rect x="230" y="260" width="740" height="1100" rx="70" fill="#C0392B"/><rect x="230" y="960" width="740" height="60" fill="#F2C55A"/><rect x="290" y="250" width="620" height="60" rx="30" fill="#8C241C"/>'); s.f()
    s.q(300,380,600,500,'#BFE3EE',34,1); 
    s.a('<clipPath id="v"><rect x="300" y="380" width="600" height="500" rx="34"/></clipPath><g clip-path="url(#v)">'); s.gente(600,1090,1.5,piel='#E0AC7E',ropa='#26324F',gorro='gorra',brazo=60,brazo2=60); s.a('<path d="M300 380 H900 V880 H300Z M600 900 L330 520 A466 466 0 0 1 870 520Z" fill="#fff" fill-rule="evenodd" opacity=".82"/></g>')
    s.ln('M600 900 L800 500','#1D2330',20,2); s.ln('M735 640 L842 420','#1D2330',30,1); s.ln('M430 480 A450 450 0 0 1 770 480','#1D2330',7,0,'stroke-dasharray="4 26"')
    s.c(600,1120,64,'#FFF3C2',2); s.c(600,1120,40,'#FFE07A',0); s.q(400,1190,400,70,'#F4EEDC',12,1); s.t(600,1242,'1903',54,'#8C241C'); [s.c(x,1370,50,'#1D2330',2) for x in (360,840)]; s.ln('M0 1440 H1200 M0 1500 H1200','#9FB4CC',12)
    s.gente(1070,1520,1.0,piel='#E8BE98',ropa='#2E7D6B',cabello='chongo',falda=1,brazo=130); [s.c(s.r.uniform(0,1200),s.r.uniform(0,1560),s.r.choice([6,8,11,14]),'#fff',0) for _ in range(120)]; return s
@d
def platos():
    s=A(71); s.fondo('#F7E3C5','#F2C9A0'); [s.q((i%6)*204-6,(i//6)*204,196,196,('#FBF0DC','#F6E2C2')[(i+i//6)%2],10,0) for i in range(36)]
    s.a('<g filter="url(#s3)" transform="translate(650 780)"><rect x="-430" y="-430" width="860" height="860" rx="80" fill="#B5652A"/><rect x="-390" y="-390" width="780" height="780" rx="60" fill="#D98A45"/><circle r="330" fill="#1E5F78"/><circle r="330" fill="none" stroke="#8E4A1B" stroke-width="18"/></g>')
    for i in range(12):
        a=i*30; s.a(f'<g transform="translate(650 780) rotate({a}) translate(0 -205)"><ellipse rx="26" ry="96" fill="#FBF7EC" filter="url(#s1)"/><ellipse rx="13" ry="70" fill="none" stroke="#3B7FC4" stroke-width="6"/></g>')
    s.a('<circle cx="650" cy="780" r="66" fill="#C9CFDD" filter="url(#s1)"/><circle cx="650" cy="780" r="24" fill="#6B7488"/>')
    for i in range(9): a=i*40+12; s.ln(f'M{650+80*math.cos(math.radians(a)):.0f} {780+80*math.sin(math.radians(a)):.0f} q{60*math.cos(math.radians(a+40)):.0f} {60*math.sin(math.radians(a+40)):.0f} {150*math.cos(math.radians(a)):.0f} {150*math.sin(math.radians(a)):.0f}','#BFE9F5',8,0,'stroke-dasharray="3 20"')
    s.ln('M1080 780 H1150 V640','#6B7488',26,2); s.c(1150,630,32,'#C0392B',2); [s.c(s.r.uniform(80,1140),s.r.uniform(120,520),s.r.uniform(12,40),'#DDF3FA',1) for _ in range(20)]
    s.q(-20,1330,1240,320,'#7E4A2E',0,3); s.gente(190,1560,1.35,piel='#E8BE98',ropa='#3D5A9E',pelo='#6B4A32',cabello='chongo',falda=1,brazo2=100,brazo=30); 
    for k in range(5): s.c(960,1360-k*24,150-k*4,('#FBF7EC','#E9F2FA')[k%2],1,34)
    s.a('<path d="M1080 1240 l34 -18 l-6 34z" fill="#7E4A2E"/>'); return s
@d
def mapa():
    s=A(73); s.fondo('#F8F6EE','#E9E6D8'); L=[('#D9262E','M-40 420 H380 L560 600 H820 L1000 780 H1260'),('#1F7FD1','M200 -40 V300 L420 520 V900 L620 1100 V1660'),('#2E9E57','M-40 980 H300 L480 1160 H900 L1060 1000 V-40'),('#F2B61E','M820 -40 V380 L600 600 L240 960 V1660'),('#7A3E9E','M-40 1360 H760 L960 1160 V1660'),('#1D1D28','M560 -40 V240 L760 440 V980 L1000 1220 H1260')]
    for c,p in L: s.ln(p,c,40,1)
    for x,y in ((560,600),(420,520),(760,600),(420,900),(760,980),(620,1160),(240,1360),(960,1160),(240,980),(820,380),(1060,840),(620,1360)): s.c(x,y,38,'#1D1D28',1); s.c(x,y,23,'#fff',0)
    for x,y in ((120,420),(260,420),(200,120),(1060,300),(1060,560),(820,140),(560,120),(1140,1220),(620,1500),(960,1420),(110,1360),(480,1360)): s.c(x,y,17,'#fff',0); s.a(f'<circle cx="{x}" cy="{y}" r="17" fill="none" stroke="#1D1D28" stroke-width="7"/>')
    s.a('<g filter="url(#s3)" transform="translate(890 1290) rotate(40)"><path d="M-34 0 H34 V400 H-34Z" fill="#12234A"/><path d="M-12 0 H12 V400 H-12Z" fill="#2C4A8E"/><path d="M-34 0 L0 -96 L34 0Z" fill="#F2D9A8"/><path d="M-12 -62 L0 -96 L12 -62Z" fill="#D9262E"/></g>')
    s.a('<g filter="url(#s2)" transform="rotate(-20 250 1180)" opacity=".95"><path d="M60 1140 H560 V1216 H60Z" fill="#F2C55A"/>'+''.join(f'<path d="M{80+i*24} 1140 v{34 if i%5==0 else 20}" stroke="#8A6518" stroke-width="5"/>' for i in range(20))+'</g>'); return s
@d
def chinampas():
    s=A(75); s.fondo('#F9C98B','#F7E0B0','#BFE0D6'); s.sol(860,330,96,'#FFF6DA'); s.p('M-40 760 L250 420 L370 540 L460 470 L760 760Z','#7C8FB5',1); s.p('M190 490 L250 420 L300 470 L270 500 L240 480Z','#fff',0); s.p('M560 760 L860 520 L1240 760Z','#93A5C6',1); s.loma(780,18,'#5F8F6B',6)
    s.q(-20,800,1240,850,s.grad('#6FB7B0','#2F7F8A'),0,0)
    def ch(y,x0,x1,h,z):
        s.p(f'M{x0} {y} H{x1} L{x1+30*z} {y+h} H{x0-30*z}Z','#6B4226',2); s.p(f'M{x0} {y-8} H{x1} L{x1+16*z} {y+h*.45} H{x0-16*z}Z','#8A5A36',0)
        x=x0+20*z; k=0
        while x<x1-10: 
            t=(k//3)%3
            if t==0: s.planta(x,y+h*.3,130*z,'#4F9440',4,16*z)
            elif t==1: s.c(x,y+h*.2,30*z,'#3BB273',1,24*z); s.c(x,y+h*.16,13*z,'#A5DE7C',0)
            else: s.ln(f'M{x} {y+h*.3} v{-50*z}','#3C8240',8*z); s.c(x,y+h*.3-60*z,24*z,'#F0861E',1); s.c(x,y+h*.3-60*z,9*z,'#FFC24A',0)
            x+=52*z; k+=1
        for x in (x0+4,x1-4): s.ln(f'M{x} {y+h*.5} V{y-250*z}','#6B4226',14*z,1); s.c(x,y-300*z,40*z,'#3C8240',1,130*z)
    ch(880,60,470,60,.62); ch(880,690,1160,60,.62); ch(1070,-60,380,90,.95); ch(1070,800,1260,90,.95)
    [s.ln(f'M{s.r.uniform(20,1000):.0f} {y} h{s.r.uniform(80,200):.0f}','#CDEBE4',6,0,'opacity=".55"') for y in range(980,1600,44)]
    s.a('<g filter="url(#s3)"><path d="M230 1370 Q600 1500 990 1360 L930 1500 Q600 1570 300 1500Z" fill="#C0392B"/><path d="M230 1370 Q600 1500 990 1360 L984 1386 Q600 1530 240 1398Z" fill="#F2C55A"/></g>'); s.gente(760,1440,1.0,ropa='#F4EBD8',pant='#EADFC6',gorro='sombrero',brazo=95,brazo2=60); s.ln('M870 900 L640 1600','#8A5A36',14,2)
    for i in range(9): x=330+i*34; s.c(x,1400-(i%2)*22,28,('#F0861E','#E6397E','#F6D04A')[i%3],1); s.c(x,1400-(i%2)*22,10,'#FFF3D0',0)
    return s
@d
def primer_ano():
    s=A(77); s.fondo('#1D2A6B','#7A4BA0','#F2795C','#FFC66B'); s.sol(600,820,190,'#FFF1B8'); s.estrellas(50,420)
    for x,y,c,r in ((260,250,'#FFD15C',130),(930,200,'#6FE3C0',150),(640,330,'#FF8FC0',90)):
        for i in range(16): a=i*math.pi/8; s.ln(f'M{x+r*.35*math.cos(a):.0f} {y+r*.35*math.sin(a):.0f} L{x+r*math.cos(a):.0f} {y+r*math.sin(a):.0f}',c,7)
    s.olas(860,'#2F86B5',180,26,1); s.p('M480 900 H720 L760 1100 H440Z','#FFE6A0',0,'opacity=".45"'); s.olas(1000,'#24709B',210,32,2,40); s.olas(1140,'#1B5A82',240,38,2,-30)
    s.p('M-40 1300 Q300 1130 640 1200 Q960 1130 1240 1270 V1660 H-40Z','#F6DFA8',3); s.p('M-40 1380 Q300 1230 620 1310 Q960 1250 1240 1370 V1660 H-40Z','#EBCB87',1)
    def palma(x,y,h,k,z): 
        s.ln(f'M{x} {y} Q{x+k*.2} {y-h*.5} {x+k} {y-h}','#8A5A36',28*z,2)
        for a in (-170,-140,-105,-70,-38,-8,20,160): s.hoja(x+k,y-h,250*z,34*z,a,'#2A9668' if a%4 else '#1E7A55','#145A3E',1)
        for q in (-18,16): s.c(x+k+q*z,y-h+24*z,19*z,'#6B4226',1)
    palma(150,1330,560,110,1.05); palma(1090,1320,480,-90,.95)
    for x,c,p,b,b2,k in ((380,'#E4573D','#8A5232',150,150,'corto'),(540,'#2E9E77','#7A4526',95,150,'largo'),(700,'#F2B632','#8A5232',150,95,'corto'),(860,'#1F7FD1','#7A4526',150,150,'chongo')): s.gente(x,1530,.86,ropa=c,piel=p,pant='#F4EEDC',brazo=b,brazo2=b2,cabello=k,falda=k!='corto')
    return s
@d
def ajolote():
    s=A(79); s.fondo('#1F9AA0','#136F80','#0A4358'); s.a('<path d="M200 0 L420 0 L700 1100 L380 1100Z M620 0 L760 0 L1120 1000 L900 1000Z" fill="#BFF3E6" opacity=".13"/>')
    for x,h,c in ((60,900,'#1E7A55'),(150,620,'#2A9668'),(1080,840,'#1E7A55'),(1170,1080,'#2A9668'),(990,520,'#3BB273')): s.ln(f'M{x} 1640 q60 {-h*.25:.0f} 0 {-h*.5:.0f} t0 {-h*.5:.0f}',c,30,1); [s.hoja(x+(20 if i%2 else -6),1600-i*h/8,120,24,-30 if i%2 else -150,c,None,1) for i in range(8)]
    s.loma(1420,26,'#7A5B3E',6)
    s.a('<g filter="url(#s3)"><path d="M700 1010 C900 1000 1010 1120 1090 1010 C1130 940 1120 860 1080 800 C1180 900 1210 1080 1080 1190 C960 1280 820 1220 700 1230Z" fill="#F7A8BC"/><path d="M360 960 C520 900 780 940 860 1060 C880 1200 760 1260 560 1240 C420 1230 330 1160 320 1080Z" fill="#F9BDCB"/><path d="M480 1190 l-40 130 q-30 30 -50 20 M480 1190 l0 0 M700 1200 l40 120 q30 30 50 16" stroke="#F7A8BC" stroke-width="44" fill="none" stroke-linecap="round"/></g>')
    for sg,x0 in ((-1,300),(1,700)):
        for k,(dx,dy) in enumerate(((190,-200),(240,-60),(210,80))):
            s.ln(f'M{x0} {760+k*60} Q{x0+sg*dx*.6:.0f} {760+k*60+dy*.3:.0f} {x0+sg*dx} {760+k*60+dy}','#E4486F',30,1)
            for q in range(1,7): t=q/6.5; x=x0+sg*dx*t; y=760+k*60+dy*t*t; s.ln(f'M{x:.0f} {y:.0f} l{sg*-20} -46 M{x:.0f} {y:.0f} l{sg*34} 34','#F2708F',11)
    s.a('<g filter="url(#s2)"><path d="M250 860 C230 640 380 590 500 590 C620 590 770 640 750 860 C740 1010 620 1050 500 1050 C380 1050 260 1010 250 860Z" fill="#FBCBD6"/></g>')
    for x in (350,650): s.c(x,810,30,'#2A1520',0); s.c(x-9,800,10,'#fff',0)
    s.ln('M400 900 Q500 980 600 900','#A83A58',13); s.c(310,890,32,'#F2708F',0,20); s.c(690,890,32,'#F2708F',0,20); [s.c(x,y,9,'#F2A0B4',0) for x,y in ((440,680),(560,660),(500,720),(610,720))]
    for x,y,r in ((820,520,34),(880,400,20),(790,330,46),(300,330,26),(250,210,40),(950,640,14),(610,200,18)): s.a(f'<circle cx="{x}" cy="{y}" r="{r}" fill="#DFF8F2" opacity=".35"/><circle cx="{x}" cy="{y}" r="{r}" fill="none" stroke="#DFF8F2" stroke-width="5" opacity=".7"/>')
    return s
