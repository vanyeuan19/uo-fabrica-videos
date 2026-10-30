# Fábrica de clips de UltraOfertas (Reels · Shorts · TikTok)

Hace **varios clips verticales al día** con las ofertas del sitio y los publica solos en cada red
que tenga sus claves puestas. Coste: **0** (GitHub Actions gratis + Chromium + FFmpeg).

## Qué hace cada día

| Hora (Cancún) | Qué sale |
|---|---|
| 9:17 | 2 clips de una oferta (~10 s) |
| 13:17 | 2 clips de una oferta |
| 17:17 | 2 clips de una oferta |
| 20:17 | 2 clips de una oferta + el recopilatorio «Ofertas de hoy» (~26 s) |

Son **8 clips de una oferta + 1 recopilatorio = 9 al día**. Nunca repite una oferta en 14 días
(lo apunta en `estado/estado.json`). Alterna 4 paletas de color. Voz en español de México
(edge-tts, gratis; si un día falla sale sin voz). Topes diarios por red para no parecer spam y
respetar los límites: Facebook 8, Instagram 8, YouTube 5 (su cuota diaria da para ~6), TikTok 8,
Telegram 1 (solo el recopilatorio, porque el canal ya recibe cada oferta de la web).
Todo se cambia en `.github/workflows/video-diario.yml` (CLIPS_POR_VUELTA) o con TOPE_*.

**Datos:** `https://ultraofertas.mx/wp-json/uo/v1/video-ofertas?n=30` (snippet 384 del sitio, solo
lectura). **Amazon sin foto (`SIN_FOTOS_AMAZON=1`):** la licencia de Amazon Afiliados limita el uso
de sus imágenes; esas ofertas salen con una tarjeta del porcentaje. Hoy 27 de cada 30 son de
Amazon, así que conviene confirmarlo en Associates Central y, si se puede, ponerlo a `0`.

## Ponerlo a andar (una sola vez)

1. **GitHub:** crea un repositorio **privado**, sube esta carpeta. En *Actions* acéptalo si lo pide.
2. **Secretos** (*Settings → Secrets and variables → Actions → New repository secret*). Cada red se
   enciende sola cuando están sus secretos; las que no, se saltan.

| Red | Secretos | De dónde salen |
|---|---|---|
| Telegram | `TG_TOKEN`, `TG_CHAT` (`@UltraOfertasMXCanal`) | El bot que ya publica en el canal |
| Página de Facebook (Reels) | `META_TOKEN`, `FB_PAGE_ID` | App de Meta → token de página de larga duración con `pages_show_list`, `pages_read_engagement`, `pages_manage_posts` |
| Instagram (Reels) | `META_TOKEN`, `IG_USER_ID` | La cuenta de Instagram debe ser profesional y estar ligada a la página; el token necesita además `instagram_basic` e `instagram_content_publish` (app con Facebook Login for Business) |
| YouTube (Shorts) | `YT_CLIENT_ID`, `YT_CLIENT_SECRET`, `YT_REFRESH_TOKEN` | Google Cloud: proyecto con *YouTube Data API v3*, cliente OAuth tipo «App de escritorio». El refresh token lo saca `node token-youtube.mjs` en tu PC |
| TikTok | `TT_CLIENT_KEY`, `TT_CLIENT_SECRET`, `TT_REFRESH_TOKEN` | developers.tiktok.com: app con Login Kit + Content Posting API (`video.publish`). El refresh token lo saca `node token-tiktok.mjs`; caduca al año |

3. *Actions → Clips de ofertas → Run workflow* con «Probar sin publicar» = 1 para ver que todo
   arranca; luego vuelve a lanzarlo con 0, o espera a la siguiente hora programada.

## Límites que pone cada red (no dependen de nosotros)

- **TikTok:** hasta que TikTok aprueba la auditoría de la app, solo deja publicar en privado, y
  si la cuenta es pública rechaza la subida. Mientras tanto TikTok se salta (las demás redes siguen);
  al aprobarse, sale público solo, sin tocar nada.
- **YouTube:** los proyectos de API sin verificar suben los vídeos en **privado**; hay que pedir la
  auditoría de YouTube API Services. La cuota gratuita da para unos 6 vídeos al día.
- **Facebook:** máximo 30 reels publicados por API en 24 h.

## En tu PC (opcional)

```
npm install && npx playwright install chromium
pip install edge-tts
VOZ=1 SECO=1 node run.mjs       # SECO=1 = no publica, solo deja los clips en ./salida
```

Cada vuelta deja un registro de qué se publicó y dónde en `estado/estado.json`.
