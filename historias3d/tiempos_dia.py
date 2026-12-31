# 516 en adelante: como tiempos_rec.py, pero la misma voz dice también el cierre (las dos últimas frases del reparto). Uso: tiempos_dia.py 516 reparto516 rodri
import json,os,sys,re,subprocess,numpy as np
os.chdir(os.path.dirname(os.path.abspath(__file__)));SR=44100;e,rep,per=sys.argv[1:4]
J=json.load(open(rep+'.json'));F=J['personajes'][per]['frases'];C=json.load(open('fx_dia.json'))[e];ks=[k for k in sorted(F) if k not in C.get('sin',[])];ant=C.get('antes',{});V=f"voces/{J['id']}/";F.update(C.get('texto',{}))  # «recorta»: {frase:[desde,hasta]} en segundos del archivo; «texto»: lo que queda escrito
def leer(f,txt):
    if not os.path.exists(f):print('SIN VOZ',f);return np.zeros(int(len(txt)*.066*SR))
    rc=C.get('recorta',{}).get(os.path.basename(f)[:-4]);x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error',*(['-ss',str(rc[0]),'-to',str(rc[1])] if rc else []),'-i',f,'-af',f"atempo={C.get('tempo',1)}",'-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
    a=np.sqrt(np.convolve(x**2,np.ones(441)/441,'same'));q=np.nonzero(a>.012)[0];x=x[max(0,q[0]-700):q[-1]+2200];return x*(.11/np.sqrt((x[np.abs(x)>.01]**2).mean()))
v=[leer(V+k+'.wav',F[k]) for k in ks];t=0;G=[]
for i,(k,x) in enumerate(zip(ks[:-2],v)):t+=ant.get(str(i),.18 if i==0 else .28);G.append([round(t,2),round(t+len(x)/SR,2),F[k]]);t+=len(x)/SR
FIN=round(t+.4,2);q1=FIN+.2;q2=q1+len(v[-2])/SR+.18;D=round(q2+len(v[-1])/SR+1.1,2);m=np.zeros(int(D*SR))
for x,a in [*zip(v,[g[0] for g in G]),(v[-2],q1),(v[-1],q2)]:i=int(a*SR);x=x[:len(m)-i];m[i:i+len(x)]+=x
if all(os.path.exists(V+k+'.wav') for k in ks):subprocess.run(['ffmpeg','-y','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','1','-i','-',f'voces/{e}.wav'],input=m.astype(np.float32).tobytes(),check=True)
s=open(f'ep{e}.js').read();s=re.sub(r'/\*G\*/.*?/\*G\*/',lambda _:'/*G*/'+json.dumps(G,ensure_ascii=False)+'/*G*/',s,flags=re.S);s=re.sub(r'/\*F\*/.*?/\*F\*/',f'/*F*/{FIN}/*F*/',s)
tm=lambda q:round(FIN if q=='F' else G[int(q)][0],2);cor=[0]+[round(G[i][0]-.12,2) for i in C['cortes']]+[FIN];s=re.sub(r'/\*C\*/.*?/\*C\*/',f'/*C*/{json.dumps(cor)}/*C*/',s);open(f'ep{e}.js','w').write(s)
fx=[[n,round(max(0,tm(i)+d),2),*((round(tm(q[0])+.2,2),*q[1:]) if n in('motor','aspira','cascos') else q)] for n,i,d,*q in C['fx']]+[['whoosh',c,3000,.22] for c in cor[1:]]+[['ding',FIN+.1,.15]]
json.dump({'D':D,'fx':fx,'poster':round(tm(C['poster'][0])+C['poster'][1],2)},open(f'ep{e}.json','w'));print(e,'D',D,'FIN',FIN,cor);[print(i,*g) for i,g in enumerate(G)]
