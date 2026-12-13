<?php
/**
 * Journal post.
 *
 * @package Sayhold
 */

get_header();
?>
<main id="main" class="sh-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'sh-article' ); ?>>
			<header class="sh-pagehead sh-pagehead--article">
				<div class="sh-wrap sh-wrap--prose">
					<?php sayhold_breadcrumbs(); ?>
					<p class="sh-eyebrow"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<h1 class="sh-h1"><?php the_title(); ?></h1>
				</div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="sh-wrap sh-article__media"><?php the_post_thumbnail( 'sayhold-wide' ); ?></figure>
			<?php endif; ?>
			<div class="sh-wrap sh-wrap--prose sh-prose">
				<?php the_content(); ?>
				<aside class="sh-article__cta">
					<h2 class="sh-h3"><?php esc_html_e( 'Ready to record yours?', 'sayhold' ); ?></h2>
					<p><?php esc_html_e( 'Choose a piece, add your words, and approve a free proof before we make it.', 'sayhold' ); ?></p>
					<p><a class="sh-btn" href="<?php echo esc_url( sayhold_shop_url() ); ?>"><?php esc_html_e( 'Find a gift', 'sayhold' ); ?></a> <a class="sh-btn sh-btn--ghost" href="<?php echo esc_url( sayhold_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free session', 'sayhold' ); ?></a></p>
				</aside>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
