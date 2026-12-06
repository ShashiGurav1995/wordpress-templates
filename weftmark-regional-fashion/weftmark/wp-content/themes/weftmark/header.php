<?php
/**
 * Header: announcement, brand, search, account/bag, category bar.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$weftmark_wc = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'weftmark' ); ?></a>

<?php $weftmark_announce = weftmark_mod( 'weftmark_announce' ); ?>
<?php if ( $weftmark_announce ) : ?>
	<div class="wm-announce"><div class="wm-wrap"><p><?php echo esc_html( $weftmark_announce ); ?></p></div></div>
<?php endif; ?>

<header class="wm-header">
	<div class="wm-wrap wm-header__row">
		<button type="button" class="wm-nav-toggle" aria-controls="wm-nav" aria-expanded="false">
			<?php echo weftmark_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'weftmark' ); ?></span>
		</button>

		<?php weftmark_brand(); ?>

		<form role="search" method="get" class="wm-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="wm-search-field"><?php esc_html_e( 'Search Weftmark', 'weftmark' ); ?></label>
			<?php echo weftmark_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<input type="search" id="wm-search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search Ajrakh, ikat, Kutch, kurta…', 'weftmark' ); ?>">
			<?php if ( $weftmark_wc ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
		</form>

		<nav class="wm-header__actions" aria-label="<?php esc_attr_e( 'Account and bag', 'weftmark' ); ?>">
			<a class="wm-header__link wm-hide-sm" href="<?php echo esc_url( weftmark_booking_url( 'home-tryon' ) ); ?>">
				<?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Try at home', 'weftmark' ); ?></span>
			</a>
			<?php if ( $weftmark_wc ) : ?>
				<a class="wm-header__link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php echo weftmark_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="wm-hide-sm"><?php echo is_user_logged_in() ? esc_html__( 'Account', 'weftmark' ) : esc_html__( 'Sign in', 'weftmark' ); ?></span>
				</a>
				<a class="wm-header__link wm-header__bag" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php echo weftmark_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="wm-hide-sm"><?php esc_html_e( 'Bag', 'weftmark' ); ?></span>
					<span class="wm-cart-count"><?php echo esc_html( weftmark_cart_count() ); ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'items in your bag', 'weftmark' ); ?></span>
				</a>
			<?php endif; ?>
		</nav>
	</div>

	<nav class="wm-catbar" id="wm-nav" aria-label="<?php esc_attr_e( 'Shop by category', 'weftmark' ); ?>">
		<div class="wm-wrap">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'wm-catbar__list',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} elseif ( $weftmark_wc ) {
				$weftmark_cats = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'parent'     => 0,
						'hide_empty' => true,
						'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
					)
				);
				echo '<ul class="wm-catbar__list"><li><a href="' . esc_url( weftmark_shop_url() ) . '">' . esc_html__( 'Shop all', 'weftmark' ) . '</a></li>';
				if ( $weftmark_cats && ! is_wp_error( $weftmark_cats ) ) {
					foreach ( $weftmark_cats as $weftmark_cat ) {
						echo '<li><a href="' . esc_url( get_term_link( $weftmark_cat ) ) . '">' . esc_html( $weftmark_cat->name ) . '</a></li>';
					}
				}
				echo '</ul>';
			}
			?>
		</div>
	</nav>
</header>
