<?php
/**
 * Template query.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Filters registered templates.
 */
final class TemplateQuery {

	/**
	 * Template registry.
	 *
	 * @var TemplateRegistry
	 */
	private TemplateRegistry $registry;

	/**
	 * Constructor.
	 *
	 * @param TemplateRegistry $registry Template registry.
	 */
	public function __construct(
		TemplateRegistry $registry
	) {

		$this->registry = $registry;
	}

	/**
	 * Query templates.
	 *
	 * Supported arguments:
	 *
	 * - campaign_type
	 * - industry
	 * - goal
	 * - use_case
	 * - occasion
	 * - feature
	 * - device
	 * - edition
	 * - search
	 *
	 * @param array<array-key, mixed> $args Query arguments.
	 * @return array<string, Template>
	 */
	public function get( array $args = array() ): array {

		$args = wp_parse_args(
			$args,
			array(
				'campaign_type' => '',
				'industry'      => '',
				'goal'          => '',
				'use_case'      => '',
				'occasion'      => '',
				'feature'       => '',
				'device'        => '',
				'edition'       => '',
				'search'        => '',
			)
		);

		$templates = $this->registry->all();

		return array_filter(
			$templates,
			function ( Template $template ) use ( $args ): bool {

				return $this->matches(
					$template,
					$args
				);
			}
		);
	}

	/**
	 * Determine whether a template matches query arguments.
	 *
	 * @param Template                $template Template.
	 * @param array<array-key, mixed> $args     Query arguments.
	 * @return bool
	 */
	private function matches(
		Template $template,
		array $args
	): bool {

		if (
			'' !== $args['campaign_type']
			&& ! $template->supports_campaign_type(
				\RaysLead\Core\InputValue::text( $args['campaign_type'] )
			)
		) {
			return false;
		}

		if (
			'' !== $args['edition']
			&& sanitize_key( \RaysLead\Core\InputValue::text( $args['edition'] ) ) !== $template->get_edition()
		) {
			return false;
		}

		$taxonomy_map = array(
			'industry' => 'industries',
			'goal'     => 'goals',
			'use_case' => 'use_cases',
			'occasion' => 'occasions',
			'feature'  => 'features',
			'device'   => 'devices',
		);

		foreach ( $taxonomy_map as $argument => $taxonomy ) {
			if (
				'' !== $args[ $argument ]
				&& ! $template->has_taxonomy_term(
					$taxonomy,
					\RaysLead\Core\InputValue::text( $args[ $argument ] )
				)
			) {
				return false;
			}
		}

		if (
			'' !== $args['search']
			&& ! $this->matches_search(
				$template,
				\RaysLead\Core\InputValue::text( $args['search'] )
			)
		) {
			return false;
		}

		return true;
	}

	/**
	 * Determine whether a template matches a search phrase.
	 *
	 * @param Template $template Template.
	 * @param string   $search   Search phrase.
	 * @return bool
	 */
	private function matches_search(
		Template $template,
		string $search
	): bool {

		$search = sanitize_text_field(
			$search
		);

		if ( '' === $search ) {
			return true;
		}

		$taxonomy = $template->get_taxonomy();

		$haystack = array(
			$template->get_name(),
			$template->get_description(),
			implode(
				' ',
				array_merge(
					\RaysLead\Core\InputValue::texts( $taxonomy['industries'] ?? array() ),
					\RaysLead\Core\InputValue::texts( $taxonomy['goals'] ?? array() ),
					\RaysLead\Core\InputValue::texts( $taxonomy['use_cases'] ?? array() ),
					\RaysLead\Core\InputValue::texts( $taxonomy['occasions'] ?? array() ),
					\RaysLead\Core\InputValue::texts( $taxonomy['features'] ?? array() )
				)
			),
		);

		return false !== stripos(
			implode( ' ', $haystack ),
			$search
		);
	}
}
