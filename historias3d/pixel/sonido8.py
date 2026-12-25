"""Sonido de 8 bits propio: música (melodías originales), efectos y mezcla con las voces."""
import numpy as np, subprocess, os
SR = 44100; rng = np.random.default_rng(3)
f = lambda m: 440*2**((m-69)/12)
def tt(d): return np.arange(int(d*SR))/SR
def cuad(fr, d, duty=.5, cae=6, vib=0):
    t = tt(d); p = np.cumsum(np.broadcast_to(fr, t.shape))/SR+vib*np.sin(2*np.pi*6*t)*.004*np.mean(fr)/6; return (np.where(p % 1 < duty, 1., -1.))*np.exp(-t*cae)*np.minimum(1, t*400)*np.minimum(1, (d-t)*300)
def tri(m, d): t = tt(d); return (2*abs(2*((f(m)*t) % 1)-1)-1)*np.minimum(1, (d-t)*200)
def rui(d, cae=30, paso=1): n = int(d*SR); return np.repeat(rng.uniform(-1, 1, n//paso+1), paso)[:n]*np.exp(-tt(d)[:n]*cae)
def barre(a, b, d, duty=.5, cae=2): return cuad(np.geomspace(a, b, int(d*SR)), d, duty, cae)
class Mezcla:
    def __init__(s, D): s.D = D; s.N = int(D*SR); s.m = np.zeros((s.N, 2)); s.x = np.zeros((s.N, 2)); s.v = np.zeros(s.N)
    def pon(s, donde, o, t, g=1, pan=0):
        i = int(t*SR)
        if i < 0 or i >= s.N: return
        o = o[:s.N-i]; donde[i:i+len(o), 0] += o*g*(1-max(0, pan)); donde[i:i+len(o), 1] += o*g*(1+min(0, pan))
    def fx(s, o, t, g=1, pan=0): s.pon(s.x, o, t, g, pan)
    def musica(s, a, b, acordes, mel, neg=.2, g=1, bat=True):
        """acordes: lista de triadas midi (una por compás de 8); mel: notas midi o None por corchea"""
        t = a; i = 0
        while t < b-.02:
            c = acordes[(i//8) % len(acordes)]; d = min(neg, b-t); s.pon(s.m, cuad(f(c[i % 3]+12), d, .25, 10), t, .055*g, .45); n = mel[i % len(mel)]
            if n: s.pon(s.m, cuad(f(n), min(neg*1.7, b-t), .5, 4), t, .105*g, -.15)
            if i % 2 == 0: s.pon(s.m, tri(c[0]-12+(12 if i % 4 == 2 else 0), min(neg*1.5, b-t)), t, .26*g)
            if bat:
                if i % 4 == 0: s.pon(s.m, tri(0, .01)*0, t); s.pon(s.m, barre(170, 45, .1, .5, 18), t, .20*g)
                if i % 4 == 2: s.pon(s.m, rui(.11, 32, 3), t, .13*g)
                s.pon(s.m, rui(.03, 90), t, .05*g, .3)
            t += neg; i += 1
    def voz(s, ruta, t):
        raw = subprocess.run(['ffmpeg', '-loglevel', 'error', '-i', ruta, '-af', 'highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=8:release=120,loudnorm=I=-15:TP=-1.5', '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True).stdout; q = np.frombuffer(raw, np.float32); a = int(t*SR); q = q[:s.N-a]; s.v[a:a+len(q)] += q
    def guarda(s, out):
        ev = np.sqrt(np.convolve(s.v**2, np.ones(8820)/8820, 'same')); k = np.clip(ev/.05, 0, 1); m = s.m/max(1e-6, abs(s.m).max())*.40*(1-.62*k)[:, None]+s.x*.55*(1-.35*k)[:, None]+s.v[:, None]; m = np.tanh(m*1.02); n = int(.5*SR); m[-n:] *= np.linspace(1, 0, n)[:, None]
        subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'f32le', '-ar', str(SR), '-ac', '2', '-i', '-', '-c:a', 'aac', '-b:a', '160k', out], input=m.astype(np.float32).tobytes(), check=True)
# efectos con nombre
def ding(): return np.concatenate([cuad(f(88), .07, .25, 6), cuad(f(93), .35, .25, 8)])
def moneda(): return np.concatenate([cuad(f(83), .06, .5, 2), cuad(f(88), .4, .5, 7)])
def salto(): return barre(280, 700, .16, .5, 5)
def golpe(): return barre(160, 38, .35, .5, 7)+rui(.35, 12, 5)*.8
def tecla(): return cuad(1900, .018, .25, 60)
def tono(): return cuad(f(76), .05, .25, 20)
def triste(): return np.concatenate([cuad(f(m), .17, .5, 4) for m in (67, 66, 65)]+[cuad(f(64), .5, .5, 4)])
def fanfarria(): return np.concatenate([cuad(f(m), d, .5, 3) for m, d in ((72, .09), (72, .09), (72, .09), (76, .2), (74, .1), (76, .1), (79, .55))])
def rasga(): return rui(.45, 5, 2)*np.linspace(.3, 1, int(.45*SR))
def rayo(): return (barre(1800, 90, .7, .3, 3)+rui(.7, 4, 7)*.9)*.8
def explota(): return rui(1.0, 4, 9)+barre(120, 30, 1.0, .5, 4)
def carga_(): return barre(110, 1300, .9, .25, 0)*np.linspace(.2, 1, int(.9*SR))
def apaga(): return barre(620, 60, .6, .5, 2)
def paso(): return rui(.04, 80, 6)
