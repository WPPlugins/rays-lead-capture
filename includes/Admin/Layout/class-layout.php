<?php
/**
 * Shared admin layout helper.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Layout;

defined( 'ABSPATH' ) || exit;

/**
 * Shared admin layout renderer.
 */
class Layout {

	/**
	 * Render admin header.
	 *
	 * @return void
	 */
	public static function header(): void {

		$file = RAYSLEAD_PLUGIN_PATH .
			'includes/Admin/Layout/header.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	}

	/**
	 * Render admin footer.
	 *
	 * @return void
	 */
	public static function footer(): void {

		$file = RAYSLEAD_PLUGIN_PATH .
			'includes/Admin/Layout/footer.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	}

	/**
	 * Open admin content wrapper.
	 *
	 * @return void
	 */
	public static function content_start(): void {

		?>
		<div class="rayslead-admin-content">
		<?php
	}

	/**
	 * Close admin content wrapper.
	 *
	 * @return void
	 */
	public static function content_end(): void {

		?>
		</div>
		<?php
	}

	/**
	 * Render complete page wrapper start.
	 *
	 * @return void
	 */
	public static function page_start(): void {

		self::header();

		self::content_start();
	}

	/**
	 * Render complete page wrapper end.
	 *
	 * @return void
	 */
	public static function page_end(): void {

		self::content_end();

		self::footer();
	}
}
