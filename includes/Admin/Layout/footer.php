<?php
/**
 * Shared Ray's Lead Capture admin footer.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="rayslead-admin-site-footer">

	<div class="rayslead-admin-footer-cta">
		<div class="rayslead-admin-cta-left">
			<h2><?php esc_html_e( 'RLC Pro Edition coming soon ...', 'rays-lead-capture' ); ?></h2>
			<p><?php esc_html_e( 'Advanced features include Exit Intent Trigger, Scroll Percentage Trigger, Inactivity Timer, Click Trigger, Specific Page Targeting, Device Targeting and more.', 'rays-lead-capture' ); ?></p>
		</div>

		<div class="rayslead-admin-cta-right">
			<a
				class="rayslead-admin-pro-coming-soon"
				href="<?php echo esc_url( 'https://rayseocompany.com/rays-lead-capture.html' ); ?>"
				target="_blank"
				rel="noopener noreferrer"
			>
				<?php esc_html_e( 'Learn More', 'rays-lead-capture' ); ?>
			</a>
		</div>
	</div>

	<div class="rayslead-admin-footer-main">

		<div class="rayslead-admin-footer-col">
			<h3><?php esc_html_e( "Ray's Lead Capture", 'rays-lead-capture' ); ?></h3>
			<p><?php esc_html_e( 'Convert website traffic into valuable leads.', 'rays-lead-capture' ); ?></p>
			<ul class="rayslead-admin-contact-list">
				<li><?php esc_html_e( 'Inline campaigns', 'rays-lead-capture' ); ?></li>
				<li><?php esc_html_e( 'Modal popups', 'rays-lead-capture' ); ?></li>
				<li><?php esc_html_e( 'Campaign analytics', 'rays-lead-capture' ); ?></li>
			</ul>
		</div>

		<div class="rayslead-admin-footer-col">
			<h3><?php esc_html_e( 'Quick Links', 'rays-lead-capture' ); ?></h3>
			<ul class="rayslead-admin-links">
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-dashboard' ) ); ?>">
						<?php esc_html_e( 'Dashboard', 'rays-lead-capture' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-campaigns' ) ); ?>">
						<?php esc_html_e( 'Campaigns', 'rays-lead-capture' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-analytics' ) ); ?>">
						<?php esc_html_e( 'Analytics', 'rays-lead-capture' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-settings' ) ); ?>">
						<?php esc_html_e( 'Settings', 'rays-lead-capture' ); ?>
					</a>
				</li>
			</ul>
		</div>

		<div class="rayslead-admin-footer-col">
			<h3><?php esc_html_e( 'Free Features', 'rays-lead-capture' ); ?></h3>
			<ul class="rayslead-admin-contact-list">
				<li><?php esc_html_e( 'Inline forms', 'rays-lead-capture' ); ?></li>
				<li><?php esc_html_e( 'Modal popups', 'rays-lead-capture' ); ?></li>
				<li><?php esc_html_e( 'View and lead tracking', 'rays-lead-capture' ); ?></li>
				<li><?php esc_html_e( 'Conversion rates', 'rays-lead-capture' ); ?></li>
			</ul>
		</div>

		<div class="rayslead-admin-footer-col">
			<h3><?php esc_html_e( 'Help & Support', 'rays-lead-capture' ); ?></h3>
			<ul class="rayslead-admin-links">
				<li>
					<a href="<?php echo esc_url( add_query_arg( 'tab', 'getting-started', admin_url( 'admin.php?page=rayslead-dashboard' ) ) . '#rayslead-dashboard-about-tabs' ); ?>">
						<?php esc_html_e( 'Getting Started', 'rays-lead-capture' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( add_query_arg( 'tab', 'resources', admin_url( 'admin.php?page=rayslead-dashboard' ) ) . '#rayslead-dashboard-about-tabs' ); ?>">
						<?php esc_html_e( 'Help & Resources', 'rays-lead-capture' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( add_query_arg( 'tab', 'more-plugins', admin_url( 'admin.php?page=rayslead-dashboard' ) ) . '#rayslead-dashboard-about-tabs' ); ?>">
						<?php esc_html_e( 'More Plugins', 'rays-lead-capture' ); ?>
					</a>
				</li>
				<li>
					<a href="<?php echo esc_url( 'https://rayseocompany.com/' ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Ray SEO Company', 'rays-lead-capture' ); ?>
					</a>
				</li>
			</ul>
		</div>
	</div>

</footer>
