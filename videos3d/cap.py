# uso: cap.py pagina.html still t1 t2..  |  cap.py pagina.html video ini fin salida.mp4   (cuadros a 30 fps)
import asyncio,sys,base64,time,subprocess,os,functools,threading,http.server
from playwright.async_api import async_playwright
os.chdir('/home/claude/pel')
class Q(http.server.SimpleHTTPRequestHandler):
    def log_message(s,*a):pass
srv=http.server.ThreadingHTTPServer(('127.0.0.1',0),Q);threading.Thread(target=srv.serve_forever,daemon=True).start()
async def main():
    pag,modo=sys.argv[1:3]
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist'])
        pg=await b.new_page(viewport={'width':1080,'height':1920})
        pg.on('pageerror',lambda e:print('ERR',e,flush=True));pg.on('console',lambda m:print('con',m.text[:300],flush=True) if m.type=='error' or 'punt' in m.text else None)
        await pg.goto(f'http://127.0.0.1:{srv.server_address[1]}/{pag}');await pg.wait_for_function('window.listo===true',timeout=90000)
        async def c(t):
            u=await pg.evaluate(f"(cuadro({t}),document.querySelector('canvas').toDataURL('image/jpeg',.93))");return base64.b64decode(u.split(',')[1])
        n=pag.split('.')[0]
        if modo=='still':
            for t in map(float,sys.argv[3:]):
                t0=time.time();open(f'{n}-{t}.jpg','wb').write(await c(t));print(t,round(time.time()-t0,2),flush=True)
        else:
            a,z,s=int(sys.argv[3]),int(sys.argv[4]),sys.argv[5];tmp='tmp-'+s
            ff=subprocess.Popen(['ffmpeg','-y','-loglevel','error','-f','image2pipe','-c:v','mjpeg','-framerate','30','-i','-','-c:v','libx264','-preset','veryfast','-crf','19','-pix_fmt','yuv420p',tmp],stdin=subprocess.PIPE);t0=time.time()
            for i in range(a,z):
                ff.stdin.write(await c(i/30))
                if i%30==0:print(i,round(time.time()-t0),flush=True)
            ff.stdin.close()
            if ff.wait()==0:os.rename(tmp,s);print('LISTO',s,flush=True)
        await b.close()
asyncio.run(main())
