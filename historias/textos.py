# Historias para leer. Cada una: (clave, serie, título, bajada, [5 párrafos], dato, [(fuente, enlace), ...])
W='https://en.wikipedia.org/wiki/'
H=[]
def h(*a): H.append(a)
MX,IN,JU,NA,LE='mexico','ideas','juegos','naturaleza','letras'
h('paricutin',MX,'El volcán que nació en una milpa','Un campesino vio cómo se abría la tierra frente a él',[
 'La tarde del 20 de febrero de 1943, Dionisio Pulido trabajaba en su campo de maíz, en Michoacán. Quemaba matorrales con su esposa Paula cuando el suelo se hinchó y se abrió una grieta de unos dos metros.',
 'De la grieta empezaron a salir humo, ceniza y piedras. No era un incendio ni un temblor cualquiera: estaba naciendo un volcán justo ahí, en medio de la milpa.',
 'Creció a una velocidad increíble. En poco más de un año ya medía 330 metros, casi cuatro quintas partes de su altura final. Donde había surcos, ahora había una montaña.',
 'La noticia le dio la vuelta al mundo. Por primera vez, los científicos pudieron seguir la vida completa de un volcán, desde que nació hasta que se apagó.',
 'El Paricutín hizo erupción durante nueve años y se quedó quieto en 1952. Hoy mide 424 metros desde el valle, y sigue ahí para quien quiera subirlo.'],
 '424 metros de montaña donde antes había maíz',[('Universidad Estatal de San Diego','https://volcanoes.sdsu.edu/Paricutin.html'),('Wikipedia',W+'Par%C3%ADcutin')])
h('monarca',NA,'La mariposa que vuelve a un bosque que no conoce','Viaja miles de kilómetros sin que nadie le enseñe el camino',[
 'Cada otoño, millones de mariposas monarca salen de Canadá y del norte de Estados Unidos con el mismo destino: unos cuantos bosques de oyamel en el centro de México.',
 'El viaje puede ser de casi 4,800 kilómetros. Para un insecto que pesa menos que un clip, es una locura.',
 'Lo más raro es esto: ninguna ha hecho el viaje antes. Entre una llegada y la siguiente nacen unas cuatro generaciones. Las que vuelven a México son bisnietas o tataranietas de las que se fueron.',
 'Esa última generación es especial. Las monarcas de verano viven de dos a seis semanas; las viajeras aguantan entre seis y nueve meses.',
 'Pasan el invierno muy juntas, colgadas de los árboles, a unos 3,000 metros de altura. Son tantas que cubren troncos y ramas por completo. En primavera, el ciclo vuelve a empezar.'],
 'Cuatro generaciones para completar una sola vuelta',[('UNESCO','https://whc.unesco.org/en/list/1290/'),('Monarch Joint Venture','https://monarchjointventure.org/monarch-biology/monarch-migration')])
h('cacao',MX,'Cuando el dinero crecía en los árboles','Un tamal costaba un grano de cacao',[
 'Antes de que llegaran las monedas a Mesoamérica, la gente pagaba en el mercado con algo mucho más rico: granos de cacao.',
 'Hay un documento del siglo XVI que parece una lista de precios. Un tamal se cambiaba por un grano. Una buena guajolota costaba cien.',
 'Tenía mucho sentido. Los granos eran pequeños, se podían contar, duraban bastante y todo el mundo los quería.',
 'Tomarse un chocolate era, de alguna manera, beberse la cartera. Un soldado de Cortés contó que a Moctezuma se lo servían en una copa de oro.',
 'La próxima vez que compres una tablilla, piénsalo: hace quinientos años, con lo que trae el paquete te alcanzaba para varios tamales.'],
 '1 grano = 1 tamal. 100 granos = 1 guajolota',[('Smithsonian Magazine','https://www.smithsonianmag.com/arts-culture/a-brief-history-of-chocolate-21860917/'),('Wikipedia',W+'Cocoa_bean')])
h('chicle',MX,'Quería hacer llantas y le salió chicle','La culpa la tuvo un expresidente mexicano',[
 'A mediados del siglo XIX, Antonio López de Santa Anna vivía exiliado en Estados Unidos. Había llevado consigo algo que se masticaba en México desde hacía siglos: el chicle, la savia de un árbol.',
 'Santa Anna no quería vender golosinas. Creía que el chicle podía sustituir al hule, que era carísimo, y que con esa fortuna podría volver al poder.',
 'Le pasó la idea a un inventor de Nueva York, Thomas Adams. Adams hizo pruebas y más pruebas. No salió ni una llanta.',
 'Cuando ya no sabía qué hacer con tanto chicle, se le ocurrió lo más sencillo: hervirlo, hacerlo tiritas y venderlo para masticar. Se acabó rapidísimo.',
 'En 1871 patentó una máquina para fabricarlo. Santa Anna nunca vio esa fortuna, pero la palabra «chicle» se quedó en todo el mundo de habla hispana.'],
 'La primera máquina de chicle se patentó en 1871',[('HISTORY','https://www.history.com/news/chew-on-this-the-history-of-gum'),('Smithsonian Magazine','https://www.smithsonianmag.com/arts-culture/a-brief-history-of-chewing-gum-61020195/')])
h('vainilla',NA,'El niño de 12 años que resolvió el misterio de la vainilla','Los botánicos llevaban años sin poder',[
 'La vainilla es una orquídea mexicana. Durante siglos solo dio fruto en su tierra, porque aquí vive la abejita que sabe polinizarla.',
 'En los años veinte del siglo XIX, los franceses la llevaron a la isla de Reunión, cerca de África. Las plantas crecían preciosas, pero no daban ni una vaina.',
 'Un botánico europeo encontró una forma de polinizarla a mano, pero era tan lenta que no servía para cultivarla.',
 'En 1841, Edmond Albius tenía 12 años y vivía esclavizado en una plantación de la isla. Con un palito delgado y un movimiento del pulgar, unió las dos partes de la flor. Funcionó, y era rapidísimo.',
 'Reunión llegó a ser el mayor productor del mundo. Casi toda la vainilla que se cultiva hoy se sigue polinizando a mano, con el gesto que inventó aquel niño.'],
 'Se polinizan unas 600 flores a mano por cada kilo de vainilla',[('Scientific American','https://www.scientificamerican.com/article/the-problem-with-vanilla/'),('Wikipedia',W+'Edmond_Albius')])
h('metro',MX,'El metro que se puede leer sin saber leer','Cada estación tiene su propio dibujo',[
 'El Metro de la Ciudad de México abrió el 4 de septiembre de 1969, con 16 estaciones. Traía algo que muy pocos tenían: un dibujo para cada una.',
 'La idea venía de las Olimpiadas de 1968. El diseñador Lance Wyman, que tenía 29 años cuando llegó a México, había hecho un ícono para cada deporte. Así no importaba qué idioma hablaras.',
 'Entonces se preguntó: si eso funciona en unas Olimpiadas, ¿por qué no en toda una ciudad?',
 'Le puso color a cada línea y un símbolo a cada parada. Podías viajar siguiendo dibujos, sin leer una sola palabra.',
 'Más de medio siglo después, sigue funcionando igual. Hay quien no recuerda el nombre de la estación, pero sí su dibujo.'],
 'Un dibujo distinto para cada estación',[('99% Invisible','https://99percentinvisible.org/episode/mexico-68/'),('Wikipedia',W+'Mexico_City_Metro')])
h('hule',MX,'La primera pelota que botó','Se inventó en México hace más de 3,500 años',[
 'Imagina un mundo donde nada rebota. Así era casi todo el planeta mientras, en Mesoamérica, la gente ya jugaba con pelotas de hule.',
 'Las más antiguas que se conocen aparecieron en El Manatí, Veracruz, un lugar sagrado de los olmecas. Tienen unos 3,600 años.',
 'El truco no era fácil. El líquido blanco del árbol del hule, solo, queda quebradizo. Había que mezclarlo con el jugo de una enredadera de flor blanca que crece por la misma zona.',
 'Investigadores del MIT repitieron la receta en los años noventa y comprobaron que funciona: la mezcla se vuelve elástica y bota de verdad.',
 'Charles Goodyear patentó su hule en el siglo XIX. Los olmecas se le habían adelantado más de tres mil años.'],
 'Unos 3,600 años tienen las pelotas más antiguas',[('MIT News','https://news.mit.edu/1999/rubber-0714'),('Wikipedia',W+'Mesoamerican_rubber_balls')])
h('cuadritos',JU,'El juego de cuadritos que nació sin gráficos','La computadora no podía dibujar, así que usó corchetes',[
 'En 1984, Alexey Pajitnov trabajaba en un centro de cómputo de Moscú. En sus ratos libres le gustaban los rompecabezas, sobre todo uno de piezas que hay que acomodar en una caja.',
 'Pensó en pasarlo a la computadora, pero la suya, una Elektronika 60, no podía mostrar dibujos. Solo letras y signos.',
 'No le importó: hizo las piezas con corchetes. Siete figuras, cada una de cuatro cuadritos, cayendo una tras otra.',
 'La primera versión quedó en unas tres semanas. No tenía puntos ni niveles, y aun así sus compañeros no podían soltarla.',
 'El nombre también es una mezcla: «tetra», que es cuatro en griego, y «tenis», su deporte favorito. Así nació el Tetris.'],
 '7 piezas, 4 cuadritos cada una',[('The Strong, Museo Nacional del Juego','https://www.museumofplay.org/games/tetris/'),('Wikipedia',W+'Tetris')])
h('ladrillo',JU,'Un ladrillo de 1958 todavía embona con uno de hoy','El secreto está en los tubitos de abajo',[
 'Ole Kirk Christiansen era un carpintero danés que en 1932 empezó a hacer juguetes de madera. Llamó a su taller Lego, por «leg godt», que en danés significa «juega bien».',
 'Años después llegaron los ladrillos de plástico, pero tenían un defecto: las construcciones se desarmaban con nada.',
 'En enero de 1958 encontraron la solución: ponerle tubos por dentro. Así cada pieza se agarra firme a la de abajo. La patente se presentó el 28 de enero, a la 1:58 de la tarde.',
 'Con seis piezas iguales de ocho botones se pueden hacer más de 915 millones de combinaciones.',
 'Y aquí viene lo mejor: una pieza de 1958 todavía embona con una comprada esta mañana. Pocos juguetes pueden presumir eso.'],
 '915,103,765 combinaciones con solo seis piezas',[('Historia oficial de LEGO','https://www.lego.com/en-us/history/articles/d-the-stud-and-tube-principle'),('Wikipedia',W+'Lego')])
h('patitos',NA,'Los patitos de hule que le dieron la vuelta al mar','Se cayeron de un barco y ayudaron a la ciencia',[
 'En enero de 1992, una tormenta sacudió a un barco en medio del Pacífico. Varios contenedores cayeron al agua, y uno iba lleno de juguetes para la tina.',
 'Eran 28,800: patos amarillos, castores rojos, tortugas azules y ranas verdes. Flotaban, claro. Para eso los habían hecho.',
 'Diez meses después empezaron a aparecer en las playas de Alaska, a unos 3,200 kilómetros de donde se habían caído.',
 'El oceanógrafo Curtis Ebbesmeyer vio una oportunidad. Para estudiar las corrientes se soltaban, cuando mucho, mil botellas. Aquí había casi 29 mil objetos con fecha y lugar de salida.',
 'Con ayuda de la gente que caminaba por la playa, fue armando la ruta. Un accidente con patitos terminó enseñándonos cómo se mueve el mar.'],
 '28,800 juguetes flotando en el Pacífico',[('Universidad Johns Hopkins','https://hub.jhu.edu/magazine/2021/summer/rubber-duckies-ocean/'),('Wikipedia',W+'Friendly_Floatees_spill')])
h('eiffel',IN,'La torre que iban a desarmar','París solo la quería por 20 años',[
 'La Torre Eiffel se construyó para la gran exposición de París de 1889. Nadie pensaba dejarla ahí para siempre: en 1909 pasaría a manos de la ciudad, que planeaba desarmarla.',
 'Gustave Eiffel había puesto buena parte del dinero, y no quería verla convertida en chatarra. Necesitaba que su torre sirviera para algo.',
 'La respuesta estaba en su altura. No había mejor lugar en París para poner una antena.',
 'Empezó a mandar y recibir mensajes por radio, y resultó tan útil que la ciudad le renovó el permiso justo en 1909.',
 'Hoy tiene más de cien antenas. El monumento más famoso de Francia sigue de pie, en buena parte, gracias a la radio.'],
 'Debía durar 20 años; ya lleva más de 130',[('HISTORY','https://www.history.com/news/10-things-you-may-not-know-about-the-eiffel-tower'),('Wikipedia',W+'Eiffel_Tower')])
h('jeans',IN,'Los pantalones que ya no se rompían','Un sastre los arregló con remaches',[
 'Jacob Davis era sastre en Reno, Nevada. Sus clientes trabajaban duro y siempre volvían con lo mismo: las bolsas del pantalón rotas.',
 'Se le ocurrió algo que nadie usaba en la ropa: poner remaches de metal en los puntos que más jalaban, como las esquinas de las bolsas.',
 'Los pantalones aguantaron tanto que empezó a venderlos sin parar. Pensó en patentar la idea, pero necesitaba quien la financiara.',
 'En 1872 le escribió al señor que le vendía la tela, un comerciante de San Francisco llamado Levi Strauss. Le propuso hacerlo juntos.',
 'La patente salió el 20 de mayo de 1873. Fíjate en tus pantalones de mezclilla: es muy probable que esos remaches sigan en el mismo lugar.'],
 'La patente es del 20 de mayo de 1873',[('HISTORY','https://www.history.com/this-day-in-history/may-20/levi-strauss-and-jacob-davis-receive-patent-for-blue-jeans'),('Wikipedia',W+'Jacob_W._Davis')])
h('intento40',IN,'El invento que salió al intento 40','Y lleva el número en el nombre',[
 'En 1953, una empresa muy pequeña de San Diego, con tres empleados, quería un líquido que evitara el óxido en la industria espacial. Tenía que sacar el agua del metal.',
 'La primera fórmula falló. La segunda también. Y la décima, y la vigésima. Siguieron probando.',
 'A la número 40 funcionó. En sus notas le pusieron algo muy poco romántico: «Water Displacement, 40th formula», desplazamiento de agua, fórmula 40. O sea, WD-40.',
 'Lo usaron para proteger el exterior de un cohete, el Atlas. Pero pasó algo curioso: los trabajadores se llevaban latas a escondidas para usarlas en su casa.',
 'Ahí entendieron que tenían un producto para todos, y en 1958 salió a la venta. Nunca lo patentaron: para hacerlo tendrían que contar la receta.'],
 '39 fórmulas antes de la buena',[('Historia oficial de WD-40','https://www.wd40.com/history/'),('Wikipedia',W+'WD-40')])
h('bomba',IN,'¿Por qué la goma de mascar es rosa?','Porque era el único color que había ese día',[
 'Walter Diemer no era químico. Llevaba las cuentas en una fábrica de chicles de Filadelfia, y en sus ratos libres jugaba a hacer mezclas.',
 'En 1928, una de ellas salió distinta: se estiraba mucho y casi no se pegaba. Con esa sí se podían hacer bombas.',
 'Tenía un problema: el color era un gris bastante feo. Buscó algún colorante y solo encontró uno, rosa.',
 'Mandó cien piezas a una tienda cercana para probar, a un centavo cada una. Después él mismo les enseñó a los vendedores a hacer bombas, para que la gente viera la gracia.',
 'Diemer nunca patentó su invento, y muchos lo copiaron. Le copiaron hasta el color. Por eso la goma de mascar sigue siendo rosa.'],
 'Cien piezas de prueba, a un centavo cada una',[('INTHEBLACK, CPA Australia','https://intheblack.cpaaustralia.com.au/innovation/who-invented-this-45-billion-industry'),('Wikipedia',W+'Walter_Diemer')])
h('disco-oro',LE,'El disco que viaja por el espacio','Lleva saludos en 55 idiomas',[
 'En 1977 despegaron dos naves, las Voyager, con un viaje solo de ida. Cada una lleva a bordo un disco de cobre bañado en oro.',
 'Es un mensaje para quien lo encuentre, si es que alguien lo encuentra. Lo preparó un equipo dirigido por el astrónomo Carl Sagan.',
 'Trae saludos en 55 idiomas, más de cien fotografías y sonidos de la Tierra: olas, viento, truenos, pájaros y ballenas.',
 'También lleva música de muchas culturas. Se escucha a 16 revoluciones y dos tercios por minuto, la mitad de un disco normal, para que cupieran más cosas.',
 'La Voyager 1 ya salió del sistema solar y sigue alejándose. Mientras lees esto, nuestro disco va un poco más lejos que cuando empezaste.'],
 'Saludos en 55 idiomas, rumbo a las estrellas',[('NASA','https://science.nasa.gov/mission/voyager/golden-record-contents/'),('Wikipedia',W+'Voyager_Golden_Record')])
h('tule',MX,'El árbol que no cabe en un abrazo','Su tronco mide más de 40 metros alrededor',[
 'A unos doce kilómetros de la ciudad de Oaxaca hay un pueblo que creció junto a un árbol. O quizá el árbol creció junto al pueblo: él llegó primero.',
 'Es un ahuehuete, y tiene el tronco más ancho que se conoce: unos 14 metros de lado a lado y más de 40 de contorno.',
 'Nadie sabe su edad exacta. Se calcula que pasa de los dos mil años.',
 'Una leyenda zapoteca cuenta que lo plantó hace 1,400 años un sacerdote del dios del viento.',
 'Quienes lo visitan buscan figuras en la corteza, como quien mira las nubes: cada nudo parece un animal. Y tiene tantas ramas que, desde abajo, el cielo casi no se ve.'],
 '14 metros de tronco, de lado a lado',[('México Desconocido','https://escapadas.mexicodesconocido.com.mx/visita-el-arbol-del-tule-y-conoce-sus-leyendas/'),('Wikipedia','https://es.wikipedia.org/wiki/%C3%81rbol_del_Tule')])
h('vikingo',LE,'El rey vikingo que vive en tus audífonos','El nombre iba a ser temporal',[
 'En 1996, tres empresas rivales, Intel, Ericsson y Nokia, se pusieron de acuerdo en algo: sus aparatos tenían que poder hablarse sin cables.',
 'Faltaba el nombre. Jim Kardach, de Intel, andaba leyendo sobre vikingos y encontró a Harald, un rey danés del siglo X al que apodaban «Diente Azul». En inglés, Bluetooth.',
 'Harald era famoso por haber unido a Dinamarca y Noruega. Kardach pensó: nosotros queremos hacer lo mismo con las computadoras y los teléfonos.',
 'Lo propuso solo como nombre provisional, mientras los de mercadotecnia encontraban uno mejor. Nunca llegó.',
 'El símbolo también viene de ahí: son dos letras vikingas encimadas, la H y la B, las iniciales del rey.'],
 'Un rey del siglo X en miles de millones de aparatos',[('Bluetooth SIG','https://www.bluetooth.com/about-us/bluetooth-origin/'),('Wikipedia',W+'Bluetooth')])
h('arroba',LE,'La arroba estaba a punto de ser olvidada','Hasta que alguien la necesitó para un mensaje',[
 'La arroba es viejísima. En 1536, un mercader de Florencia ya la usaba en una carta para medir vino en ánforas.',
 'Después sirvió para poner precios, y poco a poco casi nadie la usaba. Seguía en los teclados, sin mucho que hacer.',
 'En 1971, el programador Ray Tomlinson buscaba la manera de mandar un mensaje de una computadora a otra. Necesitaba un signo que separara el nombre de la persona del nombre de la máquina.',
 'Miró el teclado y la eligió: nadie la usaba en los nombres, así que no habría confusiones. El primer correo viajó entre dos computadoras que estaban una junto a la otra.',
 'Hoy la escribimos a diario. En 2010, el Museo de Arte Moderno de Nueva York la incluyó en su colección.'],
 'Casi 500 años entre aquella carta y tu correo',[('Smithsonian Magazine','https://www.smithsonianmag.com/science-nature/the-accidental-history-of-the-symbol-18054936/'),('Wikipedia',W+'Ray_Tomlinson')])
h('qr',LE,'El código que salió de un juego de mesa','Piedras blancas y negras sobre un tablero',[
 'A principios de los noventa, en las fábricas japonesas de autopartes había un problema: cada código de barras guardaba muy poco. Algunos trabajadores escaneaban hasta mil al día.',
 'Masahiro Hara, de la empresa Denso Wave, se propuso hacer uno mejor. Su equipo era de dos personas.',
 'La inspiración llegó del go, un juego de mesa con piedras blancas y negras sobre una cuadrícula. ¿Y si la información se acomodaba así?',
 'Faltaba que la máquina lo encontrara rápido. Revisaron revistas, folletos y cajas hasta dar con la proporción de blanco y negro que menos aparecía impresa. De ahí salen los tres cuadros de las esquinas.',
 'El código QR se presentó en 1994, después de año y medio de pruebas. Nació para contar piezas de coche, y hoy abre menús.'],
 'De 20 caracteres a unos 7,000 números',[('Denso Wave','https://www.qrcode.com/en/history/'),('Wikipedia',W+'QR_code')])
h('caritas',LE,'Los primeros emojis medían 12 por 12 puntitos','Cabían en un teléfono de 1999',[
 'Antes de las caritas brillantes hubo unas mucho más sencillas: dibujos de 12 puntos de ancho por 12 de alto. Eso era todo el espacio disponible.',
 'Los más famosos los creó el japonés Shigetaka Kurita en 1999 para una compañía de teléfonos. Fueron 176: había clima, corazones, transportes y fases de la luna.',
 'Durante años se dijo que eran los primeros. Pero en 2019 apareció un conjunto anterior: 90 dibujos de otra empresa japonesa, SoftBank, en un teléfono de 1997.',
 'Aquel teléfono se vendió poco, y por eso casi nadie se acordaba.',
 'Los de Kurita terminaron en el Museo de Arte Moderno de Nueva York. Hoy hay más de 3,900, y todavía se nota de dónde salieron.'],
 '12 × 12 puntos para decir «te quiero»',[('Emojipedia','https://blog.emojipedia.org/correcting-the-record-on-the-first-emoji-set/'),('Wikipedia',W+'Emoji')])
h('polilla',LE,'La polilla que descompuso una computadora','La pegaron con cinta en el cuaderno',[
 'El 9 de septiembre de 1947, una enorme computadora de la Universidad de Harvard empezó a fallar. La Mark II ocupaba un cuarto entero y funcionaba con miles de interruptores que se movían.',
 'El equipo revisó pieza por pieza hasta encontrar al culpable: una polilla atorada en uno de esos interruptores.',
 'La sacaron, la pegaron con cinta en la bitácora y escribieron al lado, en broma, que era el primer caso real de un «bug», un bicho.',
 'La broma se entendía porque los ingenieros ya llamaban así a las fallas desde los tiempos de Edison.',
 'En ese equipo trabajaba Grace Hopper, pionera de la programación, que contó la anécdota muchas veces. Desde entonces, cada error de un programa carga con la fama de aquel insecto.'],
 'Un insecto contra una máquina del tamaño de un cuarto',[('Computer History Museum','https://www.computerhistory.org/tdih/september/9/'),('Wikipedia',W+'Grace_Hopper')])
h('diez-dias',LE,'El año en que desaparecieron diez días','La gente se durmió un jueves 4 y despertó un viernes 15',[
 'En octubre de 1582, en España, Portugal y buena parte de Italia, la noche del jueves 4 fue muy extraña. Al despertar, era viernes 15.',
 'Nadie durmió de más. Los días 5 al 14 simplemente no existieron.',
 'El calendario que se usaba venía de los tiempos de Julio César y tenía un error pequeñísimo: cada año duraba unos once minutos de más.',
 'Once minutos no son nada, pero en siglos se juntan. Para entonces, el calendario ya iba diez días atrasado con respecto al sol y las estaciones.',
 'El papa Gregorio XIII ordenó borrar esos días y ajustar los años bisiestos para que no volviera a pasar. Ese calendario es el que tienes hoy en el celular.'],
 '11 minutos de error al año',[('HISTORY','https://www.history.com/news/6-things-you-may-not-know-about-the-gregorian-calendar'),('Wikipedia',W+'Gregorian_calendar')])
h('uvas',LE,'¿De dónde salieron las doce uvas?','Hay más de una versión, y una es muy práctica',[
 'Faltan doce segundos para el año nuevo y medio mundo hispano tiene la boca llena. Una uva por campanada, y a pedir deseos.',
 'La versión más conocida es de 1909. Ese año, en Alicante, España, la cosecha fue tan buena que sobraba uva. Los productores animaron a la gente a comerla en Nochevieja.',
 'Pero la costumbre ya existía. Hay registros de al menos 1895 que hablan de comer uvas para despedir el año.',
 'Lo más seguro es que las dos cosas sean ciertas: unos cuantos empezaron, y una cosecha enorme lo volvió tradición para todos.',
 'El reloj de la Puerta del Sol, en Madrid, marca las campanadas por televisión desde 1962. Y de España, la idea cruzó el mar hasta nuestras mesas.'],
 '12 campanadas, 12 uvas, 12 deseos',[('National Geographic Latinoamérica','https://www.nationalgeographicla.com/historia/2024/12/ano-nuevo-por-que-se-comen-12-uvas-en-nochevieja'),('Wikipedia',W+'Twelve_Grapes')])
h('catatumbo',NA,'El lugar donde casi siempre hay relámpagos','Los marinos lo usaban como faro',[
 'En el lago de Maracaibo, en Venezuela, hay noches en que no hace falta linterna. El cielo se enciende una y otra vez, durante horas.',
 'Pasa donde el río Catatumbo se junta con el lago. El aire caliente y húmedo choca con el que baja de las montañas, y se arma la tormenta.',
 'Y no es de vez en cuando: puede haber relámpagos hasta 300 noches al año, en sesiones de unas nueve horas.',
 'La NASA revisó 16 años de datos de satélite y le dio el primer lugar del planeta: unos 233 relámpagos por kilómetro cuadrado cada año.',
 'Se ve desde tan lejos que los navegantes lo llamaban el Faro de Maracaibo. Un faro que nadie construyó y que nadie apaga.'],
 'Hasta 300 noches de relámpagos al año',[('NASA','https://www.nasa.gov/centers-and-facilities/marshall/earths-new-lightning-capital-revealed/'),('Guinness World Records','https://www.guinnessworldrecords.com/world-records/highest-concentration-of-lightning')])
h('un-arbol',NA,'El bosque que es un solo árbol','Tiene 47,000 troncos y una sola raíz',[
 'En Utah, Estados Unidos, hay un bosque de álamos que en otoño se pone completamente dorado. Si caminas entre sus troncos, juras que son miles de árboles.',
 'Pero es uno solo. Se llama Pando, que en latín quiere decir «me extiendo».',
 'Bajo la tierra, todos los troncos comparten la misma raíz. Cuando uno se cae, la raíz saca otro. Todos son idénticos: el mismo ser vivo, repetido.',
 'Son unos 47,000 troncos en más de 42 hectáreas. En ese espacio caben unas sesenta canchas de futbol.',
 'Los científicos lo descubrieron en los años setenta, y es el árbol más pesado que se conoce. A veces, lo que parece una multitud es uno solo.'],
 '47,000 troncos, una sola raíz',[('National Forest Foundation','https://www.nationalforests.org/blog/tree-profile-aspen-so-much-more-than-a-tree'),('Wikipedia',W+'Pando_(tree)')])
h('colibri',NA,'El pájaro que se apaga por las noches','Y que de día no para ni un segundo',[
 'El corazón de un colibrí garganta rubí late unas 225 veces por minuto cuando descansa. Cuando vuela, pasa de 1,200.',
 'Sus alas se mueven unas 70 veces por segundo. Por eso no las ves: solo oyes el zumbido.',
 'Vivir tan rápido cuesta muchísima energía, y de noche no hay flores abiertas para comer. ¿Cómo aguanta hasta la mañana?',
 'Se apaga. Entra en un sueño tan profundo que gasta una quinceava parte de lo normal y se enfría. Al amanecer, vuelve a encenderse.',
 'El más chiquito vive en Cuba y pesa menos de dos gramos, menos que una moneda de un peso. Es el ave más pequeña del mundo.'],
 'De 225 a más de 1,200 latidos por minuto',[('Zoológico Nacional Smithsonian','https://nationalzoo.si.edu/migratory-birds/hummingbirds'),('Wikipedia',W+'Hummingbird')])
h('cartas',JU,'La empresa de videojuegos que empezó con barajas','En 1889, mucho antes de las pantallas',[
 'En 1889 no había consolas, ni televisión, ni casi luz eléctrica en las casas. Ese año, en Kioto, Fusajiro Yamauchi abrió un taller de cartas hechas a mano.',
 'Eran «hanafuda», barajas japonesas que en vez de números tienen flores, una por cada mes del año. El taller se llamaba Nintendo.',
 'Le fue muy bien. En 1902 empezó a hacer también barajas como las nuestras, y en 1953 fue la primera de Japón en fabricarlas de plástico en grandes cantidades.',
 'Con el tiempo pasó a los juguetes, luego a los juegos electrónicos, y de ahí a los videojuegos que todos conocemos.',
 'O sea que esa empresa es más vieja que el avión, la radio comercial y el pan de caja rebanado.'],
 'Fundada en 1889 para hacer cartas de flores',[('Historia oficial de Nintendo','https://www.nintendo.co.jp/corporate/en/history/index.html'),('Wikipedia',W+'Nintendo')])
h('escalera',IN,'La escalera eléctrica fue un juego de feria','La gente hacía fila para subir dos metros',[
 'La primera escalera eléctrica que funcionó no estaba en una tienda ni en un aeropuerto. Era una atracción junto al muelle de Coney Island, en Nueva York.',
 'La puso Jesse Reno a mediados de la década de 1890; unas fuentes dicen 1895 y otras 1896. Ni siquiera tenía escalones: era una banda inclinada.',
 'Subía poco más de dos metros. Eso era todo el paseo, y a la gente le encantó: unas 75,000 personas la probaron en dos semanas.',
 'En 1898, la tienda Harrods de Londres estrenó una parecida. Para los clientes que llegaban arriba con el susto, había empleados que ofrecían coñac.',
 'Hoy subimos sin despegar los ojos del celular. Hace 130 años, era lo más emocionante de la feria.'],
 '75,000 personas en dos semanas',[('Guinness World Records','https://www.guinnessworldrecords.com/world-records/first-escalator'),('National Inventors Hall of Fame','https://www.invent.org/inductees/jesse-wilford-reno')])
h('platillo',JU,'El juguete que empezó como molde de pay','Los estudiantes lo lanzaban vacío',[
 'En las universidades del noreste de Estados Unidos se comían muchos pays de una panadería llamada Frisbie. Cuando se acababa el pay, quedaba el molde de metal. Y volaba.',
 'Por otro lado, en 1937, Walter Morrison se divertía aventando la tapa de una lata de palomitas. Se le quedó la idea.',
 'En 1948 hizo un disco de plástico que volaba mejor. En esos años todos hablaban de ovnis, así que lo llamó «platillo volador».',
 'Lo mejoró en 1955, y una juguetera compró los derechos. En 1958 le cambiaron el nombre por el de los moldes de pay, solo que mal escrito: Frisbee.',
 'La leyenda de la panadería tiene sus dudas, pero el nombre se quedó. Y los perros de todo el mundo lo agradecen.'],
 'De molde de pay a platillo volador',[('The Strong, Museo Nacional del Juego','https://www.museumofplay.org/toys/frisbee/'),('HISTORY','https://www.history.com/this-day-in-history/january-23/toy-company-wham-o-produces-first-frisbees')])
h('monopolio',JU,'El juego que quería enseñarte a compartir','Lo inventó Lizzie Magie, y casi nadie lo supo',[
 'Durante décadas se contó que un señor llamado Charles Darrow inventó el Monopoly en los años treinta. La historia era bonita. Y no era cierta.',
 'Unos treinta años antes, Lizzie Magie había creado «El juego del terrateniente». Lo patentó en enero de 1904.',
 'Su idea era enseñar lo injusto que resulta que unos pocos se queden con todas las propiedades mientras los demás pagan renta.',
 'Llegó a tener dos maneras de jugar. En una ganabas aplastando a los otros. En la otra, todos prosperaban juntos.',
 'La gente copió el tablero, lo fue cambiando y pasó de mesa en mesa. Ya adivinaste cuál de las dos versiones se hizo famosa.'],
 'Patentado en 1904, 30 años antes de su fama',[('Museo Nacional de Historia de las Mujeres, EE. UU.','https://www.womenshistory.org/articles/monopolys-lost-female-inventor'),('Smithsonian Magazine','https://www.smithsonianmag.com/arts-culture/monopoly-was-designed-teach-99-about-income-inequality-180953630/')])
h('crucigrama',JU,'El primer crucigrama tenía forma de rombo','Y no tenía ni un cuadro negro',[
 'Arthur Wynne tenía que llenar una página de pasatiempos para un periódico de Nueva York. Era diciembre de 1913, y quería algo nuevo para la edición navideña.',
 'Dibujó un rombo de casillas vacías y le puso pistas sencillas. Arriba, una palabra de regalo para empezar: «FUN», diversión.',
 'Salió el 21 de diciembre con el título «Word-Cross», palabra cruzada. Con el tiempo, el nombre se volteó: «crossword».',
 'En 1924 apareció el primer libro de crucigramas, con un lápiz de regalo, y se volvió una locura. Un periódico serio lo llamó «un ejercicio mental primitivo».',
 'Ese mismo periódico, el New York Times, publica hoy uno de los crucigramas más famosos del mundo.'],
 'Se publicó el 21 de diciembre de 1913',[('Biblioteca del Congreso de EE. UU.','https://blogs.loc.gov/headlinesandheroes/2021/11/free-puzzles-word-cross-crosswords-and-acrostics/'),('Smithsonian Magazine','https://www.smithsonianmag.com/history/whats-a-9-letter-word-for-a-100-year-old-puzzle-180948613/')])
h('espagueti',LE,'El día que la tele enseñó árboles de espagueti','Y mucha gente preguntó dónde comprarlos',[
 'El 1 de abril de 1957, un programa muy serio de la BBC presentó un reportaje de tres minutos. Una familia suiza cosechaba espagueti directamente de los árboles.',
 'Lo narraba Richard Dimbleby, uno de los periodistas más respetados de Inglaterra. Explicó que la cosecha había sido buena gracias al invierno suave.',
 'Era una broma: allá, el 1 de abril es como nuestro Día de los Inocentes. Pero en esos años la pasta era rara en Inglaterra, y muchos solo la conocían de lata.',
 'Cientos de personas llamaron. Unas dudaban; otras querían saber cómo sembrar su propio árbol.',
 'La respuesta de la BBC fue perfecta: ponga una ramita de espagueti en una lata de salsa de tomate, y tenga esperanza.'],
 'Unos 8 millones de personas lo vieron',[('BBC','http://news.bbc.co.uk/onthisday/hi/dates/stories/april/1/newsid_2819000/2819261.stm'),('Wikipedia',W+'Spaghetti-tree_hoax')])
h('azul-maya',MX,'El azul que no se borra','Los mayas lo hicieron con una planta, barro y fuego',[
 'Hay murales mayas que han pasado siglos bajo la lluvia, el calor y la humedad de la selva. Casi todos los colores se apagan. El azul no.',
 'Durante mucho tiempo nadie entendía por qué. Resiste el sol, el tiempo y hasta ácidos fuertes.',
 'La receta mezcla dos cosas que cualquiera pasaría por alto: añil, el tinte de una planta, y una arcilla blanca llamada paligorskita. Por dentro, esa arcilla tiene canalitos diminutos.',
 'Con calor, el tinte se mete en esos canales y queda atrapado. En 2008, unos investigadores encontraron una pista en un cuenco de Chichén Itzá: lo calentaban quemando copal, el incienso de sus ceremonias.',
 'Lo que era un ritual también era química de primera. Y ahí sigue, azul como el primer día.'],
 'Más de mil años sin perder el color',[('ScienceDaily, Museo Field','https://www.sciencedaily.com/releases/2008/02/080226162953.htm'),('Wikipedia',W+'Maya_blue')])
h('limpia',IN,'La mujer que vio nevar y pensó en los choferes','Todos creyeron que su idea no servía',[
 'En el invierno de 1903, Mary Anderson iba en un tranvía por Nueva York. Nevaba, y el chofer no veía nada.',
 'Cada tanto abría la ventana, sacaba el brazo y limpiaba el vidrio con la mano. A veces tenía que bajarse. Todos se congelaban y el tranvía iba lentísimo.',
 'A Mary se le ocurrió algo: un brazo con una tira de hule que el chofer moviera desde adentro, con una palanca.',
 'Lo patentó ese mismo año, el 10 de noviembre. Pero ninguna empresa se interesó, y la patente venció sin que ganara con ella.',
 'En 1922, una marca de autos empezó a poner limpiaparabrisas de serie en todos sus coches. Hoy no hay carro sin ellos. Mary tenía razón, solo que llegó temprano.'],
 'Patente del 10 de noviembre de 1903',[('Lemelson-MIT','https://lemelson.mit.edu/resources/mary-anderson'),('National Inventors Hall of Fame','https://www.invent.org/inductees/mary-anderson')])
h('platos',IN,'Se cansó de los platos despostillados e inventó la lavavajillas','Si nadie la iba a hacer, la haría ella',[
 'A Josephine Cochran le gustaba recibir visitas y tenía una vajilla muy fina. Después de cada cena aparecía un plato despostillado.',
 'Ya existían algunas máquinas para lavar trastes, pero tallaban o había que echarles agua hirviendo a mano. Ella pensó distinto: acomodar cada plato en su lugar y lavarlos con chorros de agua.',
 'Midió su vajilla, diseñó rejillas a la medida y consiguió un mecánico que la ayudara. La patente salió el 28 de diciembre de 1886.',
 'En las casas todavía no había suficiente agua caliente, así que se la vendió a hoteles y restaurantes.',
 'En la feria mundial de Chicago de 1893 había nueve de sus máquinas trabajando. Todavía hoy, los lavavajillas usan rejillas y agua a presión.'],
 'Nueve máquinas en la feria mundial de 1893',[('Oficina de Patentes de EE. UU.','https://www.uspto.gov/learning-and-resources/journeys-innovation/historical-stories/ill-do-it-myself'),('National Inventors Hall of Fame','https://www.invent.org/inductees/josephine-garis-cochran')])
h('mapa',LE,'El mapa que mentía para ayudarte','Está mal a propósito, y por eso funciona',[
 'El metro de Londres tenía un problema: su mapa era demasiado exacto. Las estaciones del centro quedaban amontonadas y las de las orillas, lejísimos.',
 'En 1931, Harry Beck estaba desempleado. Había trabajado dibujando esquemas eléctricos para el metro, y vio la red como si fuera un circuito.',
 'Si vas bajo tierra, pensó, no te importan las calles ni los kilómetros. Solo quieres saber dónde subirte, dónde cambiar y dónde bajarte.',
 'Hizo líneas rectas, colores claros y estaciones a la misma distancia. Se lo rechazaron por raro.',
 'En enero de 1933 lo imprimieron para probar, y a la gente le encantó. Desde entonces, los mapas de metro de medio mundo se parecen al suyo. El que usas tú, seguramente también.'],
 'Rechazado en 1931, un éxito en 1933',[('BBC Culture','https://www.bbc.com/culture/article/20150720-the-london-underground-map-the-design-that-shaped-a-city'),('Wikipedia',W+'Harry_Beck')])
h('chinampas',MX,'Las islas que se hicieron a mano','Daban hasta siete cosechas al año',[
 'Si vives sobre un lago, ¿dónde siembras? Los pueblos del Valle de México tuvieron una respuesta genial: haces tu propia tierra.',
 'Clavaban estacas en la parte poco profunda y las unían con varas, como un corral. Adentro iban echando lodo, plantas y tierra del fondo, hasta que salía del agua.',
 'Así nacían las chinampas: parcelas largas y angostas, con canales alrededor. No flotan, aunque muchos lo crean.',
 'Como el agua siempre estaba cerca y el lodo era muy fértil, podían dar hasta siete cosechas en un año.',
 'Todavía se siembra en Xochimilco. La UNESCO lo declaró Patrimonio Mundial. La próxima vez que vayas en trajinera, fíjate en las orillas: alguien hizo esa isla a mano.'],
 'Hasta 7 cosechas en un solo año',[('UNESCO','https://whc.unesco.org/en/list/412/'),('Wikipedia',W+'Chinampa')])
h('primer-ano',NA,'El país que se brincó un día para ganar el Año Nuevo','Ahora ahí empieza el año antes que en todos lados',[
 'Kiribati es un país de islitas regadas por el Pacífico. Tenía un problema curioso: la línea donde cambia la fecha lo partía en dos.',
 'Cuando en unas islas era lunes, en otras todavía era domingo. Ponerse de acuerdo para trabajar era un lío.',
 'La solución fue mover la línea. A finales de 1994, las islas del este se saltaron un día entero del calendario.',
 'Así, de ser de las últimas en cambiar de fecha, pasaron a ser las primeras. Una de ellas, donde salió uno de los primeros soles del año 2000, se rebautizó como Isla del Milenio.',
 'Este 31 de diciembre, cuando en México apenas estés planeando la cena, allá ya estarán celebrando.'],
 '14 horas adelante de la hora mundial',[('timeanddate.com','https://www.timeanddate.com/time/dateline.html'),('Wikipedia',W+'Line_Islands')])
h('ajolote',MX,'El animal que decidió no crecer','Vive en México y siempre parece bebé',[
 'Casi todas las salamandras empiezan en el agua con branquias, crecen, las pierden y salen a caminar. El ajolote se saltó esa parte.',
 'Se hace adulto, puede tener crías y vivir más de diez años sin dejar nunca su aspecto de bebé. Conserva hasta esas plumitas rosas a los lados de la cabeza: son sus branquias.',
 'Tiene otro talento: si pierde una pata, le vuelve a salir. Por eso lo estudian en laboratorios de todo el mundo.',
 'Su nombre viene del náhuatl. Cuenta la leyenda que el dios Xólotl se transformó en ajolote para esconderse.',
 'En libertad solo vive en lo que queda de los lagos de la Ciudad de México, y quedan muy pocos. Cuidar los canales de Xochimilco es cuidarlo a él.'],
 'Un adulto que nunca deja de parecer bebé',[('National Geographic','https://www.nationalgeographic.com/animals/amphibians/facts/axolotl'),('Wikipedia',W+'Axolotl')])
h('rompecabezas',JU,'El rompecabezas nació para aprender el mapa','Las primeras piezas no eran paisajes ni gatitos: eran países',[
 'Imagina que te toca estudiar geografía y te entregan una caja con Europa hecha pedazos. Así empezó uno de los juegos más tranquilos del mundo.',
 'En la década de 1760, en Londres, el grabador John Spilsbury pegó mapas sobre tablas delgadas de madera y las cortó siguiendo las fronteras. Cada pieza era un país o un condado.',
 'Les decía «mapas diseccionados», y eran para que los niños los volvieran a armar. Para acomodar bien cada pieza tenías que saber qué país iba junto a cuál. Jugando, te aprendías el mapa.',
 'La idea quizá no fue solo suya: una maestra francesa que vivía en Londres, madame de Beaumont, ya ofrecía mapas cortados en su escuela. Él fue quien los convirtió en negocio.',
 'Había hasta versión económica: el mismo mapa, pero sin el mar, costaba menos. Y aquellas piezas no se enganchaban entre sí. Un estornudo, y adiós Europa.'],
 'Cada pieza era un país o un condado',[('Biblioteca Bodleiana, Universidad de Oxford','https://blogs.bodleian.ox.ac.uk/maps/2025/04/11/piecing-the-map-together/'),('History Today','https://www.historytoday.com/archive/months-past/inventor-jigsaw-puzzle-dies'),('Wikipedia',W+'John_Spilsbury_(cartographer)')])
h('pez-circulos',NA,'El pez que dibuja círculos en la arena','Mide como tu mano y su obra, dos metros',[
 'En 1995, unos buzos encontraron algo rarísimo en el fondo del mar, al sur de Japón: un círculo enorme en la arena, con rayos parejitos, como dibujado con compás.',
 'Le pusieron «círculo misterioso». Pasaron 16 años sin que nadie supiera quién los hacía.',
 'En 2011 por fin cacharon al artista: un pez globo de unos 12 centímetros. El macho trabaja solo, nadando y moviendo las aletas para abrir surcos en la arena. Tarda de siete a nueve días en terminar un círculo de unos dos metros.',
 'Al final decora las crestas con pedacitos de concha y coral. ¿Para qué tanto esfuerzo? Es su nido, y también su carta de amor: si a la hembra le gusta, deja ahí los huevos, justo en el centro.',
 'Él se queda unos seis días cuidándolos. Y nunca vuelve a usar el mismo círculo: para la próxima, empieza otro desde cero.'],
 'Un pez de 12 centímetros, un círculo de 2 metros',[('Scientific Reports (Nature)','https://www.nature.com/articles/srep02106'),('Agencia de Turismo de Japón','https://www.mlit.go.jp/tagengo-db/en/R4-00486.html'),('Alert Diver','https://world.dan.org/alert-diver/article/japans-little-fish-with-a-big-heart/')])
h('carrito',IN,'El carrito del súper que nadie quería empujar','Su inventor tuvo que contratar gente para que lo usara',[
 'Hubo un tiempo en que ibas al súper con una canasta colgada del brazo. Cuando pesaba demasiado, se acababan las compras.',
 'Sylvan Goldman, dueño de tiendas en Oklahoma City, Estados Unidos, notó justo eso. En 1936 vio una silla plegable y se le ocurrió algo: ¿y si le ponía rueditas y una canasta encima?',
 'Los primeros intentos daban risa. Si chocaban con algo se doblaban solos, y en las vueltas se iban de lado. El 4 de junio de 1937 por fin estrenó los buenos… y casi nadie los tocó.',
 'Los hombres decían que ellos sí podían con su canasta. Y muchas mamás ya no querían empujar nada más: suficiente tenían con la carriola.',
 'Entonces Goldman contrató personas para que pasearan por la tienda, muy contentas, llenando su carrito. Al verlas, los demás se animaron. En pocas semanas ya se usaban en todas sus tiendas. ¿Y la rueda que se va chueca? Esa sigue esperando a su inventor.'],
 'Todo empezó con una silla plegable',[('Smithsonian Magazine','https://www.smithsonianmag.com/history/industrious-grocer-1930s-wanted-make-easier-customers-buy-more-just-needed-push-180987633/'),('History','https://www.history.com/articles/shopping-cart-inventor-sylvan-goldman-supermarkets')])

h('monedas',JU,'El videojuego que se descompuso de tan lleno','No tenía nada roto: ya no le cabían las monedas',[
 'En 1972, un ingeniero joven llamado Allan Alcorn entró a trabajar a una empresa nueva. Su jefe, Nolan Bushnell, le encargó un juego muy sencillo: dos rayitas, una pelotita y a rebotar. No le dijo la verdad: era solo un ejercicio para que practicara.',
 'Alcorn se lo tomó muy en serio. Hizo que la pelota fuera más rápido mientras más duraba el punto. Le salió tan divertido que la empresa decidió probarlo con gente de verdad.',
 'Metieron una tele en blanco y negro en una caja de madera, le pusieron una ranura para monedas y la dejaron en un local de Sunnyvale, California. Se llamaba Pong.',
 'A los pocos días les avisaron que la máquina ya no servía. Alcorn fue a revisarla, abrió la caja de las monedas… y ahí estaba la falla. Las monedas caían en un envase de leche, y el envase ya no podía con una más.',
 'No hubo que arreglar el juego, sino vaciarlo. Con los años se vendieron unas 35 mil máquinas. Nada mal para una tarea de práctica.'],
 'La falla era que ya no le cabían monedas',[('Museo de Historia de la Computación','https://www.computerhistory.org/revolution/computer-games/16/183'),('Museo de Historia de la Computación: 50 años','https://computerhistory.org/blog/50-years-of-fun-with-pong/'),('The Register','https://www.theregister.com/2012/03/05/pong_anniversary_al_alcorn/'),('Guinness World Records','https://www.guinnessworldrecords.com/news/2015/8/60/1972-first-commercially-successful-arcade-computer-game-392971')])

h('luciernagas',NA,'El bosque que se prende al mismo tiempo','En Tlaxcala, miles de luciérnagas se ponen de acuerdo',[
 'Cada verano, entre junio y agosto, pasa algo en los bosques de Nanacamilpa, Tlaxcala. Empieza a oscurecer, alrededor de las ocho y media de la noche, y de pronto aparece una lucecita. Luego otra. Luego miles.',
 'Lo increíble viene después: se coordinan. Brillan juntas, se apagan juntas y el bosque queda negro un momento. Luego, otra vez la ola de luz entre los árboles. Nadie dirige la orquesta; cada luciérnaga va ajustando su ritmo al de las demás.',
 'Los que vuelan son los machos. Las hembras no pueden volar: esperan abajo, entre las hierbas, y contestan con una luz más suave. Todo ese espectáculo es, en realidad, una conversación para encontrar pareja. Dura más o menos hora y media.',
 'En un rincón de ese bosque, Piedra Canteada, las familias vivían de cortar árboles. En 2011 empezaron a recibir visitantes que querían ver las luces. Les convino tanto que ahora cortan mucho menos y siembran pinos nuevos.',
 '¿Las reglas para entrar? Caminar por el sendero, hablar bajito y guardar la lámpara y el celular. Ahí, la única luz que importa es la de ellas.'],
 'Nadie las dirige, y aun así brillan juntas',[('National Geographic','https://www.nationalgeographic.com/animals/article/watch-how-mexican-fireflies-synchronize-light-shows'),('PeerJ: estudio de la luciérnaga de Tlaxcala','https://peerj.com/articles/10127'),('National Geographic: el pueblo de las luciérnagas','https://www.nationalgeographic.com/photography/article/firefly-fields-mexico-tourism-ecotourism'),('Associated Press','https://foxnews.com/world/ap-photos-mexican-farmers-using-fireflies-to-save-forest.amp')])

h('popote',IN,'El popote que aprendió a agacharse','Una niña, una malteada altísima y un papá con un tornillo',[
 'En los años treinta, Joseph Friedman estaba con su hija Judith en la fuente de sodas de su hermano, en San Francisco. Ella era chiquita, la malteada era altísima y el popote era un palito de papel bien derecho. No había manera de llegar.',
 'Si Judith doblaba el popote, se aplastaba y ya no pasaba nada. Si jalaba el vaso, la malteada podía acabar en la barra. Su papá la veía batallar, y se le ocurrió una idea rarísima.',
 'Metió un tornillo dentro del popote. Luego enrolló hilo dental por fuera, apretando el papel contra la rosca, hasta que quedaron marcados unos anillos. Sacó el tornillo, dobló el popote… y se agachó sin aplastarse, como un acordeón.',
 'En 1937 le dieron la patente. Buscó quién lo fabricara, pero no convenció a nadie. Así que tuvo que poner su propia empresa y pensar hasta en la máquina para hacerlo.',
 '¿Y quién lo compró primero? Los hospitales: servía muy bien para tomar agua sin levantarse de la cama. Años después llegó a las casas. La próxima vez que dobles uno, ya sabes: esas arruguitas nacieron de un tornillo.'],
 'Un tornillo, hilo dental y un papá con paciencia',[('Smithsonian Magazine','https://www.smithsonianmag.com/smart-news/why-appreciate-bendy-straw-180965014/'),('Invention & Technology','https://www.inventionandtech.com/node/86635'),('Saveur','https://www.saveur.com/bendy-straw-history/'),('Smithsonian: el popote del museo','https://www.smithsonianmag.com/smithsonian-institution/the-coolest-straw-i-ever-saw-at-american-history-100549624/')])
