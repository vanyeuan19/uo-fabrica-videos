/* Funciones que comparten la ventanita, el aviso y el fondo. */
const UO = 'https://ultraofertas.mx';
const CADA = 6 * 3600e3;
/* Señales de que la visita ya viene por el enlace de otra página */
const MARCAS = ['awc', 'irclickid', 'clickref', 'cjevent', 'tduid', 'admitad_uid', 'afsrc', 'affid', 'aff_id', 'aff_fcid', 'aff_trace_key', 'af_click_lookback', 'sclid', 'wmlspartner', 'ranmid', 'ransiteid', 'clickid', 'click_id', 'subid', 'subid1', 'trackerid', 'zanpid', 'gclsrc_aff'];

async function tiendas() {
  const g = await chrome.storage.local.get(['lista', 'cuando']);
  if (g.lista && Date.now() - g.cuando < CADA) return g.lista;
  try {
    const r = await fetch(UO + '/wp-json/uocx/v1/tiendas');
    const d = await r.json();
    if (!r.ok || !Array.isArray(d.t) || !d.t.length) throw 0;
    await chrome.storage.local.set({ lista: d.t, cuando: Date.now() });
    return d.t;
  } catch (e) { return g.lista || []; }
}
function tiendaDe(url, lista) {
  let h; try { const u = new URL(url); if (u.protocol !== 'https:') return null; h = u.hostname.replace(/^www\./, ''); } catch (e) { return null; }
  let m = null;
  for (const t of lista) if ((h === t.d || h.endsWith('.' + t.d)) && (!m || t.d.length > m.d.length)) m = t;
  return m;
}
/* Solo la dirección del producto: sin parámetros ni nada personal */
function limpia(url) { const u = new URL(url); return u.origin + u.pathname; }
function deOtro(url) {
  try {
    const p = new URL(url).searchParams;
    for (const k of p.keys()) if (MARCAS.includes(k.toLowerCase())) return true;
    return /affiliat|afiliad|partner/i.test((p.get('utm_medium') || '') + (p.get('utm_source') || ''));
  } catch (e) { return false; }
}
/* 'nada' | 'activo' | 'otro' */
async function estado(t, url) {
  const { act = {}, otro = {} } = await chrome.storage.local.get(['act', 'otro']);
  const a = act[t.id], ahora = Date.now();
  if (deOtro(url)) {
    if (a && ahora - a.t < 15 * 60e3) { if (!a.ok) { a.ok = 1; act[t.id] = a; await chrome.storage.local.set({ act }); } return { e: 'activo', t: a.t }; }
    otro[t.d] = ahora; await chrome.storage.local.set({ otro }); return { e: 'otro' };
  }
  if (a && (a.ok || ahora - a.t < 3 * 60e3) && ahora - a.t < 24 * 3600e3 && !(otro[t.d] > a.t)) return { e: 'activo', t: a.t };
  if (otro[t.d] && ahora - otro[t.d] < 30 * 60e3) return { e: 'otro' };
  return { e: 'nada' };
}
/* Solo se llama cuando la persona toca «Activar cashback» */
async function activa(t, url, tab) {
  if (!t.id || !t.c) return;
  const { act = {} } = await chrome.storage.local.get('act');
  for (const k in act) if (Date.now() - act[k].t > 48 * 3600e3) delete act[k];
  act[t.id] = { t: Date.now(), ok: 0 };
  await chrome.storage.local.set({ act });
  await chrome.tabs.update(tab, { url: UO + '/?uorec_ir=' + t.id + '&ext=1&dl=' + encodeURIComponent(limpia(url)) });
}

/* ---------- precio de la página: se lee solo al abrir la ventana y se queda en la computadora ---------- */
function leePagina() {
  const num = v => { let s = String(v == null ? '' : v).replace(/[^\d.,]/g, ''); if (/,\d{1,2}$/.test(s) && !/\.\d{1,2}$/.test(s)) s = s.replace(/\./g, '').replace(',', '.'); s = s.replace(/,/g, ''); const n = parseFloat(s); return n > 0 && n < 1e7 ? n : 0; };
  let p = 0, n = '', mon = '';
  const mira = o => {
    if (!o || typeof o !== 'object') return;
    if (Array.isArray(o)) return o.forEach(mira);
    if (!n && [].concat(o['@type'] || []).some(t => /^Product(Group)?$/.test(t))) { n = String(o.name || '').slice(0, 180); const f = [].concat(o.offers || [])[0] || {}; p = num(f.price || f.lowPrice || (f.priceSpecification || {}).price); mon = f.priceCurrency || ''; }
    if (o['@graph']) mira(o['@graph']);
  };
  document.querySelectorAll('script[type="application/ld+json"]').forEach(s => { try { mira(JSON.parse(s.textContent)); } catch (e) {} });
  const m = q => (document.querySelector(q) || {}).content;
  if (!p) { p = num(m('meta[property="product:price:amount"]') || m('meta[property="og:price:amount"]') || m('[itemprop="price"]') || (document.querySelector('[itemprop="price"]') || {}).textContent); mon = mon || m('meta[property="product:price:currency"]') || m('[itemprop="priceCurrency"]') || ''; }
  if (!n && p) n = String(m('meta[property="og:title"]') || (document.querySelector('h1') || {}).textContent || '').trim().slice(0, 180);
  let l = 0;
  if (p) for (const e of document.querySelectorAll('del,s,[data-seo-id*="strike"]')) { const r = e.getBoundingClientRect(); if (!r.width || r.top + scrollY > 1400) continue; const v = num((e.textContent.match(/\$\s?[\d.,]+/) || [''])[0]); if (v > p * 1.02 && v < p * 6) { l = v; break; } }
  return { p, n, l, mon };
}
/* Compara contra lo que ha costado de verdad. h = [[día, precio]…] */
function mediana(h) { const x = h.map(v => v[1]).sort((a, b) => a - b); return x[Math.floor(x.length / 2)] || 0; }
function veredicto(d, pag) {
  const h = d && d.precio && d.precio.h || [], ult = d && d.precio ? d.precio.p : 0;
  let v = pag && pag.p && (!pag.mon || pag.mon === 'MXN') ? pag.p : 0; const med = mediana(h);
  if (v && med && (v > med * 5 || v < med / 5)) v = 0; /* otra variante u otro dato: no se usa */
  const x = v || ult; if (!x) return null;
  if (h.length < 4) return { k: 'x', t: 'Aún no podemos decirte', p: x, s: h.length ? 'Lo seguimos hace poco. En unos días ya habrá con qué comparar.' : 'Todavía no tenemos su historial.' };
  const min = Math.min(...h.map(y => y[1])), dias = Math.round((Date.now() - Date.parse(h[0][0])) / 864e5), en = dias >= 85 ? 'en 90 días' : `en ${dias} días`;
  const r = { p: x, med, min, dias, n: h.length, dif: Math.round((1 - x / med) * 100) };
  if (pag && v && pag.l && h.length >= 10) r.anuncia = Math.round((1 - v / pag.l) * 100);
  if (x < min * .45) return { ...r, k: 'd', t: 'Ten cuidado', s: 'Está muy por debajo de lo más bajo que hemos visto. Puede ser un error de precio o un vendedor falso: revisa quién vende.' };
  const bien = h.length < 10 ? 'Va bien, pero lo seguimos hace poco' : 'Cómpralo, es buen precio';
  if (x <= min * 1.005 && x <= med * .97) return { ...r, k: 'b', t: bien, s: `Es lo más bajo que ha costado ${en}.` };
  if (x <= med * .93) return { ...r, k: 'b', t: bien, s: `Está ${r.dif}% abajo de lo que suele costar.` };
  if (x >= med * 1.07) return { ...r, k: 'm', t: 'Mejor espera', s: `Está ${-r.dif}% más caro de lo que suele costar.` };
  return { ...r, k: 'n', t: 'Es su precio normal', s: 'Cuesta casi lo mismo de siempre. Si no te urge, puedes esperar.' };
}
/* ---------- calculadora ---------- */
function calcula(c) {
  const z = v => Math.max(0, Number(v) || 0), r2 = v => Math.round(v * 100) / 100;
  const base = Math.max(0, z(c.precio) - z(c.cupon)), pct = Math.min(100, z(c.pct)), llega = base >= z(c.minimo);
  const bruto = base * pct / 100, tope = z(c.tope), desc = llega ? (tope ? Math.min(bruto, tope) : bruto) : 0, luego = c.tipo === 'luego';
  const hoy = r2(base + z(c.envio) - (luego ? 0 : desc)), final = r2(base + z(c.envio) - desc), msi = z(c.msi) > 1 ? Math.round(z(c.msi)) : 0;
  return { hoy, regresan: luego ? r2(desc) : 0, final, desc: r2(desc), mes: msi ? r2(hoy / msi) : 0, msi, llega, falta: llega ? 0 : r2(z(c.minimo) - base), topado: !!(llega && tope && bruto > tope), rinde: tope && pct ? r2(tope / pct * 100) : 0, real: z(c.precio) ? Math.round((1 - (final - z(c.envio)) / z(c.precio)) * 1000) / 10 : 0 };
}
/* ---------- mi lista: vive en esta computadora ---------- */
async function miLista() { return (await chrome.storage.local.get('mia')).mia || []; }
async function revisaLista() {
  const l = await miLista(), bajo = [];
  for (const x of l) {
    if (Date.now() - (x.rev || 0) < 3 * 3600e3) continue;
    try { const r = await fetch(UO + '/wp-json/uocx/v1/producto?' + new URLSearchParams({ u: x.u, t: x.n })); if (r.status === 429) break; if (!r.ok) continue; const d = await r.json(); x.rev = Date.now(); if (d.precio) { x.p = d.precio.p; x.visto = d.precio.visto; if (x.q && x.p <= x.q && x.avi !== x.p) { x.avi = x.p; bajo.push(x); } } } catch (e) { break; }
  }
  /* si la persona cambió la lista mientras tanto, solo se actualizan los que siguen */
  const y = await miLista(); await chrome.storage.local.set({ mia: y.map(a => { const b = l.find(c => c.u === a.u); return b ? { ...a, p: b.p, visto: b.visto, rev: b.rev, avi: b.avi } : a; }) });
  return bajo;
}
