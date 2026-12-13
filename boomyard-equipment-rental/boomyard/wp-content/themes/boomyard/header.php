<?php
/**
 * Site header.
 *
 * @package Boomyard
 */

$core     = boomyard_core_active();
$announce = boomyard_mod( 'boomyard_announcement' );
$search_q = get_search_query();
if ( ! $search_q ) {
	$search_q = boomyard_filter( 's' );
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
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'boomyard' ); ?></a>

<?php if ( $announce ) : ?>
	<div class="by-announce"><p><?php echo boomyard_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $announce ); ?></span><?php if ( $core ) : ?> <a href="<?php echo esc_url( boomyard_page_url( 'safety' ) ); ?>"><?php esc_html_e( 'How buyer protection works', 'boomyard' ); ?></a><?php endif; ?></p></div>
<?php endif; ?>

<header class="by-header">
	<div class="by-header__bar by-wrap">
		<?php boomyard_logo(); ?>

		<form class="by-search" role="search" method="get" action="<?php echo esc_url( $core ? get_post_type_archive_link( 'by_listing' ) : home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="by-header-search"><?php esc_html_e( 'Search used instruments', 'boomyard' ); ?></label>
			<input id="by-header-search" type="search" name="s" value="<?php echo esc_attr( $search_q ); ?>" placeholder="<?php esc_attr_e( 'Search for a tenor sax, a P-style bass, a 61-key synth…', 'boomyard' ); ?>">
			<?php if ( ! $core ) : ?><input type="hidden" name="post_type" value="post"><?php endif; ?>
			<button type="submit"><?php echo boomyard_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'boomyard' ); ?></span></button>
		</form>

		<nav class="by-usernav" aria-label="<?php esc_attr_e( 'Your account', 'boomyard' ); ?>">
			<?php if ( $core ) : ?>
				<?php if ( is_user_logged_in() ) : ?>
					<?php $unread = boomyard_unread_count(); ?>
					<a class="by-usernav__icon" href="<?php echo esc_url( boomyard_dashboard_url( 'saved' ) ); ?>"><?php echo boomyard_icon( 'heart', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="by-usernav__label"><?php esc_html_e( 'Saved', 'boomyard' ); ?></span></a>
					<a class="by-usernav__icon" href="<?php echo esc_url( boomyard_dashboard_url( 'messages' ) ); ?>"><?php echo boomyard_icon( 'chat', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="by-usernav__label"><?php esc_html_e( 'Messages', 'boomyard' ); ?></span><span class="by-count" data-by-unread <?php echo $unread ? '' : 'hidden'; ?>><?php echo esc_html( $unread ); ?></span></a>
					<a class="by-usernav__icon" href="<?php echo esc_url( boomyard_dashboard_url() ); ?>"><?php echo get_avatar( get_current_user_id(), 28, '', '', array( 'class' => 'by-avatar' ) ); ?><span class="by-usernav__label"><?php esc_html_e( 'Your Boomyard', 'boomyard' ); ?></span></a>
				<?php else : ?>
					<a class="by-usernav__text" href="<?php echo esc_url( boomyard_page_url( 'account' ) ); ?>"><?php esc_html_e( 'Sign in', 'boomyard' ); ?></a>
				<?php endif; ?>
				<a class="by-btn by-btn--sell" href="<?php echo esc_url( boomyard_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Sell', 'boomyard' ); ?></a>
			<?php endif; ?>
			<button class="by-menu-toggle" type="button" aria-expanded="false" aria-controls="by-primary"><?php echo boomyard_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'boomyard' ); ?></span></button>
		</nav>
	</div>

	<nav id="by-primary" class="by-primary" aria-label="<?php esc_attr_e( 'Main', 'boomyard' ); ?>">
		<div class="by-wrap">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'by-primary__menu',
						'depth'          => 2,
					)
				);
			} elseif ( $core ) {
				echo '<ul class="by-primary__menu">';
				echo '<li><a href="' . esc_url( get_post_type_archive_link( 'by_listing' ) ) . '">' . esc_html__( 'Instruments', 'boomyard' ) . '</a></li>';
				echo '<li><a href="' . esc_url( get_post_type_archive_link( 'by_service' ) ) . '">' . esc_html__( 'Find a pro', 'boomyard' ) . '</a></li>';
				echo '<li><a href="' . esc_url( boomyard_page_url( 'booking' ) ) . '">' . esc_html__( 'Try before you buy', 'boomyard' ) . '</a></li>';
				echo '<li><a href="' . esc_url( boomyard_page_url( 'pricing' ) ) . '">' . esc_html__( 'Price guide', 'boomyard' ) . '</a></li>';
				echo '<li><a href="' . esc_url( boomyard_page_url( 'how' ) ) . '">' . esc_html__( 'How it works', 'boomyard' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>
	</nav>
</header>

<main id="main" class="by-main">
<?php
if ( $core && ! is_page_template( 'page-templates/template-app.php' ) ) {
	ob_start();
	boomyard_print_notices();
	$notices = ob_get_clean();
	if ( $notices ) {
		echo '<div class="by-wrap by-notices">' . $notices . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
?>
