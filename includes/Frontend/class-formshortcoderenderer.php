<?php
/**
 * Embedded form shortcode renderer.
 *
 * @package RaysLead
 */

namespace RaysLead\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Renders embedded third-party shortcodes without changing provider branding.
 */
final class FormShortcodeRenderer {

	/**
	 * Render an embedded form shortcode.
	 *
	 * @param string $shortcode Form shortcode.
	 * @return string
	 */
	public static function render( string $shortcode ): string {
		$shortcode = trim( $shortcode );

		if ( '' === $shortcode ) {
			return '';
		}

		$allowed_html  = self::allowed_form_html();
		$filtered_html = apply_filters(
			'rayslead_embedded_form_allowed_html',
			$allowed_html,
			$shortcode
		);

		if ( is_array( $filtered_html ) ) {
			$validated_html = array();
			$blocked_tags   = array(
				'script',
				'style',
				'iframe',
				'frame',
				'frameset',
				'object',
				'embed',
				'applet',
				'svg',
				'math',
				'base',
				'meta',
				'link',
				'annotation-xml',
				'foreignobject',
				'noscript',
				'noembed',
				'noframes',
				'plaintext',
				'template',
				'xmp',
			);

			foreach ( $filtered_html as $tag => $attributes ) {
				if (
					! is_string( $tag )
					|| ! preg_match( '/^[a-z][a-z0-9-]*$/D', $tag )
					|| in_array( strtolower( $tag ), $blocked_tags, true )
					|| false !== strpos( $tag, '-' )
					|| ! is_array( $attributes )
				) {
					continue;
				}

				$safe_attributes = array();

				foreach ( $attributes as $attribute => $enabled ) {
					if (
						! is_string( $attribute )
						|| ! preg_match( '/^[a-z][a-z0-9_-]*\\*?$/D', $attribute )
						|| ( false !== strpos( $attribute, '*' ) && ! in_array( strtolower( $attribute ), array( 'aria-*', 'data-*' ), true ) )
						|| 0 === strpos( strtolower( $attribute ), 'on' )
						|| in_array( strtolower( $attribute ), array( 'is', 'srcdoc', 'xmlns' ), true )
						|| 0 === strpos( strtolower( $attribute ), 'xmlns-' )
						|| true !== $enabled
					) {
						continue;
					}

					$safe_attributes[ $attribute ] = true;
				}

				$validated_html[ strtolower( $tag ) ] = $safe_attributes;
			}

			$allowed_html = $validated_html;
		}

		return wp_kses( do_shortcode( $shortcode ), $allowed_html );
	}

	/**
	 * Allowed HTML for embedded third-party forms.
	 *
	 * Extend the default post allowlist with standard form elements. KSES
	 * still removes executable tags and event-handler attributes, validates
	 * URL protocols, and filters unsafe CSS declarations.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function allowed_form_html(): array {

		$allowed = array();

		$shared_attributes = array(
			'id'       => true,
			'class'    => true,
			'title'    => true,
			'role'     => true,
			'aria-*'   => true,
			'data-*'   => true,
			'style'    => true,
			'tabindex' => true,
			'hidden'   => true,
			'dir'      => true,
			'lang'     => true,
		);

		foreach ( wp_kses_allowed_html( 'post' ) as $tag => $attributes ) {
			if ( ! is_string( $tag ) || ! is_array( $attributes ) ) {
				continue;
			}

			$allowed[ $tag ] = array_merge( $attributes, $shared_attributes );
		}

		$form_tags = array(
			'form'     => array(
				'action',
				'method',
				'enctype',
				'accept-charset',
				'name',
				'autocomplete',
				'novalidate',
				'target',
			),
			'input'    => array(
				'type',
				'name',
				'value',
				'placeholder',
				'required',
				'checked',
				'disabled',
				'readonly',
				'min',
				'max',
				'step',
				'minlength',
				'maxlength',
				'pattern',
				'accept',
				'multiple',
				'autocomplete',
				'inputmode',
				'size',
				'capture',
				'list',
				'form',
			),
			'select'   => array(
				'name',
				'required',
				'disabled',
				'multiple',
				'size',
				'autocomplete',
				'form',
			),
			'option'   => array(
				'value',
				'selected',
				'disabled',
				'label',
			),
			'optgroup' => array(
				'label',
				'disabled',
			),
			'textarea' => array(
				'name',
				'rows',
				'cols',
				'placeholder',
				'required',
				'disabled',
				'readonly',
				'minlength',
				'maxlength',
				'autocomplete',
				'form',
				'wrap',
			),
			'button'   => array(
				'type',
				'name',
				'value',
				'disabled',
				'form',
				'formaction',
				'formmethod',
				'formenctype',
				'formnovalidate',
				'formtarget',
			),
			'label'    => array(
				'for',
				'form',
			),
			'fieldset' => array(
				'disabled',
				'form',
				'name',
			),
			'legend'   => array(),
			'datalist' => array(),
			'output'   => array(
				'for',
				'form',
				'name',
			),
			'progress' => array(
				'value',
				'max',
			),
			'meter'    => array(
				'value',
				'min',
				'max',
				'low',
				'high',
				'optimum',
			),
		);

		foreach ( $form_tags as $tag => $attributes ) {
			$allowed[ $tag ] = array_merge(
				$allowed[ $tag ] ?? array(),
				$shared_attributes,
				array_fill_keys( $attributes, true )
			);
		}

		return $allowed;
	}
}
