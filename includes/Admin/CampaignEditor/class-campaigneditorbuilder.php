<?php
/**
 * Campaign Editor builder.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Templates\TemplateManager;
defined( 'ABSPATH' ) || exit;
/**
 * Coordinates the fullscreen Campaign Editor builder interface.
 * The builder is responsible only for arranging the editor workflow into
 * sequential steps. Individual editor responsibilities remain isolated in
 * their dedicated section classes.
 */
final class CampaignEditorBuilder {
	/**
	 * Render the fullscreen Campaign Builder.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {
		/*
		 * Determine whether the selected template contains an image.
		 *
		 * The Media step remains part of the builder even when a particular
		 * template does not use an image. In that case the step explains that
		 * the selected template has no configurable media.
		 */
		$template_has_image = $state->template_has_image();
		?>







		<div



			class="rayslead-campaign-builder"



			data-rayslead-campaign-builder



		>







			<?php
			/*
			 * Render the persistent Campaign Editor header.
			 *
			 * The header contains the campaign name and primary save action and
			 * remains visible above the complete builder workflow.
			 */
			CampaignEditorHeader::render(
				$state
			);
			?>







			<div class="rayslead-builder-navigation">







				<div class="rayslead-builder-navigation-inner">







					<nav



						class="rayslead-builder-steps"



						aria-label="<?php esc_attr_e( 'Campaign Builder Steps', 'rays-lead-capture' ); ?>"



					>







						<?php
						/*
						 * Render the sequential Campaign Builder workflow.
						 *
						 * Every navigation button identifies its matching panel
						 * through the data-rayslead-builder-step attribute.
						 */
						self::render_step_button(
							'template',
							__( 'Template', 'rays-lead-capture' ),
							1,
							true
						);
						self::render_step_button(
							'content',
							__( 'Content', 'rays-lead-capture' ),
							2
						);
						self::render_step_button(
							'media',
							__( 'Media', 'rays-lead-capture' ),
							3
						);
						self::render_step_button(
							'colors',
							__( 'Select Theme', 'rays-lead-capture' ),
							4
						);
						self::render_step_button(
							'settings',
							__( 'Settings', 'rays-lead-capture' ),
							5
						);
						self::render_step_button(
							'review',
							__( 'Review', 'rays-lead-capture' ),
							6
						);
						?>







					</nav>







					<?php
					/*
					 * Render preview-device controls in the primary navigation.
					 *
					 * These controls previously lived in a separate Live Preview
					 * toolbar. Moving them here gives the campaign preview more
					 * vertical space while keeping device switching permanently
					 * accessible.
					 */
					?>



					<div



						class="rayslead-preview-device-switcher rayslead-builder-device-switcher"



						aria-label="<?php esc_attr_e( 'Preview Device', 'rays-lead-capture' ); ?>"



					>







						<button



							type="button"



							class="button is-active"



							data-rayslead-preview-device="desktop"



							aria-pressed="true"



						>



							<?php

							esc_html_e(
								'Desktop',
								'rays-lead-capture'
							);
							?>



						</button>







						<button



							type="button"



							class="button"



							data-rayslead-preview-device="tablet"



							aria-pressed="false"



						>



							<?php

							esc_html_e(
								'Tablet',
								'rays-lead-capture'
							);
							?>



						</button>







						<button



							type="button"



							class="button"



							data-rayslead-preview-device="mobile"



							aria-pressed="false"



						>



							<?php

							esc_html_e(
								'Mobile',
								'rays-lead-capture'
							);
							?>



						</button>







					</div>







				</div>







			</div>







			<div class="rayslead-builder-workspace">







				<div class="rayslead-builder-controls">







					<?php
					/*
					 * Step 1: Template.
					 *
					 * The full Template Library selector will be connected to
					 * this panel later. The current template is shown now so the
					 * builder maintains a complete first workflow step.
					 */
					self::render_template_step(
						$state
					);

					/*
					 * Step 2: Content.
					 *
					 * Reuse the existing template content editor rather than
					 * duplicating any field-rendering logic in the builder.
					 */
					self::render_step_start(
						'content'
					);
					CampaignEditorTemplateContent::render(
						$state
					);
					self::render_step_end();

					/*
					 * Step 3: Media.
					 *
					 * Media controls are rendered only when the selected master
					 * template declares an image component.
					 */
					self::render_step_start(
						'media'
					);
					CampaignEditorTemplateMedia::render(
						$state
					);
					self::render_media_display_controls(
						$state
					);
					self::render_step_end();

					/*
					 * Step 4: Colors.
					 *
					 * The structural step exists now so color customization can
					 * be introduced without changing the builder workflow.
					 */
					self::render_colors_step(
						$state
					);

					/*
					 * Step 5: Settings.
					 *
					 * General campaign behavior remains isolated in its existing
					 * CampaignEditorCampaignDetails renderer.
					 */
					self::render_step_start(
						'settings'
					);
					CampaignEditorCampaignDetails::render(
						$state
					);

					/*
					 * Place advanced and future capabilities beside the settings
					 * to which they logically belong instead of maintaining a
					 * separate Pro Features slide.
					 */
					self::render_contextual_pro_settings();
					self::render_step_end();

					/*
					 * Step 6: Review.
					 *
					 * Provide a concise campaign summary before final saving or
					 * publication.
					 */
					self::render_review_step(
						$state
					);
					?>







				</div>







				<div class="rayslead-builder-preview">







					<?php
					/*
					 * The separate Live Preview header has intentionally been
					 * removed.
					 *
					 * Device controls now live in the main builder navigation,
					 * allowing this entire pane to be dedicated to the rendered
					 * campaign preview.
					 */
					?>







					<div



						class="rayslead-builder-preview-canvas"



						data-rayslead-preview-canvas



						data-rayslead-preview-device="desktop"



					>







						<?php
						/*
						 * Render the current campaign through the shared RAYSLEAD
						 * template rendering architecture.
						 *
						 * CampaignEditorPreview uses the same TemplateRenderer
						 * that powers normal campaign rendering.
						 */
						CampaignEditorPreview::render(
							$state
						);
						?>







					</div>







				</div>







			</div>







			<div class="rayslead-builder-footer">







				<button



					type="button"



					class="button rayslead-builder-back"



					data-rayslead-builder-back



					disabled



				>



					<?php

					esc_html_e(
						'Back',
						'rays-lead-capture'
					);
					?>



				</button>







				<div class="rayslead-builder-footer-actions">



				



					<button



						type="button"



						class="button rayslead-builder-preview-open"



						data-rayslead-builder-preview-open



					>



						<?php

						esc_html_e(
							'Preview',
							'rays-lead-capture'
						);
						?>



					</button>



				



					<button



						type="submit"



						name="rayslead-save-campaign"



						class="button"



					>



						<?php

						esc_html_e(
							'Save Campaign',
							'rays-lead-capture'
						);
						?>



					</button>



				



					<button



						type="button"



						class="button button-primary rayslead-builder-next"



						data-rayslead-builder-next



					>



						<?php

						esc_html_e(
							'Next',
							'rays-lead-capture'
						);
						?>



					</button>



				



				</div>







					</div>







					<div



						class="rayslead-builder-preview-modal"



						data-rayslead-builder-preview-modal



						role="dialog"



						aria-modal="true"



						aria-label="<?php esc_attr_e( 'Campaign Preview', 'rays-lead-capture' ); ?>"



						aria-hidden="true"



						hidden



					>



					



						<div



							class="rayslead-builder-preview-modal-backdrop"



							data-rayslead-builder-preview-modal-backdrop



						></div>



					



						<button



							type="button"



							class="rayslead-builder-preview-modal-close"



							data-rayslead-builder-preview-close



							aria-label="<?php esc_attr_e( 'Close Preview', 'rays-lead-capture' ); ?>"



						>



							<span aria-hidden="true">&times;</span>



						</button>



					



						<div



							class="rayslead-builder-preview-modal-content"



							data-rayslead-builder-preview-modal-content



						></div>



					



					</div>



			



				</div>



			



				<?php
	}
	/**
	 * Render a builder step navigation button.
	 *
	 * @param string $step       Step identifier.
	 * @param string $label      Step label.
	 * @param int    $number     Step number.
	 * @param bool   $is_current Whether this is the initial current step.
	 * @return void
	 */
	private static function render_step_button(
		string $step,
		string $label,
		int $number,
		bool $is_current = false
	): void {
		?>







		<button



			type="button"



			class="rayslead-builder-step-button<?php echo esc_attr( $is_current ? ' is-active' : '' ); ?>"



			data-rayslead-builder-step="<?php echo esc_attr( $step ); ?>"



			aria-current="<?php echo esc_attr( $is_current ? 'step' : 'false' ); ?>"



		>







			<span class="rayslead-builder-step-number">



				<?php echo esc_html( (string) $number ); ?>



			</span>







			<span class="rayslead-builder-step-label">



				<?php echo esc_html( $label ); ?>



			</span>







		</button>







		<?php
	}
	/**
	 * Open a Campaign Builder step panel.
	 *
	 * @param string $step Step identifier.
	 * @return void
	 */
	private static function render_step_start(
		string $step
	): void {
		?>







		<section



			class="rayslead-builder-panel"



			data-rayslead-builder-panel="<?php echo esc_attr( $step ); ?>"



			hidden



		>







		<?php
	}
	/**
	 * Close a Campaign Builder step panel.
	 *
	 * @return void
	 */
	private static function render_step_end(): void {
		?>







		</section>







		<?php
	}
	/**
	 * Render the Template step.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	private static function render_template_step(
		CampaignEditorState $state
	): void {
		$template = $state->get_template();
		?>







		<section



			class="rayslead-builder-panel is-active"



			data-rayslead-builder-panel="template"



		>







			<div class="rayslead-card rayslead-builder-template-step">







				<h2>



					<?php

					esc_html_e(
						'Template',
						'rays-lead-capture'
					);
					?>



				</h2>







				<?php if ( null !== $template ) : ?>







					<p>



						<strong>



							<?php echo esc_html( $template->get_name() ); ?>



						</strong>



					</p>







					<p class="description">



						<?php

						esc_html_e(
							'This is the master template currently selected for the campaign.',
							'rays-lead-capture'
						);
						?>



					</p>







				<?php else : ?>







					<p>



						<?php

						esc_html_e(
							'No master template is currently selected.',
							'rays-lead-capture'
						);
						?>



					</p>







				<?php endif; ?>







			</div>

			<?php if ( null !== $template ) : ?>
				<?php
				$design            = $state->get_template_design();
				$selected_layout   = isset( $design['layout'] ) ? sanitize_key( \RaysLead\Core\InputValue::text( $design['layout'] ) ) : 'classic-stack';
				$layout_option_ids = array(
					'classic-stack',
					'centered-stack',
					'split-left',
					'split-right',
					'features-left',
					'features-right',
					'feature-showcase',
					'offer-hero',
					'header-lower-split',
					'form-split',
				);
				$layouts           = TemplateManager::layouts()->all();
				if ( ! in_array( $selected_layout, $layout_option_ids, true ) ) {
					$selected_layout = 'classic-stack';
				}
				?>

				<div class="rayslead-card rayslead-builder-layout-options">
					<div class="rayslead-layout-options-heading">
						<h2><?php esc_html_e( 'Layout Style', 'rays-lead-capture' ); ?></h2>
						<span
							class="dashicons dashicons-editor-help rayslead-layout-help-icon"
							title="<?php esc_attr_e( 'Choose how the existing campaign elements are arranged. Your content and selected theme remain unchanged.', 'rays-lead-capture' ); ?>"
							aria-hidden="true"
						></span>
					</div>

					<p class="description">
						<?php esc_html_e( 'Select a layout to rearrange the campaign structure.', 'rays-lead-capture' ); ?>
					</p>

					<select
						id="rayslead-template-layout"
						name="template[design][layout]"
						class="rayslead-layout-source-select"
						aria-label="<?php esc_attr_e( 'Campaign layout', 'rays-lead-capture' ); ?>"
					>
						<?php foreach ( $layout_option_ids as $layout_id ) : ?>
							<?php
							$layout = isset( $layouts[ $layout_id ] )
								? $layouts[ $layout_id ]
								: null;
							if ( null === $layout ) {
								continue;
							}
							?>
							<option
								value="<?php echo esc_attr( $layout_id ); ?>"
								data-media-positions="<?php echo esc_attr( implode( ',', \RaysLead\Core\InputValue::texts( $layout->get_media_positions() ) ) ); ?>"
								data-default-media-position="<?php echo esc_attr( $layout->get_default_media_position() ); ?>"
								<?php selected( $selected_layout, $layout_id ); ?>
							>
								<?php echo esc_html( $layout->get_name() ); ?>
							</option>
						<?php endforeach; ?>
					</select>

					<div
						class="rayslead-layout-option-grid"
						data-rayslead-layout-options
						role="radiogroup"
						aria-label="<?php esc_attr_e( 'Layout Style', 'rays-lead-capture' ); ?>"
					>
						<?php foreach ( $layout_option_ids as $layout_id ) : ?>
							<?php
							$layout = isset( $layouts[ $layout_id ] )
								? $layouts[ $layout_id ]
								: null;
							if ( null === $layout ) {
								continue;
							}
							$is_selected = $selected_layout === $layout_id;
							?>
							<button
								type="button"
								class="rayslead-layout-option<?php echo esc_attr( $is_selected ? ' is-selected' : '' ); ?>"
								data-rayslead-layout-option="<?php echo esc_attr( $layout_id ); ?>"
								role="radio"
								aria-checked="<?php echo esc_attr( $is_selected ? 'true' : 'false' ); ?>"
								aria-pressed="<?php echo esc_attr( $is_selected ? 'true' : 'false' ); ?>"
							>
								<span
									class="rayslead-layout-option-preview rayslead-layout-option-preview--<?php echo esc_attr( $layout_id ); ?>"
									aria-hidden="true"
								>
									<span class="rayslead-layout-mini rayslead-layout-mini--headline"></span>
									<span class="rayslead-layout-mini rayslead-layout-mini--body"></span>
									<span class="rayslead-layout-mini rayslead-layout-mini--features"></span>
									<span class="rayslead-layout-mini rayslead-layout-mini--offer"></span>
									<span class="rayslead-layout-mini rayslead-layout-mini--cta"></span>
									<span class="rayslead-layout-mini rayslead-layout-mini--form"></span>
								</span>

								<span class="rayslead-layout-option-label">
									<?php echo esc_html( $layout->get_name() ); ?>
								</span>

								<span class="rayslead-layout-option-radio" aria-hidden="true">
									<span></span>
								</span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>








		</section>







		<?php
	}
	/**
	 * Render the Colors step.
	 * The color architecture will be connected here without changing the
	 * overall Campaign Builder workflow.
	 *
	 * @return void
	 */
	/**
	 * Render media-position and campaign-width controls.
	 *
	 * The structural layout is fixed by the master template. These two
	 * presentation controls remain editable because they do not change the
	 * template's underlying layout family.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 *
	 * @return void
	 */
	private static function render_media_display_controls(
		CampaignEditorState $state
	): void {
		$design              = $state->get_template_design();
		$media_position      = isset( $design['media_position'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['media_position'] ) )
			: 'top';
		$template_width      = isset( $design['width'] )
			? absint( \RaysLead\Core\InputValue::integer( $design['width'] ) )
			: 680;
		$layout_id           = isset( $design['layout'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['layout'] ) )
			: 'coupon-offer';
		$layout              = TemplateManager::layouts()->get(
			$layout_id
		);
		$supported_positions = null !== $layout
			? $layout->get_media_positions()
			: array( 'top', 'none' );
		$default_position    = null !== $layout
			? $layout->get_default_media_position()
			: 'top';
		if ( ! in_array( $media_position, $supported_positions, true ) ) {
			$media_position = $default_position;
		}
		$position_labels = array(
			'top'                   => __( 'Top', 'rays-lead-capture' ),
			'bottom'                => __( 'Bottom', 'rays-lead-capture' ),
			'left-column'           => __( 'Left Column', 'rays-lead-capture' ),
			'right-column'          => __( 'Right Column', 'rays-lead-capture' ),
			'above-content'         => __( 'Above Content', 'rays-lead-capture' ),
			'between-content-offer' => __( 'Between Content & Offer', 'rays-lead-capture' ),
			'right-content'         => __( 'Right Content', 'rays-lead-capture' ),
			'left-content'          => __( 'Left Content', 'rays-lead-capture' ),
			'above-features'        => __( 'Above Features', 'rays-lead-capture' ),
			'below-features'        => __( 'Below Features', 'rays-lead-capture' ),
			'above-offer'           => __( 'Above Offer', 'rays-lead-capture' ),
			'below-offer'           => __( 'Below Offer', 'rays-lead-capture' ),
			'lower-left'            => __( 'Lower Left', 'rays-lead-capture' ),
			'lower-right'           => __( 'Lower Right', 'rays-lead-capture' ),
			'content-side'          => __( 'Content Side', 'rays-lead-capture' ),
			'background'            => __( 'Background', 'rays-lead-capture' ),
			'none'                  => __( 'No Image', 'rays-lead-capture' ),
		);
		?>
		<div class="rayslead-card rayslead-builder-media-display-controls">

			

			<div class="rayslead-builder-field">
				<label for="rayslead-template-media-position">
					<?php esc_html_e( 'Image Position', 'rays-lead-capture' ); ?>
				</label>

				<select
					id="rayslead-template-media-position"
					name="template[design][media_position]"
				>
					<?php foreach ( $position_labels as $position_value => $position_label ) : ?>
						<option
							value="<?php echo esc_attr( $position_value ); ?>"
							<?php selected( $media_position, $position_value ); ?>
						>
							<?php echo esc_html( $position_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>

				<p class="description">
					<?php esc_html_e( 'Only image positions supported by this template are shown.', 'rays-lead-capture' ); ?>
				</p>
			</div>

			<div class="rayslead-builder-field">
				<label for="rayslead-template-width">
					<?php esc_html_e( 'Template Width', 'rays-lead-capture' ); ?>
				</label>

				<input
					id="rayslead-template-width"
					name="template[design][width]"
					type="number"
					min="320"
					max="1200"
					step="1"
					value="<?php echo esc_attr( (string) $template_width ); ?>"
				>

				<span class="rayslead-builder-unit">px</span>

				<p class="description">
					<?php esc_html_e( 'Set the campaign width between 320px and 1200px. The campaign remains responsive on smaller screens.', 'rays-lead-capture' ); ?>
				</p>
			</div>

		</div>
		<?php
	}
	/**
	 * Render the campaign color customization step.
	 *
	 * @param CampaignEditorState $state Current Campaign Builder state.
	 *
	 * @return void
	 */
	private static function render_colors_step(
		CampaignEditorState $state
	): void {
		?>







		<section



			class="rayslead-builder-panel"



			data-rayslead-builder-panel="colors"



			hidden



		>







			<?php

			CampaignEditorTemplateDesign::render_theme(
				$state
			);
			?>







			<div class="rayslead-card rayslead-builder-colors-step">







				<h2>



					<?php

					esc_html_e(
						'Colors',
						'rays-lead-capture'
					);
					?>



				</h2>







				<p class="description">



					<?php

					esc_html_e(
						'Campaign-level color customization will be managed from this step.',
						'rays-lead-capture'
					);
					?>



				</p>







				<div



					class="rayslead-builder-color-controls"



					data-rayslead-color-controls



				></div>







				<?php
				/*
				 * Contextual advanced color capabilities are shown here instead
				 * of being isolated in a separate Pro Features section.
				 */
				?>



				<div class="rayslead-builder-pro-options">







					<h3>



						<?php

						esc_html_e(
							'Advanced Color Options',
							'rays-lead-capture'
						);
						?>



					</h3>







					<div



						class="rayslead-pro-option"



						aria-disabled="true"



					>







						<span>



							<?php

							esc_html_e(
								'Gradient Builder',
								'rays-lead-capture'
							);
							?>



						</span>







						<span class="rayslead-pro-badge">



							<?php

							esc_html_e(
								'Pro',
								'rays-lead-capture'
							);
							?>



						</span>







					</div>







					<div



						class="rayslead-pro-option"



						aria-disabled="true"



					>







						<span>



							<?php

							esc_html_e(
								'Per-Component Colors',
								'rays-lead-capture'
							);
							?>



						</span>







						<span class="rayslead-pro-badge">



							<?php

							esc_html_e(
								'Pro',
								'rays-lead-capture'
							);
							?>



						</span>







					</div>







				</div>







			</div>







		</section>







		<?php
	}
	/**
	 * Render contextual advanced campaign settings.
	 * These disabled controls replace the former standalone Pro Features
	 * section and place additional capabilities where users expect them.
	 *
	 * @return void
	 */
	private static function render_contextual_pro_settings(): void {
		?>







		<div class="rayslead-card rayslead-contextual-pro-settings">







			<h2>



				<?php

				esc_html_e(
					'Advanced Campaign Options',
					'rays-lead-capture'
				);
				?>



			</h2>







			<div class="rayslead-builder-pro-options">







				<?php
				/*
				 * Render advanced trigger and targeting capabilities as disabled
				 * informational options.
				 */
				self::render_pro_option(
					__( 'Exit Intent Trigger', 'rays-lead-capture' )
				);
				self::render_pro_option(
					__( 'Scroll Percentage Trigger', 'rays-lead-capture' )
				);
				self::render_pro_option(
					__( 'Inactivity Timer', 'rays-lead-capture' )
				);
				self::render_pro_option(
					__( 'Click Trigger', 'rays-lead-capture' )
				);
				self::render_pro_option(
					__( 'Specific Page Targeting', 'rays-lead-capture' )
				);
				self::render_pro_option(
					__( 'Device Targeting', 'rays-lead-capture' )
				);
				self::render_pro_option(
					__( 'Referrer Targeting', 'rays-lead-capture' )
				);
				?>







			</div>







		</div>







		<?php
	}
	/**
	 * Render a disabled contextual Pro option.
	 *
	 * @param string $label Option label.
	 * @return void
	 */
	private static function render_pro_option(
		string $label
	): void {
		?>







		<div



			class="rayslead-pro-option"



			aria-disabled="true"



		>







			<span>



				<?php echo esc_html( $label ); ?>



			</span>







			<span class="rayslead-pro-badge">



				<?php

				esc_html_e(
					'Pro',
					'rays-lead-capture'
				);
				?>



			</span>







		</div>







		<?php
	}
	/**
	 * Render the Review step.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	private static function render_review_step(
		CampaignEditorState $state
	): void {
		$template   = $state->get_template();
		$design     = $state->get_template_design();
		$style_name = '';

		/*
		 * Resolve the human-readable name of the currently selected style.
		 */
		if ( ! empty( $design['style'] ) ) {
			$style = TemplateManager::styles()->get(
				sanitize_key(
					\RaysLead\Core\InputValue::text(
						$design['style']
					)
				)
			);
			if (
				null !== $style
				&& ! empty( $style['name'] )
			) {
				$style_name = (string) $style['name'];
			}
		}
		?>







		<section



			class="rayslead-builder-panel"



			data-rayslead-builder-panel="review"



			hidden



		>







			<div class="rayslead-card rayslead-builder-review">







				<h2>



					<?php

					esc_html_e(
						'Review Campaign',
						'rays-lead-capture'
					);
					?>



				</h2>







				<dl class="rayslead-builder-review-list">







					<dt>



						<?php

						esc_html_e(
							'Campaign',
							'rays-lead-capture'
						);
						?>



					</dt>







					<dd>



						<?php echo esc_html( $state->get_name() ); ?>



					</dd>







					<dt>



						<?php

						esc_html_e(
							'Display Type',
							'rays-lead-capture'
						);
						?>



					</dt>







					<dd>



						<?php echo esc_html( ucfirst( $state->get_display_type() ) ); ?>



					</dd>







					<dt>



						<?php

						esc_html_e(
							'Template',
							'rays-lead-capture'
						);
						?>



					</dt>







					<dd>



						<?php

						echo esc_html(
							null !== $template
								? $template->get_name()
								: __( 'None', 'rays-lead-capture' )
						);
						?>



					</dd>







					<dt>



						<?php

						esc_html_e(
							'Style',
							'rays-lead-capture'
						);
						?>



					</dt>







					<dd>



						<?php

						echo esc_html(
							'' !== $style_name
								? $style_name
								: __( 'Template Default', 'rays-lead-capture' )
						);
						?>



					</dd>







					<dt>



						<?php

						esc_html_e(
							'Status',
							'rays-lead-capture'
						);
						?>



					</dt>







					<dd>



						<?php echo esc_html( ucfirst( $state->get_status() ) ); ?>



					</dd>







				</dl>







			</div>







		</section>







		<?php
	}
}
