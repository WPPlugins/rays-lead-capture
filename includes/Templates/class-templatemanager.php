<?php
/**
 * Template manager.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates;

use RaysLead\Templates\Layouts\CardPanel;
use RaysLead\Templates\Layouts\CampaignCompositionLayout;
use RaysLead\Templates\Layouts\ChecklistList;
use RaysLead\Templates\Layouts\CouponOffer;
use RaysLead\Templates\Layouts\CouponTearOff;
use RaysLead\Templates\Layouts\FormLeadCapture;
use RaysLead\Templates\Layouts\GraphicTemplate;
use RaysLead\Templates\Layouts\PosterHero;
use RaysLead\Templates\Layouts\ProductListing;
use RaysLead\Templates\Layouts\SplitMediaContent;
use RaysLead\Templates\Layouts\LayoutRegistry;
use RaysLead\Templates\Rendering\ComponentRenderer;
use RaysLead\Templates\Rendering\TemplateRenderer;
use RaysLead\Templates\Styles\CoreStyles;
use RaysLead\Templates\Styles\StyleRegistry;

defined( 'ABSPATH' ) || exit;

/**
 * Initializes and exposes the RAYSLEAD template system.
 */
final class TemplateManager {

	/**
	 * Template registry.
	 *
	 * Contains only definitions loaded during the current request.
	 *
	 * @var TemplateRegistry|null
	 */
	private static ?TemplateRegistry $registry = null;

	/**
	 * Lightweight catalogue index.
	 *
	 * @var TemplateCatalogIndex|null
	 */
	private static ?TemplateCatalogIndex $catalog = null;

	/**
	 * Lazy definition loader.
	 *
	 * @var TemplateDefinitionLoader|null
	 */
	private static ?TemplateDefinitionLoader $definition_loader = null;

	/**
	 * Template style registry.
	 *
	 * @var StyleRegistry|null
	 */
	private static ?StyleRegistry $style_registry = null;

	/**
	 * Template query service for already-loaded templates.
	 *
	 * @var TemplateQuery|null
	 */
	private static ?TemplateQuery $query = null;

	/**
	 * Layout registry.
	 *
	 * @var LayoutRegistry|null
	 */
	private static ?LayoutRegistry $layout_registry = null;

	/**
	 * Template renderer.
	 *
	 * @var TemplateRenderer|null
	 */
	private static ?TemplateRenderer $renderer = null;

	/**
	 * Initialize the template system.
	 *
	 * Full template definitions are intentionally not registered here.
	 *
	 * @return void
	 */
	public static function init(): void {

		if ( null !== self::$registry ) {
			return;
		}

		self::$registry = new TemplateRegistry();

		self::$catalog = new TemplateCatalogIndex();

		self::$definition_loader = new TemplateDefinitionLoader(
			self::$catalog
		);

		self::$layout_registry = new LayoutRegistry();

		self::register_core_layouts();

		self::$style_registry = new StyleRegistry();

		self::register_core_styles();

		self::$query = new TemplateQuery(
			self::registry()
		);

		self::$renderer = new TemplateRenderer(
			self::layouts(),
			new ComponentRenderer()
		);

		/**
		 * Fires after the RAYSLEAD template subsystem has initialized.
		 *
		 * @param TemplateRegistry $registry Template registry.
		 */
		do_action(
			'rayslead_templates_registered',
			self::registry()
		);
	}

	/**
	 * Get the in-request template registry.
	 *
	 * @return TemplateRegistry
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function registry(): TemplateRegistry {

		self::ensure_initialized();

		if ( null === self::$registry ) {
			throw new \LogicException( 'Template system failed to initialize registry.' );
		}

		return self::$registry;
	}

	/**
	 * Get the lightweight catalogue index.
	 *
	 * @return TemplateCatalogIndex
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function catalog(): TemplateCatalogIndex {

		self::ensure_initialized();

		if ( null === self::$catalog ) {
			throw new \LogicException( 'Template system failed to initialize catalog.' );
		}

		return self::$catalog;
	}

	/**
	 * Get the query service for templates already loaded this request.
	 *
	 * @return TemplateQuery
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function query(): TemplateQuery {

		self::ensure_initialized();

		if ( null === self::$query ) {
			throw new \LogicException( 'Template system failed to initialize query.' );
		}

		return self::$query;
	}

	/**
	 * Get the visual style registry.
	 *
	 * @return StyleRegistry
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function styles(): StyleRegistry {

		self::ensure_initialized();

		if ( null === self::$style_registry ) {
			throw new \LogicException( 'Template system failed to initialize style registry.' );
		}

		return self::$style_registry;
	}

	/**
	 * Get the layout registry.
	 *
	 * @return LayoutRegistry
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function layouts(): LayoutRegistry {

		self::ensure_initialized();

		if ( null === self::$layout_registry ) {
			throw new \LogicException( 'Template system failed to initialize layout registry.' );
		}

		return self::$layout_registry;
	}

	/**
	 * Get the template renderer.
	 *
	 * @return TemplateRenderer
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function renderer(): TemplateRenderer {

		self::ensure_initialized();

		if ( null === self::$renderer ) {
			throw new \LogicException( 'Template system failed to initialize renderer.' );
		}

		return self::$renderer;
	}

	/**
	 * Get a template by ID.
	 *
	 * The full definition batch is loaded only when the requested template has
	 * not already been loaded during the current request.
	 *
	 * @param string $template_id Template ID.
	 * @return Template|null
	 * @throws \LogicException If the template registry cannot initialize.
	 */
	public static function get(
		string $template_id
	): ?Template {

		self::ensure_initialized();

		$template_id = sanitize_key(
			$template_id
		);

		if ( '' === $template_id ) {
			return null;
		}

		$template = self::registry()->get(
			$template_id
		);

		if ( null !== $template ) {
			return $template;
		}

		if ( null === self::$definition_loader ) {
			throw new \LogicException( 'Template definition loader failed to initialize.' );
		}

		$definition = self::$definition_loader->load(
			$template_id
		);

		if ( null === $definition ) {
			return null;
		}

		$template = new Template(
			$definition
		);

		self::registry()->register(
			$template
		);

		return $template;
	}

	/**
	 * Register reusable template layouts.
	 *
	 * @return void
	 */
	private static function register_core_layouts(): void {

		$layouts = array(
			new CampaignCompositionLayout(
				'classic-stack',
				__( 'Classic Stack', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'centered-stack',
				__( 'Centered Stack', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'split-left',
				__( 'Split Left', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'split-right',
				__( 'Split Right', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'features-left',
				__( 'Features Left', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'features-right',
				__( 'Features Right', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'feature-showcase',
				__( 'Feature Showcase', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'offer-hero',
				__( 'Offer Hero', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'header-lower-split',
				__( 'Header + Lower Split', 'rays-lead-capture' )
			),
			new CampaignCompositionLayout(
				'form-split',
				__( 'Form Split', 'rays-lead-capture' )
			),

			/*
			 * Legacy layout renderers remain registered so existing campaigns
			 * and historical template definitions continue to render safely.
			 */
			new CouponTearOff(),
			new CardPanel(),
			new PosterHero(),
			new SplitMediaContent(),
			new FormLeadCapture(),
			new GraphicTemplate(),
			new CouponOffer(),
			new ChecklistList(),
			new ProductListing(),
		);

		foreach ( $layouts as $layout ) {
			self::layouts()->register( $layout );
		}
	}

	/**
	 * Register bundled visual styles.
	 *
	 * @return void
	 */
	private static function register_core_styles(): void {
		/*
		 * CoreStyles returns an associative array keyed by style ID.
		 * StyleRegistry::register() requires the ID and definition separately.
		 */
		foreach ( CoreStyles::get() as $style_id => $definition ) {

			if (
				! is_string( $style_id )
				|| ! is_array( $definition )
			) {
				continue;
			}

			self::styles()->register(
				$style_id,
				$definition
			);
		}
	}

	/**
	 * Ensure initialization before access.
	 *
	 * @return void
	 */
	private static function ensure_initialized(): void {

		if ( null === self::$registry ) {
			self::init();
		}
	}
}
