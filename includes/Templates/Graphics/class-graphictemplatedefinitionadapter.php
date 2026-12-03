<?php
/**
 * Graphics template definition adapter.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Graphics;

defined( 'ABSPATH' ) || exit;

/**
 * Converts a graphics template JSON definition into the legacy Template model
 * structure consumed by the existing Campaign Builder and renderer services.
 */
final class GraphicTemplateDefinitionAdapter {

	/**
	 * Convert a JSON value to a safe plain-text string.
	 *
	 * @param mixed $value Input value.
	 * @return string
	 */
	private static function scalar_string( $value ): string {
		return is_scalar( $value ) ? (string) $value : '';
	}

	/**
	 * Load and adapt one graphics template JSON file.
	 *
	 * @param string                  $file_path    Absolute path to template.json.
	 * @param array<array-key, mixed> $catalog_item Lightweight catalogue item.
	 * @param string                  $template_id  Requested template ID.
	 * @return array<array-key, mixed>|null
	 */
	public static function load(
		string $file_path,
		array $catalog_item,
		string $template_id
	): ?array {

		$template_id = sanitize_key( $template_id );

		if (
			'' === $template_id
			|| ! file_exists( $file_path )
			|| ! is_readable( $file_path )
		) {
			return null;
		}

		$json = file_get_contents( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local, validated readable JSON file, not a remote URL.

		if ( false === $json ) {
			return null;
		}

		$config = json_decode(
			$json,
			true
		);

		if ( ! is_array( $config ) ) {
			return null;
		}

		$config_id = isset( $config['id'] )
			? sanitize_key( self::scalar_string( $config['id'] ) )
			: '';

		if (
			'' === $config_id
			|| $template_id !== $config_id
		) {
			return null;
		}

		$content = self::build_content_definition(
			$config
		);

		$components = self::build_components(
			$config
		);

		$layout = isset( $config['layout'] ) && is_array( $config['layout'] )
			? $config['layout']
			: array();

		$canvas = isset( $layout['canvas'] ) && is_array( $layout['canvas'] )
			? $layout['canvas']
			: array();

		$width_value = $canvas['width'] ?? null;
		$width       = is_scalar( $width_value ) ? absint( $width_value ) : 700;

		$relative_directory = self::get_relative_directory(
			$file_path
		);

		$taxonomy = isset( $config['taxonomy'] )
			&& is_array( $config['taxonomy'] )
			? $config['taxonomy']
			: array();

		return array(
			'id'             => $template_id,
			'name'           => isset( $config['name'] )
				? sanitize_text_field( self::scalar_string( $config['name'] ) )
				: sanitize_text_field( self::scalar_string( $catalog_item['name'] ?? '' ) ),
			'description'    => isset( $config['description'] )
				? sanitize_text_field( self::scalar_string( $config['description'] ) )
				: sanitize_text_field( self::scalar_string( $catalog_item['description'] ?? '' ) ),
			'version'        => 1,
			'edition'        => isset( $catalog_item['edition'] )
				? sanitize_key( self::scalar_string( $catalog_item['edition'] ) )
				: 'free',
			'campaign_types' => self::get_campaign_types(
				$config,
				$catalog_item
			),
			'layout'         => 'graphic-template',
			'taxonomy'       => array(
				'industries' => self::sanitize_terms(
					$taxonomy['industries'] ?? $catalog_item['industries'] ?? array()
				),
				'goals'      => self::sanitize_terms(
					$taxonomy['goals'] ?? $catalog_item['goals'] ?? array()
				),
				'use_cases'  => self::sanitize_terms(
					$taxonomy['use_cases'] ?? array()
				),
				'occasions'  => self::sanitize_terms(
					$taxonomy['occasions'] ?? $catalog_item['occasions'] ?? array()
				),
				'features'   => self::sanitize_terms(
					$taxonomy['features'] ?? array()
				),
				'devices'    => self::sanitize_terms(
					$taxonomy['devices'] ?? array(
						'desktop',
						'tablet',
						'mobile',
					)
				),
			),
			'content'        => $content,
			'components'     => $components,
			'defaults'       => array(
				'design'           => array(
					'width'          => max( 320, min( 1200, $width ) ),
					'media_position' => 'none',
				),
				'graphic_template' => array(
					'config'             => $config,
					'relative_directory' => $relative_directory,
				),
			),
		);
	}

	/**
	 * Build editable content definitions from content_schema.
	 *
	 * @param array<array-key, mixed> $config Graphics template config.
	 * @return array<array-key, mixed>
	 */
	private static function build_content_definition(
		array $config
	): array {

		$schema = isset( $config['content_schema'] ) && is_array( $config['content_schema'] )
			? $config['content_schema']
			: array();

		$fields = isset( $schema['fields'] ) && is_array( $schema['fields'] )
			? $schema['fields']
			: array();

		$content = array();

		foreach ( $fields as $key => $field ) {

			$key = sanitize_key( (string) $key );

			if (
				'' === $key
				|| ! is_array( $field )
				|| empty( $field['enabled'] )
			) {
				continue;
			}

			if (
				'headline' === $key
				&& isset( $field['parts'] )
				&& is_array( $field['parts'] )
			) {
				foreach ( $field['parts'] as $part ) {

					if ( ! is_array( $part ) ) {
						continue;
					}

					$part_id = isset( $part['id'] )
						? sanitize_key( self::scalar_string( $part['id'] ) )
						: '';

					if ( '' === $part_id ) {
						continue;
					}

					$content[ $part_id ] = array(
						'value'    => isset( $part['default'] )
							? sanitize_text_field( self::scalar_string( $part['default'] ) )
							: '',
						'editable' => ! empty( $field['editable'] ),
					);
				}

				continue;
			}

			if ( 'offer' === $key ) {
				if (
					isset( $field['label'] )
					&& is_array( $field['label'] )
					&& ! empty( $field['label']['enabled'] )
				) {
					$content['offer_label'] = array(
						'value'    => isset( $field['label']['default'] )
							? sanitize_text_field( self::scalar_string( $field['label']['default'] ) )
							: '',
						'editable' => ! empty( $field['editable'] ),
					);
				}

				if (
					isset( $field['value'] )
					&& is_array( $field['value'] )
				) {
					$content['offer_value'] = array(
						'value'    => isset( $field['value']['default'] )
							? sanitize_text_field( self::scalar_string( $field['value']['default'] ) )
							: '',
						'editable' => ! empty( $field['editable'] ),
					);
				}

				continue;
			}

			if ( 'coupon' === $key ) {
				if (
					isset( $field['label'] )
					&& is_array( $field['label'] )
					&& ! empty( $field['label']['enabled'] )
				) {
					$content['coupon_label'] = array(
						'value'    => isset( $field['label']['default'] )
							? sanitize_text_field( self::scalar_string( $field['label']['default'] ) )
							: '',
						'editable' => ! empty( $field['editable'] ),
					);
				}

				if (
					isset( $field['code'] )
					&& is_array( $field['code'] )
				) {
					$content['coupon_code'] = array(
						'value'    => isset( $field['code']['default'] )
							? sanitize_text_field( self::scalar_string( $field['code']['default'] ) )
							: '',
						'editable' => ! empty( $field['editable'] ),
					);
				}

				continue;
			}

			if (
				in_array(
					$key,
					array(
						'features',
						'form',
						'countdown',
					),
					true
				)
			) {
				continue;
			}

			$content[ $key ] = array(
				'value'    => isset( $field['default'] )
					? self::sanitize_default_value(
						$key,
						$field['default']
					)
					: '',
				'editable' => ! empty( $field['editable'] ),
			);
		}

		return $content;
	}

	/**
	 * Build enabled component identifiers.
	 *
	 * @param array<array-key, mixed> $config Graphics template config.
	 * @return array<array-key, mixed>
	 */
	private static function build_components(
		array $config
	): array {

		$schema = isset( $config['content_schema'] ) && is_array( $config['content_schema'] )
			? $config['content_schema']
			: array();

		$order = isset( $schema['order'] ) && is_array( $schema['order'] )
			? $schema['order']
			: array();

		$components = array();

		foreach ( $order as $component ) {
			$component = sanitize_key( self::scalar_string( $component ) );

			if ( '' === $component ) {
				continue;
			}

			$components[] = str_replace(
				'_',
				'-',
				$component
			);
		}

		return array_values(
			array_unique(
				$components
			)
		);
	}

	/**
	 * Resolve campaign types.
	 *
	 * @param array<array-key, mixed> $config       Graphics template config.
	 * @param array<array-key, mixed> $catalog_item Catalogue item.
	 * @return list<string>
	 */
	private static function get_campaign_types(
		array $config,
		array $catalog_item
	): array {

		$presentation = isset( $config['presentation'] ) && is_array( $config['presentation'] )
			? $config['presentation']
			: array();

		$supports = isset( $presentation['supports'] ) && is_array( $presentation['supports'] )
			? $presentation['supports']
			: ( $catalog_item['campaign_types'] ?? array() );

		$types = self::sanitize_terms(
			$supports
		);

		return array_values(
			array_intersect(
				$types,
				array(
					'popup',
					'inline',
				)
			)
		);
	}

	/**
	 * Normalize taxonomy-style terms.
	 *
	 * @param mixed $terms Terms.
	 * @return list<string>
	 */
	private static function sanitize_terms(
		$terms
	): array {

		if ( ! is_array( $terms ) ) {
			return array();
		}

		$sanitized = array();

		foreach ( $terms as $term ) {
			if ( ! is_scalar( $term ) ) {
				continue;
			}

			$key = sanitize_key( (string) $term );
			if ( '' !== $key ) {
				$sanitized[] = $key;
			}
		}

		return array_values( array_unique( $sanitized ) );
	}

	/**
	 * Sanitize a template content default.
	 *
	 * @param string $key   Content key.
	 * @param mixed  $value Default value.
	 * @return string
	 */
	private static function sanitize_default_value(
		string $key,
		$value
	): string {

		if ( ! is_scalar( $value ) ) {
			return '';
		}

		$value = (string) $value;

		if (
			in_array(
				$key,
				array(
					'body',
					'fine_print',
				),
				true
			)
		) {
			return wp_kses_post( $value );
		}

		return sanitize_text_field( $value );
	}

	/**
	 * Resolve the template folder relative to the plugin root.
	 *
	 * @param string $file_path Absolute template.json path.
	 * @return string
	 */
	private static function get_relative_directory(
		string $file_path
	): string {

		$directory = wp_normalize_path(
			dirname( $file_path )
		);

		$plugin_path = wp_normalize_path(
			RAYSLEAD_PLUGIN_PATH
		);

		if ( 0 !== strpos( $directory, $plugin_path ) ) {
			return '';
		}

		return trim(
			substr(
				$directory,
				strlen( $plugin_path )
			),
			'/'
		);
	}
}
