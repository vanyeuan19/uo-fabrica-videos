#!/usr/bin/env python3
"""Junta motor.js, ui.js, ui.css, fab.* y base.php en snippets/uo-calculadora.php. Uso: python3 armar.py salida.php"""
import sys,os,re,hashlib
d=os.path.dirname(os.path.abspath(__file__));L=lambda f:open(os.path.join(d,f),encoding='utf8').read().strip()
css=lambda s:re.sub(r'\n\s*','',s)
P={'uopc_css':css(L('ui.css')),'uopc_js':L('motor.js')+'\n'+L('ui.js'),'uopc_fab_css':css(L('fab.css')),'uopc_fab_js':L('fab.js')}
v=hashlib.sha256('\0'.join(P.values()).encode()).hexdigest()[:10]
s=L('base.php')+"\nif (!defined('UOPC_VER')) { define('UOPC_VER', '"+v+"'); }\n"
for k,t in P.items():
    assert 'UOPCFIN' not in t; s+="function "+k+"() { return <<<'UOPCFIN'\n"+t+"\nUOPCFIN;\n}\n"
open(sys.argv[1],'w',encoding='utf8').write(s+"}\n");print(v,len(s))
