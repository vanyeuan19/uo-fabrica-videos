"""Reels con HyperFrames (30 nov 2026, sesion uo-30nov-videos): el mismo estilo de los videos largos.

Uso: python v4/hf.py <trabajo>
- Voz, musica y efectos: los de render.py (construir), tal cual.
- Imagen: HyperFrames (HTML + GSAP) con escenas por tipo, subtitulos por frase, toma de ambiente de Pexels
  (licencia libre, sin personas reconocibles) detras, y el pie de afiliado siempre visible.
- Deja salida/<trabajo>.mp4 y salida/<trabajo>.json, igual que render2.py. Si algo falla, sale con error y el
  workflow cae a render2.py (no se pierde el clip).
"""
import hashlib, html, json, os, re, shutil, subprocess, sys, urllib.request

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import render as R

E = lambda s: html.escape(str(s or ''), quote=True)
AMBIENTE = ['29631359', '34504957', '17303434', '36443796', '11372905']

# 10 dic 2026 (Sergio: «a partir de hoy que salgan así todos los reels», el estilo del reel de la Profeco):
# si el guion no trae tomas por escena, cada escena lleva una toma de Pexels del tema del producto (manos y objetos,
# sin caras ni marcas), y los fondos se ven claros (BRILLO). Un trabajo puede traer su propio css_extra.
TEMAS = [
    ('audio', r'aud[ií]fono|bocina|barra de sonido|earbud|auricular|headphone|soundbar|parlante', ['4982735', '6278820', '4113236']),
    ('tec', r'laptop|computadora|celular|smartphone|tel[eé]fono|tablet|ipad|monitor|pantalla|smart ?tv|televisi|c[aá]mara|smartwatch|reloj inteligente|cargador|timbre|alarma|c[aá]mara de seguridad|power ?bank|router|teclado|mouse|impresora|ssd|disco duro|memoria|consola|nintendo|playstation|xbox|switch|gamer|videojuego|alexa|echo|kindle',
     ['4113236', '6278820', '4982735']),
    ('cocina', r'freidora|licuadora|cafetera|sart[eé]n|olla|batidora|horno|microondas|refrigerador|cocina|vajilla|cuchillo|tostador|extractor de jugo|procesador de alimentos|parrilla',
     ['19043388', '4057917', '8626272', '1793152', '27618474', '5542074']),
    ('belleza', r'perfume|fragancia|eau de|loci[oó]n|crema|maquillaje|shampoo|secadora de (pelo|cabello)|plancha de cabello|rasuradora|afeitadora|cosm[eé]tic|labial',
     ['8447672', '10322273', '7815759', '8447604']),
    ('moda', r'tenis|zapato|zapatilla|playera|pantal[oó]n|jeans|sudadera|chamarra|vestido|bolsa|mochila|calcet|ropa|gorra|lentes|reloj|cartera|sneaker',
     ['8306450', '8195083', '8322393']),
    ('hogar', r'aspiradora|trapeador|limpieza|colch[oó]n|almohada|s[aá]bana|ventilador|calentador|l[aá]mpara|cortina|organizador|robot|purificador|humidificador|edred[oó]n',
     ['4109338', '6914045', '7351719', '7641641']),
    ('viaje', r'maleta|equipaje|viaje|vuelo|hotel|aerol[ií]nea|aeropuerto', ['3701066', '853905', '13876734', '1169852']),
    ('mascotas', r'perro|gato|mascota|croqueta', ['10894181', '5728458', '854179']),
    ('fitness', r'pesas|mancuerna|caminadora|yoga|gym|gimnasio|ejercicio|fitness|prote[ií]na', ['6389061', '7801722']),
    ('super', r'leche|despensa|caf[eé] |cereal|aceite|detergente|s[uú]per', ['855732', '855303', '29376327', '3929080']),
    # Dinero SIEMPRE en pesos mexicanos (Sergio, 10 dic): fotos de billetes mexicanos con movimiento lento ("f" = foto).
    ('dinero', r'ahorro|cr[eé]dito|tarjeta|banco|aguinaldo|precio|pesos|meses sin intereses|msi', ['f8350988', 'f5872728']),
]
COMPRAS = ['4440949', '4440948', '4440951', '29376327']
BRILLO = ('.broll{opacity:.92;filter:saturate(1.15) contrast(1.05)}'
          '#velo,.velo{background:linear-gradient(180deg,rgba(7,11,26,.55) 0%,rgba(7,11,26,.12) 30%,rgba(7,11,26,.12) 52%,'
          'rgba(7,11,26,.75) 72%,rgba(7,11,26,.95) 100%)}.scene .in{text-shadow:0 4px 22px rgba(0,0,0,.75)}')


def tema_de(texto):
    t = (texto or '').lower()
    for _nombre, rx, ids in TEMAS:
        if re.search(rx, t):
            return ids
    return None


def tomas_por_escena(c, trab=''):
    """Pone "pexels" a cada escena que no lo trae: tema de la propia escena o, si no, el del video completo."""
    segs = c.get('segs') or []
    if any(s.get('pexels') for s in segs):
        return
    txt_seg = lambda s: ' '.join(str(s.get(k) or '') for k in ('titulo', 'rotulo', 'detalle', 'kicker', 'voz', 'modelo'))
    general = (tema_de(' '.join([str(c.get('modelo') or ''), str(c.get('tema') or '')]))
               or tema_de(' '.join(txt_seg(s) for s in segs)) or COMPRAS)
    giro = int(hashlib.md5(str(trab).encode()).hexdigest(), 16)  # 30 dic 2026: cada video empieza en otra toma del tema (antes siempre la misma laptop)
    for k, s in enumerate(segs, giro):
        ids = tema_de(txt_seg(s)) or general
        s['pexels'] = '%s %s' % (ids[k % len(ids)], ids[(k + 1) % len(ids)])


def pesos(v):
    try:
        v = float(v)
    except Exception:
        return ''
    return '$' + format(int(round(v)), ',')


def bajar_ambiente(trab, dest):
    ids = AMBIENTE[int(hashlib.md5(trab.encode()).hexdigest(), 16) % len(AMBIENTE):] + AMBIENTE
    for vid in ids[:3]:
        if bajar_uno(vid, dest):
            return True
    return False


def foto_en_video(fid, dest):
    """Foto de Pexels (id con prefijo f) convertida en toma de 70 s con acercamiento lento (Ken Burns)."""
    tmp = dest + '.jpg'
    try:
        req = urllib.request.Request('https://images.pexels.com/photos/%s/pexels-photo-%s.jpeg?auto=compress&cs=tinysrgb&w=1920' % (fid, fid),
                                     headers={'User-Agent': 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/124 Safari/537.36'})
        with urllib.request.urlopen(req, timeout=60) as r, open(tmp, 'wb') as fh:
            shutil.copyfileobj(r, fh)
        if os.path.getsize(tmp) > 20000:
            subprocess.run(['ffmpeg', '-nostdin', '-loglevel', 'error', '-y', '-loop', '1', '-framerate', '30', '-i', tmp, '-t', '70', '-an', '-vf',
                            "scale=1620:2880:force_original_aspect_ratio=increase,crop=1620:2880,"
                            "zoompan=z='min(1+0.0004*in,1.4)':d=1:x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':s=1080x1920:fps=30",
                            '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '28', '-pix_fmt', 'yuv420p', dest], check=True)
            print('ambiente foto', fid)
            return True
    except Exception as e:
        print('ambiente foto fallo', fid, e)
    finally:
        if os.path.exists(tmp):
            os.remove(tmp)
    return False


def bajar_uno(vid, dest):
    if str(vid).startswith('f'):
        return foto_en_video(str(vid)[1:], dest)
    for _ in range(1):
        tmp = dest + '.tmp'
        try:
            req = urllib.request.Request('https://www.pexels.com/download/video/%s/' % vid, headers={'User-Agent': 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/124 Safari/537.36'})
            with urllib.request.urlopen(req, timeout=90) as r, open(tmp, 'wb') as fh:
                shutil.copyfileobj(r, fh)
            if os.path.getsize(tmp) > 200000:
                subprocess.run(['ffmpeg', '-nostdin', '-loglevel', 'error', '-y', '-stream_loop', '-1', '-i', tmp, '-t', '70', '-an', '-vf',
                                'scale=1080:1920:force_original_aspect_ratio=increase,crop=1080:1920,fps=30', '-c:v', 'libx264', '-preset', 'veryfast',
                                '-crf', '28', '-pix_fmt', 'yuv420p', dest], check=True)
                os.remove(tmp)
                print('ambiente', vid)
                return True
        except Exception as e:
            print('ambiente fallo', vid, e)
        if os.path.exists(tmp):
            os.remove(tmp)
    return False


def armar(c, plantilla, ambiente):
    segs = c['segs']; TOTAL = c['total']
    items = [s for s in segs if s.get('tipo') == 'item']
    acc = c.get('color') or '#FFD400'
    tw, pops, caps, escenas = [], [], [], []

    def A(t, js):
        tw.append('tl.' + js.replace('@', str(round(t, 2))) + ';')

    # 30 dic 2026 (Sergio: portadas repetidas en Facebook): la primera escena se ve completa desde el cuadro 0. Antes todo entraba
    # con opacidad 0 y la portada que toma la red era la toma de archivo sola, igual en decenas de reels.
    def de_portada(sel, t):
        return sel.startswith('#s0_') and t < 1.6

    def IN(sel, t, y=50):
        if de_portada(sel, t):
            return A(0, 'fromTo("%s",{y:%d},{y:0,duration:0.4,ease:"power3.out"},@)' % (sel, y // 4))
        A(t, 'fromTo("%s",{opacity:0,y:%d},{opacity:1,y:0,duration:0.45,ease:"power3.out"},@)' % (sel, y))

    def POP(sel, t):
        if de_portada(sel, t):
            return A(0, 'fromTo("%s",{scale:0.94},{scale:1,duration:0.45,ease:"back.out(2)"},@)' % sel)
        A(t, 'fromTo("%s",{opacity:0,scale:0.6},{opacity:1,scale:1,duration:0.45,ease:"back.out(2)"},@)' % sel)

    def foto(img, cls='spot', ide=''):
        return '<div class="%s"%s><img src="%s"></div>' % (cls, (' id="%s"' % ide) if ide else '', E(img))

    for k, s in enumerate(segs):
        t0, t1 = float(s['t0']), float(s['t1'])
        if k == 0:
            t0 = 0.0
        fin = float(segs[k + 1]['t0']) if k + 1 < len(segs) else TOTAL
        p = 's%d' % k; tipo = s.get('tipo'); h = ''
        img = s.get('img') or ''
        if tipo == 'intro':
            h = '<div class="kick" id="%s_k">%s</div><h1 class="mega" id="%s_t">%s</h1><div class="lbl" id="%s_d">%s</div>' % (
                p, E(s.get('kicker') or 'OFERTAS DE HOY'), p, E(s.get('titulo')), p, E(s.get('detalle')))
            if plantilla == 'duelo' and len(items) >= 2:
                h += '<div class="vs2" id="%s_v">%s<b class="vs">VS</b>%s</div>' % (p, foto(items[0]['img'], 'spot mini'), foto(items[1]['img'], 'spot mini'))
            elif items:
                h += '<div class="fila" id="%s_f">%s</div>' % (p, ''.join(foto(it['img'], 'spot peq', '%s_f%d' % (p, j)) for j, it in enumerate(items)))
            IN('#%s_k' % p, t0 + 0.1, 30); POP('#%s_t' % p, t0 + 0.25); IN('#%s_d' % p, t0 + 0.7, 30); pops += [t0 + 0.25]
            if plantilla == 'duelo':
                POP('#%s_v' % p, t0 + 1.0); pops.append(t0 + 1.0)
            else:
                for j in range(len(items)):
                    POP('#%s_f%d' % (p, j), t0 + 0.9 + j * 0.15); pops.append(t0 + 0.9 + j * 0.15)
        elif tipo == 'item':
            rot = ('#%s' % s['n']) if s.get('n') else ('OPCIÓN %s' % s.get('lado', ''))
            pct = ('<div class="badge" id="%s_b">−%s%%</div>' % (p, s['pct'])) if s.get('pct') else ''
            cod = ('<div class="cod" id="%s_c">Código %s</div>' % (p, E(s['codigo']))) if s.get('codigo') else ''
            h = ('<div class="rank" id="%s_r">%s</div>' % (p, E(rot)) + '<div class="caja">' + foto(img, 'spot', p + '_i') + pct + '</div>'
                 + '<div class="nom" id="%s_n">%s</div>' % (p, E(s.get('nombre')))
                 + '<div class="prec" id="%s_p"><s>%s</s><b>%s</b></div>' % (p, pesos(s.get('antes')), pesos(s.get('precio')))
                 + '<div class="tienda" id="%s_t">%s</div>' % (p, E(s.get('tienda') or '')) + cod)
            POP('#%s_r' % p, t0 + 0.05); POP('#%s_i' % p, t0 + 0.15); IN('#%s_n' % p, t0 + 0.45, 30)
            A(t0 + 0.15, 'fromTo("#%s_i img",{scale:1.12,rotation:-4},{scale:1,rotation:2,duration:%.2f,ease:"sine.inOut"},@)' % (p, max(1, fin - t0)))
            tp = t0 + max(1.0, (t1 - t0) * 0.55)
            POP('#%s_p' % p, tp); pops += [t0 + 0.05, tp]
            if pct:
                POP('#%s_b' % p, tp + 0.25); pops.append(tp + 0.25)
            IN('#%s_t' % p, tp + 0.4, 20)
            if cod:
                IN('#%s_c' % p, tp + 0.5, 20)
        elif tipo == 'voto':
            h = '<h1 class="mega" id="%s_t">%s</h1>' % (p, E(s.get('titulo')))
            if len(items) >= 2:
                h += '<div class="vs2 g" id="%s_v"><div>%s<i>1</i></div><b class="vs">VS</b><div>%s<i>2</i></div></div>' % (p, foto(items[0]['img'], 'spot mini'), foto(items[1]['img'], 'spot mini'))
            POP('#%s_t' % p, t0 + 0.1); POP('#%s_v' % p, t0 + 0.4); pops += [t0 + 0.1, t0 + 0.4]
        elif tipo == 'cierre':
            h = ''
            if plantilla == 'top4' and items:
                h += '<div class="mosaico" id="%s_m">%s</div>' % (p, ''.join('<div class="m">%s<i>%s</i></div>' % (foto(it['img'], 'spot peq'), it.get('n', '')) for it in items))
                POP('#%s_m' % p, t0 + 0.1); pops.append(t0 + 0.1)
            elif plantilla == 'duelo' and len(items) >= 2:
                h += '<div class="vs2 g" id="%s_m"><div>%s<i>1</i></div><b class="vs">VS</b><div>%s<i>2</i></div></div>' % (p, foto(items[0]['img'], 'spot mini'), foto(items[1]['img'], 'spot mini'))
                POP('#%s_m' % p, t0 + 0.1); pops.append(t0 + 0.1)
            elif c.get('img0'):
                h += foto(c['img0'], 'spot sm', p + '_m')
                POP('#%s_m' % p, t0 + 0.1); pops.append(t0 + 0.1)
            preg = s.get('pregunta') or ('¿Cuál te llevas?' if items else '¿Te lo llevas?')
            h += '<div class="q" id="%s_q">%s</div><div class="cta" id="%s_c">🔗 Enlace en ultraofertas.mx</div>' % (p, E(preg), p)
            POP('#%s_q' % p, t0 + 0.4); IN('#%s_c' % p, t0 + 0.9, 30); pops.append(t0 + 0.4)
            A(t0 + 1.4, 'to("#%s_q",{scale:1.06,duration:0.5,yoyo:true,repeat:5,ease:"sine.inOut"},@)' % p)
        elif tipo == 'gancho':
            pct = ''
            if c.get('antes') and c.get('precio'):
                try:
                    pct = '<div class="badge g" id="%s_b">−%d%%</div>' % (p, round(100 - float(c['precio']) * 100 / float(c['antes'])))
                except Exception:
                    pct = ''
            h = '<div class="kick" id="%s_k">OFERTA DE HOY</div><div class="caja">%s%s</div><h1 class="big" id="%s_t">%s</h1>' % (p, foto(img, 'spot', p + '_i'), pct, p, E(s.get('titulo')))
            IN('#%s_k' % p, t0 + 0.05, 30); POP('#%s_i' % p, t0 + 0.1); IN('#%s_t' % p, t0 + 0.35, 60); pops.append(t0 + 0.1)
            if pct:
                POP('#%s_b' % p, t0 + 0.9); pops.append(t0 + 0.9)
        elif tipo == 'foto':
            h = '<div class="kick" id="%s_k">%s</div>%s<div class="lbl2" id="%s_d">%s</div>' % (p, E(s.get('rotulo') or c.get('modelo')), foto(img, 'foto', p + '_i'), p, E(s.get('detalle')))
            IN('#%s_k' % p, t0 + 0.05, 30); POP('#%s_i' % p, t0 + 0.15); IN('#%s_d' % p, t0 + 0.6, 30)
            A(t0 + 0.15, 'fromTo("#%s_i img",{scale:1.2},{scale:1.02,duration:%.2f,ease:"sine.inOut"},@)' % (p, max(1, fin - t0)))
        elif tipo == 'specs':
            filas = ''.join('<div class="ok" id="%s_s%d"><b>✓ %s</b><span>%s</span></div>' % (p, j, E(sp[1]), E(sp[2])) for j, sp in enumerate(s.get('specs', [])[:3]))
            h = '<div class="kick" id="%s_k">LO MEJOR</div>%s%s' % (p, foto(img, 'spot sm', p + '_i'), filas)
            IN('#%s_k' % p, t0 + 0.05, 30); POP('#%s_i' % p, t0 + 0.1)
            for j, kt in enumerate(s.get('ks', [])[:3]):
                IN('#%s_s%d' % (p, j), float(kt), 40); pops.append(float(kt))
        elif tipo == 'ideal':
            chips = ''.join('<span id="%s_c%d">%s</span>' % (p, j, E(x)) for j, x in enumerate(s.get('chips', [])))
            h = '<div class="kick" id="%s_k">IDEAL PARA</div>%s<div class="chips">%s</div>' % (p, foto(img, 'spot sm', p + '_i'), chips)
            IN('#%s_k' % p, t0 + 0.05, 30); POP('#%s_i' % p, t0 + 0.1)
            for j in range(len(s.get('chips', []))):
                POP('#%s_c%d' % (p, j), t0 + 0.5 + j * 0.45)
        elif tipo == 'precio':
            ah = ''
            try:
                ah = 'Te ahorras ' + pesos(float(c['antes']) - float(c['precio']))
            except Exception:
                pass
            h = ('<div class="kick" id="%s_k">PRECIO DE HOY</div>' % p + foto(c.get('img0') or img or 'img_0.jpg', 'spot sm', p + '_i')
                 + '<div class="antes" id="%s_a">Antes <s>%s</s></div><div class="price" id="%s_p">%s</div><div class="ahorro" id="%s_h">%s</div>' % (
                     p, pesos(c.get('antes')), p, pesos(c.get('precio')), p, E(ah)))
            IN('#%s_k' % p, t0 + 0.05, 30); POP('#%s_i' % p, t0 + 0.1); IN('#%s_a' % p, t0 + 0.4, 30)
            POP('#%s_p' % p, t0 + 3.5); POP('#%s_h' % p, t0 + 4.2)
            A(t0 + 3.6, 'fromTo("#%s_p",{rotation:-8},{rotation:-3,duration:0.6,ease:"elastic.out(1,0.4)"},@)' % p)
        elif tipo == 'sabias':
            h = '<div class="sabias" id="%s_s">¿SABÍAS QUE…?</div>' % p
            if s.get('numero'):
                h += '<div class="num" id="%s_n">%s</div>' % (p, E(s['numero']))
            h += '<div class="lbl2" id="%s_d">%s</div>' % (p, E(s.get('dato') or s.get('titulo')))
            if img:
                h += foto(img, 'spot sm', p + '_i'); POP('#%s_i' % p, t0 + 1.2)
            POP('#%s_s' % p, t0 + 0.05); pops.append(t0 + 0.05)
            A(t0 + 0.05, 'fromTo("#%s_s",{rotation:-6},{rotation:-2,duration:0.8,ease:"elastic.out(1,0.4)"},@)' % p)
            if s.get('numero'):
                POP('#%s_n' % p, t0 + 0.7); pops.append(t0 + 0.7)
            IN('#%s_d' % p, t0 + 1.0, 30)
        elif tipo == 'numero':
            h = '<div class="kick" id="%s_k">%s</div><div class="num" id="%s_n">%s</div><div class="lbl" id="%s_d">%s</div>' % (
                p, E(s.get('kicker') or ''), p, E(s.get('numero')), p, E(s.get('detalle')))
            if img:
                h += foto(img, 'spot sm', p + '_i'); POP('#%s_i' % p, t0 + 1.0)
            IN('#%s_k' % p, t0 + 0.05, 30); POP('#%s_n' % p, t0 + 0.4); IN('#%s_d' % p, t0 + 0.8, 30); pops.append(t0 + 0.4)
        elif tipo == 'lista':
            its = s.get('items', [])[:4]
            h = '<div class="kick" id="%s_k">%s</div>' % (p, E(s.get('kicker') or ''))
            if img:
                h += foto(img, 'spot sm', p + '_i'); POP('#%s_i' % p, t0 + 0.15)
            h += ''.join('<div class="ok" id="%s_l%d"><b>%s %s</b></div>' % (p, j, E(s.get('icono') or '✓'), E(x)) for j, x in enumerate(its))
            IN('#%s_k' % p, t0 + 0.05, 30)
            for j in range(len(its)):
                tj = t0 + 0.6 + (t1 - t0 - 0.8) * j / max(1, len(its)); IN('#%s_l%d' % (p, j), tj, 40); pops.append(tj)
        else:
            h = '<div class="lbl2">%s</div>' % E(s.get('sub'))
        if s.get('ambiente'):
            escenas.append('<video id="bv_%s" class="clip broll" src="%s" muted playsinline data-start="%.2f" data-duration="%.2f" data-track-index="8"></video><div id="bvl_%s" class="clip velo" data-start="%.2f" data-duration="%.2f" data-track-index="9"></div>' % (p, E(s['ambiente']), t0, max(0.3, fin - t0), p, t0, max(0.3, fin - t0)))
        escenas.append('<div id="sc_%s" class="clip scene" data-start="%.2f" data-duration="%.2f" data-track-index="1"><div class="in">%s</div></div>' % (p, t0, max(0.3, fin - t0), h))
        if k + 1 < len(segs):
            A(fin - 0.28, 'to("#sc_%s .in",{opacity:0,y:-40,duration:0.25,ease:"power2.in"},@)' % p)
        # subtitulos por frase (3-4 palabras) con los tiempos de palabra de render.py
        ws = s.get('palabras') or []
        grupo = []
        for j, w in enumerate(ws):
            grupo.append(w)
            if len(grupo) >= 4 or re.search(r'[.,:;?!]$', w['w']) or j == len(ws) - 1:
                ini = float(grupo[0]['t']); fn = float(ws[j + 1]['t']) if j + 1 < len(ws) else t1
                caps.append((ini, max(0.25, fn - ini), ' '.join(x['w'] for x in grupo))); grupo = []

    capsh = []
    for i, (t, d, txt) in enumerate(caps):
        capsh.append('<div id="cap%d" class="clip cap" data-start="%.2f" data-duration="%.2f" data-track-index="%d"><span>%s</span></div>' % (i, t, d, 3 + i % 2, E(txt)))
        A(t, 'fromTo("#cap%d span",{opacity:0,y:18,scale:0.92},{opacity:1,y:0,scale:1,duration:0.16,ease:"power2.out"},@)' % i)
    A(0, 'fromTo("#prog",{scaleX:0},{scaleX:1,duration:%.2f,ease:"none"},@)' % TOTAL)
    fondo = ''
    if ambiente:
        fondo = ('<video id="amb" class="clip broll" src="assets/ambiente.mp4" muted playsinline data-start="0" data-duration="%.2f" data-track-index="5"></video>'
                 '<div id="velo" class="clip velo" data-start="0" data-duration="%.2f" data-track-index="6"></div>') % (TOTAL, TOTAL)
    pie = '<div id="pie" class="clip pie" data-start="0" data-duration="%.2f" data-track-index="7">%s%s</div>' % (TOTAL, E(c.get('pie') or ''), ' · Video: Pexels' if ambiente else '')
    css = open(os.path.join(R.V4, 'hf.css'), encoding='utf-8').read().replace('#FFD400', acc if re.match(r'^#[0-9a-fA-F]{6}$', acc) else '#FFD400')
    css += str(c.get('css_extra') or BRILLO).replace('</', '')  # 10 dic 2026: fondos claros en todos los reels; un trabajo puede traer su css_extra
    return '''<!doctype html>
<html lang="es" data-resolution="portrait">
<head><meta charset="UTF-8"><meta name="viewport" content="width=1080, height=1920">
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/gsap.min.js"></script>
<style>%s</style></head>
<body>
<div id="root" data-composition-id="main" data-start="0" data-duration="%.2f" data-width="1080" data-height="1920">
<div id="bg" class="clip" data-start="0" data-duration="%.2f" data-track-index="0"><div class="glow"></div></div>
%s
<div id="brand" class="clip" data-start="0" data-duration="%.2f" data-track-index="2"><div class="bar"><i id="prog"></i></div><b>Ultra</b>Ofertas</div>
%s
%s
%s
<audio id="mezcla" class="clip" src="assets/audio.wav" data-start="0" data-duration="%.2f" data-track-index="10"></audio>
</div>
<script>
const tl = gsap.timeline({ paused: true });
%s
window.__timelines["main"] = tl;
tl.seek(0);
</script>
</body></html>''' % (css, TOTAL, TOTAL, fondo, TOTAL, '\n'.join(escenas), '\n'.join(capsh), pie, TOTAL, '\n'.join(tw))


def main(trab):
    base = os.path.join(R.RAIZ, 'trabajos', trab)
    c, audio = R.construir(trab)
    pl = str(c.get('plantilla') or '').lower() or 'oferta'
    proy = os.path.join(R.RAIZ, 'salida', 'hf_' + trab)
    shutil.rmtree(proy, ignore_errors=True); os.makedirs(os.path.join(proy, 'assets'))
    rel = os.path.relpath(base, R.V4).replace(os.sep, '/') + '/'
    for s in c['segs']:  # construir() deja img con la ruta relativa a v4; aqui van a assets/
        if s.get('img'):
            s['img'] = 'assets/' + s['img'].replace(rel, '')
    for f in os.listdir(base):
        if re.match(r'^img_\d+\.(jpg|jpeg|png|webp)$', f):
            shutil.copy(os.path.join(base, f), os.path.join(proy, 'assets', f))
    c['img0'] = 'assets/img_0.jpg'
    shutil.move(audio, os.path.join(proy, 'assets', 'audio.wav'))
    if not os.environ.get('UO_SIN_TOMAS_TEMA'):
        tomas_por_escena(c, trab)
    hechas = {}
    for k, s in enumerate(c['segs']):  # tomas de ambiente por escena: "pexels": "id1 id2" (la segunda es respaldo)
        if s.get('pexels'):
            for vid in str(s['pexels']).split():
                dest = os.path.join(proy, 'assets', 'b_%d.mp4' % k)
                if vid in hechas:
                    shutil.copy(hechas[vid], dest)
                    s['ambiente'] = 'assets/b_%d.mp4' % k
                    break
                if bajar_uno(vid, dest):
                    hechas[vid] = dest
                    s['ambiente'] = 'assets/b_%d.mp4' % k
                    break
    amb = bajar_ambiente(trab, os.path.join(proy, 'assets', 'ambiente.mp4'))
    with open(os.path.join(proy, 'index.html'), 'w', encoding='utf-8') as fh:
        fh.write(armar(c, pl, amb))
    with open(os.path.join(proy, 'package.json'), 'w') as fh:
        fh.write('{"name":"reel","private":true,"type":"module"}')
    out = os.path.join(R.RAIZ, 'salida', trab + '.mp4')
    subprocess.run(['npx', '--yes', 'hyperframes@0.10.2', 'render', '--output', out], cwd=proy, check=True)
    if not os.path.exists(out) or os.path.getsize(out) < 100000:
        raise SystemExit('hyperframes no dejo el MP4')
    shutil.rmtree(proy, ignore_errors=True)
    with open(os.path.join(R.RAIZ, 'salida', trab + '.json'), 'w', encoding='utf-8') as fh:
        json.dump({'trabajo': trab, 'plantilla': 'hf-' + pl, 'duracion': c['total']}, fh)
    print('listo', out)


if __name__ == '__main__':
    main(sys.argv[1])
