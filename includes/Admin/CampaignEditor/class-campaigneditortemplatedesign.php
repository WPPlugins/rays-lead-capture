<?php
/**
 * Campaign Editor template layout and theme controls.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\CampaignEditor;

use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Renders campaign-level template layout and theme controls.
 */
final class CampaignEditorTemplateDesign {

	/**
	 * Default campaign template width in pixels.
	 *
	 * @var int
	 */
	private const DEFAULT_TEMPLATE_WIDTH = 680;

	/**
	 * Minimum campaign template width in pixels.
	 *
	 * @var int
	 */
	private const MIN_TEMPLATE_WIDTH = 320;

	/**
	 * Maximum campaign template width in pixels.
	 *
	 * @var int
	 */
	private const MAX_TEMPLATE_WIDTH = 1200;

	/**
	 * Render the Layout tab controls.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render(
		CampaignEditorState $state
	): void {

		$template = $state->get_template();

		if ( null === $template ) {
			return;
		}

		if ( 'graphic-template' === $template->get_layout() ) {
			?>
			<div class="rayslead-card rayslead-template-design">
				<h2>
					<?php esc_html_e( 'Layout Settings', 'rays-lead-capture' ); ?>
				</h2>
				<p class="description">
					<?php
					esc_html_e(
						'This graphics template uses a fixed designer-defined layout. Its structure, artwork positions, and responsive composition are controlled by the template.',
						'rays-lead-capture'
					);
					?>
				</p>
			</div>
			<?php

			return;
		}

		?>
		<div class="rayslead-card rayslead-template-design">

			<h2>
				<?php esc_html_e( 'Layout Settings', 'rays-lead-capture' ); ?>
			</h2>

			<?php
			self::render_layout_fields(
				$state->get_template_design()
			);
			?>

		</div>
		<?php
	}

	/**
	 * Render the theme controls for the Colors tab.
	 *
	 * @param CampaignEditorState $state Current Campaign Editor state.
	 * @return void
	 */
	public static function render_theme(
		CampaignEditorState $state
	): void {

		$template = $state->get_template();

		if ( null === $template ) {
			return;
		}

		if ( 'graphic-template' === $template->get_layout() ) {
			?>
			<div class="rayslead-card rayslead-template-theme">
				<h2>
					<?php esc_html_e( 'Template Styling', 'rays-lead-capture' ); ?>
				</h2>
				<p class="description">
					<?php
					esc_html_e(
						'Colors, typography, ornaments, and artwork are defined by this graphics template so its original design remains intact.',
						'rays-lead-capture'
					);
					?>
				</p>
			</div>
			<?php

			return;
		}

		?>
		<div class="rayslead-card rayslead-template-theme">

			<h2>
				<?php esc_html_e( 'Select Theme', 'rays-lead-capture' ); ?>
			</h2>

			<?php
			self::render_theme_fields(
				$state->get_template_design()
			);
			?>

		</div>
		<?php
	}

	/**
	 * Render layout, image-position, and width controls.
	 *
	 * @param array<array-key, mixed> $design Resolved template design settings.
	 * @return void
	 */
	private static function render_layout_fields(
		array $design
	): void {

		$selected_layout = isset( $design['layout'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['layout'] ) )
			: 'coupon-offer';

		$selected_media_position = isset( $design['media_position'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['media_position'] ) )
			: 'top';

		$template_width = isset( $design['width'] )
			? absint( \RaysLead\Core\InputValue::integer( $design['width'] ) )
			: self::DEFAULT_TEMPLATE_WIDTH;

		$template_width = max(
			self::MIN_TEMPLATE_WIDTH,
			min(
				self::MAX_TEMPLATE_WIDTH,
				$template_width
			)
		);

		$layouts = TemplateManager::layouts()->all();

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

		if ( ! in_array( $selected_layout, $layout_option_ids, true ) ) {
			$selected_layout = 'classic-stack';
		}

		$media_position_labels = array(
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
		<table class="form-table rayslead-template-design-table">
			<tbody>

				<tr>
					<th scope="row">
						<label for="rayslead-template-layout">
							<?php esc_html_e( 'Layout', 'rays-lead-capture' ); ?>
						</label>
					</th>
					<td>
						<select
							id="rayslead-template-layout"
							name="template[design][layout]"
							class="regular-text"
						>
							<?php foreach ( $layout_option_ids as $layout_id ) : ?>
								<?php
								$layout = isset( $layouts[ $layout_id ] )
									? $layouts[ $layout_id ]
									: null;

								if ( null === $layout ) {
									continue;
								}

								$positions = implode(
									',',
									\RaysLead\Core\InputValue::texts( $layout->get_media_positions() )
								);
								?>
								<option
									value="<?php echo esc_attr( $layout_id ); ?>"
									data-media-positions="<?php echo esc_attr( $positions ); ?>"
									data-default-media-position="<?php echo esc_attr( $layout->get_default_media_position() ); ?>"
									<?php selected( $selected_layout, $layout_id ); ?>
								>
									<?php echo esc_html( $layout->get_name() ); ?>
								</option>
							<?php endforeach; ?>
						</select>

						<p class="description">
							<?php
							esc_html_e(
								'Choose the structural composition for this campaign. Content and theme stay unchanged.',
								'rays-lead-capture'
							);
							?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="rayslead-template-media-position">
							<?php esc_html_e( 'Image Position', 'rays-lead-capture' ); ?>
						</label>
					</th>
					<td>
						<select
							id="rayslead-template-media-position"
							name="template[design][media_position]"
							class="regular-text"
						>
							<?php foreach ( $media_position_labels as $position_id => $position_label ) : ?>
								<option
									value="<?php echo esc_attr( $position_id ); ?>"
									<?php selected( $selected_media_position, $position_id ); ?>
								>
									<?php echo esc_html( $position_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>

						<p class="description">
							<?php
							esc_html_e(
								'Only image positions supported by the selected layout are available.',
								'rays-lead-capture'
							);
							?>
						</p>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<label for="rayslead-template-width">
							<?php esc_html_e( 'Template Width', 'rays-lead-capture' ); ?>
						</label>
					</th>
					<td>
						<div class="rayslead-template-width-control">
							<input
								type="number"
								id="rayslead-template-width"
								name="template[design][width]"
								class="small-text"
								value="<?php echo esc_attr( (string) $template_width ); ?>"
								min="<?php echo esc_attr( (string) self::MIN_TEMPLATE_WIDTH ); ?>"
								max="<?php echo esc_attr( (string) self::MAX_TEMPLATE_WIDTH ); ?>"
								step="1"
								inputmode="numeric"
							/>

							<span class="rayslead-template-width-unit">
								<?php esc_html_e( 'px', 'rays-lead-capture' ); ?>
							</span>
						</div>

						<p class="description">
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: Minimum width in pixels, 2: Maximum width in pixels. */
									__(
										'Set the campaign width between %1$dpx and %2$dpx. The campaign remains responsive on smaller screens.',
										'rays-lead-capture'
									),
									self::MIN_TEMPLATE_WIDTH,
									self::MAX_TEMPLATE_WIDTH
								)
							);
							?>
						</p>
					</td>
				</tr>

			</tbody>
		</table>
		<?php
	}

	/**
	 * Render the built-in theme selector.
	 *
	 * @param array<array-key, mixed> $design Resolved template design settings.
	 * @return void
	 */
	private static function render_theme_fields(
		array $design
	): void {

		$selected_style = isset( $design['style'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $design['style'] ) )
			: '';

		$styles           = TemplateManager::styles()->all();
		$available_styles = CampaignEditorStyleAssets::get_available_styles();
		$grouped_styles   = array();

		foreach ( $styles as $style_id => $style ) {
			// Offer only registered themes backed by installed CSS files.
			if ( ! isset( $available_styles[ $style_id ] ) ) {
				continue;
			}

			$category = trim( $style['category'] );

			if ( '' === $category ) {
				$category = __( 'Other', 'rays-lead-capture' );
			}

			if ( ! isset( $grouped_styles[ $category ] ) ) {
				$grouped_styles[ $category ] = array();
			}

			$grouped_styles[ $category ][ $style_id ] = $style;
		}

		uksort(
			$grouped_styles,
			'strnatcasecmp'
		);

		?>
		<?php
		if ( '' !== $selected_style && ! isset( $available_styles[ $selected_style ] ) ) {
			$selected_style = '';
		}

		$selected_definition = '' !== $selected_style
			? TemplateManager::styles()->get( $selected_style )
			: null;

		$selected_name     = __( 'No Theme / Template Default', 'rays-lead-capture' );
		$selected_category = '';

		if ( is_array( $selected_definition ) ) {
			$selected_name = $selected_definition['name'];

			$selected_category = trim( $selected_definition['category'] );
		}
		?>

		<table class="form-table rayslead-template-design-table">
			<tbody>

				<tr>
					<td>
						<p class="description rayslead-template-theme-description">
							<?php
							esc_html_e(
								'Choose a built-in theme for this campaign.',
								'rays-lead-capture'
							);
							?>
						</p>

						<input
							type="hidden"
							id="rayslead-template-style"
							name="template[design][style]"
							value="<?php echo esc_attr( $selected_style ); ?>"
						>

						<div class="rayslead-theme-browser" data-rayslead-theme-browser>

							<div class="rayslead-theme-browser__current">
								<span class="rayslead-theme-browser__current-label">
									<?php esc_html_e( 'Current Theme', 'rays-lead-capture' ); ?>
								</span>
								<strong
									class="rayslead-theme-browser__current-name"
									data-rayslead-theme-current
								>
									<?php echo esc_html( $selected_name ); ?>
								</strong>
							</div>

							<label class="rayslead-theme-browser__search">
								<span class="screen-reader-text">
									<?php esc_html_e( 'Search themes', 'rays-lead-capture' ); ?>
								</span>
								<input
									type="search"
									class="regular-text"
									placeholder="<?php echo esc_attr__( 'Search themes…', 'rays-lead-capture' ); ?>"
									data-rayslead-theme-search
									autocomplete="off"
								>
							</label>

							<div class="rayslead-theme-browser__groups">

								<button
									type="button"
									class="rayslead-theme-option rayslead-theme-option--default<?php echo esc_attr( '' === $selected_style ? ' is-selected' : '' ); ?>"
									data-rayslead-theme-option
									data-style-id=""
									data-style-name="<?php echo esc_attr__( 'No Theme / Template Default', 'rays-lead-capture' ); ?>"
									data-style-category=""
									data-style-badge=""
									data-style-description=""
									aria-pressed="<?php echo esc_attr( '' === $selected_style ? 'true' : 'false' ); ?>"
								>
									<span class="rayslead-theme-option__name">
										<?php esc_html_e( 'No Theme / Template Default', 'rays-lead-capture' ); ?>
									</span>
									<span class="rayslead-theme-option__check" aria-hidden="true">✓</span>
								</button>

								<?php
								$group_index = 0;

								foreach ( $grouped_styles as $category => $category_styles ) :
									++$group_index;

									$group_id = 'rayslead-theme-group-' . $group_index;
									$is_open  = '' !== $selected_category
										&& $selected_category === $category;
									?>
									<section
										class="rayslead-theme-group<?php echo esc_attr( $is_open ? ' is-open' : '' ); ?>"
										data-rayslead-theme-group
										data-theme-category="<?php echo esc_attr( $category ); ?>"
									>
										<button
											type="button"
											class="rayslead-theme-group__toggle"
											aria-expanded="<?php echo esc_attr( $is_open ? 'true' : 'false' ); ?>"
											aria-controls="<?php echo esc_attr( $group_id ); ?>"
											data-rayslead-theme-group-toggle
										>
											<span class="rayslead-theme-group__title">
												<?php echo esc_html( $category ); ?>
											</span>
											<span class="rayslead-theme-group__count">
												<?php echo esc_html( (string) count( $category_styles ) ); ?>
											</span>
											<span class="rayslead-theme-group__chevron" aria-hidden="true"></span>
										</button>

										<div
											id="<?php echo esc_attr( $group_id ); ?>"
											class="rayslead-theme-group__panel"
											data-rayslead-theme-group-panel
											<?php echo esc_attr( $is_open ? '' : 'hidden' ); ?>
										>
											<?php foreach ( $category_styles as $style_id => $style ) : ?>
												<?php
												$style_name = $style['name'];

												$style_badge = sanitize_key( $style['badge'] );

												$style_description = $style['description'];

												$is_selected = $selected_style === $style_id;
												?>
												<button
													type="button"
													class="rayslead-theme-option<?php echo esc_attr( $is_selected ? ' is-selected' : '' ); ?>"
													data-rayslead-theme-option
													data-style-id="<?php echo esc_attr( $style_id ); ?>"
													data-style-name="<?php echo esc_attr( $style_name ); ?>"
													data-style-category="<?php echo esc_attr( $category ); ?>"
													data-style-badge="<?php echo esc_attr( $style_badge ); ?>"
													data-style-description="<?php echo esc_attr( $style_description ); ?>"
													aria-pressed="<?php echo esc_attr( $is_selected ? 'true' : 'false' ); ?>"
												>
													<span class="rayslead-theme-option__name">
														<?php echo esc_html( $style_name ); ?>
													</span>
													<span class="rayslead-theme-option__check" aria-hidden="true">✓</span>
												</button>
											<?php endforeach; ?>
										</div>
									</section>
								<?php endforeach; ?>
							</div>

							<p class="rayslead-theme-browser__empty" data-rayslead-theme-empty hidden>
								<?php esc_html_e( 'No themes match your search.', 'rays-lead-capture' ); ?>
							</p>

						</div>

						<?php
						self::render_selected_style_summary(
							is_array( $selected_definition )
								? $selected_definition
								: array()
						);
						?>

					</td>
				</tr>

			</tbody>
		</table>
		<?php
	}

	/**
	 * Render metadata for the currently selected template theme.
	 *
	 * @param array<array-key, mixed> $style Registered theme definition.
	 * @return void
	 */
	private static function render_selected_style_summary(
		array $style
	): void {

		$name = isset( $style['name'] )
			? \RaysLead\Core\InputValue::text( $style['name'] )
			: '';

		$category = isset( $style['category'] )
			? \RaysLead\Core\InputValue::text( $style['category'] )
			: '';

		$badge = isset( $style['badge'] )
			? sanitize_key( \RaysLead\Core\InputValue::text( $style['badge'] ) )
			: '';

		$description = isset( $style['description'] )
			? \RaysLead\Core\InputValue::text( $style['description'] )
			: '';

		$has_summary = '' !== $name
			|| '' !== $category
			|| '' !== $badge
			|| '' !== $description;

		?>
		<div
			class="rayslead-selected-style-summary"
			data-rayslead-selected-style-summary
			<?php echo esc_attr( $has_summary ? '' : 'hidden' ); ?>
		>
			<strong
				class="rayslead-selected-style-name"
				data-rayslead-selected-style-name
				<?php echo esc_attr( '' !== $name ? '' : 'hidden' ); ?>
			>
				<?php echo esc_html( $name ); ?>
			</strong>

			<p
				class="rayslead-selected-style-meta"
				data-rayslead-selected-style-meta
				<?php echo esc_attr( ( '' !== $category || '' !== $badge ) ? '' : 'hidden' ); ?>
			>
				<?php
				$meta = array();

				if ( '' !== $category ) {
					$meta[] = $category;
				}

				if ( '' !== $badge ) {
					$meta[] = ucfirst( $badge );
				}

				echo esc_html(
					implode(
						' • ',
						$meta
					)
				);
				?>
			</p>

			<p
				class="description rayslead-selected-style-description"
				data-rayslead-selected-style-description
				<?php echo esc_attr( '' !== $description ? '' : 'hidden' ); ?>
			>
				<?php echo esc_html( $description ); ?>
			</p>
		</div>
		<?php
	}
}
