<?php
/**
 * Catalogue filter sidebar (a drawer on mobile). Works without JavaScript: it is a plain GET form.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$crumbwright_filters = crumbwright_current_filters();
$crumbwright_base    = crumbwright_catalogue_base_url();
$crumbwright_current = is_product_category() ? get_queried_object_id() : 0;
$crumbwright_groups  = array(
	'cw_diet' => __( 'Dietary needs', 'crumbwright' ),
	'cw_bake' => __( 'What you’re baking', 'crumbwright' ),
);
?>
<aside class="cw-filters" id="cw-filters" aria-label="<?php esc_attr_e( 'Product filters', 'crumbwright' ); ?>">
	<div class="cw-filters__head">
		<h2><?php esc_html_e( 'Filter', 'crumbwright' ); ?></h2>
		<button type="button" class="cw-filter-close" aria-controls="cw-filters">
			<?php echo crumbwright_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'crumbwright' ); ?></span>
		</button>
	</div>

	<?php
	$crumbwright_depts = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	?>
	<?php if ( $crumbwright_depts && ! is_wp_error( $crumbwright_depts ) ) : ?>
		<div class="cw-filter-group">
			<h3><?php esc_html_e( 'Department', 'crumbwright' ); ?></h3>
			<ul class="cw-filter-links">
				<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( is_shop() && ! is_search() ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All ingredients', 'crumbwright' ); ?></a></li>
				<?php foreach ( $crumbwright_depts as $crumbwright_term ) : ?>
					<li>
						<a href="<?php echo esc_url( get_term_link( $crumbwright_term ) ); ?>"<?php echo $crumbwright_current === $crumbwright_term->term_id ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $crumbwright_term->name ); ?> <span><?php echo esc_html( $crumbwright_term->count ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<form class="cw-filter-form" method="get" action="<?php echo esc_url( $crumbwright_base ); ?>">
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

		<?php foreach ( $crumbwright_groups as $crumbwright_tax => $crumbwright_label ) : ?>
			<?php
			if ( ! taxonomy_exists( $crumbwright_tax ) || is_tax( $crumbwright_tax ) ) {
				continue;
			}
			$crumbwright_terms = get_terms(
				array(
					'taxonomy'   => $crumbwright_tax,
					'hide_empty' => true,
				)
			);
			if ( ! $crumbwright_terms || is_wp_error( $crumbwright_terms ) ) {
				continue;
			}
			?>
			<fieldset class="cw-filter-group">
				<legend><?php echo esc_html( $crumbwright_label ); ?></legend>
				<?php foreach ( $crumbwright_terms as $crumbwright_term ) : ?>
					<label class="cw-check">
						<input type="checkbox" name="<?php echo esc_attr( $crumbwright_tax ); ?>[]" value="<?php echo esc_attr( $crumbwright_term->slug ); ?>" <?php checked( in_array( $crumbwright_term->slug, $crumbwright_filters[ $crumbwright_tax ], true ) ); ?>>
						<span><?php echo esc_html( $crumbwright_term->name ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>

		<fieldset class="cw-filter-group">
			<legend><?php esc_html_e( 'Price', 'crumbwright' ); ?></legend>
			<div class="cw-price-range">
				<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'crumbwright' ); ?></span><input type="number" name="min_price" min="0" step="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'crumbwright' ); ?>" value="<?php echo esc_attr( $crumbwright_filters['min_price'] ); ?>"></label>
				<span aria-hidden="true">–</span>
				<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'crumbwright' ); ?></span><input type="number" name="max_price" min="0" step="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'crumbwright' ); ?>" value="<?php echo esc_attr( $crumbwright_filters['max_price'] ); ?>"></label>
			</div>
		</fieldset>

		<?php if ( wc_review_ratings_enabled() ) : ?>
			<fieldset class="cw-filter-group">
				<legend><?php esc_html_e( 'Rating', 'crumbwright' ); ?></legend>
				<label class="cw-check"><input type="radio" name="rating_filter" value="" <?php checked( '', $crumbwright_filters['rating_filter'] ); ?>><span><?php esc_html_e( 'Any', 'crumbwright' ); ?></span></label>
				<label class="cw-check"><input type="radio" name="rating_filter" value="4,5" <?php checked( '4,5', $crumbwright_filters['rating_filter'] ); ?>><span><?php esc_html_e( '4★ & up', 'crumbwright' ); ?></span></label>
				<label class="cw-check"><input type="radio" name="rating_filter" value="5" <?php checked( '5', $crumbwright_filters['rating_filter'] ); ?>><span><?php esc_html_e( '5★ only', 'crumbwright' ); ?></span></label>
			</fieldset>
		<?php endif; ?>

		<fieldset class="cw-filter-group">
			<legend><?php esc_html_e( 'Availability', 'crumbwright' ); ?></legend>
			<label class="cw-check"><input type="checkbox" name="instock" value="1" <?php checked( '1', $crumbwright_filters['instock'] ); ?>><span><?php esc_html_e( 'In stock now', 'crumbwright' ); ?></span></label>
			<label class="cw-check"><input type="checkbox" name="heatsafe" value="1" <?php checked( '1', $crumbwright_filters['heatsafe'] ); ?>><span><?php esc_html_e( 'Ships any weather (no cold pack)', 'crumbwright' ); ?></span></label>
		</fieldset>

		<div class="cw-filter-actions">
			<button type="submit" class="cw-btn cw-btn--small"><?php esc_html_e( 'Show results', 'crumbwright' ); ?></button>
			<a class="cw-link-arrow" href="<?php echo esc_url( $crumbwright_base ); ?>"><?php esc_html_e( 'Reset', 'crumbwright' ); ?></a>
		</div>
	</form>

	<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
		<?php dynamic_sidebar( 'shop-filters' ); ?>
	<?php endif; ?>
</aside>
<div class="cw-filters-backdrop" hidden></div>
