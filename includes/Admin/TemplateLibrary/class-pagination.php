<?php
/**
 * Template Library pagination.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\TemplateLibrary;

defined( 'ABSPATH' ) || exit;

/**
 * Renders fixed-size Template Library pagination.
 */
final class Pagination {

	/**
	 * Render pagination controls.
	 *
	 * @param int                     $current_page Current page.
	 * @param int                     $total_pages  Total pages.
	 * @param array<array-key, mixed> $filters      Current filters.
	 * @return void
	 */
	public static function render(
		int $current_page,
		int $total_pages,
		array $filters
	): void {

		if ( 1 >= $total_pages ) {
			return;
		}

		$args = array(
			'page' => 'rayslead-template-library',
		);

		foreach (
			array(
				'search'        => 's',
				'campaign_type' => 'campaign_type',
				'industry'      => 'industry',
				'occasion'      => 'occasion',
				'goal'          => 'goal',
			)
			as $filter_key => $query_key
		) {
			if ( ! empty( $filters[ $filter_key ] ) ) {
				$args[ $query_key ] = $filters[ $filter_key ];
			}
		}

		$base_url = add_query_arg(
			$args,
			admin_url( 'admin.php' )
		);

		$links = paginate_links(
			array(
				'base'      => add_query_arg(
					'paged',
					'%#%',
					$base_url
				),
				'format'    => '',
				'current'   => $current_page,
				'total'     => $total_pages,
				'type'      => 'array',
				'prev_text' => __( 'Previous', 'rays-lead-capture' ),
				'next_text' => __( 'Next', 'rays-lead-capture' ),
			)
		);

		if ( empty( $links ) ) {
			return;
		}

		?>
		<nav
			class="rayslead-template-library-pagination"
			aria-label="<?php esc_attr_e( 'Template Library pagination', 'rays-lead-capture' ); ?>"
		>
			<?php foreach ( $links as $link ) : ?>
				<?php echo wp_kses_post( $link ); ?>
			<?php endforeach; ?>
		</nav>
		<?php
	}
}
