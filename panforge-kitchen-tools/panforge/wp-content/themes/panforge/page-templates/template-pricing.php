<?php
/**
 * Template Name: Pricing — Keep Sharp plans, kit savings & shipping
 * Template Post Type: page
 *
 * SEO intent: "knife sharpening subscription", "how much does a good chef knife cost", "kitchen knife set price".
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$panforge_ship  = panforge_mod( 'panforge_free_ship' );
$panforge_vanil = class_exists( 'WooCommerce' ) ? panforge_products_by_sku( array( 'PF-KNF-GYU210', 'PF-KNF-DE20', 'PF-PAN-CS28' ) ) : array();
$panforge_years = 20;
?>
<main id="main" class="pf-main pf-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="pf-landing-hero pf-landing-hero--center">
			<div class="pf-wrap pf-narrow">
				<p class="pf-eyebrow"><?php esc_html_e( 'Honest pricing', 'panforge' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="pf-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="pf-section" id="keep-sharp">
			<div class="pf-wrap">
				<?php panforge_section_head( __( 'Keep Sharp plans', 'panforge' ), __( 'Your whole block, whetstone-sharp all year', 'panforge' ) ); ?>
				<?php
				if ( shortcode_exists( 'panforge_plans' ) ) {
					echo do_shortcode( '[panforge_plans]' );
				}
				?>
			</div>
		</section>

		<section class="pf-section pf-section--tint" id="bulk">
			<div class="pf-wrap pf-split">
				<div>
					<p class="pf-eyebrow"><?php esc_html_e( 'Build-a-kit savings', 'panforge' ); ?></p>
					<h2><?php esc_html_e( 'Kit out your kitchen, save automatically', 'panforge' ); ?></h2>
					<p><?php esc_html_e( 'Put three or more different tools in your cart and the discount appears on its own — no codes, no sign-up. Not sure what belongs in your kit? Book a free 30-minute consult and we’ll build it with you.', 'panforge' ); ?></p>
					<a class="pf-link-arrow" href="<?php echo esc_url( add_query_arg( 'service', 'kit-consult', panforge_page_url_by_template( 'page-templates/template-booking.php' ) ) . '#pf-booking' ); ?>"><?php esc_html_e( 'Book a free kit consult', 'panforge' ); ?> <?php echo panforge_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<div>
					<?php
					if ( shortcode_exists( 'panforge_bulk_table' ) ) {
						echo do_shortcode( '[panforge_bulk_table]' );
					}
					?>
					<p class="pf-small"><?php esc_html_e( 'Counts different products, not quantities. Sale items and Keep Sharp plans are excluded.', 'panforge' ); ?></p>
				</div>
			</div>
		</section>

		<?php if ( $panforge_vanil ) : ?>
			<section class="pf-section" id="cost-per-year">
				<div class="pf-wrap">
					<?php panforge_section_head( __( 'Cost per year', 'panforge' ), __( 'What a good tool really costs', 'panforge' ) ); ?>
					<p class="pf-lede pf-narrow-left"><?php esc_html_e( 'A well-made knife or pan isn’t a purchase you repeat. Spread over twenty years of daily cooking — with free sharpening and a lifetime defect warranty — the tools cooks love cost less than a takeaway coffee a month.', 'panforge' ); ?></p>
					<div class="pf-unit-compare">
						<?php foreach ( $panforge_vanil as $panforge_p ) : ?>
							<a href="<?php echo esc_url( $panforge_p->get_permalink() ); ?>" class="pf-unit-card">
								<span class="pf-unit-card__media"><?php echo panforge_product_media( $panforge_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<strong><?php echo esc_html( $panforge_p->get_name() ); ?></strong>
								<span><?php echo esc_html( $panforge_p->get_meta( '_pf_size' ) ); ?> · <?php echo wp_kses_post( $panforge_p->get_price_html() ); ?></span>
								<span class="pf-unit-price"><?php echo wp_kses_post( wc_price( (float) wc_get_price_to_display( $panforge_p ) / $panforge_years ) ); ?> <?php /* translators: %d: years */ echo esc_html( sprintf( __( '/ year over %d years', 'panforge' ), $panforge_years ) ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="pf-section pf-section--tint" id="shipping">
			<div class="pf-wrap pf-narrow">
				<h2><?php esc_html_e( 'Shipping rates', 'panforge' ); ?></h2>
				<table class="pf-tier-table pf-tier-table--wide">
					<thead><tr><th><?php esc_html_e( 'Option', 'panforge' ); ?></th><th><?php esc_html_e( 'Price', 'panforge' ); ?></th><th><?php esc_html_e( 'Timing', 'panforge' ); ?></th></tr></thead>
					<tbody>
						<tr><td><?php esc_html_e( 'Standard', 'panforge' ); ?></td><td>$7.95</td><td><?php esc_html_e( '3–5 business days', 'panforge' ); ?></td></tr>
						<?php /* translators: %s: threshold */ ?>
						<tr><td><?php echo esc_html( sprintf( __( 'Orders over $%s', 'panforge' ), $panforge_ship ) ); ?></td><td><strong><?php esc_html_e( 'Free', 'panforge' ); ?></strong></td><td><?php esc_html_e( '3–5 business days', 'panforge' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Engraving (per item)', 'panforge' ); ?></td><td>$12</td><td><?php esc_html_e( 'Adds 1 business day', 'panforge' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Knife sharpening (non-Panforge knives)', 'panforge' ); ?></td><td>$8</td><td><?php esc_html_e( 'Same day at the workshop', 'panforge' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Workshop pickup', 'panforge' ); ?></td><td><strong><?php esc_html_e( 'Free', 'panforge' ); ?></strong></td><td><?php esc_html_e( 'Tue–Sat, 9 am – 5 pm', 'panforge' ); ?></td></tr>
					</tbody>
				</table>
				<p class="pf-small"><?php esc_html_e( 'Rates shown are our defaults; your exact shipping is calculated at checkout.', 'panforge' ); ?></p>

				<h2><?php esc_html_e( 'Pricing questions', 'panforge' ); ?></h2>
				<?php
				panforge_faq(
					array(
						__( 'How does Keep Sharp work?', 'panforge' )                         => __( 'When your knives are due we email a prepaid, padded sleeve. Post them in, we sharpen on whetstones, inspect and return them within five working days. Pause or cancel any month from My Account.', 'panforge' ),
						__( 'Do I need a plan for knives I bought from Panforge?', 'panforge' ) => __( 'No — every knife we sell is sharpened free for life. Plans are for the rest of your block: older knives, gifts and other brands.', 'panforge' ),
						__( 'How do build-a-kit savings work?', 'panforge' )                   => __( 'Put 3 different tools in your cart for 5% off them, or 5 or more for 10% off. The saving shows automatically in the cart and at checkout — no code needed.', 'panforge' ),
						__( 'Is engraving worth it?', 'panforge' )                             => __( 'For gifts, absolutely: up to 20 characters laser-etched on the blade spine or handle for $12. Engraved items can only be returned if faulty.', 'panforge' ),
						__( 'Why is a hand-forged knife more expensive?', 'panforge' )          => __( 'Harder steel, thinner grinds and hand finishing take time. You pay once: it holds an edge for months, and we sharpen it free for as long as you own it.', 'panforge' ),
					)
				);
				?>
			</div>
		</section>

		<?php if ( trim( get_the_content() ) ) : ?>
			<section class="pf-section"><div class="pf-wrap pf-prose"><?php the_content(); ?></div></section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
