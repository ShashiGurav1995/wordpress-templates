<?php
/**
 * Catalogue filter sidebar (shop + category archives).
 * Works without JavaScript: a plain GET form that WooCommerce + Seedlark Core read.
 *
 * @package Seedlark
 */

$seedlark_filters = seedlark_current_filters();
$seedlark_base    = seedlark_catalogue_base_url();
$seedlark_current = is_product_category() ? get_queried_object_id() : 0;
// phpcs:disable WordPress.Security.NonceVerification
$seedlark_keep = array(
	'orderby'   => isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '',
	's'         => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
	'post_type' => isset( $_GET['s'] ) ? 'product' : '',
);
// phpcs:enable
$seedlark_tax_groups = array(
	'sl_cert'   => __( 'Certification', 'seedlark' ),
	'sl_garden' => __( 'Garden type', 'seedlark' ),
);
?>
<aside class="sl-filters" id="sl-filters" aria-label="<?php esc_attr_e( 'Product filters', 'seedlark' ); ?>">
	<div class="sl-filters__head">
		<h2><?php esc_html_e( 'Filter', 'seedlark' ); ?></h2>
		<button type="button" class="sl-filters__close" aria-label="<?php esc_attr_e( 'Close filters', 'seedlark' ); ?>">&times;</button>
	</div>

	<div class="sl-filter-group">
		<h3><?php esc_html_e( 'Department', 'seedlark' ); ?></h3>
		<ul>
			<li class="<?php echo ( is_shop() && ! $seedlark_current ) ? 'is-active' : ''; ?>"><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All supplies', 'seedlark' ); ?></a></li>
			<?php foreach ( seedlark_top_categories( 12 ) as $seedlark_cat ) : ?>
				<li class="<?php echo ( $seedlark_current === $seedlark_cat->term_id ) ? 'is-active' : ''; ?>">
					<a href="<?php echo esc_url( get_term_link( $seedlark_cat ) ); ?>"><?php echo esc_html( $seedlark_cat->name ); ?> <span><?php echo esc_html( $seedlark_cat->count ); ?></span></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<form method="get" action="<?php echo esc_url( $seedlark_base ); ?>">
		<?php foreach ( $seedlark_keep as $seedlark_key => $seedlark_val ) : ?>
			<?php if ( '' !== $seedlark_val ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $seedlark_key ); ?>" value="<?php echo esc_attr( $seedlark_val ); ?>">
			<?php endif; ?>
		<?php endforeach; ?>

		<?php foreach ( $seedlark_tax_groups as $seedlark_tax => $seedlark_label ) : ?>
			<?php
			if ( ! taxonomy_exists( $seedlark_tax ) ) {
				continue;
			}
			$seedlark_terms = get_terms( array( 'taxonomy' => $seedlark_tax, 'hide_empty' => true ) );
			if ( ! $seedlark_terms || is_wp_error( $seedlark_terms ) ) {
				continue;
			}
			?>
			<fieldset class="sl-filter-group">
				<legend><?php echo esc_html( $seedlark_label ); ?></legend>
				<?php foreach ( $seedlark_terms as $seedlark_term ) : ?>
					<label class="sl-check">
						<input type="checkbox" name="<?php echo esc_attr( $seedlark_tax ); ?>[]" value="<?php echo esc_attr( $seedlark_term->slug ); ?>" <?php checked( in_array( $seedlark_term->slug, $seedlark_filters[ $seedlark_tax ], true ) ); ?>>
						<?php echo esc_html( $seedlark_term->name ); ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>

		<fieldset class="sl-filter-group">
			<legend><?php esc_html_e( 'Price', 'seedlark' ); ?></legend>
			<div class="sl-price-row">
				<label class="screen-reader-text" for="sl-min-price"><?php esc_html_e( 'Minimum price', 'seedlark' ); ?></label>
				<input id="sl-min-price" type="number" min="0" step="1" name="min_price" placeholder="$ min" value="<?php echo esc_attr( $seedlark_filters['min_price'] ); ?>">
				<span aria-hidden="true">–</span>
				<label class="screen-reader-text" for="sl-max-price"><?php esc_html_e( 'Maximum price', 'seedlark' ); ?></label>
				<input id="sl-max-price" type="number" min="0" step="1" name="max_price" placeholder="$ max" value="<?php echo esc_attr( $seedlark_filters['max_price'] ); ?>">
			</div>
		</fieldset>

		<fieldset class="sl-filter-group">
			<legend><?php esc_html_e( 'Customer rating', 'seedlark' ); ?></legend>
			<label class="sl-check"><input type="radio" name="rating_filter" value="" <?php checked( '', $seedlark_filters['rating_filter'] ); ?>> <?php esc_html_e( 'Any rating', 'seedlark' ); ?></label>
			<label class="sl-check"><input type="radio" name="rating_filter" value="4,5" <?php checked( '4,5', $seedlark_filters['rating_filter'] ); ?>> <span class="sl-stars" style="--sl-rating:4" aria-hidden="true">★★★★★</span> <?php esc_html_e( '& up', 'seedlark' ); ?></label>
			<label class="sl-check"><input type="radio" name="rating_filter" value="3,4,5" <?php checked( '3,4,5', $seedlark_filters['rating_filter'] ); ?>> <span class="sl-stars" style="--sl-rating:3" aria-hidden="true">★★★★★</span> <?php esc_html_e( '& up', 'seedlark' ); ?></label>
		</fieldset>

		<fieldset class="sl-filter-group">
			<legend><?php esc_html_e( 'Availability', 'seedlark' ); ?></legend>
			<label class="sl-check"><input type="checkbox" name="instock" value="1" <?php checked( '1', $seedlark_filters['instock'] ); ?>> <?php esc_html_e( 'In stock only', 'seedlark' ); ?></label>
		</fieldset>

		<div class="sl-filters__actions">
			<button type="submit" class="sl-btn sl-btn--small"><?php esc_html_e( 'Apply filters', 'seedlark' ); ?></button>
			<a class="sl-btn sl-btn--ghost sl-btn--small" href="<?php echo esc_url( $seedlark_base ); ?>"><?php esc_html_e( 'Reset', 'seedlark' ); ?></a>
		</div>
	</form>

	<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
		<?php dynamic_sidebar( 'shop-filters' ); ?>
	<?php endif; ?>
</aside>
