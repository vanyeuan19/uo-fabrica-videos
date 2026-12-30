"""Dibuja los cuadros 3D del video. Uso: python3 cuadros.py <primero> <ultimo> <carpeta> [salto] [escala%] — 30 cuadros por segundo, fondo transparente."""
import sys,os,math,time;A=os.path.dirname(os.path.abspath(__file__));sys.path.insert(0,A)
from audifono import *
T=dict(sale=2.45,col=5.95,c1=6.9,c2=7.85,dat=8.9,zoom=10.9,pre=13.1,fin=16.3);F=30
COL=[('#BDA692','#FFFFFF'),('#D3D4D5','#85888B'),('#38393B','#8A8C90')]
def su(u):u=min(1,max(0,u));return u*u*u*(u*(6*u-15)+10)
def tramo(t,L):
    """L=[(t0,dur,valores…)]: parte de lo anterior y llega con suavidad"""
    v=list(L[0][2:])
    for (a,d,*w) in L[1:]:k=su((t-a)/d);v=[x+(y-x)*k for x,y in zip(v,w)]
    return v
LADO=122
def pose(t):
    gir=tramo(t,[(0,1,0),(T['sale']+.05,3.2,LADO-360),(T['c1']-.42,.84,LADO-720),(T['c2']-.42,.84,LADO-1080),(T['dat']-.35,.9,-1440),(T['zoom']-.1,1.1,-1440+62),(T['pre']-.15,1.0,-1440+360)])[0]
    vai=(1-su((t-T['zoom']+.3)/.4)*(1-su((t-T['pre']-.5)/.6)))*su((t-T['sale'])/1);gir+=vai*7*math.sin(t*1.25)
    inc=tramo(t,[(0,1,0),(T['zoom']-.1,1.15,-64),(T['pre']-.15,1.0,0)])[0]+vai*2.2*math.sin(t*1.7+1)
    x,y,D,m=tramo(t,[(0,1,384,905,196,0),(T['sale'],.8,540,960,50,0),(T['col']-.2,.6,540,985,54,0),(T['dat']-.3,.7,540,1010,59,0),(T['zoom']-.1,1.2,540,800,15,1),(T['pre']-.15,1.05,540,755,92,0)])
    y+=vai*10*math.sin(t*2.1)-150*math.sin(math.pi*min(1,max(0,(t-T['sale'])/.8)))
    return gir,inc,x,y,D,m
def color(t):return 0 if t<T['c1'] else 1 if t<T['c2'] else 2 if t<T['dat']+.08 else 0
def prepara(W=1080,H=1920,spp=20):
    bpy.context.preferences.edit.keyframe_new_interpolation_type='LINEAR';e,M=modelo(COL[0][0],'/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf');s,c=estudio(W,H,spp);c.data.lens=60;s.render.fps=F;s.render.use_motion_blur=True;s.render.motion_blur_shutter=.45;e.rotation_mode='ZYX'
    n=Vector((.84,0,-.5426)).normalized();up=Vector((.5426,0,.84)).normalized();yy=n.cross(up);a=math.radians(-105);P=Vector((2.62,0,-3.78))+n*1.6+(yy*math.cos(a)+up*math.sin(a))*3.08
    return s,c,e,M,P
def llaves(s,c,e,P,i0,i1):
    for i in range(i0-1,i1+2):
        g,k,x,y,D,m=pose(i/F);e.rotation_euler=(math.radians(k),0,math.radians(g));R=Matrix.Rotation(math.radians(k),3,'X')@Matrix.Rotation(math.radians(g),3,'Z');camara(c,0,math.radians(7*(1-m)),D,(R@P)*m);c.data.shift_x=-(x-540)/1920;c.data.shift_y=(y-960)/1920
        e.keyframe_insert('rotation_euler',frame=i);c.keyframe_insert('location',frame=i);c.keyframe_insert('rotation_euler',frame=i);c.data.keyframe_insert('shift_x',frame=i);c.data.keyframe_insert('shift_y',frame=i)
if __name__=='__main__':
    a,b=int(sys.argv[1]),int(sys.argv[2]);o=sys.argv[3];sal=int(sys.argv[4]) if len(sys.argv)>4 else 1;os.makedirs(o,exist_ok=True);s,c,e,M,P=prepara();s.render.resolution_percentage=int(sys.argv[5]) if len(sys.argv)>5 else 100;llaves(s,c,e,P,a,b);u=None
    for i in range(a,b+1,sal):
        k=color(i/F)
        if k!=u:pinta(M,*COL[k]);u=k
        t0=time.time();s.frame_set(i);s.render.filepath=f'{o}/f{i:04d}.png';bpy.ops.render.render(write_still=True);print('CUADRO',i,round(time.time()-t0,1),flush=True)
