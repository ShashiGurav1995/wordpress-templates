<?php
/**
 * Site header.
 *
 * @package Brimloop
 */

$brimloop_has_wc = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'brimloop' ); ?></a>

<?php if ( brimloop_opt( 'announcement' ) ) : ?>
	<div class="announcement"><div class="container"><?php brimloop_the_icon( 'spark' ); ?><span><?php echo esc_html( brimloop_opt( 'announcement' ) ); ?></span></div></div>
<?php endif; ?>

<header class="site-header" id="site-header">
	<div class="container header-row">
		<button class="icon-btn nav-toggle" type="button" aria-controls="mobile-drawer" aria-expanded="false" data-drawer-open>
			<?php brimloop_the_icon( 'menu' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'brimloop' ); ?></span>
		</button>

		<?php brimloop_brand(); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'brimloop' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'brimloop_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<button class="icon-btn" type="button" aria-controls="search-panel" aria-expanded="false" data-search-toggle>
				<?php brimloop_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search products', 'brimloop' ); ?></span>
			</button>
			<?php if ( $brimloop_has_wc ) : ?>
				<a class="icon-btn icon-btn--account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php brimloop_the_icon( 'user' ); ?><span class="screen-reader-text"><?php esc_html_e( 'My account', 'brimloop' ); ?></span>
				</a>
				<a class="icon-btn icon-btn--cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php brimloop_the_icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'brimloop' ); ?></span>
					<?php $brimloop_count = brimloop_cart_count(); ?>
					<span class="cart-count" data-count="<?php echo esc_attr( $brimloop_count ); ?>"><?php echo $brimloop_count ? esc_html( $brimloop_count ) : ''; ?></span>
				</a>
			<?php endif; ?>
			<a class="button button--sm button--accent header-cta" href="<?php echo esc_url( brimloop_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Join Refill Club', 'brimloop' ); ?></a>
		</div>
	</div>

	<div class="search-panel" id="search-panel" hidden>
		<div class="container">
			<?php get_search_form(); ?>
			<div class="chip-row search-suggest">
				<span><?php esc_html_e( 'Popular:', 'brimloop' ); ?></span>
				<?php foreach ( array_slice( brimloop_default_categories(), 0, 4, true ) as $brimloop_slug => $brimloop_cat ) : ?>
					<a class="chip" href="<?php echo esc_url( brimloop_category_url( $brimloop_slug ) ); ?>"><?php echo esc_html( $brimloop_cat[0] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</header>

<div class="drawer" id="mobile-drawer" hidden>
	<button class="drawer-backdrop" type="button" data-drawer-close tabindex="-1" aria-hidden="true"></button>
	<div class="drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'brimloop' ); ?>">
		<div class="drawer-head">
			<?php brimloop_brand(); ?>
			<button class="icon-btn" type="button" data-drawer-close><?php brimloop_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'brimloop' ); ?></span></button>
		</div>
		<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Mobile', 'brimloop' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'brimloop_menu_fallback',
				)
			);
			?>
		</nav>
		<p class="drawer-label"><?php esc_html_e( 'Shop by room', 'brimloop' ); ?></p>
		<div class="chip-row">
			<?php foreach ( brimloop_default_categories() as $brimloop_slug => $brimloop_cat ) : ?>
				<a class="chip" href="<?php echo esc_url( brimloop_category_url( $brimloop_slug ) ); ?>"><?php echo esc_html( $brimloop_cat[0] ); ?></a>
			<?php endforeach; ?>
		</div>
		<div class="drawer-links">
			<a class="button button--accent button--block" href="<?php echo esc_url( brimloop_page_url( 'pricing' ) ); ?>"><?php brimloop_the_icon( 'refresh' ); ?> <?php esc_html_e( 'Join Refill Club', 'brimloop' ); ?></a>
			<?php if ( $brimloop_has_wc ) : ?>
				<a class="button button--ghost button--block" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'brimloop' ); ?></a>
			<?php endif; ?>
			<a class="button button--ghost button--block" href="<?php echo esc_url( brimloop_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track an order', 'brimloop' ); ?></a>
		</div>
	</div>
</div>

<main id="main" class="site-main" tabindex="-1">
