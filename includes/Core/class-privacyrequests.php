<?php
/**
 * Administrative privacy requests for analytics visitor identifiers.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Provides a manually verified UUID-based analytics export and erasure workflow.
 *
 * A UUID is not an email address. Administrators must independently verify that
 * the requester controls the identifier before using these actions.
 */
final class PrivacyRequests {

	/**
	 * Maximum exported rows per CSV page.
	 */
	const EXPORT_PAGE_SIZE = 1000;

	/**
	 * Register tools menu and authenticated form handlers.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_post_rayslead_privacy_export', array( __CLASS__, 'export' ) );
		add_action( 'admin_post_rayslead_privacy_erase', array( __CLASS__, 'erase' ) );
	}

	/**
	 * Register the privacy management page.
	 *
	 * @return void
	 */
	public static function register_menu(): void {
		add_management_page(
			__( 'Ray\'s Lead Capture Privacy', 'rays-lead-capture' ),
			__( 'Ray\'s Lead Capture Privacy', 'rays-lead-capture' ),
			Constants::CAPABILITY_MANAGE,
			'rayslead-privacy',
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Render admin-only privacy request form.
	 *
	 * @return void
	 */
	public static function render(): void {
		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {
			wp_die( esc_html__( 'You are not permitted to access this page.', 'rays-lead-capture' ), '', array( 'response' => 403 ) );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin notice; output is selected from a fixed allowlist.
		$notice = isset( $_GET['rayslead_privacy_notice'] ) && is_string( $_GET['rayslead_privacy_notice'] )
			? sanitize_key( wp_unslash( $_GET['rayslead_privacy_notice'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only notice, sanitized then compared with a literal.
			: '';

		echo '<div class="wrap"><h1>' . esc_html__( 'Ray\'s Lead Capture — Analytics Privacy', 'rays-lead-capture' ) . '</h1>';
		echo '<p>' . esc_html__( 'Analytics records are associated with visitor UUIDs, not email addresses. Independently verify the requester\'s entitlement to this UUID before exporting or deleting records. These actions do not affect third-party form submissions.', 'rays-lead-capture' ) . '</p>';
		if ( 'erased' === $notice ) {
			echo '<div class="notice notice-success"><p>' . esc_html__( 'Records for the supplied identifier were erased. A count is not displayed to avoid disclosing whether the identifier existed.', 'rays-lead-capture' ) . '</p></div>';
		}

		foreach ( array( 'export', 'erase' ) as $action ) {
			$is_erase = 'erase' === $action;
			echo '<hr/><h2>' . esc_html( $is_erase ? __( 'Erase analytics records', 'rays-lead-capture' ) : __( 'Export analytics records', 'rays-lead-capture' ) ) . '</h2>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			echo '<input type="hidden" name="action" value="' . esc_attr( 'rayslead_privacy_' . $action ) . '"/>';
			wp_nonce_field( 'rayslead_privacy_' . $action );
			echo '<p><label for="' . esc_attr( 'rayslead-' . $action . '-uuid' ) . '">' . esc_html__( 'Visitor UUID (version 4)', 'rays-lead-capture' ) . '</label> ';
			echo '<input required type="text" maxlength="36" size="40" name="visitor_uuid" id="' . esc_attr( 'rayslead-' . $action . '-uuid' ) . '" autocomplete="off" pattern="[0-9a-fA-F-]{36}"/></p>';
			if ( ! $is_erase ) {
				echo '<p><label for="rayslead-export-page">' . esc_html__( 'CSV page (1,000 records per page)', 'rays-lead-capture' ) . '</label> ';
				echo '<input id="rayslead-export-page" name="export_page" type="number" min="1" max="1000000" value="1"/></p>';
			}
			echo '<p><label><input required type="checkbox" name="verified" value="1"/> ' .
				esc_html__( 'I have independently verified that the requester is entitled to access or erase records associated with this identifier.', 'rays-lead-capture' ) .
				'</label></p>';
			if ( $is_erase ) {
				echo '<p>' . esc_html__( 'Warning: erasure is permanent and affects all analytics events for this visitor UUID.', 'rays-lead-capture' ) . '</p>';
			}
			submit_button(
				$is_erase ? __( 'Permanently erase records', 'rays-lead-capture' ) : __( 'Download CSV page', 'rays-lead-capture' ),
				$is_erase ? 'delete' : 'secondary'
			);
			echo '</form>';
		}

		echo '</div>';
	}

	/**
	 * Validate capability, intent, CSRF token, and the original visitor ID.
	 *
	 * @param string $action Export or erase.
	 * @return string Verified canonical UUID.
	 */
	private static function validated_uuid( string $action ): string {
		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {
			wp_die( esc_html__( 'Permission denied.', 'rays-lead-capture' ), '', array( 'response' => 403 ) );
		}

		check_admin_referer( 'rayslead_privacy_' . $action );

		if (
			! isset( $_POST['verified'] )
			|| ! is_string( $_POST['verified'] )
			|| '1' !== wp_unslash( $_POST['verified'] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Strict comparison of original checkbox value after capability and action nonce checks.
		) {
			wp_die( esc_html__( 'Verify the requester before continuing.', 'rays-lead-capture' ), '', array( 'response' => 400 ) );
		}

		if ( ! isset( $_POST['visitor_uuid'] ) || ! is_string( $_POST['visitor_uuid'] ) ) {
			wp_die( esc_html__( 'A valid visitor UUID is required.', 'rays-lead-capture' ), '', array( 'response' => 400 ) );
		}

		$uuid = wp_unslash( $_POST['visitor_uuid'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Original UUID must match UUIDv4 exactly, then lowercased; no lossy sanitizer allowed.
		if ( 36 !== strlen( $uuid ) || ! wp_is_uuid( $uuid, 4 ) ) {
			wp_die( esc_html__( 'A valid version 4 visitor UUID is required.', 'rays-lead-capture' ), '', array( 'response' => 400 ) );
		}

		return strtolower( $uuid );
	}

	/**
	 * Export one bounded, consistently ordered page of analytics records.
	 *
	 * @return void
	 */
	public static function export(): void {
		$uuid = self::validated_uuid( 'export' );

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce/capability verified by validated_uuid; strict decimal bounds checked below.
		$page = isset( $_POST['export_page'] ) && is_string( $_POST['export_page'] )
			? wp_unslash( $_POST['export_page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce verified in validated_uuid; reject noncanonical numeric values before casting.
			: '1';

		if (
			! preg_match( '/^[1-9][0-9]{0,6}$/D', $page )
			|| (int) $page > 1000000
		) {
			wp_die( esc_html__( 'Invalid export page.', 'rays-lead-capture' ), '', array( 'response' => 400 ) );
		}

		$offset = ( (int) $page - 1 ) * self::EXPORT_PAGE_SIZE;

		global $wpdb;
		/**
		 * WordPress database connection.
		 *
		 * @var \wpdb $wpdb
		 */
		$table = $wpdb->prefix . Constants::TABLE_EVENTS;

		// The query uses %i for the trusted table identifier (WordPress 6.2+).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Privacy export is user-specific, bounded, noncached and must reflect current erasure state.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT id, campaign_id, event_type, visitor_id, page_url, created_at FROM %i WHERE visitor_id = %s ORDER BY id ASC LIMIT %d OFFSET %d',
				$table,
				$uuid,
				self::EXPORT_PAGE_SIZE,
				$offset
			),
			ARRAY_A
		);

		if ( ! is_array( $rows ) ) {
			wp_die( esc_html__( 'Unable to export analytics records.', 'rays-lead-capture' ), '', array( 'response' => 500 ) );
		}

		if ( headers_sent() ) {
			wp_die( esc_html__( 'Export headers have already been sent.', 'rays-lead-capture' ), '', array( 'response' => 500 ) );
		}

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="rayslead-analytics-page-' . (int) $page . '.csv"' );
		header( 'X-Content-Type-Options: nosniff' );

		$stream = fopen( 'php://output', 'w' );
		if ( false === $stream ) {
			exit;
		}

		fputcsv( $stream, array( 'id', 'campaign_id', 'event_type', 'visitor_id', 'page_url', 'created_at' ) );
		foreach ( $rows as $row ) {
			$values = array();
			foreach ( array( 'id', 'campaign_id', 'event_type', 'visitor_id', 'page_url', 'created_at' ) as $key ) {
				$field = $row[ $key ] ?? null;
				$value = is_scalar( $field ) ? (string) $field : '';
				// Prevent spreadsheet formula interpretation when opening the CSV.
				if ( preg_match( '/^[\x00-\x20]*[=+\-@]/', $value ) ) {
					$value = "'" . $value;
				}
				$values[] = $value;
			}
			fputcsv( $stream, $values );
		}
		fclose( $stream ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Closing the php://output CSV stream; WP_Filesystem is not appropriate for an HTTP response.
		exit;
	}

	/**
	 * Permanently erase all analytics events for a verified visitor UUID.
	 *
	 * @return void
	 */
	public static function erase(): void {
		$uuid = self::validated_uuid( 'erase' );

		global $wpdb;
		/**
		 * WordPress database connection.
		 *
		 * @var \wpdb $wpdb
		 */
		$table = $wpdb->prefix . Constants::TABLE_EVENTS;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Privacy erasure must immediately delete UUID-scoped rows; this is a write, not a cacheable query.
		$deleted = $wpdb->delete( $table, array( 'visitor_id' => $uuid ), array( '%s' ) );
		if ( false === $deleted ) {
			wp_die( esc_html__( 'Could not erase analytics records.', 'rays-lead-capture' ), '', array( 'response' => 500 ) );
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'                    => 'rayslead-privacy',
					'rayslead_privacy_notice' => 'erased',
				),
				admin_url( 'tools.php' )
			)
		);
		exit;
	}
}
