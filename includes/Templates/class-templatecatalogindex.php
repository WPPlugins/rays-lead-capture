<?php
/**
 * Template catalogue index.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Provides lightweight access to the RAYSLEAD template catalogue.
 *
 * Index records are split into small shard files. Full template definitions
 * are never loaded by this class.
 */
final class TemplateCatalogIndex {

	/**
	 * Default number of catalogue items per page.
	 *
	 * @var int
	 */
	public const DEFAULT_PER_PAGE = 24;

	/**
	 * Maximum number of items that may be requested at once.
	 *
	 * @var int
	 */
	private const MAX_PER_PAGE = 30;

	/**
	 * Index manifest file.
	 *
	 * @var string
	 */
	private string $manifest_file;

	/**
	 * Loaded manifest.
	 *
	 * @var list<array{file: string, industries?: list<string>}>|null
	 */
	private ?array $manifest = null;

	/**
	 * Loaded index records.
	 *
	 * @var array<string, array<array-key, mixed>>
	 */
	private array $index = array();

	/**
	 * Loaded shard file paths.
	 *
	 * @var array<string, bool>
	 */
	private array $loaded_shards = array();

	/**
	 * Constructor.
	 *
	 * @param string $manifest_file Optional manifest path.
	 */
	public function __construct(
		string $manifest_file = ''
	) {

		$this->manifest_file = '' !== $manifest_file
			? $manifest_file
			: __DIR__ . '/Data/index-manifest.php';
	}

	/**
	 * Get one catalogue item.
	 *
	 * Shards are loaded one at a time until the requested ID is found.
	 *
	 * @param string $template_id Template ID.
	 * @return array<array-key, mixed>|null
	 */
	public function get(
		string $template_id
	): ?array {

		$template_id = sanitize_key(
			$template_id
		);

		if ( '' === $template_id ) {
			return null;
		}

		if ( isset( $this->index[ $template_id ] ) ) {
			return $this->index[ $template_id ];
		}

		foreach ( $this->get_manifest() as $shard ) {

			$this->load_shard(
				$shard
			);

			if ( isset( $this->index[ $template_id ] ) ) {
				return $this->index[ $template_id ];
			}
		}

		return null;
	}

	/**
	 * Query lightweight catalogue metadata.
	 *
	 * @param array<array-key, mixed> $args Query arguments.
	 * @return array<array-key, mixed>
	 */
	public function query(
		array $args = array()
	): array {

		$args = wp_parse_args(
			$args,
			array(
				'search'            => '',
				'campaign_type'     => '',
				'industry'          => '',
				'goal'              => '',
				'conversion_action' => '',
				'occasion'          => '',
				'edition'           => '',
				'orderby'           => 'priority',
				'order'             => 'asc',
				'page'              => 1,
				'per_page'          => self::DEFAULT_PER_PAGE,
			)
		);

		$args = $this->sanitize_query_args(
			$args
		);

		$this->load_query_shards(
			$args['industry']
		);

		$items = array_values(
			array_filter(
				$this->index,
				function ( array $item ) use ( $args ): bool {

					return $this->matches_query(
						$item,
						$args
					);
				}
			)
		);

		$this->sort_items(
			$items,
			$args['orderby'],
			$args['order']
		);

		$total = count(
			$items
		);

		$total_pages = max(
			1,
			(int) ceil(
				$total / $args['per_page']
			)
		);

		$page = min(
			$args['page'],
			$total_pages
		);

		$offset = (
			$page - 1
		) * $args['per_page'];

		return array(
			'items'       => array_slice(
				$items,
				$offset,
				$args['per_page']
			),
			'total'       => $total,
			'total_pages' => $total_pages,
			'page'        => $page,
			'per_page'    => $args['per_page'],
		);
	}

	/**
	 * Get available taxonomy filter values.
	 *
	 * @param string $taxonomy Taxonomy key.
	 * @return array<array-key, mixed>
	 */
	public function get_filter_values(
		string $taxonomy
	): array {

		$taxonomy = sanitize_key(
			$taxonomy
		);

		$allowed = array(
			'industries',
			'goals',
			'conversion_actions',
			'occasions',
			'campaign_types',
			'editions',
		);

		if ( ! in_array( $taxonomy, $allowed, true ) ) {
			return array();
		}

		$this->load_query_shards();

		$values = array();

		foreach ( $this->index as $item ) {

			foreach (
				$this->get_item_values(
					$item,
					$taxonomy
				)
				as $value
			) {
				$values[ $value ] = $value;
			}
		}

		ksort(
			$values,
			SORT_NATURAL | SORT_FLAG_CASE
		);

		return array_values(
			$values
		);
	}

	/**
	 * Load catalogue shards needed by the current query.
	 *
	 * @param string $industry Optional industry filter.
	 * @return void
	 */
	private function load_query_shards(
		string $industry = ''
	): void {

		foreach ( $this->get_manifest() as $shard ) {

			if (
				'' !== $industry
				&& isset( $shard['industries'] )
				&& ! in_array(
					$industry,
					array_map(
						'sanitize_key',
						$shard['industries']
					),
					true
				)
			) {
				continue;
			}

			$this->load_shard(
				$shard
			);
		}
	}

	/**
	 * Get index shard manifest.
	 *
	 * @return list<array{file: string, industries?: list<string>}>
	 */
	private function get_manifest(): array {

		if ( null !== $this->manifest ) {
			return $this->manifest;
		}

		$this->manifest = array();

		if ( ! file_exists( $this->manifest_file ) ) {
			return $this->manifest;
		}

		$manifest = require $this->manifest_file;

		if ( ! is_array( $manifest ) ) {
			return $this->manifest;
		}

		foreach ( $manifest as $shard ) {

			if (
				! is_array( $shard )
				|| ! isset( $shard['file'] )
				|| ! is_string( $shard['file'] )
				|| '' === $shard['file']
			) {
				continue;
			}

			$normalized_shard = array(
				'file' => $shard['file'],
			);
			if ( isset( $shard['industries'] ) && is_array( $shard['industries'] ) ) {
				$normalized_shard['industries'] = \RaysLead\Core\InputValue::texts( $shard['industries'] );
			}
			$this->manifest[] = $normalized_shard;
		}

		return $this->manifest;
	}

	/**
	 * Load one lightweight index shard.
	 *
	 * @param array{file: string, industries?: list<string>} $shard Shard manifest record.
	 * @return void
	 */
	private function load_shard(
		array $shard
	): void {

		$relative_file = ltrim( $shard['file'], '/\\' );

		if ( '' === $relative_file ) {
			return;
		}

		$file = __DIR__ . '/Data/' . $relative_file;

		if ( isset( $this->loaded_shards[ $file ] ) ) {
			return;
		}

		$this->loaded_shards[ $file ] = true;

		if ( ! file_exists( $file ) ) {
			return;
		}

		$items = require $file;

		if ( ! is_array( $items ) ) {
			return;
		}

		foreach ( $items as $template_id => $item ) {

			if ( ! is_array( $item ) ) {
				continue;
			}

			$template_id = sanitize_key(
				(string) $template_id
			);

			$item_id = isset( $item['id'] )
				? sanitize_key(
					\RaysLead\Core\InputValue::text( $item['id'] )
				)
				: '';

			if (
				'' === $template_id
				|| $template_id !== $item_id
			) {
				continue;
			}

			$item['id'] = $template_id;

			$this->index[ $template_id ] = $item;
		}
	}

	/**
	 * Sanitize query arguments.
	 *
	 * @param array<array-key, mixed> $args Query arguments.
	 * @return array{search: string, campaign_type: string, industry: string, goal: string, conversion_action: string, occasion: string, edition: string, orderby: string, order: string, page: int, per_page: int}
	 */
	private function sanitize_query_args(
		array $args
	): array {

		$orderby = sanitize_key(
			\RaysLead\Core\InputValue::text( $args['orderby'] )
		);

		if (
			! in_array(
				$orderby,
				array(
					'priority',
					'name',
					'newest',
					'industry',
				),
				true
			)
		) {
			$orderby = 'priority';
		}

		$order = strtolower(
			sanitize_key(
				\RaysLead\Core\InputValue::text( $args['order'] )
			)
		);

		if ( ! in_array( $order, array( 'asc', 'desc' ), true ) ) {
			$order = 'asc';
		}

		$per_page = absint(
			\RaysLead\Core\InputValue::integer(
				$args['per_page']
			)
		);

		if ( 1 > $per_page ) {
			$per_page = self::DEFAULT_PER_PAGE;
		}

		return array(
			'search'            => sanitize_text_field(
				\RaysLead\Core\InputValue::text( $args['search'] )
			),
			'campaign_type'     => sanitize_key(
				\RaysLead\Core\InputValue::text( $args['campaign_type'] )
			),
			'industry'          => sanitize_key(
				\RaysLead\Core\InputValue::text( $args['industry'] )
			),
			'goal'              => sanitize_key(
				\RaysLead\Core\InputValue::text( $args['goal'] )
			),
			'conversion_action' => sanitize_key(
				\RaysLead\Core\InputValue::text( $args['conversion_action'] )
			),
			'occasion'          => sanitize_key(
				\RaysLead\Core\InputValue::text( $args['occasion'] )
			),
			'edition'           => sanitize_key(
				\RaysLead\Core\InputValue::text( $args['edition'] )
			),
			'orderby'           => $orderby,
			'order'             => $order,
			'page'              => max(
				1,
				absint(
					\RaysLead\Core\InputValue::integer(
						$args['page']
					)
				)
			),
			'per_page'          => min(
				self::MAX_PER_PAGE,
				$per_page
			),
		);
	}

	/**
	 * Determine whether an item matches the query.
	 *
	 * @param array<array-key, mixed> $item Item.
	 * @param array<array-key, mixed> $args Query arguments.
	 * @return bool
	 */
	private function matches_query(
		array $item,
		array $args
	): bool {

		$map = array(
			'campaign_type'     => 'campaign_types',
			'industry'          => 'industries',
			'goal'              => 'goals',
			'conversion_action' => 'conversion_actions',
			'occasion'          => 'occasions',
			'edition'           => 'editions',
		);

		foreach ( $map as $argument => $taxonomy ) {

			if (
				'' !== $args[ $argument ]
				&& ! in_array(
					$args[ $argument ],
					$this->get_item_values(
						$item,
						$taxonomy
					),
					true
				)
			) {
				return false;
			}
		}

		if (
			'' !== $args['search']
			&& ! $this->matches_search(
				$item,
				\RaysLead\Core\InputValue::text( $args['search'] )
			)
		) {
			return false;
		}

		return true;
	}

	/**
	 * Get normalized values for one taxonomy key.
	 *
	 * @param array<array-key, mixed> $item     Item.
	 * @param string                  $taxonomy Taxonomy.
	 * @return list<string>
	 */
	private function get_item_values(
		array $item,
		string $taxonomy
	): array {

		if ( 'editions' === $taxonomy ) {
			$values = isset( $item['edition'] )
				? array(
					$item['edition'],
				)
				: array();
		} else {
			$values = $item[ $taxonomy ] ?? array();
		}

		if ( ! is_array( $values ) ) {
			return array();
		}

		return array_values(
			array_unique(
				array_filter(
					array_map(
						'sanitize_key',
						\RaysLead\Core\InputValue::texts( $values )
					)
				)
			)
		);
	}

	/**
	 * Determine whether a catalogue item matches a search phrase.
	 *
	 * @param array<array-key, mixed> $item   Item.
	 * @param string                  $search Search phrase.
	 * @return bool
	 */
	private function matches_search(
		array $item,
		string $search
	): bool {

		$search = strtolower(
			trim(
				$search
			)
		);

		$parts = array(
			$item['id'] ?? '',
			$item['name'] ?? '',
			$item['description'] ?? '',
			$item['primary_industry_label'] ?? '',
			$item['primary_goal_label'] ?? '',
			$item['primary_conversion_action_label'] ?? '',
			$item['primary_occasion_label'] ?? '',
			$item['planned_layout_family'] ?? '',
		);

		foreach (
			array(
				'industries',
				'goals',
				'conversion_actions',
				'occasions',
			)
			as $taxonomy
		) {
			if (
				isset( $item[ $taxonomy ] )
				&& is_array( $item[ $taxonomy ] )
			) {
				$parts = array_merge(
					$parts,
					$item[ $taxonomy ]
				);
			}
		}

		return false !== strpos(
			strtolower(
				implode(
					' ',
					\RaysLead\Core\InputValue::texts( $parts )
				)
			),
			$search
		);
	}

	/**
	 * Sort query results.
	 *
	 * @param list<array<array-key, mixed>> $items Items.
	 * @param string                        $orderby Sort field.
	 * @param string                        $order   Sort direction.
	 * @return void
	 */
	private function sort_items(
		array &$items,
		string $orderby,
		string $order
	): void {

		usort(
			$items,
			static function (
				array $item_a,
				array $item_b
			) use (
				$orderby,
				$order
			): int {

				switch ( $orderby ) {

					case 'name':
						$result = strnatcasecmp(
							\RaysLead\Core\InputValue::text( $item_a['name'] ?? '' ),
							\RaysLead\Core\InputValue::text( $item_b['name'] ?? '' )
						);
						break;

					case 'newest':
						$result = \RaysLead\Core\InputValue::integer( $item_b['catalogue_order'] ?? 0 )
							<=> \RaysLead\Core\InputValue::integer( $item_a['catalogue_order'] ?? 0 );
						break;

					case 'industry':
						$result = strnatcasecmp(
							\RaysLead\Core\InputValue::text( $item_a['primary_industry_label'] ?? '' ),
							\RaysLead\Core\InputValue::text( $item_b['primary_industry_label'] ?? '' )
						);
						break;

					case 'priority':
					default:
						$weight = array(
							'high'   => 1,
							'medium' => 2,
							'low'    => 3,
						);

						$result = (
							$weight[ sanitize_key( \RaysLead\Core\InputValue::text( $item_a['priority'] ?? '' ) ) ] ?? 9
						) <=> (
							$weight[ sanitize_key( \RaysLead\Core\InputValue::text( $item_b['priority'] ?? '' ) ) ] ?? 9
						);

						if ( 0 === $result ) {
							$result = \RaysLead\Core\InputValue::integer( $item_a['catalogue_order'] ?? 0 )
								<=> \RaysLead\Core\InputValue::integer( $item_b['catalogue_order'] ?? 0 );
						}
						break;
				}

				if ( 0 === $result ) {
					$result = strnatcasecmp(
						\RaysLead\Core\InputValue::text( $item_a['name'] ?? '' ),
						\RaysLead\Core\InputValue::text( $item_b['name'] ?? '' )
					);
				}

				return 'desc' === $order
					? -$result
					: $result;
			}
		);
	}
}
