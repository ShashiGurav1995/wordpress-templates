<?php get_header(); ?>
<section class="section journal-index"><div class="wrap">
	<header class="section-head"><div><span class="eyebrow"><?php echo is_search() ? esc_html__( 'Search', 'hearth-hollow' ) : esc_html__( 'From the roastery', 'hearth-hollow' ); ?></span><h1 class="section-title"><?php
	if ( is_home() ) single_post_title();
	elseif ( is_search() ) printf( esc_html__( 'Results for “%s”', 'hearth-hollow' ), esc_html( get_search_query() ) );
	elseif ( is_archive() ) the_archive_title();
	else esc_html_e( 'Journal', 'hearth-hollow' );
	?></h1></div><?php if ( is_home() ) : ?><a class="text-link" href="<?php echo esc_url( home_url( '/brewing-guides/' ) ); ?>"><?php esc_html_e( 'Brewing guides →', 'hearth-hollow' ); ?></a><?php endif; ?></header>
	<?php if ( have_posts() ) : ?>
		<div class="journal-grid journal-grid--list"><?php while ( have_posts() ) : the_post(); hearth_hollow_journal_card( null, 'journal-card--list' ); endwhile; ?></div>
		<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
	<?php else : ?>
		<p class="empty-note"><?php esc_html_e( 'Nothing brewing here yet.', 'hearth-hollow' ); ?> <a class="text-link" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Browse the shop →', 'hearth-hollow' ); ?></a></p>
	<?php endif; ?>
</div></section>
<?php get_footer(); ?>
