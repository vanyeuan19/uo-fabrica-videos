import sys, os; _d = os.path.dirname(os.path.abspath(__file__)); sys.path[:0] = [_d, _d+'/../comun', _d+'/../../corto-anime']; from serie import *
class C1:
    luz = (-.5, -.6, .7)
    def monta(s):
        Gente(lambda t: E0(t, pos=(-1.35, 0, 0), giro=.2), 50, **ENG); Gente(lambda t: E0(t, pos=(-.75, -.1, 0), giro=.2, mD=(-.18, -.1, .56), mI=(.18, -.1, .56)), 200, **BRU)
        for i, v in enumerate(VEC): Gente(lambda t, i=i: E0(t, pos=(-.2+.62*i, .0, 0), giro=-.1, sonrisa=.6), 300+50*i, **v)
        for i, v in enumerate(ABA): Gente(lambda t, i=i: E0(t, pos=(-1.4+.62*i, 1.2, .9), giro=.1), 700+50*i, **v)
    def cuadro(s, t): return (.75, -7.2, 1.3), (.75, 0, 1.3), 50, 0
    def estilo(s, t): return {**ALBA, 'cielo': [(-1, '#8a5a9a'), (1, '#c08ac0')], 'niebla': (60, 900, 0), 'rimk': .3, 'vin': 0, 'cirros': None, 'pielt': (.90, 1.22, 1.55)}
arranca(globals())
