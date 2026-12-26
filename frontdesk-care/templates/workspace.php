<?php
defined( 'ABSPATH' ) || exit;
if ( ! current_user_can( 'fdc_workspace' ) ) :
	if ( is_user_logged_in() ) {
		echo '<div class="fd-panel"><p>' . esc_html__( 'Your account does not have workspace access. Ask the site owner to give you the Care provider or Care coordinator role.', 'frontdesk-care' ) . '</p></div>';
		return;
	}
	?>
	<div class="fd-panel fd-workspace__login"><h2><?php esc_html_e( 'Staff sign in', 'frontdesk-care' ); ?></h2><p><?php esc_html_e( 'For providers and care coordinators. If you made a booking, use the private link in your email instead.', 'frontdesk-care' ); ?></p><a class="fd-btn" href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Sign in', 'frontdesk-care' ); ?></a></div>
	<?php
	return;
endif;
wp_enqueue_script( 'frontdesk-workspace' );
$data = array( 'api' => esc_url_raw( rest_url( 'frontdesk/v1' ) ), 'nonce' => wp_create_nonce( 'wp_rest' ), 'moderate' => current_user_can( 'fdc_moderate' ), 'all' => current_user_can( 'fdc_all_bookings' ), 'listings' => admin_url( 'edit.php?post_type=fdc_provider' ), 'settings' => current_user_can( 'manage_options' ) ? admin_url( 'admin.php?page=frontdesk-settings' ) : '' );
?>
<div class="fd-ws" data-fd-workspace="<?php echo esc_attr( wp_json_encode( $data ) ); ?>"><p><?php esc_html_e( 'Opening the workspace…', 'frontdesk-care' ); ?></p></div>
