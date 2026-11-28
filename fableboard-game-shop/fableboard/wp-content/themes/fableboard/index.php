<?php get_header(); ?>
<div class="wrap woo">
<?php if ( is_singular() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'entry' ); ?>>
		<header class="entry-head">
			<?php if ( 'post' === get_post_type() ) : $fb_cat = get_the_category(); ?>
				<span class="eyebrow"><?php echo esc_html( $fb_cat ? $fb_cat[0]->name : __( 'Story', 'fableboard' ) ); ?> · <?php echo esc_html( get_the_date() ); ?></span>
			<?php endif; ?>
			<h1 class="title"><?php the_title(); ?></h1>
		</header>
		<?php if ( has_post_thumbnail() ) : ?><figure class="entry-hero"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
		<div class="entry-content"><?php the_content(); ?></div>
		<?php if ( 'post' === get_post_type() ) : ?>
			<nav class="post-nav" aria-label="<?php esc_attr_e( 'More stories', 'fableboard' ); ?>">
				<?php previous_post_link( '<span>%link</span>', '← %title' ); ?>
				<?php next_post_link( '<span>%link</span>', '%title →' ); ?>
			</nav>
		<?php endif; ?>
	</article>
	<?php endwhile; ?>
<?php else : ?>
	<header class="archive-head">
	<?php
	if ( is_home() && ! is_front_page() ) {
		echo '<span class="eyebrow">' . esc_html__( 'From the game room', 'fableboard' ) . '</span><h1 class="title">' . esc_html( single_post_title( '', false ) ) . '</h1>';
	} elseif ( is_archive() ) {
		the_archive_title( '<h1 class="title">', '</h1>' );
		the_archive_description( '<div class="archive-desc">', '</div>' );
	} elseif ( is_search() ) {
		echo '<h1 class="title">' . esc_html( sprintf( __( 'Results for “%s”', 'fableboard' ), get_search_query() ) ) . '</h1>';
		fableboard_search_form();
	} elseif ( is_404() ) {
		echo '<h1 class="title">' . esc_html__( 'Page not found', 'fableboard' ) . '</h1><p>' . esc_html__( 'That page wandered off the board. Try a search instead:', 'fableboard' ) . '</p>';
		fableboard_search_form();
	}
	?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'post-card' ); ?>>
				<a href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', array( 'class' => 'post-card-img', 'loading' => 'lazy' ) ); } else { echo '<div class="post-card-img story-img--blank" aria-hidden="true"></div>'; } ?>
					<div class="post-card-copy">
						<span class="eyebrow"><?php echo esc_html( 'post' === get_post_type() ? get_the_date() : get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
						<h2><?php the_title(); ?></h2>
						<?php the_excerpt(); ?>
					</div>
				</a>
			</article>
		<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php elseif ( ! is_404() ) : ?>
		<p><?php esc_html_e( 'Nothing here yet. Try the shop instead.', 'fableboard' ); ?> <a class="text-link" href="<?php echo esc_url( fableboard_shop_url() ); ?>"><?php esc_html_e( 'Shop games →', 'fableboard' ); ?></a></p>
	<?php endif; ?>
<?php endif; ?>
</div>
<?php get_footer(); ?>
