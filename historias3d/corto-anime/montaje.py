"""junta cuadros, subtítulos, tarjeta final y sonido. montaje.py <carpeta de cuadros> <salida.mp4>"""
import sys, os, subprocess, numpy as np, cv2; from PIL import Image, ImageDraw, ImageFont; from tiempos import *
W, H = 1080, 1920; F = ImageFont.truetype(AQ+'/../pop.ttf', 62); INK = (14, 8, 40); CO = {'n': (255, 246, 224), 'c': (255, 214, 120), 'l': (150, 246, 232)}
def letra(s, col):
    d = ImageDraw.Draw(Image.new('L', (1, 1))); w = int(d.textlength(s, font=F))+60; im = Image.new('RGBA', (w, 120), INK+(0,)); d = ImageDraw.Draw(im); d.text((30, 14+5), s, font=F, fill=INK, stroke_width=8, stroke_fill=INK); d.text((30, 14), s, font=F, fill=col, stroke_width=7, stroke_fill=INK); d.text((30, 14), s, font=F, fill=col); return np.array(im)
SUB = []
def dur(r): return float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', r], capture_output=True, text=True, check=True).stdout)
for r, a, L, q in VOZ:
    if not L: continue
    d = dur(r); n = sum(map(len, L)); t = a
    for i, l in enumerate(L): k = d*len(l)/n; SUB.append((t-.04, t+k+(.30 if i == len(L)-1 else 0), letra(l, CO[q]))); t += k
_co = [INI[n] for n, _ in PLANOS if n > 1]
SUB = [(a, min([z]+[c for c in _co if a+.2 < c]), im) for a, z, im in SUB]   # ningún subtítulo pasa al plano siguiente
def pega(b, im, cy, k, a):
    if abs(k-1) > .003: im = cv2.resize(im, None, fx=k, fy=k, interpolation=cv2.INTER_AREA)
    h, w = im.shape[:2]; x, y = (W-w)//2, int(cy-h/2); x0 = max(0, x); s = im[:, x0-x:x0-x+min(w, W)]; r = b[y:y+h, x0:x0+s.shape[1]]; m = s[..., 3:]*(a/255.); r[:] = (r*(1-m)+s[..., :3]*m+.5).astype(np.uint8)
if __name__ == '__main__':
    d, out = sys.argv[1:3]; wav, T = '/tmp/corto.wav', '/tmp/corto-crudo.mp4'; subprocess.run([sys.executable, AQ+'/sonido.py', wav], check=True); tj = cv2.cvtColor(cv2.resize(cv2.imread(AQ+'/../../v4/cierre/tarjeta1.png'), (W, H)), cv2.COLOR_BGR2RGB); N = round(TOTAL*FPS)
    p = subprocess.Popen(['ffmpeg', '-y', '-v', 'error', '-f', 'rawvideo', '-pix_fmt', 'rgb24', '-s', f'{W}x{H}', '-r', str(FPS), '-i', '-', '-i', wav, '-c:v', 'libx264', '-crf', '15', '-preset', 'medium', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '256k', '-shortest', T], stdin=subprocess.PIPE); u = None
    for i in range(N):
        t = i/FPS
        if i < len(CUADROS): n, k = CUADROS[i]; f = cv2.imread(f'{d}/{n:02d}_{k:04d}.jpg'); assert f is not None, (n, k); f = cv2.cvtColor(f if f.shape[1] == W else cv2.resize(f, (W, H)), cv2.COLOR_BGR2RGB).copy(); u = f.copy()
        else: a = min(1, (t-FIN)/.35); f = cv2.addWeighted(tj, a, u, 1-a, 0)
        for a, z, im in SUB:
            if a <= t < z and i < len(CUADROS): pega(f, im, 1478, .9+.1*min(1, (t-a)/.12), min(1, (t-a)/.10+.25))
        p.stdin.write(f.tobytes())
    p.stdin.close(); assert p.wait() == 0; z = '/tmp/corto-vol.mp4'; print(subprocess.run([sys.executable, AQ+'/../../v4/final.py', T, z, 'sintarjeta'], capture_output=True, text=True).stdout); src = z if os.path.exists(z) else T; br = int(18.4*8192/TOTAL-150)
    for q in (1, 2): subprocess.run(['ffmpeg', '-y', '-v', 'error', '-i', src, '-c:v', 'libx264', '-preset', 'slow', '-b:v', f'{br}k', '-maxrate', f'{br*2}k', '-bufsize', f'{br*3}k', '-pass', str(q), '-passlogfile', '/tmp/cortop', '-pix_fmt', 'yuv420p', *(['-an', '-f', 'null', '-'] if q == 1 else ['-c:a', 'copy', '-movflags', '+faststart', out])], check=True)
    print(os.path.getsize(out)/1e6, 'MB')
