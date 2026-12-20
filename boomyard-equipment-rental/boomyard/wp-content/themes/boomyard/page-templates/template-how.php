<?php
/**
 * Template Name: Equipment how
 *
 * @package Boomyard
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-page by-landing">
		<?php boomyard_breadcrumbs(); ?>
		<header class="by-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="by-landing__intro"><?php the_content(); ?></div>
		</header>
		<?php if ( boomyard_core_active() ) : ?>
		<?php boomyard_faq( array(
			array( 'How do I reserve equipment?', 'Select a listing and choose the first and last rental dates. Check the total and send your request. Instant bookings skip owner approval.' ),
			array( 'Can I see the machine first?', 'Open Yard inspection on a participating listing and choose an available time.' ),
			array( 'Who handles delivery?', 'Choose pickup or delivery where offered and confirm site access with the owner in your booking thread.' ),
			array( 'What happens at return?', 'Review the machine with the owner, confirm the return and leave a review in your dashboard.' ),
		) ); ?>
		<a class="by-btn by-btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'by_listing' ) ); ?>">Browse equipment</a>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
