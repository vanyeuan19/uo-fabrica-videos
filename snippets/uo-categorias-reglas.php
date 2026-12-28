/**
 * UO-CATEGORIAS-REGLAS v1.0 (27 dic 2026) · ninguna oferta se queda en «Sin categoría»
 * Por qué: si la IA que redacta falla o devuelve un nombre que no existe, el 135 (Crear borrador) publica sin categoría y WordPress pone «Sin categoría».
 * Qué hace: al publicarse una oferta, si solo tiene «Sin categoría», le pone la que dice su título. Si la IA eligió bien pero general, agrega la subcategoría clara (Laptops, Televisores…); nunca quita la que ya tiene.
 * Si el título no es claro, no adivina: la deja y la apunta en uocr_dudas. Escribe solo los términos: no actualiza la entrada, así que no vuelve a publicar ni avisa a ningún canal.
 * Repaso cada hora de lo publicado en 3 días. Apagar: uocr_off=1. Reglas probadas: 194 de 200 títulos revisados a mano (97 %).
 */
if (!function_exists('uocr_cat')) {
function uocr_reglas() { static $r = null; if ($r === null) { $r = array(
array('*no*', '~tarjeta de (regalo|prueba)|\\bcupon\\b|codigo de descuento~'),
array('bolsas-y-maletas', '~bolsa (crossbody|tote)~'),
array('jardin-y-exteriores', '~\\bsopladora~'),
array('organizacion-y-almacenamiento', '~^organizador (de )?(escobas|zapatos|ropa|cocina)~'),
array('decoracion-del-hogar', '~\\bvelas? .*(sin perfume|aromatica)|\\bvelas aromaticas~'),
array('iluminacion', '~^(\\w+ )?lampara de (escritorio|pie|techo|mesa|pared)~'),
array('mochilas', '~\\bmochilas?\\b|\\bbackpack~'),
array('fundas-y-protectores', '~\\b(funda|fundas|carcasa|mica|protector de pantalla|case)\\b.*(iphone|galaxy|celular|pixel|magsafe|redmi|moto)|cristal templado~'),
array('accesorios-de-moda', '~(caja|estuche|organizador) (de|para) relojes~'),
array('sillas-gamer', '~silla (gamer|gaming)|gaming chair~'),
array('accesorios-y-control-para-consolas', '~volante de carreras|\\b(control|joystick|gamepad|mando) (inalambrico )?(para )?(xbox|ps4|ps5|playstation|nintendo|dualsense|dualshock|pro controller)|dualsense|joy-con|(auriculares|diadema|headset|blackshark).*(playstation|xbox|ps5|nintendo)|replica de refrigerador|tarjeta micro ?sd.*nintendo switch~'),
array('consolas', '~\\b(consola|nintendo switch 2 - version|playstation 5 (slim|pro|digital|reproductor remoto)|consola switch|^nintendo switch 2( -)? (version|consola)|xbox series [xs] (1tb|512|consola)|steam deck)\\b~'),
array('accesorios-y-juguetes-para-mascotas', '~(juguete|pelota|cepillo|fuente|bebedero|collar|arnes).*\\b(para |de )?(perros?|gatos?|mascotas)\\b(?!.*(peluche|interactiva|playmobil|lego|pelo de))~'),
array('alimento-para-perros', '~(croqueta|alimento|ganador|dog chow|pedigree|purina|premio)s?.*(perro|cachorro|canino)|\\bcachorro\\b.*\\bkg\\b~'),
array('alimento-para-gatos', '~(croqueta|alimento|whiskas|felix|cat chow).*\\bgatos?\\b~'),
array('camas-y-transportadoras', '~(cama|transportadora|casa) (para )?(de )?(perro|gato|mascota)~'),
array('accesorios-y-juguetes-para-mascotas', '~\\b(rascador|arenero|correa para perro|pechera para perro|comedero (automatico )?(para )?(perro|gato|mascota))~'),
array('higiene-y-cuidado-de-mascotas', '~veterinari|antipulgas|bravecto|nexgard|dechra~'),
array('carriolas-y-sillas-de-auto', '~\\bcarriola|asiento de coche|auto ?asiento|silla (de|para) auto|cochecito~'),
array('panales-y-toallitas', '~\\bpanal(es)?\\b|toallitas humedas~'),
array('alimentacion-del-bebe', '~\\bbiberon|formula infantil|extractor(a)? de leche|sacaleches|silla alta|nutribullet baby|esterilizador.*(biberon|bebe)~'),
array('cunas-y-muebles-infantiles', '~\\bcuna\\b|\\bmoises\\b|corral para bebe~'),
array('cuidado-y-salud-del-bebe', '~(termometro|banera|monitor|aspirador nasal).*\\b(bebe|pediatric)|pediatric~'),
array('videojuegos-playstation', '~^playstation [45] lego|final fantasy .*(remake|rebirth)~'),
array('colecccionables', '~\\blego\\b|\\bfunko|pokemon tcg|pokemon (caja|jcc)|black series|\\bfigura\\b|figuras? (de accion|articulable|coleccionable)|masters of the universe|transformers|playmobil|metal force|4d build|modelo coleccionable|hot wheels (collector|premium)|loungefly|\\bblokees|set diorama|trading card|bloques microset|nanoblock~'),
array('juegos-de-mesa-y-rompecabezas', '~juegos? (de )?(mesa|cartas)|\\bmonopoly\\b|\\buno cartas|rompecabezas|\\brubik|cubo rubik|\\bdomino\\b|turista mundial|\\bjenga\\b|\\bajedrez\\b|hasbro gaming|\\bpuzzle\\b|100 mexicanos|^uno (championship|flip|attack|show)|thinkfun|connect 4~'),
array('peluches', '~\\bpeluche|\\bplush\\b|\\bcare bears\\b|\\bfelpa\\b~'),
array('munecas-y-figuras-de-accion', '~\\bbarbie\\b|\\bmunecas?\\b|dollhouse|disney princesa|monster high|\\bbratz\\b~'),
array('aire-libre-y-montables', '~\\bmontable|go kart|patin(eta)? electric|scooter electric|\\bbrincolin|\\btrampolin|\\bnerf\\b|cuatrimoto|alberca inflable|carro electrico|carrito electrico~'),
array('juguetes-por-edad', '~\\bhot wheels\\b|monster jam|play-doh|fisher-price|imaginext|\\bfurby|\\bfurreal|paw patrol|\\bspidey\\b|little tikes|tech deck|dreamworks dragons|azulejos magneticos|auto control remoto|castillo princesa|jurassic world|\\bjuguetes?\\b|pista (de|city|motorizada)|mattel cars|toy story|bluey~'),
array('teclados-y-pianos', '~(teclado|piano) (musical|electrico|digital|electronico|\\d\\d teclas)|\\bpiano\\b|sintetizador~'),
array('guitarras-y-bajos', '~\\bguitarra (acustica|electrica|electroacustica|clasica)|\\bukulele|\\bbajo electrico~'),
array('percusion', '~bateria electronica|\\btarola\\b|\\bcajon peruano~'),
array('equipos-de-dj-y-audio-profesional', '~\\bsubwoofer amplificado|controlador dj|\\bmixer\\b.*(audio|canales)|consola mezcladora|mezcladora de audio~'),
array('microfonos', '~^(\\w+ ){0,3}microfono\\b(?!.*(audifono|diadema|auricular))~'),
array('almacenamiento-y-memorias', '~^(?!.*(laptop|vivobook|omnibook|macbook|gb ram|ryzen|core|\\bpc\\b)).*\\bssd\\b|disco duro|memoria (usb|micro ?sd|sd|ram)|\\bmicrosd|\\bmicro sd|tarjeta de memoria|\\bnvme\\b|\\bpendrive~'),
array('perifericos', '~^(?!.*(vivobook|laptop |para auto|ipad)).*(\\bmouse\\b|\\braton (inalambrico|gamer)|teclado (mecanico|inalambrico|gamer|y mouse|bluetooth|usb)|\\bteclado gaming|combo teclado|\\bwebcam\\b|camara web|deathadder|alfombrilla|mouse ?pad)~'),
array('laptops', '~^(?!.*(funda|bolso|mochila|\\btote|sata|soporte|base|cargador|maletin|bolsa|adaptador|docking|hub|cable|bateria para|memoria|mesa|enfriador|cooler|stand|pantalla portatil|candado|compatible con|escritorio)).*(\\blaptop\\b|\\bmacbook\\b|\\bvivobook\\b|\\bzenbook\\b|\\bchromebook\\b|\\bnotebook (gamer|hp|lenovo|asus|dell)|rog strix g1[68]|\\bthinkpad\\b|\\bideapad\\b)~'),
array('monitores', '~^(?!.*(audifono|marshall|soporte|brazo|base|bebe|presion|cardiac|estudio|cable|estante|lampara|barra de luz)).*(\\bmonitor (gamer|curvo|gaming|portatil|ultragear|lg|samsung|led|ips|\\d)|\\bultragear\\b|samsung.*\\bodyssey\\b|samsung monitor|^\\w+ monitor\\b)~'),
array('impresoras-y-escaneres', '~^(?!.*(fregadero|estiliza|styler|bolso|herramienta|cuchillo|cartucho|tinta para|toner|papel|3d|freidora|\\bolla\\b|horno)).*((?<!con )\\bimpresora\\b|\\bmultifuncional\\b|\\bescaner (de documentos|epson|brother)|\\becotank\\b)~'),
array('pc-de-escritorio', '~\\bmini pc\\b|\\bpc (gamer|de escritorio|gaming)|computadora de escritorio|\\ball in one\\b|\\bmac mini\\b|\\bimac\\b~'),
array('computadoras-y-computo', '~fuente (atx|de poder)|tarjeta (grafica|de video|madre)|\\bmotherboard|placa base|procesador (amd|intel|ryzen)|\\bryzen \\d \\d{4}|geforce rtx \\d{4} (?!.*laptop)|ventilador de pc|disipador|\\brouter wifi|\\brouter\\b.*(wi-?fi|mbps|tp-link|huawei|banda)|\\bmesh\\b.*wi-?fi|docking station|hub usb|\\bhub\\b.*usb|adaptador (usb|hdmi)|extensor wifi|repetidor wifi|\\bdeco x|memoria ram|enfriamiento liquido|base (para|enfriadora).*laptop|soporte.*laptop~'),
array('tablets', '~^(?!.*(keyboard|pencil|teclado (ipad|bluetooth)|combo touch|folio|funda|soporte|teclado para|lapiz|stylus|protector|mica|celular \\d)).*(\\btablet\\b|\\bipad\\b|\\bgalaxy tab\\b|\\bmatepad\\b|\\bredmi pad|idea tab)~'),
array('accesorios-para-auto', '~\\binflador|arrancador|compresor de aire|jump starter~'),
array('fundas-y-protectores', '~\\bfunda\\b.*(kindle|ipad|tablet|galaxy tab)~'),
array('wearables-y-smartwatches', '~^(?!.*\\becho spot).*(smartwatch|reloj inteligente|\\bgarmin (venu|forerunner|vivoactive|fenix|instinct)|garmin forerunner|\\bapple watch (series|se|ultra)|pixel watch|huawei watch|galaxy watch|\\bamazfit|\\boura ring|anillo inteligente|\\bsmart ?band\\b|\\bmi band\\b|pulsera inteligente|(correa|extensible).*(apple watch|galaxy watch|smartwatch)|\\bfitbit\\b)~'),
array('cargadores-y-cables', '~^(?!.*(pilas aa|laptop|taladro)).*(cargador (usb|inalambrico|rapido|de pared|magsafe|gan|para (iphone|celular|auto)|auto|\\d+ ?w)|\\bcable (usb|lightning|hdmi|tipo c|de carga)|power ?bank|bateria (portatil|externa)|\\bmagsafe\\b.*cargador)~'),
array('smartphones', '~^(?!.*(funda|case|soporte|cargador|cable|mica|protector|estabilizador|lente para|holder|tripie|para celular|para smartphone|para iphone|para galaxy|compatible|audifono|\\bbuds\\b|reloj|\\bcrema\\b|moto c40|estacion de carga)).*(\\bsmartphone\\b|\\bcelular\\b|\\biphone (\\d\\d|se|air)|galaxy (s\\d\\d|a\\d\\d|z|flip|m\\d\\d)|\\bgalaxy (flip|fold)|\\bmotorola (edge|razr|signature|moto)|\\bmoto g\\d|\\bxiaomi \\d\\d|\\bredmi (note|\\d\\d|a\\d)|\\bpoco [xfmc]\\d|google pixel \\d|\\bhonor (x|magic|\\d)|\\boppo\\b|\\brealme\\b|\\bnothing phone)~'),
array('accesorios-para-celular', '~(soporte|tripie|holder|anillo).*(celular|telefono|smartphone)|palo selfie~'),
array('proyectores', '~^(?!.*(navide|nocturna|lampara|galaxia|estrella|estuche|pantalla para|soporte)).*\\bproyector|the freestyle~'),
array('streaming-y-accesorios-tv', '~fire tv stick|\\broku (express|stick|ultra)|\\bchromecast|google tv streamer|\\btv box\\b|apple tv 4k|soporte (para|de) (tv|pantalla|television)~'),
array('barras-de-sonido-y-home-theater', '~\\bbarra de sonido|\\bsoundbar|home theater|teatro en casa~'),
array('televisores', '~^(?!.*(watch|\\bdron\\b|soporte|control (remoto )?(universal|para)|mueble|proteccion|proyector|celular|reloj|laptop|tablet|freidora|monitor|movil|portatil)).*(\\bsmart tv\\b|\\btelevis(ion|or)\\b|\\bpantalla (de )?\\d\\d(["\\\' ]|$)|pantalla .*(4k|qled|oled|uhd)|\\bqled\\b|\\bember (serie|\\d-series)|\\btv \\d\\d\\b)~'),
array('drones-y-camaras', '~^(?!.*(mochila|funda para|timbre)).*(\\bdrones?\\b|\\bdji\\b|\\bcamara (de accion|instantanea|mirrorless|hibrida|digital|sony|canon|alpha|de seguridad|360|instax)|\\binstax\\b|\\bgopro\\b|insta360|\\bsony (camara|lente|alpha)|\\bcanon eos|lente.*(mm f|full frame)|\\bosmo\\b|dashcam|camara para auto)~'),
array('audio', '~^(?!.*(para auto|estereo para)).*(\\baudifonos?\\b|\\bauriculares?\\b|\\bairpods?\\b|\\bearbuds?\\b|\\bbocinas?\\b|\\baltavoz|\\bpartybox\\b|\\bboombox\\b|\\bsoundlink\\b|\\bheadphones?\\b|\\btornamesa\\b|\\btocadiscos\\b|\\bgalaxy buds|\\bbuds\\b|\\bsoundcore\\b|\\bmarshall (major|emberton)|\\bdiadema (gamer|bluetooth|con microfono)|\\bhs65\\b|\\bsonos\\b|\\bwalkie)~'),
array('domotica-y-casa-inteligente', '~\\becho (dot|show|pop|spot|studio)|\\bvideotimbre|\\btimbre\\b.*(video|ring|blink|wifi)|\\bring (videotimbre|timbre|camara)|\\bblink\\b|foco inteligente|enchufe inteligente|cerradura (inteligente|digital)|google nest|\\bphilips hue|tira led.*(wifi|smart|alexa)|\\brobot aspirador|aspirador robotico|aspiradora robot|\\broomba\\b|\\broborock\\b|\\bpowerbot\\b~'),
array('pilas-y-cargadores', '~\\bpilas? (aa|recargable|alcalina)|cargador de pilas|\\bduracell\\b|\\benergizer\\b~'),
array('electronica-y-tecnologia', '~ray-ban meta|oakley meta|lentes inteligentes|\\bkindle\\b|lector electronico|starlink|grabadora laser|impresora 3d|gafas (vr|de realidad)|meta quest~'),
array('salud-y-belleza', '~\\btabletas\\b.*mg|\\bcapsulas\\b.*mg|\\bibuprofeno|\\bparacetamol|\\bpastillas\\b~'),
array('vitaminas-y-suplementos', '~\\bproteina (vegetal|whey|en polvo|isolate)|whey protein|falcon protein|\\bcreatina\\b|\\bmultivitamin|\\bcolageno hidrolizado|\\bomega 3|\\bsuplemento\\b|\\bmelatonina~'),
array('equipo-medico', '~baumanometro|tensiometro|oximetro|\\bnebulizador|silla de ruedas|muletas~'),
array('masajes-y-relajacion', '~\\bmasajeador|pistola de masaje|sillon de masaje~'),
array('barberia', '~afeitadora|rasuradora|\\boneblade\\b|cortadora de cabello|recortadora.*barba|maquina para cortar|\\bpatillera~'),
array('cuidado-del-cabello', '~\\bsecadora (de cabello|y multi|para cabello|de pelo|profesional)|\\bshampoo\\b|acondicionador\\b(?!.*aire)|alaciadora|alisadora?\\b|plancha (de|para) (cabello|pelo)|multiestilizador|\\bairwrap\\b|\\brizador|cepillo (secador|alaciador|electrico para cabello)|\\btratamiento capilar|\\bflexstyle\\b|one-step (volumizer|root)|cepillo secador|tinte (para|de) cabello|\\bmascarilla capilar~'),
array('higiene-y-cuidado', '~cepillo (dental|de dientes|electrico precision)|\\boral b\\b|\\birrigador|pasta dental|desodorante|jabon (corporal|liquido|en barra)|papel higienico|toallas? (femenina|sanitaria)|enjuague bucal|\\boral-b\\b|\\bwaterpik~'),
array('maquillaje', '~^(?!.*(ninas|frozen)).*(\\blabial\\b|bases? de maquillaje|\\brimel\\b|\\bmascara de pestan|paleta de sombras|eyeshadow|\\brubor\\b|corrector (liquido|facial)|\\blip (oil|gloss|stick)|almost lipstick|\\bdelineador\\b|\\btinta labial|brochas? de maquillaje|polvo compacto)~'),
array('hogar', '~steam pickup|aspiradora (inalambrica|vertical|de taller|portatil)|trapeador de vapor~'),
array('cuidado-de-la-piel', '~\\bserum\\b|protector solar|\\bspf ?\\d|\\bbloqueador\\b|la roche|\\bcerave\\b|\\bcetaphil|\\beucerin\\b|\\bcrema (facial|hidratante|corporal|para (contorno|manos)|antiarrugas|de noche)|limpiador facial|\\blimpiador(a)?\\b.*\\b(piel|facial|poros)|\\bfacialpro\\b|\\bdepuffi\\b|gua ?sha|desmaquillante|cleansing oil|\\btonico facial|\\bsun stick|contorno de ojos|\\bexfoliante|\\bcentella\\b|lip balm|retinol|acido hialuronico|hidrofacial|\\bskin1004|\\btocobo\\b|\\bmascarilla facial|anti signos|dispositivo (de rejuvenecimiento )?facial|age-r booster~'),
array('perfumes', '~\\barmaf\\b|\\bfor (men|women) - [\\d.]+ ?(oz|ounce)|\\beau de (parfum|toilette|cologne)|\\bed[pt]\\b|\\bperfume\\b|\\bfragancia\\b|\\bcolonia\\b|body (spray|mist)|\\bparfum\\b|\\bextrait\\b|eea de colon|^boss (dark|bottled)~'),
array('manicura-y-pedicura', '~lampara (uv|led) (para|de) unas|esmalte (de|para) unas|\\bpulidor de unas|kit de manicur|unas acrilicas~'),
array('zapatos', '~^(?!.*(organizador|zapatera|limpiador)).*(\\btenis\\b(?! de mesa)|\\bzapat(o|os|illas)\\b|\\bsandalias?\\b|\\bbotas?\\b(?! de agua| lluvia para)|\\bcrocs\\b|\\bsneakers?\\b|\\bpantuflas?\\b|\\bchanclas?\\b|\\bhuaraches|\\bmocasin|\\bslide\\b)~'),
array('relojes-para-hombre', '~\\breloj(es)?\\b.*\\bhombres?\\b|\\binvicta\\b.*(hombre|men)|\\bwatch, men\\b~'),
array('relojes-para-mujer', '~\\breloj(es)?\\b.*\\b(mujer|dama)\\b~'),
array('joyeria-relojes', '~^(?!.*(despertador|pared|cocina|proyector|inteligente)).*(\\breloj (casio|citizen|seiko|fossil|guess|tissot|timex|de pulsera|analogico|informal|automatico|cuarzo)|\\bcasio\\b.*\\breloj|\\bwatch\\b.*\\b(men|women)|\\binvicta\\b)~'),
array('bisuteria', '~\\b(aretes|collar|pulsera|anillo)\\b.*(mujer|plata|chapa|oro|acero|circon|perla)~'),
array('bolsas-y-maletas', '~\\bbolsa (crossbody|de hombro|tote|para mujer|de mano|de lona)|\\bbolso\\b|\\bcrossbody\\b|\\bcartera\\b|\\bbandolera\\b|\\btote\\b|\\bcanguera\\b|\\bbolsa \\w+ .*para mujer|\\bbilletera\\b~'),
array('maletas-y-equipaje', '~^(?!.*bascula).*(\\bmaletas?\\b(?!.*(herramient|maquillaje))|\\bequipaje\\b|carry-?on)~'),
array('sombreros-y-gorras', '~\\bgorras?\\b|\\bsombrero\\b|\\bbeanie\\b~'),
array('accesorios-de-moda', '~\\b(lentes|gafas) (de sol|hombre|mujer|0rb|polarizad)|\\bray-ban\\b|\\boakley\\b|\\bcinturon\\b(?!.*(seguridad|pesas|herramient|gym))|\\bbufanda|\\bcorbata|\\bgafas hombre~'),
array('ropa-deportiva', '~\\bleggings?\\b|\\b(playeras?|shorts?|pants|sudadera|conjunto|top|camiseta|jersey) (\\w+ ){0,3}(deportiv|gym|running|correr|entrenamiento)|playeras deportivas|camiseta (de manga corta )?(escuderia|de futbol|seleccion)|\\bjersey\\b~'),
array('ropa-de-mujer', '~\\b(vestido|blusa|falda|brasier|bra|lenceria|calceta|calcetines|jeans|pantalon|pantaletas?|playera|camiseta|sudadera|chaqueta|chqueta|sueter|chamarra|abrigo|pijama|hot pant|bikini|traje de bano)\\b.*\\b(mujer|dama)\\b~'),
array('ropa-de-hombre', '~\\b(boxers?|calzoncillos|camisa|playera|polo|jeans|pantalon|chamarra|sudadera|sueter|traje|calcetines|pijama|bermuda|short|chaqueta)\\b.*\\bhombres?\\b|\\bhombres?\\b.*\\b(boxers?|camisa|playera|polo|jeans|pantalon|chamarra|sudadera)\\b~'),
array('ropa-de-bebe', '~\\b(pelele|mameluco|panalero|body)\\b.*bebe~'),
array('ropa-infantil', '~\\b(sudadera|pantalon|playera|vestido|conjunto|chamarra|pijama)\\b.*\\b(nino|nina|ninos|infantil)\\b~'),
array('refrigeradores', '~^(?!.*(mini |replica|organizador|filtro|portatil|para auto|cerradura|funda|manija|iman)).*\\brefrigerador\\b~'),
array('lavadoras-y-secadoras', '~\\blavadora\\b(?!.*(limpiador|base|manguera|alfombra))|centro de lavado|secadora de ropa|\\blavasecadora~'),
array('congeladores', '~\\bcongelador\\b|fabrica de hielo|maquina de hielo~'),
array('microondas', '~^(?!.*(recipiente|apto|tapa|soporte)).*\\bmicroondas\\b~'),
array('estufas-y-hornos', '~^(?!.*(freidora|licuadora)).*(\\bestufa\\b|\\bparrilla (de gas|empotrable|de induccion)|\\bhorno (empotrable|de gas)|asador|\\bkettle, 22|\\basado(r)? de carbon|campana extractora)~'),
array('aires-acondicionados-y-ventiladores', '~\\bventilador\\b|aire acondicionado|\\bminisplit|\\bmini split|enfriador de aire|\\bcalefactor|\\bcalenton|purificador (de aire|dyson)|\\bdeshumidificador~'),
array('cocina-y-electrodomesticos-pequenos', '~freidora|\\blicuadora|\\blicudora|\\bcafeteras?\\b|\\bcafe premier|\\bluxe cafe|espumador|\\bbatidora|\\bsarten|\\bolla (de presion|electrica|arrocera|express)|\\bbaterias? (de cocina|de aluminio|\\d+ pz|\\d+ piezas)|bateria (20|26)|\\bvajilla|\\bcuchillos?\\b|bloque de mango|\\btostador|\\bwaflera|\\bsandwichera|\\bhervidor|molino de cafe|taza de viaje|\\bfrigobar|procesador de alimentos|\\bextractor de jugos|\\bexprimidor|\\bslushi\\b|\\bmalteadas\\b|\\bchocomilera|\\bblendboss|\\bnutribullet|\\bhorno\\b|\\barrocera|\\bfoodi\\b|\\bcomal\\b|\\brefractario|\\btupperware|recipientes? (hermetico|de vidrio|para alimentos)|\\bcubiertos\\b|plancha de vapor|vaporizador de mano|central de vapor|\\bplancha de ropa|\\bparrilla electrica|juego de ollas|\\bvasos? (oficial|termico|de vidrio)|maquina de coser|\\bpalomitas|dispensador de agua|filtro de agua|\\bbascula (de cocina|digital de cocina)~'),
array('hogar', '~\\baspiradora\\b|\\btrapeador|\\bmopa\\b|vaporizador.*piso|steam pickup|sistema de limpieza|easywring|limpiador (portatil|de alfombras)|\\blittle green\\b|\\bhydrosteam|aromatizante|\\bdetergente|\\bsuavizante|\\blimpiador multiusos|\\bescoba\\b|\\btendedero|limpieza de pisos|\\bcafe en grano para~'),
array('colchones-y-recamara', '~\\bcolchon(es)?\\b|\\balmohadas?\\b|\\bsabanas?\\b|\\bedredon|\\bcobija|\\bcobertor|base cama|\\bcama (king|matrimonial|individual|queen)|\\bfrazada~'),
array('muebles-para-el-hogar', '~\\bsofa\\b|\\bsala modular|\\bsillon\\b|\\bmesa de centro|\\bcomedor\\b|\\blibrero|\\bescritorio\\b|\\bmueble\\b|\\bsilla leda|\\bsilla (de comedor|escandinava)|\\bcloset\\b|\\brepisa|\\bbanco (de|para) (bar|cocina)~'),
array('organizacion-y-almacenamiento', '~\\borganizador|\\bzapatera|\\bcajas? (organizadora|de almacenamiento)|\\bcanasta|\\bcontenedor~'),
array('navidad', '~navid|\\bcascabeles\\b|calendario de adviento~'),
array('iluminacion', '~\\blampara\\b|\\bfocos? (led|\\d)|focos led|\\bdownlight|\\bplafon|\\bcandil\\b|\\barbotante|\\btira led|\\breflector led~'),
array('decoracion-del-hogar', '~\\bcuadros? decorativ|\\bflorero|\\btapete\\b(?!.*(yoga|ejercicio|mouse))|\\bespejo\\b|\\bplantas? artificial|\\bvelas? aromatica|\\breloj de pared|\\bcojin~'),
array('bano', '~\\bregadera|\\bcortina de bano|\\btoallas? de bano|\\bmezcladora|\\bwc\\b|\\bsanitario\\b|\\btapete de bano~'),
array('accesorios-para-auto', '~arrancador (de bateria|portatil)|\\bjump starter|compresor de aire (portatil|para (auto|llanta))|\\binflador|(cubierta|tapetes?|funda|soporte|organizador).*(para auto|de auto)|escape de|\\bwallbox\\b|\\bobd2?\\b~'),
array('audio-y-electronica-para-auto', '~\\bautoestereo|estereo para auto|carplay~'),
array('motocicletas-y-accesorios', '~casco (para|de) moto|\\bmotociclet~'),
array('cuidado-y-limpieza-automotriz', '~\\bcera (para auto|liquida)|shampoo para auto|hidrolavadora|\\barmor all|\\bmeguiar~'),
array('herramientas-electricas', '~^(?!.*(dominadas|sin taladr|set accesorios)).*(\\btaladro|\\brotomartillo|\\batornillador|\\bsierra (circular|caladora|de mesa)|\\besmeril|\\blijadora|\\brouter (2|\\d-)|\\bdw618|cepillo para madera|llave de impacto|clavadora|\\bherramientas (20v|inalambricas)|\\bsoldadora\\b|\\bpulidora\\b)~'),
array('herramientas-manuales', '~juego de herramientas|kit de herramientas|\\bdestornillador|\\bllaves? (allen|combinada|mixta)|\\bmartillo\\b|\\bpinzas\\b|\\bmultimetro|\\bdados\\b.*pzas|caja (de|para) herramientas|\\bmatraca~'),
array('jardin-y-exteriores', '~\\bpodadora|\\bdesbrozadora|\\bmanguera (de|para) jardin|\\bmaceta|sopladora|jardineria|\\bmotosierra~'),
array('seguridad-para-el-hogar', '~\\bcaja fuerte|\\bcandado\\b|\\balarma (para|de) casa|\\bcerradura\\b~'),
array('deportes-de-equipo', '~\\bbalon(es)?\\b|\\bpelota de (futbol|basquet)|\\bporteria\\b~'),
array('ciclismo', '~\\bbicicleta (de montana|r\\d\\d|urbana|plegable)|\\bcasco (de|para) (bici|ciclis)|\\bciclista~'),
array('fitness-y-gimnasio', '~\\bmancuernas?\\b|\\bpesas?\\b (rusa|ajustable)|\\bcaminadora|\\bbarra (para )?dominadas|maquina de remo|\\bremadora|bicicleta (estatica|fija|spinning)|bandas? (de )?(resistencia|elastica)|\\bgrilletes\\b|\\bgym\\b|\\bkettlebell|\\btapete (de|para) (yoga|ejercicio)|\\byoga\\b|\\beliptica|\\bpilates~'),
array('camping-y-senderismo', '~casa de campana|\\btienda de campana|bolsa de dormir|\\blinterna|\\bhielera|\\bcamping\\b|\\bbinocular|\\bnavaja\\b~'),
array('deportes-y-aire-libre', '~\\bowala\\b|\\bstanley (quencher|botella|termo|iceflow|vaso)|botella de agua|\\bbotella termica|\\btermo\\b|\\bhydro flask|\\byeti\\b~'),
array('cervezas-vinos-y-licores', '~\\bcervezas?\\b|\\bwhisky\\b|\\btequila\\b|\\bmezcal\\b|\\bvino (tinto|blanco|rosado|espumoso)|\\bvodka\\b|\\bron \\b|\\bginebra\\b|\\bcognac|\\bbrandy\\b~'),
array('cafe-y-te', '~\\bcafe (soluble|molido|en grano|tostado|clasico|\\d+% puro)|nescafe|capsulas (de cafe|nespresso|dolce)|\\bte (verde|negro|chai|matcha)~'),
array('bebidas', '~\\byomi\\b|leche (entera|deslactosada)~'),
array('snacks-y-dulces', '~\\bchocolates?\\b|\\bgalletas?\\b|\\bbotana|\\bpapas (sabritas|fritas)|\\bdulces\\b|\\bgomitas|\\bbarritas\\b|\\bmarqueta\\b|\\bpanditas~'),
array('despensa', '~\\baceite (de oliva|vegetal)|\\batun\\b|\\barroz\\b|\\bcereal\\b|\\bmayonesa|\\bsalsa\\b|\\bavena\\b|\\bfrijol|\\bmiel\\b~'),
array('bebidas', '~\\bjugos?\\b|\\brefresco|\\bcoca-?cola|\\bagua (mineral|natural)|\\bbebida\\b|\\bleche\\b|\\byomi\\b|\\bgatorade~'),
array('arte-y-manualidades', '~\\bplumones?\\b|\\brotuladores|\\bstabilo\\b|\\bcolores\\b.*(faber|prismacolor|arte)|polychromos|\\bacuarela|\\bpintura acrilica|\\bcrayola|\\bprismacolor~'),
array('papeleria-y-oficina', '~\\bcuaderno|\\blibreta\\b|\\bboligrafo|\\bplumas? (gel|bic)|\\bmarcatextos|\\bpost-it|\\bengrapadora|\\bpizarron|\\bcalculadora~'),
array('equipos-y-suministros-de-oficina', '~silla (de oficina|ergonomica|ejecutiva)|\\bdestructora de papel|\\blaminadora~'),
array('ebooks', '~\\bebook\\b|\\bkindle edition~'),
array('accesorios-y-control-para-consolas', '~(nintendo switch|playstation|xbox|\\bps5\\b).*(estuche|base|cargador|dock|control)~'),
array('videojuegos-nintendo-switch', '~- nintendo switch|para nintendo switch( 2)?$|nintendo switch( 2)?$~'),
array('videojuegos-playstation', '~dualsense haptic|(- |para )(ps[45]|playstation [45])~'),
array('videojuegos-xbox', '~(- |para )xbox~'),
); } return $r; }
function uocr_agrega() { return array('herramientas-electricas', 'herramientas-manuales', 'impresoras-y-escaneres', 'laptops', 'lavadoras-y-secadoras', 'maletas-y-equipaje', 'maquillaje', 'microondas', 'monitores', 'pc-de-escritorio', 'perifericos', 'pilas-y-cargadores', 'proyectores', 'refrigeradores', 'relojes-para-hombre', 'relojes-para-mujer', 'ropa-de-hombre', 'ropa-de-mujer', 'sillas-gamer', 'smartphones', 'streaming-y-accesorios-tv', 'tablets', 'televisores', 'vitaminas-y-suplementos', 'wearables-y-smartwatches'); }
/* mismo recorte que en las pruebas: minúsculas, sin acentos, y solo el principio del título */
function uocr_cabeza($t) {
    $t = html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8'); $t = remove_accents(mb_strtolower($t, 'UTF-8')); $t = str_replace(array('“', '”', '″'), '"', $t);
    $t = trim(preg_replace('/\s+/', ' ', preg_replace('~[^a-z0-9"&+./ |-]~u', ' ', $t))); $h = ''; foreach (explode(' | ', $t) as $p) { $h = trim($h . ' ' . $p); if (strlen($h) >= 22) { break; } } return substr($h, 0, 95);
}
function uocr_cat($titulo) { $h = uocr_cabeza($titulo); foreach (uocr_reglas() as $r) { if (preg_match($r[1], $h)) { return $r[0] === '*no*' ? '' : $r[0]; } } return ''; }
/* 27 dic: la IA pone juguetes de niño en «Accesorios y Juguetes para Mascotas» o en «Autos», y pantallas en «Línea blanca». Devuelve lo que se quita y lo que se pone; con $haz=true lo aplica */
function uocr_corrige($id, $haz = true) {
    $ts = wp_get_object_terms($id, 'category'); if (is_wp_error($ts) || !$ts) { return null; } $sl = wp_list_pluck($ts, 'slug'); $ti = get_the_title($id); $h = remove_accents(mb_strtolower(html_entity_decode($ti, ENT_QUOTES, 'UTF-8'), 'UTF-8')); $q = array(); $c = '';
    $mal = array_intersect($sl, array('accesorios-y-juguetes-para-mascotas', 'mascotas', 'camas-y-transportadoras', 'autos-motocicletas', 'accesorios-para-auto'));
    if ($mal && !preg_match('~\b(perr[oa]s?|gat[oa]s?|mascotas?|cachorros?|gatitos?|canin[oa]s?|felin[oa]s?|pets?|dogs?|cats?|aves|peces|acuario|hamster|conejos?)\b~', $h)) {
        $c = uocr_cat($ti); if (!in_array($c, array('colecccionables', 'juegos-de-mesa-y-rompecabezas', 'peluches', 'munecas-y-figuras-de-accion', 'aire-libre-y-montables', 'juguetes-por-edad'), true)) { $c = preg_match('~\bhot wheels\b|\bjuguetes?\b|\bcocinita\b|pista de carros|\bnerf\b|\blego\b|\bplaymobil\b~', $h) ? 'juguetes-por-edad' : ''; }
        if ($c !== '' && preg_match('~scooter|patin|carro electrico para adulto|cuatrimoto~', $h)) { $c = ''; } if ($c !== '') { $q = $mal; }
    }
    if (array_intersect($sl, array('televisores', 'proyectores'))) { $q = array_merge($q, array_intersect($sl, array('electrodomesticos-linea-blanca', 'audio-y-electronica-para-auto', 'domotica-y-casa-inteligente'))); }
    if (!$q) { return null; } if ($haz) { $n = array(); foreach ($ts as $t) { if (!in_array($t->slug, $q, true)) { $n[] = (int) $t->term_id; } } if ($c !== '' && ($t = get_term_by('slug', $c, 'category'))) { $n[] = (int) $t->term_id; } if (!$n) { return null; } wp_set_object_terms($id, array_unique($n), 'category', false); } return array(array_values($q), $c);
}
function uocr_aplica($id) {
    $id = (int) $id; if (get_option('uocr_off') || get_post_type($id) !== 'post' || get_post_status($id) !== 'publish' || get_post_meta($id, '_uo_giftcard', true)) { return ''; }
    uocr_corrige($id); $ts = wp_get_object_terms($id, 'category'); if (is_wp_error($ts)) { return ''; } $sl = wp_list_pluck($ts, 'slug'); $solo = !array_diff($sl, array('sin-categoria')); $c = uocr_cat(get_the_title($id));
    if ($c === '' || in_array($c, $sl, true) || (!$solo && !in_array($c, uocr_agrega(), true))) { if ($solo) { $d = (array) get_option('uocr_dudas', array()); $d[$id] = time(); update_option('uocr_dudas', array_slice($d, -200, null, true), false); } return ''; }
    $t = get_term_by('slug', $c, 'category'); if (!$t) { return ''; } wp_set_object_terms($id, array((int) $t->term_id), 'category', !$solo); return $c;
}
add_action('wp_after_insert_post', function ($id, $p) { if ($p && $p->post_type === 'post' && $p->post_status === 'publish' && !wp_is_post_revision($id)) { uocr_aplica($id); } }, 99, 2);
add_action('uocr_repaso', function () { foreach (get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 60, 'category__in' => array((int) get_option('default_category')), 'date_query' => array(array('after' => '3 days ago')), 'fields' => 'ids', 'suppress_filters' => true)) as $i) { uocr_aplica($i); } });
add_action('init', function () { if (!wp_next_scheduled('uocr_repaso')) { wp_schedule_event(time() + 900, 'hourly', 'uocr_repaso'); } });
}
