<?php
/**
 * Event repository.
 *
 * Handles database operations for campaign events.
 *
 * @package RaysLead
 */

namespace RaysLead\Analytics;

use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

/**
 * Event repository.
 */
class EventRepository {

	/**
	 * WordPress database object.
	 *
	 * @var \wpdb
	 */
	private $wpdb;

	/**
	 * Events table name.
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
		$this->table = $wpdb->prefix . Constants::TABLE_EVENTS;
	}

	/**
	 * Insert event.
	 *
	 * Creates a new campaign event record.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $event_type Event type.
	 * @param string $visitor_id Visitor identifier.
	 * @param string $page_url Current page URL.
	 * @return int|false
	 */
	public function insert(
		int $campaign_id,
		string $event_type,
		string $visitor_id = '',
		string $page_url = ''
	) {

		// Validate the data contract at the final persistence boundary.
		// A caller must not be able to write arbitrary event categories or identities.
		if (
			$campaign_id <= 0
			|| ! in_array(
				$event_type,
				array(
					Constants::EVENT_VIEW,
					Constants::EVENT_OPEN,
					Constants::EVENT_SUBMIT,
					Constants::EVENT_CLOSE,
					Constants::EVENT_SUBMISSION,
					Constants::EVENT_REDIRECT,
				),
				true
			)
			|| ! wp_is_uuid( $visitor_id, 4 )
		) {
			return false;
		}

		// Store page locations without query strings or fragments, which may carry
		// emails, authentication tokens, or other visitor-provided private data.
		$page_url = self::minimize_page_url( $page_url );

		$result = $this->wpdb->insert(
			$this->table,
			array(
				'campaign_id' => $campaign_id,
				'event_type'  => $event_type,
				'visitor_id'  => $visitor_id,
				'page_url'    => $page_url,
				'created_at'  => current_time( 'mysql' ),
			),
			array(
				'%d',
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
	 * Retain only the URL origin and path for analytics attribution.
	 *
	 * Query strings and fragments are not needed for campaign view counts and
	 * may inadvertently contain personal data or access credentials.
	 *
	 * @param string $page_url Incoming page location.
	 * @return string URL without query or fragment, or empty for invalid URLs.
	 */
	private static function minimize_page_url( string $page_url ): string {
		if ( '' === $page_url ) {
			return '';
		}

		$parts = wp_parse_url( $page_url );
		if (
			! is_array( $parts )
			|| ! isset( $parts['scheme'], $parts['host'] )
			|| ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true )
			|| '' === $parts['host']
			|| isset( $parts['user'] )
			|| isset( $parts['pass'] )
		) {
			return '';
		}

		$clean_url = strtolower( $parts['scheme'] ) . '://' . $parts['host'];
		if ( isset( $parts['port'] ) ) {
			$clean_url .= ':' . absint( $parts['port'] );
		}

		$clean_url .= isset( $parts['path'] )
			? $parts['path']
			: '/';

		return esc_url_raw( $clean_url );
	}

	/**
	 * Atomically reserve a visitor's view deduplication window.
	 *
	 * The unique key protects against concurrent requests across PHP workers.
	 * The optional historical check remains in the tracker to preserve old data.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $visitor_id Visitor ID.
	 * @param int    $window_seconds Window length.
	 * @return bool Whether this request acquired the view reservation.
	 */
	public function claim_view( int $campaign_id, string $visitor_id, int $window_seconds ): bool {
		if ( $campaign_id <= 0 || ! wp_is_uuid( $visitor_id, 4 ) || $window_seconds <= 0 ) {
			return false;
		}

		$key = hash( 'sha256', 'view|' . $campaign_id . '|' . $visitor_id );
		return $this->claim_guard( $key, $window_seconds );
	}

	/**
	 * Reserve a short-lived unique key using an atomic database operation.
	 *
	 * @param string $key SHA-256 identifier.
	 * @param int    $seconds Expiration duration.
	 * @return bool True only for a newly inserted or expired reservation.
	 */
	public function claim_guard( string $key, int $seconds ): bool {
		if ( ! preg_match( '/^[a-f0-9]{64}$/D', $key ) || $seconds <= 0 ) {
			return false;
		}

		$table   = $this->wpdb->prefix . Constants::TABLE_EVENT_GUARDS;
		$expires = gmdate( 'Y-m-d H:i:s', time() + $seconds );
		$now     = gmdate( 'Y-m-d H:i:s' );

		$insert = $this->wpdb->prepare(
			'INSERT IGNORE INTO %i (guard_key, hits, expires_at) VALUES (%s, 0, %s)',
			$table,
			$key,
			$expires
		);

		if ( ! is_string( $insert ) ) {
			return false;
		}

		$result = $this->wpdb->query( $insert ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Atomic insertion of a purpose-built guard record.

		if ( 1 === $result ) {
			$this->maybe_prune_guards();
			return true;
		}

		if ( false === $result ) {
			return false;
		}

		$update = $this->wpdb->prepare(
			'UPDATE %i SET expires_at = %s, hits = 0 WHERE guard_key = %s AND expires_at <= %s',
			$table,
			$expires,
			$key,
			$now
		);

		if ( ! is_string( $update ) ) {
			return false;
		}

		$claimed = 1 === $this->wpdb->query( $update ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Atomic conditional claim.
		$this->maybe_prune_guards();
		return $claimed;
	}

	/**
	 * Release a deduplication reservation when its event could not be stored.
	 *
	 * Only internally generated SHA-256 keys are accepted. Do not release
	 * reservations after successful event writes.
	 *
	 * @param string $key SHA-256 reservation identifier.
	 * @return bool Whether an existing reservation was removed.
	 */
	public function release_guard( string $key ): bool {
		if ( ! preg_match( '/^[a-f0-9]{64}$/D', $key ) ) {
			return false;
		}

		$table = $this->wpdb->prefix . Constants::TABLE_EVENT_GUARDS;
		$sql   = $this->wpdb->prepare(
			'DELETE FROM %i WHERE guard_key = %s',
			$table,
			$key
		);

		if ( ! is_string( $sql ) ) {
			return false;
		}

		return 1 === $this->wpdb->query( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Prepared conditional release after a failed insert.
	}

	/**
	 * Apply an atomic fixed-window event budget.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $event_type Internal event category.
	 * @param int    $limit Allowed requests per minute across the campaign.
	 * @param string $visitor_id Validated first-party visitor ID, if available.
	 * @param int    $visitor_limit Maximum requests per minute for one visitor.
	 * @return bool Whether this event is allowed.
	 */
	public function allow_event( int $campaign_id, string $event_type, int $limit, string $visitor_id = '', int $visitor_limit = 0 ): bool {
		if ( $campaign_id <= 0 || ! in_array( $event_type, array( 'view', 'conversion', 'submission', 'cta' ), true ) || $limit <= 0 ) {
			return false;
		}

		$bucket = (int) floor( time() / MINUTE_IN_SECONDS );

		if ( $visitor_limit > 0 ) {
			// Bound even cookie-rotation attacks before creating per-visitor guard rows.
			$attempt_limit = min( 10000, $limit * 5 );
			if ( ! $this->claim_rate_bucket( 'attempt', $campaign_id, $event_type, $bucket, $attempt_limit ) ) {
				return false;
			}

			// Do not derive persistent guard rows from unvalidated identities.
			if ( ! wp_is_uuid( $visitor_id, 4 ) ) {
				return false;
			}

			if ( ! $this->claim_rate_bucket( 'visitor|' . $visitor_id, $campaign_id, $event_type, $bucket, $visitor_limit ) ) {
				return false;
			}
		}

		// Only accepted visitor attempts consume the ordinary campaign budget.
		$allowed = $this->claim_rate_bucket( 'accepted', $campaign_id, $event_type, $bucket, $limit );
		$this->maybe_prune_guards();

		return $allowed;
	}

	/**
	 * Atomically increment a bounded minute-bucket counter.
	 *
	 * @param string $scope Counter scope; never includes user-supplied SQL.
	 * @param int    $campaign_id Campaign identifier.
	 * @param string $event_type Event category.
	 * @param int    $bucket UTC minute number.
	 * @param int    $limit Maximum allowed hits.
	 * @return bool
	 */
	private function claim_rate_bucket( string $scope, int $campaign_id, string $event_type, int $bucket, int $limit ): bool {
		$table   = $this->wpdb->prefix . Constants::TABLE_EVENT_GUARDS;
		$key     = hash( 'sha256', 'rate|' . $scope . '|' . $event_type . '|' . $campaign_id . '|' . $bucket );
		$expires = gmdate( 'Y-m-d H:i:s', ( $bucket + 2 ) * MINUTE_IN_SECONDS );

		$insert = $this->wpdb->prepare(
			'INSERT IGNORE INTO %i (guard_key, hits, expires_at) VALUES (%s, 0, %s)',
			$table,
			$key,
			$expires
		);

		if ( ! is_string( $insert ) || false === $this->wpdb->query( $insert ) ) { // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Prepared bounded rate counter.
			return false;
		}

		$update = $this->wpdb->prepare(
			'UPDATE %i SET hits = hits + 1 WHERE guard_key = %s AND hits < %d',
			$table,
			$key,
			$limit
		);

		if ( ! is_string( $update ) ) {
			return false;
		}

		return 1 === $this->wpdb->query( $update ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Atomic prepared conditional increment.
	}

	/**
	 * Occasionally remove expired rows to bound persistent guard storage.
	 *
	 * @return void
	 */
	private function maybe_prune_guards(): void {
		if ( 1 !== wp_rand( 1, 100 ) ) {
			return;
		}

		$table = $this->wpdb->prefix . Constants::TABLE_EVENT_GUARDS;
		$sql   = $this->wpdb->prepare(
			'DELETE FROM %i WHERE expires_at < %s LIMIT 500',
			$table,
			gmdate( 'Y-m-d H:i:s', time() - MINUTE_IN_SECONDS )
		);

		if ( ! is_string( $sql ) ) {
			return;
		}

		$this->wpdb->query( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Bounded housekeeping for analytics guards.
	}

	/**
	 * Fetch aggregate event metrics for a set of campaigns in one query.
	 *
	 * @param array<int, int> $campaign_ids Campaign identifiers.
	 * @return array<int, array<string, int>>
	 */
	public function get_campaign_counts( array $campaign_ids ): array {
		$campaign_ids = array_values( array_unique( array_filter( array_map( 'absint', $campaign_ids ) ) ) );

		if ( array() === $campaign_ids ) {
			return array();
		}

		$placeholders = implode( ', ', array_fill( 0, count( $campaign_ids ), '%d' ) );
		$query        = "SELECT campaign_id,
			SUM(CASE WHEN event_type = %s THEN 1 ELSE 0 END) AS views,
			COUNT(DISTINCT CASE WHEN event_type = %s AND visitor_id IS NOT NULL AND visitor_id <> '' THEN visitor_id END) AS unique_visitors,
			SUM(CASE WHEN event_type = %s THEN 1 ELSE 0 END) AS submissions,
			SUM(CASE WHEN event_type = %s THEN 1 ELSE 0 END) AS redirects
			FROM %i
			WHERE campaign_id IN ($placeholders)
			GROUP BY campaign_id";

		$values = array_merge(
			array(
				Constants::EVENT_VIEW,
				Constants::EVENT_VIEW,
				Constants::EVENT_SUBMISSION,
				Constants::EVENT_REDIRECT,
				$this->table,
			),
			$campaign_ids
		);

		// The query contains only fixed SQL and generated %d placeholders.
		// Every event type, table identifier and campaign ID is bound via prepare().
		$sql    = $this->wpdb->prepare( $query, $values ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- The dynamic placeholder count is generated internally; all values use $wpdb->prepare().
		$rows   = is_string( $sql ) ? $this->wpdb->get_results( $sql ) : array(); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Already prepared immediately above.
		$result = array();

		foreach ( $rows ?? array() as $row ) {
			$id            = \RaysLead\Core\InputValue::integer( $row->campaign_id );
			$result[ $id ] = array(
				'views'           => \RaysLead\Core\InputValue::integer( $row->views ),
				'unique_visitors' => \RaysLead\Core\InputValue::integer( $row->unique_visitors ),
				'submissions'     => \RaysLead\Core\InputValue::integer( $row->submissions ),
				'redirects'       => \RaysLead\Core\InputValue::integer( $row->redirects ),
			);
		}

		return $result;
	}

	/**
	 * Get events for a campaign.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @param int $limit       Maximum rows to return (1–500).
	 * @param int $offset      Pagination offset.
	 * @return array<array-key, mixed>
	 */
	public function get_by_campaign(
		int $campaign_id,
		int $limit = 100,
		int $offset = 0
	): array {

		if ( $campaign_id <= 0 ) {
			return array();
		}

		$limit  = max( 1, min( 500, $limit ) );
		$offset = max( 0, $offset );

		$sql = $this->wpdb->prepare(
			'SELECT *
			FROM %i
			WHERE campaign_id = %d
			ORDER BY created_at DESC, id DESC
			LIMIT %d OFFSET %d',
			$this->table,
			$campaign_id,
			$limit,
			$offset
		);

		return $this->wpdb->get_results( $sql ) ?? array(); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Determine whether a visitor has a recent view for a campaign.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $visitor_id Visitor identifier.
	 * @param int    $window_seconds Deduplication window in seconds.
	 * @return bool
	 */
	public function has_recent_view(
		int $campaign_id,
		string $visitor_id,
		int $window_seconds
	): bool {

		if (
			$campaign_id <= 0
			|| ! wp_is_uuid( $visitor_id, 4 )
			|| $window_seconds <= 0
		) {
			return false;
		}

		$cutoff = wp_date(
			'Y-m-d H:i:s',
			time() - $window_seconds
		);

		$sql = $this->wpdb->prepare(
			'SELECT 1
				FROM %i
				WHERE campaign_id = %d
				AND event_type = %s
				AND visitor_id = %s
				AND created_at >= %s
				LIMIT 1',
			$this->table,
			$campaign_id,
			Constants::EVENT_VIEW,
			$visitor_id,
			$cutoff
		);

		return null !== $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Prepared immediately above.
	}

	/**
	 * Count campaign events by type.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $event_type Event type.
	 * @return int
	 */
	public function count_by_type(
		int $campaign_id,
		string $event_type
	): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*)
			FROM %i
			WHERE campaign_id = %d
			AND event_type = %s',
			$this->table,
			$campaign_id,
			$event_type
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Count campaign views.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function count_views(
		int $campaign_id
	): int {

		return $this->count_by_type(
			$campaign_id,
			Constants::EVENT_VIEW
		);
	}

	/**
	 * Count unique visitors who viewed a campaign.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function count_unique_visitors( int $campaign_id ): int {

		$sql = $this->wpdb->prepare(
			"SELECT COUNT( DISTINCT visitor_id )
			FROM %i
			WHERE campaign_id = %d
			AND event_type = %s
			AND visitor_id IS NOT NULL
			AND visitor_id <> ''",
			$this->table,
			$campaign_id,
			Constants::EVENT_VIEW
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Count submission events for a campaign.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function count_submissions(
		int $campaign_id
	): int {

		return $this->count_by_type(
			$campaign_id,
			Constants::EVENT_SUBMISSION
		);
	}

	/**
	 * Count public redirect events for a campaign.
	 *
	 * Redirect events do not represent verified lead submissions.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function count_redirects( int $campaign_id ): int {

		return $this->count_by_type(
			$campaign_id,
			Constants::EVENT_REDIRECT
		);
	}

	/**
	 * Count all public redirect events.
	 *
	 * @return int
	 */
	public function count_all_redirects(): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*)
			FROM %i
			WHERE event_type = %s',
			$this->table,
			Constants::EVENT_REDIRECT
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Query is prepared immediately above.
	}

	/**
	 * Count all campaign views.
	 *
	 * @return int
	 */
	public function count_all_views(): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*)
			FROM %i
			WHERE event_type = %s',
			$this->table,
			Constants::EVENT_VIEW
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Count unique visitors across all campaign views.
	 *
	 * @return int
	 */
	public function count_all_unique_visitors(): int {

		$sql = $this->wpdb->prepare(
			"SELECT COUNT( DISTINCT visitor_id )
			FROM %i
			WHERE event_type = %s
			AND visitor_id IS NOT NULL
			AND visitor_id <> ''",
			$this->table,
			Constants::EVENT_VIEW
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}

	/**
	 * Count all campaign submission events.
	 *
	 * @return int
	 */
	public function count_all_submissions(): int {

		$sql = $this->wpdb->prepare(
			'SELECT COUNT(*)
			FROM %i
			WHERE event_type = %s',
			$this->table,
			Constants::EVENT_SUBMISSION
		);

		return (int) $this->wpdb->get_var( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- $sql is built with $wpdb->prepare() above.
	}
}
