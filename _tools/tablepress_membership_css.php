<?php
/**
 * Match the TablePress membership table to the site's existing table style.
 *
 * Appends once, guarded by a marker comment.
 *
 * Run: ./_tools/wp.sh eval-file _tools/tablepress_membership_css.php
 * Stage: wp eval-file /sites/goodshephe3dev/tablepress_membership_css.php --allow-root
 */

$marker = 'GSM TablePress membership table 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'TablePress membership CSS already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-en_table .tablepress{
  margin:0 0 20px!important;
  border:0!important;
  background:transparent!important;
  overflow-x:auto!important;
  -webkit-overflow-scrolling:touch;
}
.elementor-element-en_table table.tablepress{
  width:100%!important;
  margin:0!important;
  border-collapse:collapse!important;
  table-layout:auto!important;
  font-size:16px!important;
}
.elementor-element-en_table table.tablepress th,
.elementor-element-en_table table.tablepress td{
  padding:12px 14px!important;
  border:1px solid #C8D4E0!important;
  color:#303336!important;
  text-align:left!important;
  vertical-align:top!important;
  line-height:1.5!important;
}
.elementor-element-en_table table.tablepress thead th{
  background:#FAFCFE!important;
  color:#002A4E!important;
  font-weight:700!important;
}
.elementor-element-en_table table.tablepress tbody th{
  background:#FFFFFF!important;
  color:#002A4E!important;
  font-weight:600!important;
}
@media (max-width:400px){
  .elementor-element-en_table table.tablepress th,
  .elementor-element-en_table table.tablepress td{
    padding:8px 8px!important;
    font-size:15px!important;
    overflow-wrap:anywhere;
  }
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'TablePress membership CSS applied.' );
