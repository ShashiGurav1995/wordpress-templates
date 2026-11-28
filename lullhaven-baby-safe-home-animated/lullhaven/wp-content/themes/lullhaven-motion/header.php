<?php
/**
 * Header.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

$lh_has_wc    = class_exists( 'WooCommerce' );
$lh_cart_url  = $lh_has_wc ? wc_get_cart_url() : '';
$lh_account   = $lh_has_wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$lh_compare   = function_exists( 'lhc_compare_page_url' ) ? lhc_compare_page_url() : '';
$lh_announce  = lullhaven_mod( 'lh_announcement' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'lullhaven-motion' ); ?></a>

<?php if ( $lh_announce ) : ?>
	<div class="lh-announce">
		<div class="lh-container lh-announce__inner">
			<p><?php echo esc_html( $lh_announce ); ?></p>
			<p class="lh-announce__support"><?php echo lullhaven_icon( 'chat', 16 ); // phpcs:ignore ?><?php echo esc_html( lullhaven_mod( 'lh_support_text' ) ); ?></p>
		</div>
	</div>
<?php endif; ?>

<header class="lh-header" id="masthead">
	<div class="lh-container lh-header__bar">
		<button type="button" class="lh-icon-btn lh-menu-toggle" aria-controls="lh-drawer" aria-expanded="false">
			<?php echo lullhaven_icon( 'menu' ); // phpcs:ignore ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'lullhaven-motion' ); ?></span>
		</button>

		<div class="lh-header__brand"><?php lullhaven_logo(); ?></div>

		<form class="lh-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-lh-search>
			<label for="lh-search-input" class="screen-reader-text"><?php esc_html_e( 'Search products', 'lullhaven-motion' ); ?></label>
			<input id="lh-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search crib sheets, toys, “PVC-free”…', 'lullhaven-motion' ); ?>" autocomplete="off" aria-autocomplete="list" aria-controls="lh-search-results" aria-expanded="false">
			<?php if ( $lh_has_wc ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button type="submit" class="lh-search__submit"><?php echo lullhaven_icon( 'search', 20 ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'lullhaven-motion' ); ?></span></button>
			<div class="lh-search__results" id="lh-search-results" role="listbox" hidden></div>
		</form>

		<nav class="lh-header__actions" aria-label="<?php esc_attr_e( 'Account and cart', 'lullhaven-motion' ); ?>">
			<?php if ( $lh_compare ) : ?>
				<a class="lh-icon-btn lh-hide-sm" href="<?php echo esc_url( $lh_compare ); ?>">
					<?php echo lullhaven_icon( 'scale' ); // phpcs:ignore ?>
					<span class="lh-icon-btn__label"><?php esc_html_e( 'Compare', 'lullhaven-motion' ); ?></span>
				</a>
			<?php endif; ?>
			<a class="lh-icon-btn" href="<?php echo esc_url( $lh_account ); ?>">
				<?php echo lullhaven_icon( 'user' ); // phpcs:ignore ?>
				<span class="lh-icon-btn__label"><?php echo is_user_logged_in() ? esc_html__( 'Account', 'lullhaven-motion' ) : esc_html__( 'Sign in', 'lullhaven-motion' ); ?></span>
			</a>
			<?php if ( $lh_has_wc ) : ?>
				<a class="lh-icon-btn lh-cart-btn" href="<?php echo esc_url( $lh_cart_url ); ?>" data-lh-cart-open aria-controls="lh-cart-drawer">
					<?php echo lullhaven_icon( 'bag' ); // phpcs:ignore ?>
					<span class="lh-icon-btn__label"><?php esc_html_e( 'Cart', 'lullhaven-motion' ); ?></span>
					<?php echo lullhaven_cart_count(); // phpcs:ignore ?>
				</a>
			<?php endif; ?>
		</nav>
	</div>

	<div class="lh-header__nav">
		<div class="lh-container lh-header__nav-inner">
			<nav class="lh-primary-nav" aria-label="<?php esc_attr_e( 'Shop categories', 'lullhaven-motion' ); ?>">
				<?php lullhaven_menu( 'primary', 'lh-menu lh-menu--primary' ); ?>
			</nav>
			<nav class="lh-utility-nav" aria-label="<?php esc_attr_e( 'Helpful links', 'lullhaven-motion' ); ?>">
				<?php
				if ( has_nav_menu( 'utility' ) ) {
					lullhaven_menu( 'utility', 'lh-menu lh-menu--utility', 1 );
				}
				?>
			</nav>
		</div>
	</div>
</header>

<div class="lh-overlay" data-lh-overlay hidden></div>

<aside class="lh-drawer lh-drawer--left" id="lh-drawer" aria-label="<?php esc_attr_e( 'Menu', 'lullhaven-motion' ); ?>" aria-hidden="true" tabindex="-1">
	<div class="lh-drawer__head">
		<?php lullhaven_logo(); ?>
		<button type="button" class="lh-icon-btn" data-lh-close><?php echo lullhaven_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'lullhaven-motion' ); ?></span></button>
	</div>
	<div class="lh-drawer__body">
		<nav aria-label="<?php esc_attr_e( 'Shop categories', 'lullhaven-motion' ); ?>"><?php lullhaven_menu( 'primary', 'lh-drawer-menu' ); ?></nav>
		<?php if ( has_nav_menu( 'utility' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Helpful links', 'lullhaven-motion' ); ?>"><?php lullhaven_menu( 'utility', 'lh-drawer-menu lh-drawer-menu--small', 1 ); ?></nav>
		<?php endif; ?>
		<p class="lh-drawer__support"><?php echo lullhaven_icon( 'chat', 18 ); // phpcs:ignore ?><?php echo esc_html( lullhaven_mod( 'lh_support_text' ) ); ?></p>
	</div>
</aside>

<?php if ( $lh_has_wc && ! ( is_cart() || is_checkout() ) ) : ?>
	<aside class="lh-drawer lh-drawer--right" id="lh-cart-drawer" aria-label="<?php esc_attr_e( 'Your cart', 'lullhaven-motion' ); ?>" aria-hidden="true" tabindex="-1">
		<div class="lh-drawer__head">
			<h2 class="lh-drawer__title"><?php esc_html_e( 'Your cart', 'lullhaven-motion' ); ?></h2>
			<button type="button" class="lh-icon-btn" data-lh-close><?php echo lullhaven_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close cart', 'lullhaven-motion' ); ?></span></button>
		</div>
		<div class="lh-drawer__body">
			<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
		</div>
	</aside>
<?php endif; ?>

<main id="content" class="lh-main">
