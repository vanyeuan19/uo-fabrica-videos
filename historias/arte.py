# Ilustraciones originales de recortes de papel (SVG por código). Lienzo 1200x1600.
import math,random
W_,H_=1200,1600
class A:
    def __init__(s,semilla=1): s.o=[];s.d=[];s.r=random.Random(semilla);s.k=0
    def id(s): s.k+=1; return f'g{s.k}'
    def a(s,x): s.o.append(x); return s
    def grad(s,*c,ang=90,rad=None):
        i=s.id(); st=''.join(f'<stop offset="{k/(len(c)-1) if len(c)>1 else 0}" stop-color="{q}"/>' for k,q in enumerate(c))
        if rad: s.d.append(f'<radialGradient id="{i}" gradientUnits="userSpaceOnUse" cx="{rad[0]}" cy="{rad[1]}" r="{rad[2]}">{st}</radialGradient>')
        else:
            t=math.radians(ang); s.d.append(f'<linearGradient id="{i}" x1="0" y1="0" x2="{abs(math.cos(t)):.2f}" y2="{abs(math.sin(t)):.2f}">{st}</linearGradient>')
        return f'url(#{i})'
    def fondo(s,*c): return s.a(f'<rect width="1200" height="1600" fill="{s.grad(*c)}"/>')
    def g(s,sombra=1): return s.a(f'<g filter="url(#s{sombra})">')
    def f(s): return s.a('</g>')
    def p(s,d,c,sm=1,extra=''): return s.a(f'<path d="{d}" fill="{c}" {"filter=%curl(#s%d)%c"%(34,sm,34) if sm else ""} {extra}/>')
    def ln(s,d,c,w,sm=0,extra=''): return s.a(f'<path d="{d}" fill="none" stroke="{c}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round" {"filter=%curl(#s%d)%c"%(34,sm,34) if sm else ""} {extra}/>')
    def c(s,x,y,r,c,sm=1,ry=None,rot=0): return s.a(f'<ellipse cx="{x}" cy="{y}" rx="{r}" ry="{ry or r}" fill="{c}" transform="rotate({rot} {x} {y})" {"filter=%curl(#s%d)%c"%(34,sm,34) if sm else ""}/>')
    def q(s,x,y,w,h,c,rx=0,sm=1,rot=0,extra=''): return s.a(f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{rx}" fill="{c}" transform="rotate({rot} {x+w/2} {y+h/2})" {"filter=%curl(#s%d)%c"%(34,sm,34) if sm else ""} {extra}/>')
    def pol(s,pts,c,sm=1): return s.p('M'+' L'.join(f'{x:.1f} {y:.1f}' for x,y in pts)+'Z',c,sm)
    def t(s,x,y,txt,z,c,peso=800,fam='Poppins,Arial',sm=0,rot=0,anc='middle'): return s.a(f'<text x="{x}" y="{y}" font-size="{z}" font-weight="{peso}" font-family="{fam}" fill="{c}" text-anchor="{anc}" transform="rotate({rot} {x} {y})" {"filter=%curl(#s%d)%c"%(34,sm,34) if sm else ""}>{txt}</text>')
    def loma(s,y,amp,c,n=5,sm=2,x0=-60,x1=1260,fondo=1660):
        ps=[(x0+(x1-x0)*i/n,y+s.r.uniform(-amp,amp)) for i in range(n+1)]; d=f'M{ps[0][0]} {ps[0][1]:.0f}'
        for (a,b),(e,f) in zip(ps,ps[1:]): m=(a+e)/2; d+=f' C{m:.0f} {b:.0f} {m:.0f} {f:.0f} {e:.0f} {f:.0f}'
        return s.p(d+f' L{x1} {fondo} L{x0} {fondo}Z',c,sm)
    def olas(s,y,c,paso=150,h=34,sm=2,fase=0):
        d=f'M-200 {y}'; x=-200+fase
        d=f'M{x} {y}'
        while x<1300: d+=f' q{paso/2} {-h} {paso} 0'; x+=paso
        return s.p(d+' L1400 1700 L-300 1700Z',c,sm)
    def estrellas(s,n,y=900,c='#FFF3D0'):
        for _ in range(n): x,yy,r=s.r.uniform(0,1200),s.r.uniform(0,y),s.r.choice([2,2,3,4,6]); s.a(f'<circle cx="{x:.0f}" cy="{yy:.0f}" r="{r}" fill="{c}" opacity="{s.r.uniform(.4,1):.2f}"/>')
        return s
    def nube(s,x,y,z=1,c='#FFFFFF',sm=2): return s.p(f'M{x-150*z} {y} a{55*z} {55*z} 0 0 1 {60*z} {-62*z} a{85*z} {85*z} 0 0 1 {155*z} {-18*z} a{62*z} {62*z} 0 0 1 {92*z} {80*z}Z',c,sm)
    def sol(s,x,y,r,c,halo='#FFE9A8'):
        for k,o in ((2.1,.16),(1.6,.22),(1.28,.35)): s.a(f'<circle cx="{x}" cy="{y}" r="{r*k}" fill="{halo}" opacity="{o}"/>')
        return s.c(x,y,r,c,2)
    def rayos(s,x,y,c,n=18,r=1800,op=.25):
        for i in range(n):
            a=2*math.pi*i/n; b=a+math.pi/n; s.a(f'<path d="M{x} {y} L{x+r*math.cos(a):.0f} {y+r*math.sin(a):.0f} L{x+r*math.cos(b):.0f} {y+r*math.sin(b):.0f}Z" fill="{c}" opacity="{op}"/>')
        return s
    def hoja(s,x,y,l,an,ang,c,nervio=None,sm=1):
        s.a(f'<g transform="translate({x} {y}) rotate({ang})" {"filter=%curl(#s%d)%c"%(34,sm,34) if sm else ""}><path d="M0 0 C{l*.3} {-an} {l*.75} {-an} {l} 0 C{l*.75} {an} {l*.3} {an} 0 0Z" fill="{c}"/>'+(f'<path d="M{l*.06} 0 L{l*.92} 0" stroke="{nervio}" stroke-width="{max(2,l*.018)}" fill="none"/>' if nervio else '')+'</g>'); return s
    def planta(s,x,y,h,c,n=6,esp=26,lado=.9):
        s.ln(f'M{x} {y} Q{x+20} {y-h/2} {x} {y-h}',c,12,1)
        for i in range(n): k=i/(n); s.hoja(x+8*math.sin(k*3),y-h*(.15+.8*k),h*.42*(1.1-k*.5),esp*(1.1-k*.4),(-28 if i%2 else -152),c,None,1)
        return s
    def gente(s,x,y,z=1,piel='#B9764A',ropa='#D9482B',pelo='#2B1B17',pant='#26324F',brazo=0,brazo2=0,falda=0,gorro=None,espalda=0,cabello='corto'):
        """Personaje de papel: y es el piso. brazo: grados (0 abajo, 180 arriba)."""
        T=lambda v:v*z
        s.a(f'<g transform="translate({x} {y}) scale({z})" filter="url(#s2)">')
        s.a(f'<path d="M-34 -150 L-40 0 L-6 0 L0 -120 L6 0 L40 0 L34 -150Z" fill="{pant}"/><path d="M-50 0 h48 v-14 q-10 -12 -30 -10z M50 0 h-48 v-14 q10 -12 30 -10z" fill="#1E1512"/>')
        if falda: s.a(f'<path d="M-36 -190 L-78 -36 Q0 -14 78 -36 L36 -190Z" fill="{ropa}"/>')
        s.a(f'<path d="M-52 -290 Q0 -318 52 -290 L46 -140 Q0 -126 -46 -140Z" fill="{ropa}"/>')
        for sg,b in ((-1,brazo),(1,brazo2)):
            s.a(f'<g transform="translate({sg*46} -282) rotate({-sg*b})"><rect x="-17" y="-8" width="34" height="122" rx="17" fill="{ropa}"/><circle cx="0" cy="122" r="17" fill="{piel}"/></g>')
        s.a(f'<rect x="-15" y="-322" width="30" height="40" rx="12" fill="{piel}"/><ellipse cx="0" cy="-366" rx="52" ry="58" fill="{piel}"/>')
        if espalda: s.a(f'<ellipse cx="0" cy="-374" rx="55" ry="60" fill="{pelo}"/>')
        else:
            if cabello=='largo': s.a(f'<path d="M-58 -372 Q-66 -438 0 -440 Q66 -438 58 -372 L62 -290 Q48 -280 40 -300 L42 -380 Q0 -396 -42 -380 L-40 -300 Q-48 -280 -62 -290Z" fill="{pelo}"/>')
            elif cabello=='chongo': s.a(f'<circle cx="0" cy="-440" r="30" fill="{pelo}"/><path d="M-55 -362 Q-62 -432 0 -432 Q62 -432 55 -362 Q36 -402 0 -402 Q-36 -402 -55 -362Z" fill="{pelo}"/>')
            else: s.a(f'<path d="M-55 -366 Q-62 -434 0 -434 Q62 -434 55 -366 Q40 -398 6 -398 Q-30 -396 -55 -366Z" fill="{pelo}"/>')
            s.a('<circle cx="-19" cy="-364" r="5.500" fill="#20140F"/><circle cx="19" cy="-364" r="5.500" fill="#20140F"/><path d="M-13 -340 Q0 -328 13 -340" stroke="#20140F" stroke-width="4.500" fill="none" stroke-linecap="round"/><circle cx="-31" cy="-348" r="8" fill="#E4573D" opacity=".35"/><circle cx="31" cy="-348" r="8" fill="#E4573D" opacity=".35"/>')
        if gorro=='sombrero': s.a('<ellipse cx="0" cy="-404" rx="112" ry="20" fill="#D9A648"/><path d="M-46 -406 Q-40 -470 0 -470 Q40 -470 46 -406Z" fill="#E8BC62"/><path d="M-46 -412 Q0 -400 46 -412 L46 -424 Q0 -412 -46 -424Z" fill="#B23A24"/>')
        if gorro=='gorra': s.a('<path d="M-56 -388 Q-54 -446 0 -446 Q54 -446 56 -388Z" fill="#26324F"/><path d="M-10 -388 h84 q8 0 8 10 h-92z" fill="#17203A"/>')
        if gorro=='corona': s.a('<path d="M-50 -400 L-56 -470 L-26 -434 L0 -480 L26 -434 L56 -470 L50 -400Z" fill="#F2B632"/>')
        return s.a('</g>')
    def svg(s):
        som=''.join(f'<filter id="s{i}" x="-30%" y="-30%" width="160%" height="160%"><feDropShadow dx="0" dy="{dy}" stdDeviation="{b}" flood-color="#0B0A1E" flood-opacity="{o}"/></filter>' for i,dy,b,o in ((1,5,5,.28),(2,10,12,.32),(3,20,24,.4)))
        return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 1600" width="1200" height="1600"><defs>{som}<filter id="gr"><feTurbulence type="fractalNoise" baseFrequency=".85" numOctaves="3" seed="4"/><feColorMatrix values="0 0 0 0 .5  0 0 0 0 .45  0 0 0 0 .4  0 0 0 .55 -.16"/></filter>{"".join(s.d)}</defs>{"".join(s.o)}<rect width="1200" height="1600" filter="url(#gr)" opacity=".22" style="mix-blend-mode:multiply"/></svg>'
