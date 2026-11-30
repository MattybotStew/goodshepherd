<?php
/**
 * Mobile submenu links render 40px tall (10px padding + 20px line box), below
 * the 44px touch-target floor in DESIGN.md. Grow only the collapsed submenu
 * links on touch widths; desktop dropdowns keep their compact wire sizing.
 *
 * Appends once, guarded by a marker comment.
 *
 * Run: ./_tools/wp.sh eval-file _tools/mobile_submenu_tap_targets.php
 * Stage: wp eval-file /sites/goodshephe3dev/mobile_submenu_tap_targets.php --allow-root
 */

$marker = 'GSM mobile submenu tap targets 2026-11-30';

$css = wp_get_custom_css();

if ( false !== strpos( $css, $marker ) ) {
	WP_CLI::success( 'Mobile submenu tap-target CSS already present.' );
	return;
}

$add = <<<CSS

/* ===== {$marker} ===== */
@media (max-width:921px){
  .main-header-menu .sub-menu a.menu-link{
    min-height:44px!important;
    display:flex!important;
    align-items:center!important;
  }
}
CSS;

wp_update_custom_css_post( $css . $add );

WP_CLI::success( 'Mobile submenu tap-target CSS applied.' );
