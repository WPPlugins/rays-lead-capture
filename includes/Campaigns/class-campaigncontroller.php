<?php
/**
 * Campaign controller.
 *
 * @package RaysLead
 */

namespace RaysLead\Campaigns;

use RaysLead\Core\Constants;
use RaysLead\Core\InputValue;

defined( 'ABSPATH' ) || exit;

/**
 * Handles campaign CRUD actions.
 *
 * @phpstan-import-type CampaignRecord from \RaysLead\Campaigns\CampaignRepository
 */
class CampaignController {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private $repository;

	/**
	 * Campaign validator.
	 *
	 * @var CampaignValidator
	 */
	private $validator;

	/**
	 * Constructor.
	 *
	 * @param CampaignRepository $repository Campaign repository.
	 * @param CampaignValidator  $validator Campaign validator.
	 */
	public function __construct(
		CampaignRepository $repository,
		CampaignValidator $validator
	) {
		$this->repository = $repository;
		$this->validator  = $validator;
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register(): void {

		add_action(
			'admin_post_rayslead_save_campaign',
			array( $this, 'save_campaign' )
		);

		add_action(
			'admin_post_rayslead_trash_campaign',
			array( $this, 'trash_campaign' )
		);

		add_action(
			'admin_post_rayslead_restore_campaign',
			array( $this, 'restore_campaign' )
		);
		add_action(
			'admin_post_rayslead_delete_campaign',
			array( $this, 'delete_campaign' )
		);

		add_action(
			'admin_post_rayslead_duplicate_campaign',
			array( $this, 'duplicate_campaign' )
		);
	}

	/**
	 * Save a campaign.
	 *
	 * Handles both campaign creation and campaign updates.
	 *
	 * @return void
	 */
	public function save_campaign(): void {

		// Campaign creation and updates are submitted only by the POST editor form.
		$request_method = isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] )
			? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) )
			: '';

		if ( 'POST' !== $request_method ) {
			wp_die(
				esc_html__( 'Invalid campaign save request method.', 'rays-lead-capture' ),
				'',
				array( 'response' => 405 )
			);
		}

		if (
			! current_user_can(
				Constants::CAPABILITY_MANAGE
			)
		) {
			wp_die(
				esc_html__(
					'You do not have permission to manage campaigns.',
					'rays-lead-capture'
				)
			);
		}

		check_admin_referer(
			'rayslead_save_campaign',
			'rayslead_nonce'
		);

		// A malformed ID must not silently become 0 and create a new campaign.
		$campaign_id = InputValue::post_integer( 'campaign_id', -1 );

		if ( $campaign_id < 0 ) {
			wp_die(
				esc_html__( 'Invalid campaign identifier.', 'rays-lead-capture' ),
				'',
				array( 'response' => 400 )
			);
		}

		// Validate the original fields before sanitization or default values can
		// turn malformed submitted data into a valid campaign setting.
		$key_fields = array(
			'template_id',
			'cta_action',
			'cta_target',
			'display_type',
			'status',
			'targeting',
		);

		foreach ( $key_fields as $field ) {
			if ( ! isset( $_POST[ $field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
				continue;
			}

			$raw_value = is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Authorized save; original value is validated before normalization below.

			if ( '' === $raw_value && 'template_id' === $field ) {
				continue;
			}

			if ( '' === InputValue::canonical_key( $raw_value ) ) {
				wp_die(
					esc_html__( 'Invalid campaign setting identifier.', 'rays-lead-capture' ),
					'',
					array( 'response' => 400 )
				);
			}
		}

		foreach ( array( 'popup_delay', 'cookie_days' ) as $field ) {
			if ( ! isset( $_POST[ $field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
				continue;
			}

			$raw_value = is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Authorized save; original value is validated before normalization below.

			if ( -1 === InputValue::canonical_integer( $raw_value, -1 ) ) {
				wp_die(
					esc_html__( 'Invalid campaign numeric setting.', 'rays-lead-capture' ),
					'',
					array( 'response' => 400 )
				);
			}
		}

		/*
		 * Reject malformed optional URLs before esc_url_raw() can strip unsafe
		 * input and inadvertently convert it into a different saved value.
		 * Empty optional fields are intentional and remain valid.
		 */
		foreach ( array( 'thank_you_url', 'cta_url' ) as $field ) {
			if ( ! array_key_exists( $field, $_POST ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
				continue;
			}

			$raw_url = is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Authorized save; URL must pass is_valid_submitted_url before esc_url_raw.

			if ( null === $raw_url || ( '' !== $raw_url && ! self::is_valid_submitted_url( $raw_url ) ) ) {
				wp_die(
					esc_html__( 'Invalid campaign URL. Enter a complete HTTP or HTTPS URL, or leave the field blank.', 'rays-lead-capture' ),
					'',
					array( 'response' => 400 )
				);
			}
		}

		// Malformed nested form data must not silently erase saved overrides.
		if ( array_key_exists( 'template', $_POST ) && ! is_array( $_POST['template'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
			wp_die(
				esc_html__( 'Invalid campaign template data.', 'rays-lead-capture' ),
				'',
				array( 'response' => 400 )
			);
		}

		$template_id = InputValue::post_key( 'template_id' );

		/*
		 * Template overrides contain differently typed fields, including rich
		 * text. The validator applies the registered template schema to every
		 * allowed key, rather than stripping all nested fields indiscriminately.
		 */
		$template_overrides = array();

		if ( isset( $_POST['template'] ) ) {
			$template_overrides = $this->validator->sanitize_template_overrides(
				$template_id,
				InputValue::arr( wp_unslash( $_POST['template'] ) ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated template structure is normalized by sanitize_template_overrides using allowlisted keys.
			);
		}

		$cta_action = InputValue::post_key( 'cta_action', 'none' );
		if ( ! in_array( $cta_action, array( 'none', 'open_url', 'close_campaign', 'scroll_to_element' ), true ) ) {
			$cta_action = 'none';
		}

		$cta_target = InputValue::post_key( 'cta_target', 'same_window' );
		if ( ! in_array( $cta_target, array( 'same_window', 'new_window' ), true ) ) {
			$cta_target = 'same_window';
		}

		$data = array(
			'name'          => InputValue::post_text( 'name' ),
			'shortcode'     => InputValue::post_text( 'shortcode' ),
			'thank_you_url' => InputValue::post_url( 'thank_you_url' ),
			'display_type'  => InputValue::post_key( 'display_type' ),
			'template_id'   => $template_id,
			'status'        => InputValue::post_key( 'status', Constants::STATUS_DRAFT ),
			'settings'      => array(
				'targeting'        => InputValue::post_key( 'targeting', Constants::TARGET_SHORTCODE ),
				'cta_action'       => $cta_action,
				'cta_url'          => InputValue::post_url( 'cta_url' ),
				'cta_target'       => $cta_target,
				'cta_selector'     => InputValue::post_text( 'cta_selector' ),
				'popup_delay'      => InputValue::post_integer( 'popup_delay', 5 ),
				'close_on_overlay' => InputValue::post_checked( 'close_on_overlay' ),
				'show_once'        => InputValue::post_checked( 'show_once' ),
				'cookie_days'      => InputValue::post_integer( 'cookie_days', 30 ),
				'template'         => $template_overrides,
			),
		);

		$validation = $this->validator->validate(
			$data
		);

		if ( is_wp_error( $validation ) ) {

			$message = $validation->get_error_message();

			$redirect_url = add_query_arg(
				array(
					'page'        => 'rayslead-campaign-editor',
					'error'       => rawurlencode( $message ),
					'campaign_id' => $campaign_id,
				),
				admin_url( 'admin.php' )
			);

			wp_safe_redirect(
				$redirect_url
			);

			exit;
		}

		if ( 0 < $campaign_id ) {

			$existing_campaign = $this->repository->get(
				$campaign_id
			);

			if ( ! $existing_campaign ) {
				wp_die(
					esc_html__(
						'Campaign not found.',
						'rays-lead-capture'
					)
				);
			}

			$result = $this->repository->update(
				$campaign_id,
				$data
			);
		} else {
			$result = $this->repository->insert(
				$data
			);

			if ( false !== $result ) {
				$campaign_id = (int) $result;
			}
		}

		if ( false === $result ) {

			$redirect_url = add_query_arg(
				array(
					'page'  => 'rayslead-campaign-editor',
					'error' => rawurlencode(
						__(
							'The campaign could not be saved.',
							'rays-lead-capture'
						)
					),
				),
				admin_url( 'admin.php' )
			);

			wp_safe_redirect(
				$redirect_url
			);

			exit;
		}

		$redirect_url = add_query_arg(
			array(
				'page'        => 'rayslead-campaign-editor',
				'campaign_id' => $campaign_id,
				'saved'       => 1,
			),
			admin_url( 'admin.php' )
		);

		wp_safe_redirect(
			$redirect_url
		);

		exit;
	}

	/**
	 * Trash campaign.
	 *
	 * @return void
	 */
	public function trash_campaign(): void {

		$this->verify_action(
			'rayslead_trash_campaign'
		);

		$campaign_id = InputValue::query_integer( 'campaign_id' );
		$trashed     = $campaign_id > 0 && $this->repository->trash( $campaign_id );

		$this->redirect_with_notice(
			$trashed ? 'success' : 'error',
			$trashed
				? __( 'Campaign moved to trash.', 'rays-lead-capture' )
				: __( 'Campaign could not be moved to trash.', 'rays-lead-capture' )
		);
	}

	/**
	 * Restore campaign.
	 *
	 * @return void
	 */
	public function restore_campaign(): void {

		$this->verify_action(
			'rayslead_restore_campaign'
		);

		$campaign_id = InputValue::query_integer( 'campaign_id' );
		$restored    = $campaign_id > 0 && $this->repository->restore( $campaign_id );

		$this->redirect_with_notice(
			$restored ? 'success' : 'error',
			$restored
				? __( 'Campaign restored.', 'rays-lead-capture' )
				: __( 'Only trashed campaigns can be restored.', 'rays-lead-capture' )
		);
	}

	/**
	 * Permanently remove a trashed campaign and RLC analytics.
	 *
	 * @return void
	 */
	public function delete_campaign(): void {
		$this->verify_action( 'rayslead_delete_campaign' );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce checked above.
		$campaign_id = InputValue::query_integer( 'campaign_id' );

		$deleted = $campaign_id > 0 && $this->repository->delete_trashed_with_events( $campaign_id );

		$this->redirect_with_notice(
			$deleted ? 'success' : 'error',
			$deleted
				? __( 'Campaign and RLC analytics data deleted permanently.', 'rays-lead-capture' )
				: __( 'Permanent deletion failed. Only trashed campaigns can be deleted.', 'rays-lead-capture' )
		);
	}

	/**
	 * Duplicate a campaign.
	 *
	 * Creates a draft copy of an existing campaign, including its template
	 * relationship and campaign-level template customizations.
	 *
	 * @return void
	 */
	public function duplicate_campaign(): void {

		$this->verify_action(
			'rayslead_duplicate_campaign'
		);

		$campaign_id = InputValue::query_integer( 'campaign_id' );

		if ( 0 >= $campaign_id ) {
			wp_die(
				esc_html__(
					'Invalid campaign.',
					'rays-lead-capture'
				)
			);
		}

		$campaign = $this->repository->get(
			$campaign_id
		);

		if ( ! $campaign ) {
			wp_die(
				esc_html__(
					'Campaign not found.',
					'rays-lead-capture'
				)
			);
		}

		$settings = json_decode(
			$campaign->settings ?? '',
			true
		);

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		$result = $this->repository->insert(
			array(
				'name'          => sprintf(
					/* translators: %s: Original campaign name. */
					__(
						'%s (Copy)',
						'rays-lead-capture'
					),
					$campaign->name
				),
				'shortcode'     => $campaign->shortcode,
				'thank_you_url' => $campaign->thank_you_url ?? '',
				'display_type'  => $campaign->display_type,
				'template_id'   => $campaign->template_id ?? '',
				'status'        => Constants::STATUS_DRAFT,
				'settings'      => $settings,
			)
		);

		if ( false === $result ) {
			wp_die(
				esc_html__(
					'The campaign could not be duplicated.',
					'rays-lead-capture'
				)
			);
		}

		$this->redirect_with_notice(
			'success',
			__(
				'Campaign duplicated.',
				'rays-lead-capture'
			)
		);
	}

	/**
	 * Verify capability and nonce.
	 *
	 * @param string $action Action name.
	 * @return void
	 */
	private function verify_action(
		string $action
	): void {

		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {

			wp_die(
				esc_html__(
					'You do not have permission to perform this action.',
					'rays-lead-capture'
				)
			);
		}

		check_admin_referer( $action );
	}

	/**
	 * Redirect with admin notice.
	 *
	 * @param string $type Notice type.
	 * @param string $message Notice message.
	 * @return void
	 */
	private function redirect_with_notice(
		string $type,
		string $message
	): void {

		$url = add_query_arg(
			array(
				'page'             => 'rayslead-campaigns',
				'rayslead_notice'  => $type,
				'rayslead_message' => $message,
			),
			admin_url(
				'admin.php'
			)
		);

		wp_safe_redirect( $url );
		exit;
	}

	/**
	 * Validate the raw optional URL before storage sanitization.
	 *
	 * @param string $url Original unslashed submitted URL.
	 * @return bool
	 */
	private static function is_valid_submitted_url( string $url ): bool {
		if ( false === filter_var( $url, FILTER_VALIDATE_URL ) ) {
			return false;
		}

		$parts = wp_parse_url( $url );

		return is_array( $parts )
			&& isset( $parts['scheme'], $parts['host'] )
			&& in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true )
			&& '' !== $parts['host']
			&& ! isset( $parts['user'] )
			&& ! isset( $parts['pass'] );
	}
}
