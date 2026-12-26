<?php
/**
 * Provider profile with its own booking form.
 *
 * @package Noonfold
 */

get_header();
while ( have_posts() ) :
	the_post();
	$noonfold_id     = get_the_ID();
	$noonfold_labels = cpk_profile( 'labels' );
	$noonfold_rating = cpk_rating( $noonfold_id );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $noonfold_labels['provider'][1], get_post_type_archive_link( 'cpk_provider' ) ) ) );
	?>
	<div class="wrap profile">
		<div class="profile__main">
			<div class="profile__tags"><?php cpk_sample_tag( $noonfold_id ); ?>
				<?php if ( $noonfold_rating['count'] ) : ?>
					<span><?php echo cpk_stars( $noonfold_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $noonfold_rating['average'] . ' (' . $noonfold_rating['count'] . ')' ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
			<dl class="facts">
				<?php
				$noonfold_facts = array(
					$noonfold_labels['area'][0]      => cpk_terms( $noonfold_id, 'cpk_area' ),
					$noonfold_labels['specialty'][0] => cpk_terms( $noonfold_id, 'cpk_specialty' ),
				);
				foreach ( cpk_provider_fields() as $noonfold_field ) {
					if ( ! in_array( $noonfold_field['key'], array( 'slot', 'capacity', 'closed', 'map', 'fee' ), true ) ) {
						$noonfold_value = cpk_meta( $noonfold_id, $noonfold_field['key'] );
						$noonfold_value = '_fee' === substr( $noonfold_field['key'], -4 ) && '' !== $noonfold_value ? cpk_money( $noonfold_value ) : $noonfold_value;
						$noonfold_facts[ preg_replace( '/\s*\(.*\)$/', '', $noonfold_field['label'] ) ] = $noonfold_value;
					}
				}
				foreach ( array_filter( $noonfold_facts ) as $noonfold_name => $noonfold_value ) {
					echo '<div><dt>' . esc_html( $noonfold_name ) . '</dt><dd>' . esc_html( $noonfold_value ) . '</dd></div>';
				}
				?>
			</dl>
			<?php get_template_part( 'parts/profile-extra' ); ?>
			<h2><?php esc_html_e( 'Opening hours', 'noonfold' ); ?></h2>
			<?php cpk_show_hours( $noonfold_id ); ?>
			<h2 id="reviews"><?php esc_html_e( 'Reviews', 'noonfold' ); ?></h2>
			<?php cpk_show_reviews( array( 'provider' => $noonfold_id ) ); ?>
		</div>
		<aside class="profile__book" id="book" aria-label="<?php echo esc_attr( $noonfold_labels['book'] ); ?>">
			<h2><?php echo esc_html( $noonfold_labels['book'] ); ?></h2>
			<?php
			wp_enqueue_script( 'cpk' );
			cpk_show_booking( array( 'provider' => $noonfold_id ) );
			?>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
