import re
s=open('/home/claude/pel/cafe.html').read();L=s.split('\n')
ix=lambda p:next(i for i,l in enumerate(L) if l.startswith(p))
a=ix('import * as THREE');t=ix('const tiE=');p=ix("await document.fonts.load('100px LI')");l_=ix('/* ===== L.');k=ix('/* ===== K.');tx=ix('/* ===== textos');d=ix('/* ===== director')
est=ix('function estrellas');base='\n'.join(L[a:t]+L[est:est+3]);piezas='\n'.join(L[p:l_])
K='\n'.join(L[k+1:tx]);K=K[:K.index('const vK=vapor(KK')]
cie=next(l for l in L if l.startswith('function cielo('))
T='\n'.join(L[tx+1:d]);T=re.sub(r"const FR=\[\[.*?\]\];\n",'',T,flags=re.S)
T=T.replace("const pal=FR.map(([a,b,t])","let pal=[],CH='',COD='';\nconst guion=(FR,ch,cod)=>{CH=ch;COD=cod;pal=FR.map(([a,b,t])").replace("return {a,b,w:w.map((x,i)=>{const d=(b-a)*p[i]/T,q=[x,c,c+d];c+=d;return q})}});","return {a,b,w:w.map((x,i)=>{const d=(b-a)*p[i]/T,q=[x,c,c+d];c+=d;return q})}})};")
T=re.sub(r"function chip\(\)\{.*?\}\nconst P3","""function chip(){o.font='700 27px PO';o.textAlign='left';const w=o.measureText(CH).width+78;o.fillStyle='rgba(8,18,40,.6)';o.beginPath();o.roundRect(50,92,w,54,27);o.fill();o.fillStyle='#19c3c3';o.beginPath();o.arc(80,119,8,0,7);o.fill();o.fillStyle='#fff';o.fillText(CH,102,129);o.fillStyle='rgba(8,18,40,.6)';o.beginPath();o.roundRect(W-246,92,196,54,27);o.fill();o.fillStyle='#fff';o.textAlign='center';o.fillText('Publicidad',W-148,129)}
const P3""",T,flags=re.S)
cierre="""
/* tarjeta final: pregunta + código + aviso de publicidad */
function cierre(t,t0,preg){const k=ss(t0+.15,t0+.55,t);o.save();o.globalAlpha=k;o.translate(0,(1-k)*40);o.fillStyle='rgba(8,18,40,.88)';o.beginPath();o.roundRect(90,1290,900,330,40);o.fill();o.textAlign='center';o.fillStyle='#fff';o.font='700 44px PO';o.fillText(preg,W/2,1362);o.fillStyle='#ffd23f';o.font='82px LI';o.fillText(COD,W/2,1455);o.fillStyle='#fff';o.font='700 34px PO';o.fillText('Busca el código en ultraofertas.mx',W/2,1512);o.font='700 25px PO';o.fillStyle='rgba(255,255,255,.75)';o.fillText('Publicidad · Enlace de afiliado · Escena recreada en 3D',W/2,1575);o.fillStyle='#fff';o.beginPath();o.roundRect(W/2-240,215,480,108,54);o.fill();o.drawImage(logo,W/2-164,228,328,82);o.restore()}
const cam3=(p,m,f=40)=>{cam.fov=f;cam.updateProjectionMatrix();cam.up.set(0,1,0);cam.position.copy(p);cam.lookAt(m)};
/* tomas=[[desde,fn(t)=>dibujo de textos o nada]...]; fin=segundo en que se callan los subtítulos */
function rodar(tomas,fin){window.cuadro=t=>{let i=0;tomas.forEach((q,j)=>{if(t>=q[0])i=j});const f=tomas[i][1](t);comp.render();o.drawImage(r.domElement,0,0);const g=o.createLinearGradient(0,0,0,700);g.addColorStop(0,'rgba(20,10,8,.6)');g.addColorStop(1,'rgba(20,10,8,0)');o.fillStyle=g;o.fillRect(0,0,W,700);f&&f();chip();if(t<fin&&!window.sinSub)sub(t);let b=0;tomas.slice(1).forEach(([c])=>{const d=t-c;if(d>-.1&&d<.16)b=Math.max(b,d<0?1+d/.1:1-d/.16)});if(b>0){o.fillStyle=`rgba(255,240,215,${b*.5})`;o.fillRect(0,0,W,H)}return true};/* imagen para historias: la toma t sin subtítulos y con invitación a ver el reel */
window.poster=t=>{window.sinSub=1;window.cuadro(t);window.sinSub=0;o.save();o.textAlign='center';o.fillStyle='rgba(8,18,40,.86)';o.beginPath();o.roundRect(150,1400,780,170,85);o.fill();o.fillStyle='#ffd23f';o.beginPath();o.moveTo(222,1445);o.lineTo(222,1525);o.lineTo(290,1485);o.fill();o.fillStyle='#fff';o.font='700 46px PO';o.fillText('Mira la historia completa',W/2+40,1472);o.font='700 38px PO';o.fillStyle='#8fe6e6';o.fillText('en el reel de nuestro perfil',W/2+40,1530);o.restore();return true};window.listo=true}
"""
coc="function cocina(){\n"+K+"\n"+cie+"\nconst dia=(d,t)=>{cielo(d,t);r.toneMappingExposure=mix(.55,.86,d);solK.intensity=mix(.25,2.0,d);hemK.intensity=mix(.35,.85,d);colg.intensity=mix(20,8,d)};return {S:KK,caf:cv3,dia}}\n"
ex="export {THREE,RB,W,H,R,cl,ss,mix,V,back,h2,n2,fb,r,o,env,cam,comp,rp,bl,std,glow,add,cv,load,estrellas,LL,halo,soft,esc_,madera,mdC,mdO,vapor,cafetera,taza,persona,cocina,guion,sub,tit,etiq,chip,P3,logo,cierre,cam3,rodar};\n"
open('motor.js','w').write('// Motor de las historias 3D de UltraOfertas (piezas y textos compartidos). Se arma un episodio por archivo: ep<id>.js\n'+base+'\n'+piezas+'\n/* ===== cocina ===== */\n'+coc+T+cierre+ex)
