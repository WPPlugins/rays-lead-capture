<?php
/**
 * Campaign Editor header.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the Campaign Editor header and primary save action.
 */
final class CampaignEditorHeader {

	/**
	 * Render the editor header.
	 *
	 * @param CampaignEditorState $state Current editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {

		$campaign_id = $state->get_campaign_id();
		$name        = $state->get_name();

		?>

		<div class="rayslead-editor-header">

			<div class="rayslead-editor-title">

				<span class="rayslead-editor-label">
					<?php
					echo esc_html(
						$campaign_id > 0
							? __( 'Editing Campaign', 'rays-lead-capture' )
							: __( 'Adding Campaign', 'rays-lead-capture' )
					);
					?>
				</span>

				<input
					type="text"
					name="name"
					value="<?php echo esc_attr( $name ); ?>"
					class="rayslead-editor-name"
					placeholder="<?php esc_attr_e( 'Campaign Name', 'rays-lead-capture' ); ?>"
					required
				/>

			</div>

			<div class="rayslead-editor-actions">

				<button
					type="submit"
					name="rayslead-save-campaign"
					class="rayslead-btn-primary"
				>
					<?php esc_html_e( 'Save Campaign', 'rays-lead-capture' ); ?>
				</button>
			
				<button
					type="button"
					class="rayslead-btn-primary rayslead-builder-fullscreen-toggle"
					data-rayslead-fullscreen-toggle
					aria-pressed="false"
					data-enter-label="<?php esc_attr_e( 'Enter Fullscreen', 'rays-lead-capture' ); ?>"
					data-exit-label="<?php esc_attr_e( 'Exit Fullscreen', 'rays-lead-capture' ); ?>"
				>
					<?php esc_html_e( 'Enter Fullscreen', 'rays-lead-capture' ); ?>
				</button>
			
			</div>

		</div>

		<?php
	}
}
