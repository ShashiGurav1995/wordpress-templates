<?php
/**
 * Template Name: Equipment booking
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
		<?php foreach ( array( 'instant' => 'Instant bookings', 'viewing' => 'Yard inspections', 'operator' => 'Operator available', 'quotes' => 'Long-term rentals' ) as $flag => $label ) :
			$ids = boomyard_tryable_listings( $flag, 4 );
			if ( ! $ids ) {
				continue;
			}
			?>
			<section class="by-section">
				<?php boomyard_section_head( $label, '', add_query_arg( $flag, 1, get_post_type_archive_link( 'by_listing' ) ), 'See all' ); ?>
				<div class="by-grid by-grid--cards by-grid--four">
					<?php foreach ( $ids as $id ) { get_template_part( 'template-parts/listing-card', null, array( 'id' => $id ) ); } ?>
				</div>
			</section>
		<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
