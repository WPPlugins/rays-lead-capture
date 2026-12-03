<?php
/**
 * Admin notices.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Admin notices handler.
 */
class AdminNotices {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		/*
		 * Notices are rendered explicitly by the relevant
		 * plugin admin page so they remain inside the
		 * branded Rays Lead Capture admin layout.
		 */
	}

	/**
	 * Render admin notice.
	 *
	 * @return void
	 */
	public static function render(): void {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
		if ( empty( $_GET['rayslead_notice'] ) ) {
			return;
		}

		$type    = \RaysLead\Core\InputValue::query_key( 'rayslead_notice' );
		$message = \RaysLead\Core\InputValue::query_text( 'rayslead_message' );

		if ( '' === $message ) {
			return;
		}

		$class = 'notice notice-info';

		if ( 'success' === $type ) {
			$class = 'notice notice-success is-dismissible';
		} elseif ( 'error' === $type ) {
			$class = 'notice notice-error is-dismissible';
		} elseif ( 'warning' === $type ) {
			$class = 'notice notice-warning is-dismissible';
		}

		?>

		<div class="<?php echo esc_attr( $class ); ?>">
			<p>
				<?php echo esc_html( $message ); ?>
			</p>
		</div>

		<?php
	}
}
