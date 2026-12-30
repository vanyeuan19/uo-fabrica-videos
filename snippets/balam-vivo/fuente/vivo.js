/* Balam vivo · comportamiento dentro de la ventana. Solo se baja al abrirla. */
(function(){
window.BalamVivo=function(cv,img,o){
var dpr=Math.min(window.devicePixelRatio||1,2),W,H,R=null,Z,x=0,f=-1,act="",t0=0,dur=0,hacia=0,pp="",pt=-9,ult=null,vivo=false,raf=0,antes=0,mov=0,parp=2,fila=[],mano=0,dormido=0,pose={},cas=0,B=Math.PI*2;
function hora(){return new Date().getHours()}
function mide(){W=cv.clientWidth;H=cv.clientHeight;cv.width=Math.round(W*dpr);cv.height=Math.round(H*dpr);Z=H/(o.gorro?528:452)}
function lim(){return[62*H/107+4,W-46-46*H/107]}
function casa(){var l=lim();return(l[0]*.35+l[1]*.65)}
function hay(n){return R&&R.lista(n)}
/* cada acto: [segundos, dibujo, función(t,q)] */
var A={
entra:[1.3,"hero",function(t,q){f=-1;x=W+70+(casa()-W-70)*Math.min(1,t/1.25);paso(t,q)}],
camina:[9,"hero",function(t,q){var v=26*H/107,d=hacia-x;if(Math.abs(d)<1.5){dur=0;return}f=d>0?1:-1;x+=f*Math.min(Math.abs(d),v*q.dt);paso(t,q)}],
quieto:[4,"hero",function(t,q){q.h=.05*Math.sin(t*.9);q.c=.42*Math.sin(t*2.1);q.p=[0,0,0,.1*Math.sin(t*1.3)]}],
mira:[3,"front",function(t,q){q.h=.09*Math.sin(t*1.4);q.c=.4*Math.sin(t*2.4)}],
saluda:[2,"guino",function(t,q){q.b=.32+.3*Math.sin(t*10);q.h=.07*Math.sin(t*5);q.c=.5*Math.sin(t*6);q.y-=4*Math.abs(Math.sin(t*5))}],
olfatea:[1.9,"hero",function(t,q){var l=lim();q.hy=26;q.h=.2+.05*Math.sin(t*17);q.c=.5*Math.sin(t*5);x+=f*20*H/107*q.dt;if(x>l[1])f=-1;if(x<l[0])f=1;paso(t,q);if(t%1.9>.5)q.s=[["duda",x-f*8+f*46,H*.24-5*Math.sin(t*3),13,.95]]}],
alegre:[2.2,"guino",function(t,q){var j=Math.abs(Math.sin(t*6.2));q.y-=13*j;q.sy=1+.05*j-.06*(1-j);q.sx=2-q.sy;q.b=.2*Math.sin(t*12);q.c=.6*Math.sin(t*11);q.g=1.25;q.s=luces(t,5)}],
ruge:[2,"guino",function(t,q){var k=Math.min(1,t*4)*Math.min(1,(2-t)*3);q.sx=q.sy=1+.07*k;q.h=-.09*k+.03*k*Math.sin(t*46);q.x+=1.2*k*Math.sin(t*52);q.g=1+.9*k;q.c=.7*Math.sin(t*8);q.s=luces(t,7)}],
rasca:[2.4,"guino",function(t,q){var k=Math.min(1,t*4)*Math.min(1,(2.4-t)*4);q.b=k*(1.02+.13*Math.sin(t*19));q.by=66*k;q.h=-.13*k;q.c=.25*Math.sin(t*2);q.s=[["duda",x+40*H/107,H*.2+2*Math.sin(t*4),13,k]]}],
triste:[4.5,"triste",function(t,q){q.h=.03*Math.sin(t*1.2);q.hy=5;q.l=.18;q.c=.12*Math.sin(t*1.3)}],
bosteza:[2.2,"guino",function(t,q){var k=Math.min(1,t*2.2)*Math.min(1,(2.2-t)*2.6);q.l=Math.min(1,k*1.4);q.h=-.14*k;q.sy=1+.05*k;q.b=.5*k;q.by=18*k;q.c=.2*Math.sin(t*1.5)}],
cafe:[4.4,"guino",function(t,q){var k=t<1?0:t<1.5?(t-1)*2:t<2.7?1:t<3.2?(3.2-t)*2:0;q.taza=1;q.b=.12+.5*k;q.by=26*k;q.bx=22*k;q.h=-.09*k;q.l=k*.95;q.c=.35*Math.sin(t*2);if(k<.3)q.s=[["cafe",x-39*H/107,H*.42-3*Math.sin(t*3),9,.75]]}],
risa:[1.5,"guino",function(t,q){q.l=.55;q.y-=3*Math.abs(Math.sin(t*20));q.h=-.08+.04*Math.sin(t*20);q.sy=1+.025*Math.sin(t*40);q.c=.6*Math.sin(t*12)}],
marometa:[1.15,"hero",function(t,q){var k=Math.min(1,t/.85);q.r=f*B*(k*k*(3-2*k));q.y-=24*Math.sin(Math.PI*k);q.z*=1-.22*Math.sin(Math.PI*k);if(t>.85){var z=(t-.85)/.3;q.sy=1-.12*Math.sin(Math.PI*z);q.sx=2-q.sy}}],
duerme:[1e9,"triste",function(t,q){q.l=Math.min(1,t*1.2);q.h=.07;q.hy=12+4*Math.sin(t*1.5);q.sy=1+.015*Math.sin(t*1.5);q.s=[0,1,2].map(function(i){var k=(t/3+i/3)%1;return["z",x+(26+k*22)*H/107,H*(.42-.36*k),7+6*k,Math.sin(Math.PI*k)*Math.min(1,t)]})}]};
function paso(t,q){var a=.42*Math.sin(t*9.5);q.p=[a,-a,-a*.8,a*.9];q.pa=[8*Math.max(0,Math.cos(t*9.5)),8*Math.max(0,-Math.cos(t*9.5)),8*Math.max(0,-Math.cos(t*9.5)),0];q.y-=1.6*Math.abs(Math.sin(t*9.5));q.h=(q.h||0)+.035*Math.sin(t*9.5);if(q.c==null)q.c=.35*Math.sin(t*4.7)}
function luces(t,n){var s=[];for(var i=0;i<n;i++){var a=i*2.4,k=(t*.9+i*.37)%1;s.push([i%2?"brillo":"nota",x+Math.cos(a)*(28+26*k)*H/107,H*.45+Math.sin(a)*(20+22*k)*H/107,12*Math.sin(Math.PI*k)+1,Math.sin(Math.PI*k)])}return s}
function haz(n,d){var a=A[n];if(!a)return;if(!hay(a[1])){R&&R.trae(a[1]).then(function(){},function(){});if(!hay("hero"))return;if(n!=="quieto")return haz("quieto")}act=n;t0=mov;dur=d||a[0];mano=0}
function sigue(){var l=lim();if(fila.length){var n=fila.shift();return n[0]==="@"?(hacia=n==="@casa"?casa():l[0]+Math.random()*(l[1]-l[0]),haz("camina")):haz(n)}
if(mov-ult>32)return haz("duerme");cas++;var r=Math.random(),h=hora();
if(cas===3&&h>=6&&h<11)return haz("cafe");if((cas===3||cas%9===0)&&(h>=21||h<5))return haz("bosteza");
if(r<.42){hacia=l[0]+Math.random()*(l[1]-l[0]);if(Math.abs(hacia-x)>9)return haz("camina")}haz(r<.72?"quieto":"mira")}
function cuadro(ts){raf=0;if(!vivo)return;raf=requestAnimationFrame(cuadro);var fps=act==="duerme"?14:act==="quieto"||act==="mira"?24:32;if(ts-antes<1000/fps-3)return;var dt=Math.min(.08,(ts-antes)/1000);antes=ts;mov+=dt;
if(mov-t0>=dur)sigue();if(act==="duerme"&&mov-t0>45){para();dormido=1;return}pinta(dt)}
function pinta(dt){var a=A[act];if(!a)return;var t=mov-t0,q={n:a[1],x:x,y:H-2,z:Z,f:f,dt:dt,k:o.gorro||0};if(q.n==="guino"||q.n==="triste")q.f=1;var xa=x;a[2](t,q);if(dur===0)return sigue();q.x+=x-xa;
if(q.c==null)q.c=.35*Math.sin(mov*2.2);if(mov>parp){var b=(mov-parp)/.16;if(b>1)parp=mov+2+Math.random()*3.5;else q.l=Math.max(q.l||0,Math.sin(Math.PI*b))}
var n=q.n;if(n!==pp){pose=pp?{n:pp,f:pose.f}:null;pp=n;pt=mov}var k=(mov-pt)/.16;R.limpia();if(k<1&&pose){var e=1-.1*Math.sin(Math.PI*k);q.sy=(q.sy||1)*e;q.sx=(q.sx||1)*(2-e);q.al=Math.min(1,k*1.6)}
var P=function(q){q.x*=dpr;q.y*=dpr;q.z*=dpr;R.dibuja(q)};if(k<.7&&pose)P({n:pose.n,f:pose.f,x:q.x,y:q.y,z:Z,al:1-k/.7,k:q.k});P(q);pose=k<1&&pose?pose:{n:n,f:q.f};if(k>=1)pose.f=q.f;
(q.s||[]).forEach(function(s){R.pinta(s[0],s[1]*dpr,s[2]*dpr,s[3]*dpr,s[4])})}
function anda(){if(vivo||document.hidden||!R)return;vivo=true;dormido=0;antes=performance.now();raf=requestAnimationFrame(cuadro)}
function para(){vivo=false;if(raf)cancelAnimationFrame(raf);raf=0}
var listo=null,abierto=false,quieto=false;
function carga(){if(listo)return listo;mide();if(!W)return Promise.reject();try{R=BalamMotor(cv,o.base)}catch(z){R=null}if(!R)return listo=Promise.reject();listo=R.trae("hero").then(function(){img.style.visibility="hidden";cv.style.visibility="visible";ult=mov;(window.requestIdleCallback||setTimeout)(function(){["guino","triste","front"].forEach(function(n){R.trae(n).catch(function(){})})})});listo.catch(function(){});return listo}
function despierta(){ult=mov;if(act==="duerme"){fila=[];haz("mira");anda()}else if(dormido)anda()}
/* si todavía viene entrando, termina de entrar y luego lo hace */
function va(n,r){if(act==="entra"&&mov-t0<dur)fila=[n].concat(r);else{fila=r;haz(n)}}
function ev(n,d){if(quieto)return;if(n==="abre"){abierto=true;carga().then(function(){if(!abierto)return;ult=mov;cas=0;x=W+70;fila=d==="logro"?["marometa","alegre"]:["saluda","quieto"];haz("entra");anda();if(!hay("guino"))R.trae("guino")},function(){});return}
if(n==="cierra"){abierto=false;para();return}if(!R||!hay("hero"))return;ult=mov;anda();
if(n==="busca")va("olfatea",["olfatea","olfatea","olfatea","olfatea"]);else if(n==="halla")va(d>=40?"ruge":"alegre",["@casa"]);else if(n==="nada")va("rasca",["triste","@casa"]);else if(n==="logro")va("marometa",["alegre"]);else if(n==="toca"){if(act==="entra"||mov-t0<.5&&act!=="quieto"&&act!=="camina")return;fila=["quieto"];haz(act==="duerme"?"bosteza":["risa","marometa","saluda"][Math.floor(Math.random()*3)])}else if(n==="ver"&&act!=="entra"&&act!=="saluda"){fila=["quieto"];haz(d==="cupones"?"alegre":"mira")}}
document.addEventListener("visibilitychange",function(){if(document.hidden)para();else if(abierto&&!quieto)anda()});
cv.addEventListener("click",function(){ev("toca")});
cv.addEventListener("webglcontextlost",function(e){e.preventDefault();para();R=null;cv.style.visibility="hidden";img.style.visibility=""});
window.addEventListener("resize",function(){if(R&&abierto){mide();x=Math.min(x,lim()[1])}});
return{ev:ev,despierta:despierta,quieto:function(q){quieto=q;if(q){para();cv.style.visibility="hidden";img.style.visibility=""}else if(!q){img.style.visibility=R?"hidden":"";cv.style.visibility=R?"visible":"hidden";ev("abre")}},_:{pon:function(n,t){haz(n);t0=mov-t;pp=A[act][1];pose=null;pt=-9;parp=mov+9;pinta(.03)},x:function(v){x=v},st:function(){return act},R:function(){return R}}}}})();
