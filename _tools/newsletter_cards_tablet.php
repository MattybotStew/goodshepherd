<?php
/**
 * Newsletters — at tablet portrait widths (768–900) the three issue cards
 * stack in one column. Two-across left the third card alone on its row, and
 * three-across at 223px is too narrow. Phones and desktop keep their layout.
 *
 * Idempotent: replaces its own marked block on every run.
 *
 * Run: ./_tools/wp.sh eval-file _tools/newsletter_cards_tablet.php
 * Stage: wp eval-file /sites/goodshephe3dev/newsletter_cards_tablet.php --allow-root
 */

$marker = 'GSM newsletter tablet cards 2026-12-01';

$css = (string) wp_get_custom_css();

// Remove any earlier version of this block (2026-11-30 two-across rule included).
$css = preg_replace(
	'~\n*/\* ===== GSM newsletter tablet cards [^*]*===== \*/.*?(?=\n/\* =====|\z)~s',
	'',
	$css
);

$add = <<<CSS

/* ===== {$marker} ===== */
@media (min-width:768px) and (max-width:900px){
  .elementor-element-nl_issue0,
  .elementor-element-nl_issue1,
  .elementor-element-nl_issue2{
    width:100%!important;
  }
}
CSS;

wp_update_custom_css_post( rtrim( $css ) . $add );

WP_CLI::success( 'Newsletter tablet card rule applied (single column 768–900).' );
