<?php
/**
 * License page.
 *
 * Informational software license page.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Admin\Layout\Layout;

defined( 'ABSPATH' ) || exit;

/**
 * License page.
 */
class License {

	/**
	 * Render page.
	 *
	 * @return void
	 */
	public function render(): void {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__(
					'You do not have permission to access this page.',
					'rays-lead-capture'
				)
			);
		}

		Layout::page_start();

		?>

		<div class="wrap">

			<h1>
				<?php
				esc_html_e(
					'License',
					'rays-lead-capture'
				);
				?>
			</h1>

			<div class="rayslc-card">

				<h2>
					<?php
					esc_html_e(
						'Software License',
						'rays-lead-capture'
					);
					?>
				</h2>

				<p>
					<?php
					esc_html_e(
						'Ray\'s Lead Capture is distributed under the GNU General Public License, version 2 or later.',
						'rays-lead-capture'
					);
					?>
				</p>

				<p>
					<?php
					esc_html_e(
						'All features included with this plugin are available without a paid license key. Optional add-ons, if developed, will be distributed separately.',
						'rays-lead-capture'
					);
					?>
				</p>

			</div>

		</div>

		<?php

		Layout::page_end();
	}
}
