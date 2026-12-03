<?php
/**
 * Plugin constants.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Centralized plugin constants.
 */
final class Constants {

	/**
	 * Campaign statuses.
	 */
	const STATUS_ACTIVE  = 'active';
	const STATUS_DRAFT   = 'draft';
	const STATUS_TRASHED = 'trashed';

	/**
	 * Campaign display types.
	 */
	const DISPLAY_INLINE = 'inline';
	const DISPLAY_POPUP  = 'popup';

	/**
	 * Free campaign targeting modes.
	 */
	const TARGET_SHORTCODE = 'shortcode';
	const TARGET_SITE_WIDE = 'sitewide';

	/**
	 * Frontend visitor cookie.
	 */
	const VISITOR_COOKIE = 'rayslead_visitor';

	/**
	 * Campaign view tracking cookie prefix.
	 */
	const VIEW_COOKIE_PREFIX = 'rayslead_view_';

	/**
	 * Event types.
	 */
	const EVENT_VIEW   = 'view';
	const EVENT_OPEN   = 'open';
	const EVENT_SUBMIT = 'submit';
	const EVENT_CLOSE  = 'close';

	/**
	 * Option names.
	 */
	const OPTION_SETTINGS   = 'rayslead_settings';
	const OPTION_VERSION    = 'rayslead_version';
	const CAPABILITY_MANAGE = 'manage_options';
	const DB_VERSION        = '1.4.0';

	/**
	 * Database table suffixes.
	 *
	 * Used with:
	 *
	 * $wpdb->prefix . Constants::TABLE_CAMPAIGNS
	 */
	const TABLE_CAMPAIGNS    = 'rayslead_campaigns';
	const TABLE_EVENTS       = 'rayslead_events';
	const TABLE_EVENT_GUARDS = 'rayslead_event_guards';
	const TABLE_INSTALLS     = 'rayslead_installs';

	/**
	 * Event types.
	 */
	const EVENT_SUBMISSION = 'submission';
	const EVENT_REDIRECT   = 'redirect';

	/**
	 * Capability names.
	 *
	 * For MVP we will use manage_options,
	 * but these are reserved for future use.
	 */
	const CAP_MANAGE_CAMPAIGNS = 'manage_rayslead_campaigns';
	const CAP_VIEW_ANALYTICS   = 'view_rayslead_analytics';

	/**
	 * Prevent instantiation.
	 */
	private function __construct() {}
}
