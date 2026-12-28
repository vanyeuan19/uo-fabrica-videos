# tiempos de los reeles 2101 (pedestal) y 2102 (cartel) → reeles/2101.json, reeles/2102.json
import json,wave,os
AQ=os.path.dirname(os.path.abspath(__file__));V=AQ+'/../voces/'
import sys;sys.path.insert(0,AQ+'/../serie')
from guion import EXTRA
def d(f,x):
    try:w=wave.open(V+f);return w.getnframes()/w.getframerate()
    except Exception:return .5+len(x)*.062
P=[('p1',.7,.7),('p2',0,.5),('p3',0,.6),('p4',0,.5),('p5',0,.5)];K=['k1','k2','k3','k4','k5','k6','k7']
def cierra(v,cs):
    b=v[-1][1]+.55;c=[]
    for q in cs:k=d(f'cierre/{q}.wav','x'*45);c.append([q,round(b,2),round(b+k,2)]);b+=k+.25
    return c,round(b+.8,1)
v=[];a=P[0][1]
for q,_,e in P:k=d(f'2000/{q}.wav',EXTRA[q][0]);v.append([round(a,2),round(a+k,2),EXTRA[q][0],q]);a+=k+e
c,D=cierra(v,['n12','n21']);json.dump({'v':v,'cierre':c,'D':D},open(AQ+'/2101.json','w'),ensure_ascii=False);print(v,c,D)
# cartel: cada voz entra con un cartel nuevo; los carteles caen en una rejilla de 2 segundos
v=[];a=0;corte=[0]
for q in K:
    k=d(f'2000/{q}.wav',EXTRA[q][0]);v.append([round(a+.22,2),round(a+.22+k,2),EXTRA[q][0],q]);n=max(1,-(-(k+.3)//2));a+=2*n;corte.append(a)
c,D=cierra([[0,corte[-1]-.45]],['n13','n21']);json.dump({'v':v,'cierre':c,'D':D,'corte':corte},open(AQ+'/2102.json','w'),ensure_ascii=False);print(v,corte,c,D)
