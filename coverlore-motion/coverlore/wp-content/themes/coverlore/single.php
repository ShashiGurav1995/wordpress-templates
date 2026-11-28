<?php
/**
 * Single post.
 *
 * @package Coverlore
 */

get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		coverlore_breadcrumbs();
		?>
		<article <?php post_class( 'entry entry--post' ); ?>>
			<header class="page-header">
				<?php coverlore_posted_on(); ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-hero"><?php the_post_thumbnail( 'coverlore-wide' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<aside class="entry-cta">
				<h2><?php esc_html_e( 'Ready for a new case?', 'coverlore' ); ?></h2>
				<p><?php esc_html_e( 'Cut for your phone, personalised in our studio and swapped free if the fit is wrong.', 'coverlore' ); ?></p>
				<a class="button button--accent" href="<?php echo esc_url( coverlore_shop_url() ); ?>"><?php esc_html_e( 'Shop essentials', 'coverlore' ); ?></a>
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
