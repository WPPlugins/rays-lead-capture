<?php
/**
 * Template component renderer.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Rendering;

defined( 'ABSPATH' ) || exit;

/**
 * Renders reusable RAYSLEAD campaign components.
 *
 * Editable components always output a stable DOM element, even when their
 * current value is empty. Empty components are hidden rather than omitted so
 * the Campaign Builder live preview can restore them without rebuilding the
 * template markup in JavaScript.
 */
final class ComponentRenderer {

	/**
	 * Render an eyebrow.
	 *
	 * @param string $content Component content.
	 * @return string
	 */
	public function eyebrow( string $content ): string {

		$content = trim( $content );
		$hidden  = '' === $content ? ' hidden' : '';

		return sprintf(
			'<div class="rayslead-campaign__eyebrow" data-rayslead-component="eyebrow"%1$s>%2$s</div>',
			$hidden,
			esc_html( $content )
		);
	}

	/**
	 * Render a headline.
	 *
	 * @param string $content Component content.
	 * @return string
	 */
	public function headline( string $content ): string {

		$content = trim( $content );
		$hidden  = '' === $content ? ' hidden' : '';

		return sprintf(
			'<h2 class="rayslead-campaign__headline" data-rayslead-component="headline"%1$s>%2$s</h2>',
			$hidden,
			esc_html( $content )
		);
	}

	/**
	 * Render body copy.
	 *
	 * @param string $content Component content.
	 * @return string
	 */
	public function body( string $content ): string {

		$content = trim( $content );
		$hidden  = '' === $content ? ' hidden' : '';

		return sprintf(
			'<div class="rayslead-campaign__body" data-rayslead-component="body"%1$s>%2$s</div>',
			$hidden,
			wp_kses_post(
				wpautop( $content )
			)
		);
	}

	/**
	 * Render up to four compact feature points.
	 *
	 * Stable child hooks are always present so Campaign Builder live preview
	 * can update individual feature values without rebuilding the layout.
	 *
	 * @param array<array-key, mixed> $features Feature values.
	 * @return string
	 */
	public function features( array $features ): string {

		$values = array();

		for ( $index = 1; $index <= 4; $index++ ) {
			$key = 'feature_' . $index;

			$values[ $key ] = isset( $features[ $key ] )
				? trim( \RaysLead\Core\InputValue::text( $features[ $key ] ) )
				: '';
		}

		$has_features = false;

		foreach ( $values as $value ) {
			if ( '' !== $value ) {
				$has_features = true;
				break;
			}
		}

		$output = sprintf(
			'<div class="rayslead-campaign__features" data-rayslead-component="features"%s>',
			$has_features ? '' : ' hidden'
		);

		foreach ( $values as $key => $value ) {
			$output .= sprintf(
				'<div class="rayslead-campaign__feature" data-rayslead-component="%1$s"%2$s><span class="rayslead-campaign__feature-text">%3$s</span></div>',
				esc_attr( $key ),
				'' === $value ? ' hidden' : '',
				esc_html( $value )
			);
		}

		$output .= '</div>';

		return $output;
	}

	/**
	 * Render an image.
	 *
	 * Media differs slightly from text components because WordPress requires
	 * a valid attachment before an actual image element can be produced.
	 * When there is no image, an empty hidden media wrapper is returned so the
	 * Campaign Builder still has a stable insertion point.
	 *
	 * @param int    $attachment_id Attachment ID.
	 * @param string $alt           Image alt text.
	 * @return string
	 */
	public function image(
		int $attachment_id,
		string $alt = ''
	): string {

		if ( 0 >= $attachment_id ) {
			return '<div class="rayslead-campaign__media" data-rayslead-component="image" hidden></div>';
		}

		$image = wp_get_attachment_image(
			$attachment_id,
			'large',
			false,
			array(
				'class' => 'rayslead-campaign__image',
				'alt'   => $alt,
			)
		);

		/*
		 * Preserve the media target even when the attachment no longer
		 * resolves to a valid image.
		 */
		if ( ! $image ) {
			return '<div class="rayslead-campaign__media" data-rayslead-component="image" hidden></div>';
		}

		return sprintf(
			'<div class="rayslead-campaign__media" data-rayslead-component="image">%s</div>',
			$image
		);
	}

	/**
	 * Render an offer value.
	 *
	 * @param string $value Offer value.
	 * @return string
	 */
	public function offer( string $value ): string {

		$value  = trim( $value );
		$hidden = '' === $value ? ' hidden' : '';

		return sprintf(
			'<div class="rayslead-campaign__offer" data-rayslead-component="offer_value"%1$s><span class="rayslead-campaign__offer-value">%2$s</span></div>',
			$hidden,
			esc_html( $value )
		);
	}

	/**
	 * Render a coupon code.
	 *
	 * @param string $code Coupon code.
	 * @return string
	 */
	public function coupon( string $code ): string {

		$code   = trim( $code );
		$hidden = '' === $code ? ' hidden' : '';

		return sprintf(
			'<div class="rayslead-campaign__coupon" data-rayslead-component="coupon_code"%1$s><span class="rayslead-campaign__coupon-code">%2$s</span></div>',
			$hidden,
			esc_html( $code )
		);
	}

	/**
	 * Render primary CTA text.
	 *
	 * The actual form submission behavior remains separate from this
	 * presentation component.
	 *
	 * @param string $label CTA label.
	 * @return string
	 */
	public function primary_cta( string $label ): string {

		$label  = trim( $label );
		$hidden = '' === $label ? ' hidden' : '';

		return sprintf(
			'<button type="button" class="rayslead-campaign__cta rayslead-campaign__cta--primary" data-rayslead-component="primary_cta"%1$s>%2$s</button>',
			$hidden,
			esc_html( $label )
		);
	}

	/**
	 * Render fine print.
	 *
	 * @param string $content Fine-print content.
	 * @return string
	 */
	public function fine_print( string $content ): string {

		$content = trim( $content );
		$hidden  = '' === $content ? ' hidden' : '';

		return sprintf(
			'<div class="rayslead-campaign__fine-print" data-rayslead-component="fine_print"%1$s>%2$s</div>',
			$hidden,
			wp_kses_post( $content )
		);
	}

	/**
	 * Render the close button.
	 *
	 * @return string
	 */
	public function close_button(): string {

		return sprintf(
			'<button type="button" class="rayslead-campaign__close" aria-label="%1$s"><span aria-hidden="true">&times;</span></button>',
			esc_attr__(
				'Close campaign',
				'rays-lead-capture'
			)
		);
	}
}
