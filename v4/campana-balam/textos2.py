import json
PU='Publicidad: podemos recibir una comisión si compras.';CAN='Únete gratis a nuestros canales: https://ultraofertas.mx/canales';B='https://ultraofertas.mx/'
C={
'botones':dict(id=9721,ini='2027-01-13',ruta='',dv='ultraofertas.mx',h='#Ofertas #AhorroMéxico #UltraOfertas',e='🔖',
 ban=['/ofertas/','Que no se te escape','Guarda la oferta o pide que te avisemos si baja.','Ver ofertas'],
 dias={0:('botones1','Que no se te escape esa oferta','Ahora cada oferta trae tres botones: guárdala para verla después, pide que te avisemos si baja de precio o compártela con quien la anda buscando.','Guarda la oferta, pide que te avisemos si baja o compártela. Los tres botones están debajo de cada una.','¿Qué oferta traes guardada?'),
       3:('botones2','¿Está caro? Que te avisemos si baja','Toca la campanita «Avísame» debajo de la oferta. Ahí ves cómo se ha movido el precio y dejas puesta tu alerta. Es gratis.','Toca la campanita «Avísame» y deja puesta tu alerta. Es gratis.','¿Qué estás esperando que baje?')}),
'comentarios':dict(id=9741,ini='2027-01-20',ruta='',dv='ultraofertas.mx',h='#Ofertas #Comunidad #UltraOfertas',e='💬',
 ban=['/ofertas/','¿Tienes una duda?','Escríbela en la oferta. Balam te contesta si tiene el dato.','Ver ofertas'],
 dias={0:('comentarios1','¿Tienes una duda de una oferta? Pregúntala ahí mismo','En cada oferta hay una parte que se llama «Dudas y comentarios». Escribe tu pregunta y, si Balam tiene el dato, te contesta al momento. Si no lo tiene no inventa, y otra persona te puede ayudar.','Escríbela en «Dudas y comentarios». Si Balam tiene el dato, te contesta al momento.','¿Qué le preguntas siempre a una tienda antes de comprar?'),
       3:('comentarios2','¿Ya lo compraste? Cuéntanos qué tal salió','Tu comentario le ayuda a otra persona a decidir. Con tu cuenta ganas 10 puntos por cada comentario aprobado, hasta 5 al día. Revisamos cada uno antes de publicarlo. Son puntos de la comunidad, no dinero.','Con tu cuenta ganas 10 puntos por comentario aprobado, hasta 5 al día. Son puntos de la comunidad, no dinero.','¿Cuál fue tu mejor compra del año?')}),
'discusiones':dict(id=9761,ini='2027-01-27',ruta='RUTA_DISC',dv='ultraofertas.mx/discusiones',h='#Comunidad #AhorroMéxico #UltraOfertas',e='🗣️',
 ban=['/RUTA_DISC','Platícalo con la comunidad','Pregunta, recomienda y cuenta tu experiencia.','Entrar'],
 dias={0:('discusiones1','Antes de comprar, platícalo con la comunidad','Abrimos «Discusiones». Pregunta dónde está más barato, pide una recomendación o cuenta cómo te fue con una tienda. Balam también busca y contesta cuando encuentra algo.','Abrimos «Discusiones»: pregunta qué conviene, recomienda tiendas y cuenta cómo te fue.','¿Qué le preguntarías a la comunidad?'),
       3:('discusiones2','¿Y tú, qué opinas?','Alguien está por comprar lo que tú ya probaste. Entra a «Discusiones» y cuéntale cómo te fue. Con tu cuenta ganas 10 puntos por cada tema aprobado, hasta 3 al día. Revisamos todo antes de publicarlo. Son puntos de la comunidad, no dinero.','Alguien está por comprar lo que tú ya probaste. Cuéntale cómo te fue en «Discusiones».','¿Qué compra recomendarías con los ojos cerrados?')}),
'opiniones':dict(id=9781,ini='2027-02-03',ruta='cupones/',dv='ultraofertas.mx/cupones',h='#Cupones #AhorroMéxico #UltraOfertas',e='🎟️',
 ban=['/cupones/','¿Te funcionó el cupón?','Dinos sí o no y ayuda al que sigue.','Ver cupones'],
 dias={0:('opiniones1','¿Te funcionó el cupón? Dinos sí o no','Debajo de cada cupón puedes contestar con un toque, sin cuenta. Los que fallan bajan en la lista, para que nadie pierda tiempo con ellos.','Contesta con un toque, sin cuenta. Los que fallan bajan en la lista.','¿Qué cupón sí te ha funcionado?'),
       3:('opiniones2','Tu «sí» o tu «no» le ayuda al que sigue','Contesta en los cupones y también en las tiendas con cashback donde compraste con tu cuenta. Así la siguiente persona sabe qué esperar.','Contesta en los cupones y en las tiendas con cashback donde compraste. Así la siguiente persona sabe qué esperar.','¿Buscas cupón antes de pagar?')}),
}
def arma(ruta_disc='discusiones/'):
    bal=json.load(open('balam.json'));O={'balam':dict(id=9701,ini='2027-01-04',hora='18:50',ban=None,dias=bal['dias'])}
    for k,c in C.items():
        r=c['ruta'].replace('RUTA_DISC',ruta_disc);base=B+r;U=lambda x,md='canal':f'{base}?utm_source={x}&utm_medium={md}&utm_campaign=fun_{k}';dd={}
        for n,(m,t,cu,s,q) in c['dias'].items():
            e=c['e'];h=c['h']
            o={'tg':f'{e} {t}\n\n{cu}\n\n👉 {U("telegram")}\n\n{CAN}\n\n{PU}','fb':f'{e} {t}\n\n{cu}\n\n{q}\n\n👉 {U("facebook","pagina")}\n\n{PU}\n\n{h}','wa':f'{e} *{t}*\n\n{cu}\n\n👉 {U("whatsapp")}\n\n{PU}',
               'ig':f'{e} {t}\n\n{cu}\n\n{q} 👇\n\n✍️ {c["dv"]}\nÚnete gratis: ultraofertas.mx/canales\n\n{PU}\n\n{h}','th':f'{e} {t}\n\n{s}\n\n{U("threads")}\n\nPublicidad'}
            assert len(o['th'])<=495 and len(o['tg'])<=1000,(m,len(o['th']))
            dd[n]=dict(o,dia=n,media=m,story=m+'h',url=base,fun=k)
        O[k]=dict(id=c['id'],ini=c['ini'],hora='18:50',ban=[x.replace('RUTA_DISC',ruta_disc) for x in c['ban']],dias=dd)
    return O
if __name__=='__main__':
    import sys;json.dump(arma(*sys.argv[1:]),open('campanas.json','w'),ensure_ascii=False,indent=1);print('ok')
