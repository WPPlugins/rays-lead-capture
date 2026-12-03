<?php
/**
 * Dashboard page.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Admin\Layout\Layout;
use RaysLead\Analytics\EventRepository;
use RaysLead\Analytics\Metrics;
use RaysLead\Campaigns\CampaignRepository;

defined( 'ABSPATH' ) || exit;

/**
 * Dashboard page.
 */
class Dashboard {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private $campaign_repository;

	/**
	 * Metrics service.
	 *
	 * @var Metrics
	 */
	private $metrics;

	/**
	 * Constructor.
	 */
	public function __construct() {

		$this->campaign_repository = new CampaignRepository();

		$this->metrics = new Metrics(
			new EventRepository()
		);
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

		$campaigns          = $this->campaign_repository->get_all();
		$display_campaigns  = array_slice( $campaigns, 0, 10 );
		$campaign_summaries = $this->metrics->get_campaign_summaries(
			array_map(
				static function ( $campaign ): int {
					return (int) $campaign->id;
				},
				$display_campaigns
			)
		);

		$summary = $this->metrics->get_global_summary();

		Layout::page_start();

		?>

		<div class="wrap rayslead-admin-page rayslead-admin-dashboard">

			<div class="rayslead-page-header">

				<h1 class="rayslead-page-title">
					<?php esc_html_e( 'Dashboard', 'rays-lead-capture' ); ?>
				</h1>

			</div>

			<div class="rayslead-dashboard-grid">

				<div class="rayslead-card">
					<div class="rayslead-card-inner">

						<h2>
							<span class="dashicons dashicons-screenoptions rayslead-stat-icon" aria-hidden="true"></span>
							<?php
							esc_html_e(
								'Total Campaigns',
								'rays-lead-capture'
							);
							?>
						</h2>

						<p class="rayslead-stat-value">
							<?php echo esc_html( (string) count( $campaigns ) ); ?>
						</p>

					</div>
				</div>

				<div class="rayslead-card">
					<div class="rayslead-card-inner">

						<h2>
							<span class="dashicons dashicons-visibility rayslead-stat-icon" aria-hidden="true"></span>
							<?php
							esc_html_e(
								'Total Views',
								'rays-lead-capture'
							);
							?>
						</h2>

						<p class="rayslead-stat-value">
							<?php echo esc_html( \RaysLead\Core\InputValue::text( $summary['views'] ) ); ?>
						</p>

					</div>
				</div>

				<div class="rayslead-card">
					<div class="rayslead-card-inner">

						<h2>
							<span class="dashicons dashicons-groups rayslead-stat-icon" aria-hidden="true"></span><?php esc_html_e( 'Unique Visitors', 'rays-lead-capture' ); ?></h2>

						<p class="rayslead-stat-value">
							<?php echo esc_html( \RaysLead\Core\InputValue::text( $summary['unique_visitors'] ) ); ?>
						</p>

					</div>
				</div>

				<div class="rayslead-card">
					<div class="rayslead-card-inner">

						<h2>
							<span class="dashicons dashicons-businessperson rayslead-stat-icon" aria-hidden="true"></span>
							<?php
							esc_html_e(
								'Total Leads',
								'rays-lead-capture'
							);
							?>
						</h2>

						<p class="rayslead-stat-value">
							<?php echo esc_html( \RaysLead\Core\InputValue::text( $summary['submissions'] ) ); ?>
						</p>

					</div>
				</div>

				<div class="rayslead-card">
					<div class="rayslead-card-inner">

						<h2>
							<span class="dashicons dashicons-external rayslead-stat-icon" aria-hidden="true"></span><?php esc_html_e( 'CTA Redirects', 'rays-lead-capture' ); ?></h2>

						<p class="rayslead-stat-value">
							<?php echo esc_html( number_format_i18n( \RaysLead\Core\InputValue::integer( $summary['redirects'] ) ) ); ?>
						</p>

					</div>
				</div>

				<div class="rayslead-card">
					<div class="rayslead-card-inner">

						<h2>
							<span class="dashicons dashicons-chart-line rayslead-stat-icon" aria-hidden="true"></span>
							<?php
							esc_html_e(
								'Conversion Rate',
								'rays-lead-capture'
							);
							?>
						</h2>

						<p class="rayslead-stat-value">
							<?php
							echo esc_html(
								number_format_i18n(
									\RaysLead\Core\InputValue::decimal( $summary['conversion_rate'] ?? 0 ),
									2
								)
							);
							?>
							%
						</p>

					</div>
				</div>

			</div>

			<div class="rayslead-card">

				<div class="rayslead-card-inner">

					<h2>
						<?php
						esc_html_e(
							'Recent Campaigns',
							'rays-lead-capture'
						);
						?>
					</h2>

					<?php if ( empty( $campaigns ) ) : ?>

						<p>
							<?php
							esc_html_e(
								'No campaigns found.',
								'rays-lead-capture'
							);
							?>
						</p>

					<?php else : ?>

						<div class="rayslead-responsive-table" role="region" aria-label="<?php echo esc_attr__( 'Recent Campaigns', 'rays-lead-capture' ); ?>" tabindex="0">
							<table class="widefat striped">

							<thead>
								<tr>

									<th>
										<?php
										esc_html_e(
											'Campaign',
											'rays-lead-capture'
										);
										?>
									</th>

									<th>
										<?php
										esc_html_e(
											'Status',
											'rays-lead-capture'
										);
										?>
									</th>

									<th>
										<?php esc_html_e( 'Views', 'rays-lead-capture' ); ?>
									</th>

									<th>
										<?php esc_html_e( 'Unique Visitors', 'rays-lead-capture' ); ?>
									</th>

									<th>
										<?php esc_html_e( 'Leads', 'rays-lead-capture' ); ?>
									</th>

									<th>
										<?php
										esc_html_e(
											'Created',
											'rays-lead-capture'
										);
										?>
									</th>

								</tr>
							</thead>

							<tbody>

								<?php foreach ( $display_campaigns as $campaign ) : ?>

									<?php
									$campaign_metrics  = $campaign_summaries[ (int) $campaign->id ];
									$campaign_edit_url = add_query_arg(
										array(
											'page'        => 'rayslead-campaign-editor',
											'campaign_id' => (int) $campaign->id,
										),
										admin_url( 'admin.php' )
									);
									?>

									<tr>

										<td>
											<a href="<?php echo esc_url( $campaign_edit_url ); ?>">
												<?php echo esc_html( $campaign->name ); ?>
											</a>
										</td>

										<td>
											<?php
											echo esc_html(
												ucfirst(
													$campaign->status
												)
											);
											?>
										</td>

										<td><?php echo esc_html( \RaysLead\Core\InputValue::text( $campaign_metrics['views'] ) ); ?></td>
										<td><?php echo esc_html( \RaysLead\Core\InputValue::text( $campaign_metrics['unique_visitors'] ) ); ?></td>
									<td><?php echo esc_html( \RaysLead\Core\InputValue::text( $campaign_metrics['submissions'] ) ); ?></td>

										<td>
											<?php
											echo esc_html(
												$campaign->created_at ?? ''
											);
											?>
										</td>

									</tr>

								<?php endforeach; ?>

							</tbody>

						</table>
						</div>

					<?php endif; ?>

				</div>

			</div>

			<?php ( new AboutUs() )->render_embedded(); ?>



		</div>

		<?php

		Layout::page_end();
	}
}