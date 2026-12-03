<?php
/**
 * Campaign Editor notices.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

defined( 'ABSPATH' ) || exit;

/**
 * Renders Campaign Editor success and error notices.
 */
final class CampaignEditorNotices {

	/**
	 * Render Campaign Editor notices.
	 *
	 * Query arguments are populated by CampaignController after processing
	 * the campaign form. They are used only for displaying admin feedback.
	 *
	 * @return void
	 */
	public static function render(): void {
		/*
		 * Display a success notice after a campaign has been saved.
		 */
		// The read-only success flag must be the canonical integer 1.
		if ( 1 === \RaysLead\Core\InputValue::query_integer( 'saved' ) ) {
			?>

			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					esc_html_e(
						'Campaign saved successfully.',
						'rays-lead-capture'
					);
					?>
				</p>
			</div>

			<?php

			return;
		}

		/*
		 * Display a validation or persistence error returned by the
		 * CampaignController.
		 */
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
		if ( ! isset( $_GET['error'] ) ) {
			return;
		}

		$error_message = \RaysLead\Core\InputValue::query_text( 'error' );

		if ( '' === $error_message ) {
			return;
		}

		?>

		<div class="notice notice-error is-dismissible">
			<p>
				<?php echo esc_html( $error_message ); ?>
			</p>
		</div>

		<?php
	}
}
