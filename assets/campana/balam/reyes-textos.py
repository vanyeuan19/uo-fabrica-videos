import json
U='https://ultraofertas.mx/reyes-magos/?utm_source=%s&utm_medium=%s&utm_campaign=fun_reyes'
PB='Publicidad: podemos recibir una comisión si compras.'
H='#DíaDeReyes #ReyesMagos #Juguetes #UltraOfertas'
P=[
('2027-01-01','11:45','👑 ¿Ya tienes los regalos de Reyes?','Juntamos juguetes, bicis y juegos con existencia en varias tiendas de México. Elige la edad y tu presupuesto, y mira el último precio que vimos.','¿Qué te pidieron este año?','Juguetes, bicis y juegos por edad y presupuesto, con el último precio que vimos en cada tienda.'),
('2027-01-01','20:00','✉️ ¿Ya hicieron la carta a los Reyes?','Siéntense a escribirla y luego busca aquí lo que pidieron. Puedes ver ideas de 0 a 2 años, de 3 a 5, de 6 a 8, de 9 a 12 y para adolescentes.','¿Qué viene en la carta de tus hijos?','Busca aquí lo que pidieron: hay ideas para cada edad, de bebés a adolescentes.'),
('2027-01-03','12:00','🚲 Es el último fin de semana antes de Reyes','Si toca bici, mide a quien la va a usar: la estatura importa más que la edad. En la página hay bicis por rodada, triciclos, juguetes y juegos de mesa.','¿Bici, muñeca o juego de mesa?','Si toca bici, fíjate en la estatura, no solo en la edad. Hay bicis por rodada, juguetes y juegos de mesa.'),
('2027-01-03','20:00','🐷 ¿Cómo hacer que alcance para Reyes?','Decide primero cuánto vas a gastar por persona. Luego elige ese presupuesto en la página y verás solo lo que cabe en él, con el último precio que vimos.','¿Tú fijas un presupuesto o compras lo que pidan?','Decide cuánto gastar por persona, elige ese presupuesto y verás solo lo que cabe en él.'),
('2027-01-04','12:00','🚚 Últimos días antes de Reyes: revisa la fecha de entrega','Pon tu código postal en la tienda y mira qué día llega antes de pagar. Si no dice que llega a tiempo, busca otra opción o pregunta si puedes recogerlo.','¿Ya compraste o vas a última hora?','Pon tu código postal en la tienda y mira qué día llega antes de pagar. Si no llega a tiempo, busca otra opción.'),
('2027-01-04','20:10','🧩 Antes de comprar ese juguete, mira para qué edad es','La edad viene en la caja y en la página de la tienda. Para menores de 3 años, nada con piezas pequeñas, imanes o pilas de botón sueltas. Aquí tienes ideas agrupadas por edad.','¿Para qué edad estás buscando?','La edad viene en la caja. Para menores de 3 años, nada con piezas pequeñas ni imanes sueltos. Mira ideas por edad.'),
('2027-01-05','12:00','🏬 Última llamada para Reyes: recógelo en sucursal','Si todavía te falta un regalo, busca uno que puedas recoger hoy. Confirma en la tienda que esa sucursal lo tenga y a qué hora cierra antes de salir.','¿Qué te falta por conseguir?','Si te falta un regalo, busca uno que puedas recoger hoy. Confirma que la sucursal lo tenga y a qué hora cierra.'),
('2027-01-05','20:00','⭐ Mañana es Día de Reyes. ¿Te falta algo?','Revisa qué tiendas cerca de ti siguen abiertas y si puedes recoger hoy. Compra con envío solo si la tienda te confirma la entrega. Y guarda el ticket, por si hay que cambiarlo.','¿Ya pusieron el zapato?','Revisa qué tiendas cerca de ti siguen abiertas y si puedes recoger hoy. Guarda el ticket por si hay que cambiarlo.')]
o={}
for i,(d,h,t,c,q,th) in enumerate(P,1):
    e,tt=t.split(' ',1)
    o['reyes_%d'%i]={'id':7900+i,'ini':d,'hora':h,'dias':{'0':dict(dia=0,media='reyes%d'%i,story='reyes%dh'%i,url='https://ultraofertas.mx/reyes-magos/',camp='reyes',
     tg=f'{t}\n\n{c}\n\n👉 '+U%('telegram','canal')+f'\n\nÚnete gratis a nuestros canales: https://ultraofertas.mx/canales\n\n{PB}',
     wa=f'{e} *{tt}*\n\n{c}\n\n👉 '+U%('whatsapp','canal')+f'\n\n{PB}',
     fb=f'{t}\n\n{c}\n\n{q}\n\n👉 '+U%('facebook','pagina')+f'\n\n{PB}\n\n{H}',
     ig=f'{t}\n\n{c}\n\n{q} 👇\n\n✍️ ultraofertas.mx/reyes-magos\nÚnete gratis: ultraofertas.mx/canales\n\n{PB}\n\n{H}',
     th=f'{t}\n\n{th}\n\n'+U%('threads','canal')+'\n\nPublicidad')}}
json.dump(o,open('/home/claude/reyes/campana/reyes.json','w'),ensure_ascii=False,indent=1)
for k,x in o.items(): print(k,x['id'],{r:len(x['dias']['0'][r]) for r in('tg','wa','fb','ig','th')})
