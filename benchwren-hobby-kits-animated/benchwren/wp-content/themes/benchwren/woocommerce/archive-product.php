<?php
/**
 * Product catalogue: shop, categories, skill levels and product search.
 *
 * Overrides woocommerce/templates/archive-product.php.
 *
 * @package Benchwren
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

// Result count and ordering are moved into the toolbar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

$benchwren_queried = get_queried_object();
if ( is_search() ) {
	$benchwren_action = home_url( '/' );
} elseif ( $benchwren_queried instanceof WP_Term ) {
	$benchwren_action = get_term_link( $benchwren_queried );
} else {
	$benchwren_action = wc_get_page_permalink( 'shop' );
}
$benchwren_skills  = benchwren_filter_values( 'skill' );
$benchwren_builds  = benchwren_filter_values( 'build' );
$benchwren_price   = benchwren_filter_values( 'price' );
$benchwren_chips   = benchwren_active_filters();
$benchwren_on_term = ( $benchwren_queried instanceof WP_Term ) ? $benchwren_queried : null;
?>

<header class="shop-header">
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="shop-title"><?php woocommerce_page_title(); ?></h1>
	<?php endif; ?>
	<?php
	if ( $benchwren_on_term && 'bw_skill' === $benchwren_on_term->taxonomy ) {
		$benchwren_levels = benchwren_skill_levels();
		if ( ! term_description() && isset( $benchwren_levels[ $benchwren_on_term->slug ] ) ) {
			echo '<div class="term-description"><p>' . esc_html( $benchwren_levels[ $benchwren_on_term->slug ][1] ) . '</p></div>';
		}
	}
	do_action( 'woocommerce_archive_description' );
	?>
	<?php
	// Category chips (top level).
	$benchwren_top = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $benchwren_top && ! is_wp_error( $benchwren_top ) ) :
		?>
		<nav class="chip-row cat-chips" aria-label="<?php esc_attr_e( 'Kit categories', 'benchwren' ); ?>">
			<a class="chip<?php echo is_shop() && ! is_search() ? ' is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All kits', 'benchwren' ); ?></a>
			<?php foreach ( $benchwren_top as $benchwren_term ) : ?>
				<a class="chip<?php echo ( $benchwren_on_term && $benchwren_on_term->term_id === $benchwren_term->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $benchwren_term ) ); ?>"><?php echo esc_html( $benchwren_term->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'benchwren' ); ?>" data-filters>
		<div class="shop-filters__head">
			<h2><?php esc_html_e( 'Filter kits', 'benchwren' ); ?></h2>
			<button class="icon-btn shop-filters__close" type="button" data-filters-close><?php benchwren_the_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'benchwren' ); ?></span></button>
		</div>
		<form method="get" action="<?php echo esc_url( $benchwren_action ); ?>" data-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( isset( $_GET['orderby'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>">
			<?php endif; ?>

			<?php if ( taxonomy_exists( 'bw_skill' ) && ! ( $benchwren_on_term && 'bw_skill' === $benchwren_on_term->taxonomy ) ) : ?>
				<fieldset class="filter-group">
					<legend class="filter-title"><?php esc_html_e( 'Skill level', 'benchwren' ); ?></legend>
					<?php foreach ( benchwren_skill_levels() as $benchwren_slug => $benchwren_level ) : ?>
						<label class="check"><input type="checkbox" name="skill[]" value="<?php echo esc_attr( $benchwren_slug ); ?>" <?php checked( in_array( $benchwren_slug, $benchwren_skills, true ) ); ?>><span><?php echo esc_html( $benchwren_level[0] ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Build time', 'benchwren' ); ?></legend>
				<?php foreach ( benchwren_build_buckets() as $benchwren_slug => $benchwren_bucket ) : ?>
					<label class="check"><input type="checkbox" name="build[]" value="<?php echo esc_attr( $benchwren_slug ); ?>" <?php checked( in_array( $benchwren_slug, $benchwren_builds, true ) ); ?>><span><?php echo esc_html( $benchwren_bucket[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'Price', 'benchwren' ); ?></legend>
				<label class="check check--radio"><input type="radio" name="price" value="" <?php checked( empty( $benchwren_price ) ); ?>><span><?php esc_html_e( 'Any price', 'benchwren' ); ?></span></label>
				<?php foreach ( benchwren_price_buckets() as $benchwren_slug => $benchwren_bucket ) : ?>
					<label class="check check--radio"><input type="radio" name="price" value="<?php echo esc_attr( $benchwren_slug ); ?>" <?php checked( in_array( $benchwren_slug, $benchwren_price, true ) ); ?>><span><?php echo esc_html( $benchwren_bucket[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="filter-group">
				<legend class="filter-title"><?php esc_html_e( 'More', 'benchwren' ); ?></legend>
				<label class="check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( ! empty( $_GET['rating_filter'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'Rated 4★ and up', 'benchwren' ); ?></span></label>
				<label class="check"><input type="checkbox" name="in_stock" value="1" <?php checked( ! empty( $_GET['in_stock'] ) ); // phpcs:ignore WordPress.Security.NonceVerification ?>><span><?php esc_html_e( 'In stock only', 'benchwren' ); ?></span></label>
			</fieldset>

			<div class="filter-actions">
				<button class="button button--accent button--block" type="submit"><?php esc_html_e( 'Show kits', 'benchwren' ); ?></button>
				<?php if ( $benchwren_chips ) : ?>
					<a class="button button--ghost button--block" href="<?php echo esc_url( $benchwren_action ); ?>"><?php esc_html_e( 'Clear all', 'benchwren' ); ?></a>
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
				<?php benchwren_the_icon( 'filter' ); ?><?php esc_html_e( 'Filters', 'benchwren' ); ?>
				<?php if ( $benchwren_chips ) : ?>
					<span class="filter-count"><?php echo esc_html( count( $benchwren_chips ) ); ?></span>
				<?php endif; ?>
			</button>
			<?php
			if ( woocommerce_product_loop() ) {
				woocommerce_result_count();
				woocommerce_catalog_ordering();
			}
			?>
		</div>

		<?php if ( $benchwren_chips ) : ?>
			<div class="chip-row active-chips" aria-label="<?php esc_attr_e( 'Active filters', 'benchwren' ); ?>">
				<?php foreach ( $benchwren_chips as $benchwren_chip ) : ?>
					<?php /* translators: %s: filter label */ ?>
					<a class="chip chip--remove" href="<?php echo esc_url( remove_query_arg( 'paged', $benchwren_chip[1] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'benchwren' ), $benchwren_chip[0] ) ); ?>"><?php echo esc_html( $benchwren_chip[0] ); ?> <?php benchwren_the_icon( 'close' ); ?></a>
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
				<?php echo benchwren_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2><?php esc_html_e( 'No kits match those filters', 'benchwren' ); ?></h2>
				<p><?php esc_html_e( 'Try removing a filter, or take the three-question kit finder.', 'benchwren' ); ?></p>
				<p class="button-row">
					<a class="button button--accent" href="<?php echo esc_url( $benchwren_action ); ?>"><?php esc_html_e( 'Clear filters', 'benchwren' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( home_url( '/#kit-finder' ) ); ?>"><?php esc_html_e( 'Kit finder', 'benchwren' ); ?></a>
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
