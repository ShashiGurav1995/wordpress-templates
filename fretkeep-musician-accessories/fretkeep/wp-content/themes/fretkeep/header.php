<?php
/**
 * Site header.
 *
 * @package Fretkeep
 */

$fretkeep_has_wc = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'fretkeep' ); ?></a>

<?php if ( fretkeep_opt( 'announcement' ) ) : ?>
	<div class="announcement"><div class="container"><p><?php echo esc_html( fretkeep_opt( 'announcement' ) ); ?></p></div></div>
<?php endif; ?>

<header class="site-header" id="site-header">
	<div class="container header-row">
		<button class="icon-btn nav-toggle" type="button" aria-controls="mobile-drawer" aria-expanded="false" data-drawer-open>
			<?php fretkeep_the_icon( 'menu' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'fretkeep' ); ?></span>
		</button>

		<?php fretkeep_brand(); ?>

		<div class="header-search" id="search-panel">
			<?php get_search_form(); ?>
		</div>

		<div class="header-actions">
			<button class="icon-btn search-toggle" type="button" aria-controls="search-panel" aria-expanded="false" data-search-toggle>
				<?php fretkeep_the_icon( 'search' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search products', 'fretkeep' ); ?></span>
			</button>
			<?php if ( $fretkeep_has_wc ) : ?>
				<a class="icon-btn icon-btn--account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php fretkeep_the_icon( 'user' ); ?><span class="screen-reader-text"><?php esc_html_e( 'My account', 'fretkeep' ); ?></span>
				</a>
				<a class="icon-btn icon-btn--cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php fretkeep_the_icon( 'bag' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'fretkeep' ); ?></span>
					<?php $fretkeep_count = fretkeep_cart_count(); ?>
					<span class="cart-count" data-count="<?php echo esc_attr( $fretkeep_count ); ?>"><?php echo $fretkeep_count ? esc_html( $fretkeep_count ) : ''; ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>

	<div class="nav-row">
		<div class="container nav-row__inner">
			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'fretkeep' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'fretkeep_menu_fallback',
					)
				);
				?>
			</nav>
			<nav class="instrument-nav" aria-label="<?php esc_attr_e( 'Shop by instrument', 'fretkeep' ); ?>">
				<ul>
					<?php foreach ( fretkeep_instruments() as $fretkeep_slug => $fretkeep_inst ) : ?>
						<li><a href="<?php echo esc_url( fretkeep_instrument_url( $fretkeep_slug ) ); ?>"><?php echo esc_html( $fretkeep_inst[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>
</header>

<div class="drawer" id="mobile-drawer" hidden>
	<button class="drawer-backdrop" type="button" data-drawer-close tabindex="-1" aria-hidden="true"></button>
	<div class="drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'fretkeep' ); ?>">
		<div class="drawer-head">
			<?php fretkeep_brand(); ?>
			<button class="icon-btn" type="button" data-drawer-close><?php fretkeep_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'fretkeep' ); ?></span></button>
		</div>
		<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Mobile', 'fretkeep' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'fretkeep_menu_fallback',
				)
			);
			?>
		</nav>
		<p class="drawer-label"><?php esc_html_e( 'Shop by instrument', 'fretkeep' ); ?></p>
		<div class="chip-row">
			<?php foreach ( fretkeep_instruments() as $fretkeep_slug => $fretkeep_inst ) : ?>
				<a class="chip" href="<?php echo esc_url( fretkeep_instrument_url( $fretkeep_slug ) ); ?>"><?php echo esc_html( $fretkeep_inst[0] ); ?></a>
			<?php endforeach; ?>
		</div>
		<p class="drawer-label"><?php esc_html_e( 'Shop by category', 'fretkeep' ); ?></p>
		<div class="chip-row">
			<?php foreach ( fretkeep_default_categories() as $fretkeep_slug => $fretkeep_cat ) : ?>
				<a class="chip" href="<?php echo esc_url( fretkeep_category_url( $fretkeep_slug ) ); ?>"><?php echo esc_html( $fretkeep_cat[0] ); ?></a>
			<?php endforeach; ?>
		</div>
		<div class="drawer-links">
			<a class="button button--accent button--block" href="<?php echo esc_url( fretkeep_page_url( 'booking' ) ); ?>"><?php fretkeep_the_icon( 'wrench' ); ?> <?php esc_html_e( 'Book a setup', 'fretkeep' ); ?></a>
			<?php if ( $fretkeep_has_wc ) : ?>
				<a class="button button--ghost button--block" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'fretkeep' ); ?></a>
			<?php endif; ?>
			<a class="button button--ghost button--block" href="<?php echo esc_url( fretkeep_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track an order', 'fretkeep' ); ?></a>
		</div>
	</div>
</div>

<main id="main" class="site-main" tabindex="-1">
