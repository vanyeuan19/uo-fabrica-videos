// UltraOfertas · una vuelta de la fábrica. GitHub Actions la lanza 4 veces al día.
// En cada vuelta: lee las mejores ofertas del sitio, elige las que aún no salieron en vídeo,
// hace CLIPS_POR_VUELTA clips de una oferta (~10 s) y, en la vuelta de la tarde, el recopilatorio
// del día; publica cada clip en las redes con secretos, respetando topes diarios por red, y guarda
// el estado en estado/estado.json (el workflow lo vuelve a subir al repositorio).
//
// Variables: UO_API, DATOS_LOCAL, CLIPS_POR_VUELTA (2), HORA_TOP (19, hora de Cancún), SALIDA,
// TOPE_FACEBOOK (8), TOPE_INSTAGRAM (8), TOPE_YOUTUBE (5), TOPE_TIKTOK (8), TOPE_TELEGRAM (1), SECO.
import fs from 'node:fs';
import path from 'node:path';
import { renderClip, log, DIR } from './render.mjs';
import { publicarClip, REDES } from './publicar.mjs';

const API = process.env.UO_API || 'https://ultraofertas.mx/wp-json/uo/v1/video-ofertas?n=30';
const SALIDA = path.resolve(process.env.SALIDA || path.join(DIR, 'salida'));
const ESTADO = path.join(DIR, 'estado', 'estado.json');
const CLIPS = parseInt(process.env.CLIPS_POR_VUELTA || '2', 10);
const HORA_TOP = parseInt(process.env.HORA_TOP || '19', 10);
const TOPES = {
  facebook: +(process.env.TOPE_FACEBOOK || 8), instagram: +(process.env.TOPE_INSTAGRAM || 8),
  youtube: +(process.env.TOPE_YOUTUBE || 5), tiktok: +(process.env.TOPE_TIKTOK || 8), telegram: +(process.env.TOPE_TELEGRAM || 1),
};
// Qué redes recibe cada formato. Telegram ya recibe cada oferta publicada en la web, así que solo
// recibe el recopilatorio del día.
const REDES_POR_MODO = { uno: ['facebook', 'instagram', 'youtube', 'tiktok'], top: ['facebook', 'instagram', 'youtube', 'tiktok', 'telegram'] };

const ahora = new Date();
const hoy = ahora.toLocaleDateString('en-CA', { timeZone: 'America/Cancun' });
const hora = parseInt(ahora.toLocaleString('en-US', { timeZone: 'America/Cancun', hour: 'numeric', hour12: false }), 10);

function leerEstado() {
  try { return JSON.parse(fs.readFileSync(ESTADO, 'utf8')); } catch { return {}; }
}
function guardarEstado(e) {
  if (process.env.SECO === '1') { log('prueba sin publicar: el estado no se guarda'); return; }
  fs.mkdirSync(path.dirname(ESTADO), { recursive: true });
  fs.writeFileSync(ESTADO, JSON.stringify(e, null, 1));
}

async function leerOfertas() {
  if (process.env.DATOS_LOCAL) return JSON.parse(fs.readFileSync(process.env.DATOS_LOCAL, 'utf8'));
  const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0 Safari/537.36';
  let r, t = '';
  for (let i = 0; i < 3; i++) {
    r = await fetch(API, { headers: { 'User-Agent': UA, Accept: 'application/json' } });
    t = await r.text();
    if (r.ok) break;
    log(`API ${r.status} (intento ${i + 1}) server=${r.headers.get('server')} cf-mitigated=${r.headers.get('cf-mitigated')} cuerpo=${t.slice(0, 160).replace(/\s+/g, ' ')}`);
    await new Promise(z => setTimeout(z, 5000));
  }
  if (!r.ok) throw new Error('API ' + r.status);
  return JSON.parse(t);
}

async function main() {
  fs.mkdirSync(SALIDA, { recursive: true });
  const e = leerEstado();
  e.usados ||= {}; e.registro ||= [];
  if (!e.dia || e.dia.fecha !== hoy) e.dia = { fecha: hoy, conteo: {}, top: false, clips: 0 };
  // Olvida lo usado hace más de 14 días.
  for (const [id, f] of Object.entries(e.usados)) if ((Date.parse(hoy) - Date.parse(f)) / 864e5 > 14) delete e.usados[id];

  const d = await leerOfertas();
  const validas = (d.ofertas || []).filter(o => o.precio > 0 && o.antes > o.precio);
  if (!validas.length) { log('sin ofertas válidas'); guardarEstado(e); return; }
  // Primero las que tienen foto utilizable, luego el resto; siempre las no usadas.
  const nuevas = validas.filter(o => !e.usados[o.id]).sort((a, b) => (a.es_amazon - b.es_amazon) || (b.descuento - a.descuento));

  const trabajos = [];
  nuevas.slice(0, CLIPS).forEach((o, i) => trabajos.push({ modo: 'uno', ofertas: [o], nombre: `uno-${hoy}-${hora}h-${o.id}` }));
  if (!e.dia.top && hora >= HORA_TOP && validas.length >= 3) trabajos.push({ modo: 'top', ofertas: validas.slice(0, 5), nombre: `top-${hoy}` });
  if (!trabajos.length) { log('nada nuevo que hacer en esta vuelta'); guardarEstado(e); return; }

  const activas = Object.keys(REDES).filter(r => REDES[r]());
  log(`vuelta ${hoy} ${hora}h: ${trabajos.length} clips; redes con secretos: ${activas.join(', ') || 'ninguna'}`);

  for (const [i, t] of trabajos.entries()) {
    const clip = await renderClip({ ...t, salida: SALIDA, tema: (e.dia.clips + i) % 4, sitio: d.sitio });
    const redes = REDES_POR_MODO[t.modo].filter(r => (e.dia.conteo[r] || 0) < TOPES[r]);
    const res = await publicarClip(clip, redes);
    for (const [red, v] of Object.entries(res)) if (v.startsWith('ok')) e.dia.conteo[red] = (e.dia.conteo[red] || 0) + 1;
    if (t.modo === 'top') e.dia.top = true;
    t.ofertas.forEach(o => { if (t.modo === 'uno') e.usados[o.id] = hoy; });
    e.registro.unshift({ cuando: ahora.toISOString(), clip: path.basename(clip.video), modo: t.modo, ofertas: t.ofertas.map(o => o.id), resultado: res });
  }
  e.dia.clips += trabajos.length;
  e.registro = e.registro.slice(0, 300);
  guardarEstado(e);
  log('hoy van', e.dia.clips, 'clips; publicados por red:', JSON.stringify(e.dia.conteo));
}

main().catch(err => { console.error(err); process.exit(1); });
