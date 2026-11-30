<?php
/**
 * About page: show every main-content text link as a filled button, and flip
 * the Website Accessibility Statement media/copy columns.
 *
 * The link controls are already Elementor Button widgets; they were styled as
 * transparent text links. The accessibility split carries flip=True in the
 * generator, but Elementor ignores the legacy `order` key, so scope the flip
 * here with the actual flex order.
 *
 * Appends once, guarded by a marker comment.
 *
 * Run: ./_tools/wp.sh eval-file _tools/about_buttons_flip.php
 * Stage: wp eval-file /sites/goodshephe3dev/about_buttons_flip.php --allow-root
 */

$marker = 'GSM About buttons and accessibility flip 2026-11-30b';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'About buttons/flip already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
.elementor-element-ab_link0 .elementor-button,
.elementor-element-ab_link1 .elementor-button,
.elementor-element-ab_link2 .elementor-button,
.elementor-element-affiliations_link .elementor-button,
.elementor-element-affiliations_link2 .elementor-button,
.elementor-element-accessibility_link .elementor-button{
  background:#006BB3!important;
  background-color:#006BB3!important;
  color:#FFFFFF!important;
  padding:12px 20px!important;
  min-height:44px!important;
  display:inline-flex!important;
  align-items:center!important;
  border-radius:8px!important;
  line-height:1!important;
  text-decoration:none!important;
}
.elementor-element-ab_link0 .elementor-button:hover,
.elementor-element-ab_link1 .elementor-button:hover,
.elementor-element-ab_link2 .elementor-button:hover,
.elementor-element-affiliations_link .elementor-button:hover,
.elementor-element-affiliations_link2 .elementor-button:hover,
.elementor-element-accessibility_link .elementor-button:hover{
  background:#004F85!important;
  background-color:#004F85!important;
  color:#FFFFFF!important;
}
.elementor-element-accessibility_imgcol{order:-1!important;}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'About buttons and accessibility flip applied.' );
