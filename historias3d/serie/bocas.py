# Curva de la boca (24 por segundo) sacada de cada voz: python3 serie/bocas.py → serie/bocaNN.json
import json,wave,os,numpy as np
AQ=os.path.dirname(os.path.abspath(__file__))
for n in range(1,13):
    J=json.load(open(f'{AQ}/cap{n:02d}.json'));o=[]
    for k in range(1,len(J['v'])+1):
        w=wave.open(f'{AQ}/../voces/2000/{n:02d}{k:02d}.wav');x=np.frombuffer(w.readframes(w.getnframes()),np.int16).astype(float);sr=w.getframerate();h=sr/24;N=int(len(x)/h)+1
        e=np.array([np.sqrt((x[int(i*h):int((i+1)*h)]**2).mean()) if int(i*h)<len(x) else 0 for i in range(N)]);e=np.clip(e/(np.percentile(e,92)+1),0,1)**.7;o.append([round(float(q),2) for q in e])
    json.dump(o,open(f'{AQ}/boca{n:02d}.json','w'))
print('bocas listas')
