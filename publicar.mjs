// UltraOfertas · publicadores. Cada red se activa sola cuando existen sus secretos; si falta alguno,
// esa red se salta sin romper las demás. Ningún token vive en el código: llegan por variables de
// entorno (secretos de GitHub Actions o un archivo .env en el PC de Sergio).
//
//   Telegram   TG_TOKEN, TG_CHAT
//   Facebook   META_TOKEN (token de página de larga duración), FB_PAGE_ID          -> Reels de la página
//   Instagram  META_TOKEN, IG_USER_ID (cuenta profesional ligada a la página)        -> Reels
//   YouTube    YT_CLIENT_ID, YT_CLIENT_SECRET, YT_REFRESH_TOKEN                      -> Shorts
//   TikTok     TT_CLIENT_KEY, TT_CLIENT_SECRET, TT_REFRESH_TOKEN (+ TT_PRIVACIDAD)   -> vídeo
//
// SECO=1 no publica nada: solo dice qué haría (para probar).
import fs from 'node:fs';
import path from 'node:path';
import { log } from './render.mjs';

const GV = process.env.META_VERSION || 'v26.0';
const SECO = process.env.SECO === '1';
const espera = ms => new Promise(r => setTimeout(r, ms));

async function json(r) { const t = await r.text(); try { return JSON.parse(t); } catch { return { _texto: t.slice(0, 300) }; } }
function fallo(red, r, j) { return new Error(`${red} ${r.status}: ${JSON.stringify(j).slice(0, 300)}`); }

export const REDES = {
  telegram: () => !!(process.env.TG_TOKEN && process.env.TG_CHAT),
  facebook: () => !!(process.env.META_TOKEN && process.env.FB_PAGE_ID),
  instagram: () => !!(process.env.META_TOKEN && process.env.IG_USER_ID),
  youtube: () => !!(process.env.YT_CLIENT_ID && process.env.YT_CLIENT_SECRET && process.env.YT_REFRESH_TOKEN),
  tiktok: () => !!(process.env.TT_CLIENT_KEY && process.env.TT_CLIENT_SECRET && process.env.TT_REFRESH_TOKEN),
};

async function telegram(clip) {
  const fd = new FormData();
  fd.append('chat_id', process.env.TG_CHAT);
  fd.append('caption', clip.texto.slice(0, 1000));
  fd.append('supports_streaming', 'true');
  fd.append('video', new Blob([fs.readFileSync(clip.video)], { type: 'video/mp4' }), path.basename(clip.video));
  const r = await fetch(`https://api.telegram.org/bot${process.env.TG_TOKEN}/sendVideo`, { method: 'POST', body: fd });
  const j = await json(r);
  if (!r.ok || !j.ok) throw fallo('telegram', r, j);
  return 'mensaje ' + j.result.message_id;
}

// Facebook Reels de la página: start -> subida binaria a rupload -> finish PUBLISHED.
async function facebook(clip) {
  const tok = process.env.META_TOKEN, page = process.env.FB_PAGE_ID;
  const bin = fs.readFileSync(clip.video);
  let r = await fetch(`https://graph.facebook.com/${GV}/${page}/video_reels`, { method: 'POST', body: new URLSearchParams({ upload_phase: 'start', access_token: tok }) });
  let j = await json(r);
  if (!r.ok || !j.video_id) throw fallo('facebook start', r, j);
  const id = j.video_id;
  r = await fetch(`https://rupload.facebook.com/video-upload/${GV}/${id}`, { method: 'POST', headers: { Authorization: `OAuth ${tok}`, offset: '0', file_size: String(bin.length), 'Content-Type': 'application/octet-stream' }, body: bin });
  j = await json(r);
  if (!r.ok || !j.success) throw fallo('facebook subida', r, j);
  r = await fetch(`https://graph.facebook.com/${GV}/${page}/video_reels`, { method: 'POST', body: new URLSearchParams({ upload_phase: 'finish', video_id: id, video_state: 'PUBLISHED', description: clip.texto.slice(0, 2000), access_token: tok }) });
  j = await json(r);
  if (!r.ok || !j.success) throw fallo('facebook publicar', r, j);
  return 'reel ' + id;
}

// Instagram Reels con subida reanudable: contenedor -> subida a rupload -> esperar FINISHED -> media_publish.
async function instagram(clip) {
  const tok = process.env.META_TOKEN, ig = process.env.IG_USER_ID;
  const bin = fs.readFileSync(clip.video);
  let r = await fetch(`https://graph.facebook.com/${GV}/${ig}/media?upload_type=resumable`, { method: 'POST', body: new URLSearchParams({ media_type: 'REELS', upload_type: 'resumable', caption: clip.texto.slice(0, 2200), access_token: tok }) });
  let j = await json(r);
  if (!r.ok || !j.id) throw fallo('instagram contenedor', r, j);
  const cont = j.id;
  r = await fetch(`https://rupload.facebook.com/ig-api-upload/${GV}/${cont}`, { method: 'POST', headers: { Authorization: `OAuth ${tok}`, offset: '0', file_size: String(bin.length) }, body: bin });
  j = await json(r);
  if (!r.ok || !j.success) throw fallo('instagram subida', r, j);
  for (let i = 0; i < 30; i++) {
    await espera(10000);
    r = await fetch(`https://graph.facebook.com/${GV}/${cont}?fields=status_code&access_token=${encodeURIComponent(tok)}`);
    j = await json(r);
    if (j.status_code === 'FINISHED') break;
    if (j.status_code === 'ERROR' || j.status_code === 'EXPIRED') throw fallo('instagram proceso', r, j);
  }
  if (j.status_code !== 'FINISHED') throw new Error('instagram: el vídeo no terminó de procesarse en 5 min');
  r = await fetch(`https://graph.facebook.com/${GV}/${ig}/media_publish`, { method: 'POST', headers: { Authorization: `OAuth ${tok}` }, body: new URLSearchParams({ creation_id: cont }) });
  j = await json(r);
  if (!r.ok || !j.id) throw fallo('instagram publicar', r, j);
  return 'media ' + j.id;
}

// YouTube Shorts: token de acceso desde el refresh token -> sesión reanudable -> PUT del archivo.
// Un vídeo vertical de menos de 60 s se clasifica como Short; se añade #Shorts al título.
async function youtube(clip) {
  let r = await fetch('https://oauth2.googleapis.com/token', { method: 'POST', body: new URLSearchParams({ client_id: process.env.YT_CLIENT_ID, client_secret: process.env.YT_CLIENT_SECRET, refresh_token: process.env.YT_REFRESH_TOKEN, grant_type: 'refresh_token' }) });
  let j = await json(r);
  if (!r.ok || !j.access_token) throw fallo('youtube token', r, j);
  const at = j.access_token;
  const bin = fs.readFileSync(clip.video);
  const meta = {
    snippet: { title: (clip.titulo + ' #Shorts').slice(0, 100), description: clip.texto.slice(0, 4900), categoryId: '22', defaultLanguage: 'es-419' },
    status: { privacyStatus: process.env.YT_PRIVACIDAD || 'public', selfDeclaredMadeForKids: false },
  };
  r = await fetch('https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status', {
    method: 'POST', headers: { Authorization: `Bearer ${at}`, 'Content-Type': 'application/json; charset=UTF-8', 'X-Upload-Content-Length': String(bin.length), 'X-Upload-Content-Type': 'video/mp4' }, body: JSON.stringify(meta),
  });
  const ses = r.headers.get('location');
  if (!r.ok || !ses) throw fallo('youtube sesión', r, await json(r));
  r = await fetch(ses, { method: 'PUT', headers: { Authorization: `Bearer ${at}`, 'Content-Type': 'video/mp4' }, body: bin });
  j = await json(r);
  if (!r.ok || !j.id) throw fallo('youtube subida', r, j);
  return 'video ' + j.id + ' (' + j.status?.privacyStatus + ')';
}

// TikTok Direct Post: token desde el refresh token -> creator_info -> init FILE_UPLOAD -> PUT -> estado.
// Mientras la app no pase la auditoría de TikTok, solo se puede publicar en privado (SELF_ONLY).
async function tiktok(clip) {
  let r = await fetch('https://open.tiktokapis.com/v2/oauth/token/', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: new URLSearchParams({ client_key: process.env.TT_CLIENT_KEY, client_secret: process.env.TT_CLIENT_SECRET, grant_type: 'refresh_token', refresh_token: process.env.TT_REFRESH_TOKEN }) });
  let j = await json(r);
  if (!r.ok || !j.access_token) throw fallo('tiktok token', r, j);
  const at = j.access_token;
  const H = { Authorization: `Bearer ${at}`, 'Content-Type': 'application/json; charset=UTF-8' };
  r = await fetch('https://open.tiktokapis.com/v2/post/publish/creator_info/query/', { method: 'POST', headers: H });
  j = await json(r);
  const opciones = j.data?.privacy_level_options || [];
  let priv = process.env.TT_PRIVACIDAD || 'PUBLIC_TO_EVERYONE';
  if (!opciones.includes(priv)) priv = opciones.includes('SELF_ONLY') ? 'SELF_ONLY' : opciones[0];
  const bin = fs.readFileSync(clip.video);
  r = await fetch('https://open.tiktokapis.com/v2/post/publish/video/init/', {
    method: 'POST', headers: H, body: JSON.stringify({
      post_info: { title: clip.texto.slice(0, 2000), privacy_level: priv, disable_duet: false, disable_comment: false, disable_stitch: false, video_cover_timestamp_ms: 1500, brand_content_toggle: false, is_aigc: false },
      source_info: { source: 'FILE_UPLOAD', video_size: bin.length, chunk_size: bin.length, total_chunk_count: 1 },
    }),
  });
  j = await json(r);
  if (!r.ok || j.error?.code !== 'ok') throw fallo('tiktok init', r, j);
  const pub = j.data.publish_id;
  r = await fetch(j.data.upload_url, { method: 'PUT', headers: { 'Content-Type': 'video/mp4', 'Content-Range': `bytes 0-${bin.length - 1}/${bin.length}` }, body: bin });
  if (!r.ok) throw fallo('tiktok subida', r, await json(r));
  return `publish_id ${pub} (${priv})`;
}

const FN = { telegram, facebook, instagram, youtube, tiktok };

// Publica un clip en las redes permitidas para ese clip. Devuelve { red: 'ok …' | 'error …' | 'saltada …' }.
export async function publicarClip(clip, redes) {
  const res = {};
  for (const red of redes) {
    if (!REDES[red]()) { res[red] = 'saltada: faltan secretos'; continue; }
    if (SECO) { res[red] = 'seco: se habría publicado'; continue; }
    try { res[red] = 'ok ' + await FN[red](clip); }
    catch (e) { res[red] = 'error ' + e.message; }
    log(red, '→', res[red]);
  }
  return res;
}
