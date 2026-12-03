<?php
/**
 * Campaign tracker.
 *
 * @package RaysLead
 */

namespace RaysLead\Analytics;

use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

/**
 * Campaign tracker.
 *
 * Visitor IDs are established on demand for tracking events, not on each frontend request.
 *
 * @phpstan-import-type CampaignRecord from \RaysLead\Campaigns\CampaignRepository
 */
class Tracker {

	/**
	 * Event repository.
	 *
	 * @var EventRepository
	 */
	private $repository;

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository|null
	 */
	private $campaign_repository;

	/**
	 * Whether the AJAX view-tracking hooks are registered.
	 *
	 * @var bool
	 */
	private static $view_ajax_hooks_registered = false;

	/**
	 * Constructor.
	 *
	 * @param EventRepository         $repository Event repository.
	 * @param CampaignRepository|null $campaign_repository Campaign repository.
	 */
	public function __construct(
		EventRepository $repository,
		?CampaignRepository $campaign_repository = null
	) {
		$this->repository          = $repository;
		$this->campaign_repository = $campaign_repository;

		if ( null !== $this->campaign_repository && ! self::$view_ajax_hooks_registered ) {
			add_action( 'wp_ajax_rayslead_track_view', array( $this, 'ajax_track_view' ) );
			add_action( 'wp_ajax_nopriv_rayslead_track_view', array( $this, 'ajax_track_view' ) );
			self::$view_ajax_hooks_registered = true;
		}
	}

	/**
	 * Track campaign view.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $page_url    Optional page URL.
	 * @return bool Whether the view was recorded.
	 */
	public function track_view(
		int $campaign_id,
		string $page_url = ''
	): bool {

		if ( ! self::has_analytics_consent() ) {
			return false;
		}

		$visitor_id = $this->get_visitor_id();

		$filtered_window = apply_filters(
			'rayslead_view_deduplication_window',
			30 * MINUTE_IN_SECONDS,
			$campaign_id
		);
		$window_seconds  = is_scalar( $filtered_window ) ? (int) $filtered_window : 0;

		if (
			$window_seconds > 0
			&& $this->repository->has_recent_view(
				$campaign_id,
				$visitor_id,
				$window_seconds
			)
		) {
			return false;
		}

		if (
			$window_seconds > 0
			&& ! $this->repository->claim_view( $campaign_id, $visitor_id, $window_seconds )
		) {
			return false;
		}

		$page_url = '' !== $page_url ? esc_url_raw( $page_url ) : $this->get_current_url();

		$inserted = $this->repository->insert(
			$campaign_id,
			Constants::EVENT_VIEW,
			$visitor_id,
			$page_url
		);

		if ( false === $inserted && $window_seconds > 0 ) {
			// A failed write must not suppress legitimate retries for the full window.
			$this->repository->release_guard( hash( 'sha256', 'view|' . $campaign_id . '|' . $visitor_id ) );
		}

		return false !== $inserted;
	}

	/**
	 * Record an actual frontend campaign display.
	 *
	 * @return void
	 */
	public function ajax_track_view(): void {

		check_ajax_referer( 'rayslead_track_view', 'nonce' );

		if ( ! self::has_analytics_consent() ) {
			wp_send_json_success(
				array(
					'tracked' => false,
					'reason'  => 'consent_required',
				)
			);
		}

		if ( $this->should_ignore_view_request() ) {
			wp_send_json_success(
				array(
					'tracked' => false,
					'reason'  => 'automated',
				)
			);
		}

		// Validate the unmodified request value before a sanitizer could rewrite it.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- AJAX nonce verified above.
		$raw_campaign_id = isset( $_POST['campaign_id'] ) && is_string( $_POST['campaign_id'] )
			? wp_unslash( $_POST['campaign_id'] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- canonical_integer validates the unmodified identifier; nonce checked earlier.
			: '';

		$campaign_id = \RaysLead\Core\InputValue::canonical_integer( $raw_campaign_id );

		if ( $campaign_id <= 0 ) {
			wp_send_json_error( array( 'message' => __( 'Invalid campaign.', 'rays-lead-capture' ) ), 400 );
		}

		$campaign_repository = $this->campaign_repository;
		if ( null === $campaign_repository ) {
			wp_send_json_error( array( 'message' => __( 'Campaign validation is unavailable.', 'rays-lead-capture' ) ), 503 );
		}

		$campaign = $campaign_repository->get( $campaign_id );

		if ( ! $campaign || Constants::STATUS_ACTIVE !== $campaign->status ) {
			wp_send_json_error( array( 'message' => __( 'Campaign is not active.', 'rays-lead-capture' ) ), 404 );
		}

		// Validate the original URL before esc_url_raw() can normalize malformed input.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- AJAX nonce verified above.
		$raw_page_url = isset( $_POST['page_url'] ) && is_string( $_POST['page_url'] )
			? wp_unslash( $_POST['page_url'] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Raw URL syntax is validated before URL sanitization; nonce checked earlier.
			: '';

		/*
		 * Reject external, malformed, or out-of-site tracking URLs.
		 * A public AJAX nonce alone does not authenticate the submitted URL.
		 */
		if (
			'' === $raw_page_url
			|| strlen( $raw_page_url ) > 8192
			|| false === filter_var( $raw_page_url, FILTER_VALIDATE_URL )
			|| ! $this->is_valid_tracking_page_url( $raw_page_url )
		) {
			wp_send_json_success(
				array(
					'tracked' => false,
					'reason'  => 'invalid_url',
				)
			);
		}

		$page_url = esc_url_raw( $raw_page_url );

		if ( '' === $page_url || ! $this->is_valid_tracking_page_url( $page_url ) ) {
			wp_send_json_success(
				array(
					'tracked' => false,
					'reason'  => 'invalid_url',
				)
			);
		}

		if ( $this->should_ignore_view_context( $page_url ) ) {
			wp_send_json_success(
				array(
					'tracked' => false,
					'reason'  => 'preview',
				)
			);
		}

		if ( ! $this->allow_public_event( $campaign_id, 'view', 1200, $this->get_visitor_id(), 20 ) ) {
			wp_send_json_success(
				array(
					'tracked' => false,
					'reason'  => 'rate_limited',
				)
			);
		}

		$tracked = $this->track_view( $campaign_id, $page_url );

		wp_send_json_success(
			array(
				'tracked' => $tracked,
			)
		);
	}


	/**
	 * Validate a frontend tracking URL against the configured site origin and path.
	 *
	 * Requests for sites installed in a subdirectory must remain under that path.
	 * Reject ambiguous encoded separators and path traversal before recording views.
	 *
	 * @param string $page_url Submitted frontend URL.
	 * @return bool
	 */
	private function is_valid_tracking_page_url( string $page_url ): bool {
		// Bound all callers before parsing attacker-controlled URLs.
		if ( '' === $page_url || strlen( $page_url ) > 8192 ) {
			return false;
		}

		$reported = wp_parse_url( $page_url );
		$site     = wp_parse_url( home_url( '/' ) );

		if (
			! is_array( $reported )
			|| ! is_array( $site )
			|| ! isset( $reported['scheme'], $reported['host'], $site['scheme'], $site['host'] )
			|| isset( $reported['user'] )
			|| isset( $reported['pass'] )
		) {
			return false;
		}

		$scheme      = strtolower( $reported['scheme'] );
		$site_scheme = strtolower( $site['scheme'] );

		if (
			! in_array( $scheme, array( 'http', 'https' ), true )
			|| ! in_array( $site_scheme, array( 'http', 'https' ), true )
			|| $scheme !== $site_scheme
			|| 0 !== strcasecmp( $reported['host'], $site['host'] )
		) {
			return false;
		}

		$reported_port = isset( $reported['port'] ) ? $reported['port'] : ( 'https' === $scheme ? 443 : 80 );
		$site_port     = isset( $site['port'] ) ? $site['port'] : ( 'https' === $site_scheme ? 443 : 80 );

		if ( $reported_port !== $site_port ) {
			return false;
		}

		$path = $reported['path'] ?? '/';

		if (
			'' === $path
			|| '/' !== $path[0]
			|| false !== strpos( $path, '\\' )
			|| preg_match( '/%(?![0-9a-f]{2})/i', $path )
			|| preg_match( '/%(?:2f|5c|0[0-9a-f]|1[0-9a-f]|7f)/i', $path )
		) {
			return false;
		}

		$decoded_path = rawurldecode( $path );

		if (
			preg_match( '~(?:^|/)\\.{1,2}(?:/|$)~', $decoded_path )
			|| preg_match( '/%(?:2f|5c|0[0-9a-f]|1[0-9a-f]|7f)/i', $decoded_path )
		) {
			return false;
		}

		$site_path = '/' . trim( $site['path'] ?? '/', '/' );

		return '/' === $site_path
			|| $decoded_path === $site_path
			|| 0 === strpos( $decoded_path, $site_path . '/' );
	}

	/**
	 * Track campaign submission.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return void
	 */
	public function track_submission( int $campaign_id ): void {

		if ( ! self::has_analytics_consent() ) {
			return;
		}

		$this->repository->insert(
			$campaign_id,
			Constants::EVENT_SUBMISSION,
			$this->get_visitor_id(),
			$this->get_current_url()
		);
	}

	/**
	 * Apply atomic campaign and first-party visitor budgets to anonymous requests.
	 *
	 * The campaign ceiling bounds database growth from rotating visitor IDs.
	 * Neither budget trusts spoofable forwarded-IP request headers.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $event_type Internal event category.
	 * @param int    $limit Maximum campaign requests per minute.
	 * @param string $visitor_id Validated visitor identifier.
	 * @param int    $visitor_limit Maximum visitor requests per minute.
	 * @return bool
	 */
	private function allow_public_event( int $campaign_id, string $event_type, int $limit, string $visitor_id, int $visitor_limit ): bool {
		return $this->repository->allow_event( $campaign_id, $event_type, $limit, $visitor_id, $visitor_limit );
	}

	/**
	 * Determine whether a view originates from a non-public preview or admin context.
	 *
	 * Logged-in administrators viewing a real frontend page are intentionally allowed.
	 * Only explicit admin and preview page contexts are excluded from analytics.
	 *
	 * @param string $page_url Frontend page URL reported by the tracking script.
	 * @return bool
	 */
	private function should_ignore_view_context( string $page_url ): bool {

		if ( '' === $page_url ) {
			return false;
		}

		$ignore = false;
		$path   = wp_parse_url( $page_url, PHP_URL_PATH );

		$admin_path = wp_parse_url( admin_url( '/' ), PHP_URL_PATH );

		if ( is_string( $path ) && is_string( $admin_path ) && '' !== $admin_path ) {
			$admin_directory = rtrim( $admin_path, '/' );

			if (
				'' !== $admin_directory
				&& (
					$path === $admin_directory
					|| 0 === strpos( $path, $admin_directory . '/' )
				)
			) {
				$ignore = true;
			}
		}

		$query = wp_parse_url( $page_url, PHP_URL_QUERY );

		if ( ! $ignore && is_string( $query ) && '' !== $query ) {
			$query_args = array();
			wp_parse_str( $query, $query_args );

			$preview_keys = array(
				'preview',
				'rayslead_preview',
				'rayslead_campaign_preview',
				'rayslead_builder_preview',
			);

			foreach ( $preview_keys as $preview_key ) {
				if ( empty( $query_args[ $preview_key ] ) ) {
					continue;
				}

				$raw_preview_value = $query_args[ $preview_key ];
				if ( ! is_scalar( $raw_preview_value ) ) {
					continue;
				}

				$preview_value = sanitize_text_field(
					stripslashes( (string) $raw_preview_value )
				);

				if (
					in_array(
						strtolower( $preview_value ),
						array( '1', 'true', 'yes', 'preview' ),
						true
					)
				) {
					$ignore = true;
					break;
				}
			}
		}

		return (bool) apply_filters(
			'rayslead_ignore_view_context',
			$ignore,
			$page_url
		);
	}

	/**
	 * Determine whether the current view request appears automated.
	 *
	 * @return bool
	 */
	private function should_ignore_view_request(): bool {

		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) && is_string( $_SERVER['HTTP_USER_AGENT'] )
			? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) )
			: '';

		$user_agent = substr( $user_agent, 0, 512 );
		$ignore     = '' === $user_agent;

		if ( ! $ignore ) {
			$ignore = (bool) preg_match(
				'/bot|crawler|spider|slurp|bingpreview|facebookexternalhit|headless|lighthouse|uptime|monitor/i',
				$user_agent
			);
		}

		return (bool) apply_filters(
			'rayslead_ignore_view_request',
			$ignore,
			$user_agent
		);
	}

	/**
	 * Require an explicit, trusted, server-side analytics consent decision.
	 *
	 * The site must integrate its consent platform through this filter and
	 * evaluate consent from a trusted source (for example, a validated CMP
	 * cookie). Never rely solely on a client-submitted consent flag.
	 * No analytics are recorded until the filter returns boolean true.
	 *
	 * @return bool Whether this request has analytics consent.
	 */
	public static function has_analytics_consent(): bool {
		$granted = true === apply_filters( 'rayslead_analytics_consent_granted', false );

		if ( ! $granted ) {
			self::clear_visitor_cookie();
		}

		return $granted;
	}

	/**
	 * Remove an existing visitor identifier when analytics consent is absent.
	 *
	 * Run before output on every request, including non-tracking page loads.
	 * Consent integrations must register their filter before wp_loaded.
	 *
	 * @return void
	 */
	public static function enforce_analytics_consent(): void {
		self::has_analytics_consent();
	}

	/**
	 * Expire the HttpOnly visitor cookie using its original cookie scope.
	 *
	 * There is deliberately no public request flag that can grant consent.
	 * A missing, revoked, or non-boolean trusted consent decision means denial.
	 *
	 * @return void
	 */
	private static function clear_visitor_cookie(): void {
		$cookie_name = Constants::VISITOR_COOKIE;

		if ( ! isset( $_COOKIE[ $cookie_name ] ) ) {
			return;
		}

		if ( ! headers_sent() ) {
			setcookie(
				$cookie_name,
				'',
				array(
					'expires'  => time() - HOUR_IN_SECONDS,
					'path'     => COOKIEPATH ? COOKIEPATH : '/',
					'domain'   => COOKIE_DOMAIN,
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);
		}

		// setcookie() does not modify the request's cookie array.
		unset( $_COOKIE[ $cookie_name ] );
	}

	/**
	 * Generate a first-party visitor identifier.
	 *
	 * A random identifier is stored in a cookie. No IP address is retained.
	 *
	 * @return string
	 */
	private function get_visitor_id(): string {

		$cookie_name = Constants::VISITOR_COOKIE;

		// Reject malformed cookie data rather than sanitizing it into a valid UUID.
		$existing_cookie = isset( $_COOKIE[ $cookie_name ] ) && is_string( $_COOKIE[ $cookie_name ] )
			? wp_unslash( $_COOKIE[ $cookie_name ] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- UUIDv4 is validated in the next branch without lossy sanitization.
			: '';

		if ( wp_is_uuid( $existing_cookie, 4 ) ) {
			return $existing_cookie;
		}

		$visitor_id = wp_generate_uuid4();

		if ( ! headers_sent() ) {
			setcookie(
				$cookie_name,
				$visitor_id,
				array(
					'expires'  => time() + YEAR_IN_SECONDS,
					'path'     => COOKIEPATH ? COOKIEPATH : '/',
					'domain'   => COOKIE_DOMAIN,
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);
		}

		// setcookie() does not update $_COOKIE until the next HTTP request.
		// Keep rate limiting, deduplication and storage on the same identity now.
		$_COOKIE[ $cookie_name ] = $visitor_id;

		return $visitor_id;
	}

	/**
	 * Get current page URL.
	 *
	 * @return string
	 */
	private function get_current_url(): string {

		$site_url = wp_parse_url( home_url( '/' ) );
		// REQUEST_URI is a server variable, not WordPress-slashed form data.
		// Preserve its percent-encoded bytes while rejecting invalid URL syntax.
		$request_uri = isset( $_SERVER['REQUEST_URI'] ) && is_string( $_SERVER['REQUEST_URI'] )
			? $_SERVER['REQUEST_URI'] // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Server REQUEST_URI is not WP-slashed; preserve encoded bytes for strict URL parsing below.
			: '';

		if (
			! is_array( $site_url )
			|| ! isset( $site_url['scheme'], $site_url['host'] )
			|| ! in_array( strtolower( $site_url['scheme'] ), array( 'http', 'https' ), true )
			|| '' === $site_url['host']
			|| '' === $request_uri
			|| '/' !== $request_uri[0]
			|| ( isset( $request_uri[1] ) && '/' === $request_uri[1] )
			|| strlen( $request_uri ) > 8192
			|| preg_match( '/[\\x00-\\x20\\x7f\\\\\\#]/', $request_uri )
			|| preg_match( '/%(?![a-fA-F0-9]{2})/', $request_uri )
		) {
			return '';
		}

		$origin = $site_url['scheme'] . '://' . $site_url['host'];

		if ( isset( $site_url['port'] ) ) {
			$origin .= ':' . $site_url['port'];
		}

		return esc_url_raw( $origin . $request_uri );
	}

	/**
	 * Record a signed conversion-success callback or a separate CTA redirect.
	 *
	 * A public success URL reflects the configuration of the originating form
	 * system; it cannot independently prove that a submission occurred.
	 *
	 * @return void
	 */
	public function maybe_track_conversion(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public purpose-bound tracking link, not an authenticated user action.
		if ( ! isset( $_GET['rayslead_conversion'] ) ) {
			return;
		}

		// Form success links are navigation destinations, never POST mutation targets.
		$method = isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] )
			? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) )
			: '';

		if ( 'GET' !== $method ) {
			$this->reject_conversion_request();
		}

		// Validate the original signed fields before any sanitizer could rewrite them.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public GET links use strict grammar validation and purpose-bound HMAC verification, not WordPress nonces.
		$raw_id      = isset( $_GET['rayslead_conversion'] ) && is_string( $_GET['rayslead_conversion'] ) ? wp_unslash( $_GET['rayslead_conversion'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Original signed parameter is validated against a strict grammar and verified by HMAC.
		$raw_purpose = isset( $_GET['rayslead_event'] ) && is_string( $_GET['rayslead_event'] ) ? wp_unslash( $_GET['rayslead_event'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Original signed parameter is validated against a strict grammar and verified by HMAC.
		$raw_token   = isset( $_GET['rayslead_token'] ) && is_string( $_GET['rayslead_token'] ) ? wp_unslash( $_GET['rayslead_token'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Original signed parameter is validated against a strict grammar and verified by HMAC.
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if (
			! preg_match( '/^[1-9][0-9]{0,9}$/D', $raw_id )
			|| ! in_array( $raw_purpose, array( 'submission', 'cta' ), true )
			|| ! preg_match( '/^[a-f0-9]{64}$/D', $raw_token )
		) {
			$this->reject_conversion_request();
			return;
		}

		$campaign_id = \RaysLead\Core\InputValue::canonical_integer( $raw_id );
		$purpose     = $raw_purpose;
		$token       = $raw_token;

		// Only canonical signed-link purposes and matching signatures are accepted.
		if (
			! \RaysLead\Core\ConversionUrl::verify( $campaign_id, $purpose, $token )
		) {
			$this->reject_conversion_request();
		}

		$campaign_repository = $this->campaign_repository;
		if ( null === $campaign_repository ) {
			$this->reject_conversion_request();
			return;
		}

		$campaign = $campaign_repository->get( $campaign_id );

		if ( null === $campaign || Constants::STATUS_ACTIVE !== $campaign->status ) {
			$this->reject_conversion_request();
			return;
		}

		$settings = json_decode( is_string( $campaign->settings ) ? $campaign->settings : '', true );
		$settings = is_array( $settings ) ? $settings : array();
		$is_cta   = 'cta' === $purpose;

		if ( $is_cta ) {
			$action = \RaysLead\Core\InputValue::text( $settings['cta_action'] ?? 'none' );
			if ( 'open_url' !== $action ) {
				$this->reject_conversion_request();
			}
			$destination = \RaysLead\Core\InputValue::text( $settings['cta_url'] ?? '' );
		} else {
			$destination = is_string( $campaign->thank_you_url ?? null )
				? trim( $campaign->thank_you_url )
				: '';
		}

		// Never accept a redirect destination from the public request.
		$valid_destination = '';
		if ( '' !== $destination ) {
			$scheme = wp_parse_url( $destination, PHP_URL_SCHEME );
			$host   = wp_parse_url( $destination, PHP_URL_HOST );

			if (
				false !== filter_var( $destination, FILTER_VALIDATE_URL )
				&& is_string( $scheme )
				&& in_array( strtolower( $scheme ), array( 'http', 'https' ), true )
				&& is_string( $host )
				&& '' !== $host
				&& null === wp_parse_url( $destination, PHP_URL_USER )
				&& null === wp_parse_url( $destination, PHP_URL_PASS )
			) {
				$valid_destination = $destination;
			}
		}

		// Invalid or removed CTA destinations must never produce a CTA event.
		if ( $is_cta && '' === $valid_destination ) {
			$this->reject_conversion_request();
		}

		if ( self::has_analytics_consent() ) {
			$visitor_id = $this->get_visitor_id();
			$event_type = $is_cta ? Constants::EVENT_REDIRECT : Constants::EVENT_SUBMISSION;
			$guard_key  = hash( 'sha256', $purpose . '|' . $campaign_id . '|' . $visitor_id );

			// Separate budgets and dedupe scopes prevent CTA clicks becoming leads.
			if (
				$this->allow_public_event( $campaign_id, $purpose, 1200, $visitor_id, 12 )
				&& $this->repository->claim_guard( $guard_key, 5 * MINUTE_IN_SECONDS )
			) {
				// Do not store signed tracking tokens inside the analytics page_url field.
				$inserted = $this->repository->insert( $campaign_id, $event_type, $visitor_id, '' );

				if ( false === $inserted ) {
					// Permit a later retry if the deduplicated event could not be stored.
					$this->repository->release_guard( $guard_key );

					/**
					 * Fires when analytics storage fails; no visitor identifier or signed URL is exposed.
					 *
					 * @param int    $campaign_id Campaign identifier.
					 * @param string $event_type  Internal event type.
					 */
					do_action( 'rayslead_analytics_insert_failed', $campaign_id, $event_type );
				}
			}
		}

		nocache_headers();
		// Signed tracking URLs must not be indexed or sent to a destination as a referrer.
		if ( ! headers_sent() ) {
			header( 'Referrer-Policy: no-referrer' );
			header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
		}

		if ( '' !== $valid_destination ) {
			wp_redirect( $valid_destination, 303, 'Ray\'s Lead Capture' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- Saved, validated http(s) campaign destination.
			exit;
		}

		wp_die(
			esc_html__( 'Thank you! Your response has been received.', 'rays-lead-capture' ),
			esc_html__( 'Thank You', 'rays-lead-capture' ),
			array( 'response' => 200 )
		);
	}

	/**
	 * Reject unsigned, malformed, disabled, or inappropriate tracking requests.
	 *
	 * @return void
	 */
	private function reject_conversion_request(): void {
		nocache_headers();
		wp_die(
			esc_html__( 'This tracking link is unavailable.', 'rays-lead-capture' ),
			esc_html__( 'Invalid Tracking Link', 'rays-lead-capture' ),
			array( 'response' => 404 )
		);
	}
}
