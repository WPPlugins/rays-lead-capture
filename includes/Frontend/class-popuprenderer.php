<?php
/**
 * Popup renderer.
 *
 * Responsible for rendering popup campaigns.
 *
 * @package RaysLead
 */

namespace RaysLead\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Popup renderer.
 *
 * @phpstan-import-type CampaignRecord from \RaysLead\Campaigns\CampaignRepository
 */
class PopupRenderer {

	/**
	 * Render popup campaign.
	 *
	 * Wraps the campaign form shortcode
	 * inside a popup container.
	 *
	 * @param object $campaign Campaign object.
	 * @phpstan-param CampaignRecord $campaign
	 * @param string $content  Optional rendered template content.
	 * @return string
	 */
	public function render(
		object $campaign,
		string $content = ''
	): string {
		/*
		 * Load popup assets.
		 *
		 * Assets are only loaded when
		 * a popup campaign is rendered.
		 */
		wp_enqueue_style(
			'rayslead-popup'
		);

		/*
		 * Popup shortcodes can render after WordPress has printed wp_head.
		 * Print the registered stylesheet only if it has not been printed yet.
		 */
		if (
			did_action( 'wp_head' )
			&& ! wp_style_is( 'rayslead-popup', 'done' )
		) {
			wp_print_styles( array( 'rayslead-popup' ) );
		}

		wp_enqueue_script(
			'rayslead-popup'
		);

		/*
		 * Execute stored form shortcode.
		 */
		$form = '' !== trim( $content )
			? $content
			: FormShortcodeRenderer::render(
				(string) $campaign->shortcode
			);

		/*
		 * Generate unique popup ID.
		 */
		$popup_id = sprintf(
			'rayslead-popup-%d',
			(int) $campaign->id
		);

		ob_start();

		?>

		<?php

		$settings = \RaysLead\Core\InputValue::arr(
			json_decode(
				(string) $campaign->settings,
				true
			)
		);

		$delay = isset( $settings['popup_delay'] )
			? absint( \RaysLead\Core\InputValue::integer( $settings['popup_delay'] ) )
			: 5;

		$close_on_overlay = ! empty(
			$settings['close_on_overlay']
		);

		$show_once = ! empty(
			$settings['show_once']
		);

		$cookie_days = isset(
			$settings['cookie_days']
		)
			? absint(
				\RaysLead\Core\InputValue::integer(
					$settings['cookie_days']
				)
			)
			: 30;

		?>
		
		<div
			id="<?php echo esc_attr( $popup_id ); ?>"
			class="rayslead-popup"
			data-campaign-id="<?php echo esc_attr( (string) $campaign->id ); ?>"
			data-rayslead-campaign-id="<?php echo esc_attr( (string) $campaign->id ); ?>"
			data-rayslead-display-type="popup"
			data-delay="<?php echo esc_attr( (string) $delay ); ?>"
			data-close-on-overlay="<?php echo esc_attr( $close_on_overlay ? '1' : '0' ); ?>"
			data-show-once="<?php echo esc_attr( $show_once ? '1' : '0' ); ?>"
			data-cookie-days="<?php echo esc_attr( (string) $cookie_days ); ?>"
		>

			<div class="rayslead-popup-overlay"></div>

			<div class="rayslead-popup-container">

				<button
					type="button"
					class="rayslead-popup-close"
					aria-label="<?php esc_attr_e( 'Close popup', 'rays-lead-capture' ); ?>"
				>
					&times;
				</button>

				<div class="rayslead-popup-content">

					<?php echo wp_kses( $form, FormShortcodeRenderer::allowed_form_html() ); ?>

				</div>

			</div>

		</div>

		<?php

		return (string) ob_get_clean();
	}
}
