<?php
/**
 * Single post.
 *
 * @package Fretkeep
 */

get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		fretkeep_breadcrumbs();
		?>
		<article <?php post_class( 'entry entry--post' ); ?>>
			<header class="page-header">
				<?php fretkeep_posted_on(); ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-hero"><?php the_post_thumbnail( 'fretkeep-wide' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<aside class="entry-cta">
				<h2><?php esc_html_e( 'Time for fresh strings?', 'fretkeep' ); ?></h2>
				<p><?php esc_html_e( 'Every common gauge for electric, acoustic, bass and ukulele, with 60-day returns even on opened sets.', 'fretkeep' ); ?></p>
				<a class="button button--accent" href="<?php echo esc_url( fretkeep_category_url( 'strings' ) ); ?>"><?php esc_html_e( 'Shop strings', 'fretkeep' ); ?></a>
			</aside>
			<?php the_post_navigation(); ?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
