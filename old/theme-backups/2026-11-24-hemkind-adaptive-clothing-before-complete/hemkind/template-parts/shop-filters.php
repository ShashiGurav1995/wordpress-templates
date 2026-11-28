<?php
/**
 * Built-in adaptive filter form (need, feature, size, price) plus category navigation.
 * Works without JavaScript; filters are plain GET parameters handled in inc/woocommerce.php.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hemkind_current = is_product_taxonomy() ? get_queried_object() : null;
$hemkind_groups  = array(
	'hk_need'    => array( 'hk_need', __( 'Designed for', 'hemkind' ) ),
	'hk_feature' => array( 'hk_feature', __( 'Closures & features', 'hemkind' ) ),
	'hk_size'    => array( 'pa_size', __( 'Size', 'hemkind' ) ),
);
// phpcs:disable WordPress.Security.NonceVerification
$hemkind_min = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '';
$hemkind_max = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '';
// phpcs:enable
?>
<form class="hk-filters" method="get" action="<?php echo esc_url( hemkind_archive_url() ); ?>">
	<?php
	// Preserve search and sort.
	foreach ( array( 's', 'post_type', 'orderby' ) as $hemkind_keep ) {
		if ( isset( $_GET[ $hemkind_keep ] ) && is_string( $_GET[ $hemkind_keep ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $hemkind_keep ), esc_attr( sanitize_text_field( wp_unslash( $_GET[ $hemkind_keep ] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}

	$hemkind_cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $hemkind_cats && ! is_wp_error( $hemkind_cats ) ) :
		?>
		<div class="hk-filter-group">
			<h3 class="hk-filter-title"><?php esc_html_e( 'Category', 'hemkind' ); ?></h3>
			<ul class="hk-cat-links">
				<li><a href="<?php echo esc_url( hemkind_shop_url() ); ?>" <?php echo is_shop() ? 'aria-current="page"' : ''; ?>><?php esc_html_e( 'All products', 'hemkind' ); ?></a></li>
				<?php foreach ( $hemkind_cats as $hemkind_cat ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $hemkind_cat ) ); ?>" <?php echo ( $hemkind_current && $hemkind_current->term_id === $hemkind_cat->term_id ) ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $hemkind_cat->name ); ?> <span>(<?php echo esc_html( $hemkind_cat->count ); ?>)</span></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php
	foreach ( $hemkind_groups as $hemkind_key => $hemkind_group ) :
		if ( ! taxonomy_exists( $hemkind_group[0] ) ) {
			continue;
		}
		if ( $hemkind_current && $hemkind_current->taxonomy === $hemkind_group[0] ) {
			continue; // Already on this term's archive.
		}
		$hemkind_terms = get_terms( array( 'taxonomy' => $hemkind_group[0], 'hide_empty' => true ) );
		if ( ! $hemkind_terms || is_wp_error( $hemkind_terms ) ) {
			continue;
		}
		$hemkind_selected = hemkind_selected( $hemkind_key );
		?>
		<fieldset class="hk-filter-group">
			<legend class="hk-filter-title"><?php echo esc_html( $hemkind_group[1] ); ?></legend>
			<?php if ( 'hk_feature' === $hemkind_key ) : ?><p class="hk-filter-hint"><?php esc_html_e( 'Shows items with every feature you tick.', 'hemkind' ); ?></p><?php endif; ?>
			<div class="<?php echo 'hk_size' === $hemkind_key ? 'hk-size-grid' : 'hk-checks'; ?>">
				<?php foreach ( $hemkind_terms as $hemkind_t ) : ?>
					<label class="hk-check">
						<input type="checkbox" name="<?php echo esc_attr( $hemkind_key ); ?>[]" value="<?php echo esc_attr( $hemkind_t->slug ); ?>" <?php checked( in_array( $hemkind_t->slug, $hemkind_selected, true ) ); ?>>
						<span><?php echo esc_html( $hemkind_t->name ); ?><?php if ( 'hk_size' !== $hemkind_key ) : ?> <small>(<?php echo esc_html( $hemkind_t->count ); ?>)</small><?php endif; ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>
	<?php endforeach; ?>

	<fieldset class="hk-filter-group">
		<legend class="hk-filter-title"><?php esc_html_e( 'Price', 'hemkind' ); ?></legend>
		<div class="hk-price-row">
			<label><span><?php esc_html_e( 'Min', 'hemkind' ); ?></span><input type="number" inputmode="numeric" min="0" step="1" name="min_price" value="<?php echo esc_attr( $hemkind_min ); ?>" placeholder="0"></label>
			<span aria-hidden="true">–</span>
			<label><span><?php esc_html_e( 'Max', 'hemkind' ); ?></span><input type="number" inputmode="numeric" min="0" step="1" name="max_price" value="<?php echo esc_attr( $hemkind_max ); ?>" placeholder="200"></label>
		</div>
	</fieldset>

	<div class="hk-filter-actions">
		<button type="submit" class="button button--dark"><?php esc_html_e( 'Show results', 'hemkind' ); ?></button>
		<a class="hk-clear-filters" href="<?php echo esc_url( hemkind_archive_url() ); ?>"><?php esc_html_e( 'Clear all', 'hemkind' ); ?></a>
	</div>
</form>
