<?php
/**
 * Shared Ray's Lead Capture admin header.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
$rayslead_current_page = isset( $_GET['page'] )
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, sanitized admin navigation or notification parameter.
	? \RaysLead\Core\InputValue::query_key( 'page' )
	: '';

?>
<header class="rayslead-admin-header">
	<div class="rayslead-admin-header-inner">

		<div class="rayslead-admin-brand">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=rayslead-dashboard' ) ); ?>">
				<img
					class="rayslead-admin-logo"
					src="<?php echo esc_url( RAYSLEAD_PLUGIN_URL . 'assets/admin/images/rays-lead-capture-logo.png' ); ?>"
					alt="<?php echo esc_attr__( "Ray's Lead Capture Logo", 'rays-lead-capture' ); ?>"
					title="<?php echo esc_attr__( "Ray's Lead Capture Logo", 'rays-lead-capture' ); ?>"
					width="136"
					height="116"
				/>
			</a>
		</div>

		<div class="rayslead-admin-nav-wrapper">

			<div class="rayslead-admin-top-bar"></div>

			<button
				class="rayslead-admin-toggle"
				aria-label="<?php esc_attr_e( 'Toggle Menu', 'rays-lead-capture' ); ?>"
				aria-expanded="false"
				aria-controls="rayslead-admin-menu"
				type="button"
			>
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav
				class="rayslead-admin-nav"
				id="rayslead-admin-menu"
			>
				<ul>
					<?php
					$rayslead_links = array(
						'rayslead-dashboard'        => __( 'Dashboard', 'rays-lead-capture' ),
						'rayslead-campaigns'        => __( 'Campaigns', 'rays-lead-capture' ),
						'rayslead-add-new-campaign' => __( 'Add New Campaign', 'rays-lead-capture' ),
						'rayslead-template-library' => __( 'Template Library', 'rays-lead-capture' ),
						'rayslead-analytics'        => __( 'Analytics', 'rays-lead-capture' ),
						'rayslead-settings'         => __( 'Settings', 'rays-lead-capture' ),
					);
					?>

					<?php foreach ( $rayslead_links as $rayslead_page => $rayslead_label ) : ?>
						<?php
						$rayslead_target_page = 'rayslead-add-new-campaign' === $rayslead_page
							? 'rayslead-template-library'
							: $rayslead_page;
						$rayslead_is_active   = $rayslead_current_page === $rayslead_page;
						?>
						<li>
							<a
								href="<?php echo esc_url( admin_url( 'admin.php?page=' . $rayslead_target_page ) ); ?>"
								class="<?php echo esc_attr( $rayslead_is_active ? 'active' : '' ); ?>"
							>
								<?php echo esc_html( $rayslead_label ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

		</div>

	</div>
</header>
