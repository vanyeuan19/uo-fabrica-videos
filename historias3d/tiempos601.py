# arma la línea de tiempo del corto 601: usa la duración real de voces/601/<nn>.wav si existe; si no, una estimada
import json,os,wave
V={'01':('narradora','Noche del cinco de enero. A los Reyes les quedaba un solo regalo… y la estrella se estaba apagando.',9.5),'02':('gaspar','¿Y si le cambiamos las pilas?',2.0),'03':('melchor','Es una estrella, Gaspar.',2.2),'04':('baltasar','Está vacía.',1.2),'05':('melchor','«Queridos Reyes: este año no quiero juguetes. Lo único que quiero es…»',6.2),'06':('gaspar','¡Ya casi la tenía!',1.6),'07':('melchor','Tenías un tamal.',1.6),'08':('narradora','En la ciudad había tantas luces, que nadie se acordó de mirar la suya.',5.6),'09':('baltasar','Ya sé para qué era la caja.',2.3),'10':('chema','¿Ustedes saben cómo llegar a San Miguelito? Con esta neblina no veo nada. Llevo tres años prometiéndole a mi nieta que voy.',8.6),'11':('melchor','«Lo único que quiero es… que mi abuelo encuentre el camino.»',5.2),'12':('chema','¡Agárrense, naranjas!',1.8),'13':('luz','¡Abuelo!',1.1),'14':('narradora','El último regalo no cabía en una caja.',3.4),'15':('narradora','Y tú, ¿a quién vas a visitar este año?',3.4)}
E=[('des',[('01',1.2),('02',.7),('03',.5)],.9),('caja',[('04',2.3)],1.5),('sel',[('05',1.3)],.3),('viento',[('06',4.6),('07',.5)],1.3),('ciu',[('08',1.2)],.9),('caida',[('09',6.4)],1.6),('car',[('10',1.6)],.6),('junta',[('11',2.6)],2.2),('abre',[],5.0),('luz',[('12',3.2)],4.0),('ventana',[],5.2),('abrazo',[('13',.9),('14',3.2)],1.6),('cielo',[('15',1.6)],4.6)]
t=0;L=[];S=[]
for n,ls,fin in E:
    a=t
    for k,antes in ls:
        q,x,d=V[k];f=f'voces/601/{k}.wav'
        if os.path.exists(f):
            w=wave.open(f);d=round(w.getnframes()/w.getframerate(),2)
        t+=antes;L.append([k,q,x,round(t,2),round(d,2)]);t+=d
    t+=fin;S.append([n,round(a,2),round(t,2)])
json.dump({'D':round(t,2),'poster':S[4][1]+3,'lineas':L,'esc':S,'fx':[]},open('ep601.json','w'),ensure_ascii=False,indent=1);print(round(t,2),S)
