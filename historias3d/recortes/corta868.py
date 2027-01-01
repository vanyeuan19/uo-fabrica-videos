"""Recorta a mano el arenero (32461) y la báscula (31866, sin las manzanas de la foto). Deja los png junto a este archivo."""
import cv2,numpy as np
import os;R=os.path.dirname(os.path.abspath(__file__))+'/../../'
def corta(i,pol,k,out,extra=None):
    h,w=i.shape[:2];i=cv2.resize(i,None,fx=k,fy=k,interpolation=cv2.INTER_CUBIC);m=np.zeros((int(h*k*4)//4*4,int(w*k)),np.uint8)[:i.shape[0]]
    m=np.zeros(i.shape[:2],np.uint8);cv2.fillPoly(m,[np.round(np.array(pol)*k*16).astype(np.int32)],255,cv2.LINE_AA,4);m=cv2.GaussianBlur(m,(0,0),1.1)
    x,y,a,b=cv2.boundingRect((m>8).astype(np.uint8));cv2.imwrite(out,np.dstack([i,m])[y:y+b,x:x+a]);print(out,a,b,x,y)
# arenero: sin pala que sobresale? se incluye la pala completa
a=cv2.imread(R+'cine/ref/arenero-32461.jpg')
P=[(67,575),(72,562),(88,557),(93,490),(101,452),(112,438),(135,430),(300,397),(430,366),(450,364),(470,368),(588,428),(592,345),(590,322),(598,313),(614,312),(625,321),(627,435),(640,436),(650,444),(648,458),(765,523),(777,532),(790,560),(826,658),(850,666),(862,682),(861,698),(848,712),(839,722),(834,800),(828,838),(800,862),(470,957),(440,959),(410,948),(140,748),(112,712),(97,650),(92,612),(76,598)]
corta(a,P,1.3,R+'historias3d/recortes/arenero-32461.png')
b=cv2.imread(R+'cine/ref/bascula-31866.jpg')
# quitar las manzanas de la charola: degradado liso a partir de los grises de la propia foto
pl=[(33,97),(296,32),(302,30),(312,31),(322,36),(434,122),(439,129),(150,220),(141,218),(31,108)]
m=np.zeros(b.shape[:2],np.uint8);cv2.fillPoly(m,[np.array(pl)],255)
Y,X=np.mgrid[0:b.shape[0],0:b.shape[1]].astype(np.float32)
hsv=cv2.cvtColor(b,cv2.COLOR_BGR2HSV);man=((hsv[...,1]>22)).astype(np.uint8);man[:,:115]=0;man[:,350:]=0;cv2.rectangle(man,(120,12),(345,182),1,-1)
ok=(m>0)&(cv2.erode(m,np.ones((9,9)))>0)&(man==0)
A=np.stack([X[ok],Y[ok],np.ones(ok.sum()),X[ok]*Y[ok]],1)
fill=np.zeros_like(b,np.float32)
for c in range(3):
    q=np.linalg.lstsq(A,b[...,c][ok].astype(np.float32),rcond=None)[0];fill[...,c]=q[0]*X+q[1]*Y+q[2]+q[3]*X*Y
fill+=np.random.default_rng(3).normal(0,.8,b.shape[:2])[...,None]
m2=cv2.dilate(m,np.ones((9,9),np.uint8));z=((man>0)&(m2>0)).astype(np.uint8)*255;z=cv2.GaussianBlur(z,(0,0),2.)[...,None]/255.
out=np.clip(b*(1-z)+fill*z,0,255).astype(np.uint8)
B=[(29,102),(34,98),(46,95.5),(296,32.5),(303,30),(313,31),(322,36),(433,121),(439,128),(439,146),(434,150),(440,158),(470,210),(475,226),(476,248),(470,256),(440,268),(205,347),(185,348),(170,342),(154,328),(140,302),(125,277),(55,200),(44,201),(36,193),(27,184),(26,126),(32,121),(28,115)]
corta(out,B,2.0,R+'historias3d/recortes/bascula-31866.png')
for f,o in(('arenero-32461','ar'),('bascula-31866','ba')):
    i=cv2.imread(R+f'historias3d/recortes/{f}.png',-1);c=np.full(i.shape[:2]+(3,),(60,200,90),np.float32);al=i[...,3:]/255.;cv2.imwrite(f'/tmp/w/{o}.jpg',c*(1-al)+i[...,:3]*al)
