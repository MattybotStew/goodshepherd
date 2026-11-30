<?php
/**
 * Careers — flip Apply Today so the image is left and the copy is right,
 * alternating with the new Job Openings image.
 *
 * Run: ./_tools/wp.sh eval-file _tools/careers_apply_flip.php
 * Stage: wp eval-file /sites/goodshephe3dev/careers_apply_flip.php --allow-root
 */

$marker = 'GSM careers apply flip 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Careers apply flip already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-cr_apply_imgcol{order:-1!important;}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Careers apply flip applied.' );
