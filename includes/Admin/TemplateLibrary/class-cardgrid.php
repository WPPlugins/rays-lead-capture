<?php
/**
 * Template Library card grid.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\TemplateLibrary;

defined( 'ABSPATH' ) || exit;

/**
 * Renders lightweight Template Library catalogue cards.
 */
final class CardGrid {

	/**
	 * Render a grid of template cards.
	 *
	 * @param array<array-key, mixed> $items         Catalogue items.
	 * @param string                  $campaign_type Selected campaign type.
	 * @return void
	 */
	public static function render(
		array $items,
		string $campaign_type
	): void {

		?>
		<div
			class="rayslead-template-library-grid"
			data-rayslead-template-library-grid
		>
			<?php foreach ( $items as $item ) : ?>
				<?php
				self::render_card(
					\RaysLead\Core\InputValue::arr( $item ),
					$campaign_type
				);
				?>
			<?php endforeach; ?>
		</div>

		<div
			class="rayslead-builder-preview-modal"
			data-rayslead-template-preview-modal
			role="dialog"
			aria-modal="true"
			aria-label="<?php esc_attr_e( 'Template Preview', 'rays-lead-capture' ); ?>"
			aria-hidden="true"
			hidden
		>
			<div
				class="rayslead-builder-preview-modal-backdrop"
				data-rayslead-template-preview-close
			></div>

			<button
				type="button"
				class="rayslead-builder-preview-modal-close"
				data-rayslead-template-preview-close
				aria-label="<?php esc_attr_e( 'Close Preview', 'rays-lead-capture' ); ?>"
			>
				<span aria-hidden="true">&times;</span>
			</button>

			<div class="rayslead-builder-preview-modal-content">
				<iframe
					class="rayslead-template-library-preview-frame"
					data-rayslead-template-preview-frame
					src="about:blank"
					title="<?php esc_attr_e( 'Template preview', 'rays-lead-capture' ); ?>"
				></iframe>
			</div>
		</div>
		<?php
	}

	/**
	 * Render one catalogue card.
	 *
	 * @param array<array-key, mixed> $item          Catalogue item.
	 * @param string                  $campaign_type Selected campaign type.
	 * @return void
	 */
	private static function render_card(
		array $item,
		string $campaign_type
	): void {

		$template_id = isset( $item['id'] )
			? sanitize_key(
				\RaysLead\Core\InputValue::text( $item['id'] )
			)
			: '';

		$name = isset( $item['name'] )
			? \RaysLead\Core\InputValue::text( $item['name'] )
			: '';

		$description = isset( $item['description'] )
			? \RaysLead\Core\InputValue::text( $item['description'] )
			: '';

		$industry = isset( $item['primary_industry_label'] )
			? \RaysLead\Core\InputValue::text( $item['primary_industry_label'] )
			: '';

		$action = isset( $item['primary_conversion_action_label'] )
			? \RaysLead\Core\InputValue::text( $item['primary_conversion_action_label'] )
			: '';

		$campaign_type = sanitize_key(
			$campaign_type
		);

		?>
		<article
			class="rayslead-template-card"
			data-rayslead-template-id="<?php echo esc_attr( $template_id ); ?>"
		>
			<div class="rayslead-template-card-preview">
				<?php
				$preview_url = add_query_arg(
					array(
						'action'        => 'rayslead_template_preview',
						'template_id'   => $template_id,
						'campaign_type' => $campaign_type,
						'nonce'         => wp_create_nonce(
							'rayslead_template_preview_' . $template_id
						),
					),
					admin_url( 'admin-ajax.php' )
				);

				$full_preview_url = add_query_arg(
					'preview_mode',
					'lightbox',
					$preview_url
				);
				?>

				<iframe
					class="rayslead-template-card-preview-frame"
					src="<?php echo esc_url( $preview_url ); ?>"
					title="<?php echo esc_attr( sprintf( /* translators: %s: Name of the campaign template. */ __( 'Preview of %s', 'rays-lead-capture' ), $name ) ); ?>"
					loading="lazy"
					tabindex="-1"
					aria-hidden="true"
				></iframe>
			</div>

			<div class="rayslead-template-card-body">
				<div class="rayslead-template-card-meta">
					<?php if ( '' !== $industry ) : ?>
						<span class="rayslead-template-card-category">
							<?php echo esc_html( $industry ); ?>
						</span>
					<?php endif; ?>

					<?php if ( '' !== $action ) : ?>
						<span class="rayslead-template-card-use-case">
							<?php echo esc_html( $action ); ?>
						</span>
					<?php endif; ?>
				</div>

				<h2 class="rayslead-template-card-title">
					<?php echo esc_html( $name ); ?>
				</h2>

				<?php if ( '' !== $description ) : ?>
					<p class="rayslead-template-card-description">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>

			</div>

			<div class="rayslead-template-card-actions">
				<button
					type="button"
					class="button rayslead-template-card-preview-button"
					data-rayslead-template-preview-open
					data-preview-url="<?php echo esc_url( $full_preview_url ); ?>"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %s: Name of the campaign template. */ __( 'Preview %s', 'rays-lead-capture' ), $name ) ); ?>"
				>
					<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
					<?php esc_html_e( 'Preview', 'rays-lead-capture' ); ?>
				</button>

				<?php
				$select_url = add_query_arg(
					array(
						'page'          => 'rayslead-campaign-editor',
						'template_id'   => $template_id,
						'campaign_type' => $campaign_type,
					),
					admin_url( 'admin.php' )
				);
				?>

				<a
					class="button button-primary rayslead-template-card-select-button"
					href="<?php echo esc_url( $select_url ); ?>"
				>
					<?php esc_html_e( 'Select', 'rays-lead-capture' ); ?>
				</a>
			</div>
		</article>
		<?php
	}
}
