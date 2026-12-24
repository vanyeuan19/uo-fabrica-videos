# transcribe el video terminado para comparar la voz con el guion: oir.py <id>
import sys,json,subprocess,numpy as np
from faster_whisper import WhisperModel
e=sys.argv[1];p=subprocess.run(['ffmpeg','-loglevel','error','-i',f'{e}.mp4','-ac','1','-ar','16000','-f','s16le','-'],capture_output=True,check=True).stdout
s,_=WhisperModel('small',device='cpu',compute_type='int8').transcribe(np.frombuffer(p,np.int16).astype(np.float32)/32768,language='es',beam_size=1)
json.dump([[round(x.start,2),round(x.end,2),x.text.strip()] for x in s],open(f'../salida-3d/{e}-voz.json','w'),ensure_ascii=False)
