<?php
/**
 * Campaign Editor state.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Core\Constants;
use RaysLead\Templates\Template;
use RaysLead\Templates\TemplateManager;
defined( 'ABSPATH' ) || exit;
/**
 * Resolves and exposes the current Campaign Editor state.
 * This class is responsible for loading campaign data, resolving template
 * defaults, applying campaign-level template overrides, and exposing the
 * resulting values to the individual Campaign Editor sections.
 * The class does not render HTML and does not persist campaign data.
 *
 * @phpstan-import-type CampaignRecord from \RaysLead\Campaigns\CampaignRepository
 */
final class CampaignEditorState {
	/**
	 * Campaign ID.
	 *
	 * @var int
	 */
	private int $campaign_id = 0;
	/**
	 * Campaign database object.
	 *
	 * @var CampaignRecord|null
	 */
	private ?object $campaign = null;
	/**
	 * Campaign name.
	 *
	 * @var string
	 */
	private string $name = '';
	/**
	 * Form shortcode.
	 *
	 * @var string
	 */
	private string $shortcode = '';
	/**
	 * Thank-you URL.
	 *
	 * @var string
	 */
	private string $thank_you_url = '';
	/**
	 * Campaign display type.
	 *
	 * @var string
	 */
	private string $display_type = Constants::DISPLAY_INLINE;
	/**
	 * Campaign status.
	 *
	 * @var string
	 */
	private string $status = Constants::STATUS_ACTIVE;
	/**
	 * Campaign targeting mode.
	 *
	 * @var string
	 */
	private string $targeting = Constants::TARGET_SHORTCODE;
	/**
	 * Decoded campaign settings.
	 *
	 * @var array<array-key, mixed>
	 */
	private array $settings = array();
	/**
	 * Selected template ID.
	 *
	 * @var string
	 */
	private string $template_id = '';
	/**
	 * Resolved master template.
	 *
	 * @var Template|null
	 */
	private ?Template $template = null;
	/**
	 * Resolved template content.
	 *
	 * @var array<array-key, mixed>
	 */
	private array $template_content = array();
	/**
	 * Resolved template media.
	 *
	 * @var array<array-key, mixed>
	 */
	private array $template_media = array();
	/**
	 * Resolved template design.
	 *
	 * @var array<array-key, mixed>
	 */
	private array $template_design = array();
	/**
	 * Whether the selected template supports an image component.
	 *
	 * @var bool
	 */
	private bool $template_has_image = false;
	/**
	 * CTA action.
	 *
	 * @var string
	 */
	private string $cta_action = 'none';
	/**
	 * CTA destination URL.
	 *
	 * @var string
	 */
	private string $cta_url = '';
	/**
	 * CTA target window.
	 *
	 * @var string
	 */
	private string $cta_target = 'same_window';
	/**
	 * CTA selector.
	 *
	 * @var string
	 */
	private string $cta_selector = '';
	/**
	 * Popup delay in seconds.
	 *
	 * @var int
	 */
	private int $popup_delay = 5;
	/**
	 * Whether clicking the popup overlay closes the popup.
	 *
	 * @var bool
	 */
	private bool $close_on_overlay = true;
	/**
	 * Whether the popup should be shown once per visitor.
	 *
	 * @var bool
	 */
	private bool $show_once = true;
	/**
	 * Popup visitor cookie duration in days.
	 *
	 * @var int
	 */
	private int $cookie_days = 30;
	/**
	 * Build Campaign Editor state from the current request.
	 * This method reads only request parameters used to determine what should
	 * be displayed in the editor. It does not perform any state-changing
	 * action and does not save campaign data.
	 *
	 * @param CampaignRepository $repository Campaign repository.
	 * @return self
	 */
	public static function from_request(
		CampaignRepository $repository
	): self {
		$state = new self();

		/*
		 * Resolve the requested campaign first. Existing campaigns always
		 * take precedence over Template Library request parameters.
		 */
		$state->resolve_campaign(
			$repository
		);

		/*
		 * A new campaign may be opened directly from the Template Library.
		 * Template and campaign type request values are considered only when
		 * an existing campaign has not been loaded.
		 */
		$state->resolve_new_campaign_request();

		/*
		 * Resolve the selected master template and apply campaign-level
		 * content, media, and design overrides.
		 */
		$state->resolve_template();

		/*
		 * Resolve behavioral campaign settings such as popup delay and
		 * visitor-frequency options.
		 */
		$state->resolve_campaign_settings();
		return $state;
	}
	/**
	 * Resolve an existing campaign from the current request.
	 *
	 * @param CampaignRepository $repository Campaign repository.
	 * @return void
	 */
	private function resolve_campaign(
		CampaignRepository $repository
	): void {
		/*
		 * The campaign ID is used only for a read-only admin lookup.
		 */
		$this->campaign_id = isset( $_GET['campaign_id'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_integer( 'campaign_id' )
			: 0;
		if ( $this->campaign_id <= 0 ) {
			return;
		}
		$this->campaign = $repository->get(
			$this->campaign_id
		);
		if ( ! $this->campaign ) {
			return;
		}

		/*
		 * Load the core campaign properties exactly as they are currently
		 * persisted by CampaignRepository.
		 */
		$this->name          = (string) $this->campaign->name;
		$this->shortcode     = (string) $this->campaign->shortcode;
		$this->thank_you_url = (string) ( $this->campaign->thank_you_url ?? '' );
		$this->display_type  = (string) $this->campaign->display_type;
		$this->status        = (string) $this->campaign->status;

		/*
		 * Resolve the optional master template relationship.
		 */
		$this->template_id = isset( $this->campaign->template_id )
			? sanitize_key(
				(string) $this->campaign->template_id
			)
			: '';

		/*
		 * Campaign settings are stored as JSON in the existing settings
		 * column. Invalid or empty JSON safely falls back to an empty array.
		 */
		$decoded_settings = json_decode(
			(string) $this->campaign->settings,
			true
		);
		$this->settings   = is_array( $decoded_settings ) ? $decoded_settings : array();
		$this->targeting  = isset( $this->settings['targeting'] )
			? sanitize_key(
				\RaysLead\Core\InputValue::text(
					$this->settings['targeting']
				)
			)
			: Constants::TARGET_SHORTCODE;
	}
	/**
	 * Resolve Template Library parameters for a new campaign.
	 *
	 * @return void
	 */
	private function resolve_new_campaign_request(): void {
		/*
		 * Existing campaigns retain their saved template and display type.
		 * Template Library request parameters apply only when creating a
		 * new campaign.
		 */
		if ( null !== $this->campaign ) {
			return;
		}

		/*
		 * Resolve a requested master template.
		 *
		 * The template must already exist in TemplateManager before its ID
		 * is accepted into editor state.
		 */
		if ( isset( $_GET['template_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			$requested_template_id = \RaysLead\Core\InputValue::query_key( 'template_id' );
			if (
				null !== TemplateManager::get(
					$requested_template_id
				)
			) {
				$this->template_id = $requested_template_id;
			}
		}

		/*
		 * Resolve the campaign type selected before entering the editor.
		 *
		 * The Free edition currently exposes Popup and Inline campaigns.
		 */
		if ( isset( $_GET['campaign_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			$requested_campaign_type = \RaysLead\Core\InputValue::query_key( 'campaign_type' );
			if (
				in_array(
					$requested_campaign_type,
					array(
						Constants::DISPLAY_POPUP,
						Constants::DISPLAY_INLINE,
					),
					true
				)
			) {
				$this->display_type = $requested_campaign_type;
			}
		}
	}
	/**
	 * Resolve the master template and its campaign-level overrides.
	 *
	 * @return void
	 */
	private function resolve_template(): void {
		if ( '' === $this->template_id ) {
			return;
		}
		$this->template = TemplateManager::get(
			$this->template_id
		);

		/*
		 * Reject missing templates and templates that do not support the
		 * campaign's current display type.
		 */
		if (
			null === $this->template
			|| ! $this->template->supports_campaign_type(
				$this->display_type
			)
		) {
			$this->reset_template_state();
			return;
		}

		/*
		 * Campaign-specific template overrides are stored below
		 * settings['template'].
		 */
		$template_settings = isset( $this->settings['template'] )
			&& is_array( $this->settings['template'] )
			? $this->settings['template']
			: array();

		/*
		 * Resolve editable content by combining master values with saved
		 * campaign-level content overrides.
		 */
		$this->template_content = $this->resolve_template_content(
			$this->template,
			$template_settings
		);

		/*
		 * Resolve the campaign's visual style. A saved design override takes
		 * precedence over the master template's default style.
		 */
		$this->template_design = $this->resolve_template_design(
			$this->template,
			$template_settings
		);

		/*
		 * Media is relevant only when the master template declares an image
		 * component.
		 */
		$this->template_has_image = in_array(
			'image',
			$this->template->get_components(),
			true
		);
		$this->template_media     = $this->resolve_template_media(
			$this->template,
			$template_settings
		);
	}
	/**
	 * Reset all template-related state.
	 * This is used when a stored or requested template is unavailable or does
	 * not support the selected campaign type.
	 *
	 * @return void
	 */
	private function reset_template_state(): void {
		$this->template_id        = '';
		$this->template           = null;
		$this->template_content   = array();
		$this->template_media     = array();
		$this->template_design    = array();
		$this->template_has_image = false;
	}
	/**
	 * Resolve template content.
	 * Master values are copied into editor state before campaign-level
	 * overrides are applied. The master Template object is never modified.
	 *
	 * @param Template                $template          Template instance.
	 * @param array<array-key, mixed> $template_settings Saved template settings.
	 * @return array<array-key, mixed>
	 */
	private function resolve_template_content(
		Template $template,
		array $template_settings
	): array {
		$content = array();
		foreach ( $template->get_content() as $key => $definition ) {
			if ( ! is_array( $definition ) ) {
				continue;
			}
			$content[ $key ] = isset( $definition['value'] )
				? \RaysLead\Core\InputValue::text( $definition['value'] )
				: '';
		}

		/*
		 * Apply only scalar campaign-level values that correspond to an
		 * existing master-template content key.
		 */
		$overrides = isset( $template_settings['content'] )
			&& is_array( $template_settings['content'] )
			? $template_settings['content']
			: array();
		foreach ( $overrides as $key => $value ) {
			if (
				! array_key_exists(
					$key,
					$content
				)
				|| ! is_scalar( $value )
			) {
				continue;
			}
			$content[ $key ] = (string) $value;
		}
		return $content;
	}
	/**
	 * Resolve template design.
	 * The master template provides the initial visual style. Valid campaign
	 * overrides may replace the style and template width without modifying the
	 * master template.
	 *
	 * @param Template                $template          Template instance.
	 * @param array<array-key, mixed> $template_settings Saved template settings.
	 * @return array<array-key, mixed>
	 */
	private function resolve_template_design(
		Template $template,
		array $template_settings
	): array {
		$default_width = 680;
		$minimum_width = 320;
		$maximum_width = 1200;
		$defaults      = $template->get_defaults();
		$style_id      = isset( $defaults['style'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $defaults['style'] ) )
			: '';
		$layout_id     = sanitize_key(
			$template->get_layout()
		);

		/*
		 * Historical templates used renderer-specific layout families.
		 * Map those defaults into the new reusable composition system when a
		 * campaign has not explicitly chosen a layout yet.
		 */
		$legacy_layout_map = array(
			'card-panel'          => 'classic-stack',
			'poster-hero'         => 'offer-hero',
			'split-media-content' => 'split-left',
			'form-lead-capture'   => 'form-split',
			'coupon-offer'        => 'offer-hero',
			'coupon-tear-off'     => 'offer-hero',
			'checklist-list'      => 'features-left',
			'product-listing'     => 'header-lower-split',
		);
		if ( isset( $legacy_layout_map[ $layout_id ] ) ) {
			$layout_id = $legacy_layout_map[ $layout_id ];
		}
		if ( ! TemplateManager::layouts()->has( $layout_id ) ) {
			$layout_id = 'classic-stack';
		}
		$layout          = TemplateManager::layouts()->get(
			$layout_id
		);
		$design_defaults = isset( $defaults['design'] )
			&& is_array( $defaults['design'] )
			? $defaults['design']
			: array();
		$template_width  = isset( $design_defaults['width'] )
			? absint( \RaysLead\Core\InputValue::integer( $design_defaults['width'] ) )
			: (
				isset( $defaults['width'] )
					? absint( \RaysLead\Core\InputValue::integer( $defaults['width'] ) )
					: $default_width
			);
		$template_width  = max(
			$minimum_width,
			min( $maximum_width, $template_width )
		);
		$media_position  = isset( $design_defaults['media_position'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design_defaults['media_position'] ) )
			: (
				null !== $layout
					? $layout->get_default_media_position()
					: 'top'
			);
		if (
			null !== $layout
			&& ! $layout->supports_media_position( $media_position )
		) {
			$media_position = $layout->get_default_media_position();
		}
		$design_overrides = isset( $template_settings['design'] )
			&& is_array( $template_settings['design'] )
			? $template_settings['design']
			: array();
		if ( isset( $design_overrides['layout'] ) ) {
			$override_layout_id = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design_overrides['layout']
				)
			);
			if ( TemplateManager::layouts()->has( $override_layout_id ) ) {
				$layout_id = $override_layout_id;
				$layout    = TemplateManager::layouts()->get(
					$layout_id
				);
				if (
					null !== $layout
					&& ! $layout->supports_media_position(
						$media_position
					)
				) {
					$media_position = $layout->get_default_media_position();
				}
			}
		}
		if ( isset( $design_overrides['style'] ) ) {
			$override_style_id = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design_overrides['style']
				)
			);
			if (
				'' !== $override_style_id
				&& CampaignEditorStyleAssets::has_stylesheet( $override_style_id )
			) {
				$style_id = $override_style_id;
			}
		}
		if ( isset( $design_overrides['width'] ) ) {
			$override_width = absint(
				\RaysLead\Core\InputValue::integer(
					$design_overrides['width']
				)
			);
			$template_width = max(
				$minimum_width,
				min( $maximum_width, $override_width )
			);
		}
		if (
			isset( $design_overrides['media_position'] )
			&& null !== $layout
		) {
			$override_media_position = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design_overrides['media_position']
				)
			);
			if (
				$layout->supports_media_position(
					$override_media_position
				)
			) {
				$media_position = $override_media_position;
			}
		}
		if (
			'' !== $style_id
			&& ! CampaignEditorStyleAssets::has_stylesheet( $style_id )
		) {
			$style_id = '';
		}
		return array(
			'style'          => $style_id,
			'width'          => $template_width,
			'layout'         => $layout_id,
			'media_position' => $media_position,
		);
	}
	/**
	 * Resolve template media.
	 * Master media defaults are combined with campaign-level media overrides
	 * without changing the master template.
	 *
	 * @param Template                $template          Template instance.
	 * @param array<array-key, mixed> $template_settings Saved template settings.
	 * @return array<array-key, mixed>
	 */
	private function resolve_template_media(
		Template $template,
		array $template_settings
	): array {
		$defaults  = $template->get_defaults();
		$media     = isset( $defaults['media'] )
			&& is_array( $defaults['media'] )
			? $defaults['media']
			: array();
		$media     = wp_parse_args(
			$media,
			array(
				'image_id'                 => 0,
				'image_alt'                => '',
				'disable_theme_background' => 0,
			)
		);
		$overrides = isset( $template_settings['media'] )
			&& is_array( $template_settings['media'] )
			? $template_settings['media']
			: array();
		if ( array_key_exists( 'image_id', $overrides ) ) {
			$media['image_id'] = absint(
				\RaysLead\Core\InputValue::integer( $overrides['image_id'] )
			);
		}
		if ( array_key_exists( 'image_alt', $overrides ) ) {
			$media['image_alt'] = sanitize_text_field(
				\RaysLead\Core\InputValue::text( $overrides['image_alt'] )
			);
		}
		$media['disable_theme_background'] = ! empty( $overrides['disable_theme_background'] ) ? 1 : 0;
		return $media;
	}
	/**
	 * Resolve general campaign settings.
	 *
	 * @return void
	 */
	private function resolve_campaign_settings(): void {
		$allowed_cta_actions    = array( 'none', 'open_url', 'close_campaign', 'scroll_to_element' );
		$cta_action             = isset( $this->settings['cta_action'] ) ? sanitize_key( \RaysLead\Core\InputValue::text( $this->settings['cta_action'] ) ) : 'none';
		$this->cta_action       = in_array( $cta_action, $allowed_cta_actions, true ) ? $cta_action : 'none';
		$this->cta_url          = isset( $this->settings['cta_url'] ) ? esc_url_raw( \RaysLead\Core\InputValue::text( $this->settings['cta_url'] ) ) : '';
		$cta_target             = isset( $this->settings['cta_target'] ) ? sanitize_key( \RaysLead\Core\InputValue::text( $this->settings['cta_target'] ) ) : 'same_window';
		$this->cta_target       = in_array( $cta_target, array( 'same_window', 'new_window' ), true ) ? $cta_target : 'same_window';
		$this->cta_selector     = isset( $this->settings['cta_selector'] ) ? sanitize_text_field( \RaysLead\Core\InputValue::text( $this->settings['cta_selector'] ) ) : '';
		$this->popup_delay      = isset( $this->settings['popup_delay'] )
			? absint(
				\RaysLead\Core\InputValue::integer(
					$this->settings['popup_delay']
				)
			)
			: 5;
		$this->close_on_overlay = ! isset(
			$this->settings['close_on_overlay']
		)
			? true
			: (bool) $this->settings['close_on_overlay'];
		$this->show_once        = ! isset(
			$this->settings['show_once']
		)
			? true
			: (bool) $this->settings['show_once'];
		$this->cookie_days      = isset( $this->settings['cookie_days'] )
			? absint(
				\RaysLead\Core\InputValue::integer(
					$this->settings['cookie_days']
				)
			)
			: 30;
	}
	/**
	 * Get campaign ID.
	 *
	 * @return int
	 */
	public function get_campaign_id(): int {
		return $this->campaign_id;
	}
	/**
	 * Get campaign name.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return $this->name;
	}
	/**
	 * Get form shortcode.
	 *
	 * @return string
	 */
	public function get_shortcode(): string {
		return $this->shortcode;
	}
	/**
	 * Get thank-you URL.
	 *
	 * @return string
	 */
	public function get_thank_you_url(): string {
		return $this->thank_you_url;
	}
	/**
	 * Get display type.
	 *
	 * @return string
	 */
	public function get_display_type(): string {
		return $this->display_type;
	}
	/**
	 * Get campaign status.
	 *
	 * @return string
	 */
	public function get_status(): string {
		return $this->status;
	}
	/**
	 * Get campaign targeting mode.
	 *
	 * @return string
	 */
	public function get_targeting(): string {
		return $this->targeting;
	}
	/**
	 * Get decoded campaign settings.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_settings(): array {
		return $this->settings;
	}
	/**
	 * Get selected template ID.
	 *
	 * @return string
	 */
	public function get_template_id(): string {
		return $this->template_id;
	}
	/**
	 * Get selected master template.
	 *
	 * @return Template|null
	 */
	public function get_template(): ?Template {
		return $this->template;
	}
	/**
	 * Get resolved template content.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_template_content(): array {
		return $this->template_content;
	}
	/**
	 * Get resolved template media.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_template_media(): array {
		return $this->template_media;
	}
	/**
	 * Get resolved template design.
	 *
	 * @return array<array-key, mixed>
	 */
	public function get_template_design(): array {
		return $this->template_design;
	}
	/**
	 * Determine whether the template contains an image component.
	 *
	 * @return bool
	 */
	public function template_has_image(): bool {
		return $this->template_has_image;
	}
	/**
	 * Get CTA action.
	 *
	 * @return string
	 */
	public function get_cta_action(): string {
		return $this->cta_action;
	}
	/**
	 * Get CTA URL.
	 *
	 * @return string
	 */
	public function get_cta_url(): string {
		return $this->cta_url;
	}
	/**
	 * Get CTA target.
	 *
	 * @return string
	 */
	public function get_cta_target(): string {
		return $this->cta_target;
	}
	/**
	 * Get CTA selector.
	 *
	 * @return string
	 */
	public function get_cta_selector(): string {
		return $this->cta_selector;
	}
	/**
	 * Get popup delay.
	 *
	 * @return int
	 */
	public function get_popup_delay(): int {
		return $this->popup_delay;
	}
	/**
	 * Determine whether overlay click closes the popup.
	 *
	 * @return bool
	 */
	public function get_close_on_overlay(): bool {
		return $this->close_on_overlay;
	}
	/**
	 * Determine whether the popup should be shown once per visitor.
	 *
	 * @return bool
	 */
	public function get_show_once(): bool {
		return $this->show_once;
	}
	/**
	 * Get popup cookie duration.
	 *
	 * @return int
	 */
	public function get_cookie_days(): int {
		return $this->cookie_days;
	}
}
