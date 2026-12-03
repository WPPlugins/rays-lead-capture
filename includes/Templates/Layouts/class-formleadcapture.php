<?php
/**
 * Form / Lead Capture template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Frontend\FormShortcodeRenderer;

use RaysLead\Templates\Rendering\ComponentRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * Conversion-first layout with a distinct form/action panel.
 *
 * @phpstan-import-type FlexibleContext from AbstractFlexibleLayout
 */
final class FormLeadCapture extends AbstractFlexibleLayout {

	/**
	 * Get the unique layout identifier.
	 *
	 * @return string Layout identifier.
	 */
	public function get_id(): string {
		return 'form-lead-capture';
	}

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string Translated layout name.
	 */
	public function get_name(): string {
		return __( 'Form / Lead Capture', 'rays-lead-capture' );
	}

	/**
	 * Get the layout family label.
	 *
	 * @return string Translated family name.
	 */
	public function get_family(): string {
		return __( 'Form / Lead Capture', 'rays-lead-capture' );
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

		if (
			'rayslead-xmas14-006' === $context['template']->get_id()
		) {
			$this->render_christmas_centered_stack(
				$context,
				$component_renderer
			);

			return;
		}
		?>
		<div class="rayslead-layout-form">
			<div class="rayslead-layout-form__media">
				<?php $this->render_media( $context, $component_renderer ); ?>
			</div>

			<div class="rayslead-campaign__content rayslead-layout-form__content">
				<div class="rayslead-layout-form__message">
					<?php $this->render_intro( $context, $component_renderer ); ?>
					<?php $this->render_offer_block( $context, $component_renderer ); ?>
				</div>

				<div class="rayslead-layout-form__conversion">
					<?php $this->render_action_area( $context, $component_renderer ); ?>
					<?php $this->render_fine_print( $context, $component_renderer ); ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render the fixed Christmas Set 14 centered-stack composition.
	 *
	 * The template owns this structure. Decorative graphics are rendered by
	 * AbstractFlexibleLayout from the master template definition, while the
	 * editable campaign content remains in the protected content layer.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_christmas_centered_stack(
		array $context,
		ComponentRenderer $component_renderer
	): void {

		$name_id  = wp_unique_id( 'rayslead-xmas14-name-' );
		$email_id = wp_unique_id( 'rayslead-xmas14-email-' );
		?>
		<div class="rayslead-xmas14-form-centered">
			<div
				class="rayslead-layer rayslead-layer--background"
				aria-hidden="true"
			></div>

			<div
				class="rayslead-layer rayslead-layer--content-panel"
				aria-hidden="true"
			></div>

			<div class="rayslead-campaign__content rayslead-layer rayslead-layer--content rayslead-graphic-content">
				<?php $this->render_intro( $context, $component_renderer ); ?>

				<div class="rayslead-xmas14-form-centered__offer">
					<span class="rayslead-xmas14-form-centered__offer-label">
						<?php esc_html_e( 'Holiday Perk', 'rays-lead-capture' ); ?>
					</span>

					<?php
					echo wp_kses(
						$component_renderer->offer(
							\RaysLead\Core\InputValue::text( $context['content']['offer_value'] ?? '' )
						),
						\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
					);
					?>
				</div>

				<div class="rayslead-campaign__form-area">
					<?php if ( '' !== $context['form_shortcode'] ) : ?>
						<div class="rayslead-campaign__form rayslead-campaign__form--embedded">
							<?php
							echo wp_kses( FormShortcodeRenderer::render( $context['form_shortcode'] ), FormShortcodeRenderer::allowed_form_html() );
							?>
						</div>
					<?php else : ?>
						<div class="rayslead-campaign__form rayslead-campaign__form--preview">
							<div class="rayslead-campaign__field">
								<label
									class="rayslead-campaign__field-label rayslead-campaign__field-label--screen-reader"
									for="<?php echo esc_attr( $name_id ); ?>"
								>
									<?php esc_html_e( 'Name', 'rays-lead-capture' ); ?>
								</label>
								<input
									class="rayslead-campaign__field-input"
									id="<?php echo esc_attr( $name_id ); ?>"
									type="text"
									placeholder="<?php echo esc_attr__( 'Your name', 'rays-lead-capture' ); ?>"
									disabled
								>
							</div>

							<div class="rayslead-campaign__field">
								<label
									class="rayslead-campaign__field-label rayslead-campaign__field-label--screen-reader"
									for="<?php echo esc_attr( $email_id ); ?>"
								>
									<?php esc_html_e( 'Email', 'rays-lead-capture' ); ?>
								</label>
								<input
									class="rayslead-campaign__field-input"
									id="<?php echo esc_attr( $email_id ); ?>"
									type="email"
									placeholder="<?php echo esc_attr__( 'you@example.com', 'rays-lead-capture' ); ?>"
									disabled
								>
							</div>

							<?php
							echo wp_kses(
								$component_renderer->primary_cta(
									\RaysLead\Core\InputValue::text( $context['content']['primary_cta'] ?? '' )
								),
								\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
							);
							?>
						</div>
					<?php endif; ?>
				</div>

				<?php $this->render_fine_print( $context, $component_renderer ); ?>
			</div>
		</div>
		<?php
	}
}
