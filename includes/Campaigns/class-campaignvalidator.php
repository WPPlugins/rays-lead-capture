<?php
/**
 * Campaign validator.
 *
 * @package RaysLead
 */

namespace RaysLead\Campaigns;

use RaysLead\Core\Constants;

use RaysLead\Templates\Template;

use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Validates campaign data before persistence.
 */
class CampaignValidator {

	/**
	 * Validate campaign data.
	 *
	 * @param array<array-key, mixed> $data Campaign data.
	 * @return true|\WP_Error
	 */
	public function validate( array $data ) {

		$name_result = $this->validate_name(
			\RaysLead\Core\InputValue::text( $data['name'] ?? '' )
		);

		if ( is_wp_error( $name_result ) ) {

			return $name_result;

		}

		$shortcode_result = $this->validate_shortcode_for_template(
			\RaysLead\Core\InputValue::text( $data['shortcode'] ?? '' ),
			\RaysLead\Core\InputValue::text( $data['template_id'] ?? '' )
		);

		if ( is_wp_error( $shortcode_result ) ) {

			return $shortcode_result;

		}

		$thank_you_result = $this->validate_thank_you_url(
			\RaysLead\Core\InputValue::text( $data['thank_you_url'] ?? '' )
		);

		if ( is_wp_error( $thank_you_result ) ) {

			return $thank_you_result;

		}

		$cta_result = $this->validate_cta_configuration(
			\RaysLead\Core\InputValue::text( $data['shortcode'] ?? '' ),
			\RaysLead\Core\InputValue::arr( $data['settings'] ?? array() )
		);

		if ( is_wp_error( $cta_result ) ) {
			return $cta_result;
		}

		$display_result = $this->validate_display_type(
			\RaysLead\Core\InputValue::text( $data['display_type'] ?? '' )
		);

		if ( is_wp_error( $display_result ) ) {

			return $display_result;

		}

		$template_result = $this->validate_template(
			\RaysLead\Core\InputValue::text( $data['template_id'] ?? '' ),
			\RaysLead\Core\InputValue::text( $data['display_type'] ?? '' )
		);

		if ( is_wp_error( $template_result ) ) {

			return $template_result;

		}

		$targeting_result = $this->validate_targeting(
			\RaysLead\Core\InputValue::text( \RaysLead\Core\InputValue::arr( $data['settings'] ?? array() )['targeting'] ?? Constants::TARGET_SHORTCODE )
		);

		if ( is_wp_error( $targeting_result ) ) {

			return $targeting_result;

		}

		$status_result = $this->validate_status(
			\RaysLead\Core\InputValue::text( $data['status'] ?? '' )
		);

		if ( is_wp_error( $status_result ) ) {

			return $status_result;

		}

		return true;
	}

	/**
	 * Validate campaign name.
	 *
	 * @param string $name Campaign name.
	 * @return true|\WP_Error
	 */
	public function validate_name( string $name ) {

		$name = trim( $name );

		if ( '' === $name ) {

			return new \WP_Error(
				'rayslead_invalid_name',
				__(
					'Campaign name is required.',
					'rays-lead-capture'
				)
			);

		}

		if ( mb_strlen( $name ) > 255 ) {

			return new \WP_Error(
				'rayslead_name_too_long',
				__(
					'Campaign name cannot exceed 255 characters.',
					'rays-lead-capture'
				)
			);

		}

		return true;
	}

	/**
	 * Validate an active CTA configuration.
	 *
	 * Form shortcodes take precedence; keep inactive CTA preferences for later.
	 *
	 * @param string                  $shortcode Form shortcode.
	 * @param array<array-key, mixed> $settings  Campaign settings.
	 * @return true|\WP_Error
	 */
	private function validate_cta_configuration( string $shortcode, array $settings ) {
		if ( '' !== trim( $shortcode ) ) {
			return true;
		}

		$action = \RaysLead\Core\InputValue::text( $settings['cta_action'] ?? 'none' );

		if ( 'open_url' === $action ) {
			$url    = \RaysLead\Core\InputValue::text( $settings['cta_url'] ?? '' );
			$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
			$host   = wp_parse_url( $url, PHP_URL_HOST );

			if (
				false === filter_var( $url, FILTER_VALIDATE_URL )
				|| ! is_string( $scheme )
				|| ! in_array( strtolower( $scheme ), array( 'http', 'https' ), true )
				|| ! is_string( $host )
				|| '' === $host
				|| null !== wp_parse_url( $url, PHP_URL_USER )
				|| null !== wp_parse_url( $url, PHP_URL_PASS )
			) {
				return new \WP_Error(
					'rayslead_invalid_cta_url',
					__( 'Enter a complete HTTP or HTTPS CTA URL for the Open URL action.', 'rays-lead-capture' )
				);
			}
		}

		if ( 'scroll_to_element' === $action ) {
			$selector = \RaysLead\Core\InputValue::text( $settings['cta_selector'] ?? '' );

			if ( '' === trim( $selector ) ) {
				return new \WP_Error(
					'rayslead_invalid_cta_selector',
					__( 'Enter a CSS selector for the Scroll to Page Element action.', 'rays-lead-capture' )
				);
			}
		}

		return true;
	}

	/**
	 * Validate shortcode requirements for the selected template.
	 *
	 * Templates without a form component do not require a form shortcode.
	 * Legacy campaigns and templates with a form component retain the existing
	 * shortcode requirement.
	 *
	 * @param string $shortcode   Form shortcode.
	 *
	 * @param string $template_id Template ID.
	 * @return true|\WP_Error
	 */
	private function validate_shortcode_for_template(
		string $shortcode,
		string $template_id
	) {

		$template_id = sanitize_key(
			$template_id
		);

		if ( '' !== $template_id ) {

			$template = TemplateManager::get(
				$template_id
			);

			if (
				null !== $template
				&& ! in_array(
					'form',
					$template->get_components(),
					true
				)
			) {
				return true;
			}
		}

		return $this->validate_shortcode(
			$shortcode
		);
	}

	/**
	 * Validate shortcode.
	 * Accepts an empty value or any valid shortcode string.
	 *
	 * @param string $shortcode Form shortcode.
	 * @return true|\WP_Error
	 */
	public function validate_shortcode( string $shortcode ) {

		$shortcode = trim( $shortcode );

		if ( '' === $shortcode ) {

			return true;
		}

		/*
		 * Basic shortcode format validation.

		 */

		if (

			! preg_match(
				'/^\[[^\]]+\]$/',
				$shortcode
			)

		) {

			return new \WP_Error(
				'rayslead_invalid_shortcode_format',
				__(
					'Please enter a valid shortcode.',
					'rays-lead-capture'
				)
			);

		}

		return true;
	}

	/**
	 * Validate display type.
	 *
	 * @param string $display_type Display type.
	 * @return true|\WP_Error
	 */
	public function validate_display_type(
		string $display_type
	) {

		$allowed = array(

			Constants::DISPLAY_INLINE,

			Constants::DISPLAY_POPUP,

		);

		if (

			! in_array(
				$display_type,
				$allowed,
				true
			)

		) {

			return new \WP_Error(
				'rayslead_invalid_display_type',
				__(
					'Invalid display type selected.',
					'rays-lead-capture'
				)
			);

		}

		return true;
	}

	/**
	 * Validate campaign template.
	 * An empty template ID is currently allowed because the existing
	 * Campaign Editor has not yet been connected to the Template Library.
	 * When a template ID is supplied, it must reference a registered
	 * template and support the selected campaign display type.
	 *
	 * @param string $template_id  Template ID.
	 * @param string $display_type Campaign display type.
	 * @return true|\WP_Error
	 */
	public function validate_template(
		string $template_id,
		string $display_type
	) {

		$template_id = sanitize_key(
			$template_id
		);

		if ( '' === $template_id ) {

			return true;

		}

		$template = TemplateManager::get(
			$template_id
		);

		if ( null === $template ) {

			return new \WP_Error(
				'rayslead_invalid_template',
				__(
					'Invalid campaign template selected.',
					'rays-lead-capture'
				)
			);

		}

		if (

			! $template->supports_campaign_type(
				$display_type
			)

		) {

			return new \WP_Error(
				'rayslead_template_display_mismatch',
				__(
					'The selected template does not support this campaign type.',
					'rays-lead-capture'
				)
			);

		}

		return true;
	}

	/**
	 * Validate status.
	 *
	 * @param string $status Campaign status.
	 * @return true|\WP_Error
	 */
	public function validate_status(
		string $status
	) {

		$allowed = array(

			Constants::STATUS_ACTIVE,

			Constants::STATUS_DRAFT,

			Constants::STATUS_TRASHED,

		);

		if (

			! in_array(
				$status,
				$allowed,
				true
			)

		) {

			return new \WP_Error(
				'rayslead_invalid_status',
				__(
					'Invalid campaign status.',
					'rays-lead-capture'
				)
			);

		}

		return true;
	}

	/**
	 * Validate an optional internal or external thank-you destination.
	 *
	 * This URL is controlled by an administrator and is never read from the
	 * public conversion request. An empty URL uses the built-in success page.
	 *
	 * @param string $url Thank-you destination URL.
	 * @return true|\WP_Error
	 */
	public function validate_thank_you_url( string $url ) {
		$url = trim( $url );

		if ( '' === $url ) {
			return true;
		}

		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
		$host   = wp_parse_url( $url, PHP_URL_HOST );
		$user   = wp_parse_url( $url, PHP_URL_USER );
		$pass   = wp_parse_url( $url, PHP_URL_PASS );

		if (
			false === filter_var( $url, FILTER_VALIDATE_URL )
			|| ! is_string( $scheme )
			|| ! in_array( strtolower( $scheme ), array( 'http', 'https' ), true )
			|| ! is_string( $host )
			|| '' === $host
			|| null !== $user
			|| null !== $pass
		) {
			return new \WP_Error(
				'rayslead_invalid_thank_you_url',
				__( 'Enter a complete HTTP or HTTPS URL, or leave the field blank to show the default confirmation page.', 'rays-lead-capture' )
			);
		}

		return true;
	}

	/**
	 * Sanitize template overrides.
	 * Only supported campaign-level customization values are retained.
	 * Content values must correspond to editable fields defined by the
	 * selected master template.
	 *
	 * @param string                  $template_id Template ID.
	 * @param array<array-key, mixed> $overrides   Submitted template overrides.
	 * @return array<array-key, mixed>
	 */
	public function sanitize_template_overrides(
		string $template_id,
		array $overrides
	): array {

		$template_id = sanitize_key(
			$template_id
		);

		if ( '' === $template_id ) {

			return array();

		}

		$template = TemplateManager::get(
			$template_id
		);

		if ( null === $template ) {

			return array();

		}

		$sanitized = array(

			'content'    => array(),

			'media'      => array(),

			'design'     => array(),
			'typography' => array(),

		);

		$sanitized['content'] = $this->sanitize_template_content(
			$template,
			$overrides['content'] ?? array()
		);

		$sanitized['typography'] = $this->sanitize_template_typography(
			$template,
			$overrides['typography'] ?? array()
		);

		$sanitized['media'] = $this->sanitize_template_media(
			$overrides['media'] ?? array()
		);

		$sanitized['design'] = $this->sanitize_template_design(
			$overrides['design'] ?? array()
		);

		return $sanitized;
	}

	/**
	 * Sanitize editable template content.
	 * Only fields defined by the master template and marked as editable
	 * may be stored as campaign overrides.
	 *
	 * @param Template $template Template instance.
	 * @param mixed    $content  Submitted content overrides.
	 * @return array
	 */

	/**
	 * Sanitize per-field font size overrides.
	 *
	 * @param Template $template Valid registered template.
	 *
	 * @param mixed    $values   Submitted sizes.
	 * @return array<array-key, mixed>
	 */
	private function sanitize_template_typography( $template, $values ): array {
		if ( ! is_array( $values ) ) {
			return array();
		}
		$definitions = $template->get_content();
		$result      = array();
		foreach ( $values as $key => $value ) {
			$key = sanitize_key( (string) $key );
			if (
				! isset( $definitions[ $key ] )
				|| ! is_array( $definitions[ $key ] )
				|| empty( $definitions[ $key ]['editable'] )
				|| ! is_scalar( $value )
				|| '' === trim( (string) $value )
			) {
				continue;
			}
			$size = filter_var( (string) $value, FILTER_VALIDATE_INT );
			if ( false !== $size && $size >= 10 && $size <= 96 ) {
				$result[ $key ] = $size;
			}
		}
		return $result;
	}

	/**
	 * Sanitize campaign content according to template field definitions.
	 *
	 * @param Template $template Template defining available content fields.
	 *
	 * @param mixed    $content  User-submitted template content.
	 * @return array<array-key, mixed> Sanitized template content.
	 */
	private function sanitize_template_content(
		Template $template,
		$content
	): array {

		if ( ! is_array( $content ) ) {

			return array();

		}

		$template_content = $template->get_content();

		$sanitized = array();

		foreach ( $content as $key => $value ) {

			$key = sanitize_key(
				$key
			);

			if (

				'' === $key

				|| ! isset( $template_content[ $key ] )

				|| ! is_array( $template_content[ $key ] )

			) {

				continue;

			}

			if (

				empty(
					$template_content[ $key ]['editable']
				)

			) {

				continue;

			}

			if ( ! is_scalar( $value ) ) {

				continue;

			}

			$sanitized[ $key ] = $this->sanitize_template_content_value(
				$key,
				(string) $value
			);

		}

		return $sanitized;
	}

	/**
	 * Sanitize a template content value.
	 * Body-style content may contain safe WordPress HTML. Short labels,
	 * headlines, coupon codes and CTA text remain plain text.
	 *
	 * @param string $key   Content key.
	 * @param string $value Content value.
	 * @return string
	 */
	private function sanitize_template_content_value(
		string $key,
		string $value
	): string {

		$rich_text_keys = array(

			'body',

			'fine_print',

			'testimonial',

		);

		if (

			in_array(
				$key,
				$rich_text_keys,
				true
			)

		) {

			return wp_kses_post(
				$value
			);

		}

		return sanitize_text_field(
			$value
		);
	}

	/**
	 * Sanitize template media overrides.
	 *
	 * @param mixed $media Submitted media data.
	 * @return array<array-key, mixed>
	 */
	private function sanitize_template_media(
		$media
	): array {

		if ( ! is_array( $media ) ) {

			return array();

		}

		$sanitized = array();

		if ( isset( $media['image_id'] ) ) {

			$image_id = absint(
				\RaysLead\Core\InputValue::integer(
					$media['image_id']
				)
			);

			/*
			 * Only allow valid image attachments.

			 *

			 * A value of 0 represents no campaign-level image.

			 */

			if (

				0 === $image_id

				|| wp_attachment_is_image(
					$image_id
				)

			) {

				$sanitized['image_id'] = $image_id;
			}
		}

		if ( isset( $media['image_alt'] ) ) {

			$sanitized['image_alt'] = sanitize_text_field(
				\RaysLead\Core\InputValue::text(
					$media['image_alt']
				)
			);

		}

		// Preserve the per-campaign graphics-pack image preference.
		$sanitized['disable_theme_background'] = isset( $media['disable_theme_background'] )
			&& is_scalar( $media['disable_theme_background'] )
			&& '1' === (string) $media['disable_theme_background'] ? 1 : 0;

		return $sanitized;
	}

	/**
	 * Sanitize template design overrides.
	 * Only themes registered with the RAYSLEAD theme library may be stored.
	 * Template width is restricted to the supported Campaign Builder range.
	 * Unknown design keys are intentionally discarded.
	 * Color overrides will be added when the campaign design controls are
	 * connected later.
	 *
	 * @param mixed $design Submitted design data.
	 * @return array<array-key, mixed>
	 */
	private function sanitize_template_design(
		$design
	): array {

		if ( ! is_array( $design ) ) {
			return array();
		}

		$sanitized = array();

		if ( isset( $design['layout'] ) ) {
			$layout_id = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design['layout']
				)
			);

			if (
				'' !== $layout_id
				&& TemplateManager::layouts()->has( $layout_id )
			) {
				$sanitized['layout'] = $layout_id;
			}
		}

		if ( isset( $design['style'] ) ) {
			$style_id = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design['style']
				)
			);

			if (
				'' !== $style_id
				&& \RaysLead\Admin\CampaignEditor\CampaignEditorStyleAssets::has_stylesheet( $style_id )
			) {
				$sanitized['style'] = $style_id;
			}
		}

		if ( isset( $design['width'] ) ) {
			$width = absint( \RaysLead\Core\InputValue::integer( $design['width'] ) );

			$sanitized['width'] = max(
				320,
				min( 1200, $width )
			);
		}

		if ( isset( $design['media_position'] ) ) {
			$media_position = sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design['media_position']
				)
			);

			if (
				in_array(
					$media_position,
					array(
						'top',
						'bottom',
						'left',
						'right',
						'background',
						'full-bleed',
						'none',
					),
					true
				)
			) {
				$sanitized['media_position'] = $media_position;
			}
		}

		return $sanitized;
	}

	/**
	 * Validate campaign targeting.
	 *
	 * @param string $targeting Campaign targeting type.
	 * @return string|\WP_Error Valid targeting value or error.
	 */
	private function validate_targeting(
		string $targeting
	) {

		$allowed = array(

			Constants::TARGET_SHORTCODE,

			Constants::TARGET_SITE_WIDE,

		);

		if (

			! in_array(
				$targeting,
				$allowed,
				true
			)

		) {

			return new \WP_Error(
				'rayslead_invalid_targeting',
				__(
					'Invalid campaign targeting type.',
					'rays-lead-capture'
				)
			);

		}

		return $targeting;
	}
}
