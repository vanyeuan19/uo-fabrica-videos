/* UO-FONDO · Fondo dinámico (23 dic 2026, pedido de Sergio): estrellas que brillan o nieve que cae, encima de la página
   sin tapar nada (no recibe clics). Vista previa: ?fondo=estrellas o ?fondo=nieve en la portada y en las ofertas.
   Encendido para todos: opción uofondo_modo = estrellas | nieve (vacía = apagado). Menos partículas en celular,
   se pausa con la pestaña oculta y no corre si el teléfono pide menos animaciones. */
function uofondo_modo() {
    $q = isset($_GET['fondo']) ? sanitize_key(wp_unslash($_GET['fondo'])) : '';
    if (in_array($q, array('estrellas', 'nieve', 'chispas'), true)) { return $q; }
    $o = (string) get_option('uofondo_modo', ''); return in_array($o, array('estrellas', 'nieve', 'chispas'), true) ? $o : '';
}
add_action('wp_footer', function () {
    if (is_admin() || !(is_front_page() || is_singular('post'))) { return; }
    $modo = uofondo_modo(); if ($modo === '') { return; }
    ?>
<canvas id="uofondo" aria-hidden="true" style="position:fixed;inset:0;width:100vw;height:100vh;pointer-events:none;z-index:9990"></canvas>
<script>
/* v2 (24 dic, Sergio: «dinámico = que los usuarios puedan interactuar»). El canvas no recibe clics: escucha el puntero de la
   ventana sin bloquear nada. nieve: el dedo/ratón sopla los copos y al tocar sale un puñado; estrellas: se unen con líneas
   a tu dedo/ratón y al tocar sale una estrella fugaz; chispas: al tocar estalla confeti con los colores de UO y el ratón deja estela. */
(function(){
  var modo=<?php echo wp_json_encode($modo); ?>;
  if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches){return;}
  var cv=document.getElementById('uofondo'),cx=cv.getContext('2d'),W=0,H=0,dpr=Math.min(window.devicePixelRatio||1,1.5),P=[],X=[],corre=true,ult=0;
  var movil=Math.min(screen.width,innerWidth)<768,ptr={x:-999,y:-999,t:0};
  var col=['255,200,61','25,195,195','255,122,26','255,255,255','226,59,59'];
  function tam(){W=innerWidth;H=innerHeight;cv.width=W*dpr;cv.height=H*dpr;cx.setTransform(dpr,0,0,dpr,0,0);}
  function rnd(a,b){return a+Math.random()*(b-a);}
  function base(ini){
    if(modo==='nieve'){return {x:rnd(0,W),y:ini?rnd(0,H):-10,r:rnd(1.3,4.2),vx:0,vy:rnd(20,55),f:rnd(0,6.3)};}
    if(modo==='estrellas'){return {x:rnd(0,W),y:rnd(0,H),r:rnd(1,2.6),vx:rnd(-8,8),vy:rnd(-8,8),f:rnd(0,6.3)};}
    return null;
  }
  var N=modo==='nieve'?(movil?60:140):(modo==='estrellas'?(movil?45:100):0);
  function estalla(x,y){
    if(modo==='chispas'){for(var i=0;i<(movil?26:40);i++){var a=rnd(0,6.3),v=rnd(120,420);X.push({x:x,y:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v-120,g:520,vida:rnd(.9,1.6),t:0,c:col[i%col.length],r:rnd(3,6),giro:rnd(0,6.3),tipo:i%3});}}
    else if(modo==='nieve'){for(var i=0;i<18;i++){var a=rnd(0,6.3),v=rnd(60,220);X.push({x:x,y:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v-60,g:180,vida:rnd(.8,1.4),t:0,c:'255,255,255',r:rnd(2,4.5),tipo:9});}}
    else {X.push({x:x,y:y,vx:rnd(320,480)*(Math.random()<.5?-1:1),vy:rnd(120,220),g:0,vida:1.1,t:0,c:'255,214,82',r:3,tipo:8});
      for(var i=0;i<10;i++){var a=rnd(0,6.3),v=rnd(40,140);X.push({x:x,y:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v,g:0,vida:rnd(.5,.9),t:0,c:col[i%2],r:rnd(1.5,3),tipo:7});}}
  }
  function chispa(x,y,r,c,al){cx.fillStyle='rgba('+c+','+al+')';cx.beginPath();cx.moveTo(x,y-r*2.4);cx.quadraticCurveTo(x,y,x+r*2.4,y);cx.quadraticCurveTo(x,y,x,y+r*2.4);cx.quadraticCurveTo(x,y,x-r*2.4,y);cx.closePath();cx.fill();}
  function cuadro(t){
    if(!corre){return;}
    var dt=Math.min(.05,(t-(ult||t))/1000);ult=t;cx.clearRect(0,0,W,H);
    var activo=(performance.now()-ptr.t)<2500;
    for(var i=0;i<P.length;i++){var p=P[i],dx=p.x-ptr.x,dy=p.y-ptr.y,d2=dx*dx+dy*dy;
      if(modo==='nieve'){
        if(activo&&d2<16900){var d=Math.sqrt(d2)||1,k=(130-d)/130*900*dt;p.vx+=dx/d*k*6;p.vy+=dy/d*k*3;}
        p.vx*=.94;p.f+=dt;p.x+=(p.vx+Math.sin(p.f)*14)*dt;p.y+=(p.vy+Math.max(-40,Math.min(0,0)))*dt;p.vy+=(40-p.vy)*.02;
        if(p.y>H+10||p.x<-30||p.x>W+30){P[i]=base(false);continue;}
        cx.shadowColor='rgba(40,70,120,.45)';cx.shadowBlur=3;cx.fillStyle='rgba(255,255,255,.9)';cx.beginPath();cx.arc(p.x,p.y,p.r,0,6.283);cx.fill();
      } else {
        p.x+=p.vx*dt;p.y+=p.vy*dt;if(p.x<0||p.x>W){p.vx*=-1;}if(p.y<0||p.y>H){p.vy*=-1;}p.f+=dt*2;
        cx.shadowBlur=0;
        if(activo&&d2<32400){var al=(1-Math.sqrt(d2)/180)*.8;cx.strokeStyle='rgba(25,195,195,'+al+')';cx.lineWidth=1.2;cx.beginPath();cx.moveTo(p.x,p.y);cx.lineTo(ptr.x,ptr.y);cx.stroke();
          var d=Math.sqrt(d2)||1;p.x-=dx/d*20*dt;p.y-=dy/d*20*dt;}
        var tw=.5+.5*Math.sin(p.f);cx.shadowColor='rgba(16,50,74,.4)';cx.shadowBlur=4;chispa(p.x,p.y,p.r*(.7+tw*.5),i%3?'255,200,61':'25,195,195',.55+tw*.45);
      }
    }
    if(modo==='estrellas'&&activo){cx.shadowBlur=0;cx.fillStyle='rgba(255,214,82,.9)';cx.beginPath();cx.arc(ptr.x,ptr.y,3,0,6.283);cx.fill();}
    for(var j=X.length-1;j>=0;j--){var q=X[j];q.t+=dt;if(q.t>q.vida){X.splice(j,1);continue;}
      q.vy+=q.g*dt;q.vx*=.985;q.x+=q.vx*dt;q.y+=q.vy*dt;var a=1-q.t/q.vida;cx.shadowColor='rgba(16,50,74,.35)';cx.shadowBlur=3;
      if(q.tipo===8){cx.strokeStyle='rgba(255,214,82,'+a+')';cx.lineWidth=3;cx.beginPath();cx.moveTo(q.x,q.y);cx.lineTo(q.x-q.vx*.12,q.y-q.vy*.12);cx.stroke();chispa(q.x,q.y,3,q.c,a);}
      else if(q.tipo===9||q.tipo===7){cx.fillStyle='rgba('+q.c+','+a+')';cx.beginPath();cx.arc(q.x,q.y,q.r,0,6.283);cx.fill();}
      else if(q.tipo===0){chispa(q.x,q.y,q.r*.8,q.c,a);}
      else{q.giro+=dt*8;cx.save();cx.translate(q.x,q.y);cx.rotate(q.giro);cx.fillStyle='rgba('+q.c+','+a+')';cx.fillRect(-q.r,-q.r*.5,q.r*2,q.r);cx.restore();}
    }
    requestAnimationFrame(cuadro);
  }
  tam();for(var i=0;i<N;i++){P.push(base(true));}
  addEventListener('resize',tam);
  var ultEst=0;
  addEventListener('pointermove',function(e){ptr.x=e.clientX;ptr.y=e.clientY;ptr.t=performance.now();
    if(modo==='chispas'&&e.pointerType==='mouse'&&performance.now()-ultEst>40){ultEst=performance.now();X.push({x:e.clientX,y:e.clientY,vx:rnd(-30,30),vy:rnd(-20,40),g:60,vida:.7,t:0,c:col[(Math.random()*col.length)|0],r:rnd(2,4),tipo:0});}},{passive:true});
  addEventListener('pointerdown',function(e){ptr.x=e.clientX;ptr.y=e.clientY;ptr.t=performance.now();estalla(e.clientX,e.clientY);},{passive:true});
  document.addEventListener('visibilitychange',function(){corre=!document.hidden;ult=0;if(corre){requestAnimationFrame(cuadro);}});
  requestAnimationFrame(cuadro);
})();
</script>
<?php
}, 99);
