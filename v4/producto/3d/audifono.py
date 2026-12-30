"""Audífono de diadema en 3D (Blender/Cycles), medido sobre las fotos del Sony WH-CH520. Es una recreación: el video lo dice.
modelo(colores) arma la escena; X derecha, Z arriba, cámara en -Y. Unidades: 1 = 100 puntos de la foto de frente."""
import bpy,math,numpy as np
from mathutils import Vector,Matrix
from bpy_extras.object_utils import world_to_camera_view
def smooth(a,b,x):u=np.clip((x-a)/(b-a),0,1);return u*u*(3-2*u)
def spline(P,n=600):
    P=np.array(P,float);d=np.r_[0,np.cumsum(np.hypot(*np.diff(P,axis=0).T))];
    # Catmull-Rom centrípeta por longitud
    m=np.gradient(P,d,axis=0,edge_order=2);t=np.linspace(0,d[-1],n);i=np.clip(np.searchsorted(d,t)-1,0,len(d)-2);h=(d[i+1]-d[i])[:,None];u=((t-d[i])/(d[i+1]-d[i]))[:,None]
    return (2*u**3-3*u**2+1)*P[i]+(u**3-2*u**2+u)*h*m[i]+(-2*u**3+3*u**2)*P[i+1]+(u**3-u**2)*h*m[i+1],t
def malla(n,V,F,mat,sub=0,liso=True):
    me=bpy.data.meshes.new(n);me.from_pydata([tuple(v) for v in V],[],F);me.update();o=bpy.data.objects.new(n,me);bpy.context.collection.objects.link(o);me.materials.append(mat)
    if liso:me.shade_smooth()
    if sub:q=o.modifiers.new('s','SUBSURF');q.levels=q.render_levels=sub
    return o
def rejilla(a,b,ca=False,cb=False):
    """caras de una rejilla a×b"""
    F=[]
    for i in range(a if ca else a-1):
        for j in range(b if cb else b-1):F.append((i*b+j,i*b+(j+1)%b,((i+1)%a)*b+(j+1)%b,((i+1)%a)*b+j))
    return F
def nodos(n,col,rug,**k):
    m=bpy.data.materials.new(n);m.use_nodes=True;t=m.node_tree;p=t.nodes['Principled BSDF'];p.inputs['Base Color'].default_value=(*col,1);p.inputs['Roughness'].default_value=rug
    for a,v in k.get('p',{}).items():p.inputs[a].default_value=v
    if k.get('grano'):
        c=t.nodes.new('ShaderNodeTexCoord');z=t.nodes.new('ShaderNodeTexNoise');z.inputs['Scale'].default_value=k['grano'][0];z.inputs['Detail'].default_value=3;b=t.nodes.new('ShaderNodeBump');b.inputs['Strength'].default_value=k['grano'][1];b.inputs['Distance'].default_value=.01;t.links.new(c.outputs['Object'],z.inputs['Vector']);t.links.new(z.outputs['Fac'],b.inputs['Height']);t.links.new(b.outputs['Normal'],p.inputs['Normal'])
    return m
def lin(h):return tuple(((c/255+.055)/1.055)**2.4 if c>10 else c/3295 for c in (int(h[i:i+2],16) for i in(1,3,5)))
# --- diadema: contorno de afuera y de adentro, medidos en la foto (mitad derecha) ---
EXT=[(0,15.9),(1.2,15.83),(2.4,15.55),(3.6,15.0),(4.55,14.3),(5.36,13.15),(6.3,11.55),(6.88,9.6),(7.09,8.2),(7.02,6.8),(6.78,5.9),(6.46,5.35)]
class Banda:
    def __init__(s):
        s.P,s.t=spline(EXT,900);T=np.gradient(s.P,s.t,axis=0);T/=np.hypot(*T.T)[:,None];s.T=T;s.N=np.c_[-T[:,1],T[:,0]]*1.0;s.N*=np.sign((s.N*(s.P-np.array([0,8])))[:,:].sum(1))[:,None];s.L=s.t[-1]
    def en(s,u):return np.array([np.interp(u,s.t,s.P[:,k]) for k in(0,1)]).T,np.array([np.interp(u,s.t,s.N[:,k]) for k in(0,1)]).T
def barrido(B,u,g,d,off,r,seg=8,lado=1):
    """tira a lo largo de la banda: grosor g(u), ancho d(u), separación off de la cara de afuera, orilla redonda r"""
    V=[];M=None
    for x in u:
        p,n=B.en(x);G=g(x);D=d(x);R=min(r,G*.49,D*.49);S=[]
        for (cx,cy,a0) in((D/2-R,-R,0),(-(D/2-R),-R,90),(-(D/2-R),-(G-R),180),(D/2-R,-(G-R),270)):
            for k in range(seg+1):a=math.radians(a0+90*k/seg);S.append((cx+R*math.cos(a),cy+R*math.sin(a)))
        # subdivide lados largos
        Q=[]
        for i,a in enumerate(S):
            b=S[(i+1)%len(S)];Q.append(a)
            if i%(seg+1)==seg:
                for k in range(1,6):Q.append((a[0]+(b[0]-a[0])*k/6,a[1]+(b[1]-a[1])*k/6))
        M=len(Q)
        for y,h in Q:q=p+n*(h-off);V.append((lado*q[0],y,q[1]))
    F=rejilla(len(u),M,cb=True);F+=[tuple(range(M))[::-1],tuple(range((len(u)-1)*M,len(u)*M))]
    if lado<0:F=[f[::-1] for f in F]
    return V,F
def entera(B,ur,*a,**k):
    """pieza de lado a lado, sin costura arriba"""
    v,_=barrido(B,ur,*a,lado=1,**k);M=len(v)//len(ur);R=[v[i*M:(i+1)*M] for i in range(len(ur))];V=[(-x,y,z) for w in R[:0:-1] for x,y,z in w]+[p for w in R for p in w];n=2*len(ur)-1
    return V,rejilla(n,M,cb=True)+[tuple(range(M))[::-1],tuple(range((n-1)*M,n*M))]
def copa(lado,mats,botones):
    """audífono por revolución, con ranuras hechas en la malla. Eje n hacia afuera."""
    n=Vector((.84*lado,0,-.5426)).normalized();up=Vector((.5426*lado,0,.84)).normalized();y=n.cross(up)*lado;c0=Vector((2.62*lado,0,4.22));obs=[]
    # perfil (r,h) de la carcasa
    pr=[(2.55,1.22),(2.93,1.22),(2.97,1.26),(2.97,1.36),(2.93,1.40),(2.86,1.42),(2.86,1.47),(2.99,1.49),(3.06,1.54),(3.08,1.62),(3.08,2.02),(3.05,2.12),(2.98,2.20),(2.42,2.62),(2.32,2.67),(2.18,2.69),(1.5,2.70),(.7,2.70),(0.004,2.70)]
    pr=np.array(pr);d=np.r_[0,np.cumsum(np.hypot(*np.diff(pr,axis=0).T))];s=np.unique(np.r_[np.linspace(0,d[-1],150),np.linspace(1.0,2.95,230)]);r=np.interp(s,d,pr[:,0]);h=np.interp(s,d,pr[:,1])
    for _ in range(3):r[1:-1]=.25*r[:-2]+.5*r[1:-1]+.25*r[2:];h[1:-1]=.25*h[:-2]+.5*h[1:-1]+.25*h[2:]
    s=np.r_[0,np.cumsum(np.hypot(np.diff(r),np.diff(h)))];A=900;th=np.linspace(0,2*math.pi,A,endpoint=False);TH,SS=np.meshgrid(th,s,indexing='ij');RR=np.broadcast_to(r,TH.shape)
    sr=lambda q:np.interp(-q,-r[len(r)//2:],s[len(r)//2:]);sh=lambda q:s[np.argmin(np.abs(h-q)+(r<2.9)*9)]
    def dist(P):
        """distancia en la superficie a una línea [(ángulo,s)…]"""
        D=np.full(TH.shape,9.)
        for (a0,s0),(a1,s1) in zip(P[:-1],P[1:]):
            am=(a0+a1)/2;dt=(TH-am+math.pi)%(2*math.pi)-math.pi;rm=max(.8,float(np.interp((s0+s1)/2,s,r)));X=dt*rm;Y=SS;ax=(a0-am)*rm;bx=(a1-am)*rm;vx,vy=bx-ax,s1-s0;q=np.clip(((X-ax)*vx+(Y-s0)*vy)/(vx*vx+vy*vy+1e-9),0,1);D=np.minimum(D,np.hypot(X-ax-q*vx,Y-s0-q*vy))
        return D
    g=math.radians;arc=lambda a,b,q,m=90:[(g(a+(b-a)*k/m),q) for k in range(m+1)];si=sr(2.36);se=sh(1.80);fl=1 if lado<0 else 1
    esq=lambda a,sa,b,sb,m=10:[(a+(b-a)*math.sin(math.pi/2*k/m),sa+(sb-sa)*(1-math.cos(math.pi/2*k/m))) for k in range(m+1)]
    # ángulos: 90° = arriba de la copa. Panel de arriba, cerrado en un lado y abierto en el otro
    L=arc(-38,186,si,150)+esq(g(186),si,g(193),si-.18)+[(g(193),se+.20)]+esq(g(193),se+.20,g(188),se)[::1]+arc(188,40,se,90);Dg=dist(L);Dg=np.minimum(Dg,dist([(g(-38),si),(g(-41),si-.16)]))
    if botones:
        a,b=g(-84),g(-52);w=.17;sm=sh(1.80);C=[(a+(w*math.cos(q))/3.08*-1,sm+w*math.sin(q)) for q in np.linspace(-math.pi/2,math.pi/2,14)][::1]+[(b+(w*math.cos(q))/3.08,sm+w*math.sin(q)) for q in np.linspace(math.pi/2,-math.pi/2,14)];C.append(C[0]);Dg=np.minimum(Dg,dist(C));
        for q in(-73,-63):Dg=np.minimum(Dg,dist([(g(q),sm-w),(g(q),sm+w)]))
        Dp=np.minimum(dist([(g(-56.6),sm-.065),(g(-56.6),sm+.065)]),dist([(g(-57.8),sm),(g(-55.4),sm)]))
        Dg=np.minimum(Dg,Dp+.012)
    pf=.075*(1-smooth(.014,.034,Dg));dr=np.gradient(r,s);dh=np.gradient(h,s);NR=dh;NH=-dr;q=np.hypot(NR,NH);NR,NH=NR/q,NH/q
    R2=RR-pf*NR*(1);H2=h[None]-pf*NH
    # el perfil se recorre de adentro a la cara: normal hacia afuera
    ct=np.cos(TH);st=np.sin(TH);V=np.empty(TH.shape+(3,));o=np.array(c0)
    for k in range(3):V[...,k]=o[k]+n[k]*H2+R2*(ct*y[k]+st*up[k])
    F=rejilla(A,len(s),ca=True);F=[f[::-1] for f in F] if True else F
    obs.append(malla('casco',V.reshape(-1,3),F,mats['casco']))
    # color oscuro dentro de la ranura
    at=obs[-1].data.attributes.new('ran','FLOAT','POINT');at.data.foreach_set('value',(1-smooth(.008,.030,Dg)).astype(np.float32).ravel())
    # cojín
    cu=[(1.12,.95),(1.10,.6),(1.22,.28),(1.5,.08),(1.95,.0),(2.4,.04),(2.75,.18),(2.98,.45),(3.05,.75),(3.02,1.0),(2.92,1.14),(2.6,1.18)];P,_=spline(cu,90);A2=220;th2=np.linspace(0,2*math.pi,A2,endpoint=False);V=[]
    for a in th2:
        for (rr,hh) in P:v=c0+n*float(hh)+(y*math.cos(a)+up*math.sin(a))*float(rr);V.append(v)
    obs.append(malla('cojin',V,[f[::-1] for f in rejilla(A2,90,ca=True)],mats['cojin']))
    V=[c0+n*.62]+[c0+n*.66+(y*math.cos(a)+up*math.sin(a))*1.3 for a in np.linspace(0,2*math.pi,64,endpoint=False)];obs.append(malla('tela',V,[(0,1+(i+1)%64,1+i) for i in range(64)],mats['tela']))
    # puerto y luz en el costado de abajo (solo la copa con botones)
    def sobre(a,hh,ex):return c0+n*hh+(y*math.cos(a)+up*math.sin(a))*(3.08+ex)
    if botones:
        def capsula(a0,la,lh,ex,mat,nm):
            V=[sobre(g(a0),1.80,ex)];m=48
            for k in range(m):
                q=2*math.pi*k/m;cx=math.copysign(la-lh,math.cos(q))+lh*math.cos(q);V.append(sobre(g(a0)+cx/3.08,1.80+lh*math.sin(q),ex))
            return malla(nm,V,[(0,1+k,1+(k+1)%m) for k in range(m)]+[(0,1+(k+1)%m,1+k) for k in range(m)],mat)
        def anillo(a0,la,lh,mat):
            V=[];m=64;kk=8
            for k in range(m):
                q=2*math.pi*k/m;co,sn=math.cos(q),math.sin(q)
                for z in range(kk):
                    w=2*math.pi*z/kk;e=.028*math.cos(w);cx=math.copysign(la-lh,co)+(lh+e)*co;V.append(sobre(g(a0)+cx/3.08,1.80+(lh+e)*sn,.006+.022*math.sin(w)))
            return malla('aro',V,rejilla(m,kk,ca=True,cb=True),mat)
        obs+=[capsula(-112,.27,.095,.004,mats['hoyo'],'puerto'),anillo(-112,.27,.095,mats['metal']),capsula(-112,.17,.022,.007,mats['lengua'],'lengua'),capsula(-94,.028,.0279,.003,mats['hoyo'],'luz'),capsula(-134,.06,.024,.003,mats['hoyo'],'micro')]
    return obs
def modelo(hexc,fuente,logo='#FFFFFF'):
    bpy.ops.wm.read_factory_settings(use_empty=True);col=lin(hexc);M={}
    M['casco']=nodos('casco',col,.42,grano=(260,.05));t=M['casco'].node_tree;p=t.nodes['Principled BSDF'];a=t.nodes.new('ShaderNodeAttribute');a.attribute_name='ran';mx=t.nodes.new('ShaderNodeMix');mx.data_type='RGBA';rg=t.nodes.new('ShaderNodeRGB');rg.outputs[0].default_value=(*col,1);rg.name='COL';ob=t.nodes.new('ShaderNodeRGB');ob.outputs[0].default_value=(*[c*.10 for c in col],1);ob.name='COLR';t.links.new(a.outputs['Fac'],mx.inputs[0]);t.links.new(rg.outputs[0],mx.inputs[6]);t.links.new(ob.outputs[0],mx.inputs[7]);t.links.new(mx.outputs[2],p.inputs['Base Color'])
    M['brazo']=nodos('brazo',col,.40,grano=(260,.05));M['cojin']=nodos('cojin',col,.50,grano=(38,.10),p={'Sheen Weight':.12});M['tela']=nodos('tela',(.012,.012,.014),.9);M['hoyo']=nodos('hoyo',(.006,.006,.007),.5);M['metal']=nodos('metal',(.62,.61,.60),.22,p={'Metallic':1.});M['lengua']=nodos('lengua',(.05,.05,.055),.4);M['logo']=nodos('logo',lin(logo),.35);M['junta']=nodos('junta',tuple(c*.12 for c in col),.6)
    B=Banda();obs=[];bpy.context.scene['x']=1;uj=np.interp(-13.05,-B.P[:,1],B.t);L=B.L
    # arco de arriba (de junta a junta) y sus dos brazos
    gp=lambda x:.02+.80*(1-smooth(.10,1.0,(x/(uj-.05)))**1.25)
    obs.append(malla('arco',*entera(B,np.linspace(0,uj-.02,110),lambda x:.46,lambda x:2.02+.10*(x/uj)**2,0,.13),M['brazo']));obs.append(malla('almohada',*entera(B,np.linspace(0,uj-.06,140),gp,lambda x:1.80-.45*smooth(.80,1.,x/uj)**2,.45,.36,seg=12),M['cojin']))
    for l in(1,-1):
        u=np.linspace(uj-.10,uj+.16,6);obs.append(malla('junta',*barrido(B,u,lambda x:.42,lambda x:2.0,.03,.10,lado=l),M['junta']))
        # brazo: se ensancha a la mitad y termina redondo
        def gb(x):q=(x-uj)/(L-uj);return .56+.27*smooth(0,.55,q)+.26*smooth(.5,1.,q)
        def db(x):
            r=.62;f=max(0,r-(L-x));return 2.14+.12*smooth(uj,uj+2,x)-2*(r-math.sqrt(max(0,r*r-f*f)))
        ue=L-.62*(1-np.cos(np.linspace(math.pi/2,0,40)));u=np.r_[np.linspace(uj+.03,L-.63,150),np.sort(L-.62*(1-np.sin(np.linspace(0,math.pi/2,44))))];u=np.unique(u);obs.append(malla('brazo',*barrido(B,u,gb,db,0,.13,lado=l),M['brazo']))
        # SONY sobre el brazo, por afuera
        cu=bpy.data.curves.new('tx','FONT');cu.body='SONY';cu.font=bpy.data.fonts.load(fuente);cu.size=1;cu.resolution_u=8;ot=bpy.data.objects.new('tx',cu);bpy.context.collection.objects.link(ot);bpy.context.view_layer.update();me=bpy.data.meshes.new_from_object(ot);bpy.data.objects.remove(ot);W=np.array([v.co for v in me.vertices]);W[:,0]-=(W[:,0].min()+W[:,0].max())/2;W[:,1]-=(W[:,1].min()+W[:,1].max())/2;W[:,0]*=1.95/np.ptp(W[:,0]);W[:,1]*=.42/np.ptp(W[:,1])
        for v,(a,b,_) in zip(me.vertices,W):
            q,nn=B.en(L-1.95-a);q=q+nn*.006;v.co=(l*q[0],-l*b,q[1])
        o=bpy.data.objects.new('sony',me);bpy.context.collection.objects.link(o);me.materials.clear();me.materials.append(M['logo']);obs.append(o)
        # bisagra: une brazo y copa
        obs+=copa(l,M,l>0)
        V=[];m=40;ce=Vector((5.45*l,0,5.75));ax=Vector((.5426*l,0,.84)).normalized();ex=Vector((.84*l,0,-.5426)).normalized()
        for k,(rz,z) in enumerate(((.0,-.55),(.62,-.55),(.70,-.45),(.70,.12),(.60,.22),(.0,.22))):
            for j in range(m):q=2*math.pi*j/m;V.append(ce+ax*z+ex*(rz*.62*math.cos(q))+Vector((0,1,0))*(rz*1.25*math.sin(q)))
        obs.append(malla('bisagra',V,rejilla(6,m,cb=True),M['brazo']))
    eje=bpy.data.objects.new('EJE',None);bpy.context.collection.objects.link(eje)
    for o in obs:o.location=(0,0,-8.0);o.parent=eje
    return eje,M
def pinta(M,hexc,logo):
    c=lin(hexc)
    for n in('brazo','cojin'):M[n].node_tree.nodes['Principled BSDF'].inputs['Base Color'].default_value=(*c,1)
    t=M['casco'].node_tree.nodes;t['COL'].outputs[0].default_value=(*c,1);t['COLR'].outputs[0].default_value=(*[x*.10 for x in c],1);M['junta'].node_tree.nodes['Principled BSDF'].inputs['Base Color'].default_value=(*[x*.12 for x in c],1);M['logo'].node_tree.nodes['Principled BSDF'].inputs['Base Color'].default_value=(*lin(logo),1)
def estudio(W,H,spp=32):
    s=bpy.context.scene;s.render.engine='CYCLES';c=s.cycles;c.device='CPU';c.samples=spp;c.use_adaptive_sampling=True;c.adaptive_threshold=.03;c.use_denoising=True;c.denoiser='OPENIMAGEDENOISE';c.max_bounces=5;c.diffuse_bounces=3;c.glossy_bounces=3;c.caustics_reflective=c.caustics_refractive=False;s.render.film_transparent=True;s.render.resolution_x,s.render.resolution_y=W,H;s.render.use_persistent_data=True;s.render.image_settings.file_format='PNG';s.render.image_settings.color_mode='RGBA';s.render.image_settings.compression=30
    s.view_settings.view_transform='Khronos PBR Neutral';w=bpy.data.worlds.new('w');s.world=w;w.use_nodes=True;w.node_tree.nodes['Background'].inputs[0].default_value=(1,1,1,1);w.node_tree.nodes['Background'].inputs[1].default_value=.36
    def luz(p,z,e,col=(1,1,1),alto=None):
        l=bpy.data.lights.new('l','AREA');l.shape='RECTANGLE';l.size=z;l.size_y=alto or z;l.energy=e;l.color=col;o=bpy.data.objects.new('l',l);o.location=p;o.rotation_euler=(Vector((0,0,0))-Vector(p)).to_track_quat('-Z','Y').to_euler();bpy.context.collection.objects.link(o);return o
    luz((-13,-17,17),13,4600,(1,.985,.96));luz((20,-6,6),7,2300,(1,1,1),17);luz((-20,9,5),6,2400,(1,1,1),17);luz((3,16,17),13,2600);luz((4,-16,-20),18,420,(1,.97,.94))
    k=bpy.data.cameras.new('c');k.lens=85;k.sensor_width=36;k.sensor_fit='VERTICAL';k.sensor_height=36;o=bpy.data.objects.new('c',k);bpy.context.collection.objects.link(o);s.camera=o;return s,o
def camara(o,az,el,dist,mira=(0,0,0)):
    m=Vector(mira);p=m+Vector((math.sin(az)*math.cos(el),-math.cos(az)*math.cos(el),math.sin(el)))*dist;o.location=p;o.rotation_euler=(m-p).to_track_quat('-Z','Y').to_euler()
