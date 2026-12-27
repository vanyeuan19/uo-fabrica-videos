from papel import *
def perro(abre,feliz=0):
    s,c=lienzo(640,640);cf='cafe'
    for k in(-1,1):
        c.save();c.translate(320,0);c.scale(k,1);c.move_to(140,120);c.curve_to(260,60,310,190,285,330);c.curve_to(270,400,205,390,190,320);c.curve_to(180,240,150,200,120,190);c.close_path();pinta(c,'5E3214');c.restore()
    c.move_to(150,240);c.curve_to(150,90,490,90,490,240);c.curve_to(510,400,470,470,430,500);c.line_to(210,500);c.curve_to(170,470,130,400,150,240);c.close_path();pinta(c,cf)
    c.move_to(292,130);c.curve_to(300,230,270,260,255,330);c.line_to(385,330);c.curve_to(370,260,340,230,348,130);c.close_path();pinta(c,'crema')
    y=60 if abre else 12
    c.move_to(222,400);c.curve_to(235,470+y,275,520+y,320,522+y);c.curve_to(365,520+y,405,470+y,418,400);c.close_path();pinta(c,'crema')
    c.move_to(250,412);c.curve_to(262,470+y*.9,290,494+y*.9,320,495+y*.9);c.curve_to(350,494+y*.9,378,470+y*.9,390,412);c.close_path();pinta(c,'tinta')
    if abre:ov(c,320,508,40,44,'rosa');ruta(c,[(268,420),(294,420),(281,456)]);pinta(c,'blanco');ruta(c,[(346,420),(372,420),(359,456)]);pinta(c,'blanco')
    ov(c,268,372,72,56,'crema');ov(c,372,372,72,56,'crema');ov(c,320,330,52,36,'tinta');ov(c,305,320,13,7,'blanco')
    for x in(236,404):ov(c,x,256,33,36,'blanco');ov(c,x+(6 if x<320 else -6),262,17,19,'tinta')
    c.set_line_width(17);c.set_source_rgb(*rgb('tinta'));
    if feliz:c.set_line_cap(1);c.arc(232,196,30,3.5,5.9);c.new_sub_path();c.arc(408,196,30,3.5,5.9)
    else:c.move_to(186,190);c.line_to(262,216);c.move_to(454,190);c.line_to(378,216)
    c.stroke()
    return Pieza(puntos(arr(s)))
def licuadora(k):
    s,c=lienzo(480,720)
    ruta(c,[(165,40),(315,40),(325,98),(155,98)]);pinta(c,'tinta');ruta(c,[(98,96),(382,96),(340,456),(140,456)]);pinta(c,'cielo')
    y=[250,226,262][k%3];c.move_to(117,y);c.curve_to(190,y-70+k*25,270,y+75-k*30,364,y-8);c.line_to(336,444);c.line_to(144,444);c.close_path();pinta(c,'verde')
    for i in range(7):a=i*1.7+k*2.1;ov(c,240+math.cos(a)*74,350+math.sin(a*1.3)*58,15,12,['amarillo','rosa','crema'][i%3],a)
    c.set_source_rgb(*rgb('blanco'));c.set_line_width(13);c.move_to(134,124);c.line_to(160,330);c.stroke();c.set_line_width(28);c.set_source_rgb(*rgb('tinta'));c.move_to(374,150);c.curve_to(462,150,456,370,352,372);c.stroke()
    ruta(c,[(132,452),(348,452),(396,672),(84,672)]);pinta(c,'rosa');ruta(c,[(76,660),(404,660),(410,694),(70,694)]);pinta(c,'tinta')
    ov(c,240,566,46,46,'crema');ov(c,240,566,31,31,'tinta');c.set_source_rgb(*rgb('amarillo'));c.set_line_width(9);c.move_to(240,566);c.line_to(240+26*math.cos(k),566-26);c.stroke()
    return Pieza(puntos(arr(s)))
def camion(k):
    s,c=lienzo(1000,620);b=[0,-7,3][k%3]
    c.translate(0,b)
    for i in range(5):
        x=62+i*112;c.move_to(x,212);c.curve_to(x,160,x+96,160,x+96,212);c.line_to(x+96,420);c.line_to(x,420);c.close_path();pinta(c,['gris','E9EBF2'][i%2]);ruta(c,[(x+30,140),(x+66,140),(x+66,176),(x+30,176)]);pinta(c,'tinta');ruta(c,[(x+14,268),(x+82,268),(x+82,322),(x+14,322)]);pinta(c,'naranja')
    c.set_source_rgb(*rgb('tinta'));c.set_line_width(14);c.move_to(46,346);c.line_to(640,346);c.stroke();ruta(c,[(30,410),(660,410),(660,476),(30,476)]);pinta(c,'noche')
    c.move_to(650,476);c.line_to(650,196);c.line_to(800,196);c.curve_to(836,200,856,300,872,318);c.line_to(950,340);c.line_to(964,476);c.close_path();pinta(c,'rosa');ruta(c,[(694,226),(792,226),(832,322),(694,322)]);pinta(c,'cielo');ruta(c,[(712,238),(744,238),(724,310),(712,310)]);pinta(c,'blanco');ov(c,936,392,20,24,'amarillo');ruta(c,[(640,466),(976,466),(976,500),(640,500)]);pinta(c,'tinta')
    # bocina
    ruta(c,[(700,150),(742,136),(742,186),(700,172)]);pinta(c,'tinta');ruta(c,[(742,136),(830,92),(830,214),(742,186)]);pinta(c,'amarillo');ov(c,830,153,20,62,'tinta')
    c.translate(0,-b)
    for x in(170,520,820):ov(c,x,500,70,70,'tinta');ov(c,x,500,34,34,'gris');[ov(c,x+20*math.cos(q+k),500+20*math.sin(q+k),6,6,'tinta') for q in(0,2.1,4.2)]
    return Pieza(puntos(arr(s)))
def rayo(col,n=9,r0=150,r1=250,z=560):
    """estallido de papel"""
    s,c=lienzo(z,z);ps=[]
    for i in range(n*2):a=i*math.pi/n+rng.uniform(-.07,.07);r=(r1 if i%2 else r0)*rng.uniform(.92,1.08);ps.append((z/2+r*math.cos(a),z/2+r*math.sin(a)))
    ruta(c,ps);pinta(c,col);return Pieza(puntos(arr(s),11,.12),0)
def rayos(col,n=14):
    s,c=lienzo(2300,2300)
    for i in range(n):a=i*2*math.pi/n;d=math.pi/n*.5;ruta(c,[(1150,1150),(1150+1140*math.cos(a-d),1150+1140*math.sin(a-d)),(1150+1140*math.cos(a+d),1150+1140*math.sin(a+d))]);pinta(c,col)
    a=arr(s);a[...,:3]=np.clip(a[...,:3]*grano(2300,2300,.8)[...,None],0,255);return Pieza(a,0,sombra=5)
def ficha(w,h,col,r=6):
    s,c=lienzo(w,h);ruta(c,[(rng.uniform(0,r),rng.uniform(0,r)),(w-rng.uniform(0,r),rng.uniform(0,r)),(w-rng.uniform(0,r),h-rng.uniform(0,r)),(rng.uniform(0,r),h-rng.uniform(0,r))]);pinta(c,col);a=arr(s);a[...,:3]=np.minimum(np.clip(a[...,:3]*grano(h,w,.8)[...,None],0,255),a[...,3:]);return Pieza(a,0,sombra=8)
def pila():
    s,c=lienzo(880,250);c.set_line_width(26);c.set_line_join(1);c.rectangle(20,20,790,210);c.set_source_rgb(*rgb('crema'));c.stroke();c.rectangle(823,80,40,90);pinta(c,'crema');return Pieza(arr(s),0,sombra=10)
def reloj():
    s,c=lienzo(700,700);ov(c,350,350,330,330,'tinta');ov(c,350,350,292,292,'crema')
    c.move_to(350,350);c.arc(350,350,270,-math.pi/2,-math.pi/2+math.pi/3);c.close_path();pinta(c,'amarillo')
    for i in range(12):a=i*math.pi/6;c.set_line_width(20 if i%3==0 else 10);c.set_source_rgb(*rgb('tinta'));c.move_to(350+math.cos(a)*(222 if i%3==0 else 244),350+math.sin(a)*(222 if i%3==0 else 244));c.line_to(350+math.cos(a)*272,350+math.sin(a)*272);c.stroke()
    return Pieza(puntos(arr(s),10,.12),14,'blanco')
def aguja(l,g,col):
    s,c=lienzo(g*2,l*2);ruta(c,[(g*.55,l*1.12),(g*.8,l*.08),(g*1.2,l*.08),(g*1.45,l*1.12)]);pinta(c,col);ov(c,g,l,g*.95,g*.95,col);return Pieza(arr(s),0,sombra=8)
def etiqueta(precio):
    s,c=lienzo(760,470);ruta(c,[(120,20),(745,34),(735,450),(118,440),(14,232)]);pinta(c,'amarillo');ov(c,96,232,26,26,'tinta')
    c.set_source_rgb(*rgb('tinta'));c.select_font_face('Poppins',0,1);c.set_font_size(50);c.move_to(170,112);c.show_text('Hoy en Amazon');c.select_font_face('Anton',0,0);c.set_font_size(212);c.move_to(166,342);c.show_text(precio);c.select_font_face('Poppins',0,1);c.set_font_size(33);c.move_to(170,412);c.show_text('Precio del 27 dic. Puede cambiar.');return Pieza(puntos(arr(s),10,.08),13,'blanco')
def marca():
    i=cv2.imread(AQ+'/../logo.png',-1);k=820/i.shape[1];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_AREA);h,w=i.shape[:2];s,c=lienzo(w+90,h+90);ruta(c,[(10,16),(w*.5,4),(w+78,14),(w+84,h+78),(w*.6,h+86),(5,h+74)]);pinta(c,'blanco');a=arr(s);r=a[45:45+h,45:45+w]
    if i.shape[2]==4:
        o=i[...,3:]/255.;r[...,:3]=r[...,:3]*(1-o)+i[...,:3]*o
    else:r[...,:3]=np.minimum(r[...,:3],i[...,:3])
    return Pieza(a,0,sombra=16)
