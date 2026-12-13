<?php
/**
 * Template Name: Pricing — Autoship plans & shipping
 * Template Post Type: page
 *
 * SEO angle: "organic gardening subscription box", "organic fertilizer subscription", "garden supply shipping cost".
 *
 * @package Seedlark
 */

get_header();
$seedlark_free = seedlark_opt( 'seedlark_free_ship' );
while ( have_posts() ) :
	the_post();
	?>
	<section class="sl-page-hero">
		<div class="sl-container">
			<span class="sl-eyebrow"><?php esc_html_e( 'Plans & pricing', 'seedlark' ); ?></span>
			<?php the_title( '<h1>', '</h1>' ); ?>
			<p class="sl-lead">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Simple, honest pricing for organic garden supplies. Buy once, or autoship seasonal grow boxes and save 10% on every delivery.', 'seedlark' );
				?>
			</p>
		</div>
	</section>

	<section class="sl-section">
		<div class="sl-container">
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content sl-content" style="margin-bottom:28px"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php
			if ( shortcode_exists( 'seedlark_plans' ) ) {
				echo do_shortcode( '[seedlark_plans]' );
			} elseif ( current_user_can( 'activate_plugins' ) ) {
				echo '<p class="sl-notice sl-notice--error">' . esc_html__( 'Activate the Seedlark Core plugin to show plans.', 'seedlark' ) . '</p>';
			}
			?>
		</div>
	</section>

	<section class="sl-section sl-section--cream">
		<div class="sl-container">
			<div class="sl-section-head"><div><span class="sl-eyebrow"><?php esc_html_e( 'Delivery', 'seedlark' ); ?></span><h2><?php esc_html_e( 'Shipping & pickup pricing', 'seedlark' ); ?></h2></div></div>
			<div class="sl-table-wrap">
				<table class="sl-table">
					<thead><tr><th><?php esc_html_e( 'Option', 'seedlark' ); ?></th><th><?php esc_html_e( 'Price', 'seedlark' ); ?></th><th><?php esc_html_e( 'Arrives', 'seedlark' ); ?></th><th><?php esc_html_e( 'Best for', 'seedlark' ); ?></th></tr></thead>
					<tbody>
						<?php /* translators: %s: free shipping threshold */ ?>
						<tr><th><?php esc_html_e( 'Standard (carbon-neutral)', 'seedlark' ); ?></th><td><?php echo esc_html( sprintf( __( '$6.95 · free over $%s', 'seedlark' ), $seedlark_free ) ); ?></td><td><?php esc_html_e( '3–5 business days', 'seedlark' ); ?></td><td><?php esc_html_e( 'Seeds, feeds, tools', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Express', 'seedlark' ); ?></th><td>$14.95</td><td><?php esc_html_e( '1–2 business days', 'seedlark' ); ?></td><td><?php esc_html_e( 'Pest emergencies, live beneficials', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Bulk freight (soils & compost)', 'seedlark' ); ?></th><td><?php esc_html_e( 'From $29', 'seedlark' ); ?></td><td><?php esc_html_e( '5–7 business days', 'seedlark' ); ?></td><td><?php esc_html_e( 'Filling new raised beds', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Local curbside pickup', 'seedlark' ); ?></th><td><?php esc_html_e( 'Free', 'seedlark' ); ?></td><td><?php esc_html_e( 'Same or next day', 'seedlark' ); ?></td><td><?php esc_html_e( 'Heavy bags, quick top-ups', 'seedlark' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<section class="sl-section">
		<div class="sl-container">
			<div class="sl-section-head"><div><span class="sl-eyebrow"><?php esc_html_e( 'Services', 'seedlark' ); ?></span><h2><?php esc_html_e( 'Grower services pricing', 'seedlark' ); ?></h2></div>
				<a class="sl-link-arrow" href="<?php echo esc_url( seedlark_page_url_by_template( 'page-templates/template-booking.php' ) ); ?>"><?php esc_html_e( 'Book a service', 'seedlark' ); ?></a>
			</div>
			<div class="sl-table-wrap">
				<table class="sl-table">
					<tbody>
						<tr><th><?php esc_html_e( 'Garden planning call (20 min)', 'seedlark' ); ?></th><td><?php esc_html_e( 'Free', 'seedlark' ); ?></td><td><?php esc_html_e( 'Video or phone; written plan included.', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Soil test + amendment plan', 'seedlark' ); ?></th><td>$29</td><td><?php esc_html_e( 'pH, N-P-K, organic matter; credited on orders over $75.', 'seedlark' ); ?></td></tr>
						<tr><th><?php esc_html_e( 'Raised-bed design session (45 min)', 'seedlark' ); ?></th><td>$59</td><td><?php esc_html_e( 'Layout, soil volume and a season-long planting map.', 'seedlark' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<?php
endwhile;

seedlark_faq(
	array(
		array( __( 'How does Autoship pricing work?', 'seedlark' ), __( 'Every Autoship delivery is 10% below our one-time price. Prepaying a full season (3 deliveries) saves a little more. You can skip, swap or cancel at any time from My Account.', 'seedlark' ) ),
		array( __( 'Is there a minimum commitment?', 'seedlark' ), __( 'No. Monthly plans can be cancelled before the next renewal date with no fees. Seasonal prepay is refundable for unshipped boxes.', 'seedlark' ) ),
		array( __( 'Why are soils and compost shipped as bulk freight?', 'seedlark' ), __( 'A 1.5 cu ft bag weighs around 25 lb. Freight keeps the per-bag cost down, and local pickup is always free if you’re nearby.', 'seedlark' ) ),
		array( __( 'Do you offer community garden or school pricing?', 'seedlark' ), __( 'Yes — registered community gardens, schools and non-profits get 15% off. Book a free planning call and mention your organisation.', 'seedlark' ) ),
	),
	__( 'Pricing questions', 'seedlark' )
);
get_footer();
