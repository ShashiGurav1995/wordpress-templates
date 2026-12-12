<?php
/**
 * Site header.
 *
 * @package Wyndwares
 */

$wynd_core   = wyndwares_core();
$wynd_user   = wp_get_current_user();
$wynd_unread = ( $wynd_core && $wynd_user->ID ) ? wynd_unread_total( $wynd_user->ID ) : 0;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'wyndwares' ); ?></a>

<header class="site-head">
	<div class="wrap site-head__row">
		<?php wyndwares_logo( 'header' ); ?>

		<form class="head-search" role="search" method="get" action="<?php echo esc_url( $wynd_core ? wynd_browse_url() : home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="head-q"><?php esc_html_e( 'Search handmade near you', 'wyndwares' ); ?></label>
			<?php echo wyndwares_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<input id="head-q" type="search" name="<?php echo $wynd_core ? 'q' : 's'; ?>" placeholder="<?php esc_attr_e( 'Mugs, knitwear, a pottery class…', 'wyndwares' ); ?>" value="<?php echo esc_attr( $wynd_core && is_post_type_archive( 'wynd_listing' ) ? wynd_active_filters()['q'] : '' ); ?>">
		</form>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
			<?php echo wyndwares_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'wyndwares' ); ?></span>
		</button>

		<div class="site-nav" id="site-nav" data-nav>
			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Main', 'wyndwares' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'menu',
							'depth'          => 1,
						)
					);
				} else {
					echo '<ul class="menu">';
					echo '<li><a href="' . esc_url( $wynd_core ? wynd_browse_url() : home_url( '/listings/' ) ) . '">' . esc_html__( 'Browse', 'wyndwares' ) . '</a></li>';
					echo '<li><a href="' . esc_url( wyndwares_page_url( 'workshops' ) ) . '">' . esc_html__( 'Workshops', 'wyndwares' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/makers/' ) ) . '">' . esc_html__( 'Makers', 'wyndwares' ) . '</a></li>';
					echo '<li><a href="' . esc_url( wyndwares_page_url( 'how-it-works' ) ) . '">' . esc_html__( 'How it works', 'wyndwares' ) . '</a></li>';
					echo '</ul>';
				}
				?>
			</nav>

			<div class="account-nav">
				<?php if ( $wynd_user->ID && $wynd_core ) : ?>
					<a class="icon-link" href="<?php echo esc_url( wynd_dashboard_url( 'messages' ) ); ?>">
						<?php echo wyndwares_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="icon-link__label"><?php esc_html_e( 'Messages', 'wyndwares' ); ?></span>
						<?php if ( $wynd_unread ) : ?>
							<span class="count" aria-label="<?php /* translators: %d: unread */ echo esc_attr( sprintf( _n( '%d unread', '%d unread', $wynd_unread, 'wyndwares' ), $wynd_unread ) ); ?>"><?php echo (int) $wynd_unread; ?></span>
						<?php endif; ?>
					</a>
					<a class="icon-link" href="<?php echo esc_url( wynd_dashboard_url( 'saved' ) ); ?>">
						<?php echo wyndwares_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="icon-link__label"><?php esc_html_e( 'Saved', 'wyndwares' ); ?></span>
					</a>
					<a class="me" href="<?php echo esc_url( wynd_dashboard_url() ); ?>">
						<span class="me__disc" aria-hidden="true"><?php echo esc_html( wynd_initials( $wynd_user->display_name ) ); ?></span>
						<span class="me__label"><?php echo wynd_is_maker() ? esc_html__( 'Your shop', 'wyndwares' ) : esc_html__( 'Your account', 'wyndwares' ); ?></span>
					</a>
				<?php elseif ( $wynd_core ) : ?>
					<a class="link-quiet" href="<?php echo esc_url( wynd_login_url() ); ?>"><?php esc_html_e( 'Sign in', 'wyndwares' ); ?></a>
					<a class="btn btn--primary btn--small" href="<?php echo esc_url( wynd_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Sell your work', 'wyndwares' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>

<?php wyndwares_flash(); ?>
<main id="main" class="site-main" tabindex="-1">
