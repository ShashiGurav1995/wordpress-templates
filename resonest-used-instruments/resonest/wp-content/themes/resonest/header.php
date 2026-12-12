<?php
/**
 * Site header.
 *
 * @package Resonest
 */

$core     = resonest_core_active();
$announce = resonest_mod( 'resonest_announcement' );
$search_q = get_search_query();
if ( ! $search_q ) {
	$search_q = resonest_filter( 's' );
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'resonest' ); ?></a>

<?php if ( $announce ) : ?>
	<div class="rn-announce"><p><?php echo resonest_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $announce ); ?></span><?php if ( $core ) : ?> <a href="<?php echo esc_url( resonest_page_url( 'safety' ) ); ?>"><?php esc_html_e( 'How buyer protection works', 'resonest' ); ?></a><?php endif; ?></p></div>
<?php endif; ?>

<header class="rn-header">
	<div class="rn-header__bar rn-wrap">
		<?php resonest_logo(); ?>

		<form class="rn-search" role="search" method="get" action="<?php echo esc_url( $core ? get_post_type_archive_link( 'rn_listing' ) : home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="rn-header-search"><?php esc_html_e( 'Search used instruments', 'resonest' ); ?></label>
			<input id="rn-header-search" type="search" name="s" value="<?php echo esc_attr( $search_q ); ?>" placeholder="<?php esc_attr_e( 'Search for a tenor sax, a P-style bass, a 61-key synth…', 'resonest' ); ?>">
			<?php if ( ! $core ) : ?><input type="hidden" name="post_type" value="post"><?php endif; ?>
			<button type="submit"><?php echo resonest_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'resonest' ); ?></span></button>
		</form>

		<nav class="rn-usernav" aria-label="<?php esc_attr_e( 'Your account', 'resonest' ); ?>">
			<?php if ( $core ) : ?>
				<?php if ( is_user_logged_in() ) : ?>
					<?php $unread = resonest_unread_count(); ?>
					<a class="rn-usernav__icon" href="<?php echo esc_url( resonest_dashboard_url( 'saved' ) ); ?>"><?php echo resonest_icon( 'heart', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="rn-usernav__label"><?php esc_html_e( 'Saved', 'resonest' ); ?></span></a>
					<a class="rn-usernav__icon" href="<?php echo esc_url( resonest_dashboard_url( 'messages' ) ); ?>"><?php echo resonest_icon( 'chat', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="rn-usernav__label"><?php esc_html_e( 'Messages', 'resonest' ); ?></span><span class="rn-count" data-rn-unread <?php echo $unread ? '' : 'hidden'; ?>><?php echo esc_html( $unread ); ?></span></a>
					<a class="rn-usernav__icon" href="<?php echo esc_url( resonest_dashboard_url() ); ?>"><?php echo get_avatar( get_current_user_id(), 28, '', '', array( 'class' => 'rn-avatar' ) ); ?><span class="rn-usernav__label"><?php esc_html_e( 'Your Resonest', 'resonest' ); ?></span></a>
				<?php else : ?>
					<a class="rn-usernav__text" href="<?php echo esc_url( resonest_page_url( 'account' ) ); ?>"><?php esc_html_e( 'Sign in', 'resonest' ); ?></a>
				<?php endif; ?>
				<a class="rn-btn rn-btn--sell" href="<?php echo esc_url( resonest_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Sell', 'resonest' ); ?></a>
			<?php endif; ?>
			<button class="rn-menu-toggle" type="button" aria-expanded="false" aria-controls="rn-primary"><?php echo resonest_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'resonest' ); ?></span></button>
		</nav>
	</div>

	<nav id="rn-primary" class="rn-primary" aria-label="<?php esc_attr_e( 'Main', 'resonest' ); ?>">
		<div class="rn-wrap">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'rn-primary__menu',
						'depth'          => 2,
					)
				);
			} elseif ( $core ) {
				echo '<ul class="rn-primary__menu">';
				echo '<li><a href="' . esc_url( get_post_type_archive_link( 'rn_listing' ) ) . '">' . esc_html__( 'Instruments', 'resonest' ) . '</a></li>';
				echo '<li><a href="' . esc_url( get_post_type_archive_link( 'rn_service' ) ) . '">' . esc_html__( 'Find a pro', 'resonest' ) . '</a></li>';
				echo '<li><a href="' . esc_url( resonest_page_url( 'booking' ) ) . '">' . esc_html__( 'Try before you buy', 'resonest' ) . '</a></li>';
				echo '<li><a href="' . esc_url( resonest_page_url( 'pricing' ) ) . '">' . esc_html__( 'Price guide', 'resonest' ) . '</a></li>';
				echo '<li><a href="' . esc_url( resonest_page_url( 'how' ) ) . '">' . esc_html__( 'How it works', 'resonest' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>
	</nav>
</header>

<main id="main" class="rn-main">
<?php
if ( $core && ! is_page_template( 'page-templates/template-app.php' ) ) {
	ob_start();
	resonest_print_notices();
	$notices = ob_get_clean();
	if ( $notices ) {
		echo '<div class="rn-wrap rn-notices">' . $notices . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
?>
