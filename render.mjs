// UltraOfertas · motor de render: HTML/CSS -> fotogramas (Chromium) -> MP4 (FFmpeg). Gratis.
// Lo usa run.mjs. Cada llamada a renderClip() produce un vídeo vertical 1080x1920 con su texto.
import { chromium } from 'playwright';
import { execFileSync, spawnSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

export const DIR = path.dirname(fileURLToPath(import.meta.url));
const FPS = parseInt(process.env.FPS || '30', 10);
const SIN_FOTOS_AMAZON = (process.env.SIN_FOTOS_AMAZON ?? '1') === '1';

// Tiempos por formato (segundos). 'uno' = una oferta (~10 s); 'top' = recopilatorio.
export const TIEMPOS = {
  uno: { intro: 1.4, oferta: 6.4, outro: 2.4 },
  top: { intro: 2.2, oferta: 4.2, outro: 3.0 },
};

// Paletas que se alternan para que el perfil no se vea siempre igual.
export const TEMAS = [
  { fondo1: '#2b1b3d', fondo2: '#12121c', acento: '#ffd166', badge: '#e53935' },
  { fondo1: '#0f3d3e', fondo2: '#081c1d', acento: '#f9f871', badge: '#ff6f3c' },
  { fondo1: '#3d1b1b', fondo2: '#1a0b0b', acento: '#ffe066', badge: '#ff1744' },
  { fondo1: '#1b2a4d', fondo2: '#0a1022', acento: '#7cf7c6', badge: '#ff4081' },
];

export function log(...a) { console.log('[video]', ...a); }

export function tituloCorto(t, n = 9) {
  const w = String(t).replace(/\s+/g, ' ').trim().split(' ');
  return w.length > n ? w.slice(0, n).join(' ') + '…' : t;
}

export function dinero(n) {
  return Math.round(n) === n ? n.toLocaleString('es-MX') : n.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

async function bajarImagen(url, destino) {
  if (!/^https?:/i.test(url)) { fs.copyFileSync(path.resolve(DIR, url.replace(/^file:\/\//, '')), destino); return destino; }
  const r = await fetch(url, { headers: { 'User-Agent': 'UO-fabrica-videos/2.0' } });
  if (!r.ok) throw new Error('imagen ' + r.status);
  fs.writeFileSync(destino, Buffer.from(await r.arrayBuffer()));
  return destino;
}

function narracion(ofs, modo, T) {
  if (modo === 'uno') {
    const o = ofs[0];
    return [
      { t: 0.2, texto: 'Oferta.' },
      { t: T.intro + 0.4, texto: `${tituloCorto(o.titulo, 7)}. Antes ${dinero(o.antes)}, ahora ${dinero(o.precio)} pesos.` },
      { t: T.intro + T.oferta + 0.1, texto: 'Enlace en ultraofertas punto m x.' },
    ];
  }
  const seg = [{ t: 0, texto: 'Ofertas de hoy en UltraOfertas.' }];
  ofs.forEach((o, i) => seg.push({ t: T.intro + i * T.oferta + 0.3, texto: `${tituloCorto(o.titulo, 6)}. De ${dinero(o.antes)} a ${dinero(o.precio)} pesos.` }));
  seg.push({ t: T.intro + ofs.length * T.oferta + 0.2, texto: 'Enlaces en ultraofertas punto m x.' });
  return seg;
}

function voz(segmentos, tmp) {
  if (spawnSync('edge-tts', ['--version'], { encoding: 'utf8' }).status !== 0) { log('edge-tts no está: sin voz'); return []; }
  const out = [];
  segmentos.forEach((s, i) => {
    const f = path.join(tmp, `voz${i}.mp3`);
    const r = spawnSync('edge-tts', ['--voice', 'es-MX-DaliaNeural', '--rate', '+8%', '--text', s.texto, '--write-media', f], { encoding: 'utf8' });
    if (r.status === 0 && fs.existsSync(f) && fs.statSync(f).size > 1000) out.push({ f, t: s.t });
    else log('voz falló en el tramo', i, (r.stderr || '').slice(0, 160));
  });
  return out;
}

export function textoPublicacion(ofs, modo, sitio) {
  const web = sitio || 'https://ultraofertas.mx/';
  const tags = '#Publicidad #ofertas #descuentos #Mexico #ofertasMX';
  if (modo === 'uno') {
    const o = ofs[0];
    return [`🔥 ${tituloCorto(o.titulo, 14)}`, `✅ Ahora $${dinero(o.precio)} (antes $${dinero(o.antes)}, -${o.descuento}%)${o.tienda ? ' en ' + o.tienda : ''}`,
      '', `👉 Enlace en ${web.replace(/^https?:\/\//, '').replace(/\/$/, '')} y en nuestro Telegram @UltraOfertasMXCanal`, '', tags, 'Precio al momento de publicar; puede cambiar.'].join('\n');
  }
  const l = ['🔥 Ofertas de hoy en UltraOfertas', ''];
  ofs.forEach((o, i) => l.push(`${i + 1}. ${tituloCorto(o.titulo)} — $${dinero(o.precio)} (-${o.descuento}%)`));
  l.push('', '👉 Enlaces en ' + web.replace(/^https?:\/\//, '').replace(/\/$/, ''), '', tags, 'Precios al momento de publicar; pueden cambiar.');
  return l.join('\n');
}

// opciones: { ofertas, modo:'uno'|'top', tema:0..3, salida, nombre, sitio }
export async function renderClip(op) {
  const T = TIEMPOS[op.modo];
  const tmp = path.join(op.salida, '_tmp_' + op.nombre);
  fs.rmSync(tmp, { recursive: true, force: true });
  fs.mkdirSync(path.join(tmp, 'f'), { recursive: true });
  const ofs = op.ofertas.map(o => ({ ...o }));
  for (const [i, o] of ofs.entries()) {
    o.sin_foto = SIN_FOTOS_AMAZON && o.es_amazon ? 1 : 0;
    if (!o.sin_foto && o.imagen) {
      try { o.imagen_local = pathToFileURL(await bajarImagen(o.imagen, path.join(tmp, `img${i}.jpg`))).href; }
      catch (e) { log('sin imagen', o.id, e.message); o.sin_foto = 1; }
    } else if (!o.imagen) o.sin_foto = 1;
  }
  const total = T.intro + ofs.length * T.oferta + T.outro;
  const frames = Math.round(total * FPS);
  const fecha = new Date().toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'America/Mexico_City' });

  const nav = await chromium.launch();
  try {
    const pag = await nav.newPage({ viewport: { width: 1080, height: 1920 }, deviceScaleFactor: 1 });
    await pag.goto(pathToFileURL(path.join(DIR, 'video.html')).href);
    await pag.evaluate(d => { window.DATOS = d; montar(); }, { fecha, ofertas: ofs, modo: op.modo, tiempos: T, tema: TEMAS[op.tema % TEMAS.length] });
    await pag.evaluate(() => Promise.all([...document.images].map(i => i.complete ? 1 : new Promise(r => { i.onload = i.onerror = r; }))));
    for (let f = 0; f < frames; f++) {
      await pag.evaluate(t => setT(t), f / FPS);
      await pag.screenshot({ path: path.join(tmp, 'f', String(f).padStart(5, '0') + '.jpg'), type: 'jpeg', quality: 88 });
    }
  } finally { await nav.close(); }

  const pistas = process.env.VOZ === '1' ? voz(narracion(ofs, op.modo, T), tmp) : [];
  const video = path.join(op.salida, op.nombre + '.mp4');
  const args = ['-y', '-loglevel', 'error', '-framerate', String(FPS), '-i', path.join(tmp, 'f', '%05d.jpg')];
  if (pistas.length) {
    pistas.forEach(p => args.push('-i', p.f));
    const parts = pistas.map((p, i) => `[${i + 1}:a]adelay=${Math.round(p.t * 1000)}|${Math.round(p.t * 1000)}[a${i}]`);
    args.push('-filter_complex', parts.join(';') + ';' + pistas.map((_, i) => `[a${i}]`).join('') + `amix=inputs=${pistas.length}:normalize=0,apad[aout]`, '-map', '0:v', '-map', '[aout]');
  } else {
    args.push('-f', 'lavfi', '-i', 'anullsrc=channel_layout=stereo:sample_rate=48000', '-map', '0:v', '-map', '1:a');
  }
  args.push('-t', String(total), '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '22', '-pix_fmt', 'yuv420p', '-r', String(FPS),
    '-c:a', 'aac', '-b:a', '128k', '-ar', '48000', '-ac', '2', '-movflags', '+faststart', video);
  execFileSync('ffmpeg', args, { stdio: ['ignore', 'ignore', 'inherit'] });
  fs.rmSync(tmp, { recursive: true, force: true });
  const texto = textoPublicacion(ofs, op.modo, op.sitio);
  fs.writeFileSync(video.replace(/\.mp4$/, '.txt'), texto);
  log('listo:', path.basename(video), total + 's', (fs.statSync(video).size / 1e6).toFixed(1) + ' MB', pistas.length ? 'con voz' : 'sin voz');
  return { video, texto, titulo: op.modo === 'uno' ? tituloCorto(ofs[0].titulo, 12) : 'Ofertas de hoy en México', segundos: total };
}
