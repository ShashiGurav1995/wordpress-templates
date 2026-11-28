<?php
/**
 * Site header.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$hemkind_announcement = hemkind_option( 'hemkind_announcement' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#13303A">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'hemkind' ); ?></a>

<?php if ( $hemkind_announcement ) : ?>
	<div class="announcement"><p><?php echo esc_html( $hemkind_announcement ); ?></p></div>
<?php endif; ?>

<header class="site-header">
	<div class="wrap header-main">
		<button class="icon-button menu-toggle" type="button" aria-controls="mobile-nav" aria-expanded="false">
			<?php echo hemkind_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'hemkind' ); ?></span>
		</button>

		<?php hemkind_brand(); ?>

		<nav class="primary-menu" aria-label="<?php esc_attr_e( 'Primary', 'hemkind' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'hemkind_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-tools">
			<button class="icon-button panel-toggle" type="button" aria-controls="hk-search" aria-expanded="false">
				<?php echo hemkind_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search products', 'hemkind' ); ?></span>
			</button>
			<button class="icon-button panel-toggle" type="button" aria-controls="hk-a11y" aria-expanded="false">
				<?php echo hemkind_icon( 'access' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Display and accessibility settings', 'hemkind' ); ?></span>
			</button>
			<a class="icon-button hide-sm" href="<?php echo esc_url( hemkind_wc_url( 'myaccount' ) ); ?>">
				<?php echo hemkind_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'My account', 'hemkind' ); ?></span>
			</a>
			<a class="icon-button cart-link" href="<?php echo esc_url( hemkind_wc_url( 'cart' ) ); ?>">
				<?php echo hemkind_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'hemkind' ); ?></span>
				<span class="cart-count" aria-hidden="true"><?php echo esc_html( hemkind_cart_count() ); ?></span>
			</a>
		</div>
	</div>

	<div id="hk-search" class="header-panel search-panel" hidden>
		<div class="wrap">
			<form class="product-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="hk-search-input"><?php esc_html_e( 'Search adaptive clothing & accessories', 'hemkind' ); ?></label>
				<div class="product-search-row">
					<input id="hk-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Try “magnetic shirt” or “wheelchair trousers”', 'hemkind' ); ?>" autocomplete="off">
					<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
					<button type="submit" class="button button--dark"><?php esc_html_e( 'Search', 'hemkind' ); ?></button>
				</div>
			</form>
			<p class="search-suggest">
				<span><?php esc_html_e( 'Popular:', 'hemkind' ); ?></span>
				<?php
				foreach ( array( __( 'magnetic shirt', 'hemkind' ), __( 'side zip', 'hemkind' ), __( 'open back', 'hemkind' ), __( 'tagless', 'hemkind' ), __( 'easy shoes', 'hemkind' ) ) as $hemkind_term ) {
					printf( '<a href="%s">%s</a>', esc_url( add_query_arg( array( 's' => $hemkind_term, 'post_type' => 'product' ), home_url( '/' ) ) ), esc_html( $hemkind_term ) );
				}
				?>
			</p>
		</div>
	</div>

	<div id="hk-a11y" class="header-panel a11y-panel" hidden>
		<div class="wrap a11y-grid">
			<div>
				<p class="a11y-title"><?php esc_html_e( 'Make this site easier to use', 'hemkind' ); ?></p>
				<p class="a11y-note"><?php esc_html_e( 'Your choices are saved on this device.', 'hemkind' ); ?></p>
			</div>
			<div class="a11y-group" role="group" aria-label="<?php esc_attr_e( 'Text size', 'hemkind' ); ?>">
				<span class="a11y-label"><?php esc_html_e( 'Text size', 'hemkind' ); ?></span>
				<div class="segmented">
					<button type="button" data-a11y="text" data-value="" aria-pressed="true">A</button>
					<button type="button" data-a11y="text" data-value="large" aria-pressed="false" class="t-lg">A+</button>
					<button type="button" data-a11y="text" data-value="xl" aria-pressed="false" class="t-xl">A++</button>
				</div>
			</div>
			<div class="a11y-group" role="group" aria-label="<?php esc_attr_e( 'Display options', 'hemkind' ); ?>">
				<span class="a11y-label"><?php esc_html_e( 'Display', 'hemkind' ); ?></span>
				<div class="a11y-toggles">
					<button type="button" data-a11y="contrast" aria-pressed="false"><?php esc_html_e( 'High contrast', 'hemkind' ); ?></button>
					<button type="button" data-a11y="links" aria-pressed="false"><?php esc_html_e( 'Underline links', 'hemkind' ); ?></button>
					<button type="button" data-a11y="motion" aria-pressed="false"><?php esc_html_e( 'Reduce motion', 'hemkind' ); ?></button>
				</div>
			</div>
			<button type="button" class="a11y-reset" data-a11y-reset><?php esc_html_e( 'Reset', 'hemkind' ); ?></button>
		</div>
	</div>
</header>

<div id="mobile-nav" class="mobile-nav" hidden>
	<div class="mobile-nav-head">
		<?php hemkind_brand( 'brand--mobile' ); ?>
		<button class="icon-button menu-close" type="button">
			<?php echo hemkind_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'hemkind' ); ?></span>
		</button>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Mobile', 'hemkind' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 2,
				'fallback_cb'    => 'hemkind_menu_fallback',
			)
		);
		?>
	</nav>
	<div class="mobile-nav-extra">
		<a href="<?php echo esc_url( hemkind_wc_url( 'myaccount' ) ); ?>"><?php echo hemkind_icon( 'user' ); // phpcs:ignore ?><?php esc_html_e( 'My account', 'hemkind' ); ?></a>
		<a href="<?php echo esc_url( hemkind_url( 'track' ) ); ?>"><?php echo hemkind_icon( 'box' ); // phpcs:ignore ?><?php esc_html_e( 'Track an order', 'hemkind' ); ?></a>
		<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', hemkind_option( 'hemkind_support_phone' ) ) ); ?>"><?php echo hemkind_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( hemkind_option( 'hemkind_support_phone' ) ); ?></a>
	</div>
</div>
<div class="nav-scrim" hidden></div>

<main id="main" class="site-main" tabindex="-1">
