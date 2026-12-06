<?php
/**
 * Catalogue filter sidebar (a drawer on mobile). Works without JavaScript: it is a plain GET form.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$panforge_filters = panforge_current_filters();
$panforge_base    = panforge_catalogue_base_url();
$panforge_current = is_product_category() ? get_queried_object_id() : 0;
$panforge_groups  = array(
	'pf_material' => __( 'Material', 'panforge' ),
	'pf_maker'    => __( 'Maker', 'panforge' ),
);
?>
<aside class="pf-filters" id="pf-filters" aria-label="<?php esc_attr_e( 'Product filters', 'panforge' ); ?>">
	<div class="pf-filters__head">
		<h2><?php esc_html_e( 'Filter', 'panforge' ); ?></h2>
		<button type="button" class="pf-filter-close" aria-controls="pf-filters">
			<?php echo panforge_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'panforge' ); ?></span>
		</button>
	</div>

	<?php
	$panforge_depts = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	?>
	<?php if ( $panforge_depts && ! is_wp_error( $panforge_depts ) ) : ?>
		<div class="pf-filter-group">
			<h3><?php esc_html_e( 'Department', 'panforge' ); ?></h3>
			<ul class="pf-filter-links">
				<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( is_shop() && ! is_search() ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All tools', 'panforge' ); ?></a></li>
				<?php foreach ( $panforge_depts as $panforge_term ) : ?>
					<li>
						<a href="<?php echo esc_url( get_term_link( $panforge_term ) ); ?>"<?php echo $panforge_current === $panforge_term->term_id ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $panforge_term->name ); ?> <span><?php echo esc_html( $panforge_term->count ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<form class="pf-filter-form" method="get" action="<?php echo esc_url( $panforge_base ); ?>">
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

		<?php foreach ( $panforge_groups as $panforge_tax => $panforge_label ) : ?>
			<?php
			if ( ! taxonomy_exists( $panforge_tax ) || is_tax( $panforge_tax ) ) {
				continue;
			}
			$panforge_terms = get_terms(
				array(
					'taxonomy'   => $panforge_tax,
					'hide_empty' => true,
				)
			);
			if ( ! $panforge_terms || is_wp_error( $panforge_terms ) ) {
				continue;
			}
			?>
			<fieldset class="pf-filter-group">
				<legend><?php echo esc_html( $panforge_label ); ?></legend>
				<?php foreach ( $panforge_terms as $panforge_term ) : ?>
					<label class="pf-check">
						<input type="checkbox" name="<?php echo esc_attr( $panforge_tax ); ?>[]" value="<?php echo esc_attr( $panforge_term->slug ); ?>" <?php checked( in_array( $panforge_term->slug, $panforge_filters[ $panforge_tax ], true ) ); ?>>
						<span><?php echo esc_html( $panforge_term->name ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>

		<fieldset class="pf-filter-group">
			<legend><?php esc_html_e( 'Price', 'panforge' ); ?></legend>
			<div class="pf-price-range">
				<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'panforge' ); ?></span><input type="number" name="min_price" min="0" step="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Min', 'panforge' ); ?>" value="<?php echo esc_attr( $panforge_filters['min_price'] ); ?>"></label>
				<span aria-hidden="true">–</span>
				<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'panforge' ); ?></span><input type="number" name="max_price" min="0" step="1" inputmode="numeric" placeholder="<?php esc_attr_e( 'Max', 'panforge' ); ?>" value="<?php echo esc_attr( $panforge_filters['max_price'] ); ?>"></label>
			</div>
		</fieldset>

		<?php if ( wc_review_ratings_enabled() ) : ?>
			<fieldset class="pf-filter-group">
				<legend><?php esc_html_e( 'Rating', 'panforge' ); ?></legend>
				<label class="pf-check"><input type="radio" name="rating_filter" value="" <?php checked( '', $panforge_filters['rating_filter'] ); ?>><span><?php esc_html_e( 'Any', 'panforge' ); ?></span></label>
				<label class="pf-check"><input type="radio" name="rating_filter" value="4,5" <?php checked( '4,5', $panforge_filters['rating_filter'] ); ?>><span><?php esc_html_e( '4★ & up', 'panforge' ); ?></span></label>
				<label class="pf-check"><input type="radio" name="rating_filter" value="5" <?php checked( '5', $panforge_filters['rating_filter'] ); ?>><span><?php esc_html_e( '5★ only', 'panforge' ); ?></span></label>
			</fieldset>
		<?php endif; ?>

		<fieldset class="pf-filter-group">
			<legend><?php esc_html_e( 'Availability', 'panforge' ); ?></legend>
			<label class="pf-check"><input type="checkbox" name="instock" value="1" <?php checked( '1', $panforge_filters['instock'] ); ?>><span><?php esc_html_e( 'In stock now', 'panforge' ); ?></span></label>
			<label class="pf-check"><input type="checkbox" name="induction" value="1" <?php checked( '1', $panforge_filters['induction'] ); ?>><span><?php esc_html_e( 'Works on induction', 'panforge' ); ?></span></label>
		</fieldset>

		<div class="pf-filter-actions">
			<button type="submit" class="pf-btn pf-btn--small"><?php esc_html_e( 'Show results', 'panforge' ); ?></button>
			<a class="pf-link-arrow" href="<?php echo esc_url( $panforge_base ); ?>"><?php esc_html_e( 'Reset', 'panforge' ); ?></a>
		</div>
	</form>

	<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
		<?php dynamic_sidebar( 'shop-filters' ); ?>
	<?php endif; ?>
</aside>
<div class="pf-filters-backdrop" hidden></div>
