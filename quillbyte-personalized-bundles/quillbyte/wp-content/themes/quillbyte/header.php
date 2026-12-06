<?php
/**
 * Site header.
 *
 * @package Quillbyte
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$has_wc      = class_exists( 'WooCommerce' );
$announce    = quillbyte_opt( 'announcement' );
$account_url = $has_wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$cart_url    = $has_wc ? wc_get_cart_url() : home_url( '/' );
$count       = quillbyte_cart_count();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'quillbyte' ); ?></a>

<?php if ( $announce ) : ?>
	<div class="announce">
		<p class="container"><?php quillbyte_the_icon( 'gift' ); ?><span><?php echo esc_html( $announce ); ?></span></p>
	</div>
<?php endif; ?>

<header class="site-header" data-header>
	<div class="container site-header__bar">
		<button class="icon-button nav-toggle" type="button" aria-controls="site-drawer" aria-expanded="false" data-drawer-open>
			<?php quillbyte_the_icon( 'menu' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'quillbyte' ); ?></span>
		</button>

		<?php quillbyte_brand(); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'quillbyte' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'quillbyte_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-tools">
			<button class="icon-button" type="button" aria-controls="site-search" aria-expanded="false" data-search-toggle>
				<?php quillbyte_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'quillbyte' ); ?></span>
			</button>
			<a class="icon-button hide-sm" href="<?php echo esc_url( quillbyte_page_url( 'status' ) ); ?>">
				<?php quillbyte_the_icon( 'box' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Order status', 'quillbyte' ); ?></span>
			</a>
			<a class="icon-button hide-sm" href="<?php echo esc_url( $account_url ); ?>">
				<?php quillbyte_the_icon( 'user' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Your account', 'quillbyte' ); ?></span>
			</a>
			<a class="icon-button cart-link" href="<?php echo esc_url( $cart_url ); ?>">
				<?php quillbyte_the_icon( 'bag' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'quillbyte' ); ?></span>
				<span class="cart-count" data-count="<?php echo esc_attr( $count ); ?>"><?php echo $count ? esc_html( $count ) : ''; ?></span>
			</a>
		</div>
	</div>

	<div class="search-panel" id="site-search" hidden data-search-panel>
		<div class="container">
			<?php get_search_form(); ?>
			<p class="search-panel__hint">
				<?php esc_html_e( 'Try:', 'quillbyte' ); ?>
				<a href="<?php echo esc_url( add_query_arg( array( 's' => 'star map', 'post_type' => 'product' ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'star map', 'quillbyte' ); ?></a>,
				<a href="<?php echo esc_url( add_query_arg( array( 's' => 'voice', 'post_type' => 'product' ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'voice message', 'quillbyte' ); ?></a>,
				<a href="<?php echo esc_url( add_query_arg( array( 's' => 'storybook', 'post_type' => 'product' ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'storybook', 'quillbyte' ); ?></a>
			</p>
		</div>
	</div>
</header>

<div class="drawer" id="site-drawer" hidden data-drawer>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'quillbyte' ); ?>">
		<div class="drawer__head">
			<?php quillbyte_brand(); ?>
			<button class="icon-button" type="button" data-drawer-close>
				<?php quillbyte_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'quillbyte' ); ?></span>
			</button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'quillbyte' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'quillbyte_menu_fallback',
				)
			);
			?>
		</nav>
		<h2 class="drawer__title"><?php esc_html_e( 'Shop by occasion', 'quillbyte' ); ?></h2>
		<ul class="drawer__occasions">
			<?php foreach ( quillbyte_occasions() as $slug => $occ ) : ?>
				<li><a href="<?php echo esc_url( quillbyte_occasion_url( $slug ) ); ?>"><?php quillbyte_the_icon( $occ[2] ); ?><?php echo esc_html( $occ[0] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<p class="drawer__links">
			<a href="<?php echo esc_url( quillbyte_page_url( 'status' ) ); ?>"><?php esc_html_e( 'Order status', 'quillbyte' ); ?></a>
			<a href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Your account', 'quillbyte' ); ?></a>
		</p>
	</div>
	<div class="drawer__scrim" data-drawer-close></div>
</div>

<main id="main" class="site-main">
