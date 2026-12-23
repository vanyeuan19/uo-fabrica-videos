<?php
define("CODE_SNIPPETS_SAFE_MODE", true);
require "wp-load.php";
$h = file_get_contents("/tmp/collab-v2.html");
if (sha1($h) !== getenv("SHA_COLLAB")) { echo "SHA MAL\n"; exit; }
$id = (int) get_option("uo_collab_v2_bloque");
if ($id && get_post($id)) { global $wpdb; $wpdb->update($wpdb->posts, array("post_content" => $h), array("ID" => $id)); clean_post_cache($id); echo "bloque actualizado $id\n"; }
else { kses_remove_filters(); $id = wp_insert_post(array("post_type" => "wp_block", "post_status" => "publish", "post_title" => "Pagina collab v2 (rediseño 23 dic, vista previa)", "post_content" => $h)); kses_init_filters(); update_option("uo_collab_v2_bloque", $id, false); echo "bloque nuevo $id\n"; }
$code = <<<'PHPX'
/* UO-COLLAB · Vista previa del rediseño de /collab (23 dic 2026, Claude). Solo admin con ?nuevo=1.
   Cambia el bloque reutilizable 2700 por el de la opción uo_collab_v2_bloque. Para publicarlo a todos: opción uo_collab_v2_on=1. */
add_filter('the_content', function ($c) {
    if (is_admin() || !is_page('collab')) { return $c; }
    $nuevo = (int) get_option('uo_collab_v2_bloque');
    if (!$nuevo) { return $c; }
    $ver = get_option('uo_collab_v2_on') || (isset($_GET['nuevo']) && current_user_can('manage_options'));
    if (!$ver) { return $c; }
    return str_replace(array("[wp_reusable_render id='2700']", '[wp_reusable_render id="2700"]'), "[wp_reusable_render id='" . $nuevo . "']", $c);
}, 1);
PHPX;
global $wpdb;
$sid = (int) $wpdb->get_var("SELECT id FROM {$wpdb->prefix}snippets WHERE name LIKE 'UO-COLLAB · Vista previa%' LIMIT 1");
$s = $sid ? \Code_Snippets\get_snippet($sid) : new \Code_Snippets\Snippet();
$s->name = "UO-COLLAB · Vista previa del rediseño de /collab (?nuevo=1)"; $s->code = $code; $s->active = true; $s->scope = "global";
$v = new \Code_Snippets\Validator($code); if ($e = $v->validate()) { echo "VAL ", wp_json_encode($e), "\n"; exit; }
$r = \Code_Snippets\save_snippet($s); echo "snippet ", $r->id, " active=", var_export($r->active, 1), "\n";
