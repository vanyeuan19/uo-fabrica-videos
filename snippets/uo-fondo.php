/* UO-FONDO · Fondo dinámico (23 dic 2026, pedido de Sergio): estrellas que brillan o nieve que cae, encima de la página
   sin tapar nada (no recibe clics). Vista previa: ?fondo=estrellas o ?fondo=nieve en la portada y en las ofertas.
   Encendido para todos: opción uofondo_modo = estrellas | nieve (vacía = apagado). Menos partículas en celular,
   se pausa con la pestaña oculta y no corre si el teléfono pide menos animaciones. */
function uofondo_modo() {
    $q = isset($_GET['fondo']) ? sanitize_key(wp_unslash($_GET['fondo'])) : '';
    if (in_array($q, array('estrellas', 'nieve'), true)) { return $q; }
    $o = (string) get_option('uofondo_modo', ''); return in_array($o, array('estrellas', 'nieve'), true) ? $o : '';
}
add_action('wp_footer', function () {
    if (is_admin() || !(is_front_page() || is_singular('post'))) { return; }
    $modo = uofondo_modo(); if ($modo === '') { return; }
    ?>
<canvas id="uofondo" aria-hidden="true" style="position:fixed;inset:0;width:100vw;height:100vh;pointer-events:none;z-index:9990"></canvas>
<script>
(function(){
  var modo=<?php echo wp_json_encode($modo); ?>;
  if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches){return;}
  var cv=document.getElementById('uofondo'),cx=cv.getContext('2d'),W=0,H=0,dpr=Math.min(window.devicePixelRatio||1,1.5),P=[],corre=true,ult=0;
  var movil=Math.min(screen.width,innerWidth)<768, N=modo==='nieve'?(movil?45:110):(movil?40:90);
  var colores=['255,200,61','25,195,195','255,255,255','255,122,26'];
  function tam(){W=innerWidth;H=innerHeight;cv.width=W*dpr;cv.height=H*dpr;cx.setTransform(dpr,0,0,dpr,0,0);}
  function nueva(inicio){
    if(modo==='nieve'){return {x:Math.random()*W,y:inicio?Math.random()*H:-10,r:1.2+Math.random()*3.3,v:18+Math.random()*45,f:Math.random()*6.28,a:.55+Math.random()*.4};}
    return {x:Math.random()*W,y:Math.random()*H,r:1.5+Math.random()*3.5,f:Math.random()*6.28,s:.6+Math.random()*1.6,c:colores[Math.random()*colores.length|0],vy:-(2+Math.random()*6)};
  }
  function chispa(x,y,r,al,c){
    cx.fillStyle='rgba('+c+','+al+')';cx.beginPath();cx.moveTo(x,y-r*2.4);cx.quadraticCurveTo(x,y,x+r*2.4,y);cx.quadraticCurveTo(x,y,x,y+r*2.4);cx.quadraticCurveTo(x,y,x-r*2.4,y);cx.quadraticCurveTo(x,y,x,y-r*2.4);cx.fill();
  }
  function cuadro(t){
    if(!corre){return;}
    var dt=Math.min(.05,(t-(ult||t))/1000);ult=t;cx.clearRect(0,0,W,H);
    for(var i=0;i<P.length;i++){var p=P[i];
      if(modo==='nieve'){
        p.y+=p.v*dt;p.f+=dt*.8;var x=p.x+Math.sin(p.f)*14;
        if(p.y>H+10){P[i]=nueva(false);continue;}
        cx.shadowColor='rgba(40,70,120,.45)';cx.shadowBlur=3;cx.fillStyle='rgba(255,255,255,'+p.a+')';cx.beginPath();cx.arc(x,p.y,p.r,0,6.283);cx.fill();
      } else {
        p.f+=dt*p.s*2;p.y+=p.vy*dt;if(p.y<-10){p.y=H+10;p.x=Math.random()*W;}
        var al=Math.max(0,Math.sin(p.f));al=al*al*.9;
        cx.shadowColor='rgba(16,50,74,.35)';cx.shadowBlur=4;chispa(p.x,p.y,p.r*(.6+al*.5),al,p.c);
      }
    }
    requestAnimationFrame(cuadro);
  }
  tam();for(var i=0;i<N;i++){P.push(nueva(true));}
  addEventListener('resize',tam);
  document.addEventListener('visibilitychange',function(){corre=!document.hidden;ult=0;if(corre){requestAnimationFrame(cuadro);}});
  requestAnimationFrame(cuadro);
})();
</script>
<?php
}, 99);
