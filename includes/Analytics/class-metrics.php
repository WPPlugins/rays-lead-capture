<?php
/**
 * Analytics metrics service.
 *
 * Provides campaign and global analytics metrics.
 *
 * @package RaysLead
 */

namespace RaysLead\Analytics;

defined( 'ABSPATH' ) || exit;

/**
 * Analytics metrics.
 */
class Metrics {

	/**
	 * Event repository.
	 *
	 * Used to retrieve event statistics.
	 *
	 * @var EventRepository
	 */
	private $repository;

	/**
	 * Constructor.
	 *
	 * @param EventRepository $repository Event repository.
	 */
	public function __construct(
		EventRepository $repository
	) {
		$this->repository = $repository;
	}

	/**
	 * Get campaign views.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function get_views(
		int $campaign_id
	): int {

		return $this->repository->count_views(
			$campaign_id
		);
	}

	/**
	 * Get campaign unique visitors.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function get_unique_visitors( int $campaign_id ): int {
		return $this->repository->count_unique_visitors( $campaign_id );
	}

	/**
	 * Get campaign submissions.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function get_submissions(
		int $campaign_id
	): int {

		return $this->repository->count_submissions(
			$campaign_id
		);
	}

	/**
	 * Get campaign public redirect count.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return int
	 */
	public function get_redirects( int $campaign_id ): int {

		return $this->repository->count_redirects( $campaign_id );
	}

	/**
	 * Get global public redirect count.
	 *
	 * @return int
	 */
	public function get_total_redirects(): int {

		return $this->repository->count_all_redirects();
	}

	/**
	 * Get campaign conversion rate.
	 *
	 * Formula:
	 *
	 * submissions / views * 100
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return float
	 */
	public function get_conversion_rate(
		int $campaign_id
	): float {

		$views = $this->get_views(
			$campaign_id
		);

		$submissions = $this->get_submissions(
			$campaign_id
		);

		// Prevent division by zero.
		if ( $views <= 0 ) {
			return 0.0;
		}

		return round(
			( $submissions / $views ) * 100,
			2
		);
	}

	/**
	 * Get total campaign views.
	 *
	 * @return int
	 */
	public function get_total_views(): int {

		return $this->repository->count_all_views();
	}

	/**
	 * Get total unique visitors.
	 *
	 * @return int
	 */
	public function get_total_unique_visitors(): int {
		return $this->repository->count_all_unique_visitors();
	}

	/**
	 * Get total campaign submissions.
	 *
	 * @return int
	 */
	public function get_total_submissions(): int {

		return $this->repository->count_all_submissions();
	}

	/**
	 * Get overall conversion rate.
	 *
	 * @return float
	 */
	public function get_total_conversion_rate(): float {

		$views = $this->get_total_views();

		$submissions = $this->get_total_submissions();

		// Prevent division by zero.
		if ( $views <= 0 ) {
			return 0.0;
		}

		return round(
			( $submissions / $views ) * 100,
			2
		);
	}

	/**
	 * Get campaign summary.
	 *
	 * Useful for campaign tables,
	 * dashboard widgets and analytics pages.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return array<array-key, mixed>
	 */
	public function get_campaign_summary(
		int $campaign_id
	): array {

		$views = $this->get_views(
			$campaign_id
		);

		$submissions = $this->get_submissions(
			$campaign_id
		);

		return array(
			'views'           => $views,
			'unique_visitors' => $this->get_unique_visitors( $campaign_id ),
			'submissions'     => $submissions,
			'redirects'       => $this->get_redirects( $campaign_id ),
			'conversion_rate' => $views > 0 ? round( ( $submissions / $views ) * 100, 2 ) : 0.0,
		);
	}

	/**
	 * Fetch summaries for campaign tables with one aggregate database query.
	 *
	 * @param array<int, int> $campaign_ids Campaign identifiers.
	 * @return array<int, array<string, int|float>>
	 */
	public function get_campaign_summaries( array $campaign_ids ): array {
		$counts = $this->repository->get_campaign_counts( $campaign_ids );
		$result = array();

		foreach ( $campaign_ids as $campaign_id ) {
			$campaign_id = absint( $campaign_id );
			if ( 0 === $campaign_id ) {
				continue;
			}

			$item = $counts[ $campaign_id ] ?? array(
				'views'           => 0,
				'unique_visitors' => 0,
				'submissions'     => 0,
				'redirects'       => 0,
			);

			$item['conversion_rate'] = $item['views'] > 0
				? round( ( $item['submissions'] / $item['views'] ) * 100, 2 )
				: 0.0;
			$result[ $campaign_id ]  = $item;
		}

		return $result;
	}

	/**
	 * Get global summary.
	 *
	 * Useful for dashboard cards.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_global_summary(): array {

		$views       = $this->get_total_views();
		$submissions = $this->get_total_submissions();

		return array(
			'views'           => $views,
			'unique_visitors' => $this->get_total_unique_visitors(),
			'submissions'     => $submissions,
			'redirects'       => $this->get_total_redirects(),
			'conversion_rate' => $views > 0 ? round( ( $submissions / $views ) * 100, 2 ) : 0.0,
		);
	}
}
