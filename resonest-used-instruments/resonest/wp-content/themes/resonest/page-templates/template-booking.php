<?php
/**
 * Template Name: Try before you buy (booking)
 *
 * @package Resonest
 */

get_header();
$rn_core = function_exists( 'resonest_listing' );
while ( have_posts() ) :
	the_post();
	?>
	<div class="rn-wrap rn-page rn-landing">
		<?php resonest_breadcrumbs(); ?>
		<header class="rn-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="rn-landing__intro"><?php the_content(); ?></div>
		</header>

		<?php if ( $rn_core ) : ?>
			<?php $rn_pt = resonest_tryable_listings( 'playtest', 8 ); ?>
			<section class="rn-section" aria-labelledby="rn-bk-pt">
				<?php resonest_section_head( __( 'Free play-tests', 'resonest' ), __( 'Pick a day and a time on the listing. The seller confirms, and you meet for half an hour to play it.', 'resonest' ), add_query_arg( 'playtest', 1, get_post_type_archive_link( 'rn_listing' ) ), __( 'All play-test instruments', 'resonest' ), 'rn-bk-pt' ); ?>
				<?php if ( $rn_pt ) : ?>
					<div class="rn-grid rn-grid--cards rn-grid--four"><?php foreach ( array_slice( $rn_pt, 0, 4 ) as $rn_id ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $rn_id ) ); } ?></div>
				<?php endif; ?>
			</section>

			<?php $rn_rt = resonest_tryable_listings( 'rental', 8 ); ?>
			<section class="rn-section" aria-labelledby="rn-bk-rt">
				<?php resonest_section_head( __( 'Rent-to-try', 'resonest' ), __( 'Take it home for up to 14 days for a daily rate and a refundable deposit. Choose your dates on the listing.', 'resonest' ), add_query_arg( 'rental', 1, get_post_type_archive_link( 'rn_listing' ) ), __( 'All rentable instruments', 'resonest' ), 'rn-bk-rt' ); ?>
				<?php if ( $rn_rt ) : ?>
					<div class="rn-grid rn-grid--cards rn-grid--four"><?php foreach ( array_slice( $rn_rt, 0, 4 ) as $rn_id ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $rn_id ) ); } ?></div>
				<?php endif; ?>
			</section>

			<?php
			$rn_pros = get_posts(
				array(
					'post_type'   => 'rn_service',
					'post_status' => 'publish',
					'numberposts' => 3,
					'fields'      => 'ids',
					'tax_query'   => array( array( 'taxonomy' => 'rn_skill', 'field' => 'slug', 'terms' => array( 'inspections', 'piano-tuning', 'wind-repair' ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
			?>
			<section class="rn-section" aria-labelledby="rn-bk-pro">
				<?php resonest_section_head( __( 'Book a pro to check it', 'resonest' ), __( 'A luthier, tuner or repair tech joins your play-test or looks it over on video, then tells you what it needs and whether the price is fair.', 'resonest' ), get_post_type_archive_link( 'rn_service' ), __( 'All pros', 'resonest' ), 'rn-bk-pro' ); ?>
				<?php if ( $rn_pros ) : ?>
					<div class="rn-grid rn-grid--cards rn-grid--three"><?php foreach ( $rn_pros as $rn_id ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $rn_id ) ); } ?></div>
				<?php endif; ?>
			</section>

			<section class="rn-section" aria-labelledby="rn-bk-faq">
				<h2 id="rn-bk-faq"><?php esc_html_e( 'Booking questions', 'resonest' ); ?></h2>
				<?php
				resonest_faq(
					array(
						array( __( 'Does a play-test cost anything?', 'resonest' ), __( 'No. Play-tests are free for buyers and sellers. If you decide to buy afterwards, request to buy from the listing so the payment is protected.', 'resonest' ) ),
						array( __( 'What happens to the deposit on a rental?', 'resonest' ), __( 'It is held by Resonest and returned in full when the seller confirms the instrument came back in the same condition.', 'resonest' ) ),
						array( __( 'Can I cancel a booking?', 'resonest' ), __( 'Yes, until the seller or pro has accepted it. After that, message them first; cancellations close to the day may affect your reviews.', 'resonest' ) ),
						array( __( 'What if no one replies?', 'resonest' ), __( 'Requests expire after three days, and you can book another time or another instrument.', 'resonest' ) ),
					)
				);
				?>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
