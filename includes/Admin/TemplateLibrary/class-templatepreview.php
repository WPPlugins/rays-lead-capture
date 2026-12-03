<?php
/**
 * Template Library live preview endpoint.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\TemplateLibrary;

use RaysLead\Core\Constants;
use RaysLead\Templates\TemplateManager;
use RaysLead\Admin\CampaignEditor\CampaignEditorStyleAssets;

defined( 'ABSPATH' ) || exit;

/**
 * Renders isolated live template previews for Template Library cards.
 */
final class TemplatePreview {

	/**
	 * Register the authenticated AJAX preview endpoint.
	 *
	 * @return void
	 */
	public static function register(): void {

		add_action(
			'wp_ajax_rayslead_template_preview',
			array(
				self::class,
				'render',
			)
		);
	}

	/**
	 * Render one template in an isolated iframe document.
	 *
	 * @return void
	 */
	public static function render(): void {

		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {
			status_header( 403 );
			exit;
		}

		$template_id = isset( $_GET['template_id'] )
			? \RaysLead\Core\InputValue::query_key( 'template_id' )
			: '';

		$preview_mode = isset( $_GET['preview_mode'] )
			? \RaysLead\Core\InputValue::query_key( 'preview_mode' )
			: 'thumbnail';

		$is_lightbox = 'lightbox' === $preview_mode;

		if ( '' === $template_id ) {
			status_header( 400 );
			exit;
		}

		check_ajax_referer(
			'rayslead_template_preview_' . $template_id,
			'nonce'
		);

		$template = TemplateManager::get( $template_id );

		if ( null === $template ) {
			status_header( 404 );
			exit;
		}

		$requested_campaign_type = isset( $_GET['campaign_type'] )
			? \RaysLead\Core\InputValue::query_key( 'campaign_type' )
			: '';

		$campaign_type = (
			'' !== $requested_campaign_type
			&& $template->supports_campaign_type(
				$requested_campaign_type
			)
		)
			? $requested_campaign_type
			: (
				$template->supports_campaign_type( 'inline' )
					? 'inline'
					: 'popup'
			);

		$defaults = $template->get_defaults();

		$style_id = isset( $defaults['style'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $defaults['style'] ) )
			: '';

		// Resolve preview CSS from the same verified style manifest as the editor.
		$theme_url = CampaignEditorStyleAssets::get_stylesheet_url( $style_id );

		$default_design = \RaysLead\Core\InputValue::arr( $defaults['design'] ?? array() );
		$preview_width  = isset( $default_design['width'] )
			? absint( \RaysLead\Core\InputValue::integer( $default_design['width'] ) )
			: 680;

		if ( $preview_width < 320 || $preview_width > 1200 ) {
			$preview_width = 680;
		}

		$background_css   = '';
		$available_styles = CampaignEditorStyleAssets::get_available_styles();

		if (
			'' !== $style_id
			&& isset( $available_styles[ $style_id ] )
			&& is_array( $available_styles[ $style_id ] )
			&& isset( $available_styles[ $style_id ]['background'] )
			&& is_array( $available_styles[ $style_id ]['background'] )
		) {
			$background_data = $available_styles[ $style_id ]['background'];
			$background_url  = isset( $background_data['url'] )
				? esc_url_raw( \RaysLead\Core\InputValue::text( $background_data['url'] ) )
				: '';
			$position        = isset( $background_data['position'] )
				? trim( \RaysLead\Core\InputValue::text( $background_data['position'] ) )
				: 'center center';

			if (
				'' !== $background_url
				&& preg_match( '~^https?://~i', $background_url )
				&& ! preg_match( '/["\\x00-\\x1f()]/', $background_url )
				&& preg_match( '/^(?:left|center|right|top|bottom|[0-9.]+%)(?: (?:left|center|right|top|bottom|[0-9.]+%))?$/D', $position )
			) {
				// Encode the URL as a CSS string, not as an HTML attribute.
				$background_css_url = wp_json_encode( $background_url, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );

				if ( is_string( $background_css_url ) ) {
					$selector       = '.rayslead-template-preview-stage .rayslead-campaign[data-rayslead-style="' . esc_attr( $style_id ) . '"] .rayslead-campaign__inner';
					$background_css = $selector . ' { background-image: linear-gradient(rgba(0, 0, 0, 0.10), rgba(0, 0, 0, 0.10)), url(' . $background_css_url . '); background-size: cover, cover; background-position: center center, ' . $position . '; background-repeat: no-repeat, no-repeat; }';
				}
			}
		}

		$markup = TemplateManager::renderer()->render(
			$template,
			$campaign_type
		);

		$graphic_template_css      = '';
		$graphic_template_base_url = '';

		if ( 'graphic-template' === $template->get_layout() ) {

			$graphic_defaults = $template->get_defaults();

			$graphic_settings = isset( $graphic_defaults['graphic_template'] )
				&& is_array( $graphic_defaults['graphic_template'] )
				? $graphic_defaults['graphic_template']
				: array();

			$graphic_config = isset( $graphic_settings['config'] )
				&& is_array( $graphic_settings['config'] )
				? $graphic_settings['config']
				: array();

			$relative_directory = isset( $graphic_settings['relative_directory'] )
				? trim(
					\RaysLead\Core\InputValue::text( $graphic_settings['relative_directory'] ),
					'/\\'
				)
				: '';

			if (
				! empty( $graphic_config )
				&& '' !== $relative_directory
			) {
				$graphic_template_base_url = RAYSLEAD_PLUGIN_URL
					. 'assets/templates/graphics/graphic-template.css';

				$graphic_template_css = \RaysLead\Templates\Graphics\GraphicTemplateStyleCompiler::compile(
					$template->get_id(),
					$graphic_config,
					RAYSLEAD_PLUGIN_URL . trailingslashit( $relative_directory )
				);
			}
		}

		/*
		 * Preview HTML is a standalone AJAX iframe document, not a normal
		 * wp_head() request. Register styles through WordPress and print only
		 * these handles inside its head, preserving dependency order.
		 */
		$preview_style_handles = array(
			'rayslead-preview-base',
			'rayslead-preview-layouts',
		);

		wp_register_style(
			'rayslead-preview-base',
			RAYSLEAD_PLUGIN_URL . 'assets/templates/base.css',
			array(),
			RAYSLEAD_VERSION
		);
		wp_register_style(
			'rayslead-preview-layouts',
			RAYSLEAD_PLUGIN_URL . 'assets/templates/layouts.css',
			array( 'rayslead-preview-base' ),
			RAYSLEAD_VERSION
		);

		wp_register_style(
			'rayslead-preview-frame',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/template-preview-frame.css',
			array( 'rayslead-preview-layouts' ),
			RAYSLEAD_VERSION
		);
		$frame_css = '.rayslead-template-preview-stage { width: ' . (int) $preview_width . 'px; }';

		if ( $is_lightbox ) {
			$frame_css .= 'html, body { background: transparent; } body { padding: 0; }';
		}

		if ( '' !== $graphic_template_css ) {
			$frame_css .= "\n" . $graphic_template_css;
		}

		if ( '' !== $background_css ) {
			$frame_css .= "\n" . $background_css;
		}

		wp_add_inline_style( 'rayslead-preview-frame', $frame_css );

		wp_register_script(
			'rayslead-preview-frame',
			RAYSLEAD_PLUGIN_URL . 'assets/admin/template-preview-frame.js',
			array(),
			RAYSLEAD_VERSION,
			false
		);

		if ( '' !== $graphic_template_base_url ) {
			wp_register_style(
				'rayslead-preview-graphic-template',
				$graphic_template_base_url,
				array( 'rayslead-preview-layouts' ),
				RAYSLEAD_VERSION
			);
			$preview_style_handles[] = 'rayslead-preview-graphic-template';
		}

		if ( '' !== $theme_url && 'graphic-template' !== $template->get_layout() ) {
			wp_register_style(
				'rayslead-preview-theme',
				$theme_url,
				array( 'rayslead-preview-layouts' ),
				RAYSLEAD_VERSION
			);
			$preview_style_handles[] = 'rayslead-preview-theme';
		}

		$preview_style_handles[] = 'rayslead-preview-frame';

		foreach ( $preview_style_handles as $preview_style_handle ) {
			wp_enqueue_style( $preview_style_handle );
		}

		wp_enqueue_script( 'rayslead-preview-frame' );

		header(
			'Content-Type: text/html; charset='
			. \RaysLead\Core\InputValue::text( get_option( 'blog_charset', 'UTF-8' ) )
		);
		?>
<!doctype html>
<html>
<head>
	<meta charset="<?php echo esc_attr( \RaysLead\Core\InputValue::text( get_option( 'blog_charset', 'UTF-8' ) ) ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php wp_print_styles( $preview_style_handles ); ?>
</head>
<body data-rayslead-preview-mode="<?php echo esc_attr( $is_lightbox ? 'lightbox' : 'thumbnail' ); ?>">
	<div class="rayslead-template-preview-viewport">
		<div class="rayslead-template-preview-stage">
			<?php echo wp_kses( $markup, \RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html() ); ?>
		</div>
	</div>

		<?php wp_print_scripts( array( 'rayslead-preview-frame' ) ); ?>
</body>
</html>
		<?php
		exit;
	}
}
