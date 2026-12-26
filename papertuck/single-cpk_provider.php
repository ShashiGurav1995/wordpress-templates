<?php
/**
 * Provider profile with its own booking form.
 *
 * @package Papertuck
 */

get_header();
while ( have_posts() ) :
	the_post();
	$papertuck_id     = get_the_ID();
	$papertuck_labels = cpk_profile( 'labels' );
	$papertuck_rating = cpk_rating( $papertuck_id );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $papertuck_labels['provider'][1], get_post_type_archive_link( 'cpk_provider' ) ) ) );
	?>
	<div class="wrap profile">
		<div class="profile__main">
			<div class="profile__tags"><?php cpk_sample_tag( $papertuck_id ); ?>
				<?php if ( $papertuck_rating['count'] ) : ?>
					<span><?php echo cpk_stars( $papertuck_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $papertuck_rating['average'] . ' (' . $papertuck_rating['count'] . ')' ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
			<dl class="facts">
				<?php
				$papertuck_facts = array(
					$papertuck_labels['area'][0]      => cpk_terms( $papertuck_id, 'cpk_area' ),
					$papertuck_labels['specialty'][0] => cpk_terms( $papertuck_id, 'cpk_specialty' ),
				);
				foreach ( cpk_provider_fields() as $papertuck_field ) {
					if ( ! in_array( $papertuck_field['key'], array( 'slot', 'capacity', 'closed', 'map', 'fee' ), true ) ) {
						$papertuck_value = cpk_meta( $papertuck_id, $papertuck_field['key'] );
						$papertuck_value = '_fee' === substr( $papertuck_field['key'], -4 ) && '' !== $papertuck_value ? cpk_money( $papertuck_value ) : $papertuck_value;
						$papertuck_facts[ preg_replace( '/\s*\(.*\)$/', '', $papertuck_field['label'] ) ] = $papertuck_value;
					}
				}
				foreach ( array_filter( $papertuck_facts ) as $papertuck_name => $papertuck_value ) {
					echo '<div><dt>' . esc_html( $papertuck_name ) . '</dt><dd>' . esc_html( $papertuck_value ) . '</dd></div>';
				}
				?>
			</dl>
			<?php get_template_part( 'parts/profile-extra' ); ?>
			<h2><?php esc_html_e( 'Opening hours', 'papertuck' ); ?></h2>
			<?php cpk_show_hours( $papertuck_id ); ?>
			<h2 id="reviews"><?php esc_html_e( 'Reviews', 'papertuck' ); ?></h2>
			<?php cpk_show_reviews( array( 'provider' => $papertuck_id ) ); ?>
		</div>
		<aside class="profile__book" id="book" aria-label="<?php echo esc_attr( $papertuck_labels['book'] ); ?>">
			<h2><?php echo esc_html( $papertuck_labels['book'] ); ?></h2>
			<?php
			wp_enqueue_script( 'cpk' );
			cpk_show_booking( array( 'provider' => $papertuck_id ) );
			?>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
