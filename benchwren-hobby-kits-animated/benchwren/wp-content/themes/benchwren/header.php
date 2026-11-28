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
<div class="bw-intro-stage" data-bw-intro>
	<div class="bwi-box" aria-hidden="true">
		<span class="bwi-lid"><span><?php esc_html_e( 'Kit No. 01', 'benchwren' ); ?></span></span>
		<span class="bwi-front"><span class="bwi-label">BENCHWREN</span><span class="bwi-sub"><?php esc_html_e( 'Handle with joy', 'benchwren' ); ?></span></span>
	</div>
	<svg class="bwi-logo" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
		<polygon class="bwi-p" style="--i:0;--fx:-60px;--fy:120px;--fr:-140deg" points="7,9 15.5,25 19.5,21" fill="#c9a24a"/>
		<polygon class="bwi-p" style="--i:1;--fx:10px;--fy:140px;--fr:90deg" points="15.5,25 19.5,21 28,17 31,26" fill="#e0562b"/>
		<polygon class="bwi-p" style="--i:2;--fx:40px;--fy:110px;--fr:200deg" points="28,17 35.5,15.5 38.5,21 31,26" fill="#b5401c"/>
		<polygon class="bwi-p" style="--i:3;--fx:70px;--fy:130px;--fr:-80deg" points="38,18.6 44,20.4 38.5,21.6" fill="#1d2a24"/>
		<polygon class="bwi-p" style="--i:4;--fx:-20px;--fy:100px;--fr:160deg" points="15.5,25 31,26 26.5,34.5 19,33" fill="#f1a27f"/>
		<circle class="bwi-p" style="--i:5;--fx:30px;--fy:150px;--fr:0deg" cx="34.4" cy="19" r="1.15" fill="#fbf7ef"/>
		<path class="bwi-p" style="--i:6;--fx:-40px;--fy:90px;--fr:45deg" d="M21.5 33.6l-.8 4.4M26.2 34.2l.9 3.8" stroke="#1d2a24" stroke-width="1.4" stroke-linecap="round"/>
		<g class="bwi-p" style="--i:7;--fx:0px;--fy:80px;--fr:0deg"><rect x="5" y="38" width="38" height="3.2" rx="1.6" fill="#1d2a24"/><rect x="9" y="40" width="3" height="6" rx="1" fill="#1d2a24"/><rect x="36" y="40" width="3" height="6" rx="1" fill="#1d2a24"/></g>
	</svg>
	<p class="bwi-word" aria-hidden="true"><?php foreach ( str_split( 'BENCHWREN' ) as $benchwren_n => $benchwren_ch ) : ?><span style="--i:<?php echo (int) $benchwren_n; ?>"><?php echo esc_html( $benchwren_ch ); ?></span><?php endforeach; ?></p>
	<button class="bwi-skip" type="button" data-bw-intro-skip><?php esc_html_e( 'Skip intro', 'benchwren' ); ?></button>
</div>
<div class="bw-flaps" aria-hidden="true"><i class="bwf bwf--l"></i><i class="bwf bwf--r"></i><i class="bwf bwf--t"></i><i class="bwf bwf--b"></i><i class="bwf-tape"><b></b></i></div>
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
			<a class="button button--sm button--accent header-cta" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php benchwren_the_icon( 'video' ); ?><span><?php echo esc_html_x( 'Book', 'header button, first word', 'benchwren' ); ?><span class="cta-more"> <?php echo esc_html_x( 'a build-along', 'header button, rest', 'benchwren' ); ?></span></span></a>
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
