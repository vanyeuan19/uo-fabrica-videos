(function(){
'use strict';
if(window.UOPC_listo){return;}window.UOPC_listo=1;
var C=window.UOPC,M=UOPC_motor(),K='uopc_mias',MX='America/Mexico_City';C.promos.forEach(M.norm);
var IC={x:'<path d="M6 6l12 12M18 6L6 18"/>',link:'<path d="M10 14a4 4 0 0 0 6 .4l3-3a4 4 0 0 0-5.7-5.7l-1.2 1.2M14 10a4 4 0 0 0-6-.4l-3 3a4 4 0 0 0 5.7 5.7l1.2-1.2"/>',copia:'<rect x="9" y="9" width="11" height="11" rx="2.5"/><path d="M5 15V6.5A2.5 2.5 0 0 1 7.500 4H15"/>',ok:'<path d="M5 12.5l4.500 4.500L19 7.500"/>',ab:'<path d="M6 9l6 6 6-6"/>',av:'<path d="M12 8v5M12 16.500v.01"/><circle cx="12" cy="12" r="9"/>',foco:'<path d="M9 18h6M10 21h4M8.500 14.500a6 6 0 1 1 7 0c-.6.500-1 1.200-1 2h-5c0-.8-.4-1.500-1-2z"/>',comp:'<path d="M12 15V4M8 7.500L12 3.500l4 4M5 12v6.500A1.500 1.500 0 0 0 6.500 20h11a1.500 1.500 0 0 0 1.500-1.500V12"/>'};
function ic(k){return '<svg viewBox="0 0 24 24" aria-hidden="true">'+IC[k]+'</svg>';}
function e(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
function $m(n){n=Math.round(n*100)/100;return '$'+n.toLocaleString('es-MX',{minimumFractionDigits:n%1?2:0,maximumFractionDigits:2});}
function num(s){return Math.min(9999999,parseFloat(String(s||'').replace(/[^\d.]/g,''))||0);}
function miles(s){s=String(s||'').replace(/[^\d.]/g,'');var p=s.split('.'),a=p[0].replace(/^0+(?=\d)/,'').slice(0,7).replace(/\B(?=(\d{3})+$)/g,',');return p.length>1?(a||'0')+'.'+p[1].slice(0,2):a;}
function hoy(){try{return new Intl.DateTimeFormat('en-CA',{timeZone:MX,year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date()).slice(0,10);}catch(x){return new Date().toISOString().slice(0,10);}}
function mas(d,n){var x=new Date(d+'T12:00:00Z');x.setUTCDate(x.getUTCDate()+n);return x.toISOString().slice(0,10);}
function fecha(d){return new Date(d+'T12:00:00Z').toLocaleDateString('es-MX',{day:'numeric',month:'long',timeZone:'UTC'});}
function vence(d){var h=hoy();return d===h?'termina hoy':d===mas(h,1)?'termina mañana':'hasta el '+fecha(d);}
function host(u){try{return new URL(u).hostname.toLowerCase().replace(/^www\./,'');}catch(x){return '';}}
function tde(h){if(!h){return '';}for(var i in C.tiendas){if(C.tiendas[i].d.some(function(d){return h===d||h.slice(-(d.length+1))==='.'+d;})){return i;}}return '';}
function des(u,n){n=n||0;var h=host(u);if(n>3||!h||tde(h)){return u;}try{var q=new URL(u).searchParams,k=['dl','url','ued','murl','u','p','destination','r','redirect','to','link'];for(var i=0;i<k.length;i++){var v=q.get(k[i]);if(v&&/^https?:/i.test(v)){return des(v,n+1);}}}catch(x){}return u;}
function b64(s){return btoa(unescape(encodeURIComponent(s))).replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,'');}
/* Amazon va directo y a la vista con nuestra etiqueta; las demás pasan por el redirector del sitio */
function sale(u){try{var U=new URL(u),t=/(^|\.)amazon\.com\.mx$/.test(U.hostname)?C.amx:/(^|\.)amazon\.com$/.test(U.hostname)?C.aus:'';if(t){['ascsubtag','linkCode','linkId','ref_','fbclid'].forEach(function(k){U.searchParams.delete(k);});U.searchParams.set('tag',t);return U.href;}}catch(x){}return C.ir+b64(u);}
function tn(t){return C.tiendas[t]&&t!=='otra'?C.tiendas[t].n:'la tienda';}
function pz(m){if(m==='*'){return 'cualquier forma de pago';}var a=m.slice().sort(function(x,y){return x-y;}),z=a.filter(Boolean),t=z.length?(z.length>1?z.slice(0,-1).join(', ')+' o '+z[z.length-1]:z[0])+' meses':'';return a[0]===0?(t?'contado o '+t:'una sola exhibición'):t;}
function que(r){var p=r.p,s=p.k==='fijo'?$m(p.f):r.porc+'%';return s+(p.k==='cupon'?' de descuento':' de bonificación')+(p.tope&&p.k!=='fijo'?', hasta '+$m(p.tope):'');}
function lee(){try{var v=JSON.parse(localStorage.getItem(K)||'[]');return Array.isArray(v)?v.filter(function(b){return C.bancos[b];}):[];}catch(x){return [];}}
function guarda(v){try{localStorage.setItem(K,JSON.stringify(v));}catch(x){}}
function vig(d,t){return C.promos.filter(function(p){return p.k!=='info'&&p.d[0]<=d&&p.d[1]>=d&&(!t||p.gen||p.ts.indexOf(t)>=0);});}
function cuenta(L){var v={};L.forEach(function(p){v[p.g||p.id]=1;});return Object.keys(v).length;}
function raiz(h){var s=h.shadowRoot||h.attachShadow({mode:'open'});s.innerHTML='<style>'+C.css+'</style><div class="c"></div>';return s.querySelector('.c');}

function calc(R,pre,en){
 var S={tab:'hoy',t:'',b:lee(),m:null,dia:hoy(),extra:0,precio:0,sel:null,niv:{},url:'',uf:'',op:[{tipo:'ya',modo:'p',val:0,tope:0,min:0,msi:0}],oi:0},pedido='',auto=0;
 var g=function(s){return R.querySelector(s);},nv=cuenta(vig(S.dia));
 var cab='<div class="h"><h2 id="uopc-h" tabindex="-1">¿Cuánto ahorras con tu tarjeta?</h2><p>'+(nv?nv+(nv===1?' promo vigente':' promos vigentes')+' hoy'+(C.rev?' · revisadas el '+fecha(C.rev):''):'Pon los datos de tu promo y haz la cuenta')+'</p><img src="'+e(C.img)+'" alt="" width="88" height="88">'+(en?'':'<button type="button" class="x" aria-label="Cerrar">'+ic('x')+'</button>')+'</div>';
 var cuerpo='<div class="m"><div class="i">'
 +'<div class="tb"><button type="button" data-tab="hoy">Promos de hoy</button><button type="button" data-tab="mia">Tengo otra promo</button></div>'
 +'<div class="b"><label class="lb" for="uopc-p">Tu compra</label><div class="en1 hy">'+ic('link')+'<input type="url" inputmode="url" class="url" autocomplete="off" aria-label="Enlace del producto" placeholder="Pega el enlace del producto"></div><div class="pdw" aria-live="polite"></div>'
 +'<div class="pr"><span aria-hidden="true">$</span><input id="uopc-p" class="p" inputmode="decimal" autocomplete="off" placeholder="0" aria-label="Precio en pesos"></div><input type="range" class="rg" min="0" max="1000" step="1" aria-label="Mueve el precio para ver cómo cambia tu ahorro"></div>'
 +'<div class="hy"><div class="b"><h3>Tienda</h3><div class="ch fl ti"></div></div><div class="b"><h3>Tus tarjetas <span class="su">elige las que tengas; se guardan solo en este aparato</span></h3><div class="ch ba"></div></div><div class="b"><h3>¿Cómo quieres pagar?</h3><div class="ch fl ms"></div></div>'
 +'<details class="mo"><summary>Más opciones'+ic('ab')+'</summary><div class="gr"><label>Cupón o descuento extra de la tienda ($)<input class="ex" inputmode="decimal" placeholder="0"></label><label>Día de compra<select class="di"></select></label></div></details></div>'
 +'<div class="mi" hidden></div>'
 +'<details><summary>¿Qué significa cada cosa?'+ic('ab')+'</summary><dl class="gl"><dt>Descuento con cupón</dt><dd>Se resta en el momento: pagas menos hoy.</dd><dt>Bonificación</dt><dd>Hoy pagas completo y el banco te regresa el dinero después, en tu estado de cuenta.</dd><dt>Tope</dt><dd>Lo más que te pueden dar, aunque gastes más.</dd><dt>Compra mínima</dt><dd>Lo que tienes que gastar para que la promo cuente.</dd><dt>Meses sin intereses</dt><dd>El total se divide en pagos iguales. Si te atrasas, el banco sí puede cobrarte.</dd><dt>Registro</dt><dd>Hay que activar la promo en la app o página del banco. Si no, no te regresan nada.</dd></dl></details>'
 +'</div><div class="o"></div></div><button type="button" class="q"></button><div class="sr" aria-live="polite" style="position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)"></div>';
 var W=en?document.createElement('div'):document.createElement('dialog');W.className=en?'en':'';if(!en){W.setAttribute('aria-labelledby','uopc-h');}else{W.setAttribute('role','group');W.setAttribute('aria-label','Calculadora de promociones bancarias');}
 W.innerHTML=cab+cuerpo;R.appendChild(W);
 var P=g('.p'),U=g('.url'),G=g('.rg'),O=g('.o'),Q=g('.q'),mx=20000;

 function o(b){return{tienda:S.t,precio:S.precio,extra:S.extra,dia:S.dia,msi:S.m,niveles:S.niv};}
 function chip(d,v,on,t,x){return '<button type="button" data-'+d+'="'+e(v)+'" aria-pressed="'+(on?'true':'false')+'"'+(x||'')+'>'+t+'</button>';}
 function pinta(){
  g('[data-tab=hoy]').setAttribute('aria-pressed',S.tab==='hoy');g('[data-tab=mia]').setAttribute('aria-pressed',S.tab==='mia');
  R.querySelectorAll('.hy').forEach(function(x){x.hidden=S.tab!=='hoy';});g('.mi').hidden=S.tab!=='mia';if(S.tab==='mia'){mia();return res();}
  var T={},V=vig(S.dia);V.forEach(function(p){p.ts.forEach(function(t){if(t!=='*'&&C.tiendas[t]&&!T[t]){T[t]=cuenta(V.filter(function(x){return x.ts.indexOf(t)>=0;}));}});});
  var ks=Object.keys(T).sort(function(a,b){return T[b]-T[a];});if(S.t&&ks.indexOf(S.t)<0){ks.unshift(S.t);}
  var otras=Object.keys(C.tiendas).filter(function(t){return ks.indexOf(t)<0;});
  g('.ti').innerHTML=ks.map(function(t){return chip('t',t,S.t===t,e(t==='otra'?'Otra tienda':C.tiendas[t].n)+(T[t]?'<em>'+T[t]+'</em>':''));}).join('')+'<label><select class="ot" aria-label="Otra tienda"><option value="">Otra tienda…</option>'+otras.map(function(t){return '<option value="'+t+'">'+e(C.tiendas[t].n)+'</option>';}).join('')+'</select></label>';
  var B={};vig(S.dia,S.t||null).forEach(function(p){p.bs.forEach(function(b){B[b]=(B[b]||0)+1;});});
  var bs=Object.keys(C.bancos).filter(function(b){return B[b]||S.b.indexOf(b)>=0;}),bo=Object.keys(C.bancos).filter(function(b){return bs.indexOf(b)<0;});
  g('.ba').innerHTML=chip('b','',!S.b.length,'Comparar todas')+bs.map(function(b){return chip('b',b,S.b.indexOf(b)>=0,'<span'+(B[b]?'':' class="no"')+'>'+e(C.bancos[b])+'</span>');}).join('')+(bo.length?'<label><select class="ob" aria-label="Otra tarjeta"><option value="">Otra tarjeta…</option>'+bo.map(function(b){return '<option value="'+b+'">'+e(C.bancos[b])+'</option>';}).join('')+'</select></label>':'');
  g('.ms').innerHTML=chip('m','',S.m===null,'Lo que más convenga')+[0,3,6,9,12,13,15,18,24].map(function(m){return chip('m',m,S.m===m,m?m+' meses':'De contado');}).join('');
  var ds={};ds[hoy()]='Hoy, '+fecha(hoy());for(var i=1;i<21;i++){var d=mas(hoy(),i);if(vig(d,S.t||null).length&&Object.keys(ds).length<9){ds[d]=(i===1?'Mañana, ':'')+fecha(d);}}if(!ds[S.dia]){S.dia=hoy();}
  g('.di').innerHTML=Object.keys(ds).map(function(d){return '<option value="'+d+'"'+(d===S.dia?' selected':'')+'>'+ds[d]+'</option>';}).join('');
  res();}
 function mia(){var x=S.op[S.oi],L=g('.mi'),f=function(k,t,ph){return '<label>'+t+'<input data-f="'+k+'" inputmode="decimal" autocomplete="off" placeholder="'+(ph||'0')+'" value="'+(x[k]?miles(x[k]):'')+'"></label>';};
  L.innerHTML='<div class="op ch">'+S.op.map(function(_,i){return chip('oi',i,i===S.oi,'Opción '+(i+1));}).join('')+(S.op.length<3?'<button type="button" data-mas>+ Comparar otra</button>':'')+(S.op.length>1?'<button type="button" class="no" data-qui>Quitar</button>':'')+'</div>'
  +'<span class="lb">¿Cuándo te hacen el descuento?</span><div class="sg">'+chip('tipo','ya',x.tipo==='ya','Al pagar')+chip('tipo','luego',x.tipo==='luego','Me lo regresan después')+'</div>'
  +'<span class="lb">¿De cuánto es?</span><div class="sg">'+chip('modo','p',x.modo==='p','Porcentaje %')+chip('modo','f',x.modo==='f','Cantidad en $')+'</div>'
  +'<div class="gr">'+f('val',x.modo==='p'?'Porcentaje (%)':'Cantidad ($)',x.modo==='p'?'10':'500')+f('tope','Tope ($), si tiene')+f('min','Compra mínima ($)')+'<label>Meses sin intereses<select data-f="msi">'+[0,3,6,9,12,13,15,18,20,24].map(function(m){return '<option value="'+m+'"'+(x.msi===m?' selected':'')+'>'+(m?m+' meses':'De contado')+'</option>';}).join('')+'</select></label></div><p class="ns" style="margin-bottom:18px">Estos datos vienen en los términos de tu banco o de la tienda. Nunca te pedimos el número de tu tarjeta.</p>';}

 function heroe(q){ /* q: ah, hoy, luego, final, meses, cup */
  var t=Math.max(1,S.precio),bar='<div class="br" aria-hidden="true"><i class="p1" style="flex-grow:'+(q.final/t)+'"></i>'+(q.ya?'<i class="p2" style="flex-grow:'+(q.ya/t)+'"></i>':'')+(q.luego?'<i class="p3" style="flex-grow:'+(q.luego/t)+'"></i>':'')+'</div>';
  return '<div class="k">'+q.k+'</div><div class="n">'+$m(q.ah)+'</div><div class="k">'+q.s+'</div>'+bar
  +'<div class="ln"><span>'+(q.meses?'Total en la tienda':'Pagas hoy')+(q.ya?'<small><i style="background:var(--y)"></i>Ya con '+$m(q.ya)+' de descuento</small>':'')+'</span><b>'+$m(q.hoy)+'</b></div>'
  +(q.meses?'<div class="ln"><span>'+q.meses+' pagos sin intereses de</span><b>'+$m(M.mensual(q.hoy,q.meses))+'</b></div>':'')
  +(q.luego?'<div class="ln"><span>Te regresan después<small><i style="background:#5FD3AE"></i>En tu estado de cuenta</small></span><b>'+$m(q.luego)+'</b></div>':'')
  +'<div class="ln f"><span>Al final te cuesta</span><b>'+$m(q.final)+'</b></div>';}
 function aviso(t,k,a){return '<div class="av'+(a?' b2':'')+'">'+ic(k)+'<div>'+t+'</div></div>';}
 function barra(a,b,c){Q.innerHTML='<span>'+a+'<b>'+b+'</b></span><em>'+c+'</em>';}
 function lig(){var u=(U.value||'').trim(),d=u?des(u):'',t=tde(host(d));return t?(S.uf&&tde(host(S.uf))===t?S.uf:d):'';}
 function comprar(l){return l?'<a class="cta" href="'+e(sale(l))+'" target="_blank" rel="nofollow sponsored noopener">Comprar en '+e(tn(tde(host(l))))+'</a>':'';}
 function vacio(b,p,x){return '<div class="va"><img src="'+e(C.img)+'" alt="" width="92" height="92"><b>'+b+'</b><p>'+p+'</p>'+(x||'')+'</div>';}
 var PIE='<p class="pie">Es un cálculo para orientarte, no una oferta del banco ni asesoría financiera. Revisa los términos en tu banco o tienda y confirma el descuento en tu carrito antes de pagar. Publicidad: si compras desde nuestros enlaces podemos ganar una comisión, sin costo para ti.</p>';

 function res(){
  clearTimeout(res.t);if(S.tab==='mia'){resMia();}else{resHoy();}
  res.t=setTimeout(function(){g('.sr').textContent=Q.textContent;},900);}
 function resMia(){
  if(!S.precio){O.innerHTML=vacio('Escribe el precio','Y los datos de tu promo. Aquí verás cuánto pagas y cuánto te regresan.');barra('Escribe el precio','$0','Ver');return;}
  var L=S.op.map(function(x,i){return{i:i,x:x,r:M.manual(x,o())};}),mj=L.slice().sort(function(a,b){return b.r.ah-a.r.ah;})[0],a=L[S.oi],r=a.r,x=a.x,h='';
  h='<div class="R">'+heroe({k:(S.op.length>1?'Opción '+(S.oi+1)+': ahorras':'Ahorras'),ah:r.ah,s:r.ah?Math.round(r.ah/S.precio*100)+'% de tu compra':'Todavía no hay descuento',ya:x.tipo==='ya'?r.ah:0,luego:r.luego,hoy:r.hoy,final:r.final,meses:x.msi})+'<button type="button" class="sec" data-com>'+ic('comp')+'Compartir</button></div>';
  if(r.falta){h+=aviso('Te faltan <b>'+$m(r.falta)+'</b> para llegar a la compra mínima. Hasta ahí no hay descuento.','av');}
  else if(r.topado){h+=aviso('Ya llegaste al tope. '+(r.ideal?'Con '+$m(r.ideal)+' de compra ya te dan lo máximo; lo demás va a precio normal.':''),'av');}
  else if(r.ideal){h+=aviso('El ahorro sigue subiendo hasta una compra de <b>'+$m(r.ideal)+'</b>. Después de eso ya no crece.','foco',1);}
  if(S.op.length>1){h+='<div class="k2"><h3>'+(mj.r.ah>0?'Conviene más la opción '+(mj.i+1):'Compara tus opciones')+'</h3>'+L.map(function(y){return '<button type="button" class="l1" data-oi="'+y.i+'" aria-pressed="'+(y.i===S.oi)+'"><span><b>Opción '+(y.i+1)+'</b>Pagas hoy '+$m(y.r.hoy)+(y.r.luego?', te regresan '+$m(y.r.luego):'')+'</span><b>'+$m(y.r.ah)+'</b></button>';}).join('')+'</div>';}
  O.innerHTML=h+PIE;S.txt='Con mi promo ahorro '+$m(r.ah)+': pago hoy '+$m(r.hoy)+(r.luego?', me regresan '+$m(r.luego):'')+' y al final me cuesta '+$m(r.final)+'.';barra('Ahorras',$m(r.ah),'Ver detalle');}
 function resHoy(){
  var u=(U.value||'').trim(),h='',l=lig();
  if(u&&!host(des(u))){O.innerHTML=vacio('Ese enlace no se ve completo','Cópialo otra vez desde la tienda o la app.');barra('Revisa el enlace','—','Ver');return;}
  if(!S.t){O.innerHTML=vacio('¿Dónde vas a comprar?','Pega el enlace del producto o elige la tienda y escribe el precio.');barra('Elige la tienda','y el precio','Ver');return;}
  if(!S.precio){O.innerHTML=vacio('¿Cuánto cuesta?','Escribe el precio que ves en '+e(tn(S.t))+'.')+comprar(l);barra('Escribe el precio','$0','Ver');return;}
  var bs=S.b.length?S.b:Object.keys(C.bancos),F=M.mejores(C.promos,bs,o());
  if(!F.length){var F2=S.b.length?M.mejores(C.promos,Object.keys(C.bancos),o()):[];
   O.innerHTML=vacio('No hay promo para esta compra','No encontramos una vigente'+(S.b.length?' con tus tarjetas':'')+' para '+$m(S.precio)+' en '+e(tn(S.t))+(S.m!==null?(S.m?' a '+S.m+' meses':' de contado'):'')+'.','<button type="button" class="sec" data-tab="mia">Tengo otra promo, hacer la cuenta</button>'+comprar(l))+(F2.length?aviso('Con <b>'+e(C.bancos[F2[0].banco])+'</b> sí hay: '+$m(F2[0].tot)+' de ahorro.','foco',1):'')+pistas(bs,null)+PIE;barra('Sin promo para esta compra',$m(S.precio),'Ver');S.txt='';return;}
  var a=F.filter(function(f){return f.banco===S.sel;})[0]||F[0],bn=C.bancos[a.banco],ps=[a.cup,a.bon].filter(Boolean),p1=ps[0].p,meses=S.m||(a.msi!=='*'&&a.msi.indexOf(0)<0?Math.max.apply(null,a.msi):0);
  h='<div class="R">'+heroe({k:'Con '+e(bn)+' ahorras'+(a.conf?' hasta':''),ah:a.tot,s:Math.round(a.tot/S.precio*100)+'% de tu compra · '+ps.map(function(r){return vence(r.p.d[1]);}).filter(function(x,i,z){return z.indexOf(x)===i;}).join(' y '),ya:M.r2(S.precio-a.hoy),luego:a.bon?a.bon.ah:0,hoy:a.hoy,final:a.final,meses:meses})+comprar(l)+'<button type="button" class="sec" data-com>'+ic('comp')+'Compartir</button></div>';
  ps.forEach(function(r){var p=r.p,id=M.ideal(r);
   var gp=p.g?C.promos.filter(function(x){return x.g===p.g&&x.k===p.k;}).map(function(x){return x.p;}):[],mn=Math.min.apply(null,gp.concat(p.p));if(mn<p.p){h+=aviso('Depende del tipo de tarjeta o del plazo: puede ser '+mn+'% en lugar de '+p.p+'%. Míralo en la letra chica.','av');}
   if(p.nuevo){h+=aviso('Solo para <b>clientes nuevos</b> de '+e(bn)+'.','av');}
   if(p.max&&r.base>p.max){h+=aviso('Las bases hablan de compras de hasta <b>'+$m(p.max)+'</b>. Con este precio, confirma en el carrito que sí entre.','av');}
   if(!p.tope&&p.k!=='fijo'){h+=aviso('Esta promo no publica tope. Confirma el descuento final en tu carrito.','av');}
   if(p.gen){h+=aviso('Es una promo del banco para varias tiendas. Cuenta solo si '+e(tn(S.t))+' participa y te da el plazo directamente.','av');}
   if(r.topado&&!(p.max&&r.base>p.max)){h+=aviso('Ya llegaste al tope de '+$m(p.tope)+'. Con una compra de '+$m(id)+' te dan lo mismo.','av');}
   else if(id&&r.base<id&&!(p.max&&id>p.max+5)){h+=aviso('Puedes ahorrar más: el descuento crece hasta una compra de <b>'+$m(id)+'</b> ('+$m(p.tope)+' de ahorro).','foco',1);}});
  h+='<div class="k2"><h3>Cómo usarla</h3><ol class="ps">'+ps.filter(function(r){return r.p.reg;}).map(function(){return '<li>Actívala antes en la app o página de '+e(bn)+'. Sin eso no cuenta.</li>';}).join('')
   +(a.msi!=='*'?'<li>Paga con tu tarjeta '+e(bn)+': <b>'+e(pz(a.msi))+'</b>.</li>':'<li>Paga con '+e(bn)+'.</li>')
   +ps.filter(function(r){return r.p.cod;}).map(function(r){return '<li>Escribe este cupón antes de pagar:<br><button type="button" class="cd" data-cod="'+e(r.p.cod)+'">'+ic('copia')+'<span>'+e(r.p.cod)+'</span></button></li>';}).join('')
   +'<li>Revisa que el total sea de unos <b>'+$m(a.hoy)+'</b>'+(a.bon?'. La bonificación no se ve ahí: llega después a tu estado de cuenta.':'.')+'</li></ol></div>';
  if(a.msi==='*'||a.msi.filter(Boolean).length>1){var pl=(a.msi==='*'?[3,6,12]:a.msi.filter(Boolean)).slice(0,8);if(a.msi!=='*'){h+='<div class="k2"><h3>Así quedarían tus pagos</h3>'+pl.map(function(m){return '<button type="button" class="l1" data-m="'+m+'"><span><b>'+m+' meses</b></span><b style="color:var(--t)">'+$m(M.mensual(a.hoy,m))+'</b></button>';}).join('')+'</div>';}}
  if(F.length>1){h+='<div class="k2"><h3>Compara con otras tarjetas</h3>'+F.slice(0,8).map(function(f){return '<button type="button" class="l1" data-sel="'+f.banco+'" aria-pressed="'+(f===a)+'"><span><b>'+e(C.bancos[f.banco])+'</b>'+([f.cup,f.bon].some(function(r){return r&&r.p.nuevo;})?'Clientes nuevos · ':'')+e([f.cup,f.bon].filter(Boolean).map(que).join(' + '))+' · '+e(pz(f.msi))+'</span><b>'+$m(f.tot)+'</b></button>';}).join('')+'</div>';}
  h+=pistas(bs,a);
  h+='<div class="k2"><h3>Letra chica</h3>'+ps.map(function(r){return '<p class="ns">'+e(r.p.n)+(r.p.fuente?' <a href="'+e(r.p.fuente)+'" target="_blank" rel="nofollow noopener" data-uo-directo>Ver bases oficiales</a>':'')+'</p>';}).join('')+'</div>'+PIE;
  O.innerHTML=h;S.txt='Con '+bn+' ahorro'+(a.conf?' hasta ':' ')+$m(a.tot)+' en '+tn(S.t)+': pago hoy '+$m(a.hoy)+(a.bon?', me regresan '+$m(a.bon.ah):'')+' y al final me cuesta '+$m(a.final)+(a.cup&&a.cup.p.cod?'. Cupón: '+a.cup.p.cod:'')+'. Promo '+vence(p1.d[1])+'.';
  barra('Con '+e(bn)+' ahorras',$m(a.tot),'Ver cómo');}
 function pistas(bs,a){var L=[],v={};C.promos.forEach(function(p){if(!(p.gen||p.ts.indexOf(S.t)>=0)){return;}p.bs.forEach(function(b){if(bs.indexOf(b)<0||L.length>4){return;}var r=M.evalua(p,o()),B='<b>'+e(C.bancos[b])+':</b> ',t='';
   if(r.est==='plazo'){var x=o();x.msi=null;var r2=M.evalua(p,x);if(r2.est==='ok'&&r2.ah>(a?a.tot:0)){t='si pagas a '+e(pz(p.msi))+' ahorras '+$m(r2.ah)+'.';}}
   else if((r.est==='min'||r.est==='acum')&&M.plazoOk(p,S.m===null?(p.msi==='*'?0:p.msi[0]):S.m)){t='te faltan '+$m(r.falta)+(r.est==='acum'?' en compras acumuladas':'')+' para '+e(que(r))+'.';}
   else if(r.est==='max'){t=(p.nuevo?'clientes nuevos, ':'')+e(que(r))+', pero solo en compras de hasta '+$m(p.max)+'.';}
   else if(r.est==='pronto'){t='desde el '+fecha(p.d[0])+', '+e(que(r))+'.';}
   else if(r.est==='info'&&S.b.length){t=e(p.n);}
   if(t&&!v[b+t]){v[b+t]=1;L.push('<li>'+B+t+'</li>');}});});
  return L.length?'<div class="k2"><h3>También te puede servir</h3><ul style="margin:0;padding-left:18px;font-size:14px;line-height:1.5">'+L.join('')+'</ul></div>':'';}

 function ponP(n){S.precio=n;if(n>mx||n<mx/8&&mx>20000){mx=Math.max(20000,Math.ceil(n*2/1000)*1000);}G.value=Math.round(Math.sqrt(Math.min(1,n/mx))*1000);G.style.setProperty('--p',(G.value/10)+'%');}
 function traer(){
  var u=(U.value||'').trim(),d=u?des(u):'',w=g('.pdw');if(!d||!tde(host(d))){w.innerHTML=u&&host(d)?'<p class="su" style="margin-top:8px">No reconocemos esa tienda. Elígela en la lista y escribe el precio.</p>':'';pedido='';return;}
  if(d===pedido){return;}pedido=d;S.uf='';w.innerHTML='<p class="su" style="margin-top:8px">Buscando el precio…</p>';
  fetch(C.ajax+'?action=uopb_precio&b='+b64(d),{credentials:'same-origin'}).then(function(r){return r.json();}).then(function(x){if(pedido!==d){return;}
   if(!x||!x.ok){w.innerHTML='<p class="su" style="margin-top:8px">No pudimos leer el precio. Escríbelo aquí abajo.</p>';if(P.value===''){P.focus();}return;}
   S.uf=x.url||'';var t=tde(host(S.uf));if(t){S.t=t;}if(!S.precio||S.precio===auto){auto=+x.precio;P.value=miles(auto);ponP(auto);}
   w.innerHTML='<div class="pd">'+(x.imagen?'<img src="'+e(x.imagen)+'" alt="">':'')+'<div><b>'+e(x.titulo||'Producto')+'</b><span class="su">'+$m(x.precio)+' en '+e(tn(S.t))+' hace un momento'+(x.agotado?'. Aparece agotado':'')+'. Si ves otro precio, cámbialo.</span></div></div>';pinta();
  }).catch(function(){if(pedido===d){w.innerHTML='';}});}
 function cierra(){if(!en&&W.open){W.close();}}
 function sube(){O.scrollIntoView({block:'start',behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'auto':'smooth'});}
 function foco(s){var x=g(s);if(x){x.focus({preventScroll:true});}}

 var tm;W.addEventListener('input',function(v){var t=v.target;
  if(t===P){var c=P.value.length-P.selectionStart;P.value=miles(P.value);try{var i=Math.max(0,P.value.length-c);P.setSelectionRange(i,i);}catch(x){}ponP(num(P.value));res();}
  else if(t===G){var n=Math.pow(G.value/1000,2)*mx;n=n<1000?Math.round(n/10)*10:Math.round(n/50)*50;S.precio=n;P.value=n?miles(n):'';G.style.setProperty('--p',(G.value/10)+'%');res();}
  else if(t===U){clearTimeout(tm);var x=tde(host(des(U.value.trim())));if(x&&x!==S.t){S.t=x;pinta();}else{res();}tm=setTimeout(traer,450);}
  else if(t.classList.contains('ex')){t.value=miles(t.value);S.extra=num(t.value);res();}
  else if(t.dataset.f&&t.tagName==='INPUT'){t.value=miles(t.value);var y=S.op[S.oi];y[t.dataset.f]=num(t.value);res();}});
 W.addEventListener('change',function(v){var t=v.target;
  if(t.classList.contains('ot')&&t.value){S.t=t.value;pinta();foco('[data-t="'+S.t+'"]');}
  else if(t.classList.contains('ob')&&t.value){var b=t.value;S.b=S.b.concat(b);guarda(S.b);pinta();foco('[data-b="'+b+'"]');}
  else if(t.classList.contains('di')){S.dia=t.value;pinta();}
  else if(t.dataset.f==='msi'){S.op[S.oi].msi=+t.value;res();}});
 W.addEventListener('click',function(v){if(v.target===W){return cierra();}var t=v.target.closest('button');if(!t){return;}var d=t.dataset;
  if(t.classList.contains('x')){cierra();}
  else if(t===Q){sube();}
  else if(d.tab){S.tab=d.tab;pinta();foco('.tb [data-tab='+d.tab+']');}
  else if(d.t!=null){S.t=S.t===d.t?'':d.t;S.sel=null;pinta();foco('[data-t="'+d.t+'"]');}
  else if(d.b!=null){if(!d.b){S.b=[];}else{var i=S.b.indexOf(d.b);if(i>=0){S.b.splice(i,1);}else{S.b.push(d.b);}}S.sel=null;guarda(S.b);pinta();foco('[data-b="'+d.b+'"]');}
  else if(d.m!=null){S.m=d.m===''?null:+d.m;pinta();foco('.ms [data-m="'+d.m+'"]');}
  else if(d.sel){S.sel=d.sel;res();if(en||innerWidth<=860){sube();}else{O.scrollTop=0;}foco('[data-sel="'+d.sel+'"]');}
  else if(d.oi!=null){S.oi=+d.oi;pinta();foco('.op [data-oi="'+d.oi+'"]');}
  else if('mas' in d){S.op.push({tipo:'luego',modo:'p',val:0,tope:0,min:0,msi:0});S.oi=S.op.length-1;pinta();foco('.op [data-oi="'+S.oi+'"]');}
  else if('qui' in d){S.op.splice(S.oi,1);S.oi=0;pinta();foco('.op [data-oi="0"]');}
  else if(d.tipo||d.modo){var k=d.tipo?'tipo':'modo';S.op[S.oi][k]=d[k];pinta();foco('[data-'+k+'="'+d[k]+'"]');}
  else if(d.cod){copia(d.cod,function(){t.classList.add('ok');t.innerHTML=ic('ok')+'<span>Copiado: '+e(d.cod)+'</span>';});}
  else if('com' in d){var tx=(S.txt||'')+' Haz tu cuenta: '+C.comp;if(navigator.share){navigator.share({text:tx}).catch(function(){});}else{copia(tx,function(){t.innerHTML=ic('ok')+'Copiado, pégalo donde quieras';});}}});
 function copia(x,f){var h=function(){var a=document.createElement('textarea');a.value=x;W.appendChild(a);a.select();try{document.execCommand('copy');f();}catch(y){}a.remove();};if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(x).then(f,h);}else{h();}}

 if(pre){if(pre.url){U.value=pre.url;}if(pre.tienda&&C.tiendas[pre.tienda]){S.t=pre.tienda;}else if(pre.url){S.t=tde(host(des(pre.url)));}if(+pre.precio){auto=+pre.precio;P.value=miles(auto);}}
 ponP(num(P.value));if(!nv){S.tab='mia';}pinta();if(pre&&pre.url&&!pre.quieto){traer();}
 if(!en){if('IntersectionObserver' in window){new IntersectionObserver(function(x){Q.classList.toggle('v',x[0].isIntersecting);},{root:null,rootMargin:'0px 0px -140px 0px'}).observe(O);}
  var ov=document.documentElement.style.overflow;W.addEventListener('close',function(){document.documentElement.style.overflow=ov;var h=R.getRootNode().host;h.remove();if(UOPC_api.f&&UOPC_api.f.focus){UOPC_api.f.focus();}});
  document.documentElement.style.overflow='hidden';W.showModal();foco('#uopc-h');}
}
/* cuadro en la oferta: las mejores tarjetas para ese precio */
function tabla(el){
 var pr=+el.dataset.precio,t=el.dataset.tienda,F=M.mejores(C.promos,Object.keys(C.bancos),{tienda:t,precio:pr,dia:hoy(),msi:null}).filter(function(f){return [f.cup,f.bon].some(function(r){return r&&!r.p.gen;})&&![f.cup,f.bon].some(function(r){return r&&r.p.max&&pr>r.p.max;});});
 if(!F.length){el.remove();return;}var R=raiz(el);
 R.innerHTML='<div class="T"><h3>Con tu tarjeta puede salir en menos</h3><p class="su">Promos bancarias vigentes hoy en '+e(tn(t))+', sobre '+$m(pr)+'</p><div style="margin-top:6px">'+F.slice(0,3).map(function(f){var p=[f.cup,f.bon].filter(Boolean),n=p.some(function(r){return r.p.nuevo;});return '<button type="button" class="l1" data-ab="'+f.banco+'"><span><b>'+e(C.bancos[f.banco])+'</b>'+e(p.map(que).join(' + '))+' · '+e(pz(f.msi))+(n?' · clientes nuevos':'')+' · '+vence(p[0].p.d[1])+'</span><b>'+(f.conf?'<small>hasta</small>':'')+'−'+$m(f.tot)+'<small>queda en '+$m(f.final)+'</small></b></button>';}).join('')+'</div><button type="button" class="cta" data-ab="">Calcular con mi tarjeta</button><p class="pie">Cálculo para orientarte. Revisa los términos en tu banco o tienda.</p></div>';
 R.addEventListener('click',function(v){var b=v.target.closest('[data-ab]');if(b){UOPC_api.f=b;abrir({url:el.dataset.url,precio:pr,tienda:t});}});}
var UOPC_api={f:null};
function abrir(pre){if(document.getElementById('uopc-v')){return;}var h=document.createElement('div');h.id='uopc-v';document.body.appendChild(h);calc(raiz(h),pre||null);}
window.UOPC_abrir=abrir;window.UOPB_modal=abrir;
function ini(){document.querySelectorAll('.uopc-t').forEach(function(x){try{tabla(x);}catch(y){x.remove();}});document.querySelectorAll('.uopc-aqui').forEach(function(x){calc(raiz(x),{tienda:x.dataset.tienda},1);});}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',ini);}else{ini();}
})();
