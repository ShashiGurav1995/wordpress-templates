<?php
/**
 * WooCommerce wrapper: catalogue (shop, categories, needs, features, search) and product detail.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hemkind_is_catalogue = is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) );

if ( $hemkind_is_catalogue ) :
	$hemkind_term  = is_product_taxonomy() ? get_queried_object() : null;
	$hemkind_desc  = $hemkind_term && $hemkind_term->description ? $hemkind_term->description : '';
	$hemkind_tone  = 'sage';
	$hemkind_art   = 'top';
	$hemkind_label = __( 'The shop', 'hemkind' );

	if ( $hemkind_term ) {
		$hemkind_tax_labels = array(
			'product_cat' => __( 'Category', 'hemkind' ),
			'hk_need'     => __( 'Shop by need', 'hemkind' ),
			'hk_feature'  => __( 'Adaptive feature', 'hemkind' ),
			'product_tag' => __( 'Tag', 'hemkind' ),
		);
		$hemkind_label = isset( $hemkind_tax_labels[ $hemkind_term->taxonomy ] ) ? $hemkind_tax_labels[ $hemkind_term->taxonomy ] : $hemkind_label;
		$hemkind_needs = hemkind_needs();
		$hemkind_cats  = hemkind_categories();
		if ( 'hk_need' === $hemkind_term->taxonomy && isset( $hemkind_needs[ $hemkind_term->slug ] ) ) {
			$hemkind_tone = $hemkind_needs[ $hemkind_term->slug ]['tone'];
			$hemkind_desc = $hemkind_desc ? $hemkind_desc : $hemkind_needs[ $hemkind_term->slug ]['desc'];
		}
		if ( 'product_cat' === $hemkind_term->taxonomy && isset( $hemkind_cats[ $hemkind_term->slug ] ) ) {
			$hemkind_art = $hemkind_cats[ $hemkind_term->slug ]['art'];
		}
	} elseif ( is_search() ) {
		$hemkind_label = __( 'Search results', 'hemkind' );
	} else {
		$hemkind_desc = __( 'Adaptive clothing and accessories you can filter by need, closure, size and price. Every item lists how it opens, how it fits seated and how easy it is to put on.', 'hemkind' );
	}
	?>
	<section class="shop-hero tone-<?php echo esc_attr( $hemkind_tone ); ?>">
		<div class="wrap shop-hero-grid">
			<div>
				<?php woocommerce_breadcrumb(); ?>
				<span class="eyebrow"><?php echo esc_html( $hemkind_label ); ?></span>
				<h1><?php woocommerce_page_title(); ?></h1>
				<?php if ( $hemkind_desc ) : ?>
					<div class="shop-hero-desc"><?php echo wp_kses_post( wpautop( $hemkind_desc ) ); ?></div>
				<?php endif; ?>
			</div>
			<div class="shop-hero-art" aria-hidden="true"><?php echo hemkind_illustration( $hemkind_art, $hemkind_term ? $hemkind_term->term_id : 0 ); // phpcs:ignore ?></div>
		</div>
		<?php if ( ! $hemkind_term || 'hk_need' !== $hemkind_term->taxonomy ) : ?>
			<nav class="wrap need-pills" aria-label="<?php esc_attr_e( 'Shop by need', 'hemkind' ); ?>">
				<?php foreach ( hemkind_needs() as $hemkind_slug => $hemkind_need ) : ?>
					<a href="<?php echo esc_url( hemkind_term_url( 'hk_need', $hemkind_slug ) ); ?>"><?php echo hemkind_icon( $hemkind_need['icon'] ); // phpcs:ignore ?><?php echo esc_html( $hemkind_need['short'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</section>

	<div class="wrap shop-layout">
		<aside id="hk-filters" class="shop-sidebar" aria-label="<?php esc_attr_e( 'Product filters', 'hemkind' ); ?>">
			<div class="shop-sidebar-head">
				<h2><?php esc_html_e( 'Filter', 'hemkind' ); ?></h2>
				<button type="button" class="icon-button filter-close">
					<?php echo hemkind_icon( 'close' ); // phpcs:ignore ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Close filters', 'hemkind' ); ?></span>
				</button>
			</div>
			<?php get_template_part( 'template-parts/shop-filters' ); ?>
			<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
				<div class="shop-widgets"><?php dynamic_sidebar( 'shop-filters' ); ?></div>
			<?php endif; ?>
		</aside>
		<div class="shop-results">
			<button type="button" class="button button--small filter-open" aria-controls="hk-filters" aria-expanded="false"><?php echo hemkind_icon( 'filter' ); // phpcs:ignore ?><?php esc_html_e( 'Filters', 'hemkind' ); ?></button>
			<?php woocommerce_content(); ?>
		</div>
	</div>

<?php else : ?>
	<div class="wrap woo-page woo-page--product">
		<?php woocommerce_breadcrumb(); ?>
		<?php woocommerce_content(); ?>
	</div>
<?php endif; ?>

<?php
get_footer();
