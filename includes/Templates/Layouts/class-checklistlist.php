<?php
/**
 * Checklist / List template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * Scan-friendly checklist layout.
 *
 * @phpstan-import-type FlexibleContext from AbstractFlexibleLayout
 */
final class ChecklistList extends AbstractFlexibleLayout {

	/**
	 * Get the unique layout identifier.
	 *
	 * @return string Layout identifier.
	 */
	public function get_id(): string {
		return 'checklist-list';
	}

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string Translated layout name.
	 */
	public function get_name(): string {
		return __( 'Checklist / List', 'rays-lead-capture' );
	}

	/**
	 * Get the layout family label.
	 *
	 * @return string Translated family name.
	 */
	public function get_family(): string {
		return __( 'Checklist / List', 'rays-lead-capture' );
	}

	/**
	 * Get available media positions for this layout.
	 *
	 * @return array<array-key, mixed> List of media position identifiers.
	 */
	public function get_media_positions(): array {
		return array( 'top', 'left', 'right', 'none' );
	}

	/**
	 * Get the default media position.
	 *
	 * @return string Default media position identifier.
	 */
	public function get_default_media_position(): string {
		return 'right';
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
		<div class="rayslead-layout-checklist">
			<div class="rayslead-layout-checklist__media">
				<?php $this->render_media( $context, $component_renderer ); ?>
			</div>

			<div class="rayslead-campaign__content rayslead-layout-checklist__content">
				<div class="rayslead-layout-checklist__heading">
					<?php
					echo wp_kses(
						$component_renderer->eyebrow(
							$this->content_text( $context, 'eyebrow' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);

					echo wp_kses(
						$component_renderer->headline(
							$this->content_text( $context, 'headline' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);
					?>
				</div>

				<div class="rayslead-layout-checklist__list">
					<?php
					echo wp_kses(
						$component_renderer->body(
							$this->content_text( $context, 'body' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);

					echo wp_kses(
						$component_renderer->features(
							array(
								'feature_1' => $this->content_text( $context, 'feature_1' ),
								'feature_2' => $this->content_text( $context, 'feature_2' ),
								'feature_3' => $this->content_text( $context, 'feature_3' ),
								'feature_4' => $this->content_text( $context, 'feature_4' ),
							)
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);
					?>
				</div>

				<div class="rayslead-layout-checklist__footer">
					<?php $this->render_offer_block( $context, $component_renderer ); ?>
					<?php $this->render_action_area( $context, $component_renderer ); ?>
					<?php $this->render_fine_print( $context, $component_renderer ); ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Return a text field from the resolved layout context.
	 *
	 * @param array  $context Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param string $field   Content field identifier.
	 * @return string
	 */
	private function content_text( array $context, string $field ): string {
		$content = $context['content'];

		$value = $content[ $field ] ?? '';

		return is_string( $value ) ? $value : '';
	}
}
