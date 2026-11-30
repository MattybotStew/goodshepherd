<?php
/**
 * Plugin Name: GSM TablePress accessibility
 * Description: Add column/row header semantics to the membership table.
 *
 * TablePress renders the first body column as <td> and leaves header cells
 * without scope attributes. The membership table is inherently a matrix of
 * level / current gift / deferred gift, so declare both axes explicitly.
 */

add_filter(
	'tablepress_table_html',
	function ( $html, $table, $render_options ) {
		if ( ! is_string( $html ) || ! isset( $table['id'] ) || '1' !== (string) $table['id'] ) {
			return $html;
		}

		$html = preg_replace(
			'/<td class="column-1">(.*?)<\/td>/s',
			'<th class="column-1" scope="row">$1</th>',
			$html
		);

		$html = preg_replace(
			'/<th class="(column-\d+)">/',
			'<th class="$1" scope="col">',
			$html
		);

		return $html;
	},
	10,
	3
);
