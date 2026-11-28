<?php
/**
 * Site header: announcement bar, brand, department search, account/cart and category bar.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$crumbwright_has_wc = class_exists( 'WooCommerce' );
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
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'crumbwright' ); ?></a>

<?php $crumbwright_announce = crumbwright_mod( 'crumbwright_announce' ); ?>
<?php if ( $crumbwright_announce ) : ?>
	<div class="cw-announce">
		<div class="cw-wrap">
			<p><?php echo esc_html( $crumbwright_announce ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Quick links', 'crumbwright' ); ?>">
				<a href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-order-status.php' ) ); ?>"><?php esc_html_e( 'Track order', 'crumbwright' ); ?></a>
				<a href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-booking.php' ) ); ?>"><?php esc_html_e( 'Classes', 'crumbwright' ); ?></a>
				<a href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-pricing.php' ) ); ?>"><?php esc_html_e( 'Pantry Box', 'crumbwright' ); ?></a>
				<?php $crumbwright_contact = get_page_by_path( 'contact' ); ?>
				<?php if ( $crumbwright_contact && 'publish' === $crumbwright_contact->post_status ) : ?>
					<a href="<?php echo esc_url( get_permalink( $crumbwright_contact ) ); ?>"><?php esc_html_e( 'Contact', 'crumbwright' ); ?></a>
				<?php endif; ?>
			</nav>
		</div>
	</div>
<?php endif; ?>

<header class="cw-header" id="top">
	<div class="cw-wrap cw-header__main">
		<button class="cw-nav-toggle" type="button" aria-controls="cw-catbar" aria-expanded="false">
			<?php echo crumbwright_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'crumbwright' ); ?></span>
		</button>

		<?php crumbwright_brand(); ?>

		<form class="cw-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $crumbwright_has_wc ) : ?>
				<label class="screen-reader-text" for="cw-search-dept"><?php esc_html_e( 'Department', 'crumbwright' ); ?></label>
				<select id="cw-search-dept" name="product_cat">
					<option value=""><?php esc_html_e( 'All', 'crumbwright' ); ?></option>
					<?php
					$crumbwright_cats = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'parent'     => 0,
							'hide_empty' => true,
							'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
						)
					);
					if ( $crumbwright_cats && ! is_wp_error( $crumbwright_cats ) ) :
						$crumbwright_current_cat = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
						foreach ( $crumbwright_cats as $crumbwright_cat ) :
							?>
							<option value="<?php echo esc_attr( $crumbwright_cat->slug ); ?>" <?php selected( $crumbwright_current_cat, $crumbwright_cat->slug ); ?>><?php echo esc_html( $crumbwright_cat->name ); ?></option>
							<?php
						endforeach;
					endif;
					?>
				</select>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<label class="screen-reader-text" for="cw-search-q"><?php esc_html_e( 'Search ingredients', 'crumbwright' ); ?></label>
			<input id="cw-search-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search “vanilla”, “70%”, “T65”, SKU…', 'crumbwright' ); ?>">
			<button type="submit"><?php echo crumbwright_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'crumbwright' ); ?></span></button>
		</form>

		<?php if ( $crumbwright_has_wc ) : ?>
			<nav class="cw-header__actions" aria-label="<?php esc_attr_e( 'Account and cart', 'crumbwright' ); ?>">
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="cw-header__icon">
					<?php echo crumbwright_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo is_user_logged_in() ? esc_html__( 'Account', 'crumbwright' ) : esc_html__( 'Sign in', 'crumbwright' ); ?></span>
				</a>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cw-header__icon cw-header__cart">
					<?php echo crumbwright_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Cart', 'crumbwright' ); ?></span>
					<span class="cw-cart-count"><?php echo esc_html( crumbwright_cart_count() ); ?></span>
				</a>
			</nav>
		<?php endif; ?>
	</div>

	<nav class="cw-catbar" id="cw-catbar" aria-label="<?php esc_attr_e( 'Shop departments', 'crumbwright' ); ?>">
		<div class="cw-wrap">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'cw-catbar__menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} elseif ( $crumbwright_has_wc ) {
				echo '<ul class="cw-catbar__menu"><li><a href="' . esc_url( crumbwright_shop_url() ) . '">' . esc_html__( 'Shop all', 'crumbwright' ) . '</a></li>';
				if ( ! empty( $crumbwright_cats ) && ! is_wp_error( $crumbwright_cats ) ) {
					foreach ( array_slice( $crumbwright_cats, 0, 7 ) as $crumbwright_cat ) {
						echo '<li><a href="' . esc_url( get_term_link( $crumbwright_cat ) ) . '">' . esc_html( $crumbwright_cat->name ) . '</a></li>';
					}
				}
				echo '</ul>';
			}
			?>
		</div>
	</nav>
</header>
