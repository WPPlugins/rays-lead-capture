<?php
/**
 * Graphics template scoped CSS compiler.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Graphics;

defined( 'ABSPATH' ) || exit;

/**
 * Compiles template.json values into template-scoped CSS.
 */
final class GraphicTemplateStyleCompiler {

	/**
	 * Allowed template custom properties.
	 *
	 * @var list<string>
	 */
	private const ALLOWED_VARIABLES = array(
		'--rayslead-template-bg-color',
		'--rayslead-template-text',
		'--rayslead-template-primary',
		'--rayslead-template-accent',
		'--rayslead-template-muted',
		'--rayslead-template-border',
		'--rayslead-template-content-width',
		'--rayslead-template-content-top',
		'--rayslead-template-eyebrow-size',
		'--rayslead-template-eyebrow-min-size',
		'--rayslead-template-headline-1-size',
		'--rayslead-template-headline-1-min-size',
		'--rayslead-template-headline-2-size',
		'--rayslead-template-headline-2-min-size',
		'--rayslead-template-headline-3-size',
		'--rayslead-template-headline-3-min-size',
		'--rayslead-template-body-size',
		'--rayslead-template-body-min-size',
		'--rayslead-template-offer-size',
		'--rayslead-template-offer-min-size',
		'--rayslead-template-cta-size',
		'--rayslead-template-cta-min-size',
		'--rayslead-template-cta-width',
		'--rayslead-template-fine-print-size',
		'--rayslead-template-fine-print-min-size',
		'--rayslead-template-gap-eyebrow-headline',
		'--rayslead-template-gap-headline-body',
		'--rayslead-template-gap-body-offer',
		'--rayslead-template-gap-offer-cta',
		'--rayslead-template-gap-cta-fine',
		'--rayslead-template-ornament-color',
		'--rayslead-template-ornament-light',
		'--rayslead-template-ornament-margin',
		'--rayslead-template-ornament-icon-size',
		'--rayslead-template-feature-gap',
		'--rayslead-template-feature-icon-size',
		'--rayslead-template-feature-title-size',
		'--rayslead-template-feature-text-size',
		'--rayslead-template-feature-count',
		'--rayslead-template-top-center-width',
		'--rayslead-template-hero-left-width',
		'--rayslead-template-hero-right-width',
	);

	/**
	 * Compile scoped CSS.
	 *
	 * @param string                  $template_id    Template ID.
	 * @param array<array-key, mixed> $config         Graphics template config.
	 * @param string                  $asset_base_url Base URL for the template asset folder.
	 * @return string
	 */
	public static function compile(
		string $template_id,
		array $config,
		string $asset_base_url
	): string {

		$template_id = sanitize_key( $template_id );

		if ( '' === $template_id ) {
			return '';
		}

		$selector = '.rayslead-template[data-rayslead-template-id="'
			. $template_id
			. '"]';

		$rules = array();

		$variables = self::get_desktop_variables(
			$config
		);

		if ( ! empty( $variables ) ) {
			$rules[] = self::compile_variable_rule(
				$selector,
				$variables
			);
		}

		$background_rule = self::compile_background_rule(
			$selector,
			$config,
			$asset_base_url
		);

		if ( '' !== $background_rule ) {
			$rules[] = $background_rule;
		}

		$ornament_rules = self::compile_ornament_rules(
			$selector,
			$config
		);

		if ( '' !== $ornament_rules ) {
			$rules[] = $ornament_rules;
		}

		$mobile_rules = self::compile_mobile_rules(
			$selector,
			$config
		);

		if ( '' !== $mobile_rules ) {
			$rules[] = $mobile_rules;
		}

		return implode(
			"\n\n",
			array_filter( $rules )
		);
	}

	/**
	 * Get desktop custom properties.
	 *
	 * @param array<array-key, mixed> $config Graphics template config.
	 * @return array<string, string>
	 */
	private static function get_desktop_variables(
		array $config
	): array {

		$variables = array();

		$layout = isset( $config['layout'] ) && is_array( $config['layout'] )
			? $config['layout']
			: array();
		$canvas = isset( $layout['canvas'] ) && is_array( $layout['canvas'] )
			? $layout['canvas']
			: array();

		if ( isset( $canvas['width'] ) && is_scalar( $canvas['width'] ) ) {
			$width = absint( $canvas['width'] );

			if ( 0 < $width ) {
				$variables['--rayslead-template-width'] = $width . 'px';
			}
		}

		if ( isset( $canvas['min_height'] ) && is_scalar( $canvas['min_height'] ) ) {
			$height = absint( $canvas['min_height'] );

			if ( 0 < $height ) {
				$variables['--rayslead-template-min-height'] = $height . 'px';
			}
		}

		$styles          = isset( $config['styles'] ) && is_array( $config['styles'] )
			? $config['styles']
			: array();
		$style_variables = isset( $styles['variables'] ) && is_array( $styles['variables'] )
			? $styles['variables']
			: array();

		$variables = array_merge(
			$variables,
			self::sanitize_variables( $style_variables )
		);

		$graphics = isset( $config['graphics'] )
			&& is_array( $config['graphics'] )
			? $config['graphics']
			: array();

		$slot_variables = array(
			'top-center' => '--rayslead-template-top-center-width',
			'hero-left'  => '--rayslead-template-hero-left-width',
			'hero-right' => '--rayslead-template-hero-right-width',
		);

		foreach ( $slot_variables as $slot => $variable ) {
			$slot_graphic = $graphics[ $slot ] ?? null;

			if (
				is_array( $slot_graphic )
				&& isset( $slot_graphic['width'] )
				&& is_scalar( $slot_graphic['width'] )
			) {
				$value = self::sanitize_css_value(
					(string) $slot_graphic['width']
				);

				if ( '' !== $value ) {
					$variables[ $variable ] = $value;
				}
			}
		}

		return $variables;
	}

	/**
	 * Compile the background asset rule.
	 *
	 * @param string                  $selector       Template selector.
	 * @param array<array-key, mixed> $config         Graphics template config.
	 * @param string                  $asset_base_url Template asset base URL.
	 * @return string
	 */
	private static function compile_background_rule(
		string $selector,
		array $config,
		string $asset_base_url
	): string {

		$graphics   = isset( $config['graphics'] ) && is_array( $config['graphics'] )
			? $config['graphics']
			: array();
		$background = isset( $graphics['background'] ) && is_array( $graphics['background'] )
			? $graphics['background']
			: array();

		if (
			empty( $background['enabled'] )
			|| ! isset( $background['file'] )
			|| ! is_scalar( $background['file'] )
			|| '' === (string) $background['file']
		) {
			return '';
		}

		$file = sanitize_file_name(
			(string) $background['file']
		);

		if ( '' === $file ) {
			return '';
		}

		$url = esc_url_raw( trailingslashit( $asset_base_url ) . rawurlencode( $file ) );

		if ( ! preg_match( '~^https?://~i', $url ) || preg_match( '/[<>\x00-\x1f]/', $url ) ) {
			return '';
		}

		$encoded_url = wp_json_encode( $url );

		if ( ! is_string( $encoded_url ) ) {
			return '';
		}

		$properties = array(
			'background-image' => 'url(' . $encoded_url . ')',
		);

		if (
			isset( $background['repeat'] )
			&& is_scalar( $background['repeat'] )
			&& in_array(
				(string) $background['repeat'],
				array(
					'repeat',
					'no-repeat',
					'repeat-x',
					'repeat-y',
				),
				true
			)
		) {
			$properties['background-repeat'] = (string) $background['repeat'];
		}

		if (
			isset( $background['size'] )
			&& is_scalar( $background['size'] )
		) {
			$size = self::sanitize_css_value(
				(string) $background['size']
			);

			if ( '' !== $size ) {
				$properties['background-size'] = $size;
			}
		}

		return self::compile_property_rule(
			$selector . ' [data-rayslead-slot="background"]',
			$properties
		);
	}

	/**
	 * Compile per-ornament widths.
	 *
	 * @param string                  $selector Template selector.
	 * @param array<array-key, mixed> $config   Graphics template config.
	 * @return string
	 */
	private static function compile_ornament_rules(
		string $selector,
		array $config
	): string {

		$ornaments = isset( $config['ornaments'] )
			&& is_array( $config['ornaments'] )
			? $config['ornaments']
			: array();

		$rules = array();

		foreach ( $ornaments as $ornament ) {
			if ( ! is_array( $ornament ) ) {
				continue;
			}

			$id = isset( $ornament['id'] ) && is_scalar( $ornament['id'] )
				? sanitize_key( (string) $ornament['id'] )
				: '';

			if (
				'' === $id
				|| ! isset( $ornament['width'] )
				|| ! is_scalar( $ornament['width'] )
			) {
				continue;
			}

			$width = self::sanitize_css_value(
				(string) $ornament['width']
			);

			if ( '' === $width ) {
				continue;
			}

			$rules[] = self::compile_property_rule(
				$selector . ' [data-rayslead-ornament-id="' . $id . '"]',
				array(
					'width' => $width,
				)
			);
		}

		return implode(
			"\n\n",
			$rules
		);
	}

	/**
	 * Compile mobile overrides.
	 *
	 * @param string                  $selector Template selector.
	 * @param array<array-key, mixed> $config   Graphics template config.
	 * @return string
	 */
	private static function compile_mobile_rules(
		string $selector,
		array $config
	): string {

		$responsive = isset( $config['responsive'] ) && is_array( $config['responsive'] )
			? $config['responsive']
			: array();
		$mobile     = isset( $responsive['mobile'] ) && is_array( $responsive['mobile'] )
			? $responsive['mobile']
			: array();

		if ( empty( $mobile ) ) {
			return '';
		}

		$variables = isset( $mobile['variables'] )
			&& is_array( $mobile['variables'] )
			? self::sanitize_variables( $mobile['variables'] )
			: array();

		$graphics = isset( $mobile['graphics'] )
			&& is_array( $mobile['graphics'] )
			? $mobile['graphics']
			: array();

		$slot_variables = array(
			'top-center' => '--rayslead-template-top-center-width',
			'hero-left'  => '--rayslead-template-hero-left-width',
			'hero-right' => '--rayslead-template-hero-right-width',
		);

		foreach ( $slot_variables as $slot => $variable ) {
			$slot_graphic = $graphics[ $slot ] ?? null;

			if (
				is_array( $slot_graphic )
				&& isset( $slot_graphic['width'] )
				&& is_scalar( $slot_graphic['width'] )
			) {
				$value = self::sanitize_css_value(
					(string) $slot_graphic['width']
				);

				if ( '' !== $value ) {
					$variables[ $variable ] = $value;
				}
			}
		}

		if ( empty( $variables ) ) {
			return '';
		}

		$rule = self::compile_variable_rule(
			"\t" . $selector,
			$variables,
			"\t"
		);

		return "@media (max-width: 600px) {\n\n"
			. $rule
			. "\n\n}";
	}

	/**
	 * Sanitize a custom property map.
	 *
	 * @param array<array-key, mixed> $variables Variables.
	 * @return array<string, string>
	 */
	private static function sanitize_variables(
		array $variables
	): array {

		$sanitized = array();

		foreach ( $variables as $name => $value ) {
			$name = (string) $name;

			if (
				! in_array(
					$name,
					self::ALLOWED_VARIABLES,
					true
				)
				|| ! is_scalar( $value )
			) {
				continue;
			}

			$value = self::sanitize_css_value(
				(string) $value
			);

			if ( '' === $value ) {
				continue;
			}

			$sanitized[ $name ] = $value;
		}

		return $sanitized;
	}

	/**
	 * Sanitize a CSS value from trusted plugin JSON.
	 *
	 * The compiler still rejects delimiters that could escape the current
	 * declaration even though bundled template JSON is plugin-owned data.
	 *
	 * @param string $value CSS value.
	 * @return string
	 */
	private static function sanitize_css_value(
		string $value
	): string {

		$value = trim( $value );

		if (
			'' === $value
			|| preg_match(
				'/[;{}<>]/',
				$value
			)
		) {
			return '';
		}

		return $value;
	}

	/**
	 * Compile a custom-property rule.
	 *
	 * @param string                $selector  Selector.
	 * @param array<string, string> $variables Variables.
	 * @param string                $indent    Optional rule indentation.
	 * @return string
	 */
	private static function compile_variable_rule(
		string $selector,
		array $variables,
		string $indent = ''
	): string {

		$lines = array(
			$selector . ' {',
		);

		foreach ( $variables as $name => $value ) {
			$lines[] = $indent . "\t" . $name . ': ' . $value . ';';
		}

		$lines[] = $indent . '}';

		return implode(
			"\n",
			$lines
		);
	}

	/**
	 * Compile a standard property rule.
	 *
	 * @param string                $selector   Selector.
	 * @param array<string, string> $properties Properties.
	 * @return string
	 */
	private static function compile_property_rule(
		string $selector,
		array $properties
	): string {

		$lines = array(
			$selector . ' {',
		);

		foreach ( $properties as $name => $value ) {
			$lines[] = "\t" . sanitize_key( (string) $name ) . ': ' . $value . ';';
		}

		$lines[] = '}';

		return implode(
			"\n",
			$lines
		);
	}
}
