<?php
/**
 * Plugin Name: GSM Accessibility fixes
 * Description: Give every Astra custom-logo link an explicit accessible name.
 *
 * Astra's transparent-header filter already adds an aria-label on hero pages.
 * On the solid-header pages (Privacy, etc.) the logo gets its name from the
 * image alt instead, which some QA tools report as unnamed. Add the same label
 * there, without duplicating the transparent-header one.
 */

add_filter( 'get_custom_logo', function ( $html ) {
	if ( ! is_string( $html ) || false !== strpos( $html, 'aria-label=' ) ) {
		return $html;
	}

	return preg_replace(
		'/(<a\b[^>]*class="[^"]*custom-logo-link[^"]*"[^>]*)(>)/i',
		'$1 aria-label="Good Shepherd Manor home"$2',
		$html
	);
}, 20 );
