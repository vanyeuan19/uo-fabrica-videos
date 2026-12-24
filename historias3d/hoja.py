import sys,subprocess
from PIL import Image
e,*t=sys.argv[1:];t=[float(x) for x in t]
print(subprocess.run(['python3','cap.py',e,'still',*map(str,t)],capture_output=True,text=True).stdout[-900:])
n=min(5,len(t)) if len(t)>8 else 4;f=-(-len(t)//n);w=Image.new('RGB',(n*400,f*714))
for i,x in enumerate(t):w.paste(Image.open(f'fotos/{e}-{x}.jpg').resize((398,708)),(i%n*400,i//n*714))
w.save('fotos/h.jpg',quality=86)
