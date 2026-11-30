# Efectos de sonido y musica de fondo hechos por codigo (propios: sin licencias de terceros).
# Uso: python3 sonido.py <carpeta assets> <segundos>
import sys, wave
import numpy as np
D = sys.argv[1]; TOT = float(sys.argv[2]); SR = 44100
rng = np.random.default_rng(7)

def guardar(nombre, x, vol=0.9):
    x = np.asarray(x, dtype=np.float64)
    if x.ndim == 1: x = np.stack([x, x], 1)
    m = np.max(np.abs(x)) or 1.0
    x = (x / m * vol * 32767).astype(np.int16)
    with wave.open(f'{D}/{nombre}', 'wb') as w:
        w.setnchannels(2); w.setsampwidth(2); w.setframerate(SR); w.writeframes(x.tobytes())

def t(seg): return np.arange(int(seg * SR)) / SR

def env(n, a, r):
    e = np.ones(n); na = max(1, int(a * SR)); nr = max(1, int(r * SR))
    e[:na] = np.linspace(0, 1, na); e[-nr:] *= np.linspace(1, 0, nr) ** 2
    return e

def filtro(x, f0, f1):
    # paso banda que se desliza de f0 a f1 (barrido) en el dominio de la frecuencia, por bloques
    out = np.zeros_like(x); B = 2048
    for i in range(0, len(x), B):
        seg = x[i:i + B]; k = i / max(1, len(x))
        fc = f0 * (f1 / f0) ** k
        F = np.fft.rfft(seg, n=B); fr = np.fft.rfftfreq(B, 1 / SR)
        g = np.exp(-((np.log2(np.maximum(fr, 1) / fc)) ** 2) / 0.5)
        out[i:i + B] = np.fft.irfft(F * g, n=B)[:len(seg)]
    return out

# whoosh: ruido con barrido de grave a agudo y paneo de izquierda a derecha
n = t(0.55); x = filtro(rng.standard_normal(len(n)), 300, 5000) * env(len(n), 0.25, 0.25)
pan = np.linspace(0, 1, len(n)); guardar('sfx_whoosh.wav', np.stack([x * (1 - pan * .7), x * (.3 + pan * .7)], 1), .55)

# pop: burbuja corta con caida de tono
n = t(0.14); f = 900 * np.exp(-n * 25) + 250
guardar('sfx_pop.wav', np.sin(2 * np.pi * np.cumsum(f) / SR) * np.exp(-n * 38), .5)

# ding (caja registradora): dos campanas + click
n = t(0.9)
c = sum(np.sin(2 * np.pi * fr * n) * np.exp(-n * dk) * a for fr, dk, a in [(2093, 4, 1), (2637, 5, .7), (4186, 9, .3)])
c[int(.09 * SR):] += (sum(np.sin(2 * np.pi * fr * n) * np.exp(-n * dk) * a for fr, dk, a in [(2637, 4, .8), (3136, 5, .6)]))[:len(n) - int(.09 * SR)]
clk = np.zeros(len(n)); clk[:300] = rng.standard_normal(300) * np.exp(-np.arange(300) / 40)
guardar('sfx_ding.wav', c + clk * 2, .6)

# riser: sube antes de revelar el precio
n = t(1.6); f = 200 * (8 ** (n / 1.6))
r = np.sin(2 * np.pi * np.cumsum(f) / SR) * .4 + filtro(rng.standard_normal(len(n)), 500, 8000) * .6
guardar('sfx_riser.wav', r * (n / 1.6) ** 2, .45)

# cama musical: 100 BPM, bombo, hi-hat, acordes suaves (I-V-vi-IV en Do)
bpm = 100; beat = 60 / bpm; N = int(TOT * SR); mix = np.zeros((N, 2))
def poner(s, ini, g=1.0, p=0.5):
    i = int(ini * SR); j = min(N, i + len(s))
    if i >= N: return
    mix[i:j, 0] += s[:j - i] * g * (1 - p) * 2 ** .5; mix[i:j, 1] += s[:j - i] * g * p * 2 ** .5
kn = t(0.35); kick = np.sin(2 * np.pi * np.cumsum(55 + 110 * np.exp(-kn * 30)) / SR) * np.exp(-kn * 9)
hn = t(0.06); hat = filtro(rng.standard_normal(len(hn)), 7000, 9000) * np.exp(-hn * 70)
acordes = [[261.6, 329.6, 392.0], [196.0, 246.9, 293.7], [220.0, 261.6, 329.6], [174.6, 220.0, 261.6]]
nb = int(TOT / beat)
for b in range(nb):
    ini = b * beat
    if b % 4 in (0, 2): poner(kick, ini, .9)
    poner(hat, ini + beat / 2, .25, .35 if b % 2 else .65)
    if b % 4 == 0:
        ac = acordes[(b // 4) % 4]; pn = t(beat * 4)
        pad = sum(np.sin(2 * np.pi * fq * pn) + .3 * np.sin(2 * np.pi * fq * 2.003 * pn) for fq in ac) * env(len(pn), .4, .8)
        poner(pad, ini, .16)
        bn = t(beat * 2); bajo = np.sin(2 * np.pi * ac[0] / 2 * bn) * env(len(bn), .01, .5)
        poner(bajo, ini, .35); poner(bajo, ini + beat * 2, .3)
fade = np.ones(N); fi = int(2 * SR); fo = int(4 * SR)
fade[:fi] = np.linspace(0, 1, fi); fade[-fo:] = np.linspace(1, 0, fo)
guardar('cama.wav', mix * fade[:, None], .8)
print('sonidos listos', round(TOT, 1))
