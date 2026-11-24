// Tema AHORRO: el gancho dice cuanto te ahorras y el precio sale como una calculadora.
function temaAplicar(D){
  document.body.style.setProperty('--c1','#22e584');
  const ah=fmt(D.antes-D.precio);
  D.segs.forEach((s,i)=>{
    if(s.tipo=='gancho'){const g=document.getElementById('g'+i);if(g)g.innerHTML='Te ahorras<span class=ah2>'+ah+'</span>';
      const se=document.getElementById('se'+i);if(se)se.innerHTML='<small>Ahorras</small><b>'+ah+'</b>';}
    if(s.tipo=='precio'){const pr=document.querySelector('#e'+i+' .pr');if(!pr)return;
      const calc=document.createElement('div');calc.className='calc';
      const et=document.createElement('div');et.className='et';et.textContent='COSTABA';
      const kids=[...pr.children];calc.appendChild(et);kids.forEach(k=>calc.appendChild(k));pr.appendChild(calc);
      const h=calc.querySelector('.h');if(h)h.textContent='HOY CUESTA';}
  });
}
