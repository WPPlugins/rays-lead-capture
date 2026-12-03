<?php
/**
 * Plugin installer.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Handles plugin installation and upgrades.
 */
class Installer {

	/**
	 * Run installer.
	 *
	 * @return void
	 */
	public static function install(): void {

		self::migrate_prefix();

		self::create_campaigns_table();

		self::create_events_table();

		self::create_event_guards_table();

		self::create_default_options();
		update_option( 'rayslead_db_version', Constants::DB_VERSION );
		update_option( Constants::OPTION_VERSION, RAYSLEAD_VERSION );
	}

	/**
	 * Stop scheduled analytics cleanup when the plugin is deactivated.
	 *
	 * Data remains intact. The retention schedule is restored on a later
	 * activation when the feature is enabled.
	 *
	 * @param bool $network_wide Whether this is a network-wide deactivation.
	 * @return void
	 */
	public static function deactivate( bool $network_wide = false ): void {
		wp_clear_scheduled_hook( 'rayslead_prune_analytics_events' );

		if ( ! $network_wide || ! is_multisite() ) {
			return;
		}

		/*
		 * A network deactivation hook runs only once, not separately on each
		 * site. Remove site-local cron events across the network in batches.
		 */
		$offset = 0;
		$limit  = 100;

		do {
			$site_ids = get_sites(
				array(
					'fields' => 'ids',
					'number' => $limit,
					'offset' => $offset,
				)
			);

			if ( array() === $site_ids ) {
				break;
			}

			foreach ( $site_ids as $site_id ) {
				switch_to_blog( (int) $site_id );

				try {
					wp_clear_scheduled_hook( 'rayslead_prune_analytics_events' );
				} finally {
					restore_current_blog();
				}
			}

			$count   = count( $site_ids );
			$offset += $count;
		} while ( $count === $limit );
	}

	/**
	 * Migrate legacy rayslc-prefixed tables and options to rayslead.
	 *
	 * This preserves existing Free-edition data when the prefix is renamed.
	 *
	 * @return void
	 * @throws \RuntimeException If the WordPress database object is unavailable.
	 */
	private static function migrate_prefix(): void {

		global $wpdb;

		if ( ! $wpdb instanceof \wpdb ) {
			throw new \RuntimeException( esc_html__( 'WordPress database is unavailable.', 'rays-lead-capture' ) );
		}

		$legacy_campaigns = $wpdb->prefix . 'rayslc_campaigns';
		$legacy_events    = $wpdb->prefix . 'rayslc_events';
		$new_campaigns    = $wpdb->prefix . Constants::TABLE_CAMPAIGNS;
		$new_events       = $wpdb->prefix . Constants::TABLE_EVENTS;

		$legacy_campaigns_exists = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Installer migration needs a current schema check or table rename; caching is inappropriate.
			$wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $legacy_campaigns ) )
		);
		$new_campaigns_exists    = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Installer migration needs a current schema check or table rename; caching is inappropriate.
			$wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $new_campaigns ) )
		);

		if ( $legacy_campaigns === $legacy_campaigns_exists && $new_campaigns !== $new_campaigns_exists ) {
			$rename_sql = $wpdb->prepare( 'RENAME TABLE %i TO %i', $legacy_campaigns, $new_campaigns );

			if ( ! is_string( $rename_sql ) ) {
				throw new \RuntimeException( esc_html__( 'Unable to prepare the campaigns table migration.', 'rays-lead-capture' ) );
			}

			$renamed = $wpdb->query( $rename_sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- The statement is prepared with identifier placeholders and checked above; schema migrations cannot be cached.
			if ( false === $renamed ) {
				throw new \RuntimeException( esc_html__( 'Unable to migrate the campaigns table.', 'rays-lead-capture' ) );
			}
		}

		$legacy_events_exists = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Installer migration needs a current schema check or table rename; caching is inappropriate.
			$wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $legacy_events ) )
		);
		$new_events_exists    = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Installer migration needs a current schema check or table rename; caching is inappropriate.
			$wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $new_events ) )
		);

		if ( $legacy_events === $legacy_events_exists && $new_events !== $new_events_exists ) {
			$rename_sql = $wpdb->prepare( 'RENAME TABLE %i TO %i', $legacy_events, $new_events );

			if ( ! is_string( $rename_sql ) ) {
				throw new \RuntimeException( esc_html__( 'Unable to prepare the events table migration.', 'rays-lead-capture' ) );
			}

			$renamed = $wpdb->query( $rename_sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- The statement is prepared with identifier placeholders and checked above; schema migrations cannot be cached.
			if ( false === $renamed ) {
				throw new \RuntimeException( esc_html__( 'Unable to migrate the events table.', 'rays-lead-capture' ) );
			}
		}

		$legacy_settings = get_option( 'rayslc_settings', null );
		if ( null !== $legacy_settings && false === get_option( Constants::OPTION_SETTINGS, false ) ) {
			update_option( Constants::OPTION_SETTINGS, $legacy_settings );
		}

		$legacy_version = get_option( 'rayslc_version', null );
		if ( null !== $legacy_version && false === get_option( Constants::OPTION_VERSION, false ) ) {
			update_option( Constants::OPTION_VERSION, $legacy_version );
		}

		$legacy_db_version = get_option( 'rayslc_db_version', null );
		if ( null !== $legacy_db_version ) {
			delete_option( 'rayslc_db_version' );
		}
	}

	/**
	 * Create campaigns table.
	 *
	 * @return void
	 * @throws \RuntimeException If the WordPress database object is unavailable.
	 */
	private static function create_campaigns_table(): void {

		global $wpdb;

		if ( ! $wpdb instanceof \wpdb ) {
			throw new \RuntimeException( esc_html__( 'WordPress database is unavailable.', 'rays-lead-capture' ) );
		}

		$table_name = $wpdb->prefix . Constants::TABLE_CAMPAIGNS;

		$charset_collate = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$sql = "
        	CREATE TABLE {$table_name} (
        		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        		name VARCHAR(255) NOT NULL,
        		shortcode LONGTEXT NOT NULL,
        		thank_you_url VARCHAR(2048) NOT NULL DEFAULT '',
        		display_type VARCHAR(50) NOT NULL,
        		template_id VARCHAR(191) NOT NULL DEFAULT '',
        		status VARCHAR(20) NOT NULL,
        		settings LONGTEXT NULL,
        		created_at DATETIME NOT NULL,
        		updated_at DATETIME NOT NULL,
        		PRIMARY KEY (id),
        		KEY status (status),
        		KEY display_type (display_type),
        		KEY template_id (template_id)
        	) {$charset_collate};
        ";

		dbDelta( $sql );
	}

	/**
	 * Create events table.
	 *
	 * @return void
	 * @throws \RuntimeException If the WordPress database object is unavailable.
	 */
	private static function create_events_table(): void {

		global $wpdb;

		if ( ! $wpdb instanceof \wpdb ) {
			throw new \RuntimeException( esc_html__( 'WordPress database is unavailable.', 'rays-lead-capture' ) );
		}

		$table_name = $wpdb->prefix . Constants::TABLE_EVENTS;

		$charset_collate = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$sql = "
    		CREATE TABLE {$table_name} (
    			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    			campaign_id BIGINT UNSIGNED NOT NULL,
    			event_type VARCHAR(50) NOT NULL,
    			visitor_id VARCHAR(255) NULL,
    			page_url LONGTEXT NULL,
    			created_at DATETIME NOT NULL,
    			PRIMARY KEY (id),
    			KEY campaign_id (campaign_id),
    			KEY event_type (event_type),
    			KEY created_at (created_at),
    			KEY campaign_event_visitor_date (campaign_id, event_type, visitor_id(36), created_at),
    			KEY campaign_event_date (campaign_id, event_type, created_at)
    		) {$charset_collate};
    	";

		dbDelta( $sql );
	}

	/**
	 * Create atomic rate-limit and deduplication guard storage.
	 *
	 * @throws \RuntimeException When the WordPress database is unavailable.
	 * @return void
	 */
	private static function create_event_guards_table(): void {
		global $wpdb;

		if ( ! $wpdb instanceof \wpdb ) {
			throw new \RuntimeException( esc_html__( 'WordPress database is unavailable.', 'rays-lead-capture' ) );
		}

		$table_name      = $wpdb->prefix . Constants::TABLE_EVENT_GUARDS;
		$charset_collate = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$sql = "CREATE TABLE {$table_name} (
			guard_key CHAR(64) NOT NULL,
			hits INT UNSIGNED NOT NULL DEFAULT 0,
			expires_at DATETIME NOT NULL,
			PRIMARY KEY  (guard_key),
			KEY expires_at (expires_at)
		) {$charset_collate};";

		dbDelta( $sql );
	}

	/**
	 * Create default options.
	 *
	 * @return void
	 */
	private static function create_default_options(): void {

		add_option(
			Constants::OPTION_SETTINGS,
			array(
				'delete_data_on_uninstall' => false,
				'event_retention_days'     => 90,
				'enable_telemetry'         => false,
			)
		);

		add_option(
			Constants::OPTION_VERSION,
			RAYSLEAD_VERSION
		);

		add_option(
			'rayslead_db_version',
			Constants::DB_VERSION
		);
	}
}
