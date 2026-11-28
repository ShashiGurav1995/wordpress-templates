<?php
/**
 * Single journal post.
 *
 * @package Seedlark
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<section class="sl-page-hero">
			<div class="sl-container sl-content">
				<span class="sl-eyebrow"><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
				<?php the_title( '<h1>', '</h1>' ); ?>
				<div class="sl-page-hero__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span><?php the_author(); ?></span>
				</div>
			</div>
		</section>
		<div class="sl-container sl-article">
			<div class="sl-content entry-content">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large' );
				}
				the_content();
				wp_link_pages();
				?>
			</div>
			<div class="sl-content">
				<?php
				the_post_navigation(
					array(
						'prev_text' => '← %title',
						'next_text' => '%title →',
					)
				);
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
