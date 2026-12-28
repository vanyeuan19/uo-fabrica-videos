/**
 * UO-ROBOT v1.0 (28 dic 2026) · Los botones de Google y Facebook dejan de ser enlaces rastreables.
 * Un robot sin identificar seguía /ultralogin19/?loginSocial=… en cada página y ocupaba todos los procesos PHP.
 * Aquí: en las páginas, la dirección viaja codificada y se arma al tocar. En .htaccess (bloque UO-ROBOT): respuesta estática
 * uo-entrar.html para quien llega sin la marca uo_h. Apagar: update_option('uorb_off', 1).
 */
if (!get_option('uorb_off')) {
add_action('template_redirect', function () {
    if (is_feed() || is_robots() || wp_doing_ajax()) { return; }
    ob_start(function ($h) {
        if (strlen($h) < 200 || stripos($h, 'loginSocial=') === false) { return $h; }
        $n = 0; $x = preg_replace_callback('~href="(https://ultraofertas\.mx/ultralogin19/?\?loginSocial=[^"]+)"~', function ($m) { return 'href="#entrar" data-uoh="' . base64_encode(html_entity_decode($m[1], ENT_QUOTES)) . '"'; }, $h, -1, $n);
        if ($x === null || !$n) { return $h; }
        $j = '<script data-no-optimize="1">(function(){function p(e){var a=e.target&&e.target.closest&&e.target.closest("a[data-uoh]");if(a){a.href=atob(a.dataset.uoh);a.removeAttribute("data-uoh")}}["pointerdown","touchstart","mousedown","focusin","click"].forEach(function(t){document.addEventListener(t,p,{capture:true,passive:true})})})()</script>';
        $i = strripos($x, '</body>'); return $i === false ? $x . $j : substr($x, 0, $i) . $j . substr($x, $i);
    });
}, -5);
/* medición temporal: qué agente usan las IPs de centros de datos. Se apaga sola. */
if (time() < (int) get_option('uorb_mide', 0) && preg_match('/^(34|35|104|136)\./', (string) ($_SERVER['REMOTE_ADDR'] ?? ''))) {
    $f = '/home/n781727/.uo-robot.log'; if (!is_file($f) || filesize($f) < 400000) { @file_put_contents($f, substr(strtok((string) $_SERVER['REQUEST_URI'], '?'), 0, 40) . "\t" . substr(preg_replace('/\s+/', ' ', (string) ($_SERVER['HTTP_USER_AGENT'] ?? '-')), 0, 160) . "\t" . (empty($_SERVER['HTTP_COOKIE']) ? 'sin' : 'con') . "\n", FILE_APPEND | LOCK_EX); }
}
}
