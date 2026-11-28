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

<?php
// Motion edition: "preheat" intro. Hidden by CSS unless the <head> gate chose to play it (once per session).
$crumbwright_intro_name = mb_substr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Crumbwright', 0, 24 );
?>
<div class="cw-intro-oven" aria-hidden="true">
	<div class="cw-intro-oven__door">
		<p class="cw-intro-oven__plate">
			<?php foreach ( preg_split( '//u', $crumbwright_intro_name, -1, PREG_SPLIT_NO_EMPTY ) as $crumbwright_i => $crumbwright_ch ) : ?>
				<span style="--i:<?php echo (int) $crumbwright_i; ?>"><?php echo ' ' === $crumbwright_ch ? '&nbsp;' : esc_html( $crumbwright_ch ); ?></span>
			<?php endforeach; ?>
		</p>
		<div class="cw-intro-oven__window">
			<span class="cw-intro-oven__element"></span>
			<svg class="cw-intro-oven__loaf" viewBox="0 0 200 110" focusable="false">
				<ellipse cx="100" cy="98" rx="78" ry="7" fill="#000" opacity=".35"/>
				<path class="cw-intro-oven__dough" d="M28 96c-6-30 22-62 72-62s78 32 72 62z"/>
				<path class="cw-intro-oven__score" d="M58 70c18-14 46-18 84-8"/>
				<path class="cw-intro-oven__score" d="M70 84c16-8 36-10 60-4"/>
			</svg>
			<span class="cw-intro-oven__element is-bottom"></span>
			<span class="cw-intro-oven__ding"><?php esc_html_e( 'Ding!', 'crumbwright' ); ?></span>
		</div>
		<div class="cw-intro-oven__panel">
			<svg class="cw-intro-oven__dial" viewBox="0 0 60 60" focusable="false">
				<circle cx="30" cy="30" r="25" fill="#2a1a12" stroke="#c8743a" stroke-width="3"/>
				<path d="M12 42a22 22 0 1 1 36 0" fill="none" stroke="#f2c46d" stroke-width="2" stroke-dasharray="2 4"/>
				<line class="cw-intro-oven__needle" x1="30" y1="30" x2="30" y2="11" stroke="#fbf4e6" stroke-width="3" stroke-linecap="round"/>
				<circle cx="30" cy="30" r="4" fill="#c8743a"/>
			</svg>
			<span class="cw-intro-oven__temp">0°C</span>
			<span class="cw-intro-oven__hint"><?php esc_html_e( 'Preheating… click to skip', 'crumbwright' ); ?></span>
		</div>
	</div>
</div>

<?php $crumbwright_announce = crumbwright_mod( 'crumbwright_announce' ); ?>
<?php if ( $crumbwright_announce ) : ?>
	<div class="cw-announce">
		<div class="cw-wrap">
			<p><?php echo esc_html( $crumbwright_announce ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Quick links', 'crumbwright' ); ?>">
				<a href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-order-status.php' ) ); ?>"><?php esc_html_e( 'Track order', 'crumbwright' ); ?></a>
				<a href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-booking.php' ) ); ?>"><?php esc_html_e( 'Classes', 'crumbwright' ); ?></a>
				<a href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-pricing.php' ) ); ?>"><?php esc_html_e( 'Pantry Box', 'crumbwright' ); ?></a>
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
