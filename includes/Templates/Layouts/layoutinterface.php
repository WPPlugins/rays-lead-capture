<?php
/**
 * Template layout interface.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

use RaysLead\Templates\Rendering\ComponentRenderer;
use RaysLead\Templates\Template;

defined( 'ABSPATH' ) || exit;

/**
 * Contract for RAYSLEAD template layouts.
 */
interface LayoutInterface {

	/**
	 * Get the layout identifier.
	 *
	 * @return string
	 */
	public function get_id(): string;

	/**
	 * Get the human-readable layout name.
	 *
	 * @return string
	 */
	public function get_name(): string;

	/**
	 * Get the layout family label.
	 *
	 * @return string
	 */
	public function get_family(): string;

	/**
	 * Get supported media positions.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_media_positions(): array;

	/**
	 * Get the default media position.
	 *
	 * @return string
	 */
	public function get_default_media_position(): string;

	/**
	 * Determine whether a media position is supported.
	 *
	 * @param string $position Media position.
	 * @return bool
	 */
	public function supports_media_position( string $position ): bool;

	/**
	 * Render the layout.
	 *
	 * @param Template                $template           Template instance.
	 * @param array<array-key, mixed> $content            Resolved campaign content.
	 * @param array<array-key, mixed> $settings           Render settings.
	 * @param string                  $campaign_type      Campaign type.
	 * @param ComponentRenderer       $component_renderer Component renderer.
	 * @return string
	 */
	public function render(
		Template $template,
		array $content,
		array $settings,
		string $campaign_type,
		ComponentRenderer $component_renderer
	): string;
}
