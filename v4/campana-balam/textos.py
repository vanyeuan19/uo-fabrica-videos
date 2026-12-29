import json
PU='Publicidad: podemos recibir una comisión si compras.'
CAN='Únete gratis a nuestros canales: https://ultraofertas.mx/canales'
B='https://ultraofertas.mx/'
# id, día, media, historia, ruta, dirección escrita, etiquetas, título, cuerpo, corto, pregunta
D=[
(0,'balam1','balam1h','?balam=','ultraofertas.mx','🐆','Conoce a Balam, el jaguar de UltraOfertas','Está en la esquina de la página y te ayuda a buscar ofertas. Toca su carita y dile qué necesitas, como se lo dirías a un amigo. Es gratis y no necesitas cuenta.','Está en la esquina de la página y te ayuda a buscar ofertas. Es gratis.','¿Qué le pedirías primero?','#Ofertas #AhorroMéxico #Balam'),
(1,'f_balam_a','f_balam_ah','?balam=','ultraofertas.mx','🐆','¿Buscas algo en oferta? Pregúntale a Balam','Escríbele como hablas: «cobijas para mi suegra». También dile cuánto quieres gastar y busca con ese límite. Lo encuentras en la esquina de la página.','Escríbele como hablas y dile cuánto quieres gastar.','¿Qué andas buscando?','#Ofertas #Descuentos #Balam'),
(2,'balam3','balam3h','ofertas/','ultraofertas.mx/ofertas','🐾','¿Ruge o no? Tú votas','En cada oferta vas a ver la carita de Balam. Si está buena, dale Grrr. Si está floja, dale Miau. Es un toque y no necesitas cuenta. Así sabemos qué ofertas te gustan.','Si la oferta está buena, dale Grrr. Si está floja, dale Miau. Así sabemos cuáles te gustan.','¿Qué oferta te hizo rugir hoy?','#Ofertas #AhorroMéxico #Balam'),
(3,'balam4','balam4h','','ultraofertas.mx','💚','Que te salga primero lo que te gusta','En la portada hay una sección que se llama «Para ti». Di que sí, elige lo que te interesa y esas ofertas te salen primero. Solo funciona con tu permiso, y la apagas o borras tus gustos cuando quieras.','Di que sí en «Para ti», elige lo que te interesa y esas ofertas te salen primero. La apagas cuando quieras.','¿Qué te gustaría ver más: tecnología, hogar o moda?','#Ofertas #ComprasInteligentes #Balam'),
(4,'f_balam_b','f_balam_bh','?balam=','ultraofertas.mx','🐆','Ya no busques página por página','Pregúntale a Balam lo que necesitas. Busca entre las ofertas del sitio y también en algunas tiendas, y te enseña lo que encuentra.','Pregúntale a Balam: busca entre las ofertas del sitio y en algunas tiendas.','¿Para quién andas buscando?','#Ofertas #Descuentos #Balam'),
(5,'balam5','balam5h','gana-puntos/','ultraofertas.mx/gana-puntos','🏅','Tu rugido nos guía','Con tus votos sabemos qué ofertas te gustan y cuáles no. Si votas con tu cuenta ganas 1 punto por voto, hasta 10 al día, y los ves en «Mis rugidos». Son puntos de la comunidad, no dinero.','Con tus votos sabemos qué ofertas te gustan. Con tu cuenta ganas 1 punto por voto, hasta 10 al día. Son puntos de la comunidad, no dinero.','¿Eres de Grrr o de Miau?','#Comunidad #Ofertas #Balam'),
(6,'balam2','balam2h','?balam=','ultraofertas.mx','💬','Pregúntale como hablas','«Cobijas para mi suegra». «Un regalo para mi sobrino». Escríbeselo así a Balam y te enseña las ofertas que encuentra. Es gratis.','Escríbele a Balam «un regalo para mi sobrino» y te enseña las ofertas que encuentra. Es gratis.','Déjanos en los comentarios qué le preguntaste.','#Ofertas #IdeasDeRegalo #Balam'),
]
P={}
for n,m,st,r,dv,e,t,c,s,q,h in D:
    base=B+r;U=lambda x,md='canal':base+('&' if '?' in base else '?')+f'utm_source={x}&utm_medium={md}&utm_campaign=fun_balam'
    o={'tg':f'{e} {t}\n\n{c}\n\n👉 {U("telegram")}\n\n{CAN}\n\n{PU}',
       'fb':f'{e} {t}\n\n{c}\n\n{q}\n\n👉 {U("facebook","pagina")}\n\n{PU}\n\n{h}',
       'wa':f'{e} *{t}*\n\n{c}\n\n👉 {U("whatsapp")}\n\n{PU}',
       'ig':f'{e} {t}\n\n{c}\n\n{q} 👇\n\n✍️ {dv}\nÚnete gratis: ultraofertas.mx/canales\n\n{PU}\n\n{h} #UltraOfertas',
       'th':f'{e} {t}\n\n{s}\n\n{U("threads")}\n\nPublicidad',
       'tt':f'{t} {e} {s} {dv} Publicidad. {h}'}
    assert len(o['th'])<=495 and len(o['tg'])<=1000,(m,len(o['th']))
    P[n]=dict(o,dia=n,media=m,story=st,url=B,fun='balam')
json.dump({'hora':'18:50','dias':P},open('balam.json','w'),ensure_ascii=False,indent=1)
