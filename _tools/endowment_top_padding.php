<?php
/**
 * Give the Shepherd Endowment Society prose sections the same top rhythm as
 * the rest of the page. `prose_section()` defaults to zero top padding, so both
 * "#gift-options" and "#membership" started with their H2 flush against the
 * section edge.
 *
 * Appends once, guarded by a marker comment.
 *
 * Run: ./_tools/wp.sh eval-file _tools/endowment_top_padding.php
 * Stage: wp eval-file /sites/goodshephe3dev/endowment_top_padding.php --allow-root
 */

$marker = 'GSM endowment prose top padding 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Endowment top padding already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
#gift-options,#membership{padding-top:88px!important;}
@media (max-width:767px){
  #gift-options,#membership{padding-top:53px!important;}
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Endowment top padding applied.' );
