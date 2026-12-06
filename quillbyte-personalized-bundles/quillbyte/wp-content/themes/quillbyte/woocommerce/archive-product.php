<?php
/**
 * Product catalogue: shop, categories, occasions and product search.
 *
 * Overrides woocommerce/templates/archive-product.php.
 *
 * @package Quillbyte
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

// Result count and ordering move into the toolbar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

$quillbyte_queried = get_queried_object();
if ( is_search() ) {
	$quillbyte_action = home_url( '/' );
} elseif ( $quillbyte_queried instanceof WP_Term ) {
	$quillbyte_action = get_term_link( $quillbyte_queried );
} else {
	$quillbyte_action = wc_get_page_permalink( 'shop' );
}
$quillbyte_on_term   = ( $quillbyte_queried instanceof WP_Term ) ? $quillbyte_queried : null;
$quillbyte_on_occ    = $quillbyte_on_term && 'qb_occasion' === $quillbyte_on_term->taxonomy;
$quillbyte_occ_on    = quillbyte_filter_values( 'occasion' );
$quillbyte_format_on = quillbyte_filter_values( 'format' );
$quillbyte_price     = quillbyte_filter_values( 'price' );
$quillbyte_chips     = quillbyte_active_filters();
$quillbyte_for       = quillbyte_shopping_for();
$quillbyte_occasions = quillbyte_occasions();
?>

<header class="shop-header">
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="shop-title">
			<?php
			if ( $quillbyte_for && is_shop() && ! is_search() ) {
				/* translators: %s: recipient name */
				echo esc_html( sprintf( __( 'Gifts for %s', 'quillbyte' ), $quillbyte_for ) );
			} else {
				woocommerce_page_title();
			}
			?>
		</h1>
	<?php endif; ?>
	<?php
	if ( $quillbyte_on_occ && ! term_description() && isset( $quillbyte_occasions[ $quillbyte_on_term->slug ] ) ) {
		echo '<div class="term-description"><p>' . esc_html( $quillbyte_occasions[ $quillbyte_on_term->slug ][1] ) . '</p></div>';
	}
	do_action( 'woocommerce_archive_description' );
	?>
	<?php if ( $quillbyte_for ) : ?>
		<p class="shopping-for">
			<?php quillbyte_the_icon( 'pen' ); ?>
			<?php /* translators: %s: recipient name */ ?>
			<span><?php echo esc_html( sprintf( __( 'We will fill in "%s" on any bundle you open. You can change it before adding to cart.', 'quillbyte' ), $quillbyte_for ) ); ?></span>
			<a href="<?php echo esc_url( remove_query_arg( 'for' ) ); ?>" data-forget-name><?php esc_html_e( 'Clear name', 'quillbyte' ); ?></a>
		</p>
	<?php endif; ?>
	<?php
	$quillbyte_top = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $quillbyte_top && ! is_wp_error( $quillbyte_top ) ) :
		?>
		<nav class="chip-row cat-chips" aria-label="<?php esc_attr_e( 'Product categories', 'quillbyte' ); ?>">
			<a class="chip<?php echo is_shop() && ! is_search() ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Everything', 'quillbyte' ); ?></a>
			<?php foreach ( $quillbyte_top as $quillbyte_term ) : ?>
				<a class="chip<?php echo ( $quillbyte_on_term && $quillbyte_on_term->term_id === $quillbyte_term->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $quillbyte_term ) ); ?>"><?php echo esc_html( $quillbyte_term->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'quillbyte' ); ?>" data-filters>
		<div class="shop-filters__head">
			<h2><?php esc_html_e( 'Filter bundles', 'quillbyte' ); ?></h2>
			<button class="icon-button shop-filters__close" type="button" data-filters-close><?php quillbyte_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'quillbyte' ); ?></span></button>
		</div>
		<form method="get" action="<?php echo esc_url( $quillbyte_action ); ?>" data-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( $quillbyte_for ) : ?>
				<input type="hidden" name="for" value="<?php echo esc_attr( $quillbyte_for ); ?>">
			<?php endif; ?>
			<?php if ( isset( $_GET['orderby'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>">
			<?php endif; ?>

			<?php if ( ! $quillbyte_on_occ ) : ?>
				<fieldset class="filter-group">
					<legend class="filter-title"><?php esc_html_e( 'Occasion', 'quillbyte' ); ?></legend>
					<?php foreach ( $quillbyte_occasions as $quillbyte_slug => $quillbyte_occ ) : ?>
						<label class="check"><input type="checkbox" name="occasion[]" value="<?php echo esc_attr( $quillbyte_slug ); ?>" <?php checked( in_array( $quillbyte_slug, $quillbyte_occ_on, true ) ); ?>><span><?php echo esc_html( $quillbyte_occ[0] ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Bundle format', 'quillbyte' ); ?></legend>
				<?php foreach ( quillbyte_formats() as $quillbyte_slug => $quillbyte_fmt ) : ?>
					<label class="check check--desc"><input type="checkbox" name="format[]" value="<?php echo esc_attr( $quillbyte_slug ); ?>" <?php checked( in_array( $quillbyte_slug, $quillbyte_format_on, true ) ); ?>><span><?php echo esc_html( $quillbyte_fmt[0] ); ?><small><?php echo esc_html( $quillbyte_fmt[1] ); ?></small></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Price', 'quillbyte' ); ?></legend>
				<label class="check check--radio"><input type="radio" name="price" value="" <?php checked( empty( $quillbyte_price ) ); ?>><span><?php esc_html_e( 'Any price', 'quillbyte' ); ?></span></label>
				<?php foreach ( quillbyte_price_buckets() as $quillbyte_slug => $quillbyte_bucket ) : ?>
					<label class="check check--radio"><input type="radio" name="price" value="<?php echo esc_attr( $quillbyte_slug ); ?>" <?php checked( in_array( $quillbyte_slug, $quillbyte_price, true ) ); ?>><span><?php echo esc_html( $quillbyte_bucket[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'More', 'quillbyte' ); ?></legend>
				<label class="check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( ! empty( $_GET['rating_filter'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Rated 4 stars and up', 'quillbyte' ); ?></span></label>
				<?php foreach ( quillbyte_filter_flags() as $quillbyte_param => $quillbyte_label ) : ?>
					<label class="check"><input type="checkbox" name="<?php echo esc_attr( $quillbyte_param ); ?>" value="1" <?php checked( ! empty( $_GET[ $quillbyte_param ] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php echo esc_html( $quillbyte_label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<div class="filter-actions">
				<button class="button button--ink button--block" type="submit"><?php esc_html_e( 'Show bundles', 'quillbyte' ); ?></button>
				<?php if ( $quillbyte_chips ) : ?>
					<a class="button button--ghost button--block" href="<?php echo esc_url( $quillbyte_for ? add_query_arg( 'for', rawurlencode( $quillbyte_for ), $quillbyte_action ) : $quillbyte_action ); ?>"><?php esc_html_e( 'Clear all', 'quillbyte' ); ?></a>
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
				<?php quillbyte_the_icon( 'filter' ); ?><?php esc_html_e( 'Filters', 'quillbyte' ); ?>
				<?php if ( $quillbyte_chips ) : ?>
					<span class="filter-count"><?php echo esc_html( count( $quillbyte_chips ) ); ?></span>
				<?php endif; ?>
			</button>
			<?php
			if ( woocommerce_product_loop() ) {
				woocommerce_result_count();
				woocommerce_catalog_ordering();
			}
			?>
		</div>

		<?php if ( $quillbyte_chips ) : ?>
			<div class="chip-row active-chips" aria-label="<?php esc_attr_e( 'Active filters', 'quillbyte' ); ?>">
				<?php foreach ( $quillbyte_chips as $quillbyte_chip ) : ?>
					<?php /* translators: %s: filter label */ ?>
					<a class="chip chip--remove" href="<?php echo esc_url( remove_query_arg( 'paged', $quillbyte_chip[1] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'quillbyte' ), $quillbyte_chip[0] ) ); ?>"><?php echo esc_html( $quillbyte_chip[0] ); ?> <?php quillbyte_the_icon( 'close' ); ?></a>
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
				<?php quillbyte_the_icon( 'search' ); ?>
				<h2><?php esc_html_e( 'No bundles match those filters', 'quillbyte' ); ?></h2>
				<p><?php esc_html_e( 'Remove a filter to see more. Or tell a designer who it is for on a free 20-minute call, and they will suggest a bundle.', 'quillbyte' ); ?></p>
				<p class="button-row">
					<a class="button button--ink" href="<?php echo esc_url( $quillbyte_action ); ?>"><?php esc_html_e( 'Clear filters', 'quillbyte' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( add_query_arg( 'session', 'design', quillbyte_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a free design call', 'quillbyte' ); ?></a>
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
