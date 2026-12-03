<?php
/**
 * Base flexible template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Frontend\FormShortcodeRenderer;

use RaysLead\Templates\Rendering\ComponentRenderer;
use RaysLead\Templates\Template;

defined( 'ABSPATH' ) || exit;

/**
 * Shared plumbing for flexible layout families.
 *
 * Individual layout classes own their structural markup. This base class
 * resolves campaign settings and provides small component-rendering helpers
 * so layout implementations do not duplicate validation or escaping logic.
 *
 * @phpstan-type FlexibleContext array{template: Template, content: array<array-key, mixed>, campaign_type: string, image_id: int, image_alt: string, media_position: string, style_id: string, template_width: int, campaign_inner_style: string, form_shortcode: string, suppress_layout_close: bool, graphics: list<array{src: string, slot: string}>, classes: list<string>}
 */
abstract class AbstractFlexibleLayout implements LayoutInterface {

	/**
	 * Default campaign width.
	 *
	 * @var int
	 */
	private const DEFAULT_TEMPLATE_WIDTH = 680;

	/**
	 * Minimum campaign width.
	 *
	 * @var int
	 */
	private const MIN_TEMPLATE_WIDTH = 320;

	/**
	 * Maximum campaign width.
	 *
	 * @var int
	 */
	private const MAX_TEMPLATE_WIDTH = 1200;

	/**
	 * Check whether the given media position is supported.
	 *
	 * @param string $position Media position identifier.
	 * @return bool Whether the media position is supported.
	 */
	public function supports_media_position( string $position ): bool {

		return in_array(
			sanitize_key( $position ),
			$this->get_media_positions(),
			true
		);
	}

	/**
	 * Render the complete layout wrapper.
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

		$context = $this->resolve_context(
			$template,
			$content,
			$settings,
			$campaign_type
		);

		ob_start();
		?>
		<div
			class="<?php echo esc_attr( implode( ' ', $context['classes'] ) ); ?>"
			data-rayslead-template="<?php echo esc_attr( $template->get_id() ); ?>"
			<?php if ( '' !== $context['style_id'] ) : ?>
				data-rayslead-style="<?php echo esc_attr( \RaysLead\Core\InputValue::text( $context['style_id'] ) ); ?>"
			<?php endif; ?>
			data-rayslead-layout="<?php echo esc_attr( $this->get_id() ); ?>"
			data-rayslead-media-position="<?php echo esc_attr( \RaysLead\Core\InputValue::text( $context['media_position'] ) ); ?>"
			data-rayslead-template-width="<?php echo esc_attr( \RaysLead\Core\InputValue::text( $context['template_width'] ) ); ?>"
			style="<?php echo esc_attr( '--rayslead-campaign-width: ' . $context['template_width'] . 'px;' ); ?>"
		>
			<div
				class="rayslead-campaign__inner"
				style="<?php echo esc_attr( \RaysLead\Core\InputValue::text( $context['campaign_inner_style'] ) ); ?>"
			>
				<?php $this->render_graphics( $context ); ?>
				<?php $this->render_close_button( $context, $component_renderer ); ?>

				<?php
				$this->render_structure(
					$context,
					$component_renderer
				);
				?>
			</div>
		</div>
		<?php

		return (string) ob_get_clean();
	}

	/**
	 * Render layout-specific structural markup.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	abstract protected function render_structure(
		array $context,
		ComponentRenderer $component_renderer
	): void;

	/**
	 * Render the stable media component.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	protected function render_media(
		array $context,
		ComponentRenderer $component_renderer
	): void {

		echo wp_kses(
			$component_renderer->image(
				$context['image_id'],
				$context['image_alt']
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);
	}

	/**
	 * Render eyebrow, headline and body components.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	protected function render_intro(
		array $context,
		ComponentRenderer $component_renderer
	): void {

		echo wp_kses(
			$component_renderer->eyebrow(
				\RaysLead\Core\InputValue::text( $context['content']['eyebrow'] ?? '' )
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);

		echo wp_kses(
			$component_renderer->headline(
				\RaysLead\Core\InputValue::text( $context['content']['headline'] ?? '' )
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);

		echo wp_kses(
			$component_renderer->body(
				\RaysLead\Core\InputValue::text( $context['content']['body'] ?? '' )
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);

		echo wp_kses(
			$component_renderer->features(
				array(
					'feature_1' => \RaysLead\Core\InputValue::text( $context['content']['feature_1'] ?? '' ),
					'feature_2' => \RaysLead\Core\InputValue::text( $context['content']['feature_2'] ?? '' ),
					'feature_3' => \RaysLead\Core\InputValue::text( $context['content']['feature_3'] ?? '' ),
					'feature_4' => \RaysLead\Core\InputValue::text( $context['content']['feature_4'] ?? '' ),
				)
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);
	}

	/**
	 * Render the stable offer and coupon components.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @param string            $extra_class        Optional wrapper class.
	 * @return void
	 */
	protected function render_offer_block(
		array $context,
		ComponentRenderer $component_renderer,
		string $extra_class = ''
	): void {

		$classes = trim(
			'rayslead-campaign__offer-block ' . sanitize_html_class( $extra_class )
		);
		?>
		<div class="<?php echo esc_attr( $classes ); ?>">
			<?php
			echo wp_kses(
				$component_renderer->offer(
					\RaysLead\Core\InputValue::text( $context['content']['offer_value'] ?? '' )
				),
				\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
			);

			echo wp_kses(
				$component_renderer->coupon(
					\RaysLead\Core\InputValue::text( $context['content']['coupon_code'] ?? '' )
				),
				\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
			);
			?>
		</div>
		<?php
	}

	/**
	 * Render the campaign action area.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @param string            $extra_class        Optional wrapper class.
	 * @return void
	 */
	protected function render_action_area(
		array $context,
		ComponentRenderer $component_renderer,
		string $extra_class = ''
	): void {

		$classes = trim(
			'rayslead-campaign__form-area ' . sanitize_html_class( $extra_class )
		);
		?>
		<div class="<?php echo esc_attr( $classes ); ?>">
			<?php if ( '' !== $context['form_shortcode'] ) : ?>
				<?php
				echo wp_kses( FormShortcodeRenderer::render( $context['form_shortcode'] ), FormShortcodeRenderer::allowed_form_html() );
				?>
			<?php else : ?>
				<?php
				echo wp_kses(
					$component_renderer->primary_cta(
						\RaysLead\Core\InputValue::text( $context['content']['primary_cta'] ?? '' )
					),
					\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
				);
				?>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render fine print.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	protected function render_fine_print(
		array $context,
		ComponentRenderer $component_renderer
	): void {

		echo wp_kses(
			$component_renderer->fine_print(
				\RaysLead\Core\InputValue::text( $context['content']['fine_print'] ?? '' )
			),
			\RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html()
		);
	}

	/**
	 * Resolve validated render context shared by every layout.
	 *
	 * @param Template                $template      Template instance.
	 * @param array<array-key, mixed> $content       Resolved content.
	 * @param array<array-key, mixed> $settings      Resolved settings.
	 * @param string                  $campaign_type Campaign type.
	 * @return FlexibleContext
	 */
	private function resolve_context(
		Template $template,
		array $content,
		array $settings,
		string $campaign_type
	): array {

		$campaign_type = sanitize_key( $campaign_type );

		$media = isset( $settings['media'] ) && is_array( $settings['media'] )
			? $settings['media']
			: array();

		$form = isset( $settings['form'] ) && is_array( $settings['form'] )
			? $settings['form']
			: array();

		$design = isset( $settings['design'] ) && is_array( $settings['design'] )
			? $settings['design']
			: array();

		$style_id = isset( $design['style'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['style'] ) )
			: '';

		$template_width = isset( $design['width'] )
			? absint( \RaysLead\Core\InputValue::integer( $design['width'] ) )
			: self::DEFAULT_TEMPLATE_WIDTH;

		$template_width = max(
			self::MIN_TEMPLATE_WIDTH,
			min( self::MAX_TEMPLATE_WIDTH, $template_width )
		);

		$image_id = isset( $media['image_id'] )
			? absint( \RaysLead\Core\InputValue::integer( $media['image_id'] ) )
			: 0;

		$media_position = isset( $design['media_position'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['media_position'] ) )
			: $this->get_default_media_position();

		if ( ! $this->supports_media_position( $media_position ) ) {
			$media_position = $this->get_default_media_position();
		}

		/*
		 * Do not reserve a media region when a template has no image. This keeps
		 * non-graphic templates compact while still allowing the selected media
		 * position to take effect automatically after an image is added.
		 */
		if (
			0 === $image_id
			&& $this->supports_media_position( 'none' )
		) {
			$media_position = 'none';
		}

		$campaign_inner_style = 'popup' === $campaign_type
			? sprintf(
				'width: min(92vw, %1$dpx); max-width: %1$dpx;',
				$template_width
			)
			: sprintf(
				'width: min(100%%, %1$dpx); max-width: %1$dpx;',
				$template_width
			);

		$graphics = $this->resolve_graphics(
			isset( $settings['graphics'] ) && is_array( $settings['graphics'] )
				? $settings['graphics']
				: array()
		);

		return array(
			'template'              => $template,
			'content'               => $content,
			'campaign_type'         => $campaign_type,
			'image_id'              => $image_id,
			'image_alt'             => isset( $media['image_alt'] )
				? sanitize_text_field( \RaysLead\Core\InputValue::text( $media['image_alt'] ) )
				: '',
			'media_position'        => $media_position,
			'style_id'              => $style_id,
			'template_width'        => $template_width,
			'campaign_inner_style'  => $campaign_inner_style,
			'form_shortcode'        => isset( $form['shortcode'] )
				? trim( \RaysLead\Core\InputValue::text( $form['shortcode'] ) )
				: '',
			'suppress_layout_close' => ! empty(
				$form['suppress_layout_close']
			),
			'graphics'              => $graphics,
			'classes'               => array(
				'rayslead-campaign',
				'rayslead-campaign--' . $campaign_type,
				'rayslead-layout',
				'rayslead-layout--' . $this->get_id(),
				'rayslead-media-position--' . $media_position,
			),
		);
	}

	/**
	 * Normalize trusted template graphic layers.
	 *
	 * Graphic paths are restricted to the bundled template graphics directory.
	 * Campaign content remains editable while decorative layers stay attached
	 * to the master template.
	 *
	 * @param array<array-key, mixed> $graphics Raw graphic definitions.
	 * @return list<array{src: string, slot: string}>
	 */
	private function resolve_graphics(
		array $graphics
	): array {

		$resolved = array();

		foreach ( $graphics as $graphic ) {

			if ( ! is_array( $graphic ) ) {
				continue;
			}

			$src = isset( $graphic['src'] )
				? ltrim( \RaysLead\Core\InputValue::text( $graphic['src'] ), '/\\' )
				: '';

			if (
				'' === $src
				|| 0 !== strpos(
					$src,
					'assets/templates/graphics/'
				)
				|| ! preg_match(
					'/\A[a-zA-Z0-9_\/.\-]+\z/',
					$src
				)
				|| false !== strpos( $src, '..' )
				|| ! file_exists(
					RAYSLEAD_PLUGIN_PATH . $src
				)
			) {
				continue;
			}

			$slot = isset( $graphic['slot'] )
				? sanitize_key( \RaysLead\Core\InputValue::text( $graphic['slot'] ) )
				: 'decorative';

			$resolved[] = array(
				'src'  => $src,
				'slot' => '' !== $slot
					? $slot
					: 'decorative',
			);
		}

		return $resolved;
	}

	/**
	 * Render bundled decorative graphic layers.
	 *
	 * All graphics are decorative because the editable campaign text carries
	 * the offer meaning and conversion context.
	 *
	 * @param array $context Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @return void
	 */
	private function render_graphics(
		array $context
	): void {

		if (
			empty( $context['graphics'] )
		) {
			return;
		}
		?>
		<div
			class="rayslead-campaign__graphics"
			aria-hidden="true"
		>
			<?php foreach ( $context['graphics'] as $graphic ) : ?>
				<img
					class="<?php echo esc_attr( 'rayslead-campaign__graphic rayslead-campaign__graphic--' . $graphic['slot'] ); ?>"
					src="<?php echo esc_url( RAYSLEAD_PLUGIN_URL . $graphic['src'] ); ?>"
					alt=""
					decoding="async"
				>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render the popup close button when appropriate.
	 *
	 * @param array             $context            Resolved render context.
	 * @phpstan-param FlexibleContext $context
	 * @param ComponentRenderer $component_renderer Component renderer.
	 * @return void
	 */
	private function render_close_button(
		array $context,
		ComponentRenderer $component_renderer
	): void {

		if (
			'popup' !== $context['campaign_type']
			|| $context['suppress_layout_close']
		) {
			return;
		}

		echo wp_kses( $component_renderer->close_button(), \RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html() );
	}
}
