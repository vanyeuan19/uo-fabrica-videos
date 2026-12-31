# calcula los tiempos de la 899 a partir de las voces (voces/871/NN.wav)
import json,subprocess,numpy as np
SR=44100;F=json.load(open('reparto871.json'))['personajes']['memo']['frases'];GAP={1:.55,2:.5,5:.35,7:.3,8:.42,9:.7,10:.55,11:.25}
def lee(k):
    x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f'voces/871/{k}.wav','-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True).stdout,np.float32)
    e=np.convolve(np.abs(x),np.ones(882)/882,'same');i=np.where(e>.012*max(1,e.max()/.2))[0];return x[max(0,i[0]-1300):i[-1]+3500],e[max(0,i[0]-1300):i[-1]+3500]
if __name__=='__main__':
    t=.22;G=[];CO=[];V=[]
    for i,(k,s) in enumerate(F.items()):
        x,e=lee(k);d=len(x)/SR;V.append([k,round(t,3)]);G.append([round(t+.02,2),round(t+d-.05,2),s])
        if i<11:CO.append(0 if i==0 else round(t-min(.2,GAP.get(i,.35)*.6),2))
        if i==8:
            z=e<.02*max(1,e.max()/.2);j=int(.25*SR)
            while j<len(z)-3000 and not z[j:j+1500].all():j+=200
            pum=t+min(j/SR,.9)+.02;print('pum a',j/SR)
        t+=d+GAP.get(i+1,.35)
    J={'D':round(t-.35+1.6,2),'poster':1.3,'pum':round(pum,2),'CO':CO,'V':V,'G':G,'fx':[]};json.dump(J,open('ep899.json','w'),ensure_ascii=False);print(J)
