/* Motor de cálculo de la calculadora de promos bancarias. Sin pantalla: se prueba con pruebas.js */
function UOPC_motor(){
 var r2=function(n){return Math.round((n+1e-9)*100)/100;};
 function norm(p){
  if(p._n){return p;}
  var n=String(p.n||'');p._n=1;p.bs=typeof p.b==='string'?[p.b]:(p.b||[]);
  p.ts=(p.t||[]).map(function(x){return x===''?'*':x;});p.gen=p.ts.indexOf('*')>=0?1:0;
  p.acc=p.acc||/(m[ií]nimo|\$[\d,.]+)[^.]{0,30}\bacumulad/i.test(n)?1:0;
  p.noac=/no (es )?acumulable con otr|ni con otras promoc|no se combina|no acumulable con otr/i.test(n)?1:0;
  p.nuevo=/(clientes?|usuarios?) nuev|primera compra/i.test(n)?1:0;
  p.reg=p.reg||/registro (obligatorio|previo)|reg[ií]strate|act[ií]vala|requiere registro/i.test(n)?1:0;
  var m=n.match(/compras? de \$([\d,]+(?:\.\d+)?) a \$([\d,]+(?:\.\d+)?)/i);p.max=p.max||(m?parseFloat(m[2].replace(/,/g,'')):0);
  return p;}
 function plazoOk(p,m){return p.msi==='*'||p.msi.indexOf(m)>=0;}
 function comunes(a,b){if(a==='*'){return b;}if(b==='*'){return a;}return a.filter(function(x){return b.indexOf(x)>=0;});}
 function pct(p,base,o){var x=p.p||0,nv=o.niveles&&o.niveles[p.id];if(p.niv&&nv!=null&&nv!==''){x=parseFloat(nv);}(p.esc||[]).forEach(function(e){if(base>=e[0]){x=e[1];}});if(p.extra&&p.extra[o.tienda]){x+=p.extra[o.tienda];}return x;}
 /* una promo sobre una base (lo que de verdad se cobra) */
 function evalua(p,o,base){
  norm(p);if(base==null){base=Math.max(0,o.precio-(o.extra||0));}
  var r={p:p,est:'ok',ah:0,falta:0,porc:0,base:base,topado:0,conf:0};
  if(o.dia<p.d[0]||o.dia>p.d[1]){r.est=o.dia<p.d[0]?'pronto':'vencida';}
  else if(o.msi!=null&&!plazoOk(p,o.msi)){r.est='plazo';}
  if(p.k==='info'){if(r.est==='ok'){r.est='info';}return r;}
  if(p.min&&base<p.min){r.falta=r2(p.min-base);if(r.est==='ok'){r.est=p.acc?'acum':'min';}}
  if(p.max&&base>p.max&&r.est==='ok'){r.est='max';} /* sus bases ponen un máximo de compra: arriba de eso no vale */
  if(p.k==='fijo'){r.ah=Math.min(p.f||0,base);}
  else{r.porc=pct(p,base,o);r.ah=base*r.porc/100;if(p.tope&&r.ah>=p.tope){r.topado=r.ah>p.tope?1:0;r.ah=p.tope;}}
  r.ah=r2(r.ah);
  if((p.k!=='fijo'&&!p.tope)||p.gen){r.conf=1;}
  return r;}
 /* todas las formas de pagar con un banco: una promo sola, o cupón + bonificación si las bases lo dejan */
 function combos(promos,banco,o){
  var L=[],cup=[],bon=[];
  promos.forEach(function(p){norm(p);if(p.bs.indexOf(banco)<0||!(p.gen||p.ts.indexOf(o.tienda)>=0)){return;}var r=evalua(p,o);if(r.est!=='ok'||r.ah<=0){return;}(p.k==='cupon'?cup:bon).push(r);});
  function mete(c,b){var t=r2((c?c.ah:0)+(b?b.ah:0)),x=Math.max(0,o.precio-(o.extra||0));L.push({banco:banco,cup:c,bon:b,tot:t,hoy:r2(x-(c?c.ah:0)),final:r2(x-t),msi:comunes(c?c.p.msi:'*',b?b.p.msi:'*'),conf:(c&&c.conf)||(b&&b.conf)?1:0});}
  cup.forEach(function(c){mete(c,null);});bon.forEach(function(b){mete(null,b);});
  cup.forEach(function(c){bon.forEach(function(b){if(c.p.noac||b.p.noac){return;}var pz=comunes(c.p.msi,b.p.msi);if(pz!=='*'&&!pz.length){return;}var b2=evalua(b.p,o,c.base-c.ah);if(b2.est==='ok'&&b2.ah>0){mete(c,b2);}});});
  return L;}
 function orden(a,b){return b.tot-a.tot||a.conf-b.conf||(b.cup?b.cup.ah:0)-(a.cup?a.cup.ah:0);}
 function mejores(promos,bancos,o){return bancos.map(function(b){return combos(promos,b,o).sort(orden)[0];}).filter(Boolean).sort(orden);}
 function mensual(hoy,m){return m>0?r2(hoy/m):hoy;}
 /* compra ideal: hasta dónde sigue creciendo el ahorro */
 function ideal(r){return r.p.tope&&r.porc?r2(r.p.tope*100/r.porc):0;}
 /* promo escrita a mano: {tipo:'ya'|'luego',modo:'p'|'f',val,tope,min,msi} */
 function manual(x,o){
  var base=Math.max(0,o.precio-(o.extra||0)),falta=x.min&&base<x.min?r2(x.min-base):0,b=x.modo==='f'?Math.min(x.val||0,base):base*Math.min(100,x.val||0)/100,ah=x.tope&&b>x.tope?x.tope:b;
  if(falta){ah=0;}ah=r2(ah);var hoy=x.tipo==='ya'?r2(base-ah):r2(base);
  return{ah:ah,falta:falta,topado:!falta&&x.tope&&b>x.tope?1:0,hoy:hoy,luego:x.tipo==='ya'?0:ah,final:r2(base-ah),mes:mensual(hoy,x.msi||0),ideal:x.tope&&x.val&&x.modo!=='f'?r2(x.tope*100/x.val):0};}
 return{norm:norm,evalua:evalua,combos:combos,mejores:mejores,mensual:mensual,ideal:ideal,manual:manual,plazoOk:plazoOk,r2:r2};
}
