<?php
/**
 * Coupon / Offer template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * Offer-first layout with a dedicated deal panel.
 *
 * @phpstan-import-type FlexibleContext from AbstractFlexibleLayout
 */
final class CouponOffer extends AbstractFlexibleLayout {

	/**
	 * Get the unique layout identifier.
	 *
	 * @return string Layout identifier.
	 */
	public function get_id(): string {
		return 'coupon-offer';
	}

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string Translated layout name.
	 */
	public function get_name(): string {
		return __( 'Coupon / Offer', 'rays-lead-capture' );
	}

	/**
	 * Get the layout family label.
	 *
	 * @return string Translated family name.
	 */
	public function get_family(): string {
		return __( 'Coupon / Offer', 'rays-lead-capture' );
	}

	/**
	 * Get available media positions for this layout.
	 *
	 * @return array<array-key, mixed> List of media position identifiers.
	 */
	public function get_media_positions(): array {
		return array( 'top', 'bottom', 'background', 'none' );
	}

	/**
	 * Get the default media position.
	 *
	 * @return string Default media position identifier.
	 */
	public function get_default_media_position(): string {
		return 'top';
	}

	/**
	 * Render the layout markup.
	 *
	 * @param array             $context            Resolved rendering context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	protected function render_structure(
		array $context,
		ComponentRenderer $component_renderer
	): void {
		?>
		<div class="rayslead-layout-offer">
			<?php $this->render_media( $context, $component_renderer ); ?>

			<div class="rayslead-campaign__content rayslead-layout-offer__content">
				<div class="rayslead-layout-offer__message">
					<?php $this->render_intro( $context, $component_renderer ); ?>
				</div>

				<div class="rayslead-layout-offer__deal">
					<?php
					$this->render_offer_block(
						$context,
						$component_renderer,
						'rayslead-layout-offer__offer-block'
					);
					?>
					<?php $this->render_action_area( $context, $component_renderer ); ?>
				</div>

				<?php $this->render_fine_print( $context, $component_renderer ); ?>
			</div>
		</div>
		<?php
	}
}
