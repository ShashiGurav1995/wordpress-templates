<?php
/**
 * Template Name: Pricing
 *
 * @package Pairloom
 */

get_header();

/**
 * Price range of a category's published products.
 *
 * @param int $term_id Category.
 * @return array{0: float, 1: float}|null
 */
$pl_range = static function ( $term_id ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return null;
	}
	$term = get_term( $term_id, 'product_cat' );
	if ( ! $term || is_wp_error( $term ) ) {
		return null;
	}
	$products = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 50,
			'category' => array( $term->slug ),
		)
	);
	$prices   = array_filter(
		array_map(
			static function ( $p ) {
				return (float) $p->get_price();
			},
			$products
		)
	);
	return $prices ? array( min( $prices ), max( $prices ) ) : null;
};

$pl_cats  = taxonomy_exists( 'product_cat' ) ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
) : array();
$pl_tiers = function_exists( 'pairloom_volume_tiers' ) ? pairloom_volume_tiers() : array();
ksort( $pl_tiers );
$pl_free  = function_exists( 'pairloom_free_shipping_min' ) ? pairloom_free_shipping_min() : 0;
$pl_money = static function ( $n ) {
	return function_exists( 'wc_price' ) ? wc_price( $n, array( 'decimals' => floor( $n ) == $n ? 0 : 2 ) ) : esc_html( '$' . $n ); // phpcs:ignore Universal.Operators.StrictComparisons
};
$pl_shop  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<main id="main" class="pl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/page-head', null, array( 'eyebrow' => __( 'Pricing', 'pairloom' ), 'class' => 'pl-pagehead--center' ) );
		?>

		<section class="pl-section pl-section--tight">
			<div class="pl-wrap">
				<div class="pl-plans">
					<article class="pl-plan">
						<p class="pl-plan__name"><?php esc_html_e( 'Single Pair', 'pairloom' ); ?></p>
						<p class="pl-plan__price"><small><?php esc_html_e( 'from', 'pairloom' ); ?></small> <?php echo wp_kses_post( $pl_money( 24 ) ); ?></p>
						<p class="pl-plan__desc"><?php esc_html_e( 'One personalised keepsake with its digital half. Everything below is included.', 'pairloom' ); ?></p>
						<ul class="pl-ticks">
							<li><?php esc_html_e( 'Physical keepsake, made to order', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Digital half: audio, video, web page or file', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Free designer proof before we make it', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Scheduled email delivery of the digital half', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Ten years of hosting, files yours to download', 'pairloom' ); ?></li>
						</ul>
						<a class="pl-btn pl-btn--ghost pl-btn--block" href="<?php echo esc_url( $pl_shop ); ?>"><?php esc_html_e( 'Choose a Pair', 'pairloom' ); ?></a>
					</article>
					<article class="pl-plan is-featured">
						<p class="pl-plan__flag"><?php esc_html_e( 'Most given', 'pairloom' ); ?></p>
						<p class="pl-plan__name"><?php esc_html_e( 'Gift-ready Pair', 'pairloom' ); ?></p>
						<p class="pl-plan__price"><small><?php esc_html_e( 'from', 'pairloom' ); ?></small> <?php echo wp_kses_post( $pl_money( 30 ) ); ?></p>
						<p class="pl-plan__desc"><?php esc_html_e( 'A single Pair plus linen gift wrap and a handwritten card, sent straight to them.', 'pairloom' ); ?></p>
						<ul class="pl-ticks">
							<li><?php esc_html_e( 'Everything in Single Pair', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Gift wrap and handwritten card (+$6)', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'No prices on the packing slip or gift email', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Optional rush: ships one business day sooner', 'pairloom' ); ?></li>
						</ul>
						<a class="pl-btn pl-btn--primary pl-btn--block" href="<?php echo esc_url( $pl_shop ); ?>"><?php esc_html_e( 'Personalise a gift', 'pairloom' ); ?></a>
					</article>
					<article class="pl-plan">
						<p class="pl-plan__name"><?php esc_html_e( 'Team & events', 'pairloom' ); ?></p>
						<p class="pl-plan__price"><small><?php esc_html_e( 'save up to', 'pairloom' ); ?></small> <?php echo esc_html( $pl_tiers ? max( $pl_tiers ) . '%' : '20%' ); ?></p>
						<p class="pl-plan__desc"><?php esc_html_e( 'Ten or more Pairs in one order are discounted automatically at checkout.', 'pairloom' ); ?></p>
						<ul class="pl-ticks">
							<li><?php esc_html_e( 'Different names and messages on each Pair', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'One proof sheet for the whole order', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Ship to one address or many', 'pairloom' ); ?></li>
							<li><?php esc_html_e( 'Free 30-minute planning call', 'pairloom' ); ?></li>
						</ul>
						<?php if ( function_exists( 'pairloom_page_url' ) ) : ?>
							<a class="pl-btn pl-btn--ghost pl-btn--block" href="<?php echo esc_url( add_query_arg( 'type', 'team', pairloom_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Plan a team order', 'pairloom' ); ?></a>
						<?php endif; ?>
					</article>
				</div>
			</div>
		</section>

		<?php if ( $pl_cats && ! is_wp_error( $pl_cats ) ) : ?>
			<section class="pl-section pl-section--alt">
				<div class="pl-wrap">
					<?php pairloom_section_head( __( 'By category', 'pairloom' ), __( 'What each kind of Pair costs', 'pairloom' ), __( 'Prices include the digital half and the proof. Shipping is added at checkout.', 'pairloom' ) ); ?>
					<div class="pl-table-scroll">
						<table class="pl-price-table">
							<thead><tr><th scope="col"><?php esc_html_e( 'Category', 'pairloom' ); ?></th><th scope="col"><?php esc_html_e( 'Price', 'pairloom' ); ?></th><th scope="col"><?php esc_html_e( 'Pairs', 'pairloom' ); ?></th><th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Link', 'pairloom' ); ?></span></th></tr></thead>
							<tbody>
								<?php
								foreach ( $pl_cats as $pl_cat ) :
									$pl_r = $pl_range( $pl_cat->term_id );
									if ( ! $pl_r ) {
										continue;
									}
									?>
									<tr>
										<th scope="row"><?php echo esc_html( $pl_cat->name ); ?></th>
										<td><?php echo wp_kses_post( $pl_r[0] === $pl_r[1] ? $pl_money( $pl_r[0] ) : $pl_money( $pl_r[0] ) . ' &ndash; ' . $pl_money( $pl_r[1] ) ); ?></td>
										<td><?php echo esc_html( $pl_cat->count ); ?></td>
										<td><a class="pl-link-arrow" href="<?php echo esc_url( get_term_link( $pl_cat ) ); ?>"><?php esc_html_e( 'Browse', 'pairloom' ); ?> <?php pairloom_the_icon( 'arrow', 14 ); ?></a></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="pl-section">
			<div class="pl-wrap pl-pricing-grid">
				<div>
					<h2 class="pl-h3"><?php esc_html_e( 'Add-ons', 'pairloom' ); ?></h2>
					<dl class="pl-addons">
						<div><dt><?php esc_html_e( 'Gift wrap & handwritten card', 'pairloom' ); ?></dt><dd><?php echo wp_kses_post( $pl_money( 6 ) ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Rush: ships 1 business day sooner', 'pairloom' ); ?></dt><dd><?php echo wp_kses_post( $pl_money( 12 ) ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Scheduled digital delivery', 'pairloom' ); ?></dt><dd><?php esc_html_e( 'Free', 'pairloom' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Proof and one round of changes', 'pairloom' ); ?></dt><dd><?php esc_html_e( 'Free', 'pairloom' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Design call with a person', 'pairloom' ); ?></dt><dd><?php esc_html_e( 'Free', 'pairloom' ); ?></dd></div>
					</dl>
					<p class="pl-small"><?php esc_html_e( 'Add-on prices can vary by Pair and are always shown before you add to cart.', 'pairloom' ); ?></p>
				</div>
				<div>
					<h2 class="pl-h3"><?php esc_html_e( 'Team discounts', 'pairloom' ); ?></h2>
					<dl class="pl-addons">
						<?php foreach ( $pl_tiers as $pl_qty => $pl_pct ) : ?>
							<?php /* translators: %d: quantity */ ?>
							<div><dt><?php echo esc_html( sprintf( __( '%d+ Pairs in one order', 'pairloom' ), $pl_qty ) ); ?></dt><dd><?php echo esc_html( sprintf( /* translators: %d: percent */ __( '%d%% off', 'pairloom' ), $pl_pct ) ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
					<h2 class="pl-h3"><?php esc_html_e( 'Shipping', 'pairloom' ); ?></h2>
					<dl class="pl-addons">
						<div><dt><?php esc_html_e( 'US standard, 3–5 days', 'pairloom' ); ?></dt><dd><?php echo $pl_free ? wp_kses_post( sprintf( /* translators: %s: amount */ __( '$6.95, free over %s', 'pairloom' ), $pl_money( $pl_free ) ) ) : esc_html( '$6.95' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'US express, 1–2 days', 'pairloom' ); ?></dt><dd><?php echo wp_kses_post( $pl_money( 14.95 ) ); ?></dd></div>
						<div><dt><?php esc_html_e( 'International, tracked', 'pairloom' ); ?></dt><dd><?php echo wp_kses_post( $pl_money( 18 ) ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Digital half', 'pairloom' ); ?></dt><dd><?php esc_html_e( 'Instant', 'pairloom' ); ?></dd></div>
					</dl>
				</div>
			</div>
		</section>

		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="pl-wrap pl-narrow"><div class="pl-content entry-content"><?php the_content(); ?></div></div>
		<?php endif; ?>

		<?php if ( function_exists( 'pairloom_faq_html' ) ) : ?>
			<section class="pl-section">
				<div class="pl-wrap pl-narrow">
					<?php pairloom_section_head( __( 'Questions', 'pairloom' ), __( 'Pricing questions', 'pairloom' ) ); ?>
					<?php echo pairloom_faq_html( pairloom_faqs( 'ordering' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
