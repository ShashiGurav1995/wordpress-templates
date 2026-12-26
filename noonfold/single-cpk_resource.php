<?php
/**
 * Programme page.
 *
 * @package Noonfold
 */

get_header();
while ( have_posts() ) :
	the_post();
	$noonfold_id = get_the_ID();
	$noonfold_l  = cpk_profile( 'labels.resource' );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $noonfold_l[1], get_post_type_archive_link( 'cpk_resource' ) ) ) );
	$noonfold_host = absint( cpk_meta( $noonfold_id, 'host' ) );
	?>
	<div class="wrap split">
		<div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-photo fold"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
			<?php if ( $noonfold_host ) : ?>
				<h2><?php esc_html_e( 'Who runs it', 'noonfold' ); ?></h2>
				<?php cpk_card( $noonfold_host ); ?>
			<?php endif; ?>
		</div>
		<aside class="slip">
			<p class="slip__time"><strong><?php echo esc_html( cpk_meta( $noonfold_id, 'minutes' ) ); ?></strong> <?php esc_html_e( 'minutes', 'noonfold' ); ?></p>
			<dl>
				<?php
				foreach ( array(
					'hour'   => __( 'Usually starts', 'noonfold' ),
					'format' => __( 'Format', 'noonfold' ),
					'length' => __( 'Runs', 'noonfold' ),
					'size'   => __( 'Group size', 'noonfold' ),
				) as $noonfold_key => $noonfold_label ) {
					echo '<div><dt>' . esc_html( $noonfold_label ) . '</dt><dd>' . esc_html( cpk_meta( $noonfold_id, $noonfold_key ) ) . '</dd></div>';
				}
				?>
			</dl>
			<a class="btn" href="<?php echo esc_url( noonfold_url( 'book', array_filter( array( 'for' => $noonfold_id, 'provider' => $noonfold_host ) ) ) ); ?>"><?php esc_html_e( 'Request this session', 'noonfold' ); ?></a>
			<p class="slip__note"><?php esc_html_e( 'Free for employees. Your employer is not told that you booked.', 'noonfold' ); ?></p>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
