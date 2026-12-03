<?php
/**
 * Remove Ray's Lead Capture data only when the site owner opted in.
 *
 * @package RaysLead
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Remove only RLC-owned storage for the currently selected WordPress site.
 *
 * @return void
 */
function rayslead_uninstall_site_data(): void {
	global $wpdb;

	wp_clear_scheduled_hook( 'rayslead_prune_analytics_events' );

	$settings = get_option( 'rayslead_settings', array() );

	// Data deletion must be explicitly enabled; strings such as 'false' are not consent.
	if (
		! is_array( $settings )
		|| ! in_array( $settings['delete_data_on_uninstall'] ?? false, array( true, 1, '1' ), true )
	) {
		return;
	}

	if ( ! $wpdb instanceof wpdb ) {
		return;
	}

	$tables = array(
		$wpdb->prefix . 'rayslead_event_guards',
		$wpdb->prefix . 'rayslead_events',
		$wpdb->prefix . 'rayslead_campaigns',
	);

	foreach ( $tables as $table ) {
		$sql = $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $table );
		if ( ! is_string( $sql ) ) {
			return;
		}

		$dropped = $wpdb->query( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Prepared DROP TABLE during uninstall; caching schema deletion is inappropriate.
		if ( false === $dropped ) {
			// Preserve the opt-in option so an administrator can investigate and retry.
			return;
		}
	}

	delete_option( 'rayslead_settings' );
	delete_option( 'rayslead_version' );
	delete_option( 'rayslead_db_version' );
}

if ( is_multisite() ) {
	// Opt-in is stored per site, including on network-wide installations.
	$rayslead_offset = 0;
	$rayslead_limit  = 100;

	do {
		$rayslead_site_ids = get_sites(
			array(
				'fields' => 'ids',
				'number' => $rayslead_limit,
				'offset' => $rayslead_offset,
			)
		);

		if ( ! is_array( $rayslead_site_ids ) || array() === $rayslead_site_ids ) {
			break;
		}

		foreach ( $rayslead_site_ids as $rayslead_site_id ) {
			switch_to_blog( (int) $rayslead_site_id );
			rayslead_uninstall_site_data();
			restore_current_blog();
		}

		$rayslead_site_count = count( $rayslead_site_ids );
		$rayslead_offset    += $rayslead_site_count;
	} while ( $rayslead_site_count === $rayslead_limit );
} else {
	rayslead_uninstall_site_data();
}
