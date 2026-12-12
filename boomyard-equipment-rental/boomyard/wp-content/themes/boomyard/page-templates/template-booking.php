<?php
/**
 * Template Name: Try before you buy (booking)
 *
 * @package Boomyard
 */

get_header();
$by_core = function_exists( 'boomyard_listing' );
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-page by-landing">
		<?php boomyard_breadcrumbs(); ?>
		<header class="by-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="by-landing__intro"><?php the_content(); ?></div>
		</header>

		<?php if ( $by_core ) : ?>
			<?php $by_pt = boomyard_tryable_listings( 'playtest', 8 ); ?>
			<section class="by-section" aria-labelledby="by-bk-pt">
				<?php boomyard_section_head( __( 'Free play-tests', 'boomyard' ), __( 'Pick a day and a time on the listing. The seller confirms, and you meet for half an hour to play it.', 'boomyard' ), add_query_arg( 'playtest', 1, get_post_type_archive_link( 'by_listing' ) ), __( 'All play-test instruments', 'boomyard' ), 'by-bk-pt' ); ?>
				<?php if ( $by_pt ) : ?>
					<div class="by-grid by-grid--cards by-grid--four"><?php foreach ( array_slice( $by_pt, 0, 4 ) as $by_id ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $by_id ) ); } ?></div>
				<?php endif; ?>
			</section>

			<?php $by_rt = boomyard_tryable_listings( 'rental', 8 ); ?>
			<section class="by-section" aria-labelledby="by-bk-rt">
				<?php boomyard_section_head( __( 'Rent-to-try', 'boomyard' ), __( 'Take it home for up to 14 days for a daily rate and a refundable deposit. Choose your dates on the listing.', 'boomyard' ), add_query_arg( 'rental', 1, get_post_type_archive_link( 'by_listing' ) ), __( 'All rentable instruments', 'boomyard' ), 'by-bk-rt' ); ?>
				<?php if ( $by_rt ) : ?>
					<div class="by-grid by-grid--cards by-grid--four"><?php foreach ( array_slice( $by_rt, 0, 4 ) as $by_id ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $by_id ) ); } ?></div>
				<?php endif; ?>
			</section>

			<?php
			$by_pros = get_posts(
				array(
					'post_type'   => 'by_service',
					'post_status' => 'publish',
					'numberposts' => 3,
					'fields'      => 'ids',
					'tax_query'   => array( array( 'taxonomy' => 'by_skill', 'field' => 'slug', 'terms' => array( 'inspections', 'piano-tuning', 'wind-repair' ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
			?>
			<section class="by-section" aria-labelledby="by-bk-pro">
				<?php boomyard_section_head( __( 'Book a pro to check it', 'boomyard' ), __( 'A luthier, tuner or repair tech joins your play-test or looks it over on video, then tells you what it needs and whether the price is fair.', 'boomyard' ), get_post_type_archive_link( 'by_service' ), __( 'All pros', 'boomyard' ), 'by-bk-pro' ); ?>
				<?php if ( $by_pros ) : ?>
					<div class="by-grid by-grid--cards by-grid--three"><?php foreach ( $by_pros as $by_id ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $by_id ) ); } ?></div>
				<?php endif; ?>
			</section>

			<section class="by-section" aria-labelledby="by-bk-faq">
				<h2 id="by-bk-faq"><?php esc_html_e( 'Booking questions', 'boomyard' ); ?></h2>
				<?php
				boomyard_faq(
					array(
						array( __( 'Does a play-test cost anything?', 'boomyard' ), __( 'No. Play-tests are free for buyers and sellers. If you decide to buy afterwards, request to buy from the listing so the payment is protected.', 'boomyard' ) ),
						array( __( 'What happens to the deposit on a rental?', 'boomyard' ), __( 'It is held by Boomyard and returned in full when the seller confirms the instrument came back in the same condition.', 'boomyard' ) ),
						array( __( 'Can I cancel a booking?', 'boomyard' ), __( 'Yes, until the seller or pro has accepted it. After that, message them first; cancellations close to the day may affect your reviews.', 'boomyard' ) ),
						array( __( 'What if no one replies?', 'boomyard' ), __( 'Requests expire after three days, and you can book another time or another instrument.', 'boomyard' ) ),
					)
				);
				?>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
