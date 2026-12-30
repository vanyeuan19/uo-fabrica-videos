import glob,re,cv2,numpy as np
fs=sorted(glob.glob('/tmp/claude-chrome-screenshots-*/*'),key=lambda f:int(re.findall(r'-(\d+)\.jpg',f)[0]))
fs={int(re.findall(r'-(\d+)\.jpg',f)[0]):f for f in fs}
P={'beige-lado':(2,3),'blanco-frente':(4,5),'blanco-lado':(6,7),'negro-frente':(8,9),'negro-lado':(10,11)}
def recorta(i,sal,k=2):
    T=244 if 'blanco' in sal else 226
    g=i.min(2);n,l,st,_=cv2.connectedComponentsWithStats((g>=T).astype(np.uint8),connectivity=4)
    bg=np.isin(l,[q for q in range(1,n) if st[q,4]>2500]);m=(~bg).astype(np.uint8)*255;m=cv2.morphologyEx(m,cv2.MORPH_OPEN,cv2.getStructuringElement(cv2.MORPH_ELLIPSE,(7,7)))
    n,l,st,_=cv2.connectedComponentsWithStats(m);m=np.where(l==1+st[1:,4].argmax(),255,0).astype(np.uint8)
    x,y,w,h=cv2.boundingRect(m);print(sal,x,y,w,h);p=6;y0,y1,x0,x1=y-p,y+h+p,x-p,x+w+p;i=i[y0:y1,x0:x1];m=m[y0:y1,x0:x1]
    # orilla: color de adentro para que no quede filo blanco
    inn=cv2.erode(m,np.ones((3,3),np.uint8));f=cv2.inpaint(i,((inn==0)&(cv2.dilate(m,np.ones((7,7),np.uint8))>0)).astype(np.uint8),3,cv2.INPAINT_TELEA)
    z=(i.shape[1]*k,i.shape[0]*k);f=cv2.resize(f,z,interpolation=cv2.INTER_LANCZOS4);a=cv2.GaussianBlur(cv2.resize(m,z,interpolation=cv2.INTER_CUBIC),(0,0),1.8).astype(np.float32);a=np.clip((a-120)*3,0,255)
    cv2.imwrite(f'v4/producto/img/{sal}.png',np.dstack([f,a.astype(np.uint8)]))
for n,(a,b) in P.items():
    A=cv2.imread(fs[a]);B=cv2.imread(fs[b]);o=np.full((1000,1000,3),255,np.uint8);o[:760]=A[:760,200:1200];o[378:420]=B[138:180,200:1200];o[760:]=B[520:760,200:1200];recorta(o,'sony-'+n)
s=cv2.imread('v4/revelado/img/sony.png',-1).astype(float);q=s[...,3:]/255;s=cv2.copyMakeBorder((s[...,:3]*q+255*(1-q)).astype(np.uint8),40,40,40,40,0,value=(255,255,255));recorta(s,'sony-beige-frente')
t=[]
for c in('beige','blanco','negro'):
    for v in('frente','lado'):
        i=cv2.imread(f'v4/producto/img/sony-{c}-{v}.png',-1).astype(float);print(i.shape);a=i[...,3:]/255;o=(i[...,:3]*a+np.array([210,190,90])*(1-a)).astype(np.uint8);k=600/i.shape[0];o=cv2.resize(o,None,fx=k,fy=k,interpolation=cv2.INTER_AREA);t.append(cv2.copyMakeBorder(o,0,0,0,640-o.shape[1],0,value=(90,190,210)))
cv2.imwrite('/tmp/im/rec.jpg',np.vstack([np.hstack(t[:3]),np.hstack(t[3:])]))
