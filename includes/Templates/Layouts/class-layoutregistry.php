<?php
/**
 * Template layout registry.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Layouts;

defined( 'ABSPATH' ) || exit;

/**
 * Stores registered RAYSLEAD template layouts.
 */
final class LayoutRegistry {

	/**
	 * Registered layouts.
	 *
	 * @var array<string, LayoutInterface>
	 */
	private array $layouts = array();

	/**
	 * Register a layout.
	 *
	 * @param LayoutInterface $layout Layout instance.
	 * @return bool
	 */
	public function register( LayoutInterface $layout ): bool {

		$layout_id = sanitize_key(
			$layout->get_id()
		);

		if ( '' === $layout_id ) {
			return false;
		}

		if ( $this->has( $layout_id ) ) {
			return false;
		}

		$this->layouts[ $layout_id ] = $layout;

		return true;
	}

	/**
	 * Determine whether a layout exists.
	 *
	 * @param string $layout_id Layout ID.
	 * @return bool
	 */
	public function has( string $layout_id ): bool {

		$layout_id = sanitize_key(
			$layout_id
		);

		return isset(
			$this->layouts[ $layout_id ]
		);
	}

	/**
	 * Get a layout.
	 *
	 * @param string $layout_id Layout ID.
	 * @return LayoutInterface|null
	 */
	public function get( string $layout_id ): ?LayoutInterface {

		$layout_id = sanitize_key(
			$layout_id
		);

		return $this->layouts[ $layout_id ] ?? null;
	}

	/**
	 * Get all registered layouts.
	 *
	 * @return array<string, LayoutInterface>
	 */
	public function all(): array {

		return $this->layouts;
	}

	/**
	 * Get the number of registered layouts.
	 *
	 * @return int
	 */
	public function count(): int {

		return count(
			$this->layouts
		);
	}
}
