<?php
/**
 * Shared campaign layout design helpers.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

defined( 'ABSPATH' ) || exit;

/**
 * Resolves shared campaign layout design values.
 */
final class CampaignLayoutDesign {

	/**
	 * Default campaign template width in pixels.
	 *
	 * @var int
	 */
	public const DEFAULT_TEMPLATE_WIDTH = 680;

	/**
	 * Minimum campaign template width in pixels.
	 *
	 * @var int
	 */
	public const MIN_TEMPLATE_WIDTH = 320;

	/**
	 * Maximum campaign template width in pixels.
	 *
	 * @var int
	 */
	public const MAX_TEMPLATE_WIDTH = 1200;

	/**
	 * Resolve the configured campaign template width.
	 *
	 * @param array<array-key, mixed> $settings Render settings.
	 * @return int
	 */
	public static function get_template_width(
		array $settings
	): int {

		$design = isset( $settings['design'] )
			&& is_array( $settings['design'] )
			? $settings['design']
			: array();

		$template_width = isset( $design['width'] )
			? absint(
				\RaysLead\Core\InputValue::integer(
					$design['width']
				)
			)
			: self::DEFAULT_TEMPLATE_WIDTH;

		return max(
			self::MIN_TEMPLATE_WIDTH,
			min(
				self::MAX_TEMPLATE_WIDTH,
				$template_width
			)
		);
	}

	/**
	 * Build the responsive inner campaign width style.
	 *
	 * Popup campaigns retain a viewport margin while inline campaigns may
	 * use the full width of their parent container.
	 *
	 * @param int    $template_width Campaign width in pixels.
	 * @param string $campaign_type  Campaign display type.
	 * @return string
	 */
	public static function get_inner_width_style(
		int $template_width,
		string $campaign_type
	): string {

		$template_width = max(
			self::MIN_TEMPLATE_WIDTH,
			min(
				self::MAX_TEMPLATE_WIDTH,
				$template_width
			)
		);

		$campaign_type = sanitize_key(
			$campaign_type
		);

		if ( 'popup' === $campaign_type ) {
			return sprintf(
				'width: min(92vw, %1$dpx); max-width: %1$dpx;',
				$template_width
			);
		}

		return sprintf(
			'width: min(100%%, %1$dpx); max-width: %1$dpx;',
			$template_width
		);
	}

	/**
	 * Build the campaign width custom property.
	 *
	 * @param int $template_width Campaign width in pixels.
	 * @return string
	 */
	public static function get_width_custom_property(
		int $template_width
	): string {

		$template_width = max(
			self::MIN_TEMPLATE_WIDTH,
			min(
				self::MAX_TEMPLATE_WIDTH,
				$template_width
			)
		);

		return sprintf(
			'--rayslead-campaign-width: %dpx;',
			$template_width
		);
	}
}
