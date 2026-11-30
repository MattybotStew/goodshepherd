<?php
/**
 * About page: keep the three card "Learn more →" links as text links while
 * leaving the Affiliations and Accessibility links as buttons.
 *
 * Appends once, guarded by a marker comment.
 *
 * Run: ./_tools/wp.sh eval-file _tools/about_card_links_text.php
 * Stage: wp eval-file /sites/goodshephe3dev/about_card_links_text.php --allow-root
 */

$marker = 'GSM About card links as text 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'About card links already text.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-ab_link0 .elementor-button,
.elementor-element-ab_link1 .elementor-button,
.elementor-element-ab_link2 .elementor-button{
  background:transparent!important;
  background-color:transparent!important;
  color:#006BB3!important;
  padding:0!important;
  min-height:0!important;
  border-radius:0!important;
  line-height:1!important;
  text-decoration:none!important;
}
.elementor-element-ab_link0 .elementor-button:hover,
.elementor-element-ab_link1 .elementor-button:hover,
.elementor-element-ab_link2 .elementor-button:hover{
  background:transparent!important;
  background-color:transparent!important;
  color:#004F85!important;
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'About card links switched back to text.' );
