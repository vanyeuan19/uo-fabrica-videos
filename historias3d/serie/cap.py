# uso: cap.py <id> still t1 t2..   |   cap.py <id> video cuadro_ini cuadro_fin salida.mp4   (30 fps)
import asyncio,sys,base64,time,subprocess,os,threading,http.server
from playwright.async_api import async_playwright
os.chdir(os.path.join(os.path.dirname(os.path.abspath(__file__)),'..'))
class Q(http.server.SimpleHTTPRequestHandler):
    def log_message(s,*a):pass
srv=http.server.ThreadingHTTPServer(('127.0.0.1',0),Q);threading.Thread(target=srv.serve_forever,daemon=True).start()
async def main():
    e,modo=sys.argv[1:3];err=[]
    async with async_playwright() as p:
        b=await p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--no-sandbox','--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist'])
        pg=await b.new_page(viewport={'width':1080,'height':1920})
        pg.on('pageerror',lambda x:(err.append(1),print('ERR',x,flush=True)));pg.on('console',lambda m:print('con',m.text[:300],flush=True) if m.type=='error' else None)
        await pg.goto(f'http://127.0.0.1:{srv.server_address[1]}/ep.html?e={e}');await pg.wait_for_function('window.listo===true',timeout=120000)
        async def c(t):
            u=await pg.evaluate(f"(cuadro({t}),document.querySelector('canvas').toDataURL('image/jpeg',.92))");return base64.b64decode(u.split(',')[1])
        if modo=='poster':
            await pg.evaluate(f'poster({float(sys.argv[3])})');u=await pg.evaluate("document.querySelector('canvas').toDataURL('image/jpeg',.9)");open(sys.argv[4],'wb').write(base64.b64decode(u.split(',')[1]))
        elif modo=='still':
            os.makedirs('fotos',exist_ok=True)
            for t in map(float,sys.argv[3:]):
                t0=time.time();open(f'fotos/{e}-{t}.jpg','wb').write(await c(t));print(t,round(time.time()-t0,2),flush=True)
        else:
            a,z,s=int(sys.argv[3]),int(sys.argv[4]),sys.argv[5];tmp='tmp-'+os.path.basename(s)
            ff=subprocess.Popen(['ffmpeg','-y','-loglevel','error','-f','image2pipe','-c:v','mjpeg','-framerate','24','-i','-','-c:v','libx264','-preset','veryfast','-crf','17','-pix_fmt','yuv420p',tmp],stdin=subprocess.PIPE);t0=time.time()
            for i in range(a,z):
                ff.stdin.write(await c(i/24))
                if i%48==0:print(i,round(time.time()-t0),flush=True)
            ff.stdin.close()
            if ff.wait()==0 and not err:os.rename(tmp,s);print('LISTO',s,flush=True)
            else:sys.exit(1)
        await b.close()
asyncio.run(main())
