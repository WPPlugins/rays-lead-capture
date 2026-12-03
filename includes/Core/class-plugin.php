<?php
/**
 * Plugin bootstrap.
 *
 * @package RaysLead
 */

namespace RaysLead\Core;

use RaysLead\Admin\Assets;
use RaysLead\Admin\Admin;
use RaysLead\Admin\Pages\Analytics;
use RaysLead\Admin\Pages\CampaignEditor;
use RaysLead\Admin\Pages\Campaigns;
use RaysLead\Admin\Pages\Dashboard;
use RaysLead\Admin\Pages\Settings;
use RaysLead\Admin\Pages\TemplateLibrary;
use RaysLead\Admin\TemplateLibrary\TemplatePreview;
use RaysLead\Campaigns\CampaignController;
use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Campaigns\CampaignValidator;
use RaysLead\Frontend\Renderer;
use RaysLead\Frontend\Shortcode;
use RaysLead\Analytics\EventRepository;
use RaysLead\Analytics\Tracker;
use RaysLead\Frontend\Assets as FrontendAssets;
use RaysLead\Admin\AdminNotices;
use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin bootstrap class.
 */
final class Plugin {

	/**
	 * Plugin instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get plugin instance.
	 *
	 * @return Plugin
	 */
	public static function instance(): Plugin {

		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {}

	/**
	 * Bootstrap plugin.
	 *
	 * @return void
	 */
	public function boot(): void {

		$this->register_templates();

		$this->register_admin();

		$this->register_campaigns();

		$this->register_frontend();

		$this->register_analytics();

		\RaysLead\Core\Privacy::register();

		\RaysLead\Core\PrivacyRequests::register();

		FrontendAssets::init();
	}

	/**
	 * Register admin services.
	 *
	 * @return void
	 */
	private function register_admin(): void {

		Assets::init();

		TemplatePreview::register();

		$campaign_repository = new CampaignRepository();

		$dashboard_page = new Dashboard();

		$campaigns_page = new Campaigns(
			$campaign_repository
		);

		$template_library_page = new TemplateLibrary();

		$campaign_editor_page = new CampaignEditor(
			$campaign_repository
		);

		$analytics_page = new Analytics();

		$settings_page = new Settings();

		$admin = new Admin(
			$dashboard_page,
			$campaigns_page,
			$template_library_page,
			$campaign_editor_page,
			$analytics_page,
			$settings_page
		);

		$admin->register();

		AdminNotices::init();
	}

	/**
	 * Register campaign services.
	 *
	 * @return void
	 */
	private function register_campaigns(): void {

		$repository = new CampaignRepository();

		$validator = new CampaignValidator();

		$controller = new CampaignController(
			$repository,
			$validator
		);

		$controller->register();
	}

	/**
	 * Register frontend services.
	 *
	 * Registers frontend rendering and
	 * shortcode functionality.
	 *
	 * @return void
	 */
	private function register_frontend(): void {

		$repository = new CampaignRepository();

		$event_repository = new EventRepository();

		$tracker = new Tracker(
			$event_repository
		);

		$renderer = new Renderer(
			$repository,
			$tracker
		);

		$shortcode = new Shortcode(
			$renderer
		);

		$shortcode->register();
	}

	/**
	 * Register analytics services.
	 *
	 * Registers campaign analytics tracking.
	 *
	 * @return void
	 */
	private function register_analytics(): void {

		// Recheck consent even on requests that produce no analytics events.
		add_action( 'wp_loaded', array( Tracker::class, 'enforce_analytics_consent' ), 20 );

		\RaysLead\Analytics\EventRetention::register();

		$repository = new EventRepository();

		$campaign_repository = new CampaignRepository();

		$tracker = new Tracker(
			$repository,
			$campaign_repository
		);

		/*
		 * Track campaign conversions.
		 *
		 * Example:
		 *
		 * https://site.com/?rayslead_conversion=5&rayslead_event=submission&rayslead_token=...
		 */
		add_action(
			'template_redirect',
			array(
				$tracker,
				'maybe_track_conversion',
			)
		);
	}

	/**
	 * Register template services.
	 *
	 * @return void
	 */
	private function register_templates(): void {

		add_action(
			'init',
			array(
				TemplateManager::class,
				'init',
			)
		);
	}
}
