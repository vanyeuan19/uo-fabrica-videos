import json, re, sys, os
D = sys.argv[1]  # carpeta del video (p.ej. largo/xm6/proyecto)
B = os.path.dirname(os.path.abspath(__file__))
T = {s: (a, d) for s, a, d in json.load(open(D + '/tiempos.json'))}
G = dict(json.load(open(D + '/guion.json')))
GAP = 0.35
ends = {s: a + d + GAP for s, (a, d) in T.items()}
TOTAL = round(max(ends.values()) + 0.6, 2)

def sc(s):  # scene window
    a, d = T[s]
    return a, round(d + GAP + (0.6 if s == 'cierre' else 0), 2)

# ---------- scene markup ----------
S = {}
S['gancho'] = '''
<div class="kick" id="g_k">OFERTA DE HOY</div>
<div class="spot" id="g_spot"><img id="g_img" src="assets/producto.jpg"></div>
<h1 class="big" id="g_t1">TE APAGAN<br><span class="y">EL MUNDO</span></h1>
<div class="price" id="g_p"><s>$12,079</s>$4,999</div>
<div class="badge" id="g_b">−59%</div>
<div class="warn" id="g_w">✅ te digo por qué valen la pena</div>
<div class="afil" id="g_a">Contiene enlaces de afiliado</div>'''
S['quees'] = '''
<div class="kick" id="q_k">QUÉ SON</div>
<h1 class="mid" id="q_t">Sony<br>WH-1000XM6</h1>
<div class="spot sm" id="q_spot"><img src="assets/producto.jpg"></div>
<div class="chip6" id="q_c">6ª GENERACIÓN</div>'''
import math
dots = ''.join(f'<i class="dot" id="m{i}" style="left:{300+290*math.cos(math.radians(i*30-90))-14:.0f}px;top:{300+290*math.sin(math.radians(i*30-90))-14:.0f}px"></i>' for i in range(12))
S['chip'] = f'''
<div class="kick" id="c_k">EL CEREBRO · QN3</div>
<div class="num" id="c_n"><span id="c_x">1</span>×</div>
<div class="lbl" id="c_l">más rápido que el modelo anterior</div>
<div class="ring" id="c_ring"><img src="assets/producto.jpg">{dots}</div>
<div class="lbl2" id="c_m"><b class="y">12</b> micrófonos <span class="dim">(+4 vs XM5)</span></div>'''
S['llamadas'] = '''
<div class="sabias" id="l_s">¿SABÍAS QUE…?</div>
<div class="num sm" id="l_n"><span id="l_x">0</span> M</div>
<div class="lbl" id="l_l">muestras de voz entrenaron su IA</div>
<div class="wave" id="l_w">''' + ''.join(f'<b style="--h:{h}"></b>' for h in [30,60,90,50,120,80,140,70,100,40,110,60,90,30]) + '''</div>
<div class="lbl2" id="l_m"><b class="y">6</b> micrófonos solo para tu voz</div>'''
S['bateria'] = '''
<div class="kick" id="b_k">BATERÍA</div>
<div class="bat" id="b_bat"><div class="fill" id="b_f"></div><span id="b_h">0 h</span></div>
<div class="lbl" id="b_l">con cancelación · <b class="y">40 h</b> sin ella</div>
<div class="fast" id="b_fast"><b>3 min</b> de carga<br>= <b class="y">3 h</b> de música</div>'''
S['diseno'] = '''
<div class="kick" id="d_k">DISEÑO</div>
<div class="foto" id="d_spot"><img id="d_img" src="assets/foto_3.jpg"></div>
<div class="tags"><span id="d_1">↩︎ Plegables otra vez</span><span id="d_2">⚖️ 254 g</span><span id="d_3">☁️ Diadema acolchada</span></div>'''
S['secretos'] = '''
<div class="kick" id="x_k">LO QUE CASI NADIE SABE 🤫</div>
<div class="con" id="x_1"><b>🔇</b> Silencias los micrófonos en plena llamada</div>
<div class="con" id="x_2"><b>✈️</b> Modo ambiente: deja pasar solo lo importante</div>
<div class="con" id="x_3"><b>🎒</b> Estuche más compacto</div>'''
S['valen'] = '''
<div class="kick" id="p_k">POR QUÉ VALEN LA PENA</div>
<div class="spot sm" id="p_spot"><img src="assets/producto.jpg"></div>
<div class="ok" id="p_1">✓ La mejor cancelación de Sony</div>
<div class="ok" id="p_2">✓ Llamadas claras en cualquier lugar</div>
<div class="ok" id="p_3">✓ Cómodos todo el día</div>
<div class="ok y" id="p_4">✓ Hoy con −59%</div>'''
S['cierre'] = '''
<div class="kick" id="z_k">PRECIO DE HOY</div>
<div class="spot sm" id="z_spot"><img src="assets/producto.jpg"></div>
<div class="antes" id="z_a">Antes <s>$12,079</s></div>
<div class="price big2" id="z_p">$4,999</div>
<div class="ahorro" id="z_h">Te ahorras $7,080</div>
<div class="cta" id="z_c">🔗 Link en la descripción</div>
<div class="q" id="z_q">¿Sony o AirPods Max?</div>
<div class="note" id="z_n">Precio publicado el 27 nov 2026 · puede cambiar · Enlace de afiliado · Imágenes: Sony vía Amazon</div>'''

# ---------- captions (chunks spread by characters) ----------
caps = []
for s, (a, d) in T.items():
    words = G[s].split()
    chunks, cur = [], []
    for w in words:
        cur.append(w)
        if len(cur) >= 4 or re.search(r'[.,:;?!]$', w):
            chunks.append(' '.join(cur)); cur = []
    if cur: chunks.append(' '.join(cur))
    tot = sum(len(c) + 3 for c in chunks)
    t = a
    for c in chunks:
        dur = d * (len(c) + 3) / tot
        caps.append((round(t, 2), round(dur, 2), c))
        t += dur

# ---------- tweens ----------
tw = []
def A(t, js): tw.append(f'tl.{js.replace("@", str(round(t,2)))};')
def IN(sel, t, y=60, d=0.5, extra=''):
    A(t, f'fromTo("{sel}",{{opacity:0,y:{y}{extra and ","+extra.split("|")[0] or ""}}},{{opacity:1,y:0{extra and ","+extra.split("|")[1] or ""},duration:{d},ease:"power3.out"}},@)')
pops = []
def POP(sel, t):
    pops.append(t)
    A(t, f'fromTo("{sel}",{{opacity:0,scale:0.6}},{{opacity:1,scale:1,duration:0.45,ease:"back.out(2)"}},@)')
def OUT(s):
    a, d = sc(s)
    A(a + d - 0.3, f'to("#sc_{s} .in",{{opacity:0,y:-40,duration:0.25,ease:"power2.in"}},@)')

a, d = sc('gancho')
IN('#g_k', a+0.1, 30); POP('#g_spot', a+0.2)
A(a+0.2, 'fromTo("#g_img",{rotation:-12,scale:0.9},{rotation:4,scale:1.05,duration:9,ease:"sine.inOut"},@)')
IN('#g_t1', a+0.5, 80); POP('#g_p', a+3.4); POP('#g_b', a+3.9); IN('#g_w', a+6.0, 40); IN('#g_a', a+0.4, 10)
A(a+3.6, 'fromTo("#g_p",{rotation:-8},{rotation:-3,duration:0.6,ease:"elastic.out(1,0.4)"},@)')
a, d = sc('quees')
IN('#q_k', a+0.1, 30); IN('#q_t', a+0.3, 80); POP('#q_spot', a+0.6); POP('#q_c', a+2.6)
A(a+0.6, 'fromTo("#q_spot img",{x:-30},{x:30,duration:9,ease:"sine.inOut"},@)')
a, d = sc('chip')
IN('#c_k', a+0.1, 30); POP('#c_n', a+3.0)
A(a+3.0, 'fromTo("#c_x",{innerText:1},{innerText:7,snap:{innerText:1},duration:1.2,ease:"power2.out"},@)')
IN('#c_l', a+3.6, 30); POP('#c_ring', a+6.0)
for i in range(12):
    A(a+7.0+i*0.12, f'fromTo("#m{i}",{{opacity:0,scale:0}},{{opacity:1,scale:1,duration:0.3,ease:"back.out(3)"}},@)')
IN('#c_m', a+7.5, 30)
A(a+11, 'to("#c_ring .dot",{scale:1.6,duration:0.35,yoyo:true,repeat:5,ease:"sine.inOut",stagger:0.04},@)')
a, d = sc('llamadas')
POP('#l_s', a+0.1)
A(a+0.1, 'fromTo("#l_s",{rotation:-6},{rotation:-2,duration:0.8,ease:"elastic.out(1,0.4)"},@)')
POP('#l_n', a+4.6)
A(a+4.6, 'fromTo("#l_x",{innerText:0},{innerText:500,snap:{innerText:1},duration:1.6,ease:"power2.out"},@)')
IN('#l_l', a+5.2, 30); IN('#l_w', a+8.5, 30); IN('#l_m', a+1.6, 30)
A(a+8.5, 'fromTo("#l_w b",{scaleY:0.2},{scaleY:1,duration:0.3,yoyo:true,repeat:13,ease:"sine.inOut",stagger:{each:0.05,from:"center"}},@)')
a, d = sc('bateria')
IN('#b_k', a+0.1, 30); POP('#b_bat', a+0.3)
A(a+0.5, 'fromTo("#b_f",{scaleX:0},{scaleX:0.75,duration:2.2,ease:"power2.out"},@)')
A(a+0.5, 'fromTo("#b_h",{innerText:0},{innerText:30,snap:{innerText:1},duration:2.2,ease:"power2.out",modifiers:{innerText:v=>Math.round(v)+" h"}},@)')
IN('#b_l', a+3.0, 30)
A(a+4.6, 'to("#b_f",{scaleX:1,duration:1.2,ease:"power2.out"},@)')
POP('#b_fast', a+6.0)
a, d = sc('diseno')
IN('#d_k', a+0.1, 30); POP('#d_spot', a+0.2)
A(a+0.2, 'fromTo("#d_img",{scale:1.25,y:40},{scale:1.05,y:-20,duration:13,ease:"sine.inOut"},@)')
IN('#d_1', a+0.8, 40); IN('#d_2', a+4.8, 40); IN('#d_3', a+7.6, 40)
a, d = sc('secretos')
POP('#x_k', a+0.05)
IN('#x_1', a+2.0, 50); IN('#x_2', a+4.6, 50); IN('#x_3', a+8.6, 50)
a, d = sc('valen')
IN('#p_k', a+0.1, 30); POP('#p_spot', a+0.3)
IN('#p_1', a+3.0, 40); IN('#p_2', a+6.0, 40); IN('#p_3', a+8.2, 40); POP('#p_4', a+10.0)
a, d = sc('cierre')
IN('#z_k', a+0.1, 30); POP('#z_spot', a+0.2); POP('#z_p', a+0.6)
A(a+0.6, 'fromTo("#z_p",{rotation:-8},{rotation:-3,duration:0.6,ease:"elastic.out(1,0.4)"},@)')
IN('#z_a', a+0.2, 30); POP('#z_h', a+6.0); IN('#z_c', a+9.0, 40); POP('#z_q', a+12.5); IN('#z_n', a+3.2, 20)
A(a+13.2, 'to("#z_q",{scale:1.06,duration:0.5,yoyo:true,repeat:5,ease:"sine.inOut"},@)')
for s in T:
    if s != 'cierre': OUT(s)
# progress bar
A(0, f'fromTo("#prog",{{scaleX:0}},{{scaleX:1,duration:{TOTAL},ease:"none"}},@)')
# captions
for i, (t, dd, c) in enumerate(caps):
    A(t, f'fromTo("#cap{i} span",{{opacity:0,y:20,scale:0.92}},{{opacity:1,y:0,scale:1,duration:0.18,ease:"power2.out"}},@)')

# ---------- b-roll (videos de ambiente, opcionales) ----------
broll = []
for s_ in T:
    f_ = f'assets/b_{s_}.mp4'
    if os.path.exists(os.path.join(D, f_)):
        a_, d_ = sc(s_)
        broll.append(f'<video id="bv_{s_}" class="clip broll" src="{f_}" muted playsinline data-start="{a_}" data-duration="{d_}" data-track-index="5"></video>')
        broll.append(f'<div id="bvelo_{s_}" class="clip velo" data-start="{a_}" data-duration="{d_}" data-track-index="6"></div>')
if broll:
    S['cierre'] = S['cierre'].replace('Imágenes: Sony vía Amazon', 'Imágenes: Sony vía Amazon · Video: Pexels')

# ---------- assemble ----------
scenes = '\n'.join(
    f'<div id="sc_{s}" class="clip scene" data-start="{sc(s)[0]}" data-duration="{sc(s)[1]}" data-track-index="1"><div class="in">{S[s]}</div></div>'
    for s in T)
capsh = '\n'.join(f'<div id="cap{i}" class="clip cap" data-start="{t}" data-duration="{dd}" data-track-index="{3+i%2}"><span>{c}</span></div>' for i, (t, dd, c) in enumerate(caps))
aud = [f'<audio id="vo_{s}" class="clip" src="assets/v_{s}.wav" data-start="{a}" data-duration="{d}" data-track-index="10"></audio>' for s, (a, d) in T.items()]
aud.append(f'<audio id="cama" class="clip" src="assets/cama.wav" data-start="0" data-duration="{TOTAL}" data-track-index="11" data-volume="0.25"></audio>')
for j, s in enumerate(list(T)[1:]):
    aud.append(f'<audio id="wh{j}" class="clip" src="assets/sfx_whoosh.wav" data-start="{max(0,T[s][0]-0.2):.2f}" data-duration="0.45" data-track-index="{12+j%2}"></audio>')
for j, t in enumerate([T['gancho'][0]+3.4, T['cierre'][0]+0.6, T['chip'][0]+3.0]):
    aud.append(f'<audio id="dg{j}" class="clip" src="assets/sfx_ding.wav" data-start="{t:.2f}" data-duration="0.5" data-track-index="{14+j}"></audio>')

for j, t in enumerate(sorted(set(round(x, 2) for x in pops))):
    aud.append(f'<audio id="pp{j}" class="clip" src="assets/sfx_pop.wav" data-start="{t:.2f}" data-duration="0.14" data-track-index="{20+j%4}" data-volume="0.5"></audio>')
aud.append(f'<audio id="riser" class="clip" src="assets/sfx_riser.wav" data-start="{max(0,T["cierre"][0]-1.0):.2f}" data-duration="1.6" data-track-index="24" data-volume="0.6"></audio>')
css = open(B + '/estilo.css').read()
html = f'''<!doctype html>
<html lang="es" data-resolution="portrait">
<head><meta charset="UTF-8"><meta name="viewport" content="width=1080, height=1920">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/gsap.min.js"></script>
<style>{css}</style></head>
<body>
<div id="root" data-composition-id="main" data-start="0" data-duration="{TOTAL}" data-width="1080" data-height="1920">
<div id="bg" class="clip" data-start="0" data-duration="{TOTAL}" data-track-index="0"><div class="glow"></div></div>
<div id="brand" class="clip" data-start="0" data-duration="{TOTAL}" data-track-index="2"><div class="bar"><i id="prog"></i></div><b>Ultra</b>Ofertas</div>
{chr(10).join(broll)}
{scenes}
{capsh}
{chr(10).join(aud)}
</div>
<script>
const tl = gsap.timeline({{ paused: true }});
{chr(10).join(tw)}
window.__timelines["main"] = tl;
tl.seek(0);
</script>
</body></html>'''
open(D + '/index.html', 'w').write(html)
print('total', TOTAL, 'caps', len(caps), 'tweens', len(tw))
