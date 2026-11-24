"""Fabrica de clips v4 · varias plantillas (24 nov 2026, sesion claude-24nov-videos).

Uso: python v4/render2.py <trabajo>
Usa construir() de render.py tal cual (voz, musica, efectos) y solo cambia la plantilla visual:
  - Trabajos de una oferta (los del snippet 444, carpeta = id de la oferta): clip.html con uno de los
    temas de v4/temas/, que se reparten por el id (id % 4): clip (el original), neon, revista, ahorro.
    Si datos.json trae "plantilla", manda esa.
  - Trabajos editoriales (snippet de reels editoriales): datos.json con "plantilla": "top4" o "duelo"
    -> v4/editorial.html.
Escribe salida/<trabajo>.json con la plantilla usada, para que el sitio sepa cual salio.
"""
import json, os, re, subprocess, sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import render as R

TEMAS = ['clip', 'neon', 'revista', 'ahorro']
EDITORIALES = ('top4', 'duelo')


def plantilla_de(trab, c):
    p = str(c.get('plantilla') or '').strip().lower()
    if p in TEMAS or p in EDITORIALES:
        return p
    m = re.match(r'^(\d+)$', trab)
    return TEMAS[int(m.group(1)) % len(TEMAS)] if m else 'clip'


def render(trab, c, audio, plantilla):
    from playwright.sync_api import sync_playwright
    F = 30; N = int(c['total'] * F)
    out = os.path.join(R.RAIZ, 'salida', trab + '.mp4')
    html = 'editorial.html' if plantilla in EDITORIALES else 'clip.html'
    with sync_playwright() as p:
        b = p.chromium.launch(); pg = b.new_page(viewport={'width': 1080, 'height': 1920})
        pg.goto('file://' + os.path.join(R.V4, html))
        pg.evaluate('d=>{montar(d)}', c)
        pg.wait_for_function('[...document.images].every(i=>i.complete)', timeout=60000)
        if plantilla in TEMAS and plantilla != 'clip':
            css = os.path.join(R.V4, 'temas', plantilla + '.css')
            js = os.path.join(R.V4, 'temas', plantilla + '.js')
            if os.path.exists(css):
                pg.add_style_tag(path=css)
            if os.path.exists(js):
                pg.add_script_tag(path=js)
                pg.evaluate('()=>{ if (typeof temaAplicar === "function") temaAplicar(D); }')
        pg.evaluate('document.fonts.ready'); pg.evaluate('prep()')
        ff = subprocess.Popen(['ffmpeg', '-y', '-loglevel', 'error', '-f', 'image2pipe', '-framerate', str(F), '-c:v', 'mjpeg', '-i', '-',
                               '-i', audio, '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '23', '-pix_fmt', 'yuv420p',
                               '-c:a', 'aac', '-b:a', '160k', '-shortest', '-movflags', '+faststart', out], stdin=subprocess.PIPE)
        for i in range(N):
            pg.evaluate('t=>setT(t)', max(i / F, R.ARRANQUE))  # sin cuadros negros al inicio (23 nov)
            ff.stdin.write(pg.screenshot(type='jpeg', quality=88))
        ff.stdin.close(); ff.wait(); b.close()
    os.remove(audio)
    with open(os.path.join(R.RAIZ, 'salida', trab + '.json'), 'w', encoding='utf-8') as fh:
        json.dump({'trabajo': trab, 'plantilla': plantilla, 'duracion': c['total']}, fh)
    return out


if __name__ == '__main__':
    trab = sys.argv[1]
    c, audio = R.construir(trab)
    pl = plantilla_de(trab, c)
    print('plantilla', pl)
    print('duracion', c['total'])
    print('listo', render(trab, c, audio, pl))
