// Prueba de Humanoit: abre el editor sin pantalla y toma fotos. Los archivos del personaje (Epic) NUNCA se guardan en este repositorio; solo las imágenes.
import {chromium} from 'playwright-core'
import {mkdirSync} from 'node:fs'
const out=process.argv[2];mkdirSync(out,{recursive:true})
const b=await chromium.launch({channel:'chrome',args:['--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist']})
const p=await b.newPage({viewport:{width:1400,height:1000}});p.setDefaultTimeout(420000)
p.on('pageerror',e=>console.log('error',e.message.slice(0,300)));p.on('console',m=>['error','warning'].includes(m.type())&&console.log(m.type(),m.text().slice(0,200)))
const O='http://127.0.0.1:5848'
for(const [n,q] of [['petite','preset=asian&motion=off'],['cara','preset=asian&motion=off&tab=Face&focus=head'],['evan','preset=evan&motion=off'],['anime','preset=anime&motion=off'],['movimiento','preset=asian']]){
  const t=Date.now()
  try{
    await p.goto(O+'/editor?'+q,{waitUntil:'domcontentloaded'})
    await p.waitForFunction(()=>document.documentElement.dataset.ready==='true')
    console.log(n,'listo en',Math.round((Date.now()-t)/1000),'s');await p.waitForTimeout(8000)
    console.log(await p.evaluate(()=>JSON.stringify({h:typeof window.humanoit,c:[...document.querySelectorAll('canvas')].map(c=>[c.id,c.width,c.height])})))
  }catch(e){console.log(n,'FALLO',e.message.slice(0,300))}
  await p.screenshot({path:`${out}/${n}.jpg`,type:'jpeg',quality:88}).catch(e=>console.log(e.message.slice(0,200)))
}
await b.close()
