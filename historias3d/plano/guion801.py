# 801 · El microondas (historia larga). Frases en orden: clave, texto de la voz, tono. Los números van con letra.
F=[
('01','Dicen que el microondas nació porque a un hombre se le derritió un dulce en la bolsa.'),
('02','¿Será cierto? Porque la verdadera historia... es todavía mejor.'),
('03','Se llamaba Percy Spencer, y nació en un pueblito de Maine, en Estados Unidos.'),
('04','Se quedó sin papá siendo un bebé, y lo criaron sus tíos.'),
('05','A los doce años, dejó la escuela para irse a trabajar a una fábrica.'),
('06','Nadie le enseñó electricidad. ¡La aprendió solo! Leyendo, y metiendo mano.'),
('07','Luego entró a la marina, como operador de radio. ¿Y en sus guardias? Se ponía a estudiar.'),
('08','En los años cuarenta, los radares necesitaban una pieza rarísima: el magnetrón.'),
('09','Un tubo que lanza microondas. Hacerlo era lentísimo... hasta que Percy encontró cómo fabricar miles.'),
('10','Y ahí, entre esos tubos encendidos, pasó algo muy raro.'),
('11','Cuentan que un día metió la mano a la bolsa, ¡y su dulce era puro batidillo!'),
('12','Unos dicen que era de chocolate. Otros, que de cacahuate. Pero todos cuentan que se derritió solo.'),
('13','Otro se habría enojado por el pantalón. Él se preguntó: ¿por qué?'),
('14','Entonces acercó unos granos de maíz... ¡y empezaron a brincar palomitas por todo el laboratorio!'),
('15','Después probó con un huevo. Mala idea. ¡Le explotó en la cara a un compañero!'),
('16','En octubre de mil novecientos cuarenta y cinco, su empresa pidió la patente para cocinar con microondas.'),
('17','Pero el primer aparato no cabía en tu cocina. Medía casi un metro ochenta, ¡y pesaba unos trescientos cuarenta kilos!'),
('18','Necesitaba agua para no calentarse de más, y costaba miles de dólares.'),
('19','Lo compraban para restaurantes y hospitales. ¿Para la casa? Ni pensarlo.'),
('20','El primero para el hogar llegó diez años después. Y seguía carísimo.'),
('21','Hasta que en mil novecientos sesenta y siete, por fin, salió uno que cabía en la barra de la cocina.'),
('22','Entonces, ¿fue por el dulce? Un investigador de la misma empresa dijo que eso es más bien leyenda.'),
('23','Que en realidad fue poco a poco, con muchas pruebas y mucha gente. Pero que Percy fue quien empujó la idea.'),
('24','¿Y sabes cuánto le daba la empresa por cada patente? Unos dos dólares.'),
('25','Hoy aprietas un botón, esperas un minuto, y listo.'),
('26','Y todo porque un niño que dejó la escuela, nunca dejó de preguntar por qué.'),
('27','¿Y tú? ¿Qué fue lo último que calentaste?'),
('28','Somos UltraOfertas: buscamos ofertas y te avisamos gratis.'),
('29','Únete en ultraofertas punto eme equis, diagonal, canales.'),
]
SRC={'28':'../voces/cierre/c11.wav','29':'../voces/cierre/c22.wav'}  # cierre fijo de todos los videos, con la voz de Chema
LETRA=[('mil novecientos cuarenta y cinco','1945'),('mil novecientos sesenta y siete','1967'),('un metro ochenta','1.80 metros'),('trescientos cuarenta kilos','340 kilos')]
PAUSA={'01':.45,'02':.5,'04':.4,'06':.4,'07':.45,'10':.5,'11':.5,'12':.4,'13':.6,'14':.9,'15':.9,'19':.5,'21':.7,'22':.6,'24':.6,'25':1.2,'26':.7,'27':.9,'28':.25,'29':1.0}
if __name__=='__main__':
    import json
    V={'narrador1':("Mexican man around 40, native Mexico City accent, warm natural human voice, telling a friend an amazing true story over coffee, curious, amused, easy conversational rhythm. Not a narrator, not an announcer.","Oye, ¿te conté lo que me pasó ayer? Iba caminando tan tranquilo, ¡y que me encuentro a mi maestro de la primaria! ¿Tú crees que se acordaba de mí? ¡Hasta de mi apodo!"),
       'narrador2':("Mexican man around 50, native Mexican accent, slightly deep friendly natural voice, a father telling his kids a story at the dinner table, smiling, playful, spontaneous pauses, lively everyday intonation.","A ver, adivinen qué encontré en el cajón. ¡El reloj de su abuelo! Yo pensé que estaba perdido... y ahí estaba, todavía caminando. ¿Pueden creerlo?")}
    D=dict(F)
    json.dump({'id':'801c','personajes':{k:{'voz':v,'muestra':m,'viveza':5.0,'frases':{x:D[x] for x in('02','11')}} for k,(v,m) in V.items()}},open('../reparto801c.json','w'),ensure_ascii=False,indent=1)
    print(sum(len(t.split()) for _,t in F),'palabras')
