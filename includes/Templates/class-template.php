<?php
/**
 * Template model.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Represents a registered RAYSLEAD master template.
 *
 * @phpstan-type NormalizedDefinition array{
 *     id: string,
 *     name: string,
 *     description: string,
 *     version: int,
 *     edition: string,
 *     campaign_types: list<string>,
 *     layout: string,
 *     taxonomy: array<string, list<string>>,
 *     content: array<array-key, mixed>,
 *     components: array<array-key, mixed>,
 *     defaults: array<array-key, mixed>
 * }
 */
final class Template {

	/**
	 * Template definition.
	 *
	 * @var NormalizedDefinition
	 */
	private array $definition;

	/**
	 * Constructor.
	 *
	 * @param array<array-key, mixed> $definition Template definition.
	 */
	public function __construct( array $definition ) {

		$this->definition = $this->normalize_definition( $definition );
	}

	/**
	 * Get the complete template definition.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_definition(): array {

		return $this->definition;
	}

	/**
	 * Get the template ID.
	 *
	 * @return string
	 */
	public function get_id(): string {

		return $this->definition['id'];
	}

	/**
	 * Get the template name.
	 *
	 * @return string
	 */
	public function get_name(): string {

		return $this->definition['name'];
	}

	/**
	 * Get the template description.
	 *
	 * @return string
	 */
	public function get_description(): string {

		return $this->definition['description'];
	}

	/**
	 * Get the template version.
	 *
	 * @return int
	 */
	public function get_version(): int {

		return $this->definition['version'];
	}

	/**
	 * Get the template edition.
	 *
	 * @return string
	 */
	public function get_edition(): string {

		return $this->definition['edition'];
	}

	/**
	 * Get supported campaign types.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_campaign_types(): array {

		return $this->definition['campaign_types'];
	}

	/**
	 * Get the layout identifier.
	 *
	 * @return string
	 */
	public function get_layout(): string {

		return $this->definition['layout'];
	}

	/**
	 * Get template taxonomy.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_taxonomy(): array {

		return $this->definition['taxonomy'];
	}

	/**
	 * Get template content.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_content(): array {

		return $this->definition['content'];
	}

	/**
	 * Get template components.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_components(): array {

		return $this->definition['components'];
	}

	/**
	 * Get template defaults.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_defaults(): array {

		return $this->definition['defaults'];
	}

	/**
	 * Determine whether the template supports a campaign type.
	 *
	 * @param string $campaign_type Campaign type.
	 * @return bool
	 */
	public function supports_campaign_type( string $campaign_type ): bool {

		return in_array(
			sanitize_key( $campaign_type ),
			$this->definition['campaign_types'],
			true
		);
	}

	/**
	 * Determine whether the template has a taxonomy term.
	 *
	 * @param string $taxonomy Taxonomy key.
	 * @param string $term     Taxonomy term.
	 * @return bool
	 */
	public function has_taxonomy_term(
		string $taxonomy,
		string $term
	): bool {

		if ( ! isset( $this->definition['taxonomy'][ $taxonomy ] ) ) {
			return false;
		}

		return in_array(
			sanitize_key( $term ),
			$this->definition['taxonomy'][ $taxonomy ],
			true
		);
	}

	/**
	 * Normalize a template definition.
	 *
	 * Master definitions are trusted plugin code. Normalization ensures
	 * every registered template exposes the same predictable structure.
	 *
	 * @param array<array-key, mixed> $definition Raw template definition.
	 * @return NormalizedDefinition
	 */
	private function normalize_definition( array $definition ): array {

		$defaults = array(
			'id'             => '',
			'name'           => '',
			'description'    => '',
			'version'        => 1,
			'edition'        => 'free',
			'campaign_types' => array(),
			'layout'         => '',
			'taxonomy'       => array(
				'industries' => array(),
				'goals'      => array(),
				'use_cases'  => array(),
				'occasions'  => array(),
				'features'   => array(),
				'devices'    => array(),
			),
			'content'        => array(),
			'components'     => array(),
			'defaults'       => array(),
		);

		$definition = wp_parse_args(
			$definition,
			$defaults
		);

		$definition['id'] = sanitize_key(
			is_scalar( $definition['id'] ) ? (string) $definition['id'] : ''
		);

		$definition['name'] = sanitize_text_field(
			is_scalar( $definition['name'] ) ? (string) $definition['name'] : ''
		);

		$definition['description'] = sanitize_text_field(
			is_scalar( $definition['description'] ) ? (string) $definition['description'] : ''
		);

		$definition['version'] = max(
			1,
			absint( is_scalar( $definition['version'] ) ? $definition['version'] : 1 )
		);

		$definition['edition'] = sanitize_key(
			is_scalar( $definition['edition'] ) ? (string) $definition['edition'] : ''
		);

		$definition['layout'] = sanitize_key(
			is_scalar( $definition['layout'] ) ? (string) $definition['layout'] : ''
		);

		$definition['campaign_types'] = $this->normalize_terms(
			is_array( $definition['campaign_types'] ) ? $definition['campaign_types'] : array()
		);

		$taxonomy_values = is_array( $definition['taxonomy'] )
			? $definition['taxonomy']
			: array();

		$definition['taxonomy'] = array();

		foreach ( $taxonomy_values as $taxonomy => $values ) {
			if ( ! is_string( $taxonomy ) || ! is_array( $values ) ) {
				continue;
			}

			$definition['taxonomy'][ sanitize_key( $taxonomy ) ] = $this->normalize_terms( $values );
		}

		foreach ( $defaults['taxonomy'] as $taxonomy => $terms ) {
			if ( ! isset( $definition['taxonomy'][ $taxonomy ] ) ) {
				$definition['taxonomy'][ $taxonomy ] = $terms;
			}
		}

		foreach ( array( 'content', 'components', 'defaults' ) as $section ) {
			$definition[ $section ] = is_array( $definition[ $section ] )
				? $definition[ $section ]
				: array();
		}

		return $definition;
	}

	/**
	 * Normalize a list of taxonomy-style terms.
	 *
	 * @param array<array-key, mixed> $terms Terms.
	 * @return list<string>
	 */
	private function normalize_terms( array $terms ): array {

		$normalized = array();

		foreach ( $terms as $term ) {
			if ( ! is_scalar( $term ) ) {
				continue;
			}

			$key = sanitize_key( (string) $term );

			if ( '' !== $key ) {
				$normalized[ $key ] = $key;
			}
		}

		return array_values( $normalized );
	}
}
