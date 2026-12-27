const $ = i => document.getElementById(i);
const N = (t, x, c) => { const n = document.createElement(t); if (x != null) n.textContent = x; if (c) n.className = c; return n; };
const M = v => '$' + Number(v).toLocaleString('es-MX', { minimumFractionDigits: v % 1 ? 2 : 0, maximumFractionDigits: 2 });
const F = d => new Date(d + 'T12:00:00').toLocaleDateString('es-MX', { day: 'numeric', month: 'short' });
/* solo se abren direcciones de nuestro sitio */
const nuestra = u => { try { return new URL(u).origin === UO; } catch (e) { return false; } };
const pide = async (r, p) => { const q = await fetch(UO + '/wp-json/uocx/v1/' + r + (p ? '?' + new URLSearchParams(p) : '')); if (!q.ok) throw 0; return q.json(); };

function oferta(o, i) {
  if (!nuestra(o.u)) return '';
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
  s.append(E('path', { d: pt, fill: 'none', stroke: '#2A56C6', 'stroke-width': 3, 'stroke-linejoin': 'round' })); return [s, a, b];
}

const cb = (c, n) => c.replace(/^(Hasta )?(\S+)/, '$1$2 de cashback') + ' en ' + n;
function pintaTienda(t, e, url, tab) {
  const s = $('tienda'); s.hidden = false; s.replaceChildren();
  if (!t.c) { s.className = 'no'; s.append(N('h2', t.n + (t.id ? ' no da cashback por ahora' : ' no da cashback')), N('p', 'Revisa si hay cupones o una oferta parecida.')); return; }
  s.className = '';
  if (e.e === 'activo') { s.append(N('h2', 'Cashback activado en ' + t.n), N('p', 'Termina tu compra en esta misma visita, sin abrir otros enlaces. Si iniciaste sesión, la activación aparece en Mi cashback.')); return; }
  s.append(N('h2', cb(t.c, t.n)));
  if (e.e === 'otro') { s.append(N('p', 'Llegaste aquí por el enlace de otra página, así que no lo cambiamos. Si quieres usar el nuestro, entra a la tienda desde ultraofertas.mx en otro momento.')); return; }
  const b = N('button', 'Activar cashback', 'p'); b.onclick = async () => { b.disabled = true; b.textContent = 'Abriendo la tienda…'; await activa(t, url, tab); window.close(); };
  s.append(N('p', `Te llevamos a esta misma página por nuestro enlace de afiliado. La tienda confirma la compra en unos ${t.v || 60} días.`), b);
}
function pintaProducto(d, t, url) {
  if (d.precio) { const p = d.precio, s = $('precio'); s.hidden = false; s.replaceChildren(N('h2', 'Historial de precio'), N('div', M(p.p), 'n'), N('p', 'Último precio que vimos, ' + p.visto, 's'), N('div', p.nota, 'nota' + ({ b: ' b2', m: ' m2' }[p.nivel] || '')));
    if (p.h && p.h.length > 1) { const [g, a, b] = grafica(p.h), j = N('p', null, 'eje'); j.append(N('span', `${F(p.h[0][0])}: ${M(p.h[0][1])}`), N('span', b > a ? `Más bajo ${M(a)}, más alto ${M(b)}` : 'Sin cambios')); s.append(g, j); } }
  if (d.alerta) { const s = $('precio'); if (s.hidden) { s.hidden = false; s.replaceChildren(N('h2', '¿Esperas a que baje?'), N('p', 'Dinos cuánto quieres pagar y te avisamos.')); } const a = N('a', 'Vigilar este precio', 'b'); a.target = '_blank'; a.href = UO + '/ofertas/?' + new URLSearchParams({ ver: 'alertas', pr: limpia(url) }); s.append(a); }
  const o = $('otras'), mas = (d.otras || []).filter(x => nuestra(x.u));
  if (mas.length) { o.hidden = false; const ba = d.precio && mas.find(x => x.p < d.precio.p); o.append(N('h2', ba ? `Está ${M(Math.round((d.precio.p - ba.p) * 100) / 100)} más barato en ${ba.n}` : 'El mismo modelo en otra tienda')); const u = N('ul'); mas.forEach(x => { const l = N('li'), a = N('a', `${x.n}: ${M(x.p)}`); a.href = x.u; a.target = '_blank'; l.append(a); u.append(l); }); o.append(u); }
  if (d.parecidos && d.parecidos.length) { o.hidden = false; o.append(N('h2', 'Ofertas parecidas')); d.parecidos.forEach((x, i) => o.append(oferta(x, i))); }
  if (d.cupones && d.cupones.length) { const s = $('cupones'); s.hidden = false; s.replaceChildren(N('h2', 'Cupones de ' + t.n)); const u = N('ul'); d.cupones.forEach(c => { const l = N('li'), x = N('span', c.t), b = N('button', c.c); if (c.v) x.append(N('small', 'Vence el ' + F(c.v))); b.setAttribute('aria-label', 'Copiar ' + c.c); b.onclick = async () => { await navigator.clipboard.writeText(c.c); b.textContent = 'Copiado'; setTimeout(() => b.textContent = c.c, 1600); }; l.append(x, b); u.append(l); }); s.append(u, N('p', 'Pégalo en el carrito de la tienda. Puede tener condiciones.', 's')); }
}

async function abre() {
  $('todo').hidden = false;
  const l = await tiendas(), [tab] = await chrome.tabs.query({ active: true, currentWindow: true }), url = tab && tab.url || '', t = tiendaDe(url, l);
  const g = await chrome.storage.local.get('avisar'), p = (await chrome.permissions.getAll()).origins || []; $('avisar').checked = !!g.avisar && p.length > 0;
  if (t) { pintaTienda(t, t.c ? await estado(t, url) : {}, url, tab.id); pide('producto', { u: limpia(url), t: (tab.title || '').slice(0, 180) }).then(d => pintaProducto(d, t, url)).catch(() => {}); }
  pide('hoy').then(d => lista('Ofertas de hoy', d, 'No hay ofertas para mostrar ahora.')).catch(() => lista('Ofertas de hoy', [], 'No hubo conexión con ultraofertas.mx. Inténtalo más tarde.'));
}
$('busca').onsubmit = async e => { e.preventDefault(); const q = e.target.q.value.trim(); if (q.length < 3) return; lista('Buscando…', [], ''); try { lista(`Ofertas de «${q}»`, await pide('busca', { q }), 'No encontramos ofertas vigentes. Prueba con otra palabra.'); } catch (x) { lista('No se pudo buscar', [], 'Revisa tu conexión e inténtalo otra vez.'); } $('lista').scrollIntoView(); };
$('avisar').onchange = async e => {
  const o = chrome.runtime.getManifest().optional_host_permissions;
  if (e.target.checked) { const si = await chrome.permissions.request({ origins: o }); await chrome.storage.local.set({ avisar: si }); e.target.checked = si; }
  else { await chrome.storage.local.set({ avisar: false }); await chrome.permissions.remove({ origins: o }).catch(() => {}); }
  chrome.runtime.sendMessage({ q: 'avisos' });
};
$('acepto').onclick = async () => { await chrome.storage.local.set({ acepto: 1 }); $('permiso').hidden = true; abre(); };
chrome.storage.local.get('acepto').then(g => g.acepto ? abre() : $('permiso').hidden = false);
