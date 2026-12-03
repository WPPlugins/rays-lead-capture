<?php
/**
 * Campaign Editor template media section.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

defined( 'ABSPATH' ) || exit;

/**
 * Renders media controls for the selected campaign template.
 */
final class CampaignEditorTemplateMedia {

	/**
	 * Render the Template Media editor card.
	 *
	 * The media section is displayed only when the selected template contains
	 * an image component.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {

		$template = $state->get_template();

		/*
		 * Campaigns without a valid master template do not expose template
		 * media controls.
		 */
		if ( null === $template ) {
			return;
		}

		/*
		 * Do not render image controls for templates that do not declare an
		 * image component.
		 */

		$template_media = $state->get_template_media();

		?>

		<div class="rayslead-card rayslead-template-media">

			<h2>
				<?php
				esc_html_e(
					'Template Media',
					'rays-lead-capture'
				);
				?>
			</h2>

			<p class="description">
				<?php
				esc_html_e(
					'Choose an image for this campaign. This image overrides the template default only for this campaign.',
					'rays-lead-capture'
				);
				?>
			</p>

			<?php
			/*
			 * Render the image selector, preview, removal action, and
			 * alternative-text field.
			 */
			if ( $state->template_has_image() ) {
				self::render_fields( $template_media );
			}
			?>
			<div class="rayslead-media-background-option">
				<label>
					<input type="hidden" name="template[media][disable_theme_background]" value="0" />
					<input type="checkbox" name="template[media][disable_theme_background]" value="1"
						data-rayslead-disable-theme-background
						<?php checked( ! empty( $template_media['disable_theme_background'] ) ); ?> />
					<?php esc_html_e( 'Disable default theme background image', 'rays-lead-capture' ); ?>
				</label>
				<p class="description">
					<?php esc_html_e( 'For this campaign only. The theme colors and styling remain available.', 'rays-lead-capture' ); ?>
				</p>
			</div>


		</div>

		<?php
	}

	/**
	 * Render template media fields.
	 *
	 * The selected WordPress attachment ID is stored in a hidden input and is
	 * managed by the Campaign Editor media JavaScript through the native
	 * WordPress Media Library.
	 *
	 * @param array<array-key, mixed> $media Resolved template media.
	 * @return void
	 */
	private static function render_fields(
		array $media
	): void {

		$image_id = isset( $media['image_id'] )
			? absint(
				\RaysLead\Core\InputValue::integer(
					$media['image_id']
				)
			)
			: 0;

		$image_alt = isset( $media['image_alt'] )
			? \RaysLead\Core\InputValue::text( $media['image_alt'] )
			: '';

		$image_url = '';

		/*
		 * Load a medium-sized preview only when the saved attachment is still
		 * a valid WordPress image.
		 */
		if (
			$image_id > 0
			&& wp_attachment_is_image(
				$image_id
			)
		) {
			$image_url = wp_get_attachment_image_url(
				$image_id,
				'medium'
			);

			if ( false === $image_url ) {
				$image_url = '';
			}
		}

		?>

		<div
			class="rayslead-media-field"
			data-rayslead-media-field
		>

			<input
				type="hidden"
				name="template[media][image_id]"
				value="<?php echo esc_attr( (string) $image_id ); ?>"
				data-rayslead-media-id
			/>

			<div
				class="rayslead-media-preview"
				data-rayslead-media-preview
				<?php echo esc_attr( '' === $image_url ? ' hidden' : '' ); ?>
			>

				<img
					src="<?php echo esc_url( $image_url ); ?>"
					alt="<?php echo esc_attr( $image_alt ); ?>"
					data-rayslead-media-image
				/>

			</div>

			<div class="rayslead-media-actions">

				<button
					type="button"
					class="button"
					data-rayslead-select-image
				>
					<?php
					echo esc_html(
						'' !== $image_url
							? __( 'Replace Image', 'rays-lead-capture' )
							: __( 'Select Image', 'rays-lead-capture' )
					);
					?>
				</button>

				<button
					type="button"
					class="button"
					data-rayslead-remove-image
					<?php echo esc_attr( '' === $image_url ? ' hidden' : '' ); ?>
				>
					<?php
					esc_html_e(
						'Remove Image',
						'rays-lead-capture'
					);
					?>
				</button>

			</div>

			<div class="rayslead-media-image-guidance" data-rayslead-image-guidance>
				<p class="description">
					<strong>
						<?php esc_html_e( 'Recommended image size: 1200 × 800 px (3:2).', 'rays-lead-capture' ); ?>
					</strong>
					<?php
					esc_html_e(
						' JPG, PNG or WebP. Keep important content near the center because the image may be cropped depending on the selected layout and image position.',
						'rays-lead-capture'
					);
					?>
				</p>

				<p class="description">
					<?php
					esc_html_e(
						'For portrait split images, 900 × 1200 px (3:4) works best. For wide hero images, use 1200 × 675 px (16:9). For background images, use at least 1600 × 1000 px.',
						'rays-lead-capture'
					);
					?>
				</p>
			</div>

			<p>
				<label for="rayslead-template-image-alt">
					<strong>
						<?php
						esc_html_e(
							'Alt Text',
							'rays-lead-capture'
						);
						?>
					</strong>
				</label>
			</p>

			<input
				type="text"
				id="rayslead-template-image-alt"
				name="template[media][image_alt]"
				value="<?php echo esc_attr( $image_alt ); ?>"
				class="regular-text"
				data-rayslead-media-alt
			/>

			<p class="description">
				<?php
				esc_html_e(
					'Describe the image for accessibility and visitors using assistive technologies.',
					'rays-lead-capture'
				);
				?>
			</p>

		</div>

		<?php
	}
}
