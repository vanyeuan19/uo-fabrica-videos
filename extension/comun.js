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
