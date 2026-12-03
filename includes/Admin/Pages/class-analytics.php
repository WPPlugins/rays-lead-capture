<?php
/**
 * Analytics page.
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
 * Analytics page.
 */
class Analytics {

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
	 * Render analytics page.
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

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
		$campaign_id = isset( $_GET['campaign_id'] )
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
			? \RaysLead\Core\InputValue::query_integer( 'campaign_id' ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- InputValue normalizes the unslashed value before core sanitization; array IDs are converted individually.
			: 0;

		$campaigns          = $this->campaign_repository->get_all();
		$campaign_summaries = $this->metrics->get_campaign_summaries(
			array_map(
				static function ( $campaign ): int {
					return (int) $campaign->id;
				},
				$campaigns
			)
		);
		$summary            = $campaign_id > 0
			? $this->metrics->get_campaign_summary( $campaign_id )
			: $this->metrics->get_global_summary();

		Layout::page_start();

		?>

		<div class="wrap rayslead-admin-page">

			<div class="rayslead-page-header">

				<h1 class="rayslead-page-title">
					<?php
					echo esc_html(
						$campaign_id > 0
							? sprintf(
								/* translators: %d: campaign ID */
								__( 'Campaign Analytics #%d', 'rays-lead-capture' ),
								$campaign_id
							)
							: __( 'Analytics', 'rays-lead-capture' )
					);
					?>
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
							'Campaign Performance',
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

						<div class="rayslead-responsive-table" role="region" aria-label="<?php echo esc_attr__( 'Campaign Performance', 'rays-lead-capture' ); ?>" tabindex="0">
							<table class="widefat striped">

							<thead>

								<tr>

									<th>
										<?php esc_html_e( 'Campaign', 'rays-lead-capture' ); ?>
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
										<?php esc_html_e( 'CTA Redirects', 'rays-lead-capture' ); ?>
									</th>

									<th>
										<?php esc_html_e( 'Conversion', 'rays-lead-capture' ); ?>
									</th>

								</tr>

							</thead>

							<tbody>

								<?php foreach ( $campaigns as $campaign ) : ?>

									<?php
									$campaign_metrics = $campaign_summaries[ (int) $campaign->id ];
									?>

									<tr>

										<td>
											<?php echo esc_html( $campaign->name ); ?>
										</td>

										<td>
											<?php echo esc_html( \RaysLead\Core\InputValue::text( $campaign_metrics['views'] ) ); ?>
										</td>

									<td>
										<?php echo esc_html( \RaysLead\Core\InputValue::text( $campaign_metrics['unique_visitors'] ) ); ?>
									</td>

										<td>
											<?php echo esc_html( \RaysLead\Core\InputValue::text( $campaign_metrics['submissions'] ) ); ?>
										</td>

										<td>
											<?php echo esc_html( number_format_i18n( \RaysLead\Core\InputValue::integer( $campaign_metrics['redirects'] ) ) ); ?>
										</td>

										<td>
											<?php
											echo esc_html(
												number_format_i18n(
													\RaysLead\Core\InputValue::decimal( $campaign_metrics['conversion_rate'] ?? 0 ),
													2
												)
											);
											?>
											%
										</td>

									</tr>

								<?php endforeach; ?>

							</tbody>

						</table>
						</div>

					<?php endif; ?>

				</div>

			</div>

		</div>

		<?php

		Layout::page_end();
	}
}
