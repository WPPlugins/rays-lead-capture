<?php
/**
 * Campaign Editor footer.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the Campaign Editor footer actions.
 */
final class CampaignEditorFooter {

	/**
	 * Render the editor footer.
	 *
	 * @return void
	 */
	public static function render(): void {

		?>

		<div class="rayslead-editor-footer-actions">

			<button
				type="submit"
				name="rayslead-save-campaign"
				class="rayslead-btn-primary"
			>
				<?php
				esc_html_e(
					'Save Campaign',
					'rays-lead-capture'
				);
				?>
			</button>

		</div>

		<?php
	}
}
