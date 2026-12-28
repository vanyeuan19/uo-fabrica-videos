# 513 a 515: junta las voces por frase, calcula los tiempos y los escribe en ep<id>.js y ep<id>.json. Uso: tiempos_rec.py 513 [prueba]
import json,os,sys,re,subprocess,numpy as np
os.chdir(os.path.dirname(os.path.abspath(__file__)));SR=44100;e=sys.argv[1]
R=json.load(open('reparto513.json'))['personajes'];per={'513':'chema','514':'narradora','515':'luz'}[e];F=R[per]['frases'];ks=sorted(F)
def leer(f):
    x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
    a=np.sqrt(np.convolve(x**2,np.ones(441)/441,'same'));q=np.nonzero(a>.012)[0];x=x[max(0,q[0]-700):q[-1]+2200];return x*(.11/np.sqrt((x[np.abs(x)>.01]**2).mean()))
C=json.load(open('fx_rec.json'))[e];ant=C.get('antes',{})
v=[leer(f'voces/513/{k}.wav') if os.path.exists(f'voces/513/{k}.wav') else np.zeros(int(len(F[k])*.062*SR)) for k in ks]
t=0;G=[]
for i,(k,x) in enumerate(zip(ks,v)):t+=ant.get(str(i),.22 if i==0 else .34);G.append([round(t,2),round(t+len(x)/SR,2),F[k]]);t+=len(x)/SR
FIN=round(t+.45,2);p=per[0];c1=leer(f"voces/cierre/{p}{C['cierre']}.wav");c2=leer(f'voces/cierre/{p}21.wav');q1=FIN+.2;q2=q1+len(c1)/SR+.18;D=round(q2+len(c2)/SR+1.1,2)
m=np.zeros(int(D*SR))
for x,a in [*zip(v,[g[0] for g in G]),(c1,q1),(c2,q2)]:i=int(a*SR);x=x[:len(m)-i];m[i:i+len(x)]+=x
subprocess.run(['ffmpeg','-y','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','1','-i','-',f'voces/{e}.wav'],input=m.astype(np.float32).tobytes(),check=True)
s=open(f'ep{e}.js').read();s=re.sub(r'/\*G\*/.*?/\*G\*/',lambda _:'/*G*/'+json.dumps(G,ensure_ascii=False)+'/*G*/',s,flags=re.S);s=re.sub(r'/\*F\*/.*?/\*F\*/',f'/*F*/{FIN}/*F*/',s);
tm=lambda q:round((FIN if q=='F' else G[int(q)][0])+0,2)
cor=[0]+[round(G[i][0]-.14,2) for i in C['cortes']]+[FIN];s=re.sub(r'/\*C\*/.*?/\*C\*/',f'/*C*/{json.dumps(cor)}/*C*/',s);open(f'ep{e}.js','w').write(s)
fx=[[n,round(tm(i)+d,2),*((round(tm(q[0])+.2,2),*q[1:]) if n in('motor','aspira') else q)] for n,i,d,*q in C['fx']]+[['whoosh',c,3000,.22] for c in cor[1:]]+[['ding',FIN+.1,.15]]
json.dump({'D':D,'fx':fx,'poster':round(tm(C['poster'][0])+C['poster'][1],2)},open(f'ep{e}.json','w'));print(e,'D',D,'FIN',FIN,cor);[print(i,*g) for i,g in enumerate(G)]
