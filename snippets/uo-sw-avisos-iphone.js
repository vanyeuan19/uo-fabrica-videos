

/* UO-AVISOS-IPHONE (29 dic 2026, areas/avisos/foto-en-iphone.md). iOS no pinta la imagen ni el icono del aviso
   y corta el titulo a unas 25 letras: aqui, SOLO en iPhone y iPad, el precio va de titulo y el producto completo
   en el texto. En Windows, Android y lo demas no cambia nada. Si algo falla, sale el aviso original. */
function uoAvisoIos(t, n) {
  t = String(t || ''); var b = String((n && n.body) || ''), m = t.match(/^(\$[\d.,]+(?: \(-\d+%\))?) \u00b7 (.+)$/);
  if (m) {
    b = b.split('\n').filter(function (l) { return l && !/^Toca para ver/.test(l); });
    var i = b.findIndex(function (l) { return /^(Antes|Cup\u00f3n)/.test(l); }), pre = i < 0 ? b.splice(0) : b.splice(0, i);
    return [m[1], pre.concat([m[2]], b).join('\n')];
  }
  if (/^Tu publicaci\u00f3n ha sido aprobada y publicada\.?$/.test(t)) { return ['Publicaci\u00f3n aprobada', b]; }
  return [t, b];
}
if (/iPhone|iPad|iPod/.test(self.navigator.userAgent)) {
  try {
    var uoMuestra = ServiceWorkerRegistration.prototype.showNotification;
    ServiceWorkerRegistration.prototype.showNotification = function (t, n) {
      var x = [t, n];
      try { var y = uoAvisoIos(t, n); x = [y[0], Object.assign({}, n, { body: y[1] })]; } catch (err) { x = [t, n]; }
      return uoMuestra.call(this, x[0], x[1]);
    };
  } catch (err) {}
}
