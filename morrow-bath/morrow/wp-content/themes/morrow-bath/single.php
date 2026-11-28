<?php
/**
 * Single journal post.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$journal_page = (int) get_option( 'page_for_posts' );
	?>
	<article <?php post_class( 'single-post-view' ); ?>>
		<header class="post-hero">
			<div class="wrap">
				<a class="text-link" href="<?php echo esc_url( $journal_page ? get_permalink( $journal_page ) : home_url( '/' ) ); ?>"><span>←</span> Journal</a>
				<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?><?php $cats = get_the_category(); echo $cats ? ' · ' . esc_html( $cats[0]->name ) : ''; ?></span>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="post-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="wrap post-cover"><?php the_post_thumbnail( 'full' ); ?></div>
		<?php endif; ?>
		<div class="wrap post-body">
			<div class="entry-content"><?php the_content(); ?></div>
			<aside class="post-cta">
				<span class="eyebrow">Ready for one good swap?</span>
				<p>Start with a forever bottle and we will remind you when it is time to refill.</p>
				<a class="button" href="<?php echo esc_url( home_url( '/product-category/refills/' ) ); ?>">Shop refill sets</a>
			</aside>
		</div>
		<nav class="wrap post-nav" aria-label="More journal posts">
			<span><?php previous_post_link( '%link', '← %title' ); ?></span>
			<span><?php next_post_link( '%link', '%title →' ); ?></span>
		</nav>
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="wrap post-comments"><?php comments_template(); ?></div>
		<?php endif; ?>
	</article>
	<?php
endwhile;
get_footer();
