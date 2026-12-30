const $ = i => document.getElementById(i);
const N = (t, x, c) => { const n = document.createElement(t); if (x != null) n.textContent = x; if (c) n.className = c; return n; };
const M = v => '$' + Number(v).toLocaleString('es-MX', { minimumFractionDigits: v % 1 ? 2 : 0, maximumFractionDigits: 2 });
const F = d => new Date(d + 'T12:00:00').toLocaleDateString('es-MX', { day: 'numeric', month: 'short' });
/* solo se abren direcciones de nuestro sitio */
const nuestra = u => { try { return new URL(u).origin === UO; } catch (e) { return false; } };
const pide = async (r, p) => { const q = await fetch(UO + '/wp-json/uocx/v1/' + r + (p ? '?' + new URLSearchParams(p) : '')); if (!q.ok) throw 0; return q.json(); };

function oferta(o, i) {
  if (!nuestra(o.u) || /^amazon/i.test(o.t || '')) return ''; /* Amazon no permite sus precios ni enlaces dentro de extensiones */
  const a = N('a', null, 'of' + (i ? '' : ' f')); a.href = o.u; a.target = '_blank';
  const g = N('img'); g.alt = ''; g.loading = 'lazy'; if (nuestra(o.i)) g.src = o.i;
  const d = N('div'); d.append(N('b', M(o.p)), ' '); if (o.d) d.append(N('i', '-' + o.d + '%'), ' '); d.append(N('small', o.t ? 'en ' + o.t : ''), N('span', o.n)); a.append(g, d); return a;
}
function lista(titulo, l, vacio) { const s = $('lista'); s.replaceChildren(N('h2', titulo)); if (l.length) l.forEach((o, i) => s.append(oferta(o, i))); else s.append(N('p', vacio, 's')); }

function grafica(h) {
  const v = h.map(x => x[1]), a = Math.min(...v), b = Math.max(...v), t0 = Date.parse(h[0][0]), dt = Math.max(1, Date.parse(h.at(-1)[0]) - t0);
  const pt = h.map((x, i) => { const px = (4 + 332 * (Date.parse(x[0]) - t0) / dt).toFixed(1), py = (b > a ? 84 - 72 * (x[1] - a) / (b - a) : 48).toFixed(1); return i ? `H${px}V${py}` : `M${px} ${py}`; }).join('');
  const E = (t, o) => { const n = document.createElementNS('http://www.w3.org/2000/svg', t); for (const k in o) n.setAttribute(k, o[k]); return n; };
  const s = E('svg', { viewBox: '0 0 340 92', role: 'img', 'aria-label': `Precio entre ${M(a)} y ${M(b)}` });
  const m = mediana(h), my = b > a ? 84 - 72 * (m - a) / (b - a) : 48; if (b > a) s.append(E('path', { d: `M4 ${my.toFixed(1)}H336`, stroke: 'currentColor', 'stroke-opacity': .35, 'stroke-width': 2, 'stroke-dasharray': '5 5' }));
  s.append(E('path', { d: pt, fill: 'none', class: 'ln', 'stroke-width': 3, 'stroke-linejoin': 'round' })); return [s, a, b];
}

const cb = (c, n) => c.replace(/^(Hasta )?(\S+)/, '$1$2 de cashback') + ' en ' + n;
function pintaTienda(t, e, url, tab) {
  const s = $('tienda'); s.hidden = false; s.replaceChildren(); s.className = 'c';
  if (!t.c) { s.hidden = true; return; }
  s.className = 'c cb';
  if (e.e === 'activo') { s.append(N('h2', 'Cashback activado en ' + t.n), N('p', 'Termina tu compra en esta misma visita, sin abrir otros enlaces. Si iniciaste sesión, la activación aparece en Mi cashback.')); return; }
  s.append(N('h2', cb(t.c, t.n)));
  if (e.e === 'otro') { s.append(N('p', 'Llegaste aquí por el enlace de otra página, así que no lo cambiamos. Si quieres usar el nuestro, entra a la tienda desde ultraofertas.mx en otro momento.')); return; }
  const b = N('button', 'Activar cashback', 'p'); b.onclick = async () => { b.disabled = true; b.textContent = 'Abriendo la tienda…'; await activa(t, url, tab); window.close(); };
  s.append(N('p', `Te llevamos a esta misma página por nuestro enlace de afiliado. La tienda confirma la compra en unos ${t.v || 60} días.`), b);
}
let AQ = { u: '', n: '', p: 0, seg: 0 };
const CARA = { b: 'bueno', n: 'cara', m: 'malo', d: 'triste', x: 'cara' };
function pintaVer(d, t, url, pag) {
  const s = $('ver'), v = d ? veredicto(d, pag) : null; s.replaceChildren(); const ama = t && /^(amazon|mercadolibre)\./.test(t.d);
  const cab = (k, a, b) => { s.className = 'c v k' + k; const g = N('img'); g.src = `balam/${CARA[k]}.webp`; g.alt = ''; g.width = g.height = 60; const w = N('div'); w.append(N('h1', a), N('p', b)); const x = N('div', null, 'vt'); x.append(g, w); s.append(x); };
  if (!d) { cab('x', 'No pudimos revisarlo', 'No hubo conexión con ultraofertas.mx. Inténtalo más tarde.'); return; }
  if (!d.alerta && !d.precio) { cab('x', 'Abre un producto', `Entra a la página de un producto en ${t.n} y te decimos si es buen precio.`); return; }
  if (ama) cab('x', `En ${t.n} no mostramos historial`, 'Pon el precio que quieres pagar y te avisamos cuando llegue.');
  else if (v) cab(v.k, v.t, v.s); else cab('x', 'Todavía no lo seguimos', 'Toca «Avísame si baja» y empezamos a seguirlo hoy.');
  if (v && !ama) {
    if (v.med) { const f = N('div', null, 'nums'); [['Ahora', v.p], ['Suele costar', v.med], ['Mínimo visto', v.min]].forEach(([a, b]) => { const x = N('div'); x.append(N('small', a), N('b', M(b))); f.append(x); }); s.append(f); }
    if (v.anuncia > 4 && v.med) s.append(N('p', v.dif >= v.anuncia - 5 ? `La tienda anuncia ${v.anuncia}% de descuento y es real.` : v.dif > 2 ? `La tienda anuncia ${v.anuncia}% de descuento. Contra lo que suele costar, son ${v.dif}%.` : `La tienda anuncia ${v.anuncia}% de descuento, pero ${v.dif < -3 ? 'está más caro que de costumbre' : 'cuesta casi lo mismo de siempre'}.`, 'nota' + (v.dif >= v.anuncia - 5 ? ' b2' : ' m2')));
    const h = d.precio && d.precio.h || []; if (h.length > 3) { const [g, a, b] = grafica(h), j = N('p', null, 'eje'); j.append(N('span', F(h[0][0])), N('span', b > a ? 'La línea punteada es su precio usual' : 'Sin cambios'), N('span', F(h.at(-1)[0]))); s.append(g, j); }
  }
  const f = N('div', null, 'dos'), a = N('a', 'Avísame si baja', v && v.k === 'b' ? 'b' : 'p'); a.target = '_blank'; a.href = UO + '/ofertas/?' + new URLSearchParams({ ver: 'alertas', pr: limpia(url) }); f.append(a);
  if (v && !ama && d.precio) { const g = N('button', 'Guardar en mi lista', 'b'); g.onclick = async () => { const l = await miLista(), u = limpia(url); if (!l.some(x => x.u === u)) { l.unshift({ u, n: AQ.n, p: d.precio.p, visto: d.precio.visto, q: Math.floor(Math.min(v.p, v.med || v.p) * .95), t: t.n, rev: Date.now() }); await chrome.storage.local.set({ mia: l.slice(0, 30) }); } g.textContent = 'Guardado'; g.disabled = true; pintaMia(); }; miLista().then(l => { if (l.some(x => x.u === limpia(url))) { g.textContent = 'Guardado'; g.disabled = true; } }); f.append(g); }
  s.append(f); if (d.precio && !ama) s.append(N('p', 'Última lectura nuestra: ' + d.precio.visto + '.', 's'));
}
function pintaExtras(d, t) {
  const o = $('otras'), ref = AQ.p || d.precio && d.precio.p || 0, mas = (d.otras || []).filter(x => nuestra(x.u)); o.replaceChildren();
  if (mas.length) { o.hidden = false; const ba = ref && mas.find(x => x.p < ref); o.append(N('h2', ba ? `Está ${M(Math.round((ref - ba.p) * 100) / 100)} más barato en ${ba.n}` : 'El mismo modelo en otra tienda')); const u = N('ul'); mas.forEach(x => { const l = N('li'), a = N('a'); a.append(N('span', x.n), N('b', M(x.p))); a.href = x.u; a.target = '_blank'; l.append(a); u.append(l); }); o.append(u); }
  if (d.parecidos && d.parecidos.length) { o.hidden = false; o.append(N('h2', 'Ofertas parecidas')); d.parecidos.forEach((x, i) => o.append(oferta(x, i))); }
  if (d.cupones && d.cupones.length && !/^amazon/i.test(t.n)) { const s = $('cupones'); s.hidden = false; s.replaceChildren(N('h2', 'Cupones de ' + t.n)); const u = N('ul'); d.cupones.forEach(c => { const l = N('li'), x = N('span', c.t), b = N('button', c.c); if (c.v) x.append(N('small', 'Vence el ' + F(c.v))); b.setAttribute('aria-label', 'Copiar ' + c.c); b.onclick = async () => { await navigator.clipboard.writeText(c.c); b.textContent = 'Copiado'; setTimeout(() => b.textContent = c.c, 1600); }; l.append(x, b); u.append(l); }); s.append(u, N('p', 'Pégalo en el carrito de la tienda. Puede tener condiciones.', 's')); }
}
async function pintaMia() {
  const l = await miLista(), c = $('mia'); c.replaceChildren(); $('t-mia').textContent = l.length ? `Mi lista (${l.length})` : 'Mi lista';
  if (!l.length) { c.append(N('p', 'Guarda productos desde la pestaña Precio y aquí verás si bajaron.')); return; }
  l.forEach(x => {
    const d = N('div', null, 'it' + (x.q && x.p <= x.q ? ' ya' : '')), a = N('a', x.n); a.href = x.u; a.target = '_blank'; a.rel = 'noopener';
    const q = N('label', 'Avisar en $'), i = N('input'); i.inputMode = 'decimal'; i.value = x.q || ''; i.onchange = async () => { const y = await miLista(), z = y.find(k => k.u === x.u); if (z) { z.q = parseFloat(i.value.replace(/[^\d.]/g, '')) || 0; z.avi = 0; await chrome.storage.local.set({ mia: y }); pintaMia(); } }; q.append(i);
    const b = N('button', 'Quitar'); b.setAttribute('aria-label', 'Quitar ' + x.n); b.onclick = async () => { await chrome.storage.local.set({ mia: (await miLista()).filter(k => k.u !== x.u) }); pintaMia(); };
    const p = N('p'); p.append(N('b', M(x.p)), ` en ${x.t}, visto el ${x.visto}`); const f = N('div', null, 'fi'); f.append(q, b); d.append(a, p, f); if (d.classList.contains('ya')) d.append(N('p', 'Ya llegó a tu precio.', 'nota b2')); c.append(d);
  });
}
/* calculadora */
const FC = $('v-calc');
function leeCalc() { const o = {}; for (const k of ['precio', 'pct', 'tope', 'minimo', 'cupon', 'envio']) o[k] = parseFloat(FC[k].value.replace(/[^\d.]/g, '')) || 0; o.msi = FC.msi.value; o.tipo = FC.tipo.value; return o; }
function pintaCalc() {
  const c = leeCalc(), r = calcula(c), o = $('res'); o.replaceChildren(); const { precio, ...g } = c; chrome.storage.local.set({ calc: g });
  if (!c.precio) { o.append(N('p', 'Escribe el precio para empezar.')); return; }
  const f = (a, b, k) => { const x = N('div', null, k); x.append(N('span', a), N('b', b)); return x; };
  o.append(f('Pagas hoy', M(r.hoy), 'gr')); if (r.mes) o.append(f(`${r.msi} meses de`, M(r.mes))); if (r.regresan) o.append(f('Te regresan después', M(r.regresan)), f('Te sale en', M(r.final)));
  if (r.desc || c.cupon) o.append(f('Descuento real', r.real + '%'));
  if (!r.llega) o.append(N('p', `Te faltan ${M(r.falta)} para la compra mínima, así que el descuento no aplica.`, 'nota m2'));
  else if (r.topado) o.append(N('p', `Llegaste al tope. El descuento completo rinde en compras de hasta ${M(r.rinde)}.`, 'nota m2'));
}
FC.oninput = pintaCalc; FC.onsubmit = e => e.preventDefault();
async function copiaYAbre(ruta) { await navigator.clipboard.writeText(limpia(AQ.u)).catch(() => {}); chrome.tabs.create({ url: UO + ruta }); }
$('publica').onclick = () => copiaYAbre('/add-deal/'); $('caza').onclick = () => copiaYAbre('/cazadores/');

const T = ['precio', 'calc', 'mia', 'hoy'];
function ve(k, foco) { T.forEach(x => { const s = x === k, b = $('t-' + x); b.setAttribute('aria-selected', s); b.tabIndex = s ? 0 : -1; $('v-' + x).hidden = !s; if (s && foco) b.focus(); }); if (k === 'hoy' && !ve.h) { ve.h = 1; pide('hoy').then(d => lista('Ofertas de hoy', d, 'No hay ofertas para mostrar ahora.')).catch(() => lista('Ofertas de hoy', [], 'No hubo conexión con ultraofertas.mx. Inténtalo más tarde.')); } if (k === 'mia' && !ve.m) { ve.m = 1; revisaLista().then(pintaMia); } scrollTo(0, 0); }
T.forEach((k, i) => { const b = $('t-' + k); b.onclick = () => ve(k); b.onkeydown = e => { const n = { ArrowRight: 1, ArrowLeft: -1 }[e.key]; if (n) { e.preventDefault(); ve(T[(i + n + 4) % 4], 1); } }; });

async function abre() {
  $('todo').hidden = false;
  const l = await tiendas(), [tab] = await chrome.tabs.query({ active: true, currentWindow: true }), url = tab && tab.url || '', t = tiendaDe(url, l);
  const g = await chrome.storage.local.get(['avisar', 'nota', 'calc']), pe = await chrome.permissions.getAll(); $('avisar').checked = !!g.avisar && (pe.origins || []).length > 0; $('nota').checked = !!g.nota && (pe.permissions || []).includes('notifications');
  if (g.calc) for (const k in g.calc) if (FC[k]) { if (k === 'tipo' || k === 'msi') FC[k].value = g.calc[k]; else FC[k].value = g.calc[k] || ''; }
  let pag = null; if (/^https?:/.test(url)) try { pag = (await chrome.scripting.executeScript({ target: { tabId: tab.id }, func: leePagina }))[0].result; } catch (e) {}
  const mx = pag && pag.p && (!pag.mon || pag.mon === 'MXN'); AQ = { u: url, n: (pag && pag.n || tab && tab.title || 'Producto').slice(0, 120), p: mx ? pag.p : 0 }; if (mx) FC.precio.value = pag.p; pintaMia(); pintaCalc();
  if (t) {
    ve('precio'); $('ver').className = 'c v kx'; $('ver').replaceChildren(N('p', 'Revisando su precio…')); pintaTienda(t, t.c ? await estado(t, url) : {}, url, tab.id);
    pide('producto', { u: limpia(url), t: AQ.n }).then(d => { pintaVer(d, t, url, pag); pintaExtras(d, t); $('haz').hidden = !(d.alerta || pag && pag.p); }).catch(() => pintaVer(null, t, url, pag));
  } else {
    const s = $('ver'); s.className = 'c v kx'; s.append(N('h1', pag && pag.p ? 'Esta tienda no está en nuestra lista' : 'Abre un producto en una tienda'), N('p', pag && pag.p ? 'Puedes buscar si lo tenemos en oferta en otra.' : 'Funciona en Walmart, Coppel, Elektra, Sam’s Club, Bodega Aurrera, Home Depot y más. En Amazon y Mercado Libre te avisamos si baja.'));
    if (pag && pag.p && AQ.n) { const b = N('button', 'Buscar ofertas parecidas', 'p'); b.onclick = () => { ve.h = 1; ve('hoy'); $('busca').q.value = AQ.n.split(/\s+/).slice(0, 4).join(' '); $('busca').requestSubmit(); }; s.append(b); }
    ve(pag && pag.p ? 'precio' : 'hoy');
  }
}
$('busca').onsubmit = async e => { e.preventDefault(); const q = e.target.q.value.trim(); if (q.length < 3) return; lista('Buscando…', [], ''); try { lista(`Ofertas de «${q}»`, await pide('busca', { q }), 'No encontramos ofertas vigentes. Prueba con otra palabra.'); } catch (x) { lista('No se pudo buscar', [], 'Revisa tu conexión e inténtalo otra vez.'); } $('lista').scrollIntoView(); };
$('avisar').onchange = async e => {
  const o = chrome.runtime.getManifest().optional_host_permissions;
  if (e.target.checked) { const si = await chrome.permissions.request({ origins: o }); await chrome.storage.local.set({ avisar: si }); e.target.checked = si; }
  else { await chrome.storage.local.set({ avisar: false }); await chrome.permissions.remove({ origins: o }).catch(() => {}); }
  chrome.runtime.sendMessage({ q: 'avisos' });
};
$('nota').onchange = async e => {
  let si = e.target.checked; if (si) si = await chrome.permissions.request({ permissions: ['notifications'] }); else chrome.permissions.remove({ permissions: ['notifications'] }).catch(() => {});
  e.target.checked = si; await chrome.storage.local.set({ nota: si }); chrome.runtime.sendMessage({ q: 'vigila' });
};
$('acepto').onclick = async () => { await chrome.storage.local.set({ acepto: 1 }); $('permiso').hidden = true; abre(); };
chrome.storage.local.get('acepto').then(g => g.acepto ? abre() : $('permiso').hidden = false);
