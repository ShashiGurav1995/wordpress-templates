<?php
/**
 * Provider profile with its own booking form.
 *
 * @package Limbary
 */

get_header();
while ( have_posts() ) :
	the_post();
	$limbary_id     = get_the_ID();
	$limbary_labels = cpk_profile( 'labels' );
	$limbary_rating = cpk_rating( $limbary_id );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $limbary_labels['provider'][1], get_post_type_archive_link( 'cpk_provider' ) ) ) );
	?>
	<div class="wrap profile">
		<div class="profile__main">
			<div class="profile__tags"><?php cpk_sample_tag( $limbary_id ); ?>
				<?php if ( $limbary_rating['count'] ) : ?>
					<span><?php echo cpk_stars( $limbary_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $limbary_rating['average'] . ' (' . $limbary_rating['count'] . ')' ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
			<dl class="facts">
				<?php
				$limbary_facts = array(
					$limbary_labels['area'][0]      => cpk_terms( $limbary_id, 'cpk_area' ),
					$limbary_labels['specialty'][0] => cpk_terms( $limbary_id, 'cpk_specialty' ),
				);
				foreach ( cpk_provider_fields() as $limbary_field ) {
					if ( ! in_array( $limbary_field['key'], array( 'slot', 'capacity', 'closed', 'map', 'fee' ), true ) ) {
						$limbary_value = cpk_meta( $limbary_id, $limbary_field['key'] );
						$limbary_value = '_fee' === substr( $limbary_field['key'], -4 ) && '' !== $limbary_value ? cpk_money( $limbary_value ) : $limbary_value;
						$limbary_facts[ preg_replace( '/\s*\(.*\)$/', '', $limbary_field['label'] ) ] = $limbary_value;
					}
				}
				foreach ( array_filter( $limbary_facts ) as $limbary_name => $limbary_value ) {
					echo '<div><dt>' . esc_html( $limbary_name ) . '</dt><dd>' . esc_html( $limbary_value ) . '</dd></div>';
				}
				?>
			</dl>
			<?php get_template_part( 'parts/profile-extra' ); ?>
			<h2><?php esc_html_e( 'Opening hours', 'limbary' ); ?></h2>
			<?php cpk_show_hours( $limbary_id ); ?>
			<h2 id="reviews"><?php esc_html_e( 'Reviews', 'limbary' ); ?></h2>
			<?php cpk_show_reviews( array( 'provider' => $limbary_id ) ); ?>
		</div>
		<aside class="profile__book" id="book" aria-label="<?php echo esc_attr( $limbary_labels['book'] ); ?>">
			<h2><?php echo esc_html( $limbary_labels['book'] ); ?></h2>
			<?php
			wp_enqueue_script( 'cpk' );
			cpk_show_booking( array( 'provider' => $limbary_id ) );
			?>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
