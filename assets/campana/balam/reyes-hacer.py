import re,base64,json
from playwright.sync_api import sync_playwright
s=open('/home/claude/temp27/r/snippets/uo-temporada.php').read()
R=re.search(r"function uotr_dibujo\(\) \{ return '(<svg.*?</svg>)'",s).group(1)
lg='data:image/png;base64,'+base64.b64encode(open('/home/claude/cbal/logo.png','rb').read()).decode()
def S(x): return '<svg viewBox="0 0 360 200">'+x+'</svg>'
st=lambda x,y,k,c='#FFC72E':f'<path transform="translate({x} {y}) scale({k})" d="M0-24l5 19 19 5-19 5-5 19-5-19-19-5 19-5z" fill="{c}"/>'
crown=lambda x,y,k,c='#FFC72E':f'<g transform="translate({x} {y}) scale({k})"><path d="M-24 13l-5-26 14 12L0-19 15-1l14-12-5 26z" fill="{c}"/><circle cy="4" r="3.500" fill="#CF3A12"/></g>'
D={
'regalos':R,
'carta':S('<path d="M92 82h176v100H92z" fill="#F1C24B"/><path d="M112 34h136v110H112z" fill="#fff"/><g stroke="#C9D3EC" stroke-width="6" stroke-linecap="round"><path d="M132 62h64M132 80h96M132 98h82"/></g><path d="M92 82l88 60 88-60v100H92z" fill="#FFD766"/><path d="M92 182l70-52h36l70 52z" fill="#F1B62B"/>'+crown(222,58,.62,'#FF7A4D')+st(66,52,.8,'#fff')+st(300,40,1,'#fff')+st(318,110,.5,'#fff')),
'bici':S('<g fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="112" cy="138" r="46" stroke="#12234A" stroke-width="9"/><circle cx="248" cy="138" r="46" stroke="#12234A" stroke-width="9"/><path d="M112 138l38-66h74l24 66M150 72l34 66 40-66M112 138h72" stroke="#CF3A12" stroke-width="10"/><path d="M218 50l8 24M200 48h30" stroke="#12234A" stroke-width="9"/><path d="M144 56l8 18M130 54h30" stroke="#12234A" stroke-width="10"/></g><circle cx="112" cy="138" r="8" fill="#12234A"/><circle cx="248" cy="138" r="8" fill="#12234A"/><circle cx="184" cy="138" r="13" fill="#12234A"/><g transform="translate(143 30)"><path d="M-24-12h48v32h-48z" fill="#fff"/><path d="M-4-12h8v32h-8z" fill="#CF3A12"/><path d="M0-14c-20-18-26 0 0 0 26 0 20-18 0 0z" fill="#CF3A12"/></g>'),
'alcancia':S('<ellipse cx="180" cy="116" rx="82" ry="58" fill="#FF9DB0"/><path d="M118 82l-8-34 38 16z" fill="#F27C95"/><rect x="112" y="156" width="26" height="34" rx="8" fill="#F27C95"/><rect x="212" y="156" width="26" height="34" rx="8" fill="#F27C95"/><rect x="82" y="100" width="40" height="38" rx="14" fill="#F27C95"/><circle cx="94" cy="119" r="4" fill="#8F2A44"/><circle cx="108" cy="119" r="4" fill="#8F2A44"/><circle cx="136" cy="98" r="6" fill="#12234A"/><rect x="164" y="62" width="44" height="8" rx="4" fill="#B94C66"/><path d="M260 108c18-10 24 14 8 14" fill="none" stroke="#F27C95" stroke-width="7" stroke-linecap="round"/><circle cx="186" cy="32" r="22" fill="#FFC72E"/><circle cx="186" cy="32" r="14" fill="#F1B62B"/>'+st(292,48,.8)+st(66,48,.6)),
'camion':S('<rect x="60" y="54" width="150" height="104" rx="10" fill="#fff"/><path d="M210 84h50l36 38v36h-86z" fill="#FFC72E"/><path d="M226 98h28l20 24h-48z" fill="#CFE3FF"/><rect x="52" y="152" width="252" height="12" rx="6" fill="#0A3B2B"/><circle cx="104" cy="166" r="21" fill="#0A3B2B"/><circle cx="104" cy="166" r="9" fill="#C9D3EC"/><circle cx="254" cy="166" r="21" fill="#0A3B2B"/><circle cx="254" cy="166" r="9" fill="#C9D3EC"/><path d="M112 94h46v42h-46z" fill="#CF3A12"/><path d="M131 94h8v42h-8z" fill="#FFE3A1"/>'+crown(135,80,.6)+'<g stroke="#fff" stroke-width="6" stroke-linecap="round" opacity=".6"><path d="M18 88h28M8 112h38M22 136h24"/></g>'),
'cubos':S('<g><rect x="70" y="112" width="70" height="70" rx="10" fill="#CF3A12"/><rect x="146" y="112" width="70" height="70" rx="10" fill="#FFC72E"/><rect x="222" y="112" width="70" height="70" rx="10" fill="#1B8A5A"/><rect x="108" y="36" width="70" height="70" rx="10" fill="#2A56C6"/><rect x="184" y="36" width="70" height="70" rx="10" fill="#fff"/></g><g font-family="Open Sans" font-weight="800" font-size="44" text-anchor="middle" fill="#fff"><text x="105" y="163">3</text><text x="181" y="163" fill="#12234A">6</text><text x="257" y="163">9</text><text x="143" y="87">1</text></g>'+crown(219,74,.8)),
'tienda':S('<rect x="78" y="82" width="204" height="104" fill="#fff"/><path d="M66 82l18-44h192l18 44z" fill="#CF3A12"/><g fill="#fff"><path d="M118 38h30l-6 44h-36zM180 38h32l4 44h-36z"/><path d="M244 38h32l18 44h-38z"/></g><g><circle cx="85" cy="84" r="19" fill="#CF3A12"/><circle cx="123" cy="84" r="19" fill="#fff"/><circle cx="161" cy="84" r="19" fill="#CF3A12"/><circle cx="199" cy="84" r="19" fill="#fff"/><circle cx="237" cy="84" r="19" fill="#CF3A12"/><circle cx="275" cy="84" r="19" fill="#fff"/></g><rect x="100" y="118" width="80" height="46" rx="4" fill="#CFE3FF"/><rect x="204" y="118" width="52" height="68" rx="4" fill="#12234A"/><circle cx="246" cy="154" r="4" fill="#FFC72E"/><path d="M122 136h30v28h-30z" fill="#1B8A5A"/><path d="M134 136h6v28h-6z" fill="#FFE3A1"/>'+crown(137,127,.42)),
'zapato':S('<path d="M74 176c-4-30 6-66 14-94h64c4 26 22 40 58 48 38 8 66 14 70 46z" fill="#CF3A12"/><path d="M70 170h216c4 0 6 3 6 8s-3 10-9 10H76c-6 0-9-5-9-10s1-8 3-8z" fill="#fff"/><path d="M84 82h72v16H82z" fill="#FFE3A1"/><g stroke="#fff" stroke-width="6" stroke-linecap="round"><path d="M150 108l22-10M164 122l22-12M182 132l20-14"/></g><g transform="translate(118 58)"><path d="M-26-10h52v36h-52z" fill="#1B8A5A"/><path d="M-4-10h8v36h-8z" fill="#FFE3A1"/></g>'+crown(118,34,.62)+st(254,54,1.7)+st(312,104,.6)+st(196,36,.5)+st(44,60,.6)),
}
N='#12234A';Y='#FFC72E'
P=[('reyes1','#12234A','#fff','#D5DDF0','Regalos<br>de Reyes','Juguetes, bicis y juegos<br>por edad y presupuesto','regalos',Y,N),
('reyes2','#B4185F','#fff','#FFE0EE','¿Ya hicieron<br>la carta?','Busca lo que pidieron<br>según su edad','carta',Y,N),
('reyes3','#FFC72E','#12234A','#4A3A05','Último fin<br>de semana','antes de Reyes.<br>Mira ideas para cada edad','bici',N,'#fff'),
('reyes4','#2A1568','#fff','#DDD2FF','Que alcance<br>para Reyes','Elige tu presupuesto<br>y mira qué hay','alcancia',Y,N),
('reyes5','#0B6B4F','#fff','#CFF1E3','Revisa la fecha<br>de entrega','Últimos días antes de Reyes','camion',Y,N),
('reyes6','#E8EDF8','#12234A','#3B4A70','¿Para qué<br>edad es?','Compruébala en la caja<br>antes de comprar','cubos',N,'#fff'),
('reyes7','#1B4FC0','#fff','#D6E3FF','Recógelo<br>en sucursal','Última llamada para Reyes:<br>busca tiendas cerca de ti','tienda',Y,N),
('reyes8','#0A1330','#fff','#C9D3EC','Mañana<br>es Reyes','Lo que todavía puedes<br>conseguir hoy','zapato',Y,N)]
def h(H,p,e):
    _,bg,c1,c2,t,sub,d,cb,ct=p
    return f'''<style>*{{margin:0;box-sizing:border-box}}body{{width:1080px;height:{H}px;background:{bg};color:{c1};font-family:"Open Sans",sans-serif;overflow:hidden;position:relative;text-align:center}}
.l{{position:absolute;left:50%;transform:translateX(-50%);top:{250 if e else 50}px;background:#fff;border-radius:26px;padding:14px 26px}}.l img{{height:{84 if e else 66}px;display:block}}
.t{{position:absolute;left:50px;right:50px;top:{440 if e else 186}px}}h1{{font-size:{120 if e else 108}px;line-height:1.04;font-weight:800;letter-spacing:-.03em}}p{{font-size:{50 if e else 43}px;line-height:1.3;margin-top:24px;color:{c2};font-weight:600}}
.u{{display:inline-block;margin-top:{42 if e else 28}px;background:{cb};color:{ct};border-radius:24px;padding:18px 38px;font-size:{46 if e else 40}px;font-weight:800}}
svg{{position:absolute;left:50%;transform:translateX(-50%);bottom:{270 if e else (0 if d=='regalos' else 56)}px;width:{(1000 if d=='regalos' else 940) if e else (860 if d=='regalos' else 830)}px}}
.pb{{position:absolute;{'left:0;right:0;bottom:215px' if e else 'right:30px;top:22px'};font-size:26px;color:{c2}}}</style><div class="l"><img src="{lg}"></div><div class="t"><h1>{t}</h1><p>{sub}</p><div class="u">ultraofertas.mx/reyes-magos</div></div>{D[d]}<div class="pb">Publicidad</div>'''
if __name__=='__main__':
    O='/home/claude/reyes/campana/'
    with sync_playwright() as q:
        b=q.chromium.launch(executable_path='/usr/bin/google-chrome')
        for p in P:
            for k,H,e in((p[0],1350,0),(p[0]+'h',1920,1)):
                g=b.new_page(viewport={'width':1080,'height':H});g.set_content(h(H,p,e));g.wait_for_timeout(200);g.screenshot(path=O+k+'.jpg',type='jpeg',quality=92);g.close()
    from PIL import Image
    m=Image.new('RGB',(4*400+50,2*(500+712)+50),'#888')
    for i,p in enumerate(P):
        x=10+(i%4)*410;y=10+(i//4)*1232
        m.paste(Image.open(O+p[0]+'.jpg').resize((400,500)),(x,y));m.paste(Image.open(O+p[0]+'h.jpg').resize((400,711)),(x,y+508))
    m.save(O+'hoja.png')
