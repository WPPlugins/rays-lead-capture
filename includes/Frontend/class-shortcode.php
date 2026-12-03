<?php
/**
 * Frontend shortcode handler.
 *
 * Registers the Ray's Lead Capture shortcode
 * and routes rendering requests.
 *
 * @package RaysLead
 */

namespace RaysLead\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Campaign shortcode handler.
 */
class Shortcode {

	/**
	 * Frontend renderer.
	 *
	 * @var Renderer
	 */
	private $renderer;

	/**
	 * Constructor.
	 *
	 * @param Renderer $renderer Frontend renderer.
	 */
	public function __construct(
		Renderer $renderer
	) {
		$this->renderer = $renderer;
	}

	/**
	 * Register shortcode.
	 *
	 * @return void
	 */
	public function register(): void {

		add_shortcode(
			'rays_campaign',
			array(
				$this,
				'render_shortcode',
			)
		);
	}

	/**
	 * Render shortcode.
	 *
	 * Example:
	 *
	 * [rays_campaign id="1"]
	 *
	 * @param array<array-key, mixed>|string $atts Shortcode attributes (or an empty string).
	 * @return string
	 */
	public function render_shortcode(
		$atts
	): string {

		// WordPress may pass an empty string when no attributes are supplied.
		if ( ! is_array( $atts ) ) {
			$atts = array();
		}

		// Merge shortcode defaults.
		$atts = shortcode_atts(
			array(
				'id' => 0,
			),
			$atts,
			'rays_campaign'
		);

		// Accept only a positive decimal ID; absint() alone would accept -5 as 5.
		$raw_id = $atts['id'];

		$id_string = trim( \RaysLead\Core\InputValue::text( $raw_id ) );

		if ( ! preg_match( '/^[1-9][0-9]*$/D', $id_string ) ) {
			return '';
		}

		$campaign_id = filter_var(
			$id_string,
			FILTER_VALIDATE_INT,
			array(
				'options' => array(
					'min_range' => 1,
				),
			)
		);

		if ( false === $campaign_id ) {
			return '';
		}

		// Delegate rendering to the renderer.
		return $this->renderer->render(
			$campaign_id
		);
	}
}
