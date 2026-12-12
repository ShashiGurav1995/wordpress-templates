<?php
/**
 * Shop, category, occasion and recipient listings with a filter sidebar.
 *
 * @package Pairloom
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$pl_term      = is_product_taxonomy() ? get_queried_object() : null;
$pl_base      = pairloom_archive_base_url();
$pl_active    = pairloom_filters_active();
$pl_taxes     = pairloom_filter_taxonomies();
// phpcs:disable WordPress.Security.NonceVerification
$pl_min       = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '';
$pl_max       = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '';
$pl_sale      = ! empty( $_GET['sale'] );
$pl_fast      = ! empty( $_GET['fast'] );
$pl_orderby   = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : '';
// phpcs:enable
$pl_thumb_id  = ( $pl_term && 'product_cat' === $pl_term->taxonomy ) ? get_term_meta( $pl_term->term_id, 'thumbnail_id', true ) : 0;

do_action( 'woocommerce_before_main_content' );
?>

<header class="pl-shophead<?php echo $pl_thumb_id ? ' has-media' : ''; ?>">
	<div class="pl-shophead__copy">
		<?php pairloom_breadcrumbs(); ?>
		<?php if ( $pl_term && 'product_cat' !== $pl_term->taxonomy ) : ?>
			<p class="pl-eyebrow"><?php echo esc_html( get_taxonomy( $pl_term->taxonomy )->labels->singular_name ); ?></p>
		<?php endif; ?>
		<h1 class="pl-h1"><?php woocommerce_page_title(); ?></h1>
		<?php
		if ( $pl_term && $pl_term->description ) {
			echo '<div class="pl-lede">' . wp_kses_post( wpautop( $pl_term->description ) ) . '</div>';
		} elseif ( is_shop() && ! is_search() ) {
			echo '<p class="pl-lede">' . esc_html( pairloom_mod( 'shop_intro' ) ) . '</p>';
		}
		?>
	</div>
	<?php if ( $pl_thumb_id ) : ?>
		<div class="pl-shophead__media"><?php echo wp_get_attachment_image( $pl_thumb_id, 'medium_large', false, array( 'alt' => '' ) ); ?></div>
	<?php endif; ?>
</header>

<?php
if ( is_shop() && ! is_search() && ! $pl_active ) {
	$pl_cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( $pl_cats && ! is_wp_error( $pl_cats ) ) {
		echo '<nav class="pl-chiprow pl-chiprow--cats" aria-label="' . esc_attr__( 'Categories', 'pairloom' ) . '">';
		foreach ( $pl_cats as $pl_cat ) {
			echo '<a class="pl-pill" href="' . esc_url( get_term_link( $pl_cat ) ) . '">' . esc_html( $pl_cat->name ) . ' <span>' . esc_html( $pl_cat->count ) . '</span></a>';
		}
		echo '</nav>';
	}
}
?>

<div class="pl-shop">
	<aside class="pl-filters" id="pl-filters" data-pl-filters aria-label="<?php esc_attr_e( 'Filters', 'pairloom' ); ?>">
		<div class="pl-filters__head">
			<h2 class="pl-filters__title"><?php pairloom_the_icon( 'filter', 18 ); ?> <?php esc_html_e( 'Filter Pairs', 'pairloom' ); ?></h2>
			<button type="button" class="pl-iconbtn pl-filters__close" data-pl-filters-close><?php pairloom_the_icon( 'close', 20 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'pairloom' ); ?></span></button>
		</div>
		<form class="pl-filters__form" method="get" action="<?php echo esc_url( $pl_base ); ?>" data-pl-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<?php if ( $pl_orderby ) : ?>
				<input type="hidden" name="orderby" value="<?php echo esc_attr( $pl_orderby ); ?>">
			<?php endif; ?>

			<fieldset class="pl-filter">
				<legend><?php esc_html_e( 'Quick picks', 'pairloom' ); ?></legend>
				<label class="pl-check"><input type="checkbox" name="fast" value="1" <?php checked( $pl_fast ); ?>> <span><?php esc_html_e( 'Ships in 3 days or less', 'pairloom' ); ?></span></label>
				<label class="pl-check"><input type="checkbox" name="sale" value="1" <?php checked( $pl_sale ); ?>> <span><?php esc_html_e( 'On sale', 'pairloom' ); ?></span></label>
			</fieldset>

			<?php
			foreach ( $pl_taxes as $pl_param => $pl_def ) :
				if ( $pl_term && $pl_term->taxonomy === $pl_def[0] ) {
					continue;
				}
				$pl_terms = get_terms(
					array(
						'taxonomy'   => $pl_def[0],
						'hide_empty' => true,
					)
				);
				if ( ! $pl_terms || is_wp_error( $pl_terms ) ) {
					continue;
				}
				$pl_selected = pairloom_filter_values( $pl_param );
				?>
				<fieldset class="pl-filter">
					<legend><?php echo esc_html( $pl_def[1] ); ?></legend>
					<?php foreach ( $pl_terms as $pl_t ) : ?>
						<label class="pl-check">
							<input type="checkbox" name="<?php echo esc_attr( $pl_param ); ?>[]" value="<?php echo esc_attr( $pl_t->slug ); ?>" <?php checked( in_array( $pl_t->slug, $pl_selected, true ) ); ?>>
							<span><?php echo esc_html( $pl_t->name ); ?></span>
							<em><?php echo esc_html( $pl_t->count ); ?></em>
						</label>
					<?php endforeach; ?>
				</fieldset>
			<?php endforeach; ?>

			<fieldset class="pl-filter">
				<legend><?php esc_html_e( 'Price', 'pairloom' ); ?></legend>
				<div class="pl-price-range">
					<label><span><?php esc_html_e( 'Min', 'pairloom' ); ?></span><input type="number" name="min_price" min="0" step="5" inputmode="numeric" value="<?php echo esc_attr( $pl_min ); ?>" placeholder="0"></label>
					<span aria-hidden="true">&ndash;</span>
					<label><span><?php esc_html_e( 'Max', 'pairloom' ); ?></span><input type="number" name="max_price" min="0" step="5" inputmode="numeric" value="<?php echo esc_attr( $pl_max ); ?>" placeholder="200"></label>
				</div>
			</fieldset>

			<div class="pl-filters__actions">
				<button type="submit" class="pl-btn pl-btn--primary pl-btn--block"><?php esc_html_e( 'Show Pairs', 'pairloom' ); ?></button>
				<?php if ( $pl_active ) : ?>
					<a class="pl-link" href="<?php echo esc_url( $pl_base ); ?>"><?php esc_html_e( 'Clear all', 'pairloom' ); ?></a>
				<?php endif; ?>
			</div>
		</form>
	</aside>
	<div class="pl-filters__backdrop" data-pl-filters-close hidden></div>

	<div class="pl-shop__main">
		<div class="pl-toolbar">
			<button type="button" class="pl-btn pl-btn--ghost pl-btn--sm pl-toolbar__filter" data-pl-filters-open aria-controls="pl-filters" aria-expanded="false">
				<?php pairloom_the_icon( 'filter', 16 ); ?> <?php esc_html_e( 'Filters', 'pairloom' ); ?>
			</button>
			<?php
			woocommerce_result_count();
			woocommerce_catalog_ordering();
			?>
		</div>

		<?php if ( $pl_active ) : ?>
			<ul class="pl-active-filters" aria-label="<?php esc_attr_e( 'Active filters', 'pairloom' ); ?>">
				<?php
				foreach ( $pl_taxes as $pl_param => $pl_def ) {
					foreach ( pairloom_filter_values( $pl_param ) as $pl_slug ) {
						$pl_t = get_term_by( 'slug', $pl_slug, $pl_def[0] );
						if ( $pl_t ) {
							/* translators: %s: filter value */
							echo '<li><a href="' . esc_url( pairloom_filter_remove_url( $pl_param, $pl_slug ) ) . '" aria-label="' . esc_attr( sprintf( __( 'Remove filter %s', 'pairloom' ), $pl_t->name ) ) . '">' . esc_html( $pl_t->name ) . pairloom_icon( 'close', 12 ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
						}
					}
				}
				if ( $pl_fast ) {
					echo '<li><a href="' . esc_url( pairloom_filter_remove_url( 'fast' ) ) . '">' . esc_html__( 'Ships fast', 'pairloom' ) . pairloom_icon( 'close', 12 ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				if ( $pl_sale ) {
					echo '<li><a href="' . esc_url( pairloom_filter_remove_url( 'sale' ) ) . '">' . esc_html__( 'On sale', 'pairloom' ) . pairloom_icon( 'close', 12 ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				if ( '' !== $pl_min || '' !== $pl_max ) {
					$pl_price_url = remove_query_arg( array( 'min_price', 'max_price', 'paged' ) );
					/* translators: 1: min, 2: max */
					echo '<li><a href="' . esc_url( $pl_price_url ) . '">' . esc_html( sprintf( __( 'Price %1$s–%2$s', 'pairloom' ), '' !== $pl_min ? '$' . $pl_min : '$0', '' !== $pl_max ? '$' . $pl_max : '+' ) ) . pairloom_icon( 'close', 12 ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
				<li><a class="pl-link" href="<?php echo esc_url( $pl_base ); ?>"><?php esc_html_e( 'Clear all', 'pairloom' ); ?></a></li>
			</ul>
		<?php endif; ?>

		<?php
		if ( woocommerce_product_loop() ) {
			wc_print_notices();
			woocommerce_product_loop_start();
			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}
			woocommerce_product_loop_end();
			woocommerce_pagination();
		} else {
			?>
			<div class="pl-empty">
				<?php echo pairloom_mark_svg( 'pl-empty__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2 class="pl-h3"><?php esc_html_e( 'No Pairs match those filters', 'pairloom' ); ?></h2>
				<p><?php esc_html_e( 'Try removing a filter, or tell us what you have in mind on a free 15-minute call.', 'pairloom' ); ?></p>
				<p class="pl-empty__actions">
					<a class="pl-btn pl-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See all Pairs', 'pairloom' ); ?></a>
					<?php if ( function_exists( 'pairloom_page_url' ) && pairloom_page_url( 'booking' ) ) : ?>
						<a class="pl-btn pl-btn--ghost" href="<?php echo esc_url( pairloom_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a call', 'pairloom' ); ?></a>
					<?php endif; ?>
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
