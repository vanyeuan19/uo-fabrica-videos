# reparte los episodios de pedido.txt en partes para dibujar a la vez
import os,json,math
AQ=os.path.dirname(os.path.abspath(__file__));ids=(os.environ.get('IDS') or open(AQ+'/pedido.txt').read().splitlines()[0]).split();m=[]
def D(e):return json.load(open(f'{AQ}/cap{int(e)-2000:02d}.json' if int(e)<2100 else f'{AQ}/../reeles/{e}.json'))['D']
for e in ids:
    n=round(D(e)*24);k={'2101':4,'2102':2}.get(e,6)
    m+=[{'e':e,'p':f'{i:02d}','a':n*i//k,'z':n*(i+1)//k} for i in range(k)]
print('m='+json.dumps({'include':m}));print('ids='+json.dumps(ids))
