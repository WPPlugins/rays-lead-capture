<?php
/**
 * About Us admin page.
 *
 * @package RaysLead
 */

namespace RaysLead\Admin\Pages;

use RaysLead\Core\Constants;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the About Us mini-site inside WordPress admin.
 */
final class AboutUs {

	/**
	 * Supported About Us tabs.
	 *
	 * @var array<string, string>
	 */
	private const TABS = array(
		'about'           => 'About Us',
		'advantages'      => 'Advantages',
		'features'        => 'Features',
		'getting-started' => 'Getting Started',
		'free-vs-pro'     => 'Free vs Pro',
		'more-plugins'    => 'More Plugins',
		'resources'       => 'Help & Resources',
	);

	/**
	 * Render the original About Us tabbed content inside the Dashboard.
	 *
	 * @return void
	 */
	public function render_embedded(): void {

		if ( ! current_user_can( Constants::CAPABILITY_MANAGE ) ) {
			return;
		}

		$active_tab = $this->get_active_tab();
		?>
		<div class="rayslead-about-us" id="rayslead-dashboard-about-tabs">

			<nav
				class="rayslead-about-tabs"
				role="tablist"
				aria-label="<?php esc_attr_e( 'Dashboard Resources', 'rays-lead-capture' ); ?>"
			>
				<?php foreach ( self::TABS as $tab_id => $tab_label ) : ?>
					<a
						id="rayslead-dashboard-tab-<?php echo esc_attr( $tab_id ); ?>"
						class="rayslead-about-tab<?php echo esc_attr( $tab_id === $active_tab ? ' is-active' : '' ); ?>"
						href="<?php echo esc_url( $this->get_tab_url( $tab_id ) ); ?>"
						role="tab"
						aria-controls="rayslead-dashboard-panel-<?php echo esc_attr( $tab_id ); ?>"
						aria-selected="<?php echo esc_attr( $tab_id === $active_tab ? 'true' : 'false' ); ?>"
						tabindex="<?php echo esc_attr( $tab_id === $active_tab ? '0' : '-1' ); ?>"
					>
						<?php echo esc_html( $tab_label ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="rayslead-about-content">
				<?php foreach ( self::TABS as $tab_id => $tab_label ) : ?>
					<div
						id="rayslead-dashboard-panel-<?php echo esc_attr( $tab_id ); ?>"
						class="rayslead-about-tab-panel"
						role="tabpanel"
						aria-labelledby="rayslead-dashboard-tab-<?php echo esc_attr( $tab_id ); ?>"
						<?php echo esc_attr( $tab_id === $active_tab ? '' : 'hidden' ); ?>
					>
						<?php $this->render_tab( $tab_id ); ?>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
		<?php
	}

	/**
	 * Get active tab.
	 *
	 * @return string
	 */
	private function get_active_tab(): string {

		$tab = isset( $_GET['tab'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin parameter; sanitized before use.
			? \RaysLead\Core\InputValue::query_key( 'tab' )
			: 'about';

		return array_key_exists( $tab, self::TABS )
			? $tab
			: 'about';
	}

	/**
	 * Get tab URL.
	 *
	 * @param string $tab Tab identifier.
	 * @return string
	 */
	private function get_tab_url( string $tab ): string {

		return add_query_arg(
			array(
				'page' => 'rayslead-dashboard',
				'tab'  => sanitize_key( $tab ),
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Render selected tab.
	 *
	 * @param string $tab Active tab.
	 * @return void
	 */
	private function render_tab( string $tab ): void {

		switch ( $tab ) {
			case 'advantages':
				$this->render_advantages();
				break;

			case 'features':
				$this->render_features();
				break;

			case 'getting-started':
				$this->render_getting_started();
				break;

			case 'free-vs-pro':
				$this->render_free_vs_pro();
				break;

			case 'more-plugins':
				$this->render_more_plugins();
				break;

			case 'resources':
				$this->render_resources();
				break;

			case 'about':
			default:
				$this->render_about();
				break;
		}
	}

	/**
	 * Render About Us tab.
	 *
	 * @return void
	 */
	private function render_about(): void {
		?>
		<section class="rayslead-about-panel">
			<span class="rayslead-about-kicker"><?php esc_html_e( 'Meet Ray\'s Lead Capture', 'rays-lead-capture' ); ?></span>
			<h2><?php esc_html_e( 'Your next campaign starts here.', 'rays-lead-capture' ); ?></h2>
			<p class="rayslead-about-lead">
				<?php esc_html_e( 'Turn website visits into meaningful opportunities with beautiful WordPress popup and inline campaigns. Ray\'s Lead Capture combines an extensive creative library, a visual editor, and practical campaign management tools to help you get your message in front of visitors.', 'rays-lead-capture' ); ?>
			</p>

			<div class="rayslead-about-highlights">
				<div class="rayslead-about-highlight">
					<strong><?php esc_html_e( '2,000+', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Ready-to-use templates', 'rays-lead-capture' ); ?></span>
				</div>
				<div class="rayslead-about-highlight">
					<strong><?php esc_html_e( '500+', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Customizable themes', 'rays-lead-capture' ); ?></span>
				</div>
				<div class="rayslead-about-highlight">
					<strong><?php esc_html_e( '500+', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Free optional background graphics', 'rays-lead-capture' ); ?></span>
				</div>
			</div>

			<p>
				<?php esc_html_e( 'Find designs for holidays, seasonal promotions, special occasions, ecommerce offers, and a wide range of industries. Choose a template, personalize your message and theme, preview the result, and publish without writing code. Optional Seasons and Industries Graphics Packs add photographic backgrounds to compatible designs.', 'rays-lead-capture' ); ?>
			</p>
			<p>
				<?php esc_html_e( 'From collecting enquiries to promoting products and services, RLC helps you create relevant calls to action throughout the year. Use the built-in analytics to review campaign engagement and make informed improvements.', 'rays-lead-capture' ); ?>
			</p>
		</section>

		<section class="rayslead-about-panel rayslead-about-cta-panel">
			<div>
				<span class="rayslead-about-kicker"><?php esc_html_e( 'Create. Customize. Launch.', 'rays-lead-capture' ); ?></span>
				<h2><?php esc_html_e( 'Make your next visitor count.', 'rays-lead-capture' ); ?></h2>
				<p><?php esc_html_e( 'Explore the Template Library or continue working on an existing campaign.', 'rays-lead-capture' ); ?></p>
			</div>
			<div class="rayslead-about-actions">
				<a class="button button-primary" href="<?php echo esc_url( $this->template_library_url() ); ?>">
					<?php esc_html_e( 'Browse Templates', 'rays-lead-capture' ); ?>
				</a>
				<a class="button" href="<?php echo esc_url( $this->campaigns_url() ); ?>">
					<?php esc_html_e( 'Manage Campaigns', 'rays-lead-capture' ); ?>
				</a>
			</div>
		</section>
		<?php
	}

	/**
	 * Render the Advantages tab.
	 *
	 * @return void
	 */
	private function render_advantages(): void {
		$advantages = array(
			array( __( 'Capture More Leads', 'rays-lead-capture' ), __( 'Give visitors a clear next step with focused messages, offers, and calls to action.', 'rays-lead-capture' ) ),
			array( __( 'Launch Campaigns Faster', 'rays-lead-capture' ), __( 'Start with ready-to-use templates and reuse existing campaigns instead of rebuilding designs.', 'rays-lead-capture' ) ),
			array( __( 'No Coding Required', 'rays-lead-capture' ), __( 'Customize campaigns in a visual WordPress interface without editing HTML, CSS, or JavaScript.', 'rays-lead-capture' ) ),
			array( __( 'Stay On Brand', 'rays-lead-capture' ), __( 'Adapt themes, colors, typography, and messaging to complement your website.', 'rays-lead-capture' ) ),
			array( __( 'Promote All Year', 'rays-lead-capture' ), __( 'Find campaigns for seasonal sales, holidays, celebrations, and special occasions.', 'rays-lead-capture' ) ),
			array( __( 'Support Many Industries', 'rays-lead-capture' ), __( 'Use designs suited to different business types, services, and promotional goals.', 'rays-lead-capture' ) ),
			array( __( 'Enhance Designs for Free', 'rays-lead-capture' ), __( 'Optional free graphics packs add photographic backgrounds to compatible themes.', 'rays-lead-capture' ) ),
			array( __( 'Reuse WordPress Forms', 'rays-lead-capture' ), __( 'Embed shortcodes from compatible form plugins instead of replacing established workflows.', 'rays-lead-capture' ) ),
			array( __( 'Make Informed Decisions', 'rays-lead-capture' ), __( 'Review campaign analytics to understand engagement and refine your marketing.', 'rays-lead-capture' ) ),
			array( __( 'Keep Campaigns Organized', 'rays-lead-capture' ), __( 'Manage and duplicate campaigns from one WordPress administration area.', 'rays-lead-capture' ) ),
			array( __( 'Preview Across Devices', 'rays-lead-capture' ), __( 'Review desktop, tablet, and mobile layouts before publishing.', 'rays-lead-capture' ) ),
			array( __( 'Keep Work Inside WordPress', 'rays-lead-capture' ), __( 'Build, update, and monitor campaigns directly from your WordPress dashboard.', 'rays-lead-capture' ) ),
		);
		?>
		<section class="rayslead-about-panel">
			<span class="rayslead-about-kicker"><?php esc_html_e( 'Why Choose RLC?', 'rays-lead-capture' ); ?></span>
			<h2><?php esc_html_e( 'More creativity. Less repetitive work.', 'rays-lead-capture' ); ?></h2>
			<p class="rayslead-about-lead"><?php esc_html_e( 'Build campaigns efficiently, keep your branding consistent, and give visitors more reasons to engage.', 'rays-lead-capture' ); ?></p>
			<div class="rayslead-about-detail-grid">
				<?php foreach ( $advantages as $advantage ) : ?>
					<?php $this->render_value_card( $advantage[0], $advantage[1] ); ?>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}

	/**
	 * Render the Features tab.
	 *
	 * @return void
	 */
	private function render_features(): void {
		$features = array(
			array( __( '2,000+ Campaign Templates', 'rays-lead-capture' ), __( 'Ready-to-use designs for seasons, occasions, ecommerce, and industries.', 'rays-lead-capture' ) ),
			array( __( '500+ Design Themes', 'rays-lead-capture' ), __( 'Choose from hundreds of distinct visual styles for your campaigns.', 'rays-lead-capture' ) ),
			array( __( '500+ Optional Backgrounds', 'rays-lead-capture' ), __( 'Free Seasons and Industries Graphics Packs enhance compatible themes.', 'rays-lead-capture' ) ),
			array( __( 'Visual Campaign Builder', 'rays-lead-capture' ), __( 'Create and customize campaigns with a guided editing workflow.', 'rays-lead-capture' ) ),
			array( __( 'Popup & Inline Campaigns', 'rays-lead-capture' ), __( 'Show promotional popups or embed campaigns in WordPress content.', 'rays-lead-capture' ) ),
			array( __( 'Live & Device Previews', 'rays-lead-capture' ), __( 'Review campaign changes and preview desktop, tablet, and mobile layouts.', 'rays-lead-capture' ) ),
			array( __( 'Content & Font Controls', 'rays-lead-capture' ), __( 'Edit headings, body text, featured lists, calls to action, and supported font sizes.', 'rays-lead-capture' ) ),
			array( __( 'Shortcode Form Support', 'rays-lead-capture' ), __( 'Use forms from compatible WordPress form plugins within campaigns.', 'rays-lead-capture' ) ),
			array( __( 'Display & Targeting Settings', 'rays-lead-capture' ), __( 'Control campaign presentation through the available display and targeting options.', 'rays-lead-capture' ) ),
			array( __( 'Campaign Management', 'rays-lead-capture' ), __( 'Create, edit, duplicate, filter, restore, and delete campaigns.', 'rays-lead-capture' ) ),
			array( __( 'Analytics & Conversion Tracking', 'rays-lead-capture' ), __( 'Review campaign engagement and supported conversion events.', 'rays-lead-capture' ) ),
			array( __( 'Fullscreen Editing', 'rays-lead-capture' ), __( 'Work in a dedicated Campaign Builder with space for editing and previewing.', 'rays-lead-capture' ) ),
		);
		?>
		<section class="rayslead-about-panel">
			<span class="rayslead-about-kicker"><?php esc_html_e( 'What You Can Do', 'rays-lead-capture' ); ?></span>
			<h2><?php esc_html_e( 'Powerful campaign tools, all in WordPress.', 'rays-lead-capture' ); ?></h2>
			<p class="rayslead-about-lead"><?php esc_html_e( 'Explore the creative library, visual editing tools, and campaign controls included with Ray\'s Lead Capture.', 'rays-lead-capture' ); ?></p>
			<div class="rayslead-about-detail-grid">
				<?php foreach ( $features as $feature ) : ?>
					<?php $this->render_value_card( $feature[0], $feature[1] ); ?>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}

	/**
	 * Render Getting Started tab.
	 *
	 * @return void
	 */
	private function render_getting_started(): void {
		?>
		<section class="rayslead-about-panel" aria-labelledby="rayslead-getting-started-title">
			<span class="rayslead-about-kicker">
				<?php esc_html_e( 'Getting Started', 'rays-lead-capture' ); ?>
			</span>

			<h2 id="rayslead-getting-started-title"><?php esc_html_e( 'Create your first campaign', 'rays-lead-capture' ); ?></h2>

			<p class="rayslead-about-lead">
				<?php esc_html_e( 'Use the workflow below to move from a template to a published popup or inline campaign.', 'rays-lead-capture' ); ?>
			</p>

			<ol class="rayslead-about-steps">
				<li>
					<strong><?php esc_html_e( 'Choose a template', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Browse and filter the Template Library.', 'rays-lead-capture' ); ?></span>
				</li>
				<li>
					<strong><?php esc_html_e( 'Optional: install background graphics', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'For photographic backgrounds, install and activate a free RLC Graphics Pack. Templates also work without these add-ons.', 'rays-lead-capture' ); ?></span>
				</li>
				<li>
					<strong><?php esc_html_e( 'Customize the message', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Edit the headline, supporting content, call to action, and media in the Campaign Builder.', 'rays-lead-capture' ); ?></span>
				</li>
				<li>
					<strong><?php esc_html_e( 'Choose layout and theme', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Choose a compatible theme and adjust the available layout and design options.', 'rays-lead-capture' ); ?></span>
					<span><?php esc_html_e( 'If a graphics pack is installed, use the Media option to disable its photograph for an individual campaign and reveal the original theme styling.', 'rays-lead-capture' ); ?></span>
				</li>
				<li>
					<strong><?php esc_html_e( 'Set campaign behavior', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Configure the campaign display and the available targeting and behavior settings.', 'rays-lead-capture' ); ?></span>
				</li>
				<li>
					<strong><?php esc_html_e( 'Save and publish', 'rays-lead-capture' ); ?></strong>
					<span><?php esc_html_e( 'Save the campaign and check how it appears on your website.', 'rays-lead-capture' ); ?></span>
				</li>
			</ol>

			<div class="rayslead-about-actions rayslead-about-actions--left">
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-template-library' ) ); ?>">
					<?php esc_html_e( 'Create a Campaign', 'rays-lead-capture' ); ?>
				</a>

				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-campaigns' ) ); ?>">
					<?php esc_html_e( 'Manage Campaigns', 'rays-lead-capture' ); ?>
				</a>
			</div>
		</section>
		<?php
	}

	/**
	 * Render Free vs Pro tab.
	 *
	 * @return void
	 */
	private function render_free_vs_pro(): void {

		$rows = array(
			array( __( 'Popup & Inline Campaigns', 'rays-lead-capture' ), __( 'Included', 'rays-lead-capture' ), __( 'Included', 'rays-lead-capture' ) ),
			array( __( 'Template Library', 'rays-lead-capture' ), __( 'Core Templates', 'rays-lead-capture' ), __( 'Planned', 'rays-lead-capture' ) ),
			array( __( 'Themes & Layouts', 'rays-lead-capture' ), __( 'Core Themes & Layouts', 'rays-lead-capture' ), __( 'Planned', 'rays-lead-capture' ) ),
			array( __( 'Basic Campaign Analytics', 'rays-lead-capture' ), __( 'Included', 'rays-lead-capture' ), __( 'Included', 'rays-lead-capture' ) ),
			array( __( 'Advanced Triggers', 'rays-lead-capture' ), __( '—', 'rays-lead-capture' ), __( 'Planned', 'rays-lead-capture' ) ),
			array( __( 'Advanced Color Controls', 'rays-lead-capture' ), __( '—', 'rays-lead-capture' ), __( 'Planned', 'rays-lead-capture' ) ),
			array( __( 'Advanced Targeting', 'rays-lead-capture' ), __( '—', 'rays-lead-capture' ), __( 'Planned', 'rays-lead-capture' ) ),
		);
		?>
		<section class="rayslead-about-panel">
			<span class="rayslead-about-kicker">
				<?php esc_html_e( 'Plan Comparison', 'rays-lead-capture' ); ?>
			</span>

			<h2><?php esc_html_e( 'Free vs Pro', 'rays-lead-capture' ); ?></h2>

			<p>
				<?php esc_html_e( 'RLC Core includes the campaign tools listed below. The Pro column describes ideas for a potential future edition; these features are not included or guaranteed to be released.', 'rays-lead-capture' ); ?>
			</p>

			<div class="rayslead-about-table-wrap">
				<table class="rayslead-about-comparison">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Feature', 'rays-lead-capture' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Free', 'rays-lead-capture' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Pro', 'rays-lead-capture' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $row ) : ?>
							<tr>
								<th scope="row"><?php echo esc_html( $row[0] ); ?></th>
								<td><?php echo esc_html( $row[1] ); ?></td>
								<td><?php echo esc_html( $row[2] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
		<?php
	}

	/**
	 * Render More Plugins tab.
	 *
	 * @return void
	 */
	private function render_more_plugins(): void {
		?>
		<section class="rayslead-about-panel">
			<span class="rayslead-about-kicker">
				<?php esc_html_e( 'More From Ray\'s', 'rays-lead-capture' ); ?>
			</span>

			<h2><?php esc_html_e( 'Build a connected WordPress toolkit', 'rays-lead-capture' ); ?></h2>

			<p class="rayslead-about-lead">
				<?php esc_html_e( 'Explore optional graphics packs that add photographic backgrounds to compatible templates, alongside other tools from Ray SEO Company.', 'rays-lead-capture' ); ?>
			</p>

			<article class="rayslead-about-plugin-card">
				<div class="rayslead-about-plugin-card__icon" aria-hidden="true">
					<span class="dashicons dashicons-images-alt2"></span>
				</div>
				<div>
					<h3><?php esc_html_e( 'RLC Graphics Pack - Seasons', 'rays-lead-capture' ); ?></h3>
					<p><?php esc_html_e( 'Free optional background photographs for compatible seasonal and Academics themes. Download the ZIP, install it as a WordPress plugin, and activate it.', 'rays-lead-capture' ); ?></p>
					<a class="button button-primary" href="<?php echo esc_url( 'https://rayseocompany.com/downloads/rlc-graphics-pack-seasons.zip' ); ?>">
						<?php esc_html_e( 'Download Seasons Pack', 'rays-lead-capture' ); ?>
					</a>
				</div>
			</article>

			<article class="rayslead-about-plugin-card">
				<div class="rayslead-about-plugin-card__icon" aria-hidden="true">
					<span class="dashicons dashicons-images-alt2"></span>
				</div>
				<div>
					<h3><?php esc_html_e( 'RLC Graphics Pack - Industries', 'rays-lead-capture' ); ?></h3>
					<p><?php esc_html_e( 'Free optional background photographs for compatible industry themes. Download the ZIP, install it as a WordPress plugin, and activate it.', 'rays-lead-capture' ); ?></p>
					<a class="button button-primary" href="<?php echo esc_url( 'https://rayseocompany.com/downloads/rlc-graphics-pack-industries.zip' ); ?>">
						<?php esc_html_e( 'Download Industries Pack', 'rays-lead-capture' ); ?>
					</a>
				</div>
			</article>

			<article class="rayslead-about-plugin-card">
				<div class="rayslead-about-plugin-card__icon" aria-hidden="true">
					<span class="dashicons dashicons-feedback"></span>
				</div>

				<div>
					<h3><?php esc_html_e( 'Ray\'s Contact Form', 'rays-lead-capture' ); ?></h3>

					<p>
						<?php esc_html_e( 'Create contact and lead forms for WordPress and use those forms inside your Ray\'s Lead Capture campaigns.', 'rays-lead-capture' ); ?>
					</p>

					<a
						class="button button-primary"
						href="<?php echo esc_url( 'https://rayseocompany.com/downloads/rays-contact-form.zip' ); ?>"
						target="_blank"
						rel="noopener noreferrer"
					>
						<?php esc_html_e( 'Download Ray\'s Contact Form', 'rays-lead-capture' ); ?>
					</a>
				</div>
			</article>
		</section>
		<?php
	}

	/**
	 * Render Help & Resources tab.
	 *
	 * @return void
	 */
	private function render_resources(): void {
		?>
		<section class="rayslead-about-panel">
			<span class="rayslead-about-kicker">
				<?php esc_html_e( 'Help & Resources', 'rays-lead-capture' ); ?>
			</span>

			<h2><?php esc_html_e( 'Find the next step quickly', 'rays-lead-capture' ); ?></h2>

			<div class="rayslead-about-resource-grid">
				<?php
				$this->render_resource_card(
					'dashicons-welcome-write-blog',
					__( 'Template Library', 'rays-lead-capture' ),
					__( 'Browse campaign starting points and choose Popup or Inline.', 'rays-lead-capture' ),
					$this->template_library_url(),
					__( 'Browse Templates', 'rays-lead-capture' )
				);

				$this->render_resource_card(
					'dashicons-admin-post',
					__( 'Campaigns', 'rays-lead-capture' ),
					__( 'Open, review, and manage your existing campaigns.', 'rays-lead-capture' ),
					$this->campaigns_url(),
					__( 'Manage Campaigns', 'rays-lead-capture' )
				);

				$this->render_resource_card(
					'dashicons-chart-area',
					__( 'Analytics', 'rays-lead-capture' ),
					__( 'Track campaign performance, monitor impressions, clicks, and conversions, and review engagement insights.', 'rays-lead-capture' ),
					admin_url( 'admin.php?page=rayslead-analytics' ),
					__( 'View Analytics', 'rays-lead-capture' )
				);

				$this->render_resource_card(
					'dashicons-admin-generic',
					__( 'Settings & Diagnostics', 'rays-lead-capture' ),
					__( 'Review site-wide preferences, theme and graphics-pack status, and basic system diagnostics.', 'rays-lead-capture' ),
					admin_url( 'admin.php?page=rayslead-settings' ),
					__( 'Open Settings', 'rays-lead-capture' )
				);

				$this->render_resource_card(
					'dashicons-admin-site-alt3',
					__( 'Ray SEO Company', 'rays-lead-capture' ),
					__( 'Visit the Ray SEO Company website for product and company information.', 'rays-lead-capture' ),
					'https://rayseocompany.com',
					__( 'Visit Website', 'rays-lead-capture' ),
					true
				);
				?>
			</div>
		</section>
		<?php
	}

	/**
	 * Render value card.
	 *
	 * @param string $title       Card title.
	 * @param string $description Card description.
	 * @return void
	 */
	private function render_value_card( string $title, string $description ): void {
		?>
		<div class="rayslead-about-value-card">
			<h3><?php echo esc_html( $title ); ?></h3>
			<p><?php echo esc_html( $description ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render resource card.
	 *
	 * @param string $icon        Dashicon class.
	 * @param string $title       Card title.
	 * @param string $description Card description.
	 * @param string $url         Destination URL.
	 * @param string $label       Link label.
	 * @param bool   $external    Whether link is external.
	 * @return void
	 */
	private function render_resource_card(
		string $icon,
		string $title,
		string $description,
		string $url,
		string $label,
		bool $external = false
	): void {
		?>
		<article class="rayslead-about-resource-card">
			<span class="dashicons <?php echo esc_attr( sanitize_html_class( $icon ) ); ?>" aria-hidden="true"></span>
			<h3><?php echo esc_html( $title ); ?></h3>
			<p><?php echo esc_html( $description ); ?></p>

			<a
				class="button"
				href="<?php echo esc_url( $url ); ?>"
				<?php
				if ( $external ) :
					?>
					target="_blank" rel="noopener noreferrer"<?php endif; ?>
			>
				<?php echo esc_html( $label ); ?>
			</a>
		</article>
		<?php
	}

	/**
	 * Template Library URL.
	 *
	 * @return string
	 */
	private function template_library_url(): string {

		return add_query_arg(
			array( 'page' => 'rayslead-template-library' ),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Campaigns URL.
	 *
	 * @return string
	 */
	private function campaigns_url(): string {

		return add_query_arg(
			array( 'page' => 'rayslead-campaigns' ),
			admin_url( 'admin.php' )
		);
	}
}
