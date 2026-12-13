<?php
/**
 * Journal post.
 *
 * @package Spotwren
 */

get_header();
the_post();
?>
<article>
	<header class="page-head">
		<div class="wrap--narrow">
			<?php spotwren_breadcrumbs(); ?>
			<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
			<h1 data-reveal><?php the_title(); ?></h1>
		</div>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="wrap"><div class="entry-hero gallery" data-reveal><?php the_post_thumbnail( 'spw-wide', array( 'data-kenburns' => '1' ) ); ?><?php echo spotwren_credit( get_post_thumbnail_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></div>
	<?php endif; ?>
	<div class="wrap--narrow entry" data-reveal><?php the_content(); ?></div>
	<?php if ( function_exists( 'spw_page_url' ) ) : ?>
		<div class="wrap--narrow section--tight">
			<div class="spw-cta-card"><div><h3><?php esc_html_e( 'Ready to park?', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Compare private spaces near where you are going.', 'spotwren' ); ?></p></div><a class="btn btn--accent" href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>"><?php esc_html_e( 'Find parking', 'spotwren' ); ?></a></div>
		</div>
	<?php endif; ?>
</article>
<?php
get_footer();
