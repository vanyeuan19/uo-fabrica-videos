# hoja.sh carpeta escala muestras cuadros...
D=$1;E=$2;M=$3;shift 3;rm -rf $D;for f in $*;do timeout 900 python3 escena510.py $D $f $((f+1)) 1 $E $M 2>&1 | grep -E "CUADRO|Error|line";done
python3 -c "
from PIL import Image;import glob,sys
a=[Image.open(f) for f in sorted(glob.glob('$D/*.png'))];w,h=a[0].size;n=4;o=Image.new('RGB',(w*n,h*-(-len(a)//n)))
for i,x in enumerate(a):o.paste(x,(i%n*w,i//n*h))
o.save('$D.jpg',quality=92)"
