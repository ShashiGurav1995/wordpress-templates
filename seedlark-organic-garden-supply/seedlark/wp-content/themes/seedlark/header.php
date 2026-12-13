<?php
/**
 * Site header: announcement, brand, category search, utilities, category bar.
 *
 * @package Seedlark
 */

$seedlark_has_wc  = function_exists( 'wc_get_page_permalink' );
$seedlark_account = $seedlark_has_wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$seedlark_cart    = $seedlark_has_wc ? wc_get_cart_url() : home_url( '/' );
$seedlark_track   = seedlark_page_url_by_template( 'page-templates/template-order-status.php', $seedlark_account );
$seedlark_cat_q   = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'seedlark' ); ?></a>

<?php if ( seedlark_opt( 'seedlark_announce' ) ) : ?>
	<div class="sl-announce"><?php echo wp_kses_post( seedlark_opt( 'seedlark_announce' ) ); ?></div>
<?php endif; ?>

<header class="sl-header">
	<div class="sl-container sl-header__top">
		<div class="sl-header__brand">
			<button class="sl-menu-toggle" type="button" aria-controls="sl-nav" aria-expanded="false">
				<?php echo seedlark_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'seedlark' ); ?></span>
			</button>
			<?php seedlark_brand(); ?>
		</div>

		<form class="sl-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $seedlark_has_wc ) : ?>
				<label class="screen-reader-text" for="sl-search-cat"><?php esc_html_e( 'Department', 'seedlark' ); ?></label>
				<select id="sl-search-cat" name="product_cat">
					<option value=""><?php esc_html_e( 'All supplies', 'seedlark' ); ?></option>
					<?php foreach ( seedlark_top_categories( 10 ) as $seedlark_cat ) : ?>
						<option value="<?php echo esc_attr( $seedlark_cat->slug ); ?>" <?php selected( $seedlark_cat_q, $seedlark_cat->slug ); ?>><?php echo esc_html( $seedlark_cat->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<label class="screen-reader-text" for="sl-search-q"><?php esc_html_e( 'Search the store', 'seedlark' ); ?></label>
			<input id="sl-search-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search compost, heirloom tomato, neem oil…', 'seedlark' ); ?>">
			<button type="submit"><?php echo seedlark_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'seedlark' ); ?></span></button>
		</form>

		<nav class="sl-utility" aria-label="<?php esc_attr_e( 'Account', 'seedlark' ); ?>">
			<a href="<?php echo esc_url( $seedlark_track ); ?>"><?php echo seedlark_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="sl-utility__label"><?php esc_html_e( 'Track order', 'seedlark' ); ?></span></a>
			<a href="<?php echo esc_url( $seedlark_account ); ?>"><?php echo seedlark_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="sl-utility__label"><?php echo is_user_logged_in() ? esc_html__( 'Account', 'seedlark' ) : esc_html__( 'Sign in', 'seedlark' ); ?></span></a>
			<a class="sl-cart-link" href="<?php echo esc_url( $seedlark_cart ); ?>"><?php echo seedlark_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Cart', 'seedlark' ); ?></span><span class="cart-count"><?php echo esc_html( seedlark_cart_count() ); ?></span></a>
		</nav>
	</div>

	<nav id="sl-nav" class="sl-nav" aria-label="<?php esc_attr_e( 'Shop departments', 'seedlark' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'seedlark_menu_fallback',
			)
		);
		?>
	</nav>
</header>

<main id="main" class="sl-main">
