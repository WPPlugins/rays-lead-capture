<?php
/**
 * Reusable campaign composition layouts.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * One renderer for the ten campaign composition families exposed in Builder.
 *
 * Theme files continue to own typography, colors and decoration. These
 * compositions only change the placement/grouping of existing campaign
 * components.
 *
 * @phpstan-import-type FlexibleContext from AbstractFlexibleLayout
 */
final class CampaignCompositionLayout extends AbstractFlexibleLayout {

	/**
	 * Layout ID.
	 *
	 * @var string
	 */
	private string $id;

	/**
	 * Human-readable name.
	 *
	 * @var string
	 */
	private string $name;

	/**
	 * Constructor.
	 *
	 * @param string $id   Layout identifier.
	 * @param string $name Layout name.
	 */
	public function __construct(
		string $id,
		string $name
	) {
		$this->id   = sanitize_key( $id );
		$this->name = $name;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_id(): string {
		return $this->id;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_name(): string {
		return $this->name;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_family(): string {
		return __( 'Campaign Composition', 'rays-lead-capture' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_media_positions(): array {

		$positions = array(
			'classic-stack'      => array( 'top', 'bottom', 'background', 'none' ),
			'centered-stack'     => array( 'top', 'between-content-offer', 'bottom', 'background', 'none' ),
			'split-left'         => array( 'left-column', 'above-content', 'background', 'none' ),
			'split-right'        => array( 'right-column', 'above-content', 'background', 'none' ),
			'features-left'      => array( 'right-content', 'above-content', 'background', 'none' ),
			'features-right'     => array( 'left-content', 'above-content', 'background', 'none' ),
			'feature-showcase'   => array( 'above-features', 'below-features', 'background', 'none' ),
			'offer-hero'         => array( 'above-offer', 'below-offer', 'background', 'none' ),
			'header-lower-split' => array( 'lower-left', 'lower-right', 'background', 'none' ),
			'form-split'         => array( 'content-side', 'above-content', 'background', 'none' ),
		);

		return $positions[ $this->id ] ?? array( 'top', 'bottom', 'background', 'none' );
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_default_media_position(): string {
		return 'none';
	}

	/**
	 * Render eyebrow, headline and body without Featured Points.
	 *
	 * @param array             $context            Render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_message(
		array $context,
		ComponentRenderer $component_renderer
	): void {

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

		echo wp_kses(
			$component_renderer->body(
				$this->content_text( $context, 'body' )
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);
	}

	/**
	 * Render Featured Points independently so layouts can place them anywhere.
	 *
	 * @param array             $context            Render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_features(
		array $context,
		ComponentRenderer $component_renderer
	): void {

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
	}

	/**
	 * Render the shared media region.
	 *
	 * @param array             $context            Render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_composition_media(
		array $context,
		ComponentRenderer $component_renderer
	): void {
		?>
		<div class="rayslead-composition__media">
			<?php $this->render_media( $context, $component_renderer ); ?>
		</div>
		<?php
	}

	/**
	 * Render a message region.
	 *
	 * @param array             $context            Render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @param bool              $include_features   Include Featured Points.
	 * @return void
	 */
	private function render_message_region(
		array $context,
		ComponentRenderer $component_renderer,
		bool $include_features = false
	): void {
		?>
		<div class="rayslead-composition__message">
			<?php
			$this->render_message(
				$context,
				$component_renderer
			);

			if ( $include_features ) {
				$this->render_features(
					$context,
					$component_renderer
				);
			}
			?>
		</div>
		<?php
	}

	/**
	 * Render offer + CTA/form conversion region.
	 *
	 * @param array             $context            Render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_conversion(
		array $context,
		ComponentRenderer $component_renderer
	): void {
		?>
		<div class="rayslead-composition__conversion">
			<?php $this->render_offer_block( $context, $component_renderer ); ?>
			<?php $this->render_action_area( $context, $component_renderer ); ?>
		</div>
		<?php
	}

	/**
	 * Render media when the selected semantic position matches.
	 *
	 * @param string            $position           Position being rendered.
	 * @param array             $context            Render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_media_at(
		string $position,
		array $context,
		ComponentRenderer $component_renderer
	): void {

		if ( $position !== $context['media_position'] ) {
			return;
		}

		$this->render_composition_media( $context, $component_renderer );
	}

	/**
	 * Render the selected campaign composition.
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

		$layout_id = $this->get_id();
		?>
		<div
			class="<?php echo esc_attr( 'rayslead-composition rayslead-composition--' . $layout_id ); ?>"
		>
			<?php
			if ( in_array( $context['media_position'], array( 'top', 'bottom', 'background', 'none' ), true ) ) {
				$this->render_composition_media( $context, $component_renderer );
			}
			?>

			<div class="rayslead-campaign__content rayslead-composition__content">
				<?php
				switch ( $layout_id ) {

					case 'centered-stack':
						?>
						<div class="rayslead-composition__main">
							<?php $this->render_message_region( $context, $component_renderer ); ?>
							<div class="rayslead-composition__features">
								<?php $this->render_features( $context, $component_renderer ); ?>
							</div>
							<?php $this->render_conversion( $context, $component_renderer ); ?>
						</div>
						<?php
						break;

					case 'split-left':
						?>
						<?php $this->render_media_at( 'above-content', $context, $component_renderer ); ?>

						<?php if ( 'left-column' === $context['media_position'] ) : ?>
							<div class="rayslead-composition__split rayslead-composition__split--media-column">
								<div class="rayslead-composition__media-column">
									<?php $this->render_media_at( 'left-column', $context, $component_renderer ); ?>
								</div>

								<div class="rayslead-composition__content-column">
									<?php $this->render_message_region( $context, $component_renderer ); ?>
									<div class="rayslead-composition__features">
										<?php $this->render_features( $context, $component_renderer ); ?>
									</div>
									<?php $this->render_conversion( $context, $component_renderer ); ?>
								</div>
							</div>
						<?php else : ?>
							<div class="rayslead-composition__split">
								<div class="rayslead-composition__primary">
									<?php $this->render_message_region( $context, $component_renderer ); ?>
									<div class="rayslead-composition__features">
										<?php $this->render_features( $context, $component_renderer ); ?>
									</div>
								</div>

								<div class="rayslead-composition__secondary">
									<?php $this->render_conversion( $context, $component_renderer ); ?>
								</div>
							</div>
						<?php endif; ?>
						<?php
						break;

					case 'split-right':
						?>
						<?php $this->render_media_at( 'above-content', $context, $component_renderer ); ?>

						<?php if ( 'right-column' === $context['media_position'] ) : ?>
							<div class="rayslead-composition__split rayslead-composition__split--media-column">
								<div class="rayslead-composition__content-column">
									<?php $this->render_message_region( $context, $component_renderer ); ?>
									<div class="rayslead-composition__features">
										<?php $this->render_features( $context, $component_renderer ); ?>
									</div>
									<?php $this->render_conversion( $context, $component_renderer ); ?>
								</div>

								<div class="rayslead-composition__media-column">
									<?php $this->render_media_at( 'right-column', $context, $component_renderer ); ?>
								</div>
							</div>
						<?php else : ?>
							<div class="rayslead-composition__split">
								<div class="rayslead-composition__secondary">
									<?php $this->render_conversion( $context, $component_renderer ); ?>
								</div>

								<div class="rayslead-composition__primary">
									<?php $this->render_message_region( $context, $component_renderer ); ?>
									<div class="rayslead-composition__features">
										<?php $this->render_features( $context, $component_renderer ); ?>
									</div>
								</div>
							</div>
						<?php endif; ?>
						<?php
						break;

					case 'features-left':
						?>
						<div class="rayslead-composition__split rayslead-composition__split--feature-rail">
							<div class="rayslead-composition__feature-rail">
								<?php $this->render_features( $context, $component_renderer ); ?>
							</div>

							<div class="rayslead-composition__primary">
								<?php $this->render_media_at( 'left-column', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'right-column', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'right-content', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'left-content', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'content-side', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'above-content', $context, $component_renderer ); ?>
								<?php $this->render_message_region( $context, $component_renderer ); ?>
								<?php $this->render_conversion( $context, $component_renderer ); ?>
							</div>
						</div>
						<?php
						break;

					case 'features-right':
						?>
						<div class="rayslead-composition__split rayslead-composition__split--feature-rail">
							<div class="rayslead-composition__primary">
								<?php $this->render_media_at( 'left-column', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'right-column', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'right-content', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'left-content', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'content-side', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'above-content', $context, $component_renderer ); ?>
								<?php $this->render_message_region( $context, $component_renderer ); ?>
								<?php $this->render_conversion( $context, $component_renderer ); ?>
							</div>

							<div class="rayslead-composition__feature-rail">
								<?php $this->render_features( $context, $component_renderer ); ?>
							</div>
						</div>
						<?php
						break;

					case 'feature-showcase':
						?>
						<?php $this->render_message_region( $context, $component_renderer ); ?>
						<?php $this->render_media_at( 'above-features', $context, $component_renderer ); ?>

						<div class="rayslead-composition__showcase">
							<div class="rayslead-composition__features rayslead-composition__features--showcase">
								<?php $this->render_features( $context, $component_renderer ); ?>
							</div>

							<div class="rayslead-composition__showcase-conversion">
								<?php $this->render_conversion( $context, $component_renderer ); ?>
							</div>
						</div>
						<?php $this->render_media_at( 'below-features', $context, $component_renderer ); ?>
						<?php
						break;

					case 'offer-hero':
						?>
						<?php $this->render_message_region( $context, $component_renderer ); ?>

						<div class="rayslead-composition__offer-hero">
							<?php $this->render_media_at( 'above-offer', $context, $component_renderer ); ?>
							<?php $this->render_conversion( $context, $component_renderer ); ?>
							<?php $this->render_media_at( 'below-offer', $context, $component_renderer ); ?>
						</div>

						<div class="rayslead-composition__features">
							<?php $this->render_features( $context, $component_renderer ); ?>
						</div>
						<?php
						break;

					case 'header-lower-split':
						?>
						<?php $this->render_message_region( $context, $component_renderer ); ?>

						<div class="rayslead-composition__lower-split">
							<div class="rayslead-composition__features">
								<?php $this->render_media_at( 'lower-left', $context, $component_renderer ); ?>
								<?php $this->render_features( $context, $component_renderer ); ?>
							</div>

							<div class="rayslead-composition__lower-right">
								<?php $this->render_media_at( 'lower-right', $context, $component_renderer ); ?>
								<?php $this->render_conversion( $context, $component_renderer ); ?>
							</div>
						</div>
						<?php
						break;

					case 'form-split':
						?>
						<div class="rayslead-composition__split rayslead-composition__split--form">
							<div class="rayslead-composition__primary">
								<?php $this->render_media_at( 'left-column', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'right-column', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'right-content', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'left-content', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'content-side', $context, $component_renderer ); ?>
								<?php $this->render_media_at( 'above-content', $context, $component_renderer ); ?>
								<?php $this->render_message_region( $context, $component_renderer ); ?>

								<div class="rayslead-composition__features">
									<?php $this->render_features( $context, $component_renderer ); ?>
								</div>

								<?php $this->render_offer_block( $context, $component_renderer ); ?>
							</div>

							<div class="rayslead-composition__form-panel">
								<?php $this->render_action_area( $context, $component_renderer ); ?>
							</div>
						</div>
						<?php
						break;

					case 'classic-stack':
					default:
						?>
						<?php $this->render_message_region( $context, $component_renderer ); ?>

						<div class="rayslead-composition__features">
							<?php $this->render_features( $context, $component_renderer ); ?>
						</div>

						<?php $this->render_conversion( $context, $component_renderer ); ?>
						<?php
						break;
				}

				$this->render_fine_print(
					$context,
					$component_renderer
				);
		?>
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
