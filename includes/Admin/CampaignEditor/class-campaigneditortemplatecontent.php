<?php
/**
 * Campaign Editor template content section.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Templates\Template;

defined( 'ABSPATH' ) || exit;

/**
 * Renders editable content fields for the selected campaign template.
 */
final class CampaignEditorTemplateContent {

	/**
	 * Render the Template Content editor card.
	 *
	 * The section is displayed only when the current campaign has a valid
	 * registered master template.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {

		$template = $state->get_template();

		/*
		 * Campaigns without a selected master template do not expose template
		 * content customization controls.
		 */
		if ( null === $template ) {
			return;
		}

		$template_content  = $state->get_template_content();
		$settings          = $state->get_settings();
		$template_settings = \RaysLead\Core\InputValue::arr( $settings['template'] ?? array() );
		$sizes             = \RaysLead\Core\InputValue::arr( $template_settings['typography'] ?? array() );

		?>

		<div class="rayslead-card rayslead-template-content">

			<h2>
				<?php
				esc_html_e(
					'Template Content',
					'rays-lead-capture'
				);
				?>
			</h2>

			<p class="description">
				<?php
				printf(
					/* translators: %s: Template name. */
					esc_html__(
						'This campaign uses the "%s" template. Changes made below apply only to this campaign.',
						'rays-lead-capture'
					),
					esc_html(
						$template->get_name()
					)
				);
				?>
			</p>

			<?php
			/*
			 * Render only content values marked editable by the master
			 * template definition.
			 */
			self::render_fields(
				$template,
				$template_content,
				$sizes
			);
			?>

		</div>

		<?php
	}

	/**
	 * Render editable template content fields.
	 *
	 * Each field is derived from the master template definition. Values that
	 * are not marked editable remain part of the template but are not exposed
	 * as Campaign Editor controls.
	 *
	 * @param Template                $template Template instance.
	 * @param array<array-key, mixed> $content  Resolved campaign template content.
	 * @param array<array-key, mixed> $sizes    Per-element typography overrides.
	 * @return void
	 */
	private static function render_fields(
		Template $template,
		array $content,
		array $sizes
	): void {

		$template_content = $template->get_content();

		?>

		<table class="form-table rayslead-template-content-table">

			<tbody>

				<?php foreach ( $template_content as $key => $definition ) : ?>

					<?php
					/*
					 * Skip malformed or intentionally non-editable template
					 * content definitions.
					 */
					if (
						! is_array( $definition )
						|| empty( $definition['editable'] )
					) {
						continue;
					}

					/*
					 * Normalize the content key before using it in field IDs
					 * and submitted form names.
					 */
					$key = sanitize_key(
						$key
					);

					$value = isset( $content[ $key ] )
						? \RaysLead\Core\InputValue::text( $content[ $key ] )
						: '';

					$label = self::get_content_label(
						$key
					);
					?>

					<tr>

						<th scope="row">

							<label for="<?php echo esc_attr( 'rayslead-template-' . $key ); ?>">
								<?php echo esc_html( $label ); ?>
							</label>

						</th>

						<td>

							<?php if ( self::is_multiline_field( $key ) ) : ?>

								<textarea
									id="<?php echo esc_attr( 'rayslead-template-' . $key ); ?>"
									name="<?php echo esc_attr( 'template[content][' . $key . ']' ); ?>"
									rows="4"
									class="large-text"
								><?php echo esc_textarea( $value ); ?></textarea>

							<?php else : ?>

								<input
									type="text"
									id="<?php echo esc_attr( 'rayslead-template-' . $key ); ?>"
									name="<?php echo esc_attr( 'template[content][' . $key . ']' ); ?>"
									value="<?php echo esc_attr( $value ); ?>"
									class="regular-text"
								/>

							<?php endif; ?>

							<?php
							$saved_size = isset( $sizes[ $key ] ) && is_numeric( $sizes[ $key ] )
								? max( 10, min( 96, (int) $sizes[ $key ] ) )
								: 0;

							$slider_start = $saved_size > 0 ? $saved_size : 20;

							if ( 0 === $saved_size ) {
								if ( false !== strpos( $key, 'headline' ) ) {
									$slider_start = 36;
								} elseif ( 'offer_value' === $key ) {
									$slider_start = 30;
								} elseif ( 'fine_print' === $key ) {
									$slider_start = 12;
								} elseif ( 'eyebrow' === $key ) {
									$slider_start = 14;
								} else {
									$slider_start = 16;
								}
							}
							?>
							<div class="rayslead-type-control" data-rayslead-type-control="<?php echo esc_attr( $key ); ?>">
								<div class="rayslead-type-control__heading">
									<label for="<?php echo esc_attr( 'rayslead-size-slider-' . $key ); ?>">
										<?php esc_html_e( 'Font size', 'rays-lead-capture' ); ?>
									</label>
									<output data-rayslead-type-value>
										<?php
										echo $saved_size
											? esc_html( sprintf( '%d px', $saved_size ) )
											: esc_html__( 'Theme default', 'rays-lead-capture' );
										?>
									</output>
								</div>
								<div class="rayslead-type-control__row">
									<span class="rayslead-type-control__min" aria-hidden="true">10</span>
									<input
										type="range"
										id="<?php echo esc_attr( 'rayslead-size-slider-' . $key ); ?>"
										class="rayslead-type-control__slider"
										min="10"
										max="96"
										step="1"
										value="<?php echo esc_attr( (string) $slider_start ); ?>"
										data-rayslead-type-slider="<?php echo esc_attr( $key ); ?>"
										aria-label="<?php echo esc_attr( sprintf( /* translators: %s: Editable content element name. */ __( '%s font size', 'rays-lead-capture' ), $label ) ); ?>"
									/>
									<span class="rayslead-type-control__max" aria-hidden="true">96</span>
									<button type="button" class="button button-small" data-rayslead-type-reset="<?php echo esc_attr( $key ); ?>">
										<?php esc_html_e( 'Reset', 'rays-lead-capture' ); ?>
									</button>
								</div>
								<input
									type="hidden"
									name="<?php echo esc_attr( 'template[typography][' . $key . ']' ); ?>"
									value="<?php echo $saved_size ? esc_attr( (string) $saved_size ) : ''; ?>"
									data-rayslead-font-size="<?php echo esc_attr( $key ); ?>"
								/>
							</div>
						</td>

					</tr>

				<?php endforeach; ?>

			</tbody>

		</table>

		<?php
	}

	/**
	 * Get the Campaign Editor label for a template content field.
	 *
	 * Known content keys receive explicit translatable labels. Unknown keys
	 * fall back to a readable label generated from the content key.
	 *
	 * @param string $key Content key.
	 * @return string
	 */
	private static function get_content_label(
		string $key
	): string {

		$labels = array(
			'eyebrow'       => __(
				'Eyebrow / Kicker',
				'rays-lead-capture'
			),
			'headline'      => __(
				'Headline',
				'rays-lead-capture'
			),
			'headline_1'    => __(
				'Headline — Line 1',
				'rays-lead-capture'
			),
			'headline_2'    => __(
				'Headline — Line 2',
				'rays-lead-capture'
			),
			'headline_3'    => __(
				'Headline — Line 3',
				'rays-lead-capture'
			),
			'subheadline'   => __(
				'Subheadline',
				'rays-lead-capture'
			),
			'body'          => __(
				'Body Copy',
				'rays-lead-capture'
			),
			'offer_value'   => __(
				'Offer Value',
				'rays-lead-capture'
			),
			'offer_label'   => __(
				'Offer Label',
				'rays-lead-capture'
			),
			'coupon_code'   => __(
				'Coupon Code',
				'rays-lead-capture'
			),
			'primary_cta'   => __(
				'Primary CTA',
				'rays-lead-capture'
			),
			'secondary_cta' => __(
				'Secondary CTA',
				'rays-lead-capture'
			),
			'fine_print'    => __(
				'Fine Print',
				'rays-lead-capture'
			),
			'feature_1'     => __(
				'Feature 1',
				'rays-lead-capture'
			),
			'feature_2'     => __(
				'Feature 2',
				'rays-lead-capture'
			),
			'feature_3'     => __(
				'Feature 3',
				'rays-lead-capture'
			),
			'feature_4'     => __(
				'Feature 4',
				'rays-lead-capture'
			),
			'testimonial'   => __(
				'Testimonial',
				'rays-lead-capture'
			),
		);

		if ( isset( $labels[ $key ] ) ) {
			return $labels[ $key ];
		}

		/*
		 * Generate a reasonable fallback for future content keys without
		 * requiring immediate changes to this renderer.
		 *
		 * Example:
		 * "testimonial_author" becomes "Testimonial Author".
		 */
		return ucwords(
			str_replace(
				'_',
				' ',
				$key
			)
		);
	}

	/**
	 * Determine whether a template content field should use a textarea.
	 *
	 * Longer copy fields receive multiline controls while shorter values
	 * remain standard text inputs.
	 *
	 * @param string $key Content key.
	 * @return bool
	 */
	private static function is_multiline_field(
		string $key
	): bool {

		return in_array(
			$key,
			array(
				'body',
				'fine_print',
				'testimonial',
			),
			true
		);
	}
}
