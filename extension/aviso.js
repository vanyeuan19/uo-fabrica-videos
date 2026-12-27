(async () => {
  if (window.top !== window || document.getElementById('uocx-aviso')) return;
  const d = await chrome.runtime.sendMessage({ q: 'tienda' });
  if (!d || d.calla || d.s.e === 'otro') return; /* si llegó por otro enlace, no se muestra nada */
  const h = document.createElement('div'); h.id = 'uocx-aviso';
  const r = h.attachShadow({ mode: 'closed' }), N = (t, x, c) => { const n = document.createElement(t); if (x) n.textContent = x; if (c) n.className = c; return n; };
  const s = N('style'); s.textContent = ':host{all:initial;position:fixed;z-index:2147483000;right:20px;bottom:20px}.c{box-sizing:border-box;width:320px;max-width:calc(100vw - 40px);padding:18px 20px 20px;border-radius:24px;background:#16305F;color:#DCE6FB;font:15px/1.4 system-ui,sans-serif;box-shadow:0 14px 40px rgba(8,20,50,.35)}b{display:block;padding-right:36px;font-size:19px;line-height:1.25;color:#fff}p{margin:6px 0 0}.a{box-sizing:border-box;width:100%;min-height:46px;margin-top:14px;border:0;border-radius:23px;background:#FFC72E;color:#12234A;font:700 16px system-ui,sans-serif;cursor:pointer}.x{position:absolute;top:8px;right:8px;width:40px;height:40px;border:0;border-radius:20px;background:none;color:#fff;font-size:24px;line-height:1;cursor:pointer}button:focus-visible{outline:3px solid #fff;outline-offset:2px}';
  const c = N('div', '', 'c'); c.setAttribute('role', 'region'); c.setAttribute('aria-label', 'UltraOfertas');
  const x = N('button', '×', 'x'); x.setAttribute('aria-label', 'Cerrar'); x.onclick = () => { h.remove(); chrome.runtime.sendMessage({ q: 'calla' }); };
  if (d.s.e === 'activo') { c.append(x, N('b', 'Cashback activado'), N('p', 'Termina tu compra en esta misma visita.')); setTimeout(() => h.remove(), 7000); }
  else { const a = N('button', 'Activar cashback', 'a'); a.onclick = () => { a.disabled = true; a.textContent = 'Abriendo…'; chrome.runtime.sendMessage({ q: 'activa' }); }; c.append(x, N('b', d.c.replace(/^(Hasta )?(\S+)/, '$1$2 de cashback') + ' en ' + d.n), N('p', 'Recibe puntos por esta compra. Al activar usamos un enlace de afiliado y ganamos una comisión.'), a); }
  r.append(s, c); document.documentElement.append(h);
})();
