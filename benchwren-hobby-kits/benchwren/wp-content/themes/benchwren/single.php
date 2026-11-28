<?php
/**
 * Single post.
 *
 * @package Benchwren
 */

get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		benchwren_breadcrumbs();
		?>
		<article <?php post_class( 'entry entry--post' ); ?>>
			<header class="page-header">
				<?php benchwren_posted_on(); ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-hero"><?php the_post_thumbnail( 'benchwren-wide' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<aside class="entry-cta">
				<h2><?php esc_html_e( 'Ready to build?', 'benchwren' ); ?></h2>
				<p><?php esc_html_e( 'Every kit comes with numbered parts, a free build-along and spare parts for life.', 'benchwren' ); ?></p>
				<a class="button button--accent" href="<?php echo esc_url( benchwren_shop_url() ); ?>"><?php esc_html_e( 'Shop kits', 'benchwren' ); ?></a>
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
