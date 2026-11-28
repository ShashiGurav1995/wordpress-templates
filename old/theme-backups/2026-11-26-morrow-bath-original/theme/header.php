<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="topline">
	<div class="wrap">
		<span>Thoughtful essentials for a lighter daily routine</span>
		<span>
			<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>">Order status</a>
			· <a href="<?php echo esc_url( home_url( '/refill-consultation/' ) ); ?>">Refill support</a>
		</span>
	</div>
</div>
<header class="site-header">
	<div class="wrap header-inner">
		<nav class="desktop-nav" aria-label="Primary navigation">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-menu',
					'fallback_cb'    => 'morrow_bath_menu_fallback',
				)
			);
			?>
		</nav>
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Morrow Bath home">
			<span class="brand-mark"><i></i></span>
			<span>morrow</span>
		</a>
		<div class="header-actions">
			<button class="header-button js-search" type="button" aria-label="Search products" aria-expanded="false" aria-controls="site-search">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6"/><path d="m15 15 5 5"/></svg>
			</button>
			<a class="header-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>" aria-label="Account">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.2"/><path d="M5 20c.8-3.7 3.1-5.5 7-5.5s6.2 1.8 7 5.5"/></svg>
			</a>
			<a class="header-button" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" aria-label="Bag">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg>
				<span class="cart-count"><?php echo esc_html( morrow_bath_cart_count() ); ?></span>
			</a>
			<button class="header-button menu-toggle js-menu" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-navigation">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
			</button>
		</div>
	</div>
	<nav class="mobile-nav js-mobile" id="mobile-navigation" aria-label="Mobile navigation">
		<div class="wrap">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-menu',
					'fallback_cb'    => 'morrow_bath_menu_fallback',
				)
			);
			?>
		</div>
	</nav>
</header>
<form class="search-bar js-search-bar" id="site-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" hidden>
	<div class="wrap">
		<label class="screen-reader-text" for="site-search-input">Search products</label>
		<input id="site-search-input" type="search" name="s" placeholder="Search products, ingredients, or routines">
		<input type="hidden" name="post_type" value="product">
		<button type="submit">Search</button>
	</div>
</form>
<main class="site-main">
