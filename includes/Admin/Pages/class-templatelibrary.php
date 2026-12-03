<?php
/**
 * Template Library admin page.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Admin\Layout\Layout;
use RaysLead\Admin\TemplateLibrary\CardGrid;
use RaysLead\Admin\TemplateLibrary\FilterBar;
use RaysLead\Admin\TemplateLibrary\Pagination;
use RaysLead\Core\Constants;
use RaysLead\Templates\TemplateManager;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the RAYSLEAD Template Library.
 */
final class TemplateLibrary {

	/**
	 * Clean remembered search text without destroying literal percent encodings.
	 *
	 * @param mixed $value Decoded cookie search field.
	 * @return string
	 */
	private static function sanitize_remembered_search( $value ): string {
		if ( ! is_string( $value ) || strlen( $value ) > 1024 ) {
			return '';
		}

		$text = wp_strip_all_tags( wp_check_invalid_utf8( $value ) );
		$text = preg_replace( '/[\\x00-\\x1f\\x7f]+/', ' ', $text );

		return is_string( $text ) ? trim( $text ) : '';
	}

	/**
	 * Render the Template Library.
	 *
	 * @return void
	 */
	public function render(): void {

		if (
			! current_user_can(
				Constants::CAPABILITY_MANAGE
			)
		) {
			wp_die(
				esc_html__(
					'You do not have permission to access the Template Library.',
					'rays-lead-capture'
				)
			);
		}

		$filters = $this->get_filters();
		$options = $this->get_filter_options();

		$result = array(
			'items'       => array(),
			'total'       => 0,
			'page'        => 1,
			'total_pages' => 0,
		);

		if ( '' !== $filters['campaign_type'] ) {
			$result = TemplateManager::catalog()->query(
				array(
					'search'        => $filters['search'],
					'campaign_type' => $filters['campaign_type'],
					'industry'      => $filters['industry'],
					'occasion'      => $filters['occasion'],
					'goal'          => $filters['goal'],
					'edition'       => 'free',
					'page'          => $filters['paged'],
				)
			);
		}

		Layout::page_start();

		?>
		<div class="wrap rayslead-admin-page rayslead-template-library">
			<div class="rayslead-page-header">
				<div>
					<h1>
						<?php esc_html_e( 'Template Library', 'rays-lead-capture' ); ?>
					</h1>

					<p class="rayslead-template-library-intro">
						<?php
						esc_html_e(
							'Choose a campaign type first, then preview and select a compatible template to customize in the Campaign Builder.',
							'rays-lead-capture'
						);
						?>
					</p>
				</div>

				<a
					href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-campaigns' ) ); ?>"
					class="button"
				>
					<?php esc_html_e( 'Back to Campaigns', 'rays-lead-capture' ); ?>
				</a>
			</div>

			<?php
			$this->render_graphics_pack_notice();

			FilterBar::render(
				$filters,
				$options
			);
			?>

			<div
				class="rayslead-template-library-results"
				data-rayslead-template-results
				aria-live="polite"
			>
			<?php if ( '' === $filters['campaign_type'] ) : ?>

				<div class="rayslead-template-library-empty rayslead-template-library-type-prompt">
					<span class="dashicons dashicons-layout" aria-hidden="true"></span>

					<h2>
						<?php esc_html_e( 'Choose a Campaign Type', 'rays-lead-capture' ); ?>
					</h2>

					<p>
						<?php
						esc_html_e(
							'Select the kind of campaign you want to create above. The library will then show only templates that support that campaign type.',
							'rays-lead-capture'
						);
						?>
					</p>
				</div>

			<?php else : ?>

				<div class="rayslead-template-library-results-bar">
					<p class="rayslead-template-library-count">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: Number of matching templates. */
								_n(
									'%s template',
									'%s templates',
									\RaysLead\Core\InputValue::integer( $result['total'] ?? 0 ),
									'rays-lead-capture'
								),
								number_format_i18n(
									\RaysLead\Core\InputValue::integer( $result['total'] ?? 0 )
								)
							)
						);
						?>
					</p>

					<?php if ( $this->has_active_filters( $filters ) ) : ?>
						<a
							href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-template-library' ) ); ?>"
							class="rayslead-template-library-clear"
						>
							<?php esc_html_e( 'Clear Filters', 'rays-lead-capture' ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $result['items'] ) ) : ?>

					<?php
					CardGrid::render(
						\RaysLead\Core\InputValue::arr( $result['items'] ),
						\RaysLead\Core\InputValue::text( $filters['campaign_type'] ?? '' )
					);

					Pagination::render(
						\RaysLead\Core\InputValue::integer( $result['page'] ?? 1 ),
						\RaysLead\Core\InputValue::integer( $result['total_pages'] ?? 1 ),
						$filters
					);
					?>

				<?php else : ?>

					<div class="rayslead-template-library-empty">
						<h2>
							<?php esc_html_e( 'No templates found', 'rays-lead-capture' ); ?>
						</h2>

						<p>
							<?php
							esc_html_e(
								'Try changing your search or removing one or more filters.',
								'rays-lead-capture'
							);
							?>
						</p>

						<a
							href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-template-library' ) ); ?>"
							class="button button-primary"
						>
							<?php esc_html_e( 'Choose Another Campaign Type', 'rays-lead-capture' ); ?>
						</a>
					</div>

				<?php endif; ?>

			<?php endif; ?>
			</div>
		</div>
		<?php

		Layout::page_end();
	}


	/**
	 * Display download links for missing optional graphics packs.
	 *
	 * @return void
	 */
	private function render_graphics_pack_notice(): void {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$installed_plugins = get_plugins();

		$packs = array(
			array(
				'name'   => __( 'RLC Graphics Pack - Seasons', 'rays-lead-capture' ),
				'url'    => 'https://rayseocompany.com/downloads/rlc-graphics-pack-seasons.zip',
				'folder' => 'rlc-graphics-pack-seasons/',
			),
			array(
				'name'   => __( 'RLC Graphics Pack - Industries', 'rays-lead-capture' ),
				'url'    => 'https://rayseocompany.com/downloads/rlc-graphics-pack-industries.zip',
				'folder' => 'rlc-graphics-pack-industries/',
			),
		);

		$missing = array();

		foreach ( $packs as $pack ) {
			$is_installed = false;

			foreach ( $installed_plugins as $plugin_file => $plugin_data ) {
				if (
					0 === strpos( $plugin_file, $pack['folder'] )
					|| (
						isset( $plugin_data['Name'] )
						&& 0 === strcasecmp( trim( \RaysLead\Core\InputValue::text( $plugin_data['Name'] ) ), (string) $pack['name'] )
					)
				) {
					$is_installed = true;
					break;
				}
			}

			if ( ! $is_installed ) {
				$missing[] = $pack;
			}
		}

		if ( empty( $missing ) ) {
			return;
		}
		?>
		<aside class="rayslead-graphics-pack-notice" aria-label="<?php esc_attr_e( 'Free graphics packs', 'rays-lead-capture' ); ?>">
			<div class="rayslead-graphics-pack-notice__icon" aria-hidden="true">
				<span class="dashicons dashicons-format-gallery"></span>
			</div>
			<div class="rayslead-graphics-pack-notice__content">
				<strong><?php esc_html_e( 'Apply stunning background graphics for the templates using the below graphics packs', 'rays-lead-capture' ); ?></strong>
				<p><?php esc_html_e( 'Kindly download the graphics plugin file, install the plugin and activate it for the background graphics to take effect.', 'rays-lead-capture' ); ?></p>
				<div class="rayslead-graphics-pack-notice__links">
					<?php foreach ( $missing as $pack ) : ?>
						<a href="<?php echo esc_url( $pack['url'] ); ?>" class="rayslead-graphics-pack-notice__link">
							<span class="dashicons dashicons-download" aria-hidden="true"></span>
							<?php echo esc_html( $pack['name'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</aside>
		<?php
	}

	/**
	 * Resolve read-only Template Library filters.
	 *
	 * @return array<array-key, mixed>
	 */
	private function get_filters(): array {
		/*
		 * phpcs:disable WordPress.Security.NonceVerification.Recommended
		 * Read-only Template Library filtering.
		 */

		$remembered = array();

		$has_filter_query = isset( $_GET['s'] )
			|| isset( $_GET['campaign_type'] )
			|| isset( $_GET['industry'] )
			|| isset( $_GET['occasion'] )
			|| isset( $_GET['goal'] );

		if (
			! $has_filter_query
			&& isset( $_COOKIE['rayslead_template_library_filters'] )
			&& is_string( $_COOKIE['rayslead_template_library_filters'] )
		) {
			/*
			 * PHP already URL-decodes cookie header values into $_COOKIE.
			 * Preserve literal %HH sequences within JSON strings, check size
			 * before parsing, and sanitize individual decoded fields below.
			 */
			$raw_cookie = wp_unslash( $_COOKIE['rayslead_template_library_filters'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Size bounded, JSON decoded, then each allowlisted field is sanitized below.

			if ( strlen( $raw_cookie ) <= 4096 ) {
				$decoded = json_decode( $raw_cookie, true, 8 );

				if ( is_array( $decoded ) ) {
					$remembered = $decoded;
				}
			}
		}

		$filters = array(
			'search'        => isset( $_GET['s'] )
				? \RaysLead\Core\InputValue::query_text( 's' )
				: self::sanitize_remembered_search( $remembered['search'] ?? '' ),
			'campaign_type' => isset( $_GET['campaign_type'] )
				? \RaysLead\Core\InputValue::query_key( 'campaign_type' )
				: sanitize_key(
					isset( $remembered['campaign_type'] )
						? \RaysLead\Core\InputValue::text( $remembered['campaign_type'] )
						: 'popup'
				),
			'industry'      => isset( $_GET['industry'] )
				? \RaysLead\Core\InputValue::query_key( 'industry' )
				: sanitize_key(
					isset( $remembered['industry'] )
						? \RaysLead\Core\InputValue::text( $remembered['industry'] )
						: ''
				),
			'occasion'      => isset( $_GET['occasion'] )
				? \RaysLead\Core\InputValue::query_key( 'occasion' )
				: sanitize_key(
					isset( $remembered['occasion'] )
						? \RaysLead\Core\InputValue::text( $remembered['occasion'] )
						: ''
				),
			'goal'          => isset( $_GET['goal'] )
				? \RaysLead\Core\InputValue::query_key( 'goal' )
				: sanitize_key(
					isset( $remembered['goal'] )
						? \RaysLead\Core\InputValue::text( $remembered['goal'] )
						: ''
				),
			'paged'         => isset( $_GET['paged'] )
				? max(
					1,
					\RaysLead\Core\InputValue::query_integer( 'paged' )
				)
				: 1,
		);

		/*
		 * phpcs:enable WordPress.Security.NonceVerification.Recommended
		 */

		/*
		 * Match query and remembered filter values against the catalogue.
		 * Invalid selections must not reach the template query.
		 */
		$catalog = TemplateManager::catalog();

		foreach (
			array(
				'campaign_type' => 'campaign_types',
				'industry'      => 'industries',
				'occasion'      => 'occasions',
				'goal'          => 'goals',
			) as $filter_key => $catalog_key
		) {
			if (
				'' !== $filters[ $filter_key ]
				&& ! in_array(
					$filters[ $filter_key ],
					$catalog->get_filter_values( $catalog_key ),
					true
				)
			) {
				$filters[ $filter_key ] = '';
			}
		}

		return $filters;
	}

	/**
	 * Build filter option maps from lightweight catalogue metadata.
	 *
	 * @return array<array-key, mixed>
	 */
	private function get_filter_options(): array {

		return array(
			'campaign_types' => $this->build_option_map(
				TemplateManager::catalog()->get_filter_values(
					'campaign_types'
				)
			),
			'industries'     => $this->build_option_map(
				TemplateManager::catalog()->get_filter_values(
					'industries'
				)
			),
			'occasions'      => $this->build_option_map(
				TemplateManager::catalog()->get_filter_values(
					'occasions'
				)
			),
			'goals'          => $this->build_option_map(
				TemplateManager::catalog()->get_filter_values(
					'goals'
				)
			),
		);
	}

	/**
	 * Build readable labels from taxonomy slugs.
	 *
	 * @param array<array-key, mixed> $values Taxonomy values.
	 * @return array<array-key, mixed>
	 */
	private function build_option_map(
		array $values
	): array {

		$options = array();

		$labels = array(
			'general'                       => __( 'General', 'rays-lead-capture' ),
			'ecommerce-retail'              => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
			'saas-software'                 => __( 'SaaS & Software', 'rays-lead-capture' ),
			'marketing-creative-services'   => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
			'coaches-consultants'           => __( 'Coaches & Consultants', 'rays-lead-capture' ),
			'real-estate'                   => __( 'Real Estate', 'rays-lead-capture' ),
			'finance-insurance-accounting'  => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
			'education-training'            => __( 'Education & Training', 'rays-lead-capture' ),
			'beauty-personal-care'          => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
			'fitness-wellness'              => __( 'Fitness & Wellness', 'rays-lead-capture' ),
			'home-services-improvement'     => __( 'Home Services & Improvement', 'rays-lead-capture' ),
			'legal-services'                => __( 'Legal Services', 'rays-lead-capture' ),
			'telecommunications-it'         => __( 'Telecommunications & IT', 'rays-lead-capture' ),
			'nonprofit-charities'           => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
			'b2b-manufacturing-industrial'  => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
			'increase-sales'                => __( 'Increase Sales', 'rays-lead-capture' ),
			'grow-subscriber-list'          => __( 'Grow Subscriber List', 'rays-lead-capture' ),
			'generate-leads'                => __( 'Generate Leads', 'rays-lead-capture' ),
			'increase-engagement'           => __( 'Increase Engagement', 'rays-lead-capture' ),
			'increase-bookings-sign-ups'    => __( 'Increase Bookings & Sign-ups', 'rays-lead-capture' ),
			'increase-customer-retention'   => __( 'Increase Customer Retention', 'rays-lead-capture' ),
			'recover-lost-conversions'      => __( 'Recover Lost Conversions', 'rays-lead-capture' ),
			'increase-brand-awareness'      => __( 'Increase Brand Awareness', 'rays-lead-capture' ),
			'build-trust-credibility'       => __( 'Build Trust & Credibility', 'rays-lead-capture' ),
			'collect-feedback'              => __( 'Collect Feedback', 'rays-lead-capture' ),
			'increase-donations'            => __( 'Increase Donations', 'rays-lead-capture' ),
			'recruit-supporters-volunteers' => __( 'Recruit Supporters & Volunteers', 'rays-lead-capture' ),
			'christmas'                     => __( 'Christmas', 'rays-lead-capture' ),
			'holiday'                       => __( 'Holiday', 'rays-lead-capture' ),
			'black-friday'                  => __( 'Black Friday', 'rays-lead-capture' ),
			'new-year'                      => __( 'New Year', 'rays-lead-capture' ),
			'fathers-day'                   => __( 'Father\'s Day', 'rays-lead-capture' ),
			'mothers-day'                   => __( 'Mother\'s Day', 'rays-lead-capture' ),
			'valentines-day'                => __( 'Valentine\'s Day', 'rays-lead-capture' ),
			'easter'                        => __( 'Easter', 'rays-lead-capture' ),
			'halloween'                     => __( 'Halloween', 'rays-lead-capture' ),
			'thanksgiving'                  => __( 'Thanksgiving', 'rays-lead-capture' ),
			'graduation'                    => __( 'Graduation', 'rays-lead-capture' ),
			'wedding-season'                => __( 'Wedding Season', 'rays-lead-capture' ),
			'summer'                        => __( 'Summer', 'rays-lead-capture' ),
			'spring'                        => __( 'Spring', 'rays-lead-capture' ),
			'year-end'                      => __( 'Year End', 'rays-lead-capture' ),
			'boxing-day'                    => __( 'Boxing Day', 'rays-lead-capture' ),
			'eofy-mid-year-sales'           => __( 'EOFY / Mid-Year Sales', 'rays-lead-capture' ),
			'labor-labour-day'              => __( 'Labor / Labour Day', 'rays-lead-capture' ),
			'memorial-day'                  => __( 'Memorial Day', 'rays-lead-capture' ),
			'july-4th'                      => __( 'July 4th', 'rays-lead-capture' ),
			'giving-tuesday'                => __( 'Giving Tuesday', 'rays-lead-capture' ),
			'school-holiday'                => __( 'School Holiday', 'rays-lead-capture' ),
			'tax-season'                    => __( 'Tax Season', 'rays-lead-capture' ),
			'enrollment'                    => __( 'Enrollment', 'rays-lead-capture' ),
			'winter'                        => __( 'Winter', 'rays-lead-capture' ),
			'storm-season'                  => __( 'Storm Season', 'rays-lead-capture' ),
			'awareness-month'               => __( 'Awareness Month', 'rays-lead-capture' ),
			'st-patricks-day'               => __( 'St. Patrick\'s Day', 'rays-lead-capture' ),
			'spring-break-march-break'      => __( 'Spring Break / March Break', 'rays-lead-capture' ),
			'small-business-saturday'       => __( 'Small Business Saturday', 'rays-lead-capture' ),
			'uk-bank-holiday-weekend'       => __( 'UK Bank Holiday Weekend', 'rays-lead-capture' ),
			'canada-day'                    => __( 'Canada Day', 'rays-lead-capture' ),
			'presidents-day'                => __( 'Presidents\' Day', 'rays-lead-capture' ),
			'australia-day'                 => __( 'Australia Day', 'rays-lead-capture' ),
		);

		foreach ( $values as $value ) {

			$value = sanitize_key(
				\RaysLead\Core\InputValue::text( $value )
			);

			if ( '' === $value ) {
				continue;
			}

			$options[ $value ] = isset( $labels[ $value ] )
				? $labels[ $value ]
				: ucwords(
					str_replace(
						'-',
						' ',
						$value
					)
				);
		}

		natcasesort(
			$options
		);

		return $options;
	}

	/**
	 * Determine whether any optional filters are active.
	 *
	 * @param array<array-key, mixed> $filters Filters.
	 * @return bool
	 */
	private function has_active_filters(
		array $filters
	): bool {

		foreach (
			array(
				'search',
				'industry',
				'occasion',
				'goal',
			)
			as $key
		) {
			if ( ! empty( $filters[ $key ] ) ) {
				return true;
			}
		}

		return false;
	}
}
