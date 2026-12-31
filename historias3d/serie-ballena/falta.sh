for c in 02 03 04 05 06 07 08 09 10 11 12; do python3 - $c <<'P'
import json,sys,os
c=sys.argv[1];d=json.load(open('guion.json'))[str(int(c))]
print(c,len(d['frases']),'faltan',[x[0]+x[1] for x in d['frases'] if not os.path.exists('../voces/bal/'+x[0]+'.wav')])
P
done
