<?php
/**
 * Journal index / fallback listing.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="lh-container lh-page">
	<header class="lh-page__header">
		<?php lullhaven_breadcrumbs(); ?>
		<h1 class="lh-page__title">
			<?php
			if ( is_home() && get_option( 'page_for_posts' ) ) {
				echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) );
			} elseif ( is_archive() ) {
				echo wp_kses_post( get_the_archive_title() );
			} else {
				esc_html_e( 'Journal', 'lullhaven-motion' );
			}
			?>
		</h1>
		<?php
		if ( is_home() && get_option( 'page_for_posts' ) && has_excerpt( get_option( 'page_for_posts' ) ) ) {
			echo '<p class="lh-page__lead">' . esc_html( get_the_excerpt( get_option( 'page_for_posts' ) ) ) . '</p>';
		} elseif ( is_archive() ) {
			the_archive_description( '<div class="lh-page__lead">', '</div>' );
		}
		?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="lh-post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'prev_text' => __( 'Previous', 'lullhaven-motion' ),
				'next_text' => __( 'Next', 'lullhaven-motion' ),
			)
		);
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet — check back soon.', 'lullhaven-motion' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
