<?php
/**
 * Product catalogue: shop, appliance categories, brand / part-type / symptom
 * archives and product search.
 *
 * Overrides woocommerce/templates/archive-product.php (WooCommerce 8.6).
 *
 * @package Fettlebox
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$fb_model   = fettlebox_my_model();
$fb_filter  = isset( $_GET['fb_model'] ) && '' !== $fb_model; // phpcs:ignore WordPress.Security.NonceVerification
$fb_term    = get_queried_object();
$fb_actives = fettlebox_active_filters();

do_action( 'woocommerce_before_main_content' );
?>
<div class="shop-head section--grid">
	<div class="wrap">
		<?php woocommerce_breadcrumb(); ?>
		<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
			<h1 class="woocommerce-products-header__title page-title">
				<?php
				if ( $fb_filter ) {
					/* translators: %s: model number */
					echo esc_html( sprintf( __( 'Parts that fit %s', 'fettlebox' ), strtoupper( $fb_model ) ) );
				} else {
					woocommerce_page_title();
				}
				?>
			</h1>
		<?php endif; ?>
		<?php do_action( 'woocommerce_archive_description' ); ?>

		<?php if ( $fb_filter ) : ?>
			<div class="model-bar">
				<?php /* translators: %s: model */ ?>
				<p><?php fettlebox_the_icon( 'check' ); ?><?php echo wp_kses( sprintf( __( 'Showing only parts confirmed for %s, plus universal parts.', 'fettlebox' ), '<code>' . esc_html( strtoupper( $fb_model ) ) . '</code>' ), array( 'code' => array() ) ); ?></p>
				<a class="btn btn--sm btn--ghost" href="<?php echo esc_url( remove_query_arg( array( 'fb_model', 'paged' ) ) ); ?>"><?php esc_html_e( 'Show all parts', 'fettlebox' ); ?></a>
			</div>
		<?php elseif ( fettlebox_has_core() ) : ?>
			<div class="model-bar model-bar--prompt">
				<?php if ( $fb_model ) : ?>
					<?php /* translators: %s: model */ ?>
					<p><?php fettlebox_the_icon( 'info' ); ?><?php echo wp_kses( sprintf( __( 'Your saved model is %s.', 'fettlebox' ), '<code>' . esc_html( strtoupper( $fb_model ) ) . '</code>' ), array( 'code' => array() ) ); ?></p>
					<a class="btn btn--sm" href="<?php echo esc_url( add_query_arg( 'fb_model', rawurlencode( $fb_model ), remove_query_arg( 'paged' ) ) ); ?>"><?php esc_html_e( 'Show only parts that fit', 'fettlebox' ); ?></a>
				<?php else : ?>
					<p><?php fettlebox_the_icon( 'info' ); ?><?php esc_html_e( 'Add your model number to hide parts that will not fit.', 'fettlebox' ); ?></p>
					<form method="get" action="<?php echo esc_url( remove_query_arg( 'paged' ) ); ?>" data-model-form>
						<label for="bar-model" class="screen-reader-text"><?php esc_html_e( 'Model number', 'fettlebox' ); ?></label>
						<input id="bar-model" type="text" name="fb_model" placeholder="<?php esc_attr_e( 'e.g. AWT-5200', 'fettlebox' ); ?>" maxlength="40" required>
						<?php if ( is_search() ) : ?>
							<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><input type="hidden" name="post_type" value="product">
						<?php endif; ?>
						<button class="btn btn--sm" type="submit"><?php esc_html_e( 'Filter', 'fettlebox' ); ?></button>
					</form>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<div class="wrap shop-layout">
	<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'fettlebox' ); ?>">
		<?php fettlebox_filters(); ?>
	</aside>

	<div class="shop-main">
		<?php if ( woocommerce_product_loop() ) : ?>
			<div class="shop-toolbar">
				<button type="button" class="btn btn--ghost btn--sm filters-toggle" aria-controls="shop-filters" aria-expanded="false" data-filters-open><?php fettlebox_the_icon( 'filter' ); ?><?php esc_html_e( 'Filters', 'fettlebox' ); ?><?php echo $fb_actives ? ' (' . esc_html( count( $fb_actives ) ) . ')' : ''; ?></button>
				<?php woocommerce_result_count(); ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>

			<?php if ( $fb_actives ) : ?>
				<div class="active-filters">
					<?php foreach ( $fb_actives as $fb_a ) : ?>
						<?php /* translators: %s: filter label */ ?>
						<a href="<?php echo esc_url( $fb_a['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'fettlebox' ), $fb_a['label'] ) ); ?>"><?php echo esc_html( $fb_a['label'] ); ?><?php fettlebox_the_icon( 'close' ); ?></a>
					<?php endforeach; ?>
					<a class="clear-all" href="<?php echo esc_url( is_product_taxonomy() && $fb_term instanceof WP_Term ? get_term_link( $fb_term ) : fettlebox_shop_url() ); ?>"><?php esc_html_e( 'Clear all', 'fettlebox' ); ?></a>
				</div>
			<?php endif; ?>

			<?php
			woocommerce_output_all_notices();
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
			?>
		<?php else : ?>
			<?php woocommerce_output_all_notices(); ?>
			<div class="fb-empty">
				<?php if ( $fb_filter ) : ?>
					<?php /* translators: %s: model */ ?>
					<h2><?php echo esc_html( sprintf( __( 'No parts listed for %s yet', 'fettlebox' ), strtoupper( $fb_model ) ) ); ?></h2>
					<p><?php esc_html_e( 'Check the number on the rating label (letters like O and 0 are easy to mix up), or show us the label on a free fit-check call and we will find the part.', 'fettlebox' ); ?></p>
				<?php elseif ( is_search() ) : ?>
					<?php /* translators: %s: search terms */ ?>
					<h2><?php echo esc_html( sprintf( __( 'Nothing matches "%s"', 'fettlebox' ), get_search_query() ) ); ?></h2>
					<p><?php esc_html_e( 'Try the part number printed on the old part, or your appliance model number.', 'fettlebox' ); ?></p>
				<?php else : ?>
					<h2><?php esc_html_e( 'No parts match these filters', 'fettlebox' ); ?></h2>
					<p><?php esc_html_e( 'Remove a filter or two to see more parts.', 'fettlebox' ); ?></p>
				<?php endif; ?>
				<p>
					<a class="btn" href="<?php echo esc_url( fettlebox_shop_url() ); ?>"><?php esc_html_e( 'Show all parts', 'fettlebox' ); ?></a>
					<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( add_query_arg( 'type', 'fit-check', fettlebox_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a free fit check', 'fettlebox' ); ?></a>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
