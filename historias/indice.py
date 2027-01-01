# Arma historias/indice.json, que el sitio lee cada hora. Correr después de cambiar textos.py, series o portadas.
import json,os,hashlib
from textos import H
AQ=os.path.dirname(os.path.abspath(__file__)); h=lambda p:hashlib.sha256(open(p,'rb').read()).hexdigest()[:10]
TEMAS={'mexico':['Hecho en México','Cosas nuestras que sorprenden a cualquiera','México'],'naturaleza':['La naturaleza es rarísima','Animales, árboles y cielos que parecen inventados','Naturaleza'],'ideas':['Ideas que parecían tontas','Y que hoy usa todo el mundo','Inventos'],'juegos':['Jugando se inventa','El origen de tus juegos favoritos','Juegos'],'letras':['¿De dónde salió eso?','Palabras, signos y costumbres de todos los días','Curiosidades']}
# Series de video: número de video -> título del capítulo. Un capítulo aparece solo cuando ya salió en redes. Los nuevos se agregan AL FINAL de su serie.
VIDEOS={
 'llave-azul':['La llave azul','Una serie de misterio en 12 capítulos, con Luz y su abuelo','Serie',{881:'La llave',882:'El cajón cerrado',883:'La puerta azul',884:'Lo que había adentro',885:'El secreto de Chema',886:'La misma letra',887:'La niña de los listones',888:'Siguiendo a Canela',889:'La verdad',890:'Trato con la urraca',891:'La noche larga',892:'La feria'}],
 'inventos':['Inventos con historia','Lo que usas todos los días, contado desde el inicio','Inventos',{856:'El mexicano que le puso color a la tele',505:'La primera llamada de celular',503:'El microondas y el chocolate',504:'La aspiradora que jalaban caballos',506:'El código que nació en la arena',508:'El plástico que iba a ser tapiz',502:'La primera webcam vigilaba una cafetera',510:'El primer mouse era de madera',512:'Los patines sin freno',801:'El niño que dejó la escuela y nos dio el microondas',516:'La maleta que aprendió a rodar',518:'Millonaria por escribir mal',520:'Cuando te secabas con la aspiradora'}],
 'por-accidente':['Nació por accidente','Inventos y antojos que salieron de un error','Inventos',{820:'Los nachos los inventó Ignacio',819:'El pegamento que no pegaba',818:'El perro que nos dio el velcro',817:'La mentira de las papas fritas',816:'La ensalada César es mexicana',815:'La paleta de un niño de 11 años',814:'El gas que no salía: el teflón',813:'La masita que limpiaba paredes',812:'El resorte que se fue caminando',811:'El pegamento que pegaba demasiado'}],
 'risas':['Para reírte un rato','Cortitos de menos de un minuto','Humor',{851:'Este gato es demasiado especial',853:'¿Quién tuvo uno de estos?',854:'¿Casita nueva? No, gracias',855:'El perrito que lo vio todo',702:'El duelo que se quedó sin pila',857:'El inspector de platos',860:'El gato que exigía nombres',862:'La maleta sospechosa',864:'Demasiado ordenado para él',866:'El vecino del espejo'}],
 'luz':['Luz y su abuelo','Cuentos para ver en familia','Cuentos',{601:'El último regalo',852:'Luz y el colibrí',858:'La silla callada',602:'¿Y si los Reyes no la encuentran?',861:'La mochila gigante',863:'El hotel de las tazas',865:'Los guardianes de la siesta',867:'El gerente es una piedra'}],
 'cortos-anime':['Cortos de anime','Historias originales, dibujadas como película','Anime',{893:'La ballena que trae el sol'}],
 'extremos':['Lo más extremo','Los lugares que rompen récords','Récords',{501:'El lugar más frío',507:'La cueva más brutal está en México',509:'El rayo más largo del mundo',511:'El lugar más hondo del mar',513:'El lugar más silencioso',514:'La pirámide que parece un cerro',515:'El viento más rápido no es de aquí',517:'El tronco más gordo del mundo',519:'El espejo más grande se pisa',521:'El arcoíris que duró nueve horas'}],
 'maraton':['Maratón: tres en uno','Para ver sin tocar nada, dos o tres minutos','Inventos',{821:'El pegamento, el resorte y la masita',822:'El teflón, la paleta y la César',823:'Las papas, el velcro y las notitas'}]}
FECHA=json.load(open(AQ+'/fechas.json')) if os.path.exists(AQ+'/fechas.json') else {}
L=[]
for k,s,t,b,p,d,f in H:
    assert len(p)>=4 and len(f)>=2 and s in TEMAS and all(u.startswith('http') for _,u in f),k
    L.append({'k':k,'s':s,'t':t,'b':b,'p':p,'d':d,'f':[list(x) for x in f],'i':h(f'{AQ}/img/{k}.webp'),'e':FECHA.setdefault(k,os.environ.get('HOY','2026-12-28'))})
json.dump(FECHA,open(AQ+'/fechas.json','w'),indent=0)
P={x[:-4]:h(f'{AQ}/portadas/{x}') for x in sorted(os.listdir(AQ+'/portadas')) if x.endswith('.jpg')}
json.dump({'temas':TEMAS,'leer':L,'videos':VIDEOS,'portadas':P},open(AQ+'/indice.json','w'),ensure_ascii=False,indent=1); print(len(L),'historias;',sum(len(v[3]) for v in VIDEOS.values()),'videos;',os.path.getsize(AQ+'/indice.json'))
