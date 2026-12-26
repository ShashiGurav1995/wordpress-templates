<?php
/**
 * Provider profile with its own booking form.
 *
 * @package Vialane
 */

get_header();
while ( have_posts() ) :
	the_post();
	$vialane_id     = get_the_ID();
	$vialane_labels = cpk_profile( 'labels' );
	$vialane_rating = cpk_rating( $vialane_id );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $vialane_labels['provider'][1], get_post_type_archive_link( 'cpk_provider' ) ) ) );
	?>
	<div class="wrap profile">
		<div class="profile__main">
			<div class="profile__tags"><?php cpk_sample_tag( $vialane_id ); ?>
				<?php if ( $vialane_rating['count'] ) : ?>
					<span><?php echo cpk_stars( $vialane_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $vialane_rating['average'] . ' (' . $vialane_rating['count'] . ')' ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
			<dl class="facts">
				<?php
				$vialane_facts = array(
					$vialane_labels['area'][0]      => cpk_terms( $vialane_id, 'cpk_area' ),
					$vialane_labels['specialty'][0] => cpk_terms( $vialane_id, 'cpk_specialty' ),
				);
				foreach ( cpk_provider_fields() as $vialane_field ) {
					if ( ! in_array( $vialane_field['key'], array( 'slot', 'capacity', 'closed', 'map', 'fee' ), true ) ) {
						$vialane_value = cpk_meta( $vialane_id, $vialane_field['key'] );
						$vialane_value = '_fee' === substr( $vialane_field['key'], -4 ) && '' !== $vialane_value ? cpk_money( $vialane_value ) : $vialane_value;
						$vialane_facts[ preg_replace( '/\s*\(.*\)$/', '', $vialane_field['label'] ) ] = $vialane_value;
					}
				}
				foreach ( array_filter( $vialane_facts ) as $vialane_name => $vialane_value ) {
					echo '<div><dt>' . esc_html( $vialane_name ) . '</dt><dd>' . esc_html( $vialane_value ) . '</dd></div>';
				}
				?>
			</dl>
			<?php get_template_part( 'parts/profile-extra' ); ?>
			<h2><?php esc_html_e( 'Opening hours', 'vialane' ); ?></h2>
			<?php cpk_show_hours( $vialane_id ); ?>
			<h2 id="reviews"><?php esc_html_e( 'Reviews', 'vialane' ); ?></h2>
			<?php cpk_show_reviews( array( 'provider' => $vialane_id ) ); ?>
		</div>
		<aside class="profile__book" id="book" aria-label="<?php echo esc_attr( $vialane_labels['book'] ); ?>">
			<h2><?php echo esc_html( $vialane_labels['book'] ); ?></h2>
			<?php
			wp_enqueue_script( 'cpk' );
			cpk_show_booking( array( 'provider' => $vialane_id ) );
			?>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
