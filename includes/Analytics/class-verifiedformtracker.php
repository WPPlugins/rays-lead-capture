<?php
/**
 * Verified third-party form submission tracking.
 *
 * @package RaysLead
 */

namespace RaysLead\Analytics;

use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Core\Constants;
use RaysLead\Core\InputValue;

defined( 'ABSPATH' ) || exit;

/**
 * Counts leads only after a supported form plugin reports success.
 *
 * Public redirect requests are not evidence of a successful submission.
 */
final class VerifiedFormTracker {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private $campaigns;

	/**
	 * Analytics tracker.
	 *
	 * @var Tracker
	 */
	private $tracker;

	/**
	 * Avoid recording a form twice within one request.
	 *
	 * @var array<string, bool>
	 */
	private $recorded = array();

	/**
	 * Set up verified-form tracking dependencies.
	 *
	 * @param CampaignRepository $campaigns Campaign repository.
	 * @param Tracker            $tracker   Analytics tracker.
	 */
	public function __construct( CampaignRepository $campaigns, Tracker $tracker ) {
		$this->campaigns = $campaigns;
		$this->tracker   = $tracker;
	}

	/**
	 * Register supported form-provider success callbacks.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'wpcf7_mail_sent', array( $this, 'contact_form_7_success' ), 10, 1 );
		add_action( 'wpforms_process_complete', array( $this, 'wpforms_success' ), 10, 4 );
	}

	/**
	 * Add attribution fields to a form rendered by this plugin.
	 *
	 * This is called only after third-party markup has passed through KSES.
	 * Attribution uses the campaign currently being rendered, even when forms are shared.
	 *
	 * @param string $markup    Filtered form markup.
	 * @param string $shortcode The shortcode stored on the campaign.
	 * @param int    $campaign_id Campaign currently being rendered.
	 * @return string
	 */
	public static function mark_form( string $markup, string $shortcode, int $campaign_id = 0 ): string {
		if ( is_admin() || '' === $markup || false === stripos( $markup, '<form' ) ) {
			return $markup;
		}

		$form = self::identify_shortcode( $shortcode );

		if ( null === $form ) {
			return $markup;
		}

		if ( $campaign_id <= 0 ) {
			return $markup;
		}

		$campaign = ( new CampaignRepository() )->get( $campaign_id );

		if ( ! $campaign || Constants::STATUS_ACTIVE !== $campaign->status ) {
			return $markup;
		}

		$campaign_form = self::identify_shortcode( (string) $campaign->shortcode );

		if (
			null === $campaign_form
			|| $form['provider'] !== $campaign_form['provider']
			|| $form['id'] !== $campaign_form['id']
		) {
			return $markup;
		}

		$nonce = wp_create_nonce(
			'rayslead_verified_form_' . $campaign_id . '_' . $form['provider'] . '_' . $form['id']
		);

		$fields = '<input type="hidden" name="rayslead_verified_campaign" value="' . esc_attr( (string) $campaign_id ) . '" />'
			. '<input type="hidden" name="rayslead_verified_nonce" value="' . esc_attr( $nonce ) . '" />';

		$marked = preg_replace_callback(
			'~<form\b[^>]*>~i',
			static function ( array $form_match ) use ( $fields ): string {
				return $form_match[0] . $fields;
			},
			$markup,
			1
		);

		return is_string( $marked ) ? $marked : $markup;
	}

	/**
	 * Parse one supported form shortcode and its numeric form ID.
	 *
	 * @param string $shortcode Shortcode text.
	 * @return array{provider: string, id: int}|null
	 */
	private static function identify_shortcode( string $shortcode ): ?array {
		if ( ! preg_match( '/^\s*\[(contact-form-7|wpforms)\s+([^\]]+)\]\s*$/i', $shortcode, $match ) ) {
			return null;
		}

		$attributes = shortcode_parse_atts( $match[2] );

		if ( ! isset( $attributes['id'] ) || ! is_scalar( $attributes['id'] ) ) {
			return null;
		}

		$raw_id = (string) $attributes['id'];

		// Reject malformed IDs rather than coercing them to another form ID.
		if (
			! preg_match( '/^[1-9][0-9]*$/D', $raw_id )
			|| strlen( $raw_id ) > strlen( (string) PHP_INT_MAX )
			|| (
				strlen( $raw_id ) === strlen( (string) PHP_INT_MAX )
				&& strcmp( $raw_id, (string) PHP_INT_MAX ) > 0
			)
		) {
			return null;
		}

		$id = (int) $raw_id;

		return array(
			'provider' => 'contact-form-7' === strtolower( $match[1] ) ? 'cf7' : 'wpforms',
			'id'       => $id,
		);
	}

	/**
	 * Contact Form 7 confirms mail was sent.
	 *
	 * @param mixed $contact_form Contact Form 7 form object.
	 * @return void
	 */
	public function contact_form_7_success( $contact_form ): void {
		if ( ! is_object( $contact_form ) || ! method_exists( $contact_form, 'id' ) ) {
			return;
		}

		// Provider identifiers must be valid before integer conversion.
		$form_id = InputValue::canonical_integer( $contact_form->id() );

		if ( $form_id <= 0 ) {
			return;
		}

		$this->record_verified_submission( 'cf7', $form_id );
	}

	/**
	 * WPForms fires after a successful form entry.
	 *
	 * @param mixed $fields    Sanitized fields.
	 * @param mixed $entry     Original entry.
	 * @param mixed $form_data Form settings.
	 * @param mixed $entry_id  Entry ID, possibly zero in Lite.
	 * @return void
	 */
	public function wpforms_success( $fields, $entry, $form_data, $entry_id ): void {
		unset( $fields, $entry, $entry_id );

		if ( ! is_array( $form_data ) || ! isset( $form_data['id'] ) || ! is_scalar( $form_data['id'] ) ) {
			return;
		}

		// Reject provider IDs such as "-12", "12abc" or "1e2" instead of
		// silently converting them into the identifier of another form.
		$form_id = InputValue::canonical_integer( $form_data['id'] );

		if ( $form_id <= 0 ) {
			return;
		}

		$this->record_verified_submission( 'wpforms', $form_id );
	}

	/**
	 * Record an event only when the provider confirms the correct form succeeded.
	 *
	 * @param string $provider Provider key.
	 * @param int    $form_id  Verified provider form ID.
	 * @return void
	 */
	private function record_verified_submission( string $provider, int $form_id ): void {
		if (
			$form_id <= 0
			|| ! isset( $_POST['rayslead_verified_campaign'], $_POST['rayslead_verified_nonce'] )
			|| ! is_string( $_POST['rayslead_verified_campaign'] )
			|| ! is_string( $_POST['rayslead_verified_nonce'] )
		) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Campaign ID is checked against its original canonical grammar before the provider-bound nonce is verified.
		$raw_campaign_id = wp_unslash( $_POST['rayslead_verified_campaign'] );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce must remain byte-exact; syntax and wp_verify_nonce checks follow.
		$nonce = wp_unslash( $_POST['rayslead_verified_nonce'] );

		// Preserve the original campaign ID and nonce bytes for strict validation.
		// WordPress nonces are 10 hexadecimal characters. Validate the
		// submitted token as-is; sanitizing it first could change its meaning.
		if (
			! is_string( $nonce )
			|| ! preg_match( '/^[1-9][0-9]*$/D', $raw_campaign_id )
			|| ! preg_match( '/^[a-f0-9]{10}$/D', $nonce )
		) {
			return;
		}

		$campaign_id = InputValue::canonical_integer( $raw_campaign_id );

		if (
			$campaign_id <= 0
			|| ! wp_verify_nonce(
				$nonce,
				'rayslead_verified_form_' . $campaign_id . '_' . $provider . '_' . $form_id
			)
		) {
			return;
		}

		$campaign = $this->campaigns->get( $campaign_id );

		if ( ! $campaign || Constants::STATUS_ACTIVE !== $campaign->status ) {
			return;
		}

		$form = self::identify_shortcode( (string) $campaign->shortcode );

		if (
			null === $form
			|| $provider !== $form['provider']
			|| $form_id !== $form['id']
		) {
			return;
		}

		$key = $provider . ':' . $form_id . ':' . $campaign_id;

		if ( isset( $this->recorded[ $key ] ) ) {
			return;
		}

		$this->recorded[ $key ] = true;
		$this->tracker->track_submission( $campaign_id );
	}
}
