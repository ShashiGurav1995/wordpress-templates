<?php
/**
 * Not found.
 *
 * @package Sayhold
 */

get_header();
?>
<main id="main" class="sh-main">
	<section class="sh-wrap sh-404">
		<span class="sh-rings" aria-hidden="true"><i></i><i></i><i></i></span>
		<p class="sh-eyebrow">404</p>
		<h1 class="sh-h1"><?php esc_html_e( 'Nothing plays here', 'sayhold' ); ?></h1>
		<p class="sh-lede"><?php esc_html_e( 'The page has moved or never existed. If you tapped a tag or typed a code, check the code on the back of the piece.', 'sayhold' ); ?></p>
		<?php get_search_form(); ?>
		<p class="sh-404__links">
			<a class="sh-btn" href="<?php echo esc_url( sayhold_shop_url() ); ?>"><?php esc_html_e( 'Shop gifts', 'sayhold' ); ?></a>
			<a class="sh-btn sh-btn--ghost" href="<?php echo esc_url( home_url( '/say/' ) ); ?>"><?php esc_html_e( 'Enter a Say code', 'sayhold' ); ?></a>
		</p>
	</section>
</main>
<?php
get_footer();
