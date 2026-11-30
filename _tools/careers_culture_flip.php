<?php
/**
 * Careers — flip "Our Culture" so the image is left and the copy is right.
 *
 * `split(..., flip=True)` writes the legacy `order` key, which Elementor's
 * flex-item group control ignores (it expects `_flex_order`). Scope the fix to
 * this one section so the other flipped splits keep their current layout.
 *
 * Run: ./_tools/wp.sh eval-file _tools/careers_culture_flip.php
 * Stage: wp eval-file /sites/goodshephe3dev/careers_culture_flip.php --allow-root
 */

$marker = 'GSM careers culture flip 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Careers culture flip already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-cr_culture_imgcol{order:-1!important;}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Careers culture flip applied.' );
