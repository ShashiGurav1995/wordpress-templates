<?php
/**
 * Template Name: Pricing — Pantry Box, bulk savings & shipping
 * Template Post Type: page
 *
 * SEO intent: "baking ingredient subscription box", "bulk baking supplies price", "vanilla bean price per gram".
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$crumbwright_ship  = crumbwright_mod( 'crumbwright_free_ship' );
$crumbwright_vanil = class_exists( 'WooCommerce' ) ? crumbwright_products_by_sku( array( 'CW-VAN-BEAN5', 'CW-VAN-PASTE', 'CW-VAN-EXT2' ) ) : array();
?>
<main id="main" class="cw-main cw-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="cw-landing-hero cw-landing-hero--center">
			<div class="cw-wrap cw-narrow">
				<p class="cw-eyebrow"><?php esc_html_e( 'Honest pricing', 'crumbwright' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="cw-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="cw-section" id="pantry-box">
			<div class="cw-wrap">
				<?php crumbwright_section_head( __( 'Pantry Box', 'crumbwright' ), __( 'A monthly box of specialty ingredients', 'crumbwright' ) ); ?>
				<?php
				if ( shortcode_exists( 'crumbwright_plans' ) ) {
					echo do_shortcode( '[crumbwright_plans]' );
				}
				?>
			</div>
		</section>

		<section class="cw-section cw-section--tint" id="bulk">
			<div class="cw-wrap cw-split">
				<div>
					<p class="cw-eyebrow"><?php esc_html_e( 'Baker’s bulk pricing', 'crumbwright' ); ?></p>
					<h2><?php esc_html_e( 'Stock up, save automatically', 'crumbwright' ); ?></h2>
					<p><?php esc_html_e( 'Buy three or more of the same ingredient and the discount appears in your cart — no codes, no sign-up. Running a cottage bakery? Book a free wholesale consult for case pricing.', 'crumbwright' ); ?></p>
					<a class="cw-link-arrow" href="<?php echo esc_url( add_query_arg( 'service', 'wholesale', crumbwright_page_url_by_template( 'page-templates/template-booking.php' ) ) . '#cw-booking' ); ?>"><?php esc_html_e( 'Talk wholesale', 'crumbwright' ); ?> <?php echo crumbwright_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<div>
					<?php
					if ( shortcode_exists( 'crumbwright_bulk_table' ) ) {
						echo do_shortcode( '[crumbwright_bulk_table]' );
					}
					?>
					<p class="cw-small"><?php esc_html_e( 'Applies per product line. Sale items and Pantry Boxes are excluded.', 'crumbwright' ); ?></p>
				</div>
			</div>
		</section>

		<?php if ( $crumbwright_vanil ) : ?>
			<section class="cw-section" id="per-100g">
				<div class="cw-wrap">
					<?php crumbwright_section_head( __( 'Price per 100 g', 'crumbwright' ), __( 'Why we show the unit price on everything', 'crumbwright' ) ); ?>
					<p class="cw-lede cw-narrow-left"><?php esc_html_e( 'Vanilla comes as beans, paste and extract in very different sizes. The fair comparison is per 100 g or 100 ml — and per teaspoon of flavour, the paste often wins.', 'crumbwright' ); ?></p>
					<div class="cw-unit-compare">
						<?php foreach ( $crumbwright_vanil as $crumbwright_p ) : ?>
							<a href="<?php echo esc_url( $crumbwright_p->get_permalink() ); ?>" class="cw-unit-card">
								<span class="cw-unit-card__media"><?php echo crumbwright_product_media( $crumbwright_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<strong><?php echo esc_html( $crumbwright_p->get_name() ); ?></strong>
								<span><?php echo esc_html( $crumbwright_p->get_meta( '_cw_size' ) ); ?> · <?php echo wp_kses_post( $crumbwright_p->get_price_html() ); ?></span>
								<?php echo wp_kses_post( crumbwright_unit_price( $crumbwright_p ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="cw-section cw-section--tint" id="shipping">
			<div class="cw-wrap cw-narrow">
				<h2><?php esc_html_e( 'Shipping rates', 'crumbwright' ); ?></h2>
				<table class="cw-tier-table cw-tier-table--wide">
					<thead><tr><th><?php esc_html_e( 'Option', 'crumbwright' ); ?></th><th><?php esc_html_e( 'Price', 'crumbwright' ); ?></th><th><?php esc_html_e( 'Timing', 'crumbwright' ); ?></th></tr></thead>
					<tbody>
						<tr><td><?php esc_html_e( 'Standard', 'crumbwright' ); ?></td><td>$6.95</td><td><?php esc_html_e( '3–5 business days', 'crumbwright' ); ?></td></tr>
						<?php /* translators: %s: threshold */ ?>
						<tr><td><?php echo esc_html( sprintf( __( 'Orders over $%s', 'crumbwright' ), $crumbwright_ship ) ); ?></td><td><strong><?php esc_html_e( 'Free', 'crumbwright' ); ?></strong></td><td><?php esc_html_e( '3–5 business days', 'crumbwright' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Summer cold pack (heat-sensitive items, May–Sept)', 'crumbwright' ); ?></td><td>$3.95</td><td><?php esc_html_e( 'Ships Mon–Wed only', 'crumbwright' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Kitchen-door pickup', 'crumbwright' ); ?></td><td><strong><?php esc_html_e( 'Free', 'crumbwright' ); ?></strong></td><td><?php esc_html_e( 'Book a pickup slot', 'crumbwright' ); ?></td></tr>
					</tbody>
				</table>
				<p class="cw-small"><?php esc_html_e( 'Rates shown are our defaults; your exact shipping is calculated at checkout.', 'crumbwright' ); ?></p>

				<h2><?php esc_html_e( 'Pricing questions', 'crumbwright' ); ?></h2>
				<?php
				crumbwright_faq(
					array(
						__( 'Can I skip or cancel a Pantry Box?', 'crumbwright' )                   => __( 'Yes. Skip, swap or cancel from My Account any time before the 25th of the month and the next box won’t ship.', 'crumbwright' ),
						__( 'How does bulk pricing work?', 'crumbwright' )                         => __( 'Put 3 or more of the same product in your cart for 5% off that line, or 6 or more for 10% off. The saving shows automatically in the cart and at checkout.', 'crumbwright' ),
						__( 'Why is there a cold-pack fee in summer?', 'crumbwright' )             => __( 'Chocolate and cocoa butter bloom above about 27 °C. From May to September we pack heat-sensitive items with a compostable cold pack and insulated liner, which covers part of that cost.', 'crumbwright' ),
						__( 'Is “Restock & save 10%” the same as the Pantry Box?', 'crumbwright' ) => __( 'No. Restock repeats the exact staples you choose on your schedule; the Pantry Box is a curated surprise each month with a recipe card.', 'crumbwright' ),
						__( 'Do you offer wholesale prices?', 'crumbwright' )                      => __( 'Yes, for home and micro bakeries. Book a free wholesale consult and we’ll share case pricing.', 'crumbwright' ),
					)
				);
				?>
			</div>
		</section>

		<?php if ( trim( get_the_content() ) ) : ?>
			<section class="cw-section"><div class="cw-wrap cw-prose"><?php the_content(); ?></div></section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
