<?php
/**
 * Admin assets.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin;

use RaysLead\Admin\CampaignEditor\CampaignEditorStyleAssets;

defined( 'ABSPATH' ) || exit;

/**
 * Loads admin CSS and JavaScript.
 */
class Assets {
	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action(
			'admin_enqueue_scripts',
			array(
				self::class,
				'enqueue',
			)
		);
		add_filter(
			'admin_body_class',
			array(
				self::class,
				'admin_body_class',
			)
		);
	}

	/**
	 * Add Ray's Lead Capture admin body classes.
	 *
	 * @param string $classes Existing admin body classes.
	 * @return string
	 */
	public static function admin_body_class( $classes ): string {
		$page = isset( $_GET['page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'page' )
			: '';
		if ( 'rayslead-campaign-editor' === $page ) {
			$classes .= ' rayslead-campaign-builder-page';
		}
		return $classes;
	}

	/**
	 * Conditionally enqueue admin assets.
	 * Global assets are loaded on all Ray's Lead Capture admin pages.
	 * Page-specific assets are delegated to their respective loaders.
	 *
	 * @param string $hook Current admin page hook suffix.
	 * @return void
	 */
	public static function enqueue( $hook ): void {
		$hook             = (string) $hook;
		$is_rayslead_page = false !== strpos(
			$hook,
			'rayslead'
		);
		if ( ! $is_rayslead_page ) {
			return;
		}
		self::enqueue_global_assets();
		self::enqueue_dashboard_assets( $hook );
		self::enqueue_campaign_page_assets();
		self::enqueue_template_library_assets();
		self::enqueue_about_us_assets();
		self::enqueue_settings_assets( $hook );
		self::enqueue_campaign_editor_assets();
	}

	/**
	 * Enqueue the Settings page stylesheet.
	 *
	 * @param string $hook Current admin page hook suffix.
	 *
	 * @return void
	 */
	private static function enqueue_settings_assets( string $hook ): void {
		if ( false === strpos( $hook, 'rayslead-settings' ) ) {
			return;
		}
		wp_enqueue_style(
			'rayslead-settings',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/settings.css',
			array( 'rayslead-admin-ui' ),
			RAYSLEAD_VERSION
		);
	}

	/**
	 * Assets loaded on all plugin pages.
	 *
	 * @return void
	 */
	private static function enqueue_global_assets(): void {
		wp_enqueue_style(
			'rayslead-design-tokens',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/design-tokens.css',
			array(),
			RAYSLEAD_VERSION
		);
		wp_enqueue_style(
			'rayslead-admin-ui',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/admin-ui.css',
			array(
				'rayslead-design-tokens',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_style(
			'rayslead-preview-lightbox',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/preview-lightbox.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_style(
			'rayslead-admin-header',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/header.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_style(
			'rayslead-admin-footer',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/footer.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_style(
			'rayslead-tooltips',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/tooltips.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_script(
			'rayslead-admin-header',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/header.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);
		wp_enqueue_script(
			'rayslead-copy-shortcode',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/copy-shortcode.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);
		wp_localize_script(
			'rayslead-copy-shortcode',
			'raysleadCopyMessages',
			array(
				'copied' => __( 'Copied', 'rays-lead-capture' ),
				'failed' => __( 'Could not copy. Select and copy the value manually.', 'rays-lead-capture' ),
			)
		);
	}

	/**
	 * Dashboard assets.
	 *
	 * @param string $hook Current admin page hook suffix.
	 * @return void
	 */
	private static function enqueue_dashboard_assets(
		string $hook
	): void {
		// Load Dashboard CSS only on the Dashboard, Analytics, and About Us screens.
		if (
			false === strpos( $hook, 'rayslead-dashboard' )
			&& false === strpos( $hook, 'rayslead-analytics' )
			&& false === strpos( $hook, 'rayslead-about-us' )
		) {
			return;
		}

		wp_enqueue_style(
			'rayslead-dashboard',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/dashboard.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
	}

	/**
	 * Campaigns list page assets.
	 *
	 * @return void
	 */
	private static function enqueue_campaign_page_assets(): void {
		$page = isset( $_GET['page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'page' )
			: '';
		if ( 'rayslead-campaigns' !== $page ) {
			return;
		}
		wp_enqueue_style(
			'rayslead-campaigns-page',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/campaigns-page.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
	}

	/**
	 * Template Library assets.
	 * Loads Template Library presentation styles only on the Template Library
	 * admin page.
	 *
	 * @return void
	 */
	private static function enqueue_template_library_assets(): void {
		/*
		 * The page query argument is used only for read-only admin page
		 * identification and does not perform any state-changing action.
		 */
		$page = isset( $_GET['page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'page' )
			: '';
		if ( 'rayslead-template-library' !== $page ) {
			return;
		}
		wp_enqueue_style(
			'rayslead-template-library',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/template-library.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_script(
			'rayslead-template-library',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/template-library.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);
	}

	/**
	 * About Us page assets.
	 *
	 * @return void
	 */
	private static function enqueue_about_us_assets(): void {
		$page = isset( $_GET['page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'page' )
			: '';
		if ( ! in_array( $page, array( 'rayslead-about-us', 'rayslead-dashboard' ), true ) ) {
			return;
		}
		wp_enqueue_style(
			'rayslead-about-us',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/about-us.css',
			array(
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);
		if ( 'rayslead-dashboard' === $page ) {
			wp_enqueue_script(
				'rayslead-dashboard-tabs',
				RAYSLEAD_PLUGIN_URL . 'assets/admin/dashboard-tabs.js',
				array(),
				RAYSLEAD_VERSION,
				true
			);
		}
	}

	/**
	 * Campaign Editor assets.
	 * Loads Campaign Editor, Campaign Builder, media, preview, and dynamic
	 * template-style assets only when the Campaign Editor admin page is displayed.
	 *
	 * @return void
	 */
	private static function enqueue_campaign_editor_assets(): void {
		/*
		 * Determine whether the current admin request belongs to the
		 * Campaign Editor.
		 *
		 * The page query argument is used only for read-only page identification
		 * and does not perform any state-changing action.
		 */
		$page = isset( $_GET['page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'page' )
			: '';
		if ( 'rayslead-campaign-editor' !== $page ) {
			return;
		}

		/*
		 * Load the existing Campaign Editor styles first.
		 *
		 * These contain the shared field, card, media, and editor styles used by
		 * the individual Campaign Editor components.
		 */
		wp_enqueue_style(
			'rayslead-campaign-editor',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/campaign-editor.css',
			array(
				'rayslead-design-tokens',
				'rayslead-admin-ui',
			),
			RAYSLEAD_VERSION
		);

		/*
		 * Load the fullscreen Campaign Builder layout after the base Campaign
		 * Editor stylesheet.
		 *
		 * Declaring the Campaign Editor stylesheet as a dependency guarantees
		 * that builder-specific layout overrides are loaded afterward.
		 */
		wp_enqueue_style(
			'rayslead-template-layouts',
			RAYSLEAD_PLUGIN_URL . 'assets/templates/layouts.css',
			array(
				'rayslead-campaign-editor',
			),
			RAYSLEAD_VERSION
		);
		wp_enqueue_style(
			'rayslead-campaign-builder',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/campaign-builder.css',
			array(
				'rayslead-campaign-editor',
			),
			RAYSLEAD_VERSION
		);

		/*
		 * Load Campaign Builder step navigation.
		 *
		 * This vanilla JavaScript module handles slide navigation, URL hashes,
		 * Back/Next actions, validation, and preview-device selection.
		 */
		wp_enqueue_script(
			'rayslead-campaign-builder',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-builder.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);

		/*
		 * Load Campaign Editor settings behavior.
		 *
		 * Popup-only options are hidden automatically when an Inline campaign is
		 * selected. Existing popup preferences remain intact if the campaign is
		 * switched back to Popup later.
		 */
		wp_localize_script(
			'rayslead-campaign-builder',
			'raysleadBuilderI18n',
			array(
				'review' => __( 'Review', 'rays-lead-capture' ),
				'next'   => __( 'Next', 'rays-lead-capture' ),
			)
		);

		wp_enqueue_script(
			'rayslead-campaign-setting-help',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-setting-help.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);
		wp_localize_script(
			'rayslead-campaign-setting-help',
			'raysleadSettingHelpI18n',
			array(
				'showFieldHelp' => __( 'Show field help', 'rays-lead-capture' ),
			)
		);

		wp_enqueue_script(
			'rayslead-campaign-settings',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-settings.js',
			array(
				'rayslead-campaign-builder',
			),
			RAYSLEAD_VERSION,
			true
		);

		/*
		 * Load the native WordPress Media Library.
		 *
		 * The Template Media step uses wp.media() for selecting and replacing
		 * campaign-level template images.
		 */
		wp_enqueue_media();

		/*
		 * Load the Template Media integration.
		 *
		 * This module connects the Campaign Editor media controls to the native
		 * WordPress Media Library.
		 */
		wp_enqueue_script(
			'rayslead-campaign-editor-media',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-editor-media.js',
			array(),
			RAYSLEAD_VERSION,
			true
		);

		/*
		 * Load live Campaign Builder preview synchronization.
		 *
		 * This keeps template content, media, and selected style metadata
		 * synchronized with the server-rendered campaign preview while editing.
		 */
		wp_enqueue_script(
			'rayslead-campaign-preview',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-preview.js',
			array(
				'rayslead-campaign-builder',
				'rayslead-campaign-editor-media',
			),
			RAYSLEAD_VERSION,
			true
		);

		/*
		 * Load Campaign Builder template style switching.
		 *
		 * This module responds to style-selection events from campaign-preview.js
		 * and dynamically swaps the stylesheet used by the campaign preview.
		 */
		wp_enqueue_script(
			'rayslead-campaign-style-loader',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/js/campaign-style-loader.js',
			array(
				'rayslead-campaign-preview',
			),
			RAYSLEAD_VERSION,
			true
		);

		/*
		 * Build the browser-side style manifest from registered styles whose
		 * physical CSS files currently exist.
		 *
		 * Missing style files are intentionally omitted so the browser never
		 * requests unavailable stylesheets.
		 */
		$style_assets = CampaignEditorStyleAssets::get_available_styles();

		/*
		 * Expose the available style manifest before the style loader executes.
		 *
		 * wp_json_encode() safely serializes server-generated style metadata for
		 * consumption by the vanilla JavaScript style loader.
		 */
		wp_add_inline_script(
			'rayslead-campaign-style-loader',
			'window.raysleadCampaignStyleAssets = ' .
			wp_json_encode( $style_assets ) .
			';',
			'before'
		);
	}
}
