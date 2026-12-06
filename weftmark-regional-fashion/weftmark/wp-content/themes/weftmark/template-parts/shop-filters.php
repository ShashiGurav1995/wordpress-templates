<?php
/**
 * Catalogue filter sidebar (a drawer on mobile). Works without JavaScript: it is a plain GET form.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$weftmark_filters = weftmark_current_filters();
$weftmark_base    = weftmark_catalogue_base_url();
$weftmark_current = is_product_category() ? get_queried_object_id() : 0;
$weftmark_colours = weftmark_palette_colours();
$weftmark_is_shoe = is_product_category( 'footwear' );
?>
<aside class="wm-filters" id="wm-filters" aria-label="<?php esc_attr_e( 'Product filters', 'weftmark' ); ?>">
	<div class="wm-filters__head">
		<h2><?php esc_html_e( 'Filter', 'weftmark' ); ?></h2>
		<button type="button" class="wm-filter-close" aria-controls="wm-filters">
			<?php echo weftmark_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'weftmark' ); ?></span>
		</button>
	</div>

	<?php
	$weftmark_depts = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	?>
	<?php if ( $weftmark_depts && ! is_wp_error( $weftmark_depts ) ) : ?>
		<div class="wm-filter-group">
			<h3><?php esc_html_e( 'Category', 'weftmark' ); ?></h3>
			<ul class="wm-filter-links">
				<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( is_shop() && ! is_search() ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All pieces', 'weftmark' ); ?></a></li>
				<?php foreach ( $weftmark_depts as $weftmark_term ) : ?>
					<li>
						<a href="<?php echo esc_url( get_term_link( $weftmark_term ) ); ?>"<?php echo $weftmark_current === $weftmark_term->term_id ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $weftmark_term->name ); ?> <span><?php echo esc_html( $weftmark_term->count ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<form class="wm-filter-form" method="get" action="<?php echo esc_url( $weftmark_base ); ?>">
		<?php
		// Keep search + sort when filtering.
		// phpcs:disable WordPress.Security.NonceVerification
		if ( is_search() ) {
			echo '<input type="hidden" name="s" value="' . esc_attr( get_search_query() ) . '"><input type="hidden" name="post_type" value="product">';
		}
		if ( ! empty( $_GET['orderby'] ) && ! is_array( $_GET['orderby'] ) ) {
			echo '<input type="hidden" name="orderby" value="' . esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ) . '">';
		}
		// phpcs:enable
		?>

		<fieldset class="wm-filter-group">
			<legend><?php esc_html_e( 'Try before you buy', 'weftmark' ); ?></legend>
			<label class="wm-check wm-check--feature"><input type="checkbox" name="tryon" value="1" <?php checked( '1', $weftmark_filters['tryon'] ); ?>><span><?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Free Home Try-On', 'weftmark' ); ?></span></label>
			<label class="wm-check"><input type="checkbox" name="instock" value="1" <?php checked( '1', $weftmark_filters['instock'] ); ?>><span><?php esc_html_e( 'In stock now', 'weftmark' ); ?></span></label>
		</fieldset>

		<?php foreach ( weftmark_filter_groups() as $weftmark_tax => $weftmark_label ) : ?>
			<?php
			if ( ! taxonomy_exists( $weftmark_tax ) || is_tax( $weftmark_tax ) ) {
				continue;
			}
			$weftmark_terms = get_terms(
				array(
					'taxonomy'   => $weftmark_tax,
					'hide_empty' => true,
				)
			);
			if ( ! $weftmark_terms || is_wp_error( $weftmark_terms ) ) {
				continue;
			}
			$weftmark_collapsed = 'wm_maker' === $weftmark_tax && ! $weftmark_filters['wm_maker'];
			?>
			<fieldset class="wm-filter-group wm-filter-group--<?php echo esc_attr( $weftmark_tax ); ?>">
				<legend><?php echo esc_html( $weftmark_label ); ?></legend>
				<?php if ( $weftmark_collapsed ) : ?>
					<details class="wm-filter-more"><summary><?php /* translators: %d: count */ echo esc_html( sprintf( __( 'Show %d makers', 'weftmark' ), count( $weftmark_terms ) ) ); ?></summary>
				<?php endif; ?>
				<div class="<?php echo 'wm_palette' === $weftmark_tax ? 'wm-colour-grid' : 'wm-check-list'; ?>">
					<?php foreach ( $weftmark_terms as $weftmark_term ) : ?>
						<label class="wm-check<?php echo 'wm_palette' === $weftmark_tax ? ' wm-check--colour' : ''; ?>">
							<input type="checkbox" name="<?php echo esc_attr( $weftmark_tax ); ?>[]" value="<?php echo esc_attr( $weftmark_term->slug ); ?>" <?php checked( in_array( $weftmark_term->slug, $weftmark_filters[ $weftmark_tax ], true ) ); ?>>
							<?php if ( 'wm_palette' === $weftmark_tax ) : ?>
								<span class="wm-dot" style="--wm-dot:<?php echo esc_attr( isset( $weftmark_colours[ $weftmark_term->slug ] ) ? $weftmark_colours[ $weftmark_term->slug ] : '#999' ); ?>"></span>
							<?php elseif ( 'wm_region' === $weftmark_tax ) : ?>
								<span class="wm-mini-swatch"><?php echo weftmark_region_swatch( $weftmark_term->slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>
							<span><?php echo esc_html( $weftmark_term->name ); ?> <small><?php echo esc_html( $weftmark_term->count ); ?></small></span>
						</label>
					<?php endforeach; ?>
				</div>
				<?php if ( $weftmark_collapsed ) : ?>
					</details>
				<?php endif; ?>
			</fieldset>
		<?php endforeach; ?>

		<?php foreach ( weftmark_size_filters() as $weftmark_attr => $weftmark_label ) : ?>
			<?php
			if ( ( $weftmark_is_shoe && 'size' === $weftmark_attr ) || ( is_product_category() && ! $weftmark_is_shoe && 'shoe-size' === $weftmark_attr ) ) {
				continue;
			}
			$weftmark_terms = get_terms(
				array(
					'taxonomy'   => 'pa_' . $weftmark_attr,
					'hide_empty' => true,
					'orderby'    => 'menu_order',
				)
			);
			if ( ! $weftmark_terms || is_wp_error( $weftmark_terms ) ) {
				continue;
			}
			?>
			<fieldset class="wm-filter-group">
				<legend><?php echo esc_html( $weftmark_label ); ?></legend>
				<div class="wm-size-grid">
					<?php foreach ( $weftmark_terms as $weftmark_term ) : ?>
						<label class="wm-size-box">
							<input type="checkbox" name="filter_<?php echo esc_attr( $weftmark_attr ); ?>[]" value="<?php echo esc_attr( $weftmark_term->slug ); ?>" <?php checked( in_array( $weftmark_term->slug, $weftmark_filters[ 'filter_' . $weftmark_attr ], true ) ); ?>>
							<span><?php echo esc_html( str_replace( 'UK ', '', $weftmark_term->name ) ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		<?php endforeach; ?>

		<fieldset class="wm-filter-group">
			<legend><?php esc_html_e( 'Price (₹)', 'weftmark' ); ?></legend>
			<div class="wm-price-range">
				<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'weftmark' ); ?></span><input type="number" name="min_price" min="0" step="100" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'weftmark' ); ?>" value="<?php echo esc_attr( $weftmark_filters['min_price'] ); ?>"></label>
				<span aria-hidden="true">–</span>
				<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'weftmark' ); ?></span><input type="number" name="max_price" min="0" step="100" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'weftmark' ); ?>" value="<?php echo esc_attr( $weftmark_filters['max_price'] ); ?>"></label>
			</div>
			<p class="wm-quick-prices">
				<a href="<?php echo esc_url( add_query_arg( array( 'max_price' => 2000 ), remove_query_arg( array( 'min_price', 'paged' ) ) ) ); ?>"><?php esc_html_e( 'Under ₹2,000', 'weftmark' ); ?></a>
				<a href="<?php echo esc_url( add_query_arg( array( 'min_price' => 2000, 'max_price' => 5000 ), remove_query_arg( 'paged' ) ) ); ?>"><?php esc_html_e( '₹2k–5k', 'weftmark' ); ?></a>
				<a href="<?php echo esc_url( add_query_arg( array( 'min_price' => 5000 ), remove_query_arg( array( 'max_price', 'paged' ) ) ) ); ?>"><?php esc_html_e( '₹5,000+', 'weftmark' ); ?></a>
			</p>
		</fieldset>

		<?php if ( wc_review_ratings_enabled() ) : ?>
			<fieldset class="wm-filter-group">
				<legend><?php esc_html_e( 'Rating', 'weftmark' ); ?></legend>
				<label class="wm-check"><input type="radio" name="rating_filter" value="" <?php checked( '', $weftmark_filters['rating_filter'] ); ?>><span><?php esc_html_e( 'Any', 'weftmark' ); ?></span></label>
				<label class="wm-check"><input type="radio" name="rating_filter" value="4,5" <?php checked( '4,5', $weftmark_filters['rating_filter'] ); ?>><span><?php esc_html_e( '4★ & up', 'weftmark' ); ?></span></label>
				<label class="wm-check"><input type="radio" name="rating_filter" value="5" <?php checked( '5', $weftmark_filters['rating_filter'] ); ?>><span><?php esc_html_e( '5★ only', 'weftmark' ); ?></span></label>
			</fieldset>
		<?php endif; ?>

		<div class="wm-filter-actions">
			<button type="submit" class="wm-btn wm-btn--small"><?php esc_html_e( 'Show results', 'weftmark' ); ?></button>
			<a class="wm-link-arrow" href="<?php echo esc_url( $weftmark_base ); ?>"><?php esc_html_e( 'Reset', 'weftmark' ); ?></a>
		</div>
	</form>

	<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
		<?php dynamic_sidebar( 'shop-filters' ); ?>
	<?php endif; ?>
</aside>
<div class="wm-filters-backdrop" hidden></div>
