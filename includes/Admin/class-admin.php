<?php
/**
 * Admin bootstrap.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin;

use RaysLead\Core\Constants;
use RaysLead\Admin\Pages\Dashboard;
use RaysLead\Admin\Pages\Campaigns;
use RaysLead\Admin\Pages\TemplateLibrary;
use RaysLead\Admin\Pages\CampaignEditor;
use RaysLead\Admin\Pages\Analytics;
use RaysLead\Admin\Pages\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Admin bootstrap class.
 */
class Admin {

	/**
	 * Dashboard page.
	 *
	 * @var Dashboard
	 */
	private $dashboard;

	/**
	 * Campaigns page.
	 *
	 * @var Campaigns
	 */
	private $campaigns;

	/**
	 * Campaign editor page.
	 *
	 * @var CampaignEditor
	 */
	private $campaign_editor;

	/**
	 * Template Library page instance.
	 *
	 * @var TemplateLibrary
	 */
	private $template_library;

	/**
	 * Analytics page.
	 *
	 * @var Analytics
	 */
	private $analytics;

	/**
	 * Settings page.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Constructor.
	 *
	 * @param Dashboard       $dashboard        Dashboard page.
	 * @param Campaigns       $campaigns        Campaigns page.
	 * @param TemplateLibrary $template_library Template Library page.
	 * @param CampaignEditor  $campaign_editor  Campaign Editor page.
	 * @param Analytics       $analytics        Analytics page.
	 * @param Settings        $settings         Settings page.
	 */
	public function __construct(
		Dashboard $dashboard,
		Campaigns $campaigns,
		TemplateLibrary $template_library,
		CampaignEditor $campaign_editor,
		Analytics $analytics,
		Settings $settings
	) {
		$this->dashboard        = $dashboard;
		$this->campaigns        = $campaigns;
		$this->template_library = $template_library;
		$this->campaign_editor  = $campaign_editor;
		$this->analytics        = $analytics;
		$this->settings         = $settings;
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register(): void {

		add_action(
			'admin_menu',
			array( $this, 'register_menu' )
		);

		add_filter(
			'admin_body_class',
			array( $this, 'admin_body_class' )
		);
	}

	/**
	 * Add the plugin body class for the branded admin shell.
	 *
	 * @param string $classes Existing admin body classes.
	 * @return string
	 */
	public function admin_body_class( string $classes ): string {

		$page = isset( $_GET['page'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'page' )
			: '';

		if ( 0 === strpos( $page, 'rayslead' ) ) {
			$classes .= ' rayslead-admin';
		}

		return $classes;
	}

	/**
	 * Register admin menu.
	 *
	 * @return void
	 */
	public function register_menu(): void {

		$capability = Constants::CAPABILITY_MANAGE;

		add_menu_page(
			__( 'Ray\'s Lead Capture', 'rays-lead-capture' ),
			__( 'Ray\'s Lead Capture', 'rays-lead-capture' ),
			$capability,
			'rayslead-dashboard',
			array( $this->dashboard, 'render' ),
			'dashicons-groups',
			58
		);

		add_submenu_page(
			'rayslead-dashboard',
			__( 'Dashboard', 'rays-lead-capture' ),
			__( 'Dashboard', 'rays-lead-capture' ),
			$capability,
			'rayslead-dashboard',
			array( $this->dashboard, 'render' )
		);

		add_submenu_page(
			'rayslead-dashboard',
			__( 'Campaigns', 'rays-lead-capture' ),
			__( 'Campaigns', 'rays-lead-capture' ),
			$capability,
			'rayslead-campaigns',
			array( $this->campaigns, 'render' )
		);

		/*
		 * Register the Campaign Editor below the plugin parent so WordPress can
		 * resolve a proper admin-page title and capability context.
		 *
		 * The submenu entry is removed immediately afterwards because campaigns
		 * open the editor through direct links containing campaign_id or
		 * template_id request parameters.
		 */
		add_submenu_page(
			'rayslead-dashboard',
			__( 'Campaign Editor', 'rays-lead-capture' ),
			__( 'Campaign Editor', 'rays-lead-capture' ),
			$capability,
			'rayslead-campaign-editor',
			array( $this->campaign_editor, 'render' )
		);

		add_submenu_page(
			'rayslead-dashboard',
			__( 'Add New Campaign', 'rays-lead-capture' ),
			__( 'Add New Campaign', 'rays-lead-capture' ),
			$capability,
			'rayslead-template-library',
			array( $this->template_library, 'render' )
		);

		add_submenu_page(
			'rayslead-dashboard',
			__( 'Template Library', 'rays-lead-capture' ),
			__( 'Template Library', 'rays-lead-capture' ),
			$capability,
			'rayslead-template-library',
			array( $this->template_library, 'render' )
		);

		add_submenu_page(
			'rayslead-dashboard',
			__( 'Analytics', 'rays-lead-capture' ),
			__( 'Analytics', 'rays-lead-capture' ),
			$capability,
			'rayslead-analytics',
			array( $this->analytics, 'render' )
		);
		add_submenu_page(
			'rayslead-dashboard',
			__( 'Settings', 'rays-lead-capture' ),
			__( 'Settings', 'rays-lead-capture' ),
			$capability,
			'rayslead-settings',
			array( $this->settings, 'render' )
		);
	}
}
