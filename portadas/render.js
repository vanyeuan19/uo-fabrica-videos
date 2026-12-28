// UltraOfertas · Portadas del blog tipo revista (D, F, G, H). 9 dic 2026, claude-9dic-portadas-b.
// Uso: node portadas/render.js <carpeta del trabajo> <salida.jpg>
// La carpeta trae job.json y las fotos de producto (p1.jpg, p2.jpg...) o una foto de respaldo (foto.jpg).
// El fondo blanco de las fotos de producto se quita en el navegador (relleno desde la orilla) y se recorta.
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const dir = process.argv[2];
const out = process.argv[3];
const job = JSON.parse(fs.readFileSync(path.join(dir, 'job.json'), 'utf8'));
const F = (p) => 'file://' + path.join(__dirname, 'node_modules/@fontsource', p);
const esc = (s) => String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const col = /^#[0-9a-fA-F]{6}$/.test(job.col || '') ? job.col : '#c2410c';
const t = {
  w: (job.w && job.w.length ? job.w : ['OFERTAS']).slice(0, 3).map(esc),
  wf: esc(job.wf || (job.w || ['OFERTAS']).join('')),
  sec: esc(job.sec || 'Guía de compra'),
  g: esc(job.g || ''),
  col,
  tit: (job.tit || []).slice(0, 3).map((x) => [esc(x.e || ''), esc(x.t || '')]),
};
const cl = (n) => t.tit.slice(0, n || 3).map(([e, x]) => `<div class="cl"><span>${e}</span><p>${x}</p></div>`).join('');
const P = '<div class="prod"></div>';
const dis = {
  D: () => `<div class="c grain" style="background:#e6e2db"><style>.w{position:absolute;left:160px;top:40px;right:30px;height:760px;padding-top:.13em;font-family:Anton;color:#232321;font-size:440px;line-height:.86;letter-spacing:-4px;white-space:nowrap}
.o{position:absolute;right:20px;top:620px;width:440px;height:580px}.bar{position:absolute;left:0;top:0;bottom:0;width:130px;background:#232321}
.kk{position:absolute;left:180px;top:800px;font:800 22px Inter;text-transform:uppercase;letter-spacing:2px;color:#232321}.kk i{display:inline-block;width:22px;height:22px;background:${t.col};margin-right:12px;vertical-align:-3px}
.g{position:absolute;left:180px;top:850px;width:440px;height:330px;font-family:'Archivo Black';font-size:72px;line-height:1.02;color:#232321;letter-spacing:-1px}
.ft{position:absolute;left:180px;right:40px;bottom:40px;display:flex;gap:36px}.cl span{display:block;font:800 19px Inter;text-transform:uppercase;color:${t.col};letter-spacing:1px}.cl p{font:400 24px/1.2 Inter;color:#232321;margin-top:5px}</style>
<div class="bar"></div><div class="vt" style="left:16px;top:50px;bottom:50px;font-size:128px;color:#fff">Ultra<b style="color:#FFC000;font-weight:400">Ofertas</b></div>
<div class="w fitb">${t.w.join('<br>')}</div><div class="o">${P}</div><div class="kk"><i></i>${t.sec}</div><div class="g fitb">${t.g}</div><div class="ft">${cl()}</div></div>`,
  F: () => `<div class="c grain" style="background:${t.col}"><style>.mh{position:absolute;left:40px;right:40px;top:30px;font-family:Anton;font-size:228px;line-height:1;color:#fff;letter-spacing:-2px;white-space:nowrap}
.disc{position:absolute;left:430px;top:420px;width:660px;height:660px;border-radius:50%;background:rgba(255,255,255,.16)}.o{position:absolute;left:450px;top:430px;width:640px;height:640px}
.g{position:absolute;left:50px;top:300px;width:440px;height:330px;font-family:'Archivo Black';font-size:66px;line-height:1.03;color:#fff}
.col{position:absolute;left:50px;top:670px;width:330px;display:flex;flex-direction:column;gap:26px}.cl span{display:block;font:800 20px Inter;text-transform:uppercase;letter-spacing:1px;color:#FFC000}.cl p{font:700 30px/1.1 Inter;color:#fff;margin-top:5px}
.w{position:absolute;left:50px;right:50px;bottom:40px;font-family:Anton;font-size:190px;line-height:.9;color:#fff;white-space:nowrap}
.badge{position:absolute;z-index:4;right:50px;top:300px;width:190px;height:190px;border-radius:50%;background:#FFC000;color:#111;display:flex;align-items:center;justify-content:center;text-align:center;font:800 24px/1.1 Inter;text-transform:uppercase;transform:rotate(12deg);padding:18px}</style>
<div class="mh fitw">Ultra<b style="color:#FFC000;font-weight:400">Ofertas</b></div><div class="disc"></div><div class="o">${P}</div>
<div class="g fitb">${t.g}</div><div class="col">${cl(2)}</div><div class="badge">${t.sec}</div><div class="w fitw">${t.wf}</div></div>`,
  G: () => `<div class="c" style="background:#111"><style>.tri{position:absolute;inset:0;background:#FFC000;clip-path:polygon(0 0,100% 0,100% 38%,0 72%)}
.vw{position:absolute;right:22px;top:20px;bottom:20px;writing-mode:vertical-rl;font-family:Anton;font-size:330px;white-space:nowrap;line-height:.85;letter-spacing:-3px}
.o{position:absolute;left:60px;top:230px;width:620px;height:700px}.top{position:absolute;left:60px;top:50px;font-family:Anton;font-size:96px;color:#111}
.sec{position:absolute;left:64px;top:170px;font:800 24px Inter;letter-spacing:3px;text-transform:uppercase;color:#111}
.g{position:absolute;left:60px;width:700px;top:990px;height:230px;font-family:'Archivo Black';font-size:84px;line-height:1.02;color:#fff}
.ft{position:absolute;left:60px;right:300px;bottom:40px;display:flex;gap:30px}.cl span{display:block;font:800 18px Inter;text-transform:uppercase;color:#FFC000}.cl p{font:400 22px/1.2 Inter;color:#ddd;margin-top:4px}</style>
<div class="tri"></div><div class="vw fith" style="color:#FFC000;mix-blend-mode:difference">${t.wf}</div>
<div class="top">Ultra<span style="color:#fff;-webkit-text-stroke:3px #111">Ofertas</span></div><div class="sec">${t.sec}</div>
<div class="o">${P}</div><div class="g fitb">${t.g}</div><div class="ft">${cl(2)}</div></div>`,
  H: () => `<div class="c" style="background:${t.col};padding:34px"><style>.in{position:relative;width:100%;height:100%;background:#fbf8f2}
.mh{position:absolute;left:40px;right:40px;top:24px;display:flex;justify-content:space-between;align-items:baseline;border-bottom:4px solid #111;padding-bottom:10px}.mh .mk{font-size:84px;color:#111}.mh small{font:800 20px Inter;letter-spacing:3px;text-transform:uppercase}
.o{position:absolute;left:230px;top:170px;width:540px;height:500px}.w{position:absolute;left:40px;right:40px;top:690px;height:300px;font-family:'Bebas Neue';font-size:250px;white-space:nowrap;line-height:.9;color:${t.col};text-align:center;letter-spacing:4px}
.g{position:absolute;left:60px;right:60px;top:1000px;height:150px;font-family:'Archivo Black';font-size:60px;line-height:1.05;color:#111;text-align:center}
.cols{position:absolute;left:40px;right:40px;bottom:30px;display:grid;grid-template-columns:repeat(3,1fr);gap:26px;border-top:2px solid #111;padding-top:14px}.cl span{display:block;font:800 17px Inter;text-transform:uppercase;color:${t.col}}.cl p{font:700 22px/1.2 Inter;color:#111;margin-top:5px}</style>
<div class="in"><div class="mh"><div class="mk">Ultra<b style="color:${t.col}">Ofertas</b></div><small>${t.sec}</small></div>
<div class="o">${P}</div><div class="w fitb">${t.w.join('<br>')}</div><div class="g fitb">${t.g}</div><div class="cols">${cl()}</div></div></div>`,
};
const base = `@font-face{font-family:Anton;src:url(${F('anton/files/anton-latin-400-normal.woff2')})}
@font-face{font-family:'Archivo Black';src:url(${F('archivo-black/files/archivo-black-latin-400-normal.woff2')})}
@font-face{font-family:'Bebas Neue';src:url(${F('bebas-neue/files/bebas-neue-latin-400-normal.woff2')})}
@font-face{font-family:Inter;font-weight:400;src:url(${F('inter/files/inter-latin-400-normal.woff2')})}
@font-face{font-family:Inter;font-weight:700;src:url(${F('inter/files/inter-latin-700-normal.woff2')})}
@font-face{font-family:Inter;font-weight:800;src:url(${F('inter/files/inter-latin-800-normal.woff2')})}
*{margin:0;padding:0;box-sizing:border-box}body{width:1080px;height:1350px;overflow:hidden;font-family:Inter}.c{position:relative;width:1080px;height:1350px;overflow:hidden}
.grain:after{content:"";position:absolute;inset:0;pointer-events:none;mix-blend-mode:multiply;opacity:.35;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='300' height='300'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 .5 0 0 0 0 .5 0 0 0 0 .5 0 0 0 .55 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")}
.vt{position:absolute;top:30px;writing-mode:vertical-rl;transform:rotate(180deg);font-family:Anton;line-height:.9;white-space:nowrap}.mk{font-family:Anton;letter-spacing:.5px}.mk b{font-weight:400;color:#FFC000}
.prod{position:relative;width:100%;height:100%}.prod img{position:absolute;object-fit:contain;filter:drop-shadow(0 22px 24px rgba(0,0,0,.35))}
.prod img.foto{object-fit:cover;border-radius:28px;filter:drop-shadow(0 18px 26px rgba(0,0,0,.35))}`;
const estilo = dis[job.estilo] ? job.estilo : 'D';
const html = `<!doctype html><html><head><meta charset="utf-8"><style>${base}</style></head><body>${dis[estilo]()}</body></html>`;
const dataurl = (f) => 'data:image/' + (/\.png$/i.test(f) ? 'png' : (/\.webp$/i.test(f) ? 'webp' : 'jpeg')) + ';base64,' + fs.readFileSync(path.join(dir, f)).toString('base64');
// 9 dic: si el workflow ya recorto la foto con IA (rembg, pN-cut.png), se usa esa; si no, el relleno desde la orilla.
const prods = (job.imgs || []).filter((f) => fs.existsSync(path.join(dir, f))).slice(0, 3).map((f) => { const c = f.replace(/\.\w+$/, '-cut.png'); return fs.existsSync(path.join(dir, c)) ? { u: dataurl(c), cut: 1 } : { u: dataurl(f), cut: 0 }; });
const foto = job.foto && fs.existsSync(path.join(dir, job.foto)) ? dataurl(job.foto) : '';

(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: 1080, height: 1350 } });
  const tmp = path.join(__dirname, '_pagina.html');
  fs.writeFileSync(tmp, html);
  await p.goto('file://' + tmp);
  const info = await p.evaluate(async ({ prods, foto }) => {
    const recorta = (u, cut) => new Promise((ok) => {
      const im = new Image(); im.onload = () => {
        const W = im.naturalWidth, H = im.naturalHeight, c = document.createElement('canvas'); c.width = W; c.height = H;
        const x = c.getContext('2d'); x.drawImage(im, 0, 0); const d = x.getImageData(0, 0, W, H), a = d.data;
        const claro = (i) => a[i] > 232 && a[i + 1] > 232 && a[i + 2] > 232;
        const vis = new Uint8Array(W * H), pila = []; if (!cut) {
        for (let i = 0; i < W; i++) { pila.push(i, (H - 1) * W + i); } for (let j = 0; j < H; j++) { pila.push(j * W, j * W + W - 1); }
        while (pila.length) { const q = pila.pop(); if (vis[q]) continue; vis[q] = 1; if (!claro(q * 4)) continue; a[q * 4 + 3] = 0; const X = q % W, Y = (q / W) | 0;
          if (X > 0) pila.push(q - 1); if (X < W - 1) pila.push(q + 1); if (Y > 0) pila.push(q - W); if (Y < H - 1) pila.push(q + W); }
        for (let q = 0; q < W * H; q++) { if (a[q * 4 + 3] === 0) continue; const X = q % W, Y = (q / W) | 0; let n = 0;
          if (X > 0 && a[(q - 1) * 4 + 3] === 0) n++; if (X < W - 1 && a[(q + 1) * 4 + 3] === 0) n++; if (Y > 0 && a[(q - W) * 4 + 3] === 0) n++; if (Y < H - 1 && a[(q + W) * 4 + 3] === 0) n++;
          if (n) { const m = Math.min(a[q * 4], a[q * 4 + 1], a[q * 4 + 2]); if (m > 200) a[q * 4 + 3] = 120; } }
        } let x0 = W, y0 = H, x1 = 0, y1 = 0; for (let q = 0; q < W * H; q++) { if (a[q * 4 + 3] > 8) { const X = q % W, Y = (q / W) | 0; if (X < x0) x0 = X; if (X > x1) x1 = X; if (Y < y0) y0 = Y; if (Y > y1) y1 = Y; } }
        if (x1 <= x0 || y1 <= y0) { ok(u); return; }
        x.putImageData(d, 0, 0); const c2 = document.createElement('canvas'); c2.width = x1 - x0 + 1; c2.height = y1 - y0 + 1;
        c2.getContext('2d').drawImage(c, x0, y0, c2.width, c2.height, 0, 0, c2.width, c2.height);
        ok(c2.toDataURL('image/png'));
      }; im.onerror = () => ok(''); im.src = u;
    });
    await document.fonts.ready;
    const el = document.querySelector('.prod');
    const L = [];
    for (const pr of prods) { const r = await recorta(pr.u, pr.cut); if (r) L.push(r); }
    if (L.length === 1) el.innerHTML = `<img src="${L[0]}" style="left:0;top:0;width:100%;height:100%">`;
    else if (L.length > 1) {
      const pos = [['22%', '8%', '60%', '62%', 3], ['0%', '38%', '48%', '55%', 2], ['52%', '40%', '48%', '55%', 1]];
      el.innerHTML = L.map((s, i) => `<img src="${s}" style="left:${pos[i][0]};top:${pos[i][1]};width:${pos[i][2]};height:${pos[i][3]};z-index:${pos[i][4]}">`).join('');
    } else if (foto) { const ok = await new Promise((si) => { const im = new Image(); im.onload = () => si(im.naturalWidth > 100); im.onerror = () => si(false); im.src = foto; }); if (!ok) return { roto: 1 }; el.innerHTML = `<img class="foto" src="${foto}" style="left:0;top:8%;width:100%;height:84%">`; }
    else return { roto: 1 };
    await Promise.all([...document.images].map((i) => i.decode().catch(() => 0)));
    document.querySelectorAll('.fitw,.fith,.fitb').forEach((e) => {
      const h = e.classList.contains('fith'), bb = e.classList.contains('fitb'); let s = parseFloat(getComputedStyle(e).fontSize);
      while ((((h || bb) && e.scrollHeight > e.clientHeight + 1) || (!h && e.scrollWidth > e.clientWidth + 1)) && s > 18) { s *= 0.97; e.style.fontSize = s + 'px'; }
    });
    return { productos: L.length, foto: !!foto };
  }, { prods, foto });
  if (info.roto) { await b.close(); fs.unlinkSync(tmp); console.error('sin foto que se pueda abrir: no se hace la portada'); process.exit(1); }
  fs.mkdirSync(path.dirname(out), { recursive: true });
  await p.screenshot({ path: out, type: 'jpeg', quality: 88 });
  await b.close();
  fs.unlinkSync(tmp);
  console.log(JSON.stringify(Object.assign({ estilo, salida: out }, info)));
})().catch((e) => { console.error(e); process.exit(1); });
