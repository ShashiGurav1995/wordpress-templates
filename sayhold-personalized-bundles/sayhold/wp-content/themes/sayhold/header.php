<?php
/**
 * Header.
 *
 * @package Sayhold
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text sh-skip" href="#main"><?php esc_html_e( 'Skip to content', 'sayhold' ); ?></a>

<?php if ( sayhold_mod( 'announcement' ) ) : ?>
	<div class="sh-announce"><div class="sh-wrap"><?php sayhold_the_icon( 'truck', 16 ); ?><span><?php echo esc_html( sayhold_mod( 'announcement' ) ); ?></span></div></div>
<?php endif; ?>

<header class="sh-header" data-sh-header>
	<div class="sh-wrap sh-header__bar">
		<button type="button" class="sh-iconbtn sh-header__menu" aria-controls="sh-nav" aria-expanded="false" data-sh-nav-toggle>
			<?php sayhold_the_icon( 'menu', 24 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sayhold' ); ?></span>
		</button>

		<?php sayhold_logo(); ?>

		<nav id="sh-nav" class="sh-nav" aria-label="<?php esc_attr_e( 'Main', 'sayhold' ); ?>" data-sh-nav>
			<div class="sh-nav__head">
				<?php sayhold_logo(); ?>
				<button type="button" class="sh-iconbtn" data-sh-nav-close><?php sayhold_the_icon( 'close', 22 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'sayhold' ); ?></span></button>
			</div>
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'sh-nav__list',
						'depth'          => 2,
					)
				);
			} else {
				echo '<ul class="sh-nav__list"><li><a href="' . esc_url( sayhold_shop_url() ) . '">' . esc_html__( 'Shop', 'sayhold' ) . '</a></li><li><a href="' . esc_url( sayhold_url( 'how' ) ) . '">' . esc_html__( 'How it works', 'sayhold' ) . '</a></li></ul>';
			}
			?>
			<a class="sh-nav__status" href="<?php echo esc_url( sayhold_url( 'order-status' ) ); ?>"><?php sayhold_the_icon( 'box', 18 ); ?><?php esc_html_e( 'Track an order', 'sayhold' ); ?></a>
		</nav>

		<div class="sh-header__tools">
			<button type="button" class="sh-iconbtn" aria-controls="sh-search" aria-expanded="false" data-sh-search-toggle>
				<?php sayhold_the_icon( 'search', 22 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'sayhold' ); ?></span>
			</button>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="sh-iconbtn sh-header__account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php sayhold_the_icon( 'user', 22 ); ?><span class="screen-reader-text"><?php echo is_user_logged_in() ? esc_html__( 'Your account', 'sayhold' ) : esc_html__( 'Sign in', 'sayhold' ); ?></span>
				</a>
				<?php echo sayhold_bag_link(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
		</div>
	</div>
	<div id="sh-search" class="sh-search" hidden data-sh-search>
		<div class="sh-wrap"><?php get_search_form(); ?></div>
	</div>
</header>
<div class="sh-scrim" hidden data-sh-scrim></div>
