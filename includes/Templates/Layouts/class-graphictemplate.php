<?php
/**
 * Universal graphics template layout.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Frontend\FormShortcodeRenderer;

use RaysLead\Templates\Graphics\GraphicTemplateStyleCompiler;
use RaysLead\Templates\Rendering\ComponentRenderer;
use RaysLead\Templates\Template;

defined( 'ABSPATH' ) || exit;

/**
 * Renders graphics-based templates from a standardized HTML scaffold and a
 * per-template template.json configuration.
 */
final class GraphicTemplate implements LayoutInterface {

	/**
	 * Base stylesheet handle.
	 *
	 * @var string
	 */
	private const BASE_STYLE_HANDLE = 'rayslead-graphic-template-base';

	/**
	 * Graphic slots rendered in the back layer.
	 *
	 * @var array<array-key, mixed>
	 */
	private const BACK_SLOTS = array(
		'background-overlay',
		'texture',
		'frame',
		'top-bg',
		'bottom-bg',
		'left-side-bg',
		'right-side-bg',
		'top-left-corner',
		'top-center',
		'top-right-corner',
		'left-center',
		'right-center',
		'bottom-left-corner',
		'bottom-center',
		'bottom-right-corner',
	);

	/**
	 * Hero slots.
	 *
	 * @var array<array-key, mixed>
	 */
	private const HERO_SLOTS = array(
		'hero-left',
		'hero-center',
		'hero-right',
	);

	/**
	 * Panel graphic slots.
	 *
	 * @var array<array-key, mixed>
	 */
	private const PANEL_SLOTS = array(
		'panel-bg',
		'panel-top',
		'panel-bottom',
		'panel-left',
		'panel-right',
	);

	/**
	 * Foreground slots.
	 *
	 * @var array<array-key, mixed>
	 */
	private const FRONT_SLOTS = array(
		'foreground-left',
		'foreground-center',
		'foreground-right',
	);

	/**
	 * Style handles already prepared during this request.
	 *
	 * @var array<string, bool>
	 */
	private static array $prepared_styles = array();

	/**
	 * Get layout ID.
	 *
	 * @return string
	 */
	public function get_id(): string {

		return 'graphic-template';
	}

	/**
	 * Get layout name.
	 *
	 * @return string
	 */
	public function get_name(): string {

		return __( 'Graphics Template', 'rays-lead-capture' );
	}

	/**
	 * Get layout family.
	 *
	 * @return string
	 */
	public function get_family(): string {

		return __( 'Graphics', 'rays-lead-capture' );
	}

	/**
	 * Get supported media positions.
	 *
	 * Graphics templates own their artwork through template.json.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_media_positions(): array {

		return array(
			'none',
		);
	}

	/**
	 * Get default media position.
	 *
	 * @return string
	 */
	public function get_default_media_position(): string {

		return 'none';
	}

	/**
	 * Determine whether a media position is supported.
	 *
	 * @param string $position Media position.
	 * @return bool
	 */
	public function supports_media_position(
		string $position
	): bool {

		return 'none' === sanitize_key( $position );
	}

	/**
	 * Render a graphics template.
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

		unset(
			$component_renderer
		);

		$graphic_settings = isset( $settings['graphic_template'] )
			&& is_array( $settings['graphic_template'] )
			? $settings['graphic_template']
			: array();

		$config = isset( $graphic_settings['config'] )
			&& is_array( $graphic_settings['config'] )
			? $graphic_settings['config']
			: array();

		$relative_directory = isset( $graphic_settings['relative_directory'] )
			? trim(
				\RaysLead\Core\InputValue::text( $graphic_settings['relative_directory'] ),
				'/\\'
			)
			: '';

		if (
			empty( $config )
			|| '' === $relative_directory
		) {
			return '';
		}

		$asset_directory = RAYSLEAD_PLUGIN_PATH
			. trailingslashit( $relative_directory );

		$asset_base_url = RAYSLEAD_PLUGIN_URL
			. trailingslashit( $relative_directory );

		$this->prepare_styles(
			$template,
			$config,
			$asset_base_url
		);

		$scaffold_file = RAYSLEAD_PLUGIN_PATH
			. 'assets/templates/graphics/graphic-template.html';

		// One request may render multiple campaigns using the same bundled scaffold.
		// Cache only for this PHP request; updates are picked up on the next request.
		static $scaffold = null;

		if ( null === $scaffold ) {
			if ( ! is_file( $scaffold_file ) || ! is_readable( $scaffold_file ) ) {
				return '';
			}

			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Bundled local HTML asset.
			$loaded_scaffold = file_get_contents( $scaffold_file );

			if ( false === $loaded_scaffold ) {
				return '';
			}

			$scaffold = $loaded_scaffold;
		}

		$layout_config = \RaysLead\Core\InputValue::arr( $config['layout'] ?? array() );
		$preset        = isset( $layout_config['preset'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $layout_config['preset'] ) )
			: 'centered';

		if ( '' === $preset ) {
			$preset = 'centered';
		}

		$classes = array(
			'rayslead-template',
			'layout-' . $preset,
			'rayslead-template--' . sanitize_key( $campaign_type ),
		);

		$replacements = array(
			'{{template_classes}}' => esc_attr(
				implode(
					' ',
					$classes
				)
			),
			'{{template_id}}'      => esc_attr(
				$template->get_id()
			),
			'{{back_graphics}}'    => $this->render_graphic_slots(
				self::BACK_SLOTS,
				$config,
				$asset_directory,
				$asset_base_url
			),
			'{{hero_graphics}}'    => $this->render_graphic_slots(
				self::HERO_SLOTS,
				$config,
				$asset_directory,
				$asset_base_url
			),
			'{{panel_graphics}}'   => $this->render_graphic_slots(
				self::PANEL_SLOTS,
				$config,
				$asset_directory,
				$asset_base_url
			),
			'{{content_modules}}'  => $this->render_content_modules(
				$config,
				$content,
				$settings,
				$asset_directory,
				$asset_base_url
			),
			'{{footer_strip}}'     => $this->render_footer_strip(
				$config
			),
			'{{front_graphics}}'   => $this->render_graphic_slots(
				self::FRONT_SLOTS,
				$config,
				$asset_directory,
				$asset_base_url
			),
		);

		return strtr(
			is_string( $scaffold ) ? $scaffold : '',
			$replacements
		);
	}

	/**
	 * Prepare the shared stylesheet and template-scoped generated CSS.
	 *
	 * @param Template                $template       Template.
	 * @param array<array-key, mixed> $config         Graphics config.
	 * @param string                  $asset_base_url Asset base URL.
	 * @return void
	 */
	private function prepare_styles(
		Template $template,
		array $config,
		string $asset_base_url
	): void {

		$template_id = $template->get_id();

		$style_handle = 'rayslead-graphic-template-'
			. sanitize_key( $template_id );

		if ( isset( self::$prepared_styles[ $style_handle ] ) ) {
			return;
		}

		wp_register_style(
			self::BASE_STYLE_HANDLE,
			RAYSLEAD_PLUGIN_URL
				. 'assets/templates/graphics/graphic-template.css',
			array(),
			RAYSLEAD_VERSION
		);

		wp_register_style(
			$style_handle,
			false,
			array(
				self::BASE_STYLE_HANDLE,
			),
			RAYSLEAD_VERSION
		);

		$compiled_css = GraphicTemplateStyleCompiler::compile(
			$template_id,
			$config,
			$asset_base_url
		);

		wp_enqueue_style(
			$style_handle
		);

		if ( '' !== trim( $compiled_css ) ) {
			wp_add_inline_style(
				$style_handle,
				$compiled_css
			);
		}

		self::$prepared_styles[ $style_handle ] = true;

		/*
		 * Campaign Builder and late frontend rendering can occur after the
		 * document head has already been printed. Print the prepared handle
		 * immediately in that case.
		 */
		if (
			(
				did_action( 'wp_head' )
				|| did_action( 'admin_head' )
			)
			&& ! wp_style_is( $style_handle, 'done' )
		) {
			wp_print_styles(
				array(
					$style_handle,
				)
			);
		}
	}

	/**
	 * Render configured graphic slots.
	 *
	 * @param array<array-key, mixed> $slots           Slot names.
	 * @param array<array-key, mixed> $config          Graphics config.
	 * @param string                  $asset_directory Asset directory.
	 * @param string                  $asset_base_url  Asset base URL.
	 * @return string
	 */
	private function render_graphic_slots(
		array $slots,
		array $config,
		string $asset_directory,
		string $asset_base_url
	): string {

		$graphics = isset( $config['graphics'] )
			&& is_array( $config['graphics'] )
			? $config['graphics']
			: array();

		$html = array();

		foreach ( $slots as $slot ) {
			if ( ! is_string( $slot ) && ! is_int( $slot ) ) {
				continue;
			}

			$definition = isset( $graphics[ $slot ] )
				&& is_array( $graphics[ $slot ] )
				? $graphics[ $slot ]
				: array();

			if (
				empty( $definition['enabled'] )
				|| empty( $definition['file'] )
			) {
				continue;
			}

			$file = sanitize_file_name(
				\RaysLead\Core\InputValue::text( $definition['file'] )
			);

			if (
				'' === $file
				|| ! file_exists(
					$asset_directory . $file
				)
			) {
				continue;
			}

			$html[] = sprintf(
				'<div data-rayslead-slot="%1$s"><img src="%2$s" alt="" aria-hidden="true"></div>',
				esc_attr( \RaysLead\Core\InputValue::text( $slot ) ),
				esc_url(
					trailingslashit( $asset_base_url )
					. rawurlencode( $file )
				)
			);
		}

		return implode(
			"\n",
			$html
		);
	}

	/**
	 * Render enabled content modules in configured order.
	 *
	 * @param array<array-key, mixed> $config          Graphics config.
	 * @param array<array-key, mixed> $content         Campaign content.
	 * @param array<array-key, mixed> $settings        Render settings.
	 * @param string                  $asset_directory Asset directory.
	 * @param string                  $asset_base_url  Asset base URL.
	 * @return string
	 */
	private function render_content_modules(
		array $config,
		array $content,
		array $settings,
		string $asset_directory,
		string $asset_base_url
	): string {

		$content_schema = \RaysLead\Core\InputValue::arr( $config['content_schema'] ?? array() );
		$order          = \RaysLead\Core\InputValue::arr( $content_schema['order'] ?? array() );

		$modules = array();

		foreach ( $order as $module ) {

			$module = sanitize_key(
				\RaysLead\Core\InputValue::text( $module )
			);

			if ( '' === $module ) {
				continue;
			}

			$modules[] = $this->render_ornaments(
				'before',
				$module,
				$config,
				$asset_directory,
				$asset_base_url
			);

			$modules[] = $this->render_content_module(
				$module,
				$config,
				$content,
				$settings,
				$asset_directory,
				$asset_base_url
			);

			$modules[] = $this->render_ornaments(
				'after',
				$module,
				$config,
				$asset_directory,
				$asset_base_url
			);
		}

		return implode(
			"\n",
			array_filter(
				$modules,
				static function ( string $module ): bool {
					return '' !== $module;
				}
			)
		);
	}

	/**
	 * Render one content module.
	 *
	 * @param string                  $module          Module name.
	 * @param array<array-key, mixed> $config          Graphics config.
	 * @param array<array-key, mixed> $content         Campaign content.
	 * @param array<array-key, mixed> $settings        Render settings.
	 * @param string                  $asset_directory Asset directory.
	 * @param string                  $asset_base_url  Asset base URL.
	 * @return string
	 */
	private function render_content_module(
		string $module,
		array $config,
		array $content,
		array $settings,
		string $asset_directory,
		string $asset_base_url
	): string {

		$content_schema = \RaysLead\Core\InputValue::arr( $config['content_schema'] ?? array() );
		$fields         = \RaysLead\Core\InputValue::arr( $content_schema['fields'] ?? array() );

		$field = isset( $fields[ $module ] )
			&& is_array( $fields[ $module ] )
			? $fields[ $module ]
			: array();

		if ( empty( $field['enabled'] ) ) {
			return '';
		}

		switch ( $module ) {

			case 'eyebrow':
				return $this->render_eyebrow(
					$field,
					$content
				);

			case 'headline':
				return $this->render_headline(
					$field,
					$content
				);

			case 'subheadline':
				return $this->render_text_component(
					'subheadline',
					'rayslead-template__subheadline',
					$content
				);

			case 'body':
				return $this->render_rich_text_component(
					'body',
					'rayslead-template__body',
					$content
				);

			case 'offer':
				return $this->render_offer(
					$field,
					$content
				);

			case 'coupon':
				return $this->render_coupon(
					$field,
					$content
				);

			case 'features':
				return $this->render_features(
					$field,
					$asset_directory,
					$asset_base_url
				);

			case 'form':
				return $this->render_form(
					$settings
				);

			case 'primary_cta':
			case 'secondary_cta':
				return $this->render_cta(
					$module,
					$field,
					$content
				);

			case 'fine_print':
				return $this->render_rich_text_component(
					'fine_print',
					'rayslead-template__fine-print',
					$content
				);

			default:
				return '';
		}
	}

	/**
	 * Render eyebrow.
	 *
	 * @param array<array-key, mixed> $field   Field config.
	 * @param array<array-key, mixed> $content Content.
	 * @return string
	 */
	private function render_eyebrow(
		array $field,
		array $content
	): string {

		$value = isset( $content['eyebrow'] )
			? \RaysLead\Core\InputValue::text( $content['eyebrow'] )
			: '';

		$variant = isset( $field['variant'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $field['variant'] ) )
			: '';

		$classes = array(
			'rayslead-template__eyebrow',
		);

		if ( '' !== $variant ) {
			$classes[] = 'is-' . $variant;
		}

		return sprintf(
			'<p class="%1$s" data-rayslead-component="eyebrow"%2$s>%3$s</p>',
			esc_attr( implode( ' ', $classes ) ),
			'' === trim( $value ) ? ' hidden' : '',
			esc_html( $value )
		);
	}

	/**
	 * Render multi-part headline.
	 *
	 * @param array<array-key, mixed> $field   Headline config.
	 * @param array<array-key, mixed> $content Content.
	 * @return string
	 */
	private function render_headline(
		array $field,
		array $content
	): string {

		$parts = isset( $field['parts'] )
			&& is_array( $field['parts'] )
			? $field['parts']
			: array();

		$html        = array();
		$has_content = false;
		$part_number = 0;

		foreach ( $parts as $part ) {

			if ( ! is_array( $part ) ) {
				continue;
			}

			$part_id = isset( $part['id'] )
				? sanitize_key( \RaysLead\Core\InputValue::text( $part['id'] ) )
				: '';

			if ( '' === $part_id ) {
				continue;
			}

			++$part_number;

			$value = isset( $content[ $part_id ] )
				? \RaysLead\Core\InputValue::text( $content[ $part_id ] )
				: '';

			if ( '' !== trim( $value ) ) {
				$has_content = true;
			}

			$html[] = sprintf(
				'<span class="rayslead-template__headline-part rayslead-template__headline-part--%1$d" data-rayslead-component="%2$s"%3$s>%4$s</span>',
				$part_number,
				esc_attr( $part_id ),
				'' === trim( $value ) ? ' hidden' : '',
				esc_html( $value )
			);
		}

		if ( empty( $html ) ) {
			return '';
		}

		return sprintf(
			'<h2 class="rayslead-template__headline" data-rayslead-component="headline"%1$s>%2$s</h2>',
			$has_content ? '' : ' hidden',
			implode( "\n", $html )
		);
	}

	/**
	 * Render a plain text component.
	 *
	 * @param string                  $key       Content key.
	 * @param string                  $css_class CSS class.
	 * @param array<array-key, mixed> $content   Content.
	 * @return string
	 */
	private function render_text_component(
		string $key,
		string $css_class,
		array $content
	): string {

		$value = isset( $content[ $key ] )
			? \RaysLead\Core\InputValue::text( $content[ $key ] )
			: '';

		return sprintf(
			'<p class="%1$s" data-rayslead-component="%2$s"%3$s>%4$s</p>',
			esc_attr( $css_class ),
			esc_attr( $key ),
			'' === trim( $value ) ? ' hidden' : '',
			esc_html( $value )
		);
	}

	/**
	 * Render a rich text component.
	 *
	 * @param string                  $key       Content key.
	 * @param string                  $css_class CSS class.
	 * @param array<array-key, mixed> $content   Content.
	 * @return string
	 */
	private function render_rich_text_component(
		string $key,
		string $css_class,
		array $content
	): string {

		$value = isset( $content[ $key ] )
			? \RaysLead\Core\InputValue::text( $content[ $key ] )
			: '';

		return sprintf(
			'<div class="%1$s" data-rayslead-component="%2$s"%3$s>%4$s</div>',
			esc_attr( $css_class ),
			esc_attr( $key ),
			'' === trim( wp_strip_all_tags( $value ) ) ? ' hidden' : '',
			wp_kses_post(
				wpautop( $value )
			)
		);
	}

	/**
	 * Render offer module.
	 *
	 * @param array<array-key, mixed> $field   Offer config.
	 * @param array<array-key, mixed> $content Content.
	 * @return string
	 */
	private function render_offer(
		array $field,
		array $content
	): string {

		$label_enabled = isset( $field['label'] )
			&& is_array( $field['label'] )
			&& ! empty( $field['label']['enabled'] );

		$label = isset( $content['offer_label'] )
			? \RaysLead\Core\InputValue::text( $content['offer_label'] )
			: '';

		$value = isset( $content['offer_value'] )
			? \RaysLead\Core\InputValue::text( $content['offer_value'] )
			: '';

		if (
			'' === trim( $label )
			&& '' === trim( $value )
		) {
			return '';
		}

		$variant = isset( $field['variant'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $field['variant'] ) )
			: 'plain';

		$html = '<div class="rayslead-template__offer is-'
			. esc_attr( $variant )
			. '" data-rayslead-component="offer">';

		if ( $label_enabled ) {
			$html .= sprintf(
				'<span class="rayslead-template__offer-label" data-rayslead-component="offer_label"%1$s>%2$s</span>',
				'' === trim( $label ) ? ' hidden' : '',
				esc_html( $label )
			);
		}

		$html .= sprintf(
			'<strong class="rayslead-template__offer-value" data-rayslead-component="offer_value"%1$s>%2$s</strong>',
			'' === trim( $value ) ? ' hidden' : '',
			esc_html( $value )
		);

		$html .= '</div>';

		return $html;
	}

	/**
	 * Render coupon module.
	 *
	 * @param array<array-key, mixed> $field   Coupon config.
	 * @param array<array-key, mixed> $content Content.
	 * @return string
	 */
	private function render_coupon(
		array $field,
		array $content
	): string {

		unset( $field );

		$label = isset( $content['coupon_label'] )
			? \RaysLead\Core\InputValue::text( $content['coupon_label'] )
			: '';

		$code = isset( $content['coupon_code'] )
			? \RaysLead\Core\InputValue::text( $content['coupon_code'] )
			: '';

		if (
			'' === trim( $label )
			&& '' === trim( $code )
		) {
			return '';
		}

		return sprintf(
			'<div class="rayslead-template__coupon" data-rayslead-component="coupon"><span class="rayslead-template__coupon-label" data-rayslead-component="coupon_label"%1$s>%2$s</span><strong class="rayslead-template__coupon-code" data-rayslead-component="coupon_code"%3$s>%4$s</strong></div>',
			'' === trim( $label ) ? ' hidden' : '',
			esc_html( $label ),
			'' === trim( $code ) ? ' hidden' : '',
			esc_html( $code )
		);
	}

	/**
	 * Render feature items.
	 *
	 * Feature assets are mapped by index to feature01.webp ... feature04.webp.
	 *
	 * @param array<array-key, mixed> $field           Feature config.
	 * @param string                  $asset_directory Asset directory.
	 * @param string                  $asset_base_url  Asset base URL.
	 * @return string
	 */
	private function render_features(
		array $field,
		string $asset_directory,
		string $asset_base_url
	): string {

		$items = isset( $field['items'] )
			&& is_array( $field['items'] )
			? $field['items']
			: array();

		if ( empty( $items ) ) {
			return '';
		}

		$max_items = isset( $field['max_items'] )
			? max(
				1,
				min(
					4,
					absint( \RaysLead\Core\InputValue::integer( $field['max_items'] ) )
				)
			)
			: 4;

		$items = array_slice(
			$items,
			0,
			$max_items
		);

		$html = array();

		foreach ( $items as $index => $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$asset_number = $index + 1;

			$file = sprintf(
				'feature%02d.webp',
				$asset_number
			);

			$icon = '';

			if ( file_exists( $asset_directory . $file ) ) {
				$icon = sprintf(
					'<img class="rayslead-template__feature-icon" src="%1$s" alt="" aria-hidden="true">',
					esc_url(
						trailingslashit( $asset_base_url )
						. rawurlencode( $file )
					)
				);
			}

			$title = isset( $item['title'] )
				? sanitize_text_field( \RaysLead\Core\InputValue::text( $item['title'] ) )
				: '';

			$text = isset( $item['text'] )
				? sanitize_text_field( \RaysLead\Core\InputValue::text( $item['text'] ) )
				: '';

			$html[] = sprintf(
				'<div class="rayslead-template__feature">%1$s<strong class="rayslead-template__feature-title">%2$s</strong><span class="rayslead-template__feature-text"%3$s>%4$s</span></div>',
				$icon,
				esc_html( $title ),
				'' === trim( $text ) ? ' hidden' : '',
				esc_html( $text )
			);
		}

		if ( empty( $html ) ) {
			return '';
		}

		return '<div class="rayslead-template__features" data-rayslead-component="features">'
			. implode( "\n", $html )
			. '</div>';
	}

	/**
	 * Render a configured form shortcode.
	 *
	 * @param array<array-key, mixed> $settings Render settings.
	 * @return string
	 */
	private function render_form(
		array $settings
	): string {

		$form      = \RaysLead\Core\InputValue::arr( $settings['form'] ?? array() );
		$shortcode = isset( $form['shortcode'] )
			? trim( \RaysLead\Core\InputValue::text( $form['shortcode'] ) )
			: '';

		if ( '' === $shortcode ) {
			return '';
		}

		return '<div class="rayslead-template__form" data-rayslead-component="form">'
			. FormShortcodeRenderer::render( $shortcode )
			. '</div>';
	}

	/**
	 * Render a CTA.
	 *
	 * @param string                  $module  Component key.
	 * @param array<array-key, mixed> $field   CTA config.
	 * @param array<array-key, mixed> $content Content.
	 * @return string
	 */
	private function render_cta(
		string $module,
		array $field,
		array $content
	): string {

		$value = isset( $content[ $module ] )
			? \RaysLead\Core\InputValue::text( $content[ $module ] )
			: '';

		$variant = isset( $field['variant'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $field['variant'] ) )
			: '';

		$classes = array(
			'rayslead-template__cta',
			'rayslead-template__cta--'
				. (
					'secondary_cta' === $module
						? 'secondary'
						: 'primary'
				),
		);

		if ( '' !== $variant ) {
			$classes[] = 'is-' . $variant;
		}

		return sprintf(
			'<button class="%1$s" type="button" data-rayslead-component="%2$s"%3$s>%4$s</button>',
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( $module ),
			'' === trim( $value ) ? ' hidden' : '',
			esc_html( $value )
		);
	}

	/**
	 * Render separators anchored before or after a content module.
	 *
	 * @param string                  $position        before or after.
	 * @param string                  $module          Module name.
	 * @param array<array-key, mixed> $config          Graphics config.
	 * @param string                  $asset_directory Asset directory.
	 * @param string                  $asset_base_url  Asset base URL.
	 * @return string
	 */
	private function render_ornaments(
		string $position,
		string $module,
		array $config,
		string $asset_directory,
		string $asset_base_url
	): string {

		$ornaments = isset( $config['ornaments'] )
			&& is_array( $config['ornaments'] )
			? $config['ornaments']
			: array();

		$html = array();

		foreach ( $ornaments as $ornament ) {

			if ( ! is_array( $ornament ) ) {
				continue;
			}

			$anchor = isset( $ornament[ $position ] )
				? sanitize_key( \RaysLead\Core\InputValue::text( $ornament[ $position ] ) )
				: '';

			if ( $module !== $anchor ) {
				continue;
			}

			$id = isset( $ornament['id'] )
				? sanitize_key( \RaysLead\Core\InputValue::text( $ornament['id'] ) )
				: '';

			if ( '' === $id ) {
				continue;
			}

			$center = '';

			$file = isset( $ornament['asset'] )
				? sanitize_file_name( \RaysLead\Core\InputValue::text( $ornament['asset'] ) )
				: '';

			if (
				'' !== $file
				&& file_exists( $asset_directory . $file )
			) {
				$center = sprintf(
					'<img class="rayslead-template__ornament-icon" src="%1$s" alt="" aria-hidden="true">',
					esc_url(
						trailingslashit( $asset_base_url )
						. rawurlencode( $file )
					)
				);
			} else {
				$fallback = isset( $ornament['fallback'] )
					? sanitize_text_field( \RaysLead\Core\InputValue::text( $ornament['fallback'] ) )
					: '✦';

				$center = '<span class="rayslead-template__ornament-fallback" aria-hidden="true">'
					. esc_html( $fallback )
					. '</span>';
			}

			$html[] = sprintf(
				'<div class="rayslead-template__ornament" data-rayslead-ornament-id="%1$s"><span class="rayslead-template__ornament-line"></span><span class="rayslead-template__ornament-center">%2$s</span><span class="rayslead-template__ornament-line"></span></div>',
				esc_attr( $id ),
				$center
			);
		}

		return implode(
			"\n",
			$html
		);
	}

	/**
	 * Render optional footer strip.
	 *
	 * @param array<array-key, mixed> $config Graphics config.
	 * @return string
	 */
	private function render_footer_strip(
		array $config
	): string {

		if (
			empty( \RaysLead\Core\InputValue::arr( \RaysLead\Core\InputValue::arr( $config['layout'] ?? array() )['footer_strip'] ?? array() )['enabled'] )
		) {
			return '';
		}

		return '<div class="rayslead-template__footer-strip" data-rayslead-component="footer_strip"></div>';
	}
}
