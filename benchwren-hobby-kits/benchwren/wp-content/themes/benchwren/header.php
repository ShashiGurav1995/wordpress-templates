<?php
/**
 * Site header.
 *
 * @package Benchwren
 */

$benchwren_has_wc = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'benchwren' ); ?></a>

<?php if ( benchwren_opt( 'announcement' ) ) : ?>
	<div class="announcement"><div class="container"><?php benchwren_the_icon( 'spark' ); ?><span><?php echo esc_html( benchwren_opt( 'announcement' ) ); ?></span></div></div>
<?php endif; ?>

<header class="site-header" id="site-header">
	<div class="container header-row">
		<button class="icon-btn nav-toggle" type="button" aria-controls="mobile-drawer" aria-expanded="false" data-drawer-open>
			<?php benchwren_the_icon( 'menu' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'benchwren' ); ?></span>
		</button>

		<?php benchwren_brand(); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'benchwren' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'benchwren_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<button class="icon-btn" type="button" aria-controls="search-panel" aria-expanded="false" data-search-toggle>
				<?php benchwren_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search kits', 'benchwren' ); ?></span>
			</button>
			<?php if ( $benchwren_has_wc ) : ?>
				<a class="icon-btn icon-btn--account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php benchwren_the_icon( 'user' ); ?><span class="screen-reader-text"><?php esc_html_e( 'My account', 'benchwren' ); ?></span>
				</a>
				<a class="icon-btn icon-btn--cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php benchwren_the_icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'benchwren' ); ?></span>
					<?php $benchwren_count = benchwren_cart_count(); ?>
					<span class="cart-count" data-count="<?php echo esc_attr( $benchwren_count ); ?>"><?php echo $benchwren_count ? esc_html( $benchwren_count ) : ''; ?></span>
				</a>
			<?php endif; ?>
			<a class="button button--sm button--accent header-cta" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a build-along', 'benchwren' ); ?></a>
		</div>
	</div>

	<div class="search-panel" id="search-panel" hidden>
		<div class="container">
			<?php get_search_form(); ?>
			<div class="chip-row search-suggest">
				<span><?php esc_html_e( 'Popular:', 'benchwren' ); ?></span>
				<?php foreach ( array_slice( benchwren_default_categories(), 0, 4, true ) as $benchwren_slug => $benchwren_cat ) : ?>
					<a class="chip" href="<?php echo esc_url( benchwren_category_url( $benchwren_slug ) ); ?>"><?php echo esc_html( $benchwren_cat[0] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</header>

<div class="drawer" id="mobile-drawer" hidden>
	<button class="drawer-backdrop" type="button" data-drawer-close tabindex="-1" aria-hidden="true"></button>
	<div class="drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'benchwren' ); ?>">
		<div class="drawer-head">
			<?php benchwren_brand(); ?>
			<button class="icon-btn" type="button" data-drawer-close><?php benchwren_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'benchwren' ); ?></span></button>
		</div>
		<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Mobile', 'benchwren' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'benchwren_menu_fallback',
				)
			);
			?>
		</nav>
		<p class="drawer-label"><?php esc_html_e( 'Shop by craft', 'benchwren' ); ?></p>
		<div class="chip-row">
			<?php foreach ( benchwren_default_categories() as $benchwren_slug => $benchwren_cat ) : ?>
				<a class="chip" href="<?php echo esc_url( benchwren_category_url( $benchwren_slug ) ); ?>"><?php echo esc_html( $benchwren_cat[0] ); ?></a>
			<?php endforeach; ?>
		</div>
		<div class="drawer-links">
			<a class="button button--accent button--block" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php benchwren_the_icon( 'video' ); ?> <?php esc_html_e( 'Book a build-along', 'benchwren' ); ?></a>
			<?php if ( $benchwren_has_wc ) : ?>
				<a class="button button--ghost button--block" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'benchwren' ); ?></a>
			<?php endif; ?>
			<a class="button button--ghost button--block" href="<?php echo esc_url( benchwren_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track an order', 'benchwren' ); ?></a>
		</div>
	</div>
</div>

<main id="main" class="site-main" tabindex="-1">
