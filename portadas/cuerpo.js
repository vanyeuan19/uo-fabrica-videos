// UltraOfertas · Imágenes del cuerpo del artículo con el estilo de las portadas tipo revista.
// 10 dic 2026, claude-10dic-reel-profeco. Pedido de Sergio: que las imágenes dentro de los artículos del blog
// tengan el mismo estilo que las portadas (D / G / F): tipografía grande, bloques de color y la foto.
// Uso: node portadas/cuerpo.js <carpeta del trabajo> <salida base>   ->   <salida base>-c1.jpg, -c2.jpg, -c3.jpg
// La carpeta trae cuerpo.json {col, sec, giro, items:[{n, h, img}]}, las fotos (s1.jpg...) y, si hay, p1.<ext>
// (el producto de la portada); el paso de rembg del workflow lo deja en p1-cut.png para las secciones sin foto.
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const dir = process.argv[2];
const outBase = process.argv[3];
const job = JSON.parse(fs.readFileSync(path.join(dir, 'cuerpo.json'), 'utf8'));
const F = (p) => 'file://' + path.join(__dirname, 'node_modules/@fontsource', p);
const esc = (s) => String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const col = /^#[0-9a-fA-F]{6}$/.test(job.col || '') ? job.col : '#c2410c';
const sec = esc(job.sec || 'Blog');
const dataurl = (f) => {
  const p = path.join(dir, f);
  if (!f || !fs.existsSync(p)) return '';
  return 'data:image/' + (/\.png$/i.test(f) ? 'png' : (/\.webp$/i.test(f) ? 'webp' : 'jpeg')) + ';base64,' + fs.readFileSync(p).toString('base64');
};
const pc = dataurl('p1-cut.png');
const W = 1200, H = 675;

const base = `@font-face{font-family:Anton;src:url(${F('anton/files/anton-latin-400-normal.woff2')})}
@font-face{font-family:'Archivo Black';src:url(${F('archivo-black/files/archivo-black-latin-400-normal.woff2')})}
@font-face{font-family:Inter;font-weight:800;src:url(${F('inter/files/inter-latin-800-normal.woff2')})}
*{margin:0;padding:0;box-sizing:border-box}body{width:${W}px;height:${H}px;overflow:hidden;font-family:Inter}
.c{position:relative;width:${W}px;height:${H}px;overflow:hidden}
.grain:after{content:"";position:absolute;inset:0;pointer-events:none;mix-blend-mode:multiply;opacity:.35;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='300' height='300'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 .5 0 0 0 0 .5 0 0 0 0 .5 0 0 0 .55 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")}
.mk{font-family:Anton;letter-spacing:.5px}.mk b{font-weight:400;color:#FFC000}
.foto{position:absolute;overflow:hidden;box-shadow:0 22px 40px rgba(0,0,0,.35)}.foto img{width:100%;height:100%;object-fit:cover;display:block}
.cut{position:absolute;display:flex;align-items:center;justify-content:center}.cut img{max-width:100%;max-height:100%;object-fit:contain;filter:drop-shadow(0 22px 24px rgba(0,0,0,.35))}`;

function visual(it, box, cls) {
  const f = dataurl(it.img);
  if (f) return `<div class="foto ${cls || ''}" style="${box}"><img src="${f}"></div>`;
  if (pc) return `<div class="cut" style="${box}"><img src="${pc}"></div>`;
  return '';
}

const dis = [
  // D: papel, número gigante y la foto enmarcada a la derecha
  (it, n) => `<div class="c grain" style="background:#e6e2db"><style>
.bar{position:absolute;left:0;top:0;bottom:0;width:18px;background:${col}}
.num{position:absolute;left:54px;top:18px;font-family:Anton;font-size:230px;line-height:1;color:#232321;letter-spacing:-4px}
.kk{position:absolute;left:60px;top:282px;font:800 19px Inter;text-transform:uppercase;letter-spacing:2px;color:#232321}.kk i{display:inline-block;width:18px;height:18px;background:${col};margin-right:10px;vertical-align:-2px}
.h{position:absolute;left:58px;top:326px;width:560px;height:250px;font-family:'Archivo Black';font-size:56px;line-height:1.04;color:#232321;letter-spacing:-.5px}
.ft{position:absolute;left:60px;bottom:34px;font-size:34px;color:#232321}</style>
<div class="bar"></div><div class="num">${n}</div><div class="kk"><i></i>${sec}</div><div class="h fit">${esc(it.h)}</div>
<div class="ft mk">Ultra<b>Ofertas</b></div>${visual(it, 'right:48px;top:52px;width:470px;height:570px;border-radius:6px;transform:rotate(2deg)')}</div>`,
  // G: negro con triángulo amarillo, foto a la izquierda y título blanco
  (it, n) => `<div class="c" style="background:#111"><style>
.tri{position:absolute;inset:0;background:#FFC000;clip-path:polygon(0 0,58% 0,36% 100%,0 100%)}
.num{position:absolute;right:46px;top:14px;font-family:Anton;font-size:200px;line-height:1;color:transparent;-webkit-text-stroke:4px #FFC000}
.kk{position:absolute;left:640px;top:236px;font:800 19px Inter;text-transform:uppercase;letter-spacing:3px;color:#FFC000}
.h{position:absolute;left:638px;top:276px;width:520px;height:300px;font-family:'Archivo Black';font-size:54px;line-height:1.05;color:#fff}
.ft{position:absolute;right:46px;bottom:30px;font-size:30px;color:#fff}</style>
<div class="tri"></div>${visual(it, 'left:48px;top:62px;width:520px;height:550px;border-radius:10px')}
<div class="num">${n}</div><div class="kk">${sec}</div><div class="h fit">${esc(it.h)}</div><div class="ft mk">Ultra<b>Ofertas</b></div></div>`,
  // F: color de la categoría, disco translúcido con la foto redonda y el número en un sello amarillo
  (it, n) => `<div class="c grain" style="background:${col}"><style>
.disc{position:absolute;right:40px;top:40px;width:600px;height:600px;border-radius:50%;background:rgba(255,255,255,.16)}
.redo{border-radius:50%}
.badge{position:absolute;left:48px;top:44px;width:150px;height:150px;border-radius:50%;background:#FFC000;color:#111;display:flex;align-items:center;justify-content:center;font-family:Anton;font-size:84px;transform:rotate(-8deg)}
.kk{position:absolute;left:52px;top:232px;font:800 19px Inter;text-transform:uppercase;letter-spacing:3px;color:#FFC000}
.h{position:absolute;left:50px;top:272px;width:520px;height:300px;font-family:'Archivo Black';font-size:54px;line-height:1.05;color:#fff}
.ft{position:absolute;left:52px;bottom:30px;font-size:30px;color:#fff}</style>
<div class="disc"></div>${visual(it, 'right:70px;top:70px;width:540px;height:540px', 'redo')}
<div class="badge">${n}</div><div class="kk">${sec}</div><div class="h fit">${esc(it.h)}</div><div class="ft mk">Ultra<b>Ofertas</b></div></div>`,
];

(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: W, height: H } });
  const tmp = path.join(__dirname, '_cuerpo.html');
  const hechos = [];
  const items = (job.items || []).slice(0, 4);
  for (let k = 0; k < items.length; k++) {
    const it = items[k];
    const n = String(it.n || k + 1).padStart(2, '0');
    const html = `<!doctype html><html><head><meta charset="utf-8"><style>${base}</style></head><body>${dis[(k + (job.giro || 0)) % dis.length](it, n)}</body></html>`;
    fs.writeFileSync(tmp, html);
    await p.goto('file://' + tmp);
    await p.evaluate(async () => {
      await document.fonts.ready;
      await Promise.all([...document.images].map((i) => i.decode().catch(() => 0)));
      document.querySelectorAll('.fit').forEach((e) => {
        let s = parseFloat(getComputedStyle(e).fontSize);
        while ((e.scrollHeight > e.clientHeight + 1 || e.scrollWidth > e.clientWidth + 1) && s > 18) { s *= 0.96; e.style.fontSize = s + 'px'; }
      });
    });
    const out = `${outBase}-c${k + 1}.jpg`;
    fs.mkdirSync(path.dirname(out), { recursive: true });
    await p.screenshot({ path: out, type: 'jpeg', quality: 86 });
    hechos.push(path.basename(out));
  }
  await b.close();
  if (fs.existsSync(tmp)) fs.unlinkSync(tmp);
  console.log(JSON.stringify({ cuerpo: hechos, pc: !!pc }));
})().catch((e) => { console.error(e); process.exit(1); });
