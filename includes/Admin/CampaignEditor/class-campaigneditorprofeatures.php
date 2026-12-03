<?php
/**
 * Campaign Editor Pro Features section.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the informational Pro Features section in the Campaign Editor.
 *
 * The controls in this section are intentionally disabled. They currently
 * communicate additional product capabilities without participating in
 * campaign persistence or validation.
 */
final class CampaignEditorProFeatures {

	/**
	 * Render the Pro Features editor card.
	 *
	 * @return void
	 */
	public static function render(): void {

		?>

		<div class="rayslead-card rayslead-pro-features">

			<h2>
				<?php
				esc_html_e(
					'Pro Features',
					'rays-lead-capture'
				);
				?>
			</h2>

			<p class="description">
				<?php
				esc_html_e(
					'Pro options are shown for product visibility and are disabled in the Free edition.',
					'rays-lead-capture'
				);
				?>
			</p>

			<div class="rayslead-pro-grid">

				<?php
				/*
				 * Display-type capabilities.
				 *
				 * These controls remain disabled until the related campaign
				 * types are implemented and connected to campaign persistence.
				 */
				?>
				<label>

					<span>
						<?php
						esc_html_e(
							'Display Types',
							'rays-lead-capture'
						);
						?>
					</span>

					<select disabled>
						<option>
							<?php
							esc_html_e(
								'Slide-In Left — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Slide-In Right — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Floating Bar Top — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Floating Bar Bottom — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Fullscreen Overlay — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Welcome Mat — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Sticky Sidebar — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Content Locker — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Scroll Box Popup — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
					</select>

				</label>

				<?php
				/*
				 * Advanced campaign trigger capabilities.
				 */
				?>
				<label>

					<span>
						<?php
						esc_html_e(
							'Triggers',
							'rays-lead-capture'
						);
						?>
					</span>

					<select disabled>
						<option>
							<?php
							esc_html_e(
								'Exit Intent — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Scroll Percentage — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Inactivity Timer — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Click Trigger — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
					</select>

				</label>

				<?php
				/*
				 * Advanced targeting capabilities.
				 */
				?>
				<label>

					<span>
						<?php
						esc_html_e(
							'Targeting',
							'rays-lead-capture'
						);
						?>
					</span>

					<select disabled>
						<option>
							<?php
							esc_html_e(
								'Specific Posts — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Specific Pages — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Categories — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Tags — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Devices — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Logged-In Users — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Referrer URL — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
					</select>

				</label>

				<?php
				/*
				 * Advanced reporting capabilities.
				 */
				?>
				<label>

					<span>
						<?php
						esc_html_e(
							'Analytics',
							'rays-lead-capture'
						);
						?>
					</span>

					<select disabled>
						<option>
							<?php
							esc_html_e(
								'Date Range Reports — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'A/B Testing — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Top Campaign Reports — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'CSV Export — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
					</select>

				</label>

				<?php
				/*
				 * External marketing and automation integrations.
				 */
				?>
				<label>

					<span>
						<?php
						esc_html_e(
							'Integrations',
							'rays-lead-capture'
						);
						?>
					</span>

					<select disabled>
						<option>
							<?php
							esc_html_e(
								'Mailchimp — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'ActiveCampaign — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'ConvertKit — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'HubSpot — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
						<option>
							<?php
							esc_html_e(
								'Webhooks — Pro',
								'rays-lead-capture'
							);
							?>
						</option>
					</select>

				</label>

			</div>

		</div>

		<?php
	}
}
