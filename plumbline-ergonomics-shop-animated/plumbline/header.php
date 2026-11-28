<?php
/**
 * Site header.
 *
 * @package Plumbline
 */

$plumbline_has_wc = class_exists( 'WooCommerce' );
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
<div class="pl-loader" aria-hidden="true">
	<div class="pl-loader__panel pl-loader__panel--l"></div>
	<div class="pl-loader__panel pl-loader__panel--r"></div>
	<div class="pl-loader__inner">
		<svg class="pl-loader__bob" viewBox="0 0 80 150" focusable="false">
			<g class="pl-loader__swing">
				<circle cx="40" cy="8" r="5" fill="none" stroke="#f4e4c4" stroke-width="3"/>
				<path d="M40 13v74" stroke="#f4e4c4" stroke-width="2.5" stroke-linecap="round"/>
				<path d="M22 90c11-5 25-5 36 0l-18 40z" fill="#c2872b"/>
			</g>
		</svg>
		<span class="pl-loader__line"></span>
		<span class="pl-loader__word"><span>p</span><span>l</span><span>u</span><span>m</span><span>b</span><em><span>l</span><span>i</span><span>n</span><span>e</span></em></span>
	</div>
</div>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'plumbline' ); ?></a>

<?php if ( plumbline_opt( 'announcement' ) ) : ?>
	<div class="announce"><?php echo esc_html( plumbline_opt( 'announcement' ) ); ?></div>
<?php endif; ?>

<header class="site-header" id="site-header">
	<div class="container header-row">
		<button class="icon-btn nav-toggle" type="button" aria-controls="mobile-drawer" aria-expanded="false" data-drawer-open>
			<?php plumbline_the_icon( 'menu' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'plumbline' ); ?></span>
		</button>

		<?php plumbline_brand(); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'plumbline' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'plumbline_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<button class="icon-btn" type="button" aria-controls="search-panel" aria-expanded="false" data-search-toggle>
				<?php plumbline_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search products', 'plumbline' ); ?></span>
			</button>
			<?php if ( $plumbline_has_wc ) : ?>
				<a class="icon-btn icon-btn--account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php plumbline_the_icon( 'user' ); ?><span class="screen-reader-text"><?php esc_html_e( 'My account', 'plumbline' ); ?></span>
				</a>
				<a class="icon-btn" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php plumbline_the_icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'plumbline' ); ?></span>
					<?php $plumbline_count = plumbline_cart_count(); ?>
					<span class="cart-count" data-count="<?php echo esc_attr( $plumbline_count ); ?>"><?php echo $plumbline_count ? esc_html( $plumbline_count ) : ''; ?></span>
				</a>
			<?php endif; ?>
			<a class="button button--sm header-book" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Free fit session', 'plumbline' ); ?></a>
		</div>
	</div>

	<div class="search-panel" id="search-panel" hidden>
		<div class="container">
			<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="header-search"><?php esc_html_e( 'Search products', 'plumbline' ); ?></label>
				<input type="search" id="header-search" name="s" placeholder="<?php esc_attr_e( 'Search chairs, desks, monitor arms…', 'plumbline' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
				<?php if ( $plumbline_has_wc ) : ?>
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
				<button class="button" type="submit"><?php esc_html_e( 'Search', 'plumbline' ); ?></button>
			</form>
			<div class="search-suggest">
				<span><?php esc_html_e( 'Popular:', 'plumbline' ); ?></span>
				<?php foreach ( array_slice( plumbline_default_categories(), 0, 4, true ) as $plumbline_slug => $plumbline_cat ) : ?>
					<a class="chip" href="<?php echo esc_url( plumbline_category_url( $plumbline_slug ) ); ?>"><?php echo esc_html( $plumbline_cat[0] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</header>

<div class="drawer" id="mobile-drawer" hidden>
	<button class="drawer-backdrop" type="button" data-drawer-close tabindex="-1" aria-hidden="true"></button>
	<div class="drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'plumbline' ); ?>">
		<div class="drawer-head">
			<?php plumbline_brand(); ?>
			<button class="icon-btn" type="button" data-drawer-close><?php plumbline_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'plumbline' ); ?></span></button>
		</div>
		<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Mobile', 'plumbline' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'plumbline_menu_fallback',
				)
			);
			?>
		</nav>
		<div class="drawer-links">
			<a class="button button--primary button--block" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php plumbline_the_icon( 'video' ); ?> <?php esc_html_e( 'Book a free fit session', 'plumbline' ); ?></a>
			<?php if ( $plumbline_has_wc ) : ?>
				<a class="button button--ghost button--block" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'plumbline' ); ?></a>
			<?php endif; ?>
			<a class="button button--ghost button--block" href="<?php echo esc_url( plumbline_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track an order', 'plumbline' ); ?></a>
		</div>
	</div>
</div>

<main id="main" class="site-main" tabindex="-1">
