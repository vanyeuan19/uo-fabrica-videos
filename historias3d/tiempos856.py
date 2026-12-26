# 856: junta voces/856/NN.wav en voces/856.wav, calcula los tiempos y escribe ep856.json (tiempos, letreros y efectos)
import json,os,subprocess,numpy as np
os.chdir(os.path.dirname(os.path.abspath(__file__)));SR=44100
def leer(f):
    x=np.frombuffer(subprocess.run(['ffmpeg','-loglevel','error','-i',f,'-ac','1','-ar',str(SR),'-f','f32le','-'],capture_output=True,check=True).stdout,np.float32).copy()
    e=np.sqrt(np.convolve(x**2,np.ones(441)/441,'same'));q=np.nonzero(e>.012)[0];x=x[max(0,q[0]-700):q[-1]+2200];return x*(.11/np.sqrt((x[np.abs(x)>.01]**2).mean()))
EST=[4.6,2.9,6.0,3.6,3.0,5.0,4.6,4.6,6.6,1.6,4.2,2.8]
antes=[.25,.35,.4,.35,.4,.4,.4,.75,.45,.3,.4,.6]
v=[]
for i in range(12):
    f=f'voces/856/{i+1:02d}.wav';v.append(leer(f) if os.path.exists(f) else np.zeros(int(EST[i]*SR)))
t=0;T=[]
for i,x in enumerate(v):t+=antes[i];T.append([round(t,2),round(t+len(x)/SR,2)]);t+=len(x)/SR
FIN=round(t+.9,2);c1=leer('voces/cierre/n11.wav');c2=leer('voces/cierre/n21.wav');q1=FIN+.25;q2=q1+len(c1)/SR+.15;D=round(q2+len(c2)/SR+.9,2)
m=np.zeros(int(D*SR))
for x,a in [*zip(v,[q[0] for q in T]),(c1,q1),(c2,q2)]:i=int(a*SR);x=x[:len(m)-i];m[i:i+len(x)]+=x
subprocess.run(['ffmpeg','-y','-loglevel','error','-f','f32le','-ar',str(SR),'-ac','1','-i','-','voces/856.wav'],input=m.astype(np.float32).tobytes(),check=True)
f=lambda i,k:T[i][0]+k*(T[i][1]-T[i][0])
K=json.load(open('marcas856.json')) if os.path.exists('marcas856.json') else {}
k0=K.get('k0',.68)*(T[0][1]-T[0][0]);rgb=[round(f(5,x),2) for x in K.get('rgb',[.64,.75,.87])];k6=round(f(6,K.get('k6',.62)),2);k7=K.get('k7',.42)*(T[7][1]-T[7][0]);k10=K.get('k10',.42)*(T[10][1]-T[10][0]);p2=K.get('p2',.56);p8=K.get('p8',.42);p5=K.get('p5',.58);p7=K.get('p7',.6);p3=K.get('p3',.52);p10=K.get('p10',.55)
L=lambda s,z,o=1:{'s':s,'z':z,'o':o}
cap=[]
def C(t,h,l,y=230):cap.append({'t':round(t,2),'h':round(h,2),'l':l,'y':y})
g=lambda i,a,b:(f(i,a),(b-a)*(T[i][1]-T[i][0]))
C(0,.45,[L('ESTE MUCHACHO',118),L('MEXICANO',150)]);C(T[0][0]+k0-.55,.8,[L('LE PUSO',110),L('~COLOR',210),L('A LA TELE',110)],200)
C(*g(1,0,1),[L('GUILLERMO',150),L('GONZÁLEZ CAMARENA',104)])
C(*g(2,0,p2),[L('MÉXICO, 1934',62,.8),L('A LOS 17 AÑOS',118),L('ARMÓ UNA CÁMARA',118)]);C(*g(2,p2,1),[L('CON RADIOS',140),L('DESCOMPUESTOS',128)])
C(*g(3,0,p3),[L('BUSCABA PIEZAS',118),L('EN LOS PUESTOS',118)]);C(*g(3,p3,1),[L('TEPITO',160),L('Y LA LAGUNILLA',120)])
C(*g(4,0,1),[L('PERO TODO ERA',100),L('BLANCO Y NEGRO',142)])
C(*g(5,0,p5),[L('IMAGINÓ UN DISCO',112),L('CON *TRES COLORES',112)],200);C(rgb[0]-.05,max(.6,T[5][1]-rgb[0]),[L('^ROJO',130),L('&VERDE %AZUL',130)],200)
C(T[6][0],max(.6,(k6-T[6][0])*.75),[L('LO PUSO A GIRAR…',122)]);C(k6-.05,.7,[L('¡Y APARECIÓ',116),L('EL ~COLOR!',190)],200)
C(*g(7,0,p7),[L('LO PATENTÓ',122),L('EN *1940',170)],200);C(*g(7,p7,1),[L('¡TENÍA *23 AÑOS!',150)],250)
C(*g(8,0,p8),[L('MÉXICO, *1963',150)],250);C(*g(8,p8,1),[L('EL PRIMER PROGRAMA',104),L('A ~COLOR',180)],200);C(T[9][0],T[9][1]-T[9][0],[L('FUE EN',90),L('+CANAL +5',190)],200)
C(*g(10,0,p10),[L('Y SUS INICIALES',108),L('SIGUEN AHÍ',130)],200);C(*g(10,p10,1),[L('*GONZÁLEZ',140),L('~CAMARENA',140)],200)
C(*g(11,0,1),[L('¿TE TOCÓ LA TELE',108),L('EN BLANCO Y NEGRO?',108),L('Cuéntame en los comentarios',52,.85)],200)
cort=[T[0][1]+.12]+[T[i][0]-.12 for i in (2,3,4,5,7,8,10,11)]
fx=[['whoosh',c,3000,.22] for c in cort]+[['golpe',.05,.25],['ding',T[0][0]+k0,.14],['whoosh',T[6][0]+.1,900,.35],['whoosh',k6-.3,1400,.4],['golpe',k6,.4],['ding',k6+.05,.24],['ding',k6+.6,.14],['golpe',T[7][0]+k7,.3],['ding',T[10][0]+k10,.18],['sweep',FIN-.05,.05],['ding',FIN+.1,.14]]
fx+=[['pop',T[2][0]+.3+i*.15,260+i*28,.16] for i in range(15)]+[['pluck',x,f2,.3] for x,f2 in zip(rgb,(523,659,784))]+[['pop',T[10][0]-.1+.42+.12*i,180+40*i,.3] for i in range(4)]
json.dump({'D':D,'fin':FIN,'poster':round(k6+1.3,2),'v':T,'k0':round(k0,2),'k6':k6,'k7':round(k7,2),'k10':round(k10,2),'k11':1.5,'rgb':rgb,'cap':cap,'fx':fx},open('ep856.json','w'),ensure_ascii=False)
print('D',D,'FIN',FIN,T,'k6',k6,rgb)
