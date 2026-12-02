<?php
/**
 * Section 6-compliant dismissible onboarding admin notice.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handle nonce-protected permanent notice dismissal per user.
 *
 * @return void
 */
function komara_forged_handle_dismiss_notice() {
	if ( ! isset( $_GET['komara_forged_dismiss_notice'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'komara_forged_dismiss_notice_action' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), 'komara_forged_notice_dismissed', '1' );

	$redirect = remove_query_arg( array( 'komara_forged_dismiss_notice', '_wpnonce' ) );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_init', 'komara_forged_handle_dismiss_notice' );

/**
 * Reset notice dismissal cleanly when switching themes.
 *
 * @return void
 */
function komara_forged_reset_notice_on_switch() {
	delete_user_meta( get_current_user_id(), 'komara_forged_notice_dismissed' );
}
add_action( 'after_switch_theme', 'komara_forged_reset_notice_on_switch' );

/**
 * Render dismissible onboarding banner on relevant admin screens.
 *
 * @return void
 */
function komara_forged_render_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( '1' === get_user_meta( get_current_user_id(), 'komara_forged_notice_dismissed', true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'appearance_page_komara-forged-settings' ), true ) ) {
		return;
	}

	$settings_url = admin_url( 'themes.php?page=komara-forged-settings' );
	$menus_url    = admin_url( 'nav-menus.php' );
	$dismiss_url  = wp_nonce_url(
		add_query_arg( 'komara_forged_dismiss_notice', '1' ),
		'komara_forged_dismiss_notice_action'
	);
	?>
	<div class="notice notice-info kf-onboarding-notice">
		<p>
			<strong><?php esc_html_e( 'Welcome to Komara Forged.', 'komara-forged' ); ?></strong>
			<?php esc_html_e( 'Customize your Forged Obsidian studio presets, surface lighting, and navigation menus to match your Daihatsu Ayla X showcase.', 'komara-forged' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'Open Studio Settings', 'komara-forged' ); ?></a>
			<a class="button" href="<?php echo esc_url( $menus_url ); ?>"><?php esc_html_e( 'Configure Menus', 'komara-forged' ); ?></a>
			<a class="button-link" href="<?php echo esc_url( $dismiss_url ); ?>" style="margin-left:10px;"><?php esc_html_e( 'Dismiss', 'komara-forged' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'komara_forged_render_admin_notice' );
