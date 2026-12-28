# Junta las voces de un capítulo y saca sus tiempos: python3 serie/tiempos.py <n>  → serie/cap<nn>.json (sin voces usa tiempos estimados)
import sys,json,os,wave
AQ=os.path.dirname(os.path.abspath(__file__));sys.path.insert(0,AQ)
from guion import CAPS,QUIEN
from pausas import PAUSA
n=int(sys.argv[1]);t,L=CAPS[n-1];V=os.path.join(AQ,'..','voces')
def dur(f,x):
    try:
        w=wave.open(f);return w.getnframes()/w.getframerate()
    except Exception:return .5+len(x)*.062
P=PAUSA.get(n,{});a=P.get(0,.55);v=[]
for k,(q,x,_) in enumerate(L,1):
    f=f'{V}/2000/{n:02d}{k:02d}.wav';d=dur(f,x);v.append([round(a,2),round(a+d,2),x,q]);a+=d+P.get(k,.3)
fin=v[-1][1]+P.get('fin',1.7);z=['l','c','n'][n%3];A={'l':['l11','l21'],'c':['c12','c21'],'n':['n13','n21']}[z];c=[];b=fin+.7
for q in A:
    d=dur(f'{V}/cierre/{q}.wav','x'*45);c.append([q,round(b,2),round(b+d,2)]);b+=d+.25
json.dump({'n':n,'titulo':t,'sig':CAPS[n][0] if n<12 else '','v':v,'fin':round(fin,2),'cierre':c,'D':round(b+.9,1),'t2':P.get('sub',{})},open(f'{AQ}/cap{n:02d}.json','w'),ensure_ascii=False)
print(n,t,'fin',round(fin,1),'D',round(b+.9,1))
