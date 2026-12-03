<?php
/**
 * Campaign repository.
 *
 * @package RaysLead
 */

namespace RaysLead\Campaigns;

use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

/**
 * Campaign repository.
 *
 * @phpstan-type CampaignRecord object{
 *     id: int|string,
 *     name: string,
 *     shortcode: string,
 *     display_type: string,
 *     status: string,
 *     settings: string|null,
 *     thank_you_url?: string|null,
 *     template_id?: string|null,
 *     created_at?: string,
 *     updated_at?: string,
 *     views?: int|string|null,
 *     unique_visitors?: int|string|null,
 *     leads?: int|string|null
 * }
 */
class CampaignRepository {

	/**
	 * WordPress database object.
	 *
	 * @var \wpdb
	 */
	private $wpdb;

	/**
	 * Campaign table name.
	 *
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 *
	 * @throws \RuntimeException If the WordPress database object is unavailable.
	 */
	public function __construct() {
		global $wpdb;

		if ( ! $wpdb instanceof \wpdb ) {
			throw new \RuntimeException( esc_html__( 'WordPress database is unavailable.', 'rays-lead-capture' ) );
		}

		$this->wpdb  = $wpdb;
		$this->table = $wpdb->prefix . Constants::TABLE_CAMPAIGNS;
	}

	/**
	 * Insert a campaign.
	 *
	 * @param array<array-key, mixed> $data Campaign data.
	 * @return int|false
	 */
	public function insert( array $data ) {

		$result = $this->wpdb->insert(
			$this->table,
			array(
				'name'          => $data['name'],
				'shortcode'     => $data['shortcode'],
				'thank_you_url' => $data['thank_you_url'] ?? '',
				'display_type'  => $data['display_type'],
				'template_id'   => isset( $data['template_id'] )
					? sanitize_key( \RaysLead\Core\InputValue::text( $data['template_id'] ) )
					: '',
				'status'        => $data['status'],
				'settings'      => wp_json_encode( $data['settings'] ?? array() ),
				'created_at'    => current_time( 'mysql' ),
				'updated_at'    => current_time( 'mysql' ),
			),
			array(
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
			)
		);

		if ( false === $result ) {
			return false;
		}

		return (int) $this->wpdb->insert_id;
	}

	/**
	 * Update a campaign.
	 *
	 * @param int                     $campaign_id Campaign ID.
	 * @param array<array-key, mixed> $data        Campaign data.
	 * @return bool
	 */
	public function update( int $campaign_id, array $data ): bool {

		$result = $this->wpdb->update(
			$this->table,
			array(
				'name'          => $data['name'],
				'shortcode'     => $data['shortcode'],
				'thank_you_url' => $data['thank_you_url'] ?? '',
				'display_type'  => $data['display_type'],
				'template_id'   => isset( $data['template_id'] )
					? sanitize_key( \RaysLead\Core\InputValue::text( $data['template_id'] ) )
					: '',
				'status'        => $data['status'],
				'settings'      => wp_json_encode( $data['settings'] ?? array() ),
				'updated_at'    => current_time( 'mysql' ),
			),
			array(
				'id' => $campaign_id,
			),
			array(
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
				'%s',
			),
			array(
				'%d',
			)
		);

		return false !== $result;
	}

	/**
	 * Get campaign by ID.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return CampaignRecord|null
	 */
	public function get( int $campaign_id ) {

		$sql = $this->wpdb->prepare(
			'SELECT * FROM %i WHERE id = %d',
			$this->table,
			$campaign_id
		);

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var CampaignRecord|null $campaign
		 */
		$campaign = $this->wpdb->get_row( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
		return $campaign;
	}

	/**
	 * Get all campaigns.
	 *
	 * Excludes trashed campaigns by default.
	 *
	 * @return list<CampaignRecord>
	 */
	public function get_all(): array {

		$sql = $this->wpdb->prepare(
			'SELECT *
			FROM %i
			WHERE status != %s
			ORDER BY created_at DESC',
			$this->table,
			Constants::STATUS_TRASHED
		);

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var list<CampaignRecord>|null $rows
		 */
		$rows = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
		return $rows ?? array();
	}

	/**
	 * Get campaigns by status.
	 *
	 * @param string $status Campaign status.
	 * @return list<CampaignRecord>
	 */
	public function get_by_status( string $status ): array {

		$sql = $this->wpdb->prepare(
			'SELECT *
			FROM %i
			WHERE status = %s
			ORDER BY created_at DESC',
			$this->table,
			$status
		);

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var list<CampaignRecord>|null $rows
		 */
		$rows = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
		return $rows ?? array();
	}

	/**
	 * Get campaigns by status with sorting.
	 *
	 * @param string $status  Campaign status.
	 * @param string $orderby Order by column.
	 * @param string $order   Sort order.
	 * @return list<CampaignRecord>
	 */
	public function get_by_status_sorted(
		string $status,
		string $orderby,
		string $order
	): array {

		$allowed_columns = array(
			'id',
			'name',
			'created_at',
		);

		if ( ! in_array( $orderby, $allowed_columns, true ) ) {
			$orderby = 'created_at';
		}

		$order = strtoupper( $order );

		if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
			$order = 'DESC';
		}

		if ( 'ASC' === $order ) {
			$sql = $this->wpdb->prepare(
				'SELECT * FROM %i WHERE status = %s ORDER BY %i ASC',
				$this->table,
				$status,
				$orderby
			);
		} else {
			$sql = $this->wpdb->prepare(
				'SELECT * FROM %i WHERE status = %s ORDER BY %i DESC',
				$this->table,
				$status,
				$orderby
			);
		}

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var list<CampaignRecord>|null $rows
		 */
		$rows = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- SQL was prepared above.
		return $rows ?? array();
	}

	/**
	 * Trash campaign.
	 *
	 * Soft delete.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return bool
	 */
	public function trash( int $campaign_id ): bool {
		$campaign = $campaign_id > 0 ? $this->get( $campaign_id ) : null;

		// Only existing, non-trashed campaigns may enter the trash.
		if ( ! $campaign || Constants::STATUS_TRASHED === $campaign->status ) {
			return false;
		}

		$result = $this->wpdb->update(
			$this->table,
			array(
				'status'     => Constants::STATUS_TRASHED,
				'updated_at' => current_time( 'mysql' ),
			),
			array(
				'id' => $campaign_id,
			),
			array(
				'%s',
				'%s',
			),
			array(
				'%d',
			)
		);

		return 1 === $result;
	}

	/**
	 * Restore campaign.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return bool
	 */
	public function restore( int $campaign_id ): bool {
		$campaign = $campaign_id > 0 ? $this->get( $campaign_id ) : null;

		// Only trashed campaigns may be restored.
		if ( ! $campaign || Constants::STATUS_TRASHED !== $campaign->status ) {
			return false;
		}

		$result = $this->wpdb->update(
			$this->table,
			array(
				'status'     => Constants::STATUS_DRAFT,
				'updated_at' => current_time( 'mysql' ),
			),
			array(
				'id' => $campaign_id,
			),
			array(
				'%s',
				'%s',
			),
			array(
				'%d',
			)
		);

		return 1 === $result;
	}

	/**
	 * Permanently delete campaign.
	 *
	 * Reserved for cleanup operations.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return bool
	 */
	public function delete( int $campaign_id ): bool {

		$result = $this->wpdb->delete(
			$this->table,
			array(
				'id' => $campaign_id,
			),
			array(
				'%d',
			)
		);

		return false !== $result;
	}

	/**
	 * Permanently delete a trashed campaign and its RLC analytics events.
	 *
	 * @param int $campaign_id Campaign identifier.
	 * @return bool Success.
	 */
	public function delete_trashed_with_events( int $campaign_id ): bool {
		if ( $campaign_id <= 0 ) {
			return false;
		}

		$campaign = $this->get( $campaign_id );
		if ( ! $campaign || Constants::STATUS_TRASHED !== $campaign->status ) {
			return false;
		}

		$events_table = $this->wpdb->prefix . Constants::TABLE_EVENTS;
		$this->wpdb->query( 'START TRANSACTION' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Atomic delete.

		$events_deleted = $this->wpdb->delete(
			$events_table,
			array( 'campaign_id' => $campaign_id ),
			array( '%d' )
		);
		if ( false === $events_deleted ) {
			$this->wpdb->query( 'ROLLBACK' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Undo failed delete.
			return false;
		}

		$campaign_deleted = $this->wpdb->delete(
			$this->table,
			array(
				'id'     => $campaign_id,
				'status' => Constants::STATUS_TRASHED,
			),
			array( '%d', '%s' )
		);
		if ( 1 !== $campaign_deleted ) {
			$this->wpdb->query( 'ROLLBACK' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Undo failed delete.
			return false;
		}

		$this->wpdb->query( 'COMMIT' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Commit deletions.
		return true;
	}

	/**
	 * Count active campaigns.
	 *
	 * @return int
	 */
	public function count(): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*)
			FROM %i
			WHERE status != %s',
			$this->table,
			Constants::STATUS_TRASHED
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Count campaigns by status.
	 *
	 * @param string $status Campaign status.
	 * @return int
	 */
	public function count_by_status(
		string $status
	): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*)
    		FROM %i
    		WHERE status = %s',
			$this->table,
			$status
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Count all campaigns including trashed.
	 *
	 * @return int
	 */
	public function count_all(): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*) FROM %i',
			$this->table
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Search campaigns.
	 *
	 * Searches by campaign name,
	 * shortcode, or ID.
	 *
	 * @param string $search Search term.
	 * @return list<CampaignRecord>
	 */
	public function search(
		string $search
	): array {

		$search = trim( $search );

		if ( '' === $search ) {
			return $this->get_all();
		}

		$like = '%' . $this->wpdb->esc_like( $search ) . '%';

		$sql = $this->wpdb->prepare(
			'SELECT *
    		FROM %i
    		WHERE status != %s
    		AND (
    			name LIKE %s
    			OR shortcode LIKE %s
    			OR CAST(id AS CHAR) LIKE %s
    		)
    		ORDER BY created_at DESC',
			$this->table,
			Constants::STATUS_TRASHED,
			$like,
			$like,
			$like
		);

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var list<CampaignRecord>|null $rows
		 */
		$rows = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
		return $rows ?? array();
	}

	/**
	 * Get campaigns with sorting.
	 *
	 * @param string $orderby Order by column.
	 * @param string $order   Sort order.
	 * @return list<CampaignRecord>
	 */
	public function get_all_sorted(
		string $orderby,
		string $order
	): array {

		$allowed_columns = array(
			'id',
			'name',
			'created_at',
		);

		if ( ! in_array( $orderby, $allowed_columns, true ) ) {
			$orderby = 'created_at';
		}

		$order = strtoupper( $order );

		if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
			$order = 'DESC';
		}

		if ( 'ASC' === $order ) {
			$sql = $this->wpdb->prepare(
				'SELECT * FROM %i WHERE status != %s ORDER BY %i ASC',
				$this->table,
				Constants::STATUS_TRASHED,
				$orderby
			);
		} else {
			$sql = $this->wpdb->prepare(
				'SELECT * FROM %i WHERE status != %s ORDER BY %i DESC',
				$this->table,
				Constants::STATUS_TRASHED,
				$orderby
			);
		}

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var list<CampaignRecord>|null $rows
		 */
		$rows = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- SQL was prepared above.
		return $rows ?? array();
	}

	/**
	 * Search campaigns with analytics.
	 *
	 * @param string $search Search term.
	 * @return array<array-key, mixed>
	 */
	public function search_with_stats( string $search ): array {

		$search = trim( $search );

		if ( '' === $search ) {
			return $this->get_with_stats( 'all', 'created_at', 'DESC' );
		}

		$like         = '%' . $this->wpdb->esc_like( $search ) . '%';
		$events_table = $this->wpdb->prefix . Constants::TABLE_EVENTS;

		$sql = $this->wpdb->prepare(
			"SELECT
    			c.*,
    			SUM( CASE WHEN e.event_type = %s THEN 1 ELSE 0 END ) AS views,
    			COUNT( DISTINCT CASE WHEN e.event_type = %s AND e.visitor_id IS NOT NULL AND e.visitor_id <> '' THEN e.visitor_id END ) AS unique_visitors,
    			SUM( CASE WHEN e.event_type = %s THEN 1 ELSE 0 END ) AS leads
    		FROM %i c
    		LEFT JOIN %i e ON e.campaign_id = c.id
    		WHERE c.status != %s
    		AND (
    			c.name LIKE %s
    			OR c.shortcode LIKE %s
    			OR CAST( c.id AS CHAR ) LIKE %s
    		)
    		GROUP BY c.id
    		ORDER BY c.created_at DESC",
			Constants::EVENT_VIEW,
			Constants::EVENT_VIEW,
			Constants::EVENT_SUBMISSION,
			$this->table,
			$events_table,
			Constants::STATUS_TRASHED,
			$like,
			$like,
			$like
		);

		/**
		 * Result from a prepared campaign database query.
		 *
		 * @var list<CampaignRecord>|null $rows
		 */
		$rows = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
		return $rows ?? array();
	}

	/**
	 * Get campaigns with analytics.
	 *
	 * Supports sorting by analytics columns.
	 *
	 * @param string $status  Campaign status filter.
	 * @param string $orderby Order by column.
	 * @param string $order   Sort order.
	 * @return array<array-key, mixed>
	 */
	public function get_with_stats(
		string $status,
		string $orderby,
		string $order
	): array {

		$allowed_columns = array(
			'id',
			'name',
			'created_at',
			'views',
			'unique_visitors',
			'leads',
		);

		if ( ! in_array( $orderby, $allowed_columns, true ) ) {
			$orderby = 'created_at';
		}

		$order = strtoupper( $order );

		if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
			$order = 'DESC';
		}

		$events_table = $this->wpdb->prefix . Constants::TABLE_EVENTS;

		/*
		 * Preserve the "all" filter without interpolating SQL fragments.
		 * Both identifiers and all filter values use prepared placeholders.
		*/

		if ( 'ASC' === $order ) {
			$sql = $this->wpdb->prepare(
				"SELECT
    				c.*,
    				SUM( CASE WHEN e.event_type = %s THEN 1 ELSE 0 END ) AS views,
    				COUNT( DISTINCT CASE WHEN e.event_type = %s AND e.visitor_id IS NOT NULL AND e.visitor_id <> '' THEN e.visitor_id END ) AS unique_visitors,
    				SUM( CASE WHEN e.event_type = %s THEN 1 ELSE 0 END ) AS leads
    			FROM %i c
    			LEFT JOIN %i e ON e.campaign_id = c.id
    			WHERE ( ( %s = 'all' AND c.status IN ( 'active', 'draft' ) ) OR c.status = %s )
    			GROUP BY c.id
    			ORDER BY %i ASC",
				Constants::EVENT_VIEW,
				Constants::EVENT_VIEW,
				Constants::EVENT_SUBMISSION,
				$this->table,
				$events_table,
				$status,
				$status,
				$orderby
			);
		} else {
			$sql = $this->wpdb->prepare(
				"SELECT
    				c.*,
    				SUM( CASE WHEN e.event_type = %s THEN 1 ELSE 0 END ) AS views,
    				COUNT( DISTINCT CASE WHEN e.event_type = %s AND e.visitor_id IS NOT NULL AND e.visitor_id <> '' THEN e.visitor_id END ) AS unique_visitors,
    				SUM( CASE WHEN e.event_type = %s THEN 1 ELSE 0 END ) AS leads
    			FROM %i c
    			LEFT JOIN %i e ON e.campaign_id = c.id
    			WHERE ( ( %s = 'all' AND c.status IN ( 'active', 'draft' ) ) OR c.status = %s )
    			GROUP BY c.id
    			ORDER BY %i DESC",
				Constants::EVENT_VIEW,
				Constants::EVENT_VIEW,
				Constants::EVENT_SUBMISSION,
				$this->table,
				$events_table,
				$status,
				$status,
				$orderby
			);
		}

		$results = $this->wpdb->get_results( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Both branches prepare every value and identifier.

		return is_array( $results ) ? $results : array();
	}
}
