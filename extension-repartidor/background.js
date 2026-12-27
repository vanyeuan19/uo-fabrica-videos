// UltraOfertas · Repartidor (v1, 12 dic 2026). Publica en el canal de WhatsApp y en los grupos de Facebook
// lo que el sitio le pide, cuando el sitio lo permite (topes, horario, pausas). El sitio decide; esto solo ejecuta.
const A = "https://ultraofertas.mx/wp-admin/admin-ajax.php";
const VERSION = "1.9.1";
// 1.9.1 (27 dic 2026, Sergio: «no le llegó imagen»): la foto se pide hasta 3 veces y, si no entra, no se publica solo texto.
// 1.9 (24 dic 2026, Sergio: «automatízalo desde mi PC»): reel en la página de Facebook con el producto de afiliado (banner de Mercado Libre).
// 1.8 (24 dic 2026, Sergio: «usa mi PC para hacerlo»): videos en el canal y en el estado del canal. Y se actualiza sola:
// si el manifest.json de la carpeta trae otra versión, se recarga (ya no hay que entrar a chrome://extensions).
async function nueva() { try { const m = await (await fetch(chrome.runtime.getURL("manifest.json"), { cache: "no-store" })).json(); if (m && m.version && m.version !== VERSION && m.version !== chrome.runtime.getManifest().version) { chrome.runtime.reload(); return true; } } catch (e) {} return false; }
function arma() { chrome.alarms.create("uorep", { periodInMinutes: 1 }); }
chrome.runtime.onInstalled.addListener(() => { arma(); setTimeout(vuelta, 20000); });
chrome.runtime.onStartup.addListener(arma);
chrome.alarms.onAlarm.addListener((a) => { if (a.name === "uorep") vuelta(); });
chrome.action.onClicked.addListener(() => vuelta());
let ocupado = false;
const dormir = (ms) => new Promise((r) => setTimeout(r, ms));
async function marca(t, c) { try { await chrome.action.setBadgeText({ text: t }); if (c) await chrome.action.setBadgeBackgroundColor({ color: c }); } catch (e) {} }

async function vuelta() {
  if (ocupado) return; ocupado = true;
  try {
    if (await nueva()) return;
    const r = await fetch(A + "?action=uorep_trabajo&v=" + VERSION, { credentials: "include", cache: "no-store" });
    const j = await r.json().catch(() => ({}));
    if (!j.ok) { await marca("!", "#c00"); return; }
    if (!j.job) { await marca("", null); await aliTareas(); return; }
    await marca("…", "#1877F2");
    let res;
    try { res = await ejecuta(j.job); } catch (e) { res = { estado: "error", detalle: "fallo de la extensión: " + String(e && e.message || e).slice(0, 120) }; }
    await fetch(A + "?action=uorep_resultado", { method: "POST", credentials: "include", headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ n: j.n, job: j.job.job, estado: res.estado, detalle: res.detalle || "", v: VERSION }) }).catch(() => {});
    await marca(res.estado === "publicado" ? "✓" : (res.estado === "listo_prueba" ? "P" : "x"), res.estado === "publicado" ? "#0a7" : "#c60");
    await aliTareas();
  } catch (e) { await marca("x", "#c60"); } finally { ocupado = false; }
}

// 14 dic (v1.5): AliExpress. Antes de publicar una oferta de AliExpress, el sitio pide leer la reputacion de la tienda.
async function aliTareas() {
  try {
    const r = await fetch(A + "?action=uoalr_trabajo", { credentials: "include", cache: "no-store" });
    const j = await r.json().catch(() => ({}));
    if (!j.ok || !(j.items || []).length) return;
    for (const it of j.items) {
      let res = { pos: 0, err: "" }, win = null;
      try {
        win = await chrome.windows.create({ url: it.url, focused: false, state: "normal", width: 1280, height: 900 });
        const tabId = win.tabs[0].id;
        await esperaCarga(tabId, 45000);
        await dormir(5000);
        const out = await chrome.scripting.executeScript({ target: { tabId: tabId }, func: aliRep });
        res = (out && out[0] && out[0].result) || { pos: 0, err: "sin respuesta" };
      } catch (e) { res = { pos: 0, err: String(e && e.message || e).slice(0, 80) }; }
      finally { if (win) { try { await chrome.windows.remove(win.id); } catch (e) {} } }
      await fetch(A + "?action=uoalr_resultado", { method: "POST", credentials: "include", headers: { "Content-Type": "application/json" },
        body: JSON.stringify(Object.assign({ n: j.n, pid: it.pid }, res)) }).catch(() => {});
      await dormir(3000 + Math.random() * 4000);
    }
  } catch (e) {}
}
async function aliRep() {
  const dormir = (ms) => new Promise((r) => setTimeout(r, ms));
  for (let i = 0; i < 6; i++) { window.scrollBy(0, 500); await dormir(700); }
  const t = (document.body ? document.body.innerText : "").replace(/\s+/g, " ");
  const n = (s) => { if (!s) return 0; s = String(s).trim(); const k = /k$/i.test(s) ? 1000 : (/m$/i.test(s) ? 1e6 : 1); return Math.round(parseFloat(s.replace(/[^\d.]/g, "")) * k) || 0; };
  const mp = t.match(/(\d{2,3}(?:[.,]\d+)?)\s*%\s*(?:de\s+)?(?:positive feedback|comentarios positivos|valoraciones positivas|opiniones positivas)/i);
  const ms = t.match(/([\d.,]+\s*[KkMm]?)\+?\s*(?:followers|seguidores)/i);
  const mr = t.match(/([\d.,]+\s*[Kk]?)\+?\s*(?:reviews|rese[\u00f1n]as|valoraciones|opiniones)\b/i);
  const pos = mp ? parseFloat(mp[1].replace(",", ".")) : 0;
  return { pos: pos, seg: ms ? n(ms[1].replace(/,/g, "")) : 0, rev: mr ? n(mr[1].replace(/,/g, "")) : 0, err: pos ? "" : "no encontre la calificacion de la tienda: " + t.slice(0, 60) };
}

function esperaCarga(tabId, ms) {
  return new Promise((ok) => {
    const fin = setTimeout(() => { chrome.tabs.onUpdated.removeListener(oye); ok(false); }, ms);
    function oye(id, info) { if (id === tabId && info.status === "complete") { clearTimeout(fin); chrome.tabs.onUpdated.removeListener(oye); ok(true); } }
    chrome.tabs.onUpdated.addListener(oye);
  });
}

async function imagen(url) {
  for (let i = 0; url && i < 3; i++) { const v = await imagen1(url); if (v) return v; await dormir(3000 * (i + 1)); }
  return "";
}
async function imagen1(url) {
  try {
    const r = await fetch(url, { cache: "no-store" });
    if (!r.ok) return "";
    const b = await r.blob();
    if (b.type.indexOf("image") !== 0 && b.type !== "video/mp4") return "";
    if (b.size < 3000 || b.size > 40 * 1048576) return "";
    return await new Promise((ok) => { const fr = new FileReader(); fr.onload = () => ok(String(fr.result)); fr.onerror = () => ok(""); fr.readAsDataURL(b); });
  } catch (e) { return ""; }
}

async function ejecuta(job) {
  const img = await imagen(job.img);
  if (job.img && !img) return { estado: "error", detalle: "la foto no se pudo descargar; no se publicó sin foto" };
  let win = null, tabId = null, propia = true;
  try {
    if (job.tipo === "wa" || job.tipo === "wag" || job.tipo === "wah") {
      // WhatsApp Web solo carga bien en una pestaña visible: se usa (o se crea) una pestaña fija que se queda abierta.
      const ts = await chrome.tabs.query({ url: "https://web.whatsapp.com/*" });
      let tab = ts.length ? ts[0] : null;
      if (!tab) {
        const w = await chrome.windows.create({ url: "https://web.whatsapp.com/", focused: true, state: "normal", width: 1280, height: 900 });
        tab = w.tabs[0];
        await esperaCarga(tab.id, 60000);
      }
      tabId = tab.id; propia = false;
      try { await chrome.windows.update(tab.windowId, { focused: true, state: "normal" }); } catch (e) {}
      try { await chrome.tabs.update(tabId, { active: true }); } catch (e) {}
      await dormir(4000 + Math.random() * 3000);
    }
    if (tabId === null) {
      win = await chrome.windows.create({ url: (job.tipo === "wa" || job.tipo === "wag" || job.tipo === "wah") ? "https://web.whatsapp.com/" : job.url, focused: false, state: "normal", width: 1280, height: 900 });
      tabId = win.tabs[0].id;
      await esperaCarga(tabId, 60000);
      await dormir(4000 + Math.random() * 3000);
    }
    const out = await chrome.scripting.executeScript({ target: { tabId: tabId }, func: (job.tipo === "wa" || job.tipo === "wag" || job.tipo === "wah") ? waPublicar : (job.tipo === "fbreel" ? fbReel : fbPublicar), args: [job, img] });
    const v = out && out[0] && out[0].result;
    if (!v || !v.estado) return { estado: "error", detalle: "la página no respondió" };
    if (v.estado === "publicado") await dormir(5000);
    return v;
  } finally {
    if (win && propia) { try { await chrome.windows.remove(win.id); } catch (e) {} }
  }
}

// ----------------------------------------------------------------------------------- dentro de la página
// Estas dos funciones se inyectan tal cual en la pestaña: no pueden usar nada de fuera.

async function waPublicar(job, img) {
  const dormir = (ms) => new Promise((r) => setTimeout(r, ms));
  const azar = (a, b) => dormir(a + Math.random() * (b - a));
  const espera = async (fn, ms) => { const t0 = Date.now(); while (Date.now() - t0 < ms) { try { const v = fn(); if (v) return v; } catch (e) {} await dormir(400); } return null; };
  const visible = (e) => e && e.offsetParent !== null;
  const clic = (t) => { const r = t.getBoundingClientRect(); const o = { bubbles: true, cancelable: true, view: window, clientX: r.x + r.width / 2, clientY: r.y + r.height / 2, button: 0, pointerId: 1, pointerType: "mouse", isPrimary: true }; t.dispatchEvent(new PointerEvent("pointerdown", o)); t.dispatchEvent(new MouseEvent("mousedown", o)); t.dispatchEvent(new PointerEvent("pointerup", o)); t.dispatchEvent(new MouseEvent("mouseup", o)); t.dispatchEvent(new MouseEvent("click", o)); };
  const norm = (s) => String(s || "").normalize("NFKD").replace(/[\u0300-\u036f]/g, "").replace(/[^\p{L}\p{N}]+/gu, " ").trim().toLowerCase();
  const BLOQ = /(n[uú]mero de tel[eé]fono (est[aá] )?(suspendido|bloqueado)|cuenta (est[aá] )?(suspendida|baneada|bloqueada)|is banned|has been banned|not allowed to use WhatsApp|no (tiene permitido|puede) usar WhatsApp|account is restricted|cuenta est[aá] restringida)/i;
  const bloqueo = () => { const d = [...document.querySelectorAll("[role='dialog'],[data-animate-modal-popup]")].map((x) => x.innerText).join(" ") + " " + (document.body ? document.body.innerText.slice(0, 3000) : ""); const m = d.match(BLOQ); return m ? m[0] : ""; };
  const pegaTexto = (el, t) => { el.focus(); const d = new DataTransfer(); d.setData("text/plain", t); el.dispatchEvent(new ClipboardEvent("paste", { clipboardData: d, bubbles: true, cancelable: true })); };
  const esVideo = String(img || "").indexOf("data:video/mp4") === 0;
  const llave = norm(job.titulo).slice(0, 18);
  const tiene = (el) => el && norm(el.innerText).indexOf(llave) >= 0;
  // Vaciar una caja de WhatsApp (execCommand no le sirve; el editor si atiende beforeinput).
  const vacia = async (el) => { for (let i = 0; i < 3 && el && (el.innerText || "").trim(); i++) { el.focus(); const s = window.getSelection(); const r = document.createRange(); r.selectNodeContents(el); s.removeAllRanges(); s.addRange(r); el.dispatchEvent(new InputEvent("beforeinput", { inputType: "deleteContentBackward", bubbles: true, cancelable: true })); await dormir(500); } return !(el && (el.innerText || "").trim()); };

  const listo = await espera(() => document.querySelector("#pane-side") || document.querySelector("canvas[aria-label]") || document.querySelector("[data-ref]"), 120000);
  if (!listo) return { estado: "error", detalle: "WhatsApp Web no terminó de cargar (" + (document.visibilityState || "") + "): " + (document.body ? document.body.innerText.replace(/\s+/g, " ").slice(0, 90) : "") };
  if (!document.querySelector("#pane-side") && (document.querySelector("canvas[aria-label]") || document.querySelector("[data-ref]"))) return { estado: "sin_sesion", detalle: "WhatsApp Web pide escanear el código QR" };
  let b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "WhatsApp muestra: " + b };
  await azar(1500, 3000);

  // Abrir la sección de canales y el canal por su nombre.
  const nombre = norm(job.nombre);
  const buscaCanal = () => [...document.querySelectorAll("span[title]")].find((s) => visible(s) && norm(s.getAttribute("title")) === nombre);
  let canal = buscaCanal();
  // 1.6 (19 dic 2026): grupos de WhatsApp: se buscan en Chats con el buscador.
  if (!canal && job.tipo === "wag") {
    const chats = [...document.querySelectorAll("[aria-label],span[data-icon]")].find((e) => /^chats$/i.test((e.getAttribute("aria-label") || "").trim()) || /^chats?(-|$)/.test(e.getAttribute("data-icon") || ""));
    if (chats) { clic(chats.closest("button,[role='button']") || chats); await azar(1200, 2000); canal = buscaCanal(); }
    if (!canal) {
      const bus = document.querySelector("#side div[contenteditable='true'][role='textbox']") || document.querySelector("#side div[contenteditable='true']") || document.querySelector("#side input[type='text']");
      if (!bus) return { estado: "error", detalle: "no encontré el buscador de chats de WhatsApp Web" };
      if (bus.tagName === "INPUT") { bus.focus(); bus.value = job.nombre; bus.dispatchEvent(new Event("input", { bubbles: true })); }
      else { await vacia(bus); bus.focus(); const d2 = new DataTransfer(); d2.setData("text/plain", job.nombre); bus.dispatchEvent(new ClipboardEvent("paste", { clipboardData: d2, bubbles: true, cancelable: true })); }
      canal = await espera(buscaCanal, 10000);
    }
  }
  if (!canal && job.tipo !== "wag") {
    const nav = [...document.querySelectorAll("[aria-label],span[data-icon]")].find((e) => /^(canales|channels)$/i.test((e.getAttribute("aria-label") || "").trim()) || /^newsletter/.test(e.getAttribute("data-icon") || ""));
    if (!nav) return { estado: "error", detalle: "no encontré el botón Canales de WhatsApp Web" };
    clic(nav.closest("button,[role='button']") || nav);
    canal = await espera(buscaCanal, 15000);
  }
  if (!canal) {
    // 1.7.1: solo nombres cortos de chats (nada de vistas previas de mensajes: pueden traer datos privados)
    const vistos = [...document.querySelectorAll("#pane-side [role='listitem'] span[title], #pane-side [role='row'] span[title]")].filter(visible).map((s) => s.getAttribute("title")).filter((x) => x && x.length <= 40 && !/\n|contrase|usuario|password|http/i.test(x)).slice(0, 8).join(" | ");
    return { estado: "error", detalle: "no encontré el canal «" + job.nombre + "». Veo: " + vistos };
  }
  clic(canal);
  await azar(2000, 3500);
  const caja = await espera(() => { const e = document.querySelector("#main footer div[contenteditable='true']") || document.querySelector("footer div[contenteditable='true'][role='textbox']"); return visible(e) ? e : null; }, 15000);
  if (!caja) return { estado: "error", detalle: "abrí el canal pero no hay caja para escribir (¿la cuenta es administradora del canal?)" };
  const cab = document.querySelector("#main header");
  if (cab && norm(cab.innerText).indexOf(nombre) < 0) return { estado: "error", detalle: "el chat abierto no es el canal (" + cab.innerText.slice(0, 60) + ")" };


  // 1.7 (21 dic 2026): estado del canal ("Añadir al estado" en la cabecera del canal). Nunca se abre el selector de
  // archivos de Windows: la imagen se entrega al <input type=file> que WhatsApp pone en la página.
  if (job.tipo === "wah") {
    // 1.7.2: el resumen lista solo etiquetas de botones y menús (nada de mensajes) para ver qué pantalla abrió WhatsApp.
    const resumen = () => { const v = []; for (const e of document.querySelectorAll("[role='dialog'] [aria-label],[role='menu'] *,[role='menuitem'],[role='application'] [aria-label],[data-animate-modal-popup] [aria-label],[data-animate-modal-popup] button,[role='dialog'] button")) { if (!visible(e) || e.closest("#side") || e.closest("#pane-side")) continue; const t = ((e.getAttribute("aria-label") || "") || (e.children.length ? "" : (e.innerText || ""))).replace(/\s+/g, " ").trim(); if (t && t.length <= 40 && v.indexOf(t) < 0 && !/contrase|password|http/i.test(t)) v.push(t); } const ce = [...document.querySelectorAll("[contenteditable='true'],textarea,input[type='text']")].filter((e) => visible(e) && !e.closest("#side")).map((e) => (e.tagName + ":" + (e.getAttribute("aria-label") || e.getAttribute("aria-placeholder") || e.getAttribute("placeholder") || "")).slice(0, 40)); return ("botones: " + v.slice(0, 18).join(" | ") + " · cajas: " + ce.join(" | ")).slice(0, 600); };
    const cierra = async () => { for (let i = 0; i < 3; i++) { document.dispatchEvent(new KeyboardEvent("keydown", { key: "Escape", code: "Escape", keyCode: 27, bubbles: true })); await azar(600, 1000);
      const des = [...document.querySelectorAll("button,[role='button']")].find((e) => visible(e) && /^(descartar|discard)$/i.test((e.innerText || "").trim())); if (des) { clic(des); await azar(800, 1200); } } };
    const btn = await espera(() => [...document.querySelectorAll("#main header [aria-label],#main header button,[aria-label]")].filter(visible).find((e) => /^(a[nñ]adir al estado|agregar al estado|add to status)/i.test((e.getAttribute("aria-label") || "").trim())), 8000);
    if (!btn) return { estado: "error", detalle: "no encontré el botón «Añadir al estado» en la cabecera del canal" };
    const antes = new Set([...document.querySelectorAll("input[type='file']")]);
    clic(btn.closest("button,[role='button']") || btn);
    await azar(1500, 2500);
    // 1.7.1: la primera vez WhatsApp muestra «Presentamos los estados de los canales»: se acepta y se vuelve a abrir.
    for (let i = 0; i < 3; i++) {
      const intro = [...document.querySelectorAll("button,[role='button']")].find((e) => visible(e) && /^(continuar|entendido|aceptar|ok|siguiente|comenzar|empezar|crear estado|continue|got it|next)$/i.test((e.innerText || "").trim()) && /estados? de(l| los) canal|channel status/i.test((e.closest("[role='dialog'],[data-animate-modal-popup]") || document.body).innerText || ""));
      if (!intro) break;
      clic(intro); await azar(1200, 2000);
      if (![...document.querySelectorAll("input[type='file']")].some((x) => !antes.has(x))) { const b2 = [...document.querySelectorAll("[aria-label]")].filter(visible).find((e) => /^(a[nñ]adir al estado|agregar al estado|add to status)/i.test((e.getAttribute("aria-label") || "").trim())); if (b2) { clic(b2.closest("button,[role='button']") || b2); await azar(1500, 2500); } }
    }
    // 1.7.2: si «Añadir al estado» abre un menú, se elige la opción de foto (sin abrir el selector de Windows: el clic no es del usuario).
    if (![...document.querySelectorAll("input[type='file']")].some((x) => !antes.has(x))) {
      const op = [...document.querySelectorAll("[role='menuitem'],[role='menu'] li,[role='menu'] button,li[role='button'],[role='application'] li,[data-animate-dropdown-item] *")].filter(visible).find((e) => /^(fotos?( y v[ií]deos?)?|im[aá]gen(es)?|photos?( & videos?)?|foto o video)$/i.test((e.innerText || e.getAttribute("aria-label") || "").trim()));
      if (op) { clic(op.closest("[role='menuitem'],li,button,[role='button']") || op); await azar(1200, 2000); }
    }
    let inp = [...document.querySelectorAll("input[type='file']")].find((x) => !antes.has(x) && !x.closest("#main footer") && /image/.test(x.accept || "image"));
    if (!inp) inp = [...document.querySelectorAll("input[type='file']")].reverse().find((x) => !antes.has(x) && /image/.test(x.accept || ""));
    if (!inp) { const r = resumen(); await cierra(); return { estado: "error", detalle: "abrí «Añadir al estado» pero no encontré dónde poner la imagen. Veo: " + r }; }
    if (!img) { await cierra(); return { estado: "error", detalle: "sin imagen para el estado" }; }
    const bin = atob(img.split(",")[1]); const u8 = new Uint8Array(bin.length); for (let i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
    const dt = new DataTransfer(); dt.items.add(esVideo ? new File([u8], "estado.mp4", { type: "video/mp4" }) : new File([u8], "estado.jpg", { type: "image/jpeg" }));
    inp.files = dt.files; inp.dispatchEvent(new Event("change", { bubbles: true }));
    const cap2 = await espera(() => [...document.querySelectorAll("div[contenteditable='true'],textarea")].find((e) => visible(e) && !e.closest("#main footer") && !e.closest("#side")), esVideo ? 60000 : 20000);
    if (!cap2) { const r = resumen(); await cierra(); return { estado: "error", detalle: "puse la imagen pero no apareció el editor del estado. Veo: " + r }; }
    await azar(1000, 2000);
    pegaTexto(cap2, job.texto); await azar(1000, 1800);
    if (!tiene(cap2)) { cap2.focus(); document.execCommand("insertText", false, job.texto); await azar(800, 1400); }
    const env2 = await espera(() => [...document.querySelectorAll("[role='button'][aria-label^='Enviar'],button[aria-label^='Enviar'],[role='button'][aria-label^='Send'],button[aria-label^='Send'],span[data-icon='send'],span[data-icon^='wds-ic-send']")].filter(visible).find((e) => !e.closest("#main footer")), esVideo ? 60000 : 10000);
    const vista = resumen();
    if (job.modo !== "activo") { await cierra(); return { estado: env2 ? "listo_prueba" : "error", detalle: (env2 ? "estado listo con imagen y texto, botón Enviar encontrado; en prueba no se envió. " : "en prueba: no encontré Enviar. ") + "Veo: " + vista }; }
    if (!env2) { await cierra(); return { estado: "error", detalle: "no encontré Enviar en el estado. Veo: " + vista }; }
    await azar(800, 1600);
    clic(env2.closest("button,[role='button']") || env2);
    await espera(() => !visible(cap2), esVideo ? 90000 : 30000);
    if (esVideo) await azar(45000, 60000); else await azar(2500, 4000);
    b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "WhatsApp muestra: " + b };
    return { estado: visible(cap2) ? "error" : "publicado", detalle: visible(cap2) ? "el editor del estado no se cerró tras Enviar" : (esVideo ? "estado del canal publicado con video" : "estado del canal publicado") };
  }

  // Si quedo un borrador en la caja, WhatsApp lo pegaria al pie de la foto: se vacia antes.
  if (!(await vacia(caja))) return { estado: "error", detalle: "había un borrador en el canal y no pude vaciarlo" };

  // Foto (la tarjeta) con el texto como pie. Si la foto no entra, va solo el texto (WhatsApp arma la vista previa del enlace).
  let cap = null, conFoto = false;
  if (img) {
    try {
      const bin = atob(img.split(",")[1]); const u8 = new Uint8Array(bin.length); for (let i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
      const f = esVideo ? new File([u8], "video.mp4", { type: "video/mp4" }) : new File([u8], "oferta.jpg", { type: "image/jpeg" });
      caja.focus(); const dt = new DataTransfer(); dt.items.add(f);
      caja.dispatchEvent(new ClipboardEvent("paste", { clipboardData: dt, bubbles: true, cancelable: true }));
      cap = await espera(() => [...document.querySelectorAll("div[contenteditable='true']")].find((e) => visible(e) && !e.closest("#main footer")), esVideo ? 60000 : 15000);
      conFoto = !!cap;
    } catch (e) { cap = null; }
  }
  if (img && !conFoto) return { estado: "error", detalle: esVideo ? "el video no entró en el canal" : "la foto no entró en WhatsApp; no se publicó sin foto" };
  const destino = cap || caja;
  await azar(1200, 2500);
  pegaTexto(destino, job.texto);
  await azar(1200, 2200);
  if (!tiene(destino)) { destino.focus(); document.execCommand("insertText", false, job.texto); await azar(800, 1500); }
  if (!tiene(destino)) return { estado: "error", detalle: "no pude escribir el texto en WhatsApp" + (conFoto ? " (pie de foto)" : "") };

  const buscaEnv = () => [...document.querySelectorAll("[role='button'][aria-label^='Enviar'],button[aria-label^='Enviar'],[role='button'][aria-label^='Send'],button[aria-label^='Send'],span[data-icon='send'],span[data-icon^='wds-ic-send']")].filter(visible).find((e) => conFoto ? !e.closest("#main footer") : !!e.closest("#main footer"));
  if (job.modo !== "activo") {
    const hayEnv = !!(await espera(buscaEnv, 6000));
    if (conFoto) {
      for (const x of [...document.querySelectorAll("button[aria-label='Cerrar'],button[aria-label='Close'],[role='button'][aria-label='Cerrar']")].filter(visible)) {
        clic(x); await azar(800, 1400);
        const des = [...document.querySelectorAll("button,[role='button']")].find((e) => visible(e) && /^(descartar|discard)$/i.test((e.innerText || "").trim()));
        if (des) { clic(des); await azar(800, 1400); }
        if (!visible(cap)) break;
      }
    }
    await azar(800, 1400);
    const cajaOtra = document.querySelector("#main footer div[contenteditable='true']");
    if (cajaOtra && !(await vacia(cajaOtra))) return { estado: "error", detalle: "en prueba: quedó texto en la caja del canal sin enviar; bórralo a mano" };
    if (!hayEnv) return { estado: "error", detalle: "en prueba: texto puesto pero no encontré el botón Enviar" };
    return { estado: "listo_prueba", detalle: "canal abierto, " + (conFoto ? "tarjeta y texto puestos" : "texto puesto (sin foto)") + ", botón Enviar listo; en modo prueba no se envió" };
  }

  const env = await espera(buscaEnv, esVideo ? 60000 : 10000);
  if (!env) return { estado: "error", detalle: "no encontré el botón Enviar" };
  await azar(800, 1800);
  clic(env);
  if (conFoto) await espera(() => !visible(cap), 30000);
  if (esVideo) await azar(45000, 60000); else await azar(3000, 5000);
  b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "WhatsApp muestra: " + b };
  const main = document.querySelector("#main");
  const ok = main && [...main.querySelectorAll("[role='row'],div.message-out,div[data-id]")].slice(-6).some((r) => tiene(r));
  return { estado: "publicado", detalle: (conFoto ? (esVideo ? "con video" : "con tarjeta") : "solo texto") + (ok ? "" : " · no pude confirmarlo en el chat") };
}

async function fbPublicar(job, img) {
  const dormir = (ms) => new Promise((r) => setTimeout(r, ms));
  const azar = (a, b) => dormir(a + Math.random() * (b - a));
  const espera = async (fn, ms) => { const t0 = Date.now(); while (Date.now() - t0 < ms) { try { const v = fn(); if (v) return v; } catch (e) {} await dormir(500); } return null; };
  const visible = (e) => e && e.offsetParent !== null;
  const clic = (e) => { const t = e.closest("[role='button'],button,a") || e; t.click(); };
  const BLOQ = /(est[aá]s bloquead[oa] temporalmente|bloqueo temporal|temporarily blocked|cuenta (est[aá] )?restringida|account (is |has been )?restricted|no puedes publicar|you can'?t post|limitamos la frecuencia|we limit how often|forma inadecuada|misusing this feature|parece spam|looks like spam|tu publicaci[oó]n infringe|va en contra de nuestras normas|goes against our community standards|confirma tu identidad|confirm your identity)/i;
  const bloqueo = () => { const d = [...document.querySelectorAll("[role='dialog'],[role='alert']")].map((x) => x.innerText).join(" "); const m = d.match(BLOQ); return m ? m[0] : ""; };
  const pegaTexto = (el, t) => { el.focus(); const d = new DataTransfer(); d.setData("text/plain", t); el.dispatchEvent(new ClipboardEvent("paste", { clipboardData: d, bubbles: true, cancelable: true })); };
  const norm = (s) => String(s || "").normalize("NFKD").replace(/[\u0300-\u036f]/g, "").replace(/[^\p{L}\p{N}]+/gu, " ").trim().toLowerCase();
  const llave = norm(job.titulo).slice(0, 18);
  const tiene = (el) => el && norm(el.innerText).indexOf(llave) >= 0;

  if (/\/checkpoint/.test(location.href)) return { estado: "bloqueo", detalle: "Facebook pide verificar la cuenta (checkpoint)" };
  if (/\/login/.test(location.href) || (document.querySelector("input[name='email']") && document.querySelector("input[name='pass']"))) return { estado: "sin_sesion", detalle: "Facebook no tiene la sesión iniciada en este Chrome" };
  await azar(2000, 4000);
  let b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "Facebook muestra: " + b };

  const abre = await espera(() => [...document.querySelectorAll("[role='main'] [role='button'], [role='main'] span")].find((e) => visible(e) && /^(escribe algo|write something|crea una publicaci[oó]n|create a public post|¿qu[eé] est[aá]s pensando|what'?s on your mind)/i.test((e.innerText || "").trim())), 25000);
  if (!abre) {
    const vistos = [...document.querySelectorAll("[role='main'] [role='button']")].filter(visible).map((e) => (e.getAttribute("aria-label") || e.innerText || "").trim().slice(0, 25)).filter(Boolean).slice(0, 12).join(" | ");
    return { estado: "error", detalle: "no encontré «Escribe algo» en el grupo (¿eres miembro?). Veo: " + vistos };
  }
  clic(abre);
  const caja = await espera(() => [...document.querySelectorAll("[role='dialog'] div[contenteditable='true'][role='textbox']")].find(visible), 20000);
  if (!caja) return { estado: "error", detalle: "se abrió el grupo pero no la ventana para publicar" };
  const dlg = caja.closest("[role='dialog']");
  await azar(1500, 3000);
  pegaTexto(caja, job.texto);
  await azar(1500, 2500);
  if (!tiene(caja)) { caja.focus(); document.execCommand("insertText", false, job.texto); await azar(800, 1500); }
  if (!tiene(caja)) return { estado: "error", detalle: "no pude escribir el texto en Facebook" };

  let conFoto = false;
  if (img) {
    try {
      const bin = atob(img.split(",")[1]); const u8 = new Uint8Array(bin.length); for (let i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
      const f = new File([u8], "oferta.jpg", { type: "image/jpeg" });
      const dt = new DataTransfer(); dt.items.add(f);
      caja.focus();
      caja.dispatchEvent(new ClipboardEvent("paste", { clipboardData: dt, bubbles: true, cancelable: true }));
      conFoto = !!(await espera(() => dlg.querySelector("img[src^='blob:']"), 12000));
      if (!conFoto) {
        const inp = dlg.querySelector("input[type='file'][accept*='image']") || document.querySelector("[role='dialog'] input[type='file']");
        if (inp) { const d2 = new DataTransfer(); d2.items.add(f); inp.files = d2.files; inp.dispatchEvent(new Event("change", { bubbles: true })); conFoto = !!(await espera(() => dlg.querySelector("img[src^='blob:']"), 15000)); }
      }
    } catch (e) { conFoto = false; }
  }
  await azar(2000, 4000);
  b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "Facebook muestra: " + b };
  if (job.modo !== "activo") return { estado: "listo_prueba", detalle: "grupo abierto, texto puesto" + (conFoto ? " y tarjeta adjunta" : " (sin foto)") + "; en modo prueba no se publicó" };

  const pub = await espera(() => [...dlg.querySelectorAll("[role='button']")].find((e) => visible(e) && /^(publicar|post)$/i.test(((e.getAttribute("aria-label") || e.innerText) || "").trim()) && e.getAttribute("aria-disabled") !== "true"), 20000);
  if (!pub) return { estado: "error", detalle: "el botón Publicar no se activó" };
  await azar(1000, 2500);
  clic(pub);
  const cerro = await espera(() => !document.body.contains(dlg) || !visible(caja), 45000);
  await azar(2500, 4000);
  b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "Facebook muestra: " + b };
  if (!cerro) return { estado: "error", detalle: "pulsé Publicar pero la ventana no se cerró" };
  const rev = /(pendiente|revisi[oó]n|pending|review)/i.test([...document.querySelectorAll("[role='alert'],[role='status']")].map((x) => x.innerText).join(" "));
  return { estado: "publicado", detalle: (conFoto ? "con tarjeta" : "sin foto, con vista previa del enlace") + (rev ? " · queda en revisión del grupo" : "") };
}

// Reel de la página con producto de afiliado. Si algo falla ANTES de pulsar Publicar devuelve "error" (el sitio lo publica sin banner);
// si falla DESPUÉS devuelve "dudoso" (el sitio no lo repite, para no duplicarlo).
async function fbReel(job, vid) {
  const dormir = (ms) => new Promise((r) => setTimeout(r, ms));
  const azar = (a, b) => dormir(a + Math.random() * (b - a));
  const espera = async (fn, ms) => { const t0 = Date.now(); while (Date.now() - t0 < ms) { try { const v = fn(); if (v) return v; } catch (e) {} await dormir(500); } return null; };
  const visible = (e) => e && e.getClientRects().length > 0;
  const rot = (e) => ((e.getAttribute("aria-label") || e.innerText) || "").trim().replace(/\s+/g, " ");
  const activo = (e) => e && e.getAttribute("aria-disabled") !== "true";
  const boton = (re) => { const l = [...document.querySelectorAll("[role='button']")].filter((e) => visible(e) && (re.test(rot(e)) || re.test((e.innerText || "").trim()))); return l.find(activo) || l[0]; }; // hay copias desactivadas del mismo botón
  const norm = (t) => String(t || "").normalize("NFKD").replace(/[\u0300-\u036f]/g, "").replace(/[^\p{L}\p{N}]+/gu, " ").trim().toLowerCase();
  const BLOQ = /(est[aá]s bloquead[oa] temporalmente|bloqueo temporal|temporarily blocked|cuenta (est[aá] )?restringida|no puedes publicar|you can'?t post|limitamos la frecuencia|we limit how often|infringe|va en contra de nuestras normas|confirma tu identidad|confirm your identity)/i;
  const bloqueo = () => { const m = [...document.querySelectorAll("[role='alertdialog'],[role='alert']")].map((x) => x.innerText).join(" ").match(BLOQ); return m ? m[0] : ""; };
  const mal = (d) => ({ estado: "error", detalle: d });
  if (/\/checkpoint/.test(location.href)) return { estado: "bloqueo", detalle: "Facebook pide verificar la cuenta (checkpoint)" };
  if (/\/login/.test(location.href) || document.querySelector("input[name='pass']")) return { estado: "sin_sesion", detalle: "Facebook no tiene la sesión iniciada en este Chrome" };
  if (!vid || !job.enlace) return mal("faltó el video o el enlace de afiliado");

  // 1. que sea la página correcta, nunca el perfil personal
  const caja0 = await espera(() => [...document.querySelectorAll("[contenteditable='true']")].find(visible), 40000);
  if (!caja0) return mal("no cargó la pantalla de crear reel");
  if (norm(document.body.innerText).indexOf(norm(job.pagina)) < 0) return mal("Facebook no está como la página " + job.pagina);
  // 2. video
  const bin = atob(vid.split(",")[1]); const u8 = new Uint8Array(bin.length); for (let i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
  const inp = await espera(() => document.querySelector("input[type='file'][accept*='video']") || document.querySelector("input[type='file']"), 15000);
  if (!inp) return mal("no encontré dónde subir el video");
  const dt = new DataTransfer(); dt.items.add(new File([u8], "reel.mp4", { type: "video/mp4" }));
  inp.files = dt.files; inp.dispatchEvent(new Event("change", { bubbles: true }));
  const sig = await espera(() => { const b = boton(/^(siguiente|next)$/i); return activo(b) ? b : null; }, 90000);
  if (!sig) return mal("Facebook no aceptó el video");
  await azar(1500, 3000);
  // 3. texto
  const caja = await espera(() => [...document.querySelectorAll("[contenteditable='true']")].find(visible), 10000);
  const llave = norm(job.texto).slice(0, 25); const puesto = () => norm(caja.innerText).indexOf(llave) >= 0;
  caja.focus(); const d1 = new DataTransfer(); d1.setData("text/plain", job.texto);
  caja.dispatchEvent(new ClipboardEvent("paste", { clipboardData: d1, bubbles: true, cancelable: true }));
  await azar(1500, 2500);
  if (!puesto()) { caja.focus(); document.execCommand("insertText", false, job.texto); await azar(1000, 1800); }
  if (!puesto()) return mal("no pude escribir el texto");
  // 4. configuración
  (await espera(() => { const b = boton(/^(siguiente|next)$/i); return activo(b) ? b : null; }, 20000) || sig).click();
  const FILA = /^(añadir|agregar|add) producto?/i;
  const fila = await espera(() => boton(FILA), 40000);
  if (!fila) return mal("no apareció «Añadir producto»");
  // 4b. Facebook deja en role=dialog solo el título: el contenido se busca en toda la página
  const cajas = () => [...document.querySelectorAll("input[type='checkbox']")].filter(visible);
  const sube = (e, re) => { let p = e; for (let i = 0; i < 14 && p; i++) { p = p.parentElement; if (p && re.test(p.innerText || "")) return p; } return null; };
  await azar(1500, 2500);
  if (!activo(boton(FILA))) { // no se combina con compartir en el canal de la página: se quita solo en este reel
    const antes = cajas(); const can = boton(/^(compartir en el canal|share to channel)/i); if (!can) return mal("«Añadir producto» está desactivado");
    can.click();
    const nuevas = await espera(() => { const n = cajas().filter((x) => antes.indexOf(x) < 0); return n.length ? n : null; }, 12000); if (!nuevas) return mal("no se abrió la ventana de canales");
    await azar(800, 1400);
    for (const m of cajas().filter((x) => antes.indexOf(x) < 0)) {
      let p = m.parentElement; for (let i = 0; i < 8 && p && (p.innerText || "").trim().length < 6; i++) p = p.parentElement;
      if (m.checked && !/predeterminad|by default/i.test((p && p.innerText) || "")) { m.click(); await azar(600, 1000); }
    }
    const ce = [...document.querySelectorAll("[role='button']")].filter((e) => visible(e) && /^(cerrar|listo|hecho|guardar|close|done|save)$/i.test((e.innerText || "").trim())).pop();
    if (!ce) return mal("no pude cerrar la ventana de canales"); ce.click();
    if (!(await espera(() => activo(boton(FILA)), 12000))) return mal("«Añadir producto» siguió desactivado");
  }
  // 5. producto de afiliado
  await azar(1000, 1800); boton(FILA).click();
  const op = await espera(() => boton(/^(añadir|agregar|add) (un )?(producto de afiliaci|affiliate product|producto afiliad)/i), 15000);
  if (!op) return mal("no apareció «Añadir producto de afiliación»");
  const RD = /añade un enlace a un producto|agrega un enlace|agregar un enlace|add a link to a product/i;
  const textos = () => [...document.querySelectorAll("input")].filter((e) => visible(e) && /^(text|url)$/.test(e.type));
  const antesT = textos(); op.click();
  const url = await espera(() => textos().find((e) => antesT.indexOf(e) < 0 && sube(e, RD)), 15000); if (!url) return mal("no se abrió la ventana del enlace de afiliado");
  await azar(800, 1400);
  url.focus(); Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, "value").set.call(url, job.enlace); url.dispatchEvent(new Event("input", { bubbles: true })); url.dispatchEvent(new Event("change", { bubbles: true }));
  const nombre = () => { let p = url; for (let i = 0; i < 16 && p; i++) { p = p.parentElement; const a = ((p && p.innerText) || "").split(RD); if (a.length > 1) { const t = a[0].split("\n").map((x) => x.trim()).filter((x) => x && !/^(añadir|agregar|editar|add|edit)\b/i.test(x) && !/^(comprar|shop|buy)/i.test(x)); if (t.length) return t.join(" ").slice(0, 90); } } return ""; };
  const gu = await espera(() => { const b = boton(/^(guardar|save)$/i); return activo(b) && nombre().length > 4 ? b : null; }, 30000);
  if (!gu) return mal("Facebook no reconoció el enlace de Mercado Libre");
  const prod = nombre(); await azar(800, 1600); gu.click();
  const quedo = await espera(() => !document.contains(url) && /se ha añadido el producto|se agreg[oó] el producto|producto de afiliaci[oó]n (añadido|agregado)|affiliate product (has been )?added/i.test(document.body.innerText), 15000);
  if (!quedo) return mal("el producto no quedó puesto");
  let b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "Facebook muestra: " + b };
  if (job.modo !== "activo") return { estado: "listo_prueba", detalle: "video, texto y banner puestos (" + prod + "); en modo prueba no se publicó" };
  // 6. publicar
  const pub = await espera(() => { const x = boton(/^(publicar|post|share|compartir)$/i); return activo(x) ? x : null; }, 120000);
  if (!pub) return mal("el botón Publicar no se activó");
  await azar(1500, 3000); pub.click();
  const salio = await espera(() => !/\/reels\/create/.test(location.pathname) || !boton(/^(publicar|post)$/i), 120000);
  await azar(6000, 9000);
  b = bloqueo(); if (b) return { estado: "bloqueo", detalle: "Facebook muestra: " + b };
  return salio ? { estado: "publicado", detalle: "con banner: " + prod } : { estado: "dudoso", detalle: "pulsé Publicar y la pantalla no cambió" };
}
