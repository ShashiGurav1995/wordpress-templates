<?php
/**
 * Single post.
 *
 * @package Quillbyte
 */

get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		quillbyte_breadcrumbs();
		?>
		<article <?php post_class( 'entry entry--post' ); ?>>
			<header class="page-header">
				<?php quillbyte_posted_on(); ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-hero"><?php the_post_thumbnail( 'quillbyte-wide' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<aside class="entry-cta">
				<h2><?php esc_html_e( 'Have someone in mind?', 'quillbyte' ); ?></h2>
				<p><?php esc_html_e( 'Every bundle comes with a free proof, and the digital half can arrive on the day itself.', 'quillbyte' ); ?></p>
				<a class="button button--foil" href="<?php echo esc_url( quillbyte_shop_url() ); ?>"><?php esc_html_e( 'Find a bundle', 'quillbyte' ); ?></a>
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
