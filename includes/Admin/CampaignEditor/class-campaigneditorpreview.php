<?php
/**
 * Campaign Editor preview.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the current campaign template inside the Campaign Builder preview.
 * The preview deliberately uses the same TemplateRenderer used by the
 * template system rather than maintaining separate preview-specific markup.
 * This keeps the Campaign Editor representation aligned with the actual
 * rendered campaign.
 */
final class CampaignEditorPreview {

	/**
	 * Render the Campaign Builder preview.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {

		$template = $state->get_template();

		/*
		 * A campaign without a valid master template cannot yet be rendered.

		 *

		 * The empty state remains inside the preview canvas so the overall

		 * Campaign Builder layout does not change while selecting a template.

		 */

		if ( null === $template ) {

			self::render_empty_state();

			return;

		}

		$campaign_type = sanitize_key(
			$state->get_display_type()
		);

		/*
		 * Build the campaign-level overrides consumed by TemplateRenderer.

		 *

		 * CampaignEditorState has already resolved master defaults together

		 * with stored campaign overrides. Supplying those resolved values

		 * gives the preview the exact state currently represented by the

		 * Campaign Editor.

		 */

		$overrides = self::build_overrides(
			$state
		);

		/*
		 * Render through the shared RAYSLEAD template rendering architecture.

		 *

		 * No preview-specific template HTML is generated in this class.

		 */

		$preview_html = TemplateManager::renderer()->render(
			$template,
			$campaign_type,
			$overrides
		);

		/*
		 * Prevent a rendered lead form from becoming a nested form inside the
		 * Campaign Editor save form. Nested forms can cause the browser to
		 * terminate the editor form before the Save Campaign button.
		 */
		$preview_html = self::prepare_preview_html(
			$preview_html
		);

		/*
		 * A renderer may legitimately return an empty string when a template

		 * no longer supports the selected campaign type or its layout cannot

		 * be resolved.

		 */

		if ( '' === trim( $preview_html ) ) {

			self::render_unavailable_state();

			return;

		}

		$design = $state->get_template_design();

		$style_id = isset( $design['style'] )

			? sanitize_key(
				\RaysLead\Core\InputValue::text(
					$design['style']
				)
			)

			: '';

		/*
		 * Provide stable data attributes for the live-preview JavaScript.

		 *

		 * These attributes allow future content, media, style, color, and

		 * responsive-preview modules to identify the currently rendered

		 * template without inspecting the internal template markup.

		 */

		?>



		<div

			class="rayslead-campaign-preview"

			data-rayslead-campaign-preview

			data-rayslead-template-id="<?php echo esc_attr( $state->get_template_id() ); ?>"

			data-rayslead-campaign-type="<?php echo esc_attr( $campaign_type ); ?>"

			data-rayslead-style="<?php echo esc_attr( $style_id ); ?>"

		>



			<div

				class="rayslead-campaign-preview-stage"

				data-rayslead-preview-stage

			>



				<?php
				/*
				 * TemplateRenderer returns trusted plugin-generated HTML.

				 *

				 * Individual layout and component renderers are responsible

				 * for escaping dynamic values at the point where their HTML

				 * is generated. Escaping the complete result here would

				 * destroy the rendered template structure.

				 */

				echo wp_kses( $preview_html, \RaysLead\Frontend\FormShortcodeRenderer::allowed_form_html() );

				?>



			</div>



		</div>



		<?php
	}

	/**
	 * Prepare rendered campaign HTML for safe use inside the editor form.
	 *
	 * Form wrappers are converted to non-form containers while retaining their
	 * visual classes and attributes. Form controls are disabled so preview
	 * fields cannot be submitted as Campaign Editor values.
	 *
	 * @param string $html Rendered campaign HTML.
	 *
	 * @return string
	 */
	private static function prepare_preview_html(
		string $html
	): string {

		if ( '' === $html ) {
			return '';
		}

		$converted = preg_replace_callback(
			'/<form\\b([^>]*)>/i',
			static function ( array $matches ): string {
				return '<div' . $matches[1] . ' data-rayslead-preview-form="true">';
			},
			$html
		);

		if ( is_string( $converted ) ) {
			$html = $converted;
		}

		$converted = preg_replace(
			'/<\\/form\\s*>/i',
			'</div>',
			$html
		);

		if ( is_string( $converted ) ) {
			$html = $converted;
		}

		$converted = preg_replace_callback(
			'/<(input|select|textarea|button)\\b([^>]*)>/i',
			static function ( array $matches ): string {

				$attributes = $matches[2];

				/*
				 * Disabled preview buttons inherit WordPress admin's
				 * disabled-button opacity, washing out every theme's CTA.
				 * The inert attribute prevents interaction without changing
				 * the button's enabled visual state.
				 */
				if ( 'button' === strtolower( $matches[1] ) ) {
					$cleaned = preg_replace(
						'/\\sdisabled(?:\\s*=\\s*(?:"[^"]*"|\'[^\']*\'|[^\\s>]+))?/i',
						'',
						$attributes
					);
					if ( is_string( $cleaned ) ) {
						$attributes = $cleaned;
					}

					if ( ! preg_match( '/\\sinert(?:\\s|=|$)/i', $attributes ) ) {
						$attributes .= ' inert';
					}
				} elseif ( 1 !== preg_match( '/\\sdisabled(?:\\s|=|$)/i', $attributes ) ) {
					$attributes .= ' disabled';
				}

				return '<' . $matches[1] . $attributes . '>';
			},
			$html
		);

		return is_string( $converted ) ? $converted : $html;
	}

	/**
	 * Build template overrides for the Campaign Editor preview.
	 * The preview receives the same three customization layers currently
	 * managed by the Campaign Builder:
	 * - editable template content;
	 * - campaign-level media;
	 * - campaign-level design.
	 * Additional layers such as color customization can be added here later
	 * without changing TemplateRenderer's public API.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return array<array-key, mixed>
	 */
	private static function build_overrides(
		CampaignEditorState $state
	): array {

		$overrides = array(
			'content' => $state->get_template_content(),
			'design'  => $state->get_template_design(),
			'form'    => array(
				'shortcode' => $state->get_shortcode(),
			),
		);

		/*
		 * Include media overrides only when the selected template actually

		 * declares an image component.

		 *

		 * This keeps the renderer input minimal for templates that do not

		 * support configurable campaign media.

		 */

		if ( $state->template_has_image() ) {

			$overrides['media'] = $state->get_template_media();

		}

		return $overrides;
	}

	/**
	 * Render the preview empty state.
	 *
	 * @return void
	 */
	private static function render_empty_state(): void {

		?>



		<div class="rayslead-builder-preview-empty">



			<div>



				<strong>

					<?php

					esc_html_e(
						'Select a Template',
						'rays-lead-capture'
					);

					?>

				</strong>



				<p>

					<?php

					esc_html_e(
						'Choose a template to begin building and previewing your campaign.',
						'rays-lead-capture'
					);

					?>

				</p>



			</div>



		</div>



		<?php
	}

	/**
	 * Render the state used when the selected template cannot be rendered.
	 * This is intentionally different from the no-template state because it
	 * indicates that a template relationship exists but the renderer could
	 * not produce campaign markup.
	 *
	 * @return void
	 */
	private static function render_unavailable_state(): void {

		?>



		<div class="rayslead-builder-preview-empty">



			<div>



				<strong>

					<?php

					esc_html_e(
						'Preview Unavailable',
						'rays-lead-capture'
					);

					?>

				</strong>



				<p>

					<?php

					esc_html_e(
						'The selected template could not be rendered for the current campaign type.',
						'rays-lead-capture'
					);

					?>

				</p>



			</div>



		</div>



		<?php
	}
}
