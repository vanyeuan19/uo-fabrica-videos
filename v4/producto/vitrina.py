"""Estilo «Vitrina»: el producto en movimiento recreado en 3D (30 dic 2026, pedido de Sergio).
Uso: python3 v4/producto/vitrina.py v4/producto/<receta>.json [hoja]   -> salida-3d/<id>.mp4 (hoja: solo imágenes en /tmp/im)
Cuadros 3D: v4/producto/cuadros/fNNNN.png (3d/cuadros.py). Fotos del teléfono: v4/producto/img/<base>-<color>-<frente|lado>.png, recortadas. Precio anterior: solo el de nuestro monitor. Sin voz."""
import sys,os,json,subprocess,wave,math,glob
A=os.path.dirname(os.path.abspath(__file__));RZ=os.path.dirname(os.path.dirname(A));sys.path[:0]=[RZ+'/v4',RZ+'/v4/recortes']
import numpy as np
from recortes import musica,sfx,SR
from playwright.sync_api import sync_playwright
r=json.load(open(sys.argv[1]));n=r['id'];solo=len(sys.argv)>2;F=30;os.makedirs('/tmp/im',exist_ok=True);os.makedirs(RZ+'/salida-3d',exist_ok=True);S=f'{RZ}/salida-3d/{n}'
POS=json.load(open(A+'/3d-pos.json'))   # lo escribe: python3 v4/producto/3d/cuadros.py pos
with sync_playwright() as pw:
    b=pw.chromium.launch(args=['--allow-file-access-from-files']);g=b.new_page(viewport=dict(width=1080,height=1920));g.on('pageerror',lambda e:print('ERROR',e));g.goto('file://'+A+'/escena.html');g.evaluate('([a,b])=>pon(a,b)',[r,POS]);T=g.evaluate('T');D=T['D']
    if solo:
        ts=[float(x) for x in os.environ['TS'].split()] if os.environ.get('TS') else [0,1.6,2.3,2.7,3.6,4.3,4.8,5.3,6.6,7.3,8.4,9.3,10.4,11.2,12.4,13.4,14.3,15.8,16.5,18]
        for i,t in enumerate(ts):g.evaluate(f'cuadro({t}).then(()=>dibuja({t}))');g.screenshot(path=f'/tmp/im/v{i}.jpg',type='jpeg',quality=88)
        m=(len(ts)+1)//2;subprocess.run(['ffmpeg','-v','error','-y']+sum([['-i',f'/tmp/im/v{i}.jpg'] for i in range(len(ts))],[])+['-filter_complex',''.join(f'[{i}]scale=270:480[a{i}];' for i in range(len(ts)))+''.join(f'[a{i}]' for i in range(len(ts)))+f'xstack=inputs={len(ts)}:layout='+'|'.join(f'{(i%m)*276}_{(i//m)*486}' for i in range(len(ts))),f'/tmp/im/hoja-{n}.jpg'],check=True);b.close();sys.exit()
    N=int(D*SR);m=musica(D)[:N]*.5;mz=np.pad(m,(0,N-len(m)))
    def put(x,a,q=1.):i=int(max(0,a)*SR);x=x[:max(0,N-i)];mz[i:i+len(x)]+=x*q
    tt=np.arange(int(.05*SR))/SR;tec=(np.random.default_rng(3).normal(size=len(tt))*np.exp(-tt*140)*.22).astype(np.float32);tp=np.arange(int(.5*SR))/SR;cam=(sum(np.sin(2*np.pi*f*tp)*np.exp(-tp*(7+k*3))/(k+1) for k,f in enumerate((1318,1976,2637)))*np.minimum(1,tp*400)*.3).astype(np.float32)
    for k in range(len(r['busca'])):put(tec,.15+.85*k/len(r['busca']),.8+.3*(k%3))
    for k in range(3):put(sfx('pop'),1.1+k*.09,.35)
    put(sfx('pop'),T['tap'],.9)
    for k in('sale','c1','c2','dat','zoom','pre','fin'):put(sfx('whoosh'),T[k]-.14,.6)
    put(cam,T['pre']+1.85,.9);put(cam,T['fin']+.55,.5)
    w=f'/tmp/im/{n}.wav';o=wave.open(w,'wb');o.setnchannels(1);o.setsampwidth(2);o.setframerate(SR);o.writeframes((np.clip(np.tanh(mz*1.05),-1,1)*32000).astype(np.int16).tobytes());o.close()
    X=subprocess.Popen(['ffmpeg','-y','-v','error','-f','image2pipe','-c:v','mjpeg','-r',str(F),'-i','-','-i',w,'-c:v','libx264','-preset','slow','-crf','17','-maxrate','7M','-bufsize','14M','-pix_fmt','yuv420p','-c:a','aac','-b:a','160k','-shortest','-movflags','+faststart',S+'.tmp.mp4'],stdin=subprocess.PIPE)
    for i in range(int(D*F)):g.evaluate(f'cuadro({i/F}).then(()=>dibuja({i/F}))');X.stdin.write(g.screenshot(type='jpeg',quality=96))
    X.stdin.close();assert X.wait()==0;os.replace(S+'.tmp.mp4',S+'.mp4');b.close()
print(subprocess.run([sys.executable,RZ+'/v4/final.py',S+'.mp4',S+'.mp4','sintarjeta'],capture_output=True,text=True).stdout.strip(),'|',n,round(D,1),'s',round(os.path.getsize(S+'.mp4')/1e6,1),'MB')
