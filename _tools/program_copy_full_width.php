<?php
/**
 * Let program article copy use the full 904px content column instead of the
 * earlier 720px readability cap. Applies to all four program pages through the
 * shared `pg_content` container, so Community Day Services matches Residential
 * Living, Health & Well Being and Community Engagement.
 *
 * Appends once, guarded by a marker comment.
 *
 * Run: ./_tools/wp.sh eval-file _tools/program_copy_full_width.php
 * Stage: wp eval-file /sites/goodshephe3dev/program_copy_full_width.php --allow-root
 */

$marker = 'GSM program copy full width 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Program copy width override already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-pg_content .elementor-widget-text-editor{
  max-width:100%!important;
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Program copy width override applied.' );
