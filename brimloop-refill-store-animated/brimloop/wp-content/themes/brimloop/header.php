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

<div class="bl-intro-stage" data-bl-intro>
	<svg class="bli-bottle" viewBox="0 0 200 260" aria-hidden="true" focusable="false">
		<defs>
			<clipPath id="bli-clip"><path d="M78 40h44v26l18 20v136a14 14 0 01-14 14H74a14 14 0 01-14-14V86l18-20z"/></clipPath>
		</defs>
		<circle class="bli-loop" cx="100" cy="140" r="96" fill="none" stroke="#d7ff7a" stroke-width="6" stroke-linecap="round" stroke-dasharray="520 84" transform="rotate(-62 100 140)" pathLength="604"/>
		<path class="bli-arrow" d="M178 66l7 22-22-4" fill="none" stroke="#d7ff7a" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
		<g clip-path="url(#bli-clip)">
			<rect x="40" y="20" width="120" height="230" fill="#f8f2dc"/>
			<g class="bli-liquid">
				<path class="bli-wave" d="M-120 0q30-12 60 0t60 0 60 0 60 0 60 0 60 0 60 0v260h-420z" fill="#d7ff7a"/>
				<circle class="bli-bubble" cx="86" cy="60" r="5" fill="#fffdf8" opacity=".8"/>
				<circle class="bli-bubble bli-bubble--2" cx="114" cy="90" r="3.5" fill="#fffdf8" opacity=".8"/>
				<circle class="bli-bubble bli-bubble--3" cx="100" cy="120" r="4" fill="#fffdf8" opacity=".8"/>
			</g>
		</g>
		<path d="M78 40h44v26l18 20v136a14 14 0 01-14 14H74a14 14 0 01-14-14V86l18-20z" fill="none" stroke="#fffdf8" stroke-width="5" stroke-linejoin="round"/>
		<path class="bli-leaf" d="M100 40c-2-18 10-30 28-32-1 18-12 30-28 32z" fill="#34765f" stroke="#fffdf8" stroke-width="3" stroke-linejoin="round"/>
	</svg>
	<p class="bli-word" aria-hidden="true"><?php foreach ( preg_split( '//u', 'Brimloop', -1, PREG_SPLIT_NO_EMPTY ) as $brimloop_n => $brimloop_ch ) : ?><span style="--i:<?php echo (int) $brimloop_n; ?>"><?php echo esc_html( $brimloop_ch ); ?></span><?php endforeach; ?></p>
	<p class="bli-tag" aria-hidden="true"><?php esc_html_e( 'Fill. Use. Refill.', 'brimloop' ); ?></p>
	<button class="bli-skip" type="button" data-bl-intro-skip><?php esc_html_e( 'Skip intro', 'brimloop' ); ?></button>
</div>
<div class="bl-pour" aria-hidden="true"><svg viewBox="0 0 1200 80" preserveAspectRatio="none" focusable="false"><path d="M0 40q75-40 150 0t150 0 150 0 150 0 150 0 150 0 150 0 150 0V80H0z" fill="#d7ff7a"/><path d="M0 52q75-36 150 0t150 0 150 0 150 0 150 0 150 0 150 0 150 0V80H0z" fill="#173b36"/></svg></div>
<button class="bl-gauge" type="button" data-bl-gauge hidden>
	<svg viewBox="0 0 40 60" aria-hidden="true" focusable="false">
		<defs><clipPath id="bl-gauge-clip"><path d="M15 6h10v7l6 7v32a4 4 0 01-4 4H13a4 4 0 01-4-4V20l6-7z"/></clipPath></defs>
		<g clip-path="url(#bl-gauge-clip)"><rect x="0" y="0" width="40" height="60" fill="#fffdf8"/><rect class="bl-gauge__liquid" x="0" y="0" width="40" height="60" fill="#d7ff7a"/></g>
		<path d="M15 6h10v7l6 7v32a4 4 0 01-4 4H13a4 4 0 01-4-4V20l6-7z" fill="none" stroke="#173b36" stroke-width="2.4" stroke-linejoin="round"/>
		<path d="M20 26v16M14 32l6-6 6 6" fill="none" stroke="#173b36" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
	</svg>
	<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'brimloop' ); ?></span>
</button>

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
