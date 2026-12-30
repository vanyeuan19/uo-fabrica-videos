(function(){var F=__F__,S=__S__,B=__B__,d;try{d=new Intl.DateTimeFormat('en-CA',{timeZone:'America/Mexico_City',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date()).slice(0,10);}catch(e){d=new Date().toISOString().slice(0,10);}
var v0={},n=(F.forEach(function(x){if(x[0]<=d&&x[1]>=d){v0[x[2]]=1;}}),Object.keys(v0).length),c=0;
function abre(pre){if(window.UOPC_abrir){return window.UOPC_abrir(pre);}if(c){return;}c=1;var s=document.createElement('script');s.src=S;s.onload=function(){c=0;window.UOPC_abrir&&window.UOPC_abrir(pre);};s.onerror=function(){c=0;};document.head.appendChild(s);}
window.UOPB_abrir=abre;
addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href$="#promos-bancarias"]');if(!a||e.ctrlKey||e.metaKey||e.shiftKey){return;}e.preventDefault();abre(a.dataset.tienda?{url:a.dataset.url,precio:a.dataset.precio,tienda:a.dataset.tienda}:datos());},true);
function datos(){var t=document.querySelector('.uopc-t');return t?{url:t.dataset.url,precio:t.dataset.precio,tienda:t.dataset.tienda}:null;}
function pon(){if(/^#promos-bancarias/.test(location.hash)){abre(datos());}
if(!B||!n||document.querySelector('.uopb-fab,.uopc-aqui')){return;}var b=document.createElement('button');b.type='button';b.className='uopb-fab uopc-f';b.setAttribute('aria-label','Calcula cuánto ahorras con tu tarjeta. '+n+(n===1?' promo':' promos')+' hoy');b.setAttribute('aria-haspopup','dialog');
b.innerHTML='<i aria-hidden="true"><svg viewBox="0 0 30 30" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3.500" y="7" width="23" height="16.500" rx="3.500"/><path d="M3.500 12.200h23" stroke="#FFC72E" stroke-width="3"/><path d="M12 19.700l5.500-4M12.600 16.300v.01M17 19.300v.01" stroke="#FFC72E"/></svg><em>'+n+'</em></i><span aria-hidden="true">Ahorra con tu tarjeta<small>'+n+(n===1?' promo':' promos')+' de bancos hoy</small></span>';
b.addEventListener('click',function(){b.classList.remove('a');abre(datos());});document.body.appendChild(b);
var v;try{v=sessionStorage.getItem('uopc_v');sessionStorage.setItem('uopc_v','1');}catch(e){v=1;}
if(!v){setTimeout(function(){b.classList.add('a');var q=function(){b.classList.remove('a');removeEventListener('scroll',q);};setTimeout(q,6000);addEventListener('scroll',q,{passive:true});},900);}}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',pon);}else{pon();}})();
