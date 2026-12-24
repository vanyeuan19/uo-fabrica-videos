# reparte cada episodio en 8 partes para armarlas a la vez
import os,json,re
s=os.environ.get('IDS') or open('pedido.txt').read();ids=[i for i in s.split() if re.fullmatch(r'\d{3}',i)][:4];m=[]
for e in ids:
    n=round(json.load(open(f'ep{e}.json'))['D']*30);m+=[{'e':e,'p':f'{j:02d}','a':n*j//8,'z':n*(j+1)//8} for j in range(8)]
print('m='+json.dumps({'include':m}));print('ids='+json.dumps(ids))
