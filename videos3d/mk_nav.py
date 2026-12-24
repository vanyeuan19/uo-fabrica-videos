s=open('lana.html').read()
a=s.index("// ---------- 1. estrella acolchada");b=s.index("// ---------- mallas")
esc=r'''
const ES=V(0,5.72,0),reyes=[],ojos=new THREE.InstancedMesh(new THREE.SphereGeometry(.05,14,10),new THREE.MeshPhysicalMaterial({color:0x0a0a12,roughness:.12,clearcoat:1}),5);S.add(ojos);const s2=.072;
const oEs=obj(0,1,null),oNu=obj(0,1,null),oCo=obj(0,1,null),oDu=obj(0,1,null),oAr=obj(0,1,null),oTx=obj(0,1,null),oMu=obj(0,1,null);
// estrella
{const Rr=a=>{const q=((a+Math.PI/2)%(2*Math.PI/5)+2*Math.PI/5)%(2*Math.PI/5)/(2*Math.PI/5),k=Math.abs(q-.5)*2;const o=.62,i=.3,A=Math.PI/5;const th=(1-k)*A;return o*i*Math.sin(A)/(i*Math.sin(A-th)+o*Math.sin(th))};
 const s=.056,F=Math.round(.62/(s*.8));[1,-1].forEach(L=>{for(let f=0;f<F;f++){const q=(f+.5)/F;const n=Math.max(5,Math.round(6.283*.65*q/(s*.95)));for(let j=0;j<n;j++){const a=j/n*6.283,rr=Rr(-a)*q,h=.17*Math.sqrt(Math.max(0,1-q*q));const g=.3*q/Math.sqrt(Math.max(.05,1-q*q));pon(oEs,V(ES.x+Math.cos(a)*rr,ES.y+Math.sin(a)*rr,ES.z+h*L),V(Math.cos(a)*g,Math.sin(a)*g,L),V(Math.cos(a),Math.sin(a),-g*L),s,C(['#ffc93c','#ffd75e','#f5b021'][(f>>1)%3]),.5)}}})}
// nieve de estambre
const suelo=(x,z)=>.12+(.22+.2*Math.sin(x*.8+z*.4+2.4)+.1*Math.sin(x*1.9-z))*ss(-3.0,-1.7,z)*ss(3.4,2.4,z);
{const s=.12,X0=-3.7,X1=3.7,nx=Math.round((X1-X0)/(s*.9)),nz=Math.round(5.8/(s*.98));for(let i=0;i<nx;i++)for(let j=0;j<nz;j++){const x=X0+i*s*.9,z=-2.6+j*s*.98;if(Math.abs(z-.2)>2.55+.2*Math.sin(x*3)&&R()<.6)continue;const e=.05,y=suelo(x,z),gx=(suelo(x+e,z)-suelo(x-e,z))/(2*e),gz=(suelo(x,z+e)-suelo(x,z-e))/(2*e);pon(oDu,V(x,y+.02,z),V(-gx,1,-gz),V(1,gx,0),s*1.04,C(['#ffffff','#eef4ff','#dfe9f8'][(j>>1)%3]),.5)}}
// árbol: cinco faldones tejidos con orilla de nieve
const TI=[[.55,1.62,1.35],[1.42,1.38,1.25],[2.25,1.13,1.15],[3.03,.87,1.05],[3.75,.6,1.35]],B0=.2;
teje(oAr,tubo(.24,.2,.7),TR(0,B0-.1,0),s2,()=>'#7a4a28',0,1);
TI.forEach(([y,ra,h],k)=>teje(oAr,v=>v<.06?[ra*(.9+v/.06*.1),-.03-.05*Math.sin(v/.06*3.14)]:[ra*Math.pow(1-(v-.06)/.94,1.08)*(k<4?.86:1)+(k<4?ra*.14*(1-(v-.06)/.94):0)+.02,h*(v-.06)/.94],TR(0,B0+y,0),s2,(v,a,f,j)=>v<.1+.045*Math.sin(a*9+k)?'#fbfdff':['#1f7a45','#23894e','#1a6b3c','#2a9657'][(f>>1)%4],0,1));
// esferas y luces de estambre
const cols=['#e02c44','#ffc93c','#f4efe6','#27b3b3','#ff7f50','#c04fd0'];let c0=0;TI.forEach(([y,ra,h],k)=>{const n=[9,8,7,6,4][k];for(let i=0;i<n;i++){const a=i/n*6.283+k*.45+.2,u=.27+.1*(i%2),rr=ra*(1-u)+.09;teje(oAr,esf(.135-.008*k,.135-.008*k),TR(Math.cos(a)*rr,B0+y+h*u-.02,Math.sin(a)*rr),.05,(q=>(v,an,f,j)=>f%5===2?'#fff6dc':q)(cols[c0++%6]),0,1)}});
// muñeco de nieve
const mx=-1.72,mz=1.35,my=suelo(mx,mz);[[.42,.4],[.3,.98],[.22,1.42]].forEach(([q,y])=>teje(oMu,esf(q,q*.95),TR(mx,my+y-.05,mz),s2,()=>'#fbfcff',0,1));
teje(oMu,tubo(.235,.235,.13),TR(mx,my+1.14,mz),s2,(v,a,f,j)=>j%4<2?'#1f8f57':'#ffc93c',0,1);teje(oMu,tubo(.07,.06,.38),TR(mx+.16,my+.82,mz+.27,-.12,0,-.1),.06,(v,a,f)=>f%4<2?'#1f8f57':'#ffc93c',0,1);
teje(oMu,cono(.045,.008,.2),TR(mx+.03,my+1.38,mz+.2,Math.PI/2,0,0),.04,()=>'#ff8a2b',0,1);
teje(oMu,cono(.25,.05,.42),TR(mx,my+1.52,mz,-.12,0,-.2),s2,(v)=>v<.22?'#fff':'#d3223b',0,1);teje(oMu,esf(.085,.085),TR(mx+.1,my+1.97,mz-.05),.05,()=>'#fff',0,1);
{const m=new THREE.Matrix4();[[-.075,1.43,.195],[.085,1.43,.195],[0,1.05,.3],[0,.88,.315],[0,.5,.41]].forEach((p,i)=>{m.makeTranslation(mx+p[0],my+p[1],mz+p[2]);if(i<2)m.multiply(new THREE.Matrix4().makeScale(.62,.75,.5));else m.multiply(new THREE.Matrix4().makeScale(.8,.8,.5));ojos.setMatrixAt(i,m)})}
// regalos
const caja=(x,z,w,h,c1,c2,ry)=>{const ob=obj(0,1,'fijo');objs[ob].M=TR(x,suelo(x,z),z,0,ry,0);const s=s2,n=Math.round(w/s),m=Math.round(h/s);for(let f=0;f<m;f++)for(let l=0;l<4;l++)for(let j=0;j<n;j++){const u=(j+.5)/n*w-w/2,a=l*1.5708;pon(ob,V(u,(f+.5)/m*h,w/2).applyAxisAngle(V(0,1,0),a),V(Math.sin(a),0,Math.cos(a)),V(0,1,0),s*1.08,C(Math.abs(u)<w*.13?c2:c1),.5)}
 for(let i=0;i<n;i++)for(let j=0;j<n;j++){const u=(i+.5)/n*w-w/2,v=(j+.5)/n*w-w/2;pon(ob,V(u,h,v),V(0,1,0),V(0,0,-1),s*1.08,C(Math.abs(u)<w*.13||Math.abs(v)<w*.13?c2:c1),.5)}
 [-1,1].forEach(q=>{for(let i=0;i<16;i++){const a=i/16*6.283;pon(ob,V(q*(.13-.13*Math.cos(a)),h+.09+.085*Math.sin(a),0),V(0,.2,1),V(q*Math.sin(a),Math.cos(a),0),s*.95,C(c2),.5)}})};
caja(1.55,1.35,.72,.62,'#27a5b8','#fff1d6',-.35);caja(.72,1.95,.5,.4,'#ffc93c','#d3223b',.3);caja(1.95,2.05,.44,.38,'#8a4fd0','#ffc93c',.15);caja(-.62,2.05,.46,.36,'#2f9e63','#ffc93c',-.2);
// copos (nudos)
for(let i=0;i<120;i++){const x=R(-4,4),y=R(1.5,11);if(Math.abs(x)<2.75&&y>6.95&&y<9.9)continue;for(let k=0;k<3;k++)pon(oNu,V(x,y,-2.86),V(0,0,1),V(Math.cos(k*1.047),Math.sin(k*1.047),0),R(.05,.095),C('#fff6ee'),.5)}
// letrero
{const c=document.createElement('canvas');c.width=1200;c.height=620;const x=c.getContext('2d',{willReadFrequently:true});x.textAlign='center';x.fillStyle='#fff';x.font='285px LI';x.fillText('¡Feliz',600,255);x.fillText('Navidad!',600,540);const D=x.getImageData(0,0,1200,620).data,s=.056,w=5.5,e=w/1200;const nx=Math.round(w/(s*.62)),ny=Math.round(620*e/(s*.62));for(let i=0;i<nx;i++)for(let j=0;j<ny;j++){const X=i*s*.62,Y=j*s*.62,px=Math.round(X/e),py=Math.round(Y/e);if(px>1199||py>619||D[(py*1200+px)*4+3]<128)continue;pon(oTx,V(X-w/2,10.1-Y,-2.82),V(0,0,1),V(.8,.6,0),s,C(py>318?'#ffd04a':'#fff6e4'),.5,1.15)}}
'''
s=s[:a]+esc+s[b:]
s=s.replace("color:0x1d2c63","color:0x9c1428").replace("else q.m.identity()}","else if(q.anim==='fijo')q.m.copy(q.M);else q.m.identity()}")
import re
k=s.index("const KC=[");e=s.index("\n",k);s=s[:k]+"const KC=[[0,0,5.0,20.6,0,4.75,0],[20,0,5.0,20.6,0,4.75,0]];"+s[e:]
i=s.index(" // ojos\n");j=s.index(" // aguja\n");s=s[:i]+s[j:]
s=s.replace("et.position.set(-.1,.3,3.3)","et.position.set(0,.5,3.5)").replace("const ff=ss(18.4,19,t);","""o.save();o.textAlign='center';o.restore();const ff=0;""")
open('navlana.html','w').write(s)
