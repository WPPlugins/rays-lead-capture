<?php
/**
 * Frontend renderer.
 *
 * @package RaysLead
 */

namespace RaysLead\Frontend;

use RaysLead\Analytics\Tracker;
use RaysLead\Campaigns\CampaignRepository;
use RaysLead\Core\Constants;
use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Campaign renderer.
 *
 * @phpstan-import-type CampaignRecord from \RaysLead\Campaigns\CampaignRepository
 */
class Renderer {

	/**
	 * Campaign repository.
	 *
	 * @var CampaignRepository
	 */
	private $repository;

	/**
	 * Popup renderer.
	 *
	 * @var PopupRenderer
	 */
	private $popup_renderer;

	/**
	 * Constructor.
	 *
	 * @param CampaignRepository $repository Campaign repository.
	 * @param Tracker            $tracker Campaign tracker.
	 */
	public function __construct(
		CampaignRepository $repository,
		Tracker $tracker
	) {
		$this->repository     = $repository;
		$this->popup_renderer = new PopupRenderer();

		// Retain the constructor parameter for backwards compatibility.
		unset( $tracker );

		add_action(
			'wp_footer',
			array( $this, 'render_sitewide' )
		);
	}

	/**
	 * Render a campaign by ID.
	 *
	 * @param int $campaign_id Campaign ID.
	 * @return string
	 */
	public function render( int $campaign_id ): string {

		$campaign = $this->repository->get( $campaign_id );

		if ( ! $campaign || Constants::STATUS_ACTIVE !== $campaign->status ) {
			return '';
		}

		return $this->render_campaign_markup( $campaign );
	}

	/**
	 * Render active site-wide campaigns.
	 *
	 * @return void
	 */
	public function render_sitewide(): void {

		if ( is_admin() ) {
			return;
		}

		$campaigns = $this->repository->get_by_status(
			Constants::STATUS_ACTIVE
		);

		foreach ( $campaigns as $campaign ) {
			$settings = \RaysLead\Core\InputValue::arr( json_decode( (string) $campaign->settings, true ) );

			if ( Constants::TARGET_SITE_WIDE !== ( $settings['targeting'] ?? Constants::TARGET_SHORTCODE ) ) {
				continue;
			}

			echo wp_kses( $this->render_campaign_markup( $campaign ), FormShortcodeRenderer::allowed_form_html() );
		}
	}

	/**
	 * Render campaign markup.
	 *
	 * @param object $campaign Campaign record.
	 * @phpstan-param CampaignRecord $campaign
	 * @return string
	 */
	private function render_campaign_markup( object $campaign ): string {

		$template_markup = $this->render_template_markup(
			$campaign
		);

		if ( Constants::DISPLAY_POPUP === (string) $campaign->display_type ) {
			return $this->popup_renderer->render(
				$campaign,
				$template_markup
			);
		}

		$campaign_id = esc_attr( (string) $campaign->id );

		if ( '' !== trim( $template_markup ) ) {
			$attributes     = sprintf(
				' data-rayslead-campaign-id="%1$s" data-rayslead-display-type="inline"',
				$campaign_id
			);
			$updated_markup = preg_replace( '/<div\\b/i', '<div' . $attributes, $template_markup, 1 );

			return is_string( $updated_markup ) ? $updated_markup : $template_markup;
		}

		return sprintf(
			'<div data-rayslead-campaign-id="%1$s" data-rayslead-display-type="inline">%2$s</div>',
			$campaign_id,
			FormShortcodeRenderer::render( (string) $campaign->shortcode )
		);
	}

	/**
	 * Render a campaign through the selected master template when available.
	 *
	 * Campaigns created before the Template Library remain compatible and
	 * fall back to the stored form shortcode when no valid template exists.
	 *
	 * @param object $campaign Campaign record.
	 * @phpstan-param CampaignRecord $campaign
	 * @return string
	 */
	private function render_template_markup( object $campaign ): string {

		$template_id = isset( $campaign->template_id )
			? sanitize_key( (string) $campaign->template_id )
			: '';

		if ( '' === $template_id ) {
			return '';
		}

		$template = TemplateManager::get(
			$template_id
		);

		if ( null === $template ) {
			return '';
		}

		$settings = json_decode(
			(string) $campaign->settings,
			true
		);

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		$overrides = isset( $settings['template'] )
			&& is_array( $settings['template'] )
			? $settings['template']
			: array();

		$form = isset( $overrides['form'] )
			&& is_array( $overrides['form'] )
			? $overrides['form']
			: array();

		$form['shortcode'] = (string) $campaign->shortcode;

		if ( Constants::DISPLAY_POPUP === (string) $campaign->display_type ) {
			$form['suppress_layout_close'] = true;
		}

		$overrides['form'] = $form;

		wp_enqueue_style(
			'rayslead-template-layouts'
		);

		$this->print_late_style_if_needed(
			'rayslead-template-layouts'
		);

		$this->enqueue_template_theme(
			$template,
			$overrides
		);
		$markup      = TemplateManager::renderer()->render( $template, (string) $campaign->display_type, $overrides );
		$font_sizes  = isset( $overrides['typography'] ) && is_array( $overrides['typography'] )
			? $overrides['typography']
			: array();
		$definitions = $template->get_content();

		foreach ( $font_sizes as $field => $size ) {
			$field = sanitize_key( (string) $field );
			$size  = filter_var( $size, FILTER_VALIDATE_INT );
			if (
				false === $size || $size < 10 || $size > 96
				|| ! isset( $definitions[ $field ] )
				|| empty( \RaysLead\Core\InputValue::arr( $definitions[ $field ] )['editable'] )
			) {
				continue;
			}
			$target_pattern = 'offer_value' === $field
				? '~<([a-z][a-z0-9]*)([^>]*class="[^"]*rayslead-campaign__offer-value(?:\\s|")[^>]*)>~i'
				: '~<([a-z][a-z0-9]*)([^>]*data-rayslead-component="' . preg_quote( $field, '~' ) . '"[^>]*)>~i';

			$updated_markup = preg_replace_callback(
				$target_pattern,
				static function ( array $matches ) use ( $size ): string {
					$attrs = $matches[2];
					$css   = 'font-size:' . $size . 'px !important;min-height:0;overflow-wrap:anywhere;';
					if ( preg_match( '/\\bstyle="([^"]*)"/i', $attrs ) ) {
						$updated_attrs = preg_replace( '/\\bstyle="([^"]*)"/i', 'style="$1;' . $css . '"', $attrs, 1 );
						if ( is_string( $updated_attrs ) ) {
							$attrs = $updated_attrs;
						}
					} else {
						$attrs .= ' style="' . esc_attr( $css ) . '"';
					}
					return '<' . $matches[1] . $attrs . '>';
				},
				$markup,
				1
			);
			if ( is_string( $updated_markup ) ) {
				$markup = $updated_markup;
			}

			// Paragraph rules in individual themes can override inherited Body Copy sizing.
			if ( 'body' === $field ) {
				$body_markup = preg_replace_callback(
					'~<div\\b([^>]*data-rayslead-component="body"[^>]*)>(.*?)</div>~is',
					static function ( array $matches ) use ( $size ): string {
						$content = preg_replace_callback(
							'~<p\\b([^>]*)>~i',
							static function ( array $paragraph ) use ( $size ): string {
								$attributes = $paragraph[1];
								$css        = 'font-size:' . $size . 'px !important;';
								if ( preg_match( '/\\bstyle="([^"]*)"/i', $attributes ) ) {
									$updated = preg_replace(
										'/\\bstyle="([^"]*)"/i',
										'style="$1;' . $css . '"',
										$attributes,
										1
									);
									if ( is_string( $updated ) ) {
										$attributes = $updated;
									}
								} else {
									$attributes .= ' style="' . esc_attr( $css ) . '"';
								}
								return '<p' . $attributes . '>';
							},
							$matches[2]
						);
						return '<div' . $matches[1] . '>' . $content . '</div>';
					},
					$markup,
					1
				);
				if ( is_string( $body_markup ) ) {
					$markup = $body_markup;
				}
			}
		}

		/*
		 * Form shortcodes replace the template CTA in every layout, including
		 * graphics templates that render the two modules independently.
		 */
		$form_shortcode = trim( (string) $campaign->shortcode );

		if ( '' !== $form_shortcode ) {
			return $this->render_form_mode_markup( $markup, $form_shortcode );
		}

		return $this->apply_cta_behavior( $markup, $settings, (int) $campaign->id );
	}

	/**
	 * Replace any CTA buttons with the configured form when form mode is active.
	 *
	 * Shared layouts already include the form; graphic layouts may expose
	 * their CTA and form modules independently. Avoid duplicate form output.
	 *
	 * @param string $markup         Rendered template markup.
	 * @param string $form_shortcode Saved form shortcode.
	 * @return string
	 */
	private function render_form_mode_markup( string $markup, string $form_shortcode ): string {
		$has_form = false !== strpos( $markup, 'rayslead-campaign__form-area' )
			|| false !== strpos( $markup, 'rayslead-template__form' );

		$form_markup = '';
		if ( ! $has_form ) {
			$form_markup = '<div class="rayslead-campaign__form-area rayslead-campaign__form--embedded">'
				. FormShortcodeRenderer::render( $form_shortcode )
				. '</div>';
		}

		$cta_pattern = '~<button\\b(?=[^>]*\\bdata-rayslead-component=["\\\'](?:primary_cta|secondary_cta)["\\\'])[^>]*>.*?</button>~is';

		if ( '' !== $form_markup ) {
			$replaced = preg_replace_callback(
				$cta_pattern,
				static function () use ( $form_markup ): string {
					return $form_markup;
				},
				$markup,
				1,
				$replacement_count
			);

			if ( is_string( $replaced ) && $replacement_count > 0 ) {
				$markup      = $replaced;
				$form_markup = '';
			}
		}

		$without_cta = preg_replace( $cta_pattern, '', $markup );
		if ( is_string( $without_cta ) ) {
			$markup = $without_cta;
		}

		return $markup . $form_markup;
	}

	/**
	 * Add CTA behavior attributes to the campaign's primary CTA button.
	 *
	 * @param string                  $markup      Campaign markup.
	 * @param array<array-key, mixed> $settings    CTA settings.
	 * @param int                     $campaign_id Saved campaign identifier.
	 * @return string Markup with CTA behavior attributes.
	 */
	private function apply_cta_behavior( string $markup, array $settings, int $campaign_id ): string {
		$action = isset( $settings['cta_action'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $settings['cta_action'] ) )
			: 'none';

		if ( ! in_array( $action, array( 'none', 'open_url', 'close_campaign', 'scroll_to_element' ), true ) ) {
			$action = 'none';
		}

		$url = isset( $settings['cta_url'] )
			? esc_url_raw( \RaysLead\Core\InputValue::text( $settings['cta_url'] ) )
			: '';

		$target = isset( $settings['cta_target'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $settings['cta_target'] ) )
			: 'same_window';

		if ( ! in_array( $target, array( 'same_window', 'new_window' ), true ) ) {
			$target = 'same_window';
		}

		$selector = isset( $settings['cta_selector'] )
			? sanitize_text_field( \RaysLead\Core\InputValue::text( $settings['cta_selector'] ) )
			: '';

		$conversion_url = 'open_url' === $action && '' !== $url && $campaign_id > 0
			? \RaysLead\Core\ConversionUrl::build( $campaign_id, 'cta' )
			: '';

		$attrs = sprintf(
			' data-rayslead-cta-action="%1$s" data-rayslead-cta-url="%2$s" data-rayslead-cta-target="%3$s" data-rayslead-cta-selector="%4$s" data-rayslead-cta-conversion-url="%5$s"',
			esc_attr( $action ),
			esc_url( $url ),
			esc_attr( $target ),
			esc_attr( $selector ),
			esc_url( $conversion_url )
		);

		$updated_markup = preg_replace_callback(
			'/(<button\\b(?=[^>]*\\bdata-rayslead-component=["\\\']primary_cta["\\\'])[^>]*)(>)/i',
			static function ( array $matches ) use ( $attrs ): string {
				return $matches[1] . $attrs . $matches[2];
			},
			$markup,
			1
		);

		return is_string( $updated_markup ) ? $updated_markup : $markup;
	}

	/**
	 * Enqueue the resolved built-in template theme.
	 *
	 * @param \RaysLead\Templates\Template $template  Template instance.
	 * @param array<array-key, mixed>      $overrides Campaign overrides.
	 * @return void
	 */
	private function enqueue_template_theme(
		\RaysLead\Templates\Template $template,
		array $overrides
	): void {
		/*
		 * Standardized graphics templates own their complete visual system
		 * through graphic-template.css + template.json. Generic Campaign
		 * Builder themes must not be layered on top of them.
		 */
		if ( 'graphic-template' === $template->get_layout() ) {
			return;
		}

		$defaults = $template->get_defaults();

		$style_id = isset( $defaults['style'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $defaults['style'] ) )
			: '';

		if (
			is_array( $overrides['design'] ?? null )
			&& isset( $overrides['design']['style'] )
		) {
			$override_style_id = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$overrides['design']['style']
				)
			);

			if ( \RaysLead\Admin\CampaignEditor\CampaignEditorStyleAssets::has_stylesheet( $override_style_id ) ) {
				$style_id = $override_style_id;
			}
		}

		if (
			'' === $style_id
			|| ! preg_match( '/^[a-z0-9_-]+$/D', $style_id )
			|| ! \RaysLead\Admin\CampaignEditor\CampaignEditorStyleAssets::has_stylesheet( $style_id )
		) {
			return;
		}

		$style = TemplateManager::styles()->get(
			$style_id
		);

		if (
			! is_array( $style )
			|| empty( $style['file'] )
		) {
			return;
		}

		$style_file = wp_normalize_path(
			(string) $style['file']
		);

		$style_file = ltrim(
			$style_file,
			'/'
		);

		if (
			'' === $style_file
			|| false !== strpos( $style_file, '..' )
			|| '.css' !== strtolower( substr( $style_file, -4 ) )
		) {
			return;
		}

		$relative_path = 'assets/templates/styles/' . $style_file;
		$file_path     = RAYSLEAD_PLUGIN_PATH . $relative_path;

		if ( ! file_exists( $file_path ) ) {
			return;
		}

		$style_handle = 'rayslead-template-theme-' . $style_id;

		$style_url = RAYSLEAD_PLUGIN_URL
			. 'assets/templates/styles/'
			. implode(
				'/',
				array_map(
					'rawurlencode',
					explode( '/', $style_file )
				)
			);

		wp_enqueue_style(
			$style_handle,
			$style_url,
			array(
				'rayslead-template-layouts',
			),
			RAYSLEAD_VERSION
		);

		/*
		 * Optional background providers supply an image for this theme ID.
		 * Without an image the bundled theme CSS remains unchanged.
		 */
		$media_overrides    = \RaysLead\Core\InputValue::arr( $overrides['media'] ?? array() );
		$disable_background = ! empty( $media_overrides['disable_theme_background'] );
		$background         = $disable_background ? '' : apply_filters( 'rayslead_theme_background', '', $style_id );

		if ( is_array( $background ) && ! empty( $background['url'] ) ) {
			$background_url = esc_url_raw( \RaysLead\Core\InputValue::text( $background['url'] ) );
			$position       = isset( $background['position'] )
				? trim( \RaysLead\Core\InputValue::text( $background['position'] ) )
				: 'center center';

			if (
				preg_match( '~^https?://~i', $background_url )
				&& ! preg_match( '/["\\x00-\\x1f()]/', $background_url )
				&& preg_match( '/^(?:left|center|right|top|bottom|[0-9.]+%)(?: (?:left|center|right|top|bottom|[0-9.]+%))?$/D', $position )
			) {
				// Encode as a quoted CSS URL string; HTML URL escaping is not valid in CSS.
				$background_css_url = wp_json_encode( $background_url, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );

				if ( ! is_string( $background_css_url ) ) {
					return;
				}

				$selector = '.rayslead-campaign[data-rayslead-style="' . $style_id . '"] .rayslead-campaign__inner'; // Validated CSS selector token above.
				$css      = $selector . ' { background-image: linear-gradient(rgba(0, 0, 0, 0.10), rgba(0, 0, 0, 0.10)), url(' . $background_css_url . ');'
					. ' background-size: cover, cover; background-position: center center, ' . $position . ';'
					. ' background-repeat: no-repeat, no-repeat; }';

				wp_add_inline_style( $style_handle, $css );
			}
		}

		$this->print_late_style_if_needed(
			$style_handle
		);
	}

	/**
	 * Print an enqueued stylesheet when campaign rendering happens after
	 * WordPress has already printed the document head.
	 *
	 * Shortcode content and site-wide popups can be rendered after wp_head.
	 * Enqueuing a stylesheet at that point does not guarantee that WordPress
	 * will output it. Printing only when the head has already completed keeps
	 * normal early enqueues untouched while ensuring the selected campaign
	 * theme and its dependencies are available for late-rendered campaigns.
	 *
	 * WordPress tracks printed handles internally, so a stylesheet is not
	 * printed twice when multiple campaigns use the same theme.
	 *
	 * @param string $style_handle Registered stylesheet handle.
	 * @return void
	 */
	private function print_late_style_if_needed(
		string $style_handle
	): void {

		$style_handle = sanitize_key(
			$style_handle
		);

		if (
			'' === $style_handle
			|| ! did_action( 'wp_head' )
			|| wp_style_is( $style_handle, 'done' )
		) {
			return;
		}

		wp_print_styles(
			array(
				$style_handle,
			)
		);
	}
}
