<?php
/**
 * One need or drive.
 *
 * @package Nearvein
 */

get_header();
while ( have_posts() ) :
	the_post();
	$nearvein_id   = get_the_ID();
	$nearvein_need = 'Need' === cpk_meta( $nearvein_id, 'kind' );
	$nearvein_host = absint( cpk_meta( $nearvein_id, 'host' ) );
	$nearvein_date = cpk_meta( $nearvein_id, 'date' );
	$nearvein_past = $nearvein_date && $nearvein_date < current_time( 'Y-m-d' );
	$nearvein_l    = cpk_profile( 'labels.resource' );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $nearvein_l[1], get_post_type_archive_link( 'cpk_resource' ) ) ) );
	?>
	<div class="wrap page-body page-body--wide">
		<div class="cards cards--resource"><?php get_template_part( 'parts/card', 'resource' ); ?></div>
		<div class="twocol">
			<div class="prose"><?php the_content(); ?>
				<h2><?php echo $nearvein_need ? esc_html__( 'How to help', 'nearvein' ) : esc_html__( 'What to expect', 'nearvein' ); ?></h2>
				<p><?php echo $nearvein_need ? esc_html__( 'Book a slot at the centre below before the closing date. The staff check your health first and decide whether you can give today. Your number is not passed to the patient’s family.', 'nearvein' ) : esc_html__( 'Bring a photo ID and eat a meal first. Doctors and nurses from the blood centre run the checks. Book a slot to avoid the queue, or walk in if places are left.', 'nearvein' ); ?></p>
				<?php if ( $nearvein_past ) : ?>
					<p class="cpk-note"><?php esc_html_e( 'This one is closed. Look at the current list for what is needed now.', 'nearvein' ); ?></p>
				<?php else : ?>
					<p><a class="btn" href="<?php echo esc_url( nearvein_url( 'book', array_filter( array( 'for' => $nearvein_id, 'provider' => $nearvein_host ) ) ) ); ?>"><?php nearvein_e( 'hero_cta' ); ?></a></p>
				<?php endif; ?>
			</div>
			<?php if ( $nearvein_host ) : ?>
				<div><?php cpk_card( $nearvein_host ); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;
get_footer();
