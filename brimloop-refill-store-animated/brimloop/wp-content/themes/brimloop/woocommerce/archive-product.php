<?php
/**
 * Product catalogue: shop, categories, scents and product search.
 *
 * Overrides woocommerce/templates/archive-product.php.
 *
 * @package Brimloop
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

// Result count and ordering are moved into the toolbar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

$brimloop_queried = get_queried_object();
if ( is_search() ) {
	$brimloop_action = home_url( '/' );
} elseif ( $brimloop_queried instanceof WP_Term ) {
	$brimloop_action = get_term_link( $brimloop_queried );
} else {
	$brimloop_action = wc_get_page_permalink( 'shop' );
}
$brimloop_scents  = brimloop_filter_values( 'scent' );
$brimloop_formats = brimloop_filter_values( 'format' );
$brimloop_price   = brimloop_filter_values( 'price' );
$brimloop_chips   = brimloop_active_filters();
$brimloop_on_term = ( $brimloop_queried instanceof WP_Term ) ? $brimloop_queried : null;
?>

<header class="shop-header">
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="shop-title"><?php woocommerce_page_title(); ?></h1>
	<?php endif; ?>
	<?php
	if ( $brimloop_on_term && 'bl_scent' === $brimloop_on_term->taxonomy ) {
		$brimloop_levels = brimloop_scents();
		if ( ! term_description() && isset( $brimloop_levels[ $brimloop_on_term->slug ] ) ) {
			echo '<div class="term-description"><p>' . esc_html( $brimloop_levels[ $brimloop_on_term->slug ][1] ) . '</p></div>';
		}
	}
	do_action( 'woocommerce_archive_description' );
	?>
	<?php
	// Category chips (top level).
	$brimloop_top = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $brimloop_top && ! is_wp_error( $brimloop_top ) ) :
		?>
		<nav class="chip-row cat-chips" aria-label="<?php esc_attr_e( 'Product categories', 'brimloop' ); ?>">
			<a class="chip<?php echo is_shop() && ! is_search() ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Everything', 'brimloop' ); ?></a>
			<?php foreach ( $brimloop_top as $brimloop_term ) : ?>
				<a class="chip<?php echo ( $brimloop_on_term && $brimloop_on_term->term_id === $brimloop_term->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $brimloop_term ) ); ?>"><?php echo esc_html( $brimloop_term->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'brimloop' ); ?>" data-filters>
		<div class="shop-filters__head">
			<h2><?php esc_html_e( 'Filter products', 'brimloop' ); ?></h2>
			<button class="icon-btn shop-filters__close" type="button" data-filters-close><?php brimloop_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'brimloop' ); ?></span></button>
		</div>
		<form method="get" action="<?php echo esc_url( $brimloop_action ); ?>" data-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( isset( $_GET['orderby'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>">
			<?php endif; ?>

			<?php if ( taxonomy_exists( 'bl_scent' ) && ! ( $brimloop_on_term && 'bl_scent' === $brimloop_on_term->taxonomy ) ) : ?>
				<fieldset class="filter-group">
					<legend class="filter-title"><?php esc_html_e( 'Scent', 'brimloop' ); ?></legend>
					<?php foreach ( brimloop_scents() as $brimloop_slug => $brimloop_scent ) : ?>
						<label class="check"><input type="checkbox" name="scent[]" value="<?php echo esc_attr( $brimloop_slug ); ?>" <?php checked( in_array( $brimloop_slug, $brimloop_scents, true ) ); ?>><span class="swatch" style="background:<?php echo esc_attr( $brimloop_scent[2] ); ?>" aria-hidden="true"></span><span><?php echo esc_html( $brimloop_scent[0] ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Format', 'brimloop' ); ?></legend>
				<?php foreach ( brimloop_filter_formats() as $brimloop_slug => $brimloop_label ) : ?>
					<label class="check"><input type="checkbox" name="format[]" value="<?php echo esc_attr( $brimloop_slug ); ?>" <?php checked( in_array( $brimloop_slug, $brimloop_formats, true ) ); ?>><span><?php echo esc_html( $brimloop_label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Price', 'brimloop' ); ?></legend>
				<label class="check check--radio"><input type="radio" name="price" value="" <?php checked( empty( $brimloop_price ) ); ?>><span><?php esc_html_e( 'Any price', 'brimloop' ); ?></span></label>
				<?php foreach ( brimloop_price_buckets() as $brimloop_slug => $brimloop_bucket ) : ?>
					<label class="check check--radio"><input type="radio" name="price" value="<?php echo esc_attr( $brimloop_slug ); ?>" <?php checked( in_array( $brimloop_slug, $brimloop_price, true ) ); ?>><span><?php echo esc_html( $brimloop_bucket[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'More', 'brimloop' ); ?></legend>
				<label class="check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( ! empty( $_GET['rating_filter'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Rated 4★ and up', 'brimloop' ); ?></span></label>
				<label class="check"><input type="checkbox" name="refillable" value="1" <?php checked( ! empty( $_GET['refillable'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Refill subscription available', 'brimloop' ); ?></span></label>
				<label class="check"><input type="checkbox" name="in_stock" value="1" <?php checked( ! empty( $_GET['in_stock'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'In stock only', 'brimloop' ); ?></span></label>
			</fieldset>

			<div class="filter-actions">
				<button class="button button--accent button--block" type="submit"><?php esc_html_e( 'Show products', 'brimloop' ); ?></button>
				<?php if ( $brimloop_chips ) : ?>
					<a class="button button--ghost button--block" href="<?php echo esc_url( $brimloop_action ); ?>"><?php esc_html_e( 'Clear all', 'brimloop' ); ?></a>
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
				<?php brimloop_the_icon( 'filter' ); ?><?php esc_html_e( 'Filters', 'brimloop' ); ?>
				<?php if ( $brimloop_chips ) : ?>
					<span class="filter-count"><?php echo esc_html( count( $brimloop_chips ) ); ?></span>
				<?php endif; ?>
			</button>
			<?php
			if ( woocommerce_product_loop() ) {
				woocommerce_result_count();
				woocommerce_catalog_ordering();
			}
			?>
		</div>

		<?php if ( $brimloop_chips ) : ?>
			<div class="chip-row active-chips" aria-label="<?php esc_attr_e( 'Active filters', 'brimloop' ); ?>">
				<?php foreach ( $brimloop_chips as $brimloop_chip ) : ?>
					<?php /* translators: %s: filter label */ ?>
					<a class="chip chip--remove" href="<?php echo esc_url( remove_query_arg( 'paged', $brimloop_chip[1] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'brimloop' ), $brimloop_chip[0] ) ); ?>"><?php echo esc_html( $brimloop_chip[0] ); ?> <?php brimloop_the_icon( 'close' ); ?></a>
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
				<?php echo brimloop_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2><?php esc_html_e( 'Nothing matches those filters', 'brimloop' ); ?></h2>
				<p><?php esc_html_e( 'Try removing a filter, or answer three quick questions in the refill finder.', 'brimloop' ); ?></p>
				<p class="button-row">
					<a class="button button--accent" href="<?php echo esc_url( $brimloop_action ); ?>"><?php esc_html_e( 'Clear filters', 'brimloop' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( home_url( '/#refill-finder' ) ); ?>"><?php esc_html_e( 'Refill finder', 'brimloop' ); ?></a>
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
