<?php
/**
 * Site header.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cw_has_wc      = class_exists( 'WooCommerce' );
$cw_cart_url    = $cw_has_wc ? wc_get_cart_url() : home_url( '/' );
$cw_account_url = $cw_has_wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'cairnwild' ); ?></a>

<?php $cw_announcement = cairnwild_opt( 'announcement' ); ?>
<?php if ( $cw_announcement ) : ?>
	<div class="announcement">
		<div class="wrap">
			<p><?php echo wp_kses_post( $cw_announcement ); ?></p>
			<a href="<?php echo esc_url( cairnwild_page_link( 'rentals' ) ); ?>"><?php esc_html_e( 'Rent before you buy →', 'cairnwild' ); ?></a>
		</div>
	</div>
<?php endif; ?>

<header class="site-header" data-header>
	<div class="wrap header-main">
		<div style="display:flex;align-items:center;gap:6px">
			<button class="icon-btn nav-toggle" type="button" data-nav-toggle aria-controls="mobile-nav" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'cairnwild' ); ?></span>
				<?php cairnwild_icon( 'menu' ); ?>
			</button>
			<?php cairnwild_logo(); ?>
		</div>

		<?php cairnwild_search_form( 'header' ); ?>

		<div class="header-actions">
			<a class="header-action header-action--track" href="<?php echo esc_url( cairnwild_page_link( 'order-status' ) ); ?>">
				<?php cairnwild_icon( 'truck' ); ?><span><?php esc_html_e( 'Track order', 'cairnwild' ); ?></span>
			</a>
			<a class="header-action header-action--account" href="<?php echo esc_url( $cw_account_url ); ?>">
				<?php cairnwild_icon( 'user' ); ?><span><?php echo is_user_logged_in() ? esc_html__( 'Account', 'cairnwild' ) : esc_html__( 'Sign in', 'cairnwild' ); ?></span>
			</a>
			<a class="header-action header-action--cart" href="<?php echo esc_url( $cw_cart_url ); ?>" <?php echo $cw_has_wc ? 'data-cart-open' : ''; ?>>
				<?php cairnwild_icon( 'cart' ); ?><span><?php esc_html_e( 'Cart', 'cairnwild' ); ?></span>
				<?php $cw_count = cairnwild_cart_count(); ?>
				<span class="cart-count" data-count="<?php echo esc_attr( $cw_count ); ?>"><?php echo esc_html( $cw_count ); ?></span>
			</a>
		</div>
	</div>

	<nav class="category-nav" aria-label="<?php esc_attr_e( 'Shop categories', 'cairnwild' ); ?>">
		<div class="wrap">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'cairnwild_category_menu_fallback',
				)
			);
			?>
		</div>
	</nav>
</header>

<div class="mobile-nav" id="mobile-nav" hidden data-mobile-nav>
	<div class="mobile-nav__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'cairnwild' ); ?>">
		<div class="mobile-nav__top">
			<?php cairnwild_logo(); ?>
			<button class="icon-btn" type="button" data-nav-close><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'cairnwild' ); ?></span><?php cairnwild_icon( 'close' ); ?></button>
		</div>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => 'cairnwild_category_menu_fallback',
			)
		);
		?>
		<ul>
			<li><a href="<?php echo esc_url( cairnwild_page_link( 'order-status' ) ); ?>"><?php esc_html_e( 'Track an order', 'cairnwild' ); ?></a></li>
			<li><a href="<?php echo esc_url( $cw_account_url ); ?>"><?php esc_html_e( 'My account', 'cairnwild' ); ?></a></li>
		</ul>
	</div>
</div>

<main id="main" class="site-main">
