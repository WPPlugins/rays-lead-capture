<?php
/**
 * Frontend assets.
 *
 * @package RaysLead
 */

namespace RaysLead\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Frontend assets loader.
 */
class Assets {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init(): void {

		add_action(
			'wp_enqueue_scripts',
			array(
				self::class,
				'enqueue',
			)
		);
	}

	/**
	 * Register frontend assets.
	 *
	 * Assets are registered globally
	 * and enqueued only when needed.
	 *
	 * @return void
	 */
	public static function enqueue(): void {

		wp_register_style(
			'rayslead-template-layouts',
			RAYSLEAD_PLUGIN_URL . 'assets/templates/layouts.css',
			array(),
			RAYSLEAD_VERSION
		);

		wp_register_style(
			'rayslead-popup',
			RAYSLEAD_PLUGIN_URL . 'assets/frontend/css/popup.css',
			array(),
			RAYSLEAD_VERSION
		);

		wp_register_script(
			'rayslead-tracking',
			RAYSLEAD_PLUGIN_URL . 'assets/frontend/js/tracking.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);

		wp_localize_script(
			'rayslead-tracking',
			'raysleadTracking',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'rayslead_track_view' ),
			)
		);

		wp_register_script(
			'rayslead-popup',
			RAYSLEAD_PLUGIN_URL . 'assets/frontend/js/popup.js',
			array( 'rayslead-tracking' ),
			RAYSLEAD_VERSION,
			true
		);
	}
}
