"""Elige sola la voz del banco que mejor le queda a un video. 28 dic 2026.
Sergio: «yo no quiero elegir las voces, quiero que tú las elijas conforme mejor se adapten a cada video».
  from elige import elige; elige(texto, clave)      python elige.py "texto" [clave]
Mira el tema del texto y rota entre las voces que le quedan, según la clave (el id del video): el mismo video siempre da la misma voz.
Solo devuelve voces cuyo wav ya existe; si no hay ninguna, la narradora de siempre."""
import hashlib, os, re, sys, unicodedata
AQ = os.path.dirname(os.path.abspath(__file__))
TEMAS = [  # (palabras, voces). Gana el tema con más palabras; en empate, el de arriba.
    ('taladro herramienta martillo tornillo desarmador soldar garage llanta aceite carro coche auto camioneta moto motor bateria compresor', 'raul ricardo ramiro hector'),
    ('bebe bebes panal carriola biberon ninos nina nino juguete juguetes escuela mochila lonchera mama', 'lorena gaby adriana paola'),
    ('maquillaje labial crema piel cabello pelo perfume vestido blusa bolsa tacones aretes uñas belleza secadora plancha', 'fer paola regina karla'),
    ('cocina sarten olla freidora licuadora cafetera cuchillo horno receta comida tortilla taco salsa chocolate pan nachos', 'patricia paola carmen pancho'),
    ('celular audifonos bocina laptop computadora pantalla tele television videojuego consola control cargador reloj inteligente internet wifi', 'hector pablo dani ivan'),
    ('casa cama colchon sabana sala mueble aspiradora escoba limpieza limpiar organizador lampara', 'monica lorena arturo laura'),
    ('deporte futbol gol gimnasio pesas bicicleta correr balon tenis entrenar', 'ivan rodri hector fer'),
    ('perro perrito gato gatito mascota croquetas correa', 'gaby rodri paola memo'),
    ('misterio noche nadie secreto oscuro desaparecio puerta sombra', 'gerardo lucero marco'),
    ('selva mar oceano cueva volcan animal animales planeta estrellas desierto frio profundo rayo tierra record', 'marco isabel documental gerardo'),
    ('invento inventor invencion ano siglo historia primera primer laboratorio accidente fabrica patente', 'octavio marco elena monica'),
]
def vetadas():  # no.txt: voces que a Sergio no le gustan, una por renglón
    f = os.path.join(AQ, 'no.txt'); return set(open(f, encoding='utf-8').read().split()) if os.path.exists(f) else set()


GENERAL = 'narradora paola hector monica ricardo gaby memo elena'
OTROS = {'laura': 'tutorial', 'pablo': 'tutorialh', 'isabel': 'documental'}


def nz(s):
    return re.findall(r'[a-z0-9]+', unicodedata.normalize('NFD', str(s).lower()).encode('ascii', 'ignore').decode())


def elige(texto, clave=''):
    t = nz(texto); mejor = max(TEMAS, key=lambda x: sum(p in set(nz(x[0])) for p in t)); n = sum(p in set(nz(mejor[0])) for p in t)
    for lista in ([mejor[1]] if n >= 2 else []) + [GENERAL]:
        v = [OTROS.get(x, x) for x in lista.split()]; v = [x for i, x in enumerate(v) if x not in v[:i] and x not in vetadas() and os.path.exists(os.path.join(AQ, x + '.wav'))]
        if v:
            return v[int(hashlib.sha256(str(clave or texto).encode()).hexdigest(), 16) % len(v)]
    return 'narradora'


if __name__ == '__main__':
    print(elige(sys.argv[1], sys.argv[2] if len(sys.argv) > 2 else ''))
