<?php
/**
 * Campaign editor page.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Admin\CampaignEditor\CampaignEditorBuilder;
use RaysLead\Admin\CampaignEditor\CampaignEditorNotices;
use RaysLead\Admin\CampaignEditor\CampaignEditorState;
use RaysLead\Admin\Layout\Layout;
use RaysLead\Campaigns\CampaignRepository;

defined( 'ABSPATH' ) || exit;

/**
 * Coordinates the Campaign Editor admin page.
 */
final class CampaignEditor {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private CampaignRepository $repository;

	/**
	 * Constructor.
	 *
	 * @param CampaignRepository $repository Campaign repository.
	 */
	public function __construct(
		CampaignRepository $repository
	) {
		$this->repository = $repository;
	}

	/**
	 * Render the Campaign Editor page.
	 *
	 * @return void
	 */
	public function render(): void {
		/*
		 * Restrict access to users who may manage campaigns.
		 */
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__(
					'You do not have permission to access this page.',
					'rays-lead-capture'
				)
			);
		}

		/*
		 * Build the complete Campaign Editor state.
		 *
		 * Campaign lookup, template resolution, campaign-level overrides,
		 * media, design, and popup settings are resolved before any editor
		 * section is rendered.
		 */
		$state = CampaignEditorState::from_request(
			$this->repository
		);

		/*
		 * Resolve the identifiers submitted as hidden form values.
		 *
		 * The remaining Campaign Editor sections read their data directly
		 * from the centralized CampaignEditorState instance.
		 */
		$campaign_id = $state->get_campaign_id();
		$template_id = $state->get_template_id();

		Layout::page_start();

		?>

		<div class="wrap rayslead-admin-page rayslead-campaign-editor">

			<?php
			/*
			 * Render campaign save and validation feedback.
			 */
			CampaignEditorNotices::render();
			?>

			<form
				method="post"
				action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
				class="rayslead-campaign-editor-form"
			>

				<input
					type="hidden"
					name="action"
					value="rayslead_save_campaign"
				/>

				<input
					type="hidden"
					name="campaign_id"
					value="<?php echo esc_attr( (string) $campaign_id ); ?>"
				/>

				<input
					type="hidden"
					name="template_id"
					value="<?php echo esc_attr( $template_id ); ?>"
				/>

							<?php
							/*
							 * Protect campaign save requests against CSRF.
							 */
							wp_nonce_field(
								'rayslead_save_campaign',
								'rayslead_nonce'
							);

							/*
							 * Render the fullscreen Campaign Builder workspace.
							 *
							 * The builder coordinates all campaign customization steps while
							 * the individual section classes remain responsible for their
							 * own controls.
							 */
							CampaignEditorBuilder::render(
								$state
							);
							?>
				
						</form>

		</div>

		<?php

		Layout::page_end();
	}
}
