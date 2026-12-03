<?php
/**
 * Plugin Name: Ray's Lead Capture
 * Plugin URI: https://rayseocompany.com/rays-lead-capture.html
 * Description: Create customizable popup and inline campaigns to engage visitors, capture leads, and track conversions.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Ray SEO Company
 * Author URI: https://rayseocompany.com/
 * Text Domain: rays-lead-capture
 * Domain Path: /languages
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Ray's Lead Capture is a free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin version.
 */
define( 'RAYSLEAD_VERSION', '1.0.0' );

/**
 * Plugin file.
 */
define( 'RAYSLEAD_PLUGIN_FILE', __FILE__ );

/**
 * Plugin path.
 */
define( 'RAYSLEAD_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Plugin URL.
 */
define( 'RAYSLEAD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'RAYSLEAD_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * WordPress Coding Standards-compatible class autoloader.
 *
 * Maps RaysLead\Core\Plugin to includes/Core/class-plugin.php.
 * Interfaces without a concrete class use the lowercase basename.
 *
 * @param string $fqcn Fully qualified class or interface name.
 */
spl_autoload_register(
	static function ( $fqcn ) {

		$prefix = 'RaysLead\\';

		$length = strlen( $prefix );

		if ( 0 !== strncmp( $prefix, $fqcn, $length ) ) {
			return;
		}

		$relative_class = substr(
			$fqcn,
			$length
		);

		$relative_path = str_replace( '\\', '/', $relative_class );
		$directory     = dirname( $relative_path );
		$fqcn_name     = basename( $relative_path );
		$file_name     = 'class-' . strtolower( $fqcn_name ) . '.php';

		if ( 'LayoutInterface' === $fqcn_name ) {
			$file_name = strtolower( $fqcn_name ) . '.php';
		}

		$file = RAYSLEAD_PLUGIN_PATH . 'includes/';
		if ( '.' !== $directory ) {
			$file .= $directory . '/';
		}
		$file .= $file_name;

		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
);

/**
 * Activation hook.
 */
register_activation_hook(
	__FILE__,
	array(
		'\RaysLead\Core\Installer',
		'install',
	)
);

/**
 * Deactivation hook.
 *
 * Stops background analytics cleanup without deleting stored plugin data.
 */
register_deactivation_hook(
	__FILE__,
	array(
		'\\RaysLead\\Core\\Installer',
		'deactivate',
	)
);

/**
 * Run lightweight database upgrades when the plugin version changes.
 */
add_action(
	'plugins_loaded',
	static function () {
		$installed_version = get_option( 'rayslead_db_version', '' );

		if ( \RaysLead\Core\Constants::DB_VERSION !== $installed_version ) {
			\RaysLead\Core\Installer::install();
		}
	}
);

/**
 * Load frontend dependencies before plugin boot.
 *
 * This defensive loading step prevents frontend classes from being missed
 * by a stale opcode cache or host-level class-loading interaction during
 * an in-place plugin update.
 *
 * @return void
 */
add_action(
	'plugins_loaded',
	static function () {
		$frontend_files = array(
			'includes/Frontend/class-popuprenderer.php',
			'includes/Frontend/class-renderer.php',
			'includes/Frontend/class-shortcode.php',
			'includes/Frontend/class-assets.php',
		);

		foreach ( $frontend_files as $frontend_file ) {
			$file = RAYSLEAD_PLUGIN_PATH . $frontend_file;

			if ( file_exists( $file ) ) {
				require_once $file;
			}
		}
	},
	5
);

/**
 * Boot plugin.
 */
add_action(
	'plugins_loaded',
	static function () {

		\RaysLead\Core\Plugin::instance()->boot();
	}
);
