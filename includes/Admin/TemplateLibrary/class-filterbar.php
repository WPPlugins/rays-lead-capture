<?php
/**
 * Template Library filters.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\TemplateLibrary;

defined( 'ABSPATH' ) || exit;

/**
 * Renders Template Library filtering controls.
 */
final class FilterBar {

	/**
	 * Render filter form.
	 *
	 * @param array<array-key, mixed> $filters Current filters.
	 * @param array<array-key, mixed> $options Available options.
	 * @return void
	 */
	public static function render(
		array $filters,
		array $options
	): void {

		?>
		<form
			method="get"
			action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>"
			class="rayslead-template-library-filters"
			data-rayslead-template-filter-form
		>
			<input
				type="hidden"
				name="page"
				value="rayslead-template-library"
			/>

			<div class="rayslead-template-library-search">
				<label
					class="screen-reader-text"
					for="rayslead-template-search"
				>
					<?php esc_html_e( 'Search Templates', 'rays-lead-capture' ); ?>
				</label>
				<input
					type="search"
					id="rayslead-template-search"
					name="s"
					value="<?php echo esc_attr( \RaysLead\Core\InputValue::text( $filters['search'] ) ); ?>"
					placeholder="<?php esc_attr_e( 'Search templates…', 'rays-lead-capture' ); ?>"
					data-rayslead-template-search
				/>
			</div>

			<?php
			self::render_select(
				'rayslead-template-campaign-type',
				'campaign_type',
				__( 'Campaign Type', 'rays-lead-capture' ),
				__( 'Select Campaign Type', 'rays-lead-capture' ),
				\RaysLead\Core\InputValue::text( $filters['campaign_type'] ?? '' ),
				\RaysLead\Core\InputValue::arr( $options['campaign_types'] ?? array() ),
				'rayslead-template-library-campaign-type'
			);

			self::render_select(
				'rayslead-template-industry',
				'industry',
				__( 'Industry', 'rays-lead-capture' ),
				__( 'All Industries', 'rays-lead-capture' ),
				\RaysLead\Core\InputValue::text( $filters['industry'] ?? '' ),
				\RaysLead\Core\InputValue::arr( $options['industries'] ?? array() )
			);

			self::render_select(
				'rayslead-template-occasion',
				'occasion',
				__( 'Season / Occasion', 'rays-lead-capture' ),
				__( 'All Seasons', 'rays-lead-capture' ),
				\RaysLead\Core\InputValue::text( $filters['occasion'] ?? '' ),
				\RaysLead\Core\InputValue::arr( $options['occasions'] ?? array() )
			);

			self::render_select(
				'rayslead-template-goal',
				'goal',
				__( 'Campaign Goal', 'rays-lead-capture' ),
				__( 'All Campaign Goals', 'rays-lead-capture' ),
				\RaysLead\Core\InputValue::text( $filters['goal'] ?? '' ),
				\RaysLead\Core\InputValue::arr( $options['goals'] ?? array() )
			);

			?>
		</form>
		<?php
	}

	/**
	 * Render one select control.
	 *
	 * @param string                  $id            Field ID.
	 * @param string                  $name          Field name.
	 * @param string                  $label         Label.
	 * @param string                  $all_label     Empty-option label.
	 * @param string                  $selected      Selected value.
	 * @param array<array-key, mixed> $options       Value/label map.
	 * @param string                  $wrapper_class Optional wrapper class.
	 * @return void
	 */
	private static function render_select(
		string $id,
		string $name,
		string $label,
		string $all_label,
		string $selected,
		array $options,
		string $wrapper_class = ''
	): void {

		?>
		<div
			class="rayslead-template-library-filter <?php echo esc_attr( $wrapper_class ); ?>"
		>
			<label for="<?php echo esc_attr( $id ); ?>">
				<?php echo esc_html( $label ); ?>
			</label>
			<select
				id="<?php echo esc_attr( $id ); ?>"
				name="<?php echo esc_attr( $name ); ?>"
				<?php if ( 'campaign_type' === $name ) : ?>
					data-rayslead-campaign-type-select
				<?php endif; ?>
			>
				<option value="">
					<?php echo esc_html( $all_label ); ?>
				</option>
				<?php foreach ( $options as $value => $option_label ) : ?>
					<option
						value="<?php echo esc_attr( $value ); ?>"
						<?php selected( $selected, $value ); ?>
					>
						<?php echo esc_html( \RaysLead\Core\InputValue::text( $option_label ) ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php
	}
}
