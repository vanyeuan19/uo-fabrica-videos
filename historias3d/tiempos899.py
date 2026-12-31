# calcula los tiempos de la 899 a partir de las voces (voces/871/NN.wav)
import json,subprocess,numpy as np
SR=44100;F=json.load(open('reparto871.json'))['personajes']['memo']['frases'];GAP={1:.55,2:.5,5:.35,7:.3,8:.42,9:.7,10:.55,11:.25}
TR={'01':[(0,1.47,'¿Alguna vez te has caído...'),(2.1,3.0,'desde el espacio?'),(3.54,4.0,'¡Yo sí!')],'02':[(.08,1.74,'Llevaba dos días sin dormir.'),(2.24,3.11,'Salí a la calle,'),(3.46,4.39,'me dio el aire...'),(4.62,6.4,'¡y me quedé dormido, parado!')],
'03':[(0,.71,'Abro los ojos...'),(1.37,3.2,'¡y estoy flotando entre las estrellas!')],'04':[(0,1.87,'De pronto, doy media vuelta...'),(2.17,3.3,'¡y me voy en picada!')],'05':[(0,1.47,'¡Me pasaba todo por un lado!'),(1.82,3.8,'¡Planetas, cometas, estrellas!')],
'06':[(0,2.05,'Y allá al fondo, un puntito azul...'),(2.66,3.47,'como una canica.'),(4.06,4.8,'¡Era la Tierra!')],'07':[(0,1.17,'Atravieso las nubes,'),(1.53,2.59,'veo los techos...'),(3.18,4.1,'¡veo mi calle!')],'08':[(0,.79,'Y ahí abajo,'),(.95,3.29,'un señor a punto de azotar contra el piso.'),(3.74,4.25,'¡Era yo!')],
'09':[(0,.58,'¡Y pum!'),(.99,2.25,'Que me meto en mí mismo...'),(2.77,3.93,'y despierto sentado,'),(4.29,5.2,'con el corazón a mil.')],'10':[(0,.6,'Te lo juro.'),(1.03,1.89,'Desde ese día...'),(2.16,3.75,'¡duermo mis ocho horas!')],'11':[(0,1.21,'Somos UltraOfertas:'),(1.64,3.89,'buscamos ofertas y te avisamos gratis.'),(4.37,5.45,'¡Tú duerme tranquilo!')],'12':[(0,1.7,'¡Únete gratis a nuestros canales!')]}
MA={'dormido':('02',4.55),'picada':('04',2.2),'planetas':('05',1.8),'tierra':('06',4.05),'techos':('07',1.5),'calle':('07',3.15),'yo':('08',3.72),'corazon':('09',2.75),'ocho':('10',2.15)}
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
    J={'D':round(t-.35+1.6,2),'poster':1.3,'pum':round(pum,2),'CO':CO,'V':V,'S':[[round(dict(V)[k]+x,2),round(dict(V)[k]+y,2),q] for k in F for x,y,q in TR[k]],'M':{n:round(dict(V)[k]+x,2) for n,(k,x) in MA.items()},'G':G,'fx':[]};json.dump(J,open('ep899.json','w'),ensure_ascii=False);print(J)
