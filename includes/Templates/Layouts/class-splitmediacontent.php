<?php
/**
 * Split Media / Content template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * True two-column media and conversion-content layout.
 *
 * @phpstan-import-type FlexibleContext from AbstractFlexibleLayout
 */
final class SplitMediaContent extends AbstractFlexibleLayout {

	/**
	 * Get the unique layout identifier.
	 *
	 * @return string Layout identifier.
	 */
	public function get_id(): string {
		return 'split-media-content';
	}

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string Translated layout name.
	 */
	public function get_name(): string {
		return __( 'Split Media / Content', 'rays-lead-capture' );
	}

	/**
	 * Get the layout family label.
	 *
	 * @return string Translated family name.
	 */
	public function get_family(): string {
		return __( 'Split Media / Content', 'rays-lead-capture' );
	}

	/**
	 * Get available media positions for this layout.
	 *
	 * @return array<array-key, mixed> List of media position identifiers.
	 */
	public function get_media_positions(): array {
		return array( 'left', 'right', 'none' );
	}

	/**
	 * Get the default media position.
	 *
	 * @return string Default media position identifier.
	 */
	public function get_default_media_position(): string {
		return 'left';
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
		<div class="rayslead-layout-split">
			<div class="rayslead-layout-split__media">
				<?php $this->render_media( $context, $component_renderer ); ?>
			</div>

			<div class="rayslead-campaign__content rayslead-layout-split__content">
				<?php $this->render_intro( $context, $component_renderer ); ?>
				<?php $this->render_offer_block( $context, $component_renderer ); ?>
				<?php $this->render_action_area( $context, $component_renderer ); ?>
				<?php $this->render_fine_print( $context, $component_renderer ); ?>
			</div>
		</div>
		<?php
	}
}
