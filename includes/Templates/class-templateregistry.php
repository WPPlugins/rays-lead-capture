<?php
/**
 * Template registry.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Stores registered RAYSLEAD master templates.
 */
final class TemplateRegistry {

	/**
	 * Registered templates.
	 *
	 * @var array<string, Template>
	 */
	private array $templates = array();

	/**
	 * Register a template.
	 *
	 * @param Template $template Template instance.
	 * @return bool
	 */
	public function register( Template $template ): bool {

		$template_id = $template->get_id();

		if ( '' === $template_id ) {
			return false;
		}

		if ( $this->has( $template_id ) ) {
			return false;
		}

		$this->templates[ $template_id ] = $template;

		return true;
	}

	/**
	 * Determine whether a template is registered.
	 *
	 * @param string $template_id Template ID.
	 * @return bool
	 */
	public function has( string $template_id ): bool {

		$template_id = sanitize_key(
			$template_id
		);

		return isset(
			$this->templates[ $template_id ]
		);
	}

	/**
	 * Get a registered template.
	 *
	 * @param string $template_id Template ID.
	 * @return Template|null
	 */
	public function get( string $template_id ): ?Template {

		$template_id = sanitize_key(
			$template_id
		);

		return $this->templates[ $template_id ] ?? null;
	}

	/**
	 * Get all registered templates.
	 *
	 * @return array<string, Template>
	 */
	public function all(): array {

		return $this->templates;
	}

	/**
	 * Get the number of registered templates.
	 *
	 * @return int
	 */
	public function count(): int {

		return count(
			$this->templates
		);
	}
}
