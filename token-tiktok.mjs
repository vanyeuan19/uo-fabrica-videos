// Se corre UNA vez en tu PC para sacar el TT_REFRESH_TOKEN de tu cuenta de TikTok.
// Uso:  TT_CLIENT_KEY=... TT_CLIENT_SECRET=... TT_REDIRECT=https://ultraofertas.mx/ node token-tiktok.mjs
// TT_REDIRECT debe ser exactamente la URL de redirección registrada en tu app de developers.tiktok.com
// (producto Login Kit + Content Posting API, alcance video.publish). Abre el enlace, autoriza, y copia
// de la barra del navegador el valor de "code=" de la página a la que te manda; pégalo aquí.
// El script imprime el refresh token: pégalo TÚ como secreto TT_REFRESH_TOKEN en GitHub.
import readline from 'node:readline/promises';
const { TT_CLIENT_KEY: key, TT_CLIENT_SECRET: sec, TT_REDIRECT: redirect } = process.env;
if (!key || !sec || !redirect) { console.error('Faltan TT_CLIENT_KEY, TT_CLIENT_SECRET o TT_REDIRECT'); process.exit(1); }
const url = 'https://www.tiktok.com/v2/auth/authorize/?' + new URLSearchParams({ client_key: key, scope: 'user.info.basic,video.publish', response_type: 'code', redirect_uri: redirect, state: 'uo' });
console.log('\nAbre este enlace en tu navegador:\n\n' + url + '\n');
const rl = readline.createInterface({ input: process.stdin, output: process.stdout });
const code = decodeURIComponent((await rl.question('Pega aquí el valor de code=: ')).trim());
rl.close();
const r = await fetch('https://open.tiktokapis.com/v2/oauth/token/', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: new URLSearchParams({ client_key: key, client_secret: sec, code, grant_type: 'authorization_code', redirect_uri: redirect }) });
const j = await r.json();
console.log(j.refresh_token ? '\nTT_REFRESH_TOKEN =\n\n' + j.refresh_token + '\n(caduca en 365 días; vuelve a correr esto antes)\n' : JSON.stringify(j));
