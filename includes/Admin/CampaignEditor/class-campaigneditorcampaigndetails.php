<?php
/**
 * Campaign Editor campaign details section.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

/**
 * Renders general campaign configuration controls.
 * This section contains campaign-level settings that are independent of the
 * selected master template, including shortcode integration, redirect URL,
 * targeting, display type, popup behavior, and campaign status.
 */
final class CampaignEditorCampaignDetails {

	/**
	 * Render contextual help beside a settings label.
	 *
	 * The tooltip is populated from a translated, escaped data attribute
	 * by the Campaign Builder settings script.
	 *
	 * @param string $message Contextual help text.
	 * @return void
	 */
	private static function render_help( string $message ): void {
		?>
		<button type="button" class="rayslead-setting-help" data-rayslead-setting-help="<?php echo esc_attr( $message ); ?>" aria-label="<?php esc_attr_e( 'Show field help', 'rays-lead-capture' ); ?>" aria-expanded="false">
			<span aria-hidden="true">?</span>
		</button>
		<?php
	}

	/**
	 * Render the Campaign Details editor card.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {
		/*
		 * Read all required values from the centralized Campaign Editor state

		 * rather than performing additional repository or request lookups.

		 */

		$campaign_id = $state->get_campaign_id();

		$shortcode    = $state->get_shortcode();
		$is_form_mode = '' !== trim( $shortcode );

		$thank_you_url = $state->get_thank_you_url();

		$targeting = $state->get_targeting();

		$display_type = $state->get_display_type();

		$popup_delay = $state->get_popup_delay();

		$close_on_overlay = $state->get_close_on_overlay();

		$show_once = $state->get_show_once();

		$cookie_days = $state->get_cookie_days();

		$status = $state->get_status();

		$cta_action   = $state->get_cta_action();
		$cta_url      = $state->get_cta_url();
		$cta_target   = $state->get_cta_target();
		$cta_selector = $state->get_cta_selector();

		$template = $state->get_template();

		$requires_form = null === $template
			|| in_array(
				'form',
				$template->get_components(),
				true
			);

		?>



		<div class="rayslead-card rayslead-campaign-details">



			<h2>

				<?php

				esc_html_e(
					'Campaign Details',
					'rays-lead-capture'
				);

				?>

			</h2>



			<table class="form-table">



				<tbody>

					<tr>



						<th scope="row">



							<label for="status">

								<?php

								esc_html_e(
									'Status',
									'rays-lead-capture'
								);

								?>

							</label>



						</th>



						<td>



							<select

								id="status"

								name="status"

							>



								<option

									value="<?php echo esc_attr( Constants::STATUS_ACTIVE ); ?>"

									<?php selected( $status, Constants::STATUS_ACTIVE ); ?>

								>

									<?php

									esc_html_e(
										'Active',
										'rays-lead-capture'
									);

									?>

								</option>



								<option

									value="<?php echo esc_attr( Constants::STATUS_DRAFT ); ?>"

									<?php selected( $status, Constants::STATUS_DRAFT ); ?>

								>

									<?php

									esc_html_e(
										'Draft',
										'rays-lead-capture'
									);

									?>

								</option>



							</select>



						</td>



					</tr>



					<?php
					/*
					 * The campaign shortcode can be displayed only after the

					 * campaign has been saved and therefore has a database ID.

					 */

					if ( $campaign_id > 0 ) :

						?>



						<tr>



							<th scope="row">
							<span class="rayslead-setting-label-group">

								<?php

								esc_html_e(
									'Campaign Shortcode',
									'rays-lead-capture'
								);

								?>

							
							<?php self::render_help( __( 'Copy and paste this shortcode anywhere on your site.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



							<td>



								<input

									type="text"

									class="regular-text code"

									readonly

									value="<?php echo esc_attr( sprintf( '[rays_campaign id="%d"]', $campaign_id ) ); ?>"

								/>



							</td>



						</tr>



					<?php endif; ?>



					<tr>



						<th scope="row">
							<span class="rayslead-setting-label-group">



							<label for="shortcode">

								<?php

								esc_html_e(
									'Form Shortcode',
									'rays-lead-capture'
								);

								?>

							</label>



						
							<?php self::render_help( __( 'Paste a form shortcode from any form plugin. This is optional for templates without a form module. Entering a shortcode activates Form Mode: the embedded form replaces the template CTA and hides CTA action settings. Configure the form plugin to redirect to the Conversion Tracking URL after success.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<input

								type="text"

								id="shortcode"

								name="shortcode"

								class="large-text code"

								value="<?php echo esc_attr( $shortcode ); ?>"

							/>



						</td>



					</tr>



					<tr data-rayslead-thank-you-row <?php echo esc_attr( ! $is_form_mode && in_array( $cta_action, array( 'open_url', 'scroll_to_element' ), true ) ? 'hidden' : '' ); ?>>



						<th scope="row">
							<span class="rayslead-setting-label-group">



							<label for="thank_you_url">

								<?php

								esc_html_e(
									'Thank You URL',
									'rays-lead-capture'
								);

								?>

							</label>



						
							<?php self::render_help( __( 'Optional for form-based conversions. Enter an internal or external destination, or leave blank for the default confirmation. This is not used by Open URL or Scroll to Page Element actions.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<input

								type="url"

								id="thank_you_url"

								name="thank_you_url"

								class="regular-text"

								value="<?php echo esc_attr( $thank_you_url ); ?>"



							/>



						</td>



					</tr>



					<?php
					/*
					 * A saved campaign always has a conversion URL, regardless
					 * of whether a final thank-you destination is configured.
					 */
					if ( $campaign_id > 0 ) :
						?>



						<tr>



							<th scope="row">
							<span class="rayslead-setting-label-group">

								<?php

								esc_html_e(
									'Conversion Tracking URL',
									'rays-lead-capture'
								);

								?>

							
							<?php self::render_help( __( 'Paste this URL into any form system\'s redirect-after-success setting. A URL visit is counted as a submission-attributed conversion, but does not independently verify that a form was submitted. CTA clicks are tracked separately.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



							<td>



								<?php
								/*
								 * The campaign ID query argument allows the

								 * conversion handler to associate the visit

								 * with the correct campaign.

								 */

								$conversion_url = \RaysLead\Core\ConversionUrl::build( (int) $campaign_id, 'submission' );

								?>



								<input

									type="text"

									class="large-text code"

									id="rayslead-conversion-url"

									readonly

									value="<?php echo esc_attr( $conversion_url ); ?>"

								/>

								<button type="button" class="button rayslead-copy-shortcode" data-copy-target="#rayslead-conversion-url">
									<?php esc_html_e( 'Copy Conversion URL', 'rays-lead-capture' ); ?>
								</button>



							</td>



						</tr>



					<?php endif; ?>



					<tr>



						<th scope="row">
							<span class="rayslead-setting-label-group">



							<label for="targeting">

								<?php

								esc_html_e(
									'Targeting',
									'rays-lead-capture'
								);

								?>

							</label>



						
							<?php self::render_help( __( 'Shortcode Placement renders only where the campaign shortcode is used. Site Wide renders the active campaign site-wide.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<select

								id="targeting"

								name="targeting"

							>



								<option

									value="<?php echo esc_attr( Constants::TARGET_SHORTCODE ); ?>"

									<?php selected( $targeting, Constants::TARGET_SHORTCODE ); ?>

								>

									<?php

									esc_html_e(
										'Shortcode Placement',
										'rays-lead-capture'
									);

									?>

								</option>



								<option

									value="<?php echo esc_attr( Constants::TARGET_SITE_WIDE ); ?>"

									<?php selected( $targeting, Constants::TARGET_SITE_WIDE ); ?>

								>

									<?php

									esc_html_e(
										'Site Wide',
										'rays-lead-capture'
									);

									?>

								</option>



							</select>



						</td>



					</tr>



					<tr>



						<th scope="row">



							<label for="display_type">

								<?php

								esc_html_e(
									'Display Type',
									'rays-lead-capture'
								);

								?>

							</label>



						</th>



						<td>



							<select

								id="display_type"

								name="display_type"

								data-rayslead-popup-value="<?php echo esc_attr( Constants::DISPLAY_POPUP ); ?>"

							>



								<option

									value="<?php echo esc_attr( Constants::DISPLAY_INLINE ); ?>"

									<?php selected( $display_type, Constants::DISPLAY_INLINE ); ?>

								>

									<?php

									esc_html_e(
										'Inline',
										'rays-lead-capture'
									);

									?>

								</option>



								<option

									value="<?php echo esc_attr( Constants::DISPLAY_POPUP ); ?>"

									<?php selected( $display_type, Constants::DISPLAY_POPUP ); ?>

								>

									<?php

									esc_html_e(
										'Popup',
										'rays-lead-capture'
									);

									?>

								</option>



							</select>



						</td>



					</tr>



					<tr data-rayslead-cta-action-row <?php echo esc_attr( $is_form_mode ? 'hidden' : '' ); ?>>
<th scope="row">
							<span class="rayslead-setting-label-group"><label for="cta_action"><?php esc_html_e( 'CTA Action', 'rays-lead-capture' ); ?></label>
							<?php self::render_help( __( 'Open URL counts a conversion when RLC\'s tracking URL is visited, then opens the CTA destination. Other CTA actions do not count leads. Enter a Form Shortcode to replace the CTA with the form.', 'rays-lead-capture' ) ); ?>

							</span>
</th>
<td><select id="cta_action" name="cta_action" data-rayslead-cta-action>
<option value="none" <?php selected( $cta_action, 'none' ); ?>><?php esc_html_e( 'No Action', 'rays-lead-capture' ); ?></option>
<option value="open_url" <?php selected( $cta_action, 'open_url' ); ?>><?php esc_html_e( 'Open URL', 'rays-lead-capture' ); ?></option>
<option value="close_campaign" <?php selected( $cta_action, 'close_campaign' ); ?>><?php esc_html_e( 'Close Campaign', 'rays-lead-capture' ); ?></option>
<option value="scroll_to_element" <?php selected( $cta_action, 'scroll_to_element' ); ?>><?php esc_html_e( 'Scroll to Page Element', 'rays-lead-capture' ); ?></option>
</select></td></tr>
<tr data-rayslead-cta-setting="open_url" <?php echo esc_attr( $is_form_mode || 'open_url' !== $cta_action ? 'hidden' : '' ); ?>><th scope="row">
							<span class="rayslead-setting-label-group"><label for="cta_url"><?php esc_html_e( 'CTA URL', 'rays-lead-capture' ); ?></label>
							<?php self::render_help( __( 'Destination opened when the CTA is clicked.', 'rays-lead-capture' ) ); ?>

							</span>
</th><td><input type="url" id="cta_url" name="cta_url" class="large-text" value="<?php echo esc_attr( $cta_url ); ?>" /></td></tr>
<tr data-rayslead-cta-setting="open_url" <?php echo esc_attr( $is_form_mode || 'open_url' !== $cta_action ? 'hidden' : '' ); ?>><th scope="row"><label for="cta_target"><?php esc_html_e( 'Open In', 'rays-lead-capture' ); ?></label></th><td><select id="cta_target" name="cta_target"><option value="same_window" <?php selected( $cta_target, 'same_window' ); ?>><?php esc_html_e( 'Same Window', 'rays-lead-capture' ); ?></option><option value="new_window" <?php selected( $cta_target, 'new_window' ); ?>><?php esc_html_e( 'New Window', 'rays-lead-capture' ); ?></option></select></td></tr>
<tr data-rayslead-cta-setting="scroll_to_element" <?php echo esc_attr( $is_form_mode || 'scroll_to_element' !== $cta_action ? 'hidden' : '' ); ?>><th scope="row">
							<span class="rayslead-setting-label-group"><label for="cta_selector"><?php esc_html_e( 'Target Element', 'rays-lead-capture' ); ?></label>
							<?php self::render_help( __( 'Enter a CSS selector such as #pricing or .contact-section.', 'rays-lead-capture' ) ); ?>

							</span>
</th><td><input type="text" id="cta_selector" name="cta_selector" class="regular-text code" value="<?php echo esc_attr( $cta_selector ); ?>" placeholder="#pricing" /></td></tr>

		<?php
					/*
					 * Popup-specific controls retain the existing

					 * rayslead-popup-settings class so the current admin

					 * JavaScript/CSS can continue toggling their visibility.

					 */

		?>



					<tr
						class="rayslead-popup-settings"
						data-rayslead-popup-setting
						<?php if ( Constants::DISPLAY_POPUP !== $display_type ) : ?>
							hidden
						<?php endif; ?>
					>



						<th scope="row">
							<span class="rayslead-setting-label-group">

							<?php

							esc_html_e(
								'Popup Delay',
								'rays-lead-capture'
							);

							?>

						
							<?php self::render_help( __( 'Delay before popup appears (seconds).', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<input

								type="number"

								min="0"

								step="1"

								name="popup_delay"

								value="<?php echo esc_attr( (string) $popup_delay ); ?>"

							/>



						</td>



					</tr>



					<tr
						class="rayslead-popup-settings"
						data-rayslead-popup-setting
						<?php if ( Constants::DISPLAY_POPUP !== $display_type ) : ?>
							hidden
						<?php endif; ?>
					>



						<th scope="row">
							<span class="rayslead-setting-label-group">

							<?php

							esc_html_e(
								'Close On Overlay Click',
								'rays-lead-capture'
							);

							?>

						
							<?php self::render_help( __( 'Allow visitors to close the popup by clicking outside.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<label>



								<input

									type="checkbox"

									name="close_on_overlay"

									value="1"

									<?php checked( $close_on_overlay ); ?>

								/>



								<?php

								esc_html_e(
									'Allow visitors to close the popup by clicking outside.',
									'rays-lead-capture'
								);

								?>



							</label>



						</td>



					</tr>



					<tr
						class="rayslead-popup-settings"
						data-rayslead-popup-setting
						<?php if ( Constants::DISPLAY_POPUP !== $display_type ) : ?>
							hidden
						<?php endif; ?>
					>



						<th scope="row">
							<span class="rayslead-setting-label-group">

							<?php

							esc_html_e(
								'Show Once Per Visitor',
								'rays-lead-capture'
							);

							?>

						
							<?php self::render_help( __( 'Show popup only once per visitor.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<label>



								<input

									type="checkbox"

									name="show_once"

									value="1"

									<?php checked( $show_once ); ?>

								/>



								<?php

								esc_html_e(
									'Show popup only once per visitor.',
									'rays-lead-capture'
								);

								?>



							</label>



						</td>



					</tr>



					<tr
						class="rayslead-popup-settings"
						data-rayslead-popup-setting
						<?php if ( Constants::DISPLAY_POPUP !== $display_type ) : ?>
							hidden
						<?php endif; ?>
					>



						<th scope="row">
							<span class="rayslead-setting-label-group">

							<?php

							esc_html_e(
								'Cookie Duration',
								'rays-lead-capture'
							);

							?>

						
							<?php self::render_help( __( 'Days before popup may be shown again.', 'rays-lead-capture' ) ); ?>

							</span>
</th>



						<td>



							<input

								type="number"

								min="1"

								step="1"

								name="cookie_days"

								value="<?php echo esc_attr( (string) $cookie_days ); ?>"

							/>



						</td>



					</tr>






				</tbody>



			</table>



		</div>



		<?php
	}
}
