<?php
/**
 * RLC Settings and diagnostics.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Admin\Layout\Layout;
use RaysLead\Core\Constants;
use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Global RLC settings and read-only system diagnostics.
 */
final class Settings {

	/**
	 * Render and process the settings screen.
	 *
	 * @return void
	 */
	public function render(): void {
		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'rays-lead-capture' ) );
		}

		$saved = false;
		if (
			isset( $_SERVER['REQUEST_METHOD'], $_POST['rayslead_save_general'] )
			&& is_string( $_SERVER['REQUEST_METHOD'] )
			&& 'POST' === sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) )
		) {
			check_admin_referer( 'rayslead_save_general_settings' );

			// Validate the original posted values before sanitization can silently
			// turn invalid retention settings into the unlimited ('0') option.
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.
			$retention_input = $_POST['rayslead_event_retention_days'] ?? null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Must verify original type and canonical enum before wp_unslash and storage.
			$retention_raw   = is_string( $retention_input ) ? wp_unslash( $retention_input ) : null;
			$allowed_days    = array( '0', '30', '90', '180', '365', '730' );

			if ( ! is_string( $retention_raw ) || ! in_array( $retention_raw, $allowed_days, true ) ) {
				wp_die(
					esc_html__( 'Invalid analytics retention setting.', 'rays-lead-capture' ),
					'',
					array( 'response' => 400 )
				);
			}

			// An unchecked checkbox is omitted by the browser; a submitted value
			// must be the exact value provided by the settings form.
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.
			$delete_input = $_POST['rayslead_delete_data_on_uninstall'] ?? null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Must reject arrays and malformed checkbox values before storage.
			if ( null !== $delete_input && ( ! is_string( $delete_input ) || '1' !== wp_unslash( $delete_input ) ) ) {
				wp_die(
					esc_html__( 'Invalid data deletion setting.', 'rays-lead-capture' ),
					'',
					array( 'response' => 400 )
				);
			}

			$options = get_option( Constants::OPTION_SETTINGS, array() );
			$options = is_array( $options ) ? $options : array();

			$options['delete_data_on_uninstall'] = null !== $delete_input;
			$options['event_retention_days']     = (int) $retention_raw;

			update_option( Constants::OPTION_SETTINGS, $options );
			\RaysLead\Analytics\EventRetention::sync_schedule();
			$saved = true;
		}

		$options             = get_option( Constants::OPTION_SETTINGS, array() );
		$options             = is_array( $options ) ? $options : array();
		$delete_on_uninstall = in_array(
			$options['delete_data_on_uninstall'] ?? false,
			array( true, 1, '1' ),
			true
		);
		$retention_days      = \RaysLead\Analytics\EventRetention::retention_days();

		$tab = isset( $_GET['tab'] ) ? \RaysLead\Core\InputValue::query_key( 'tab' ) : 'general';
		if ( ! in_array( $tab, array( 'general', 'diagnostics' ), true ) ) {
			$tab = 'general';
		}

		Layout::page_start();
		?>
		<div class="wrap rayslead-admin-page rayslead-settings">
			<div class="rayslead-settings-hero">
				<span class="rayslead-settings-eyebrow"><?php esc_html_e( 'SITE MANAGEMENT', 'rays-lead-capture' ); ?></span>
				<h1><?php esc_html_e( 'RLC Settings', 'rays-lead-capture' ); ?></h1>
			<p><?php esc_html_e( 'Site-wide administration and system diagnostics. Individual campaign options stay in the Campaign Builder.', 'rays-lead-capture' ); ?></p>
			</div>

			<nav class="nav-tab-wrapper rayslead-settings-tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'rays-lead-capture' ); ?>">
				<a class="nav-tab <?php echo esc_attr( 'general' === $tab ? 'nav-tab-active' : '' ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-settings&tab=general' ) ); ?>">
					<?php esc_html_e( 'General', 'rays-lead-capture' ); ?>
				</a>
				<a class="nav-tab <?php echo esc_attr( 'diagnostics' === $tab ? 'nav-tab-active' : '' ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-settings&tab=diagnostics' ) ); ?>">
					<?php esc_html_e( 'Diagnostics', 'rays-lead-capture' ); ?>
				</a>
			</nav>

			<?php if ( 'general' === $tab ) : ?>
				<?php if ( $saved ) : ?>
					<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'rays-lead-capture' ); ?></p></div>
				<?php endif; ?>

				<section class="rayslead-settings-panel">
				<h2><?php esc_html_e( 'Data preservation', 'rays-lead-capture' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-settings&tab=general' ) ); ?>">
					<?php wp_nonce_field( 'rayslead_save_general_settings' ); ?>
					<label>
						<input type="checkbox" name="rayslead_delete_data_on_uninstall" value="1" <?php checked( $delete_on_uninstall ); ?>>
						<?php esc_html_e( 'Delete RLC campaign data and settings when the plugin is uninstalled', 'rays-lead-capture' ); ?>
					</label>
					<p class="description">
						<?php esc_html_e( 'Off by default. Deactivation does not delete data. If enabled, uninstall permanently removes RLC campaign and event tables and its known settings. Make a backup before uninstalling.', 'rays-lead-capture' ); ?>
					</p>
					<h3><?php esc_html_e( 'Analytics event retention', 'rays-lead-capture' ); ?></h3>
					<label for="rayslead_event_retention_days"><?php esc_html_e( 'Delete analytics events older than:', 'rays-lead-capture' ); ?></label>
					<select id="rayslead_event_retention_days" name="rayslead_event_retention_days">
						<option value="0" <?php selected( $retention_days, 0 ); ?>><?php esc_html_e( 'Never (keep existing data)', 'rays-lead-capture' ); ?></option>
						<option value="30" <?php selected( $retention_days, 30 ); ?>><?php esc_html_e( '30 days', 'rays-lead-capture' ); ?></option>
						<option value="90" <?php selected( $retention_days, 90 ); ?>><?php esc_html_e( '90 days', 'rays-lead-capture' ); ?></option>
						<option value="180" <?php selected( $retention_days, 180 ); ?>><?php esc_html_e( '180 days', 'rays-lead-capture' ); ?></option>
						<option value="365" <?php selected( $retention_days, 365 ); ?>><?php esc_html_e( '365 days', 'rays-lead-capture' ); ?></option>
						<option value="730" <?php selected( $retention_days, 730 ); ?>><?php esc_html_e( '730 days', 'rays-lead-capture' ); ?></option>
					</select>
					<p class="description">
						<?php esc_html_e( 'Off by default. When enabled, WordPress runs a daily bounded cleanup of old event records. Historical analytics totals will decrease as old events are deleted. WordPress cron depends on site traffic or an external cron runner.', 'rays-lead-capture' ); ?>
					</p>
					<?php submit_button( __( 'Save Settings', 'rays-lead-capture' ), 'primary', 'rayslead_save_general' ); ?>
				</form>
				</section>
				<section class="rayslead-settings-panel">
				<h2><?php esc_html_e( 'Administration permissions', 'rays-lead-capture' ); ?></h2>
				<p><?php esc_html_e( 'RLC management pages require the WordPress manage_options capability (normally administrators). Role editing is not enabled in this release.', 'rays-lead-capture' ); ?></p>
				</section>
			<?php else : ?>
				<?php self::render_diagnostics(); ?>
			<?php endif; ?>
		</div>
		<?php
		Layout::page_end();
	}

	/**
	 * Report style registration, optional packs, and tracking-table health.
	 *
	 * @return void
	 */
	private static function render_diagnostics(): void {
		global $wpdb;

		if ( ! $wpdb instanceof \wpdb ) {
			wp_die( esc_html__( 'WordPress database is unavailable.', 'rays-lead-capture' ) );
		}

		$registered      = TemplateManager::styles()->all();
		$missing         = array();
		$backgrounds     = 0;
		$seasonal        = 0;
		$seasonal_images = 0;

		$industry = 0;

		$industry_images = 0;

		foreach ( $registered as $slug => $style ) {
			$file = ltrim( wp_normalize_path( $style['file'] ), '/' );

			if ( '' === $file || false !== strpos( $file, '..' ) || '.css' !== strtolower( substr( $file, -4 ) ) || ! is_file( RAYSLEAD_PLUGIN_PATH . 'assets/templates/styles/' . $file ) ) {
				$missing[] = sanitize_key( (string) $slug );
				continue;
			}

			$is_seasonal = 0 === strpos( $file, 'seasonal/' ) || 0 === strpos( $file, 'industries/academics/' );

			$is_industry = 0 === strpos( $file, 'industries/' );
			if ( $is_seasonal ) {
				++$seasonal;
			}
			if ( $is_industry ) {
				++$industry;
			}

			$background = apply_filters( 'rayslead_theme_background', '', sanitize_key( (string) $slug ) );
			if ( is_array( $background ) && ! empty( $background['url'] ) && esc_url_raw( \RaysLead\Core\InputValue::text( $background['url'] ) ) ) {
				++$backgrounds;
				if ( $is_seasonal ) {
					++$seasonal_images;
				}
				if ( $is_industry ) {
					++$industry_images;
				}
			}
		}

		$installed_plugins = get_option( 'active_plugins', array() );
		$seasons_active    = is_array( $installed_plugins ) && in_array( 'rlc-graphics-pack-seasons/rlc-graphics-pack-seasons.php', $installed_plugins, true );
		if ( is_multisite() && ! $seasons_active ) {
			$network_plugins = get_site_option( 'active_sitewide_plugins', array() );
			$seasons_active  = is_array( $network_plugins ) && isset( $network_plugins['rlc-graphics-pack-seasons/rlc-graphics-pack-seasons.php'] );
		}

		$industries_active = is_array( $installed_plugins ) && in_array( 'rlc-graphics-pack-industries/rlc-graphics-pack-industries.php', $installed_plugins, true );
		if ( is_multisite() && ! $industries_active ) {
			$network_plugins   = get_site_option( 'active_sitewide_plugins', array() );
			$industries_active = is_array( $network_plugins ) && isset( $network_plugins['rlc-graphics-pack-industries/rlc-graphics-pack-industries.php'] );
		}

		$campaign_table = $wpdb->prefix . Constants::TABLE_CAMPAIGNS;
		$events_table   = $wpdb->prefix . Constants::TABLE_EVENTS;
		$campaign_ok    = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $campaign_table ) ) ) === $campaign_table; // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Uncached schema lookup is required for accurate plugin diagnostics.
		$events_ok      = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $events_table ) ) ) === $events_table; // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Uncached schema lookup is required for accurate plugin diagnostics.
		?>
		<section class="rayslead-settings-panel">
		<h2><?php esc_html_e( 'System diagnostics', 'rays-lead-capture' ); ?></h2>
		<p><?php esc_html_e( 'This page checks installed assets and database tables. It does not modify campaign data.', 'rays-lead-capture' ); ?></p>
		<table class="widefat striped" style="max-width:850px">
			<tbody>
				<tr><th scope="row"><?php esc_html_e( 'RLC version', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( RAYSLEAD_VERSION ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Registered styles', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( number_format_i18n( count( $registered ) ) ); ?></td></tr>

				<tr><th scope="row"><?php esc_html_e( 'Seasons graphics pack', 'rays-lead-capture' ); ?></th><td><?php echo $seasons_active ? esc_html__( 'Active', 'rays-lead-capture' ) : esc_html__( 'Not active', 'rays-lead-capture' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Registered seasonal style files', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( number_format_i18n( $seasonal ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Seasonal backgrounds resolved', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( number_format_i18n( $seasonal_images ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Industries graphics pack', 'rays-lead-capture' ); ?></th><td><?php echo $industries_active ? esc_html__( 'Active', 'rays-lead-capture' ) : esc_html__( 'Not active', 'rays-lead-capture' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Registered industry style files', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( number_format_i18n( $industry ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Industry backgrounds resolved', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( number_format_i18n( $industry_images ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'All backgrounds resolved', 'rays-lead-capture' ); ?></th><td><?php echo esc_html( number_format_i18n( $backgrounds ) ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Campaign database table', 'rays-lead-capture' ); ?></th><td><?php echo $campaign_ok ? esc_html__( 'Present', 'rays-lead-capture' ) : esc_html__( 'Missing', 'rays-lead-capture' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Events database table', 'rays-lead-capture' ); ?></th><td><?php echo $events_ok ? esc_html__( 'Present', 'rays-lead-capture' ) : esc_html__( 'Missing', 'rays-lead-capture' ); ?></td></tr>
			</tbody>
		</table>
		<?php if ( $missing ) : ?>
			<h3><?php esc_html_e( 'Missing stylesheet IDs', 'rays-lead-capture' ); ?></h3>
			<p><?php echo esc_html( implode( ', ', array_slice( $missing, 0, 30 ) ) ); ?></p>
			<?php if ( count( $missing ) > 30 ) : ?>
				<p><?php esc_html_e( 'Showing the first 30 missing styles.', 'rays-lead-capture' ); ?></p>
			<?php endif; ?>
		<?php endif; ?>
		<p class="description"><?php esc_html_e( 'Background counts reflect image URLs supplied by active providers. They do not confirm browser access to those URLs.', 'rays-lead-capture' ); ?></p>
		</section>
		<?php
	}
}
