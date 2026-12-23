<?php
define("CODE_SNIPPETS_SAFE_MODE", true);
require "wp-load.php";
global $wpdb;
/* 1) Textos de invitación con un solo enlace a /canales/ */
$s = \Code_Snippets\get_snippet(702); $c = $s->code;
$i = strpos($c, "function uoinv_textos() {"); $j = strpos($c, "function uoinv_temporada()");
$k = strpos($c, "function uoinv_texto_inv(\$v, \$origen) {"); $k2 = strpos($c, "function uoinv_sig_variante(");
if ($i === false || $j === false || $k === false || $k2 === false) { echo "NO ENCONTRE 702\n"; exit; }
$nuevos = <<<'PHPX'
function uoinv_textos() {
    /* 23 dic 2026 (Sergio): un solo enlace, a la landing /canales/ (ahí se elige Telegram o WhatsApp). */
    return array(
        1 => "📢 ¿Quieres enterarte de las ofertas antes que nadie?\n\nPublicamos al momento los descuentos de Amazon, Mercado Libre y más, verificados por nosotros.\n\n👉 Únete gratis a nuestros canales: {c}",
        2 => "⚡ Los errores de precio y las ofertas relámpago duran minutos.\n\nTe los mandamos al instante y sin spam.\n\n👉 Únete gratis a nuestros canales: {c}",
        3 => "🎟️ Cupones, promos bancarias y descuentos reales, todos los días.\n\nSi no quieres perderte ninguno, únete a nuestra comunidad:\n\n👉 {c}",
        4 => "🙌 Ya somos miles ahorrando juntos.\n\nÚnete gratis a nuestros canales: {c}",
        5 => "🔎 ¿Buscas algo en específico? En nuestro canal de Telegram hay un bot: le escribes lo que buscas y te manda las ofertas que tenemos.\n\n👉 Únete gratis a nuestros canales: {c}",
        6 => "💸 Precios que bajan de verdad, sin precios inflados.\n\nRevisamos cada oferta antes de publicarla. Recíbelas en tu celular:\n\n👉 {c}",
        7 => "🛒 Amazon, Mercado Libre, Walmart, Liverpool y más tiendas en un solo lugar.\n\nÚnete a nuestros canales y te avisamos cuando algo baje de precio:\n\n👉 {c}",
        8 => "📲 ¿Todavía no estás en nuestros canales?\n\nAhí sale todo primero: ofertas, cupones y remates de último minuto.\n\n👉 Únete gratis: {c}",
    );
}

PHPX;
$inv = <<<'PHPX'
function uoinv_texto_inv($v, $origen) {
    $t = uoinv_textos(); if (!isset($t[$v])) { $v = 1; }
    $s = strtr($t[$v], array('{c}' => 'https://ultraofertas.mx/canales/?r=' . sanitize_title($origen . '-v' . $v), '{tg}' => uoinv_link('tg', $origen . '-v' . $v), '{wa}' => uoinv_link('wa', $origen . '-v' . $v)));
    $ev = uoinv_temporada();
    if ($ev) { $s = $ev['emoji'] . ' Ofertas de ' . $ev['corto'] . ' al momento en nuestros canales.' . "\n\n" . $s; }
    return $s;
}

PHPX;
$c2 = substr($c, 0, $i) . $nuevos . substr($c, $j, $k - $j) . $inv . substr($c, $k2);
$b = new \Code_Snippets\Snippet(); $b->name = "RESPALDO 702 · 23 dic antes de un solo enlace a /canales/"; $b->code = $c; $b->active = false; $rb = \Code_Snippets\save_snippet($b); echo "respaldo ", $rb->id, "\n";
$v = new \Code_Snippets\Validator($c2); if ($e = $v->validate()) { echo "VAL ", wp_json_encode($e), "\n"; exit; }
$s->code = $c2; $s->active = true; $r = \Code_Snippets\save_snippet($s); echo "702 guardado active=", var_export($r->active, 1), "\n";
/* 2) Emojis del formulario de contacto (bloque 2156) */
$p = get_post(2156); $h = $p->post_content;
$map = array(
 'atob("8J+UpSAqTnVldm8gTWVuc2FqZSBkZXNkZSBVbHRyYU9mZXJ0YXMubXgqIPCFlpUKCvCFlpQgKk5vbWJyZToqIA==")' => 'uoDec("8J+UpSAqTnVldm8gTWVuc2FqZSBkZXNkZSBVbHRyYU9mZXJ0YXMubXgqIPCfk6kKCvCfkaQgKk5vbWJyZToqIA==")',
 'atob("CvCFlpUgKkNvcnJlbzoqIA==")' => 'uoDec("CvCfk6cgKkNvcnJlbzoqIA==")',
 'atob("CvCFlpYgKkFzdW50bzoqIA==")' => 'uoDec("CvCfk4wgKkFzdW50bzoqIA==")',
 'atob("CvCFC6AgKk1lbnNhamU6Kgog")' => 'uoDec("CvCfkqwgKk1lbnNhamU6Kgo=")',
 'function enviarMensajeUO(e) {' => 'function uoDec(b){var s=atob(b),a=new Uint8Array(s.length);for(var i=0;i<s.length;i++)a[i]=s.charCodeAt(i);return new TextDecoder("utf-8").decode(a);}' . "\n" . 'function enviarMensajeUO(e) {',
);
$n = 0; foreach ($map as $a => $z) { if (strpos($h, $a) !== false) { $h = str_replace($a, $z, $h); $n++; } }
echo "2156 reemplazos=", $n, "\n";
if ($n === 5) { update_option('uo_respaldo_2156_23dic', $p->post_content, false); $wpdb->update($wpdb->posts, array('post_content' => $h), array('ID' => 2156)); clean_post_cache(2156); echo "2156 guardado\n"; }
