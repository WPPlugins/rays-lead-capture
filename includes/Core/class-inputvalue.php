<?php
/**
 * Defensive scalar normalization at external data boundaries.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Normalize unknown values before WordPress formatting and sanitization.
 */
final class InputValue {

	/**
	 * Return a string for scalar input, or an empty string for compound input.
	 *
	 * @param mixed $value Unknown external value.
	 * @return string
	 */
	public static function text( $value ): string {
		return is_scalar( $value ) ? (string) $value : '';
	}

	/**
	 * Return an absolute integer for scalar input.
	 *
	 * @param mixed $value Unknown external value.
	 * @return int
	 */
	public static function integer( $value ): int {
		return is_scalar( $value ) ? absint( $value ) : 0;
	}

	/**
	 * Return a finite numeric value or zero.
	 *
	 * @param mixed $value Unknown external value.
	 * @return float
	 */
	public static function decimal( $value ): float {
		if ( ! is_scalar( $value ) || ! is_numeric( $value ) ) {
			return 0.0;
		}

		$result = (float) $value;
		return is_finite( $result ) ? $result : 0.0;
	}

	/**
	 * Normalize arbitrary input to an array.
	 *
	 * @param mixed $value Unknown external value.
	 * @return array<array-key, mixed>
	 */
	public static function arr( $value ): array {
		return is_array( $value ) ? $value : array();
	}


	/**
	 * Read and sanitize a scalar GET value at its request boundary.
	 *
	 * @param string $key     Expected query parameter.
	 * @param string $fallback Fallback if absent or not scalar.
	 * @return string
	 */
	public static function query_text( string $key, string $fallback = '' ): string {
		if ( ! isset( $_GET[ $key ] ) || ! is_scalar( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only query input; mutations verify nonces separately.
			return $fallback;
		}

		return sanitize_text_field( wp_unslash( (string) $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only query input sanitized here.
	}

	/**
	 * Read a sanitized query slug.
	 *
	 * @param string $key     Expected query parameter.
	 * @param string $fallback Fallback.
	 * @return string
	 */
	public static function query_key( string $key, string $fallback = '' ): string {
		if ( ! isset( $_GET[ $key ] ) || ! is_string( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only navigation parameter.
			return $fallback;
		}

		// Check the original value before sanitize_key() can turn it into another valid slug.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Read-only accessor; canonical_key rejects modified identifiers instead of silently sanitizing them.
		return self::canonical_key( wp_unslash( $_GET[ $key ] ), $fallback );
	}

	/**
	 * Read a nonnegative integer from the query string.
	 *
	 * @param string $key     Expected query parameter.
	 * @param int    $fallback Fallback.
	 * @return int
	 */
	public static function query_integer( string $key, int $fallback = 0 ): int {
		if ( ! isset( $_GET[ $key ] ) || ! is_scalar( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only query input.
			return $fallback;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Read-only accessor; canonical_integer rejects noncanonical values before conversion.
		return self::canonical_integer( wp_unslash( (string) $_GET[ $key ] ), $fallback );
	}

	/**
	 * Read an explicitly sanitized search value from GET/POST requests.
	 *
	 * @param string $key     Search parameter.
	 * @param string $fallback Fallback.
	 * @return string
	 */
	public static function request_text( string $key, string $fallback = '' ): string {
		if ( ! isset( $_REQUEST[ $key ] ) || ! is_scalar( $_REQUEST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only search filter.
			return $fallback;
		}

		return sanitize_text_field( wp_unslash( (string) $_REQUEST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only search filter.
	}

	/**
	 * Read plain-text POST input. The caller must verify capabilities/nonces.
	 *
	 * @param string $key     Form field key.
	 * @param string $fallback Fallback.
	 * @return string
	 */
	public static function post_text( string $key, string $fallback = '' ): string {
		if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Accessor only reads request data; state-changing callers must verify their own nonce and capability.
			return $fallback;
		}

		return sanitize_text_field( wp_unslash( (string) $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- This accessor sanitizes only; mutation callers verify nonce and capability.
	}

	/**
	 * Read a POST identifier as a WordPress key.
	 *
	 * @param string $key     Form field key.
	 * @param string $fallback Fallback.
	 * @return string
	 */
	public static function post_key( string $key, string $fallback = '' ): string {
		if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Accessor only; mutations verify nonce and capability.
			return $fallback;
		}

		// Reject malformed input instead of silently converting it to an allowed action or ID.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Accessor only; caller verifies nonce and canonical_key rejects lossy normalization.
		return self::canonical_key( wp_unslash( $_POST[ $key ] ), $fallback );
	}

	/**
	 * Sanitize an incoming URL without removing legitimate percent encodings.
	 *
	 * @param string $key Form field key.
	 * @return string
	 */
	public static function post_url( string $key ): string {
		if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Accessor only reads request data; state-changing callers must verify their own nonce and capability.
			return '';
		}

		return esc_url_raw( wp_unslash( (string) $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- This accessor sanitizes only; mutation callers verify nonce and capability.
	}

	/**
	 * Read a nonnegative integer from a POST field.
	 *
	 * @param string $key     Form field key.
	 * @param int    $fallback Fallback.
	 * @return int
	 */
	public static function post_integer( string $key, int $fallback = 0 ): int {
		if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Accessor only reads request data; state-changing callers must verify their own nonce and capability.
			return $fallback;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Accessor only; caller checks nonce and canonical_integer checks the untouched numeric grammar.
		return self::canonical_integer( wp_unslash( (string) $_POST[ $key ] ), $fallback );
	}

	/**
	 * Validate an unmodified canonical nonnegative decimal before conversion.
	 *
	 * Reject coercion, whitespace, leading zeros, percent encodings and overflow.
	 *
	 * @param mixed $value    Raw scalar input.
	 * @param int   $fallback Value to return for malformed input.
	 * @return int
	 */
	public static function canonical_integer( $value, int $fallback = 0 ): int {
		if ( ! is_string( $value ) && ! is_int( $value ) ) {
			return $fallback;
		}

		$raw = (string) $value;

		if ( ! preg_match( '/^(?:0|[1-9][0-9]*)$/D', $raw ) ) {
			return $fallback;
		}

		$number = filter_var( $raw, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) );

		return false !== $number ? $number : $fallback;
	}

	/**
	 * Validate a canonical WordPress key before sanitization.
	 *
	 * Incoming identifiers and action names must not be silently rewritten into
	 * another valid value (for example, "open_url!" becoming "open_url").
	 *
	 * @param mixed  $value    Untrusted original input.
	 * @param string $fallback Value returned when input is not canonical.
	 * @return string
	 */
	public static function canonical_key( $value, string $fallback = '' ): string {
		if ( ! is_string( $value ) || '' === $value || ! preg_match( '/^[a-z0-9_-]+$/D', $value ) ) {
			return $fallback;
		}

		return sanitize_key( $value );
	}

	/**
	 * Accept only the canonical checked checkbox value.
	 *
	 * @param string $key Form field key.
	 * @return bool
	 */
	public static function post_checked( string $key ): bool {
		return '1' === self::post_text( $key );
	}

	/**
	 * Normalize a list of scalar text values.
	 *
	 * @param mixed $value Unknown external value.
	 * @return list<string>
	 */
	public static function texts( $value ): array {
		if ( ! is_array( $value ) ) {
			return array();
		}

		$result = array();
		foreach ( $value as $item ) {
			if ( is_scalar( $item ) ) {
				$result[] = (string) $item;
			}
		}

		return $result;
	}
}
