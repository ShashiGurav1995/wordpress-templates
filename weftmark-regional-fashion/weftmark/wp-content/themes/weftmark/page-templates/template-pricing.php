<?php
/**
 * Template Name: Pricing — membership, wardrobe savings & price breakdown
 * Template Post Type: page
 *
 * SEO intent: "handloom saree price", "fair price artisan clothing", "ethical fashion membership India".
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$weftmark_examples = class_exists( 'WooCommerce' ) ? weftmark_products_by_sku( array( 'WM-SAR-AJR01', 'WM-KUR-DAB01', 'WM-FTW-KOL01' ) ) : array();
$weftmark_tailor   = function_exists( 'weftmark_core_tailor_fee' ) ? weftmark_core_tailor_fee() : 249;
$weftmark_wrap     = function_exists( 'weftmark_core_giftwrap_fee' ) ? weftmark_core_giftwrap_fee() : 149;
?>
<main id="main" class="wm-main wm-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="wm-landing-hero wm-landing-hero--center">
			<div class="wm-wrap wm-narrow">
				<p class="wm-eyebrow"><?php esc_html_e( 'Honest pricing', 'weftmark' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="wm-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="wm-section" id="membership">
			<div class="wm-wrap">
				<?php weftmark_section_head( __( 'The Weftmark Circle', 'weftmark' ), __( 'Membership that pays for itself in two pieces', 'weftmark' ) ); ?>
				<?php
				if ( shortcode_exists( 'weftmark_plans' ) ) {
					echo do_shortcode( '[weftmark_plans]' );
				}
				?>
			</div>
		</section>

		<section class="wm-section wm-section--tint" id="wardrobe">
			<div class="wm-wrap wm-twocol">
				<div>
					<p class="wm-eyebrow"><?php esc_html_e( 'Wardrobe savings', 'weftmark' ); ?></p>
					<h2><?php esc_html_e( 'Build a wardrobe, save automatically', 'weftmark' ); ?></h2>
					<p><?php esc_html_e( 'Put three or more different pieces in your bag and the saving appears on its own — no codes. Not sure what goes together? Our stylists will build a capsule with you on a free video call.', 'weftmark' ); ?></p>
					<a class="wm-link-arrow" href="<?php echo esc_url( weftmark_booking_url( 'video-styling' ) . '#wm-booking' ); ?>"><?php esc_html_e( 'Book a free styling call', 'weftmark' ); ?> <?php echo weftmark_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<div>
					<?php
					if ( shortcode_exists( 'weftmark_bundle_table' ) ) {
						echo do_shortcode( '[weftmark_bundle_table]' );
					}
					?>
					<p class="wm-small"><?php esc_html_e( 'Counts different pieces, not quantities or sizes. Sale pieces and memberships are excluded. Stacks with Circle member discounts.', 'weftmark' ); ?></p>
				</div>
			</div>
		</section>

		<?php if ( $weftmark_examples && function_exists( 'weftmark_core_breakdown_html' ) ) : ?>
			<section class="wm-section" id="breakdown">
				<div class="wm-wrap">
					<?php weftmark_section_head( __( 'Where your money goes', 'weftmark' ), __( 'The price breakdown on every piece', 'weftmark' ) ); ?>
					<p class="wm-lede wm-narrow-left"><?php esc_html_e( 'The makers’ share is agreed with each collective and paid before the cloth leaves the loom. Materials, finishing (cutting, stitching, hand-checking) and shipping are our real average costs. What remains keeps the studio running.', 'weftmark' ); ?></p>
					<div class="wm-breakdown-grid">
						<?php foreach ( $weftmark_examples as $weftmark_p ) : ?>
							<article class="wm-breakdown wm-breakdown--card">
								<a class="wm-breakdown__media" href="<?php echo esc_url( $weftmark_p->get_permalink() ); ?>" tabindex="-1" aria-hidden="true"><?php echo weftmark_product_media( $weftmark_p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
								<p class="wm-breakdown__title"><a href="<?php echo esc_url( $weftmark_p->get_permalink() ); ?>"><?php echo esc_html( $weftmark_p->get_name() ); ?></a> <span><?php echo wp_kses_post( $weftmark_p->get_price_html() ); ?></span></p>
								<?php echo weftmark_core_breakdown_html( $weftmark_p, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="wm-section wm-section--tint" id="fees">
			<div class="wm-wrap wm-narrow">
				<h2><?php esc_html_e( 'Shipping & services', 'weftmark' ); ?></h2>
				<div class="wm-table-scroll" tabindex="0">
					<table class="wm-tier-table wm-tier-table--wide">
						<thead><tr><th><?php esc_html_e( 'Option', 'weftmark' ); ?></th><th><?php esc_html_e( 'Price', 'weftmark' ); ?></th><th><?php esc_html_e( 'Timing', 'weftmark' ); ?></th></tr></thead>
						<tbody>
							<tr><td><?php esc_html_e( 'Standard shipping, anywhere in India', 'weftmark' ); ?></td><td>₹99</td><td><?php esc_html_e( '3–6 working days', 'weftmark' ); ?></td></tr>
							<?php /* translators: %s: threshold */ ?>
							<tr><td><?php echo esc_html( sprintf( __( 'Orders over %s, or any Circle member', 'weftmark' ), weftmark_free_ship_label() ) ); ?></td><td><strong><?php esc_html_e( 'Free', 'weftmark' ); ?></strong></td><td><?php esc_html_e( '3–6 working days', 'weftmark' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Home Try-On box (9 cities)', 'weftmark' ); ?></td><td><strong><?php esc_html_e( 'Free', 'weftmark' ); ?></strong></td><td><?php esc_html_e( 'Keep for 5 days', 'weftmark' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Hem tailoring to your height (per piece)', 'weftmark' ); ?></td><td><?php echo wp_kses_post( function_exists( 'wc_price' ) ? wc_price( $weftmark_tailor, array( 'decimals' => 0 ) ) : '₹' . $weftmark_tailor ); ?></td><td><?php esc_html_e( 'Adds 2 working days', 'weftmark' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Gift wrap in a block-printed cloth bag', 'weftmark' ); ?></td><td><?php echo wp_kses_post( function_exists( 'wc_price' ) ? wc_price( $weftmark_wrap, array( 'decimals' => 0 ) ) : '₹' . $weftmark_wrap ); ?></td><td><?php esc_html_e( 'Ships same day', 'weftmark' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Cash or UPI on delivery', 'weftmark' ); ?></td><td><strong><?php esc_html_e( 'No fee', 'weftmark' ); ?></strong></td><td>—</td></tr>
							<tr><td><?php esc_html_e( 'Studio pickup, Indiranagar', 'weftmark' ); ?></td><td><strong><?php esc_html_e( 'Free', 'weftmark' ); ?></strong></td><td><?php echo esc_html( weftmark_mod( 'weftmark_hours' ) ); ?></td></tr>
						</tbody>
					</table>
				</div>
				<p class="wm-small"><?php esc_html_e( 'All prices include GST. Your exact shipping is calculated at checkout.', 'weftmark' ); ?></p>

				<h2><?php esc_html_e( 'Pricing questions', 'weftmark' ); ?></h2>
				<?php
				weftmark_faq(
					array(
						__( 'Why does a handloom saree cost more than a printed one?', 'weftmark' ) => __( 'A handloom saree takes a weaver anywhere from four days to six weeks. A powerloom makes the same length in an hour. You’re paying for that time — and on Weftmark, a third or more of the price goes straight to the people who spent it.', 'weftmark' ),
						__( 'How is the makers’ share calculated?', 'weftmark' )               => __( 'We agree a price per piece with each collective before production and pay it in full on dispatch from the loom. We then publish it as a percentage of our retail price on every product page.', 'weftmark' ),
						__( 'Do you ever run sales?', 'weftmark' )                             => __( 'Rarely, and never at the makers’ expense: their share is paid on the original price. Small end-of-season markdowns come out of our margin.', 'weftmark' ),
						__( 'How do Circle discounts work?', 'weftmark' )                      => __( 'Circle members get 5% off and Patrons 10% off every order, plus free shipping and free hem tailoring. The discount is applied automatically when you’re signed in.', 'weftmark' ),
						__( 'Can I cancel my membership?', 'weftmark' )                        => __( 'Yes. Memberships are paid month by month or for a year at a time and simply lapse if you don’t renew. There’s nothing to cancel.', 'weftmark' ),
					)
				);
				?>
			</div>
		</section>

		<?php if ( trim( get_the_content() ) ) : ?>
			<section class="wm-section"><div class="wm-wrap wm-narrow wm-prose"><?php the_content(); ?></div></section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
