<?php
/**
 * Campaigns page.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Admin\Layout\Layout;
use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Admin\Tables\CampaignsTable;
use RaysLead\Admin\AdminNotices;

defined( 'ABSPATH' ) || exit;

/**
 * Campaigns page.
 */
class Campaigns {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private $repository;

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
	 * Render page.
	 *
	 * @return void
	 */
	public function render(): void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__(
					'You do not have permission to access this page.',
					'rays-lead-capture'
				)
			);
		}

		$table = new CampaignsTable(
			$this->repository
		);

		$table->prepare_items();
		wp_enqueue_script(
			'rayslead-campaign-delete-confirm',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-delete-confirm.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);
		wp_enqueue_style(
			'rayslead-campaign-delete-dialog',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/campaign-delete-dialog.css',
			array(),
			RAYSLEAD_VERSION
		);

		wp_localize_script(
			'rayslead-campaign-delete-confirm',
			'raysleadDeleteConfirm',
			array(
				'title'        => __( 'Delete Permanently?', 'rays-lead-capture' ),
				'message'      => __( 'Permanently delete the selected trashed campaign(s) and their RLC analytics events? This action cannot be undone.', 'rays-lead-capture' ),
				'preservation' => __( 'Submissions stored by external form plugins will not be deleted.', 'rays-lead-capture' ),
				'confirm'      => __( 'Delete Permanently', 'rays-lead-capture' ),
				'cancel'       => __( 'Cancel', 'rays-lead-capture' ),
				'close'        => __( 'Close dialog', 'rays-lead-capture' ),
			)
		);

		Layout::page_start();

		if (
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
			! empty( $_GET['rayslead_notice'] ) &&
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
			! empty( $_GET['rayslead_message'] )
		) {
			AdminNotices::render();
		}

		?>

		<div class="wrap rayslead-admin-page">

			<div class="rayslead-page-header">

				<h1>
					<?php
					echo esc_html__(
						'Campaigns',
						'rays-lead-capture'
					);
					?>
				</h1>

				<a
					href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-template-library' ) ); ?>"
					class="page-title-action"
				>
					<?php
					esc_html_e(
						'Add New',
						'rays-lead-capture'
					);
					?>
				</a>

			</div>
			
			<?php
			$table->views();
			?>

			<form method="get">

				<input
					type="hidden"
					name="page"
					value="rayslead-campaigns"
				/>

				<?php
				$table->search_box(
					__(
						'Search Campaigns',
						'rays-lead-capture'
					),
					'rayslead-campaign-search'
				);

				$table->display();
				?>
				
				<?php
				wp_nonce_field(
					'bulk-campaigns'
				);
				?>

			</form>

		</div>

		<?php

		Layout::page_end();
	}
}
