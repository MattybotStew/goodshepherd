<?php
/**
 * Newsletters — at tablet portrait widths, three 223px issue cards are too
 * narrow. Drop to two per row between 768 and 900; phones and desktop keep
 * their existing layout.
 *
 * Run: ./_tools/wp.sh eval-file _tools/newsletter_cards_tablet.php
 * Stage: wp eval-file /sites/goodshephe3dev/newsletter_cards_tablet.php --allow-root
 */

$marker = 'GSM newsletter tablet cards 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Newsletter tablet card rule already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
@media (min-width:768px) and (max-width:900px){
  .elementor-element-nl_issue0,
  .elementor-element-nl_issue1,
  .elementor-element-nl_issue2{
    width:calc(50% - 12px)!important;
  }
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Newsletter tablet card rule applied.' );
