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
