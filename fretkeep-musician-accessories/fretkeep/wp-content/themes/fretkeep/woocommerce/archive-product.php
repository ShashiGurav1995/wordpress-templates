<?php
/**
 * Product catalogue: shop, categories, instruments and product search.
 *
 * Overrides woocommerce/templates/archive-product.php.
 *
 * @package Fretkeep
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

// Result count and ordering are moved into the toolbar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

$fretkeep_queried = get_queried_object();
if ( is_search() ) {
	$fretkeep_action = home_url( '/' );
} elseif ( $fretkeep_queried instanceof WP_Term ) {
	$fretkeep_action = get_term_link( $fretkeep_queried );
} else {
	$fretkeep_action = wc_get_page_permalink( 'shop' );
}
$fretkeep_insts    = fretkeep_filter_values( 'instrument' );
$fretkeep_kinds_on = fretkeep_filter_values( 'kind' );
$fretkeep_price    = fretkeep_filter_values( 'price' );
$fretkeep_chips   = fretkeep_active_filters();
$fretkeep_on_term = ( $fretkeep_queried instanceof WP_Term ) ? $fretkeep_queried : null;
?>

<header class="shop-header">
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="shop-title"><?php woocommerce_page_title(); ?></h1>
	<?php endif; ?>
	<?php
	if ( $fretkeep_on_term && 'fk_instrument' === $fretkeep_on_term->taxonomy ) {
		$fretkeep_levels = fretkeep_instruments();
		if ( ! term_description() && isset( $fretkeep_levels[ $fretkeep_on_term->slug ] ) ) {
			echo '<div class="term-description"><p>' . esc_html( $fretkeep_levels[ $fretkeep_on_term->slug ][1] ) . '</p></div>';
		}
	}
	do_action( 'woocommerce_archive_description' );
	?>
	<?php
	// Category chips (top level).
	$fretkeep_top = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $fretkeep_top && ! is_wp_error( $fretkeep_top ) ) :
		?>
		<nav class="chip-row cat-chips" aria-label="<?php esc_attr_e( 'Product categories', 'fretkeep' ); ?>">
			<a class="chip<?php echo is_shop() && ! is_search() ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Everything', 'fretkeep' ); ?></a>
			<?php foreach ( $fretkeep_top as $fretkeep_term ) : ?>
				<a class="chip<?php echo ( $fretkeep_on_term && $fretkeep_on_term->term_id === $fretkeep_term->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $fretkeep_term ) ); ?>"><?php echo esc_html( $fretkeep_term->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'fretkeep' ); ?>" data-filters>
		<div class="shop-filters__head">
			<h2><?php esc_html_e( 'Filter products', 'fretkeep' ); ?></h2>
			<button class="icon-btn shop-filters__close" type="button" data-filters-close><?php fretkeep_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'fretkeep' ); ?></span></button>
		</div>
		<form method="get" action="<?php echo esc_url( $fretkeep_action ); ?>" data-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( isset( $_GET['orderby'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>">
			<?php endif; ?>

			<?php if ( taxonomy_exists( 'fk_instrument' ) && ! ( $fretkeep_on_term && 'fk_instrument' === $fretkeep_on_term->taxonomy ) ) : ?>
				<fieldset class="filter-group">
					<legend class="filter-title"><?php esc_html_e( 'Your instrument', 'fretkeep' ); ?></legend>
					<?php foreach ( fretkeep_instruments() as $fretkeep_slug => $fretkeep_inst ) : ?>
						<label class="check"><input type="checkbox" name="instrument[]" value="<?php echo esc_attr( $fretkeep_slug ); ?>" <?php checked( in_array( $fretkeep_slug, $fretkeep_insts, true ) ); ?>><span><?php echo esc_html( $fretkeep_inst[0] ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Type of gear', 'fretkeep' ); ?></legend>
				<?php foreach ( fretkeep_filter_kinds() as $fretkeep_slug => $fretkeep_label ) : ?>
					<label class="check"><input type="checkbox" name="kind[]" value="<?php echo esc_attr( $fretkeep_slug ); ?>" <?php checked( in_array( $fretkeep_slug, $fretkeep_kinds_on, true ) ); ?>><span><?php echo esc_html( $fretkeep_label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Price', 'fretkeep' ); ?></legend>
				<label class="check check--radio"><input type="radio" name="price" value="" <?php checked( empty( $fretkeep_price ) ); ?>><span><?php esc_html_e( 'Any price', 'fretkeep' ); ?></span></label>
				<?php foreach ( fretkeep_price_buckets() as $fretkeep_slug => $fretkeep_bucket ) : ?>
					<label class="check check--radio"><input type="radio" name="price" value="<?php echo esc_attr( $fretkeep_slug ); ?>" <?php checked( in_array( $fretkeep_slug, $fretkeep_price, true ) ); ?>><span><?php echo esc_html( $fretkeep_bucket[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'More', 'fretkeep' ); ?></legend>
				<label class="check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( ! empty( $_GET['rating_filter'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Rated 4★ and up', 'fretkeep' ); ?></span></label>
				<label class="check"><input type="checkbox" name="maker" value="1" <?php checked( ! empty( $_GET['maker'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Handmade by independent makers', 'fretkeep' ); ?></span></label>
				<label class="check"><input type="checkbox" name="club" value="1" <?php checked( ! empty( $_GET['club'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'In the Restring Club', 'fretkeep' ); ?></span></label>
				<label class="check"><input type="checkbox" name="custom" value="1" <?php checked( ! empty( $_GET['custom'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Can be engraved', 'fretkeep' ); ?></span></label>
				<label class="check"><input type="checkbox" name="in_stock" value="1" <?php checked( ! empty( $_GET['in_stock'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'In stock only', 'fretkeep' ); ?></span></label>
			</fieldset>

			<div class="filter-actions">
				<button class="button button--accent button--block" type="submit"><?php esc_html_e( 'Show products', 'fretkeep' ); ?></button>
				<?php if ( $fretkeep_chips ) : ?>
					<a class="button button--ghost button--block" href="<?php echo esc_url( $fretkeep_action ); ?>"><?php esc_html_e( 'Clear all', 'fretkeep' ); ?></a>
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
				<?php fretkeep_the_icon( 'filter' ); ?><?php esc_html_e( 'Filters', 'fretkeep' ); ?>
				<?php if ( $fretkeep_chips ) : ?>
					<span class="filter-count"><?php echo esc_html( count( $fretkeep_chips ) ); ?></span>
				<?php endif; ?>
			</button>
			<?php
			if ( woocommerce_product_loop() ) {
				woocommerce_result_count();
				woocommerce_catalog_ordering();
			}
			?>
		</div>

		<?php if ( $fretkeep_chips ) : ?>
			<div class="chip-row active-chips" aria-label="<?php esc_attr_e( 'Active filters', 'fretkeep' ); ?>">
				<?php foreach ( $fretkeep_chips as $fretkeep_chip ) : ?>
					<?php /* translators: %s: filter label */ ?>
					<a class="chip chip--remove" href="<?php echo esc_url( remove_query_arg( 'paged', $fretkeep_chip[1] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'fretkeep' ), $fretkeep_chip[0] ) ); ?>"><?php echo esc_html( $fretkeep_chip[0] ); ?> <?php fretkeep_the_icon( 'close' ); ?></a>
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
				<?php echo fretkeep_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2><?php esc_html_e( 'Nothing matches those filters', 'fretkeep' ); ?></h2>
				<p><?php esc_html_e( 'Remove a filter to see more, or tell us what you play on a free 15-minute video consult and we will point you to the right gear.', 'fretkeep' ); ?></p>
				<p class="button-row">
					<a class="button button--accent" href="<?php echo esc_url( $fretkeep_action ); ?>"><?php esc_html_e( 'Clear filters', 'fretkeep' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( add_query_arg( 'service', 'consult', fretkeep_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a free consult', 'fretkeep' ); ?></a>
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
