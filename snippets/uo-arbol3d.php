/* UO-ARBOL3D · Decora tu árbol 3D (24 dic 2026, pedido de Sergio: «un árbol y configuración de personalización» como el
   video de Google/Gemini, para Mi Árbol). VISTA PREVIA: no reemplaza nada de Mi Árbol (713). Vive en
   miarbol.ultraofertas.mx/decorar/ (y /arbol/decorar/ en el dominio principal). Todo corre en el navegador (three.js desde
   jsDelivr); el árbol compartido va en el enlace (#a=...), no se guarda nada en el servidor. Apagar: opción uoa3d_off=1. */
add_action('template_redirect', function () {
    if (get_option('uoa3d_off')) { return; }
    $path = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
    $host = strtolower((string) (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : ''));
    $sub = function_exists('uoarbol_sub_host') ? uoarbol_sub_host() : 'miarbol.ultraofertas.mx';
    if (!(($host === $sub && preg_match('~^/decorar/?$~', $path)) || preg_match('~^/arbol/decorar/?$~', $path))) { return; }
    status_header(200); header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin');
    $h = <<<'UOA3D'
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Decora tu árbol 3D · Mi Árbol · UltraOfertas</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
<script type="importmap">{"imports":{"three":"%%THREE%%/build/three.module.js","three/addons/":"%%THREE%%/examples/jsm/"}}</script>
<style>
:root{--noche:#0b1a33;--hoja:#0f5132;--oro:#e8b53a;--crema:#f7f3ea;--tinta:#13233b;--linea:#e3ddd0}
*{box-sizing:border-box}html,body{margin:0;height:100%;font-family:Figtree,system-ui,sans-serif;color:var(--tinta);background:var(--noche)}
.app{display:grid;grid-template-columns:1fr 360px;height:100dvh}
#lienzo{position:relative;overflow:hidden;touch-action:none}#lienzo canvas{display:block;width:100%;height:100%}
.top{position:absolute;left:16px;top:14px;right:16px;display:flex;justify-content:space-between;align-items:center;pointer-events:none}
.top a{pointer-events:auto;color:#fff;text-decoration:none;font:600 20px Fraunces,serif;letter-spacing:.2px}.top a b{color:var(--oro);font-weight:600}
.pista{position:absolute;left:50%;bottom:18px;transform:translateX(-50%);background:rgba(11,26,51,.72);color:#fff;padding:9px 16px;border-radius:999px;font-size:14px;backdrop-filter:blur(6px);white-space:nowrap}
.panel{background:var(--crema);overflow:auto;padding:18px 18px 24px;border-left:1px solid var(--linea)}
h1{font:600 24px/1.15 Fraunces,serif;margin:4px 0 4px}.sub{margin:0 0 14px;color:#5a6577;font-size:14px}
.tabs{display:grid;grid-template-columns:1fr 1fr;background:#ebe5d8;border-radius:12px;padding:4px;margin-bottom:14px}
.tabs button{border:0;background:none;padding:9px;border-radius:9px;font:600 14px Figtree;color:#5a6577;cursor:pointer}.tabs button[aria-selected=true]{background:#fff;color:var(--tinta);box-shadow:0 1px 3px rgba(0,0,0,.08)}
.grupo{margin:0 0 16px}.grupo>label,.grupo>span{display:flex;justify-content:space-between;font-weight:600;font-size:14px;margin-bottom:7px}.grupo output{font-weight:400;color:#5a6577}
.seg{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:6px}.seg button{border:1px solid var(--linea);background:#fff;padding:9px 4px;border-radius:10px;font:600 13px Figtree;cursor:pointer;color:var(--tinta)}
.seg button[aria-pressed=true]{background:var(--hoja);border-color:var(--hoja);color:#fff}
input[type=range]{width:100%;accent-color:var(--hoja)}
.adornos{display:grid;grid-template-columns:repeat(4,1fr);gap:8px}.adornos button{aspect-ratio:1;border:1px solid var(--linea);background:#fff;border-radius:12px;cursor:pointer;display:grid;place-items:center;font-size:12px;padding:4px;color:var(--tinta)}
.adornos button .ico{font-size:26px;line-height:1}.adornos button[aria-pressed=true]{outline:3px solid var(--oro);outline-offset:1px}
.acciones{display:grid;gap:8px;margin-top:16px}.btn{border:0;border-radius:12px;padding:13px;font:700 15px Figtree;cursor:pointer;text-align:center;text-decoration:none}
.btn.p{background:var(--hoja);color:#fff}.btn.s{background:#fff;border:1px solid var(--linea);color:var(--tinta)}.btn.o{background:var(--oro);color:var(--tinta)}
.fila{display:grid;grid-template-columns:1fr 1fr;gap:8px}.cuenta{font-size:13px;color:#5a6577;margin-top:8px}
.aviso{position:fixed;left:50%;top:18px;transform:translateX(-50%);background:var(--tinta);color:#fff;padding:10px 16px;border-radius:10px;font-size:14px;opacity:0;transition:opacity .25s;pointer-events:none;z-index:5}.aviso.v{opacity:1}
:focus-visible{outline:3px solid var(--oro);outline-offset:2px}
@media (max-width:860px){.app{grid-template-columns:1fr;grid-template-rows:58dvh 42dvh}.panel{border-left:0;border-top:1px solid var(--linea);border-radius:18px 18px 0 0;margin-top:-14px;position:relative}h1{font-size:20px}.pista{font-size:12px;bottom:24px}}
</style></head><body>
<div class="app">
  <div id="lienzo"><div class="top"><a href="%%INICIO%%">Mi <b>Árbol</b></a></div><div class="pista" id="pista">Gira el árbol con el dedo · pellizca para acercar</div></div>
  <aside class="panel">
    <h1>Decora tu árbol</h1><p class="sub">Elige tu árbol, sus luces y cuelga adornos. Gratis, sin registro.</p>
    <div class="tabs" role="tablist"><button role="tab" aria-selected="true" data-tab="arbol">Árbol</button><button role="tab" aria-selected="false" data-tab="adornos">Adornos</button></div>
    <section id="tab-arbol">
      <div class="grupo"><span>Tipo de árbol</span><div class="seg" data-op="tipo"><button data-v="clasico">Pino verde</button><button data-v="nevado">Nevado</button><button data-v="azul">Azul</button></div></div>
      <div class="grupo"><span>Forma</span><div class="seg" data-op="forma"><button data-v="delgado">Delgado</button><button data-v="clasico">Clásico</button><button data-v="frondoso">Frondoso</button></div></div>
      <div class="grupo"><label for="alt">Altura <output id="altv"></output></label><input id="alt" type="range" min="5" max="9" step="0.5"></div>
      <div class="grupo"><label for="luc">Luces <output id="lucv"></output></label><input id="luc" type="range" min="0" max="1200" step="50"></div>
      <div class="grupo"><span>Color de las luces</span><div class="seg" data-op="colorLuces"><button data-v="calidas">Cálidas</button><button data-v="multicolor">De colores</button><button data-v="frias">Blancas</button></div></div>
      <div class="grupo"><span>Ambiente</span><div class="seg" data-op="noche"><button data-v="1">Noche</button><button data-v="0">Día</button></div></div>
    </section>
    <section id="tab-adornos" hidden>
      <p class="sub" style="margin-top:0">Toca un adorno y luego toca el árbol donde lo quieras colgar.</p>
      <div class="adornos" id="adornos"></div>
      <div class="fila" style="margin-top:10px"><button class="btn s" id="quitar" aria-pressed="false">Quitar adorno</button><button class="btn s" id="vaciar">Quitar todos</button></div>
      <p class="cuenta" id="cuenta"></p>
    </section>
    <div class="acciones">
      <button class="btn o" id="compartir">Compartir mi árbol</button>
      <a class="btn p" href="%%CREAR%%">Crea tu árbol de mensajes secretos</a>
    </div>
  </aside>
</div>
<div class="aviso" id="aviso" role="status"></div>
<script type="module">
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { EffectComposer } from 'three/addons/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/addons/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/addons/postprocessing/UnrealBloomPass.js';
import { OutputPass } from 'three/addons/postprocessing/OutputPass.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
// Árbol 3D de UltraOfertas (procedural, sin modelos externos). Lo usan la felicitación en video y Mi Árbol /decorar.

function rnd(a, b) { return a + Math.random() * (b - a); }
let seed = 7; function semilla(s) { seed = s; }
function srnd(a, b) { seed = (seed * 16807) % 2147483647; return a + (seed / 2147483647) * (b - a); }

function texturaRama(nieve) {
  const c = document.createElement('canvas'); c.width = 256; c.height = 512; const x = c.getContext('2d');
  x.clearRect(0, 0, 256, 512);
  x.strokeStyle = '#2b3b1f'; x.lineWidth = 4; x.beginPath(); x.moveTo(128, 512); x.lineTo(128, 10); x.stroke();
  for (let i = 0; i < 1400; i++) {
    const y = srnd(14, 505), lado = srnd(0, 1) < .5 ? -1 : 1, larg = srnd(26, 62) * (0.55 + 0.45 * (y / 512));
    const ang = srnd(0.75, 1.15); const g = Math.floor(srnd(55, 135)), r = Math.floor(srnd(8, 35)), b = Math.floor(srnd(22, 55));
    x.strokeStyle = `rgb(${r},${g},${b})`; x.lineWidth = srnd(1.6, 3.2);
    const ex = 128 + lado * Math.sin(ang) * larg, ey = y - Math.cos(ang) * larg;
    x.beginPath(); x.moveTo(128 + lado * 2, y); x.lineTo(ex, ey); x.stroke();
    if (nieve && srnd(0, 1) < .35) { x.strokeStyle = 'rgba(245,250,255,.95)'; x.lineWidth = 3; x.beginPath(); x.moveTo(ex - lado * 6, ey + 3); x.lineTo(ex, ey); x.stroke(); }
  }
  const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 4; return t;
}
function geoRama() {
  const g = new THREE.PlaneGeometry(0.6, 1, 1, 6); g.translate(0, 0.5, 0);
  const p = g.attributes.position; for (let i = 0; i < p.count; i++) { const y = p.getY(i); p.setZ(i, -y * y * 0.28); }
  g.computeVertexNormals(); return g;
}
function estrella() {
  const s = new THREE.Shape(); for (let i = 0; i < 10; i++) { const a = Math.PI / 2 + i * Math.PI / 5, r = i % 2 ? 0.16 : 0.4; const px = Math.cos(a) * r, py = Math.sin(a) * r; i ? s.lineTo(px, py) : s.moveTo(px, py); } s.closePath();
  const g = new THREE.ExtrudeGeometry(s, { depth: 0.05, bevelEnabled: true, bevelThickness: 0.025, bevelSize: 0.02, bevelSegments: 2 }); g.center(); return g;
}
const TIPOS = { clasico: { hue: 0, nieve: false, tinte: [1, 1, 1] }, nevado: { nieve: true, tinte: [1, 1, 1] }, azul: { nieve: false, tinte: [0.75, 0.95, 1.25] } };
const FORMAS = { delgado: 0.72, clasico: 1, frondoso: 1.22 };
const LUCES = { calidas: [[1.0, .78, .38]], multicolor: [[1, .3, .3], [.25, .85, 1], [1, .8, .25], [.4, 1, .45], [1, .45, .9]], frias: [[.75, .9, 1], [1, 1, 1]] };

function geoMechon() {
  // un mechón: ~22 agujas finas que salen hacia +Y en abanico; color oscuro en la base y claro en la punta
  const pos = [], colr = []; const n = 28;
  for (let k = 0; k < n; k++) {
    const th = srnd(0, Math.PI * 2), ph = srnd(0.1, 1.35), L = srnd(0.09, 0.16), w = 0.015;
    const d = new THREE.Vector3(Math.sin(ph) * Math.cos(th), Math.cos(ph), Math.sin(ph) * Math.sin(th));
    const a = new THREE.Vector3(1, 0, 0); if (Math.abs(d.x) > .9) a.set(0, 0, 1);
    const u = new THREE.Vector3().crossVectors(d, a).normalize().multiplyScalar(w), v = new THREE.Vector3().crossVectors(d, u).normalize().multiplyScalar(w);
    const b0 = new THREE.Vector3().copy(d).multiplyScalar(0.02), tip = new THREE.Vector3().copy(d).multiplyScalar(L);
    const p1 = b0.clone().add(u), p2 = b0.clone().sub(u).add(v), p3 = b0.clone().sub(u).sub(v);
    for (const [x, y] of [[p1, p2], [p2, p3], [p3, p1]]) { pos.push(x.x, x.y, x.z, y.x, y.y, y.z, tip.x, tip.y, tip.z); colr.push(.28, .28, .28, .28, .28, .28, 1, 1, 1); }
  }
  const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3)); g.setAttribute('color', new THREE.Float32BufferAttribute(colr, 3)); g.computeVertexNormals(); return g;
}
const VERDES = { clasico: [[.05, .26, .09], [.08, .33, .12], [.04, .21, .08], [.10, .36, .10]], nevado: [[.08, .30, .15], [.10, .36, .18]], azul: [[.12, .32, .30], [.16, .38, .36], [.10, .27, .26]] };
const matCache = {}; function M(c, m, ro) { const k = c + ':' + m + ':' + ro; return matCache[k] || (matCache[k] = new THREE.MeshPhysicalMaterial({ color: c, metalness: m, roughness: ro, clearcoat: .8, clearcoatRoughness: .15 })); }
function rayas() { const c = document.createElement('canvas'); c.width = 64; c.height = 8; const x = c.getContext('2d'); for (let i = 0; i < 8; i++) { x.fillStyle = i % 2 ? '#fff' : '#d0142c'; x.fillRect(i * 8, 0, 8, 8); } const t = new THREE.CanvasTexture(c); t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(6, 1); t.colorSpace = THREE.SRGBColorSpace; return t; }
function crearAdorno(k) {
  const g = new THREE.Group(), s = 0.19;
  const esf = (c, m = .45, ro = .22) => { const e = new THREE.Mesh(new THREE.SphereGeometry(s, 28, 18), M(c, m, ro)); const t = new THREE.Mesh(new THREE.CylinderGeometry(s * .25, s * .25, s * .3, 10), M(0xc9a54a, 1, .3)); t.position.y = s; e.add(t); return e; };
  if (k === 'roja') g.add(esf(0xc8102e)); else if (k === 'dorada') g.add(esf(0xd9a521, .8, .2)); else if (k === 'azul') g.add(esf(0x1d3f9e)); else if (k === 'turquesa') g.add(esf(0x19c3c3)); else if (k === 'plata') g.add(esf(0xdfe5ec, .9, .15));
  else if (k === 'baston') { const cur = new THREE.CatmullRomCurve3([new THREE.Vector3(0, -.32, 0), new THREE.Vector3(0, .12, 0), new THREE.Vector3(.04, .22, 0), new THREE.Vector3(.14, .24, 0), new THREE.Vector3(.2, .16, 0)]); g.add(new THREE.Mesh(new THREE.TubeGeometry(cur, 40, .035, 10), new THREE.MeshStandardMaterial({ map: rayas(), roughness: .35 }))); }
  else if (k === 'estrella' || k === 'copo') { const sh = new THREE.Shape(), n = k === 'copo' ? 6 : 5; for (let i = 0; i < n * 2; i++) { const a = Math.PI / 2 + i * Math.PI / n, rr = i % 2 ? (k === 'copo' ? .06 : .09) : .22; const px = Math.cos(a) * rr, py = Math.sin(a) * rr; i ? sh.lineTo(px, py) : sh.moveTo(px, py); } const gg = new THREE.ExtrudeGeometry(sh, { depth: .04, bevelEnabled: true, bevelThickness: .015, bevelSize: .012, bevelSegments: 1 }); gg.center(); g.add(new THREE.Mesh(gg, k === 'copo' ? M(0xeaf4ff, .2, .2) : new THREE.MeshStandardMaterial({ color: 0xffd04a, emissive: 0xb07800, emissiveIntensity: .6, metalness: .7, roughness: .25 }))); }
  else if (k === 'regalo') { g.add(new THREE.Mesh(new THREE.BoxGeometry(.3, .3, .3), M(0xc8102e, .1, .4))); const cin = M(0xf2c14e, .6, .3); g.add(new THREE.Mesh(new THREE.BoxGeometry(.31, .31, .07), cin), new THREE.Mesh(new THREE.BoxGeometry(.07, .31, .31), cin)); }
  else if (k === 'campana') { const pts = []; for (let i = 0; i <= 12; i++) { const y = i / 12; pts.push(new THREE.Vector2(.05 + .17 * Math.pow(y, 2.2), .3 - y * .34)); } g.add(new THREE.Mesh(new THREE.LatheGeometry(pts, 28), M(0xd9a521, .9, .2))); }
  else if (k === 'corazon') { const sh = new THREE.Shape(); sh.moveTo(0, -.2); sh.bezierCurveTo(-.32, .02, -.14, .28, 0, .1); sh.bezierCurveTo(.14, .28, .32, .02, 0, -.2); const gg = new THREE.ExtrudeGeometry(sh, { depth: .07, bevelEnabled: true, bevelThickness: .03, bevelSize: .02, bevelSegments: 3 }); gg.center(); g.add(new THREE.Mesh(gg, M(0xd0142c, .3, .25))); }
  else if (k === 'muneco') { const b = M(0xf7f9fc, 0, .6); const a = new THREE.Mesh(new THREE.SphereGeometry(.15, 20, 14), b), c = new THREE.Mesh(new THREE.SphereGeometry(.1, 20, 14), b); a.position.y = -.08; c.position.y = .14; const n = new THREE.Mesh(new THREE.ConeGeometry(.02, .09, 8), M(0xff7a1a, 0, .5)); n.position.set(0, .14, .1); n.rotation.x = Math.PI / 2; const gor = new THREE.Mesh(new THREE.CylinderGeometry(.07, .08, .1, 14), M(0x13233b, 0, .5)); gor.position.y = .26; g.add(a, c, n, gor); }
  else if (k === 'casita') { const m1 = M(0x9a5a2b, 0, .7), gl = M(0xffffff, 0, .5); const base = new THREE.Mesh(new THREE.BoxGeometry(.26, .2, .22), m1); base.position.y = -.06; const tri = new THREE.Shape(); tri.moveTo(-.17, 0); tri.lineTo(0, .15); tri.lineTo(.17, 0); tri.closePath(); const tg = new THREE.ExtrudeGeometry(tri, { depth: .26, bevelEnabled: false }); tg.translate(0, 0, -.13); const techo = new THREE.Mesh(tg, M(0xb3122b, .1, .4)); techo.position.y = .04; const nv = new THREE.Mesh(new THREE.BoxGeometry(.3, .025, .27), gl); nv.position.y = .05; const pu = new THREE.Mesh(new THREE.BoxGeometry(.07, .1, .01), M(0xf2c14e, .3, .4)); pu.position.set(0, -.1, .115); g.add(base, techo, nv, pu); }
  g.userData.kind = k; return g;
}

function crearEscena(renderer, op) {
  op = Object.assign({ tipo: 'clasico', forma: 'clasico', altura: 7, luces: 600, colorLuces: 'calidas', noche: true, regalos: true, adornosMuestra: true }, op || {});
  const escena = new THREE.Scene();
  const pm = new THREE.PMREMGenerator(renderer); escena.environment = pm.fromScene(new RoomEnvironment(), 0.04).texture; escena.environmentIntensity = op.noche ? 0.35 : 0.8;
  const arbol = new THREE.Group(); escena.add(arbol);
  const H = op.altura, F = FORMAS[op.forma] || 1, R = 2.3 * F * (H / 7);
  seed = 11;
  const radio = h => R * Math.pow(Math.max(0, 1 - (h - 0.6) / (H - 0.45)), 1.0);
  const verdes = VERDES[op.tipo] || VERDES.clasico, nieve = op.tipo === 'nevado';
  const cono = new THREE.Mesh(new THREE.ConeGeometry(R * 0.72, H - 0.9, 24, 1, true), new THREE.MeshStandardMaterial({ color: 0x06180c, roughness: 1, side: THREE.DoubleSide }));
  cono.position.y = 0.9 + (H - 0.9) / 2; arbol.add(cono);
  const tronco = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.2, 1.2, 12), new THREE.MeshStandardMaterial({ color: 0x3b2616, roughness: .9 })); tronco.position.y = 0.35; arbol.add(tronco);
  // ramas por pisos, cada rama = fila de mechones
  const T = [], puntas = [];
  const det = op.detalle || 1; const pisos = Math.round((H - 0.9) / (0.24 / Math.sqrt(det)));
  for (let p = 0; p < pisos; p++) {
    const h0 = 0.75 + p * (H - 1.0) / pisos, rr = radio(h0); const m = Math.max(5, Math.round((7 + 14 * rr / R) * Math.sqrt(det))); const off = srnd(0, 6.28);
    for (let b = 0; b < m; b++) {
      const ang = off + b * Math.PI * 2 / m + srnd(-.25, .25), len = Math.max(0.25, rr * srnd(0.85, 1.1)), paso = 0.085 / Math.sqrt(det);
      const dir = new THREE.Vector3(Math.cos(ang), 0, Math.sin(ang)); const lado = new THREE.Vector3(-dir.z, 0, dir.x);
      const subir = srnd(0.05, 0.25), caer = srnd(0.18, 0.4);
      for (let d = 0.1; d <= len; d += paso) {
        const s = d / len, y = h0 + subir * d - caer * s * s * len * 0.6;
        const c = new THREE.Vector3(dir.x * d, y, dir.z * d);
        const fwd = new THREE.Vector3(dir.x, 0.35 - s * 0.6, dir.z).normalize();
        T.push([c, fwd, s, 0.9 + s * 0.35]);
        if (s > 0.12) { for (const sg of [-1, 1]) { const c2 = c.clone().addScaledVector(lado, sg * (0.07 + 0.05 * s)).add(new THREE.Vector3(0, -0.03, 0)); const f2 = fwd.clone().addScaledVector(lado, sg * 0.9).normalize(); T.push([c2, f2, s * 0.92, 0.8]); } }
        if (s > 0.55) puntas.push([c, s, ang]);
      }
    }
  }
  // relleno interior para que no se vea el cono
  const nr = Math.round(2600 * det * F * H / 7);
  for (let k = 0; k < nr; k++) { const h = srnd(0.8, H - 0.5), rr = radio(h) * srnd(0.45, 0.9), a = srnd(0, 6.28); const c = new THREE.Vector3(Math.cos(a) * rr, h, Math.sin(a) * rr); T.push([c, new THREE.Vector3(Math.cos(a), srnd(-.2, .4), Math.sin(a)).normalize(), rr / (radio(h) || 1) * 0.7, 1.1]); }
  // punta del árbol
  for (let k = 0; k < 12; k++) { const y = H - 0.65 + k * 0.04; T.push([new THREE.Vector3(srnd(-.04, .04), y, srnd(-.04, .04)), new THREE.Vector3(srnd(-.3, .3), 1, srnd(-.3, .3)).normalize(), 1, 0.85]); }
  const gm = geoMechon(), mat = new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.8, metalness: 0 });
  const mech = new THREE.InstancedMesh(gm, mat, T.length); const dummy = new THREE.Object3D(), col = new THREE.Color(), up = new THREE.Vector3(0, 1, 0), q = new THREE.Quaternion();
  T.forEach(([c, f, s, sc], i) => {
    q.setFromUnitVectors(up, f); dummy.position.copy(c); dummy.quaternion.copy(q); dummy.rotateY(srnd(0, 6.28)); dummy.scale.setScalar(sc * srnd(0.85, 1.2)); dummy.updateMatrix(); mech.setMatrixAt(i, dummy.matrix);
    const v = verdes[Math.floor(srnd(0, verdes.length))], ao = 0.16 + 0.95 * s;
    if (nieve && s > 0.7 && srnd(0, 1) < 0.45) col.setRGB(.85, .9, .95); else col.setRGB(v[0] * ao * 1.35, v[1] * ao * 1.35, v[2] * ao * 1.35);
    mech.setColorAt(i, col);
  });
  arbol.add(mech);
  // luces: puntitos cálidos en las puntas de las ramas
  const nl = Math.min(op.luces, puntas.length), gl = new THREE.SphereGeometry(0.03, 8, 6), ml = new THREE.MeshBasicMaterial({ toneMapped: false });
  const luces = new THREE.InstancedMesh(gl, ml, Math.max(1, nl)); const fase = [], base = []; const paleta = LUCES[op.colorLuces] || LUCES.calidas;
  const orden = puntas.map((p, i) => [srnd(0, 1), i]).sort((a, b) => a[0] - b[0]).map(x => x[1]);
  for (let i = 0; i < nl; i++) { const [c, s, ang] = puntas[orden[i]]; dummy.position.set(c.x * 1.04, c.y + 0.02, c.z * 1.04); dummy.rotation.set(0, 0, 0); dummy.scale.setScalar(1); dummy.updateMatrix(); luces.setMatrixAt(i, dummy.matrix); const p = paleta[i % paleta.length]; base.push(p); fase.push(srnd(0, 6.28)); col.setRGB(p[0] * 2, p[1] * 2, p[2] * 2); luces.setColorAt(i, col); }
  luces.visible = nl > 0; arbol.add(luces);
  // adornos de muestra colgados en las puntas (porcelana, no espejo)
  const esferas = new THREE.Group(); arbol.add(esferas);
  const colEsf = [0xb3122b, 0xd9a521, 0x19a9a9, 0xf3efe6, 0x9e1b32, 0x2a4fa8];
  const tips = puntas.filter(p => p[1] > 0.86 && p[0].y > 1.2 && p[0].y < H - 0.9); const ne = Math.min(tips.length, Math.round(44 * (H / 7) * F));
  const elegidas = tips.map((p, i) => [srnd(0, 1), p]).sort((a, b) => a[0] - b[0]).slice(0, ne).map(x => x[1]);
  const figuras = ['muneco', 'casita', 'regalo', 'campana', 'baston', 'corazon', 'estrella'];
  elegidas.forEach(([c, s, ang], i) => {
    if (i % 3 === 2) { const o = crearAdorno(figuras[(i / 3 | 0) % figuras.length]); o.scale.setScalar(1.25); o.position.set(c.x * 1.06 + Math.cos(ang) * 0.06, c.y - 0.28, c.z * 1.06 + Math.sin(ang) * 0.06); o.rotation.y = -ang + Math.PI / 2; esferas.add(o); return; }
    const r = srnd(0.12, 0.16), g = new THREE.Group();
    const e = new THREE.Mesh(new THREE.SphereGeometry(r, 28, 18), new THREE.MeshPhysicalMaterial({ color: colEsf[i % colEsf.length], metalness: 0.15, roughness: 0.32, clearcoat: 0.9, clearcoatRoughness: 0.2 }));
    const tapa = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.24, r * 0.24, r * 0.28, 10), new THREE.MeshStandardMaterial({ color: 0xc9a54a, metalness: 0.9, roughness: .3 })); tapa.position.y = r * 1.02;
    const hilo = new THREE.Mesh(new THREE.CylinderGeometry(0.004, 0.004, 0.12, 4), new THREE.MeshBasicMaterial({ color: 0xc9a54a })); hilo.position.y = r * 1.1 + 0.06;
    g.add(e, tapa, hilo); g.position.set(c.x * 1.06 + Math.cos(ang) * 0.05, c.y - r - 0.1, c.z * 1.06 + Math.sin(ang) * 0.05); esferas.add(g);
  });
  esferas.visible = op.adornosMuestra;
  // estrella
  const est = new THREE.Mesh(estrella(), new THREE.MeshStandardMaterial({ color: 0xffd04a, emissive: 0xffa800, emissiveIntensity: 0.55, metalness: .85, roughness: .22 }));
  est.position.y = H + 0.2; arbol.add(est);
  const luzEst = new THREE.PointLight(0xffc860, 3, 5, 1.5); luzEst.position.set(0, H + 0.3, 0.6); arbol.add(luzEst);
  // suelo nevado y regalos
  const suelo = new THREE.Mesh(new THREE.CircleGeometry(60, 64), new THREE.MeshStandardMaterial({ color: 0x8fa6c4, roughness: .95 })); suelo.rotation.x = -Math.PI / 2; escena.add(suelo);
  const sombra = new THREE.Mesh(new THREE.CircleGeometry(R * 1.1, 40), new THREE.MeshBasicMaterial({ color: 0x0b1f3a, transparent: true, opacity: .28, depthWrite: false })); sombra.rotation.x = -Math.PI / 2; sombra.position.y = 0.01; escena.add(sombra);
  if (op.regalos) {
    const reg = [[-1.5, 1.6, 0.7, 0.55, 0xc8102e, 0xf2c14e], [1.3, 1.9, 0.85, 0.5, 0x19a3a3, 0xffffff], [0.2, 2.3, 0.6, 0.42, 0xf2b705, 0xc8102e], [-0.6, -1.9, 0.7, 0.5, 0x1d3f9e, 0xf2c14e]];
    for (const [x, z, w, hh, c1, c2] of reg) {
      const g = new THREE.Group(); const caja = new THREE.Mesh(new THREE.BoxGeometry(w, hh, w), new THREE.MeshStandardMaterial({ color: c1, roughness: .5 })); g.add(caja);
      const mr = new THREE.MeshStandardMaterial({ color: c2, roughness: .35, metalness: .3 });
      const c1m = new THREE.Mesh(new THREE.BoxGeometry(w * 1.01, hh * 1.01, w * 0.14), mr), c2m = new THREE.Mesh(new THREE.BoxGeometry(w * 0.14, hh * 1.01, w * 1.01), mr); g.add(c1m, c2m);
      for (const s of [-1, 1]) { const moño = new THREE.Mesh(new THREE.TorusGeometry(w * 0.13, w * 0.045, 8, 16), mr); moño.position.set(s * w * 0.12, hh / 2 + w * 0.08, 0); moño.rotation.y = Math.PI / 2; moño.rotation.x = s * 0.5; g.add(moño); }
      g.position.set(x, hh / 2, z); g.rotation.y = srnd(-.6, .6); escena.add(g);
    }
  }
  // luz
  const hemi = new THREE.HemisphereLight(op.noche ? 0x9aa8c8 : 0xffffff, op.noche ? 0x1a2238 : 0x8a9aa8, op.noche ? 0.35 : 1.2); escena.add(hemi);
  const sol = new THREE.DirectionalLight(op.noche ? 0x9fb4ff : 0xfff2dd, op.noche ? 0.9 : 2.2); sol.position.set(4, 9, 6); escena.add(sol);
  const calida = new THREE.PointLight(0xffb060, op.noche ? 14 : 4, 14, 1.4); calida.position.set(0, H * 0.45, 3.2); escena.add(calida);
  function animar(t) {
    for (let i = 0; i < nl; i++) { const a = 0.7 + 0.3 * Math.sin(t * 2.6 + fase[i]); const p = base[i]; col.setRGB(p[0] * 3.2 * a, p[1] * 3.2 * a, p[2] * 3.2 * a); luces.setColorAt(i, col); }
    luces.instanceColor.needsUpdate = true;  luzEst.intensity = 3 + Math.sin(t * 3) * 0.8;
  }
  return { escena, arbol, esferas, animar, H, R, radio, est };
}

const KINDS = [
  ['roja', '🔴', 'Esfera roja'], ['dorada', '🟡', 'Esfera dorada'], ['azul', '🔵', 'Esfera azul'], ['turquesa', '🩵', 'Esfera turquesa'],
  ['baston', '🍬', 'Bastón'], ['estrella', '⭐', 'Estrella'], ['regalo', '🎁', 'Regalito'], ['campana', '🔔', 'Campana'],
  ['corazon', '❤️', 'Corazón'], ['muneco', '⛄', 'Muñeco'], ['copo', '❄️', 'Copo'], ['plata', '⚪', 'Esfera plata'], ['casita', '🏠', 'Casita']];
const movil = matchMedia('(max-width:860px)').matches;
let op = { tipo: 'clasico', forma: 'clasico', altura: 7, luces: 700, colorLuces: 'calidas', noche: 1 }, adornos = [];
try { const h = location.hash.slice(1); if (h.startsWith('a=')) { const d = JSON.parse(decodeURIComponent(escape(atob(h.slice(2))))); Object.assign(op, d.o || {}); adornos = (d.a || []).slice(0, 80); } } catch (e) {}
const lz = document.getElementById('lienzo');
const r = new THREE.WebGLRenderer({ antialias: true }); r.setPixelRatio(Math.min(devicePixelRatio, movil ? 1.5 : 2)); r.toneMapping = THREE.ACESFilmicToneMapping; lz.appendChild(r.domElement);
const cam = new THREE.PerspectiveCamera(32, 1, 0.1, 200); cam.position.set(14, 6, 18);
const ctl = new OrbitControls(cam, r.domElement); ctl.enableDamping = true; ctl.target.set(0, 3.6, 0); ctl.minDistance = 7; ctl.maxDistance = 34; ctl.maxPolarAngle = Math.PI * 0.53; ctl.autoRotate = true; ctl.autoRotateSpeed = 0.7; ctl.enablePan = false;
ctl.addEventListener('start', () => { ctl.autoRotate = false; document.getElementById('pista').style.display = 'none'; });
let A = null, comp = null, bloom = null; const grupoAd = new THREE.Group();
function cielo(noche) { const c = document.createElement('canvas'); c.width = 16; c.height = 256; const x = c.getContext('2d'); const g = x.createLinearGradient(0, 0, 0, 256);
  if (noche) { g.addColorStop(0, '#071026'); g.addColorStop(.6, '#12295a'); g.addColorStop(1, '#22427f'); } else { g.addColorStop(0, '#9fc6ee'); g.addColorStop(1, '#e9f2fb'); }
  x.fillStyle = g; x.fillRect(0, 0, 16, 256); const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; return t; }
function limpiar(o) { o.traverse(m => { if (m.geometry) m.geometry.dispose(); if (m.material) { (Array.isArray(m.material) ? m.material : [m.material]).forEach(x => { if (x.map) x.map.dispose(); x.dispose(); }); } }); }
function construir() {
  if (A) { A.escena.remove(grupoAd); limpiar(A.escena); }
  A = crearEscena(r, { detalle: movil ? 0.55 : 1, tipo: op.tipo, forma: op.forma, altura: +op.altura, luces: +op.luces, colorLuces: op.colorLuces, noche: !!+op.noche });
  A.escena.background = cielo(!!+op.noche); A.escena.add(grupoAd); A.esferas.visible = adornos.length === 0;
  r.toneMappingExposure = +op.noche ? 1.05 : 0.9;
  comp = new EffectComposer(r); comp.addPass(new RenderPass(A.escena, cam)); bloom = new UnrealBloomPass(new THREE.Vector2(256, 256), +op.noche ? 0.5 : 0.15, 0.25, 0.93); comp.addPass(bloom); comp.addPass(new OutputPass());
  ctl.target.set(0, A.H * 0.5, 0); tam(); colocarTodos();
}
// adornos
function colocar(d) { const o = crearAdorno(d.k); const h = d.h * A.H, rr = A.radio(h) * 1.12 + 0.3; o.position.set(Math.cos(d.a) * rr, h - A.radio(h) * 0.12, Math.sin(d.a) * rr); o.rotation.y = -d.a + Math.PI / 2; o.scale.setScalar(1.7); o.userData.d = d; grupoAd.add(o); }
function colocarTodos() { while (grupoAd.children.length) { const c = grupoAd.children.pop(); limpiar(c); } adornos.forEach(colocar); A.esferas.visible = adornos.length === 0; cuenta(); }
function cuenta() { document.getElementById('cuenta').textContent = adornos.length ? adornos.length + ' adornos colgados' : 'Todavía no cuelgas adornos: se ven los de muestra.'; }
let elegido = null, modoQuitar = false;
const cont = document.getElementById('adornos');
KINDS.forEach(([k, i, n]) => { const b = document.createElement('button'); b.innerHTML = '<span class="ico">' + i + '</span>' + n; b.setAttribute('aria-pressed', 'false'); b.onclick = () => { elegido = elegido === k ? null : k; modoQuitar = false; sincBotones(); if (elegido) aviso('Ahora toca el árbol para colgar: ' + n.toLowerCase()); }; b.dataset.k = k; cont.appendChild(b); });
function sincBotones() { cont.querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', b.dataset.k === elegido)); document.getElementById('quitar').setAttribute('aria-pressed', modoQuitar); }
document.getElementById('quitar').onclick = () => { modoQuitar = !modoQuitar; elegido = null; sincBotones(); if (modoQuitar) aviso('Toca el adorno que quieras quitar'); };
document.getElementById('vaciar').onclick = () => { adornos = []; colocarTodos(); };
const ray = new THREE.Raycaster(), pt = new THREE.Vector2(); let down = null;
r.domElement.addEventListener('pointerdown', e => { down = [e.clientX, e.clientY]; });
r.domElement.addEventListener('pointerup', e => {
  if (!down || Math.hypot(e.clientX - down[0], e.clientY - down[1]) > 8) return; const rc = r.domElement.getBoundingClientRect();
  pt.set((e.clientX - rc.left) / rc.width * 2 - 1, -(e.clientY - rc.top) / rc.height * 2 + 1); ray.setFromCamera(pt, cam);
  if (modoQuitar) { const hit = ray.intersectObjects(grupoAd.children, true)[0]; if (hit) { let o = hit.object; while (o.parent !== grupoAd) o = o.parent; adornos = adornos.filter(x => x !== o.userData.d); colocarTodos(); } return; }
  if (!elegido) { if (!ctl.autoRotate) return; aviso('Elige un adorno en «Adornos» y toca el árbol'); return; }
  const hit = ray.intersectObject(A.arbol, true)[0]; if (!hit) return;
  if (adornos.length >= 80) { aviso('Ya tiene muchos adornos: quita alguno'); return; }
  const p = hit.point; const d = { k: elegido, h: Math.min(.95, Math.max(.12, p.y / A.H)), a: Math.atan2(p.z, p.x) }; adornos.push(d); colocar(d); A.esferas.visible = false; cuenta();
});
// panel
document.querySelectorAll('[role=tab]').forEach(b => b.onclick = () => { document.querySelectorAll('[role=tab]').forEach(x => x.setAttribute('aria-selected', x === b)); document.getElementById('tab-arbol').hidden = b.dataset.tab !== 'arbol'; document.getElementById('tab-adornos').hidden = b.dataset.tab !== 'adornos'; });
let tRe = 0; function reconstruir() { clearTimeout(tRe); tRe = setTimeout(construir, 120); }
document.querySelectorAll('.seg').forEach(s => { const k = s.dataset.op; s.querySelectorAll('button').forEach(b => { b.setAttribute('aria-pressed', String(op[k]) === b.dataset.v); b.onclick = () => { op[k] = b.dataset.v; s.querySelectorAll('button').forEach(x => x.setAttribute('aria-pressed', x === b)); reconstruir(); }; }); });
const alt = document.getElementById('alt'), luc = document.getElementById('luc');
function etq() { document.getElementById('altv').textContent = (op.altura * 0.3).toFixed(1).replace('.0', '') + ' m'; document.getElementById('lucv').textContent = op.luces + ' focos'; }
alt.value = op.altura; luc.value = op.luces; etq();
alt.oninput = () => { op.altura = +alt.value; etq(); reconstruir(); }; luc.oninput = () => { op.luces = +luc.value; etq(); reconstruir(); };
function aviso(t) { const a = document.getElementById('aviso'); a.textContent = t; a.classList.add('v'); clearTimeout(a._t); a._t = setTimeout(() => a.classList.remove('v'), 2200); }
document.getElementById('compartir').onclick = async () => {
  const d = btoa(unescape(encodeURIComponent(JSON.stringify({ o: op, a: adornos.map(x => ({ k: x.k, h: +x.h.toFixed(3), a: +x.a.toFixed(3) })) })))); const url = location.origin + location.pathname + '#a=' + d;
  history.replaceState(null, '', '#a=' + d);
  if (navigator.share) { try { await navigator.share({ title: 'Mira mi árbol de Navidad', text: 'Decoré mi árbol en 3D 🎄', url }); return; } catch (e) {} }
  try { await navigator.clipboard.writeText(url); aviso('Enlace copiado: pégalo donde quieras'); } catch (e) { prompt('Copia tu enlace', url); }
};
function tam() { const w = lz.clientWidth, h = lz.clientHeight; r.setSize(w, h, false); cam.aspect = w / h; cam.updateProjectionMatrix(); if (comp) { comp.setSize(w, h); }
  if (!tam.hecho && A) { const vf = THREE.MathUtils.degToRad(cam.fov / 2), hf = Math.atan(Math.tan(vf) * cam.aspect); const d = Math.max((A.H + 1.6) / 2 / Math.tan(vf), (A.R + 0.8) / Math.tan(hf)) * 1.22; cam.position.set(d * 0.6, A.H * 0.5, d * 0.8); tam.hecho = 1; } }
addEventListener('resize', tam);
construir();
const reloj = new THREE.Clock(); let visible = true; document.addEventListener('visibilitychange', () => visible = !document.hidden);
(function bucle() { requestAnimationFrame(bucle); if (!visible) return; const t = reloj.getElapsedTime(); ctl.update(); A.animar(t); A.est.quaternion.copy(cam.quaternion); comp.render(); })();
window.__listo = true;
</script></body></html>

UOA3D;
    $ini = 'https://' . $sub . '/';
    echo strtr($h, array('%%THREE%%' => 'https://cdn.jsdelivr.net/npm/three@0.170.0', '%%INICIO%%' => esc_url($ini), '%%CREAR%%' => esc_url($ini)));
    exit;
}, 1);
