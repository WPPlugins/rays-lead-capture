<?php
/**
 * Suggested privacy-policy text for site administrators.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Integrates with the WordPress privacy-policy editor.
 */
final class Privacy {

	/**
	 * Register the privacy-policy content callback.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'admin_init', array( __CLASS__, 'suggest_policy' ) );
	}

	/**
	 * Offer suggested text without altering the site's published policy.
	 *
	 * @return void
	 */
	public static function suggest_policy(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$content  = '<p>' . esc_html__( 'Ray\'s Lead Capture records campaign views and conversion-attribution events in this site\'s WordPress database. New records may contain a pseudonymous visitor identifier, an event timestamp, a campaign identifier, and a page URL containing the origin and path but not the query string or fragment. Older records may still contain URL query parameters saved before URL minimization was introduced; site administrators should review historical analytics for sensitive data and handle any cleanup carefully. The plugin does not itself collect the form entries submitted to third-party form plugins.', 'rays-lead-capture' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Analytics recording requires an explicit server-side consent integration. Until the site grants analytics consent, events are not recorded and no visitor identifier is created by the tracker. With consent, a tracking event may set a first-party visitor identifier cookie for up to one year. If consent is withdrawn, the existing identifier cookie is expired on the next WordPress request, provided headers can still be sent. Historical analytics records are not automatically erased by consent withdrawal. New installations retain analytics events for 90 days by default, while existing installations keep their saved retention preference (including unlimited retention). Administrators can choose 30, 90, 180, 365, or 730 days, or unlimited retention. Deactivation preserves data. Optional uninstall cleanup is disabled by default.', 'rays-lead-capture' ) . '</p>';
		$content .= '<p>' . esc_html__( 'The plugin does not automatically transmit locally collected analytics to the plugin developer. Signed conversion URLs continue to redirect or display the configured destination without analytics consent; a conversion-attributed event is recorded only with consent, and opening a link does not independently establish that a form submission succeeded. Site administrators should customize this disclosure to reflect their actual campaign setup, consent practices, and any form providers they use.', 'rays-lead-capture' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Analytics records are keyed by a pseudonymous browser identifier rather than the visitor\'s email address. Administrators can use Tools → Ray\'s Lead Capture Privacy to export analytics in CSV pages or erase records by a verified visitor UUID. This does not automatically prove the requester\'s identity and does not integrate with the email-based WordPress personal-data exporter/eraser; independent identity verification is required.', 'rays-lead-capture' ) . '</p>';

		wp_add_privacy_policy_content(
			__( 'Ray\'s Lead Capture', 'rays-lead-capture' ),
			$content
		);
	}
}
