"""Ultimo paso de cada reel (24 dic 2026, pedido de Sergio): 1) volumen para bocina de telefono; 2) tarjeta de 3.2 s que invita a los canales.
final.py entrada.mp4 [salida.mp4]. Si algo falla deja el video como estaba y sale con 0: nunca frena la publicacion."""
import sys, os, re, json, subprocess, zlib
AQ = os.path.dirname(os.path.abspath(__file__)); a = sys.argv[1]; b = sys.argv[2] if len(sys.argv) > 2 else a; t = a + '.final.mp4'
def ff(*x): return subprocess.run(['ffmpeg', '-nostdin', '-hide_banner', '-y', *x], capture_output=True, text=True)
def medir(f, pre=''):
    e = ff('-i', f, '-af', pre + 'loudnorm=I=-12:TP=-1.5:LRA=8:print_format=json', '-f', 'null', '-').stderr; return json.loads(e[e.rindex('{'):e.rindex('}')+1])
try:
    p = json.loads(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'stream=codec_type,width,height,avg_frame_rate:format=duration', '-of', 'json', a], capture_output=True, text=True, check=True).stdout)
    v = [s for s in p['streams'] if s['codec_type'] == 'video'][0]; d = float(p['format']['duration']); W, H = v['width'], v['height']; n, m = map(int, v['avg_frame_rate'].split('/')); fps = n/m; assert [s for s in p['streams'] if s['codec_type'] == 'audio'], 'sin audio'
    pre = 'highpass=f=75,equalizer=f=2600:t=q:w=1.1:g=3,acompressor=threshold=-20dB:ratio=3:attack=6:release=140:makeup=2,'
    q = medir(a, pre); nor = pre + f"loudnorm=I=-12:TP=-1.5:LRA=8:measured_I={q['input_i']}:measured_TP={q['input_tp']}:measured_LRA={q['input_lra']}:measured_thresh={q['input_thresh']}:offset={q['target_offset']},alimiter=limit=0.82:level=0,aresample=44100"
    k = zlib.crc32(os.path.basename(a).encode()) % 3 + 1; C = 3.2 if d < (85 if 'top4' in a or '3d' in os.path.abspath(a) else 66) and "sintarjeta" not in sys.argv else 0; fmt = 'aformat=sample_fmts=fltp:sample_rates=44100:channel_layouts=stereo'
    vc = lambda crf: ['-c:v', 'libx264', '-preset', 'veryfast', '-crf', crf, '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '160k', '-ar', '44100', '-movflags', '+faststart']
    if C:
      for crf in ('20', '23', '26'):   # Telegram y la cola aceptan menos de 20 MB
        r = ff('-i', a, '-loop', '1', '-framerate', f'{fps:g}', '-t', str(C), '-i', f'{AQ}/cierre/tarjeta{k}.png', '-i', f'{AQ}/cierre/campanita.wav', '-filter_complex',
            f"[0:v]setsar=1,format=yuv420p[v0];[1:v]scale={W}:{H},setsar=1,fps={fps:g},format=yuv420p,fade=t=in:d=0.25[v1];[0:a]{nor},{fmt},apad=whole_dur={d}[a0];[2:a]{fmt},apad,atrim=0:{C}[a1];[v0][a0][v1][a1]concat=n=2:v=1:a=1[v][a]", '-map', '[v]', '-map', '[a]', *vc(crf), t)
        if r.returncode or os.path.getsize(t) < 18.5e6: break
    else: r = ff('-i', a, '-map', '0:v', '-map', '0:a', '-c:v', 'copy', '-af', nor, '-c:a', 'aac', '-b:a', '160k', '-movflags', '+faststart', t)
    assert r.returncode == 0, r.stderr[-600:]
    d2 = float(subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', t], capture_output=True, text=True, check=True).stdout); assert abs(d2-d-C) < .6 and os.path.getsize(t) > 200000, (d, d2)
    os.replace(t, b); z = medir(b); print(f"final: {q['input_i']} -> {z['input_i']} LUFS, pico {z['input_tp']}, {d:.1f} -> {d2:.1f} s, tarjeta {k if C else 'no'}")
except Exception as e:
    print('final: se deja como estaba:', str(e)[:700]); os.path.exists(t) and os.remove(t)
