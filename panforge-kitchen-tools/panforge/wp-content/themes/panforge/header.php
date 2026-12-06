<?php
/**
 * Site header: announcement bar, brand, department search, account/cart and category bar.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$panforge_has_wc = class_exists( 'WooCommerce' );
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
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'panforge' ); ?></a>

<?php $panforge_announce = panforge_mod( 'panforge_announce' ); ?>
<?php if ( $panforge_announce ) : ?>
	<div class="pf-announce">
		<div class="pf-wrap">
			<p><?php echo esc_html( $panforge_announce ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Quick links', 'panforge' ); ?>">
				<a href="<?php echo esc_url( panforge_page_url_by_template( 'page-templates/template-order-status.php' ) ); ?>"><?php esc_html_e( 'Track order', 'panforge' ); ?></a>
				<a href="<?php echo esc_url( panforge_page_url_by_template( 'page-templates/template-booking.php' ) ); ?>"><?php esc_html_e( 'Sharpening & classes', 'panforge' ); ?></a>
				<a href="<?php echo esc_url( panforge_page_url_by_template( 'page-templates/template-pricing.php' ) ); ?>"><?php esc_html_e( 'Keep Sharp plans', 'panforge' ); ?></a>
				<?php $panforge_contact = get_page_by_path( 'contact' ); ?>
				<?php if ( $panforge_contact && 'publish' === $panforge_contact->post_status ) : ?>
					<a href="<?php echo esc_url( get_permalink( $panforge_contact ) ); ?>"><?php esc_html_e( 'Contact', 'panforge' ); ?></a>
				<?php endif; ?>
			</nav>
		</div>
	</div>
<?php endif; ?>

<header class="pf-header" id="top">
	<div class="pf-wrap pf-header__main">
		<button class="pf-nav-toggle" type="button" aria-controls="pf-catbar" aria-expanded="false">
			<?php echo panforge_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'panforge' ); ?></span>
		</button>

		<?php panforge_brand(); ?>

		<form class="pf-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $panforge_has_wc ) : ?>
				<label class="screen-reader-text" for="pf-search-dept"><?php esc_html_e( 'Department', 'panforge' ); ?></label>
				<select id="pf-search-dept" name="product_cat">
					<option value=""><?php esc_html_e( 'All', 'panforge' ); ?></option>
					<?php
					$panforge_cats = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'parent'     => 0,
							'hide_empty' => true,
							'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
						)
					);
					if ( $panforge_cats && ! is_wp_error( $panforge_cats ) ) :
						$panforge_current_cat = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
						foreach ( $panforge_cats as $panforge_cat ) :
							?>
							<option value="<?php echo esc_attr( $panforge_cat->slug ); ?>" <?php selected( $panforge_current_cat, $panforge_cat->slug ); ?>><?php echo esc_html( $panforge_cat->name ); ?></option>
							<?php
						endforeach;
					endif;
					?>
				</select>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<label class="screen-reader-text" for="pf-search-q"><?php esc_html_e( 'Search tools', 'panforge' ); ?></label>
			<input id="pf-search-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search “gyuto”, “carbon steel”, “VG-10”, SKU…', 'panforge' ); ?>">
			<button type="submit"><?php echo panforge_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'panforge' ); ?></span></button>
		</form>

		<?php if ( $panforge_has_wc ) : ?>
			<nav class="pf-header__actions" aria-label="<?php esc_attr_e( 'Account and cart', 'panforge' ); ?>">
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="pf-header__icon">
					<?php echo panforge_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo is_user_logged_in() ? esc_html__( 'Account', 'panforge' ) : esc_html__( 'Sign in', 'panforge' ); ?></span>
				</a>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="pf-header__icon pf-header__cart">
					<?php echo panforge_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Cart', 'panforge' ); ?></span>
					<span class="pf-cart-count"><?php echo esc_html( panforge_cart_count() ); ?></span>
				</a>
			</nav>
		<?php endif; ?>
	</div>

	<nav class="pf-catbar" id="pf-catbar" aria-label="<?php esc_attr_e( 'Shop departments', 'panforge' ); ?>">
		<div class="pf-wrap">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'pf-catbar__menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} elseif ( $panforge_has_wc ) {
				echo '<ul class="pf-catbar__menu"><li><a href="' . esc_url( panforge_shop_url() ) . '">' . esc_html__( 'Shop all', 'panforge' ) . '</a></li>';
				if ( ! empty( $panforge_cats ) && ! is_wp_error( $panforge_cats ) ) {
					foreach ( array_slice( $panforge_cats, 0, 7 ) as $panforge_cat ) {
						echo '<li><a href="' . esc_url( get_term_link( $panforge_cat ) ) . '">' . esc_html( $panforge_cat->name ) . '</a></li>';
					}
				}
				echo '</ul>';
			}
			?>
		</div>
	</nav>
</header>
