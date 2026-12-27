importScripts('comun.js');

async function dibujo(que) {
  const o = {};
  for (const n of [16, 32]) {
    const b = await createImageBitmap(await (await fetch(chrome.runtime.getURL(`iconos/${que}-${n}.png`))).blob());
    const x = new OffscreenCanvas(n, n).getContext('2d'); x.drawImage(b, 0, 0); o[n] = x.getImageData(0, 0, n, n);
  }
  return o;
}
/* El icono se enciende en tiendas con cashback. Lo decide el navegador: la extensión no se entera de qué página es. */
async function reglas() {
  const l = (await tiendas()).filter(t => t.id && t.c);
  if (!l.length) return;
  const img = await dibujo('si'), c = [];
  for (const t of l) c.push(new chrome.declarativeContent.PageStateMatcher({ pageUrl: { hostSuffix: '.' + t.d, schemes: ['https'] } }), new chrome.declarativeContent.PageStateMatcher({ pageUrl: { hostEquals: t.d, schemes: ['https'] } }));
  const e = chrome.declarativeContent.onPageChanged;
  await new Promise(f => e.removeRules(undefined, f));
  await new Promise(f => e.addRules([{ conditions: c, actions: [new chrome.declarativeContent.SetIcon({ imageData: img })] }], f));
}
/* Aviso dentro de la tienda: solo si la persona lo encendió y dio permiso */
async function avisos() {
  const { avisar } = await chrome.storage.local.get('avisar');
  const ya = (await chrome.scripting.getRegisteredContentScripts({ ids: ['aviso'] })).length;
  const p = (await chrome.permissions.getAll()).origins || [];
  if (avisar && p.length) {
    const s = { id: 'aviso', matches: p, js: ['aviso.js'], runAt: 'document_idle', persistAcrossSessions: true };
    ya ? await chrome.scripting.updateContentScripts([s]) : await chrome.scripting.registerContentScripts([s]);
  } else if (ya) await chrome.scripting.unregisterContentScripts({ ids: ['aviso'] });
}
const arranca = () => { reglas().catch(() => {}); avisos().catch(() => {}); };
chrome.runtime.onInstalled.addListener(arranca);
chrome.runtime.onStartup.addListener(arranca);
chrome.permissions.onAdded.addListener(() => avisos());
chrome.permissions.onRemoved.addListener(() => avisos());

chrome.runtime.onMessage.addListener((m, de, di) => {
  if (de.id !== chrome.runtime.id) return;
  (async () => {
    if (m.q === 'avisos') { await avisos(); return di(1); }
    if (!de.tab || !de.url) return di(null);
    const t = tiendaDe(de.url, await tiendas());
    if (!t || !t.c || /^(amazon|mercadolibre)\./.test(t.d)) return di(null);
    if (m.q === 'tienda') { const { callada = {} } = await chrome.storage.local.get('callada'); return di({ n: t.n, c: t.c, s: await estado(t, de.url), calla: callada[t.d] > Date.now() }); }
    if (m.q === 'activa' && (await estado(t, de.url)).e === 'nada') { await activa(t, de.url, de.tab.id); return di(1); }
    if (m.q === 'calla') { const { callada = {} } = await chrome.storage.local.get('callada'); callada[t.d] = Date.now() + 24 * 3600e3; await chrome.storage.local.set({ callada }); return di(1); }
    di(null);
  })().catch(() => di(null));
  return true;
});
