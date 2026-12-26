<?php
/**
 * Provider profile with its own booking form.
 *
 * @package Nearvein
 */

get_header();
while ( have_posts() ) :
	the_post();
	$nearvein_id     = get_the_ID();
	$nearvein_labels = cpk_profile( 'labels' );
	$nearvein_rating = cpk_rating( $nearvein_id );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $nearvein_labels['provider'][1], get_post_type_archive_link( 'cpk_provider' ) ) ) );
	?>
	<div class="wrap profile">
		<div class="profile__main">
			<div class="profile__tags"><?php cpk_sample_tag( $nearvein_id ); ?>
				<?php if ( $nearvein_rating['count'] ) : ?>
					<span><?php echo cpk_stars( $nearvein_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $nearvein_rating['average'] . ' (' . $nearvein_rating['count'] . ')' ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
			<dl class="facts">
				<?php
				$nearvein_facts = array(
					$nearvein_labels['area'][0]      => cpk_terms( $nearvein_id, 'cpk_area' ),
					$nearvein_labels['specialty'][0] => cpk_terms( $nearvein_id, 'cpk_specialty' ),
				);
				foreach ( cpk_provider_fields() as $nearvein_field ) {
					if ( ! in_array( $nearvein_field['key'], array( 'slot', 'capacity', 'closed', 'map', 'fee' ), true ) ) {
						$nearvein_value = cpk_meta( $nearvein_id, $nearvein_field['key'] );
						$nearvein_value = '_fee' === substr( $nearvein_field['key'], -4 ) && '' !== $nearvein_value ? cpk_money( $nearvein_value ) : $nearvein_value;
						$nearvein_facts[ preg_replace( '/\s*\(.*\)$/', '', $nearvein_field['label'] ) ] = $nearvein_value;
					}
				}
				foreach ( array_filter( $nearvein_facts ) as $nearvein_name => $nearvein_value ) {
					echo '<div><dt>' . esc_html( $nearvein_name ) . '</dt><dd>' . esc_html( $nearvein_value ) . '</dd></div>';
				}
				?>
			</dl>
			<?php get_template_part( 'parts/profile-extra' ); ?>
			<h2><?php esc_html_e( 'Opening hours', 'nearvein' ); ?></h2>
			<?php cpk_show_hours( $nearvein_id ); ?>
			<h2 id="reviews"><?php esc_html_e( 'Reviews', 'nearvein' ); ?></h2>
			<?php cpk_show_reviews( array( 'provider' => $nearvein_id ) ); ?>
		</div>
		<aside class="profile__book" id="book" aria-label="<?php echo esc_attr( $nearvein_labels['book'] ); ?>">
			<h2><?php echo esc_html( $nearvein_labels['book'] ); ?></h2>
			<?php
			wp_enqueue_script( 'cpk' );
			cpk_show_booking( array( 'provider' => $nearvein_id ) );
			?>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
