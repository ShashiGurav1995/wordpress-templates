<?php
/**
 * Product catalogue: shop, categories, devices and product search.
 *
 * Overrides woocommerce/templates/archive-product.php.
 *
 * @package Coverlore
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

// Result count and ordering are moved into the toolbar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

$coverlore_queried = get_queried_object();
if ( is_search() ) {
	$coverlore_action = home_url( '/' );
} elseif ( $coverlore_queried instanceof WP_Term ) {
	$coverlore_action = get_term_link( $coverlore_queried );
} else {
	$coverlore_action = wc_get_page_permalink( 'shop' );
}
$coverlore_devices  = coverlore_filter_values( 'device' );
$coverlore_styles = coverlore_filter_values( 'style' );
$coverlore_price   = coverlore_filter_values( 'price' );
$coverlore_chips   = coverlore_active_filters();
$coverlore_on_term = ( $coverlore_queried instanceof WP_Term ) ? $coverlore_queried : null;
?>

<header class="shop-header">
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="shop-title"><?php woocommerce_page_title(); ?></h1>
	<?php endif; ?>
	<?php
	if ( $coverlore_on_term && 'cl_device' === $coverlore_on_term->taxonomy ) {
		$coverlore_levels = coverlore_devices();
		if ( ! term_description() && isset( $coverlore_levels[ $coverlore_on_term->slug ] ) ) {
			echo '<div class="term-description"><p>' . esc_html( $coverlore_levels[ $coverlore_on_term->slug ][1] ) . '</p></div>';
		}
	}
	do_action( 'woocommerce_archive_description' );
	?>
	<?php
	// Category chips (top level).
	$coverlore_top = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $coverlore_top && ! is_wp_error( $coverlore_top ) ) :
		?>
		<nav class="chip-row cat-chips" aria-label="<?php esc_attr_e( 'Product categories', 'coverlore' ); ?>">
			<a class="chip<?php echo is_shop() && ! is_search() ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Everything', 'coverlore' ); ?></a>
			<?php foreach ( $coverlore_top as $coverlore_term ) : ?>
				<a class="chip<?php echo ( $coverlore_on_term && $coverlore_on_term->term_id === $coverlore_term->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $coverlore_term ) ); ?>"><?php echo esc_html( $coverlore_term->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'coverlore' ); ?>" data-filters>
		<div class="shop-filters__head">
			<h2><?php esc_html_e( 'Filter products', 'coverlore' ); ?></h2>
			<button class="icon-btn shop-filters__close" type="button" data-filters-close><?php coverlore_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'coverlore' ); ?></span></button>
		</div>
		<form method="get" action="<?php echo esc_url( $coverlore_action ); ?>" data-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( isset( $_GET['orderby'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>">
			<?php endif; ?>

			<?php if ( taxonomy_exists( 'cl_device' ) && ! ( $coverlore_on_term && 'cl_device' === $coverlore_on_term->taxonomy ) ) : ?>
				<fieldset class="filter-group">
					<legend class="filter-title"><?php esc_html_e( 'Your phone', 'coverlore' ); ?></legend>
					<?php foreach ( coverlore_devices() as $coverlore_slug => $coverlore_device ) : ?>
						<label class="check"><input type="checkbox" name="device[]" value="<?php echo esc_attr( $coverlore_slug ); ?>" <?php checked( in_array( $coverlore_slug, $coverlore_devices, true ) ); ?>><span class="swatch" style="background:<?php echo esc_attr( $coverlore_device[2] ); ?>" aria-hidden="true"></span><span><?php echo esc_html( $coverlore_device[0] ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Style', 'coverlore' ); ?></legend>
				<?php foreach ( coverlore_filter_styles() as $coverlore_slug => $coverlore_label ) : ?>
					<label class="check"><input type="checkbox" name="style[]" value="<?php echo esc_attr( $coverlore_slug ); ?>" <?php checked( in_array( $coverlore_slug, $coverlore_styles, true ) ); ?>><span><?php echo esc_html( $coverlore_label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Price', 'coverlore' ); ?></legend>
				<label class="check check--radio"><input type="radio" name="price" value="" <?php checked( empty( $coverlore_price ) ); ?>><span><?php esc_html_e( 'Any price', 'coverlore' ); ?></span></label>
				<?php foreach ( coverlore_price_buckets() as $coverlore_slug => $coverlore_bucket ) : ?>
					<label class="check check--radio"><input type="radio" name="price" value="<?php echo esc_attr( $coverlore_slug ); ?>" <?php checked( in_array( $coverlore_slug, $coverlore_price, true ) ); ?>><span><?php echo esc_html( $coverlore_bucket[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'More', 'coverlore' ); ?></legend>
				<label class="check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( ! empty( $_GET['rating_filter'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Rated 4★ and up', 'coverlore' ); ?></span></label>
				<label class="check"><input type="checkbox" name="custom" value="1" <?php checked( ! empty( $_GET['custom'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Can be personalised', 'coverlore' ); ?></span></label>
				<label class="check"><input type="checkbox" name="in_stock" value="1" <?php checked( ! empty( $_GET['in_stock'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'In stock only', 'coverlore' ); ?></span></label>
			</fieldset>

			<div class="filter-actions">
				<button class="button button--accent button--block" type="submit"><?php esc_html_e( 'Show products', 'coverlore' ); ?></button>
				<?php if ( $coverlore_chips ) : ?>
					<a class="button button--ghost button--block" href="<?php echo esc_url( $coverlore_action ); ?>"><?php esc_html_e( 'Clear all', 'coverlore' ); ?></a>
				<?php endif; ?>
			</div>
		</form>
		<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
			<div class="filter-widgets"><?php dynamic_sidebar( 'shop-filters' ); ?></div>
		<?php endif; ?>
	</aside>

	<div class="shop-main">
		<div class="shop-toolbar">
			<button class="button button--ghost button--sm filter-toggle" type="button" aria-controls="shop-filters" aria-expanded="false" data-filters-open>
				<?php coverlore_the_icon( 'filter' ); ?><?php esc_html_e( 'Filters', 'coverlore' ); ?>
				<?php if ( $coverlore_chips ) : ?>
					<span class="filter-count"><?php echo esc_html( count( $coverlore_chips ) ); ?></span>
				<?php endif; ?>
			</button>
			<?php
			if ( woocommerce_product_loop() ) {
				woocommerce_result_count();
				woocommerce_catalog_ordering();
			}
			?>
		</div>

		<?php if ( $coverlore_chips ) : ?>
			<div class="chip-row active-chips" aria-label="<?php esc_attr_e( 'Active filters', 'coverlore' ); ?>">
				<?php foreach ( $coverlore_chips as $coverlore_chip ) : ?>
					<?php /* translators: %s: filter label */ ?>
					<a class="chip chip--remove" href="<?php echo esc_url( remove_query_arg( 'paged', $coverlore_chip[1] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'coverlore' ), $coverlore_chip[0] ) ); ?>"><?php echo esc_html( $coverlore_chip[0] ); ?> <?php coverlore_the_icon( 'close' ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php
		if ( woocommerce_product_loop() ) {
			do_action( 'woocommerce_before_shop_loop' );

			woocommerce_product_loop_start();

			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}

			woocommerce_product_loop_end();

			do_action( 'woocommerce_after_shop_loop' );
		} else {
			?>
			<div class="notice-card notice-card--empty">
				<?php echo coverlore_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2><?php esc_html_e( 'Nothing matches those filters', 'coverlore' ); ?></h2>
				<p><?php esc_html_e( 'Try removing a filter, or answer three quick questions in the case finder.', 'coverlore' ); ?></p>
				<p class="button-row">
					<a class="button button--accent" href="<?php echo esc_url( $coverlore_action ); ?>"><?php esc_html_e( 'Clear filters', 'coverlore' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( home_url( '/#case-finder' ) ); ?>"><?php esc_html_e( 'Case finder', 'coverlore' ); ?></a>
				</p>
			</div>
			<?php
		}
		?>
	</div>
</div>

<?php
do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
