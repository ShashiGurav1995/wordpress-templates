<?php
/**
 * Single journal post.
 *
 * @package Wyndwares
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article__head wrap wrap--text">
			<?php wyndwares_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="article__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php
				$wynd_cats = get_the_category();
				if ( $wynd_cats ) {
					echo ' <a href="' . esc_url( get_category_link( $wynd_cats[0] ) ) . '">' . esc_html( $wynd_cats[0]->name ) . '</a>';
				}
				?>
			</p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__img wrap"><?php the_post_thumbnail( 'wyndwares-wide', array( 'fetchpriority' => 'high' ) ); ?></figure>
		<?php endif; ?>
		<div class="prose wrap wrap--text">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php if ( wyndwares_core() ) : ?>
			<aside class="wrap wrap--text article__cta">
				<p><?php esc_html_e( 'Found something you’d like to make or buy?', 'wyndwares' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( wynd_browse_url() ); ?>"><?php esc_html_e( 'Browse local makers', 'wyndwares' ); ?></a>
			</aside>
		<?php endif; ?>
		<div class="wrap wrap--text">
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			the_post_navigation(
				array(
					'prev_text' => '<span>' . esc_html__( 'Previous', 'wyndwares' ) . '</span> %title',
					'next_text' => '<span>' . esc_html__( 'Next', 'wyndwares' ) . '</span> %title',
				)
			);
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
