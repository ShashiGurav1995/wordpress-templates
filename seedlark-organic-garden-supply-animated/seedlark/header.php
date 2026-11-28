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
<script>
/* Seedlark Motion boot: decide before first paint whether animations run (reduced-motion + user "pause" respected). */
(function (d, w) {
	var h = d.documentElement, off = false, seen = false;
	try { off = w.localStorage.getItem('seedlarkMotion') === 'off'; } catch (e) {}
	if (off || !w.matchMedia || w.matchMedia('(prefers-reduced-motion: reduce)').matches) { h.classList.add('sl-motion-off'); return; }
	h.classList.add('sl-motion');
	try { seen = w.sessionStorage.getItem('seedlarkIntro') === '1'; w.sessionStorage.setItem('seedlarkIntro', '1'); } catch (e) {}
	if (!seen) { h.classList.add('sl-intro'); }
	/* Failsafe: if the motion script never arrives, show everything. */
	w.setTimeout(function () { if (!w.SeedlarkMotion) { h.classList.remove('sl-motion', 'sl-intro'); h.classList.add('sl-motion-off'); } }, 4500);
})(document, window);
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'seedlark' ); ?></a>

<div class="sl-germinate" aria-hidden="true">
	<svg class="sl-germinate__art" viewBox="0 0 240 220" xmlns="http://www.w3.org/2000/svg">
		<path class="sl-g-soil" d="M10 170c40-22 180-22 220 0v50H10z" fill="#5b3a26"/>
		<path class="sl-g-soil-top" d="M10 170c40-22 180-22 220 0" fill="none" stroke="#8a5a3b" stroke-width="6" stroke-linecap="round"/>
		<path class="sl-g-stem" d="M120 166c0-24-6-46 0-74" fill="none" stroke="#7db955" stroke-width="7" stroke-linecap="round"/>
		<path class="sl-g-leaf sl-g-leaf--l" d="M120 112c-8-22-28-30-48-26 6 20 26 30 48 26z" fill="#7db955"/>
		<path class="sl-g-leaf sl-g-leaf--r" d="M120 96c6-24 26-36 50-34-4 22-24 36-50 34z" fill="#a8d37f"/>
		<ellipse class="sl-g-seed" cx="120" cy="160" rx="16" ry="11" fill="#f4c76b"/>
		<g class="sl-g-crack" stroke="#e0a325" stroke-width="2" fill="none" stroke-linecap="round"><path d="M112 156l5 4-3 5"/><path d="M128 156l-4 5 4 4"/></g>
	</svg>
	<div class="sl-germinate__word"><?php foreach ( preg_split( '//u', get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Seedlark', -1, PREG_SPLIT_NO_EMPTY ) as $seedlark_i => $seedlark_ch ) : ?><span style="--i:<?php echo (int) $seedlark_i; ?>"><?php echo esc_html( $seedlark_ch ); ?></span><?php endforeach; ?></div>
	<p class="sl-germinate__tag"><?php esc_html_e( 'Organic Garden Supply', 'seedlark' ); ?></p>
</div>

<div class="sl-vine" aria-hidden="true"><span class="sl-vine__bar"><span class="sl-vine__tip"></span></span></div>
<div class="sl-cursor" aria-hidden="true"><span class="sl-cursor__ring"><em class="sl-cursor__label"></em></span><span class="sl-cursor__dot"></span></div>

<?php if ( seedlark_opt( 'seedlark_announce' ) ) : ?>
	<div class="sl-announce">
		<div class="sl-announce__track">
			<span class="sl-announce__msg"><?php echo wp_kses_post( seedlark_opt( 'seedlark_announce' ) ); ?></span>
			<span class="sl-announce__msg" aria-hidden="true"><?php echo wp_kses_post( __( '<strong>60-day Grow Guarantee</strong> — seeds didn’t sprout? We replace them.', 'seedlark' ) ); ?></span>
			<span class="sl-announce__msg" aria-hidden="true"><?php echo wp_kses_post( __( 'New: book a <strong>free 20-minute garden consult</strong> with a Seedlark grower', 'seedlark' ) ); ?></span>
		</div>
	</div>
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
