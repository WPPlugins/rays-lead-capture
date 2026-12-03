<?php
/**
 * Purpose-bound conversion tracking links.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Create and validate signed campaign tracking URLs.
 *
 * Links are not proof of a completed form submission. They should be used
 * only as the success destination of the selected form system.
 */
final class ConversionUrl {

	/**
	 * Generate a purpose-bound tracking link.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $purpose     Either submission or cta.
	 * @return string
	 */
	public static function build( int $campaign_id, string $purpose = 'submission' ): string {
		if ( $campaign_id <= 0 || ! in_array( $purpose, array( 'submission', 'cta' ), true ) ) {
			return '';
		}

		return add_query_arg(
			array(
				'rayslead_conversion' => $campaign_id,
				'rayslead_event'      => $purpose,
				'rayslead_token'      => self::token( $campaign_id, $purpose ),
			),
			home_url( '/' )
		);
	}

	/**
	 * Check a signed campaign link in constant time.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $purpose     Submission or CTA.
	 * @param string $provided    Request token.
	 * @return bool
	 */
	public static function verify( int $campaign_id, string $purpose, string $provided ): bool {
		if (
			$campaign_id <= 0
			|| ! in_array( $purpose, array( 'submission', 'cta' ), true )
			|| ! preg_match( '/^[a-f0-9]{64}$/D', $provided )
		) {
			return false;
		}

		return hash_equals( self::token( $campaign_id, $purpose ), $provided );
	}

	/**
	 * Derive a distinct token for each campaign and event purpose.
	 *
	 * Uses the site's WordPress authentication salt, not a public campaign ID.
	 * Rotating WordPress salts invalidates previously copied tracking links.
	 *
	 * @param int    $campaign_id Campaign ID.
	 * @param string $purpose     Submission or CTA.
	 * @return string
	 */
	private static function token( int $campaign_id, string $purpose ): string {
		return hash_hmac(
			'sha256',
			'rayslead-conversion-v1|' . $purpose . '|' . $campaign_id,
			wp_salt( 'auth' )
		);
	}
}
