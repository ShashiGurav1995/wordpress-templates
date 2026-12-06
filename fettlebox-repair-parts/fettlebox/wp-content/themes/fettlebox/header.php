<?php
/**
 * Header.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$fb_announce = fettlebox_opt( 'announcement' );
$fb_model    = fettlebox_my_model();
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
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'fettlebox' ); ?></a>

<?php if ( $fb_announce ) : ?>
	<div class="announce">
		<div class="wrap">
			<p><?php echo esc_html( $fb_announce ); ?></p>
			<div class="announce__help">
				<?php if ( fettlebox_opt( 'phone' ) ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fettlebox_opt( 'phone' ) ) ); ?>"><?php fettlebox_the_icon( 'phone' ); ?><?php echo esc_html( fettlebox_opt( 'phone' ) ); ?></a>
				<?php endif; ?>
				<?php if ( fettlebox_page_url( 'track' ) ) : ?>
					<a href="<?php echo esc_url( fettlebox_page_url( 'track' ) ); ?>"><?php fettlebox_the_icon( 'truck' ); ?><?php esc_html_e( 'Track order', 'fettlebox' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<header class="site-header" id="top">
	<div class="wrap masthead">
		<?php fettlebox_brand(); ?>

		<form class="head-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-model-ac>
			<label for="head-search-input" class="screen-reader-text"><?php esc_html_e( 'Search parts, part numbers or model numbers', 'fettlebox' ); ?></label>
			<input id="head-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Part name, part number or model number', 'fettlebox' ); ?>" autocomplete="off" aria-autocomplete="list" aria-controls="head-search-ac">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button type="submit" class="btn"><?php fettlebox_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'fettlebox' ); ?></span></button>
			<ul class="ac-list" id="head-search-ac" role="listbox" hidden></ul>
		</form>

		<div class="head-tools">
			<?php if ( $fb_model && function_exists( 'fettlebox_core_model_url' ) ) : ?>
				<span class="mymodel" data-mymodel>
					<a href="<?php echo esc_url( fettlebox_core_model_url( $fb_model ) ); ?>" title="<?php esc_attr_e( 'Parts for your saved model', 'fettlebox' ); ?>"><?php fettlebox_the_icon( 'check' ); ?> <code><?php echo esc_html( strtoupper( $fb_model ) ); ?></code></a>
					<button type="button" data-clear-model aria-label="<?php esc_attr_e( 'Forget my model number', 'fettlebox' ); ?>"><?php fettlebox_the_icon( 'close' ); ?></button>
				</span>
			<?php endif; ?>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="head-tool" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php fettlebox_the_icon( 'user' ); ?><span class="head-tool__label"><?php is_user_logged_in() ? esc_html_e( 'Account', 'fettlebox' ) : esc_html_e( 'Sign in', 'fettlebox' ); ?></span></a>
				<a class="head-tool head-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php fettlebox_the_icon( 'cart' ); ?><span class="head-tool__label"><?php esc_html_e( 'Cart', 'fettlebox' ); ?></span>
					<?php $fb_count = fettlebox_cart_count(); ?>
					<span class="cart-count" data-count="<?php echo esc_attr( $fb_count ); ?>"><?php echo esc_html( $fb_count ); ?><span class="screen-reader-text"> <?php esc_html_e( 'items in cart', 'fettlebox' ); ?></span></span>
				</a>
			<?php endif; ?>
			<button class="head-tool menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false"><?php fettlebox_the_icon( 'menu' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'fettlebox' ); ?></span></button>
		</div>
	</div>

	<div class="navbar" id="site-nav">
		<div class="wrap">
			<button class="head-tool nav-close" type="button" aria-controls="site-nav"><?php fettlebox_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'fettlebox' ); ?></span></button>
			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Main', 'fettlebox' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'fettlebox_menu_fallback',
						'depth'          => 2,
					)
				);
				?>
			</nav>
			<div class="navbar__promise">
				<span><?php fettlebox_the_icon( 'shield' ); ?><?php esc_html_e( 'Fit guarantee', 'fettlebox' ); ?></span>
				<?php /* translators: %s: cut-off time */ ?>
				<span><?php fettlebox_the_icon( 'truck' ); ?><?php echo esc_html( sprintf( __( 'Order by %s, ships today', 'fettlebox' ), fettlebox_opt( 'cutoff' ) ) ); ?></span>
			</div>
		</div>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
