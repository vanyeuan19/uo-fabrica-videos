# recorta la foto de catálogo (fondo blanco) y la deja nítida: recorta.py foto.jpg salida.png [x0,y0,x1,y1 a borrar]
import sys
from PIL import Image,ImageFilter,ImageDraw
import numpy as np
from scipy import ndimage as nd
a=Image.open(sys.argv[1]).convert('RGB')
if len(sys.argv)>3:ImageDraw.Draw(a).rectangle(tuple(map(int,sys.argv[3].split(','))),fill=(255,255,255))
a=a.resize((1500,1500),Image.LANCZOS);x=np.asarray(a).astype(float);w=nd.gaussian_filter(x.min(2),1.5)>232
l,n=nd.label(w);b=set(np.unique(np.r_[l[0],l[-1],l[:,0],l[:,-1]]))-{0};s=nd.sum(w,l,range(1,n+1));b|={i+1 for i,q in enumerate(s) if q>30000}
fg=~np.isin(l,list(b));l,n=nd.label(fg);s=nd.sum(fg,l,range(1,n+1));fg=l==(1+int(np.argmax(s)));fg=nd.gaussian_filter(nd.binary_erosion(fg,iterations=4).astype(float),3.2)>.5
al=nd.gaussian_filter(fg.astype(float),1.2);im=Image.fromarray(np.dstack([x,al*255]).clip(0,255).astype(np.uint8)).filter(ImageFilter.UnsharpMask(2.4,80,2));y,z=np.where(al>.5);im.crop((z.min()-6,max(0,y.min()-6),z.max()+6,y.max()+6)).save(sys.argv[2])
