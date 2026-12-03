<?php
/**
 * Template renderer.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Rendering;

use RaysLead\Templates\Layouts\LayoutRegistry;

use RaysLead\Templates\Template;

defined( 'ABSPATH' ) || exit;

/**
 * Coordinates rendering of RAYSLEAD templates.
 */
final class TemplateRenderer {

	/**
	 * Layout registry.
	 *
	 * @var LayoutRegistry
	 */

	private LayoutRegistry $layout_registry;

	/**
	 * Component renderer.
	 *
	 * @var ComponentRenderer
	 */

	private ComponentRenderer $component_renderer;

	/**
	 * Constructor.
	 *
	 * @param LayoutRegistry    $layout_registry    Layout registry.
	 * @param ComponentRenderer $component_renderer Component renderer.
	 */
	public function __construct(
		LayoutRegistry $layout_registry,
		ComponentRenderer $component_renderer
	) {

		$this->layout_registry = $layout_registry;

		$this->component_renderer = $component_renderer;
	}

	/**
	 * Render a template.
	 *
	 * @param Template                $template      Template instance.
	 * @param string                  $campaign_type Campaign type.
	 * @param array<array-key, mixed> $overrides     Campaign-level overrides.
	 * @return string
	 */
	public function render(
		Template $template,
		string $campaign_type,
		array $overrides = array()
	): string {

		$campaign_type = sanitize_key( $campaign_type );

		if ( ! $template->supports_campaign_type( $campaign_type ) ) {
			return '';
		}

		$content = $this->resolve_content(
			$template,
			$overrides
		);

		$settings = $this->resolve_settings(
			$template,
			$overrides
		);

		$layout_id = $this->resolve_layout_id(
			$template,
			$settings
		);

		$layout = $this->layout_registry->get(
			$layout_id
		);

		if ( null === $layout ) {
			return '';
		}

		return $layout->render(
			$template,
			$content,
			$settings,
			$campaign_type,
			$this->component_renderer
		);
	}

	/**
	 * Resolve the layout selected for this campaign.
	 *
	 * Campaign-level layout selection takes precedence over the master
	 * template's historical layout. Legacy coupon-tear-off templates migrate
	 * to the modern Coupon / Offer layout unless a campaign explicitly selects
	 * another registered layout.
	 *
	 * @param Template                $template Template instance.
	 *
	 * @param array<array-key, mixed> $settings Resolved settings.
	 * @return string
	 */
	private function resolve_layout_id(
		Template $template,
		array $settings
	): string {

		$design = isset( $settings['design'] )
			&& is_array( $settings['design'] )
			? $settings['design']
			: array();

		if ( isset( $design['layout'] ) ) {
			$override_layout_id = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design['layout']
				)
			);

			if (
				'' !== $override_layout_id
				&& $this->layout_registry->has(
					$override_layout_id
				)
			) {
				return $override_layout_id;
			}
		}

		$layout_id = sanitize_key(
			$template->get_layout()
		);

		if (
			'coupon-tear-off' === $layout_id
			&& $this->layout_registry->has( 'coupon-offer' )
		) {
			$layout_id = 'coupon-offer';
		}

		return $layout_id;
	}

	/**
	 * Resolve default and campaign-level content.
	 *
	 * @param Template                $template  Template instance.
	 * @param array<array-key, mixed> $overrides Campaign overrides.
	 * @return array<array-key, mixed>
	 */
	private function resolve_content(
		Template $template,
		array $overrides
	): array {

		$content = array();

		foreach ( $template->get_content() as $key => $component ) {

			if ( ! is_array( $component ) ) {

				continue;

			}

			$content[ $key ] = isset( $component['value'] )

				? \RaysLead\Core\InputValue::text( $component['value'] )

				: '';

		}

		if (

			isset( $overrides['content'] )

			&& is_array( $overrides['content'] )

		) {

			foreach ( $overrides['content'] as $key => $value ) {

				if ( ! array_key_exists( $key, $content ) ) {

					continue;

				}

				$content[ $key ] = is_scalar( $value )

					? (string) $value

					: '';
			}
		}

		return $content;
	}

	/**
	 * Resolve template settings and campaign-level overrides.
	 * Campaign overrides are merged into the master template defaults rather
	 * than replacing complete settings groups. This allows campaign-level
	 * design values such as theme and template width to coexist with future
	 * master-template design defaults.
	 *
	 * @param Template                $template  Template instance.
	 * @param array<array-key, mixed> $overrides Campaign overrides.
	 * @return array<array-key, mixed>
	 */
	private function resolve_settings(
		Template $template,
		array $overrides
	): array {

		$settings = $template->get_defaults();

		if (
			isset( $overrides['media'] )
			&& is_array( $overrides['media'] )
		) {
			$settings['media'] = array_merge(
				isset( $settings['media'] )
					&& is_array( $settings['media'] )
					? $settings['media']
					: array(),
				$overrides['media']
			);
		}

		if (
			isset( $overrides['form'] )
			&& is_array( $overrides['form'] )
		) {
			$settings['form'] = array_merge(
				isset( $settings['form'] )
					&& is_array( $settings['form'] )
					? $settings['form']
					: array(),
				$overrides['form']
			);
		}

		$design = isset( $settings['design'] )
			&& is_array( $settings['design'] )
			? $settings['design']
			: array();

		if (
			! isset( $design['style'] )
			&& isset( $settings['style'] )
		) {
			$design['style'] = sanitize_key(
				\RaysLead\Core\InputValue::text( $settings['style'] )
			);
		}

		if (
			! isset( $design['width'] )
			&& isset( $settings['width'] )
		) {
			$design['width'] = absint(
				\RaysLead\Core\InputValue::integer(
					$settings['width']
				)
			);
		}

		if (
			isset( $overrides['design'] )
			&& is_array( $overrides['design'] )
		) {
			if ( isset( $overrides['design']['layout'] ) ) {
				$design['layout'] = sanitize_key(
					\RaysLead\Core\InputValue::text( $overrides['design']['layout'] )
				);
			}

			if ( isset( $overrides['design']['style'] ) ) {
				$design['style'] = sanitize_key(
					\RaysLead\Core\InputValue::text( $overrides['design']['style'] )
				);
			}

			if ( isset( $overrides['design']['width'] ) ) {
				$design['width'] = absint(
					\RaysLead\Core\InputValue::integer(
						$overrides['design']['width']
					)
				);
			}

			if ( isset( $overrides['design']['media_position'] ) ) {
				$design['media_position'] = sanitize_key(
					\RaysLead\Core\InputValue::text( $overrides['design']['media_position'] )
				);
			}
		}

		$template_width = isset( $design['width'] )
			? absint( \RaysLead\Core\InputValue::integer( $design['width'] ) )
			: 680;

		$template_width = max(
			320,
			min(
				1200,
				$template_width
			)
		);

		$design['width']    = $template_width;
		$settings['design'] = $design;

		return $settings;
	}
}
