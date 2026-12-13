<?php
/**
 * Template Name: Reviews — Verified customer reviews
 * Template Post Type: page
 *
 * SEO angle: "<brand> reviews", "best organic fertilizer reviews", "organic potting soil reviews".
 *
 * @package Seedlark
 */

get_header();
$seedlark_rating = isset( $_GET['rating'] ) ? absint( $_GET['rating'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
$seedlark_cat    = isset( $_GET['department'] ) ? sanitize_title( wp_unslash( $_GET['department'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
while ( have_posts() ) :
	the_post();
	?>
	<section class="sl-page-hero">
		<div class="sl-container">
			<span class="sl-eyebrow"><?php esc_html_e( 'Verified reviews', 'seedlark' ); ?></span>
			<?php the_title( '<h1>', '</h1>' ); ?>
			<p class="sl-lead">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Honest reviews of our organic soils, fertilizers, seeds and tools — written by gardeners who bought them. We publish every rating, good or bad.', 'seedlark' );
				?>
			</p>
		</div>
	</section>

	<section class="sl-section">
		<div class="sl-container">
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content sl-content" style="margin-bottom:24px"><?php the_content(); ?></div>
			<?php endif; ?>

			<form class="sl-chips" method="get" action="<?php the_permalink(); ?>" style="align-items:center">
				<label for="sl-rev-dept" class="screen-reader-text"><?php esc_html_e( 'Department', 'seedlark' ); ?></label>
				<select id="sl-rev-dept" name="department" style="width:auto">
					<option value=""><?php esc_html_e( 'All departments', 'seedlark' ); ?></option>
					<?php foreach ( seedlark_top_categories( 12 ) as $seedlark_c ) : ?>
						<option value="<?php echo esc_attr( $seedlark_c->slug ); ?>" <?php selected( $seedlark_cat, $seedlark_c->slug ); ?>><?php echo esc_html( $seedlark_c->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<label for="sl-rev-rating" class="screen-reader-text"><?php esc_html_e( 'Rating', 'seedlark' ); ?></label>
				<select id="sl-rev-rating" name="rating" style="width:auto">
					<option value="0"><?php esc_html_e( 'All ratings', 'seedlark' ); ?></option>
					<?php for ( $seedlark_i = 5; $seedlark_i >= 1; $seedlark_i-- ) : ?>
						<?php /* translators: %d: star rating */ ?>
						<option value="<?php echo esc_attr( $seedlark_i ); ?>" <?php selected( $seedlark_rating, $seedlark_i ); ?>><?php echo esc_html( sprintf( _n( '%d star', '%d stars', $seedlark_i, 'seedlark' ), $seedlark_i ) ); ?></option>
					<?php endfor; ?>
				</select>
				<button class="sl-btn sl-btn--small" type="submit"><?php esc_html_e( 'Filter reviews', 'seedlark' ); ?></button>
			</form>

			<?php
			if ( shortcode_exists( 'seedlark_reviews' ) ) {
				echo do_shortcode( sprintf( '[seedlark_reviews limit="24" rating="%d" category="%s"]', $seedlark_rating, esc_attr( $seedlark_cat ) ) );
			} elseif ( current_user_can( 'activate_plugins' ) ) {
				echo '<p class="sl-notice sl-notice--error">' . esc_html__( 'Activate the Seedlark Core plugin to show reviews.', 'seedlark' ) . '</p>';
			}
			?>
		</div>
	</section>
	<?php
endwhile;

seedlark_faq(
	array(
		array( __( 'Are these reviews verified?', 'seedlark' ), __( 'Reviews marked “Verified buyer” come from customers whose account has a completed order for that product. We never edit ratings or hide negative reviews.', 'seedlark' ) ),
		array( __( 'How do I leave a review?', 'seedlark' ), __( 'Open the product page and use the Reviews tab. We also email a reminder two weeks after delivery — enough time to see results in your garden.', 'seedlark' ) ),
		array( __( 'What happens if a product doesn’t work for me?', 'seedlark' ), __( 'Our 60-day Grow Guarantee covers it. Contact us with your order number for a replacement or refund.', 'seedlark' ) ),
	),
	__( 'About our reviews', 'seedlark' )
);
get_footer();
