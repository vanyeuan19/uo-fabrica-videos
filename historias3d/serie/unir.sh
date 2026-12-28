# une las partes de un episodio, le pone sonido, volumen y hoja de revisión: bash serie/unir.sh <id>
set -e; E=$1; cd "$(dirname "$0")/.."
if [ "$E" -lt 2100 ]; then python3 serie/sonido.py $((10#${E:2})); else python3 reeles/sonido.py $E; fi
ls p$E-*.mp4 | sort | sed "s/.*/file '&'/" > l$E.txt
ffmpeg -y -loglevel error -f concat -safe 0 -i l$E.txt -i $E.m4a -map 0:v -map 1:a -c:v libx264 -preset medium -crf 21 -pix_fmt yuv420p -c:a copy -movflags +faststart -shortest $E.mp4
python3 ../v4/final.py $E.mp4 $E.mp4 sintarjeta
ffmpeg -y -loglevel error -i $E.mp4 -c:v copy -af "lowpass=f=15500,aresample=176400,alimiter=limit=0.70:level=0:attack=3:release=80,aresample=44100" -c:a aac -b:a 224k -movflags +faststart t$E.mp4 && mv t$E.mp4 $E.mp4
mkdir -p ../salida-3d; cp $E.mp4 ../salida-3d/
D=$(ffprobe -v error -show_entries format=duration -of csv=p=0 $E.mp4)
ffmpeg -y -loglevel error -i $E.mp4 -vf "fps=36/$D,scale=270:-1,tile=9x4" -frames:v 1 -q:v 3 ../salida-3d/$E-hoja.jpg
