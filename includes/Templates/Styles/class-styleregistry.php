<?php
/**
 * Template style registry.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Styles;

defined( 'ABSPATH' ) || exit;

/**
 * Stores and exposes the registered RAYSLEAD template styles.
 *
 * Style IDs are stable identifiers used by template definitions and
 * campaign-level design overrides. Each style also contains metadata
 * used by the Campaign Editor style browser.
 *
 * @phpstan-type StyleDefinition array{
 *     id: string,
 *     name: string,
 *     file: string,
 *     category: string,
 *     badge: string,
 *     description: string
 * }
 */
final class StyleRegistry {

	/**
	 * Registered styles.
	 *
	 * @var array<string, StyleDefinition>
	 */
	private array $styles = array();

	/**
	 * Register a template style.
	 *
	 * @param string                  $style_id   Style identifier.
	 * @param array<array-key, mixed> $definition Style definition.
	 * @return void
	 */
	public function register(
		string $style_id,
		array $definition
	): void {

		$style_id = sanitize_key(
			$style_id
		);

		/*
		 * A style without a valid identifier cannot be referenced safely
		 * by templates or campaign-level design settings.
		 */
		if ( '' === $style_id ) {
			return;
		}

		/*
		 * Every registered style requires a human-readable name and the
		 * relative filename of its stylesheet.
		 */
		if (
			! isset( $definition['name'], $definition['file'] )
			|| ! is_string( $definition['name'] )
			|| ! is_string( $definition['file'] )
			|| '' === trim( $definition['name'] )
			|| '' === trim( $definition['file'] )
		) {
			return;
		}

		/*
		 * Normalize the appearance badge.
		 *
		 * The badge describes whether the style is primarily intended for
		 * a light or dark presentation. Unknown values fall back to light
		 * so consumers of the registry always receive a predictable value.
		 */
		$badge = isset( $definition['badge'] ) && is_string( $definition['badge'] )
			? sanitize_key( $definition['badge'] )
			: 'light';

		if (
			! in_array(
				$badge,
				array(
					'light',
					'dark',
				),
				true
			)
		) {
			$badge = 'light';
		}

		/*
		 * Store the normalized style definition.
		 *
		 * Category and description are optional registry metadata. This
		 * allows older or very simple styles to remain valid while richer
		 * styles can be categorized in the Campaign Editor.
		 */
		$stylesheet_file = self::sanitize_stylesheet_path(
			$definition['file']
		);

		if ( '' === $stylesheet_file ) {
			return;
		}

		$this->styles[ $style_id ] = array(
			'id'          => $style_id,
			'name'        => sanitize_text_field(
				$definition['name']
			),
			'file'        => $stylesheet_file,
			'category'    => isset( $definition['category'] ) && is_string( $definition['category'] )
				? sanitize_text_field(
					$definition['category']
				)
				: '',
			'badge'       => $badge,
			'description' => isset( $definition['description'] ) && is_string( $definition['description'] )
				? sanitize_text_field(
					$definition['description']
				)
				: '',
		);
	}

	/**
	 * Sanitize a stylesheet path relative to assets/templates/styles/.
	 *
	 * Subdirectories are supported, but traversal and non-CSS files are not.
	 *
	 * @param string $file Relative stylesheet path.
	 * @return string
	 */
	private static function sanitize_stylesheet_path(
		string $file
	): string {

		$file = wp_normalize_path(
			trim( $file )
		);

		$file = ltrim(
			$file,
			'/'
		);

		if (
			'' === $file
			|| false !== strpos( $file, '..' )
			|| '.css' !== strtolower( substr( $file, -4 ) )
		) {
			return '';
		}

		$segments = array_filter(
			explode( '/', $file ),
			static function ( $segment ): bool {
				return '' !== $segment;
			}
		);

		$segments = array_map(
			'sanitize_file_name',
			$segments
		);

		return implode(
			'/',
			$segments
		);
	}

	/**
	 * Determine whether a style is registered.
	 *
	 * @param string $style_id Style identifier.
	 * @return bool
	 */
	public function has(
		string $style_id
	): bool {

		$style_id = sanitize_key(
			$style_id
		);

		return isset(
			$this->styles[ $style_id ]
		);
	}

	/**
	 * Get a registered style.
	 *
	 * @param string $style_id Style identifier.
	 * @return StyleDefinition|null
	 */
	public function get(
		string $style_id
	): ?array {

		$style_id = sanitize_key(
			$style_id
		);

		if ( ! $this->has( $style_id ) ) {
			return null;
		}

		return $this->styles[ $style_id ];
	}

	/**
	 * Get all registered styles.
	 *
	 * @return array<string, StyleDefinition>
	 */
	public function all(): array {

		return $this->styles;
	}

	/**
	 * Get styles belonging to a specific category.
	 *
	 * Category matching is case-insensitive because categories are
	 * human-readable labels rather than stable identifiers.
	 *
	 * @param string $category Category name.
	 * @return array<string, StyleDefinition>
	 */
	public function get_by_category(
		string $category
	): array {

		$category = sanitize_text_field(
			$category
		);

		if ( '' === $category ) {
			return array();
		}

		return array_filter(
			$this->styles,
			static function ( array $style ) use ( $category ): bool {

				return 0 === strcasecmp(
					$style['category'],
					$category
				);
			}
		);
	}

	/**
	 * Get styles belonging to a specific appearance group.
	 *
	 * @param string $badge Appearance badge. Expected values are light or dark.
	 * @return array<string, StyleDefinition>
	 */
	public function get_by_badge(
		string $badge
	): array {

		$badge = sanitize_key(
			$badge
		);

		if (
			! in_array(
				$badge,
				array(
					'light',
					'dark',
				),
				true
			)
		) {
			return array();
		}

		return array_filter(
			$this->styles,
			static function ( array $style ) use ( $badge ): bool {

				return $badge === $style['badge'];
			}
		);
	}

	/**
	 * Get all unique style categories.
	 *
	 * Categories are returned alphabetically for predictable presentation
	 * in the Campaign Editor style browser.
	 *
	 * @return list<string>
	 */
	public function get_categories(): array {

		$categories = array();

		foreach ( $this->styles as $style ) {

			if ( '' === $style['category'] ) {
				continue;
			}

			$categories[ $style['category'] ] = $style['category'];
		}

		$categories = array_values(
			$categories
		);

		natcasesort(
			$categories
		);

		return array_values(
			$categories
		);
	}

	/**
	 * Get the number of registered styles.
	 *
	 * @return int
	 */
	public function count(): int {

		return count(
			$this->styles
		);
	}
}
