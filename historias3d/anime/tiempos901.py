"""mide las voces y decide cuánto dura cada parte; escribe tiempos901.json (b: inicios, voz: frases, boca: apertura por cuadro)"""
import numpy as np, subprocess, json, os
A = os.path.dirname(os.path.abspath(__file__)); VO = A+'/../voces/901/'; SR = 44100
def lee(k):
    x = np.frombuffer(subprocess.run(['ffmpeg', '-v', 'error', '-i', VO+k+'.wav', '-ac', '1', '-ar', str(SR), '-f', 'f32le', '-'], capture_output=True, check=True).stdout, np.float32); e = np.sqrt(np.convolve(x*x, np.ones(441)/441, 'same')); i = np.where(e > .02*max(e.max(), .05)+.004)[0]; return x[max(0, i[0]-900):i[-1]+2600]
W = [('intro', '01', .35, .35, 3.2), ('azotea', '02', .15, .25, 2.6), ('personajes', '03', .15, .25, 2.2), ('color', '04', .25, .35, 1.7), ('plantas', '05', .15, .25, 2.4), ('sol', '06', .15, .25, 2.3), ('viento', '07', .15, .30, 2.4), ('papel', '08', .05, 1.5, 3.1), ('luz', '09', .20, .30, 2.6), ('chema', '10', .20, .35, 2.6), ('cielo', '11', .25, .40, 2.4), ('final', '12', .30, 4.75, 7)]
if __name__ == '__main__':
    t = 0; b = {}; voz = []; bo = {'luz': [], 'chema': []}
    for n, k, a, z, mi in W:
        x = lee(k); d = len(x)/SR; b[n] = round(t, 3); voz.append([k, round(t+a, 3), round(d, 3)])
        q = {'09': 'luz', '10': 'chema', '11': 'luz'}.get(k)
        if q:
            m = np.array([np.sqrt(np.mean(x[int(i*SR/24):int((i+1.6)*SR/24)]**2)) for i in range(int(d*24)+1)]); m = np.clip(m/np.percentile(m, 88), 0, 1)**.75; m = np.convolve(np.pad(m, 1, 'edge'), [.2, .6, .2], 'valid'); bo[q].append([round(t+a, 3), [round(float(v)*.92, 2) for v in m]])
        t += max(mi, a+d+z)
    b['fin'] = round(t, 3); json.dump({'b': b, 'voz': voz, 'boca': bo}, open(A+'/tiempos901.json', 'w')); print(b, voz)
