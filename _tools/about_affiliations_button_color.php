<?php
/**
 * About affiliations: the second button is the dark "Intersect For Ability"
 * button, matching the Figma pairing (blue ARC + navy Intersect).
 *
 * Run: ./_tools/wp.sh eval-file _tools/about_affiliations_button_color.php
 * Stage: wp eval-file /sites/goodshephe3dev/about_affiliations_button_color.php --allow-root
 */

$marker = 'GSM About affiliations button color 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Affiliations button color already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-affiliations_link2 .elementor-button{
  background:#002A4E!important;
  background-color:#002A4E!important;
}
.elementor-element-affiliations_link2 .elementor-button:hover{
  background:#001424!important;
  background-color:#001424!important;
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Affiliations button color applied.' );
