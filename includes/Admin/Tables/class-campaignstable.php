<?php
/**
 * Campaigns table.
 *
 * Displays campaigns in the WordPress admin.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Tables;

use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 * Campaigns list table.
 *
 * @phpstan-import-type CampaignRecord from \RaysLead\Campaigns\CampaignRepository
 */
class CampaignsTable extends \WP_List_Table {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private $repository;

	/**
	 * Constructor.
	 *
	 * @param CampaignRepository $repository Campaign repository.
	 */
	public function __construct(
		CampaignRepository $repository
	) {

		parent::__construct(
			array(
				'singular' => 'campaign',
				'plural'   => 'campaigns',
				'ajax'     => false,
			)
		);

		$this->repository = $repository;
	}

	/**
	 * Get table columns.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_columns(): array {

		return array(
			'cb'              => '<input type="checkbox" />',
			'id'              => __( 'ID', 'rays-lead-capture' ),
			'name'            => __( 'Campaign Name', 'rays-lead-capture' ),
			'shortcode'       => __( 'Shortcode', 'rays-lead-capture' ),
			'views'           => __( 'Views', 'rays-lead-capture' ),
			'unique_visitors' => __( 'Unique Visitors', 'rays-lead-capture' ),
			'leads'           => __( 'Leads', 'rays-lead-capture' ),
			'conversion'      => __( 'Conversion', 'rays-lead-capture' ),
			'display_type'    => __( 'Display Type', 'rays-lead-capture' ),
			'status'          => __( 'Status', 'rays-lead-capture' ),
		);
	}

	/**
	 * Checkbox column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_cb(
		$item
	): string {

		return sprintf(
			'<input type="checkbox" name="campaign_ids[]" value="%d" />',
			(int) $item->id
		);
	}

	/**
	 * Campaign name column.
	 *
	 * Displays row actions.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_name(
		$item
	): string {

		$edit_url = add_query_arg(
			array(
				'page'        => 'rayslead-campaign-editor',
				'campaign_id' => (int) $item->id,
			),
			admin_url( 'admin.php' )
		);

		$duplicate_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'      => 'rayslead_duplicate_campaign',
					'campaign_id' => (int) $item->id,
				),
				admin_url( 'admin-post.php' )
			),
			'rayslead_duplicate_campaign'
		);

		$trash_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'      => 'rayslead_trash_campaign',
					'campaign_id' => (int) $item->id,
				),
				admin_url( 'admin-post.php' )
			),
			'rayslead_trash_campaign'
		);

		$restore_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'      => 'rayslead_restore_campaign',
					'campaign_id' => (int) $item->id,
				),
				admin_url( 'admin-post.php' )
			),
			'rayslead_restore_campaign'
		);

		$delete_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'      => 'rayslead_delete_campaign',
					'campaign_id' => (int) $item->id,
				),
				admin_url( 'admin-post.php' )
			),
			'rayslead_delete_campaign'
		);

		$analytics_url = add_query_arg(
			array(
				'page'        => 'rayslead-analytics',
				'campaign_id' => (int) $item->id,
			),
			admin_url( 'admin.php' )
		);

		/*
		 * Trashed campaigns.
		 */
		if ( 'trashed' === $item->status ) {

			$actions = array(

				'restore' => sprintf(
					'<a href="%s">%s</a>',
					esc_url( $restore_url ),
					esc_html__(
						'Restore',
						'rays-lead-capture'
					)
				),

				'delete'  => sprintf(
					'<a href="%s" class="submitdelete rayslead-confirm-permanent-delete">%s</a>',
					esc_url( $delete_url ),
					esc_html__( 'Delete Permanently', 'rays-lead-capture' )
				),
			);

		} else {

			$actions = array(

				'edit'      => sprintf(
					'<a href="%s">%s</a>',
					esc_url( $edit_url ),
					esc_html__(
						'Edit',
						'rays-lead-capture'
					)
				),

				'duplicate' => sprintf(
					'<a href="%s">%s</a>',
					esc_url( $duplicate_url ),
					esc_html__(
						'Duplicate',
						'rays-lead-capture'
					)
				),

				'analytics' => sprintf(
					'<a href="%s">%s</a>',
					esc_url( $analytics_url ),
					esc_html__(
						'Analytics',
						'rays-lead-capture'
					)
				),

				'trash'     => sprintf(
					'<a href="%s" class="submitdelete">%s</a>',
					esc_url( $trash_url ),
					esc_html__(
						'Trash',
						'rays-lead-capture'
					)
				),

			);
		}

		return sprintf(
			'<strong><a href="%s">%s</a></strong>%s',
			esc_url( $edit_url ),
			esc_html( $item->name ),
			$this->row_actions( $actions )
		);
	}

	/**
	 * Display type column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_display_type(
		$item
	): string {

		return esc_html(
			(string) $item->display_type
		);
	}

	/**
	 * Status column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_status(
		$item
	): string {

		return esc_html(
			ucfirst(
				(string) $item->status
			)
		);
	}

	/**
	 * Default column renderer.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @param string $column_name Column name.
	 * @return string
	 */
	protected function column_default(
		$item,
		$column_name
	): string {

		if ( isset( $item->$column_name ) ) {
			return esc_html(
				\RaysLead\Core\InputValue::text( $item->$column_name )
			);
		}

		return '';
	}

	/**
	 * Campaign ID column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_id(
		$item
	): string {

		return (string) absint(
			$item->id
		);
	}

	/**
	 * Shortcode column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_shortcode(
		$item
	): string {

		return sprintf(
			'[rays_campaign id="%d"]',
			(int) $item->id
		);
	}

	/**
	 * Get bulk actions.
	 *
	 * Placeholder for future implementation.
	 *
	 * @return array<array-key, mixed>
	 */
	protected function get_bulk_actions(): array {

		$status = isset( $_GET['status'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
			? \RaysLead\Core\InputValue::query_key( 'status' )
			: 'all';

		if ( 'trashed' === $status ) {

			return array(
				'restore' => __( 'Restore', 'rays-lead-capture' ),
				'delete'  => __( 'Delete Permanently', 'rays-lead-capture' ),
			);
		}

		return array(
			'trash' => __(
				'Move to Trash',
				'rays-lead-capture'
			),
		);
	}

	/**
	 * Prepare table items.
	 *
	 * @return void
	 */
	public function prepare_items(): void {

		$this->process_bulk_actions();

		$this->_column_headers = array(
			$this->get_columns(),
			array(),
			$this->get_sortable_columns(),
		);

		/*
		 * Retrieve campaigns.
		 *
		 * Supports:
		 * - Status filtering
		 * - Searching
		 * - Sorting
		 */
		$status = isset( $_GET['status'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
			? \RaysLead\Core\InputValue::query_key( 'status' )
			: 'all';

		$orderby = isset( $_GET['orderby'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
			? \RaysLead\Core\InputValue::query_key( 'orderby' )
			: 'id';

		$order = isset( $_GET['order'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
			? strtoupper(
				\RaysLead\Core\InputValue::query_key( 'order' )
			)
			: 'DESC';

		$sortable_columns = array_keys(
			$this->get_sortable_columns()
		);

		if ( ! in_array( $orderby, $sortable_columns, true ) ) {
			$orderby = 'id';
		}

		if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
			$order = 'DESC';
		}

		if ( 'all' === $status ) {

			$search = isset( $_REQUEST['s'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
				? \RaysLead\Core\InputValue::request_text( 's' )
				: '';

			if ( '' !== $search ) {

				$this->items = $this->repository->search_with_stats(
					$search
				);

			} else {

				$this->items = $this->repository->get_with_stats(
					'all',
					$orderby,
					$order
				);
			}
		} else {

			$this->items = $this->repository->get_with_stats(
				$status,
				$orderby,
				$order
			);

		}
	}

	/**
	 * Views column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_views(
		$item
	): string {

		return (string) absint(
			$item->views ?? 0
		);
	}

	/**
	 * Unique visitors column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string Unique visitor count.
	 */
	protected function column_unique_visitors( $item ): string {
		return (string) absint( $item->unique_visitors ?? 0 );
	}

	/**
	 * Leads column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string Lead count.
	 */
	protected function column_leads(
		$item
	): string {

		return (string) absint(
			$item->leads ?? 0
		);
	}

	/**
	 * Conversion column.
	 *
	 * @param object $item Campaign item.
	 * @phpstan-param CampaignRecord $item
	 * @return string
	 */
	protected function column_conversion(
		$item
	): string {

		$views = absint(
			$item->views ?? 0
		);

		$leads = absint(
			$item->leads ?? 0
		);

		$conversion = 0;

		if ( $views > 0 ) {
			$conversion = round(
				( $leads / $views ) * 100,
				2
			);
		}

		return number_format_i18n(
			$conversion,
			2
		) . '%';
	}

	/**
	 * Display message when no campaigns exist.
	 *
	 * @return void
	 */
	public function no_items(): void {

		esc_html_e(
			'No campaigns found.',
			'rays-lead-capture'
		);
	}

	/**
	 * Get table views.
	 *
	 * @return array<array-key, mixed>
	 */
	protected function get_views(): array {

		$current = isset( $_GET['status'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
			? \RaysLead\Core\InputValue::query_key( 'status' )
			: 'all';

		$counts = array(
			'all'     => $this->repository->count_by_status( 'active' ) + $this->repository->count_by_status( 'draft' ),
			'active'  => $this->repository->count_by_status( 'active' ),
			'draft'   => $this->repository->count_by_status( 'draft' ),
			'trashed' => $this->repository->count_by_status( 'trashed' ),
		);

		$labels = array(
			'all'     => __( 'All', 'rays-lead-capture' ),
			'active'  => __( 'Active', 'rays-lead-capture' ),
			'draft'   => __( 'Draft', 'rays-lead-capture' ),
			'trashed' => __( 'Trashed', 'rays-lead-capture' ),
		);

		$views = array();

		foreach ( $labels as $status => $label ) {

			$url = add_query_arg(
				array(
					'page'   => 'rayslead-campaigns',
					'status' => $status,
				),
				admin_url(
					'admin.php'
				)
			);

			$text = sprintf(
				'%s <span class="count">(%d)</span>',
				esc_html( $label ),
				(int) $counts[ $status ]
			);

			$views[ $status ] = sprintf(
				'<a href="%s" %s>%s</a>',
				esc_url( $url ),
				$current === $status
					? 'class="current"'
					: '',
				$text
			);
		}

		return $views;
	}

	/**
	 * Process bulk actions.
	 *
	 * @return void
	 */
	private function process_bulk_actions(): void {

		$action = $this->current_action();

		if ( empty( $action ) ) {
			return;
		}

		// Only registered bulk actions are allowed to initiate mutations.
		if ( ! in_array( $action, array( 'trash', 'restore', 'delete' ), true ) ) {
			return;
		}

		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {
			wp_die( esc_html__( 'You do not have permission to manage campaigns.', 'rays-lead-capture' ) );
		}

		check_admin_referer(
			'bulk-' . \RaysLead\Core\InputValue::text( $this->_args['plural'] )
		);

		// Reject malformed and oversized selection payloads before normalizing IDs.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Capability and nonce were checked above.
		if ( ! isset( $_GET['campaign_ids'] ) || ! is_array( $_GET['campaign_ids'] ) || count( $_GET['campaign_ids'] ) > 100 ) {
			return;
		}

		// Validate original values before conversion; sanitization must not repair bad IDs.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Authorized bulk action; every original ID is checked against canonical_integer before use.
		$raw_campaign_ids = wp_unslash( $_GET['campaign_ids'] );

		$campaign_ids = array();

		foreach ( $raw_campaign_ids as $raw_id ) {
			// Reject the entire request rather than partially executing malformed selections.
			if ( ! is_string( $raw_id ) || ! preg_match( '/^[1-9][0-9]*$/D', $raw_id ) ) {
				return;
			}

			$campaign_id = \RaysLead\Core\InputValue::canonical_integer( $raw_id );

			if ( $campaign_id <= 0 ) {
				return;
			}

			$campaign_ids[] = $campaign_id;
		}

		$campaign_ids = array_values( array_unique( $campaign_ids ) );

		if ( empty( $campaign_ids ) ) {
			return;
		}

		$processed = 0;

		foreach ( $campaign_ids as $campaign_id ) {

			if ( 'trash' === $action ) {

				if ( $this->repository->trash( $campaign_id ) ) {
					++$processed;
				}
			} elseif ( 'restore' === $action ) {

				if ( $this->repository->restore( $campaign_id ) ) {
					++$processed;
				}
			} elseif ( 'delete' === $action ) {
				if ( $this->repository->delete_trashed_with_events( $campaign_id ) ) {
					++$processed;
				}
			}
		}

		if ( $processed <= 0 ) {
			return;
		}

		if ( 'trash' === $action ) {

			$message = sprintf(
				/* translators: %d: number of campaigns */
				_n(
					'%d campaign moved to trash.',
					'%d campaigns moved to trash.',
					$processed,
					'rays-lead-capture'
				),
				$processed
			);

		} elseif ( 'delete' === $action ) {

			$message = sprintf(
				/* translators: %d: Number of campaigns permanently deleted. */
				_n(
					'%d campaign and its RLC analytics permanently deleted.',
					'%d campaigns and their RLC analytics permanently deleted.',
					$processed,
					'rays-lead-capture'
				),
				$processed
			);

		} else {

			$message = sprintf(
				/* translators: %d: number of campaigns */
				_n(
					'%d campaign restored.',
					'%d campaigns restored.',
					$processed,
					'rays-lead-capture'
				),
				$processed
			);

		}

		$_GET['rayslead_notice']  = 'success'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
		$_GET['rayslead_message'] = $message;  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters; bulk actions separately verify check_admin_referer().
	}

	/**
	 * Get sortable columns.
	 *
	 * @return array<array-key, mixed>
	 */
	protected function get_sortable_columns(): array {

		return array(
			'id'              => array( 'id', true ),
			'name'            => array( 'name', false ),
			'views'           => array( 'views', false ),
			'unique_visitors' => array( 'unique_visitors', false ),
			'leads'           => array( 'leads', false ),
			'status'          => array( 'status', false ),
		);
	}
}
