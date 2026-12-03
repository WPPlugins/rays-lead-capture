<?php
/**
 * Campaign Editor style assets.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Prepares registered template styles for the Campaign Builder preview.
 *
 * Only styles whose physical CSS files currently exist are exposed to the
 * browser. This allows the style catalogue and stylesheet library to evolve
 * independently without generating requests for unavailable assets.
 */
final class CampaignEditorStyleAssets {

	/**
	 * Relative directory containing template style stylesheets.
	 *
	 * @var string
	 */
	private const STYLE_DIRECTORY = 'assets/templates/styles/';

	/**
	 * Get style asset data available to the Campaign Builder.
	 *
	 * The returned array is safe to expose to JavaScript and contains only
	 * registered styles backed by a physical stylesheet.
	 *
	 * @return array<array-key, mixed>
	 */
	public static function get_available_styles(): array {

		$available_styles = array();

		/*
		 * Use StyleRegistry as the canonical source of style metadata.
		 *
		 * The filesystem is checked only to determine whether the stylesheet
		 * belonging to each registered style is currently available.
		 */
		foreach ( TemplateManager::styles()->all() as $style_id => $style ) {
			// Exclude retired Back to School styles from the browser manifest.
			if ( 0 === strpos( $style['file'], 'seasonal/back-to-school/' ) ) {
				continue;
			}

			if ( empty( $style['file'] ) ) {
				continue;
			}

			$style_id = sanitize_key(
				$style_id
			);

			$file = wp_normalize_path(
				(string) $style['file']
			);

			$file = ltrim(
				$file,
				'/'
			);

			if (
				'' === $style_id
				|| '' === $file
				|| false !== strpos( $file, '..' )
				|| '.css' !== strtolower( substr( $file, -4 ) )
			) {
				continue;
			}

			$absolute_path = RAYSLEAD_PLUGIN_PATH .
				self::STYLE_DIRECTORY .
				$file;

			/*
			 * Do not expose styles whose CSS files are not yet installed.
			 *
			 * This prevents unnecessary browser requests and allows the
			 * metadata catalogue to contain future styles safely.
			 */
			if ( ! file_exists( $absolute_path ) ) {
				continue;
			}

			/*
			 * Optional graphics packs can supply a background image for this
			 * style. The preview uses the same provider as the public renderer.
			 */
			$background = apply_filters(
				'rayslead_theme_background',
				'',
				$style_id
			);

			$background_data = array();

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
					$background_data = array(
						'url'      => $background_url,
						'position' => $position,
					);
				}
			}

			$available_styles[ $style_id ] = array(
				'background' => $background_data,
				'id'         => $style_id,
				'name'       => sanitize_text_field( $style['name'] ),
				'url'        => esc_url_raw(
					RAYSLEAD_PLUGIN_URL .
					self::STYLE_DIRECTORY .
					implode(
						'/',
						array_map(
							'rawurlencode',
							explode( '/', $file )
						)
					)
				),
			);
		}

		return $available_styles;
	}

	/**
	 * Determine whether a registered style currently has a stylesheet.
	 *
	 * @param string $style_id Style identifier.
	 * @return bool
	 */
	public static function has_stylesheet(
		string $style_id
	): bool {

		$style_id = sanitize_key(
			$style_id
		);

		if ( '' === $style_id ) {
			return false;
		}

		$available_styles = self::get_available_styles();

		return isset(
			$available_styles[ $style_id ]
		);
	}

	/**
	 * Get the stylesheet URL for a registered style.
	 *
	 * @param string $style_id Style identifier.
	 * @return string
	 */
	public static function get_stylesheet_url(
		string $style_id
	): string {

		$style_id = sanitize_key(
			$style_id
		);

		if ( '' === $style_id ) {
			return '';
		}

		$available_styles = self::get_available_styles();

		$selected_style = $available_styles[ $style_id ] ?? array();
		if ( ! is_array( $selected_style ) || ! isset( $selected_style['url'] ) ) {
			return '';
		}

		$url    = esc_url_raw( \RaysLead\Core\InputValue::text( $selected_style['url'] ) );
		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );

		if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
			return '';
		}

		return $url;
	}
}
