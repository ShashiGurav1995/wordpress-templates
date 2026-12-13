<?php
/**
 * Template Name: Pricing & kits
 * Template Post Type: page
 *
 * @package Plumbline
 */

get_header();

/**
 * Kits shown on the pricing page. When a product with the matching SKU exists
 * (created by Plumbline Core's demo setup), price and add-to-cart come from WooCommerce.
 */
$plumbline_plans = apply_filters(
	'plumbline_pricing_plans',
	array(
		array(
			'sku'      => 'PL-KIT-LAPTOP',
			'name'     => __( 'Laptop Reset', 'plumbline' ),
			'price'    => 269,
			'was'      => 307,
			'for'      => __( 'For laptop-only workers on a regular table.', 'plumbline' ),
			'features' => array(
				__( 'Tilt Laptop Stand — screen to eye level', 'plumbline' ),
				__( 'Hinge Split Keyboard', 'plumbline' ),
				__( 'Pebble Vertical Mouse', 'plumbline' ),
				__( 'Free 20-min fit session', 'plumbline' ),
			),
			'featured' => false,
		),
		array(
			'sku'      => 'PL-KIT-DESK',
			'name'     => __( 'Full Desk Fit', 'plumbline' ),
			'price'    => 1349,
			'was'      => 1467,
			'for'      => __( 'The complete sit-stand setup most people need.', 'plumbline' ),
			'features' => array(
				__( 'Ledger Standing Desk (140 cm)', 'plumbline' ),
				__( 'Keel Mesh Chair', 'plumbline' ),
				__( 'Halo Monitor Arm', 'plumbline' ),
				__( 'White-glove delivery & assembly', 'plumbline' ),
				__( 'Follow-up setup call after delivery', 'plumbline' ),
			),
			'featured' => true,
		),
		array(
			'sku'      => 'PL-KIT-STUDIO',
			'name'     => __( 'Studio Pro', 'plumbline' ),
			'price'    => 1749,
			'was'      => 1955,
			'for'      => __( 'Long days, dual screens, zero compromises.', 'plumbline' ),
			'features' => array(
				__( 'Plumb Task Chair', 'plumbline' ),
				__( 'Ledger Standing Desk + Duo Monitor Arm', 'plumbline' ),
				__( 'Lumen Task Lamp & Rocker Footrest', 'plumbline' ),
				__( '45-min in-depth setup review included', 'plumbline' ),
			),
			'featured' => false,
		),
	)
);

$plumbline_symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$';

while ( have_posts() ) :
	the_post();
	plumbline_page_hero(
		__( 'Honest pricing', 'plumbline' ),
		get_the_title(),
		__( 'Steady prices instead of constant sales, kits that cost less than their parts, and everything that comes with every order — written down.', 'plumbline' )
	);
	?>
	<section class="section">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Ergonomic kits', 'plumbline' ); ?></span>
					<h2><?php esc_html_e( 'Pick a starting point.', 'plumbline' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'Each kit is sized during checkout follow-up — swap any piece for its equivalent at no charge.', 'plumbline' ); ?></p>
			</div>
			<div class="pricing-grid">
				<?php foreach ( $plumbline_plans as $plumbline_plan ) : ?>
					<?php
					$plumbline_pid   = ( function_exists( 'wc_get_product_id_by_sku' ) && ! empty( $plumbline_plan['sku'] ) ) ? wc_get_product_id_by_sku( $plumbline_plan['sku'] ) : 0;
					$plumbline_kit   = $plumbline_pid ? wc_get_product( $plumbline_pid ) : null;
					$plumbline_price = $plumbline_kit ? (float) $plumbline_kit->get_price() : (float) $plumbline_plan['price'];
					$plumbline_was   = $plumbline_kit && $plumbline_kit->get_regular_price() && $plumbline_kit->is_on_sale() ? (float) $plumbline_kit->get_regular_price() : (float) $plumbline_plan['was'];
					$plumbline_url   = $plumbline_kit ? $plumbline_kit->get_permalink() : plumbline_page_url( 'booking' );
					?>
					<article class="price-card<?php echo $plumbline_plan['featured'] ? ' is-featured' : ''; ?>">
						<?php if ( $plumbline_plan['featured'] ) : ?>
							<span class="badge"><?php esc_html_e( 'Most chosen', 'plumbline' ); ?></span>
						<?php endif; ?>
						<h3><?php echo esc_html( $plumbline_plan['name'] ); ?></h3>
						<p class="muted"><?php echo esc_html( $plumbline_plan['for'] ); ?></p>
						<div class="amount"><?php echo esc_html( $plumbline_symbol . number_format_i18n( $plumbline_price ) ); ?>
							<?php if ( $plumbline_was > $plumbline_price ) : ?>
								<small>
								<?php
								/* translators: %s: amount saved */
								printf( esc_html__( 'save %s vs. separately', 'plumbline' ), esc_html( $plumbline_symbol . number_format_i18n( $plumbline_was - $plumbline_price ) ) );
								?>
								</small>
							<?php endif; ?>
						</div>
						<ul>
							<?php foreach ( $plumbline_plan['features'] as $plumbline_feature ) : ?>
								<li><?php plumbline_the_icon( 'check', 'icon--sm' ); ?><span><?php echo esc_html( $plumbline_feature ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<a class="button<?php echo $plumbline_plan['featured'] ? '' : ' button--ghost'; ?>" href="<?php echo esc_url( $plumbline_url ); ?>"><?php echo $plumbline_kit ? esc_html__( 'View kit', 'plumbline' ) : esc_html__( 'Get sized for this kit', 'plumbline' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--cream">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Included with every order', 'plumbline' ); ?></span>
					<h2><?php esc_html_e( 'The price is the whole price.', 'plumbline' ); ?></h2>
				</div>
			</div>
			<div class="price-breakdown">
				<div><strong><?php echo esc_html( plumbline_opt( 'free_shipping' ) ); ?>+</strong><span class="muted"><?php esc_html_e( 'Free shipping threshold; flat rate below it.', 'plumbline' ); ?></span></div>
				<div><strong>
				<?php
				/* translators: %d: nights */
				printf( esc_html__( '%d nights', 'plumbline' ), (int) plumbline_opt( 'trial_nights' ) );
				?>
				</strong><span class="muted"><?php esc_html_e( 'Home trial with free pickup on chairs and desks.', 'plumbline' ); ?></span></div>
				<div><strong><?php esc_html_e( '10–12 years', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Warranty on desk frames and chairs.', 'plumbline' ); ?></span></div>
				<div><strong><?php esc_html_e( '14 days', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Price protection — we refund the difference if we lower it.', 'plumbline' ); ?></span></div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'Services', 'plumbline' ); ?></span>
					<h2><?php esc_html_e( 'Help, priced plainly.', 'plumbline' ); ?></h2>
				</div>
				<a class="text-link" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a session', 'plumbline' ); ?> <?php plumbline_the_icon( 'arrow', 'icon--sm' ); ?></a>
			</div>
			<div class="service-list">
				<div class="service"><strong><?php esc_html_e( 'Video fit session', 'plumbline' ); ?></strong><div class="amount"><?php esc_html_e( 'Free', 'plumbline' ); ?></div><p class="muted"><?php esc_html_e( '20 minutes with a setup specialist and a written plan.', 'plumbline' ); ?></p></div>
				<div class="service"><strong><?php esc_html_e( 'In-depth setup review', 'plumbline' ); ?></strong><div class="amount"><?php echo esc_html( $plumbline_symbol . (int) plumbline_opt( 'consult_price' ) ); ?></div><p class="muted"><?php esc_html_e( '45 minutes; credited in full against an order within 30 days.', 'plumbline' ); ?></p></div>
				<div class="service"><strong><?php esc_html_e( 'White-glove assembly', 'plumbline' ); ?></strong><div class="amount"><?php echo esc_html( $plumbline_symbol . '79' ); ?></div><p class="muted"><?php esc_html_e( 'Delivery to the room, assembly and packaging removal. Free with the Full Desk Fit kit.', 'plumbline' ); ?></p></div>
			</div>
		</div>
	</section>

	<section class="section section--cream">
		<div class="container faq-grid">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Pricing FAQ', 'plumbline' ); ?></span>
				<h2><?php esc_html_e( 'Money questions, answered.', 'plumbline' ); ?></h2>
			</div>
			<?php plumbline_faq_list( 'pricing' ); ?>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section section--tight"><div class="container--narrow entry-content"><?php the_content(); ?></div></section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
