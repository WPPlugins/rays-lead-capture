<?php
/**
 * Coupon Tear-Off template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;
use RaysLead\Frontend\FormShortcodeRenderer;

use RaysLead\Templates\Template;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the Coupon Tear-Off layout.
 */
final class CouponTearOff implements LayoutInterface {

	/**
	 * Default campaign template width in pixels.
	 *
	 * @var int
	 */

	private const DEFAULT_TEMPLATE_WIDTH = 680;

	/**
	 * Minimum campaign template width in pixels.
	 *
	 * @var int
	 */

	private const MIN_TEMPLATE_WIDTH = 320;

	/**
	 * Maximum campaign template width in pixels.
	 *
	 * @var int
	 */

	private const MAX_TEMPLATE_WIDTH = 1200;

	/**
	 * Get the layout identifier.
	 *
	 * @return string
	 */
	public function get_id(): string {

		return 'coupon-tear-off';
	}

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string
	 */
	public function get_name(): string {

		return __( 'Coupon Tear-Off', 'rays-lead-capture' );
	}

	/**
	 * Get the layout family.
	 *
	 * @return string
	 */
	public function get_family(): string {

		return __( 'Coupon / Offer', 'rays-lead-capture' );
	}

	/**
	 * Get supported media positions.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_media_positions(): array {

		return array(
			'top',
			'bottom',
			'background',
			'none',
		);
	}

	/**
	 * Get the default media position.
	 *
	 * @return string
	 */
	public function get_default_media_position(): string {

		return 'top';
	}

	/**
	 * Determine whether a media position is supported.
	 *
	 * @param string $position Media position.
	 *
	 * @return bool
	 */
	public function supports_media_position( string $position ): bool {

		return in_array(
			sanitize_key( $position ),
			$this->get_media_positions(),
			true
		);
	}

	/**
	 * Render the layout.
	 *
	 * @param Template                $template           Template instance.
	 * @param array<array-key, mixed> $content            Resolved campaign content.
	 * @param array<array-key, mixed> $settings           Render settings.
	 * @param string                  $campaign_type      Campaign type.
	 * @param ComponentRenderer       $component_renderer Component renderer.
	 * @return string
	 */
	public function render(
		Template $template,
		array $content,
		array $settings,
		string $campaign_type,
		ComponentRenderer $component_renderer
	): string {

		$campaign_type = sanitize_key(
			$campaign_type
		);

		$media = isset( $settings['media'] )

			&& is_array( $settings['media'] )

			? $settings['media']

			: array();

		$image_id = isset( $media['image_id'] )

			? absint(
				\RaysLead\Core\InputValue::integer(
					$media['image_id']
				)
			)

			: 0;

		$image_alt = isset( $media['image_alt'] )

			? sanitize_text_field(
				\RaysLead\Core\InputValue::text(
					$media['image_alt']
				)
			)

			: '';

		/*
		 * Resolve campaign-level design settings.

		 *

		 * TemplateRenderer has already merged master-template defaults with

		 * campaign-level overrides. The layout defensively validates width

		 * again before using it in rendered markup.

		 */

		$design = isset( $settings['design'] )

			&& is_array( $settings['design'] )

			? $settings['design']

			: array();

		$media_position = isset( $design['media_position'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['media_position'] ) )
			: $this->get_default_media_position();

		if ( ! $this->supports_media_position( $media_position ) ) {
			$media_position = $this->get_default_media_position();
		}

		$template_width = isset( $design['width'] )

			? absint(
				\RaysLead\Core\InputValue::integer(
					$design['width']
				)
			)

			: self::DEFAULT_TEMPLATE_WIDTH;

		$template_width = max(
			self::MIN_TEMPLATE_WIDTH,
			min(
				self::MAX_TEMPLATE_WIDTH,
				$template_width
			)
		);

		/*
		 * Popup campaigns retain a small viewport margin while inline

		 * campaigns may use the complete width of their containing element.

		 *

		 * The explicit max-width ensures the campaign-level Template Width

		 * remains authoritative over historical width declarations contained

		 * in individual theme stylesheets.

		 */

		if ( 'popup' === $campaign_type ) {

			$campaign_inner_style = sprintf(
				'width: min(92vw, %1$dpx); max-width: %1$dpx;',
				$template_width
			);

		} else {

			$campaign_inner_style = sprintf(
				'width: min(100%%, %1$dpx); max-width: %1$dpx;',
				$template_width
			);

		}

		$classes = array(

			'rayslead-campaign',

			'rayslead-campaign--' . $campaign_type,

			'rayslead-layout',

			'rayslead-layout--coupon-tear-off',

		);

		ob_start();

		?>

		<div

			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"

			data-rayslead-template="<?php echo esc_attr( $template->get_id() ); ?>"

			data-rayslead-layout="<?php echo esc_attr( $this->get_id() ); ?>"

			data-rayslead-template-width="<?php echo esc_attr( (string) $template_width ); ?>"

			style="<?php echo esc_attr( '--rayslead-campaign-width: ' . $template_width . 'px;' ); ?>"

		>

			<div

				class="rayslead-campaign__inner"

				style="<?php echo esc_attr( $campaign_inner_style ); ?>"

			>



				<?php

				if ( 'popup' === $campaign_type ) {

					echo wp_kses( $component_renderer->close_button(), \RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html() );

				}

				?>



				<?php

				echo wp_kses(
					$component_renderer->image(
						$image_id,
						$image_alt
					),
					\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
				);

				?>



				<div class="rayslead-campaign__content">



					<?php

					echo wp_kses(
						$component_renderer->eyebrow(
							\RaysLead\Core\InputValue::text( $content['eyebrow'] ?? '' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);

					echo wp_kses(
						$component_renderer->headline(
							\RaysLead\Core\InputValue::text( $content['headline'] ?? '' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);

					echo wp_kses(
						$component_renderer->body(
							\RaysLead\Core\InputValue::text( $content['body'] ?? '' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);

					?>



					<div class="rayslead-campaign__offer-block">



						<?php

						echo wp_kses(
							$component_renderer->offer(
								\RaysLead\Core\InputValue::text( $content['offer_value'] ?? '' )
							),
							\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
						);

						echo wp_kses(
							$component_renderer->coupon(
								\RaysLead\Core\InputValue::text( $content['coupon_code'] ?? '' )
							),
							\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
						);

						?>



					</div>



					<div class="rayslead-campaign__form-area">



						<?php
						$form_settings  = \RaysLead\Core\InputValue::arr( $settings['form'] ?? array() );
						$form_shortcode = trim( \RaysLead\Core\InputValue::text( $form_settings['shortcode'] ?? '' ) );

						if ( '' !== $form_shortcode ) {
							echo wp_kses( FormShortcodeRenderer::render( $form_shortcode ), FormShortcodeRenderer::allowed_form_html() );
						} else {
							echo wp_kses(
								$component_renderer->primary_cta(
									\RaysLead\Core\InputValue::text( $content['primary_cta'] ?? '' )
								),
								\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
							);
						}
						?>



					</div>



					<?php

					echo wp_kses(
						$component_renderer->fine_print(
							\RaysLead\Core\InputValue::text( $content['fine_print'] ?? '' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);

					?>



				</div>



			</div>



		</div>

		<?php

		return (string) ob_get_clean();
	}
}
