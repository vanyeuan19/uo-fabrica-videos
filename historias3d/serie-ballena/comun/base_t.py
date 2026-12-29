# se ejecuta dentro de cNN/tiempos.py, que antes define CAP y PLAN = [(n, dur o None, [(voz, espera)...], cola, desde)]
import os, json, re; FPS = 24; AC = os.path.dirname(os.path.abspath(__file__)); AS = AC+'/..'; AQ = AS+'/../corto-anime'; VB = AS+'/../voces/bal/'; VC = AS+'/../voces/cierre/'
_G = json.load(open(AS+'/guion.json'))[str(int(CAP))]; TITULO = _G['titulo']; FR = {k: (q, x) for k, q, x in _G['frases']}; DU = json.load(open(AS+'/dur.json')) if os.path.exists(AS+'/dur.json') else {}
durv = lambda k: DU.get(k) or .35+len(FR[k][1])/14.5
def renglones(x, m=27):
    o = []
    for f in re.findall(r'[^.!?…]+[.!?…»]*\s*', x) or [x]:
        a = ''
        for w in f.split():
            if a and len(a)+1+len(w) > m: o.append(a); a = w
            else: a = (a+' '+w).strip()
        if a: o.append(a)
    r = []
    for a in o:   # junta trocitos
        if r and len(r[-1])+1+len(a) <= m and (len(a) < 9 or len(r[-1]) < 9): r[-1] += ' '+a
        else: r.append(a)
    return r
PLANOS = []; V_ = {}
for n, d, vs, *z in PLAN:
    co = z[0] if z else .35; de = z[1] if len(z) > 1 else 0; t = de
    for k, e in vs: t += e; V_[CAP+k] = (n, t, renglones(FR[CAP+k][1]), FR[CAP+k][0]); t += durv(CAP+k)
    PLANOS.append((n, max(d or 0, round((t-de+(co if vs else 0))*24)/24), de))
INI = {}; _t = 0
for n, d, _ in PLANOS: INI[n] = _t; _t += round(d*FPS)/FPS
D_ = {n: d+o for n, d, o in PLANOS}; FIN = _t; CIERRE = 3.6; TOTAL = FIN+CIERRE
CUADROS = [(n, i+round(o*FPS)) for n, d, o in PLANOS for i in range(round(d*FPS))]
VOZ = [(VB+k+'.wav', INI[p]+a-dict((x, y) for x, _, y in PLANOS)[p], L, q) for k, (p, a, L, q) in V_.items()]+[(VC+'l21.wav', FIN+.75, [], 'l')]
if __name__ == '__main__': print(len(CUADROS), round(FIN, 2), round(TOTAL, 2)); [print(n, round(INI[n], 2), d, [(k, round(v[1], 2)) for k, v in V_.items() if v[0] == n]) for n, d, _ in PLANOS]
