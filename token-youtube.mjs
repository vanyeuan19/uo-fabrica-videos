// Se corre UNA vez en tu PC para sacar el YT_REFRESH_TOKEN de tu canal de YouTube.
// Uso:  YT_CLIENT_ID=... YT_CLIENT_SECRET=... node token-youtube.mjs
// (ID y secreto de un cliente OAuth de tipo "App de escritorio" en Google Cloud, con la
//  YouTube Data API v3 activada). Abre el enlace, acepta con la cuenta del canal y el script
//  imprime el refresh token: pégalo TÚ como secreto YT_REFRESH_TOKEN en GitHub. No lo guarda.
import http from 'node:http';
const { YT_CLIENT_ID: id, YT_CLIENT_SECRET: sec } = process.env;
if (!id || !sec) { console.error('Faltan YT_CLIENT_ID y YT_CLIENT_SECRET'); process.exit(1); }
const redirect = 'http://localhost:8765';
const url = 'https://accounts.google.com/o/oauth2/v2/auth?' + new URLSearchParams({
  client_id: id, redirect_uri: redirect, response_type: 'code', access_type: 'offline', prompt: 'consent',
  scope: 'https://www.googleapis.com/auth/youtube.upload',
});
console.log('\nAbre este enlace en tu navegador:\n\n' + url + '\n');
http.createServer(async (req, res) => {
  const code = new URL(req.url, redirect).searchParams.get('code');
  if (!code) { res.end('Sin código'); return; }
  const r = await fetch('https://oauth2.googleapis.com/token', { method: 'POST', body: new URLSearchParams({ code, client_id: id, client_secret: sec, redirect_uri: redirect, grant_type: 'authorization_code' }) });
  const j = await r.json();
  res.end(j.refresh_token ? 'Listo. Vuelve a la terminal.' : 'Error: ' + JSON.stringify(j));
  console.log(j.refresh_token ? '\nYT_REFRESH_TOKEN =\n\n' + j.refresh_token + '\n' : JSON.stringify(j));
  process.exit(0);
}).listen(8765);
