<?php
/**
 * Create the Shepherd Endowment Society membership table in TablePress.
 *
 * Idempotent: if a table with this name already exists, it reports the ID and
 * leaves the client-owned data alone. Run on stage first, then Local.
 *
 * Run: ./_tools/wp.sh eval-file _tools/tablepress_membership.php
 * Stage: wp eval-file /sites/goodshephe3dev/tablepress_membership.php --allow-root
 */

if ( ! class_exists( 'TablePress' ) || ! isset( TablePress::$model_table ) ) {
	WP_CLI::error( 'TablePress is not active.' );
}

$name = 'Shepherd Endowment Society Membership Levels';

$tables = TablePress::$model_table->load_all( false, false );
foreach ( $tables as $id => $table ) {
	if ( isset( $table['name'] ) && $name === $table['name'] ) {
		WP_CLI::success( 'Table already exists: ' . $id );
		return;
	}
}

$rows = array(
	array( 'Member Levels', 'Current Gift', 'Deferred Gift' ),
	array( 'Innkeepers', '$15,000', '$30,000' ),
	array( 'Angels', '$30,000', '$60,000' ),
	array( 'Archangels', '$50,000', '$100,000' ),
	array( 'Magi', '$125,000', '$250,000' ),
	array( 'Guiding Stars', '$250,000', '$500,000' ),
	array( 'Protectors of the Innocent', '$500,000', '$1 million or more' ),
);

$table = TablePress::$model_table->get_table_template();
$table['name']        = $name;
$table['description'] = 'Membership levels and current or deferred gift amounts.';
$table['data']        = $rows;

$table['options']['table_head']            = 1;
$table['options']['table_foot']            = 0;
$table['options']['alternating_row_colors'] = false;
$table['options']['row_hover']             = false;
$table['options']['print_name']            = false;
$table['options']['print_description']     = false;
$table['options']['use_datatables']        = false;
$table['options']['datatables_sort']       = false;
$table['options']['datatables_filter']     = false;
$table['options']['datatables_paginate']   = false;
$table['options']['datatables_lengthchange'] = false;
$table['options']['datatables_info']       = false;
$table['options']['extra_css_classes']     = 'gsm-membership-table';

$table['visibility']['rows']    = range( 1, count( $rows ) );
$table['visibility']['columns'] = range( 1, 3 );

/*
 * Local's WP Engine mu-plugin tries to purge Varnish on save_post and fatals
 * because WPE_CLUSTER_TYPE is not defined there. TablePress has already done
 * its own writes by the time this hook fires, so dropping it for this one
 * migration is safe and keeps Local usable.
 */
remove_all_actions( 'save_post' );

$id = TablePress::$model_table->add( $table );

if ( is_wp_error( $id ) ) {
	WP_CLI::error( $id->get_error_message() );
}

WP_CLI::success( 'Created TablePress table: ' . $id );
