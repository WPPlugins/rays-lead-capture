<?php
/**
 * Product / Listing template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * Product-focused showcase layout with a distinct listing card.
 *
 * @phpstan-import-type FlexibleContext from AbstractFlexibleLayout
 */
final class ProductListing extends AbstractFlexibleLayout {

	/**
	 * Get the unique layout identifier.
	 *
	 * @return string Layout identifier.
	 */
	public function get_id(): string {
		return 'product-listing';
	}

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string Translated layout name.
	 */
	public function get_name(): string {
		return __( 'Product / Listing', 'rays-lead-capture' );
	}

	/**
	 * Get the layout family label.
	 *
	 * @return string Translated family name.
	 */
	public function get_family(): string {
		return __( 'Product / Listing', 'rays-lead-capture' );
	}

	/**
	 * Get available media positions for this layout.
	 *
	 * @return array<array-key, mixed> List of media position identifiers.
	 */
	public function get_media_positions(): array {
		return array( 'top', 'left', 'right', 'background', 'none' );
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
		<div class="rayslead-layout-product">
			<div class="rayslead-layout-product__showcase">
				<?php $this->render_media( $context, $component_renderer ); ?>

				<div class="rayslead-layout-product__deal">
					<?php $this->render_offer_block( $context, $component_renderer ); ?>
				</div>
			</div>

			<div class="rayslead-campaign__content rayslead-layout-product__content">
				<div class="rayslead-layout-product__details">
					<?php $this->render_intro( $context, $component_renderer ); ?>
				</div>

				<?php $this->render_action_area( $context, $component_renderer ); ?>
				<?php $this->render_fine_print( $context, $component_renderer ); ?>
			</div>
		</div>
		<?php
	}
}
