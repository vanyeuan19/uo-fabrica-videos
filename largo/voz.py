# Genera la voz de cada escena con edge-tts (Microsoft, es-MX) y mide su duracion.
import json, sys, subprocess, asyncio, edge_tts
D = sys.argv[1]; VOZ = sys.argv[2] if len(sys.argv) > 2 else 'es-MX-JorgeNeural'
GAP = 0.35
g = json.load(open(D + '/guion.json'))
async def una(sid, txt):
    mp3 = f'{D}/assets/v_{sid}.mp3'
    await edge_tts.Communicate(txt, VOZ, rate='+8%').save(mp3)
    subprocess.run(['ffmpeg', '-loglevel', 'error', '-y', '-i', mp3, '-ar', '24000', '-ac', '1', f'{D}/assets/v_{sid}.wav'], check=True)
    out = subprocess.run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', f'{D}/assets/v_{sid}.wav'], capture_output=True, text=True).stdout
    return float(out.strip())
async def main():
    t, res = 0.0, []
    for sid, txt in g:
        for intento in range(4):
            try:
                d = await una(sid, txt); break
            except Exception as e:
                print('reintento', sid, e); await asyncio.sleep(3 + intento * 4)
        else:
            raise SystemExit('no salio la voz de ' + sid)
        res.append([sid, round(t, 2), round(d, 2)]); t += d + GAP
    json.dump(res, open(D + '/tiempos.json', 'w'))
    print(json.dumps(res), 'total', round(t, 1))
asyncio.run(main())
