<?php
/**
 * Scheduled cleanup of expired analytics events.
 *
 * @package RaysLead
 */

namespace RaysLead\Analytics;

use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

/**
 * Deletes historical events only when an administrator opts in to retention.
 */
final class EventRetention {

	/**
	 * Scheduled action identifier.
	 */
	const CRON_HOOK = 'rayslead_prune_analytics_events';

	/**
	 * Register the scheduled cleanup callbacks.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'init', array( __CLASS__, 'sync_schedule' ) );
		add_action( self::CRON_HOOK, array( __CLASS__, 'prune' ) );
	}

	/**
	 * Read the configured retention duration.
	 *
	 * Zero explicitly means that records are preserved indefinitely.
	 *
	 * @return int
	 */
	public static function retention_days(): int {
		$settings = get_option( Constants::OPTION_SETTINGS, array() );
		$settings = is_array( $settings ) ? $settings : array();
		// Preserve explicitly configured unlimited retention, but never turn an
		// invalid or corrupted value into unlimited retention by coercion.
		// Older installs without this setting continue to use unlimited retention.
		if ( ! array_key_exists( 'event_retention_days', $settings ) ) {
			return 0;
		}

		$value = $settings['event_retention_days'];
		if ( ! is_int( $value ) && ! is_string( $value ) ) {
			return 90;
		}

		$days = \RaysLead\Core\InputValue::canonical_integer( $value, -1 );

		return in_array( $days, array( 0, 30, 90, 180, 365, 730 ), true ) ? $days : 90;
	}

	/**
	 * Register or clear the event according to the retention preference.
	 *
	 * @return void
	 */
	public static function sync_schedule(): void {
		$scheduled = wp_next_scheduled( self::CRON_HOOK );

		if ( 0 === self::retention_days() ) {
			if ( false !== $scheduled ) {
				wp_clear_scheduled_hook( self::CRON_HOOK );
			}

			return;
		}

		if ( false === $scheduled ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON_HOOK );
		}
	}

	/**
	 * Remove a bounded batch of expired events.
	 *
	 * This does not remove campaigns or modify deduplication guard records.
	 * The next scheduled run continues clearing any large historical backlog.
	 *
	 * @return void
	 */
	public static function prune(): void {
		global $wpdb;

		$days = self::retention_days();

		if ( 0 === $days || ! $wpdb instanceof \wpdb ) {
			return;
		}

		$table  = $wpdb->prefix . Constants::TABLE_EVENTS;
		$cutoff = ( new \DateTimeImmutable( 'now', wp_timezone() ) )
			->modify( '-' . $days . ' days' )
			->format( 'Y-m-d H:i:s' );

		// Limit work per cron run, even when historical events greatly exceed retention.
		for ( $batch = 0; $batch < 5; ++$batch ) {
			$sql = $wpdb->prepare(
				'DELETE FROM %i WHERE created_at < %s LIMIT 500',
				$table,
				$cutoff
			);

			if ( ! is_string( $sql ) ) {
				return;
			}

			$removed = $wpdb->query( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Prepared, bounded DELETE; caching a destructive operation is inappropriate.

			if ( ! is_int( $removed ) || $removed < 500 ) {
				return;
			}
		}
	}
}
